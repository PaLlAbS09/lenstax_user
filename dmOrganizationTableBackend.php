<?php
ob_start();
session_start();
include 'base/databaseConnection.php';

// Auth check
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
    header('Content-Type: application/json');
    echo json_encode(["draw" => 0, "recordsTotal" => 0, "recordsFiltered" => 0, "data" => []]);
    exit;
}

$userId   = $_SESSION['userDataLenstaxCrm']['user_id'];
$userRole = $_SESSION['userDataLenstaxCrm']['user_role'];

// DataTables params
$draw        = isset($_POST['draw'])   ? intval($_POST['draw'])   : 1;
$start       = isset($_POST['start'])  ? intval($_POST['start'])  : 0;
$length      = isset($_POST['length']) ? intval($_POST['length']) : 25;
$searchValue = isset($_POST['search']['value'])
    ? mysqli_real_escape_string($conn, trim($_POST['search']['value'])) : '';

$orderColumnIndex = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0;
$orderDir         = (isset($_POST['order'][0]['dir']) && $_POST['order'][0]['dir'] === 'desc') ? 'DESC' : 'ASC';

$orderableColumns = [0 => 'o.organization_id', 1 => 'o.organization_name'];
$orderBy = $orderableColumns[$orderColumnIndex] ?? 'o.organization_id';

// ── Base WHERE ─────────────────────────────────────────────────────────────
$baseWhere = "o.status = '1'";
if ($userRole != "1") {
    $esc = mysqli_real_escape_string($conn, $userId);
    $baseWhere .= " AND o.dedicated_manager = '$esc'";
}

$searchWhere = '';
if ($searchValue !== '') {
    $s = mysqli_real_escape_string($conn, $searchValue);
    $searchWhere = " AND (o.organization_id LIKE '%$s%'
                      OR o.organization_name LIKE '%$s%'
                      OR o.organization_pan  LIKE '%$s%'
                      OR o.organization_gst  LIKE '%$s%')";
}

// ── Incoming filter parameters ─────────────────────────────────────────────
$postMonth          = isset($_POST['filter_month'])          && (int)$_POST['filter_month'] > 0       ? (int)$_POST['filter_month']                              : 0;
$postYear           = isset($_POST['filter_year'])           && (int)$_POST['filter_year']  > 0       ? (int)$_POST['filter_year']                               : 0;
$postStatus         = isset($_POST['filter_status'])         && $_POST['filter_status']      !== ''    ? mysqli_real_escape_string($conn, trim($_POST['filter_status']))        : '';
$postService        = isset($_POST['filter_service'])        && $_POST['filter_service']     !== ''    ? mysqli_real_escape_string($conn, trim($_POST['filter_service']))       : '';
$postClassification = isset($_POST['filter_classification']) && (int)$_POST['filter_classification'] > 0 ? (int)$_POST['filter_classification']                             : 0;
$postDM             = isset($_POST['filter_dm'])             && $_POST['filter_dm']          !== ''    ? mysqli_real_escape_string($conn, trim($_POST['filter_dm']))            : '';

// ── DM filter (admin only — non-admins are already scoped to their own DM) ──
if ($userRole == '1' && $postDM !== '') {
    $baseWhere .= " AND o.dedicated_manager = '$postDM'";
}

// ── GST target period (needed for status subqueries) ──────────────────────
$currMonth = (int)date('n'); $currYear = (int)date('Y');
if ($postMonth > 0 && $postYear > 0) {
    $gstTM = $postMonth; $gstTY = $postYear;
} else {
    $gstTM = $currMonth - 1; $gstTY = $currYear;
    if ($gstTM === 0) { $gstTM = 12; $gstTY--; }
}
// IT required FY
// ITR follows Indian FY (Apr 1 – Mar 31):
// Apr–Dec of year Y → FY (Y-1)-Y (e.g. Aug 2026 → FY 2025-26)
// Jan–Mar of year Y → FY (Y-2)-(Y-1) (e.g. Jan 2027 → FY 2025-26, Apr 2027 → FY 2026-27)
$itRequiredFYFilter = ($postYear > 0) ? $postYear : (($currMonth >= 4) ? $currYear - 1 : $currYear - 2);

