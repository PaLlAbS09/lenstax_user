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
		if(in_array(71, $user_roles))
		{
			$mainPageName = "Financial Accounting";
			$subPageName = "Money Transfer";

			// $selectReceivedInOut = mysqli_query($conn,"select * from received_in_out where id='1'");
			// $rowReceivedInOut = mysqli_fetch_array($selectReceivedInOut);

			// $accountBalance = $rowReceivedInOut['account_balance'];

			$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			$rowUser = mysqli_fetch_array($selectUser);

			$accountBalance = $rowUser["wallet"];
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Money Transfer | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
        <style>
            .row.match-height > [class*="col-"] { display: flex; }
            .row.match-height .card { display: flex; flex-direction: column; width: 100%; }
            .row.match-height .card-content,
            .row.match-height .card-body { display: flex; flex-direction: column; flex: 1 1 auto; }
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
										<?php
											$selectuser = mysqli_query($conn, "select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
											$rowUser = mysqli_fetch_array($selectuser);

											$userName = $rowUser["first_name"]." ".$rowUser["last_name"];
										?>
										<h4 class="card-title">Ledger of <b style="color: #ff0000ff;"><?php echo $userName; ?></b></h4> <?php if ($accountBalance>0){echo "<div class='badge badge-pill badge-glow badge-warning mr-1 mb-1' style='cursor: pointer;'>Total Cash In Hand Tiil Date: ".$accountBalance."</div>";} else {echo "<div class='badge badge-pill badge-glow badge-success mr-1 mb-1' style='cursor: pointer;'>No need to transfer Money</div>";}?>
									</div>
									<div class="card-content">
										<div class="card-body">
											<div class="table-responsive">
												<table class="table table-bordered"> 
													<thead>
														<tr>
															<th>#</th>
															<th>Invoice ID</th>
															<th>Total Amount</th>
															<th>Government Fees</th>
															<th>professional Fees</th>
															<th>Others Fees</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$counter = 1;
                                                        function feeColor($v) 
                                                        {
                                                            $n = (float)trim((string)$v);
                                                            return $n > 0 ? '#01b528ff' : '#ff0000ff'; // green or red
                                                        }

														$selectEmployeeLedger = mysqli_query($conn,"select * from employee_cash_ledger where transaction_of='".$_SESSION['userDataLenstaxCrm']['user_id']."' and transaction_settled='0' order by id asc");
														while($rowEmployeeLedger = mysqli_fetch_array($selectEmployeeLedger))
														{
															$invoiceId = $rowEmployeeLedger['transaction_id'];

															$selectInvoicePaymentDetails = mysqli_query($conn,"select * from invoice_payment_details where invoice_id='".$invoiceId."' and paid_amount='".$rowEmployeeLedger['credit_amount']."'");
                                                            $rowInvoicePaymentDetails = mysqli_fetch_array($selectInvoicePaymentDetails);                                                            

                                                            $totalFees  = $rowInvoicePaymentDetails['total_fees'];
                                                            $totalGvrtFees  = $rowInvoicePaymentDetails['total_government_fees'];
                                                            $totalprofessionalFees  = $rowInvoicePaymentDetails['total_professional_fees'];
                                                            $totalOtherFees  = $rowInvoicePaymentDetails['total_other_fees'];

													?> 
														<tr><input type="hidden" value="<?php echo $invoiceId;?>" id="rowId<?php echo $counter;?>">
                                                            <td>
																<?php
																	if(mysqli_num_rows(mysqli_query($conn,"select * from money_transfer_invoice_mappring where invoice_id='".$invoiceId."'")) == 0)
																	{
																?>
																<input type="checkbox" class="invoice-checkbox" name="invoices[]" id="rowIdChecked<?php echo $counter;?>" value="<?php echo htmlspecialchars($invoiceId);?>" data-amount="<?php echo (float)$rowEmployeeLedger['credit_amount'];?>">
																<?php
																	}
																?>
															</td>
															<td><?php echo htmlspecialchars($invoiceId);?></td>
															<td style="color: <?= feeColor($totalFees); ?>"><?= htmlspecialchars($totalFees) ;?></td>
                                                            <td style="color: <?= feeColor($totalGvrtFees); ?>"><?= htmlspecialchars($totalGvrtFees) ;?></td>
                                                            <td style="color: <?= feeColor($totalprofessionalFees); ?>"><?= htmlspecialchars($totalprofessionalFees) ;?></td>
                                                            <td style="color: <?= feeColor($totalOtherFees); ?>"><?= htmlspecialchars($totalOtherFees) ;?></td>
														</tr>
													<?php
																$counter++;
														}
													?>
													</tbody>
												</table>
												<input type="hidden" value="<?php echo $counter;?>" id="valueCounter">
												<input type="hidden" value="<?php echo $function->dataDecryption($_GET['value']);?>" id="organization">
												<input type="hidden" value="<?php echo $customerId;?>" id="customer">
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
					<form class="form form-horizontal mb-4" id="formId" action="backendFilesFolders/moneyTransferBackend" method="POST" enctype="multipart/form-data">
						<section class="basic-select2">
							<div class="row match-height">
								<div class="col-md-6 col-12"> 
									<div class="card h-100">
										<div class="card-content">
											<div class="card-body">
												<form class="form form-horizontal" id="formId" action="backendFilesFolders/moneyTransferBackend" method="POST" enctype="multipart/form-data">
													<div class="form-body">
														<div class="row">
															<div class="col-12">
																<div class="form-group row">
																	<div class="col-md-4">
																		<span>From Account</span>
																	</div>
																	<div class="col-md-8">
																		<div class="position-relative has-icon-left">
																			<select id="selectFromAccount" name="selectFromAccount" class="select2 form-control">
																				<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select</option>
																			<?php
																				$selectAccountQuery = mysqli_query($conn, "SELECT * from received_in_out where id='1'");
																				while ($selectAccount_fetch = mysqli_fetch_array($selectAccountQuery))
																				{
																			?>
																				<option value="<?php echo $selectAccount_fetch['id'] ?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $selectAccount_fetch['account_name']?></option>
																			<?php
																				} 
																			?>
																			</select>
																			<div class="form-control-position">
																				<i class="feather icon-map"></i>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
															<div class="col-12">
																<div class="form-group row">
																	<div class="col-md-4">
																		<span>To Account</span>
																	</div>
																	<div class="col-md-8">
																		<div class="position-relative has-icon-left">
																			<select id="selectToAccount" name="selectToAccount" class="select2 form-control">
																				<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select</option>
																			<?php
																				$selectAccountQuery = mysqli_query($conn, "SELECT * from received_in_out where id!='1'");
																				while ($selectAccount_fetch = mysqli_fetch_array($selectAccountQuery))
																				{
																			?>
																				<option value="<?php echo $selectAccount_fetch['id'] ?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $selectAccount_fetch['account_name']?></option>
																			<?php
																				} 
																			?>
																			</select>
																			<div class="form-control-position">
																				<i class="feather icon-map"></i>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="row">
															<div class="col-12">
																<div class="form-group row">
																	<div class="col-md-4">
																		<span>Amount</span>
																	</div>
																	<div class="col-md-8">
																		<div class="position-relative has-icon-left">
																			<input type="number" id="amount" name="amount" placeholder="Enter Amount" class="form-control" onchange="chkAmount();" readonly required>
																			<input type="hidden" id="totalCashInHandAmount" name="totalCashInHandAmount" value=<?php echo $accountBalance;?> class="form-control">
																			<input type="hidden" id="selectedInvoiceIdsCsv" name="selectedInvoiceIdsCsv" value="">
																			<div class="form-control-position">
																				<i class="feather icon-user"></i>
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
								<div class="col-md-6 col-12"> 
									<div class="card h-100">
										<div class="card-content">
											<div class="card-body">
												<div class="form-body">
													<div class="row">														
														<div class="col-12">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Bill</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="bill" name="bill" class="select2 form-control" onchange="uploadBill()">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select</option>
																			<option value="1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Yes</option>
																			<option value="0">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;No</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-map"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div> 
													<div class="row">
														<div class="col-12" id="uploadBill" style="display:none;">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Upload Bill</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type='file' onchange="readURL(this);" id="billFile" class="form-control" name="billFile">
																		<div class="form-control-position">
																			<i class="feather icon-at-help-circle"></i>
																		</div>
																		<script>
																			function readURL(input)
																			{
																				if (input.files && input.files[0])
																				{
																					var reader = new FileReader();
																					reader.onload = function (e)
																					{
																						$('#blah')
																							.attr('src', e.target.result)
																							.width(150)
																							.height(200);
																					};
																					reader.readAsDataURL(input.files[0]);
																				}
																			}
																		</script>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-12" id="uploadBillImage" style="display:none;">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Image</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<img id="blah" src="app-assets/images/portrait/small/default.jpg" style="height:200px;width:200px;" alt="your image" />
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-12">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Remarks</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<textarea id="remarks" name="remarks" placeholder="Remarks" class="form-control"></textarea>
																		<div class="form-control-position">
																			<i class="feather icon-user"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-8 offset-md-5">
															<button type="button" onclick="submitForm();" id="submitButton" class="btn btn-primary mr-1 mb-1">Submit</button>
															<button style="display:none;" id="loadingButton" class="btn btn-danger mb-1" type="button" disabled>
																<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																Loading...
															</button>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
					
					</form>
				</div>
			</div>
		</div>
        <script>
                function equalizeCards(){
                    var $cards = $('.row.match-height .card');
                    $cards.css('height','auto'); // reset first
                    var max = 0;
                    $cards.each(function(){ max = Math.max(max, $(this).outerHeight()); });
                    $cards.height(max);
                }
                $(window).on('load resize', equalizeCards);
                // If content toggles (like #uploadBill), call again after toggle:
                function uploadBill(){
                    var val = $('#bill').val();
                    if(val === '1'){
                    $('#uploadBill, #uploadBillImage').show();
                    }else{
                    $('#uploadBill, #uploadBillImage').hide();
                    }
                    equalizeCards();
                }
        </script>
		
		<div class="sidenav-overlay"></div>
		<div class="drag-target"></div>
		<?php include 'base/footer.php'; ?>
		<script src="app-assets/vendors/js/vendors.min.js"></script>
		<script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
		<script src="app-assets/js/scripts/forms/select/form-select2.js"></script>
        <script>
            // Recalculate amount from checked boxes
            function recalcSelectedTotal() {
                const checkboxes = document.querySelectorAll('.invoice-checkbox');
                let total = 0.0;
                const ids = [];

                checkboxes.forEach(cb => {
                if (cb.checked) {
                    const amt = parseFloat(cb.getAttribute('data-amount')) || 0;
                    total += amt;
                    ids.push(cb.value);
                }
                });

                // Set the Amount field
                const amountEl = document.getElementById('amount');
                amountEl.value = total.toFixed(2);

                // Also keep a CSV (optional)
                const hiddenCsv = document.getElementById('selectedInvoiceIdsCsv');
                if (hiddenCsv) hiddenCsv.value = ids.join(',');
            }

            // attach listeners to all invoice checkboxes (run once on load)
            document.addEventListener('DOMContentLoaded', function () {
                const checkboxes = document.querySelectorAll('.invoice-checkbox');
                checkboxes.forEach(cb => cb.addEventListener('change', recalcSelectedTotal));
                recalcSelectedTotal(); // initialize (in case some are pre-checked)
            });

			function chkAmount()
			{
				var amount = parseFloat(document.getElementById("amount").value);
    			var totalCashInHandAmount = parseFloat(document.getElementById("totalCashInHandAmount").value);

				if(amount > totalCashInHandAmount)
				{
					alert("Please provide the Amount below or same as Cash In Hand Amount !!");
					document.getElementById("amount").value = "0.00";
					return;
				}
			}
			function uploadBill()
			{
				billDetails=document.getElementById("bill").value; 
				
				if(billDetails==1)
				{
					document.getElementById("uploadBill").style.display = "block";
					document.getElementById("uploadBillImage").style.display = "block";
				}
				else
				{
					document.getElementById("uploadBill").style.display = "none";
					document.getElementById("uploadBillImage").style.display = "none";
				}
			}

			function submitForm()
			{
				document.getElementById("submitButton").style.display = "block";
				document.getElementById("loadingButton").style.display = "none";
							
				selectFromAccount=document.getElementById("selectFromAccount").value;
				selectToAccount=document.getElementById("selectToAccount").value;
				amount=document.getElementById("amount").value;
				bill=document.getElementById("bill").value;
				billFile=document.getElementById("billFile").value;
				
				if(selectFromAccount=="")
				{
					alert("Please Select Account Before Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else if(selectToAccount=="")
				{
					alert("Please Select Account Before Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else if(selectToAccount==selectFromAccount)
				{
					alert("Please Select Another Destination Account Before Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else if(amount=="")
				{
					alert("Please Provide Amount Before Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else if(amount<0)
				{
					alert("Please Provide Valid Amount Before Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else if(bill=="")
				{
					alert("Please Select if There is Any Bill or Not");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else if(bill==1)
				{	
					if(billFile=="")
					{
						alert("Please upload your bill");
						document.getElementById("submitButton").style.display = "block";
						document.getElementById("loadingButton").style.display = "none";
						return;
					}
					else
					{
						document.getElementById("formId").submit();
					}
				}
				else
				{
					document.getElementById("formId").submit();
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