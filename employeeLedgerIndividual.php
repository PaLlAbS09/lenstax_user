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
		if(in_array(128, $user_roles))
		{
			$mainPageName = "Financial Accounting";
			$subPageName = "Employee Ledger";

            if(!empty($_GET['userId'])) 
            {
                $userId = $function->dataDecryption($_GET['userId']);
            }
            else
            {
                $userId = $_SESSION['userDataLenstaxCrm']['user_id'];
            }
            $selectUser = mysqli_query($conn,"select * from user_table where status='Active' and user_id='".$userId."'");
            $rowUser = mysqli_fetch_array($selectUser);

            $userName = $rowUser["first_name"]." ".$rowUser["last_name"];
?>
<!DOCTYPE html> 
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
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
										<h4 class="card-title">Ledger of <b style="color: #ef0000ff;"><?php echo $userName?></b></h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped dataex-html5-selectors">
													<thead>
														<tr>
															<th>#</th>
															<th>Date</th>
															<th>Transaction Type</th>
															<th>Transaction ID</th>
															<th>Remarks</th>
															<th>Credit Amount</th>
															<th>Debit Amount</th>
														</tr>
													</thead>
													<tbody>  
													<?php
														$counter = 1;
														$totalCreditAmount = 0;
														$totalDebitAmount = 0;
														
                                                        $selectLedgerDetails = mysqli_query($conn,"select * from employee_cash_ledger where transaction_of='".$userId."' order by id asc");
                                                        while($rowLedger = mysqli_fetch_array($selectLedgerDetails))
                                                        {
                                                            $transactionDate = date('d-m-Y', strtotime($rowLedger["transaction_date_time"]));
                                                            $transactionType = $rowLedger["transaction_type"];
                                                            if($transactionType == "Cash Receive")
															{
																$transactionId = "<a href='taxInvoice?value=".$function->dataEncryption($rowLedger['transaction_id'])."' target='_blank'>".$rowLedger["transaction_id"];
															}
															else
															{
																$transactionId = $rowLedger["transaction_id"];
															}
                                                            $creditAmount = $rowLedger["credit_amount"];
                                                            $debitAmount = $rowLedger["debit_amount"];

                                                            $totalCreditAmount += $creditAmount;
                                                            $totalDebitAmount += $debitAmount;
															
                                                            if($transactionType == "Cash Receive" || $transactionType == "Expense" || $transactionType == "Expense Disbursement")
                                                            {
                                                                $selecctIncomeExpenseDetails = mysqli_query($conn,"select * from income_expense_details where transaction_id='".$rowLedger["transaction_id"]."'");
                                                                $rowIncomeExpenseDetails = mysqli_fetch_array($selecctIncomeExpenseDetails);

                                                                if(!empty($rowIncomeExpenseDetails["remarks"]))
                                                                {
                                                                    $remarks = $rowIncomeExpenseDetails["remarks"];
                                                                }
                                                                else
                                                                {
                                                                    $remarks = $rowIncomeExpenseDetails["particular_details"];
                                                                }
                                                            }
															
                                                            if($transactionType == "Bank Settlement")
                                                            {
                                                                $selectMoneyTransferDetails = mysqli_query($conn,"select * from money_transfer_details where transaction_id='".$transactionId."' and status='1'");
                                                                $rowMoneyTransferDetails = mysqli_fetch_array($selectMoneyTransferDetails);

                                                                if(!empty($rowMoneyTransferDetails["transfer_remarks"]))
                                                                {
                                                                    $remarks = $rowMoneyTransferDetails["transfer_remarks"];
                                                                }
                                                                else
                                                                {
                                                                    $remarks = "";
                                                                }
                                                            }
                                                            if($transactionType == "Cash Receive")
                                                            {
                                                    ?>
                                                                <tr style="background-color: #a8ff9efb;">
                                                    <?php
                                                            }
                                                            else if($transactionType == "Expense")
                                                            {
                                                    ?>
                                                                <tr style="background-color: #ffeb9dfb;">
                                                    <?php
                                                            }
                                                            else if($transactionType == "Expense Disbursement")
                                                            {
                                                    ?>
                                                                <tr style="background-color: #9cfffffb;">
                                                    <?php
                                                            }
                                                            else if($transactionType == "Bank Settlement")
                                                            {
                                                    ?>
                                                                <tr style="background-color: #8dffddfb;">
                                                    <?php
                                                            }
													?>                                                            
                                                                <td><?php echo $counter;?></td>
                                                                <td><?php echo $transactionDate;?></td>
                                                                <td><?php echo $transactionType;?></td>
                                                                <td><?php echo $transactionId;?></td>
                                                                <td><?php echo $remarks;?></td>
                                                                <td><?php echo $creditAmount;?></td>
                                                                <td><?php echo $debitAmount;?></td>
                                                            </tr>
													<?php
															$counter++;
														}
													?>
													</tbody> 
													<tfoot>
														<tr>
															<th colspan="5"></th>
															<th><?php echo number_format($totalCreditAmount,2)?></th>
															<th><?php echo number_format($totalDebitAmount,2)?></th>
														</tr>
                                                        <tr>
                                                            <th colspan="5"></th>
                                                            <th colspan="2" class="text-danger">Total Cash In hand: <?php echo number_format(($totalCreditAmount - $totalDebitAmount),2)?></th>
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
	   <!-- BEGIN: Footer-->
		<footer class="footer footer-static footer-light">
		  <p class="clearfix blue-grey lighten-2 mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019<a class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent,</a>All rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafted & Made with<i class="feather icon-heart pink"></i></span>
			 <button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button>
		  </p>
		</footer>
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
			function approveSettlement(x)
			{
				walletId = document.getElementById("rowWalletId"+x).value;

				var datastring="walletId="+walletId+"&role=approveSettlement";
				$.ajax({
					url: "backendFilesFolders/bankSettlementbackend",
					type:"post",
					catch:false,
					data:datastring,
					success: function(result)
					{
						// document.getElementById("test").value = result;
						str1=result;
						str1=str1.trim();
						
						if(!(str1.localeCompare("1")))
						{
							alert("Approved Successfully !!!");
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
			function rejectSettlement(x)
			{
				walletId = document.getElementById("rowWalletId"+x).value;

				var datastring="walletId="+walletId+"&role=rejectSettlement";
				$.ajax({
					url: "backendFilesFolders/bankSettlementbackend",
					type:"post",
					catch:false,
					data:datastring,
					success: function(result)
					{
						// alert(result);
						str1=result;
						str1=str1.trim();
						
						if(!(str1.localeCompare("1")))
						{
							alert("Bank Settlement Reject Successfully !!!");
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