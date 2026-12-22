<?php
// Check the service group IDs and what they contain
include 'base/databaseConnection.php';

echo "=== SERVICE GROUPS ===\n";
$q = mysqli_query($conn, "SELECT id, group_name FROM service_group_master ORDER BY id");
if ($q) {
    while ($r = mysqli_fetch_assoc($q)) {
        echo "  ID: {$r['id']} => {$r['group_name']}\n";
    }
} else {
    echo "  ERROR: " . mysqli_error($conn) . "\n";
}

echo "\n=== GST Services (trying sg.id=1) ===\n";
$q1 = mysqli_query($conn, "SELECT sm.id, sm.service_name FROM service_master sm JOIN service_group_master sg ON sm.service_group=sg.id WHERE sg.id='1' ORDER BY sm.service_name");
if ($q1) {
    $c = mysqli_num_rows($q1);
    echo "  Count: $c\n";
    while ($r = mysqli_fetch_assoc($q1)) echo "  {$r['id']}: {$r['service_name']}\n";
} else {
    echo "  ERROR: " . mysqli_error($conn) . "\n";
}

echo "\n=== IT Services (trying sg.id=3) ===\n";
$q2 = mysqli_query($conn, "SELECT sm.id, sm.service_name FROM service_master sm JOIN service_group_master sg ON sm.service_group=sg.id WHERE sg.id='3' ORDER BY sm.service_name");
if ($q2) {
    $c = mysqli_num_rows($q2);
    echo "  Count: $c\n";
    while ($r = mysqli_fetch_assoc($q2)) echo "  {$r['id']}: {$r['service_name']}\n";
} else {
    echo "  ERROR: " . mysqli_error($conn) . "\n";
}

echo "\n=== Organization count check ===\n";
$q3 = mysqli_query($conn, "SELECT COUNT(*) AS c FROM organization_master o WHERE o.status='1'");
if ($q3) {
    $r = mysqli_fetch_assoc($q3);
    echo "  Active orgs: " . $r['c'] . "\n";
}

// Test the DataTable backend call with empty filters
echo "\n=== Test backend AJAX (simulated empty filters) ===\n";
$_POST['draw'] = 1; $_POST['start'] = 0; $_POST['length'] = 5;
$_POST['filter_month'] = ''; $_POST['filter_year'] = '';
$_POST['filter_status'] = ''; $_POST['filter_service'] = ''; $_POST['filter_classification'] = '';
$_POST['search'] = ['value' => ''];
$_POST['order'] = [['column' => 0, 'dir' => 'asc']];
$_SESSION['userDataLenstaxCrm']['user_id'] = 'test';
$_SESSION['userDataLenstaxCrm']['user_role'] = '1'; // admin sees all

ob_start();
include 'dmOrganizationTableBackend.php';
$out = ob_get_clean();
$decoded = json_decode($out, true);
if ($decoded) {
    echo "  recordsTotal: " . ($decoded['recordsTotal'] ?? 'N/A') . "\n";
    echo "  recordsFiltered: " . ($decoded['recordsFiltered'] ?? 'N/A') . "\n";
    echo "  data rows returned: " . count($decoded['data'] ?? []) . "\n";
} else {
    echo "  BAD JSON OUTPUT:\n  " . substr($out, 0, 500) . "\n";
}
