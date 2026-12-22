<?php
ob_start();
session_start();
include '../base/databaseConnection.php';

/*
 * Accurate Geofence Attendance Helpers
 * ------------------------------------
 * 1. Browser coordinates never move a branch pin automatically.
 * 2. Logged-in session user is authoritative for self-attendance.
 * 3. Employee assigned branch is authoritative when available.
 * 4. Distance is raw Haversine distance in meters.
 * 5. Moderate/coarse accuracy readings (> 100m) are never used to inflate the
 *    geofence radius, but are accepted if the reported coordinates fall inside
 *    the configured branch radius (with a small capped buffer up to 250m accuracy).
 * 6. Management override bypasses geofence & accuracy checks when authorized.
 */

function calculateDistanceMeters($lat1, $lon1, $lat2, $lon2)
{
	if (!is_numeric($lat1) || !is_numeric($lon1) || !is_numeric($lat2) || !is_numeric($lon2)) {
		return null;
	}

	$lat1 = (float) $lat1;
	$lon1 = (float) $lon1;
	$lat2 = (float) $lat2;
	$lon2 = (float) $lon2;

	if (
		$lat1 < -90 || $lat1 > 90 || $lat2 < -90 || $lat2 > 90 ||
		$lon1 < -180 || $lon1 > 180 || $lon2 < -180 || $lon2 > 180
	) {
		return null;
	}

	$earthRadius = 6371000.0;
	$dLat = deg2rad($lat2 - $lat1);
	$dLon = deg2rad($lon2 - $lon1);

	$a = sin($dLat / 2) * sin($dLat / 2) +
		cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
		sin($dLon / 2) * sin($dLon / 2);

	$a = max(0.0, min(1.0, $a));
	$c = 2 * atan2(sqrt($a), sqrt(1 - $a));

	return $earthRadius * $c;
}

function validLatitude($value)
{
	return is_numeric($value) && (float) $value >= -90 && (float) $value <= 90;
}

function validLongitude($value)
{
	return is_numeric($value) && (float) $value >= -180 && (float) $value <= 180;
}

function parseClientDevice($userAgent = '')
{
	if ($userAgent === '') {
		$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
	}

	$deviceType = 'Desktop';
	if (preg_match('/(tablet|ipad|playbook)|(android(?!.*(mobi|opera mini)))/i', $userAgent)) {
		$deviceType = 'Tablet';
	} elseif (preg_match('/(up.browser|up.link|mmp|symbian|smartphone|midp|wap|phone|android|iemobile|mobile)/i', $userAgent)) {
		$deviceType = 'Mobile';
	}

	$os = 'Unknown OS';
	if (preg_match('/windows|win32/i', $userAgent))
		$os = 'Windows';
	elseif (preg_match('/iphone|ipad|ipod/i', $userAgent))
		$os = 'iOS';
	elseif (preg_match('/android/i', $userAgent))
		$os = 'Android';
	elseif (preg_match('/macintosh|mac os x/i', $userAgent))
		$os = 'macOS';
	elseif (preg_match('/linux/i', $userAgent))
		$os = 'Linux';

	$browser = 'Unknown Browser';
	if (preg_match('/edg/i', $userAgent))
		$browser = 'Edge';
	elseif (preg_match('/chrome|crios/i', $userAgent) && !preg_match('/opr|opera/i', $userAgent))
		$browser = 'Chrome';
	elseif (preg_match('/safari/i', $userAgent) && !preg_match('/chrome|crios/i', $userAgent))
		$browser = 'Safari';
	elseif (preg_match('/firefox|fxios/i', $userAgent))
		$browser = 'Firefox';
	elseif (preg_match('/opr|opera/i', $userAgent))
		$browser = 'Opera';

	return [
		'device_name' => $os . ' (' . $deviceType . ') - ' . $browser,
		'device_type' => $deviceType,
		'operating_system' => $os,
		'browser' => $browser,
		'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
		'user_agent' => $userAgent
	];
}

function tableColumnExists($conn, $table, $column)
{
	$columnEsc = mysqli_real_escape_string($conn, $column);
	$q = @mysqli_query($conn, "SHOW COLUMNS FROM " . $table . " LIKE '" . $columnEsc . "'");
	return ($q && mysqli_num_rows($q) > 0);
}

function ensureColumn($conn, $table, $column, $definition)
{
	if (!tableColumnExists($conn, $table, $column)) {
		@mysqli_query($conn, "ALTER TABLE " . $table . " ADD COLUMN `" . $column . "` " . $definition);
	}
}

function ensureGeofenceSchema($conn, $branchTable, $userTable, $punchTable, $logTable)
{
	@mysqli_query($conn, "CREATE TABLE IF NOT EXISTS " . $branchTable . " (
			branch_id INT AUTO_INCREMENT PRIMARY KEY,
			branch_name VARCHAR(255) NOT NULL,
			branch_latitude DECIMAL(10,8) NULL,
			branch_longitude DECIMAL(11,8) NULL,
			geofence_radius_meters INT NOT NULL DEFAULT 100,
			status TINYINT(1) DEFAULT 1
		)");

	ensureColumn($conn, $branchTable, 'branch_latitude', 'DECIMAL(10,8) NULL');
	ensureColumn($conn, $branchTable, 'branch_longitude', 'DECIMAL(11,8) NULL');
	ensureColumn($conn, $branchTable, 'geofence_radius_meters', 'INT NOT NULL DEFAULT 100');

	ensureColumn($conn, $userTable, 'branch_id', 'INT NULL');

	ensureColumn($conn, $punchTable, 'branch_id', 'INT NULL');
	ensureColumn($conn, $punchTable, 'in_latitude', 'DECIMAL(10,8) NULL');
	ensureColumn($conn, $punchTable, 'in_longitude', 'DECIMAL(11,8) NULL');
	ensureColumn($conn, $punchTable, 'in_accuracy_meters', 'DECIMAL(10,2) NULL');
	ensureColumn($conn, $punchTable, 'in_distance_meters', 'DECIMAL(10,2) NULL');
	ensureColumn($conn, $punchTable, 'in_device', 'TEXT NULL');
	ensureColumn($conn, $punchTable, 'out_latitude', 'DECIMAL(10,8) NULL');
	ensureColumn($conn, $punchTable, 'out_longitude', 'DECIMAL(11,8) NULL');
	ensureColumn($conn, $punchTable, 'out_accuracy_meters', 'DECIMAL(10,2) NULL');
	ensureColumn($conn, $punchTable, 'out_distance_meters', 'DECIMAL(10,2) NULL');
	ensureColumn($conn, $punchTable, 'out_device', 'TEXT NULL');

	@mysqli_query($conn, "CREATE TABLE IF NOT EXISTS " . $logTable . " (
			id INT AUTO_INCREMENT PRIMARY KEY,
			punch_id INT NULL,
			employee_id VARCHAR(100) NULL,
			branch_id INT NULL,
			punch_type VARCHAR(10) NULL,
			punch_date VARCHAR(20) NULL,
			punch_time VARCHAR(20) NULL,
			latitude DECIMAL(10,8) NULL,
			longitude DECIMAL(11,8) NULL,
			accuracy_meters DECIMAL(10,2) NULL,
			distance_meters DECIMAL(10,2) NULL,
			geofence_radius_meters INT NULL,
			geofence_status VARCHAR(50) NULL,
			device_name TEXT NULL,
			device_type VARCHAR(50) NULL,
			browser VARCHAR(50) NULL,
			operating_system VARCHAR(50) NULL,
			ip_address VARCHAR(100) NULL,
			user_agent TEXT NULL,
			remarks TEXT NULL,
			created_at DATETIME DEFAULT CURRENT_TIMESTAMP
		)");

	ensureColumn($conn, $logTable, 'punch_id', 'INT NULL');
	ensureColumn($conn, $logTable, 'accuracy_meters', 'DECIMAL(10,2) NULL');
	ensureColumn($conn, $logTable, 'distance_meters', 'DECIMAL(10,2) NULL');
	ensureColumn($conn, $logTable, 'geofence_radius_meters', 'INT NULL');
	ensureColumn($conn, $logTable, 'geofence_status', 'VARCHAR(50) NULL');
	ensureColumn($conn, $logTable, 'remarks', 'TEXT NULL');
}

