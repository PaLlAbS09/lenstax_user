<?php
ob_start();
session_start();
include 'base/databaseConnection.php';

if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$userId   = $_SESSION['userDataLenstaxCrm']['user_id'];
$userRole = $_SESSION['userDataLenstaxCrm']['user_role'];
$type     = isset($_POST['type'])   ? trim($_POST['type'])     : '';
$orgId    = isset($_POST['org_id']) ? intval($_POST['org_id']) : 0;

/* ═══════════════════════════════════════════════════════════════════
   ACTION: save_history  — AJAX POST to insert a new history entry
   ═══════════════════════════════════════════════════════════════════ */
if ($type === 'save_history') {
    header('Content-Type: application/json');
    if (!$orgId) { echo json_encode(['success'=>false,'message'=>'Invalid org ID']); exit; }

    // DM auth check
    if ($userRole != "1") {
        $chk = mysqli_query($conn, "SELECT organization_id FROM organization_master WHERE organization_id='$orgId' AND dedicated_manager='" . mysqli_real_escape_string($conn, $userId) . "' AND status='1'");
        if (!$chk || mysqli_num_rows($chk) == 0) {
            echo json_encode(['success'=>false,'message'=>'Access denied']); exit;
        }
    }

    $historyText = isset($_POST['history_text']) ? mysqli_real_escape_string($conn, trim($_POST['history_text'])) : '';
    if (empty($historyText)) {
        echo json_encode(['success'=>false,'message'=>'History cannot be blank.']); exit;
    }

    $ins = mysqli_query($conn,
        "INSERT INTO organization_history_details
            SET organization_id='" . mysqli_real_escape_string($conn, $orgId) . "',
                history_details='$historyText',
                submit_by='" . mysqli_real_escape_string($conn, $userId) . "'"
    );

    if ($ins) {
        // Fetch submitter name for instant display
        $uQ   = mysqli_query($conn, "SELECT first_name, middle_name, last_name FROM user_table WHERE user_id='$userId'");
        $uRow = $uQ ? mysqli_fetch_assoc($uQ) : [];
        $uName = trim(($uRow['first_name']??'') . ' ' . ($uRow['middle_name']??'') . ' ' . ($uRow['last_name']??''));
        $today = date('Y-m-d H:i:s');
        ob_clean();
        echo json_encode(['success'=>true, 'name'=>$uName, 'date'=>$today, 'text'=>$_POST['history_text']]);
    } else {
        ob_clean();
        echo json_encode(['success'=>false,'message'=>'Database error. Please try again.']);
    }
    exit;
}

/* ═══════════════════════════════════════════════════════════════════
   ACTION: mark_done  — AJAX POST to mark a service log as done (status=6)
   ═══════════════════════════════════════════════════════════════════ */
if ($type === 'mark_done') {
    header('Content-Type: application/json');
    $svcId     = isset($_POST['service_id'])  ? intval($_POST['service_id'])  : 0;
    $logId     = isset($_POST['log_id'])      ? intval($_POST['log_id'])      : 0;
    if (!$orgId || !$svcId) {
        echo json_encode(['success' => false, 'message' => 'Invalid parameters']); exit;
    }

    // DM auth check
    if ($userRole != "1") {
        $chk = mysqli_query($conn, "SELECT organization_id FROM organization_master WHERE organization_id='$orgId' AND dedicated_manager='" . mysqli_real_escape_string($conn, $userId) . "' AND status='1'");
        if (!$chk || mysqli_num_rows($chk) == 0) {
            echo json_encode(['success' => false, 'message' => 'Access denied']); exit;
        }
    }

    $safeOrg = mysqli_real_escape_string($conn, $orgId);
    $safeSvc = mysqli_real_escape_string($conn, $svcId);
    $safeLog = intval($logId);

    if ($safeLog > 0) {
        // Update existing log entry to status=6
        $upd = mysqli_query($conn,
            "UPDATE service_subscribe_log SET status='6', filing_date=CURDATE()
             WHERE log_id='$safeLog' AND organization_id='$safeOrg' AND service_id='$safeSvc'"
        );
        if ($upd && mysqli_affected_rows($conn) > 0) {
            ob_clean();
            echo json_encode(['success' => true]);
        } else {
            ob_clean();
            echo json_encode(['success' => false, 'message' => 'Could not update log. Please try again.']);
        }
    } else {
        // No existing log — find latest log_id for this org+service and update it
        $latestQ = mysqli_query($conn,
            "SELECT log_id FROM service_subscribe_log
             WHERE organization_id='$safeOrg' AND service_id='$safeSvc'
             ORDER BY log_id DESC LIMIT 1"
        );
        if ($latestQ && $lr = mysqli_fetch_assoc($latestQ)) {
            $latestLogId = (int)$lr['log_id'];
            $upd = mysqli_query($conn,
                "UPDATE service_subscribe_log SET status='6', filing_date=CURDATE()
                 WHERE log_id='$latestLogId'"
            );
            if ($upd && mysqli_affected_rows($conn) > 0) {
                ob_clean();
                echo json_encode(['success' => true]);
                exit;
            }
        }
        // No log at all — insert a new one
        $ins = mysqli_query($conn,
            "INSERT INTO service_subscribe_log
                (organization_id, service_id, status, filing_date, create_on)
             VALUES
                ('$safeOrg', '$safeSvc', '6', CURDATE(), NOW())"
        );
        ob_clean();
        if ($ins) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
        }
    }
    exit;
}


/* ═══════════════════════════════════════════════════════════════════
   ACTION: get_service_form — Returns JSON form data for the Update Details modal
   ═══════════════════════════════════════════════════════════════════ */
