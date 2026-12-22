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
		if(in_array(60, $user_roles))
		{
			$mainPageName = "Request Money";
			$subPageName = "Pending Money Request";
?>
<!DOCTYPE html> 
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title><?php echo $subPageName;?> | Lenstax</title>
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
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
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
										<h4 class="card-title">List Money Request</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped table-bordered complex-headers dataTable">
													<thead>
														<tr>
															<th>Requisition Date Time</th>
															<th>Agent</th>
															<th>Amount</th>
															<th>Transaction Details</th>
															<th>File</th>
															<th>Remarks</th>
															<th>Action</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
													<?php 
														$select = mysqli_query($conn,"select * from agent_wallet_add_money where requisition_send_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and status='0'");
														while($row = mysqli_fetch_array($select))
														{
															$selectAgent = mysqli_query($conn,"select full_name from agent_details where agent_id='".$row['agent_id']."'");
															$rowAgent = mysqli_fetch_array($selectAgent);
													?>
														<tr>
															<td><?php echo $row['transaction_dete_time'];?></td>
															<td><?php echo $rowAgent['full_name'];?></td>
															<td><?php echo $row['transaction_amount'];?></td>
															<td><?php echo $row['transaction_details'];?></td>
															<td>
															<?php 
																if(is_null($row['bill_image']))
																{
																	echo "NA";
																}
																else
																{
															?>
																<a href="AgentCashTransaction/<?php echo $row['bill_image'];?>" download>View File</a>
															<?php
																}
															?>
															</td>
															<td><?php echo $row['transaction_remarks'];?></td>
															<td><input type="button" class="btn btn-success" value="Approve" onclick="approveMoneyRequest('<?php echo $function->dataEncryption($row['transaction_id']); ?>');"></td>
															<td><input type="button" class="btn btn-danger" value="Decline" onclick="declineMoneyRequest('<?php echo $function->dataEncryption($row['transaction_id']); ?>');"></td>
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
			function approveMoneyRequest(x)
			{
				if(confirm("Are You Sure You Want To Approve This Request???"))
				{
					var datastring="role=approveMoneyRequest&rowVal="+x;
					$.ajax({
						url: "backendFilesFolders/updateMoneyRequestStatus",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							alert(result);
							
							if(!(str1.localeCompare("1")))
							{
								alert("Money Added To Agent's Wallet !!!");
								location.reload();
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Insufficient Wallet Balance !!!");
								return;
							}
							else if(!(str1.localeCompare("0")))
							{
								alert("Error. Please Try Again !!!");
								return;
							}
						}
					});
				}
			}
			function declineMoneyRequest(x)
			{
				if(confirm("Are You Sure You Want To Decline This Request???"))
				{
					var datastring="role=declineMoneyRequest&rowVal="+x;
					$.ajax({
						url: "backendFilesFolders/updateMoneyRequestStatus",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();

							if(!(str1.localeCompare("1")))
							{
								alert("Money Request Declined Successfully !!!");
								location.reload();
							}
							else
							{
								alert("Error In Money Request Table !!!");
								return;
							}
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