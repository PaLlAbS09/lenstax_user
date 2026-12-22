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
	                                                        <th>Notification Date</th>
	                                                        <th>Notification To</th>
	                                                        <th>Notification Title</th>
	                                                        <th>Description</th>
	                                                        <th>File Name</th>
	                                                        <th>Remarks</th>
	                                                        <th>DM Given Status</th>
                                                        <?php
                                                        	if($_SESSION['userDataLenstaxCrm']['user_role']==1)
                                                        	{
                                                        ?>
	                                                        <th>Notification Status</th>
                                                        <?php
															}
                                                        ?>
                                                        	<th>Action</th>
	                                                    </tr>
	                                                </thead> 
	                                                <tbody> 
                                                	<?php
													    $counter = 1;
													    $userId = mysqli_real_escape_string($conn, $_SESSION['userDataLenstaxCrm']['user_id']);

													    if($_SESSION['userDataLenstaxCrm']['user_role'] == 1) 
													    {
													        $result = mysqli_query($conn, "select push_notification_details.notification_id, push_notification_details.notification_date_time, push_notification_details.notification_title, push_notification_details.notification_details, push_notification_details.dm_given_status, push_notification_details.notification_file_name, GROUP_CONCAT( DISTINCT CONCAT(user_table.first_name,' ',user_table.middle_name,' ',user_table.last_name) SEPARATOR ', ') AS notify_names, push_notification_details.status FROM push_notification_details LEFT JOIN push_notification_user_status ON push_notification_user_status.notification_id = push_notification_details.notification_id LEFT JOIN user_table ON user_table.user_id = push_notification_user_status.notify_to GROUP BY push_notification_details.notification_id ORDER BY push_notification_details.notification_id DESC");
													    } 
													    else 
													    {
													        $result = mysqli_query($conn, "select push_notification_details.notification_id, push_notification_details.notification_date_time, push_notification_details.notification_title, push_notification_details.notification_details, push_notification_details.dm_given_status, push_notification_details.notification_file_name, GROUP_CONCAT( CONCAT(user_table.first_name,' ',user_table.middle_name,' ',user_table.last_name) SEPARATOR ', ') AS notify_names, push_notification_details.status FROM push_notification_details JOIN push_notification_user_status ON push_notification_user_status.notification_id = push_notification_details.notification_id JOIN user_table ON user_table.user_id = push_notification_user_status.notify_to WHERE push_notification_user_status.notify_to = '{$userId}' and push_notification_details.status='1' GROUP BY push_notification_details.notification_id ORDER BY push_notification_details.notification_id DESC");
													    }
													    while($row = mysqli_fetch_assoc($result)) 
													    {
													        $notificationDate = date("d-m-Y", strtotime($row['notification_date_time']));
													?>
													    <tr class="dark-Text">
												          	<td><?php echo $notificationDate;?></td>
												          	<td><?php echo $row['notify_names'];?></td>
												          	<td><?php echo htmlspecialchars($row['notification_title'])?><input type="hidden" id="valueId<?php echo $counter;?>" value="<?php echo $function->dataEncryption($row['notification_id'])?>"></td>
											          		<td><?php echo htmlspecialchars($row['notification_details'])?></td>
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
															<td>
																<?php
																	if(mysqli_num_rows(mysqli_query($conn,"select * from push_notification_dm_activity_log where notification_id='".$row['notification_id']."'"))>0)
																	{
																?>
																<a href="#" onclick="viewRemarks(<?php echo $row['notification_id']; ?>);">View</a>
																<?php
																	}
																	else
																	{
																		echo "No Remarks";
																	}
																?>
															</td>
															<td><?php echo htmlspecialchars($row['dm_given_status'])?></td>
															<?php
	                                                        	if($_SESSION['userDataLenstaxCrm']['user_role']==1)
	                                                        	{
	                                                        ?>
																<td>
																	<div class="custom-control custom-switch switch-lg custom-switch-success mr-2 mb-1">
						                                                <input type="checkbox" class="custom-control-input" onchange="updateStatus(<?php echo $row['notification_id'];?>);" id="customSwitch<?php echo $row['notification_id'];?>" <?php if($row['status']==1){echo "checked";}?>>
						                                                <label class="custom-control-label" for="customSwitch<?php echo $row['notification_id'];?>">
						                                                    <span class="switch-text-left">Active</span>
						                                                    <span class="switch-text-right">Inactive</span>
						                                                </label>
						                                            </div>
																</td>
	                                                        <?php
																}
	                                                        ?>
	                                                        <td class="product-action">
																<div class="btn-group">
																	<div class="dropdown">
																		<button class="btn bg-gradient-info dropdown-toggle mr-1 mb-1 waves-effect waves-light" type="button" id="dropdownMenuButton101" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
																			Action
																		</button>
																		<div class="dropdown-menu" aria-labelledby="dropdownMenuButton101" x-placement="bottom-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
																			<a class="dropdown-item" href="#" onclick="documentModal(<?php echo $row['notification_id']; ?>);">Upload Document</a>
																			<a class="dropdown-item" href="#" onClick="window.open('./notificationDocument.php?notification_id=<?php echo $function->dataEncryption($row['notification_id']); ?>','Document Upload','width=600,height=400');">View Document</a>
																			
																			<a class="dropdown-item" href="#" onclick="uploadNotificationModal(<?php echo $row['notification_id']; ?>);">Upload Status</a>
																			<?php
																				if($_SESSION['userDataLenstaxCrm']['user_id']=="1000001")
																				{
																			?>
																			<!-- <a class="dropdown-item" href="#" onclick="deleteCustomer('<?php echo $function->dataEncryption($order['customer_id']); ?>');">Delete</a> -->
																			<?php
																				}
																			?>
																		</div>
																	</div>
																</div>
																<div class="modal fade" id="exampleModalScrollable2" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
																	<div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
																		<div class="modal-content">
																			<div class="modal-header">
																				<h5 class="modal-title" id="exampleModalScrollableTitle">Upload Details</h5>
																				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																					<span aria-hidden="true">&times;</span>
																				</button>
																			</div>
																			<div class="modal-body">
																				<form action="backendFilesFolders/notificationStatusUpload" id="notificationStatusUploadForm" method="POST" enctype="multipart/form-data">
																					<div class="row">
																						<input type="hidden" id="notificationStatusUpload" name="notificationStatusUpload" value="">
																						<div class="form-group col-md-12">
																							<label>Remarks</label>
																							<textarea id="leadRemarks" name="leadRemarks" class="form-control"></textarea>
																						</div>
																						<div class="form-group col-md-6">
																							<label>Select Status</label>
																							<select class="form-control" id="statusSelect" name="statusSelect" onchange="updateNotificationStatus();">
																								<option value="">-- Select Status --</option>
																								<option value="Pending" <?php if($row['dm_given_status']=="Pending"){echo "selected";}?>>Pending</option>
																								<option value="Process" <?php if($row['dm_given_status']=="Process"){echo "selected";}?>>Process</option>
																								<option value="Positive" <?php if($row['dm_given_status']=="Positive"){echo "selected";}?>>Positive</option>
																								<option value="Negetive" <?php if($row['dm_given_status']=="Negetive"){echo "selected";}?>>Negetive</option>
																								<option value="Proceed To Customer" <?php if($row['dm_given_status']=="Proceed To Customer"){echo "selected";}?>>Proceed To Customer</option>
																							</select>
																						</div>
																						<div class="form-group col-md-6" id="orgNumber" style="display: none;">
																							<label>Organization Number</label>
																							<input type="number" id="orgNumber" name="orgNumber" class="form-control" placeholder="Organization Number">
																						</div>
																					</div>
																				</form>
																			</div>
																			<div class="modal-footer">
																				<button type="button" onclick="submitStatus();" id="submitButton" class="btn btn-primary mr-1 mb-1">Submit</button>
																				<button style="display:none;" id="loadingButton" class="btn btn-danger mb-1" type="button" disabled>
																					<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																					Loading...
																				</button>
																			</div>
																		</div>
																	</div>
																</div>
																<div class="modal fade" id="exampleModalScrollable3" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
																	<div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
																		<div class="modal-content">
																			<div class="modal-header">
																				<h5 class="modal-title" id="exampleModalScrollableTitle">Notification Log Details</h5>
																				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																					<span aria-hidden="true">&times;</span>
																				</button>
																			</div>
																			<div class="modal-body">
																				<form action="#" id="viewRemarks" method="POST" enctype="multipart/form-data">
																					<table class="table table-striped table-bordered">
																						<thead>
										                                                    <tr> 
										                                                        <th>Log ID</th>
										                                                        <th>Notification ID</th>
										                                                        <th>Remarks</th>
										                                                        <th>Organization ID</th>
										                                                        <th>Status</th>
										                                                        <th>Updated By</th>
										                                                        <th>Updated On</th>
										                                                    </tr>
										                                                </thead> 
										                                                <tbody> 
									                                                	<?php
																						    $counter = 1;
																						    // if($_SESSION['userDataLenstaxCrm']['user_role'] == 1) 
																						    // {
																						        $selectLog = mysqli_query($conn, "select * from push_notification_dm_activity_log where notification_id='".$row['notification_id']."'");
																						    // } 
																						    // else 
																						    // {
																						    //     $selectLog = mysqli_query($conn, "select * from push_notification_dm_activity_log where notification_id='".$row['notification_id']."' and created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."' and notification_id in (select notification_id push_notification_user_status)");
																						    // }
																						    while($rowLog = mysqli_fetch_assoc($selectLog)) 
																						    {	
																						    	$selectLogUser = mysqli_query($conn,"select * from user_table where user_id='".$rowLog['created_by']."'");		
																						    	$rowLogUser = mysqli_fetch_array($selectLogUser);	

																						    	$logUserName = $rowLogUser['first_name']." ".$rowLogUser['middle_name']." ".$rowLogUser['last_name'];															        
																						?>
																						    <tr>
																						    	<td><?php echo $rowLog['id'];?></td>
																						    	<td><?php echo $rowLog['notification_id'];?></td>
																						    	<td><?php echo $rowLog['remarks'];?></td>
																						    	<td><?php echo $rowLog['dm_given_status'];?></td>
																						    	<td><?php echo $rowLog['organization_id'];?></td>
																						    	<td><?php echo $logUserName;?></td>
																						    	<td><?php echo $rowLog['created_date_time'];?></td>
																						    </tr>
																						<?php
																							}
																						?>
																						</tbody>
										                                            </table>
																				</form>
																			</div>
																		</div>
																	</div>
																</div>
															</td>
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
							<div class="modal fade" id="exampleModalScrollable" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
								<div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
									<div class="modal-content">
										<div class="modal-header">
											<h5 class="modal-title" id="exampleModalScrollableTitle">Upload documents</h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">&times;</span>
											</button>
										</div>
										<div class="modal-body">
											<form action="backendFilesFolders/notificationDocumentsUpload" id="notificationDocumentUpload" method="POST" enctype="multipart/form-data">
												<input type="hidden" id="notificationDocuments" name="notificationDocuments" value="">
												<div class="row after-add-more">
													<div class="form-group col-md-4">
														<label>Document name</label>
														<input type="text" name="document_name[]" class="form-control"> 
													</div>
													<div class="form-group col-md-4">
														<label>Document</label>
														<input type="file" name="document[]" class="form-control">
													</div>
													<div class="form-group col change">
														<a class="btn btn-success add-more">+ Add More</a>
													</div>
												</div>
											</form>
										</div>
										<div class="modal-footer">
											<button type="button" onclick="submitForm();" id="submitButton" class="btn btn-primary mr-1 mb-1">Submit</button>
											<button style="display:none;" id="loadingButton" class="btn btn-danger mb-1" type="button" disabled>
												<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
												Loading...
											</button>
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
			function viewRemarks(x)
			{
				$('#exampleModalScrollable3').modal('show');
				$('#viewRemarks').val(x);
			}			
			function uploadNotificationModal(x)
			{
				$('#exampleModalScrollable2').modal('show');
				$('#notificationStatusUpload').val(x);
			}			
			function submitStatus()
			{
				document.getElementById("submitButton").style.display = "none";
				document.getElementById("loadingButton").style.display = "block";
				document.getElementById("notificationStatusUploadForm").submit();
			}
			function documentModal(x)
			{
				$('#exampleModalScrollable').modal('show');
				$('#notificationDocuments').val(x);
			}
			$('.add-more').click(function(){
				var html = $(".after-add-more").first().clone();
                $(html).find(".change").html("<a class='btn btn-danger remove'>- Remove</a>");
				$(".after-add-more").last().after(html);
			});
      
			$("body").on("click",".remove",function(){ 
				$(this).parents(".after-add-more").remove();
			});
			function submitForm()
			{
				document.getElementById("submitButton").style.display = "none";
				document.getElementById("loadingButton").style.display = "block";
				document.getElementById("notificationDocumentUpload").submit();
			}
			function updateNotificationStatus()
			{
				notificationStatus = document.getElementById("statusSelect").value;
				if(notificationStatus == 'Proceed To Customer')
				{
					document.getElementById("orgNumber").style.display = "block";
				}
				else
				{
					document.getElementById("orgNumber").style.display = "none";
				}
			}
			function updateStatus(x)
			{
				valueId = x;
				customSwitch = document.getElementById("customSwitch"+x);
				if(confirm("Are You sure You Want To Update The Status ???"))
				{
					if (customSwitch.checked == true)
					{
					    var datastring = "orderStatus=Active&valueId="+x;
				  	} 
				  	else 
				  	{
					    var datastring = "orderStatus=Inactive&valueId="+x;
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