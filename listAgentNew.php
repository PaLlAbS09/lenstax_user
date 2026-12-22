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
    	if(in_array(52, $user_roles) || in_array(53, $user_roles))
		{		
			$mainPageName = "Agent Management";
			$subPageName = "List Agent"; 
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>List Agent | Lenstax</title>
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
										<h4 class="card-title">List Agent</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table zero-configuration" id="customer_table">
													<thead>
														<tr>
															<th rowspan="2">Agent ID</th>
															<th rowspan="2">Name</th>
															<th colspan="3">Agent Details</th>
															<th colspan="3">Others</th>
															<th rowspan="2">Status</th>
															<th rowspan="2">Action</th>
														</tr>
														<tr>
															<th>Contact Number</th>
															<th>Commision Amount</th>
															<th>Wallet Balance</th>
															<th>Type</th>
															<th>Super Distributer</th>
															<th>Distributer</th>
														</tr>
													</thead>
													<tbody>
													<?php
															
														$agentDetailsquery = mysqli_query($conn,"select * from agent_details");
														if (mysqli_num_rows($agentDetailsquery) > 0) 
														{
															while($agentDetailsrow = mysqli_fetch_assoc($agentDetailsquery)) 
															{
																
													?>
														<tr>
															<td><?php echo $agentDetailsrow['agent_id']; ?></td>
															<td><?php echo $agentDetailsrow['full_name']; ?></td>
															<td><?php echo $agentDetailsrow['contact']; ?></td>
															<td><?php echo $agentDetailsrow['commission_percent']; ?></td>
															<td><?php echo $agentDetailsrow['wallet_balance'];?></td>
															<td>
															<?php 
																if($agentDetailsrow['agent_type']=="1")
																{
																	echo "Agent";
																}
																else if($agentDetailsrow['agent_type']=="2")
																{
																	echo "Distributor";
																}
																else
																{
																	echo "Super Distributor";
																}
															?>
															</td>
															<td> <!--"Super Distributor"-->
															<?php
																$agentNameDetailsquery = mysqli_query($conn,"select * from agent_details where agent_id='".$agentDetailsrow['parent_id']."'");
																$agentNameDetailsrow = mysqli_fetch_assoc($agentNameDetailsquery);

																if($agentDetailsrow['agent_type']=="2")
																{
																	echo $agentNameDetailsrow['full_name'];
																}
																else if($agentDetailsrow['parent_id']!=="1000001")
																{
																	$agentNameDetailsquery2 = mysqli_query($conn,"select full_name from agent_details where agent_id='".$agentNameDetailsrow['parent_id']."'");
																	$agentNameDetailsrow2 = mysqli_fetch_assoc($agentNameDetailsquery2);

																	echo $agentNameDetailsrow2['full_name'];
																}
																else
																{
																	echo "NA";
																}
															?>
															</td>
															<td> <!--"Distributor"-->
															<?php
																if($agentDetailsrow['agent_type']=="1")
																{
																	if($agentDetailsrow['parent_id']=="1000001")
																	{
																		echo "Mr. LENSTAX SUPER ADMIN";
																	}
																	else
																	{
																		echo $agentNameDetailsrow['full_name'];
																	}
																}
																else
																{
																	echo "NA";
																}
															?>
															</td>
															<td>
															<?php 
																if($agentDetailsrow['status']=="1")
																{
																	echo "Working Active";
																}
																else
																{
																	echo "Working Inactive";
																}
															?>
															</td>
															<td class="product-action">
																<div class="btn-group">
																	<div class="dropdown">
																		<button class="btn bg-gradient-primary dropdown-toggle mr-1 mb-1 waves-effect waves-light" type="button" id="dropdownMenuButton101" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
																			Action
																		</button>
																		<div class="dropdown-menu" aria-labelledby="dropdownMenuButton101" x-placement="bottom-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
																		<?php
																			if(in_array(53, $user_roles))
																			{
																		?>
																			<a class="dropdown-item" href="editAgent.php?id=<?php echo $function->dataEncryption($agentDetailsrow['agent_id']); ?>">Edit</a>
																		<?php
																			}
																		?>
																		
																		<?php
																			if($agentDetailsrow['status']=="1")
																			{
																		?>
																				<a class="dropdown-item" href="#" onclick="updateWorkingActiveStatusAgent('<?php echo $function->dataEncryption($agentDetailsrow['agent_id']); ?>')">Working Inactive</a>
																		<?php
																			}
																			else
																			{
																		?>
																				<a class="dropdown-item" href="#" onclick="updateWorkingInctiveStatusAgent('<?php echo $function->dataEncryption($agentDetailsrow['agent_id']); ?>')">Working Active</a>
																		<?php
																			}
																			
																			$loginStatusQuery = mysqli_query($conn,"select status from agent_login_details where agent_id= '".$agentDetailsrow['agent_id']."'");
																			$loginDetailsrow = mysqli_fetch_assoc($loginStatusQuery);
																		 
																			if($loginDetailsrow['status']=="1")
																			{
																		?>
																				<a class="dropdown-item" href="#" onclick= "updateLoginActiveStatusAgent('<?php echo $function->dataEncryption($agentDetailsrow['agent_id']); ?>')">Login Inactive</a>
																		<?php		
																			}
																			else
																			{
																		?>
																				<a class="dropdown-item" href="#" onclick= "updateLoginInactiveStatusAgent('<?php echo $function->dataEncryption($agentDetailsrow['agent_id']); ?>')">Login Active</a>
																		<?php
																			}
																		?>
																			</a>
																		</div>
																	</div>
																</div>
															</td>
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
		<script>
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
		</script>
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