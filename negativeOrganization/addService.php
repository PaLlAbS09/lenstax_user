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
    	if(in_array(36, $user_roles))
		{		
			$mainPageName = "Service Management";
			$subPageName = "Add Service"; 
?>
<!DOCTYPE html> 
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Create New Service | Lenstax</title>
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
		<script>
			function getOrganizationService()
			{
				organizationId=document.getElementById("organizationId").value;
				
				if(organizationId!="")
				{
					var datastring="organizationId="+organizationId;
					$.ajax({
						url: "backendFilesFolders/getServiceDetailsOrganization",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							document.getElementById("oldServiceOrganization").innerHTML = result;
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
					<section class="basic-select2">
						<div class="row">
							<div class="col-md-6 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Add New Service</h4> 
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" method="POST" action="addNewServiceBackend">
												<div class="form-body">
													<div class="row">
														<div class="col-12">
	                                                        <div class="form-group row">
	                                                            <div class="col-md-4">
	                                                                <span>Select Service</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select id="selectService0" class="select2 form-control">
																<?php
																	$productGroup = mysqli_query($conn,"select * from service_group_master order by service_group_name");
																	while($rowProductGroup = mysqli_fetch_array($productGroup))
																	{
																?>	
																		<optgroup label="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowProductGroup['service_group_name'];?>">
																	<?php
																		$selectService = mysqli_query($conn,"select * from service_master where service_group='".$rowProductGroup['id']."' order by service_name");
																		while($rowService = mysqli_fetch_array($selectService))
																		{
																	?>	
																			<option value="<?php echo $rowService['id'];?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowService['service_name'];?></option>
																	<?php
																		}
																	?>
																		</optgroup>
																<?php
																	}
																?>
																	</select>
	                                                            </div>
	                                                        </div>
	                                                    </div>
														<div class="col-12">
	                                                        <div class="form-group row">
	                                                            <div class="col-md-4">
	                                                                <span>Service Cycle</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select id="serviceCycle" class="form-control">
																		<option value="">Service Cycle</option>
																		<option value="Monthly">Monthly</option>
																		<option value="Quaterly">Quaterly</option>
																		<option value="Yearly">Yearly</option>
																	</select>
	                                                            </div>
	                                                        </div>
	                                                    </div>
														<div class="col-12">
	                                                        <div class="form-group row">
	                                                            <div class="col-md-4">
	                                                                <span>Service Fees</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <input type="number" class="form-control" id="serviceCharge0" placeholder="Annual Charge">
	                                                            </div>
	                                                        </div>
	                                                    </div>
	                                                    <button type="button" class="btn btn-success mr-1 mb-1" onclick="addNewRow();">Add New Row</button>
														<div class="table-responsive">
															<table class="table">
																<thead>
																	<tr>
																		<th>Service</th>
																		<th>Fees</th>
																		<th>Service Cycle</th>
																		<th>Action</th>
																	</tr>
																</thead>
																<tbody id="tableBody">
																	
																</tbody>
															</table> 
														</div>
													</div>
												</div>
											</form>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-6 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Add New Service</h4> 
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" method="POST" action="addNewServiceBackend">
												<div class="form-body">
													<div class="row">
														<div class="col-6"> 
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Organization</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="organizationId" name="organizationId" class="select2 form-control" onchange="getOrganizationService();">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Organization </option>
																		<?php
																			if($_SESSION['userDataLenstaxCrm']['user_role']=='1')
																			{
																				$organization = mysqli_query($conn,"select * from organization_master order by organization_name");
																			}
																			else
																			{
																				$organization = mysqli_query($conn,"select * from organization_master where dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."' order by organization_name");
																			}
																			while($rowOrganization = mysqli_fetch_array($organization))
																			{
																		?>	
																			<option value="<?php echo $rowOrganization['organization_id'];?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowOrganization['organization_name'];?></option>
																		<?php
																			}
																		?>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-users"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row" id="oldServiceOrganization">
														
													</div>
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Remarks</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<textarea id="remarks" class="form-control" name="remarks" placeholder="Remarks"></textarea>
																		<div class="form-control-position">
																			<i class="feather icon-map"></i>
																		</div>
																	</div>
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
												</div>
											</form>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
					<!-- Dashboard Ecommerce ends -->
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
		<script>
			function addNewRow()
			{
				table = document.getElementById("tableBody");
				rowCounter = document.getElementById("rowCounter").value;
				var oldRowCounter = rowCounter;
				row = table.insertRow(rowCounter);
				rowCounter++;
				var cell1 = row.insertCell(0);
				var cell2 = row.insertCell(1);
				var cell3 = row.insertCell(2);
				var cell4 = row.insertCell(3);
				cell1.innerHTML = '<select id="selectService'+rowCounter+'" name="selectService[]" class="select2 form-control"></select>';
				$('#selectService'+rowCounter).html($('#selectService1').html());
				cell2.innerHTML = '<input type="number" name="serviceCharge[]" class="form-control" id="serviceCharge'+rowCounter+'" placeholder="Annual Charge">';
				cell3.innerHTML = '<select id="serviceCycle'+rowCounter+'" name="serviceCycle[]" class="form-control"></select>';
				$('#serviceCycle'+rowCounter).html($('#serviceCycle1').html());
				cell4.innerHTML = '<button type="button" class="btn btn-danger mr-1 mb-1" onclick="removeRow('+oldRowCounter+');">Remove</button>';
				
				document.getElementById("rowCounter").value=rowCounter;
			}
			function removeRow(x)
			{
				document.getElementById("tableBody").deleteRow(x);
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