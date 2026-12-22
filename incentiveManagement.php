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

        $mainPageName = "Incentive Management";
        $subPageName = "Incentive Management";

            $selectIncentive = mysqli_query($conn,"select * from master_incentive_percent where id='1'");
            $rowIncentive = mysqli_fetch_array($selectIncentive);
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, Car-scalable=0, minimal-ui"> 
        <meta name="author" content="">
        <title><?php echo $subPageName;?> | Lenstax</title>
        <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
        <link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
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
        <link rel="stylesheet" type="text/css" href="assets/css/style.css"> 
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

        <script type="text/javascript">
            function updateStatus(x)
            {  
                var data = "";
                if(document.getElementById(x).value != "")
                {
                    var datastring = "data="+document.getElementById(x).value+"&value="+x+"&valueId=1";                  
                }
                else
                {
                    var datastring = "data="+""+"&value="+x+"&valueId=1";
                }
                $.ajax({
                    type: 'POST',
                    url: 'backendFilesFolders/incentiveManagementBackend',
                    data: datastring,
                    success: function (result)
                    {
                        // alert(result);
                        str1=result;
                        str1=str1.trim();

                        if(!(str1.localeCompare("1")))
                        {
                            return;
                        }
                        else if(!(str1.localeCompare("0")))
                        {
                            alert("Error in Update");
                            return;
                        }
                        else if(!(str1.localeCompare("2")))
                        {
                            return;
                        }
                        else
                        {
                            alert("Error in Insert");
                            return;
                        }
                    }
                });
            }
        </script>
    </head>
    <body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns"> 
        <?php include 'base/header.php'; ?>
        <?php include 'base/menubar.php'; ?>
        <div class="app-content content">
            <div class="content-overlay"></div>
            <div class="header-navbar-shadow"></div>
            <div class="content-wrapper">
                <?php include 'base/breadcrumb.php'; ?>  
                <div class="content-body">
                <!-- account setting page start -->
                    <section id="page-account-settings">
                        <div class="row">
                            <!-- right content section --> 
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-content">
                                        <div class="card-body">
                                            <div class="tab-content">
                                                <div role="tabpanel" class="tab-pane active" id="accountVerticalEnginePeripherals" aria-labelledby="accountPillEnginePeripherals" aria-expanded="true"> 
                                                    <form>
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <div class="controls">
                                                                        <label for="new_organization_incentive">New Organization Incentive</label>
                                                                        <input type="text" id="new_organization_incentive" name="new_organization_incentive" placeholder="New Organization Incentive" class="form-control" onchange="updateStatus('new_organization_incentive');" value="<?php echo $rowIncentive['new_organization_incentive'];?>">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <div class="controls">
                                                                        <label for="lenstax_organization_incentive">Lenstax Organization Incentive</label>
                                                                        <input type="text" id="lenstax_organization_incentive" name="lenstax_organization_incentive" placeholder="Lenstax Organization Incentive" class="form-control" onchange="updateStatus('lenstax_organization_incentive');" value="<?php echo $rowIncentive['lenstax_organization_incentive'];?>">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <div class="controls">
                                                                        <label for="rm_incentive">RM Incentie</label>
                                                                        <input type="text" id="rm_incentive" name="rm_incentive" placeholder="RM Incentie" class="form-control" onchange="updateStatus('rm_incentive');" value="<?php echo $rowIncentive['rm_incentive'];?>">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section> 
                    <section class="page-users-view">
                        <div class="row">
                            <div class="col-md-12 col-12 ">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="card-title mb-2">Incentive Percent Change Log</div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive"> 
                                            <table class="table zero-configuration" id="customer_table">
                                                <thead>
                                                    <tr class="table-primary">
                                                        <th>#</th>
                                                        <th>Date</th>
                                                        <th>Activity</th>
                                                        <th>Done By</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php
                                                    $counter = 1;
                                                    $selectIncentiveLog = mysqli_query($conn,"SELECT * FROM incentive_percent_log ORDER BY id desc");
                                                    while($rowSelectIncentive = mysqli_fetch_assoc($selectIncentiveLog))
                                                    {
                                                        $selectDoneBy = mysqli_query($conn,"select * from user_table where user_id='".$rowSelectIncentive['created_by']."'");
                                                        $rowDoneBy = mysqli_fetch_array($selectDoneBy); 
                                                ?>
                                                    <tr class="table-info">
                                                        <td><?php echo $counter;?></td>
                                                        <td><?php echo $rowSelectIncentive['created_date_time']; ?></td>
                                                        <td><?php echo htmlentities($rowSelectIncentive['log_activity']); ?></td>
                                                        <td><?php echo $rowDoneBy['first_name']." ".$rowDoneBy['middle_name']." ".$rowDoneBy['last_name']; ?></td>
                                                    </tr>
                                                <?php
                                                        $counter++;
                                                    }
                                                ?>
                                                </tbody>
                                            </table>
                                        </div>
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
        <script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
        <script src="app-assets/js/core/app-menu.js"></script>
        <script src="app-assets/js/core/app.js"></script>
        <script src="app-assets/js/scripts/components.js"></script>
        <script src="app-assets/js/scripts/forms/select/form-select2.js"></script>
    </body>
</html> 
<?php
    }
?>