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
		$subPageName = "Salary Report";
		
		$employeeId = $function->dataDecryption($_GET['value']);
	    $selectEmployee = mysqli_query($conn,"select * from user_table where user_id='".$employeeId."'");
        $rowEmployee = mysqli_fetch_array($selectEmployee);
        $employeeFullName = $rowEmployee["first_name"]." ".$rowEmployee["middle_name"]." ".$rowEmployee["last_name"];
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
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12"> 
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Salary Report of <b class="text-info"><?php echo $employeeFullName;?></b></h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped table-Darkmode dataex-html5-selectors">  
													<thead>
														<tr>
															<th>Salary ID</th>
															<th>Employee Name</th>
															<th>Month</th>
															<th>Year</th>
															<th>Basic Salary</th>
															<th>Total Incentive</th> 
															<th>Gross Salary</th>
															<th>Extra Allowance</th>
															<th>Net Salary</th>
															<th>Upload By</th>
															<th>Upload Date</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$totalBasic = 0;
														$totalIncentive = 0;
														$totalGrossSalary = 0;
														$totalAllowance = 0;
														$totalNetSalary = 0;

        												$selectSalaryDetails = mysqli_query($conn,"select * from ems_salary_details where user_id='".$employeeId."'"); 
														while($rowSalaryDetails = mysqli_fetch_assoc($selectSalaryDetails))
														{
															$month_name = date("F", mktime(0, 0, 0, $rowSalaryDetails['salary_month'], 10));

														    $selectUser = mysqli_query($conn,"select * from user_table where user_id='".$rowSalaryDetails['upload_by']."'");
															$rowUser = mysqli_fetch_array($selectUser); 
															$userFullName = $rowUser["first_name"]." ".$rowUser["middle_name"]." ".$rowUser["last_name"];

															$totalBasic += $rowSalaryDetails['basic_salary'];
															$totalIncentive += $rowSalaryDetails['total_incentive'];
															$totalGrossSalary += $rowSalaryDetails['gross_salary'];
															$totalAllowance += $rowSalaryDetails['extra_allowance'];
															$totalNetSalary += $rowSalaryDetails['net_salary'];
													?>
														<tr>
															<td><?php echo $rowSalaryDetails['process_id']; ?>
															<td><?php echo $employeeFullName; ?></a></td>
															<td><?php echo $month_name; ?></td>
															<td><?php echo $rowSalaryDetails['salary_year']; ?></td>
															<td><?php echo $rowSalaryDetails['basic_salary']; ?></td>
															<td><?php echo $rowSalaryDetails['total_incentive']; ?></td> 
															<td><?php echo $rowSalaryDetails['gross_salary']; ?></td> 
															<td><?php echo $rowSalaryDetails['extra_allowance']; ?></td> 
															<td><?php echo $rowSalaryDetails['net_salary']; ?></td> 
															<td><?php echo $userFullName; ?></td> 
															<td><?php echo $rowSalaryDetails['upload_date_time']; ?></td> 
														</tr>
													<?php
														}
													?>
													</tbody> 
													<thead>
														<tr class="table-info">
															<td colspan="4" class="text-center">Total</td>
															<td><?php echo number_format($totalBasic ,2);?></td>
															<td><?php echo number_format($totalIncentive ,2);?></td>
															<td><?php echo number_format($totalGrossSalary ,2);?></td>
															<td><?php echo number_format($totalAllowance ,2);?></td>
															<td><?php echo number_format($totalNetSalary ,2);?></td>
															<td colspan="2"></td>
														</tr>
													</thead>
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
	</body>
</html>
<?php
	}
?>