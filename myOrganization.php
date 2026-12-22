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
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/datatable/datatables.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
		<link rel="stylesheet" type="text/css" href="assets/css/style.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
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
			background: linear-gradient(135deg, #7367F0 0%, #CE9FFC 100%);
			border-radius: 15px 15px 0 0 !important;
			padding: 1.5rem;
		  }

		  .card-title {
			color: white !important;
			font-weight: 600;
		  }

		  /* Modern Table Styling */
		  .table-responsive {
			border-radius: 12px;
			overflow-x: auto !important;
			overflow-y: visible !important;
			-webkit-overflow-scrolling: touch;
			box-shadow: 0 5px 20px rgba(0,0,0,0.05);
		  }

		  .table {
			margin-bottom: 0;
			background-color: white;
			border-collapse: separate;
			border-spacing: 0;
		  }

		  .table thead th {
			background-color: #f4f5fa !important;
			color: #7367F0 !important;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.5px;
			font-size: 0.85rem;
			border-bottom: none;
			padding: 18px 15px;
			white-space: nowrap;
		  }

		  .table tbody td {
			padding: 15px;
			vertical-align: middle;
			border-bottom: 1px solid #f0f2f5;
			color: #4e5154;
			transition: all 0.3s ease;
			white-space: nowrap;
		  }

		  .table tbody tr {
			transition: all 0.3s ease;
			background-color: #ffffff;
		  }

		  .btn-gradient-primary {
			background: linear-gradient(135deg, #7367F0 0%, #CE9FFC 100%) !important;
			border: none;
			box-shadow: 0 4px 15px rgba(115, 103, 240, 0.4);
		  }

		  .ajax-result {
			  position: absolute;
			  top: 60px;
			  left: 0;
			  z-index: 3;
			  min-height: 125px;
			  max-height: 500px;
			  overflow-y: scroll;
			  min-width: 178px;
		  }

		  .list-group-item {
		  	border: 0;
		  }

		  /* Modern DataTables Pagination & Search */
		  .page-item.active .page-link, 
		  .page-item.active .page-link:hover {
			background: linear-gradient(135deg, #7367F0 0%, #CE9FFC 100%) !important;
			color: white !important;
			border: none !important;
			border-radius: 8px;
			box-shadow: 0 4px 10px rgba(115, 103, 240, 0.4);
		  }

		  .page-item .page-link {
			border-radius: 8px;
			margin: 0 3px;
		  }

		  /* My Organization mobile horizontal scroll fix */
		  .org-table-scroll-wrap {
			width: 100%;
			max-width: 100%;
			display: block;
			overflow-x: auto !important;
			overflow-y: visible !important;
			-webkit-overflow-scrolling: touch;
			scrollbar-width: thin;
		  }

		  .org-table-scroll-wrap::-webkit-scrollbar,
		  .dataTables_scrollBody::-webkit-scrollbar {
			height: 7px;
		  }

		  .org-table-scroll-wrap::-webkit-scrollbar-track,
		  .dataTables_scrollBody::-webkit-scrollbar-track {
			background: #f1f1f5;
			border-radius: 10px;
		  }

		  .org-table-scroll-wrap::-webkit-scrollbar-thumb,
		  .dataTables_scrollBody::-webkit-scrollbar-thumb {
			background: linear-gradient(135deg, #7367F0 0%, #CE9FFC 100%);
			border-radius: 10px;
		  }

		  #myOrgTable {
			width: 100% !important;
			min-width: 1120px;
		  }

		  #myOrgTable th,
		  #myOrgTable td {
			white-space: nowrap !important;
		  }

		  .dataTables_wrapper {
			width: 100%;
			max-width: 100%;
		  }

		  .dataTables_scroll {
			width: 100%;
			max-width: 100%;
		  }

		  .dataTables_scrollHead,
		  .dataTables_scrollBody {
			width: 100% !important;
		  }

		  .dataTables_scrollBody {
			overflow-x: auto !important;
			overflow-y: visible !important;
			-webkit-overflow-scrolling: touch;
		  }

		  @media only screen and (min-width: 300px) and (max-width: 767px) {
			.card {
				border-radius: 12px;
			}

			.card-header {
				padding: 12px !important;
			}

			.card-title {
				font-size: 16px;
				margin-bottom: 0;
			}

			.card-body.card-dashboard {
				padding: 12px !important;
			}

			.table-responsive.org-table-scroll-wrap {
				border-radius: 10px;
				overflow-x: auto !important;
				overflow-y: visible !important;
			}

			#myOrgTable {
				min-width: 1120px !important;
			}

			.dataTables_wrapper .row {
				margin-left: 0;
				margin-right: 0;
			}

			.dataTables_wrapper .dataTables_length,
			.dataTables_wrapper .dataTables_filter,
			.dataTables_wrapper .dataTables_info,
			.dataTables_wrapper .dataTables_paginate {
				text-align: left !important;
				width: 100%;
				margin-bottom: 10px;
			}

			.dataTables_wrapper .dataTables_filter input {
				width: 100% !important;
				margin-left: 0 !important;
				margin-top: 6px;
			}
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
				<?php include 'base/breadcrumb.php'; ?>
				<div class="content-header row"></div>
				<div class="content-body">
					<!-- Dashboard Analytics Start -->
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header" style="padding: 10px;">
										<h4 class="card-title" style="margin-left: 10px;">List Of Organization</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive org-table-scroll-wrap">
												<table id="myOrgTable" class="table nowrap">
													<thead>
														<tr>
															<th>Org. ID</th>
															<th>Org. Name</th>
															<th>Org. Status</th>
															<th>Customer Name</th>
															<th>Dedicated Manager</th>
															<th>Relationship Manager</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody> 
													</tbody>
												</table>
											</div>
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
		<script src="app-assets/vendors/js/tables/datatable/pdfmake.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/vfs_fonts.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.buttons.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/buttons.html5.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/buttons.print.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/buttons.bootstrap.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
		<script src="app-assets/js/scripts/datatables/datatable.js"></script>

		<script>
			$(document).ready(function() {
				$('#myOrgTable').DataTable({
					"processing": true,
					"serverSide": true,
					"scrollX": true,
					"scrollCollapse": true,
					"autoWidth": false,
					"responsive": false,
					"ajax": {
						"url": "myOrganizationBackend",
						"type": "POST"
					},
					"columns": [
						{ "data": "organization_id" },
						{ "data": "organization_name" },
						{ "data": "based_on_lead" },
						{ "data": "customer_name" },
						{ "data": "dedicated_manager" },
						{ "data": "relationship_manager" },
						{ "data": "action", "orderable": false }
					],
					"order": [[0, "asc"]]
				});
			});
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
