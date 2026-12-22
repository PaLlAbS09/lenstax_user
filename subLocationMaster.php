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
		if(in_array(6, $user_roles))
		{
			$mainPageName = "Lead Master";
			$subPageName = "Sub Location";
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
			function getDistrict(x)
			{
				selectState=document.getElementById("selectState"+x).value;
				if(selectState!="")
				{
					var datastring="selectState="+selectState+"&role=getDistrict";
					$.ajax({
						url: "backendFilesFolders/subLocationMasterBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							document.getElementById("selectDistrict"+x).innerHTML = result; 
						}
					});
				}
			}
			function addNewSubLocation(x)
			{
				document.getElementById("addNewSubLocationButton"+x).style.display = "none";
				document.getElementById("loadingAddNewSubLocationButton"+x).style.display = "block";
				
				selectState=document.getElementById("selectState"+x).value;
				selectDistrict=document.getElementById("selectDistrict"+x).value;
				subLocationName=document.getElementById("subLocationName"+x).value;
				subLocationName = subLocationName.replaceAll("&","~");
				
				if(selectState=="")
				{
					alert("Please Select District Group Name Befor Submit");
					document.getElementById("addNewDistrictButton"+x).style.display = "block";
					document.getElementById("loadingAddNewDistrictButton"+x).style.display = "none";
					return;
				}
				else if(selectDistrict=="")
				{
					alert("Please Provide District Name Befor Submit");
					document.getElementById("addNewDistrictButton"+x).style.display = "block";
					document.getElementById("loadingAddNewDistrictButton"+x).style.display = "none";
					return;
				}
				else if(subLocationName=="")
				{
					alert("Please Provide Sub Location Name Befor Submit");
					document.getElementById("addNewDistrictButton"+x).style.display = "block";
					document.getElementById("loadingAddNewDistrictButton"+x).style.display = "none";
					return;
				}
				else
				{
					var datastring="selectState="+selectState+"&selectDistrict="+selectDistrict+"&subLocationName="+subLocationName+"&role=addNewSubLocation";
					$.ajax({
						url: "backendFilesFolders/subLocationMasterBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Sub Location Added Successfully !!!");
								location.reload();
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Sub Location Added Already !!!");
								document.getElementById("addNewDistrictButton"+x).style.display = "block";
								document.getElementById("loadingAddNewDistrictButton"+x).style.display = "none";
								return;
							}
							else
							{
								alert("Database error "+result+" !!!");
								document.getElementById("addNewDistrictButton"+x).style.display = "block";
								document.getElementById("loadingAddNewDistrictButton"+x).style.display = "none";
								return;
							}
						}
					});
				}
			} 
			function editSubLocation(x)
			{
				document.getElementById("addNewSubLocationButton"+x).style.display = "none";
				document.getElementById("loadingAddNewSubLocationButton"+x).style.display = "block";
				
				valueIdSubLocation=document.getElementById("valueIdSubLocation"+x).value;
				selectState=document.getElementById("selectState"+x).value;
				selectDistrict=document.getElementById("selectDistrict"+x).value;
				subLocationName=document.getElementById("subLocationName"+x).value;
				subLocationName = subLocationName.replaceAll("&","~");
				
				if(selectState=="")
				{
					alert("Please Select District Group Name Befor Submit");
					document.getElementById("addNewDistrictButton"+x).style.display = "block";
					document.getElementById("loadingAddNewDistrictButton"+x).style.display = "none";
					return;
				}
				else if(selectDistrict=="")
				{
					alert("Please Provide District Name Befor Submit");
					document.getElementById("addNewDistrictButton"+x).style.display = "block";
					document.getElementById("loadingAddNewDistrictButton"+x).style.display = "none";
					return;
				}
				else if(subLocationName=="")
				{
					alert("Please Provide Sub Location Name Befor Submit");
					document.getElementById("addNewDistrictButton"+x).style.display = "block";
					document.getElementById("loadingAddNewDistrictButton"+x).style.display = "none";
					return;
				}
				else
				{
					var datastring="selectState="+selectState+"&selectDistrict="+selectDistrict+"&subLocationName="+subLocationName+"&role=editSubLocation&subLocationId="+valueIdSubLocation;
					$.ajax({
						url: "backendFilesFolders/subLocationMasterBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Sub Location Updated Successfully !!!");
								location.reload();
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Sub Location Added Already !!!");
								document.getElementById("addNewDistrictButton"+x).style.display = "block";
								document.getElementById("loadingAddNewDistrictButton"+x).style.display = "none";
								return;
							}
							else
							{
								alert("Database error "+result+" !!!");
								document.getElementById("addNewDistrictButton"+x).style.display = "block";
								document.getElementById("loadingAddNewDistrictButton"+x).style.display = "none";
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
										<h4 class="card-title">Sub Location Details</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<button class="btn btn-primary mb-2" data-toggle="modal" data-target="#addNewDistrictModal"><i class="feather icon-plus"></i>&nbsp; Add new record</button>
											<div class="modal fade text-left" id="addNewDistrictModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
												<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h4 class="modal-title" id="myModalLabel17">Add Sub Location</h4>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
															</button>
														</div>
														<div class="modal-body">
															<div class="row">
																<div class="col-6">
																	<div class="form-group row">
																		<div class="col-md-4">
																			<span>Select State</span>
																		</div>
																		<div class="col-md-8">
																			<select id="selectState0" class="form-control" onchange="getDistrict(0);">
																				<option value="">-- Select State --</option>
																			<?php
																				$selectState = mysqli_query($conn,"select * from state_master order by state_name asc");
																				while($rowState = mysqli_fetch_array($selectState))
																				{
																			?>
																				<option value="<?php echo $rowState['state_id'];?>"><?php echo $rowState['state_name'];?></option>
																			<?php
																				}
																			?>
																			</select>
																		</div>
																	</div>
																</div>
																<div class="col-6">
																	<div class="form-group row">
																		<div class="col-md-4">
																			<span>Select District</span>
																		</div>
																		<div class="col-md-8">
																			<select id="selectDistrict0" class="form-control">

																			</select>
																		</div>
																	</div>
																</div>
																<div class="col-12">
																	<div class="form-group row">
																		<div class="col-md-2">
																			<span>Sub Location Name</span>
																		</div>
																		<div class="col-md-10">
																			<input type="text" id="subLocationName0" class="form-control" name="subLocationName0" placeholder="Sub Location Name">
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="modal-footer">
															<button type="button" onclick="addNewSubLocation(0);" id="addNewSubLocationButton0" class="btn btn-primary mr-1 mb-1">Add Sub Location</button>
															<button style="display:none;" id="loadingAddNewSubLocationButton0" class="btn btn-danger mb-1" type="button" disabled>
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
															<th>ID</th>
															<th>State</th>
															<th>District</th>
															<th>Sub Location Name</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$counter = 1;
														$districtDetails = mysqli_query($conn,"select * from sub_location_details order by sub_location_name");
														while($rowSubLocation = mysqli_fetch_array($districtDetails))
														{
													?> 
														<tr class="dark-Text">
															<td><?php echo $rowSubLocation['sub_location_id'];?></td>
															<td>
																<?php
																	$selectState = mysqli_query($conn,"select * from state_master where state_id='".$rowSubLocation['state_id']."'");
																	$rowState = mysqli_fetch_array($selectState);
																	echo $rowState['state_name'];
																?>
															</td>
															<td>
																<?php
																	$selectDistrict = mysqli_query($conn,"select * from district_details where district_id='".$rowSubLocation['district_id']."'");
																	$rowDistrict = mysqli_fetch_array($selectDistrict);
																	echo $rowDistrict['district_name'];
																?>
															</td>
															<td><?php echo $rowSubLocation['sub_location_name'];?></td>
															<td>
																<button class="btn btn-success mb-2" data-toggle="modal" data-target="#editSubLocationModal<?php echo $counter;?>">Update</button>
																<div class="modal fade text-left" id="editSubLocationModal<?php echo $counter;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
																	<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
																		<div class="modal-content">
																			<div class="modal-header">
																				<h4 class="modal-title" id="myModalLabel17">Edit Sub Location</h4>
																				<input type="hidden" value="<?php echo $function->dataEncryption($rowSubLocation['sub_location_id']);?>" id="valueIdSubLocation<?php echo $counter;?>">
																				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																					<span aria-hidden="true">&times;</span>
																				</button>
																			</div>
																			<div class="modal-body">
																				<div class="row">
																					<div class="col-6">
																						<div class="form-group row">
																							<div class="col-md-4">
																								<span>Select State</span>
																							</div>
																							<div class="col-md-8">
																								<select id="selectState<?php echo $counter;?>" class="form-control">
																								<?php
																									$selectState = mysqli_query($conn,"select * from state_master order by state_name asc");
																									while($rowState = mysqli_fetch_array($selectState))
																									{
																								?>
																									<option value="<?php echo $rowState['state_id'];?>" <?php if($rowState['state_id']==$rowSubLocation['state_id']){echo "selected";}?>><?php echo $rowState['state_name'];?></option>
																								<?php
																									}
																								?>
																								</select>
																							</div>
																						</div>
																					</div>
																					<div class="col-6">
																						<div class="form-group row">
																							<div class="col-md-4">
																								<span>Select District</span>
																							</div>
																							<div class="col-md-8">
																								<select id="selectDistrict<?php echo $counter;?>" class="form-control">
																								<?php
																									$selectDistrict = mysqli_query($conn,"select * from district_details where state_id='".$rowSubLocation['state_id']."' order by district_name asc");
																									while($rowDistrict = mysqli_fetch_array($selectDistrict))
																									{
																								?>
																									<option value="<?php echo $rowDistrict['district_id'];?>" <?php if($rowDistrict['district_id']==$rowSubLocation['district_id']){echo "selected";}?>><?php echo $rowDistrict['district_name'];?></option>
																								<?php
																									}
																								?>
																								</select>
																							</div>
																						</div>
																					</div>
																					<div class="col-12">
																						<div class="form-group row">
																							<div class="col-md-2">
																								<span>Sub Location Name</span>
																							</div>
																							<div class="col-md-10">
																								<input type="text" id="subLocationName<?php echo $counter;?>" value="<?php echo $rowSubLocation['sub_location_name'];?>" class="form-control" name="subLocationName" placeholder="Sub Location Name">
																							</div>
																						</div>
																					</div>
																				</div>
																			</div>
																			<div class="modal-footer">
																				<button type="button" onclick="editSubLocation(<?php echo $counter;?>);" id="addNewSubLocationButton<?php echo $counter;?>" class="btn btn-primary mr-1 mb-1">Edit Sub Location</button>
																				<button style="display:none;" id="loadingAddNewSubLocationButton<?php echo $counter;?>" class="btn btn-danger mb-1" type="button" disabled>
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
														<tr>
															<th>ID</th>
															<th>State</th>
															<th>District</th>
															<th>Sub Location Name</th>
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