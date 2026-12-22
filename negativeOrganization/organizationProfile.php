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
		$mainPageName = "Organization Profile";
		$subPageName = "My Organization";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Organization Profile | Lenstax</title>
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
		<script></script> 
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
                <!-- Knowledge base Jumbotron -->
	                <section id="knowledge-base-search">
	                    <div class="row">
	                        <div class="col-12">
	                            <div class="card knowledge-base-bg white">
	                                <div class="card-content">
	                                    <div class="card-body p-sm-4 p-2">
	                                        <h1 class="white">Dedicated Source Used on Website</h1>
	                                        <p class="card-text mb-2">
	                                            Bonbon sesame snaps lemon drops marshmallow ice cream carrot cake croissant wafer.
	                                        </p>
	                                        <form>
	                                            <fieldset class="form-group position-relative has-icon-left mb-0">
	                                                <input type="text" class="form-control form-control-lg" id="searchbar" placeholder="Search Topic or Keyword">
	                                                <div class="form-control-position">
	                                                    <i class="feather icon-search px-1"></i>
	                                                </div>
	                                            </fieldset>
	                                        </form>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                </section>
	                <!-- Knowledge base Jumbotron ends -->
	                <!-- Knowledge base -->
	                <section id="knowledge-base-content">
	                    <div class="row search-content-info">
	                        <div class="col-md-4 col-sm-6 col-12 search-content">
	                            <div class="card">
	                                <div class="card-body text-center">
	                                    <a href="page-kb-category.html">
	                                        <img src="../../../app-assets/images/pages/graphic-1.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
	                                        <h4>SALES AUTOMATION</h4>
	                                        <small class="text-dark">Muffin lemon drops chocolate carrot cake chocolate bar sweet roll.</small>
	                                    </a>
	                                </div>
	                            </div>
	                        </div>
	                        <div class="col-md-4 col-sm-6 col-12 search-content">
	                            <div class="card">
	                                <div class="card-body text-center">
	                                    <a href="page-kb-category.html">
	                                        <img src="../../../app-assets/images/pages/graphic-2.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
	                                        <h4>MARKETING AUTOMATION</h4>
	                                        <small class="text-dark">Gingerbread sesame snaps wafer soufflé. Macaroon brownie ice cream</small>
	                                    </a>
	                                </div>
	                            </div>
	                        </div>
	                        <div class="col-md-4 col-sm-6 col-12 search-content">
	                            <div class="card">
	                                <div class="card-body text-center">
	                                    <a href="page-kb-category.html">
	                                        <img src="../../../app-assets/images/pages/graphic-3.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
	                                        <h4>MARKETING BI</h4>
	                                        <small class="text-dark">cotton candy caramels danish chocolate cake pie candy. Lemon drops tart.</small>
	                                    </a>
	                                </div>
	                            </div>
	                        </div>
	                        <div class="col-md-4 col-sm-6 col-12 search-content">
	                            <div class="card">
	                                <div class="card-body text-center">
	                                    <a href="page-kb-category.html">
	                                        <img src="../../../app-assets/images/pages/graphic-4.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
	                                        <h4>PERSONALIZATION</h4>
	                                        <small class="text-dark">Pudding oat cake carrot cake lemon drops gummies marshmallow.</small>
	                                    </a>
	                                </div>
	                            </div>
	                        </div>
	                        <div class="col-md-4 col-sm-6 col-12 search-content">
	                            <div class="card">
	                                <div class="card-body text-center">
	                                    <a href="page-kb-category.html">
	                                        <img src="../../../app-assets/images/pages/graphic-5.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
	                                        <h4>EMAIL MARKETING</h4>
	                                        <small class="text-dark">Gummi bears pudding icing sweet caramels chocolate.Muffin croissant</small>
	                                    </a>
	                                </div>
	                            </div>
	                        </div>
	                        <div class="col-md-4 col-sm-6 col-12 search-content">
	                            <div class="card">
	                                <div class="card-body text-center">
	                                    <a href="page-kb-category.html">
	                                        <img src="../../../app-assets/images/pages/graphic-6.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
	                                        <h4>DEMAND GENERATION</h4>
	                                        <small class="text-dark">Dragée jelly beans candy canes pudding cake wafer. Muffin croissant.</small>
	                                    </a>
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