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
        $mainPageName = "Report Boat";
		$subPageName = "Incentive Report";
?>	
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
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

		<!-- DataTables CSS -->
		<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
		<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">

		<!-- jQuery -->
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

		<!-- DataTables JS -->
		<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
		<!-- <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script> -->
		<!-- <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script> -->
		<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

		<!-- pdfmake for pdf export -->
		<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
		<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script> -->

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
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Incentive Report</h4>
									</div> 
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="reportDueIncentiveForAdmin" method="POST" enctype="multipart/form-data">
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
														<div class="col-md-8 offset-md-5">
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
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12"> 
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Incentive Report from <b class="text-info"><?php echo $_POST['fromDate']." to ".$_POST['toDate'];?></b></h4> 
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped dataex-html5-selectors" id="datatable-pdf">
													<thead>
														<tr>
															<th>Employee ID</th>
															<th>Employee Name</th>
															<th>Branch Name</th>
															<th>Total Invoice Amount</th>
															<th>Total Professional Fees</th>
															<th>Total Incentive Amount</th>
															<th>Admin Approve</th>
															<th>Incentive Taken Status</th>
														</tr>
													</thead>
													<tbody>
													<?php
													$startDate = $_POST['fromDate']." 00:00:00";
                                					$endDate = $_POST['toDate']." 23:59:59";

													if($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='7') 
                    								{
                    									$selectUser = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029','1000063') order by first_name asc");
														while($rowUser = mysqli_fetch_array($selectUser))
														{
															$userFullName = $rowUser["first_name"]." ".$rowUser["middle_name"]." ".$rowUser["last_name"];

															$selectInvoiceAmount = mysqli_query($conn,"select sum(invoice_amount) as invoiceAmount from user_incentive_table where user_id='".$rowUser['user_id']."' and incentive_taken='0' and admin_approve='1' and created_on between '".$startDate."' and '".$endDate."'");
															$rowInvoiceAmount = mysqli_fetch_array($selectInvoiceAmount);
															if($rowInvoiceAmount['invoiceAmount']=="")
															{
																$total_invoice = "0.00";
															}
															else
															{
																$total_invoice = $rowInvoiceAmount['invoiceAmount']; 
															}

															$selectProfessionalFees = mysqli_query($conn,"select sum(professional_fees) as professionalFees from user_incentive_table where user_id='".$rowUser['user_id']."' and incentive_taken='0' and admin_approve='1' and created_on between '".$startDate."' and '".$endDate."'");
															$rowProfessionalFees = mysqli_fetch_array($selectProfessionalFees);
															if($rowProfessionalFees['professionalFees']=="")
															{
																$total_professional = "0.00";
															}
															else
															{
																$total_professional = $rowProfessionalFees['professionalFees']; 
															}

															$selectIncentive = mysqli_query($conn,"select sum(incentive_amount) as incentive from user_incentive_table where user_id='".$rowUser['user_id']."' and incentive_taken='0' and admin_approve='1' and created_on between '".$startDate."' and '".$endDate."'");
															$rowIncentive = mysqli_fetch_array($selectIncentive);
															if($rowIncentive['incentive']=="")
															{
																$total_incentive = "0.00";
															}
															else
															{
																$total_incentive = $rowIncentive['incentive']; 
																// $total_incentive = "0.00";
															}
													?>
														<tr>
															<td><?php echo $rowUser['user_id']; ?></td>
															<td><a href="reportDueIncentiveEmployeeWise?id=<?php echo $function->dataEncryption($rowUser['user_id']);?>&startDate=<?php echo $function->dataEncryption($startDate);?>&fromDate=<?php echo $function->dataEncryption($endDate);?>" target="_blank"><?php echo $userFullName; ?></a></td>
															<td>
																<?php
																	$selectBranch= mysqli_query($conn,"select * from branch_details where branch_id = '".$rowUser['branch_id']."'");
																	$rowBranch = mysqli_fetch_array($selectBranch);
																	echo $rowBranch['branch_name'];
																?>
															</td>
															<td><?php echo $total_invoice; ?></td>
															<td><?php echo $total_professional; ?></td>
															<td><?php echo round(number_format($total_incentive,2,'.','' )); ?></td>
															<td><?php echo "Approved"; ?></td>
															<td><?php echo "Due"; ?></td>
														</tr>
												<?php 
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
						</div>
					</section>
				<?php 
					}
				?>
				</div>
			</div>
		</div>
		<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> -->
		<!-- <script>
			$('#datatable-pdf').DataTable({
				destroy: true, // <--- ADD THIS LINE
				dom: 'Bfrtip',
				buttons: [
					{
						extend: 'copyHtml5',
						text: 'Copy',
						title: 'Incentive Report ' + dateRange + ' | Lenstax'
					},
					{
						extend: 'print',
						text: 'Print',
						title: 'Incentive Report ' + dateRange + ' | Lenstax'
					},
					{
						extend: 'pdfHtml5',
						text: 'Export PDF',
						title: '',
						customize: function(doc) {
							doc.content.splice(0, 0, {
								text: 'Report: Incentive Report ' + dateRange + ' | Lenstax',
								fontSize: 14,
								bold: true,
								alignment: 'center',
								margin: [0, 0, 0, 12]
							});
						}
					},
					{
						extend: 'json',
						text: 'Export JSON',
						title: 'Incentive Report ' + dateRange + ' | Lenstax',
						action: function(e, dt, button, config) {
							var data = dt.buttons.exportData();
							var json = JSON.stringify(data);

							var blob = new Blob([json], { type: "application/json;charset=utf-8;" });
							var url = URL.createObjectURL(blob);
							var a = document.createElement('a');
							a.href = url;
							a.download = 'incentive_report_' + dateRange.replace(/ /g, '_') + '.json';
							document.body.appendChild(a);
							a.click();
							document.body.removeChild(a);
						}
					}
				]
			});
		</script> -->

		<script>
			$(document).ready(function() {
				$.fn.dataTable.ext.errMode = 'none';
				var dateRange = "<?php echo $_POST['fromDate']." to ".$_POST['toDate'];?>";

				$('#datatable-pdf').DataTable({
					destroy: false,
					dom: 'Bfrtip',
					buttons: [
						{
							extend: 'copyHtml5',
							text: 'Copy',
							title: 'Incentive Report ' + dateRange + ' | Lenstax'
						},
						{
							extend: 'print',
							text: 'Print',
							title: 'Incentive Report ' + dateRange + ' | Lenstax'
						},
						{
							text: 'JSON',
							action: function(e, dt, button, config) {
								var data = dt.buttons.exportData();
								var json = JSON.stringify(data);

								var blob = new Blob([json], { type: "application/json;charset=utf-8;" });
								var url = URL.createObjectURL(blob);
								var a = document.createElement('a');
								a.href = url;
								a.download = 'incentive_report_' + dateRange.replace(/ /g, '_') + '.json';
								document.body.appendChild(a);
								a.click();
								document.body.removeChild(a);
							}
						},
						{
							extend: 'pdfHtml5',
							text: 'PDF',
							title: '',
							customize: function(doc) {
								doc.content.splice(0, 0, {
									text: 'Incentive Report ' + dateRange + ' | Lenstax',
									fontSize: 14,
									bold: true,
									alignment: 'center',
									margin: [0, 0, 0, 12]
								});
							}
						}
					]
				});
			});
			</script>

		
		<!-- <script>
			// First, get the PHP date range into JavaScript
			var dateRange = "<?php //echo $_POST['fromDate']." to ".$_POST['toDate'];?>";

			$(document).ready(function() {
				$('#datatable-pdf').DataTable({
					dom: 'Bfrtip',
					// buttons: [
					// 	{
					// 		extend: 'pdfHtml5',
					// 		text: 'Export PDF',
					// 		title: '', // Remove the default title
					// 		customize: function(doc) {
					// 			// Add the date range as a custom title
					// 			doc.content.splice(0, 0, {
					// 				text: 'Report: ' + dateRange,
					// 				fontSize: 14,
					// 				alignment: 'center',
					// 				margin: [0, 0, 0, 12] // Left, Top, Right, Bottom
					// 			});
					// 		}
					// 	}
					// ]

					buttons: [
						{
							extend: 'copyHtml5',
							text: 'Copy',
							title: 'Incentive Report ' + dateRange + ' | Lenstax'
						},
						{
							extend: 'json',
							text: 'Export JSON', // (We will handle this, I will explain below)
							title: 'Incentive Report ' + dateRange + ' | Lenstax',
							action: function(e, dt, button, config) {
								var data = dt.buttons.exportData();
								var json = JSON.stringify(data);

								var blob = new Blob([json], { type: "application/json;charset=utf-8;" });
								var url = URL.createObjectURL(blob);
								var a = document.createElement('a');
								a.href = url;
								a.download = 'incentive_report_' + dateRange.replace(/ /g, '_') + '.json';
								document.body.appendChild(a);
								a.click();
								document.body.removeChild(a);
							}
						},
						{
							extend: 'print',
							text: 'Print',
							title: 'Incentive Report ' + dateRange + ' | Lenstax'
						},
						{
							extend: 'pdfHtml5',
							text: 'Export PDF',
							title: '', // no default title
							customize: function(doc) {
								doc.content.splice(0, 0, {
									text: 'Report: Incentive Report ' + dateRange + ' | Lenstax',
									fontSize: 14,
									bold: true,
									alignment: 'center',
									margin: [0, 0, 0, 12]
								});
							}
						}
					]

				});
			});
		</script> -->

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
	</body>
</html>
<?php
	}
?>