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
		if(in_array(18, $user_roles) || in_array(19, $user_roles) || in_array(32, $user_roles))
		{		
			$mainPageName = "Organization Master";
			$subPageName = "List Organization";

			$org_id = $function->dataDecryption($_GET['value']);
			$org_select = "SELECT * FROM organization_master WHERE organization_id='$org_id'";
			$org_cat = mysqli_query($conn, $org_select);
			while($org_data = mysqli_fetch_assoc($org_cat))
			{
				$org_name = $org_data['organization_name'];
				$org_cust = $org_data['customer_id'];
				$org_branch = $org_data['branch_id'];
				$org_address = $org_data['organization_address'];
				$organization_cin = $org_data['organization_cin'];
				$organization_pan = $org_data['organization_pan'];
				$organization_gst = $org_data['organization_gst'];
				$organization_tan = $org_data['organization_tan'];
				$organization_pfr = $org_data['organization_pfr'];
				$organization_esicr = $org_data['organization_esicr'];
				$organization_ptax = $org_data['organization_ptax'];
				$organization_type = $org_data['organization_type'];
				$organization_nature = $org_data['organization_nature'];
				$organization_group = $org_data['organization_group'];
				$organization_gst_type = $org_data['organization_gst_type'];
				$is_gst_audited = $org_data['is_gst_audited'];
				$based_on_positivity = $org_data['based_on_positivity'];
				$based_on_lead = $org_data['based_on_lead'];
				$create_by = $org_data['create_by'];
				$create_on = $org_data['create_on'];
				$dedicated_manager = $org_data['dedicated_manager'];
				$organization_vill_town = $org_data['organization_vill_town'];
				$organization_district = $org_data['organization_district'];
				$organization_state = $org_data['organization_state'];
				$opening_balance = $org_data['opening_balance'];
				$previous_dues = $org_data['previous_dues'];
				$organization_remarks = $org_data['organization_remarks'];
				$organizationTurnOver = $org_data['organization_turn_over'];
			}
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Update Organization | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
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
					<section id="basic-horizontal-layouts">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header"> 
										<h4 class="card-title">Organization Details</h4>
									</div> 
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" action="backendFilesFolders/updateOrganizationBackend" method="POST" enctype="multipart/form-data">
												<input type="hidden" value="<?php echo $_GET['value'];?>" name="value">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Organization Name</span>
																</div>
																<div class="col-md-8">
																	<input type="text" id="organizationName" class="form-control" name="organizationName" placeholder="Organization Name" value="<?php echo $org_name;?>">
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Customer Name</span>
																</div>
																<div class="col-md-8">
																	<select id="customerName" class="form-control" name="customerName">
																		<option value="">-- Select Customer --</option>
																	<?php
																		$customer = mysqli_query($conn,"select * from customer_master where status='ACTIVE' order by first_name");
																		while($rowCustomer = mysqli_fetch_array($customer))
																		{
																			if($org_cust==$rowCustomer['customer_id'])
																			{
																	?>	
																		<option value="<?php echo $rowCustomer['customer_id'];?>" selected><?php echo $rowCustomer['first_name']." ".$rowCustomer['middle_name']." ".$rowCustomer['last_name'];?></option>
																	<?php
																			}
																			else
																			{
																	?>	
																		<option value="<?php echo $rowCustomer['customer_id'];?>"><?php echo $rowCustomer['first_name']." ".$rowCustomer['middle_name']." ".$rowCustomer['last_name'];?></option>
																	<?php
																			}
																		}
																	?>
																	</select>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Branch Name</span>
																</div>
																<div class="col-md-8">
																	<select id="branchId" class="form-control" name="branchId">
																		<option value="">-- Select Branch --</option>
																	<?php
																		$selectBranch = mysqli_query($conn,"select * from branch_details where status='Active' order by branch_name");
																		while($rowbranch = mysqli_fetch_array($selectBranch))
																		{
																			if($org_branch==$rowbranch['branch_id'])
																			{
																	?>	
																		<option value="<?php echo $rowbranch['branch_id'];?>" selected><?php echo $rowbranch['branch_name'];?></option>
																	<?php
																			}
																			else
																			{
																	?>	
																		<option value="<?php echo $rowbranch['branch_id'];?>"><?php echo $rowbranch['branch_name'];?></option>
																	<?php
																			}
																		}
																	?>
																	</select>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Organization Address</span>
																</div>
																<div class="col-md-8">
																	<textarea id="organizationAddress" class="form-control" name="organizationAddress" placeholder="Organization Address"><?php echo $org_address;?></textarea>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Sub City</span>
																</div>
																<div class="col-md-8">
																	<input type="text" id="organization_vill_town" class="form-control" name="organization_vill_town" placeholder="Sub City" value="<?php echo $organization_vill_town;?>">
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>District</span>
																</div>
																<div class="col-md-8">
																	<select name="districtOrganization" id="districtOrganization" class="form-control">
																		<option value="">-- Select District --</option>
																	<?php
																		$resultDistrict = mysqli_query($conn,"select * from district_details order by district_name");
																		while($rowDistrict = mysqli_fetch_array($resultDistrict))
																		{
																			if($rowDistrict['district_id']==$organization_district)
																			{
																	?>
																		<option value="<?php echo $rowDistrict['district_id'];?>" selected><?php echo $rowDistrict['district_name'];?></option>
																	<?php
																			}
																			else
																			{
																	?>
																		<option value="<?php echo $rowDistrict['district_id'];?>"><?php echo $rowDistrict['district_name'];?></option>
																	<?php
																			}
																		}
																	?>
																	</select>
																</div>
															</div>
														</div> 
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>State</span>
																</div>
																<div class="col-md-8">
																	<select name="stateOrganization" id="stateOrganization" class="form-control">
																		<option value="19">West Bengal</option>
																	</select>
																</div>
															</div>
														</div>
													</div>
													<div class="row">													
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>PAN Number</span> 
																</div>
																<div class="col-md-8">
																	<input type="text" id="organizationPan" class="form-control" name="organizationPan" placeholder="PAN Number" value="<?php echo $organization_pan;?>">
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>GST Number</span>
																</div>
																<div class="col-md-8">
																	<input type="text" id="organizationGst" class="form-control" name="organizationGst" placeholder="GST Number" value="<?php echo $organization_gst;?>">
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>PF</span>
																</div>
																<div class="col-md-8">
																	<input type="text" id="organizationPF" class="form-control" name="organizationPF" placeholder="PF" value="<?php echo $organization_pfr;?>">
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>ESIC</span>
																</div>
																<div class="col-md-8">
																	<input type="text" id="organizationESIC" class="form-control" name="organizationESIC" placeholder="ESIC" value="<?php echo $organization_esicr;?>">
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>P - TAX</span>
																</div>
																<div class="col-md-8">
																	<input type="text" id="organizationPtax" class="form-control" name="organizationPtax" placeholder="P - TAX" value="<?php echo $organization_ptax;?>">
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>TAN Number</span>
																</div>
																<div class="col-md-8">
																	<input type="text" id="organizationTan" class="form-control" name="organizationTan" placeholder="TAN Number" value="<?php echo $organization_tan;?>">
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>CIN Number</span>
																</div>
																<div class="col-md-8">
																	<input type="text" id="organizationCin" class="form-control" name="organizationCin" placeholder="CIN Number" value="<?php echo $organization_cin;?>">
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Organization Type</span>
																</div>
																<div class="col-md-8">
																	<select name="typeOrganization" id="typeOrganization" class="form-control">
																		<option value="LLP" <?php if($organization_type=="LLP"){echo "selected";}?>>LLP</option>
																		<option value="Company" <?php if($organization_type=="Company"){echo "selected";}?>>Company</option>
																		<option value="Partnership" <?php if($organization_type=="Partnership"){echo "selected";}?>>Partnership</option>
																		<option value="Proprietorship" <?php if($organization_type=="Proprietorship"){echo "selected";}?>>Proprietorship</option>
																		<option value="NGO" <?php if($organization_type=="NGO"){echo "selected";}?>>NGO</option>
																	</select>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Organization Nature</span>
																</div>
																<div class="col-md-8">
																	<select name="natureOrganization" id="natureOrganization" class="form-control">
																		<option value="Manufacturing" <?php if($organization_nature=="Manufacturing"){echo "selected";}?>>Manufacturing</option>
																		<option value="Retail All Others" <?php if($organization_nature=="Retail All Others"){echo "selected";}?>>Retail All Others</option>
																		<option value="Retail Medicine" <?php if($organization_nature=="Retail Medicine"){echo "selected";}?>>Retail Medicine</option>
																		<option value="Trading(CNF/Wholeseller)" <?php if($organization_nature=="Trading(CNF/Wholeseller)"){echo "selected";}?>>Trading(CNF/Wholeseller)</option>
																		<option value="Works Contractor" <?php if($organization_nature=="Works Contractor"){echo "selected";}?>>Works Contractor</option>
																		<option value="Others Services" <?php if($organization_nature=="Others Services"){echo "selected";}?>>Others Services</option>
																	</select>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Organization Group</span>
																</div>
																<div class="col-md-8">
																	<select name="groupOrganization" id="groupOrganization" class="form-control">
																		<option value="Regular Others" <?php if($organization_group=="Regular Others"){echo "selected";}?>>Regular Others</option>
																	</select>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>GST Type</span>
																</div>
																<div class="col-md-8">
																	<select name="gstTypeOrganization" id="gstTypeOrganization" class="form-control">
																		<option value="Regular" <?php if($organization_gst_type=="Regular"){echo "selected";}?>>Regular</option>
																		<option value="Composit" <?php if($organization_gst_type=="Composit"){echo "selected";}?>>Composit</option>
																		<option value="Not Applicable" <?php if($organization_gst_type=="Not Applicable"){echo "selected";}?>>Not Applicable</option>
																	</select>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Audit Status</span>
																</div>
																<div class="col-md-8">
																	<select name="auditStatusOrganization" id="auditStatusOrganization" class="form-control"> 
																		<option value="Audited" <?php if($is_gst_audited=="Audited"){echo "selected";}?>>Audited</option>
																		<option value="Non Audited" <?php if($is_gst_audited=="Non Audited"){echo "selected";}?>>Non Audited</option>
																	</select>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Positivity Status</span>
																</div>
																<div class="col-md-8">
																	<select name="positivityStatusOrganization" id="positivityStatusOrganization" class="form-control">
																		<option value="Positive" <?php if($based_on_positivity=="Positive"){echo "selected";}?>>Positive</option> 
																		<option value="Negative" <?php if($based_on_positivity=="Negative"){echo "selected";}?>>Negative</option>
																		<option value="Confused" <?php if($based_on_positivity=="Confused"){echo "selected";}?>>Confused</option>
																		<option value="Block Listed" <?php if($based_on_positivity=="Block Listed"){echo "selected";}?>>Block Listed</option>
																	</select>
																</div>
															</div>
														</div>
													<?php
														if($_SESSION['userDataLenstaxCrm']['user_role']=='1') 
														{
													?>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Lead Status</span>
																</div>
																<div class="col-md-8">
																	<select name="leadStatusOrganization" id="leadStatusOrganization" class="form-control">
																		<option value=" ">Select Status</option>
																		<option value="Bengal Legal" <?php if($based_on_lead=="Bengal Legal"){echo "selected";}?>>Bengal Legal</option>
																		<option value="Lenstax" <?php if($based_on_lead=="Lenstax"){echo "selected";}?>>Lenstax</option>
																		<option value="New" <?php if($based_on_lead=="New"){echo "selected";}?>>New</option>
																		<option value="New" <?php if($based_on_lead=="Upcoming New"){echo "selected";}?>>Upcoming New</option>
																		<option value="Agent New" <?php if($based_on_lead=="Agent New"){echo "selected";}?>>Agent New</option>
																	</select>
																</div>
															</div>
														</div>
													<?php
														}
													?>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Registration Date</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left"> 
																		<input type="date" id="registrationDate" name="registrationDate" placeholder="Registration Date" class="form-control" value="<?php echo $org_data['organization_registration_date'];?>">
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Opening Balance</span>
																</div>
																<div class="col-md-8">
																	<input type="text" id="openingBalance" class="form-control" name="openingBalance" placeholder="Opening Balance" value="<?php echo $opening_balance;?>"> 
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
																		<input type="number" id="approxTurnover" name="approxTurnover" placeholder="Trunover (Approx)" class="form-control" value="<?php echo $organizationTurnOver;?>">
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">														
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Upload Basic Documents</span>
																</div>
																<div class="col-md-8">
																	<button type="button" id="addMore" class="btn btn-outline-info round mr-1 mb-1 waves-effect waves-light" onclick="addVariant()"><span><i class="feather icon-plus"></i></span>Add Documents</button>
																</div>
															</div>
														</div>
													</div>
													<div class="from-group row" id="variantSection"></div>																
													<div class="row">
														<div class="col-12">
															<div class="form-group row">
																<div class="col-md-12">
																	<span>About Organisation</span>
																</div> 
																<div class="col-md-12">
																	<textarea id="aboutOrganization" class="form-control" name="aboutOrganization" placeholder="About Organisation"><?php echo $organization_remarks;?></textarea>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-8 offset-md-4">
															<button type="submit" class="btn btn-primary mr-1 mb-1">Submit</button>
															<button type="reset" class="btn btn-outline-warning mr-1 mb-1">Reset</button>
														</div>
													</div>
													<script>
														let variantCount = 0;
														function addVariant() 
														{
														    if (variantCount < 10) { // Update the limit to 10
														        $('#variantSection').append(`
														            <div class="col-6 variantBlock">
														                <div class="form-group row">
														                    <div class="col-md-4">
														                        <input type="text" id="documentName" class="form-control" name="documentName[]" placeholder="Document Name">
														                    </div>
														                    <div class="col-md-8">
														                        <input type="file" class="form-control" name="uploadBill[]" placeholder="Upload Bill">
														                    </div>
														                </div>
														            </div>
														        `);
														        variantCount++;
														    } 
														    else 
														    {
														        alert("Maximum of 10 documents can be added.");
														    }
														}
													</script>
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
		<script src="app-assets/vendors/js/forms/validation/jqBootstrapValidation.js"></script>
		<script src="app-assets/vendors/js/pickers/pickadate/picker.js"></script>
		<script src="app-assets/vendors/js/pickers/pickadate/picker.date.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
		<script src="app-assets/js/scripts/pages/app-user.js"></script>
		<script src="app-assets/js/scripts/navs/navs.js"></script>
		<script>
			$('.add-more').click(function(){
				var html = $(".after-add-more").first().clone();
				$(html).find(".change").html("<a class='btn btn-danger remove'>- Remove</a>");
				$(".after-add-more").last().after(html);
			});
         
			$("body").on("click",".remove",function(){ 
				$(this).parents(".after-add-more").remove();
			});
			
			function assignModal()
			{
				$('#service_assign_modal').modal('show');
			}
			function documentUpload(order_id)
			{
				$('#serviceSubscribe').val(order_id);
				$('#modalUploadImage').modal('show');
			}
			function updateOrganization(x)
			{
				location.href="updateOrganization?value="+x;
			}
			function getsubService()
			{
				var org = $('#org_id').val();
				service_id = $('#service_id').val();
				if(service_id!="")
				{
					var datastring = "service_id="+service_id+"&org="+org;
					$.ajax({
						type: "POST",
						url: 'module/getSubService.php',
						data: datastring,
						success: function(result)
						{
							document.getElementById("sub_service").innerHTML = result;
						}
					});
				}
			}
			function assignService()
			{
				var org = $('#org_id').val();
				var customer = $('#customer_id').val();
				var service_id = $('#service_id').val();
				var service_charge = $('#service_charge').val();
				var sub_service = $('#sub_service').val();
				var service_charge_cycle = $('#service_cycle').val();
				
				var datastring = "service_id=" + service_id + "&customer_id=" + customer + "&org_id=" + org + "&service_charge=" + service_charge + "&sub_service=" + sub_service + "&service_charge_cycle=" + service_charge_cycle
            
				$.ajax({
					type: "POST",
					url: 'module/assignNewService.php',
					data: datastring,
					success: function(result)
					{
						str1=result;
						str1=str1.trim();
						
						if(!(str1.localeCompare("1")))
						{
							alert("New Service Created Successfully !!!");
							var locationUrl = <?php echo '"'.$_GET['value'].'"';?>;
							location.href="manageOrganization?activeTab=information&value="+locationUrl;
						}
						else if(!(str1.localeCompare("2")))
						{
							alert("Error In Service Table !!!");
							return;
						}
						else
						{
							alert("Database error "+result+" !!!");
							return;
						}
					}
				});
			}
			function updateAssignee(x)
			{
				if(confirm("Are You Sure You Want To Update This Asignee?"))
				{
					updateAssignee = $('#updateAssignee'+x).val();
					serviceCharge = $('#serviceCharge'+x).val();
					counter = $('#counter'+x).val();
					var datastring="updateAssignee="+updateAssignee+"&serviceCharge="+serviceCharge+"&counter="+counter;
					$.ajax({
						type: "POST",
						url: 'module/updateAssignee.php',
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Asignee Update Successfully !!!");
								var locationUrl = <?php echo '"'.$_GET['value'].'"';?>;
								location.href="manageOrganization?activeTab=details&value="+locationUrl;
							}
							else
							{
								alert("Database error "+result+" !!!");
								return;
							}
						}
					});
				}
			}
			function deleteAssignee(x)
			{
				if(confirm("Are You Sure You Want To Delete This Service?"))
				{
					counter = $('#counter'+x).val();
					var datastring="counter="+counter;
					$.ajax({
						type: "POST",
						url: 'module/deleteServiceDetails.php',
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Deleted Successfully !!!");
								var locationUrl = <?php echo '"'.$_GET['value'].'"';?>;
								location.href="manageOrganization?activeTab=details&value="+locationUrl;
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Deleted Successfully !!!");
								return;
							}
							else
							{
								alert("Database error "+result+" !!!");
								return;
							}
						}
					});
				}
			}
			function updateServiceLog(x)
			{
				if(confirm("Are You Sure You Want To Update Log?"))
				{
					rowValue = $('#rowValue'+x).val();
					fileStatus = $('#fileStatus'+x).val();
					auditType = $('#auditType'+x).val();
					customerValue = $('#customerValue'+x).val();
					forPeriod = $('#forPeriod'+x).val();
					filingDate = $('#filingDate'+x).val();
					serviceDueDate = $('#serviceDueDate'+x).val();
					
					var datastring="fileStatus="+fileStatus+"&auditType="+auditType+"&customerValue="+customerValue+"&forPeriod="+forPeriod+"&filingDate="+filingDate+"&serviceDueDate="+serviceDueDate+"&rowValue="+rowValue;
					$.ajax({
						type: "POST",
						url: 'module/updateServiceLog.php',
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Log Updated Successfully !!!");
								var locationUrl = <?php echo '"'.$_GET['value'].'"';?>;
								location.href="manageOrganization?activeTab=process&value="+locationUrl;
							}
							else
							{
								alert("Database error "+result+" !!!");
								return;
							}
						}
					});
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