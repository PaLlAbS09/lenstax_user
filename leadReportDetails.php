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
		if(in_array(85, $user_roles))
		{
			$mainPageName = "Lead Report";
			$subPageName = "Report Details";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Lead Report Details | Lenstax</title>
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
										<h4 class="card-title">Report Details</h4> 
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" method="POST" action="leadReportDetails">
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
																				$selectEmployee = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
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
														<div class="col-6"> 
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Status</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="status" name="status" class="select2 form-control">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Status </option>
																			<option value="Pending">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pending</option>
																			<option value="Process">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Process</option>
																			<option value="Positive">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Positive</option>
																			<option value="Wrong Lead">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Wrong Lead</option>
																			<option value="Negetive">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Negetive</option>
																			<option value="Proceed To Customer">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Proceed To Customer</option>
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
					if($_POST['userId']!="" || $_POST['status']!="" || $_POST['startDate']!="" && $_POST['endDate']!="")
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
															<th>Lead ID</th>
															<th>Lead Name</th>
															<th>Contact</th>
															<th>Address</th>
															<th>Category</th>
															<th>Employee Name</th>
															<th>Status</th>
															<th></th>
														</tr>
													</thead>
													<tbody>
													<?php
														$whereClause = "";
														if($_POST['userId']!="")
														{
															$whereClause = "assign_to='".$_POST['userId']."'";
														}
														if($_POST['status']!="")
														{
															if($whereClause!="")
															{
																$whereClause = $whereClause." and status='".$_POST['status']."'";
															}
															else
															{
																$whereClause = "status='".$_POST['status']."'";
															}
														}
														if($_POST['startDate']!="" && $_POST['endDate']=="")
														{
															if($whereClause!="")
															{
																$whereClause = $whereClause." and modify_on between '".$_POST['startDate']." 00:00:00' and '".$_POST['startDate']." 23:59:59'";
															}
															else
															{
																$whereClause = "modify_on between '".$_POST['startDate']." 00:00:00' and '".$_POST['startDate']." 23:59:59'";
															}
														}
														else if($_POST['startDate']=="" && $_POST['endDate']!="")
														{
															if($whereClause!="")
															{
																$whereClause = $whereClause." and modify_on between '".$_POST['endDate']." 00:00:00' and '".$_POST['endDate']." 23:59:59'";
															}
															else
															{
																$whereClause = "modify_on between '".$_POST['endDate']." 00:00:00' and '".$_POST['endDate']." 23:59:59'";
															}
														}
														else
														{
															if($whereClause!="")
															{
																$whereClause = $whereClause." and modify_on between '".$_POST['startDate']." 00:00:00' and '".$_POST['endDate']." 23:59:59'";
															}
															else
															{
																$whereClause = "modify_on between '".$_POST['startDate']." 00:00:00' and '".$_POST['endDate']." 23:59:59'";
															}
														}
														$selectLeadDetails = mysqli_query($conn,"select * from new_lead where ".$whereClause);
														while($rowLeadDetails = mysqli_fetch_array($selectLeadDetails))
														{
															$selectUser = mysqli_query($conn, "SELECT * FROM user_table WHERE user_id='".$rowLeadDetails['assign_to']."'");
															$rowUser = mysqli_fetch_assoc($selectUser);
															$selectOccupation = mysqli_query($conn, "SELECT * FROM occupation_details WHERE id='".$rowLeadDetails['occupation_details']."'");
															$rowOccupation = mysqli_fetch_assoc($selectOccupation);
													?>
														<tr>
															<td class="product-name"><?php echo $rowLeadDetails['lead_id'];?></td>
															<td><?php echo $rowLeadDetails['first_name']." ".$rowLeadDetails['middle_name']." ".$rowLeadDetails['last_name']; ?></td>
															<td><?php echo $rowLeadDetails['contact'];?></td>
															<td><?php echo $rowLeadDetails['address'];?></td>
															<td><?php echo $rowOccupation['occupation_name'];?></td>
															<td><?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name']; ?></td>
															<td><?php echo $rowLeadDetails['status'];?></td>
															<td><a class="btn btn-success" href="leadDetailsView?value=<?php echo $function->dataEncryption($rowLeadDetails['lead_id']);?>" target="_blank">View</a></td>
														</tr>
													<?php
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