// ── Build service / classification subquery ────────────────────────────────
// GST group: derived from service_id=1 (GSTR-1); IT group: confirmed sg.id=3
$gstGrpRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT service_group FROM service_master WHERE id='1' LIMIT 1"));
$gstGroupId = $gstGrpRow ? (int)$gstGrpRow['service_group'] : 1;

$serviceWhere = '';
if ($postService === 'gst') {
    $serviceWhere = " AND EXISTS (
        SELECT 1 FROM service_subscribe ss
        JOIN service_master sm ON ss.service_id = sm.id
        WHERE ss.organization_id = o.organization_id AND sm.service_group = '$gstGroupId'
    )";
} elseif ($postService === 'it') {
    $serviceWhere = " AND EXISTS (
        SELECT 1 FROM service_subscribe ss
        JOIN service_master sm ON ss.service_id = sm.id
        WHERE ss.organization_id = o.organization_id AND sm.service_group = '3'
    )";
}
if ($postClassification > 0) {
    $serviceWhere .= " AND EXISTS (
        SELECT 1 FROM service_subscribe ss2
        WHERE ss2.organization_id = o.organization_id AND ss2.service_id = '$postClassification'
    )";
}

// ── Build status subquery ──────────────────────────────────────────────────
// Build a pattern that matches both full and abbreviated month names
$statusWhere = '';

// Month name patterns for both full and abbreviated forms
$mFull  = [1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',
           7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December'];
$mShort = [1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'May',6=>'Jun',
           7=>'Jul',8=>'Aug',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec'];

$gstMonthFull  = $mFull[$gstTM]  ?? '';
$gstMonthShort = $mShort[$gstTM] ?? '';
$gstYearStr    = (string)$gstTY;
$itFYStr       = (string)$itRequiredFYFilter;
$itFYStr2      = (string)($itRequiredFYFilter + 1);

// Helper: period contains YEAR
// AND (full month OR short month) — handles "June 2026", "Jun 2026", "Jun-2026" etc.
$gstPeriodCond = "(ssl.for_period LIKE '%$gstYearStr%') AND (ssl.for_period LIKE '%$gstMonthFull%' OR ssl.for_period LIKE '%$gstMonthShort%')";
$itPeriodCond  = "(ssl.for_period LIKE '%$itFYStr%' OR ssl.for_period LIKE '%$itFYStr2%')";

if ($postStatus === 'not_registered') {
    if ($postService === 'it') {
        $statusWhere = " AND NOT EXISTS (
            SELECT 1 FROM service_subscribe ss
            JOIN service_master sm ON ss.service_id = sm.id
            WHERE ss.organization_id = o.organization_id AND sm.service_group = '3'
        )";
    } else {
        // No GST number
        $statusWhere = " AND (o.organization_gst IS NULL OR o.organization_gst = '' OR o.organization_gst = 'NA')";
    }

} elseif ($postStatus === 'not_created') {
    if ($postService === 'it') {
        $statusWhere = " AND EXISTS (
                SELECT 1 FROM service_subscribe ss
                JOIN service_master sm ON ss.service_id = sm.id
                WHERE ss.organization_id = o.organization_id AND sm.service_group = '3'
            )
            AND NOT EXISTS (
                SELECT 1 FROM service_subscribe_log ssl
                JOIN service_master sm2 ON ssl.service_id = sm2.id
                WHERE ssl.organization_id = o.organization_id AND sm2.service_group = '3'
                AND $itPeriodCond
            )";
    } else {
        // GST registered but no log entry for the GST target period
        $statusWhere = " AND o.organization_gst IS NOT NULL AND o.organization_gst != '' AND o.organization_gst != 'NA'
            AND NOT EXISTS (
                SELECT 1 FROM service_subscribe_log ssl
                WHERE ssl.organization_id = o.organization_id
                AND $gstPeriodCond
            )";
    }

} elseif ($postStatus === 'pending') {
    if ($postService === 'it') {
        $statusWhere = " AND EXISTS (
            SELECT 1 FROM service_subscribe_log ssl
            JOIN service_master sm ON ssl.service_id = sm.id
            WHERE ssl.organization_id = o.organization_id AND sm.service_group = '3'
            AND $itPeriodCond
            AND ssl.status != '6'
        )";
    } else {
        $statusWhere = " AND EXISTS (
            SELECT 1 FROM service_subscribe_log ssl
            WHERE ssl.organization_id = o.organization_id
            AND $gstPeriodCond
            AND ssl.status != '6'
        )";
    }

} elseif ($postStatus === 'complete') {
    if ($postService === 'it') {
        $statusWhere = " AND EXISTS (
            SELECT 1 FROM service_subscribe_log ssl
            JOIN service_master sm ON ssl.service_id = sm.id
            WHERE ssl.organization_id = o.organization_id AND sm.service_group = '3'
            AND $itPeriodCond
            AND ssl.status = '6'
        )";
    } else {
        $statusWhere = " AND EXISTS (
            SELECT 1 FROM service_subscribe_log ssl
            WHERE ssl.organization_id = o.organization_id
            AND $gstPeriodCond
            AND ssl.status = '6'
        )";
    }
}



