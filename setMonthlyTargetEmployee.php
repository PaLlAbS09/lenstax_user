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

		$errMsg = "Set Monthly Target";
		if(isset($_GET['errMsg']) && $_GET['errMsg']!="")
		{
			$errMsg = $_GET['errMsg'];
		}

		$selectButtonStatus = mysqli_query($conn,"select * from monthly_target_button_status where id='1'");
    	$rowButtonStatus = mysqli_fetch_array($selectButtonStatus);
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
										<h4 class="card-title">Set Monthly Target For - <?php echo date("F, Y")?></h4>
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
		                                            		$selectMonthlyTarget = mysqli_query($conn,"select * from set_monthly_target where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."' and target_year='".date('Y')."' and target_month='".date('m')."'");
		                                            		$rowMonthlyTarget = mysqli_fetch_array($selectMonthlyTarget);
		                                            	?>
		                                            		<tr class="dark-Text">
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
		                                                        <th>Customer Name</th>
		                                                        <th>Target Set By Employee</th>
		                                                    </tr>
		                                                </thead>
														<tbody>
														<?php 
															$counter = 1;
															$today = date("Y-m-d"); 
															$nextMonthDateArr = explode("-",$today);

															$presentYear = date("Y");
															$presentMonth = date("m");
															$selectYear = $presentYear;
															$selectMonth = $presentMonth;
															$totalTargetAmount = "0.00";

															if($_SESSION['userDataLenstaxCrm']['user_role']==1)
															{
																$selectOrganization = mysqli_query($conn,"select organization_master.organization_id,organization_master.organization_name,customer_master.first_name,customer_master.middle_name,customer_master.last_name from organization_master join customer_master on organization_master.customer_id=customer_master.customer_id where organization_master.status='1'");
															}
															else
															{
																$selectOrganization = mysqli_query($conn,"select organization_master.organization_id,organization_master.organization_name,customer_master.first_name,customer_master.middle_name,customer_master.last_name from organization_master join customer_master on organization_master.customer_id=customer_master.customer_id where organization_master.dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."' and organization_master.status='1'");
															}
															while($rowOrganization = mysqli_fetch_array($selectOrganization))
															{
																$targetAmount = "0.00";
																$selectTarget = mysqli_query($conn,"select * from set_monthly_target_for_organization where organization_id='".$rowOrganization['organization_id']."' and target_year='".$selectYear."' and target_month='".$selectMonth."' and user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
																if(mysqli_num_rows($selectTarget)>0)
																{
																	$rowTarget = mysqli_fetch_array($selectTarget);
																	$targetAmount = $rowTarget['target_amount'];
																}
																$totalTargetAmount = $totalTargetAmount+$targetAmount;
														?> 
															<tr class="table-warning">
		                                                        <th><input type="hidden" name="organizationId[]" id="organizationId<?php echo $counter;?>" value="<?php echo $function->dataEncryption($rowOrganization['organization_id']);?>"><?php echo $rowOrganization['organization_id'];?></th>
		                                                        <th><?php echo $rowOrganization['organization_name'];?></th>
		                                                        <th><?php echo $rowOrganization['first_name']." ".$rowOrganization['middle_name']." ".$rowOrganization['last_name'];?></th>
	                                                        <?php
	                                                        	//if(date("d")==1 || date("d")==2 || date("d")==3)
	                                                        	if($rowButtonStatus['status']=="1")
	                                                        	{
	                                                        ?>
		                                                        <th><input type="number" value="<?php echo $targetAmount;?>" size="40" name="targetAmountEmployee[]" id="targetAmountEmployee<?php echo $counter;?>" onchange="calcTotal(<?php echo $counter;?>);"></th>
	                                                        <?php
	                                                        	}
	                                                        	else
	                                                        	{
	                                                        		echo "<th>".$targetAmount."</th>";
	                                                        	}
	                                                        ?>
		                                                    </tr> 
	                                                    <?php
	                                                			$counter++;
	                                                    	}
	                                                    ?>
														</tbody>
		                                                <tfoot>
		                                                	<tr class="table-info">
		                                                        <th></th>
		                                                        <th></th>
		                                                        <th>Total</th>
		                                                        <th id="totalTargetAmountEmployee"><?php echo number_format($totalTargetAmount,2,",","")?></th>
		                                                    </tr>
		                                                </tfoot>
													</table>
												</div> 
												<hr>
												<div class="row">
													<div class="col-6">
														<div class="form-group row">
															<div class="col-md-4">
																<span>From Upcoming Organization</span>
															</div>
															<div class="col-md-8">
																<div class="position-relative has-icon-left">
																	<input type="number" name="targetAmountForUpcomingOrganization" id="targetAmountForUpcomingOrganization" placeholder="From Upcoming Organization" class="form-control" value="0.00" required>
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
																<span>From Agent</span>
															</div>
															<div class="col-md-8">
																<div class="position-relative has-icon-left">
																	<input type="number" name="targetAmountForAgents" id="targetAmountForAgents" placeholder="From Agent" class="form-control" value="0.00" required>
																	<div class="form-control-position">
																		<i class="feather icon-user"></i>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											<?php
												//if(date("d")==1 || date("d")==2 || date("d")==3)
												if($rowButtonStatus['status']=="1") 
												{
											?>
												<div class="row">
													<div class="col-md-8 offset-md-4">
														<button type="button" onclick="submitForm();" id="submitButton" class="btn btn-primary mr-1 mb-1">Submit</button>
														<button style="display:none;" id="loadingButton" class="btn btn-danger mb-1" type="button" disabled>
															<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
															Loading...
														</button>
													</div>
												</div>
											<?php
												}
											?>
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