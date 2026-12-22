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
    	if(in_array(44, $user_roles))
		{
			$mainPageName = "Quotation Management";
			$subPageName = "Add Quotation";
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
		<link rel="shortcut icon" type="image/x-icon" href="../../../app-assets/images/ico/favicon.ico">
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
		<script src="https://cdn.ckeditor.com/4.6.2/full/ckeditor.js"></script> 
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
										<h4 class="card-title">Add New Order Quotation</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" action="backendFilesFolders/addQuotationBackend" method="POST" enctype="multipart/form-data">
												<div class="form-body">
													<div class="row">
	                                                    <div class="col-7">
	                                                        <div class="form-group row">
	                                                            <div class="col-md-4">
	                                                                <span>Mail To Name</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <input type="text" name="mailToName" class="form-control" placeholder="Mail To Name">
	                                                            </div>
	                                                        </div>
	                                                    </div> 
	                                                    <div class="col-7">
	                                                        <div class="form-group row">
	                                                            <div class="col-md-4">
	                                                                <span>Mail To</span>
	                                                            </div>
	                                                            <div class="col-md-8">
	                                                                <input type="email" name="mailTo" class="form-control" placeholder="Mail To">
	                                                            </div>
	                                                        </div>
	                                                    </div> 
														<div class="col-12 col-sm-12">
															<div class="form-group">
																<div class="controls">
																	<textarea id="descriptionHistory" name="descriptionHistory" class="form-control" placeholder="Add History"></textarea>
																</div>
															</div>
														</div> 
														<script type="text/javascript">
															CKEDITOR.replace( 'descriptionHistory', {
																height: 300,
																filebrowserUploadUrl: "historyImageUpload.php",
															});
															
																CKEDITOR.add
																CKEDITOR.config.contentsCss = 'https://lenstax.com/css/ck.css' ; 
															function submitHistory()
															{
																descriptionHistory = document.getElementById('descriptionHistory').value;
																
																if(descriptionHistory=="")
																{
																	alert("History Submission can't left blank.");
																	return;
																}
																else
																{
																	document.getElementById('submitFormHistory').submit();
																}
															}
														</script>
														<div class="col-6 col-sm-12">
															<div class="form-group">
																<div class="controls">
																	<label>Subject</label>
																	<textarea name="mailSubject" class="form-control"></textarea>
																</div>
															</div>
														</div>
														<div class="col-6 col-sm-6">
															<div class="form-group">
																<div class="controls">
																	<label>Add Attachment</label>
																	<input type="file" name="uploadFile" class="form-control">
																</div>
															</div>
														</div>
														<div class="col-6 col-sm-6">
															<div class="form-group">
																<div class="controls">
																	<label>Mail From</label>
																	<input type="email" name="mailFrom" class="form-control">
																</div>
															</div>
														</div>
														<div class="col-6 col-sm-6">
															<div class="form-group">
																<div class="controls">
																	<label>Mail From Name</label>
																	<input type="text" name="mailFromName" class="form-control">
																</div>
															</div>
														</div>
														<div class="col-6 col-sm-6">
															<div class="form-group">
																<div class="controls">
																	<label>Your Password</label>
																	<input type="text" name="mailPassword" class="form-control">
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-8 offset-md-4">
															<button type="submit" class="btn btn-primary mr-1 mb-1">Submit</button>
															<button type="reset" class="btn btn-outline-warning mr-1 mb-1">Reset</button>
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
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		}
	}
?>