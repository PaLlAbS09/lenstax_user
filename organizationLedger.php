<?php
ob_start();
session_start();
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
	echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
} else {
	include 'base/databaseConnection.php';
	if (in_array(32, $user_roles) || in_array(33, $user_roles) || in_array(34, $user_roles)) {
		$mainPageName = "Manage Organization";
		$subPageName = "Organization Ledger";

		$selectOpeningBalance = mysqli_query($conn, "select * from organization_master where organization_id='" . $function->dataDecryption($_GET['value']) . "'");
		$rowOpeningBalance = mysqli_fetch_array($selectOpeningBalance);

		$balanceDue = $rowOpeningBalance['opening_balance'] - $rowOpeningBalance['deducted_amount'];
		?>
		<!DOCTYPE html>
		<html class="loading" lang="en" data-textdirection="ltr">

		<head>
			<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
			<meta http-equiv="X-UA-Compatible" content="IE=edge">
			<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
			<title>Organization Ledger View | Lenstax</title>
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
			<link rel="stylesheet" type="text/css" href="app-assets/css/pages/invoice.css">
			<link rel="stylesheet" type="text/css" href="assets/css/style.css">
			<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css" />
			<style type="text/css">
				.table td {
					font-size: 0.75rem;
					font-weight: 600;
					text-align: center;
				}

				.table tr {
					font-size: 0.75rem;
					font-weight: 600;
					text-align: center;
				}

				@media print {

					.no-print,
					.header-navbar,
					.main-menu,
					.header-navbar-shadow,
					.footer {
						display: none !important;
					}

					.app-content,
					.content-wrapper {
						margin-left: 0 !important;
						margin-top: 0 !important;
						padding-top: 0 !important;
					}
				}
				/* Modern 3D Card & Chip Styles */
				.card-3d {
					box-shadow: 0 10px 20px rgba(0,0,0,0.19), 0 6px 6px rgba(0,0,0,0.23);
					border-radius: 15px;
					transition: all 0.3s cubic-bezier(.25,.8,.25,1);
					border: 1px solid #e0e0e0;
				}
				.card-3d:hover {
					box-shadow: 0 14px 28px rgba(0,0,0,0.25), 0 10px 10px rgba(0,0,0,0.22);
				}
				.chip-3d {
					box-shadow: inset 0 -3px 0 rgba(0,0,0,0.2), 0 4px 6px rgba(0,0,0,0.1);
					transition: transform 0.2s, box-shadow 0.2s;
					border-radius: 20px;
					padding: 5px 10px;
				}
				.chip-3d:active {
					transform: translateY(2px);
					box-shadow: inset 0 -1px 0 rgba(0,0,0,0.2), 0 2px 3px rgba(0,0,0,0.1);
				}
				.chip-3d:hover {
					transform: translateY(-2px);
					box-shadow: inset 0 -3px 0 rgba(0,0,0,0.2), 0 6px 12px rgba(0,0,0,0.15);
				}
				.gradient-danger { background: linear-gradient(45deg, #FF5252, #f48fb1); border: none; }
				.gradient-warning { background: linear-gradient(45deg, #FF9800, #FFE082); border: none; }
				.gradient-success { background: linear-gradient(45deg, #4CAF50, #A5D6A7); border: none; }
				.gradient-info { background: linear-gradient(45deg, #00BCD4, #80DEEA); border: none; }
				.chip-3d .chip-text { color: white !important; text-shadow: 1px 1px 2px rgba(0,0,0,0.2); font-weight: bold; }
				.chip-3d .avatar-content { background-color: rgba(255,255,255,0.3) !important; color: white !important; box-shadow: inset 0 2px 4px rgba(0,0,0,0.1); }
				
				/* Modern 3D Table */
				.table-3d { border-collapse: separate; border-spacing: 0 12px; margin-top: -5px; }
				.table-3d thead th { border: none; background: linear-gradient(45deg, #7367F0, #CE9FFC) !important; color: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1); padding: 15px; font-weight: 600; letter-spacing: 0.5px; text-align: center; }
				.table-3d thead th:first-child { border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
				.table-3d thead th:last-child { border-top-right-radius: 10px; border-bottom-right-radius: 10px; }
				.table-3d tbody tr { box-shadow: 0 4px 8px rgba(0,0,0,0.05), 0 0 1px rgba(0,0,0,0.1); transition: all 0.3s cubic-bezier(.25,.8,.25,1); border-radius: 10px; }
				.table-3d tbody tr:hover { transform: translateY(-4px) scale(1.01); box-shadow: 0 12px 20px rgba(0,0,0,0.12); z-index: 1; position: relative; }
				.table-3d tbody td { border: none; vertical-align: middle; padding: 12px 15px; text-align: center; }
				.table-3d tbody td:first-child { border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
				.table-3d tbody td:last-child { border-top-right-radius: 10px; border-bottom-right-radius: 10px; }
				.table-3d tfoot td { border: none; background: linear-gradient(45deg, #7367F0, #CE9FFC) !important; color: white; box-shadow: 0 -4px 6px rgba(0,0,0,0.1); padding: 15px; font-weight: 600; text-align: center; }
				.table-3d tfoot td:first-child { border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
				.table-3d tfoot td:last-child { border-top-right-radius: 10px; border-bottom-right-radius: 10px; }
				
				@media print {
					.card-3d { box-shadow: none; border: 1px solid #ddd; }
					.table-3d tbody tr { box-shadow: none; }
					.chip-3d { box-shadow: none; }
					.table-3d thead th, .table-3d tfoot td { color: #000 !important; background: transparent !important; border-bottom: 2px solid #000; }
					.table-3d tbody tr:hover { transform: none; box-shadow: none; }
				}
			</style>
		</head>

		<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static" data-open="click"
			data-menu="vertical-menu-modern" data-col="2-columns">
			<?php include 'base/header.php'; ?>
			<?php include 'base/menubar.php'; ?>
			<div class="app-content content">
				<div class="content-overlay"></div>
				<div class="header-navbar-shadow"></div>
				<div class="content-wrapper">
					<div class="no-print">
						<?php include 'base/breadcrumb.php'; ?>
					</div>
					<div class="content-body">
						<section class="basic-select2">
							<div class="row" id="section-to-print">
								<div class="col-12">
									<div class="card card-3d">
										<div class="card-header">
											<h4 class="card-title">Organization Ledger</h4>
										</div>
										<div class="card-content">
											<div class="card-body">
												<p class="mt-1">Organization Name :
													<code><?php echo $rowOpeningBalance['organization_name']; ?></code></p>
												<p class="mt-1">
													<a href="manageOrganization?activeTab=information&value=<?php echo $_GET['value']; ?>"
														target="_blank">
														<div class="chip chip-3d gradient-warning mr-1">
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
													<a href="organizationLedger?value=<?php echo $_GET['value']; ?>"
														target="_blank">
														<div class="chip chip-3d gradient-danger mr-1">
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
													if ($rowOpeningBalance['dedicated_manager'] == $_SESSION['userDataLenstaxCrm']['user_id'] || $_SESSION['userDataLenstaxCrm']['user_role'] == 1) {
														?>
														<a href="makePayment?value=<?php echo $_GET['value']; ?>" target="_blank">
															<div class="chip chip-3d gradient-success mr-1">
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
														<a href="makeDueBill?value=<?php echo $_GET['value']; ?>" target="_blank">
															<div class="chip chip-3d gradient-info mr-1">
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
													<a href="#" data-toggle="modal" data-target="#exampleModalScrollable1">
														<div class="chip chip-3d gradient-danger mr-1">
															<div class="chip-body">
																<div class="avatar">
																	<div class="avatar-content">
																		MI
																	</div>
																</div>
																<span class="chip-text">Make Invoice Instruction</span>
															</div>
														</div>
													</a>
												<div class="modal fade" id="exampleModalScrollable1" tabindex="-1" role="dialog"
													aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
													<div class="modal-dialog modal-dialog-scrollable" role="document">
														<div class="modal-content">
															<div class="modal-header bg-danger">
																<h5 class="modal-title" id="exampleModalScrollableTitle">Make
																	Invoice Instruction</h5>
																<button type="button" class="close" data-dismiss="modal"
																	aria-label="Close">
																	<span aria-hidden="true">&times;</span>
																</button>
															</div>
															<div class="modal-body">
																<p> Biscuit powder jelly beans. Lollipop candy canes croissant
																	icing chocolate cake. Cake fruitcake
																	powder pudding pastry.</p>

																<p>Tootsie roll oat cake I love bear claw I love caramels
																	caramels halvah chocolate bar. Cotton
																	candy
																	gummi bears pudding pie apple pie cookie. Cheesecake jujubes
																	lemon drops danish dessert I love
																	caramels powder.</p>

																<p> Chocolate cake icing tiramisu liquorice toffee donut sweet
																	roll cake. Cupcake dessert icing
																	dragée
																	dessert. Liquorice jujubes cake tart pie donut. Cotton candy
																	candy canes lollipop liquorice
																	chocolate marzipan muffin pie liquorice.
																</p>
																<p> Powder cookie jelly beans sugar plum ice cream. Candy canes
																	I love powder sugar plum tiramisu.
																	Liquorice pudding chocolate cake cupcake topping biscuit.
																	Lemon drops apple pie sesame snaps
																	tootsie
																	roll carrot cake soufflé halvah.
																	Biscuit powder jelly beans. Lollipop candy canes croissant
																	icing chocolate cake. Cake fruitcake
																	powder pudding pastry.</p>

																<p>Tootsie roll oat cake I love bear claw I love caramels
																	caramels halvah chocolate bar. Cotton
																	candy
																	gummi bears pudding pie apple pie cookie. Cheesecake jujubes
																	lemon drops danish dessert I love
																	caramels powder.</p>

																<p> Chocolate cake icing tiramisu liquorice toffee donut sweet
																	roll cake. Cupcake dessert icing
																	dragée
																	dessert. Liquorice jujubes cake tart pie donut. Cotton candy
																	candy canes lollipop liquorice
																	chocolate marzipan muffin pie liquorice.</p>

																<p> Powder cookie jelly beans sugar plum ice cream. Candy canes
																	I love powder sugar plum tiramisu.
																	Liquorice pudding chocolate cake cupcake topping biscuit.
																	Lemon drops apple pie sesame snaps
																	tootsie
																	roll carrot cake soufflé halvah.
																	Biscuit powder jelly beans. Lollipop candy canes croissant
																	icing chocolate cake. Cake fruitcake
																	powder pudding pastry.</p>

																<p> Tootsie roll oat cake I love bear claw I love caramels
																	caramels halvah chocolate bar. Cotton
																	candy
																	gummi bears pudding pie apple pie cookie. Cheesecake jujubes
																	lemon drops danish dessert I love
																	caramels powder.</p>

																<p> Chocolate cake icing tiramisu liquorice toffee donut sweet
																	roll cake. Cupcake dessert icing
																	dragée
																	dessert. Liquorice jujubes cake tart pie donut. Cotton candy
																	candy canes lollipop liquorice
																	chocolate marzipan muffin pie liquorice.</p>

																<p> Powder cookie jelly beans sugar plum ice cream. Candy canes
																	I love powder sugar plum tiramisu.
																	Liquorice pudding chocolate cake cupcake topping biscuit.
																	Lemon drops apple pie sesame snaps
																	tootsie
																	roll carrot cake soufflé halvah.
																	Biscuit powder jelly beans. Lollipop candy canes croissant
																	icing chocolate cake. Cake fruitcake
																	powder pudding pastry.</p>

																<p> Tootsie roll oat cake I love bear claw I love caramels
																	caramels halvah chocolate bar. Cotton
																	candy
																	gummi bears pudding pie apple pie cookie. Cheesecake jujubes
																	lemon drops danish dessert I love
																	caramels powder.</p>

																<p> Chocolate cake icing tiramisu liquorice toffee donut sweet
																	roll cake. Cupcake dessert icing
																	dragée
																	dessert. Liquorice jujubes cake tart pie donut. Cotton candy
																	candy canes lollipop liquorice
																	chocolate marzipan muffin pie liquorice.</p>

																<p>Powder cookie jelly beans sugar plum ice cream. Candy canes I
																	love powder sugar plum tiramisu.
																	Liquorice pudding chocolate cake cupcake topping biscuit.
																	Lemon drops apple pie sesame snaps
																	tootsie
																	roll carrot cake soufflé halvah.</p>
															</div>
															<div class="modal-footer">
																<button type="button" class="btn btn-danger"
																	data-dismiss="modal">Accept</button>
															</div>
														</div>
													</div>
												</div>
												<a href="#" data-toggle="modal" data-target="#exampleModalScrollable2">
													<div class="chip chip-3d gradient-warning mr-1">
														<div class="chip-body">
															<div class="avatar">
																<div class="avatar-content">
																	CP
																</div>
															</div>
															<span class="chip-text">Cash Payment Instruction</span>
														</div>
													</div>
												</a>
												<div class="modal fade" id="exampleModalScrollable2" tabindex="-1" role="dialog"
													aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
													<div class="modal-dialog modal-dialog-scrollable" role="document">
														<div class="modal-content">
															<div class="modal-header bg-warning">
																<h5 class="modal-title" id="exampleModalScrollableTitle">Cash
																	Payment Instruction</h5>
																<button type="button" class="close" data-dismiss="modal"
																	aria-label="Close">
																	<span aria-hidden="true">&times;</span>
																</button>
															</div>
															<div class="modal-body">
																<p> Biscuit powder jelly beans. Lollipop candy canes croissant
																	icing chocolate cake. Cake fruitcake
																	powder pudding pastry.</p>

																<p>Tootsie roll oat cake I love bear claw I love caramels
																	caramels halvah chocolate bar. Cotton
																	candy
																	gummi bears pudding pie apple pie cookie. Cheesecake jujubes
																	lemon drops danish dessert I love
																	caramels powder.</p>

																<p> Chocolate cake icing tiramisu liquorice toffee donut sweet
																	roll cake. Cupcake dessert icing
																	dragée
																	dessert. Liquorice jujubes cake tart pie donut. Cotton candy
																	candy canes lollipop liquorice
																	chocolate marzipan muffin pie liquorice.
																</p>
																<p> Powder cookie jelly beans sugar plum ice cream. Candy canes
																	I love powder sugar plum tiramisu.
																	Liquorice pudding chocolate cake cupcake topping biscuit.
																	Lemon drops apple pie sesame snaps
																	tootsie
																	roll carrot cake soufflé halvah.
																	Biscuit powder jelly beans. Lollipop candy canes croissant
																	icing chocolate cake. Cake fruitcake
																	powder pudding pastry.</p>

																<p>Tootsie roll oat cake I love bear claw I love caramels
																	caramels halvah chocolate bar. Cotton
																	candy
																	gummi bears pudding pie apple pie cookie. Cheesecake jujubes
																	lemon drops danish dessert I love
																	caramels powder.</p>

																<p> Chocolate cake icing tiramisu liquorice toffee donut sweet
																	roll cake. Cupcake dessert icing
																	dragée
																	dessert. Liquorice jujubes cake tart pie donut. Cotton candy
																	candy canes lollipop liquorice
																	chocolate marzipan muffin pie liquorice.</p>

																<p> Powder cookie jelly beans sugar plum ice cream. Candy canes
																	I love powder sugar plum tiramisu.
																	Liquorice pudding chocolate cake cupcake topping biscuit.
																	Lemon drops apple pie sesame snaps
																	tootsie
																	roll carrot cake soufflé halvah.
																	Biscuit powder jelly beans. Lollipop candy canes croissant
																	icing chocolate cake. Cake fruitcake
																	powder pudding pastry.</p>

																<p> Tootsie roll oat cake I love bear claw I love caramels
																	caramels halvah chocolate bar. Cotton
																	candy
																	gummi bears pudding pie apple pie cookie. Cheesecake jujubes
																	lemon drops danish dessert I love
																	caramels powder.</p>

																<p> Chocolate cake icing tiramisu liquorice toffee donut sweet
																	roll cake. Cupcake dessert icing
																	dragée
																	dessert. Liquorice jujubes cake tart pie donut. Cotton candy
																	candy canes lollipop liquorice
																	chocolate marzipan muffin pie liquorice.</p>

																<p> Powder cookie jelly beans sugar plum ice cream. Candy canes
																	I love powder sugar plum tiramisu.
																	Liquorice pudding chocolate cake cupcake topping biscuit.
																	Lemon drops apple pie sesame snaps
																	tootsie
																	roll carrot cake soufflé halvah.
																	Biscuit powder jelly beans. Lollipop candy canes croissant
																	icing chocolate cake. Cake fruitcake
																	powder pudding pastry.</p>

																<p> Tootsie roll oat cake I love bear claw I love caramels
																	caramels halvah chocolate bar. Cotton
																	candy
																	gummi bears pudding pie apple pie cookie. Cheesecake jujubes
																	lemon drops danish dessert I love
																	caramels powder.</p>

																<p> Chocolate cake icing tiramisu liquorice toffee donut sweet
																	roll cake. Cupcake dessert icing
																	dragée
																	dessert. Liquorice jujubes cake tart pie donut. Cotton candy
																	candy canes lollipop liquorice
																	chocolate marzipan muffin pie liquorice.</p>

																<p>Powder cookie jelly beans sugar plum ice cream. Candy canes I
																	love powder sugar plum tiramisu.
																	Liquorice pudding chocolate cake cupcake topping biscuit.
																	Lemon drops apple pie sesame snaps
																	tootsie
																	roll carrot cake soufflé halvah.</p>
															</div>
															<div class="modal-footer">
																<button type="button" class="btn btn-warning"
																	data-dismiss="modal">Accept</button>
															</div>
														</div>
													</div>
												</div>
												</p>
												<!-- <form class="form form-horizontal" id="formId" action="organizationLedger?value=<?php echo $_GET['value']; ?>" method="POST" enctype="multipart/form-data">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>From Date</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="date" class="form-control" name="fromDate" value="<?php echo $_POST['fromDate'] ?>">
																		<div class="form-control-position">
																			<i class="feather icon-calender"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>To Date</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="date" class="form-control" name="toDate" value="<?php echo $_POST['toDate'] ?>">
																		<div class="form-control-position">
																			<i class="feather icon-calender"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>	
													<div class="row">
														<div class="col-md-8 offset-md-4">
															<button type="submit" class="btn btn-primary mr-1 mb-1">Submit</button>
														</div>
													</div>
												</div>
											</form> -->
												<!-- </div>
									</div>
								</div>
							</div>
						</div>
					</section> 
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Organization Ladger Statement</h4> 
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard"> -->
												<div class="table-responsive">
													<table class="table table-3d">
														<thead>
															<tr class="table-dark">
																<th>#</th>
																<th>Transaction Date</th>
																<th>Perticuler</th>
																<th>Debit</th>
																<th>Credit</th>
																<th>Balance</th>
															</tr>
														</thead>
														<tbody>
															<tr class="table-light">
																<td colspan="3">Opening Balance</td>
																<td><?php echo number_format($rowOpeningBalance['opening_balance'], 2); ?>
																</td>
																<td><?php echo number_format($rowOpeningBalance['deducted_amount'], 2); ?>
																</td>
																<td><?php echo number_format($balanceDue, 2);
																; ?></td>
															</tr>
															<?php
															/*if(isset($_POST['fromDate']) && $_POST['fromDate']!="")
															{
																$fromDate = $_POST['fromDate'];
															}
															else
															{
																$fromDate = "2020-04-01";
															}
															if(isset($_POST['toDate']) && $_POST['toDate']!="")
															{
																$toDate = $_POST['toDate'];
															}
															else
															{
																$toDate = date("Y-m-d");
															}*/

															$totalDebitAmount = 0;
															$totalCreditAmount = 0;
															/*$selectStatement = mysqli_query($conn,"select * from organization_ledger_statement where organization_id='".$function->dataDecryption($_GET['value'])."' and transaction_date between '".$fromDate."' and '".$toDate."' order by id asc");*/
															$selectStatement = mysqli_query($conn, "select * from organization_ledger_statement where organization_id='" . $function->dataDecryption($_GET['value']) . "' order by transaction_date ASC, transaction_id ASC");
															while ($rowStatement = mysqli_fetch_array($selectStatement)) {
																$debitAmount = "0.00";
																$creditAmount = "0.00";

																if ($rowStatement['debit_amount'] > 0) {
																	$debitAmount = $rowStatement['debit_amount'];
																}
																if ($rowStatement['credit_amount'] > 0) {
																	$creditAmount = $rowStatement['credit_amount'];
																}

																$totalDebitAmount = $totalDebitAmount + $rowStatement['debit_amount'];
																$totalCreditAmount = $totalCreditAmount + $rowStatement['credit_amount'];
																if ($rowStatement['transaction_type'] == "Payment" || $rowStatement['transaction_type'] == "Cash Receive") {
																	$selectWalletDetails = mysqli_query($conn, "select * from wallet_details where transaction_id='" . $rowStatement['transaction_id'] . "'");
																	$rowWalletDetails = mysqli_fetch_array($selectWalletDetails);

																	if ($rowWalletDetails['approve_amount'] > 0.00 || $rowWalletDetails['accounts_approve_amount'] > 0.00) {
																		?>
																		<tr class="table-success">
																			<th scope="row"><a
																					href="taxInvoice?value=<?php echo $function->dataEncryption($rowStatement['transaction_id']); ?>"
																					target="_blank"><?php echo $rowStatement['transaction_id']; ?></a>
																			</th>
																			<td><?php echo $rowStatement['transaction_date']; ?></td>
																			<td><?php echo $rowStatement['particular_details']; ?></td>
																			<td><?php echo $debitAmount; ?></td>
																			<td><?php echo $creditAmount; ?></td>
																			<td>0.00</td>
																		</tr>
																	<?php
																	}
																} else if ($rowStatement['transaction_type'] == "Forfeit Amount") {
																	?>
																		<tr class="table-primary">
																			<th scope="row"><a
																					href="taxInvoice?value=<?php echo $function->dataEncryption($rowStatement['transaction_id']); ?>"
																					target="_blank"><?php echo $rowStatement['transaction_id']; ?></a>
																			</th>
																			<td><?php echo $rowStatement['transaction_date']; ?></td>
																			<td><?php echo $rowStatement['particular_details']; ?></td>
																			<td><?php echo $debitAmount; ?></td>
																			<td><?php echo $creditAmount; ?></td>
																			<td>0.00</td>
																		</tr>
																<?php
																} else {
																	if ($rowStatement['transaction_type'] == "Service") {
																		$selectServiceLog = mysqli_query($conn, "select * from service_subscribe_log where log_id='" . $rowStatement['transaction_id'] . "'");
																		$rowServiceLog = mysqli_fetch_array($selectServiceLog);
																		$selectServiceName = mysqli_query($conn, "select * from service_master where id='" . $rowServiceLog['service_id'] . "'");
																		$rowServiceName = mysqli_fetch_array($selectServiceName);
																		$details = "Service Name : " . $rowServiceName['service_name'] . "<br>Period : " . $rowServiceLog['for_period'] . "<br>Particuler : " . $rowServiceLog['perticuler_details'];
																	} else {
																		$selectOrderMaster = mysqli_query($conn, "select * from order_product_details where id='" . $rowStatement['transaction_id'] . "'");
																		$rowOrderMaster = mysqli_fetch_array($selectOrderMaster);
																		$selectProductName = mysqli_query($conn, "select * from product_master where product_id='" . $rowOrderMaster['product_id'] . "'");
																		$rowProductName = mysqli_fetch_array($selectProductName);
																		$details = "Product Name : " . $rowProductName['product_name'] . "<br>Particuler : " . $rowOrderMaster['perticuler_details'];
																	}
																	$paymentDetails = mysqli_query($conn, "select * from payment_details where transaction_type='" . $rowStatement['transaction_type'] . "' and transaction_id='" . $rowStatement['transaction_id'] . "' and organization_id='" . $function->dataDecryption($_GET['value']) . "'");
																	$rowPaymentDetails = mysqli_fetch_array($paymentDetails);

																	$paidStatus = 0;
																	$totalDuePayment = 0;
																	$tottalPaidPayment = 0;

																	$totalDuePayment = $rowPaymentDetails['total_professional_fees'] + $rowPaymentDetails['govt_fees'] + $rowPaymentDetails['other_fees'];
																	$tottalPaidPayment = $rowPaymentDetails['paid_professional_fees'] + $rowPaymentDetails['paid_govt_fees'] + $rowPaymentDetails['paid_other_fees'];
																	if ($totalDuePayment == $tottalPaidPayment) {
																		$paidStatus = 1;
																	}
																	$creditAmount1 = $debitAmount - $tottalPaidPayment;

																	if ($paidStatus == 0) {
																		?>
																			<tr class="table-danger">
																			<?php
																	} else {
																		?>
																			<tr class="table-warning">
																			<?php
																	}
																	?>
																			<th scope="row"><a
																					href="singleDueBill?value=<?php echo $function->dataEncryption($rowStatement['transaction_type'] . "~" . $rowStatement['transaction_id']); ?>"
																					target="_blank"><?php echo $rowStatement['transaction_id']; ?></a>
																			</th>
																			<td><?php echo $rowStatement['transaction_date']; ?></td>
																			<td><?php echo $details; ?></td>
																			<td><?php echo $debitAmount; ?></td>
																			<td><?php echo number_format($tottalPaidPayment, 2); ?></td>
																			<td><?php echo number_format($creditAmount1, 2); ?></td>
																		</tr>
																	<?php
																}
															}
															?>
														</tbody>
														<tfoot>
															<tr class="table-dark">
																<td></td>
																<td></td>
																<td>Total</td>
																<td><?php echo number_format(($totalDebitAmount + $rowOpeningBalance['opening_balance']), 2); ?>
																</td>
																<td><?php echo number_format(($totalCreditAmount), 2); ?></td>
																<td><?php echo number_format((($totalDebitAmount + $rowOpeningBalance['opening_balance']) - $totalCreditAmount), 2); ?>
																</td>
															</tr>
														</tfoot>
													</table>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="row no-print">
								<div class="col-12 col-md-7 d-flex flex-column flex-md-row justify-content-end">
									<button class="btn btn-primary btn-print mb-1 mb-md-0"> <i
											class="feather icon-file-text"></i> Print</button>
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
			<script src="app-assets/js/scripts/pages/invoice.js"></script>
		</body>
		<script type="text/javascript">
			function viewdueBill(id) {
				window.open("service-due-invoice.php?type=duebill&order_id=" + id);
			}
			function showInvoice(id) {
				window.open("tax-invoice.php?order_id=" + id);
			}
			function updateWalletAmount(x) {
				customerWalletBalance = $("#customerWalletBalance" + x).val();
				if (customerWalletBalance > 0) {
					if (confirm("Are You Sure You Want To Update The Balance ???")) {
						var datastring = "customerWalletBalance=" + customerWalletBalance + "&customer=" + x;
						$.ajax({
							type: "POST",
							url: 'module/customerWalletBalance.php',
							catch: false,
							data: datastring,
							success: function (result) {
								str1 = result;
								str1 = str1.trim();

								if (!(str1.localeCompare("1"))) {
									alert("Updated Successfully !!!");
									location.reload();
								}
								else {
									alert("Database error " + result + " !!!");
									return;
								}
							}
						});
					}
				}
			}
		</script>

		</html>
		<?php
	} else {
		echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
	}
}
?>