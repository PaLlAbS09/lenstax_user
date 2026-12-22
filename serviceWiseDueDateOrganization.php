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
		$selectServiceMaster = mysqli_query($conn, "select * from service_master where id='".$_GET['valueIds']."'");
		$rowServiceMaster = mysqli_fetch_array($selectServiceMaster);

    	$mainPageName = "Due Date";
		$subPageName = $rowServiceMaster['service_name'];
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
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
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card"> 
									<div class="card-header">
										<h4 class="card-title"><?php echo $mainPageName." - ".$subPageName;?></h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table table-striped dataex-html5-selectors" id="user_table">
													<thead>
														<tr>
															<th>Organization Id</th>
															<th>Organization Name</th>
															<th>Customer Name</th>
															<th>Contact</th>
															<th>DM</th>
															<th>Period</th>
														</tr>
													</thead>
													<tbody> 
													<?php
														$endYear = date("Y-m-d");
														$startDate = "2022-04-01";

														if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
														{
															$selectOrganization = mysqli_query($conn,"select organization_master.organization_id,organization_master.dedicated_manager,organization_master.organization_name,organization_master.customer_id,service_subscribe.service_id,service_subscribe.service_charge_cycle,service_subscribe.created_on,service_subscribe.service_subscribe_id from organization_master join service_subscribe on organization_master.organization_id=service_subscribe.organization_id where organization_master.status='1' and service_subscribe.service_id='".$_GET['valueIds']."' ORDER BY organization_master.organization_id DESC");
														} 
														else
														{
															$selectOrganization = mysqli_query($conn,"select organization_master.organization_id,organization_master.dedicated_manager,organization_master.organization_name,organization_master.customer_id,service_subscribe.service_id,service_subscribe.service_charge_cycle,service_subscribe.created_on,service_subscribe.service_subscribe_id from organization_master join service_subscribe on organization_master.organization_id=service_subscribe.organization_id where organization_master.status='1' and service_subscribe.service_id='".$_GET['valueIds']."' and organization_master.dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."' ORDER BY organization_master.organization_id DESC");
														}
														while($rowOrganization = mysqli_fetch_assoc($selectOrganization))
														{
															$spoc_select = mysqli_query($conn, "select * from customer_master where customer_id='".$rowOrganization['customer_id']."'");
															$spoc_data = mysqli_fetch_array($spoc_select);

															$selectDM = mysqli_query($conn, "select * from user_table where user_id='".$rowOrganization['dedicated_manager']."'");
															$rowDM = mysqli_fetch_array($selectDM);

															if($rowOrganization['service_charge_cycle']=="Monthly") 
                                                    		{                                                    			
                                                        		$internalCounter = 1;
                                                        		$textValue = "";

																if($rowOrganization['created_on']>$startDate)
                                                        		{
                                                        			$limitYear = $rowOrganization['created_on'];
                                                        		}
                                                        		else
                                                        		{
                                                        			$limitYear = "2022-04-01";
                                                        		} 
                                                    			while($limitYear<$endYear)
                                                    			{
                                                    				$time = strtotime($limitYear);
																	$final = date("F, Y",$time);
																	
																	$selectServiceSubscribeLog = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id='".$rowOrganization['service_id']."' and organization_id='".$rowOrganization['organization_id']."' and for_period='".$final."'"));
																	if($selectServiceSubscribeLog==0) 
																	{
																		if($internalCounter==1)
																		{
																			$textValue = "Not Filed From - ".$final." To - ";
																		}
																	}
																	$limitYear = date("Y-m-d", strtotime("+1 month", $time));
																	$internalCounter++;
                                                    			}
                                                    			if($textValue=="")
                                                    			{
                                                    				$textValue = "Not Filed - ".$final;
                                                    			}
                                                    			else
                                                    			{
                                                    				$textValue = $textValue.$final;
                                                    			}
													?>
														<tr>
															<td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($rowOrganization['organization_id']); ?>" target="_blank"><?php echo $rowOrganization['organization_id']; ?></a></td>
															<td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($rowOrganization['organization_id']); ?>" target="_blank"><?php echo $rowOrganization['organization_name']; ?></a></td>
															<td><?php echo $spoc_data['first_name'].' '.$spoc_data['middle_name'].' '.$spoc_data['last_name']; ?></td>
															<td><?php echo $spoc_data['mobile']; ?></td>
															<td><?php echo $rowDM['first_name'].' '.$rowDM['middle_name'].' '.$rowDM['last_name']; ?></td>
															<td><?php echo $textValue;?></td>
														</tr>
													<?php
                                                    		}
                                                    		else if($rowOrganization['service_charge_cycle']=="Quaterly")
                                                    		{
                                                    			$textValue = "";
                                                    			if($rowOrganization['created_on']>$startDate)
                                                        		{
                                                        			$limitYear = $rowOrganization['created_on'];
                                                        			$limitYearArray = explode("-",$limitYear);

																	if($limitYearArray[1]=="04" || $limitYearArray[1]=="05" || $limitYearArray[1]=="06")
	                                                    			{
	                                                    				$finalDateChk = "April-June, ".$limitYearArray[0];
	                                                    				$limitYearD = $limitYearArray[0]."-07-".$rowOrganization['service_due_date'];
	                                                    			}
	                                                    			else if($limitYearArray[1]=="07" || $limitYearArray[1]=="08" || $limitYearArray[1]=="09")
	                                                    			{
	                                                    				$finalDateChk = "July-September, ".$limitYearArray[0];
	                                                    				$limitYearD = $limitYearArray[0]."-10-".$rowOrganization['service_due_date'];
	                                                    			}
	                                                    			else if($limitYearArray[1]=="10" || $limitYearArray[1]=="11" || $limitYearArray[1]=="12")
	                                                    			{
	                                                    				$finalDateChk = "October-December, ".$limitYearArray[0];
	                                                    				$dateYear = $limitYearArray[0]+1;
	                                                    				$limitYearD = $dateYear."-01-".$rowOrganization['service_due_date'];
	                                                    			}
	                                                    			else if($limitYearArray[1]=="01" || $limitYearArray[1]=="02" || $limitYearArray[1]=="03")
	                                                    			{
	                                                    				$finalDateChk = "January-March, ".$limitYearArray[0];
	                                                    				$limitYearD = $limitYearArray[0]."-04-".$rowOrganization['service_due_date'];
	                                                    			}
                                                        		}
                                                        		else
                                                        		{
                                                        			$limitYearD = "April-June, 2022";
                                                        		}
                                                        		if(date("m")=="04" || date("m")=="05" || date("m")=="06")
                                                    			{
                                                    				$finalDateChk = "April-June, ".date("Y");
                                                    				$dueDate = date("Y")."-07-".$rowOrganization['service_due_date'];
                                                    			}
                                                    			else if(date("m")=="07" || date("m")=="08" || date("m")=="09")
                                                    			{
                                                    				$finalDateChk = "July-September, ".date("Y");
                                                    				$dueDate = date("Y")."-10-".$rowOrganization['service_due_date'];
                                                    			}
                                                    			else if(date("m")=="10" || date("m")=="11" || date("m")=="12")
                                                    			{
                                                    				$finalDateChk = "October-December, ".date("Y");
                                                    				$dateYear = date("Y")+1;
                                                    				$dueDate = $dateYear."-01-".$rowOrganization['service_due_date'];
                                                    			}
                                                    			else if(date("m")=="01" || date("m")=="02" || date("m")=="03")
                                                    			{
                                                    				$finalDateChk = "January-March, ".date("Y");
                                                    				$dueDate = date("Y")."-04-".$rowOrganization['service_due_date'];
                                                    			}

                                                    			$internalCounter = 1;
                                                    			$limitDatePeriod1 = mysqli_fetch_array(mysqli_query($conn,"select period_id from period_details where cycle_id='2' and status='1' and period_details='".$limitYearD."'"));
                                                    			$limitDatePeriod2 = mysqli_fetch_array(mysqli_query($conn,"select period_id from period_details where cycle_id='2' and status='1' and period_details='".$finalDateChk."'"));

                                                    			$selectPeriod = mysqli_query($conn,"select * from period_details where cycle_id='2' and status='1' and period_id between '".$limitDatePeriod1['period_id']."' and '".$limitDatePeriod2['period_id']."' order by period_id asc");
                                                    			while($rowPeriod = mysqli_fetch_array($selectPeriod))
                                                    			{
                                                    				$selectServiceSubscribeLog = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id='".$rowOrganization['service_id']."' and organization_id='".$rowOrganization['organization_id']."' and for_period='".$rowPeriod['period_details']."'"));
                                                    				if($selectServiceSubscribeLog==0) 
																	{
																		$final = $rowPeriod['period_details'];
																		if($internalCounter==1)
																		{
																			$textValue = "Not Filed From - ".$final." To - ";
																		}
																	}
																	$internalCounter++;
                                                    			}
                                                    			if($textValue=="")
                                                    			{
                                                    				$textValue = "Not Filed - ".$final;
                                                    			}
                                                    			else
                                                    			{
                                                    				$textValue = $textValue.$final;
                                                    			}
													?>
														<tr>
															<td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($rowOrganization['organization_id']); ?>" target="_blank"><?php echo $rowOrganization['organization_id']; ?></a></td>
															<td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($rowOrganization['organization_id']); ?>" target="_blank"><?php echo $rowOrganization['organization_name']; ?></a></td>
															<td><?php echo $spoc_data['first_name'].' '.$spoc_data['middle_name'].' '.$spoc_data['last_name']; ?></td>
															<td><?php echo $spoc_data['mobile']; ?></td>
															<td><?php echo $rowDM['first_name'].' '.$rowDM['middle_name'].' '.$rowDM['last_name']; ?></td>
															<td><?php echo $textValue;?></td>
														</tr>
													<?php
                                                    		}
                                                    		else if($rowOrganization['service_charge_cycle']=="Yearly")
                                                    		{
                                                    			$textValue = "";
                                                    			$dueDate = $rowServiceMaster['service_due_date'];
                                                				$finalDateChk = "April-March, 2022-2023";
                                                				$now = time();
																$your_date = strtotime($dueDate);
																$datediff = $your_date-$now;

																$selectServiceSubscribeLog = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id='".$rowOrganization['service_id']."' and organization_id='".$rowOrganization['organization_id']."' and for_period='".$finalDateChk."'"));
																if($selectServiceSubscribeLog==0) 
																{
													?>
														<tr>
															<td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($rowOrganization['organization_id']); ?>" target="_blank"><?php echo $rowOrganization['organization_id']; ?></a></td>
															<td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($rowOrganization['organization_id']); ?>" target="_blank"><?php echo $rowOrganization['organization_name']; ?></a></td>
															<td><?php echo $spoc_data['first_name'].' '.$spoc_data['middle_name'].' '.$spoc_data['last_name']; ?></td>
															<td><?php echo $spoc_data['mobile']; ?></td>
															<td><?php echo $rowDM['first_name'].' '.$rowDM['middle_name'].' '.$rowDM['last_name']; ?></td>
															<td><?php echo $finalDateChk;?></td>
														</tr>
													<?php
                                                    			}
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
											<form action="backendFilesFolders/employeeDocumentsUpload" id="orderDocumentsUpload" method="POST" enctype="multipart/form-data">
												<input type="hidden" id="userDocuments" name="userDocuments" value="">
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
		<script>
			function updateActiveStatusEmployee(x)
			{
			    if(confirm("Want to Inactivate The Employee?"))
			    {
					var datastring="status=activeUser&userId="+x;
					$.ajax({
						url: "backendFilesFolders/updateStatusEmployee",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
							location.reload();
						}
					});
			    }
			}
			function updateInctiveStatusEmployee(x)
			{
			    if(confirm("Want to Activate The Employee?"))
			    {
					var datastring="status=inactiveUser&userId="+x;
					$.ajax({
						url: "backendFilesFolders/updateStatusEmployee",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
							location.reload();
						}
					});
			    }
			}
			function documentModal(x)
			{
				$('#exampleModalScrollable').modal('show');
				$('#userDocuments').val(x);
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
				document.getElementById("orderDocumentsUpload").submit();
			}
			function deleteUser(x)
			{
				if(confirm("Are You Sure You Want To Delete This user?"))
				{
					var datastring="selectUser="+x;
					$.ajax({
						url: "backendFilesFolders/deleteUser",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
							location.reload();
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