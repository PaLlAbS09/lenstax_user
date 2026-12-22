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
		
		$mainPageName = "Lead Dashboard";
		$subPageName = "Lead Dashboard Report"; 
		
		$pageOption = $_GET['value'];
		if($pageOption=="Assign Leads")
		{
			if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7")
			{
				$select = mysqli_query($conn,"select * from new_lead where assign_to='".$function->dataDecryption($_GET['id'])."'");
			}
			else
			{
				$select = mysqli_query($conn,"select * from new_lead where assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			}
		}
		else if($pageOption=="Pending Leads")
		{
			if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7")
			{
				$select = mysqli_query($conn,"SELECT * FROM new_lead where status='Pending' and assign_to='".$function->dataDecryption($_GET['id'])."'");
			}
			else
			{
				$select = mysqli_query($conn,"SELECT * FROM new_lead where status='Pending' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			}
		}
		else if($pageOption=="Process")
		{
			if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7")
			{
				$select = mysqli_query($conn,"SELECT * FROM new_lead where status='Process' and assign_to='".$function->dataDecryption($_GET['id'])."'");
			}
			else
			{
				$select = mysqli_query($conn,"SELECT * FROM new_lead where status='Process' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			}
		}
		else if($pageOption=="Positive")
		{
			if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7") 
			{
				$select = mysqli_query($conn,"SELECT * FROM new_lead where status='Positive' and assign_to='".$function->dataDecryption($_GET['id'])."'");
			}
			else
			{
				$select = mysqli_query($conn,"SELECT * FROM new_lead where status='Positive' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			}
		}
		else if($pageOption=="Wrong Lead")
		{
			if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7")
			{
				$select = mysqli_query($conn,"SELECT * FROM new_lead where status='Wrong Lead' and assign_to='".$function->dataDecryption($_GET['id'])."'");
			}
			else
			{
				$select = mysqli_query($conn,"SELECT * FROM new_lead where status='Wrong Lead' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			}
		}
		else if($pageOption=="Negetive")
		{
			if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7")
			{
				$select = mysqli_query($conn,"SELECT * FROM new_lead where status='Negetive' and assign_to='".$function->dataDecryption($_GET['id'])."'");
			}
			else
			{
				$select = mysqli_query($conn,"SELECT * FROM new_lead where status='Negetive' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			}
		}
		else if($pageOption=="Closed Leads")
		{
			if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7")
			{
				$select = mysqli_query($conn,"SELECT * FROM new_lead where status='Proceed To Customer' and assign_to='".$function->dataDecryption($_GET['id'])."'");
			}
			else
			{
				$select = mysqli_query($conn,"SELECT * FROM new_lead where status='Proceed To Customer' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			}
		}
		else if($pageOption=="Follow Up Count")
		{
			if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7") 
			{
				$select = mysqli_query($conn,"select new_lead.id,new_lead.lead_id,new_lead.address,new_lead.contact,new_lead.first_name,new_lead.middle_name,new_lead.last_name from new_lead_call_record join new_lead on new_lead_call_record.lead_id=new_lead.lead_id WHERE new_lead_call_record.upload_by='".$function->dataDecryption($_GET['id'])."'");
			}
			else
			{
				$select = mysqli_query($conn,"select new_lead.id,new_lead.lead_id,new_lead.address,new_lead.contact,new_lead.first_name,new_lead.middle_name,new_lead.last_name from new_lead_call_record join new_lead on new_lead_call_record.lead_id=new_lead.lead_id WHERE new_lead_call_record.upload_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			}
		} 
		else if($pageOption=="Assign To Expert")
		{
			if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7")
			{
				$select = mysqli_query($conn,"SELECT * FROM new_lead where assign_expart='".$function->dataDecryption($_GET['id'])."'");
			}
			else
			{
				$select = mysqli_query($conn,"SELECT * FROM new_lead where assign_expart='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			}
		} 
		else if($pageOption=="Todays Allocation")
		{
			$fromDateLead = date("Y-m-d")." 00:00:00";
			$toDateLead = date("Y-m-d")." 23:59:59";
			
			if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7")
			{
				$select = mysqli_query($conn,"SELECT * FROM new_lead where assign_to='".$function->dataDecryption($_GET['id'])."' and created_on between '".$fromDateLead."' and '".$toDateLead."'");
			}
			else
			{
				$select = mysqli_query($conn,"SELECT * FROM new_lead where assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and created_on between '".$fromDateLead."' and '".$toDateLead."'");
			}
		}
		else if($pageOption=="Todays Follow Up")
		{
			$fromDateLead = date("Y-m-d")." 00:00:00";
			$toDateLead = date("Y-m-d")." 23:59:59";
			
			if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7")
			{
				$select = mysqli_query($conn,"SELECT * FROM new_lead where status not in ('Pending') and assign_to='".$function->dataDecryption($_GET['id'])."' and modify_on between '".$fromDateLead."' and '".$toDateLead."'");
			}
			else
			{
				$select = mysqli_query($conn,"SELECT * FROM new_lead where status not in ('Pending') and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and modify_on between '".$fromDateLead."' and '".$toDateLead."'");
			}
		}
		else
		{
			echo "<script>alert('Wrong Option Choice.');location.href='leadDashboard'</script>";
		}
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title><?php echo $pageOption;?></title>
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
				<div class="content-body">
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">List Of Lead</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table zero-configuration" id="customer_table">
													<thead>
														<tr>
															<th>Name</th>
															<th>Address</th>
															<th>Contact</th>
															<th>Status</th>
															<th>File Details</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody> 
													<?php
														$counter = 1;
														while($row = mysqli_fetch_array($select))
														{
													?>
														<tr>
															<td><?php echo $row['first_name']." ".$row['middle_name']." ".$row['last_name'];?></td>
															<td><?php echo $row['address'];?></td>
															<td><?php echo $row['contact'];?></td>
															<td><?php echo $row['status'];?></td>
															<td><span><i data-toggle="tooltip" onclick="window.open('http://crm.lenstax.com/documentDetailsLead?value=<?php echo $function->dataEncryption($row['id']); ?>', '_blank', 'location=yes,height=570,width=800,scrollbars=yes,status=yes')" data-placement="top" title="" data-original-title="Service Lookup" class="feather icon-search"></i></span></td>
															<td class="product-action">
																<a class="btn btn-success" href="leadDetailsView?value=<?php echo $function->dataEncryption($row['lead_id']);?>" target="_blank">View</a>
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
	</body>
</html>
<?php
	}
?>