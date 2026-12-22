<?php
// Helper function for HTML escaping
if (!function_exists('h')) {
	function h($s)
	{
		return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
	}
}

if (!function_exists('formatRevenue')) {
	function formatRevenue($amount)
	{
		if ($amount >= 10000000)
			return '₹' . number_format($amount / 10000000, 2) . 'Cr';
		if ($amount >= 100000)
			return '₹' . number_format($amount / 100000, 2) . 'L';
		if ($amount >= 1000)
			return '₹' . number_format($amount / 1000, 2) . 'K';
		return '₹' . number_format($amount, 2);
	}
}

if (isset($_POST['action']) && $_POST['action'] == 'save_pinned_button') {
	$pinned = json_decode(@file_get_contents('pinned_buttons.json'), true);
	if (!is_array($pinned))
		$pinned = [];

	$btnId = $_POST['btnId'] ?? '';
	$checked = $_POST['checked'] ?? 'false';
	$btnHTML = $_POST['btnHTML'] ?? '';

	if ($checked == 'true') {
		$pinned[$btnId] = $btnHTML;
	} else {
		unset($pinned[$btnId]);
	}
	file_put_contents('pinned_buttons.json', json_encode($pinned));
	echo "success";
	exit;
}

$pinnedButtons = json_decode(@file_get_contents('pinned_buttons.json'), true);
if (!is_array($pinnedButtons))
	$pinnedButtons = [];

$showModal = false;
if (!isset($_SESSION['welcome_modal_shown'])) {
	$showModal = true;
	$_SESSION['welcome_modal_shown'] = true;
}

