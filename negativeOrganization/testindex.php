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
                
        $mainPageName = "Dashboard";
        $subPageName = ""; 

        $financial_year = "";
        if ( date('m') > 3 )
        {
            $year = date('y') + 1;
            $financial_year = date("Y").'-'.$year;
        }
        else
        {
            $year = date('Y')-1;
            $financial_year = $year.'-'.date('y');
        }
        if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
        {
            $selectQueryIndexGSTReguler = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='1') and status='6' and financial_year='".$financial_year."'"));
            $selectQueryIndexGSTComposition = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='2') and status='6' and financial_year='".$financial_year."'"));
            $selectQueryIndexIncomeTax = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='3') and status='6' and financial_year='".$financial_year."'"));
            $selectQueryIndexPFReturn = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='4') and status='6' and financial_year='".$financial_year."'"));
            $selectQueryIndexESICReturn = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='5') and status='6' and financial_year='".$financial_year."'"));
            $selectQueryIndexCompanyCompliances = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='6') and status='6' and financial_year='".$financial_year."'"));
            $selectQueryIndexPTaxQuarterly = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='7') and status='6' and financial_year='".$financial_year."'"));
            $selectQueryIndexAudit = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='8') and status='6' and financial_year='".$financial_year."'"));
            $selectQueryIndexPTaxAnnual = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='9') and status='6' and financial_year='".$financial_year."'"));
            $selectQueryIndexOthers = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='10') and status='6' and financial_year='".$financial_year."'"));
        }
        else
        {
            $selectQueryIndexGSTReguler = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='1') and status='6' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and financial_year='".$financial_year."'"));
            $selectQueryIndexGSTComposition = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='2') and status='6' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and financial_year='".$financial_year."'"));
            $selectQueryIndexIncomeTax = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='3') and status='6' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and financial_year='".$financial_year."'"));
            $selectQueryIndexPFReturn = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='4') and status='6' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and financial_year='".$financial_year."'"));
            $selectQueryIndexESICReturn = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='5') and status='6' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and financial_year='".$financial_year."'"));
            $selectQueryIndexCompanyCompliances = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='6') and status='6' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and financial_year='".$financial_year."'"));
            $selectQueryIndexPTaxQuarterly = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='7') and status='6' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and financial_year='".$financial_year."'"));
            $selectQueryIndexAudit = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='8') and status='6' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and financial_year='".$financial_year."'"));
            $selectQueryIndexPTaxAnnual = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='9') and status='6' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and financial_year='".$financial_year."'"));
            $selectQueryIndexOthers = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='10') and status='6' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and financial_year='".$financial_year."'"));
        }
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <title>Dashboard | Lenxtax</title>
        <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
        <link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
        <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
        <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/extensions/swiper.min.css">
        <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/charts/apexcharts.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/pages/knowledge-base.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/plugins/extensions/swiper.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/pages/dashboard-ecommerce.css">
        <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    </head>
    <body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
        <?php include 'base/header.php'; ?>
        <?php include 'base/menubar.php'; ?>
        <div class="app-content content">
            <div class="content-overlay"></div>
            <div class="header-navbar-shadow"></div>
            <div class="content-wrapper">
                <section id="profile-info"> 
                    <div class="row">
                        <div class="col-lg-6 col-12">
                            <div class="card text-white text-left" style="background-image: linear-gradient(30deg, #f175ed, rgba(115, 103, 240, 0.5));">
                                <div class="card-content d-flex">
                                    <div class="card-body">
                                    <?php 
                                        $selectUserProfilePic = mysqli_query($conn,"select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
                                        $rowUserProfilePic = mysqli_fetch_array($selectUserProfilePic);
                                        
                                        if($rowUserProfilePic['image_file']=="")
                                        {
                                    ?>
                                    <img src="app-assets/images/portrait/small/avatar-s-11.jpg" alt="element 01" width="175" class="float-left px-1" style="border-radius:50rem;">
                                    <?php 
                                        }
                                        else
                                        {
                                    ?>
                                    <img src="userImage/<?php echo $rowUserProfilePic['image_file'];?>" alt="element 01" width="175" class="float-left px-1" style="border-radius:50rem;">
                                    <?php
                                        }
                                    ?>
                                        <h4 class="card-title text-white mt-3"><?php echo $_SESSION['userDataLenstaxCrm']['user_full_name']; ?></h4>
                                        <p class="card-text">
                                            Employee ID : <?php echo $_SESSION['userDataLenstaxCrm']['user_id']; ?><br>
                                            Contact No. : <?php echo $rowUserProfilePic['mobile']; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-content">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <span class="badge badge-pill bg-success float-right">
                                            <?php
                                                $orgCount1 = mysqli_num_rows(mysqli_query($conn,"select * from organization_master where status='1'"));
                                                echo $orgCount1;
                                            ?>
                                            </span>
                                            Active Organization
                                        </li>
                                        <li class="list-group-item">
                                            <span class="badge badge-pill bg-success float-right">
                                            <?php
                                                $orgCount1 = mysqli_num_rows(mysqli_query($conn,"select distinct(customer_id) from organization_master where status='1'"));
                                                echo $orgCount1;
                                            ?>
                                            </span>
                                            Active Customer
                                        </li>
                                        <li class="list-group-item">
                                            <span class="badge badge-pill bg-primary float-right">
                                            <?php
                                                $countTotalAsignedService = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log"));
                                                echo $countTotalAsignedService;
                                            ?>
                                            </span>
                                            Total Service
                                        </li>
                                        <li class="list-group-item">
                                            <span class="badge badge-pill bg-warning float-right">
                                            <?php 
                                                $countPendingAsignedService = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where status not in ('6')"));
                                                echo $countPendingAsignedService;
                                            ?>      
                                            </span>
                                            Pending Services
                                        </li>
                                        <li class="list-group-item">
                                            <span class="badge badge-pill bg-success float-right">
                                            <?php 
                                                $countDoneAsignedService = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where status='6'"));
                                                echo $countDoneAsignedService;
                                            ?>      
                                            </span>
                                            Done Services
                                        </li>
                                        <li class="list-group-item">
                                            <span class="badge badge-pill bg-warning float-right">
                                            <?php 
                                                $selectMonthlyTarget = mysqli_query($conn,"select * from set_monthly_target where target_year='".date('Y')."' and target_month='".date('m')."' and user_id in (select user_id from user_table where status='ACTIVE')");
                                                $totalTargetByAdmin = 0;
                                                while($rowMonthlyTarget = mysqli_fetch_array($selectMonthlyTarget))
                                                {
                                                    $totalTargetByAdmin = $totalTargetByAdmin+$rowMonthlyTarget['target_amount_by_admin_org']+$rowMonthlyTarget['target_amount_by_admin_upcoming_org']+$rowMonthlyTarget['target_amount_by_admin_agent'];
                                                }
                                                echo number_format($totalTargetByAdmin,2,".","");
                                            ?>      
                                            </span>
                                            Total Target By Admin
                                        </li>
                                        <li class="list-group-item">
                                            <span class="badge badge-pill bg-success float-right">
                                            <?php 
                                                $totalAchivementAmountUser = 0;
                                                $selectUser = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('1000001') order by user_id asc");
                                                while($rowUser = mysqli_fetch_array($selectUser))
                                                {
                                                    $closingHandAmount = 0.00;
                                                    $selectWallet = mysqli_query($conn,"select * from wallet_details WHERE user_id='".$rowUser['user_id']."' and transaction_type='Make Payment' and collection_date between '".$firstDate."' and '".$lastDate."' order by id asc");
                                                    while($rowWallet = mysqli_fetch_assoc($selectWallet))
                                                    {
                                                        if($rowWallet['status']=="0")
                                                        {
                                                            $totalClosingHandAmount = $totalClosingHandAmount+$rowWallet['collection_amount'];
                                                            $closingHandAmount = $closingHandAmount+$rowWallet['collection_amount'];
                                                        }
                                                    }

                                                    $selectMonthlyTarget = mysqli_query($conn,"select * from set_monthly_target where user_id='".$rowUser['user_id']."' and target_year='".date("Y")."' and target_month='".date("m")."'");
                                                    $rowMonthlyTarget = mysqli_fetch_array($selectMonthlyTarget);
                                                    $totalTargetByAdmin = $totalTargetByAdmin+$rowMonthlyTarget['target_amount_by_admin_org'];

                                                    $achivementAmountUser = "0.00";
                                                    $selectInvoiceDetails = mysqli_query($conn,"select * from invoice_payment_details where received_by='".$rowUser['user_id']."' and payment_date like '".date("Y-m")."-%'");
                                                    while ($rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails)) 
                                                    {
                                                        $selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$rowInvoiceDetails['organization_id']."' and create_on<'".date("Y-m")."-06'");
                                                        if(mysqli_num_rows($selectOrganization)>0)
                                                        {
                                                            $achivementAmountUser = $achivementAmountUser+$rowInvoiceDetails['total_professional_fees'];
                                                        }
                                                    }

                                                    $selectInvoiceDetailsUpcoming = mysqli_query($conn,"select * from invoice_payment_details where received_by='".$rowUser['user_id']."' and payment_date like '".date("Y-m")."-%'");
                                                    while ($rowInvoiceDetailsUpcoming = mysqli_fetch_array($selectInvoiceDetailsUpcoming)) 
                                                    {
                                                        $selectOrganizationUpcoming = mysqli_query($conn,"select * from organization_master where organization_id='".$rowInvoiceDetailsUpcoming['organization_id']."' and create_on>'".date("Y-m")."-05'");
                                                        if(mysqli_num_rows($selectOrganizationUpcoming)>0)
                                                        {
                                                            $achivementAmountUser = $achivementAmountUser+$rowInvoiceDetailsUpcoming['total_professional_fees'];
                                                        }
                                                    }
                                                    
                                                    $selectAgentData = mysqli_query($conn,"select * from agent_data_table where user_id='".$rowUser['user_id']."' and invoice_date like '".date("Y-m")."-%'");
                                                    if(mysqli_num_rows($selectAgentData)>0)
                                                    {
                                                        while($rowAgentData = mysqli_fetch_array($selectAgentData)) 
                                                        {
                                                            $achivementAmountUser = $achivementAmountUser+$rowAgentData['income_amount'];
                                                        }
                                                    }
                                                    $totalAchivementAmountUser = $totalAchivementAmountUser+$achivementAmountUser;
                                                }
                                                echo number_format($totalAchivementAmountUser,2,".","");
                                            ?>      
                                            </span>
                                            Total Received By Employee
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="card chat-application">
                                <div class="card-header">
                                    <h4 class="card-title">Notification</h4>
                                </div>
                                <div class="chat-app-window">
                                    <div class="user-chats">
                                        <marquee direction="up" scrolldelay="100">
                                    <?php 
                                        $notificationCounter = 1;
                                        $selectNotification = mysqli_query($conn,"select * from push_notification_details where status='1' order by notification_id desc limit 0,10"); 
                                        while($rowNotification = mysqli_fetch_array($selectNotification)) 
                                        {
                                            $limitDate = "";
                                            $limitDate = date('Y-m-d', strtotime("+8 days", strtotime($rowNotification['notification_date_time'])));
                                    ?>
                                        <div class="chats">
                                            <div class="chat chat-left">
                                                <!-- <div class="chat-avatar mt-50">
                                                    <a class="avatar m-0" data-toggle="tooltip" href="#" data-placement="left" title="" data-original-title="">
                                                        <img src="app-assets/images/portrait/small/avatar-s-2.jpg" alt="avatar" height="40" width="40" />
                                                    </a>
                                                </div> -->
                                                <div class="chat-body">
                                                    <div class="chat-content">
                                                    <?php 
                                                        if(date("Y-m-d")<$limitDate)
                                                        {
                                                    ?>
                                                        <div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">New</div>
                                                    <?php 
                                                        }
                                                    ?>
                                                        <p><?php echo $notificationCounter.". ".strtolower($rowNotification['notification_title']);?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php
                                            $notificationCounter++;
                                        }
                                    ?>
                                        </marquee>
                                    </div>
                                    <div class="chat-footer">
                                        <div class="card-body d-flex pt-1">
                                            <a href="addNotification" class="btn btn-icon btn-success mr-1"><i class="feather icon-plus"></i> &nbsp;Add New</a>
                                            <a href="listNotification" class="btn btn-icon btn-primary mr-1"><i class="feather icon-navigation"></i> &nbsp;Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <section id="component-swiper-centered-slides">
                    <div class="card bg-transparent shadow-none">
                        <div class="card-content">
                            <div class="card-body">
                                <div class="swiper-centered-slides swiper-container p-1">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide rounded swiper-shadow"> 
                                            <a href="myOrganization">
                                                <i class="feather icon-activity font-large-1"></i>
                                                <div class="swiper-text pt-md-1 pt-sm-50">My Organization</div>
                                            </a>
                                        </div>
                                        <div class="swiper-slide rounded swiper-shadow"> 
                                            <a href="cashTransaction">
                                                <i class="feather icon-repeat font-large-1"></i>
                                                <div class="swiper-text pt-md-1 pt-sm-50">Cash Transaction</div>
                                            </a>
                                        </div>
                                        <div class="swiper-slide rounded swiper-shadow"> 
                                            <a href="adminApprovalReceive">
                                                <i class="feather icon-log-in font-large-1"></i>
                                                <div class="swiper-text pt-md-1 pt-sm-50">Approve Received</div>
                                            </a>
                                        </div>
                                        <div class="swiper-slide rounded swiper-shadow"> 
                                            <a href="adminApprovalPayment">
                                                <i class="feather icon-log-out font-large-1"></i>
                                                <div class="swiper-text pt-md-1 pt-sm-50">Approve Payment</div>
                                            </a>
                                        </div>
                                        <div class="swiper-slide rounded swiper-shadow"> 
                                            <a href="closingBalanceReset">
                                                <i class="feather icon-clipboard font-large-1"></i>
                                                <div class="swiper-text pt-md-1 pt-sm-50">Balance Sheet</div>
                                            </a>
                                        </div>
                                        <div class="swiper-slide rounded swiper-shadow"> 
                                            <a href="closingBalanceReset">
                                                <i class="feather icon-clipboard font-large-1"></i>
                                                <div class="swiper-text pt-md-1 pt-sm-50">Balance Sheet</div>
                                            </a>
                                        </div>
                                    </div>
                                    <!-- Add Arrows -->
                                    <div class="swiper-button-next"></div>
                                    <div class="swiper-button-prev"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <section id="dashboard-ecommerce">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="mb-0">Target List - <?php echo date("F, Y")?></h4>
                                </div>
                                <div class="card-content">
                                    <div class="table-responsive mt-1">
                                        <table class="table table-bordered mb-0">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Employee Name</th>
                                                    <th>Closing Balance<br>(This Financial Year)</th>
                                                    <th>Target Amount By You</th>
                                                    <th>Target Amount By Employee</th>
                                                    <th>Received Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody> 
                                            <?php 
                                                $totalTargetByAdmin = 0.00; 
                                                $totalTargetByUser = 0.00;
                                                $totalAchivementAmountUser = 0.00;
                                                $totalClosingHandAmount = 0.00;

                                                if(date('m')>3)
                                                {
                                                    $firstDate = date("Y")."-04-01";
                                                }
                                                else
                                                {
                                                    $year = date('Y')-1;
                                                    $firstDate = $year."-04-01";
                                                }
                                                $lastDate = date("Y-m-t");

                                                $selectUser = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('1000001') order by user_id asc");
                                                while($rowUser = mysqli_fetch_array($selectUser))
                                                {
                                                    $closingHandAmount = 0.00;
                                                    $selectWallet = mysqli_query($conn,"select * from wallet_details WHERE user_id='".$rowUser['user_id']."' and transaction_type='Make Payment' and collection_date between '".$firstDate."' and '".$lastDate."' order by id asc");
                                                    while($rowWallet = mysqli_fetch_assoc($selectWallet))
                                                    {
                                                        if($rowWallet['status']=="0")
                                                        {
                                                            $totalClosingHandAmount = $totalClosingHandAmount+$rowWallet['collection_amount'];
                                                            $closingHandAmount = $closingHandAmount+$rowWallet['collection_amount'];
                                                        }
                                                    }

                                                    $selectMonthlyTarget = mysqli_query($conn,"select * from set_monthly_target where user_id='".$rowUser['user_id']."' and target_year='".date("Y")."' and target_month='".date("m")."'");
                                                    $rowMonthlyTarget = mysqli_fetch_array($selectMonthlyTarget);
                                                    $totalTargetByAdmin = $totalTargetByAdmin+$rowMonthlyTarget['target_amount_by_admin_org'];

                                                    $achivementAmountUser = "0.00";
                                                    $selectInvoiceDetails = mysqli_query($conn,"select * from invoice_payment_details where received_by='".$rowUser['user_id']."' and payment_date like '".date("Y-m")."-%'");
                                                    while ($rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails)) 
                                                    {
                                                        $selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$rowInvoiceDetails['organization_id']."' and create_on<'".date("Y-m")."-06'");
                                                        if(mysqli_num_rows($selectOrganization)>0)
                                                        {
                                                            $achivementAmountUser = $achivementAmountUser+$rowInvoiceDetails['total_professional_fees'];
                                                        }
                                                    }

                                                    $selectInvoiceDetailsUpcoming = mysqli_query($conn,"select * from invoice_payment_details where received_by='".$rowUser['user_id']."' and payment_date like '".date("Y-m")."-%'");
                                                    while ($rowInvoiceDetailsUpcoming = mysqli_fetch_array($selectInvoiceDetailsUpcoming)) 
                                                    {
                                                        $selectOrganizationUpcoming = mysqli_query($conn,"select * from organization_master where organization_id='".$rowInvoiceDetailsUpcoming['organization_id']."' and create_on>'".date("Y-m")."-05'");
                                                        if(mysqli_num_rows($selectOrganizationUpcoming)>0)
                                                        {
                                                            $achivementAmountUser = $achivementAmountUser+$rowInvoiceDetailsUpcoming['total_professional_fees'];
                                                        }
                                                    }
                                                    
                                                    $selectAgentData = mysqli_query($conn,"select * from agent_data_table where user_id='".$rowUser['user_id']."' and invoice_date like '".date("Y-m")."-%'");
                                                    if(mysqli_num_rows($selectAgentData)>0)
                                                    {
                                                        while($rowAgentData = mysqli_fetch_array($selectAgentData)) 
                                                        {
                                                            $achivementAmountUser = $achivementAmountUser+$rowAgentData['income_amount'];
                                                        }
                                                    }
                                                    $totalAchivementAmountUser = $totalAchivementAmountUser+$achivementAmountUser;
                                            ?> 
                                                <tr>
                                                <?php
                                                    if($rowUser['image_file']=="")
                                                    {
                                                ?>
                                                    <td class="p-1">
                                                        <ul class="list-unstyled users-list m-0  d-flex align-items-center">
                                                            <li data-toggle="tooltip" data-popup="tooltip-custom" data-placement="bottom" data-original-title="<?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];?>" class="avatar pull-up">
                                                                <img class="media-object rounded-circle" src="../../../app-assets/images/portrait/small/avatar-s-11.jpg" alt="Avatar" height="30" width="30">
                                                            </li>
                                                        </ul>
                                                    </td> 
                                                <?php
                                                    }
                                                    else
                                                    {
                                                ?>
                                                    <td class="p-1">
                                                        <ul class="list-unstyled users-list m-0  d-flex align-items-center">
                                                            <li data-toggle="tooltip" data-popup="tooltip-custom" data-placement="bottom" data-original-title="<?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];?>" class="avatar pull-up">
                                                                <img class="media-object rounded-circle" src="userImage/<?php echo $rowUser['image_file'];?>" alt="Avatar" height="30" width="30">
                                                            </li>
                                                        </ul>
                                                    </td>
                                                <?php
                                                    }
                                                ?>
                                                    <td><a href="employeeLedgerDetailsPresentMonth?value=<?php echo $function->dataEncryption($rowUser['user_id']); ?>" target="_blank"><?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];?></a></td> 
                                                    <td><a href="employeeLedgerDetailsPresentMonth?value=<?php echo $function->dataEncryption($rowUser['user_id']); ?>" target="_blank"><?php echo number_format($closingHandAmount,2,".","");?></a></td> 
                                                    <td><a href="setTargetPresentMonth?id=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank" data-toggle="popover" data-content="From Organization - <?php echo $rowMonthlyTarget['target_amount_by_admin_org'];?>. From Upcoming Organization - <?php echo $rowMonthlyTarget['target_amount_by_admin_upcoming_org'];?>. From Agent - <?php echo $rowMonthlyTarget['target_amount_by_admin_agent'];?>" data-trigger="hover" data-original-title="Target Set By You"><?php echo number_format($rowMonthlyTarget['target_amount_by_admin_org']+$rowMonthlyTarget['target_amount_by_admin_upcoming_org']+$rowMonthlyTarget['target_amount_by_admin_agent'],2,".","");?></a></td>
                                                    <td><a href="setTargetPresentMonthForOrganization?id=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank" data-toggle="popover" data-content="From Organization - <?php echo $rowMonthlyTarget['target_amount_by_user_org'];?>. From Upcoming Organization - <?php echo $rowMonthlyTarget['target_amount_by_user_upcoming_org'];?>. From Agent - <?php echo $rowMonthlyTarget['target_amount_by_user_agent'];?>" data-trigger="hover" data-original-title="Target Set By Employee"><?php echo number_format($rowMonthlyTarget['target_amount_by_user_org']+$rowMonthlyTarget['target_amount_by_user_upcoming_org']+$rowMonthlyTarget['target_amount_by_user_agent'],2,".","");?></a></td>
                                                    <td><a href="reportCollectionForPreviousMonth?id=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank"><?php echo number_format($achivementAmountUser,2,".","");?></a></td>
                                                </tr>
                                            <?php
                                                } 
                                            ?>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th></th>
                                                    <th>Total </th>
                                                    <th><?php echo number_format($totalClosingHandAmount,2,".","");?></th>
                                                    <th><?php echo number_format($totalTargetByAdmin,2,".","");?></th>
                                                    <th><?php echo number_format($totalTargetByUser,2,".","");?></th>
                                                    <th><?php echo number_format($totalAchivementAmountUser,2,".","");?></th> 
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- <section id="knowledge-base-content">
                    <div class="row search-content-info">
                        <div class="col-md-4 col-sm-6 col-12 search-content">
                            <div class="card">
                                <div class="card-body text-center">
                                    <a href="page-kb-category.html">
                                        <img src="app-assets/images/pages/graphic-1.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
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
                                        <img src="app-assets/images/pages/graphic-2.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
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
                                        <img src="app-assets/images/pages/graphic-3.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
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
                                        <img src="app-assets/images/pages/graphic-4.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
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
                                        <img src="app-assets/images/pages/graphic-5.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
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
                                        <img src="app-assets/images/pages/graphic-6.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                        <h4>DEMAND GENERATION</h4>
                                        <small class="text-dark">Dragée jelly beans candy canes pudding cake wafer. Muffin croissant.</small>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </section> -->
            </div>
        </div>
        <div class="sidenav-overlay"></div>
        <div class="drag-target"></div>
        <?php include 'base/footer.php'; ?> 
        <script src="app-assets/vendors/js/vendors.min.js"></script>
        <script src="app-assets/vendors/js/extensions/swiper.min.js"></script>
        <script src="app-assets/vendors/js/charts/apexcharts.min.js"></script>
        <script src="app-assets/js/core/app-menu.js"></script>
        <script src="app-assets/js/core/app.js"></script>
        <script src="app-assets/js/scripts/components.js"></script>
        <script src="app-assets/js/scripts/pages/faq-kb.js"></script>
        <script src="app-assets/js/scripts/extensions/swiper.js"></script>
        <script src="app-assets/js/scripts/pages/app-chat.js"></script>
        <script src="app-assets/js/scripts/pages/dashboard-ecommerce.js"></script>
    </body>
</html> 
<?php
    }
?>