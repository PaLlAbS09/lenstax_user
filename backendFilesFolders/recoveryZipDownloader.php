<?php
/**
 * Bulk ZIP Downloader for Recovery Demand Notices & Ledger Statements
 * Streams ZIP archives of generated PDFs filtered by date, status, or selection.
 */

ob_start();
session_start();

if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || empty($_SESSION['userDataLenstaxCrm']['user_id'])) {
    die("Access denied. Please log in.");
}

$dbConnectPath ='../base/databaseConnection.php';
include($dbConnectPath);

$noticeIds = $_REQUEST['notice_ids'] ?? [];
$filterStatus = $_REQUEST['status'] ?? 'ALL';
$filterDate = $_REQUEST['date'] ?? '';

$where = "WHERE n.pdf_file_path IS NOT NULL AND n.pdf_file_path != '' ";

if (!empty($noticeIds)) {
    if (is_string($noticeIds)) {
        $noticeIds = explode(',', $noticeIds);
    }
    $cleanIds = array_map('intval', $noticeIds);
    $where .= "AND n.notice_id IN (" . implode(',', $cleanIds) . ") ";
} else {
    if ($filterStatus !== 'ALL') {
        $statusEsc = mysqli_real_escape_string($conn, $filterStatus);
        $where .= "AND n.notice_status = '{$statusEsc}' ";
    }
    if (!empty($filterDate)) {
        $dateEsc = mysqli_real_escape_string($conn, $filterDate);
        $where .= "AND n.notice_date = '{$dateEsc}' ";
    }
}

$sql = "SELECT n.notice_id, n.notice_number, n.pdf_file_path, n.organization_id, o.organization_name 
        FROM recovery_notices n
        JOIN organization_master o ON n.organization_id = o.organization_id
        {$where}
        ORDER BY n.notice_id DESC";

$res = mysqli_query($conn, $sql);
if (!$res || mysqli_num_rows($res) == 0) {
    die("No generated notice PDFs found matching your selection criteria.");
}

if (!class_exists('ZipArchive')) {
    die("PHP ZipArchive extension is required but not enabled.");
}

$zip = new ZipArchive();
$tempZipPath = tempnam(sys_get_temp_dir(), 'REC_ZIP_');
if ($zip->open($tempZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    die("Cannot create temporary ZIP file.");
}

$baseDir = dirname(__DIR__);
$fileCount = 0;

while ($row = mysqli_fetch_assoc($res)) {
    $relPath = $row['pdf_file_path'];
    $fullPath = $baseDir . '/' . ltrim($relPath, '/\\');
    
    // Check alternate path if file stored in testcrm
    if (!file_exists($fullPath)) {
        $fullPath = 'D:/New folder (3)/testcrm/testcrm/' . ltrim($relPath, '/\\');
    }

    if (file_exists($fullPath)) {
        $entryName = 'DEMAND_NOTICE_' . $row['organization_id'] . '_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $row['notice_number']) . '.pdf';
        $zip->addFile($fullPath, $entryName);
        $fileCount++;
    }
}

$zip->close();

if ($fileCount === 0) {
    @unlink($tempZipPath);
    die("No physical PDF files found on disk for the selected notices.");
}

// Stream ZIP file
$downloadName = 'Demand_Notices_Batch_' . date('Ymd_His') . '.zip';
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="' . $downloadName . '"');
header('Content-Length: ' . filesize($tempZipPath));
header('Pragma: no-cache');
header('Expires: 0');

readfile($tempZipPath);
@unlink($tempZipPath);
exit();

