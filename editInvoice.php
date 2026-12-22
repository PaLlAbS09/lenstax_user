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

		$mainPageName = "Manage Organization";
		$subPageName = "Invoice List";

		$selectInvoicePaymentDetails = mysqli_query($conn,"select * from invoice_payment_details where invoice_id='".$function->dataDecryption($_GET['invoiceId'])."'");
		$rowInvoicePaymentDetails = mysqli_fetch_array($selectInvoicePaymentDetails);
?>  
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Invoice Edit | Lenstax</title>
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
		<link rel="stylesheet" type="text/css" href="assets/css/style.css">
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
					<section id="basic-datatable">
						<div class="row" id="basic-table">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Invoice Details</h4><input type="hidden" value="<?php echo $_GET['invoiceId'];?>" id="invoiceId">
									</div>
									<div class="card-content">
										<div class="table-responsive">
											<table class="table table-bordered">
												<thead>
													<tr>
														<th rowspan="2">Service Details</th>
														<th colspan="3">Professional Fees</th>
														<th colspan="3">Government Fees</th>
														<th colspan="3">Others Fees</th>
													</tr>
													<tr>
														<th>Original</th>
														<th>Previous Paid</th>
														<th>Invoice Amt.</th>
														<th>Original</th>
														<th>Previous Paid</th>
														<th>Invoice Amt.</th>
														<th>Original</th>
														<th>Previous Paid</th>
														<th>Invoice Amt.</th>
													</tr>
												</thead>
												<tbody>
												<?php
													$counter = 1;
													$selectPayment = mysqli_query($conn,"select * from payment_details where organization_id in (select organization_id from invoice_payment_details where invoice_id='".$function->dataDecryption($_GET['invoiceId'])."') order by id desc");
													while($rowPayment = mysqli_fetch_array($selectPayment))
													{
														$selectInvoiceDetails = mysqli_query($conn,"select * from invoice_details where payment_id='".$rowPayment['id']."' and invoice_id='".$function->dataDecryption($_GET['invoiceId'])."'");
														$rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails);
														$details = "";
														if($rowPayment['transaction_type']=="Service")
														{
															$selectServiceLog = mysqli_query($conn,"select * from service_subscribe_log where log_id='".$rowPayment['transaction_id']."'");
															$rowServiceLog = mysqli_fetch_array($selectServiceLog);
															$selectServiceName = mysqli_query($conn,"select * from service_master where id='".$rowServiceLog['service_id']."'");
															$rowServiceName = mysqli_fetch_array($selectServiceName);
															$details = "Service Name : ".$rowServiceName['service_name']."<br>Period : ".$rowServiceLog['for_period'];
														}
														else
														{
															$selectOrderMaster = mysqli_query($conn,"select * from order_product_details where id='".$rowPayment['transaction_id']."'");
															$rowOrderMaster = mysqli_fetch_array($selectOrderMaster);
															$selectProductName = mysqli_query($conn,"select * from product_master where product_id='".$rowOrderMaster['product_id']."'");
															$rowProductName = mysqli_fetch_array($selectProductName);
															$details = "Product Name : ".$rowProductName['product_name'];
														}
														$previousPaidProfessionalFees = $rowPayment['paid_professional_fees']-$rowInvoiceDetails['professional_fees'];
														$previousPaidGovtFees = $rowPayment['paid_govt_fees']-$rowInvoiceDetails['govt_fees'];
														$previousPaidOtherFees = $rowPayment['paid_other_fees']-$rowInvoiceDetails['other_fees'];
												?> 
													<tr><input type="hidden" value="<?php echo $rowPayment['id'];?>" id="rowId<?php echo $counter;?>">
														<th scope="row">
														<?php 
															if($rowPayment['transaction_type']=="Order")
															{
														?>
															<a href="editOrder?value=<?php echo $function->dataEncryption($rowPayment['transaction_id']); ?>" target="_blank">
														<?php
															}
															else
															{
														?>
															<a href="editService?value=<?php echo $function->dataEncryption($rowPayment['transaction_id']); ?>" target="_blank">
														<?php
															}
														?>
																<?php echo $rowPayment['transaction_type'];?> ID : <?php echo $rowPayment['transaction_id'];?>
															</a><br>
															<?php echo $details;?>
														</th>
														<td>
															<label><?php echo $rowPayment['total_professional_fees'];?></label>
															<input type="hidden" value="<?php echo $rowPayment['total_professional_fees'];?>" id="actualProfessionalFees<?php echo $counter;?>">
														</td>
														<td>
															<label><?php echo $previousPaidProfessionalFees;?></label>
															<input type="hidden" value="<?php echo $previousPaidProfessionalFees;?>" id="paidProfessionalFees<?php echo $counter;?>">
														</td>
														<td>
															<input type="number" class="form-control" id="invoiceProfessionalFees<?php echo $counter;?>" onchange="calcTotalPaid(<?php echo $counter;?>);" value="<?php if($rowInvoiceDetails['professional_fees']>0){echo $rowInvoiceDetails['professional_fees'];}else{ echo "0";}?>">
														</td>
														<td>
															<label><?php echo $rowPayment['govt_fees'];?></label>
															<input type="hidden" value="<?php echo $rowPayment['govt_fees'];?>" id="actualGovtFees<?php echo $counter;?>">
														</td>
														<td>
															<label><?php echo $previousPaidGovtFees;?></label>
															<input type="hidden" value="<?php echo $previousPaidGovtFees;?>" id="paidGovtFees<?php echo $counter;?>">
														</td>
														<td>
															<input type="number" class="form-control" id="invoiceGovtFees<?php echo $counter;?>" onchange="calcTotalPaid(<?php echo $counter;?>);" value="<?php if($rowInvoiceDetails['govt_fees']>0){echo $rowInvoiceDetails['govt_fees'];}else{ echo "0";}?>">
														</td>
														<td>
															<label><?php echo $rowPayment['other_fees'];?></label>
															<input type="hidden" value="<?php echo $rowPayment['other_fees'];?>" id="actualOtherFees<?php echo $counter;?>">
														</td>
														<td>
															<label><?php echo $previousPaidOtherFees;?></label>
															<input type="hidden" value="<?php echo $previousPaidOtherFees;?>" id="paidOtherFees<?php echo $counter;?>">
														</td>
														<td>
															<input type="number" class="form-control" id="invoiceOtherFees<?php echo $counter;?>" onchange="calcTotalPaid(<?php echo $counter;?>);" value="<?php if($rowInvoiceDetails['other_fees']>0){echo $rowInvoiceDetails['other_fees'];}else{ echo "0";}?>">
														</td>
													</tr>
												<?php
														$counter++;
													} 
												?>
												</tbody>
											</table>
											<input type="hidden" value="<?php echo $counter;?>" id="valueCounter">
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-6 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Fees Details</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal">
												<div class="form-body">
													<div class="row">
														<div class="col-12">
															<div class="form-group row">
																<div class="col-md-6">
																	<span>Total Professional Fees</span>
																</div>
																<div class="col-md-6">
																	<input type="number" id="totalProfessionalFees" class="form-control" name="totalProfessionalFees" placeholder="Total Professional Fees" disabled>
																</div>
															</div>
														</div>
														<div class="col-12">
															<div class="form-group row">
																<div class="col-md-6">
																	<span>Total Government Fees</span>
																</div>
																<div class="col-md-6">
																	<input type="number" id="totalGovernmentFees" class="form-control" name="totalGovernmentFees" placeholder="Total Government Fees" disabled>
																</div>
															</div>
														</div>
														<div class="col-12">
															<div class="form-group row">
																<div class="col-md-6">
																	<span>Total Others Fees</span>
																</div>
																<div class="col-md-6">
																	<input type="number" id="totalOthersFees" class="form-control" name="totalOthersFees" placeholder="Total Others Fees" disabled>
																</div>
															</div>
														</div>
														<div class="col-12">
															<div class="form-group row">
																<div class="col-md-6">
																	<span>Total Fees</span>
																</div>
																<div class="col-md-6">
																	<input type="number" id="totalAmount" class="form-control" name="totalAmount" placeholder="Total Fees" disabled>
																</div>
															</div>
														</div>
														<!-- <div class="col-md-8 offset-md-4" id="submitButton">
															<button type="button" class="btn bg-gradient-primary mr-1 mb-1 waves-effect waves-light" id="renewServiceButton" onclick="makePayment(<?php echo "'".$rowInvoicePaymentDetails['organization_id']."'"?>);">Edit Invoice</button>
															<button style="display:none;" id="loadingRenewServiceButton" class="btn btn-danger mb-1" type="button" disabled>
																<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																Loading...
															</button>
														</div> --> 
													</div>
												</div>
											</form>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-6 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Payment Details</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal">
												<div class="form-body">
													<div class="row">
														<div class="col-12">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Pay Through</span>
																</div>
																<div class="col-md-8">
																	<select id="payThrough" class="form-control">
																		<option value="Cash" <?php if($rowInvoicePaymentDetails['paid_through']=="Cash"){echo "selected";}?>>Cash</option>
																		<option value="Cheque" <?php if($rowInvoicePaymentDetails['paid_through']=="Cheque"){echo "selected";}?>>Cheque</option>
																		<option value="Online" <?php if($rowInvoicePaymentDetails['paid_through']=="Online"){echo "selected";}?>>Online</option>
																	</select>
																</div>
															</div>
														</div>
														<div class="col-12">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Remarks</span>
																</div>
																<div class="col-md-8">
																	<textarea class="form-control" id="remarks" ><?php echo $rowInvoicePaymentDetails['remerks'];?></textarea>
																</div>
															</div>
														</div>
														<div class="col-12">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Received In</span>
																</div>
																<div class="col-md-8">
																	<select id="receivedThrough" class="form-control">
																	<?php
																		$selectReceivedThrough = mysqli_query($conn,"select * from received_in_out where status='1'");
																		while($rowReceivedThrough = mysqli_fetch_array($selectReceivedThrough))
																		{
																	?>
																		<option value="<?php echo $rowReceivedThrough['id'];?>" <?php if($rowInvoicePaymentDetails['received_in']==$rowReceivedThrough['id']){echo "selected";}?>><?php echo $rowReceivedThrough['account_name'];?></option>
																	<?php
																		}
																	?>
																	</select>
																</div>
															</div>
														</div>
														<div class="col-md-8 offset-md-4" id="submitButton">
															<button type="button" class="btn bg-gradient-primary mr-1 mb-1 waves-effect waves-light" id="renewServiceButton" onclick="makePayment(<?php echo "'".$rowInvoicePaymentDetails['organization_id']."'"?>);">Edit Invoice</button>
															<button style="display:none;" id="loadingRenewServiceButton" class="btn btn-danger mb-1" type="button" disabled>
																<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																Loading...
															</button>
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
	</body>
	<script type="text/javascript">
		function calcTotalPaid(x)
		{
			valueCounter = document.getElementById("valueCounter").value;
			totalProfessionalFees = 0;
			totalGovernmentFees = 0;
			totalOthersFees = 0;
			totalAmount = 0;
			
			var i = 1;
			while(i<valueCounter)
			{
				totalRowAmount = 0;
				professionalFees = document.getElementById("invoiceProfessionalFees"+i).value;
				govtFees = document.getElementById("invoiceGovtFees"+i).value;
				otherFees = document.getElementById("invoiceOtherFees"+i).value;
				
				if(professionalFees=="")
				{
					professionalFees = 0;
				}
				if(govtFees=="")
				{
					govtFees = 0;
				}
				if(otherFees=="")
				{
					otherFees = 0;
				}
				
				totalRowAmount = parseFloat(professionalFees)+parseFloat(govtFees)+parseFloat(otherFees);
				totalProfessionalFees = parseFloat(totalProfessionalFees)+parseFloat(professionalFees);
				totalGovernmentFees = parseFloat(totalGovernmentFees)+parseFloat(govtFees);
				totalOthersFees = parseFloat(totalOthersFees)+parseFloat(otherFees);
				
				i++;
			}
			
			document.getElementById("totalProfessionalFees").value=totalProfessionalFees.toFixed(2);
			document.getElementById("totalGovernmentFees").value=totalGovernmentFees.toFixed(2);
			document.getElementById("totalOthersFees").value=totalOthersFees.toFixed(2);
			totalAmount = parseFloat(totalProfessionalFees)+parseFloat(totalGovernmentFees)+parseFloat(totalOthersFees);
			document.getElementById("totalAmount").value=totalAmount.toFixed(2);
		}
		function makePayment(x)
		{
			invoiceId = document.getElementById("invoiceId").value;
			valueCounter = document.getElementById("valueCounter").value;
			totalProfessionalFees = document.getElementById("totalProfessionalFees").value;
			totalGovernmentFees = document.getElementById("totalGovernmentFees").value;
			totalOthersFees = document.getElementById("totalOthersFees").value;
			totalAmount = document.getElementById("totalAmount").value;
			payThrough = document.getElementById("payThrough").value;
			remarks = document.getElementById("remarks").value;
			receivedThrough = document.getElementById("receivedThrough").value;
			remarks = remarks.replaceAll("&","~");
			
			document.getElementById("renewServiceButton").style.display = "none";
			document.getElementById("loadingRenewServiceButton").style.display = "block";
			
			var i = 1;
			var j = 1;
			var rowVal = "";
			while(i<valueCounter)
			{
				rowId = document.getElementById("rowId"+i).value;
				actualProfessionalFees = document.getElementById("actualProfessionalFees"+i).value;
				paidProfessionalFees = document.getElementById("paidProfessionalFees"+i).value;
				invoiceProfessionalFees = document.getElementById("invoiceProfessionalFees"+i).value;
				actualGovtFees = document.getElementById("actualGovtFees"+i).value;
				paidGovtFees = document.getElementById("paidGovtFees"+i).value;
				invoiceGovtFees = document.getElementById("invoiceGovtFees"+i).value;
				actualOtherFees = document.getElementById("actualOtherFees"+i).value;
				paidOtherFees = document.getElementById("paidOtherFees"+i).value;
				invoiceOtherFees = document.getElementById("invoiceOtherFees"+i).value;
				
				if(i==1)
				{
					rowVal = rowId+"~"+actualProfessionalFees+"~"+paidProfessionalFees+"~"+invoiceProfessionalFees+"~"+actualGovtFees+"~"+paidGovtFees+"~"+invoiceGovtFees+"~"+actualOtherFees+"~"+paidOtherFees+"~"+invoiceOtherFees;
				}
				else
				{
					rowVal = rowVal+"|"+rowId+"~"+actualProfessionalFees+"~"+paidProfessionalFees+"~"+invoiceProfessionalFees+"~"+actualGovtFees+"~"+paidGovtFees+"~"+invoiceGovtFees+"~"+actualOtherFees+"~"+paidOtherFees+"~"+invoiceOtherFees;
				}
				i++;
			} 
			if(rowVal=="")
			{
				alert("Pleaes Select Payment Befor Submit.");
				document.getElementById("renewServiceButton").style.display = "block";
				document.getElementById("loadingRenewServiceButton").style.display = "none";
				return;
			}
			else
			{
				dataString = 'rowVal='+rowVal+'&valueCounter='+valueCounter+'&org_id='+x+'&totalProfessionalFees='+totalProfessionalFees+'&totalGovernmentFees='+totalGovernmentFees+'&totalOthersFees='+totalOthersFees+'&totalAmount='+totalAmount+'&payThrough='+payThrough+'&receivedThrough='+receivedThrough+'&remarks='+remarks+'&invoiceId='+invoiceId;
				$.ajax({
					type: "POST",
					url: "backendFilesFolders/editInvoiceBackend",
					data: dataString,
					success: function (result)
					{
						location.href = "taxInvoice?value="+invoiceId;
					}
				});
			}
		}
	</script>
</html>
<?php
	}
?>