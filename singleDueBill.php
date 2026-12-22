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

		$values = $function->dataDecryption($_GET['value']);
		$valuesDetails = explode("~",$values);
		$transactionType = $valuesDetails[0];
		$transactionId = $valuesDetails[1];
		$details = "";

		if($transactionType=="Service")
		{
			$selectServiceOrderDetails = mysqli_query($conn,"select * from service_subscribe_log where log_id='".$transactionId."'");
		}
		else
		{
			$selectServiceOrderDetails = mysqli_query($conn,"select * from order_product_details where id='".$transactionId."'");
		}
		$rowServiceOrderDetails = mysqli_fetch_array($selectServiceOrderDetails);
		$organizationId = $rowServiceOrderDetails['organization_id'];
		$customerId = $rowServiceOrderDetails['customer_id']; 

		$selectPaymentDetails = mysqli_query($conn,"select * from organization_ledger_statement where organization_id='".$organizationId."' and transaction_type='".$transactionType."' and transaction_id='".$transactionId."'");
		$invoiceDetailsShort = mysqli_fetch_array($selectPaymentDetails);
		$invoiceDate = $invoiceDetailsShort['transaction_date'];
		
		$selectOrganizationName = mysqli_query($conn,"select * from organization_master where organization_id='".$organizationId."'");
		$rowOrganizationName = mysqli_fetch_array($selectOrganizationName);
		$organizationName = $rowOrganizationName["organization_name"];
		
		$selectCustomerName = mysqli_query($conn,"select * from customer_master where customer_id='".$customerId."'");
		$rowCustomerName = mysqli_fetch_array($selectCustomerName);
		$full_name = $rowCustomerName["first_name"]." ".$rowCustomerName["middle_name"]." ".$rowCustomerName["last_name"];
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Invoice | Lenstax</title>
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
		<style>
			p {
				margin-top: 0;
				margin-bottom: 1rem;
				color: #000000;
			}
		</style>
	</head> 
	<body class="vertical-layout vertical-menu-modern 2-columns navbar-floating footer-static" style="margin-top:-50px" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
		<div class="app-content content" style="margin-left: 0;">
			<div class="content-wrapper">
				<div class="content-body">
					<!-- invoice functionality start -->
					<section class="invoice-print mb-1">
						<div class="row">
							<div class="col-12 col-md-6 d-flex flex-column flex-md-row justify-content-end">
								<button class="btn btn-primary btn-print mb-1 mb-md-0"> <i class="feather icon-file-text"></i> Print</button>
							</div>
						</div>
					</section>
					<!-- invoice functionality end -->
					<!-- invoice page -->
					<section class="card invoice-page" id="section-to-print">
						<div id="invoice-template" class="card-body">
							<!-- Invoice Company Details -->
							<div id="invoice-company-details" class="row">
								<div class="col-sm-6 col-12 text-left pt-1">
									<div class="media pt-1">
										<img src="uploads/mini-logo.png" alt="company logo" style="width: 150px;height: 130px;">
									</div>
								</div>
								<div class="col-sm-6 col-12 text-right">
								
									<h1>Transaction Details</h1>
									<div class="invoice-details mt-2">
										<h6>Transaction No.</h6>
										<p><?php echo $transactionId; ?></p>
										<h6 class="mt-2">Bill Date</h6>
										<p><?php echo $invoiceDate; ?></p>
									</div>
								</div>
							</div>
							<div id="invoice-customer-details" class="row pt-2">
								<div class="col-sm-6 col-12 text-left">
									<h5>Recipient</h5>
									<div class="recipient-info my-2">
										<p><?php echo $full_name; ?></p>
										<p><?php echo $organizationName; ?></p>
										<p><?php echo $rowCustomerName["address"]." ".$rowCustomerName["sub_city"]; ?></p>
										<p><?php echo $rowCustomerName["city"]." ".$rowCustomerName["state"]." ".$rowCustomerName["pin"]; ?></p>
									</div>
									<div class="recipient-contact pb-2">
										<p>
											<i class="feather icon-mail"></i>
											<?php echo $rowCustomerName["email"]; ?>
										</p>
										<p>
											<i class="feather icon-phone"></i>
											<?php echo $rowCustomerName["mobile"]; ?>
										</p>
									</div>
								</div>
								<div class="col-sm-6 col-12 text-right">
									<h5>Lenstax Solutions Private Limited</h5>
									<div class="company-info my-2">
										<p><b>Corporate Office</b></p>
										<p>Queen Mension 12 Park Street,</p>
										<p>Gate no-2,1st Floor,Kolkata</p>
										<p>West Bengal 700071</p>
									</div>
									<div class="company-contact">
										<p>
											<i class="feather icon-mail"></i>
											accounts@lenstax.com
										</p>
										<p>
											<i class="feather icon-phone"></i>
											+91 70019 04793
										</p>
									</div>
								</div>
							</div>
							<div id="invoice-items-details" class="pt-1 invoice-items-table">
								<div class="row">
									<div class="table-responsive col-12">
										<table class="table">
											<thead>
												<tr>
													<th>#</th>
													<th>PARTICULARS</th>
													<th>FY</th>
													<th>RATE</th>
													<th>TAX</th>
													<th>PROFFESIONAL AMOUNT</th>
												</tr>
											</thead>
											<tbody>
											<?php
												$baseAmount = 0;
												$tax_amount = 0;
												$total_tax_amount = 0;
												$total_amount = 0;
												$totalProfewssionalFees = 0;
												$totalGovtFees = 0;
												$totalOtherFees = 0;
												$grand_total = 0;
												
												$selectInvoiceDetails = mysqli_query($conn,"select * from payment_details where transaction_type='".$transactionType."' and transaction_id='".$transactionId."'");
												$rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails);
												$hashDetails = "";
												$perticulerDetails = "";
												
												$hashDetails = $transactionType." Id : ".$transactionId."<br>";
												if($transactionType=="Service")
												{
													$forPeriod = $rowServiceOrderDetails['for_period'];
													$perticulerDetails = $rowServiceOrderDetails['perticuler_details'];
													$selectServiceMaster = mysqli_query($conn,"select * from service_master where id='".$rowServiceOrderDetails['service_id']."'");
													$rowServiceMaster = mysqli_fetch_array($selectServiceMaster);
													$hashDetails = $hashDetails."Service Name : ".$rowServiceMaster['service_name'];
												}
												else if($transactionType=="Order")
												{
													$selectProduct = mysqli_query($conn,"select * from product_master where product_id='".$rowServiceOrderDetails['product_id']."'");
													$rowProduct = mysqli_fetch_array($selectProduct);
													$forPeriod = "NA";
													$perticulerDetails = $rowServiceOrderDetails['perticuler_details']; 
													$hashDetails = $hashDetails."Product Name : ".$rowProduct['product_name'];
												}
												
												$baseAmount = $rowInvoiceDetails['total_professional_fees'] * 100 / 118;
												$total_amount = $total_amount+$baseAmount;
												$tax_percent = 18;
												$tax_amount = $baseAmount * $tax_percent / 100;
												$total_tax_amount = $total_tax_amount+$tax_amount; 
												$grand_total = $grand_total+$rowInvoiceDetails['total_professional_fees']+$rowInvoiceDetails['govt_fees']+$rowInvoiceDetails['other_fees'];
											?>
												<tr>
													<td><?php echo $hashDetails;?></td>
													<td><?php echo $perticulerDetails;?></td>
													<td><?php echo $forPeriod;?></td>
													<td><i class="fas fa-rupee-sign" style="font-size: 10px"></i><?php echo number_format($baseAmount, 2 ); ?></td>
													<td><i class="fas fa-rupee-sign" style="font-size: 10px"></i><?php echo number_format($tax_amount, 2 ); ?></td>
													<td><i class="fas fa-rupee-sign" style="font-size: 10px"></i><?php echo number_format($rowInvoiceDetails['total_professional_fees'], 2 ); ?></td>
												</tr>
											<?php
												$totalProfewssionalFees = $totalProfewssionalFees+$rowInvoiceDetails['total_professional_fees'];
												$totalGovtFees = $totalGovtFees+$rowInvoiceDetails['govt_fees'];
												$totalOtherFees = $totalOtherFees+$rowInvoiceDetails['other_fees'];
												$paidAmount = 0;
												$dueAmount = 0;
												$paidAmount = $rowInvoiceDetails['paid_professional_fees']+$rowInvoiceDetails['paid_govt_fees']+$rowInvoiceDetails['paid_other_fees'];
												$dueAmount = $grand_total-$paidAmount;
											?>
											</tbody>
										</table>
									</div>
								</div>
							</div>
							<div id="invoice-total-details" class="invoice-total-table">
								<div class="row">
									<div class="col-5">
										<br><br>
										<img src="app-assets/images/logo/QR.jpg" alt="company logo" style="width: 150px;height: 130px;">
										<br><br>
										<p>Transfer the amounts to the business amount below with the QR code
									</div>
									<div class="col-7">
										<div class="table-responsive">
											<table class="table table-borderless">
												<tbody>
													<tr>
														<th>Professional Fees</th>
														<td> <i class="fas fa-rupee-sign" style="font-size: 10px"></i> <?php echo number_format($total_amount,2); ?></td>
													</tr>
													<tr>
														<th>GST rate</th>
														<td><?php echo $tax_percent; ?>%</td>
													</tr>
													<tr>
														<th>GST on Professional fees (<?php echo $tax_percent; ?>%)</th>
														<td> <i class="fas fa-rupee-sign" style="font-size: 10px"></i> <?php echo number_format($total_tax_amount,2); ?></td>
													</tr>
													<tr>
														<th>Governement Statutory fees and cost</th>
														<td><i class="fas fa-rupee-sign" style="font-size: 10px"></i> <?php echo number_format(($totalGovtFees+$totalOtherFees),2); ?></td>
													</tr>
													<tr>
														<th>Invoice Amount</th>
														<td> <i class="fas fa-rupee-sign" style="font-size: 10px"></i> <?php echo number_format($grand_total,2); ?></td>
													</tr>
													<tr>
														<th>Paid Amount</th>
														<td> <i class="fas fa-rupee-sign" style="font-size: 10px"></i> <?php echo number_format($paidAmount,2); ?></td>
													</tr>
													<tr>
														<th>Due Amount</th>
														<td> <i class="fas fa-rupee-sign" style="font-size: 10px"></i> <?php echo number_format($dueAmount,2); ?></td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
							<hr>
							<div class="row">
								<div class="col-12" style="text-align: center;">
									<p><h4>We Also Located in</h4></p>
								</div>
							</div>
							<div class="row">
								<div class="col-3" style="text-align: center;">
									<p class="tm_accent_color tm_mb0"> 
										<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 512 512" style="color: #1abc9c;">
											<circle cx="256" cy="192" r="32" />
											<path d="M256 32c-88.22 0-160 68.65-160 153 0 40.17 18.31 93.59 54.42 158.78 29 52.34 62.55 99.67 80 123.22a31.75 31.75 0 0051.22 0c17.42-23.55 51-70.88 80-123.22C397.69 278.61 416 225.19 416 185c0-84.35-71.78-153-160-153zm0 224a64 64 0 1164-64 64.07 64.07 0 01-64 64z" />
										</svg>
									</p> Bardhaman
								</div>
								<div class="col-3" style="text-align: center;">
									<p class="tm_accent_color tm_mb0"> 
										<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 512 512" fill="currentColor">
											<circle cx="256" cy="192" r="32" />
											<path d="M256 32c-88.22 0-160 68.65-160 153 0 40.17 18.31 93.59 54.42 158.78 29 52.34 62.55 99.67 80 123.22a31.75 31.75 0 0051.22 0c17.42-23.55 51-70.88 80-123.22C397.69 278.61 416 225.19 416 185c0-84.35-71.78-153-160-153zm0 224a64 64 0 1164-64 64.07 64.07 0 01-64 64z" />
										</svg>
									</p> Budbud
								</div>
								<div class="col-3" style="text-align: center;">
									<p class="tm_accent_color tm_mb0"> 
										<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 512 512" fill="currentColor">
											<circle cx="256" cy="192" r="32" />
											<path d="M256 32c-88.22 0-160 68.65-160 153 0 40.17 18.31 93.59 54.42 158.78 29 52.34 62.55 99.67 80 123.22a31.75 31.75 0 0051.22 0c17.42-23.55 51-70.88 80-123.22C397.69 278.61 416 225.19 416 185c0-84.35-71.78-153-160-153zm0 224a64 64 0 1164-64 64.07 64.07 0 01-64 64z" />
										</svg>
									</p> Katwa
								</div>
								<div class="col-3" style="text-align: center;">
									<p class="tm_accent_color tm_mb0"> 
										<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 512 512" fill="currentColor">
											<circle cx="256" cy="192" r="32" />
											<path d="M256 32c-88.22 0-160 68.65-160 153 0 40.17 18.31 93.59 54.42 158.78 29 52.34 62.55 99.67 80 123.22a31.75 31.75 0 0051.22 0c17.42-23.55 51-70.88 80-123.22C397.69 278.61 416 225.19 416 185c0-84.35-71.78-153-160-153zm0 224a64 64 0 1164-64 64.07 64.07 0 01-64 64z" />
										</svg>
									</p> Nabadwip
								</div>
							</div>
						</div>
					</section>
					<div id="editor"></div>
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
		<script>
			var doc = new jsPDF();
			var specialElementHandlers = {
				'#editor': function (element, renderer) {
					return true;
				}
			};
			$('#download-pdf').click(function () {
				doc.fromHTML($('#section-to-print').html(), 15, 15, {
					'width': 170,
						'elementHandlers': specialElementHandlers
				});
				doc.save('pending-for-payment.pdf');
			});
		</script>
	</body>
</html>
<?php
	}
?>