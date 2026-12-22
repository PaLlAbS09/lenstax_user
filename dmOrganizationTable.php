<?php
ob_start();
session_start();
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
	echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
} else {
	include 'base/databaseConnection.php';
	$mainPageName = "Organization Master";
	$subPageName = "Organization Table";
	$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
	$userRole = $_SESSION['userDataLenstaxCrm']['user_role'];
	?>
	<!DOCTYPE html>
	<html class="loading" lang="en" data-textdirection="ltr">

	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="description"
			content="Organization table with History, GST, IT and Payment Due overview for District Managers">
		<title><?php echo $subPageName; ?> | Lenstax</title>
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
		<style>
			body {
				font-family: 'Inter', sans-serif;
				background-color: #f4f5fa;
			}

			.org-card {
				border: none;
				border-radius: 18px;
				box-shadow: 0 8px 32px rgba(115, 103, 240, .12);
				overflow: hidden;
			}

			.org-card .card-header {
				background: linear-gradient(135deg, #7367F0 0%, #CE9FFC 100%);
				border-radius: 0;
				padding: 1.1rem 1.8rem;
				border-bottom: none;
				display: flex;
				align-items: center;
			}

			.org-card .card-title {
				color: #fff !important;
				font-weight: 700;
				font-size: 1.1rem;
				margin: 0;
				display: flex;
				align-items: center;
				gap: 10px;
			}

			/* Filter panel */
			.filter-panel {
				background: #fff;
				border-bottom: 1.5px solid #f0eeff;
				padding: 12px 18px;
				display: flex;
				align-items: center;
				gap: 10px;
				flex-wrap: wrap;
			}

			.filter-panel label {
				font-size: 0.68rem;
				font-weight: 700;
				color: #aaa;
				text-transform: uppercase;
				letter-spacing: .4px;
				display: block;
				margin-bottom: 2px;
			}

			.filter-panel .fp-group {
				display: flex;
				flex-direction: column;
				min-width: 110px;
			}

			.filter-panel select {
				border: 1.5px solid #e0defd;
				border-radius: 8px;
				padding: 5px 10px;
				font-size: 0.78rem;
				color: #4e5154;
				outline: none;
				background: #fff;
				transition: border .18s;
			}

			.filter-panel select:focus {
				border-color: #7367F0;
				box-shadow: 0 0 0 3px rgba(115, 103, 240, .12);
			}

			.filter-panel .fp-divider {
				width: 1px;
				height: 36px;
				background: #ebebff;
				margin: 0 4px;
			}

			.fp-reset-btn {
				background: #f4f2ff;
				border: 1.5px solid #e0defd;
				color: #7367F0;
				border-radius: 8px;
				padding: 6px 14px;
				font-size: 0.75rem;
				font-weight: 700;
				cursor: pointer;
				white-space: nowrap;
				transition: all .18s;
			}

			.fp-reset-btn:hover {
				background: #7367F0;
				color: #fff;
				border-color: #7367F0;
			}

			/* Select2 overrides for filter panel */
			.filter-panel .select2-container {
				min-width: 110px;
			}

			.filter-panel .select2-container--default .select2-selection--single {
				border: 1.5px solid #e0defd;
				border-radius: 8px;
				height: 32px;
				background: #fff;
				transition: border .18s;
			}

			.filter-panel .select2-container--default .select2-selection--single .select2-selection__rendered {
				line-height: 30px;
				font-size: 0.78rem;
				color: #4e5154;
				padding-left: 10px;
				padding-right: 28px;
			}

			.filter-panel .select2-container--default .select2-selection--single .select2-selection__arrow {
				height: 30px;
				right: 6px;
			}

			.filter-panel .select2-container--default.select2-container--open .select2-selection--single,
			.filter-panel .select2-container--default.select2-container--focus .select2-selection--single {
				border-color: #7367F0;
				box-shadow: 0 0 0 3px rgba(115, 103, 240, .12);
				outline: none;
			}

			.filter-panel .select2-container--default .select2-selection--single .select2-selection__placeholder {
				color: #bbb;
			}

			.filter-panel .select2-container--disabled .select2-selection--single {
				background: #f7f7ff;
				opacity: .65;
				cursor: not-allowed;
			}

			.select2-dropdown {
				border: 1.5px solid #e0defd;
				border-radius: 8px;
				box-shadow: 0 4px 20px rgba(115, 103, 240, .13);
				font-size: 0.78rem;
			}

			.select2-results__option--highlighted {
				background: #7367F0 !important;
				color: #fff !important;
			}

			.select2-search--dropdown .select2-search__field {
				border: 1.5px solid #e0defd;
				border-radius: 6px;
				font-size: 0.78rem;
				padding: 4px 8px;
				outline: none;
			}

			.fp-active-badge {
				display: none;
				background: linear-gradient(135deg, #7367F0, #CE9FFC);
				color: #fff;
				border-radius: 20px;
				padding: 1px 8px;
				font-size: 0.68rem;
				font-weight: 700;
				margin-left: 8px;
			}

			.table-responsive {
				border-radius: 0 0 18px 18px;
			}

			#orgTable thead th {
				background: #f4f5fa !important;
				color: #7367F0 !important;
				font-weight: 700;
				text-transform: uppercase;
				font-size: 0.77rem;
				letter-spacing: .5px;
				padding: 14px 12px;
				border-bottom: 2px solid #e8e5ff;
				white-space: nowrap;
			}

			#orgTable tbody td {
				padding: 12px 12px;
				vertical-align: middle;
				color: #4e5154;
				border-bottom: 1px solid #f0f2f5;
				font-size: 0.87rem;
				transition: background .2s;
			}

			#orgTable tbody tr:hover td {
				background: #f8f6ff;
			}

			.badge-pan {
				background: #fff3e0;
				color: #e65100;
				border: 1px solid #ffcc80;
				border-radius: 6px;
				padding: 2px 8px;
				font-size: 0.78rem;
				font-weight: 600;
				font-family: monospace;
				letter-spacing: .5px;
			}

			.badge-gst {
				background: #e8f5e9;
				color: #2e7d32;
				border: 1px solid #a5d6a7;
				border-radius: 6px;
				padding: 2px 8px;
				font-size: 0.78rem;
				font-weight: 600;
				font-family: monospace;
				letter-spacing: .5px;
			}

			.badge-na {
				background: #f0f0f0;
				color: #aaa;
				border: 1px solid #ddd;
				border-radius: 6px;
				padding: 2px 8px;
				font-size: 0.78rem;
			}

			.btn-modal-history {
				background: linear-gradient(135deg, #FF9F43, #F6D365);
				border: none;
				color: #fff;
				font-size: 0.74rem;
				font-weight: 600;
				border-radius: 20px;
				padding: 4px 13px;
				box-shadow: 0 3px 10px rgba(255, 159, 67, .3);
				transition: all .22s;
				white-space: nowrap;
				cursor: pointer;
			}

			.btn-modal-history:hover {
				transform: translateY(-2px);
				box-shadow: 0 6px 16px rgba(255, 159, 67, .5);
				color: #fff;
			}

			.btn-modal-gst {
				background: linear-gradient(135deg, #28C76F, #48DA89);
				border: none;
				color: #fff;
				font-size: 0.74rem;
				font-weight: 600;
				border-radius: 20px;
				padding: 4px 13px;
				box-shadow: 0 3px 10px rgba(40, 199, 111, .3);
				transition: all .22s;
				white-space: nowrap;
				cursor: pointer;
			}

			.btn-modal-gst:hover {
				transform: translateY(-2px);
				box-shadow: 0 6px 16px rgba(40, 199, 111, .5);
				color: #fff;
			}

			.btn-modal-it {
				background: linear-gradient(135deg, #00CFE8, #1FCBE8);
				border: none;
				color: #fff;
				font-size: 0.74rem;
				font-weight: 600;
				border-radius: 20px;
				padding: 4px 13px;
				box-shadow: 0 3px 10px rgba(0, 207, 232, .3);
				transition: all .22s;
				white-space: nowrap;
				cursor: pointer;
			}

			.btn-modal-it:hover {
				transform: translateY(-2px);
				box-shadow: 0 6px 16px rgba(0, 207, 232, .5);
				color: #fff;
			}

			.due-positive {
				background: #fff0f0;
				color: #ea5455;
				border: 1px solid #ffb8b8;
				border-radius: 8px;
				padding: 3px 10px;
				font-weight: 700;
				font-size: 0.82rem;
			}

			.due-zero {
				background: #e8f5e9;
				color: #28c76f;
				border: 1px solid #b2dfdb;
				border-radius: 8px;
				padding: 3px 10px;
				font-weight: 700;
				font-size: 0.82rem;
			}

			.due-credit {
				background: #e3f2fd;
				color: #1565c0;
				border: 1px solid #90caf9;
				border-radius: 8px;
				padding: 3px 10px;
				font-weight: 700;
				font-size: 0.82rem;
			}

			.modal-header-history {
				background: linear-gradient(135deg, #FF9F43, #F6D365);
			}

			.modal-header-gst {
				background: linear-gradient(135deg, #28C76F, #48DA89);
			}

			.modal-header-it {
				background: linear-gradient(135deg, #00CFE8, #1FCBE8);
			}

			.modal-header-history .modal-title,
			.modal-header-gst .modal-title,
			.modal-header-it .modal-title {
				color: #fff;
				font-weight: 700;
			}

			.modal-header-history .close,
			.modal-header-gst .close,
			.modal-header-it .close {
				color: #fff;
				opacity: 1;
			}

			.modal-body-content {
				min-height: 120px;
			}

			.modal-loader {
				display: flex;
				justify-content: center;
				align-items: center;
				height: 140px;
			}

			.modal-loader .spinner-border {
				width: 2.4rem;
				height: 2.4rem;
			}

			.dataTables_wrapper .dataTables_paginate .paginate_button.current,
			.dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
				background: linear-gradient(135deg, #7367F0, #CE9FFC) !important;
				color: #fff !important;
				border: none !important;
				border-radius: 8px !important;
			}

			.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
				background: #f0eeff !important;
				color: #7367F0 !important;
				border: none !important;
				border-radius: 8px !important;
			}

			.dataTables_wrapper .dataTables_filter input {
				border-radius: 20px;
				border: 1.5px solid #e0defd;
				padding: 6px 16px;
				color: #4e5154;
			}

			.dataTables_wrapper .dataTables_filter input:focus {
				border-color: #7367F0;
				box-shadow: 0 0 0 3px rgba(115, 103, 240, .15);
				outline: none;
			}

			.dataTables_wrapper {
				padding: 12px 18px 16px;
			}

			/* Table loading overlay */
			.table-loading-overlay {
				display: none;
				position: absolute;
				top: 0;
				left: 0;
				right: 0;
				bottom: 0;
				background: rgba(255, 255, 255, 0.82);
				z-index: 99;
				border-radius: 0 0 18px 18px;
				justify-content: center;
				align-items: center;
				flex-direction: column;
				gap: 12px;
				backdrop-filter: blur(2px);
			}

			.table-loading-overlay.active {
				display: flex;
			}

			.table-loading-overlay .tlo-spinner {
				width: 42px;
				height: 42px;
				border: 4px solid #e0defd;
				border-top-color: #7367F0;
				border-radius: 50%;
				animation: tlo-spin 0.75s linear infinite;
			}

			.table-loading-overlay .tlo-text {
				color: #7367F0;
				font-weight: 600;
				font-size: 0.82rem;
				letter-spacing: .3px;
			}

			@keyframes tlo-spin {
				to {
					transform: rotate(360deg);
				}
			}
		</style>
	</head>

	<body class="vertical-layout vertical-menu-modern 2-columns navbar-floating footer-static" data-open="click"
		data-menu="vertical-menu-modern" data-col="2-columns">
		<?php include 'base/header.php'; ?>
		<?php include 'base/menubar.php'; ?>
		<div class="app-content content">
			<div class="content-overlay"></div>
			<div class="header-navbar-shadow"></div>
			<div class="content-wrapper">
				<?php include 'base/breadcrumb.php'; ?>
				<div class="content-header row"></div>
				<div class="content-body">
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card org-card">

									<!-- Card Header -->
									<div class="card-header">
										<h4 class="card-title">
											<i class="fa fa-building"></i>
											Organization Table
										</h4>
										<span class="fp-active-badge" id="activeFiltersBadge"></span>
									</div>

									<!-- Filter Panel -->
									<div class="filter-panel">
										<!-- Search -->
										<div class="fp-group" style="flex:0 0 auto;min-width:220px;">
											<label>Search</label>
											<div style="position:relative;">
												<i class="fa fa-search" style="position:absolute;left:9px;top:50%;transform:translateY(-50%);color:#aaa;font-size:0.75rem;pointer-events:none;"></i>
												<input type="text" id="orgSearchInput" placeholder="Org ID / Name / PAN / GST"
													style="width:100%;padding:6px 10px 6px 28px;border:1px solid #ddd;border-radius:6px;font-size:0.78rem;outline:none;transition:border-color .2s;"
													onfocus="this.style.borderColor='#7367F0'" onblur="this.style.borderColor='#ddd'">
											</div>
										</div>
										<div class="fp-divider"></div>
										<!-- Month -->
										<div class="fp-group">
											<label>Month</label>
											<select id="filterMonth">
												<option value="">Auto</option>
												<option value="1">January</option>
												<option value="2">February</option>
												<option value="3">March</option>
												<option value="4">April</option>
												<option value="5">May</option>
												<option value="6">June</option>
												<option value="7">July</option>
												<option value="8">August</option>
												<option value="9">September</option>
												<option value="10">October</option>
												<option value="11">November</option>
												<option value="12">December</option>
											</select>
										</div>
										<!-- Year -->
										<div class="fp-group">
											<label>Year</label>
											<select id="filterYear">
												<option value="">Auto</option>
												<?php
												$curYr = (int) date('Y');
												for ($yr = $curYr; $yr >= $curYr - 4; $yr--) {
													echo '<option value="' . $yr . '">' . $yr . '</option>';
												}
												?>
											</select>
										</div>
										<!-- DM Filter (admin only) -->
										<?php if ($userRole == "1"): ?>
											<div class="fp-divider"></div>
											<div class="fp-group">
												<label>Dedicated Manager</label>
												<select id="filterDM" style="width:100%;">
													<option value="">All Managers</option>
													<?php
													$dmListQ = mysqli_query(
														$conn,
														"SELECT DISTINCT u.user_id, u.first_name, u.last_name
													 FROM user_table u
													 INNER JOIN organization_master o ON o.dedicated_manager = u.user_id
													 WHERE o.status = '1'
													 ORDER BY u.first_name, u.last_name"
													);
													if ($dmListQ) {
														while ($dmRow = mysqli_fetch_assoc($dmListQ)) {
															$dmFullName = htmlspecialchars(trim($dmRow['first_name'] . ' ' . $dmRow['last_name']));
															$dmId = htmlspecialchars($dmRow['user_id']);
															echo '<option value="' . $dmId . '">' . $dmFullName . '</option>';
														}
													}
													?>
												</select>
											</div>
										<?php endif; ?>
										<div class="fp-divider"></div>
										<!-- Status -->
										<div class="fp-group">
											<label>Status</label>
											<select id="filterStatus">
												<option value="">All Status</option>
												<option value="not_registered">Not Registered</option>
												<option value="not_created">Not Created</option>
												<option value="pending">Pending</option>
												<option value="complete">Complete</option>
											</select>
										</div>
										<div class="fp-divider"></div>
										<!-- Service -->
										<div class="fp-group">
											<label>Service</label>
											<select id="filterService">
												<option value="">All Services</option>
												<option value="gst">GST</option>
												<option value="it">IT (Income Tax)</option>
											</select>
										</div>
										<!-- Classification -->
										<div class="fp-group">
											<label>Classification</label>
											<select id="filterClassification" disabled>
												<option value="">— Select Service First —</option>
											</select>
										</div>
										<div style="margin-left:auto;display:flex;align-items:flex-end;">
											<button class="fp-reset-btn" onclick="resetAllFilters()"><i
													class="fa fa-rotate-left mr-1"></i>Reset</button>
										</div>
									</div>
									<!-- End Filter Panel -->

									<div class="card-content">
										<div class="card-body card-dashboard p-0">
											<div class="table-responsive" style="position:relative;">
												<table class="table table-bordered" id="orgTable" style="width:100%;">
													<thead>
														<tr>
															<th>Org. ID</th>
															<th>Organization Name</th>
															<th>PAN Number</th>
															<th>GST Number</th>
															<th>Dedicated Manager</th>
															<th>History</th>
															<th>GST</th>
															<th>IT</th>
															<th>Payment Due</th>
														</tr>
													</thead>
													<tbody></tbody>
												</table>
												<!-- Table loading overlay -->
												<div class="table-loading-overlay" id="tableLoadingOverlay">
													<div class="tlo-spinner"></div>
													<span class="tlo-text">Loading data&hellip;</span>
												</div>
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

		<!-- HISTORY MODAL -->
		<div class="modal fade" id="historyModal" tabindex="-1" role="dialog" aria-labelledby="historyModalLabel"
			aria-hidden="true">
			<div class="modal-dialog modal-lg modal-dialog-scrollable" role="document" style="position:relative;">
				<!-- Floating close button outside modal -->
				<button type="button" aria-label="Close" onclick="$(this).closest('.modal').modal('hide')"
					style="position:absolute;top:-16px;right:-16px;z-index:9999;background:#fff;border:none;border-radius:8px;width:32px;height:32px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(0,0,0,.15);opacity:.8;font-size:1.4rem;line-height:1;transition:opacity .18s;cursor:pointer;"
					onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='.8'">
					<span aria-hidden="true">&times;</span>
				</button>
				<div class="modal-content"
					style="border:none;border-radius:12px;overflow:hidden;box-shadow:0 12px 40px rgba(0,0,0,.15);">
					<div class="modal-header modal-header-history" style="padding:.8rem 1.2rem;">
						<h5 class="modal-title mb-0" id="historyModalLabel" style="font-weight:700;font-size:0.95rem;">
							<i class="fa fa-clock-rotate-left mr-2"></i>Organization History
						</h5>
					</div>
					<div class="modal-body" id="historyModalBody"
						style="background:#fafafa;padding:1rem 1.2rem;max-height:65vh;overflow-y:auto;">
						<div class="modal-loader">
							<div class="spinner-border text-warning" role="status"><span class="sr-only">Loading...</span>
							</div>
						</div>
					</div>
					<div class="modal-footer" style="background:#fff;border-top:1px solid #f0f0f0;padding:.6rem 1rem;">
						<button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
					</div>
				</div>
			</div>
		</div>

		<!-- GST MODAL -->
		<div class="modal fade" id="gstModal" tabindex="-1" role="dialog" aria-labelledby="gstModalLabel"
			aria-hidden="true">
			<div class="modal-dialog modal-lg modal-dialog-scrollable" role="document" style="position:relative;">
				<!-- Floating close button outside modal -->
				<button type="button" aria-label="Close" onclick="$(this).closest('.modal').modal('hide')"
					style="position:absolute;top:-16px;right:-16px;z-index:9999;background:#fff;border:none;border-radius:8px;width:32px;height:32px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(0,0,0,.15);opacity:.8;font-size:1.4rem;line-height:1;transition:opacity .18s;cursor:pointer;"
					onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='.8'">
					<span aria-hidden="true">&times;</span>
				</button>
				<div class="modal-content">
					<div class="modal-header modal-header-gst">
						<h5 class="modal-title" id="gstModalLabel"><i class="fa fa-file-invoice-dollar mr-1"></i> GST
							Details</h5>
					</div>
					<div class="modal-body modal-body-content" id="gstModalBody">
						<div class="modal-loader">
							<div class="spinner-border text-success" role="status"><span class="sr-only">Loading...</span>
							</div>
						</div>
					</div>
					<div class="modal-footer"><button type="button" class="btn btn-secondary"
							data-dismiss="modal">Close</button></div>
				</div>
			</div>
		</div>

		<!-- IT MODAL -->
		<div class="modal fade" id="itModal" tabindex="-1" role="dialog" aria-labelledby="itModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-lg modal-dialog-scrollable" role="document" style="position:relative;">
				<!-- Floating close button outside modal -->
				<button type="button" aria-label="Close" onclick="$(this).closest('.modal').modal('hide')"
					style="position:absolute;top:-16px;right:-16px;z-index:9999;background:#fff;border:none;border-radius:8px;width:32px;height:32px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(0,0,0,.15);opacity:.8;font-size:1.4rem;line-height:1;transition:opacity .18s;cursor:pointer;"
					onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='.8'">
					<span aria-hidden="true">&times;</span>
				</button>
				<div class="modal-content">
					<div class="modal-header modal-header-it">
						<h5 class="modal-title" id="itModalLabel"><i class="fa fa-landmark mr-1"></i> IT Details</h5>
					</div>
					<div class="modal-body modal-body-content" id="itModalBody">
						<div class="modal-loader">
							<div class="spinner-border text-info" role="status"><span class="sr-only">Loading...</span>
							</div>
						</div>
					</div>
					<div class="modal-footer"><button type="button" class="btn btn-secondary"
							data-dismiss="modal">Close</button></div>
				</div>
			</div>
		</div>


		<!-- UPDATE SERVICE DETAILS MODAL (Mark as Done) -->
		<div class="modal fade" id="updateServiceDetailsModal" tabindex="-1" role="dialog" aria-labelledby="updateServiceDetailsModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-lg modal-dialog-scrollable" role="document" style="position:relative;">
				<button type="button" aria-label="Close" onclick="$(this).closest('.modal').modal('hide')"
					style="position:absolute;top:-16px;right:-16px;z-index:9999;background:#fff;border:none;border-radius:8px;width:32px;height:32px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(0,0,0,.15);opacity:.8;font-size:1.4rem;line-height:1;transition:opacity .18s;cursor:pointer;"
					onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='.8'">
					<span aria-hidden="true">&times;</span>
				</button>
				<div class="modal-content" style="border-radius:14px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.18);">
					<div class="modal-header" style="background:linear-gradient(135deg,#7367F0,#CE9FFC);border-bottom:none;padding:18px 24px;">
						<h5 class="modal-title" id="updateServiceDetailsModalLabel" style="color:#fff;font-weight:700;font-size:1.05rem;">
							<i class="fa fa-pen-to-square mr-2"></i>
							Update Details — <span id="usdModalSvcName" style="font-weight:400;opacity:.9;"></span>
						</h5>
					</div>
					<div class="modal-body" id="usdModalBody" style="padding:24px;">
						<div class="text-center py-4" id="usdModalLoader">
							<div class="spinner-border text-primary" role="status"></div>
							<p class="text-muted mt-2 mb-0" style="font-size:0.85rem;">Loading service details…</p>
						</div>
						<div id="usdModalForm" style="display:none;">
							<!-- Hidden -->
							<input type="hidden" id="usdLogId">
							<input type="hidden" id="usdOrgId">
							<input type="hidden" id="usdSvcId">
							<div class="row">
								<div class="form-group col-md-4">
									<label style="font-weight:600;font-size:0.82rem;color:#555;">Audit Status</label>
									<select id="usdAuditType" class="form-control" style="border-radius:8px;font-size:0.88rem;">
										<option value="">Select Audit Status</option>
										<option value="1">Audited</option>
										<option value="2">Not Audited</option>
										<option value="3">NA</option>
									</select>
								</div>
								<div class="form-group col-md-4">
									<label style="font-weight:600;font-size:0.82rem;color:#555;">For Period</label>
									<select id="usdForPeriod" class="form-control" style="border-radius:8px;font-size:0.88rem;">
										<option value="">Select Period</option>
									</select>
								</div>
								<div class="form-group col-md-4">
									<label style="font-weight:600;font-size:0.82rem;color:#555;">Filing Date</label>
									<input type="date" id="usdFilingDate" class="form-control" style="border-radius:8px;font-size:0.88rem;">
								</div>
								<div class="form-group col-md-4">
									<label style="font-weight:600;font-size:0.82rem;color:#555;">Service Due Date</label>
									<input type="date" id="usdDueDate" class="form-control" style="border-radius:8px;font-size:0.88rem;">
								</div>
								<div class="form-group col-md-4">
									<label style="font-weight:600;font-size:0.82rem;color:#555;">Assign To</label>
									<select id="usdAssignTo" class="form-control" style="border-radius:8px;font-size:0.88rem;">
										<option value="">Select User</option>
									</select>
								</div>
								<div class="form-group col-md-4">
									<label style="font-weight:600;font-size:0.82rem;color:#555;">Service Status</label>
									<select id="usdServiceStatus" class="form-control" style="border-radius:8px;font-size:0.88rem;">
										<option value="">Select Status</option>
									</select>
								</div>
								<div class="form-group col-md-4">
									<label style="font-weight:600;font-size:0.82rem;color:#555;">Renew Service</label>
									<select id="usdRenewService" class="form-control" style="border-radius:8px;font-size:0.88rem;">
										<option value="No" selected>No</option>
										<option value="Yes">Yes</option>
									</select>
								</div>
								<div class="form-group col-md-12">
									<label style="font-weight:600;font-size:0.82rem;color:#555;">Particuler Details</label>
									<input type="text" id="usdParticuler" class="form-control" placeholder="Enter particuler details…" style="border-radius:8px;font-size:0.88rem;">
								</div>
								<div class="form-group col-md-12">
									<label style="font-weight:600;font-size:0.82rem;color:#555;">Remarks</label>
									<input type="text" id="usdRemarks" class="form-control" placeholder="Enter remarks…" style="border-radius:8px;font-size:0.88rem;">
								</div>
							</div>
						</div>
					</div>
					<div class="modal-footer" style="border-top:1px solid #f0f0f0;padding:14px 24px;background:#fafafa;">
						<button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius:8px;font-size:0.85rem;">Cancel</button>
						<button type="button" id="usdSubmitBtn" onclick="submitUpdateServiceDetails()" class="btn btn-primary" style="background:linear-gradient(135deg,#7367F0,#CE9FFC);border:none;border-radius:8px;font-size:0.85rem;font-weight:700;padding:8px 24px;">
							<i class="fa fa-check mr-1"></i> Update Details
						</button>
						<button id="usdLoadingBtn" class="btn btn-danger mb-0" type="button" disabled style="display:none;border-radius:8px;font-size:0.85rem;">
							<span class="spinner-border spinner-border-sm mr-1" role="status" aria-hidden="true"></span> Saving…
						</button>
					</div>
				</div>
			</div>
		</div>
		<div class="sidenav-overlay"></div>
		<div class="drag-target"></div>
		<?php include 'base/footer.php'; ?>

		<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
		<script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
		<!-- NOTE: datatable.js intentionally excluded — we initialize #orgTable manually below -->

		<script>
			// Classification options injected from DB
			// GST group derived from known GSTR-1 service_id=1; IT group known as sg.id=3
			var gstClassifications = <?php
			// Get the service_group of GSTR-1 (service_id=1), then fetch all services in that group
			$gstGrpQ = mysqli_query($conn, "SELECT service_group FROM service_master WHERE id = '1' LIMIT 1");
			$gstGrpId = ($gstGrpQ && $gr = mysqli_fetch_assoc($gstGrpQ)) ? (int) $gr['service_group'] : 0;
			$gstArr = [];
			if ($gstGrpId > 0) {
				$gstSvcQ = mysqli_query($conn, "SELECT id, service_name FROM service_master WHERE service_group = '$gstGrpId' ORDER BY service_name");
				if ($gstSvcQ) {
					while ($gRow = mysqli_fetch_assoc($gstSvcQ))
						$gstArr[] = ['id' => $gRow['id'], 'name' => $gRow['service_name']];
				}
			}
			echo json_encode($gstArr);
			?>;

			var itClassifications = <?php
			// IT group is confirmed as sg.id=3 (same ID used in existing getItCell function)
			$itSvcQ = mysqli_query($conn, "SELECT id, service_name FROM service_master WHERE service_group = '3' ORDER BY service_name");
			$itArr = [];
			if ($itSvcQ) {
				while ($iRow = mysqli_fetch_assoc($itSvcQ))
					$itArr[] = ['id' => $iRow['id'], 'name' => $iRow['service_name']];
			}
			echo json_encode($itArr);
			?>;

			// DataTable instance — stored for direct access in reloadOrgTable()
			var orgTableDT = null;

			// DataTable init — deferred to avoid conflict with global datatable.js ready chain
			$(document).ready(function () {

				// ── Select2 for all filter dropdowns ───────────────────────────
				var s2opts = {
					minimumResultsForSearch: 6,
					width: '100%',
					dropdownAutoWidth: false
				};
				$('#filterMonth').select2($.extend({}, s2opts, { placeholder: 'Auto' }));
				$('#filterYear').select2($.extend({}, s2opts, { placeholder: 'Auto' }));
				$('#filterStatus').select2($.extend({}, s2opts, { placeholder: 'All Status' }));
				$('#filterService').select2($.extend({}, s2opts, { placeholder: 'All Services' }));
				$('#filterClassification').select2($.extend({}, s2opts, { placeholder: '— Select Service First —' }));
				if ($('#filterDM').length) {
					$('#filterDM').select2($.extend({}, s2opts, { placeholder: 'All Managers' }));
				}

				// ── Wire change events ─────────────────────────────────────────
				$('#filterMonth, #filterYear, #filterStatus, #filterClassification, #filterDM')
					.on('select2:select select2:clear', function () { reloadOrgTable(); });
				$('#filterService')
					.on('select2:select select2:clear', function () { onServiceChange(); });

				setTimeout(function () {
					// Suppress DataTable errors from theme's global datatable.js
					$.fn.DataTable.ext.errMode = 'none';

					// Destroy if already initialized by theme script
					try {
						if ($.fn.DataTable.isDataTable('#orgTable')) {
							$('#orgTable').DataTable().destroy();
						}
					} catch (e) { }

					orgTableDT = $('#orgTable').DataTable({
						processing: false,
						serverSide: true,
						ajax: {
							url: 'dmOrganizationTableBackend',
							type: 'POST',
							data: function (d) {
								d.filter_month = $('#filterMonth').val() || '';
								d.filter_year = $('#filterYear').val() || '';
								d.filter_status = $('#filterStatus').val() || '';
								d.filter_service = $('#filterService').val() || '';
								d.filter_classification = $('#filterClassification').val() || '';
								d.filter_dm = $('#filterDM').val() || '';
							},
							beforeSend: function () {
								$('#tableLoadingOverlay').addClass('active');
							},
							complete: function () {
								$('#tableLoadingOverlay').removeClass('active');
							}
						},
						columns: [
							{ data: 'org_id', orderable: true },
							{ data: 'org_name', orderable: true },
							{ data: 'pan_number', orderable: false },
							{ data: 'gst_number', orderable: false },
							{ data: 'dedicated_manager', orderable: false },
							{ data: 'history_btn', orderable: false },
							{ data: 'gst_btn', orderable: false },
							{ data: 'it_btn', orderable: false },
							{ data: 'payment_due', orderable: false }
						],
						order: [[0, 'asc']],
						pageLength: 10,
						language: {
							processing: '<div class="d-flex justify-content-center align-items-center" style="padding:20px;"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div></div>',
							emptyTable: '<div class="text-center py-4 text-muted"><i class="fa fa-folder-open fa-2x mb-2 d-block"></i>No organizations found</div>',
							zeroRecords: '<div class="text-center py-4 text-muted"><i class="fa fa-search fa-2x mb-2 d-block"></i>No matching organizations found</div>'
						}
					});
				}, 0);
			});


			// Service change: rebuild classification dropdown
			function onServiceChange() {
				var svc = $('#filterService').val();
				var $cls = $('#filterClassification');

				// Destroy Select2 before modifying options
				if ($cls.data('select2')) $cls.select2('destroy');

				$cls[0].innerHTML = '<option value="">All Classifications</option>';
				$cls[0].disabled = false;
				var list = (svc === 'gst') ? gstClassifications : (svc === 'it') ? itClassifications : [];
				if (!list || list.length === 0) {
					$cls[0].innerHTML = '<option value="">— Select Service First —</option>';
					$cls[0].disabled = true;
				} else {
					list.forEach(function (item) {
						var opt = document.createElement('option');
						opt.value = item.id;
						opt.textContent = item.name;
						$cls[0].appendChild(opt);
					});
				}

				// Re-initialize Select2
				$cls.select2({
					minimumResultsForSearch: 6, width: '100%', dropdownAutoWidth: false,
					placeholder: '— Select Service First —'
				});
				reloadOrgTable();
			}

			// Reload DataTable using stored instance — avoids isDataTable() false negatives
			function reloadOrgTable() {
				updateActiveBadge();
				if (orgTableDT) {
					orgTableDT.ajax.reload();
				}
			}

			function updateActiveBadge() {
				var count = 0;
				['filterMonth', 'filterYear', 'filterStatus', 'filterService', 'filterClassification', 'filterDM'].forEach(function (id) {
					var el = document.getElementById(id);
					if (el && el.value && !el.disabled) count++;
				});
				var badge = document.getElementById('activeFiltersBadge');
				if (badge) {
					badge.style.display = count > 0 ? 'inline-block' : 'none';
					badge.textContent = count + ' Filter' + (count > 1 ? 's' : '') + ' Active';
				}
			}

			// ── Search input → DataTable server-side search (debounced 400ms)
			var _searchTimer;
			$('#orgSearchInput').on('input', function () {
				clearTimeout(_searchTimer);
				var val = $(this).val();
				_searchTimer = setTimeout(function () {
					if (orgTableDT) orgTableDT.search(val).draw();
				}, 400);
			});

			// Reset all filters
			function resetAllFilters() {
				['filterMonth', 'filterYear', 'filterStatus', 'filterService', 'filterDM'].forEach(function (id) {
					var $el = $('#' + id);
					if ($el.length) $el.val(null).trigger('change');
				});
				// Reset classification: destroy Select2, reset HTML, re-init
				var $cls = $('#filterClassification');
				if ($cls.data('select2')) $cls.select2('destroy');
				$cls[0].innerHTML = '<option value="">— Select Service First —</option>';
				$cls[0].disabled = true;
				$cls.select2({
					minimumResultsForSearch: 6, width: '100%', dropdownAutoWidth: false,
					placeholder: '— Select Service First —'
				});
				// Clear search input
				$('#orgSearchInput').val('');
				if (orgTableDT) orgTableDT.search('').draw();
				reloadOrgTable();
			}

			// Modal openers
			function openHistoryModal(orgId) {
				$('#historyModalBody').html('<div class="modal-loader"><div class="spinner-border text-warning" role="status"></div></div>');
				$('#historyModal').modal('show');
				$.ajax({
					url: 'dmOrganizationTableModal', type: 'POST', data: { type: 'history', org_id: orgId },
					success: function (r) { $('#historyModalBody').html(r); },
					error: function () { $('#historyModalBody').html('<div class="alert alert-danger m-3">Failed to load history.</div>'); }
				});
			}

			function openGstModal(orgId) {
				$('#gstModalBody').html('<div class="modal-loader"><div class="spinner-border text-success" role="status"></div></div>');
				$('#gstModal').modal('show');
				$.ajax({
					url: 'dmOrganizationTableModal', type: 'POST', data: { type: 'gst', org_id: orgId },
					success: function (r) { $('#gstModalBody').html(r); },
					error: function () { $('#gstModalBody').html('<div class="alert alert-danger m-3">Failed to load GST data.</div>'); }
				});
			}

			function openItModal(orgId) {
				$('#itModalBody').html('<div class="modal-loader"><div class="spinner-border text-info" role="status"></div></div>');
				$('#itModal').modal('show');
				$.ajax({
					url: 'dmOrganizationTableModal', type: 'POST', data: { type: 'it', org_id: orgId },
					success: function (r) { $('#itModalBody').html(r); },
					error: function () { $('#itModalBody').html('<div class="alert alert-danger m-3">Failed to load IT data.</div>'); }
				});
			}

			// ── Mark service as Done (no page reload) ──────────────────────────
			function markServiceDone(orgId, svcId, logId, btn) {
			if (btn.disabled) return;
			// Open the Update Details modal instead of directly submitting
			openUpdateServiceDetailsModal(orgId, svcId, logId, btn.getAttribute('data-pill-label') || 'Service', btn);
		}

		// Stores a reference to the Done button so we can update it after save
		var _usdDoneBtn = null;
		var _usdDoneLabel = '';

		function openUpdateServiceDetailsModal(orgId, svcId, logId, svcLabel, triggerBtn) {
			_usdDoneBtn   = triggerBtn || null;
			_usdDoneLabel = svcLabel  || 'Service';

			// Set header label
			$('#usdModalSvcName').text(svcLabel);

			// Show modal with loader
			$('#usdModalLoader').show();
			$('#usdModalForm').hide();
			$('#updateServiceDetailsModal').modal('show');

			// Load form data via AJAX
			$.ajax({
				url:  'dmOrganizationTableModal',
				type: 'POST',
				data: { type: 'get_service_form', org_id: orgId, service_id: svcId, log_id: logId },
				dataType: 'json',
				success: function(data) {
					if (!data || !data.success) {
						$('#usdModalLoader').html('<div class="alert alert-danger m-3">' + (data && data.message ? data.message : 'Failed to load.') + '</div>');
						return;
					}

					// Set hidden fields
					$('#usdLogId').val(data.log_id || logId);
					$('#usdOrgId').val(orgId);
					$('#usdSvcId').val(svcId);

					// Audit type
					$('#usdAuditType').val(data.audit_type || '');

					// Period dropdown
					var $per = $('#usdForPeriod');
					$per.empty().append('<option value="">Select Period</option>');
					$.each(data.period_options || [], function(i, p) {
						var sel = (p === data.for_period) ? ' selected' : '';
						$per.append('<option value="' + $("<span>").text(p).html() + '"' + sel + '>' + $("<span>").text(p).html() + '</option>');
					});

					// Filing date
					$('#usdFilingDate').val(data.filing_date || '');

					// Due date
					$('#usdDueDate').val(data.due_date || '');

					// Assign To
					var $at = $('#usdAssignTo');
					$at.empty().append('<option value="">Select User</option>');
					$.each(data.users || [], function(i, u) {
						var sel = (String(u.id) === String(data.assign_to)) ? ' selected' : '';
						$at.append('<option value="' + u.id + '"' + sel + '>' + $("<span>").text(u.name).html() + '</option>');
					});

					// Service Status — default to Filed (6) since this is "Mark as Done"
					var $ss = $('#usdServiceStatus');
					$ss.empty().append('<option value="">Select Status</option>');
					$.each(data.statuses || [], function(i, s) {
						var sel = (String(s.id) === '6') ? ' selected' : '';
						$ss.append('<option value="' + s.id + '"' + sel + '>' + $("<span>").text(s.name).html() + '</option>');
					});

					// Renew
					$('#usdRenewService').val('No');

					// Text fields
					$('#usdParticuler').val(data.particuler || '');
					$('#usdRemarks').val(data.remarks || '');

					// Show form
					$('#usdModalLoader').hide();
					$('#usdModalForm').show();

					// Enable Select2 on all modal dropdowns
					$('#usdAuditType, #usdForPeriod, #usdAssignTo, #usdServiceStatus, #usdRenewService').each(function() {
						if ($(this).data('select2')) {
							$(this).select2('destroy');
						}
						$(this).select2({
							width: '100%',
							dropdownParent: $('#updateServiceDetailsModal')
						});
					});
				},
				error: function() {
					$('#usdModalLoader').html('<div class="alert alert-danger m-3">Server error. Please try again.</div>');
				}
			});
		}

		function submitUpdateServiceDetails() {
			var logId   = $('#usdLogId').val();
			var orgId   = $('#usdOrgId').val();
			var svcId   = $('#usdSvcId').val();

			if (!logId) { alert('No service log found. Please try again.'); return; }

			$('#usdSubmitBtn').hide();
			$('#usdLoadingBtn').show();

			$.ajax({
				url:  'dmOrganizationTableModal',
				type: 'POST',
				data: {
					type:           'update_service_log',
					org_id:         orgId,
					log_id:         logId,
					service_id:     svcId,
					audit_type:     $('#usdAuditType').val(),
					for_period:     $('#usdForPeriod').val(),
					filing_date:    $('#usdFilingDate').val(),
					due_date:       $('#usdDueDate').val(),
					assign_to:      $('#usdAssignTo').val(),
					service_status: $('#usdServiceStatus').val(),
					renew_service:  $('#usdRenewService').val(),
					particuler:     $('#usdParticuler').val().replace(/&/g, '~'),
					remarks:        $('#usdRemarks').val().replace(/&/g, '~')
				},
				dataType: 'json',
				success: function(res) {
					$('#usdSubmitBtn').show();
					$('#usdLoadingBtn').hide();

					if (res && res.success) {
						$('#updateServiceDetailsModal').modal('hide');

						// Update the pill in the DataTable row inline
						if (_usdDoneBtn) {
							var status = parseInt($('#usdServiceStatus').val());
							if (status === 6) {
								var donePill = '<span style="display:inline-flex;align-items:center;gap:3px;background:#e8f5e9;color:#2e7d32;'
									+ 'border:1px solid #c8e6c9;border-radius:10px;padding:2px 7px;font-size:0.69rem;font-weight:600;white-space:nowrap;">'
									+ '<i class="fa fa-check" style="font-size:0.6rem;"></i>&nbsp;' + $("<span>").text(_usdDoneLabel).html() + ': Filed</span>';
								var $btn = $(_usdDoneBtn);
								var $parent = $btn.parent('div');
								if ($parent.length) { $parent.replaceWith(donePill); }
								else { $btn.replaceWith(donePill); }
							}
						}
						// Show success toast
						var toastHtml = '<div id="usdToast" style="position:fixed;bottom:24px;right:24px;z-index:99999;'
							+ 'background:linear-gradient(135deg,#28C76F,#20a55a);color:#fff;border-radius:12px;'
							+ 'padding:12px 22px;font-weight:700;font-size:0.9rem;box-shadow:0 8px 24px rgba(40,199,111,.4);'
							+ 'display:flex;align-items:center;gap:8px;animation:slideInRight .3s ease;">'
							+ '<i class="fa fa-circle-check"></i> Service details updated successfully!'
							+ (res.new_period ? ' Renewed → ' + $("<span>").text(res.new_period).html() : '')
							+ '</div>';
						$('body').append(toastHtml);
						setTimeout(function() { $('#usdToast').fadeOut(400, function() { $(this).remove(); }); }, 3500);
					} else {
						alert(res && res.message ? res.message : 'Could not update. Please try again.');
					}
				},
				error: function() {
					$('#usdSubmitBtn').show();
					$('#usdLoadingBtn').hide();
					alert('Server error. Please try again.');
				}
			});
		}
		</script>

	</body>

	</html>
	<?php
}
?>