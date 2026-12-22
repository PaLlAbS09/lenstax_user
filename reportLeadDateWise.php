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
		if(in_array(87, $user_roles))
		{
			$mainPageName = "Lead Report";
			$subPageName = "Report Date Wise";
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Report Lead Date Wise | Lenstax</title>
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
				<div class="content-body">
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Report Lead Date Wise</h4> 
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" method="POST" action="reportLeadDateWise">
												<div class="form-body">
													<div class="row">
														<div class="col-6"> 
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Employee</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="userId" name="userId" class="select2 form-control">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Employee </option>
																		<?php
																			if($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='7')
																			{
																				$selectEmployee = mysqli_query($conn,"select * from user_table where status='ACTIVE'");
																			}
																			else
																			{
																				$selectEmployee = mysqli_query($conn,"select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
																			}
																			while($rowEmployee = mysqli_fetch_array($selectEmployee))
																			{
																		?>	
																			<option value="<?php echo $rowEmployee['user_id'];?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowEmployee['first_name']." ".$rowEmployee['middle_name']." ".$rowEmployee['last_name'];?></option>
																		<?php
																			}
																		?>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-users"></i>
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
																	<span>Start Date</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="date" id="startDate" class="form-control" name="startDate" placeholder="Start Date">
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
																	<span>End Date</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="date" id="endDate" class="form-control" name="endDate" placeholder="End Date">
																		<div class="form-control-position">
																			<i class="feather icon-edit"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-8 offset-md-4">
															<button type="submit" class="btn bg-gradient-primary mr-1 mb-1 waves-effect waves-light">Search</button>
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
					if($_POST['userId']!="" || $_POST['startDate']!="" && $_POST['endDate']!="")
					{
				?>
					<section id="basic-selectors">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Lead List View</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped dataex-html5-selectors">
													<thead>
														<tr>
															<th>Employee Name</th>
															<th>Pending</th>
															<th>Process</th>
															<th>Positive</th>
															<th>Wrong</th>
															<th>Negative</th>
															<th>Close</th>
															<th>Voice Uploaded</th>
															<th>Total</th>
														</tr>
													</thead>
													<tbody>
													<?php 
														if($_POST['userId']!="")
														{
															$select = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$_POST['userId']."' order by first_name asc");
														}
														else
														{															
															$select = mysqli_query($conn,"select * from user_table where status='ACTIVE' order by first_name asc");														
														}
														while($row = mysqli_fetch_array($select))
														{
															$leadPending = 0;
															$leadProcess = 0;
															$leadWrong = 0;
															$leadPositive = 0;
															$leadNegative = 0;
															$leadProceedToCustomer = 0;
															$leadActionTaken = 0;	
															$total = 0;	
															
															if($_POST['startDate']!="" && $_POST['endDate']!="") 
															{
																$selectLeadDetails = mysqli_query($conn,"select * from new_lead where assign_to='".$row['user_id']."' and modify_on between '".$_POST['startDate']." 00:00:00' and '".$_POST['endDate']." 23:59:59'");
															}
															else
															{
																$selectLeadDetails = mysqli_query($conn,"select * from new_lead where assign_to='".$row['user_id']."'");
															}
															while($rowLeadDetails = mysqli_fetch_array($selectLeadDetails))
															{
																if($rowLeadDetails['status']=="Pending")
																{
																	$leadPending = $leadPending+1;
																}
																else if($rowLeadDetails['status']=="Process")
																{
																	$leadProcess = $leadProcess+1;
																}
																else if($rowLeadDetails['status']=="Positive")
																{
																	$leadPositive = $leadPositive+1;
																}
																else if($rowLeadDetails['status']=="Wrong Lead")
																{
																	$leadWrong = $leadWrong+1;
																}
																else if($rowLeadDetails['status']=="Negetive")
																{
																	$leadNegative = $leadNegative+1;
																}
																else if($rowLeadDetails['status']=="Proceed To Customer")
																{
																	$leadProceedToCustomer = $leadProceedToCustomer+1;
																}	
															}
															$leadActionTaken = mysqli_num_rows(mysqli_query($conn,"select * from new_lead_call_record where upload_by='".$_POST['userId']."' and upload_date between '".$_POST['startDate']."' and '".$_POST['endDate']."' and voice_record not in ('')"));
															$selectUser = mysqli_query($conn, "SELECT * FROM user_table WHERE user_id='".$order['assign_to']."'");
															while($rowUser = mysqli_fetch_assoc($selectUser))
															{
																$first_name = $rowUser['first_name'];
																$last_name = $rowUser['last_name'];
																$middle_name = $rowUser['middle_name'];
															}
															
															$total = $leadPending+$leadProcess+$leadWrong+$leadNegative+$leadProceedToCustomer+$leadPositive;
															
															if($total>0)
															{
													?>
														<tr>
															<td class="product-name"><?php echo $row['first_name']." ".$row['middle_name']." ".$row['last_name']; ?></td>
															<td><?php echo $leadPending; ?></td>
															<td><?php echo $leadProcess; ?></td>
															<td><?php echo $leadPositive; ?></td>
															<td><?php echo $leadWrong; ?></td>
															<td><?php echo $leadNegative; ?></td>
															<td><?php echo $leadProceedToCustomer; ?></td>
															<td><?php echo $leadActionTaken; ?></td>
															<td><?php echo $total; ?></td>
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
					</section> 
				<?php
					}
				?>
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
	</body>
</html>
<?php
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		}
	}
?>