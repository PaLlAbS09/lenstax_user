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
		if(in_array(50, $user_roles))
		{
			$mainPageName = "Blog Management";
			$subPageName = "Blog Catagory";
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
		<script>
			function addNewSubDepartment()
			{
				document.getElementById("submitButton").style.display = "none";
				document.getElementById("loadingButton").style.display = "block";
				
				selectDepartment=document.getElementById("selectDepartment").value;
				subDepartmentName=document.getElementById("subDepartmentName").value;
				subDepartmentName = subDepartmentName.replaceAll("&","~");
				
				if(selectDepartment=="")
				{
					alert("Please Provide Sub Department Name Befor Submit");
					document.getElementById("submitButton"+x).style.display = "block";
					document.getElementById("loadingButton"+x).style.display = "none";
					return;
				}
				else if(subDepartmentName=="")
				{
					alert("Please Provide Blog Catagory Name Befor Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else 
				{ 
					var datastring="selectDepartment="+selectDepartment+"&subDepartmentName="+subDepartmentName+"&role=subDepartmentAdd";
					$.ajax({
						url: "backendFilesFolders/blogMasterBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Blog Catagory Added Successfully !!!");
								location.reload();
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Blog Catagory Added Already !!!");
								document.getElementById("submitButton").style.display = "block";
								document.getElementById("loadingButton").style.display = "none";
								return;
							}
							else
							{
								alert("Database error "+result+" !!!");
								document.getElementById("submitButton").style.display = "block";
								document.getElementById("loadingButton").style.display = "none";
								return;
							}
						}
					});
				}
			}
			function editDepartment(x)
			{
				document.getElementById("submitButton"+x).style.display = "none";
				document.getElementById("loadingButton"+x).style.display = "block";
				
				valueId=document.getElementById("valueId"+x).value;
				selectDepartment=document.getElementById("selectDepartment"+x).value;
				subDepartmentName=document.getElementById("subDepartmentName"+x).value;
				subDepartmentName = subDepartmentName.replaceAll("&","~");
				
				if(selectDepartment=="")
				{
					alert("Please Provide Sub Department Name Befor Submit");
					document.getElementById("submitButton"+x).style.display = "block";
					document.getElementById("loadingButton"+x).style.display = "none";
					return;
				}
				else if(subDepartmentName=="")
				{
					alert("Please Provide Blog Catagory Name Befor Submit");
					document.getElementById("submitButton"+x).style.display = "block";
					document.getElementById("loadingButton"+x).style.display = "none";
					return;
				}
				else
				{
					var datastring="selectDepartment="+selectDepartment+"&subDepartmentName="+subDepartmentName+"&role=subDepartmentUpdate&valueId="+valueId;
					$.ajax({
						url: "backendFilesFolders/blogMasterBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Blog Catagory Updated Successfully !!!");
								location.reload();
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Blog Catagory Added Already !!!");
								document.getElementById("submitButton"+x).style.display = "block";
								document.getElementById("loadingButton"+x).style.display = "none";
								return;
							}
							else
							{
								alert("Database error "+result+" !!!");
								document.getElementById("submitButton"+x).style.display = "block";
								document.getElementById("loadingButton"+x).style.display = "none";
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
										<h4 class="card-title">Blog Catagory</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<button class="btn btn-primary mb-2" data-toggle="modal" data-target="#large"><i class="feather icon-plus"></i>&nbsp; Add new record</button>
											<div class="modal fade text-left" id="large" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
												<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h4 class="modal-title" id="myModalLabel17">Add Blog Catagory</h4>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
															</button>
														</div>
														<div class="modal-body">
															<div class="row">
																<div class="col-12">
																	<div class="form-group row">
																		<div class="col-md-4">
																			<span>Department</span>
																		</div>
																		<div class="col-md-8">
																			<select id="selectDepartment" class="form-control">
																			<?php
																				$selectDepartmentName = mysqli_query($conn,"select * from content_code where parent_name in (select id from content_code where parent_name='0') order by con_code_name asc");
																				while($rowDepartmentName = mysqli_fetch_array($selectDepartmentName))
																				{
																			?>
																				<option value="<?php echo $rowDepartmentName['id'];?>"><?php echo $rowDepartmentName['con_code_name'];?></option>
																			<?php
																				}
																			?>
																			</select>
																		</div>
																	</div>
																</div>
																<div class="col-12">
																	<div class="form-group row">
																		<div class="col-md-4">
																			<span>Blog Catagory Name</span>
																		</div>
																		<div class="col-md-8">
																			<input type="text" id="subDepartmentName" class="form-control" name="subDepartmentName" placeholder="Blog Catagory Name">
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="modal-footer">
															<button type="button" onclick="addNewSubDepartment();" id="submitButton" class="btn btn-primary mr-1 mb-1">Add Blog Catagory</button>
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
															<th>Group ID</th>
															<th>Department Name</th>
															<th>Blog Catagory</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$counter = 1;
														$subDepartment = mysqli_query($conn,"select * from content_code where parent_name in (select id from content_code where parent_name in (select id from content_code where parent_name='0')) order by id");
														while($rowSubDepartment = mysqli_fetch_array($subDepartment))
														{
													?>
														<tr class="dark-Text">
															<td><?php echo $rowSubDepartment['id'];?></td>
															<td>
																<?php
																	$selectDepartmentName1 = mysqli_query($conn,"select * from content_code where id='".$rowSubDepartment['parent_name']."'");
																	$rowDepartmentName1 = mysqli_fetch_array($selectDepartmentName1);
																	echo $rowDepartmentName1['con_code_name'];
																?>
															</td>
															<td><?php echo $rowSubDepartment['con_code_name'];?></td>
															<td><input type="button" class="btn btn-success" value="Update" data-toggle="modal" data-target="#addNewDepartmentModal<?php echo $counter;?>">
																<div class="modal fade text-left" id="addNewDepartmentModal<?php echo $counter;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
																	<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
																		<div class="modal-content">
																			<div class="modal-header">
																				<h4 class="modal-title" id="myModalLabel17">Edit Department</h4>
																				<input type="hidden" value="<?php echo $function->dataEncryption($rowSubDepartment['id']);?>" id="valueId<?php echo $counter;?>">
																				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																					<span aria-hidden="true">&times;</span>
																				</button>
																			</div>
																			<div class="modal-body">
																				<div class="row">
																					<div class="col-12">
																						<div class="form-group row">
																							<div class="col-md-4">
																								<span>Department Name</span>
																							</div>
																							<div class="col-md-8">
																								<select id="selectDepartment<?php echo $counter;?>" class="form-control">
																								<?php
																									$selectDepartmentName = mysqli_query($conn,"select * from content_code where parent_name in (select id from content_code where parent_name='0') order by con_code_name asc");
																									while($rowDepartmentName = mysqli_fetch_array($selectDepartmentName))
																									{
																								?>
																									<option value="<?php echo $rowDepartmentName['id'];?>" <?php if($rowDepartmentName['id']==$rowSubDepartment['parent_name']){echo "selected";}?>><?php echo $rowDepartmentName['con_code_name'];?></option>
																								<?php
																									}
																								?>
																								</select>
																							</div>
																						</div>
																					</div>
																					<div class="col-12">
																						<div class="form-group row">
																							<div class="col-md-4">
																								<span>Blog Catagory Name</span>
																							</div>
																							<div class="col-md-8">
																								<input type="text" id="subDepartmentName<?php echo $counter;?>" class="form-control" name="subDepartmentName" value="<?php echo $rowSubDepartment['con_code_name'];?>" placeholder="Blog Catagory Name">
																							</div>
																						</div>
																					</div>
																				</div>
																			</div>
																			<div class="modal-footer">
																				<button type="button" onclick="editDepartment(<?php echo $counter;?>);" id="submitButton<?php echo $counter;?>" class="btn btn-primary mr-1 mb-1">Update Blog Catagory</button>
																				<button style="display:none;" id="loadingButton<?php echo $counter;?>" class="btn btn-danger mb-1" type="button" disabled>
																					<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																					Loading...
																				</button>
																			</div>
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
													<tfoot>
														<tr class="dark-Text">
															<th>Group ID</th>
															<th>Department Name</th>
															<th>Blog Catagory</th>
															<th>Action</th>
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
		<script>
			$(document).ready(function() {
				// This moves the modal to the body element, which fixes the issue where the modal backdrop covers the modal.
				$('.modal').on('show.bs.modal', function () {
					$(this).appendTo('body');
				});
			});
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