$totalRecords = (int)(mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS c FROM organization_master o WHERE $baseWhere")
)['c'] ?? 0);

// Run filtered count — catch any SQL error in filter subqueries
$filteredSql = "SELECT COUNT(*) AS c FROM organization_master o WHERE $baseWhere $searchWhere $serviceWhere $statusWhere";
$filteredQ   = mysqli_query($conn, $filteredSql);
$filterSqlError = !$filteredQ ? mysqli_error($conn) : '';

// ── DEBUG LOG: write filter details to file for inspection ─────────────────
if ($postService !== '' || $postStatus !== '' || $postClassification > 0) {
    file_put_contents(
        __DIR__ . '/filter_debug.json',
        json_encode([
            'time'            => date('Y-m-d H:i:s'),
            'postService'     => $postService,
            'postStatus'      => $postStatus,
            'postClassif'     => $postClassification,
            'gstGroupId'      => $gstGroupId ?? 'n/a',
            'serviceWhere'    => $serviceWhere,
            'statusWhere'     => $statusWhere,
            'filteredSql'     => $filteredSql,
            'sqlError'        => $filterSqlError,
            'filteredRecords' => $filteredQ ? (int)(mysqli_fetch_assoc($filteredQ)['c'] ?? 0) : -1
        ], JSON_PRETTY_PRINT)
    );
    // Reset result pointer after debug read
    if ($filteredQ) mysqli_data_seek($filteredQ, 0);
}
// ── END DEBUG LOG ──────────────────────────────────────────────────────────

if (!$filteredQ) {
    // Filter SQL error: fall back to no-filter count and clear bad filters
    $serviceWhere = '';
    $statusWhere  = '';
    $filteredQ    = mysqli_query($conn, "SELECT COUNT(*) AS c FROM organization_master o WHERE $baseWhere $searchWhere");
}
$filteredRecords = (int)(mysqli_fetch_assoc($filteredQ)['c'] ?? 0);

// Main rows query — dedicated manager resolved per-row via direct SQL lookup
$mainSql = "SELECT o.organization_id, o.organization_name,
            o.organization_pan, o.organization_gst,
            o.opening_balance, o.dedicated_manager AS dm_raw
     FROM organization_master o
     WHERE $baseWhere $searchWhere $serviceWhere $statusWhere
     ORDER BY $orderBy $orderDir
     LIMIT $start, $length";
$rows = mysqli_query($conn, $mainSql);
if (!$rows) {
    $rows = mysqli_query($conn,
        "SELECT o.organization_id, o.organization_name,
                o.organization_pan, o.organization_gst,
                o.opening_balance, o.dedicated_manager AS dm_raw
         FROM organization_master o
         WHERE $baseWhere $searchWhere
         ORDER BY $orderBy $orderDir
         LIMIT $start, $length"
    );
}




// GST target: if page filter set, use that directly; otherwise auto = previous month
if ($postMonth > 0 && $postYear > 0) {
    $gstTargetMonth = $postMonth;
    $gstTargetYear  = $postYear;
} else {
    // file June's return IN July → target = previous month
    $gstTargetMonth = $currMonth - 1;
    $gstTargetYear  = $currYear;
    if ($gstTargetMonth === 0) { $gstTargetMonth = 12; $gstTargetYear--; }
}


