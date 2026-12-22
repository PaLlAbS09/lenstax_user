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
		<style>
			p {
				margin-top: 0;
				margin-bottom: 1rem;
				color: #000000;
			}
			.table th, .table td {
				font-size:12px;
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
								<button class="btn btn-outline-primary ml-0 ml-md-1" id="download-pdf"> <i class="feather icon-download"></i> Download</button>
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
										<p><?php echo $rowOrganizationBal['organization_name']." (".$rowOrganizationBal['organization_id'].")"; ?></p>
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
													<td><i class="fas fa-rupee-sign" style="font-size: 10px"></i><?php echo number_format($baseAmount, 2 ); ?></td>
													<td><i class="fas fa-rupee-sign" style="font-size: 10px"></i><?php echo number_format($tax_amount, 2 ); ?></td>
												<?php
													}
												?>
													<td><i class="fas fa-rupee-sign" style="font-size: 10px"></i><?php echo number_format(($rowInvoiceDetails['total_professional_fees']-$rowInvoiceDetails['paid_professional_fees']),2); ?></td>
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
									<div class="col-7 offset-5">
										<div class="table-responsive">
											<table class="table table-borderless" style="color:#000000;">
												<tbody>
													<tr>
														<th>Opening Balance</th>
														<td> <i class="fas fa-rupee-sign" style="font-size: 10px"></i> <?php echo number_format(($rowOrganizationBal['opening_balance']-$rowOrganizationBal['deducted_amount']),2); ?></td>
													</tr>
												<?php
													if($_GET['selectBillType']=="1")
													{
												?>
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
												<?php
													}
													else 
													{
														$professionalFeesTemp = 0;
														$professionalFeesTemp = $total_amount+$total_tax_amount;
												?>
													<tr>
														<th>Professional Fees</th>
														<td> <i class="fas fa-rupee-sign" style="font-size: 10px"></i> <?php echo number_format($professionalFeesTemp,2); ?></td>
													</tr>
												<?php
													}
													$grand_total = $grand_total+($rowOrganizationBal['opening_balance']-$rowOrganizationBal['deducted_amount']);
												?>
													<tr>
														<th>Governement Statutory fees and cost</th>
														<td><i class="fas fa-rupee-sign" style="font-size: 10px"></i> <?php echo number_format(($totalGovtFees+$totalOtherFees),2); ?></td>
													</tr>
													<tr>
														<th>Invoice Amount</th>
														<td> <i class="fas fa-rupee-sign" style="font-size: 10px"></i> <?php echo number_format($grand_total,2); ?></td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
							<div id="invoice-footer">
								<div class="row">
									<div class="text-left pt-3 col-md-4"> 
										<p><b>ICICI BANK<br>
										BURDWAN BRANCH<br> 
										A/C NO. 026405003251<br>
										IFSC CODE-- ICIC0000264</b></p>
									</div>
									<div class="text-right pt-3 col-md-8">
										<p>*This is not payment invoice. This is system generated summery of Pending Ledger. Payment invoice will be issued after confirmation of payment done.</p>
									</div>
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