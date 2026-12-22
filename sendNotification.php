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
		$subjectValue = "";
		if(isset($_GET['subject']) && $_GET['subject']!="")
		{
			$subjectValue = $function->dataDecryption($_GET['subject']);
		}
		else
		{
			$subjectValue = "ALL";
		}
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Add New Push Notification | Lenstax</title>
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
	    <link rel="stylesheet" type="text/css" href="app-assets/css/pages/app-todo.css">
	    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
	</head>
	<body class="vertical-layout vertical-menu-modern content-left-sidebar todo-application navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="content-left-sidebar">
    	<?php include 'base/header.php'; ?>
    	<?php include 'base/menubar.php'; ?>
	    <!-- BEGIN: Content-->
	    <div class="app-content content">
	        <div class="content-overlay"></div>
	        <div class="header-navbar-shadow"></div>
	        <div class="content-area-wrapper">
	            <div class="sidebar-left">
	                <div class="sidebar">
	                    <div class="sidebar-content todo-sidebar d-flex">
	                        <span class="sidebar-close-icon">
	                            <i class="feather icon-x"></i>
	                        </span>
	                        <div class="todo-app-menu">
	                            <div class="form-group text-center add-task">
	                                <button type="button" class="btn btn-primary btn-block my-1" data-toggle="modal" data-target="#addTaskModal">Add Notification</button>
	                            </div>
	                            <div class="sidebar-menu-list">
	                                <div class="list-group list-group-filters font-medium-1">
	                                    <a href="sendNotification?subject=<?php echo $function->dataEncryption("ALL");?>" class="list-group-item list-group-item-action border-0 pt-0 <?php if($subjectValue=="ALL"){echo "active";}?>">
	                                        <i class="font-medium-5 feather icon-mail mr-50"></i> All
	                                    </a>
	                                </div>
	                                <hr>
	                                <h5 class="mt-2 mb-1 pt-25">Filters</h5>
	                                <div class="list-group list-group-filters font-medium-1">
	                                    <a href="sendNotification?subject=<?php echo $function->dataEncryption("Starred");?>" class="list-group-item list-group-item-action border-0 <?php if($subjectValue=="Starred"){echo "active";}?>"><i class="font-medium-5 feather icon-star mr-50"></i> Starred</a>
	                                    <a href="sendNotification?subject=<?php echo $function->dataEncryption("Important");?>" class="list-group-item list-group-item-action border-0 <?php if($subjectValue=="Important"){echo "active";}?>"><i class="font-medium-5 feather icon-info mr-50"></i> Important</a>
	                                    <a href="sendNotification?subject=<?php echo $function->dataEncryption("Read");?>" class="list-group-item list-group-item-action border-0 <?php if($subjectValue=="Read"){echo "active";}?>"><i class="font-medium-5 feather icon-check mr-50"></i> Read</a>
	                                    <a href="sendNotification?subject=<?php echo $function->dataEncryption("Unread");?>" class="list-group-item list-group-item-action border-0 <?php if($subjectValue=="Unread"){echo "active";}?>"><i class="font-medium-5 feather icon-alert-triangle mr-50"></i> Unread</a>
	                                    <a href="sendNotification?subject=<?php echo $function->dataEncryption("Trashed");?>" class="list-group-item list-group-item-action border-0 <?php if($subjectValue=="Trashed"){echo "active";}?>"><i class="font-medium-5 feather icon-trash mr-50"></i> Trashed</a>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                    <div class="modal fade" id="addTaskModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
	                            <div class="modal-content">
	                                <section class="todo-form">
	                                    <form id="form-add-todo" class="todo-input">
	                                        <div class="modal-header">
	                                            <h5 class="modal-title" id="exampleModalLabel">Add Notification</h5>
	                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	                                                <span aria-hidden="true">&times;</span>
	                                            </button>
	                                        </div>
	                                        <div class="modal-body">
	                                        	<div class="row">
													<div class="col-12">
														<div class="form-group row">
															<div class="col-md-4">
																<span>Select Users</span>
															</div>
															<div class="col-md-8">
																<div class="position-relative has-icon-left">
																	<select class="select2 form-control" id="selectUserId" multiple="multiple">
					                                                	<option value="ALL">ALL</option>
				                                                	<?php
				                                                		$selectUser = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('".$_SESSION['userDataLenstaxCrm']['user_id']."')");
				                                                		while($rowUser = mysqli_fetch_array($selectUser))
				                                                		{
				                                                	?>
				                                                        <option value="<?php echo $rowUser['user_id'];?>"><?php echo $rowUser['first_name']." ".$rowUser['last_name'];?></option>
				                                                    <?php
																		}
				                                                    ?>
				                                                    </select>
																	<div class="form-control-position">
																		<i class="feather icon-user"></i>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="col-12">
														<div class="form-group row">
															<div class="col-md-4">
																<span>Title</span>
															</div>
															<div class="col-md-8">
																<div class="position-relative has-icon-left">
																	<input type="text" class="new-todo-item-title form-control" id="notificationTitle" placeholder="Title">
																	<div class="form-control-position">
																		<i class="feather icon-edit-1"></i>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="col-12">
														<div class="form-group row">
															<div class="col-md-4">
																<span>Add Description</span>
															</div>
															<div class="col-md-8">
																<div class="position-relative has-icon-left">
																	<textarea class="new-todo-item-desc form-control" rows="3" id="notificationDescription" placeholder="Add description"></textarea>
																	<div class="form-control-position">
																		<i class="feather icon-edit-1"></i>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
	                                        </div>
	                                        <div class="modal-footer">
	                                            <fieldset class="form-group position-relative has-icon-left mb-0">
	                                            	<button type="button" class="btn bg-gradient-primary mr-1 mb-1 waves-effect waves-light" onclick="submitNotification();" id="submitButton" onclick="cashReceive();">Send Notification</button>
													<button style="display:none;" id="loadingButton" class="btn btn-danger mb-1" type="button" disabled>
														<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
														Loading...
													</button>
	                                            </fieldset>
	                                            <fieldset class="form-group position-relative has-icon-left mb-0">
	                                                <button type="button" class="btn btn-outline-light" data-dismiss="modal"><i class="feather icon-x d-block d-lg-none"></i>
	                                                    <span class="d-none d-lg-block">Cancel</span></button>
	                                            </fieldset>
	                                        </div>
	                                    </form>
	                                </section>
	                            </div>
	                        </div>
	                    </div>
	                </div>
	            </div> 
	            <div class="content-right">
	                <div class="content-wrapper">
	                    <div class="content-header row">
	                    </div>
	                    <div class="content-body">
	                        <div class="app-content-overlay"></div>
	                        <div class="todo-app-area">
	                            <div class="todo-app-list-wrapper">
	                                <div class="todo-app-list">
	                                    <div class="app-fixed-search">
	                                        <div class="sidebar-toggle d-block d-lg-none"><i class="feather icon-menu"></i></div>
	                                        <fieldset class="form-group position-relative has-icon-left m-0">
	                                            <input type="text" class="form-control" id="todo-search" placeholder="Search..">
	                                            <div class="form-control-position">
	                                                <i class="feather icon-search"></i>
	                                            </div>
	                                        </fieldset>
	                                    </div>
	                                    <div class="todo-task-list list-group">
	                                        <ul class="todo-task-list-wrapper media-list">
                                        	<?php 
                                        		$counter = 1;
                                        		if($subjectValue=="ALL")
                                        		{
                                        			$selectNotification = mysqli_query($conn,"select push_notification_details.notification_id,push_notification_details.notification_date_time,push_notification_details.notification_title,push_notification_details.notification_details,push_notification_user_status.read_status,push_notification_user_status.important_status,push_notification_user_status.starred_status from push_notification_user_status join push_notification_details on push_notification_user_status.notification_id=push_notification_details.notification_id where push_notification_user_status.notify_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and push_notification_user_status.status='1' order by push_notification_user_status.id desc");
                                        		}
                                        		else if($subjectValue=="Starred")
                                        		{
                                        			$selectNotification = mysqli_query($conn,"select push_notification_details.notification_id,push_notification_details.notification_date_time,push_notification_details.notification_title,push_notification_details.notification_details,push_notification_user_status.read_status,push_notification_user_status.important_status,push_notification_user_status.starred_status from push_notification_user_status join push_notification_details on push_notification_user_status.notification_id=push_notification_details.notification_id where push_notification_user_status.notify_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and push_notification_user_status.status='1' and push_notification_user_status.starred_status='1' order by push_notification_user_status.id desc");
                                        		}
                                        		else if($subjectValue=="Important")
                                        		{
                                        			$selectNotification = mysqli_query($conn,"select push_notification_details.notification_id,push_notification_details.notification_date_time,push_notification_details.notification_title,push_notification_details.notification_details,push_notification_user_status.read_status,push_notification_user_status.important_status,push_notification_user_status.starred_status from push_notification_user_status join push_notification_details on push_notification_user_status.notification_id=push_notification_details.notification_id where push_notification_user_status.notify_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and push_notification_user_status.status='1' and push_notification_user_status.important_status='1' order by push_notification_user_status.id desc");
                                        		}
                                        		else if($subjectValue=="Trashed")
                                        		{
                                        			$selectNotification = mysqli_query($conn,"select push_notification_details.notification_id,push_notification_details.notification_date_time,push_notification_details.notification_title,push_notification_details.notification_details,push_notification_user_status.read_status,push_notification_user_status.important_status,push_notification_user_status.starred_status from push_notification_user_status join push_notification_details on push_notification_user_status.notification_id=push_notification_details.notification_id where push_notification_user_status.notify_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and push_notification_user_status.status='0' order by push_notification_user_status.id desc");
                                        		}
                                        		else if($subjectValue=="Read")
                                        		{
                                        			$selectNotification = mysqli_query($conn,"select push_notification_details.notification_id,push_notification_details.notification_date_time,push_notification_details.notification_title,push_notification_details.notification_details,push_notification_user_status.read_status,push_notification_user_status.important_status,push_notification_user_status.starred_status from push_notification_user_status join push_notification_details on push_notification_user_status.notification_id=push_notification_details.notification_id where push_notification_user_status.notify_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and push_notification_user_status.status='1' and push_notification_user_status.read_status='1' order by push_notification_user_status.id desc");
                                        		}
                                        		else if($subjectValue=="Unread")
                                        		{
                                        			$selectNotification = mysqli_query($conn,"select push_notification_details.notification_id,push_notification_details.notification_date_time,push_notification_details.notification_title,push_notification_details.notification_details,push_notification_user_status.read_status,push_notification_user_status.important_status,push_notification_user_status.starred_status from push_notification_user_status join push_notification_details on push_notification_user_status.notification_id=push_notification_details.notification_id where push_notification_user_status.notify_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and push_notification_user_status.status='1' and push_notification_user_status.read_status='0' order by push_notification_user_status.id desc");
                                        		}
                                        		while($rowNotification = mysqli_fetch_array($selectNotification))
                                        		{
                                        	?> 
	                                            <li class="todo-item" data-toggle="modal" data-target="#editTaskModal">
	                                                <div class="todo-title-wrapper d-flex justify-content-between mb-50">
	                                                    <div class="todo-title-area d-flex align-items-center">
	                                                        <div class="title-wrapper d-flex">
	                                                            <h6 class="todo-title mt-50 mx-50"><?php echo $rowNotification['notification_title'];?></h6>
	                                                        </div>
	                                                        <div class="chip-wrapper">
	                                                            <div class="chip mb-0">
	                                                                <div class="chip-body">
	                                                                    <span class="chip-text" data-value="<?php echo $rowNotification['notification_date_time'];?>"><span class="bullet bullet-primary bullet-xs"></span> <?php echo $rowNotification['notification_date_time'];?></span>
	                                                                </div>
	                                                            </div>
	                                                        </div>
	                                                    </div>
	                                                    <div class="float-right todo-item-action d-flex">
	                                                    	<p class="notificationReadStatus" style="display:none;"><?php echo $rowNotification['read_status'];?></p>
	                                                    	<p class="notificationIdEnc0" style="display:none;"><?php echo $function->dataEncryption($rowNotification['notification_id']);?></p>
	                                                    	<input type="hidden" id="notificationIdEnc<?php echo $counter;?>" value="<?php echo $function->dataEncryption($rowNotification['notification_id']);?>">
	                                                        <button type="button" id="todoItemInfo<?php echo $counter;?>" onclick="changeColourInfo('<?php echo $counter;?>');" class="todo-item-info <?php if($rowNotification['important_status']=="1"){echo "success";}?>" style="border-top-width: 0px;border-right-width: 0px;border-bottom-width: 0px;border-left-width: 0px;"><i class="feather icon-info"></i></button>
	                                                        <button type="button" id="todoItemFavorite<?php echo $counter;?>" onclick="changeColourFavorite('<?php echo $counter;?>');" class="todo-item-favorite <?php if($rowNotification['starred_status']=="1"){echo "warning";}?>" style="border-top-width: 0px;border-right-width: 0px;border-bottom-width: 0px;border-left-width: 0px;"><i class="feather icon-star"></i></button>
	                                                        <button type="button" id="todoItemDelete<?php echo $counter;?>" onclick="changeColourDelete('<?php echo $counter;?>');" class="todo-item-delete danger" style="border-top-width: 0px;border-right-width: 0px;border-bottom-width: 0px;border-left-width: 0px;"><i class="feather icon-trash"></i></button>
	                                                    </div>
	                                                </div>
	                                                <p class="todo-desc truncate mb-0"><?php echo $rowNotification['notification_details'];?></p>
	                                            </li>
                                            <?php 
                                            		$counter++;
												}
                                            ?>
	                                        </ul>
	                                        <script>
	                                        	function changeColourInfo(x)
	                                        	{
	                                        		var notificationIdEnc = document.getElementById("notificationIdEnc"+x).value;
	                                        		
	                                        		var datastring="jobRole=UpdateInfoButton&todoTitleId="+notificationIdEnc;
	                                        		$.ajax({
											      		url: "backendFilesFolders/resetNotificationBackend",
												      	type:"post",
												      	catch:false,
												      	data:datastring,
												      	success: function(result)
												      	{
												        	result=result.trim();
												        
												        	if(!(result.localeCompare("1")))
												        	{
												          		document.getElementById("todoItemInfo"+x).className="todo-item-info success";
												        	}
													        else if(!(result.localeCompare("0")))
													        {
													          	document.getElementById("todoItemInfo"+x).className="todo-item-info";
													        }
												      	}
												    });
	                                        	}
	                                        	function changeColourFavorite(x)
	                                        	{
	                                        		var notificationIdEnc = document.getElementById("notificationIdEnc"+x).value;
	                                        		
	                                        		var datastring="jobRole=UpdateFavoriteButton&todoTitleId="+notificationIdEnc;
	                                        		$.ajax({
											      		url: "backendFilesFolders/resetNotificationBackend",
												      	type:"post",
												      	catch:false,
												      	data:datastring,
												      	success: function(result)
												      	{
												        	result=result.trim();
												        
												        	if(!(result.localeCompare("1")))
												        	{
												          		document.getElementById("todoItemFavorite"+x).className="todo-item-favorite warning";
												        	}
													        else if(!(result.localeCompare("0")))
													        {
													          	document.getElementById("todoItemFavorite"+x).className="todo-item-favorite";
													        }
												      	}
												    });
	                                        	}
	                                        	function changeColourDelete(x)
	                                        	{
	                                        		var notificationIdEnc = document.getElementById("notificationIdEnc"+x).value;
	                                        		
	                                        		var datastring="jobRole=UpdateDeleteButton&todoTitleId="+notificationIdEnc;
	                                        		$.ajax({
											      		url: "backendFilesFolders/resetNotificationBackend",
												      	type:"post",
												      	catch:false,
												      	data:datastring,
												      	success: function(result)
												      	{
												        	result=result.trim();
												        
												        	if(!(result.localeCompare("1")))
												        	{
												          		document.getElementById("todoItemDelete"+x).className="todo-item-delete warning";
												        	}
													        else if(!(result.localeCompare("0")))
													        {
													          	document.getElementById("todoItemDelete"+x).className="todo-item-delete";
													        }
												      	}
												    });
	                                        	}
	                                        </script> 
	                                        <div class="no-results">
	                                            <h5>No Items Found</h5>
	                                        </div>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                        <!-- Modal -->
	                        <div class="modal fade" id="editTaskModal" tabindex="-1" role="dialog" aria-labelledby="editTodoTask" aria-hidden="true">
	                            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-sm" role="document">
	                                <div class="modal-content">
	                                    <section class="todo-form">
	                                        <form id="form-edit-todo" class="todo-input">
	                                            <div class="modal-header">
	                                                <h5 class="modal-title" id="editTodoTask">Edit Task</h5>
	                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	                                                    <span aria-hidden="true">&times;</span>
	                                                </button>
	                                            </div>
	                                            <div class="modal-body">
	                                                <div class="todo-item-action ml-auto">
	                                                    <a class='edit-todo-item-info todo-item-info'><i class="feather icon-info"></i></a>
	                                                    <a class='edit-todo-item-favorite todo-item-favorite'><i class="feather icon-star"></i></a>
	                                                </div>
	                                                <fieldset class="form-group">
	                                                    <input type="text" class="edit-todo-item-title form-control" placeholder="Title">
	                                                </fieldset>
	                                                <fieldset class="form-group">
	                                                    <textarea class="edit-todo-item-desc form-control" rows="3" placeholder="Add description"></textarea>
	                                                </fieldset>
	                                            </div>
	                                            <div class="modal-footer">
	                                                <fieldset class="form-group position-relative has-icon-left mb-0">
	                                                    <button type="button" class="btn" data-dismiss="modal"><i class="feather icon-x d-block d-lg-none"></i>
	                                                        <span class="d-none d-lg-block">Cancel</span></button>
	                                                </fieldset>
	                                            </div>
	                                        </form>
	                                    </section>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                </div>
	            </div>
	        </div>
	    </div>
	    <!-- END: Content-->

	    <div class="sidenav-overlay"></div>
	    <div class="drag-target"></div>
	    <footer class="footer footer-static footer-light">
	        <p class="clearfix blue-grey lighten-2 mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019<a class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent,</a>All rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafted & Made with<i class="feather icon-heart pink"></i></span>
	            <button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button>
	        </p>
	    </footer>
	    <script src="app-assets/vendors/js/vendors.min.js"></script>
	    <script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
	    <script src="app-assets/js/core/app-menu.js"></script>
	    <script src="app-assets/js/core/app.js"></script>
	    <script src="app-assets/js/scripts/components.js"></script>
	    <script src="app-assets/js/scripts/pages/app-todo.js?y=<?php echo date("Ymdhis");?>"></script>
	    <script src="app-assets/js/scripts/forms/select/form-select2.js"></script>
	    <script>
	    	function submitNotification()
	    	{
	    		document.getElementById("submitButton").style.display = "none";
				document.getElementById("loadingButton").style.display = "block";

	    		notificationTitle=document.getElementById("notificationTitle").value; 
	    		notificationTitle=notificationTitle.replaceAll("&","~");
	    		notificationDescription=document.getElementById("notificationDescription").value;
	    		notificationDescription=notificationDescription.replaceAll("&","~");
	    		var selectedValues = [];    
			    $("#selectUserId :selected").each(function(){
			        selectedValues.push($(this).val()); 
			    });
			    
			    if(selectedValues=="")
			    {
			    	alert("Please Select User(s) Befor Submit...");
			    	document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
			    }
			    else if(notificationTitle=="")
			    {
			    	alert("Please Add Title Befor Submit...");
			    	document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
			    }
			    else if(notificationDescription=="")
			    {
			    	alert("Please Add Description Befor Submit...");
			    	document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
			    }
			    else
			    {
			    	var datastring="selectedValues="+selectedValues+"&notificationTitle="+notificationTitle+"&notificationDescription="+notificationDescription;
					$.ajax({
						url: "backendFilesFolders/sendNotificationBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Notification Submitted Successfully !!!");
								location.reload();
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Error In Main Table !!!");
								document.getElementById("submitButton").style.display = "block";
								document.getElementById("loadingButton").style.display = "none";
								return;
							}
							else if(!(str1.localeCompare("3")))
							{
								alert("Error In Insert Main Table !!!");
								document.getElementById("submitButton").style.display = "block";
								document.getElementById("loadingButton").style.display = "none";
								return;
							}
							else
							{
								alert("Error In Notification Submit. "+result+" !!!");
								document.getElementById("submitButton").style.display = "block";
								document.getElementById("loadingButton").style.display = "none";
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