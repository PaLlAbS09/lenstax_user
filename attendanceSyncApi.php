<?php
declare(strict_types=1);
date_default_timezone_set('Asia/Kolkata');

// ---------- CONFIG ----------
$API_BASE = 'https://api.etimeoffice.com/api/DownloadInOutPunchData';
$CORP_ID  = 'Lenstax01';
$USERNAME = 'Lenstaxuser';
$PASSWORD = 'Lenstax@123';
$FLAG     = 'true'; // if vendor requires a flag

// ---------- INPUTS ----------
$empCode = $_GET['Empcode']  ?? 'ALL';
$fromStr = $_GET['FromDate'] ?? date('d/m/Y_H:i', strtotime('-24 hours'));
$toStr   = $_GET['ToDate']   ?? date('d/m/Y_H:i');

// Quick format guard (dd/mm/YYYY_HH:mm)
$re = '/^\d{2}\/\d{2}\/\d{4}_\d{2}:\d{2}$/';
if (!preg_match($re, $fromStr) || !preg_match($re, $toStr)) {
    http_response_code(400);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok'=>false,'error'=>'Bad date format. Use dd/mm/YYYY_HH:mm'], JSON_PRETTY_PRINT);
    exit;
}

// ---------- REQUEST ----------
$query = http_build_query([
    'Empcode'  => $empCode,
    'FromDate' => $fromStr,
    'ToDate'   => $toStr,
]);

$apiUrl  = "{$API_BASE}?{$query}";
$basic   = base64_encode("{$CORP_ID}:{$USERNAME}:{$PASSWORD}:{$FLAG}");

// Send proper Basic header + vendor headers for corp/flag
$headers = [
    'Accept: application/json',
    'Authorization: Basic ' . $basic,   // <-- IMPORTANT
    'CorpId: ' . $CORP_ID,              // many TeamOffice setups require these
    'Flag: ' . $FLAG,                   // if not required, you can remove
];

$ch = curl_init($apiUrl);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => $headers,
    CURLOPT_CONNECTTIMEOUT => 20,
    CURLOPT_TIMEOUT        => 120,
    CURLOPT_FOLLOWLOCATION => true,
    // If your host has SSL CA issues, temporarily uncomment (not recommended long-term):
    // CURLOPT_SSL_VERIFYPEER => false,
    // CURLOPT_SSL_VERIFYHOST => 0,
]);
$response = curl_exec($ch);
$httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
$err      = curl_error($ch);
curl_close($ch);

// ---------- OUTPUT ----------
if ($response === false) {
    http_response_code(502);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok'=>false,'error'=>'cURL failed','detail'=>$err], JSON_PRETTY_PRINT);
    exit;
}
header('Content-Type: application/json; charset=utf-8');
if ($httpCode >= 400) {
    http_response_code($httpCode);
    echo $response; // show vendor error JSON
    exit;
}
echo $response; // raw vendor JSON
