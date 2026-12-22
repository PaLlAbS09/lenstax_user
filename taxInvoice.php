<?php
ob_start();
session_start();
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
	echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
} else {
	include 'base/databaseConnection.php';
	if (in_array(32, $user_roles) || in_array(33, $user_roles) || in_array(34, $user_roles)) {
		$mainPageName = "Manage Organization";
		$subPageName = "Invoice Details";

		$invoiceId = $function->dataDecryption($_GET['value']);
		$selectInvoicePaymentDetails = mysqli_query($conn, "select * from invoice_payment_details where invoice_id='" . $invoiceId . "'");
		$invoicePaymentDetails = mysqli_fetch_array($selectInvoicePaymentDetails);
		$selectInvoiceDetails = mysqli_query($conn, "select * from invoice_details where invoice_id='" . $invoiceId . "'");
		$invoiceDetailsShort = mysqli_fetch_array($selectInvoiceDetails);
		$invoiceDate = $invoiceDetailsShort['invoice_date'];
		$organizationId = $invoiceDetailsShort['organization_id'];
		$customerId = $invoiceDetailsShort['customer_id'];

		$selectCustomerName = mysqli_query($conn, "select * from customer_master where customer_id='" . $customerId . "'");
		$rowCustomerName = mysqli_fetch_array($selectCustomerName);
		$full_name = $rowCustomerName["first_name"] . " " . $rowCustomerName["middle_name"] . " " . $rowCustomerName["last_name"];

		$selectDistrict = mysqli_query($conn, "select * from district_details where district_id='" . $rowCustomerName["city"] . "'");
		$rowDistrict = mysqli_fetch_array($selectDistrict);

		$selectState = mysqli_query($conn, "select * from state_master where state_id='" . $rowCustomerName["state"] . "'");
		$rowState = mysqli_fetch_array($selectState);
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
			<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
				integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
				crossorigin="anonymous" referrerpolicy="no-referrer" />
			<style>
				p {
					margin-top: 0;
					margin-bottom: 1rem;
					color: #000000;
				}
			</style>
		</head>

		<body class="vertical-layout vertical-menu-modern 2-columns navbar-floating footer-static" style="margin-top:-50px"
			data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
			<div class="app-content content" style="margin-left: 0;">
				<div class="content-wrapper">
					<?php //include 'base/breadcrumb.php'; ?>
					<div class="content-body">
						<!-- invoice functionality start -->
						<section class="invoice-print mb-1">
							<div class="row">

								<fieldset class="col-12 col-md-5 mb-1 mb-md-0">
									<div class="input-group">
										<input type="text" class="form-control" value="<?php echo $order_details["email"]; ?>"
											placeholder="Email" aria-describedby="button-addon2">
										<div class="input-group-append" id="button-addon2">
											<button class="btn btn-outline-primary" type="button">Send Invoice</button>
										</div>
									</div>
								</fieldset>
								<div class="col-12 col-md-7 d-flex flex-column flex-md-row justify-content-end">
									<button class="btn btn-primary btn-print mb-1 mb-md-0"> <i
											class="feather icon-file-text"></i> Print</button>
									<button class="btn btn-outline-primary ml-0 ml-md-1" id="download-pdf"> <i
											class="feather icon-download"></i> Download</button>
									<button class="btn btn-outline-success ml-0 ml-md-1" id="upload-pdf"> <i
											class="fa-brands fa-whatsapp"></i> Send to WhatsApp</button>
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
											<img src="uploads/mini-logo.png" alt="company logo" class="logo"
												style="width: 150px; height: 130px;">
										</div>
									</div>
									<div class="col-sm-6 col-12 text-right">
										<h1 class="invoice-title">Invoice</h1>
										<div class="invoice-details mt-2">
											<h6 class="fn-11">INVOICE NO.</h6>
											<p><?php echo $invoiceId ?></p>
											<h6 class="mt-2 fn-11">INVOICE DATE</h6>
											<p><?php echo $invoiceDate; ?></p>
										</div>
									</div>
								</div>
								<div id="invoice-customer-details" class="row pt-2">
									<div class="col-sm-6 col-12 text-left recipient">
										<h5 class="fn-11">Recipient</h5>
										<div class="recipient-info my-2">
											<p><?php echo $full_name; ?></p>
											<?php
											$selectOrganizationName = mysqli_query($conn, "select organization_name from organization_master where organization_id='" . $organizationId . "'");
											$rowOrganizationName = mysqli_fetch_array($selectOrganizationName);
											?>
											<p><?php echo $rowOrganizationName["organization_name"]; ?></p>
											<p><?php echo $rowCustomerName["address"] . " " . $rowCustomerName["sub_city"]; ?></p>
											<p><?php echo $rowDistrict["district_name"] . " " . $rowState["state_name"] . " " . $rowCustomerName["pin"]; ?>
											</p>
										</div>
										<div class="recipient-contact pb-2">
											<p>
												<i class="feather icon-mail"></i>
												<?php echo $rowCustomerName["email"]; ?>
											</p>
											<p>
												<i class="feather icon-phone"></i>
												<?php echo $rowCustomerName["mobile"]; ?>
												<input type="hidden" name="mobileNumber" id="mobileNumber"
													value="<?php echo $rowCustomerName["mobile"]; ?>">
												<input type="hidden" name="invoiceID" id="invoiceID"
													value="<?php echo $invoiceId ?>">
											</p>
										</div>
									</div>
									<div class="col-sm-6 col-12 text-right">
										<h5 class="fn-11 comp-info">Lenstax Solutions Private Limited</h5>
										<div class="company-info my-2">
											<p><b>Corporate Office</b></p>
											<p>20/1C Motilal Basak Lane,</p>
											<p>Kolkata,</p>
											<p>West Bengal 700054</p>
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
											<table class="table" style="color:#000000;">
												<thead>
													<tr>
														<th>#</th>
														<th>PARTICULARS</th>
														<th>FY</th>
														<th>RATE</th>
														<th>TAX</th>
														<th>AMOUNT</th>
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
													$perticulerDetails = "";
													$selectInvoiceDetails = mysqli_query($conn, "select * from invoice_details where invoice_id='" . $invoiceId . "'");
													while ($rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails)) {
														/*$selectStatement = mysqli_query($conn,"select * from organization_ledger_statement where transaction_id='".$rowInvoiceDetails['order_id']."' and transaction_type='".$rowInvoiceDetails['transaction_type']."'");
														$rowStatement = mysqli_fetch_array($selectStatement);*/
														$transactionType = $rowInvoiceDetails['transaction_type'];
														$transactionId = $rowInvoiceDetails['order_id'];
														$hashDetails = "";
														$perticulerDetails = "";

														$hashDetails = $transactionType . " Id : " . $transactionId . "<br>";
														if ($transactionType == "Service") {
															$selectSSL = mysqli_query($conn, "select * from service_subscribe_log where log_id='" . $transactionId . "'");
															$rowSSL = mysqli_fetch_array($selectSSL);
															$forPeriod = $rowSSL['for_period'];
															$perticulerDetails = $rowSSL['perticuler_details'];
															$selectServiceMaster = mysqli_query($conn, "select * from service_master where id='" . $rowSSL['service_id'] . "'");
															$rowServiceMaster = mysqli_fetch_array($selectServiceMaster);
															$hashDetails = $hashDetails . "Service Name : " . $rowServiceMaster['service_name'];
														} else if ($transactionType == "Order") {
															$selectOPD = mysqli_query($conn, "select * from order_product_details where id='" . $transactionId . "'");
															$rowOPD = mysqli_fetch_array($selectOPD);
															$selectProduct = mysqli_query($conn, "select * from product_master where product_id='" . $rowOPD['product_id'] . "'");
															$rowProduct = mysqli_fetch_array($selectProduct);
															$forPeriod = "NA";
															$perticulerDetails = $rowOPD['perticuler_details'];
															$hashDetails = $hashDetails . "Product Name : " . $rowProduct['product_name'];
														}

														$baseAmount = $rowInvoiceDetails['professional_fees'] * 100 / 118;
														$total_amount = $total_amount + $baseAmount;
														$tax_percent = 18;
														$tax_amount = $baseAmount * $tax_percent / 100;
														$total_tax_amount = $total_tax_amount + $tax_amount;
														$grand_total = $grand_total + $rowInvoiceDetails['professional_fees'] + $rowInvoiceDetails['govt_fees'] + $rowInvoiceDetails['other_fees'];
														?>
														<tr>
															<td><?php echo $hashDetails; ?></td>
															<td><?php echo $perticulerDetails; ?></td>
															<td><?php echo strtoupper($forPeriod); ?></td>
															<td><?php echo number_format($baseAmount, 2); ?></td>
															<td><?php echo number_format($tax_amount, 2); ?></td>
															<td><?php echo number_format($rowInvoiceDetails['professional_fees'], 2); ?>
															</td>
														</tr>
														<?php
														$totalProfewssionalFees = $totalProfewssionalFees + $rowInvoiceDetails['professional_fees'];
														$totalGovtFees = $totalGovtFees + $rowInvoiceDetails['govt_fees'];
														$totalOtherFees = $totalOtherFees + $rowInvoiceDetails['other_fees'];
													}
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
											<img src="app-assets/images/logo/QR.jpg" alt="company logo" class="qr"
												style="width: 150px;height: 130px;">
											<br><br>
											<p>Transfer the amounts to the business amount below with the QR code</p>
											<p>Or,<br> Transfer the amounts to the business amount below with the Account
												Details</p>
											<p> ICICI BANK<br>
												BURDWAN BRANCH<br>
												A/C NO. 026405003251<br>
												IFSC CODE-- ICIC0000264</p>
										</div>
										<div class="col-7">
											<div class="table-responsive">
												<table class="table table-borderless" style="color:#000000;">
													<tbody>
														<tr>
															<th>Professional Fees</th>
															<td> <?php echo number_format($total_amount, 2); ?></td>
														</tr>
														<tr>
															<th>GST rate</th>
															<td><?php echo $tax_percent; ?>%</td>
														</tr>
														<tr>
															<th>GST on Professional fees (<?php echo $tax_percent; ?>%)</th>
															<td> <?php echo number_format($total_tax_amount, 2); ?></td>
														</tr>
														<tr>
															<th>Governement Statutory fees and cost</th>
															<td> <?php echo number_format(($totalGovtFees + $totalOtherFees), 2); ?>
															</td>
														</tr>
														<tr>
															<th>Invoice Amount</th>
															<td> <?php echo number_format($grand_total, 2); ?></td>
														</tr>
														<?php
														if ($invoicePaymentDetails['forfeit_amount'] > 0) {
															?>
															<tr>
																<th>Forfeit Amount</th>
																<td> <?php echo number_format($invoicePaymentDetails['forfeit_amount'], 2); ?>
																</td>
															</tr>
															<tr>
																<th>Paid Amount</th>
																<td> <?php echo number_format(($grand_total - $invoicePaymentDetails['forfeit_amount']), 2); ?>
																</td>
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
								<hr>
								<div class="row">
									<div class="col-12" style="text-align: center;">
										<p>
										<h4 class="fn-11">We Also Located in</h4>
										</p>
									</div>
								</div>
								<div class="row company-office"
									style="justify-content:center; margin-right: -140px; margin-left: -140px;">
									<?php
									$selectBranch = mysqli_query($conn, "select * from branch_details where status='Active'");
									while ($row = mysqli_fetch_array($selectBranch)) {
										?>
										<div class="col-1" style="text-align: center;">
											<p class="tm_accent_color tm_mb0">
												<i class="fa-solid fa-globe"></i>
											</p>
											<span style="font-size:9px;"><?php echo $row['branch_name']; ?></span>
										</div>
										<?php
									}
									?>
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
				<p class="clearfix blue-grey lighten-2 mb-0"><span
						class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019<a
							class="text-bold-800 grey darken-2" href="https://lenstax.com/" target="_blank">Lenstax,</a>All
						rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafted & Made with<i
							class="feather icon-heart pink"></i></span>
					<button class="btn btn-primary btn-icon scroll-top" type="button"><i
							class="feather icon-arrow-up"></i></button>
				</p>
			</footer>
			<script src="app-assets/vendors/js/vendors.min.js"></script>
			<script src="app-assets/js/core/app-menu.js"></script>
			<script src="app-assets/js/core/app.js"></script>
			<script src="app-assets/js/scripts/components.js"></script>
			<script src="app-assets/js/scripts/pages/invoice.js"></script>
			<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
			<script>
				document.getElementById("download-pdf").addEventListener("click", () => {
					const invoice = document.getElementById("section-to-print");
					let invoiceId = "<?php echo $invoiceId; ?>"; // Fetch `invoiceId` from PHP

					// Set custom styles for padding and margin
					const styles = `
				.logo
				{
					width: 90px !important;
					height: 90px !important;
				}
				#invoice-template
				{
					font-size:10px;
				}
				#invoice-template .invoice-title
				{
					font-size:18px !important;
				}
				#invoice-template .fn-11
				{
					font-size:11px !important;;
				}
				table tr th
				{
					font-size: 9px !important;
				}
				.qr
				{
					width: 100px !important;
					height: 100px !important;
					border: none !important;
				}
				.recipient
				{
					margin-top: -40px !important;
				}
				#invoice-total-details
				{
					margin-top: -20px !important;
				}
				.comp-info
				{
					margin-top: -20px !important;
				}
				.company-office
				{
					margin-right: -40px !important; 
					margin-left: -40px !important;
				}
				body
				{
					background-color: #fff !important;
				}
				`;

					const styleElement = document.createElement("style");
					styleElement.innerHTML = styles;
					document.head.appendChild(styleElement);

					html2pdf()
						.set({
							margin: 0,
							filename: `${invoiceId}.pdf`,
							image: { type: 'jpeg', quality: 0.9 },
							html2canvas: { scale: 2 },
							jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
						})
						.from(invoice)
						.save()
						.then(() => {
							// Remove the dynamically added style element after PDF generation
							document.head.removeChild(styleElement);
						});
				});

				document.getElementById("upload-pdf").addEventListener("click", () => {
					const invoice = document.getElementById("section-to-print");
					let invoiceId = "<?php echo $invoiceId; ?>"; // Fetch `invoiceId` from PHP

					// Set custom styles for padding and margin
					const styles = `
				.logo
				{
					width: 90px !important;
					height: 90px !important;
				}
				#invoice-template
				{
					font-size:10px;
				}
				#invoice-template .invoice-title
				{
					font-size:18px !important;
				}
				#invoice-template .fn-11
				{
					font-size:11px !important;;
				}
				table tr th
				{
					font-size: 9px !important;
				}
				.qr
				{
					width: 100px !important;
					height: 100px !important;
					border: none !important;
				}
				.recipient
				{
					margin-top: -40px !important;
				}
				#invoice-total-details
				{
					margin-top: -20px !important;
				}
				.comp-info
				{
					margin-top: -20px !important;
				}
				.company-office
				{
					margin-right: -40px !important; 
					margin-left: -40px !important;
				}
				body
				{
					background-color: #fff !important;
				}
				.header, .footer 
				{
					// display: none;
					// position: fixed;
					// width: 100%;
					// left: 0;
					// background-color: #fff;
					// z-index: 1;
					// padding: 10px;
					// box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.2);
				}
				`;


					// Apply the styles to the invoice container before generating the PDF
					const styleElement = document.createElement("style");
					styleElement.innerHTML = styles;
					document.head.appendChild(styleElement);

					// Replace special characters in invoiceId with safe ones
					// invoiceId = invoiceId.replace(/\//g, "_").replace(/-/g, "_");

					// Use html2pdf to generate the PDF
					html2pdf()
						.set({
							margin: 0,
							filename: `${invoiceId}.pdf`, // Use sanitized invoiceId for the file name
							image: { type: 'jpeg', quality: 0.9 },
							html2canvas: { scale: 2 },
							jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
						})
						.from(invoice)
						.outputPdf('blob') // Generate PDF as a Blob
						.then((pdfBlob) => {
							// Create a FormData object to send the PDF to the server
							const formData = new FormData();
							formData.append('invoice', pdfBlob, `${invoiceId}.pdf`); // Attach the invoice with the sanitized name

							// Send the PDF to the server using fetch
							fetch('uploadInvoice',
								{
									method: 'POST',
									body: formData
								})
								.then(response => response.json())
								.then(data => {
									if (data.success) {
										// alert('Invoice uploaded successfully!');
										sendWhatsAppMessage();
									}
									else if (data.message === 'Invoice already uploaded.') {
										// alert('This invoice is already uploaded to the server.');
										sendWhatsAppMessage();
									}
									else {
										alert(`Failed to upload the invoice: ${data.message}`);
									}
								})
								.catch(error => {
									console.error('Error uploading the invoice:', error);
									alert('An error occurred while uploading the invoice.');
								});
						});
				});
			</script>
			<script>
				function sendWhatsAppMessage() {
					mobileNumber = document.getElementById("mobileNumber").value;
					invoiceID = document.getElementById("invoiceID").value;

					var phoneNumber = mobileNumber // Example phone number
					var link = '<?php echo "https://system.lenstax.com/invoice/" . $invoiceId . ".pdf"; ?>'; // Example car ID
					var message = encodeURIComponent(`Hello!! This is from Lenstax Solutions Pvt. Ltd. You Can download your invoice from this Link-${link}`);
					var whatsappUrl = `https://wa.me/91${phoneNumber}?text=${message}`;

					window.open(whatsappUrl, '_blank');
				}
			</script>
		</body>

		</html>
		<?php
	} else {
		echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
	}
}
?>