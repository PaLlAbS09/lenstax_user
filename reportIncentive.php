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
		  .card .card-header{
			padding: 1.5rem;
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
											<form class="form form-horizontal" id="formId" action="reportIncentive" method="POST" enctype="multipart/form-data">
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
													<div class="divider">
			                                            <div class="divider-text">OR</div>
			                                        </div>
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Employee</span> 
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">																	
																		<select id="selectEmployee" name="selectEmployee" class="form-control">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Employee</option>
																			<?php
																				if($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='7')  
																				{
																					$userDetails = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029','1000063') order by first_name asc");
																				}
																				else
																				{
																					$userDetails = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
																				}
																				while($rowUserDetails = mysqli_fetch_array($userDetails))
																				{
																			?>
																			<option value="<?php echo $rowUserDetails['user_id']?>" <?php if($_POST['selectEmployee'] == $rowUserDetails['user_id'] || $_SESSION['userDataLenstaxCrm']['user_id'] == $rowUserDetails['user_id']){echo "Selected";}?>>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowUserDetails['first_name']." ".$rowUserDetails['middle_name']." ".$rowUserDetails['last_name']?></option>
																			<?php
																				}
																			?>
																		</select>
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
					if(isset($_POST['selectYear']) && $_POST['selectYear']!="" && isset($_POST['selectMonth']) && $_POST['selectMonth']!="" && isset($_POST['selectEmployee']) && $_POST['selectEmployee']!="")    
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

											$month_name_heading = date("F", mktime(0, 0, 0, $_POST['selectMonth'], 10));
										?>
										<h4 class="card-title">Incentive Report of <b class="text-info"><?php echo $employeeName;?></b> for <b class="text-warning"><?php echo $month_name_heading.",".$_POST['selectYear'];?></b></h4> 
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped dataex-html5-selectors">
													<thead>
														<tr>
															<th>Employee ID</th>
															<th>Employee Name</th>
															<th>Organization Name</th>
															<th>Invoice ID</th>
															<th>Invoice From</th>
															<th>Invoice Amount</th>
															<th>Professional Fees</th>
															<th>Professional Fees After Deduct 18% Tax</th>
															<th>Incentive Percent</th>
															<th>Incentive Amount</th>
															<th>Admin Approve</th>
															<th>Incentive Taken Status</th>
															<th>Incentive Taken Date</th> 
															<th>Created Date</th> 
														</tr>
													</thead>
													<tbody>
													<?php
														$userId = $_POST['selectEmployee'];

														$totalDays = cal_days_in_month(CAL_GREGORIAN,$_POST['selectMonth'],$_POST['selectYear']);

	                                                    $fromDate = $_POST['selectYear']."-".$_POST['selectMonth']."-01 00:00:00";
	                                                    $toDate = $_POST['selectYear']."-".$_POST['selectMonth']."-".$totalDays." 23:59:59";

														if($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='7') 
	                    								{
															$selectIncentiveDetails = mysqli_query($conn,"select * from user_incentive_table where user_id = '".$userId."' and admin_approve='1' AND incentive_taken='1' AND incentive_taken_date>='$fromDate' AND incentive_taken_date<='$toDate'");  
														}
														else
														{
															$selectIncentiveDetails = mysqli_query($conn,"select * from user_incentive_table where user_id = '".$_SESSION['userDataLenstaxCrm']['user_id']."' and created_on between '".$fromDate."' and '".$toDate."'"); 
														}
														while($rowIncentiveDetails = mysqli_fetch_assoc($selectIncentiveDetails))
														{
															$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$rowIncentiveDetails['user_id']."'");
															$rowUser = mysqli_fetch_array($selectUser); 
															$userFullName = $rowUser["first_name"]." ".$rowUser["middle_name"]." ".$rowUser["last_name"];

															$selectInvoice = mysqli_query($conn,"select * from invoice_details where invoice_id='".$rowIncentiveDetails['invoice_id']."'");
															$rowInvoice = mysqli_fetch_array($selectInvoice);

															$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$rowInvoice['organization_id']."'");
															$rowOrganization = mysqli_fetch_array($selectOrganization);

															$organizationName = $rowOrganization['organization_name'];

															$professionalfeesAfterDeductTax = $rowIncentiveDetails['professional_fees'] * 100 / 118;
															$professionalfeesAfterDeductTax = floatval(str_replace(",", "", $professionalfeesAfterDeductTax)); // ensure number

															$incentivePercent = ($rowIncentiveDetails['incentive_amount'] * 100) / $professionalfeesAfterDeductTax;
															$incentivePercent = number_format($incentivePercent, 2);
													?>
														<tr>
															<td><a href="reportCollectionForSelectedMonthFromIncentive?selectYear=<?php echo $_POST['selectYear']; ?>&selectMonth=<?php echo $_POST['selectMonth']; ?>&id=<?php echo $function->dataEncryption($rowIncentiveDetails['user_id']); ?>" target="_blank"><?php echo $rowIncentiveDetails['user_id']; ?></a></td>
															<td><a href="reportCollectionForSelectedMonthFromIncentive?selectYear=<?php echo $_POST['selectYear']; ?>&selectMonth=<?php echo $_POST['selectMonth']; ?>&id=<?php echo $function->dataEncryption($rowIncentiveDetails['user_id']); ?>" target="_blank"><?php echo $userFullName; ?></a></td>
															<td><?php echo $organizationName; ?></td>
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
															<td><?php echo number_format(round($professionalfeesAfterDeductTax), 2); ?></td>
															<td><?php echo $incentivePercent; ?></td>
															<td><?php echo $rowIncentiveDetails['incentive_amount']; ?></td> 
															<td>
																<?php
															 		if($rowIncentiveDetails['admin_approve']==1)
															 		{
															 			echo "Approved";
															 		}
															 		else if($rowIncentiveDetails['admin_approve']==2)
															 		{
															 			echo "Rejected";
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
															<td>
																<?php 
																	if(!empty($rowIncentiveDetails['incentive_taken_date']))
																	{
																		echo date('d-m-Y', strtotime($rowIncentiveDetails['incentive_taken_date']));
																	} 
																	else
																	{
																		echo "Not Taken";
																	}
																?>
															</td> 
															<td><?php echo date('d-m-Y', strtotime($rowIncentiveDetails['created_on'])); ?></td> 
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
				<?php 
					}
					else if(isset($_POST['fromDate']) && $_POST['fromDate']!="" && isset($_POST['toDate']) && $_POST['toDate']!="" && isset($_POST['selectEmployee']) && $_POST['selectEmployee']!="")    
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

											$month_name_heading = date("F", mktime(0, 0, 0, $_POST['selectMonth'], 10));
										?>
										<h4 class="card-title">Incentive Report of <b class="text-info"><?php echo $employeeName;?></b> from <b class="text-warning"><?php echo date('d-m-Y', strtotime($_POST['fromDate']));?></b> to <b class="text-warning"><?php echo date('d-m-Y', strtotime($_POST['toDate']));?></b></h4> 
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped dataex-html5-selectors">
													<thead>
														<tr>
															<th>Employee ID</th>
															<th>Employee Name</th>
															<th>Organization Name</th>
															<th>Invoice ID</th>
															<th>Invoice From</th>
															<th>Invoice Amount</th>
															<th>Professional Fees</th>
															<th>Professional Fees After Deduct 18% Tax</th>
															<th>Incentive Percent</th>
															<th>Incentive Amount</th>
															<th>Admin Approve</th>
															<th>Incentive Taken Status</th>
															<th>Incentive Taken Date</th> 
															<th>Created Date</th> 
														</tr>
													</thead>
													<tbody>
													<?php
														$userId = $_POST['selectEmployee'];

	                                                    $fromDate = $_POST['fromDate']." 00:00:00";
	                                                    $toDate = $_POST['toDate']." 23:59:59";

														if($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='7') 
	                    								{
															$selectIncentiveDetails = mysqli_query($conn,"select * from user_incentive_table where user_id = '".$userId."' and invoice_id in (select transaction_id from wallet_details where admin_approve_status='1' and approved_date between '".$_POST['fromDate']."' and '".$_POST['toDate']."')");  
														}
														else
														{
															$selectIncentiveDetails = mysqli_query($conn,"select * from user_incentive_table where user_id = '".$_SESSION['userDataLenstaxCrm']['user_id']."' and invoice_id in (select transaction_id from wallet_details where admin_approve_status='1' and approved_date between '".$_POST['fromDate']."' and '".$_POST['toDate']."')"); 
														}
														while($rowIncentiveDetails = mysqli_fetch_assoc($selectIncentiveDetails))
														{
															$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$rowIncentiveDetails['user_id']."'");
															$rowUser = mysqli_fetch_array($selectUser); 
															$userFullName = $rowUser["first_name"]." ".$rowUser["middle_name"]." ".$rowUser["last_name"];

															$selectInvoice = mysqli_query($conn,"select * from invoice_details where invoice_id='".$rowIncentiveDetails['invoice_id']."'");
															$rowInvoice = mysqli_fetch_array($selectInvoice);

															$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$rowInvoice['organization_id']."'");
															$rowOrganization = mysqli_fetch_array($selectOrganization);

															$organizationName = $rowOrganization['organization_name'];

															$professionalfeesAfterDeductTax = $rowIncentiveDetails['professional_fees'] * 100 / 118;
															$professionalfeesAfterDeductTax = floatval(str_replace(",", "", $professionalfeesAfterDeductTax)); // ensure number

															$incentivePercent = ($rowIncentiveDetails['incentive_amount'] * 100) / $professionalfeesAfterDeductTax;
															$incentivePercent = number_format($incentivePercent, 2);
													?>
														<tr>
															<td><?php echo $rowIncentiveDetails['user_id']; ?></td>
															<td><?php echo $userFullName; ?></td>
															<td><?php echo $organizationName; ?></td>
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
															<td><?php echo number_format(round($professionalfeesAfterDeductTax), 2); ?></td>
															<td><?php echo $incentivePercent; ?></td>
															<td><?php echo $rowIncentiveDetails['incentive_amount']; ?></td> 
															<td>
																<?php
															 		if($rowIncentiveDetails['admin_approve']==1)
															 		{
															 			echo "Approved";
															 		}
															 		else if($rowIncentiveDetails['admin_approve']==2)
															 		{
															 			echo "Rejected";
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
															<td>
																<?php 
																	if(!empty($rowIncentiveDetails['incentive_taken_date']))
																	{
																		echo date('d-m-Y', strtotime($rowIncentiveDetails['incentive_taken_date']));
																	} 
																	else
																	{
																		echo "Not Taken";
																	}
																?>
															</td>
															<td><?php echo date('d-m-Y', strtotime($rowIncentiveDetails['created_on'])); ?></td> 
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
				<?php 
					}
					else if(isset($_POST['selectEmployee']) && $_POST['selectEmployee']!="")    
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
															<th>Organization Name</th>
															<th>Invoice ID</th>
															<th>Invoice From</th>
															<th>Invoice Amount</th>
															<th>Professional Fees</th>
															<th>Professional Fees After Deduct 18% Tax</th>
															<th>Incentive Percent</th>
															<th>Incentive Amount</th>
															<th>Admin Approve</th>
															<th>Incentive Taken Status</th>
															<th>Incentive Taken Date</th> 
															<th>Created Date</th> 
														</tr>
													</thead>
													<tbody>
													<?php
														$userId = $_POST['selectEmployee'];
														if($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='7') 
	                    								{
															$selectIncentiveDetails = mysqli_query($conn,"select * from user_incentive_table where user_id = '".$userId."'");  
														}
														else
														{
															$selectIncentiveDetails = mysqli_query($conn,"select * from user_incentive_table where user_id = '".$_SESSION['userDataLenstaxCrm']['user_id']."'"); 
														}
														while($rowIncentiveDetails = mysqli_fetch_assoc($selectIncentiveDetails))
														{
															$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$rowIncentiveDetails['user_id']."'");
															$rowUser = mysqli_fetch_array($selectUser); 
															$userFullName = $rowUser["first_name"]." ".$rowUser["middle_name"]." ".$rowUser["last_name"];

															$selectInvoice = mysqli_query($conn,"select * from invoice_details where invoice_id='".$rowIncentiveDetails['invoice_id']."'");
															$rowInvoice = mysqli_fetch_array($selectInvoice);

															$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$rowInvoice['organization_id']."'");
															$rowOrganization = mysqli_fetch_array($selectOrganization);

															$organizationName = $rowOrganization['organization_name'];

															$professionalfeesAfterDeductTax = $rowIncentiveDetails['professional_fees'] * 100 / 118;
															$professionalfeesAfterDeductTax = floatval(str_replace(",", "", $professionalfeesAfterDeductTax)); // ensure number

															$incentivePercent = ($rowIncentiveDetails['incentive_amount'] * 100) / $professionalfeesAfterDeductTax;
															$incentivePercent = number_format($incentivePercent, 2);
													?>
														<tr>
															<td><?php echo $rowIncentiveDetails['user_id']; ?></td>
															<td><?php echo $userFullName; ?></td>
															<td><?php echo $organizationName; ?></td>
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
															<td><?php echo number_format(round($professionalfeesAfterDeductTax), 2); ?></td>
															<td><?php echo $incentivePercent; ?></td>
															<td><?php echo $rowIncentiveDetails['incentive_amount']; ?></td> 
															<td>
																<?php
															 		if($rowIncentiveDetails['admin_approve']==1)
															 		{
															 			echo "Approved";
															 		}
															 		else if($rowIncentiveDetails['admin_approve']==2)
															 		{
															 			echo "Rejected";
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
															<td>
																<?php 
																	if(!empty($rowIncentiveDetails['incentive_taken_date']))
																	{
																		echo date('d-m-Y', strtotime($rowIncentiveDetails['incentive_taken_date']));
																	} 
																	else
																	{
																		echo "Not Taken";
																	}
																?>
															</td>
															<td><?php echo date('d-m-Y', strtotime($rowIncentiveDetails['created_on'])); ?></td> 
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
				<?php 
					}
					else if(isset($_POST['selectYear']) && $_POST['selectYear']!="" && isset($_POST['selectMonth']) && $_POST['selectMonth']!="")    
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
										<h4 class="card-title">Incentive Report of <b class="text-info"><?php echo $month_name_heading.",".$_POST['selectYear'];?></b></h4> 
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped dataex-html5-selectors">
													<thead>
														<tr>
															<th>Employee ID</th>
															<th>Employee Name</th>
															<th>Total Invoice Amount</th>
															<th>Total Professional Fees</th>
															<th>Total Professional Fees After Deduct 18% Tax</th>
															<th>Total Incentive Amount</th>
															<th>Total Admin Approved Incentive Amount</th>
															<th>Total Given Incentive Amount</th>
															<th>Total Due Incentive Amount</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$totalDays = cal_days_in_month(CAL_GREGORIAN,$_POST['selectMonth'],$_POST['selectYear']);

	                                                    $fromDate = $_POST['selectYear']."-".$_POST['selectMonth']."-01 00:00:00";
	                                                    $toDate = $_POST['selectYear']."-".$_POST['selectMonth']."-".$totalDays." 23:59:59";

														if ($_SESSION['userDataLenstaxCrm']['user_role'] == '1' || $_SESSION['userDataLenstaxCrm']['user_role'] == '7') 
														{
														    $selectUser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('1000001','1000029')");
														} 
														else 
														{
														    $selectUser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' AND user_id = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'");
														}
														while ($rowUser = mysqli_fetch_array($selectUser)) 
														{
														    // Initialize totals for each user
														    $totalInvoiceAmount = 0;
														    $totalProfessionalFees = 0;
														    $totalProfessionalFeesAfterDeduction = 0;
														    $totalIncentive = 0;
														    $totalAdminApprovedIncentive = 0;
														    $totalPaidIncentive = 0;
														    $totalDueIncentive = 0;

														    $userId = $rowUser['user_id'];
														    $userFullName = $rowUser["first_name"] . " " . $rowUser["middle_name"] . " " . $rowUser["last_name"];

														    // Fetch incentive records
														    $selectIncentiveDetails = mysqli_query($conn, "SELECT * FROM user_incentive_table WHERE user_id = '" . $userId . "' and admin_approve='1' AND incentive_taken='1' AND incentive_taken_date>='$fromDate' AND incentive_taken_date<='$toDate'");
														    while ($rowIncentiveDetails = mysqli_fetch_assoc($selectIncentiveDetails)) 
														    {
														        $professionalfeesAfterDeductTax = $rowIncentiveDetails['professional_fees'] * 100 / 118;
														        $professionalfeesAfterDeductTax = floatval(str_replace(",", "", $professionalfeesAfterDeductTax));

														        $totalInvoiceAmount += $rowIncentiveDetails['invoice_amount'];
														        $totalProfessionalFees += $rowIncentiveDetails['professional_fees'];
														        $totalProfessionalFeesAfterDeduction += $professionalfeesAfterDeductTax;
														        $totalIncentive += $rowIncentiveDetails['incentive_amount'];
														    }

														    // Fetch admin approved incentives
														    $selectAdminApprovedIncentiveDetails = mysqli_query($conn, "SELECT * FROM user_incentive_table WHERE user_id = '" . $userId . "' AND admin_approve='1' and created_on between '".$fromDate."' and '".$toDate."'");
														    while ($rowAdminApprovedIncentiveDetails = mysqli_fetch_assoc($selectAdminApprovedIncentiveDetails)) 
														    {
														        $totalAdminApprovedIncentive += $rowAdminApprovedIncentiveDetails['incentive_amount'];
														    }

														    // Fetch paid incentives
														    $selectPaidIncentiveDetails = mysqli_query($conn, "SELECT * FROM user_incentive_table WHERE user_id = '" . $userId . "' AND incentive_taken='1' and created_on between '".$fromDate."' and '".$toDate."'");
														    while ($rowPaidIncentiveDetails = mysqli_fetch_assoc($selectPaidIncentiveDetails)) 
														    {
														        $totalPaidIncentive += $rowPaidIncentiveDetails['incentive_amount'];
														    }

														    // Fetch due incentives
														    $selectDueIncentiveDetails = mysqli_query($conn, "SELECT * FROM user_incentive_table WHERE user_id = '" . $userId . "' AND incentive_taken='0' AND admin_approve='1' and created_on between '".$fromDate."' and '".$toDate."'");
														    while ($rowDueIncentiveDetails = mysqli_fetch_assoc($selectDueIncentiveDetails)) 
														    {
														        $totalDueIncentive += $rowDueIncentiveDetails['incentive_amount'];
														    }
													?>
														    <tr>
														        <td><a href="reportCollectionForSelectedMonthFromIncentive?selectYear=<?php echo $_POST['selectYear']; ?>&selectMonth=<?php echo $_POST['selectMonth']; ?>&id=<?php echo $function->dataEncryption($userId); ?>" target="_blank"><?php echo $userId; ?></a></td>
														        <td><a href="reportCollectionForSelectedMonthFromIncentive?selectYear=<?php echo $_POST['selectYear']; ?>&selectMonth=<?php echo $_POST['selectMonth']; ?>&id=<?php echo $function->dataEncryption($userId); ?>" target="_blank"><?php echo $userFullName; ?></a></td>
														        <td><?php echo number_format($totalInvoiceAmount, 2); ?></td>
														        <td><?php echo number_format($totalProfessionalFees, 2); ?></td>
														        <td><?php echo number_format(round($totalProfessionalFeesAfterDeduction), 2); ?></td>
														        <td><?php echo number_format(round($totalIncentive), 2); ?></td>
														        <td><?php echo number_format(round($totalAdminApprovedIncentive), 2); ?></td>
														        <td><?php echo number_format(round($totalPaidIncentive), 2); ?></td>
														        <td><?php echo number_format(round($totalDueIncentive), 2); ?></td>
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
										<h4 class="card-title">Incentive Report from <b class="text-info"><?php echo date('d-m-Y', strtotime($_POST['fromDate']));?></b> to <b class="text-info"><?php echo date('d-m-Y', strtotime($_POST['toDate']));?></b></h4> 
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped dataex-html5-selectors">
													<thead>
														<tr>
															<th>Employee ID</th>
															<th>Employee Name</th>
															<th>Total Invoice Amount</th>
															<th>Total Professional Fees</th>
															<th>Total Professional Fees After Deduct 18% Tax</th>
															<th>Total Incentive Amount</th>
															<th>Total Admin Approved Incentive Amount</th>
															<th>Total Given Incentive Amount</th>
															<th>Total Due Incentive Amount</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$fromDate = $_POST['fromDate']." 00:00:00";
	                                                    $toDate = $_POST['toDate']." 23:59:59";
	                                                    
														if ($_SESSION['userDataLenstaxCrm']['user_role'] == '1' || $_SESSION['userDataLenstaxCrm']['user_role'] == '7') 
														{
														    $selectUser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('1000001','1000029')");
														} 
														else 
														{
														    $selectUser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' AND user_id = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'");
														}
														while ($rowUser = mysqli_fetch_array($selectUser)) 
														{
														    // Initialize totals for each user
														    $totalInvoiceAmount = 0;
														    $totalProfessionalFees = 0;
														    $totalProfessionalFeesAfterDeduction = 0;
														    $totalIncentive = 0;
														    $totalAdminApprovedIncentive = 0;
														    $totalPaidIncentive = 0;
														    $totalDueIncentive = 0;

														    $userId = $rowUser['user_id'];
														    $userFullName = $rowUser["first_name"] . " " . $rowUser["middle_name"] . " " . $rowUser["last_name"];

														    // Fetch incentive records
														    $selectIncentiveDetails = mysqli_query($conn, "SELECT * FROM user_incentive_table WHERE user_id = '" . $userId . "' and invoice_id in (select transaction_id from wallet_details where admin_approve_status='1' and approved_date between '".$_POST['fromDate']."' and '".$_POST['toDate']."')");
														    while ($rowIncentiveDetails = mysqli_fetch_assoc($selectIncentiveDetails)) 
														    {
														        $professionalfeesAfterDeductTax = $rowIncentiveDetails['professional_fees'] * 100 / 118;
														        $professionalfeesAfterDeductTax = floatval(str_replace(",", "", $professionalfeesAfterDeductTax));

														        $totalInvoiceAmount += $rowIncentiveDetails['invoice_amount'];
														        $totalProfessionalFees += $rowIncentiveDetails['professional_fees'];
														        $totalProfessionalFeesAfterDeduction += $professionalfeesAfterDeductTax;
														        $totalIncentive += $rowIncentiveDetails['incentive_amount'];
														    }

														    // Fetch admin approved incentives
														    $selectAdminApprovedIncentiveDetails = mysqli_query($conn, "SELECT * FROM user_incentive_table WHERE user_id = '" . $userId . "' AND admin_approve='1' and invoice_id in (select transaction_id from wallet_details where admin_approve_status='1' and approved_date between '".$_POST['fromDate']."' and '".$_POST['toDate']."')");
														    while ($rowAdminApprovedIncentiveDetails = mysqli_fetch_assoc($selectAdminApprovedIncentiveDetails)) 
														    {
														        $totalAdminApprovedIncentive += $rowAdminApprovedIncentiveDetails['incentive_amount'];
														    }

														    // Fetch paid incentives
														    $selectPaidIncentiveDetails = mysqli_query($conn, "SELECT * FROM user_incentive_table WHERE user_id = '" . $userId . "' AND incentive_taken='1' invoice_id in (select transaction_id from wallet_details where admin_approve_status='1' and approved_date between '".$_POST['fromDate']."' and '".$_POST['toDate']."')");
														    while ($rowPaidIncentiveDetails = mysqli_fetch_assoc($selectPaidIncentiveDetails)) 
														    {
														        $totalPaidIncentive += $rowPaidIncentiveDetails['incentive_amount'];
														    }

														    // Fetch due incentives
														    $selectDueIncentiveDetails = mysqli_query($conn, "SELECT * FROM user_incentive_table WHERE user_id = '" . $userId . "' AND incentive_taken='0' AND admin_approve='1' invoice_id in (select transaction_id from wallet_details where admin_approve_status='1' and approved_date between '".$_POST['fromDate']."' and '".$_POST['toDate']."')");
														    while ($rowDueIncentiveDetails = mysqli_fetch_assoc($selectDueIncentiveDetails)) 
														    {
														        $totalDueIncentive += $rowDueIncentiveDetails['incentive_amount'];
														    }
													?>
														    <tr>
														        <td><?php echo $userId; ?></td>
														        <td><?php echo $userFullName; ?></td>
														        <td><?php echo number_format($totalInvoiceAmount, 2); ?></td>
														        <td><?php echo number_format($totalProfessionalFees, 2); ?></td>
														        <td><?php echo number_format(round($totalProfessionalFeesAfterDeduction), 2); ?></td>
														        <td><?php echo number_format(round($totalIncentive), 2); ?></td>
														        <td><?php echo number_format(round($totalAdminApprovedIncentive), 2); ?></td>
														        <td><?php echo number_format(round($totalPaidIncentive), 2); ?></td>
														        <td><?php echo number_format(round($totalDueIncentive), 2); ?></td>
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
				<?php 
					}
					else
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

											$month_name_heading = date("F");
											$year_heading = date("Y");
											$currentMonth = date("m");
										?>
										<h4 class="card-title">Due Incentive Report of <b class="text-info"><?php echo $month_name_heading.", ".$year_heading ?></b></h4> 	
										<a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"></i></a>
										<div class="heading-elements">									
											<ul class="list-inline mb-0">
												<li>
													<button id="btnPdf" class="btn btn-danger">
														<i class="fa fa-file-pdf-o"></i> Convert to PDF
													</button>
												</li>
												<li>
													<button id="btnCsv" class="btn btn-success">
														<i class="fa fa-file-excel-o"></i> Download CSV
													</button>
												</li>
												<li><a data-action="collapse"><i class="feather icon-chevron-down"></i></a></li>
											</ul>
										</div>
									</div>
									<div class="card-content collapse">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table id="incentiveReportTable" class="table table-striped">
													<thead>
														<tr>
															<th>Employee ID</th>
															<th>Branch Name</th>
															<th>Employee Name</th>
															<!-- <th>Total Invoice Amount</th>
															<th>Total Professional Fees</th>
															<th>Total Professional Fees After Deduct 18% Tax</th>
															<th>Total Incentive Amount</th>
															<th>Total Admin Approved Incentive Amount</th>
															<th>Total Given Incentive Amount</th> -->
															<th>Total Incentive Amount</th>
														</tr>
													</thead>
													<tbody>
													<?php
														if ($_SESSION['userDataLenstaxCrm']['user_role'] == '1' || $_SESSION['userDataLenstaxCrm']['user_role'] == '7') 
														{
														    $selectUser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('1000001','1000029') order by branch_id asc");
														} 
														else 
														{
														    $selectUser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' AND user_id = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'");
														}
														while ($rowUser = mysqli_fetch_array($selectUser)) 
														{
														    // Initialize totals for each user
														    $totalInvoiceAmount = 0;
														    $totalProfessionalFees = 0;
														    $totalProfessionalFeesAfterDeduction = 0;
														    $totalIncentive = 0;
														    $totalAdminApprovedIncentive = 0;
														    $totalPaidIncentive = 0;
														    $totalDueIncentive = 0;

														    $userId = $rowUser['user_id'];
														    $userFullName = $rowUser["first_name"] . " " . $rowUser["middle_name"] . " " . $rowUser["last_name"];

															$selectBranch = mysqli_query($conn,"select * from branch_details where branch_id='".$rowUser['branch_id']."'");
															$rowBranch = mysqli_fetch_array($selectBranch);
															$branchName = $rowBranch['branch_name'];

														    // Fetch incentive records
														    $selectIncentiveDetails = mysqli_query($conn, "SELECT * FROM user_incentive_table WHERE user_id = '" . $userId . "'");
														    while ($rowIncentiveDetails = mysqli_fetch_assoc($selectIncentiveDetails)) 
														    {
														        $professionalfeesAfterDeductTax = $rowIncentiveDetails['professional_fees'] * 100 / 118;
														        $professionalfeesAfterDeductTax = floatval(str_replace(",", "", $professionalfeesAfterDeductTax));

														        $totalInvoiceAmount += $rowIncentiveDetails['invoice_amount'];
														        $totalProfessionalFees += $rowIncentiveDetails['professional_fees'];
														        $totalProfessionalFeesAfterDeduction += $professionalfeesAfterDeductTax;
														        $totalIncentive += $rowIncentiveDetails['incentive_amount'];
														    }

														    // Fetch admin approved incentives
														    $selectAdminApprovedIncentiveDetails = mysqli_query($conn, "SELECT * FROM user_incentive_table WHERE user_id = '" . $userId . "' AND admin_approve='1'");
														    while ($rowAdminApprovedIncentiveDetails = mysqli_fetch_assoc($selectAdminApprovedIncentiveDetails)) 
														    {
														        $totalAdminApprovedIncentive += $rowAdminApprovedIncentiveDetails['incentive_amount'];
														    }

														    // Fetch paid incentives
														    $selectPaidIncentiveDetails = mysqli_query($conn, "SELECT * FROM user_incentive_table WHERE user_id = '" . $userId . "' AND incentive_taken='1'");
														    while ($rowPaidIncentiveDetails = mysqli_fetch_assoc($selectPaidIncentiveDetails)) 
														    {
														        $totalPaidIncentive += $rowPaidIncentiveDetails['incentive_amount'];
														    }
														    // Fetch due incentives
														    $selectDueIncentiveDetails = mysqli_query($conn, "SELECT * FROM user_incentive_table WHERE user_id = '" . $userId . "' AND incentive_taken='0' AND admin_approve='1'");
														    while ($rowDueIncentiveDetails = mysqli_fetch_assoc($selectDueIncentiveDetails)) 
														    {
														        $totalDueIncentive += $rowDueIncentiveDetails['incentive_amount'];
														    }
															$selectTictoDue = mysqli_query($conn, "SELECT * FROM user_ticto_incentive WHERE user_id = '" . $userId . "' AND incentive_taken='0'");
    
															while ($rowTictoDue = mysqli_fetch_assoc($selectTictoDue)) {
																// Add the ticto incentive amount to the total due variable
																$totalDueIncentive += $rowTictoDue['incentive_amount'];
															}
													?>
														    <tr class="dark-Text">
														        <td><?php echo $userId; ?></td>
														        <td><?php echo $branchName; ?></td>
														        <td><?php echo ucwords(strtolower($userFullName)); ?></td>
																<!-- <td><?php echo number_format($totalInvoiceAmount, 2); ?></td>
														        <td><?php echo number_format($totalProfessionalFees, 2); ?></td>
														        <td><?php echo number_format(round($totalProfessionalFeesAfterDeduction), 2); ?></td>
														        <td><?php echo number_format(round($totalIncentive), 2); ?></td>
														        <td><?php echo number_format(round($totalAdminApprovedIncentive), 2); ?></td>
														        <td><?php echo number_format(round($totalPaidIncentive), 2); ?></td> -->
														        <td><?php echo number_format(round($totalDueIncentive), 2); ?></td>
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
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Paid Incentive Report of <b class="text-info"><?php echo $month_name_heading.", ".$year_heading ?></b></h4> 	
										<a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"></i></a>
										<div class="heading-elements">	
											<ul class="list-inline mb-0">
												<li>
													<button id="btnPdftaken" class="btn btn-danger">
														<i class="fa fa-file-pdf-o"></i> Convert to PDF
													</button>
												</li>
												<li>
													<button id="btnCsvtaken" class="btn btn-success">
														<i class="fa fa-file-excel-o"></i> Download CSV
													</button>
												</li>
												<li><a data-action="collapse"><i class="feather icon-chevron-down"></i></a></li>
											</ul>
										</div>
									</div>
									<div class="card-content collapse">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table id = "incentiveReportTabletaken" class="table table-striped">
													<thead>
														<tr>
															<th>Employee ID</th>
															<th>Branch Name</th>
															<th>Employee Name</th>
															<th>Total Paid Incentive Amount</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$fromDate = date("Y-m-01 00:00:00");
														$toDate = date("Y-m-t 23:59:59");
														if ($_SESSION['userDataLenstaxCrm']['user_role'] == '1' || $_SESSION['userDataLenstaxCrm']['user_role'] == '7') 
														{
														    $selectUser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('1000001','1000029') order by branch_id asc");
														} 
														else 
														{
														    $selectUser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' AND user_id = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'");
														}
														while ($rowUser = mysqli_fetch_array($selectUser)) 
														{
														    $totalPaidIncentive = 0;
														    $userId = $rowUser['user_id'];
														    $userFullName = $rowUser["first_name"] . " " . $rowUser["middle_name"] . " " . $rowUser["last_name"];
															$selectBranch = mysqli_query($conn,"select * from branch_details where branch_id='".$rowUser['branch_id']."'");
															$rowBranch = mysqli_fetch_array($selectBranch);
															$branchName = $rowBranch['branch_name'];
														    $selectPaidIncentiveDetails = mysqli_query($conn, "SELECT * FROM ems_salary_details WHERE user_id = '" . $userId . "' AND salary_month='" . $currentMonth . "' and salary_year='" . $year_heading."'");
														    while ($rowPaidIncentiveDetails = mysqli_fetch_assoc($selectPaidIncentiveDetails)) 
														    {
														        $totalPaidIncentive += $rowPaidIncentiveDetails['total_incentive'];
														    }
															$selectTictoPaid = mysqli_query($conn, "SELECT * FROM ems_salary_details WHERE user_id = '" . $userId . "' and salary_month='" . $currentMonth . "' and salary_year='" . $year_heading."'");
    
															while ($rowTictoPaid = mysqli_fetch_assoc($selectTictoPaid)) 
															{
																$totalPaidIncentive += $rowTictoPaid['ticto_incentive'];
															}
													?>
														    <tr class="dark-Text">
														        <td><?php echo $userId; ?></td>
														        <td><?php echo $branchName; ?></td>
														        <td><?php echo ucwords(strtolower($userFullName)); ?></td>
														        <td><?php echo number_format(round($totalPaidIncentive), 2); ?></td>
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
		<!-- CSV -->
		 <script>
			document.getElementById('btnCsv').addEventListener('click', function () {
			const tableEl = document.getElementById('incentiveReportTable');
			if (!tableEl) return;

			// ===== Filename pieces (same as your PDF heading logic) =====
			const headingEl = document.querySelector('.card-header .card-title');
			let monthYear = '';
			if (headingEl) {
				const by = headingEl.querySelector('b, strong, .text-info, .text-warning');
				monthYear = (by ? by.textContent.trim() : '');
			}
			if (monthYear) monthYear = monthYear.replace(/\s*,\s*/g, ', ');
			if (!monthYear) {
				const d = new Date();
				monthYear = d.toLocaleString('en-US', { month: 'long', year: 'numeric' }); // e.g., October, 2025
			}
			const fileName = `Incentive Report of ${monthYear}.csv`;

			// ===== Helpers =====
			const hasDT = window.jQuery && jQuery.fn && jQuery.fn.dataTable && jQuery.fn.dataTable.isDataTable(tableEl);
			const textify = el => el.textContent.replace(/\s+/g, ' ').trim();

			// Build rows[]
			const rows = [];
			if (hasDT) {
				const api = jQuery(tableEl).DataTable();

				// Header
				const header = api.columns().header().toArray().map(th => th.textContent.trim());
				rows.push(header);

				// All rows (respect current search/filter)
				api.rows({ search: 'applied' }).every(function () {
				const node = this.node();
				const tds = node ? Array.from(jQuery(node).find('td')) : [];
				if (tds.length) {
					rows.push(tds.map(td => textify(td)));
				} else {
					// Fallback: if DataTables returns raw data array
					const data = this.data();
					rows.push((Array.isArray(data) ? data : [String(data)]).map(v =>
					String(v).replace(/<[^>]*>/g, '').replace(/\s+/g, ' ').trim()
					));
				}
				});
			} else {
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
			if (navigator.msSaveBlob) {
				navigator.msSaveBlob(blob, fileName);
			} else {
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
		</script>
		<script>
			document.getElementById('btnCsvtaken').addEventListener('click', function () {
			const tableEl = document.getElementById('incentiveReportTabletaken');
			if (!tableEl) return;

			// ===== Filename pieces (same as your PDF heading logic) =====
			const headingEl = document.querySelector('.card-header .card-title');
			let monthYear = '';
			if (headingEl) {
				const by = headingEl.querySelector('b, strong, .text-info, .text-warning');
				monthYear = (by ? by.textContent.trim() : '');
			}
			if (monthYear) monthYear = monthYear.replace(/\s*,\s*/g, ', ');
			if (!monthYear) {
				const d = new Date();
				monthYear = d.toLocaleString('en-US', { month: 'long', year: 'numeric' }); // e.g., October, 2025
			}
			const fileName = `Incentive Report of ${monthYear}.csv`;

			// ===== Helpers =====
			const hasDT = window.jQuery && jQuery.fn && jQuery.fn.dataTable && jQuery.fn.dataTable.isDataTable(tableEl);
			const textify = el => el.textContent.replace(/\s+/g, ' ').trim();

			// Build rows[]
			const rows = [];
			if (hasDT) {
				const api = jQuery(tableEl).DataTable();

				// Header
				const header = api.columns().header().toArray().map(th => th.textContent.trim());
				rows.push(header);

				// All rows (respect current search/filter)
				api.rows({ search: 'applied' }).every(function () {
				const node = this.node();
				const tds = node ? Array.from(jQuery(node).find('td')) : [];
				if (tds.length) {
					rows.push(tds.map(td => textify(td)));
				} else {
					// Fallback: if DataTables returns raw data array
					const data = this.data();
					rows.push((Array.isArray(data) ? data : [String(data)]).map(v =>
					String(v).replace(/<[^>]*>/g, '').replace(/\s+/g, ' ').trim()
					));
				}
				});
			} else {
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
			if (navigator.msSaveBlob) {
				navigator.msSaveBlob(blob, fileName);
			} else {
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
		</script>
		<!-- PDF -->
		<script>
			document.getElementById('btnPdf').addEventListener('click', function () {
			const { jsPDF } = window.jspdf;

			const tableEl = document.getElementById('incentiveReportTable');
			if (!tableEl) return;

			// ====== Heading & Filename pieces ======
			const headingEl = document.querySelector('.card-header .card-title');
			// Banner text (uppercase, like your sample)
			const bannerText = (headingEl ? headingEl.textContent.trim() : 'INCENTIVE REPORT').toUpperCase();

			// Prefer the month-year inside <b class="text-info">…</b>
			let monthYear = '';
			if (headingEl) {
				const by = headingEl.querySelector('b, strong, .text-info');
				monthYear = (by ? by.textContent.trim() : '');
			}
			// Normalize "October,2025" -> "October, 2025"
			if (monthYear) monthYear = monthYear.replace(/\s*,\s*/g, ', ');

			// Fallback to current month-year if not found
			if (!monthYear) {
				const d = new Date();
				monthYear = d.toLocaleString('en-US', { month: 'long', year: 'numeric' }); // e.g., "October, 2025"
			}

			const fileName = `Incentive Report of ${monthYear}.pdf`;

			// ====== PDF setup ======
			const doc = new jsPDF({ orientation: 'portrait', unit: 'pt', format: 'a4' });
			const pageW = doc.internal.pageSize.getWidth();
			const pageH = doc.internal.pageSize.getHeight();
			const marginX = 30;
			const topGap = 26;

			// Green banner
			doc.setFillColor(146, 208, 80);
			doc.rect(marginX, topGap, pageW - marginX * 2, 36, 'F');
			doc.setFont('helvetica', 'bold');
			doc.setFontSize(13);
			doc.setTextColor(0, 0, 0);
			doc.text(bannerText, pageW / 2, topGap + 23, { align: 'center', baseline: 'middle' });

			// Clone table for PDF rendering
			const clone = tableEl.cloneNode(true);

			// ====== Column alignments ======
			const headers = Array.from(clone.querySelectorAll('thead th')).map(th => th.textContent.trim().toUpperCase());
			const nameIdx   = headers.findIndex(h => h === 'EMPLOYEE NAME');
			const idIdx     = headers.findIndex(h => h === 'EMPLOYEE ID');
			const branchIdx = headers.findIndex(h => h === 'BRANCH NAME');

			const colCount = headers.length;
			const colStyles = {};
			// Default: numeric feel (right align)
			for (let i = 0; i < colCount; i++) colStyles[i] = { halign: 'right' };
			// Force left align for ID, NAME, BRANCH
			if (idIdx     >= 0) colStyles[idIdx]     = { halign: 'left' };
			if (nameIdx   >= 0) colStyles[nameIdx]   = { halign: 'left' };   // 👈 Name starts from left
			if (branchIdx >= 0) colStyles[branchIdx] = { halign: 'left' };

			// Render table
			doc.autoTable({
				html: clone,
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

			// Save with exact naming style
			doc.save(fileName);
			});
		</script>
		<script>
			document.getElementById('btnPdftaken').addEventListener('click', function () {
			const { jsPDF } = window.jspdf;

			const tableEl = document.getElementById('incentiveReportTabletaken');
			if (!tableEl) return;

			// ====== Heading & Filename pieces ======
			const headingEl = document.querySelector('.card-header .card-title');
			// Banner text (uppercase, like your sample)
			const bannerText = (headingEl ? headingEl.textContent.trim() : 'INCENTIVE REPORT').toUpperCase();

			// Prefer the month-year inside <b class="text-info">…</b>
			let monthYear = '';
			if (headingEl) {
				const by = headingEl.querySelector('b, strong, .text-info');
				monthYear = (by ? by.textContent.trim() : '');
			}
			// Normalize "October,2025" -> "October, 2025"
			if (monthYear) monthYear = monthYear.replace(/\s*,\s*/g, ', ');

			// Fallback to current month-year if not found
			if (!monthYear) {
				const d = new Date();
				monthYear = d.toLocaleString('en-US', { month: 'long', year: 'numeric' }); // e.g., "October, 2025"
			}

			const fileName = `Incentive Report of ${monthYear}.pdf`;

			// ====== PDF setup ======
			const doc = new jsPDF({ orientation: 'portrait', unit: 'pt', format: 'a4' });
			const pageW = doc.internal.pageSize.getWidth();
			const pageH = doc.internal.pageSize.getHeight();
			const marginX = 30;
			const topGap = 26;

			// Green banner
			doc.setFillColor(146, 208, 80);
			doc.rect(marginX, topGap, pageW - marginX * 2, 36, 'F');
			doc.setFont('helvetica', 'bold');
			doc.setFontSize(13);
			doc.setTextColor(0, 0, 0);
			doc.text(bannerText, pageW / 2, topGap + 23, { align: 'center', baseline: 'middle' });

			// Clone table for PDF rendering
			const clone = tableEl.cloneNode(true);

			// ====== Column alignments ======
			const headers = Array.from(clone.querySelectorAll('thead th')).map(th => th.textContent.trim().toUpperCase());
			const nameIdx   = headers.findIndex(h => h === 'EMPLOYEE NAME');
			const idIdx     = headers.findIndex(h => h === 'EMPLOYEE ID');
			const branchIdx = headers.findIndex(h => h === 'BRANCH NAME');

			const colCount = headers.length;
			const colStyles = {};
			// Default: numeric feel (right align)
			for (let i = 0; i < colCount; i++) colStyles[i] = { halign: 'right' };
			// Force left align for ID, NAME, BRANCH
			if (idIdx     >= 0) colStyles[idIdx]     = { halign: 'left' };
			if (nameIdx   >= 0) colStyles[nameIdx]   = { halign: 'left' };   // 👈 Name starts from left
			if (branchIdx >= 0) colStyles[branchIdx] = { halign: 'left' };

			// Render table
			doc.autoTable({
				html: clone,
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

			// Save with exact naming style
			doc.save(fileName);
			});
		</script>

	</body>
</html>
<?php
	}
?>