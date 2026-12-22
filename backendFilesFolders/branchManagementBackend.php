<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=utf-8');
include '../base/databaseConnection.php';

if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || empty($_SESSION['userDataLenstaxCrm']['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access. Please login.']);
    exit;
}

// Auto-ensure geofence columns in master_branch_details exist safely
@mysqli_query($conn, "ALTER TABLE branch_details ADD COLUMN IF NOT EXISTS branch_latitude VARCHAR(50) DEFAULT NULL");
@mysqli_query($conn, "ALTER TABLE branch_details ADD COLUMN IF NOT EXISTS branch_longitude VARCHAR(50) DEFAULT NULL");
@mysqli_query($conn, "ALTER TABLE branch_details ADD COLUMN IF NOT EXISTS geofence_radius_meters INT DEFAULT 100");

$role = $_POST['role'] ?? $_GET['role'] ?? '';

switch ($role) {
    case 'addBranch':
        $branchName = trim($_POST['branch_name'] ?? '');
        $branchLocation = trim($_POST['branch_location'] ?? '');
        $branchAddress = trim($_POST['branch_address'] ?? '');
        $branchLatitude = trim($_POST['branch_latitude'] ?? '');
        $branchLongitude = trim($_POST['branch_longitude'] ?? '');
        $geofenceRadius = intval($_POST['geofence_radius_meters'] ?? 100);
        $status = isset($_POST['status']) ? intval($_POST['status']) : 1;

        if (empty($branchName)) {
            echo json_encode(['status' => 'error', 'message' => 'Branch Name is required.']);
            exit;
        }

        if ($geofenceRadius <= 0) {
            $geofenceRadius = 100;
        }

        // Check if branch name already exists
        $escapedName = mysqli_real_escape_string($conn, $branchName);
        $checkQuery = mysqli_query($conn, "SELECT branch_id FROM branch_details WHERE LOWER(branch_name) = LOWER('" . $escapedName . "')");
        if (mysqli_num_rows($checkQuery) > 0) {
            echo json_encode(['status' => 'error', 'message' => 'A branch with this name already exists.']);
            exit;
        }

        $escapedLocation = mysqli_real_escape_string($conn, $branchLocation);
        $escapedAddress = mysqli_real_escape_string($conn, $branchAddress);
        $latVal = ($branchLatitude !== '' && is_numeric($branchLatitude)) ? "'" . mysqli_real_escape_string($conn, $branchLatitude) . "'" : "NULL";
        $lngVal = ($branchLongitude !== '' && is_numeric($branchLongitude)) ? "'" . mysqli_real_escape_string($conn, $branchLongitude) . "'" : "NULL";

        $sql = "INSERT INTO branch_details 
                (branch_name, branch_location, branch_address, branch_latitude, branch_longitude, geofence_radius_meters, status, created_at, updated_at) 
                VALUES 
                ('" . $escapedName . "', '" . $escapedLocation . "', '" . $escapedAddress . "', " . $latVal . ", " . $lngVal . ", " . $geofenceRadius . ", " . $status . ", NOW(), NOW())";

        if (mysqli_query($conn, $sql)) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Branch added successfully!',
                'branch_id' => mysqli_insert_id($conn)
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . mysqli_error($conn)]);
        }
        break;

    case 'updateBranch':
        $branchId = intval($_POST['branch_id'] ?? 0);
        $branchName = trim($_POST['branch_name'] ?? '');
        $branchLocation = trim($_POST['branch_location'] ?? '');
        $branchAddress = trim($_POST['branch_address'] ?? '');
        $branchLatitude = trim($_POST['branch_latitude'] ?? '');
        $branchLongitude = trim($_POST['branch_longitude'] ?? '');
        $geofenceRadius = intval($_POST['geofence_radius_meters'] ?? 100);
        $status = isset($_POST['status']) ? intval($_POST['status']) : 1;

        if ($branchId <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid Branch ID.']);
            exit;
        }

        if (empty($branchName)) {
            echo json_encode(['status' => 'error', 'message' => 'Branch Name is required.']);
            exit;
        }

        if ($geofenceRadius <= 0) {
            $geofenceRadius = 100;
        }

        // Check duplicate name
        $escapedName = mysqli_real_escape_string($conn, $branchName);
        $checkQuery = mysqli_query($conn, "SELECT branch_id FROM branch_details WHERE LOWER(branch_name) = LOWER('" . $escapedName . "') AND branch_id != " . $branchId);
        if (mysqli_num_rows($checkQuery) > 0) {
            echo json_encode(['status' => 'error', 'message' => 'Another branch with this name already exists.']);
            exit;
        }

        $escapedLocation = mysqli_real_escape_string($conn, $branchLocation);
        $escapedAddress = mysqli_real_escape_string($conn, $branchAddress);
        $latVal = ($branchLatitude !== '' && is_numeric($branchLatitude)) ? "'" . mysqli_real_escape_string($conn, $branchLatitude) . "'" : "NULL";
        $lngVal = ($branchLongitude !== '' && is_numeric($branchLongitude)) ? "'" . mysqli_real_escape_string($conn, $branchLongitude) . "'" : "NULL";

        $sql = "UPDATE branch_details SET 
                branch_name = '" . $escapedName . "',
                branch_location = '" . $escapedLocation . "',
                branch_address = '" . $escapedAddress . "',
                branch_latitude = " . $latVal . ",
                branch_longitude = " . $lngVal . ",
                geofence_radius_meters = " . $geofenceRadius . ",
                status = " . $status . ",
                updated_at = NOW()
                WHERE branch_id = " . $branchId;

        if (mysqli_query($conn, $sql)) {
            echo json_encode(['status' => 'success', 'message' => 'Branch updated successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . mysqli_error($conn)]);
        }
        break;

    case 'getBranch':
        $branchId = intval($_POST['branch_id'] ?? $_GET['branch_id'] ?? 0);
        if ($branchId <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid Branch ID.']);
            exit;
        }

        $res = mysqli_query($conn, "SELECT * FROM branch_details WHERE branch_id = " . $branchId);
        if ($res && $row = mysqli_fetch_assoc($res)) {
            echo json_encode(['status' => 'success', 'data' => $row]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Branch not found.']);
        }
        break;

    case 'updateStatus':

    $branchId = intval($_POST['branch_id'] ?? 0);
    $status = trim($_POST['status'] ?? '');

    if ($branchId <= 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid Branch ID.'
        ]);
        exit;
    }

    // Allow only Active or Inactive
    if (!in_array($status, ['Active', 'Inactive'], true)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid branch status.'
        ]);
        exit;
    }

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE branch_details SET status = ?, updated_at = NOW() WHERE branch_id = ?"
    );

    if (!$stmt) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to prepare status update.'
        ]);
        exit;
    }

    mysqli_stmt_bind_param($stmt, "si", $status, $branchId);

    if (mysqli_stmt_execute($stmt)) {

        if (mysqli_stmt_affected_rows($stmt) >= 0) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Branch status updated to ' . $status . '!'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to update branch status.'
            ]);
        }

    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to update status.'
        ]);
    }

    mysqli_stmt_close($stmt);
    break;


