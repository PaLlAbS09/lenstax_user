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
			$subPageName = "List Account Settlement";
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
					<?php
						if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
						{
					?>
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card"> 
									<div class="card-header"> 
										<h4 class="card-title">Bank Settlement and Expense View</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard"> 
											<div class="table-responsive"> 
												<table class="table zero-configuration" id="user_table">
													<thead>
														<tr>
															<th>Date</th>
															<th>Transaction Type</th>
															<th>User's Name</th>
															<th>Amount</th>
															<th>Remarks</th>
															<th>File</th>
															<th>Account</th>
															<th>Payment Action</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody> 
													<?php
														$counter = 1;
														$totalCollectionAmount = 0;

														$selectWallet = mysqli_query($conn,"SELECT * FROM wallet_details WHERE status='0' and ((transaction_type = 'Bank Settlement' and account_approval_status = '0') or (transaction_type = 'Expense' and account_approval_status = '0')) and admin_approve_status='0' order by user_id desc");
														while($rowWallet = mysqli_fetch_assoc($selectWallet))
														{
															$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$rowWallet['user_id']."'");
															$rowUser = mysqli_fetch_array($selectUser);

															$userWalletBalance = $rowUser["wallet"]; 

															$selectApprovedUser = mysqli_query($conn,"select * from user_table where user_id='".$rowWallet['accounts_approve_by']."'");
															$rowApprovedUser = mysqli_fetch_array($selectApprovedUser);

															$selectTransactionDoneThrough = mysqli_query($conn,"select account_name from received_in_out where id='".$rowWallet['transaction_done_through']."'");
															$rowTransactionDoneThrough = mysqli_fetch_array($selectTransactionDoneThrough);

															if($rowWallet['transaction_type'] == 'Bank Settlement')
															{
																$selectFile = mysqli_query($conn,"select * from money_transfer_details where transaction_id='".$rowWallet['transaction_id']."'");
																$rowFile = mysqli_fetch_array($selectFile);

																$image = $rowFile['transfer_bill_image'];
																$remarks = $rowFile['transfer_remarks'];

																$paymentAction = "";
															}
															else if($rowWallet['transaction_type'] == 'Expense')
															{
																if($userWalletBalance >= 0)
																{
																	$paymentAction = "<div class='badge badge-pill badge-glow badge-success mr-1 mb-1' style='cursor: pointer;'>No need to pay. It will adjust from Cash</div>";
																}
																else
																{
																	$paymentAction = "<div class='badge badge-pill badge-glow badge-danger mr-1 mb-1' style='cursor: pointer;'>Need to pay</div>";
																}
																
																$selectExpense = mysqli_query($conn,"select * from expense_details where id='".$rowWallet['expense_id']."'");
																$rowExpense = mysqli_fetch_array($selectExpense);

																$image = $rowExpense['bill_file_name'];
																$remarks = $rowExpense['remarks'];
															}		
															$totalCollectionAmount += $rowWallet['collection_amount'];													
													?>
														<tr>
															<td><?php echo $rowWallet['collection_date']; ?><input type="hidden" value="<?php echo $function->dataEncryption($rowWallet['id']); ?>" id="rowWalletId<?php echo $counter;?>"></td>
															<td><?php echo $rowWallet['transaction_type']; ?></td>
															<!-- <input type="text" id="test"> -->
															<td class="product-name"><?php echo $rowUser['first_name'].' '.$rowUser['middle_name'].' '.$rowUser['last_name']; ?></td>
															<td><?php echo $rowWallet['collection_amount']; ?></td>
															<td><?php echo $remarks; ?></td>
															<td>
																<?php
																	if($image != 'NA')
																	{
																?>
																<a href="TransferMoneyBillImage/<?php echo $image; ?>" target="_blank" view>View</a>
																<?php
																	}
																	else
																	{
																		echo "No Image";
																	}
																?>
															</td>
															<td><?php echo $rowTransactionDoneThrough['account_name']; ?></td> 
															<td><?php echo $paymentAction;?></td>
															<td class="product-action">
																<input type="button" onclick="approveSettlement(<?php echo $counter;?>);" value="Approve" class="btn btn-success">
																<input type="button" onclick="rejectSettlement(<?php echo $counter;?>);" value="Reject" class="btn btn-danger">
															</td>
														</tr>
													<?php 
															$counter++;
														}
													?>
													</tbody> 
													<tfoot class='table-info'>
														<tr>
															<th colspan="3">Total</th>
															<th colspan="2" class="text-danger"><?php echo number_format($totalCollectionAmount,2); ?></th>
															<th colspan="4"></th>
														</tr>
													</tfoot>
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
					<!-- <section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">List Money Transfer</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped dataex-html5-selectors">
													<thead>
														<tr>
															<th>Date</th>
															<th>Transaction Type</th>
															<th>User Name</th>
															<th>Collected From/Expense For</th>
															<th>Credit Amount</th>
															<th>Debit Amount</th>
															<th>Particuler</th>
															<th>File</th>
															<th>Account</th>
															<th>Approve Status</th>
														</tr>
													</thead>
													<tbody>  
													<?php
														$counter = 1;
														$totalCreditAmount = 0;
														$totalDebitAmount = 0;
														
														$selectWallet = mysqli_query($conn,"SELECT * FROM wallet_details WHERE ((transaction_done_through='1' and status='2' and transaction_type='Make Payment') OR (transaction_done_through='3' and status='2' and transaction_type='Bank Settlement') OR (transaction_done_through='2' and status='2' and transaction_type='Bank Settlement') OR (transaction_done_through='1' and status='2' and transaction_type='Expense')) order by user_id desc"); 
														while($rowWallet = mysqli_fetch_assoc($selectWallet))
														{
															$detailsCollectedExpense = "";
															if($rowWallet['transaction_type']=='Make Payment')
															{
																$creditAmount = $rowWallet['collection_amount'];
																$debitAmount = 0.00;

																$selectInvoice = mysqli_query($conn,"select received_image_file from invoice_payment_details where invoice_id='".$rowWallet['transaction_id']."'");
																$rowInvoice = mysqli_fetch_array($selectInvoice);

																$imageFile = $rowInvoice['received_image_file'];
																if($imageFile == '')
																{
																	$path = "No Image";
																}
																else
																{
																	$path = '<a href="cashReceivedReceiptFile/'.$imageFile.'" target="_blank">View</a>';
																}

																if($rowWallet['account_approval_status']=='0')
																{
																	$approveStatus = "<div class='badge badge-pill badge-glow badge-warning mr-1 mb-1' style='cursor: pointer;'>Pending by Account</div>";
																}
																else if($rowWallet['account_approval_status']=='1')
																{
																	$approveStatus = "<div class='badge badge-pill badge-glow badge-success mr-1 mb-1' style='cursor: pointer;'>Accepted by Account</div>";
																}
																else if($rowWallet['account_approval_status']=='2')
																{
																	$approveStatus = "<div class='badge badge-pill badge-glow badge-danger mr-1 mb-1' style='cursor: pointer;'>Rejected by Account</div>";
																}
															}
															else if($rowWallet['transaction_type']=='Bank Settlement')
															{
																$creditAmount = 0.00;
																$debitAmount = $rowWallet['collection_amount'];

																$selectFile = mysqli_query($conn,"select transfer_bill_image from money_transfer_details where transaction_id='".$rowWallet['transaction_id']."'");
																$rowFile = mysqli_fetch_array($selectFile);

																$imageFile = $rowFile['transfer_bill_image'];
																if($imageFile == 'NA')
																{
																	$path = "No Image";
																}
																else
																{
																	$path = '<a href="TransferMoneyBillImage/'.$imageFile.'" target="_blank">View</a>';
																}

																if($rowWallet['admin_approve_status']=='0')
																{
																	$approveStatus = "<div class='badge badge-pill badge-glow badge-warning mr-1 mb-1' style='cursor: pointer;'>Pending by Admin</div>";
																}
																else if($rowWallet['admin_approve_status']=='1')
																{
																	$approveStatus = "<div class='badge badge-pill badge-glow badge-success mr-1 mb-1' style='cursor: pointer;'>Accepted by Admin</div>";
																}
																else if($rowWallet['admin_approve_status']=='2')
																{
																	$approveStatus = "<div class='badge badge-pill badge-glow badge-danger mr-1 mb-1' style='cursor: pointer;'>Rejected by Admin</div>";
																}
															}
															else if($rowWallet['transaction_type']=='Expense')
															{
																$creditAmount = 0.00;
																$debitAmount = $rowWallet['collection_amount'];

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
																$imageFile = $rowExpenseDetails['bill_file_name'];
																if($imageFile == 'NA')
																{
																	$path = "No Image";
																}
																else
																{
																	$path = '<a href="cashPaymentReceiptFile/'.$imageFile.'" target="_blank">View</a>';
																}

																if($rowWallet['admin_approve_status']=='0')
																{
																	$approveStatus = "<div class='badge badge-pill badge-glow badge-warning mr-1 mb-1' style='cursor: pointer;'>Pending by Admin</div>";
																}
																else if($rowWallet['admin_approve_status']=='1')
																{
																	$approveStatus = "<div class='badge badge-pill badge-glow badge-success mr-1 mb-1' style='cursor: pointer;'>Accepted by Admin</div>";
																}
																else if($rowWallet['admin_approve_status']=='2')
																{
																	$approveStatus = "<div class='badge badge-pill badge-glow badge-danger mr-1 mb-1' style='cursor: pointer;'>Rejected by Admin</div>";
																}
															}
															else
															{
																$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$rowWallet['collected_from']."'");
																$rowOrganization = mysqli_fetch_array($selectOrganization);
																$detailsCollectedExpense = $rowOrganization['organization_name'];
															}

															$totalCreditAmount = $totalCreditAmount + $creditAmount;
															$totalDebitAmount = $totalDebitAmount + $debitAmount;

															$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$rowWallet['user_id']."'");
															$rowUser = mysqli_fetch_array($selectUser);
															
															$selectTransactionDoneThrough = mysqli_query($conn,"select account_name from received_in_out where id='".$rowWallet['transaction_done_through']."'");
															$rowTransactionDoneThrough = mysqli_fetch_array($selectTransactionDoneThrough);
															
															if($rowWallet['transaction_type']=='Make Payment')
															{
																$accountType = "<div class='badge badge-pill badge-glow badge-danger mr-1 mb-1' style='cursor: pointer;'>".$rowTransactionDoneThrough['account_name']."</div>";																
													?>
														<tr style="background-color: #c2f5015c;">
													<?php
                                                            }
                                                            else if($rowWallet['transaction_type'] == 'Bank Settlement')
                                                            {
                                                            	$detailsCollectedExpense = "Bank Settlement";
																$accountType = "<div class='badge badge-pill badge-glow badge-success mr-1 mb-1' style='cursor: pointer;'>".$rowTransactionDoneThrough['account_name']."</div>";																
                                                    ?>
                                                        <tr style="background-color: #f56b016b;">
                                                    <?php
                                                    		}
                                                    		else if($rowWallet['transaction_type'] == 'Expense')
                                                    		{                                                    			
                                                    ?>
                                                    	<tr style="background-color: #00cfe8;">
                                                    <?php
                                                    		}
                                                    ?>
															<td><?php echo $rowWallet['collection_date']; ?><input type="hidden" value="<?php echo $function->dataEncryption($rowWallet['id']); ?>" id="rowWalletId<?php echo $counter;?>"></td>
															<td><?php echo $rowWallet['transaction_type']; ?></td>
															<td class="product-name"><?php echo strtoupper($rowUser['first_name'].' '.$rowUser['middle_name'].' '.$rowUser['last_name']); ?></td>
															<td><a href="organizationLedger?value=<?php echo $function->dataEncryption($rowOrganization['organization_id']); ?>" target="_blank"><?php echo $detailsCollectedExpense; ?></a></td>
															<td><?php echo $creditAmount; ?></td>
															<td><?php echo $debitAmount; ?></td>
															<td><?php echo $rowWallet['particular_details']; ?></td>
															<td>
																<?php echo $path;
																?>
															</td>
															<td><?php echo $accountType; ?></td> 
															<td><?php echo $approveStatus; ?></td> 
														</tr>
													<?php
															$counter++;
														}
													?>
													</tbody> 
													<tfoot>
														<tr>
															<th colspan="4"></th>
															<th><?php echo number_format($totalCreditAmount,2)?></th>
															<th><?php echo number_format($totalDebitAmount,2)?></th>
															<th colspan="3" class="text-danger">Total Cash In hand: <?php echo number_format(($totalCreditAmount - $totalDebitAmount),2)?></th>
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
		<script>
			function approveSettlement(x)
			{
				walletId = document.getElementById("rowWalletId"+x).value;

				var datastring="walletId="+walletId+"&role=approveSettlement";
				$.ajax({
					url: "backendFilesFolders/bankSettlementbackend",
					type:"post",
					catch:false,
					data:datastring,
					success: function(result)
					{
						// document.getElementById("test").value = result;
						str1=result;
						str1=str1.trim();
						
						if(!(str1.localeCompare("1")))
						{
							alert("Approved Successfully !!!");
							location.reload();
						}
						else
						{
							alert("Database error "+result+" !!!");
							return;
						}
					}
				});
			}
			function rejectSettlement(x)
			{
				walletId = document.getElementById("rowWalletId"+x).value;

				var datastring="walletId="+walletId+"&role=rejectSettlement";
				$.ajax({
					url: "backendFilesFolders/bankSettlementbackend",
					type:"post",
					catch:false,
					data:datastring,
					success: function(result)
					{
						// alert(result);
						str1=result;
						str1=str1.trim();
						
						if(!(str1.localeCompare("1")))
						{
							alert("Bank Settlement Reject Successfully !!!");
							location.reload();
						}
						else
						{
							alert("Database error "+result+" !!!");
							return;
						}
					}
				});
			}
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