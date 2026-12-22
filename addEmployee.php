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
    	if(in_array(12, $user_roles))
		{		
			$mainPageName = "Employee Master";
			$subPageName = "Add Employee";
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
		<script> 
			function openSalaryBankDiv()
			{
				selectSalaryBank = document.getElementById("selectSalaryBank").value;
				basic = document.getElementById("basic").value;
				bank = document.getElementById("bank").value;
				branch = document.getElementById("branch").value;
				account = document.getElementById("account").value;
				ifsc = document.getElementById("ifsc").value;

				if(selectSalaryBank=="1")
				{
					document.getElementById("basic").style.display = "block";
					document.getElementById("bank").style.display = "block";
					document.getElementById("branch").style.display = "block";
					document.getElementById("account").style.display = "block";
					document.getElementById("ifsc").style.display = "block";
				}
				else
				{
					document.getElementById("basic").style.display = "none";
					document.getElementById("bank").style.display = "none";
					document.getElementById("branch").style.display = "none";
					document.getElementById("account").style.display = "none";
					document.getElementById("ifsc").style.display = "none";
				}
			}
			function checkUsername()
			{
				username=document.getElementById("username").value;
				if(username!="")
				{
					var datastring="username="+username;
					$.ajax({
						url: "backendFilesFolders/checkUsername",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("User Name Already exist !!!");
								document.getElementById("username").value = ""; 
							}
							else
							{
								return;
							}
						}
					});
				}
			}
			function addNewUserDetails()
			{
				document.getElementById("updateServicePaymentButton").style.display = "none";
				document.getElementById("loadingUpdateServicePaymentButton").style.display = "block";
				
				firstNameUser=document.getElementById("firstNameUser").value; 
				lastNameUser=document.getElementById("lastNameUser").value;
				addressUser=document.getElementById("addressUser").value;
				pinCodeUser=document.getElementById("pinCodeUser").value;
				emailIdUser=document.getElementById("emailIdUser").value;
				contactUser=document.getElementById("contactUser").value;
				walletUser=document.getElementById("walletUser").value;
				dobuser=document.getElementById("dobUser").value;
				username=document.getElementById("username").value;
				passwordUser=document.getElementById("passwordUser").value;
				roleUser=document.getElementById("roleUser").value;
				branchUser=document.getElementById("branchUser").value;
				designationUser=document.getElementById("designationUser").value;
				selectSalaryBank=document.getElementById("selectSalaryBank").value; 
				basicAmount=document.getElementById("basicAmount").value;
				bankName=document.getElementById("bankName").value;
				branchName=document.getElementById("branchName").value;
				accountNumber=document.getElementById("accountNumber").value;
				ifscCode=document.getElementById("ifscCode").value;
				userGender=document.getElementById("userGender").value;
				
				if(firstNameUser=="")
				{
					alert("Please Provide First Name Of The User Befor Submit");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}
				else if(lastNameUser=="")
				{
					alert("Please Provide Last Name Of The User Befor Submit");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}
				else if(contactUser=="" || contactUser.length!=10)
				{
					alert("Please Provide Correct Contact Of The User Befor Submit");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}
				else if(walletUser=="" || walletUser < 0)
				{
					alert("Please Provide Correct Credit Details Befor Submit");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}
				else if(dobuser=="")
				{
					alert("Please Provide valid date of birth Befor Submit");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}
				else if(username=="")
				{
					alert("Please Provide valid username Befor Submit");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}
				else if(passwordUser=="")
				{
					alert("Please Provide a valid password Befor Submit");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}
				else if(roleUser=="")
				{
					alert("Please Select role Befor Submit");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}
				else if(branchUser=="")
				{
					alert("Please Select Branch Befor Submit");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}
				else if(designationUser=="")
				{
					alert("Please Provide Designation Befor Submit");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}
				else if(userGender=="")
				{
					alert("Please Provide Gender Befor Submit");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}
				/*else if(basicAmount=="")
				{
					alert("Please Provide Basic Salary Befor Submit");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}
				else if(bankName=="")
				{
					alert("Please Provide Bank Name Befor Submit");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}
				else if(branchName=="")
				{
					alert("Please Provide Branch Name Befor Submit");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}
				else if(accountNumber=="") 
				{
					alert("Please Provide Account Number Befor Submit");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}
				else if(ifscCode=="")
				{
					alert("Please Provide IFSC Code Befor Submit");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}*/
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
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Add New User</h4>
									</div>
									<div class="card-content">
										<form class="form form-horizontal" id="formId" action="backendFilesFolders/addEmployeeBackend" method="POST" enctype="multipart/form-data">
											<div class="card-body">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>First Name</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="firstNameUser" name="firstNameUser" placeholder="First Name" class="form-control" required>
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
																		<input type="text" id="middleNameUser" name="middleNameUser" placeholder="Middle Name" class="form-control">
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
																		<input type="text" id="lastNameUser" name="lastNameUser" placeholder="Last Name" class="form-control" required>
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
																	<span>Gender</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="userGender" name="userGender" class="select2 form-control">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Gender</option>
																			<option value="male">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Male</option>
																			<option value="female">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Female</option>
																			<option value="other">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Other</option>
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
																	<span>Address</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<textarea id="addressUser" name="addressUser" placeholder="Address" class="form-control" required></textarea>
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
																		<input type="number" id="pinCodeUser" name="pinCodeUser" placeholder="PIN Code" class="form-control">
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
																	<span>Date of Birth</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="date" id="dobUser" name="dobUser" class="form-control" required>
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
																	<span>E - Mail ID</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="email" id="emailIdUser" name="emailIdUser" placeholder="E - Mail ID" class="form-control">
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
																		<input type="number" id="contactUser" name="contactUser" placeholder="Mobile" class="form-control" required>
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
																	<span>Username</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="username" name="username" placeholder="Username" class="form-control" onchange="checkUsername();" required>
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
																	<span>Password</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="passwordUser" name="passwordUser" placeholder="Password" class="form-control" required>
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
																	<span>UPI ID</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="upiIdUser" name="upiIdUser" class="form-control" placeholder="UPI ID" required>
																		<div class="form-control-position">
																			<i class="feather icon-credit-card"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Role</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="roleUser" name="roleUser" class="select2 form-control">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Role</option>
																		<?php
																			$query2 = mysqli_query($conn,"SELECT * from role_master where id!='1' and status!='0'");
																			while ($fetch2 = mysqli_fetch_array($query2)) 
																			{
																		?>
																			<option value="<?php echo $fetch2['id'] ?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $fetch2['role'] ?></option>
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
																	<span>Choose Branch</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="branchUser" name="branchUser" class="select2 form-control">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Branch</option>
																		<?php
																			$query1 = mysqli_query($conn,"SELECT * from branch_details");
																			while ($fetch1 = mysqli_fetch_array($query1))
																			{
																		?>
																			<option value="<?php echo $fetch1['branch_id'] ?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $fetch1['branch_name']?></option>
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
													</div>
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Designation</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="designationUser" name="designationUser" placeholder="Enter Designation" class="form-control">
																		<div class="form-control-position">
																			<i class="feather icon-award"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Credit Limit</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" id="walletUser" name="walletUser" placeholder="Enter Amount" class="form-control" required>
																		<div class="form-control-position">
																			<i class="feather icon-dollar-sign"></i> 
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
																		<textarea id="descriptionUser" name="descriptionUser" placeholder="Description" class="form-control"></textarea>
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
																		<img id="blah" src="app-assets/images/portrait/small/default.jpg" style="height:200px;width:200px;" alt="your image" />
																	</div>
																</div>
															</div>
														</div>
													</div> 
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Salary Status</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="selectSalaryBank" name="selectSalaryBank" class="form-control" onchange="openSalaryBankDiv();">
																			<option value="0">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;No</option>
																			<option value="1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Yes</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-map"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6" id="basic" style="display:none;">
		                                                    <div class="form-group row">
		                                                        <div class="col-md-4">
		                                                            <span>Basic</span>
		                                                        </div>
		                                                        <div class="col-md-8">
		                                                            <div class="position-relative has-icon-left">
		                                                                <input type="number" id="basicAmount" class="form-control" name="basicAmount" placeholder="Basic">
		                                                                <div class="form-control-position">
		                                                                    <i class="feather icon-stop-circle"></i>
		                                                                </div>
		                                                            </div>
		                                                        </div>
		                                                    </div>
		                                                </div>
		                                            </div>
		                                            <div class="row">
		                                                <div class="col-6" id="bank" style="display:none;"> 
		                                                    <div class="form-group row">
		                                                        <div class="col-md-4">
		                                                            <span>Bank Name</span>
		                                                        </div>
		                                                        <div class="col-md-8">
		                                                            <div class="position-relative has-icon-left">
		                                                                <input type="text" id="bankName" class="form-control" name="bankName" placeholder="Bank Name">
		                                                                <div class="form-control-position">
		                                                                    <i class="feather icon-inbox"></i>
		                                                                </div>
		                                                            </div>
		                                                        </div>
		                                                    </div>
		                                                </div>
		                                                <div class="col-6" id="branch" style="display:none;">
		                                                    <div class="form-group row">
		                                                        <div class="col-md-4">
		                                                            <span>Branch Name</span>
		                                                        </div>
		                                                        <div class="col-md-8">
		                                                            <div class="position-relative has-icon-left">
		                                                                <input type="text" id="branchName" class="form-control" name="branchName" placeholder="Branch Name">
		                                                                <div class="form-control-position">
		                                                                    <i class="feather icon-inbox"></i>
		                                                                </div>
		                                                            </div>
		                                                        </div>
		                                                    </div>
		                                                </div>
		                                            </div>
		                                            <div class="row">
		                                                <div class="col-6" id="account" style="display:none;">
		                                                    <div class="form-group row">
		                                                        <div class="col-md-4">
		                                                            <span>Account Number</span>
		                                                        </div>
		                                                        <div class="col-md-8">
		                                                            <div class="position-relative has-icon-left">
		                                                                <input type="text" id="accountNumber" class="form-control" name="accountNumber" placeholder="Account Number">
		                                                                <div class="form-control-position">
		                                                                    <i class="feather icon-stop-circle"></i>
		                                                                </div>
		                                                            </div>
		                                                        </div>
		                                                    </div>
		                                                </div>
		                                                <div class="col-6" id="ifsc" style="display:none;">
		                                                    <div class="form-group row">
		                                                        <div class="col-md-4">
		                                                            <span>IFSC Code</span>
		                                                        </div>
		                                                        <div class="col-md-8">
		                                                            <div class="position-relative has-icon-left">
		                                                                <input type="text" id="ifscCode" class="form-control" name="ifscCode" placeholder="IFSC Code">
		                                                                <div class="form-control-position">
		                                                                    <i class="feather icon-stop-circle"></i>
		                                                                </div> 
		                                                            </div>
		                                                        </div>
		                                                    </div>
		                                                </div>
		                                            </div>
	                                                <div class="row">
														<div class="col-md-8 offset-md-4">
															<button type="button" onclick="addNewUserDetails();" id="updateServicePaymentButton" class="btn btn-primary mr-1 mb-1">Add New User</button>
															<button style="display:none;" id="loadingUpdateServicePaymentButton" class="btn btn-danger mb-1" type="button" disabled>
																<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																Loading...
															</button>
														</div>
													</div>
												</div>
											</div>
										</form>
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
		<?php include 'base/footer.php'; ?>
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