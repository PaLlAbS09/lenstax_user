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
			$mainPageName = "Customer Master";
			$subPageName = "List Customer"; 
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Customer's List View | Lenstax</title>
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
										<h4 class="card-title">Customer's List View</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table zero-configuration" id="customer_table">
													<thead>
														<tr>
															<th>Customer Id</th>
															<th>Customer Name</th>
															<th>Contact</th>
															<th>Address</th>
															<th>Ledger Balance</th>
															<th>Status</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
													<?php
														if($_SESSION['userDataLenstaxCrm']['user_id']!=="1000001")
														{
															$cate = mysqli_query($conn,"select * from customer_master where create_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
															while($order = mysqli_fetch_assoc($cate))
															{
													?> 
															<tr>
																<td><?php echo $order['customer_id']; ?></td>
																<td><?php echo $order['first_name'].' '.$order['middle_name'].' '.$order['last_name']; ?></td>
																<td><?php echo $order['mobile']; ?></td>
																<td><?php echo $order['address']; ?></td>
															<?php
																if($_SESSION['userDataLenstaxCrm']['user_id']=="1000001")
																{
															?>
																<td><input type="number" value="<?php echo $order['wallet']; ?>" class="form-control" placeholder="LEDGER BALANCE" id="customerWalletBalance<?php echo $order['customer_id'];?>" onchange="updateWalletAmount(<?php echo $order['customer_id'];?>);"></td>
															<?php
																}
																else
																{
															?>
																<td><?php echo $order['wallet']; ?></td>
															<?php
																} 
															?>
															    <td>
															        <?php
															        if($order['status']=='INACTIVE')
															        {
															        ?>
	    														        <input type="button" onclick="activeCustomer('<?php echo $function->dataEncryption($order['customer_id']); ?>')" class="btn btn-success" value="Active"> 
	    															<?php
															        }
															        else
															        {
															        	echo "Active";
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
																				<a class="dropdown-item" href="#" onclick="documentModal(<?php echo $order['customer_id']; ?>);">Upload Document</a>
																				<a class="dropdown-item" href="#" onClick="window.open('./customerDocument.php?customer_id=<?php echo $function->dataEncryption($order['customer_id']); ?>','Document Upload','width=600,height=400');">View Document</a>
																			<?php
																				if(in_array(16, $user_roles))
																				{
																			?>
																				<a class="dropdown-item" href="editCustomer?value=<?php echo $function->dataEncryption($order['customer_id']); ?>">Edit</a>
																				<?php
																					if($_SESSION['userDataLenstaxCrm']['user_id']=="1000001")
																					{
																				?>
																				<a class="dropdown-item" href="#" onclick="deleteCustomer('<?php echo $function->dataEncryption($order['customer_id']); ?>');">Delete</a>
																				<?php
																					}
																				}
																			?>
																			</div>
																		</div>
																	</div>
																</td>
															</tr>
													<?php
															}
														}
														else
														{
															$cate = mysqli_query($conn,"select * from customer_master order by customer_id desc");
															while($order = mysqli_fetch_assoc($cate))
															{
													?>
															<tr>
																<td><?php echo $order['customer_id']; ?></td>
																<td><?php echo $order['first_name'].' '.$order['middle_name'].' '.$order['last_name']; ?></td>
																<td><?php echo $order['mobile']; ?></td>
																<td><?php echo $order['address']; ?></td>
															<?php
																if($_SESSION['userDataLenstaxCrm']['user_id']=="1000001")
																{
															?>
																<td><input type="number" value="<?php echo $order['wallet']; ?>" class="form-control" placeholder="LEDGER BALANCE" id="customerWalletBalance<?php echo $order['customer_id'];?>" onchange="updateWalletAmount(<?php echo $order['customer_id'];?>);"></td>
															<?php
																}
																else
																{
															?>
																<td><?php echo $order['wallet']; ?></td>
															<?php
																} 
															?>
															    <td>
															        <?php
															        if($order['status']=='INACTIVE')
															        {
															        ?>
	    														        <input type="button" onclick="activeCustomer('<?php echo $function->dataEncryption($order['customer_id']); ?>')" class="btn btn-success" value="Active">
	    															<?php
															        }
															        else
															        {
															        	echo "Active";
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
																				<a class="dropdown-item" href="#" onclick="documentModal(<?php echo $order['customer_id']; ?>);">Upload Document</a>
																				<a class="dropdown-item" href="#" onClick="window.open('./customerDocument.php?customer_id=<?php echo $function->dataEncryption($order['customer_id']); ?>','Document Upload','width=600,height=400');">View Document</a>
																			<?php
																				if(in_array(16, $user_roles))
																				{
																			?>
																				<a class="dropdown-item" href="editCustomer?value=<?php echo $function->dataEncryption($order['customer_id']); ?>">Edit</a>
																				<?php
																					if($_SESSION['userDataLenstaxCrm']['user_id']=="1000001")
																					{
																				?>
																				<a class="dropdown-item" href="#" onclick="deleteCustomer('<?php echo $function->dataEncryption($order['customer_id']); ?>');">Delete</a>
																				<?php
																					}
																				}
																			?>
																			</div>
																		</div>
																	</div>
																</td>
															</tr>
													<?php
															}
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
											<form action="backendFilesFolders/customerDocumentsUpload" id="orderDocumentsUpload" method="POST" enctype="multipart/form-data">
												<input type="hidden" id="customerDocuments" name="customerDocuments" value="">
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
				$('#customerDocuments').val(x);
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
			function activeCustomer(x)
			{
			    if(confirm("Want to Deactivate The Customer?"))
			    {
					var datastring="status=activeCustomer&customerId="+x;
					$.ajax({
						url: "backendFilesFolders/updateStatusCustomer",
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
			function deleteCustomer(x)
			{
				if(confirm("Are You Sure You Want To Delete This Customer?"))
				{
					var datastring="selectCustomer="+x;
					$.ajax({
						url: "backendFilesFolders/deleteCustomer",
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