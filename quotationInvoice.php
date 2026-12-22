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
			$subPageName = "Quotation";
	
			$quotationId = $function->dataDecryption($_GET['quotation_id']);
			
			$selectQuotation = mysqli_query($conn, "select * from quotation_details where id='".$quotationId."'");
			$rowQuotation = mysqli_fetch_array($selectQuotation);

			$subject = $rowQuotation['quotation_subject'];
            $description = $rowQuotation['quotation_description'];
			$customerName = $rowQuotation['customer_name'];
			$customerContact = $rowQuotation['customer_contact'];
			$body = $rowQuotation['quotation_body'];
			$date = date('d-m-Y');
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <meta name="author" content="Lenstax">
        <title><?php echo $subPageName;?> | Lenstax</title>
        <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
        <link rel="shortcut icon" type="image/x-icon" href="./app-assets/images/ico/favicon.ico">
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
        <!-- <link rel="stylesheet" type="text/css" href="assets/css/quotation.css"> -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
        <style>
            .full-width-image {
                width: 100%;
                height: auto;
            }
            .footer .col {
                padding: 10px;
            }
            html, body {
                height: 100%;
            }
            body {
                display: flex;
                flex-direction: column;
                min-height: 100vh;
                overflow-x: hidden;
            }
            .footer {
                margin-top: auto;
            }
            .Sincerely{
                color: #ffff;
                width: 120px;
                font-size: 20px;
                text-transform: uppercase;
                font-weight: 400;
                margin-left: -10px;
                margin-top: 52px;
            }
            .footer-text{
                text-transform: uppercase;
                font-weight: 700;
                color: #08163d;
                font-size: 16px;
                padding-left: 15px;
            }
            .contact-details{
                padding-left: 18px;
                color: #ffffff;
                font-size: 22px;
                margin-top: -6px;
            }
            .back-color .col-1{
                width: 12%;
                margin-left: -13px;
            }
            .back-color .col-2,
            .back-color .col-3{
                margin-top: 15px;
            }
            .back-color{
                display: flex;
                height: 136px;
                width: 100%;
            }
            .designation{
                text-transform: uppercase;
                padding-left: 30px;
                margin-top: 10px;
            }
            .designation strong{
                font-size: 16px;
                font-weight: 800;
                color: #000;
            }
            .desg{
                font-size: 18px;
                color: #000;
            }
            .contact-details,
            .address {
                z-index: 1;
                position: relative;
            }
            .contact-details{
                font-size: 18px;
                color: #ffffff;
                margin-top: -10px;
                padding-left: 30px;
            }
            .address{
                font-size: 22px;
                color: #ffffff;
                text-transform: uppercase;
                font-weight: 700;
                margin-top: 10px;
                margin-left: 60px;
            }
            .header-image{
                width: 300px;
                height: 300px;
            }
            .logo{
                width: 300px;
                height: 150px;
                float: right;
            }
            .footer-image img{
                position: absolute;
                margin-top: -5%;
                left: -.5%;
                height: 41%;
                width: 100%;
                z-index: -1;
            }
            .content .heading{
                font-weight: 700;
            }
            .container{
                font-family: system-ui;
                margin-top: -110px;
                margin-left: 150px;
            }
            .text{
                font-weight: 400;
                font-size: 22px;
            }
            ol .heading{
                font-size: 20px;
            }
            ol ul li{
                font-size: 18px;
            }
            table, table tr, td, table thead th{
                border: 1px solid #ccc !important;
                background-color: transparent !important;
            }
            .main-content p{
                font-size: 22px;
            }
            .main-content ol li{
                font-size: 16px;
            }
            table th{
                font-size: 18px;
            }
            .watermark img{
                position: absolute;
                top: 100%;
                width: 100%;
                height: 100%;
                left: 0%;
                opacity: 0.025;
            }
            .title h4{
                font-weight: 400;
            }
            .title .heading{
                font-weight: 600;
            }
            .top-head h5{
                font-weight: 400;
            }
            .top-head .heading{
                font-weight: 600;
            }
            .print{
                position: absolute;
                top: 40%;
                left: 90%;
                width: 50p;
                font-size: 27px;
                color: #fff;
                border: 1px solid #fff;
                background: #1abc9c;
                border-radius: 5px;
            }
            /*------ Print Styles ------*/
            @media print 
            {
                body {
                    margin: 0;
                    padding: 0;
                    font-size: 12px;
                    line-height: 1.4;
                }
                .container {
                    position: absolute;
                    max-width: 100%;
                    padding: 0;
                    margin-top: 80px;
                    margin-bottom: 150px;
                    margin-left: 80px !important;
                    padding-right: 150px;
                }
                .header-image, .logo {
                    width: 150px;
                    height: auto;
                }
                .print-header {
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: auto;
                    z-index: 1000;
                }
                .footer {
                    position: fixed;
                    bottom: 0;
                    left: 0;
                    width: 100%;
                    height: auto;
                    z-index: 1000;
                    color: #ffffff;
                }
                .footer-image img {
                    width: 100%;
                    height: 210px;
                    margin-top: -65px !important;
                    bottom: 0;
                }
                h3, h4, h5, ol {
                    page-break-inside: avoid;
                }
                .Sincerely{
                    font-size: 20px;
                    margin-left: -22px;
                    margin-top: 32px;
                }
                .designation{
                    font-size: 10px;
                    margin-top: 0px;
                }
                .desg{
                    font-size: 12px;
                }
                .name{
                    font-size: 10px !important;
                    margin-top: -50px !important;
                }
                .contact-details{
                    font-size: 12px;
                    color: #ffffff;
                    margin-top: -15px;
                }
                table, table tr, td, table thead th{
                    border: 1px solid #ccc !important;
                    background-color: transparent !important;
                }
                .address{
                    position: absolute;
                    font-size: 12px;
                    color: #ffffff;
                    margin-top: -12px;
                }
                .main-content{
                    height: 80%;
                }
                .footer-text{
                    margin-top: 60px;
                    font-size: 12px;
                    padding-left: 15px;
                    margin-bottom: -10px !important;
                }
                table{
                    background-color: transparent;
                }
                .watermark img{
                    position: absolute;
                    top: 30%;
                    width: 40%;
                    height: 30%;
                    left: 30%;
                    opacity: 0.25;
                }
                .print{
                    display: none;
                }
            }
        </style>
    </head>
    <body>
        <div class="watermark">
            <img src="quotationImage\lenstax-icon.png" alt="logo">
        </div>
        <div class="print-header">
            <div class="row">
                <div class="col-6">
                    <img src="quotationImage\header-image.png" alt="header" class="img-fluid header-image">
                </div>
                <div class="col-6">
                    <img src="quotationImage\logo.png" alt="logo" class="img-fluid logo">
                    <button type="button" class="print text-right" onclick="window.print()"><i class="fa-solid fa-print"></i></button>
                    <!-- <button type="button" class="download text-right"><i class="fa-solid fa-cloud-arrow-down"></i></button> -->
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-12 top-head">
                    <h5><span class="heading">Name:</span> <?php echo $customerName; ?></h5>
                    <h5><span class="heading">Contact:</span> <?php echo $customerContact; ?></h5>
                    <h5><span class="heading">Date:</span> <?php echo $date; ?></h5>
                </div>
                <div class="col-md-12 mt-4 title">
                    <h4><span class="heading">Title:</span> <?php echo $subject;?></h4>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <h4 class="heading">Description: <span class="text"><?php echo $description;?></span></h4>
                </div>
            </div>
            <div class="row mt-4 main-content">
                <div class="col-12">
                    <?php echo $body; ?>
                </div>
            </div>
        </div>
        <footer class="footer mb-auto pt-3">
            <div class="row">
                <div class="col-12">
                    <h5 class="footer-text">thank you for considering our services, we look forward to working with you. Please feel free to contact us if you have any queries.</h5>
                </div>
                <div class="footer-image">
                    <img src="quotationImage\footer-image.png" alt="footer-image" class="img-fluid logo">
                </div>
                <div class="back-color">
                    <div class="col-1">
                        <h1 class="Sincerely">Sincerely</h1>
                    </div>
                    <?php 
                        $selectDetails = mysqli_query($conn, "select * from user_table where user_id='".$rowQuotation['created_by']."'"); 
                        $rowDetails = mysqli_fetch_array($selectDetails);

                        $selectDesignation = mysqli_query($conn, "select * from role_master where id='".$rowDetails['user_roll']."'");
                        $rowDesignation = mysqli_fetch_array($selectDesignation);
                    ?>
                    <div class="col-3">
                        <p class="designation"><strong>Designation</strong>
                            <br><span class="desg"><?php echo $rowDesignation['role']; ?></span><br>
                            <strong class="name"><?php echo $rowDetails['first_name']." ".$rowDetails['middle_name']." ".$rowDetails['last_name']; ?></strong>
                        </p>
                        <p class="contact-details"><?php echo $rowDetails['mobile']; ?><br><?php echo $rowDetails['email']; ?></p>
                    </div>
                    <!-- <div class="col-2">
                        <p class="designation"><strong></strong><br>
                            <span class="desg">Junior Developer</span><br>
                            <strong class="name">Soumava Sarkar</strong><br>
                        </p>
                        <p class="contact-details">+91 94741 70575<br>lenstax06@gmail.com</p>
                    </div>
                    <div class="col-2">
                        <p class="designation"><strong></strong><br>
                            <span class="desg">Junior Developer</span><br>
                            <strong class="name">Akhil Haldar</strong><br>
                        </p>
                        <p class="contact-details">+91 83274 15039<br>lenstax12@gmail.com</p>
                    </div>
                    <div class="col-3">
                        <p class="designation"><strong></strong><br>
                            <span class="desg">Digital Marketing</span><br>
                            <strong class="name">SK Wasim</strong><br>
                        </p>
                        <p class="contact-details">+91 79085 07809<br>lenstax075@gmail.com</p>
                    </div> -->
                </div>
            </div>
            <div class="row address">
                <p>In West Bengal presence in major cities like Kolkata, Burdwan, Budbud, Suri, Berhampur, Siliguri.</p>
            </div>
        </footer> 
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