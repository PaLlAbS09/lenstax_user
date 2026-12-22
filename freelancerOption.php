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
        if(in_array(32, $user_roles))
        {       
            $mainPageName = "Manage Freelancer";
            $subPageName = "Manage Freelancer"; 
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <title>Manage Freelancer | Lenxtax</title>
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
                border-radius: 1rem;
                border: none;
                transition: all 0.3s ease-in-out;
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
                overflow: hidden;
            }
            .search-content .card:hover {
                transform: translateY(-10px);
                box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
            }
            .search-content .card a {
                text-decoration: none;
                display: block;
                padding: 2rem;
            }
            .search-content .card .card-body {
                padding: 0;
            }
            .search-content .card h4 {
                font-weight: 700;
                margin-top: 1.5rem;
            }
            .search-content .card small {
                font-size: 0.9rem;
                min-height: 40px;
            }
            .search-content .card img {
                transition: transform 0.3s ease-in-out;
            }
            .search-content .card:hover img {
                transform: scale(1.1);
            }
            .card-1 { background: linear-gradient(135deg, #f6d365 0%, #fda085 100%); }
            .card-2 { background: linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%); }
            .card-3 { background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%); }
            .card-4 { background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%); }
            .card-5 { background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%); }
            .card-6 { background: linear-gradient(135deg, #d4fc79 0%, #96e6a1 100%); }
            .search-content .card[class*="card-"] h4,
            .search-content .card[class*="card-"] small {
                color: #fff !important;
                text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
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
                            <div class="col-lg-3 col-md-6 col-12 search-content">
                                <div class="card card-1">
                                    <div class="card-body text-center">
                                        <a href="freelancerPendingWork">
                                            <img src="app-assets/images/pages/graphic-1.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Assign Work</h4>
                                            <small>Here you can get the list of work assign to freelancer.</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-12 search-content">
                                <div class="card card-2">
                                    <div class="card-body text-center">
                                        <a href="freelancerAllWork">
                                            <img src="app-assets/images/pages/graphic-2.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Approve Work</h4>
                                            <small>Here you can approve the work which is assign to freelancer.</small>
                                        </a>
                                    </div>
                                </div>
                            </div> 
                            <div class="col-lg-3 col-md-6 col-12 search-content">
                                <div class="card card-3">
                                    <div class="card-body text-center">
                                        <a href="listFreelancerOption">
                                            <img src="app-assets/images/pages/graphic-3.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Cash Payment</h4>
                                            <small>Here you can pay them according to their work.</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-12 search-content">
                                <div class="card card-4">
                                    <div class="card-body text-center">
                                        <a href="ledgerFreelancer">
                                            <img src="app-assets/images/pages/graphic-4.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Ledger</h4>
                                            <small>Here you can get the ledger of all freelancer.</small>
                                        </a>
                                    </div>
                                </div>
                            </div> 
                            <div class="col-lg-3 col-md-6 col-12 search-content">
                                <div class="card card-5">
                                    <div class="card-body text-center">
                                        <a href="addFreelancer">
                                            <img src="app-assets/images/pages/graphic-1.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>Add Freelancer</h4>
                                            <small>Here you can add new freelancer.</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-12 search-content">
                                <div class="card card-6">
                                    <div class="card-body text-center">
                                        <a href="listFreelancerOption">
                                            <img src="app-assets/images/pages/graphic-2.png" class="mx-auto mb-2" width="180" alt="knowledge-base-image">
                                            <h4>List Freelancer</h4>
                                            <small>list of freelancer for edit & delete.</small>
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
        else
        {
            echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
        }
    }
?>