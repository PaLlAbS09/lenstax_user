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
		$mainPageName = "Lead Master";
		$subPageName = "Lead Detais View"; 
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Lead Details View | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/pages/app-user.css">
		<link rel="stylesheet" type="text/css" href="assets/css/style.css">
	</head>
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
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
		<?php include 'base/header.php'; ?>
		<?php include 'base/menubar.php'; ?>
		<div class="app-content content">
			<div class="content-overlay"></div>
			<div class="header-navbar-shadow"></div>
			<div class="content-wrapper">
				<?php include 'base/breadcrumb.php'; ?>
				<div class="content-body">
					<section class="page-users-view"> 
					<?php 
						$selectLeadDetails = mysqli_query($conn,"select * from new_lead where lead_id='".$function->dataDecryption($_GET['value'])."'");
						$rowLeadDetails = mysqli_fetch_array($selectLeadDetails);
					?> 
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<div class="card-title">Lead Details</div>
									</div>
									<div class="card-body">
										<div class="row">
											<div class="users-view-image">
												<img src="https://lenstax.com/images/logo.png" class="users-avatar-shadow w-100 rounded mb-2 pr-2 ml-1" alt="avatar">
											</div>
											<div class="col-12 col-sm-9 col-md-6 col-lg-5">
												<table>
													<tr>
														<td class="font-weight-bold">Lead ID :&nbsp;&nbsp;</td>
														<td>#<?php echo $rowLeadDetails['lead_id'];?><input type="hidden" value="<?php echo $_GET['value'];?>" id="leadId"></td>
													</tr>
													<tr>
														<td class="font-weight-bold">Lead Name :&nbsp;&nbsp;</td>
														<td><?php echo $rowLeadDetails['first_name']." ".$rowLeadDetails['middle_name']." ".$rowLeadDetails['last_name'];?></td>
													</tr>
													<tr>
														<td class="font-weight-bold">Lead Contact :&nbsp;&nbsp;</td>
														<td><?php echo $rowLeadDetails['contact'];?></td>
													</tr>
													<tr>
														<td class="font-weight-bold">Lead Email :&nbsp;&nbsp;</td>
														<td><?php echo $rowLeadDetails['email_id'];?></td>
													</tr>
												</table>
											</div>
											<div class="col-12 col-md-12 col-lg-5">
												<table class="ml-0 ml-sm-0 ml-lg-0">
													<tr>
														<td class="font-weight-bold">Occupation :&nbsp;&nbsp;</td>
														<td>
														<?php
															$resultNB = mysqli_query($conn,"select * from occupation_details where id='".$rowLeadDetails['occupation_details']."'");
															$rowNB = mysqli_fetch_array($resultNB);
															echo $rowNB['occupation_name'];
														?>
														</td>
													</tr>
													<tr>
														<td class="font-weight-bold">Nature Of Business :&nbsp;&nbsp;</td>
														<td><?php echo $rowLeadDetails['nature_of_business'];?></td>
													</tr>
													<tr>
														<td class="font-weight-bold">Organisation Type :&nbsp;&nbsp;</td>
														<td><?php echo $rowLeadDetails['organisation_type'];?></td>
													</tr>
													<tr>
														<td class="font-weight-bold">Assigned Expert :&nbsp;&nbsp;</td>
														<td>
														<?php
															$resultAssignExpert = mysqli_query($conn,"select * from user_table where user_id='".$rowLeadDetails['assign_expart']."'");
															$rowAssignExpert = mysqli_fetch_array($resultAssignExpert);
															echo $rowAssignExpert['first_name']." ".$rowAssignExpert['middle_name']." ".$rowAssignExeart['last_name'];
														?>
														</td>
													</tr>
													<tr>
														<td class="font-weight-bold">Status :&nbsp;&nbsp;</td>
														<td><?php echo $rowLeadDetails['status'];?></td>
													</tr>
												</table>
											</div>
											<div class="col-12">
												<button class="btn btn-primary mr-1" onclick="editModal();"><i class="feather icon-edit"></i> Update Details</button>
												<button class="btn btn-success mr-1" onclick="followUpModal();"><i class="feather icon-plus"></i> Follow-up Details</button>
											</div>
											<div class="modal fade" id="updateServiceModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
												<div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h5 class="modal-title" id="exampleModalScrollableTitle">Update Details</h5>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
															</button>
														</div> 
														<div class="modal-body">
															<form action="backendFilesFolders/editLeadDetailsBackend" id="leadDetailsForm" method="POST">
																<div class="row">
																	<input type="hidden" value="<?php echo $_GET['value'];?>" name="leadId">
																	<div class="form-group col-md-4">
																		<label>First Name</label>
																		<input type="text" id="leadFirstName" name="leadFirstName" value="<?php echo $rowLeadDetails['first_name'];?>" class="form-control">
																	</div>
																	<div class="form-group col-md-4">
																		<label>Middle Name</label>
																		<input type="text" id="leadMiddleName" name="leadMiddleName" value="<?php echo $rowLeadDetails['middle_name'];?>" class="form-control">
																	</div>
																	<div class="form-group col-md-4">
																		<label>Last Name</label>
																		<input type="text" id="leadLastName" name="leadLastName" value="<?php echo $rowLeadDetails['last_name'];?>" class="form-control">
																	</div>
																	<div class="form-group col-md-8">
																		<label>Address</label>
																		<textarea id="leadAddress" name="leadAddress" class="form-control"><?php echo $rowLeadDetails['address'];?></textarea>
																	</div>
																	<div class="form-group col-md-4">
																		<label>District</label>
																		<select class="form-control" id="leadDistrict" name="leadDistrict">
																	<?php
																		$selectDistrict = mysqli_query($conn, "SELECT * FROM district_details order by district_name");
																		while($rowDistrict = mysqli_fetch_assoc($selectDistrict))
																		{
																			if($rowDistrict['district_id']==$rowLeadDetails['district_id'])
																			{
																	?>
																			<option value="<?php echo $rowDistrict['district_id'];?>" selected><?php echo $rowDistrict['district_name'];?></option>
																	<?php
																			}
																			else
																			{
																	?>
																			<option value="<?php echo $rowDistrict['district_id'];?>"><?php echo $rowDistrict['district_name'];?></option>
																	<?php
																			}
																		}
																	?>
																		</select>
																	</div>
																	<div class="form-group col-md-4">
																		<label>Sub Location</label>
																		<select class="form-control" id="leadSubLocation" name="leadSubLocation">
																	<?php
																		$selectSubLocation = mysqli_query($conn, "SELECT * FROM sub_location_details order by sub_location_name");
																		while($rowSubLocation = mysqli_fetch_assoc($selectSubLocation))
																		{
																	?>
																			<option value="<?php echo $rowSubLocation['sub_location_id'];?>" <?php if($rowSubLocation['sub_location_id']==$rowLeadDetails['sub_location_id']){echo "selected";}?>><?php echo $rowSubLocation['sub_location_name'];?></option>
																	<?php
																		}
																	?>
																		</select>
																	</div>
																	<div class="form-group col-md-4">
																		<label>Contact</label>
																		<input type="text" id="leadContact" name="leadContact" value="<?php echo $rowLeadDetails['contact'];?>" class="form-control">
																	</div>
																	<div class="form-group col-md-4">
																		<label>E-Mail ID</label>
																		<input type="email" id="leadEmail" name="leadEmail" value="<?php echo $rowLeadDetails['email_id'];?>" class="form-control">
																	</div>
																	<div class="form-group col-md-4">
																		<label>Occupation</label>
																		<select class="form-control" id="leadOccupation" name="leadOccupation">
																	<?php
																		$selectOccupation = mysqli_query($conn, "SELECT * FROM occupation_details order by occupation_name");
																		while($rowOccupation = mysqli_fetch_assoc($selectOccupation))
																		{
																			if($rowOccupation['id']==$rowLeadDetails['occupation_details'])
																			{
																	?>
																			<option value="<?php echo $rowOccupation['id'];?>" selected><?php echo $rowOccupation['occupation_name'];?></option>
																	<?php
																			}
																			else
																			{
																	?>
																			<option value="<?php echo $rowOccupation['id'];?>"><?php echo $rowOccupation['occupation_name'];?></option>
																	<?php
																			}
																		}
																	?>
																		</select>
																	</div>
																	<div class="form-group col-md-4">
																		<label>Lead Source</label>
																		<select class="form-control" id="leadSource" name="leadSource">
																	<?php
																		$selectSource = mysqli_query($conn, "SELECT * FROM lead_source_details order by lead_source");
																		while($rowSource = mysqli_fetch_assoc($selectSource))
																		{
																	?>
																			<option value="<?php echo $rowSource['id'];?>" <?php if($rowSource['id']==$rowLeadDetails['lead_source_id']){echo "selected";}?>><?php echo $rowSource['lead_source'];?></option>
																	<?php
																		}
																	?>
																		</select>
																	</div>
																	<div class="form-group col-md-4">
																		<label>Nature Of Business</label>
																		<input type="text" id="leadBusinessNature" name="leadBusinessNature" value="<?php echo $rowLeadDetails['nature_of_business'];?>" class="form-control">
																	</div>
																	<div class="form-group col-md-4">
																		<label>Organisation Type</label>
																		<input type="text" id="leadOrganisationType" name="leadOrganisationType" value="<?php echo $rowLeadDetails['organisation_type'];?>" class="form-control">
																	</div>
																	<div class="form-group col-md-12">
																		<label>Product/Service Query</label>
																		<textarea id="leadProductServiceQuery" name="leadProductServiceQuery" class="form-control"><?php echo $rowLeadDetails['product_service_queries'];?></textarea>
																	</div>
																</div>
															</form>
														</div>
														<div class="modal-footer">
															<button type="button" onclick="updateLeadDetails();" id="updateServiceDetailsButton" class="btn btn-primary mr-1 mb-1">Update</button>
															<button style="display:none;" id="loadingUpdateLeeadDetailsButton" class="btn btn-danger mb-1" type="button" disabled>
																<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																Loading...
															</button>
															<script>
																function updateLeadDetails()
																{
																	document.getElementById("updateServiceDetailsButton").style.display = "none";
																	document.getElementById("loadingUpdateLeeadDetailsButton").style.display = "block";
																	
																	leadFirstName = $('#leadFirstName').val();
																	leadMiddleName = $('#leadMiddleName').val();
																	leadLastName = $('#leadLastName').val();
																	leadDistrict = $('#leadDistrict').val();
																	leadContact = $('#leadContact').val();
																	leadEmail = $('#leadEmail').val();
																	leadOccupation = $('#leadOccupation').val();
																	leadBusinessNature = $('#leadBusinessNature').val();
																	leadOrganisationType = $('#leadOrganisationType').val();
																	leadProductServiceQuery = $('#leadProductServiceQuery').val();
																	leadId = $('#leadId').val();
																	
																	if(leadFirstName=="")
																	{
																		alert("Please Provide First Name.");
																		document.getElementById("updateServiceDetailsButton").style.display = "block";
																		document.getElementById("loadingUpdateLeeadDetailsButton").style.display = "none";
																		return;
																	}
																	else if(leadMiddleName=="")
																	{
																		alert("Please Provide Middle Name.");
																		document.getElementById("updateServiceDetailsButton").style.display = "block";
																		document.getElementById("loadingUpdateLeeadDetailsButton").style.display = "none";
																		return;
																	}
																	else if(leadLastName=="")
																	{
																		alert("Please Provide Last Name.");
																		document.getElementById("updateServiceDetailsButton").style.display = "block";
																		document.getElementById("loadingUpdateLeeadDetailsButton").style.display = "none";
																		return;
																	}
																	else if(leadDistrict=="")
																	{
																		alert("Please Select District.");
																		document.getElementById("updateServiceDetailsButton").style.display = "block";
																		document.getElementById("loadingUpdateLeeadDetailsButton").style.display = "none";
																		return;
																	}
																	else if(leadContact=="" || leadContact.length<10)
																	{
																		alert("Please Provide Correct Contact.");
																		document.getElementById("updateServiceDetailsButton").style.display = "block";
																		document.getElementById("loadingUpdateLeeadDetailsButton").style.display = "none";
																		return;
																	}
																	else if(leadEmail=="")
																	{
																		alert("Please Provide E-Mail ID.");
																		document.getElementById("updateServiceDetailsButton").style.display = "block";
																		document.getElementById("loadingUpdateLeeadDetailsButton").style.display = "none";
																		return;
																	}
																	else if(leadOccupation=="")
																	{
																		alert("Please Select Occupation.");
																		document.getElementById("updateServiceDetailsButton").style.display = "block";
																		document.getElementById("loadingUpdateLeeadDetailsButton").style.display = "none";
																		return;
																	}
																	else if(leadBusinessNature=="")
																	{
																		alert("Please Select Business Nature.");
																		document.getElementById("updateServiceDetailsButton").style.display = "block";
																		document.getElementById("loadingUpdateLeeadDetailsButton").style.display = "none";
																		return;
																	}
																	else if(leadOrganisationType=="")
																	{
																		alert("Please Select Organisation Type.");
																		document.getElementById("updateServiceDetailsButton").style.display = "block";
																		document.getElementById("loadingUpdateLeeadDetailsButton").style.display = "none";
																		return;
																	}
																	else if(leadProductServiceQuery=="")
																	{
																		alert("Please Provide Product Service Query."); 
																		document.getElementById("updateServiceDetailsButton").style.display = "block";
																		document.getElementById("loadingUpdateLeeadDetailsButton").style.display = "none";
																		return;
																	}
																	else
																	{
																		document.getElementById("leadDetailsForm").submit();
																	}
																}
															</script>
														</div>
													</div>
												</div>
											</div>
											<div class="modal fade" id="addFollowupModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
												<div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h5 class="modal-title" id="exampleModalScrollableTitle">Follow-up Details</h5>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
															</button>
														</div> 
														<div class="modal-body">
															<form action="addFollowupBackend" id="leadFollowupForm" method="POST" enctype="multipart/form-data">
																<div class="row">
																	<input type="hidden" value="<?php echo $_GET['value'];?>" name="leadId">
																	<div class="form-group col-md-8">
																		<label>Remarks</label>
																		<textarea id="leadRemarks" name="leadRemarks" class="form-control"></textarea>
																	</div>
																	<div class="form-group col-md-4">
																		<label>Upload Voice Record</label>
																		<input type="file" id="uploadVoiceRecord" name="uploadVoiceRecord" class="form-control">
																	</div>
																	<div class="form-group col-md-6">
																		<label>Details Document 1</label>
																		<input type="text" id="uploadDetailsDocument1" name="uploadDetailsDocument1" class="form-control">
																	</div>
																	<div class="form-group col-md-6">
																		<label>Upload Document 1</label>
																		<input type="file" id="uploadDocument1" name="uploadDocument1" class="form-control">
																	</div>
																	<div class="form-group col-md-6">
																		<label>Details Document 2</label>
																		<input type="text" id="uploadDetailsDocument2" name="uploadDetailsDocument2" class="form-control">
																	</div>
																	<div class="form-group col-md-6">
																		<label>Upload Document 2</label>
																		<input type="file" id="uploadDocument2" name="uploadDocument2" class="form-control">
																	</div>
																	<div class="form-group col-md-6">
																		<label>Assign To Expert</label>
																		<select name="assignToExpert" id="assignToExpert" class="form-control">
																			<option value="">-- Select Expert --</option>
																		<?php
																			$selectDirectManager = mysqli_query($conn,"select user_id,first_name,last_name from user_table where status='ACTIVE'");
																			while($rowDirectManager = mysqli_fetch_array($selectDirectManager))
																			{
																		?>
																			<option value="<?php echo $rowDirectManager['user_id'];?>"><?php echo $rowDirectManager['first_name']." ".$rowDirectManager['last_name'];?></option>
																		<?php
																			}
																		?>
																		</select>
																	</div>
																	<div class="form-group col-md-6">
																		<label>Select Status</label>
																		<select class="form-control" id="statusSelect" name="statusSelect">
																			<option value="">-- Select Status --</option>
																			<option value="Pending" <?php if($rowLeadDetails['status']=="Pending"){echo "selected";}?>>Pending</option>
																			<option value="Process" <?php if($rowLeadDetails['status']=="Process"){echo "selected";}?>>Process</option>
																			<option value="Wrong Lead" <?php if($rowLeadDetails['status']=="Wrong Lead"){echo "selected";}?>>Wrong Lead</option>
																			<option value="Positive" <?php if($rowLeadDetails['status']=="Positive"){echo "selected";}?>>Positive</option>
																			<option value="Negetive" <?php if($rowLeadDetails['status']=="Negetive"){echo "selected";}?>>Negetive</option>
																			<option value="Proceed To Customer" <?php if($rowLeadDetails['status']=="Proceed To Customer"){echo "selected";}?>>Proceed To Customer</option>
																		</select>
																	</div>
																</div>
															</form>
														</div>
														<div class="modal-footer">
															<button type="button" onclick="submitFollowupDetails();" id="submitFollowupDetailsButton" class="btn btn-primary mr-1 mb-1">Submit</button>
															<button style="display:none;" id="loadingSubmitFollowupDetailsButton" class="btn btn-danger mb-1" type="button" disabled>
																<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																Loading...
															</button>
															<script>
																function submitFollowupDetails()
																{
																	document.getElementById("submitFollowupDetailsButton").style.display = "none";
																	document.getElementById("loadingSubmitFollowupDetailsButton").style.display = "block";
																	
																	leadRemarks = $('#leadRemarks').val();
																	leadId = $('#leadId').val();
																	
																	if(leadRemarks=="")
																	{
																		alert("Please Provide Remarks.");
																		document.getElementById("submitFollowupDetailsButton").style.display = "block";
																		document.getElementById("loadingSubmitFollowupDetailsButton").style.display = "none";
																		return;
																	}
																	else
																	{
																		document.getElementById("leadFollowupForm").submit();
																	}
																}
															</script>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-12 col-12 ">
								<div class="card">
									<div class="card-header">
										<div class="card-title mb-2">Follow-up Details</div>
									</div>
									<div class="card-body">
										<div class="table-responsive"> 
											<table class="table zero-configuration" id="customer_table">
												<thead>
													<tr>
														<th>#</th>
														<th>Date</th>
														<th>Remarks</th>
														<th>Voice Record</th>
														<th>Document</th>
														<th>File</th>
														<th>Document</th>
														<th>File</th>
													</tr>
												</thead>
												<tbody>
												<?php
													$counter = 1;
													$cate = mysqli_query($conn,"SELECT * FROM new_lead_call_record where lead_id='".$rowLeadDetails['lead_id']."' ORDER BY id");
													while($order = mysqli_fetch_assoc($cate))
													{
												?>
													<tr>
														<td><?php echo $counter;?></td>
														<td><?php echo $order['upload_date']; ?></td>
														<td><?php echo htmlentities($order['remarks']); ?></td>
														<td> 
														<?php
															if($order['voice_record']!="")
															{
														?>
															<a href="uploadRecord/<?php echo $order['voice_record']; ?>" download>Download</a>
														<?php
															}
															else
															{
																echo "No File";
															}
														?>
														</td>
														<td><?php echo htmlentities($order['file_details_1']); ?></td>
														<td>
														<?php
															if($order['file_name_1']!="")
															{
														?>
															<a href="uploadRecord/<?php echo $order['file_name_1']; ?>" download>Download</a>
														<?php
															}
															else
															{
																echo "No File";
															}
														?>
														</td>
														<td><?php echo htmlentities($order['file_details_2']); ?></td>
														<td>
														<?php
															if($order['file_name_2']!="")
															{
														?>
															<a href="uploadRecord/<?php echo $order['file_name_2']; ?>" download>Download</a>
														<?php
															}
															else
															{
																echo "No File";
															}
														?>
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
							<div class="col-md-12 col-12 ">
								<div class="card">
									<div class="card-header">
										<div class="card-title mb-2">Activity Log</div>
									</div>
									<div class="card-body">
										<div class="table-responsive"> 
											<table class="table zero-configuration" id="customer_table">
												<thead>
													<tr>
														<th>#</th>
														<th>Date</th>
														<th>Activity</th>
														<th>Done By</th>
													</tr>
												</thead>
												<tbody>
												<?php
													$counter = 1;
													$cate = mysqli_query($conn,"SELECT * FROM lead_activity_log where lead_id='".$rowLeadDetails['lead_id']."' ORDER BY id");
													while($order = mysqli_fetch_assoc($cate))
													{
														$selectDoneBy = mysqli_query($conn,"select * from user_table where user_id='".$order['user_id']."'");
														$rowDoneBy = mysqli_fetch_array($selectDoneBy); 
												?>
													<tr>
														<td><?php echo $counter;?></td>
														<td><?php echo $order['log_date_time']; ?></td>
														<td><?php echo htmlentities($order['acitvity_details']); ?></td>
														<td><?php echo $rowDoneBy['first_name']." ".$rowDoneBy['middle_name']." ".$rowDoneBy['last_name']; ?></td>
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
					</section>
				</div>
			</div>
		</div>
		<div class="sidenav-overlay"></div>
		<div class="drag-target"></div>
	   <!-- BEGIN: Footer-->
		<footer class="footer footer-static footer-light">
			<p class="clearfix blue-grey lighten-2 mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019<a class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent,</a>All rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafted & Made with<i class="feather icon-heart pink"></i></span>
				<button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button>
			</p>
		</footer>
		<script src="app-assets/vendors/js/vendors.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
		<script src="app-assets/js/scripts/pages/app-user.js"></script>
		<script>
			function documentModal()
			{
				$('#exampleModalScrollable').modal('show');
			}
			function editModal()
			{
				$('#updateServiceModal').modal('show');
			}
			function followUpModal()
			{
				$('#addFollowupModal').modal('show');
			}
			function feesModal()
			{
				$('#feesCollectionModal').modal('show');
			}
			function renewModal()
			{
				$('#renewServiceModal').modal('show');
			}
			function updateServicePayment()
			{
				document.getElementById("updateServicePaymentButton").style.display = "none";
				document.getElementById("loadingUpdateServicePaymentButton").style.display = "block";
				
				serviceId = $('#serviceId').val();
				professionalFees = $('#professionalFees').val();
				taxPercent = $('#taxPercent').val();
				taxAmount = $('#taxAmount').val();
				governmentFees = $('#governmentFees').val();
				othersFees = $('#othersFees').val();
				
				var datastring = "professionalFees="+professionalFees+"&taxPercent="+taxPercent+"&taxAmount="+taxAmount+"&governmentFees="+governmentFees+"&othersFees="+othersFees+"&role=updateFeesDetails&serviceId="+serviceId; 
				$.ajax({
					type: 'POST',
					url: 'editServiceBackend',
					data: datastring,
					success: function (result)
					{
						str1=result;
						str1=str1.trim();
						
						if(!(str1.localeCompare("1")))
						{
							alert("Fees Upgdated Successfully !!!");
							location.reload();
						}
						else if(!(str1.localeCompare("2")))
						{
							alert("Error In Payment Table !!!");
							return;
						}
						else if(!(str1.localeCompare("3")))
						{
							alert("Due Amount Collected Already !!!");
							return;
						}
						else
						{
							alert("Database error "+result+" !!!");
							return;
						}
					}
				});
			}
			function renewService()
			{
				document.getElementById("renewServiceButton").style.display = "none";
				document.getElementById("loadingRenewServiceButton").style.display = "block";
				
				serviceId = $('#serviceId').val();
				auditType = $('#auditType').val();
				forPeriod = $('#forPeriod').val();
				filingDate = $('#filingDate').val();
				serviceDueDate = $('#serviceDueDate').val();
				asignTo = $('#asignTo').val();
				professionalFees = $('#professionalFees').val();
				taxPercent = $('#taxPercent').val();
				taxAmount = $('#taxAmount').val();
				serviceStatus = $('#serviceStatus').val();
				
				var datastring = "auditType="+auditType+"&forPeriod="+forPeriod+"&filingDate="+filingDate+"&serviceDueDate="+serviceDueDate+"&asignTo="+asignTo+"&serviceStatus="+serviceStatus+"&professionalFees="+professionalFees+"&taxPercent="+taxPercent+"&taxAmount="+taxAmount+"&role=renewServiceDetails&serviceId="+serviceId;
				$.ajax({
					type: 'POST',
					url: 'editServiceBackend',
					data: datastring,
					success: function (result)
					{
						str1=result;
						str1=str1.trim();
						
						if(!(str1.localeCompare("1")))
						{
							alert("Service Renewed Successfully !!!");
							location.reload();
						}
						if(!(str1.localeCompare("1")))
						{
							alert("Please Close This Service Befor Renew !!!");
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
			$('.add-more').click(function(){
				var html = $(".after-add-more").first().clone();
                $(html).find(".change").html("<a class='btn btn-danger remove'>- Remove</a>");
				$(".after-add-more").last().after(html);
			});
      
			$("body").on("click",".remove",function(){ 
				$(this).parents(".after-add-more").remove();
			});
			function submitForm()
			{
				document.getElementById("submitButton").style.display = "none";
				document.getElementById("loadingButton").style.display = "block";
				document.getElementById("orderDocumentsUpload").submit();
			}
		</script> 
	</body>
</html>
<?php
	}
?>