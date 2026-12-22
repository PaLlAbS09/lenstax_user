<?php 
	require 'app-assets/phpmailer/src/Exception.php';
	require 'app-assets/phpmailer/src/PHPMailer.php';
	require 'app-assets/phpmailer/src/SMTP.php';

	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\Exception;
	use PHPMailer\PHPMailer\SMTP;

	$mail = new PHPMailer();

	include 'base/databaseConnection.php';
	$quotationId = $function->dataDecryption($_GET['value']);
	$selectQuotation = mysqli_query($conn,"select * from quotation_master where quotation_id='".$quotationId."'");

	$rowQuotation = mysqli_fetch_array($selectQuotation);
	$quotationType = $rowQuotation['quotation_type'];
	$customerName = $rowQuotation['customer_name'];
	$customerContact = $rowQuotation['customer_contact'];
	$customerEmail = $rowQuotation['customer_email_id'];
	$organizationName = $rowQuotation['organization_name'];
	$createOn = $rowQuotation['create_on'];
	
	$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
	$rowUser = mysqli_fetch_array($selectUser);

	try {
		// Server settings
		$mail->SMTPDebug = SMTP::DEBUG_SERVER; // for detailed debug output
		$mail->isSMTP();
		$mail->Host = 'mail.lenstax.com';
		$mail->SMTPAuth = true;
		$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
		$mail->Port = 587;
	
		$mail->Username = 'ankush@lenstax.com'; // YOUR gmail email
		$mail->Password = 'Azim*1234@'; // YOUR gmail password
	
		// Sender and recipient settings
		$mail->setFrom('ankush@lenstax.com', 'Ankush Shaw');
		$mail->addAddress("lenstax006@gmail.com", "Ankush");
		$mail->addReplyTo('ankush@lenstax.com', 'Ankush Shaw'); // to set the reply to
		$mail->addCC("lenstax@gmail.com", "Team Lenstax");
	
		// Setting the email content
		$mail->Subject = "This is subject";
		$bodyOfTheMsg = "";
		$bodyOfTheMsg = '<!DOCTYPE html>
<html lang="en">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<link rel="icon" href="https://themes.pixelstrap.com/voxo/email-template/images/favicon.png" type="image/x-icon">
		<title>Voxo | Email template </title>
		<link href="https://testcrm.lenstax.com/app-assets/images/logo/css2" rel="stylesheet">
		<style type="text/css">
		body {
			text-align: center;
			margin: 0 auto;
			width: 650px;
			font-family: "Rubik", sans-serif;
			background-color: #e2e2e2;
			display: block;
		}
		ul {
			margin: 0;
			padding: 0;
		}
		li {
			display: inline-block;
			text-decoration: unset;
		}
		a {
			text-decoration: none;
		}
		h5 {
			margin: 10px;
			color: #777;
		}
		.text-center {
			text-align: center
		}
		.header .header-logo a {
			display: block;
			margin: 0;
			padding: 25px 0 20px;
			text-align: right;
		}
		.review-name h5 {
			margin: 0;
			color: #232323;
			font-size: 18px;
			text-align: left;
			text-transform: capitalize;
			font-weight: 500;
		}
		.header-contain h5 {
			margin: 0;
			color: #232323;
			font-size: 18px;
			text-align: center;
			text-transform: capitalize;
			font-weight: 500;
		}
		.cart-button {
			text-transform: uppercase;
			margin: 0 auto;
			border-radius: 5px;
			padding: 13px 30px;
			border: 1px solid #15bd9e;
			color: #fff;
			font-size: 12px;
			background-color: #15bd9e;
			font-weight: 600;
		}
		table.order-detail {
			border: 1px solid #15bd9e;
			border-collapse: collapse;
			text-align: left;
		}
		table.order-detail tr:nth-child(even) {
			border-top: 1px solid #15bd9e;
			border-bottom: 1px solid #15bd9e;
		}
		table.order-detail tr:nth-child(odd) {
			border-bottom: 1px solid #15bd9e;
		}
		.order-detail th {
			font-size: 14px;
			padding: 15px;
			background: #c6c3bf;
			border: 1px solid #15bd9e;
			font-weight: 500;
			text-transform: capitalize;
		}
		.order-detail tr td {
			padding: 12px;
			border: 1px solid #15bd9e;
		}
		.order-detail tr td h5 {
			margin: 15px 0 0;
			font-weight: 400;
			color: #232323;
		}
		</style>
	</head>
	<body style="margin: 20px auto;">
		<table align="center" border="0" cellpadding="0" cellspacing="0" style="background-color: white; width: 100%; padding: 0 30px; box-shadow: 0px 0px 14px -4px rgba(0, 0, 0, 0.2705882353);  -webkit-box-shadow: 0px 0px 14px -4px rgba(0, 0, 0, 0.2705882353);">
			<tbody>
				<tr>
					<td>
						<table align="center" border="0" cellpadding="0" cellspacing="0" width="100%">
							<tbody>
								<tr class="header" style="display: block;">
									<td class="header-logo" style="text-align: right; display: block;" align="top">
										<a href="https://lenstax.com"> 
											<img src="https://testcrm.lenstax.com/app-assets/images/logo/vuexy-logo.png" alt="" style="width: 25%;" class="main-logo"> 
										</a>
									</td>
									<td class="review-name" style="margin-bottom: 20px; display: block;">
										<h5>To,</h5>
										<h5>'.$customerName.'</h5>
										<h5>'.$organizationName.'</h5>
										<h5>'.$customerEmail.'</h5>
										<h5>'.$customerContact.'</h5>
									</td>
									<td class="header-contain" style="margin-bottom: 20px; display: block;">
										<h5 style="margin-top: 5px;">As per our discussion, you are willing to get estimate for the compliances which are discussed below:</h5> 
									</td>
									<td style="margin-bottom: 20px; display: block;">
										<table class="order-detail" border="0" cellpadding="0" cellspacing="0" align="left" style="width: 100%; margin-bottom: 20px;">
											<tbody>
												<tr align="left">
													<th>Product</th>
													<th>Description</th>
													<th>Price</th>
												</tr>';
											$professionalFeesWithOutTax = 0;
											$taxAmount = 0;
											$totalProfessionalFeesWithOutTax = 0;
											$totalProfessionalFees = 0;
											$totalGovernmentFees = 0;
											$totalOthersFees = 0;
											$totalTaxAmount = 0;
											$grandTotal = 0; 
											
											$selectDetails = mysqli_query($conn,"select * from quotation_order_product_details where quotation_id='".$quotationId."'"); 
											while($rowDetails = mysqli_fetch_array($selectDetails))
											{
												$selectProductName = mysqli_query($conn,"select * from product_master where product_id='".$rowDetails["product_id"]."'");
												$rowProductName = mysqli_fetch_array($selectProductName);
												$productName = $rowProductName["product_name"];
												
												$professionalFeesWithOutTax = $rowDetails["professional_fees"]/1.18;
												$professionalFeesWithOutTax = round($professionalFeesWithOutTax,2);
												$taxAmount = $rowDetails["professional_fees"]-$professionalFeesWithOutTax;
												$bodyOfTheMsg = $bodyOfTheMsg.'<tr>
													<td align="center">'.$productName.'</td>
													<td align="top"><h5 style="margin-top: 15px;">'.$rowDetails["order_quotation_description"].'</h5></td>
													<td align="top"><h5 style="font-size: 14px; color:#444;margin-top:15px"><b>₹'.number_format($rowDetails["professional_fees"],2).'</b></h5></td>
												</tr>';
												$totalProfessionalFeesWithOutTax = $totalProfessionalFeesWithOutTax+$professionalFeesWithOutTax;
												$totalTaxAmount = $totalTaxAmount+$taxAmount;
												$totalProfessionalFees = $totalProfessionalFees+$rowDetails["professional_fees"];
												$totalGovernmentFees = $totalGovernmentFees+$rowDetails["government_fees"];
												$totalOthersFees = $totalOthersFees+$rowDetails["others_fees"];
											}
											$grandTotal = $totalProfessionalFees+$totalGovernmentFees+$totalOthersFees;
											$bodyOfTheMsg = $bodyOfTheMsg.'<tr class="pad-left-right-space ">
													<td class="m-b-5" colspan="2" align="center"><h6 style="font-weight: 400;font-size: 15px; margin: 0;">Professional Fees :</h6></td>
													<td class="m-b-5" colspan="" align="top"><h5 style="font-size: 14px; color:#444;margin-top:15px"><b>&#x20B9;'.number_format($totalProfessionalFees,2).'</b></h5></td>
												</tr> 
												<tr class="pad-left-right-space ">
													<td class="m-b-5" colspan="2" align="center"><h6 style="font-weight: 400;font-size: 15px; margin: 0;">Government Fees :</h6></td>
													<td class="m-b-5" colspan="" align="top"><h5 style="font-size: 14px; color:#444;margin-top:15px"><b>&#x20B9;'.number_format($totalGovernmentFees,2).'</b></h5></td>
												</tr>
												<tr class="pad-left-right-space ">
													<td class="m-b-5" colspan="2" align="center"><h6 style="font-weight: 400;font-size: 15px; margin: 0;">Grand Total :</h6></td>
													<td class="m-b-5" colspan="" align="top"><h5 style="font-size: 14px; color:#444;margin-top:15px"><b>&#x20B9;'.number_format($grandTotal,2).'</b></h5></td>
												</tr>
											</tbody>
										</table>
									</td>
								</tr>
							</tbody>
						</table>
					</td>
				</tr>
			</tbody>
		</table>
		<table class="text-center" align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #01103c; color: white; padding: 40px 30px;">
			<tbody>
				<tr>
					<td>
						<table border="0" cellpadding="0" cellspacing="0" class="footer-social-icon text-center" align="center" style="margin: 8px auto 20px;">
							<tbody>
								<tr>
									<td> <img src="https://testcrm.lenstax.com/app-assets/images/logo/fb.png" style="font-size: 25px; margin: 0 18px 0 0;width: 22px;filter: invert(1);" alt=""> </td>
									<td> <img src="https://testcrm.lenstax.com/app-assets/images/logo/twitter.png" style="font-size: 25px; margin: 0 18px 0 0;width: 22px;filter: invert(1);" alt=""> </td>
									<td> <img src="https://testcrm.lenstax.com/app-assets/images/logo/insta.png" style="font-size: 25px; margin: 0 18px 0 0;width: 22px;filter: invert(1);" alt=""> </td>
									<td> <img src="https://testcrm.lenstax.com/app-assets/images/logo/pinterest.png" style="font-size: 25px; margin: 0 18px 0 0;width: 22px;filter: invert(1);" alt=""> </td>
								</tr>
							</tbody>
						</table>
						<table border="0" cellpadding="0" cellspacing="0" width="100%">
							<tbody>
								<tr>
									<td>
										<h5 style="font-size: 13px; text-transform: uppercase; margin: 0; color:#ddd; letter-spacing:1px; font-weight: 500;">
	                                This email was created using the <span style="color: #15bd9e;">VOXO</span>.</h5>
										<h5 style="font-size: 13px; text-transform: uppercase; margin: 10px 0 0; color:#ddd; letter-spacing:1px; font-weight: 500;">
	                                Made with <i class="fas fa-heart" style="color: #15bd9e; margin: 0 5px;"></i> by design
	                                voxo team.</h5> </td>
								</tr>
								<tr>
									<td style="width: 100%">
										<table class="contact-table" style="width: 100%; margin-top: 10px;">
											<tbody style="display: block; width: 100%;">
												<tr style="display: block; width: 100%;display: flex; align-items: center; justify-content: center;">
													<td> <a href="javascript:void(0)" style="color: #15bd9e; font-weight: 500; text-decoration: underline;">Unsubscribe</a> </td>
												</tr>
											</tbody>
										</table>
									</td>
								</tr>
							</tbody>
						</table>
					</td>
				</tr>
			</tbody>
		</table>
	</body>
</html>';
		$mail->Body = $bodyOfTheMsg;
		$mail->IsHTML(true);
		//$mail->AltBody = strip_tags($_POST['emailbody']);
	
		$mail->send();
		echo "Email message sent.";
	} catch (Exception $e) {
		echo "Error in sending email. Mailer Error: {$mail->ErrorInfo}";
	}
?> 