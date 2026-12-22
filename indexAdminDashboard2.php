<?php
$showModal = false;
if (!isset($_SESSION['welcome_modal_shown'])) {
	$showModal = true;
	$_SESSION['welcome_modal_shown'] = true;
}
?>
<style>
	.blinking-badge {
		animation: blinker 1.5s linear infinite;
	}

	@keyframes blinker {
		50% {
			opacity: 0;
		}
	}

	/* Welcome Modal Styles */
	.welcome-modal-overlay {
		position: fixed;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		background: rgba(15, 23, 42, 0.7);
		backdrop-filter: blur(8px);
		-webkit-backdrop-filter: blur(8px);
		z-index: 10000;
		display: flex;
		justify-content: center;
		align-items: center;
		opacity: 0;
		visibility: hidden;
		transition: opacity 0.4s ease, visibility 0.4s ease;
	}

	.welcome-modal-overlay.show {
		opacity: 1;
		visibility: visible;
	}

	.welcome-modal-content {
		background: linear-gradient(30deg, #f52f64, rgba(67, 67, 67, 0.8));
		padding: 40px;
		border-radius: 25px;
		box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
		color: white;
		position: relative;
		width: 90%;
		max-width: 950px;
		border: 1px solid rgba(255, 255, 255, 0.1);
		transform: scale(0.8) translateY(20px);
		transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
	}

	.welcome-modal-overlay.show .welcome-modal-content {
		transform: scale(1) translateY(0);
	}

	.welcome-modal-close {
		position: absolute;
		top: 15px;
		right: 15px;
		background: rgba(255, 255, 255, 0.2);
		border: none;
		color: white;
		width: 36px;
		height: 36px;
		border-radius: 50%;
		font-size: 24px;
		line-height: 36px;
		text-align: center;
		cursor: pointer;
		transition: all 0.3s ease;
	}

	.welcome-modal-close:hover {
		background: rgba(255, 255, 255, 0.3);
		transform: rotate(90deg) scale(1.1);
	}

	.modal-profile-container {
		display: flex;
		align-items: center;
		gap: 35px;
	}

	.modal-profile-pic img {
		width: 180px;
		height: 180px;
		border-radius: 50%;
		object-fit: cover;
		border: 4px solid rgba(255, 255, 255, 0.2);
		box-shadow: 0 0 25px rgba(121, 171, 255, 0.5), 0 10px 30px rgba(0, 0, 0, 0.2);
	}

	.modal-profile-details h2 {
		font-size: 2.5rem;
		font-weight: 700;
		margin: 0 0 10px 0;
		text-shadow: 0 3px 8px rgba(0, 0, 0, 0.3);
		letter-spacing: 1px;
	}

	.modal-profile-details p {
		font-size: 1.1rem;
		opacity: 0.9;
		line-height: 1.6;
		margin: 0;
	}

	.modal-about-section {
		background: rgba(255, 255, 255, 0.05);
		border-radius: 20px;
		padding: 25px;
		border: 1px solid rgba(255, 255, 255, 0.1);
	}

	.modal-about-section h5 {
		font-size: 1.5rem;
		font-weight: 900;
		margin-bottom: 10px;
		color: #e8f1f8;
	}

	@media (max-width: 768px) {
		.welcome-modal-content {
			padding: 25px;
			width: 95%;
			max-height: 90vh;
			overflow-y: auto;
		}

		.modal-profile-container {
			flex-direction: column;
			gap: 20px;
			text-align: center;
		}

		.modal-profile-pic img {
			width: 120px;
			height: 120px;
		}

		.modal-profile-details h2 {
			font-size: 1.8rem;
		}

		.modal-about-section {
			text-align: left;
		}
	}

	.notices-head {
		padding: 1.5rem 1.5rem 13px !important;
	}

	/* Imported from dashboard styles */
	body.dark-layout .main-menu .shadow-bottom {
		background: linear-gradient(180deg, #10174300 44%, rgba(15, 22, 66, 0.51) 73%, rgba(44, 48, 60, 0));
	}
	body.dark-layout .nav .nav-item .nav-link {
		background-color: #10163a00;
	}
	.dashboardList .list-group-item {
		padding: 9px 20px;
		font-size: 13px;
	}
	#dashboard-dark-bg {
		position: fixed;
		top: 0;
		left: 0;
		right: 0;
		bottom: 0;
		width: 100%;
		height: 100%;
		z-index: -100;
		background: 
			radial-gradient(circle at 15% 50%, rgba(115, 103, 240, 0.15), transparent 25%), 
			radial-gradient(circle at 85% 30%, rgba(40, 199, 111, 0.15), transparent 25%), 
			linear-gradient(135deg, #161d31 0%, #1e2742 100%);
		opacity: 0;
		transition: opacity 0.5s ease;
	}
	.dark-mode-active #dashboard-dark-bg {
		opacity: 1;
	}
	.dark-mode-active .content-wrapper, .dark-mode-active .content-body {
		background: transparent !important;
	}
	.dark-mode-active .card {
		background: rgba(255, 255, 255, 0.1) !important;
		backdrop-filter: blur(10px);
		-webkit-backdrop-filter: blur(10px);
		border-radius: 15px !important;
		border: 1px solid rgba(255, 255, 255, 0.2) !important;
		box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37) !important;
		animation: fadeIn 0.7s ease-in-out;
	}
	.dark-mode-active .card-header {
		background: transparent !important;
		border-bottom: 1px solid rgba(255, 255, 255, 0.2) !important;
	}
	.dark-mode-active .card-title {
		color: #f0f0f0 !important;
	}
	.dark-mode-active .profile-card-override {
		background-image: none !important;
	}
	.dark-mode-active .dashboardList .list-group-item {
		background-color: transparent !important;
		color: #e0e0e0;
		border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
	}
	.dark-mode-active .dashboardList .list-group-item:last-child {
		border-bottom: none !important;
	}
	.dark-mode-active .dashboardList .list-group-item a, .dark-mode-active .dashboardList .list-group-item b {
		color: #fff !important;
	}
	@keyframes fadeIn {
		from { opacity: 0; transform: translateY(30px); }
		to { opacity: 1; transform: translateY(0); }
	}
	.dark-mode-active .breadcrumb .breadcrumb-item a, .dark-mode-active .breadcrumb-item.active, .dark-mode-active .card-text {
		color: #fff !important;
	}
	.dark-mode-active .header-navbar-shadow {
		display: none;
	}
	.dark-mode-active .main-menu {
		background-color: #262c49 !important;
	}
	.dark-mode-active .darkMode-Bg {
		background-image: linear-gradient(120deg, rgba(229, 233, 255, 0.95) 0%, rgba(15, 155, 215, 0.8) 50%, rgba(0, 11, 161, 0.95) 100%) !important;
		border: none !important;
	}
	.dark-mode-active .Bg-Shadow {
		background: linear-gradient(to right, #2c3e50, #4ca1af) !important; 
		border: none !important;
	}

	/* New Icon Button Grid Styles */
	.btn-grad-common { background-size: 200% auto; color: white !important; border: none; transition: 0.5s; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
	.btn-grad-common:hover { background-position: right center; transform: translateY(-2px); box-shadow: 0 6px 8px rgba(0,0,0,0.15); }
	.btn-grad-1 { background-image: linear-gradient(to right, #314755 0%, #26a0da 51%, #314755 100%); }
	.btn-grad-2 { background-image: linear-gradient(to right, #2b5876 0%, #4e4376 51%, #2b5876 100%); }
	.btn-grad-3 { background-image: linear-gradient(to right, #e65c00 0%, #F9D423 51%, #e65c00 100%); }
	.btn-grad-4 { background-image: linear-gradient(to right, #1488CC 0%, #2B32B2 51%, #1488CC 100%); }
	.btn-grad-5 { background-image: linear-gradient(to right, #ec008c 0%, #fc6767 51%, #ec008c 100%); }
	.btn-grad-6 { background-image: linear-gradient(to right, #cc2b5e 0%, #753a88 51%, #cc2b5e 100%); }
	.btn-grad-7 { background-image: linear-gradient(to right, #2193b0 0%, #6dd5ed 51%, #2193b0 100%); }
	.btn-grad-8 { background-image: linear-gradient(to right, #b92b27 0%, #1565C0 51%, #b92b27 100%); }
	.btn-grad-9 { background-image: linear-gradient(to right, #8E2DE2 0%, #4A00E0 51%, #8E2DE2 100%); }
	.btn-grad-10 { background-image: linear-gradient(to right, #1FA2FF 0%, #12D8FA 51%, #A6FFCB 100%); }
	.btn-grad-11 { background-image: linear-gradient(to right, #FF512F 0%, #DD2476 51%, #FF512F 100%); }
	.btn-grad-12 { background-image: linear-gradient(to right, #FF5F6D 0%, #FFC371 51%, #FF5F6D 100%); }
	.btn-grad-13 { background-image: linear-gradient(to right, #11998e 0%, #38ef7d 51%, #11998e 100%); }
	
	.icon-btn-grid {
		display: grid;
		grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
		gap: 1.2rem;
		padding: 1rem 0.5rem;
	}
	.icon-btn {
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
		height: 95px;
		width: 100%;
		border-radius: 12px;
		color: #ffffff;
		font-size: 1.8rem;
		text-align: center;
		transition: all 0.3s ease;
		padding: 0;
		position: relative;
		cursor: pointer;
		outline: none;
	}
	.icon-btn:hover {
		transform: translateY(-5px);
		box-shadow: 0 8px 25px -8px rgba(0,0,0,0.5);
	}
	.icon-btn .btn-text {
		font-size: 0.75rem;
		margin-top: 8px;
		font-weight: 600;
		white-space: normal;
		line-height: 1.2;
		padding: 0 5px;
	}
	.icon-btn .badge {
		position: absolute;
		top: -8px;
		right: -8px;
		font-size: 0.8rem;
		padding: 4px 6px;
		box-shadow: 0 2px 5px rgba(0,0,0,0.2);
		border: 2px solid #fff;
	}
	.dark-mode-active .icon-btn .badge {
		border-color: #2c303b;
	}
</style>
<!-- Card and Notification -->
<div id="dashboard-dark-bg"></div>
<section id="profile-info">
	<div class="row">
		<div class="col-12">
			<div class="card text-white profile-card-override darkMode-Bg"
				style="background-image: linear-gradient(120deg, rgba(229, 233, 255, 0.95) 0%, rgba(15, 155, 215, 0.8) 50%, rgba(0, 11, 161, 0.95) 100%); border: none; box-shadow: 0 4px 15px 0 rgba(0, 0, 0, 0.2);">
				<div class="card-body" style="padding: 20px;">
					<?php
					$selectUserProfilePic = mysqli_query($conn, "select * from user_table where user_id='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'");
					$rowUserProfilePic = mysqli_fetch_array($selectUserProfilePic);
					$imageSrc = "app-assets/images/portrait/small/avatar-s-11.jpg";
					if (!empty($rowUserProfilePic['image_file'])) {
						$imageSrc = "userImage/" . $rowUserProfilePic['image_file'];
					}
					?>
					<div class="row align-items-center">
						<div class="col-md-4 col-12 d-flex justify-content-start align-items-center mb-md-0 mb-2">
							<div class="avatar mr-1">
								<img src="<?php echo $imageSrc; ?>" alt="avtar img holder" height="90" width="90"
									style="border-radius: 50%; border: 2px solid rgba(255,255,255,0.5);">
							</div>
							<div>
								<h4 class="mb-0 text-white" style="font-weight: 600; text-shadow: 0 2px 4px rgba(0,0,0,0.2);">
									<?php echo $_SESSION['userDataLenstaxCrm']['user_full_name']; ?>
								</h4>
								<p class="card-text text-white" style="margin-bottom: 0; font-size: 0.85rem; opacity: 0.9;">
									Employee ID : <?php echo $_SESSION['userDataLenstaxCrm']['user_id']; ?><br>
									Contact No. : <?php echo $rowUserProfilePic['mobile']; ?>
								</p>
							</div>
						</div>
						<div class="col-md-8 col-12">
							<div style="background: rgba(255, 255, 255, 0.15); border-radius: 10px; padding: 15px; border: 1px solid rgba(255, 255, 255, 0.2);">
								<h5 class="text-white mb-1" style="font-weight: bold;">About</h5>
								<p class="text-white mb-0" style="font-size: 0.9rem; opacity: 0.95;">
									<?php echo !empty($rowUserProfilePic['description_user']) ? $rowUserProfilePic['description_user'] : 'No description available.'; ?>
								</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

			<!-- Welcome Modal -->
			<div id="welcomeModal" class="welcome-modal-overlay">
				<div class="welcome-modal-content">
					<button class="welcome-modal-close" onclick="closeWelcomeModal()">&times;</button>

					<div class="modal-profile-container">
						<!-- Column 1: Image -->
						<div class="modal-profile-pic">
							<?php
							if ($rowUserProfilePic['image_file'] == "") {
								?>
								<img src="app-assets/images/portrait/small/avatar-s-11.jpg" alt="Profile Picture">
								<?php
							} else {
								?>
								<img src="userImage/<?php echo $rowUserProfilePic['image_file']; ?>" alt="Profile Picture">
								<?php
							}
							?>
						</div>

						<!-- Combined Details and About Column -->
						<div style="flex: 1;">
							<div class="modal-profile-details">
								<h2 style="color: #fff;">Welcome,
									<?php echo $_SESSION['userDataLenstaxCrm']['user_full_name']; ?>!
								</h2>
								<p>
									<strong>Employee ID:</strong>
									<?php echo $_SESSION['userDataLenstaxCrm']['user_id']; ?><br>
									<strong>Contact No:</strong> <?php echo $rowUserProfilePic['mobile']; ?>
								</p>
							</div>
							<hr style="border-top: 1px solid rgba(255,255,255,0.2); margin: 25px 0;">
							<div class="modal-about-section">
								<h5>About</h5>
								<p style="font-size: 0.9rem; opacity: 0.9; margin: 0;">
									<?php echo $rowUserProfilePic['description_user']; ?>
								</p>
							</div>
						</div>
					</div>
				</div>
			</div>

	<div class="row align-items-stretch">
		<div class="col-lg-6 col-12 mb-2 d-flex flex-column">
			<div class="card h-100 d-flex flex-column mb-0">
				<div class="card-header" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
					<h4 class="card-title"><i class="fa-solid fa-chart-pie text-primary mr-1"></i> Overview</h4>
				</div>
				<div class="card-content flex-grow-1" style="overflow-y: auto; max-height: 520px;">
					<div class="icon-btn-grid">
						<button type="button" class="icon-btn btn-grad-common btn-grad-1" onclick="window.open('organizationFileFilter', '_blank');">
							<span class="badge badge-pill bg-success">
								<?php
								$orgCount1 = mysqli_num_rows(mysqli_query($conn, "select * from organization_master where status='1' and based_on_lead not in ('Upcoming New')"));
								echo $orgCount1;
								?>
							</span>
							<i class="fa-solid fa-building"></i>
							<span class="btn-text">Active Org</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-2" onclick="window.open('upcomingOrganizationFileFilter', '_blank');">
							<span class="badge badge-pill bg-danger">
								<?php
								$upcomimgOrgCount1 = mysqli_num_rows(mysqli_query($conn, "select * from organization_master where status='1' and based_on_lead in ('Upcoming New')"));
								echo $upcomimgOrgCount1;
								?>
							</span>
							<i class="fa-solid fa-building-circle-arrow-right"></i>
							<span class="btn-text">Upcoming Org</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-3">
							<span class="badge badge-pill bg-success">
								<?php
								$orgCount1 = mysqli_num_rows(mysqli_query($conn, "select distinct(customer_id) from organization_master where status='1'"));
								echo $orgCount1;
								?>
							</span>
							<i class="fa-solid fa-users"></i>
							<span class="btn-text">Active Customer</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-4" onclick="window.open('gstRegularFileFilter', '_blank');">
							<span class="badge badge-pill bg-info">
								<?php
								$countTotalGstFile = mysqli_num_rows(mysqli_query($conn, "SELECT ss.service_id FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1' AND sg.id IN('1') AND om.organization_gst != '' AND om.organization_gst != 'NA'"));
								echo intval($countTotalGstFile / 2);
								?>
							</span>
							<i class="fa-solid fa-file-invoice"></i>
							<span class="btn-text">Gst Regular File</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-5" onclick="window.open('gstCompositionFileFilter', '_blank');">
							<span class="badge badge-pill bg-info">
								<?php
								$countTotalGstFile = mysqli_num_rows(mysqli_query($conn, "SELECT ss.service_id FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1' AND sg.id IN('2')"));
								echo $countTotalGstFile ;
								?>
							</span>
							<i class="fa-solid fa-file-invoice-dollar"></i>
							<span class="btn-text">Gst Comp. File</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-6" onclick="window.open('companyFileFileter', '_blank');">
							<span class="badge badge-pill bg-light text-dark">
								<?php
								$countTotalCompanyFile = mysqli_num_rows(mysqli_query($conn, "SELECT ss.service_id FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1' AND sg.id IN('6')"));
								echo $countTotalCompanyFile;
								?>
							</span>
							<i class="fa-solid fa-file-signature"></i>
							<span class="btn-text">Company File</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-7" onclick="window.open('itFileFileter', '_blank');">
							<span class="badge badge-pill bg-secondary">
								<?php
								$countTotalItFile = mysqli_num_rows(mysqli_query($conn, "SELECT ss.service_id FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1' AND	sg.id IN('3')"));
								echo $countTotalItFile;
								?>
							</span>
							<i class="fa-solid fa-file-contract"></i>
							<span class="btn-text">IT File</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-8" onclick="window.open('otherFileFilter', '_blank');">
							<span class="badge badge-pill bg-dark">
								<?php
								$countTotalCompanyFile = mysqli_num_rows(mysqli_query($conn, "SELECT ss.service_id FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1' AND sg.id IN('4','5','7','8','9','10','11')"));
								echo $countTotalCompanyFile;
								?>
							</span>
							<i class="fa-solid fa-folder-open"></i>
							<span class="btn-text">Others File</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-9">
							<span class="badge badge-pill bg-primary">
								<?php
								$countTotalAsignedService = mysqli_num_rows(mysqli_query($conn, "select * from service_subscribe_log"));
								echo $countTotalAsignedService;
								?>
							</span>
							<i class="fa-solid fa-cubes"></i>
							<span class="btn-text">Total Service</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-10">
							<span class="badge badge-pill bg-warning text-dark">
								<?php
								$countPendingAsignedService = mysqli_num_rows(mysqli_query($conn, "select * from service_subscribe_log where status not in ('6')"));
								echo $countPendingAsignedService;
								?>
							</span>
							<i class="fa-solid fa-clock-rotate-left"></i>
							<span class="btn-text">Pending Srv</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-11">
							<span class="badge badge-pill bg-success">
								<?php
								$countDoneAsignedService = mysqli_num_rows(mysqli_query($conn, "select * from service_subscribe_log where status='6'"));
								echo $countDoneAsignedService;
								?>
							</span>
							<i class="fa-solid fa-check-double"></i>
							<span class="btn-text">Done Srv</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-12">
							<span class="badge badge-pill bg-warning text-dark">
								<?php
								$selectMonthlyTarget = mysqli_query($conn, "select * from set_monthly_target where target_year='" . date('Y') . "' and target_month='" . date('m') . "' and user_id in (select user_id from user_table where status='ACTIVE')");
								$totalTargetByAdmin = 0;
								while ($rowMonthlyTarget = mysqli_fetch_array($selectMonthlyTarget)) {
									$totalTargetByAdmin = $totalTargetByAdmin + $rowMonthlyTarget['target_amount_by_admin_org'] + $rowMonthlyTarget['target_amount_by_admin_upcoming_org'] + $rowMonthlyTarget['target_amount_by_admin_agent'];
								}
								echo number_format($totalTargetByAdmin, 2, ".", "");
								?>
							</span>
							<i class="fa-solid fa-bullseye"></i>
							<span class="btn-text">Total Target</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-13">
							<span class="badge badge-pill bg-success">
								<?php
								$totalAchivementAmountUser = 0;
								$selectUser = mysqli_query($conn, "select * from user_table where status='ACTIVE' and user_id not in ('1000001') order by user_id asc");
								while ($rowUser = mysqli_fetch_array($selectUser)) {
									$closingHandAmount = 0.00;
									$selectWallet = mysqli_query($conn, "select * from wallet_details WHERE user_id='" . $rowUser['user_id'] . "' and transaction_type='Make Payment' and collection_date between '" . $firstDate . "' and '" . $lastDate . "' order by id asc");
									while ($rowWallet = mysqli_fetch_assoc($selectWallet)) {
										if ($rowWallet['status'] == "0") {
											$totalClosingHandAmount = $totalClosingHandAmount + $rowWallet['collection_amount'];
											$closingHandAmount = $closingHandAmount + $rowWallet['collection_amount'];
										}
									}

									$selectMonthlyTarget = mysqli_query($conn, "select * from set_monthly_target where user_id='" . $rowUser['user_id'] . "' and target_year='" . date("Y") . "' and target_month='" . date("m") . "'");
									$rowMonthlyTarget = mysqli_fetch_array($selectMonthlyTarget);
									$totalTargetByAdmin = $totalTargetByAdmin + $rowMonthlyTarget['target_amount_by_admin_org'];

									$achivementAmountUser = "0.00";
									$selectInvoiceDetails = mysqli_query($conn, "select * from invoice_payment_details where received_by='" . $rowUser['user_id'] . "' and payment_date like '" . date("Y-m") . "-%'");
									while ($rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails)) {
										$selectOrganization = mysqli_query($conn, "select * from organization_master where organization_id='" . $rowInvoiceDetails['organization_id'] . "' and create_on<'" . date("Y-m") . "-06'");
										if (mysqli_num_rows($selectOrganization) > 0) {
											$achivementAmountUser = $achivementAmountUser + $rowInvoiceDetails['total_professional_fees'];
										}
									}

									$selectInvoiceDetailsUpcoming = mysqli_query($conn, "select * from invoice_payment_details where received_by='" . $rowUser['user_id'] . "' and payment_date like '" . date("Y-m") . "-%'");
									while ($rowInvoiceDetailsUpcoming = mysqli_fetch_array($selectInvoiceDetailsUpcoming)) {
										$selectOrganizationUpcoming = mysqli_query($conn, "select * from organization_master where organization_id='" . $rowInvoiceDetailsUpcoming['organization_id'] . "' and create_on>'" . date("Y-m") . "-05'");
										if (mysqli_num_rows($selectOrganizationUpcoming) > 0) {
											$achivementAmountUser = $achivementAmountUser + $rowInvoiceDetailsUpcoming['total_professional_fees'];
										}
									}

									$selectAgentData = mysqli_query($conn, "select * from agent_data_table where user_id='" . $rowUser['user_id'] . "' and invoice_date like '" . date("Y-m") . "-%'");
									if (mysqli_num_rows($selectAgentData) > 0) {
										while ($rowAgentData = mysqli_fetch_array($selectAgentData)) {
											$achivementAmountUser = $achivementAmountUser + $rowAgentData['income_amount'];
										}
									}
									$totalAchivementAmountUser = $totalAchivementAmountUser + $achivementAmountUser;
								}
								echo number_format($totalAchivementAmountUser, 2, ".", "");
								?>
							</span>
							<i class="fa-solid fa-hand-holding-dollar"></i>
							<span class="btn-text">Total Received</span>
						</button>
					</div>
				</div>
			</div>
		</div>
		<div class="col-lg-6 col-12 mb-2 d-flex flex-column">
			<div class="card chat-application rounded-3 border-0 h-100 d-flex flex-column mb-0">
				<div class="card-header text-white notices-head">
					<h5 class="mb-0">Notifications</h5>
				</div>
				<div class="card-body p-0 flex-grow-1" style="overflow-y: auto; max-height: 520px;">
					<div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
						<div class="carousel-inner inner-item">
							<?php
							$selectNotification = mysqli_query($conn, "SELECT * FROM push_notification_details WHERE status='1' ORDER BY notification_id DESC LIMIT 0,10");
							$isFirst = true;
							while ($rowNotification = mysqli_fetch_array($selectNotification)) {
								$limitDate = "";
								$limitDate = date('Y-m-d', strtotime("+8 days", strtotime($rowNotification['notification_date_time'])));
								?>
								<div class="carousel-item <?php echo $isFirst ? 'active' : ''; ?>">
									<div class="card mx-3 border-0 shadow-sm">
										<?php
										if ($rowNotification['notification_image_name'] == 'No Image') {
											?>
											<img src="notificationFile/default.png" class="card-img-top"
												style="height: 285px; object-fit: fill; background-color: white;"
												alt="Notification Image">
											<?php
										} else {
											?>
											<img src="notificationFile/<?php echo $rowNotification['notification_image_name']; ?>"
												class="card-img-top"
												style="height: 330px; object-fit: fill; background-color: white;"
												alt="Notification Image">
											<?php
										}
										?>
										<div class="card-body px-3 py-0">
											<?php
											if (date("Y-m-d") < $limitDate) {
												?>
												<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1 blinking-badge">
													New</div>
												<?php
											}
											?>
											<h5 class="card-title">
												<?php echo htmlspecialchars($rowNotification['notification_title']); ?>
											</h5>
											<p class="card-text text-muted" style="font-size: 14px;">
												<?php echo htmlspecialchars($rowNotification['notification_description']); ?>
											</p>
											<p class="card-text">
												<small class="text-muted">Published on:
													<?php echo date('d M Y', strtotime($rowNotification['notification_date_time'])); ?></small>
											</p>
										</div>
									</div>
								</div>

								<?php
								$isFirst = false;
							}
							?>
						</div>
						<!-- Controls -->
						<button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade"
							data-bs-slide="prev">
							<span class="carousel-control-prev-icon" aria-hidden="true"></span>
							<span class="visually-hidden"></span>
						</button>
						<button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade"
							data-bs-slide="next">
							<span class="carousel-control-next-icon" aria-hidden="true"></span>
							<span class="visually-hidden"></span>
						</button>
					</div>
				</div>
				<div class="card-footer bg-light text-center footer-card mt-auto" style="z-index: revert;">
					<a href="addNotification" class="btn btn-success btn-sm me-2"><i class="feather icon-plus"></i> Add
						New</a>
					<a href="listNotification" class="btn btn-primary btn-sm"><i class="feather icon-navigation"></i>
						Read More</a>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Card and Notification -->
<div class="card">

</div>

<!-- Carousel -->
<section id="component-swiper-centered-slides">
	<div class="card bg-transparent shadow-none">
		<div class="card-content">
			<div class="card-body">
				<div class="swiper-centered-slides swiper-container p-1">
					<div class="swiper-wrapper">
						<!-- <div class="swiper-slide rounded swiper-shadow">
							<a href="unfinishServiceProfilesOrganization">
								<i class="feather icon-activity font-large-1"></i>
								<div class="swiper-text pt-md-1 pt-sm-50">Unfinished Service Profiles Organization</div>
							</a>
						</div> -->
						<div class="swiper-slide rounded swiper-shadow">
							<a href="myOrganization">
								<i class="feather icon-activity font-large-1"></i>
								<div class="swiper-text pt-md-1 pt-sm-50">My Organization</div>
							</a>
						</div>
						<div class="swiper-slide rounded swiper-shadow">
							<a href="cashTransaction">
								<i class="feather icon-repeat font-large-1"></i>
								<div class="swiper-text pt-md-1 pt-sm-50">Cash Transaction</div>
							</a>
						</div>
						<div class="swiper-slide rounded swiper-shadow">
							<a href="adminApprovalReceive">
								<i class="feather icon-log-in font-large-1"></i>
								<div class="swiper-text pt-md-1 pt-sm-50">Approve Received</div>
							</a>
						</div>
						<div class="swiper-slide rounded swiper-shadow">
							<a href="adminApprovalPayment">
								<i class="feather icon-log-out font-large-1"></i>
								<div class="swiper-text pt-md-1 pt-sm-50">Approve Payment</div>
							</a>
						</div>
						<div class="swiper-slide rounded swiper-shadow">
							<a href="closingBalanceReset">
								<i class="feather icon-clipboard font-large-1"></i>
								<div class="swiper-text pt-md-1 pt-sm-50">Balance Sheet</div>
							</a>
						</div>
					</div>
					<!-- Add Arrows -->
					<div class="swiper-button-next"></div>
					<div class="swiper-button-prev"></div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Carousel -->
<!-- <section id="headers">
	<div class="row" id="table-contexual">
		<div class="col-12">
			<div class="card border-danger admin-section-card" id="card-service-due-date" style="display:none;">
				<div class="card-header" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
					<h4 class="card-title"><i class="fa-solid fa-clock text-danger mr-1"></i> Service Due Date</h4>
				</div>
				<div class="card-content">
					<div class="card-body">
						<button class="btn btn-danger mb-2" data-toggle="modal" data-target="#openModalHotListEntry"><i class="feather icon-plus"></i>&nbsp; Add new instruction</button>
						<div class="modal fade text-left" id="openModalHotListEntry" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
							<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
								<div class="modal-content">
									<div class="modal-header">
										<h4 class="modal-title" id="myModalLabel17">Edit State</h4>
										<button type="button" class="close" data-dismiss="modal" aria-label="Close">
											<span aria-hidden="true">&times;</span>
										</button>
									</div>
									<div class="modal-body">
										<div class="row">
											<div class="col-12">
												<div class="form-group">
													<label for="first-name-icon">Select Employee</label>
													<div class="position-relative has-icon-left">
														<select id="selectEmployee" name="selectEmployee" class="select2 form-control" onchange="getDashboardOrganization();">
															<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Employee</option>								
														<?php
														$selectUserDetails = mysqli_query($conn, "select * from user_table where status='ACTIVE' and user_id not in ('" . $_SESSION['userDataLenstaxCrm']['user_id'] . "')");
														while ($rowUserDetails = mysqli_fetch_array($selectUserDetails)) {
															?>
															<option value="<?php echo $rowUserDetails['user_id']; ?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowUserDetails['first_name'] . " " . $rowUserDetails['last_name']; ?></option>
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
											<div class="col-12">
												<div class="form-group">
													<label for="email-id-icon">Select Organization</label>
													<div class="position-relative has-icon-left">
														<select id="selectOrganization" name="selectOrganization" class="select2 form-control">
															<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Organization</option>	

														</select>
														<div class="form-control-position">
															<i class="feather icon-mail"></i>
														</div>
													</div>
												</div>
											</div>
											<div class="col-12">
												<div class="form-group">
													<label for="contact-info-icon">Last Date</label>
													<div class="position-relative has-icon-left">
														<input type="date" id="hotLinkDate" class="form-control" name="hotLinkDate" placeholder="Last Date">
														<div class="form-control-position">
															<i class="feather icon-calendar"></i>
														</div>
													</div>
												</div>
											</div>
											<div class="col-12">
												<div class="form-group">
													<label for="password-icon">Instruction</label>
													<div class="position-relative has-icon-left">
														<textarea id="instructionDetails" class="form-control" name="contact-icon" placeholder="Instruction"></textarea>
														<div class="form-control-position">
															<i class="feather icon-edit editIcon"></i>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="modal-footer">
										<button type="button" onclick="submitHotLinkDetails();" id="submitHotLinkDetailsButton" class="btn btn-primary mr-1 mb-1">Submit</button>
										<button style="display:none;" id="loadingSubmitHotLinkDetailsButton" class="btn btn-danger mb-1" type="button" disabled>
											<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
											Loading...
										</button>
									</div>
								</div>
							</div>
						</div>
						<div class="table-responsive"> 
							<table class="table zero-configuration" id="customer_table">
								<thead>
									<tr>
										<th>#</th>
										<th>Employee Name</th>
										<th>Organization</th>
										<th>Perticuler</th>
										<th>Dead Line</th>
										<th>Days Count</th>
										<th>Assign By</th>
										<th></th>
									</tr>
								</thead>
								<tbody> 
								<?php
								$counterHotLinks = 1;
								$selectHotLinks = mysqli_query($conn, "select * from organization_hot_link_details where status='1' order by id desc");
								while ($rowHotLinks = mysqli_fetch_array($selectHotLinks)) {
									$selectUserAssignTo = mysqli_query($conn, "select * from user_table where user_id='" . $rowHotLinks['assign_to'] . "'");
									$rowUserAssignTo = mysqli_fetch_array($selectUserAssignTo);
									$selectUserAssignBy = mysqli_query($conn, "select * from user_table where user_id='" . $rowHotLinks['assign_by'] . "'");
									$rowUserAssignBy = mysqli_fetch_array($selectUserAssignBy);
									$selectOrganization = mysqli_query($conn, "select * from organization_master where organization_id='" . $rowHotLinks['organization_id'] . "'");
									$rowOrganization = mysqli_fetch_array($selectOrganization);
									?>
									<tr>
										<td><?php echo $counterHotLinks; ?></td>
										<td><?php echo $rowUserAssignTo['first_name'] . " " . $rowUserAssignTo['middle_name'] . " " . $rowUserAssignTo['last_name']; ?></td>
										<td><?php echo $rowOrganization['organization_name']; ?></td>
										<td><?php echo $rowHotLinks['instruction_details']; ?></td>
										<td><?php echo $rowHotLinks['dead_line_date']; ?></td>
										<td>
										<?php
										$difference = 0;
										$diff = 0;
										$date1 = date("Y-m-d");
										$date2 = $rowHotLinks['dead_line_date'];
										if (date("Y-m-d") < $rowHotLinks['dead_line_date']) {
											$difference = strtotime($date2) - strtotime($date1);
											$diff = abs($difference / (60 * 60) / 24);
											?>
											<div class="badge badge-pill badge-glow badge-success mr-1 mb-1"><?php echo $diff; ?> Days Remain</div>
										<?php
										} else if (date("Y-m-d") == $rowHotLinks['dead_line_date']) {
											?>
											<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">0 Days Remain</div>
										<?php
										} else if (date("Y-m-d") > $rowHotLinks['dead_line_date']) {
											$difference = strtotime($date1) - strtotime($date2);
											$diff = abs($difference / (60 * 60) / 24);
											?>
											<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1"><?php echo $diff; ?> Days Past</div>
										<?php
										}
										?>
										</td>
										<td><?php echo $rowUserAssignBy['first_name'] . " " . $rowUserAssignBy['middle_name'] . " " . $rowUserAssignBy['last_name']; ?></td>
										<td><a href="#" onclick="deleteHotListDetails(<?php echo $rowHotLinks['id']; ?>);"><i class="users-delete-icon feather icon-trash-2"></i></a></td>
									</tr>
								<?php
								$counterHotLinks++;
								}
								?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section> -->
<!-- <section id="headers">
	<div class="row" id="table-contexual">
		<div class="col-12">
			<div class="card border-danger admin-section-card" id="card-service-due-date" style="display:none;">
				<div class="card-header" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
					<h4 class="card-title"><i class="fa-solid fa-clock text-danger mr-1"></i> Service Due Date</h4>
				</div>
				<div class="card-content">
					<div class="card-body card-dashboard">
						<div class="table-responsive"> 
							<table class="table zero-configuration" id="customer_table">
								<thead>
									<tr class="table-primary">
										<th rowspan="2">Requisition Id</th>
										<th rowspan="2">DM Name</th>
										<th rowspan="2">Partner Name</th>
										<th rowspan="2">Lead Source</th>
										<th colspan="7">Customer Details</th>
										<th rowspan="2">Particulers</th>
										<th rowspan="2">Request Date</th>
										<th rowspan="2">Status</th>
										<th rowspan="2">Action</th> 
									</tr>
									<tr class="table-primary">
										<th>Customer Name</th>
										<th>Customer Mother Name</th>
										<th>Customer Contact No</th>
										<th>Customer Email Id</th>
										<th>Customer Occupation</th>
										<th>Business Type</th>
										<th>Salary</th>
									</tr>
								</thead>
								<tbody>
								<?php
								$selectPartnerRequest = mysqli_query($conn, "select * from partner_requisition_notification_details");
								while ($rowPartnerRequest = mysqli_fetch_array($selectPartnerRequest)) {
									?>
									<tr>
										<td><?php echo $rowPartnerRequest['requisition_id']; ?></td>
										<?php
										$selectAgent = mysqli_query($conn, "select * from agent_details where agent_id='" . $rowPartnerRequest['agent_id'] . "'");
										$rowAgent = mysqli_fetch_array($selectAgent);

										$selectPartner = mysqli_query($conn, "select * from partnercrm_user_table where user_id='" . $rowPartnerRequest['added_by'] . "'");
										$rowPartner = mysqli_fetch_array($selectPartner);
										$partnerFullName = $rowPartner["name_prefix"] . " " . $rowPartner["first_name"] . " " . $rowPartner["middle_name"] . " " . $rowPartner["last_name"];

										$selectUser = mysqli_query($conn, "select * from user_table where user_id='" . $rowPartnerRequest['dm_id'] . "'");
										$rowUser = mysqli_fetch_array($selectUser);

										$fullName = $rowUser["name_prefix"] . " " . $rowUser["first_name"] . " " . $rowUser["middle_name"] . " " . $rowUser["last_name"];
										?>
										<td><?php echo $fullName; ?></td>
										<td>
										<?php
										if ($rowPartnerRequest['agent_id'] == NULL) {
											echo $partnerFullName;
										} else {
											echo $rowAgent['full_name'];
										}
										?>																	
										</td>
										<td><?php echo $rowPartnerRequest['lead_source']; ?></td>
										<td><?php echo $rowPartnerRequest['customer_name']; ?></td>
										<td>
										<?php
										if ($rowPartnerRequest['customer_mother_name'] != NULL) {
											echo $rowPartnerRequest['customer_mother_name'];
										} else {
											echo "NA";
										}
										?>
										</td>
										<td><?php echo $rowPartnerRequest['customer_contact_no']; ?></td>
										<td><?php echo $rowPartnerRequest['customer_email']; ?></td>
										<td>
										<?php
										if ($rowPartnerRequest['occupation'] == 1) {
											echo "Business";
										} else if ($rowPartnerRequest['occupation'] == NULL) {
											echo "NA";
										} else {
											echo "Job";
										}
										?>		
										</td>
										<td>
										<?php
										if ($rowPartnerRequest['business_type'] != NULL) {
											echo $rowPartnerRequest['business_type'];
										} else {
											echo "NA";
										}
										?>
										</td>
										<td>
										<?php
										if ($rowPartnerRequest['salary'] != NULL) {
											echo $rowPartnerRequest['salary'];
										} else {
											echo "NA";
										}
										?>
										</td>
										<td><?php echo $rowPartnerRequest['remarks']; ?></td>
										<td><?php echo $rowPartnerRequest['added_date_time']; ?></td> 
										<td>
											<?php
											if ($rowPartnerRequest['status'] == 0) {
												echo "Pending";
											} else if ($rowPartnerRequest['status'] == 1) {
												echo "Accepted";
											} else {
												echo "Declined";
											}
											?>
										</td>
										<?php
										if ($rowPartnerRequest['status'] == 0) {
											?>
											<td>
												<div class="btn-group">
													<div class="dropdown"> 
														<button class="btn bg-gradient-primary dropdown-toggle mr-1 mb-1 waves-effect waves-light" type="button" id="dropdownMenuButton101" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
															Action 
														</button>
														<div class="dropdown-menu" aria-labelledby="dropdownMenuButton101" x-placement="bottom-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
															<a class="dropdown-item" href="#" onclick="acceptRequest('<?php echo $function->dataEncryption($rowPartnerRequest['id']); ?>');">Accept</a>
															<a class="dropdown-item" href="#" onClick="declinedRequest('<?php echo $function->dataEncryption($rowPartnerRequest['id']); ?>');">Declined</a>
														</div>
													</div>
												</div>
											</td>
										<?php
										} else {
											?>
											<td></td>
										<?php
										}
										?>
									</tr>
								<?php
								}
								?> 
								</tbody> 
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section> -->
<!-- Attendance -->

<!-- Unfinished Service Profiles Organization -->
<div class="card">
	<div class="card-header" style="padding-bottom: 1.5rem;">
		<h4 class="mb-0">নিচের এই সমস্ত ক্লাইন্ট দের এই সার্ভিসগুলো করা হয়নি বা বাকি আছে</h4>
		<a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"
				style="font-family: FontAwesome, Bangla962, sans-serif;"></i></a>
		<div class="heading-elements">
			<ul class="list-inline mb-0">
				<li><a data-action="collapse" class=""><i class="feather icon-chevron-down"
							style="font-family: feather, Bangla962, sans-serif;"></i></a></li>
			</ul>
		</div>
	</div>
	<div class="card-content collapse show" style="">
		<div class="card-body">
			<section id="dashboard-unfinished-services">
				<?php
				// Fetch MSME Pending Organizations
				$msmeQuery = "SELECT * FROM organization_master WHERE status='1' and based_on_lead not in ('Upcoming New') AND organization_id NOT IN (SELECT organization_id FROM order_product_details WHERE product_id='53')";
				$msmeResult = mysqli_query($conn, $msmeQuery);
				$msmeCount = mysqli_num_rows($msmeResult);

				// Fetch Trade License Pending Organizations
				$tradeLicenseQuery = "SELECT * FROM organization_master WHERE status='1' and based_on_lead not in ('Upcoming New') AND organization_id NOT IN (SELECT organization_id FROM order_product_details WHERE product_id='73')";
				$tradeLicenseResult = mysqli_query($conn, $tradeLicenseQuery);
				$tradeLicenseCount = mysqli_num_rows($tradeLicenseResult);

				// Fetch P-TAX Pending Organizations
				$ptaxQuery = "SELECT * FROM organization_master WHERE status='1' and based_on_lead not in ('Upcoming New') AND organization_ptax=''";
				$ptaxResult = mysqli_query($conn, $ptaxQuery);
				$ptaxCount = mysqli_num_rows($ptaxResult);

				// Fetch IT File Pending Organizations
				$year2 = intval(date('Y'));
				if (intval(date('m')) <= 7) {
					$year2 = $year2 - 1; // Current year filing not due yet until after July
				}
				$itFilePendingOrgs = [];
				$itFileQuery = "SELECT DISTINCT om.organization_id, om.organization_name, om.dedicated_manager FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1' AND om.based_on_lead NOT IN ('Upcoming New') AND sg.id IN('3')";
				$itFileResult = mysqli_query($conn, $itFileQuery);
				
				while($row = mysqli_fetch_array($itFileResult)) {
					$itPendingCount = "N/A";
					$selectItLastDate = mysqli_query($conn, "select for_period from service_subscribe_log where organization_id='" . $row['organization_id'] . "' and service_id IN ('14','15','16','17','18','19','20') ORDER BY log_id DESC LIMIT 1");
					if($rowItLastDate = mysqli_fetch_array($selectItLastDate)) {
						if($rowItLastDate['for_period'] != null ) {
							$periodVal = $rowItLastDate['for_period'];
							
							$foundYear = date('Y');
							if (preg_match_all('/\b(20\d{2})\b/', $periodVal, $matches)) {
								$foundYear = end($matches[1]);
							}

							$year1 = intval($foundYear);
							$itPendingCount = $year2 - $year1;
							if($itPendingCount < 0) $itPendingCount = 0;
						}
					}
					
					if($itPendingCount === "N/A" || $itPendingCount > 0) {
						$itFilePendingOrgs[] = $row;
					}
				}
				$itFileCount = count($itFilePendingOrgs);
				?>
				<div class="row">
					<div class="col-12">
						<div class="table-responsive">
							<table class="table table-bordered text-center mb-0">
								<thead>
									<tr class="table-primary">
										<th>Sl No</th>
										<th>Service Name</th>
										<th>Count</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>1</td>
										<td><span class="font-weight-bold">MSME Registration Pending</span></td>
										<td><h4 class="mb-0"><span class="badge badge-pill badge-light-danger"><?php echo $msmeCount; ?></span></h4></td>
										<td>
											<button type="button" class="btn btn-sm btn-info" onclick="$('.dash-detail-card').not('#dashDetailedOrgList').hide(); $('#dashDetailedOrgList').toggle();">
												<i class="feather icon-eye"></i> View
											</button>
										</td>
									</tr>
									<tr>
										<td>2</td>
										<td><span class="font-weight-bold">TRADE LICENSE Pending</span></td>
										<td><h4 class="mb-0"><span class="badge badge-pill badge-light-danger"><?php echo $tradeLicenseCount; ?></span></h4></td>
										<td>
											<button type="button" class="btn btn-sm btn-info" onclick="$('.dash-detail-card').not('#dashDetailedOrgListTrade').hide(); $('#dashDetailedOrgListTrade').toggle();">
												<i class="feather icon-eye"></i> View
											</button>
										</td>
									</tr>
									<tr>
										<td>3</td>
										<td><span class="font-weight-bold">P-TAX Pending</span></td>
										<td><h4 class="mb-0"><span class="badge badge-pill badge-light-danger"><?php echo $ptaxCount; ?></span></h4></td>
										<td>
											<button type="button" class="btn btn-sm btn-info" onclick="$('.dash-detail-card').not('#dashDetailedOrgListPtax').hide(); $('#dashDetailedOrgListPtax').toggle();">
												<i class="feather icon-eye"></i> View
											</button>
										</td>
									</tr>
									<tr>
										<td>4</td>
										<td><span class="font-weight-bold">IT file Pending</span></td>
										<td><h4 class="mb-0"><span class="badge badge-pill badge-light-danger"><?php echo $itFileCount; ?></span></h4></td>
										<td>
											<button type="button" class="btn btn-sm btn-info" onclick="$('.dash-detail-card').not('#dashDetailedOrgListItFile').hide(); $('#dashDetailedOrgListItFile').toggle();">
												<i class="feather icon-eye"></i> View
											</button>
										</td>
									</tr>
									
								</tbody>
							</table>
						</div>

						<!-- Detailed List Card for MSME -->
						<div class="card mt-2 dash-detail-card border shadow-sm" id="dashDetailedOrgList" style="display:none;">
							<div class="card-header bg-light pb-1 pt-1">
								<h4 class="card-title" style="font-size:15px;">MSME Registration - Organizations List</h4>
							</div>
							<div class="card-content">
								<div class="table-responsive">
									<table class="table zero-configuration table-sm mb-0">
										<thead>
											<tr class="table-secondary">
												<th>Org ID</th>
												<th>Organization Name</th>
												<th>Dedicated Manager</th>
												<th>Action</th>
											</tr>
										</thead>
										<tbody>
											<?php if($msmeCount > 0) { mysqli_data_seek($msmeResult, 0); while($row = mysqli_fetch_array($msmeResult)) {
												$selectUserName = mysqli_query($conn, "select last_name,first_name,middle_name from user_table where user_id='" . $row['dedicated_manager'] . "'"); $rowUserName = mysqli_fetch_array($selectUserName); $userName = $rowUserName['first_name'] . " " . $rowUserName['middle_name'] . " " . $rowUserName['last_name']; ?>
												<tr><td><?php echo $row['organization_id']; ?></td><td><?php echo $row['organization_name']; ?></td><td><?php echo $userName; ?></td><td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($row['organization_id']); ?>" target="_blank" class="btn btn-sm btn-info"><i class="feather icon-eye"></i> View</a></td></tr>
											<?php } } else { echo "<tr><td colspan='4' class='text-center'>No Data Found</td></tr>"; } ?>
										</tbody>
									</table>
								</div>
							</div>
						</div>

						<!-- Detailed List Card for Trade License -->
						<div class="card mt-2 dash-detail-card border shadow-sm" id="dashDetailedOrgListTrade" style="display:none;">
							<div class="card-header bg-light pb-1 pt-1">
								<h4 class="card-title" style="font-size:15px;">TRADE LICENSE - Organizations List</h4>
							</div>
							<div class="card-content">
								<div class="table-responsive">
									<table class="table zero-configuration table-sm mb-0">
										<thead>
											<tr class="table-secondary">
												<th>Org ID</th>
												<th>Organization Name</th>
												<th>Dedicated Manager</th>
												<th>Action</th>
											</tr>
										</thead>
										<tbody>
											<?php if($tradeLicenseCount > 0) { mysqli_data_seek($tradeLicenseResult, 0); while($row = mysqli_fetch_array($tradeLicenseResult)) {
												$selectUserName = mysqli_query($conn, "select last_name,first_name,middle_name from user_table where user_id='" . $row['dedicated_manager'] . "'"); $rowUserName = mysqli_fetch_array($selectUserName); $userName = $rowUserName['first_name'] . " " . $rowUserName['middle_name'] . " " . $rowUserName['last_name']; ?>
												<tr><td><?php echo $row['organization_id']; ?></td><td><?php echo $row['organization_name']; ?></td><td><?php echo $userName; ?></td><td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($row['organization_id']); ?>" target="_blank" class="btn btn-sm btn-info"><i class="feather icon-eye"></i> View</a></td></tr>
											<?php } } else { echo "<tr><td colspan='4' class='text-center'>No Data Found</td></tr>"; } ?>
										</tbody>
									</table>
								</div>
							</div>
						</div>

						<!-- Detailed List Card for P-TAX -->
						<div class="card mt-2 dash-detail-card border shadow-sm" id="dashDetailedOrgListPtax" style="display:none;">
							<div class="card-header bg-light pb-1 pt-1">
								<h4 class="card-title" style="font-size:15px;">P-TAX - Organizations List</h4>
							</div>
							<div class="card-content">
								<div class="table-responsive">
									<table class="table zero-configuration table-sm mb-0">
										<thead>
											<tr class="table-secondary">
												<th>Org ID</th>
												<th>Organization Name</th>
												<th>Dedicated Manager</th>
												<th>Action</th>
											</tr>
										</thead>
										<tbody>
											<?php if($ptaxCount > 0) { mysqli_data_seek($ptaxResult, 0); while($row = mysqli_fetch_array($ptaxResult)) {
												$selectUserName = mysqli_query($conn, "select last_name,first_name,middle_name from user_table where user_id='" . $row['dedicated_manager'] . "'"); $rowUserName = mysqli_fetch_array($selectUserName); $userName = $rowUserName['first_name'] . " " . $rowUserName['middle_name'] . " " . $rowUserName['last_name']; ?>
												<tr><td><?php echo $row['organization_id']; ?></td><td><?php echo $row['organization_name']; ?></td><td><?php echo $userName; ?></td><td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($row['organization_id']); ?>" target="_blank" class="btn btn-sm btn-info"><i class="feather icon-eye"></i> View</a></td></tr>
											<?php } } else { echo "<tr><td colspan='4' class='text-center'>No Data Found</td></tr>"; } ?>
										</tbody>
									</table>
								</div>
							</div>
						</div>

						<!-- Detailed List Card for IT File Pending -->
						<div class="card mt-2 dash-detail-card border shadow-sm" id="dashDetailedOrgListItFile" style="display:none;">
							<div class="card-header bg-light pb-1 pt-1">
								<h4 class="card-title" style="font-size:15px;">IT file Pending - Organizations List</h4>
							</div>
							<div class="card-content">
								<div class="table-responsive">
									<table class="table zero-configuration table-sm mb-0">
										<thead>
											<tr class="table-secondary">
												<th>Org ID</th>
												<th>Organization Name</th>
												<th>Dedicated Manager</th>
												<th>Action</th>
											</tr>
										</thead>
										<tbody>
											<?php if($itFileCount > 0) { foreach($itFilePendingOrgs as $row) {
												$selectUserName = mysqli_query($conn, "select last_name,first_name,middle_name from user_table where user_id='" . $row['dedicated_manager'] . "'"); $rowUserName = mysqli_fetch_array($selectUserName); $userName = $rowUserName['first_name'] . " " . $rowUserName['middle_name'] . " " . $rowUserName['last_name']; ?>
												<tr><td><?php echo $row['organization_id']; ?></td><td><?php echo $row['organization_name']; ?></td><td><?php echo $userName; ?></td><td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($row['organization_id']); ?>" target="_blank" class="btn btn-sm btn-info"><i class="feather icon-eye"></i> View</a></td></tr>
											<?php } } else { echo "<tr><td colspan='4' class='text-center'>No Data Found</td></tr>"; } ?>
										</tbody>
									</table>
								</div>
							</div>
						</div>

					</div>
				</div>
			</section>
		</div>
	</div>
</div>
<!-- Unfinished Service Profiles Organization -->

<div class="card">
	<div class="card-header" style="padding-bottom: 1.5rem;">
		<h4 class="mb-0">Attendence Count Till this Week</h4>
		<a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"
				style="font-family: FontAwesome, Bangla962, sans-serif;"></i></a>
		<div class="heading-elements">
			<ul class="list-inline mb-0">
				<li><a data-action="collapse" class=""><i class="feather icon-chevron-down"
							style="font-family: feather, Bangla962, sans-serif;"></i></a></li>
			</ul>
		</div>
	</div>
	<div class="card-content collapse" style="">
		<div class="card-body">
			<section id="dashboard-ecommerce">
				<div class="row">
					<div class="col-12">
						<div class="card">
							<div class="card-content">
								<div class="table-responsive mt-1">
									<table class="table table-bordered mb-0">
										<thead>
											<tr
												style="background-color: #343a40; color: white; text-transform: uppercase; letter-spacing: 1px;">
												<th>Employee Name</th>
												<th>Leave Count</th>
											</tr>
										</thead>
										<tbody>
											<?php
											// --- MONTHLY LEAVE CALCULATION (TILL DATE) ---
											$today = new DateTime();
											$startOfMonthDate = (clone $today)->modify('first day of this month');
											$endOfPeriodDate = $today; // Till date
											$startOfPeriodYmd = $startOfMonthDate->format('Y-m-d');
											$endOfPeriodYmd = $endOfPeriodDate->format('Y-m-d');

											$prevMonthDate = (clone $today)->modify('first day of last month');
											$prevMonthNum = $prevMonthDate->format('m');
											$prevYear = $prevMonthDate->format('Y');


											$selectUser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' and user_id not in ('1000001','1000029')");

											while ($rowUser = mysqli_fetch_array($selectUser)) {
												$userId = $rowUser['user_id'];
												$userName = $rowUser['first_name'] . " " . $rowUser['last_name'];
												// --- Calculate Working Days in the Current Period (1st to Today) ---
												$totalWorkingDays_period = 0;
												$holidayQuery = mysqli_query($conn, "SELECT DISTINCT DATE(holiday_date) AS h_date FROM master_holiday_list WHERE DATE(holiday_date) BETWEEN '" . $startOfPeriodYmd . "' AND '" . $endOfPeriodYmd . "'");
												$holidays = [];
												while ($h_row = mysqli_fetch_assoc($holidayQuery)) {
													$holidays[] = $h_row['h_date'];
												}

												$period = new DatePeriod($startOfMonthDate, new DateInterval('P1D'), (clone $endOfPeriodDate)->modify('+1 day'));
												foreach ($period as $date) {
													if ((int) $date->format('w') === 0)
														continue; // Skip Sundays
													if (in_array($date->format('Y-m-d'), $holidays))
														continue; // Skip holidays
													$totalWorkingDays_period++;
												}

												// --- Fetch Attendance and Work Completion for the Period ---
												$selectPunchDetails_period = mysqli_query($conn, "SELECT fetched_date FROM master_attendance_punch_details WHERE employee_id = '" . $userId . "' AND STR_TO_DATE(fetched_date, '%d/%m/%Y') BETWEEN '" . $startOfPeriodYmd . "' AND '" . $endOfPeriodYmd . "' AND ((TIME(in_time) < '11:00:00' AND TIME(work_time) >= '08:00:00') OR (TIME(in_time) >= '11:00:00' AND TIME(in_time) <= '12:00:00' AND TIME(work_time) >= '09:00:00') OR (TIME(in_time) >= '13:30:00' AND TIME(in_time) <= '15:00:00' AND TIME(work_time) >= '08:00:00'))");
												$totalPresentDays_period = mysqli_num_rows($selectPunchDetails_period);

												$selectWorkNotCompleteDetails_period = mysqli_query($conn, "SELECT COUNT(DISTINCT wd.target_date) AS days_notcompleted_work FROM (SELECT target_date FROM lenspediamemes_work_details_table WHERE assign_to = '" . $userId . "' AND work_status_approval != '1' UNION SELECT target_date FROM lenspedia_work_details_table WHERE assign_to = '" . $userId . "' AND work_status_approval != '1' UNION SELECT target_date FROM purifylooks_work_details_table WHERE assign_to = '" . $userId . "' AND work_status_approval != '1' UNION SELECT target_date FROM lenstax_work_details_table WHERE assign_to = '" . $userId . "' AND work_status_approval != '1' UNION SELECT target_date FROM ticto_work_details_table WHERE assign_to = '" . $userId . "' AND work_status_approval != '1' UNION SELECT target_date FROM gaaoo_work_details_table WHERE assign_to = '" . $userId . "' AND work_status_approval != '1') AS wd JOIN master_attendance_punch_details ap ON wd.target_date = STR_TO_DATE(ap.fetched_date, '%d/%m/%Y') WHERE ap.employee_id = '" . $userId . "' AND ap.out_time IS NOT NULL AND wd.target_date BETWEEN '" . $startOfPeriodYmd . "' AND '" . $endOfPeriodYmd . "'");
												$rowWorkNotCompleteDetails_period = mysqli_fetch_array($selectWorkNotCompleteDetails_period);
												$totalNotWorkCompletedDays_period = $rowWorkNotCompleteDetails_period ? (int) $rowWorkNotCompleteDetails_period['days_notcompleted_work'] : 0;

												// --- Calculate Leave Balance ---
												$selectAttendanceCount = mysqli_query($conn, "SELECT * FROM user_attendance_count_details WHERE user_id='" . $userId . "' AND month='" . $prevMonthNum . "' AND year='" . $prevYear . "'");
												$rowAttendenceCount = mysqli_fetch_array($selectAttendanceCount);
												$previousMonthLeaveCount = $rowAttendenceCount ? (int) $rowAttendenceCount['present_leave_count'] : 0;

												$effectivePresentDays_period = $totalPresentDays_period - $totalNotWorkCompletedDays_period;
												$leavesTakenThisPeriod = $effectivePresentDays_period - $totalWorkingDays_period;
												$currentPeriodLeaveCount = $previousMonthLeaveCount + $leavesTakenThisPeriod;

												// --- Set up display variables ---
												$leaveClass = ($previousMonthLeaveCount >= 0) ? "text-success" : "text-danger";
												$currentLeaveClass = ($currentPeriodLeaveCount >= 0) ? "text-success" : "text-danger";
												$leavesTakenThisPeriod_abs = abs($leavesTakenThisPeriod);
												$leavesTakenText = ($leavesTakenThisPeriod < 0) ? "Leaves Taken (Till Date): $leavesTakenThisPeriod_abs" : "Extra Days Worked (Till Date): $leavesTakenThisPeriod";
												?>
												<?php
												if ($currentPeriodLeaveCount > 0) {
													?>
													<tr
														style="color: #000; font-weight: bold; background-image: linear-gradient(30deg, #9ed545ff, rgba(89, 255, 0, 0.8));">
														<?php
												} else if ($currentPeriodLeaveCount < 0) {
													?>
														<tr
															style="color: #fff; font-weight: bold; background-image: linear-gradient(30deg, #d5456bff, rgba(255, 0, 0, 0.8));">
														<?php
												} else {
													?>
														<tr
															style="color: #000; font-weight: bold; background-image: linear-gradient(30deg, #c9d545ff, rgba(234, 255, 0, 0.8));">
														<?php
												}
												?>
													<td><?php echo $userName; ?></td>
													<td><?php echo $currentPeriodLeaveCount; ?></td>
												</tr>
												<?php
											}
											?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
		</div>
	</div>
</div>
<div class="card">
	<div class="card-header" style="padding-bottom: 1.5rem;">
		<h4 class="mb-0">Attendence of - <?php echo date("d F, Y") ?></h4>
		<a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"
				style="font-family: FontAwesome, Bangla962, sans-serif;"></i></a>
		<div class="heading-elements">
			<ul class="list-inline mb-0">
				<li><a data-action="collapse" class=""><i class="feather icon-chevron-down"
							style="font-family: feather, Bangla962, sans-serif;"></i></a></li>
			</ul>
		</div>
	</div>
	<div class="card-content collapse" style="">
		<div class="card-body">
			<section id="dashboard-ecommerce">
				<div class="row">
					<div class="col-12">
						<div class="card">
							<div class="card-content">
								<div class="table-responsive mt-1">
									<div class="color-indicator">
										<p><strong>Color Legend:</strong>
											<span class="badge badge-pill badge-light-info">Wrok not assign and Out time
												not given</span> |
											<span class="badge badge-pill badge-light-warning">Work assign but not done
												yet and Out time not given</span> |
											<span class="badge badge-pill badge-light-danger">No Intime given or Work
												not completed or Work hour not completed</span> |
											<span class="badge badge-pill badge-light-success">Intime and out time given
												and Assigned work completed</span>
										</p>
									</div>
									<table class="table table-bordered mb-0">
										<thead>
											<tr class="table-primary">
												<th>Employee ID</th>
												<th>Employee Name</th>
												<th>Intime</th>
												<th>Outtime</th>
												<th>Rest Overtime</th>
												<th>Previous Month Leave Count</th>
												<th>Absent/Pesent</th>
												<th>Reason</th>
											</tr>
										</thead>
										<tbody>
											<?php
											$attendenceCounter = 1;
											$totalOverTime = 0;

											$date = date('Y-m-d');
											$formattedDate = date("d/m/Y", strtotime($date));

											$previousMonth = date('m', strtotime('first day of last month'));
											$previousYear = date('Y', strtotime('first day of last month'));
											$currentMonth = date('m');
											$currentYear = date('Y');

											$selectuser = mysqli_query($conn, "select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029')");
											while ($rowUser = mysqli_fetch_array($selectuser)) {
												$userid = $rowUser['user_id'];
												$userName = $rowUser['first_name'] . " " . $rowUser['middle_name'] . " " . $rowUser['last_name'];

												$selectAttendancePunchDetails = mysqli_query($conn, "select * from master_attendance_punch_details where employee_id='" . $rowUser['user_id'] . "' and fetched_date='" . $formattedDate . "'");
												$rowAttendencePunchDetails = mysqli_fetch_array($selectAttendancePunchDetails);

												$selectOverTime = mysqli_query($conn, "select SEC_TO_TIME(SUM(TIME_TO_SEC(rest_over_time))) as totalOverTime from master_attendance_punch_details where employee_id='" . $rowUser['user_id'] . "'");
												$rowOverTime = mysqli_fetch_array($selectOverTime);

												$totalOverTime = $rowOverTime['totalOverTime'];
												list($hours, $minutes) = explode(":", $totalOverTime);

												$selectpreviousMonthAttendanceCount = mysqli_query($conn, "select * from user_attendance_count_details where user_id='" . $userid . "' and month='" . $previousMonth . "' and year='" . $previousYear . "'");
												$rowpreviousMonthAttendanceCount = mysqli_fetch_array($selectpreviousMonthAttendanceCount);

												$previousMonthLeaveCount = $rowpreviousMonthAttendanceCount['present_leave_count'];

												$selectWorkNotCompleteDetails = mysqli_query($conn, "SELECT COUNT(*) AS days_notcompleted_work FROM (SELECT DISTINCT target_date FROM lenspediamemes_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM lenspedia_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM purifylooks_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM lenstax_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM ticto_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM gaaoo_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1') AS notcompleted_days WHERE target_date = '" . $date . "'");
												$rowWorkNotCompleteDetails = mysqli_fetch_array($selectWorkNotCompleteDetails);

												if (mysqli_num_rows($selectAttendancePunchDetails) == 0) {
													$paName = "Absent";
													$paReason = "No intime punch";
													?>
													<tr class="table-danger"
														onclick="window.open('reportAttendenceMonthWise?month=<?php echo $function->dataEncryption($currentMonth) ?>&year=<?php echo $function->dataEncryption($currentYear) ?>&userid=<?php echo $function->dataEncryption($userid) ?>', '_blank');"
														style="cursor:pointer;">
														<?php
												} else if ($rowAttendencePunchDetails['out_time'] != null && $rowAttendencePunchDetails['work_time'] < '08:00') {
													$paName = "Absent";
													$paReason = "No out time punch or Work hour less than 8 hours";
													?>
														<tr class="table-danger"
															onclick="window.open('reportAttendenceMonthWise?month=<?php echo $function->dataEncryption($currentMonth) ?>&year=<?php echo $function->dataEncryption($currentYear) ?>&userid=<?php echo $function->dataEncryption($userid) ?>', '_blank');"
															style="cursor:pointer;">
														<?php
												} else if ($rowAttendencePunchDetails['out_time'] != null && $rowWorkNotCompleteDetails['days_notcompleted_work'] > 0) {
													$paName = "Absent";
													$paReason = "No out time punch or Assign work rejected by system";
													?>
															<tr class="table-danger"
																onclick="window.open('reportAttendenceMonthWise?month=<?php echo $function->dataEncryption($currentMonth) ?>&year=<?php echo $function->dataEncryption($currentYear) ?>&userid=<?php echo $function->dataEncryption($userid) ?>', '_blank');"
																style="cursor:pointer;">
														<?php
												} else if ($rowAttendencePunchDetails['out_time'] == null && $rowWorkNotCompleteDetails['days_notcompleted_work'] > 0) {
													$paName = "Pending";
													$paReason = "Assign work accepted/rejected by system is pending";
													?>
																<tr class="table-warning"
																	onclick="window.open('reportAttendenceMonthWise?month=<?php echo $function->dataEncryption($currentMonth) ?>&year=<?php echo $function->dataEncryption($currentYear) ?>&userid=<?php echo $function->dataEncryption($userid) ?>', '_blank');"
																	style="cursor:pointer;">
														<?php
												} else if ($rowAttendencePunchDetails['out_time'] == null && $rowWorkNotCompleteDetails['days_notcompleted_work'] == 0) {
													$paName = "Pending";
													$paReason = "Work not Assigned";
													?>
																	<tr class="table-info"
																		onclick="window.open('reportAttendenceMonthWise?month=<?php echo $function->dataEncryption($currentMonth) ?>&year=<?php echo $function->dataEncryption($currentYear) ?>&userid=<?php echo $function->dataEncryption($userid) ?>', '_blank');"
																		style="cursor:pointer;">
														<?php
												} else if (mysqli_num_rows($selectAttendancePunchDetails) > 0 && $rowAttendencePunchDetails['out_time'] != null && $rowAttendencePunchDetails['work_time'] >= '08:00' && $rowWorkNotCompleteDetails['days_notcompleted_work'] == 0) {
													$paName = "Present";
													$paReason = "Intime and Out time punch successfully and Assign work approved successfully by system";
													?>
																		<tr class="table-success"
																			onclick="window.open('reportAttendenceMonthWise?month=<?php echo $function->dataEncryption($currentMonth) ?>&year=<?php echo $function->dataEncryption($currentYear) ?>&userid=<?php echo $function->dataEncryption($userid) ?>', '_blank');"
																			style="cursor:pointer;">
														<?php
												}
												?>
													<td><?php echo $userid; ?></td>
													<td><?php echo $userName; ?></td>
													<td><?php echo $rowAttendencePunchDetails['in_time']; ?></td>
													<td><?php echo $rowAttendencePunchDetails['out_time']; ?></td>
													<td><?php echo (int) $hours . " hours " . (int) $minutes . " minutes"; ?>
													</td>
													<td><?php echo $previousMonthLeaveCount; ?></td>
													<td><?php echo $paName; ?></td>
													<td><?php echo $paReason; ?></td>
												</tr>
												<?php
												$attendenceCounter++;
											}
											?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
		</div>
	</div>
</div>
<!-- Attendance -->
<!-- Lenstax Assign Work -->
<div class="card">
	<div class="card-header" style="padding-bottom: 1.5rem; justify-content: flex-start;">
		<h4 class="mb-0">Assigned Work of - <?php echo date("d F, Y") ?></h4>
		<?php
		if (in_array(130, $user_roles)) {
			?>
			<button type="button" class="btn btn-outline-info round mr-1 ml-2 waves-effect waves-light"
				onclick="window.open('assignWork', '_blank');">Assign Work</button>
			<?php
		}
		?>
		<a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"
				style="font-family: FontAwesome, Bangla962, sans-serif;"></i></a>
		<div class="heading-elements">
			<ul class="list-inline mb-0">
				<li><a data-action="collapse" class=""><i class="feather icon-chevron-down"
							style="font-family: feather, Bangla962, sans-serif;"></i></a></li>
			</ul>
		</div>
	</div>
	<div class="card-content collapse" style="">
		<div class="card-body">
			<section id="dashboard-ecommerce">
				<div class="row">
					<div class="col-12">
						<div class="card">
							<div class="card-content">
								<div class="table-responsive mt-1">
									<div class="color-indicator">
										<p><strong>Color Legend:</strong>
											<span class="badge badge-pill badge-light-info">Lenstax</span> |
											<span class="badge badge-pill badge-light-warning">Lenspedia</span> |
											<span class="badge badge-pill badge-light-danger">Lenspediamemes</span> |
											<span class="badge badge-pill badge-light-success">Purifylooks</span> |
											<span class="badge badge-pill badge-light-primary">Ticto</span> |
											<span class="badge badge-pill badge-light-tanmoy">Gaaoo</span> |
											<span class="badge badge-pill badge-light-secondary">Eveningdesk</span>
										</p>
									</div>
									<table class="table table-tanmoy table-bordered mb-0">
										<thead>
											<tr class="table-primary">
												<!-- <th>Action</th>
												<th>Employee ID</th>
												<th>Employee Name</th> -->
												<th>Details</th>
												<th>Target Date</th>
												<th>Work Assign For</th>
												<th>Work Details (Given by Admin)</th>
												<th>Work Details (Updated by System)</th>
												<th>Work Details (Updated by Employee)</th>
												<th>Status of the Work (Updated by User)</th>
												<th>Status change (by Employee) date</th>
											</tr>
										</thead>
										<tbody>
											<?php
											$assignWorkCounter = 1;

											$date = date('Y-m-d');
											$selectuser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('1000001','1000029')");
											while ($rowUser = mysqli_fetch_array($selectuser)) {
												$userId = $rowUser['user_id'];
												$userName = $rowUser['first_name'] . " " . $rowUser['middle_name'] . " " . $rowUser['last_name'];


												$selectAttendanceDetails = mysqli_query($conn, "SELECT * FROM master_attendance_punch_details WHERE employee_id = '" . $userId . "' AND fetched_date = DATE_FORMAT(CURDATE(), '%d/%m/%Y')");
												$countAttendanceDetails = mysqli_num_rows($selectAttendanceDetails);


												// Fetch work details for Lenstax
												$selectWorkAssignForLenstax = mysqli_query($conn, "SELECT * FROM lenstax_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . date('Y-m-d') . "' AND status='1' ORDER BY target_date DESC");
												$rowWorkAssignForLenstax = mysqli_fetch_array($selectWorkAssignForLenstax);

												// Fetch work details for Lenspedia
												$selectWorkAssignForLenspedia = mysqli_query($conn, "SELECT * FROM lenspedia_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . date('Y-m-d') . "' AND status='1' ORDER BY target_date DESC");
												$rowWorkAssignForLenspedia = mysqli_fetch_array($selectWorkAssignForLenspedia);

												// Fetch work details for Lenspediamemes
												$selectWorkAssignForLenspediamemes = mysqli_query($conn, "SELECT * FROM lenspediamemes_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . date('Y-m-d') . "' AND status='1' ORDER BY target_date DESC");
												$rowWorkAssignForLenspediamemes = mysqli_fetch_array($selectWorkAssignForLenspediamemes);

												// Fetch work details for Purifylooks
												$selectWorkAssignForPurifylooks = mysqli_query($conn, "SELECT * FROM purifylooks_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . date('Y-m-d') . "' AND status='1' ORDER BY target_date DESC");
												$rowWorkAssignForPurifylooks = mysqli_fetch_array($selectWorkAssignForPurifylooks);

												// Fetch work details for Ticto
												$selectWorkAssignForTicto = mysqli_query($conn, "SELECT * FROM ticto_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . date('Y-m-d') . "' AND status='1' ORDER BY target_date DESC");
												$rowWorkAssignForTicto = mysqli_fetch_array($selectWorkAssignForTicto);

												// Fetch work details for Gaaoo
												$selectWorkAssignForGaaoo = mysqli_query($conn, "SELECT * FROM gaaoo_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . date('Y-m-d') . "' AND status='1' ORDER BY target_date DESC");
												$rowWorkAssignForGaaoo = mysqli_fetch_array($selectWorkAssignForGaaoo);

												// Fetch work details for Eveningdesk
												$selectWorkAssignForEveningdesk = mysqli_query($conn, "SELECT * FROM eveningdesk_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . date('Y-m-d') . "' AND status='1' ORDER BY target_date DESC");
												$rowWorkAssignForEveningdesk = mysqli_fetch_array($selectWorkAssignForEveningdesk);

												// Check if there is any work assigned in any of the tables
												if (mysqli_num_rows($selectWorkAssignForLenstax) > 0 || mysqli_num_rows($selectWorkAssignForLenspedia) > 0 || mysqli_num_rows($selectWorkAssignForLenspediamemes) > 0 || mysqli_num_rows($selectWorkAssignForPurifylooks) > 0 || mysqli_num_rows($selectWorkAssignForTicto) > 0 || mysqli_num_rows($selectWorkAssignForGaaoo) > 0 || mysqli_num_rows($selectWorkAssignForEveningdesk) > 0) {
													?>
													<?php
													// --- New Logic to Group Platforms by Status ---
													$workRecords = [
														'Lenstax' => $rowWorkAssignForLenstax,
														'Lenspedia' => $rowWorkAssignForLenspedia,
														'Lenspediamemes' => $rowWorkAssignForLenspediamemes,
														'Purifylooks' => $rowWorkAssignForPurifylooks,
														'Ticto' => $rowWorkAssignForTicto,
														'Gaaoo' => $rowWorkAssignForGaaoo,
														'Eveningdesk' => $rowWorkAssignForEveningdesk
													];

													$statusGroups = [
														'Approved' => [],
														'Rejected' => [],
														'Pending Approval' => [],
														'Pending Submission' => [],
														'Absent' => false,
													];


													if ($countAttendanceDetails < 1) {
														$statusGroups['Absent'] = true;
													}

													if (!$statusGroups['Absent']) {
														foreach ($workRecords as $platform => $record) {

															if ($record) { // Check if a work record exists
																switch ($record['work_status_approval']) {
																	case '1':
																		$statusGroups['Approved'][] = $platform;
																		break;
																	case '2':
																		$statusGroups['Rejected'][] = ['platform' => $platform, 'reason' => $record['reason'] ?? ''];
																		break;
																	default: // work_status_approval is '0'
																		if ($record['work_status'] == '1') {
																			$statusGroups['Pending Approval'][] = $platform;
																		} else {
																			$statusGroups['Pending Submission'][] = $platform;
																		}
																		break;
																}
															}
														}
													}


													?>
													<tr>
														<td rowspan="7" class="table-secondary">
															<?php
															echo "User ID: <b>" . $userId . "</b><br>User Name: <b>" . $userName . "</b><br>";

															$waMsg = "Work Report for " . date('d/m/Y') . " - " . $userName . "\n";
															foreach ($workRecords as $platform => $record) {
																if ($record) {
																	$status = ($record['work_status'] == 1) ? "Completed" : "Pending";
																	$waMsg .= $platform . ": " . strip_tags($record['work_details_by_admin']) . " [" . $status . "]\n";
																}
															}
															$waLink = "https://wa.me/91" . $rowUser['mobile'] . "?text=" . urlencode($waMsg);
															echo '<a href="' . $waLink . '" target="_blank" class="btn btn-icon btn-sm btn-success mb-1"><i class="fa fa-whatsapp"></i></a><br><br>';

															if (!empty($statusGroups['Pending Submission'])) {
																echo "<div class='badge badge-pill badge-warning badge-md mr-1 mb-1'>Pending Submission: " . implode(', ', $statusGroups['Pending Submission']) . "</div><br>";
																echo "<div class='badge badge-pill badge-info badge-md mr-1 mb-1'> No need to take action</div>";
															} elseif (!empty($statusGroups['Approved']) || !empty($statusGroups['Rejected']) || !empty($statusGroups['Pending Approval'])) {
																if (!empty($statusGroups['Approved'])) {
																	echo "<div class='badge badge-pill badge-success badge-md mr-1 mb-1'>Approved: " . implode(', ', $statusGroups['Approved']) . "</div><br>";
																}
																if (!empty($statusGroups['Rejected'])) {
																	$rejectedPlatforms = array_column($statusGroups['Rejected'], 'platform');
																	echo "<div class='badge badge-pill badge-danger badge-md mr-1 mb-1'>Rejected: " . implode(', ', $rejectedPlatforms) . "</div><br>";
																	$rejectionReason = '';
																	foreach ($statusGroups['Rejected'] as $rejectedItem) {
																		if (!empty($rejectedItem['reason'])) {
																			$rejectionReason = $rejectedItem['reason'];
																			break;
																		}
																	}
																	if (!empty($rejectionReason)) {
																		echo "<div class='badge badge-light-danger mt-1' style='white-space: normal; text-align: left;'><b>Reason:</b> " . htmlspecialchars($rejectionReason) . "</div><br>";
																	}
																}
																if (!empty($statusGroups['Pending Approval'])) {
																	echo "<div class='badge badge-pill badge-warning badge-md mr-1 mb-1'>Pending Approval: " . implode(', ', $statusGroups['Pending Approval']) . "</div><br>";
																}
															} elseif ($statusGroups['Absent']) {

																echo "<div class='badge badge-pill badge-danger badge-md mr-1 mb-1'>Absent</div>";
															}

															if (empty($statusGroups['Pending Submission']) && !empty($statusGroups['Pending Approval'])) {
																?>
																<button type="button"
																	class="btn btn-icon rounded-circle btn-success mr-1 waves-effect waves-light"
																	onclick="changeWorkStatus('approveWork','<?php echo $function->dataEncryption($userId); ?>','<?php echo date('Y-m-d') ?>', '');">
																	<i class="feather icon-check"></i>
																</button>
																<button type="button"
																	class="btn btn-icon rounded-circle btn-danger mr-1 waves-effect waves-light"
																	onclick="promptForRejection('<?php echo $function->dataEncryption($userId); ?>','<?php echo date('Y-m-d') ?>');">
																	<i class="feather icon-x"></i>
																</button>
																<?php
															}
															?>
														</td> <!-- Rowspan for employee ID -->
														<td rowspan="7" class="table-secondary"><?php echo date('d/m/Y'); ?>
														</td> <!-- Rowspan for target date -->

														<!-- Lenstax Work -->
														<?php
														if (mysqli_num_rows($selectWorkAssignForLenstax) > 0) {
															?>
															<td class="table-info">Lenstax</td>
															<td class="table-info" style="width: 500px !important;">
																<?php echo $rowWorkAssignForLenstax['work_details_by_admin']; ?>
																<?php if (!($rowWorkAssignForLenstax['work_status'] == 1 || $rowWorkAssignForLenstax['work_status_approval'] == 1)) { ?>
																	<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForLenstax['id']); ?>&platform=Lenstax"
																		target="_blank"
																		class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																			class="feather icon-edit editIcon"></i></a>
																<?php } ?>
															</td>
															<td class="table-info" style="width: 500px !important;">
																<?php echo $rowWorkAssignForLenstax['work_details_by_api']; ?>
															</td>
															<td class="table-info" style="width: 500px !important;">
																<?php echo $rowWorkAssignForLenstax['work_details_by_employee']; ?>
															</td>
															<td class="table-info">
																<?php
																if ($rowWorkAssignForLenstax['work_status'] == 0) {
																	echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																} elseif ($rowWorkAssignForLenstax['work_status'] == 1) {
																	echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																} else {
																	echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																}
																?>
															</td class="table-info">
															<td class="table-info">
																<?php echo $rowWorkAssignForLenstax['work_status_change_date_time']; ?>
															</td>
															<?php
														}
														?>
													</tr>
													<!-- End of Lenstax Work -->

													<!-- Lenspedia Work -->
													<tr class="table-warning">
														<?php
														if (mysqli_num_rows($selectWorkAssignForLenspedia) > 0) {
															?>
															<td>Lenspedia</td>
															<td style="width: 500px !important;">
																<?php echo $rowWorkAssignForLenspedia['work_details_by_admin']; ?>
																<?php if (!($rowWorkAssignForLenspedia['work_status'] == 1 || $rowWorkAssignForLenspedia['work_status_approval'] == 1)) { ?>
																	<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForLenspedia['id']); ?>&platform=Lenspedia"
																		target="_blank"
																		class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																			class="feather icon-edit editIcon"></i></a>
																<?php } ?>
															</td>
															<td style="width: 500px !important;">
																<?php echo $rowWorkAssignForLenspedia['work_details_by_api']; ?>
															</td>
															<td style="width: 500px !important;">
																<?php echo $rowWorkAssignForLenspedia['work_details_by_employee']; ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForLenspedia['work_status'] == 0) {
																	echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																} elseif ($rowWorkAssignForLenspedia['work_status'] == 1) {
																	echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																} else {
																	echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																}
																?>
															</td>
															<td><?php echo $rowWorkAssignForLenspedia['work_status_change_date_time']; ?>
															</td>
															<?php
														}
														?>
													</tr>
													<!-- End of Lenspedia Work -->

													<!-- Lenspediamemes Work -->
													<tr class="table-danger">
														<?php
														if (mysqli_num_rows($selectWorkAssignForLenspediamemes) > 0) {
															?>
															<td>Lenspediamemes</td>
															<td style="width: 500px !important;">
																<?php echo $rowWorkAssignForLenspediamemes['work_details_by_admin']; ?>
																<?php if (!($rowWorkAssignForLenspediamemes['work_status'] == 1 || $rowWorkAssignForLenspediamemes['work_status_approval'] == 1)) { ?>
																	<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForLenspediamemes['id']); ?>&platform=Lenspediamemes"
																		target="_blank"
																		class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																			class="feather icon-edit editIcon"></i></a>
																<?php } ?>
															</td>
															<td style="width: 500px !important;">
																<?php echo $rowWorkAssignForLenspediamemes['work_details_by_api']; ?>
															</td>
															<td style="width: 500px !important;">
																<?php echo $rowWorkAssignForLenspediamemes['work_details_by_employee']; ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForLenspediamemes['work_status'] == 0) {
																	echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																} elseif ($rowWorkAssignForLenspediamemes['work_status'] == 1) {
																	echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																} else {
																	echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																}
																?>
															</td>
															<td><?php echo $rowWorkAssignForLenspediamemes['work_status_change_date_time']; ?>
															</td>
															<?php
														}
														?>
													</tr>
													<!-- End of Lenspediamemes Work -->

													<!-- Purifylooks Work -->
													<tr class="table-success">
														<?php
														if (mysqli_num_rows($selectWorkAssignForPurifylooks) > 0) {
															?>
															<td>PurifyLooks</td>
															<td style="width: 500px !important;">
																<?php echo $rowWorkAssignForPurifylooks['work_details_by_admin']; ?>
																<?php if (!($rowWorkAssignForPurifylooks['work_status'] == 1 || $rowWorkAssignForPurifylooks['work_status_approval'] == 1)) { ?>
																	<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForPurifylooks['id']); ?>&platform=PurifyLooks"
																		target="_blank"
																		class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																			class="feather icon-edit editIcon"></i></a>
																<?php } ?>
															</td>
															<td style="width: 500px !important;">
																<?php echo $rowWorkAssignForPurifylooks['work_details_by_api']; ?>
															</td>
															<td style="width: 500px !important;">
																<?php echo $rowWorkAssignForPurifylooks['work_details_by_employee']; ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForPurifylooks['work_status'] == 0) {
																	echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																} elseif ($rowWorkAssignForPurifylooks['work_status'] == 1) {
																	echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																} else {
																	echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																}
																?>
															</td>
															<td><?php echo $rowWorkAssignForPurifylooks['work_status_change_date_time']; ?>
															</td>
															<?php
														}
														?>
													</tr>
													<!-- End of Purifylooks Work -->

													<!-- Ticto Work -->
													<tr class="table-primary">
														<?php
														if (mysqli_num_rows($selectWorkAssignForTicto) > 0) {
															?>
															<td>Ticto</td>
															<td style="width: 500px !important;">
																<?php echo $rowWorkAssignForTicto['work_details_by_admin']; ?>
																<?php if (!($rowWorkAssignForTicto['work_status'] == 1 || $rowWorkAssignForTicto['work_status_approval'] == 1)) { ?>
																	<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForTicto['id']); ?>&platform=Ticto"
																		target="_blank"
																		class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																			class="feather icon-edit editIcon"></i></a>
																<?php } ?>
															</td>
															<td style="width: 500px !important;">
																<?php echo $rowWorkAssignForTicto['work_details_by_api']; ?>
															</td>
															<td style="width: 500px !important;">
																<?php echo $rowWorkAssignForTicto['work_details_by_employee']; ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForTicto['work_status'] == 0) {
																	echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																} elseif ($rowWorkAssignForTicto['work_status'] == 1) {
																	echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																} else {
																	echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																}
																?>
															</td>
															<td><?php echo $rowWorkAssignForTicto['work_status_change_date_time']; ?>
															</td>
															<?php
														}
														?>
													</tr>
													<!-- End of Ticto Work -->

													<!-- Gaaoo Work -->
													<tr class="table-tanmoy">
														<?php
														if (mysqli_num_rows($selectWorkAssignForGaaoo) > 0) {
															?>
															<td>Gaaoo</td>
															<td style="width: 500px !important;">
																<?php echo $rowWorkAssignForGaaoo['work_details_by_admin']; ?>
																<?php if (!($rowWorkAssignForGaaoo['work_status'] == 1 || $rowWorkAssignForGaaoo['work_status_approval'] == 1)) { ?>
																	<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForGaaoo['id']); ?>&platform=Gaaoo"
																		target="_blank"
																		class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																			class="feather icon-edit editIcon"></i></a>
																<?php } ?>
															</td>
															<td style="width: 500px !important;">
																<?php echo $rowWorkAssignForGaaoo['work_details_by_api']; ?>
															</td>
															<td style="width: 500px !important;">
																<?php echo $rowWorkAssignForGaaoo['work_details_by_employee']; ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForGaaoo['work_status'] == 0) {
																	echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																} elseif ($rowWorkAssignForGaaoo['work_status'] == 1) {
																	echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																} else {
																	echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																}
																?>
															</td>
															<td><?php echo $rowWorkAssignForGaaoo['work_status_change_date_time']; ?>
															</td>
															<?php
														}
														?>
													</tr>
													<!-- End of Gaaoo Work -->

													<!-- Eveningdesk Work -->
													<tr class="table-secondary">
														<?php
														if (mysqli_num_rows($selectWorkAssignForEveningdesk) > 0) {
															?>
															<td>Eveningdesk</td>
															<td style="width: 500px !important;">
																<?php echo $rowWorkAssignForEveningdesk['work_details_by_admin']; ?>
																<?php if (!($rowWorkAssignForEveningdesk['work_status'] == 1 || $rowWorkAssignForEveningdesk['work_status_approval'] == 1)) { ?>
																	<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForEveningdesk['id']); ?>&platform=Eveningdesk"
																		target="_blank"
																		class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																			class="feather icon-edit editIcon"></i></a>
																<?php } ?>
															</td>
															<td style="width: 500px !important;">
																<?php echo $rowWorkAssignForEveningdesk['work_details_by_api']; ?>
															</td>
															<td style="width: 500px !important;">
																<?php echo $rowWorkAssignForEveningdesk['work_details_by_employee']; ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForEveningdesk['work_status'] == 0) {
																	echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																} elseif ($rowWorkAssignForEveningdesk['work_status'] == 1) {
																	echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																} else {
																	echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																}
																?>
															</td>
															<td><?php echo $rowWorkAssignForEveningdesk['work_status_change_date_time']; ?>
															</td>
															<?php
														}
														?>
													</tr>
													<!-- End of Eveningdesk Work -->

													<?php
													$assignWorkCounter++;
												}
											}
											?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
		</div>
	</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
	function promptForRejection(userId, date) {
		Swal.fire({
			title: 'Reason for Rejection',
			input: 'textarea',
			inputPlaceholder: 'Type your reason here...',
			inputAttributes: {
				'aria-label': 'Type your reason here'
			},
			showCancelButton: true,
			confirmButtonText: 'Reject',
			showLoaderOnConfirm: true,
			preConfirm: (reason) => {
				return reason;
			},
			allowOutsideClick: () => !Swal.isLoading()
		}).then((result) => {
			if (result.isConfirmed) {
				let reason = result.value;
				if (!reason) { reason = 'NA'; }
				changeWorkStatus('declineWork', userId, date, reason);
			}
		});
	}

	function changeWorkStatus(statusDetails, userId, date, reason = '') {
		var datastring = "statusDetails=" + statusDetails + "&userId=" + userId + "&date=" + date + "&role=adminAction" + "&reason=" + encodeURIComponent(reason);

		$.ajax({
			url: "backendFilesFolders/workStatusBackend.php",
			type: "post",
			data: datastring,
			success: function (result) {
				var str = result.trim();
				if (str === "1") {
					Swal.fire('Success!', 'Action taken successfully.', 'success').then(() => {
						location.reload();
					});
				} else {
					Swal.fire('Error!', 'An error occurred while updating the status.', 'error');
				}
			}
		});
	}
</script>
<!-- Lenstax Assign Work -->
<!-- Cash Transaction -->
<section id="dashboard-ecommerce">
	<div class="row">
		<div class="col-12">
			<div class="card">
				<div class="card-header">
					<h4 class="mb-0">Cash Transaction - <?php echo date("d F, Y") ?></h4>
					<p><b><a href="tenDaysCashTransaction" target="_blank">Click Here</a> For Previous 10 Days
							Transaction</b></p>
				</div>
				<div class="card-content">
					<div class="table-responsive mt-1">
						<table class="table table-bordered mb-0">
							<thead>
								<tr class="table-primary">
									<th>#</th>
									<th>Employee Name</th>
									<th>Item/Organization</th>
									<th>Perticuler</th>
									<th>Debit</th>
									<th>Credit</th>
									<th>Remarks</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$todayDateAdmin = date("Y-m-d");
								$counterIncomeExpense = 1;
								$totalIncome = 0;
								$totalExpense = 0;
								$selectIncomeExpense = mysqli_query($conn, "select * from income_expense_details where transaction_date between '" . $todayDateAdmin . "' and '" . $todayDateAdmin . "'");
								while ($rowIncomeExpense = mysqli_fetch_array($selectIncomeExpense)) {
									$totalIncome = $totalIncome + $rowIncomeExpense['credit_amount'];
									$totalExpense = $totalExpense + $rowIncomeExpense['debit_amount'];
									$selectUser = mysqli_query($conn, "select * from user_table where user_id='" . $rowIncomeExpense['added_by'] . "'");
									$rowUser = mysqli_fetch_array($selectUser);

									if ($rowIncomeExpense['transaction_type'] == "Expense") {
										?>
										<tr class="table-danger">
											<?php
									} else {
										?>
										<tr class="table-success">
											<?php
									}
									?>
										<td><?php echo $counterIncomeExpense; ?></td>
										<td><?php echo $rowUser['first_name'] . " " . $rowUser['middle_name'] . " " . $rowUser['last_name']; ?>
										</td>
										<td>
											<?php
											if ($rowIncomeExpense['transaction_type'] == "Expense") {
												?>
												<?php echo $rowIncomeExpense['transaction_id']; ?>
												<?php
											} else {
												?>
												<a href="taxInvoice?value=<?php echo $function->dataEncryption($rowIncomeExpense['transaction_id']); ?>"
													target="_blank"><?php echo $rowIncomeExpense['transaction_id']; ?></a>
												<?php
											}
											?>
										</td>
										<td><?php echo $rowIncomeExpense['particular_details']; ?></td>
										<td><?php echo $rowIncomeExpense['debit_amount']; ?></td>
										<td><?php echo $rowIncomeExpense['credit_amount']; ?></td>
										<td><?php echo $rowIncomeExpense['remarks']; ?></td>
									</tr>
									<?php
									$counterIncomeExpense++;
								}
								?>
							</tbody>
							<tfoot>
								<tr class="table-primary">
									<td colspan="4">Total</td>
									<td class="table-danger"><?php echo number_format($totalExpense, 2, ".", ""); ?>
									</td>
									<td class="table-success"><?php echo number_format($totalIncome, 2, ".", ""); ?>
									</td>
									<td></td>
								</tr>
							</tfoot>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Cash Transaction -->
<!-- Admin Approval For New Lead Organization -->
<section id="dashboard-ecommerce">
	<div class="row">
		<div class="col-12">
			<div class="card">
				<div class="card-header">
					<h4 class="card-title">Admin Approval For New Lead Organization</h4>
				</div>
				<div class="card-content">
					<div class="card-body card-dashboard">
						<div class="table-responsive">
							<table class="table zero-configuration" id="user_table">
								<thead>
									<tr class="table-primary">
										<th>Org. ID</th>
										<th>Org. Name</th>
										<th>Customer Name</th>
										<th>Lead Source</th>
										<th>Dedicated Manager</th>
										<th>Relationship Manager</th>
										<th>Opening Balance</th>
										<th>Status</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$counter = 1;
									$cate = mysqli_query($conn, "SELECT * FROM organization_master where status='2' ORDER BY organization_id DESC");
									while ($order = mysqli_fetch_assoc($cate)) {
										$spoc_select = mysqli_query($conn, "SELECT * FROM customer_master WHERE customer_id='" . $order['customer_id'] . "'");
										while ($spoc_data = mysqli_fetch_assoc($spoc_select)) {
											$first_name = $spoc_data['first_name'];
											$last_name = $spoc_data['last_name'];
											$middle_name = $spoc_data['middle_name'];
										}
										?>
										<tr class="dark-Text">
											<td class="product-name">
												<?php echo $order['organization_id']; ?>
												<input type="hidden" id="valueId<?php echo $counter; ?>"
													value="<?php echo $function->dataEncryption($order['organization_id']); ?>">
											</td>
											<td><?php echo $order['organization_name']; ?></td>
											<td id="payment_amount">
												<?php echo $first_name . ' ' . $middle_name . ' ' . $last_name; ?>
											</td>
											<td><?php echo $order['based_on_lead']; ?></td>
											<td>
												<select name="selectManager<?php echo $order['organization_id']; ?>"
													id="selectManager<?php echo $order['organization_id']; ?>"
													class="form-control"
													onchange="updateManager(<?php echo "'" . $order['organization_id'] . "'"; ?>);">
													<option value="">-- Select Dedicated Manager --</option>
													<?php
													$selectDirectManager = mysqli_query($conn, "select user_id,first_name,last_name from user_table where status='ACTIVE' order by first_name");
													while ($rowDirectManager = mysqli_fetch_array($selectDirectManager)) {
														if ($order['dedicated_manager'] == $rowDirectManager['user_id']) {
															?>
															<option value="<?php echo $rowDirectManager['user_id']; ?>" selected>
																<?php echo $rowDirectManager['first_name'] . " " . $rowDirectManager['last_name']; ?>
															</option>
															<?php
														} else {
															?>
															<option value="<?php echo $rowDirectManager['user_id']; ?>">
																<?php echo $rowDirectManager['first_name'] . " " . $rowDirectManager['last_name']; ?>
															</option>
															<?php
														}
													}
													?>
											</td>
											<td>
												<select
													name="selectRelationshipManager<?php echo $order['organization_id']; ?>"
													id="selectRelationshipManager<?php echo $order['organization_id']; ?>"
													class="form-control"
													onchange="updateRelationshipManager(<?php echo "'" . $order['organization_id'] . "'"; ?>);">
													<option value="">-- Select Relationship Manager --</option>
													<?php
													$selectRelationshipManager = mysqli_query($conn, "select user_id,first_name,last_name from user_table where status='ACTIVE'");
													while ($rowRelationshipManager = mysqli_fetch_array($selectRelationshipManager)) {
														if ($order['relationship_manager'] == $rowRelationshipManager['user_id']) {
															?>
															<option value="<?php echo $rowRelationshipManager['user_id']; ?>"
																selected>
																<?php echo $rowRelationshipManager['first_name'] . " " . $rowRelationshipManager['last_name']; ?>
															</option>
															<?php
														} else {
															?>
															<option value="<?php echo $rowRelationshipManager['user_id']; ?>">
																<?php echo $rowRelationshipManager['first_name'] . " " . $rowRelationshipManager['last_name']; ?>
															</option>
															<?php
														}
													}
													?>
											</td>
											<td><?php echo $order['opening_balance']; ?></td>
											<td class="product-action">
												<input type="button" onclick="approveOrganization(<?php echo $counter; ?>);"
													value="Approve"
													class="btn mr-1 mb-1 btn-success btn-sm waves-effect waves-light">
												<input type="button" onclick="declineOrganization(<?php echo $counter; ?>);"
													value="Decline"
													class="btn mr-1 mb-1 btn-warning btn-sm waves-effect waves-light">
											</td>
										</tr>
										<?php
										$counter++;
									}
									?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Admin Approval For New Lead Organization -->
<!-- Target List -->
<section id="dashboard-ecommerce">
	<div class="row">
		<div class="col-12">
			<div class="card admin-section-card" id="card-target-achievement" style="display:none;">
				<div class="card-header" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
					<h4 class="card-title"><i class="fa-solid fa-bullseye text-danger mr-1"></i> Target List - <?php echo date("F, Y") ?></h4>
				</div>
				<div class="card-content">
					<div class="table-responsive mt-1">
						<table class="table table-bordered mb-0">
							<thead>
								<tr>
									<th>#</th>
									<th>Employee Name</th>
									<th>Closing Balance<br>(This Financial Year)</th>
									<th>Target Amount By Admin</th>
									<th>Target Amount By Employee</th>
									<th>Total Professional Amount</th>
									<th>Forfeit Amount</th>
									<th>Received Professional Amount</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$totalTargetByAdmin = 0.00;
								$totalTargetByUser = 0.00;
								$totalAchivementAmountUser = 0.00;
								$totalClosingHandAmount = 0.00;
								$totalForfeitAmount = 0.00;


								if (date('m') > 3) {
									$firstDate = date("Y") . "-04-01";
								} else {
									$year = date('Y') - 1;
									$firstDate = $year . "-04-01";
								}
								$lastDate = date("Y-m-t");

								$selectUser = mysqli_query($conn, "select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029','1000076','1000089','1000099') order by user_id asc");
								while ($rowUser = mysqli_fetch_array($selectUser)) {
									$closingHandAmount = 0.00;
									$selectWallet = mysqli_query($conn, "select * from wallet_details WHERE user_id='" . $rowUser['user_id'] . "' and transaction_type='Make Payment' and collection_date between '" . $firstDate . "' and '" . $lastDate . "' order by id asc");
									while ($rowWallet = mysqli_fetch_assoc($selectWallet)) {
										if ($rowWallet['status'] == "0") {
											$totalClosingHandAmount = $totalClosingHandAmount + $rowWallet['collection_amount'];
											$closingHandAmount = $closingHandAmount + $rowWallet['collection_amount'];
										}
									}

									$selectMonthlyTarget = mysqli_query($conn, "select * from set_monthly_target where user_id='" . $rowUser['user_id'] . "' and target_year='" . date("Y") . "' and target_month='" . date("m") . "'");
									$rowMonthlyTarget = mysqli_fetch_array($selectMonthlyTarget);
									$totalTargetByAdmin = $totalTargetByAdmin + $rowMonthlyTarget['target_amount_by_admin_org'];

									$achivementAmountUser = "0.00";
									$forfeitAmount = "0.00";
									$selectInvoiceDetails = mysqli_query($conn, "select * from invoice_payment_details where received_by='" . $rowUser['user_id'] . "' and payment_date like '" . date("Y-m") . "-%'");
									while ($rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails)) {
										// if($rowInvoiceDetails['paid_amount']>0)
										// {
										$selectOrganization = mysqli_query($conn, "select * from organization_master where organization_id='" . $rowInvoiceDetails['organization_id'] . "' and create_on<'" . date("Y-m") . "-06 00:00:00'");
										if (mysqli_num_rows($selectOrganization) > 0) {
											$achivementAmountUser = $achivementAmountUser + $rowInvoiceDetails['total_professional_fees'];
											$forfeitAmount = $forfeitAmount + $rowInvoiceDetails['forfeit_amount'];
										}
										// }
									}

									$selectInvoiceDetailsUpcoming = mysqli_query($conn, "select * from invoice_payment_details where received_by='" . $rowUser['user_id'] . "' and payment_date like '" . date("Y-m") . "-%'");
									while ($rowInvoiceDetailsUpcoming = mysqli_fetch_array($selectInvoiceDetailsUpcoming)) {
										// if($rowInvoiceDetailsUpcoming['paid_amount']>0)
										// {
										$selectOrganizationUpcoming = mysqli_query($conn, "select * from organization_master where organization_id='" . $rowInvoiceDetailsUpcoming['organization_id'] . "' and create_on>'" . date("Y-m") . "-05 23:59:59'");
										if (mysqli_num_rows($selectOrganizationUpcoming) > 0) {
											$achivementAmountUser = $achivementAmountUser + $rowInvoiceDetailsUpcoming['total_professional_fees'];
											$forfeitAmount = $forfeitAmount + $rowInvoiceDetailsUpcoming['forfeit_amount'];
										}
										// }
									}

									$selectAgentData = mysqli_query($conn, "select * from agent_data_table where user_id='" . $rowUser['user_id'] . "' and invoice_date like '" . date("Y-m") . "-%'");
									if (mysqli_num_rows($selectAgentData) > 0) {
										while ($rowAgentData = mysqli_fetch_array($selectAgentData)) {
											$achivementAmountUser = $achivementAmountUser + $rowAgentData['income_amount'];
										}
									}
									$receivedMoney = $achivementAmountUser - $forfeitAmount;
									$totalAchivementAmountUser = $totalAchivementAmountUser + $achivementAmountUser;
									$totalForfeitAmount = $totalForfeitAmount + $forfeitAmount;

									$totalreceivedMoney = $totalAchivementAmountUser - $totalForfeitAmount;
									?>
									<tr>
										<?php
										if ($rowUser['image_file'] == "") {
											?>
											<td class="p-1">
												<ul class="list-unstyled users-list m-0  d-flex align-items-center">
													<li data-toggle="tooltip" data-popup="tooltip-custom"
														data-placement="bottom"
														data-original-title="<?php echo $rowUser['first_name'] . " " . $rowUser['middle_name'] . " " . $rowUser['last_name']; ?>"
														class="avatar pull-up">
														<img class="media-object rounded-circle"
															src="../../../app-assets/images/portrait/small/avatar-s-11.jpg"
															alt="Avatar" height="30" width="30">
													</li>
												</ul>
											</td>
											<?php
										} else {
											?>
											<td class="p-1">
												<ul class="list-unstyled users-list m-0  d-flex align-items-center">
													<li data-toggle="tooltip" data-popup="tooltip-custom"
														data-placement="bottom"
														data-original-title="<?php echo $rowUser['first_name'] . " " . $rowUser['middle_name'] . " " . $rowUser['last_name']; ?>"
														class="avatar pull-up">
														<img class="media-object rounded-circle"
															src="userImage/<?php echo $rowUser['image_file']; ?>" alt="Avatar"
															height="30" width="30">
													</li>
												</ul>
											</td>
											<?php
										}
										?>
										<td><a href="employeeLedgerDetailsPresentMonth?value=<?php echo $function->dataEncryption($rowUser['user_id']); ?>"
												target="_blank"><?php echo $rowUser['first_name'] . " " . $rowUser['middle_name'] . " " . $rowUser['last_name']; ?></a>
										</td>
										<td><a href="employeeLedgerDetailsPresentMonth?value=<?php echo $function->dataEncryption($rowUser['user_id']); ?>"
												target="_blank"><?php echo number_format($closingHandAmount, 2, ".", ""); ?></a>
										</td>
										<td><a href="setTargetPresentMonth?id=<?php echo $function->dataEncryption($rowUser['user_id']); ?>"
												target="_blank" data-toggle="popover"
												data-content="From Organization - <?php echo $rowMonthlyTarget['target_amount_by_admin_org']; ?>. From Upcoming Organization - <?php echo $rowMonthlyTarget['target_amount_by_admin_upcoming_org']; ?>. From Agent - <?php echo $rowMonthlyTarget['target_amount_by_admin_agent']; ?>"
												data-trigger="hover"
												data-original-title="Target Set By You"><?php echo number_format($rowMonthlyTarget['target_amount_by_admin_org'] + $rowMonthlyTarget['target_amount_by_admin_upcoming_org'] + $rowMonthlyTarget['target_amount_by_admin_agent'], 2, ".", ""); ?></a>
										</td>
										<td><a href="setTargetPresentMonthForOrganization?id=<?php echo $function->dataEncryption($rowUser['user_id']); ?>"
												target="_blank" data-toggle="popover"
												data-content="From Organization - <?php echo $rowMonthlyTarget['target_amount_by_user_org']; ?>. From Upcoming Organization - <?php echo $rowMonthlyTarget['target_amount_by_user_upcoming_org']; ?>. From Agent - <?php echo $rowMonthlyTarget['target_amount_by_user_agent']; ?>"
												data-trigger="hover"
												data-original-title="Target Set By Employee"><?php echo number_format($rowMonthlyTarget['target_amount_by_user_org'] + $rowMonthlyTarget['target_amount_by_user_upcoming_org'] + $rowMonthlyTarget['target_amount_by_user_agent'], 2, ".", ""); ?></a>
										</td>
										<td><a href="reportCollectionForPreviousMonth?id=<?php echo $function->dataEncryption($rowUser['user_id']); ?>"
												target="_blank"><?php echo number_format($achivementAmountUser, 2, ".", ""); ?></a>
										</td>
										<td><a class="text-danger"
												href="reportCollectionForPreviousMonth?id=<?php echo $function->dataEncryption($rowUser['user_id']); ?>"
												target="_blank"><?php echo number_format($forfeitAmount, 2, ".", ""); ?></a>
										</td>
										<td><a class="text-success"
												href="reportCollectionForPreviousMonth?id=<?php echo $function->dataEncryption($rowUser['user_id']); ?>"
												target="_blank"><?php echo number_format($receivedMoney, 2, ".", ""); ?></a>
										</td>
									</tr>
									<?php
								}
								?>
							</tbody>
							<tfoot>
								<tr>
									<th></th>
									<th>Total </th>
									<th><?php echo number_format($totalClosingHandAmount, 2, ".", ""); ?></th>
									<th><?php echo number_format($totalTargetByAdmin, 2, ".", ""); ?></th>
									<th><?php echo number_format($totalTargetByUser, 2, ".", ""); ?></th>
									<th><?php echo number_format($totalAchivementAmountUser, 2, ".", ""); ?></th>
									<th class="text-danger">
										<?php echo number_format($totalForfeitAmount, 2, ".", ""); ?>
									</th>
									<th class="text-success">
										<?php echo number_format($totalreceivedMoney, 2, ".", ""); ?>
									</th>
								</tr>
							</tfoot>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Target List -->
<!-- Service Due Date -->
<section id="headers">
	<div class="row" id="table-contexual">
		<div class="col-12">
			<div class="card border-danger admin-section-card" id="card-service-due-date" style="display:none;">
				<div class="card-header" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
					<h4 class="card-title"><i class="fa-solid fa-clock text-danger mr-1"></i> Service Due Date</h4>
				</div>
				<div class="card-content">
					<div class="card-body card-dashboard">
						<div class="table-responsive">
							<table class="table zero-configuration" id="customer_table">
								<thead>
									<tr class="table-primary">
										<th>Service Name</th>
										<th>Details</th>
										<th>Period</th>
										<th>No Of Days</th>
										<th>Due Date</th>
										<th>No Of Org.</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$noOfOrganization = 0;
									$selectService = mysqli_query($conn, "select service_master.id,service_master.service_name,service_master.service_period,service_master.service_due_date,service_master.service_group,service_group_master.service_group_name from service_master join service_group_master on service_group_master.id=service_master.service_group where service_master.service_due_date_status='1' order by service_master.service_name asc");
									while ($rowService = mysqli_fetch_array($selectService)) {
										if ($rowService['service_period'] == "1") {
											if (date("m") == "04") {
												$finalDateChk = "April, " . date("Y");
												$dueDate = date("Y") . "-05-" . $rowService['service_due_date'];
											} else if (date("m") == "05") {
												$finalDateChk = "May, " . date("Y");
												$dueDate = date("Y") . "-06-" . $rowService['service_due_date'];
											} else if (date("m") == "06") {
												$finalDateChk = "June, " . date("Y");
												$dueDate = date("Y") . "-07-" . $rowService['service_due_date'];
											} else if (date("m") == "07") {
												$finalDateChk = "July, " . date("Y");
												$dueDate = date("Y") . "-08-" . $rowService['service_due_date'];
											} else if (date("m") == "08") {
												$finalDateChk = "August, " . date("Y");
												$dueDate = date("Y") . "-09-" . $rowService['service_due_date'];
											} else if (date("m") == "09") {
												$finalDateChk = "September, " . date("Y");
												$dueDate = date("Y") . "-10-" . $rowService['service_due_date'];
											} else if (date("m") == "10") {
												$finalDateChk = "October, " . date("Y");
												$dueDate = date("Y") . "-11-" . $rowService['service_due_date'];
											} else if (date("m") == "11") {
												$finalDateChk = "November, " . date("Y");
												$dueDate = date("Y") . "-12-" . $rowService['service_due_date'];
											} else if (date("m") == "12") {
												$finalDateChk = "December, " . date("Y");
												$newYear = date("Y") + 1;
												$dueDate = $newYear . "-01-" . $rowService['service_due_date'];
											} else if (date("m") == "01") {
												$finalDateChk = "January, " . date("Y");
												$dueDate = date("Y") . "-02-" . $rowService['service_due_date'];
											} else if (date("m") == "02") {
												$finalDateChk = "February, " . date("Y");
												$dueDate = date("Y") . "-03-" . $rowService['service_due_date'];
											} else if (date("m") == "03") {
												$finalDateChk = "March, " . date("Y");
												$dueDate = date("Y") . "-04-" . $rowService['service_due_date'];
											}
											$now = strtotime(date("Y-m-d"));
											$your_date = strtotime($dueDate);
											$datediff = $your_date - $now;
										} else if ($rowService['service_period'] == "2") {
											if (date("m") == "04" || date("m") == "05" || date("m") == "06") {
												$finalDateChk = "April-June, " . date("Y");
												$dueDate = date("Y") . "-07-" . $rowService['service_due_date'];
											} else if (date("m") == "07" || date("m") == "08" || date("m") == "09") {
												$finalDateChk = "July-September, " . date("Y");
												$dueDate = date("Y") . "-10-" . $rowService['service_due_date'];
											} else if (date("m") == "10" || date("m") == "11" || date("m") == "12") {
												$finalDateChk = "October-December, " . date("Y");
												$dateYear = date("Y") + 1;
												$dueDate = $dateYear . "-01-" . $rowService['service_due_date'];
											} else if (date("m") == "01" || date("m") == "02" || date("m") == "03") {
												$finalDateChk = "January-March, " . date("Y");
												$dueDate = date("Y") . "-04-" . $rowService['service_due_date'];
											}

											$now = strtotime(date("Y-m-d"));
											$your_date = strtotime($dueDate);
											$datediff = $your_date - $now;
										} else if ($rowService['service_period'] == "4") {
											$dueDate = $rowService['service_due_date'];
											$finalDateChk = "April-March, 2022-2023";
											$now = time();
											$your_date = strtotime($dueDate);
											$datediff = $your_date - $now;
										}
										?>
										<tr>
											<?php
											if ($rowService['service_group'] == "6") {
												$noOfOrganization = mysqli_num_rows(mysqli_query($conn, "select service_subscribe.organization_id from `service_subscribe` join organization_master on service_subscribe.organization_id=organization_master.organization_id where service_subscribe.service_id in (select id from service_master where service_group='6') and organization_master.status='1'"));
												if ($rowService['id'] == "25") {
													?>
													<td><a href="serviceWiseDueDateOrganizationCCD?valueIds=<?php echo $rowService['id']; ?>"
															target="_blank"><?php echo $rowService['service_name']; ?></a></td>
													<?php
												} else {
													?>
													<td><a href="serviceWiseDueDateOrganizationCC?valueIds=<?php echo $rowService['id']; ?>"
															target="_blank"><?php echo $rowService['service_name']; ?></a></td>
													<?php
												}
											} else {
												$noOfOrganization = mysqli_num_rows(mysqli_query($conn, "select service_subscribe.organization_id from `service_subscribe` join organization_master on service_subscribe.organization_id=organization_master.organization_id where service_subscribe.service_id='" . $rowService['id'] . "' and organization_master.status='1'"));
												?>
												<td><a href="serviceWiseDueDateOrganization?valueIds=<?php echo $rowService['id']; ?>"
														target="_blank"><?php echo $rowService['service_name']; ?></a></td>
												<?php
											}
											?>
											<td><?php echo $rowService['service_group_name']; ?></td>
											<td><?php echo $finalDateChk; ?></td>
											<td><?php echo round($datediff / (60 * 60 * 24)); ?></td>
											<td><?php echo $dueDate; ?></td>
											<td>
												<?php
												echo $noOfOrganization;
												?>
											</td>
										</tr>
										<?php
									}
									?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Service Due Date -->

<script>
	document.addEventListener("DOMContentLoaded", function () {
		<?php if ($showModal): ?>
			document.getElementById('welcomeModal').classList.add('show');
			document.body.style.overflow = 'hidden'; // Prevent scrolling background

			// Automatically close the modal after 2 seconds
			setTimeout(closeWelcomeModal, 2000);
		<?php endif; ?>
	});

	function closeWelcomeModal() {
		const modal = document.getElementById('welcomeModal');
		// Check if the modal is currently shown to avoid unnecessary DOM manipulation
		if (modal.classList.contains('show')) {
			modal.classList.remove('show');
			document.body.style.overflow = ''; // Restore scrolling
		}
	}
</script>