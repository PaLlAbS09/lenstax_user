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

       	$mainPageName = "Today's Follow Up";
		$subPageName = "Today's Follow Up";
?>	
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui"> 
		<meta name="author" content="Lenstax">
		<title><?php echo $subPageName;?> | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/datatable/datatables.min.css">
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
		<!-- <style>
		  .ajax-result {
		  position: absolute;
		  top: 60px;
		  left: 0;
		  /* transform: translate(7%, 69%); */
		  z-index: 3;
		  min-height: 125px;
		  max-height: 500px;
		  overflow-y: scroll;
		  min-width: 178px;
		  }
		  .list-group-item {
		  border: 0;
		  }
		</style> -->
		<style>
			body.glass-dark-mode .btn-secondary {
				background-color: #101622 !important;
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
				<?php include 'base/breadcrumb.php';?>
				<div class="content-body">
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12"> 
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Todays Followup Report<b class="text-info"></b></h4> 
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped dataex-html5-selectors"> 
													<thead>
														<tr>
															<th>DM Name</th>
															<th>Number Of Followup Today</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$fromDateLead = date("Y-m-d")." 00:00:00";
                                                        $date = strtotime($fromDateLead);
                                                        $toDateLead = date("Y-m-d", $date)." 23:59:59";

                                                        if($_SESSION['userDataLenstaxCrm']['user_id']=='1000001' || $_SESSION['userDataLenstaxCrm']['user_id']=='1000033' || $_SESSION['userDataLenstaxCrm']['user_id']=='1000115')
                                                        {
                                                        	$usertable=mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029','1000076','1000089','1000115','1000099','1000101')");
                                                        }
                                                        else
                                                        {
                                                        	$usertable=mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
                                            			}
                                                        while($rowusertable = mysqli_fetch_array($usertable))
                                        				{
	                                            			$fullName=$rowusertable['first_name']." ".$rowusertable['last_name'];
	                                                        
	                                                        $todaysFollowUp = mysqli_query($conn,"select * from marketing_lead_followup where upload_date_time between '".$fromDateLead."' and '".$toDateLead."' and upload_by = '".$rowusertable['user_id']."'");
	                                                        $todaysFollowUpCount = mysqli_num_rows($todaysFollowUp);
	                                                        if($todaysFollowUpCount>0)
	                                                        {
	                                                ?>
		                                				<tr>
	                                                		<th><?php echo $fullName;?></th>
	                                                		<th><a href="listMarketingFollowupDetails?id=<?php echo $function->dataEncryption($rowusertable['user_id']);?>" target="_blank"><?php echo $todaysFollowUpCount;?></a></th>
		                                                </tr>
			                                        <?php
			                                        		}
			                                        	}
			                                    	?>
	                                                </tbody>
												</table>
											</div>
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
		<script src="app-assets/vendors/js/tables/datatable/pdfmake.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/vfs_fonts.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.buttons.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/buttons.html5.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/buttons.print.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/buttons.bootstrap.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
		<script src="app-assets/js/scripts/datatables/datatable.js"></script>
	</body>
</html>
<?php
	}
?> 