function logAttendanceDevice($conn, $table, $data)
{
	$punchId = isset($data['punch_id']) && is_numeric($data['punch_id']) ? (int) $data['punch_id'] : 'NULL';
	$employeeId = mysqli_real_escape_string($conn, (string) ($data['employee_id'] ?? ''));
	$branchId = isset($data['branch_id']) && is_numeric($data['branch_id']) ? (int) $data['branch_id'] : 'NULL';
	$punchType = mysqli_real_escape_string($conn, (string) ($data['punch_type'] ?? 'IN'));
	$punchDate = mysqli_real_escape_string($conn, (string) ($data['punch_date'] ?? date('d/m/Y')));
	$punchTime = mysqli_real_escape_string($conn, (string) ($data['punch_time'] ?? date('H:i')));

	$lat = isset($data['latitude']) && is_numeric($data['latitude']) ? (float) $data['latitude'] : 'NULL';
	$lng = isset($data['longitude']) && is_numeric($data['longitude']) ? (float) $data['longitude'] : 'NULL';
	$accuracy = isset($data['accuracy']) && is_numeric($data['accuracy']) ? (float) $data['accuracy'] : 'NULL';
	$distance = isset($data['distance']) && is_numeric($data['distance']) ? (float) $data['distance'] : 'NULL';
	$radius = isset($data['radius']) && is_numeric($data['radius']) ? (int) $data['radius'] : 'NULL';

	$status = mysqli_real_escape_string($conn, (string) ($data['status'] ?? 'ALLOWED'));
	$deviceName = mysqli_real_escape_string($conn, (string) ($data['device_name'] ?? ''));
	$deviceType = mysqli_real_escape_string($conn, (string) ($data['device_type'] ?? ''));
	$browser = mysqli_real_escape_string($conn, (string) ($data['browser'] ?? ''));
	$os = mysqli_real_escape_string($conn, (string) ($data['operating_system'] ?? ''));
	$ip = mysqli_real_escape_string($conn, (string) ($data['ip_address'] ?? ''));
	$ua = mysqli_real_escape_string($conn, (string) ($data['user_agent'] ?? ''));
	$remarks = mysqli_real_escape_string($conn, (string) ($data['remarks'] ?? ''));

	$sql = "INSERT INTO " . $table . " (
			punch_id, employee_id, branch_id, punch_type, punch_date, punch_time,
			latitude, longitude, accuracy_meters, distance_meters, geofence_radius_meters,
			geofence_status, device_name, device_type, browser, operating_system,
			ip_address, user_agent, remarks, created_at
		) VALUES (
			{$punchId}, '{$employeeId}', {$branchId}, '{$punchType}', '{$punchDate}', '{$punchTime}',
			{$lat}, {$lng}, {$accuracy}, {$distance}, {$radius},
			'{$status}', '{$deviceName}', '{$deviceType}', '{$browser}', '{$os}',
			'{$ip}', '{$ua}', '{$remarks}', NOW()
		)";

	@mysqli_query($conn, $sql);
}

function getPostedCoordinate($name, $isLatitude = true)
{
	if (!isset($_POST[$name]) || $_POST[$name] === '' || !is_numeric($_POST[$name])) {
		return null;
	}
	$value = (float) $_POST[$name];
	if ($isLatitude && ($value < -90 || $value > 90))
		return null;
	if (!$isLatitude && ($value < -180 || $value > 180))
		return null;
	return $value;
}

function getPostedAccuracy()
{
	if (!isset($_POST['accuracy']) || $_POST['accuracy'] === '' || !is_numeric($_POST['accuracy'])) {
		return null;
	}
	$accuracy = (float) $_POST['accuracy'];
	return $accuracy > 0 ? $accuracy : null;
}

function calculateLenstaxWorkSummary($inTime, $outTime, $inactiveStart = '', $inactiveEnd = '')
{
	$partsIn = explode(':', (string) $inTime);
	$partsOut = explode(':', (string) $outTime);

	$inH = (int) ($partsIn[0] ?? 0);
	$inM = (int) ($partsIn[1] ?? 0);
	$outH = (int) ($partsOut[0] ?? 0);
	$outM = (int) ($partsOut[1] ?? 0);

	$inMinutes = $inH * 60 + $inM;
	$outMinutes = $outH * 60 + $outM;

	$diff = $outMinutes - $inMinutes;
	if ($diff < 0)
		$diff += 24 * 60;

	$inactiveMinutes = 0;
	if (!empty($inactiveStart) && !empty($inactiveEnd)) {
		$partsInactStart = explode(':', (string) $inactiveStart);
		$partsInactEnd = explode(':', (string) $inactiveEnd);
		$inactStartMins = ((int) ($partsInactStart[0] ?? 0) * 60) + (int) ($partsInactStart[1] ?? 0);
		$inactEndMins = ((int) ($partsInactEnd[0] ?? 0) * 60) + (int) ($partsInactEnd[1] ?? 0);

		$inactDiff = $inactEndMins - $inactStartMins;
		if ($inactDiff < 0)
			$inactDiff += 24 * 60;
		$inactiveMinutes = $inactDiff;
	}

	$diff -= $inactiveMinutes;
	if ($diff < 0)
		$diff = 0;

	$workHH = str_pad((string) intdiv($diff, 60), 2, '0', STR_PAD_LEFT);
	$workMM = str_pad((string) ($diff % 60), 2, '0', STR_PAD_LEFT);
	$workHours = $workHH . ':' . $workMM;

	$elevenAM = 11 * 60;
	$twelvePM = 12 * 60;
	$oneThirtyPM = 13 * 60 + 30;
	$threePM = 15 * 60;

	$standardMinutes = 8 * 60;
	if ($inMinutes < $elevenAM) {
		$standardMinutes = 8 * 60;
	} elseif ($inMinutes >= $elevenAM && $inMinutes < $twelvePM) {
		$standardMinutes = 9 * 60;
	} elseif ($inMinutes >= $oneThirtyPM && $inMinutes <= $threePM) {
		$standardMinutes = 8 * 60;
	}

	$otMinutes = max(0, $diff - $standardMinutes);
	$otHH = str_pad((string) intdiv($otMinutes, 60), 2, '0', STR_PAD_LEFT);
	$otMM = str_pad((string) ($otMinutes % 60), 2, '0', STR_PAD_LEFT);
	$overtimeHours = $otHH . ':' . $otMM;

	return [$workHours, $overtimeHours];
}

