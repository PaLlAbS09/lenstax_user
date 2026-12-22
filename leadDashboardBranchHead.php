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
		$selectBranchHead = mysqli_query($conn,"select * from branch_head_details where branch_head_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
		$rowBranchHead = mysqli_fetch_array($selectBranchHead);

		if($_SESSION['userDataLenstaxCrm']['user_id']==$rowBranchHead['branch_head_id'])
		{
			$selectUser = mysqli_query($conn,"select * from user_table where branch_id='".$rowBranchHead['branch_id']."' and status='ACTIVE'");
			while($rowUser = mysqli_fetch_array($selectUser))
			{
				$mainPageName = "Lead Dashboard";
				$subPageName = "";

				$totalOrganicLeadCount = mysqli_num_rows(mysqli_query($conn,"select * from lead"));
				$unassignedOrganicLeadCount = mysqli_num_rows(mysqli_query($conn,"select * from lead where lead_status='Pending'"));
				$totalLeadCount = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where assign_to='".$rowUser['user_id']."'"));
				$assignedLeadCount = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where assign_to not like ('')"));
				$pendingLeadCount = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where status='Pending' and assign_to='".$rowUser['user_id']."'"));
				$processLeadCount = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where status='Process' and assign_to='".$rowUser['user_id']."'"));
				$positiveLeadCount = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where status='Positive' and assign_to='".$rowUser['user_id']."'"));
				$wrongLeadCount = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where status='Wrong Lead' and assign_to='".$rowUser['user_id']."'"));
				$negetiveLeadCount = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where status='Negetive' and assign_to='".$rowUser['user_id']."'"));
				$proceedToCustomerLeadCount = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where status='Proceed To Customer' and assign_to='".$rowUser['user_id']."'"));

				$totalLead = $pendingLeadCount+$processLeadCount+$positiveLeadCount+$wrongLeadCount+$negetiveLeadCount+$proceedToCustomerLeadCount;
				
				$dataPoints = array( 
					array("label"=>"Pending", "y"=>$pendingLeadCount),
					array("label"=>"Negetive", "y"=>$negetiveLeadCount),
					array("label"=>"Convert To Customer", "y"=>$proceedToCustomerLeadCount),
					array("label"=>"Process", "y"=>$processLeadCount),
					array("label"=>"Wrong", "y"=>$wrongLeadCount),
					array("label"=>"Positive", "y"=>$positiveLeadCount)
				);
			
?> 
<!DOCTYPE html>
	<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Lead Dashboard | Lenxtax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/ag-grid/ag-grid.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/ag-grid/ag-theme-material.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/pages/dashboard-analytics.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/pages/aggrid.css">
		<link rel="stylesheet" type="text/css" href="assets/css/style.css">
		<script>
			/*window.onload = function() {
				var chart = new CanvasJS.Chart("chartContainer", {
					animationEnabled: true,
					title: {
						text: "Total Lead Report"
					},
					subtitles: [{
						text: "This is your performance"
					}],
					data: [{
						type: "pie",
						yValueFormatString: "#,##0",
						indexLabel: "{label} ({y})",
						dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
					}]
				});
				chart.render();
			}*/
		</script> 
	</head>
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
		<?php include 'base/header.php'; ?>
		<?php include 'base/menubar.php'; ?>
		<div class="app-content content">
			<div class="content-overlay"></div>
			<div class="header-navbar-shadow"></div>
			<div class="content-wrapper">
				<div class="content-header row"></div>
				<div class="content-body">
					<!-- Dashboard Analytics Start -->
					<section id="dashboard-analytics">
						<div class="row">
							<div class="col-lg-12 col-md-12 col-sm-12">
								<div class="card bg-analytics text-white">
									<div class="card-content">
										<div class="card-body text-center">
											<img src="https://lenstax.com/auth/app-assets/images/elements/decore-left.png" class="img-left" alt="card-img-left">
											<img src="https://lenstax.com/auth/app-assets/images/elements/decore-right.png" class="img-right" alt="card-img-right">
											<div class="avatar avatar-xl bg-primary shadow mt-0">
												<div class="avatar-content">
													<i class="feather icon-award white font-large-1"></i>
												</div>
											</div>
											<div class="text-center">
												<h1 class="mb-2 text-white">Attention <?php echo $_SESSION['fname']; ?> <?php echo "select * from lead where assign_to='".$rowUser['user_id']."'";?></h1>
												<p class="m-auto w-75">You have <strong><?php echo $pendingLeadCount;?></strong> Pending leads out of <strong><?php echo $assignedLeadCount;?></strong> today. Check your CRM for pending leads.</p>
											</div>
										</div>
									</div>
								</div>
							</div> 
							<div class="col-lg-3 col-sm-3 col-12">
								<div class="card">
									<div class="card-header d-flex align-items-start pb-0">
										<div>
											<h2 class="text-bold-700 mb-0"><?php echo $totalOrganicLeadCount;?></h2>
											<p>Total Organic Lead</p>
										</div>
										<div class="avatar bg-rgba-danger p-50 m-0">
											<div class="avatar-content">
												<i class="feather icon-users text-success font-medium-5"></i>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-3 col-sm-3 col-12">
								<div class="card">
									<div class="card-header d-flex align-items-start pb-0">
										<div>
											<h2 class="text-bold-700 mb-0"><?php echo $unassignedOrganicLeadCount; ?></h2>
											<p>Unalloted Lead</p>
										</div>
										<div class="avatar bg-rgba-primary p-50 m-0">
											<div class="avatar-content">
												<a href="organicLeadList" target="_blank"><i class="feather icon-user text-primary font-medium-5"></i></a>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-3 col-sm-3 col-12">
								<div class="card">
									<div class="card-header d-flex align-items-start pb-0">
										<div>
											<h2 class="text-bold-700 mb-0"><?php echo $totalLeadCount;?></h2>
											<p>Total Lead</p>
										</div>
										<div class="avatar bg-rgba-danger p-50 m-0">
											<div class="avatar-content">
												<i class="feather icon-users text-success font-medium-5"></i>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-3 col-sm-3 col-12">
								<div class="card">
									<div class="card-header d-flex align-items-start pb-0">
										<div>
											<h2 class="text-bold-700 mb-0"><?php echo $totalLeadCount-$assignedLeadCount;?></h2> 
											<p>Unalloted Lead</p>
										</div>
										<div class="avatar bg-rgba-primary p-50 m-0">
											<div class="avatar-content">
												<a href="#" data-toggle="modal" data-target="#exampleModalUnassigned"><i class="feather icon-user text-primary font-medium-5"></i></a>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="modal fade" id="exampleModalUnassigned" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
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
	                                            <div class="form-body">
	                                                <div class="row">
	                                                    <div class="col-6">
	                                                        <div class="form-group row">
	                                                            <div class="col-md-4">
	                                                                <span>District</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="districtIdUnassignedFilter" id="districtIdUnassignedFilter" class="form-control" onchange="getSubLocationDetailsUnassigned();">
																		<option value="">-- Select District --</option>
																	<?php
																		$resultDistrict = mysqli_query($conn,"select * from district_details where state_id='19' order by district_name");
																		while($rowDistrict = mysqli_fetch_array($resultDistrict))
																		{
																	?>
																		<option value="<?php echo $rowDistrict['district_id'];?>"><?php echo $rowDistrict['district_name'];?></option>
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
	                                                                <span>Sub Location</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="subLocationIdUnassignedFilter" id="subLocationIdUnassignedFilter" class="form-control" onchange="getUnassignedLeadDetailsFilter();">
																		<option value="">-- Select Sub Location --</option>
																	
																	</select>
	                                                            </div>
	                                                        </div>
	                                                    </div>
	                                                    <div class="col-6">
	                                                        <div class="form-group row">
	                                                            <div class="col-md-4">
	                                                                <span>Nature Of Business</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="natureOfBusinessIdUnassignedFilter" id="natureOfBusinessIdUnassignedFilter" class="form-control" onchange="getUnassignedLeadDetailsFilter();">
																		<option value="">-- Select Nature Of Business --</option>
																	<?php
																		$resultNB = mysqli_query($conn,"select * from occupation_details order by occupation_name");
																		while($rowNB = mysqli_fetch_array($resultNB))
																		{
																	?>
																		<option value="<?php echo $rowNB['id'];?>"><?php echo $rowNB['occupation_name'];?></option>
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
	                                                                <span>Lead Source</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="leadSourceIdUnassignedFilter" id="leadSourceIdUnassignedFilter" class="form-control" onchange="getUnassignedLeadDetailsFilter();">
																		<option value="">-- Select Lead Source --</option>
																	<?php
																		$resultNB = mysqli_query($conn,"select * from lead_source_details order by lead_source");
																		while($rowNB = mysqli_fetch_array($resultNB))
																		{
																	?>
																		<option value="<?php echo $rowNB['id'];?>"><?php echo $rowNB['lead_source'];?></option>
																	<?php
																		}
																	?>
																	</select>
	                                                            </div>
	                                                        </div>
	                                                    </div>
                                                    </div>
                                                    <hr>
                                                    <div class="row">
														<div class="col-6" id="unassignLeadDetailsDiv">
															<div class="form-group row">
																<div class="col-md-6">
																	<span>Assign Lead Details</span>
																</div>
																<div class="col-md-6">
																	<div class="position-relative has-icon-left" id="unassignLeadDetailsInnerHtmlDiv">
																		
																	</div>
																</div>
															</div>
														</div>
                                                    </div>
                                                    <div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Assign To</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select name="transferToUserUnassignedFilter" id="transferToUserUnassignedFilter" class="form-control">
																			<option value="">-- Select Assign To --</option>
																		<?php
																			$resultManager = mysqli_query($conn,"select * from user_table where status='ACTIVE' order by first_name");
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
																		<input type="number" id="numberLimitUnassignedFilter" class="form-control" name="numberLimitUnassignedFilter" placeholder="Limit">
																		<div class="form-control-position">
																			<i class="feather icon-at-help-circle"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
	                                                    <div class="col-6">
	                                                        <button type="button" class="btn btn-primary mr-1 mb-1" onclick="unassignedLeadDetailsTransfer();">Transfer</button>
	                                                    </div>
	                                                </div>
                                                    <hr>
	                                            </div>
	                                        </form>
                                        </div>
                                        <script type="text/javascript">
											function getSubLocationDetailsUnassigned()
											{
												leadDistrict = document.getElementById("districtIdUnassignedFilter").value;

												if(leadDistrict!="")
												{
													var datastring = "leadDistrict="+leadDistrict;
													$.ajax({
														type: 'POST',
														url: 'backendFilesFolders/getSubLocationDetails',
														data: datastring,
														success: function (result)
														{
															document.getElementById("subLocationIdUnassignedFilter").innerHTML=result;
															getUnassignedLeadDetailsFilter();
														}
													});
												}
											}
                                        	function getUnassignedLeadDetailsFilter()
											{
												districtCondition = document.getElementById("districtIdUnassignedFilter").value;
												subLocationIdUnassignedFilter = document.getElementById("subLocationIdUnassignedFilter").value;
												natureOfBusiness = document.getElementById("natureOfBusinessIdUnassignedFilter").value;
												leadSourceIdUnassignedFilter = document.getElementById("leadSourceIdUnassignedFilter").value;
												
												var datastring = "districtCondition="+districtCondition+"&subLocationIdUnassignedFilter="+subLocationIdUnassignedFilter+"&natureOfBusiness="+natureOfBusiness+"&leadSourceIdUnassignedFilter="+leadSourceIdUnassignedFilter+"&role=getUnassignedLeadDetailsFilter";
												$.ajax({
													type: "POST",
													url: "backendFilesFolders/getLeadDetailsDashboard",
													data: datastring,
													success: function(result)
													{
														document.getElementById("unassignLeadDetailsDiv").style.display = "block";
														document.getElementById("unassignLeadDetailsInnerHtmlDiv").innerHTML = result;
													}
												});
											}
                                        	function unassignedLeadDetailsTransfer()
											{
												transferToUserUnassignedFilter = document.getElementById("transferToUserUnassignedFilter").value;
												numberLimitUnassignedFilter = document.getElementById("numberLimitUnassignedFilter").value;
												districtCondition = document.getElementById("districtIdUnassignedFilter").value;
												subLocationIdUnassignedFilter = document.getElementById("subLocationIdUnassignedFilter").value;
												natureOfBusiness = document.getElementById("natureOfBusinessIdUnassignedFilter").value;
												leadSourceIdUnassignedFilter = document.getElementById("leadSourceIdUnassignedFilter").value;
												
												if(transferToUserUnassignedFilter=="" && numberLimitUnassignedFilter=="" && districtCondition=="" && subLocationIdUnassignedFilter=="" && natureOfBusiness=="" && leadSourceIdUnassignedFilter=="")
												{
													alert("Please Select Some Filter Befor Submit.");
													return;
												}
												else
												{
													var datastring = "numberLimitUnassignedFilter="+numberLimitUnassignedFilter+"&transferToUserUnassignedFilter="+transferToUserUnassignedFilter+"&districtCondition="+districtCondition+"&subLocationIdUnassignedFilter="+subLocationIdUnassignedFilter+"&natureOfBusiness="+natureOfBusiness+"&leadSourceIdUnassignedFilter="+leadSourceIdUnassignedFilter+"&role=unassignedLeadDetailsTransfer";
													$.ajax({
														type: "POST",
														url: "backendFilesFolders/getLeadDetailsDashboard",
														data: datastring,
														success: function(result)
														{
															str1=result;
															str1=str1.trim();
															
															if(!(str1.localeCompare("1")))
															{
																alert("Lead Assigned Successfully.");
																location.reload();
															}
															else if(!(str1.localeCompare("2")))
															{
																alert("Error In Unassigne.");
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
                                        	function pendingLeadDetailsTransferPending()
											{
												userIdPendingFilter = document.getElementById("userIdPendingFilter").value;
												districtCondition = document.getElementById("districtIdPendingFilter").value;
												subLocationIdPendingFilter = document.getElementById("subLocationIdPendingFilter").value;
												natureOfBusiness = document.getElementById("natureOfBusinessIdPendingFilter").value;
												leadSourceIdPendingFilter = document.getElementById("leadSourceIdPendingFilter").value;
												transferToUserPendingFilter = document.getElementById("transferToUserPendingFilter").value;
												numberLimitPendingFilter = document.getElementById("numberLimitPendingFilter").value;
												
												if(userIdPendingFilter=="" && districtCondition=="" && subLocationIdPendingFilter=="" && natureOfBusiness=="" && leadSourceIdPendingFilter=="")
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
													var datastring = "numberLimitPendingFilter="+numberLimitPendingFilter+"&transferToUserPendingFilter="+transferToUserPendingFilter+"&districtCondition="+districtCondition+"&subLocationIdPendingFilter="+subLocationIdPendingFilter+"&natureOfBusiness="+natureOfBusiness+"&leadSourceIdPendingFilter="+leadSourceIdPendingFilter+"&role=pendingLeadDetailsTransferPending&userIdPendingFilter="+userIdPendingFilter;
													$.ajax({
														type: "POST",
														url: "backendFilesFolders/getLeadDetailsDashboard",
														data: datastring,
														success: function(result)
														{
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
                            <!-- function ends -->
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="#" data-toggle="modal" data-target="#exampleModalAssigned"><i class="feather icon-user text-danger font-medium-5"></i></a>
												</div>
											</div>
											<h2 class="text-bold-700">
											<?php
												echo $assignedLeadCount;
											?>
											</h2>
											<p class="mb-0 line-ellipsis">Assigned</p>
										</div>
										<div class="modal fade" id="exampleModalAssigned" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalScrollableTitle">Assigned Lead Details</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                    	<div class="table-responsive">
						                                    <table class="table table-bordered mb-0">
						                                        <thead>
						                                            <tr>
						                                                <th>User Name</th>
						                                                <th>Assigned Lead</th>
						                                                <th>Pending Lead</th>
						                                                <th>Processed Lead</th>
						                                                <th>Positive Lead</th>
						                                                <th>Wrong Lead</th>
						                                                <th>Negetive Lead</th>
						                                                <th>Closed Leads</th>
						                                            </tr>
						                                        </thead>
						                                        <tbody>
					                                        	<?php
					                                        		$selectUserDetails = mysqli_query($conn,"select * from user_table where status='ACTIVE' order by first_name asc");
					                                        		while($rowUserDetails = mysqli_fetch_array($selectUserDetails)) 
					                                        		{
					                                        			$assignedLeadCountUser = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where assign_to='".$rowUserDetails['user_id']."'"));
					                                        			if($assignedLeadCountUser>0)
					                                        			{
					                                        				$pendingLeadCountAssignedUser = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where status='Pending' and assign_to='".$rowUserDetails['user_id']."'"));
																			$processLeadCountAssignedUser = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where status='Process' and assign_to='".$rowUserDetails['user_id']."'"));
																			$positiveLeadCountAssignedUser = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where status='Positive' and assign_to='".$rowUserDetails['user_id']."'"));
																			$wrongLeadCountAssignedUser = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where status='Wrong Lead' and assign_to='".$rowUserDetails['user_id']."'"));
																			$negetiveLeadCountAssignedUser = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where status='Negetive' and assign_to='".$rowUserDetails['user_id']."'"));
																			$proceedToCustomerLeadCountAssignedUser = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where status='Proceed To Customer' and assign_to='".$rowUserDetails['user_id']."'"));
					                                        	?>
						                                            <tr>
						                                                <th scope="row"><?php echo $rowUserDetails['first_name']." ".$rowUserDetails['middle_name']." ".$rowUserDetails['last_name'];?></th>
						                                                <td><a href="leadDashboardReport?value=Assign Leads&id=<?php echo $function->dataEncryption($rowUserDetails['user_id']);?>" target="_blank"><?php echo $assignedLeadCountUser;?></a></td>
						                                                <td><a href="leadDashboardReport?value=Pending Leads&id=<?php echo $function->dataEncryption($rowUserDetails['user_id']);?>" target="_blank"><?php echo $pendingLeadCountAssignedUser;?></a></td>
						                                                <td><a href="leadDashboardReport?value=Process&id=<?php echo $function->dataEncryption($rowUserDetails['user_id']);?>" target="_blank"><?php echo $processLeadCountAssignedUser;?></a></td>
						                                                <td><a href="leadDashboardReport?value=Positive&id=<?php echo $function->dataEncryption($rowUserDetails['user_id']);?>" target="_blank"><?php echo $positiveLeadCountAssignedUser;?></a></td>
						                                                <td><a href="leadDashboardReport?value=Wrong Lead&id=<?php echo $function->dataEncryption($rowUserDetails['user_id']);?>" target="_blank"><?php echo $wrongLeadCountAssignedUser;?></a></td>
						                                                <td><a href="leadDashboardReport?value=Negetive&id=<?php echo $function->dataEncryption($rowUserDetails['user_id']);?>" target="_blank"><?php echo $negetiveLeadCountAssignedUser;?></a></td>
						                                                <td><a href="leadDashboardReport?value=Closed Leads&id=<?php echo $function->dataEncryption($rowUserDetails['user_id']);?>" target="_blank"><?php echo $proceedToCustomerLeadCountAssignedUser;?></a></td>
						                                            </tr>
					                                            <?php
					                                        			}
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
								</div>
							</div>
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="#" data-toggle="modal" data-target="#exampleModalPending"><i class="feather icon-phone-call text-success font-medium-5"></i></a>
												</div>
											</div>
											<h2 class="text-bold-700">
											<?php
												echo $pendingLeadCount;
											?>
											</h2>
											<p class="mb-0 line-ellipsis">Pending</p>
										</div>
									</div>
								</div>
							</div>
							<div class="modal fade" id="exampleModalPending" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalScrollableTitle">Assigned Lead Details</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                        	<div class="table-responsive">
			                                    <table class="table table-bordered mb-0">
			                                        <thead>
			                                            <tr>
			                                                <th>User Name</th>
			                                                <th>Number Of Lead</th>
			                                                <th></th>
			                                            </tr>
			                                        </thead>
			                                        <tbody> 
		                                        	<?php
		                                        		$counter = 1;
		                                        		$selectUserDetails = mysqli_query($conn,"select * from user_table where status='ACTIVE' order by first_name asc");
		                                        		while($rowUserDetails = mysqli_fetch_array($selectUserDetails))
		                                        		{
		                                        			$assignedLeadCountUser = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where assign_to='".$rowUserDetails['user_id']."' and status='Pending'"));
		                                        			if($assignedLeadCountUser>0)
		                                        			{
		                                        	?>
			                                            <tr>
			                                                <th scope="row"><a href="leadDashboardReport?value=Pending Leads&id=<?php echo $function->dataEncryption($rowUserDetails['user_id']);?>" target="_blank"><?php echo $rowUserDetails['first_name']." ".$rowUserDetails['middle_name']." ".$rowUserDetails['last_name'];?></a></th>
			                                                <td><?php echo $assignedLeadCountUser;?><input type="hidden" id="userIdPending<?php echo $counter;?>" value="<?php echo $function->dataEncryption($rowUserDetails['user_id']);?>"></td>
			                                                <td><input type="button" class="btn btn-success" value="Action" onclick="openFilterModal(<?php echo $counter;?>);"></td>
			                                            </tr>
		                                            <?php
		                                            			$counter++;
		                                        			}
		                                        		}
		                                            ?>
			                                        </tbody>
			                                    </table>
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
	                                                                <span>District</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="districtIdPendingFilter" id="districtIdPendingFilter" class="form-control" onchange="getSubLocationDetails();">
																		<option value="">-- Select District --</option>
																	<?php
																		$resultDistrict = mysqli_query($conn,"select * from district_details where state_id='19' order by district_name");
																		while($rowDistrict = mysqli_fetch_array($resultDistrict))
																		{
																	?>
																		<option value="<?php echo $rowDistrict['district_id'];?>"><?php echo $rowDistrict['district_name'];?></option>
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
	                                                                <span>Sub Location</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="subLocationIdPendingFilter" id="subLocationIdPendingFilter" class="form-control" onchange="getPendingLeadDetailsFilter();">
																		<option value="">-- Select Sub Location --</option>
																	</select>
	                                                            </div>
	                                                        </div>
	                                                    </div>
	                                                    <div class="col-6">
	                                                        <div class="form-group row">
	                                                            <div class="col-md-4">
	                                                                <span>Nature Of Business</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="natureOfBusinessIdPendingFilter" id="natureOfBusinessIdPendingFilter" class="form-control" onchange="getPendingLeadDetailsFilter();">
																		<option value="">-- Select Nature Of Business --</option>
																	<?php
																		$resultNB = mysqli_query($conn,"select * from occupation_details order by occupation_name");
																		while($rowNB = mysqli_fetch_array($resultNB))
																		{
																	?>
																		<option value="<?php echo $rowNB['id'];?>"><?php echo $rowNB['occupation_name'];?></option>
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
	                                                                <span>Lead Source</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="leadSourceIdPendingFilter" id="leadSourceIdPendingFilter" class="form-control" onchange="getPendingLeadDetailsFilter();">
																		<option value="">-- Select Lead Source --</option>
																	<?php
																		$resultNB = mysqli_query($conn,"select * from lead_source_details order by lead_source");
																		while($rowNB = mysqli_fetch_array($resultNB))
																		{
																	?>
																		<option value="<?php echo $rowNB['id'];?>"><?php echo $rowNB['lead_source'];?></option>
																	<?php
																		}
																	?>
																	</select>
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
	                                                    <div class="col-6">
	                                                        <button type="button" class="btn btn-outline-warning mr-1 mb-1" onclick="pendingLeadDetailsView();">View</button>
	                                                        <button type="button" class="btn btn-danger mr-1 mb-1" onclick="pendingLeadDetailsTransferUnassign();">Back To Unassign</button>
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
																			$resultManager = mysqli_query($conn,"select * from user_table where status='ACTIVE' order by first_name");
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
	                                                    <div class="col-6">
	                                                        <button type="button" class="btn btn-primary mr-1 mb-1" onclick="pendingLeadDetailsTransferPending();">Transfer</button>
	                                                    </div>
	                                                </div>
                                                    <hr>
	                                            </div>
	                                        </form>
                                        </div>
                                        <script type="text/javascript">
											function getSubLocationDetails()
											{
												leadDistrict = document.getElementById("districtIdPendingFilter").value;

												if(leadDistrict!="")
												{
													var datastring = "leadDistrict="+leadDistrict;
													$.ajax({
														type: 'POST',
														url: 'backendFilesFolders/getSubLocationDetails',
														data: datastring,
														success: function (result)
														{
															document.getElementById("subLocationIdPendingFilter").innerHTML=result;
															getPendingLeadDetailsFilter();
														}
													});
												}
											}
                                        	function getPendingLeadDetailsFilter()
											{
												userIdPendingFilter = document.getElementById("userIdPendingFilter").value;
												districtCondition = document.getElementById("districtIdPendingFilter").value;
												subLocationIdPendingFilter = document.getElementById("subLocationIdPendingFilter").value;
												natureOfBusiness = document.getElementById("natureOfBusinessIdPendingFilter").value;
												leadSourceIdPendingFilter = document.getElementById("leadSourceIdPendingFilter").value;
												
												var datastring = "districtCondition="+districtCondition+"&subLocationIdPendingFilter="+subLocationIdPendingFilter+"&natureOfBusiness="+natureOfBusiness+"&leadSourceIdPendingFilter="+leadSourceIdPendingFilter+"&role=getPendingLeadDetailsFilter&userIdPendingFilter="+userIdPendingFilter;
												$.ajax({
													type: "POST",
													url: "backendFilesFolders/getLeadDetailsDashboard",
													data: datastring,
													success: function(result)
													{
														document.getElementById("assignLeadDetailsDiv").style.display = "block";
														document.getElementById("assignLeadDetailsInnerHtmlDiv").innerHTML = result;
													}
												});
											}
                                        	function pendingLeadDetailsView()
											{
												userIdPendingFilter = document.getElementById("userIdPendingFilter").value;
												districtCondition = document.getElementById("districtIdPendingFilter").value;
												subLocationIdPendingFilter = document.getElementById("subLocationIdPendingFilter").value;
												natureOfBusiness = document.getElementById("natureOfBusinessIdPendingFilter").value;
												leadSourceIdPendingFilter = document.getElementById("leadSourceIdPendingFilter").value;
												
												if(userIdPendingFilter=="" && districtCondition=="" && subLocationIdPendingFilter=="" && natureOfBusiness=="" && leadSourceIdPendingFilter=="")
												{
													alert("Please Select Some Filter Befor Submit.");
													return;
												}
												else
												{
													window.open("pendingLeadDetailsView?districtCondition="+districtCondition+"&subLocationIdPendingFilter="+subLocationIdPendingFilter+"&natureOfBusiness="+natureOfBusiness+"&leadSourceIdPendingFilter="+leadSourceIdPendingFilter+"&userIdPendingFilter="+userIdPendingFilter, '_blank');
												}
											}
                                        	function pendingLeadDetailsTransferUnassign()
											{
												userIdPendingFilter = document.getElementById("userIdPendingFilter").value;
												districtCondition = document.getElementById("districtIdPendingFilter").value;
												subLocationIdPendingFilter = document.getElementById("subLocationIdPendingFilter").value;
												natureOfBusiness = document.getElementById("natureOfBusinessIdPendingFilter").value;
												leadSourceIdPendingFilter = document.getElementById("leadSourceIdPendingFilter").value;
												
												if(userIdPendingFilter=="" && districtCondition=="" && subLocationIdPendingFilter=="" && natureOfBusiness=="" && leadSourceIdPendingFilter=="")
												{
													alert("Please Select Some Filter Befor Submit.");
													return;
												}
												else
												{
													var datastring = "numberLimitPendingFilter="+numberLimitPendingFilter+"&transferToUserPendingFilter="+transferToUserPendingFilter+"&districtCondition="+districtCondition+"&subLocationIdPendingFilter="+subLocationIdPendingFilter+"&natureOfBusiness="+natureOfBusiness+"&leadSourceIdPendingFilter="+leadSourceIdPendingFilter+"&role=pendingLeadDetailsTransferUnassign&userIdPendingFilter="+userIdPendingFilter;
													$.ajax({
														type: "POST",
														url: "backendFilesFolders/getLeadDetailsDashboard",
														data: datastring,
														success: function(result)
														{
															str1=result;
															str1=str1.trim();
															
															if(!(str1.localeCompare("1")))
															{
																alert("Lead Unassigned Successfully.");
																location.reload();
															}
															else if(!(str1.localeCompare("2")))
															{
																alert("Error In Unassigne.");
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
                                        	function pendingLeadDetailsTransferPending()
											{
												userIdPendingFilter = document.getElementById("userIdPendingFilter").value;
												districtCondition = document.getElementById("districtIdPendingFilter").value;
												subLocationIdPendingFilter = document.getElementById("subLocationIdPendingFilter").value;
												natureOfBusiness = document.getElementById("natureOfBusinessIdPendingFilter").value;
												leadSourceIdPendingFilter = document.getElementById("leadSourceIdPendingFilter").value;
												transferToUserPendingFilter = document.getElementById("transferToUserPendingFilter").value;
												numberLimitPendingFilter = document.getElementById("numberLimitPendingFilter").value;
												
												if(userIdPendingFilter=="" && districtCondition=="" && subLocationIdPendingFilter=="" && natureOfBusiness=="" && leadSourceIdPendingFilter=="")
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
													var datastring = "numberLimitPendingFilter="+numberLimitPendingFilter+"&transferToUserPendingFilter="+transferToUserPendingFilter+"&districtCondition="+districtCondition+"&subLocationIdPendingFilter="+subLocationIdPendingFilter+"&natureOfBusiness="+natureOfBusiness+"&leadSourceIdPendingFilter="+leadSourceIdPendingFilter+"&role=pendingLeadDetailsTransferPending&userIdPendingFilter="+userIdPendingFilter;
													$.ajax({
														type: "POST",
														url: "backendFilesFolders/getLeadDetailsDashboard",
														data: datastring,
														success: function(result)
														{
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
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="#" data-toggle="modal" data-target="#exampleModalProcessed"><i class="feather icon-phone text-danger font-medium-5"></i></a>
												</div>
											</div>
											<h2 class="text-bold-700"><?php echo $processLeadCount;?></h2>
											<p class="mb-0 line-ellipsis">Processed</p>
										</div>
									</div>
								</div>
							</div>
							<div class="modal fade" id="exampleModalProcessed" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalScrollableTitle">Assigned Lead Details</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                        	<div class="table-responsive">
			                                    <table class="table table-bordered mb-0">
			                                        <thead>
			                                            <tr>
			                                                <th>User Name</th>
			                                                <th>Number Of Lead</th>
			                                                <th></th>
			                                            </tr>
			                                        </thead>
			                                        <tbody> 
		                                        	<?php
		                                        		$counter = 1;
		                                        		$selectUserDetailsProcess = mysqli_query($conn,"select user_table.user_id,user_table.first_name,user_table.middle_name,user_table.last_name,COUNT(new_lead.lead_id) as leadCount from user_table join new_lead on new_lead.assign_to=user_table.user_id where user_table.status='ACTIVE' and new_lead.status='Process' group by user_table.user_id");
		                                        		while($rowUserDetailsProcess = mysqli_fetch_array($selectUserDetailsProcess))
		                                        		{
		                                        	?>
			                                            <tr>
			                                                <th scope="row"><a href="leadDashboardReport?value=Process&id=<?php echo $function->dataEncryption($rowUserDetailsProcess['user_id']);?>" target="_blank"><?php echo $rowUserDetailsProcess['first_name']." ".$rowUserDetailsProcess['middle_name']." ".$rowUserDetailsProcess['last_name'];?></a></th>
			                                                <td><?php echo $rowUserDetailsProcess['leadCount'];?><input type="hidden" id="userIdProcess<?php echo $counter;?>" value="<?php echo $function->dataEncryption($rowUserDetailsProcess['user_id']);?>"></td>
			                                                <td><input type="button" class="btn btn-success" value="Action" onclick="openFilterModalProcess(<?php echo $counter;?>);"></td>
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
                            <script type="text/javascript">
                            	function openFilterModalProcess(x)
                            	{
                            		$('#exampleModalProcessFilter').modal('show');
                            		document.getElementById("userIdProcessFilter").value=document.getElementById("userIdProcess"+x).value;
                            	}
                            </script>
							<div class="modal fade" id="exampleModalProcessFilter" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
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
                                        		<input type="hidden" id="userIdProcessFilter">
	                                            <div class="form-body">
	                                                <div class="row">
	                                                    <div class="col-6">
	                                                        <div class="form-group row">
	                                                            <div class="col-md-4">
	                                                                <span>District</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="districtIdProcessFilter" id="districtIdProcessFilter" class="form-control" onchange="getSubLocationDetailsProcess();">
																		<option value="">-- Select District --</option>
																	<?php
																		$resultDistrict = mysqli_query($conn,"select * from district_details where state_id='19' order by district_name");
																		while($rowDistrict = mysqli_fetch_array($resultDistrict))
																		{
																	?>
																		<option value="<?php echo $rowDistrict['district_id'];?>"><?php echo $rowDistrict['district_name'];?></option>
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
	                                                                <span>Sub Location</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="subLocationIdProcessFilter" id="subLocationIdProcessFilter" class="form-control" onchange="getProcessLeadDetailsFilter();">
																		<option value="">-- Select Sub Location --</option>
																	
																	</select>
	                                                            </div>
	                                                        </div>
	                                                    </div>
	                                                    <div class="col-6">
	                                                        <div class="form-group row">
	                                                            <div class="col-md-4">
	                                                                <span>Nature Of Business</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="natureOfBusinessIdProcessFilter" id="natureOfBusinessIdProcessFilter" class="form-control" onchange="getProcessLeadDetailsFilter();">
																		<option value="">-- Select Nature Of Business --</option>
																	<?php
																		$resultNB = mysqli_query($conn,"select * from occupation_details order by occupation_name");
																		while($rowNB = mysqli_fetch_array($resultNB))
																		{
																	?>
																		<option value="<?php echo $rowNB['id'];?>"><?php echo $rowNB['occupation_name'];?></option>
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
	                                                                <span>Lead Source</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="leadSourceIdProcessFilter" id="leadSourceIdProcessFilter" class="form-control" onchange="getProcessLeadDetailsFilter();">
																		<option value="">-- Select Lead Source --</option>
																	<?php
																		$resultNB = mysqli_query($conn,"select * from lead_source_details order by lead_source");
																		while($rowNB = mysqli_fetch_array($resultNB))
																		{
																	?>
																		<option value="<?php echo $rowNB['id'];?>"><?php echo $rowNB['lead_source'];?></option>
																	<?php
																		}
																	?>
																	</select>
	                                                            </div>
	                                                        </div>
	                                                    </div>
                                                    </div>
                                                    <hr>
                                                    <div class="row">
														<div class="col-6" id="assignLeadDetailsDivProcess">
															<div class="form-group row">
																<div class="col-md-6">
																	<span>Assign Lead Details</span>
																</div>
																<div class="col-md-6">
																	<div class="position-relative has-icon-left" id="assignLeadProcessDetailsInnerHtmlDiv">
																		
																	</div>
																</div>
															</div>
														</div>
	                                                    <div class="col-6">
	                                                        <button type="button" class="btn btn-outline-warning mr-1 mb-1" onclick="processLeadDetailsView();">View</button>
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
																		<select name="transferToUserProcessFilter" id="transferToUserProcessFilter" class="form-control">
																			<option value="">-- Select Transfer To --</option>
																		<?php
																			$resultManager = mysqli_query($conn,"select * from user_table where status='ACTIVE' order by first_name");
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
																		<input type="number" id="numberLimitProcessFilter" class="form-control" name="numberLimitProcessFilter" placeholder="Limit">
																		<div class="form-control-position">
																			<i class="feather icon-at-help-circle"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
	                                                    <div class="col-6">
	                                                        <button type="button" class="btn btn-primary mr-1 mb-1" onclick="processLeadDetailsTransferProcess();">Transfer</button>
	                                                    </div>
	                                                </div>
                                                    <hr>
	                                            </div>
	                                        </form>
                                        </div>
                                        <script type="text/javascript">
											function getSubLocationDetailsProcess()
											{
												leadDistrict = document.getElementById("districtIdProcessFilter").value;

												if(leadDistrict!="")
												{
													var datastring = "leadDistrict="+leadDistrict;
													$.ajax({
														type: 'POST',
														url: 'backendFilesFolders/getSubLocationDetails',
														data: datastring,
														success: function (result)
														{
															document.getElementById("subLocationIdProcessFilter").innerHTML=result;
															getProcessLeadDetailsFilter();
														}
													});
												}
											}
                                        	function getProcessLeadDetailsFilter()
											{
												userIdProcessFilter = document.getElementById("userIdProcessFilter").value;
												districtCondition = document.getElementById("districtIdProcessFilter").value;
												subLocationIdProcessFilter = document.getElementById("subLocationIdProcessFilter").value;
												natureOfBusiness = document.getElementById("natureOfBusinessIdProcessFilter").value;
												leadSourceIdProcessFilter = document.getElementById("leadSourceIdProcessFilter").value;
												
												var datastring = "districtCondition="+districtCondition+"&subLocationIdProcessFilter="+subLocationIdProcessFilter+"&natureOfBusiness="+natureOfBusiness+"&leadSourceIdProcessFilter="+leadSourceIdProcessFilter+"&role=getProcessLeadDetailsFilter&userIdProcessFilter="+userIdProcessFilter;
												$.ajax({
													type: "POST",
													url: "backendFilesFolders/getLeadDetailsDashboard",
													data: datastring,
													success: function(result)
													{
														document.getElementById("assignLeadDetailsDivProcess").style.display = "block";
														document.getElementById("assignLeadProcessDetailsInnerHtmlDiv").innerHTML = result;
													}
												});
											}
                                        	function processLeadDetailsView()
											{
												userIdProcessFilter = document.getElementById("userIdProcessFilter").value;
												districtCondition = document.getElementById("districtIdProcessFilter").value;
												subLocationIdProcessFilter = document.getElementById("subLocationIdProcessFilter").value;
												natureOfBusiness = document.getElementById("natureOfBusinessIdProcessFilter").value;
												leadSourceIdProcessFilter = document.getElementById("leadSourceIdProcessFilter").value;
												
												if(userIdProcessFilter=="" && districtCondition=="" && subLocationIdProcessFilter=="" && natureOfBusiness=="" && leadSourceIdProcessFilter=="")
												{
													alert("Please Select Some Filter Befor Submit.");
													return;
												}
												else
												{
													window.open("processLeadDetailsView?districtCondition="+districtCondition+"&subLocationIdProcessFilter="+subLocationIdProcessFilter+"&natureOfBusiness="+natureOfBusiness+"&leadSourceIdProcessFilter="+leadSourceIdProcessFilter+"&userIdProcessFilter="+userIdProcessFilter, '_blank');
												}
											}
                                        	function processLeadDetailsTransferProcess()
											{
												userIdProcessFilter = document.getElementById("userIdProcessFilter").value;
												districtCondition = document.getElementById("districtIdProcessFilter").value;
												subLocationIdProcessFilter = document.getElementById("subLocationIdProcessFilter").value;
												natureOfBusiness = document.getElementById("natureOfBusinessIdProcessFilter").value;
												leadSourceIdProcessFilter = document.getElementById("leadSourceIdProcessFilter").value;
												transferToUserProcessFilter = document.getElementById("transferToUserProcessFilter").value;
												numberLimitProcessFilter = document.getElementById("numberLimitProcessFilter").value;
												
												if(userIdProcessFilter=="" && districtCondition=="" && subLocationIdProcessFilter=="" && natureOfBusiness=="" && leadSourceIdProcessFilter=="")
												{
													alert("Please Select Some Filter Befor Submit.");
													return;
												}
												else if(transferToUserProcessFilter=="")
												{
													alert("Please Select User For Transfer.");
													return;
												}
												else if(numberLimitProcessFilter<=0)
												{
													alert("Please Provide Limit Grater Then 0.");
													return;
												}
												else
												{
													var datastring = "numberLimitProcessFilter="+numberLimitProcessFilter+"&transferToUserProcessFilter="+transferToUserProcessFilter+"&districtCondition="+districtCondition+"&subLocationIdProcessFilter="+subLocationIdProcessFilter+"&natureOfBusiness="+natureOfBusiness+"&leadSourceIdProcessFilter="+leadSourceIdProcessFilter+"&role=processLeadDetailsTransfer&userIdProcessFilter="+userIdProcessFilter;
													$.ajax({
														type: "POST",
														url: "backendFilesFolders/getLeadDetailsDashboard",
														data: datastring,
														success: function(result)
														{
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
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="#" data-toggle="modal" data-target="#exampleModalPositive"><i class="feather icon-user-plus text-success font-medium-5"></i></a>
												</div>
											</div>
											<h2 class="text-bold-700"><?php echo $positiveLeadCount;?></h2>
											<p class="mb-0 line-ellipsis">Positive</p>
										</div>
									</div>
								</div>
							</div>
							<div class="modal fade" id="exampleModalPositive" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalScrollableTitle">Assigned Lead Details</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                        	<div class="table-responsive">
			                                    <table class="table table-bordered mb-0">
			                                        <thead>
			                                            <tr>
			                                                <th>User Name</th>
			                                                <th>Number Of Lead</th>
			                                                <th></th>
			                                            </tr>
			                                        </thead>
			                                        <tbody> 
		                                        	<?php
		                                        		$counter = 1;
		                                        		$selectUserDetailsPositive = mysqli_query($conn,"select user_table.user_id,user_table.first_name,user_table.middle_name,user_table.last_name,COUNT(new_lead.lead_id) as leadCount from user_table join new_lead on new_lead.assign_to=user_table.user_id where user_table.status='ACTIVE' and new_lead.status='Positive' group by user_table.user_id");
		                                        		while($rowUserDetailsPositive = mysqli_fetch_array($selectUserDetailsPositive))
		                                        		{
		                                        	?>
			                                            <tr>
			                                                <th scope="row"><a href="leadDashboardReport?value=Positive&id=<?php echo $function->dataEncryption($rowUserDetailsPositive['user_id']);?>" target="_blank"><?php echo $rowUserDetailsPositive['first_name']." ".$rowUserDetailsPositive['middle_name']." ".$rowUserDetailsPositive['last_name'];?></a></th>
			                                                <td><?php echo $rowUserDetailsPositive['leadCount'];?><input type="hidden" id="userIdPositive<?php echo $counter;?>" value="<?php echo $function->dataEncryption($rowUserDetailsPositive['user_id']);?>"></td>
			                                                <td><input type="button" class="btn btn-success" value="Action" onclick="openFilterModalPositive(<?php echo $counter;?>);"></td>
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
                            <script type="text/javascript">
                            	function openFilterModalPositive(x)
                            	{
                            		$('#exampleModalPositiveFilter').modal('show');
                            		document.getElementById("userIdPositiveFilter").value=document.getElementById("userIdPositive"+x).value;
                            	}
                            </script>
							<div class="modal fade" id="exampleModalPositiveFilter" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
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
                                        		<input type="hidden" id="userIdPositiveFilter">
	                                            <div class="form-body">
	                                                <div class="row">
	                                                    <div class="col-6">
	                                                        <div class="form-group row">
	                                                            <div class="col-md-4">
	                                                                <span>District</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="districtIdPositiveFilter" id="districtIdPositiveFilter" class="form-control" onchange="getSubLocationDetailsPositive();">
																		<option value="">-- Select District --</option>
																	<?php
																		$resultDistrict = mysqli_query($conn,"select * from district_details where state_id='19' order by district_name");
																		while($rowDistrict = mysqli_fetch_array($resultDistrict))
																		{
																	?>
																		<option value="<?php echo $rowDistrict['district_id'];?>"><?php echo $rowDistrict['district_name'];?></option>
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
	                                                                <span>Sub Location</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="subLocationIdPositiveFilter" id="subLocationIdPositiveFilter" class="form-control" onchange="getPositiveLeadDetailsFilter();">
																		<option value="">-- Select Sub Location --</option>
																	
																	</select>
	                                                            </div>
	                                                        </div>
	                                                    </div>
	                                                    <div class="col-6">
	                                                        <div class="form-group row">
	                                                            <div class="col-md-4">
	                                                                <span>Nature Of Business</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="natureOfBusinessIdPositiveFilter" id="natureOfBusinessIdPositiveFilter" class="form-control" onchange="getPositiveLeadDetailsFilter();">
																		<option value="">-- Select Nature Of Business --</option>
																	<?php
																		$resultNB = mysqli_query($conn,"select * from occupation_details order by occupation_name");
																		while($rowNB = mysqli_fetch_array($resultNB))
																		{
																	?>
																		<option value="<?php echo $rowNB['id'];?>"><?php echo $rowNB['occupation_name'];?></option>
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
	                                                                <span>Lead Source</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="leadSourceIdPositiveFilter" id="leadSourceIdPositiveFilter" class="form-control" onchange="getPositiveLeadDetailsFilter();">
																		<option value="">-- Select Lead Source --</option>
																	<?php
																		$resultNB = mysqli_query($conn,"select * from lead_source_details order by lead_source");
																		while($rowNB = mysqli_fetch_array($resultNB))
																		{
																	?>
																		<option value="<?php echo $rowNB['id'];?>"><?php echo $rowNB['lead_source'];?></option>
																	<?php
																		}
																	?>
																	</select>
	                                                            </div>
	                                                        </div>
	                                                    </div>
                                                    </div>
                                                    <hr>
                                                    <div class="row">
														<div class="col-6" id="assignLeadDetailsDivPositive">
															<div class="form-group row">
																<div class="col-md-6">
																	<span>Assign Lead Details</span>
																</div>
																<div class="col-md-6">
																	<div class="position-relative has-icon-left" id="assignLeadPositiveDetailsInnerHtmlDiv">
																		
																	</div>
																</div>
															</div>
														</div>
	                                                    <div class="col-6">
	                                                        <button type="button" class="btn btn-outline-warning mr-1 mb-1" onclick="positiveLeadDetailsView();">View</button>
	                                                    </div>
                                                    </div>
	                                            </div>
	                                        </form>
                                        </div>
                                        <script type="text/javascript">
											function getSubLocationDetailsPositive()
											{
												leadDistrict = document.getElementById("districtIdPositiveFilter").value;

												if(leadDistrict!="")
												{
													var datastring = "leadDistrict="+leadDistrict;
													$.ajax({
														type: 'POST',
														url: 'backendFilesFolders/getSubLocationDetails',
														data: datastring,
														success: function (result)
														{
															document.getElementById("subLocationIdPositiveFilter").innerHTML=result;
															getPositiveLeadDetailsFilter();
														}
													});
												}
											}
                                        	function getPositiveLeadDetailsFilter()
											{
												userIdPositiveFilter = document.getElementById("userIdPositiveFilter").value;
												districtCondition = document.getElementById("districtIdPositiveFilter").value;
												subLocationIdPositiveFilter = document.getElementById("subLocationIdPositiveFilter").value;
												natureOfBusiness = document.getElementById("natureOfBusinessIdPositiveFilter").value;
												leadSourceIdPositiveFilter = document.getElementById("leadSourceIdPositiveFilter").value;
												
												var datastring = "districtCondition="+districtCondition+"&subLocationIdPositiveFilter="+subLocationIdPositiveFilter+"&natureOfBusiness="+natureOfBusiness+"&leadSourceIdPositiveFilter="+leadSourceIdPositiveFilter+"&role=getPositiveLeadDetailsFilter&userIdPositiveFilter="+userIdPositiveFilter;
												$.ajax({
													type: "POST",
													url: "backendFilesFolders/getLeadDetailsDashboard",
													data: datastring,
													success: function(result)
													{
														document.getElementById("assignLeadDetailsDivPositive").style.display = "block";
														document.getElementById("assignLeadPositiveDetailsInnerHtmlDiv").innerHTML = result;
													}
												});
											}
                                        	function positiveLeadDetailsView()
											{
												userIdPositiveFilter = document.getElementById("userIdPositiveFilter").value;
												districtCondition = document.getElementById("districtIdPositiveFilter").value;
												subLocationIdPositiveFilter = document.getElementById("subLocationIdPositiveFilter").value;
												natureOfBusiness = document.getElementById("natureOfBusinessIdPositiveFilter").value;
												leadSourceIdPositiveFilter = document.getElementById("leadSourceIdPositiveFilter").value;
												
												if(userIdPositiveFilter=="" && districtCondition=="" && subLocationIdPositiveFilter=="" && natureOfBusiness=="" && leadSourceIdPositiveFilter=="")
												{
													alert("Please Select Some Filter Befor Submit.");
													return;
												}
												else
												{
													window.open("positiveLeadDetailsView?districtCondition="+districtCondition+"&subLocationIdPositiveFilter="+subLocationIdPositiveFilter+"&natureOfBusiness="+natureOfBusiness+"&leadSourceIdPositiveFilter="+leadSourceIdPositiveFilter+"&userIdPositiveFilter="+userIdPositiveFilter, '_blank');
												}
											}
                                        </script>
                                    </div>
                                </div>
                            </div>
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="#" data-toggle="modal" data-target="#exampleModalWrongLead"><i class="feather icon-user-x text-danger font-medium-5"></i></a>
												</div>
											</div>
											<h2 class="text-bold-700"><?php echo $wrongLeadCount;?></h2>
											<p class="mb-0 line-ellipsis">Wrong</p>
										</div>
									</div>
								</div>
							</div>
							<div class="modal fade" id="exampleModalWrongLead" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalScrollableTitle">Assigned Lead Details</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                        	<div class="table-responsive">
			                                    <table class="table table-bordered mb-0">
			                                        <thead>
			                                            <tr>
			                                                <th>User Name</th>
			                                                <th>Number Of Lead</th>
			                                                <th></th>
			                                            </tr>
			                                        </thead>
			                                        <tbody> 
		                                        	<?php
		                                        		$counter = 1;
		                                        		$selectUserDetailsWrongLead = mysqli_query($conn,"select user_table.user_id,user_table.first_name,user_table.middle_name,user_table.last_name,COUNT(new_lead.lead_id) as leadCount from user_table join new_lead on new_lead.assign_to=user_table.user_id where user_table.status='ACTIVE' and new_lead.status='Wrong Lead' group by user_table.user_id");
		                                        		while($rowUserDetailsWrongLead = mysqli_fetch_array($selectUserDetailsWrongLead))
		                                        		{
		                                        	?>
			                                            <tr>
			                                                <th scope="row"><a href="leadDashboardReport?value=Wrong Lead&id=<?php echo $function->dataEncryption($rowUserDetailsWrongLead['user_id']);?>" target="_blank"><?php echo $rowUserDetailsWrongLead['first_name']." ".$rowUserDetailsWrongLead['middle_name']." ".$rowUserDetailsWrongLead['last_name'];?></a></th>
			                                                <td><?php echo $rowUserDetailsWrongLead['leadCount'];?><input type="hidden" id="userIdWrongLead<?php echo $counter;?>" value="<?php echo $function->dataEncryption($rowUserDetailsWrongLead['user_id']);?>"></td>
			                                                <td><input type="button" class="btn btn-success" value="Action" onclick="openFilterModalWrongLead(<?php echo $counter;?>);"></td>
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
                            <script type="text/javascript">
                            	function openFilterModalWrongLead(x)
                            	{
                            		$('#exampleModalWrongLeadFilter').modal('show');
                            		document.getElementById("userIdWrongLeadFilter").value=document.getElementById("userIdWrongLead"+x).value;
                            	}
                            </script>
							<div class="modal fade" id="exampleModalWrongLeadFilter" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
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
                                        		<input type="hidden" id="userIdWrongLeadFilter">
	                                            <div class="form-body">
	                                                <div class="row">
	                                                    <div class="col-6">
	                                                        <div class="form-group row">
	                                                            <div class="col-md-4">
	                                                                <span>District</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="districtIdWrongLeadFilter" id="districtIdWrongLeadFilter" class="form-control" onchange="getSubLocationDetailsWrongLead();">
																		<option value="">-- Select District --</option>
																	<?php
																		$resultDistrict = mysqli_query($conn,"select * from district_details where state_id='19' order by district_name");
																		while($rowDistrict = mysqli_fetch_array($resultDistrict))
																		{
																	?>
																		<option value="<?php echo $rowDistrict['district_id'];?>"><?php echo $rowDistrict['district_name'];?></option>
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
	                                                                <span>Sub Location</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="subLocationIdWrongLeadFilter" id="subLocationIdWrongLeadFilter" class="form-control" onchange="getWrongLeadLeadDetailsFilter();">
																		<option value="">-- Select Sub Location --</option>
																	
																	</select>
	                                                            </div>
	                                                        </div>
	                                                    </div>
	                                                    <div class="col-6">
	                                                        <div class="form-group row">
	                                                            <div class="col-md-4">
	                                                                <span>Nature Of Business</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="natureOfBusinessIdWrongLeadFilter" id="natureOfBusinessIdWrongLeadFilter" class="form-control" onchange="getWrongLeadLeadDetailsFilter();">
																		<option value="">-- Select Nature Of Business --</option>
																	<?php
																		$resultNB = mysqli_query($conn,"select * from occupation_details order by occupation_name");
																		while($rowNB = mysqli_fetch_array($resultNB))
																		{
																	?>
																		<option value="<?php echo $rowNB['id'];?>"><?php echo $rowNB['occupation_name'];?></option>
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
	                                                                <span>Lead Source</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="leadSourceIdWrongLeadFilter" id="leadSourceIdWrongLeadFilter" class="form-control" onchange="getWrongLeadLeadDetailsFilter();">
																		<option value="">-- Select Lead Source --</option>
																	<?php
																		$resultNB = mysqli_query($conn,"select * from lead_source_details order by lead_source");
																		while($rowNB = mysqli_fetch_array($resultNB))
																		{
																	?>
																		<option value="<?php echo $rowNB['id'];?>"><?php echo $rowNB['lead_source'];?></option>
																	<?php
																		}
																	?>
																	</select>
	                                                            </div>
	                                                        </div>
	                                                    </div>
                                                    </div>
                                                    <hr> 
                                                    <div class="row">
														<div class="col-6" id="assignLeadDetailsDivWrongLead">
															<div class="form-group row">
																<div class="col-md-6">
																	<span>Assign Lead Details</span>
																</div>
																<div class="col-md-6">
																	<div class="position-relative has-icon-left" id="assignLeadWrongLeadDetailsInnerHtmlDiv">
																		
																	</div>
																</div>
															</div>
														</div>
	                                                    <div class="col-6">
	                                                        <button type="button" class="btn btn-outline-warning mr-1 mb-1" onclick="wrongLeadDetailsView();">View</button>
	                                                    </div>
                                                    </div>
	                                            </div>
	                                        </form>
                                        </div>
                                        <script type="text/javascript">
											function getSubLocationDetailsWrongLead()
											{
												leadDistrict = document.getElementById("districtIdWrongLeadFilter").value;

												if(leadDistrict!="")
												{
													var datastring = "leadDistrict="+leadDistrict;
													$.ajax({
														type: 'POST',
														url: 'backendFilesFolders/getSubLocationDetails',
														data: datastring,
														success: function (result)
														{
															document.getElementById("subLocationIdWrongLeadFilter").innerHTML=result;
															getWrongLeadLeadDetailsFilter();
														}
													});
												}
											}
                                        	function getWrongLeadLeadDetailsFilter()
											{
												userIdWrongLeadFilter = document.getElementById("userIdWrongLeadFilter").value;
												districtCondition = document.getElementById("districtIdWrongLeadFilter").value;
												subLocationIdWrongLeadFilter = document.getElementById("subLocationIdWrongLeadFilter").value;
												natureOfBusiness = document.getElementById("natureOfBusinessIdWrongLeadFilter").value;
												leadSourceIdWrongLeadFilter = document.getElementById("leadSourceIdWrongLeadFilter").value;
												
												var datastring = "districtCondition="+districtCondition+"&subLocationIdWrongLeadFilter="+subLocationIdWrongLeadFilter+"&natureOfBusiness="+natureOfBusiness+"&leadSourceIdWrongLeadFilter="+leadSourceIdWrongLeadFilter+"&role=getWrongLeadLeadDetailsFilter&userIdWrongLeadFilter="+userIdWrongLeadFilter;
												$.ajax({
													type: "POST",
													url: "backendFilesFolders/getLeadDetailsDashboard",
													data: datastring,
													success: function(result)
													{
														document.getElementById("assignLeadDetailsDivWrongLead").style.display = "block";
														document.getElementById("assignLeadWrongLeadDetailsInnerHtmlDiv").innerHTML = result;
													}
												});
											}
                                        	function wrongLeadDetailsView()
											{
												userIdWrongLeadFilter = document.getElementById("userIdWrongLeadFilter").value;
												districtCondition = document.getElementById("districtIdWrongLeadFilter").value;
												subLocationIdWrongLeadFilter = document.getElementById("subLocationIdWrongLeadFilter").value;
												natureOfBusiness = document.getElementById("natureOfBusinessIdWrongLeadFilter").value;
												leadSourceIdWrongLeadFilter = document.getElementById("leadSourceIdWrongLeadFilter").value;
												
												if(userIdWrongLeadFilter=="" && districtCondition=="" && subLocationIdWrongLeadFilter=="" && natureOfBusiness=="" && leadSourceIdWrongLeadFilter=="")
												{
													alert("Please Select Some Filter Befor Submit.");
													return;
												}
												else
												{
													window.open("wrongLeadDetailsView?districtCondition="+districtCondition+"&subLocationIdWrongLeadFilter="+subLocationIdWrongLeadFilter+"&natureOfBusiness="+natureOfBusiness+"&leadSourceIdWrongLeadFilter="+leadSourceIdWrongLeadFilter+"&userIdWrongLeadFilter="+userIdWrongLeadFilter, '_blank');
												}
											}
                                        </script>  
                                    </div>
                                </div>
                            </div>
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="#" data-toggle="modal" data-target="#exampleModalNegetive"><i class="feather icon-user-x text-danger font-medium-5"></i></a>
												</div>
											</div>
											<h2 class="text-bold-700"><?php echo $negetiveLeadCount;?></h2>
											<p class="mb-0 line-ellipsis">Negative</p>
										</div>
									</div>
								</div>
							</div>
							<div class="modal fade" id="exampleModalNegetive" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalScrollableTitle">Assigned Lead Details</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                        	<div class="table-responsive">
			                                    <table class="table table-bordered mb-0">
			                                        <thead>
			                                            <tr>
			                                                <th>User Name</th>
			                                                <th>Number Of Lead</th>
			                                                <th></th>
			                                                <th></th>
			                                            </tr>
			                                        </thead>
			                                        <tbody> 
		                                        	<?php
		                                        		$counter = 1;
		                                        		$selectUserDetailsNegetive = mysqli_query($conn,"select user_table.user_id,user_table.first_name,user_table.middle_name,user_table.last_name,COUNT(new_lead.lead_id) as leadCount from user_table join new_lead on new_lead.assign_to=user_table.user_id where user_table.status='ACTIVE' and new_lead.status='Negetive' group by user_table.user_id");
		                                        		while($rowUserDetailsNegetive = mysqli_fetch_array($selectUserDetailsNegetive))
		                                        		{
		                                        	?>
			                                            <tr>
			                                                <th scope="row"><a href="leadDashboardReport?value=Negative&id=<?php echo $function->dataEncryption($rowUserDetailsNegetive['user_id']);?>" target="_blank"><?php echo $rowUserDetailsNegetive['first_name']." ".$rowUserDetailsNegetive['middle_name']." ".$rowUserDetailsNegetive['last_name'];?></a></th>
			                                                <td><?php echo $rowUserDetailsNegetive['leadCount'];?><input type="hidden" id="userIdNegetive<?php echo $counter;?>" value="<?php echo $function->dataEncryption($rowUserDetailsNegetive['user_id']);?>"></td>
			                                                <td><input type="button" class="btn btn-success" value="Action" onclick="openFilterModalNegetive(<?php echo $counter;?>);"></td>
			                                                <td><input type="button" class="btn btn-danger" value="Delete" onclick="deleteNegetiveLeadUser(<?php echo $counter;?>);"></td>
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
                            <script type="text/javascript">
                            	function openFilterModalNegetive(x)
                            	{
                            		$('#exampleModalNegetiveFilter').modal('show');
                            		document.getElementById("userIdNegetiveFilter").value=document.getElementById("userIdNegetive"+x).value;
                            	}
                            	function deleteNegetiveLeadUser(x)
                            	{
                            		userIdNegetive=document.getElementById("userIdNegetive"+x).value;

                            		if(confirm("Are You Sure You Want To Delete All Negetive Lead?"))
                            		{
                            			var datastring = "userIdNegetive="+userIdNegetive+"&role=deleteNegetiveLeadUser";
										$.ajax({
											type: "POST",
											url: "backendFilesFolders/getLeadDetailsDashboard",
											data: datastring,
											success: function(result)
											{
												str1=result;
												str1=str1.trim();
												
												if(!(str1.localeCompare("1")))
												{
													alert("Lead Transfer To User Successfully.");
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
							<div class="modal fade" id="exampleModalNegetiveFilter" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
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
                                        		<input type="hidden" id="userIdNegetiveFilter">
	                                            <div class="form-body">
	                                                <div class="row">
	                                                    <div class="col-6">
	                                                        <div class="form-group row">
	                                                            <div class="col-md-4">
	                                                                <span>District</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="districtIdNegetiveFilter" id="districtIdNegetiveFilter" class="form-control" onchange="getSubLocationDetailsNegetive();">
																		<option value="">-- Select District --</option>
																	<?php
																		$resultDistrict = mysqli_query($conn,"select * from district_details where state_id='19' order by district_name");
																		while($rowDistrict = mysqli_fetch_array($resultDistrict))
																		{
																	?>
																		<option value="<?php echo $rowDistrict['district_id'];?>"><?php echo $rowDistrict['district_name'];?></option>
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
	                                                                <span>Sub Location</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="subLocationIdNegetiveFilter" id="subLocationIdNegetiveFilter" class="form-control" onchange="getNegetiveLeadDetailsFilter();">
																		<option value="">-- Select Sub Location --</option>
																	
																	</select>
	                                                            </div>
	                                                        </div>
	                                                    </div>
	                                                    <div class="col-6">
	                                                        <div class="form-group row">
	                                                            <div class="col-md-4">
	                                                                <span>Nature Of Business</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="natureOfBusinessIdNegetiveFilter" id="natureOfBusinessIdNegetiveFilter" class="form-control" onchange="getNegetiveLeadDetailsFilter();">
																		<option value="">-- Select Nature Of Business --</option>
																	<?php
																		$resultNB = mysqli_query($conn,"select * from occupation_details order by occupation_name");
																		while($rowNB = mysqli_fetch_array($resultNB))
																		{
																	?>
																		<option value="<?php echo $rowNB['id'];?>"><?php echo $rowNB['occupation_name'];?></option>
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
	                                                                <span>Lead Source</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="leadSourceIdNegetiveFilter" id="leadSourceIdNegetiveFilter" class="form-control" onchange="getNegetiveLeadDetailsFilter();">
																		<option value="">-- Select Lead Source --</option>
																	<?php
																		$resultNB = mysqli_query($conn,"select * from lead_source_details order by lead_source");
																		while($rowNB = mysqli_fetch_array($resultNB))
																		{
																	?>
																		<option value="<?php echo $rowNB['id'];?>"><?php echo $rowNB['lead_source'];?></option>
																	<?php
																		}
																	?>
																	</select>
	                                                            </div>
	                                                        </div>
	                                                    </div>
                                                    </div>
                                                    <hr>
                                                    <div class="row">
														<div class="col-6" id="assignLeadDetailsDivNegetive">
															<div class="form-group row">
																<div class="col-md-6">
																	<span>Assign Lead Details</span>
																</div>
																<div class="col-md-6">
																	<div class="position-relative has-icon-left" id="assignLeadNegetiveDetailsInnerHtmlDiv">
																		
																	</div>
																</div>
															</div>
														</div>
	                                                    <div class="col-6">
	                                                        <button type="button" class="btn btn-outline-warning mr-1 mb-1" onclick="negetiveLeadDetailsView();">View</button>
	                                                    </div>
                                                    </div>
	                                            </div>
	                                        </form>
                                        </div>
                                        <script type="text/javascript">
											function getSubLocationDetailsNegetive()
											{
												leadDistrict = document.getElementById("districtIdNegetiveFilter").value;

												if(leadDistrict!="")
												{
													var datastring = "leadDistrict="+leadDistrict;
													$.ajax({
														type: 'POST',
														url: 'backendFilesFolders/getSubLocationDetails',
														data: datastring,
														success: function (result)
														{
															document.getElementById("subLocationIdNegetiveFilter").innerHTML=result;
															getNegetiveLeadDetailsFilter();
														}
													});
												}
											}
                                        	function getNegetiveLeadDetailsFilter()
											{
												userIdNegetiveFilter = document.getElementById("userIdNegetiveFilter").value;
												districtCondition = document.getElementById("districtIdNegetiveFilter").value;
												subLocationIdWrongLeadFilter = document.getElementById("subLocationIdNegetiveFilter").value;
												natureOfBusiness = document.getElementById("natureOfBusinessIdNegetiveFilter").value;
												leadSourceIdNegetiveFilter = document.getElementById("leadSourceIdNegetiveFilter").value;
												
												var datastring = "districtCondition="+districtCondition+"&subLocationIdNegetiveFilter="+subLocationIdNegetiveFilter+"&natureOfBusiness="+natureOfBusiness+"&leadSourceIdNegetiveFilter="+leadSourceIdNegetiveFilter+"&role=getNegetiveLeadDetailsFilter&userIdNegetiveFilter="+userIdNegetiveFilter;
												$.ajax({
													type: "POST",
													url: "backendFilesFolders/getLeadDetailsDashboard",
													data: datastring,
													success: function(result)
													{
														document.getElementById("assignLeadDetailsDivNegetive").style.display = "block";
														document.getElementById("assignLeadNegetiveDetailsInnerHtmlDiv").innerHTML = result;
													}
												});
											}
                                        	function negetiveLeadDetailsView()
											{
												userIdNegetiveFilter = document.getElementById("userIdNegetiveFilter").value;
												districtCondition = document.getElementById("districtIdNegetiveFilter").value;
												subLocationIdNegetiveFilter = document.getElementById("subLocationIdNegetiveFilter").value;
												natureOfBusiness = document.getElementById("natureOfBusinessIdNegetiveFilter").value;
												leadSourceIdNegetiveFilter = document.getElementById("leadSourceIdNegetiveFilter").value;
												
												if(userIdNegetiveFilter=="" && districtCondition=="" && subLocationIdNegetiveFilter=="" && natureOfBusiness=="" && leadSourceIdNegetiveFilter=="")
												{
													alert("Please Select Some Filter Befor Submit.");
													return;
												}
												else
												{
													window.open("negetiveLeadDetailsView?districtCondition="+districtCondition+"&subLocationIdNegetiveFilter="+subLocationIdNegetiveFilter+"&natureOfBusiness="+natureOfBusiness+"&leadSourceIdNegetiveFilter="+leadSourceIdNegetiveFilter+"&userIdNegetiveFilter="+userIdNegetiveFilter, '_blank');
												}
											}
                                        </script>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-4 col-sm-6"> 
								<div class="card text-center">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="#" data-toggle="modal" data-target="#exampleModalClosed"><i class="feather icon-user-check text-success font-medium-5"></i></a>
												</div>
											</div>
											<h2 class="text-bold-700"><?php echo $proceedToCustomerLeadCount;?></h2>
											<p class="mb-0 line-ellipsis">Closed</p>
										</div>
									</div>
								</div>
							</div>
							<div class="modal fade" id="exampleModalClosed" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalScrollableTitle">Assigned Lead Details</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                        	<div class="table-responsive">
			                                    <table class="table table-bordered mb-0">
			                                        <thead>
			                                            <tr>
			                                                <th>User Name</th>
			                                                <th>Number Of Lead</th>
			                                                <th></th>
			                                            </tr>
			                                        </thead>
			                                        <tbody> 
		                                        	<?php
		                                        		$counter = 1;
		                                        		$selectUserDetailsClosed = mysqli_query($conn,"select user_table.user_id,user_table.first_name,user_table.middle_name,user_table.last_name,COUNT(new_lead.lead_id) as leadCount from user_table join new_lead on new_lead.assign_to=user_table.user_id where new_lead.status='Proceed To Customer' group by user_table.user_id");
		                                        		while($rowUserDetailsClosed = mysqli_fetch_array($selectUserDetailsClosed))
		                                        		{
		                                        	?>
			                                            <tr>
			                                                <th scope="row"><a href="leadDashboardReport?value=Closed Lead&id=<?php echo $function->dataEncryption($rowUserDetailsClosed['user_id']);?>" target="_blank"><?php echo $rowUserDetailsClosed['first_name']." ".$rowUserDetailsClosed['middle_name']." ".$rowUserDetailsClosed['last_name'];?></a></th>
			                                                <td><?php echo $rowUserDetailsClosed['leadCount'];?><input type="hidden" id="userIdClosed<?php echo $counter;?>" value="<?php echo $function->dataEncryption($rowUserDetailsClosed['user_id']);?>"></td>
			                                                <td><input type="button" class="btn btn-success" value="Action" onclick="openFilterModalClosed(<?php echo $counter;?>);"></td>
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
                            <script type="text/javascript">
                            	function openFilterModalClosed(x)
                            	{
                            		$('#exampleModalClosedFilter').modal('show');
                            		document.getElementById("userIdClosedFilter").value=document.getElementById("userIdClosed"+x).value;
                            	}
                            </script>
							<div class="modal fade" id="exampleModalClosedFilter" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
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
                                        		<input type="hidden" id="userIdClosedFilter">
	                                            <div class="form-body">
	                                                <div class="row">
	                                                    <div class="col-6">
	                                                        <div class="form-group row">
	                                                            <div class="col-md-4">
	                                                                <span>District</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="districtIdClosedFilter" id="districtIdClosedFilter" class="form-control" onchange="getSubLocationDetailsClosed();">
																		<option value="">-- Select District --</option>
																	<?php
																		$resultDistrict = mysqli_query($conn,"select * from district_details where state_id='19' order by district_name"); 
																		while($rowDistrict = mysqli_fetch_array($resultDistrict))
																		{
																	?>
																		<option value="<?php echo $rowDistrict['district_id'];?>"><?php echo $rowDistrict['district_name'];?></option>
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
	                                                                <span>Sub Location</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="subLocationIdClosedFilter" id="subLocationIdClosedFilter" class="form-control" onchange="getClosedLeadDetailsFilter();">
																		<option value="">-- Select Sub Location --</option>
																	
																	</select>
	                                                            </div>
	                                                        </div>
	                                                    </div>
	                                                    <div class="col-6">
	                                                        <div class="form-group row">
	                                                            <div class="col-md-4">
	                                                                <span>Nature Of Business</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="natureOfBusinessIdClosedFilter" id="natureOfBusinessIdClosedFilter" class="form-control" onchange="getClosedLeadDetailsFilter();">
																		<option value="">-- Select Nature Of Business --</option>
																	<?php
																		$resultNB = mysqli_query($conn,"select * from occupation_details order by occupation_name");
																		while($rowNB = mysqli_fetch_array($resultNB))
																		{
																	?>
																		<option value="<?php echo $rowNB['id'];?>"><?php echo $rowNB['occupation_name'];?></option>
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
	                                                                <span>Lead Source</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <select name="leadSourceIdClosedFilter" id="leadSourceIdClosedFilter" class="form-control" onchange="getClosedLeadDetailsFilter();">
																		<option value="">-- Select Lead Source --</option>
																	<?php
																		$resultNB = mysqli_query($conn,"select * from lead_source_details order by lead_source");
																		while($rowNB = mysqli_fetch_array($resultNB))
																		{
																	?>
																		<option value="<?php echo $rowNB['id'];?>"><?php echo $rowNB['lead_source'];?></option>
																	<?php
																		}
																	?>
																	</select>
	                                                            </div>
	                                                        </div>
	                                                    </div>
                                                    </div>
                                                    <hr>
                                                    <div class="row">
														<div class="col-6" id="assignLeadDetailsDivClosed">
															<div class="form-group row">
																<div class="col-md-6">
																	<span>Assign Lead Details</span>
																</div>
																<div class="col-md-6">
																	<div class="position-relative has-icon-left" id="assignLeadClosedDetailsInnerHtmlDiv">
																		
																	</div>
																</div>
															</div>
														</div>
	                                                    <div class="col-6">
	                                                        <button type="button" class="btn btn-outline-warning mr-1 mb-1" onclick="closedLeadDetailsView();">View</button>
	                                                    </div>
                                                    </div>
	                                            </div>
	                                        </form>
                                        </div>
                                        <script type="text/javascript">
											function getSubLocationDetailsClosed()
											{
												leadDistrict = document.getElementById("districtIdClosedFilter").value;

												if(leadDistrict!="")
												{
													var datastring = "leadDistrict="+leadDistrict;
													$.ajax({
														type: 'POST',
														url: 'backendFilesFolders/getSubLocationDetails',
														data: datastring,
														success: function (result)
														{
															document.getElementById("subLocationIdClosedFilter").innerHTML=result;
															getClosedLeadDetailsFilter();
														}
													});
												}
											}
                                        	function getClosedLeadDetailsFilter()
											{
												userIdClosedFilter = document.getElementById("userIdClosedFilter").value;
												districtCondition = document.getElementById("districtIdClosedFilter").value;
												subLocationIdWrongLeadFilter = document.getElementById("subLocationIdClosedFilter").value;
												natureOfBusiness = document.getElementById("natureOfBusinessIdClosedFilter").value;
												leadSourceIdClosedFilter = document.getElementById("leadSourceIdClosedFilter").value;
												
												var datastring = "districtCondition="+districtCondition+"&subLocationIdClosedFilter="+subLocationIdClosedFilter+"&natureOfBusiness="+natureOfBusiness+"&leadSourceIdClosedFilter="+leadSourceIdClosedFilter+"&role=getClosedLeadDetailsFilter&userIdClosedFilter="+userIdClosedFilter;
												$.ajax({
													type: "POST",
													url: "backendFilesFolders/getLeadDetailsDashboard",
													data: datastring,
													success: function(result)
													{
														document.getElementById("assignLeadDetailsDivClosed").style.display = "block";
														document.getElementById("assignLeadClosedDetailsInnerHtmlDiv").innerHTML = result;
													}
												});
											}
                                        	function closedLeadDetailsView()
											{
												userIdClosedFilter = document.getElementById("userIdClosedFilter").value;
												districtCondition = document.getElementById("districtIdClosedFilter").value;
												subLocationIdClosedFilter = document.getElementById("subLocationIdClosedFilter").value;
												natureOfBusiness = document.getElementById("natureOfBusinessIdClosedFilter").value;
												leadSourceIdClosedFilter = document.getElementById("leadSourceIdClosedFilter").value;
												
												if(userIdClosedFilter=="" && districtCondition=="" && subLocationIdClosedFilter=="" && natureOfBusiness=="" && leadSourceIdClosedFilter=="")
												{
													alert("Please Select Some Filter Befor Submit.");
													return;
												}
												else
												{
													window.open("closedLeadDetailsView?districtCondition="+districtCondition+"&subLocationIdClosedFilter="+subLocationIdClosedFilter+"&natureOfBusiness="+natureOfBusiness+"&leadSourceIdClosedFilter="+leadSourceIdClosedFilter+"&userIdClosedFilter="+userIdClosedFilter, '_blank');
												}
											}
                                        </script>
                                    </div>
                                </div>
                            </div>
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="#" data-toggle="modal" data-target="#exampleModalFollowUp"><i class="feather icon-phone-call text-primary font-medium-5"></i></a>
												</div>
											</div>
											<h2 class="text-bold-700">
											<?php
												$followUpCount = mysqli_num_rows(mysqli_query($conn,"select * FROM new_lead_call_record WHERE upload_by in (SELECT user_id from user_table WHERE status='ACTIVE')"));
												echo $followUpCount;
											?>	
											</h2>
											<p class="mb-0 line-ellipsis">Follow Up</p>
										</div>
									</div>
								</div>
							</div>
							<div class="modal fade" id="exampleModalFollowUp" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalScrollableTitle">Follow Up Details</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                        	<div class="table-responsive">
			                                    <table class="table table-bordered mb-0">
			                                        <thead>
			                                            <tr>
			                                                <th>User Name</th>
			                                                <th>Number Of Follow Up</th>
			                                            </tr>
			                                        </thead>
			                                        <tbody> 
		                                        	<?php
		                                        		$counter = 1;
		                                        		$selectUserDetailsFollowUp = mysqli_query($conn,"select user_table.user_id,user_table.first_name,user_table.middle_name,user_table.last_name,COUNT(id) as leadVoiceCount from user_table join new_lead_call_record on new_lead_call_record.upload_by=user_table.user_id where user_table.status='ACTIVE' group by user_table.user_id");
		                                        		while($rowUserDetailsFollowUp = mysqli_fetch_array($selectUserDetailsFollowUp))
		                                        		{
		                                        	?>
			                                            <tr>
			                                                <th scope="row"><?php echo $rowUserDetailsFollowUp['first_name']." ".$rowUserDetailsFollowUp['middle_name']." ".$rowUserDetailsFollowUp['last_name'];?></th>
			                                                <td><a href="leadDashboardReport?value=Follow Up Count&id=<?php echo $function->dataEncryption($rowUserDetailsFollowUp['user_id']);?>" target="_blank"><?php echo $rowUserDetailsFollowUp['leadVoiceCount'];?><input type="hidden" id="userIdFollowUp<?php echo $counter;?>" value="<?php echo $function->dataEncryption($rowUserDetailsFollowUp['user_id']);?>"></a></td>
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
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center">
									<div class="card-content">
										<div class="card-body">
											Follow Up
											<h2 class="text-bold-700">
											<?php
												$voiceUploadCount = mysqli_num_rows(mysqli_query($conn,"select * FROM new_lead_call_record WHERE upload_by in (SELECT user_id from user_table WHERE status='ACTIVE') and voice_record not like ('')"));
												echo $voiceUploadCount;
											?>	
											</h2>
											<p class="mb-0 line-ellipsis">Voice Upload</p>
										</div>
									</div>
								</div>
							</div>
							<div class="modal fade" id="exampleModalVoiceUpload" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalScrollableTitle">Voice Upload Details</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                        	<div class="table-responsive">
			                                    <table class="table table-bordered mb-0">
			                                        <thead>
			                                            <tr>
			                                                <th>User Name</th>
			                                                <th>Number Of Voice Upload</th>
			                                                <th></th>
			                                            </tr>
			                                        </thead>
			                                        <tbody>
		                                        	<?php
		                                        		$counter = 1;
		                                        		$selectUserDetailsVoiceUpload = mysqli_query($conn,"select user_table.user_id,user_table.first_name,user_table.middle_name,user_table.last_name,COUNT(id) as leadVoiceCount from user_table join new_lead_call_record on new_lead_call_record.upload_by=user_table.user_id where new_lead_call_record.voice_record not like ('') and user_table.status='ACTIVE' group by user_table.user_id");
		                                        		while($rowUserDetailsVoiceUpload = mysqli_fetch_array($selectUserDetailsVoiceUpload))
		                                        		{
		                                        	?>
			                                            <tr>
			                                                <th scope="row"><?php echo $rowUserDetailsVoiceUpload['first_name']." ".$rowUserDetailsVoiceUpload['middle_name']." ".$rowUserDetailsVoiceUpload['last_name'];?></th>
			                                                <td><a href="leadDashboardVoiceUploadReport?value=Voice Upload Lead&id=<?php echo $function->dataEncryption($rowUserDetailsVoiceUpload['user_id']);?>" target="_blank"><?php echo $rowUserDetailsVoiceUpload['leadVoiceCount'];?><input type="hidden" id="userIdVoiceUpload<?php echo $counter;?>" value="<?php echo $function->dataEncryption($rowUserDetailsVoiceUpload['user_id']);?>"></a></td>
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
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="#" data-toggle="modal" data-target="#exampleModalAssignToExpert"><i class="feather icon-user-plus text-danger font-medium-5"></i></a>
												</div>
											</div>
											<h2 class="text-bold-700">
											<?php
												$assignToExpertCount = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM new_lead where assign_expart not in ('')"));
												echo $assignToExpertCount;
											?>	
											</h2>
											<p class="mb-0 line-ellipsis">Assign To Expert</p>
										</div>
									</div>
								</div>
							</div>
							<div class="modal fade" id="exampleModalAssignToExpert" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalScrollableTitle">Assign To Expert Details</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                        	<div class="table-responsive">
			                                    <table class="table table-bordered mb-0">
			                                        <thead>
			                                            <tr>
			                                                <th>User Name</th>
			                                                <th>Number Of Assign</th>
			                                                <th></th>
			                                            </tr>
			                                        </thead>
			                                        <tbody>
		                                        	<?php
		                                        		$counter = 1;
		                                        		$selectUserDetailsAssignToExpert = mysqli_query($conn,"select user_table.user_id,user_table.first_name,user_table.middle_name,user_table.last_name,COUNT(id) as leadAssignToExpert from user_table join new_lead on new_lead.assign_expart=user_table.user_id where user_table.status='ACTIVE' group by user_table.user_id");
		                                        		while($rowUserDetailsAssignToExpert = mysqli_fetch_array($selectUserDetailsAssignToExpert))
		                                        		{
		                                        	?>
			                                            <tr>
			                                                <th scope="row"><?php echo $rowUserDetailsAssignToExpert['first_name']." ".$rowUserDetailsAssignToExpert['middle_name']." ".$rowUserDetailsAssignToExpert['last_name'];?></th>
			                                                <td><a href="leadDashboardReport?value=Assign To Expert&id=<?php echo $function->dataEncryption($rowUserDetailsAssignToExpert['user_id']);?>" target="_blank"><?php echo $rowUserDetailsAssignToExpert['leadAssignToExpert'];?><input type="hidden" id="userIdAssignToExpert<?php echo $counter;?>" value="<?php echo $function->dataEncryption($rowUserDetailsAssignToExpert['user_id']);?>"></a></td>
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
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="#" data-toggle="modal" data-target="#exampleModalTodaysAllocation"><i class="feather icon-user-plus text-danger font-medium-5"></i></a>
												</div>
											</div>
											<h2 class="text-bold-700">
											<?php
												$fromDateLead = date("Y-m-d");
												$date = strtotime("+1 day", strtotime($fromDateLead));
												$toDateLead = date("Y-m-d", $date);
												
												$todaysAllocationCount = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM new_lead where created_on between '".$fromDateLead."' and '".$toDateLead."'"));
												echo $todaysAllocationCount;
											?>	
											</h2>
											<p class="mb-0 line-ellipsis">Today's Allocation</p>
										</div>
									</div>
								</div>
							</div>
							<div class="modal fade" id="exampleModalTodaysAllocation" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalScrollableTitle">Today's Allocation Details</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                        	<div class="table-responsive">
			                                    <table class="table table-bordered mb-0">
			                                        <thead>
			                                            <tr>
			                                                <th>User Name</th>
			                                                <th>Number Of Assign</th>
			                                                <th></th>
			                                            </tr>
			                                        </thead>
			                                        <tbody>
		                                        	<?php
		                                        		$counter = 1;		                                        		
		                                        		$selectUserDetailsTodaysAllocation = mysqli_query($conn,"select user_table.user_id,user_table.first_name,user_table.middle_name,user_table.last_name,COUNT(id) as leadAssignToExpert from user_table join new_lead on new_lead.assign_to=user_table.user_id where user_table.status='ACTIVE' and new_lead.created_on between '".$fromDateLead."' and '".$toDateLead."' group by user_table.user_id");
		                                        		while($rowUserDetailsTodaysAllocation = mysqli_fetch_array($selectUserDetailsTodaysAllocation))
		                                        		{
		                                        	?>
			                                            <tr>
			                                                <th scope="row"><?php echo $rowUserDetailsTodaysAllocation['first_name']." ".$rowUserDetailsTodaysAllocation['middle_name']." ".$rowUserDetailsTodaysAllocation['last_name'];?></th>
			                                                <td><a href="leadDashboardReport?value=Todays Allocation&id=<?php echo $function->dataEncryption($rowUserDetailsTodaysAllocation['user_id']);?>" target="_blank"><?php echo $rowUserDetailsTodaysAllocation['leadAssignToExpert'];?><input type="hidden" id="userIdAssignToExpert<?php echo $counter;?>" value="<?php echo $function->dataEncryption($rowUserDetailsTodaysAllocation['user_id']);?>"></a></td>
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
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="#" data-toggle="modal" data-target="#exampleModalTodaysFollowUp"><i class="feather icon-user-x text-danger font-medium-5"></i></a>
												</div>
											</div>
											<h2 class="text-bold-700">
											<?php
												$fromDateLead = date("Y-m-d");
												$date = strtotime("+1 day", strtotime($fromDateLead));
												$toDateLead = date("Y-m-d", $date);
												
												$todaysFollowUpCount = mysqli_num_rows(mysqli_query($conn,"select * from new_lead_call_record where upload_date between '".$fromDateLead."' and '".$toDateLead."'"));
												echo $todaysFollowUpCount;
											?>	
											</h2> 
											<p class="mb-0 line-ellipsis">Today's Follow Up</p>
										</div>
									</div>
								</div>
							</div>
							<div class="modal fade" id="exampleModalTodaysFollowUp" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalScrollableTitle">Today's Follow Up Details</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                        	<div class="table-responsive">
			                                    <table class="table table-bordered mb-0">
			                                        <thead>
			                                            <tr>
			                                                <th>User Name</th>
			                                                <th>Number Of Lead</th>
			                                                <th></th>
			                                            </tr>
			                                        </thead>
			                                        <tbody>
		                                        	<?php
		                                        		$counter = 1;
		                                        		$selectUserDetailsTodaysFollowUp = mysqli_query($conn,"select user_table.user_id,user_table.first_name,user_table.middle_name,user_table.last_name,COUNT(id) as leadAssignToExpert from user_table join new_lead_call_record on new_lead_call_record.upload_by=user_table.user_id where user_table.status='ACTIVE' and new_lead_call_record.upload_date between '".$fromDateLead."' and '".$toDateLead."' group by user_table.user_id");
		                                        		while($rowUserDetailsTodaysFollowUp = mysqli_fetch_array($selectUserDetailsTodaysFollowUp))
		                                        		{
		                                        	?>
			                                            <tr>
			                                                <th scope="row"><?php echo $rowUserDetailsTodaysFollowUp['first_name']." ".$rowUserDetailsTodaysFollowUp['middle_name']." ".$rowUserDetailsTodaysFollowUp['last_name'];?></th>
			                                                <td><a href="leadDashboardReport?value=Todays Follow Up&id=<?php echo $function->dataEncryption($rowUserDetailsTodaysFollowUp['user_id']);?>" target="_blank"><?php echo $rowUserDetailsTodaysFollowUp['leadAssignToExpert'];?><input type="hidden" id="userIdAssignToExpert<?php echo $counter;?>" value="<?php echo $function->dataEncryption($rowUserDetailsTodaysFollowUp['user_id']);?>"></a></td>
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
		<script src="app-assets/vendors/js/tables/ag-grid/ag-grid-community.min.noStyle.js"></script>
		<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
	</body>
</html>
<?php
			}
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		}
	}
?>  