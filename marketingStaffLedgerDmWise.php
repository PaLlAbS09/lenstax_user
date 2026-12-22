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

		$staffDetails = mysqli_query($conn, "select * from user_table where user_id='".$userId."'");
    	$rowStaffDetails = mysqli_fetch_array($staffDetails);
    	$userName = $rowStaffDetails['first_name']." ".$rowStaffDetails['last_name'];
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
															<th>Date</th>
															<th>Lead Id</th>
															<th>Marketing Partner Name</th>
															<th>Marketing Staff Location</th>
															<th>Customer Name</th>
															<th>Business Name</th>
															<th>Address</th>
															<th>DM Approve</th>
															<th>Paid Incentive Amount</th>
															<th>Due Incentive Amount</th>
															<th>Incentive Status</th>
														</tr>
													</thead>
													<tbody>
													<?php 
	                                        			$marketingStaffID = $userId;
		                                        		$totalPaidIncentiveAmount = 0;
		                                        		$totalDueIncentiveAmount = 0;

		                                        		$selectMarketingStaff = mysqli_query($conn,"select user_id from user_maketing_table where parent_id='".$userId."'");
		                                        		while($rowMarketingStaff = mysqli_fetch_array($selectMarketingStaff))
		                                        		{
		                                        			$marketingStaffID = $rowMarketingStaff['user_id'];
			                                        		
			                                        		$selectMarketingLeadDetails = mysqli_query($conn,"select * from marketing_details_data where added_by = '".$marketingStaffID."'");
			                                        		while($rowMarketingLeadDetails = mysqli_fetch_array($selectMarketingLeadDetails))
			                                        		{
			                                        			$selectIncentive = mysqli_query($conn,"select * from marketing_incentive_table where lead_id='".$rowMarketingLeadDetails['id']."'");
			                                        			$rowIncentive = mysqli_fetch_array($selectIncentive);

			                                        			$selectPaidIncentive = mysqli_query($conn,"select * from marketing_incentive_table where lead_id='".$rowMarketingLeadDetails['id']."' and incentive_taken='1'");
			                                        			$rowPaidIncentive = mysqli_fetch_array($selectPaidIncentive);

			                                        			$selectDueIncentive = mysqli_query($conn,"select * from marketing_incentive_table where lead_id='".$rowMarketingLeadDetails['id']."' and incentive_taken='0'");
			                                        			$rowDueIncentive = mysqli_fetch_array($selectDueIncentive);

			                                        			$totalPaidIncentiveAmount = $totalPaidIncentiveAmount+$rowPaidIncentive['amount'];
			                                        			$totalDueIncentiveAmount = $totalDueIncentiveAmount+$rowDueIncentive['amount'];
		                                        		
		                                			?>
			                                				<tr>
			                                                	<th><?php echo $rowMarketingLeadDetails['added_date_time'];?></th> 
			                                                	<th><?php echo $rowMarketingLeadDetails['id'];?></th>	
			                                                	<?php
			                                                		$selectUserName = mysqli_query($conn,"select * from user_maketing_table where user_id='".$marketingStaffID."'");
			                                                		$rowUserName = mysqli_fetch_array($selectUserName);

			                                                		$selectDM = mysqli_query($conn,"select * from user_table where user_id='".$rowUserName['parent_id']."'");
			                                                		$rowDM = mysqli_fetch_array($selectDM);
			                                                		$full_name_dm = $rowDM['first_name']." ". $rowDM['last_name'];

			                                                		$selectBranch = mysqli_query($conn,"select * from marketing_staff_location_details where location_id ='".$rowUserName['branch_id']."'");
			                                                		$rowBranch = mysqli_fetch_array($selectBranch);
			                                                	?>	
			                                                	<th><?php echo $rowUserName['full_name'];?></th>	                                                	
			                                                	<th><?php echo $rowBranch['location_name'];?></th>	                                                	
			                                                	<th><?php echo $rowMarketingLeadDetails['customer_name'];?></th>	                                                	
			                                                	<th><?php echo $rowMarketingLeadDetails['business_name'];?></th>	                                                	
			                                                	<th><?php echo $rowMarketingLeadDetails['address'];?></th>	
			                                                	<th>
			                                                		<?php 
			                                                			if($rowMarketingLeadDetails['dm_approval']==0)
			                                                			{
			                                                				echo "Pending";
			                                                			}
			                                                			else if($rowMarketingLeadDetails['dm_approval']==1)
			                                                			{
			                                                				echo "Approved";
			                                                			}
			                                                			else
			                                                			{
			                                                				echo "Declined";
			                                                			}
			                                                		?>			                                                			
			                                                	</th>                                                	
			                                                	<th><?php echo number_format($rowPaidIncentive['amount'],2);?></th>	                                                	
			                                                	<th><?php echo number_format($rowDueIncentive['amount'],2);?></th>	                                                	
			                                                	<th>
			                                                		<?php 
			                                                			if($rowIncentive['incentive_taken']==1)
			                                                			{
			                                                				echo "Paid";
			                                                			}
			                                                			else
			                                                			{
			                                                				echo "Due";
			                                                			}
			                                                		?>			                                                			
			                                                	</th>	                                                	
				                                            </tr>
			                                        <?php
			                                        		}
			                                    		}
			                                    	?>
	                                                </tbody>
	                                                <tfoot>
														<tr class="table-dark">
															<td></td>
															<td></td>
															<td></td>
															<td></td>
															<td></td>
															<td></td>
															<td></td>
															<td>Total</td>
															<td>Paid:-   <?php echo number_format($totalPaidIncentiveAmount,2);?></td>
															<td>Due:-   <?php echo number_format($totalDueIncentiveAmount,2);?></td>
															<td></td>
														</tr>
													</tfoot>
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