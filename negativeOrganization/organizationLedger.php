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
    	if(in_array(32, $user_roles) || in_array(33, $user_roles) || in_array(34, $user_roles))
		{		
			$mainPageName = "Manage Organization";
			$subPageName = "Organization Ladger";
	
			$selectOpeningBalance = mysqli_query($conn,"select * from organization_master where organization_id='".$function->dataDecryption($_GET['value'])."'");
			$rowOpeningBalance = mysqli_fetch_array($selectOpeningBalance);
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Organization Ladger View | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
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
		</style>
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
					<div class="row" id="section-to-print">
						<div class="col-12">
							<div class="card">
								<div class="card-header">
									<h4 class="card-title">Organization Ladger</h4>
								</div> 
								<div class="card-content">
									<div class="card-body">
										<p class="mt-1">Organization Name : <code><?php echo $rowOpeningBalance['organization_name'];?></code></p>
										<p class="mt-1">
											<a href="manageOrganization?activeTab=information&value=<?php echo $_GET['value'];?>" target="_blank">
		                                        <div class="chip chip-warning mr-1">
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
											<a href="organizationLedger?value=<?php echo $_GET['value'];?>" target="_blank">
		                                        <div class="chip chip-danger mr-1">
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
		                                	if($rowOpeningBalance['dedicated_manager']==$_SESSION['userDataLenstaxCrm']['user_id'] || $_SESSION['userDataLenstaxCrm']['user_role']==1)
		                                	{
		                                ?> 
											<a href="makePayment?value=<?php echo $_GET['value'];?>" target="_blank">
		                                        <div class="chip chip-success mr-1">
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
											<a href="makeDueBill?value=<?php echo $_GET['value'];?>" target="_blank">
		                                        <div class="chip chip-info mr-1">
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
		                                </p>
                                    </div>
                                <?php 
                                	if($_SESSION['userDataLenstaxCrm']['user_role']=="1231")
                                	{
                                ?>
                                    <div class="card-body"> 
                                    	<div class="form-body">
											<div class="row">
												<div class="col-5">
													<div class="form-group row">
														<div class="col-md-4">
															<span>Forfeit Amount</span>
														</div>
														<div class="col-md-8">
															<div class="position-relative has-icon-left">
																<input type="number" id="amountForfeit" name="amountForfeit" placeholder="Enter Forfeit Amount" class="form-control" required>
																<input type="hidden" id="organizationIdForfeit" name="organizationIdForfeit" value="<?php echo $_GET['value'];?>">
																<div class="form-control-position">
																	<i class="feather icon-user"></i>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="col-7">
													<div class="form-group row">
														<div class="col-md-2">
															<span>Perticuler</span>
														</div>
														<div class="col-md-10">
															<div class="position-relative has-icon-left">
																<input type="text" id="amountForfeitPerticuler" name="amountForfeitPerticuler" placeholder="Perticuler" class="form-control" required>
																<div class="form-control-position">
																	<i class="feather icon-book"></i>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="col-6">
													<button type="button" onclick="submitForfeitAmount();" id="submitButton" class="btn btn-primary mr-1 mb-1">Submit</button>
													<button style="display:none;" id="loadingButton" class="btn btn-danger mb-1" type="button" disabled>
														<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
														Loading...
													</button>
												</div>
											</div>
										</div>
                                    </div> 
                                    <script type="text/javascript">
                                    	function submitForfeitAmount()
										{
											document.getElementById("submitButton").style.display = "block";
											document.getElementById("loadingButton").style.display = "none";
											
											if(confirm("Are You Sure You Want To Update The Balance ???"))
											{
												amountForfeit=document.getElementById("amountForfeit").value;
												organizationIdForfeit=document.getElementById("organizationIdForfeit").value;
												amountForfeitPerticuler=document.getElementById("amountForfeitPerticuler").value;

												amountForfeitPerticuler = amountForfeitPerticuler.replaceAll("&","~");
												
												if(organizationIdForfeit=="")
												{
													alert("Please Select Organization Before Submit");
													document.getElementById("submitButton").style.display = "block";
													document.getElementById("loadingButton").style.display = "none";
													return;
												}
												else if(amountForfeit=="")
												{
													alert("Please Provide Amount Before Submit");
													document.getElementById("submitButton").style.display = "block";
													document.getElementById("loadingButton").style.display = "none";
													return;
												}
												else if(amountForfeit<0)
												{
													alert("Please Provide Valid Amount Before Submit");
													document.getElementById("submitButton").style.display = "block";
													document.getElementById("loadingButton").style.display = "none";
													return;
												}
												else
												{
													var datastring="amountForfeit="+amountForfeit+"&amountForfeitPerticuler="+amountForfeitPerticuler+"&organizationIdForfeit="+organizationIdForfeit;
													$.ajax({
														type: "POST",
														url: 'backendFilesFolders/updateForfeitAmountBackend',
														catch:false,
														data:datastring,
														success: function(result)
														{
															str1=result;
															str1=str1.trim();
															
															if(!(str1.localeCompare("1")))
															{
																alert("Updated Successfully !!!");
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
											}
										}
                                    </script>
                                <?php 
                                	}
                                ?>
									<div class="table-responsive">
										<table class="table table-bordered">
											<thead>
												<tr>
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
													<td><?php echo number_format($rowOpeningBalance['opening_balance'],2); ?></td>
													<td></td>
													<td>0.00</td> 
												</tr> 
											<?php
												$totalDebitAmount = $rowOpeningBalance['opening_balance'];
												$totalCreditAmount = 0;
												$selectStatement = mysqli_query($conn,"select * from organization_ledger_statement where organization_id='".$function->dataDecryption($_GET['value'])."' order by id asc");
												while($rowStatement = mysqli_fetch_array($selectStatement))
												{
													$debitAmount = "0.00";
													$creditAmount = "0.00";

													if($rowStatement['debit_amount']>0)
													{
														$debitAmount = $rowStatement['debit_amount'];
													}
													if($rowStatement['credit_amount']>0)
													{
														$creditAmount = $rowStatement['credit_amount'];
													}

													$totalDebitAmount = $totalDebitAmount+$rowStatement['debit_amount'];
													$totalCreditAmount = $totalCreditAmount+$rowStatement['credit_amount'];
													if($rowStatement['transaction_type']=="Payment" || $rowStatement['transaction_type']=="Cash Receive") 
													{
											?>
												<tr class="table-success">
													<th scope="row"><a href="taxInvoice?value=<?php echo $function->dataEncryption($rowStatement['transaction_id']); ?>" target="_blank"><?php echo $rowStatement['transaction_id'];?></a></th>
													<td><?php echo $rowStatement['transaction_date'];?></td>
													<td><?php echo $rowStatement['particular_details'];?></td>
													<td><?php echo $debitAmount;?></td>
													<td><?php echo $creditAmount;?></td>
													<td>0.00</td>
												</tr>
											<?php 
													}
													else if($rowStatement['transaction_type']=="Forfeit Amount") 
													{
											?> 
												<tr class="table-primary">
													<th scope="row"><a href="taxInvoice?value=<?php echo $function->dataEncryption($rowStatement['transaction_id']); ?>" target="_blank"><?php echo $rowStatement['transaction_id'];?></a></th>
													<td><?php echo $rowStatement['transaction_date'];?></td>
													<td><?php echo $rowStatement['particular_details'];?></td>
													<td><?php echo $debitAmount;?></td>
													<td><?php echo $creditAmount;?></td>
													<td>0.00</td>
												</tr> 
											<?php 
													}
													else
													{
														if($rowStatement['transaction_type']=="Service")
														{
															$selectServiceLog = mysqli_query($conn,"select * from service_subscribe_log where log_id='".$rowStatement['transaction_id']."'");
															$rowServiceLog = mysqli_fetch_array($selectServiceLog);
															$selectServiceName = mysqli_query($conn,"select * from service_master where id='".$rowServiceLog['service_id']."'");
															$rowServiceName = mysqli_fetch_array($selectServiceName);
															$details = "Service Name : ".$rowServiceName['service_name']."<br>Period : ".$rowServiceLog['for_period']."<br>Particuler : ".$rowServiceLog['perticuler_details'];
														}
														else
														{
															$selectOrderMaster = mysqli_query($conn,"select * from order_product_details where id='".$rowStatement['transaction_id']."'");
															$rowOrderMaster = mysqli_fetch_array($selectOrderMaster);
															$selectProductName = mysqli_query($conn,"select * from product_master where product_id='".$rowOrderMaster['product_id']."'");
															$rowProductName = mysqli_fetch_array($selectProductName);
															$details = "Product Name : ".$rowProductName['product_name'];
														}
														$paymentDetails = mysqli_query($conn,"select * from payment_details where transaction_type='".$rowStatement['transaction_type']."' and transaction_id='".$rowStatement['transaction_id']."' and organization_id='".$function->dataDecryption($_GET['value'])."'");
														$rowPaymentDetails = mysqli_fetch_array($paymentDetails); 

														$paidStatus = 0;
														$totalDuePayment = 0;
														$tottalPaidPayment = 0;

														$totalDuePayment = $rowPaymentDetails['total_professional_fees']+$rowPaymentDetails['govt_fees']+$rowPaymentDetails['other_fees'];
														$tottalPaidPayment = $rowPaymentDetails['paid_professional_fees']+$rowPaymentDetails['paid_govt_fees']+$rowPaymentDetails['paid_other_fees'];
														if($totalDuePayment==$tottalPaidPayment)
														{
															$paidStatus = 1; 
														}
														$creditAmount1 = $debitAmount-$tottalPaidPayment; 

														if($paidStatus==0)
														{
											?> 
												<tr class="table-danger">
											<?php
														}
														else
														{
											?>
												<tr class="table-warning">
											<?php
														}
											?>
													<th scope="row"><a href="singleDueBill?value=<?php echo $function->dataEncryption($rowStatement['transaction_type']."~".$rowStatement['transaction_id']); ?>" target="_blank"><?php echo $rowStatement['transaction_id'];?></a></th>
													<td><?php echo $rowStatement['transaction_date'];?></td>
													<td><?php echo $details;?></td>
													<td><?php echo $debitAmount;?></td>
													<td><?php echo number_format($tottalPaidPayment,2);?></td>
													<td><?php echo number_format($creditAmount1,2);?></td>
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
													<td><?php echo number_format($totalDebitAmount,2);?></td>
													<td><?php echo number_format($totalCreditAmount,2);?></td>
													<td><?php echo number_format(($totalDebitAmount-$totalCreditAmount),2);?></td>
												</tr>
											</tfoot>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
					<section class="invoice-print mb-1">
						<div class="row">
							<div class="col-12 col-md-7 d-flex flex-column flex-md-row justify-content-end">
								<button class="btn btn-primary btn-print mb-1 mb-md-0"> <i class="feather icon-file-text"></i> Print</button>
							</div>
						</div>
					</section>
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
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
		<script src="app-assets/js/scripts/pages/invoice.js"></script>
	</body>
	<script type="text/javascript">

		function edit_customer(cust_id)
		{
			$("#editCustomer2").addClass("show");
			$("#editCustomer").addClass("show");

			$.ajax({
				type: "GET",
				url: 'module/customer/customer-detail-fetch.php?customer_id=' + cust_id,
				success: function(result)
				{
					var stringified = JSON.stringify(result);
					var parsedObj = JSON.parse(stringified);
					console.log(parsedObj.customer);
					var customer = parsedObj.customer;
					$("#cus_id").val(customer.customer_id);
					$("#first_name").val(customer.first_name);
					$("#last_name").val(customer.last_name);
					$("#middle_name").val(customer.middle_name);
					$("#address").val(customer.address);
					$("#pincode").val(customer.pin);
					/*$('#email').prop('readonly', true);*/
					$("#email").val(customer.email);
					$("#mobile").val(customer.mobile);
					$("#whatsapp").val(customer.whatsapp);
					$("#city").val(customer.city);
					$("#state").val(customer.state);
					if(customer.avatar_path !== '')
					{
						// alert('ttt');
						$("#profile_img").html('<img src="uploads/customers/'+customer.avatar_path+'" height="100px" width="100px">');
					}
				}
			});
		}
		function fetchledger(cust_id)
		{
			$.ajax({
				type: "GET",
				url: 'module/ladgerFetch.php?cust_id=' + cust_id,
				success: function(result)
				{
					var data = JSON.stringify(result);
					$('.dataTables_empty').hide();
					var ladger_data = JSON.parse(data);
					$('#cust_id').html(ladger_data.customer_id);
					$('#cust_name').html(ladger_data.customer_name);
					var ledger_row = ladger_data.records;
					for (i in ledger_row)
					{
						var invoice_id = "'"+ ledger_row[i]["invoice_id"] + "'";
						if(ledger_row[i]["transaction_type"] == "Service")
						{
							var service = "1" ;
						}
						else if(ledger_row[i]["transaction_type"] == "Order")
						{
							var service = "2" ;
						}
						
						if(ledger_row[i]["invoice_id"] !== "")
						{
							var checkbox = '<input type="checkbox" name="orderid[]" value="' + ledger_row[i]["id"] +'" disabled="disabled"/>';
						}
						else
						{
							var checkbox = '<input type="checkbox" name="orderid[]" value="' + ledger_row[i]["id"] +'"/>';
						}
						
						/*if(ledger_row[i]["invoice_id"] !== "")
						{
							var butt = '<td><a onclick="showInvoice(' + invoice_id +')" class="btn btn-primary btn-sm" style="color: #ffffff">Tax Invoice</a></td>';
						}
						else if(ledger_row[i]["invoice_id"] == "")
						{
							var butt = '<td><a onclick="viewdueBill('+ledger_row[i]["order_id"]+','+service+');" class="btn btn-primary btn-sm" style="color: #ffffff">Due Bill</a> | <a class="btn btn-primary btn-sm">Invoice</a></td>';
						}
						else if(ledger_row[i]["transaction_type"] == "Payment")
						{
							var butt = '<td><a class="btn btn-primary btn-sm" style="color: #ffffff">Tax Invoice</a></td>';
						}
						else if(ledger_row[i]["transaction_type"] == "Order")
						{
							var butt = '<td><a onclick="viewdueBill(' + ledger_row[i]["order_id"] + ');" class="btn btn-primary btn-sm" style="color: #ffffff">Due Bill</a> | <a class="btn btn-primary btn-sm">Invoice</a></td>';
						}
						*/
						
						if(ledger_row[i]["invoice_id"] == "")
						{
							var butt = '<td><a onclick="viewdueBill('+ledger_row[i]["order_id"]+','+service+');" class="btn btn-primary btn-sm" style="color: #ffffff">Due Bill</a> | <a class="btn btn-primary btn-sm">Invoice</a></td>';
						}
						else
						{
							if(ledger_row[i]["transaction_type"] == "Payment")
							{
								var butt = '<td><a onclick="showInvoice(' + invoice_id +')" class="btn btn-primary btn-sm" style="color: #ffffff">Tax Invoice</a></td>';
							}
							else
							{
								var butt = '<td><a onclick="viewdueBill('+ledger_row[i]["order_id"]+','+service+');" class="btn btn-primary btn-sm" style="color: #ffffff">Due Bill</a> | <a class="btn btn-primary btn-sm">Invoice</a></td>';
							}
						}
						
						if(ledger_row[i]["transaction_type"] == "Payment")
						{
							var product_name = '<p class="badge badge-success">Payment Done</p>';
						}
						else
						{
							var product_name = ledger_row[i]["product_name"];
						}
						
						if(ledger_row[i]["transaction_mode"] == "CR")
						{
							var txn_mode = '<p class="badge badge-success">Credit</p>';
						}
						else if(ledger_row[i]["transaction_mode"] == "DR")
						{
							var txn_mode = '<p class="badge badge-danger">Debit</p>';
						}
				 
						$('#ladger_table tr:last').after('<tr><td>' + checkbox + '</td><td>' + ledger_row[i]["create_on"] + '</td><td><b>' + ledger_row[i]["pre_balance"] + '</b></td><td>' + ledger_row[i]["order_id"] + '</td><td>' + product_name + '</td><td>' + ledger_row[i]["transaction_amount"] + '</td><td>' + ledger_row[i]["transaction_type"] + '</td><td>' + txn_mode + '</td><td><b>' + ledger_row[i]["post_balance"] + '</b></td>' + butt + '<tr>');
					}
					$('#ladger').modal('show');
				}
		
			});
		}
		function viewdueBill(id){
			window.open("service-due-invoice.php?type=duebill&order_id=" + id);
		}
		function showInvoice(id){
			window.open("tax-invoice.php?order_id=" + id);
		}
		function updateWalletAmount(x)
		{
			customerWalletBalance = $("#customerWalletBalance"+x).val();
			if(customerWalletBalance>0)
			{
				if(confirm("Are You Sure You Want To Update The Balance ???"))
				{
					var datastring="customerWalletBalance="+customerWalletBalance+"&customer="+x;
					$.ajax({
						type: "POST",
						url: 'module/customerWalletBalance.php',
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Updated Successfully !!!");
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
			}
		}
	</script>
</html>
<?php
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		}
	}
?> 