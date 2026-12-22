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
		if(in_array(3, $user_roles))
		{
			$mainPageName = "Product Master";
			$subPageName = "Product Management";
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
			function addNewProduct()
			{
				document.getElementById("addNewProductButton").style.display = "none";
				document.getElementById("loadingAddNewProductButton").style.display = "block";
				
				selectProductGroup=document.getElementById("selectProductGroup").value;
				productName=document.getElementById("productName").value;
				productName = productName.replace("&","~");
				professionalFees=document.getElementById("professionalFees").value;
				governmentFees=document.getElementById("governmentFees").value;
				initialPayment=document.getElementById("initialPayment").value;
				
				if(selectProductGroup=="")
				{
					alert("Please Select Product Group Name Befor Submit");
					document.getElementById("addNewProductButton").style.display = "block";
					document.getElementById("loadingAddNewProductButton").style.display = "none";
					return;
				}
				else if(productName=="")
				{
					alert("Please Provide Product Name Befor Submit"); 
					document.getElementById("addNewProductButton").style.display = "block";
					document.getElementById("loadingAddNewProductButton").style.display = "none";
					return;
				}
				else if(professionalFees=="" || professionalFees<0)
				{
					alert("Please Provide Professional Fees Befor Submit");
					document.getElementById("addNewProductButton").style.display = "block";
					document.getElementById("loadingAddNewProductButton").style.display = "none";
					return;
				}
				else if(governmentFees=="" || governmentFees<0)
				{
					alert("Please Provide Government Fees Befor Submit");
					document.getElementById("addNewProductButton").style.display = "block";
					document.getElementById("loadingAddNewProductButton").style.display = "none";
					return;
				}
				else 
				{
					var datastring="selectProductGroup="+selectProductGroup+"&productName="+productName+"&professionalFees="+professionalFees+"&governmentFees="+governmentFees+"&initialPayment="+initialPayment+"&role=productAdd";
					$.ajax({
						url: "backendFilesFolders/productMasterBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Product Added Successfully !!!");
								location.reload();
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Product Added Already !!!");
								document.getElementById("addNewProductButton").style.display = "block";
								document.getElementById("loadingAddNewProductButton").style.display = "none";
								return;
							}
							else
							{
								alert("Database error "+result+" !!!");
								document.getElementById("addNewProductButton").style.display = "block";
								document.getElementById("loadingAddNewProductButton").style.display = "none";
								return;
							}
						}
					});
				}
			} 
			function editProduct(x)
			{
				document.getElementById("editProductButton"+x).style.display = "none";
				document.getElementById("loadingEditProductButton"+x).style.display = "block";
				
				valueIdProduct=document.getElementById("valueIdProduct"+x).value;
				selectProductGroup=document.getElementById("selectProductGroup"+x).value;
				productName=document.getElementById("productName"+x).value;
				productName = productName.replace("&","~");
				professionalFees=document.getElementById("professionalFees"+x).value;
				governmentFees=document.getElementById("governmentFees"+x).value;
				initialPayment=document.getElementById("initialPayment"+x).value;
				
				if(selectProductGroup=="")
				{
					alert("Please Select Product Group Name Befor Submit");
					document.getElementById("editProductButton"+x).style.display = "block";
					document.getElementById("loadingEditProductButton"+x).style.display = "none";
					return;
				}
				else if(productName=="")
				{
					alert("Please Provide Product Name Befor Submit");
					document.getElementById("editProductButton"+x).style.display = "block";
					document.getElementById("loadingEditProductButton"+x).style.display = "none";
					return;
				}
				else if(professionalFees=="" || professionalFees<0)
				{
					alert("Please Provide Professional Fees Befor Submit");
					document.getElementById("editProductButton"+x).style.display = "block";
					document.getElementById("loadingEditProductButton"+x).style.display = "none";
					return;
				}
				else if(governmentFees=="" || governmentFees<0)
				{
					alert("Please Provide Government Fees Befor Submit");
					document.getElementById("editProductButton"+x).style.display = "block";
					document.getElementById("loadingEditProductButton"+x).style.display = "none";
					return;
				}
				else
				{
					var datastring="selectProductGroup="+selectProductGroup+"&productName="+productName+"&professionalFees="+professionalFees+"&governmentFees="+governmentFees+"&initialPayment="+initialPayment+"&role=productUpdate&valueIdProduct="+valueIdProduct;
					$.ajax({
						url: "backendFilesFolders/productMasterBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Product Updated Successfully !!!");
								location.reload();
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Product Added Already !!!");
								document.getElementById("editProductButton"+x).style.display = "block";
								document.getElementById("loadingEditProductButton"+x).style.display = "none";
								return;
							}
							else
							{
								alert("Database error "+result+" !!!");
								document.getElementById("editProductButton"+x).style.display = "block";
								document.getElementById("loadingEditProductButton"+x).style.display = "none";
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
										<h4 class="card-title">Product Details</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<button class="btn btn-primary mb-2" data-toggle="modal" data-target="#addNewProductModal"><i class="feather icon-plus"></i>&nbsp; Add new record</button>
											<div class="modal fade text-left" id="addNewProductModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
												<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h4 class="modal-title" id="myModalLabel17">Add Product</h4>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
															</button> 
														</div>
														<div class="modal-body">
															<div class="row">
																<div class="col-6">
																	<div class="form-group row">
																		<div class="col-md-4">
																			<span>Product Group</span>
																		</div>
																		<div class="col-md-8">
																			<select id="selectProductGroup" class="form-control">
																			<?php
																				$selectGroupName = mysqli_query($conn,"select * from product_group_master order by group_name asc");
																				while($rowProductGroupName = mysqli_fetch_array($selectGroupName))
																				{
																			?>
																				<option value="<?php echo $rowProductGroupName['group_id'];?>"><?php echo $rowProductGroupName['group_name'];?></option>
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
																			<span>Product Name</span>
																		</div>
																		<div class="col-md-8">
																			<input type="text" id="productName" class="form-control" name="productName" placeholder="Product Name">
																		</div>
																	</div>
																</div>
																<div class="col-6">
																	<div class="form-group row">
																		<div class="col-md-4">
																			<span>Professional Fees</span>
																		</div>
																		<div class="col-md-8">
																			<input type="number" id="professionalFees" class="form-control" name="professionalFees" placeholder="Professional Fees">
																		</div>
																	</div>
																</div>
																<div class="col-6">
																	<div class="form-group row">
																		<div class="col-md-4">
																			<span>Government Fees</span>
																		</div>
																		<div class="col-md-8">
																			<input type="number" id="governmentFees" class="form-control" name="governmentFees" placeholder="Government Fees">
																		</div>
																	</div>
																</div>
																<div class="col-6">
																	<div class="form-group row">
																		<div class="col-md-4">
																			<span>Initial Payment</span>
																		</div>
																		<div class="col-md-8">
																			<input type="number" id="initialPayment" class="form-control" name="initialPayment" placeholder="Initial Payment">
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="modal-footer">
															<button type="button" onclick="addNewProduct();" id="addNewProductButton" class="btn btn-primary mr-1 mb-1">Add Product</button>
															<button style="display:none;" id="loadingAddNewProductButton" class="btn btn-danger mb-1" type="button" disabled>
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
															<th>Group</th>
															<th>Name</th>
															<th>Professional Fees</th>
															<th>Government Fees</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$counter = 1;
														$product = mysqli_query($conn,"select * from product_master order by product_name");
														while($rowProduct = mysqli_fetch_array($product))
														{
													?>
														<tr class="dark-Text">
															<td><?php echo $rowProduct['product_id'];?></td>
															<td>
															<?php
																$selectGroupName = mysqli_query($conn,"select * from product_group_master where group_id='".$rowProduct['group_id']."'");
																$rowProductGroupName = mysqli_fetch_array($selectGroupName);
																echo $rowProductGroupName['group_name'];
															?>
															</td>
															<td><?php echo $rowProduct['product_name'];?></td>
															<td><?php echo number_format($rowProduct['professional_fees']+$rowProduct['tax_amount'],2);?></td>
															<td><?php echo $rowProduct['government_fees'];?></td>
															<td>
																<button class="btn btn-success mb-2" data-toggle="modal" data-target="#editProductModal<?php echo $counter;?>">Update</button>
																<div class="modal fade text-left" id="editProductModal<?php echo $counter;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
																	<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
																		<div class="modal-content">
																			<div class="modal-header">
																				<h4 class="modal-title" id="myModalLabel17">Edit Product</h4>
																				<input type="hidden" value="<?php echo $function->dataEncryption($rowProduct['product_id']);?>" id="valueIdProduct<?php echo $counter;?>">
																				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																					<span aria-hidden="true">&times;</span>
																				</button>
																			</div>
																			<div class="modal-body">
																				<div class="row">
																					<div class="col-6">
																						<div class="form-group row">
																							<div class="col-md-4">
																								<span>Product Group</span>
																							</div>
																							<div class="col-md-8">
																								<select id="selectProductGroup<?php echo $counter;?>" class="form-control">
																								<?php
																									$selectGroupName = mysqli_query($conn,"select * from product_group_master order by group_name asc");
																									while($rowProductGroupName = mysqli_fetch_array($selectGroupName))
																									{
																										if($rowProductGroupName['group_id']==$rowProduct['group_id'])
																										{
																								?>
																									<option value="<?php echo $rowProductGroupName['group_id'];?>" selected><?php echo $rowProductGroupName['group_name'];?></option>
																								<?php
																										}
																										else
																										{
																								?>
																									<option value="<?php echo $rowProductGroupName['group_id'];?>"><?php echo $rowProductGroupName['group_name'];?></option>
																								<?php
																										}
																									}
																								?>
																								</select>
																							</div>
																						</div>
																					</div> 
																					<div class="col-6">
																						<div class="form-group row">
																							<div class="col-md-4">
																								<span>Product Name</span>
																							</div>
																							<div class="col-md-8">
																								<input type="text" id="productName<?php echo $counter;?>" value="<?php echo $rowProduct['product_name'];?>" class="form-control" name="productName" placeholder="Product Name">
																							</div>
																						</div>
																					</div>
																					<div class="col-6">
																						<div class="form-group row">
																							<div class="col-md-4">
																								<span>Professional Fees</span>
																							</div>
																							<div class="col-md-8">
																								<input type="number" id="professionalFees<?php echo $counter;?>" value="<?php echo $rowProduct['professional_fees']+$rowProduct['tax_amount'];?>" class="form-control" name="professionalFees" placeholder="Professional Fees">
																							</div>
																						</div>
																					</div>
																					<div class="col-6">
																						<div class="form-group row">
																							<div class="col-md-4">
																								<span>Government Fees</span>
																							</div>
																							<div class="col-md-8">
																								<input type="number" id="governmentFees<?php echo $counter;?>" class="form-control" value="<?php echo $rowProduct['government_fees'];?>" name="governmentFees" placeholder="Government Fees">
																							</div>
																						</div>
																					</div>
																					<div class="col-6">
																						<div class="form-group row">
																							<div class="col-md-4">
																								<span>Initial Payment</span>
																							</div>
																							<div class="col-md-8">
																								<input type="number" id="initialPayment<?php echo $counter;?>" class="form-control" value="<?php echo $rowProduct['inital_payment'];?>" name="initialPayment" placeholder="Initial Payment">
																							</div>
																						</div>
																					</div>
																				</div>
																			</div>
																			<div class="modal-footer">
																				<button type="button" onclick="editProduct(<?php echo $counter;?>);" id="editProductButton<?php echo $counter;?>" class="btn btn-primary mr-1 mb-1">Edit Product</button>
																				<button style="display:none;" id="loadingEditProductButton<?php echo $counter;?>" class="btn btn-danger mb-1" type="button" disabled>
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
															<th>Group</th>
															<th>Name</th>
															<th>Professional Fees</th>
															<th>Government Fees</th>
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
		<script src="app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.buttons.min.js"></script>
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