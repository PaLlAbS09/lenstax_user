<?php
	if(isset($_GET['errMsg']) && $_GET['errMsg']!="")
	{
		$errMsg = $_GET['errMsg'];
	}
	else
	{
		$errMsg = "Please login to your account.";
	}
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="description" content="Lenstax CRM">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="theme-color" content="#0134d4">
		<meta name="apple-mobile-web-app-capable" content="yes">
		<meta name="apple-mobile-web-app-status-bar-style" content="black">
		<title>Lenstax CRM</title>
		<link rel="icon" href="img/core-img/favicon.ico">
		<link rel="apple-touch-icon" href="img/icons/icon-96x96.png">
		<link rel="apple-touch-icon" sizes="152x152" href="img/icons/icon-152x152.png">
		<link rel="apple-touch-icon" sizes="167x167" href="img/icons/icon-167x167.png">
		<link rel="apple-touch-icon" sizes="180x180" href="img/icons/icon-180x180.png">
		<link rel="stylesheet" href="style.css">
		<link rel="manifest" href="manifest.json">
	</head>
	<body>
		<div id="preloader">
		    <div class="spinner-grow text-primary" role="status">
		      	<span class="visually-hidden">Loading...</span>
		    </div>
		</div>
		<div class="internet-connection-status" id="internetStatus"></div>
	  	<div class="login-wrapper d-flex align-items-center justify-content-center">
		    <div class="custom-container">
		      	<div class="text-center px-4">
		        	<img class="login-intro-img" src="img/bg-img/36.png" alt="">
		      	</div>
		      	<div class="register-form mt-4">
		        	<h6 class="mb-3 text-center">Welcome To <strong>Lenstax! 👋</strong></h6>
		        	<p class="mb-4"><?php echo $errMsg;?></p>
			        <form action="indexBackend" method="POST">
			          	<div class="form-group">
			            	<input class="form-control" type="text" id="username" name="username" placeholder="Username">
			          	</div>
			          	<div class="form-group position-relative">
			            	<input class="form-control" id="password" name="password" type="password" placeholder="Enter Password">
			            	<div class="position-absolute" id="password-visibility">
			              		<i class="bi bi-eye"></i>
			              		<i class="bi bi-eye-slash"></i>
			            	</div>
			          	</div>
			          	<button class="btn btn-primary w-100" type="submit">Sign In</button>
			        </form>
		      	</div>
		      	<div class="login-meta-data text-center">
		        	<a class="stretched-link forgot-password d-block mt-3 mb-1" href="#">Forgot Password?</a>
		      	</div>
		    </div>
	  	</div>
	  	<script src="js/bootstrap.bundle.min.js"></script>
		<script src="js/slideToggle.min.js"></script>
		<script src="js/internet-status.js"></script>
		<script src="js/tiny-slider.js"></script>
		<script src="js/venobox.min.js"></script>
		<script src="js/countdown.js"></script>
		<script src="js/rangeslider.min.js"></script>
		<script src="js/vanilla-dataTables.min.js"></script>
		<script src="js/index.js"></script>
		<script src="js/imagesloaded.pkgd.min.js"></script>
		<script src="js/isotope.pkgd.min.js"></script>
		<script src="js/dark-rtl.js"></script>
		<script src="js/active.js"></script>
		<script src="js/pwa.js"></script>
	</body>
</html>