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
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Set Monthly Target | Lenstax</title>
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
											<form class="form form-horizontal" action="setMonthlyTarget" method="POST">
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
																			<option value="2022">2022</option>
																			<option value="2023">2023</option>
																			<option value="2024">2024</option>
																			<option value="2025">2025</option>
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
					if(isset($_POST['selectYear']) && $_POST['selectYear']!="" && isset($_POST['selectMonth']) && $_POST['selectMonth']!="")
					{
				?>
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
													<thead>
	                                                    <tr class="table-info">
	                                                        <th>Organization Id</th>
	                                                        <th>Organization Name</th>
	                                                        <th>Customer Name</th>
	                                                        <th>Target Set By Admin</th>
	                                                        <th>Target Set By Employee</th>
	                                                        <th>Employee's Achivement</th>
	                                                    </tr>
	                                                </thead>
													<tbody>
													<?php 
														$counter = 1;
														$today = date("Y-m-d"); 
														$nextMonthDate = date("Y-m-d",strtotime('+1 month'));
														$nextMonthDateArr = explode("-",$nextMonthDate);

														$presentYear = date("Y");
														$presentMonth = date("m");
														$selectYear = $_POST['selectYear'];
														$selectMonth = $_POST['selectMonth'];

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
															$targetAmountAdmin = "0.00";
															$targetAmountUser = "0.00";
															$achivementAmountUser = "0.00";

															$selectTarget = mysqli_query($conn,"select * from set_monthly_target where organization_id='".$rowOrganization['organization_id']."' and target_year='".$selectYear."' and target_month='".$selectMonth."'");
															if(mysqli_num_rows($selectTarget)>0)
															{
																$rowTarget = mysqli_fetch_array($selectTarget);

																$targetAmountAdmin = $rowTarget['target_amount_by_admin'];
																$targetAmountUser = $rowTarget['target_amount_by_user'];
															}

															$startDateOfMonth = $selectYear."-".$selectMonth."-01";
															$endDateOfMonth = date($selectYear."-".$selectMonth."-t");
															$selectInvoiceDetails = mysqli_query($conn,"select * from invoice_payment_details where organization_id='".$rowOrganization['organization_id']."' and payment_date between '".$startDateOfMonth."' and '".$endDateOfMonth."'");
															if(mysqli_num_rows($selectInvoiceDetails)>0)
															{
																while($rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails))
																{
																	$achivementAmountUser = $achivementAmountUser+$rowInvoiceDetails['total_professional_fees'];
																}
															}
													?>
														<tr class="table-warning">
	                                                        <th><input type="hidden" id="organizationId<?php echo $counter;?>" value="<?php echo $function->dataEncryption($rowOrganization['organization_id']);?>"><?php echo $rowOrganization['organization_id'];?></th>
	                                                        <th><?php echo $rowOrganization['organization_name'];?></th>
	                                                        <th><?php echo $rowOrganization['first_name']." ".$rowOrganization['middle_name']." ".$rowOrganization['last_name'];?></th>
	                                                        <th> 
                                                        	<?php 
                                                        		if($_SESSION['userDataLenstaxCrm']['user_role']==1 && $nextMonthDateArr[0]==$selectYear && $nextMonthDateArr[1]==$selectMonth)
                                                        		{
                                                			?>
                                                				<input type="number" value="<?php echo $targetAmountAdmin;?>" size="20" placeholder="Target Amount" id="targetAmountAdmin<?php echo $counter;?>" onchange="updateTargetAmountAdmin(<?php echo $counter;?>);">
                                                			<?php
                                                        		}
                                                        		else
                                                        		{
                                                        			echo $targetAmountAdmin;
                                                        		}
                                                        	?>
                                                        	</th> 
                                                        	<th>
                                                        	<?php 
                                                        		if($nextMonthDateArr[0]==$selectYear && $nextMonthDateArr[1]==$selectMonth)
                                                        		{
                                                			?>
                                                				<input type="number" value="<?php echo $targetAmountUser;?>" size="20" placeholder="Target Amount" id="targetAmountEmployee<?php echo $counter;?>" onchange="updateTargetAmountEmployee(<?php echo $counter;?>);">
                                                			<?php
                                                        		}
                                                        		else
                                                        		{
                                                        			echo $targetAmountUser;
                                                        		}
                                                        	?>
                                                        	</th>
                                                        	<th><?php echo number_format($achivementAmountUser,2,".","");?></th>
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
	                                                        <th id="totalTargetAmountAdmin"></th>
	                                                        <th id="totalTargetAmountEmployee"></th>
	                                                        <th></th>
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
			function updateTargetAmountAdmin(x) 
			{
				organizationId = document.getElementById("organizationId"+x).value;
				targetAmountAdmin = document.getElementById("targetAmountAdmin"+x).value;
				
				if(organizationId=="")
				{
					alert("Error In Organization Id.");
					return;
				}
				else if(targetAmountAdmin=="" || targetAmountAdmin<0)
				{
					alert("Please Provide Correct Target Amount.");
					return;
				}
				else
				{
					var datastring="targetAmountAdmin="+targetAmountAdmin+"&role=updateTargetAmountAdmin&organizationId="+organizationId;
					$.ajax({
						url: "backendFilesFolders/updateTargetAmountBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Target Has Been Reset Successfully.");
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
			function updateTargetAmountEmployee(x) 
			{
				organizationId = document.getElementById("organizationId"+x).value;
				targetAmountEmployee = document.getElementById("targetAmountEmployee"+x).value;
				
				if(organizationId=="")
				{
					alert("Error In Organization Id.");
					return;
				}
				else if(targetAmountEmployee=="" || targetAmountEmployee<0)
				{
					alert("Please Provide Correct Target Amount.");
					return;
				}
				else
				{
					var datastring="targetAmountEmployee="+targetAmountEmployee+"&role=updateTargetAmountEmployee&organizationId="+organizationId;
					$.ajax({
						url: "backendFilesFolders/updateTargetAmountBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Target Has Been Reset Successfully.");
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
?> 