if ($type === 'get_service_form') {
    header('Content-Type: application/json');
    $logId = isset($_POST['log_id'])     ? intval($_POST['log_id'])     : 0;
    $svcId = isset($_POST['service_id']) ? intval($_POST['service_id']) : 0;
    if (!$orgId) { echo json_encode(['success' => false, 'message' => 'Invalid org']); exit; }

    $logRow   = null;
    $safeOrgF = mysqli_real_escape_string($conn, $orgId);

    if ($logId > 0) {
        $q = mysqli_query($conn, "SELECT * FROM service_subscribe_log WHERE log_id='$logId' AND organization_id='$safeOrgF'");
        $logRow = $q ? mysqli_fetch_assoc($q) : null;
    }
    if (!$logRow && $svcId > 0) {
        $q = mysqli_query($conn, "SELECT * FROM service_subscribe_log WHERE organization_id='$safeOrgF' AND service_id='" . intval($svcId) . "' ORDER BY log_id DESC LIMIT 1");
        $logRow = $q ? mysqli_fetch_assoc($q) : null;
    }

    $cycle = '';
    $subId = $logRow['service_subscribe_id'] ?? 0;
    if ($subId) {
        $ssQ = mysqli_query($conn, "SELECT service_charge_cycle FROM service_subscribe WHERE service_subscribe_id='$subId'");
        $ssR = $ssQ ? mysqli_fetch_assoc($ssQ) : null;
        $cycle = $ssR['service_charge_cycle'] ?? '';
    }
    if (!$cycle && $svcId > 0) {
        $ssQ2 = mysqli_query($conn, "SELECT service_charge_cycle FROM service_subscribe WHERE organization_id='$safeOrgF' AND service_id='" . intval($svcId) . "' LIMIT 1");
        $ssR2 = $ssQ2 ? mysqli_fetch_assoc($ssQ2) : null;
        $cycle = $ssR2['service_charge_cycle'] ?? 'Annually';
    }

    if ($cycle === 'Monthly')                                { $cycleId = 1; }
    elseif ($cycle === 'Quaterly' || $cycle === 'Quarterly') { $cycleId = 2; }
    else                                                      { $cycleId = 3; }

    $periodQ = mysqli_query($conn, "SELECT period_details FROM period_details WHERE cycle_id='$cycleId' AND status='1' ORDER BY period_id DESC");
    $periodOptions = [];
    if ($periodQ) { while ($pr = mysqli_fetch_assoc($periodQ)) { $periodOptions[] = $pr['period_details']; } }

    $usersQ = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' ORDER BY first_name");
    $users  = [];
    if ($usersQ) {
        while ($ur = mysqli_fetch_assoc($usersQ)) {
            $midName = $ur['middle_name'] ?? $ur['mddle_name'] ?? '';
            $fullName = trim(($ur['first_name'] ?? '') . ' ' . $midName . ' ' . ($ur['last_name'] ?? ''));
            $users[] = ['id' => $ur['user_id'], 'name' => $fullName];
        }
    }

    $statusQ = mysqli_query($conn, "SELECT id, status_name FROM service_status_master ORDER BY id");
    $statuses = [];
    if ($statusQ) { while ($sr = mysqli_fetch_assoc($statusQ)) { $statuses[] = ['id' => $sr['id'], 'name' => $sr['status_name']]; } }

    ob_clean();
    echo json_encode([
        'success'        => true,
        'log_id'         => $logRow['log_id']              ?? 0,
        'audit_type'     => $logRow['audit_type']          ?? '',
        'for_period'     => $logRow['for_period']          ?? '',
        'filing_date'    => $logRow['filing_date']         ? substr($logRow['filing_date'], 0, 10) : date('Y-m-d'),
        'due_date'       => $logRow['service_due_date']    ?? '',
        'assign_to'      => $logRow['assign_to']           ?? '',
        'status'         => $logRow['status']              ?? '1',
        'particuler'     => $logRow['perticuler_details']  ?? '',
        'remarks'        => $logRow['remarks']             ?? '',
        'period_options' => $periodOptions,
        'users'          => $users,
        'statuses'       => $statuses,
        'cycle'          => $cycle,
    ]);
    exit;
}

/* ═══════════════════════════════════════════════════════════════════
   ACTION: update_service_log — Save Update Details form
   ═══════════════════════════════════════════════════════════════════ */
if ($type === 'update_service_log') {
    header('Content-Type: application/json');
    $logId         = isset($_POST['log_id'])         ? intval($_POST['log_id'])         : 0;
    $auditType     = isset($_POST['audit_type'])     ? intval($_POST['audit_type'])     : 0;
    $forPeriod     = isset($_POST['for_period'])     ? trim($_POST['for_period'])       : '';
    $filingDate    = isset($_POST['filing_date'])    ? trim($_POST['filing_date'])      : date('Y-m-d');
    $dueDate       = isset($_POST['due_date'])       ? trim($_POST['due_date'])         : '';
    $assignTo      = isset($_POST['assign_to'])      ? intval($_POST['assign_to'])      : 0;
    $serviceStatus = isset($_POST['service_status']) ? intval($_POST['service_status']) : 6;
    $renewService  = isset($_POST['renew_service'])  ? trim($_POST['renew_service'])    : 'No';
    $particuler    = isset($_POST['particuler'])     ? trim($_POST['particuler'])       : '';
    $remarks       = isset($_POST['remarks'])        ? trim($_POST['remarks'])          : '';

    if (!$orgId || !$logId) { echo json_encode(['success' => false, 'message' => 'Invalid parameters']); exit; }

    if ($userRole != "1") {
        $chkQ = mysqli_query($conn, "SELECT organization_id FROM organization_master WHERE organization_id='" . mysqli_real_escape_string($conn, $orgId) . "' AND dedicated_manager='" . mysqli_real_escape_string($conn, $userId) . "' AND status='1'");
        if (!$chkQ || mysqli_num_rows($chkQ) == 0) { echo json_encode(['success' => false, 'message' => 'Access denied']); exit; }
    }

    $safeOrgU = mysqli_real_escape_string($conn, $orgId);
    $safePart = mysqli_real_escape_string($conn, str_replace('~', '&', $particuler));
    $safeRem  = mysqli_real_escape_string($conn, str_replace('~', '&', $remarks));
    $safePer  = mysqli_real_escape_string($conn, $forPeriod);
    $safeDate = mysqli_real_escape_string($conn, $filingDate);
    $safeDue  = mysqli_real_escape_string($conn, $dueDate);
    $safeUser = mysqli_real_escape_string($conn, $userId);

    $upd = mysqli_query($conn,
        "UPDATE service_subscribe_log
            SET remarks='$safeRem', perticuler_details='$safePart',
                audit_type='$auditType', for_period='$safePer',
                filing_date='$safeDate', service_due_date='$safeDue',
                assign_to='$assignTo', status='$serviceStatus',
                modify_on='" . date('Y-m-d') . "', modify_by='$safeUser'
         WHERE log_id='$logId'"
    );

    $newLogId = 0; $newPeriod = '';
    if ($serviceStatus == 6 && $renewService === 'Yes') {
        $rowLogQ = mysqli_query($conn, "SELECT * FROM service_subscribe_log WHERE log_id='$logId'");
        $rowLog  = $rowLogQ ? mysqli_fetch_assoc($rowLogQ) : null;
        if ($rowLog) {
            $feesQ   = mysqli_query($conn, "SELECT * FROM payment_details WHERE transaction_id='$logId' AND transaction_type='Service'");
            $rowFees = $feesQ ? mysqli_fetch_assoc($feesQ) : [];
            $profF = $rowFees['professional_fees'] ?? '0.00';
            $taxPt = $rowFees['tax_percent']       ?? '0.00';
            $taxAt = $rowFees['tax_amount']        ?? '0.00';
            $totPf = (float)$profF + (float)$taxAt;

            $pQ = mysqli_query($conn, "SELECT period_id FROM period_details WHERE period_details='" . mysqli_real_escape_string($conn, $rowLog['for_period']) . "'");
            $pR = $pQ ? mysqli_fetch_assoc($pQ) : null;
            if ($pR) {
                $npQ = mysqli_query($conn, "SELECT period_details FROM period_details WHERE period_id='" . ((int)$pR['period_id'] + 1) . "'");
                $npR = $npQ ? mysqli_fetch_assoc($npQ) : null;
                $newPeriod = $npR ? $npR['period_details'] : '';
            }

            $finY     = ((int)date('m') > 3) ? date('Y') . '-' . ((int)date('y') + 1) : ((int)date('Y') - 1) . '-' . date('y');
            $orgNR    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT organization_name FROM organization_master WHERE organization_id='$safeOrgU'"));
            $svcNR    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT service_name FROM service_master WHERE id='" . intval($rowLog['service_id']) . "'"));
            $orgNameL = mysqli_real_escape_string($conn, $orgNR['organization_name'] ?? '');
            $svcNameL = mysqli_real_escape_string($conn, $svcNR['service_name']      ?? '');
            $safeSubI = mysqli_real_escape_string($conn, $rowLog['service_subscribe_id']);
            $safeCust = mysqli_real_escape_string($conn, $rowLog['customer_id']);
            $today    = date('Y-m-d');

            $insLog = mysqli_query($conn,
                "INSERT INTO service_subscribe_log
                    SET service_subscribe_id='$safeSubI', organization_id='$safeOrgU', customer_id='$safeCust',
                        service_id='" . intval($rowLog['service_id']) . "', audit_type='" . intval($rowLog['audit_type'] ?? 0) . "',
                        for_period='" . mysqli_real_escape_string($conn, $newPeriod) . "',
                        filing_date='$today', service_due_date='" . mysqli_real_escape_string($conn, $rowLog['service_due_date'] ?? '') . "',
                        assign_to='" . mysqli_real_escape_string($conn, $rowLog['assign_to'] ?? '') . "',
                        create_on='$today', create_by='$safeUser',
                        financial_year='" . mysqli_real_escape_string($conn, $finY) . "',
                        status='1', payment_status='1'"
            );
            if ($insLog) {
                $newLogId = (int)mysqli_insert_id($conn);
                $sTP  = mysqli_real_escape_string($conn, number_format($totPf, 2, '.', ''));
                $sPF  = mysqli_real_escape_string($conn, $profF);
                $sTP2 = mysqli_real_escape_string($conn, $taxPt);
                $sTA  = mysqli_real_escape_string($conn, $taxAt);
                mysqli_query($conn, "INSERT INTO payment_details SET transaction_type='Service', transaction_id='$newLogId', organization_id='$safeOrgU', customer_id='$safeCust', professional_fees='$sPF', tax_percent='$sTP2', tax_amount='$sTA', total_professional_fees='$sTP', customer_professional_fees='$sPF', customer_tax_percent='$sTP2', customer_tax_amount='$sTA', customer_total_professional_fees='$sTP'");
                $part2 = mysqli_real_escape_string($conn, "Service ID : $newLogId<br>Organization Name : $orgNameL<br>Service Name : $svcNameL");
                mysqli_query($conn, "INSERT INTO organization_ledger_statement SET transaction_type='Service', transaction_id='$newLogId', organization_id='$safeOrgU', customer_id='$safeCust', transaction_date='$today', particular_details='$part2', debit_amount='$sTP'");
            }
        }
    }

    ob_clean();
    echo json_encode($upd
        ? ['success' => true, 'new_log_id' => $newLogId, 'new_period' => $newPeriod]
        : ['success' => false, 'message' => 'Database error. Please try again.']
    );
    exit;
}

