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
        $mainPageName = "Marketing Lead";
		$subPageName = "List Marketing Data";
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
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">List Marketing Data</h4> 
									</div> 
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="listMarketingData" method="POST" enctype="multipart/form-data"> 
												<div class="form-body">
													<div class="row">
														<div class="col-4">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Employee</span> 
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																	<?php
																		if($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='7' || $_SESSION['userDataLenstaxCrm']['user_role']=='11')  
																		{
																	?>
																			<select id="selectEmployee" name="selectEmployee" class="form-control">
																				<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Employee</option>
																				<?php
																					$userDetails = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029','1000063') order by first_name asc");
																					while($rowUserDetails = mysqli_fetch_array($userDetails))
																					{
																				?>
																				<option value="<?php echo $rowUserDetails['user_id']?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowUserDetails['first_name']." ".$rowUserDetails['middle_name']." ".$rowUserDetails['last_name']?></option>
																				<?php
																					}
																				?>
																			</select>
																	<?php
																		}
																		else
																		{
																	?>
																			<select id="selectEmployee" name="selectEmployee" class="form-control">
																				<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Employee</option>
																				<?php
																					$userDetails = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
																					while($rowUserDetails = mysqli_fetch_array($userDetails))
																					{
																				?>
																				<option value="<?php echo $rowUserDetails['user_id']?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowUserDetails['first_name']." ".$rowUserDetails['middle_name']." ".$rowUserDetails['last_name']?></option>
																				<?php
																					}
																				?>
																			</select>
																	<?php
																		}
																	?>
																		<div class="form-control-position">
																			<i class="feather icon-map"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-4">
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
														<div class="col-4">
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
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12"> 
								<div class="card">
									<div class="card-header">
										<?php
											$userId = $_POST['selectEmployee'];
											$employeeDetails = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$userId."'");
											$rowEmployeeDetails = mysqli_fetch_array($employeeDetails);
											$employeeName = $rowEmployeeDetails['first_name']." ".$rowEmployeeDetails['middle_name']." ".$rowEmployeeDetails['last_name'];
										?>
										<h4 class="card-title">List Marketing Data of <b class="text-info"><?php echo $employeeName;?></b></h4> 
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped dataex-html5-selectors">
													<thead>
														<tr>
															<th>Lead ID</th>
															<th>Date</th>
															<th>Marketing Partner Name</th>
															<th>Marketing Partner Location</th>
															<th>Dedicated Manager Name</th>
															<th>Customer Name</th>
															<th>Business Name</th>
															<th>Proprietor Name</th>
															<th>Business Nature</th>
															<th>Address</th>
															<th>Mobile/WhatsApp</th>
															<th>IT File</th>
															<th>GST File</th>
															<th>Existing Loan</th>
															<th>Interest for Product Services</th>
															<th>Customer Rating</th>
															<th>Image</th>
															<th>Status</th>
															<th>DM Approval</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$counter = 1; 

														$userId = $_POST["selectEmployee"];
														$startDate = $_POST['fromDate']." 00:00:00";
                                    					$endDate = $_POST['toDate']." 23:59:59";

														if($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='11') 
														{
															if($userId != "")
															{
																$marKetingUser = mysqli_query($conn,"select * from user_maketing_table where parent_id='".$userId."'");
															}
															else
															{
																$marKetingUser = mysqli_query($conn,"select * from user_maketing_table");
															}
															
															while($rowMarketingUser = mysqli_fetch_array($marKetingUser))
															{
																$selectMarketingLeadDetails = mysqli_query($conn,"select * from marketing_details_data where added_by='".$rowMarketingUser['user_id']."' and added_date_time between '".$startDate."' and '".$endDate."'");
																while($rowMarketingLeadDetails = mysqli_fetch_assoc($selectMarketingLeadDetails))
																{
																	$marKetingUserName = mysqli_query($conn,"select user_id,full_name, parent_id, branch_id from user_maketing_table where user_id='".$rowMarketingLeadDetails['added_by']."'");
																	$rowMarketingUserName = mysqli_fetch_array($marKetingUserName);

																	$username = mysqli_query($conn,"select user_id,first_name,last_name from user_table where user_id='".$rowMarketingUserName['parent_id']."'");
																	$rowUserName = mysqli_fetch_array($username);

																	$userFullName = $rowUserName['first_name']." ".$rowUserName['last_name'];

																	$selectLocation = mysqli_query($conn,"select * from marketing_staff_location_details where location_id='".$rowMarketingUserName['branch_id']."'");
																	$rowLocation = mysqli_fetch_array($selectLocation);
													?>
																<tr class="dark-Text table-Background">
																	<td>
																		<?php echo $rowMarketingLeadDetails['id']; ?>
																		<input type="hidden" id="valueId<?php echo $counter;?>" value="<?php echo $function->dataEncryption($rowMarketingLeadDetails['id']); ?>">	
																	</td>
																	<td><?php echo $rowMarketingLeadDetails['added_date_time']; ?></td>
																	<td><a href="listMarketingDataMarketingStaffWise?id=<?php echo $function->dataEncryption($rowMarketingUserName['user_id']); ?>" target="_blank"><?php echo $rowMarketingUserName['full_name']; ?></a></td>
																	<td><?php echo $rowLocation['location_name']; ?></td>
																	<td><a href="listMarketingDataDmWise?id=<?php echo $function->dataEncryption($rowUserName['user_id']); ?>" target="_blank"><?php echo $userFullName; ?></a></td>
																	<td><?php echo $rowMarketingLeadDetails['customer_name']; ?></td>
																	<td><?php echo $rowMarketingLeadDetails['business_name']; ?></td> 
																	<td><?php echo $rowMarketingLeadDetails['proprietor_name']; ?></td>
																	<td><?php echo $rowMarketingLeadDetails['business_nature']; ?></td>
																	<td><?php echo $rowMarketingLeadDetails['address']; ?></td>
																	<td><?php echo $rowMarketingLeadDetails['mobile']." / ".$rowMarketingLeadDetails['whatsapp']; ?></td>
																	<td><?php echo $rowMarketingLeadDetails['it_file']; ?></td>
																	<td><?php echo $rowMarketingLeadDetails['gst_file']; ?></td>
																	<td><?php echo $rowMarketingLeadDetails['existing_loan']; ?></td>
																	<td><?php echo $rowMarketingLeadDetails['interested_for_service_product']; ?></td>
																	<td><?php echo $rowMarketingLeadDetails['customer_rating']; ?></td>  
																	<td>
																		<?php
																			if($rowMarketingLeadDetails['image_file']!="")
																			{
																		?>
																			<a href="https://systemmarket.lenstax.com/userPanel/marketingPhoto/<?php echo $rowMarketingLeadDetails['image_file']; ?>" target="_blank">Download</a>
																		<?php
																			}
																			else
																			{
																				echo "No File";
																			}
																		?>
																	</td>
																	<td>
																		<?php
																	 		if($rowMarketingLeadDetails['status']==0) 
																	 		{
																	 			echo "Pending";
																	 		}
																	 		else if($rowMarketingLeadDetails['status']==1) 
																	 		{
																	 			echo "Positive";
																	 		}
																	 		else if($rowMarketingLeadDetails['status']==2)
																	 		{
																	 			echo "Negative";
																	 		}
																	 		else if($rowMarketingLeadDetails['status']==3)
																	 		{
																	 			echo "Proceed to Customer"; 
																	 		}
																	 		else
																	 		{
																	 			echo "Process";
																	 		}
																	 	?>
																 	</td>
																 	<td class="product-action">
																 		<?php
																			if($rowMarketingLeadDetails['dm_approval']=="0")
																			{
																		?>
																				<input type="button" onclick="approveData(<?php echo $counter;?>);" value="Approve" class="btn mr-1 mb-1 btn-success btn-sm waves-effect waves-light">
																				<input type="button" onclick="declineData(<?php echo $counter;?>);" value="Decline" class="btn mr-1 mb-1 btn-warning btn-sm waves-effect waves-light">
																		<?php
																			}
																			else
																			{
																				if($rowMarketingLeadDetails['dm_approval']=="1") 
																				{
																					echo "Approved";
																				}
																				else
																				{
																					echo "Declined";
																				}
																			}
																		?>
																	</td>
																 	<td>
																 		<?php
																			if($rowMarketingLeadDetails['dm_approval']!="0" && $rowMarketingLeadDetails['status']!="3") 
																			{
																		?>
																				<a href="viewMarketingData?value=<?php echo $function->dataEncryption($rowMarketingLeadDetails['id']);?>" target='_blank'><i class="feather icon-eye"></i></a>
																				<a href="editMarketingData?value=<?php echo $function->dataEncryption($rowMarketingLeadDetails['id']);?>" target='_blank'><i class="feather icon-edit"></i></a>
																			 	<!-- <span class="action-delete" onclick="viewData('<?php echo $function->dataEncryption($rowMarketingLeadDetails['id']);?>');"><i class="feather icon-eye"></i></span>
																				<span class="action-edit" onclick="editData('<?php echo $function->dataEncryption($rowMarketingLeadDetails['id']);?>');"><i class="feather icon-edit"></i></span> -->
																		<?php
																			}
																		?>
																	</td>
																</tr>
													<?php 
																$counter++; 
																}
															}
														}
														else 
														{
															$marKetingUser = mysqli_query($conn,"select * from user_maketing_table where parent_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
															while($rowMarketingUser = mysqli_fetch_array($marKetingUser))
															{
																$selectMarketingLeadDetails = mysqli_query($conn,"select * from marketing_details_data where added_by='".$rowMarketingUser['user_id']."'and status!='3' and dm_approval!='2' and added_date_time between '".$startDate."' and '".$endDate."'");
																while($rowMarketingLeadDetails = mysqli_fetch_assoc($selectMarketingLeadDetails))
																{
																	$marKetingUserName = mysqli_query($conn,"select user_id,full_name, parent_id, branch_id from user_maketing_table where user_id='".$rowMarketingLeadDetails['added_by']."'");
																	$rowMarketingUserName = mysqli_fetch_array($marKetingUserName);

																	$username = mysqli_query($conn,"select user_id,first_name,last_name from user_table where user_id='".$rowMarketingUserName['parent_id']."'");
																	$rowUserName = mysqli_fetch_array($username);

																	$userFullName = $rowUserName['first_name']." ".$rowUserName['last_name'];

																	$selectLocation = mysqli_query($conn,"select * from marketing_staff_location_details where location_id='".$rowMarketingUserName['branch_id']."'");
																	$rowLocation = mysqli_fetch_array($selectLocation);
													?>
																	<tr>
																		<td>
																			<?php echo $rowMarketingLeadDetails['id']; ?>
																			<input type="hidden" id="valueId<?php echo $counter;?>" value="<?php echo $function->dataEncryption($rowMarketingLeadDetails['id']); ?>">	
																		</td>
																		<td><?php echo $rowMarketingLeadDetails['added_date_time']; ?></td>
																		<td><a href="listMarketingDataMarketingStaffWise?id=<?php echo $function->dataEncryption($rowMarketingUserName['user_id']); ?>" target="_blank"><?php echo $rowMarketingUserName['full_name']; ?></a></td>
																		<td><?php echo $rowLocation['location_name']; ?></td>
																		<td><a href="listMarketingDataDmWise?id=<?php echo $function->dataEncryption($rowUserName['user_id']); ?>" target="_blank"><?php echo $userFullName; ?></a></td>
																		<td><?php echo $rowMarketingLeadDetails['customer_name']; ?></td>
																		<td><?php echo $rowMarketingLeadDetails['business_name']; ?></td> 
																		<td><?php echo $rowMarketingLeadDetails['proprietor_name']; ?></td>
																		<td><?php echo $rowMarketingLeadDetails['business_nature']; ?></td>
																		<td><?php echo $rowMarketingLeadDetails['address']; ?></td>
																		<td><?php echo $rowMarketingLeadDetails['mobile']." / ".$rowMarketingLeadDetails['whatsapp']; ?></td>
																		<td><?php echo $rowMarketingLeadDetails['it_file']; ?></td>
																		<td><?php echo $rowMarketingLeadDetails['gst_file']; ?></td>
																		<td><?php echo $rowMarketingLeadDetails['existing_loan']; ?></td>
																		<td><?php echo $rowMarketingLeadDetails['interested_for_service_product']; ?></td>
																		<td><?php echo $rowMarketingLeadDetails['customer_rating']; ?></td>  
																		<td>
																			<?php
																				if($rowMarketingLeadDetails['image_file']!="")
																				{
																			?>
																				<a href="https://systemmarket.lenstax.com/userPanel/marketingPhoto/<?php echo $rowMarketingLeadDetails['image_file']; ?>" target="_blank">Download</a>
																			<?php
																				}
																				else
																				{
																					echo "No File";
																				}
																			?>
																		</td>
																		<td>
																			<?php
																		 		if($rowMarketingLeadDetails['status']==0) 
																		 		{
																		 			echo "Pending";
																		 		}
																		 		else if($rowMarketingLeadDetails['status']==1) 
																		 		{
																		 			echo "Positive";
																		 		}
																		 		else if($rowMarketingLeadDetails['status']==2) 
																		 		{
																		 			echo "Negative";
																		 		}
																		 		else if($rowMarketingLeadDetails['status']==3)
																		 		{
																		 			echo "Proceed to Customer";
																		 		}
																		 		else
																		 		{
																		 			echo "Process";
																		 		}
																		 	?>
																	 	</td>
																	 	<td class="product-action">
																	 		<?php
																				if($rowMarketingLeadDetails['dm_approval']=="0") 
																				{
																			?>
																					<input type="button" onclick="approveData(<?php echo $counter;?>);" value="Approve" class="btn mr-1 mb-1 btn-success btn-sm waves-effect waves-light">
																					<input type="button" onclick="declineData(<?php echo $counter;?>);" value="Decline" class="btn mr-1 mb-1 btn-warning btn-sm waves-effect waves-light">
																			<?php
																				}
																				else
																				{
																					if($rowMarketingLeadDetails['dm_approval']=="1")
																					{
																						echo "Approved";
																					}
																					else
																					{
																						echo "Declined";
																					}
																				}
																			?>
																		</td>
																	 	<td>
																	 		<?php
																				if($rowMarketingLeadDetails['dm_approval']!="0" && $rowMarketingLeadDetails['status']!="3") 
																				{
																			?>
																					<a href="viewMarketingData?value=<?php echo $function->dataEncryption($rowMarketingLeadDetails['id']);?>" target='_blank'><i class="feather icon-eye"></i></a>
																					<a href="editMarketingData?value=<?php echo $function->dataEncryption($rowMarketingLeadDetails['id']);?>" target='_blank'><i class="feather icon-edit"></i></a>
																					<!-- <span class="action-delete" onclick="viewData('<?php echo $function->dataEncryption($rowMarketingLeadDetails['id']);?>');"><i class="feather icon-eye"></i></span>
																					<span class="action-edit" onclick="editData('<?php echo $function->dataEncryption($rowMarketingLeadDetails['id']);?>');"><i class="feather icon-edit"></i></span> -->
																			<?php
																				}
																			?>
																		</td>
																	</tr>
													<?php 
																$counter++; 
																}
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
			function approveData(x)
			{
				if(confirm("Are You Sure You Want To Approve?"))
				{
					valueId = document.getElementById("valueId"+x).value;
					var datastring="statusRole=approveDatabyDM&valueId="+valueId;  
					$.ajax({
						url: "backendFilesFolders/updateStatusMarketingData",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
							location.reload();
						}
					});
				}
			}
			function declineData(x)
			{
				if(confirm("Are You Sure You Want To Deline?"))  
				{
					valueId = document.getElementById("valueId"+x).value;
					var datastring="statusRole=declineDatabyDM&valueId="+valueId;
					$.ajax({
						url: "backendFilesFolders/updateStatusMarketingData",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
							location.reload();
						}
					});
				}
			}
			/*function editData(x)
			{
				location.href="editMarketingData?value="+x;
			}
			function viewData(x)
			{
				location.href="viewMarketingData?value="+x;
			}*/
		</script>
	</body>
</html>
<?php
	}
?>