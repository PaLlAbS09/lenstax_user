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
    	if(in_array(32, $user_roles))
		{		
			$mainPageName = "Manage Organization";
			$subPageName = "My Upcoming Organization"; 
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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css" />
		<style>
		  body {
			background-color: #f0f2f5;
		  }
		  .card {
			border: none;
			border-radius: 15px;
			box-shadow: 0 4px 25px 0 rgba(0,0,0,0.1);
		  }
		  .card-header {
			background: linear-gradient(135deg, #28C76F 0%, #81FBB8 100%);
			border-radius: 15px 15px 0 0 !important;
			padding: 1.5rem;
			display: flex;
			justify-content: space-between;
			align-items: center;
		  }
		  .card-title {
			color: white !important;
			font-weight: 600;
			margin-bottom: 0;
		  }
		  .table thead th {
			background-color: #f8f9fa;
			color: #28C76F;
			font-weight: 700;
			text-transform: uppercase;
			font-size: 0.85rem;
			border-bottom: 2px solid #28C76F;
		  }
		  .btn-primary {
			background-color: #fff !important;
			color: #28C76F !important;
			font-weight: bold;
			border: none;
			box-shadow: 0 4px 15px rgba(0,0,0,0.2);
		  }
		  .btn-primary:hover {
			transform: translateY(-2px);
			box-shadow: 0 8px 20px rgba(0,0,0,0.3);
		  }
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
				<div class="content-header row"></div>
				<div class="content-body">
					<!-- Dashboard Analytics Start -->
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header" style="padding: 10px;">
										<h4 class="card-title" style="margin-left: 10px;">List Of Upcoming Organization</h4>
										<a href="addUpcomingNewOrganization" class="btn btn-primary" target="_blank">Add Upcoming Organization</a>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table zero-configuration">
													<thead>
														<tr>
															<th>Org. ID</th>
															<th>Org. Name</th>
															<th>Customer Name</th>
															<th>Dedicated Manager</th>
															<th>Relationship Manager</th>
														<?php if($_SESSION['userDataLenstaxCrm']['user_role']=="1"){ ?>
															<th>Convert</th>
															<th>Delete</th>
														<?php } ?>
															<th>Action</th>
														</tr>
													</thead>
													<tbody> 
													<?php 
														include('config/database.php'); 
														$managersList = [];
														$allManagers = mysqli_query($conn, "SELECT user_id, first_name, last_name FROM user_table WHERE status='ACTIVE'");
														while($mgr = mysqli_fetch_assoc($allManagers)) {
															$managersList[] = $mgr;
														}

														if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
														{
															$cate = mysqli_query($conn,"select * from organization_master where based_on_lead='Upcoming New' and status='1' ORDER BY organization_id DESC");
														}
														else
														{
															$cate = mysqli_query($conn,"select * from organization_master where based_on_lead='Upcoming New' and dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."' ORDER BY organization_id DESC");
														}
														while($order = mysqli_fetch_assoc($cate))
														{    
															if($order['status']=="1")
															{
																$spoc_select = mysqli_query($conn, "select * from customer_master where customer_id='".$order['customer_id']."'");
																while($spoc_data = mysqli_fetch_assoc($spoc_select))
																{
																	$first_name = $spoc_data['first_name'];
																	$last_name = $spoc_data['last_name'];
																	$middle_name = $spoc_data['middle_name'];
																}
													?> 
														<tr class="dark-Text">
															<td class="product-name"><span onclick="organizationFetch(<?php echo $order['organization_id']; ?>);" style="cursor: pointer"><?php echo $order['organization_id']; ?></span></td>
															<td><?php echo $order['organization_name']; ?></td>
															<td id="payment_amount"><?php echo $first_name.' '.$middle_name.' '.$last_name;?></td>
															<td>
																<select class="select2 form-control" onchange="updateManager(<?php echo $order['organization_id']; ?>, 'dedicated_manager', this.value)" <?php echo ($_SESSION['userDataLenstaxCrm']['user_role'] == "1") ? "" : "disabled"; ?>>
																	<option value="">Select DM</option>
																	<?php
																	foreach($managersList as $mgr) {
																		$selected = ($mgr['user_id'] == $order['dedicated_manager']) ? "selected" : "";
																		echo "<option value='".$mgr['user_id']."' ".$selected.">".$mgr['first_name']." ".$mgr['last_name']."</option>";
																	}
																	?>
																</select>
															</td>
															<td>
																<select class="select2 form-control" onchange="updateManager(<?php echo $order['organization_id']; ?>, 'relationship_manager', this.value)" <?php echo ($_SESSION['userDataLenstaxCrm']['user_role'] == "1") ? "" : "disabled"; ?>>
																	<option value="">Select RM</option>
																	<?php
																	foreach($managersList as $mgr) {
																		$selected = ($mgr['user_id'] == $order['relationship_manager']) ? "selected" : "";
																		echo "<option value='".$mgr['user_id']."' ".$selected.">".$mgr['first_name']." ".$mgr['last_name']."</option>";
																	}
																	?>
																</select>
															</td>
														<?php if($_SESSION['userDataLenstaxCrm']['user_role']=="1"){ ?>
															<td>
																<button type="button" class="btn bg-gradient-success btn-sm round" onclick="convertToNew(<?php echo $order['organization_id'];?>);"><i class="feather icon-refresh-cw"></i> Convert</button>
															</td>
															<td>
																<button type="button" class="btn bg-gradient-danger btn-sm round" onclick="deleteOrganization(<?php echo $order['organization_id']; ?>);"><i class="feather icon-trash-2"></i> Delete</button>
															</td>
														<?php } ?>
															<td class="product-action">
																<div class="btn-group">
																	<div class="dropdown">
																		<button class="btn bg-gradient-primary btn-sm round dropdown-toggle mr-1 mb-1 waves-effect waves-light" type="button" id="dropdownMenuButton101" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
																			Action
																		</button> 
																		<div class="dropdown-menu" aria-labelledby="dropdownMenuButton101" x-placement="bottom-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
																			<a class="dropdown-item" href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($order['organization_id']); ?>" target="_blank">Manage Organization</a>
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
		<script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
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
		<script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
		<script src="app-assets/js/scripts/forms/select/form-select2.js"></script>
		<script>
			$(document).ready(function() {
				$('.select2').select2();
			});
			function convertToNew(x)
			{
				if(confirm("Are you sure you want to convert this to 'New' Lead?"))
				{
					var datastring = "statusRole=convertToNewLead&org_id="+x;
					$.ajax({
						type: 'POST',
						url: 'backendFilesFolders/updateStatusOrganization',
						data: datastring,
						success: function (result)
						{
							if(result.trim() == "1")
							{
								alert("Converted Successfully !!!");
								location.reload();
							}
							else
							{
								alert("Error: "+result);
							}
						}
					});
				}
			}
			function deleteOrganization(x)
			{
				if(confirm("Are You Sure You Want To Delete?"))
				{
					var datastring="statusRole=deleteOrganization&org_id="+x;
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
			function updateManager(orgId, fieldToUpdate, newManagerId)
			{
				var datastring = "statusRole=changeDMRM&org_id=" + orgId + "&field=" + fieldToUpdate + "&managerId=" + newManagerId;
				$.ajax({
					type: 'POST',
					url: 'backendFilesFolders/updateStatusOrganization',
					data: datastring,
					success: function (result)
					{
						if(result.trim() == "1")
						{
							alert("Manager Updated Successfully !!!");
						}
						else
						{
							alert("Error: " + result);
							location.reload(); // reload to reset dropdown
						}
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