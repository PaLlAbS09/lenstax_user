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
    	if(in_array(32, $user_roles))
		{		
			$mainPageName = "Manage Organization";
			$subPageName = "My Organization";

			$org_id = $function->dataDecryption($_GET['value']);
			$org_cat = mysqli_query($conn,"SELECT * FROM organization_master WHERE organization_id='$org_id'");
			while($org_data = mysqli_fetch_assoc($org_cat))
			{
				$org_name = $org_data['organization_name'];
				$org_cust = $org_data['customer_id'];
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
				$relationship_manager = $org_data['relationship_manager']; 
				$opening_balance = $org_data['opening_balance']-$org_data['deducted_amount']; 
				$organization_remarks = $org_data['organization_remarks'];  
			}
			
			$spoc_select = mysqli_query($conn, "SELECT * FROM customer_master WHERE customer_id='$org_cust'");
			while($spoc_data = mysqli_fetch_assoc($spoc_select))
			{
				$first_name = $spoc_data['first_name'];
				$last_name = $spoc_data['last_name'];
				$middle_name = $spoc_data['middle_name'];
				$email = $spoc_data['email'];
				$mobile = $spoc_data['mobile'];
				$address = $spoc_data['address'];
				$status = $spoc_data['block_status'];
			}
			$userSelect = mysqli_query($conn, "SELECT * FROM user_table WHERE user_id='$dedicated_manager'");
			while($userData = mysqli_fetch_assoc($userSelect))
			{
				$first_nameDM = $userData['first_name'];
				$last_nameDM = $userData['last_name'];
				$middle_nameDM = $userData['middle_name'];
			} 
?>
<!DOCTYPE html> 
<html class="loading" lang="en" data-textdirection="ltr">
	<head> 
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Manage Organization | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/plugins/forms/validation/form-validation.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/select/select2.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/pickers/pickadate/pickadate.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/pages/app-user.css">
		<link rel="stylesheet" type="text/css" href="assets/css/style.css">
		<script src="https://cdn.ckeditor.com/4.6.2/full/ckeditor.js"></script> 
	</head>
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
		<?php include 'base/header.php'; ?>
		<?php include 'base/menubar.php'; ?>
		<div class="app-content content">
			<div class="content-overlay"></div>
			<div class="header-navbar-shadow"></div>
			<div class="content-wrapper">
				<?php include 'base/breadcrumb.php'; ?>
				<div class="content-header row"></div>
				<div class="content-body">
					<section class="users-edit">
						<div class="card">
							<div class="card-header">
								<h4 class="card-title">Manage Organization</h4>
								<div style="padding-right: 650px;">
									<ol class="breadcrumb">
										<!-- <a href="#"> -->
	                                        <!-- <div class="chip chip-warning mr-1 mt-2">
	                                            <div class="chip-body">
	                                                <div class="avatar">
	                                                    <div class="avatar-content">
	                                                        VL
	                                                    </div>
	                                                </div>
	                                                <span class="chip-text">View Ledger</span>
	                                            </div>
	                                        </div> -->
	                                    <!-- </a> -->
									</ol>
								</div>
							</div> 
							<div class="card-content">
								<div class="card-body">
									<p class="mt-1">
										<a href="manageOrganization?activeTab=information&value=<?php echo $_GET['value'];?>" target="_blank">
	                                        <div class="chip chip-danger mr-1">
	                                            <div class="chip-body">
	                                                <div class="avatar">
	                                                    <div class="avatar-content">
	                                                        MO
	                                                    </div>
	                                                </div>
	                                                <span class="chip-text">Manage Organization</span> 
	                                            </div>
	                                        </div>
	                                    </a>
										<a href="organizationLedger?value=<?php echo $_GET['value'];?>" target="_blank">
	                                        <div class="chip chip-warning mr-1">
	                                            <div class="chip-body">
	                                                <div class="avatar">
	                                                    <div class="avatar-content">
	                                                        VL
	                                                    </div>
	                                                </div>
	                                                <span class="chip-text">View Ledger</span>
	                                            </div>
	                                        </div>
	                                    </a> 
                                    <?php 
                                    	if($dedicated_manager==$_SESSION['userDataLenstaxCrm']['user_id'] || $_SESSION['userDataLenstaxCrm']['user_role']==1)
                                    	{
                                    ?> 
										<a href="makePayment?value=<?php echo $_GET['value'];?>" target="_blank">
	                                        <div class="chip chip-success mr-1">
	                                            <div class="chip-body">
	                                                <div class="avatar">
	                                                    <div class="avatar-content">
	                                                        MI
	                                                    </div>
	                                                </div>
	                                                <span class="chip-text">Make Invoice</span>
	                                            </div>
	                                        </div>
	                                    </a>
										<a href="makeDueBill?value=<?php echo $_GET['value'];?>" target="_blank">
	                                        <div class="chip chip-info mr-1">
	                                            <div class="chip-body">
	                                                <div class="avatar">
	                                                    <div class="avatar-content">
	                                                        DB
	                                                    </div>
	                                                </div>
	                                                <span class="chip-text">Make Due Bill</span> 
	                                            </div>
	                                        </div>
	                                    </a>
                                    <?php 
                                    	}
                                    ?>
	                                </p>
									<ul class="nav nav-tabs mb-3" role="tablist">
										<li class="nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="information"){echo "active";}}?>" id="information-tab" data-toggle="tab" href="#information" aria-controls="information" role="tab" aria-selected="true">
												<i class="feather icon-user mr-25"></i><span class="d-none d-sm-block">Information</span>
											</a>
										</li>
										<li class="nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="history"){echo "active";}}?>" id="history-tab" data-toggle="tab" href="#history" aria-controls="history" role="tab" aria-selected="false">
												<i class="feather icon-calendar mr-25"></i><span class="d-none d-sm-block">History</span> 
											</a>
										</li>
										<li class="nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="dmChangeHistory"){echo "active";}}?>" id="dmChangeHistory-tab" data-toggle="tab" href="#dmChangeHistory" aria-controls="dmChangeHistory" role="tab" aria-selected="false">
												<i class="feather icon-calendar mr-25"></i><span class="d-none d-sm-block">DM Change History</span>
											</a>
										</li> 
										<li class="nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="orgDetailsChangeHistory"){echo "active";}}?>" id="orgDetailsChangeHistory-tab" data-toggle="tab" href="#orgDetailsChangeHistory" aria-controls="orgDetailsChangeHistory" role="tab" aria-selected="false">
												<i class="feather icon-calendar mr-25"></i><span class="d-none d-sm-block">Org Details Change History</span>
											</a>
										</li>
										<li class="nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="mobileNoChangeHistory"){echo "active";}}?>" id="mobileNoChangeHistory-tab" data-toggle="tab" href="#mobileNoChangeHistory" aria-controls="mobileNoChangeHistory" role="tab" aria-selected="false">
												<i class="feather icon-phone mr-25"></i><span class="d-none d-sm-block">Mobile No Change History</span>
											</a>
										</li>
										<li class="nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="rmHistory"){echo "active";}}?>" id="rmHistory-tab" data-toggle="tab" href="#rmHistory" aria-controls="rmHistory" role="tab" aria-selected="false">
												<i class="feather icon-calendar mr-25"></i><span class="d-none d-sm-block">RM History</span>
											</a>
										</li>
										<li class="nav-item"> 
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="rmChangeHistory"){echo "active";}}?>" id="rmChangeHistory-tab" data-toggle="tab" href="#rmChangeHistory" aria-controls="rmChangeHistory" role="tab" aria-selected="false">
												<i class="feather icon-calendar mr-25"></i><span class="d-none d-sm-block">RM Change History</span>
											</a>
										</li>
										<li class="nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="order"){echo "active";}}?>" id="order-tab" data-toggle="tab" href="#order" aria-controls="order" role="tab" aria-selected="false">
												<i class="feather icon-info mr-25"></i><span class="d-none d-sm-block">Pending Order</span>
											</a>
										</li>
										<li class="nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="allOrder"){echo "active";}}?>" id="allOrder-tab" data-toggle="tab" href="#allOrder" aria-controls="allOrder" role="tab" aria-selected="false">
												<i class="feather icon-check-square mr-25"></i><span class="d-none d-sm-block">All Order</span> 
											</a>
										</li>
										<li class="nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="details"){echo "active";}}?>" id="details-tab" data-toggle="tab" href="#details" aria-controls="details" role="tab" aria-selected="false">
												<i class="feather icon-info mr-25"></i><span class="d-none d-sm-block">Services</span>
											</a>
										</li>
										<li class="nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="process"){echo "active";}}?>" id="process-tab" data-toggle="tab" href="#process" aria-controls="process" role="tab" aria-selected="false">
												<i class="feather icon-share-2 mr-25"></i><span class="d-none d-sm-block">Service Process</span>
											</a>
										</li>
										<li class="nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="service"){echo "active";}}?>" id="service-tab" data-toggle="tab" href="#service" aria-controls="service" role="tab" aria-selected="false">
												<i class="feather icon-check-square mr-25"></i><span class="d-none d-sm-block">All Service</span>
											</a> 
										</li>
									</ul>
									<div class="tab-content">
										<?php include 'manageOrganizationInformation.php'; ?>
										<?php include 'manageOrganizationHistory.php'; ?>
										<?php include 'manageOrganizationDmChangeHistory.php'; ?> 
										<?php include 'manageOrganizationDetailsChangeHistory.php'; ?>  
										<?php include 'mobileNoChangeHistory.php'; ?> 
										<?php include 'manageOrganizationRmHistory.php'; ?>
										<?php include 'manageOrganizationRmChangeHistory.php'; ?> 
										<?php include 'manageOrganizationPendingOrder.php'; ?> 
										<?php include 'manageOrganizationAllOrder.php'; ?> 
										<?php include 'manageOrganizationDetails.php'; ?> 
										<?php include 'manageOrganizationProcess.php'; ?>
										<?php include 'manageOrganizationService.php'; ?> 
									</div>
								</div>
							</div> 
							<div class="modal fade" id="modalUploadImage" role="dialog" aria-hidden="false"> 
								<div class="modal-dialog modal-lg" role="document">
									<div class="modal-content">
										<div class="modal-header">
											<h5 id="service_title" class="modal-title">Upload File</h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">&times;</span>
											</button>
										</div>
										<form action="backendFilesFolders/uploadDocumentForService" method="POST" enctype="multipart/form-data">
											<input type="hidden" value="<?php echo $_GET['value'];?>" name="value">
											<input type="hidden" id="serviceSubscribe" name="serviceSubscribe">
											<div class="modal-body">
												<div class="row after-add-more">
													<div class="col-md-3 mb-1">
														<input type="file" name="uploadDocument[]" class="form-control">
													</div>
													<div class="col-4">
														<input type="text" name="remarks[]" class="form-control" placeholder="File Name">
													</div>
													<div class="col-2">
														<select name="forServiceDocument[]" class="form-control">
															<option value="For Customer">For Customer</option>
															<option value="For Employee">For Employee</option>
														</select>
													</div>
													<div class="col-3 change">
													   <a class="btn btn-success add-more">+ Add More</a>
													</div>
												</div>
												<div class="row">
													<div class="col-4">
														<label>Renew Service</label>
														<select name="renewService" class="form-control">
															<option value="Yes">Yes</option>
															<option value="No">No</option>
														</select>
													</div>
													<div class="col-md-4 mb-1">
														<label>Service Due Date</label>
														<input type="date" class="form-control" id="serviceDueDate" placeholder="Service Due Date">
													</div>
												</div>
											</div>
											<div class="modal-footer">
												<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
												<button type="submit" class="btn btn-primary"><i class="feather icon-check"> </i>Close Service</button>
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
		<footer class="footer footer-static footer-light">
			<p class="clearfix blue-grey lighten-2 mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019<a class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent,</a>All rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafted & Made with<i class="feather icon-heart pink"></i></span>
				<button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button>
			</p>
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
						url: 'backendFilesFolders/getSubService',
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
				var remarks = $('#remarks').val();

				if(org=="")
				{
					alert("Select Organization Before Submit...");
					return;
				}
				else if(customer=="")
				{
					alert("Select Customer Before Submit...");
					return;
				}
				else if(service_id=="")
				{
					alert("Select Service Group Before Submit...");
					return;
				}
				else if(service_charge=="")
				{
					alert("Select Service Charge Before Submit..."); 
					return;
				}
				else if(sub_service=="")
				{
					alert("Select Service Before Submit...");
					return;
				}
				else if(service_charge_cycle=="")
				{
					alert("Select Service Cycle Before Submit...");
					return;
				}
				else if(remarks=="")
				{
					alert("Select Remarks Before Submit...");
					return;
				}
				else
				{
					var datastring = "service_id=" + service_id + "&customer_id=" + customer + "&org_id=" + org + "&service_charge=" + service_charge + "&sub_service=" + sub_service + "&service_charge_cycle=" + service_charge_cycle+ "&remarks=" + remarks;
					$.ajax({
						type: "POST",
						url: 'backendFilesFolders/assignNewService',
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
							else if(!(str1.localeCompare("3")))
							{
								alert("Service Already Exist In Database. ");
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
			function assignOrderModal()
			{
				$('#order_assign_modal').modal('show');
			}
			function createNewOrder()
			{
				var org = $('#org_id').val();
				var customer = $('#customer_id').val();
				var selectProduct = $('#selectProduct').val();
				var selectAssignTo = $('#selectAssignTo').val();
				var professionalFees = $('#professionalFees').val();
				var governmentFees = $('#governmentFees').val();
				var othersFees = $('#othersFees').val();

				if(org=="")
				{
					alert("Select Organization Before Submit...");
					return;
				}
				else if(customer=="")
				{
					alert("Select Customer Before Submit..."); 
					return;
				}
				else if(selectProduct=="")
				{
					alert("Select product Before Submit...");
					return;
				}
				else if(selectAssignTo=="")
				{
					alert("Select Assign TO Before Submit...");
					return;
				}
				else if(professionalFees=="")
				{
					alert("Select Professional Fees Before Submit..."); 
					return;
				}
				else if(governmentFees=="")
				{
					alert("Select Government Fees Before Submit...");
					return;
				}
				else if(othersFees=="")
				{
					alert("Select Other Fees Before Submit...");
					return;
				}
				else 
				{
					var datastring = "customer_id="+customer+"&org_id="+org+"&selectProduct="+selectProduct+"&selectAssignTo="+selectAssignTo+"&professionalFees="+professionalFees+"&governmentFees="+governmentFees+"&othersFees="+othersFees;
					$.ajax({
						type: "POST",
						url: 'backendFilesFolders/createNewOrder',
						data: datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("New Order Created Successfully !!!");
								var locationUrl = <?php echo '"'.$_GET['value'].'"';?>;
								location.href="manageOrganization?activeTab=order&value="+locationUrl;
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Error In Order Table !!!");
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
			function updateServiceDetails(x)
			{
				counter = $('#counterServiceSubscribeId'+x).val();
				serviceCharge = $('#serviceCharge'+x).val();
				serviceCycle = $('#serviceCycle'+x).val();
				serviceRemarks = $('#serviceRemarks'+x).val();
				
				if(serviceCharge=="" && serviceCharge<1)
				{
					alert("Service charge can't be left blank.");
					return;
				}
				else if(serviceCycle=="")
				{
					alert("Service cycle can't left blank.");
					return;
				}
				else
				{
					var datastring="serviceCharge="+serviceCharge+"&serviceCycle="+serviceCycle+"&serviceRemarks="+serviceRemarks+"&counter="+counter;
					alert (datastring);
					$.ajax({
						type: "POST",
						url: 'backendFilesFolders/updateServiceDetails',
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							alert(result);
							if(!(str1.localeCompare("1")))
							{
								alert("Service Updated Successfully !!!");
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
			function deleteServiceLog(x)
			{
				if(confirm("Are You Sure You Want To Delete This Service Log?"))
				{
					var datastring="counter="+x;
					$.ajax({
						type: "POST",
						url: 'backendFilesFolders/deleteServiceLogDetails',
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
			function deleteAssignee(x)
			{
				if(confirm("Are You Sure You Want To Delete This Service?")) 
				{
					counter = $('#counterServiceSubscribeId'+x).val();
					var datastring="counter="+counter; 
					$.ajax({
						type: "POST",
						url: 'backendFilesFolders/deleteServiceDetails',
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result);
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
								alert("Error in Org.Ledger Statement Table !!!");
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
						url: 'backendFilesFolders/updateAssignee',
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
						url: 'backendFilesFolders/updateServiceLog',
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