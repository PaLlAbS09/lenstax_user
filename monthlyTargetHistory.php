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
    			
		$mainPageName = "Monthly Target History";
		$subPageName = "";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Monthly Target History | Lenstax</title>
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
											<form class="form form-horizontal" action="monthlyTargetHistory" method="POST">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>For Year</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select name="selectYear" class="form-control">
																			<option value="2023">2023</option>
																			<option value="2024">2024</option>
																			<option value="2025">2025</option>
																			<option value="2025">2026</option>
																			<option value="2025">2027</option>
																			<option value="2025">2028</option>
																			<option value="2025">2029</option>
																			<option value="2025">2030</option>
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
				<?php 
					if(isset($_POST['selectMonth']) && $_POST['selectMonth']!="" && isset($_POST['selectYear']) && $_POST['selectYear']!="")
					{
				?>
					<section id="headers">
						<div class="row" id="table-contexual">
							<div class="col-12">
	                            <div class="card">
	                                <div class="card-header">
	                                    <h4 class="mb-0">Target List</h4>
	                                </div>
	                                <div class="card-content">
	                                    <div class="table-responsive mt-1">
	                                        <table class="table table-bordered mb-0">
	                                            <thead>
	                                                <tr>
	                                                    <th>#</th>
	                                                    <th>Employee Name</th>
	                                                    <th>Target Amount By You</th>
	                                                    <th>Target Amount By Employee</th>
	                                                    <th>Received Amount</th>
	                                                </tr>
	                                            </thead> 
	                                            <tbody> 
                                            	<?php 
                                            		$totalTargetByAdmin = 0.00;  
                                            		$totalTargetByUser = 0.00;
                                            		$totalAchivementAmountUser = 0.00;
                                            		$dateMonth = $_POST['selectYear']."-".$_POST['selectMonth'];

                                            		$selectUser = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029') order by user_id asc");
                                            		while($rowUser = mysqli_fetch_array($selectUser))
                                            		{
                                            			$selectMonthlyTarget = mysqli_query($conn,"select * from set_monthly_target where user_id='".$rowUser['user_id']."' and target_year='".$_POST['selectYear']."' and target_month='".$_POST['selectMonth']."'");
                                            			$rowMonthlyTarget = mysqli_fetch_array($selectMonthlyTarget);

                                            			$achivementAmountUser = "0.00";
														$selectInvoiceDetails = mysqli_query($conn,"select * from invoice_payment_details where received_by='".$rowUser['user_id']."' and payment_date like '".$dateMonth."-%'");
														while ($rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails)) 
														{
															if($rowInvoiceDetails['paid_amount']>0)
															{
																$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$rowInvoiceDetails['organization_id']."' and create_on<'".$dateMonth."-06'");
																if(mysqli_num_rows($selectOrganization)>0)
																{
																	$achivementAmountUser = $achivementAmountUser+$rowInvoiceDetails['total_professional_fees'];
																}
															}
														}

														$selectInvoiceDetailsUpcoming = mysqli_query($conn,"select * from invoice_payment_details where received_by='".$rowUser['user_id']."' and payment_date like '".$dateMonth."-%'");
														while ($rowInvoiceDetailsUpcoming = mysqli_fetch_array($selectInvoiceDetailsUpcoming)) 
														{
															if($rowInvoiceDetailsUpcoming['paid_amount']>0)
															{
																$selectOrganizationUpcoming = mysqli_query($conn,"select * from organization_master where organization_id='".$rowInvoiceDetailsUpcoming['organization_id']."' and create_on>'".$dateMonth."-05'");
																if(mysqli_num_rows($selectOrganizationUpcoming)>0)
																{
																	$achivementAmountUser = $achivementAmountUser+$rowInvoiceDetailsUpcoming['total_professional_fees'];
																}
															}
														}
														
														$selectAgentData = mysqli_query($conn,"select * from agent_data_table where user_id='".$rowUser['user_id']."' and invoice_date like '".$dateMonth."-%'");
	                                    				if(mysqli_num_rows($selectAgentData)>0)
	                                    				{
															while($rowAgentData = mysqli_fetch_array($selectAgentData)) 
															{
	                                        					$achivementAmountUser = $achivementAmountUser+$rowAgentData['income_amount'];
															}
														}
                                            			$totalAchivementAmountUser = $totalAchivementAmountUser+$achivementAmountUser;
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
	                                                    <td><a href="employeeLedgerDetailsSelectedMonth?selectYear=<?php echo $_POST['selectYear'];?>&selectMonth=<?php echo $_POST['selectMonth'];?>&value=<?php echo $function->dataEncryption($rowUser['user_id']); ?>" target="_blank"><?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];?></a></td> 
                                                    	<td><a href="setTargetSelectedMonth?selectYear=<?php echo $_POST['selectYear'];?>&selectMonth=<?php echo $_POST['selectMonth'];?>&id=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank" data-toggle="popover" data-content="From Organization - <?php echo $rowMonthlyTarget['target_amount_by_admin_org'];?>. From Upcoming Organization - <?php echo $rowMonthlyTarget['target_amount_by_admin_upcoming_org'];?>. From Agent - <?php echo $rowMonthlyTarget['target_amount_by_admin_agent'];?>" data-trigger="hover" data-original-title="Target Set By You"><?php echo number_format($rowMonthlyTarget['target_amount_by_admin_org']+$rowMonthlyTarget['target_amount_by_admin_upcoming_org']+$rowMonthlyTarget['target_amount_by_admin_agent'],2,".","");?></a></td>
	                                                    <td><a href="setTargetSelectedMonthForOrganization?selectYear=<?php echo $_POST['selectYear'];?>&selectMonth=<?php echo $_POST['selectMonth'];?>&id=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank" data-toggle="popover" data-content="From Organization - <?php echo $rowMonthlyTarget['target_amount_by_user_org'];?>. From Upcoming Organization - <?php echo $rowMonthlyTarget['target_amount_by_user_upcoming_org'];?>. From Agent - <?php echo $rowMonthlyTarget['target_amount_by_user_agent'];?>" data-trigger="hover" data-original-title="Target Set By Employee"><?php echo number_format($rowMonthlyTarget['target_amount_by_user_org']+$rowMonthlyTarget['target_amount_by_user_upcoming_org']+$rowMonthlyTarget['target_amount_by_user_agent'],2,".","");?></a></td>
	                                                    <td><a href="reportCollectionForSelectedMonth?selectYear=<?php echo $_POST['selectYear'];?>&selectMonth=<?php echo $_POST['selectMonth'];?>&id=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank"><?php echo number_format($achivementAmountUser,2,".","");?></a></td>
	                                                </tr>
                                    			<?php
                                            		} 
                                            	?>
	                                            </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th></th>
	                                                    <th>Total </th>
	                                                    <th><?php echo number_format($totalTargetByAdmin,2,".","");?></th>
	                                                    <th><?php echo number_format($totalTargetByUser,2,".","");?></th>
	                                                    <th><?php echo number_format($totalAchivementAmountUser,2,".","");?></th>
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