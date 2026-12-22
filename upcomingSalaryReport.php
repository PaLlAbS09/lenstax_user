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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css" />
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
										<?php 
											$previousMonthLastDate = date('t', strtotime(date('Y-m-d')."-1 month"));      
											$previousMonth = date('m', strtotime(date('Y-m-d')."-1 month"));
											$previousMonthLetter = date('F', strtotime(date('Y-m-d')."-1 month"));

											$presentMonthLastDate = date('t', strtotime(date('Y-m-d')."-0 month")); 
											$presentMonth = date('m', strtotime(date('Y-m-d')."-0 month"));
											$presentMonthLetter = date('F', strtotime(date('Y-m-d')."-0 month"));

											$nextMonthLastDate = date('t', strtotime(date('Y-m-d')."+1 month")); 
											$nextMonth = date('m', strtotime(date('Y-m-d')."+1 month"));
											$nextMonthLetter = date('F', strtotime(date('Y-m-d')."+1 month"));

											$previousYear = date('Y', strtotime(date('Y-m-d')."-1 month")); 
											$previousMonthLastDate = date('t', strtotime(date('Y-m-d')."-1 month"));

											$firstDate = $previousYear."-".$previousMonth."-01 00:00:00";
											$lastDate = $previousYear."-".$previousMonth."-".$previousMonthLastDate." 23:59:59";
											
											$selectSalaryDetails = mysqli_query($conn, "select * from ems_salary_details where salary_month='".$presentMonth."' and salary_year='".$previousYear."'");
											if(mysqli_num_rows($selectSalaryDetails)==0)
											{
												$rowSalaryDetails = mysqli_fetch_array($selectSalaryDetails); 
										?> 
										<h4 class="card-title">Upcoming Salary Report For <b class="text-info"><?php echo $presentMonthLetter;?></b> Month</h4> 
										<?php
											}
											else
											{
										?>
										<h4 class="card-title">Upcoming Salary Report For <b class="text-info"><?php echo $nextMonthLetter;?></b> Month</h4> 
										<?php
											}
										?>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped dataex-html5-selectors">  
													<thead>
														<tr>
															<th>Employee ID</th> 
	                                                        <th>Employee Name</th>
	                                                        <th>Basic Salary</th>
	                                                        <th>Incentive</th>
	                                                        <th>Gross Salary</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$selectEmployee = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029','1000063') order by user_id asc");  
														while($rowEmployee = mysqli_fetch_array($selectEmployee))
														{
															$full_name = $rowEmployee['first_name']." ".$rowEmployee['middle_name']." ".$rowEmployee['last_name'];
															$selectIncentive = mysqli_query($conn,"select sum(incentive_amount) as incentive from user_incentive_table where user_id='".$rowEmployee['user_id']."' and incentive_taken='0' and admin_approve='1'");
															$rowIncentive = mysqli_fetch_array($selectIncentive);
															if($rowIncentive['incentive']=="")
															{
																$total_incentive = "0.00";
															}
															else
															{
																$total_incentive = $rowIncentive['incentive']; 
															}

															$gross_salary = round($rowEmployee['basic_amount']+$total_incentive);
													?>
														<tr>
															<th>
	                                                        	<?php echo $rowEmployee['user_id'];?>
	                                                        	<input type="hidden" id="valueId<?php echo $counter;?>" value="<?php echo $rowEmployee['user_id'];?>">
                                                        	</th>
	                                                        <th><?php echo $full_name;?></th>
	                                                        <th><?php if($rowEmployee['basic_amount']==Null){echo "0.00";} else{echo $rowEmployee['basic_amount'];}?></th>
	                                                        <th><?php echo round(number_format($total_incentive,2,'.',''));?></th>
	                                                        <th><?php echo number_format($gross_salary,2,'.','' );?></th>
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