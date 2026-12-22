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
	
		$rowVal = $_GET['rowVal'];
		$organization = $_GET['organization'];
		$customer = $_GET['customer'];
			
		$selectCustomerName = mysqli_query($conn,"select * from customer_master where customer_id='".$customer."'");
		$rowCustomerName = mysqli_fetch_array($selectCustomerName);
		$full_name = $rowCustomerName["first_name"]." ".$rowCustomerName["middle_name"]." ".$rowCustomerName["last_name"];

		$selectOrganizationBal = mysqli_query($conn,"select * from organization_master where organization_id='".$organization."'");
		$rowOrganizationBal = mysqli_fetch_array($selectOrganizationBal);

		$selectUserDetails = mysqli_query($conn,"select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
		$rowUserDetails = mysqli_fetch_array($selectUserDetails); 
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Due Bill | Lenstax</title>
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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
		<style>
			p {
				margin-top: 0;
				margin-bottom: 1rem;
				color: #000000;
			}
			.table th, .table td {
				font-size:12px;
			}
			/* Styles to compact the PDF content to fit page */
			.pdf-compact p, .pdf-compact .table td, .pdf-compact .table th {
				line-height: 1.2 !important;
				margin-bottom: 2px !important;
				padding-top: 2px !important;
				padding-bottom: 2px !important;
			}
		</style>
	</head>  
	<body class="vertical-layout vertical-menu-modern 2-columns navbar-floating footer-static" style="margin-top:-50px" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
		<div class="app-content content" style="margin-left: 0;">
			<div class="content-wrapper">
				<div class="content-header row">
					<div class="content-header-left col-md-9 col-12 mb-2">
						<div class="row breadcrumbs-top">
							<div class="col-12">
								<h2 class="content-header-title float-left mb-0">Invoice</h2>
								<div class="breadcrumb-wrapper col-12">
									<ol class="breadcrumb">
										<li class="breadcrumb-item"><a href="index">Home</a>
										</li>
										<li class="breadcrumb-item"><a href="orders-list-view">Orders List</a>
										</li>
										<li class="breadcrumb-item active">Invoice
										</li>
									</ol>
								</div>
							</div>
						</div>
					</div>
					<div class="content-header-right text-md-right col-md-3 col-12 d-md-block d-none">
						<div class="form-group breadcrum-right">
							<div class="dropdown">
								<button class="btn-icon btn btn-primary btn-round btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="feather icon-settings"></i></button>
								<div class="dropdown-menu dropdown-menu-right"><a class="dropdown-item" href="#">Chat</a><a class="dropdown-item" href="#">Email</a><a class="dropdown-item" href="#">Calendar</a></div>
							</div>
						</div>
					</div>
				</div>
				<div class="content-body">
					<section class="invoice-print mb-1">
						<div class="row">
							<fieldset class="col-12 col-md-5 mb-1 mb-md-0">
								<div class="input-group">
									<input type="text" class="form-control" value="<?php echo $order_details["email"]; ?>" placeholder="Email" aria-describedby="button-addon2">
									<div class="input-group-append" id="button-addon2">
										<button class="btn btn-outline-primary" type="button">Send Invoice</button>
									</div>
								</div>
							</fieldset>
							<div class="col-12 col-md-7 d-flex flex-column flex-md-row justify-content-end">
								<button class="btn btn-primary btn-print mb-1 mb-md-0"> <i class="feather icon-file-text"></i> Print</button>
								<button class="btn btn-outline-primary ml-0 ml-md-1" id="download-pdf">
									<span class="btn-text"><i class="feather icon-download"></i> Download</span>
									<span class="btn-spinner" style="display: none;"><i class="fa fa-spinner fa-spin"></i> Processing...</span>
								</button>
								<button class="btn btn-success ml-0 ml-md-1" id="share-whatsapp">
									<span class="btn-text"><i class="fa-brands fa-whatsapp"></i> WhatsApp</span>
									<span class="btn-spinner" style="display: none;"><i class="fa fa-spinner fa-spin"></i> Preparing...</span>
								</button>
							</div>
						</div>
					</section>
					<section class="card invoice-page" id="section-to-print">
						<div id="invoice-template" class="card-body">
							<div id="invoice-company-details" class="row">
								<div class="col-sm-6 col-12 text-left pt-1">
									<div class="media pt-1">
										<img src="uploads/mini-logo.png" alt="company logo" style="width: 150px;height: 130px;">
									</div>
								</div>
								<div class="col-sm-6 col-12 text-right">
									<h1>Pending For Payment</h1>
									<div class="invoice-details mt-2">
										<h6 class="mt-2">Date</h6>
										<p><?php echo date("Y-m-d"); ?></p>
									</div>
								</div>
							</div> 
							<div id="invoice-customer-details" class="row pt-2">
								<div class="col-sm-6 col-12 text-left">
									<h5>Recipient</h5>
									<div class="recipient-info my-2">
										<p><?php echo $full_name; ?></p>
										<?php
											$selectOrganizationName = mysqli_query($conn,"select organization_name from organization_master where organization_id='".$organization."'");
											$rowOrganizationName = mysqli_fetch_array($selectOrganizationName);
										?>
										<p><?php echo $rowOrganizationName["organization_name"];?></p>
										<p><?php echo $rowCustomerName["address"]." ".$rowCustomerName["sub_city"]; ?></p>
										<p><?php echo $rowDistrict["district_name"]." ".$rowState["state_name"]." ".$rowCustomerName["pin"]; ?></p>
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
										<p>20/1C Motilal Basak Lane,</p>
										<p>Kolkata,</p>
										<p>West Bengal 700054</p>
									</div>
									<div class="company-contact">
										<p>
											<i class="feather icon-mail"></i>
											<?php echo $rowUserDetails['email'];?>
										</p>
										<p>
											<i class="feather icon-phone"></i>
											+91 <?php echo $rowUserDetails['mobile'];?> 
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
												<?php
													if($_GET['selectBillType']=="1")
													{
												?>
													<th>RATE</th>
													<th>TAX</th>
												<?php
													}
												?>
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
												$i = 0;
												$rowValDetails = explode("~",$rowVal);
												
												while(isset($rowValDetails[$i]))
												{
													$selectInvoiceDetails = mysqli_query($conn,"select * from payment_details where id='".$rowValDetails[$i]."'");
													while($rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails))
													{
														$transactionType = $rowInvoiceDetails['transaction_type'];
														$transactionId = $rowInvoiceDetails['transaction_id'];
														$selectStatement = mysqli_query($conn,"select * from organization_ledger_statement where transaction_type='".$transactionType."' and transaction_id='".$transactionId."'");
														$rowStatement = mysqli_fetch_array($selectStatement);
														$hashDetails = "";
														$perticulerDetails = "";
														
														$hashDetails = $transactionType." Id : ".$transactionId."<br>";
														if($transactionType=="Service") 
														{
															$selectSSL = mysqli_query($conn,"select * from service_subscribe_log where log_id='".$transactionId."'");
															$rowSSL = mysqli_fetch_array($selectSSL);
															$forPeriod = $rowSSL['for_period'];
															$perticulerDetails = $rowSSL['perticuler_details'];
															$selectServiceMaster = mysqli_query($conn,"select * from service_master where id='".$rowSSL['service_id']."'");
															$rowServiceMaster = mysqli_fetch_array($selectServiceMaster);
															$hashDetails = $hashDetails."Service Name : ".$rowServiceMaster['service_name'];
														}
														else if($transactionType=="Order")
														{
															$selectOPD = mysqli_query($conn,"select * from order_product_details where id='".$transactionId."'");
															$rowOPD = mysqli_fetch_array($selectOPD);
															$selectProduct = mysqli_query($conn,"select * from product_master where product_id='".$rowOPD['product_id']."'");
															$rowProduct = mysqli_fetch_array($selectProduct);
															$forPeriod = "NA";
															$perticulerDetails = $rowOPD['perticuler_details']; 
															$hashDetails = $hashDetails."Product Name : ".$rowProduct['product_name'];
														}
														
														$baseAmount = ($rowInvoiceDetails['total_professional_fees']-$rowInvoiceDetails['paid_professional_fees'])*100/118;
														$total_amount = $total_amount+$baseAmount;
														$tax_percent = 18;
														$tax_amount = $baseAmount * $tax_percent / 100;
														$total_tax_amount = $total_tax_amount+$tax_amount; 
														$grand_total = $grand_total+(($rowInvoiceDetails['total_professional_fees']+$rowInvoiceDetails['govt_fees']+$rowInvoiceDetails['other_fees'])-($rowInvoiceDetails['paid_professional_fees']+$rowInvoiceDetails['paid_govt_fees']+$rowInvoiceDetails['paid_other_fees']));
											?>
												<tr> 
													<td><?php echo $hashDetails;?></td>
													<td><?php echo $perticulerDetails;?></td>
													<td><?php echo $forPeriod;?></td>
												<?php
													if($_GET['selectBillType']=="1")
													{
												?>
													<td><?php echo number_format($baseAmount, 2 ); ?></td>
													<td><?php echo number_format($tax_amount, 2 ); ?></td>
												<?php
													}
												?>
													<td><?php echo number_format(($rowInvoiceDetails['total_professional_fees']-$rowInvoiceDetails['paid_professional_fees']),2); ?></td>
												</tr>
											<?php
														$totalProfewssionalFees = $totalProfewssionalFees+($rowInvoiceDetails['total_professional_fees']-$rowInvoiceDetails['paid_professional_fees']);
														$totalGovtFees = $totalGovtFees+($rowInvoiceDetails['govt_fees']-$rowInvoiceDetails['paid_govt_fees']);
														$totalOtherFees = $totalOtherFees+($rowInvoiceDetails['other_fees']-$rowInvoiceDetails['paid_other_fees']);
													}
													$i++; 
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
										<img src="app-assets/images/logo/QR.jpg" alt="company logo" style="width: 150px;height: 130px;">
										<br><br>
										<p>Transfer the amounts to the business amount below with the QR code
										<p>Or,<br> Transfer the amounts to the business amount below with the Account Details</p>
										<p>	ICICI BANK<br>
											BURDWAN BRANCH<br>
											A/C NO. 026405003251<br>
											IFSC CODE-- ICIC0000264</p>
									</div>
									<div class="col-7">
										<div class="table-responsive">
											<table class="table table-borderless" style="color:#000000;">
												<tbody>
													<tr>
														<th>Opening Balance</th>
														<td>  <?php echo number_format(($rowOrganizationBal['opening_balance']-$rowOrganizationBal['deducted_amount']),2); ?></td>
													</tr>
												<?php
													if($_GET['selectBillType']=="1")
													{
												?>
													<tr>
														<th>Professional Fees</th>
														<td>  <?php echo number_format($total_amount,2); ?></td> 
													</tr>
													<tr>
														<th>GST rate</th>
														<td><?php echo $tax_percent; ?>%</td>
													</tr>
													<tr>
														<th>GST on Professional fees (<?php echo $tax_percent; ?>%)</th>
														<td>  <?php echo number_format($total_tax_amount,2); ?></td>
													</tr>
												<?php
													}
													else 
													{
														$professionalFeesTemp = 0;
														$professionalFeesTemp = $total_amount+$total_tax_amount;
												?>
													<tr>
														<th>Professional Fees</th>
														<td>  <?php echo number_format($professionalFeesTemp,2); ?></td>
													</tr>
												<?php
													}
													$grand_total = $grand_total+($rowOrganizationBal['opening_balance']-$rowOrganizationBal['deducted_amount']);
												?>
													<tr>
														<th>Governement Statutory fees and cost</th>
														<td> <?php echo number_format(($totalGovtFees+$totalOtherFees),2); ?></td>
													</tr>
													<tr>
														<th>Invoice Amount</th>
														<td>  <?php echo number_format($grand_total,2); ?></td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
							<!-- <div id="invoice-footer" class="text-right pt-3">
								<img src="app-assets/images/logo/QR.jpg" alt="company logo" style="width: 150px;height: 130px;">
								<br><br>
								<p>Transfer the amounts to the business amount below with the QR code
							</div> -->
							<hr>
							<div class="row">
								<div class="col-12" style="text-align: center;">
									<p><h4>We Also Located in</h4></p>
								</div>
							</div>
							<div class="row" style="justify-content:center; margin-right: -140px; margin-left: -140px;">
								<?php
									$selectBranch = mysqli_query($conn,"select * from branch_details where status='Active'");
									while($row = mysqli_fetch_array($selectBranch))
									{
								?>
								<div class="col-1" style="text-align: center;">
									<p class="tm_accent_color tm_mb0"> 
										<i class="fa-solid fa-globe"></i>										
									</p> 
									<span style="font-size:9px;"><?php echo $row['branch_name'];?></span>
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
			<p class="clearfix blue-grey lighten-2 mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019<a class="text-bold-800 grey darken-2" href="https://lenstax.com/" target="_blank">Lenstax,</a>All rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafted & Made with<i class="feather icon-heart pink"></i></span>
				<button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button>
			</p>
		</footer>
		<script src="app-assets/vendors/js/vendors.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
		<script src="app-assets/js/scripts/pages/invoice.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
		<script>
			// Helper function to show/hide loading state on buttons
			function toggleButtonLoading(buttonSelector, isLoading) {
				const button = $(buttonSelector);
				if (isLoading) {
					button.prop('disabled', true);
					button.find('.btn-text').hide();
					button.find('.btn-spinner').show();
				} else {
					button.prop('disabled', false);
					button.find('.btn-text').show();
					button.find('.btn-spinner').hide();
				}
			}

			// Helper function to generate a dynamic and clean filename
			function createFileName() {
				var customerName = "<?php echo addslashes($full_name); ?>";
				var date = new Date();
				var dateStr = date.getFullYear() + '-' + ('0' + (date.getMonth() + 1)).slice(-2) + '-' + ('0' + date.getDate()).slice(-2);
				// Sanitize customer name to be used in a filename
				var cleanName = customerName.replace(/[^a-z0-9]/gi, '_').replace(/_+/g, '_');
				return 'invoice_' + cleanName + '_' + dateStr + '.pdf';
			}

			// Helper to generate PDF with compact styling
			function generatePdfWorker(filename, actionCallback) {
				const element = document.getElementById('section-to-print');
				var clone = element.cloneNode(true);
				clone.classList.add('pdf-compact');

				// Off-screen container to render the clone
				var container = document.createElement('div');
				container.style.position = 'absolute';
				container.style.left = '-9999px';
				container.style.width = element.offsetWidth + 'px';
				container.appendChild(clone);
				document.body.appendChild(container);

				var opt = {
					margin:       [5, 10, 5, 10],
					filename:     filename,
					image:        { type: 'jpeg', quality: 0.98 },
					html2canvas:  { scale: 2, useCORS: true },
					jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
				};

				// Run html2pdf and execute callback, then cleanup
				const worker = html2pdf().set(opt).from(clone);
				const promise = actionCallback(worker);

				// Return a new promise that wraps the original, adding cleanup logic
				return new Promise((resolve, reject) => {
					promise.then(result => {
						document.body.removeChild(container);
						resolve(result);
					}).catch(error => {
						document.body.removeChild(container);
						reject(error);
					});
				});
			}

			$('#download-pdf').click(function () {
				toggleButtonLoading('#download-pdf', true);
				var fileName = createFileName();
				
				generatePdfWorker(fileName, worker => worker.save())
					.catch(err => {
						console.error("PDF download failed:", err);
						alert("Sorry, the PDF could not be generated.");
					})
					.then(() => {
						// This acts like 'finally' to always run
						toggleButtonLoading('#download-pdf', false);
					});
			});

			$('#share-whatsapp').click(function () {
				toggleButtonLoading('#share-whatsapp', true);
				var mobile = "<?php echo $rowCustomerName['mobile']; ?>";
				mobile = mobile.replace(/[^0-9]/g, '');
				if (mobile.length === 10) mobile = '91' + mobile;
				var fileName = createFileName();

				generatePdfWorker(fileName, worker => worker.output('blob'))
					.then(blob => {
						var file = new File([blob], fileName, { type: "application/pdf" });

						// Use Web Share API if available (Mobile)
						if (navigator.share && navigator.canShare && navigator.canShare({ files: [file] })) {
							return navigator.share({
								files: [file],
								title: 'Pending Invoice',
								text: 'Please find the attached invoice.'
							});
						} else {
							// Desktop Fallback: Download and prompt to attach
							var url = window.URL.createObjectURL(blob);
							var a = document.createElement('a');
							a.href = url;
							a.download = fileName;
							a.click(); // This triggers the download
							window.URL.revokeObjectURL(url);

							alert("On Desktop, please attach the downloaded PDF to the WhatsApp chat manually.");
							var text = "Please find the attached invoice.";
							window.open("https://wa.me/" + mobile + "?text=" + encodeURIComponent(text), '_blank');
						}
					})
					.catch(err => {
						// Catch errors from PDF generation or sharing
						console.error("PDF sharing failed:", err);
					})
					.then(() => {
						// This acts like 'finally' to always run
						toggleButtonLoading('#share-whatsapp', false);
					});
			});
		</script>
	</body>
</html>
<?php
		mysqli_close($conn);
	}
	ob_end_flush();
?>