function isGeofenceAdminExcluded($user)
{
	$sessionUserId = (string) ($_SESSION['userDataLenstaxCrm']['user_id'] ?? '');
	$sessionRole = (string) ($_SESSION['userDataLenstaxCrm']['user_role'] ?? '');
	$userRoll = (string) ($user['user_roll'] ?? '');
	return (
		$sessionUserId === '1000001' ||
		in_array($sessionUserId, ['1000001', '1000029', '1000123'], true) ||
		$sessionRole === '1' ||
		in_array($userRoll, ['1', '17', '18'], true)
	);
}

function isGeofenceManagement($user, $userRoles)
{
	$sessionUserId = (string) ($_SESSION['userDataLenstaxCrm']['user_id'] ?? '');
	$sessionRole = (string) ($_SESSION['userDataLenstaxCrm']['user_role'] ?? '');
	$userRoll = (string) ($user['user_roll'] ?? '');
	$hasRole70 = is_array($userRoles) && in_array(70, $userRoles);
	return ($sessionUserId === '1000001' || $sessionRole === '1' || $userRoll === '1' || $hasRole70);
}

function geofenceContext($conn, $userId, $requestedBranchId, $userTable, $branchTable, $userRoles)
{
	$userIdEsc = mysqli_real_escape_string($conn, (string) $userId);
	$q = mysqli_query($conn, "SELECT * FROM " . $userTable . " WHERE user_id='" . $userIdEsc . "' LIMIT 1");
	$user = $q ? mysqli_fetch_assoc($q) : null;

	if (!$user) {
		return ['error' => 'USER_NOT_FOUND'];
	}

	$assignedBranchId = !empty($user['branch_id']) ? (int) $user['branch_id'] : 0;
	$sessionBranchId = isset($_SESSION['userDataLenstaxCrm']['branch_id']) ? (int) $_SESSION['userDataLenstaxCrm']['branch_id'] : 0;
	$requestedBranchId = is_numeric($requestedBranchId) ? (int) $requestedBranchId : 0;

	// Assigned branch wins. Fallbacks only when user has no branch assigned.
	$branchId = $assignedBranchId > 0 ? $assignedBranchId : ($sessionBranchId > 0 ? $sessionBranchId : $requestedBranchId);
	$isManagement = isGeofenceManagement($user, $userRoles);

	if ($branchId <= 0) {
		$cfgQuery = mysqli_query($conn, "SELECT * FROM " . $branchTable . " WHERE branch_latitude IS NOT NULL AND branch_longitude IS NOT NULL");
		$configuredBranches = [];
		if ($cfgQuery) {
			while ($cb = mysqli_fetch_assoc($cfgQuery)) {
				if (validLatitude($cb['branch_latitude']) && validLongitude($cb['branch_longitude'])) {
					$cbId = isset($cb['branch_id']) ? (int) $cb['branch_id'] : (isset($cb['id']) ? (int) $cb['id'] : 0);
					if ($cbId > 0) {
						$cb['_resolved_branch_id'] = $cbId;
						$configuredBranches[] = $cb;
					}
				}
			}
		}

		if (count($configuredBranches) === 1) {
			$branchId = (int) $configuredBranches[0]['_resolved_branch_id'];
		} elseif (count($configuredBranches) === 0) {
			return [
				'error' => 'GEOFENCE_BRANCH_NOT_CONFIGURED',
				'branch_name' => 'Office Branch',
				'branch_id' => 0,
				'is_management' => $isManagement
			];
		} else {
			return ['error' => 'BRANCH_NOT_ASSIGNED'];
		}
	}

	$bq = mysqli_query($conn, "SELECT * FROM " . $branchTable . " WHERE branch_id='" . (int) $branchId . "' LIMIT 1");
	if ($bq === false && tableColumnExists($conn, $branchTable, 'id')) {
		$bq = mysqli_query($conn, "SELECT * FROM " . $branchTable . " WHERE id='" . (int) $branchId . "' LIMIT 1");
	}
	if ($bq === false) {
		return [
			'error' => 'BRANCH_QUERY_ERROR',
			'branch_id' => $branchId,
			'branch_table' => $branchTable,
			'db_error' => mysqli_error($conn)
		];
	}
	$branch = mysqli_fetch_assoc($bq);

	if (!$branch) {
		return [
			'error' => 'BRANCH_NOT_FOUND',
			'branch_id' => $branchId,
			'branch_table' => $branchTable,
			'assigned_branch_id' => $assignedBranchId,
			'session_branch_id' => $sessionBranchId,
			'is_management' => $isManagement
		];
	}

	$branchLat = (isset($branch['branch_latitude']) && validLatitude($branch['branch_latitude'])) ? (float) $branch['branch_latitude'] : null;
	$branchLng = (isset($branch['branch_longitude']) && validLongitude($branch['branch_longitude'])) ? (float) $branch['branch_longitude'] : null;
	$radius = isset($branch['geofence_radius_meters']) && is_numeric($branch['geofence_radius_meters']) ? (int) $branch['geofence_radius_meters'] : 100;
	if ($radius < 20)
		$radius = 100;
	if ($radius > 2000)
		$radius = 2000;

	return [
		'user' => $user,
		'branch_id' => $branchId,
		'branch_name' => $branch['branch_name'] ?? ($branch['name'] ?? 'Assigned Branch'),
		'branch_latitude' => $branchLat,
		'branch_longitude' => $branchLng,
		'radius' => $radius,
		'is_management' => $isManagement
	];
}

