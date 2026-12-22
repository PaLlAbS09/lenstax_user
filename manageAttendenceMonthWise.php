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
    
		// if(in_array(46, $user_roles))
		// {		
			$mainPageName = "Manage Attendence Month Wise";
			$subPageName = "Manage Attendence Month Wise";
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
        <link rel="stylesheet" type="text/css" href="app-assets/vendors/croppie/croppie.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.4/jquery.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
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
										<?php
											$previousMonthLastDate = date('t', strtotime(date('Y-m-d')."-1 month"));     
											$previousMonth = date('m', strtotime(date('Y-m-d')."-1 month"));
											$previousMonthLetter = date('F', strtotime(date('Y-m-d')."-1 month")); 

											$presentMonthLastDate = date('t', strtotime(date('Y-m-d')."-0 month")); 
											$presentMonth = date('m', strtotime(date('Y-m-d')."-0 month"));
											$presentMonthLetter = date('F', strtotime(date('Y-m-d')."-0 month"));

											$previousYear = date('Y', strtotime(date('Y-m-d')."-0 month"));
											$previousMonthLastDate = date('t', strtotime(date('Y-m-d')."-1 month"));

											$firstDate = $previousYear."-".$previousMonth."-01 00:00:00";
											$lastDate = $previousYear."-".$previousMonth."-".$previousMonthLastDate." 23:59:59";

											$firstDateWithoutTime = $previousYear."-".$presentMonth."-01";
											$lastDateWithoutTime = $previousYear."-".$presentMonth."-".$presentMonthLastDate;
										
											$firstDatePreviousMonthWithoutTime = $previousYear."-".$previousMonth."-01";
											$lastDatePreviousMonthWithoutTime = $previousYear."-".$previousMonth."-".$presentMonthLastDate;

											$totalDays = $presentMonthLastDate;
											$sundaysCount = 0;
											for ($i = 1; $i <= $totalDays; $i++) 
											{
											    $date = date($previousYear."-".$presentMonth."-".$i); // Construct the date
											    if (date('w', strtotime($date)) == 0) { // Check if it's Sunday (0 = Sunday)
											        $totalSundays++;
											    }
											}
											$totalWorkingDays = $totalDays - $totalSundays;
										?> 
										<h4 class="card-title">Attendence - <?php echo $presentMonthLetter.", ".$previousYear;?></h4>
										<!-- <h4 class="card-title">Salary - <?php echo $previousMonthLetter.", ".$previousYear;?></h4> -->
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table table-bordered mb-0">  
													<thead>
	                                                    <tr class="table-info">
	                                                        <th>Employee ID</th>
	                                                        <th>Employee Name</th>
	                                                        <th>Total Working Days</th>
	                                                        <th>Attendence Count</th>
	                                                        <th>Work Day Balance</th>
	                                                    </tr> 
	                                                </thead>
													<tbody>
													<?php
														$counter = 1;  
														if($_SESSION['userDataLenstaxCrm']['user_id']=='1000001') 
														{
															$selectEmployee = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029') order by first_name asc"); 
														}
														else
														{
															$selectEmployee = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'"); 
														}
														while($rowEmployee = mysqli_fetch_array($selectEmployee)) 
														{
															$full_name = $rowEmployee['first_name']." ".$rowEmployee['middle_name']." ".$rowEmployee['last_name'];

															$countAttendence = mysqli_num_rows(mysqli_query($conn, "select * from user_attendance_details where user_id='".$rowEmployee['user_id']."' and attendence_date between '".$firstDateWithoutTime."' and '".$lastDateWithoutTime."'"));
															
													?>
														<tr>
															<th>
	                                                        	<?php echo $rowEmployee['user_id'];?>  
	                                                        </th>
	                                                        <th><b style="color: #ea5455;"><?php echo $full_name;?></b></th>
	                                                        <th><b style="color: #ea5455;"><?php echo $totalWorkingDays;?></b></th>
	                                                        <th><b style="color: #28c76f;"><?php echo $countAttendence;?></b></th>
	                                                        <th><b style="color: #28c76f;"><?php echo ($countAttendence-$totalWorkingDays);?></b></th>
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
		// }
		// else
		// {
		// 	echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		// }
	}
	
?>