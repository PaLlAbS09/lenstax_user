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
    	if(in_array(90, $user_roles))
		{		
			$mainPageName = "Admin Approval";
			$subPageName = "Approve Organization Admin";
?> 
<!DOCTYPE html> 
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Approve Organization Admin | Lenstax</title>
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
				<div class="content-header row"></div>
				<div class="content-body">
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card"> 
									<div class="card-header"> 
										<h4 class="card-title">Organization Details View</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard"> 
											<div class="table-responsive"> 
												<table class="table zero-configuration" id="user_table">
													<thead>
														<tr> 
															<th>Org. ID</th>
															<th>Org. Name</th>
															<th>Customer Name</th>
															<th>Lead Source</th>
															<th>Dedicated Manager</th>
															<th>Relationship Manager</th>
															<th>Opening Balance</th>
															<th>Status</th>
														</tr>
													</thead>
													<tbody> 
													<?php
														$counter = 1;
														$cate = mysqli_query($conn,"SELECT * FROM organization_master where status='2' ORDER BY organization_id DESC");
														while($order = mysqli_fetch_assoc($cate))
														{
															$spoc_select = mysqli_query($conn, "SELECT * FROM customer_master WHERE customer_id='".$order['customer_id']."'");
															while($spoc_data = mysqli_fetch_assoc($spoc_select))
															{
																$first_name = $spoc_data['first_name'];
																$last_name = $spoc_data['last_name'];
																$middle_name = $spoc_data['middle_name'];
															}
													?>
														<tr class="dark-Text"> 
															<td class="product-name">
																<?php echo $order['organization_id']; ?>
																<input type="hidden" id="valueId<?php echo $counter;?>" value="<?php echo $function->dataEncryption($order['organization_id']); ?>">	
															</td>
															<td><?php echo $order['organization_name']; ?></td>
															<td id="payment_amount"><?php echo $first_name.' '.$middle_name.' '.$last_name;?></td>
															<td><?php echo $order['based_on_lead']; ?></td>
															<td>
																<select name="selectManager<?php echo $order['organization_id']; ?>" id="selectManager<?php echo $order['organization_id']; ?>" class="form-control" onchange="updateManager(<?php echo "'".$order['organization_id']."'"; ?>);">
																	<option value="">-- Select Dedicated Manager --</option>
																<?php
																	$selectDirectManager = mysqli_query($conn,"select user_id,first_name,last_name from user_table where status='ACTIVE' order by first_name");
																	while($rowDirectManager = mysqli_fetch_array($selectDirectManager))
																	{
																		if($order['dedicated_manager']==$rowDirectManager['user_id'])
																		{
																?>
																	<option value="<?php echo $rowDirectManager['user_id'];?>" selected><?php echo $rowDirectManager['first_name']." ".$rowDirectManager['last_name'];?></option>
																<?php
																		}
																		else 
																		{
																?>
																	<option value="<?php echo $rowDirectManager['user_id'];?>"><?php echo $rowDirectManager['first_name']." ".$rowDirectManager['last_name'];?></option>
																<?php
																		}
																	}
																?>
															</td>
															<td>
																<select name="selectRelationshipManager<?php echo $order['organization_id']; ?>" id="selectRelationshipManager<?php echo $order['organization_id']; ?>" class="form-control" onchange="updateRelationshipManager(<?php echo "'".$order['organization_id']."'"; ?>);">
																	<option value="">-- Select Relationship Manager --</option>
																<?php
																	$selectRelationshipManager = mysqli_query($conn,"select user_id,first_name,last_name from user_table where status='ACTIVE' order by first_name asc");
																	while($rowRelationshipManager = mysqli_fetch_array($selectRelationshipManager))
																	{
																		if($order['relationship_manager']==$rowRelationshipManager['user_id'])
																		{
																?>
																	<option value="<?php echo $rowRelationshipManager['user_id'];?>" selected><?php echo $rowRelationshipManager['first_name']." ".$rowRelationshipManager['last_name'];?></option>
																<?php
																		}
																		else
																		{
																?>
																	<option value="<?php echo $rowRelationshipManager['user_id'];?>"><?php echo $rowRelationshipManager['first_name']." ".$rowRelationshipManager['last_name'];?></option>
																<?php
																		}
																	}
																?>
															</td>
															<td><?php echo $order['opening_balance'];?></td>
															<td class="product-action">
																<input type="button" onclick="approveOrganization(<?php echo $counter;?>);" value="Approve" class="btn mr-1 mb-1 btn-success btn-sm waves-effect waves-light">
																<input type="button" onclick="declineOrganization(<?php echo $counter;?>);" value="Decline" class="btn mr-1 mb-1 btn-warning btn-sm waves-effect waves-light">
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
			function approveOrganization(x)
			{
				if(confirm("Are You Sure You Want To Approve?"))
				{
					valueId = document.getElementById("valueId"+x).value;
					var datastring="statusRole=approveOrganizationbyAdmin&valueId="+valueId;  
					$.ajax({
						url: "backendFilesFolders/updateStatusOrganization",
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
			function declineOrganization(x)
			{
				if(confirm("Are You Sure You Want To Approve?"))
				{
					valueId = document.getElementById("valueId"+x).value;
					var datastring="statusRole=declineOrganizationbyAdmin&valueId="+valueId;
					$.ajax({
						url: "backendFilesFolders/updateStatusOrganization",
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
			function updateManager(x)
			{
				var managerId = $('#selectManager'+x).val(); 
				$.ajax({
					type: "POST",
					url: "backendFilesFolders/updateDedicatedManager",
					data:'managerId='+managerId+'&org_id='+x,
					success: function(data)
					{
						alert("Updated Successfully...");
						location.reload();
					}
				});
			}
			function updateRelationshipManager(x)
			{
				var managerId = $('#selectRelationshipManager'+x).val(); 
				$.ajax({
					type: "POST",
					url: "backendFilesFolders/updateRelationshipManager",
					data:'managerId='+managerId+'&org_id='+x,
					success: function(data)
					{
						alert("Updated Successfully...");
						location.reload();
					}
				});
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