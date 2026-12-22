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
    	if(in_array(15, $user_roles) || in_array(16, $user_roles))
		{		
			$mainPageName = "Freelancer Master";
			$subPageName = "List Freelancer";
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Freelancer's List View | Lenstax</title>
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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css" />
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
										<h4 class="card-title">Freelancer's List View</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard"> 
											<div class="table-responsive"> 
												<table class="table zero-configuration" id="freelancer_table">
													<thead>
														<tr>
															<th>Freelancer Id</th>
															<th>Freelancer Name</th>
															<th>Contact</th>
															<th>Address</th>
															<th>Status</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$counter = 1;
														if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
														{
															$cate = mysqli_query($conn,"select * from freelancer_details order by freelancer_id desc");
														}
														else
														{
															$cate = mysqli_query($conn,"select * from freelancer_details where added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."' order by freelancer_id desc");
														}
														while($order = mysqli_fetch_assoc($cate))
														{
													?>
														<tr>
															<td>
																<?php echo $order['freelancer_id']; ?>
																<input type="hidden" id="valueId<?php echo $counter;?>" value="<?php echo $function->dataEncryption($order['freelancer_id']); ?>">
															</td>
															<td><?php echo $order['freelancer_full_name']; ?></td>
															<td><?php echo $order['contact']; ?></td>
															<td><?php echo $order['address_details']; ?></td>
														<?php 
															if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
															{
														?>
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
																if($order['status']==1)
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
																		<?php 
																			if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
																			{
																		?>
																			<a class="dropdown-item" href="cashPaymentFreelancer?value=<?php echo $function->dataEncryption($order['freelancer_id']); ?>" target="_blank">Cash Payment</a>
																			<div class="dropdown-divider"></div>
																		<?php
																			}
																		?>
																			<a class="dropdown-item" href="editFreelancer?value=<?php echo $function->dataEncryption($order['freelancer_id']); ?>" target="_blank">Edit</a>
																			<a class="dropdown-item" href="#" onclick="deleteFreelancer('<?php echo $function->dataEncryption($order['freelancer_id']); ?>');">Delete</a>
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
				$('#freelancerDocuments').val(x);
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
			function updateStatus(x)
			{
				valueId = document.getElementById("valueId"+x).value;
				customSwitch = document.getElementById("customSwitch"+x);
				if(confirm("Are You sure You Want To Update The Status ???"))
				{
					if (customSwitch.checked == true)
					{
					    var datastring = "statusRole=activeFreelancer&valueId="+valueId;
				  	} 
				  	else 
				  	{
					    var datastring = "statusRole=inactiveFreelancer&valueId="+valueId;
				  	}
				  	$.ajax({
						type: 'POST',
						url: 'backendFilesFolders/updateStatusFreelancer',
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
			function deleteFreelancer(x)
			{
				if(confirm("Are You Sure You Want To Delete This Freelancer?"))
				{
					var datastring="selectFreelancer="+x;
					$.ajax({
						url: "backendFilesFolders/deleteFreelancer",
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