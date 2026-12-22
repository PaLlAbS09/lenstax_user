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
		if(in_array(98, $user_roles) || in_array(99, $user_roles))
		{		
			$mainPageName = "Advertisement Management"; 
			$subPageName = "";
?>
<!DOCTYPE html> 
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Advertisement Management | Lenstax</title>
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
		<script>
			function submitForm()
			{
				document.getElementById("submitButton").style.display = "none";
				document.getElementById("loadingButton").style.display = "block";
				document.getElementById("imageUpload").submit();
			}
			function inactiveImage(x)
			{
				if(confirm("Want to Update?"))
		    	{
			    	var datastring="role=inactiveImage&image_id="+x;
					$.ajax({
						url: "backendFilesFolders/advertisementStatusBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Image Deactivated Successfully !!!");
								location.reload();
							}
							else 
							{
								alert("Database error "+result+" !!!");
								document.getElementById("updateServicePaymentButton"+x).style.display = "block";
								document.getElementById("loadingUpdateServicePaymentButton"+x).style.display = "none";
								return;
							}
						}
					});
				}
			}
			function activeImage(x)
			{
				if(confirm("Want to Update?"))
		    	{
			    	var datastring="role=activeImage&image_id="+x;
					$.ajax({
						url: "backendFilesFolders/advertisementStatusBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Image Activated Successfully !!!");
								location.reload();
							}
							else
							{
								alert("Database error "+result+" !!!");
								document.getElementById("updateServicePaymentButton"+x).style.display = "block";
								document.getElementById("loadingUpdateServicePaymentButton"+x).style.display = "none";
								return;
							}
						}
					});
				}
			}
		</script>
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
										<h4 class="card-title">Advertisement Group</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<button class="btn btn-primary mb-2" data-toggle="modal" data-target="#large"><i class="feather icon-plus"></i>&nbsp; Add new Image</button>
											<div class="modal fade text-left" id="large" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
												<div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h5 class="modal-title" id="exampleModalScrollableTitle">Upload Image</h5>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
															</button>
														</div>
														<div class="modal-body">
															<form action="backendFilesFolders/advertisementManagementbackend" id="imageUpload" method="POST" enctype="multipart/form-data">
																<input type="hidden" name="value" value="<?php echo $_GET['value'];?>">
																<div class="row">
																	<div class="col-6">
																		<div class="form-group row">
																			<div class="col-md-4">
																				<span>Image</span>
																			</div>
																			<div class="col-md-8">
																				<div class="position-relative has-icon-left">
																					<input type='file' onchange="readURL1(this);" id="image" class="form-control" name="image" placeholder="Image">
																					<script>
																						function readURL1(input)
																						{
																							if (input.files && input.files[0])
																							{
																								var reader = new FileReader();
																								reader.onload = function (e)
																								{
																									$('#blah')
																										.attr('src', e.target.result)
																										.width(200)
																										.height(200);
																								};
																								reader.readAsDataURL(input.files[0]);
																							}
																						}
																					</script>
																				</div>
																			</div>
																		</div>
																	</div>
																	<div class="col-6">
																		<div class="form-group row">
																			<div class="col-md-4">
																				<span>Image</span>
																			</div>
																			<div class="col-md-8">
																				<div class="position-relative has-icon-left">
																					<img id="blah" src="app-assets/images/portrait/small/default.jpg" style="height:200px;width:200px;" alt="your image" />
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
															</form>
														</div>
														<div class="modal-footer">
															<button type="button" onclick="submitForm();" id="submitButton" class="btn btn-primary mr-1 mb-1">Submit</button>
															<button style="display:none;" id="loadingButton" class="btn btn-danger mb-1" type="button" disabled>
																<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																Loading...
															</button>
														</div>
													</div>
												</div>
											</div>
											<div class="table-responsive">
												<table class="table table-bordered zero-configuration">
													<thead>
														<tr>
															<th>Serial No.</th>
															<th>Image</th>
															<th>View</th>
															<th>Status</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$counter = 1;
														$image = mysqli_query($conn,"select * from advertisement_master order by image_id");
														while($rowImage = mysqli_fetch_array($image))
														{
													?>
														<tr>
															<td><?php echo $rowImage['image_id'];?></td>
															<td><?php echo $rowImage['image_name'];?></td>
															<td>
																<div class="col-6">
																	<div class="form-group row">
																		<div class="col-md-8">
																			<div class="position-relative has-icon-left">
																			<?php
																				if($rowImage['image_name']=="NA") 
																				{
																			?>
																				<img id="blah" src="app-assets/images/portrait/small/default.jpg" style="height:100px;width:100px;" alt="your image" />
																			<?php
																				}
																				else
																				{
																			?>
																				<img id="blah" src="https://crm.lenstax.com/Advertisement/<?php echo $rowImage['image_name'];?>" style="height:100px;width:100px;" alt="your image" />
																			<?php
																				}
																			?>
																			</div>
																		</div>
																	</div>
																</div>
															</td>
															<td>
																<?php
																	if($rowImage['status']=="1")
																	{
																?>
																<input type="button" class="btn btn-success" onclick="inactiveImage(<?php echo "'".$rowImage['image_id']."'"; ?>);" value="Active">
																<?php
																	}
																	else
																	{
																?>
																<input type="button" class="btn btn-secondary" onclick="activeImage(<?php echo "'".$rowImage['image_id']."'"; ?>);" value="Inactive">
															</td>
														<?php
															}
														?>
														</tr>
													<?php
															$counter++;
														}
													?> 
													</tbody>
													<tfoot>
														<tr>
															<th>Serial No.</th>
															<th>Image</th>
															<th>View</th>
															<th>Status</th>
														</tr>
													</tfoot>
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
			<p class="clearfix blue-grey lighten-2 mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019<a class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent,</a>All rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafte & Made with<i class="feather icon-heart pink"></i></span> <button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button></p>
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
		<script src="app-assets/js/scripts/modal/components-modal.js"></script>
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