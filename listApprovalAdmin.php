<?php
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=login'>";
	}
	else
	{
		include 'base/databaseConnection.php';
    	if(in_array(92, $user_roles))
		{		
			$mainPageName = "Admin Approval";
			$subPageName = "List Approval Admin";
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
				<?php include 'base/breadcrumb.php'; ?>
				<div class="content-body">
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">List Approval Admin</h4>
									</div> 
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="listApprovalAdmin" method="POST" enctype="multipart/form-data">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>From Date</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="date" class="form-control" name="fromDate" value="<?php echo $_POST['fromDate']; ?>">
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
																		<input type="date" class="form-control" name="toDate" value="<?php echo $_POST['toDate']; ?>">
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
											</form>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section> 
				<?php
					if(isset($_POST['fromDate']) && $_POST['fromDate']!="" && isset($_POST['toDate']) && $_POST['toDate']!="")
					{
				?>
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12"> 
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">List Approval Accounts</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped dataex-html5-selectors">
													<thead>
														<tr>
															<th>Date</th>
															<th>Transaction Type</th>
															<th>User's Name</th>
															<th>Collected From/Expense For</th>
															<th>Amount</th>
															<th>Particuler</th>
															<th>Account</th>
															<th>Account's Approve Amount</th>
															<th>Approved By</th>
															<th>Approve Date</th>
															<th>Admin's Approve Amount</th>
															<th>Approve Date</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$counter = 1;
														$selectWallet = mysqli_query($conn,"SELECT * FROM wallet_details WHERE status>'0' and collection_date between '".$_POST['fromDate']."' and '".$_POST['toDate']."' order by id desc");
														while($rowWallet = mysqli_fetch_assoc($selectWallet))
														{
															$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$rowWallet['user_id']."'");
															$rowUser = mysqli_fetch_array($selectUser);
															$selectApprovedUser = mysqli_query($conn,"select * from user_table where user_id='".$rowWallet['accounts_approve_by']."'");
															$rowApprovedUser = mysqli_fetch_array($selectApprovedUser);
															
															$detailsCollectedExpense = "";
															if($rowWallet['transaction_type']=="Expense")
															{
																$selectExpenseDetails = mysqli_query($conn,"select * from expense_details where id='".$rowWallet['expense_id']."'");
																$rowExpenseDetails = mysqli_fetch_array($selectExpenseDetails);
																if($rowExpenseDetails['expense_for_type']=="Organization")
																{
																	$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$rowWallet['transaction_id']."'");
																	$rowOrganization = mysqli_fetch_array($selectOrganization);
																	$detailsCollectedExpense = $rowOrganization['organization_name'];
																}
																else
																{
																	$selectItem = mysqli_query($conn,"select * from item_list where serial_no='".$rowWallet['transaction_id']."'");
																	$rowItem = mysqli_fetch_array($selectItem);
																	$detailsCollectedExpense = $rowItem['item_name'];
																}
															}
															else
															{
																$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$rowWallet['collected_from']."'");
																$rowOrganization = mysqli_fetch_array($selectOrganization);
																$detailsCollectedExpense = $rowOrganization['organization_name'];
															}
															$selectTransactionDoneThrough = mysqli_query($conn,"select account_name from received_in_out where id='".$rowWallet['transaction_done_through']."'");
															$rowTransactionDoneThrough = mysqli_fetch_array($selectTransactionDoneThrough);
													?>
														<tr>
															<td><?php echo $rowWallet['collection_date']; ?><input type="hidden" value="<?php echo $function->dataEncryption($rowWallet['id']); ?>" id="rowWalletId<?php echo $counter;?>"></td>
															<td><?php echo $rowWallet['transaction_type']; ?></td>
															<td class="product-name"><?php echo $rowUser['first_name'].' '.$rowUser['middle_name'].' '.$rowUser['last_name']; ?></td>
															<td><?php echo $detailsCollectedExpense; ?></td>
															<td><?php echo $rowWallet['collection_amount']; ?></td>
															<td><?php echo $rowWallet['particular_details']; ?></td>
															<td><?php echo $rowTransactionDoneThrough['account_name']; ?></td> 
															<td><?php echo $rowWallet['accounts_approve_amount']; ?></td>
															<td class="product-name"><?php echo $rowApprovedUser['first_name'].' '.$rowApprovedUser['middle_name'].' '.$rowApprovedUser['last_name']; ?></td>
															<td><?php echo $rowWallet['accounts_approve_date']; ?></td>
															<td><?php echo $rowWallet['approve_amount']; ?></td>
															<td><?php echo $rowWallet['approved_date']; ?></td>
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
				<?php 
					}
				?>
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