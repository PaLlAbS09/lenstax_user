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
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <meta name="author" content="Lenstax">
        <title>Dashboard | Lenxtax</title>
        <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
        <link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
        <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
        <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/charts/apexcharts.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/pages/dashboard-analytics.css">
        <link rel="stylesheet" type="text/css" href="assets/css/style.css">
        <style>
            #result {
                position: absolute;
                top: -27px;
                left: 0;
                transform: translate(7%, 69%);
                z-index: 3;
                min-height: 125px;
                max-height: 500px;
                overflow-y: scroll;
                min-width: 178px;
            }
            .list-group-item {
                border: 0;
            }
            .ck-editor__main .ck-editor__editable {
                min-height: 400px;
            }
            .ck-editor__nested-editable {
                min-height: 50px !important;
            }
            figure.table table {
                width: 100%;
            }
            figure.table table p {
                width: 100%;
                margin-bottom: 0 !important;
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
                <div class="content-header row">
                    <div class="content-header-left col-md-9 col-12 mb-2">
                        <div class="row breadcrumbs-top">
                            <div class="col-12">
                                <h2 class="content-header-title float-left mb-0">Blog</h2>
                                <div class="breadcrumb-wrapper col-12">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="index">Home</a>
                                        </li>
                                        <li class="breadcrumb-item active">Blog
                                        </li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="content-header-right text-md-right col-md-3 col-12 d-md-block d-none">
                        <div class="form-group breadcrum-right">
                            <div class="dropdown">
                                <button class="btn-icon btn btn-primary btn-round btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="feather icon-settings"></i></button>
                                <div class="dropdown-menu dropdown-menu-right"><a class="dropdown-item" href="#">Chat</a><a class="dropdown-item" href="#">Email</a><a class="dropdown-item" href="#">Calendar</a></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="content-header row">
                </div>
                <div class="content-body">
                    <section id="dashboard-analytics">
                        <div class="row">
                            <div class="col-lg-3 col-md-6 col-12">
                                <div class="card">
                                    <a href="blog-catagory">
                                        <div class="card-header d-flex flex-column align-items-start pb-3">
                                            <div class="avatar bg-rgba-primary p-50 m-0">
                                                <div class="avatar-content">
                                                    <i class="feather icon-users text-primary font-medium-5"></i>
                                                </div>
                                            </div>
                                            <h2 class="text-bold-700 mt-1 mb-1">Write a Blog</h2>
                                            <p class="mb-0">Write a new Blog & publish on website</p>
                                        </div>
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-12">
                                <div class="card">
                                    <a href="blog-data-list.php">
                                        <div class="card-header d-flex flex-column align-items-start pb-3">
                                            <div class="avatar bg-rgba-warning p-50 m-0">
                                                <div class="avatar-content">
                                                    <i class="feather icon-package text-warning font-medium-5"></i>
                                                </div>
                                            </div>
                                            <h2 class="text-bold-700 mt-1 mb-1">View Blogs</h2>
                                            <p class="mb-0">Review, Edit, change status of active blogs</p>
                                        </div>
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-12">
                                <div class="card">
                                    <a href="blog-cat-ins.php">
                                        <div class="card-header d-flex flex-column align-items-start pb-3">
                                            <div class="avatar bg-rgba-warning p-50 m-0">
                                                <div class="avatar-content">
                                                    <i class="feather icon-package text-warning font-medium-5"></i>
                                                </div>
                                            </div>
                                            <h2 class="text-bold-700 mt-1 mb-1">Manage Category</h2>
                                            <p class="mb-0">Manage Active Category</p>
                                        </div>
                                    </a>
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
        <script src="app-assets/vendors/js/charts/apexcharts.min.js"></script>
        <script src="app-assets/vendors/js/extensions/tether.min.js"></script>
        <script src="app-assets/vendors/js/extensions/shepherd.min.js"></script>
        <script src="app-assets/js/core/app-menu.js"></script>
        <script src="app-assets/js/core/app.js"></script>
        <script src="app-assets/js/scripts/components.js"></script>
        <script src="app-assets/js/scripts/pages/dashboard-analytics.js"></script>
    </body>
</html>
<?php
    }
?> 