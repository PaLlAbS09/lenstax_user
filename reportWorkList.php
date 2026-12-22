<?php
    ob_start();
    session_start();
    if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
    {
        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
    }
    else
    {
        include 'base/databaseConnection.php';
        $mainPageName = "Report Boat";
        $subPageName = "Assign Work Report";

        // Initialize default form values for fresh page loads
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $_POST['startDate'] = date('Y-m-d');
            $_POST['endDate'] = date('Y-m-d');
            $_POST['branchSelect'] = '';
            $_POST['roleSelect'] = '';
            $_POST['selectEmployee'] = '';
        }

        // If only one date is selected, apply it to the other to form a single-day range
        if (!empty($_POST['startDate']) && empty($_POST['endDate'])) {
            $_POST['endDate'] = $_POST['startDate'];
        } else if (empty($_POST['startDate']) && !empty($_POST['endDate'])) {
            $_POST['startDate'] = $_POST['endDate'];
        }

        // Fetch Roles
        $rolesQuery = mysqli_query($conn, "SELECT id, role FROM role_master WHERE id not in ('1') and status=1");
        $rolesList = [];
        $devIds = [];
        while($r = mysqli_fetch_assoc($rolesQuery)){
            if($r['id'] == 8 || $r['id'] == 9){
                $devIds[] = $r['id'];
            } else {
                $rolesList[] = ['id' => $r['id'], 'name' => strtoupper($r['role'])];
            }
        }
        if(!empty($devIds)){
            $rolesList[] = ['id' => implode(',', $devIds), 'name' => 'DEVELOPER'];
        }
        usort($rolesList, function($a, $b) {
            return strcmp($a['name'], $b['name']);
        });

        // Fetch Branches
        $branchQuery = mysqli_query($conn, "SELECT branch_id, branch_name FROM branch_details WHERE status='Active' ORDER BY branch_name ASC");
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="author" content="Lenstax">
    <title><?php echo $subPageName;?> | Lenstax</title>
    <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
    <link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/select/select2.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/datatable/datatables.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        .ajax-result {
            position: absolute;
            top: 60px;
            left: 0;
            /* transform: translate(7%, 69%); */
            z-index: 3;
            min-height: 125px;
            max-height: 500px;
            overflow-y: scroll;
            min-width: 178px;
        }
        .list-group-item {
            border: 0;
        }
        .badge-light-tanmoy{
            color: #aa00ccff;
            background-color: #f6d0ffff;
        }
        .table-tanmoy{
            color: #626262;
            background-color: #edb9f9ff;
        }
        .table th, .table td {
            padding: 1rem;
            vertical-align: middle;
            border-color:#000 !important;
        }
    </style>
