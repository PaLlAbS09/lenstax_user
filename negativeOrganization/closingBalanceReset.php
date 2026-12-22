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
    	if(in_array(64, $user_roles))
		{		
			$mainPageName = "Cash Management";
			$subPageName = "Closing Balance Reset";
?>  
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Accounts Approval | Lenstax</title>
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
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Cash Transaction</h4>
									</div> 
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="closingBalanceReset" method="POST" enctype="multipart/form-data">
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
					<section id="headers">
						<div class="row" id="table-contexual">
							<div class="col-12">
								<div class="card"> 
									<div class="card-header">
										<h4 class="card-title">User's Wallet Transaction View</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table table-bordered mb-0">
													<thead>
	                                                    <tr class="table-light">
	                                                        <th colspan="3">Received</th>
	                                                        <th colspan="3">Payment</th>
	                                                    </tr>
	                                                    <tr class="table-info">
	                                                        <th>Perticuler</th>
	                                                        <th>Amount</th>
	                                                        <th>Amount</th>
	                                                        <th>Perticuler</th>
	                                                        <th>Amount</th>
	                                                        <th>Amount</th>
	                                                    </tr>
	                                                </thead>
													<tbody>
														<tr class="table-warning">
	                                                        <th>TO opening balance:</th>
	                                                        <th></th>
	                                                        <th></th>
	                                                        <th></th>
	                                                        <th></th>
	                                                        <th></th>
	                                                    </tr> 
													<?php
														$openingBal = 0;
														$openingBalCash = 0;
														$openingBalBank = 0;

														$selectReceivedInOutDetailsCash = mysqli_query($conn,"select received_in_out.id,opening_closing_balance.opening_balance,received_in_out.account_name from opening_closing_balance join received_in_out on opening_closing_balance.received_in_out_id=received_in_out.id WHERE opening_closing_balance.entry_date='".$_POST['fromDate']."' and received_in_out.id='1'");
														while($rowReceivedInOutDetailsCash = mysqli_fetch_array($selectReceivedInOutDetailsCash))
														{
															$openingBalCash = $rowReceivedInOutDetailsCash['opening_balance'];
														}
													?>
														<tr class="table-warning">
	                                                        <th><?php echo "Cash In Hand";?></th>
	                                                        <th><?php echo number_format($openingBalCash,2,".","");?></th>
	                                                        <th></th>
	                                                        <th></th>
	                                                        <th></th>
	                                                        <th></th>
	                                                    </tr>
                                                    <?php 
														$selectReceivedInOutDetailsBank = mysqli_query($conn,"select received_in_out.id,opening_closing_balance.opening_balance,received_in_out.account_name from opening_closing_balance join received_in_out on opening_closing_balance.received_in_out_id=received_in_out.id WHERE opening_closing_balance.entry_date='".$_POST['fromDate']."' and received_in_out.id not in ('1')");
														while($rowReceivedInOutDetailsBank = mysqli_fetch_array($selectReceivedInOutDetailsBank))
														{
															$openingBalBank = $openingBalBank+$rowReceivedInOutDetailsBank['opening_balance'];
														}
														$openingBal = $openingBalCash+$openingBalBank;
                                                    ?>
														<tr class="table-warning">
	                                                        <th><?php echo "Cash At Bank";?></th>
	                                                        <th><?php echo number_format($openingBalBank,2,".","");?></th>
	                                                        <th><?php echo number_format($openingBal,2,".","");?></th>
	                                                        <th></th>
	                                                        <th></th>
	                                                        <th></th>
	                                                    </tr>
													<?php 
														$counterIncome = 1; 
														$counterExpense = 1; 
														$arrayIncome = array();
														$arrayExpense = array();
														
														$selectWallet = mysqli_query($conn,"SELECT * FROM income_expense_details WHERE transaction_date between '".$_POST['fromDate']."' and '".$_POST['toDate']."' order by id asc");
														while($rowWallet = mysqli_fetch_assoc($selectWallet))
														{
															if($rowWallet['transaction_type']=="Expense")
															{
																$startStr = substr($rowWallet['transaction_id'],0,2);
																if($startStr=="WM")
																{
																	$selectOrganization = mysqli_query($conn,"select * from add_money_details where transaction_id='".$rowWallet['transaction_id']."'");
																	$rowOrganization = mysqli_fetch_array($selectOrganization);
																	$detailsCollectedExpense = $rowOrganization['perticuler_details'];
																	$getReceivedInOutId = $rowOrganization['account'];
																}
																else
																{
																	$selectExpenseDetails = mysqli_query($conn,"select * from expense_details where id='".$rowWallet['transaction_id']."'");
																	$rowExpenseDetails = mysqli_fetch_array($selectExpenseDetails);

																	if($rowExpenseDetails['expense_for_type']=="Item")
																	{
																		$selectItem = mysqli_query($conn,"select * from item_list where serial_no='".$rowExpenseDetails['expense_for_id']."'");
																		$rowItem = mysqli_fetch_array($selectItem);
																		$detailsCollectedExpense = $rowItem['item_name'];
																	}
																	else
																	{
																		$selectItem = mysqli_query($conn,"select * from organization_master where organization_id='".$rowExpenseDetails['expense_for_id']."'");
																		$rowItem = mysqli_fetch_array($selectItem);
																		$detailsCollectedExpense = $rowItem['organization_name'];
																	}
																	$getReceivedInOutId = $rowExpenseDetails['deduct_from'];
																}
																if($getReceivedInOutId==1)
																{
																	$openingBalCash = $openingBalCash-$rowWallet['debit_amount'];
																}
																else
																{
																	$openingBalBank = $openingBalBank-$rowWallet['debit_amount'];
																}
																$baseArray1 = array("item_name"=>$detailsCollectedExpense,"amount"=>$rowWallet['debit_amount']);
																if(isset($arrayExpense) && $arrayExpense!="")
																{
																	array_push($arrayExpense,$baseArray1);
																}
																else
																{
																	$arrayExpense = array($baseArray1);
																}
																$counterExpense++;
															}
															else
															{
																$startStr = substr($rowWallet['transaction_id'],0,2);
																if($startStr=="LT")
																{
																	$selectOrganization = mysqli_query($conn,"select organization_master.organization_name,invoice_payment_details.received_in from invoice_payment_details join organization_master on invoice_payment_details.organization_id=organization_master.organization_id where invoice_payment_details.invoice_id='".$rowWallet['transaction_id']."'");
																	$rowOrganization = mysqli_fetch_array($selectOrganization);
																	$detailsCollectedExpense = $rowOrganization['organization_name'];
																	$getReceivedInOutId = $rowOrganization['received_in'];
																}
																else
																{
																	$selectOrganization = mysqli_query($conn,"select * from add_money_details where transaction_id='".$rowWallet['transaction_id']."'");
																	$rowOrganization = mysqli_fetch_array($selectOrganization);
																	$detailsCollectedExpense = $rowOrganization['perticuler_details'];
																	$getReceivedInOutId = $rowOrganization['account'];
																}
																if($getReceivedInOutId==1)
																{
																	$openingBalCash = $openingBalCash+$rowWallet['credit_amount'];
																}
																else
																{
																	$openingBalBank = $openingBalBank+$rowWallet['credit_amount'];
																}
																$baseArray2 = array("organization_name"=>$detailsCollectedExpense,"amount"=>$rowWallet['credit_amount']);
																if(isset($arrayIncome) && $arrayIncome!="")
																{
																	array_push($arrayIncome,$baseArray2);
																}
																else
																{
																	$arrayIncome = array($baseArray2);
																}
																$counterIncome++;
															}
														}
														if(count($arrayIncome)>count($arrayExpense))
														{
															$noOfLoop = count($arrayIncome);
														}
														else
														{
															$noOfLoop = count($arrayExpense);
														} 
														$counterVal = 0;
														$totalIncome = 0;
														$totalExpense = 0;
														while($counterVal<$noOfLoop)
														{
															$totalIncome = $totalIncome+$arrayIncome[$counterVal]['amount'];
															$totalExpense = $totalExpense+$arrayExpense[$counterVal]['amount'];
													?>
														<tr class="table-success">
	                                                        <th><?php echo $arrayIncome[$counterVal]['organization_name'];?></th>
	                                                        <th><?php echo $arrayIncome[$counterVal]['amount'];?></th>
	                                                        <th></th>
	                                                        <th><?php echo $arrayExpense[$counterVal]['item_name'];?></th>
	                                                        <th><?php echo $arrayExpense[$counterVal]['amount'];?></th>
	                                                        <th></th>
	                                                    </tr>
													<?php
															$counterVal++;
														}
													?>
													</tbody>
	                                                <tfoot>
	                                                	<tr class="table-warning">
	                                                        <th></th>
	                                                        <th></th>
	                                                        <th></th>
	                                                        <th>TO closing balance:</th> 
	                                                        <th></th>
	                                                        <th></th>
	                                                    </tr>
                                                	<?php 
														/*$closingBal = 0;
														$closingBalCash = 0;
														$closingBalBank = 0;

														$selectReceivedInOutDetailsCash = mysqli_query($conn,"select received_in_out.id,opening_closing_balance.closing_balance,received_in_out.account_name from opening_closing_balance join received_in_out on opening_closing_balance.received_in_out_id=received_in_out.id WHERE opening_closing_balance.entry_date='".$_POST['toDate']."' and received_in_out.id='1'");
														while($rowReceivedInOutDetailsCash = mysqli_fetch_array($selectReceivedInOutDetailsCash))
														{
															$closingBalCash = $rowReceivedInOutDetailsCash['closing_balance'];
														}*/
													?>
														<tr class="table-warning">
	                                                        <th></th>
	                                                        <th></th>
	                                                        <th></th>
	                                                        <th><?php echo "Cash In Hand";?></th>
	                                                        <th><?php echo number_format($openingBalCash,2,".","");?></th>
	                                                        <th></th>
	                                                    </tr>
                                                    <?php
														/*$selectReceivedInOutDetailsBank = mysqli_query($conn,"select received_in_out.id,opening_closing_balance.closing_balance,received_in_out.account_name from opening_closing_balance join received_in_out on opening_closing_balance.received_in_out_id=received_in_out.id WHERE opening_closing_balance.entry_date='".$_POST['toDate']."' and received_in_out.id not in ('1')");
														while($rowReceivedInOutDetailsBank = mysqli_fetch_array($selectReceivedInOutDetailsBank))
														{
															$closingBalBank = $closingBalBank+$rowReceivedInOutDetailsBank['closing_balance'];
														}
														$closingBal = $closingBalCash+$closingBalBank;*/
														$closingBal = $openingBalCash+$openingBalBank;
                                                    ?>
														<tr class="table-warning">
	                                                        <th></th>
	                                                        <th></th>
	                                                        <th></th>
	                                                        <th><?php echo "Cash At Bank";?></th>
	                                                        <th><?php echo number_format($openingBalBank,2,".","");?></th>
	                                                        <th><?php echo number_format($closingBal,2,".","");?></th>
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
			function documentModal(x)
			{
				$('#exampleModalScrollable').modal('show');
				$('#userDocuments').val(x);
			}
			$('.add-more').click(function(){
				var html = $(".after-add-more").first().clone();
                $(html).find(".change").html("<a class='btn btn-danger remove'>- Remove</a>");
				$(".after-add-more").last().after(html);
			});
      
			$("body").on("click",".remove",function(){ 
				$(this).parents(".after-add-more").remove();
			});
			function submitForm()
			{
				document.getElementById("submitButton").style.display = "none";
				document.getElementById("loadingButton").style.display = "block";
				document.getElementById("orderDocumentsUpload").submit();
			}
			function requestResetWallet(x) 
			{
				receivedAmount = document.getElementById("receivedAmount"+x).value;
				rowWalletId = document.getElementById("rowWalletId"+x).value;
				
				if(receivedAmount=="")
				{
					alert("Please Provide Received Amount.");
					return;
				}
				else if(rowWalletId=="")
				{
					alert("Please Provide Row ID.");
					return;
				}
				else
				{
					var datastring="receivedAmount="+receivedAmount+"&rowWalletId="+rowWalletId;
					$.ajax({
						url: "backendFilesFolders/accountsApprovalBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Accounts Has Been Reset Successfully.");
								location.reload();
							}
							else
							{
								alert("Error In Database.");
								return;
							}
						}
					});
				}
			}
		</script>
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