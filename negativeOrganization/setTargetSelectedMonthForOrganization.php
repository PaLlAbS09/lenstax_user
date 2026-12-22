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

    	$mainPageName = "Set Monthly Target";
		$subPageName = "";

		$errMsg = "This is the target and achivement details of employee"; 
		if(isset($_GET['errMsg']) && $_GET['errMsg']!="")
		{
			$errMsg = $_GET['errMsg'];
		}
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui"> 
		<meta name="author" content="Lenstax">
		<title>Set Monthly Target | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/select/select2.min.css"> 
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
		<link rel="stylesheet" type="text/css" href="assets/css/style.css">
		<script>
			function submitForm()
			{
				document.getElementById("submitButton").style.display = "block";
				document.getElementById("loadingButton").style.display = "none";
				
				monthlyTargetByAdminForOrganization = document.getElementById("monthlyTargetByAdminForOrganization").innerHTML;
				monthlyTargetByAdminForUpcomingOrganization = document.getElementById("monthlyTargetByAdminForUpcomingOrganization").innerHTML;
				monthlyTargetByAdminForAgent = document.getElementById("monthlyTargetByAdminForAgent").innerHTML;
				totalTargetAmountEmployee = document.getElementById("totalTargetAmountEmployee").innerHTML;
				targetAmountForUpcomingOrganization = document.getElementById("targetAmountForUpcomingOrganization").value;
				targetAmountForAgents = document.getElementById("targetAmountForAgents").value;
				
				if(totalTargetAmountEmployee<monthlyTargetByAdminForOrganization)
				{
					alert("You Have To Add More Amount To Cross Admin's Target For Organization.");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else if(targetAmountForUpcomingOrganization<monthlyTargetByAdminForUpcomingOrganization)
				{
					alert("You Have To Add More Amount To Cross Admin's Target For Upcoming Organization.");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else if(targetAmountForAgents<monthlyTargetByAdminForAgent)
				{
					alert("You Have To Add More Amount To Cross Admin's Target For Agent.");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else
				{
					document.getElementById("formId").submit();
				}
			} 
			function calcTotal(x) 
			{
				targetAmountEmployee = document.getElementById("targetAmountEmployee"+x).value;
				totalTargetAmountEmployee = document.getElementById("totalTargetAmountEmployee").innerHTML;

				targetAmountEmployeeAmount = 0;
				targetAmountEmployeeAmount = parseFloat(totalTargetAmountEmployee)+parseFloat(targetAmountEmployee);
				document.getElementById("totalTargetAmountEmployee").innerHTML = targetAmountEmployeeAmount.toFixed(2);
			}
		</script> 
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
					<section id="headers">
						<div class="row" id="table-contexual">
							<div class="col-12">
								<div class="card"> 
									<div class="card-header">
										<h4 class="card-title">Monthly Target</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<form class="form form-horizontal" id="formId" action="setMonthlyTargetEmployeeBackend" method="POST" enctype="multipart/form-data">
												<div class="table-responsive mt-1">
													<p style="color:red"><?php echo $errMsg;?></p>
			                                        <table class="table table-bordered mb-0">
			                                            <thead>
			                                                <tr>
			                                                    <th>#</th>
			                                                    <th>From Organization</th>
			                                                    <th>From Upcoming Organization</th>
			                                                    <th>From Agent</th>
			                                                </tr>
			                                            </thead>
			                                            <tbody>
		                                            	<?php
		                                            		$presentYear = $_GET['selectYear'];
															$presentMonth = $_GET['selectMonth'];

		                                            		$selectMonthlyTarget = mysqli_query($conn,"select * from set_monthly_target where user_id='".$function->dataDecryption($_GET['id'])."' and target_year='".$presentYear."' and target_month='".$presentMonth."'");
		                                            		$rowMonthlyTarget = mysqli_fetch_array($selectMonthlyTarget);
		                                            	?>
		                                            		<tr>
			                                                    <td>Target Set By Admin</td>
			                                                    <td><?php echo $rowMonthlyTarget['target_amount_by_admin_org'];?><input type="hidden" value="<?php echo $rowMonthlyTarget['target_amount_by_admin_org'];?>" id="monthlyTargetByAdminForOrganization"></td>
			                                                    <td><?php echo $rowMonthlyTarget['target_amount_by_admin_upcoming_org'];?><input type="hidden" value="<?php echo $rowMonthlyTarget['target_amount_by_admin_upcoming_org'];?>" id="monthlyTargetByAdminForUpcomingOrganization"></td>
			                                                    <td><?php echo $rowMonthlyTarget['target_amount_by_admin_agent'];?><input type="hidden" value="<?php echo $rowMonthlyTarget['target_amount_by_admin_agent'];?>" id="monthlyTargetByAdminForAgent"></td>
			                                                </tr>
			                                            </tbody>
			                                        </table>
			                                    </div>
			                                    <hr>
												<div class="table-responsive"> 
													<table class="table table-bordered mb-0">
														<thead>
		                                                    <tr class="table-info">
		                                                        <th>Organization Id</th>
		                                                        <th>Organization Name</th>
		                                                        <th>Target Set By Employee</th>
		                                                        <th>Target Achive By Employee</th>
		                                                    </tr>
		                                                </thead> 
														<tbody>
														<?php 
															$counter = 1;
															$today = date("Y-m-d"); 
															$nextMonthDateArr = explode("-",$today);

															$selectYear = $presentYear;
															$selectMonth = $presentMonth;
															$totalTargetAmount = "0.00";
															$totalAchiveAmount = "0.00"; 

															$targetAmount = "0.00";
															$selectTarget = mysqli_query($conn,"select * from set_monthly_target_for_organization where target_year='".$selectYear."' and target_month='".$selectMonth."' and user_id='".$function->dataDecryption($_GET['id'])."'");
															if(mysqli_num_rows($selectTarget)>0)
															{
																while($rowTarget = mysqli_fetch_array($selectTarget))
																{
																	$targetAmount = $rowTarget['target_amount'];
																	$totalTargetAmount = $totalTargetAmount+$targetAmount;

																	$achiveAmount = "0.00";
																	$selectInvoiceDetails = mysqli_query($conn,"select * from invoice_payment_details where organization_id='".$rowTarget['organization_id']."' and payment_date like '".$_GET['selectYear']."-".$_GET['selectMonth']."-%'");
																	while ($rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails)) 
																	{
																		$achiveAmount = $achiveAmount+$rowInvoiceDetails['total_professional_fees'];
																	}
																	$totalAchiveAmount = $totalAchiveAmount+$achiveAmount;

																	$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$rowTarget['organization_id']."'");
																	$rowOrganization = mysqli_fetch_array($selectOrganization);
														?> 
															<tr class="table-warning">
		                                                        <th><input type="hidden" name="organizationId[]" id="organizationId<?php echo $counter;?>" value="<?php echo $function->dataEncryption($rowOrganization['organization_id']);?>"><?php echo $rowOrganization['organization_id'];?></th>
		                                                        <th><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($rowOrganization['organization_id']); ?>" target="_blank"><?php echo $rowOrganization['organization_name'];?></a></th>
		                                                        <th><?php echo number_format($targetAmount,2,".","");?></th>
		                                                        <th><a href="organizationLedger?value=<?php echo $function->dataEncryption($rowOrganization['organization_id']); ?>" target="_blank"><?php echo number_format($achiveAmount,2,".","");?></a></th>
	                                                        </tr> 
	                                                    <?php
                                                					$counter++;
                                                				}
	                                                    	}
	                                                    ?>
														</tbody>
		                                                <tfoot> 
		                                                	<tr class="table-info">
		                                                        <th></th>
		                                                        <th>Total</th>
		                                                        <th id="totalTargetAmountEmployee"><?php echo number_format($totalTargetAmount,2,".","")?></th>
		                                                        <th id="totalTargetAmountEmployee"><?php echo number_format($totalAchiveAmount,2,".","")?></th>
		                                                    </tr>
		                                                </tfoot>
													</table>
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
		<script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
		<script src="app-assets/js/scripts/forms/select/form-select2.js"></script>
	</body>
</html>
<?php
	}
?>