?>
<style>
	/* OLD STYLE START*/
	.blinking-badge {
		animation: blinker 1.5s linear infinite;
	}

	@keyframes blinker {

		0%,
		100% {
			opacity: 1.0;
		}

		50% {
			opacity: 0.1;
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
		background-image: linear-gradient(to right, #F7971E 0%, #FFD200 51%, #F7971E 100%);
	}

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

	/* Make pinned buttons larger */
	#pinned-notifications-area {
		grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
		gap: 1.5rem;
	}

	#pinned-notifications-area .icon-btn {
		height: 130px !important;
		animation: blinker 1.5s linear infinite;
	}

	#pinned-notifications-area .icon-btn .btn-text {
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
		background-color: #94d4ff !important;
		border-left: 3px solid #0ea5e9 !important;
	}

	.assigned-work-table tbody td.table-warning,
	.assigned-work-table tbody tr.table-warning>td:not(.user-info-cell):not(.date-cell) {
		background-color: #ffea97 !important;
		border-left: 3px solid #f59e0b !important;
	}

	.assigned-work-table tbody td.table-danger,
	.assigned-work-table tbody tr.table-danger>td:not(.user-info-cell):not(.date-cell) {
		background-color: #fee2e2 !important;
		border-left: 3px solid #ef4444 !important;
	}

	.assigned-work-table tbody td.table-success,
	.assigned-work-table tbody tr.table-success>td:not(.user-info-cell):not(.date-cell) {
		background-color: #99ffbc !important;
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
		background-color: #d9d9d9 !important;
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

	.legend-color {
		float: none !important;
	}

	/* OLD STYLE END */

	/* NEW STYLE START*/
	body {
		margin: 0;
		background: #050b1d;
		color: #fff;
		font-family: Segoe UI, sans-serif;
	}

	.dashboard {
		padding: 16px;
	}

	.header {
		display: grid;
		grid-template-columns: 2fr 1fr 1.5fr 1.8fr 1fr;
		gap: 18px;
		align-items: center;
		border-bottom: 1px solid #1e3158;
		padding-bottom: 14px;
	}

	.header h1 {
		font-size: 22px;
		margin: 0
	}

	.header p,
	.header small {
		color: #aebcff;
		font-size: 12px
	}

	.search {
		background: #0c1833;
		border: 1px solid #1e3765;
		border-radius: 12px;
		padding: 14px;
		color: #9fb1df;
	}

	.top-cards {
		display: grid;
		grid-template-columns: repeat(6, 1fr);
		gap: 12px;
		margin: 16px 0;
	}

	.card,
	.panel {
		background: #fff;
		/* border:1px solid #1e3765; */
		border-radius: 14px;
		padding: 16px;
		box-shadow: 0 4px 24px 0 rgba(0, 0, 0, 0.1);
	}

	.chart-panel {
		padding: 16px 16px 38px 16px;
	}

	.card {
		min-height: 95px;
	}

	.report-card i {
		font-size: 30px
	}

	.card h2 {
		margin: 8px 0;
		font-size: 26px;
		color: #e2e8f0;
	}

	.card p {
		margin: 0;
		font-size: 12px;
		color: #e4ecff
	}

	.blue {
		background: linear-gradient(135deg, #2537c8, #075fc4)
	}

	.green {
		background: linear-gradient(135deg, #008f6a, #10c979)
	}

	.orange {
		background: linear-gradient(135deg, #e98500, #ffae00)
	}

	.pink {
		background: linear-gradient(135deg, #c61d69, #ff3d83)
	}

	.cyan {
		background: linear-gradient(135deg, #008d9e, #10c8d2)
	}

	.purple {
		background: linear-gradient(135deg, #4d16a8, #8b35ee)
	}

	.layout {
		display: flex;
		/* grid-template-columns:1fr 2fr; */
		gap: 14px;
	}

	.sectors {
		display: grid;
		grid-template-columns: repeat(4, 1fr);
		gap: 9px;
	}

	.sector {
		border-radius: 14px;
		padding: 18px;
		min-height: 205px;
	}

	.sector h3 {
		font-size: 22px;
		margin: 0;
		color: #e2e8f0;
	}

	.sector small {
		color: #eee
	}

	.sector-grid {
		display: grid;
		grid-template-columns: repeat(4, 1fr);
		text-align: center;
		border-top: 1px solid #ffffff33;
		border-bottom: 1px solid #ffffff33;
		margin: 10px 0 18px 0;
		padding: 12px 0;
	}

	.sector-grid b {
		font-size: 22px
	}

	.progress {
		height: 7px;
		background: #ffffff55;
		border-radius: 20px;
		overflow: hidden;
		margin: 8px 0 18px;
	}

	.progress span {
		display: block;
		height: 100%;
		background: #35eaff;
	}

	.grid-3 {
		display: grid;
		grid-template-columns: 1.1fr 1.6fr 1.1fr;
		gap: 12px;
		margin-top: 14px;
	}

	.grid-4 {
		display: grid;
		grid-template-columns: 1fr 1.5fr;
		gap: 12px;
		margin-top: 14px;
	}

	.donut {
		width: 160px;
		height: 160px;
		border-radius: 50%;
		margin: auto;
		position: relative;
	}

	.donut:after {
		content: "";
		position: absolute;
		inset: 38px;
		background: #fff;
		border-radius: 50%;
	}

	.line-chart {
		height: 180px;
		border-radius: 12px;
		background:
			linear-gradient(#1b2c4a 1px, transparent 1px),
			linear-gradient(90deg, #1b2c4a 1px, transparent 1px);
		background-size: 40px 35px;
	}

	.table {
		width: 100%;
		border-collapse: collapse;
		font-size: 1rem;
	}

	.table th,
	.table td {
		padding: 1rem;
		border-bottom: 1px solid #1d315f;
	}

	.star {
		color: #ffc832
	}

	.activity,
	.task {
		background: #0b1830;
		border-radius: 9px;
		padding: 11px;
		margin-bottom: 10px;
		font-size: 13px;
	}

	.activity {
		display: flex;
		gap: 10px;
		align-items: center;
	}

	.activity img {
		width: 35px;
		height: 35px;
		border-radius: 50%;
	}

	.badge {
		/* float:right; */
		padding: 4px 8px;
		border-radius: 7px;
		background: #ff315f;
	}

	.actions {
		display: grid;
		grid-template-columns: repeat(2, 1fr);
		gap: 10px;
	}

	.action {
		text-align: center;
		padding: 14px 8px;
		border-radius: 10px;
		background: linear-gradient(135deg, #1349c8, #7c31e8);
		font-size: 12px;
	}

	.action i {
		display: block;
		font-size: 22px;
		margin-bottom: 7px;
	}

	@media(max-width:1200px) {

		.top-cards,
		.sectors {
			grid-template-columns: repeat(2, 1fr)
		}

		.layout {
			grid-template-columns: 1fr
		}
	}

	@media(max-width:768px) {

		.header,
		.sectors,
		.grid-3,
		.grid-4 {
			grid-template-columns: 1fr;
		}

		.top-cards {
			grid-template-columns: repeat(2, 1fr);
		}

		.top-cards .card {
			aspect-ratio: 2 / 1.5;
			height: auto;
		}

		.mobilelayout {
			display: block !important;
		}

		.attendance-mobile {
			border-bottom: 1px solid #000;
			margin-bottom: 10px;
		}

		.mobile-report {
			margin-bottom: 0px;
		}
	}

	.bottom-grid {
		display: grid;
		grid-template-columns: 1.5fr 1.5fr;
		gap: 12px;
		margin-top: 14px;
	}

	.bar-chart {
		height: 190px;
		display: flex;
		align-items: end;
		justify-content: space-around;
		gap: 22px;
		padding: 20px 10px 5px;
	}

	/* Bar styles for charts */
	.bar {
		width: 62px;
		border-radius: 8px 8px 0 0;
		background: linear-gradient(180deg, #2786ff, #1255d8);
		position: relative;
		/* Needed for absolute positioning of children */
		z-index: 2;
	}

	.bar-value {
		position: absolute;
		left: 50%;
		transform: translateX(-50%);
		white-space: nowrap;
		font-size: 12px;
		font-weight: bold;
		text-align: center;
	}

	/* Value text displayed above the bar when 0 */
	.bar-value-top {
		bottom: calc(100% + 5px);
		color: #071326;
	}

	/* Value text displayed inside the bar when > 0 */
	.bar-value-inside {
		top: 5px;
		color: #fff;
	}

	/* Small text (sector name) displayed below the bar */
	.gauge {
		width: 180px;
		height: 90px;
		border-radius: 180px 180px 0 0;
		background: conic-gradient(from 270deg, #2be38c 0 75%, #0bc9d2 75% 92%, #1d315f 92%);
		margin: auto;
		position: relative;
	}

	.gauge:after {
		content: attr(data-value);
		position: absolute;
		left: 30px;
		right: 30px;
		bottom: -35px;
		height: 80px;
		background: #fff;
		color: #071326;
		border-radius: 90px 90px 0 0;
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 36px;
		font-weight: 700;
	}

	@media(max-width:768px) {
		.bottom-grid {
			grid-template-columns: 1fr;
		}
	}

	.chart-box {
		height: 220px;
		position: relative;
		margin-top: 18px;
	}

	.chart-grid {
		position: absolute;
		left: 31px;
		right: 11px;
		top: 0;
		bottom: 28px;
		border-left: 1px solid #36558f;
		border-bottom: 1px solid #36558f;
		background-image:
			linear-gradient(to top, #1b2c4a 1px, transparent 1px),
			linear-gradient(to right, #162748 1px, transparent 1px);
		background-size: 100% 20%, 16.666% 100%;
	}

	.y-axis {
		position: absolute;
		left: -10px;
		top: -5px;
		bottom: 28px;
		width: 30px;
		display: flex;
		flex-direction: column;
		justify-content: space-between;
		color: #071326;
		font-size: 11px;
		text-align: right;
	}

	.x-axis {
		position: absolute;
		left: 19px;
		right: -5px;
		bottom: 0;
		display: flex;
		justify-content: space-between;
		color: #071326;
		font-size: 11px;
	}

	.chart-svg {
		position: absolute;
		left: 31px;
		right: 11px;
		top: 0;
		bottom: 28px;
		width: calc(100% - 42px);
		height: calc(100% - 28px);
		overflow: visible;
	}

	.chart-legend {
		display: flex;
		gap: 14px;
		margin-top: 12px;
		font-size: 12px;
		color: #071326;
	}

	.chart-legend span:before {
		content: "";
		width: 10px;
		height: 10px;
		border-radius: 50%;
		display: inline-block;
		margin-right: 6px;
	}

	.legend-green:before {
		background: #31d169
	}

	.legend-blue:before {
		background: #347cff
	}

	.legend-pink:before {
		background: #ff3d83
	}

	.legend-orange:before {
		background: #ff9d16
	}

	.legend-purple:before {
		background: #702dff
	}

	.bar-chart {
		height: 200px;
		/* width: 350px; */
		display: flex;
		align-items: flex-end;
		justify-content: space-around;
		left: 0;
		gap: 22px;
		padding: 25px 10px 0px 42px;
		position: relative;
		border-left: 1px solid #36558f;
		border-bottom: 1px solid #36558f;
		background: repeating-linear-gradient(to top, #1b2c4a 0, #1b2c4a 1px, transparent 1px, transparent 38px);
	}

	.bar-chart:before {
		content: "₹2Cr\A ₹1.5Cr\A ₹1Cr\A ₹50L\A ₹0";
		white-space: pre;
		position: absolute;
		left: 0;
		top: 20px;
		width: 36px;
		text-align: right;
		bottom: -13px;
		line-height: 38px;
		color: #071326;
		font-size: 11px;
	}

	.bar {}

	.percent-chart:before {
		content: "100%\A 75%\A 50%\A 25%\A 0%";
	}

	.card-content p {
		font-size: 1rem;
		font-weight: 500;
	}

	.donut-colure {
		display: grid;
		grid-template-columns: 1.6fr 1.6fr;
	}

	.emp-count {
		padding-right: 5px;
	}

	.layoutPanel {
		background-color: #fff;
	}

	.layoutPanel .panel-title {
		color: #2c2c2c;
	}

	.layoutPanel p {
		color: #071326;
	}

	.line-sector {
		padding: 0 5px;
	}

	.indicat-color p {
		color: #626262;
	}

	/* PERFORMANCE OVERVIEW */
	.chart-wrapper {
		position: relative;
		width: 320px;
		height: 274px;
		margin: 0 auto;
	}

	svg {
		width: 100%;
		height: 100%;
	}

	.grid polygon {
		fill: none;
		stroke: #989a9e;
		stroke-width: 1;
	}

	.axis {
		stroke: #989a9e;
		stroke-width: 1;
	}

	.label {
		fill: #071326;
		font-size: 13px;
		text-anchor: middle;
	}

	.dataset {
		fill-opacity: .14;
		stroke-width: 2.5;
	}

	.blue {
		fill: #35a2ff;
		stroke: #35a2ff;
	}

	.pink {
		fill: #ff4f8b;
		stroke: #ff4f8b;
	}

	.purple {
		fill: #9d5cff;
		stroke: #9d5cff;
	}

	.orange {
		fill: #ffb341;
		stroke: #ffb341;
	}

	.point {
		stroke-width: 2;
		fill: white;
	}

	.legend {
		display: flex;
		justify-content: center;
		flex-wrap: wrap;
		gap: 18px;
		margin-top: 18px;
	}

	.legend-item {
		display: flex;
		align-items: center;
		gap: 8px;
		font-size: 13px;
		color: #071326;
	}

	.dot {
		width: 12px;
		height: 12px;
		border-radius: 3px;
	}

	.dot.blue {
		background: #35a2ff;
	}

	.dot.pink {
		background: #ff4f8b;
	}

	.dot.purple {
		background: #9d5cff;
	}

	.dot.orange {
		background: #ffb341;
	}

	/* PERFORMANCE OVERVIEW END */

	/* ATTENDANCE OVERVIEW RESPONSIVE */
	.attendance-overview-item {
		flex: 1;
		min-width: 0;
		/* Allows the item to shrink below content size */
		display: flex;
		flex-direction: column;
		align-items: center;
		text-align: center;
		padding: 10px 5px;
	}

	/* Small text (sector name) displayed below the bar */
	.bar small {
		position: absolute;
		bottom: -25px;
		left: 50%;
		transform: translateX(-50%);
		white-space: nowrap;
		color: #071326;
	}

	/* Scoped responsive gauges for Attendance section only */
	.attendance-overview-item .gauge {
		width: 100%;
		max-width: 160px;
		height: auto;
		aspect-ratio: 2 / 1;
		border-radius: 160px 160px 0 0;
	}

	.attendance-overview-item .gauge:after {
		left: 15%;
		right: 15%;
		bottom: 0;
		height: 85%;
		border-radius: 160px 160px 0 0;
		font-size: clamp(14px, 1.8vw, 24px);
	}

	/* NEW STYLE END */
</style>

<!-- Card and Notification -->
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
	<!-- <div id="welcomeModal" class="welcome-modal-overlay">
				<div class="welcome-modal-content">
					<button class="welcome-modal-close" onclick="closeWelcomeModal()">&times;</button>

					<div class="modal-profile-container"> -->
	<!-- Column 1: Image -->
	<!-- <div class="modal-profile-pic">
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
						</div> -->

	<!-- Combined Details and About Column -->
	<!-- <div style="flex: 1;">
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
			</div> -->

	<div class="row align-items-stretch">
		<div class="col-lg-8 col-12 mb-2 d-flex flex-column">
			<div class="card mainCard border-success flex-grow-1 d-flex flex-column mb-0 p-0">
				<div class="card-header" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding: 15px;">
					<h4 class="card-title"><i class="fa-solid fa-chart-pie text-success mr-1"></i> Dashboard Overview
					</h4>
				</div>
				<div class="card-content flex-grow-1" style="overflow-y: auto; max-height: 520px;">
					<div class="icon-btn-grid">
						<button type="button" class="icon-btn btn-grad-common btn-grad-1"
							onclick="window.open('organizationFileFilter', '_blank');"
							title="View Active Organizations">
							<span id="orgCount1"
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">...</span>
							<span class="btn-text">Active Org</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-12"
							onclick="window.open('upcomingOrganizationFileFilter', '_blank');"
							title="View Upcoming Organizations">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<span id="upcomimgOrgCount1">...</span> </span>
							<span class="btn-text">Upcoming Org</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-13"
							onclick="window.open('orderUnderOrganization', '_blank');"
							title="এই Organization গুলোর Order ADD আছে">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<span id="countDistinctOrganizationsOrder">...</span> </span>
							<span class="btn-text">Has Order</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-3"
							onclick="window.open('serviceUnderNotOrganization', '_blank');"
							title="এই Organization গুলোর কোনো Service নেই">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<span id="countOrganizationsNoService">...</span> </span>
							<span class="btn-text">No Service</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-2" title="Active Customers">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<?php
								$customerCount1 = mysqli_fetch_assoc(mysqli_query($conn, "select count(distinct(customer_id)) as cnt from organization_master where status='1'"))['cnt'];
								?>
								<span id="customerCount1">...</span> </span>
							<span class="btn-text">Active Cust</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-4"
							onclick="window.open('gstRegularFileFilter', '_blank');" title="GST Regular Files">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<span id="countTotalGstFile">...</span> </span>
							<span class="btn-text">GST Regular</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-5"
							onclick="window.open('gstCompositionFileFilter', '_blank');" title="GST Composition Files">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<span id="countTotalGstCompFile">...</span> </span>
							<span class="btn-text">GST Comp.</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-6"
							onclick="window.open('companyFileFileter','_blank');" title="Company Files">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<span id="countTotalCompanyFile">...</span> </span>
							<span class="btn-text">Company File</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-7"
							onclick="window.open('itFileFileter','_blank');" title="IT Files">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<span id="countTotalItFile">...</span> </span>
							<span class="btn-text">IT File</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-8"
							onclick="window.open('otherFileFilter', '_blank');" title="Other Files">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<span id="countTotalOtherFile">...</span> </span>
							<span class="btn-text">Others File</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-9"
							title="Total Assigned Services">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<span id="countTotalAsignedService">...</span> </span>
							<span class="btn-text">Total Service</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-10" title="Pending Services">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<span id="countPendingAsignedService">...</span> </span>
							<span class="btn-text">Pending Srv</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-11" title="Done Services">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<span id="countDoneAsignedService">...</span> </span>
							<span class="btn-text">Done Srv</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-3" title="Total Target By Admin">
							<span
								style="font-size: 1.2rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<span id="totalTargetByAdmin">...</span> </span>
							<span class="btn-text">Target (Admin)</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-13"
							title="Total Received By Employee">
							<span
								style="font-size: 1.2rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<span id="totalAchivementAmountUser">...</span> </span>
							<span class="btn-text">Recv (Emp)</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-10" id="admin-btn-all-earnings"
							onclick="showEmployeeSection('card-all-employee-earning')"
							title="View All Employee Earnings">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<i class="fa-solid fa-money-bill-trend-up"></i>
							</span>
							<span class="btn-text">All Employee Earning</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-5"
							id="admin-btn-purifylooks-earnings" onclick="showPurifylooksEmployeeSection()"
							title="View Purifylooks Employee Earnings">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<i class="fa-solid fa-scissors"></i>
							</span>
							<span class="btn-text">Purifylooks Earning</span>
						</button>
						<button type="button" id="admin-btn-monthly-recurring"
							class="icon-btn btn-grad-common btn-grad-6"
							onclick="showEmployeeSection('card-monthly-recurring-expense', 'indexAdminDashboardMonthlyRecurringExpense')"
							title="View Monthly Recurring Expenses">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<i class="fa-solid fa-rotate"></i>
							</span>
							<span class="btn-text">Monthly Recurring Expense</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-12"
							onclick="window.open('aboutOrganizationFile', '_blank');" title="About Organization Status">
							<i class="fa-solid fa-circle-info"></i>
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
						<button type="button" class="icon-btn btn-grad-common btn-grad-4"
							onclick="window.open('totalDuesList', '_blank');" title="Total Dues List">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<span id="dueCount">...</span>
							</span>
							<span class="btn-text">Total Dues</span>
						</button>
						<button type="button" class="icon-btn btn-grad-common btn-grad-10"
							onclick="window.open('totalDueListNegativeOrg', '_blank');"
							title="Total Negative Org Dues List">
							<span
								style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
								<i class="fa-solid fa-file-invoice-dollar"></i>
							</span>
							<span class="btn-text">Total Dues Negative Org</span>
						</button>

						<!-- ALL CREDENTIALS BUTTON -->
						<button type="button" class="icon-btn btn-grad-common btn-grad-9"
							onclick="openAllCredentialsModal()" title="All Credentials (IDs & Passwords)">
							<span style="font-size: 1.8rem; font-weight: bold;">
								<i class="fa-solid fa-key"></i>
							</span>
							<span class="btn-text">All Credentials</span>
						</button>
						<!-- END ALL CREDENTIALS BUTTON -->

					</div>
				</div>
			</div>
		</div>
		<div class="col-lg-4 col-12 mb-2 d-flex flex-column">
			<div class="card mainCard chat-application flex-grow-1 d-flex flex-column mb-0 p-0">
				<div class="card-header text-white notices-head"
					style="border-bottom: 1px solid rgba(0,0,0,0.05); padding: 15px;">
					<h4 class="card-title mb-0 text-black"><i class="fa-solid fa-bell mr-1"></i> Notifications</h4>
				</div>
				<div class="card-body p-0 flex-grow-1" style="overflow-y: auto; max-height: 520px; display: flex;">
					<div class="row w-100 m-0">
						<div class="col-6 col-md-6 p-0">
							<div class="icon-btn-grid"
								style="padding: 15px; padding-bottom: 5px; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 1.5rem;">
								<button type="button" class="icon-btn btn-grad-common btn-grad-12" data-toggle="modal"
									data-bs-toggle="modal" data-target="#activeEmployeeTodayModal"
									data-bs-target="#activeEmployeeTodayModal" title="Active Employees Today"
									style="height: 130px;">
									<span
										style="font-size: 2.4rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
										<span id="activeTodayCountNum">...</span>
									</span>
									<span class="btn-text" style="font-size: 0.95rem; margin-top: 12px;">Active
										Today<br><span
											style="font-size: 0.70rem; display: block; margin-top: 4px; line-height: 1.2; font-weight: 500;">এই
											employee'রা আজ উপস্থিত আছেন</span></span>
								</button>
							</div>
						</div>
						<div class="col-6 col-md-6 p-0">
							<div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel"
								<?php if (!empty($pinnedButtons))
									echo 'style="display:none;"'; ?>>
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
														<div
															class="badge badge-pill badge-glow badge-danger mr-1 mb-1 blinking-badge">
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
								Controls
								<button class="carousel-control-prev" type="button"
									data-bs-target="#carouselExampleFade" data-bs-slide="prev">
									<span class="carousel-control-prev-icon" aria-hidden="true"></span>
									<span class="visually-hidden"></span>
								</button>
								<button class="carousel-control-next" type="button"
									data-bs-target="#carouselExampleFade" data-bs-slide="next">
									<span class="carousel-control-next-icon" aria-hidden="true"></span>
									<span class="visually-hidden"></span>
								</button>
							</div>
							<div id="pinned-notifications-area" class="icon-btn-grid" <?php if (empty($pinnedButtons))
								echo 'style="display:none; padding: 15px;"';
							else
								echo 'style="padding: 15px;"'; ?>>
								<?php
								foreach ($pinnedButtons as $id => $html) {
									$html = preg_replace('/<span class="btn-text">.*?<\/span>/s', '<span class="btn-text">এই Organization গুলো Update করতে হবে</span>', $html);
									$html = preg_replace('/<span style="font-size[^>]*>.*?<\/span>/s', '<i class="fa-solid fa-circle-info"></i>', $html);
									echo $html;
								}
								?>
							</div>
						</div>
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

<!-- All Employee Earning Section -->
<div class="card employee-section-card dark-section p-0" id="card-all-employee-earning" style="display:none;">
	<div class="card-header d-flex justify-content-between align-items-center"
		style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
		<div class="d-flex align-items-center flex-wrap" style="gap:10px;">
			<h4 class="card-title mb-0"><i class="fa-solid fa-money-bill-trend-up text-info mr-1"></i> All Employee
				Earnings</h4>
			<a href="listEmployeeEarningDetails" class="btn btn-outline-info btn-sm ml-2"
				style="border-radius: 20px; font-weight: 600; padding: 4px 12px; font-size: 0.8rem; transition: all 0.3s ease;"><i
					class="fa-solid fa-list mr-1"></i> View Earnings List</a>
		</div>
		<div class="d-flex align-items-center"
			style="background: rgba(40, 199, 111, 0.15); padding: 8px 15px; border-radius: 8px; border: 1px solid rgba(40, 199, 111, 0.3);">
			<i class="fa-solid fa-wallet text-success mr-1" style="font-size: 1.2rem;"></i>
			<h4 id="total-need-to-pay" class="card-title mb-0 text-success font-weight-bold"
				style="letter-spacing: 0.5px;">Total Need to Pay: ...</h4>
		</div>
	</div>
	<div class="card-content">
		<div class="card-body">
			<section id="dashboard-all-employee-earning">
				<div class="row">
					<div class="col-12" id="all-employee-earning-grid-container">
						<div class="icon-btn-grid"></div>
					</div>
				</div>
			</section>
		</div>
	</div>
</div>
<!-- End All Employee Earning Section -->

<!-- Purifylooks Employee Earning Section -->
<section class="card employee-section-card dark-section p-0" id="card-purifylooks-employee-earning"
	style="display:none;">
	<div class="row">
		<div class="col-12">
			<div class="card-header d-flex justify-content-between align-items-center"
				style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
				<h4 class="card-title mb-0"><i class="fa-solid fa-scissors text-danger mr-1"></i> Purifylooks Employee
					Earnings</h4>
				<div class="d-flex align-items-center"
					style="background: rgba(234, 84, 85, 0.15); padding: 8px 15px; border-radius: 8px; border: 1px solid rgba(234, 84, 85, 0.3);">
					<i class="fa-solid fa-wallet text-danger mr-1" style="font-size: 1.2rem;"></i>
					<h4 class="card-title mb-0 text-danger font-weight-bold" style="letter-spacing: 0.5px;"
						id="purifylooks-total-amount">Total Need to Pay: ₹0.00</h4>
				</div>
			</div>
			<div class="card-content">
				<div class="card-body">
					<div id="purifylooks-employee-earning-container" class="row">
						<!-- Content loaded via AJAX will appear here -->
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- End Purifylooks Employee Earning Section -->

<!-- Monthly Recurring Expense Section -->
<section class="card employee-section-card dark-section p-0" id="card-monthly-recurring-expense" style="display:none;">
	<div class="card-body">
		<!-- Content loaded via AJAX will appear here -->
	</div>
</section>
<!-- End Monthly Recurring Expense Section -->

<div class="dashboard p-0 pb-3">
	<div class="top-cards">
		<div class="card blue report-card mobile-report">
			<div class="d-flex justify-content-center align-items-center" style="gap: 17px;">
				<div class="card-icon"><i class="fa fa-users"></i></div>
				<div class="card-content">
					<p>Total Employees</p>
					<h2 id="total-employees-val">...</h2>
				</div>
			</div>
		</div>
		<div class="card green report-card mobile-report">
			<div class="d-flex justify-content-center align-items-center" style="gap: 17px;">
				<div class="card-icon"><i class="fa fa-wave-square"></i></div>
				<div class="card-content">
					<p>Active Now</p>
					<h2 id="active-now-val">...</h2>
				</div>
			</div>
		</div>
		<div class="card blue report-card mobile-report">
			<div class="d-flex justify-content-center align-items-center" style="gap: 17px;">
				<div class="card-icon"><i class="fa fa-clipboard"></i></div>
				<div class="card-content">
					<p>Tasks In Assign</p>
					<h2 id="tasks-in-assign-val">...</h2>
				</div>
			</div>
		</div>
		<div class="card orange report-card mobile-report">
			<div class="d-flex justify-content-center align-items-center" style="gap: 17px;">
				<div class="card-icon"><i class="fa fa-circle-check"></i></div>
				<div class="card-content">
					<p>Completed Today</p>
					<h2 id="completed-today-val">...</h2>
				</div>
			</div>
		</div>
		<div class="card pink report-card mobile-report">
			<div class="d-flex justify-content-center align-items-center" style="gap: 17px;">
				<div class="card-icon"><i class="fa fa-clock"></i></div>
				<div class="card-content">
					<p>Pending Tasks</p>
					<h2 id="pending-tasks-val">...</h2>
				</div>
			</div>
		</div>
		<div class="card purple report-card">
			<div class="d-flex justify-content-center align-items-center" style="gap: 17px;">
				<div class="card-icon"><i class="fa fa-indian-rupee-sign"></i></div>
				<div class="card-content">
					<p>Revenue </p>
					<h2 id="revenue-val">...</h2>
				</div>
			</div>
		</div>
	</div>

	<div class="layout">
		<div class="left-layout col-12 p-0">
			<div class="panel layoutPanel">
				<b class="panel-title">BUSINESS SECTORS OVERVIEW</b>
				<div class="sectors" style="margin-top:14px">
					<div class="sector blue">
						<div class="top-sector d-flex">
							<div class="icon-img">
								<img src="https://lenstax.com/testcrm/assets/images/icon/lenstax.png" alt="image"
									class="mr-2" height="60px">
							</div>
							<div class="title-area">
								<h3>Lenstax</h3><small>Taxation Advisory Platform</small>
							</div>
						</div>
						<div class="sector-grid">
							<div class="border-right line-sector emp-count">
								Employees<br><b id="lenstax-employees">...</b></div>
							<div class="border-right line-sector">Tasks<br><b id="lenstax-tasks">...</b></div>
							<div class="border-right line-sector">
								Complete<br><b id="lenstax-completed">...</b></div>
							<div class="line-sector">Pending<br><b id="lenstax-pending">...</b></div>
						</div>
						Performance <span id="lenstax-performance-percent">...</span>%<div class="progress"><span
								id="lenstax-performance-bar" style="width:0%"></span></div>
						<b id="lenstax-revenue">...</b>
					</div>

					<div class="sector pink">
						<div class="top-sector d-flex">
							<div class="icon-img">
								<img src="https://lenstax.com/testcrm/assets/images/icon/saloon.png" alt="image"
									class="mr-2" height="60px">
							</div>
							<div class="title-area">
								<h3>Purify Looks</h3><small>Salon Chain</small>
							</div>
						</div>
						<div class="sector-grid">
							<div class="border-right line-sector emp-count">
								Employees<br><b id="purifylooks-employees">...</b></div>
							<div class="border-right line-sector">Task<br><b id="purifylooks-tasks">...</b>
							</div>
							<div class="border-right line-sector">
								Complete<br><b id="purifylooks-completed">...</b></div>
							<div class="line-sector">Pending<br><b id="purifylooks-pending">...</b></div>
						</div>
						Performance <span id="purifylooks-performance-percent">...</span>%<div class="progress"><span
								id="purifylooks-performance-bar" style="width:0%"></span></div>
						<b id="purifylooks-revenue">...</b>
					</div>

					<div class="sector purple">
						<div class="top-sector d-flex">
							<div class="icon-img">
								<img src="https://lenstax.com/testcrm/assets/images/icon/lenspedia.png" alt="image"
									class="mr-2" height="45px">
							</div>
							<div class="title-area">
								<h3>LensPedia</h3><small>Media & News Channel</small>
							</div>
						</div>
						<div class="sector-grid">
							<div class="border-right line-sector emp-count">
								Employees<br><b id="lenspedia-employees">...</b></div>
							<div class="border-right line-sector">Task<br><b id="lenspedia-tasks">...</b></div>
							<div class="border-right line-sector">
								Complete<br><b id="lenspedia-completed">...</b></div>
							<div class="line-sector">Pending<br><b id="lenspedia-pending">...</b></div>
						</div>
						Performance <span id="lenspedia-performance-percent">...</span>%<div class="progress"><span
								id="lenspedia-performance-bar" style="width:0%"></span></div>
						<b id="lenspedia-revenue">...</b>
					</div>

					<div class="sector orange">
						<div class="top-sector d-flex">
							<div class="icon-img">
								<img src="https://lenstax.com/testcrm/assets/images/icon/eveningdesk.png" alt="image"
									class="mr-2" height="45px">
							</div>
							<div class="title-area">
								<h3>Evening Desk</h3><small>Manpower Agency</small>
							</div>
						</div>
						<div class="sector-grid">
							<div class="border-right emp-count">Employees<br><b id="eveningdesk-employees">...</b></div>
							<div class="border-right line-sector">Task<br><b id="eveningdesk-tasks">...</b>
							</div>
							<div class="border-right line-sector">
								Complete<br><b id="eveningdesk-completed">...</b></div>
							<div class="line-sector">Pending<br><b id="eveningdesk-pending">...</b></div>
						</div>
						Performance <span id="eveningdesk-performance-percent">...</span>%<div class="progress"><span
								id="eveningdesk-performance-bar" style="width:0%"></span></div>
						<b id="eveningdesk-revenue">...</b>
					</div>
				</div>
			</div>

			<div class="grid-3">
				<div class="panel layoutPanel">
					<b class="panel-title">OVERALL TASK STATUS</b><br><br>
					<div id="overall-task-donut" class="donut"
						style="background:conic-gradient(#31d169 0 0%, #ff9d16 0% 100%);">
					</div>
					<div class="chart-legend donut-colure" style="flex-direction: column; gap: 8px; margin-top: 35px;">
						<span class="legend-blue">Assigned: <span id="overall-assigned-count">...</span></span>
						<span class="legend-green">Completed: <span id="overall-completed-percent">...</span>%</span>
						<span class="legend-orange">Pending: <span id="overall-pending-percent">...</span>%</span>
					</div>
				</div>
				<div class="panel layoutPanel">
					<b class="panel-title">TASKS TREND LAST 7 DAYS</b>
					<div class="chart-legend">
						<span class="legend-green">Completed</span>
						<span class="legend-blue">Assigned</span>
						<span class="legend-pink">Pending</span>
					</div>
					<div class="chart-box">
						<div class="y-axis" id="task-trend-y-axis"></div>
						<div class="chart-grid"></div>
						<svg class="chart-svg" viewBox="0 0 420 180" preserveAspectRatio="none">
							<polyline id="task-trend-completed" fill="none" stroke="#31d169" stroke-width="4"
								points="" />
							<polyline id="task-trend-assigned" fill="none" stroke="#347cff" stroke-width="4"
								points="" />
							<polyline id="task-trend-pending" fill="none" stroke="#ff3d83" stroke-width="4" points="" />
							<g id="task-trend-completed-circles" fill="#31d169"></g>
							<g id="task-trend-assigned-circles" fill="#347cff"></g>
							<g id="task-trend-pending-circles" fill="#ff3d83"></g>
						</svg>
						<div class="x-axis" id="task-trend-x-axis"></div>
					</div>
				</div>
				<!-- <div class="panel layoutPanel">
					<b class="panel-title">EMPLOYEE PRESENCE LIVE</b><br><br>
					<?php
					$todayDateAtt = date("d/m/Y");
					$activeEmpQ = mysqli_query($conn, "SELECT user_id FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('1000001','1000029') AND user_roll NOT IN ('17','18')");
					$totalEmpLive = mysqli_num_rows($activeEmpQ);
					$empIdsLive = [];
					while ($r = mysqli_fetch_assoc($activeEmpQ)) {
						$empIdsLive[] = $r['user_id'];
					}
					$presentEmpLive = 0;
					if ($totalEmpLive > 0) {
						$empIdsStrLive = "'" . implode("','", $empIdsLive) . "'";
						$attQLive = mysqli_query($conn, "SELECT COUNT(DISTINCT employee_id) as present_count FROM master_attendance_punch_details WHERE fetched_date='$todayDateAtt' AND employee_id IN ($empIdsStrLive)");
						if ($r = mysqli_fetch_assoc($attQLive)) {
							$presentEmpLive = $r['present_count'];
						}
					}
					$absentEmpLive = $totalEmpLive - $presentEmpLive;
					$presentPerLive = ($totalEmpLive > 0) ? round(($presentEmpLive / $totalEmpLive) * 100) : 0;
					$absentPerLive = ($totalEmpLive > 0) ? (100 - $presentPerLive) : 0;
					?>
					<div class="donut" style="background:conic-gradient(#31d169 0 <?php echo $presentPerLive; ?>%,#ff3d83 <?php echo $presentPerLive; ?>% 100%)"></div>
					<div class="chart-legend donut-colure" style="flex-direction: column; gap: 8px; margin-top: 35px;">
						<span class="legend-green">Present: <?php echo $presentPerLive; ?>% (<?php echo $presentEmpLive; ?>)</span>
						<span class="legend-pink">Absent: <?php echo $absentPerLive; ?>% (<?php echo $absentEmpLive; ?>)</span>
					</div>
				</div> -->
				<div class="panel layoutPanel">
					<b class="panel-title">TASKS PRIORITY</b><br><br>
					<div id="task-priority-donut" class="donut" style="background:conic-gradient(#e9ecef 0% 100%)">
					</div>
					<div id="task-priority-legend" class="chart-legend donut-colure"
						style="flex-direction: column; gap: 8px; margin-top: 30px;">
						<span>Loading...</span>
					</div>
				</div>
			</div>

			<div class="grid-4">
				<div class="panel layoutPanel">
					<b class="panel-title">TOP PERFORMING EMPLOYEES</b><br><br>
					<table class="table" id="top-employees-table">
						<tr>
							<th>#</th>
							<th>Employee</th>
							<th>Sector</th>
							<th>Tasks</th>
							<th>Rating</th>
						</tr>
					</table>
				</div>

				<div class="panel layoutPanel mobilelayout d-flex flex-nowrap justify-content-between align-items-start"
					style="gap: 5px; width: 100%;">
					<div class="attendance-overview-item attendance-mobile">
						<b class="panel-title">LENSTAX ATTENDANCE</b><br><br>
						<div id="lenstax-att-gauge" class="gauge" data-value="...%"
							style="background:conic-gradient(from 270deg at 50% 100%, #31d169 0 0%, #ff3d83 0% 50%, transparent 50%);">
						</div>
						<br><br>
						<p><span
								style="display:inline-block;width:12px;height:12px;background:#31d169;border-radius:50%;margin-right:8px;"></span>Present
							- <span id="lenstax-att-present">...</span></p>
						<p><span
								style="display:inline-block;width:12px;height:12px;background:#ff3d83;border-radius:50%;margin-right:8px;"></span>Absent
							- <span id="lenstax-att-absent">...</span></p>
					</div>
					<div class="attendance-overview-item attendance-mobile">
						<b class="panel-title">PURIFYLOOKS ATTENDANCE</b><br><br>
						<div id="purifylooks-att-gauge" class="gauge" data-value="...%"
							style="background:conic-gradient(from 270deg at 50% 100%, #31d169 0 0%, #ff3d83 0% 50%, transparent 50%);">
						</div>
						<br><br>
						<p><span
								style="display:inline-block;width:12px;height:12px;background:#31d169;border-radius:50%;margin-right:8px;"></span>Present
							- <span id="purifylooks-att-present">...</span></p>
						<p><span
								style="display:inline-block;width:12px;height:12px;background:#ff3d83;border-radius:50%;margin-right:8px;"></span>Absent
							- <span id="purifylooks-att-absent">...</span></p>
					</div>
					<div class="attendance-overview-item attendance-mobile">
						<b class="panel-title">LENSPEDIA ATTENDANCE</b><br><br>
						<div id="lenspedia-att-gauge" class="gauge" data-value="...%"
							style="background:conic-gradient(from 270deg at 50% 100%, #31d169 0 0%, #ff3d83 0% 50%, transparent 50%);">
						</div>
						<br><br>
						<p><span
								style="display:inline-block;width:12px;height:12px;background:#31d169;border-radius:50%;margin-right:8px;"></span>Present
							- <span id="lenspedia-att-present">...</span></p>
						<p><span
								style="display:inline-block;width:12px;height:12px;background:#ff3d83;border-radius:50%;margin-right:8px;"></span>Absent
							- <span id="lenspedia-att-absent">...</span></p>
					</div>
					<div class="attendance-overview-item">
						<b class="panel-title">EVENINGDESK ATTENDANCE</b><br><br>
						<div id="eveningdesk-att-gauge" class="gauge" data-value="...%"
							style="background:conic-gradient(from 270deg at 50% 100%, #31d169 0 0%, #ff3d83 0% 50%, transparent 50%);">
						</div>
						<br><br>
						<p><span
								style="display:inline-block;width:12px;height:12px;background:#31d169;border-radius:50%;margin-right:8px;"></span>Present
							- <span id="eveningdesk-att-present">...</span></p>
						<p><span
								style="display:inline-block;width:12px;height:12px;background:#ff3d83;border-radius:50%;margin-right:8px;"></span>Absent
							- <span id="eveningdesk-att-absent">...</span></p>
					</div>
				</div>
			</div>

			<div class="bottom-grid">
				<div class="panel chart-panel layoutPanel">
					<b class="panel-title">REVENUE BY SECTOR</b><br><br>
					<div class="bar-chart">
						<div id="revenue-bar-lenstax" class="bar" style="height:5px;"> <span
								class="bar-value bar-value-top">...</span>
							<small>Lenstax</small>
						</div>
						<div id="revenue-bar-purifylooks" class="bar" style="height:5px;background:#ff3d83;"> <span
								class="bar-value bar-value-top">...</span>
							<small>Purify</small>
						</div>
						<div id="revenue-bar-lenspedia" class="bar" style="height:5px;background:#8b35ee;"> <span
								class="bar-value bar-value-top">...</span>
							<small>LensPedia</small>
						</div>
						<div id="revenue-bar-eveningdesk" class="bar" style="height:5px;background:#ff9d16;"> <span
								class="bar-value bar-value-top">...</span>
							<small>Evening</small>
						</div>
					</div>
				</div>

				<div class="panel chart-panel layoutPanel">
					<b class="panel-title">PERFORMANCE BY SECTOR</b><br><br>
					<div class="bar-chart percent-chart">
						<div id="perf-bar-lenstax" class="bar" style="height:5px;"> <span
								class="bar-value bar-value-top">...%</span>
							<small>Lenstax</small>
						</div>
						<div id="perf-bar-purifylooks" class="bar" style="height:5px;background:#ff3d83;"> <span
								class="bar-value bar-value-top">...%</span>
							<small>Purify</small>
						</div>
						<div id="perf-bar-lenspedia" class="bar" style="height:5px;background:#8b35ee;"> <span
								class="bar-value bar-value-top">...%</span>
							<small>LensPedia</small>
						</div>
						<div id="perf-bar-eveningdesk" class="bar" style="height:5px;background:#ff9d16;"> <span
								class="bar-value bar-value-top">...%</span>
							<small>Evening</small>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="row" id="employee-report-grids">
	<!-- Activity & Attendance -->
	<div class="col-lg-6 col-12 d-flex">
		<div class="card mainCard flex-fill d-flex flex-column p-0">
			<div class="card-header" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
				<h4 class="card-title"><i class="fa-solid fa-users-gear text-primary mr-1"></i> Activity & Reports
				</h4>
			</div>
			<div class="card-body flex-grow-1">
				<div class="icon-btn-grid">
					<button type="button" class="icon-btn btn-grad-common btn-grad-1"
						onclick="showEmployeeSection('card-attendance-today', 'indexAdminDashboardTodayAttendance')">
						<i class="fa-solid fa-calendar-day"></i>
						<span class="btn-text">Today's Attendance</span>
					</button>
					<button type="button" class="icon-btn btn-grad-common btn-grad-2"
						onclick="showEmployeeSection('card-attendance-week', 'indexAdminDashboardWeekLeave')">
						<i class="fa-solid fa-calendar-week"></i>
						<span class="btn-text">Week Leave Count</span>
					</button>
					<button type="button" class="icon-btn btn-grad-common btn-grad-3"
						onclick="showEmployeeSection('card-assigned-work', 'indexAdminDashboardAssignedWork')">
						<i class="fa-solid fa-clipboard-list"></i>
						<span class="btn-text">Assigned Work</span>
					</button>
					<button type="button" class="icon-btn btn-grad-common btn-grad-8"
						onclick="showEmployeeSection('card-admin-approval', 'indexAdminDashboardAdminApproval')">
						<i class="fa-solid fa-user-check"></i>
						<span class="btn-text">Organization Approval</span>
					</button>
					<button type="button" class="icon-btn btn-grad-common btn-grad-5"
						onclick="window.open('dmOrganizationTable', '_blank');" title="View Organization List">
						<span style="font-size: 1.8rem; font-weight: bold; animation: blinker 1.5s linear infinite;">
							<i class="fa-solid fa-building"></i>
						</span>
						<span class="btn-text">View Organization</span>
					</button>
				</div>
			</div>
		</div>
	</div>

	<!-- Accounts & Reports -->
	<div class="col-lg-6 col-12 d-flex">
		<div class="card mainCard flex-fill d-flex flex-column p-0">
			<div class="card-header" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
				<h4 class="card-title"><i class="fa-solid fa-chart-pie text-success mr-1"></i> Accounts & Links</h4>
			</div>
			<div class="card-body flex-grow-1">
				<div class="icon-btn-grid">
					<button type="button" class="icon-btn btn-grad-common btn-grad-6"
						onclick="showEmployeeSection('card-cash-transaction', 'indexAdminDashboardCashTransaction')">
						<i class="fa-solid fa-money-bill-wave"></i>
						<span class="btn-text">Cash Transaction Today</span>
					</button>
					<button type="button" class="icon-btn btn-grad-common btn-grad-4"
						onclick="showEmployeeSection('card-target-list', 'indexAdminDashboardTargetList')">
						<i class="fa-solid fa-bullseye"></i>
						<span class="btn-text">Target List</span>
					</button>
					<button type="button" class="icon-btn btn-grad-common btn-grad-7"
						onclick="showEmployeeSection('card-service-due-date', 'indexAdminDashboardServiceDueDate')">
						<i class="fa-solid fa-clock"></i>
						<span class="btn-text">Service Due Date</span>
					</button>
					<button type="button" class="icon-btn btn-grad-common btn-grad-5"
						onclick="showEmployeeSection('card-unfinished-services', 'indexAdminDashboardForUnfinishService')">
						<i class="fa-solid fa-triangle-exclamation"></i>
						<span class="btn-text">Unfinished Services</span>
					</button>
					<button type="button" class="icon-btn btn-grad-common btn-grad-9"
						onclick="window.location.href='myOrganization'">
						<i class="fa-solid fa-building"></i>
						<span class="btn-text">My Organization</span>
					</button>
					<button type="button" class="icon-btn btn-grad-common btn-grad-10"
						onclick="window.location.href='cashTransaction'">
						<i class="fa-solid fa-money-check-dollar"></i>
						<span class="btn-text">Cash Transaction Report</span>
					</button>
					<button type="button" class="icon-btn btn-grad-common btn-grad-11"
						onclick="window.location.href='adminApprovalReceive'">
						<i class="fa-solid fa-hand-holding-dollar"></i>
						<span class="btn-text">Approve Received</span>
					</button>
					<button type="button" class="icon-btn btn-grad-common btn-grad-12"
						onclick="window.location.href='adminApprovalPayment'">
						<i class="fa-solid fa-file-invoice-dollar"></i>
						<span class="btn-text">Approve Payment</span>
					</button>
					<button type="button" class="icon-btn btn-grad-common btn-grad-13"
						onclick="window.location.href='closingBalanceReset'">
						<i class="fa-solid fa-scale-balanced"></i>
						<span class="btn-text">Balance Sheet</span>
					</button>
					<button type="button" class="icon-btn btn-grad-common btn-grad-14"
						onclick="window.location.href='cashBankBook'">
						<i class="fa-solid fa-bank"></i>
						<span class="btn-text">Cash Book</span>
					</button>
				</div>
			</div>
		</div>
	</div>
</div>


<script>
	function showEmployeeSection(sectionId, backendUrl = null) {
		$('.employee-section-card').hide();
		const section = $('#' + sectionId);
		let contentContainer = section.find('.card-body');
		// If .card-body doesn't exist, use the section itself as the container.
		if (contentContainer.length === 0) {
			contentContainer = section;
		}

		section.fadeIn(300);

		setTimeout(function () {
			$('html, body').animate({ scrollTop: $('#' + sectionId).offset().top - 80 }, 500);
		}, 50);

		if (backendUrl && !section.data('loaded')) {
			$.ajax({
				url: backendUrl,
				type: 'GET',
				beforeSend: function () { contentContainer.html('<div class="text-center p-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Loading data...</p></div>'); },
				success: function (response) { contentContainer.html(response); section.data('loaded', true); },
				error: function () { contentContainer.html('<div class="text-center p-5"><p class="text-danger">Failed to load content. Please try again.</p></div>'); }
			});
		}
	}

	let purifylooksEarningLoaded = false;
	function showPurifylooksEmployeeSection() {
		showEmployeeSection('card-purifylooks-employee-earning');
		if (!purifylooksEarningLoaded) {
			$("#purifylooks-employee-earning-container").html('<div class="col-12 text-center"><div class="spinner-border text-primary" role="status"></div><p class="mt-1">Fetching Purifylooks employee details...</p></div>');

			$.ajax({
				url: "getPurifylooksEmployeeEarningList",
				type: "POST",
				data: { branch_id: '', designation_id: '', user_id: '' },
				success: function (response) {
					$("#purifylooks-employee-earning-container").html(response);
					purifylooksEarningLoaded = true; // Set flag to true after successful load
				},
				error: function () { $("#purifylooks-employee-earning-container").html('<div class="text-center py-2"><p class="text-danger">Failed to load Purifylooks employee list. Please try again.</p></div>'); }
			});
		}
	}
</script>
<script>
	// Helper function to format revenue numbers
	function formatRevenue(amount) {
		if (amount >= 10000000) return '₹' + (amount / 10000000).toFixed(2) + 'Cr';
		if (amount >= 100000) return '₹' + (amount / 100000).toFixed(2) + 'L';
		if (amount >= 1000) return '₹' + (amount / 1000).toFixed(2) + 'K';
		return '₹' + parseFloat(amount).toFixed(2);
	}
</script>
<script>
	document.addEventListener('DOMContentLoaded', function () {
		fetch('indexAdminDashboardLayoutBackend')
			.then(response => response.json())
			.then(data => {
				if (data.error) {
					console.error('Backend Error:', data.error);
					return;
				}

				// --- Top Cards ---
				document.getElementById('total-employees-val').textContent = data.top_cards.total_employees;
				document.getElementById('active-now-val').textContent = data.top_cards.active_now;
				document.getElementById('tasks-in-assign-val').textContent = data.top_cards.tasks_in_assign;
				document.getElementById('completed-today-val').textContent = data.top_cards.completed_today;
				document.getElementById('pending-tasks-val').textContent = data.top_cards.pending_tasks;
				document.getElementById('revenue-val').textContent = formatRevenue(data.top_cards.revenue);

				// --- Business Sectors ---
				const sectors = ['lenstax', 'purifylooks', 'lenspedia', 'eveningdesk'];
				sectors.forEach(sector => {
					const sectorData = data.sectors[sector];
					document.getElementById(`${sector}-employees`).textContent = sectorData.employees;
					document.getElementById(`${sector}-tasks`).textContent = sectorData.tasks;
					document.getElementById(`${sector}-completed`).textContent = sectorData.completed;
					document.getElementById(`${sector}-pending`).textContent = sectorData.pending;
					document.getElementById(`${sector}-performance-percent`).textContent = sectorData.performance;
					document.getElementById(`${sector}-performance-bar`).style.width = `${sectorData.performance}%`;
					document.getElementById(`${sector}-revenue`).textContent = formatRevenue(sectorData.revenue);
				});

				// --- Overall Task Status ---
				document.getElementById('overall-assigned-count').textContent = data.overall_status.assigned_count;
				document.getElementById('overall-completed-percent').textContent = data.overall_status.completed_percent;
				document.getElementById('overall-pending-percent').textContent = data.overall_status.pending_percent;
				document.getElementById('overall-task-donut').style.background = `conic-gradient(#31d169 0 ${data.overall_status.completed_percent}%, #ff9d16 ${data.overall_status.completed_percent}% 100%)`;

				// --- Task Trend Chart ---
				const trend = data.task_trend;
				const maxData = Math.max(...trend.assigned, ...trend.completed, ...trend.pending, 10);
				const maxValRound = Math.ceil(maxData / 50) * 50 || 50;
				const step = maxValRound / 5;
				const yScale = val => (maxValRound == 0) ? 170 : 170 - (val / maxValRound * 160);

				let yAxisHTML = '';
				for (let i = 5; i >= 0; i--) { yAxisHTML += `<span>${i * step}</span>`; }
				document.getElementById('task-trend-y-axis').innerHTML = yAxisHTML.replace(/<span>0<\/span>$/, '<span>0</span>');

				let xAxisHTML = '';
				trend.days.forEach(day => { xAxisHTML += `<span>${day}</span>`; });
				document.getElementById('task-trend-x-axis').innerHTML = xAxisHTML;

				const getPoints = (d) => d.map((val, i) => `${i * 70},${yScale(val)}`).join(' ');
				const getCircles = (d, label) => d.map((val, i) => `<circle cx="${i * 70}" cy="${yScale(val)}" r="6" style="cursor:pointer;"><title>${label} on ${trend.days[i]}: ${val}</title></circle>`).join('');

				document.getElementById('task-trend-completed').setAttribute('points', getPoints(trend.completed));
				document.getElementById('task-trend-assigned').setAttribute('points', getPoints(trend.assigned));
				document.getElementById('task-trend-pending').setAttribute('points', getPoints(trend.pending));
				document.getElementById('task-trend-completed-circles').innerHTML = getCircles(trend.completed, 'Completed');
				document.getElementById('task-trend-assigned-circles').innerHTML = getCircles(trend.assigned, 'Assigned');
				document.getElementById('task-trend-pending-circles').innerHTML = getCircles(trend.pending, 'Pending');

				// --- Task Priority Donut ---
				const priority = data.task_priority;
				const prioritySectors = { 'Lenstax': '#347cff', 'Purify Looks': '#ff3d83', 'LensPedia': '#702dff', 'Evening Desk': '#ff9d16', 'Ticto': '#17a2b8', 'Gaaoo': '#31d169', 'Lenspedia Memes': '#6f42c1' };
				let totalPriorityTasks = Object.values(priority).reduce((a, b) => a + b, 0);
				let gradientString = "", legendString = "", currentPercentage = 0;

				if (totalPriorityTasks > 0) {
					let percentages = {};
					for (const sName in priority) { if (priority[sName] > 0) percentages[sName] = Math.round((priority[sName] / totalPriorityTasks) * 100); }
					if (Object.keys(percentages).length > 0 && Object.values(percentages).reduce((a, b) => a + b, 0) !== 100) {
						let diff = 100 - Object.values(percentages).reduce((a, b) => a + b, 0);
						let maxKey = Object.keys(percentages).reduce((a, b) => percentages[a] > percentages[b] ? a : b);
						percentages[maxKey] += diff;
					}
					for (const sName in prioritySectors) {
						if (percentages[sName] > 0) {
							gradientString += `${prioritySectors[sName]} ${currentPercentage}% ${currentPercentage + percentages[sName]}%, `;
							currentPercentage += percentages[sName];
							legendString += `<span><span style='display:inline-block;width:10px;height:10px;border-radius:50%;background-color:${prioritySectors[sName]};margin-right:6px;'></span>${sName}: ${percentages[sName]}%</span>`;
						}
					}
					document.getElementById('task-priority-donut').style.background = `conic-gradient(${gradientString.slice(0, -2)})`;
					document.getElementById('task-priority-legend').innerHTML = legendString;
				} else {
					document.getElementById('task-priority-donut').style.background = 'conic-gradient(#e9ecef 0% 100%)';
					document.getElementById('task-priority-legend').innerHTML = '<span>No tasks found for today.</span>';
				}

				// --- Top Performing Employees ---
				let topEmpHTML = '<tr><th>#</th><th>Employee</th><th>Sector</th><th>Tasks</th><th>Rating</th></tr>';
				if (data.top_employees.length > 0) {
					data.top_employees.forEach((emp, i) => {
						let stars = '★☆☆☆☆';
						if (emp.task_count >= 20) stars = '★★★★★';
						else if (emp.task_count >= 15) stars = '★★★★☆';
						else if (emp.task_count >= 10) stars = '★★★☆☆';
						else if (emp.task_count >= 5) stars = '★★☆☆☆';
						topEmpHTML += `<tr><td>${i + 1}</td><td>${emp.first_name} ${emp.last_name}</td><td>${emp.sector}</td><td>${emp.task_count}</td><td class="star">${stars}</td></tr>`;
					});
				} else {
					topEmpHTML += `<tr><td colspan='5' class='text-center'>No top performing employees found</td></tr>`;
				}
				document.getElementById('top-employees-table').innerHTML = topEmpHTML;

				// --- Attendance Gauges ---
				const attSectors = ['lenstax', 'purifylooks', 'lenspedia'];
				attSectors.forEach(sector => {
					const attData = data.attendance[sector];
					const presentPer = attData.total > 0 ? Math.round((attData.present / attData.total) * 100) : 0;
					const gaugePresent = presentPer / 2;
					const gaugeEl = document.getElementById(`${sector}-att-gauge`);
					gaugeEl.dataset.value = `${presentPer}%`;
					gaugeEl.style.background = `conic-gradient(from 270deg at 50% 100%, #31d169 0 ${gaugePresent}%, #ff3d83 ${gaugePresent}% 50%, transparent 50%)`;
					document.getElementById(`${sector}-att-present`).textContent = `${attData.present} (${presentPer}%)`;
					document.getElementById(`${sector}-att-absent`).textContent = `${attData.absent} (${100 - presentPer}%)`;
				});
				// Also update evening desk which mirrors lenspedia
				const eveningDeskAtt = data.attendance['lenspedia'];
				const eveningDeskPresentPer = eveningDeskAtt.total > 0 ? Math.round((eveningDeskAtt.present / eveningDeskAtt.total) * 100) : 0;
				const eveningDeskGaugePresent = eveningDeskPresentPer / 2;
				const eveningDeskGaugeEl = document.getElementById('eveningdesk-att-gauge');
				eveningDeskGaugeEl.dataset.value = `${eveningDeskPresentPer}%`;
				eveningDeskGaugeEl.style.background = `conic-gradient(from 270deg at 50% 100%, #31d169 0 ${eveningDeskGaugePresent}%, #ff3d83 ${eveningDeskGaugePresent}% 50%, transparent 50%)`;
				document.getElementById('eveningdesk-att-present').textContent = `${eveningDeskAtt.present} (${eveningDeskPresentPer}%)`;
				document.getElementById('eveningdesk-att-absent').textContent = `${eveningDeskAtt.absent} (${100 - eveningDeskPresentPer}%)`;

				// --- Revenue & Performance Bar Charts ---
				const chartMaxRevenue = 20000000;
				const maxBarHeight = 152;
				const minVisibleHeight = 5;

				sectors.forEach(sector => {
					const sectorData = data.sectors[sector];
					// Revenue
					const revenueHeight = Math.max(minVisibleHeight, (sectorData.revenue / chartMaxRevenue) * maxBarHeight);
					const revenueBar = document.getElementById(`revenue-bar-${sector}`);
					revenueBar.style.height = `${revenueHeight}px`;
					const revenueValSpan = revenueBar.querySelector('.bar-value');
					revenueValSpan.textContent = formatRevenue(sectorData.revenue);
					revenueValSpan.className = `bar-value ${sectorData.revenue > 10 ? 'bar-value-inside' : 'bar-value-top'}`;

					// Performance
					const perfHeight = Math.max(minVisibleHeight, (sectorData.performance / 100) * maxBarHeight);
					const perfBar = document.getElementById(`perf-bar-${sector}`);
					perfBar.style.height = `${perfHeight}px`;
					const perfValSpan = perfBar.querySelector('.bar-value');
					perfValSpan.textContent = `${sectorData.performance}%`;
					perfValSpan.className = `bar-value ${sectorData.performance > 10 ? 'bar-value-inside' : 'bar-value-top'}`;
				});

			})
			.catch(error => console.error('Error fetching layout data:', error));
	});
</script>

<!-- Unfinished Service Profiles Organization -->
<div class="card employee-section-card dark-section p-0" id="card-unfinished-services" style="display:none;"></div>
<!-- Unfinished Service Profiles Organization -->

<div class="card employee-section-card dark-section p-0" id="card-attendance-week" style="display:none;">
	<div class="card-header" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
		<h4 class="card-title"><i class="fa-solid fa-calendar-week text-primary mr-1"></i> Attendence Count Till this
			Week</h4>
	</div>
	<div class="card-content">
		<div class="card-body">
			<!-- Content will be loaded here via AJAX -->
		</div>
	</div>
</div>
<div class="card employee-section-card dark-section p-0" id="card-attendance-today" style="display:none;">
	<!-- Content will be loaded here via AJAX -->
</div>
<script>
	document.addEventListener('DOMContentLoaded', function () {
		const btnCsv = document.getElementById('btnCsvTodayAttendance');
		if (btnCsv) {
			btnCsv.addEventListener('click', function () {
				const tableEl = document.querySelector('#card-attendance-today table');
				if (!tableEl) return;
				let fileName = 'Today_Attendance_' + '<?php echo date("d_M_Y"); ?>' + '.csv';

				const rows = [];
				const trs = tableEl.querySelectorAll('thead tr, tbody tr');
				trs.forEach(tr => {
					const rowData = [];
					Array.from(tr.children).forEach(td => {
						let text = td.textContent.replace(/\s+/g, ' ').trim();
						text = text.replace(/"/g, '""');
						rowData.push('"' + text + '"');
					});
					rows.push(rowData.join(','));
				});

				const csv = rows.join('\r\n');
				const blob = new Blob(["\uFEFF" + csv], { type: 'text/csv;charset=utf-8;' });
				if (navigator.msSaveBlob) {
					navigator.msSaveBlob(blob, fileName);
				} else {
					const url = URL.createObjectURL(blob);
					const a = document.createElement('a');
					a.href = url;
					a.download = fileName;
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(url);
				}
			});
		}
	});
</script>
<!-- Attendance -->
<!-- Lenstax Assign Work -->
<div class="card employee-section-card dark-section p-0" id="card-assigned-work" style="display:none;">
	<div class="card-header"
		style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px; justify-content: flex-start;">
		<h4 class="card-title"><i class="fa-solid fa-clipboard-list text-warning mr-1"></i> Assigned Work of -
			<?php echo date("d F, Y") ?>
		</h4>
		<?php
		if (in_array(130, $user_roles)) {
			?>
			<button type="button" class="btn btn-outline-info round mr-1 ml-2 waves-effect waves-light"
				onclick="window.open('assignWork', '_blank');">Assign Work</button>
			<?php
		}
		?>
	</div>
	<div class="card-content">
		<div class="card-body">
			<!-- Content will be loaded here via AJAX -->
		</div>
	</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
	document.addEventListener('DOMContentLoaded', function () {
		// Fetch data for the dashboard
		fetch('indexAdminDashboardOverviewBackend')
			.then(response => response.json())
			.then(data => {
				if (data.error) {
					console.error('Backend Error:', data.error);
					return;
				}

				// Populate dashboard overview cards
				document.getElementById('orgCount1').textContent = data.orgCount1;
				document.getElementById('upcomimgOrgCount1').textContent = data.upcomimgOrgCount1;
				document.getElementById('countDistinctOrganizationsOrder').textContent = data.countDistinctOrganizationsOrder;
				document.getElementById('countOrganizationsNoService').textContent = data.countOrganizationsNoService;
				document.getElementById('customerCount1').textContent = data.customerCount1;
				document.getElementById('countTotalGstFile').textContent = data.countTotalGstFile;
				document.getElementById('countTotalGstCompFile').textContent = data.countTotalGstCompFile;
				document.getElementById('countTotalCompanyFile').textContent = data.countTotalCompanyFile;
				document.getElementById('countTotalItFile').textContent = data.countTotalItFile;
				document.getElementById('countTotalOtherFile').textContent = data.countTotalOtherFile;
				document.getElementById('countTotalAsignedService').textContent = data.countTotalAsignedService;
				document.getElementById('countPendingAsignedService').textContent = data.countPendingAsignedService;
				document.getElementById('countDoneAsignedService').textContent = data.countDoneAsignedService;
				document.getElementById('totalTargetByAdmin').textContent = data.totalTargetByAdmin;
				document.getElementById('totalAchivementAmountUser').textContent = data.totalAchivementAmountUser;
				document.getElementById('dueCount').textContent = data.dueCount;
				document.getElementById('activeTodayCountNum').textContent = data.activeTodayCountNum;

				// Populate All Employee Earning section
				document.getElementById('total-need-to-pay').textContent = 'Total Need to Pay: ' + data.totalOverallNeedToPay;

				const employeeGrid = document.querySelector('#all-employee-earning-grid-container .icon-btn-grid');
				employeeGrid.innerHTML = ''; // Clear placeholder

				const colorClasses = ['btn-grad-1', 'btn-grad-2', 'btn-grad-3', 'btn-grad-4', 'btn-grad-5', 'btn-grad-6', 'btn-grad-7', 'btn-grad-8', 'btn-grad-9', 'btn-grad-10', 'btn-grad-11', 'btn-grad-12', 'btn-grad-13'];
				let colorIndex = 0;

				data.allEmployees.forEach(employee => {
					const employeeFullName = [employee.first_name, employee.middle_name, employee.last_name].filter(Boolean).join(' ');
					const earningUrl = `employeeEarningDetails?user_id=${employee.encrypted_user_id}`;
					const currentClass = colorClasses[colorIndex % colorClasses.length];
					colorIndex++;

					const empNtpData = data.employeeNeedToPayData[employee.user_id] || { display: '₹0.00', label: 'Balanced' };
					const ntpDisplay = empNtpData.display;
					const ntpLabel = empNtpData.label;

					let empImage = "app-assets/images/portrait/small/avatar-s-11.jpg";
					if (employee.image_file) {
						empImage = "userImage/" + employee.image_file;
					}

					let ntpSubtext = '';
					if (ntpLabel === 'Carried Forward' || (ntpLabel === 'Need to Pay' && empNtpData.isCarryForward)) {
						ntpSubtext = '<br><span style="font-size:0.68rem; font-weight:500; opacity:0.85;">Carry Forward</span>';
					} else if (ntpLabel === 'Excess Advance') {
						ntpSubtext = '<br><span style="font-size:0.68rem; font-weight:500; opacity:0.85;">Excess Adv.</span>';
					}

					const buttonHtml = `
					<button type="button" class="icon-btn btn-grad-common ${currentClass}" style="height: auto; min-height: 120px; padding: 12px 10px; display: flex; flex-direction: column; justify-content: space-between;" onclick="window.open('${earningUrl}', '_blank');" title="View Earnings for ${employeeFullName}">
						<div style="display: flex; flex-direction: column; align-items: center; margin-bottom: 8px;">
							<img src="${empImage}" alt="Employee Image" height="45" width="45" style="border-radius: 50%; border: 2px solid rgba(255,255,255,0.6); object-fit: cover; margin-bottom: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
							<span class="btn-text" style="margin-top: 0; font-size: 0.85rem; font-weight: 600;">${employeeFullName}</span>
						</div>
						<span class="btn-text w-100" style="background: rgba(0, 0, 0, 0.25); padding: 6px 0; border-radius: 6px; font-size: 0.85rem; font-weight: 700; border: 1px solid rgba(255,255,255,0.15); margin-top: auto; letter-spacing: 0.5px;">
							${ntpDisplay === '—' ? ntpLabel : ntpDisplay + ntpSubtext}
						</span>
					</button>
				`;
					employeeGrid.insertAdjacentHTML('beforeend', buttonHtml);
				});
			})
			.catch(error => console.error('Error fetching dashboard data:', error));
	});
</script>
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
			url: "backendFilesFolders/workStatusBackend",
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

	function updateSlotStatus(platformName, rowId, slotNumber, status, btnElement) {
		if (status === 2) {
			Swal.fire({
				title: 'Reason for Rejection',
				input: 'textarea',
				inputPlaceholder: 'Type your reason here (optional)...',
				showCancelButton: true,
				confirmButtonText: 'Reject',
				allowOutsideClick: () => !Swal.isLoading()
			}).then((result) => {
				if (result.isConfirmed) {
					executeSlotUpdate(platformName, rowId, slotNumber, status, btnElement, result.value || '');
				}
			});
		} else {
			executeSlotUpdate(platformName, rowId, slotNumber, status, btnElement, '');
		}
	}

	function executeSlotUpdate(platformName, rowId, slotNumber, status, btnElement, reason) {
		var datastring = "role=updateSlotStatus&platformName=" + platformName + "&rowId=" + rowId + "&slotNumber=" + slotNumber + "&status=" + status + "&reason=" + encodeURIComponent(reason);
		$.ajax({
			url: "backendFilesFolders/workStatusBackend",
			type: "post",
			data: datastring,
			success: function (result) {
				if (result.trim() === "1") {
					Swal.fire({
						title: 'Success!',
						text: 'Slot status updated successfully.',
						icon: 'success',
						timer: 2000,
						showConfirmButton: false
					});

					var tbodyId = $(btnElement).closest('tbody').attr('id');

					var badgeHtml = '';
					if (status === 1) {
						badgeHtml = ' <span class="badge badge-sm badge-success">Approved</span>';
					} else {
						badgeHtml = ' <span class="badge badge-sm badge-danger">Rejected</span>';
						if (reason && reason.trim() !== '') {
							badgeHtml += '<div class="mt-25 text-danger" style="font-size:10px; text-align:right;">Reason: ' + $('<div>').text(reason).html() + '</div>';
						}
					}
					$(btnElement).closest('.d-inline-flex').replaceWith(badgeHtml);

					if (tbodyId) {
						$.get(window.location.href, function (data) {
							var newDoc = new DOMParser().parseFromString(data, "text/html");
							var newTbody = newDoc.getElementById(tbodyId);
							if (newTbody) {
								$('#' + tbodyId).html(newTbody.innerHTML);
							}
						});
					}
				} else {
					Swal.fire('Error!', 'Could not update slot: ' + result, 'error');
				}
			}
		});
	}
</script>
<script>
	document.addEventListener("DOMContentLoaded", function () {
		// Array of currently pinned buttons from PHP
		const pinnedBtnIds = <?php echo json_encode(array_keys($pinnedButtons)); ?>;

		// Inject checkboxes only into the Dashboard Overview section buttons
		let buttons = document.querySelectorAll('.card.border-success .icon-btn');
		buttons.forEach((btn, index) => {
			if (!btn.id) {
				btn.id = 'admin-btn-' + index;
			}

			let isPinned = pinnedBtnIds.includes(btn.id);
			// Skip adding checkbox to the earnings buttons if it's not meant to be pinned
			if (btn.id === 'admin-btn-all-earnings' || btn.id === 'admin-btn-purifylooks-earnings' || btn.id === 'admin-btn-monthly-recurring') {
				return; // Do not add pin checkbox to this specific button
			}

			let cb = document.createElement('input');
			cb.type = 'checkbox';
			cb.className = 'notify-checkbox';
			cb.setAttribute('data-btn-id', btn.id);
			cb.style.cssText = 'position: absolute; top: 12px; right: 12px; transform: scale(1.5); z-index: 10; cursor: pointer;';
			cb.checked = isPinned;

			cb.onclick = function (e) {
				e.stopPropagation();
				toggleNotification(this);
			};
			btn.appendChild(cb);
		});
	});

	function toggleNotification(checkbox) {
		let btnId = checkbox.getAttribute('data-btn-id');
		let btn = document.getElementById(btnId);

		// Remove the checkbox from the cloned HTML we save to broadcast
		let clone = btn.cloneNode(true);
		let cbInClone = clone.querySelector('.notify-checkbox');
		if (cbInClone) cbInClone.remove();

		// Change text for the pinned notification
		let btnText = clone.querySelector('.btn-text');
		if (btnText) {
			btnText.innerHTML = 'এই Organization গুলো Update করতে হবে';
		}

		// Replace count span with an icon
		let countSpan = clone.querySelector('span[style*="font-size"]');
		if (countSpan) {
			let icon = document.createElement('i');
			icon.className = 'fa-solid fa-circle-info';
			countSpan.parentNode.replaceChild(icon, countSpan);
		}

		let html = clone.outerHTML.replace('id="' + btnId + '"', 'data-original-id="' + btnId + '"');

		let formData = new URLSearchParams();
		formData.append('action', 'save_pinned_button');
		formData.append('btnId', btnId);
		formData.append('checked', checkbox.checked);
		formData.append('btnHTML', html);

		fetch(window.location.href, {
			method: 'POST',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
			body: formData.toString()
		}).then(() => {
			let pinnedArea = document.getElementById('pinned-notifications-area');
			let carousel = document.getElementById('carouselExampleFade');

			if (checkbox.checked) {
				clone.id = btnId + '-pinned';
				pinnedArea.appendChild(clone);
			} else {
				let pinnedBtn = pinnedArea.querySelector('[data-original-id="' + btnId + '"]');
				if (pinnedBtn) pinnedBtn.remove();
			}

			if (pinnedArea.children.length > 0) {
				carousel.style.display = 'none';
				pinnedArea.style.display = 'grid';
			} else {
				carousel.style.display = 'block';
				pinnedArea.style.display = 'none';
			}
		});
	}
</script>
<!-- Lenstax Assign Work -->
<!-- Cash Transaction -->
<div class="card employee-section-card dark-section p-0" id="card-cash-transaction" style="display:none;">
	<div class="card-body">
		<!-- Content will be loaded here via AJAX -->
	</div>
</div>
<!-- Cash Transaction -->
<!-- Admin Approval For New Lead Organization -->
<div class="card employee-section-card dark-section p-0" id="card-admin-approval" style="display:none;">
	<div class="card-body">
		<!-- Content will be loaded here via AJAX -->
	</div>
</div>
<!-- Admin Approval For New Lead Organization -->
<!-- Target List -->
<div class="card employee-section-card dark-section p-0" id="card-target-list" style="display:none;">
	<div class="card-body">
		<!-- Content will be loaded here via AJAX -->
	</div>
</div>
<!-- Target List -->
<!-- Service Due Date -->
<div class="card employee-section-card dark-section p-0" id="card-service-due-date" style="display:none;">
	<div class="card-body">
		<!-- Content will be loaded here via AJAX -->
	</div>
</div>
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

<!-- Active Employee Today Modal -->
<div class="modal fade" id="activeEmployeeTodayModal" tabindex="-1" role="dialog"
	aria-labelledby="activeEmployeeTodayModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content" style="background: #050b1d; color: #fff; border: 1px solid #1e3765;">
			<div class="modal-header" style="border-bottom: 1px solid #1e3765;">
				<h5 class="modal-title" id="activeEmployeeTodayModalLabel" style="color: #62e909;">Active Employees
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
								<th>In Time</th>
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
									$inTime12 = !empty($emp['in_time']) ? date('h:i A', strtotime($emp['in_time'])) : '';
									echo "<tr><td>{$countActiveEmp}</td><td>{$empName}</td><td><a href='https://wa.me/91{$emp['mobile']}' target='_blank' style='color: #aebcff;'>{$emp['mobile']}</a></td><td>{$designation}</td><td>{$inTime12}</td></tr>";
									$countActiveEmp++;
								}
							} else {
								echo "<tr><td colspan='5' class='text-center'>No active employees found for today.</td></tr>";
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

<!-- ============================================================ -->
<!-- ALL CREDENTIALS MODAL STYLES -->
<!-- ============================================================ -->
<style>
	/* ── All Credentials Modal ── */
	#allCredentialsModal {
		display: none;
		position: fixed;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		z-index: 99999;
		background: rgba(5, 11, 29, 0.85);
		backdrop-filter: blur(8px);
		-webkit-backdrop-filter: blur(8px);
		justify-content: center;
		align-items: flex-start;
		padding: 20px;
		box-sizing: border-box;
		overflow-y: auto;
	}

	#allCredentialsModal.show {
		display: flex;
	}

	.cred-modal-box {
		width: 100%;
		max-width: 1100px;
		margin: auto;
		background: linear-gradient(145deg, #0c1833, #0f2040);
		border: 1px solid rgba(99, 102, 241, 0.35);
		border-radius: 20px;
		box-shadow: 0 25px 60px rgba(0, 0, 0, 0.6), 0 0 0 1px rgba(99, 102, 241, 0.15);
		overflow: hidden;
	}

	.cred-modal-header {
		background: linear-gradient(135deg, #1e1b4b, #312e81);
		padding: 20px 28px;
		display: flex;
		align-items: center;
		justify-content: space-between;
		border-bottom: 1px solid rgba(99, 102, 241, 0.3);
	}

	.cred-modal-header h4 {
		margin: 0;
		color: #c7d2fe;
		font-size: 1.25rem;
		font-weight: 700;
		letter-spacing: 0.5px;
	}

	.cred-modal-header h4 i {
		color: #818cf8;
		margin-right: 10px;
	}

	.cred-modal-close-btn {
		background: rgba(99, 102, 241, 0.15);
		border: 1px solid rgba(99, 102, 241, 0.35);
		color: #a5b4fc;
		width: 36px;
		height: 36px;
		border-radius: 50%;
		font-size: 1.1rem;
		cursor: pointer;
		transition: all 0.25s;
		display: flex;
		align-items: center;
		justify-content: center;
	}

	.cred-modal-close-btn:hover {
		background: rgba(239, 68, 68, 0.25);
		border-color: #ef4444;
		color: #fca5a5;
		transform: rotate(90deg);
	}

	.cred-toolbar {
		padding: 16px 22px;
		display: flex;
		flex-wrap: wrap;
		gap: 10px;
		align-items: center;
		border-bottom: 1px solid rgba(99, 102, 241, 0.15);
	}

	.cred-search-input {
		flex: 1;
		min-width: 200px;
		background: rgba(255, 255, 255, 0.05);
		border: 1px solid rgba(99, 102, 241, 0.3);
		border-radius: 10px;
		padding: 9px 14px;
		color: #e0e7ff;
		font-size: 0.875rem;
		outline: none;
		transition: border-color 0.25s;
	}

	.cred-search-input:focus {
		border-color: #818cf8;
		box-shadow: 0 0 0 3px rgba(129, 140, 248, 0.15);
	}

	.cred-search-input::placeholder {
		color: #64748b;
	}

	.cred-cat-select {
		background: rgba(255, 255, 255, 0.05);
		border: 1px solid rgba(99, 102, 241, 0.3);
		border-radius: 10px;
		padding: 9px 14px;
		color: #e0e7ff;
		font-size: 0.875rem;
		outline: none;
		cursor: pointer;
	}

	.cred-cat-select option {
		background: #0c1833;
	}

	.cred-btn {
		padding: 9px 18px;
		border-radius: 10px;
		font-size: 0.85rem;
		font-weight: 600;
		border: none;
		cursor: pointer;
		transition: all 0.25s;
		display: flex;
		align-items: center;
		gap: 6px;
	}

	.cred-btn-primary {
		background: linear-gradient(135deg, #6366f1, #8b5cf6);
		color: white;
	}

	.cred-btn-primary:hover {
		transform: translateY(-1px);
		box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
	}

	.cred-btn-success {
		background: linear-gradient(135deg, #10b981, #059669);
		color: white;
	}

	.cred-btn-success:hover {
		transform: translateY(-1px);
		box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
	}

	.cred-btn-csv {
		background: linear-gradient(135deg, #f59e0b, #d97706);
		color: white;
	}

	.cred-btn-csv:hover {
		transform: translateY(-1px);
		box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
	}

	.cred-table-wrap {
		padding: 0 22px 20px;
		overflow-x: auto;
	}

	.cred-table {
		width: 100%;
		border-collapse: separate;
		border-spacing: 0;
		margin-top: 14px;
		font-size: 0.84rem;
	}

	.cred-table thead th {
		background: rgba(99, 102, 241, 0.12);
		color: #a5b4fc;
		font-weight: 600;
		text-transform: uppercase;
		letter-spacing: 0.04em;
		font-size: 0.75rem;
		padding: 12px 14px;
		border-bottom: 1px solid rgba(99, 102, 241, 0.25);
		white-space: nowrap;
	}

	.cred-table tbody tr {
		transition: background 0.2s;
	}

	.cred-table tbody tr:hover {
		background: rgba(99, 102, 241, 0.07);
	}

	.cred-table tbody td {
		padding: 11px 14px;
		color: #cbd5e1;
		border-bottom: 1px solid rgba(255, 255, 255, 0.04);
		vertical-align: middle;
	}

	.cred-platform-badge {
		display: inline-flex;
		align-items: center;
		gap: 8px;
		background: rgba(99, 102, 241, 0.15);
		border: 1px solid rgba(99, 102, 241, 0.25);
		border-radius: 20px;
		padding: 4px 12px;
		color: #c7d2fe;
		font-weight: 600;
		font-size: 0.82rem;
	}

	.cred-password-cell {
		position: relative;
		display: flex;
		align-items: center;
		gap: 6px;
	}

	.cred-password-text {
		filter: blur(4px);
		transition: filter 0.2s;
		user-select: none;
		font-family: monospace;
		color: #86efac;
	}

	.cred-password-text.revealed {
		filter: none;
		user-select: text;
	}

	.cred-eye-btn {
		background: none;
		border: none;
		color: #64748b;
		cursor: pointer;
		padding: 0;
		font-size: 0.9rem;
		transition: color 0.2s;
	}

	.cred-eye-btn:hover {
		color: #a5b4fc;
	}

	.cred-copy-btn {
		background: none;
		border: none;
		color: #64748b;
		cursor: pointer;
		padding: 0;
		font-size: 0.85rem;
		transition: color 0.2s;
	}

	.cred-copy-btn:hover {
		color: #10b981;
	}

	.cred-action-btn {
		background: none;
		border: none;
		padding: 5px 8px;
		border-radius: 7px;
		cursor: pointer;
		font-size: 0.85rem;
		transition: all 0.2s;
	}

	.cred-edit-btn {
		color: #60a5fa;
	}

	.cred-edit-btn:hover {
		background: rgba(96, 165, 250, 0.15);
		color: #93c5fd;
	}

	.cred-del-btn {
		color: #f87171;
	}

	.cred-del-btn:hover {
		background: rgba(248, 113, 113, 0.15);
		color: #fca5a5;
	}

	.cred-empty-state {
		text-align: center;
		padding: 50px 20px;
		color: #64748b;
	}

	.cred-empty-state i {
		font-size: 3rem;
		color: rgba(99, 102, 241, 0.3);
		display: block;
		margin-bottom: 14px;
	}

	/* ── Add/Edit Sub-Modal ── */
	#credFormOverlay {
		display: none;
		position: fixed;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		z-index: 100001;
		background: rgba(0, 0, 0, 0.6);
		backdrop-filter: blur(4px);
		justify-content: center;
		align-items: center;
		padding: 20px;
		box-sizing: border-box;
	}

	#credFormOverlay.show {
		display: flex;
	}

	.cred-form-box {
		width: 100%;
		max-width: 560px;
		background: linear-gradient(145deg, #0e1c3d, #141f42);
		border: 1px solid rgba(99, 102, 241, 0.35);
		border-radius: 18px;
		box-shadow: 0 20px 50px rgba(0, 0, 0, 0.7);
		padding: 28px;
	}

	.cred-form-box h5 {
		color: #c7d2fe;
		font-weight: 700;
		margin: 0 0 20px;
		display: flex;
		align-items: center;
		gap: 10px;
	}

	.cred-form-group {
		margin-bottom: 14px;
	}

	.cred-form-group label {
		display: block;
		color: #94a3b8;
		font-size: 0.8rem;
		text-transform: uppercase;
		letter-spacing: 0.05em;
		margin-bottom: 6px;
		font-weight: 600;
	}

	.cred-form-control {
		width: 100%;
		background: rgba(255, 255, 255, 0.05);
		border: 1px solid rgba(99, 102, 241, 0.25);
		border-radius: 10px;
		padding: 10px 14px;
		color: #e0e7ff;
		font-size: 0.875rem;
		outline: none;
		box-sizing: border-box;
		transition: border-color 0.25s;
	}

	.cred-form-control:focus {
		border-color: #818cf8;
		box-shadow: 0 0 0 3px rgba(129, 140, 248, 0.15);
	}

	.cred-form-control::placeholder {
		color: #475569;
	}

	.cred-form-row {
		display: grid;
		grid-template-columns: 1fr 1fr;
		gap: 12px;
	}

	.cred-form-actions {
		display: flex;
		justify-content: flex-end;
		gap: 10px;
		margin-top: 22px;
	}

	.cred-btn-cancel {
		background: rgba(255, 255, 255, 0.07);
		color: #94a3b8;
		border: 1px solid rgba(255, 255, 255, 0.1);
	}

	.cred-btn-cancel:hover {
		background: rgba(255, 255, 255, 0.12);
		color: #e0e7ff;
	}

	/* ── CSV Upload Sub-Modal ── */
	#credCsvOverlay {
		display: none;
		position: fixed;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		z-index: 100002;
		background: rgba(0, 0, 0, 0.6);
		backdrop-filter: blur(4px);
		justify-content: center;
		align-items: center;
		padding: 20px;
		box-sizing: border-box;
	}

	#credCsvOverlay.show {
		display: flex;
	}

	.cred-csv-box {
		width: 100%;
		max-width: 500px;
		background: linear-gradient(145deg, #0e1c3d, #141f42);
		border: 1px solid rgba(245, 158, 11, 0.35);
		border-radius: 18px;
		box-shadow: 0 20px 50px rgba(0, 0, 0, 0.7);
		padding: 28px;
	}

	.cred-csv-box h5 {
		color: #fde68a;
		font-weight: 700;
		margin: 0 0 16px;
		display: flex;
		align-items: center;
		gap: 10px;
	}

	.cred-csv-drop {
		border: 2px dashed rgba(245, 158, 11, 0.4);
		border-radius: 14px;
		padding: 30px 20px;
		text-align: center;
		color: #94a3b8;
		cursor: pointer;
		transition: all 0.25s;
		margin-bottom: 16px;
	}

	.cred-csv-drop:hover,
	.cred-csv-drop.drag-over {
		border-color: #f59e0b;
		background: rgba(245, 158, 11, 0.06);
		color: #fde68a;
	}

	.cred-csv-drop i {
		font-size: 2.2rem;
		color: rgba(245, 158, 11, 0.5);
		display: block;
		margin-bottom: 8px;
	}

	.cred-csv-note {
		background: rgba(245, 158, 11, 0.07);
		border: 1px solid rgba(245, 158, 11, 0.2);
		border-radius: 10px;
		padding: 12px 14px;
		color: #fbbf24;
		font-size: 0.8rem;
		line-height: 1.6;
	}

	.cred-toast {
		position: fixed;
		bottom: 24px;
		right: 24px;
		z-index: 200000;
		background: #0f2040;
		border: 1px solid rgba(99, 102, 241, 0.35);
		border-radius: 12px;
		padding: 14px 20px;
		color: #e0e7ff;
		font-size: 0.88rem;
		max-width: 340px;
		box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
		transform: translateY(80px);
		opacity: 0;
		transition: all 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275);
		display: flex;
		align-items: center;
		gap: 10px;
	}

	.cred-toast.show {
		transform: translateY(0);
		opacity: 1;
	}

	.cred-toast.success {
		border-color: rgba(16, 185, 129, 0.5);
	}

	.cred-toast.error {
		border-color: rgba(239, 68, 68, 0.5);
	}

	.cred-url-link {
		color: #60a5fa;
		text-decoration: none;
		font-size: 0.8rem;
	}

	.cred-url-link:hover {
		color: #93c5fd;
		text-decoration: underline;
	}

	.cred-cat-chip {
		display: inline-block;
		background: rgba(139, 92, 246, 0.15);
		border: 1px solid rgba(139, 92, 246, 0.3);
		color: #c4b5fd;
		border-radius: 20px;
		padding: 2px 10px;
		font-size: 0.75rem;
		font-weight: 600;
	}

	@media (max-width: 640px) {
		.cred-form-row {
			grid-template-columns: 1fr;
		}

		.cred-toolbar {
			flex-direction: column;
		}

		.cred-search-input {
			min-width: 100%;
		}
	}
</style>

<!-- ============================================================ -->
<!-- ALL CREDENTIALS MODAL HTML -->
<!-- ============================================================ -->
<div id="allCredentialsModal">
	<div class="cred-modal-box">
		<!-- Header -->
		<div class="cred-modal-header">
			<h4><i class="fa-solid fa-key"></i> All Credentials</h4>
			<button class="cred-modal-close-btn" onclick="closeAllCredentialsModal()" title="Close">
				<i class="fa-solid fa-xmark"></i>
			</button>
		</div>
		<!-- Toolbar -->
		<div class="cred-toolbar">
			<input type="text" id="credSearchInput" class="cred-search-input"
				placeholder="&#128269; Search by platform, ID, notes..." oninput="loadCredentials()">
			<select id="credCatFilter" class="cred-cat-select" onchange="loadCredentials()">
				<option value="All">All Categories</option>
			</select>
			<button class="cred-btn cred-btn-primary" onclick="openCredForm('add')" title="Add New Credential">
				<i class="fa-solid fa-plus"></i> Add New
			</button>
			<button class="cred-btn cred-btn-csv" onclick="openCsvModal()" title="Import from CSV">
				<i class="fa-solid fa-file-csv"></i> Import CSV
			</button>
		</div>
		<!-- Table -->
		<div class="cred-table-wrap">
			<table class="cred-table" id="credentialsTable">
				<thead>
					<tr>
						<th>#</th>
						<th>Platform / Service</th>
						<th>Category</th>
						<th>ID / Username / Email</th>
						<th>Password</th>
						<th>URL</th>
						<th>Notes</th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody id="credTableBody">
					<tr>
						<td colspan="8" class="cred-empty-state"><i
								class="fa-solid fa-spinner fa-spin"></i><br>Loading...</td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- ── Add / Edit Form Sub-Modal ── -->
<div id="credFormOverlay">
	<div class="cred-form-box">
		<h5 id="credFormTitle"><i class="fa-solid fa-key"></i> Add Credential</h5>
		<input type="hidden" id="credFormId" value="">
		<div class="cred-form-row">
			<div class="cred-form-group">
				<label>Platform / Service Name *</label>
				<input type="text" id="fPlatform" class="cred-form-control"
					placeholder="e.g. Facebook, Gmail, GST Portal">
			</div>
			<div class="cred-form-group">
				<label>Category</label>
				<input type="text" id="fCategory" class="cred-form-control"
					placeholder="e.g. Social Media, Email, Govt">
			</div>
		</div>
		<div class="cred-form-group">
			<label>ID / Username / Email</label>
			<input type="text" id="fCredId" class="cred-form-control" placeholder="Login ID, username or email address">
		</div>
		<div class="cred-form-group">
			<label>Password</label>
			<input type="text" id="fPassword" class="cred-form-control" placeholder="Password" autocomplete="off">
		</div>
		<div class="cred-form-group">
			<label>Login URL (optional)</label>
			<input type="text" id="fUrl" class="cred-form-control" placeholder="https://...">
		</div>
		<div class="cred-form-group">
			<label>Notes (optional)</label>
			<textarea id="fNotes" class="cred-form-control" rows="2" placeholder="Any additional info..."></textarea>
		</div>
		<div class="cred-form-actions">
			<button class="cred-btn cred-btn-cancel" onclick="closeCredForm()"><i class="fa-solid fa-xmark"></i>
				Cancel</button>
			<button class="cred-btn cred-btn-success" onclick="submitCredForm()" id="credFormSubmitBtn">
				<i class="fa-solid fa-floppy-disk"></i> Save
			</button>
		</div>
	</div>
</div>

<!-- ── CSV Upload Sub-Modal ── -->
<div id="credCsvOverlay">
	<div class="cred-csv-box">
		<h5><i class="fa-solid fa-file-csv"></i> Import Credentials via CSV</h5>
		<div class="cred-csv-drop" id="credCsvDrop" onclick="document.getElementById('credCsvFileInput').click()">
			<i class="fa-solid fa-cloud-arrow-up"></i>
			<div>Click to browse or drag & drop a CSV file here</div>
			<div id="credCsvFileName" style="margin-top:8px; font-size:0.8rem; color:#64748b;"></div>
		</div>
		<input type="file" id="credCsvFileInput" accept=".csv" style="display:none"
			onchange="credCsvFileSelected(this)">
		<div class="cred-csv-note">
			<strong>CSV Column Format:</strong><br>
			<code
				style="color:#fde68a;">platform_name, credential_id_val, credential_password, credential_url, notes, category</code><br><br>
			Flexible column names supported:<br>
			<em>platform / name / site</em> &nbsp;|&nbsp; <em>username / email / id</em> &nbsp;|&nbsp; <em>password /
				pass</em><br>
			<em>url / link / website</em> &nbsp;|&nbsp; <em>notes / remarks</em> &nbsp;|&nbsp; <em>category / type /
				tag</em>
		</div>
		<div class="cred-form-actions" style="margin-top:18px;">
			<button class="cred-btn cred-btn-cancel" onclick="closeCsvModal()"><i class="fa-solid fa-xmark"></i>
				Cancel</button>
			<button class="cred-btn cred-btn-csv" onclick="submitCsvImport()" id="credCsvSubmitBtn">
				<i class="fa-solid fa-upload"></i> Import Now
			</button>
		</div>
	</div>
</div>

<!-- ── Toast Notification ── -->
<div id="credToast" class="cred-toast"><span id="credToastMsg"></span></div>

<!-- ============================================================ -->
<!-- ALL CREDENTIALS JAVASCRIPT -->
<!-- ============================================================ -->
<script>
	(function () {
		const BACKEND = 'backendFilesFolders/allCredentialsAction.php';
		let selectedCsvFile = null;

		// ── Open / Close main modal ──────────────────────────────────
		window.openAllCredentialsModal = function () {
			document.getElementById('allCredentialsModal').classList.add('show');
			document.body.style.overflow = 'hidden';
			loadCredentials();
		};
		window.closeAllCredentialsModal = function () {
			document.getElementById('allCredentialsModal').classList.remove('show');
			document.body.style.overflow = '';
		};

		// Click outside to close
		document.getElementById('allCredentialsModal').addEventListener('click', function (e) {
			if (e.target === this) window.closeAllCredentialsModal();
		});

		// ── Load / Render credentials list ──────────────────────────
		window.loadCredentials = function () {
			const search = document.getElementById('credSearchInput').value;
			const category = document.getElementById('credCatFilter').value;
			const tbody = document.getElementById('credTableBody');
			tbody.innerHTML = '<tr><td colspan="8" class="cred-empty-state"><i class="fa-solid fa-spinner fa-spin"></i></td></tr>';

			$.post(BACKEND, { action: 'list', search: search, category: category }, function (resp) {
				try {
					const data = (typeof resp === 'string') ? JSON.parse(resp) : resp;
					// Update category filter
					const catSel = document.getElementById('credCatFilter');
					const curCat = catSel.value;
					const cats = data.categories || [];
					catSel.innerHTML = '<option value="All">All Categories</option>' +
						cats.map(c => `<option value="${esc(c)}" ${curCat === c ? 'selected' : ''}>${esc(c)}</option>`).join('');
					if (curCat) catSel.value = curCat;

					// Render rows
					if (!data.data || data.data.length === 0) {
						tbody.innerHTML = `<tr><td colspan="8" class="cred-empty-state">
						<i class="fa-solid fa-key"></i>
						<div>No credentials found.<br><small>Click "Add New" to get started.</small></div>
					</td></tr>`;
						return;
					}
					let html = '';
					data.data.forEach((row, idx) => {
						const eyeId = `eye_${row.credential_id}`;
						const pwdId = `pwd_${row.credential_id}`;
						const urlHtml = row.credential_url
							? `<a href="${esc(row.credential_url)}" target="_blank" class="cred-url-link" title="${esc(row.credential_url)}"><i class="fa-solid fa-arrow-up-right-from-square"></i> Open</a>`
							: '<span style="color:#475569;">—</span>';
						html += `<tr>
						<td style="color:#475569; font-size:0.78rem;">${idx + 1}</td>
						<td><span class="cred-platform-badge"><i class="fa-solid fa-circle-dot" style="font-size:0.6rem;"></i>${esc(row.platform_name)}</span></td>
						<td><span class="cred-cat-chip">${esc(row.category || 'General')}</span></td>
						<td>
							<span style="font-family:monospace; color:#93c5fd;">${esc(row.credential_id_val || '—')}</span>
							${row.credential_id_val ? `<button class="cred-copy-btn" onclick="credCopy('${row.credential_id_val.replace(/'/g, "\\'")}')"
								title="Copy ID"><i class="fa-regular fa-copy"></i></button>` : ''}
						</td>
						<td>
							<div class="cred-password-cell">
								<span class="cred-password-text" id="${pwdId}">${esc(row.credential_password || '—')}</span>
								${row.credential_password ? `
								<button class="cred-eye-btn" id="${eyeId}" onclick="togglePwd('${pwdId}','${eyeId}')" title="Show/Hide">
									<i class="fa-regular fa-eye"></i>
								</button>
								<button class="cred-copy-btn" onclick="credCopy('${row.credential_password.replace(/'/g, "\\'")}')"
									title="Copy Password"><i class="fa-regular fa-copy"></i></button>` : ''}
							</div>
						</td>
						<td>${urlHtml}</td>
						<td style="max-width:160px; word-break:break-word; font-size:0.8rem; color:#94a3b8;">${esc(row.notes || '—')}</td>
						<td>
							<button class="cred-action-btn cred-edit-btn" onclick="openCredForm('edit', ${row.credential_id})" title="Edit">
								<i class="fa-solid fa-pen"></i>
							</button>
							<button class="cred-action-btn cred-del-btn"  onclick="deleteCredential(${row.credential_id}, '${esc(row.platform_name).replace(/'/g, "\\'")}')"
								title="Delete">
								<i class="fa-solid fa-trash"></i>
							</button>
						</td>
					</tr>`;
					});
					tbody.innerHTML = html;
				} catch (e) {
					tbody.innerHTML = `<tr><td colspan="8" class="cred-empty-state" style="color:#f87171;">Error loading data.</td></tr>`;
				}
			});
		};

		// ── Show / hide password ─────────────────────────────────────
		window.togglePwd = function (pwdId, eyeId) {
			const el = document.getElementById(pwdId);
			const btn = document.getElementById(eyeId);
			const shown = el.classList.toggle('revealed');
			btn.innerHTML = shown ? '<i class="fa-regular fa-eye-slash"></i>' : '<i class="fa-regular fa-eye"></i>';
		};

		// ── Copy to clipboard ────────────────────────────────────────
		window.credCopy = function (text) {
			navigator.clipboard.writeText(text).then(() => {
				showCredToast('Copied to clipboard!', 'success');
			});
		};

		// ── Add / Edit Form ──────────────────────────────────────────
		window.openCredForm = function (mode, id) {
			document.getElementById('credFormId').value = '';
			document.getElementById('fPlatform').value = '';
			document.getElementById('fCategory').value = 'General';
			document.getElementById('fCredId').value = '';
			document.getElementById('fPassword').value = '';
			document.getElementById('fUrl').value = '';
			document.getElementById('fNotes').value = '';

			if (mode === 'edit' && id) {
				document.getElementById('credFormTitle').innerHTML = '<i class="fa-solid fa-pen"></i> Edit Credential';
				$.post(BACKEND, { action: 'get_single', credential_id: id }, function (resp) {
					const data = (typeof resp === 'string') ? JSON.parse(resp) : resp;
					if (data.success && data.data) {
						const r = data.data;
						document.getElementById('credFormId').value = r.credential_id;
						document.getElementById('fPlatform').value = r.platform_name || '';
						document.getElementById('fCategory').value = r.category || 'General';
						document.getElementById('fCredId').value = r.credential_id_val || '';
						document.getElementById('fPassword').value = r.credential_password || '';
						document.getElementById('fUrl').value = r.credential_url || '';
						document.getElementById('fNotes').value = r.notes || '';
					}
				});
			} else {
				document.getElementById('credFormTitle').innerHTML = '<i class="fa-solid fa-plus"></i> Add New Credential';
			}
			document.getElementById('credFormOverlay').classList.add('show');
		};

		window.closeCredForm = function () {
			document.getElementById('credFormOverlay').classList.remove('show');
		};

		window.submitCredForm = function () {
			const id = document.getElementById('credFormId').value;
			const platform = document.getElementById('fPlatform').value.trim();
			if (!platform) {
				showCredToast('Platform name is required!', 'error');
				document.getElementById('fPlatform').focus();
				return;
			}
			const payload = {
				action: id ? 'update' : 'add',
				credential_id: id,
				platform_name: platform,
				category: document.getElementById('fCategory').value,
				credential_id_val: document.getElementById('fCredId').value,
				credential_password: document.getElementById('fPassword').value,
				credential_url: document.getElementById('fUrl').value,
				notes: document.getElementById('fNotes').value,
			};
			const btn = document.getElementById('credFormSubmitBtn');
			btn.disabled = true;
			btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving...';
			$.post(BACKEND, payload, function (resp) {
				const data = (typeof resp === 'string') ? JSON.parse(resp) : resp;
				btn.disabled = false;
				btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Save';
				if (data.success) {
					showCredToast(data.message, 'success');
					closeCredForm();
					loadCredentials();
				} else {
					showCredToast(data.message || 'Error occurred.', 'error');
				}
			});
		};

		// ── Delete ───────────────────────────────────────────────────
		window.deleteCredential = function (id, name) {
			if (!confirm(`Are you sure you want to delete the credential for "${name}"?\n\nThis action cannot be undone.`)) return;
			$.post(BACKEND, { action: 'delete', credential_id: id }, function (resp) {
				const data = (typeof resp === 'string') ? JSON.parse(resp) : resp;
				showCredToast(data.message, data.success ? 'success' : 'error');
				if (data.success) loadCredentials();
			});
		};

		// ── CSV Import ───────────────────────────────────────────────
		window.openCsvModal = function () {
			selectedCsvFile = null;
			document.getElementById('credCsvFileInput').value = '';
			document.getElementById('credCsvFileName').textContent = '';
			document.getElementById('credCsvSubmitBtn').disabled = false;
			document.getElementById('credCsvSubmitBtn').innerHTML = '<i class="fa-solid fa-upload"></i> Import Now';
			document.getElementById('credCsvOverlay').classList.add('show');
		};
		window.closeCsvModal = function () {
			document.getElementById('credCsvOverlay').classList.remove('show');
		};

		window.credCsvFileSelected = function (input) {
			if (input.files && input.files[0]) {
				selectedCsvFile = input.files[0];
				document.getElementById('credCsvFileName').textContent = selectedCsvFile.name;
			}
		};

		// Drag & drop on the drop zone
		const dropZone = document.getElementById('credCsvDrop');
		if (dropZone) {
			dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('drag-over'); });
			dropZone.addEventListener('dragleave', () => dropZone.classList.remove('drag-over'));
			dropZone.addEventListener('drop', e => {
				e.preventDefault();
				dropZone.classList.remove('drag-over');
				const file = e.dataTransfer.files[0];
				if (file && file.name.endsWith('.csv')) {
					selectedCsvFile = file;
					document.getElementById('credCsvFileName').textContent = file.name;
				} else {
					showCredToast('Please drop a valid .csv file.', 'error');
				}
			});
		}

		window.submitCsvImport = function () {
			if (!selectedCsvFile) {
				showCredToast('Please select a CSV file first.', 'error');
				return;
			}
			const formData = new FormData();
			formData.append('action', 'csv_import');
			formData.append('csv_file', selectedCsvFile);
			const btn = document.getElementById('credCsvSubmitBtn');
			btn.disabled = true;
			btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Importing...';
			$.ajax({
				url: BACKEND,
				type: 'POST',
				data: formData,
				contentType: false,
				processData: false,
				success: function (resp) {
					const data = (typeof resp === 'string') ? JSON.parse(resp) : resp;
					btn.disabled = false;
					btn.innerHTML = '<i class="fa-solid fa-upload"></i> Import Now';
					showCredToast(data.message, data.success ? 'success' : 'error');
					if (data.success) {
						closeCsvModal();
						loadCredentials();
					}
				},
				error: function () {
					btn.disabled = false;
					btn.innerHTML = '<i class="fa-solid fa-upload"></i> Import Now';
					showCredToast('Upload failed. Please try again.', 'error');
				}
			});
		};

		// ── Toast helper ─────────────────────────────────────────────
		window.showCredToast = function (msg, type) {
			const toast = document.getElementById('credToast');
			const msgEl = document.getElementById('credToastMsg');
			toast.className = 'cred-toast ' + (type || '');
			msgEl.innerHTML = type === 'success'
				? `<i class="fa-solid fa-circle-check" style="color:#10b981;"></i> ${msg}`
				: `<i class="fa-solid fa-circle-exclamation" style="color:#ef4444;"></i> ${msg}`;
			toast.classList.add('show');
			clearTimeout(window._credToastTimer);
			window._credToastTimer = setTimeout(() => toast.classList.remove('show'), 3500);
		};

		// ── Escape HTML helper ────────────────────────────────────────
		function esc(str) {
			if (!str) return '';
			return String(str)
				.replace(/&/g, '&amp;')
				.replace(/</g, '&lt;')
				.replace(/>/g, '&gt;')
				.replace(/"/g, '&quot;');
		}
	}());
</script>