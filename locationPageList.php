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
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Location Page List | Lenstax</title>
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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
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
								<h2 class="content-header-title float-left mb-0">Location Page List</h2>
								<div class="breadcrumb-wrapper col-12">
									<ol class="breadcrumb">
										<li class="breadcrumb-item"><a href="index">Home</a></li>
										<li class="breadcrumb-item active">Location Page List</li>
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
												<div class="col-12 col-sm-6 col-lg-4">
													<label for="users-list-status">Category</label> 
													<fieldset class="form-group">
														<select class="form-control" id="users-list-category">
															<option value="">All</option>
															<option value="GST Registration">GST Registration</option>
															<option value="COMPANY REGISTRATION">COMPANY REGISTRATION</option>
														</select>
													</fieldset>
												</div> 
											</div>
										</form>
									</div>
								</div>
							</div>
						</div>
						<div id="basic-examples">
							<div class="card">
								<div class="card-content">
									<div class="card-body">
										<div class="row">
											<div class="col-12">
												<div class="ag-grid-btns d-flex justify-content-between flex-wrap mb-1">
													<div class="dropdown sort-dropdown mb-1 mb-sm-0">
														<button class="btn btn-white filter-btn dropdown-toggle border text-dark" type="button" id="dropdownMenuButton6" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
															1 - 20 of 50
														</button>
														<div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton6">
															<a class="dropdown-item" href="#">20</a>
															<a class="dropdown-item" href="#">50</a>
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
		<script src="locationPageList.js?v=<?php echo date("Ymdhis");?>"></script>
		<script>
			function updateLeadAssignModal(id)
			{
				datastring = "id="+id;
				$.ajax({
					type: "POST",
					url: "getLeadDetails",
					data: datastring,
					success: function(result)
					{
						var res = result.split("~");
						
						$("#remarksAsignee").val(res[4]);
						var selectStatus = res[0].trim();
						$("#statusSelect option[value='"+selectStatus+"']").attr("selected", "selected");
						if(res[2]==1)
						{
							$("#aggignTo option[value='"+aggignTo+"']").attr("selected", "selected");
							var aggignTo = res[1].trim();
							$("#aggignTo option[value='"+aggignTo+"']").attr("selected", "selected");
						}
						else
						{
							$("#aggignTo").val(res[1]);
						}
						$("#leadId").val(res[3]);
						$("#leadIds").val(id);
						$('#updateStatusModal').modal('show');
					}
				});
			}
			function updateStatus()
			{
				document.getElementById("updateServicePaymentButton").style.display = "none";
				document.getElementById("loadingUpdateServicePaymentButton").style.display = "block";
				
				var statusSelect = document.getElementById('statusSelect').value;
				var remarksAsignee = document.getElementById('remarksAsignee').value;
				var aggignTo = document.getElementById('aggignTo').value;
				var valueId = document.getElementById('leadId').value;
				var leadIds = document.getElementById('leadIds').value;
				
				remarksAsignee = remarksAsignee.replace("&","~");
				var datastring = "statusSelect="+statusSelect+"&remarksAsignee="+remarksAsignee+"&aggignTo="+aggignTo+"&valueId="+valueId; 
				
				$.ajax({
					type: "POST",
					url: "backendFilesFolders/processNewLeadBackend",
					data: datastring,
					success: function(result)
					{
						alert(result);
						document.getElementById("updateServicePaymentButton").style.display = "block";
						document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
						$('#aggignTo option').attr('selected', false);
					}
				});
			}
		</script>
	</body>
</html>
<?php
	}
?> 