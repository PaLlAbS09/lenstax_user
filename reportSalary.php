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
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Salary Reprot</h4>
									</div> 
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="reportSalary" method="POST" enctype="multipart/form-data">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Month</span> 
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="selectMonth" name="selectMonth" class="form-control">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Month</option>
																			<option value="01">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;January</option>
																			<option value="02">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;February</option>
																			<option value="03">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;March</option>
																			<option value="04">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;April</option>
																			<option value="05">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;May</option>
																			<option value="06">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;June</option>
																			<option value="07">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;July</option>
																			<option value="08">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;August</option>
																			<option value="09">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;September</option>
																			<option value="10">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;October</option>
																			<option value="11">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;November</option>
																			<option value="12">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;December</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-map"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Year</span> 
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="selectYear" name="selectYear" class="form-control">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Year</option>
																		    <option value="2023">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;2023</option>
																		    <option value="2024">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;2024</option>
																		    <option value="2025">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;2025</option>
																		    <option value="2026">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;2026</option>
																		    <option value="2027">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;2027</option>
																		    <option value="2028">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;2028</option>
																		    <option value="2029">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;2029</option>
																		    <option value="2030">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;2030</option>
																		    <option value="2031">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;2031</option>
																		    <option value="2032">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;2032</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-map"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="divider">
			                                            <div class="divider-text">OR</div>
			                                        </div>
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>From Date</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="date" class="form-control" name="fromDate" value="<?php echo $_POST['fromDate'] ?>">
																		<div class="form-control-position">
																			<i class="feather icon-calender"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>To Date</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="date" class="form-control" name="toDate" value="<?php echo $_POST['toDate'] ?>">
																		<div class="form-control-position">
																			<i class="feather icon-calender"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-8 offset-md-4">
															<button type="submit" class="btn btn-primary mr-1 mb-1">Submit</button>  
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
					if(isset($_POST['selectMonth']) && $_POST['selectMonth']!="" && isset($_POST['selectYear']) && $_POST['selectYear']!="")
					{
				?>
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12"> 
								<div class="card">
									<div class="card-header">
										<?php
											$month_name_heading = date("F", mktime(0, 0, 0, $_POST['selectMonth'], 10));
										?>
										<h4 class="card-title">Salary Report For <b class="text-info"><?php echo $month_name_heading;?></b> Month</h4> 
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped dataex-html5-selectors">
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
															<th>Payslip</th>
															<th>Upload By</th>
															<th>Upload Date</th>
														</tr>
													</thead>
													<tbody>
													<?php
													if($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='7') 
                    								{
														$selectSalaryDetails = mysqli_query($conn,"select * from ems_salary_details where salary_month = '".$_POST['selectMonth']."' and salary_year = '".$_POST['selectYear']."' order by user_id desc");   
													}
													else
													{
														$selectSalaryDetails = mysqli_query($conn,"select * from ems_salary_details where salary_month = '".$_POST['selectMonth']."' and salary_year = '".$_POST['selectYear']."' and user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'"); 
													}
														while($rowSalaryDetails = mysqli_fetch_assoc($selectSalaryDetails))
														{
															$month_name = date("F", mktime(0, 0, 0, $rowSalaryDetails['salary_month'], 10));

															$selectEmployee = mysqli_query($conn,"select * from user_table where user_id='".$rowSalaryDetails['user_id']."'");
															$rowEmployee = mysqli_fetch_array($selectEmployee);
															$employeeFullName = $rowEmployee["first_name"]." ".$rowEmployee["middle_name"]." ".$rowEmployee["last_name"];

															$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$rowSalaryDetails['upload_by']."'");
															$rowUser = mysqli_fetch_array($selectUser); 
															$userFullName = $rowUser["first_name"]." ".$rowUser["middle_name"]." ".$rowUser["last_name"];
													?>
														<tr>
															<td><?php echo $rowSalaryDetails['process_id']; ?>
															<td><a href="reportSalaryEmployeeWise?value=<?php echo $function->dataEncryption($rowSalaryDetails['user_id']);?>" target="_blank"> <?php echo $employeeFullName; ?></a></td>
															<td><?php echo $month_name; ?></td>
															<td><?php echo $rowSalaryDetails['salary_year']; ?></td>
															<td><?php echo $rowSalaryDetails['basic_salary']; ?></td>
															<td><?php echo $rowSalaryDetails['total_incentive']; ?></td> 
															<td><?php echo $rowSalaryDetails['gross_salary']; ?></td> 
															<td><?php echo $rowSalaryDetails['extra_allowance']; ?></td> 
															<td><?php echo $rowSalaryDetails['net_salary']; ?></td>
															<td><a href="paySlipMonthWise?value=<?php echo $function->dataEncryption($rowSalaryDetails['process_id']); ?>" target="_blank"><button type="button" class="btn btn-outline-success round mr-1 btn-sm">Payslip</button></a></td>
															<td><?php echo $userFullName; ?></td> 
															<td><?php echo $rowSalaryDetails['upload_date_time']; ?></td> 
														</tr>
													<?php 
														}
													?>
													</tbody> 
													<tfoot>
														<?php
															if($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='7')
															{
																$selectSum = mysqli_query($conn,"select sum(net_salary) as total_net_salary from ems_salary_details where salary_month = '".$_POST['selectMonth']."' and salary_year = '".$_POST['selectYear']."'");
															}
															else
															{
																$selectSum = mysqli_query($conn,"select sum(net_salary) as total_net_salary from ems_salary_details where salary_month = '".$_POST['selectMonth']."' and salary_year = '".$_POST['selectYear']."' and user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
															}
															$rowSum = mysqli_fetch_array($selectSum);
														?>
														<tr>
															<th colspan="8" style="text-align:right;">Total:</th>
															<th><?php echo number_format($rowSum['total_net_salary'],2);?></th>
															<th colspan="3"></th>
														</tr>
													</tfoot>
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
				<?php
					}
					else if(isset($_POST['fromDate']) && $_POST['fromDate']!="" && isset($_POST['toDate']) && $_POST['toDate']!="")
					{
				?>
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12"> 
								<div class="card">
									<div class="card-header">
										<?php
											$month_name_heading = date("F", mktime(0, 0, 0, $_POST['selectMonth'], 10));
										?>
										<h4 class="card-title">Salary Report For <b class="text-info"><?php echo $month_name_heading;?></b> Month</h4> 
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped dataex-html5-selectors">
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
															<th>Payslip</th>
															<th>Upload By</th>
															<th>Upload Date</th>
														</tr>
													</thead>
													<tbody>
													<?php

													$fromDate = $_POST['fromDate']." 00:00:00";
                                                    $toDate = $_POST['toDate']." 23:59:59";

													if($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='7') 
                    								{
														$selectSalaryDetails = mysqli_query($conn,"select * from ems_salary_details where upload_date_time between '".$fromDate."' and '".$toDate."' order by user_id desc");   
													}
													else
													{
														$selectSalaryDetails = mysqli_query($conn,"select * from ems_salary_details where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."' and upload_date_time between '".$fromDate."' and '".$toDate."'"); 
													}
														while($rowSalaryDetails = mysqli_fetch_assoc($selectSalaryDetails))
														{
															$month_name = date("F", mktime(0, 0, 0, $rowSalaryDetails['salary_month'], 10));

															$selectEmployee = mysqli_query($conn,"select * from user_table where user_id='".$rowSalaryDetails['user_id']."'");
															$rowEmployee = mysqli_fetch_array($selectEmployee);
															$employeeFullName = $rowEmployee["first_name"]." ".$rowEmployee["middle_name"]." ".$rowEmployee["last_name"];

															$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$rowSalaryDetails['upload_by']."'");
															$rowUser = mysqli_fetch_array($selectUser); 
															$userFullName = $rowUser["first_name"]." ".$rowUser["middle_name"]." ".$rowUser["last_name"];
													?>
														<tr>
															<td><?php echo $rowSalaryDetails['process_id']; ?>
															<td><a href="reportSalaryEmployeeWise?value=<?php echo $function->dataEncryption($rowSalaryDetails['user_id']);?>" target="_blank"> <?php echo $employeeFullName; ?></a></td>
															<td><?php echo $month_name; ?></td>
															<td><?php echo $rowSalaryDetails['salary_year']; ?></td>
															<td><?php echo $rowSalaryDetails['basic_salary']; ?></td>
															<td><?php echo $rowSalaryDetails['total_incentive']; ?></td> 
															<td><?php echo $rowSalaryDetails['gross_salary']; ?></td> 
															<td><?php echo $rowSalaryDetails['extra_allowance']; ?></td> 
															<td><?php echo $rowSalaryDetails['net_salary']; ?></td>
															<td><a href="paySlipMonthWise?value=<?php echo $function->dataEncryption($rowSalaryDetails['process_id']); ?>" target="_blank"><button type="button" class="btn btn-outline-success round mr-1 btn-sm">Payslip</button></a></td>
															<td><?php echo $userFullName; ?></td> 
															<td><?php echo $rowSalaryDetails['upload_date_time']; ?></td> 
														</tr>
													<?php 
														}
													?>
													</tbody> 
													<tfoot>
														<?php
															if($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='7')
															{
																$selectSum = mysqli_query($conn,"select sum(net_salary) as total_net_salary from ems_salary_details where upload_date_time between '".$fromDate."' and '".$toDate."'");
															}
															else
															{
																$selectSum = mysqli_query($conn,"select sum(net_salary) as total_net_salary from ems_salary_details where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."' and upload_date_time between '".$fromDate."' and '".$toDate."'");
															}
															$rowSum = mysqli_fetch_array($selectSum);
														?>
														<tr>
															<th colspan="8" style="text-align:right;">Total:</th>
															<th><?php echo number_format($rowSum['total_net_salary'],2);?></th>
															<th colspan="3"></th>
														</tr>
													</tfoot>
												</table>
											</div>
										</div>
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
	</body>
</html>
<?php
	}
?>