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
    
		if(in_array(129, $user_roles) || $_SESSION['userDataLenstaxCrm']['user_id'] == '1000252')
		{		
			$mainPageName = "Manage Attendence";
			$subPageName = "Manage Attendence";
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
					<?php
						if(isset($_GET['attendence_date']) && !empty($_GET['attendence_date'])) {
							$selectedDate = date('Y-m-d', strtotime($_GET['attendence_date']));
						} else {
							$selectedDate = date('Y-m-d', strtotime('-1 day'));
						}
					?>
					<section id="date-selection">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Select Date</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form method="GET" action="">
												<div class="row">
													<div class="col-md-4">
														<fieldset class="form-group">
															<label for="attendence_date">Attendance Date</label>
															<input type="date" class="form-control" id="attendence_date" name="attendence_date" value="<?php echo $selectedDate; ?>">
														</fieldset>
													</div>
													<div class="col-md-2">
														<button type="submit" class="btn btn-primary" style="margin-top: 20px;">View Attendance</button>
													</div>
												</div>
											</form>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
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

											function formatTimeHM($timeString) 
											{
												// Split into hours and minutes
												list($h, $m) = explode(":", $timeString);
												$h = (int)$h;
												$m = (int)$m;

												if ($h > 0 && $m > 0) {
													return $h . " hour " . $m . " minute";
												} elseif ($h > 0) {
													return $h . " hour";
												} else {
													return $m . " minute";
												}
											}
										?> 
										<h4 class="card-title">Attendence - <b class="text-info"><?php echo date('d-m-Y', strtotime($selectedDate)); ?></b></h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table table-bordered mb-0">  
													<thead>
	                                                    <tr class="table-info">
	                                                        <th>Employee ID</th>
	                                                        <th>Employee Name</th>
	                                                        <th>Today's Date</th>
	                                                        <th>Today's Intime</th> 
	                                                        <th>Today's Outtime</th> 
	                                                        <th>Today's Workhour</th> 
	                                                        <th></th>
	                                                        <th></th>
	                                                    </tr> 
	                                                </thead>
													<tbody>
													<?php
														$counter = 1;  
														if($_SESSION['userDataLenstaxCrm']['user_id']=='1000001' || $_SESSION['userDataLenstaxCrm']['user_id'] == '1000252') 
														{
															$selectEmployee = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029','1000123') and user_roll not in ('17','18') order by first_name asc"); 
														}
														else
														{
															$selectEmployee = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."' and user_roll not in ('17','18')"); 
														}
														while($rowEmployee = mysqli_fetch_array($selectEmployee)) 
														{
															$full_name = $rowEmployee['first_name']." ".$rowEmployee['middle_name']." ".$rowEmployee['last_name'];
															$countAttendence = mysqli_num_rows(mysqli_query($conn, "select * from master_attendance_punch_details where employee_id='".$rowEmployee['user_id']."' and fetched_date between '".date("d/m/Y", strtotime($firstDateWithoutTime))."' and '".date("d/m/Y", strtotime($lastDateWithoutTime))."'"));
															
															$selectAttendenceDetails = mysqli_query($conn, "select * from master_attendance_punch_details where employee_id='".$rowEmployee['user_id']."' and fetched_date='".date("d/m/Y", strtotime($selectedDate))."'");
															$rowAttendenceDetails = mysqli_fetch_array($selectAttendenceDetails); 

															if($rowAttendenceDetails['in_time'] == "" || $rowAttendenceDetails['in_time'] == "--:--")
															{
																$intimeStatus = 'Intime Not Generated';
																$intimeClass = 'badge badge-sm badge-pill badge-danger';																	
															}
															else
															{
																$intimeStatus = 'Intime Generated';
																$intimeClass = 'badge badge-sm badge-pill badge-success';
															}
															
															if($rowAttendenceDetails['out_time'] == "" || $rowAttendenceDetails['out_time'] == "--:--")
															{
																$outtimeStatus = 'Outtime Not Generated';
																$outtimeClass = 'badge badge-sm badge-pill badge-danger';
															}
															else
															{
																$outtimeStatus = 'Outtime Generated';
																$outtimeClass = 'badge badge-sm badge-pill badge-success';
															}
													?>
														<tr>
															<th>
	                                                        	<?php echo $rowEmployee['user_id'];?>
	                                                        	<input type="hidden" id="valueId<?php echo $counter;?>" value="<?php echo $rowEmployee['user_id'];?>">  
                                                        	</th>
	                                                        <th><b style="color: #ea5455;"><?php echo $full_name;?></b></th>
	                                                        <th><input type="text" id="todayDate<?php echo $counter;?>" value="<?php echo date('d/m/Y', strtotime($selectedDate));?>" disabled></th>
	                                                        <th><input type="time" id="todayIntime<?php echo $counter;?>" onchange="putInTime('<?php echo $counter;?>');" value="<?php echo $rowAttendenceDetails['in_time'];?>" <?php echo ($_SESSION['userDataLenstaxCrm']['user_role'] == '1' || ($_SESSION['userDataLenstaxCrm']['user_id'] == '1000252' && $rowAttendenceDetails['in_time'] == "")) ? '' : 'disabled'; ?>></th>
	                                                        <th><input type="time" id="todayOuttime<?php echo $counter;?>" onchange="putOutTime('<?php echo $counter;?>');" value="<?php echo $rowAttendenceDetails['out_time'];?>" <?php echo ($_SESSION['userDataLenstaxCrm']['user_role'] == '1' || ($_SESSION['userDataLenstaxCrm']['user_id'] == '1000252' && $rowAttendenceDetails['out_time'] == "")) ? '' : 'disabled'; ?>></th>
	                                                        <th><input type="text" id="todayWorktime<?php echo $counter;?>" value="<?php echo formatTimeHM($rowAttendenceDetails['work_time']);?>" disabled></th>
	                                                        <th><div id="intimeStatus<?php echo $counter;?>" class="<?php echo $intimeClass;?>" disabled ><?php echo $intimeStatus;?></div></th>
	                                                        <th><div id="outtimeStatus<?php echo $counter;?>" class="<?php echo $outtimeClass;?>" disabled ><?php echo $outtimeStatus;?></div></th>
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
			function putInTime(x)
			{
				valueId = document.getElementById("valueId"+x).value;
				todayDate = document.getElementById("todayDate"+x).value;
				todayIntime = document.getElementById("todayIntime"+x).value;

				var datastring = "status=generateInTime&userId="+valueId+"&todayDate="+todayDate+"&todayIntime="+todayIntime;
				$.ajax({
					type: 'POST',
					url: 'backendFilesFolders/manageAttendenceBackend',
					data: datastring,
					success: function (result) 
					{
						str1=result;
						str1=str1.trim();
						
						if(!(str1.localeCompare("1")))
						{
							document.getElementById("intimeStatus"+x).className = 'badge badge-sm badge-pill badge-success';
							document.getElementById("intimeStatus"+x).innerHTML = 'Intime Generated';
						}
						else if(!(str1.localeCompare("3")))
						{
							// Row deleted, reset UI
							document.getElementById("intimeStatus"+x).className = 'badge badge-sm badge-pill badge-danger';
							document.getElementById("intimeStatus"+x).innerHTML = 'Intime Not Generated';
							document.getElementById("outtimeStatus"+x).className = 'badge badge-sm badge-pill badge-danger';
							document.getElementById("outtimeStatus"+x).innerHTML = 'Outtime Not Generated';
							document.getElementById("todayOuttime"+x).value = '';
							document.getElementById("todayWorktime"+x).value = '';
						}
						else if(!(str1.localeCompare("0")))
						{
							alert("Error in Attendence status !!!");
							location.reload();
						}
						else if(!(str1.localeCompare("2")))
						{
							alert("Time exceed for Official Intime !!!");
							location.reload();
						}
					}						
				});
			}			
			function putOutTime(x)
			{
				valueId = document.getElementById("valueId"+x).value;
				todayDate = document.getElementById("todayDate"+x).value;
				todayIntime = document.getElementById("todayIntime"+x).value;
				todayOuttime = document.getElementById("todayOuttime"+x).value;

				var datastring = "status=generateOutTime&userId="+valueId+"&todayDate="+todayDate+"&todayIntime="+todayIntime+"&todayOuttime="+todayOuttime;
				$.ajax({
					type: 'POST',
					url: 'backendFilesFolders/manageAttendenceBackend',
					data: datastring,
					success: function (result) 
					{
						var arrValue = result.split("|");
						response = arrValue[0].trim();
						workTime = arrValue[1];

						if(response == "1")
						{
							document.getElementById("outtimeStatus"+x).className = 'badge badge-sm badge-pill badge-success';
							document.getElementById("outtimeStatus"+x).innerHTML = 'Outtime Generated';
							if(workTime) {
								document.getElementById("todayWorktime"+x).value = formatTimeHMJS(workTime);
							}
						}
						else if(response == "4")
						{
							document.getElementById("outtimeStatus"+x).className = 'badge badge-sm badge-pill badge-danger';
							document.getElementById("outtimeStatus"+x).innerHTML = 'Outtime Not Generated';
							document.getElementById("todayWorktime"+x).value = '';
						}
						else if(response == "0")
						{
							alert("Error in Attendence status !!!");
							location.reload();
						}
					}						
				});
			}
			function calculateTime(x)
			{
				valueId = document.getElementById("valueId"+x).value;
				todayDate = document.getElementById("todayDate"+x).value;
				actualIntime = document.getElementById("actualIntime"+x).value;
				todayIntime = document.getElementById("todayIntime"+x).value;
				
				// Parse time strings into Date objects
			    const actualTime = parseTime(actualIntime);
			    const todayTime = parseTime(todayIntime);

			    // Calculate difference in milliseconds
			    const difference = todayTime - actualTime;

			    // Convert milliseconds to hours and minutes
			    const lateHours = Math.floor(difference / (1000 * 60 * 60));
			    const lateMinutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));

			    // Display the result
			    const lateTime = difference > 0 ? `${lateHours}h ${lateMinutes}m` : `On time`;
			    document.getElementById("lateTime" + x).value = lateTime;

			    var datastring = "status=lockAttendence&userId="+valueId+"&todayDate="+todayDate+"&actualIntime="+actualIntime+"&todayIntime="+todayIntime+"&lateTime="+lateTime;
				$.ajax({
						type: 'POST',
						url: 'backendFilesFolders/manageAttendenceBackend',
						data: datastring,
						success: function (result) 
						{
							// alert(result);
							// document.getElementById('test').value=result;
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								document.getElementById("tdSubmitStatus"+x).innerHTML = '<div class="chip chip-success mr-1"><div class="chip-body"><div class="avatar"><i class="feather icon-check-circle"></i></div><span class="chip-text">Locked</span></div></div>';
							}
							else if(!(str1.localeCompare("3")))
							{
								alert("Error in Attendence status !!!");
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
			function formatTimeHMJS(timeString) {
				if (!timeString || timeString === "") return "";
				var parts = timeString.split(":");
				if (parts.length < 2) return timeString;
				var h = parseInt(parts[0], 10);
				var m = parseInt(parts[1], 10);
				if (h > 0 && m > 0) {
					return h + " hour " + m + " minute";
				} else if (h > 0) {
					return h + " hour";
				} else {
					return m + " minute";
				}
			}
			function parseTime(timeStr) 
			{
			    const [time, modifier] = timeStr.split(' '); // Split time and AM/PM
			    let [hours, minutes] = time.split(':').map(Number);

			    if (modifier === 'PM' && hours !== 12) {
			        hours += 12; // Convert PM hours to 24-hour format
			    }
			    if (modifier === 'AM' && hours === 12) {
			        hours = 0; // Adjust midnight
			    }

			    // Create a Date object with today's date and parsed time
			    const now = new Date();
			    return new Date(now.getFullYear(), now.getMonth(), now.getDate(), hours, minutes);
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
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		}
	}
	
?>