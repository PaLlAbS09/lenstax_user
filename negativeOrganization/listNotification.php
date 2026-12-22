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

		$mainPageName = "Send Notification";
		$subPageName = "List Notification";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>List Notification | Lenstax</title>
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
	                    <div class="row">
	                        <div class="col-12">
	                            <div class="card">
	                                <div class="card-header">
	                                    <h4 class="card-title">List Notification</h4>
	                                </div>
	                                <div class="card-content">
	                                    <div class="card-body card-dashboard">
	                                        <div class="table-responsive">
	                                            <table class="table table-striped table-bordered">
													<thead>
	                                                    <tr> 
	                                                        <th>Notification Title</th>
	                                                        <th>Description</th>
	                                                        <th>File Name</th>
                                                        <?php
                                                        	if($_SESSION['userDataLenstaxCrm']['user_role']==1)
                                                        	{
                                                        ?>
	                                                        <th>Status</th>
                                                        <?php
															}
                                                        ?>
	                                                    </tr>
	                                                </thead> 
	                                                <tbody> 
                                                	<?php
                                                		$counter = 1;
                                                		if($_SESSION['userDataLenstaxCrm']['user_role']==1)
                                                		{
                                                			$select = mysqli_query($conn,"select * from push_notification_details order by notification_id desc");
                                                		}
                                                		else
                                                		{
                                                			$select = mysqli_query($conn,"select push_notification_details.notification_id, push_notification_details.notification_date_time, push_notification_details.notification_title, push_notification_details.notification_details, push_notification_details.notification_file_name from push_notification_details left join push_notification_user_status on push_notification_user_status.notification_id=push_notification_details.notification_id where push_notification_user_status.notify_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' order by push_notification_details.notification_id desc");
                                                		}
                                                		while($row = mysqli_fetch_array($select))
                                                		{
                                        			?>
                                        				<tr>
															<td><?php echo $row['notification_title']; ?><input type="hidden" value="<?php echo $function->dataEncryption($row['notification_id']);?>" id="valueId<?php echo $counter;?>"></td>
															<td><?php echo $row['notification_details']; ?></td>
															<td>
															<?php 
																if($row['notification_file_name']=="No File")
																{
																	echo "No File";
																}
																else
																{
															?>
																<a href="notificationFile/<?php echo $row['notification_file_name']; ?>" download>View</a>
															<?php
																}
															?>
															</td>
														<?php
                                                        	if($_SESSION['userDataLenstaxCrm']['user_role']==1)
                                                        	{
                                                        ?>
															<td>
																<div class="custom-control custom-switch switch-lg custom-switch-success mr-2 mb-1">
					                                                <input type="checkbox" class="custom-control-input" onchange="updateStatus(<?php echo $counter;?>);" id="customSwitch<?php echo $counter;?>" <?php if($row['status']==1){echo "checked";}?>>
					                                                <label class="custom-control-label" for="customSwitch<?php echo $counter;?>">
					                                                    <span class="switch-text-left">Active</span>
					                                                    <span class="switch-text-right">Inactive</span>
					                                                </label>
					                                            </div>
															</td>
                                                        <?php
															}
                                                        ?>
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
			function updateStatus(x)
			{
				valueId = document.getElementById("valueId"+x).value;
				customSwitch = document.getElementById("customSwitch"+x);
				if(confirm("Are You sure You Want To Update The Status ???"))
				{
					if (customSwitch.checked == true)
					{
					    var datastring = "orderStatus=Active&valueId="+valueId;
				  	} 
				  	else 
				  	{
					    var datastring = "orderStatus=Inactive&valueId="+valueId;
				  	}
				  	$.ajax({
						type: 'POST',
						url: 'backendFilesFolders/updateNotificationStatus',
						data: datastring,
						success: function (result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Status Updated Successfully !!!");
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
			}
		</script>
	</body>
</html> 
<?php
	}
?>