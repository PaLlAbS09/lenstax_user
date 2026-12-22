<?php
// Helper function for HTML escaping
if (!function_exists('h')) {
	function h($s)
	{
		return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
	}
}
$pinnedButtons = json_decode(@file_get_contents('pinned_buttons.json'), true);
if (!is_array($pinnedButtons))
	$pinnedButtons = [];

$showModal = false;
if (!isset($_SESSION['welcome_modal_shown'])) {
	$showModal = true;
	$_SESSION['welcome_modal_shown'] = true;
}

$currUserId = $_SESSION['userDataLenstaxCrm']['user_id'];
$encUserId = $function->dataEncryption($currUserId);
$earningUrl = "employeeEarningDetails?user_id=" . urlencode($encUserId);
$dueBillUrl = "employeeDueBillsSummary?user_id=" . urlencode($encUserId);

// --- UNFINISHED SERVICES CALCULATION (Moved to top for modal logic) ---
$hasUnfinishedServices = false;
if (in_array($_SESSION['userDataLenstaxCrm']['user_role'], ['3', '4', '15'])) {
	$employeeUserId = $_SESSION['userDataLenstaxCrm']['user_id'];

	// Fetch MSME Pending Organizations
	$msmeQuery = "SELECT * FROM organization_master WHERE status='1' and based_on_lead not in ('Upcoming New') AND dedicated_manager = '$employeeUserId' AND organization_id NOT IN (SELECT organization_id FROM order_product_details WHERE product_id='53')";
	$msmeResult = mysqli_query($conn, $msmeQuery);
	$msmeCount = mysqli_num_rows($msmeResult);

	// Fetch Trade License Pending Organizations
	$tradeLicenseQuery = "SELECT * FROM organization_master WHERE status='1' and based_on_lead not in ('Upcoming New') AND dedicated_manager = '$employeeUserId' AND organization_id NOT IN (SELECT organization_id FROM order_product_details WHERE product_id='73')";
	$tradeLicenseResult = mysqli_query($conn, $tradeLicenseQuery);
	$tradeLicenseCount = mysqli_num_rows($tradeLicenseResult);

	// Fetch P-TAX Pending Organizations
	$ptaxQuery = "SELECT * FROM organization_master WHERE status='1' and based_on_lead not in ('Upcoming New') AND dedicated_manager = '$employeeUserId' AND organization_ptax=''";
	$ptaxResult = mysqli_query($conn, $ptaxQuery);
	$ptaxCount = mysqli_num_rows($ptaxResult);

	// Fetch IT File Not Added Organizations
	$itNotAddQuery = "SELECT * FROM organization_master WHERE status='1' AND based_on_lead NOT IN ('Upcoming New') AND dedicated_manager = '$employeeUserId' AND organization_id NOT IN (SELECT DISTINCT organization_id FROM service_subscribe ss JOIN service_master sm ON ss.service_id = sm.id WHERE sm.service_group = '3')";
	$itNotAddResult = mysqli_query($conn, $itNotAddQuery);
	$itNotAddCount = $itNotAddResult ? mysqli_num_rows($itNotAddResult) : 0;
	$itNotAddOrgs = [];
	if ($itNotAddCount > 0) while ($row = mysqli_fetch_assoc($itNotAddResult)) $itNotAddOrgs[] = $row;

	// Fetch IT File Pending Organizations
	$year2 = intval(date('Y'));
	if (intval(date('m')) <= 6) {
		$year2 = $year2 - 1;
	}
	$itFileQuery = "SELECT om.organization_id, om.organization_name, om.dedicated_manager FROM organization_master om INNER JOIN service_subscribe ss ON om.organization_id = ss.organization_id INNER JOIN service_master sm ON ss.service_id = sm.id AND sm.service_group = '3' LEFT JOIN (SELECT service_subscribe_id, MAX(CAST(SUBSTRING_INDEX(for_period, '-', -1) AS UNSIGNED)) as last_year FROM service_subscribe_log GROUP BY service_subscribe_id) as last_filing ON ss.service_subscribe_id = last_filing.service_subscribe_id WHERE om.status='1' AND om.based_on_lead NOT IN ('Upcoming New') AND om.dedicated_manager = '$employeeUserId' AND COALESCE(last_filing.last_year, 0) < $year2";
	$itFileResult = mysqli_query($conn, $itFileQuery);
	$itFileCount = $itFileResult ? mysqli_num_rows($itFileResult) : 0;
	$itFilePendingOrgs = [];
	if ($itFileCount > 0) while ($row = mysqli_fetch_assoc($itFileResult)) $itFilePendingOrgs[] = $row;

	$hasUnfinishedServices = ($msmeCount + $tradeLicenseCount + $ptaxCount + $itFileCount + $itNotAddCount) > 0;
}
?>
<style>
	/* .blink-animation {
animation: blinker 2s linear infinite;
} */

	@keyframes blinker {

		0%,
		100% {
			opacity: 1.0;
		}

		50% {
			opacity: 0.1;
			/* High transparency - "Blink Out" */
		}

		100% {
			opacity: 1.0;
			/* Back to full visibility - "Blink In" */
		}
	}

	/* Optional: Adding a soft glow to the card to make it look premium */
	.card-content {
		box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
		transition: transform 0.2s;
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

	/* Unfinished Services Modal Styles */
	.unfinished-services-modal-overlay {
		position: fixed;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		background: rgba(15, 23, 42, 0.7);
		backdrop-filter: blur(8px);
		-webkit-backdrop-filter: blur(8px);
		z-index: 10001; /* Higher than welcome modal */
		display: flex;
		justify-content: center;
		align-items: center;
		opacity: 0;
		visibility: hidden;
		transition: opacity 0.4s ease, visibility 0.4s ease;
	}

	.unfinished-services-modal-overlay.show {
		opacity: 1;
		visibility: visible;
	}

	.unfinished-services-modal-content {
		background: #fff;
		padding: 20px;
		border-radius: 15px;
		box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
		position: relative;
		width: 90%;
		max-width: 1100px;
		border: 1px solid rgba(0, 0, 0, 0.1);
		transform: scale(0.9);
		transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
	}

	.unfinished-services-modal-overlay.show .unfinished-services-modal-content {
		transform: scale(1);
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
		color: #e8f1f8;
	}

	.modal-profile-details p {
		font-size: 1.1rem;
		opacity: 0.9;
		line-height: 1.6;
		margin: 0;
	}

	.modal-about-section {
		flex: 1;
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

	.tableMargin {
		margin-top: 5px !important;
		margin-bottom: 5px !important;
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

		/* Mobile Overview Section Styling */
		.card.border-success .card-content {
			max-height: 460px;
			min-height: 0;
			overflow-y: auto;
			overflow-x: hidden;
			padding-right: 8px;
			-webkit-overflow-scrolling: touch;
		}

		.card.border-success .card-content::-webkit-scrollbar {
			width: 6px;
		}

		.card.border-success .card-content::-webkit-scrollbar-track {
			background: rgba(0, 0, 0, 0.05);
			border-radius: 10px;
		}

		.card.border-success .card-content::-webkit-scrollbar-thumb {
			background: rgba(0, 0, 0, 0.2);
			border-radius: 10px;
		}

		.card.border-success .card-content::-webkit-scrollbar-thumb:hover {
			background: rgba(0, 0, 0, 0.3);
		}

		.overview-grid {
			display: grid !important;
			grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
			grid-auto-flow: row !important;
			gap: 0.7rem;
			padding: 0.7rem 0.5rem;
			width: 100%;
			overflow-x: hidden;
			box-sizing: border-box;
		}

		.overview-grid .icon-btn {
			display: flex;
			flex-direction: column;
			justify-content: center;
			align-items: center;
			width: 100%;
			aspect-ratio: 1 / 1;
			padding: 0.55rem;
			border-radius: 10px;
			text-align: center;
			font-size: 1.35rem;
			box-sizing: border-box;
		}

		.overview-grid .icon-btn .btn-text {
			font-size: 0.6rem;
			line-height: 1.1;
			margin-top: 3px;
			word-break: break-word;
		}

		.overview-grid .icon-btn span[style*="font-size"],
		.overview-grid .icon-btn i {
			font-size: 1.3rem !important;
			line-height: 1;
		}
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

	.dark-mode-active .content-wrapper,
	.dark-mode-active .content-body {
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

	.dark-mode-active .dashboardList .list-group-item a,
	.dark-mode-active .dashboardList .list-group-item b {
		color: #fff !important;
	}

	@keyframes fadeIn {
		from {
			opacity: 0;
			transform: translateY(30px);
		}

		to {
			opacity: 1;
			transform: translateY(0);
		}
	}

	.dark-mode-active .breadcrumb .breadcrumb-item a,
	.dark-mode-active .breadcrumb-item.active,
	.dark-mode-active .card-text {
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
	.btn-grad-common {
		background-size: 200% auto;
		color: white !important;
		border: none;
		transition: 0.5s;
		box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
	}

	.btn-grad-common:hover {
		background-position: right center;
		transform: translateY(-2px);
		box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
	}

	.btn-grad-1 {
		background-image: linear-gradient(to right, #314755 0%, #26a0da 51%, #314755 100%);
	}

	.btn-grad-2 {
		background-image: linear-gradient(to right, #2b5876 0%, #4e4376 51%, #2b5876 100%);
	}

	.btn-grad-3 {
		background-image: linear-gradient(to right, #e65c00 0%, #F9D423 51%, #e65c00 100%);
	}

	.btn-grad-4 {
		background-image: linear-gradient(to right, #1488CC 0%, #2B32B2 51%, #1488CC 100%);
	}

	.btn-grad-5 {
		background-image: linear-gradient(to right, #ec008c 0%, #fc6767 51%, #ec008c 100%);
	}

	.btn-grad-6 {
		background-image: linear-gradient(to right, #cc2b5e 0%, #753a88 51%, #cc2b5e 100%);
	}

	.btn-grad-7 {
		background-image: linear-gradient(to right, #2193b0 0%, #6dd5ed 51%, #2193b0 100%);
	}

	.btn-grad-8 {
		background-image: linear-gradient(to right, #b92b27 0%, #1565C0 51%, #b92b27 100%);
	}

	.btn-grad-9 {
		background-image: linear-gradient(to right, #8E2DE2 0%, #4A00E0 51%, #8E2DE2 100%);
	}

	.btn-grad-10 {
		background-image: linear-gradient(to right, #1FA2FF 0%, #12D8FA 51%, #A6FFCB 100%);
	}

	.btn-grad-11 {
		background-image: linear-gradient(to right, #FF512F 0%, #DD2476 51%, #FF512F 100%);
	}

	.btn-grad-12 {
		background-image: linear-gradient(to right, #FF5F6D 0%, #FFC371 51%, #FF5F6D 100%);
	}

	.btn-grad-13 {
		background-image: linear-gradient(to right, #11998e 0%, #38ef7d 51%, #11998e 100%);
	}

	.btn-grad-14 {
		background-image: linear-gradient(to right, #FF8008 0%, #FFC837 51%, #FF8008 100%);
	}

	.icon-btn-grid {
		display: grid;
		grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
		gap: 1.2rem;
		padding: 1rem 0.5rem;
	}

	.overview-grid {
		display: grid;
		grid-template-columns: repeat(6, 1fr);
		gap: 1.2rem;
		padding: 1rem 0.5rem;
	}

	.notification-grid {
		display: grid;
		grid-template-columns: repeat(2, 1fr);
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
		box-shadow: 0 8px 25px -8px rgba(0, 0, 0, 0.5);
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
		box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
		border: 2px solid #fff;
	}

	.dark-mode-active .icon-btn .badge {
		border-color: #2c303b;
	}

	/* Make pinned buttons larger */
	#pinned-notifications-area.icon-btn-grid {
		grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
		/* Allow more items side-by-side and smaller size */
		gap: 1.5rem;
	}

	#pinned-notifications-area .icon-btn {
		height: auto !important;
		/* Allow height to adjust based on content */
		width: auto !important;
		/* Allow width to adjust based on grid */
		animation: blinker 1.5s linear infinite;
		padding: 10px !important;
	}

	#pinned-notifications-area .icon-btn .btn-text {
		/* Adjust font size for pinned buttons to be more flexible */
		font-size: 0.95rem !important;
		margin-top: 12px !important;
	}

	#pinned-notifications-area .icon-btn span[style*="font-size"],
	#pinned-notifications-area .icon-btn i {
		font-size: 2.4rem !important;
	}

	/* Clean, Minimalist Enterprise Table Design */
	.assigned-work-table {
		width: 100%;
		border-collapse: separate !important;
		border-spacing: 0;
		background: #ffffff;
		border-radius: 8px;
		overflow: hidden;
		box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06) !important;
		border: 1px solid #e2e8f0;
	}

	.assigned-work-table thead th {
		background-color: #f8fafc !important;
		color: #475569 !important;
		font-weight: 600 !important;
		font-size: 0.75rem;
		text-transform: uppercase;
		letter-spacing: 0.05em;
		border: none !important;
		border-bottom: 1px solid #e2e8f0 !important;
		padding: 12px 16px !important;
		text-align: left;
	}

	.assigned-work-table tbody td {
		vertical-align: top !important;
		padding: 14px 16px !important;
		font-size: 0.875rem;
		color: #334155;
		border: none !important;
		border-bottom: 1px solid #f1f5f9 !important;
		background-color: #ffffff !important;
	}

	/* Slightly brighter row branding colors */
	.assigned-work-table tbody td.table-info,
	.assigned-work-table tbody tr.table-info>td:not(.user-info-cell):not(.date-cell) {
		background-color: #e0f2fe !important;
		border-left: 3px solid #0ea5e9 !important;
	}

	.assigned-work-table tbody td.table-warning,
	.assigned-work-table tbody tr.table-warning>td:not(.user-info-cell):not(.date-cell) {
		background-color: #fef3c7 !important;
		border-left: 3px solid #f59e0b !important;
	}

	.assigned-work-table tbody td.table-danger,
	.assigned-work-table tbody tr.table-danger>td:not(.user-info-cell):not(.date-cell) {
		background-color: #fee2e2 !important;
		border-left: 3px solid #ef4444 !important;
	}

	.assigned-work-table tbody td.table-success,
	.assigned-work-table tbody tr.table-success>td:not(.user-info-cell):not(.date-cell) {
		background-color: #dcfce7 !important;
		border-left: 3px solid #22c55e !important;
	}

	.assigned-work-table tbody td.table-primary,
	.assigned-work-table tbody tr.table-primary>td:not(.user-info-cell):not(.date-cell) {
		background-color: #e0e7ff !important;
		border-left: 3px solid #6366f1 !important;
	}

	.assigned-work-table tbody td.table-tanmoy,
	.assigned-work-table tbody tr.table-tanmoy>td:not(.user-info-cell):not(.date-cell) {
		background-color: #fae8ff !important;
		border-left: 3px solid #d946ef !important;
	}

	.assigned-work-table tbody td.table-secondary,
	.assigned-work-table tbody tr.table-secondary>td:not(.user-info-cell):not(.date-cell) {
		background-color: #f1f5f9 !important;
		border-left: 3px solid #64748b !important;
	}

	.user-info-cell,
	.date-cell {
		background-color: #ffffff !important;
		border-right: 1px solid #e2e8f0 !important;
		border-left: none !important;
		font-weight: 500;
		vertical-align: middle !important;
	}

	.user-info-cell {
		color: #0f172a;
	}

	/* Disabled and Readonly inputs styling */
	.form-control[readonly],
	.form-control[disabled] {
		background-color: #c7d6e4 !important;
		/* dark grey */
		color: #030303 !important;
		cursor: not-allowed;
	}

	/* Locked Empty Reason Styling */
	textarea.locked-empty-reason::placeholder {
		color: #ff0000 !important;
		font-weight: bold !important;
		opacity: 1;
	}

	/* Unlocked Lock Hint Styling */
	textarea.unlocked-lock-hint::placeholder {
		font-weight: 1500 !important;
		/* little bold */
		font-size: 0.7rem !important;
		/* little one */
	}

	/* Dark mode support */
	.dark-mode-active .assigned-work-table {
		background: #1e293b;
		border-color: #334155;
	}

	.dark-mode-active .assigned-work-table thead th {
		background-color: #0f172a !important;
		color: #94a3b8 !important;
		border-bottom-color: #334155 !important;
	}

	.dark-mode-active .assigned-work-table tbody td {
		background-color: #1e293b !important;
		border-bottom-color: #334155 !important;
		color: #e0e0e0;
	}

	.dark-mode-active .assigned-work-table tbody td.table-info,
	.dark-mode-active .assigned-work-table tbody tr.table-info>td:not(.user-info-cell):not(.date-cell) {
		background-color: rgba(14, 165, 233, 0.15) !important;
		border-left-color: #0ea5e9 !important;
	}

	.dark-mode-active .assigned-work-table tbody td.table-warning,
	.dark-mode-active .assigned-work-table tbody tr.table-warning>td:not(.user-info-cell):not(.date-cell) {
		background-color: rgba(245, 158, 11, 0.15) !important;
		border-left-color: #f59e0b !important;
	}

	.dark-mode-active .assigned-work-table tbody td.table-danger,
	.dark-mode-active .assigned-work-table tbody tr.table-danger>td:not(.user-info-cell):not(.date-cell) {
		background-color: rgba(239, 68, 68, 0.15) !important;
		border-left-color: #ef4444 !important;
	}

	.dark-mode-active .assigned-work-table tbody td.table-success,
	.dark-mode-active .assigned-work-table tbody tr.table-success>td:not(.user-info-cell):not(.date-cell) {
		background-color: rgba(34, 197, 94, 0.15) !important;
		border-left-color: #22c55e !important;
	}

	.dark-mode-active .assigned-work-table tbody td.table-primary,
	.dark-mode-active .assigned-work-table tbody tr.table-primary>td:not(.user-info-cell):not(.date-cell) {
		background-color: rgba(99, 102, 241, 0.15) !important;
		border-left-color: #6366f1 !important;
	}

	.dark-mode-active .assigned-work-table tbody td.table-tanmoy,
	.dark-mode-active .assigned-work-table tbody tr.table-tanmoy>td:not(.user-info-cell):not(.date-cell) {
		background-color: rgba(217, 70, 239, 0.15) !important;
		border-left-color: #d946ef !important;
	}

	.dark-mode-active .assigned-work-table tbody td.table-secondary,
	.dark-mode-active .assigned-work-table tbody tr.table-secondary>td:not(.user-info-cell):not(.date-cell) {
		background-color: rgba(100, 116, 139, 0.15) !important;
		border-left-color: #64748b !important;
	}

	.dark-mode-active .user-info-cell,
	.dark-mode-active .date-cell {
		background-color: #1e293b !important;
		border-right-color: #334155 !important;
		color: #f8fafc;
	}

	.dark-mode-active textarea.locked-empty-reason::placeholder {
		color: #ff6b6b !important;
	}

	.dark-mode-active textarea.unlocked-lock-hint::placeholder {
		color: #a0aec0 !important;
	}

	/* Attractive Submit Plan Button */
	.btn-submit-plan {
		background-image: linear-gradient(to right, #11998e 0%, #38ef7d 51%, #11998e 100%);
		text-align: center;
		text-transform: uppercase;
		transition: all 0.4s ease-in-out;
		background-size: 200% auto;
		color: white !important;
		box-shadow: 0 4px 15px 0 rgba(17, 153, 142, 0.4);
		border-radius: 8px;
		border: none;
		font-weight: 600;
		letter-spacing: 1px;
		padding: 7px 16px;
		font-size: 0.8rem;
		display: block;
		margin: 8px auto 0;
		width: max-content;
	}

	.btn-submit-plan:hover:not(:disabled) {
		background-position: right center;
		transform: translateY(-2px);
		box-shadow: 0 8px 25px 0 rgba(17, 153, 142, 0.6);
	}

	.btn-submit-plan:disabled {
		background-image: linear-gradient(to right, #a0aec0 0%, #cbd5e1 51%, #a0aec0 100%);
		box-shadow: none;
		cursor: not-allowed;
		opacity: 0.7;
	}

	.dark-mode-active .btn-submit-plan:disabled {
		background-image: linear-gradient(to right, #334155 0%, #475569 51%, #334155 100%);
		color: #94a3b8 !important;
	}

	.btn-notification {
		padding: 10px !important;
	}
</style>

<!-- Card and Notification -->
<div id="dashboard-dark-bg"></div>
<section id="profile-info">
	<div class="row">
		<div class="col-12">
			<div class="card text-white profile-card-override darkMode-Bg"
				style="background-image: linear-gradient(120deg, rgba(21, 30, 72, 0.95) 0%, rgba(15, 155, 215, 0.8) 50%, rgba(0, 11, 161, 0.95) 100%); border: none; box-shadow: 0 4px 15px 0 rgba(0, 0, 0, 0.2);">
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
								<h4 class="mb-0 text-white"
									style="font-weight: 600; text-shadow: 0 2px 4px rgba(0,0,0,0.2);">
									<?php echo $_SESSION['userDataLenstaxCrm']['user_full_name']; ?>
								</h4>
								<p class="card-text text-white"
									style="margin-bottom: 0; font-size: 0.85rem; opacity: 0.9;">
									Employee ID : <?php echo $_SESSION['userDataLenstaxCrm']['user_id']; ?><br>
									Contact No. : <?php echo $rowUserProfilePic['mobile']; ?>
								</p>
							</div>
						</div>
						<div class="col-md-8 col-12">
							<div
								style="background: rgba(0, 0, 0, 0.2); border-radius: 10px; padding: 15px; border: 1px solid rgba(255, 255, 255, 0.1); backdrop-filter: blur(4px);">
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
						<h2>Welcome, <?php echo $_SESSION['userDataLenstaxCrm']['user_full_name']; ?>!</h2>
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
		<div class="col-lg-8 col-12 mb-2">
			<div class="card border-success h-100 mb-0">
				<div class="card-header" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
					<h4 class="card-title"><i class="fa-solid fa-chart-pie text-success mr-1"></i> My Overview</h4>
				</div>
				<div class="card-content" style="overflow-y: auto;">
					<div class="overview-grid">
						<button type="button" class="icon-btn btn-grad-common btn-grad-1"
							onclick="window.open('organizationFileFilter', '_blank');"
							title="View Organizations as Dedicated Manager">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<?php
								$orgCount1 = mysqli_fetch_assoc(mysqli_query($conn, "select count(*) as cnt from organization_master where dedicated_manager='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' and status='1'"))['cnt'];
								echo $orgCount1;
								?>
							</span>
							<span class="btn-text">Org DM</span>
						</button>

						<button type="button" class="icon-btn btn-grad-common btn-grad-12"
							onclick="window.open('organizationRMFileFilter', '_blank');"
							title="View Organizations as Relationship Manager">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<?php
								$orgCountRm = mysqli_fetch_assoc(mysqli_query($conn, "select count(*) as cnt from organization_master where relationship_manager='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' and status='1'"))['cnt'];
								echo $orgCountRm;
								?>
							</span>
							<span class="btn-text">Org RM</span>
						</button>

						<button type="button" class="icon-btn btn-grad-common btn-grad-14"
							onclick="window.open('upcomingOrganizationFileFilter', '_blank');"
							title="Upcoming Organizations">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<?php
								$upcomingOrgCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT count(*) as cnt FROM organization_master WHERE dedicated_manager='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' AND status='1' AND based_on_lead='Upcoming New'"))['cnt'];
								echo $upcomingOrgCount;
								?>
							</span>
							<span class="btn-text">Upcoming Org</span>
						</button>

						<button type="button" class="icon-btn btn-grad-common btn-grad-2"
							onclick="window.open('serviceUnderOrganization', '_blank');"
							title="এই Organization গুলোর Service ADD আছে">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<?php
								$countDistinctOrganizations = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT ss.organization_id) as cnt FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id WHERE om.status='1'  AND om.dedicated_manager ='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' AND om.organization_id NOT IN (SELECT DISTINCT organization_id FROM order_master WHERE create_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "')"))['cnt'];
								echo $countDistinctOrganizations;
								?>
							</span>
							<span class="btn-text">Has Service</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-13"
							onclick="window.open('orderUnderOrganization', '_blank');"
							title="এই Organization গুলোর Order ADD আছে">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<?php
								$countDistinctOrganizationsOrder = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(organization_id) as cnt FROM organization_master WHERE status='1' AND dedicated_manager ='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' AND organization_id IN (SELECT DISTINCT organization_id FROM order_master WHERE create_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "')"))['cnt'];
								echo $countDistinctOrganizationsOrder;
								?>
							</span>
							<span class="btn-text">Has Order</span>
						</button>

						<button type="button" class="icon-btn btn-grad-common btn-grad-3"
							onclick="window.open('serviceUnderNotOrganization', '_blank');"
							title="এই Organization গুলোর কোনো Service নেই">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<?php
								$countOrganizationsNoService = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(organization_id) as cnt FROM organization_master WHERE status='1' AND 	based_on_lead!='Upcoming New' AND dedicated_manager ='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' AND organization_id NOT IN (SELECT DISTINCT organization_id FROM service_subscribe) AND organization_id NOT IN (SELECT DISTINCT organization_id FROM order_master WHERE create_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "')"))['cnt'];
								echo $countOrganizationsNoService;
								?>
							</span>
							<span class="btn-text">No Service</span>
						</button>

						<button type="button" class="icon-btn btn-grad-common btn-grad-4"
							onclick="window.open('gstRegularFileFilter', '_blank');" title="View GST Regular Files">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<?php
								$countTotalGstFile = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(ss.service_id) as cnt FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1'  AND om.dedicated_manager = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' AND sg.id IN('1') AND om.organization_gst != '' AND om.organization_gst != 'NA'"))['cnt'];
								echo $countTotalGstFile;
								?>
							</span>
							<span class="btn-text">GST Regular</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-5"
							onclick="window.open('gstCompositionFileFilter', '_blank');"
							title="View GST Composition Files">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<?php
								$countTotalGstFile = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(ss.service_id) as cnt FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1'  AND om.dedicated_manager = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' AND sg.id IN('2')"))['cnt'];
								echo $countTotalGstFile;
								?>
							</span>
							<span class="btn-text">GST Comp.</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-6"
							onclick="window.open('companyFileFileter', '_blank');" title="View Company Files">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<?php
								$countTotalCompanyFile = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(ss.service_id) as cnt FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1' AND om.dedicated_manager = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' AND sg.id IN('6')"))['cnt'];
								echo $countTotalCompanyFile;
								?>
							</span>
							<span class="btn-text">Company File</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-7"
							onclick="window.open('itFileFileter', '_blank');" title="View IT Files">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<?php
								$countTotalItFile = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(ss.service_id) as cnt FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1' AND om.dedicated_manager = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' AND sg.id IN('3')"))['cnt'];
								echo $countTotalItFile;
								?>
							</span>
							<span class="btn-text">IT File</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-8"
							onclick="window.open('otherFileFilter', '_blank');" title="View Other Files">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<?php
								$countTotalCompanyFile = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(ss.service_id) as cnt FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1' AND om.dedicated_manager = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' AND sg.id IN('4','5','7','8','9','10','11')"))['cnt'];
								echo $countTotalCompanyFile;
								?>
							</span>
							<span class="btn-text">Others File</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-9"
							title="View Total Assigned Services">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<?php
								$countTotalAsignedService = mysqli_fetch_assoc(mysqli_query($conn, "select count(*) as cnt from service_subscribe_log where organization_id in (select organization_id from organization_master where dedicated_manager='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' and status = '1')"))['cnt'];
								echo "$countTotalAsignedService";
								?>
							</span>
							<span class="btn-text">Total Service</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-10"
							title="View Pending Services">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<?php
								$countPendingAsignedService = mysqli_fetch_assoc(mysqli_query($conn, "select count(*) as cnt from service_subscribe_log where status not in ('6') and organization_id in (select organization_id from organization_master where dedicated_manager='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' and status = '1')"))['cnt'];
								echo $countPendingAsignedService;
								?>
							</span>
							<span class="btn-text">Pending Srv</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-11"
							title="View Completed Services">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<?php
								$countDoneAsignedService = mysqli_fetch_assoc(mysqli_query($conn, "select count(*) as cnt from service_subscribe_log where status='6' and organization_id in (select organization_id from organization_master where dedicated_manager='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' and status = '1')"))['cnt'];
								echo $countDoneAsignedService;
								?>
							</span>
							<span class="btn-text">Done Srv</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-12"
							onclick="window.open('aboutOrganizationFile', '_blank');" title="About Organization Status">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<?php
								$currentMonth = date('Y-m');
								$orgCountPf = mysqli_fetch_assoc(mysqli_query($conn, "SELECT count(*) as cnt FROM organization_master WHERE (DATE_FORMAT(remark_modify_on, '%Y-%m') != '$currentMonth' OR remark_modify_on IS NULL) AND status = '1' AND dedicated_manager = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'"))['cnt'];
								echo $orgCountPf;
								?>
							</span>
							<span class="btn-text">About Org Status</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-13"
							onclick="window.open('employeeSalaryReport', '_blank');" title="Employee Salary Report">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<i class="fa-solid fa-file-invoice-dollar"></i>
							</span>
							<span class="btn-text">Salary Report</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-9"
							onclick="window.open('<?php echo $earningUrl; ?>', '_blank')">
							<i class="fa-solid fa-money-bill-trend-up"></i>
							<span class="btn-text">My Earning</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-10" data-toggle="modal"
							data-bs-toggle="modal" data-target="#activeEmployeeTodayModal"
							data-bs-target="#activeEmployeeTodayModal" title="Active Employees Today">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<?php
								$todayDateAttForCard = date("d/m/Y");
								$activeTodayCountQuery = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM master_attendance_punch_details a JOIN user_table u ON a.employee_id = u.user_id WHERE a.fetched_date = '$todayDateAttForCard' AND a.in_time IS NOT NULL AND a.in_time != '' AND (a.out_time IS NULL OR a.out_time = '') AND (a.inactive_start_time IS NULL OR a.inactive_start_time = '' OR (a.inactive_end_time IS NOT NULL AND a.inactive_end_time != '')) AND u.status = 'ACTIVE'");
								$activeTodayCountData = mysqli_fetch_assoc($activeTodayCountQuery);
								$activeTodayCountNum = $activeTodayCountData['cnt'] ?? 0;
								echo $activeTodayCountNum;
								?>
							</span>
							<span class="btn-text">Active Today</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-9"
							onclick="window.open('<?php echo $dueBillUrl; ?>', '_blank')">
							<i class="fa-solid fa-money-bill-trend-up"></i>
							<span class="btn-text">My Due Bills</span>
						</button>
						
					</div>
				</div>
			</div>
		</div>
		<div class="col-lg-4 col-12 mb-2">
			<div class="card chat-application h-100 mb-0" style="border: 1px solid rgba(0,0,0,0.125);">
				<div class="card-header text-black"
					style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
					<h4 class="card-title mb-0 text-black"><i class="fa-solid fa-bell mr-1"></i> Notifications</h4>
				</div>
				<div class="card-body p-0" style="overflow-y: auto;">
					<div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel" <?php if (!empty($pinnedButtons))
						echo 'style="display:none;"'; ?>>
						<div class="carousel-inner inner-item">
							<?php
							$selectNotification = mysqli_query($conn, "select push_notification_details.notification_id,push_notification_details.notification_image_name,push_notification_details.notification_title,push_notification_details.notification_date_time from push_notification_details JOIN push_notification_user_status on push_notification_user_status.notification_id=push_notification_details.notification_id where push_notification_user_status.notify_to='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' and push_notification_details.status='1' order by push_notification_details.notification_id desc limit 0,10");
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
												style="height: 380px; object-fit: contain; background-color: white;"
												alt="Notification Image">
											<?php
										} else {
											?>
											<img src="notificationFile/<?php echo $rowNotification['notification_image_name']; ?>"
												class="card-img-top"
												style="height: 380px; object-fit: contain; background-color: white;"
												alt="Notification Image">
											<?php
										}
										?>
										<div class="card-body px-3 py-0">
											<?php
											if (date("Y-m-d") < $limitDate) {
												?>
												<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">New</div>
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
					<div id="pinned-notifications-area" class="notification-grid" <?php if (empty($pinnedButtons)) {
						echo 'style="display:none; padding: 15px;"';
					} else
						echo 'style="padding: 15px; display: grid;"'; ?>>
						<?php
						foreach ($pinnedButtons as $id => $html) {
							if (strpos($html, 'serviceUnderNotOrganization') !== false) { // Adjust text for specific pinned button
								$html = preg_replace('/<span class="btn-text">.*?<\/span>/s', '<span class="btn-text">এই সমস্ত Client দের কোনো কাজ হয়নি। তাড়াতাড়ি কোনো না কোনো Service Add করতে হবে।</span><div style="font-size: 1rem; font-weight: normal; margin-top: 5px; color: #f8f9fa;">Click this Button</div>', $html);
							} else {
								$html = preg_replace('/<span class="btn-text">.*?<\/span>/s', '<span class="btn-text">এই Organization গুলো Update করতে হবে</span><div style="font-size: 1rem; font-weight: normal; margin-top: 5px; color: #f8f9fa;">Click this Button</div>', $html);
							}
							$html = preg_replace('/<span style="font-size[^>]*>.*?<\/span>/s', '<i class="fa-solid fa-circle-info"></i>', $html);
							echo $html;
						}
						?>
					</div>
				</div>
				<div class="card-footer bg-light text-center footer-card Dark-Back mt-auto" style="z-index: revert;">
					<a href="listNotification" class="btn btn-primary btn-sm"><i class="feather icon-navigation"></i>
						Read More</a>
				</div>
			</div>
		</div>
	</div>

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

	$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
	$selectUser = mysqli_query($conn, "SELECT * FROM user_table WHERE user_id='" . $userId . "'");

	if ($rowUser = mysqli_fetch_array($selectUser)) {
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

		$selectWorkNotCompleteDetails_period = mysqli_query($conn, "SELECT COUNT(DISTINCT wd.target_date) AS days_notcompleted_work FROM (SELECT target_date FROM lenspediamemes_work_details_table WHERE assign_to = '" . $userId . "' AND work_status_approval != '1' UNION SELECT target_date FROM lenspedia_work_details_table WHERE assign_to = '" . $userId . "' AND work_status_approval != '1' UNION SELECT target_date FROM purifylooks_work_details_table WHERE assign_to = '" . $userId . "' AND work_status_approval != '1' UNION SELECT target_date FROM lenstax_work_details_table WHERE assign_to = '" . $userId . "' AND work_status_approval != '1' UNION SELECT target_date FROM ticto_work_details_table WHERE assign_to = '" . $userId . "' AND work_status_approval != '1' UNION SELECT target_date FROM gaaoo_work_details_table WHERE assign_to = '" . $userId . "' AND work_status_approval != '1' UNION SELECT target_date FROM eveningdesk_work_details_table WHERE assign_to = '" . $userId . "' AND work_status_approval != '1' UNION SELECT target_date FROM revobin_work_details_table WHERE assign_to = '" . $userId . "' AND work_status_approval != '1' UNION SELECT target_date FROM solardharti_work_details_table WHERE assign_to = '" . $userId . "' AND work_status_approval != '1' UNION SELECT target_date FROM floorsathi_work_details_table WHERE assign_to = '" . $userId . "' AND work_status_approval != '1' UNION SELECT target_date FROM chakraplus_work_details_table WHERE assign_to = '" . $userId . "' AND work_status_approval != '1' UNION SELECT target_date FROM wheelslap_work_details_table WHERE assign_to = '" . $userId . "' AND work_status_approval != '1') AS wd JOIN master_attendance_punch_details ap ON wd.target_date = STR_TO_DATE(ap.fetched_date, '%d/%m/%Y') WHERE ap.employee_id = '" . $userId . "' AND ap.out_time IS NOT NULL AND wd.target_date BETWEEN '" . $startOfPeriodYmd . "' AND '" . $endOfPeriodYmd . "'");
		$rowWorkNotCompleteDetails_period = mysqli_fetch_array($selectWorkNotCompleteDetails_period);
		$totalNotWorkCompletedDays_period = $rowWorkNotCompleteDetails_period ? (int) $rowWorkNotCompleteDetails_period['days_notcompleted_work'] : 0;

		// --- Calculate Leave Balance ---
		$selectAttendanceCount = mysqli_query($conn, "SELECT * FROM user_attendance_count_details WHERE user_id='" . $userId . "' AND month='" . $prevMonthNum . "' AND year='" . $prevYear . "'");
		$rowAttendenceCount = mysqli_fetch_array($selectAttendanceCount);
		$previousMonthLeaveCount = $rowAttendenceCount ? (int) $rowAttendenceCount['present_leave_count'] : 0;

		$effectivePresentDays_period = $totalPresentDays_period - $totalNotWorkCompletedDays_period;
		$leavesTakenThisPeriod = $effectivePresentDays_period - $totalWorkingDays_period;
		$currentPeriodLeaveCount = $previousMonthLeaveCount + $leavesTakenThisPeriod;
	}
	?>

	<div class="row">
		<div class="col-lg-6 col-12 mb-2">
			<div class="card-content d-flex blink-animation mb-0">
				<div class="card-body text-center w-100 d-flex align-items-center justify-content-center"
					style="padding: 13px 5px; background-color: #d92323; border-radius: 8px; border: 1px solid #d92323; min-height: 65px;">
					<h4 class="mb-0" style="font-size: medium; color: #fff;">-৪ (-4) টির বেশি লিভ (Leave) থাকলে নতুন
						করে ছুটির আবেদন করা যাবে না।</h4>
				</div>
			</div>
		</div>

		<div class="col-lg-6 col-12 mb-2">
			<?php
			if ($currentPeriodLeaveCount > 0) {
				?>
				<div class="card text-white text-left blinking-div mb-0"
					style="background-image: linear-gradient(30deg, #9ed545ff, rgba(89, 255, 0, 0.8)); min-height: 65px;">
					<?php
			} else if ($currentPeriodLeaveCount < 0) {
				?>
						<div class="card text-white text-left blinking-div mb-0"
							style="background-image: linear-gradient(30deg, #d5456bff, rgba(255, 0, 0, 0.8)); min-height: 65px;">
						<?php
			} else {
				?>
							<div class="card text-white text-left blinking-div mb-0"
								style="background-image: linear-gradient(30deg, #c9d545ff, rgba(234, 255, 0, 0.8)); min-height: 65px;">
							<?php
			}
			?>
						<div class="card-content d-flex h-100">
							<div class="card-body text-center w-100 d-flex align-items-center justify-content-center"
								style="padding: 10px 5px; min-height: 65px;">
								<h4 class="mb-0" style="color: #fff; font-size: medium;">Leave Count till this date
									<?php echo $currentPeriodLeaveCount; ?>
								</h4>
							</div>
						</div>
					</div>
				</div>
			</div>
</section>
<!-- Grid Menu Panels -->
<div class="row" id="employee-report-grids">
	<!-- Activity & Attendance -->
	<div class="col-lg-6 col-12 d-flex">
		<div class="card flex-fill d-flex flex-column"
			style="box-shadow: 0 4px 24px 0 rgba(0,0,0,0.1); border-radius: 10px;">
			<div class="card-header" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
				<h4 class="card-title"><i class="fa-solid fa-users-gear text-primary mr-1"></i> Activity & Attendance
				</h4>
			</div>
			<div class="card-body flex-grow-1">
				<div class="icon-btn-grid">
					<button type="button" class="icon-btn btn-grad-common btn-grad-3"
						onclick="showEmployeeSection('card-assigned-work')">
						<i class="fa-solid fa-clipboard-list"></i>
						<span class="btn-text">Assigned Work</span>
					</button>
					<button type="button" class="icon-btn btn-grad-common btn-grad-1"
						onclick="showEmployeeSection('card-attendance-today')">
						<i class="fa-solid fa-calendar-day"></i>
						<span class="btn-text">Today's Attendance</span>
					</button>
					<button type="button" class="icon-btn btn-grad-common btn-grad-2"
						onclick="showEmployeeSection('card-attendance-7days')">
						<i class="fa-solid fa-calendar-week"></i>
						<span class="btn-text">7 Days Attendance</span>
					</button>
					<button type="button" class="icon-btn btn-grad-common btn-grad-5"
						onclick="window.open('dmOrganizationTable', '_blank')">
						<i class="fa-solid fa-building"></i>
						<span class="btn-text">View Organization</span>
					</button>
				</div>
			</div>
		</div>
	</div>

	<!-- Operations & Reports -->
	<div class="col-lg-6 col-12 d-flex">
		<div class="card flex-fill d-flex flex-column"
			style="box-shadow: 0 4px 24px 0 rgba(0,0,0,0.1); border-radius: 10px;">
			<div class="card-header" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
				<h4 class="card-title"><i class="fa-solid fa-chart-pie text-success mr-1"></i> Operations & Reports</h4>
			</div>
			<div class="card-body flex-grow-1">
				<div class="icon-btn-grid">
					<button type="button" class="icon-btn btn-grad-common btn-grad-4"
						onclick="showEmployeeSection('card-target-achievement')">
						<i class="fa-solid fa-bullseye"></i>
						<span class="btn-text">Target List</span>
					</button>
					<?php if (in_array($_SESSION['userDataLenstaxCrm']['user_role'], ['3', '4'])) { ?>
						<button type="button" class="icon-btn btn-grad-common btn-grad-5"
							onclick="showEmployeeSection('card-unfinished-services')">
							<i class="fa-solid fa-triangle-exclamation"></i>
							<span class="btn-text">Unfinished Services</span>
						</button>
					<?php } ?>
					<button type="button" class="icon-btn btn-grad-common btn-grad-6"
						onclick="showEmployeeSection('card-cash-transaction')">
						<i class="fa-solid fa-money-bill-wave"></i>
						<span class="btn-text">Cash Transaction</span>
					</button>
					<button type="button" class="icon-btn btn-grad-common btn-grad-7"
						onclick="showEmployeeSection('card-service-due-date')">
						<i class="fa-solid fa-clock"></i>
						<span class="btn-text">Service Due Date</span>
					</button>
					<!-- <button type="button" class="icon-btn btn-grad-common btn-grad-8"
						onclick="showEmployeeSection('card-employee-ledger')">
						<i class="fa-solid fa-file-invoice-dollar"></i>
						<span class="btn-text">Employee Ledger</span>
					</button> -->
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	function showEmployeeSection(sectionId) {
		$('.employee-section-card').hide();
		$('#' + sectionId).fadeIn(300);

		// Re-calculate textarea heights now that the section is visible on screen
		$('#' + sectionId).find('textarea').each(function () {
			if (typeof autoResizeTextarea === 'function') {
				autoResizeTextarea(this);
			}
		});

		setTimeout(function () {
			$('html, body').animate({ scrollTop: $('#' + sectionId).offset().top - 80 }, 500);
		}, 50);
	}
</script>

<div class="card employee-section-card" id="card-target-achievement" style="display:none;">
	<div class="card-header" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
		<h4 class="card-title"><i class="fa-solid fa-bullseye text-primary mr-1"></i> Target & Achievement List For -
			<?php echo date("F, Y") ?>
		</h4>
	</div>
	<div class="card-content">
		<div class="table-responsive mt-1">
			<table class="table table-bordered mb-0">
				<thead>
					<tr>
						<th>#</th>
						<th>From Organization</th>
						<th>From Upcoming Organization</th>
						<th>From Agent</th>
					</tr>
				</thead>
				<tbody class="dark-Text">
					<?php
					$totalAchivementAmountUser = 0;
					$totalAchivementAmountUserUpcoming = 0;
					$totalAchivementAmountUserAgent = 0;

					$selectMonthlyTarget = mysqli_query($conn, "select * from set_monthly_target where user_id='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' and target_year='" . date('Y') . "' and target_month='" . date('m') . "'");
					$rowMonthlyTarget = mysqli_fetch_array($selectMonthlyTarget);

					$currentMonthPrefix = date("Y-m") . "-%";
					$uid = $_SESSION['userDataLenstaxCrm']['user_id'];
					$res1 = mysqli_query($conn, "SELECT SUM(ipd.total_professional_fees) as total FROM invoice_payment_details ipd JOIN organization_master om ON ipd.organization_id = om.organization_id WHERE om.dedicated_manager='$uid' AND om.create_on < '" . date("Y-m") . "-06 00:00:00' AND ipd.payment_date LIKE '$currentMonthPrefix' AND ipd.paid_amount > 0");
					if ($r1 = mysqli_fetch_assoc($res1))
						$totalAchivementAmountUser += $r1['total'];

					$res2 = mysqli_query($conn, "SELECT SUM(ipd.total_professional_fees) as total FROM invoice_payment_details ipd JOIN organization_master om ON ipd.organization_id = om.organization_id WHERE om.dedicated_manager='$uid' AND om.create_on > '" . date("Y-m") . "-05 23:59:59' AND ipd.payment_date LIKE '$currentMonthPrefix' AND ipd.paid_amount > 0");
					if ($r2 = mysqli_fetch_assoc($res2))
						$totalAchivementAmountUserUpcoming += $r2['total'];

					$res3 = mysqli_query($conn, "SELECT SUM(income_amount) as total FROM agent_data_table WHERE user_id='$uid' AND invoice_date LIKE '$currentMonthPrefix'");
					if ($r3 = mysqli_fetch_assoc($res3))
						$totalAchivementAmountUserAgent += $r3['total'];
					?>
					<tr>
						<td>Target Set By Admin</td>
						<td><?php echo $rowMonthlyTarget['target_amount_by_admin_org']; ?></td>
						<td><?php echo $rowMonthlyTarget['target_amount_by_admin_upcoming_org']; ?></td>
						<td><?php echo $rowMonthlyTarget['target_amount_by_admin_agent']; ?></td>
					</tr>
					<tr>
						<td>Target Set By You</td>
						<td><a href="setMonthlyTargetEmployee"
								target="_blank"><?php echo $rowMonthlyTarget['target_amount_by_user_org']; ?></a>
						</td>
						<td><a href="setMonthlyTargetEmployee"
								target="_blank"><?php echo $rowMonthlyTarget['target_amount_by_user_upcoming_org']; ?></a>
						</td>
						<td><a href="setMonthlyTargetEmployee"
								target="_blank"><?php echo $rowMonthlyTarget['target_amount_by_user_agent']; ?></a>
						</td>
					</tr>
					<tr>
						<td>Achievement</td>
						<td><a href="reportCollectionForPreviousMonthOrganization?id=<?php echo $function->dataEncryption($_SESSION['userDataLenstaxCrm']['user_id']); ?>"
								target="_blank"><?php echo number_format($totalAchivementAmountUser, 2, ".", "") ?></a>
						</td>
						<td><a href="reportCollectionForPreviousMonthUpcomingOrganization?id=<?php echo $function->dataEncryption($_SESSION['userDataLenstaxCrm']['user_id']); ?>"
								target="_blank"><?php echo number_format($totalAchivementAmountUserUpcoming, 2, ".", "") ?></a>
						</td>
						<td><a href="reportCollectionForPreviousMonthAgent?id=<?php echo $function->dataEncryption($_SESSION['userDataLenstaxCrm']['user_id']); ?>"
								target="_blank"><?php echo number_format($totalAchivementAmountUserAgent, 2, ".", "") ?></a>
						</td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
</div>
<!-- Card and Notification -->

<script>
	document.addEventListener("DOMContentLoaded", function () {
		<?php if ($showModal): ?>
			document.getElementById('welcomeModal').classList.add('show');
			document.body.style.overflow = 'hidden'; // Prevent scrolling background

			// Automatically close the modal after 2 seconds
			setTimeout(closeWelcomeModal, 2000);
		<?php endif; ?>

		<?php if (in_array($_SESSION['userDataLenstaxCrm']['user_role'], ['3', '4', '15']) && $hasUnfinishedServices): ?>
			document.getElementById('unfinishedServicesModal').classList.add('show');
			document.body.style.overflow = 'hidden'; // Prevent scrolling background
		<?php endif; ?>

		// Close modal on ESC key press
		document.addEventListener('keydown', function(event) {
			if (event.key === "Escape") closeUnfinishedServicesModal();
		});

		// Add locked reason for empty tomorrow schedules and lock hints for unlocked ones
		document.querySelectorAll('textarea[id*="_Tmrw"]').forEach(function (el) {
			if (el.hasAttribute('readonly')) {
				if (el.value.trim() === '') {
					el.placeholder = el.placeholder || 'Locked. No update provided.';
					el.classList.add('locked-empty-reason');
				}
			} else {
				const lockMsg = 'Will lock at 10:00 PM';
				el.placeholder = lockMsg;
				el.classList.add('unlocked-lock-hint');
				el.addEventListener('focus', function () { this.placeholder = ''; });
				el.addEventListener('blur', function () { this.placeholder = lockMsg; });
			}
		});

		// Initialize auto-resize for all work textareas containing prepopulated data
		document.querySelectorAll('textarea[id^="slot"]').forEach(function (el) {
			autoResizeTextarea(el);
		});
	});

	function closeWelcomeModal() {
		const modal = document.getElementById('welcomeModal');
		// Check if the modal is currently shown to avoid unnecessary DOM manipulation
		if (modal.classList.contains('show')) {
			modal.classList.remove('show');
			document.body.style.overflow = ''; // Restore scrolling
		}
	}

	function closeUnfinishedServicesModal() {
		const modal = document.getElementById('unfinishedServicesModal');
		if (modal && modal.classList.contains('show')) {
			modal.classList.remove('show');
			// Only restore scrolling if the welcome modal is also not shown
			if (!document.getElementById('welcomeModal').classList.contains('show')) document.body.style.overflow = '';
		}
	}
</script>
<!-- <section id="headers">
<div class="row" id="table-contexual">
<div class="col-12">
	<div class="card border-danger"> 
		<div class="card-header">
			<h4 class="card-title">Hot List Details</h4>
		</div>
		<div class="card-content">
			<div class="card-body">
			<?php
			if ($_SESSION['userDataLenstaxCrm']['user_role'] == "7") {
				?>
				<button class="btn btn-danger mb-2" data-toggle="modal" data-target="#openModalHotListEntry"><i class="feather icon-plus"></i>&nbsp; Add new instruction</button>
				<div class="modal fade text-left" id="openModalHotListEntry" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
					<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h4 class="modal-title" id="myModalLabel17">Add new instruction</h4>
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
													<i class="feather icon-edit"></i>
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
			<?php
			}
			?>
				<div class="table-responsive"> 
					<table class="table zero-configuration" id="customer_table">
						<thead>
							<tr> 
								<th>#</th>
								<th>Employee Name</th>
								<th>Organization</th>
								<th>Perticuler</th>
								<th>Dead Line</th>
								<th>Assign By</th>
								<th></th>
							</tr>
						</thead>
						<tbody> 
						<?php
						$counterHotLinks = 1;
						$selectHotLinks = mysqli_query($conn, "select * from organization_hot_link_details where status='1' and assign_to='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' or assign_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' order by id desc");
						while ($rowHotLinks = mysqli_fetch_array($selectHotLinks)) {
							$selectUserAssignTo = mysqli_query($conn, "select * from user_table where user_id='" . $rowHotLinks['assign_to'] . "'");
							$rowUserAssignTo = mysqli_fetch_array($selectUserAssignTo);
							$selectUserAssignBy = mysqli_query($conn, "select * from user_table where user_id='" . $rowHotLinks['assign_by'] . "'");
							$rowUserAssignBy = mysqli_fetch_array($selectUserAssignBy);
							$selectOrganization = mysqli_query($conn, "select * from organization_master where organization_id='" . $rowHotLinks['organization_id'] . "'");
							$rowOrganization = mysqli_fetch_array($selectOrganization);

							if (date("Y-m-d") < $rowHotLinks['dead_line_date']) {
								echo '<tr class="table-success">';
							} else {
								echo '<tr class="table-danger">';
							}
							?>
								<td><?php echo $counterHotLinks; ?></td>
								<td><?php echo $rowUserAssignTo['first_name'] . " " . $rowUserAssignTo['middle_name'] . " " . $rowUserAssignTo['last_name']; ?></td>
								<td><?php echo $rowOrganization['organization_name']; ?></td>
								<td><?php echo $rowHotLinks['instruction_details']; ?></td>
								<td><?php echo $rowHotLinks['dead_line_date']; ?></td>
								<td><?php echo $rowUserAssignBy['first_name'] . " " . $rowUserAssignBy['middle_name'] . " " . $rowUserAssignBy['last_name']; ?></td>
								<td>
								<?php
								if ($rowHotLinks['assign_by'] == $_SESSION['userDataLenstaxCrm']['user_id']) {
									?>
									<a href="#" onclick="deleteHotListDetails(<?php echo $rowHotLinks['id']; ?>);"><i class="users-delete-icon feather icon-trash-2"></i></a>
								<?php
								} else {
									?>
									<input type="button" class="btn btn-danger" data-toggle="modal" data-target="#openModalHotListEntry<?php echo $counterHotLinks; ?>" value="Close">
									<div class="modal fade text-left" id="openModalHotListEntry<?php echo $counterHotLinks; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
										<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
											<div class="modal-content">
												<div class="modal-header">
													<h4 class="modal-title" id="myModalLabel17">Close instruction</h4>
													<button type="button" class="close" data-dismiss="modal" aria-label="Close">
														<span aria-hidden="true">&times;</span>
													</button>
												</div>
												<div class="modal-body">
													<div class="row">
														<div class="col-12">
															<div class="form-group">
																<label for="password-icon">Close Remarks</label>
																<div class="position-relative has-icon-left">
																	<input type="hidden" id="hotLinkId<?php echo $counterHotLinks; ?>" value="<?php echo $rowHotLinks['id']; ?>">
																	<textarea id="closeRemarksDetails<?php echo $counterHotLinks; ?>" class="form-control" name="contact-icon" placeholder="Close Remarks"></textarea>
																	<div class="form-control-position">
																		<i class="feather icon-edit"></i>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="modal-footer">
													<button type="button" onclick="closeHotLinkDetails(<?php echo $counterHotLinks; ?>);" id="submitHotLinkDetailsButton<?php echo $counterHotLinks; ?>" class="btn btn-primary mr-1 mb-1">Submit</button>
													<button style="display:none;" id="loadingSubmitHotLinkDetailsButton<?php echo $counterHotLinks; ?>" class="btn btn-danger mb-1" type="button" disabled>
														<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
														Loading...
													</button>
												</div>
											</div>
										</div>
									</div>
								<?php
								}
								?>
								</td>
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
	<div class="card border-danger"> 
		<div class="card-header">
			<h4 class="card-title">Request For Loan Service</h4>
		</div>
		<div class="card-content">
			<div class="card-body card-dashboard">
				<div class="table-responsive"> 
					<table class="table zero-configuration" id="customer_table">
						<thead>
							<tr class="table-primary">
								<th rowspan="2">Requisition Id</th>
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
						$selectPartnerRequest = mysqli_query($conn, "select * from partner_requisition_notification_details where dm_id='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'");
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
								?>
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
								<?php

								$selectCustomer = mysqli_query($conn, "select * from customer_master where customer_id='" . $rowPartnerRequest['customer_name'] . "'");
								$rowCustomer = mysqli_fetch_array($selectCustomer);
								?>
								<td><?php echo $rowPartnerRequest['customer_name'] ?></td>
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
</secltion> -->

<!-- Unfinished Service Profiles Organization -->
<?php if (in_array($_SESSION['userDataLenstaxCrm']['user_role'], ['3', '4','15'])) { ?>
	<div class="card employee-section-card" id="card-unfinished-services">
		<div class="card-header" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
			<h4 class="card-title"><i class="fa-solid fa-triangle-exclamation text-danger mr-1"></i> নিচের এই সমস্ত ক্লাইন্ট
				দের এই সার্ভিসগুলো করা হয়নি বা বাকি আছে</h4>
		</div>
		<div class="card-content">
			<div class="card-body">
				<section id="dashboard-unfinished-services">
					<?php // PHP logic moved to the top of the file ?>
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
											<td>
												<h4 class="mb-0">
													<span class="badge badge-pill badge-light-danger"><?php echo $msmeCount; ?></span>
												</h4>
											</td>
											<td>
												<button type="button" class="btn btn-sm btn-info"
													onclick="$('.dash-detail-card').not('#dashDetailedOrgList').hide(); $('#dashDetailedOrgList').toggle();">
													<i class="feather icon-eye"></i> View
												</button>
											</td>
										</tr>
										<tr>
											<td>2</td>
											<td><span class="font-weight-bold">TRADE LICENSE Pending</span></td>
											<td>
												<h4 class="mb-0">
													<span class="badge badge-pill badge-light-danger"><?php echo $tradeLicenseCount; ?></span>
												</h4>
											</td>
											<td>
												<button type="button" class="btn btn-sm btn-info"
													onclick="$('.dash-detail-card').not('#dashDetailedOrgListTrade').hide(); $('#dashDetailedOrgListTrade').toggle();">
													<i class="feather icon-eye"></i> View
												</button>
											</td>
										</tr>
										<tr>
											<td>3</td>
											<td><span class="font-weight-bold">P-TAX Pending</span></td>
											<td>
												<h4 class="mb-0">
													<span class="badge badge-pill badge-light-danger"><?php echo $ptaxCount; ?></span>
												</h4>
											</td>
											<td>
												<button type="button" class="btn btn-sm btn-info"
													onclick="$('.dash-detail-card').not('#dashDetailedOrgListPtax').hide(); $('#dashDetailedOrgListPtax').toggle();">
													<i class="feather icon-eye"></i> View
												</button>
											</td>
										</tr>
										<tr>
											<td>4</td>
											<td><span class="font-weight-bold">এই IT File গুলোর Fees বাকি আছে কেনো ? 2025-26 FY </span></td>
											<td>
												<h4 class="mb-0">
													<span class="badge badge-pill badge-light-danger"><?php echo $itFileCount; ?></span>
												</h4>
											</td>
											<td>
												<button type="button" class="btn btn-sm btn-info"
													onclick="$('.dash-detail-card').not('#dashDetailedOrgListItFile').hide(); $('#dashDetailedOrgListItFile').toggle();">
													<i class="feather icon-eye"></i> View
												</button>
											</td>
										</tr>
										<tr>
											<td>5</td>
											<td><span class="font-weight-bold">এই গুলোর IT File Add হয়নি কেনো ?</span></td>
											<td>
												<h4 class="mb-0">
													<span class="badge badge-pill badge-light-danger"><?php echo $itNotAddCount; ?></span>
												</h4>
											</td>
											<td>
												<button type="button" class="btn btn-sm btn-info"
													onclick="$('.dash-detail-card').not('#dashDetailedOrgListItFileNotAdd').hide(); $('#dashDetailedOrgListItFileNotAdd').toggle();">
													<i class="feather icon-eye"></i> View
												</button>
											</td>
										</tr>
									</tbody>
								</table>
							</div>

							<!-- Detailed List Card for MSME -->
							<div class="card mt-2 dash-detail-card border shadow-sm" id="dashDetailedOrgList"
								style="display:none;">
								<div class="card-header bg-light pb-1 pt-1">
									<h4 class="card-title" style="font-size:15px;">MSME Registration - Organizations List
									</h4>
								</div>
								<div class="card-content">
									<div class="table-responsive">
										<table class="table zero-configuration table-sm mb-0">
											<thead>
												<tr class="table-secondary">
													<th>Org ID</th>
													<th>Organization Name</th>
													<th>Action</th>
												</tr>
											</thead>
											<tbody>
												<?php if ($msmeCount > 0) {
													mysqli_data_seek($msmeResult, 0);
													while ($row = mysqli_fetch_array($msmeResult)) { ?>
														<tr>
															<td><?php echo $row['organization_id']; ?></td>
															<td><?php echo $row['organization_name']; ?></td>
															<td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($row['organization_id']); ?>"
																	target="_blank" class="btn btn-sm btn-info"><i
																		class="feather icon-eye"></i> View</a></td>
														</tr>
													<?php }
												} else {
													echo "<tr><td colspan='3' class='text-center'>No Data Found</td></tr>";
												} ?>
											</tbody>
										</table>
									</div>
								</div>
							</div>

							<!-- Detailed List Card for Trade License -->
							<div class="card mt-2 dash-detail-card border shadow-sm" id="dashDetailedOrgListTrade"
								style="display:none;">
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
													<th>Action</th>
												</tr>
											</thead>
											<tbody>
												<?php if ($tradeLicenseCount > 0) {
													mysqli_data_seek($tradeLicenseResult, 0);
													while ($row = mysqli_fetch_array($tradeLicenseResult)) { ?>
														<tr>
															<td><?php echo $row['organization_id']; ?></td>
															<td><?php echo $row['organization_name']; ?></td>
															<td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($row['organization_id']); ?>"
																	target="_blank" class="btn btn-sm btn-info"><i
																		class="feather icon-eye"></i> View</a></td>
														</tr>
													<?php }
												} else {
													echo "<tr><td colspan='3' class='text-center'>No Data Found</td></tr>";
												} ?>
											</tbody>
										</table>
									</div>
								</div>
							</div>

							<!-- Detailed List Card for P-TAX -->
							<div class="card mt-2 dash-detail-card border shadow-sm" id="dashDetailedOrgListPtax"
								style="display:none;">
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
													<th>Action</th>
												</tr>
											</thead>
											<tbody>
												<?php if ($ptaxCount > 0) {
													mysqli_data_seek($ptaxResult, 0);
													while ($row = mysqli_fetch_array($ptaxResult)) { ?>
														<tr>
															<td><?php echo $row['organization_id']; ?></td>
															<td><?php echo $row['organization_name']; ?></td>
															<td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($row['organization_id']); ?>"
																	target="_blank" class="btn btn-sm btn-info"><i
																		class="feather icon-eye"></i> View</a></td>
														</tr>
													<?php }
												} else {
													echo "<tr><td colspan='3' class='text-center'>No Data Found</td></tr>";
												} ?>
											</tbody>
										</table>
									</div>
								</div>
							</div>

							<!-- Detailed List Card for IT File Pending -->
							<div class="card mt-2 dash-detail-card border shadow-sm" id="dashDetailedOrgListItFile"
								style="display:none;">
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
													<th>Action</th>
												</tr>
											</thead>
											<tbody>
												<?php if ($itFileCount > 0) {
													foreach ($itFilePendingOrgs as $row) { ?>
														<tr>
															<td><?php echo $row['organization_id']; ?></td>
															<td><?php echo $row['organization_name']; ?></td>
															<td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($row['organization_id']); ?>"
																	target="_blank" class="btn btn-sm btn-info"><i
																		class="feather icon-eye"></i> View</a></td>
														</tr>
													<?php }
												} else {
													echo "<tr><td colspan='3' class='text-center'>No Data Found</td></tr>";
												} ?>
											</tbody>
										</table>
									</div>
								</div>
							</div>

							<!-- Detailed List Card for IT File Not Add -->
							<div class="card mt-2 dash-detail-card border shadow-sm" id="dashDetailedOrgListItFileNotAdd"
								style="display:none;">
								<div class="card-header bg-light pb-1 pt-1">
									<h4 class="card-title" style="font-size:15px;">IT File Not Add - Organizations List</h4>
								</div>
								<div class="card-content">
									<div class="table-responsive">
										<table class="table zero-configuration table-sm mb-0">
											<thead>
												<tr class="table-secondary">
													<th>Org ID</th>
													<th>Organization Name</th>
													<th>Action</th>
												</tr>
											</thead>
											<tbody>
												<?php if ($itNotAddCount > 0) {
													foreach ($itNotAddOrgs as $row) { ?>
														<tr>
															<td><?php echo $row['organization_id']; ?></td>
															<td><?php echo $row['organization_name']; ?></td>
															<td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($row['organization_id']); ?>"
																	target="_blank" class="btn btn-sm btn-info"><i
																		class="feather icon-eye"></i> View</a></td>
														</tr>
													<?php }
												} else {
													echo "<tr><td colspan='3' class='text-center'>No Data Found</td></tr>";
												} ?>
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
<?php } ?>
<!-- Unfinished Service Profiles Organization -->

<!-- Unfinished Services Modal -->
<?php if (in_array($_SESSION['userDataLenstaxCrm']['user_role'], ['3', '4', '15'])) { ?>
	<div id="unfinishedServicesModal" class="unfinished-services-modal-overlay">
		<div class="unfinished-services-modal-content">
			<button class="welcome-modal-close" onclick="closeUnfinishedServicesModal()">&times;</button>
			<div class="card employee-section-card mb-0" id="card-unfinished-services-modal-copy">
				<div class="card-header" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
					<h4 class="card-title"><i class="fa-solid fa-triangle-exclamation text-danger mr-1"></i> নিচের এই সমস্ত ক্লাইন্ট
						দের এই সার্ভিসগুলো করা হয়নি বা বাকি আছে</h4>
				</div>
				<div class="card-content">
					<div class="card-body">
						<section id="dashboard-unfinished-services-modal-copy">
							<?php if ($hasUnfinishedServices): ?>
								<div class="row">
									<div class="col-12">
										<div class="table-responsive">
											<table class="table table-bordered text-center mb-0">
												<thead>
													<tr class="table-primary">
														<th>Sl No</th>
														<th>Service Name</th>
														<th>Count</th>
													</tr>
												</thead>
												<tbody>
													<?php if ($msmeCount > 0): ?>
													<tr>
														<td>1</td>
														<td><span class="font-weight-bold">MSME Registration Pending</span></td>
														<td>
															<h4 class="mb-0" style="cursor: pointer;"
																onclick="closeUnfinishedServicesModal(); $('.dash-detail-card').not('#dashDetailedOrgList').hide(); $('#dashDetailedOrgList').toggle(); showEmployeeSection('card-unfinished-services');">
																<span class="badge badge-pill badge-light-danger"><?php echo $msmeCount; ?></span>
															</h4>
														</td>
													</tr>
													<?php endif; ?>
													<?php if ($tradeLicenseCount > 0): ?>
													<tr>
														<td>2</td>
														<td><span class="font-weight-bold">TRADE LICENSE Pending</span></td>
														<td>
															<h4 class="mb-0" style="cursor: pointer;"
																onclick="closeUnfinishedServicesModal(); $('.dash-detail-card').not('#dashDetailedOrgListTrade').hide(); $('#dashDetailedOrgListTrade').toggle(); showEmployeeSection('card-unfinished-services');">
																<span class="badge badge-pill badge-light-danger"><?php echo $tradeLicenseCount; ?></span>
															</h4>
														</td>
													</tr>
													<?php endif; ?>
													<?php if ($ptaxCount > 0): ?>
													<tr>
														<td>3</td>
														<td><span class="font-weight-bold">P-TAX Pending</span></td>
														<td>
															<h4 class="mb-0" style="cursor: pointer;"
																onclick="closeUnfinishedServicesModal(); $('.dash-detail-card').not('#dashDetailedOrgListPtax').hide(); $('#dashDetailedOrgListPtax').toggle(); showEmployeeSection('card-unfinished-services');">
																<span class="badge badge-pill badge-light-danger"><?php echo $ptaxCount; ?></span>
															</h4>
														</td>
													</tr>
													<?php endif; ?>
													<?php if ($itFileCount > 0): ?>
													<tr>
														<td>4</td>
														<td><span class="font-weight-bold">এই IT File গুলোর Fees বাকি আছে কেনো ? 2025-26 FY </span></td>
														<td>
															<h4 class="mb-0" style="cursor: pointer;"
																onclick="closeUnfinishedServicesModal(); $('.dash-detail-card').not('#dashDetailedOrgListItFile').hide(); $('#dashDetailedOrgListItFile').toggle(); showEmployeeSection('card-unfinished-services');">
																<span class="badge badge-pill badge-light-danger"><?php echo $itFileCount; ?></span>
															</h4>
														</td>
													</tr>
													<?php endif; ?>
													<?php if ($itNotAddCount > 0): ?>
													<tr>
														<td>5</td>
														<td><span class="font-weight-bold">এই গুলোর IT File Add হয়নি কেনো ?</span></td>
														<td>
															<h4 class="mb-0" style="cursor: pointer;"
																onclick="closeUnfinishedServicesModal(); $('.dash-detail-card').not('#dashDetailedOrgListItFileNotAdd').hide(); $('#dashDetailedOrgListItFileNotAdd').toggle(); showEmployeeSection('card-unfinished-services');">
																<span class="badge badge-pill badge-light-danger"><?php echo $itNotAddCount; ?></span>
															</h4>
														</td>
													</tr>
													<?php endif; ?>
												</tbody>
											</table>
										</div>
									</div>
								</div>
							<?php else: ?>
								<div class="text-center p-2">
									<h5 class="text-success"><i class="fa-solid fa-check-circle"></i> Great job! No unfinished services found.</h5>
								</div>
							<?php endif; ?>
						</section>
					</div>
				</div>
				<div class="card-footer bg-transparent text-center py-1"
					style="border-top: 1px solid rgba(0,0,0,0.05);">
					<button type="button" class="btn btn-danger" onclick="closeUnfinishedServicesModal()">
						<i class="feather icon-x"></i> Close
					</button>
				</div>
			</div>
		</div>
	</div>
<?php } ?>

<!-- Attendance -->
<div class="card employee-section-card" id="card-attendance-today" style="display:none;">
	<div class="card-header" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
		<h4 class="card-title"><i class="fa-solid fa-calendar-day text-success mr-1"></i> Attendence of -
			<?php echo date("d F, Y") ?>
		</h4>
	</div>
	<div class="card-content">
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
											<span class="badge badge-pill badge-light-danger">No Intime given</span> |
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
												<th>Break Start Time</th>
												<th>Break End Time</th>
												<th>Outtime</th>
												<th>Rest Overtime</th>
												<th>Previous Month Leave Count</th>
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

											$selectuser = mysqli_query($conn, "select * from user_table where status='ACTIVE' and user_id='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'");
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

												$selectWorkNotCompleteDetails = mysqli_query($conn, "SELECT COUNT(*) AS days_notcompleted_work FROM (SELECT DISTINCT target_date FROM lenspediamemes_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM lenspedia_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM stonechips_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM purifylooks_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM lenstax_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM ticto_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM gaaoo_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM eveningdesk_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM revobin_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM solardharti_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM floorsathi_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM chakraplus_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM wheelslap_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1') AS notcompleted_days WHERE target_date = '" . $date . "'");
												$rowWorkNotCompleteDetails = mysqli_fetch_array($selectWorkNotCompleteDetails);

												if (mysqli_num_rows($selectAttendancePunchDetails) == 0) {
													?>
													<tr class="table-danger"
														onclick="window.open('reportAttendenceMonthWise?month=<?php echo $function->dataEncryption($currentMonth) ?>&year=<?php echo $function->dataEncryption($currentYear) ?>&userid=<?php echo $function->dataEncryption($userid) ?>', '_blank');"
														style="cursor:pointer;">
														<?php
												} else if ($rowAttendencePunchDetails['out_time'] != null && $rowAttendencePunchDetails['in_time'] >= '11:00' & $rowAttendencePunchDetails['in_time'] <= '12:00' && $rowAttendencePunchDetails['work_time'] < '09:00') {
													?>
														<tr class="table-danger"
															onclick="window.open('reportAttendenceMonthWise?month=<?php echo $function->dataEncryption($currentMonth) ?>&year=<?php echo $function->dataEncryption($currentYear) ?>&userid=<?php echo $function->dataEncryption($userid) ?>', '_blank');"
															style="cursor:pointer;">
														<?php
												} else if ($rowAttendencePunchDetails['out_time'] == null && $rowWorkNotCompleteDetails['days_notcompleted_work'] > 0) {
													?>
															<tr class="table-warning"
																onclick="window.open('reportAttendenceMonthWise?month=<?php echo $function->dataEncryption($currentMonth) ?>&year=<?php echo $function->dataEncryption($currentYear) ?>&userid=<?php echo $function->dataEncryption($userid) ?>', '_blank');"
																style="cursor:pointer;">
														<?php
												} else if ($rowAttendencePunchDetails['out_time'] == null && $rowWorkNotCompleteDetails['days_notcompleted_work'] == 0) {
													?>
																<tr class="table-info"
																	onclick="window.open('reportAttendenceMonthWise?month=<?php echo $function->dataEncryption($currentMonth) ?>&year=<?php echo $function->dataEncryption($currentYear) ?>&userid=<?php echo $function->dataEncryption($userid) ?>', '_blank');"
																	style="cursor:pointer;">
														<?php
												} else if (mysqli_num_rows($selectAttendancePunchDetails) > 0 && $rowAttendencePunchDetails['out_time'] != null && $rowAttendencePunchDetails['work_time'] >= '08:00' && $rowWorkNotCompleteDetails['days_notcompleted_work'] == 0) {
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
													<td><?php echo $rowAttendencePunchDetails['inactive_start_time'] ?? ''; ?>
													</td>
													<td><?php echo $rowAttendencePunchDetails['inactive_end_time'] ?? ''; ?>
													</td>
													<td><?php echo $rowAttendencePunchDetails['out_time']; ?></td>
													<td><?php echo (int) $hours . " hours " . (int) $minutes . " minutes"; ?>
													</td>
													<td><?php echo $previousMonthLeaveCount; ?></td>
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
<!-- 7 Day Attendance -->
<div class="card employee-section-card" id="card-attendance-7days" style="display:none;">
	<div class="card-header" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
		<?php
		$selectuser = mysqli_query($conn, "select * from user_table where status='ACTIVE' and user_id='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'");
		$rowUser = mysqli_fetch_array($selectuser);

		$userid = $rowUser['user_id'];
		$userName = $rowUser['first_name'] . " " . $rowUser['middle_name'] . " " . $rowUser['last_name'];
		?>
		<h4 class="card-title"><i class="fa-solid fa-calendar-week text-info mr-1"></i> Attendance of <b
				class="text-info"><?php echo $userName; ?></b> from <b
				class="text-info"><?php echo date('d-m-Y', strtotime('-6 days')); ?></b> to <b
				class="text-info"><?php echo date('d-m-Y'); ?></b></h4>
	</div>
	<div class="card-content">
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
												not completed</span> |
											<span class="badge badge-pill badge-light-success">Intime and out time given
												and Assigned work completed</span>
										</p>
									</div>
									<table class="table table-bordered mb-0">
										<thead>
											<tr class="table-primary">
												<th>Date</th> <!-- New column -->
												<th>Intime</th>
												<th>Break Start Time</th>
												<th>Break End Time</th>
												<th>Outtime</th>
												<th>Absent/Pesent</th>
												<th>Reason</th>
											</tr>
										</thead>
										<tbody>
											<?php
											$attendenceCounter = 1;
											$totalOverTime = 0;

											$previousMonth = date('m', strtotime('first day of last month'));
											$previousYear = date('Y', strtotime('first day of last month'));
											$currentMonth = date('m');
											$currentYear = date('Y');

											$selectOverTime = mysqli_query($conn, "SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(rest_over_time))) as totalOverTime FROM master_attendance_punch_details WHERE employee_id='" . $rowUser['user_id'] . "'");
											$rowOverTime = mysqli_fetch_array($selectOverTime);
											$totalOverTime = $rowOverTime['totalOverTime'];

											if ($totalOverTime != Null && $totalOverTime != '') {
												list($hours, $minutes) = explode(":", $totalOverTime);
											} else {
												$hours = 0;
												$minutes = 0;
											}

											for ($i = 6; $i >= 0; $i--) {
												$newDate = date('Y-m-d', strtotime("-$i days"));
												$formattedDate = date("d/m/Y", strtotime($newDate));

												$selectAttendancePunchDetails = mysqli_query($conn, "select * from master_attendance_punch_details where employee_id='" . $rowUser['user_id'] . "' and fetched_date='" . $formattedDate . "'");

												$rowAttendencePunchDetails = null;
												$inTime = '';
												$outTime = '';
												$breakStartTime = '';
												$breakEndTime = '';

												if (mysqli_num_rows($selectAttendancePunchDetails) > 0) {
													$rowAttendencePunchDetails = mysqli_fetch_array($selectAttendancePunchDetails);
													$inTime = $rowAttendencePunchDetails['in_time'];
													$outTime = $rowAttendencePunchDetails['out_time'];
													$breakStartTime = $rowAttendencePunchDetails['inactive_start_time'];
													$breakEndTime = $rowAttendencePunchDetails['inactive_end_time'];
												}

												$selectWorkNotCompleteDetails = mysqli_query($conn, "SELECT COUNT(*) AS days_notcompleted_work FROM (SELECT DISTINCT target_date FROM lenspediamemes_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM lenspedia_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM purifylooks_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM lenstax_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM ticto_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM gaaoo_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM eveningdesk_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM revobin_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM solardharti_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM floorsathi_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM chakraplus_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM wheelslap_work_details_table WHERE assign_to = '" . $userid . "' AND work_status_approval != '1') AS notcompleted_days WHERE target_date = '" . $newDate . "'");
												$rowWorkNotCompleteDetails = mysqli_fetch_array($selectWorkNotCompleteDetails);

												$selectWorkPendingDetails = mysqli_query($conn, "SELECT COUNT(*) AS days_pending_work FROM (SELECT DISTINCT target_date FROM lenspediamemes_work_details_table WHERE assign_to = '" . $userid . "' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM lenspedia_work_details_table WHERE assign_to = '" . $userid . "' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM purifylooks_work_details_table WHERE assign_to = '" . $userid . "' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM lenstax_work_details_table WHERE assign_to = '" . $userid . "' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM ticto_work_details_table WHERE assign_to = '" . $userid . "' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM gaaoo_work_details_table WHERE assign_to = '" . $userid . "' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM eveningdesk_work_details_table WHERE assign_to = '" . $userid . "' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM revobin_work_details_table WHERE assign_to = '" . $userid . "' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM solardharti_work_details_table WHERE assign_to = '" . $userid . "' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM floorsathi_work_details_table WHERE assign_to = '" . $userid . "' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM chakraplus_work_details_table WHERE assign_to = '" . $userid . "' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM wheelslap_work_details_table WHERE assign_to = '" . $userid . "' AND work_status = '1' AND work_status_approval = '0') AS pending_days WHERE target_date = '" . $newDate . "'");
												$rowWorkPendingDetails = mysqli_fetch_array($selectWorkPendingDetails);

												if (mysqli_num_rows($selectAttendancePunchDetails) == 0) {
													$rowClass = "table-danger";
													$paName = "Absent";
													$paReason = "No intime punch";
												} else {
													if (!empty($rowAttendencePunchDetails['out_time']) && $rowAttendencePunchDetails['work_time'] < '08:00') {
														$rowClass = "table-danger";
														$paName = "Absent";
														$paReason = "No out time punch or Work hour less than 8 hours";
													} else if (!empty($rowAttendencePunchDetails['out_time']) && $rowWorkNotCompleteDetails['days_notcompleted_work'] > 0 && $rowWorkPendingDetails['days_pending_work'] == 0) {
														$rowClass = "table-danger";
														$paName = "Absent";
														$paReason = "No out time punch or Assign work rejected by system";
													} else if (!empty($rowAttendencePunchDetails['out_time']) && $rowWorkPendingDetails['days_pending_work'] > 0) {
														$rowClass = "table-warning";
														$paName = "Pending";
														$paReason = "Work Approval pending by system";
													} else if ($rowAttendencePunchDetails['out_time'] == null && $rowWorkNotCompleteDetails['days_notcompleted_work'] > 0 && $rowWorkPendingDetails['days_pending_work'] > 0) {
														$rowClass = "table-warning";
														$paName = "Pending";
														$paReason = "Out time not Punched and Work approval is pending from system's side";
													} else if ($rowAttendencePunchDetails['out_time'] == null && $rowWorkNotCompleteDetails['days_notcompleted_work'] > 0 && $rowWorkPendingDetails['days_pending_work'] == 0) {
														$rowClass = "table-warning";
														$paName = "Pending";
														$paReason = "Work submission is pending from employee's side";
													} else if ($rowAttendencePunchDetails['out_time'] == null && $rowWorkNotCompleteDetails['days_notcompleted_work'] == 0) {
														$rowClass = "table-info";
														$paName = "Pending";
														$paReason = "Out time not punched";
													} else if ($rowAttendencePunchDetails['out_time'] != null && $rowAttendencePunchDetails['in_time'] >= '11:00' && $rowAttendencePunchDetails['in_time'] <= '12:00' && $rowAttendencePunchDetails['work_time'] < '09:00') {
														$rowClass = "table-danger";
														$paName = "Absent";
														$paReason = "No out time punch or Work hour less than 8 hours";
													} else if (mysqli_num_rows($selectAttendancePunchDetails) > 0 && $rowAttendencePunchDetails['out_time'] != null && $rowAttendencePunchDetails['work_time'] >= '08:00' && $rowWorkNotCompleteDetails['days_notcompleted_work'] == 0) {
														$rowClass = "table-success";
														$paName = "Present";
														$paReason = "Intime and Out time punch successfully and Assign work approved successfully by system"; // completed
													}
												}
												?>
												<tr class="<?php echo $rowClass; ?>"
													onclick="window.open('reportAttendenceMonthWise?month=<?php echo $function->dataEncryption($currentMonth) ?>&year=<?php echo $function->dataEncryption($currentYear) ?>&userid=<?php echo $function->dataEncryption($userid) ?>', '_blank');"
													style="cursor:pointer;">
													<td><?php echo date('d-m-Y', strtotime($newDate)); ?></td>
													<td><?php echo $inTime; ?></td>
													<td><?php echo $breakStartTime; ?></td>
													<td><?php echo $breakEndTime; ?></td>
													<td><?php echo $outTime; ?></td>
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
<!-- 7 Day Attendance -->
<!-- Lenstax Assign Work -->
<div class="card employee-section-card" id="card-assigned-work" style="display:none;">
	<div class="card-header" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
		<h4 class="card-title"><i class="fa-solid fa-clipboard-list text-warning mr-1"></i> Lenstax's Assigned Work of -
			<?php echo date("d F, Y") ?>
		</h4>
	</div>
	<div class="card-content">
		<div class="card-body">
			<section id="dashboard-ecommerce">
				<div class="row">
					<div class="col-12">
						<div class="card">
							<div class="card-content">
								<div class="table-responsive mt-1">
									<div class="color-indicator mb-2 p-1"
										style="background: rgba(0,0,0,0.02); border-radius: 8px; border: 1px solid rgba(0,0,0,0.05);">
										<p class="mb-0"><strong>Color Legend:</strong>
											<span class="badge badge-pill badge-light-info ml-50">Lenstax</span>
											<span class="badge badge-pill badge-light-warning ml-50">Lenspedia</span>
											<span
												class="badge badge-pill badge-light-danger ml-50">Lenspediamemes</span>
											<span class="badge badge-pill badge-light-success ml-50">Purifylooks</span>
											<span class="badge badge-pill badge-light-primary ml-50">Ticto</span>
											<span class="badge badge-pill badge-light-tanmoy ml-50"
												style="color: #aa00cc; background-color: #f6d0ff;">Gaaoo</span>
											<span class="badge badge-pill badge-light-tanmoy ml-50"
												style="color: #46435f0a; background-color: #f9f7fa;">Stonechips</span>
											<span
												class="badge badge-pill badge-light-secondary ml-50">Eveningdesk</span>
											<span class="badge badge-pill badge-light-info ml-50">Revobin</span>
											<span class="badge badge-pill badge-light-light ml-50">Solardharti</span>
											<span class="badge badge-pill badge-light-danger ml-50">Floorsathi</span>
											<span class="badge badge-pill badge-light-success ml-50">Chakraplus</span>
											<span class="badge badge-pill badge-light-primary ml-50">Wheelslap</span>
										</p>
									</div>
									<table class="table assigned-work-table mb-0">
										<thead>
											<tr>
												<th>Details</th>
												<th>Target Date</th>
												<th>Work Assign For</th>
												<th>Work Details (Given by Admin)</th>
												<th>Today's Schedule (Submitted Yesterday)</th>
												<th>Work Details (Updated by System)</th>
												<th>Work Details (Updated by Employee)</th>
												<th>Work Schedule for Tomorrow</th>
												<th>Status of the Work (Updated by User)</th>
												<th>Status change (by Employee) date</th>
											</tr>
										</thead>
										<tbody>
											<?php
											if (!function_exists('parseWorkSlots')) {
												function parseWorkSlots($row, $field = 'work_details_by_employee')
												{
													$slots = ['slot1' => '', 'slot2' => '', 'slot3' => '', 'slot4' => '', 'slot5' => ''];

													// Prefer populated slot columns while preserving legacy combined text.
													$overlayStoredSlots = function ($parsed) use ($row, $field) {
													    if ($field === 'work_details_by_employee') {
													        for ($i = 1; $i <= 5; $i++) {
													            $key = 'work_slot_' . $i;
													            if (isset($row[$key]) && trim((string)$row[$key]) !== '') {
													                $parsed['slot' . $i] = (string)$row[$key];
													            }
													        }
													    }
													    return $parsed;
													};
													$text = isset($row['work_details_by_employee']) ? $row['work_details_by_employee'] : '';
													$text = isset($row[$field]) ? $row[$field] : '';
													$text = trim($text);
													if (empty($text))
														return $overlayStoredSlots($slots);

													$s1 = "1st 2 Hours: ";
													$s2 = "2nd 2 Hours: ";
													$s3 = "3rd 2 Hours: ";
													$s4 = "4th 2 Hours: ";
													$s5 = "Final Summary: ";

													$pos1 = strpos($text, $s1);
													$pos2 = strpos($text, $s2);
													$pos3 = strpos($text, $s3);
													$pos4 = strpos($text, $s4);
													$pos5 = strpos($text, $s5);

													if ($pos1 === false && $pos2 === false && $pos3 === false && $pos4 === false && $pos5 === false) {
														$slots['slot1'] = $text;
														return $overlayStoredSlots($slots);
													}

													$getPart = function ($startStr, $nextPos, $text) {
														$startPos = strpos($text, $startStr);
														if ($startPos === false)
															return '';
														$startPos += strlen($startStr);
														$val = ($nextPos === false) ? substr($text, $startPos) : substr($text, $startPos, $nextPos - $startPos);
														// Trim whitespace and the new slash separator
														return trim($val, " / \n\r\t");
													};

													$slots['slot1'] = $getPart($s1, $pos2 !== false ? $pos2 : ($pos3 !== false ? $pos3 : ($pos4 !== false ? $pos4 : ($pos5 !== false ? $pos5 : false))), $text);
													$slots['slot2'] = $getPart($s2, $pos3 !== false ? $pos3 : ($pos4 !== false ? $pos4 : ($pos5 !== false ? $pos5 : false)), $text);
													$slots['slot3'] = $getPart($s3, $pos4 !== false ? $pos4 : ($pos5 !== false ? $pos5 : false), $text);
													$slots['slot4'] = $getPart($s4, $pos5 !== false ? $pos5 : false, $text);
													$slots['slot5'] = $getPart($s5, false, $text);

													return $overlayStoredSlots($slots);
												}
											}

											if (!function_exists('renderWorkSlot')) {
												function renderWorkSlot($platform, $slotNum, $label, $counter, $value, $approvalStatus, $isLocked, $reason = '', $lockTime = '')
												{
													$borderColor = '#ff9f43';
													$titleColor = 'text-warning';
													$statusBadge = ' <span class="badge badge-sm badge-warning" style="font-size: 10px;">Pending</span>';

													if ($approvalStatus == '1') {
														$statusBadge = ' <span class="badge badge-sm badge-success" style="font-size: 10px;">Approved</span>';
														$borderColor = '#28c76f';
														$titleColor = 'text-success';
													} elseif ($approvalStatus == '2') {
														$statusBadge = ' <span class="badge badge-sm badge-danger" style="font-size: 10px;">Rejected</span>';
														$borderColor = '#ea5455';
														$titleColor = 'text-danger';
														if (!empty($reason)) {
															$statusBadge .= '<div class="mt-25 text-danger" style="font-size:10px; text-align:right;">Reason: ' . htmlspecialchars($reason) . '</div>';
														}
													}

													$html = '<div class="mb-1 p-1 rounded shadow-sm" style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid ' . $borderColor . ';">
																		<div class="d-flex justify-content-between align-items-center mb-50" style="border-bottom: 1px solid #f1f5f9; padding-bottom: 6px;">
																			<span class="' . $titleColor . ' font-weight-bolder" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">' . $label . '</span>
																			<div class="text-right">' . $statusBadge . '</div>
																		</div>';

													if ($approvalStatus == '1' || $approvalStatus == '2') {
														$html .= '<div class="text-dark mt-50" style="font-size: 13px; line-height: 1.5; white-space: pre-wrap;">' . htmlspecialchars($value) . '</div>';
														$html .= '<input type="hidden" id="slot' . $slotNum . '_' . $platform . $counter . '" value="' . htmlspecialchars($value) . '">';
													} else {
														$isReadOnly = $isLocked;
														$rows = ($slotNum == 5) ? '2' : '1';

														$placeholder = '';
														$extraClass = '';
														if ($isLocked == 'readonly') {
															if ($lockTime === 'No in-time punch') {
																$placeholder = 'placeholder="Locked. No in-time punch."';
															} else {
																$placeholder = 'placeholder="Locked at ' . $lockTime . '. No update provided."';
															}
														} elseif (!empty($lockTime)) {
															$placeholder = 'placeholder="Will lock at ' . $lockTime . '" onfocus="this.placeholder=\'\'" onblur="this.placeholder=\'Will lock at ' . $lockTime . '\'"';
															$extraClass = 'unlocked-lock-hint';
														}

														$html .= '<textarea class="form-control mt-50 ' . ($isLocked == 'readonly' && empty(trim($value)) ? 'locked-empty-reason' : $extraClass) . '" id="slot' . $slotNum . '_' . $platform . $counter . '" rows="' . $rows . '" style="font-size: 13px; line-height: 1.5; border: 1px solid #e2e8f0; border-radius: 4px; padding: 6px; box-shadow: inset 0 1px 2px rgba(0,0,0,0.05); overflow: hidden; resize: none;" oninput="autoResizeTextarea(this); compileWorkDetails(\'' . $platform . '\', \'' . $counter . '\')" ' . $isReadOnly . ' ' . $placeholder . '>' . htmlspecialchars($value) . '</textarea>';
													}

													$html .= '</div>';
													return $html;
												}
											}

											if (!function_exists('renderTomorrowWorkSlot')) {
												function renderTomorrowWorkSlot($platform, $slotNum, $label, $counter, $value, $isLocked)
												{
													$borderColor = '#0ea5e9'; // Blue for tomorrow
													$titleColor = 'text-info';

													$html = '<div class="mb-1 p-1 rounded shadow-sm" style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid ' . $borderColor . ';">
																		<div class="d-flex justify-content-between align-items-center mb-50" style="border-bottom: 1px solid #f1f5f9; padding-bottom: 6px;">
																			<span class="' . $titleColor . ' font-weight-bolder" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">' . $label . '</span>
																		</div>';

													$rows = ($slotNum == 5) ? '2' : '1';
													$placeholder = '';
													$extraClass = '';

													if ($isLocked == 'readonly') {
														$placeholder = 'placeholder="Locked. No update provided."';
													} else {
														$placeholder = 'placeholder="Will lock at 10:00 PM" onfocus="this.placeholder=\'\'" onblur="this.placeholder=\'Will lock at 10:00 PM\'"';
														$extraClass = 'unlocked-lock-hint';
													}

													$html .= '<textarea class="form-control mt-50 ' . ($isLocked == 'readonly' && empty(trim($value)) ? 'locked-empty-reason' : $extraClass) . '" id="slot' . $slotNum . '_' . $platform . $counter . '_Tmrw" rows="' . $rows . '" style="font-size: 13px; line-height: 1.5; border: 1px solid #e2e8f0; border-radius: 4px; padding: 6px; box-shadow: inset 0 1px 2px rgba(0,0,0,0.05); overflow: hidden; resize: none;" oninput="autoResizeTextarea(this); compileWorkDetails(\'' . $platform . '\', \'' . $counter . '_Tmrw\')" ' . $isLocked . ' ' . $placeholder . '>' . htmlspecialchars($value) . '</textarea>';
													$html .= '</div>';
													return $html;
												}
											}

											if (!function_exists('displayWorkSlotsReadOnly')) {
												function displayWorkSlotsReadOnly($row)
												{
													if (!$row)
														return '<span class="text-muted">No details submitted</span>';
													$slots = parseWorkSlots($row);
													$labels = ['1st 2 Hrs', '2nd 2 Hrs', '3rd 2 Hrs', '4th 2 Hrs', 'Summary'];
													$html = '<div class="work-approval-container" style="width: 450px;">';
													$hasContent = false;
													for ($i = 1; $i <= 5; $i++) {
														$text = $slots['slot' . $i];
														if (!empty($text)) {
															$hasContent = true;
															$approval = isset($row['work_slot_' . $i . '_approval']) ? $row['work_slot_' . $i . '_approval'] : 0;
															$slotReason = isset($row['work_slot_' . $i . '_reason']) ? $row['work_slot_' . $i . '_reason'] : '';

															$statusBadge = '';
															$borderColor = '#ff9f43';
															$titleColor = 'text-warning';

															if ($approval == 1) {
																$statusBadge = ' <span class="badge badge-sm badge-success" style="font-size: 10px;">Approved</span>';
																$borderColor = '#28c76f';
																$titleColor = 'text-success';
															} else if ($approval == 2) {
																$statusBadge = ' <span class="badge badge-sm badge-danger" style="font-size: 10px;">Rejected</span>';
																$borderColor = '#ea5455';
																$titleColor = 'text-danger';
																if (!empty($slotReason))
																	$statusBadge .= '<div class="mt-25 text-danger" style="font-size:10px; text-align:right;">Reason: ' . htmlspecialchars($slotReason) . '</div>';
															} else {
																$statusBadge = ' <span class="badge badge-sm badge-warning" style="font-size: 10px;">Pending</span>';
															}

															$html .= '<div class="mb-1 p-1 rounded shadow-sm" style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid ' . $borderColor . ';">
																		<div class="d-flex justify-content-between align-items-center mb-50" style="border-bottom: 1px solid #f1f5f9; padding-bottom: 6px;">
																			<span class="' . $titleColor . ' font-weight-bolder" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">' . $labels[$i - 1] . '</span>
																			<div class="text-right">' . $statusBadge . '</div>
																		</div>
																		<div class="text-dark mt-50" style="font-size: 13px; line-height: 1.5; white-space: pre-wrap;">' . htmlspecialchars($text) . '</div>
																	  </div>';
														}
													}
													$html .= '</div>';
													return $hasContent ? $html : '<span class="text-muted" style="font-style: italic;">No details submitted</span>';
												}
											}

											$assignWorkCounter = 1;

											$date = date('Y-m-d');
											$dateToday = date('Y-m-d');
											$dateTmrw = date('Y-m-d', strtotime('+1 day'));
											$dateYest = date('Y-m-d', strtotime('-1 day'));
											$baseTmrwLocked = ((int) date('H') >= 22) ? 'readonly' : '';
											$baseTmrwBtnDisabled = ((int) date('H') >= 22) ? 'disabled' : '';
											$selectuser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE'  and user_id='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'");
											while ($rowUser = mysqli_fetch_array($selectuser)) {
												$userId = $rowUser['user_id'];
												$userName = $rowUser['first_name'] . " " . $rowUser['middle_name'] . " " . $rowUser['last_name'];

												// Fetch In-Time for locking logic
												$formattedDateToday = date("d/m/Y");
												$selectAttendance = mysqli_query($conn, "SELECT in_time FROM master_attendance_punch_details WHERE employee_id='$userId' AND fetched_date='$formattedDateToday'");
												$rowAttendance = mysqli_fetch_assoc($selectAttendance);
												// $inTime = $rowAttendance['in_time'] ?? '10:00:00';
												$inTime = isset($rowAttendance['in_time']) ? $rowAttendance['in_time'] : '';

												$isTmrwLocked = $baseTmrwLocked;
												$isTmrwBtnDisabled = $baseTmrwBtnDisabled;
												if ($_SESSION['userDataLenstaxCrm']['user_role'] == '15') {
													// Lock khulte gele eta block korte hbe
													if (empty($inTime)) {
														$isTmrwLocked = 'readonly placeholder="Locked. No in-time punch."';
														$isTmrwBtnDisabled = 'disabled';
													}
													// Lock khulte gele eta block korte hbe
											
													$lockTime1 = $lockTime2 = $lockTime3 = $lockTime4 = $lockTime5 = '';
													$isL1 = $isL2 = $isL3 = $isL4 = $isL5 = '';

													// Lock khulte gele eta block korte hbe
													if (!empty($inTime)) {
														$now = time();
														$inTimeSeconds = strtotime($dateToday . ' ' . $inTime);
														//Locking calculation: In-Time + (Slot * 2 Hours) + 15 Minutes
														$t1 = $inTimeSeconds + (2 * 3600) + 900;
														$t2 = $inTimeSeconds + (4 * 3600) + 900;
														$t3 = $inTimeSeconds + (6 * 3600) + 900;
														$t4 = $inTimeSeconds + (8 * 3600) + 900;

														$isL1 = ($now > $t1) ? 'readonly' : '';
														$isL2 = ($now > $t2) ? 'readonly' : '';
														$isL3 = ($now > $t3) ? 'readonly' : '';
														$isL4 = ($now > $t4) ? 'readonly' : '';

														$lockTime1 = date('h:i A', $t1);
														$lockTime2 = date('h:i A', $t2);
														$lockTime3 = date('h:i A', $t3);
														$lockTime4 = date('h:i A', $t4);
													} else {
														$isL1 = $isL2 = $isL3 = $isL4 = $isL5 = 'readonly';
														$lockTime1 = $lockTime2 = $lockTime3 = $lockTime4 = $lockTime5 = 'No in-time punch';
													}
													// Lock khulte gele eta block korte hbe
												} else {
													//Temporarily disabled timing lock (preserves 'no in-time' lock)
													if (!empty($inTime)) {
														$isL1 = $isL2 = $isL3 = $isL4 = $isL5 = '';
														$inTimeSeconds = strtotime($dateToday . ' ' . $inTime);
														$lockTime1 = date('h:i A', $inTimeSeconds + (2 * 3600) + 900);
														$lockTime2 = date('h:i A', $inTimeSeconds + (4 * 3600) + 900);
														$lockTime3 = date('h:i A', $inTimeSeconds + (6 * 3600) + 900);
														$lockTime4 = date('h:i A', $inTimeSeconds + (8 * 3600) + 900);
														$lockTime5 = '';
													}
												}
												$todayBtnDisabled = empty($inTime) ? 'disabled' : '';



												// Fetch work details for Lenstax
												$selectWorkAssignForLenstax = mysqli_query($conn, "SELECT * FROM lenstax_work_details_table WHERE assign_to='" . $userId . "' AND target_date='$dateToday' AND status='1' ORDER BY target_date DESC");
												$rowWorkAssignForLenstax = mysqli_fetch_array($selectWorkAssignForLenstax);
												$rowYestLenstax = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tomorrow_schedule FROM lenstax_work_details_table WHERE assign_to='$userId' AND target_date='$dateYest' AND status='1'"));

												// Fetch work details for Lenspedia
												$selectWorkAssignForLenspedia = mysqli_query($conn, "SELECT * FROM lenspedia_work_details_table WHERE assign_to='" . $userId . "' AND target_date='$dateToday' AND status='1' ORDER BY target_date DESC");
												$rowWorkAssignForLenspedia = mysqli_fetch_array($selectWorkAssignForLenspedia);
												$rowYestLenspedia = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tomorrow_schedule FROM lenspedia_work_details_table WHERE assign_to='$userId' AND target_date='$dateYest' AND status='1'"));

												// Fetch work details for Lenspediamemes
												$selectWorkAssignForLenspediamemes = mysqli_query($conn, "SELECT * FROM lenspediamemes_work_details_table WHERE assign_to='" . $userId . "' AND target_date='$dateToday' AND status='1' ORDER BY target_date DESC");
												$rowWorkAssignForLenspediamemes = mysqli_fetch_array($selectWorkAssignForLenspediamemes);
												$rowYestLenspediaMemes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tomorrow_schedule FROM lenspediamemes_work_details_table WHERE assign_to='$userId' AND target_date='$dateYest' AND status='1'"));

												// Fetch work details for Purifylooks
												$selectWorkAssignForPurifylooks = mysqli_query($conn, "SELECT * FROM purifylooks_work_details_table WHERE assign_to='" . $userId . "' AND target_date='$dateToday' AND status='1' ORDER BY target_date DESC");
												$rowWorkAssignForPurifylooks = mysqli_fetch_array($selectWorkAssignForPurifylooks);
												$rowYestPurifyLooks = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tomorrow_schedule FROM purifylooks_work_details_table WHERE assign_to='$userId' AND target_date='$dateYest' AND status='1'"));

												// Fetch work details for Ticto
												$selectWorkAssignForTicto = mysqli_query($conn, "SELECT * FROM ticto_work_details_table WHERE assign_to='" . $userId . "' AND target_date='$dateToday' AND status='1' ORDER BY target_date DESC");
												$rowWorkAssignForTicto = mysqli_fetch_array($selectWorkAssignForTicto);
												$rowYestTicto = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tomorrow_schedule FROM ticto_work_details_table WHERE assign_to='$userId' AND target_date='$dateYest' AND status='1'"));

												// Fetch work details for Gaaoo
												$selectWorkAssignForGaaoo = mysqli_query($conn, "SELECT * FROM gaaoo_work_details_table WHERE assign_to='" . $userId . "' AND target_date='$dateToday' AND status='1' ORDER BY target_date DESC");
												$rowWorkAssignForGaaoo = mysqli_fetch_array($selectWorkAssignForGaaoo);
												$rowYestGaaoo = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tomorrow_schedule FROM gaaoo_work_details_table WHERE assign_to='$userId' AND target_date='$dateYest' AND status='1'"));

												// Fetch work details for Eveningdesk
												$selectWorkAssignForEveningdesk = mysqli_query($conn, "SELECT * FROM eveningdesk_work_details_table WHERE assign_to='" . $userId . "' AND target_date='$dateToday' AND status='1' ORDER BY target_date DESC");
												$rowWorkAssignForEveningdesk = mysqli_fetch_array($selectWorkAssignForEveningdesk);
												$rowYestEveningdesk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tomorrow_schedule FROM eveningdesk_work_details_table WHERE assign_to='$userId' AND target_date='$dateYest' AND status='1'"));

												// Fetch work details for Revobin
												$selectWorkAssignForRevobin = mysqli_query($conn, "SELECT * FROM revobin_work_details_table WHERE assign_to='" . $userId . "' AND target_date='$dateToday' AND status='1' ORDER BY target_date DESC");
												$rowWorkAssignForRevobin = mysqli_fetch_array($selectWorkAssignForRevobin);
												$rowYestRevobin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tomorrow_schedule FROM revobin_work_details_table WHERE assign_to='$userId' AND target_date='$dateYest' AND status='1'"));

												// Fetch work details for Solardharti
												$selectWorkAssignForSolardharti = mysqli_query($conn, "SELECT * FROM solardharti_work_details_table WHERE assign_to='" . $userId . "' AND target_date='$dateToday' AND status='1' ORDER BY target_date DESC");
												$rowWorkAssignForSolardharti = mysqli_fetch_array($selectWorkAssignForSolardharti);
												$rowYestSolardharti = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tomorrow_schedule FROM solardharti_work_details_table WHERE assign_to='$userId' AND target_date='$dateYest' AND status='1'"));

												// Fetch work details for Floorsathi
												$selectWorkAssignForFloorsathi = mysqli_query($conn, "SELECT * FROM floorsathi_work_details_table WHERE assign_to='" . $userId . "' AND target_date='$dateToday' AND status='1' ORDER BY target_date DESC");
												$rowWorkAssignForFloorsathi = mysqli_fetch_array($selectWorkAssignForFloorsathi);
												$rowYestFloorsathi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tomorrow_schedule FROM floorsathi_work_details_table WHERE assign_to='$userId' AND target_date='$dateYest' AND status='1'"));

												// Fetch work details for Chakraplus
												$selectWorkAssignForChakraplus = mysqli_query($conn, "SELECT * FROM chakraplus_work_details_table WHERE assign_to='" . $userId . "' AND target_date='$dateToday' AND status='1' ORDER BY target_date DESC");
												$rowWorkAssignForChakraplus = mysqli_fetch_array($selectWorkAssignForChakraplus);
												$rowYestChakraplus = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tomorrow_schedule FROM chakraplus_work_details_table WHERE assign_to='$userId' AND target_date='$dateYest' AND status='1'"));

												// Fetch work details for Wheelslap
												$selectWorkAssignForWheelslap = mysqli_query($conn, "SELECT * FROM wheelslap_work_details_table WHERE assign_to='" . $userId . "' AND target_date='$dateToday' AND status='1' ORDER BY target_date DESC");
												$rowWorkAssignForWheelslap = mysqli_fetch_array($selectWorkAssignForWheelslap);
												$rowYestWheelslap = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tomorrow_schedule FROM wheelslap_work_details_table WHERE assign_to='$userId' AND target_date='$dateYest' AND status='1'"));


												// Check if there is any work assigned in any of the tables
												if (mysqli_num_rows($selectWorkAssignForLenstax) > 0 || mysqli_num_rows($selectWorkAssignForLenspedia) > 0 || mysqli_num_rows($selectWorkAssignForLenspediamemes) > 0 || mysqli_num_rows($selectWorkAssignForPurifylooks) > 0 || mysqli_num_rows($selectWorkAssignForTicto) > 0 || mysqli_num_rows($selectWorkAssignForGaaoo) > 0 || mysqli_num_rows($selectWorkAssignForEveningdesk) > 0 || mysqli_num_rows($selectWorkAssignForRevobin) > 0 || mysqli_num_rows($selectWorkAssignForSolardharti) > 0 || mysqli_num_rows($selectWorkAssignForFloorsathi) > 0 || mysqli_num_rows($selectWorkAssignForChakraplus) > 0 || mysqli_num_rows($selectWorkAssignForWheelslap) > 0) {

													// --- New Logic to Group Platforms by Status ---
													$workRecords = [
														'Lenstax' => $rowWorkAssignForLenstax,
														'Lenspedia' => $rowWorkAssignForLenspedia,
														'Lenspediamemes' => $rowWorkAssignForLenspediamemes,
														'Purifylooks' => $rowWorkAssignForPurifylooks,
														'Ticto' => $rowWorkAssignForTicto,
														'Gaaoo' => $rowWorkAssignForGaaoo,
														'Eveningdesk' => $rowWorkAssignForEveningdesk,
														'Revobin' => $rowWorkAssignForRevobin,
														'Solardharti' => $rowWorkAssignForSolardharti,
														'Floorsathi' => $rowWorkAssignForFloorsathi,
														'Chakraplus' => $rowWorkAssignForChakraplus,
														'Wheelslap' => $rowWorkAssignForWheelslap
													];

													$statusGroups = [
														'Approved' => [],
														'Rejected' => [],
														'Pending Approval' => [],
														'Pending Submission' => [],
													];

													foreach ($workRecords as $platform => $record) {
														if ($record) { // Check if a work record exists
															switch ($record['work_status_approval']) {
																case '1':
																	$statusGroups['Approved'][] = $platform;
																	break;
																case '2':
																	$statusGroups['Rejected'][] = $platform;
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
													?>
													<tr>
														<td rowspan="12" class="user-info-cell">
															<?php
															echo "User ID: <b>" . $userId . "</b><br>User Name: <b>" . $userName . "</b><br><br><br>";

															// Display the platforms for each status
															if (!empty($statusGroups['Approved'])) {
																echo "<div class='badge badge-pill badge-success badge-md mr-1 mb-1'>Approved: " . implode(', ', $statusGroups['Approved']) . "</div><br>";
															}
															if (!empty($statusGroups['Rejected'])) {
																echo "<div class='badge badge-pill badge-danger badge-md mr-1 mb-1'>Rejected: " . implode(', ', $statusGroups['Rejected']) . "</div><br>";
															}
															if (!empty($statusGroups['Pending Approval'])) {
																echo "<div class='badge badge-pill badge-warning badge-md mr-1 mb-1'>Pending Approval: " . implode(', ', $statusGroups['Pending Approval']) . "</div><br>";
															}
															if (!empty($statusGroups['Pending Submission'])) {
																echo "<div class='badge badge-pill badge-info badge-md mr-1 mb-1'>Pending Submission: " . implode(', ', $statusGroups['Pending Submission']) . "</div><br>";
															}

															if (!empty($statusGroups['Pending Submission'])) {
																echo '<div class="mt-1"><b>Action:</b> Submit All Work</div>';
															}
															?>
														</td> <!-- Rowspan for employee ID -->


														<td rowspan="12" class="date-cell"><?php echo date('d/m/Y'); ?>
														</td> <!-- Rowspan for target date -->

														<!-- Lenstax Work -->
														<?php
														if (mysqli_num_rows($selectWorkAssignForLenstax) > 0) {
															?>
															<td class="table-info">Lenstax</td>
															<td class="table-info" style="width: 250px !important;">
																<?php echo $rowWorkAssignForLenstax['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForLenstax['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForLenstax['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
															</td>
															<td class="table-info">
																<?php echo $rowYestLenstax['tomorrow_schedule'] ?? 'N/A'; ?>
															</td>
															<td class="table-info" style="width: 250px !important;">
																<?php echo $rowWorkAssignForLenstax['work_details_by_api']; ?>
															</td>
															<td class="table-info">
																<?php
																if ($rowWorkAssignForLenstax['work_status_approval'] == 0) {
																	$parsed = parseWorkSlots($rowWorkAssignForLenstax);
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderWorkSlot('Lenstax', 1, '1st 2 Hrs', $assignWorkCounter, $parsed['slot1'], $rowWorkAssignForLenstax['work_slot_1_approval'] ?? '0', $isL1, $rowWorkAssignForLenstax['work_slot_1_reason'] ?? '', $lockTime1);
																		echo renderWorkSlot('Lenstax', 2, '2nd 2 Hrs', $assignWorkCounter, $parsed['slot2'], $rowWorkAssignForLenstax['work_slot_2_approval'] ?? '0', $isL2, $rowWorkAssignForLenstax['work_slot_2_reason'] ?? '', $lockTime2);
																		echo renderWorkSlot('Lenstax', 3, '3rd 2 Hrs', $assignWorkCounter, $parsed['slot3'], $rowWorkAssignForLenstax['work_slot_3_approval'] ?? '0', $isL3, $rowWorkAssignForLenstax['work_slot_3_reason'] ?? '', $lockTime3);
																		echo renderWorkSlot('Lenstax', 4, '4th 2 Hrs', $assignWorkCounter, $parsed['slot4'], $rowWorkAssignForLenstax['work_slot_4_approval'] ?? '0', $isL4, $rowWorkAssignForLenstax['work_slot_4_reason'] ?? '', $lockTime4);
																		echo renderWorkSlot('Lenstax', 5, 'Summary', $assignWorkCounter, $parsed['slot5'], $rowWorkAssignForLenstax['work_slot_5_approval'] ?? '0', $isL5, $rowWorkAssignForLenstax['work_slot_5_reason'] ?? '', $lockTime5);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeLenstax<?php echo $assignWorkCounter; ?>"
																			name="workDetailsByEmployeeLenstax<?php echo $assignWorkCounter; ?>"><?php echo htmlspecialchars($rowWorkAssignForLenstax['work_details_by_employee']); ?></textarea>
																	</div>
																	<div class="text-center mt-1">
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-success mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','completeWork','<?php echo $function->dataEncryption($rowWorkAssignForLenstax['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Lenstax','workDetailsByEmployeeLenstax<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-check"></i></button>
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-danger mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','notCompleteWork','<?php echo $function->dataEncryption($rowWorkAssignForLenstax['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Lenstax','workDetailsByEmployeeLenstax<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-x"></i></button>
																	</div>
																	<?php
																} else {
																	echo displayWorkSlotsReadOnly($rowWorkAssignForLenstax);
																}
																?>
															</td>
															<td class="table-info">
																<?php if ($rowWorkAssignForLenstax) {
																	$parsedTmrw = parseWorkSlots($rowWorkAssignForLenstax, 'tomorrow_schedule');
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderTomorrowWorkSlot('Lenstax', 1, '1st 2 Hrs', $assignWorkCounter, $parsedTmrw['slot1'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Lenstax', 2, '2nd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot2'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Lenstax', 3, '3rd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot3'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Lenstax', 4, '4th 2 Hrs', $assignWorkCounter, $parsedTmrw['slot4'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Lenstax', 5, 'Summary', $assignWorkCounter, $parsedTmrw['slot5'], $isTmrwLocked);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeLenstax<?php echo $assignWorkCounter; ?>_Tmrw"
																			name="workDetailsByEmployeeLenstax<?php echo $assignWorkCounter; ?>_Tmrw"><?php echo htmlspecialchars($rowWorkAssignForLenstax['tomorrow_schedule']); ?></textarea>
																		<button type="button"
																			class="btn waves-effect waves-light btn-submit-plan" <?php echo $isTmrwBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>_Tmrw','submitTomorrowPlan','<?php echo $function->dataEncryption($rowWorkAssignForLenstax['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Lenstax','workDetailsByEmployeeLenstax<?php echo $assignWorkCounter; ?>_Tmrw')">
																			<i class="feather icon-save"></i> Submit Plan</button>
																	</div>
																<?php } else { ?>
																	<span class="badge badge-light-secondary">No record for today</span>
																<?php } ?>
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
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForLenspedia['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForLenspedia['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForLenspedia['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
															</td>
															<td><?php echo $rowYestLenspedia['tomorrow_schedule'] ?? 'N/A'; ?></td>
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForLenspedia['work_details_by_api']; ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForLenspedia['work_status_approval'] == 0) {
																	$parsed = parseWorkSlots($rowWorkAssignForLenspedia);
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderWorkSlot('Lenspedia', 1, '1st 2 Hrs', $assignWorkCounter, $parsed['slot1'], $rowWorkAssignForLenspedia['work_slot_1_approval'] ?? '0', $isL1, $rowWorkAssignForLenspedia['work_slot_1_reason'] ?? '', $lockTime1);
																		echo renderWorkSlot('Lenspedia', 2, '2nd 2 Hrs', $assignWorkCounter, $parsed['slot2'], $rowWorkAssignForLenspedia['work_slot_2_approval'] ?? '0', $isL2, $rowWorkAssignForLenspedia['work_slot_2_reason'] ?? '', $lockTime2);
																		echo renderWorkSlot('Lenspedia', 3, '3rd 2 Hrs', $assignWorkCounter, $parsed['slot3'], $rowWorkAssignForLenspedia['work_slot_3_approval'] ?? '0', $isL3, $rowWorkAssignForLenspedia['work_slot_3_reason'] ?? '', $lockTime3);
																		echo renderWorkSlot('Lenspedia', 4, '4th 2 Hrs', $assignWorkCounter, $parsed['slot4'], $rowWorkAssignForLenspedia['work_slot_4_approval'] ?? '0', $isL4, $rowWorkAssignForLenspedia['work_slot_4_reason'] ?? '', $lockTime4);
																		echo renderWorkSlot('Lenspedia', 5, 'Summary', $assignWorkCounter, $parsed['slot5'], $rowWorkAssignForLenspedia['work_slot_5_approval'] ?? '0', $isL5, $rowWorkAssignForLenspedia['work_slot_5_reason'] ?? '', $lockTime5);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeLenspedia<?php echo $assignWorkCounter; ?>"
																			name="workDetailsByEmployeeLenspedia<?php echo $assignWorkCounter; ?>"><?php echo htmlspecialchars($rowWorkAssignForLenspedia['work_details_by_employee']); ?></textarea>
																	</div>
																	<div class="text-center mt-1">
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-success mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','completeWork','<?php echo $function->dataEncryption($rowWorkAssignForLenspedia['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Lenspedia','workDetailsByEmployeeLenspedia<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-check"></i></button>
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-danger mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','notCompleteWork','<?php echo $function->dataEncryption($rowWorkAssignForLenspedia['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Lenspedia','workDetailsByEmployeeLenspedia<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-x"></i></button>
																	</div>
																	<?php
																} else {
																	echo displayWorkSlotsReadOnly($rowWorkAssignForLenspedia);
																}
																?>
															</td>
															<td>
																<?php if ($rowWorkAssignForLenspedia) {
																	$parsedTmrw = parseWorkSlots($rowWorkAssignForLenspedia, 'tomorrow_schedule');
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderTomorrowWorkSlot('Lenspedia', 1, '1st 2 Hrs', $assignWorkCounter, $parsedTmrw['slot1'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Lenspedia', 2, '2nd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot2'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Lenspedia', 3, '3rd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot3'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Lenspedia', 4, '4th 2 Hrs', $assignWorkCounter, $parsedTmrw['slot4'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Lenspedia', 5, 'Summary', $assignWorkCounter, $parsedTmrw['slot5'], $isTmrwLocked);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeLenspedia<?php echo $assignWorkCounter; ?>_Tmrw"
																			name="workDetailsByEmployeeLenspedia<?php echo $assignWorkCounter; ?>_Tmrw"><?php echo htmlspecialchars($rowWorkAssignForLenspedia['tomorrow_schedule']); ?></textarea>
																		<button type="button"
																			class="btn waves-effect waves-light btn-submit-plan" <?php echo $isTmrwBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>_Tmrw','submitTomorrowPlan','<?php echo $function->dataEncryption($rowWorkAssignForLenspedia['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Lenspedia','workDetailsByEmployeeLenspedia<?php echo $assignWorkCounter; ?>_Tmrw')">
																			<i class="feather icon-save"></i> Submit Plan</button>
																	</div>
																<?php } else { ?>
																	<span class="badge badge-light-secondary">No record for today</span>
																<?php } ?>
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
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForLenspediamemes['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForLenspediamemes['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForLenspediamemes['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
															</td>
															<td><?php echo $rowYestLenspediaMemes['tomorrow_schedule'] ?? 'N/A'; ?>
															</td>
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForLenspediamemes['work_details_by_api']; ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForLenspediamemes['work_status_approval'] == 0) {
																	$parsed = parseWorkSlots($rowWorkAssignForLenspediamemes);
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderWorkSlot('Lenspediamemes', 1, '1st 2 Hrs', $assignWorkCounter, $parsed['slot1'], $rowWorkAssignForLenspediamemes['work_slot_1_approval'] ?? '0', $isL1, $rowWorkAssignForLenspediamemes['work_slot_1_reason'] ?? '', $lockTime1);
																		echo renderWorkSlot('Lenspediamemes', 2, '2nd 2 Hrs', $assignWorkCounter, $parsed['slot2'], $rowWorkAssignForLenspediamemes['work_slot_2_approval'] ?? '0', $isL2, $rowWorkAssignForLenspediamemes['work_slot_2_reason'] ?? '', $lockTime2);
																		echo renderWorkSlot('Lenspediamemes', 3, '3rd 2 Hrs', $assignWorkCounter, $parsed['slot3'], $rowWorkAssignForLenspediamemes['work_slot_3_approval'] ?? '0', $isL3, $rowWorkAssignForLenspediamemes['work_slot_3_reason'] ?? '', $lockTime3);
																		echo renderWorkSlot('Lenspediamemes', 4, '4th 2 Hrs', $assignWorkCounter, $parsed['slot4'], $rowWorkAssignForLenspediamemes['work_slot_4_approval'] ?? '0', $isL4, $rowWorkAssignForLenspediamemes['work_slot_4_reason'] ?? '', $lockTime4);
																		echo renderWorkSlot('Lenspediamemes', 5, 'Summary', $assignWorkCounter, $parsed['slot5'], $rowWorkAssignForLenspediamemes['work_slot_5_approval'] ?? '0', $isL5, $rowWorkAssignForLenspediamemes['work_slot_5_reason'] ?? '', $lockTime5);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeLenspediamemes<?php echo $assignWorkCounter; ?>"
																			name="workDetailsByEmployeeLenspediamemes<?php echo $assignWorkCounter; ?>"><?php echo htmlspecialchars($rowWorkAssignForLenspediamemes['work_details_by_employee']); ?></textarea>
																	</div>
																	<div class="text-center mt-1">
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-success mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','completeWork','<?php echo $function->dataEncryption($rowWorkAssignForLenspediamemes['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Lenspediamemes','workDetailsByEmployeeLenspediamemes<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-check"></i></button>
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-danger mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','notCompleteWork','<?php echo $function->dataEncryption($rowWorkAssignForLenspediamemes['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Lenspediamemes','workDetailsByEmployeeLenspediamemes<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-x"></i></button>
																	</div>
																	<?php
																} else {
																	echo displayWorkSlotsReadOnly($rowWorkAssignForLenspediamemes);
																}
																?>
															</td>
															<td>
																<?php if ($rowWorkAssignForLenspediamemes) {
																	$parsedTmrw = parseWorkSlots($rowWorkAssignForLenspediamemes, 'tomorrow_schedule');
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderTomorrowWorkSlot('Lenspediamemes', 1, '1st 2 Hrs', $assignWorkCounter, $parsedTmrw['slot1'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Lenspediamemes', 2, '2nd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot2'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Lenspediamemes', 3, '3rd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot3'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Lenspediamemes', 4, '4th 2 Hrs', $assignWorkCounter, $parsedTmrw['slot4'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Lenspediamemes', 5, 'Summary', $assignWorkCounter, $parsedTmrw['slot5'], $isTmrwLocked);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeLenspediamemes<?php echo $assignWorkCounter; ?>_Tmrw"
																			name="workDetailsByEmployeeLenspediamemes<?php echo $assignWorkCounter; ?>_Tmrw"><?php echo htmlspecialchars($rowWorkAssignForLenspediamemes['tomorrow_schedule']); ?></textarea>
																		<button type="button"
																			class="btn waves-effect waves-light btn-submit-plan" <?php echo $isTmrwBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>_Tmrw','submitTomorrowPlan','<?php echo $function->dataEncryption($rowWorkAssignForLenspediamemes['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Lenspediamemes','workDetailsByEmployeeLenspediamemes<?php echo $assignWorkCounter; ?>_Tmrw')">
																			<i class="feather icon-save"></i> Submit Plan</button>
																	</div>
																<?php } else { ?>
																	<span class="badge badge-light-secondary">No record for today</span>
																<?php } ?>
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
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForPurifylooks['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForPurifylooks['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForPurifylooks['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
															</td>
															<td><?php echo $rowYestPurifyLooks['tomorrow_schedule'] ?? 'N/A'; ?>
															</td>
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForPurifylooks['work_details_by_api']; ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForPurifylooks['work_status_approval'] == 0) {
																	$parsed = parseWorkSlots($rowWorkAssignForPurifylooks);
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderWorkSlot('PurifyLooks', 1, '1st 2 Hrs', $assignWorkCounter, $parsed['slot1'], $rowWorkAssignForPurifylooks['work_slot_1_approval'] ?? '0', $isL1, $rowWorkAssignForPurifylooks['work_slot_1_reason'] ?? '', $lockTime1);
																		echo renderWorkSlot('PurifyLooks', 2, '2nd 2 Hrs', $assignWorkCounter, $parsed['slot2'], $rowWorkAssignForPurifylooks['work_slot_2_approval'] ?? '0', $isL2, $rowWorkAssignForPurifylooks['work_slot_2_reason'] ?? '', $lockTime2);
																		echo renderWorkSlot('PurifyLooks', 3, '3rd 2 Hrs', $assignWorkCounter, $parsed['slot3'], $rowWorkAssignForPurifylooks['work_slot_3_approval'] ?? '0', $isL3, $rowWorkAssignForPurifylooks['work_slot_3_reason'] ?? '', $lockTime3);
																		echo renderWorkSlot('PurifyLooks', 4, '4th 2 Hrs', $assignWorkCounter, $parsed['slot4'], $rowWorkAssignForPurifylooks['work_slot_4_approval'] ?? '0', $isL4, $rowWorkAssignForPurifylooks['work_slot_4_reason'] ?? '', $lockTime4);
																		echo renderWorkSlot('PurifyLooks', 5, 'Summary', $assignWorkCounter, $parsed['slot5'], $rowWorkAssignForPurifylooks['work_slot_5_approval'] ?? '0', $isL5, $rowWorkAssignForPurifylooks['work_slot_5_reason'] ?? '', $lockTime5);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeePurifyLooks<?php echo $assignWorkCounter; ?>"
																			name="workDetailsByEmployeePurifyLooks<?php echo $assignWorkCounter; ?>"><?php echo htmlspecialchars($rowWorkAssignForPurifylooks['work_details_by_employee']); ?></textarea>
																	</div>
																	<div class="text-center mt-1">
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-success mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','completeWork','<?php echo $function->dataEncryption($rowWorkAssignForPurifylooks['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','PurifyLooks','workDetailsByEmployeePurifyLooks<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-check"></i></button>
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-danger mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','notCompleteWork','<?php echo $function->dataEncryption($rowWorkAssignForPurifylooks['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','PurifyLooks','workDetailsByEmployeePurifyLooks<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-x"></i></button>
																	</div>
																	<?php
																} else {
																	echo displayWorkSlotsReadOnly($rowWorkAssignForPurifylooks);
																}
																?>
															</td>
															<td>
																<?php if ($rowWorkAssignForPurifylooks) {
																	$parsedTmrw = parseWorkSlots($rowWorkAssignForPurifylooks, 'tomorrow_schedule');
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderTomorrowWorkSlot('Purifylooks', 1, '1st 2 Hrs', $assignWorkCounter, $parsedTmrw['slot1'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Purifylooks', 2, '2nd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot2'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Purifylooks', 3, '3rd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot3'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Purifylooks', 4, '4th 2 Hrs', $assignWorkCounter, $parsedTmrw['slot4'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Purifylooks', 5, 'Summary', $assignWorkCounter, $parsedTmrw['slot5'], $isTmrwLocked);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeePurifylooks<?php echo $assignWorkCounter; ?>_Tmrw"
																			name="workDetailsByEmployeePurifylooks<?php echo $assignWorkCounter; ?>_Tmrw"><?php echo htmlspecialchars($rowWorkAssignForPurifylooks['tomorrow_schedule']); ?></textarea>
																		<button type="button"
																			class="btn waves-effect waves-light btn-submit-plan" <?php echo $isTmrwBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>_Tmrw','submitTomorrowPlan','<?php echo $function->dataEncryption($rowWorkAssignForPurifylooks['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Purifylooks','workDetailsByEmployeePurifylooks<?php echo $assignWorkCounter; ?>_Tmrw')">
																			<i class="feather icon-save"></i> Submit Plan</button>
																	</div>
																<?php } else { ?>
																	<span class="badge badge-light-secondary">No record for today</span>
																<?php } ?>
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
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForTicto['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForTicto['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForTicto['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
															</td>
															<td><?php echo $rowYestTicto['tomorrow_schedule'] ?? 'N/A'; ?></td>
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForTicto['work_details_by_api']; ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForTicto['work_status_approval'] == 0) {
																	$parsed = parseWorkSlots($rowWorkAssignForTicto);
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderWorkSlot('Ticto', 1, '1st 2 Hrs', $assignWorkCounter, $parsed['slot1'], $rowWorkAssignForTicto['work_slot_1_approval'] ?? '0', $isL1, $rowWorkAssignForTicto['work_slot_1_reason'] ?? '', $lockTime1);
																		echo renderWorkSlot('Ticto', 2, '2nd 2 Hrs', $assignWorkCounter, $parsed['slot2'], $rowWorkAssignForTicto['work_slot_2_approval'] ?? '0', $isL2, $rowWorkAssignForTicto['work_slot_2_reason'] ?? '', $lockTime2);
																		echo renderWorkSlot('Ticto', 3, '3rd 2 Hrs', $assignWorkCounter, $parsed['slot3'], $rowWorkAssignForTicto['work_slot_3_approval'] ?? '0', $isL3, $rowWorkAssignForTicto['work_slot_3_reason'] ?? '', $lockTime3);
																		echo renderWorkSlot('Ticto', 4, '4th 2 Hrs', $assignWorkCounter, $parsed['slot4'], $rowWorkAssignForTicto['work_slot_4_approval'] ?? '0', $isL4, $rowWorkAssignForTicto['work_slot_4_reason'] ?? '', $lockTime4);
																		echo renderWorkSlot('Ticto', 5, 'Summary', $assignWorkCounter, $parsed['slot5'], $rowWorkAssignForTicto['work_slot_5_approval'] ?? '0', $isL5, $rowWorkAssignForTicto['work_slot_5_reason'] ?? '', $lockTime5);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeTicto<?php echo $assignWorkCounter; ?>"
																			name="workDetailsByEmployeeTicto<?php echo $assignWorkCounter; ?>"><?php echo htmlspecialchars($rowWorkAssignForTicto['work_details_by_employee']); ?></textarea>
																	</div>
																	<div class="text-center mt-1">
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-success mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','completeWork','<?php echo $function->dataEncryption($rowWorkAssignForTicto['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Ticto','workDetailsByEmployeeTicto<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-check"></i></button>
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-danger mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','notCompleteWork','<?php echo $function->dataEncryption($rowWorkAssignForTicto['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Ticto','workDetailsByEmployeeTicto<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-x"></i></button>
																	</div>
																	<?php
																} else {
																	echo displayWorkSlotsReadOnly($rowWorkAssignForTicto);
																}
																?>
															</td>
															<td>
																<?php if ($rowWorkAssignForTicto) {
																	$parsedTmrw = parseWorkSlots($rowWorkAssignForTicto, 'tomorrow_schedule');
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderTomorrowWorkSlot('Ticto', 1, '1st 2 Hrs', $assignWorkCounter, $parsedTmrw['slot1'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Ticto', 2, '2nd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot2'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Ticto', 3, '3rd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot3'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Ticto', 4, '4th 2 Hrs', $assignWorkCounter, $parsedTmrw['slot4'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Ticto', 5, 'Summary', $assignWorkCounter, $parsedTmrw['slot5'], $isTmrwLocked);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeTicto<?php echo $assignWorkCounter; ?>_Tmrw"
																			name="workDetailsByEmployeeTicto<?php echo $assignWorkCounter; ?>_Tmrw"><?php echo htmlspecialchars($rowWorkAssignForTicto['tomorrow_schedule']); ?></textarea>
																		<button type="button"
																			class="btn waves-effect waves-light btn-submit-plan" <?php echo $isTmrwBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>_Tmrw','submitTomorrowPlan','<?php echo $function->dataEncryption($rowWorkAssignForTicto['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Ticto','workDetailsByEmployeeTicto<?php echo $assignWorkCounter; ?>_Tmrw')">
																			<i class="feather icon-save"></i> Submit Plan</button>
																	</div>
																<?php } else { ?>
																	<span class="badge badge-light-secondary">No record for today</span>
																<?php } ?>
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
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForGaaoo['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForGaaoo['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForGaaoo['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
															</td>
															<td><?php echo $rowYestGaaoo['tomorrow_schedule'] ?? 'N/A'; ?></td>
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForGaaoo['work_details_by_api']; ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForGaaoo['work_status_approval'] == 0) {
																	$parsed = parseWorkSlots($rowWorkAssignForGaaoo);
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderWorkSlot('Gaaoo', 1, '1st 2 Hrs', $assignWorkCounter, $parsed['slot1'], $rowWorkAssignForGaaoo['work_slot_1_approval'] ?? '0', $isL1, $rowWorkAssignForGaaoo['work_slot_1_reason'] ?? '', $lockTime1);
																		echo renderWorkSlot('Gaaoo', 2, '2nd 2 Hrs', $assignWorkCounter, $parsed['slot2'], $rowWorkAssignForGaaoo['work_slot_2_approval'] ?? '0', $isL2, $rowWorkAssignForGaaoo['work_slot_2_reason'] ?? '', $lockTime2);
																		echo renderWorkSlot('Gaaoo', 3, '3rd 2 Hrs', $assignWorkCounter, $parsed['slot3'], $rowWorkAssignForGaaoo['work_slot_3_approval'] ?? '0', $isL3, $rowWorkAssignForGaaoo['work_slot_3_reason'] ?? '', $lockTime3);
																		echo renderWorkSlot('Gaaoo', 4, '4th 2 Hrs', $assignWorkCounter, $parsed['slot4'], $rowWorkAssignForGaaoo['work_slot_4_approval'] ?? '0', $isL4, $rowWorkAssignForGaaoo['work_slot_4_reason'] ?? '', $lockTime4);
																		echo renderWorkSlot('Gaaoo', 5, 'Summary', $assignWorkCounter, $parsed['slot5'], $rowWorkAssignForGaaoo['work_slot_5_approval'] ?? '0', $isL5, $rowWorkAssignForGaaoo['work_slot_5_reason'] ?? '', $lockTime5);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeGaaoo<?php echo $assignWorkCounter; ?>"
																			name="workDetailsByEmployeeGaaoo<?php echo $assignWorkCounter; ?>"><?php echo htmlspecialchars($rowWorkAssignForGaaoo['work_details_by_employee']); ?></textarea>
																	</div>
																	<div class="text-center mt-1">
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-success mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','completeWork','<?php echo $function->dataEncryption($rowWorkAssignForGaaoo['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Gaaoo','workDetailsByEmployeeGaaoo<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-check"></i></button>
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-danger mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','notCompleteWork','<?php echo $function->dataEncryption($rowWorkAssignForGaaoo['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Gaaoo','workDetailsByEmployeeGaaoo<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-x"></i></button>
																	</div>
																	<?php
																} else {
																	echo displayWorkSlotsReadOnly($rowWorkAssignForGaaoo);
																}
																?>
															</td>
															<td>
																<?php if ($rowWorkAssignForGaaoo) {
																	$parsedTmrw = parseWorkSlots($rowWorkAssignForGaaoo, 'tomorrow_schedule');
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderTomorrowWorkSlot('Gaaoo', 1, '1st 2 Hrs', $assignWorkCounter, $parsedTmrw['slot1'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Gaaoo', 2, '2nd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot2'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Gaaoo', 3, '3rd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot3'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Gaaoo', 4, '4th 2 Hrs', $assignWorkCounter, $parsedTmrw['slot4'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Gaaoo', 5, 'Summary', $assignWorkCounter, $parsedTmrw['slot5'], $isTmrwLocked);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeGaaoo<?php echo $assignWorkCounter; ?>_Tmrw"
																			name="workDetailsByEmployeeGaaoo<?php echo $assignWorkCounter; ?>_Tmrw"><?php echo htmlspecialchars($rowWorkAssignForGaaoo['tomorrow_schedule']); ?></textarea>
																		<button type="button"
																			class="btn waves-effect waves-light btn-submit-plan" <?php echo $isTmrwBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>_Tmrw','submitTomorrowPlan','<?php echo $function->dataEncryption($rowWorkAssignForGaaoo['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Gaaoo','workDetailsByEmployeeGaaoo<?php echo $assignWorkCounter; ?>_Tmrw')">
																			<i class="feather icon-save"></i> Submit Plan</button>
																	</div>
																<?php } else { ?>
																	<span class="badge badge-light-secondary">No record for today</span>
																<?php } ?>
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
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForEveningdesk['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForEveningdesk['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForEveningdesk['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
															</td>
															<td><?php echo $rowYestEveningdesk['tomorrow_schedule'] ?? 'N/A'; ?>
															</td>
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForEveningdesk['work_details_by_api']; ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForEveningdesk['work_status_approval'] == 0) {
																	$parsed = parseWorkSlots($rowWorkAssignForEveningdesk);
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderWorkSlot('Eveningdesk', 1, '1st 2 Hrs', $assignWorkCounter, $parsed['slot1'], $rowWorkAssignForEveningdesk['work_slot_1_approval'] ?? '0', $isL1, $rowWorkAssignForEveningdesk['work_slot_1_reason'] ?? '', $lockTime1);
																		echo renderWorkSlot('Eveningdesk', 2, '2nd 2 Hrs', $assignWorkCounter, $parsed['slot2'], $rowWorkAssignForEveningdesk['work_slot_2_approval'] ?? '0', $isL2, $rowWorkAssignForEveningdesk['work_slot_2_reason'] ?? '', $lockTime2);
																		echo renderWorkSlot('Eveningdesk', 3, '3rd 2 Hrs', $assignWorkCounter, $parsed['slot3'], $rowWorkAssignForEveningdesk['work_slot_3_approval'] ?? '0', $isL3, $rowWorkAssignForEveningdesk['work_slot_3_reason'] ?? '', $lockTime3);
																		echo renderWorkSlot('Eveningdesk', 4, '4th 2 Hrs', $assignWorkCounter, $parsed['slot4'], $rowWorkAssignForEveningdesk['work_slot_4_approval'] ?? '0', $isL4, $rowWorkAssignForEveningdesk['work_slot_4_reason'] ?? '', $lockTime4);
																		echo renderWorkSlot('Eveningdesk', 5, 'Summary', $assignWorkCounter, $parsed['slot5'], $rowWorkAssignForEveningdesk['work_slot_5_approval'] ?? '0', $isL5, $rowWorkAssignForEveningdesk['work_slot_5_reason'] ?? '', $lockTime5);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeEveningdesk<?php echo $assignWorkCounter; ?>"
																			name="workDetailsByEmployeeEveningdesk<?php echo $assignWorkCounter; ?>"><?php echo htmlspecialchars($rowWorkAssignForEveningdesk['work_details_by_employee']); ?></textarea>
																	</div>
																	<div class="text-center mt-1">
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-success mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','completeWork','<?php echo $function->dataEncryption($rowWorkAssignForEveningdesk['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Eveningdesk','workDetailsByEmployeeEveningdesk<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-check"></i></button>
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-danger mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','notCompleteWork','<?php echo $function->dataEncryption($rowWorkAssignForEveningdesk['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Eveningdesk','workDetailsByEmployeeEveningdesk<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-x"></i></button>
																	</div>
																	<?php
																} else {
																	echo displayWorkSlotsReadOnly($rowWorkAssignForEveningdesk);
																}
																?>
															</td>
															<td>
																<?php if ($rowWorkAssignForEveningdesk) {
																	$parsedTmrw = parseWorkSlots($rowWorkAssignForEveningdesk, 'tomorrow_schedule');
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderTomorrowWorkSlot('Eveningdesk', 1, '1st 2 Hrs', $assignWorkCounter, $parsedTmrw['slot1'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Eveningdesk', 2, '2nd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot2'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Eveningdesk', 3, '3rd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot3'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Eveningdesk', 4, '4th 2 Hrs', $assignWorkCounter, $parsedTmrw['slot4'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Eveningdesk', 5, 'Summary', $assignWorkCounter, $parsedTmrw['slot5'], $isTmrwLocked);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeEveningdesk<?php echo $assignWorkCounter; ?>_Tmrw"
																			name="workDetailsByEmployeeEveningdesk<?php echo $assignWorkCounter; ?>_Tmrw"><?php echo htmlspecialchars($rowWorkAssignForEveningdesk['tomorrow_schedule']); ?></textarea>
																		<button type="button"
																			class="btn waves-effect waves-light btn-submit-plan" <?php echo $isTmrwBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>_Tmrw','submitTomorrowPlan','<?php echo $function->dataEncryption($rowWorkAssignForEveningdesk['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Eveningdesk','workDetailsByEmployeeEveningdesk<?php echo $assignWorkCounter; ?>_Tmrw')">
																			<i class="feather icon-save"></i> Submit Plan</button>
																	</div>
																<?php } else { ?>
																	<span class="badge badge-light-secondary">No record for today</span>
																<?php } ?>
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

													<!-- Revobin Work -->
													<tr class="table-secondary">
														<?php
														if (mysqli_num_rows($selectWorkAssignForRevobin) > 0) {
															?>
															<td>Revobin</td>
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForRevobin['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForRevobin['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForRevobin['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
															</td>
															<td><?php echo $rowYestRevobin['tomorrow_schedule'] ?? 'N/A'; ?>
															</td>
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForRevobin['work_details_by_api']; ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForRevobin['work_status_approval'] == 0) {
																	$parsed = parseWorkSlots($rowWorkAssignForRevobin);
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderWorkSlot('Revobin', 1, '1st 2 Hrs', $assignWorkCounter, $parsed['slot1'], $rowWorkAssignForRevobin['work_slot_1_approval'] ?? '0', $isL1, $rowWorkAssignForRevobin['work_slot_1_reason'] ?? '', $lockTime1);
																		echo renderWorkSlot('Revobin', 2, '2nd 2 Hrs', $assignWorkCounter, $parsed['slot2'], $rowWorkAssignForRevobin['work_slot_2_approval'] ?? '0', $isL2, $rowWorkAssignForRevobin['work_slot_2_reason'] ?? '', $lockTime2);
																		echo renderWorkSlot('Revobin', 3, '3rd 2 Hrs', $assignWorkCounter, $parsed['slot3'], $rowWorkAssignForRevobin['work_slot_3_approval'] ?? '0', $isL3, $rowWorkAssignForRevobin['work_slot_3_reason'] ?? '', $lockTime3);
																		echo renderWorkSlot('Revobin', 4, '4th 2 Hrs', $assignWorkCounter, $parsed['slot4'], $rowWorkAssignForRevobin['work_slot_4_approval'] ?? '0', $isL4, $rowWorkAssignForRevobin['work_slot_4_reason'] ?? '', $lockTime4);
																		echo renderWorkSlot('Revobin', 5, 'Summary', $assignWorkCounter, $parsed['slot5'], $rowWorkAssignForRevobin['work_slot_5_approval'] ?? '0', $isL5, $rowWorkAssignForRevobin['work_slot_5_reason'] ?? '', $lockTime5);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeRevobin<?php echo $assignWorkCounter; ?>"
																			name="workDetailsByEmployeeRevobin<?php echo $assignWorkCounter; ?>"><?php echo htmlspecialchars($rowWorkAssignForRevobin['work_details_by_employee']); ?></textarea>
																	</div>
																	<div class="text-center mt-1">
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-success mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','completeWork','<?php echo $function->dataEncryption($rowWorkAssignForRevobin['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Revobin','workDetailsByEmployeeRevobin<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-check"></i></button>
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-danger mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','notCompleteWork','<?php echo $function->dataEncryption($rowWorkAssignForRevobin['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Revobin','workDetailsByEmployeeRevobin<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-x"></i></button>
																	</div>
																	<?php
																} else {
																	echo displayWorkSlotsReadOnly($rowWorkAssignForRevobin);
																}
																?>
															</td>
															<td>
																<?php if ($rowWorkAssignForRevobin) {
																	$parsedTmrw = parseWorkSlots($rowWorkAssignForRevobin, 'tomorrow_schedule');
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderTomorrowWorkSlot('Revobin', 1, '1st 2 Hrs', $assignWorkCounter, $parsedTmrw['slot1'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Revobin', 2, '2nd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot2'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Revobin', 3, '3rd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot3'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Revobin', 4, '4th 2 Hrs', $assignWorkCounter, $parsedTmrw['slot4'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Revobin', 5, 'Summary', $assignWorkCounter, $parsedTmrw['slot5'], $isTmrwLocked);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeRevobin<?php echo $assignWorkCounter; ?>_Tmrw"
																			name="workDetailsByEmployeeRevobin<?php echo $assignWorkCounter; ?>_Tmrw"><?php echo htmlspecialchars($rowWorkAssignForRevobin['tomorrow_schedule']); ?></textarea>
																		<button type="button"
																			class="btn waves-effect waves-light btn-submit-plan" <?php echo $isTmrwBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>_Tmrw','submitTomorrowPlan','<?php echo $function->dataEncryption($rowWorkAssignForRevobin['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Revobin','workDetailsByEmployeeRevobin<?php echo $assignWorkCounter; ?>_Tmrw')">
																			<i class="feather icon-save"></i> Submit Plan</button>
																	</div>
																<?php } else { ?>
																	<span class="badge badge-light-secondary">No record for today</span>
																<?php } ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForRevobin['work_status'] == 0) {
																	echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																} elseif ($rowWorkAssignForRevobin['work_status'] == 1) {
																	echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																} else {
																	echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																}
																?>
															</td>
															<td><?php echo $rowWorkAssignForRevobin['work_status_change_date_time']; ?>
															</td>
															<?php
														}
														?>
													</tr>
													<!-- End of Revobin Work -->

													<!-- Solardharti Work -->
													<tr class="table-secondary">
														<?php
														if (mysqli_num_rows($selectWorkAssignForSolardharti) > 0) {
															?>
															<td>Solardharti</td>
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForSolardharti['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForSolardharti['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForSolardharti['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
															</td>
															<td><?php echo $rowYestSolardharti['tomorrow_schedule'] ?? 'N/A'; ?>
															</td>
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForSolardharti['work_details_by_api']; ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForSolardharti['work_status_approval'] == 0) {
																	$parsed = parseWorkSlots($rowWorkAssignForSolardharti);
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderWorkSlot('Solardharti', 1, '1st 2 Hrs', $assignWorkCounter, $parsed['slot1'], $rowWorkAssignForSolardharti['work_slot_1_approval'] ?? '0', $isL1, $rowWorkAssignForSolardharti['work_slot_1_reason'] ?? '', $lockTime1);
																		echo renderWorkSlot('Solardharti', 2, '2nd 2 Hrs', $assignWorkCounter, $parsed['slot2'], $rowWorkAssignForSolardharti['work_slot_2_approval'] ?? '0', $isL2, $rowWorkAssignForSolardharti['work_slot_2_reason'] ?? '', $lockTime2);
																		echo renderWorkSlot('Solardharti', 3, '3rd 2 Hrs', $assignWorkCounter, $parsed['slot3'], $rowWorkAssignForSolardharti['work_slot_3_approval'] ?? '0', $isL3, $rowWorkAssignForSolardharti['work_slot_3_reason'] ?? '', $lockTime3);
																		echo renderWorkSlot('Solardharti', 4, '4th 2 Hrs', $assignWorkCounter, $parsed['slot4'], $rowWorkAssignForSolardharti['work_slot_4_approval'] ?? '0', $isL4, $rowWorkAssignForSolardharti['work_slot_4_reason'] ?? '', $lockTime4);
																		echo renderWorkSlot('Solardharti', 5, 'Summary', $assignWorkCounter, $parsed['slot5'], $rowWorkAssignForSolardharti['work_slot_5_approval'] ?? '0', $isL5, $rowWorkAssignForSolardharti['work_slot_5_reason'] ?? '', $lockTime5);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeSolardharti<?php echo $assignWorkCounter; ?>"
																			name="workDetailsByEmployeeSolardharti<?php echo $assignWorkCounter; ?>"><?php echo htmlspecialchars($rowWorkAssignForSolardharti['work_details_by_employee']); ?></textarea>
																	</div>
																	<div class="text-center mt-1">
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-success mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','completeWork','<?php echo $function->dataEncryption($rowWorkAssignForSolardharti['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Solardharti','workDetailsByEmployeeSolardharti<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-check"></i></button>
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-danger mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','notCompleteWork','<?php echo $function->dataEncryption($rowWorkAssignForSolardharti['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Solardharti','workDetailsByEmployeeSolardharti<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-x"></i></button>
																	</div>
																	<?php
																} else {
																	echo displayWorkSlotsReadOnly($rowWorkAssignForSolardharti);
																}
																?>
															</td>
															<td>
																<?php if ($rowWorkAssignForSolardharti) {
																	$parsedTmrw = parseWorkSlots($rowWorkAssignForSolardharti, 'tomorrow_schedule');
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderTomorrowWorkSlot('Solardharti', 1, '1st 2 Hrs', $assignWorkCounter, $parsedTmrw['slot1'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Solardharti', 2, '2nd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot2'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Solardharti', 3, '3rd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot3'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Solardharti', 4, '4th 2 Hrs', $assignWorkCounter, $parsedTmrw['slot4'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Solardharti', 5, 'Summary', $assignWorkCounter, $parsedTmrw['slot5'], $isTmrwLocked);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeSolardharti<?php echo $assignWorkCounter; ?>_Tmrw"
																			name="workDetailsByEmployeeSolardharti<?php echo $assignWorkCounter; ?>_Tmrw"><?php echo htmlspecialchars($rowWorkAssignForSolardharti['tomorrow_schedule']); ?></textarea>
																		<button type="button"
																			class="btn waves-effect waves-light btn-submit-plan" <?php echo $isTmrwBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>_Tmrw','submitTomorrowPlan','<?php echo $function->dataEncryption($rowWorkAssignForSolardharti['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Solardharti','workDetailsByEmployeeSolardharti<?php echo $assignWorkCounter; ?>_Tmrw')">
																			<i class="feather icon-save"></i> Submit Plan</button>
																	</div>
																<?php } else { ?>
																	<span class="badge badge-light-secondary">No record for today</span>
																<?php } ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForSolardharti['work_status'] == 0) {
																	echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																} elseif ($rowWorkAssignForSolardharti['work_status'] == 1) {
																	echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																} else {
																	echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																}
																?>
															</td>
															<td><?php echo $rowWorkAssignForSolardharti['work_status_change_date_time']; ?>
															</td>
															<?php
														}
														?>
													</tr>
													<!-- End of Solardharti Work -->

													<!-- Floorsathi Work -->
													<tr class="table-secondary">
														<?php
														if (mysqli_num_rows($selectWorkAssignForFloorsathi) > 0) {
															?>
															<td>Floorsathi</td>
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForFloorsathi['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForFloorsathi['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForFloorsathi['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
															</td>
															<td><?php echo $rowYestFloorsathi['tomorrow_schedule'] ?? 'N/A'; ?>
															</td>
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForFloorsathi['work_details_by_api']; ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForFloorsathi['work_status_approval'] == 0) {
																	$parsed = parseWorkSlots($rowWorkAssignForFloorsathi);
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderWorkSlot('Floorsathi', 1, '1st 2 Hrs', $assignWorkCounter, $parsed['slot1'], $rowWorkAssignForFloorsathi['work_slot_1_approval'] ?? '0', $isL1, $rowWorkAssignForFloorsathi['work_slot_1_reason'] ?? '', $lockTime1);
																		echo renderWorkSlot('Floorsathi', 2, '2nd 2 Hrs', $assignWorkCounter, $parsed['slot2'], $rowWorkAssignForFloorsathi['work_slot_2_approval'] ?? '0', $isL2, $rowWorkAssignForFloorsathi['work_slot_2_reason'] ?? '', $lockTime2);
																		echo renderWorkSlot('Floorsathi', 3, '3rd 2 Hrs', $assignWorkCounter, $parsed['slot3'], $rowWorkAssignForFloorsathi['work_slot_3_approval'] ?? '0', $isL3, $rowWorkAssignForFloorsathi['work_slot_3_reason'] ?? '', $lockTime3);
																		echo renderWorkSlot('Floorsathi', 4, '4th 2 Hrs', $assignWorkCounter, $parsed['slot4'], $rowWorkAssignForFloorsathi['work_slot_4_approval'] ?? '0', $isL4, $rowWorkAssignForFloorsathi['work_slot_4_reason'] ?? '', $lockTime4);
																		echo renderWorkSlot('Floorsathi', 5, 'Summary', $assignWorkCounter, $parsed['slot5'], $rowWorkAssignForFloorsathi['work_slot_5_approval'] ?? '0', $isL5, $rowWorkAssignForFloorsathi['work_slot_5_reason'] ?? '', $lockTime5);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeFloorsathi<?php echo $assignWorkCounter; ?>"
																			name="workDetailsByEmployeeFloorsathi<?php echo $assignWorkCounter; ?>"><?php echo htmlspecialchars($rowWorkAssignForFloorsathi['work_details_by_employee']); ?></textarea>
																	</div>
																	<div class="text-center mt-1">
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-success mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','completeWork','<?php echo $function->dataEncryption($rowWorkAssignForFloorsathi['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Floorsathi','workDetailsByEmployeeFloorsathi<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-check"></i></button>
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-danger mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','notCompleteWork','<?php echo $function->dataEncryption($rowWorkAssignForFloorsathi['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Floorsathi','workDetailsByEmployeeFloorsathi<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-x"></i></button>
																	</div>
																	<?php
																} else {
																	echo displayWorkSlotsReadOnly($rowWorkAssignForFloorsathi);
																}
																?>
															</td>
															<td>
																<?php if ($rowWorkAssignForFloorsathi) {
																	$parsedTmrw = parseWorkSlots($rowWorkAssignForFloorsathi, 'tomorrow_schedule');
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderTomorrowWorkSlot('Floorsathi', 1, '1st 2 Hrs', $assignWorkCounter, $parsedTmrw['slot1'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Floorsathi', 2, '2nd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot2'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Floorsathi', 3, '3rd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot3'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Floorsathi', 4, '4th 2 Hrs', $assignWorkCounter, $parsedTmrw['slot4'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Floorsathi', 5, 'Summary', $assignWorkCounter, $parsedTmrw['slot5'], $isTmrwLocked);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeFloorsathi<?php echo $assignWorkCounter; ?>_Tmrw"
																			name="workDetailsByEmployeeFloorsathi<?php echo $assignWorkCounter; ?>_Tmrw"><?php echo htmlspecialchars($rowWorkAssignForFloorsathi['tomorrow_schedule']); ?></textarea>
																		<button type="button"
																			class="btn waves-effect waves-light btn-submit-plan" <?php echo $isTmrwBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>_Tmrw','submitTomorrowPlan','<?php echo $function->dataEncryption($rowWorkAssignForFloorsathi['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Floorsathi','workDetailsByEmployeeFloorsathi<?php echo $assignWorkCounter; ?>_Tmrw')">
																			<i class="feather icon-save"></i> Submit Plan</button>
																	</div>
																<?php } else { ?>
																	<span class="badge badge-light-secondary">No record for today</span>
																<?php } ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForFloorsathi['work_status'] == 0) {
																	echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																} elseif ($rowWorkAssignForFloorsathi['work_status'] == 1) {
																	echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																} else {
																	echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																}
																?>
															</td>
															<td><?php echo $rowWorkAssignForFloorsathi['work_status_change_date_time']; ?>
															</td>
															<?php
														}
														?>
													</tr>
													<!-- End of Floorsathi Work -->

													<!-- Chakraplus Work -->
													<tr class="table-secondary">
														<?php
														if (mysqli_num_rows($selectWorkAssignForChakraplus) > 0) {
															?>
															<td>Chakraplus</td>
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForChakraplus['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForChakraplus['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForChakraplus['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
															</td>
															<td><?php echo $rowYestChakraplus['tomorrow_schedule'] ?? 'N/A'; ?>
															</td>
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForChakraplus['work_details_by_api']; ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForChakraplus['work_status_approval'] == 0) {
																	$parsed = parseWorkSlots($rowWorkAssignForChakraplus);
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderWorkSlot('Chakraplus', 1, '1st 2 Hrs', $assignWorkCounter, $parsed['slot1'], $rowWorkAssignForChakraplus['work_slot_1_approval'] ?? '0', $isL1, $rowWorkAssignForChakraplus['work_slot_1_reason'] ?? '', $lockTime1);
																		echo renderWorkSlot('Chakraplus', 2, '2nd 2 Hrs', $assignWorkCounter, $parsed['slot2'], $rowWorkAssignForChakraplus['work_slot_2_approval'] ?? '0', $isL2, $rowWorkAssignForChakraplus['work_slot_2_reason'] ?? '', $lockTime2);
																		echo renderWorkSlot('Chakraplus', 3, '3rd 2 Hrs', $assignWorkCounter, $parsed['slot3'], $rowWorkAssignForChakraplus['work_slot_3_approval'] ?? '0', $isL3, $rowWorkAssignForChakraplus['work_slot_3_reason'] ?? '', $lockTime3);
																		echo renderWorkSlot('Chakraplus', 4, '4th 2 Hrs', $assignWorkCounter, $parsed['slot4'], $rowWorkAssignForChakraplus['work_slot_4_approval'] ?? '0', $isL4, $rowWorkAssignForChakraplus['work_slot_4_reason'] ?? '', $lockTime4);
																		echo renderWorkSlot('Chakraplus', 5, 'Summary', $assignWorkCounter, $parsed['slot5'], $rowWorkAssignForChakraplus['work_slot_5_approval'] ?? '0', $isL5, $rowWorkAssignForChakraplus['work_slot_5_reason'] ?? '', $lockTime5);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeChakraplus<?php echo $assignWorkCounter; ?>"
																			name="workDetailsByEmployeeChakraplus<?php echo $assignWorkCounter; ?>"><?php echo htmlspecialchars($rowWorkAssignForChakraplus['work_details_by_employee']); ?></textarea>
																	</div>
																	<div class="text-center mt-1">
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-success mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','completeWork','<?php echo $function->dataEncryption($rowWorkAssignForChakraplus['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Chakraplus','workDetailsByEmployeeChakraplus<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-check"></i></button>
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-danger mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','notCompleteWork','<?php echo $function->dataEncryption($rowWorkAssignForChakraplus['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Chakraplus','workDetailsByEmployeeChakraplus<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-x"></i></button>
																	</div>
																	<?php
																} else {
																	echo displayWorkSlotsReadOnly($rowWorkAssignForChakraplus);
																}
																?>
															</td>
															<td>
																<?php if ($rowWorkAssignForChakraplus) {
																	$parsedTmrw = parseWorkSlots($rowWorkAssignForChakraplus, 'tomorrow_schedule');
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderTomorrowWorkSlot('Chakraplus', 1, '1st 2 Hrs', $assignWorkCounter, $parsedTmrw['slot1'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Chakraplus', 2, '2nd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot2'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Chakraplus', 3, '3rd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot3'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Chakraplus', 4, '4th 2 Hrs', $assignWorkCounter, $parsedTmrw['slot4'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Chakraplus', 5, 'Summary', $assignWorkCounter, $parsedTmrw['slot5'], $isTmrwLocked);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeChakraplus<?php echo $assignWorkCounter; ?>_Tmrw"
																			name="workDetailsByEmployeeChakraplus<?php echo $assignWorkCounter; ?>_Tmrw"><?php echo htmlspecialchars($rowWorkAssignForChakraplus['tomorrow_schedule']); ?></textarea>
																		<button type="button"
																			class="btn waves-effect waves-light btn-submit-plan" <?php echo $isTmrwBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>_Tmrw','submitTomorrowPlan','<?php echo $function->dataEncryption($rowWorkAssignForChakraplus['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Chakraplus','workDetailsByEmployeeChakraplus<?php echo $assignWorkCounter; ?>_Tmrw')">
																			<i class="feather icon-save"></i> Submit Plan</button>
																	</div>
																<?php } else { ?>
																	<span class="badge badge-light-secondary">No record for today</span>
																<?php } ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForChakraplus['work_status'] == 0) {
																	echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																} elseif ($rowWorkAssignForChakraplus['work_status'] == 1) {
																	echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																} else {
																	echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																}
																?>
															</td>
															<td><?php echo $rowWorkAssignForChakraplus['work_status_change_date_time']; ?>
															</td>
															<?php
														}
														?>
													</tr>
													<!-- End of Chakraplus Work -->

													<!-- Wheelslap Work -->
													<tr class="table-primary">
														<?php
														if (mysqli_num_rows($selectWorkAssignForWheelslap) > 0) {
															?>
															<td>Wheelslap</td>
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForWheelslap['work_details_by_admin']; ?><?php if (!empty($rowWorkAssignForWheelslap['work_pdf'])) { ?><br><a href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForWheelslap['work_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-50" style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
															</td>
															<td><?php echo $rowYestWheelslap['tomorrow_schedule'] ?? 'N/A'; ?>
															</td>
															<td style="width: 250px !important;">
																<?php echo $rowWorkAssignForWheelslap['work_details_by_api']; ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForWheelslap['work_status_approval'] == 0) {
																	$parsed = parseWorkSlots($rowWorkAssignForWheelslap);
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderWorkSlot('Wheelslap', 1, '1st 2 Hrs', $assignWorkCounter, $parsed['slot1'], $rowWorkAssignForWheelslap['work_slot_1_approval'] ?? '0', $isL1, $rowWorkAssignForWheelslap['work_slot_1_reason'] ?? '', $lockTime1);
																		echo renderWorkSlot('Wheelslap', 2, '2nd 2 Hrs', $assignWorkCounter, $parsed['slot2'], $rowWorkAssignForWheelslap['work_slot_2_approval'] ?? '0', $isL2, $rowWorkAssignForWheelslap['work_slot_2_reason'] ?? '', $lockTime2);
																		echo renderWorkSlot('Wheelslap', 3, '3rd 2 Hrs', $assignWorkCounter, $parsed['slot3'], $rowWorkAssignForWheelslap['work_slot_3_approval'] ?? '0', $isL3, $rowWorkAssignForWheelslap['work_slot_3_reason'] ?? '', $lockTime3);
																		echo renderWorkSlot('Wheelslap', 4, '4th 2 Hrs', $assignWorkCounter, $parsed['slot4'], $rowWorkAssignForWheelslap['work_slot_4_approval'] ?? '0', $isL4, $rowWorkAssignForWheelslap['work_slot_4_reason'] ?? '', $lockTime4);
																		echo renderWorkSlot('Wheelslap', 5, 'Summary', $assignWorkCounter, $parsed['slot5'], $rowWorkAssignForWheelslap['work_slot_5_approval'] ?? '0', $isL5, $rowWorkAssignForWheelslap['work_slot_5_reason'] ?? '', $lockTime5);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeWheelslap<?php echo $assignWorkCounter; ?>"
																			name="workDetailsByEmployeeWheelslap<?php echo $assignWorkCounter; ?>"><?php echo htmlspecialchars($rowWorkAssignForWheelslap['work_details_by_employee']); ?></textarea>
																	</div>
																	<div class="text-center mt-1">
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-success mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','completeWork','<?php echo $function->dataEncryption($rowWorkAssignForWheelslap['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Wheelslap','workDetailsByEmployeeWheelslap<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-check"></i></button>
																		<button type="button"
																			class="btn btn-icon rounded-circle btn-danger mr-1 mb-1 waves-effect waves-light"
																			<?php echo $todayBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>','notCompleteWork','<?php echo $function->dataEncryption($rowWorkAssignForWheelslap['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Wheelslap','workDetailsByEmployeeWheelslap<?php echo $assignWorkCounter; ?>')"><i
																				class="feather icon-x"></i></button>
																	</div>
																	<?php
																} else {
																	echo displayWorkSlotsReadOnly($rowWorkAssignForWheelslap);
																}
																?>
															</td>
															<td>
																<?php if ($rowWorkAssignForWheelslap) {
																	$parsedTmrw = parseWorkSlots($rowWorkAssignForWheelslap, 'tomorrow_schedule');
																	?>
																	<div class="work-slots-container"
																		style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																		<?php
																		echo renderTomorrowWorkSlot('Wheelslap', 1, '1st 2 Hrs', $assignWorkCounter, $parsedTmrw['slot1'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Wheelslap', 2, '2nd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot2'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Wheelslap', 3, '3rd 2 Hrs', $assignWorkCounter, $parsedTmrw['slot3'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Wheelslap', 4, '4th 2 Hrs', $assignWorkCounter, $parsedTmrw['slot4'], $isTmrwLocked);
																		echo renderTomorrowWorkSlot('Wheelslap', 5, 'Summary', $assignWorkCounter, $parsedTmrw['slot5'], $isTmrwLocked);
																		?>
																		<textarea style="display:none;"
																			id="workDetailsByEmployeeWheelslap<?php echo $assignWorkCounter; ?>_Tmrw"
																			name="workDetailsByEmployeeWheelslap<?php echo $assignWorkCounter; ?>_Tmrw"><?php echo htmlspecialchars($rowWorkAssignForWheelslap['tomorrow_schedule']); ?></textarea>
																		<button type="button"
																			class="btn waves-effect waves-light btn-submit-plan" <?php echo $isTmrwBtnDisabled; ?>
																			onclick="updateAssignedWorkStatus('<?php echo $assignWorkCounter; ?>_Tmrw','submitTomorrowPlan','<?php echo $function->dataEncryption($rowWorkAssignForWheelslap['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Wheelslap','workDetailsByEmployeeWheelslap<?php echo $assignWorkCounter; ?>_Tmrw')">
																			<i class="feather icon-save"></i> Submit Plan</button>
																	</div>
																<?php } else { ?>
																	<span class="badge badge-light-secondary">No record for today</span>
																<?php } ?>
															</td>
															<td>
																<?php
																if ($rowWorkAssignForWheelslap['work_status'] == 0) {
																	echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																} elseif ($rowWorkAssignForWheelslap['work_status'] == 1) {
																	echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																} else {
																	echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																}
																?>
															</td>
															<td><?php echo $rowWorkAssignForWheelslap['work_status_change_date_time']; ?>
															</td>
															<?php
														}
														?>
													</tr>
													<!-- End of Wheelslap Work -->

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
<script>
	function compileWorkDetails(platform, counter) {
		let slot1 = document.getElementById('slot1_' + platform + counter).value.trim();
		let slot2 = document.getElementById('slot2_' + platform + counter).value.trim();
		let slot3 = document.getElementById('slot3_' + platform + counter).value.trim();
		let slot4 = document.getElementById('slot4_' + platform + counter).value.trim();
		let slot5 = document.getElementById('slot5_' + platform + counter).value.trim();

		let parts = [];
		if (slot1) parts.push("1st 2 Hours: " + slot1);
		if (slot2) parts.push("2nd 2 Hours: " + slot2);
		if (slot3) parts.push("3rd 2 Hours: " + slot3);
		if (slot4) parts.push("4th 2 Hours: " + slot4);
		if (slot5) parts.push("Final Summary: " + slot5);

		document.getElementById('workDetailsByEmployee' + platform + counter).value = parts.join(' / ');
	}

	function autoResizeTextarea(el) {
		if (el.scrollHeight === 0) return; // Skip calculation if the element is currently hidden

		el.style.height = 'auto'; // Reset the height so it shrinks on deletion
		el.style.height = (el.scrollHeight + 2) + 'px'; // Expand smoothly based on the exact scroll height
	}
</script>
<!-- Lenstax Assign Work -->
<!-- Cash Transaction -->
<section id="dashboard-ecommerce">
	<div class="row">
		<div class="col-12">
			<div class="card employee-section-card" id="card-cash-transaction" style="display:none;">
				<div class="card-header" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
					<h4 class="card-title"><i class="fa-solid fa-money-bill-wave text-success mr-1"></i> Cash
						Transaction - <?php echo date("d F, Y") ?></h4>
				</div>
				<div class="card-content">
					<div class="table-responsive mt-1">
						<table class="table table-bordered mb-0">
							<thead>
								<tr class="table-primary">
									<th>#</th>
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
								$selectIncomeExpense = mysqli_query($conn, "select * from income_expense_details where added_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' and transaction_date between '" . $todayDateAdmin . "' and '" . $todayDateAdmin . "'");
								while ($rowIncomeExpense = mysqli_fetch_array($selectIncomeExpense)) {
									$totalIncome = $totalIncome + $rowIncomeExpense['credit_amount'];
									$totalExpense = $totalExpense + $rowIncomeExpense['debit_amount'];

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
									<td colspan="3">Total</td>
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
<!-- Chat System UI START -->
<style>
	#chat-widget {
		position: fixed;
		bottom: 20px;
		right: 20px;
		z-index: 9999;
	}

	#chat-toggle-btn {
		width: 60px;
		height: 60px;
		border-radius: 50%;
		background: #1e3a8a;
		color: white;
		font-size: 28px;
		border: none;
		box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
		cursor: pointer;
		display: flex;
		align-items: center;
		justify-content: center;
		transition: transform 0.3s;
	}

	#chat-toggle-btn:hover {
		transform: scale(1.1);
	}

	#chat-box {
		display: none;
		position: fixed;
		bottom: 90px;
		right: 20px;
		width: 350px;
		height: 500px;
		background: #fff;
		border-radius: 12px;
		box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
		flex-direction: column;
		overflow: hidden;
		z-index: 9999;
		border: 1px solid #ddd;
	}

	.chat-header {
		background: #1e3a8a;
		color: white;
		padding: 15px;
		display: flex;
		align-items: center;
		justify-content: space-between;
	}

	.chat-header h5 {
		margin: 0;
		font-size: 16px;
		font-weight: 600;
		color: white;
	}

	.chat-body {
		flex: 1;
		overflow-y: auto;
		background: #efeae2;
		padding: 15px;
		display: flex;
		flex-direction: column;
		gap: 10px;
	}

	.chat-footer {
		background: #f0f0f0;
		padding: 10px;
		display: flex;
		align-items: center;
		gap: 10px;
		border-top: 1px solid #ddd;
	}

	.chat-input {
		flex: 1;
		border: none;
		padding: 10px 15px;
		border-radius: 20px;
		outline: none;
		box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
		color: #000;
	}

	.chat-btn {
		background: transparent;
		border: none;
		color: #1e3a8a;
		font-size: 20px;
		cursor: pointer;
	}

	.chat-btn:focus {
		outline: none;
	}

	#contact-list {
		flex: 1;
		overflow-y: auto;
		background: #fff;
	}

	.contact-item {
		display: flex;
		align-items: center;
		padding: 10px 15px;
		border-bottom: 1px solid #f0f0f0;
		cursor: pointer;
		color: #000;
		transition: background 0.2s;
	}

	.contact-item:hover {
		background: #f5f5f5;
	}

	.message {
		max-width: 80%;
		padding: 8px 12px;
		border-radius: 8px;
		clear: both;
		word-wrap: break-word;
		color: #000;
		font-size: 14px;
		position: relative;
	}

	.message.sent {
		background: #d1e0ff;
		align-self: flex-end;
		border-bottom-right-radius: 0;
	}

	.message.received {
		background: #fff;
		align-self: flex-start;
		border-bottom-left-radius: 0;
		box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
	}

	.message img {
		max-width: 100%;
		border-radius: 5px;
		margin-top: 5px;
	}

	.message audio {
		max-width: 200px;
		margin-top: 5px;
	}

	.chat-time {
		font-size: 10px;
		color: #888;
		text-align: right;
		display: block;
		margin-top: 4px;
	}
</style>

<div id="chat-widget">
	<button id="chat-toggle-btn" onclick="toggleChat()"><i class="fa-brands fa-whatsapp"></i></button>
</div>

<div id="chat-box">
	<div id="chat-contacts" style="display:flex; flex-direction:column; height:100%;">
		<div class="chat-header">
			<h5>Employee Chat</h5>
			<button class="chat-btn" style="color:white;" onclick="toggleChat()"><i
					class="fa-solid fa-times"></i></button>
		</div>
		<div id="contact-list"></div>
	</div>

	<div id="active-chat" style="display: none; height: 100%; flex-direction: column;">
		<div class="chat-header">
			<div style="display:flex; align-items:center;">
				<button class="chat-btn" style="color:white; margin-right:10px;" onclick="showContacts()"><i
						class="fa-solid fa-arrow-left"></i></button>
				<h5 id="active-chat-user">User</h5>
			</div>
		</div>
		<div class="chat-body" id="chat-messages"></div>
		<div class="chat-footer">
			<button class="chat-btn" onclick="document.getElementById('chat-file-input').click()"><i
					class="fa-solid fa-paperclip"></i></button>
			<input type="file" id="chat-file-input" style="display:none" onchange="uploadChatFile()">
			<input type="text" id="chat-message-input" class="chat-input" placeholder="Type a message..."
				onkeypress="if(event.key === 'Enter') sendChatMessage();">
			<button class="chat-btn" id="record-btn" onmousedown="startChatRecording()" onmouseup="stopChatRecording()"
				ontouchstart="startChatRecording()" ontouchend="stopChatRecording()"><i
					class="fa-solid fa-microphone"></i></button>
			<button class="chat-btn" onclick="sendChatMessage()"><i class="fa-solid fa-paper-plane"></i></button>
		</div>
	</div>
</div>

<script>
	let currentChatUser = null;
	let chatInterval = null;
	let chatMediaRecorder = null;
	let chatAudioChunks = [];

	function toggleChat() {
		let box = $('#chat-box');
		if (box.is(':visible')) {
			box.hide();
			clearInterval(chatInterval);
		} else {
			box.css('display', 'flex');
			showContacts();
		}
	}

	function showContacts() {
		$('#active-chat').hide();
		$('#chat-contacts').css('display', 'flex');
		clearInterval(chatInterval);
		currentChatUser = null;

		fetchContacts();
		chatInterval = setInterval(fetchContacts, 3000);
	}

	function fetchContacts() {
		$.post('backendFilesFolders/chatAction', { action: 'get_contacts' }, function (data) {
			let contacts = JSON.parse(data);
			let html = '';
			contacts.forEach(c => {
				let img = 'app-assets/images/portrait/small/avatar-s-11.jpg'; // default fallback
				if (c.user_id === 'group_chat') {
					img = 'https://cdn-icons-png.flaticon.com/512/615/615075.png';
				}
				else if (c.gender == 'female') {
					img = c.image_file ? 'userImage/' + c.image_file : 'app-assets/images/portrait/small/female-user.jpg';
				}
				else {
					img = c.image_file ? 'userImage/' + c.image_file : 'app-assets/images/portrait/small/male-user.jpg';
				}
				let unread = c.unread > 0 ? `<span class="badge badge-danger float-right" style="margin-left:auto;">${c.unread}</span>` : '';

				let lastMsg = '';
				if (c.last_message_type == 'text') lastMsg = c.last_message || '';
				else if (c.last_message_type == 'image') lastMsg = '📷 Image';
				else if (c.last_message_type == 'voice') lastMsg = '🎤 Voice Note';
				else if (c.last_message_type == 'file') lastMsg = '📄 File';

				if (lastMsg.length > 25) lastMsg = lastMsg.substring(0, 25) + '...';

				html += `<div class="contact-item" onclick="openChat('${c.user_id}', '${c.first_name} ${c.last_name}')">
						<img src="${img}" style="width:40px;height:40px;border-radius:50%;margin-right:10px;object-fit:cover;">
						<div style="flex:1; display:flex; flex-direction:column;">
							<div style="display:flex; justify-content:space-between; align-items:center;"><b>${c.first_name} ${c.last_name}</b> ${unread}</div>
							<div style="font-size:12px; color:#666; margin-top:2px;">${lastMsg}</div>
						</div>
					 </div>`;
			});
			$('#contact-list').html(html);
		});
	}

	function openChat(userId, userName) {
		currentChatUser = userId;
		$('#active-chat-user').text(userName);
		$('#chat-contacts').hide();
		$('#active-chat').css('display', 'flex');
		loadChatMessages(true);
		clearInterval(chatInterval);
		chatInterval = setInterval(() => loadChatMessages(false), 3000);
	}

	function loadChatMessages(scrollToBottom = false) {
		if (!currentChatUser) return;
		$.post('backendFilesFolders/chatAction', { action: 'get_messages', receiver_id: currentChatUser }, function (data) {
			let msgs = JSON.parse(data);
			let html = '';
			let currentUserId = '<?php echo $_SESSION["userDataLenstaxCrm"]["user_id"]; ?>';
			msgs.forEach(m => {
				let typeClass = m.sender_id == currentUserId ? 'sent' : 'received';
				let content = '';

				let senderName = '';
				if (currentChatUser === 'group_chat' && m.sender_id != currentUserId) {
					let sName = m.first_name ? (m.first_name + ' ' + (m.last_name || '')) : m.sender_id;
					senderName = `<div style="font-size: 11px; font-weight: bold; color: #1e3a8a; margin-bottom: 2px;">${sName}</div>`;
				}

				if (m.message_type == 'text') content = m.message;
				else if (m.message_type == 'image') content = `<a href="${m.file_path}" target="_blank"><img src="${m.file_path}"></a>`;
				else if (m.message_type == 'voice') content = `<audio controls src="${m.file_path}"></audio>`;
				else if (m.message_type == 'file') content = `<a href="${m.file_path}" target="_blank" style="color:#1e3a8a; text-decoration:underline;"><i class="fa fa-file"></i> Download File</a>`;

				let time = new Date(m.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
				let tick = '';
				if (m.sender_id == currentUserId && currentChatUser !== 'group_chat') {
					tick = m.is_read == 1 ? '<i class="fa-solid fa-check-double" style="color:#34b7f1; margin-left:5px; font-size:10px;" title="Read at ' + (m.read_at ? new Date(m.read_at).toLocaleString() : '') + '"></i>' : '<i class="fa-solid fa-check" style="color:#888; margin-left:5px; font-size:10px;"></i>';
				}
				html += `<div class="message ${typeClass}">${senderName}${content}<span class="chat-time">${time}${tick}</span></div>`;
			});

			let cb = document.getElementById('chat-messages');
			let isAtBottom = cb.scrollHeight - cb.clientHeight <= cb.scrollTop + 50;
			$('#chat-messages').html(html);
			if (scrollToBottom || isAtBottom) {
				cb.scrollTop = cb.scrollHeight;
			}
		});
	}

	function sendChatMessage() {
		let text = $('#chat-message-input').val().trim();
		if (text == '' || !currentChatUser) return;
		$.post('backendFilesFolders/chatAction', { action: 'send_message', receiver_id: currentChatUser, message: text }, function () {
			$('#chat-message-input').val('');
			loadChatMessages(true);
		});
	}

	function uploadChatFile() {
		if (!currentChatUser) return;
		let file = document.getElementById('chat-file-input').files[0];
		if (!file) return;

		let formData = new FormData();
		formData.append('action', 'upload_file');
		formData.append('receiver_id', currentChatUser);
		formData.append('file', file);

		let type = 'file';
		if (file.type.startsWith('image/')) type = 'image';
		formData.append('type', type);

		$.ajax({
			url: 'backendFilesFolders/chatAction', type: 'POST', data: formData, contentType: false, processData: false,
			success: function () {
				document.getElementById('chat-file-input').value = '';
				loadChatMessages(true);
			}
		});
	}

	async function startChatRecording() {
		try {
			let stream = await navigator.mediaDevices.getUserMedia({ audio: true });
			chatMediaRecorder = new MediaRecorder(stream);
			chatAudioChunks = [];
			chatMediaRecorder.ondataavailable = e => { if (e.data.size > 0) chatAudioChunks.push(e.data); };
			chatMediaRecorder.start();
			$('#record-btn').css('color', 'red');
		} catch (err) { alert("Microphone access denied."); }
	}

	function stopChatRecording() {
		if (!chatMediaRecorder) return;
		chatMediaRecorder.onstop = () => {
			$('#record-btn').css('color', '#1e3a8a');
			let audioBlob = new Blob(chatAudioChunks, { type: 'audio/webm' });
			let formData = new FormData();
			formData.append('action', 'upload_file'); formData.append('receiver_id', currentChatUser); formData.append('type', 'voice'); formData.append('file', audioBlob, 'voice.webm');
			$.ajax({ url: 'backendFilesFolders/chatAction', type: 'POST', data: formData, contentType: false, processData: false, success: () => loadChatMessages(true) });
			chatMediaRecorder.stream.getTracks().forEach(t => t.stop());
		};
		chatMediaRecorder.stop();
	}
</script>
<!-- Chat System UI END -->

<!-- Active Employee Today Modal -->
<div class="modal fade" id="activeEmployeeTodayModal" tabindex="-1" role="dialog"
	aria-labelledby="activeEmployeeTodayModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content" style="background: #050b1d; color: #fff; border: 1px solid #1e3765;">
			<div class="modal-header" style="border-bottom: 1px solid #1e3765;">
				<h5 class="modal-title" id="activeEmployeeTodayModalLabel" style="color: #0ee632;">Active Employees
					Today (In Time given, No Out Time)</h5>
				<button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"
					style="color: #fff; text-shadow: none; opacity: 1;">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="table-responsive">
					<table class="table table-bordered text-white">
						<thead>
							<tr class="table-primary" style="color: #071326;">
								<th>#</th>
								<th>Name</th>
								<th>Phone Number</th>
								<th>Designation</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$todayDateAttModal = date("d/m/Y");
							$activeTodayQuery = "SELECT u.first_name, u.middle_name, u.last_name, u.mobile, u.user_roll, r.role, a.in_time FROM master_attendance_punch_details a JOIN user_table u ON a.employee_id = u.user_id LEFT JOIN role_master r ON u.user_roll = r.id WHERE a.fetched_date = '$todayDateAttModal' AND a.in_time IS NOT NULL AND a.in_time != '' AND (a.out_time IS NULL OR a.out_time = '') AND (a.inactive_start_time IS NULL OR a.inactive_start_time = '' OR (a.inactive_end_time IS NOT NULL AND a.inactive_end_time != '')) AND u.status = 'ACTIVE'";
							$activeTodayResult = mysqli_query($conn, $activeTodayQuery);
							if ($activeTodayResult && mysqli_num_rows($activeTodayResult) > 0) {
								$countActiveEmp = 1;
								while ($emp = mysqli_fetch_assoc($activeTodayResult)) {
									$empName = trim($emp['first_name'] . ' ' . $emp['middle_name'] . ' ' . $emp['last_name']);
									$designation = !empty($emp['role']) ? $emp['role'] : "N/A";
									echo "<tr><td>{$countActiveEmp}</td><td>{$empName}</td><td><a href='https://wa.me/91{$emp['mobile']}' target='_blank' style='color: #aebcff;'>{$emp['mobile']}</a></td><td>{$designation}</td></tr>";
									$countActiveEmp++;
								}
							} else {
								echo "<tr><td colspan='4' class='text-center'>No active employees found for today.</td></tr>";
							}
							?>
						</tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer" style="border-top: 1px solid #1e3765;">
				<button type="button" class="btn btn-secondary" data-dismiss="modal"
					data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>
<!-- Cash Transaction -->
<!-- Service Due Date -->
<section id="headers">
	<div class="row" id="table-contexual">
		<div class="col-12">
			<div class="card border-danger employee-section-card" id="card-service-due-date" style="display:none;">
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
										<th>No Of Org</th>
									</tr>
								</thead>
								<tbody class="dark-Text">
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
												$noOfOrganization = mysqli_num_rows(mysqli_query($conn, "select service_subscribe.organization_id from `service_subscribe` join organization_master on service_subscribe.organization_id=organization_master.organization_id where service_subscribe.service_id in (select id from service_master where service_group='6') and organization_master.status='1' and dedicated_manager='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'"));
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
												$noOfOrganization = mysqli_num_rows(mysqli_query($conn, "select service_subscribe.organization_id from `service_subscribe` join organization_master on service_subscribe.organization_id=organization_master.organization_id where service_subscribe.service_id='" . $rowService['id'] . "' and organization_master.status='1' and dedicated_manager='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'"));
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
											<td><?php echo $noOfOrganization; ?></td>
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
<!-- Employee Ledger Details -->
<!-- <section id="headers">
	<div class="row" id="table-contexual">
		<div class="col-12">
			<div class="card border-danger employee-section-card" id="card-employee-ledger" style="display:none;">
				<div class="card-header" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
					<div class="d-flex justify-content-between align-items-center">
						<h4 class="card-title"><i class="fa-solid fa-file-invoice-dollar text-primary mr-1"></i>
							Employee Ledger Details</h4>
						<p class="mb-0"><b><a
									href="employeeLedgerDetailsPresentMonth?value=<?php echo $function->dataEncryption($_SESSION['userDataLenstaxCrm']['user_id']); ?>"
									target="_blank">Click Here</a> For All Transaction</b></p>
					</div>
				</div>
				<div class="card-content">
					<div class="card-body card-dashboard">
						<div class="table-responsive">
							<table class="table table-bordered mb-0">
								<thead>
									<tr class="table-primary">
										<th>Organization Name</th>
										<th>Transaction ID</th>
										<th>Transaction Date</th>
										<th>Particulers Of Invoice</th>
										<th>Received In</th>
										<th>Amount</th>
										<th>Approval Status</th>
										<th>Closing Balance In Hand</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$financial_year = "";
									$firstDate = date("Y-m") . "-01";
									$lastDate = date("Y-m-t");

									$totalAmount = 0.00;
									$totalClosingHandAmount = 0.00;
									$selectWallet = mysqli_query($conn, "select * from wallet_details WHERE user_id='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' and transaction_type='Make Payment' and collection_date between '" . $firstDate . "' and '" . $lastDate . "' order by id asc");
									while ($rowWallet = mysqli_fetch_assoc($selectWallet)) {
										$colourClassTr = "table-default";
										$approvalStatus = "Employee";
										$closingBalanceInHand = "0.00";
										$approvalStatusInWord = "";

										if ($rowWallet['status'] == "0") {
											$colourClassTr = "table-danger";
											$approvalStatus = "Employee";
											$closingBalanceInHand = $rowWallet['collection_amount'];
											$approvalStatusInWord = "In Employee's Wallet";
										} else if ($rowWallet['status'] == "1") {
											$colourClassTr = "table-warning";
											$approvalStatus = "Accounts";
											$approvalStatusInWord = "Accounts Received The Amount";
										} else if ($rowWallet['status'] == "2") {
											$colourClassTr = "table-success";
											$approvalStatus = "Admin";
											$approvalStatusInWord = "Accounts Send The Amount To Admin";
										}
										?>
										<tr>
											<th class="table-info"><a
													href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($rowWallet['collected_from']); ?>"
													target="_blank">
													<?php
													$selectOrganization = mysqli_query($conn, "select * from organization_master where organization_id='" . $rowWallet['collected_from'] . "'");
													$rowOrganization = mysqli_fetch_array($selectOrganization);
													echo $rowOrganization['organization_name'];
													?></a>
											</th>
											<th class="table-info"><a
													href="taxInvoice?value=<?php echo $function->dataEncryption($rowWallet['transaction_id']); ?>"
													target="_blank"><?php echo $rowWallet['transaction_id']; ?></a></th>
											<th class="table-info"><?php echo $rowWallet['collection_date']; ?></th>
											<th class="table-info"><?php echo $rowWallet['particular_details']; ?></th>
											<th class="table-info">
												<?php
												if ($rowWallet['transaction_done_through'] == "1") {
													echo "Cash";
												} else {
													echo "Bank";
												}
												?>
											</th>
											<th class="<?php echo $colourClassTr; ?>">
												<?php echo $rowWallet['collection_amount']; ?>
											</th>
											<th class="<?php echo $colourClassTr; ?>"><?php echo $approvalStatusInWord; ?>
											</th>
											<th class="<?php echo $colourClassTr; ?>"><?php echo $closingBalanceInHand; ?>
											</th>
										</tr>
										<?php
										$totalAmount = $totalAmount + $rowWallet['collection_amount'];
										$totalClosingHandAmount = $totalClosingHandAmount + $closingBalanceInHand;
									}
									?>
								</tbody>
								<tfoot>
									<tr class="table-primary">
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th>Total</th>
										<th><?php echo number_format($totalAmount, 2, ".", ""); ?></th>
										<th>Total</th>
										<th><?php echo number_format($totalClosingHandAmount, 2, ".", ""); ?></th>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section> -->