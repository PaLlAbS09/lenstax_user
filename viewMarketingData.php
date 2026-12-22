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
		$mainPageName = "Marketing Lead Details";
		$subPageName = "View Marketing Lead Details"; 

		$leadId = $function->dataDecryption($_GET['value']);
		$selectData = mysqli_query($conn,"select * from marketing_details_data where id='".$leadId."'");
		$rowData = mysqli_fetch_array($selectData);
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
		<link rel="shortcut icon" type="image/x-icon" href="../../../app-assets/images/ico/favicon.ico">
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
			function editDetails()
			{
				document.getElementById("updateServicePaymentButton").style.display = "none";
				document.getElementById("loadingUpdateServicePaymentButton").style.display = "block";
				
				document.getElementById("formId").submit();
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
				<div class="content-header row">
					<div class="content-header-left col-md-9 col-12 mb-2">
						<div class="row breadcrumbs-top">
							<div class="col-12">
								<h2 class="content-header-title float-left mb-0">Marketing Data</h2>
								<div class="breadcrumb-wrapper col-12">
									<ol class="breadcrumb">
										<li class="breadcrumb-item"><a href="index">Home</a></li>
										<li class="breadcrumb-item"><a href="orders-list-view">Marketing Lead Details</a></li> 
										<li class="breadcrumb-item active">View Marketing Lead Details</li>
									</ol>
								</div>
							</div>
						</div>
					</div>
					<div class="content-header-right text-md-right col-md-3 col-12 d-md-block d-none"> 
						<div class="form-group breadcrum-right">
							<div class="dropdown">
								<button class="btn-icon btn btn-primary btn-round btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="feather icon-settings"></i></button>
								<div class="dropdown-menu dropdown-menu-right"><a class="dropdown-item" href="#">Chat</a><a class="dropdown-item" href="#">Email</a><a class="dropdown-item" href="#">Calendar</a></div>
							</div>
						</div>
					</div>
				</div>
				<div class="content-body">
					<!-- Dashboard Ecommerce Starts -->
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Marketing Data</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="backendFilesFolders/editMarketingDataBackend" method="POST" enctype="multipart/form-data">
												<div class="form-body">
													<div class="row">
														<div class="col-12 col-sm-6"> 
															<div class="card">
								                                <div class="card-content">
								                                    <div class="card-body">
								                                        <div class="card-text">
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Customer Name</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['customer_name'];?></dd> 
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Business Name</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['business_name'];?></dd>
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Proprietor Name</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['proprietor_name'];?></dd>
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Business Nature</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['business_nature'];?></dd> 
								                                            </dl>
								                                            <?php
								                                            	$selectLocation = mysqli_query($conn,"select * from marketing_location_details where location_id ='".$rowData['main_location_id']."'");
								                                            	$rowLocation = mysqli_fetch_array($selectLocation);
								                                            ?>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Main Location</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowLocation['location_name'];?></dd>
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Address</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['address'];?></dd>
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Mobile Number</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['mobile'];?></dd> 
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Alternate Mobile Number</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['alt_mobile'];?></dd>
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">WhatsaApp Number</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['whatsapp'];?></dd>
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Have IT File?</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['it_file'];?></dd>
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Have GST?</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['gst_file'];?></dd> 
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Have Any Loan?</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['existing_loan'];?></dd> 
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Day Need to Call</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['day_need_to_call'];?></dd> 
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Schedule for Appointment On</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['schedule_for_appointment'];?></dd> 
								                                            </dl>
								                                        </div> 
								                                    </div>
								                                </div>
								                            </div>
							                            </div>
														<div class="col-12 col-sm-6">
															<div class="card">
								                                <div class="card-content">
								                                    <div class="card-body">
								                                        <div class="card-text">
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Interested for Increasing?</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['interest_to_increase'];?></dd>
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">How Much to Increase?</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['how_much_increase'];?></dd>
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Interested to Take Loan?</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['interested_to_take_loan'];?></dd>
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Interested to Buy Big Vehicle?</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['interested_in_big_vehicle'];?></dd>
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Interested to Buy Old Vehicle?</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['interested_in_old_vehicle'];?></dd>
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Know about Lenstax?</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['known_about_lenstax'];?></dd>
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Know about LendingLap?</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['known_about_lendinglap'];?></dd>
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Know about Chakkabazar?</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['known_about_chakkabazar'];?></dd>
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Interested in Which Product/Services?</dt> 
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['interested_for_service_product'];?></dd>
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Customer Rating</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6"><?php echo $rowData['customer_rating']." Star";?></dd>
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Assign to Expert</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <?php
								                                                	$expertUsername = mysqli_query($conn,"select user_id,first_name,last_name from user_table where user_id='".$rowData['assign_expert']."'");
																					$rowExpertUserName = mysqli_fetch_array($expertUsername);
																					$expertName = $rowExpertUserName['first_name']." ".$rowExpertUserName['last_name'];
								                                                ?>
								                                                <dd class="col-sm-6"><?php echo $expertName;?></dd>
								                                            </dl>
								                                            <dl class="row">
								                                                <dt class="col-sm-5">Status</dt>
								                                                <dt class="col-sm-1">:</dt>
								                                                <dd class="col-sm-6">
								                                                	<?php
								                                                		if($rowData['status']=="0")
								                                                		{
								                                                			echo "Pending";
								                                                		}
								                                                		else if($rowData['status']=="1")
								                                                		{
								                                                			echo "Positive";
								                                                		}
								                                                		else if($rowData['status']=="2")
								                                                		{
								                                                			echo "Negetive";
								                                                		}
								                                                		else if($rowData['status']=="3")
								                                                		{
								                                                			echo "Proceed To Customer";
								                                                		}
								                                                		else if($rowData['status']=="4")
								                                                		{
								                                                			echo "Process";
								                                                		}
								                                                	?>								                                                		
								                                                </dd>
								                                            </dl>
								                                        </div>
								                                    </div>
								                                </div>
								                            </div>
							                            </div>
													</div>
													<div class="row">
														<div class="col-md-8 offset-md-5">
															<a href="editMarketingData?value=<?php echo $function->dataEncryption($rowData['id']); ?>"><button type="button" class="btn btn-primary mr-1 mb-1">Edit Data</button></a>
														</div>
													</div>
												</div>
											</form>
										</div>
									</div> 
								</div>
							</div>
							<div class="col-md-12 col-12 ">
								<div class="card">
									<div class="card-header">
										<div class="card-title mb-2">Follow-up Details</div> 
									</div>
									<div class="card-body">
										<div class="table-responsive"> 
											<table class="table zero-configuration" id="customer_table">
												<thead>
													<tr>
														<th>#</th>
														<th>Date</th>
														<th>Followed Up By</th>
														<th>Remarks</th>
														<th>Voice Record</th>
														<th>Document</th>
														<th>File</th>
														<th>Document</th>
														<th>File</th> 
													</tr>
												</thead>
												<tbody>
												<?php
													$counter = 1;
													$cate = mysqli_query($conn,"SELECT * FROM marketing_lead_followup where lead_id='".$leadId."' ORDER BY id");
													while($order = mysqli_fetch_assoc($cate))
													{
														$username = mysqli_query($conn,"SELECT * FROM user_table where user_id='".$order['upload_by']."'");
														$rowUsername = mysqli_fetch_array($username);

														$fullName = $rowUsername['first_name']." ".$rowUsername['last_name'];
												?>
													<tr>
														<td><?php echo $counter;?></td>
														<td><?php echo $order['upload_date_time']; ?></td>
														<td><?php echo $fullName; ?></td>
														<td><?php echo htmlentities($order['remarks']); ?></td>
														<td> 
														<?php
															if($order['voice_record']!="")
															{
														?>
															<a href="uploadMarketingRecord/<?php echo $order['voice_record']; ?>" download>Download</a>
														<?php
															}
															else
															{
																echo "No File";
															}
														?>
														</td>
														<td><?php echo htmlentities($order['file_details_1']); ?></td>
														<td>
														<?php
															if($order['file_name_1']!="")
															{
														?>
															<a href="uploadMarketingRecord/<?php echo $order['file_name_1']; ?>" download>Download</a> 
														<?php
															}
															else
															{
																echo "No File";
															}
														?>
														</td>
														<td><?php echo htmlentities($order['file_details_2']); ?></td> 
														<td>
														<?php
															if($order['file_name_2']!="")
															{
														?>
															<a href="uploadMarketingRecord/<?php echo $order['file_name_2']; ?>" download>Download</a>
														<?php
															}
															else
															{
																echo "No File";
															}
														?>
														</td>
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
							<div class="col-md-12 col-12 ">
								<div class="card">
									<div class="card-header">
										<div class="card-title mb-2">Assigned Expert Details</div> 
									</div>
									<div class="card-body">
										<div class="table-responsive"> 
											<table class="table zero-configuration" id="customer_table">
												<thead>
													<tr>
														<th>ID</th>
														<th>Assigned To</th>
														<th>Assigned By</th>
														<th>Assigned Date Time</th> 
													</tr>
												</thead>
												<tbody>
												<?php
													$counter = 1;
													$cate = mysqli_query($conn,"SELECT * FROM marketing_expert_log_table where lead_id='".$leadId."' ORDER BY id");
													while($order = mysqli_fetch_assoc($cate))
													{
	                                                	$expertUsername = mysqli_query($conn,"select user_id,first_name,last_name from user_table where user_id='".$order['assign_expert']."'");
														$rowExpertUserName = mysqli_fetch_array($expertUsername);
														$expertName = $rowExpertUserName['first_name']." ".$rowExpertUserName['last_name'];

	                                                	$username = mysqli_query($conn,"select user_id,first_name,last_name from user_table where user_id='".$order['assigned_by']."'");
														$rowUserName = mysqli_fetch_array($username);
														$userFullName = $rowUserName['first_name']." ".$rowUserName['last_name'];
                                                ?>
													<tr>
														<td><?php echo $order['lead_id'];?></td>
														<td><?php echo $expertName;?></td>
														<td><?php echo $userFullName;?></td>
														<td><?php echo $order['assigned_date_time'];?></td>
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