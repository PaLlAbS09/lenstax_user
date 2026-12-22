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

		$mainPageName = "Manage Organization";
		$subPageName = "My Organization";

		$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$function->dataDecryption($_GET['value'])."'");
		$rowOrganization = mysqli_fetch_array($selectOrganization);
?>
	<!DOCTYPE html>
	<html class="loading" lang="en" data-textdirection="ltr">
		<head>
			<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
			<meta http-equiv="X-UA-Compatible" content="IE=edge">
			<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
			<title>Service Due Bill | Lenstax</title>
			<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
			<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
			<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
			<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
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
							<div class="row" id="basic-table">
								<div class="col-12">
									<div class="card">
										<div class="card-header">
											<h4 class="card-title">Make Payment</h4>
										</div>
										<div class="card-content">
											<div class="card-body">
												<p class="mt-1">Organization Name : <code><?php echo $rowOrganization['organization_name'];?></code></p>
												<p class="mt-1">
													<a href="manageOrganization?activeTab=information&value=<?php echo $_GET['value'];?>" target="_blank">
				                                        <div class="chip chip-warning mr-1">
				                                            <div class="chip-body">
				                                                <div class="avatar">
				                                                    <div class="avatar-content">
				                                                        MO
				                                                    </div>
				                                                </div>
				                                                <span class="chip-text">Manage Organization</span>
				                                            </div>
				                                        </div>
				                                    </a>
													<a href="organizationLedger?value=<?php echo $_GET['value'];?>" target="_blank">
				                                        <div class="chip chip-success mr-1">
				                                            <div class="chip-body">
				                                                <div class="avatar">
				                                                    <div class="avatar-content">
				                                                        VL
				                                                    </div>
				                                                </div>
				                                                <span class="chip-text">View Ledger</span>
				                                            </div>
				                                        </div>
				                                    </a> 
													<a href="makePayment?value=<?php echo $_GET['value'];?>" target="_blank">
				                                        <div class="chip chip-info mr-1">
				                                            <div class="chip-body">
				                                                <div class="avatar">
				                                                    <div class="avatar-content">
				                                                        MI
				                                                    </div>
				                                                </div>
				                                                <span class="chip-text">Make Invoice</span>
				                                            </div>
				                                        </div>
				                                    </a>
													<a href="makeDueBill?value=<?php echo $_GET['value'];?>" target="_blank">
				                                        <div class="chip chip-danger mr-1">
				                                            <div class="chip-body">
				                                                <div class="avatar">
				                                                    <div class="avatar-content">
				                                                        DB
				                                                    </div>
				                                                </div>
				                                                <span class="chip-text">Make Due Bill</span> 
				                                            </div>
				                                        </div>
				                                    </a>
				                                    <a href="#" data-toggle="modal" data-target="#exampleModalScrollable1">
				                                        <div class="chip chip-danger mr-1">
				                                            <div class="chip-body">
				                                                <div class="avatar">
				                                                    <div class="avatar-content">
				                                                        MI
				                                                    </div>
				                                                </div>
				                                                <span class="chip-text">Make Invoice Instruction</span> 
				                                            </div>
				                                        </div>
				                                    </a>
				                                    <div class="modal fade" id="exampleModalScrollable1" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
			                                            <div class="modal-dialog modal-dialog-scrollable" role="document">
			                                                <div class="modal-content">
			                                                    <div class="modal-header bg-danger">
			                                                        <h5 class="modal-title" id="exampleModalScrollableTitle">Make Invoice Instruction</h5>
			                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			                                                            <span aria-hidden="true">&times;</span>
			                                                        </button>
			                                                    </div>
			                                                    <div class="modal-body">
			                                                        <p> Biscuit powder jelly beans. Lollipop candy canes croissant icing chocolate cake. Cake fruitcake
			                                                            powder pudding pastry.</p>

			                                                        <p>Tootsie roll oat cake I love bear claw I love caramels caramels halvah chocolate bar. Cotton
			                                                            candy
			                                                            gummi bears pudding pie apple pie cookie. Cheesecake jujubes lemon drops danish dessert I love
			                                                            caramels powder.</p>

			                                                        <p> Chocolate cake icing tiramisu liquorice toffee donut sweet roll cake. Cupcake dessert icing
			                                                            dragée
			                                                            dessert. Liquorice jujubes cake tart pie donut. Cotton candy candy canes lollipop liquorice
			                                                            chocolate marzipan muffin pie liquorice.
			                                                        </p>
			                                                        <p> Powder cookie jelly beans sugar plum ice cream. Candy canes I love powder sugar plum tiramisu.
			                                                            Liquorice pudding chocolate cake cupcake topping biscuit. Lemon drops apple pie sesame snaps
			                                                            tootsie
			                                                            roll carrot cake soufflé halvah.
			                                                            Biscuit powder jelly beans. Lollipop candy canes croissant icing chocolate cake. Cake fruitcake
			                                                            powder pudding pastry.</p>

			                                                        <p>Tootsie roll oat cake I love bear claw I love caramels caramels halvah chocolate bar. Cotton
			                                                            candy
			                                                            gummi bears pudding pie apple pie cookie. Cheesecake jujubes lemon drops danish dessert I love
			                                                            caramels powder.</p>

			                                                        <p> Chocolate cake icing tiramisu liquorice toffee donut sweet roll cake. Cupcake dessert icing
			                                                            dragée
			                                                            dessert. Liquorice jujubes cake tart pie donut. Cotton candy candy canes lollipop liquorice
			                                                            chocolate marzipan muffin pie liquorice.</p>

			                                                        <p> Powder cookie jelly beans sugar plum ice cream. Candy canes I love powder sugar plum tiramisu.
			                                                            Liquorice pudding chocolate cake cupcake topping biscuit. Lemon drops apple pie sesame snaps
			                                                            tootsie
			                                                            roll carrot cake soufflé halvah.
			                                                            Biscuit powder jelly beans. Lollipop candy canes croissant icing chocolate cake. Cake fruitcake
			                                                            powder pudding pastry.</p>

			                                                        <p> Tootsie roll oat cake I love bear claw I love caramels caramels halvah chocolate bar. Cotton
			                                                            candy
			                                                            gummi bears pudding pie apple pie cookie. Cheesecake jujubes lemon drops danish dessert I love
			                                                            caramels powder.</p>

			                                                        <p> Chocolate cake icing tiramisu liquorice toffee donut sweet roll cake. Cupcake dessert icing
			                                                            dragée
			                                                            dessert. Liquorice jujubes cake tart pie donut. Cotton candy candy canes lollipop liquorice
			                                                            chocolate marzipan muffin pie liquorice.</p>

			                                                        <p> Powder cookie jelly beans sugar plum ice cream. Candy canes I love powder sugar plum tiramisu.
			                                                            Liquorice pudding chocolate cake cupcake topping biscuit. Lemon drops apple pie sesame snaps
			                                                            tootsie
			                                                            roll carrot cake soufflé halvah.
			                                                            Biscuit powder jelly beans. Lollipop candy canes croissant icing chocolate cake. Cake fruitcake
			                                                            powder pudding pastry.</p>

			                                                        <p> Tootsie roll oat cake I love bear claw I love caramels caramels halvah chocolate bar. Cotton
			                                                            candy
			                                                            gummi bears pudding pie apple pie cookie. Cheesecake jujubes lemon drops danish dessert I love
			                                                            caramels powder.</p>

			                                                        <p> Chocolate cake icing tiramisu liquorice toffee donut sweet roll cake. Cupcake dessert icing
			                                                            dragée
			                                                            dessert. Liquorice jujubes cake tart pie donut. Cotton candy candy canes lollipop liquorice
			                                                            chocolate marzipan muffin pie liquorice.</p>

			                                                        <p>Powder cookie jelly beans sugar plum ice cream. Candy canes I love powder sugar plum tiramisu.
			                                                            Liquorice pudding chocolate cake cupcake topping biscuit. Lemon drops apple pie sesame snaps
			                                                            tootsie
			                                                            roll carrot cake soufflé halvah.</p>
			                                                    </div>
			                                                    <div class="modal-footer">
			                                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Accept</button>
			                                                    </div>
			                                                </div>
			                                            </div>
			                                        </div>
													<a href="#" data-toggle="modal" data-target="#exampleModalScrollable2">
				                                        <div class="chip chip-warning mr-1">
				                                            <div class="chip-body">
				                                                <div class="avatar">
				                                                    <div class="avatar-content">
				                                                        CP
				                                                    </div>
				                                                </div>
				                                                <span class="chip-text">Cash Payment Instruction</span>
				                                            </div>
				                                        </div>
				                                    </a>
				                                    <div class="modal fade" id="exampleModalScrollable2" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
			                                            <div class="modal-dialog modal-dialog-scrollable" role="document">
			                                                <div class="modal-content">
			                                                    <div class="modal-header bg-warning">
			                                                        <h5 class="modal-title" id="exampleModalScrollableTitle">Cash Payment Instruction</h5>
			                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			                                                            <span aria-hidden="true">&times;</span>
			                                                        </button>
			                                                    </div>
			                                                    <div class="modal-body">
			                                                        <p> Biscuit powder jelly beans. Lollipop candy canes croissant icing chocolate cake. Cake fruitcake
			                                                            powder pudding pastry.</p>

			                                                        <p>Tootsie roll oat cake I love bear claw I love caramels caramels halvah chocolate bar. Cotton
			                                                            candy
			                                                            gummi bears pudding pie apple pie cookie. Cheesecake jujubes lemon drops danish dessert I love
			                                                            caramels powder.</p>

			                                                        <p> Chocolate cake icing tiramisu liquorice toffee donut sweet roll cake. Cupcake dessert icing
			                                                            dragée
			                                                            dessert. Liquorice jujubes cake tart pie donut. Cotton candy candy canes lollipop liquorice
			                                                            chocolate marzipan muffin pie liquorice.
			                                                        </p>
			                                                        <p> Powder cookie jelly beans sugar plum ice cream. Candy canes I love powder sugar plum tiramisu.
			                                                            Liquorice pudding chocolate cake cupcake topping biscuit. Lemon drops apple pie sesame snaps
			                                                            tootsie
			                                                            roll carrot cake soufflé halvah.
			                                                            Biscuit powder jelly beans. Lollipop candy canes croissant icing chocolate cake. Cake fruitcake
			                                                            powder pudding pastry.</p>

			                                                        <p>Tootsie roll oat cake I love bear claw I love caramels caramels halvah chocolate bar. Cotton
			                                                            candy
			                                                            gummi bears pudding pie apple pie cookie. Cheesecake jujubes lemon drops danish dessert I love
			                                                            caramels powder.</p>

			                                                        <p> Chocolate cake icing tiramisu liquorice toffee donut sweet roll cake. Cupcake dessert icing
			                                                            dragée
			                                                            dessert. Liquorice jujubes cake tart pie donut. Cotton candy candy canes lollipop liquorice
			                                                            chocolate marzipan muffin pie liquorice.</p>

			                                                        <p> Powder cookie jelly beans sugar plum ice cream. Candy canes I love powder sugar plum tiramisu.
			                                                            Liquorice pudding chocolate cake cupcake topping biscuit. Lemon drops apple pie sesame snaps
			                                                            tootsie
			                                                            roll carrot cake soufflé halvah.
			                                                            Biscuit powder jelly beans. Lollipop candy canes croissant icing chocolate cake. Cake fruitcake
			                                                            powder pudding pastry.</p>

			                                                        <p> Tootsie roll oat cake I love bear claw I love caramels caramels halvah chocolate bar. Cotton
			                                                            candy
			                                                            gummi bears pudding pie apple pie cookie. Cheesecake jujubes lemon drops danish dessert I love
			                                                            caramels powder.</p>

			                                                        <p> Chocolate cake icing tiramisu liquorice toffee donut sweet roll cake. Cupcake dessert icing
			                                                            dragée
			                                                            dessert. Liquorice jujubes cake tart pie donut. Cotton candy candy canes lollipop liquorice
			                                                            chocolate marzipan muffin pie liquorice.</p>

			                                                        <p> Powder cookie jelly beans sugar plum ice cream. Candy canes I love powder sugar plum tiramisu.
			                                                            Liquorice pudding chocolate cake cupcake topping biscuit. Lemon drops apple pie sesame snaps
			                                                            tootsie
			                                                            roll carrot cake soufflé halvah.
			                                                            Biscuit powder jelly beans. Lollipop candy canes croissant icing chocolate cake. Cake fruitcake
			                                                            powder pudding pastry.</p>

			                                                        <p> Tootsie roll oat cake I love bear claw I love caramels caramels halvah chocolate bar. Cotton
			                                                            candy
			                                                            gummi bears pudding pie apple pie cookie. Cheesecake jujubes lemon drops danish dessert I love
			                                                            caramels powder.</p>

			                                                        <p> Chocolate cake icing tiramisu liquorice toffee donut sweet roll cake. Cupcake dessert icing
			                                                            dragée
			                                                            dessert. Liquorice jujubes cake tart pie donut. Cotton candy candy canes lollipop liquorice
			                                                            chocolate marzipan muffin pie liquorice.</p>

			                                                        <p>Powder cookie jelly beans sugar plum ice cream. Candy canes I love powder sugar plum tiramisu.
			                                                            Liquorice pudding chocolate cake cupcake topping biscuit. Lemon drops apple pie sesame snaps
			                                                            tootsie
			                                                            roll carrot cake soufflé halvah.</p>
			                                                    </div>
			                                                    <div class="modal-footer">
			                                                        <button type="button" class="btn btn-warning" data-dismiss="modal">Accept</button>
			                                                    </div>
			                                                </div>
			                                            </div>
			                                        </div>
				                                </p>
		                                    </div>
											<div class="table-responsive">
												<table class="table table-bordered"> 
													<thead>
														<tr>
															<th>#</th>
															<th>
																<input type="checkbox" id="selectAll" title="Select All"> Select All
																<br>Service Name
															</th>
															<th>Professional Fees</th>
															<th>Government Fees</th>
															<th>Others Fees</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$counter = 1;
														$selectPayment = mysqli_query($conn,"select * from payment_details where organization_id='".$function->dataDecryption($_GET['value'])."' order by id desc");
														while($rowPayment = mysqli_fetch_array($selectPayment))
														{
															$customerId = $rowPayment['customer_id'];
															if($rowPayment['total_professional_fees']!=$rowPayment['paid_professional_fees'] || $rowPayment['govt_fees']!=$rowPayment['paid_govt_fees'] || $rowPayment['other_fees']!=$rowPayment['paid_other_fees'])
															{
																$details = "";
																if($rowPayment['transaction_type']=="Service")
																{
																	$selectServiceLog = mysqli_query($conn,"select * from service_subscribe_log where log_id='".$rowPayment['transaction_id']."'");
																	$rowServiceLog = mysqli_fetch_array($selectServiceLog);
																	$selectServiceName = mysqli_query($conn,"select * from service_master where id='".$rowServiceLog['service_id']."'");
																	$rowServiceName = mysqli_fetch_array($selectServiceName);
																	$details = "Service Name : ".$rowServiceName['service_name']."<br>Period : ".$rowServiceLog['for_period'];
																}
																else
																{
																	$selectOrderMaster = mysqli_query($conn,"select * from order_product_details where id='".$rowPayment['transaction_id']."'");
																	$rowOrderMaster = mysqli_fetch_array($selectOrderMaster);
																	$selectProductName = mysqli_query($conn,"select * from product_master where product_id='".$rowOrderMaster['product_id']."'");
																	$rowProductName = mysqli_fetch_array($selectProductName);
																	$details = "Product Name : ".$rowProductName['product_name']."<br>Particuler : ".$rowOrderMaster['perticuler_details'];
																} 
													?> 
														<tr class="dark-Text"><input type="hidden" value="<?php echo $rowPayment['id'];?>" id="rowId<?php echo $counter;?>">
															<td scope="row">
																<?php
																	if($rowPayment['transaction_type']=="Service")
																	{
																?>
																		<a href="editService?value=<?php echo $function->dataEncryption($rowPayment['transaction_id']); ?>" target="_blank"><?php echo $rowPayment['transaction_type'];?> ID : <?php echo $rowPayment['transaction_id'];?></a>
																<?php
																	}
																	else
																	{
																?>
																		<a href="editOrder?value=<?php echo $function->dataEncryption($rowPayment['transaction_id']); ?>" target="_blank"><?php echo $rowPayment['transaction_type'];?> ID : <?php echo $rowPayment['transaction_id'];?></a>
																<?php
																	}
																?>
																
															</td>
															<td>
																<input type="checkbox" name="customCheck" id="rowIdChecked<?php echo $counter;?>" value="<?php echo $rowPayment['id'];?>">
																<?php echo $details;?>
															</td>
															<td>
															<?php
																if($rowPayment['total_professional_fees']!=$rowPayment['paid_professional_fees'])
																{
																	echo round($rowPayment['total_professional_fees']-$rowPayment['paid_professional_fees'],2);
																}
																else
																{
																	echo "0";
																}
															?>
															</td>
															<td>
															<?php
																if($rowPayment['govt_fees']!=$rowPayment['paid_govt_fees'])
																{
																	echo round($rowPayment['govt_fees']-$rowPayment['paid_govt_fees'],2);
																}
																else
																{
																	echo "0";
																}
															?>
															</td>
															<td>
															<?php
																if($rowPayment['other_fees']!=$rowPayment['paid_other_fees'])
																{
																	echo round($rowPayment['other_fees']-$rowPayment['paid_other_fees'],2);
																}
																else
																{
																	echo "0";
																}
															?>
															</td>
														</tr>
													<?php
																$counter++;
															} 
														}
													?>
													</tbody>
												</table>
												<input type="hidden" value="<?php echo $counter;?>" id="valueCounter">
												<input type="hidden" value="<?php echo $function->dataDecryption($_GET['value']);?>" id="organization">
												<input type="hidden" value="<?php echo $customerId;?>" id="customer">
											</div>
											<div class="col-md-4">
												<select id="selectBillType" class="form-control">
													<option value="1">With GST</option>
													<option value="2">Without Tax</option> 
												</select>
											</div>
											<div class="col-md-4 offset-md-4">
												<button type="button" class="btn bg-gradient-primary mr-1 mb-1 waves-effect waves-light" id="renewServiceButton" onclick="makePayment();">Make Due Bill</button>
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
			<script src="app-assets/js/core/app-menu.js"></script>
			<script src="app-assets/js/core/app.js"></script>
			<script src="app-assets/js/scripts/components.js"></script>
		</body>
		<script type="text/javascript">
			function makePayment()
			{
				selectBillType = document.getElementById("selectBillType").value; 
				valueCounter = document.getElementById("valueCounter").value;
				organization = document.getElementById("organization").value;
				customer = document.getElementById("customer").value;
				
				var i = 1;
				var j = 1;
				var rowVal = "";
				while(i<valueCounter)
				{
					if(document.getElementById("rowIdChecked"+i).checked==true)
					{
						rowId = document.getElementById("rowIdChecked"+i).value;
										
						if(j==1)
						{
							rowVal = rowId;
						}
						else
						{
							rowVal = rowVal+"~"+rowId; 
						}
						j++;
					}
					i++;
				} 
				
				if(rowVal!="")
				{
					location.href="serviceDueBill?organization="+organization+"&customer="+customer+"&selectBillType="+selectBillType+"&rowVal="+rowVal;
				}
				else
				{
					alert("Select Service Befor Submit."); 
					return;
				}
			}
		</script>
		<script>
			$(document).ready(function() {
				$('#selectAll').on('click', function() {
					$('input[name="customCheck"]').prop('checked', this.checked);
				});

				$('input[name="customCheck"]').on('click', function() {
					if ($('input[name="customCheck"]:checked').length == $('input[name="customCheck"]').length) {
						$('#selectAll').prop('checked', true);
					} else {
						$('#selectAll').prop('checked', false);
					}
				});
			});
		</script>
	</html> 
<?php
	}	
?>