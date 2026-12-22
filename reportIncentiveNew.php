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
		$subPageName = "Incentive Report";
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
										<h4 class="card-title">Incentive Report</h4>
									</div> 
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="reportIncentiveNew" method="POST" enctype="multipart/form-data">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Employee</span> 
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																	<?php
																		if($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='7')  
																		{
																	?>
																			<select id="selectEmployee" name="selectEmployee" class="form-control">
																				<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Employee</option>
																				<?php
																					$userDetails = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029','1000063') order by first_name asc");
																					while($rowUserDetails = mysqli_fetch_array($userDetails))
																					{
																				?>
																				<option value="<?php echo $rowUserDetails['user_id']?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowUserDetails['first_name']." ".$rowUserDetails['middle_name']." ".$rowUserDetails['last_name']?></option>
																				<?php
																					}
																				?>
																			</select>
																	<?php
																		}
																		else
																		{
																	?>
																			<select id="selectEmployee" name="selectEmployee" class="form-control">
																				<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Employee</option>
																				<?php
																					$userDetails = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
																					while($rowUserDetails = mysqli_fetch_array($userDetails))
																					{
																				?>
																				<option value="<?php echo $rowUserDetails['user_id']?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowUserDetails['first_name']." ".$rowUserDetails['middle_name']." ".$rowUserDetails['last_name']?></option>
																				<?php
																					}
																				?>
																			</select>
																	<?php
																		}
																	?>
																		<div class="form-control-position">
																			<i class="feather icon-map"></i>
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
					if(isset($_POST['selectEmployee']) && $_POST['selectEmployee']!="")    
					{
				?>
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12"> 
								<div class="card">
									<div class="card-header">
										<?php
											$userId = $_POST['selectEmployee'];
											$employeeDetails = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$userId."'");
											$rowEmployeeDetails = mysqli_fetch_array($employeeDetails);
											$employeeName = $rowEmployeeDetails['first_name']." ".$rowEmployeeDetails['middle_name']." ".$rowEmployeeDetails['last_name'];
										?>
										<h4 class="card-title">Incentive Report of <b class="text-info"><?php echo $employeeName;?></b></h4> 
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped dataex-html5-selectors">
													<thead>
														<tr>
															<th>Employee ID</th>
															<th>Employee Name</th>
															<th>Invoice ID</th>
															<th>Invoice From</th>
															<th>Invoice Amount</th>
															<th>Professional Fees</th>
															<th>Incentive Amount</th>
															<th>Admin Approve</th>
															<th>Incentive Taken Status</th>
															<th>Incentive Taken Date</th> 
														</tr>
													</thead>
													<tbody>
													<?php
													$userId = $_POST['selectEmployee'];
													$totalIncentive = 0;
													$totalProfessional = 0;
													if($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='7') 
													{
														// $selectOrg = mysqli_query($conn,"select * from organization_master where dedicated_manager='".$userId."' and based_on_lead='New'");
														$selectOrg = mysqli_query($conn,"select * from organization_master where dedicated_manager='".$userId."' and based_on_lead='New' and create_on between '2023-12-04 00:00:00' and '2023-12-26 23:59:59'");
														// $selectOrg = mysqli_query($conn,"select * from organization_master where dedicated_manager='".$userId."' and based_on_lead='Lenstax'");
													}
													while($rowOrg = mysqli_fetch_array($selectOrg))
													{
														$selectIncentiveDetails = mysqli_query($conn,"select * from user_incentive_table where user_id = '".$userId."' and organization_id='".$rowOrg['organization_id']."' and admin_approve='1' and incentive_taken='1' and incentive_taken_date between '2023-12-26 00:00:00' and '2023-12-26 23:59:59'"); 
														// $selectIncentiveDetails = mysqli_query($conn,"select * from user_incentive_table where user_id = '".$userId."' and invoice_from='Agent Portal' and admin_approve='1' and incentive_taken='0'"); 
														while($rowIncentiveDetails = mysqli_fetch_assoc($selectIncentiveDetails))
														{
															$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$rowIncentiveDetails['user_id']."'");
															$rowUser = mysqli_fetch_array($selectUser); 
															$userFullName = $rowUser["first_name"]." ".$rowUser["middle_name"]." ".$rowUser["last_name"];

															$totalIncentive = $totalIncentive+$rowIncentiveDetails['incentive_amount'];
															$totalProfessional = $totalProfessional+$rowIncentiveDetails['professional_fees'];
													?>
														<tr>
															<td><?php echo $rowIncentiveDetails['user_id']; ?></td>
															<td><?php echo $userFullName; ?></td>
															<td>
															<?php
																if($rowIncentiveDetails['invoice_from']!='Agent Portal')
																{
															?>
																	<a href="taxInvoice?value=<?php echo $function->dataEncryption($rowIncentiveDetails['invoice_id']); ?>" target="_blank"><?php echo $rowIncentiveDetails['invoice_id']; ?></a>
															<?php
																}
																else
																{
															?>
																	<a href="https://agentcrm.lenstax.com/taxInvoice?value=<?php echo $function->dataEncryption($rowIncentiveDetails['invoice_id']); ?>" target="_blank"><?php echo $rowIncentiveDetails['invoice_id']; ?></a>
															<?php
																}
															?>
																</td>
															<td><?php echo $rowIncentiveDetails['invoice_from']; ?></td>
															<td><?php echo $rowIncentiveDetails['invoice_amount']; ?></td>
															<td><?php echo $rowIncentiveDetails['professional_fees']; ?></td>
															<td><?php echo $rowIncentiveDetails['incentive_amount']; ?></td> 
															<td>
																<?php
															 		if($rowIncentiveDetails['admin_approve']==1)
															 		{
															 			echo "Approved";
															 		}
															 		else
															 		{
															 			echo "Not Approved";
															 		}
															 	?>
														 	</td> 
															<td>
																<?php
															 		if($rowIncentiveDetails['incentive_taken']==1)
															 		{
															 			echo "Taken";
															 		}
															 		else
															 		{
															 			echo "Not Taken";
															 		}
															 	?>
														 	</td> 
															<td><?php echo $rowIncentiveDetails['incentive_taken_date']; ?></td> 
														</tr>
													<?php 
															}
														}
													?>
													</tbody> 
													<tfoot>
														<tr class="table-dark">
															<td></td>
															<td></td>
															<td></td>
															<td></td>
															<td>Total</td>
															<td><?php echo round(number_format($totalProfessional,2,'.','' ));?></td>
															<td><?php echo round(number_format($totalIncentive,2,'.','' ));?></td>
															<td></td>
															<td></td>
															<td></td>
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