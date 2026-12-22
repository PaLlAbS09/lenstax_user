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
                                        <a href="reportOrganizationWise">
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
                                        <a href="reportServiceWiseDetails">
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
                                        <a href="reportNotFiledServiceOrganizationWise">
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
                                        <a href="reportServiceWise">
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
                                        <a href="reportOrderWise">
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
                                        <a href="reportFeesCollectionWise">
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
                                        <a href="reportFeesCollectionDetails">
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
                                        <a href="employeeLedgerDetails">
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
                                        <a href="reportFeesCollectionBranchWise">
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
                                        <a href="reportPendingFees">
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
                                        <a href="reportFollowupDetails">
                                            <img src="app-assets/images/pages/graphic-5.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Followup Report</h4>
                                            <small class="text-dark">Here you can get followup report of RM.</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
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