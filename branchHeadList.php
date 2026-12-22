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
		if(in_array(108, $user_roles))
		{
			$mainPageName = "Branch Head Management";
			$subPageName = "Branch Head Management";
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
		<script>
			function addNewBranch()
			{
				document.getElementById("addNewBranchButton").style.display = "none";
				document.getElementById("loadingAddNewBranchButton").style.display = "block";
				
				selectBranch=document.getElementById("selectBranch").value;
				// dmparentid=document.getElementById("dmparentid").value;
				selectBranchHeadName=document.getElementById("selectBranchHeadName").value;
				
				if(selectBranch=="")
				{
					alert("Please Select Branch Name Befor Submit");
					document.getElementById("addNewBranchButton").style.display = "block";
					document.getElementById("loadingAddNewBranchButton").style.display = "none";
					return;
				}
				else if(selectBranchHeadName=="")
				{
					alert("Please Select Branch Head Name Befor Submit");
					document.getElementById("addNewBranchButton").style.display = "block";
					document.getElementById("loadingAddNewBranchButton").style.display = "none";
					return;
				}
				else
				{
					var datastring="selectBranch="+selectBranch+"&selectBranchHeadName="+selectBranchHeadName+"&role=branchHeadAdd"; 
					$.ajax({
						url: "backendFilesFolders/branchHeadListBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Branch Head Added Successfully !!!");
								location.reload();
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Branch Head Added Already !!!");
								document.getElementById("addNewDistrictButton").style.display = "block";
								document.getElementById("loadingAddNewDistrictButton").style.display = "none";
								return;
							}
							else
							{
								alert("Database error "+result+" !!!");
								document.getElementById("addNewDistrictButton").style.display = "block";
								document.getElementById("loadingAddNewDistrictButton").style.display = "none";
								return;
							}
						}
					});
				}
			} 
			function editDetails(x)
			{
				document.getElementById("updateServicePaymentButton"+x).style.display = "none";
				document.getElementById("loadingUpdateServicePaymentButton"+x).style.display = "block"; 
				
				valueId=document.getElementById("valueId"+x).value;
				selectBranchHeadName=document.getElementById("selectBranchHeadName"+x).value;
				
				if(selectBranchHeadName=="")
				{
					alert("Please Provide Branch Head Name Name Befor Submit");
					document.getElementById("updateServicePaymentButton"+x).style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton"+x).style.display = "none";
					return;
				}
				else
				{
					var datastring="selectBranchHeadName="+selectBranchHeadName+"&role=updateBranchDetails&valueId="+valueId;
					$.ajax({
						url: "backendFilesFolders/branchHeadListBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Branch Head Updated Successfully !!!");
								location.reload();
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Branch Head Added Already !!!");
								document.getElementById("editDistrictButton"+x).style.display = "block";
								document.getElementById("loadingEditDistrictButton"+x).style.display = "none";
								return;
							}
							else
							{
								alert("Database error "+result+" !!!");
								document.getElementById("editDistrictButton"+x).style.display = "block";
								document.getElementById("loadingEditDistrictButton"+x).style.display = "none";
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
										<h4 class="card-title">Add Branch Details</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<button class="btn btn-primary mb-2" data-toggle="modal" data-target="#addNewDistrictModal"><i class="feather icon-plus"></i>&nbsp; Add new record</button>
											<div class="modal fade text-left" id="addNewDistrictModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
												<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h4 class="modal-title" id="myModalLabel17">Add Branch Details</h4>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
															</button>
														</div>
														<div class="modal-body">
															<div class="row">
																<div class="col-6">
																	<div class="form-group row">
																		<div class="col-md-4"> 
																			<span>Branch Name</span>
																		</div>
																		<div class="col-md-8">
																			<select id="selectBranch" name='selectBranch' class="form-control">
																				<option value="">--SELECT BRANCH--</option>
																			<?php
																				$selectBranch = mysqli_query($conn,"SELECT * FROM `branch_details` where status='Active' order by branch_name asc");
																				while($rowBranch = mysqli_fetch_array($selectBranch))
																				{
																			?>
																				<option value="<?php echo $rowBranch['branch_id'];?>"><?php echo $rowBranch['branch_name'];?></option>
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
																			<span>Branch Head Name</span>
																		</div>
																		<div class="col-md-8">
																			<select id="selectBranchHeadName" class="form-control">
																				<option value="">--SELECT BRANCH HEAD--</option>
																			<?php
																				$selectdm = mysqli_query($conn,"select * from user_table where status='ACTIVE' order by first_name asc");
																				while($rowdm = mysqli_fetch_array($selectdm))
																				{
																			?>
																				<option value="<?php echo $rowdm['user_id'];?>"><?php echo $rowdm['first_name']." ".$rowdm['last_name'];?></option>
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
															<button type="button" onclick="addNewBranch();" id="addNewBranchButton" class="btn btn-primary mr-1 mb-1">Add Branch Details</button>
															<button style="display:none;" id="loadingAddNewBranchButton" class="btn btn-danger mb-1" type="button" disabled>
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
															<th>Branch Name</th>
															<th>Branch Head Name</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$counter = 1;
														$branchdetails= mysqli_query($conn,"select * from branch_head_details where status='1'");
														while($rowBranchDetails = mysqli_fetch_array($branchdetails))
														{
													?> 
														<tr>
															<td><?php echo $rowBranchDetails['id'];?></td>
															<td>
															<?php
																$selectBranch = mysqli_query($conn,"select * from branch_details where branch_id ='".$rowBranchDetails['branch_id']."'");
																$rowBranch = mysqli_fetch_array($selectBranch);
																echo $rowBranch['branch_name'];
															?>
															</td>
															<td>
															<?php
																$selectUser = mysqli_query($conn,"select * from user_table where user_id ='".$rowBranchDetails['branch_head_id']."'");
																$rowUser = mysqli_fetch_array($selectUser);
																echo $rowUser['first_name']." ".$rowUser['last_name'];
															?>
															</td>
															<td><input type="button" class="btn btn-success" value="Update" data-toggle="modal" data-target="#addNewStateModal<?php echo $counter;?>">
																<div class="modal fade text-left" id="addNewStateModal<?php echo $counter;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
																	<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
																		<div class="modal-content">
																			<div class="modal-header">
																				<h4 class="modal-title" id="myModalLabel17">Update Branch Head Details</h4>
																				<input type="hidden" value="<?php echo $function->dataEncryption($rowBranchDetails['id']);?>" id="valueId<?php echo $counter;?>">
																				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																					<span aria-hidden="true">&times;</span>
																				</button>
																			</div>
																			<div class="modal-body">
																				<div class="row">
																					<div class="col-6">
																						<div class="form-group row">
																							<div class="col-md-4">
																								<span>Branch Name</span>
																							</div>
																							<div class="col-md-8">
																							<?php
																								$selectBranch = mysqli_query($conn,"SELECT * FROM `branch_details` where status='Active' and branch_id='".$rowBranchDetails['branch_id']."'");
																								$rowBranch = mysqli_fetch_array($selectBranch);
																							?>
																								<input type="text" id="selectBranch<?php echo $counter;?>" class="form-control" name="selectBranch" value="<?php echo $rowBranch['branch_name'];?>" placeholder="State Name" disabled>
																							</div>
																						</div>
																					</div>
																					<div class="col-6">
																						<div class="form-group row">
																							<div class="col-md-4">
																								<span>Branch Head Name</span>
																							</div>
																							<div class="col-md-8">
																								<select id="selectBranchHeadName<?php echo $counter;?>" class="form-control" name="selectBranchHeadName">
																									<option value="">--SELECT BRANCH HEAD--</option>
																								<?php
																									$selectdm = mysqli_query($conn,"select * from user_table where status='ACTIVE'");
																									while($rowdm = mysqli_fetch_array($selectdm))
																									{
																								?>
																									<option value="<?php echo $rowdm['user_id'];?>" <?php if($rowdm['user_id']==$rowBranchDetails['branch_head_id']){echo "selected";}?>><?php echo $rowdm['first_name']." ".$rowdm['last_name'];?></option>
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
																				<button type="button" onclick="editDetails(<?php echo $counter;?>);" id="updateServicePaymentButton<?php echo $counter;?>" class="btn btn-primary mr-1 mb-1">Update</button>
																				<button style="display:none;" id="loadingUpdateServicePaymentButton<?php echo $counter;?>" class="btn btn-danger mb-1" type="button" disabled>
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
															<th>Branch Name</th>
															<th>Branch Head Name</th>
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