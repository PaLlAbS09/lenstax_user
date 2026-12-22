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
		<title>Make Invoice | Lenstax</title>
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
										<h4 class="card-title">Make Invoice</h4>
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
			                                        <div class="chip chip-danger mr-1">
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
			                                        <div class="chip chip-info mr-1">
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
														<th rowspan="2">Service Details</th>
														<th colspan="2">Professional Fees</th>
														<th colspan="2">Government Fees</th>
														<th colspan="2">Others Fees</th>
													</tr>
													<tr>
														<th>Fees</th>
														<th>Paid Amount</th>
														<th>Fees</th>
														<th>Paid Amount</th>
														<th>Fees</th>
														<th>Paid Amount</th>
													</tr>
												</thead>
												<tbody>
												<?php
													$counter = 1;
													$selectPayment = mysqli_query($conn,"select * from payment_details where organization_id='".$function->dataDecryption($_GET['value'])."' order by id desc");
													while($rowPayment = mysqli_fetch_array($selectPayment))
													{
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
																$details = "Product Name : ".$rowProductName['product_name'];
															}
												?>
													<tr><input type="hidden" value="<?php echo $rowPayment['id'];?>" id="rowId<?php echo $counter;?>">
														<th scope="row">
														<?php 
															if($rowPayment['transaction_type']=="Order")
															{
														?>
															<a href="editOrder?value=<?php echo $function->dataEncryption($rowPayment['transaction_id']); ?>" target="_blank">
														<?php
															}
															else
															{
														?>
															<a href="editService?value=<?php echo $function->dataEncryption($rowPayment['transaction_id']); ?>" target="_blank">
														<?php
															}
														?>
																<?php echo $rowPayment['transaction_type'];?> ID : <?php echo $rowPayment['transaction_id'];?>
															</a><br>
															<?php echo $details;?>
														</th>
														<?php
															$professionalFees = 0;
															$professionalFees = $rowPayment['total_professional_fees']-$rowPayment['paid_professional_fees'];
															if($professionalFees>0)
															{
														?>
														<td><label><?php echo $professionalFees;?></label></td>
														<td><input type="number" value="0" class="form-control" id="professionalFees<?php echo $counter;?>" placeholder="Enter The Amount" onchange="calcTotalPaid(<?php echo $counter;?>);"></td>
														<?php
															}
															else if($rowPayment['total_professional_fees']==0)
															{
														?>
														<td><label><?php echo $rowPayment['total_professional_fees'];?></label></td>
														<td><input type="number" value="0" class="form-control" id="professionalFees<?php echo $counter;?>" placeholder="Enter The Amount" disabled></td>
														<?php
															}
															else
															{
														?>
														<td><label><?php echo "Paid";?></label></td>
														<td><input type="hidden" value="0" class="form-control" id="professionalFees<?php echo $counter;?>" placeholder="Enter The Amount"></td>
														<?php
															}
															$govtFees = 0;
															$govtFees = $rowPayment['govt_fees']-$rowPayment['paid_govt_fees'];
															if($govtFees>0)
															{
														?>
														<td><label><?php echo $govtFees;?></label></td>
														<td><input type="number" value="0" class="form-control" id="govtFees<?php echo $counter;?>" placeholder="Enter The Amount" onchange="calcTotalPaid(<?php echo $counter;?>);"></td>
														<?php
															}
															else if($rowPayment['govt_fees']==0)
															{
														?>
														<td><label><?php echo $rowPayment['govt_fees'];?></label></td>
														<td><input type="number" value="0" class="form-control" id="govtFees<?php echo $counter;?>" placeholder="Enter The Amount" disabled></td>
														<?php
															}
															else
															{
														?>
														<td><label><?php echo "Paid";?></label></td>
														<td><input type="hidden" value="0" class="form-control" id="govtFees<?php echo $counter;?>" placeholder="Enter The Amount"></td>
														<?php
															}
															$otherFees = 0;
															$otherFees = $rowPayment['other_fees']-$rowPayment['paid_other_fees'];
															if($otherFees>0)
															{
														?>
														<td><label><?php echo $otherFees;?></label></td>
														<td><input type="number" value="0" class="form-control" id="otherFees<?php echo $counter;?>" placeholder="Enter The Amount" onchange="calcTotalPaid(<?php echo $counter;?>);"></td>
														<?php
															}
															else if($rowPayment['other_fees']==0)
															{
														?>
														<td><label><?php echo $rowPayment['other_fees'];?></label></td>
														<td><input type="hidden" value="0" class="form-control" id="otherFees<?php echo $counter;?>" placeholder="Enter The Amount" disabled></td>
														<?php
															}
															else
															{
														?>
														<td><label><?php echo "Paid";?></label></td>
														<td><input type="hidden" value="0" class="form-control" id="otherFees<?php echo $counter;?>" placeholder="Enter The Amount"></td>
														<?php
															}
														?>
													</tr>
												<?php
															$counter++;
														} 
													}
												?>
												</tbody>
											</table>
											<input type="hidden" value="<?php echo $counter;?>" id="valueCounter">
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Fees Details</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-6">
																	<span>Total Professional Fees</span>
																</div>
																<div class="col-md-6">
																	<input type="number" id="totalProfessionalFees" class="form-control" name="totalProfessionalFees" placeholder="Total Professional Fees" disabled>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-6">
																	<span>Total Government Fees</span>
																</div>
																<div class="col-md-6">
																	<input type="number" id="totalGovernmentFees" class="form-control" name="totalGovernmentFees" placeholder="Total Government Fees" disabled>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-6">
																	<span>Total Others Fees</span>
																</div>
																<div class="col-md-6">
																	<input type="number" id="totalOthersFees" class="form-control" name="totalOthersFees" placeholder="Total Others Fees" disabled> 
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-6">
																	<span>Total Fees</span>
																</div>
																<div class="col-md-6">
																	<input type="number" id="totalAmount" class="form-control" name="totalAmount" placeholder="Total Fees" disabled>
																</div>
															</div>
														</div>
														<!-- <div class="col-6">
															<div class="form-group row">
																<div class="col-md-6">
																	<span>Total Fees</span>
																</div>
																<div class="col-md-6">
																	<textarea type="number" id="test" class="form-control" name="test" placeholder="Total Fees"></textarea>
																</div>
															</div>
														</div> -->
														<div class="col-md-8 offset-md-4" id="submitButton">
															<button type="button" class="btn bg-gradient-primary mr-1 mb-1 waves-effect waves-light" id="renewServiceButton" onclick="makePayment(<?php echo "'".$_GET['value']."'"?>);">Make Invoice</button>
															<button style="display:none;" id="loadingRenewServiceButton" class="btn btn-danger mb-1" type="button" disabled>
																<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																Loading...
															</button>
														</div>
													</div>
												</div>
											</form>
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
		function calcTotalPaid(x)
		{
			valueCounter = document.getElementById("valueCounter").value;
			totalProfessionalFees = 0;
			totalGovernmentFees = 0;
			totalOthersFees = 0;
			totalAmount = 0;
			
			var i = 1;
			while(i<valueCounter)
			{
				totalRowAmount = 0;
				professionalFees = document.getElementById("professionalFees"+i).value;
				govtFees = document.getElementById("govtFees"+i).value;
				otherFees = document.getElementById("otherFees"+i).value;
				
				if(professionalFees=="")
				{
					professionalFees = 0;
				}
				if(govtFees=="")
				{
					govtFees = 0;
				}
				if(otherFees=="")
				{
					otherFees = 0;
				}
				
				totalRowAmount = parseFloat(professionalFees)+parseFloat(govtFees)+parseFloat(otherFees);
				totalProfessionalFees = parseFloat(totalProfessionalFees)+parseFloat(professionalFees);
				totalGovernmentFees = parseFloat(totalGovernmentFees)+parseFloat(govtFees);
				totalOthersFees = parseFloat(totalOthersFees)+parseFloat(otherFees);
				
				i++;
			}
			
			document.getElementById("totalProfessionalFees").value=totalProfessionalFees.toFixed(2);
			document.getElementById("totalGovernmentFees").value=totalGovernmentFees.toFixed(2);
			document.getElementById("totalOthersFees").value=totalOthersFees.toFixed(2);
			totalAmount = parseFloat(totalProfessionalFees)+parseFloat(totalGovernmentFees)+parseFloat(totalOthersFees);
			document.getElementById("totalAmount").value=totalAmount.toFixed(2);
		}
		function makePayment(x)
		{
			valueCounter = document.getElementById("valueCounter").value;
			totalProfessionalFees = document.getElementById("totalProfessionalFees").value;
			totalGovernmentFees = document.getElementById("totalGovernmentFees").value;
			totalOthersFees = document.getElementById("totalOthersFees").value;
			totalAmount = document.getElementById("totalAmount").value;
			
			document.getElementById("renewServiceButton").style.display = "none";
			document.getElementById("loadingRenewServiceButton").style.display = "block";
			
			var i = 1;
			var j = 1;
			var rowVal = "";
			while(i<valueCounter)
			{
				rowId = document.getElementById("rowId"+i).value; 
				professionalFees = document.getElementById("professionalFees"+i).value;
				govtFees = document.getElementById("govtFees"+i).value;
				otherFees = document.getElementById("otherFees"+i).value;
				
				if(i==1)
				{
					rowVal = rowId+"~"+professionalFees+"~"+govtFees+"~"+otherFees; 
				}
				else
				{
					rowVal = rowVal+"|"+rowId+"~"+professionalFees+"~"+govtFees+"~"+otherFees; 
				}
				i++;
			} 
			if(rowVal=="")
			{
				alert("Pleaes Select Service/Order Before Submit.");
				document.getElementById("renewServiceButton").style.display = "block";
				document.getElementById("loadingRenewServiceButton").style.display = "none";
				return;
			}
			else
			{
				$.ajax({
					type: "POST",
					url: "backendFilesFolders/makePaymentBackend",
					data:'rowVal='+rowVal+'&valueCounter='+valueCounter+'&org_id='+x+'&totalProfessionalFees='+totalProfessionalFees+'&totalGovernmentFees='+totalGovernmentFees+'&totalOthersFees='+totalOthersFees+'&totalAmount='+totalAmount,
					success: function (result)
					{
						// document.getElementById("test").innerHTML = result; 
						str1=result;
						str1=str1.trim();
						
						if(!(str1.localeCompare("1")))
						{
							alert("Invoice Created Successfully !!!");
							location.reload();
						}
						else if(!(str1.localeCompare("2")))
						{
							alert("Credit Limit Has Been Crossed !!!");
							return;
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
	</script>
</html>
<?php
	}
?> 