<?php
session_start();

// Include Lenstax DB to use standard functions like dataEncryption
include 'base/databaseConnection.php';

// --- IMPORTANT: UPDATE THESE CREDENTIALS ---
// This runs inside Lenstax but needs to fetch data from the Purifylooks Database.
$servername = "localhost";
$username = "purifylooksuser_db_user";
$password = "fI1mn8i)Oz7jfvbn@#$%^&#$%^&3456789"; // Your DB password
$dbname = "purifylooksuser_db"; // Change to actual Purifylooks DB name

$purifyConn = mysqli_connect($servername, $username, $password, $dbname);

if (!$purifyConn) {
    echo '<div class="col-12 text-center py-2"><p class="text-danger">Database connection to Purifylooks failed. Please check credentials in getPurifylooksEmployeeEarningList.php.</p></div>';
    exit;
}

// Fetch actual table names dynamically to avoid any mismatches
$tables = [];
$qTables = mysqli_query($purifyConn, "SHOW TABLES");
if ($qTables) {
    while ($row = mysqli_fetch_row($qTables)) {
        $tables[] = $row[0];
    }
}
$masterUserDetailsTbl = in_array('master_user_details', $tables) ? 'master_user_details' : 'master_user_table';
$userIncentiveTblDetails = in_array('user_incentive_details', $tables) ? 'user_incentive_details' : 'user_incentive_table';
$emsTransactionTblDetails = in_array('ems_transaction_details', $tables) ? 'ems_transaction_details' : 'ems_transaction_table';

$fromDateFull = date('Y-m-01 00:00:00');
$toDateFull   = date('Y-m-t 23:59:59');
$currentMonthYear = date('F Y');
$nextMonthYear = date('F Y', strtotime('+1 month'));


$unlockedIncentives = [];
$qInc = mysqli_query($purifyConn, "SELECT user_id, SUM(inc_amount) AS total_unlocked FROM (SELECT user_id, invoice_id, MAX(incentive_amount) AS inc_amount FROM $userIncentiveTblDetails WHERE transaction_approval = '1' AND incentive_lock = '0' GROUP BY user_id, invoice_id) AS temp GROUP BY user_id");
if ($qInc) {
    while ($r = mysqli_fetch_assoc($qInc)) {
        $unlockedIncentives[$r['user_id']] = $r['total_unlocked'];
    }
}

$incentivesLockedThisMonth = [];
$qLocked = mysqli_query($purifyConn, "SELECT user_id, SUM(inc_amount) as total_locked FROM (SELECT DISTINCT user_id, invoice_id, incentive_amount AS inc_amount FROM $userIncentiveTblDetails WHERE user_id IS NOT NULL AND transaction_approval = '1' AND incentive_lock = '1' AND incentive_lock_date_time BETWEEN '$fromDateFull' AND '$toDateFull') as temp GROUP BY user_id");
if ($qLocked) {
    while ($r = mysqli_fetch_assoc($qLocked)) {
        $incentivesLockedThisMonth[$r['user_id']] = (float)$r['total_locked'];
    }
}


$advances = [];
$qAdv = mysqli_query($purifyConn, "SELECT user_id, SUM(transaction_amount) as total_advance FROM $emsTransactionTblDetails WHERE transaction_type = 'Advance' AND created_date_time BETWEEN '$fromDateFull' AND '$toDateFull' GROUP BY user_id");
if ($qAdv) {
    while ($r = mysqli_fetch_assoc($qAdv)) {
        $advances[$r['user_id']] = $r['total_advance'];
    }
}

$arrears = [];
$qArrear = mysqli_query($purifyConn, "SELECT user_id, SUM(transaction_amount) as total_arrear FROM $emsTransactionTblDetails WHERE transaction_type = 'Carry Forward' AND (target_month = '$currentMonthYear' OR (adjust_with_salary = '0' AND (target_month != '$nextMonthYear' OR target_month IS NULL))) GROUP BY user_id");
if ($qArrear) {
    while ($r = mysqli_fetch_assoc($qArrear)) {
        $arrears[$r['user_id']] = (float)$r['total_arrear'];
    }
}


$gradients = [
    'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
    'linear-gradient(135deg, #2af598 0%, #009efd 100%)',
    'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
    'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
    'linear-gradient(135deg, #fa709a 0%, #fee140 100%)',
    'linear-gradient(135deg, #30cfd0 0%, #330867 100%)'
];
$gradCount = count($gradients);
$i = 0;

