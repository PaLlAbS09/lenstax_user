<?php 
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=login'>";
	}
	else
	{
		include 'base/databaseConnection.php';
    	if(in_array(56, $user_roles))
		{	
			$mainPageName = "Manage Requisition";
			$subPageName = "Pending Requisition"; 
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
				<div class="content-header row"></div>
				<div class="content-body">
					<!-- Dashboard Analytics Start -->
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">List Of Pending Requisition</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table zero-configuration">
													<thead>
														<tr>
															<th>Requisition ID</th>
															<th>Date Time</th>
															<th>Customer Name</th>
															<th>Contact</th>
															<th>Description</th>
															<th>Remarks</th>
															<th>Organization</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody> 
													<?php 
														$counter = 1;
														$selectRequisition = mysqli_query($conn,"select customer_master.first_name,customer_master.middle_name,customer_master.last_name,customer_master.mobile,customer_master.whatsapp,customer_requisition_details.requisition_id,customer_requisition_details.customer_id,customer_requisition_details.requisition_date,customer_requisition_details.description_details,customer_requisition_details.remarks_details,customer_requisition_details.organization_id from customer_requisition_details join customer_master on customer_master.customer_id=customer_requisition_details.customer_id where customer_requisition_details.status='0' ORDER BY customer_requisition_details.requisition_id DESC");
														while($rowRequisition = mysqli_fetch_assoc($selectRequisition))
														{
													?>  
														<tr>
															<td class="product-name"><?php echo $rowRequisition['requisition_id']; ?><input type="hidden" id="requisitionValue<?php echo $counter;?>" value="<?php echo $function->dataEncryption($rowRequisition['requisition_id']); ?>"></td>
															<td id="payment_amount"><?php echo $rowRequisition['requisition_date']; ?></td>
															<td id="payment_amount"><?php echo $rowRequisition['first_name']." ".$rowRequisition['middle_name']." ".$rowRequisition['last_name']; ?></td>
															<td id="payment_amount"><?php echo $rowRequisition['mobile']."<br>".$rowRequisition['whatsapp']; ?></td>
															<td id="payment_amount"><?php echo $rowRequisition['description_details']; ?></td>
															<td id="payment_amount"><?php echo $rowRequisition['remarks_details']; ?></td>
															<td id="payment_amount">
																<?php 
																	if($rowRequisition['organization_id']=="0")
																	{
																		echo "No Organization";
																	}
																	else
																	{
																		$organizationDetailsQuery = mysqli_query($conn,"select * from organization_master where organization_id='".$rowRequisition['organization_id']."'");
																		$organizationDetailsrow = mysqli_fetch_assoc($organizationDetailsQuery);

																		echo $organizationDetailsrow['organization_name'];
																	}
																?>
															</td>
															<td class="product-action">
																<input type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#modalActionRequisition<?php echo $counter;?>" value="Action">
																<div class="modal fade" id="modalActionRequisition<?php echo $counter;?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
																	<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
																		<div class="modal-content">
																			<div class="modal-header">
																				<h5 class="modal-title" id="exampleModalLabel">Action Details</h5>
																				<button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">&times;</span> </button>
																			</div>
																			<div class="modal-body">
																				<form>
																					<div class="row">
																						<div class="col-6">
																							<div class="form-group row">
																								<div class="col-md-4">
																									<span>Action</span>
																								</div>
																								<div class="col-md-8">
																									<select id="actionRequisition<?php echo $counter;?>" class="form-control"> 
																										<option value="1">Approve</option>
																										<option value="2">Decline</option>
																									</select>
																								</div>
																							</div>
																						</div>
																						<div class="col-6">
																							<div class="form-group row">
																								<div class="col-md-4">
																									<span>Organization</span>
																								</div>
																								<div class="col-md-8">
																									<select id="organizationRequisition<?php echo $counter;?>" class="form-control">
																										<option value="">-- Select Organization --</option>
																										<?php
																											if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
																											{
																												$selectOrganization = mysqli_query($conn,"select * from organization_master where status='1'");
																											}
																											else
																											{
																												$selectOrganization = mysqli_query($conn,"select * from organization_master where status='1' and dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
																											}
																											
																											while($rowOrganization = mysqli_fetch_array($selectOrganization))
																											{
																												if($rowOrganization['organization_id']==$rowRequisition['organization_id'])
																												{
																										?>	
																											<option value="<?php echo $rowOrganization['organization_id'];?>" selected><?php echo $rowOrganization['organization_name'];?></option>
																										<?php
																												}
																												else
																												{
																										?>	
																											<option value="<?php echo $rowOrganization['organization_id'];?>"><?php echo $rowOrganization['organization_name'];?></option>
																										<?php
																												}
																											}
																										?>
																									</select>
																								</div>
																							</div>
																						</div>
																					</div>
																					<div class="row">
																						<div class="col-12">
																							<div class="form-group row">
																								<div class="col-md-2">
																									<span>Select For</span>
																								</div>
																								<div class="col-md-10">
																									<select id="selectType<?php echo $counter;?>" class="form-control" onchange="getSelectForGroup(<?php echo $counter;?>);">
																										<option value="" <?php if($rowRequisition['requisition_type']==""){echo "selected";} ?>>Select For</option>
																										<option value="Service" <?php if($rowRequisition['requisition_type']=="Service"){echo "selected";} ?>>Service</option>
																										<option value="Order" <?php if($rowRequisition['requisition_type']=="Order"){echo "selected";} ?>>Order</option>
																									</select>
																								</div>
																							</div>
																						</div>
																					</div>
																					<div class="row">
																						<div class="col-6">
																							<div class="form-group row">
																								<div class="col-md-4">
																									<span>Service/Order Group</span>
																								</div>
																								<div class="col-md-8">
																									<select id="selectServiceOrderGroup<?php echo $counter;?>" class="form-control" onchange="getSelectServiceOrder(<?php echo $counter;?>);">
																									
																									</select>
																								</div>
																							</div>
																						</div>
																						<div class="col-6">
																							<div class="form-group row">
																								<div class="col-md-4">
																									<span>Select Service/Order</span>
																								</div>
																								<div class="col-md-8">
																									<select id="selectServiceOrder<?php echo $counter;?>" class="form-control">

																									</select>
																								</div>
																							</div>
																						</div>
																					</div>
																					<div class="row">
																						<div class="col-6">
																							<div class="form-group row">
																								<div class="col-md-4">
																									<span>Select Dedicated Manager</span>
																								</div>
																								<div class="col-md-8">
																									<select id="selectDedicatedManager<?php echo $counter;?>" class="form-control">
																									<option value="">Select Dedicated Manager</option>
																										<?php
																											$selectManager=mysqli_query($conn,"select * from user_table where status='ACTIVE'");
																											while($rowManager = mysqli_fetch_array($selectManager))
																											{
																												if($rowManager['user_id']==$rowRequisition['dedicated_manager'])
																												{
																										?>	
																											<option value="<?php echo $rowManager['user_id'];?>" selected><?php echo $rowManager['first_name']." ".$rowManager['middle_name']." ".$rowManager['last_name'];?></option>
																										<?php
																												}
																												else
																												{
																										?>	
																											<option value="<?php echo $rowManager['user_id'];?>"><?php echo $rowManager['first_name']." ".$rowManager['middle_name']." ".$rowManager['last_name'];?></option>
																										<?php
																												}
																											}
																										?>
																									</select>
																								</div>
																							</div>
																						</div>
																					</div>
																					<div class="row">
																						<div class="col-12">
																							<div class="form-group row">
																								<div class="col-md-2">
																									<span>Remarks</span>
																								</div>
																								<div class="col-md-10">
																									<textarea id="remarksRequisition<?php echo $counter;?>" class="form-control" placeholder="Remarks"></textarea>
																								</div>
																							</div>
																						</div>
																					</div>
																				</form>
																			</div>
																			<div class="modal-footer">
																				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
																				<button type="button" class="btn btn-primary" onclick="takeRequisitionAction(<?php echo $counter;?>);">Complete Action</button>
																			</div>
																		</div>
																	</div>
																</div>
															</td>
														</tr>
													<?php
															$counter++;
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
		<footer class="footer footer-static footer-light">
			<p class="clearfix blue-grey lighten-2 mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019<a class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent,</a>All rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafted & Made with<i class="feather icon-heart pink"></i></span>
				<button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button>
			</p>
		</footer>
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
			function takeRequisitionAction(x)
			{
				var errReturn = 1;
				requisitionValue = document.getElementById("requisitionValue"+x).value;
				organizationRequisition = document.getElementById("organizationRequisition"+x).value;
				selectType = document.getElementById("selectType"+x).value;
				selectServiceOrderGroup = document.getElementById("selectServiceOrderGroup"+x).value;
				selectServiceOrder = document.getElementById("selectServiceOrder"+x).value;
				actionRequisition =document.getElementById("actionRequisition"+x).value;
				selectDedicatedManager = document.getElementById("selectDedicatedManager"+x).value;
				remarksRequisition = document.getElementById("remarksRequisition"+x).value;
				
				if(confirm("Are You Sure You Want To Confirm This Action?"))
				{
					if(actionRequisition==1)
					{
						if(selectDedicatedManager=="")
						{
							alert("Select Dedicated Manager Before Submit...");
							errReturn = 0;
							return;
						}
					}
					if(errReturn==1)
					{
						var datastring="actionRequisition="+actionRequisition+"&organizationRequisition="+organizationRequisition+"&selectType="+selectType+"&selectServiceOrderGroup="+selectServiceOrderGroup+"&selectServiceOrder="+selectServiceOrder+"&selectDedicatedManager="+selectDedicatedManager+"&organizationRequisition="+organizationRequisition+"&remarksRequisition="+remarksRequisition+"&counter="+requisitionValue;
						$.ajax({
							type: "POST",
							url: 'backendFilesFolders/takeRequisitionAction',
							catch:false,
							data:datastring,
							success: function(result)
							{
								str1=result;
								str1=str1.trim();
								
								if(!(str1.localeCompare("1")))
								{
									alert("Action Taken Successfully !!!");
									location.reload();
								}
								else 
								{
									alert("Database error "+result+" !!!");
									return;
								}
							}
						});
					}
				}
			}
			function getSelectForGroup(x)
			{
				selectType = document.getElementById('selectType'+x).value;

				if(selectType!="")
				{
					var datastring="statusRole=selectServiceOrderGroup&selectType="+selectType;
					$.ajax({
						type: "POST",
						url: 'backendFilesFolders/getSelectForGroup',
						catch:false,
						data:datastring,
						success: function(result)
						{
							document.getElementById('selectServiceOrderGroup'+x).innerHTML = result;
						}
					});
				}
			}
			function getSelectServiceOrder(x)
			{
				selectType = document.getElementById('selectType'+x).value;
				selectServiceOrderGroup = document.getElementById('selectServiceOrderGroup'+x).value;

				if(selectType!="")
				{
					var datastring="statusRole=selectServiceOrder&selectType="+selectType+"&selectServiceOrderGroup="+selectServiceOrderGroup;
					$.ajax({
						type: "POST",
						url: 'backendFilesFolders/getSelectForGroup',
						catch:false,
						data:datastring,
						success: function(result)
						{
							document.getElementById('selectServiceOrder'+x).innerHTML = result;
						}
					});
				}
			}
		</script>
	</body>
</html>
<?php
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		} 
	}
?>