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
		$subPageName = "Fees Collection";
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Fees Collection | Lenstax</title>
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
										<h4 class="card-title">Fees Collection</h4>
									</div> 
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" action="reportFeesCollectionDetails" method="POST">
												<div class="form-body">
													<div class="row">
														<div class="col-12" <?php if($_SESSION['userDataLenstaxCrm']['user_role']!="1"){?>style="display: none;"<?php }?>>
															<div class="form-group row">
																<div class="col-md-2">
																	<span>Dedicate Manager</span>
																</div>
																<div class="col-md-10">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" name="dedicatedManager">
																			<option value="">Select Dedicate Manager</option>
																		<?php
																			if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
																			{
																				$selectUserDM = mysqli_query($conn,"select * from user_table where status='ACTIVE' order by first_name asc");
																				
																			}
																			else
																			{
																				$selectUserDM = mysqli_query($conn,"select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."' and status='ACTIVE' order by first_name asc");
																			}
																			while($rowUserDM = mysqli_fetch_array($selectUserDM))
																			{
																		?>
																			<option value="<?php echo $rowUserDM['user_id'];?>"><?php echo $rowUserDM['first_name']." ".$rowUserDM['middle_name']." ".$rowUserDM['last_name'];?></option>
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
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>For Year</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select name="selectYear" class="form-control">
																			<option value="">Select Year</option>
																			<option value="2021">2021</option>
																			<option value="2022">2022</option>
																			<option value="2023">2023</option>
																			<option value="2024">2024</option>
																			<option value="2025">2025</option>
																			<option value="2026">2026</option>
																			<option value="2027">2027</option>
																			<option value="2028">2028</option>
																			<option value="2029">2029</option>
																			<option value="2030">2030</option>
																			<option value="2031">2031</option>
																			<option value="2032">2032</option>
																		</select>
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
																	<span>For Month</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select name="selectMonth" class="form-control">
																			<option value="">Select Month</option>
																			<option value="01">01</option>
																			<option value="02">02</option>
																			<option value="03">03</option>
																			<option value="04">04</option>
																			<option value="05">05</option>
																			<option value="06">06</option>
																			<option value="07">07</option>
																			<option value="08">08</option>
																			<option value="09">09</option>
																			<option value="10">10</option>
																			<option value="11">11</option>
																			<option value="12">12</option>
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
					<section id="headers">
						<div class="row" id="table-contexual">
							<div class="col-12">
								<div class="card"> 
									<div class="card-header">
										<h4 class="card-title">Set Monthly Target</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table table-bordered mb-0">
													<!-- <table class="table table-striped dataex-html5-selectors"> -->
													<thead>
		                                                <tr>
		                                                    <th>#</th>
		                                                    <th>Name</th>
		                                                    <th>For Month</th> 
		                                                    <th>Professional Fees</th>
		                                                    <th>Government Fees</th>
		                                                    <th>Other Fees</th>
		                                                    <th>Forfeit Amount</th>
		                                                </tr>
		                                            </thead>
		                                            <tbody>
	                                            	<?php 
	                                            		$grandTotalProfessionalFees = 0.00;
	                                            		$grandTotalForfeitAmount = 0.00;
                                        				$grandTotalGovernmentFees = 0.00;
                                        				$grandTotalOtherFees = 0.00;

	                                            		if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
	                                            		{
	                                            			if($_POST['dedicatedManager']=="")
		                                            		{
		                                            			$selectUser = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('".$_SESSION['userDataLenstaxCrm']['user_id']."')");
		                                            		}
		                                            		else
		                                            		{
		                                            			$selectUser = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$_POST['dedicatedManager']."'");
		                                            		}
	                                            		}
	                                            		else
	                                            		{
	                                            			if($_POST['dedicatedManager']=="")
		                                            		{
		                                            			$selectUser = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
		                                            		}
		                                            		else
		                                            		{
		                                            			$selectUser = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$_POST['dedicatedManager']."'");
		                                            		}
	                                            		}
	                                        			while($rowUser = mysqli_fetch_array($selectUser))
	                                        			{
	                                        				$totalProfessionalFees = 0.00;
	                                        				$totalGovernmentFees = 0.00;
	                                        				$totalOtherFees = 0.00;
	                                        				$totalForfeitAmount = 0.00;

	                                        				if($_POST['selectYear']=="")
                                        					{
                                        						$selectYear = "2021";
                                        					}
                                        					else
                                        					{
                                        						$selectYear = $_POST['selectYear'];
                                        					}
                                        					if($_POST['selectMonth']=="")
                                        					{
                                        						$selectMonth = "01";
                                        					}
                                        					else
                                        					{
                                        						$selectMonth = $_POST['selectMonth'];
                                        					}
                                        					$yearMonth = $selectYear."-".$selectMonth;
                                        					$yearMonthDate = $selectYear."-".$selectMonth."-01";
                                        					
                                        					$selectInvoiceDetails = mysqli_query($conn,"select * from invoice_payment_details where received_by='".$rowUser['user_id']."' and payment_date like '".$yearMonth."-%'");
															while ($rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails)) 
															{
																$totalProfessionalFees = $totalProfessionalFees+$rowInvoiceDetails['total_professional_fees'] - $rowInvoiceDetails['forfeit_amount'];
																$totalGovernmentFees = $totalGovernmentFees+$rowInvoiceDetails['total_government_fees'];
																$totalOtherFees = $totalOtherFees+$rowInvoiceDetails['total_other_fees'];
																$totalForfeitAmount = $rowInvoiceDetails['forfeit_amount'];
															}

															$grandTotalProfessionalFees = $grandTotalProfessionalFees+$totalProfessionalFees;
															$grandTotalForfeitAmount = $grandTotalForfeitAmount + $totalForfeitAmount;
															$grandTotalGovernmentFees = $grandTotalGovernmentFees+$totalGovernmentFees;
															$grandTotalOtherFees = $grandTotalOtherFees+$totalOtherFees;
	                                        					
	                                            	?>
		                                                <tr>
	                                                	<?php 
	                                                		if($rowUser['image_file']=="")
															{
	                                        			?>
		                                                    <td class="p-1">
		                                                        <ul class="list-unstyled users-list m-0  d-flex align-items-center">
		                                                            <li data-toggle="tooltip" data-popup="tooltip-custom" data-placement="bottom" data-original-title="<?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];?>" class="avatar pull-up">
		                                                                <img class="media-object rounded-circle" src="../../../app-assets/images/portrait/small/avatar-s-11.jpg" alt="Avatar" height="30" width="30">
		                                                            </li>
		                                                        </ul>
		                                                    </td> 
	                                                    <?php
	                                                    	}
	                                                    	else
	                                                    	{
	                                                    ?>
		                                                    <td class="p-1">
		                                                        <ul class="list-unstyled users-list m-0  d-flex align-items-center">
		                                                            <li data-toggle="tooltip" data-popup="tooltip-custom" data-placement="bottom" data-original-title="<?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];?>" class="avatar pull-up">
		                                                                <img class="media-object rounded-circle" src="userImage/<?php echo $rowUser['image_file'];?>" alt="Avatar" height="30" width="30">
		                                                            </li>
		                                                        </ul>
		                                                    </td>
	                                                    <?php
	                                                		}
	                                                	?> 
		                                                    <td><a href="employeeLedgerDetailsPresentMonth?value=<?php echo $function->dataEncryption($rowUser['user_id']); ?>" target="_blank"><?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];?></a></td>
		                                                    <td><?php echo date("F, Y",strtotime($yearMonthDate));?></td> 
		                                                    <td><a href="reportFeesCollectionForSelectedMonth?selectYear=<?php echo $selectYear;?>&selectMonth=<?php echo $selectMonth;?>&id=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank"><?php echo number_format($totalProfessionalFees,2,".","");?></a></td>
		                                                    <td><a href="reportFeesCollectionForSelectedMonth?selectYear=<?php echo $selectYear;?>&selectMonth=<?php echo $selectMonth;?>&id=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank"><?php echo number_format($totalGovernmentFees,2,".","");?></a></td>
		                                                    <td><a href="reportFeesCollectionForSelectedMonth?selectYear=<?php echo $selectYear;?>&selectMonth=<?php echo $selectMonth;?>&id=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank"><?php echo number_format($totalOtherFees,2,".","");?></a></td>
		                                                    <td><a href="reportFeesCollectionForSelectedMonth?selectYear=<?php echo $selectYear;?>&selectMonth=<?php echo $selectMonth;?>&id=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank"><?php echo number_format($totalForfeitAmount,2,".","");?></a></td>
		                                                </tr>
	                                                <?php
	                                            		}
	                                            	?>
		                                            </tbody>
	                                                <tfoot>
	                                                	<tr class="table-info">
	                                                        <th></th>
	                                                        <th></th>
	                                                        <th>Total</th>
	                                                        <th><?php echo number_format($grandTotalProfessionalFees,2,".","");?></th>
	                                                        <th><?php echo number_format($grandTotalGovernmentFees,2,".","");?></th>
	                                                        <th><?php echo number_format($grandTotalOtherFees,2,".","");?></th>
	                                                        <th><?php echo number_format($grandTotalForfeitAmount,2,".","");?></th>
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
?> 