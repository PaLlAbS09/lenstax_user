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
		if(in_array(6, $user_roles))
		{
			$mainPageName = "Service Master";
			$subPageName = "Service Management";
?> 
<!DOCTYPE html> 
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Service Master | Lenstax</title>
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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
		<script>
			function addNewService()
			{
				document.getElementById("addNewServiceButton").style.display = "none";
				document.getElementById("loadingAddNewServiceButton").style.display = "block";
				
				selectServiceGroup=document.getElementById("selectServiceGroup").value;
				selectServicePeriod=document.getElementById("selectServicePeriod").value;
				selectServicePriority=document.getElementById("selectServicePriority").value;
				serviceDueDate=document.getElementById("serviceDueDate").value;
				serviceName=document.getElementById("serviceName").value;
				serviceName = serviceName.replace("&","~");
				
				if(selectServiceGroup=="")
				{
					alert("Please Select Service Group Name Befor Submit");
					document.getElementById("addNewServiceButton").style.display = "block";
					document.getElementById("loadingAddNewServiceButton").style.display = "none";
					return;
				}
				else if(selectServicePeriod=="")
				{
					alert("Please Select Service Period Befor Submit");
					document.getElementById("addNewServiceButton").style.display = "block";
					document.getElementById("loadingAddNewServiceButton").style.display = "none";
					return;
				}
				else if(selectServicePriority=="")
				{
					alert("Please Select Service Priority Befor Submit");
					document.getElementById("addNewServiceButton").style.display = "block";
					document.getElementById("loadingAddNewServiceButton").style.display = "none";
					return;
				}
				else if(serviceName=="")
				{
					alert("Please Provide Service Name Befor Submit");
					document.getElementById("addNewServiceButton").style.display = "block";
					document.getElementById("loadingAddNewServiceButton").style.display = "none";
					return;
				}
				else if(serviceDueDate=="")
				{
					alert("Please Provide Service Due Date Befor Submit");
					document.getElementById("addNewServiceButton").style.display = "block";
					document.getElementById("loadingAddNewServiceButton").style.display = "none";
					return;
				}
				else
				{
					var datastring="selectServiceGroup="+selectServiceGroup+"&selectServicePeriod="+selectServicePeriod+"&selectServicePriority="+selectServicePriority+"&serviceDueDate="+serviceDueDate+"&serviceName="+serviceName+"&role=serviceAdd";
					$.ajax({
						url: "backendFilesFolders/serviceMasterBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Service Added Successfully !!!");
								location.reload();
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Service Added Already !!!");
								document.getElementById("addNewServiceButton").style.display = "block";
								document.getElementById("loadingAddNewServiceButton").style.display = "none";
								return;
							}
							else
							{
								alert("Database error "+result+" !!!");
								document.getElementById("addNewServiceButton").style.display = "block";
								document.getElementById("loadingAddNewServiceButton").style.display = "none";
								return;
							}
						}
					});
				}
			} 
			function editService(x)
			{
				document.getElementById("editServiceButton"+x).style.display = "none";
				document.getElementById("loadingEditServiceButton"+x).style.display = "block";
				
				valueIdService=document.getElementById("valueIdService"+x).value;
				selectServiceGroup=document.getElementById("selectServiceGroup"+x).value;
				selectServicePeriod=document.getElementById("selectServicePeriod"+x).value;
				selectServicePriority=document.getElementById("selectServicePriority"+x).value;
				serviceDueDate=document.getElementById("serviceDueDate"+x).value;
				serviceName=document.getElementById("serviceName"+x).value;
				serviceName = serviceName.replace("&","~");
				
				if(selectServiceGroup=="")
				{
					alert("Please Select Service Group Name Befor Submit");
					document.getElementById("editServiceButton"+x).style.display = "block";
					document.getElementById("loadingEditServiceButton"+x).style.display = "none";
					return;
				}
				else if(selectServicePeriod=="")
				{
					alert("Please Select Service Period Name Befor Submit");
					document.getElementById("editServiceButton"+x).style.display = "block";
					document.getElementById("loadingEditServiceButton"+x).style.display = "none";
					return;
				}
				else if(serviceName=="")
				{
					alert("Please Provide Service Name Befor Submit");
					document.getElementById("editServiceButton"+x).style.display = "block";
					document.getElementById("loadingEditServiceButton"+x).style.display = "none";
					return;
				}
				else if(serviceDueDate=="")
				{
					alert("Please Provide Service Due Date Befor Submit");
					document.getElementById("addNewServiceButton").style.display = "block";
					document.getElementById("loadingAddNewServiceButton").style.display = "none";
					return;
				}
				else
				{
					var datastring="selectServiceGroup="+selectServiceGroup+"&selectServicePeriod="+selectServicePeriod+"&selectServicePriority="+selectServicePriority+"&serviceName="+serviceName+"&serviceDueDate="+serviceDueDate+"&role=serviceUpdate&valueIdService="+valueIdService;
					$.ajax({
						url: "backendFilesFolders/serviceMasterBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Service Updated Successfully !!!");
								location.reload();
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Service Added Already !!!");
								document.getElementById("editServiceButton"+x).style.display = "block";
								document.getElementById("loadingEditServiceButton"+x).style.display = "none";
								return;
							}
							else
							{
								alert("Database error "+result+" !!!");
								document.getElementById("editServiceButton"+x).style.display = "block";
								document.getElementById("loadingEditServiceButton"+x).style.display = "none";
								return;
							}
						}
					});
				}
			}
		</script>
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
										<h4 class="card-title">Service Details</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<button class="btn btn-primary mb-2" data-toggle="modal" data-target="#addNewServiceModal"><i class="feather icon-plus"></i>&nbsp; Add new record</button>
											<div class="modal fade text-left" id="addNewServiceModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
												<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h4 class="modal-title" id="myModalLabel17">Add Service</h4>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
															</button>
														</div>
														<div class="modal-body">
															<div class="row">
																<div class="col-6">
																	<div class="form-group row">
																		<div class="col-md-4">
																			<span>Service Group</span>
																		</div>
																		<div class="col-md-8">
																			<select id="selectServiceGroup" class="form-control">
																			<?php
																				$selectGroupName = mysqli_query($conn,"select * from service_group_master order by service_group_name asc");
																				while($rowServiceGroupName = mysqli_fetch_array($selectGroupName))
																				{
																			?>
																				<option value="<?php echo $rowServiceGroupName['id'];?>"><?php echo $rowServiceGroupName['service_group_name'];?></option>
																			<?php
																				}
																			?>
																			</select>
																		</div>
																	</div>
																</div>
																<div class="col-6">
																	<div class="form-group row">
																		<div class="col-md-4">
																			<span>Service Period</span>
																		</div>
																		<div class="col-md-8">
																			<select id="selectServicePeriod" class="form-control">
																				<option value="">Select Service Period</option>
																				<option value="1">Monthly</option>
																				<option value="2">Quarterly</option>
																				<option value="3">Half-Yearly</option>
																				<option value="4">Yearly</option>
																			</select>
																		</div>
																	</div>
																</div>
																<div class="col-6">
																	<div class="form-group row">
																		<div class="col-md-4">
																			<span>Service Priority</span>
																		</div>
																		<div class="col-md-8">
																			<select id="selectServicePriority" class="form-control">
																				<option value="">Select Service Priority</option> 
																				<option value="1">Compulsory</option>
																				<option value="2">Optional</option>
																			</select>
																		</div>
																	</div>
																</div>
																<div class="col-6">
																	<div class="form-group row">
																		<div class="col-md-4">
																			<span>Service Name</span>
																		</div>
																		<div class="col-md-8">
																			<input type="text" id="serviceName" class="form-control" name="serviceName" placeholder="Service Name">
																		</div>
																	</div>
																</div>
																<div class="col-6">
																	<div class="form-group row">
																		<div class="col-md-4">
																			<span>Service Due Date (e.i. <?php echo date("Y-m-d");?>)</span>
																		</div>
																		<div class="col-md-8">
																			<input type="text" id="serviceDueDate" class="form-control" name="serviceDueDate" placeholder="Service Due Date"> 
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="modal-footer">
															<button type="button" onclick="addNewService();" id="addNewServiceButton" class="btn btn-primary mr-1 mb-1">Add Service</button>
															<button style="display:none;" id="loadingAddNewServiceButton" class="btn btn-danger mb-1" type="button" disabled>
																<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																Loading...
															</button>
														</div>
													</div>
												</div>
											</div>
											<div class="table-responsive">
												<table class="table table-bordered zero-configuration">
													<thead>
														<tr>
															<th>ID</th>
															<th>Group</th>
															<th>Period</th>
															<th>Name</th>
															<th>Due Date Status</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$counter = 1;
														$service = mysqli_query($conn,"select * from service_master order by service_name");
														while($rowService = mysqli_fetch_array($service))
														{
													?> 
														<tr class="dark-Text">
															<td><?php echo $rowService['id'];?></td>
															<td>
															<?php
																$selectGroupName = mysqli_query($conn,"select * from service_group_master where id='".$rowService['service_group']."'");
																$rowServiceGroupName = mysqli_fetch_array($selectGroupName);
																echo $rowServiceGroupName['service_group_name'];
															?>
															</td>
															<td>
																<?php 
																	if($rowService['service_period']==1)
																	{
																		echo "Monthly";
																	}
																	else if($rowService['service_period']==2)
																	{
																		echo "Quarterly";
																	}
																	else if($rowService['service_period']==3)
																	{
																		echo "Half-Yearly";
																	}
																	else if($rowService['service_period']==4)
																	{
																		echo "Yearly";
																	}
																	else
																	{
																		echo "Not Selected";
																	}
																?>																	
															</td> 
															<td><?php echo $rowService['service_name'];?></td>
															<td>
																<div class="custom-control custom-switch switch-lg custom-switch-success mr-2 mb-1">
					                                                <input type="checkbox" class="custom-control-input" onchange="updateStatus(<?php echo $counter;?>);" id="customSwitch<?php echo $counter;?>" <?php if($rowService['service_due_date_status']==1){echo "checked";}?>>
					                                                <label class="custom-control-label" for="customSwitch<?php echo $counter;?>">
					                                                    <span class="switch-text-left">Active</span>
					                                                    <span class="switch-text-right">Inactive</span>
					                                                </label>
					                                            </div>
															</td>
															<td>
																<button class="btn btn-success mb-2" data-toggle="modal" data-target="#editServiceModal<?php echo $counter;?>">Update</button>
																<div class="modal fade text-left" id="editServiceModal<?php echo $counter;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
																	<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
																		<div class="modal-content">
																			<div class="modal-header">
																				<h4 class="modal-title" id="myModalLabel17">Edit Service</h4>
																				<input type="hidden" value="<?php echo $function->dataEncryption($rowService['id']);?>" id="valueIdService<?php echo $counter;?>">
																				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																					<span aria-hidden="true">&times;</span>
																				</button>
																			</div>
																			<div class="modal-body">
																				<div class="row">
																					<div class="col-6">
																						<div class="form-group row">
																							<div class="col-md-4">
																								<span>Service Group</span> 
																							</div>
																							<div class="col-md-8">
																								<select id="selectServiceGroup<?php echo $counter;?>" class="form-control">
																								<?php
																									$selectGroupName = mysqli_query($conn,"select * from service_group_master order by service_group_name asc");
																									while($rowServiceGroupName = mysqli_fetch_array($selectGroupName))
																									{
																										if($rowServiceGroupName['id']==$rowService['service_group'])
																										{
																								?>
																									<option value="<?php echo $rowServiceGroupName['id'];?>" selected><?php echo $rowServiceGroupName['service_group_name'];?></option>
																								<?php
																										}
																										else
																										{
																								?>
																									<option value="<?php echo $rowServiceGroupName['id'];?>"><?php echo $rowServiceGroupName['service_group_name'];?></option>
																								<?php
																										}
																									}
																								?>
																								</select>
																							</div>
																						</div>
																					</div>
																					<div class="col-6">
																						<div class="form-group row">
																							<div class="col-md-4">
																								<span>Service Period</span>
																							</div>
																							<div class="col-md-8">
																								<select id="selectServicePeriod<?php echo $counter;?>" class="form-control">
																									<option value="">Select Service Period</option>
																									<option value="1" <?php if($rowService['service_period']=="1"){echo "selected";}?>>Monthly</option>
																									<option value="2" <?php if($rowService['service_period']=="2"){echo "selected";}?>>Quarterly</option>
																									<option value="3" <?php if($rowService['service_period']=="3"){echo "selected";}?>>Half-Yearly</option>
																									<option value="4" <?php if($rowService['service_period']=="4"){echo "selected";}?>>Yearly</option>
																								</select>
																							</div>
																						</div>
																					</div>
																					<div class="col-6">
																						<div class="form-group row">
																							<div class="col-md-4">
																								<span>Service Priority</span>
																							</div>
																							<div class="col-md-8">
																								<select id="selectServicePriority<?php echo $counter;?>" class="form-control">
																									<option value="">Select Service Priority</option>
																									<option value="1" <?php if($rowService['service_priority']=="1"){echo "selected";}?>>Compulsory</option> 
																									<option value="2" <?php if($rowService['service_priority']=="2"){echo "selected";}?>>Optional</option>
																								</select>
																							</div>
																						</div>
																					</div> 
																					<div class="col-6">
																						<div class="form-group row">
																							<div class="col-md-4">
																								<span>Service Name</span>
																							</div>
																							<div class="col-md-8">
																								<input type="text" id="serviceName<?php echo $counter;?>" value="<?php echo $rowService['service_name'];?>" class="form-control" name="serviceName" placeholder="Service Name">
																							</div>
																						</div>
																					</div>
																					<div class="col-6">
																						<div class="form-group row">
																							<div class="col-md-4">
																								<span>Service Due Date (e.i. <?php echo date("Y-m-d");?>)</span>
																							</div>
																							<div class="col-md-8">
																								<input type="text" id="serviceDueDate<?php echo $counter;?>" value="<?php echo $rowService['service_due_date'];?>" class="form-control" name="serviceDueDate" placeholder="Service Due Date">
																							</div>
																						</div>
																					</div>
																				</div>
																			</div>
																			<div class="modal-footer">
																				<button type="button" onclick="editService(<?php echo $counter;?>);" id="editServiceButton<?php echo $counter;?>" class="btn btn-primary mr-1 mb-1">Edit Service</button>
																				<button style="display:none;" id="loadingEditServiceButton<?php echo $counter;?>" class="btn btn-danger mb-1" type="button" disabled>
																					<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																					Loading...
																				</button>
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
													<tfoot>
														<tr>
															<th>ID</th>
															<th>Group</th>
															<th>Period</th>
															<th>Name</th>
															<th>Action</th>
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
				</div>
			</div>
		</div>
		<div class="sidenav-overlay"></div>
		<div class="drag-target"></div>
		<footer class="footer footer-static footer-light">
			<p class="clearfix blue-grey lighten-2 mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019<a class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent,</a>All rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafte & Made with<i class="feather icon-heart pink"></i></span> <button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button></p>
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
		<script src="app-assets/js/scripts/modal/components-modal.js"></script>
		<script>
			$(document).ready(function() {
				// This moves the modal to the body element, which fixes the issue where the modal backdrop covers the modal.
				$('.modal').on('show.bs.modal', function () {
					$(this).appendTo('body');
				});
			});
		</script>
		<script type="text/javascript">
			function updateStatus(x)
			{
				valueId = document.getElementById("valueIdService"+x).value;
				customSwitch = document.getElementById("customSwitch"+x);
				if(confirm("Are You sure You Want To Update The Status ???"))
				{
					if (customSwitch.checked == true)
					{
					    var datastring = "statusRole=activeServiceDueDate&valueId="+valueId;
				  	} 
				  	else 
				  	{
					    var datastring = "statusRole=inactiveServiceDueDate&valueId="+valueId;
				  	}
				  	$.ajax({
						type: 'POST',
						url: 'backendFilesFolders/serviceMasterBackend',
						data: datastring,
						success: function (result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Status Updated Successfully !!!");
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