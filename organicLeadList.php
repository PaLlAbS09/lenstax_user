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
		if(in_array(77, $user_roles))
		{
			$mainPageName = "Manage Lead"; 
			$subPageName = "Organic Lead";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Organic Lead List | Lenstax</title>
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
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card"> 
									<div class="card-header">
										<h4 class="card-title">Organic Lead</h4>
									</div>
									<div class="card-content">
										<form class="form form-horizontal" id="formIdAssignBulk" action="backendFilesFolders/organicLeadListBackend" method="POST">
											<div class="card-body card-dashboard">
												<div class="table-responsive"> 
													<table class="table zero-configuration" id="customer_table">
														<thead>
															<tr>
																<th>#</th>
																<th>Lead Id</th>
																<th>Lead Name</th>
																<th>Contact</th>
																<th>E-Mail</th>
																<th>Address</th>
																<th>Occupation</th> 
																<th>Asigne To</th>
																<th>Action</th>
															</tr>
														</thead>
														<tbody>
														<?php
															$counter = 1;
															$cate = mysqli_query($conn,"SELECT * FROM lead where lead_status!='Process Lead' ORDER BY id DESC");
															while($order = mysqli_fetch_assoc($cate))
															{
														?> 
															<tr class="dark-Text">
																<td><input type="checkbox" value="<?php echo $order['lead_id']; ?>" name="leadIdDetails[]" id="leadIdDetails<?php echo $counter;?>"></td>
																<td><?php echo $order['lead_id']; ?><input type="hidden" id="leadIdDetailsValue<?php echo $order['id'];?>" value="<?php echo $function->dataEncryption($order['lead_id']);?>"></td>
																<td class="product-name"><?php echo htmlentities($order['lead_name']); ?></td>
																<td><?php echo htmlentities($order['lead_number']); ?></td>
																<td><?php echo htmlentities($order['lead_email']); ?></td>
																<td><?php echo $order['lead_location']; ?></td>
																<td>
																<?php
																	$resultNB = mysqli_query($conn,"select * from occupation_details where id='".$order['lead_occupation']."'");
																	$rowNB = mysqli_fetch_array($resultNB);
																	echo $rowNB['occupation_name'];
																?>
																</td>
																<td>
																	<select id="assignTo<?php echo $order['id'];?>" name="assignTo<?php echo $order['id'];?>" onchange="assignToUser(<?php echo $order['id'];?>);">
																	<?php
																		$sqlUserDetails = mysqli_query($conn,"SELECT * FROM user_table where status='ACTIVE' order by first_name");
																		while($rowUserDetails = mysqli_fetch_assoc($sqlUserDetails))
																		{     
																	?>
																			<option value="<?php echo $rowUserDetails['user_id'];?>"><?php echo $rowUserDetails['first_name']." ".$rowUserDetails['last_name'];?></option>
																	<?php
																		}
																	?>
																	</select>
																</td>
																<td class="product-action">
																	<div class="btn-group">
																		<div class="dropdown">
																			<button class="btn bg-gradient-primary dropdown-toggle mr-1 mb-1 waves-effect waves-light" type="button" id="dropdownMenuButton101" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
																				Action
																			</button>
																			<div class="dropdown-menu" aria-labelledby="dropdownMenuButton101" x-placement="bottom-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
																				<a class="dropdown-item" href="#" onclick="submitDetails(<?php echo $order['id'];?>);">Submit</a>
																				<a class="dropdown-item" href="#" onclick="deleteDetails(<?php echo $order['id'];?>);">Delete</a>
																			</div>
																		</div>
																	</div>
																</td>
															</tr>
														<?php
																$counter++;
															}
														?>
														</tbody>
													</table>
													<input type="hidden" value="<?php echo $counter;?>" id="rowId">
												</div>
											</div>
											<div class="card-body">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Bulk Assign To</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select name="assignToBulk" class="select2 form-control">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-- Select Dedicated Manager --</option>
																		<?php
																			$resultManager = mysqli_query($conn,"select * from user_table where status='ACTIVE' order by first_name");
																			while($rowManager = mysqli_fetch_array($resultManager))
																			{
																		?>
																			<option value="<?php echo $rowManager['user_id'];?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowManager['first_name']." ".$rowManager['last_name'];?></option>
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
														<div class="col-md-8 offset-md-4">
															<button type="button" onclick="submitFormBulk();" id="submitButtonBulk" class="btn btn-primary mr-1 mb-1">Upload Lead</button>
															<button style="display:none;" id="loadingButtonBulk" class="btn btn-danger mb-1" type="button" disabled>
																<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																Loading...
															</button>
														</div>
													</div>
												</div>
											</div>
										</form>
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
			function submitFormBulk()
			{
				document.getElementById("submitButtonBulk").style.display = "none";
				document.getElementById("loadingButtonBulk").style.display = "block";
				document.getElementById("formIdAssignBulk").submit();
			}
			function submitAssignLimtForm()
			{
				document.getElementById("submitAssignLimtButton").style.display = "none";
				document.getElementById("loadingAssignLimtButton").style.display = "block";
				document.getElementById("formIdAssignLimt").submit();
			}
			function submitForm()
			{
				document.getElementById("submitButton").style.display = "none";
				document.getElementById("loadingButton").style.display = "block";
				document.getElementById("formId").submit();
			}
			function assignToUser(x)
			{
				if(confirm("Are You Sure You Want To Assign To This User???"))
				{
					leadIdDetailsValue=document.getElementById("leadIdDetailsValue"+x).value;
					assignTo=document.getElementById("assignTo"+x).value;

					if(assignTo=="")
					{
						alert("Select Employee For Assign.");
						return;
					}
					else if(leadIdDetailsValue=="")
					{
						alert("Select Lead Id To Assign.");
						return;
					}
					else
					{
						var datastring = "assignTo="+assignTo+"&leadIdDetailsValue="+leadIdDetailsValue;
						$.ajax({
							type: "POST",
							url: "backendFilesFolders/asignLeadSingleBackend",
							data: datastring,
							success: function(result)
							{
								alert(result);
								location.reload();
							}
						});
					}
				}
			}
			function deleteDetails(x)
			{
				if(confirm("Are You Sure You Want To Delete This Lead???"))
				{
					var datastring = "valueId="+x;
					$.ajax({
							type: "POST",
							url: "backendFilesFolders/asignLeadDeleteBackend",
							data: datastring,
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