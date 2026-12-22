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
    	if(in_array(91, $user_roles))
		{		
			$mainPageName = "Admin Approval";
			$subPageName = "Approve Receive Admin";
?>  
<!DOCTYPE html> 
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Approve Receive Admin | Lenstax</title>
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
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
		<?php include 'base/header.php'; ?>
		<?php include 'base/menubar.php'; ?>
		<div class="app-content content">
			<div class="content-overlay"></div>
			<div class="header-navbar-shadow"></div>
			<div class="content-wrapper">
				<?php include 'base/breadcrumb.php'; ?>
				<div class="content-header row"></div>
				<div class="content-body">
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Receive List Filter</h4>
									</div> 
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="adminApprovalReceive" method="POST" enctype="multipart/form-data">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Received In</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="selectAccount" name="selectAccount" class="select2 form-control" onchange="changeAccount();">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Received In</option>
																			<?php
																				$selectReceivedInOut = mysqli_query($conn,"select * from received_in_out where status='1' and id not in ('1')");
																				while($roeReceivedInOut = mysqli_fetch_array($selectReceivedInOut))
																				{
																			?>
																			<option value="<?php echo $roeReceivedInOut['id'];?>"<?php if($_POST['selectAccount'] == $roeReceivedInOut['id']){ echo "Selected";}?>>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $roeReceivedInOut['account_name'];?></option>
																			<?php
																				}
																			?>
																		</select>
																		<div class="form-control-position">
																			<i class="fa fa-location"></i>
																		</div>
																	</div>
																</div>
															</div>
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
						if(isset($_POST['selectAccount']) && $_POST['selectAccount']!="")
						{
					?>
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card"> 
									<div class="card-header"> 
										<h4 class="card-title">User's Wallet Transaction View</h4>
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
															<th>Invoice Id</th>
															<th>Collected From/Expense For</th>
															<th>Amount</th>
															<th>Gvrt Fees</th>
															<th>Professional Fees</th>
															<th>Other Fees</th>
															<th>Particuler</th>															
															<th>File</th>
															<th>Account</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>  
													<?php
														$counter = 1;
														// $selectWallet = mysqli_query($conn,"SELECT * FROM wallet_details WHERE transaction_done_through!='1' and status='0' and transaction_type='Make Payment' order by user_id desc");
														$selectWallet = mysqli_query($conn,"SELECT * FROM wallet_details WHERE status='0' and transaction_type='Make Payment' and transaction_done_through='".$_POST['selectAccount']."' order by user_id desc");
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

																/*$selectGvrtFees = mysqli_query($conn,"select sum(govt_fees) as govt_fees from invoice_details where invoice_id='".$rowWallet['transaction_id']."'");
																$rowGvrtFees = mysqli_fetch_array($selectGvrtFees);
																
																$selectProfessionalFees = mysqli_query($conn,"select sum(professional_fees) as professional_fees from invoice_details where invoice_id='".$rowWallet['transaction_id']."'");
																$rowProfessionalFees = mysqli_fetch_array($selectProfessionalFees);
																
																$selectOtherFees = mysqli_query($conn,"select sum(other_fees) as other_fees from invoice_details where invoice_id='".$rowWallet['transaction_id']."'");
																$rowOtherFees = mysqli_fetch_array($selectOtherFees);*/

																$selectInvoice = mysqli_query($conn,"select * from invoice_payment_details where invoice_id='".$rowWallet['transaction_id']."'"); 
																$rowInvoice = mysqli_fetch_array($selectInvoice);
															}

															if($rowInvoice["remerks"]== "")
															{
																$particularDetails = $rowWallet['particular_details'];															
															}
															else
															{
																$particularDetails = $rowInvoice["remerks"];
															}
															$selectTransactionDoneThrough = mysqli_query($conn,"select account_name from received_in_out where id='".$rowWallet['transaction_done_through']."'");
															$rowTransactionDoneThrough = mysqli_fetch_array($selectTransactionDoneThrough);
													?>
														<tr class="dark-Text">
															<td><?php echo $rowWallet['collection_date']; ?><input type="hidden" value="<?php echo $function->dataEncryption($rowWallet['id']); ?>" id="rowWalletId<?php echo $counter;?>"></td>
															<td><?php echo $rowWallet['transaction_type']; ?></td>
															<td class="product-name"><?php echo $rowUser['first_name'].' '.$rowUser['middle_name'].' '.$rowUser['last_name']; ?></td>
															<td><a href="taxInvoice?value=<?php echo $function->dataEncryption($rowInvoice['invoice_id']); ?>" target="_blank"><?php echo $rowInvoice['invoice_id']; ?></a></td>
															<td><a href="organizationLedger?value=<?php echo $function->dataEncryption($rowOrganization['organization_id']); ?>" target="_blank"><?php echo $detailsCollectedExpense; ?></a></td>
															<td><?php echo $rowWallet['collection_amount']; ?></td>
															<td><?php echo $rowInvoice['total_government_fees']; ?></td>
															<td><?php echo $rowInvoice['total_professional_fees']; ?></td>
															<td><?php echo $rowInvoice['total_other_fees']; ?></td>
															<td><?php echo $particularDetails; ?></td>
															<td>
																<?php
																	if(!empty($rowInvoice['received_image_file']))
																	{															
																?>
																		<a href="cashReceivedReceiptFile/<?php echo $rowInvoice['received_image_file']; ?>" target="_blank" view>View</a>
																<?php
																	}
																	else
																	{
																		echo "No Image";
																	}
																?>																
															</td>
															<td><?php echo $rowTransactionDoneThrough['account_name']; ?></td> 
															<!-- <td><input type="number" class="" id="receivedAmount<?php echo $counter;?>" placeholder="Paid Amount"></td> -->
															<td class="product-action"><input type="button" onclick="requestResetWallet('<?php echo $counter;?>','<?php echo $rowWallet['collection_amount'];?>');" value="Approve" class="btn btn-success"><input type="button" onclick="requestResetWallet('<?php echo $counter;?>','0');" value="Reject" class="btn btn-danger"></td>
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
						else
						{
					?>
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card"> 
									<div class="card-header"> 
										<h4 class="card-title">User's Wallet Transaction View</h4>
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
															<th>Invoice Id</th>
															<th>Collected From/Expense For</th>
															<th>Amount</th>
															<th>Gvrt Fees</th>
															<th>Professional Fees</th>
															<th>Other Fees</th>
															<th>Particuler</th>															
															<th>File</th>
															<th>Account</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>  
													<?php
														$counter = 1;
														$selectWallet = mysqli_query($conn,"SELECT * FROM wallet_details WHERE transaction_done_through!='1' and status='0' and transaction_type='Make Payment' order by user_id desc");
														// $selectWallet = mysqli_query($conn,"SELECT * FROM wallet_details WHERE status='0' and transaction_type='Make Payment' order by user_id desc");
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

																/*$selectGvrtFees = mysqli_query($conn,"select sum(govt_fees) as govt_fees from invoice_details where invoice_id='".$rowWallet['transaction_id']."'");
																$rowGvrtFees = mysqli_fetch_array($selectGvrtFees);
																
																$selectProfessionalFees = mysqli_query($conn,"select sum(professional_fees) as professional_fees from invoice_details where invoice_id='".$rowWallet['transaction_id']."'");
																$rowProfessionalFees = mysqli_fetch_array($selectProfessionalFees);
																
																$selectOtherFees = mysqli_query($conn,"select sum(other_fees) as other_fees from invoice_details where invoice_id='".$rowWallet['transaction_id']."'");
																$rowOtherFees = mysqli_fetch_array($selectOtherFees);*/

																$selectInvoice = mysqli_query($conn,"select * from invoice_payment_details where invoice_id='".$rowWallet['transaction_id']."'"); 
																$rowInvoice = mysqli_fetch_array($selectInvoice);
															}
															if($rowInvoice["remerks"]== "")
															{
																$particularDetails = $rowWallet['particular_details'];															
															}
															else
															{
																$particularDetails = $rowInvoice["remerks"];
															}

															$selectTransactionDoneThrough = mysqli_query($conn,"select account_name from received_in_out where id='".$rowWallet['transaction_done_through']."'");
															$rowTransactionDoneThrough = mysqli_fetch_array($selectTransactionDoneThrough);
													?>
														<tr class="dark-Text">
															<td><?php echo $rowWallet['collection_date']; ?><input type="hidden" value="<?php echo $function->dataEncryption($rowWallet['id']); ?>" id="rowWalletId<?php echo $counter;?>"></td>
															<td><?php echo $rowWallet['transaction_type']; ?></td>
															<td class="product-name"><?php echo $rowUser['first_name'].' '.$rowUser['middle_name'].' '.$rowUser['last_name']; ?></td>
															<td><a href="taxInvoice?value=<?php echo $function->dataEncryption($rowInvoice['invoice_id']); ?>" target="_blank"><?php echo $rowInvoice['invoice_id']; ?></a></td>
															<td><a href="organizationLedger?value=<?php echo $function->dataEncryption($rowOrganization['organization_id']); ?>" target="_blank"><?php echo $detailsCollectedExpense; ?></a></td>
															<td><?php echo $rowWallet['collection_amount']; ?></td>
															<td><?php echo $rowInvoice['total_government_fees']; ?></td>
															<td><?php echo $rowInvoice['total_professional_fees']; ?></td>
															<td><?php echo $rowInvoice['total_other_fees']; ?></td>
															<td><?php echo $particularDetails; ?></td>
															<td>
																<?php
																	if(!empty($rowInvoice['received_image_file']))
																	{															
																?>
																		<a href="cashReceivedReceiptFile/<?php echo $rowInvoice['received_image_file']; ?>" target="_blank" view>View</a>
																<?php
																	}
																	else
																	{
																		echo "No Image";
																	}
																?>																
															</td>
															<td><?php echo $rowTransactionDoneThrough['account_name']; ?></td> 
															<!-- <td><input type="number" class="" id="receivedAmount<?php echo $counter;?>" placeholder="Paid Amount"></td> -->
															<td class="product-action"><input type="button" onclick="requestResetWallet('<?php echo $counter;?>','<?php echo $rowWallet['collection_amount'];?>');" value="Approve" class="btn btn-success"><input type="button" onclick="requestResetWallet('<?php echo $counter;?>','0');" value="Reject" class="btn btn-danger"></td>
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
			function changeAccount()
			{
				document.getElementById("formId").submit();
			}
			function documentModal(x)
			{
				$('#exampleModalScrollable').modal('show');
				$('#userDocuments').val(x);
			}
			$('.add-more').click(function(){
				var html = $(".after-add-more").first().clone();
                $(html).find(".change").html("<a class='btn btn-danger remove'>- Remove</a>"); 
				$(".after-add-more").last().after(html);
			});
      
			$("body").on("click",".remove",function(){ 
				$(this).parents(".after-add-more").remove();
			});
			function submitForm()
			{
				document.getElementById("submitButton").style.display = "none";
				document.getElementById("loadingButton").style.display = "block";
				document.getElementById("orderDocumentsUpload").submit();
			}
			function requestResetWallet(x,y)
			{
				receivedAmount = y;  
				rowWalletId = document.getElementById("rowWalletId"+x).value;
				
				if(receivedAmount=="")
				{
					alert("Please Provide Received Amount.");
					return;
				}
				else if(rowWalletId=="")
				{
					alert("Please Provide Row ID.");
					return;
				}
				else
				{
					var datastring="receivedAmount="+receivedAmount+"&rowWalletId="+rowWalletId; 
					$.ajax({
						url: "backendFilesFolders/adminApprovalBackend",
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
								alert("Accounts Has Been Reset Successfully.");
								location.reload();
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Error In Wallet Update.");
								return;
							}
							else
							{
								alert("Error In Database.");
								return;
							}
						}
					});
				}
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