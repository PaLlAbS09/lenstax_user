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
		if(in_array(80, $user_roles))
		{
			$mainPageName = "Lead Master";
			$subPageName = "Generate Lead"; 
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Generate Lead | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="../../../app-assets/images/ico/favicon.ico">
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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
		<style>
			#result {
				position: absolute;
				top: -27px;
				left: 0;
				transform: translate(7%, 69%);
				z-index: 3;
				min-height: 125px;
				max-height: 500px;
				overflow-y: scroll;
				min-width: 178px;
			}
			.list-group-item {
				border: 0;
			}
			.ck-editor__main .ck-editor__editable {
				min-height: 400px;
			}
			.ck-editor__nested-editable {
				min-height: 50px !important;
			}
			figure.table table {
				width: 100%;
			}
			figure.table table p {
				width: 100%;
				margin-bottom: 0 !important;
			}
			.image-holder {
				height: 240px;
				width: 100%;
				display: inline-block;
				position: relative;
				/* border: 1px solid #ddd; */
				border-radius: 5px;
				overflow: hidden;
			}
			.image-holder img {
				max-height: 100%;
				max-width: 100%;
				height: 250px;
				/* width: auto;
				height: auto;
				position: absolute;
				top: 0;
				bottom: 0;
				left: 0;
				right: 0;
				margin: auto; */
			}
			p {
				margin: 0!important;
			}
		</style> 
		<script> 
			function getSubLocationDetails()
			{
				leadDistrict = document.getElementById("leadDistrict").value;

				if(leadDistrict!="")
				{
					var datastring = "leadDistrict="+leadDistrict;
					$.ajax({
						type: 'POST',
						url: 'backendFilesFolders/getSubLocationDetails',
						data: datastring,
						success: function (result)
						{
							document.getElementById("leadSubLocation").innerHTML=result;
						}
					});
				}
			}
			function submitForm()
			{
				document.getElementById("submitButton").style.display = "none";
				document.getElementById("loadingButton").style.display = "block";
				
				mobile=document.getElementById("mobile").value;
				
				if(mobile.length!=10)
				{
					alert("Please Provide Ten Digit Mobile Number!!");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
				}
				else
				{
					document.getElementById("formId").submit(); 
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
					<!-- Dashboard Ecommerce Starts -->
				<div class="content-body">
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Lead Details</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="backendFilesFolders/generateNewLeadBackend" method="POST" enctype="multipart/form-data">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>First Name</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="firstName" class="form-control" name="firstName" placeholder="First Name" required>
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
																	<span>Last Name</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="lastName" class="form-control" name="lastName" placeholder="Last Name" required>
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
																	<span>Middle Name</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="middleName" class="form-control" name="middleName" placeholder="Middle Name">
																		<div class="form-control-position">
																			<i class="feather icon-user"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Address</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<textarea id="address" class="form-control" name="address" placeholder="Address" required></textarea>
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
																	<span>District </span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" id="leadDistrict" name="leadDistrict" onchange="getSubLocationDetails();">
																		<?php
																			$sqlDistrict = mysqli_query($conn,"SELECT * FROM district_details order by district_name");
																			while($rowDistrict = mysqli_fetch_assoc($sqlDistrict))
																			{     
																		?>
																				<option value="<?php echo $rowDistrict['district_id'];?>"><?php echo $rowDistrict['district_name'];?></option>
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
																	<span>Sub Location </span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" id="leadSubLocation" name="leadSubLocation">
																		<?php
																			/*$sqlSubLocation = mysqli_query($conn,"SELECT * FROM sub_location_details order by sub_location_name");
																			while($rowSubLocation = mysqli_fetch_assoc($sqlSubLocation))
																			{     
																		?>
																				<option value="<?php echo $rowSubLocation['sub_location_id'];?>"><?php echo $rowSubLocation['sub_location_name'];?></option>
																		<?php
																			}*/
																		?>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-user"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div> 
													</div>
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Contact Number</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" id="mobile" class="form-control" name="mobile" placeholder="Contact Number" required>
																		<div class="form-control-position">
																			<i class="feather icon-phone-call"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>E-Mail ID</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="email" id="emailId" class="form-control" name="emailId" placeholder="E-Mail ID">
																		<div class="form-control-position">
																			<i class="feather icon-at-sign"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Occupation </span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" id="leadOccupation" name="leadOccupation">
																		<?php
																			$sqlOccupation = mysqli_query($conn,"SELECT * FROM occupation_details order by occupation_name");
																			while($rowOccupation = mysqli_fetch_assoc($sqlOccupation))
																			{     
																		?>
																				<option value="<?php echo $rowOccupation['id'];?>"><?php echo $rowOccupation['occupation_name'];?></option>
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
													</div>
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Assign To </span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" id="assignTo" name="assignTo">
																		<?php
																			$sqlUserDetails = mysqli_query($conn,"SELECT * FROM user_table where status='ACTIVE' order by first_name");
																			while($rowUserDetails = mysqli_fetch_assoc($sqlUserDetails))
																			{     
																		?>
																				<option value="<?php echo $rowUserDetails['user_id'];?>"><?php echo $rowUserDetails['first_name']." ".$rowUserDetails['last_name'];?></option>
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
													</div> 
													<div class="row">
														<div class="col-md-8 offset-md-4">
															<button type="button" onclick="submitForm();" id="submitButton" class="btn btn-primary mr-1 mb-1">Submit</button>
															<button style="display:none;" id="loadingButton" class="btn btn-danger mb-1" type="button" disabled>
																<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																Loading...
															</button>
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
					<!-- Dashboard Ecommerce ends -->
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