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
		if(in_array(112, $user_roles))
		{
			$mainPageName = "Marketing Staff Master";
			$subPageName = "List Marketing Staff";

			$userId = $function->dataDecryption($_GET['value']);
			$selectUser = mysqli_query($conn,"select * from user_maketing_table where user_id='".$userId."'");
			$rowUser = mysqli_fetch_array($selectUser);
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
		<script>
			function addNewUserDetails()
			{
				document.getElementById("updateServicePaymentButton").style.display = "none";
				document.getElementById("loadingUpdateServicePaymentButton").style.display = "block";
				
				fullNameUser=document.getElementById("fullNameUser").value;
				addressUser=document.getElementById("addressUser").value;
				emailIdUser=document.getElementById("emailIdUser").value;
				contactUser=document.getElementById("contactUser").value;
				alternatenoUser=document.getElementById("alternatenoUser").value;
				username=document.getElementById("username").value;
				passwordUser=document.getElementById("passwordUser").value;
				branchUser=document.getElementById("branchUser").value;
				
				if(fullNameUser=="")
				{
					alert("Please Provide Full Name Of The User Befor Submit");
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
				else if(branchUser=="")
				{
					alert("Please Select Branch Befor Submit");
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
				<div class="content-header row">
					<div class="content-header-left col-md-9 col-12 mb-2">
						<div class="row breadcrumbs-top">
							<div class="col-12">
								<h2 class="content-header-title float-left mb-0">Order</h2>
								<div class="breadcrumb-wrapper col-12">
									<ol class="breadcrumb">
										<li class="breadcrumb-item"><a href="index">Home</a></li>
										<li class="breadcrumb-item"><a href="orders-list-view">Order Master</a></li> 
										<li class="breadcrumb-item active">Create Order</li>
									</ol>
								</div>
							</div>
						</div>
					</div>
					<div class="content-header-right text-md-right col-md-3 col-12 d-md-block d-none">
						<div class="form-group breadcrum-right">
							<div class="dropdown">
								<button class="btn-icon btn btn-primary btn-round btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="feather icon-settings"></i></button>
								<div class="dropdown-menu dropdown-menu-right"><a class="dropdown-item" href="#">Chat</a><a class="dropdown-item" href="#">Email</a><a class="dropdown-item" href="#">Calendar</a></div>
							</div>
						</div>
					</div>
				</div>
				<div class="content-body">
					<!-- Dashboard Ecommerce Starts -->
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Update Order</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="backendFilesFolders/editMarketingStaffBackend" method="POST" enctype="multipart/form-data">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
                                                            <div class="form-group row">
                                                                <div class="col-md-4">
                                                                    <span>Select DM</span>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <div class="position-relative has-icon-left">
                                                                        <select id="selectDM" name="selectDM" class="form-control">
                                                                            <option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select DM</option>
                                                                        <?php
                                                                            $selectDM = mysqli_query($conn,"select * from user_table where user_id not in ('1000001') and status = 'ACTIVE'");
                                                                            while ($rowDM = mysqli_fetch_array($selectDM)) 
                                                                            { 
                                                                        ?>
                                                                             <option value="<?php echo $rowDM['user_id']; ?>"<?php if($rowDM['user_id']==$rowUser['parent_id']){echo "selected";}?>>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowDM['first_name']." ".$rowDM['last_name'];?></optio>
                                                                        <?php
                                                                            }
                                                                        ?>
                                                                        </select>
                                                                        <div class="form-control-position">
                                                                            <i class="feather icon-truck"></i>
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
																	<span>Full Name</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="fullNameUser" name="fullNameUser" placeholder="Full Name" class="form-control" value="<?php echo $rowUser['full_name'];?>" required>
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
																	<span>Phone No.</span> 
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
														<div class="col-6">
															<div class="form-group row"> 
																<div class="col-md-4">
																	<span>Alternate No.</span> 
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" id="alternatenoUser" name="alternatenoUser" placeholder="Mobile" class="form-control" required value="<?php echo $rowUser['mobile'];?>">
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
																	<span>Online Payment Number</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="onlinePayUser" name="onlinePayUser" placeholder="Mobile" class="form-control" required value="<?php echo $rowUser['online_payment_number'];?>">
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
																	<span>User ID</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="username" name="username" placeholder="username" class="form-control" value="<?php echo $function->dataDecryption($rowUser['user_name']);?>" required> 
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
																	<span>Choose Staff Location</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="branchUser" name="branchUser" class="select2 form-control">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Staff Location</option>
																		<?php
																			$query1 = mysqli_query($conn,"SELECT * from marketing_staff_location_details");
																			while ($fetch1 = mysqli_fetch_array($query1))
																			{
																		?>
																			<option value="<?php echo $fetch1['location_id'];?>" <?php if($rowUser['branch_id']==$fetch1['location_id']){echo "selected";}?>>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $fetch1['location_name'];?></option>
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
																		<img id="blah" src="marketingUserImage/<?php echo $rowUser['image_file'];?>" style="height:200px;width:200px;" alt="your image" />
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
	</body>
</html>
<?php
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='editMarketingStaff';</script>"; 
		}	
	}
?>