case 'deleteBranch':

    $branchId = intval($_POST['branch_id'] ?? 0);

    if ($branchId <= 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid Branch ID.'
        ]);
        exit;
    }

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM branch_details WHERE branch_id = ?"
    );

    if (!$stmt) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to prepare delete query.'
        ]);
        exit;
    }

    mysqli_stmt_bind_param($stmt, "i", $branchId);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Branch deleted successfully!'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to delete branch: ' . mysqli_stmt_error($stmt)
        ]);
    }

    mysqli_stmt_close($stmt);
    break;

    case 'resolveLocation':
        $input = trim($_POST['query'] ?? $_GET['query'] ?? '');
        if (empty($input)) {
            echo json_encode(['status' => 'error', 'message' => 'Please provide a place name, coordinates, or Google Maps URL.']);
            exit;
        }

        // 1. Check if input is a URL
        if (preg_match('/^(http:\/\/|https:\/\/|www\.)/i', $input) || stripos($input, 'maps.app.goo.gl') !== false || stripos($input, 'google.com/maps') !== false || stripos($input, 'goo.gl/maps') !== false) {
            $url = $input;
            if (strpos($url, 'http') !== 0) {
                $url = 'https://' . $url;
            }

            // Expand short URL if needed
            $finalUrl = $url;
            if (function_exists('curl_init')) {
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_HEADER, true);
                curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');
                curl_setopt($ch, CURLOPT_TIMEOUT, 12);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                $content = curl_exec($ch);
                $finalUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL) ?: $url;
                curl_close($ch);
            }

            $lat = null;
            $lng = null;
            $placeName = '';

            // Extract lat/lng from URL patterns
            // Pattern A: /@(-?\d+\.\d+),(-?\d+\.\d+)
            if (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $finalUrl, $m)) {
                $lat = floatval($m[1]);
                $lng = floatval($m[2]);
            }
            // Pattern B: !3d(-?\d+\.\d+)!4d(-?\d+\.\d+)
            elseif (preg_match('/!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/', $finalUrl, $m)) {
                $lat = floatval($m[1]);
                $lng = floatval($m[2]);
            }
            // Pattern C: ?q=(-?\d+\.\d+),(-?\d+\.\d+) or &q=...
            elseif (preg_match('/[?&]q=(-?\d+\.\d+)[,%2C\s]+(-?\d+\.\d+)/i', $finalUrl, $m)) {
                $lat = floatval($m[1]);
                $lng = floatval($m[2]);
            }
            // Pattern D: ?ll=(-?\d+\.\d+),(-?\d+\.\d+)
            elseif (preg_match('/[?&]ll=(-?\d+\.\d+)[,%2C\s]+(-?\d+\.\d+)/i', $finalUrl, $m)) {
                $lat = floatval($m[1]);
                $lng = floatval($m[2]);
            }
            // Pattern E: query=(-?\d+\.\d+),(-?\d+\.\d+)
            elseif (preg_match('/query=(-?\d+\.\d+)[,%2C\s]+(-?\d+\.\d+)/i', $finalUrl, $m)) {
                $lat = floatval($m[1]);
                $lng = floatval($m[2]);
            }

            // Extract place name from URL /place/<name>/
            if (preg_match('/\/place\/([^\/@?#]+)/', $finalUrl, $pm)) {
                $placeName = urldecode(str_replace('+', ' ', $pm[1]));
            }

            if ($lat !== null && $lng !== null) {
                // Reverse geocode to get human address
                $revData = reverseGeocodeNominatim($lat, $lng);
                $displayName = $placeName ?: ($revData['display_name'] ?? "Location ({$lat}, {$lng})");
                $address = $revData['display_name'] ?? $placeName;

                echo json_encode([
                    'status' => 'success',
                    'type' => 'coordinates',
                    'lat' => $lat,
                    'lng' => $lng,
                    'place_name' => $placeName,
                    'display_name' => $displayName,
                    'address' => $address,
                    'resolved_url' => $finalUrl
                ]);
                exit;
            } elseif (!empty($placeName)) {
                // If coordinates weren't in URL, try geocoding placeName
                $geoResults = forwardGeocodeNominatim($placeName);
                if (!empty($geoResults)) {
                    $first = $geoResults[0];
                    echo json_encode([
                        'status' => 'success',
                        'type' => 'place_from_url',
                        'lat' => floatval($first['lat']),
                        'lng' => floatval($first['lon']),
                        'place_name' => $placeName,
                        'display_name' => $first['display_name'],
                        'address' => $first['display_name'],
                        'resolved_url' => $finalUrl
                    ]);
                    exit;
                }
            }

            echo json_encode([
                'status' => 'error',
                'message' => 'Could not extract coordinates from this Google Maps link. Please verify the link or enter the place name directly.',
                'resolved_url' => $finalUrl
            ]);
            exit;
        }

        // 2. Check if input is raw coordinates: "23.2399158, 87.8698915"
        if (preg_match('/^\s*(-?\d{1,2}(?:\.\d+)?)\s*[, ]\s*(-?\d{1,3}(?:\.\d+)?)\s*$/', $input, $coordMatch)) {
            $lat = floatval($coordMatch[1]);
            $lng = floatval($coordMatch[2]);

            if ($lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180) {
                $revData = reverseGeocodeNominatim($lat, $lng);
                echo json_encode([
                    'status' => 'success',
                    'type' => 'coordinates',
                    'lat' => $lat,
                    'lng' => $lng,
                    'display_name' => $revData['display_name'] ?? "Location ({$lat}, {$lng})",
                    'address' => $revData['display_name'] ?? ''
                ]);
                exit;
            }
        }

        // 3. Search as place name via Nominatim
        $geoResults = forwardGeocodeNominatim($input);
        if (!empty($geoResults)) {
            $formattedList = [];
            foreach ($geoResults as $item) {
                $formattedList[] = [
                    'lat' => floatval($item['lat']),
                    'lng' => floatval($item['lon']),
                    'display_name' => $item['display_name'],
                    'type' => $item['type'] ?? 'place'
                ];
            }

            echo json_encode([
                'status' => 'success',
                'type' => 'search_results',
                'results' => $formattedList,
                'first' => $formattedList[0]
            ]);
            exit;
        }

        echo json_encode(['status' => 'error', 'message' => 'No locations found matching "' . htmlspecialchars($input) . '". Try a different search term or paste coordinates.']);
        break;

    case 'calibrateBranch':
        $branchId = intval($_POST['branch_id'] ?? 0);
        $lat = isset($_POST['latitude']) && is_numeric($_POST['latitude']) ? floatval($_POST['latitude']) : null;
        $lng = isset($_POST['longitude']) && is_numeric($_POST['longitude']) ? floatval($_POST['longitude']) : null;
        $rad = isset($_POST['radius']) && is_numeric($_POST['radius']) ? intval($_POST['radius']) : null;

        if ($branchId <= 0 || $lat === null || $lng === null) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid parameters for branch calibration.']);
            exit;
        }

        if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid coordinates provided.']);
            exit;
        }

        $radSql = ($rad !== null && $rad >= 20) ? ", geofence_radius_meters=" . intval($rad) : "";
        $sql = "UPDATE branch_details SET 
                branch_latitude = '" . number_format($lat, 7, '.', '') . "',
                branch_longitude = '" . number_format($lng, 7, '.', '') . "'
                {$radSql}
                WHERE branch_id = " . $branchId;

        if (mysqli_query($conn, $sql)) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Branch location successfully calibrated to new coordinates!',
                'branch_id' => $branchId,
                'latitude' => $lat,
                'longitude' => $lng
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . mysqli_error($conn)]);
        }
        break;

    case 'adjustRadius':
        $branchId = intval($_POST['branch_id'] ?? 0);
        $radius = intval($_POST['radius'] ?? 0);

        if ($branchId <= 0 || $radius < 20 || $radius > 5000) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid branch or radius value (20-5000m).']);
            exit;
        }

        $sql = "UPDATE branch_details SET geofence_radius_meters = " . $radius . " WHERE branch_id = " . $branchId;
        if (mysqli_query($conn, $sql)) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Geofence radius updated to ' . $radius . ' meters!',
                'branch_id' => $branchId,
                'radius' => $radius
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update radius: ' . mysqli_error($conn)]);
        }
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
        break;
}

