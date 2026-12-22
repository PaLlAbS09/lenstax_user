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
       	$mainPageName = "Manage Marketing Staff Ledger";
		$subPageName = "Manage Marketing Staff Ledger";

		$userId = $function->dataDecryption($_GET['id']);

		$selectMarketingUser = mysqli_query($conn,"select * from user_maketing_table where user_id='".$userId."'");	
		$rowMarketingUser = mysqli_fetch_array($selectMarketingUser);	

    	$userName = $rowMarketingUser['full_name'];
?>	
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Marketing Staff Ledger | Lenstax</title>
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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css" />
		<style>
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
				<div class="content-body">
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12"> 
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Ledger of Marketing Staff of <b class="text-info"><?php echo strtoupper($userName);?></b></h4> 
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped dataex-html5-selectors"> 
													<thead>
														<tr>
															<th>Staff Id</th>
															<th>Staff Name</th>
															<th>Staff Contact Number</th>
															<th>Staff Location</th>
															<th>Total Number of Lead</th>
															<th>Total Number of DM Approved Lead</th>
															<th>Total Number of Unpaid Lead</th>
														</tr>
													</thead>
													<tbody>
													<?php 
	                                        			$numberDmApprovedData = mysqli_num_rows(mysqli_query($conn,"select * from marketing_details_data where added_by='".$rowMarketingUser['user_id']."' and dm_approval='1'"));

	                                        			$selectMarketingData = mysqli_query($conn,"select * from marketing_details_data where added_by='".$rowMarketingUser['user_id']."'");
	                                        			$numberMarketingData = mysqli_num_rows($selectMarketingData);
	                                        			
	                                        			$numberIncentiveData = mysqli_num_rows(mysqli_query($conn,"select * from marketing_incentive_table where employee_id='".$rowMarketingUser['user_id']."' and incentive_taken='0'"));
	                                        		?>
		                                				<tr>
		                                                	<th><?php echo $userId;?></th>
		                                                	<th><a href="marketingStaffTotalLedger?userId=<?php echo $function->dataEncryption($rowMarketingUser['user_id'])?>"><?php echo $rowMarketingUser['full_name'];?></a></th>	
		                                                	<!-- <th><?php echo $rowMarketingUser['full_name'];?></th>	 -->
		                                                	<th><?php echo $rowMarketingUser['mobile'];?></th>  
		                                                <?php
		                                                	$selectStaffLocation = mysqli_query($conn,"select * from marketing_staff_location_details where location_id='".$rowMarketingUser['branch_id']."'");
		                                                	$rowStaffLocation = mysqli_fetch_array($selectStaffLocation);
		                                                ?>                                              	
		                                                	<th><?php echo $rowStaffLocation['location_name'];?></th>                                                	
		                                                	<th><?php echo $numberMarketingData;?></th>                                                	
		                                                	<th><?php echo $numberDmApprovedData;?></th>                                                	
		                                                	<th><?php echo $numberIncentiveData;?></th>                                                	
			                                            </tr>
			                                        <?php
			                                        	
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
		<script>
			function submitDate()
			{
				document.getElementById("submitButton").style.display = "none";
				
				marketingStaffID=document.getElementById("marketingStaffID").value;
				fromDate=document.getElementById("fromDate").value;
				toDate=document.getElementById("toDate").value;
				
				if(marketingStaffID=="")
				{
					alert("Please Select Marketing Staff Before Submit!!"); 
					document.getElementById("submitButton").style.display = "block";
					return;
				}
				else
				{
					document.getElementById("formId").submit();
				}
			} 
		</script>
	</body>
</html>
<?php
	}
?>