function validateGeofence($userLat, $userLng, $accuracy, $context, $override = false)
{
	$MAX_GPS_ACCURACY = 100.0;      // Standard reliable GPS accuracy threshold.
	$MODERATE_ACCURACY_LIMIT = 250.0; // Indoor Wi-Fi / fused location threshold.
	$MAX_ACCURACY_BUFFER = 35.0;    // Never silently inflate configured radius by > 35m.

	if ($context['branch_latitude'] === null || $context['branch_longitude'] === null) {
		return [
			'allowed' => false,
			'code' => 'GEOFENCE_BRANCH_NOT_CONFIGURED',
			'distance' => null,
			'accuracy' => $accuracy,
			'status' => 'BRANCH_NOT_CONFIGURED',
			'max_accuracy' => $MAX_GPS_ACCURACY
		];
	}

	if ($userLat === null || $userLng === null) {
		return [
			'allowed' => false,
			'code' => 'GEOFENCE_GPS_REQUIRED',
			'distance' => null,
			'accuracy' => $accuracy,
			'status' => 'GPS_REQUIRED',
			'max_accuracy' => $MAX_GPS_ACCURACY
		];
	}

	$distance = calculateDistanceMeters($userLat, $userLng, $context['branch_latitude'], $context['branch_longitude']);
	if ($distance === null) {
		return [
			'allowed' => false,
			'code' => 'GEOFENCE_INVALID_GPS',
			'distance' => null,
			'accuracy' => $accuracy,
			'status' => 'INVALID_GPS',
			'max_accuracy' => $MAX_GPS_ACCURACY
		];
	}

	if ($override && !empty($context['is_management'])) {
		return [
			'allowed' => true,
			'code' => 'ALLOWED',
			'distance' => $distance,
			'accuracy' => $accuracy,
			'status' => 'ALLOWED_OVERRIDE',
			'effective_radius' => $context['radius'],
			'max_accuracy' => $MAX_GPS_ACCURACY
		];
	}

	if ($accuracy === null || $accuracy <= 0) {
		if ($distance <= $context['radius']) {
			return [
				'allowed' => true,
				'code' => 'ALLOWED',
				'distance' => $distance,
				'accuracy' => 0.0,
				'status' => 'ALLOWED_NO_ACCURACY_IN_RADIUS',
				'effective_radius' => $context['radius'],
				'max_accuracy' => $MAX_GPS_ACCURACY
			];
		}

		return [
			'allowed' => false,
			'code' => 'GEOFENCE_LOW_ACCURACY',
			'distance' => $distance,
			'accuracy' => $accuracy,
			'status' => 'LOW_ACCURACY',
			'effective_radius' => $context['radius'],
			'max_accuracy' => $MAX_GPS_ACCURACY
		];
	}

	// Tier 1: Reliable GPS (<= 100m) -> allow up to 35m accuracy buffer.
	if ($accuracy <= $MAX_GPS_ACCURACY) {
		$accuracyBuffer = min($accuracy, $MAX_ACCURACY_BUFFER);
		$effectiveRadius = $context['radius'] + $accuracyBuffer;
		if ($distance <= $effectiveRadius) {
			return [
				'allowed' => true,
				'code' => 'ALLOWED',
				'distance' => $distance,
				'accuracy' => $accuracy,
				'status' => ($distance <= $context['radius'] ? 'ALLOWED' : 'ALLOWED_WITH_ACCURACY_BUFFER'),
				'effective_radius' => $effectiveRadius,
				'max_accuracy' => $MAX_GPS_ACCURACY
			];
		}

		return [
			'allowed' => false,
			'code' => 'GEOFENCE_REJECTED',
			'distance' => $distance,
			'accuracy' => $accuracy,
			'status' => 'REJECTED_GEOFENCE',
			'effective_radius' => $effectiveRadius,
			'max_accuracy' => $MAX_GPS_ACCURACY
		];
	}

	// Tier 2: Moderate indoor Wi-Fi / fused accuracy (100m - 250m) -> allow small 25m buffer.
	if ($accuracy <= $MODERATE_ACCURACY_LIMIT) {
		$effectiveRadius = $context['radius'] + 25.0;
		if ($distance <= $effectiveRadius) {
			return [
				'allowed' => true,
				'code' => 'ALLOWED',
				'distance' => $distance,
				'accuracy' => $accuracy,
				'status' => ($distance <= $context['radius'] ? 'ALLOWED_MODERATE_ACCURACY' : 'ALLOWED_WITH_ACCURACY_BUFFER'),
				'effective_radius' => $effectiveRadius,
				'max_accuracy' => $MAX_GPS_ACCURACY
			];
		}

		return [
			'allowed' => false,
			'code' => 'GEOFENCE_REJECTED',
			'distance' => $distance,
			'accuracy' => $accuracy,
			'status' => 'REJECTED_GEOFENCE',
			'effective_radius' => $effectiveRadius,
			'max_accuracy' => $MAX_GPS_ACCURACY
		];
	}

	// Tier 3: Coarse accuracy (> 250m, e.g. ±2000m cell/indoor fallback).
	// Never inflate the geofence radius, but accept if the reported coordinate is
	// strictly inside the configured branch radius.
	if ($distance <= $context['radius']) {
		return [
			'allowed' => true,
			'code' => 'ALLOWED',
			'distance' => $distance,
			'accuracy' => $accuracy,
			'status' => 'ALLOWED_COARSE_IN_RADIUS',
			'effective_radius' => $context['radius'],
			'max_accuracy' => $MAX_GPS_ACCURACY
		];
	}

	return [
		'allowed' => false,
		'code' => 'GEOFENCE_LOW_ACCURACY',
		'distance' => $distance,
		'accuracy' => $accuracy,
		'status' => 'LOW_ACCURACY',
		'effective_radius' => $context['radius'],
		'max_accuracy' => $MAX_GPS_ACCURACY
	];
}

function safeBranchNameForResponse($name)
{
	return str_replace('|', ' ', (string) $name);
}

