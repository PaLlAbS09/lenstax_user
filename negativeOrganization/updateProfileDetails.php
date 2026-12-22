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

		$userid = $function->dataDecryption($_GET['id']);
		$selectQuery = mysqli_query($conn,"select * from user_table where user_id='".$userid."'");
		$rowUser = mysqli_fetch_array($selectQuery);
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Update Profile | Lenstax</title>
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
		<!--<script> 
			function chkContactDetails()
			{
				userContact=document.getElementById("userContact").value;
				
				if(userContact!="")
				{
					var datastring="userContact="+userContact+"&role=userContact";
					$.ajax({
						url: "backendFilesFolders/chkAgentDetails",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Contact Number Already Exist !!!");
								document.getElementById("userContact").value = "";
								return;
							}
						}
					});
				}
			} 
			function chkAadharDetails()
			{
				userAdhaar=document.getElementById("userAdhaar").value;
				
				if(userAdhaar!="")
				{
					var datastring="userAdhaar="+userAdhaar+"&role=userAdhaar";
					$.ajax({
						url: "backendFilesFolders/chkAgentDetails",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Aadhar Number Already Exist !!!");
								document.getElementById("userAdhaar").value = "";
								return;
							}
						}
					});
				}
			}
			</script>-->
			<!--<script>
			function submitForm()
			{
				document.getElementById("submitButton").style.display = "none";
				document.getElementById("loadingButton").style.display = "block";
				
				userName=document.getElementById("userName").value;
				userContact=document.getElementById("userContact").value;
				userEmailId=document.getElementById("userEmailId").value;
				userType=document.getElementById("userType").value;
				userCommissionPercent=document.getElementById("userCommissionPercent").value;
				userAdhaar=document.getElementById("userAdhaar").value;
				adhaarImage=document.getElementById("adhaarImage").value;
				userPan=document.getElementById("userPan").value;
				panImage=document.getElementById("panImage").value;
				userBankAccountNumber=document.getElementById("userBankAccountNumber").value;
				userIFSC=document.getElementById("userIFSC").value;
				userBankName=document.getElementById("userBankName").value;
				userBranchName=document.getElementById("userBranchName").value;
				passbookImage=document.getElementById("passbookImage").value;
				
				if(userName=="")
				{
					alert("Please Provide Name Before Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else if(userContact=="" || userContact.length != 10)
				{
					alert("Please Provide Valid Contact Number Before Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else if(userEmailId=="")
				{
					alert("Please Provide Valid Email ID Before Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else
				{
					document.getElementById("formId").submit();
				}
			} 
		</script>-->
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
										<h4 class="card-title">Update Profile</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="backendFilesFolders/updateProfileDetailsBackend" method="POST" enctype="multipart/form-data"> 
												<input type="hidden" id="userid" name="userid" value="<?php echo $_GET['id'];?>">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Prefix </span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" id="prefix" name="prefix">
																			<option value="Mr." <?php if($rowUser['name_prefix']=="Mr."){echo "selected";}?>>Mr.</option>
																			<option value="Miss" <?php if($rowUser['name_prefix']=="Miss"){echo "selected";}?>>Miss</option>
																			<option value="Mrs." <?php if($rowUser['name_prefix']=="Mrs."){echo "selected";}?>>Mrs.</option>
																			<option value="Md." <?php if($rowUser['name_prefix']=="Md."){echo "selected";}?>>Md.</option>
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
																	<span>First Name</span> 
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="firstName" name="firstName" placeholder="First Name" class="form-control" value="<?php echo $rowUser['first_name'];?>" required>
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
																		<input type="text" id="middleName" name="middleName" placeholder="Middle Name" class="form-control" value="<?php echo $rowUser['middle_name'];?>">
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
																		<input type="text" id="lastName" name="lastName" placeholder="Last Name" class="form-control" value="<?php echo $rowUser['last_name'];?>" required>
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
																		<textarea id="address" name="address" placeholder="Address" class="form-control"><?php echo $rowUser['address'];?></textarea>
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
																	<span>Pin Code</span> 
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" id="userPin" name="userPin" placeholder="Pin Code" class="form-control" value="<?php echo $rowUser['pin_code'];?>" required>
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
																	<span>Date Of Birth</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="date" id="dob" class="form-control" name="dob" placeholder="Date Of Birth" value="<?php echo $rowUser['dob'];?>" required>
																		<div class="form-control-position">
																			<i class="feather icon-music"></i>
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
																		<input type="email" id="userEmailId" name="userEmailId" placeholder="E - Mail ID" class="form-control" value="<?php echo $rowUser['email'];?>">
																		<div class="form-control-position">
																			<i class="feather icon-mail"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Password</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="password" class="form-control" name="password" placeholder="Password" value="<?php echo $function->dataDecryption($rowUser['password']);?>" required>
																		<div class="form-control-position">
																			<i class="feather icon-at-help-circle"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Contact Number</span> 
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" id="userContact" name="userContact" placeholder="Contact Number" class="form-control" value="<?php echo $rowUser['mobile'];?>" onchange="chkContactDetails();" required>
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
																	<span>Alternate Contact Number</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" id="altUserContact" name="altUserContact" placeholder="Alternate Contact Number" class="form-control" value="<?php echo $rowUser['alt_mobile'];?>">
																		<div class="form-control-position">
																			<i class="feather icon-smartphone"></i>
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
																	<span>Profile Image</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type='file' onchange="readURL1(this);" id="profileImage" class="form-control" name="profileImage" placeholder="Profile Image">
																		<script>
																			function readURL1(input)
																			{
																				if (input.files && input.files[0])
																				{
																					var reader = new FileReader();
																					reader.onload = function (e)
																					{
																						$('#blah')
																							.attr('src', e.target.result)
																							.width(200)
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
																	<span>Profile Image</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																	<?php
																		if($rowUser['image_file']=== NULL)
																		{
																	?>
																		<img id="blah" src="app-assets/images/portrait/small/default.jpg" style="height:200px;width:200px;" alt="your image" />
																	<?php
																		}
																		else
																		{
																	?>
																		<img id="blah" src="userImage/<?php echo $rowUser['image_file'];?>" style="height:200px;width:200px;" alt="your image" />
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
															<button type="submit" onclick="submitForm();" id="submitButton" class="btn btn-primary mr-1 mb-1">Submit</button>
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
?> 