/**
 * Helper: Reverse geocode via OpenStreetMap Nominatim
 */
function reverseGeocodeNominatim($lat, $lng) {
    $url = "https://nominatim.openstreetmap.org/reverse?format=json&lat=" . urlencode($lat) . "&lon=" . urlencode($lng) . "&zoom=18&addressdetails=1";
    $opts = [
        'http' => [
            'method' => 'GET',
            'header' => "User-Agent: PurifyLooksBranchManager/1.0 (info@purifylooks.com)\r\nAccept-Language: en\r\n",
            'timeout' => 5
        ]
    ];
    $context = stream_context_create($opts);
    $json = @file_get_contents($url, false, $context);
    if ($json) {
        return json_decode($json, true);
    }
    return null;
}

/**
 * Helper: Forward geocode via OpenStreetMap Nominatim
 */
function forwardGeocodeNominatim($query) {
    $url = "https://nominatim.openstreetmap.org/search?format=json&q=" . urlencode($query) . "&limit=5&addressdetails=1";
    $opts = [
        'http' => [
            'method' => 'GET',
            'header' => "User-Agent: PurifyLooksBranchManager/1.0 (info@purifylooks.com)\r\nAccept-Language: en\r\n",
            'timeout' => 6
        ]
    ];
    $context = stream_context_create($opts);
    $json = @file_get_contents($url, false, $context);
    if ($json) {
        return json_decode($json, true);
    }
    return [];
}
