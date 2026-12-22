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
			$mainPageName = "Cash Transaction";
			$subPageName = "Cash Transaction";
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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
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
		  body.glass-dark-mode .table-dark > td {
			background-color: #c0c0c000 !important;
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
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Cash Transaction</h4> 
									</div> 
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="cashTransaction" method="POST" enctype="multipart/form-data">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>From Date</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="date" class="form-control" name="fromDate" value="<?php echo $_POST['fromDate'] ?>">
																		<div class="form-control-position">
																			<i class="feather icon-calender"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>To Date</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="date" class="form-control" name="toDate" value="<?php echo $_POST['toDate'] ?>">
																		<div class="form-control-position">
																			<i class="feather icon-calender"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div> 	
													<div class="row">
														<div class="col-md-8 offset-md-4">
															<button type="submit" class="btn btn-primary mr-1 mb-1">Submit</button> 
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
				<?php
					if(isset($_POST['fromDate']) && $_POST['fromDate']!="" && isset($_POST['toDate']) && $_POST['toDate']!="") 
					{
				?>
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<?php
                                    		$startDate = $_POST['fromDate'];
                                    		$endDate = $_POST['toDate'];
										?>
										<h4 class="card-title">Cash Transaction from <b class="text-info"><?php echo $startDate;?></b> to <b class="text-info"><?php echo $endDate;?></b></h4> 
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<!-- <table class="table table-striped table-bordered complex-headers"> -->
												<table class="table table-striped mb-0">
													<thead>
	                                                    <tr>
	                                                        <th rowspan="2">Date</th>
                                                    <?php
														if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7") 
														{
													?>
	                                                        <th rowspan="2">Employee Name</th>
                                                    <?php
	                                                	}
	                                                ?>
	                                                        <th rowspan="2">Particular</th>
	                                                        <th rowspan="2">Account</th>
	                                                        <th colspan="2">Cash Transaction</th>
	                                                        <th rowspan="2">Remarks</th>
	                                                    </tr>
	                                                    <tr>
	                                                        <th>Credit</th>
	                                                        <th>Debit</th>
	                                                    </tr>
	                                                </thead>
	                                                <tbody>
                                                	<?php 

                                                		$totalCreditAmount = 0;
                                            			$totalDebitAmount = 0;

                                                		if($_SESSION['userDataLenstaxCrm']['user_role']==1 || $_SESSION['userDataLenstaxCrm']['user_role']==7)
                                                		{
                                                			$selectIncomeExpenseDetails = mysqli_query($conn,"select * from income_expense_details where transaction_date between '".$startDate."' and '".$endDate."'");
                                                		}
                                                		else
                                                		{
                                                			$selectIncomeExpenseDetails = mysqli_query($conn,"select * from income_expense_details where added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."' and transaction_date between '".$startDate."' and '".$endDate."'");
                                                		}
                                                		while($rowIncomeExpenseDetails = mysqli_fetch_array($selectIncomeExpenseDetails))
                                                		{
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

                                                			$totalCreditAmount = $totalCreditAmount+$creditAmount;
                                                			$totalDebitAmount = $totalDebitAmount+$debitAmount;
                                                			$totalProfitAmount = $totalCreditAmount-$totalDebitAmount;

                                                			$startStr = substr($rowIncomeExpenseDetails['transaction_id'],0,2);
															if($startStr=="LT")
															{
																$selectOrganization = mysqli_query($conn,"select organization_master.organization_name,invoice_payment_details.received_in from invoice_payment_details join organization_master on invoice_payment_details.organization_id=organization_master.organization_id where invoice_payment_details.invoice_id='".$rowIncomeExpenseDetails['transaction_id']."'");
																$rowOrganization = mysqli_fetch_array($selectOrganization);
																$detailsCollectedExpense = $rowOrganization['organization_name'];

																$selectAccountName = mysqli_query($conn,"select * from received_in_out where id='".$rowOrganization['received_in']."'");
																$rowAccountName = mysqli_fetch_array($selectAccountName);
																$getReceivedInOutId = $rowAccountName['account_name'];
															}
															else if($startStr=="AM" || $startStr=="WM")
															{
																$selectOrganization = mysqli_query($conn,"select * from add_money_details where transaction_id='".$rowIncomeExpenseDetails['transaction_id']."'");
																$rowOrganization = mysqli_fetch_array($selectOrganization);
																$detailsCollectedExpense = $rowOrganization['perticuler_details'];

																$selectAccountName = mysqli_query($conn,"select * from received_in_out where id='".$rowOrganization['account']."'");
																$rowAccountName = mysqli_fetch_array($selectAccountName);
																$getReceivedInOutId = $rowAccountName['account_name'];
															}
															else
															{
																$selectOrganization = mysqli_query($conn,"select * from expense_details where id='".$rowIncomeExpenseDetails['transaction_id']."'");
																$rowOrganization = mysqli_fetch_array($selectOrganization);
																$detailsCollectedExpense = $rowOrganization['perticuler_details'];

																$selectAccountName = mysqli_query($conn,"select * from received_in_out where id='".$rowOrganization['deduct_from']."'");
																$rowAccountName = mysqli_fetch_array($selectAccountName);
																$getReceivedInOutId = $rowAccountName['account_name'];
															}
                                        			?> 
                                        				</tr>
		                                                    <th><a href="#"><?php echo $rowIncomeExpenseDetails['transaction_date'];?></a></th>
	                                                    <?php
															if($_SESSION['userDataLenstaxCrm']['user_role']==1 || $_SESSION['userDataLenstaxCrm']['user_role']==7)
															{
																$selectCustomer = mysqli_query($conn,"select name_prefix,first_name,middle_name,last_name from user_table where user_id='".$rowIncomeExpenseDetails['added_by']."'");
																$rowCustomer = mysqli_fetch_array($selectCustomer);
														?>
															<th><?php echo $rowCustomer['name_prefix']." ".$rowCustomer['first_name']." ".$rowCustomer['middle_name']." ".$rowCustomer['last_name'];?></th>
														<?php
															}
														?>
		                                                    <th><?php echo $rowIncomeExpenseDetails['particular_details'];?></th>
		                                                    <th><?php echo $getReceivedInOutId;?></th>
		                                                    <th><?php echo number_format($creditAmount,2);?></th>
		                                                    <th><?php echo number_format($debitAmount,2);?></th>
		                                                    <th><?php echo $rowIncomeExpenseDetails['remarks'];?></th>
		                                                </tr>
                                        			<?php
                                                		}
                                                	?>
	                                                </tbody>
	                                                <tfoot>
														<tr class="table-dark dark-Text table-Background">
															<td></td>
															<td></td>
															<td></td>
															<td>Total</td>
															<td><?php echo number_format($totalCreditAmount,2);?></td>
															<td><?php echo number_format($totalDebitAmount,2);?></td>
															<td><?php echo "Profit: ".number_format($totalProfitAmount,2);?></td>
													</tfoot>
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section> 
				<?php 
					}
				?>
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