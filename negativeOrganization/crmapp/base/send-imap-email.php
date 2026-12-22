<?php
ini_set("display_errors",1);
require_once '../app-assets/phpmailer/src/Exception.php';
require_once '../app-assets/phpmailer/src/PHPMailer.php';
require_once '../app-assets/phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if(sizeof($_POST)>0 && !empty($_POST['emailto']) && !empty($_POST['emailsubject']) && !empty($_POST['emailbody'])){
	list($reciepient_name,$reciepient_host) = explode('@',$_POST['emailto']);
	// passing true in constructor enables exceptions in PHPMailer
	$mail = new PHPMailer(true);
	
	try {
		// Server settings
		$mail->SMTPDebug = SMTP::DEBUG_SERVER; // for detailed debug output
		$mail->isSMTP();
		$mail->Host = 'smtp.gmail.com';
		$mail->SMTPAuth = true;
		$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
		$mail->Port = 587;
	
		$mail->Username = 'saha86swapan@gmail.com'; // YOUR gmail email
		$mail->Password = '0076@Saha'; // YOUR gmail password
	
		// Sender and recipient settings
		$mail->setFrom('saha86swapan@gmail.com', 'Swapan Saha');
		$mail->addAddress($_POST['emailto'], $reciepient_name);
		$mail->addReplyTo('saha86swapan@gmail.com', 'Swapan Saha'); // to set the reply to
		if(!empty($_POST['emailcc'])) $mail->addCC($_POST['emailcc'], ''); // to set the reply to
		if(!empty($_POST['emailbcc'])) $mail->addBCC($_POST['emailbcc'], ''); // to set the reply to
	
		// Setting the email content
		$mail->IsHTML(true);
		$mail->Subject = $_POST['emailsubject'];
		$mail->Body = $_POST['emailbody'];
		$mail->AltBody = strip_tags($_POST['emailbody']);
	
		$mail->send();
		echo "Email message sent.";
	} catch (Exception $e) {
		echo "Error in sending email. Mailer Error: {$mail->ErrorInfo}";
	}
}
?>