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
    	if(in_array(64, $user_roles))
		{		
			$mainPageName = "Report Details";
			$subPageName = "Followup Report";
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Followup Report | Lenstax</title>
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
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Date Range</h4>
									</div> 
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="reportFollowupDetails" method="POST" enctype="multipart/form-data">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>From Date</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="date" class="form-control" name="fromDate" value="<?php echo $_POST['fromDate'] ?>">
																		<div class="form-control-position">
																			<i class="feather icon-calender"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>To Date</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="date" class="form-control" name="toDate" value="<?php echo $_POST['toDate'] ?>">
																		<div class="form-control-position">
																			<i class="feather icon-calender"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div> 	
													<div class="row">
														<div class="col-md-8 offset-md-4">
															<button type="submit" class="btn btn-primary mr-1 mb-1">Submit</button>
														</div>
													</div>
												</div>
											</form>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section> 
				<?php
					if(isset($_POST['fromDate']) && $_POST['fromDate']!="" && isset($_POST['toDate']) && $_POST['toDate']!="")
					{
				?>
					<section id="headers">
						<div class="row" id="table-contexual">
							<div class="col-12">
								<div class="card"> 
									<div class="card-header">
										<h4 class="card-title">List Organization Followup</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table table-bordered mb-0">
													<thead>
	                                                    <tr class="table-primary">
	                                                        <th>Org. ID</th>
															<th>Org. Name</th>
															<th>Customer Name</th>
															<th>Contact No</th>
															<th>Dedicated Manager</th>
															<th>Remarks</th>
															<th>Last Follow-up Date Time</th>
														<?php 
															if($_SESSION['userDataLenstaxCrm']['user_role']==1 || $_SESSION['userDataLenstaxCrm']['user_role']==7)
															{
														?>
															<th>Done By</th>
														<?php 
															}
														?>
	                                                    </tr>
	                                                </thead>
													<tbody>
													<?php
														if($_SESSION['userDataLenstaxCrm']['user_role']==1 || $_SESSION['userDataLenstaxCrm']['user_role']==7)
														{
															$selectLastUpdate = mysqli_query($conn, "select * from organization_followup_file where upload_date between '".$_POST['fromDate']."' and '".$_POST['toDate']."' order by id desc");
														}
														else
														{	
															$selectLastUpdate = mysqli_query($conn, "select * from organization_followup_file where upload_by='".$_SESSION['userDataLenstaxCrm']['user_id']."' and upload_date between '".$_POST['fromDate']."' and '".$_POST['toDate']."' order by id desc");
														}
														while($rowLastUpdate = mysqli_fetch_assoc($selectLastUpdate))
														{
															$selectOrganizationName = mysqli_query($conn, "select * from organization_master where organization_id='".$rowLastUpdate['organization_id']."'");
															$rowOrganizationName = mysqli_fetch_array($selectOrganizationName);
															$mobile = "";
															$spoc_select = mysqli_query($conn, "select * from customer_master where customer_id='".$rowOrganizationName['customer_id']."'");
															$spoc_data = mysqli_fetch_assoc($spoc_select);
															$first_name = $spoc_data['first_name'];
															$last_name = $spoc_data['last_name'];
															$middle_name = $spoc_data['middle_name'];
															$mobile = $spoc_data['mobile'];
													?>
														<tr>
															<td class="product-name"><?php echo $rowOrganizationName['organization_id'];?></td>
															<td><?php echo $rowOrganizationName['organization_name'];?></td>
															<td id="payment_amount"><?php echo $first_name.' '.$middle_name.' '.$last_name;?></td>
															<td><?php echo $mobile;?></td>
															<td>
																<?php
																	$selectDirectManager = mysqli_query($conn,"select user_id,first_name,last_name from user_table where user_id='".$rowOrganizationName['dedicated_manager']."'");
																	$rowDirectManager = mysqli_fetch_array($selectDirectManager);
																	echo $rowDirectManager['first_name']." ".$rowDirectManager['last_name'];
																?>
															</td>
															<td><?php echo $rowLastUpdate['file_details'];?></td>
															<td><?php echo $rowLastUpdate['upload_date'];?></td>
														<?php 
															if($_SESSION['userDataLenstaxCrm']['user_role']==1 || $_SESSION['userDataLenstaxCrm']['user_role']==7)
															{
														?>
															<td>
																<?php
																	$selectManager = mysqli_query($conn,"select user_id,first_name,last_name from user_table where user_id='".$rowLastUpdate['upload_by']."'");
																	$rowManager = mysqli_fetch_array($selectManager);
																	echo $rowManager['first_name']." ".$rowManager['last_name'];
																?>
															</td>
														<?php 
															}
														?>
														</tr>
													<?php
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
				<?php 
					}
				?> 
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
			function requestResetWallet(x) 
			{
				receivedAmount = document.getElementById("receivedAmount"+x).value;
				rowWalletId = document.getElementById("rowWalletId"+x).value;
				
				if(receivedAmount=="")
				{
					alert("Please Provide Received Amount.");
					return;
				}
				else if(rowWalletId=="")
				{
					alert("Please Provide Row ID.");
					return;
				}
				else
				{
					var datastring="receivedAmount="+receivedAmount+"&rowWalletId="+rowWalletId;
					$.ajax({
						url: "backendFilesFolders/accountsApprovalBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Accounts Has Been Reset Successfully.");
								location.reload();
							}
							else
							{
								alert("Error In Database.");
								return;
							}
						}
					});
				}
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