$monthNames = [
    1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',
    7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December'
];
$gstTargetLabel = $monthNames[$gstTargetMonth] . ' ' . $gstTargetYear;

// IT: due 31-Jul each year for previous financial year
// If year filter is provided, use it; otherwise auto-detect
// ITR follows Indian FY (Apr 1 – Mar 31):
// Apr–Dec of year Y → FY (Y-1)-Y (e.g. Aug 2026 → FY 2025-26)
// Jan–Mar of year Y → FY (Y-2)-(Y-1) (e.g. Jan 2027 → FY 2025-26, Apr 2027 → FY 2026-27)
$itRequiredFY = ($postYear > 0) ? $postYear : (($currMonth >= 4) ? $currYear - 1 : $currYear - 2);


// ── Parse for_period string → [month 1-12, year] or null ──────────────────
function parsePeriod(string $p): ?array {
    static $map = [
        'january'=>1,'february'=>2,'march'=>3,'april'=>4,'may'=>5,'june'=>6,
        'july'=>7,'august'=>8,'september'=>9,'october'=>10,'november'=>11,'december'=>12,
        'jan'=>1,'feb'=>2,'mar'=>3,'apr'=>4,'jun'=>6,'jul'=>7,'aug'=>8,
        'sep'=>9,'oct'=>10,'nov'=>11,'dec'=>12,
    ];
    $year = null;
    if (preg_match('/\b(20\d{2})\b/', $p, $m)) $year = (int)$m[1];
    $month = null; $pos = -1;
    foreach ($map as $name => $num) {
        $i = stripos($p, $name);
        if ($i !== false && $i > $pos) { $pos = $i; $month = $num; }
    }
    return ($month && $year) ? [$month, $year] : null;
}

// ── GST: get status for a specific service (GSTR-1=1, GSTR-3B=2) ──────────
// Returns: 'filed' | 'pending' | 'not_created' | 'never'
// - 'filed'       → log exists for target period AND status='6'
// - 'pending'     → log exists for target period but status != '6'
// - 'not_created' → no log at all for target period (also returns last filed period)
// - 'never'       → no log ever
function getGstStatus($conn, string $orgId, string $svcId, int $tMonth, int $tYear): array {
    $safe = mysqli_real_escape_string($conn, $orgId);

    // Fetch recent logs (last 12 for searching)
    $q = mysqli_query($conn,
        "SELECT log_id, for_period, status FROM service_subscribe_log
         WHERE organization_id = '$safe' AND service_id = '$svcId'
         ORDER BY log_id DESC LIMIT 12"
    );
    if (!$q || mysqli_num_rows($q) === 0) {
        return ['status' => 'never', 'last_period' => null, 'log_id' => null];
    }

    $lastPeriod = null;
    $foundForTarget = null; // 'filed' or 'pending'
    $targetLogId = null;

    while ($r = mysqli_fetch_assoc($q)) {
        $period = $r['for_period'] ?? '';
        $status = $r['status'] ?? '';
        $logId  = (int)$r['log_id'];
        $parsed = parsePeriod($period);

        if ($parsed && $parsed[0] === $tMonth && $parsed[1] === $tYear) {
            $foundForTarget = ($status === '6') ? 'filed' : 'pending';
            $targetLogId    = $logId;
        }

        // Track the latest filed period (any month with status=6)
        if ($status === '6' && $lastPeriod === null && $parsed) {
            $lastPeriod = $period;
        }
    }

    if ($foundForTarget) {
        return ['status' => $foundForTarget, 'last_period' => $lastPeriod, 'log_id' => $targetLogId];
    }

    // No log for target period
    // Get the actual last filed period + latest log_id from the full log
    $lq = mysqli_query($conn,
        "SELECT log_id, for_period FROM service_subscribe_log
         WHERE organization_id = '$safe' AND service_id = '$svcId'
         ORDER BY log_id DESC LIMIT 1"
    );
    $latestRow = ($lq && ($lr = mysqli_fetch_assoc($lq))) ? $lr : null;
    $lp  = $latestRow ? $latestRow['for_period'] : null;
    $lid = $latestRow ? (int)$latestRow['log_id'] : null;

    return ['status' => 'not_created', 'last_period' => $lp, 'log_id' => $lid];
}

