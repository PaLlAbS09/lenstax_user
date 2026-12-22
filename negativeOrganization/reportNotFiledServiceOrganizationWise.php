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
		$subPageName = "Service Filed/Not Filed";
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Service Filed/Not Filed | Lenstax</title>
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
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
		<?php include 'base/header.php'; ?>
		<?php include 'base/menubar.php'; ?>
		<div class="app-content content">
			<div class="content-overlay"></div>
			<div class="header-navbar-shadow"></div>
			<div class="content-wrapper"> 
				<?php include 'base/breadcrumb.php'; ?>
				<div class="content-header row"></div>
				<div class="content-body">
					<section class="basic-select2"> 
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Fees Collection</h4>
									</div> 
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" action="reportNotFiledServiceOrganizationWise" method="POST">
												<div class="form-body">
													<div class="row">
														<div class="col-6" <?php if($_SESSION['userDataLenstaxCrm']['user_role']!="1"){?>style="display: none;"<?php }?>>
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Dedicate Manager</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" name="dedicatedManager">
																			<option value="">Select Dedicate Manager</option>
																		<?php
																			if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
																			{
																				$selectUserDM = mysqli_query($conn,"select * from user_table where status='ACTIVE' order by first_name asc");
																			}
																			else
																			{
																				$selectUserDM = mysqli_query($conn,"select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."' order by first_name asc");
																			}
																			while($rowUserDM = mysqli_fetch_array($selectUserDM))
																			{
																		?>
																			<option value="<?php echo $rowUserDM['user_id'];?>"><?php echo $rowUserDM['first_name']." ".$rowUserDM['middle_name']." ".$rowUserDM['last_name'];?></option>
																		<?php
																			}
																		?>
																		</select>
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
																	<span>Select Service Group</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" name="selectServiceGroup">
																			<option value="">Select Service Group</option>
																		<?php
																			$selectServiceGroup = mysqli_query($conn,"SELECT * FROM service_group_master ORDER BY service_group_name ASC");
																			while($rowServiceGroup=mysqli_fetch_array($selectServiceGroup))
																			{
																		?>
																			<option value="<?php echo $rowServiceGroup['id'];?>" <?php if(isset($_POST['selectServiceGroup']) && $_POST['selectServiceGroup']!=""){if($_POST['selectServiceGroup']==$rowServiceGroup['id']){echo "selected";}}?>><?php echo $rowServiceGroup['service_group_name'];?></option>
																		<?php
																			}
																		?>
																		</select>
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
																	<span>Period Details</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" name="selectPeriod">
																			<option value="">Select Period</option>
																		<?php
																			$selectPeriod = mysqli_query($conn,"select * from period_details order by period_id asc");
																			while($rowPeriod=mysqli_fetch_array($selectPeriod))
																			{
																		?>
																			<option value="<?php echo $rowPeriod['period_details'];?>" <?php if(isset($_POST['selectPeriod']) && $_POST['selectPeriod']!=""){if($_POST['selectPeriod']==$rowPeriod['period_details']){echo "selected";}}?>><?php echo $rowPeriod['period_details'];?></option>
																		<?php
																			}
																		?>
																		</select>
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
																	<span>Filed Status</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" name="selectFiledStatus">
																			<option value="All" <?php if(isset($_POST['selectFiledStatus']) && $_POST['selectFiledStatus']!=""){if($_POST['selectFiledStatus']=="All"){echo "selected";}}?>>All</option>
																			<option value="Filed" <?php if(isset($_POST['selectFiledStatus']) && $_POST['selectFiledStatus']!=""){if($_POST['selectFiledStatus']=="Filed"){echo "selected";}}?>>Filed</option>
																			<option value="Not Filed" <?php if(isset($_POST['selectFiledStatus']) && $_POST['selectFiledStatus']!=""){if($_POST['selectFiledStatus']=="Not Filed"){echo "selected";}}?>>Not Filed</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-calender"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6" style="display: <?php if($_SESSION['userDataLenstaxCrm']['user_role']!="1"){echo "none";}?>;">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Dedicated Manager</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" name="selectDedicatedManager">
																			<option value="">Select Dedicated Manager</option>
																		<?php
																			$selectDedicatedManager = mysqli_query($conn,"select * from user_table where status='ACTIVE' order by user_id asc");
																			while($rowDedicatedManager=mysqli_fetch_array($selectDedicatedManager))
																			{
																		?>
																			<option value="<?php echo $rowDedicatedManager['user_id'];?>" <?php if(isset($_POST['selectDedicatedManager']) && $_POST['selectDedicatedManager']!=""){if($_POST['selectDedicatedManager']==$rowDedicatedManager['user_id']){echo "selected";}}?>><?php echo $rowDedicatedManager['first_name']." ".$rowDedicatedManager['middle_name']." ".$rowDedicatedManager['last_name'];?></option>
																		<?php
																			}
																		?>
																		</select>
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
					if(isset($_POST['selectServiceGroup']) && $_POST['selectServiceGroup']!="" && isset($_POST['selectPeriod']) && $_POST['selectPeriod']!="")
					{
				?> 
					<section id="headers">
						<div class="row" id="table-contexual">
							<div class="col-12">
								<div class="card"> 
									<div class="card-header">
										<h4 class="card-title">Service Status</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table table-bordered mb-0">
													<thead>
		                                                <tr>
		                                                    <th>#</th>
		                                                    <th>Organization Name</th>
		                                                    <th>Customer Name</th>
		                                                    <th>DM</th>
		                                                    <th>Service Name</th>
		                                                    <th>For Period</th>
		                                                    <th>Status</th>
		                                                </tr>
		                                            </thead>
		                                            <tbody>
	                                            	<?php 
	                                            		$selectPeriodDetails = mysqli_query($conn,"select * from period_details where period_details='".$_POST['selectPeriod']."'");
														$rowPeriodDetails = mysqli_fetch_array($selectPeriodDetails);

	                                            		$selectPeriodArray = explode(",",$_POST['selectPeriod']);
	                                            		$yearPeriodArray = trim($selectPeriodArray[1]);
	                                            		$periodPeriodArray = trim($selectPeriodArray[0]);

	                                            		if($rowPeriodDetails['cycle_id']==1)
	                                            		{
	                                            			if($periodPeriodArray=="January")
															{
																$limitCreateDate = $yearPeriodArray."-01-01";
															}
															else if($periodPeriodArray=="February")
															{
																$limitCreateDate = $yearPeriodArray."-02-01";
															}
															else if($periodPeriodArray=="March")
															{
																$limitCreateDate = $yearPeriodArray."-03-01";
															}
															else if($periodPeriodArray=="April") 
															{
																$limitCreateDate = $yearPeriodArray."-04-01";
															}
															else if($periodPeriodArray=="May")
															{
																$limitCreateDate = $yearPeriodArray."-05-01";
															}
															else if($periodPeriodArray=="June")
															{
																$limitCreateDate = $yearPeriodArray."-06-01";
															}
															else if($periodPeriodArray=="July")
															{
																$limitCreateDate = $yearPeriodArray."-07-01";
															}
															else if($periodPeriodArray=="August")
															{
																$limitCreateDate = $yearPeriodArray."-08-01";
															}
															else if($periodPeriodArray=="September")
															{
																$limitCreateDate = $yearPeriodArray."-09-01";
															}
															else if($periodPeriodArray=="October")
															{
																$limitCreateDate = $yearPeriodArray."-10-01";
															}
															else if($periodPeriodArray=="November")
															{
																$limitCreateDate = $yearPeriodArray."-11-01";
															}
															else
															{
																$limitCreateDate = $yearPeriodArray."-12-01";
															}
	                                            		}
	                                            		else if($rowPeriodDetails['cycle_id']==2)
	                                            		{
	                                            			if($forPeriod=="January-March")
															{
																$limitCreateDate = $yearPeriodArray."-01-01";
															}
															else if($forPeriod=="April-June")
															{
																$limitCreateDate = $yearPeriodArray."-04-01";
															}
															else if($forPeriod=="July-September")
															{
																$limitCreateDate = $yearPeriodArray."-07-01";
															}
															else if($forPeriod=="October-December")
															{
																$limitCreateDate = $yearPeriodArray."-10-01";
															}
	                                            		}
	                                            		else if($rowPeriodDetails['cycle_id']==3)
	                                            		{
	                                            			$yearPeriodArrayArray = explode("-",$yearPeriodArray);
	                                            			$limitCreateDate = $yearPeriodArrayArray[1]."-04-01";
	                                            		}
	                                            		
	                                            		if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7")
														{
															if(isset($_POST['selectDedicatedManager']) && $_POST['selectDedicatedManager']!="")
															{
																$select = mysqli_query($conn,"select * from organization_master where status='1' and create_on<'".$limitCreateDate." 00:00:00' and dedicated_manager='".$_POST['selectDedicatedManager']."' order by organization_id asc");
															}
															else
															{
																$select = mysqli_query($conn,"select * from organization_master where status='1' and create_on<'".$limitCreateDate." 00:00:00' order by organization_id asc");
															}
														}
														else
														{
															$select = mysqli_query($conn,"select * from organization_master where status='1' and dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."' and create_on<'".$limitCreateDate." 00:00:00' order by organization_id asc");
														}
														while($row = mysqli_fetch_array($select))
														{
															$selectCustomer = mysqli_query($conn,"select * from customer_master where customer_id='".$row['customer_id']."'");
															$rowCustomer = mysqli_fetch_array($selectCustomer);
															$selectDM = mysqli_query($conn,"select * from user_table where user_id='".$row['dedicated_manager']."'");
															$rowDM = mysqli_fetch_array($selectDM);
															
															$selectService = mysqli_query($conn,"select * from service_subscribe where organization_id='".$row['organization_id']."' and service_id in (select id from service_master where service_group='".$_POST['selectServiceGroup']."')");
															while($rowService = mysqli_fetch_array($selectService))
															{
																$selectServiceName = mysqli_query($conn,"select * from service_master where id='".$rowService['service_id']."'");
																$rowServiceName = mysqli_fetch_array($selectServiceName);

																$selectServiceLog = mysqli_query($conn,"select * from service_subscribe_log where service_subscribe_id='".$rowService['service_subscribe_id']."' and organization_id='".$row['organization_id']."' and for_period='".$_POST['selectPeriod']."'");
																if(mysqli_num_rows($selectServiceLog)>0)
																{
																	if($_POST['selectFiledStatus']=="All" || $_POST['selectFiledStatus']=="Filed")
																	{
																		$rowServiceLog = mysqli_fetch_array($selectServiceLog);
	                                            	?>
	                                            		<tr class="table-success">
	                                            			<td><?php echo $row['organization_id'];?></td>
	                                            			<td><?php echo $row['organization_name'];?></td>
	                                            			<td><?php echo $rowCustomer['first_name']." ".$rowCustomer['middle_name']." ".$rowCustomer['last_name'];?></td>
	                                            			<td><?php echo $rowDM['first_name']." ".$rowDM['middle_name']." ".$rowDM['last_name'];?></td>
	                                            			<td><?php echo $rowServiceName['service_name'];?></td>
	                                            			<td><?php echo $_POST['selectPeriod'];?></td>
	                                            			<td>Filed</td>
	                                            		</tr>
                                            		<?php 
                                            						}
                                            					}
                                            					else
                                            					{
                                            						if($_POST['selectFiledStatus']=="All" || $_POST['selectFiledStatus']=="Not Filed")
                                            						{
                                            		?>
	                                            		<tr class="table-danger">
	                                            			<td><?php echo $row['organization_id'];?></td>
	                                            			<td><?php echo $row['organization_name'];?></td>
	                                            			<td><?php echo $rowCustomer['first_name']." ".$rowCustomer['middle_name']." ".$rowCustomer['last_name'];?></td>
	                                            			<td><?php echo $rowDM['first_name']." ".$rowDM['middle_name']." ".$rowDM['last_name'];?></td>
	                                            			<td><?php echo $rowServiceName['service_name'];?></td>
	                                            			<td><?php echo $_POST['selectPeriod'];?></td>
	                                            			<td>Not Filed</td>
	                                            		</tr>
	                                            	<?php 
	                                            					}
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
		<script type="text/javascript">
		    $(document).ready(function () {
			    $('#myTable').DataTable({
			        paging: false
			    });
			});
		</script>
	</body>
</html> 
<?php
	}
?> 