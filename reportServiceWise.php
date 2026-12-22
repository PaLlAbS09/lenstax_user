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
			$mainPageName = "Report Details";
			$subPageName = "Service Wise Report";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Service Wise Report | Lenstax</title>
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
					<section class="basic-select2"> 
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Service Wise Report</h4>
									</div> 
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="reportServiceWise" method="POST" enctype="multipart/form-data">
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
										<h4 class="card-title">Service Wise Collection Details from <b><?php echo $_POST['fromDate'];?></b> to <b><?php echo $_POST['toDate'];?></b></h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table table-bordered mb-0">
													<thead>
	                                                    <tr class="table-light">
	                                                        <th rowspan="2">Service Name</th>
	                                                        <th colspan="3">Fees</th>
	                                                    </tr>
	                                                    <tr class="table-info">
	                                                        <th>Professional Fees</th>
	                                                        <th>Government Fees</th>
	                                                        <th>Others Fees</th>
	                                                    </tr>
	                                                </thead>
													<tbody> 
													<?php
														$totalProfessionalFees = 0;
														$totalGovernmentFees = 0;
														$totalOthersFees = 0;

														$selectProduct = mysqli_query($conn,"select * from service_master where status='1'");
														while($rowProduct = mysqli_fetch_array($selectProduct))
														{
															$totalFees = 0;
															$professionalFees = 0;
															$governmentFees = 0;
															$othersFees = 0;

															$selectOrderProductDetails = mysqli_query($conn,"select * from service_subscribe_log where service_id='".$rowProduct['id']."' and create_on between '".$_POST['fromDate']."' and '".$_POST['toDate']."'");
															while($rowOrderProductDetails = mysqli_fetch_array($selectOrderProductDetails))
															{
																$selectPaymentDetails = mysqli_query($conn,"select * from payment_details where transaction_type='Service' and transaction_id='".$rowOrderProductDetails['log_id']."'");
																while($rowPaymentDetails = mysqli_fetch_array($selectPaymentDetails))
																{
																	$professionalFees = $professionalFees+$rowPaymentDetails['total_professional_fees'];
																	$governmentFees = $governmentFees+$rowPaymentDetails['govt_fees'];
																	$othersFees = $othersFees+$rowPaymentDetails['other_fees'];
																}
															}
															$totalFees = $professionalFees+$governmentFees+$othersFees;
															if($totalFees>0)
															{
													?>
														<tr class="table-warning">
	                                                        <th><a href="reportServiceWiseOrgazation?fromDate=<?php echo $_POST['fromDate'];?>&toDate=<?php echo $_POST['toDate'];?>&valueId=<?php echo $function->dataEncryption($rowProduct['id']);?>" target="_blank"><?php echo $rowProduct['service_name'];?></a></th>
	                                                        <th><?php echo number_format($professionalFees,2,".","");?></th>
	                                                        <th><?php echo number_format($governmentFees,2,".","");?></th>
	                                                        <th><?php echo number_format($othersFees,2,".","");?></th>
	                                                    </tr>
                                                    <?php
                                                    		}
                                                    		$totalProfessionalFees = $totalProfessionalFees+$professionalFees;
                                                    		$totalGovernmentFees = $totalGovernmentFees+$governmentFees;
                                                    		$totalOthersFees = $totalOthersFees+$othersFees;
                                                    	}
                                                    ?>
													</tbody>
	                                                <tfoot>
	                                                	<tr class="table-danger">
	                                                        <th>Total</th>
	                                                        <th><?php echo number_format($totalProfessionalFees,2,".","");?></th>
	                                                        <th><?php echo number_format($totalGovernmentFees,2,".","");?></th>
	                                                        <th><?php echo number_format($totalOthersFees,2,".","");?></th> 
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