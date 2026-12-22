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
    			
			$mainPageName = "Request Money";
			$subPageName = "Edit Request Money";

			$transactionId = $function->dataDecryption($_GET['id']);
			$selectQuery = mysqli_query($conn,"select * from agent_wallet_add_money where transaction_id='".$transactionId."'");
			$row = mysqli_fetch_array($selectQuery);
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Edit Agent | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/select/select2.min.css">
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
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="2-columns"> 
		<?php include 'base/header.php'; ?>
		<?php include 'base/menubar.php'; ?>
		<div class="app-content content">
			<div class="content-overlay"></div>
			<div class="header-navbar-shadow"></div>
			<div class="content-wrapper">
				<?php include 'base/breadcrumb.php'; ?>
				<div class="content-body">
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Edit Request Money</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="backendFilesFolders/editRequestMoneyBackend" method="POST" enctype="multipart/form-data">
												<input type="hidden" id="transactionId" name="transactionId" value="<?php echo $_GET['id'];?>">
												<div class="form-body">
														<div class="row">
															<div class="col-12">
																<div class="form-group row">
																	<div class="col-md-2">
																		<span><b>Amount</b></span>
																	</div>
																	<div class="col-md-10">
																		<div class="position-relative has-icon-left">
																			<input type="number" id="amount" name="amount" placeholder="Enter Amount" class="form-control" value="<?php echo $row['transaction_amount']; ?>" required>
																			<div class="form-control-position">
																				<i class="feather icon-user"></i>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">														
														<div class="col-12">
															<div class="form-group row">
																<div class="col-md-2">
																	<span><b>Tranaction Details</b></span> 
																</div>
																<div class="col-md-10">
																	<div class="position-relative has-icon-left">
																		<input type="text" id="transactionDetails" name="transactionDetails" placeholder="Tranaction Details" class="form-control" value="<?php echo $row['transaction_details']; ?>" required>
																		<div class="form-control-position">
																			<i class="feather icon-map"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div> 
													<div class="row">
														<div class="col-12" id="uploadBill">
															<div class="form-group row">
																<div class="col-md-2">
																	<span><b>Upload Bill</b></span>
																</div>
																<div class="col-md-10">
																	<div class="position-relative has-icon-left">
																		<input type='file' onchange="readURL(this);" id="billFile" class="form-control" name="billFile">
																		<div class="form-control-position">
																			<i class="feather icon-at-help-circle"></i>
																		</div>
																		<script>
																			function readURL(input)
																			{
																				if (input.files && input.files[0])
																				{
																					var reader = new FileReader();
																					reader.onload = function (e)
																					{
																						$('#blah')
																							.attr('src', e.target.result)
																							.width(150)
																							.height(200);
																					};
																					reader.readAsDataURL(input.files[0]);
																				}
																			}
																		</script>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-12" id="uploadBillImage">
															<div class="form-group row">
																<div class="col-md-2">
																	<span><b>Image</b></span>
																</div>
																<div class="col-md-10">
																	<div class="position-relative has-icon-left">
																	<?php
																		if($row['bill_image']=="NA")
																		{
																	?>
																		<img id="blah" src="app-assets/images/portrait/small/default.jpg" style="height:200px;width:200px;" alt="your image" />
																	<?php
																		}
																		else
																		{
																	?>
																		<img id="blah" src="https://agent.lenstax.com/userPanel/AgentCashTransaction/<?php echo $row['bill_image'];?>" style="height:200px;width:200px;" alt="your image" />
																	<?php
																		}
																	?>
																		
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-12">
															<div class="form-group row">
																<div class="col-md-2">
																	<span><b>Remarks</b></span>
																</div>
																<div class="col-md-10">
																	<div class="position-relative has-icon-left">
																		<textarea id="remarks" name="remarks" placeholder="Remarks" class="form-control" ><?php echo $row['transaction_remarks']; ?></textarea>
																		<div class="form-control-position">
																			<i class="feather icon-user"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-8 offset-md-4">
															<button type="submit" id="submitButton" class="btn btn-primary mr-1 mb-1">Submit</button>
															<button style="display:none;" id="loadingButton" class="btn btn-danger mb-1" type="button" disabled>
																<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																Loading...
															</button>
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
			<p class="clearfix blue-grey lighten-2 mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019<a class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent,</a>All rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafte & Made with<i class="feather icon-heart pink"></i></span> <button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button></p>
		</footer> 
		<script src="app-assets/vendors/js/vendors.min.js"></script>
		<script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
		<script src="app-assets/js/scripts/forms/select/form-select2.js"></script>
	</body>
</html>
<?php
		
	}
?> 