/* ═══════════════════════════════════════════════════════════════════
   NORMAL MODAL RENDER — must be a valid type
   ═══════════════════════════════════════════════════════════════════ */
if (!in_array($type, ['history', 'gst', 'it'])) {
    echo '<div class="alert alert-warning m-3">Invalid request.</div>'; exit;
}

// DM auth check for read
if ($userRole != "1") {
    $checkQ = mysqli_query($conn, "SELECT organization_id FROM organization_master WHERE organization_id='$orgId' AND dedicated_manager='" . mysqli_real_escape_string($conn, $userId) . "' AND status='1'");
    if (!$checkQ || mysqli_num_rows($checkQ) == 0) {
        echo '<div class="alert alert-danger m-3">Access denied for this organization.</div>'; exit;
    }
}

// Fetch org name
$orgNameQ = mysqli_query($conn, "SELECT organization_name FROM organization_master WHERE organization_id='$orgId'");
$orgName  = $orgNameQ ? (mysqli_fetch_assoc($orgNameQ)['organization_name'] ?? 'Organization') : 'Organization';

/* ═══════════════════════════════════════════════════════════════════
   HISTORY MODAL CONTENT
   ═══════════════════════════════════════════════════════════════════ */
if ($type === 'history') {


    $histQuery = mysqli_query($conn,
        "SELECT ohd.id, ohd.history_details, ohd.submit_by,
                ohd.id as entry_id,
                u.first_name, u.middle_name, u.last_name, u.image_file
         FROM organization_history_details ohd
         LEFT JOIN user_table u ON ohd.submit_by = u.user_id
         WHERE ohd.organization_id = '$orgId'
         ORDER BY ohd.id DESC
         LIMIT 50"
    );

    $avatarColors = ['#7367F0','#FF9F43','#28C76F','#00CFE8','#EA5455','#9C27B0','#F06292','#26A69A'];
    $colorIndex = 0;
    $userColorMap = [];
?>
<style>
  .hist-add-box {
    background:#fff;border:1.5px dashed #FFD59E;border-radius:10px;
    padding:12px 14px;margin-bottom:14px;
    transition:border-color .2s;
  }
  .hist-add-box:focus-within { border-color:#FF9F43; box-shadow:0 2px 12px rgba(255,159,67,.15); }
  .hist-add-label {
    font-size:0.73rem;text-transform:uppercase;letter-spacing:.5px;
    font-weight:700;color:#FF9F43;margin-bottom:6px;display:block;
  }
  /* CKEditor toolbar overrides */
  .hist-add-box .ck-editor__editable_inline {
    min-height: 90px;
    max-height: 260px;
    font-size: 0.84rem;
    font-family: 'Inter', sans-serif;
    line-height: 1.6;
    border-radius: 0 0 8px 8px !important;
    border-color: #ffe0b2 !important;
    color: #4e5154;
  }
  .hist-add-box .ck-editor__editable_inline:focus {
    border-color: #FF9F43 !important;
    box-shadow: 0 0 0 2px rgba(255,159,67,.12) !important;
  }
  .hist-add-box .ck.ck-toolbar {
    border-radius: 8px 8px 0 0 !important;
    border-color: #ffe0b2 !important;
    background: #fff9f0 !important;
  }
  .hist-add-box .ck.ck-button { border-radius: 5px !important; }
  .hist-submit-btn {
    background:linear-gradient(135deg,#FF9F43,#F6D365);border:none;color:#fff;
    font-weight:700;font-size:0.78rem;border-radius:20px;padding:6px 18px;
    box-shadow:0 3px 10px rgba(255,159,67,.35);cursor:pointer;
    transition:all .2s;display:inline-flex;align-items:center;gap:6px;
  }
  .hist-submit-btn:hover { transform:translateY(-1px); box-shadow:0 5px 14px rgba(255,159,67,.5); }
  .hist-submit-btn:disabled { opacity:.6; cursor:not-allowed; transform:none; }
  .hist-flash {
    display:none;background:#e8f5e9;border:1px solid #a5d6a7;
    border-radius:6px;padding:6px 12px;font-size:0.79rem;color:#2e7d32;
    font-weight:600;margin-top:8px;
  }
  @keyframes flashIn { from{opacity:0;transform:translateY(3px)} to{opacity:1;transform:translateY(0)} }
  .hist-section-title {
    font-size:0.71rem;text-transform:uppercase;letter-spacing:.5px;
    font-weight:700;color:#aaa;margin:0 0 10px 0;padding-bottom:6px;
    border-bottom:1.5px solid #eee;
    display:flex;align-items:center;gap:6px;
  }
  .hist-timeline { position:relative; }
  .hist-entry {
    display:flex;gap:9px;margin-bottom:10px;
    animation:entryFade .3s ease both;
  }
  @keyframes entryFade { from{opacity:0;transform:translateY(5px)} to{opacity:1;transform:translateY(0)} }
  .hist-avatar {
    flex-shrink:0;width:30px;height:30px;border-radius:50%;
    display:flex;align-items:center;justify-content:center;
    font-weight:700;font-size:0.72rem;color:#fff;
    box-shadow:0 2px 6px rgba(0,0,0,.12);
    margin-top:2px;
  }
  .hist-bubble {
    flex:1;background:#fff;border-radius:0 10px 10px 10px;
    border:1px solid #efefef;padding:8px 12px;
    box-shadow:0 1px 6px rgba(0,0,0,.04);
    position:relative;
  }
  .hist-bubble::before {
    content:'';position:absolute;left:-7px;top:10px;
    border:3.5px solid transparent;border-right-color:#efefef;
  }
  .hist-bubble::after {
    content:'';position:absolute;left:-5px;top:11px;
    border:2.5px solid transparent;border-right-color:#fff;
  }
  .hist-meta {
    display:flex;justify-content:space-between;align-items:center;
    margin-bottom:4px;flex-wrap:wrap;gap:2px;
  }
  .hist-author { font-weight:700;font-size:0.77rem;color:#3d3d3d; }
  .hist-date { font-size:0.7rem;color:#bbb;display:flex;align-items:center;gap:3px; }
  .hist-text { font-size:0.82rem;color:#4e5154;line-height:1.55; }
  .hist-empty { text-align:center;padding:28px 16px;color:#ccc; }
  .hist-empty i { font-size:2.2rem;margin-bottom:8px;display:block; }
  .hist-empty p { font-size:0.83rem;margin:0; }
</style>
<!-- CKEditor 5 Classic Build -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

<!-- ── Add History Form ────── -->
<div class="hist-add-box">
  <label class="hist-add-label"><i class="fa fa-pen-to-square mr-1"></i>Add History — <?php echo htmlspecialchars($orgName); ?></label>
  <!-- CKEditor container -->
  <div id="newHistoryEditorContainer"></div>
  <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px;">
    <div class="hist-flash" id="histFlash"><i class="fa fa-circle-check mr-1"></i> Added!</div>
    <button class="hist-submit-btn" id="saveHistoryBtn" onclick="saveHistory(<?php echo $orgId; ?>)">
      <i class="fa fa-paper-plane"></i> Submit
    </button>
  </div>
</div>

<!-- ── History Log ────────── -->
<div class="hist-section-title">
  <i class="fa fa-clock-rotate-left"></i>
  History Log
  <?php
    $cntQ = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM organization_history_details WHERE organization_id='$orgId'");
    $cnt  = $cntQ ? (int)mysqli_fetch_assoc($cntQ)['cnt'] : 0;
    if ($cnt > 0) echo '<span style="background:#FF9F43;color:#fff;border-radius:20px;padding:0 8px;font-size:0.68rem;">' . $cnt . '</span>';
  ?>
</div>

<div class="hist-timeline" id="historyTimeline">
<?php
if ($histQuery && mysqli_num_rows($histQuery) > 0) {
    while ($h = mysqli_fetch_assoc($histQuery)) {
        $authorFull  = trim(($h['first_name']??'') . ' ' . ($h['middle_name']??'') . ' ' . ($h['last_name']??''));
        $authorLabel = !empty($authorFull) ? $authorFull : 'System';

        if (!isset($userColorMap[$h['submit_by']])) {
            $userColorMap[$h['submit_by']] = $avatarColors[$colorIndex % count($avatarColors)];
            $colorIndex++;
        }
        $avatarColor = $userColorMap[$h['submit_by']];
        $initials    = strtoupper(substr($h['first_name']??'S',0,1) . substr($h['last_name']??'',0,1));
        $histContent = $h['history_details'] ?? '<em>No content</em>';
        // Build avatar: photo if available, else colored initials
        if (!empty($h['image_file'])) {
            $imgPath = htmlspecialchars('userImage/' . $h['image_file']);
            $avatarHtml = '<img src="' . $imgPath . '" alt="' . htmlspecialchars($initials) . '"
                style="width:30px;height:30px;border-radius:50%;object-fit:cover;box-shadow:0 2px 6px rgba(0,0,0,.12);margin-top:2px;flex-shrink:0;">';
        } else {
            $avatarHtml = '<div class="hist-avatar" style="background:' . $avatarColor . ';">' . htmlspecialchars($initials) . '</div>';
        }
        echo '
        <div class="hist-entry">
            ' . $avatarHtml . '
            <div class="hist-bubble">
                <div class="hist-meta">
                    <span class="hist-author">' . htmlspecialchars($authorLabel) . '</span>
                </div>
                <div class="hist-text">' . $histContent . '</div>
            </div>
        </div>';
    }
} else {
    echo '
    <div class="hist-empty">
        <i class="fa fa-inbox"></i>
        <p>No history records yet. Be the first to add one!</p>
    </div>';
}
?>
</div>

<script>
var histEditorInstance = null;

// Init CKEditor after DOM is ready
(function initHistEditor() {
    if (typeof ClassicEditor === 'undefined') {
        setTimeout(initHistEditor, 100);
        return;
    }
    ClassicEditor
        .create(document.getElementById('newHistoryEditorContainer'), {
            toolbar: [
                'bold', 'italic', 'underline', '|',
                'bulletedList', 'numberedList', '|',
                'blockQuote', 'undo', 'redo'
            ],
            placeholder: 'Write history notes or updates…'
        })
        .then(function(editor) {
            histEditorInstance = editor;
        })
        .catch(function(err) {
            console.error('CKEditor init error:', err);
        });
})();

function saveHistory(orgId) {
    var text = histEditorInstance ? histEditorInstance.getData().trim() : '';
    if (!text || text === '<p>&nbsp;</p>' || text === '<p></p>') {
        if (histEditorInstance) {
            histEditorInstance.editing.view.focus();
        }
        document.querySelector('#newHistoryEditorContainer .ck-editor__editable').style.borderColor = '#ea5455';
        setTimeout(function(){
            var el = document.querySelector('#newHistoryEditorContainer .ck-editor__editable');
            if (el) el.style.borderColor = '';
        }, 2000);
        return;
    }
    var btn = document.getElementById('saveHistoryBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Saving…';

    $.ajax({
        url: 'dmOrganizationTableModal',
        type: 'POST',
        data: { type: 'save_history', org_id: orgId, history_text: text },
        success: function(res) {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa fa-paper-plane"></i> Submit';
            if (res.success) {
                if (histEditorInstance) histEditorInstance.setData('');
                var flash = document.getElementById('histFlash');
                flash.style.display = 'block';
                setTimeout(function(){ flash.style.display = 'none'; }, 2500);
                var colors = ['#7367F0','#FF9F43','#28C76F','#00CFE8','#EA5455','#9C27B0','#F06292','#26A69A'];
                var color  = colors[Math.floor(Math.random() * colors.length)];
                var nameParts = res.name ? res.name.split(' ') : ['U'];
                var initials  = ((nameParts[0]||'U')[0] + ((nameParts[nameParts.length-1]||'')[0]||'')).toUpperCase();
                var newEntry = '<div class="hist-entry">' +
                    '<div class="hist-avatar" style="background:' + color + ';">' + initials + '</div>' +
                    '<div class="hist-bubble">' +
                        '<div class="hist-meta"><span class="hist-author">' + $('<span>').text(res.name||'You').html() + '</span>' +
                        '<span class="hist-date"><i class="fa fa-clock"></i> Just now</span></div>' +
                        '<div class="hist-text">' + res.text + '</div>' +
                    '</div></div>';
                $('#historyTimeline .hist-empty').remove();
                $('#historyTimeline').prepend(newEntry);
            } else {
                alert(res.message || 'Failed to save. Please try again.');
            }
        },
        error: function() {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa fa-paper-plane"></i> Submit';
            alert('Server error. Please try again.');
        }
    });
}
</script>
<?php
}




/* ─────────────────────────────────────────────────────────────────────────── */
/*  GST MODAL CONTENT                                                          */
/* ─────────────────────────────────────────────────────────────────────────── */
elseif ($type === 'gst') {
    $orgInfoQ = mysqli_query($conn, "SELECT organization_gst, organization_gst_type, organization_pan FROM organization_master WHERE organization_id='$orgId'");
    $orgInfo  = $orgInfoQ ? mysqli_fetch_assoc($orgInfoQ) : [];

    echo '<div class="p-3">';
    echo '<p class="text-muted mb-3"><i class="fa fa-building mr-1"></i><strong>' . htmlspecialchars($orgName) . '</strong></p>';

    // Organization GST info box
    echo '<div class="row mb-3">';
    echo '<div class="col-md-6"><div style="background:#e8f5e9;border-radius:10px;padding:14px;border:1px solid #a5d6a7;">';
    echo '<p class="mb-1" style="font-size:0.78rem;color:#666;text-transform:uppercase;font-weight:600;">GST Number</p>';
    $gstNum = !empty($orgInfo['organization_gst']) ? strtoupper($orgInfo['organization_gst']) : 'Not Registered';
    echo '<p class="mb-0" style="font-family:monospace;font-weight:700;font-size:1rem;color:#2e7d32;">' . htmlspecialchars($gstNum) . '</p>';
    echo '</div></div>';
    echo '<div class="col-md-6"><div style="background:#fff3e0;border-radius:10px;padding:14px;border:1px solid #ffcc80;">';
    echo '<p class="mb-1" style="font-size:0.78rem;color:#666;text-transform:uppercase;font-weight:600;">GST Type</p>';
    $gstType = !empty($orgInfo['organization_gst_type']) ? $orgInfo['organization_gst_type'] : 'N/A';
    echo '<p class="mb-0" style="font-weight:700;font-size:1rem;color:#e65100;">' . htmlspecialchars($gstType) . '</p>';
    echo '</div></div>';
    echo '</div>';

    // GST Subscribed Services — full details
    $gstServQ = mysqli_query($conn,
        "SELECT ss.service_subscribe_id, ss.created_on, ss.service_charge, ss.service_charge_cycle,
                sm.service_name, sm.id AS service_id, sm.service_due_date AS svc_due_day, sm.service_period,
                slog.log_id AS log_id,
                slog.for_period AS last_period, slog.filing_date AS last_filing_date,
                slog.create_on  AS last_log_date,
                slog.service_due_date AS log_due_date,
                slog.status     AS last_status,
                slog.payment_status  AS last_payment_status,
                pd.total_professional_fees AS bill_total,
                pd.paid_professional_fees  AS bill_paid
         FROM service_subscribe ss
         JOIN service_master sm ON ss.service_id = sm.id
         JOIN service_group_master sg ON sm.service_group = sg.id
         LEFT JOIN service_subscribe_log slog
                ON slog.organization_id = ss.organization_id
               AND slog.service_id      = sm.id
               AND slog.log_id = (
                       SELECT MAX(log_id) FROM service_subscribe_log
                       WHERE organization_id = ss.organization_id
                         AND service_id = sm.id
                   )
         LEFT JOIN payment_details pd
                ON pd.transaction_type = 'Service'
               AND pd.transaction_id   = slog.log_id
         WHERE ss.organization_id = '$orgId'
           AND sg.id = '1'
           AND ss.status = '1'
         ORDER BY sm.service_name"
    );

    echo '<h6 style="font-weight:700;color:#28C76F;border-bottom:2px solid #e8f5e9;padding-bottom:8px;margin-bottom:14px;"><i class="fa fa-list-check mr-2"></i>GST Subscribed Services</h6>';

    if ($gstServQ && mysqli_num_rows($gstServQ) > 0) {
        while ($gs = mysqli_fetch_assoc($gstServQ)) {
            $hasLog     = !empty($gs['last_period']);
            $lastStatus = $gs['last_status'] ?? '';
            $payStatus  = $gs['last_payment_status'] ?? '';

            /* ── Filing status badge ── */
            if ($lastStatus === '6') {
                $statusBadge     = '<span style="display:inline-flex;align-items:center;gap:4px;background:linear-gradient(135deg,#28c76f,#20a55a);color:#fff;border-radius:20px;padding:3px 12px;font-size:0.71rem;font-weight:700;letter-spacing:.3px;"><i class="fa fa-circle-check"></i> Filed</span>';
                $cardBorderColor = '#28C76F';
                $cardBg          = 'linear-gradient(135deg,#f6fff9 0%,#fff 100%)';
                $tileColor       = '#f0faf4'; $tileBorder = '#c8e6c9'; $labelColor = '#66bb6a';
            } elseif ($hasLog) {
                $statusBadge     = '<span style="display:inline-flex;align-items:center;gap:4px;background:linear-gradient(135deg,#ff9f43,#f57f17);color:#fff;border-radius:20px;padding:3px 12px;font-size:0.71rem;font-weight:700;letter-spacing:.3px;"><i class="fa fa-clock"></i> Pending</span>';
                $cardBorderColor = '#FF9F43';
                $cardBg          = 'linear-gradient(135deg,#fffbf5 0%,#fff 100%)';
                $tileColor       = '#fff8f0'; $tileBorder = '#ffcc80'; $labelColor = '#ffa726';
            } else {
                $statusBadge     = '<span style="display:inline-flex;align-items:center;gap:4px;background:#e0e0e0;color:#757575;border-radius:20px;padding:3px 12px;font-size:0.71rem;font-weight:700;letter-spacing:.3px;"><i class="fa fa-hourglass"></i> Not Started</span>';
                $cardBorderColor = '#bdbdbd';
                $cardBg          = 'linear-gradient(135deg,#fafafa 0%,#fff 100%)';
                $tileColor       = '#f5f5f5'; $tileBorder = '#e0e0e0'; $labelColor = '#9e9e9e';
            }

            /* ── Payment badge + amount ── */
            $billTotal = (float)($gs['bill_total'] ?? 0);
            $billPaid  = (float)($gs['bill_paid']  ?? 0);
            if (!$hasLog && $lastStatus !== '6') {
                $payBadge = '';
                $paymentRow = '';
            } elseif ($payStatus == '4') {
                $payBadge   = '<span style="display:inline-flex;align-items:center;gap:4px;background:linear-gradient(135deg,#28c76f,#20a55a);color:#fff;border-radius:20px;padding:3px 12px;font-size:0.71rem;font-weight:700;"><i class="fa fa-check-double"></i> Paid</span>';
                $paymentRow = '';
            } elseif ($payStatus == '2' || $payStatus == '3') {
                $payBadge = '<span style="display:inline-flex;align-items:center;gap:4px;background:linear-gradient(135deg,#ff9f43,#e65100);color:#fff;border-radius:20px;padding:3px 12px;font-size:0.71rem;font-weight:700;"><i class="fa fa-circle-half-stroke"></i> Partial</span>';
                $pct = $billTotal > 0 ? round(($billPaid / $billTotal) * 100) : 0;
                $paidFmt  = $billPaid  > 0 ? '&#8377;&nbsp;' . number_format($billPaid,  2) : '&#8377;&nbsp;0.00';
                $totalFmt = $billTotal > 0 ? '&#8377;&nbsp;' . number_format($billTotal, 2) : '&mdash;';
                $paymentRow = '
                <div style="grid-column:1/-1;background:#fff3e0;border-radius:9px;padding:10px 14px;border:1px solid #ffcc80;">
                  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                    <span style="font-size:0.74rem;font-weight:700;color:#e65100;"><i class="fa fa-circle-half-stroke mr-1"></i>Payment Progress</span>
                    <span style="font-size:0.74rem;font-weight:700;color:#795548;">' . $paidFmt . ' <span style="font-weight:400;color:#aaa;">of</span> ' . $totalFmt . '</span>
                  </div>
                  <div style="background:#ffe0b2;border-radius:20px;height:8px;overflow:hidden;">
                    <div style="width:' . $pct . '%;height:100%;background:linear-gradient(90deg,#ff9f43,#e65100);border-radius:20px;transition:width .4s;"></div>
                  </div>
                  <div style="font-size:0.7rem;color:#a1887f;margin-top:4px;text-align:right;">' . $pct . '% paid</div>
                </div>';
            } else {
                $payBadge   = '<span style="display:inline-flex;align-items:center;gap:4px;background:linear-gradient(135deg,#ea5455,#c62828);color:#fff;border-radius:20px;padding:3px 12px;font-size:0.71rem;font-weight:700;"><i class="fa fa-xmark"></i> Unpaid</span>';
                $totalFmt   = $billTotal > 0 ? '&#8377;&nbsp;' . number_format($billTotal, 2) : '&mdash;';
                $paymentRow = $billTotal > 0 ? '
                <div style="grid-column:1/-1;background:#fff0f0;border-radius:9px;padding:8px 14px;border:1px solid #ef9a9a;display:flex;align-items:center;justify-content:space-between;">
                  <span style="font-size:0.74rem;font-weight:700;color:#c62828;"><i class="fa fa-xmark-circle mr-1"></i>Amount Due</span>
                  <span style="font-size:0.82rem;font-weight:700;color:#b71c1c;">' . $totalFmt . '</span>
                </div>' : '';
            }

            /* ── Cycle badge ── */
            $cycle = $gs['service_charge_cycle'] ?? '';
            $cycleBadge = $cycle ? '<span style="background:#e8eaf6;color:#3949ab;border-radius:20px;padding:2px 9px;font-size:0.68rem;font-weight:600;">' . htmlspecialchars($cycle) . '</span>' : '';

            /* ── Dates & fees ── */
            $fees       = (!empty($gs['service_charge']) && (float)$gs['service_charge'] > 0) ? '&#8377;&nbsp;' . number_format((float)$gs['service_charge'], 2) : '&mdash;';
            $createdOn  = !empty($gs['created_on'])       ? date('d M Y', strtotime($gs['created_on']))       : '&mdash;';
            $lastLogOn  = !empty($gs['last_log_date'])    ? date('d M Y', strtotime($gs['last_log_date']))    : $createdOn;
            $dueDate    = !empty($gs['log_due_date'])     ? date('d M Y', strtotime($gs['log_due_date']))     : (!empty($gs['svc_due_day']) ? $gs['svc_due_day'] . 'th of month' : '&mdash;');
            $lastPeriod = !empty($gs['last_period'])      ? htmlspecialchars($gs['last_period'])              : '&mdash;';
            $filingDate = !empty($gs['last_filing_date']) ? date('d M Y', strtotime($gs['last_filing_date'])) : '&mdash;';
            $svcName    = htmlspecialchars($gs['service_name']);

            /* ── Info banner for Not Started ── */
            $infoBanner = !$hasLog && $lastStatus !== '6'
                ? '<div style="grid-column:1/-1;background:#fff8e1;border-radius:8px;padding:8px 12px;border:1px solid #ffe082;display:flex;align-items:center;gap:8px;"><i class="fa fa-circle-info" style="color:#f57f17;"></i><span style="font-size:0.77rem;color:#795548;font-weight:600;">No filing activity yet. Last system update: <strong>' . $lastLogOn . '</strong></span></div>'
                : '';

            echo '
            <div style="border:1px solid #e8f5e9;border-left:4px solid ' . $cardBorderColor . ';border-radius:12px;margin-bottom:13px;background:' . $cardBg . ';box-shadow:0 2px 10px rgba(0,0,0,.06);overflow:hidden;">
              <div style="padding:12px 16px 10px;border-bottom:1px solid rgba(0,0,0,.04);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
                <div style="display:flex;align-items:center;gap:8px;">
                  <span style="font-weight:700;font-size:0.93rem;color:#263238;">' . $svcName . '</span>
                  ' . $cycleBadge . '
                </div>
                <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">' . $statusBadge . $payBadge . '</div>
              </div>
              <div style="padding:11px 14px;display:grid;grid-template-columns:repeat(auto-fill,minmax(145px,1fr));gap:8px;">
                <div style="background:' . $tileColor . ';border-radius:8px;padding:8px 10px;border:1px solid ' . $tileBorder . ';">
                  <div style="font-size:0.65rem;text-transform:uppercase;font-weight:700;color:' . $labelColor . ';letter-spacing:.5px;">Subscribed On</div>
                  <div style="font-size:0.82rem;font-weight:600;color:#37474f;margin-top:3px;">' . $createdOn . '</div>
                </div>
                <div style="background:' . $tileColor . ';border-radius:8px;padding:8px 10px;border:1px solid ' . $tileBorder . ';">
                  <div style="font-size:0.65rem;text-transform:uppercase;font-weight:700;color:' . $labelColor . ';letter-spacing:.5px;">Due Date</div>
                  <div style="font-size:0.82rem;font-weight:600;color:#37474f;margin-top:3px;">' . $dueDate . '</div>
                </div>
                <div style="background:' . $tileColor . ';border-radius:8px;padding:8px 10px;border:1px solid ' . $tileBorder . ';">
                  <div style="font-size:0.65rem;text-transform:uppercase;font-weight:700;color:' . $labelColor . ';letter-spacing:.5px;">Service Fees</div>
                  <div style="font-size:0.82rem;font-weight:600;color:#37474f;margin-top:3px;">' . $fees . '</div>
                </div>
                <div style="background:' . $tileColor . ';border-radius:8px;padding:8px 10px;border:1px solid ' . $tileBorder . ';">
                  <div style="font-size:0.65rem;text-transform:uppercase;font-weight:700;color:' . $labelColor . ';letter-spacing:.5px;">Last Filed Period</div>
                  <div style="font-size:0.82rem;font-weight:600;color:#37474f;margin-top:3px;">' . $lastPeriod . '</div>
                </div>
                <div style="background:' . $tileColor . ';border-radius:8px;padding:8px 10px;border:1px solid ' . $tileBorder . ';">
                  <div style="font-size:0.65rem;text-transform:uppercase;font-weight:700;color:' . $labelColor . ';letter-spacing:.5px;">Filing Date</div>
                  <div style="font-size:0.82rem;font-weight:600;color:#37474f;margin-top:3px;">' . $filingDate . '</div>
                </div>
                ' . $infoBanner . $paymentRow . '
              </div>
            </div>';
        }
    } else {
        echo '<div class="text-center py-4 text-muted"><i class="fa fa-file-invoice fa-2x mb-2 d-block" style="color:#ddd;"></i><p>No GST services subscribed for this organization.</p></div>';
    }
    echo '</div>';
}

/* ─────────────────────────────────────────────────────────────────────────── */
/*  IT MODAL CONTENT                                                           */
/* ─────────────────────────────────────────────────────────────────────────── */
elseif ($type === 'it') {
    $orgInfoQ = mysqli_query($conn, "SELECT organization_pan FROM organization_master WHERE organization_id='$orgId'");
    $orgInfo  = $orgInfoQ ? mysqli_fetch_assoc($orgInfoQ) : [];

    echo '<div class="p-3">';
    echo '<p class="text-muted mb-3"><i class="fa fa-building mr-1"></i><strong>' . htmlspecialchars($orgName) . '</strong></p>';

    // PAN info box
    echo '<div class="mb-3"><div style="background:#e3f2fd;border-radius:10px;padding:14px;border:1px solid #90caf9;display:inline-block;min-width:200px;">';
    echo '<p class="mb-1" style="font-size:0.78rem;color:#666;text-transform:uppercase;font-weight:600;">PAN Number</p>';
    $panNum = !empty($orgInfo['organization_pan']) ? strtoupper($orgInfo['organization_pan']) : 'Not Available';
    echo '<p class="mb-0" style="font-family:monospace;font-weight:700;font-size:1rem;color:#1565c0;">' . htmlspecialchars($panNum) . '</p>';
    echo '</div></div>';

    // IT (ITR) Subscribed Services — full details
    $itServQ = mysqli_query($conn,
        "SELECT ss.service_subscribe_id, ss.created_on, ss.service_charge, ss.service_charge_cycle,
                sm.service_name, sm.id AS service_id, sm.service_due_date AS svc_due_day, sm.service_period,
                slog.service_due_date AS log_due_date,
                slog.status           AS last_status,
                slog.payment_status   AS last_payment_status,
                slog.for_period       AS current_period,
                slog_filed.for_period    AS last_period,
                slog_filed.filing_date   AS last_filing_date
         FROM service_subscribe ss
         JOIN service_master sm ON ss.service_id = sm.id
         JOIN service_group_master sg ON sm.service_group = sg.id
         LEFT JOIN service_subscribe_log slog
                ON slog.organization_id = ss.organization_id
               AND slog.service_id      = sm.id
               AND slog.log_id = (
                       SELECT MAX(log_id) FROM service_subscribe_log
                       WHERE organization_id = ss.organization_id
                         AND service_id = sm.id
                   )
         LEFT JOIN service_subscribe_log slog_filed
                ON slog_filed.organization_id = ss.organization_id
               AND slog_filed.service_id      = sm.id
               AND slog_filed.log_id = (
                       SELECT MAX(log_id) FROM service_subscribe_log
                       WHERE organization_id = ss.organization_id
                         AND service_id = sm.id
                         AND status = '6'
                   )
         WHERE ss.organization_id = '$orgId'
           AND sg.id = '3'
           AND ss.status = '1'
         ORDER BY sm.service_name"
    );

    echo '<h6 style="font-weight:700;color:#00CFE8;border-bottom:2px solid #e3f2fd;padding-bottom:8px;margin-bottom:14px;"><i class="fa fa-landmark mr-2"></i>IT Subscribed Services (ITR)</h6>';

    if ($itServQ && mysqli_num_rows($itServQ) > 0) {
        $itrColors = ['ITR-1'=>'#7367F0','ITR-2'=>'#28C76F','ITR-3'=>'#FF9F43','ITR-4'=>'#00CFE8','ITR-5'=>'#ea5455','ITR-6'=>'#1565c0','ITR-7'=>'#6c757d'];
        while ($it = mysqli_fetch_assoc($itServQ)) {
            $svcName     = htmlspecialchars($it['service_name']);
            $accentColor = '#7367F0';
            foreach ($itrColors as $k => $v) { if (stripos($svcName, $k) !== false) { $accentColor = $v; break; } }

            $hasLog     = !empty($it['current_period']);
            $lastStatus = $it['last_status'] ?? '';
            $payStatus  = $it['last_payment_status'] ?? '';

            /* ── Filing status badge ── */
            if ($lastStatus === '6') {
                $statusBadge = '<span style="display:inline-flex;align-items:center;gap:4px;background:linear-gradient(135deg,#28c76f,#20a55a);color:#fff;border-radius:20px;padding:3px 12px;font-size:0.71rem;font-weight:700;letter-spacing:.3px;"><i class="fa fa-circle-check"></i> Filed</span>';
            } elseif ($hasLog) {
                $statusBadge = '<span style="display:inline-flex;align-items:center;gap:4px;background:linear-gradient(135deg,#ff9f43,#f57f17);color:#fff;border-radius:20px;padding:3px 12px;font-size:0.71rem;font-weight:700;letter-spacing:.3px;"><i class="fa fa-clock"></i> Pending</span>';
            } else {
                $statusBadge = '<span style="display:inline-flex;align-items:center;gap:4px;background:#e0e0e0;color:#757575;border-radius:20px;padding:3px 12px;font-size:0.71rem;font-weight:700;letter-spacing:.3px;"><i class="fa fa-hourglass"></i> Not Started</span>';
            }

            /* ── Payment badge ── */
            if (!$hasLog && $lastStatus !== '6') {
                $payBadge = '';
            } elseif ($payStatus == '4') {
                $payBadge = '<span style="display:inline-flex;align-items:center;gap:4px;background:linear-gradient(135deg,#28c76f,#20a55a);color:#fff;border-radius:20px;padding:3px 12px;font-size:0.71rem;font-weight:700;"><i class="fa fa-check-double"></i> Paid</span>';
            } elseif ($payStatus == '2' || $payStatus == '3') {
                $payBadge = '<span style="display:inline-flex;align-items:center;gap:4px;background:linear-gradient(135deg,#ff9f43,#e65100);color:#fff;border-radius:20px;padding:3px 12px;font-size:0.71rem;font-weight:700;"><i class="fa fa-circle-half-stroke"></i> Partial</span>';
            } else {
                $payBadge = '<span style="display:inline-flex;align-items:center;gap:4px;background:linear-gradient(135deg,#ea5455,#c62828);color:#fff;border-radius:20px;padding:3px 12px;font-size:0.71rem;font-weight:700;"><i class="fa fa-xmark"></i> Unpaid</span>';
            }

            /* ── Cycle badge ── */
            $cycle = $it['service_charge_cycle'] ?? '';
            $cycleBadge = $cycle ? '<span style="background:#e8eaf6;color:#3949ab;border-radius:20px;padding:2px 9px;font-size:0.68rem;font-weight:600;">' . htmlspecialchars($cycle) . '</span>' : '';

            /* ── Fees ── */
            $fees = (!empty($it['service_charge']) && (float)$it['service_charge'] > 0)
                ? '&#8377;&nbsp;' . number_format((float)$it['service_charge'], 2)
                : '&mdash;';

            /* ── Dates ── */
            $createdOn  = !empty($it['created_on'])       ? date('d M Y', strtotime($it['created_on']))       : '&mdash;';
            $dueDate    = !empty($it['log_due_date'])     ? date('d M Y', strtotime($it['log_due_date']))     : (!empty($it['svc_due_day']) ? $it['svc_due_day'] . 'th of month' : '&mdash;');
            $filingDate = !empty($it['last_filing_date']) ? date('d M Y', strtotime($it['last_filing_date'])) : '&mdash;';

            // Last Filed Period + derived FY label
            $lastPeriod  = '&mdash;';
            $lastPeriodFY = '';
            if (!empty($it['last_period'])) {
                $lastPeriod = htmlspecialchars($it['last_period']);
                // Extract year from the period string and compute FY
                if (preg_match('/\b(20\d{2})\b/', $it['last_period'], $pyMatch)) {
                    $py = (int)$pyMatch[1];
                    // Determine which FY this year belongs to based on month in period
                    $monthNames = ['january'=>1,'february'=>2,'march'=>3,'april'=>4,'may'=>5,'june'=>6,
                                   'july'=>7,'august'=>8,'september'=>9,'october'=>10,'november'=>11,'december'=>12,
                                   'jan'=>1,'feb'=>2,'mar'=>3,'apr'=>4,'jun'=>6,'jul'=>7,'aug'=>8,
                                   'sep'=>9,'oct'=>10,'nov'=>11,'dec'=>12];
                    $pm = null;
                    foreach ($monthNames as $mName => $mNum) {
                        if (stripos($it['last_period'], $mName) !== false) { $pm = $mNum; break; }
                    }
                    // Jan-Mar = FY of (year-1)-year; Apr-Dec = FY of year-(year+1)
                    if ($pm && $pm <= 3) {
                        $lastPeriodFY = 'FY ' . ($py - 1) . '-' . substr((string)$py, 2);
                    } else {
                        $lastPeriodFY = 'FY ' . $py . '-' . substr((string)($py + 1), 2);
                    }
                }
            }

            /* ── Card accent colors ── */
            $cardBg = 'linear-gradient(135deg,#f8f9ff 0%,#fff 100%)';

            /* ── Bottom grid: "Not Started" vs has-log ── */
            $tileColor = '#f8fbff';
            $tileBorder = '#e3f2fd';
            $labelColor = '#90caf9';
            $bottomGrid = $hasLog || $lastStatus === '6'
                ? '
                <div style="background:' . $tileColor . ';border-radius:8px;padding:8px 10px;border:1px solid ' . $tileBorder . ';">
                  <div style="font-size:0.65rem;text-transform:uppercase;font-weight:700;color:' . $labelColor . ';letter-spacing:.5px;">Subscribed On</div>
                  <div style="font-size:0.82rem;font-weight:600;color:#37474f;margin-top:3px;">' . $createdOn . '</div>
                </div>
                <div style="background:' . $tileColor . ';border-radius:8px;padding:8px 10px;border:1px solid ' . $tileBorder . ';">
                  <div style="font-size:0.65rem;text-transform:uppercase;font-weight:700;color:' . $labelColor . ';letter-spacing:.5px;">Due Date</div>
                  <div style="font-size:0.82rem;font-weight:600;color:#37474f;margin-top:3px;">' . $dueDate . '</div>
                </div>
                <div style="background:' . $tileColor . ';border-radius:8px;padding:8px 10px;border:1px solid ' . $tileBorder . ';">
                  <div style="font-size:0.65rem;text-transform:uppercase;font-weight:700;color:' . $labelColor . ';letter-spacing:.5px;">Service Fees</div>
                  <div style="font-size:0.82rem;font-weight:600;color:#37474f;margin-top:3px;">' . $fees . '</div>
                </div>
                <div style="background:' . $tileColor . ';border-radius:8px;padding:8px 10px;border:1px solid ' . $tileBorder . ';">
                  <div style="font-size:0.65rem;text-transform:uppercase;font-weight:700;color:' . $labelColor . ';letter-spacing:.5px;">Last Filed Period</div>
                  <div style="font-size:0.82rem;font-weight:600;color:#37474f;margin-top:3px;">' . $lastPeriod . '</div>
                </div>
                <div style="background:' . $tileColor . ';border-radius:8px;padding:8px 10px;border:1px solid ' . $tileBorder . ';">
                  <div style="font-size:0.65rem;text-transform:uppercase;font-weight:700;color:' . $labelColor . ';letter-spacing:.5px;">Filing Date</div>
                  <div style="font-size:0.82rem;font-weight:600;color:#37474f;margin-top:3px;">' . $filingDate . '</div>
                </div>'
                : '
                <div style="background:' . $tileColor . ';border-radius:8px;padding:8px 10px;border:1px solid ' . $tileBorder . ';">
                  <div style="font-size:0.65rem;text-transform:uppercase;font-weight:700;color:' . $labelColor . ';letter-spacing:.5px;">Subscribed On</div>
                  <div style="font-size:0.82rem;font-weight:600;color:#37474f;margin-top:3px;">' . $createdOn . '</div>
                </div>
                <div style="background:' . $tileColor . ';border-radius:8px;padding:8px 10px;border:1px solid ' . $tileBorder . ';">
                  <div style="font-size:0.65rem;text-transform:uppercase;font-weight:700;color:' . $labelColor . ';letter-spacing:.5px;">Service Fees</div>
                  <div style="font-size:0.82rem;font-weight:600;color:#37474f;margin-top:3px;">' . $fees . '</div>
                </div>
                <div style="grid-column:1/-1;background:#fff8e1;border-radius:8px;padding:8px 12px;border:1px solid #ffe082;display:flex;align-items:center;gap:8px;">
                  <i class="fa fa-circle-info" style="color:#f57f17;"></i>
                  <span style="font-size:0.78rem;color:#795548;font-weight:600;">No filing activity yet. Last updated on <strong>' . $createdOn . '</strong></span>
                </div>';

            echo '
            <div style="border:1px solid #e3f2fd;border-left:4px solid ' . $accentColor . ';border-radius:12px;margin-bottom:13px;background:' . $cardBg . ';box-shadow:0 2px 10px rgba(0,0,0,.06);overflow:hidden;">
              <div style="padding:12px 16px 10px;border-bottom:1px solid rgba(0,0,0,.04);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
                <div style="display:flex;align-items:center;gap:8px;">
                  <span style="font-weight:700;font-size:0.93rem;color:' . $accentColor . ';">' . $svcName . '</span>
                  ' . $cycleBadge . '
                </div>
                <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">' . $statusBadge . $payBadge . '</div>
              </div>
              <div style="padding:11px 14px;display:grid;grid-template-columns:repeat(auto-fill,minmax(145px,1fr));gap:8px;">
                ' . $bottomGrid . '
              </div>
            </div>';
        }
    } else {
        echo '<div class="text-center py-4 text-muted"><i class="fa fa-landmark fa-2x mb-2 d-block" style="color:#ddd;"></i><p>No IT services (ITR) subscribed for this organization.</p></div>';
    }
    echo '</div>';
}
