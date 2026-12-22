<?php
/**
 * Recovery Backend AJAX Controller
 * Handles all server-side operations for Dashboard, Notices, Snapshots,
 * Batch Processing, Follow-ups, Disputes, and Recoveries.
 */

ob_start();
session_start();

$action = $_REQUEST['action'] ?? '';

// Only send JSON header if not streaming PDF
if ($action !== 'view_notice_pdf' && $action !== 'download_notice_pdf' && $action !== 'preview_draft_pdf') {
    header('Content-Type: application/json; charset=UTF-8');
}

// 1. Session Authentication Check
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || empty($_SESSION['userDataLenstaxCrm']['user_id'])) {
    if ($action === 'view_notice_pdf' || $action === 'download_notice_pdf' || $action === 'preview_draft_pdf') {
        die('Session expired. Please log in to Lenstax CRM to view notices.');
    }
    echo json_encode(['status' => false, 'message' => 'Session expired. Please log in again.', 'redirect' => 'logout']);
    exit();
}

// 2. Database Connection
$dbConnectPath ='../base/databaseConnection.php';
include($dbConnectPath);

require_once __DIR__ . '/recoveryCore.php';
require_once __DIR__ . '/recoveryPdfGenerator.php';

// Auto-initialize schema & disable ONLY_FULL_GROUP_BY
if (isset($conn) && $conn) {
    mysqli_query($conn, "SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");
    ensureRecoverySchema($conn);
}

// Helper to strictly validate PDF integrity before sending to browser
if (!function_exists('isStrictlyValidPdf')) {
    function isStrictlyValidPdf($bytes) {
        if (empty($bytes) || strlen($bytes) < 500) {
            return false;
        }
        if (substr($bytes, 0, 5) !== '%PDF-') {
            return false;
        }
        $tail = substr($bytes, -512);
        if (strpos($tail, '%%EOF') === false) {
            return false;
        }
        if (strpos($tail, 'startxref') === false) {
            return false;
        }
        if (strpos($bytes, '/Type /Catalog') === false && strpos($bytes, '/Root') === false) {
            return false;
        }
        if (strpos($bytes, 'xref') === false) {
            return false;
        }
        // Detect and reject legacy or malformed page trees pointing to resource object 2
        if (strpos($bytes, '/Kids [2 0 R') !== false) {
            return false;
        }
        return true;
    }
}

$userId = $_SESSION['userDataLenstaxCrm']['user_id'] ?? 'SYSTEM';
$userRole = $_SESSION['userDataLenstaxCrm']['user_role'] ?? 0;

