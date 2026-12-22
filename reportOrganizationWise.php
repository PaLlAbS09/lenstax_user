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
		$mainPageName = "Report Boat";
		$subPageName = "Organization Report";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Organization List | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/ag-grid/ag-grid.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/ag-grid/ag-theme-material.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/pages/app-user.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/pages/aggrid.css">
		<link rel="stylesheet" type="text/css" href="assets/css/style.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css" />
		<style>
		  .ajax-result {
		  position: absolute;
			top: 60px;
			left: 0;
			/* transform: translate(7%, 69%); */
			z-index: 3;
			min-height: 125px;
			max-height: 500px;
			overflow-y: scroll;
			min-width: 178px;
		  }
		  .list-group-item {
		  	border: 0;
		  }
		  body.glass-dark-mode .aggrid {
			color: #c2c2c2 !important;
		  }
		  body.glass-dark-mode .ag-theme-material .ag-row:hover{
			background-color: #101622 !important;
		  }
		  body.glass-dark-mode .ag-theme-material .ag-header-cell:first-of-type:hover{
			background-color: #f2f2f240 !important;
		  }
		  body.glass-dark-mode .ag-theme-material .ag-row-selected {
    		background-color: #101622 !important;
		  }
		</style>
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
								<h2 class="content-header-title float-left mb-0">Organization Report</h2>
								<div class="breadcrumb-wrapper col-12">
									<ol class="breadcrumb">
										<li class="breadcrumb-item"><a href="index">Home</a></li>
										<li class="breadcrumb-item active">Organization Report</li>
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
				<div class="content-header row"></div>
				<div class="content-body">
					<section id="basic-examples">
						<div class="card">
							<div class="card-header">
								<h4 class="card-title">Filters</h4>
								<a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"></i></a>
								<div class="heading-elements">
									<ul class="list-inline mb-0">
										<li><a data-action="collapse"><i class="feather icon-chevron-down"></i></a></li>
										<li><a data-action=""><i class="feather icon-rotate-cw users-data-filter"></i></a></li>
										<li><a data-action="close"><i class="feather icon-x"></i></a></li>
									</ul>
								</div>
							</div>
							<div class="card-content collapse show">
								<div class="card-body">
									<div class="users-list-filter">
										<form>
											<div class="row">
												<div class="col-12 col-sm-6 col-lg-3">
													<label for="organizationType">Organization Type</label>
													<fieldset class="form-group">
														<select class="form-control" id="organizationType">
															<option value="">All</option>
															<option value="LLP">LLP</option>
															<option value="Private Limited">Private Limited</option>
															<option value="Partnership">Partnership</option>
															<option value="Proprietorship">Proprietorship</option>
															<option value="Company">Company</option>
															<option value="NGO">NGO</option>
														</select>
													</fieldset>
												</div>
												<div class="col-12 col-sm-6 col-lg-3">
													<label for="natureBusiness">Nature of Business</label>
													<fieldset class="form-group">
														<select class="form-control" id="natureBusiness">
															<option value="">All</option>
															<option value="Manufacturing">Manufacturing</option>
															<option value="Retail Medicine">Retail Medicine</option>
															<option value="Retail Others">Retail Others</option>
															<option value="Trading(CNF/Wholeseller)">Trading(CNF/Wholeseller)</option>
															<option value="Works Contractor">Works Contractor</option>
														</select>
													</fieldset>
												</div>
												<div class="col-12 col-sm-6 col-lg-3">
													<label for="auditStatus">Audit Status</label>
													<fieldset class="form-group">
														<select class="form-control" id="auditStatus">
															<option value="">All</option>
															<option value="Audited">Audited</option>
															<option value="Not Audited">Not Audited</option>
															<option value="NA">NA</option>
														</select>
													</fieldset>
												</div>
												<div class="col-12 col-sm-6 col-lg-3">
													<label for="gstType">GST Type</label>
													<fieldset class="form-group">
														<select class="form-control" id="gstType">
															<option value="">All</option>
															<option value="Regular">Regular</option>
															<option value="Composit">Composit</option>
														</select>
													</fieldset>
												</div>
												<div class="col-12 col-sm-6 col-lg-3">
													<label for="positivityType">Positivity Status</label>
													<fieldset class="form-group">
														<select class="form-control" id="positivityType">
															<option value="">All</option>
															<option value="Positive">Positive</option>
															<option value="Negative">Negative</option>
															<option value="Confused">Confused</option>
															<option value="Block Listed">Block Listed</option>
														</select>
													</fieldset>
												</div>
												<div class="col-12 col-sm-6 col-lg-3">
													<label for="leadSource">Lead Source</label>
													<fieldset class="form-group">
														<select class="form-control" id="leadSource">
															<option value="">All</option>
															<option value="Bengal Legal">Bengal Legal</option> 
															<option value="Lenstax">Lenstax</option>
															<option value="New">New</option>
															<option value="Agent New">Agent New</option>
															<option value="Upcoming New">Upcoming New</option>
														</select>
													</fieldset>
												</div>
												<div class="col-12 col-sm-6 col-lg-3">
													<label for="leadSource">State</label>
													<fieldset class="form-group">
														<select class="form-control" id="leadSource">
															<option value="">All</option>
															<option value="West Bengal">West Bengal</option>
															<option value="Odisha">Odisha</option>
														</select>
													</fieldset>
												</div>
												<div class="col-12 col-sm-6 col-lg-3">
													<label for="district">District</label> 
													<fieldset class="form-group">
														<select class="form-control" id="district">
															<option value="">All</option>
														<?php
															$resultDistrict = mysqli_query($conn,"select * from district_details order by district_name");
															while($rowDistrict = mysqli_fetch_array($resultDistrict))
															{
														?>
															<option value="<?php echo $rowDistrict['district_name'];?>"><?php echo $rowDistrict['district_name'];?></option>
														<?php
															}
														?>
														</select>
													</fieldset>
												</div>
												<div class="col-12 col-sm-6 col-lg-3">
													<label for="district">Branch</label> 
													<fieldset class="form-group">
														<select class="form-control" id="users-list-branchName">
															<option value="">All</option>
														<?php
															$resultBranch = mysqli_query($conn,"select * from branch_details where status='Active' order by branch_name");
															while($rowBranch = mysqli_fetch_array($resultBranch))
															{
														?>
															<option value="<?php echo $rowBranch['branch_name'];?>"><?php echo $rowBranch['branch_name'];?></option>
														<?php
															}
														?>
														</select>
													</fieldset>
												</div>
												<div class="col-12 col-sm-6 col-lg-3">
													<label for="users-list-dedicatedManager">Dedicated Manager</label>
													<fieldset class="form-group">
														<select class="form-control" id="users-list-dedicatedManager">
															<option value="">All</option>
														<?php
															if($_SESSION['userDataLenstaxCrm']['user_id']=="1000001")
															{
																$selectUserDM = mysqli_query($conn,"select * from user_table where status='ACTIVE' order by first_name asc");
															}
															else
															{
																$selectUserDM = mysqli_query($conn,"select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."' and status='ACTIVE' order by first_name asc");
															}
															while($rowUserDM = mysqli_fetch_array($selectUserDM))
															{
														?>
															<option value="<?php echo $rowUserDM['first_name']." ".$rowUserDM['middle_name']." ".$rowUserDM['last_name'];?>"><?php echo $rowUserDM['first_name']." ".$rowUserDM['middle_name']." ".$rowUserDM['last_name'];?></option>
														<?php
															}
														?>
														</select> 
													</fieldset>
												</div>
												<div class="col-12 col-sm-6 col-lg-3">
													<label for="users-list-relationshipManager">Relationship Manager</label>
													<fieldset class="form-group">
														<select class="form-control" id="users-list-relationshipManager">
															<option value="">All</option>
														<?php
															if($_SESSION['userDataLenstaxCrm']['user_id']=="1000001")
															{
																$selectUserRM = mysqli_query($conn,"select * from user_table where status='ACTIVE' order by first_name asc");
															}
															else
															{
																$selectUserRM = mysqli_query($conn,"select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."' and status='ACTIVE' order by first_name asc");
															}
															while($rowUserRM = mysqli_fetch_array($selectUserRM))
															{
														?>
															<option value="<?php echo $rowUserRM['first_name']." ".$rowUserRM['middle_name']." ".$rowUserRM['last_name'];?>"><?php echo $rowUserRM['first_name']." ".$rowUserRM['middle_name']." ".$rowUserRM['last_name'];?></option>
														<?php
															}
														?>
														</select> 
													</fieldset>
												</div>
											</div>
										</form>
									</div>
								</div>
							</div>
						</div>
						<!-- users filter end -->
						<!-- Ag Grid users list section start -->
						<div id="basic-examples">
							<div class="card">
								<div class="card-content">
									<div class="card-body">
										<div class="row">
											<div class="col-12">
												<div class="ag-grid-btns d-flex justify-content-between flex-wrap mb-1">
													<div class="dropdown sort-dropdown mb-1 mb-sm-0">
														<button class="btn btn-white filter-btn dropdown-toggle border text-dark" type="button" id="dropdownMenuButton6" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
															1 - 20 of 100
														</button>
														<div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton6">
															<a class="dropdown-item" href="#">20</a>
															<a class="dropdown-item" href="#">50</a>
															<a class="dropdown-item" href="#">100</a>
														</div>
													</div>
													<div class="ag-btns d-flex flex-wrap">
														<input type="text" class="ag-grid-filter form-control w-50 mr-1 mb-1 mb-sm-0" id="filter-text-box" placeholder="Search...." />
														<div class="btn-export">
															<button class="btn btn-primary ag-grid-export-btn">
																Export as CSV
															</button>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div id="myGrid" class="aggrid ag-theme-material"></div> 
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
		<!-- BEGIN: Vendor JS-->
		<script src="app-assets/vendors/js/vendors.min.js"></script>
		<script src="app-assets/vendors/js/tables/ag-grid/ag-grid-community.min.noStyle.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
		<script src="reportOrganizationWise.js?v=<?php echo date("Ymdhis");?>"></script>
	</body>
</html>
<?php
	}
?>