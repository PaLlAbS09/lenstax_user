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
		$subPageName = "WFH Overtime Count";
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
                    <section id="basic-datatable">
						<div class="row">
							<div class="col-12"> 
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">WFH Overtime Count Report</h4> 	
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped zero-configuration dataTable">
													<thead>
														<tr>
															<th>Employee ID</th>
															<th>Employee Name</th>
															<th>Overtime Count (Days)</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
													<?php
                                                        // Select only users with user_roll = 15
                                                        $selectUser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' AND user_roll='15' ORDER BY first_name ASC");
														
														while ($rowUser = mysqli_fetch_array($selectUser)) 
														{
                                                            $userId = $rowUser['user_id'];
														    $userFullName = $rowUser["first_name"]." ".$rowUser["middle_name"]." ".$rowUser["last_name"];

															// Calculate Overtime (10 hours = 1 day -> 36000 seconds)
															$queryTotalOT = mysqli_query($conn, "SELECT SUM(TIME_TO_SEC(rest_over_time)) as seconds FROM master_attendance_punch_details WHERE employee_id = '".$userId."'");
															$rowTotalOT = mysqli_fetch_array($queryTotalOT);
															$totalOTSecs = ($rowTotalOT['seconds']) ? $rowTotalOT['seconds'] : 0;
															$overtimeDaysCalc = floor($totalOTSecs / 36000); 
													?>
														    <tr>
														        <td><?php echo $userId; ?></td>
														        <td><?php echo ucwords(strtolower(trim($userFullName))); ?></td>
                                                                <td><b class="text-success"><?php echo $overtimeDaysCalc; ?> Day(s)</b></td>
                                                                <td>
                                                                    <?php if($overtimeDaysCalc > 0) { ?>
                                                                        <button type="button" class="btn btn-sm btn-primary" onclick="generateOvertimeSalary('<?php echo $userId; ?>', '<?php echo $overtimeDaysCalc; ?>')">Generate</button>
                                                                    <?php } else { echo "-"; } ?>
                                                                </td>
														    </tr>
													<?php
														}
													?>
													</tbody> 
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
				</div>
			</div>
		</div>
		<div class="sidenav-overlay"></div>
		<div class="drag-target"></div>
		<?php include 'base/footer.php'; ?>
		<script src="app-assets/vendors/js/vendors.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
        <script>
            $(document).ready(function() {
                $('.dataTable').DataTable();
            });

            function generateOvertimeSalary(userId, overtimeDays) {
                if(confirm("Are you sure you want to generate overtime salary for this user?")) {
                    $.ajax({
                        url: 'backendFilesFolders/manageSalaryOverTimeBackend',
                        type: 'POST',
                        data: {
                            userId: userId,
                            overtimeDays: overtimeDays
                        },
                        success: function(response) {
                            alert(response);
                            location.reload();
                        }
                    });
                }
            }
        </script>
	</body>
</html>
<?php
	}
?>