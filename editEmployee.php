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
			$subPageName = "List Employee";

			$userId = $function->dataDecryption($_GET['value']);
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
										<h4 class="card-title">Update Employee</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="backendFilesFolders/editEmployeeBackend" method="POST" enctype="multipart/form-data">
											<?php
												$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$userId."'");
												$rowUser = mysqli_fetch_array($selectUser);

												$selectBankDetails = mysqli_query($conn,"select * from user_bank_details where user_id='".$userId."'");
												$rowBankDetails = mysqli_fetch_array($selectBankDetails);
											?>	
											<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>First Name</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="firstNameUser" name="firstNameUser" placeholder="First Name" class="form-control" value="<?php echo $rowUser['first_name'];?>" required>
																		<input type="hidden" id="userId" name="userId" value="<?php echo $_GET['value'];?>">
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
																		<input type="text" id="middleNameUser" name="middleNameUser" placeholder="Middle Name" class="form-control" value="<?php echo $rowUser['middle_name'];?>">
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
																		<input type="text" id="lastNameUser" name="lastNameUser" placeholder="Last Name" class="form-control" value="<?php echo $rowUser['last_name'];?>" required>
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
																			<option value="male" <?php if($rowUser['gender']=='male') {echo "selected";} ?>>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Male</option>
																			<option value="female" <?php if($rowUser['gender']=='female') {echo "selected";} ?>>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Female</option>
																			<option value="other" <?php if($rowUser['gender']=='other') {echo "selected";} ?>>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Other</option>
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
																		<textarea id="addressUser" name="addressUser" placeholder="Address" class="form-control" required><?php echo $rowUser['address'];?></textarea>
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
																		<input type="number" id="pinCodeUser" name="pinCodeUser" placeholder="PIN Code" class="form-control" value="<?php echo $rowUser['pin_code'];?>">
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
																	<span>DoB</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="date" id="dobUser" name="dobUser" class="form-control" value="<?php echo $rowUser['dob'];?>" required>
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
																		<input type="email" id="emailIdUser" name="emailIdUser" placeholder="E - Mail ID" class="form-control" value="<?php echo $rowUser['email'];?>">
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
																		<input type="number" id="contactUser" name="contactUser" placeholder="Mobile" class="form-control" required value="<?php echo $rowUser['mobile'];?>">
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
																		<input type="text" id="username" name="username" placeholder="Username" class="form-control" value="<?php echo $function->dataDecryption($rowUser['username']);?>" required>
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
																		<input type="text" id="passwordUser" name="passwordUser" placeholder="Password" class="form-control" value="<?php echo $function->dataDecryption($rowUser['password']);?>" required>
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
																		<input type="text" id="upiIdUser" name="upiIdUser" placeholder="UPI ID" value="<?php echo $rowUser['upi_id'];?>" class="form-control" required>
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
																	<span>Role</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="roleUser" name="roleUser" class="select2 form-control">  
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select </option>
																		<?php
																			$query2 = mysqli_query($conn,"SELECT * from role_master");
																			while($fetch2 = mysqli_fetch_array($query2)) 
																			{
																		?>
																			<option value="<?php echo $fetch2['id'] ?>" <?php if($fetch2['id']==$rowUser['user_roll']) {echo "selected";} ?>>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $fetch2['role'] ?></option>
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
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select </option>
																		<?php
																			$query1 = mysqli_query($conn,"SELECT * from branch_details");
																			while ($fetch1 = mysqli_fetch_array($query1))
																			{
																		?>
																			<option value="<?php echo $fetch1['branch_id'] ?>" <?php if($fetch1['branch_id']==$rowUser['branch_id']) {echo "selected";} ?>>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $fetch1['branch_name']?></option>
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
																		<input type="text" id="designationUser" name="designationUser" placeholder="Enter Designation" value="<?php echo $rowUser['designation'];?>" class="form-control">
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
																		<input type="number" id="walletUser" name="walletUser" placeholder="Enter Amount" class="form-control" value="<?php echo $rowUser['credit_limit'];?>" required>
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
																		<textarea id="descriptionUser" name="descriptionUser" placeholder="Description" class="form-control"><?php echo $rowUser['description_user'];?></textarea>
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
																		<input type='file' onchange="readURL(this);" id="profileImage" class="form-control" name="profileImage" placeholder="Image">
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
																		if($rowUser['image_file']=="")
																		{
																	?>
																		<img id="blah" src="app-assets/images/portrait/small/default.jpg" style="height:200px;width:200px;" alt="your image" />
																	<?php
																		}
																		else
																		{
																	?>
																		<img id="blah" src="userImage/<?php echo $rowUser['image_file'];?>?v=<?php echo time(); ?>" style="height:200px;width:200px;" alt="your image" />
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
																	<span>Salary Status</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="selectSalaryBank" name="selectSalaryBank" class="form-control" onchange="openSalaryBankDiv();">
																			<option value="0" <?php if($rowUser['salary_status']==0) {echo "selected";} ?>>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;No</option>
																			<option value="1" <?php if($rowUser['salary_status']==1) {echo "selected";} ?>>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Yes</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-map"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6" id="basic">
		                                                    <div class="form-group row">
		                                                        <div class="col-md-4">
		                                                            <span>Basic</span>
		                                                        </div>
		                                                        <div class="col-md-8">
		                                                            <div class="position-relative has-icon-left">
		                                                                <input type="number" id="basicAmount" class="form-control" name="basicAmount" placeholder="Basic" value="<?php echo $rowUser['basic_amount'];?>">
		                                                                <div class="form-control-position">
		                                                                    <i class="feather icon-stop-circle"></i>
		                                                                </div>
		                                                            </div>
		                                                        </div>
		                                                    </div>
		                                                </div>
		                                            </div>
		                                            <div class="row">
		                                                <div class="col-6" id="bank"> 
		                                                    <div class="form-group row">
		                                                        <div class="col-md-4">
		                                                            <span>Bank Name</span>
		                                                        </div>
		                                                        <div class="col-md-8">
		                                                            <div class="position-relative has-icon-left">
		                                                                <input type="text" id="bankName" class="form-control" name="bankName" placeholder="Bank Name" value="<?php echo $rowBankDetails['bank_name'];?>">
		                                                                <div class="form-control-position">
		                                                                    <i class="feather icon-inbox"></i>
		                                                                </div>
		                                                            </div>
		                                                        </div>
		                                                    </div>
		                                                </div>
		                                                <div class="col-6" id="branch">
		                                                    <div class="form-group row">
		                                                        <div class="col-md-4">
		                                                            <span>Branch Name</span>
		                                                        </div>
		                                                        <div class="col-md-8">
		                                                            <div class="position-relative has-icon-left">
		                                                                <input type="text" id="branchName" class="form-control" name="branchName" placeholder="Branch Name" value="<?php echo $rowBankDetails['branch_name'];?>">
		                                                                <div class="form-control-position">
		                                                                    <i class="feather icon-inbox"></i>
		                                                                </div>
		                                                            </div>
		                                                        </div>
		                                                    </div>
		                                                </div>
		                                            </div>
		                                            <div class="row">
		                                                <div class="col-6" id="account">
		                                                    <div class="form-group row">
		                                                        <div class="col-md-4">
		                                                            <span>Account Number</span>
		                                                        </div>
		                                                        <div class="col-md-8">
		                                                            <div class="position-relative has-icon-left">
		                                                                <input type="text" id="accountNumber" class="form-control" name="accountNumber" placeholder="Account Number" value="<?php echo $rowBankDetails['account_number'];?>">
		                                                                <div class="form-control-position">
		                                                                    <i class="feather icon-stop-circle"></i>
		                                                                </div>
		                                                            </div>
		                                                        </div>
		                                                    </div>
		                                                </div>
		                                                <div class="col-6" id="ifsc" >
		                                                    <div class="form-group row">
		                                                        <div class="col-md-4">
		                                                            <span>IFSC Code</span>
		                                                        </div>
		                                                        <div class="col-md-8">
		                                                            <div class="position-relative has-icon-left">
		                                                                <input type="text" id="ifscCode" class="form-control" name="ifscCode" placeholder="IFSC Code" value="<?php echo $rowBankDetails['ifsc_code'];?>">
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
															<button type="button" onclick="addNewUserDetails();" id="updateServicePaymentButton" class="btn btn-primary mr-1 mb-1">Update User</button>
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
		<?php include 'base/footer.php'; ?>
		<script src="app-assets/vendors/js/vendors.min.js"></script>
		<script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
		<script src="app-assets/js/scripts/forms/select/form-select2.js"></script>
		<script>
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
				else
				{
					document.getElementById("formId").submit();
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