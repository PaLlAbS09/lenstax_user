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
		if(in_array(16, $user_roles))
		{		
			$mainPageName = "Customer Master";
			$subPageName = "List Customer";
	
			$customerId = $function->dataDecryption($_GET['value']);
			$selectCustomer = mysqli_query($conn,"select * from customer_master where customer_id='".$customerId."'");
			$rowCustomer = mysqli_fetch_array($selectCustomer);

			$selectCustomerLoginDetails = mysqli_query($conn,"select * from customer_login_details where customer_id='".$rowCustomer['customer_id']."'");
			$rowCustomerLoginDetails = mysqli_fetch_array($selectCustomerLoginDetails);
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Update Customer | Lenstax</title>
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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css" />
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
						catch:false,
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
				
				customerId = document.getElementById("customerId").value;
				firstNameCustomer=document.getElementById("firstNameCustomer").value;
				// middleNameCustomer=document.getElementById("middleNameCustomer").value;
				lastNameCustomer=document.getElementById("lastNameCustomer").value;
				// addressCustomer=document.getElementById("addressCustomer").value;
				// subCityCustomer=document.getElementById("subCityCustomer").value;
				// passwordCustomer=document.getElementById("passwordCustomer").value;
				// districtCustomer=document.getElementById("districtCustomer").value;
				// stateCustomer=document.getElementById("stateCustomer").value;
				// pinCodeCustomer=document.getElementById("pinCodeCustomer").value;
				// emailIdCustomer=document.getElementById("emailIdCustomer").value;
				contactCustomer=document.getElementById("contactCustomer").value;
				// contactAltCustomer=document.getElementById("contactAltCustomer").value;
				
				firstNameCustomer = firstNameCustomer.replaceAll("&","~");
				// middleNameCustomer = middleNameCustomer.replaceAll("&","~");
				lastNameCustomer = lastNameCustomer.replaceAll("&","~");
				// addressCustomer = addressCustomer.replaceAll("&","~");
				// subCityCustomer = subCityCustomer.replaceAll("&","~");
				// passwordCustomer = passwordCustomer.replaceAll("&","~");
				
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
									<div class="card-header">
										<h4 class="card-title">Update Customer</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="backendFilesFolders/editCustomerBackend" method="POST" enctype="multipart/form-data">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>First Name</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left"> 
																		<input type="text" id="firstNameCustomer" name="firstNameCustomer" placeholder="First Name" class="form-control" value="<?php echo $rowCustomer['first_name'];?>" required>
																		<input type="hidden" id="customerId" name="customerId" value="<?php echo $_GET['value'];?>">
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
																		<input type="text" id="middleNameCustomer" name="middleNameCustomer" placeholder="Middle Name" class="form-control" value="<?php echo $rowCustomer['middle_name'];?>">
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
																		<input type="text" id="lastNameCustomer" name="lastNameCustomer" placeholder="Last Name" class="form-control" value="<?php echo $rowCustomer['last_name'];?>" required>
																		<div class="form-control-position">
																			<i class="feather icon-user"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<?php if($_SESSION['userDataLenstaxCrm']['user_id']=="1000001")
													{
													?>
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Password</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="passwordCustomer" name="passwordCustomer" placeholder="Password" class="form-control" value="<?php echo $function->dataDecryption($rowCustomerLoginDetails['password']);?>" required>
																		<input type="hidden" id="customerId" name="customerId" value="<?php echo $_GET['value'];?>">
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
																	<span>Security PIN</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="securityPin" name="securityPin" placeholder="Security PIN" class="form-control" value="<?php echo $rowCustomerLoginDetails['security_pin'];?>" required>
																		<div class="form-control-position">
																			<i class="feather icon-user"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<?php
													}
													?> 
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Address</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<textarea id="addressCustomer" name="addressCustomer" placeholder="Address" class="form-control" required><?php echo $rowCustomer['address'];?></textarea>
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
																			<option value="<?php echo $rowState['state_id'];?>" <?php if($rowCustomer['state']==$rowState['state_id']){echo "selected";}?>>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowState['state_name'];?></option>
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
																		<?php
																			$selectDistrict = mysqli_query($conn,"select * from district_details where state_id='".$rowCustomer['state']."'");
																			while($rowDistrict = mysqli_fetch_array($selectDistrict))
																			{
																				if($rowDistrict['district_id']==$rowCustomer['city'])
																				{
																		?>
																			<option value="<?php echo $rowDistrict['district_id'];?>" selected>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowDistrict['district_name'];?></option>
																		<?php
																				}
																				else
																				{
																		?>
																			<option value="<?php echo $rowDistrict['district_id'];?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowDistrict['district_name'];?></option>
																		<?php
																				}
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
																	<span>Sub City</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="subCityCustomer" name="subCityCustomer" placeholder="Sub City" class="form-control" value="<?php echo $rowCustomer['sub_city'];?>">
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
																		<input type="number" id="pinCodeCustomer" name="pinCodeCustomer" placeholder="PIN Code" class="form-control" value="<?php echo $rowCustomer['pin'];?>">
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
																		<input type="email" id="emailIdCustomer" name="emailIdCustomer" placeholder="E - Mail ID" class="form-control" value="<?php echo $rowCustomer['email'];?>">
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
																		<input type="number" id="contactCustomer" name="contactCustomer" placeholder="Mobile" class="form-control" required value="<?php echo $rowCustomer['mobile'];?>">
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
																		<input type="number" id="contactAltCustomer" name="contactAltCustomer" placeholder="Alternate Contact" class="form-control" value="<?php echo $rowCustomer['whatsapp'];?>">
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
																		<textarea id="descriptionCustomer" name="descriptionCustomer" placeholder="Description" class="form-control"><?php echo $rowCustomer['description_customer'];?></textarea>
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
																	<span>Image</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type='file' onchange="readURL(this);" id="profileImage" class="form-control" name="profileImage" placeholder="Password">
																		<div class="form-control-position">
																			<i class="feather icon-at-help-circle"></i>
																		</div>
																		<script>
																			function readURL(input)
																			{
																				if (input.files && input.files[0])
																				{
																					var reader = new FileReader();
																					reader.onload = function (e)
																					{
																						$('#blah')
																							.attr('src', e.target.result)
																							.width(150)
																							.height(200);
																					};
																					reader.readAsDataURL(input.files[0]);
																				}
																			}
																		</script>
																	</div>
																</div>
															</div>
														</div> 
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Image</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																	<?php
																		if($rowCustomer['avatar_path']=="")
																		{
																	?>
																		<img id="blah" src="app-assets/images/portrait/small/default.jpg" style="height:200px;width:200px;" alt="your image" />
																	<?php
																		}
																		else
																		{
																	?>
																		<img id="blah" src="customerImage/<?php echo $rowCustomer['avatar_path'];?>" style="height:200px;width:200px;" alt="your image" />
																	<?php
																		}
																	?>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-8 offset-md-4">
															<button type="button" onclick="addNewCustomerDetails();" id="updateServicePaymentButton" class="btn btn-primary mr-1 mb-1">Update Customer</button>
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