// ── Build GST pill HTML ────────────────────────────────────────────────────
function gstPill(string $label, array $result, string $targetLabel, int $orgId, int $svcId): string {
    $logId   = $result['log_id'] ? (int)$result['log_id'] : 0;
    $rowWrap = 'display:inline-flex;align-items:center;gap:5px;flex-wrap:nowrap;';

    switch ($result['status']) {
        case 'filed':
            return '<span style="display:inline-flex;align-items:center;gap:3px;background:#e8f5e9;color:#2e7d32;'
                 . 'border:1px solid #c8e6c9;border-radius:10px;padding:2px 7px;font-size:0.69rem;font-weight:600;white-space:nowrap;">'
                 . '<i class="fa fa-check" style="font-size:0.6rem;"></i>&nbsp;' . $label . ': Done</span>';

        case 'pending':
            return '<div style="' . $rowWrap . '">'
                 . '<span style="display:inline-flex;align-items:center;gap:3px;background:#fff8e1;color:#f57f17;'
                 . 'border:1px solid #ffe082;border-radius:10px;padding:2px 7px;font-size:0.69rem;font-weight:600;white-space:nowrap;" '
                 . 'title="Service created but work not yet completed">'
                 . '<i class="fa fa-clock" style="font-size:0.6rem;"></i>&nbsp;' . $label . ': Pending</span>'
                 . '<button onclick="markServiceDone(' . $orgId . ',' . $svcId . ',' . $logId . ',this)" '
                 . 'data-pill-label="' . htmlspecialchars($label) . '" '
                 . 'style="display:inline-flex;align-items:center;gap:3px;background:linear-gradient(135deg,#28C76F,#20a55a);'
                 . 'color:#fff;border:none;border-radius:10px;padding:2px 7px;font-size:0.65rem;font-weight:700;'
                 . 'cursor:pointer;white-space:nowrap;box-shadow:0 2px 6px rgba(40,199,111,.3);transition:all .2s;" '
                 . 'title="Mark as Done"><i class="fa fa-check" style="font-size:0.6rem;"></i>&nbsp;Mark as Complete</button>'
                 . '</div>';

        case 'not_created':
            $last = $result['last_period'] ? ' · Last: ' . htmlspecialchars($result['last_period']) : '';
            return '<span style="display:inline-flex;align-items:center;gap:3px;background:#fff0f0;color:#c62828;'
                 . 'border:1px solid #ffcdd2;border-radius:10px;padding:2px 7px;font-size:0.69rem;font-weight:600;white-space:nowrap;" '
                 . 'title="Not created for ' . htmlspecialchars($targetLabel) . $last . '">'
                 . '<i class="fa fa-triangle-exclamation" style="font-size:0.6rem;"></i>&nbsp;'
                 . $label . ': Not Created' . ($last ? '<span style="font-weight:400;margin-left:2px;font-size:0.62rem;">' . $last . '</span>' : '')
                 . '</span>';

        case 'never':
            return '<span style="display:inline-flex;align-items:center;gap:3px;background:#f5f5f5;color:#9e9e9e;'
                 . 'border:1px solid #e0e0e0;border-radius:10px;padding:2px 7px;font-size:0.69rem;font-weight:600;white-space:nowrap;">'
                 . '<i class="fa fa-ban" style="font-size:0.6rem;"></i>&nbsp;' . $label . ': No Logs</span>';

    }
    return '';
}