$resRoles = mysqli_query($purifyConn, "SELECT id, role FROM master_role_master");
$designations = [];
if ($resRoles) {
    while ($r = mysqli_fetch_assoc($resRoles)) {
        $designations[$r['id']] = $r['role'];
    }
}

// Fetch active employees from Purifylooks DB
$query = "SELECT name, user_id, designation_id, basic_amount FROM $masterUserDetailsTbl WHERE status = '1' AND designation_id IN (3, 4, 8, 11, 12) AND user_id not in ('PLU0066') ORDER BY name ASC";
$result = mysqli_query($purifyConn, $query);

$overallTotalNeedToPay = 0;

if ($result && mysqli_num_rows($result) > 0) {
    ?>
    <style>
        .earning-emp-card .card {
            position: relative;
            overflow: hidden;
        }
        .hover-logo {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 120px;
            opacity: 0;
            transition: all 0.4s ease-in-out;
            transform: translate(-50%, -50%) rotate(-20deg);
            pointer-events: none;
            filter: brightness(0) invert(1);
        }
        .earning-emp-card:hover .hover-logo {
            opacity: 0.15;
            transform: translate(-50%, -50%) rotate(0deg) scale(1.1);
        }
    </style>
    <div class="row w-100 m-0">
    <?php
    while ($row = mysqli_fetch_assoc($result)) {
        $grad = $gradients[$i % $gradCount];
        $i++;
        
        $empName = htmlspecialchars($row['name']);
        $desigName = $designations[$row['designation_id']] ?? 'Employee';
        
        $basicSalary = (float)($row['basic_amount'] ?? 0);
        $totalIncentiveUnlocked = (float)($unlockedIncentives[$row['user_id']] ?? 0);
        $totalAdvance = (float)($advances[$row['user_id']] ?? 0);
        $totalIncentiveLocked = (float)($incentivesLockedThisMonth[$row['user_id']] ?? 0);
        $totalArrear = (float)($arrears[$row['user_id']] ?? 0);
        
        $needToPay = round($basicSalary + $totalIncentiveUnlocked + $totalIncentiveLocked + $totalArrear - $totalAdvance);
        $overallTotalNeedToPay += $needToPay;

        // Encrypting user ID natively and pointing to the new local Lenstax page
        $encryptedEmpId = urlencode($function->dataEncryption($row['user_id']));
        $earningUrl = "purifylooksEmployeeEarningDetails?userId=" . $encryptedEmpId;

        ?>
        <div class="col-xl-3 col-lg-4 col-sm-6 col-12 mb-1 earning-emp-card">
            <a href="<?php echo $earningUrl; ?>" target="_blank" class="text-decoration-none">
                <div class="card shadow-none border-0 transition-hover" style="border-radius: 10px; background: <?php echo $grad; ?>;">
                    <div class="card-body p-1 d-flex align-items-center justify-content-between">
                        <img src="https://purifylooks.com/images/logo.png" class="hover-logo" alt="logo">
                        <div class="d-flex align-items-center">
                            <div class="avatar p-50 m-0 mr-1" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; background-color: rgba(255, 255, 255, 0.25); border-radius: 50%;">
                                <i class="fa-solid fa-user-tie text-white"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 font-weight-bold text-white"><?php echo $empName; ?></h6>
                                <small class="text-white" style="opacity: 0.85;">ID: <?php echo $row['user_id']; ?> | <?php echo $desigName; ?></small><br>
                                <small class="font-weight-bold text-white" style="font-size: 0.85rem; letter-spacing: 0.5px;">Need to Pay: ₹ <?php echo number_format($needToPay, 2); ?></small>
                            </div>
                        </div>
                        <span class="btn btn-sm p-50 text-white" title="View Earning" style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3);"><i class="fa-solid fa-chart-line"></i></span>
                    </div>
                </div>
            </a>
        </div>
        <?php
    }
    echo '</div>';
    echo '<script>if(document.getElementById("purifylooks-total-amount")) { document.getElementById("purifylooks-total-amount").innerHTML = "Total Need to Pay: ₹' . number_format($overallTotalNeedToPay, 2) . '"; }</script>';
} else {
    echo '<div class="col-12 text-center py-2"><p class="text-warning font-weight-bold">No active employees found in Purifylooks.</p></div>';
    echo '<script>if(document.getElementById("purifylooks-total-amount")) { document.getElementById("purifylooks-total-amount").innerHTML = "Total Need to Pay: ₹0.00"; }</script>';
}
?>
