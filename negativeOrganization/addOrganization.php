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
    	if(in_array(18, $user_roles))
		{		
			$mainPageName = "Organization Master";
			$subPageName = "Add Organization"; 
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
		<link rel="shortcut icon" type="image/x-icon" href="./app-assets/images/ico/favicon.ico">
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
			function getDistrict()
			{
				stateOrganization=document.getElementById("stateOrganization").value;
				
				if(stateOrganization!="")
				{
					var datastring="stateCustomer="+stateOrganization;
					$.ajax({
						url: "backendFilesFolders/getDistrictDetails",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							document.getElementById("districtOrganization").innerHTML = result; 
						}
					});
				}
			}
			function addNewOrganizationDetails()
			{
				document.getElementById("updateServicePaymentButton").style.display = "none";
				document.getElementById("loadingUpdateServicePaymentButton").style.display = "block";
				
				customerID = $('#customerId').val();
				nameOrganization = $('#nameOrganization').val();
				addressOrganization = $('#addressOrganization').val();
				villTown = $('#villTown').val();
				stateOrganization = $('#stateOrganization').val();
				districtOrganization = $('#districtOrganization').val();
				panNumber = $('#panNumber').val();
				typeOrganization = $('#typeOrganization').val();
				gstTypeOrganization = $('#gstTypeOrganization').val();
				auditStatusOrganization = $('#auditStatusOrganization').val();
				positivityStatusOrganization = $('#positivityStatusOrganization').val();
				leadStatusOrganization = $('#leadStatusOrganization').val();
				natureOrganization = $('#natureOrganization').val();
				dedicatedManager = $('#dedicatedManager').val();
				aboutOrganization = $('#aboutOrganization').val();
				registrationDate = $('#registrationDate').val();
				approxTurnover = $('#approxTurnover').val();
				
				if(customerID=="")
				{
					alert("Please Customer Name.");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}
				else if(nameOrganization=="")
				{
					alert("Please Provide Organization Name.");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}
				else if(panNumber=="")
				{
					alert("Please Provide PAN Number.");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}
				else
				{
					nameOrganization = nameOrganization.replace("&","~");
					addressOrganization = addressOrganization.replace("&","~");
					aboutOrganization = aboutOrganization.replace("&","~");
					villTown = villTown.replace("&","~"); 
					var datastring = "nameOrganization="+nameOrganization+"&addressOrganization="+addressOrganization+"&villTown="+villTown+"&stateOrganization="+stateOrganization+"&districtOrganization="+districtOrganization+"&panNumber="+panNumber+"&gstTypeOrganization="+gstTypeOrganization+"&auditStatusOrganization="+auditStatusOrganization+"&typeOrganization="+typeOrganization+"&positivityStatusOrganization="+positivityStatusOrganization+"&leadStatusOrganization="+leadStatusOrganization+"&natureOrganization="+natureOrganization+"&dedicatedManager="+dedicatedManager+"&aboutOrganization="+aboutOrganization+"&customerID="+customerID+"&registrationDate="+registrationDate+"&approxTurnover="+approxTurnover; 
					$.ajax({
						type: 'POST',
						url: 'backendFilesFolders/addOrganizationBackend',
						data: datastring,
						success: function (result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Organization Added Successfully !!!");
								location.reload();
							}
							else
							{
								alert("Database error "+result+" !!!");
								document.getElementById("updateServicePaymentButton").style.display = "block";
								document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
								return;
							}
						}
					});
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
										<h4 class="card-title">Add New Organization</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" >
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Customer</span>
																</div>
																<div class="col-md-8"> 
																	<div class="position-relative has-icon-left">
																		<select id="customerId" name="customerId" class="select2 form-control">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Customer </option>
																		<?php
																			$customer = mysqli_query($conn,"select * from customer_master where status='ACTIVE' order by first_name");
																			while($rowCustomer = mysqli_fetch_array($customer))
																			{
																		?>	
																			<option value="<?php echo $rowCustomer['customer_id'];?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowCustomer['first_name']." ".$rowCustomer['middle_name']." ".$rowCustomer['last_name']."(".$rowCustomer['customer_id'].")";?></option>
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
																	<span>Organization Name</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="nameOrganization" name="nameOrganization" placeholder="Organization Name" class="form-control" required>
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
																	<span>PAN Number</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="panNumber" name="panNumber" placeholder="PAN Number" class="form-control">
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
																		<textarea name="addressOrganization" id="addressOrganization" placeholder="Address" class="form-control" required></textarea>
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
																		<select id="stateOrganization" name="stateOrganization" class="select2 form-control" onchange="getDistrict();">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select State </option>
																			<option value="19">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;West Bengal</option>
																			<option value="21">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Odisha</option>
																			<option value="22">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Assam</option>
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
																		<select id="districtOrganization" name="districtOrganization" class="form-control">
																		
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
																		<input type="text" id="villTown" name="villTown" placeholder="Sub City" class="form-control">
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
																	<span>GST Type</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select name="gstTypeOrganization" id="gstTypeOrganization" class="form-control">
																			<option value="Regular">Regular</option>
																			<option value="Composit">Composit</option>
																			<option value="Not Applicable">Not Applicable</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-aperture"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div> 
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Registration Date</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left"> 
																		<input type="date" id="registrationDate" name="registrationDate" placeholder="Registration Date" class="form-control" value="0">
																		<div class="form-control-position">
																			<i class="feather icon-check-circle"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Organization Type</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select name="typeOrganization" id="typeOrganization" class="form-control">
																			<option value="Company">Company</option>
																			<option value="Partnership">Partnership</option>
																			<option value="Proprietorship">Proprietorship</option>
																			<option value="NGO">NGO</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-check-circle"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Nature</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select name="natureOrganization" id="natureOrganization" class="form-control">
																			<option value="Manufacturing">Manufacturing</option>
																			<option value="Retail All Others">Retail All Others</option>
																			<option value="Retail Medicine">Retail Medicine</option>
																			<option value="Trading(CNF/Wholeseller)">Trading(CNF/Wholeseller)</option>
																			<option value="Works Contractor">Works Contractor</option>
																			<option value="Others Services">Others Services</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-check-circle"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Audit Status</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select name="auditStatusOrganization" id="auditStatusOrganization" class="form-control">
																			<option value="Audited">Audited</option>
																			<option value="Non Audited">Non Audited</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-check-circle"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Lead Status</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left"> 
																		<select name="leadStatusOrganization" id="leadStatusOrganization" class="form-control">
																			<option value="Bengal Legal">Bengal Legal</option>
																			<option value="Lenstax">Lenstax</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-check-circle"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Trunover (Approx)</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left"> 
																		<input type="number" id="approxTurnover" name="approxTurnover" placeholder="Trunover (Approx)" class="form-control" value="0">
																		<div class="form-control-position">
																			<i class="feather icon-check-circle"></i>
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
																	<span>Dedicated Manager</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select name="dedicatedManager" id="dedicatedManager" class="select2 form-control">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-- Select Dedicated Manager --</option>
																		<?php
																			$resultManager = mysqli_query($conn,"select * from user_table where status='ACTIVE' order by first_name");
																			while($rowManager = mysqli_fetch_array($resultManager))
																			{
																		?>
																			<option value="<?php echo $rowManager['user_id'];?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowManager['first_name']." ".$rowManager['last_name'];?></option>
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
														<div class="col-12">
															<div class="form-group row">
																<div class="col-md-12">
																	<span>About Organisation</span>
																</div>
																<div class="col-md-12">
																	<textarea id="aboutOrganization" class="form-control" name="aboutOrganization" placeholder="About Organisation"></textarea>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-8 offset-md-4">
															<button type="button" onclick="addNewOrganizationDetails();" id="updateServicePaymentButton" class="btn btn-primary mr-1 mb-1">Add New Organization</button>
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