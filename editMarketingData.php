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
		if(in_array(115, $user_roles))
		{
			$mainPageName = "Marketing Lead";
			$subPageName = "Edit Marketing Lead Details";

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
			function addNewUserDetails()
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
										<li class="breadcrumb-item active">Edit Marketing Lead Details</li>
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
										<h4 class="card-title">Update Marketing Data</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="backendFilesFolders/editMarketingDataBackend" method="POST" enctype="multipart/form-data">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Customer Name</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="customerName" name="customerName" placeholder="Customer Name" class="form-control" value="<?php echo $rowData['customer_name'];?>" required>
																		<input type="hidden" id="leadId" name="leadId" value="<?php echo $_GET['value'];?>">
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
																	<span>Business Name</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="businessName" name="businessName" placeholder="Business Name" class="form-control" value="<?php echo $rowData['business_name'];?>" required>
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
																	<span>Proprietor Name</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="proprietorName" name="proprietorName" placeholder="Proprietor Name" class="form-control" value="<?php echo $rowData['proprietor_name'];?>" required>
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
																	<span>Business Nature</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="businessNature" name="businessNature" placeholder="Business Nature" class="form-control" value="<?php echo $rowData['business_nature'];?>" required> 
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
																	<span>Main Location</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" id="location" name="location">
																			<option value="">Select Location</option>
																			<?php
																				$selectLocation = mysqli_query($conn,"select * from marketing_location_details where status='1'");
																				while($rowLocation = mysqli_fetch_array($selectLocation))
																				{
																			?>
																			<option value="<?php echo $rowLocation['location_id'];?>" <?php if($rowData['main_location_id']==$rowLocation['location_id']){echo "selected";}?>><?php echo $rowLocation['location_name'];?></option>
																			<?php
																				}
																			?>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-edit"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Address</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<textarea id="address" name="address" placeholder="Address" class="form-control" required><?php echo $rowData['address'];?></textarea>
																		<div class="form-control-position">
																			<i class="feather icon-map"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Mobile Number</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" id="contact" name="contact" placeholder="Mobile Number" class="form-control" value="<?php echo $rowData['mobile'];?>">
																		<div class="form-control-position">
																			<i class="feather icon-at-sign"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row"> 
																<div class="col-md-4">
																	<span>Alternate Mobile Number</span> 
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" id="altcontact" name="altcontact" placeholder="Alternate Mobile" class="form-control" required value="<?php echo $rowData['alt_mobile'];?>">
																		<div class="form-control-position">
																			<i class="feather icon-smartphone"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row"> 
																<div class="col-md-4">
																	<span>WhatsaApp Number</span> 
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" id="whatsapp" name="whatsapp" placeholder="WhatsaApp Number" class="form-control" required value="<?php echo $rowData['whatsapp'];?>">
																		<div class="form-control-position">
																			<i class="feather icon-smartphone"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Have IT File?</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" id="itFile" name="itFile">
																			<option value="">Select Status</option>
																			<option value="Yes" <?php if($rowData['it_file']=="Yes"){echo "selected";}?>>Yes</option>
																			<option value="No" <?php if($rowData['it_file']=="No"){echo "selected";}?>>No</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-edit"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Have GST?</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" id="gst" name="gst">
																			<option value="">Select Status</option>
																			<option value="Yes" <?php if($rowData['gst_file']=="Yes"){echo "selected";}?>>Yes</option>
																			<option value="No" <?php if($rowData['gst_file']=="No"){echo "selected";}?>>No</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-edit"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Have Any Loan?</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" id="existingLoan" name="existingLoan">
																			<option value="">Select Status</option>
																			<option value="Yes" <?php if($rowData['existing_loan']=="Yes"){echo "selected";}?>>Yes</option>
																			<option value="No" <?php if($rowData['existing_loan']=="No"){echo "selected";}?>>No</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-edit"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Interested for Increasing?</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" id="interestToIncrease" name="interestToIncrease">
																			<option value="">Select Status</option>
																			<option value="Yes" <?php if($rowData['interest_to_increase']=="Yes"){echo "selected";}?>>Yes</option>
																			<option value="No" <?php if($rowData['interest_to_increase']=="No"){echo "selected";}?>>No</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-edit"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>How Much to Increase?</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="howMuchIncrease" name="howMuchIncrease" placeholder="How Much to Increase?" class="form-control" value="<?php echo $rowData['how_much_increase'];?>" required>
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
																	<span>Interested to Take Loan?</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" id="interestToTakeLoan" name="interestToTakeLoan">
																			<option value="">Select Status</option>
																			<option value="Yes" <?php if($rowData['interested_to_take_loan']=="Yes"){echo "selected";}?>>Yes</option>
																			<option value="No" <?php if($rowData['interested_to_take_loan']=="No"){echo "selected";}?>>No</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-edit"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Interested to Buy Big Vehicle?</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" id="interestToBuyBigVehicle" name="interestToBuyBigVehicle">
																			<option value="">Select Status</option>
																			<option value="Yes" <?php if($rowData['interested_in_big_vehicle']=="Yes"){echo "selected";}?>>Yes</option>
																			<option value="No" <?php if($rowData['interested_in_big_vehicle']=="No"){echo "selected";}?>>No</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-edit"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Interested to Buy Old Vehicle?</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" id="interestToBuyOldVehicle" name="interestToBuyOldVehicle">
																			<option value="">Select Status</option>
																			<option value="Yes" <?php if($rowData['interested_in_old_vehicle']=="Yes"){echo "selected";}?>>Yes</option>
																			<option value="No" <?php if($rowData['interested_in_old_vehicle']=="No"){echo "selected";}?>>No</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-edit"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Know about Lenstax?</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" id="knowAboutLenstax" name="knowAboutLenstax">
																			<option value="">Select Status</option>
																			<option value="Yes" <?php if($rowData['known_about_lenstax']=="Yes"){echo "selected";}?>>Yes</option>
																			<option value="No" <?php if($rowData['known_about_lenstax']=="No"){echo "selected";}?>>No</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-edit"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Know about LendingLap?</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" id="knowAboutLendingLap" name="knowAboutLendingLap">
																			<option value="">Select Status</option>
																			<option value="Yes" <?php if($rowData['known_about_lendinglap']=="Yes"){echo "selected";}?>>Yes</option>
																			<option value="No" <?php if($rowData['known_about_lendinglap']=="No"){echo "selected";}?>>No</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-edit"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Know about Chakkabazar?</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" id="knowAboutChakkabazar" name="knowAboutChakkabazar">
																			<option value="">Select Status</option>
																			<option value="Yes" <?php if($rowData['known_about_chakkabazar']=="Yes"){echo "selected";}?>>Yes</option>
																			<option value="No" <?php if($rowData['known_about_chakkabazar']=="No"){echo "selected";}?>>No</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-edit"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Interested in Which Product/Services?</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="interestInProductServices" name="interestInProductServices" placeholder="Interested in Which Product/Services?" class="form-control" value="<?php echo $rowData['interested_for_service_product'];?>" required>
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
																	<span>Customer Rating</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="customerRating" name="customerRating" placeholder="Customer Rating" class="form-control" value="<?php echo $rowData['customer_rating'];?>" disabled> 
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
																	<span style="color: #ea5455;"><b>Status</b></span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" id="statusSelect" name="statusSelect">
																			<option value="">Select Status</option>
																			<option value="0" <?php if($rowData['status']=="0"){echo "selected";}?>>Pending</option>
																			<option value="4" <?php if($rowData['status']=="4"){echo "selected";}?>>Process</option>
																			<option value="1" <?php if($rowData['status']=="1"){echo "selected";}?>>Positive</option>
																			<option value="2" <?php if($rowData['status']=="2"){echo "selected";}?>>Negetive</option>
																			<option value="3" <?php if($rowData['status']=="3"){echo "selected";}?>>Proceed To Customer</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-edit"></i> 
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row"> 
														<div class="col-6">
															<div class="form-group row"> 
																<div class="col-md-4">
																	<span>Day Need to Call</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="date" id="dayNeedToCall" name="dayNeedToCall" value="<?php echo $rowData['day_need_to_call'];?>" class="form-control">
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
																	<span>Schedule for Appointment</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="date" id="scheduleForAppointment" name="scheduleForAppointment" value="<?php echo $rowData['schedule_for_appointment'];?>" class="form-control">
																		<div class="form-control-position">
																			<i class="feather icon-user"></i> 
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-12">
															<div class="form-group row"> 
																<div class="col-md-2">
																	<span>Remarks</span>
																</div>
																<div class="col-md-10">
																	<div class="position-relative has-icon-left">
																		<textarea id="remarks" name="remarks" placeholder="Remarks" class="form-control" required></textarea>
																		<div class="form-control-position">
																			<i class="feather icon-edit"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>														
													</div>
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Assign To </span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select class="form-control" id="assignTo" name="assignTo">
																			<option value="">Select Expert</option>
																		<?php
																			$sqlUserDetails = mysqli_query($conn,"SELECT * FROM user_table where status='ACTIVE' and user_id not in ('1000001','1000029','1000063','1000076','1000089') order by first_name" );
																			while($rowUserDetails = mysqli_fetch_assoc($sqlUserDetails))
																			{     
																		?>
																				<option value="<?php echo $rowUserDetails['user_id'];?>" <?php if($rowUserDetails['user_id']==$rowData['assign_expert']){echo "selected";}?>><?php echo $rowUserDetails['first_name']." ".$rowUserDetails['last_name'];?></option>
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
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Upload Voice Record</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="file" id="uploadVoiceRecord" name="uploadVoiceRecord" class="form-control">
																		<div class="form-control-position">
																			<i class="feather icon-edit"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Details Document 1</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="uploadDetailsDocument1" name="uploadDetailsDocument1" class="form-control" placeholder="Details Document">
																		<div class="form-control-position">
																			<i class="feather icon-edit"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Upload Document 1</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="file" id="uploadDocument1" name="uploadDocument1" class="form-control">
																		<div class="form-control-position">
																			<i class="feather icon-edit"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>														
													</div>
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Details Document 2</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="uploadDetailsDocument2" name="uploadDetailsDocument2" class="form-control" placeholder="Details Document">
																		<div class="form-control-position">
																			<i class="feather icon-edit"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Upload Document 2</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="file" id="uploadDocument2" name="uploadDocument2" class="form-control">
																		<div class="form-control-position">
																			<i class="feather icon-edit"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>														
													</div>
													<div class="row">
														<div class="col-md-8 offset-md-5">
															<button type="button" onclick="addNewUserDetails();" id="updateServicePaymentButton" class="btn btn-primary mr-1 mb-1">Update Data</button>
															<button style="display:none;" id="loadingUpdateServicePaymentButton" class="btn btn-danger mb-1" type="button" disabled>
																<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																Loading...
															</button>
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
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='editMarketingStaff';</script>"; 
		}	
	}
?>