// ── IT column: subscribed ITR services status ──────────────────────────────
// IT service IDs: 14,15,16,17,18,19,20 (service_group = 3)
// "Filed" = has a log with status='6' where the year in for_period matches itRequiredFY
function getItCell($conn, string $orgId, int $requiredFY): string {
    $safe    = mysqli_real_escape_string($conn, $orgId);
    $fyLabel = 'FY ' . $requiredFY . '-' . substr((string)($requiredFY + 1), 2); // e.g. "FY 2025-26"

    // Get all subscribed IT services for this org
    $q = mysqli_query($conn,
        "SELECT sm.id AS sid, sm.service_name
         FROM service_subscribe ss
         JOIN service_master sm ON ss.service_id = sm.id
         JOIN service_group_master sg ON sm.service_group = sg.id
         WHERE ss.organization_id = '$safe' AND sg.id = '3'
         GROUP BY sm.id
         ORDER BY sm.service_name"
    );

    if (!$q || mysqli_num_rows($q) === 0) {
        return '<span style="font-size:0.71rem;color:#bbb;font-style:italic;">No IT Services</span>';
    }

    $pills = '';
    while ($svc = mysqli_fetch_assoc($q)) {
        $sid     = mysqli_real_escape_string($conn, $svc['sid']);
        $svcName = htmlspecialchars($svc['service_name']);

        // Look for a filed log (status=6) with year matching requiredFY
        $lq = mysqli_query($conn,
            "SELECT log_id, for_period, status FROM service_subscribe_log
             WHERE organization_id = '$safe' AND service_id = '$sid'
             ORDER BY log_id DESC LIMIT 10"
        );

        $filed       = false;
        $pending     = false;
        $lastPeriod  = null;
        $latestLogId = null;

        if ($lq) {
            while ($lr = mysqli_fetch_assoc($lq)) {
                $period = $lr['for_period'] ?? '';
                $stat   = $lr['status'] ?? '';
                $lid    = (int)$lr['log_id'];

                // Track the latest log_id overall
                if ($latestLogId === null) $latestLogId = $lid;

                // Check if this log is for the required financial year
                $yearInPeriod = null;
                if (preg_match('/\b(20\d{2})\b/', $period, $ym)) {
                    $yearInPeriod = (int)$ym[1];
                }

                $isForCurrentFY = ($yearInPeriod === $requiredFY || $yearInPeriod === $requiredFY + 1);

                if ($isForCurrentFY) {
                    if ($stat === '6') { $filed = true; break; }
                    else { $pending = true; }
                }

                // Track last filed period overall
                if ($stat === '6' && $lastPeriod === null) {
                    $lastPeriod = $period;
                }
            }
        }

        $doneLogId = $latestLogId ? (int)$latestLogId : 0;
        $svcSid    = (int)$svc['sid'];
        $svcOrgId  = (int)$orgId;

        if ($filed) {
            $pills .= '<span style="display:inline-flex;align-items:center;gap:3px;background:#e8f5e9;color:#2e7d32;'
                    . 'border:1px solid #c8e6c9;border-radius:10px;padding:2px 7px;font-size:0.69rem;font-weight:600;white-space:nowrap;">'
                    . '<i class="fa fa-check" style="font-size:0.6rem;"></i>&nbsp;' . $svcName . ': Filed'
                    . '<span style="font-weight:400;font-size:0.62rem;margin-left:3px;opacity:0.8;">· ' . $fyLabel . '</span>'
                    . '</span>';
        } elseif ($pending) {
            $pills .= '<div style="display:inline-flex;align-items:center;gap:5px;flex-wrap:nowrap;">'
                    . '<span style="display:inline-flex;align-items:center;gap:3px;background:#fff8e1;color:#f57f17;'
                    . 'border:1px solid #ffe082;border-radius:10px;padding:2px 7px;font-size:0.69rem;font-weight:600;white-space:nowrap;">'
                    . '<i class="fa fa-clock" style="font-size:0.6rem;"></i>&nbsp;' . $svcName . ': Pending'
                    . '<span style="font-weight:400;font-size:0.62rem;margin-left:3px;opacity:0.8;">· ' . $fyLabel . '</span>'
                    . '</span>'
                    . '<button onclick="markServiceDone(' . $svcOrgId . ',' . $svcSid . ',' . $doneLogId . ',this)" '
                    . 'data-pill-label="' . $svcName . '" '
                    . 'style="display:inline-flex;align-items:center;gap:3px;background:linear-gradient(135deg,#28C76F,#20a55a);'
                    . 'color:#fff;border:none;border-radius:10px;padding:2px 7px;font-size:0.65rem;font-weight:700;'
                    . 'cursor:pointer;white-space:nowrap;box-shadow:0 2px 6px rgba(40,199,111,.3);transition:all .2s;" '
                    . 'title="Mark as Done"><i class="fa fa-check" style="font-size:0.6rem;"></i>&nbsp;Done</button>'
                    . '</div>';
        } else {
            // Not created for this FY
            $last = $lastPeriod ? ' · Last: ' . htmlspecialchars($lastPeriod) : '';
            $pills .= '<span style="display:inline-flex;align-items:center;gap:3px;background:#fff0f0;color:#c62828;'
                    . 'border:1px solid #ffcdd2;border-radius:10px;padding:2px 7px;font-size:0.69rem;font-weight:600;white-space:nowrap;">'
                    . '<i class="fa fa-triangle-exclamation" style="font-size:0.6rem;"></i>&nbsp;'
                    . $svcName . ': Not Filed'
                    . '<span style="font-weight:400;font-size:0.62rem;margin-left:3px;opacity:0.8;">· ' . $fyLabel . '</span>'
                    . ($last ? '<span style="font-weight:400;font-size:0.62rem;margin-left:2px;">' . $last . '</span>' : '')
                    . '</span>';
        }
    }

    // Add Details button
    $pills .= '<button class="btn-modal-it" onclick="openItModal(' . (int)$orgId . ')" '
            . 'style="font-size:0.65rem;padding:1px 8px;border-radius:10px;margin-top:2px;">'
            . '<i class="fa fa-eye"></i> Details</button>';

    return '<div style="display:flex;flex-direction:column;gap:3px;align-items:flex-start;">' . $pills . '</div>';
}

