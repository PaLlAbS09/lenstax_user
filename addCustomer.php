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
    	if(in_array(15, $user_roles))
		{		
			$mainPageName = "Customer Master";
			$subPageName = "Add Customer"; 
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Create New Customer | Lenstax</title>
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
		<style>
			body {
				background-color: #f0f2f5;
			}
			.card {
				border: none;
				border-radius: 15px;
				box-shadow: 0 4px 25px 0 rgba(0,0,0,0.1);
			}
			.card-header {
				background: linear-gradient(135deg, #EA5455 0%, #FEB692 100%);
				border-radius: 15px 15px 0 0 !important;
				padding: 1.5rem;
			}
			.card-title {
				color: white !important;
				font-weight: 600;
			}
			.form-control {
				border-radius: 8px;
				border: 1px solid #e0e0e0;
				padding: 10px 15px;
				transition: all 0.3s;
			}
			.form-control:focus {
				border-color: #EA5455;
				box-shadow: 0 0 0 0.2rem rgba(234, 84, 85, 0.25);
			}
			.btn-primary {
				background: linear-gradient(135deg, #EA5455 0%, #FEB692 100%) !important;
				border: none;
				box-shadow: 0 4px 15px rgba(234, 84, 85, 0.4);
				transition: all 0.3s;
			}
			.btn-primary:hover {
				transform: translateY(-2px);
				box-shadow: 0 8px 20px rgba(234, 84, 85, 0.6);
			}
		</style>
		<script> 
			function getDistrict()
			{
				stateCustomer=document.getElementById("stateCustomer").value;
				
				if(stateCustomer!="")
				{
					var datastring="stateCustomer="+stateCustomer;
					$.ajax({
						url: "backendFilesFolders/getDistrictDetails",
						type:"post",
						cache:false,
						data:datastring,
						success: function(result)
						{
							document.getElementById("districtCustomer").innerHTML = result; 
						}
					});
				}
			}
			function addNewCustomerDetails()
			{
				document.getElementById("updateServicePaymentButton").style.display = "none";
				document.getElementById("loadingUpdateServicePaymentButton").style.display = "block"; 
				
				firstNameCustomer=document.getElementById("firstNameCustomer").value;
				lastNameCustomer=document.getElementById("lastNameCustomer").value;
				addressCustomer=document.getElementById("addressCustomer").value;
				subCityCustomer=document.getElementById("subCityCustomer").value;
				districtCustomer=document.getElementById("districtCustomer").value;
				stateCustomer=document.getElementById("stateCustomer").value;
				pinCodeCustomer=document.getElementById("pinCodeCustomer").value;
				emailIdCustomer=document.getElementById("emailIdCustomer").value;
				contactCustomer=document.getElementById("contactCustomer").value;
				
				if(firstNameCustomer=="")
				{
					alert("Please Provide First Name Of The Customer Befor Submit");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}
				else if(lastNameCustomer=="")
				{
					alert("Please Provide Last Name Of The Customer Befor Submit");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}
				else if(contactCustomer=="" || contactCustomer.length!=10)
				{
					alert("Please Provide Correct Contact Of The Customer Befor Submit");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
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
				<div class="content-body">
					<!-- Dashboard Ecommerce Starts -->
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header" style="padding: 10px;">
										<h4 class="card-title" style="margin-left: 10px;">Add New Customer</h4> 
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="backendFilesFolders/addCustomerBackend" method="POST" enctype="multipart/form-data">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>First Name</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="firstNameCustomer" name="firstNameCustomer" placeholder="First Name" class="form-control" required>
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
																		<input type="text" id="middleNameCustomer" name="middleNameCustomer" placeholder="Middle Name" class="form-control">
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
																		<input type="text" id="lastNameCustomer" name="lastNameCustomer" placeholder="Last Name" class="form-control">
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
																		<textarea id="addressCustomer" name="addressCustomer" placeholder="Address" class="form-control" required></textarea>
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
																	<span>Select State</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="stateCustomer" name="stateCustomer" class="select2 form-control" onchange="getDistrict();">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select State </option>
																			<?php
																				$selectState = mysqli_query($conn,"select * from state_master where status='1'");
																				while($rowState = mysqli_fetch_array($selectState))
																				{
																			?>
																			<option value="<?php echo $rowState['state_id'];?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowState['state_name'];?></option>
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
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select District</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="districtCustomer" name="districtCustomer" class="form-control">
																		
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
																	<span>Sub City</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="subCityCustomer" name="subCityCustomer" placeholder="Sub City" class="form-control">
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
																	<span>PIN Code</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" id="pinCodeCustomer" name="pinCodeCustomer" placeholder="PIN Code" class="form-control">
																		<div class="form-control-position">
																			<i class="feather icon-map"></i>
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
																	<span>E - Mail ID</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="email" id="emailIdCustomer" name="emailIdCustomer" placeholder="E - Mail ID" class="form-control">
																		<div class="form-control-position">
																			<i class="feather icon-at-sign"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Mobile</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" id="contactCustomer" name="contactCustomer" placeholder="Mobile" class="form-control" required>
																		<div class="form-control-position">
																			<i class="feather icon-smartphone"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Alternate Contact</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" id="contactAltCustomer" name="contactAltCustomer" placeholder="Alternate Contact" class="form-control">
																		<div class="form-control-position">
																			<i class="feather icon-smartphone"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-12">
															<div class="form-group row">
																<div class="col-md-2">
																	<span>Description</span>
																</div>
																<div class="col-md-10">
																	<div class="position-relative has-icon-left">
																		<textarea id="descriptionCustomer" name="descriptionCustomer" placeholder="Description" class="form-control"></textarea>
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
															<button type="button" onclick="addNewCustomerDetails();" id="updateServicePaymentButton" class="btn btn-primary mr-1 mb-1">Add New Customer</button>
															<button style="display:none;" id="loadingUpdateServicePaymentButton" class="btn btn-danger mb-1" type="button" disabled>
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