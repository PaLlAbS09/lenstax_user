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
		<meta name="author" content="Lenstax">
		<title><?php echo $subPageName;?> | Lenstax</title> 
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
		<style>
		  .ajax-result {
			position: absolute;
			top: 60px;
			left: 0;
			/* transform: translate(7%, 69%); */
			z-index: 3;
			min-height: 125px;
			max-height: 500px;
			overflow-y: scroll;
			min-width: 178px;
		  }
		  .list-group-item {
		  	border: 0;
		  }
		  body.glass-dark-mode table.dataTable.table-striped tbody .table-color:nth-of-type(odd) {
			color: #00000096 !important;
		  }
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
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12"> 
								<div class="card">
									<div class="card-header">
										<?php
											$userName = mysqli_query($conn,"select * from user_table where user_id='".$_POST['dedicatedManager']."'");
											$rowUserName = mysqli_fetch_array($userName);

											$dmName = $rowUserName['first_name']." ".$rowUserName['last_name'];
										?>
										<h4 class="card-title">Pending Fees Report of <b class="text-info"><?php echo $dmName; ?></b></h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped dataex-html5-selectors">
													<thead>
	                                                    <tr class="table-info">
	                                                        <th>DM Name</th>
	                                                        <th>Professional Fees</th>
	                                                        <th>Government Fees</th>
	                                                        <th>Others Fees</th>
	                                                        <th>Total Fees</th>
	                                                    </tr>
	                                                </thead>
													<tbody>
													<?php
														if($_SESSION['userDataLenstaxCrm']['user_role']==1)
														{
															$selectUser = mysqli_query($conn,"select * from user_table where user_id not in ('1000001','1000029') and status='ACTIVE'");
														}
														else
														{
															$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."' and status='ACTIVE'");
														}
														while($rowUser = mysqli_fetch_array($selectUser))
														{
															$paidProfessionalFees = "0.00";
															$totalProfessionalFees = "0.00";
															$totalGovernmentFees = "0.00";
															$paidGovernmentFees = "0.00";
															$totalOthersFees = "0.00";
															$paidOthersFees = "0.00";
															$totalFees = "0.00";
															$paidFees = "0.00";
															$pendingProfessionalFees = "0.00";
															$pendingGvrtFees = "0.00";
															$pendingOtheFees = "0.00";
															$pendingTotalFees = "0.00";

															$selectPaymentDetails = mysqli_query($conn,"select payment_details.total_professional_fees,payment_details.paid_professional_fees,payment_details.govt_fees,payment_details.paid_govt_fees,payment_details.other_fees,payment_details.paid_other_fees from payment_details join organization_master on payment_details.organization_id=organization_master.organization_id WHERE organization_master.dedicated_manager='".$rowUser['user_id']."' and organization_master.status='1'");
															while($rowPaymentDetails = mysqli_fetch_array($selectPaymentDetails))
															{																
																$totalProfessionalFees = $totalProfessionalFees+$rowPaymentDetails['total_professional_fees'];
																$totalGovernmentFees = $totalGovernmentFees+$rowPaymentDetails['govt_fees'];																	
																$totalOthersFees = $totalOthersFees+$rowPaymentDetails['other_fees'];

																$paidProfessionalFees = $paidProfessionalFees+$rowPaymentDetails['paid_professional_fees'];
																$paidGovernmentFees = $paidGovernmentFees+$rowPaymentDetails['paid_govt_fees'];
																$paidOthersFees = $paidOthersFees+$rowPaymentDetails['paid_other_fees'];

																$totalFees = $totalProfessionalFees+$totalGovernmentFees+$totalOthersFees;
																$paidFees = $paidProfessionalFees+$paidGovernmentFees+$paidOthersFees;
																$totalPendingFees = (($totalProfessionalFees-$paidProfessionalFees)+($totalGovernmentFees-$paidGovernmentFees)+($totalOthersFees-$paidOthersFees));
																
																$pendingProfessionalFees = $totalProfessionalFees-$paidProfessionalFees;
																$pendingGvrtFees = $totalGovernmentFees-$paidGovernmentFees;
																$pendingOtheFees = $totalOthersFees-$paidOthersFees;
																$pendingTotalFees = $totalFees-$paidFees;
															}														
															
															$dmName = $rowUser['first_name']." ".$rowUser['last_name'];
															// if($grandTotalFees!=$grandTotalPaidFees)
															// {
													?>
														<tr class="table-warning table-color">
	                                                        <th><a href="reportPendingFeesDMWise?value=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank"><?php echo $dmName;?></a></th>
	                                                        <th><?php echo number_format($pendingProfessionalFees,2,".","");?></a></th> 
                                                        	<th><?php echo number_format($pendingGvrtFees,2,".","");?></a></th>
                                                        	<th><?php echo number_format($pendingOtheFees,2,".","");?></a></th>
                                                        	<th><?php echo number_format($pendingTotalFees,2,".","");?></a></th>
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
	</body>
</html>
<?php
	}
?>