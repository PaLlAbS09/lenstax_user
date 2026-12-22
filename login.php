<?php
session_start();
if (isset($_GET['cancelOtp'])) {
	unset($_SESSION['tempOtpUser']);
}
if (isset($_GET['errMsg']) && $_GET['errMsg'] != "") {
	$errMsg = $_GET['errMsg'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login | Lenstax CRM</title>
	<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
	<!-- Fonts and Icons -->
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
		rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	<style>
		* {
			margin: 0;
			padding: 0;
			box-sizing: border-box;
			font-family: 'Poppins', sans-serif;
		}

		body {
			height: 100vh;
			width: 100%;
			overflow: hidden;
			display: flex;
			justify-content: center;
			align-items: center;
			background: #0f172a;
			/* Fallback */
		}

		/* Background Video */
		#bg-video {
			position: fixed;
			right: 0;
			bottom: 0;
			min-width: 100%;
			min-height: 100%;
			z-index: -2;
			object-fit: cover;
		}

		.video-overlay {
			position: fixed;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			background: rgba(0, 0, 0, 0.6);
			z-index: -1;
		}

		/* Glassmorphism Card */
		.login-card {
			position: relative;
			width: 850px;
			/* Increased width for horizontal layout */
			/* padding: 45px 35px; Removed padding from container */
			background: rgba(255, 255, 255, 0.05);
			backdrop-filter: blur(16px);
			-webkit-backdrop-filter: blur(16px);
			border-radius: 20px;
			border: 1px solid rgba(255, 255, 255, 0.1);
			box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
			color: #fff;
			animation: fadeIn 1s ease-in-out;
			display: flex;
			/* Horizontal layout */
			overflow: hidden;
			max-height: 500px;
		}

		.card-left {
			width: 45%;
			background: rgba(255, 255, 255, 0.03);
			padding: 40px;
			display: flex;
			flex-direction: column;
			justify-content: center;
			align-items: center;
			text-align: center;
			border-right: 1px solid rgba(255, 255, 255, 0.1);
		}

		.card-right {
			width: 55%;
			padding: 40px;
			display: flex;
			flex-direction: column;
			justify-content: center;
		}

		@keyframes fadeIn {
			from {
				opacity: 0;
				transform: translateY(30px);
			}

			to {
				opacity: 1;
				transform: translateY(0);
			}
		}

		.login-card h2 {
			font-size: 2em;
			margin-bottom: 10px;
			font-weight: 700;
			letter-spacing: 1px;
			text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
		}

		.login-card p {
			font-size: 0.95em;
			margin-bottom: 25px;
			color: rgba(255, 255, 255, 0.8);
			font-weight: 300;
		}

		.error-msg {
			color: #ff6b6b;
			font-size: 0.9em;
			margin-bottom: 20px;
			background: rgba(255, 0, 0, 0.15);
			padding: 10px;
			border-radius: 8px;
			border: 1px solid rgba(255, 107, 107, 0.3);
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 8px;
		}

		/* Input Fields */
		.input-group {
			position: relative;
			margin-bottom: 25px;
		}

		.input-group input {
			width: 100%;
			padding: 14px 20px 14px 50px;
			background: rgba(255, 255, 255, 0.07);
			border: none;
			outline: none;
			border-radius: 30px;
			color: #fff;
			font-size: 1em;
			border: 1px solid rgba(255, 255, 255, 0.15);
			transition: all 0.3s ease;
		}

		.input-group input::placeholder {
			color: rgba(255, 255, 255, 0.5);
		}

		.input-group input:focus {
			background: rgba(255, 255, 255, 0.15);
			border-color: rgba(255, 255, 255, 0.5);
			box-shadow: 0 0 15px rgba(255, 255, 255, 0.1);
		}

		.input-group i {
			position: absolute;
			left: 20px;
			top: 50%;
			transform: translateY(-50%);
			color: #00d2ff;
			/* Bright color for visibility */
			font-size: 1.1em;
			transition: color 0.3s;
			z-index: 10;
		}

		.input-group input:focus+i {
			color: #fff;
		}

		/* Checkbox & Forgot Password */
		.options {
			display: flex;
			justify-content: space-between;
			align-items: center;
			font-size: 0.85em;
			margin-bottom: 30px;
			color: rgba(255, 255, 255, 0.8);
			padding: 0 10px;
		}

		.options label {
			display: flex;
			align-items: center;
			cursor: pointer;
			gap: 6px;
		}

		.options input[type="checkbox"] {
			accent-color: #7367F0;
			width: 14px;
			height: 14px;
		}

		.options a {
			color: #fff;
			text-decoration: none;
			font-weight: 500;
			transition: 0.3s;
			position: relative;
		}

		.options a::after {
			content: '';
			position: absolute;
			width: 0;
			height: 1px;
			bottom: -2px;
			left: 0;
			background-color: #fff;
			transition: width 0.3s;
		}

		.options a:hover::after {
			width: 100%;
		}

		/* Login Button */
		.btn-login {
			width: 100%;
			padding: 14px;
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			border: none;
			border-radius: 30px;
			color: #fff;
			font-size: 1.1em;
			font-weight: 600;
			cursor: pointer;
			transition: all 0.3s ease;
			box-shadow: 0 5px 15px rgba(118, 75, 162, 0.4);
			text-transform: uppercase;
			letter-spacing: 1px;
		}

		.btn-login:hover {
			transform: translateY(-3px);
			box-shadow: 0 8px 25px rgba(118, 75, 162, 0.6);
			background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
		}

		.btn-login:active {
			transform: translateY(1px);
		}

		/* Footer/Copyright */
		.footer-text {
			margin-top: auto;
			padding-top: 20px;
			font-size: 0.8em;
			color: rgba(255, 255, 255, 0.4);
		}

		@media (max-width: 860px) {
			.login-card {
				width: 90%;
				flex-direction: column;
				max-height: 90vh;
				overflow-y: auto;
			}

			.card-left,
			.card-right {
				width: 100%;
				padding: 30px 20px;
			}

			.card-left {
				border-right: none;
				border-bottom: 1px solid rgba(255, 255, 255, 0.1);
			}
		}
	</style>
</head>

<body>
	<!-- Background Video -->
	<video autoplay muted loop playsinline id="bg-video">
		<source src="https://lenstax.com/testcrm/app-assets/images/video/CRM_DASHBOARD.mp4" type="video/mp4">
		Your browser does not support HTML5 video.
	</video>
	<div class="video-overlay"></div>

	<div class="login-card">
		<div class="card-left">
			<h2>Lenstax CRM</h2>
			<p>Welcome back! Please login to continue.</p>
			<img src="https://lenstax.com/testcrm/app-assets/images/logo/lenstax_logo.png" alt="Lenstax Logo"
				style="width: 180px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));">
			<div class="footer-text">
				&copy; <?php echo date('Y'); ?> Lenstax. All rights reserved.
			</div>
		</div>

		<div class="card-right">
			<?php if (isset($errMsg) && $errMsg != "") { ?>
				<div class="error-msg">
					<i class="fa-solid fa-circle-exclamation"></i> <?php echo $errMsg; ?>
				</div>
			<?php } ?>

			<form action="loginValidation" id="submitForm" method="POST">
				<div class="input-group">
					<input type="text" name="username" id="username" placeholder="Username" required autocomplete="off">
					<i class="fa-solid fa-user"></i>
				</div>
				<div class="input-group">
					<input type="password" name="password" id="password" placeholder="Password" required>
					<i class="fa-solid fa-lock"></i>
				</div>

				<div class="options">
					<label>
						<input type="checkbox" checked> Remember me
					</label>
					<!-- <a href="#">Forgot Password?</a> -->
				</div>

				<button type="submit" class="btn-login">LOGIN</button>
			</form>
		</div>
	</div>

	<script>
		document.getElementById('submitForm').addEventListener('submit', function (e) {
			const btn = document.querySelector('.btn-login');
			btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Processing...';
			btn.style.opacity = '0.8';
			btn.style.pointerEvents = 'none';
		});
	</script>
</body>

</html>