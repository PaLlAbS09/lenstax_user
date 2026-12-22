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
    	if(in_array(48, $user_roles))
		{		
			$mainPageName = "Schedule Management";
			$subPageName = "List Schedule"; 
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>List Schedule | Lenstax</title>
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
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card"> 
									<div class="card-header">
										<h4 class="card-title">List Schedule</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table zero-configuration" id="customer_table">
													<thead>
														<tr>
														<?php 
															if($_SESSION['userDataLenstaxCrm']['user_role']==1)
															{
														?>
															<th>User</th>
														<?php
															}
														?>
															<th>Schedule Date</th>
															<th>Remarks</th>
															<th>Submit Date Time</th>
															<th>Modify Date Time</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$counter = 1;
														$today = date("Y-m-d");
														if($_SESSION['userDataLenstaxCrm']['user_role']==1)
														{
															$selectSchedule = mysqli_query($conn,"select * from schedule_details");
														}
														else
														{
															$selectSchedule = mysqli_query($conn,"select * from schedule_details where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
														}
														if (mysqli_num_rows($selectSchedule)>0) 
														{
															while($rowSchedule = mysqli_fetch_assoc($selectSchedule)) 
															{ 
																$previousDate = date("Y-m-d",strtotime('-1 day'));
													?>
														<tr>
														<?php 
															if($_SESSION['userDataLenstaxCrm']['user_role']==1)
															{
														?>
															<td>
															<?php
																$selectUser = mysqli_query($conn,"select first_name,middle_name,last_name from user_table where user_id='".$rowSchedule['user_id']."'");
																$rowUser = mysqli_fetch_array($selectUser);
																echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];
															?>
															</td>
														<?php
															}
														?>
															<td><?php echo $rowSchedule['schedule_date']; ?></td>
															<td><?php echo $rowSchedule['schedule_remarks']; ?></td>
															<td><?php echo $rowSchedule['schedule_submit_date_time']; ?></td>
															<td><?php echo $rowSchedule['schedule_modify_date_time']; ?></td>
															<td class="product-action">
															<?php 
																/*if($rowSchedule['status']==0 && $previousDate==$rowSchedule['schedule_date'])
																{*/
															?>
																<div class="btn-group">
																	<div class="dropdown">
																		<button class="btn bg-gradient-primary dropdown-toggle mr-1 mb-1 waves-effect waves-light" type="button" id="dropdownMenuButton101" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
																			Action
																		</button>
																		<div class="dropdown-menu" aria-labelledby="dropdownMenuButton101" x-placement="bottom-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
																			<a class="dropdown-item" data-toggle="modal" data-target="#addWorkModal<?php echo $counter;?>">Add Work</a>
																			<a class="dropdown-item" data-toggle="modal" data-target="#updateWorkModal<?php echo $counter;?>">Update Work</a> 
																		</div>
																	</div>
																</div>
																<div class="modal fade" id="addWorkModal<?php echo $counter;?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
																	<div class="modal-dialog" role="document">
																		<div class="modal-content">
																			<div class="modal-header">
																				<h5 class="modal-title" id="exampleModalLabel">Add Work</h5>
																				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																					<span aria-hidden="true">&times;</span>
																				</button>
																			</div>
																			<div class="modal-body">
																				<form>
																					<div class="form-group">
																						<label for="recipient-name" class="col-form-label">Select Option:</label>
																						<select id="organizationId" name="organizationId<?php echo $counter;?>" class="form-control">
																							<option value="">Select Option</option>
																							<option value="0">Others</option>
																						<?php 
																							$selectOrganization = mysqli_query($conn,"select organization_id,organization_name from organization_master where status='1'");
																							while($rowOrganization = mysqli_fetch_array($selectOrganization))
																							{
																						?>
																							<option value="<?php echo $rowOrganization['organization_id'];?>"><?php echo $rowOrganization['organization_name'];?></option>
																						<?php
																							}
																						?>
																						</select>
																					</div>
																					<div class="form-group">
																						<label for="message-text" class="col-form-label">Description:</label>
																						<textarea class="form-control" id="description<?php echo $counter;?>"></textarea>
																					</div>
																				</form>
																			</div>
																			<div class="modal-footer">
																				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
																				<button type="button" class="btn btn-primary" onclick="addNewRow();">Add New Row</button>
																			</div>
																			<script>
																				function addNewRow()
																				{
																					organizationId=document.getElementById("organizationId").value;
																					description=document.getElementById("description").value;

																					description = description.replaceAll("&","~");
																					
																					if(organizationId=="")
																					{
																						alert("Please Select Option Before Submit");
																						return;
																					}								
																					else if(description=="")
																					{
																						alert("Please Add Description Before Submit");
																						return;
																					}
																					else
																					{
																						var datastring = "organizationId="+organizationId+"&description="+description+"&role=addNewRow"; 
																						$.ajax({
																							type: 'POST',
																							url: 'backendFilesFolders/addNewScheduleRowBackend',
																							data: datastring,
																							success: function(result)
																							{
																								alert(result);
																							}	
																						});
																					}
																				}
																			</script>
																		</div>
																	</div>
																</div>
															<?php
																/*}*/
															?>
															</td>
														</tr>
													<?php 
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
		<script>
			function updateWorkingActiveStatusAgent(x)
			{
			    if(confirm("Want to Deactivate The Agent?"))
			    {
					var datastring="status=activeAgent&agentId="+x;
					$.ajax({
						url: "backendFilesFolders/updateStatusAgent",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
							location.reload();
						}
					});
			    }
			}
			function updateWorkingInctiveStatusAgent(x)
			{
			    if(confirm("Want to Activate The Agent?"))
			    {
					var datastring="status=inactiveAgent&agentId="+x;
					$.ajax({
						url: "backendFilesFolders/updateStatusAgent",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
							location.reload();
						}
					});
			    }
			}
			function updateLoginActiveStatusAgent(x)
			{
			    if(confirm("Want to Deactivate LogIn Status of The Agent?"))
			    {
					var datastring="status=loginActiveAgent&agentId="+x;
					$.ajax({
						url: "backendFilesFolders/updateStatusAgent",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
							location.reload();
						}
					});
			    }
			}
			function updateLoginInactiveStatusAgent(x)
			{
			    if(confirm("Want to Activate LogIn Status of The Agent"))
			    {
					var datastring="status=loginInactiveAgent&agentId="+x;
					$.ajax({
						url: "backendFilesFolders/updateStatusAgent",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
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
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		}
	}
?> 