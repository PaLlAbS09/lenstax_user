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
    	if(in_array(45, $user_roles))
		{
			$mainPageName = "Quotation Management";
			$subPageName = "Service Quotation";
	
			$quotationId = $function->dataDecryption($_GET['value']);
			$selectQuotation = mysqli_query($conn,"select * from quotation_master where quotation_id='".$quotationId."'");
			if(mysqli_num_rows($selectQuotation)>0)
			{
				$rowQuotation = mysqli_fetch_array($selectQuotation);
				$quotationType = $rowQuotation['quotation_type'];
				$customerName = $rowQuotation['customer_name'];
				$customerContact = $rowQuotation['customer_contact'];
				$customerEmail = $rowQuotation['customer_email_id'];
				$organizationName = $rowQuotation['organization_name'];
				$createOn = $rowQuotation['create_on'];
				
				$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
				$rowUser = mysqli_fetch_array($selectUser);
?>
<!DOCTYPE html> 
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Order Quotation | Lenstax</title>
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
		<link rel="stylesheet" type="text/css" href="app-assets/css/pages/app-invoice.min.css">
		<link rel="stylesheet" type="text/css" href="assets/css/style.css">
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
					<section class="invoice-view-wrapper">
						<div class="row">
							<div class="col-xl-10 col-md-10 col-12">
								<div class="card invoice-print-area">
									<div class="card-body pb-0 mx-25">
										<div class="row">
											<div class="col-lg-4 col-md-12"> <span class="invoice-number mr-50">Quotation#</span> <span><?php echo $quotationId;?></span> </div>
											<div class="col-lg-8 col-md-12">
												<div class="d-flex align-items-center justify-content-lg-end flex-wrap">
													<div> <small class="text-muted">Quotation Date:</small> <span><?php echo $createOn;?></span> </div>
												</div>
											</div>
										</div>
										<div class="row my-2 my-sm-3">
											<div class="col-sm-6 col-12 text-center text-sm-left order-2 order-sm-1">
												<h4 class="text-primary">Quotation</h4> <span><?php echo $quotationType;?></span> </div>
											<div class="col-sm-6 col-12 text-center text-sm-right order-1 order-sm-2 d-sm-flex justify-content-end mb-1 mb-sm-0"> <img src="app-assets/images/logo/vuexy-logo.png" alt="logo" height="56" width="164"> </div>
										</div>
										<hr>
										<div class="row invoice-info">
											<div class="col-sm-6 col-12 mt-1">
												<h6 class="invoice-from">Bill To</h6>
												<div class="mb-1"> <span><?php echo $customerName;?></span> </div>
												<div class="mb-1"> <span><?php echo $organizationName; ?></span> </div>
												<div class="mb-1"> <span><?php echo $customerEmail; ?></span> </div>
												<div class="mb-1"> <span><?php echo $customerContact; ?></span> </div>
											</div>
											<div class="col-sm-6 col-12 mt-1" style="text-align:right;">
												<h6 class="invoice-to">Bill To</h6>
												<div class="mb-1"> <span>Lenstax Solutions Private Limited</span> </div>
												<div class="mb-1"> <span>Queen Mension 12 Park Street, Gate no-2,1st Floor,Kolkata, West Bengal 700071</span> </div>
												<div class="mb-1"> <span>accounts@lenstax.com</span> </div>
												<div class="mb-1"> <span>+91 70019 04793</span> </div>
											</div>
										</div>
										<hr>
									</div> 
									<div class="invoice-product-details table-responsive">
										<table class="table table-borderless mb-0">
											<thead>
												<tr class="border-0">
													<th scope="col">Description</th>
													<th scope="col">Service Cycle</th>
													<th scope="col">Rate</th>
													<th scope="col" class="text-right">Price</th>
												</tr>
											</thead>
											<tbody>
											<?php
												$totalProfessionalFees = 0;
												$totalGovernmentFees = 0;
												$totalOthersFees = 0;
												$grandTotal = 0;
												
												$selectDetails = mysqli_query($conn,"select * from quotation_service_product_details where quotation_id='".$quotationId."'");
												while($rowDetails = mysqli_fetch_array($selectDetails))
												{
													$selectServiceName = mysqli_query($conn,"select * from service_master where id='".$rowDetails["service_id"]."'");
													$rowServiceName = mysqli_fetch_array($selectServiceName);
													$serviceName = $rowServiceName["service_name"];

													$rate = 0;
													if($rowDetails["service_type"]=="Monthly")
													{
														$rate = round($rowDetails["professional_fees"]/12,2);
													}
													else if($rowDetails["service_type"]=="Quarterly")
													{
														$rate = round($rowDetails["professional_fees"]/4,2);
													}
													else if($rowDetails["service_type"]=="Yearly")
													{
														$rate = round($rowDetails["professional_fees"]/1,2);
													}
											?>
												<tr>
													<td><?php echo $serviceName;?></td>
													<td><?php echo $rowDetails["service_type"];?></td>
													<td><?php echo $rate;?></td>
													<td class="text-primary text-right font-weight-bold">&#x20B9;<?php echo number_format(($rowDetails["professional_fees"]+$rowDetails["government_fees"]+$rowDetails["others_fees"]),2);?></td>
												</tr>
											<?php
													$totalProfessionalFees = $totalProfessionalFees+$rowDetails["professional_fees"];
													$totalGovernmentFees = $totalGovernmentFees+$rowDetails["government_fees"];
													$totalOthersFees = $totalOthersFees+$rowDetails["others_fees"];
												}
												$grandTotal = $totalProfessionalFees+$totalGovernmentFees+$totalOthersFees;
											?>
											</tbody>
										</table>
									</div>
									<div class="card-body pt-0 mx-25">
										<hr>
										<div class="row">
											<div class="col-4 col-sm-4 col-12 mt-75">
												<p>Thanks for your business.</p>
											</div>
											<div class="col-6 col-sm-6 col-12 d-flex justify-content-end mt-75">
												<div class="invoice-subtotal">
													<div class="invoice-calc d-flex justify-content-between"> <span class="invoice-title">Professional Fees</span>  </div>
													<div class="invoice-calc d-flex justify-content-between"> <span class="invoice-title">Government Fees</span>  </div>
													<div class="invoice-calc d-flex justify-content-between"> <span class="invoice-title">Others Fees</span>  </div>
													<hr>
													<!--<div class="invoice-calc d-flex justify-content-between"> <span class="invoice-title">Tax Amount</span>  </div>-->
													<div class="invoice-calc d-flex justify-content-between"> <span class="invoice-title">Invoice Total</span>  </div>
												</div>
											</div>
											<div class="col-2 col-sm-2 col-12 d-flex justify-content-end mt-75">
												<div class="invoice-subtotal">
													<div class="invoice-calc d-flex justify-content-between"> <span class="invoice-value">&#x20B9;<?php echo number_format($totalProfessionalFees,2);?></span> </div>
													<div class="invoice-calc d-flex justify-content-between"> <span class="invoice-value">&#x20B9;<?php echo number_format($totalGovernmentFees,2);?></span> </div>
													<div class="invoice-calc d-flex justify-content-between"> <span class="invoice-value">&#x20B9;<?php echo number_format($totalOthersFees,2);?></span> </div>
													<hr>
													<div class="invoice-calc d-flex justify-content-between">  <span class="invoice-value">&#x20B9;<?php echo number_format($grandTotal,2);?></span> </div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xl-2 col-md-2 col-12">
								<div class="card invoice-action-wrapper shadow-none border">
									<div class="card-body">
										<div class="invoice-action-btn">
											<button class="btn btn-primary btn-block invoice-print"> <span>Print</span> </button>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
				</div>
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
    <script src="app-assets/js/scripts/pages/app-invoice.min.js"></script>
</body>
</html> 
<?php
			}
			else
			{
				echo "<script>alert('Wrong Quotation ID.');location.href='createNewOrderQuotation'</script>";
			}
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		}
	}
?>