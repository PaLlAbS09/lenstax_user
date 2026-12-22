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

		$mainPageName = "Freelancer Master";
		$subPageName = "Make Payment";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Freelancer Ledger | Lenstax</title>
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
					<section class="basic-select2"> 
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Fees Collection</h4>
									</div> 
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" action="ledgerFreelancer" method="POST">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Freelancer</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" name="freelancerManager">
																			<option value="">Select Freelancer</option>
																		<?php
																			$selectUserDM = mysqli_query($conn,"select * from freelancer_details where status='1' order by freelancer_full_name asc");
																			while($rowUserDM = mysqli_fetch_array($selectUserDM))
																			{
																		?>
																			<option value="<?php echo $rowUserDM['freelancer_id'];?>"><?php echo $rowUserDM['freelancer_full_name'];?></option>
																		<?php
																			}
																		?>
																		</select>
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
					if(isset($_POST['freelancerManager']) && $_POST['freelancerManager']!="")
					{
						$selectFreelancer = mysqli_query($conn,"select * from freelancer_details where freelancer_id='".$_POST['freelancerManager']."'");
						$rowFreelancer = mysqli_fetch_array($selectFreelancer);
				?>
					<section id="basic-datatable">
						<div class="row" id="basic-table">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Freelancer Ledger</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<p class="mt-1">Organization Name : <code><?php echo $rowFreelancer['freelancer_full_name'];?></code></p>
	                                    </div>
										<div class="table-responsive">
											<table class="table table-bordered">
												<thead>
													<tr class="table-primary">
														<th rowspan="2">#</th>
														<th rowspan="2">Organization Name</th>
														<th rowspan="2">Order/Service Details</th>
														<th colspan="3">Fees</th>
													</tr>
													<tr class="table-primary">
														<th>Fees Amount</th>
														<th>Paid Amount</th>
														<th>Due Amount</th>
													</tr>
												</thead>
												<tbody> 
												<?php
													$counter = 1;
													$totalTransactionFees = 0;
													$totalPaidTransactionFees = 0;
													$totalDueFees = 0;
													$selectPayment = mysqli_query($conn,"select * from freelancer_charge_details where freelancer_id='".$_POST['freelancerManager']."' order by id desc");
													while($rowPayment = mysqli_fetch_array($selectPayment))
													{
														$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$rowPayment['organization_id']."'");
														$rowOrganization = mysqli_fetch_array($selectOrganization);

														$details = "";
														if($rowPayment['transaction_type']=="Service")
														{
															$selectServiceLog = mysqli_query($conn,"select * from service_subscribe_log where log_id='".$rowPayment['transaction_id']."'");
															$rowServiceLog = mysqli_fetch_array($selectServiceLog);
															$selectServiceName = mysqli_query($conn,"select * from service_master where id='".$rowServiceLog['service_id']."'");
															$rowServiceName = mysqli_fetch_array($selectServiceName);
															$details = "Service Name : ".$rowServiceName['service_name']."<br>Period : ".$rowServiceLog['for_period'];
														}
														else
														{
															$selectOrderMaster = mysqli_query($conn,"select * from order_product_details where id='".$rowPayment['transaction_id']."'");
															$rowOrderMaster = mysqli_fetch_array($selectOrderMaster);
															$selectProductName = mysqli_query($conn,"select * from product_master where product_id='".$rowOrderMaster['product_id']."'");
															$rowProductName = mysqli_fetch_array($selectProductName);
															$details = "Product Name : ".$rowProductName['product_name'];
														}
														$dueFees = 0;
														$dueFees = $rowPayment['transaction_fees']-$rowPayment['paid_transaction_fees'];

														$totalTransactionFees = $totalTransactionFees+$rowPayment['transaction_fees'];
														$totalPaidTransactionFees = $totalPaidTransactionFees+$rowPayment['paid_transaction_fees'];
														$totalDueFees = $totalDueFees+$dueFees;
														if($rowPayment['paid_transaction_fees']=="0.00")
														{
															$colorClass = "table-danger";
														}
														else if($rowPayment['transaction_fees']!=$rowPayment['paid_transaction_fees'] && $rowPayment['paid_transaction_fees']!="0.00")
														{
															$colorClass = "table-warning";
														}
														else if($rowPayment['transaction_fees']==$rowPayment['paid_transaction_fees'])
														{
															$colorClass = "table-success";
														}
												?>
													<tr class="<?php echo $colorClass;?>"><input type="hidden" value="<?php echo $rowPayment['id'];?>" id="rowId<?php echo $counter;?>">
														<th scope="row">
														<?php 
															if($rowPayment['transaction_type']=="Order")
															{
														?>
															<a href="editOrder?value=<?php echo $function->dataEncryption($rowPayment['transaction_id']); ?>" target="_blank">
														<?php
															}
															else
															{
														?>
															<a href="editService?value=<?php echo $function->dataEncryption($rowPayment['transaction_id']); ?>" target="_blank">
														<?php
															}
														?>
																<?php echo $rowPayment['transaction_type'];?> ID : <?php echo $rowPayment['transaction_id'];?>
															</a> 
														</th>
														<td><?php echo $rowOrganization['organization_name'];?></td>
														<td><?php echo $details;?></td>
														<td><label><?php echo number_format($rowPayment['transaction_fees'],2,".","");?></label></td>
														<td><label><?php echo number_format($rowPayment['paid_transaction_fees'],2,".","");?></label></td>
														<td><label><?php echo number_format($dueFees,2,".","");?></label></td>
													</tr>
												<?php
														$counter++;
													} 
												?>
												</tbody>
												<tfoot>
													<tr class="table-primary">
														<td></td>
														<td></td>
														<td>Total</td>
														<td><?php echo number_format($totalTransactionFees,2,".","");?></td>
														<td><?php echo number_format($totalPaidTransactionFees,2,".","");?></td>
														<td><?php echo number_format($totalDueFees,2,".","");?></td>
													</tr>
												</tfoot>
											</table>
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
		<footer class="footer footer-static footer-light">
			<p class="clearfix blue-grey lighten-2 mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019<a class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent,</a>All rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafted & Made with<i class="feather icon-heart pink"></i></span>
				<button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button>
			</p>
		</footer>
		<script src="app-assets/vendors/js/vendors.min.js"></script> 
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
	</body>
	<script type="text/javascript">
		function calcTotalPaid(x)
		{
			valueCounter = document.getElementById("valueCounter").value;
			totalProfessionalFees = 0;
			
			var i = 1;
			while(i<valueCounter)
			{
				totalRowAmount = 0;
				professionalFees = document.getElementById("professionalFees"+i).value;
				
				if(professionalFees=="")
				{
					professionalFees = 0;
				}
				totalProfessionalFees = parseFloat(totalProfessionalFees)+parseFloat(professionalFees);
				
				i++;
			}
			
			document.getElementById("totalProfessionalFees").value=totalProfessionalFees.toFixed(2);
		}
		function makePayment(x)
		{
			valueCounter = document.getElementById("valueCounter").value;
			totalProfessionalFees = document.getElementById("totalProfessionalFees").value;
			payFrom = document.getElementById("payFrom").value;
			remarks = document.getElementById("remarks").value;
			remarks = remarks.replaceAll("&","~");
			
			document.getElementById("renewServiceButton").style.display = "none";
			document.getElementById("loadingRenewServiceButton").style.display = "block";
			
			var i = 1;
			var j = 1;
			var rowVal = "";
			while(i<valueCounter)
			{
				rowId = document.getElementById("rowId"+i).value;
				professionalFees = document.getElementById("professionalFees"+i).value;
				
				if(i==1)
				{
					rowVal = rowId+"~"+professionalFees;
				}
				else
				{
					rowVal = rowVal+"|"+rowId+"~"+professionalFees; 
				}
				i++;
			} 
			if(rowVal=="")
			{
				alert("Pleaes Select Service/Order Befor Submit.");
				document.getElementById("renewServiceButton").style.display = "block";
				document.getElementById("loadingRenewServiceButton").style.display = "none";
				return;
			}
			else
			{
				$.ajax({
					type: "POST",
					url: "backendFilesFolders/cashPaymentFreelancerBackend",
					data:'rowVal='+rowVal+'&valueCounter='+valueCounter+'&org_id='+x+'&totalProfessionalFees='+totalProfessionalFees+'&payFrom='+payFrom+'&remarks='+remarks,
					success: function (result)
					{
						str1=result;
						str1=str1.trim();
						
						if(!(str1.localeCompare("1")))
						{
							alert("Payment Received Successfully !!!");
							location.reload();
						}
						else if(!(str1.localeCompare("2")))
						{
							alert("Credit Limit Has Been Crossed !!!");
							return;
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
</html>
<?php
	}
?>