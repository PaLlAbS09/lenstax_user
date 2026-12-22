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
    	if(in_array(33, $user_roles))
		{		
			$mainPageName = "Report Details";
			$subPageName = "Branch Wise Report";

			$userId =$function->dataDecryption($_GET['id']);
			$selectQuery = mysqli_query($conn,"select * from user_table where user_id='".$userId."'");
			$row = mysqli_fetch_array($selectQuery);

			$fromDate=$function->dataDecryption($_GET['fromDate']);
			$toDate=$function->dataDecryption($_GET['toDate']);
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Branch's User Wise Report | Lenstax</title>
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
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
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
										<h4 class="card-title">Branch's User Wise Cash Transaction</h4>
									</div> 
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="#" method="POST" enctype="multipart/form-data">
												<input type="hidden" id="userId" name="userId" value="<?php echo $_GET['id']." ".$_GET['fromDate']." ".$_GET['toDate'];?>">
												<div class="form-body">	
													<div class="row">
														<div class="col-12">
															<div class="card">
																<div class="card-header">
																	<h4 class="card-title">Cash Transaction</h4>
																</div>
																<div class="card-content">
																	<div class="card-body card-dashboard">
																		<div class="table-responsive">
																			<table class="table table-striped table-bordered complex-headers">
																				<thead>
								                                                    <tr>
								                                                        <th rowspan="2">User Details</th>
								                                                        <th colspan="2">Cash Transaction</th>
								                                                    </tr>
								                                                    <tr>
								                                                        <th>Income</th>
								                                                        <th>Expense</th>
								                                                    </tr>
								                                                </thead>
								                                                <tbody>
							                                                	<?php 
							                                                		$startDate = $fromDate;
							                                                		$endDate = $toDate;

							                                                		$selectIncomeExpenseDetails = mysqli_query($conn,"select * from income_expense_details where added_by= '".$row['user_id']."' and transaction_date between '".$startDate."' and '".$endDate."'");
							                                                		if (mysqli_num_rows($selectIncomeExpenseDetails) > 0) 
																					{
								                                                		while($rowIncomeExpenseDetails = mysqli_fetch_array($selectIncomeExpenseDetails))
								                                                		{
								                                                			$selectInvoiceDetails = mysqli_query($conn,"select organization_id from invoice_payment_details where invoice_id = '".$rowIncomeExpenseDetails['transaction_id']."'");
								                                                			$rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails);

								                                                			$selectOrgnizationDetails = mysqli_query($conn,"select organization_name from organization_master where organization_id='".$rowInvoiceDetails['organization_id']."'");
								                                                			$rowOrganizationDetails = mysqli_fetch_array($selectOrgnizationDetails);

								                                                			$selectExpenseDetails = mysqli_query($conn,"select expense_for_type,expense_for_id from expense_details where id='".$rowIncomeExpenseDetails['transaction_id']."'");
							                                                				$rowExpenseDetails = mysqli_fetch_array($selectExpenseDetails);

							                                                				$selectItem = mysqli_query($conn,"select item_name from item_list where serial_no='".$rowExpenseDetails['expense_for_id']."'");
							                                                				$rowItem = mysqli_fetch_array($selectItem);
							                                                				$selectOrgnization = mysqli_query($conn,"select organization_name from organization_master where organization_id='".$rowExpenseDetails['expense_for_id']."'");
								                                                			$rowOrganization = mysqli_fetch_array($selectOrgnization);

								                                                			$totalDebitAmount = 0;
								                                                			$totalCreditAmount = 0;
								                                                			$totalProfitAmount = 0;
								                                                			
							                                                				$debitAmount = 0;
								                                                			if(is_null($rowIncomeExpenseDetails['debit_amount']))
								                                                			{
								                                                				$debitAmount = 0;
								                                                			}
								                                                			else
								                                                			{
								                                                				$debitAmount = $rowIncomeExpenseDetails['debit_amount'];
								                                                			}
								                                                			$creditAmount = 0;
								                                                			if(is_null($rowIncomeExpenseDetails['credit_amount']))
								                                                			{
								                                                				$creditAmount = 0;
								                                                			}
								                                                			else
								                                                			{
								                                                				$creditAmount = $rowIncomeExpenseDetails['credit_amount'];
								                                                			}
								                                                			$totalDebitAmount = $totalDebitAmount+$debitAmount;
							                                                				$totalCreditAmount = $totalCreditAmount+$creditAmount;		
							                                        			?>
							                                    					<tr>
							                                    						<?php
							                                    							if(substr($rowIncomeExpenseDetails['transaction_id'], 0, 2)!='LT')
							                                    							{
							                                    								if($rowExpenseDetails['expense_for_type']=='Item')
							                                    								{
							                                    						?>
							                                    									<th><a href="#"><?php echo $rowItem['item_name'];?></a>
							                                    						<?php
							                                    								}
							                                    								else
							                                    								{
							                                    						?>
							                                    									<th><a href="#"><?php echo $rowOrganization['organization_name'];?></a></th>
							                                    						<?php
							                                    								}
							                                    							}
							                                    							else
							                                    							{
							                                    						?>
							                                    								<th><a href="#"><?php echo $rowOrganizationDetails['organization_name'];?></a></th>
							                                    						<?php
							                                    							}
							                                    						?>
							                                    						
									                                                   	<th><?php echo number_format($totalCreditAmount,2);?></th>
							                                    						<th><?php echo number_format($totalDebitAmount,2);?></th>
							                                    					</tr>
							                                					<?php
							                                							}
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
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		}
	}
?>