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
    	if(in_array(111, $user_roles) || in_array(112, $user_roles))
		{		
			$mainPageName = "Marketing Staff Master";
			$subPageName = "List Marketing Staff";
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
				<div class="content-header row"></div>
				<div class="content-body">
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card"> 
									<div class="card-header">
										<h4 class="card-title">Marketing Staff List View</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table zero-configuration" id="user_table">   
													<thead>
														<tr>
															<th>User Id</th>
															<th>User's Name</th> 
															<th>Parent Id</th>
															<th>Branch</th>
															<th>Security Code</th> 
															<th>Contact</th>
															<th>Email</th>
															<th>Status</th>
															<th>Action</th> 
														</tr>
													</thead>
													<tbody>
													<?php
														$counter = 1; 
														if($_SESSION['userDataLenstaxCrm']['user_role']==1 || $_SESSION['userDataLenstaxCrm']['user_role']==7 || $_SESSION['userDataLenstaxCrm']['user_role']==11) 
														{
															$cate = mysqli_query($conn,"SELECT * FROM user_maketing_table order by full_name asc");
														}
														else 
														{
															$cate = mysqli_query($conn,"SELECT * FROM user_maketing_table where parent_id='".$_SESSION['userDataLenstaxCrm']['user_id']."' order by user_id desc");
															echo "SELECT * FROM user_maketing_table where parent_id='".$_SESSION['userDataLenstaxCrm']['user_id']."' order by user_id desc";
														}
														while($order = mysqli_fetch_assoc($cate))
														{
															$securityCode = mysqli_query($conn,"select security_pin from marketing_staff_login_details where user_id='".$order['user_id']."'");
															$rowSecurityCode = mysqli_fetch_array($securityCode);

															$selectParentUser = mysqli_query($conn,"select * from user_table where user_id='".$order['parent_id']."'");
															$rowPartnerUser = mysqli_fetch_array($selectParentUser);
															$fullName = $rowPartnerUser['first_name']." ".$rowPartnerUser['middle_name']." ".$rowPartnerUser['last_name'];

															$selectBranch = mysqli_query($conn,"select * from marketing_staff_location_details where location_id='".$order['branch_id']."'");
															$rowBranch = mysqli_fetch_array($selectBranch);
													?>
														<tr class="dark-Text">
															<td> 
																<?php echo $order['user_id']; ?>
																<input type="hidden" id="valueId<?php echo $counter;?>" value="<?php echo $function->dataEncryption($order['user_id']); ?>">	 																
															</td>
															<td><?php echo $order['full_name']; ?></td> 
													<?php
														if($_SESSION['userDataLenstaxCrm']['user_role']==1 || $_SESSION['userDataLenstaxCrm']['user_role']==7 || $_SESSION['userDataLenstaxCrm']['user_role']==11) 
														{
													?>
															<td>
																<select name="selectManager<?php echo $order['user_id']; ?>" id="selectManager<?php echo $order['user_id']; ?>" class="form-control" onchange="updateManager(<?php echo "'".$order['user_id']."'"; ?>);">
																<?php
																	$selectParentUser1 = mysqli_query($conn,"select * from user_table where status='ACTIVE' order by first_name asc");
																	while($rowPartnerUser1 = mysqli_fetch_array($selectParentUser1))
																	{
																?>
																 	<option value="<?php echo $rowPartnerUser1['user_id']; ?>"<?php if($order['parent_id']==$rowPartnerUser1['user_id']){echo "selected";}?>><?php echo $rowPartnerUser1['first_name']." ".$rowPartnerUser1['last_name'];?></option>
																<?php
																	}
																?>
															</td>
													<?php
														}
														else
														{
													?>
															<td><?php echo $fullName; ?></td> 
													<?php
														}
													?>
															<td><?php echo $rowBranch['location_name']; ?></td> 
															<td><?php echo $rowSecurityCode['security_pin']; ?></td>  
															<td><?php echo $order['mobile']; ?></td>
															<td><?php echo $order['email']; ?></td>
															<td>
														<?php
															if($_SESSION['userDataLenstaxCrm']['user_role']==1 || $_SESSION['userDataLenstaxCrm']['user_role']==7 || $_SESSION['userDataLenstaxCrm']['user_role']==11)
															{
														?>
																<div class="custom-control custom-switch switch-lg custom-switch-success mr-2 mb-1">
					                                                <input type="checkbox" class="custom-control-input" onchange="updateStatus(<?php echo $counter;?>);" id="customSwitch<?php echo $counter;?>" <?php if($order['status']==1){echo "checked";}?>>
					                                                <label class="custom-control-label" for="customSwitch<?php echo $counter;?>">
					                                                    <?php
						                                                    if($order['status']==1)
						                                                    {
				                                                    	?>
					                                                    		<span class="switch-text-left">Active</span>
					                                                    <?php
					                                                		}
					                                                    	else if($order['status']==0)
					                                                    	{
			                                                    		?>
					                                                    		<span class="switch-text-right">Inactive</span>
					                                                    <?php
					                                                		}
					                                                    ?>
					                                                </label>
					                                            </div>
					                                    <?php
					                                    	}
					                                    	else
					                                    	{
					                                    		if($order['status']==1)
						                                        {
						                                        	echo "Active";
						                                        }
						                                        else
						                                        {
						                                        	echo "Inactive";
						                                        }
						                                    }
					                                    ?>
															</td>
															<td class="product-action"> 
																<div class="btn-group">
																	<div class="dropdown">
																		<button class="btn bg-gradient-primary dropdown-toggle mr-1 mb-1 waves-effect waves-light" type="button" id="dropdownMenuButton101" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
																			Action
																		</button>
																		<div class="dropdown-menu" aria-labelledby="dropdownMenuButton101" x-placement="bottom-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
																			<a class="dropdown-item" href="#" onclick="documentModal(<?php echo $order['user_id']; ?>);">Upload Document</a>
																			<a class="dropdown-item" href="#" onClick="window.open('https://system.lenstax.com/employeeDocument.php?userId=<?php echo $function->dataEncryption($order['user_id']); ?>','Document Upload','width=600,height=400');">View Document</a>
																		<?php
																			if(in_array(112, $user_roles))
																			{
																		?>
																			<a class="dropdown-item" href="editMarketingStaff?value=<?php echo $function->dataEncryption($order['user_id']); ?>">Edit</a>
																			<a class="dropdown-item" href="#" onclick="deleteUser('<?php echo $function->dataEncryption($order['user_id']); ?>');">Delete</a>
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
											<form action="backendFilesFolders/employeeDocumentsUpload" id="orderDocumentsUpload" method="POST" enctype="multipart/form-data">
												<input type="hidden" id="userDocuments" name="userDocuments" value="">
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
		<?php include 'base/footer.php'; ?>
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
			function updateStatus(x)
			{
				valueId = document.getElementById("valueId"+x).value;
				customSwitch = document.getElementById("customSwitch"+x);
				if(confirm("Are You sure You Want To Update The Status ???")) 
				{
					if (customSwitch.checked == true)
					{
						var datastring="status=inactiveUser&userId="+valueId;
				  	} 
				  	else 
				  	{
				  		var datastring="status=activeUser&userId="+valueId;
				  	}
				  	$.ajax({
						type: 'POST',
						url: 'backendFilesFolders/updateStatusMarketingStaff', 
						data: datastring,
						success: function (result)
						{
							// alert(result);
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
			function updateManager(x)
			{
				var managerId = $('#selectManager'+x).val();
				$.ajax({
					type: "POST",
					url: "backendFilesFolders/updateDedicatedManagerMarketingStaff", 
					data:'managerId='+managerId+'&staff_id='+x,
					success: function(data)
					{
						alert("Updated Successfully...");
						// alert(result);
					}
				});
			}
			function documentModal(x)
			{
				$('#exampleModalScrollable').modal('show');
				$('#userDocuments').val(x);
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
			function deleteUser(x)
			{
				if(confirm("Are You Sure You Want To Delete This user?"))
				{
					var datastring="selectUser="+x;
					$.ajax({
						url: "backendFilesFolders/deleteUser",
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