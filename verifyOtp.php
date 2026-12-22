<?php
ob_start();
session_start();

if (!isset($_SESSION['tempOtpUser']['user_id']) || empty($_SESSION['tempOtpUser']['user_id'])) {
	echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=login'>";
	exit();
}

$errMsg = $_GET['errMsg'] ?? '';
$successMsg = $_GET['successMsg'] ?? '';

// Helper to mask recipient email address: show first 2 characters and last 3 characters/digits
$userEmail = $_SESSION['tempOtpUser']['email'] ?? '';
$maskedEmail = '';
if (!empty($userEmail)) {
	$parts = explode('@', $userEmail);
	if (count($parts) === 2) {
		$name = $parts[0];
		$domain = $parts[1];
		$len = strlen($name);
		if ($len > 5) {
			$first2 = substr($name, 0, 2);
			$last3 = substr($name, -3);
			$maskedName = $first2 . str_repeat('*', max(3, $len - 5)) . $last3;
		} elseif ($len >= 3) {
			$first2 = substr($name, 0, 2);
			$last3 = substr($name, -1);
			$maskedName = $first2 . '***' . $last3;
		} else {
			$maskedName = substr($name, 0, 1) . '***';
		}
		$maskedEmail = $maskedName . '@' . $domain;
	} else {
		$maskedEmail = $userEmail;
	}
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>OTP Verification | Lenstax CRM</title>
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
			background: rgba(255, 255, 255, 0.05);
			backdrop-filter: blur(16px);
			-webkit-backdrop-filter: blur(16px);
			border-radius: 20px;
			border: 1px solid rgba(255, 255, 255, 0.1);
			box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
			color: #fff;
			animation: fadeIn 1s ease-in-out;
			display: flex;
			overflow: hidden;
			max-height: 520px;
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
			font-size: 1.8em;
			margin-bottom: 8px;
			font-weight: 700;
			letter-spacing: 0.5px;
			text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
		}

		.login-card p {
			font-size: 0.9em;
			margin-bottom: 20px;
			color: rgba(255, 255, 255, 0.85);
			font-weight: 300;
			line-height: 1.5;
		}

		.email-highlight {
			color: #38bdf8;
			font-weight: 600;
		}

		.error-msg {
			color: #ff6b6b;
			font-size: 0.88em;
			margin-bottom: 18px;
			background: rgba(255, 0, 0, 0.15);
			padding: 10px 14px;
			border-radius: 8px;
			border: 1px solid rgba(255, 107, 107, 0.3);
			display: flex;
			align-items: center;
			gap: 8px;
		}

		.success-msg {
			color: #4ade80;
			font-size: 0.88em;
			margin-bottom: 18px;
			background: rgba(34, 197, 94, 0.15);
			padding: 10px 14px;
			border-radius: 8px;
			border: 1px solid rgba(74, 222, 128, 0.3);
			display: flex;
			align-items: center;
			gap: 8px;
		}

		/* OTP Input Field */
		.input-group {
			position: relative;
			margin-bottom: 22px;
		}

		.input-group input {
			width: 100%;
			padding: 14px 20px 14px 48px;
			background: rgba(255, 255, 255, 0.08);
			border: none;
			outline: none;
			border-radius: 30px;
			color: #fff;
			font-size: 1.3em;
			font-weight: 700;
			letter-spacing: 8px;
			text-align: center;
			border: 1px solid rgba(255, 255, 255, 0.18);
			transition: all 0.3s ease;
		}

		.input-group input::placeholder {
			color: rgba(255, 255, 255, 0.35);
			letter-spacing: 4px;
			font-size: 0.9em;
			font-weight: normal;
		}

		.input-group input:focus {
			background: rgba(255, 255, 255, 0.15);
			border-color: #38bdf8;
			box-shadow: 0 0 18px rgba(56, 189, 248, 0.25);
		}

		.input-group i {
			position: absolute;
			left: 20px;
			top: 50%;
			transform: translateY(-50%);
			color: #00d2ff;
			font-size: 1.1em;
			transition: color 0.3s;
			z-index: 10;
		}

		/* Verify Button */
		.btn-login {
			width: 100%;
			padding: 14px;
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			border: none;
			border-radius: 30px;
			color: #fff;
			font-size: 1.05em;
			font-weight: 600;
			cursor: pointer;
			transition: all 0.3s ease;
			box-shadow: 0 5px 15px rgba(118, 75, 162, 0.4);
			text-transform: uppercase;
			letter-spacing: 1px;
		}

		.btn-login:hover {
			transform: translateY(-2px);
			box-shadow: 0 8px 25px rgba(118, 75, 162, 0.6);
			background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
		}

		.btn-login:active {
			transform: translateY(1px);
		}

		/* Action Links */
		.otp-actions {
			display: flex;
			justify-content: space-between;
			align-items: center;
			font-size: 0.85em;
			margin-top: 20px;
			color: rgba(255, 255, 255, 0.8);
			padding: 0 5px;
		}

		.otp-actions a {
			color: #38bdf8;
			text-decoration: none;
			font-weight: 500;
			transition: 0.3s;
		}

		.otp-actions a:hover {
			color: #fff;
			text-decoration: underline;
		}

		.back-link {
			color: rgba(255, 255, 255, 0.6) !important;
		}

		.back-link:hover {
			color: #fff !important;
		}

		.timer-badge {
			display: inline-block;
			margin-bottom: 15px;
			font-size: 0.82em;
			color: rgba(255, 255, 255, 0.7);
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
				max-height: 92vh;
				overflow-y: auto;
			}

			.card-left,
			.card-right {
				width: 100%;
				padding: 25px 20px;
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
			<p>Two-Step Authentication</p>
			<img src="https://lenstax.com/testcrm/app-assets/images/logo/lenstax_logo.png" alt="Lenstax Logo"
				style="width: 170px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3)); margin-bottom: 15px;">
			<div class="footer-text">
				&copy; <?php echo date('Y'); ?> Lenstax. All rights reserved.
			</div>
		</div>

		<div class="card-right">
			<h2>Enter OTP</h2>
			<p>
				We sent a 6-digit verification code to<br>
				<span class="email-highlight"><?php echo htmlspecialchars($maskedEmail); ?></span>
			</p>

			<?php if (!empty($errMsg)) { ?>
				<div class="error-msg">
					<i class="fa-solid fa-circle-exclamation"></i> <?php echo htmlspecialchars($errMsg); ?>
				</div>
			<?php } ?>

			<?php if (!empty($successMsg)) { ?>
				<div class="success-msg">
					<i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($successMsg); ?>
				</div>
			<?php } ?>

			<form action="verifyOtpValidation" id="otpForm" method="POST">
				<div class="input-group">
					<input type="text" name="otp" id="otp" placeholder="6-Digit OTP" maxlength="6" pattern="[0-9]{6}"
						inputmode="numeric" required autofocus autocomplete="one-time-code">
					<i class="fa-solid fa-key"></i>
				</div>

				<div class="timer-badge" id="timerBadge">
					<i class="fa-regular fa-clock"></i> Code expires in <strong id="countdownTimer">02:00</strong>
				</div>

				<button type="submit" class="btn-login" id="verifyBtn">VERIFY &amp; LOGIN</button>
			</form>

			<div class="otp-actions">
				<a href="resendOtp" id="resendLink"><i class="fa-solid fa-rotate-right"></i> Resend Code</a>
				<a href="login?cancelOtp=1" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to Login</a>
			</div>
		</div>
	</div>

	<script>
		// Restrict input to digits only
		const otpInput = document.getElementById('otp');
		otpInput.addEventListener('input', function (e) {
			this.value = this.value.replace(/[^0-9]/g, '');
		});

		// 2-minute countdown timer (120 seconds)
		let timeLeft = 120;
		const timerBadge = document.getElementById('timerBadge');
		const timerDisplay = document.getElementById('countdownTimer');
		const countdownInterval = setInterval(function () {
			timeLeft--;
			if (timeLeft <= 0) {
				clearInterval(countdownInterval);
				if (timerBadge) {
					timerBadge.innerHTML = '<i class="fa-solid fa-triangle-exclamation" style="color: #f87171;"></i> <span style="color: #f87171; font-weight: 500;">OTP expired. Please click "Resend Code".</span>';
				}
				const resendLink = document.getElementById('resendLink');
				if (resendLink) {
					resendLink.style.fontWeight = 'bold';
					resendLink.style.color = '#38bdf8';
				}
			} else {
				const minutes = Math.floor(timeLeft / 60);
				const seconds = timeLeft % 60;
				if (timerDisplay) {
					timerDisplay.textContent = `${minutes < 10 ? '0' : ''}${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
				}
			}
		}, 1000);

		// Submit loading indicator
		document.getElementById('otpForm').addEventListener('submit', function (e) {
			const btn = document.getElementById('verifyBtn');
			btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Verifying...';
			btn.style.opacity = '0.85';
			btn.style.pointerEvents = 'none';
		});
	</script>
</body>

</html>