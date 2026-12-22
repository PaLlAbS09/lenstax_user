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
    	if(in_array(53, $user_roles))
		{		
			$mainPageName = "Agent Management";
			$subPageName = "Edit Agent";

			$agentid = $function->dataDecryption($_GET['id']);
			$selectQuery = mysqli_query($conn,"select * from agent_details where agent_id='".$agentid."'");
			$row = mysqli_fetch_array($selectQuery);
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Edit Agent | Lenstax</title>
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
			function submitDetails()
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
				else if(userType=="")
				{
					alert("Please Provide a User Type Before Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else if(userCommissionPercent=="")
				{
					alert("Please Provide Commision Percentage Before Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else if(userAdhaar=="" || userAdhaar.length != 12)
				{
					alert("Please Provide Valid Adhaar Number Before Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else if(userPan=="" || userPan.length != 10)
				{
					alert("Please Provide a Valid PAN Number Before Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else if(userBankAccountNumber=="")
				{
					alert("Please Provide a Bank Account Number Before Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else if(userIFSC=="")
				{
					alert("Please Provide a IFSC Code Before Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else if(userBankName=="")
				{
					alert("Please Provide a Valid PAN Number Before Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else if(userBranchName=="")
				{
					alert("Please Provide a Branch Name Before Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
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
										<h4 class="card-title">Edit Agent</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="backendFilesFolders/editAgentBackend" method="POST" enctype="multipart/form-data">
												<input type="hidden" id="agentid" name="agentid" value="<?php echo $_GET['id'];?>">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Full Name</span> 
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="userName" name="userName" placeholder="Full Name" class="form-control" value="<?php echo $row['full_name'];?>" required>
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
																	<span>Contact Number</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" id="userContact" name="userContact" placeholder="Contact Number" class="form-control" value="<?php echo $row['contact'];?>" onchange="chkContactDetails();" required>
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
																	<span>E - Mail ID</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="email" id="userEmailId" name="userEmailId" placeholder="E - Mail ID" class="form-control" value="<?php echo $row['email'];?>">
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
																	<span>Type</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="userType" name="userType" class="select form-control" onchange="#" value="<?php echo $row['agent_type'];?>">
																			<option value="">&nbsp;&nbsp;&nbsp;Select</option>
																			<option value="1" <?php if($row['agent_type']=="1"){echo "selected";}?>>&nbsp;&nbsp;&nbsp;Agent</option>
																			<option value="2" <?php if($row['agent_type']=="2"){echo "selected";}?>>&nbsp;&nbsp;&nbsp;Distributor</option>
																			<option value="2" <?php if($row['agent_type']=="3"){echo "selected";}?>>&nbsp;&nbsp;&nbsp;Super Distributor</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-users"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Commission Percent</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" id="userCommissionPercent" name="userCommissionPercent" placeholder="Commission Percent" class="form-control" value="<?php echo $row['commission_percent'];?>">
																		<div class="form-control-position">
																			<i class="feather icon-slack"></i>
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
																	<span>Adhaar Card Number</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" id="userAdhaar" name="userAdhaar" placeholder="Adhaar Card Number" class="form-control" onchange="chkAadharDetails();" value="<?php echo $row['adhaar_number'];?>">
																		<div class="form-control-position">
																			<i class="feather icon-credit-card"></i>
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
																	<span>Adhaar Card Image</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type='file' onchange="readURL1(this);" id="adhaarImage" class="form-control" name="adhaarImage" placeholder="Adhaar Card Image">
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
																	<span>Adhaar Card Image</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																	<?php
																		if($row['adhaar_image']=="NA")
																		{
																	?>
																		<img id="blah" src="app-assets/images/portrait/small/default.jpg" style="height:200px;width:200px;" alt="your image" />
																	<?php
																		}
																		else
																		{
																	?>
																		<img id="blah" src="../agentImage/Adhaar/<?php echo $row['adhaar_image'];?>" style="height:200px;width:200px;" alt="your image" />
																	<?php
																		}
																	?>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>PAN Card Number</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="userPan" name="userPan" placeholder="PAN Card Number" class="form-control" value="<?php echo $row['pan_nuber'];?>">
																		<div class="form-control-position">
																			<i class="feather icon-credit-card"></i>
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
																	<span>PAN Card Image</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type='file' onchange="readURL2(this);" id="panImage" class="form-control" name="panImage" placeholder="PAN Card Image">
																		<script>
																			function readURL2(input)
																			{
																				if (input.files && input.files[0])
																				{
																					var reader = new FileReader();
																					reader.onload = function (e)
																					{
																						$('#panImage1')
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
																	<span>PAN Card Image</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																	<?php
																	if($row['pan_image']=="NA")
																		{
																	?>
																		<img id="panImage1" src="app-assets/images/portrait/small/default.jpg" style="height:200px;width:200px;" alt="your image" />
																	<?php
																		}
																		else
																		{
																	?>
																		<img id="panImage1" src="../agentImage/PAN/<?php echo $row['pan_image'];?>" style="height:200px;width:200px;" alt="your image" />
																	<?php
																		}
																	?>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Bank Account Number</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" id="userBankAccountNumber" name="userBankAccountNumber" placeholder="Bank Account Number" class="form-control" value="<?php echo $row['bank_account_number'];?>">
																		<div class="form-control-position">
																			<i class="feather icon-message-square"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>IFSC Code</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="userIFSC" name="userIFSC" placeholder="IFSC Code" class="form-control" value="<?php echo $row['ifsc'];?>">
																		<div class="form-control-position">
																			<i class="feather icon-slack"></i>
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
																	<span>Bank Name</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="userBankName" name="userBankName" placeholder="Bank Name" class="form-control" value="<?php echo $row['bank_name'];?>">
																		<div class="form-control-position">
																			<i class="feather icon-home"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Branch Name</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="userBranchName" name="userBranchName" placeholder="Branch Name" class="form-control" value="<?php echo $row['branch_name'];?>">
																		<div class="form-control-position">
																			<i class="feather icon-home"></i>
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
																	<span>Passbook Image</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type='file' onchange="readURL3(this);" id="passbookImage" class="form-control" name="passbookImage" placeholder="PAN Card Image">
																		<script>
																			function readURL3(input)
																			{
																				if (input.files && input.files[0])
																				{
																					var reader = new FileReader();
																					reader.onload = function (e)
																					{
																						$('#passbookImage1')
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
																	<span>Passbook Image</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																	<?php
																	if($row['passbook_image']=="NA")
																		{
																	?>
																		<img id="passbookImage1" src="app-assets/images/portrait/small/default.jpg" style="height:200px;width:200px;" alt="your image" />
																	<?php
																		}
																		else
																		{
																	?>
																		<img id="passbookImage1" src="../agentImage/Passbook/<?php echo $row['passbook_image'];?>" style="height:200px;width:200px;" alt="your image" />
																	<?php
																		}
																	?>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-8 offset-md-5">
															<button type="button" onclick="submitDetails();" id="submitButton" class="btn btn-primary mr-1 mb-1">Submit</button>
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
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		}
	}
?> 