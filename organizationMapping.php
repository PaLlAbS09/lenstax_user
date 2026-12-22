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
    	if(in_array(54, $user_roles))
		{		
			$mainPageName = "Agent Management";
			$subPageName = "Organization Mapping"; 
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Organization Mapping | Lenstax</title>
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
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card"> 
									<div class="card-header">
										<h4 class="card-title">Organization Mapping</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table zero-configuration" id="customer_table">
													<thead>
														<tr>
															<th>Agent ID</th>
															<th>Agent Name</th>
															<th>Organization Name</th>
															<th>Customer Name</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$agentOrganizationMappingDetailsquery = mysqli_query($conn,"select * from agent_organization_mapping");
														if (mysqli_num_rows($agentOrganizationMappingDetailsquery) > 0) 
														{
															while($agentOrganizationMappingDetailsrow = mysqli_fetch_assoc($agentOrganizationMappingDetailsquery)) 
															{		
													?>
													<tr>
														<td><?php echo $agentOrganizationMappingDetailsrow['agent_id']; ?></td>
														
														<?php
															$agentNameDetailsquery = mysqli_query($conn,"select full_name from agent_details where agent_id= '".$agentOrganizationMappingDetailsrow['agent_id']."'");
															$agentNameDetailsrow = mysqli_fetch_assoc($agentNameDetailsquery);
														?>
														<td><?php echo $agentNameDetailsrow['full_name']; ?></td>
														
														<?php
															$organizationNameDetailsquery = mysqli_query($conn,"select * from organization_master where organization_id= '".$agentOrganizationMappingDetailsrow['organization_id']."'");
															$organizationNameDetailsrow = mysqli_fetch_assoc($organizationNameDetailsquery);
														?>
														<td><?php echo $organizationNameDetailsrow['organization_name']; ?></td>
														
														<?php
															$customerNameDetailsquery = mysqli_query($conn,"select * from customer_master where customer_id= '".$organizationNameDetailsrow['customer_id']."'");
															$customerNameDetailsrow = mysqli_fetch_assoc($customerNameDetailsquery);
														?>
														<td><?php echo $customerNameDetailsrow['first_name']." ".$customerNameDetailsrow['middle_name']." ".$customerNameDetailsrow['last_name']; ?></td>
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
		<!--<script>
			function updateWorkingActiveStatusAgent(x)
			{
			    if(confirm("Want to Deactivate The Agent?"))
			    {
					var datastring="status=activeAgent&agentId="+x;
					$.ajax({
						url: "backendFilesFolders/updateStatusAgent",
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
			function updateWorkingInctiveStatusAgent(x)
			{
			    if(confirm("Want to Activate The Agent?"))
			    {
					var datastring="status=inactiveAgent&agentId="+x;
					$.ajax({
						url: "backendFilesFolders/updateStatusAgent",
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
			function updateLoginActiveStatusAgent(x)
			{
			    if(confirm("Want to Deactivate LogIn Status of The Agent?"))
			    {
					var datastring="status=loginActiveAgent&agentId="+x;
					$.ajax({
						url: "backendFilesFolders/updateStatusAgent",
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
			function updateLoginInactiveStatusAgent(x)
			{
			    if(confirm("Want to Activate LogIn Status of The Agent"))
			    {
					var datastring="status=loginInactiveAgent&agentId="+x;
					$.ajax({
						url: "backendFilesFolders/updateStatusAgent",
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
		</script>-->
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