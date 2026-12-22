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
			$subPageName = "Add Upcoming New Organization"; 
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
				background: linear-gradient(135deg, #00b09b 0%, #96c93d 100%);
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
				border-color: #96c93d;
				box-shadow: 0 0 0 0.2rem rgba(150, 201, 61, 0.25);
			}
			.btn-primary {
				background: linear-gradient(135deg, #00b09b 0%, #96c93d 100%) !important;
				border: none;
				box-shadow: 0 4px 15px rgba(0, 176, 155, 0.4);
				transition: all 0.3s;
			}
			.btn-primary:hover {
				transform: translateY(-2px);
				box-shadow: 0 8px 20px rgba(0, 176, 155, 0.6);
			}
		</style>
		<script>
			function getDistrictOrganization()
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

            function getDistrictCustomer()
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

            function toggleCustomerSection() {
                var isNew = document.getElementById('isNewCustomer').checked;
                if(isNew) {
                    document.getElementById('existingCustomerSection').style.display = 'none';
                    document.getElementById('newCustomerSection').style.display = 'block';
                } else {
                    document.getElementById('existingCustomerSection').style.display = 'block';
                    document.getElementById('newCustomerSection').style.display = 'none';
                }
            }

			function addNewOrganizationDetails()
			{
				document.getElementById("updateServicePaymentButton").style.display = "none";
				document.getElementById("loadingUpdateServicePaymentButton").style.display = "block";
				
                var formData = new FormData(document.getElementById('formId'));

                // Handle Checkbox for isNewCustomer
                if(document.getElementById('isNewCustomer').checked) {
                    formData.append('isNewCustomer', '1');
                } else {
                    formData.append('isNewCustomer', '0');
                    if(document.getElementById('customerId').value=="")
                    {
                        alert("Please Select Customer.");
                        document.getElementById("updateServicePaymentButton").style.display = "block";
                        document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
                        return;
                    }
                }

                // Mandatory Checks: Branch and Dedicated Manager
                var branchId = document.getElementById('branchId').value;
                var dedicatedManager = document.getElementById('dedicatedManager').value;
                var nameOrganization = document.getElementById('nameOrganization').value;

                if(nameOrganization.trim() === "") {
                    alert("Please Provide Organization Name.");
                    document.getElementById("updateServicePaymentButton").style.display = "block";
                    document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
                    return;
                }

                if(branchId == "") {
                    alert("Please Select Branch.");
                    document.getElementById("updateServicePaymentButton").style.display = "block";
                    document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
                    return;
                }
                if(dedicatedManager == "") {
                    alert("Please Select Dedicated Manager.");
                    document.getElementById("updateServicePaymentButton").style.display = "block";
                    document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
                    return;
                }

				$.ajax({
					type: 'POST',
					url: 'backendFilesFolders/addUpcomingNewOrganizationBackend',
					data: formData,
                    contentType: false,
                    processData: false,
					success: function (result)
					{
						str1=result;
						str1=str1.trim();
						
						if(!(str1.localeCompare("1")))
						{
							alert("Upcoming New Organization Added Successfully !!!");
							location.reload();
						}
						else
						{
							alert("Database error: "+result);
							document.getElementById("updateServicePaymentButton").style.display = "block";
							document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
							return;
						}
					}
				});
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
										<h4 class="card-title" style="margin-left: 10px;">Add Upcoming New Organization</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId">
												<div class="form-body">
													<div class="row">
                                                        <div class="col-12 mb-2">
                                                            <div class="custom-control custom-switch custom-switch-primary">
                                                                <p class="mb-0">Customer Selection Mode:</p>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="mr-1">Select Existing</span>
                                                                    <div class="custom-control custom-switch">
                                                                        <input type="checkbox" class="custom-control-input" id="isNewCustomer" onchange="toggleCustomerSection()">
                                                                        <label class="custom-control-label" for="isNewCustomer"></label>
                                                                    </div>
                                                                    <span class="ml-1">Add New</span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Existing Customer Section -->
														<div class="col-6" id="existingCustomerSection">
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

                                                        <!-- New Customer Section (Hidden by Default) -->
                                                        <div class="col-12" id="newCustomerSection" style="display:none; border: 1px dashed #d9d9d9; padding: 15px; border-radius: 5px; margin-bottom: 15px;">
                                                            <h5 class="mb-2">New Customer Details</h5>
                                                            <div class="row">
                                                                <div class="col-4">
                                                                    <div class="form-group">
                                                                        <label>First Name</label>
                                                                        <input type="text" id="firstNameCustomer" name="firstNameCustomer" placeholder="First Name" class="form-control">
                                                                    </div>
                                                                </div>
                                                                <div class="col-4">
                                                                    <div class="form-group">
                                                                        <label>Middle Name</label>
                                                                        <input type="text" id="middleNameCustomer" name="middleNameCustomer" placeholder="Middle Name" class="form-control">
                                                                    </div>
                                                                </div>
                                                                <div class="col-4">
                                                                    <div class="form-group">
                                                                        <label>Last Name</label>
                                                                        <input type="text" id="lastNameCustomer" name="lastNameCustomer" placeholder="Last Name" class="form-control">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                        <label>Address</label>
                                                                        <textarea id="addressCustomer" name="addressCustomer" placeholder="Address" class="form-control"></textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                        <label>Select State</label>
                                                                        <select id="stateCustomer" name="stateCustomer" class="select2 form-control" onchange="getDistrictCustomer();" style="width:100%;">
                                                                            <option value="">Select State </option>
                                                                            <?php
                                                                                $selectState = mysqli_query($conn,"select * from state_master where status='1'");
                                                                                while($rowState = mysqli_fetch_array($selectState)) {
                                                                            ?>
                                                                            <option value="<?php echo $rowState['state_id'];?>"><?php echo $rowState['state_name'];?></option>
                                                                            <?php } ?>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                        <label>Select District</label>
                                                                        <select id="districtCustomer" name="districtCustomer" class="select2 form-control"></select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                        <label>Sub City</label>
                                                                        <input type="text" id="subCityCustomer" name="subCityCustomer" placeholder="Sub City" class="form-control">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                        <label>PIN Code</label>
                                                                        <input type="number" id="pinCodeCustomer" name="pinCodeCustomer" placeholder="PIN Code" class="form-control">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                        <label>E - Mail ID</label>
                                                                        <input type="email" id="emailIdCustomer" name="emailIdCustomer" placeholder="E - Mail ID" class="form-control">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                        <label>Mobile</label>
                                                                        <input type="number" id="contactCustomer" name="contactCustomer" placeholder="Mobile" class="form-control">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                        <label>Alternate Contact</label>
                                                                        <input type="number" id="contactAltCustomer" name="contactAltCustomer" placeholder="Alternate Contact" class="form-control">
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-group">
                                                                        <label>Description</label>
                                                                        <textarea id="descriptionCustomer" name="descriptionCustomer" placeholder="Description" class="form-control"></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Branch</span>
																</div>
																<div class="col-md-8"> 
																	<div class="position-relative has-icon-left">
																		<select id="branchId" name="branchId" class="select2 form-control">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Branch </option>
																		<?php
																			$selectBranch = mysqli_query($conn,"select * from branch_details where status='Active' order by branch_name");
																			while($rowbranch = mysqli_fetch_array($selectBranch))
																			{
																		?>	
																			<option value="<?php echo $rowbranch['branch_id'];?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowbranch['branch_name'];?></option>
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
																		<input type="text" id="nameOrganization" name="nameOrganization" placeholder="Organization Name" class="form-control">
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
																		<textarea name="addressOrganization" id="addressOrganization" placeholder="Address" class="form-control"></textarea>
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
																		<select id="stateOrganization" name="stateOrganization" class="select2 form-control" onchange="getDistrictOrganization();">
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
																		<select id="districtOrganization" name="districtOrganization" class="select2 form-control">
																		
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
																			<option value="LLP">LLP</option>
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
															<button type="button" onclick="addNewOrganizationDetails();" id="updateServicePaymentButton" class="btn btn-primary mr-1 mb-1">Add Upcoming New Organization</button>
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