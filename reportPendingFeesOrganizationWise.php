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
    			
		$mainPageName = "Report Details";
		$subPageName = "Pending Fees Report";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Pending Fees Report | Lenstax</title>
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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css" />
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
					<section id="headers">
						<div class="row" id="table-contexual">
							<div class="col-12">
								<div class="card"> 
									<div class="card-header">
									<?php 
										$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$function->dataDecryption($_GET['value'])."'");
										$rowOrganization = mysqli_fetch_array($selectOrganization);
									?>
										<h4 class="card-title">Pending Fees Report - <?php echo $rowOrganization['organization_name'];?></h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table table-bordered mb-0">
													<thead>
	                                                    <tr class="table-info">
	                                                        <th>Id</th>
	                                                        <th>Order/Service Name</th>
	                                                        <th>Period</th>
	                                                        <th>Professional Fees</th>
	                                                        <th>Government Fees</th>
	                                                        <th>Others Fees</th>
	                                                    </tr>
	                                                </thead>
													<tbody>
													<?php 
														$totalProfessionalFees = "0.00";
														$paidProfessionalFees = "0.00";
														$totalGovernmentFees = "0.00";
														$paidGovernmentFees = "0.00";
														$totalOthersFees = "0.00";
														$paidOthersFees = "0.00";
														$totalFees = "0.00";
														$paidFees = "0.00";

														$selectPaymentDetails = mysqli_query($conn,"select * from payment_details where organization_id='".$function->dataDecryption($_GET['value'])."'");
														if(mysqli_num_rows($selectPaymentDetails)>0)
														{
															while($rowPaymentDetails = mysqli_fetch_array($selectPaymentDetails))
															{
																$totalProfessionalFees = $totalProfessionalFees+$rowPaymentDetails['total_professional_fees'];
																$paidProfessionalFees = $paidProfessionalFees+$rowPaymentDetails['paid_professional_fees'];
																$totalGovernmentFees = $totalGovernmentFees+$rowPaymentDetails['govt_fees'];
																$paidGovernmentFees = $paidGovernmentFees+$rowPaymentDetails['paid_govt_fees'];
																$totalOthersFees = $totalOthersFees+$rowPaymentDetails['other_fees'];
																$paidOthersFees = $paidOthersFees+$rowPaymentDetails['paid_other_fees'];

																$totalFees = $rowPaymentDetails['total_professional_fees']+$rowPaymentDetails['govt_fees']+$rowPaymentDetails['other_fees'];
																$paidFees = $rowPaymentDetails['paid_professional_fees']+$rowPaymentDetails['paid_govt_fees']+$rowPaymentDetails['paid_other_fees'];

																$orderServiceName = "";
																$orderServicePeriod = "";
																if($rowPaymentDetails['transaction_type']=="Service")
																{
																	$selectServiceDetails = mysqli_query($conn,"select service_master.service_name,service_subscribe_log.for_period from `service_subscribe_log` join service_master on service_master.id=service_subscribe_log.service_id where service_subscribe_log.log_id='".$rowPaymentDetails['transaction_id']."'");
																	$rowServiceDetails = mysqli_fetch_array($selectServiceDetails);
																	$orderServiceName = $rowServiceDetails['service_name'];
																	$orderServicePeriod = $rowServiceDetails['for_period'];
																}
																else
																{
																	$selectOrderDetails = mysqli_query($conn,"select product_master.product_name from order_product_details join product_master on product_master.product_id=order_product_details.product_id where order_product_details.id='".$rowPaymentDetails['transaction_id']."'");
																	$rowOrderDetails = mysqli_fetch_array($selectOrderDetails);
																	$orderServiceName = $rowOrderDetails['product_name'];
																}

																if($totalFees!=$paidFees)
																{ 
													?>
														<tr class="table-warning">
	                                                        <th><?php echo $rowPaymentDetails['transaction_id'];?></th>
	                                                        <th><?php echo $orderServiceName;?></th> 
	                                                        <th><?php echo $orderServicePeriod;?></th> 
	                                                        <th><?php echo $rowPaymentDetails['total_professional_fees']-$rowPaymentDetails['paid_professional_fees'];?></th>
	                                                        <th><?php echo $rowPaymentDetails['govt_fees']-$rowPaymentDetails['paid_govt_fees'];?></th>
	                                                        <th><?php echo $rowPaymentDetails['other_fees']-$rowPaymentDetails['paid_other_fees'];?></th>
	                                                    </tr> 
                                                    <?php
                                                    			}
                                                    		}
                                                    	}
                                                    ?>
													</tbody>
	                                                <tfoot>
	                                                	<tr class="table-info">
	                                                        <th></th>
	                                                        <th></th>
	                                                        <th>Total</th>
	                                                        <th><?php echo number_format($totalProfessionalFees-$paidProfessionalFees,2,".","");?></th> 
                                                        	<th><?php echo number_format($totalGovernmentFees-$paidGovernmentFees,2,".","");?></th>
                                                        	<th><?php echo number_format($totalOthersFees-$paidOthersFees,2,".","");?></th> 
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
				</div>
			</div>
		</div>
		<div class="sidenav-overlay"></div>
		<div class="drag-target"></div>
		<?php include 'base/footer.php'; ?>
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
		<script type="text/javascript">
		    $(document).ready(function () {
			    $('#myTable').DataTable({
			        paging: false
			    });
			});
		</script>
	</body>
</html> 
<?php
	}
?> 