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
		if(in_array(103, $user_roles))
		{
			$mainPageName = "Criteria Master";
			$subPageName = "Criteria Service Mapping";
?>
<!DOCTYPE html> 
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Criteria Service Mapping | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/select/select2.min.css">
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
			function addNewService()
			{
				document.getElementById("addNewServiceButton").style.display = "none";
				document.getElementById("loadingAddNewServiceButton").style.display = "block";
				document.getElementById("formId").submit();
				
				// selectService=document.getElementById("selectService").value;
				// var selectedValues = [];    
			    // $("#selectCriteria :selected").each(function(){
			    //     selectedValues.push($(this).val()); 
			    // });
				
				// if(selectService=="")
				// {
				// 	alert("Please Select Service Name Befor Submit");
				// 	document.getElementById("addNewServiceButton").style.display = "block";
				// 	document.getElementById("loadingAddNewServiceButton").style.display = "none";
				// 	return;
				// }
				// if(selectedValues=="")
				// {
				// 	alert("Please Select Criteria(s) Befor Submit");
				// 	document.getElementById("addNewServiceButton").style.display = "block";
				// 	document.getElementById("loadingAddNewServiceButton").style.display = "none";
				// 	return;
				// }
				// else
				// {

				// 	var datastring="selectService="+selectService+"&selectedValues="+selectedValues+"&role=serviceAdd";
				// 	$.ajax({
				// 		url: "backendFilesFolders/criteriaServiceMappingBackend",
				// 		type:"post",
				// 		catch:false,
				// 		data:datastring,
				// 		success: function(result)
				// 		{
				// 			alert(result)
				// 			str1=result;
				// 			str1=str1.trim();
							
				// 			if(!(str1.localeCompare("1")))
				// 			{
				// 				alert("Service Mapped Successfully !!!");
				// 				location.reload();
				// 			}
				// 			else if(!(str1.localeCompare("2")))
				// 			{
				// 				alert("Service Mapped Already !!!");
				// 				document.getElementById("addNewServiceButton").style.display = "block";
				// 				document.getElementById("loadingAddNewServiceButton").style.display = "none";
				// 				return;
				// 			}
				// 			else
				// 			{
				// 				alert("Database error "+result+" !!!");
				// 				document.getElementById("addNewServiceButton").style.display = "block";
				// 				document.getElementById("loadingAddNewServiceButton").style.display = "none";
				// 				return;
				// 			}
				// 		}
				// 	});
				// }
			} 
			function editService(x)
			{
				document.getElementById("editServiceButton"+x).style.display = "none"; 
				document.getElementById("loadingEditServiceButton"+x).style.display = "block"; 
				
				valueIdService=document.getElementById("valueIdService"+x).value;
				selectService=document.getElementById("selectService"+x).value;
				var selectedValues = [];    
			    $("#selectCriteria :selected").each(function(){
			        selectedValues.push($(this).val()); 
			    });
				
				if(selectService=="")
				{
					alert("Please Select Service Name Befor Submit");
					document.getElementById("addNewServiceButton").style.display = "block";
					document.getElementById("loadingAddNewServiceButton").style.display = "none";
					return;
				}
				else if(selectedValues=="") 
				{
					alert("Please Select Criteria Befor Submit");
					document.getElementById("addNewServiceButton").style.display = "block";
					document.getElementById("loadingAddNewServiceButton").style.display = "none";
					return;
				}
				else
				{
					var datastring="selectService="+selectService+"&selectedValues="+selectedValues+"&role=serviceUpdate&valueIdService="+valueIdService;
					$.ajax({
						url: "backendFilesFolders/criteriaServiceMappingBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Service Mapping Updated Successfully !!!");
								location.reload();
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Service Mapped Already !!!");
								document.getElementById("editServiceButton"+x).style.display = "block";
								document.getElementById("loadingEditServiceButton"+x).style.display = "none";
								return;
							}
							else
							{
								alert("Database error "+result+" !!!");
								document.getElementById("editServiceButton"+x).style.display = "block";
								document.getElementById("loadingEditServiceButton"+x).style.display = "none";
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
										<h4 class="card-title">Criteria Service Mapping</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<button class="btn btn-primary mb-2" data-toggle="modal" data-target="#addNewServiceModal"><i class="feather icon-plus"></i>&nbsp; Add new record</button>
											<div class="modal fade text-left" id="addNewServiceModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
												<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
													<div class="modal-content">
														<!-- <form class="form form-horizontal" id="formId" action="backendFilesFolders/criteriaServiceMappingBackend" method="POST" enctype="multipart/form-data"> -->
															<div class="modal-header">
																<h4 class="modal-title" id="myModalLabel17">Add Mapping</h4>
																<button type="button" class="close" data-dismiss="modal" aria-label="Close"> 
																	<span aria-hidden="true">&times;</span>
																</button>
															</div>
															<div class="modal-body">
																<div class="row">
																	<div class="col-12">
																		<div class="form-group row">
																			<div class="col-md-4">
																				<span>Service</span>
																			</div>
																			<div class="col-md-8">
																				<select id="selectService" class="form-control">
																				<?php
																					$selectName = mysqli_query($conn,"select * from service_master where service_priority='2' order by service_name asc");
																					while($rowServiceName = mysqli_fetch_array($selectName))
																					{
																				?>
																					<option value="<?php echo $rowServiceName['id'];?>"><?php echo $rowServiceName['service_name'];?></option>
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
																				<span>Service Criteria</span>
																			</div>
																			<div class="col-md-8">
																				<select id="selectCriteria" name="selectCriteria[]" class="select2 form-control" multiple="multiple">
																				<?php
																					$selectCriteriaName = mysqli_query($conn,"select * from criteria_master order by criteria_name asc");
																					while($rowCriteriaName = mysqli_fetch_array($selectCriteriaName))
																					{
																				?>
																					<option value="<?php echo $rowCriteriaName['id'];?>"><?php echo $rowCriteriaName['criteria_name'];?></option>
																				<?php
																					}
																				?>
																				</select>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
															<div class="modal-footer">
																<button type="button" onclick="addNewService();" id="addNewServiceButton" class="btn btn-primary mr-1 mb-1">Add Service</button>
																<button style="display:none;" id="loadingAddNewServiceButton" class="btn btn-danger mb-1" type="button" disabled>
																	<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																	Loading...
																</button>
															</div>
														<!-- </form> -->
													</div>
												</div>
											</div>
											<div class="table-responsive">
												<table class="table table-bordered zero-configuration">
													<thead>
														<tr>
															<th>ID</th>
															<th>Service Name</th>
															<th>Criteria Name</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$counter = 1;
														$service = mysqli_query($conn,"select * from criteria_service_mapping order by id");
														while($rowService = mysqli_fetch_array($service))
														{
													?> 
														<tr class="dark-Text">
															<td><?php echo $rowService['id'];?></td>
															<td>
															<?php
																$selectGroupName1 = mysqli_query($conn,"select * from service_master where id='".$rowService['service_id']."'");
																$rowServiceGroupName1 = mysqli_fetch_array($selectGroupName1);
																echo $rowServiceGroupName1['service_name'];
															?>
															</td>
															<td>
															<?php
																$selectGroupName2 = mysqli_query($conn,"select * from criteria_master where id='".$rowService['criteria_id']."'");
																$rowServiceGroupName2 = mysqli_fetch_array($selectGroupName2);
																echo $rowServiceGroupName2['criteria_name'];
															?>
															</td>
															<td>
																<button class="btn btn-success mb-2" data-toggle="modal" data-target="#editServiceModal<?php echo $counter;?>">Update</button>
																<div class="modal fade text-left" id="editServiceModal<?php echo $counter;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
																	<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
																		<div class="modal-content">
																			<div class="modal-header">
																				<h4 class="modal-title" id="myModalLabel17">Edit Service</h4>
																				<input type="hidden" value="<?php echo $function->dataEncryption($rowService['id']);?>" id="valueIdService<?php echo $counter;?>">
																				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																					<span aria-hidden="true">&times;</span>
																				</button>
																			</div>
																			<div class="modal-body">
																				<div class="row">
																					<div class="col-12">
																						<div class="form-group row">
																							<div class="col-md-4">
																								<span>Service</span>
																							</div>
																							<div class="col-md-8">
																								<select id="selectService" class="form-control">
																								<?php
																									$selectName = mysqli_query($conn,"select * from service_master where service_priority='2' order by service_name asc");
																									while($rowServiceName = mysqli_fetch_array($selectName))
																									{
																								?>
																									<option value="<?php echo $rowServiceName['id'];?>" <?php if($rowServiceName['id']==$rowService['service_id']){echo "selected";}?>><?php echo $rowServiceName['service_name'];?></option>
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
																								<span>Service Criteria</span>
																							</div>
																							<div class="col-md-8">
																								<select id="selectCriteria" class="select2 form-control" multiple="multiple">
																								<?php
																									$selectCriteriaName = mysqli_query($conn,"select * from criteria_master order by criteria_name asc");
																									while($rowCriteriaName = mysqli_fetch_array($selectCriteriaName))
																									{
																								?>
																									<option value="<?php echo $rowCriteriaName['id'];?>" <?php if($rowCriteriaName['id']==$rowService['criteria_id']){echo "selected";}?>><?php echo $rowCriteriaName['criteria_name'];?></option>
																								<?php
																									}
																								?>
																								</select>
																							</div>
																						</div>
																					</div>
																				</div>
																			</div>
																			<div class="modal-footer">
																				<button type="button" onclick="editService(<?php echo $counter;?>);" id="editServiceButton<?php echo $counter;?>" class="btn btn-primary mr-1 mb-1">Edit Service</button>
																				<button style="display:none;" id="loadingEditServiceButton<?php echo $counter;?>" class="btn btn-danger mb-1" type="button" disabled>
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
															<th>ID</th>
															<th>Service Name</th>
															<th>Criteria Name</th>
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
		<script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
		<script src="app-assets/js/scripts/forms/select/form-select2.js"></script>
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