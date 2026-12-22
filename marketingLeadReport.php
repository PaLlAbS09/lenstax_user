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
       	$mainPageName = "Marketing Lead Report";
		$subPageName = "Marketing Lead Report";

		$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
		$rowUser = mysqli_fetch_array($selectUser);

		$fullName = $rowUser['first_name']." ".$rowUser['last_name'];
?>	
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title><?php echo $subPageName;?> | Lenstax</title>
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
		<style>
		  .ajax-result {
			position: absolute;
			top: 60px;
			left: 0;
			/* transform: translate(7%, 69%); */
			z-index: 3;
			min-height: 125px;
			max-height: 500px;
			overflow-y: scroll;
			min-width: 178px;
		  }
		  .list-group-item {
		  	border: 0;
		  }
		  body.glass-dark-mode .btn-secondary {
			background-color: #101622 !important;
		  }
		</style>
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
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12"> 
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Marketng Lead Report of <b class="text-info"><?php echo $fullName;?></b></h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped dataex-html5-selectors"> 
													<thead>
														<tr>
															<th>DM Name</th>													
															<th>Total Number of Marketing Lead</th>
															<th>Total Number of Pending Marketing Lead</th>
															<th>Total Number of Process Marketing Lead</th>
															<th>Total Number of Positive Marketing Lead</th>
															<th>Total Number of Negative Marketing Lead</th>
															<th>Total Number of Data which are Assigned to other DM</th>
															<th>Total Number of Assigned Expert Lead</th>
															<th>Total Number of Proceed to Customer Marketing Lead</th>  
															<th>Total Number of Today Need To Call</th>
															<th>Total Number of Today Schedule for Appointment</th>
														</tr>
													</thead>
													<tbody>
													<?php 
														$counter = 1;
														
														if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7" || $_SESSION['userDataLenstaxCrm']['user_role']=="11")  
														{
															$selectDm = mysqli_query($conn,"select * from user_table where status = 'ACTIVE' and user_id not in ('1000001')");
														}
														else
														{
															$selectDm = mysqli_query($conn,"select * from user_table where user_id = '".$_SESSION['userDataLenstaxCrm']['user_id']."' and status = 'ACTIVE'");
															// $selectMarketingUser = mysqli_query($conn,"select * from user_maketing_table where parent_id='".$_SESSION['userDataLenstaxCrm']['user_id']."' order by full_name asc");
														}
														while($rowDm = mysqli_fetch_array($selectDm))														
														{
															$userFullName=$rowDm['first_name']." ".$rowDm['last_name'];
															
															
																$totalNumberMarketingData =mysqli_num_rows(mysqli_query($conn,"select * from marketing_details_data where dm_approval='1' and dm_id ='".$rowDm['user_id']."'"));
																$totalNumberPendingMarketingData =mysqli_num_rows(mysqli_query($conn,"select * from marketing_details_data where dm_approval='1' and status='0' and dm_id ='".$rowDm['user_id']."'"));
																$totalNumberProcessMarketingData =mysqli_num_rows(mysqli_query($conn,"select * from marketing_details_data where dm_approval='1' and status='4' and dm_id ='".$rowDm['user_id']."'"));
																$totalNumberPositiveMarketingData =mysqli_num_rows(mysqli_query($conn,"select * from marketing_details_data where dm_approval='1' and status='1' and dm_id ='".$rowDm['user_id']."'"));
																$totalNumberNegativeMarketingData =mysqli_num_rows(mysqli_query($conn,"select * from marketing_details_data where dm_approval='1' and status='2' and dm_id ='".$rowDm['user_id']."'"));
																$totalNumberAssignToOtherDMData =mysqli_num_rows(mysqli_query($conn,"select * from marketing_details_data where dm_approval='1' and assign_expert!='".$rowDm['user_id']."' and dm_id ='".$rowDm['user_id']."'"));
																$totalNumberAssignToExpertData =mysqli_num_rows(mysqli_query($conn,"select * from marketing_details_data where dm_approval='1' and assign_expert ='".$rowDm['user_id']."'"));
																$totalNumberProceedtoCustomerMarketingData =mysqli_num_rows(mysqli_query($conn,"select * from marketing_details_data where dm_approval='1' and status='3' and dm_id ='".$rowDm['user_id']."'"));
																$totalNumberTodayNeedtoCall =mysqli_num_rows(mysqli_query($conn,"select * from marketing_details_data where day_need_to_call='".date('Y-m-d')."' and dm_approval='1' and dm_id ='".$rowDm['user_id']."'"));
																$totalNumberTodayscheduled =mysqli_num_rows(mysqli_query($conn,"select * from marketing_details_data where schedule_for_appointment='".date('Y-m-d')."' and dm_approval='1' and dm_id ='".$rowDm['user_id']."'"));
													?>
		                                				<tr>
	                                                		<th>
	                                                			<?php echo $userFullName;?>
	                                                			<input type="hidden" id="userIdPending<?php echo $counter;?>" value="<?php echo $function->dataEncryption($rowDm['user_id']);?>">
	                                                		</th>
	                                					<?php
		                                					if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7" || $_SESSION['userDataLenstaxCrm']['user_role']=="11")
		                                                	{
                                                		?>
			                                                	<th><a href="#" onclick="openFilterModal(<?php echo $counter;?>)"><?php echo $totalNumberMarketingData;?></a></th>
			                                            <?php
                                                			}
                                                			else
                                                			{
                                                		?>
                                                				<th><a href="listMarketingDataMarketingStaffWise?id=<?php echo $function->dataEncryption($rowDm['user_id']);?>" target="_blank"><?php echo $totalNumberMarketingData;?></a></th>
                                                		<?php
                                                			}
	                                                	?>

		                                                	<th><a href="listMarketingPendingData?id=<?php echo $function->dataEncryption($rowDm['user_id']);?>" target="_blank"><?php echo $totalNumberPendingMarketingData;?></a></th>
		                                                	<th><a href="listMarketingProcessData?id=<?php echo $function->dataEncryption($rowDm['user_id']);?>" target="_blank"><?php echo $totalNumberProcessMarketingData;?></a></th>                                              	
		                                                	<th><a href="listMarketingPositiveData?id=<?php echo $function->dataEncryption($rowDm['user_id']);?>" target="_blank"><?php echo $totalNumberPositiveMarketingData;?></a></th>                                              	
		                                                	<th><a href="listMarketingNegativeData?id=<?php echo $function->dataEncryption($rowDm['user_id']);?>" target="_blank"><?php echo $totalNumberNegativeMarketingData;?></a></th>                                              	
		                                                	<th><a href="listAssignedToOtherDMData?id=<?php echo $function->dataEncryption($rowDm['user_id']);?>" target="_blank"><?php echo $totalNumberAssignToOtherDMData;?></a></th>                                              	
		                                                	<th><a href="listAssignedExpertData?id=<?php echo $function->dataEncryption($rowDm['user_id']);?>" target="_blank"><?php echo $totalNumberAssignToExpertData;?></a></th>                                              	
		                                                	<th><a href="listMarketingProceedtoCustomerData?id=<?php echo $function->dataEncryption($rowDm['user_id']);?>" target="_blank"><?php echo $totalNumberProceedtoCustomerMarketingData;?></a></th>                                              	
		                                                	<th><a href="listMarketingDataTodayNeedToCall?id=<?php echo $function->dataEncryption($rowDm['user_id']);?>" target="_blank"><?php echo $totalNumberTodayNeedtoCall;?></a></th>                                              	
		                                                	<th><a href="listMarketingDataTodayScheduled?id=<?php echo $function->dataEncryption($rowDm['user_id']);?>" target="_blank"><?php echo $totalNumberTodayscheduled;?></a></th>                                              	
			                                            </tr>
			                                        <?php
			                                        		$counter ++;
			                                        		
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
						<div class="modal fade" id="exampleModalPending" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalScrollableTitle">Pending Lead Details</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <script type="text/javascript">
                            	function openFilterModal(x)
                            	{
                            		$('#exampleModalPendingFilter').modal('show');
                            		document.getElementById("userIdPendingFilter").value=document.getElementById("userIdPending"+x).value;
                            	}
                            </script>
							<div class="modal fade" id="exampleModalPendingFilter" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalScrollableTitle">Filter Lead Details</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                        	<form class="form form-horizontal">
                                        		<input type="hidden" id="userIdPendingFilter">
	                                            <div class="form-body">
	                                            	<div class="row">
	                                                    <div class="col-6">
	                                                        <div class="form-group row">
	                                                            <div class="col-md-4">
	                                                                <span>Lead Status</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="statusIdPendingFilter" id="statusIdPendingFilter" class="form-control" onchange="getMarketingFilterDetails();">
																		<option value="">Select Status</option>
																		<option value="5">All</option>
																		<option value="0">Pending</option>
																		<option value="4">Process</option>
																		<option value="1">Positive</option>
																		<option value="2">Negetive</option>
																		<option value="3">Proceed To Customer</option>
																	</select>
	                                                            </div>
	                                                        </div>
	                                                    </div>
	                                                    <div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Marketing Staff</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select name="marketingEmployeeFilter" id="marketingEmployeeFilter" class="form-control" onchange="getMarketingFilterDetails()">
																			<option value="">-- Select Marketing Staff --</option>
																		<?php
																			$selectEmployee = mysqli_query($conn,"select * from user_maketing_table where status='1' order by full_name");
																			while($rowEmployee = mysqli_fetch_array($selectEmployee))
																			{
																		?>
																			<option value="<?php echo $rowEmployee['user_id'];?>"><?php echo $rowEmployee['full_name'];?></option>
																		<?php
																			}
																		?>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-user"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
	                                                </div>
                                                    <hr>
                                                    <div class="row">
														<div class="col-6" id="assignLeadDetailsDiv">
															<div class="form-group row">
																<div class="col-md-6">
																	<span>Assign Lead Details</span>
																</div>
																<div class="col-md-6">
																	<div class="position-relative has-icon-left" id="assignLeadDetailsInnerHtmlDiv">
																		
																	</div>
																</div>
															</div>
														</div>
                                                    </div>
                                                    <hr>
                                                    <div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Transfer To</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select name="transferToUserPendingFilter" id="transferToUserPendingFilter" class="form-control">
																			<option value="">-- Select Transfer To --</option>
																		<?php
																			$resultManager = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('1000029','1000076','1000089','1000115','1000123') order by first_name asc");
																			while($rowManager = mysqli_fetch_array($resultManager))
																			{
																		?>
																			<option value="<?php echo $rowManager['user_id'];?>"><?php echo $rowManager['first_name']." ".$rowManager['last_name'];?></option>
																		<?php
																			}
																		?>
																		</select>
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
																	<span>Limit</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" id="numberLimitPendingFilter" class="form-control" name="numberLimitPendingFilter" placeholder="Limit">
																		<div class="form-control-position">
																			<i class="feather icon-at-help-circle"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
	                                                    <div class="col-md-6 offset-md-5">
	                                                        <button type="button" class="btn btn-primary mr-1 mb-1" onclick="pendingLeadDetailsTransferPending();">Transfer</button>
	                                                    </div>
	                                                </div>
                                                    <hr>
	                                            </div>
	                                        </form>
                                        </div>
                                        <script type="text/javascript">
                                        	function getMarketingFilterDetails()
											{
												userIdPendingFilter = document.getElementById("userIdPendingFilter").value;
												statusIdPendingFilter = document.getElementById("statusIdPendingFilter").value;
												marketingEmployeeFilter = document.getElementById("marketingEmployeeFilter").value;

												if(statusIdPendingFilter!="")
												{
													var datastring = "statusIdPendingFilter="+statusIdPendingFilter+"&userIdPendingFilter="+userIdPendingFilter+"&marketingEmployeeFilter="+marketingEmployeeFilter+"&role=getMarketingFilterDetails";
													$.ajax({
														type: 'POST',
														url: 'backendFilesFolders/getMarketingLeadDetails',
														data: datastring,
														success: function (result)
														{
															document.getElementById("assignLeadDetailsInnerHtmlDiv").innerHTML = result;
														}
													});
												}
											}
                                        	function pendingLeadDetailsTransferPending()
											{
												userIdPendingFilter = document.getElementById("userIdPendingFilter").value;
												statusIdPendingFilter = document.getElementById("statusIdPendingFilter").value;
												numberLimitPendingFilter = document.getElementById("numberLimitPendingFilter").value;
												marketingEmployeeFilter = document.getElementById("marketingEmployeeFilter").value;
												transferToUserPendingFilter = document.getElementById("transferToUserPendingFilter").value;
												
												if(userIdPendingFilter=="")
												{
													alert("Please Select Some Filter Befor Submit.");
													return;
												}
												else if(transferToUserPendingFilter=="")
												{
													alert("Please Select User For Transfer.");
													return;
												}
												else if(numberLimitPendingFilter<=0)
												{
													alert("Please Provide Limit Grater Then 0.");
													return;
												}
												else
												{
													var datastring = "numberLimitPendingFilter="+numberLimitPendingFilter+"&statusIdPendingFilter="+statusIdPendingFilter+"&marketingEmployeeFilter="+marketingEmployeeFilter+"&transferToUserPendingFilter="+transferToUserPendingFilter+"&userIdPendingFilter="+userIdPendingFilter+"&role=pendingLeadDetailsTransferPending";
													$.ajax({
														type: "POST",
														url: "backendFilesFolders/getMarketingLeadDetails",
														data: datastring,
														success: function(result)
														{
															// alert(result);
															str1=result;
															str1=str1.trim();
															
															if(!(str1.localeCompare("1")))
															{
																alert("Lead Transfer To User Successfully.");
																location.reload();
															}
															else if(!(str1.localeCompare("2")))
															{
																alert("Error In Transfer.");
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
		<script>
			function submitDate()
			{
				document.getElementById("submitButton").style.display = "none";
				
				marketingStaffID=document.getElementById("marketingStaffID").value;
				fromDate=document.getElementById("fromDate").value;
				toDate=document.getElementById("toDate").value;
				
				if(marketingStaffID=="")
				{
					alert("Please Select Marketing Staff Before Submit!!"); 
					document.getElementById("submitButton").style.display = "block";
					return;
				}
				else
				{
					document.getElementById("formId").submit();
				}
			} 
		</script>
	</body>
</html>
<?php
	}
?>