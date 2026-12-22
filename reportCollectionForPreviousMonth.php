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

    	$mainPageName = "Dashboard"; 
		$subPageName = "";
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Collection Report | Lenstax</title>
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
										<h4 class="card-title">Collection Report</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-bordered">
													<thead>
	                                                    <tr>
	                                                        <th rowspan="2">Organization Id</th>
	                                                        <th rowspan="2">Organization Name</th>
	                                                        <th rowspan="2">Type</th>
	                                                        <th colspan="6">Fees Collection</th>
	                                                    </tr>
	                                                    <tr>
	                                                        <th>Professional Fees</th>
		                                                    <th>Government Fees</th>
		                                                    <th>Other Fees</th>
		                                                    <th>Forfeit Amount</th>
		                                                    <th>Incentive Percent</th>
		                                                    <th style="text-align: end;">Incentive Amount</th>
	                                                    </tr>
	                                                </thead>
	                                                <tbody> 
                                                	<?php
                                                		$grandTotalProfessionalFees = 0.00;
                                        				$grandTotalGovernmentFees = 0.00;
                                        				$grandTotalOtherFees = 0.00;
                                        				$grandTotalExpense = 0.00;
                                        				$grandTotalForfeitAmount = 0.00;
                                        				$totalCollectedProfessionalFees = 0.00;
                                        				$totalIncentive = 0.00;

														$selectInvoiceDetails = mysqli_query($conn,"select * from invoice_payment_details where received_by='".$function->dataDecryption($_GET['id'])."' and payment_date like '".date("Y-m")."-%'");
														while ($rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails)) 
														{
															$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$rowInvoiceDetails['organization_id']."' and create_on<'".date("Y-m")."-06 00:00:00'");
															if(mysqli_num_rows($selectOrganization)>0)
															{
																$selectIncentive = mysqli_query($conn,"select * from user_incentive_table where invoice_id='".$rowInvoiceDetails['invoice_id']."' and user_id='".$function->dataDecryption($_GET['id'])."'");
																$rowIncentive = mysqli_fetch_array($selectIncentive);

																if($rowIncentive['incentive_taken'] == 0)
																{
																	$link = '<a class="text-danger" href="organizationLedger?value='.$function->dataEncryption($rowOrganization['organization_id']).'" target="_blank">';
																}
																else if($rowIncentive['incentive_taken'] == 1)
																{
																	$link = '<a class="text-success" href="organizationLedger?value='.$function->dataEncryption($rowOrganization['organization_id']).'" target="_blank">';
																}

																$incentivePercent = ($rowIncentive['incentive_amount']*100)/($rowIncentive['professional_fees']*100/118);
																$incentivePercent = round($incentivePercent)."%";

																$totalIncentive += $rowIncentive['incentive_amount'];
																$rowOrganization = mysqli_fetch_array($selectOrganization);
																$totalProfessionalFees = $totalProfessionalFees+($rowInvoiceDetails['total_professional_fees']);
																$totalGovernmentFees = $totalGovernmentFees+$rowInvoiceDetails['total_government_fees'];
																$totalOtherFees = $totalOtherFees+$rowInvoiceDetails['total_other_fees'];
																$grandTotalForfeitAmount = $grandTotalForfeitAmount+$rowInvoiceDetails['forfeit_amount'];
																$totalCollectedProfessionalFees = $totalProfessionalFees-$grandTotalForfeitAmount;
													?>
                                    					<tr>
                                    						<td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($rowOrganization['organization_id']); ?>" target="_blank"><?php echo $rowOrganization['organization_id'];?></a></td>
                                    						<td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($rowOrganization['organization_id']); ?>" target="_blank"><?php echo $rowOrganization['organization_name'];?></a></td>
                                    						<td>Previous Organization</td>
                                    						<td><a href="organizationLedger?value=<?php echo $function->dataEncryption($rowOrganization['organization_id']);?>" target="_blank"><?php echo number_format(($rowInvoiceDetails['total_professional_fees']),2,".","");?></a></td>
	                                                    	<td><a href="organizationLedger?value=<?php echo $function->dataEncryption($rowOrganization['organization_id']);?>" target="_blank"><?php echo number_format($rowInvoiceDetails['total_government_fees'],2,".","");?></a></td>
	                                                    	<td><a href="organizationLedger?value=<?php echo $function->dataEncryption($rowOrganization['organization_id']);?>" target="_blank"><?php echo number_format($rowInvoiceDetails['total_other_fees'],2,".","");?></a></td>
	                                                    	<td><a href="organizationLedger?value=<?php echo $function->dataEncryption($rowOrganization['organization_id']);?>" target="_blank"><?php echo number_format($rowInvoiceDetails['forfeit_amount'],2,".","");?></a></td>
	                                                    	<td><a href="organizationLedger?value=<?php echo $function->dataEncryption($rowOrganization['organization_id']);?>" target="_blank"><?php echo $incentivePercent;?></a></td>
	                                                    	<td style="text-align: end;"><?php echo $link;?><?php echo number_format(round($rowIncentive['incentive_amount']),2,".","");?></a></td>
	                                                    </tr>
													<?php
															}
														}
														$selectInvoiceDetails = mysqli_query($conn,"select * from invoice_payment_details where received_by='".$function->dataDecryption($_GET['id'])."' and payment_date like '".date("Y-m")."-%'");
														while ($rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails)) 
														{
															$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$rowInvoiceDetails['organization_id']."' and create_on>'".date("Y-m")."-05 23:59:59'");
															if(mysqli_num_rows($selectOrganization)>0)
															{
																$selectIncentive = mysqli_query($conn,"select * from user_incentive_table where invoice_id='".$rowInvoiceDetails['invoice_id']."' and user_id='".$function->dataDecryption($_GET['id'])."'");
																$rowIncentive = mysqli_fetch_array($selectIncentive);

																$incentivePercent = ($rowIncentive['incentive_amount']*100)/($rowIncentive['professional_fees']*100/118);
																$incentivePercent = round($incentivePercent)."%";

																$totalIncentive += $rowIncentive['incentive_amount'];
																$rowOrganization = mysqli_fetch_array($selectOrganization);
																$totalProfessionalFees = $totalProfessionalFees+($rowInvoiceDetails['total_professional_fees'] - $rowInvoiceDetails['forfeit_amount']);
																$totalGovernmentFees = $totalGovernmentFees+$rowInvoiceDetails['total_government_fees'];
																$totalOtherFees = $totalOtherFees+$rowInvoiceDetails['total_other_fees'];
																$grandTotalForfeitAmount = $grandTotalForfeitAmount+$rowInvoiceDetails['forfeit_amount'];
																$totalCollectedProfessionalFees = $totalProfessionalFees-$grandTotalForfeitAmount;
													?>
                                    					<tr>
                                    						<td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($rowOrganization['organization_id']); ?>" target="_blank"><?php echo $rowOrganization['organization_id'];?></a></td>
                                    						<td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($rowOrganization['organization_id']); ?>" target="_blank"><?php echo $rowOrganization['organization_name'];?></a></td>
                                    						<td>New Organization</td>
                                    						<td><a href="organizationLedger?value=<?php echo $function->dataEncryption($rowOrganization['organization_id']);?>" target="_blank"><?php echo number_format(($rowInvoiceDetails['total_professional_fees']),2,".","");?></a></td>
	                                                    	<td><a href="organizationLedger?value=<?php echo $function->dataEncryption($rowOrganization['organization_id']);?>" target="_blank"><?php echo number_format($rowInvoiceDetails['total_government_fees'],2,".","");?></a></td>
	                                                    	<td><a href="organizationLedger?value=<?php echo $function->dataEncryption($rowOrganization['organization_id']);?>" target="_blank"><?php echo number_format($rowInvoiceDetails['total_other_fees'],2,".","");?></a></td>
	                                                    	<td><a href="organizationLedger?value=<?php echo $function->dataEncryption($rowOrganization['organization_id']);?>" target="_blank"><?php echo number_format($rowInvoiceDetails['forfeit_amount'],2,".","");?></a></td>
	                                                    	<td><a href="organizationLedger?value=<?php echo $function->dataEncryption($rowOrganization['organization_id']);?>" target="_blank"><?php echo $incentivePercent;?></a></td>
	                                                    	<td style="text-align: end;"><a href="organizationLedger?value=<?php echo $function->dataEncryption($rowOrganization['organization_id']);?>" target="_blank"><?php echo number_format(round($rowIncentive['incentive_amount']),2,".","");?></a></td>
	                                                    </tr>
													<?php
															}
														}
														$selectAgentData = mysqli_query($conn,"select * from agent_data_table where user_id='".$function->dataDecryption($_GET['id'])."' and invoice_date like '".date("Y-m")."-%'");
														if(mysqli_num_rows($selectAgentData)>0)	
														{
															while ($rowAgentData = mysqli_fetch_array($selectAgentData)) 
															{
																$totalProfessionalFees = $totalProfessionalFees+$rowAgentData['income_amount'];
																$totalGovernmentFees = $totalGovernmentFees+$rowAgentData['total_government_fees'];
																$totalOtherFees = $totalOtherFees+$rowAgentData['total_other_fees'];
													?>
														<tr>
                                    						<td><a href="reportCollectionForPreviousMonthAgent?id=<?php echo $_GET['id']; ?>" target="_blank"><?php echo $rowAgentData['organization_id'];?></a></td>
                                    						<td><a href="reportCollectionForPreviousMonthAgent?id=<?php echo $_GET['id']; ?>" target="_blank"><?php echo $rowAgentData['organization_name'];?></a></td>
                                    						<td>Agent</td>
                                    						<td><a href="reportCollectionForPreviousMonthAgent?id=<?php echo $_GET['id']; ?>" target="_blank"><?php echo number_format($rowAgentData['income_amount'],2,".","");?></a></td>
	                                                    	<td><a href="reportCollectionForPreviousMonthAgent?id=<?php echo $_GET['id']; ?>" target="_blank"><?php echo number_format($rowAgentData['total_government_fees'],2,".","");?></a></td>
	                                                    	<td><a href="reportCollectionForPreviousMonthAgent?id=<?php echo $_GET['id']; ?>" target="_blank"><?php echo number_format($rowAgentData['total_other_fees'],2,".","");?></a></td>
	                                                    	<td></td>
	                                                    </tr>
													<?php
															}
														}
                                					?> 
	                                                </tbody>
	                                                <tfoot>
	                                                	<tr>
	                                                		<th></th>
	                                                		<th></th>
	                                                		<th>Total</th>
	                                                		<th><?php echo number_format($totalProfessionalFees,2,".","");?></th>
	                                                		<th><?php echo number_format($totalGovernmentFees,2,".","");?></th>
	                                                		<th><?php echo number_format($totalOtherFees,2,".","");?></th>
	                                                		<th><?php echo number_format($grandTotalForfeitAmount,2,".","");?></th>
	                                                		<th></th>
	                                                		<th style="text-align: end;"><?php echo number_format($totalIncentive,2,".","");?></th>
	                                                	</tr>
	                                                	<tr>
	                                                		<th colspan="9" class="text-success" style="text-align: end; font-size: 20px; ">Total Collected Professional Fees: <?php echo number_format($totalCollectedProfessionalFees,2,".","");?></th>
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
		<script>
			function deleteServiceLog(x)
			{ 
				if(confirm("Are You Sure You Want To Delete This Service Log?"))
				{
					var datastring="counter="+x;
					$.ajax({
						type: "POST",
						url: 'backendFilesFolders/deleteServiceLogDetails',
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Deleted Successfully !!!");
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
		</script>
		<script type="text/javascript">
		    $(document).ready(function () {
			    $('#DataTables_Table_0').DataTable({
			        paging: false,
			        ordering: false,
			        info: false,
			    });
			});
		</script>
	</body>
</html>  
<?php
	}
?>