function echoGeofenceFailure($validation, $context, $userLat, $userLng)
{
	$code = $validation['code'];
	$accuracy = isset($validation['accuracy']) && is_numeric($validation['accuracy']) ? round((float) $validation['accuracy']) : 0;
	$distance = isset($validation['distance']) && is_numeric($validation['distance']) ? round((float) $validation['distance']) : 0;

	if ($code === 'GEOFENCE_LOW_ACCURACY') {
		echo 'GEOFENCE_LOW_ACCURACY|' .
			$accuracy . '|' .
			round((float) $validation['max_accuracy']) . '|' .
			($validation['distance'] !== null ? $distance : '') . '|' .
			(int) $context['radius'] . '|' .
			safeBranchNameForResponse($context['branch_name']) . '|' .
			($userLat !== null ? $userLat : '') . '|' .
			($userLng !== null ? $userLng : '') . '|' .
			$context['branch_latitude'] . '|' .
			$context['branch_longitude'] . '|' .
			(int) $context['branch_id'] . '|' .
			(!empty($context['is_management']) ? '1' : '0');
		return;
	}

	if ($code === 'GEOFENCE_BRANCH_NOT_CONFIGURED') {
		echo 'GEOFENCE_BRANCH_NOT_CONFIGURED|' . safeBranchNameForResponse($context['branch_name']) . '|' . (int) $context['branch_id'];
		return;
	}

	if ($code === 'GEOFENCE_GPS_REQUIRED' || $code === 'GEOFENCE_INVALID_GPS') {
		echo $code;
		return;
	}

	echo 'GEOFENCE_REJECTED|' .
		$distance . '|' .
		(int) $context['radius'] . '|' .
		safeBranchNameForResponse($context['branch_name']) . '|' .
		($userLat !== null ? $userLat : '') . '|' .
		($userLng !== null ? $userLng : '') . '|' .
		$context['branch_latitude'] . '|' .
		$context['branch_longitude'] . '|' .
		$accuracy . '|0|' .
		(int) $context['branch_id'] . '|' .
		(!empty($context['is_management']) ? '1' : '0');
}

$branchTableName = (isset($masterBranchDetailsTbl) && !empty($masterBranchDetailsTbl))
	? $masterBranchDetailsTbl
	: 'branch_details';
$userTableName = (isset($masterUserDetailsTbl) && !empty($masterUserDetailsTbl))
	? $masterUserDetailsTbl
	: 'user_table';
$punchTableName = (isset($masterAttendencePunchDetailsTbl) && !empty($masterAttendencePunchDetailsTbl))
	? $masterAttendencePunchDetailsTbl
	: 'master_attendance_punch_details';
$attendanceDeviceLogsTable = (isset($masterAttendanceDeviceLogsTbl) && !empty($masterAttendanceDeviceLogsTbl))
	? $masterAttendanceDeviceLogsTbl
	: 'master_attendance_device_logs';

