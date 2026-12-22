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
    	if(in_array(91, $user_roles))
		{		
			$mainPageName = "Admin Approval";
			$subPageName = "Approve Receive Admin";
?>  
<!DOCTYPE html> 
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Approve Receive Admin | Lenstax</title>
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
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card"> 
									<div class="card-header"> 
										<h4 class="card-title">User's Wallet Transaction View</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard"> 
											<div class="table-responsive"> 
												<table class="table zero-configuration" id="user_table">
													<thead>
														<tr>
															<th>Date</th>
															<th>Transaction Type</th>
															<th>User's Name</th>
															<th>Collected From/Expense For</th>
															<th>Amount</th>
															<th>Particuler</th>
															<th>Account</th>
															<th>Account's Approve Amount</th>
															<th>Approved By</th>
															<th>Approve Date</th>
															<th></th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody> 
													<?php
														$counter = 1;
														$selectWallet = mysqli_query($conn,"SELECT * FROM wallet_details WHERE status='1' and transaction_type='Make Payment' order by user_id desc");
														while($rowWallet = mysqli_fetch_assoc($selectWallet))
														{
															$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$rowWallet['user_id']."'");
															$rowUser = mysqli_fetch_array($selectUser);
															$selectApprovedUser = mysqli_query($conn,"select * from user_table where user_id='".$rowWallet['accounts_approve_by']."'");
															$rowApprovedUser = mysqli_fetch_array($selectApprovedUser);
															
															$detailsCollectedExpense = "";
															if($rowWallet['transaction_type']=="Expense")
															{
																$selectExpenseDetails = mysqli_query($conn,"select * from expense_details where id='".$rowWallet['expense_id']."'"); 
																$rowExpenseDetails = mysqli_fetch_array($selectExpenseDetails);
																if($rowExpenseDetails['expense_for_type']=="Organization")
																{
																	$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$rowWallet['transaction_id']."'");
																	$rowOrganization = mysqli_fetch_array($selectOrganization);
																	$detailsCollectedExpense = $rowOrganization['organization_name'];
																}
																else
																{
																	$selectItem = mysqli_query($conn,"select * from item_list where serial_no='".$rowWallet['transaction_id']."'");
																	$rowItem = mysqli_fetch_array($selectItem);
																	$detailsCollectedExpense = $rowItem['item_name'];
																}
															}
															else
															{
																$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$rowWallet['collected_from']."'");
																$rowOrganization = mysqli_fetch_array($selectOrganization);
																$detailsCollectedExpense = $rowOrganization['organization_name'];
															}
															$selectTransactionDoneThrough = mysqli_query($conn,"select account_name from received_in_out where id='".$rowWallet['transaction_done_through']."'");
															$rowTransactionDoneThrough = mysqli_fetch_array($selectTransactionDoneThrough);
													?>
														<tr>
															<td><?php echo $rowWallet['collection_date']; ?><input type="hidden" value="<?php echo $function->dataEncryption($rowWallet['id']); ?>" id="rowWalletId<?php echo $counter;?>"></td>
															<td><?php echo $rowWallet['transaction_type']; ?></td>
															<td class="product-name"><?php echo $rowUser['first_name'].' '.$rowUser['middle_name'].' '.$rowUser['last_name']; ?></td>
															<td><?php echo $detailsCollectedExpense; ?></td>
															<td><?php echo $rowWallet['collection_amount']; ?></td>
															<td><?php echo $rowWallet['particular_details']; ?></td>
															<td><?php echo $rowTransactionDoneThrough['account_name']; ?></td> 
															<td><?php echo $rowWallet['accounts_approve_amount']; ?></td>
															<td class="product-name"><?php echo $rowApprovedUser['first_name'].' '.$rowApprovedUser['middle_name'].' '.$rowApprovedUser['last_name']; ?></td>
															<td><?php echo $rowWallet['accounts_approve_date']; ?></td>
															<td><input type="number" class="" id="receivedAmount<?php echo $counter;?>" placeholder="Paid Amount"></td>
															<td class="product-action"><input type="button" onclick="requestResetWallet(<?php echo $counter;?>);" value="Approve" class="btn btn-success"></td>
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
						url: "backendFilesFolders/adminApprovalBackend",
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
							else if(!(str1.localeCompare("2")))
							{
								alert("Error In Wallet Update.");
								return;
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