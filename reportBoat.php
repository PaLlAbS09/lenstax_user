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
        $mainPageName = "Report Boat";
        $subPageName = "Report Boat"; 
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <title>Report Boat | Lenxtax</title>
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
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
        <style>
            .search-content .card {
                min-height: 340px;
                transition: all 0.35s ease-in-out;
                border-radius: 15px;
                box-shadow: 0 6px 12px rgba(0,0,0,0.08);
                border: none;
                overflow: hidden;
                position: relative;
                display: flex;
                flex-direction: column;
            }
            .search-content .card:hover {
                transform: translateY(-10px) scale(1.03);
                box-shadow: 0 15px 25px rgba(0,0,0,0.12);
            }
            /* Glassy Wave Effect */
            .search-content .card::after {
                content: "";
                position: absolute;
                top: -150%;
                left: -150%;
                width: 100%;
                height: 100%;
                background: linear-gradient(
                    to bottom right,
                    rgba(255, 255, 255, 0) 0%,
                    rgba(255, 255, 255, 0.1) 40%,
                    rgba(255, 255, 255, 0.4) 50%,
                    rgba(255, 255, 255, 0.1) 60%,
                    rgba(255, 255, 255, 0) 100%
                );
                transform: rotate(45deg);
                transition: all 0.7s ease-in-out;
                pointer-events: none;
            }
            .search-content .card:hover::after {
                top: 150%;
                left: 150%;
            }
            .search-content .card-body {
                flex-grow: 1;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                padding: 1rem;
            }
            .search-content .card a {
                text-decoration: none;
                color: inherit;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                height: 100%;
            }
            .search-content .card h4 {
                margin-top: 1.2rem;
                font-weight: 600;
            }
            .search-content:nth-child(6n+1) .card { background: linear-gradient(135deg, #f85b61 0%, #fad0c4 100%); }
            .search-content:nth-child(6n+2) .card { background: linear-gradient(135deg, #3984ff 0%, #c2e9fb 100%); }
            .search-content:nth-child(6n+3) .card { background: linear-gradient(135deg, #b1ff00 0%, #96e6a1 100%); }
            .search-content:nth-child(6n+4) .card { background: linear-gradient(135deg, #f64bc6 0%, #a6c1ee 100%); }
            .search-content:nth-child(6n+5) .card { background: linear-gradient(135deg, #46fd89 0%, #8fd3f4 100%); }
            .search-content:nth-child(6n+6) .card { background: linear-gradient(135deg, #ffb348 0%, #fcb69f 100%); }

            .search-content .card h4, .search-content .card small.text-dark {
                color: #3a3a3a !important;
            }
        </style>
    </head>
    <body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
        <?php include 'base/header.php'; ?>
        <?php include 'base/menubar.php'; ?>
        <div class="app-content content">
            <div class="content-overlay"></div>
            <div class="header-navbar-shadow"></div>
            <div class="content-wrapper">
                <?php include 'base/breadcrumb.php'; ?>
                <div class="content-header row"></div>
                <div class="content-body">
                    <section id="knowledge-base-content">
                        <div class="row search-content-info">
                            <div class="col-md-3 col-sm-6 col-12 search-content">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportOrganizationWise" target="_blank">
                                            <img src="app-assets/images/pages/graphic-1.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Organization Report</h4>
                                            <small class="text-dark">Here you can get the Organization Details Report.</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-12 search-content">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportServiceWiseDetails" target="_blank">
                                            <img src="app-assets/images/pages/graphic-2.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Service Status Report</h4>
                                            <small class="text-dark">Here you can the service details Organization's service.</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-12 search-content">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportNotFiledServiceOrganizationWise" target="_blank">
                                            <img src="app-assets/images/pages/graphic-3.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Service Filed Report</h4>
                                            <small class="text-dark">Here you can get all service which is Filed/Not Filed.</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-12 search-content">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportServiceWise" target="_blank">
                                            <img src="app-assets/images/pages/graphic-4.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Service Fees Report</h4>
                                            <small class="text-dark">Here you can get fees collection report service wise.</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-12 search-content">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportOrderWise" target="_blank">
                                            <img src="app-assets/images/pages/graphic-5.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Order Fees Report</h4>
                                            <small class="text-dark">Here you can get fees collection report order wise.</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-12 search-content">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportFeesCollectionWise" target="_blank">
                                            <img src="app-assets/images/pages/graphic-6.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Total Fees Collection</h4>
                                            <small class="text-dark">Here you get total fees collection report of organization.</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-12 search-content">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportFeesCollectionDetails" target="_blank">
                                            <img src="app-assets/images/pages/graphic-1.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Fees Collection</h4>
                                            <small class="text-dark">Here you can get monthly fees collection report DM wise.</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-12 search-content">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="employeeLedgerDetails" target="_blank">
                                            <img src="app-assets/images/pages/graphic-2.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Employee Ledger</h4>
                                            <small class="text-dark">Here you can get ledger report employee wise.</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-12 search-content">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportFeesCollectionBranchWise" target="_blank">
                                            <img src="app-assets/images/pages/graphic-3.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Branch Wise Report</h4>
                                            <small class="text-dark">Here you can get cash transaction report of branch.</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-12 search-content">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportPendingFees" target="_blank">
                                            <img src="app-assets/images/pages/graphic-4.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Pending Fees Report</h4>
                                            <small class="text-dark">Here you can get pending fees for collection.</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-12 search-content">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportDMPendingFees" target="_blank">
                                            <img src="app-assets/images/pages/graphic-5.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Pending Fees Report DM Wise</h4>
                                            <small class="text-dark">Here you can get pending fees for collection.</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-12 search-content">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportRMPendingFees" target="_blank">
                                            <img src="app-assets/images/pages/graphic-6.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Pending Fees Report RM Wise</h4>
                                            <small class="text-dark">Here you can get pending fees for collection.</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-12 search-content">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportFollowupDetails" target="_blank">
                                            <img src="app-assets/images/pages/graphic-5.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Followup Report</h4>
                                            <small class="text-dark">Here you can get followup report of RM.</small> 
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php
                                if($_SESSION['userDataLenstaxCrm']['user_role']!='15')
                                {
                            ?>
                            <div class="col-md-3 col-sm-6 col-12 search-content"> 
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportSalary" target="_blank">
                                            <img src="app-assets/images/pages/graphic-6.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Salary Report</h4>
                                            <small class="text-dark">Here you can get Salary Report of Employees.</small>  
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php
                                }
                            ?>
                            <div class="col-md-3 col-sm-6 col-12 search-content">  
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportIncentive" target="_blank">
                                            <img src="app-assets/images/pages/graphic-1.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Incentive Report</h4>
                                            <small class="text-dark">Here you can get Incentive Report of Employees (both DM and RM).</small> 
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-12 search-content">  
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reporttictoIncentive" target="_blank">
                                            <img src="app-assets/images/pages/graphic-1.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Ticto Incentive Report</h4>
                                            <small class="text-dark">Here you can get Incentive Report of Ticto Employees.</small> 
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php
                            if($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='7') 
                            {
                        ?>
                            <div class="col-md-3 col-sm-6 col-12 search-content"> 
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="upcomingSalaryReport" target="_blank">
                                            <img src="app-assets/images/pages/graphic-6.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Upcoming Salary Report</h4>
                                            <small class="text-dark">Here you can get Salary Report of Employees.</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-12 search-content"> 
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportNewStatusOrganization" target="_blank">
                                            <img src="app-assets/images/pages/graphic-1.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>New Organization Report</h4>
                                            <small class="text-dark">Here you can get Organization Report of New Lead Status.</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-12 search-content"> 
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportDMRMOrganization" target="_blank">
                                            <img src="app-assets/images/pages/graphic-1.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>DM & RM Organization Report</h4>
                                            <small class="text-dark">Here you can get Organization Report of RM of New Lead Status.</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-12 search-content">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportMarketLeadData" target="_blank">
                                            <img src="app-assets/images/pages/graphic-2.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Marketing Data Report</h4>
                                            <small class="text-dark">Here you can get marketing lead data report.</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="col-md-3 col-sm-6 col-12 search-content">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportDueIncentiveForAdmin" target="_blank">
                                            <img src="app-assets/images/pages/graphic-4.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Due Total Incentive Report</h4>
                                            <small class="text-dark">Here you can get Due Incentive report (both DM and RM)</small>
                                        </a>
                                    </div>
                                </div>
                            </div> -->
                        <?php
                            }
                        ?> 
                            <div class="col-md-3 col-sm-6 col-12 search-content">  
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportIncentiveRMWise" target="_blank">
                                            <img src="app-assets/images/pages/graphic-3.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Incentive Report RM wise</h4>
                                            <small class="text-dark">Here you can get Incentive Report of Relationship Manager.</small> 
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="col-md-3 col-sm-6 col-12 search-content">  
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportAttendence" target="_blank">
                                            <img src="app-assets/images/pages/graphic-4.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Month Wise Attendence Report</h4>
                                            <small class="text-dark">Here you can get Attendence Report of Every Employee.</small> 
                                        </a>
                                    </div>
                                </div>
                            </div> -->
                            <?php
                                if($_SESSION['userDataLenstaxCrm']['user_role']!='15')
                                {
                            ?>
                            <div class="col-md-3 col-sm-6 col-12 search-content">  
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportAttendence" target="_blank">
                                            <img src="app-assets/images/pages/graphic-4.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Attendence Report</h4>
                                            <small class="text-dark">Here you can get Attendence Report of Every Employee.</small> 
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php
                                }
                            ?>
                            <div class="col-md-3 col-sm-6 col-12 search-content">  
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportWorkList" target="_blank">
                                            <img src="app-assets/images/pages/graphic-5.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Work Assign Report</h4>
                                            <small class="text-dark">Here you can get Attendence Report of Every Employee.</small> 
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php
                                if($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='7' || $_SESSION['userDataLenstaxCrm']['user_role']=='15')  
                                {
                            ?>
                            <div class="col-md-3 col-sm-6 col-12 search-content">  
                                <div class="card">
                                    <div class="card-body text-center">
                                        <a href="reportWorkFromHomeSalary" target="_blank">
                                            <img src="app-assets/images/pages/WFH_Report.jpeg" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>WFH Salary Report</h4>
                                            <small class="text-dark">Here you can get Work From Home Salary Report of Every Employee.</small> 
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php
                                }
                            ?>
                        </div>
                    </section> 
                </div>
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