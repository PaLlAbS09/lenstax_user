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
		$mainPageName = "Manage Marketing Staff Incentive";
		$subPageName = "Manage Marketing Staff Incentive";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="">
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
	</head> 
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
		<?php include 'base/header.php'; ?>
		<?php include 'base/menubar.php'; ?> 
		<div class="app-content content">
			<div class="content-overlay"></div>
			<div class="header-navbar-shadow"></div>
			<div class="content-wrapper"> 
				<?php include 'base/breadcrumb.php'; ?>  
				<div class="content-header row"></div>
				<div class="content-body">
					<section id="headers">
						<div class="row" id="table-contexual">
							<div class="col-12">
								<div class="card"> 
									<div class="card-header">
										<h4 class="card-title">Incentive of Marketing Staff</h4>  
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table table-bordered mb-0">  
													<thead>
	                                                    <tr class="table-info">
	                                                        <th>Maketing Staff ID</th>
	                                                        <th>Maketing Staff Name</th>
	                                                        <th>DM Name</th>
	                                                        <th>Marketing Staff Location</th>
	                                                        <th>Online Payment Number</th>
	                                                        <th>Incentive</th>
	                                                        <th>Generate Incentive</th> 
	                                                        <th>Status</th>
	                                                    </tr> 
	                                                </thead>
													<tbody>
													<?php
														$counter = 1;  
														if($_SESSION['userDataLenstaxCrm']['user_id']=='1000001' || $_SESSION['userDataLenstaxCrm']['user_id']=='1000033' || $_SESSION['userDataLenstaxCrm']['user_id']=='1000094')
														{
															$selectEmployee = mysqli_query($conn,"select * from user_maketing_table where user_id not in ('LMS00001') and status='1' order by user_id asc"); 
														}
														else
														{
														    $selectEmployee = mysqli_query($conn,"select * from user_maketing_table where parent_id='".$_SESSION['userDataLenstaxCrm']['user_id']."' and status='1' order by user_id asc"); 

														}
														while($rowEmployee = mysqli_fetch_array($selectEmployee)) 
														{
															$full_name = $rowEmployee['full_name'];

															$selectDM = mysqli_query($conn, "select * from user_table where user_id='".$rowEmployee['parent_id']."'");
															$rowDM = mysqli_fetch_array($selectDM);
															$dmName = $rowDM['first_name']." ".$rowDM['last_name'];

															$selectIncentive = mysqli_query($conn,"select sum(amount) as incentive from marketing_incentive_table where employee_id='".$rowEmployee['user_id']."' and incentive_taken='0' and dm_approval='1'");
															$rowIncentive = mysqli_fetch_array($selectIncentive);
															if($rowIncentive['incentive']=="")
															{
																$total_incentive = "0.00";
															}
															else
															{
																$total_incentive = $rowIncentive['incentive'];  
															}
													?>
														<tr>
	                                                        <th>
	                                                        	<?php echo $rowEmployee['user_id'];?>
	                                                        	<input type="hidden" id="valueId<?php echo $counter;?>" value="<?php echo $rowEmployee['user_id'];?>"> 
                                                        	</th>
	                                                        <th><a href="marketingStaffLedgerLeadWise?id=<?php echo $function->dataEncryption($rowEmployee['user_id'])?>"><?php echo $full_name;?></a></th>
	                                                        <?php
	                                                        	$selectLocation = mysqli_query($conn,"select * from marketing_staff_location_details where location_id='".$rowEmployee['branch_id']."'");
	                                                        	$rowLocation = mysqli_fetch_array($selectLocation);
	                                                        ?>
                                                        	<th><?php echo $dmName;?></th>
                                                        	<th><?php echo $rowLocation['location_name'];?></th>
                                                        	<th><?php echo $rowEmployee['online_payment_number'];?></th>
	                                                        <th><input type="number" id="incentive<?php echo $counter;?>" value="<?php echo round($total_incentive);?>" disabled></th>
	                                                        <th><button type="button" class="btn btn-outline-info round mr-1 btn-sm" onclick="calculateSalary(<?php echo $counter; ?>);">Generate</button></th>
	                                                        <th id="tdSubmitStatus<?php echo $counter;?>">
	                                                        	<div class="chip chip-danger mr-1">
						                                            <div class="chip-body">
						                                                <div class="avatar">
						                                                    <i class="feather icon-slash"></i>
						                                                </div>
						                                                <span class="chip-text">Unlocked</span>
						                                            </div>
						                                        </div>
	                                                        </th>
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
			function calculateSalary(x)
			{
				valueId = document.getElementById("valueId"+x).value;
				incentive = document.getElementById("incentive"+x).value;

				var datastring = "status=lockSalary&userId="+valueId+"&incentive="+incentive;
				$.ajax({
						type: 'POST',
						url: 'backendFilesFolders/manageIncentiveMarketingBackend',
						data: datastring,
						success: function (result) 
						{
							// alert(result);
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Incentive Locked Successfully !!!");
								document.getElementById("tdSubmitStatus"+x).innerHTML = '<div class="chip chip-success mr-1"><div class="chip-body"><div class="avatar"><i class="feather icon-check-circle"></i></div><span class="chip-text">Locked</span></div></div>';
								location.reload();
							}
							else if(!(str1.localeCompare("3")))
							{
								alert("Error in salary status !!!");
								location.reload();
							}
							else
							{
								alert("Database error "+result+" !!!");
								return;
							}
						}
					});
			}
		</script>
		<script type="text/javascript">
		    $(document).ready(function () {
			    $('#myTable').DataTable({
			        paging: false
			    });
			});
		</script>
	</body>
</html> 
<?php
	}
?> 