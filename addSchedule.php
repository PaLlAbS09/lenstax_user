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
			$subPageName = "Add Schedule";
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Add Schedule | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/select/select2.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
		<link rel="stylesheet" type="text/css" href="assets/css/style.css"> 
		<script>
			function submitSchedule()
			{
				document.getElementById("submitScheduleButton").style.display = "none";
				document.getElementById("loadingaddScheduleButton").style.display = "block";
				
				
				dateSchedule=document.getElementById("dateSchedule").value;
				remarksSchedule=document.getElementById("description").value;
				
				if(dateSchedule=="")
				{
					alert("Please Add Date Befor Submit");
					document.getElementById("submitScheduleButton").style.display = "block";
					document.getElementById("loadingaddScheduleButton").style.display = "none";
					return;
				}
				else
				{
					document.getElementById("formId2").submit();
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
					<!-- Dashboard Ecommerce Starts -->
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Work Schedule</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Option</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="organizationId" name="organizationId" class="form-control">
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
																		<div class="form-control-position">
																			<i class="feather icon-user"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Description</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<textarea id="description" name="description" placeholder="Description" class="form-control"></textarea>
																		<div class="form-control-position">
																			<i class="feather icon-user"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-8 offset-md-4">
															<button type="button" onclick="addNewRow();" id="addNewRowButton" class="btn btn-success mr-1 mb-1">Add New Row</button>
														</div>
													</div>
												</div>
											</form>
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
															url: 'backendFilesFolders/rowAddRemoveBackend',
															data: datastring,
															success: function(result)
															{
																document.getElementById('tableBody').innerHTML=result;
																document.getElementById('organizationId').value="";
																document.getElementById('description').value="";
															}	
														});
													}
												}
												function removeRow(x)
												{
													var datastring="role=removeRow&rowIdVal="+x;
													$.ajax({
														url: "backendFilesFolders/rowAddRemoveBackend",
														type:"post",
														catch:false,
														data:datastring,
														success: function(result)
														{
															document.getElementById('tableBody').innerHTML=result;
														}
													});
												}
											</script>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section> 
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Add Schedule</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId2" method="POST" action="backendFilesFolders/addScheduleBackend">
												<div class="form-body">
													<div class="row">
														<div class="table-responsive">
															<table class="table">
																<thead>
																	<tr>
																		<th>Schedule Title</th>
																		<th>Description</th>
																		<th>Action</th>
																	</tr>
																</thead>
																<tbody id="tableBody">
																	
																</tbody> 
															</table>
														</div>
													</div>
												</div>
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Date</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="date" id="dateSchedule" name="dateSchedule" placeholder="Commission" class="form-control" required>
																		<div class="form-control-position">
																			<i class="feather icon-calendar"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Remarks</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<textarea id="remarksSchedule" name="remarksSchedule" placeholder="Remarks" class="form-control"></textarea>
																		<div class="form-control-position">
																			<i class="feather icon-user"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-8 offset-md-4">
														<button type="button" onclick="submitSchedule();" id="submitScheduleButton" class="btn btn-primary mr-1 mb-1">Submit</button>
														<button style="display:none;" id="loadingaddScheduleButton" class="btn btn-danger mb-1" type="button" disabled>
															<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
															Loading...
														</button>
													</div>
												</div>
											</form>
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
		<script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
		<script src="app-assets/js/scripts/forms/select/form-select2.js"></script>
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