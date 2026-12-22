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
    			
		$mainPageName = "Report Details";
		$subPageName = "Service Filed/Not Filed";
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Service Filed/Not Filed | Lenstax</title>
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
					<section id="headers">
						<div class="row" id="table-contexual">
							<div class="col-12">
								<div class="card"> 
									<div class="card-header">
										<h4 class="card-title">Service Status</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table table-bordered mb-0">
													<thead>
		                                                <tr>
		                                                    <th>#</th>
		                                                    <th>Organization Name</th>
		                                                    <th>Customer Name</th>
		                                                    <th>Service Name</th>
		                                                    <th>For Period</th>
		                                                    <th>Status</th>
		                                                </tr>
		                                            </thead>
		                                            <tbody>
	                                            	<?php if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7")
														{
															$select = mysqli_query($conn,"select * from organization_master where status='1' order by organization_id asc");
														}
														else
														{
															$select = mysqli_query($conn,"select * from organization_master where status='1' and dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."' order by organization_id asc");
														}
														while($row = mysqli_fetch_array($select))
														{
															$selectCustomer = mysqli_query($conn,"select * from customer_master where customer_id='".$row['customer_id']."'");
															$rowCustomer = mysqli_fetch_array($selectCustomer);
															
															$selectService = mysqli_query($conn,"select * from service_subscribe where organization_id='".$row['organization_id']."'");
															while($rowService = mysqli_fetch_array($selectService))
															{
																$selectServiceName = mysqli_query($conn,"select * from service_master where id='".$rowService['service_id']."'");
																$rowServiceName = mysqli_fetch_array($selectServiceName);
	                                            	?>
	                                            		<tr class="table-success">
	                                            			<td><?php echo $row['organization_id'];?></td>
	                                            			<td><?php echo $row['organization_name'];?></td>
	                                            			<td><?php echo $rowCustomer['first_name']." ".$rowCustomer['middle_name']." ".$rowCustomer['last_name'];?></td>
	                                            			<td><?php echo $rowServiceName['service_name'];?></td>
	                                            			<td></td>
	                                            			<td>Filed</td>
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