</head>
<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
    <?php include 'base/header.php'; ?>
    <?php include 'base/menubar.php'; ?>
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <?php include 'base/breadcrumb.php'; ?>
            <div class="content-body">
                <section class="basic-select2">
                    <div class="row match-height">
                        <div class="col-md-12 col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Work Filter</h4>
                                </div>
                                <div class="card-content">
                                    <div class="card-body">
                                        <form class="form form-horizontal" id="formId" action="" method="POST" enctype="multipart/form-data">
                                            <div class="form-body">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <?php
                                                        if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') || $_SESSION['userDataLenstaxCrm']['user_role']=='7'|| $_SESSION['userDataLenstaxCrm']['user_role']=='14')
                                                        {
                                                        ?>
                                                        <div class="form-group row">
                                                            <div class="col-md-4"><span>Select Branch</span></div>
                                                            <div class="col-md-8">
                                                                <div class="position-relative has-icon-left">
                                                                    <select class="select2 form-control" id="branchSelect" name="branchSelect">
                                                                        <option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Branch</option>
                                                                        <?php
                                                                        while($b = mysqli_fetch_assoc($branchQuery)){
                                                                            $selected = (isset($_POST['branchSelect']) && $_POST['branchSelect'] == $b['branch_id']) ? 'selected' : '';
                                                                            echo '<option value="'.$b['branch_id'].'" '.$selected.'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.strtoupper($b['branch_name']).'</option>';
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                    <div class="form-control-position"><i class="fa fa-building"></i></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <div class="col-md-4"><span>Select Role</span></div>
                                                            <div class="col-md-8">
                                                                <div class="position-relative has-icon-left">
                                                                    <select class="select2 form-control" id="roleSelect" name="roleSelect">
                                                                        <option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Role</option>
                                                                        <?php
                                                                        foreach($rolesList as $role){
                                                                            $selected = (isset($_POST['roleSelect']) && $_POST['roleSelect'] == $role['id']) ? 'selected' : '';
                                                                            echo '<option value="'.$role['id'].'" '.$selected.'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$role['name'].'</option>';
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                    <div class="form-control-position"><i class="fa fa-users"></i></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="user-select-container" <?php if(!isset($_POST['roleSelect']) || $_POST['roleSelect'] == ""){ echo 'style="display:none;"'; } ?>>
                                                            <div class="form-group row">
                                                                <div class="col-md-4">
                                                                    <span>Select Employee</span>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <div class="position-relative has-icon-left">
                                                                        <select id="selectEmployee" name="selectEmployee" class="select2 form-control user-select-dropdown">
                                                                            <option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Employee</option>
                                                                            <?php
                                                                            if(isset($_POST['roleSelect']) && $_POST['roleSelect'] != "")
                                                                            {
                                                                                $roleIds = $_POST['roleSelect'];
                                                                                $branchId = isset($_POST['branchSelect']) ? $_POST['branchSelect'] : '';

                                                                                $query = "select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029','1000063')";
                                                                                if($roleIds != ""){
                                                                                    $query .= " and user_roll in ($roleIds)";
                                                                                }
                                                                                if($branchId != ""){
                                                                                    $query .= " and branch_id = '$branchId'";
                                                                                }
                                                                                $query .= " order by first_name asc";

                                                                                $userDetails = mysqli_query($conn, $query);
                                                                                while($rowUserDetails = mysqli_fetch_array($userDetails))
                                                                                {
                                                                                    $selected = (isset($_POST['selectEmployee']) && $_POST['selectEmployee'] == $rowUserDetails['user_id']) ? 'selected' : '';
                                                                                    echo '<option value="'.$rowUserDetails['user_id'].'" '.$selected.'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$rowUserDetails['first_name']." ".$rowUserDetails['middle_name']." ".$rowUserDetails['last_name'].'</option>';
                                                                                }
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                        <div class="form-control-position">
                                                                            <i class="fa fa-user"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php
                                                        }
                                                        else
                                                        {
                                                        ?>
                                                        <div class="form-group row">
                                                            <div class="col-md-4">
                                                                <span>Select Employee</span>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <div class="position-relative has-icon-left">
                                                                    <select id="selectEmployee1" name="selectEmployee1" class="select2 form-control">
                                                                        <option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Employee</option>
                                                                        <?php
                                                                        $userDetails = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
                                                                        while($rowUserDetails = mysqli_fetch_array($userDetails))
                                                                        {
                                                                        ?>
                                                                        <option value="<?php echo $rowUserDetails['user_id']?>" <?php if((isset($_POST['selectEmployee1']) && $_POST['selectEmployee1'] == $rowUserDetails['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == $rowUserDetails['user_id']){echo "Selected";}?>>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowUserDetails['first_name']." ".$rowUserDetails['middle_name']." ".$rowUserDetails['last_name']?></option>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                    <div class="form-control-position">
                                                                        <i class="fa fa-user"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                                <div class="divider">
                                                    <div class="divider-text">OR</div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="form-group row">
                                                            <div class="col-md-4">
                                                                <span>Start Date</span>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <div class="position-relative has-icon-left">
                                                                    <input type="date" class="form-control" name="startDate" value="<?php echo isset($_POST['startDate']) ? $_POST['startDate'] : ''; ?>">
                                                                    <div class="form-control-position">
                                                                        <i class="fa-regular fa-calendar-days"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group row">
                                                            <div class="col-md-4">
                                                                <span>End Date</span>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <div class="position-relative has-icon-left">
                                                                    <input type="date" class="form-control" name="endDate" value="<?php echo isset($_POST['endDate']) ? $_POST['endDate'] : ''; ?>">
                                                                    <div class="form-control-position">
                                                                        <i class="fa-regular fa-calendar-days"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-8 offset-md-5">
                                                        <button type="submit" class="btn btn-success mr-1 mb-1">Submit</button>
                                                        <a href="reportWorkList" class="btn btn-danger mr-1 mb-1">Reset</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <?php
                if(isset($_POST['selectEmployee1']) && $_POST['selectEmployee1']!== '')
                {
                    $_POST['selectEmployee'] = $_POST['selectEmployee1'];
                }
                if (!empty($_POST['selectEmployee']) && $_POST['selectEmployee'] != 'ALL' && !empty($_POST['startDate']) && !empty($_POST['endDate']))
                {
                ?>
                <section id="basic-datatable">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <?php
                                    $selectUserDeatils = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' AND user_id='".$_POST['selectEmployee']."'");
                                    $rowUserDetails = mysqli_fetch_array($selectUserDeatils);

                                    $employeeName = $rowUserDetails['first_name']." ".$rowUserDetails['middle_name']." ".$rowUserDetails['last_name'];
                                    ?>
                                    <h4 class="card-title">Pending Assigned Work Approval of <b class="text-info"><?php echo $employeeName;?></b> from <b class="text-info"><?php echo $_POST['startDate'];?></b> to <b class="text-info"><?php echo $_POST['endDate'];?></b></h4>
                                </div>
                                <div class="card-content">
                                    <div class="table-responsive mt-1">
                                        <div class="color-indicator" style="padding-left: 22px;">
                                            <p><strong>Color Legend:</strong>
                                                <span class="badge badge-pill badge-light-info">Lenstax</span> |
                                                <span class="badge badge-pill badge-light-warning">Lenspedia</span> |
                                                <span class="badge badge-pill badge-light-danger">Lenspediamemes</span> |
                                                <span class="badge badge-pill badge-light-success">Purifylooks</span> |
                                                <span class="badge badge-pill badge-light-primary">Ticto</span> |
                                                <span class="badge badge-pill badge-light-tanmoy">Gaaoo</span> |
                                                <span class="badge badge-pill badge-light-secondary">Eveningdesk</span> |
                                                <span class="badge badge-pill badge-light-info">Revobin</span> |
                                                <span class="badge badge-pill badge-light-tanmoy">Solardharti</span> |
                                                <span class="badge badge-pill badge-light-danger">Floorsathi</span> |
                                                <span class="badge badge-pill badge-light-success">Chakraplus</span> |
                                                <span class="badge badge-pill badge-light-primary">Wheelslap</span>
                                            </p>
                                        </div>
                                        <table class="table table-bordered mb-0">
                                            <thead>
                                                <tr class="table-primary">
                                                    <th>Details</th>
                                                    <th>Target Date</th>
                                                    <th>Work Assign For</th>
                                                    <th>Work Details (Given by Admin)</th>
                                                    <th>Work Details (Updated by System)</th>
                                                    <th>Work Details (Updated by Employee)</th>
                                                    <th>Status of the Work (Updated by User)</th>
                                                    <th>Status change (by Employee) date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            $assignWorkCounter = 1;

                                            $date = date('Y-m-d');
                                            $selectuser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' AND user_id='".$_POST['selectEmployee']."'");

                                            $start_date_obj = new DateTime($_POST['startDate']);
                                            $end_date_obj = new DateTime($_POST['endDate']);
                                            $end_date_obj->modify('+1 day'); // Make date period inclusive
                                            $date_period = new DatePeriod($start_date_obj, new DateInterval('P1D'), $end_date_obj);

                                            while ($rowUser = mysqli_fetch_array($selectuser))
                                            {
                                                $userId = $rowUser['user_id'];
                                                $userName = $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];

                                                foreach ($date_period as $dt) {
                                                    $currentDate = $dt->format("Y-m-d");

                                                // Fetch work details for Lenstax
                                                $selectWorkAssignForLenstax = mysqli_query($conn, "SELECT * FROM lenstax_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForLenstax = mysqli_fetch_array($selectWorkAssignForLenstax);

                                                // Fetch work details for Lenspedia
                                                $selectWorkAssignForLenspedia = mysqli_query($conn, "SELECT * FROM lenspedia_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForLenspedia = mysqli_fetch_array($selectWorkAssignForLenspedia);

                                                // Fetch work details for Lenspediamemes
                                                $selectWorkAssignForLenspediamemes = mysqli_query($conn, "SELECT * FROM lenspediamemes_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForLenspediamemes = mysqli_fetch_array($selectWorkAssignForLenspediamemes);

                                                // Fetch work details for Purifylooks
                                                $selectWorkAssignForPurifylooks = mysqli_query($conn, "SELECT * FROM purifylooks_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForPurifylooks = mysqli_fetch_array($selectWorkAssignForPurifylooks);

                                                // Fetch work details for Ticto
                                                $selectWorkAssignForTicto = mysqli_query($conn, "SELECT * FROM ticto_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForTicto = mysqli_fetch_array($selectWorkAssignForTicto);

                                                // Fetch work details for Gaaoo
                                                $selectWorkAssignForGaaoo = mysqli_query($conn, "SELECT * FROM gaaoo_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForGaaoo = mysqli_fetch_array($selectWorkAssignForGaaoo);

                                                // Fetch work details for Eveningdesk
                                                $selectWorkAssignForEveningdesk = mysqli_query($conn, "SELECT * FROM eveningdesk_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForEveningdesk = mysqli_fetch_array($selectWorkAssignForEveningdesk);

                                                // Fetch work details for Revobin
                                                $selectWorkAssignForRevobin = mysqli_query($conn, "SELECT * FROM revobin_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForRevobin = mysqli_fetch_array($selectWorkAssignForRevobin);

                                                // Fetch work details for Solardharti
                                                $selectWorkAssignForSolardharti = mysqli_query($conn, "SELECT * FROM solardharti_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForSolardharti = mysqli_fetch_array($selectWorkAssignForSolardharti);

                                                // Fetch work details for Floorsathi
                                                $selectWorkAssignForFloorsathi = mysqli_query($conn, "SELECT * FROM floorsathi_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForFloorsathi = mysqli_fetch_array($selectWorkAssignForFloorsathi);

                                                // Fetch work details for Chakraplus
                                                $selectWorkAssignForChakraplus = mysqli_query($conn, "SELECT * FROM chakraplus_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForChakraplus = mysqli_fetch_array($selectWorkAssignForChakraplus);

                                                // Fetch work details for Wheelslap
                                                $selectWorkAssignForWheelslap = mysqli_query($conn, "SELECT * FROM wheelslap_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForWheelslap = mysqli_fetch_array($selectWorkAssignForWheelslap);

                                                // Check if there is any work assigned in any of the tables
                                                if (mysqli_num_rows($selectWorkAssignForLenstax) > 0 || mysqli_num_rows($selectWorkAssignForLenspedia) > 0 || mysqli_num_rows($selectWorkAssignForLenspediamemes) > 0 || mysqli_num_rows($selectWorkAssignForPurifylooks) > 0 || mysqli_num_rows($selectWorkAssignForTicto) > 0 || mysqli_num_rows($selectWorkAssignForGaaoo) > 0 || mysqli_num_rows($selectWorkAssignForEveningdesk) > 0 || mysqli_num_rows($selectWorkAssignForRevobin) > 0 || mysqli_num_rows($selectWorkAssignForSolardharti) > 0 || mysqli_num_rows($selectWorkAssignForFloorsathi) > 0 || mysqli_num_rows($selectWorkAssignForChakraplus) > 0 || mysqli_num_rows($selectWorkAssignForWheelslap) > 0) {

                                                // --- New Logic to Group Platforms by Status ---
                                                $workRecords = [
                                                    'Lenstax' => $rowWorkAssignForLenstax,
                                                    'Lenspedia' => $rowWorkAssignForLenspedia,
                                                    'Lenspediamemes' => $rowWorkAssignForLenspediamemes,
                                                    'Purifylooks' => $rowWorkAssignForPurifylooks,
                                                    'Ticto' => $rowWorkAssignForTicto,
                                                    'Gaaoo' => $rowWorkAssignForGaaoo,
                                                    'Eveningdesk' => $rowWorkAssignForEveningdesk,
                                                    'Revobin' => $rowWorkAssignForRevobin,
                                                    'Solardharti' => $rowWorkAssignForSolardharti,
                                                    'Floorsathi' => $rowWorkAssignForFloorsathi,
                                                    'Chakraplus' => $rowWorkAssignForChakraplus,
                                                    'Wheelslap' => $rowWorkAssignForWheelslap
                                                ];

                                                $statusGroups = [
                                                    'Approved' => [],
                                                    'Rejected' => [],
                                                    'Pending Approval' => [],
                                                    'Pending Submission' => [],
                                                ];

                                                foreach ($workRecords as $platform => $record) {
                                                    if ($record) { // Check if a work record exists
                                                        switch ($record['work_status_approval']) {
                                                            case '1':
                                                                $statusGroups['Approved'][] = $platform;
                                                                break;
                                                            case '2':
                                                                $statusGroups['Rejected'][] = ['platform' => $platform, 'reason' => $record['reason'] ?? ''];
                                                                break;
                                                            default: // work_status_approval is '0'
                                                                if ($record['work_status'] == '1') {
                                                                    $statusGroups['Pending Approval'][] = $platform;
                                                                } else {
                                                                    $statusGroups['Pending Submission'][] = $platform;
                                                                }
                                                                break;
                                                        }
                                                    }
                                                }
                                            ?>
                                                <!-- Render row if there is data -->
                                                <tr>
                                                    <td rowspan="12" class="table-secondary">
                                                        <?php
                                                        echo "User ID: <b>" . $userId . "</b><br>User Name: <b>" . $userName . "</b><br>";

                                                        $waMsg = "Work Report for " . $currentDate . " - " . $userName . "\n";
                                                        foreach ($workRecords as $platform => $record) {
                                                            if ($record) {
                                                                $status = ($record['work_status'] == 1) ? "Completed" : "Pending";
                                                                $waMsg .= $platform . ": " . strip_tags($record['work_details_by_admin']) . " [" . $status . "]\n";
                                                            }
                                                        }
                                                        $waLink = "https://wa.me/91" . $rowUser['mobile'] . "?text=" . urlencode($waMsg);
                                                        if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') || $_SESSION['userDataLenstaxCrm']['user_role']=='7' || $_SESSION['userDataLenstaxCrm']['user_role']=='14')
                                                        {
                                                            echo '<a href="'.$waLink.'" target="_blank" class="btn btn-icon btn-sm btn-success mb-1"><i class="fa-brands fa-whatsapp"></i></a><br><br>';
                                                        }

                                                        // Display the platforms for each status
                                                        if (!empty($statusGroups['Approved'])) { echo "<div class='badge badge-pill badge-success badge-md mr-1 mb-1'>Approved: " . implode(', ', $statusGroups['Approved']) . "</div><br>"; }
                                                        if (!empty($statusGroups['Rejected']))
                                                        {
                                                            $rejectedPlatforms = array_column($statusGroups['Rejected'], 'platform');
                                                            $clickableAttrs = '';
                                                            if (($_SESSION['userDataLenstaxCrm']['user_role'] == '1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9')) {
                                                                $clickableAttrs = "style='cursor: pointer;' onclick='handleRejectToApprove(\"" . $userId . "\", \"" . $currentDate . "\")' title='Click to approve rejected work'";
                                                            }
                                                            echo "<div class='badge badge-pill badge-danger badge-md mr-1 mb-1' {$clickableAttrs}>Rejected: " . implode(', ', $rejectedPlatforms) . "</div><br>";

                                                            $rejectionReason = '';
                                                            foreach ($statusGroups['Rejected'] as $rejectedItem) {
                                                                if (!empty($rejectedItem['reason'])) {
                                                                    $rejectionReason = $rejectedItem['reason'];
                                                                    break;
                                                                }
                                                            }
                                                            if(!empty($rejectionReason)) { echo "<div class='badge badge-light-danger mt-1' style='white-space: normal; text-align: left;'><b>Reason:</b> " . htmlspecialchars($rejectionReason) . "</div><br>"; }
                                                        }
                                                        if (!empty($statusGroups['Pending Approval'])) { echo "<div class='badge badge-pill badge-warning badge-md mr-1 mb-1'>Pending Approval: " . implode(', ', $statusGroups['Pending Approval']) . "</div><br>"; }
                                                        if (!empty($statusGroups['Pending Submission'])) { echo "<div class='badge badge-pill badge-info badge-md mr-1 mb-1'>Pending Submission: " . implode(', ', $statusGroups['Pending Submission']) . "</div><br>"; }

                                                        // if (!empty($statusGroups['Pending Submission'])) {
                                                        //     echo '<div class="mt-1"><b>Action:</b> Submit All Work</div>';
                                                        // }
                                                        ?>
                                                    </td> <!-- Rowspan for employee ID -->

                                                    <!-- Lenstax Work -->
                                                    <?php
                                                    if (mysqli_num_rows($selectWorkAssignForLenstax) > 0)
                                                    {
                                                    ?>
                                                    <td class="table-info"><?php echo $rowWorkAssignForLenstax['target_date']; ?></td>
                                                    <td class="table-info">Lenstax</td>
                                                    <td class="table-info">
                                                        <?php echo $rowWorkAssignForLenstax['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForLenstax['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForLenstax['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForLenstax['work_status'] == 1 || $rowWorkAssignForLenstax['work_status_approval'] == 1) && ($rowWorkAssignForLenstax['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForLenstax['id']); ?>&platform=Lenstax" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td class="table-info"><?php echo $rowWorkAssignForLenstax['work_details_by_api']; ?></td>
                                                    <td class="table-info"><?php echo $rowWorkAssignForLenstax['work_details_by_employee']; ?></td>
                                                    <td class="table-info">
                                                        <?php
                                                        if ($rowWorkAssignForLenstax['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForLenstax['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td class="table-info">
                                                    <td class="table-info"><?php echo $rowWorkAssignForLenstax['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Lenstax Work -->

                                                <!-- Lenspedia Work -->
                                                <tr class="table-warning">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForLenspedia) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForLenspedia['target_date']; ?></td>
                                                    <td>Lenspedia</td>
                                                    <td>
                                                        <?php echo $rowWorkAssignForLenspedia['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForLenspedia['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForLenspedia['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForLenspedia['work_status'] == 1 || $rowWorkAssignForLenspedia['work_status_approval'] == 1) && ($rowWorkAssignForLenspedia['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForLenspedia['id']); ?>&platform=Lenspedia" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForLenspedia['work_details_by_api']; ?></td>
                                                    <td><?php echo $rowWorkAssignForLenspedia['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForLenspedia['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForLenspedia['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForLenspedia['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Lenspedia Work -->

                                                <!-- Lenspediamemes Work -->
                                                <tr class="table-danger">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForLenspediamemes) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForLenspediamemes['target_date']; ?></td>
                                                    <td>Lenspediamemes</td>
                                                    <td>
                                                        <?php echo $rowWorkAssignForLenspediamemes['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForLenspediamemes['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForLenspediamemes['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForLenspediamemes['work_status'] == 1 || $rowWorkAssignForLenspediamemes['work_status_approval'] == 1) && ($rowWorkAssignForLenspediamemes['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForLenspediamemes['id']); ?>&platform=Lenspediamemes" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForLenspediamemes['work_details_by_api']; ?></td>
                                                    <td><?php echo $rowWorkAssignForLenspediamemes['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForLenspediamemes['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForLenspediamemes['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForLenspediamemes['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Lenspediamemes Work -->

                                                <!-- Purifylooks Work -->
                                                <tr class="table-success">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForPurifylooks) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForPurifylooks['target_date']; ?></td>
                                                    <td>PurifyLooks</td>
                                                    <td>
                                                        <?php echo $rowWorkAssignForPurifylooks['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForPurifylooks['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForPurifylooks['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForPurifylooks['work_status'] == 1 || $rowWorkAssignForPurifylooks['work_status_approval'] == 1) && ($rowWorkAssignForPurifylooks['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForPurifylooks['id']); ?>&platform=PurifyLooks" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForPurifylooks['work_details_by_api']; ?></td>
                                                    <td><?php echo $rowWorkAssignForPurifylooks['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForPurifylooks['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForPurifylooks['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForPurifylooks['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Purifylooks Work -->

                                                <!-- Ticto Work -->
                                                <tr class="table-primary">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForTicto) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForTicto['target_date']; ?></td>
                                                    <td>Ticto</td>
                                                    <td>
                                                        <?php echo $rowWorkAssignForTicto['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForTicto['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForTicto['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForTicto['work_status'] == 1 || $rowWorkAssignForTicto['work_status_approval'] == 1) && ($rowWorkAssignForTicto['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForTicto['id']); ?>&platform=Ticto" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForTicto['work_details_by_api']; ?></td>
                                                    <td><?php echo $rowWorkAssignForTicto['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForTicto['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForTicto['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForTicto['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Ticto Work -->

                                                <!-- Gaaoo Work -->
                                                <tr class="table-tanmoy">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForGaaoo) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForGaaoo['target_date']; ?></td>
                                                    <td>Gaaoo</td>
                                                    <td>
                                                        <?php echo $rowWorkAssignForGaaoo['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForGaaoo['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForGaaoo['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForGaaoo['work_status'] == 1 || $rowWorkAssignForGaaoo['work_status_approval'] == 1) && ($rowWorkAssignForGaaoo['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForGaaoo['id']); ?>&platform=Gaaoo" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForGaaoo['work_details_by_api']; ?></td>
                                                    <td><?php echo $rowWorkAssignForGaaoo['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForGaaoo['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForGaaoo['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForGaaoo['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Gaaoo Work -->

                                                <!-- Eveningdesk Work -->
                                                <tr class="table-secondary">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForEveningdesk) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForEveningdesk['target_date']; ?></td>
                                                    <td>Eveningdesk</td>
                                                    <td style="width: 500px !important;">
                                                        <?php echo $rowWorkAssignForEveningdesk['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForEveningdesk['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForEveningdesk['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForEveningdesk['work_status'] == 1 || $rowWorkAssignForEveningdesk['work_status_approval'] == 1) && ($rowWorkAssignForEveningdesk['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForEveningdesk['id']); ?>&platform=Eveningdesk" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td style="width: 500px !important;"><?php echo $rowWorkAssignForEveningdesk['work_details_by_api']; ?></td>
                                                    <td style="width: 500px !important;"><?php echo $rowWorkAssignForEveningdesk['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForEveningdesk['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForEveningdesk['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForEveningdesk['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Eveningdesk Work -->

                                                <!-- Revobin Work -->
                                                <tr class="table-info">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForRevobin) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForRevobin['target_date']; ?></td>
                                                    <td>Revobin</td>
                                                    <td>
                                                        <?php echo $rowWorkAssignForRevobin['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForRevobin['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForRevobin['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForRevobin['work_status'] == 1 || $rowWorkAssignForRevobin['work_status_approval'] == 1) && ($rowWorkAssignForRevobin['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForRevobin['id']); ?>&platform=Revobin" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForRevobin['work_details_by_api']; ?></td>
                                                    <td><?php echo $rowWorkAssignForRevobin['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForRevobin['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForRevobin['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForRevobin['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Revobin Work -->

                                                <!-- Solardharti Work -->
                                                <tr class="table-tanmoy">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForSolardharti) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForSolardharti['target_date']; ?></td>
                                                    <td>Solardharti</td>
                                                    <td>
                                                        <?php echo $rowWorkAssignForSolardharti['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForSolardharti['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForSolardharti['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForSolardharti['work_status'] == 1 || $rowWorkAssignForSolardharti['work_status_approval'] == 1) && ($rowWorkAssignForSolardharti['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForSolardharti['id']); ?>&platform=Solardharti" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForSolardharti['work_details_by_api']; ?></td>
                                                    <td><?php echo $rowWorkAssignForSolardharti['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForSolardharti['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForSolardharti['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForSolardharti['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Solardharti Work -->

                                                <!-- Floorsathi Work -->
                                                <tr class="table-danger">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForFloorsathi) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForFloorsathi['target_date']; ?></td>
                                                    <td>Floorsathi</td>
                                                    <td>
                                                        <?php echo $rowWorkAssignForFloorsathi['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForFloorsathi['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForFloorsathi['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForFloorsathi['work_status'] == 1 || $rowWorkAssignForFloorsathi['work_status_approval'] == 1) && ($rowWorkAssignForFloorsathi['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForFloorsathi['id']); ?>&platform=Floorsathi" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForFloorsathi['work_details_by_api']; ?></td>
                                                    <td><?php echo $rowWorkAssignForFloorsathi['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForFloorsathi['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForFloorsathi['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForFloorsathi['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Floorsathi Work -->

                                                <!-- Chakraplus Work -->
                                                <tr class="table-success">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForChakraplus) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForChakraplus['target_date']; ?></td>
                                                    <td>Chakraplus</td>
                                                    <td>
                                                        <?php echo $rowWorkAssignForChakraplus['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForChakraplus['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForChakraplus['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForChakraplus['work_status'] == 1 || $rowWorkAssignForChakraplus['work_status_approval'] == 1) && ($rowWorkAssignForChakraplus['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForChakraplus['id']); ?>&platform=Chakraplus" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForChakraplus['work_details_by_api']; ?></td>
                                                    <td><?php echo $rowWorkAssignForChakraplus['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForChakraplus['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForChakraplus['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForChakraplus['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Chakraplus Work -->

                                                <!-- Wheelslap Work -->
                                                <tr class="table-primary">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForWheelslap) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForWheelslap['target_date']; ?></td>
                                                    <td>Wheelslap</td>
                                                    <td>
                                                        <?php echo $rowWorkAssignForWheelslap['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForWheelslap['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForWheelslap['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForWheelslap['work_status'] == 1 || $rowWorkAssignForWheelslap['work_status_approval'] == 1) && ($rowWorkAssignForWheelslap['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForWheelslap['id']); ?>&platform=Wheelslap" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForWheelslap['work_details_by_api']; ?></td>
                                                    <td><?php echo $rowWorkAssignForWheelslap['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForWheelslap['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForWheelslap['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForWheelslap['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Wheelslap Work -->

                                            <?php
                                                $assignWorkCounter++;
                                                }
                                                }
                                            }
                                            ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <?php
                }
                else if (!empty($_POST['startDate']) && !empty($_POST['endDate']))
                {
                ?>
                <section id="basic-datatable">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Pending Assigned Work Approval from <b class="text-info"><?php echo $_POST['startDate'];?></b> to <b class="text-info"><?php echo $_POST['endDate'];?></b></h4>
                                </div>
                                <div class="card-content">
                                    <div class="table-responsive mt-1">
                                        <div class="color-indicator" style="padding-left: 22px;">
                                            <p><strong>Color Legend:</strong>
                                                <span class="badge badge-pill badge-light-info">Lenstax</span> |
                                                <span class="badge badge-pill badge-light-warning">Lenspedia</span> |
                                                <span class="badge badge-pill badge-light-danger">Lenspediamemes</span> |
                                                <span class="badge badge-pill badge-light-success">Purifylooks</span> |
                                                <span class="badge badge-pill badge-light-primary">Ticto</span> |
                                                <span class="badge badge-pill badge-light-tanmoy">Gaaoo</span> |
                                                <span class="badge badge-pill badge-light-secondary">Eveningdesk</span> |
                                                <span class="badge badge-pill badge-light-info">Revobin</span> |
                                                <span class="badge badge-pill badge-light-tanmoy">Solardharti</span> |
                                                <span class="badge badge-pill badge-light-danger">Floorsathi</span> |
                                                <span class="badge badge-pill badge-light-success">Chakraplus</span> |
                                                <span class="badge badge-pill badge-light-primary">Wheelslap</span>
                                            </p>
                                        </div>
                                        <table class="table table-bordered mb-0">
                                            <thead>
                                                <tr class="table-primary">
                                                    <th>Details</th>
                                                    <th>Target Date</th>
                                                    <th>Work Assign For</th>
                                                    <th>Work Details (Given by Admin)</th>
                                                    <th>Work Details (Updated by System)</th>
                                                    <th>Work Details (Updated by Employee)</th>
                                                    <th>Status of the Work (Updated by User)</th>
                                                    <th>Status change (by Employee) date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            $assignWorkCounter = 1;

                                            $date = date('Y-m-d');
                                            //$selectuser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' AND user_id='".$_POST['selectEmployee']."'");
                                            if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') || $_SESSION['userDataLenstaxCrm']['user_role']=='7' || $_SESSION['userDataLenstaxCrm']['user_role']=='14')
                                            {
                                                $query = "SELECT * FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('1000001','1000029')";

                                                if(isset($_POST['branchSelect']) && $_POST['branchSelect'] != "") {
                                                    $query .= " AND branch_id = '".$_POST['branchSelect']."'";
                                                }

                                                if(isset($_POST['roleSelect']) && $_POST['roleSelect'] != "") {
                                                    $roles = $_POST['roleSelect'];
                                                    // Handle multiple roles (e.g. "8,9")
                                                    $query .= " AND user_roll IN ($roles)";
                                                }
                                                $query .= " ORDER BY first_name ASC";

                                                $start_date_obj = new DateTime($_POST['startDate']);
                                                $end_date_obj = new DateTime($_POST['endDate']);
                                                $end_date_obj->modify('+1 day'); // Make date period inclusive
                                                $date_period = new DatePeriod($start_date_obj, new DateInterval('P1D'), $end_date_obj);

                                                $selectuser = mysqli_query($conn, $query);
                                            }
                                            else
                                            {
                                                $selectuser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' AND user_id = '".$_SESSION['userDataLenstaxCrm']['user_id']."'");
                                            }
                                            while ($rowUser = mysqli_fetch_array($selectuser))
                                            {
                                                $userId = $rowUser['user_id'];
                                                $userName = $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];

                                                foreach ($date_period as $dt) {
                                                    $currentDate = $dt->format("Y-m-d");

                                                // Fetch work details for Lenstax
                                                $selectWorkAssignForLenstax = mysqli_query($conn, "SELECT * FROM lenstax_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForLenstax = mysqli_fetch_array($selectWorkAssignForLenstax);

                                                // Fetch work details for Lenspedia
                                                $selectWorkAssignForLenspedia = mysqli_query($conn, "SELECT * FROM lenspedia_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForLenspedia = mysqli_fetch_array($selectWorkAssignForLenspedia);

                                                // Fetch work details for Lenspediamemes
                                                $selectWorkAssignForLenspediamemes = mysqli_query($conn, "SELECT * FROM lenspediamemes_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForLenspediamemes = mysqli_fetch_array($selectWorkAssignForLenspediamemes);

                                                // Fetch work details for Purifylooks
                                                $selectWorkAssignForPurifylooks = mysqli_query($conn, "SELECT * FROM purifylooks_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForPurifylooks = mysqli_fetch_array($selectWorkAssignForPurifylooks);

                                                // Fetch work details for Ticto
                                                $selectWorkAssignForTicto = mysqli_query($conn, "SELECT * FROM ticto_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForTicto = mysqli_fetch_array($selectWorkAssignForTicto);

                                                // Fetch work details for Gaaoo
                                                $selectWorkAssignForGaaoo = mysqli_query($conn, "SELECT * FROM gaaoo_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForGaaoo = mysqli_fetch_array($selectWorkAssignForGaaoo);

                                                // Fetch work details for Eveningdesk
                                                $selectWorkAssignForEveningdesk = mysqli_query($conn, "SELECT * FROM eveningdesk_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForEveningdesk = mysqli_fetch_array($selectWorkAssignForEveningdesk);

                                                // Fetch work details for Revobin
                                                $selectWorkAssignForRevobin = mysqli_query($conn, "SELECT * FROM revobin_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForRevobin = mysqli_fetch_array($selectWorkAssignForRevobin);

                                                // Fetch work details for Solardharti
                                                $selectWorkAssignForSolardharti = mysqli_query($conn, "SELECT * FROM solardharti_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForSolardharti = mysqli_fetch_array($selectWorkAssignForSolardharti);

                                                // Fetch work details for Floorsathi
                                                $selectWorkAssignForFloorsathi = mysqli_query($conn, "SELECT * FROM floorsathi_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForFloorsathi = mysqli_fetch_array($selectWorkAssignForFloorsathi);

                                                // Fetch work details for Chakraplus
                                                $selectWorkAssignForChakraplus = mysqli_query($conn, "SELECT * FROM chakraplus_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForChakraplus = mysqli_fetch_array($selectWorkAssignForChakraplus);

                                                // Fetch work details for Wheelslap
                                                $selectWorkAssignForWheelslap = mysqli_query($conn, "SELECT * FROM wheelslap_work_details_table WHERE assign_to='".$userId."' AND target_date='".$currentDate."' AND status='1' ORDER BY target_date DESC");
                                                $rowWorkAssignForWheelslap = mysqli_fetch_array($selectWorkAssignForWheelslap);

                                                // Check if there is any work assigned in any of the tables
                                                if (mysqli_num_rows($selectWorkAssignForLenstax) > 0 || mysqli_num_rows($selectWorkAssignForLenspedia) > 0 || mysqli_num_rows($selectWorkAssignForLenspediamemes) > 0 || mysqli_num_rows($selectWorkAssignForPurifylooks) > 0 || mysqli_num_rows($selectWorkAssignForTicto) > 0 || mysqli_num_rows($selectWorkAssignForGaaoo) > 0 || mysqli_num_rows($selectWorkAssignForEveningdesk) > 0 || mysqli_num_rows($selectWorkAssignForRevobin) > 0 || mysqli_num_rows($selectWorkAssignForSolardharti) > 0 || mysqli_num_rows($selectWorkAssignForFloorsathi) > 0 || mysqli_num_rows($selectWorkAssignForChakraplus) > 0 || mysqli_num_rows($selectWorkAssignForWheelslap) > 0) {

                                                // --- New Logic to Group Platforms by Status ---
                                                $workRecords = [
                                                    'Lenstax' => $rowWorkAssignForLenstax,
                                                    'Lenspedia' => $rowWorkAssignForLenspedia,
                                                    'Lenspediamemes' => $rowWorkAssignForLenspediamemes,
                                                    'Purifylooks' => $rowWorkAssignForPurifylooks,
                                                    'Ticto' => $rowWorkAssignForTicto,
                                                    'Gaaoo' => $rowWorkAssignForGaaoo,
                                                    'Eveningdesk' => $rowWorkAssignForEveningdesk,
                                                    'Revobin' => $rowWorkAssignForRevobin,
                                                    'Solardharti' => $rowWorkAssignForSolardharti,
                                                    'Floorsathi' => $rowWorkAssignForFloorsathi,
                                                    'Chakraplus' => $rowWorkAssignForChakraplus,
                                                    'Wheelslap' => $rowWorkAssignForWheelslap
                                                ];

                                                $statusGroups = [
                                                    'Approved' => [],
                                                    'Rejected' => [],
                                                    'Pending Approval' => [],
                                                    'Pending Submission' => [],
                                                ];

                                                foreach ($workRecords as $platform => $record) {
                                                    if ($record) { // Check if a work record exists
                                                        switch ($record['work_status_approval']) {
                                                            case '1':
                                                                $statusGroups['Approved'][] = $platform;
                                                                break;
                                                            case '2':
                                                                $statusGroups['Rejected'][] = ['platform' => $platform, 'reason' => $record['reason'] ?? ''];
                                                                break;
                                                            default: // work_status_approval is '0'
                                                                if ($record['work_status'] == '1') {
                                                                    $statusGroups['Pending Approval'][] = $platform;
                                                                } else {
                                                                    $statusGroups['Pending Submission'][] = $platform;
                                                                }
                                                                break;
                                                        }
                                                    }
                                                }
                                            ?>
                                                <!-- Render row if there is data -->
                                                <tr>
                                                    <td rowspan="12" class="table-secondary">
                                                        <?php
                                                        echo "User ID: <b>" . $userId . "</b><br>User Name: <b>" . $userName . "</b><br>";

                                                        $waMsg = "Work Report for " . $currentDate . " - " . $userName . "\n";
                                                        foreach ($workRecords as $platform => $record) {
                                                            if ($record) {
                                                                $status = ($record['work_status'] == 1) ? "Completed" : "Pending";
                                                                $waMsg .= $platform . ": " . strip_tags($record['work_details_by_admin']) . " [" . $status . "]\n";
                                                            }
                                                        }
                                                        $waLink = "https://wa.me/91" . $rowUser['mobile'] . "?text=" . urlencode($waMsg);
                                                        if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') || $_SESSION['userDataLenstaxCrm']['user_role']=='7' || $_SESSION['userDataLenstaxCrm']['user_role']=='14')
                                                        {
                                                            echo '<a href="'.$waLink.'" target="_blank" class="btn btn-icon btn-sm btn-success mb-1"><i class="fa-brands fa-whatsapp"></i></a><br><br>';
                                                        }

                                                        // Display the platforms for each status
                                                        if (!empty($statusGroups['Approved'])) { echo "<div class='badge badge-pill badge-success badge-md mr-1 mb-1'>Approved: " . implode(', ', $statusGroups['Approved']) . "</div><br>"; }
                                                        if (!empty($statusGroups['Rejected']))
                                                        {
                                                            $rejectedPlatforms = array_column($statusGroups['Rejected'], 'platform');
                                                            $clickableAttrs = '';
                                                            if (($_SESSION['userDataLenstaxCrm']['user_role'] == '1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9')) {
                                                                $clickableAttrs = "style='cursor: pointer;' onclick='handleRejectToApprove(\"" . $userId . "\", \"" . $currentDate . "\")' title='Click to approve rejected work'";
                                                            }
                                                            echo "<div class='badge badge-pill badge-danger badge-md mr-1 mb-1' {$clickableAttrs}>Rejected: " . implode(', ', $rejectedPlatforms) . "</div><br>";

                                                            $rejectionReason = '';
                                                            foreach ($statusGroups['Rejected'] as $rejectedItem) {
                                                                if (!empty($rejectedItem['reason'])) {
                                                                    $rejectionReason = $rejectedItem['reason'];
                                                                    break;
                                                                }
                                                            }
                                                            if(!empty($rejectionReason)) { echo "<div class='badge badge-light-danger mt-1' style='white-space: normal; text-align: left;'><b>Reason:</b> " . htmlspecialchars($rejectionReason) . "</div><br>"; }
                                                        }
                                                        if (!empty($statusGroups['Pending Approval'])) { echo "<div class='badge badge-pill badge-warning badge-md mr-1 mb-1'>Pending Approval: " . implode(', ', $statusGroups['Pending Approval']) . "</div><br>"; }
                                                        if (!empty($statusGroups['Pending Submission'])) { echo "<div class='badge badge-pill badge-info badge-md mr-1 mb-1'>Pending Submission: " . implode(', ', $statusGroups['Pending Submission']) . "</div><br>"; }

                                                        // if (!empty($statusGroups['Pending Submission'])) {
                                                        //     echo '<div class="mt-1"><b>Action:</b> Submit All Work</div>';
                                                        // }
                                                        ?>
                                                    </td> <!-- Rowspan for employee ID -->

                                                    <!-- Lenstax Work -->
                                                    <?php
                                                    if (mysqli_num_rows($selectWorkAssignForLenstax) > 0)
                                                    {
                                                    ?>
                                                    <td class="table-info"><?php echo $rowWorkAssignForLenstax['target_date']; ?></td>
                                                    <td class="table-info">Lenstax</td>
                                                    <td class="table-info">
                                                        <?php echo $rowWorkAssignForLenstax['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForLenstax['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForLenstax['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForLenstax['work_status'] == 1 || $rowWorkAssignForLenstax['work_status_approval'] == 1) && ($rowWorkAssignForLenstax['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForLenstax['id']); ?>&platform=Lenstax" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td class="table-info"><?php echo $rowWorkAssignForLenstax['work_details_by_api']; ?></td>
                                                    <td class="table-info"><?php echo $rowWorkAssignForLenstax['work_details_by_employee']; ?></td>
                                                    <td class="table-info">
                                                        <?php
                                                        if ($rowWorkAssignForLenstax['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForLenstax['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td class="table-info">
                                                    <td class="table-info"><?php echo $rowWorkAssignForLenstax['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Lenstax Work -->

                                                <!-- Lenspedia Work -->
                                                <tr class="table-warning">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForLenspedia) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForLenspedia['target_date']; ?></td>
                                                    <td>Lenspedia</td>
                                                    <td>
                                                        <?php echo $rowWorkAssignForLenspedia['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForLenspedia['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForLenspedia['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForLenspedia['work_status'] == 1 || $rowWorkAssignForLenspedia['work_status_approval'] == 1) && ($rowWorkAssignForLenspedia['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForLenspedia['id']); ?>&platform=Lenspedia" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForLenspedia['work_details_by_api']; ?></td>
                                                    <td><?php echo $rowWorkAssignForLenspedia['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForLenspedia['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForLenspedia['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForLenspedia['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Lenspedia Work -->

                                                <!-- Lenspediamemes Work -->
                                                <tr class="table-danger">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForLenspediamemes) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForLenspediamemes['target_date']; ?></td>
                                                    <td>Lenspediamemes</td>
                                                    <td>
                                                        <?php echo $rowWorkAssignForLenspediamemes['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForLenspediamemes['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForLenspediamemes['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForLenspediamemes['work_status'] == 1 || $rowWorkAssignForLenspediamemes['work_status_approval'] == 1) && ($rowWorkAssignForLenspediamemes['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForLenspediamemes['id']); ?>&platform=Lenspediamemes" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForLenspediamemes['work_details_by_api']; ?></td>
                                                    <td><?php echo $rowWorkAssignForLenspediamemes['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForLenspediamemes['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForLenspediamemes['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForLenspediamemes['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Lenspediamemes Work -->

                                                <!-- Purifylooks Work -->
                                                <tr class="table-success">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForPurifylooks) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForPurifylooks['target_date']; ?></td>
                                                    <td>PurifyLooks</td>
                                                    <td>
                                                        <?php echo $rowWorkAssignForPurifylooks['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForPurifylooks['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForPurifylooks['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForPurifylooks['work_status'] == 1 || $rowWorkAssignForPurifylooks['work_status_approval'] == 1) && ($rowWorkAssignForPurifylooks['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForPurifylooks['id']); ?>&platform=PurifyLooks" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForPurifylooks['work_details_by_api']; ?></td>
                                                    <td><?php echo $rowWorkAssignForPurifylooks['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForPurifylooks['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForPurifylooks['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForPurifylooks['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Purifylooks Work -->

                                                <!-- Ticto Work -->
                                                <tr class="table-primary">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForTicto) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForTicto['target_date']; ?></td>
                                                    <td>Ticto</td>
                                                    <td>
                                                        <?php echo $rowWorkAssignForTicto['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForTicto['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForTicto['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForTicto['work_status'] == 1 || $rowWorkAssignForTicto['work_status_approval'] == 1) && ($rowWorkAssignForTicto['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForTicto['id']); ?>&platform=Ticto" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForTicto['work_details_by_api']; ?></td>
                                                    <td><?php echo $rowWorkAssignForTicto['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForTicto['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForTicto['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForTicto['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Ticto Work -->

                                                <!-- Gaaoo Work -->
                                                <tr class="table-tanmoy">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForGaaoo) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForGaaoo['target_date']; ?></td>
                                                    <td>Gaaoo</td>
                                                    <td>
                                                        <?php echo $rowWorkAssignForGaaoo['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForGaaoo['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForGaaoo['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForGaaoo['work_status'] == 1 || $rowWorkAssignForGaaoo['work_status_approval'] == 1) && ($rowWorkAssignForGaaoo['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForGaaoo['id']); ?>&platform=Gaaoo" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForGaaoo['work_details_by_api']; ?></td>
                                                    <td><?php echo $rowWorkAssignForGaaoo['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForGaaoo['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForGaaoo['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForGaaoo['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Gaaoo Work -->

                                                <!-- Eveningdesk Work -->
                                                <tr class="table-secondary">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForEveningdesk) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForEveningdesk['target_date']; ?></td>
                                                    <td>Eveningdesk</td>
                                                    <td style="width: 500px !important;">
                                                        <?php echo $rowWorkAssignForEveningdesk['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForEveningdesk['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForEveningdesk['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForEveningdesk['work_status'] == 1 || $rowWorkAssignForEveningdesk['work_status_approval'] == 1) && ($rowWorkAssignForEveningdesk['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForEveningdesk['id']); ?>&platform=Eveningdesk" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td style="width: 500px !important;"><?php echo $rowWorkAssignForEveningdesk['work_details_by_api']; ?></td>
                                                    <td style="width: 500px !important;"><?php echo $rowWorkAssignForEveningdesk['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForEveningdesk['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForEveningdesk['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForEveningdesk['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Eveningdesk Work -->

                                                <!-- Revobin Work -->
                                                <tr class="table-info">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForRevobin) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForRevobin['target_date']; ?></td>
                                                    <td>Revobin</td>
                                                    <td>
                                                        <?php echo $rowWorkAssignForRevobin['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForRevobin['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForRevobin['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForRevobin['work_status'] == 1 || $rowWorkAssignForRevobin['work_status_approval'] == 1) && ($rowWorkAssignForRevobin['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForRevobin['id']); ?>&platform=Revobin" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForRevobin['work_details_by_api']; ?></td>
                                                    <td><?php echo $rowWorkAssignForRevobin['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForRevobin['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForRevobin['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForRevobin['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Revobin Work -->

                                                <!-- Solardharti Work -->
                                                <tr class="table-tanmoy">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForSolardharti) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForSolardharti['target_date']; ?></td>
                                                    <td>Solardharti</td>
                                                    <td>
                                                        <?php echo $rowWorkAssignForSolardharti['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForSolardharti['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForSolardharti['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForSolardharti['work_status'] == 1 || $rowWorkAssignForSolardharti['work_status_approval'] == 1) && ($rowWorkAssignForSolardharti['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForSolardharti['id']); ?>&platform=Solardharti" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForSolardharti['work_details_by_api']; ?></td>
                                                    <td><?php echo $rowWorkAssignForSolardharti['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForSolardharti['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForSolardharti['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForSolardharti['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Solardharti Work -->

                                                <!-- Floorsathi Work -->
                                                <tr class="table-danger">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForFloorsathi) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForFloorsathi['target_date']; ?></td>
                                                    <td>Floorsathi</td>
                                                    <td>
                                                        <?php echo $rowWorkAssignForFloorsathi['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForFloorsathi['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForFloorsathi['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForFloorsathi['work_status'] == 1 || $rowWorkAssignForFloorsathi['work_status_approval'] == 1) && ($rowWorkAssignForFloorsathi['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForFloorsathi['id']); ?>&platform=Floorsathi" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForFloorsathi['work_details_by_api']; ?></td>
                                                    <td><?php echo $rowWorkAssignForFloorsathi['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForFloorsathi['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForFloorsathi['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForFloorsathi['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Floorsathi Work -->

                                                <!-- Chakraplus Work -->
                                                <tr class="table-success">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForChakraplus) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForChakraplus['target_date']; ?></td>
                                                    <td>Chakraplus</td>
                                                    <td>
                                                        <?php echo $rowWorkAssignForChakraplus['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForChakraplus['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForChakraplus['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForChakraplus['work_status'] == 1 || $rowWorkAssignForChakraplus['work_status_approval'] == 1) && ($rowWorkAssignForChakraplus['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForChakraplus['id']); ?>&platform=Chakraplus" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForChakraplus['work_details_by_api']; ?></td>
                                                    <td><?php echo $rowWorkAssignForChakraplus['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForChakraplus['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForChakraplus['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForChakraplus['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Chakraplus Work -->

                                                <!-- Wheelslap Work -->
                                                <tr class="table-primary">
                                                    <?php
                                                    if(mysqli_num_rows($selectWorkAssignForWheelslap) > 0)
                                                    {
                                                    ?>
                                                    <td><?php echo $rowWorkAssignForWheelslap['target_date']; ?></td>
                                                    <td>Wheelslap</td>
                                                    <td>
                                                        <?php echo $rowWorkAssignForWheelslap['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForWheelslap['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForWheelslap['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
                                                        <?php if(($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='9') && !($rowWorkAssignForWheelslap['work_status'] == 1 || $rowWorkAssignForWheelslap['work_status_approval'] == 1) && ($rowWorkAssignForWheelslap['target_date'] >= date('Y-m-d'))){ ?>
                                                        <a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForWheelslap['id']); ?>&platform=Wheelslap" target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i class="feather icon-edit"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForWheelslap['work_details_by_api']; ?></td>
                                                    <td><?php echo $rowWorkAssignForWheelslap['work_details_by_employee']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rowWorkAssignForWheelslap['work_status'] == 0)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                        }
                                                        elseif ($rowWorkAssignForWheelslap['work_status'] == 1)
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                        }
                                                        else
                                                        {
                                                            echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $rowWorkAssignForWheelslap['work_status_change_date_time']; ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <!-- End of Wheelslap Work -->

                                            <?php
                                                $assignWorkCounter++;
                                                }
                                                }
                                            }
                                            ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <?php
                }
                else
                {
                ?>
                <section id="basic-datatable">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header" style="padding: 15px;">
                                    <h4 class="card-title"><b class="text-danger">Please Select Either </b><b class="text-info">Only Dates</b><b class="text-danger"> or Select </b><b class="text-info">Employee and Dates</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>
    <?php include 'base/footer.php'; ?>
    <script src="app-assets/vendors/js/vendors.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/pdfmake.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/vfs_fonts.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/datatables.buttons.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/buttons.html5.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/buttons.print.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/buttons.bootstrap.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js"></script>
    <script src="app-assets/js/core/app-menu.js"></script>
    <script src="app-assets/js/core/app.js"></script>
    <script src="app-assets/js/scripts/components.js"></script>
    <script src="app-assets/js/scripts/datatables/datatable.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
    <script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="app-assets/js/scripts/forms/select/form-select2.js"></script>
    <script>
        function formatUser(state) {
            if (!state.id) { return state.text; }
            var element = $(state.element);
            var name = element.data('name');
            var role = element.data('role');
            if (name && role) {
                return $('<span><b>' + name + '</b> (' + role + ')</span>');
            }
            return state.text;
        }

        function fetchUsers(preserveSelection = false) {
            var roles = $('#roleSelect').val();
            var branch = $('#branchSelect').val();
            if(roles != "")
            {
                $('.user-select-container').show();
                $.ajax({
                    type: "POST",
                    url: "backendFilesFolders/getUsersByRole",
                    data: { roles: roles, branch: branch },
                    success: function(response) {
                        $('#selectEmployee').html(response);

                        if(preserveSelection) {
                            var selectedEmployee = '<?php echo isset($_POST['selectEmployee']) ? htmlspecialchars($_POST['selectEmployee']) : ''; ?>';
                            if(selectedEmployee) {
                                $('#selectEmployee').val(selectedEmployee);
                                $('#selectEmployee').val(selectedEmployee).trigger('change');
                            }
                        }

                        $('#selectEmployee').select2({
                            templateResult: formatUser,
                            templateSelection: formatUser
                        });
                    }
                });
            }
            else
            {
                $('.user-select-container').hide();
            }
        }

        $(document).ready(function() {
            if($('#roleSelect').val() != "") {
                fetchUsers(true);
            }
        });

        $('#roleSelect, #branchSelect').on('change', function() {
            fetchUsers(false);
        });

        function handleRejectToApprove(userId, targetDate) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This will approve all rejected work for this user on " + targetDate + ".",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Approve All!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: 'backendFilesFolders/workStatusBackend',
                        type: 'POST',
                        data: {
                            role: 'rejectToApprove',
                            userId: userId,
                            date: targetDate
                        },
                        success: function(response) {
                            if (response.trim() === '1') {
                                Swal.fire(
                                    'Approved!',
                                    'The rejected work has been successfully approved.',
                                    'success'
                                ).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire(
                                    'Error!',
                                    'Could not approve the work. ' + response,
                                    'error'
                                );
                            }
                        },
                        error: function() { Swal.fire('Error!', 'An unexpected error occurred.', 'error'); }
                    });
                }
            });
        }
    </script>
    <!-- CSV -->
    <!-- <script>
        document.getElementById('btnCsv').addEventListener('click', function () {
        const tableEl = document.getElementById('attendanceReportTable');
        if (!tableEl) return;

        // ===== Grab the title core (without the bold month-year) =====
        const headingEl = document.querySelector('.card-header .card-title');
        let titleCore = 'Attendance Report';
        if (headingEl)
        {
            const firstTextNode = Array.from(headingEl.childNodes)
            .find(n => n.nodeType === Node.TEXT_NODE && n.textContent.trim().length);
            titleCore = (firstTextNode ? firstTextNode.textContent : headingEl.textContent).trim();
        }

        // ===== Extract Month, Year (mirror the PDF logic) =====
        let monthYear = '';
        // 1) Inside the title (b/strong/span.text-info)
        const myInTitle = headingEl && headingEl.querySelector('b, strong, .text-info, span.text-info');
        if (myInTitle) monthYear = myInTitle.textContent.trim();

        // 2) Else any obvious month-year badge in header
        if (!monthYear)
        {
            const elsewhere = document.querySelector('.card-header .text-info, .month-year, .report-month-year');
            if (elsewhere) monthYear = elsewhere.textContent.trim();
        }

        // 3) Else data-* attributes on the table
        if (!monthYear)
        {
            const m = tableEl.getAttribute('data-month');  // "09" or "9"
            const y = tableEl.getAttribute('data-year');   // "2025"
            if (m && y)
            {
                const monthNames = [,'January','February','March','April','May','June','July','August','September','October','November','December'];
                const mm = parseInt(m, 10);
                if (monthNames[mm]) monthYear = `${monthNames[mm]}, ${y}`;
            }
        }

        // 4) Else hidden inputs/selects on page
        if (!monthYear)
        {
            const mEl = document.querySelector('#selectMonth, [name="selectMonth"]');
            const yEl = document.querySelector('#selectYear, [name="selectYear"]');
            const mv = mEl && (mEl.value || mEl.textContent);
            const yv = yEl && (yEl.value || yEl.textContent);
            if (mv && yv)
            {
                const monthNames = [,'January','February','March','April','May','June','July','August','September','October','November','December'];
                const mm = parseInt(mv, 10);
                if (!isNaN(mm) && monthNames[mm]) monthYear = `${monthNames[mm]}, ${yv}`;
            }
        }

        // 5) Final fallback: current month-year
        if (!monthYear)
        {
            const d = new Date();
            monthYear = d.toLocaleString('en-US', { month: 'long', year: 'numeric' }); // e.g., "October, 2025"
        }

        // ===== Build SAFE filename: "Attendance Report - September, 2025.csv" =====
        let fileName = `${titleCore}${monthYear ? ' - ' + monthYear : ''}`;
        fileName = fileName.replace(/[\\\/:*?"<>|]/g, '').trim() + '.csv';

        // ===== CSV export (unchanged) =====
        const hasDT = window.jQuery && jQuery.fn && jQuery.fn.dataTable && jQuery.fn.dataTable.isDataTable(tableEl);
        const textify = el => el.textContent.replace(/\s+/g, ' ').trim();
        const rows = [];

        if (hasDT)
        {
            const api = jQuery(tableEl).DataTable();

            // Header
            const header = api.columns().header().toArray().map(th => th.textContent.trim());
            rows.push(header);

            // All rows (respect current search/filter)
            api.rows({ search: 'applied' }).every(function () {
                const node = this.node();
                const tds = node ? Array.from(jQuery(node).find('td')) : [];
                if (tds.length)
                {
                    rows.push(tds.map(td => textify(td)));
                }
                else
                {
                    // Fallback: if DataTables returns raw data array
                    const data = this.data();
                    rows.push((Array.isArray(data) ? data : [String(data)]).map(v =>
                    String(v).replace(/<[^>]*>/g, '').replace(/\s+/g, ' ').trim()
                    ));
                }
            });
        }
        else
        {
            // Plain table export
            const trs = tableEl.querySelectorAll('thead tr, tbody tr');
            trs.forEach(tr => rows.push(Array.from(tr.children).map(textify)));
        }

        // to CSV
        const csvLine = arr => arr.map(v => {
            v = String(v ?? '');
            const needsQuote = /[",\n]/.test(v);
            v = v.replace(/"/g, '""');
            return needsQuote ? `"${v}"` : v;
        }).join(',');

        const csv = rows.map(csvLine).join('\r\n');

        // Download (with BOM for Excel)
        const blob = new Blob(["\uFEFF" + csv], { type: 'text/csv;charset=utf-8;' });
        if (navigator.msSaveBlob)
        {
            navigator.msSaveBlob(blob, fileName);
        }
        else
        {
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = fileName;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        }
        });
    </script> -->
    <!-- PDF -->
    <!-- <script>
        document.getElementById('btnPdf').addEventListener('click', function () {
        const { jsPDF } = window.jspdf;

        const tableEl = document.getElementById('attendanceReportTable');
        if (!tableEl) return;

        /* =========================
            TITLE / MONTH-YEAR / FILENAME
            ========================= */
        const headingEl = document.querySelector('.card-header .card-title');

        // Title core (text before any <b>/<span> inside the title)
        let titleCore = 'Attendance Report';
        if (headingEl)
        {
            const firstTextNode = Array.from(headingEl.childNodes)
            .find(n => n.nodeType === Node.TEXT_NODE && n.textContent.trim().length);
            titleCore = (firstTextNode ? firstTextNode.textContent : headingEl.textContent).trim();
        }

        // Month-Year extraction (robust)
        let monthYear = '';
        // 1) Inside title (b/strong/.text-info)
        const myInTitle = headingEl && headingEl.querySelector('b, strong, .text-info, span.text-info');
        if (myInTitle) monthYear = myInTitle.textContent.trim();

        // 2) Else visible month badge elsewhere in header
        if (!monthYear)
        {
            const elsewhere = document.querySelector('.card-header .text-info, .month-year, .report-month-year');
            if (elsewhere) monthYear = elsewhere.textContent.trim();
        }

        // 3) Else data-* attributes on the table
        if (!monthYear)
        {
            const m = tableEl.getAttribute('data-month'); // "09" or "9"
            const y = tableEl.getAttribute('data-year');  // "2025"
            if (m && y)
            {
                const monthNames = [,'January','February','March','April','May','June','July','August','September','October','November','December'];
                const mm = parseInt(m, 10);
                if (monthNames[mm]) monthYear = `${monthNames[mm]}, ${y}`;
            }
        }

        // 4) Else hidden inputs/selects
        if (!monthYear) {
            const mEl = document.querySelector('#selectMonth, [name="selectMonth"]');
            const yEl = document.querySelector('#selectYear, [name="selectYear"]');
            const mv = mEl && (mEl.value || mEl.textContent);
            const yv = yEl && (yEl.value || yEl.textContent);
            if (mv && yv)
            {
                const monthNames = [,'January','February','March','April','May','June','July','August','September','October','November','December'];
                const mm = parseInt(mv, 10);
                if (!isNaN(mm) && monthNames[mm]) monthYear = `${monthNames[mm]}, ${yv}`;
            }
        }

        // 5) Final fallback: current month-year
        if (!monthYear)
        {
            const d = new Date();
            monthYear = d.toLocaleString('en-US', { month: 'long', year: 'numeric' }); // e.g., "October, 2025"
        }

        // Build safe filename: "Attendance Report - September, 2025.pdf"
        let fileName = `${titleCore}${monthYear ? ' - ' + monthYear : ''}`;
        fileName = fileName.replace(/[\\\/:*?"<>|]/g, '').trim() + '.pdf';

        /* =========================
            PDF SETUP
            ========================= */
        const doc = new jsPDF({ orientation: 'portrait', unit: 'pt', format: 'a4' });
        const pageW = doc.internal.pageSize.getWidth();
        const pageH = doc.internal.pageSize.getHeight();
        const marginX = 30;
        const topGap = 26;

        // Banner
        doc.setFillColor(146, 208, 80);
        doc.rect(marginX, topGap, pageW - marginX * 2, 36, 'F');
        doc.setFont('helvetica', 'bold');
        doc.setFontSize(13);
        doc.setTextColor(0, 0, 0);
        const bannerText = (titleCore || 'Attendance Report').toUpperCase();
        doc.text(bannerText, pageW / 2, topGap + 23, { align: 'center', baseline: 'middle' });

        /* =========================
            TABLE → PDF (ONLY FIRST 3 + LAST COLUMN, ALL DT PAGES)
            ========================= */
        const hasDT = window.jQuery && jQuery.fn && jQuery.fn.dataTable && jQuery.fn.dataTable.isDataTable(tableEl);
        const sanitize = v => String(v ?? '').replace(/<[^>]*>/g, '').replace(/\s+/g, ' ').trim();

        if (hasDT)
        {
            const api = jQuery(tableEl).DataTable();

            // All headers from DT
            const allHeaders = api.columns().header().toArray().map(th => th.textContent.trim());
            const colCount = allHeaders.length;

            // Subset: first 3 and last (deduped & in-range)
            const subset = [0, 1, 2, colCount - 1].filter((i, idx, arr) =>
            i >= 0 && i < colCount && arr.indexOf(i) === idx
            );

            // Head
            const headers = subset.map(i => allHeaders[i]);
            const head = [headers];

            // Body from ALL filtered rows (ignoring paging)
            const body = [];
            api.rows({ search: 'applied' }).every(function (rowIdx) {
            const rowArr = subset.map(colIdx => sanitize(api.cell(rowIdx, colIdx).data()));
            body.push(rowArr);
            });

            // Column alignment (heuristic by header name)
            const upper = headers.map(h => h.toUpperCase());
            const leftNames = new Set(['EMPLOYEE NAME', 'EMPLOYEE ID', 'BRANCH NAME']);
            const colStyles = {};
            for (let i = 0; i < headers.length; i++) {
            colStyles[i] = leftNames.has(upper[i]) ? { halign: 'left' } : { halign: 'right' };
            }

            doc.autoTable({
            head,
            body,
            startY: topGap + 52,
            margin: { left: marginX, right: marginX },
            theme: 'grid',
            styles: { font: 'helvetica', fontSize: 9, cellPadding: 5, lineColor: [180,180,180], lineWidth: 0.4 },
            headStyles: { fillColor: [255,230,128], textColor: [0,0,0], fontStyle: 'bold', halign: 'center' },
            columnStyles: colStyles,
            didDrawPage: function () {
                doc.setFontSize(8);
                doc.setTextColor(80);
                doc.text('Page ' + doc.internal.getNumberOfPages(), pageW - marginX, pageH - 12, { align: 'right' });
            }
            });

        }
        else
        {
            // Plain HTML table
            const ths = Array.from(tableEl.querySelectorAll('thead th'));
            const colCount = ths.length;

            // Subset: first 3 and last (deduped & in-range)
            const subset = [0, 1, 2, colCount - 1].filter((i, idx, arr) =>
            i >= 0 && i < colCount && arr.indexOf(i) === idx
            );

            // Head
            const headers = subset.map(i => ths[i].textContent.trim());
            const head = [headers];

            // Body
            const trs = Array.from(tableEl.querySelectorAll('tbody tr'));
            const body = trs.map(tr => {
            const tds = Array.from(tr.children);
            return subset.map(i => sanitize(tds[i] ? tds[i].innerHTML : ''));
            });

            // Column alignment (heuristic by header name)
            const upper = headers.map(h => h.toUpperCase());
            const leftNames = new Set(['EMPLOYEE NAME', 'EMPLOYEE ID', 'BRANCH NAME']);
            const colStyles = {};
            for (let i = 0; i < headers.length; i++) {
            colStyles[i] = leftNames.has(upper[i]) ? { halign: 'left' } : { halign: 'right' };
            }

            doc.autoTable({
            head,
            body,
            startY: topGap + 52,
            margin: { left: marginX, right: marginX },
            theme: 'grid',
            styles: { font: 'helvetica', fontSize: 9, cellPadding: 5, lineColor: [180,180,180], lineWidth: 0.4 },
            headStyles: { fillColor: [255,230,128], textColor: [0,0,0], fontStyle: 'bold', halign: 'center' },
            columnStyles: colStyles,
            didDrawPage: function () {
                doc.setFontSize(8);
                doc.setTextColor(80);
                doc.text('Page ' + doc.internal.getNumberOfPages(), pageW - marginX, pageH - 12, { align: 'right' });
            }
            });
        }

        doc.save(fileName);
        });
    </script> -->
</body>
</html>
<?php
    }
?>