if (isset($_SESSION['userDataLenstaxCrm']['user_id']) && $_SESSION['userDataLenstaxCrm']['user_id'] != "") {
	$role = $_POST["status"];
	if ($role == "generateInTime") {
		$userId = $_POST['userId'];
		$todayDate = $_POST['todayDate'];
		$todayIntime = $_POST['todayIntime'];

		$formattedDate = date("d/m/Y", strtotime(str_replace('/', '-', $todayDate)));

		if (empty($todayIntime)) {
			$delete = mysqli_query($conn, "delete from master_attendance_punch_details where employee_id='" . $userId . "' and fetched_date='" . $formattedDate . "'");
			if ($delete) {
				echo "3"; // Return '3' for successful deletion
			} else {
				echo "0";
			}
			exit();
		}

		if ($todayIntime < '12:00' || $todayIntime >= '13:30') {
			$selectInTIme = mysqli_num_rows(mysqli_query($conn, "select in_time from master_attendance_punch_details where employee_id='" . $userId . "' and fetched_date='" . $formattedDate . "'"));
			if ($selectInTIme == 0) {
				$insert = mysqli_query($conn, "insert into master_attendance_punch_details set employee_id='" . $userId . "', in_time='" . $todayIntime . "', taken_over_time='0:00', fetched_date='" . $formattedDate . "', created_date_time='" . date('Y-m-d H:i:s') . "'");
				if ($insert) {
					echo "1";
				} else {
					echo "0";
				}
			} else {
				$update = mysqli_query($conn, "update master_attendance_punch_details set in_time='" . $todayIntime . "' where employee_id='" . $userId . "' and fetched_date='" . $formattedDate . "'");
				if ($update) {
					echo "1";
				} else {
					echo "0";
				}
			}
		} else {
			echo "2";
		}

	} else if ($role == "generateOutTime") {
		$userId = $_POST['userId'];
		$todayDate = $_POST['todayDate'];
		$todayIntime = $_POST['todayIntime'];
		$todayOuttime = $_POST['todayOuttime'];
		$inactiveStart = $_POST['inactiveStart'] ?? '';
		$inactiveEnd = $_POST['inactiveEnd'] ?? '';
		$inactiveStartSql = !empty($inactiveStart) ? "'$inactiveStart'" : "NULL";
		$inactiveEndSql = !empty($inactiveEnd) ? "'$inactiveEnd'" : "NULL";

		$formattedDate = date("d/m/Y", strtotime(str_replace('/', '-', $todayDate)));

		if (empty($todayOuttime)) {
			$update = mysqli_query($conn, "update master_attendance_punch_details set out_time=NULL, inactive_start_time=$inactiveStartSql, inactive_end_time=$inactiveEndSql, work_time=NULL, over_time=NULL, taken_over_time=NULL, rest_over_time=NULL, update_date_time='" . date('Y-m-d H:i:s') . "' where employee_id='" . $userId . "' and fetched_date='" . $formattedDate . "'");
			if ($update) {
				echo "4|"; // Return '4' for successful clearing of out-time
			} else {
				echo "0|0";
			}
			exit();
		}

		$workHours = '';
		$overtimeHours = '';

		if (!empty($todayIntime) && !empty($todayOuttime)) {

			// ---- Parse times safely to minutes ----
			$partsIn = explode(':', $todayIntime);
			$partsOut = explode(':', $todayOuttime);

			$inH = (int) ($partsIn[0] ?? 0);
			$inM = (int) ($partsIn[1] ?? 0);
			$outH = (int) ($partsOut[0] ?? 0);
			$outM = (int) ($partsOut[1] ?? 0);

			$inMinutes = $inH * 60 + $inM;
			$outMinutes = $outH * 60 + $outM;

			// Handle overnight shifts (out < in -> add 24h)
			$diff = $outMinutes - $inMinutes;
			if ($diff < 0)
				$diff += 24 * 60;

			$inactiveMinutes = 0;
			if (!empty($inactiveStart) && !empty($inactiveEnd)) {
				$partsInactStart = explode(':', $inactiveStart);
				$partsInactEnd = explode(':', $inactiveEnd);
				$inactStartH = (int) ($partsInactStart[0] ?? 0);
				$inactStartM = (int) ($partsInactStart[1] ?? 0);
				$inactEndH = (int) ($partsInactEnd[0] ?? 0);
				$inactEndM = (int) ($partsInactEnd[1] ?? 0);

				$inactStartMins = $inactStartH * 60 + $inactStartM;
				$inactEndMins = $inactEndH * 60 + $inactEndM;

				$inactDiff = $inactEndMins - $inactStartMins;
				if ($inactDiff < 0)
					$inactDiff += 24 * 60;

				$inactiveMinutes = $inactDiff;
			}

			$diff -= $inactiveMinutes;
			if ($diff < 0)
				$diff = 0;

			// ---- Work hours HH:MM ----
			$workHH = str_pad(intdiv($diff, 60), 2, '0', STR_PAD_LEFT);
			$workMM = str_pad($diff % 60, 2, '0', STR_PAD_LEFT);
			$workHours = $workHH . ':' . $workMM;

			// ---- New rules for STANDARD minutes ----
			$elevenAM = 11 * 60;   // 11:00
			$twelvePM = 12 * 60;   // 12:00
			$oneThirtyPM = 13 * 60 + 30; // 13:30
			$threePM = 15 * 60;   // 15:00

			if ($inMinutes < $elevenAM) {
				// Rule A: in < 11:00 -> 8 hours standard
				$standardMinutes = 8 * 60;
			} elseif ($inMinutes >= $elevenAM && $inMinutes < $twelvePM) {
				// Rule B: 11:00 <= in <= 12:00 -> 9 hours standard
				$standardMinutes = 9 * 60;
			} elseif ($inMinutes >= $oneThirtyPM && $inMinutes <= $threePM) {
				// Rule C: 13:30 <= in <= 15:00 -> 8 hours standard
				$standardMinutes = 8 * 60;
			}

			// ---- Overtime = max(0, work - standard) ----
			$otMinutes = max(0, $diff - $standardMinutes);
			$otHH = str_pad(intdiv($otMinutes, 60), 2, '0', STR_PAD_LEFT);
			$otMM = str_pad($otMinutes % 60, 2, '0', STR_PAD_LEFT);
			$overtimeHours = $otHH . ':' . $otMM;
		}
		$update = mysqli_query($conn, "update master_attendance_punch_details set out_time='" . $todayOuttime . "', inactive_start_time=$inactiveStartSql, inactive_end_time=$inactiveEndSql, work_time='" . $workHours . "',over_time='" . $overtimeHours . "',  taken_over_time='0:00',  rest_over_time='" . $overtimeHours . "', update_date_time='" . date('Y-m-d H:i:s') . "' where employee_id='" . $userId . "' and fetched_date='" . $formattedDate . "'");
		if ($update) {
			echo "1|" . $workHours;
		} else {
			echo "0|0";
		}
	} else if ($role == "generateInTimeGeofence") {
		ensureGeofenceSchema($conn, $branchTableName, $userTableName, $punchTableName, $attendanceDeviceLogsTable);

		$userId = (string) $_SESSION['userDataLenstaxCrm']['user_id'];
		$userIdEsc = mysqli_real_escape_string($conn, $userId);
		$formattedDate = date('d/m/Y');
		$todayIntime = date('H:i');

		$userLat = getPostedCoordinate('latitude', true);
		$userLng = getPostedCoordinate('longitude', false);
		$accuracy = getPostedAccuracy();
		$requestedBranchId = $_POST['branchId'] ?? 0;
		$override = isset($_POST['override']) && $_POST['override'] == '1';

		$devInfo = parseClientDevice(trim((string) ($_POST['deviceName'] ?? '')));
		$rolesForUser = (isset($user_roles) && is_array($user_roles)) ? $user_roles : [];
		$context = geofenceContext($conn, $userId, $requestedBranchId, $userTableName, $branchTableName, $rolesForUser);

		if (isset($context['error'])) {
			if ($context['error'] === 'GEOFENCE_BRANCH_NOT_CONFIGURED') {
				echo 'GEOFENCE_BRANCH_NOT_CONFIGURED|' . safeBranchNameForResponse($context['branch_name'] ?? 'Office Branch') . '|' . (int) ($context['branch_id'] ?? 0);
			} else if ($context['error'] === 'BRANCH_NOT_FOUND') {
				echo 'BRANCH_NOT_FOUND|' . (int) ($context['branch_id'] ?? 0) . '|' . ($context['branch_table'] ?? $branchTableName);
			} else if ($context['error'] === 'BRANCH_QUERY_ERROR') {
				echo 'BRANCH_QUERY_ERROR|' . (int) ($context['branch_id'] ?? 0) . '|' . ($context['branch_table'] ?? $branchTableName) . '|' . ($context['db_error'] ?? '');
			} else {
				echo $context['error'];
			}
			exit();
		}

		if (isGeofenceAdminExcluded($context['user'])) {
			echo 'ADMIN_NOT_ALLOWED';
			exit();
		}

		$validation = validateGeofence($userLat, $userLng, $accuracy, $context, $override);

		if (!$validation['allowed']) {
			logAttendanceDevice($conn, $attendanceDeviceLogsTable, [
				'employee_id' => $userId,
				'branch_id' => $context['branch_id'],
				'punch_type' => 'IN',
				'punch_date' => $formattedDate,
				'punch_time' => $todayIntime,
				'latitude' => $userLat,
				'longitude' => $userLng,
				'accuracy' => $accuracy,
				'distance' => $validation['distance'],
				'radius' => $context['radius'],
				'status' => $validation['status'],
				'device_name' => $devInfo['device_name'],
				'device_type' => $devInfo['device_type'],
				'browser' => $devInfo['browser'],
				'operating_system' => $devInfo['operating_system'],
				'ip_address' => $devInfo['ip_address'],
				'user_agent' => $devInfo['user_agent'],
				'remarks' => 'Punch in rejected. Raw distance=' . ($validation['distance'] !== null ? round($validation['distance'], 2) : 'N/A') . 'm, GPS accuracy=' . ($accuracy !== null ? round($accuracy, 2) : 'N/A') . 'm, configured radius=' . $context['radius'] . 'm.'
			]);
			echoGeofenceFailure($validation, $context, $userLat, $userLng);
			exit();
		}

		$check = mysqli_query($conn, "SELECT id, in_time, out_time FROM " . $punchTableName . " WHERE employee_id='" . $userIdEsc . "' AND fetched_date='" . $formattedDate . "' LIMIT 1");
		$existing = $check ? mysqli_fetch_assoc($check) : null;

		if ($existing && !empty($existing['in_time']) && trim($existing['in_time']) !== '--:--') {
			echo 'ALREADY_PUNCHED_IN|' . trim($existing['in_time']);
			exit();
		}

		$latVal = (float) $userLat;
		$lngVal = (float) $userLng;
		$accVal = ($accuracy !== null) ? (float) $accuracy : 0.0;
		$distVal = (float) $validation['distance'];
		$deviceEsc = mysqli_real_escape_string($conn, $devInfo['device_name']);
		$branchId = (int) $context['branch_id'];

		if ($existing) {
			$punchId = (int) $existing['id'];
			$execute = mysqli_query($conn, "UPDATE " . $punchTableName . " SET
					in_time='" . $todayIntime . "',
					branch_id=" . $branchId . ",
					in_latitude=" . $latVal . ",
					in_longitude=" . $lngVal . ",
					in_accuracy_meters=" . $accVal . ",
					in_distance_meters=" . $distVal . ",
					in_device='" . $deviceEsc . "',
					update_date_time='" . date('Y-m-d H:i:s') . "'
					WHERE id=" . $punchId);
		} else {
			$execute = mysqli_query($conn, "INSERT INTO " . $punchTableName . " SET
					employee_id='" . $userIdEsc . "',
					branch_id=" . $branchId . ",
					in_time='" . $todayIntime . "',
					in_latitude=" . $latVal . ",
					in_longitude=" . $lngVal . ",
					in_accuracy_meters=" . $accVal . ",
					in_distance_meters=" . $distVal . ",
					in_device='" . $deviceEsc . "',
					taken_over_time='0:00',
					fetched_date='" . $formattedDate . "',
					created_date_time='" . date('Y-m-d H:i:s') . "'");
			$punchId = $execute ? mysqli_insert_id($conn) : null;
		}

		if (!$execute) {
			echo 'DB_ERROR';
			exit();
		}

		logAttendanceDevice($conn, $attendanceDeviceLogsTable, [
			'punch_id' => $punchId,
			'employee_id' => $userId,
			'branch_id' => $branchId,
			'punch_type' => 'IN',
			'punch_date' => $formattedDate,
			'punch_time' => $todayIntime,
			'latitude' => $userLat,
			'longitude' => $userLng,
			'accuracy' => $accuracy,
			'distance' => $validation['distance'],
			'radius' => $context['radius'],
			'status' => $validation['status'],
			'device_name' => $devInfo['device_name'],
			'device_type' => $devInfo['device_type'],
			'browser' => $devInfo['browser'],
			'operating_system' => $devInfo['operating_system'],
			'ip_address' => $devInfo['ip_address'],
			'user_agent' => $devInfo['user_agent'],
			'remarks' => 'Punch in accepted. Raw Haversine distance=' . round($validation['distance'], 2) . 'm, GPS accuracy=+-' . round($accuracy, 2) . 'm, configured radius=' . $context['radius'] . 'm, status=' . $validation['status'] . '.'
		]);

		echo '1|' . round($validation['distance']) . '|' . round($accuracy) . '|' . (int) $context['radius'] . '|' . $validation['status'] . '|' . $todayIntime;
		exit();
	} else if ($role == "generateOutTimeGeofence") {
		ensureGeofenceSchema($conn, $branchTableName, $userTableName, $punchTableName, $attendanceDeviceLogsTable);

		$userId = (string) $_SESSION['userDataLenstaxCrm']['user_id'];
		$userIdEsc = mysqli_real_escape_string($conn, $userId);
		$formattedDate = date('d/m/Y');
		$todayOuttime = date('H:i');

		$userLat = getPostedCoordinate('latitude', true);
		$userLng = getPostedCoordinate('longitude', false);
		$accuracy = getPostedAccuracy();
		$requestedBranchId = $_POST['branchId'] ?? 0;
		$override = isset($_POST['override']) && $_POST['override'] == '1';

		$devInfo = parseClientDevice(trim((string) ($_POST['deviceName'] ?? '')));
		$rolesForUser = (isset($user_roles) && is_array($user_roles)) ? $user_roles : [];
		$context = geofenceContext($conn, $userId, $requestedBranchId, $userTableName, $branchTableName, $rolesForUser);

		if (isset($context['error'])) {
			if ($context['error'] === 'GEOFENCE_BRANCH_NOT_CONFIGURED') {
				echo 'GEOFENCE_BRANCH_NOT_CONFIGURED|' . safeBranchNameForResponse($context['branch_name'] ?? 'Office Branch') . '|' . (int) ($context['branch_id'] ?? 0);
			} else if ($context['error'] === 'BRANCH_NOT_FOUND') {
				echo 'BRANCH_NOT_FOUND|' . (int) ($context['branch_id'] ?? 0) . '|' . ($context['branch_table'] ?? $branchTableName);
			} else if ($context['error'] === 'BRANCH_QUERY_ERROR') {
				echo 'BRANCH_QUERY_ERROR|' . (int) ($context['branch_id'] ?? 0) . '|' . ($context['branch_table'] ?? $branchTableName) . '|' . ($context['db_error'] ?? '');
			} else {
				echo $context['error'];
			}
			exit();
		}

		if (isGeofenceAdminExcluded($context['user'])) {
			echo 'ADMIN_NOT_ALLOWED';
			exit();
		}

		$check = mysqli_query($conn, "SELECT id, in_time, out_time, inactive_start_time, inactive_end_time FROM " . $punchTableName . " WHERE employee_id='" . $userIdEsc . "' AND fetched_date='" . $formattedDate . "' LIMIT 1");
		$punchRow = $check ? mysqli_fetch_assoc($check) : null;

		if (!$punchRow || empty($punchRow['in_time']) || trim($punchRow['in_time']) === '--:--') {
			echo 'NO_PUNCH_IN';
			exit();
		}

		if (!empty($punchRow['out_time']) && trim($punchRow['out_time']) !== '--:--') {
			echo 'ALREADY_PUNCHED_OUT|' . trim($punchRow['out_time']);
			exit();
		}

		$validation = validateGeofence($userLat, $userLng, $accuracy, $context, $override);

		if (!$validation['allowed']) {
			logAttendanceDevice($conn, $attendanceDeviceLogsTable, [
				'punch_id' => $punchRow['id'],
				'employee_id' => $userId,
				'branch_id' => $context['branch_id'],
				'punch_type' => 'OUT',
				'punch_date' => $formattedDate,
				'punch_time' => $todayOuttime,
				'latitude' => $userLat,
				'longitude' => $userLng,
				'accuracy' => $accuracy,
				'distance' => $validation['distance'],
				'radius' => $context['radius'],
				'status' => $validation['status'],
				'device_name' => $devInfo['device_name'],
				'device_type' => $devInfo['device_type'],
				'browser' => $devInfo['browser'],
				'operating_system' => $devInfo['operating_system'],
				'ip_address' => $devInfo['ip_address'],
				'user_agent' => $devInfo['user_agent'],
				'remarks' => 'Punch out rejected. Raw distance=' . ($validation['distance'] !== null ? round($validation['distance'], 2) : 'N/A') . 'm, GPS accuracy=' . ($accuracy !== null ? round($accuracy, 2) : 'N/A') . 'm, configured radius=' . $context['radius'] . 'm.'
			]);
			echoGeofenceFailure($validation, $context, $userLat, $userLng);
			exit();
		}

		$todayIntime = trim($punchRow['in_time']);
		list($workHours, $overtimeHours) = calculateLenstaxWorkSummary(
			$todayIntime,
			$todayOuttime,
			$punchRow['inactive_start_time'] ?? '',
			$punchRow['inactive_end_time'] ?? ''
		);

		$latVal = (float) $userLat;
		$lngVal = (float) $userLng;
		$accVal = ($accuracy !== null) ? (float) $accuracy : 0.0;
		$distVal = (float) $validation['distance'];
		$deviceEsc = mysqli_real_escape_string($conn, $devInfo['device_name']);

		$update = mysqli_query($conn, "UPDATE " . $punchTableName . " SET
				branch_id=" . (int) $context['branch_id'] . ",
				out_time='" . $todayOuttime . "',
				out_latitude=" . $latVal . ",
				out_longitude=" . $lngVal . ",
				out_accuracy_meters=" . $accVal . ",
				out_distance_meters=" . $distVal . ",
				out_device='" . $deviceEsc . "',
				work_time='" . $workHours . "',
				over_time='" . $overtimeHours . "',
				taken_over_time='0:00',
				rest_over_time='" . $overtimeHours . "',
				update_date_time='" . date('Y-m-d H:i:s') . "'
				WHERE id=" . (int) $punchRow['id']);

		if (!$update) {
			echo 'DB_ERROR';
			exit();
		}

		logAttendanceDevice($conn, $attendanceDeviceLogsTable, [
			'punch_id' => $punchRow['id'],
			'employee_id' => $userId,
			'branch_id' => $context['branch_id'],
			'punch_type' => 'OUT',
			'punch_date' => $formattedDate,
			'punch_time' => $todayOuttime,
			'latitude' => $userLat,
			'longitude' => $userLng,
			'accuracy' => $accuracy,
			'distance' => $validation['distance'],
			'radius' => $context['radius'],
			'status' => $validation['status'],
			'device_name' => $devInfo['device_name'],
			'device_type' => $devInfo['device_type'],
			'browser' => $devInfo['browser'],
			'operating_system' => $devInfo['operating_system'],
			'ip_address' => $devInfo['ip_address'],
			'user_agent' => $devInfo['user_agent'],
			'remarks' => 'Punch out accepted. Raw Haversine distance=' . round($validation['distance'], 2) . 'm, GPS accuracy=+-' . round($accuracy, 2) . 'm, configured radius=' . $context['radius'] . 'm, status=' . $validation['status'] . '.'
		]);

		echo '1|' . $workHours . '|' . round($validation['distance']) . '|' . round($accuracy) . '|' . (int) $context['radius'] . '|' . $validation['status'] . '|' . $todayOuttime;
		exit();
	} else if ($role == "saveBranchGeofence") {
		ensureGeofenceSchema($conn, $branchTableName, $userTableName, $punchTableName, $attendanceDeviceLogsTable);

		$rolesForUser = (isset($user_roles) && is_array($user_roles)) ? $user_roles : [];
		$sessionUserId = (string) ($_SESSION['userDataLenstaxCrm']['user_id'] ?? '');
		$userIdEsc = mysqli_real_escape_string($conn, $sessionUserId);
		$uq = mysqli_query($conn, "SELECT * FROM " . $userTableName . " WHERE user_id='" . $userIdEsc . "' LIMIT 1");
		$uRow = $uq ? mysqli_fetch_assoc($uq) : [];

		if (!isGeofenceManagement($uRow, $rolesForUser)) {
			echo json_encode(['status' => 0, 'message' => 'Only management can update branch geofence settings.']);
			exit();
		}

		$branchId = isset($_POST['branch_id']) && is_numeric($_POST['branch_id']) ? (int) $_POST['branch_id'] : 0;
		$branchName = trim((string) ($_POST['branch_name'] ?? ''));
		$lat = $_POST['branch_latitude'] ?? '';
		$lng = $_POST['branch_longitude'] ?? '';
		$radius = isset($_POST['geofence_radius_meters']) && is_numeric($_POST['geofence_radius_meters']) ? (int) $_POST['geofence_radius_meters'] : 100;

		if (!validLatitude($lat) || !validLongitude($lng)) {
			echo json_encode(['status' => 0, 'message' => 'Please enter valid branch latitude and longitude.']);
			exit();
		}

		if ($radius < 20)
			$radius = 20;
		if ($radius > 2000)
			$radius = 2000;

		$latVal = (float) $lat;
		$lngVal = (float) $lng;
		$ok = false;

		if ($branchId > 0) {
			$nameSql = $branchName !== '' ? ", branch_name='" . mysqli_real_escape_string($conn, $branchName) . "'" : "";
			$ok = mysqli_query($conn, "UPDATE " . $branchTableName . " SET branch_latitude=" . $latVal . ", branch_longitude=" . $lngVal . ", geofence_radius_meters=" . $radius . $nameSql . " WHERE branch_id=" . $branchId);
		} else {
			if ($branchName === '')
				$branchName = 'Main Branch';
			$nameEsc = mysqli_real_escape_string($conn, $branchName);
			$ok = mysqli_query($conn, "INSERT INTO " . $branchTableName . " (branch_name, branch_latitude, branch_longitude, geofence_radius_meters, status) VALUES ('" . $nameEsc . "', " . $latVal . ", " . $lngVal . ", " . $radius . ", 1)");
			if ($ok) {
				$branchId = (int) mysqli_insert_id($conn);
			}
		}

		$assignUnassigned = isset($_POST['assign_unassigned']) && $_POST['assign_unassigned'] == '1';
		if ($ok && $assignUnassigned && $branchId > 0) {
			mysqli_query($conn, "UPDATE " . $userTableName . " SET branch_id=" . $branchId . " WHERE branch_id IS NULL OR branch_id=0");
		}

		$assignSelf = isset($_POST['assign_self']) && $_POST['assign_self'] == '1';
		if ($ok && $assignSelf && $branchId > 0) {
			mysqli_query($conn, "UPDATE " . $userTableName . " SET branch_id=" . $branchId . " WHERE user_id='" . $userIdEsc . "'");
			$_SESSION['userDataLenstaxCrm']['branch_id'] = $branchId;
		}

		if ($ok) {
			echo json_encode(['status' => 1, 'branch_id' => $branchId, 'message' => 'Branch geofence saved successfully.']);
		} else {
			echo json_encode(['status' => 0, 'message' => 'Database error while saving branch geofence.']);
		}
		exit();
	}
} else {
	echo "4";
}
?>