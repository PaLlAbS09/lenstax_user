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
		if(in_array(18, $user_roles) || in_array(19, $user_roles))
		{		
			$mainPageName = "Organization Master";
			$subPageName = "List Organization";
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
										<h4 class="card-title">Organization List View</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table zero-configuration table-bordered" id="customer_table">
													<thead>
														<tr>
															<th>Org. ID</th>
															<th>Org. Name</th>
															<th>Customer Name</th>
															<th>Dedicated Manager</th>
															<th>Relationship Manager</th>
															<th>Opening Balance</th>
															<th>Status</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$counter = 1;
														if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
														{
															$cate = mysqli_query($conn,"SELECT * FROM organization_master where status='1' ORDER BY organization_id DESC");
														}
														else
														{
															$cate = mysqli_query($conn,"SELECT * FROM organization_master where status='1' and dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."' ORDER BY organization_id DESC");
														}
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
														<tr> 
															<td class="product-name">
																<?php echo $order['organization_id']; ?>
																<input type="hidden" id="valueId<?php echo $counter;?>" value="<?php echo $function->dataEncryption($order['organization_id']); ?>">	
															</td>
															<td><?php echo $order['organization_name']; ?></td>
															<td id="payment_amount"><?php echo $first_name.' '.$middle_name.' '.$last_name;?></td>
														<?php
															if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7")
															{
														?> 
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
																	$selectRelationshipManager = mysqli_query($conn,"select user_id,first_name,last_name from user_table where status='ACTIVE'");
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
															<td>
																<div class="custom-control custom-switch switch-lg custom-switch-success mr-2 mb-1">
					                                                <input type="checkbox" class="custom-control-input" onchange="updateStatus(<?php echo $counter;?>);" id="customSwitch<?php echo $counter;?>" <?php if($order['status']==1){echo "checked";}?>>
					                                                <label class="custom-control-label" for="customSwitch<?php echo $counter;?>">
					                                                    <span class="switch-text-left">Active</span>
					                                                    <span class="switch-text-right">Inactive</span>
					                                                </label>
					                                            </div>
															</td>
														<?php
															}
															else 
															{
														?>
															<td>
																<?php
																	$selectDirectManager = mysqli_query($conn,"select user_id,first_name,last_name from user_table where user_id='".$order['dedicated_manager']."' and status='ACTIVE'");
																	$rowDirectManager = mysqli_fetch_array($selectDirectManager);
																	echo $rowDirectManager['first_name']." ".$rowDirectManager['last_name'];
																?>
															</td>
															<td>
																<?php
																	$selectRelationshipManager = mysqli_query($conn,"select user_id,first_name,last_name from user_table where user_id='".$order['relationship_manager']."' and status='ACTIVE'");
																	$rowRelationshipManager = mysqli_fetch_array($selectRelationshipManager);
																	echo $rowRelationshipManager['first_name']." ".$rowRelationshipManager['last_name']; 
																?>
															</td>
															<td><?php echo $order['opening_balance'];?></td>
															<td>
																<?php
																	if($order['status']=="1")
																	{
																		echo "Active";
																	}
																	else
																	{
																		echo "Inactive";
																	}
																?>
															</td>
														<?php
															}
														?> 
															<td class="product-action">
																<div class="btn-group">
																	<div class="dropdown">
																		<button class="btn bg-gradient-primary dropdown-toggle mr-1 mb-1 waves-effect waves-light" type="button" id="dropdownMenuButton101" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
																			Action
																		</button>
																		<div class="dropdown-menu" aria-labelledby="dropdownMenuButton101" x-placement="bottom-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
																			<a class="dropdown-item" href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($order['organization_id']); ?>" target="_blank">Manage Organization</a>
																			<a class="dropdown-item" href="#" onclick="documentModal(<?php echo $order['organization_id']; ?>);">Upload Document</a>
																			<a class="dropdown-item" href="#" onClick="window.open('./organizationDocument.php?organization_id=<?php echo $function->dataEncryption($order['organization_id']); ?>','Document Upload','width=600,height=400');">View Document</a>
																		<?php 
																			if(in_array(19, $user_roles))
																			{
																		?>
																			<a class="dropdown-item" href="updateOrganization?value=<?php echo $function->dataEncryption($order['organization_id']); ?>" target="_blank">Update</a>
																		<?php
																			}
																			if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
																			{
																		?>
																			<a class="dropdown-item" href="#" onclick="deleteOrganization(<?php echo $order['organization_id']; ?>);">Delete</a>
																		<?php
																			}
																		?>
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
											</div>
										</div>
									</div>
								</div>
							</div> 
							<div class="modal fade" id="exampleModalScrollable" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
								<div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
									<div class="modal-content">
										<div class="modal-header">
											<h5 class="modal-title" id="exampleModalScrollableTitle">Upload documents</h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">&times;</span>
											</button>
										</div>
										<div class="modal-body">
											<form action="backendFilesFolders/organizationDocumentsUpload" id="orderDocumentsUpload" method="POST" enctype="multipart/form-data">
												<input type="hidden" id="organizationDocuments" name="organizationDocuments" value="">
												<div class="row after-add-more">
													<div class="form-group col-md-4">
														<label>Document name</label>
														<input type="text" name="document_name[]" class="form-control"> 
													</div>
													<div class="form-group col-md-4">
														<label>Document</label>
														<input type="file" name="document[]" class="form-control">
													</div>
													<div class="form-group col change">
														<a class="btn btn-success add-more">+ Add More</a>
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
			function documentModal(x)
			{
				$('#exampleModalScrollable').modal('show');
				$('#organizationDocuments').val(x); 
			}
			$('.add-more').click(function(){
				var html = $(".after-add-more").first().clone();
                $(html).find(".change").html("<a class='btn btn-danger remove'>- Remove</a>");
				$(".after-add-more").last().after(html);
			});
      
			$("body").on("click",".remove",function(){ 
				$(this).parents(".after-add-more").remove();
			});
			function submitForm()
			{
				document.getElementById("submitButton").style.display = "none";
				document.getElementById("loadingButton").style.display = "block";
				document.getElementById("orderDocumentsUpload").submit();
			}
			function manageOrganization(x)
			{
				window.open("manageOrganization?activeTab=information&value="+x,"_blank"); 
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
			function updateStatus(x)
			{
				valueId = document.getElementById("valueId"+x).value;
				customSwitch = document.getElementById("customSwitch"+x);
				if(confirm("Are You sure You Want To Update The Status ???"))
				{
					if (customSwitch.checked == true)
					{
					    var datastring = "statusRole=activeOrganization&valueId="+valueId;
				  	} 
				  	else 
				  	{
					    var datastring = "statusRole=inactiveOrganization&valueId="+valueId;
				  	}
				  	$.ajax({
						type: 'POST',
						url: 'backendFilesFolders/updateStatusOrganization',
						data: datastring,
						success: function (result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Status Updated Successfully !!!");
								location.reload();
							}
							else
							{
								alert("Database error "+result+" !!!");
								return;
							}
						}
					});
				}
			} 
			function inactiveOrganization(x)
			{
				if(confirm("Want to Update?"))
		    	{
			    	var datastring="statusRole=inactiveOrganization&org_id="+x;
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
			function activeOrganization(x)
			{
				if(confirm("Want to Update?"))
		    	{
			    	var datastring="statusRole=activeOrganization&org_id="+x;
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
			function updatePreviousDues(x)
			{
				var openingBalance = $('#openingBalance'+x).val();
				$.ajax({
					type: "POST",
					url: "backendFilesFolders/updatePreviousDues",
					data:'openingBalance='+openingBalance+'&org_id='+x,
					success: function(data)
					{
						alert("Updated Successfully...");
						location.reload();
					}
				});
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
			function fetchledger(x)
			{
				location.href="organizationLedger?value="+x;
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