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
    	if(in_array(12, $user_roles) || in_array(13, $user_roles))
		{		
			$mainPageName = "Employee Master";
			$subPageName = "List Employee";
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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
		<style>
	        .addBtn
	        {
	            background-image: linear-gradient(to right, rgba(247, 0, 2, 1), rgba(2, 73, 195, 1));
	            padding: 8px 18px;
	            color: #fff;
	            font-weight: 500;
	            font-size: 14px;
	            border-radius: 15px;
	            text-decoration: none;
	    	}
	    	.addBtn:hover
	    	{
	            color: #fff;
	            box-shadow: 0px 10px 5px #ccc;
        	}
	        .addBtn2
	        {
	            background-image: linear-gradient(to right, rgba(72, 0, 255, 1), rgba(255, 255, 255, 1));
	            padding: 8px 18px;
	            color: #fff;
	            font-weight: 500;
	            font-size: 14px;
	            border-radius: 15px;
	            text-decoration: none;
	    	}
	    	.addBtn2:hover
	    	{
	            color: #fff;
	            box-shadow: 0px 10px 5px #ccc;
        	}
			.addBtn3
	        {
	            background-image: linear-gradient(to right, rgba(18, 203, 120, 1), rgba(196, 239, 141, 1));
	            padding: 8px 18px;
	            color: #fff;
	            font-weight: 500;
	            font-size: 14px;
	            border-radius: 15px;
	            text-decoration: none;
	    	}
	    	.addBtn3:hover
	    	{
	            color: #fff;
	            box-shadow: 0px 10px 5px #ccc;
        	}
			.addBtn4
	        {
	            background-image: linear-gradient(to right, rgba(216, 117, 232, 1), rgba(196, 239, 141, 1));
	            padding: 8px 18px;
	            color: #fff;
	            font-weight: 500;
	            font-size: 14px;
	            border-radius: 15px;
	            text-decoration: none;
	    	}
	    	.addBtn4:hover
	    	{
	            color: #fff;
	            box-shadow: 0px 10px 5px #ccc;
        	}
			.addBtn5
	        {
	            background-image: linear-gradient(to right, rgba(235, 63, 63, 1), rgba(71, 224, 235, 1));
	            padding: 8px 18px;
	            color: #fff;
	            font-weight: 500;
	            font-size: 14px;
	            border-radius: 15px;
	            text-decoration: none;
	    	}
	    	.addBtn5:hover
	    	{
	            color: #fff;
	            box-shadow: 0px 10px 5px #ccc;
        	}
			.addBtn6
	        {
	            background-image: linear-gradient(to right, rgba(0, 159, 147, 1), rgba(121, 244, 235, 1));
	            padding: 8px 18px;
	            color: #fff;
	            font-weight: 500;
	            font-size: 14px;
	            border-radius: 15px;
	            text-decoration: none;
	    	}
	    	.addBtn6:hover
	    	{
	            color: #fff;
	            box-shadow: 0px 10px 5px #ccc;
        	}

			body.glass-dark-mode .dropdown .dropdown-menu .dropdown-item:hover {
				background-color: #101622 !important;
			}

			body.glass-dark-mode .dropdown .dropdown-menu::before {
				left: 10rem !important;
				background: #1d2a3b !important;
			}

			body.glass-dark-mode .table-row-text{
				color: #d0d0d0 !important;
			}
        </style>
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
										<h4 class="card-title">User's List View</h4>
										<!-- <input type="text" name="test"id="test" value=""> -->
																
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table zero-configuration" id="user_table">
													<thead>
														<tr>
															<th>User Id</th>
															<th>User's Name</th>
															<th>Contact</th>
															<th>Email</th>
															<th>Branch</th>
															<th>Status</th>
															<th>Add to Other PlatForm</th>
															<th>Action</th> 
														</tr>
													</thead>
													<tbody> 
													<?php
														$cate = mysqli_query($conn,"SELECT * FROM user_table WHERE status='ACTIVE' and user_id NOT IN ('1000001') order by user_id desc");
														while($order = mysqli_fetch_assoc($cate))
														{
															$branch=mysqli_query($conn,"select * from branch_details where branch_id ='".$order['branch_id']."'");
															$roworder= mysqli_fetch_assoc($branch)
													?>
														<tr class="table-row-text">
															<td><?php echo $order['user_id']; ?></td>
															<td class="product-name"><?php echo $order['first_name'].' '.$order['middle_name'].' '.$order['last_name']; ?></td> 
															<td><?php echo $order['mobile']; ?></td>
															<td><?php echo $order['email']; ?></td>
															<td><?php echo $roworder['branch_name']; ?></td>
															<td>
																<?php
																	if($order['status']=="ACTIVE")
																	{
																?>
																<input type="button" class="btn btn-success" onclick="updateActiveStatusEmployee('<?php echo $function->dataEncryption($order['user_id']); ?>')" value="Active">
																<?php
																	}
																	else
																	{
																?>
																<input type="button" class="btn btn-secondary" onclick="updateInctiveStatusEmployee('<?php echo $function->dataEncryption($order['user_id']); ?>')" value="Inactive">
																<?php
																	}
																?>
															</td>
															<td>
																<!-- <a class="addBtn" href="backendFilesFolders/addEmployeeToChakkabazarBackend?value=<?php echo $order['user_id'];?>">Add <i class="fa-solid fa-plus"></i></a> -->
																<!-- <button class="addBtn" onclick="addEmployeeToChakkabazar('<?php echo $function->dataEncryption($order['user_id']);?>')">Add <i class="fa-solid fa-plus"></i></button> -->
																<button class="addBtn" onclick="addEmployeeToLenspedia('<?php echo $function->dataEncryption($order['user_id']);?>')">Lenspedia <i class="fa-solid fa-plus"></i></button>
																<button class="addBtn2" onclick="addEmployeeToTicto('<?php echo $function->dataEncryption($order['user_id']);?>')">Ticto <i class="fa-solid fa-plus"></i></button>
																<button class="addBtn3" onclick="addEmployeeToPurifylooks('<?php echo $function->dataEncryption($order['user_id']);?>')">Purifylooks <i class="fa-solid fa-plus"></i></button>
																<button class="addBtn4" onclick="addEmployeeToGaaoo('<?php echo $function->dataEncryption($order['user_id']);?>')">Gaaoo <i class="fa-solid fa-plus"></i></button>
																<button class="addBtn5" onclick="addEmployeeToEveningdesk('<?php echo $function->dataEncryption($order['user_id']);?>')">Eveningdesk <i class="fa-solid fa-plus"></i></button>
																<button class="addBtn6" onclick="addEmployeeToBengalVenture('<?php echo $function->dataEncryption($order['user_id']);?>')">Bengal Venture <i class="fa-solid fa-plus"></i></button>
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
																			if(in_array(13, $user_roles))
																			{
																		?>
																			<a class="dropdown-item" href="editEmployee?value=<?php echo $function->dataEncryption($order['user_id']); ?>">Edit</a>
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
			function updateActiveStatusEmployee(x)
			{
			    if(confirm("Want to Inactivate The Employee?"))
			    {
					var datastring="status=activeUser&userId="+x;
					$.ajax({
						url: "backendFilesFolders/updateStatusEmployee",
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
			// function addEmployeeToChakkabazar(x)
			// {
			//     if(confirm("Want to Add The Employee to Chakkabazar?"))
			//     {
			// 		var datastring="userId="+x;
			// 		$.ajax({
			// 			url: "backendFilesFolders/addEmployeeToChakkabazarBackend",
			// 			type:"post",
			// 			catch:false,
			// 			data:datastring,
			// 			success: function(result)
			// 			{
	        //                 // alert(result);
	        //                 str1=result;
	        //                 str1=str1.trim();

	        //                 if(!(str1.localeCompare("1")))
	        //                 {
	        //                 	alert("User Added Successfully in Chakkabazar Server.");
	        //                     location.reload();
	        //                 }
	        //                 else if(!(str1.localeCompare("2")))
	        //                 {
	        //                     alert("User Already Added in Chakkabazar Server.");
	        //                     location.reload();
	        //                 }
	        //                 else if(!(str1.localeCompare("3")))
	        //                 {
	        //                     alert("Error In User Add in Chakkabazar Server.");
	        //                     location.reload();
	        //                 }
			// 			}
			// 		});
			//     }
			// }
			function addEmployeeToLenspedia(x)
			{
			    if(confirm("Want to Add The Employee to Lenspedia?"))
			    {
					var datastring="userId="+x;
					$.ajax({
						url: "backendFilesFolders/addEmployeeToLenspediaBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
	                        // alert(result);
	                        str1=result;
	                        str1=str1.trim();

	                        if(!(str1.localeCompare("1")))
	                        {
	                        	alert("Action taken successfully...");
	                            location.reload();
	                        }
	                        else if(!(str1.localeCompare("2")))
	                        {
	                            alert("Error....");
	                            return;
	                        }
	                        else if(!(str1.localeCompare("0")))
	                        {
	                            alert("No status in response from Server B.");
	                            return;
	                        }
						}
					});
			    }
			}
			function addEmployeeToTicto(x)
			{
			    if(confirm("Want to Add The Employee to Ticto?"))
			    {
					var datastring="userId="+x;
					$.ajax({
						url: "backendFilesFolders/addEmployeeToTictoBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
	                        // alert(result);
	                        str1=result;
	                        str1=str1.trim();

	                        if(!(str1.localeCompare("1")))
	                        {
	                        	alert("Action taken successfully...");
	                            location.reload();
	                        }
	                        else if(!(str1.localeCompare("2")))
	                        {
	                            alert("Error....");
	                            return;
	                        }
	                        else if(!(str1.localeCompare("0")))
	                        {
	                            alert("No status in response from Server B.");
	                            return;
	                        }
						}
					});
			    }
			}
			function addEmployeeToPurifylooks(x)
			{
			    if(confirm("Want to Add The Employee to Purifylooks?"))
			    {
					var datastring="userId="+x;
					$.ajax({
						url: "backendFilesFolders/addEmployeeToPurifylooksBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
	                        // alert(result);
							// document.getElementById("test").value = result;
	                        str1=result;
	                        str1=str1.trim();

	                        if(!(str1.localeCompare("1")))
	                        {
	                        	alert("Action taken successfully...");
	                            location.reload();
	                        }
	                        else if(!(str1.localeCompare("2")))
	                        {
	                            alert("Error....");
	                            return;
	                        }
	                        else if(!(str1.localeCompare("0")))
	                        {
	                            alert("No status in response from Server B.");
	                            return;
	                        }
						}
					});
			    }
			}
			function addEmployeeToGaaoo(x)
			{
			    if(confirm("Want to Add The Employee to Gaaoo?"))
			    {
					var datastring="userId="+x;
					$.ajax({
						url: "backendFilesFolders/addEmployeeToGaaooBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
	                        // alert(result);
							// document.getElementById("test").value = result;
	                        str1=result;
	                        str1=str1.trim();

	                        if(!(str1.localeCompare("1")))
	                        {
	                        	alert("Action taken successfully...");
	                            location.reload();
	                        }
	                        else if(!(str1.localeCompare("2")))
	                        {
	                            alert("Error....");
	                            return;
	                        }
	                        else if(!(str1.localeCompare("0")))
	                        {
	                            alert("No status in response from Server B.");
	                            return;
	                        }
						}
					});
			    }
			}
			function addEmployeeToEveningdesk(x)
			{
			    if(confirm("Want to Add The Employee to Eveningdesk?"))
			    {
					var datastring="userId="+x;
					$.ajax({
						url: "backendFilesFolders/addEmployeeToEveningdeskBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
	                        str1=result;
	                        str1=str1.trim();

	                        if(!(str1.localeCompare("1")))
	                        {
	                        	alert("Action taken successfully...");
	                            location.reload();
	                        }
	                        else if(!(str1.localeCompare("2")))
	                        {
	                            alert("Error....");
	                            return;
	                        }
	                        else if(!(str1.localeCompare("0")))
	                        {
	                            alert("No status in response from Server B.");
	                            return;
	                        }
						}
					});
			    }
			}
			function addEmployeeToBengalVenture(x)
			{
			    if(confirm("Want to Add The Employee to Bengal Venture?"))
			    {
					var datastring="userId="+x;
					$.ajax({
						url: "backendFilesFolders/addEmployeeToBengalVentureBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
	                        str1=result;
	                        str1=str1.trim();

	                        if(!(str1.localeCompare("1")))
	                        {
	                        	alert("Action taken successfully...");
	                            location.reload();
	                        }
	                        else if(!(str1.localeCompare("2")))
	                        {
	                            alert("Error....");
	                            return;
	                        }
	                        else if(!(str1.localeCompare("0")))
	                        {
	                            alert("No status in response from Server B.");
	                            return;
	                        }
						}
					});
			    }
			}
			function updateInctiveStatusEmployee(x)
			{
			    if(confirm("Want to Activate The Employee?"))
			    {
					var datastring="status=inactiveUser&userId="+x;
					$.ajax({
						url: "backendFilesFolders/updateStatusEmployee",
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