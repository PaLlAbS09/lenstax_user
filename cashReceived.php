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
    	if(in_array(32, $user_roles) || in_array(33, $user_roles) || in_array(34, $user_roles))
		{		
			$mainPageName = "Cash Receive";
			$subPageName = "Cash Receive";
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr"> 
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Cash Receive | Lenstax</title>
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
		<script> 
			function makePaymentModal(x)
			{
				document.getElementById("counterVal").value = document.getElementById("value"+x).value;
				$('#myModal').modal('show'); 
			}
			function makePayment()
			{
				valuesPost = document.getElementById("counterVal").value;
				payThrough = document.getElementById("payThrough").value;
				receivedThrough = document.getElementById("receivedThrough").value;
				amountForfeit = document.getElementById("amountForfeit").value;
				amountForfeitPerticuler = document.getElementById("amountForfeitPerticuler").value;
				billFileExpense = document.getElementById('billFileExpense').value;
				
				document.getElementById("renewServiceButton").style.display = "none";
				document.getElementById("loadingRenewServiceButton").style.display = "block";
				
				if(valuesPost=="")
				{
					alert("Error ! Please Check Befor Submit.");
					document.getElementById("renewServiceButton").style.display = "block";
					document.getElementById("loadingRenewServiceButton").style.display = "none";
					return;
				}
				else if(payThrough=="")
				{
					alert("Please Select Pay Through Befor Submit.");
					document.getElementById("renewServiceButton").style.display = "block";
					document.getElementById("loadingRenewServiceButton").style.display = "none";
					return;
				}
				else if(receivedThrough=="")
				{
					alert("Please Select Received Through Befor Submit.");
					document.getElementById("renewServiceButton").style.display = "block";
					document.getElementById("loadingRenewServiceButton").style.display = "none";
					return;
				}
				else if(amountForfeit>0)
				{
					if(amountForfeitPerticuler=="")
					{
						alert("Please Provide Forfeit Perticuler Befor Submit.");
						document.getElementById("renewServiceButton").style.display = "block";
						document.getElementById("loadingRenewServiceButton").style.display = "none";
						return;
					}
					else
					{
						document.getElementById("makePaymentForm").submit();
					}
				}
				/*else if (receivedThrough > 1) 
			    {
			    	if(billFileExpense=="")
					{
						alert("Please Upload Bill Image BEfore Submit.");
						document.getElementById("renewServiceButton").style.display = "block";
						document.getElementById("loadingRenewServiceButton").style.display = "none";
						return;
					}
					else
					{
						document.getElementById("makePaymentForm").submit();
					}
			    }*/
				else
				{
					document.getElementById("makePaymentForm").submit();
				}
			}
		</script> 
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
	                    <div class="row">
	                        <div class="col-12">
	                            <div class="card">
	                                <div class="card-header">
	                                    <h4 class="card-title">Cash Receive</h4>
	                                </div>
	                                <div class="card-content">
	                                    <div class="card-body card-dashboard">
	                                        <div class="table-responsive">
	                                            <table class="table table-striped table-bordered complex-headers">
													<thead>
	                                                    <tr>
	                                                        <th rowspan="2">Invoice Number</th> 
	                                                        <th rowspan="2">Created By</th>
	                                                        <th colspan="3">Details</th>
	                                                        <th colspan="4">Fees Details</th> 
	                                                        <th rowspan="2">Action</th>
	                                                    </tr>
	                                                    <tr>
	                                                        <th>Organization</th>
	                                                        <th>DM Name</th>
	                                                        <th>Customer</th>
	                                                        <th>Professional</th>
	                                                        <th>Government</th>
	                                                        <th>Others</th>
	                                                        <th>Total</th>
	                                                    </tr>
	                                                </thead> 
	                                                <tbody>
                                                	<?php
                                                		$counter = 1;
                                                		if($_SESSION['userDataLenstaxCrm']['user_role']==1)
                                                		{
                                                			$select = mysqli_query($conn,"select invoice_payment_details.invoice_id, invoice_payment_details.total_professional_fees, invoice_payment_details.total_government_fees, invoice_payment_details.total_other_fees, invoice_payment_details.total_fees, invoice_payment_details.paid_through, invoice_payment_details.remerks, organization_master.organization_name, organization_master.dedicated_manager, customer_master.first_name, customer_master.middle_name, customer_master.last_name from invoice_payment_details left join organization_master on organization_master.organization_id=invoice_payment_details.organization_id left join customer_master on customer_master.customer_id=invoice_payment_details.customer_id where invoice_payment_details.status='0'");
                                                		}
                                                		else
                                                		{
                                                			$select = mysqli_query($conn,"select invoice_payment_details.invoice_id, invoice_payment_details.total_professional_fees, invoice_payment_details.total_government_fees, invoice_payment_details.total_other_fees, invoice_payment_details.total_fees, invoice_payment_details.paid_through, invoice_payment_details.remerks, organization_master.organization_name, organization_master.dedicated_manager, customer_master.first_name, customer_master.middle_name, customer_master.last_name from invoice_payment_details left join organization_master on organization_master.organization_id=invoice_payment_details.organization_id left join customer_master on customer_master.customer_id=invoice_payment_details.customer_id where received_by='".$_SESSION['userDataLenstaxCrm']['user_id']."' and invoice_payment_details.status='0'");
                                                		}
                                                		while($row = mysqli_fetch_array($select))
                                                		{
                                                			$selectUser = mysqli_query($conn, "select first_name,last_name from user_table where user_id='".$row['dedicated_manager']."'");
                                                			$rowUser = mysqli_fetch_array($selectUser);

                                                			$dmName = $rowUser['first_name']." ".$rowUser['last_name'];

                                                			$selectInvoiceCreater = mysqli_query($conn, "select first_name,last_name from user_table where user_id in (select create_by from invoice_details where invoice_id='".$row['invoice_id']."')");
                                                			$rowInvoiceCreater = mysqli_fetch_array($selectInvoiceCreater);

                                                			$invoiceCreaterFullName = $rowInvoiceCreater['first_name']." ".$rowInvoiceCreater['last_name'];
                                                	?>
                                        				<tr>
															<td><a href="taxInvoice?value=<?php echo $function->dataEncryption($row['invoice_id']); ?>" target="_blank"><?php echo $row['invoice_id']; ?><input type="hidden" id="value<?php echo $counter;?>" value="<?php echo $function->dataEncryption($row['invoice_id']); ?>"></td>
															<td><?php echo $invoiceCreaterFullName; ?></td>
															<td><?php echo $row['organization_name']; ?></td>
															<td><?php echo $dmName; ?></td>
															<td><?php echo $row['first_name']." ".$row['middle_name']." ".$row['last_name']; ?></td>
															<td><?php echo $row['total_professional_fees']; ?></td>
															<td><?php echo $row['total_government_fees']; ?></td>
															<td><?php echo $row['total_other_fees']; ?></td>
															<td><?php echo $row['total_fees']; ?></td>
															<td class="product-action">
																<!--<input type="button" class="btn btn-primary" value="Make Payment" data-toggle="modal" data-target="#large">-->
																<input type="button" class="btn btn-primary" value="Make Payment" onclick="makePaymentModal(<?php echo $counter;?>);">
															</td> 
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
						<div class="modal fade text-left" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
                                <div class="modal-content">
                                	<form id="makePaymentForm" action="backendFilesFolders/cashReceivedBackend" method="POST" enctype="multipart/form-data">
	                                    <div class="modal-header">
	                                        <h4 class="modal-title" id="myModalLabel17">Receive Details</h4>
	                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	                                            <span aria-hidden="true">&times;</span>
	                                        </button>
	                                    </div>
	                                    <div class="modal-body">
											<div class="row">
												<input type="hidden" value="" id="counterVal" name="counterVal">
												<div class="col-6">
													<div class="form-group row">
														<div class="col-md-4">
															<span>Pay Through</span>
														</div>
														<div class="col-md-8">
															<select id="payThrough" name="payThrough" class="form-control">
																<option value="Cash">Cash</option>
																<option value="Cheque">Cheque</option>
																<option value="Online">Online</option>
															</select>
														</div>
													</div>
												</div>
												<div class="col-6">
													<div class="form-group row">
														<div class="col-md-4">
															<span>Received In</span>
														</div>
														<div class="col-md-8">
															<select id="receivedThrough" name="receivedThrough" class="form-control">
															<?php
																$selectReceivedThrough = mysqli_query($conn,"select * from received_in_out where status='1'");
																while($rowReceivedThrough = mysqli_fetch_array($selectReceivedThrough))
																{
															?>
																<option value="<?php echo $rowReceivedThrough['id'];?>"><?php echo $rowReceivedThrough['account_name'];?></option>
															<?php
																}
															?>
															</select>
														</div>
													</div>
												</div> 
												<div class="col-6">
													<div class="form-group row">
														<div class="col-md-4">
															<span>Forfeit Amount</span>
														</div>
														<div class="col-md-8">
															<div class="position-relative has-icon-left">
																<input type="number" id="amountForfeit" name="amountForfeit" value="0.00" placeholder="Enter Forfeit Amount" class="form-control" required>
																<div class="form-control-position">
																	<i class="feather icon-user"></i>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="col-6">
													<div class="form-group row">
														<div class="col-md-4">
															<span>Forfeit Perticuler</span>
														</div>
														<div class="col-md-8">
															<div class="position-relative has-icon-left">
																<textarea id="amountForfeitPerticuler" name="amountForfeitPerticuler" placeholder="Perticuler" class="form-control" required></textarea>
																<div class="form-control-position">
																	<i class="feather icon-book"></i>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="col-6" id="uploadBill">
													<div class="form-group row">
														<div class="col-md-4">
															<span>Upload Bill</span>
														</div>
														<div class="col-md-8">
															<div class="position-relative has-icon-left">
																<input type='file' onchange="readURL(this);" id="billFileExpense" class="form-control" name="billFileExpense">
																<div class="form-control-position">
																	<i class="feather icon-at-help-circle"></i>
																</div>
																<script>
																	function readURL(input)
																	{
																		if (input.files && input.files[0])
																		{
																			var reader = new FileReader();
																			reader.onload = function (e)
																			{
																				$('#blah')
																					.attr('src', e.target.result)
																					.width(150)
																					.height(200);
																			};
																			reader.readAsDataURL(input.files[0]);
																		}
																	}
																</script>
															</div>
														</div>
													</div>
												</div>
												<div class="col-6">
													<div class="form-group row">
														<div class="col-md-4">
															<span>Image</span>
														</div>
														<div class="col-md-8">
															<div class="position-relative has-icon-left">
																<img id="blah" src="app-assets/images/portrait/small/default.jpg" style="height:200px;width:200px;" alt="your image" />
															</div>
														</div>
													</div>
												</div>
												<div class="col-12">
													<div class="form-group row">
														<div class="col-md-2">
															<span>Remarks</span>
														</div>
														<div class="col-md-10">
															<textarea class="form-control" id="remarks" name="remarks" placeholder="Remarks"></textarea>
														</div>
													</div>
												</div>
											</div>
	                                    </div>
	                                    <div class="modal-footer">
	                                        <button type="button" class="btn bg-gradient-primary mr-1 mb-1 waves-effect waves-light" id="renewServiceButton" onclick="makePayment();">Make Payment</button>
											<button style="display:none;" id="loadingRenewServiceButton" class="btn btn-danger mb-1" type="button" disabled>
												<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
												Loading...
											</button>
	                                    </div>
	                                </form>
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
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		}
	}
?>