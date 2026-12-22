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
<!doctype html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<link href="https://fonts.googleapis.com/css?family=Roboto:300,400&display=swap" rel="stylesheet">
		<title>CRM Login | Lenstax</title>
		<link rel="stylesheet" href="loginAsset/fonts/icomoon/style.css">
		<link rel="stylesheet" href="loginAsset/css/owl.carousel.min.css">
		<link rel="stylesheet" href="loginAsset/css/bootstrap.min.css">
		<link rel="stylesheet" href="loginAsset/css/style.css">
	</head>
	<body>
		<div class="content" style="padding-top: 70px;padding-bottom: 70px;"> 
			<div class="container">
				<div class="row">
					<div class="col-md-6">
						<img src="loginAsset/images/undraw_remotely_2j6y.svg" alt="Image" class="img-fluid">
					</div>
					<div class="col-md-6 contents">
						<div class="row justify-content-center">
							<div class="col-md-8">
								<div class="mb-4">
									<h3>Welcome To <strong>Lenstax! 👋</strong></h3>
									<p class="mb-4"><?php echo $errMsg;?></p>
								</div>
								<form action="loginValidation" id="submitForm" method="POST">
									<div class="form-group first">
										<label for="username">Username</label>
										<input type="text" class="form-control" name="username" id="username" placeholder="Username" required>
									</div>
									<div class="form-group last mb-4">
										<label for="password">Password</label>
										<input type="password" class="form-control" name="password" id="password" placeholder="Password" required>
									</div>
									<div class="d-flex mb-5 align-items-center">
										<label class="control control--checkbox mb-0">
											<span class="caption">Remember me</span>
											<input type="checkbox" checked="checked" />
											<div class="control__indicator"></div>
										</label>
								 		<span class="ml-auto"><a href="#" class="forgot-pass">Forgot Password</a></span>
									</div>
									<button type="button" onclick="submitLogin();" class="btn btn-primary">Log In</button>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div> 
		<script src="loginAsset/js/jquery-3.3.1.min.js"></script>
		<script src="loginAsset/js/popper.min.js"></script>
		<script src="loginAsset/js/bootstrap.min.js"></script>
		<script src="loginAsset/js/main.js"></script>
	</body>
</html>