// ── Main data loop ─────────────────────────────────────────────────────────
$data = [];
if ($rows) {
    while ($row = mysqli_fetch_assoc($rows)) {
        $orgId  = $row['organization_id'];
        $safeId = mysqli_real_escape_string($conn, $orgId);

        // ── Ledger balance ─────────────────────────────────────────────────
        $lq = mysqli_query($conn,
            "SELECT COALESCE(SUM(debit_amount),0)  AS total_debit,
                    COALESCE(SUM(credit_amount),0) AS total_credit
             FROM organization_ledger_statement
             WHERE organization_id = '$safeId'"
        );
        $balance = (float)($row['opening_balance'] ?? 0);
        if ($lq && $lr = mysqli_fetch_assoc($lq)) {
            $balance += (float)$lr['total_debit'] - (float)$lr['total_credit'];
        }

        if ($balance > 0.005) {
            $balBadge = '<span style="background:#fff0f0;color:#c62828;border:1px solid #ffcdd2;'
                      . 'border-radius:8px;padding:2px 9px;font-weight:700;font-size:0.8rem;white-space:nowrap;">'
                      . '&#8377;&nbsp;' . number_format($balance, 2) . '</span>';
        } elseif ($balance < -0.005) {
            $balBadge = '<span style="background:#e3f2fd;color:#1565c0;border:1px solid #90caf9;'
                      . 'border-radius:8px;padding:2px 9px;font-weight:700;font-size:0.8rem;white-space:nowrap;">'
                      . 'Adv&nbsp;&#8377;&nbsp;' . number_format(abs($balance), 2) . '</span>';
        } else {
            $balBadge = '<span style="background:#e8f5e9;color:#2e7d32;border:1px solid #c8e6c9;'
                      . 'border-radius:8px;padding:2px 9px;font-weight:700;font-size:0.8rem;white-space:nowrap;">'
                      . '&#8377;&nbsp;0.00</span>';
        }

        $encId     = $function->dataEncryption($orgId);
        $ledgerBtn = '<a href="organizationLedger?value=' . urlencode($encId) . '" target="_blank" '
                   . 'style="display:inline-flex;align-items:center;gap:4px;background:linear-gradient(135deg,#7367F0,#CE9FFC);'
                   . 'color:#fff;font-size:0.69rem;font-weight:600;padding:3px 9px;border-radius:10px;'
                   . 'text-decoration:none;box-shadow:0 2px 6px rgba(115,103,240,.3);white-space:nowrap;">'
                   . '<i class="fa fa-book-open" style="font-size:0.6rem;"></i>&nbsp;Ledger</a>';

        $paymentDue = '<div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">'
                    . $balBadge . $ledgerBtn . '</div>';

        // ── PAN / GST badges ───────────────────────────────────────────────
        $panBadge = !empty($row['organization_pan'])
            ? '<span class="badge-pan">' . htmlspecialchars(strtoupper($row['organization_pan'])) . '</span>'
            : '<span class="badge-na">N/A</span>';

        $gstBadge = !empty($row['organization_gst'])
            ? '<span class="badge-gst">' . htmlspecialchars(strtoupper($row['organization_gst'])) . '</span>'
            : '<span class="badge-na">N/A</span>';

        // ── History button ─────────────────────────────────────────────────
        $histBtn = '<button class="btn-modal-history" onclick="openHistoryModal(' . (int)$orgId . ')">'
                 . '<i class="fa fa-history"></i> History</button>';

        // ── Dedicated Manager badge ────────────────────────────────────────
        $dmRaw = mysqli_real_escape_string($conn, (string)($row['dm_raw'] ?? ''));
        $dmName = '';
        if ($dmRaw !== '') {
            $dmQ = mysqli_query($conn, "SELECT first_name, last_name FROM user_table WHERE user_id='$dmRaw' LIMIT 1");
            if ($dmQ && $dmR = mysqli_fetch_assoc($dmQ)) {
                $dmName = trim(($dmR['first_name'] ?? '') . ' ' . ($dmR['last_name'] ?? ''));
            }
        }
        $dmCell = $dmName
            ? '<span style="display:inline-flex;align-items:center;gap:5px;background:linear-gradient(135deg,#f3e5ff,#ede7f6);color:#6a1b9a;border:1px solid #ce93d8;border-radius:20px;padding:3px 11px;font-size:0.78rem;font-weight:600;white-space:nowrap;"><i class="fa fa-user-tie" style="font-size:0.7rem;"></i>&nbsp;' . htmlspecialchars($dmName) . '</span>'
            : '<span style="color:#bbb;font-size:0.75rem;font-style:italic;">Unassigned</span>';

        // ── GST column ─────────────────────────────────────────────────────
        $hasGst = !empty($row['organization_gst']) && strtoupper(trim($row['organization_gst'])) !== 'NA';

        if ($hasGst) {
            $gstr1Result  = getGstStatus($conn, $orgId, '1', $gstTargetMonth, $gstTargetYear);
            $gstr3bResult = getGstStatus($conn, $orgId, '2', $gstTargetMonth, $gstTargetYear);

            $gstCell = '<div style="display:flex;flex-direction:column;gap:3px;align-items:flex-start;">'
                     . gstPill('GSTR-1',  $gstr1Result,  $gstTargetLabel, (int)$orgId, 1)
                     . gstPill('GSTR-3B', $gstr3bResult, $gstTargetLabel, (int)$orgId, 2)
                     . '<button class="btn-modal-gst" onclick="openGstModal(' . (int)$orgId . ')" '
                     . 'style="font-size:0.65rem;padding:1px 8px;border-radius:10px;margin-top:2px;">'
                     . '<i class="fa fa-eye"></i> Details</button>'
                     . '</div>';

        } else {
            $gstCell = '<span style="font-size:0.71rem;color:#bbb;font-style:italic;">Not Registered</span>';
        }

        // ── IT column ──────────────────────────────────────────────────────
        $itCell = getItCell($conn, $orgId, $itRequiredFY);

        // ── Assemble row ───────────────────────────────────────────────────
        $data[] = [
            'org_id'      => '<span style="background:linear-gradient(135deg,#7367F0,#CE9FFC);color:#fff;'
                           . 'border-radius:20px;padding:3px 10px;font-size:0.78rem;font-weight:600;">'
                           . (int)$orgId . '</span>',
            'org_name'          => '<strong style="color:#3d3d3d;">' . htmlspecialchars($row['organization_name']) . '</strong>',
            'pan_number'        => $panBadge,
            'gst_number'        => $gstBadge,
            'dedicated_manager' => $dmCell,
            'history_btn'       => $histBtn,
            'gst_btn'           => $gstCell,
            'it_btn'            => $itCell,
            'payment_due'       => $paymentDue,
        ];
    }
}

ob_clean();
header('Content-Type: application/json');
echo json_encode([
    'draw'            => $draw,
    'recordsTotal'    => $totalRecords,
    'recordsFiltered' => $filteredRecords,
    'data'            => $data,
]);
exit;
