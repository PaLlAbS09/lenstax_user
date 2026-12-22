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
		if(in_array(72, $user_roles))
		{
			$mainPageName = "Financial Accounting";
			$subPageName = "List Money Transfer";
?>
<!DOCTYPE html> 
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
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
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">List Money Transfer</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped table-bordered complex-headers dataTable">
													<thead>
														<tr>
															<th>Transaction ID</th>
															<th>Amount</th>
															<th>From Account</th>
															<th>To Account</th>
															<th>Transferred By</th>
															<th>File</th>
															<th>Remarks</th>
															<th>Transfer Date</th>
															<th>Status</th>
														</tr>
													</thead>
													<tbody>
													<?php
														if($_SESSION['userDataLenstaxCrm']['user_role'] == '1')
														{
															$select = mysqli_query($conn,"select * from money_transfer_details");
														}
														else
														{
															$select = mysqli_query($conn,"select * from money_transfer_details where transfered_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
														}
														while($row = mysqli_fetch_array($select))
														{
															$selectMoneyTransferMapping = mysqli_query($conn,"select * from money_transfer_invoice_mappring where money_transfer_id='".$row['transaction_id']."'");
															$rowMoneyTransferMapping = mysqli_fetch_array($selectMoneyTransferMapping);

															if($rowMoneyTransferMapping["admin_approval"] == 0)
															{
																$status = "<div class='badge badge-pill badge-warning' style='cursor: pointer;'>Pending</div>";
															}
															else if($rowMoneyTransferMapping["admin_approval"] == 1)
															{
																$status = "<div class='badge badge-pill badge-success' style='cursor: pointer;'>Approved</div>";
															}
															else if($rowMoneyTransferMapping["admin_approval"] == 2)
															{
																$status = "<div class='badge badge-pill badge-danger' style='cursor: pointer;'>Rejected</div>";
															}

													?>
														<tr>
															<td><?php echo $row['transaction_id'];?></td>
															<td><?php echo $row['transfer_amount'];?></td>
															<?php
																$selectAccount1 = mysqli_query($conn,"select account_name,account_balance from received_in_out where id='".$row['from_account']."'");
																$rowAccount1 = mysqli_fetch_array($selectAccount1);
															?>		
															<td><?php echo $rowAccount1['account_name'];?></td>
															<?php
																$selectAccount2 = mysqli_query($conn,"select account_name,account_balance from received_in_out where id='".$row['to_account']."'");
																$rowAccount2 = mysqli_fetch_array($selectAccount2);
															?>
															<td><?php echo $rowAccount2['account_name'];?></td>
															<td><?php echo $row['transfered_by'];?></td>
															<td>
																<?php
																	if($row['transfer_bill_image'] != 'NA')
																	{
																?>
																<a href="TransferMoneyBillImage/<?php echo $row['transfer_bill_image']; ?>" target="_blank" view>View</a>
																<?php
																	}
																	else
																	{
																		echo "No Image";
																	}
																?>
															</td>
															<td><?php echo $row['transfer_remarks'];?></td>
															<td><?php echo $row['transfer_date'];?></td>
															<td><?php echo $status;?></td>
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
				</div>
			</div>
		</div> 
		<div class="sidenav-overlay"></div>
		<div class="drag-target"></div>
	   <!-- BEGIN: Footer-->
		<footer class="footer footer-static footer-light">
		  <p class="clearfix blue-grey lighten-2 mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019<a class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent,</a>All rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafted & Made with<i class="feather icon-heart pink"></i></span>
			 <button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button>
		  </p>
		</footer>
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