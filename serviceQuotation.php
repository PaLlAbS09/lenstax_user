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
    	if(in_array(45, $user_roles))
		{
			$mainPageName = "Quotation Management";
			$subPageName = "Service Quotation";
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
		<script>
			function addNewRow()
			{
				selectService=document.getElementById("selectService").value;
				professionalFees = document.getElementById("professionalFees").value;
				governmentFees = document.getElementById("governmentFees").value;
				otherFees = document.getElementById("otherFees").value;
				serviceCycle = document.getElementById("serviceCycle").value;
				
				if(selectService=="")
				{
					alert("Please Select Product Befor Submit.");
					return;
				}
				else if(professionalFees<0)
				{
					alert("Please Provide Professional Fees Befor Submit.");
					return;
				}
				else if(serviceCycle=="")
				{
					alert("Please Select User Befor Submit.");
					return;
				}
				else
				{
					var datastring = "selectService="+selectService+"&serviceCycle="+serviceCycle+"&professionalFees="+professionalFees+"&governmentFees="+governmentFees+"&otherFees="+otherFees+"&role=addNewRow"; 
					$.ajax({
						type: 'POST',
						url: 'backendFilesFolders/serviceQuotationBackend',
						data: datastring,
						success: function(result)
						{
							document.getElementById('tableBody').innerHTML=result;
							$('#selectService').val('');
							$('#selectService').trigger('change');
							document.getElementById('professionalFees').value="";
							document.getElementById('governmentFees').value="";
							document.getElementById('otherFees').value="";
							document.getElementById('serviceCycle').value="";
						}
					});
				}
			}
			function removeServiceDetailsRow(x)
			{
				var datastring="rowIdVal="+x+"&role=removeServiceDetailsRow";
				$.ajax({
					url: "backendFilesFolders/serviceQuotationBackend",
					type:"post",
					catch:false,
					data:datastring,
					success: function(result)
					{
						document.getElementById('tableBody').innerHTML=result;
					}
				});
			}
			function addNewService()
			{
				customerName=document.getElementById("customerName").value;
				customerContact=document.getElementById("customerContact").value;
				customerEmailId=document.getElementById("customerEmailId").value;
				organizationId=document.getElementById("organizationName").value;
				remarks = document.getElementById("remarks").value;
				remarks = remarks.replaceAll("&","~");
				
				if(customerName=="")
				{
					alert("Please Provide Customer Name.");
					return;
				}
				else if(customerContact=="")
				{
					alert("Please Provide Customer's Contact.");
					return;
				}
				else if(organizationId=="")
				{
					alert("Please Provide Organization Name.");
					return;
				}
				else
				{
					var datastring = "customerName="+customerName+"&customerContact="+customerContact+"&customerEmailId="+customerEmailId+"&organizationId="+organizationId+"&remarks="+remarks+"&role=addNewService"; 
					$.ajax({
						type: 'POST',
						url: 'backendFilesFolders/serviceQuotationBackend',
						data: datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Service Quotation Added Successfully !!!");
								location.reload();
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Add Some Service Befor Submit !!!");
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
										<h4 class="card-title">Service Quotation</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Service</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="selectService" class="select2 form-control">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Service</option>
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
																		<div class="form-control-position">
																			<i class="feather icon-package"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Professional Fees</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" class="form-control" id="professionalFees" placeholder="Professional Fees">
																		<div class="form-control-position">
																			<i class="feather icon-life-buoy"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Government Fees</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" class="form-control" id="governmentFees" placeholder="Government Fees">
																		<div class="form-control-position">
																			<i class="feather icon-life-buoy"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Other Fees</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" class="form-control" id="otherFees" placeholder="Other Fees">
																		<div class="form-control-position">
																			<i class="feather icon-life-buoy"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Service Cycle</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="serviceCycle" name="serviceCycle" class="form-control">
																			<option value="">Service Cycle</option>
																			<option value="Monthly">Monthly</option>
																			<option value="Quaterly">Quaterly</option>
																			<option value="Yearly">Yearly</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-life-buoy"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<button type="button" class="btn btn-success mr-1 mb-1" onclick="addNewRow();">Add New Row</button>
															</div>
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
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header"></div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" method="POST" action="createNewServiceQuotationBackend">
												<div class="form-body">
													<div class="row">
														<div class="table-responsive">
															<table class="table">
																<thead>
																	<tr>
																		<th>Service</th>
																		<th>Professional Fees</th>
																		<th>Government Fees</th>
																		<th>Other Fees</th>
																		<th>Service Cycle</th>
																		<th></th>
																	</tr>
																</thead>
																<tbody id="tableBody">
																
																</tbody>
															</table> 
														</div>
													</div>
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Customer Name</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" class="form-control" id="customerName" name="customerName" placeholder="Customer Name">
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
																	<span>Customer Contact</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" class="form-control" id="customerContact" name="customerContact" placeholder="Customer Contact">
																		<div class="form-control-position">
																			<i class="feather icon-phone-call"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Customer E-Mail Id</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="email" class="form-control" id="customerEmailId" name="customerEmailId" placeholder="Customer E-Mail Id">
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
																	<span>Organization Name</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" class="form-control" id="organizationName" name="organizationName" placeholder="Organization Name">
																		<div class="form-control-position">
																			<i class="feather icon-users"></i>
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
															<button type="button" onclick="addNewService();" class="btn btn-primary mr-1 mb-1">Submit</button>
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