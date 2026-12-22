<?php
ob_start();
session_start();
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
} else {
    include 'base/databaseConnection.php';
    if (in_array(32, $user_roles)) {
        $mainPageName = "Manage Organization";
        $subPageName = "My Organization";
        ?>
        <!DOCTYPE html>
        <html class="loading" lang="en" data-textdirection="ltr">

        <head>
            <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
            <title>Manage Organization | Lenxtax</title>
            <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
            <link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
            <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
            <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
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
            <style>
                .search-content .card {
                    border: none;
                    border-radius: 1.5rem;
                    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
                    overflow: hidden;
                    position: relative;
                    background-color: #fff;
                    height: 100%;
                    min-height: 320px;
                    display: flex;
                    flex-direction: column;
                    width: 100%;
                }

                .search-content .card::after {
                    content: "";
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: linear-gradient(90deg, #7367F0, #CE9FFC);
                    z-index: 0;
                }

                .search-content:nth-child(2) .card::after {
                    background: linear-gradient(90deg, #28C76F, #81FBB8);
                }

                .search-content:nth-child(3) .card::after {
                    background: linear-gradient(90deg, #EA5455, #FEB692);
                }

                .search-content:nth-child(4) .card::after {
                    background: linear-gradient(90deg, #FF9F43, #F6D365);
                }

                .search-content .card:hover {
                    transform: translateY(-10px);
                    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
                }

                .search-content .card-body {
                    position: relative;
                    z-index: 1;
                    display: flex;
                    flex-direction: column;
                    justify-content: center;
                    flex: 1;
                }

                .search-content img {
                    transition: transform 0.4s ease;
                    filter: drop-shadow(0 8px 10px rgba(0, 0, 0, 0.1));
                }

                .search-content .card:hover img {
                    transform: scale(1.15) rotate(-5deg);
                }

                .search-content h4 {
                    font-weight: 800;
                    font-size: 1.4rem;
                    letter-spacing: 0.5px;
                    margin-top: 1rem;
                }

                .search-content small {
                    font-size: 1.2rem;
                    font-weight: 700;
                }

                body.glass-dark-mode .search-content small {
                    color: #fff !important;
                }

                /* Dark Mode Compatibility */
                body.glass-dark-mode .search-content .card {
                    background-color: rgba(30, 41, 59, 0.6) !important;
                }

                body.glass-dark-mode .search-content .card:hover {
                    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4) !important;
                }
            </style>
        </head>

        <body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click"
            data-menu="vertical-menu-modern" data-col="2-columns">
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
                                <div class="col-md-3 col-sm-6 col-12 search-content mb-2 d-flex">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <a href="myOrganization">
                                                <img src="app-assets/images/pages/graphic-1.png" class="mx-auto mb-2"
                                                    width="120" alt="knowledge-base-image">
                                                <h4>My Organization</h4>
                                                <small class="text-dark">The organization where you are DM.<br>(আপনি যে সংস্থার DM)</small>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 col-12 search-content mb-2 d-flex">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <a href="myOrganizationRM">
                                                <img src="app-assets/images/pages/graphic-2.png" class="mx-auto mb-2"
                                                    width="120" alt="knowledge-base-image">
                                                <h4>My Organization</h4>
                                                <small class="text-dark">The organization where you are RM.<br>(আপনি যে সংস্থার RM)</small>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 col-12 search-content mb-2 d-flex">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <a href="myUpcomingOrganization">
                                                <img src="app-assets/images/pages/graphic-5.png" class="mx-auto mb-2"
                                                    width="120" alt="knowledge-base-image">
                                                <h4>My Upcoming Organization</h4>
                                                <small class="text-dark">The upcoming organization list.<br>(আগামী সংস্থার তালিকা)</small>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 col-12 search-content mb-2 d-flex">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <a href="pendingOrder">
                                                <img src="app-assets/images/pages/graphic-3.png" class="mx-auto mb-2"
                                                    width="120" alt="knowledge-base-image">
                                                <?php
                                                if ($_SESSION['userDataLenstaxCrm']['user_role'] == "1") {
                                                    $selectPendingOrder = mysqli_num_rows(mysqli_query($conn, "select * from order_product_details where status not in ('6')"));
                                                } else {
                                                    $selectPendingOrder = mysqli_num_rows(mysqli_query($conn, "select * from order_product_details where assign_to='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' and status not in ('6')"));
                                                }
                                                if ($selectPendingOrder > 0) {
                                                    ?>
                                                    <h4>Pending Order<span class="badge badge badge-danger badge-pill"
                                                            style="font-size: 12px;"><?php echo $selectPendingOrder; ?></span></h4>
                                                    <?php
                                                } else {
                                                    ?>
                                                    <h4>Pending Order<span class="badge badge badge-danger badge-pill"
                                                            style="font-size: 12px;">0</span></h4>
                                                    <?php
                                                }
                                                ?>
                                                <small class="text-dark">Here you can get the pending orders which is assign by others.<br>(এখানে অন্যদের থেকে আসা পেন্ডিং অর্ডারগুলো দেখা যাবে)</small>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 col-12 search-content mb-2 d-flex">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <a href="pendingService">
                                                <img src="app-assets/images/pages/graphic-4.png" class="mx-auto mb-2"
                                                    width="120" alt="knowledge-base-image">
                                                <?php
                                                if ($_SESSION['userDataLenstaxCrm']['user_role'] == "1") {
                                                    $selectPendingService = mysqli_num_rows(mysqli_query($conn, "select * from service_subscribe_log where status not in ('6')"));
                                                } else {
                                                    $selectPendingService = mysqli_num_rows(mysqli_query($conn, "select * from service_subscribe_log where assign_to='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' and status not in ('6')"));
                                                }
                                                if ($selectPendingService > 0) {
                                                    ?>
                                                    <h4>Pending Service<span class="badge badge badge-danger badge-pill"
                                                            style="font-size: 12px;"><?php echo $selectPendingService; ?></span></h4>
                                                    <?php
                                                } else {
                                                    ?>
                                                    <h4>Pending Service<span class="badge badge badge-danger badge-pill"
                                                            style="font-size: 12px;">0</span></h4>
                                                    <?php
                                                }
                                                ?>
                                                <small class="text-dark">Here you can get the pending services which is assign by others.<br>(এখানে অন্যদের থেকে আসা পেন্ডিং সার্ভিসগুলো দেখা যাবে)</small>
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
    } else {
        echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
    }
}
?>