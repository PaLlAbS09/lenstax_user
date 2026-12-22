<?php 
	include 'app-assets/phpmailer/src/Exception.php';
	include 'app-assets/phpmailer/src/PHPMailer.php';
	include 'app-assets/phpmailer/src/SMTP.php';

	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\Exception;
	use PHPMailer\PHPMailer\SMTP;

	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>";
	}
	else
	{
		include '../base/databaseConnection.php';
    	if(in_array(44, $user_roles))
		{
			$mail = new PHPMailer();

			$fileName = $_FILES['uploadFile']['name'];
			$fileTmpName = $_FILES['uploadFile']['tmp_name'];
			
			try {
				$mail->SMTPDebug = SMTP::DEBUG_SERVER;
				$mail->isSMTP();
				$mail->Host = 'mail.lenstax.com';
				$mail->SMTPAuth = true;
				$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
				$mail->Port = 587;
			
				$mail->Username = $_POST['mailFrom']; // YOUR gmail email
				$mail->Password = $_POST['mailPassword']; // YOUR gmail password 
			
				// Sender and recipient settings
				$mail->setFrom($_POST['mailFrom'], $_POST['mailFromName']);
				$mail->addAddress($_POST['mailTo'], $_POST['mailToName']);
				$mail->addReplyTo($_POST['mailFrom'], $_POST['mailFromName']);
				//$mail->addCC("lenstax@gmail.com", "Team Lenstax");
			
				// Setting the email content
				$mail->Subject = $_POST['mailSubject'];
				$bodyOfTheMsg = "";
				$bodyOfTheMsg = $_POST['descriptionHistory'];
				$mail->Body = $bodyOfTheMsg;
				$mail->IsHTML(true);
				if($fileName!="")
				{
					$kaboom = explode(".",$fileName);
					$ext = end($kaboom);
					$ext = strtolower($ext);
					if($ext=="jpeg" || $ext=="jpg" || $ext=="png" || $ext=="pdf" || $ext=="docx" || $ext=="csv" || $ext=="xlsx" || $ext=="xls")
					{
						$mail->AddAttachment($fileTmpName, $fileName);
					}
				}
			
				$tempVal = $mail->send();

				if($tempVal)
				{
					$mailSubject = mysqli_real_escape_string($conn,$_POST['mailSubject']);
					$descriptionHistory = mysqli_real_escape_string($conn,$_POST['descriptionHistory']);
					echo "insert into quotation_mail_details set mail_to_name='".$_POST['mailToName']."',mail_to_email='".$_POST['mailTo']."',mail_subject='".$mailSubject."',mail_body='".$descriptionHistory."',mail_from_name='".$_POST['mailFromName']."',mail_from_mail='".$_POST['mailFrom']."',send_date='".date('Y-m-d')."',status='0'";
					$insert = mysqli_query($conn,"insert into quotation_mail_details set mail_to_name='".$_POST['mailToName']."',mail_to_email='".$_POST['mailTo']."',mail_subject='".$mailSubject."',mail_body='DEMO',mail_from_name='".$_POST['mailFromName']."',mail_from_mail='".$_POST['mailFrom']."',send_date='".date('Y-m-d')."',status='0'");
					$quotationId = mysqli_insert_id($conn); 
					if($insert)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
						$logType = "Add New Quotation";
						$logDetails = "New Quotation Id: ".$quotationId." - is added by: ".$userId;
						$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

						echo "<script>alert('Mail Sent Successfully.');location.href='addQuotation';</script>";
					}
					else
					{
						echo "<script>alert('Mail Sent Successfully. But Error In Table Insert.');location.href='addQuotation';</script>";
					}
				}
				else
				{
					echo "<script>alert('Error in Mail Sent.');location.href='addQuotation';</script>";
				}
			} 
			catch (Exception $e) 
			{
				echo "Error in sending email. Mailer Error: {$mail->ErrorInfo}";
				echo "<META HTTP-EQUIV='Refresh' CONTENT='3;URL=addQuotation'>";
			}
		}
	}
?> 