try {
    switch ($action) {

        // ==============================================================
        // 1. DASHBOARD METRICS & CHARTS
        // ==============================================================
        case 'get_dashboard_metrics':
            $metrics = [
                'total_outstanding_clients' => 0,
                'total_outstanding_principal' => 0.0,
                'eligible_for_review' => 0,
                'pending_approval' => 0,
                'notices_generated' => 0,
                'notices_sent' => 0,
                'notices_delivered' => 0,
                'notices_returned' => 0,
                'clients_responded' => 0,
                'clients_disputed' => 0,
                'partial_payments_count' => 0,
                'settled_fully_count' => 0,
                'total_recovered_amount' => 0.0,
                'remaining_outstanding' => 0.0,
                'overdue_followups' => 0,
                'flagged_limitation' => 0
            ];

            // A. Dues Aggregation from organization_master & payment_details
            $duesQ = mysqli_query($conn, "
                SELECT COUNT(DISTINCT o.organization_id) as total_clients,
                       SUM((p.total_professional_fees - p.paid_professional_fees) + 
                           (p.govt_fees - p.paid_govt_fees) + 
                           (p.other_fees - p.paid_other_fees)) as total_due
                FROM organization_master o
                JOIN payment_details p ON o.organization_id = p.organization_id
                WHERE (p.total_professional_fees != p.paid_professional_fees 
                    OR p.govt_fees != p.paid_govt_fees 
                    OR p.other_fees != p.paid_other_fees)
            ");
            if ($duesQ && $row = mysqli_fetch_assoc($duesQ)) {
                $metrics['total_outstanding_clients'] = (int)$row['total_clients'];
                $metrics['total_outstanding_principal'] = round((float)$row['total_due'], 2);
                $metrics['remaining_outstanding'] = $metrics['total_outstanding_principal'];
            }

            // B. Notice status counts from recovery_notices
            $noticeQ = mysqli_query($conn, "
                SELECT notice_status, recovery_status, limitation_status,
                       COUNT(*) as cnt,
                       SUM(total_demand_amount) as demand_sum,
                       SUM(total_recovered_amount) as recovered_sum,
                       SUM(remaining_balance) as remaining_sum
                FROM recovery_notices
                GROUP BY notice_status, recovery_status, limitation_status
            ");
            
            $totalRecovered = 0.0;
            if ($noticeQ) {
                while ($r = mysqli_fetch_assoc($noticeQ)) {
                    $cnt = (int)$r['cnt'];
                    $st = $r['notice_status'];
                    $recSt = $r['recovery_status'];
                    $limSt = $r['limitation_status'];

                    if ($st == 'PENDING_APPROVAL') $metrics['pending_approval'] += $cnt;
                    if (in_array($st, ['GENERATED', 'APPROVED', 'DISPATCHED', 'DELIVERED'])) $metrics['notices_generated'] += $cnt;
                    if (in_array($st, ['DISPATCHED', 'DELIVERED'])) $metrics['notices_sent'] += $cnt;
                    if ($st == 'DELIVERED') $metrics['notices_delivered'] += $cnt;
                    if ($st == 'RETURNED_FAILED') $metrics['notices_returned'] += $cnt;

                    if ($recSt == 'DISPUTED') $metrics['clients_disputed'] += $cnt;
                    if ($recSt == 'PARTIAL') $metrics['partial_payments_count'] += $cnt;
                    if ($recSt == 'SETTLED') $metrics['settled_fully_count'] += $cnt;

                    if ($limSt == 'POTENTIAL_LIMITATION_ISSUE') $metrics['flagged_limitation'] += $cnt;

                    $totalRecovered += (float)$r['recovered_sum'];
                }
            }
            $metrics['total_recovered_amount'] = round($totalRecovered, 2);
            $metrics['remaining_outstanding'] = max(0, $metrics['total_outstanding_principal'] - $metrics['total_recovered_amount']);
            $metrics['eligible_for_review'] = $metrics['total_outstanding_clients'];

            // C. Overdue follow-ups count
            $ovQ = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM recovery_followups WHERE next_followup_date < CURDATE() AND is_completed = 1");
            if ($ovQ && $r = mysqli_fetch_assoc($ovQ)) {
                $metrics['overdue_followups'] = (int)$r['cnt'];
            }

            // D. Disputed accounts count
            $dispQ = mysqli_query($conn, "SELECT COUNT(DISTINCT organization_id) as cnt FROM recovery_disputes WHERE review_status = 'OPEN_REVIEW'");
            if ($dispQ && $r = mysqli_fetch_assoc($dispQ)) {
                $metrics['clients_disputed'] = max($metrics['clients_disputed'], (int)$r['cnt']);
            }

            echo json_encode(['status' => true, 'metrics' => $metrics]);
            break;

        // ==============================================================
        // 2. SERVER-SIDE CLIENT LISTING FOR DASHBOARD
        // ==============================================================
        case 'get_clients_table':
            $start = max(0, (int)($_REQUEST['start'] ?? 0));
            $length = (int)($_REQUEST['length'] ?? 25);
            if ($length <= 0) $length = 25;
            $search = trim($_REQUEST['search']['value'] ?? ($_REQUEST['quickSearch'] ?? ''));
            $agingFilter = $_REQUEST['aging_filter'] ?? 'ALL';
            $noticeStatusFilter = $_REQUEST['notice_status'] ?? 'ALL';
            $recoveryStatusFilter = $_REQUEST['recovery_status'] ?? 'ALL';
            $orgStatusFilter = $_REQUEST['org_status'] ?? '0'; // default negative/left orgs '0', or 'ALL'
            if ($orgStatusFilter === '' || $orgStatusFilter === null) {
                $orgStatusFilter = '0';
            }
            $limitationFilter = $_REQUEST['limitation_status'] ?? 'ALL';

            // Base query joining organization_master and payment_details
            $whereClause = "WHERE (p.total_professional_fees != p.paid_professional_fees 
                                OR p.govt_fees != p.paid_govt_fees 
                                OR p.other_fees != p.paid_other_fees) ";

            if ($orgStatusFilter !== 'ALL') {
                $whereClause .= "AND o.status = '" . mysqli_real_escape_string($conn, $orgStatusFilter) . "' ";
            }

            if (!empty($search)) {
                $sEsc = mysqli_real_escape_string($conn, $search);
                $whereClause .= "AND (o.organization_name LIKE '%{$sEsc}%' 
                                      OR o.organization_id LIKE '%{$sEsc}%' 
                                      OR c.first_name LIKE '%{$sEsc}%' 
                                      OR c.last_name LIKE '%{$sEsc}%' 
                                      OR c.mobile LIKE '%{$sEsc}%' 
                                      OR c.email LIKE '%{$sEsc}%') ";
            }

            if (!empty($noticeStatusFilter) && $noticeStatusFilter !== 'ALL') {
                if ($noticeStatusFilter === 'NOT_GENERATED') {
                    $whereClause .= "AND rn.notice_id IS NULL ";
                } else {
                    $whereClause .= "AND rn.notice_status = '" . mysqli_real_escape_string($conn, $noticeStatusFilter) . "' ";
                }
            }

            if (!empty($limitationFilter) && $limitationFilter !== 'ALL') {
                $whereClause .= "AND rn.limitation_status = '" . mysqli_real_escape_string($conn, $limitationFilter) . "' ";
            }

            $sql = "
                SELECT o.organization_id, o.organization_name, o.customer_id, o.status as org_status,
                       c.first_name, c.middle_name, c.last_name, c.mobile, c.email,
                       SUM(p.total_professional_fees - p.paid_professional_fees) as prof_due,
                       SUM(p.govt_fees - p.paid_govt_fees) as govt_due,
                       SUM(p.other_fees - p.paid_other_fees) as other_due,
                       (SUM(p.total_professional_fees - p.paid_professional_fees) + 
                        SUM(p.govt_fees - p.paid_govt_fees) + 
                        SUM(p.other_fees - p.paid_other_fees)) as total_due_sort,
                       rn.notice_id, rn.notice_number, rn.notice_status, rn.notice_date, 
                       rn.recovery_status, rn.limitation_status, rn.next_followup_date, rn.pdf_file_path
                FROM organization_master o
                JOIN payment_details p ON o.organization_id = p.organization_id
                LEFT JOIN customer_master c ON o.customer_id = c.customer_id
                LEFT JOIN (
                    SELECT n1.notice_id, n1.notice_number, n1.organization_id, n1.notice_status, n1.notice_date,
                           n1.recovery_status, n1.limitation_status, n1.next_followup_date, n1.pdf_file_path
                    FROM recovery_notices n1
                    INNER JOIN (
                        SELECT organization_id, MAX(notice_id) as max_id 
                        FROM recovery_notices GROUP BY organization_id
                    ) n2 ON n1.notice_id = n2.max_id
                ) rn ON o.organization_id = rn.organization_id
                {$whereClause}
                GROUP BY o.organization_id, o.organization_name, o.customer_id, o.status,
                         c.first_name, c.middle_name, c.last_name, c.mobile, c.email,
                         rn.notice_id, rn.notice_number, rn.notice_status, rn.notice_date, 
                         rn.recovery_status, rn.limitation_status, rn.next_followup_date, rn.pdf_file_path
                HAVING (prof_due != 0 OR govt_due != 0 OR other_due != 0)
            ";

            $resAll = mysqli_query($conn, $sql);
            $totalRecords = $resAll ? mysqli_num_rows($resAll) : 0;

            // Fallback: If 0 records found with o.status = '0' and no custom search, try without status restriction
            if ($totalRecords === 0 && $orgStatusFilter === '0' && empty($search) && $noticeStatusFilter === 'ALL') {
                $whereClauseFallback = "WHERE (p.total_professional_fees != p.paid_professional_fees 
                                            OR p.govt_fees != p.paid_govt_fees 
                                            OR p.other_fees != p.paid_other_fees) ";
                $sql = "
                    SELECT o.organization_id, o.organization_name, o.customer_id, o.status as org_status,
                           c.first_name, c.middle_name, c.last_name, c.mobile, c.email,
                           SUM(p.total_professional_fees - p.paid_professional_fees) as prof_due,
                           SUM(p.govt_fees - p.paid_govt_fees) as govt_due,
                           SUM(p.other_fees - p.paid_other_fees) as other_due,
                           (SUM(p.total_professional_fees - p.paid_professional_fees) + 
                            SUM(p.govt_fees - p.paid_govt_fees) + 
                            SUM(p.other_fees - p.paid_other_fees)) as total_due_sort,
                           rn.notice_id, rn.notice_number, rn.notice_status, rn.notice_date, 
                           rn.recovery_status, rn.limitation_status, rn.next_followup_date, rn.pdf_file_path
                    FROM organization_master o
                    JOIN payment_details p ON o.organization_id = p.organization_id
                    LEFT JOIN customer_master c ON o.customer_id = c.customer_id
                    LEFT JOIN (
                        SELECT n1.notice_id, n1.notice_number, n1.organization_id, n1.notice_status, n1.notice_date,
                               n1.recovery_status, n1.limitation_status, n1.next_followup_date, n1.pdf_file_path
                        FROM recovery_notices n1
                        INNER JOIN (
                            SELECT organization_id, MAX(notice_id) as max_id 
                            FROM recovery_notices GROUP BY organization_id
                        ) n2 ON n1.notice_id = n2.max_id
                    ) rn ON o.organization_id = rn.organization_id
                    {$whereClauseFallback}
                    GROUP BY o.organization_id, o.organization_name, o.customer_id, o.status,
                             c.first_name, c.middle_name, c.last_name, c.mobile, c.email,
                             rn.notice_id, rn.notice_number, rn.notice_status, rn.notice_date, 
                             rn.recovery_status, rn.limitation_status, rn.next_followup_date, rn.pdf_file_path
                    HAVING (prof_due != 0 OR govt_due != 0 OR other_due != 0)
                ";
                $resAll = mysqli_query($conn, $sql);
                $totalRecords = $resAll ? mysqli_num_rows($resAll) : 0;
            }

            // Sorting & Paging
            $sqlPaged = $sql . " ORDER BY total_due_sort DESC LIMIT {$start}, {$length}";
            $resPaged = mysqli_query($conn, $sqlPaged);
            if (!$resPaged) {
                // If sorting by alias fails in any MySQL configuration, fallback to clean LIMIT
                $sqlPaged = $sql . " LIMIT {$start}, {$length}";
                $resPaged = mysqli_query($conn, $sqlPaged);
            }

            $data = [];
            if ($resPaged) {
                while ($row = mysqli_fetch_assoc($resPaged)) {
                    $totalDue = (float)$row['prof_due'] + (float)$row['govt_due'] + (float)$row['other_due'];
                    $clientName = $row['organization_name'];
                    $spocName = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));
                    $mobile = $row['mobile'] ?? 'N/A';
                    
                    // Notice status label
                    $nStatus = $row['notice_status'] ?? 'NOT_GENERATED';
                    $rStatus = $row['recovery_status'] ?? 'PENDING';
                    $noticeDate = !empty($row['notice_date']) ? date('d-m-Y', strtotime($row['notice_date'])) : '-';
                    $nextFollowup = !empty($row['next_followup_date']) ? date('d-m-Y', strtotime($row['next_followup_date'])) : '-';
                    
                    // Limitation status
                    $limitationFlag = $row['limitation_status'] ?? 'NOT_REQUIRED';
                    $pdfUrl = !empty($row['notice_id']) ? ('backendFilesFolders/recoveryBackend?action=view_notice_pdf&notice_id=' . $row['notice_id']) : null;

                    $data[] = [
                        'organization_id' => $row['organization_id'],
                        'client_code' => 'LENS' . $row['organization_id'],
                        'organization_name' => htmlspecialchars($clientName),
                        'spoc_name' => htmlspecialchars($spocName),
                        'mobile' => htmlspecialchars($mobile),
                        'email' => htmlspecialchars($row['email'] ?? ''),
                        'outstanding_amount' => round($totalDue, 2),
                        'outstanding_formatted' => '₹' . number_format($totalDue, 2),
                        'notice_id' => $row['notice_id'] ?? null,
                        'notice_number' => $row['notice_number'] ?? '-',
                        'notice_status' => $nStatus,
                        'last_notice_date' => $noticeDate,
                        'next_followup' => $nextFollowup,
                        'recovery_status' => $rStatus,
                        'limitation_status' => $limitationFlag,
                        'pdf_file_path' => $pdfUrl,
                        'pdf_view_url' => $pdfUrl
                    ];
                }
            }

            echo json_encode([
                'draw' => isset($_REQUEST['draw']) ? (int)$_REQUEST['draw'] : 1,
                'recordsTotal' => (int)$totalRecords,
                'recordsFiltered' => (int)$totalRecords,
                'data' => $data
            ], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
            break;

        // ==============================================================
        // 2B. STREAM NOTICE PDF INLINE (NO .php EXTENSION)
        // ==============================================================
        case 'view_notice_pdf':
            try {
                $noticeId = (int)($_REQUEST['notice_id'] ?? 0);
                if ($noticeId <= 0) {
                    throw new Exception('Invalid notice identifier.');
                }
                
                $q = mysqli_query($conn, "SELECT n.*, o.organization_name 
                                          FROM recovery_notices n 
                                          JOIN organization_master o ON n.organization_id = o.organization_id 
                                          WHERE n.notice_id = '{$noticeId}' LIMIT 1");
                if (!$q || mysqli_num_rows($q) == 0) {
                    throw new Exception('Notice record #' . $noticeId . ' not found in system.');
                }
                $notice = mysqli_fetch_assoc($q);

                require_once __DIR__ . '/recoveryPdfGenerator.php';
                
                $pdfData = '';
                $forceRegen = !empty($_REQUEST['regenerate']) || !empty($_REQUEST['force_regenerate']);
                $pdfRel = $notice['pdf_file_path'] ?? '';
                $fullPath = !empty($pdfRel) ? dirname(__DIR__) . '/' . ltrim($pdfRel, '/\\') : '';
                
                // 1. Verify if cached file on disk is strictly valid
                if (!$forceRegen && !empty($fullPath) && file_exists($fullPath) && filesize($fullPath) >= 500) {
                    $diskBytes = @file_get_contents($fullPath);
                    if (isStrictlyValidPdf($diskBytes)) {
                        $pdfData = $diskBytes;
                    }
                }
                
                // 2. If not found or invalid on disk or force requested, regenerate fresh vector PDF
                if (empty($pdfData) || !isStrictlyValidPdf($pdfData)) {
                    $gen = RecoveryPdfBuilder::generateCombinedPdf($conn, $noticeId);
                    if (!empty($gen['status']) && !empty($gen['pdf_content']) && isStrictlyValidPdf($gen['pdf_content'])) {
                        $pdfData = $gen['pdf_content'];
                    } else if (!empty($gen['file_path']) && file_exists($gen['file_path'])) {
                        $diskBytes = @file_get_contents($gen['file_path']);
                        if (isStrictlyValidPdf($diskBytes)) {
                            $pdfData = $diskBytes;
                        }
                    }
                }
                
                // 3. Fallback to live stream generator if still empty
                if (empty($pdfData) || !isStrictlyValidPdf($pdfData)) {
                    $pdfData = RecoveryPdfBuilder::generateLiveDraftPdfStream($conn, (int)$notice['organization_id']);
                }
                
                if (empty($pdfData) || !isStrictlyValidPdf($pdfData)) {
                    throw new Exception('Unable to generate valid PDF document. Please verify client ledger records.');
                }
                
                if (function_exists('ini_set')) {
                    @ini_set('zlib.output_compression', 'Off');
                }
                
                while (ob_get_level()) {
                    ob_end_clean();
                }
                
                $cleanNoticeNum = preg_replace('/[^A-Za-z0-9_-]/', '_', $notice['notice_number'] ?? ('NOTICE_' . $noticeId));
                $fileName = 'DEMAND_NOTICE_' . ($notice['organization_id'] ?? 'ORG') . '_' . $cleanNoticeNum . '.pdf';
                
                header('Content-Type: application/pdf');
                header('Content-Disposition: inline; filename="' . $fileName . '"');
                header('Content-Length: ' . strlen($pdfData));
                header('Content-Transfer-Encoding: binary');
                header('Accept-Ranges: bytes');
                header('Cache-Control: private, max-age=0, must-revalidate');
                header('Pragma: public');
                header('Expires: 0');
                
                echo $pdfData;
                exit();
                
            } catch (Throwable $e) {
                while (ob_get_level()) {
                    ob_end_clean();
                }
                header('Content-Type: text/html; charset=UTF-8');
                echo '<div style="font-family:Arial,sans-serif;padding:30px;color:#721c24;background:#f8d7da;border:1px solid #f5c6cb;border-radius:8px;max-width:700px;margin:50px auto;box-shadow:0 4px 6px rgba(0,0,0,0.1);">';
                echo '<h3 style="margin-top:0;color:#721c24;">Notice Document Error</h3>';
                echo '<p style="font-size:15px;line-height:1.6;">' . htmlspecialchars($e->getMessage()) . '</p>';
                echo '<p style="margin-bottom:0;"><a href="javascript:location.reload()" style="display:inline-block;padding:8px 16px;background:#007bff;color:#fff;text-decoration:none;border-radius:4px;font-weight:bold;">Retry Loading</a></p>';
                echo '</div>';
                exit();
            }
            break;

        // ==============================================================
        // 2C. STREAM DRAFT NOTICE PDF INLINE (LIVE PREVIEW BEFORE ISSUE)
        // ==============================================================
        case 'preview_draft_pdf':
            try {
                $orgId = (int)($_REQUEST['organization_id'] ?? 0);
                if ($orgId <= 0) {
                    throw new Exception('Invalid client identifier.');
                }
                
                require_once __DIR__ . '/recoveryPdfGenerator.php';
                $pdfData = RecoveryPdfBuilder::generateLiveDraftPdfStream($conn, $orgId);
                if (empty($pdfData) || !isStrictlyValidPdf($pdfData)) {
                    throw new Exception('Unable to generate draft preview. Client details or ledger transactions not found.');
                }
                
                if (function_exists('ini_set')) {
                    @ini_set('zlib.output_compression', 'Off');
                }
                
                while (ob_get_level()) {
                    ob_end_clean();
                }
                
                $fileName = 'DRAFT_DEMAND_NOTICE_LENS' . $orgId . '.pdf';
                
                header('Content-Type: application/pdf');
                header('Content-Disposition: inline; filename="' . $fileName . '"');
                header('Content-Length: ' . strlen($pdfData));
                header('Content-Transfer-Encoding: binary');
                header('Accept-Ranges: bytes');
                header('Cache-Control: private, max-age=0, must-revalidate');
                header('Pragma: public');
                header('Expires: 0');
                
                echo $pdfData;
                exit();
                
            } catch (Throwable $e) {
                while (ob_get_level()) {
                    ob_end_clean();
                }
                header('Content-Type: text/html; charset=UTF-8');
                echo '<div style="font-family:Arial,sans-serif;padding:30px;color:#721c24;background:#f8d7da;border:1px solid #f5c6cb;border-radius:8px;max-width:700px;margin:50px auto;">';
                echo '<h3 style="margin-top:0;color:#721c24;">Draft Notice Preview Error</h3>';
                echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
                echo '<p><a href="javascript:location.reload()" style="display:inline-block;padding:8px 16px;background:#007bff;color:#fff;text-decoration:none;border-radius:4px;">Retry</a></p>';
                echo '</div>';
                exit();
            }
            break;

        // ==============================================================
        // 2D. DOWNLOAD NOTICE PDF ATTACHMENT
        // ==============================================================
        case 'download_notice_pdf':
            try {
                $noticeId = (int)($_REQUEST['notice_id'] ?? 0);
                if ($noticeId <= 0) {
                    throw new Exception('Invalid notice identifier.');
                }
                
                $q = mysqli_query($conn, "SELECT n.*, o.organization_name 
                                          FROM recovery_notices n 
                                          JOIN organization_master o ON n.organization_id = o.organization_id 
                                          WHERE n.notice_id = '{$noticeId}' LIMIT 1");
                if (!$q || mysqli_num_rows($q) == 0) {
                    throw new Exception('Notice record not found in system.');
                }
                $notice = mysqli_fetch_assoc($q);
                
                require_once __DIR__ . '/recoveryPdfGenerator.php';
                $pdfData = '';
                $forceRegen = !empty($_REQUEST['regenerate']) || !empty($_REQUEST['force_regenerate']);
                $pdfRel = $notice['pdf_file_path'] ?? '';
                $fullPath = !empty($pdfRel) ? dirname(__DIR__) . '/' . ltrim($pdfRel, '/\\') : '';
                
                if (!$forceRegen && !empty($fullPath) && file_exists($fullPath) && filesize($fullPath) >= 500) {
                    $diskBytes = @file_get_contents($fullPath);
                    if (isStrictlyValidPdf($diskBytes)) {
                        $pdfData = $diskBytes;
                    }
                }
                
                if (empty($pdfData) || !isStrictlyValidPdf($pdfData)) {
                    $gen = RecoveryPdfBuilder::generateCombinedPdf($conn, $noticeId);
                    if (!empty($gen['status']) && !empty($gen['pdf_content']) && isStrictlyValidPdf($gen['pdf_content'])) {
                        $pdfData = $gen['pdf_content'];
                    } else if (!empty($gen['file_path']) && file_exists($gen['file_path'])) {
                        $diskBytes = @file_get_contents($gen['file_path']);
                        if (isStrictlyValidPdf($diskBytes)) {
                            $pdfData = $diskBytes;
                        }
                    }
                }
                
                if (empty($pdfData) || !isStrictlyValidPdf($pdfData)) {
                    $pdfData = RecoveryPdfBuilder::generateLiveDraftPdfStream($conn, (int)$notice['organization_id']);
                }
                
                if (empty($pdfData) || !isStrictlyValidPdf($pdfData)) {
                    throw new Exception('Unable to download PDF document.');
                }
                
                if (function_exists('ini_set')) {
                    @ini_set('zlib.output_compression', 'Off');
                }
                
                while (ob_get_level()) {
                    ob_end_clean();
                }
                
                $cleanNoticeNum = preg_replace('/[^A-Za-z0-9_-]/', '_', $notice['notice_number'] ?? ('NOTICE_' . $noticeId));
                $fileName = 'DEMAND_NOTICE_' . ($notice['organization_id'] ?? 'ORG') . '_' . $cleanNoticeNum . '.pdf';
                
                header('Content-Type: application/pdf');
                header('Content-Disposition: attachment; filename="' . $fileName . '"');
                header('Content-Length: ' . strlen($pdfData));
                header('Content-Transfer-Encoding: binary');
                header('Accept-Ranges: bytes');
                header('Cache-Control: private, max-age=0, must-revalidate');
                header('Pragma: public');
                header('Expires: 0');
                
                echo $pdfData;
                exit();
                
            } catch (Throwable $e) {
                while (ob_get_level()) {
                    ob_end_clean();
                }
                header('Content-Type: text/html; charset=UTF-8');
                echo '<div style="font-family:Arial,sans-serif;padding:30px;color:#721c24;background:#f8d7da;border:1px solid #f5c6cb;border-radius:8px;max-width:700px;margin:50px auto;">';
                echo '<h3 style="margin-top:0;color:#721c24;">Notice Download Error</h3>';
                echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
                echo '<p><a href="javascript:location.reload()" style="display:inline-block;padding:8px 16px;background:#007bff;color:#fff;text-decoration:none;border-radius:4px;">Retry</a></p>';
                echo '</div>';
                exit();
            }
            break;

        // ==============================================================
        // 3. PREVIEW CLIENT LEDGER & VERIFICATION
        // ==============================================================
        case 'preview_client_ledger':
            $orgId = (int)($_REQUEST['organization_id'] ?? 0);
            if (!$orgId) {
                echo json_encode(['status' => false, 'message' => 'Missing Client ID.']);
                exit();
            }

            $ledgerData = calculateClientLedger($conn, $orgId);
            echo json_encode($ledgerData);
            break;

        // ==============================================================
        // 4. GENERATE INDIVIDUAL DEMAND NOTICE & SNAPSHOT
        // ==============================================================
        case 'generate_single_notice':
            $orgId = (int)($_REQUEST['organization_id'] ?? 0);
            if (!$orgId) {
                echo json_encode(['status' => false, 'message' => 'Missing Client ID.']);
                exit();
            }

            // 1. Capture Immutable Snapshot
            $snapshotRes = generateLedgerSnapshot($conn, $orgId, $userId);
            if (!$snapshotRes['status']) {
                echo json_encode($snapshotRes);
                exit();
            }

            $snapshotId = $snapshotRes['snapshot_id'];
            $ledger = $snapshotRes['ledger_data'];

            if (!$ledger['is_reconciled']) {
                echo json_encode([
                    'status' => false, 
                    'message' => 'Ledger Reconciliation Discrepancy: ' . $ledger['discrepancy_details']
                ]);
                exit();
            }

            $noticeNumber = generateNoticeNumber($conn);
            $cutoffDate = $ledger['cutoff_date'];
            $noticeDate = date('Y-m-d');
            $settings = getRecoverySettings($conn);
            $graceDays = (int)($settings['default_payment_grace_days'] ?? 15);
            $paymentDueDate = date('Y-m-d', strtotime("+{$graceDays} days"));
            $principalAmount = $ledger['closing_balance'];
            $totalDemand = $principalAmount; // Interest claim only if explicitly authorized

            $limitationStatus = $ledger['limitation_status'];
            $noticeStatus = 'DRAFT'; // Starts in DRAFT for approval workflow

            $custIdVal = (int)($ledger['customer_id'] ?? 0);
            $insNoticeQ = "INSERT INTO recovery_notices 
                (notice_number, organization_id, customer_id, snapshot_id, principal_amount, 
                 total_demand_amount, remaining_balance, ledger_cutoff_date, notice_date, 
                 payment_due_date, notice_status, recovery_status, limitation_status, created_by)
                VALUES 
                ('{$noticeNumber}', '{$orgId}', '{$custIdVal}', '{$snapshotId}', '{$principalAmount}',
                 '{$totalDemand}', '{$totalDemand}', '{$cutoffDate}', '{$noticeDate}',
                 '{$paymentDueDate}', '{$noticeStatus}', 'PENDING', '{$limitationStatus}', '{$userId}')";

            if (mysqli_query($conn, $insNoticeQ)) {
                $noticeId = mysqli_insert_id($conn);

                // Generate Draft PDF immediately
                $pdfResult = RecoveryPdfBuilder::generateCombinedPdf($conn, $noticeId, '', true);

                logRecoveryAudit($conn, 'NOTICE_CREATED', $orgId, $noticeId, "Draft demand notice {$noticeNumber} created for ₹" . number_format($totalDemand, 2), null, null, $userId);

                echo json_encode([
                    'status' => true,
                    'message' => "Demand Notice {$noticeNumber} generated successfully as Draft.",
                    'notice_id' => $noticeId,
                    'notice_number' => $noticeNumber,
                    'pdf_path' => 'backendFilesFolders/recoveryBackend?action=view_notice_pdf&notice_id=' . $noticeId,
                    'pdf_view_url' => 'backendFilesFolders/recoveryBackend?action=view_notice_pdf&notice_id=' . $noticeId
                ]);
            } else {
                echo json_encode(['status' => false, 'message' => 'Failed to register notice: ' . mysqli_error($conn)]);
            }
            break;

        // ==============================================================
        // 5. BULK NOTICE GENERATION BATCH WORKER
        // ==============================================================
        case 'batch_generate_notices':
            // Accepts an array of client IDs or fetches next batch from negative orgs
            $orgIds = $_REQUEST['org_ids'] ?? [];
            if (empty($orgIds)) {
                // Auto-fetch ungenerated negative org clients with dues
                $autoQ = mysqli_query($conn, "
                    SELECT o.organization_id
                    FROM organization_master o
                    JOIN payment_details p ON o.organization_id = p.organization_id
                    LEFT JOIN recovery_notices rn ON o.organization_id = rn.organization_id
                    WHERE o.status = '0' AND rn.notice_id IS NULL
                    GROUP BY o.organization_id
                    HAVING SUM((p.total_professional_fees - p.paid_professional_fees) + 
                               (p.govt_fees - p.paid_govt_fees) + 
                               (p.other_fees - p.paid_other_fees)) > 0
                    LIMIT 25
                ");
                while ($r = mysqli_fetch_assoc($autoQ)) {
                    $orgIds[] = $r['organization_id'];
                }
            }

            if (empty($orgIds)) {
                echo json_encode(['status' => true, 'completed' => true, 'message' => 'No further pending clients to process in this batch.']);
                exit();
            }

            $successCount = 0;
            $failedCount = 0;
            $errors = [];
            $settings = getRecoverySettings($conn);
            $graceDays = (int)($settings['default_payment_grace_days'] ?? 15);

            foreach ($orgIds as $orgId) {
                $orgId = (int)$orgId;
                
                // Idempotency: skip if already has active notice in Draft or Generated
                $checkActive = mysqli_query($conn, "SELECT notice_id FROM recovery_notices WHERE organization_id = '{$orgId}' AND notice_status NOT IN ('CANCELLED', 'SUPERSEDED') LIMIT 1");
                if ($checkActive && mysqli_num_rows($checkActive) > 0) {
                    continue; // Skip without duplicating
                }

                $snapshotRes = generateLedgerSnapshot($conn, $orgId, $userId);
                if (!$snapshotRes['status']) {
                    $failedCount++;
                    $errors[] = "Client #{$orgId}: " . $snapshotRes['message'];
                    continue;
                }

                $ledger = $snapshotRes['ledger_data'];
                if (!$ledger['is_reconciled']) {
                    $failedCount++;
                    $errors[] = "Client #{$orgId}: Ledger discrepancy. Notice skipped.";
                    continue;
                }

                $noticeNumber = generateNoticeNumber($conn);
                $cutoffDate = $ledger['cutoff_date'];
                $noticeDate = date('Y-m-d');
                $paymentDueDate = date('Y-m-d', strtotime("+{$graceDays} days"));
                $principalAmount = $ledger['closing_balance'];
                $totalDemand = $principalAmount;
                $limitationStatus = $ledger['limitation_status'];
                $snapshotId = $snapshotRes['snapshot_id'];

                $custIdVal = (int)($ledger['customer_id'] ?? 0);
                $insNoticeQ = "INSERT INTO recovery_notices 
                    (notice_number, organization_id, customer_id, snapshot_id, principal_amount, 
                     total_demand_amount, remaining_balance, ledger_cutoff_date, notice_date, 
                     payment_due_date, notice_status, recovery_status, limitation_status, created_by)
                    VALUES 
                    ('{$noticeNumber}', '{$orgId}', '{$custIdVal}', '{$snapshotId}', '{$principalAmount}',
                     '{$totalDemand}', '{$totalDemand}', '{$cutoffDate}', '{$noticeDate}',
                     '{$paymentDueDate}', 'DRAFT', 'PENDING', '{$limitationStatus}', '{$userId}')";

                if (mysqli_query($conn, $insNoticeQ)) {
                    $noticeId = mysqli_insert_id($conn);
                    RecoveryPdfBuilder::generateCombinedPdf($conn, $noticeId, '', true);
                    $successCount++;
                } else {
                    $failedCount++;
                    $errors[] = "Client #{$orgId}: Insert failed.";
                }

                // Memory cleanup per loop
                if (function_exists('gc_collect_cycles')) {
                    gc_collect_cycles();
                }
            }

            echo json_encode([
                'status' => true,
                'batch_processed' => count($orgIds),
                'success_count' => $successCount,
                'failed_count' => $failedCount,
                'errors' => $errors
            ]);
            break;

        // ==============================================================
        // 6. APPROVE NOTICE (SINGLE OR BULK)
        // ==============================================================
        case 'approve_notices':
            $noticeIds = $_REQUEST['notice_ids'] ?? [];
            if (!is_array($noticeIds)) {
                $noticeIds = [$noticeIds];
            }

            if (empty($noticeIds)) {
                echo json_encode(['status' => false, 'message' => 'No notices selected for approval.']);
                exit();
            }

            $approvedCount = 0;
            foreach ($noticeIds as $nId) {
                $nId = (int)$nId;
                $updQ = "UPDATE recovery_notices 
                         SET notice_status = 'APPROVED', approved_by = '{$userId}', approved_at = NOW() 
                         WHERE notice_id = '{$nId}' AND notice_status IN ('DRAFT', 'PENDING_APPROVAL')";
                if (mysqli_query($conn, $updQ) && mysqli_affected_rows($conn) > 0) {
                    // Regenerate clean official PDF without draft watermark
                    RecoveryPdfBuilder::generateCombinedPdf($conn, $nId, '', false);
                    logRecoveryAudit($conn, 'NOTICE_APPROVED', 0, $nId, "Notice ID #{$nId} officially approved by {$userId}", null, null, $userId);
                    $approvedCount++;
                }
            }

            echo json_encode([
                'status' => true,
                'approved_count' => $approvedCount,
                'message' => "{$approvedCount} notice(s) successfully approved."
            ]);
            break;

        // ==============================================================
        // 7. RECORD DISPATCH (POST / EMAIL / WHATSAPP)
        // ==============================================================
        case 'record_dispatch':
            $noticeId = (int)($_REQUEST['notice_id'] ?? 0);
            $channel = $_REQUEST['dispatch_channel'] ?? 'POST';
            $trackingNo = mysqli_real_escape_string($conn, trim($_REQUEST['tracking_number'] ?? ''));
            $courierName = mysqli_real_escape_string($conn, trim($_REQUEST['courier_name'] ?? 'India Post / Speed Post'));
            $recipientEmail = mysqli_real_escape_string($conn, trim($_REQUEST['recipient_email'] ?? ''));
            $recipientMobile = mysqli_real_escape_string($conn, trim($_REQUEST['recipient_mobile'] ?? ''));
            $dispatchDate = !empty($_REQUEST['dispatch_date']) ? $_REQUEST['dispatch_date'] : date('Y-m-d');
            $notes = mysqli_real_escape_string($conn, trim($_REQUEST['notes'] ?? ''));

            $noticeQ = mysqli_query($conn, "SELECT organization_id FROM recovery_notices WHERE notice_id = '{$noticeId}' LIMIT 1");
            if (!$noticeQ || mysqli_num_rows($noticeQ) == 0) {
                echo json_encode(['status' => false, 'message' => 'Notice record not found.']);
                exit();
            }
            $org = mysqli_fetch_assoc($noticeQ);
            $orgId = $org['organization_id'];

            $insDispQ = "INSERT INTO recovery_dispatches 
                (notice_id, organization_id, dispatch_channel, postal_courier_name, 
                 postal_tracking_number, recipient_email, recipient_mobile, dispatch_status, 
                 dispatch_date, notes, dispatched_by)
                VALUES 
                ('{$noticeId}', '{$orgId}', '{$channel}', '{$courierName}', 
                 '{$trackingNo}', '{$recipientEmail}', '{$recipientMobile}', 'DISPATCHED', 
                 '{$dispatchDate}', '{$notes}', '{$userId}')";

            if (mysqli_query($conn, $insDispQ)) {
                // Update parent notice status to DISPATCHED
                mysqli_query($conn, "UPDATE recovery_notices 
                                     SET notice_status = 'DISPATCHED', dispatch_date = '{$dispatchDate}' 
                                     WHERE notice_id = '{$noticeId}'");

                logRecoveryAudit($conn, 'DISPATCH_RECORDED', $orgId, $noticeId, "Notice dispatched via {$channel}. Tracking: {$trackingNo}", null, null, $userId);

                echo json_encode(['status' => true, 'message' => 'Dispatch record saved successfully.']);
            } else {
                echo json_encode(['status' => false, 'message' => 'Failed to save dispatch: ' . mysqli_error($conn)]);
            }
            break;

        // ==============================================================
        // 8. UPDATE DELIVERY STATUS
        // ==============================================================
        case 'update_delivery':
            $dispatchId = (int)($_REQUEST['dispatch_id'] ?? 0);
            $noticeId = (int)($_REQUEST['notice_id'] ?? 0);
            $status = $_REQUEST['delivery_status'] ?? 'DELIVERED'; // DELIVERED or RETURNED_FAILED
            $deliveryDate = !empty($_REQUEST['delivery_date']) ? $_REQUEST['delivery_date'] : date('Y-m-d');
            $returnedReason = mysqli_real_escape_string($conn, trim($_REQUEST['returned_reason'] ?? ''));

            $updDisp = "UPDATE recovery_dispatches 
                        SET dispatch_status = '{$status}', delivery_date = '{$deliveryDate}', returned_reason = '{$returnedReason}' 
                        WHERE notice_id = '{$noticeId}'";
            mysqli_query($conn, $updDisp);

            $noticeStatus = ($status == 'DELIVERED') ? 'DELIVERED' : 'RETURNED_FAILED';
            mysqli_query($conn, "UPDATE recovery_notices 
                                 SET notice_status = '{$noticeStatus}', delivery_date = '{$deliveryDate}' 
                                 WHERE notice_id = '{$noticeId}'");

            logRecoveryAudit($conn, 'DELIVERY_STATUS_UPDATED', 0, $noticeId, "Notice status updated to {$noticeStatus}. Date: {$deliveryDate}", null, null, $userId);

            echo json_encode(['status' => true, 'message' => "Delivery status updated to {$noticeStatus}."]);
            break;

        // ==============================================================
        // 9. ADD PAYMENT FOLLOW-UP
        // ==============================================================
        case 'add_followup':
            $orgId = (int)($_REQUEST['organization_id'] ?? 0);
            $noticeId = !empty($_REQUEST['notice_id']) ? (int)$_REQUEST['notice_id'] : 'NULL';
            $mode = $_REQUEST['communication_mode'] ?? 'CALL';
            $notes = mysqli_real_escape_string($conn, trim($_REQUEST['discussion_notes'] ?? ''));
            $promiseAmount = !empty($_REQUEST['promise_amount']) ? (float)$_REQUEST['promise_amount'] : 'NULL';
            $promiseDate = !empty($_REQUEST['promise_date']) ? "'" . mysqli_real_escape_string($conn, $_REQUEST['promise_date']) . "'" : 'NULL';
            $nextDate = !empty($_REQUEST['next_followup_date']) ? "'" . mysqli_real_escape_string($conn, $_REQUEST['next_followup_date']) . "'" : 'NULL';
            $outcome = $_REQUEST['recovery_outcome'] ?? 'PENDING';
            $assignedEmp = mysqli_real_escape_string($conn, trim($_REQUEST['assigned_employee'] ?? $userId));

            $insFolQ = "INSERT INTO recovery_followups 
                (organization_id, notice_id, assigned_employee_id, communication_mode, 
                 discussion_notes, promise_to_pay_amount, promise_to_pay_date, next_followup_date, 
                 recovery_status_outcome, created_by)
                VALUES 
                ('{$orgId}', {$noticeId}, '{$assignedEmp}', '{$mode}', 
                 '{$notes}', {$promiseAmount}, {$promiseDate}, {$nextDate}, 
                 '{$outcome}', '{$userId}')";

            if (mysqli_query($conn, $insFolQ)) {
                // Update notice last and next followup date if notice exists
                if ($noticeId !== 'NULL') {
                    $nextDateVal = ($nextDate !== 'NULL') ? $nextDate : 'NULL';
                    mysqli_query($conn, "UPDATE recovery_notices 
                                         SET last_followup_date = NOW(), next_followup_date = {$nextDateVal} 
                                         WHERE notice_id = {$noticeId}");
                }

                logRecoveryAudit($conn, 'FOLLOWUP_RECORDED', $orgId, ($noticeId !== 'NULL' ? $noticeId : null), "Follow-up via {$mode}. Outcome: {$outcome}", null, null, $userId);

                echo json_encode(['status' => true, 'message' => 'Follow-up logged successfully.']);
            } else {
                echo json_encode(['status' => false, 'message' => 'Failed to save follow-up: ' . mysqli_error($conn)]);
            }
            break;

        // ==============================================================
        // 10. CLIENT DISPUTE REGISTRATION
        // ==============================================================
        case 'log_dispute':
            $orgId = (int)($_REQUEST['organization_id'] ?? 0);
            $noticeId = !empty($_REQUEST['notice_id']) ? (int)$_REQUEST['notice_id'] : 'NULL';
            $category = $_REQUEST['dispute_category'] ?? 'OTHER';
            $disputedAmount = !empty($_REQUEST['disputed_amount']) ? (float)$_REQUEST['disputed_amount'] : 'NULL';
            $clientRemarks = mysqli_real_escape_string($conn, trim($_REQUEST['client_remarks'] ?? ''));

            // Handle file upload if present
            $evidencePath = '';
            if (!empty($_FILES['evidence_file']['name'])) {
                $upDir = dirname(__DIR__) . '/uploads/recovery_evidence';
                if (!file_exists($upDir)) mkdir($upDir, 0777, true);
                $ext = pathinfo($_FILES['evidence_file']['name'], PATHINFO_EXTENSION);
                $targetFile = $upDir . '/DISPUTE_' . $orgId . '_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['evidence_file']['tmp_name'], $targetFile)) {
                    $evidencePath = 'uploads/recovery_evidence/' . basename($targetFile);
                }
            }
            $evidencePathEsc = mysqli_real_escape_string($conn, $evidencePath);

            $insDispQ = "INSERT INTO recovery_disputes 
                (organization_id, notice_id, dispute_category, disputed_amount, 
                 client_remarks, evidence_attachment, review_status, hold_recovery, created_by)
                VALUES 
                ('{$orgId}', {$noticeId}, '{$category}', {$disputedAmount}, 
                 '{$clientRemarks}', '{$evidencePathEsc}', 'OPEN_REVIEW', 1, '{$userId}')";

            if (mysqli_query($conn, $insDispQ)) {
                // Put notice into DISPUTED / LEGAL_HOLD status
                if ($noticeId !== 'NULL') {
                    mysqli_query($conn, "UPDATE recovery_notices 
                                         SET recovery_status = 'DISPUTED' 
                                         WHERE notice_id = {$noticeId}");
                }

                logRecoveryAudit($conn, 'DISPUTE_REGISTERED', $orgId, ($noticeId !== 'NULL' ? $noticeId : null), "Dispute category: {$category}. Recovery placed on review hold.", null, null, $userId);

                echo json_encode(['status' => true, 'message' => 'Dispute registered and placed on review hold.']);
            } else {
                echo json_encode(['status' => false, 'message' => 'Failed to register dispute: ' . mysqli_error($conn)]);
            }
            break;

        // ==============================================================
        // 11. RECORD PAYMENT RECOVERY
        // ==============================================================
        case 'record_recovery_payment':
            $noticeId = (int)($_REQUEST['notice_id'] ?? 0);
            $recoveredAmount = (float)($_REQUEST['recovered_amount'] ?? 0);
            $paymentRef = mysqli_real_escape_string($conn, trim($_REQUEST['payment_reference'] ?? ''));

            if (!$noticeId || $recoveredAmount <= 0) {
                echo json_encode(['status' => false, 'message' => 'Invalid notice or amount.']);
                exit();
            }

            $nq = mysqli_query($conn, "SELECT total_demand_amount, total_recovered_amount, remaining_balance, organization_id 
                                       FROM recovery_notices WHERE notice_id = '{$noticeId}' LIMIT 1");
            if (!$nq || mysqli_num_rows($nq) == 0) {
                echo json_encode(['status' => false, 'message' => 'Notice record not found.']);
                exit();
            }

            $notice = mysqli_fetch_assoc($nq);
            $newRecovered = (float)$notice['total_recovered_amount'] + $recoveredAmount;
            $newRemaining = max(0, (float)$notice['total_demand_amount'] - $newRecovered);
            $newRecStatus = ($newRemaining <= 0.05) ? 'SETTLED' : 'PARTIAL';

            $updQ = "UPDATE recovery_notices 
                     SET total_recovered_amount = '{$newRecovered}', remaining_balance = '{$newRemaining}', 
                         recovery_status = '{$newRecStatus}', updated_at = NOW() 
                     WHERE notice_id = '{$noticeId}'";

            if (mysqli_query($conn, $updQ)) {
                logRecoveryAudit($conn, 'PAYMENT_RECOVERED', $notice['organization_id'], $noticeId, "Recovered ₹" . number_format($recoveredAmount, 2) . ". Ref: {$paymentRef}. Status: {$newRecStatus}", null, null, $userId);

                echo json_encode([
                    'status' => true,
                    'message' => 'Recovery payment recorded.',
                    'total_recovered' => $newRecovered,
                    'remaining_balance' => $newRemaining,
                    'recovery_status' => $newRecStatus
                ]);
            } else {
                echo json_encode(['status' => false, 'message' => 'Failed to update recovery payment: ' . mysqli_error($conn)]);
            }
            break;

        default:
            echo json_encode(['status' => false, 'message' => 'Unknown action: ' . htmlspecialchars($action)]);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['status' => false, 'message' => 'Server Error: ' . $e->getMessage()]);
}

