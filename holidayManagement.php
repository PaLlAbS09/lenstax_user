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
    
		if(in_array(129, $user_roles))
		{		
			$mainPageName = "Holiday Management";
			$subPageName = "Holiday Management";
?> 
<style>
	span{
		z-index: 0 !important;
	}
</style>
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
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/select/select2.min.css">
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
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
		<script>
			function addNewItem()
			{
				document.getElementById("updateServicePaymentButton").style.display = "none";
				document.getElementById("loadingUpdateServicePaymentButton").style.display = "block";
				
				itemDateTime=document.getElementById("itemDateTime").value;
				itemName=document.getElementById("itemName").value;
				itemName = itemName.replaceAll("&","~");
				
				if(itemName=="")
				{
					alert("Please Provide Product Group Name Befor Submit");
					document.getElementById("updateServicePaymentButton").style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
					return;
				}
				else
				{
					var datastring="itemName="+itemName+"&itemDateTime="+itemDateTime+"&role=itemAdd";
					$.ajax({
						url: "backendFilesFolders/addHolidayBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							// alert(result);
							
							if(!(str1.localeCompare("1")))
							{
								alert("Item Added Successfully !!!");
								location.reload();
							}
							else if(!(str1.localeCompare("2")))
							{
								alert(" This Item Already Added!!!");
								document.getElementById("updateServicePaymentButton").style.display = "block";
								document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
								return;
							}
							else
							{
								alert("Database error "+result+" !!!");
								document.getElementById("updateServicePaymentButton").style.display = "block";
								document.getElementById("loadingUpdateServicePaymentButton").style.display = "none";
								return;
							}
						}
					});
				}
			}
			function editItem(x)
			{
				document.getElementById("updateServicePaymentButton"+x).style.display = "none";
				document.getElementById("loadingUpdateServicePaymentButton"+x).style.display = "block";
				
				valueId=document.getElementById("valueId"+x).value;
				itemDateTime=document.getElementById("itemDateTime"+x).value;
				itemName=document.getElementById("itemName"+x).value;
				itemName = itemName.replace("&","~");
				
				if(itemName=="")
				{
					alert("Please Provide Product Group Name Befor Submit");
					document.getElementById("updateServicePaymentButton"+x).style.display = "block";
					document.getElementById("loadingUpdateServicePaymentButton"+x).style.display = "none";
					return;
				}
				else
				{
					var datastring="itemName="+itemName+"&itemDateTime="+itemDateTime+"&role=itemUpdate&valueId="+valueId;
					$.ajax({
						url: "backendFilesFolders/addHolidayBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							// alert(result);
							
							if(!(str1.localeCompare("1")))
							{
								alert("Item Updated Successfully !!!");
								location.reload();
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("This Item Added Already !!!");
								document.getElementById("updateServicePaymentButton"+x).style.display = "block";
								document.getElementById("loadingUpdateServicePaymentButton"+x).style.display = "none";
								return;
							}
							else
							{
								alert("Database error "+result+" !!!");
								document.getElementById("updateServicePaymentButton"+x).style.display = "block";
								document.getElementById("loadingUpdateServicePaymentButton"+x).style.display = "none";
								return;
							}
						}
					});
				}
			}
			 function submitButton() {
                document.getElementById("formId").submit();
            }
		</script>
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
										<h4 class="card-title">Holiday List FIlter</h4>
									</div> 
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="holidayManagement" method="POST" enctype="multipart/form-data">
												<div class="form-body">
													<?php
															// Minimum allowed period: October 2025
														$minYear  = 2025;
														$minMonth = 10;
														$endYear  = date('Y') + 10;

														// Read posted values; keep null if not posted so placeholders show
														$selectedYear  = isset($_POST['selectYear'])  && $_POST['selectYear']  !== '' ? (int)$_POST['selectYear']  : null;
														$selectedMonth = isset($_POST['selectMonth']) && $_POST['selectMonth'] !== '' ? (int)$_POST['selectMonth'] : null;

														// Enforce minimum only after form submission
														if ($_SERVER['REQUEST_METHOD'] === 'POST') {
															if ($selectedYear !== null && $selectedYear < $minYear) {
																$selectedYear  = $minYear;
															}
														}
													?>
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Year</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="selectYear" name="selectYear" class="select2 form-control" onchange="submitButton()">
																			<option value="" <?php echo ($selectedYear === null ? 'selected' : ''); ?>>
																				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Year
																			</option>
																			<?php
																				for ($year = $minYear; $year <= $endYear; $year++) {
																					$sel = ($selectedYear !== null && $selectedYear === $year) ? 'selected' : '';
																					echo "<option value='{$year}' {$sel}>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{$year}</option>";
																				}
																			?>
																		</select>
																	</div>
																</div>
															</div>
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
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<?php
					                    if(isset($_POST['selectYear']) && $_POST['selectYear']!="")
				                    	{
			                		?>
										<div class="card-header">
											<h4 class="card-title">Holiday List of <b class="text-info"><?php echo $_POST['selectYear']; ?></b></h4>
										</div>
									<?php
										}
										else
										{
									?>
										<div class="card-header">
											<h4 class="card-title">Holiday List of <b class="text-info"><?php echo date("Y"); ?></b></h4>
										</div>
									<?php
										}
									?>
									<div class="card-content">
										<div class="card-body card-dashboard">
										<?php 
											if(in_array(129, $user_roles))
											{
										?>
											<button class="btn btn-primary mb-2" data-toggle="modal" data-target="#large"><i class="feather icon-plus"></i>&nbsp; Add new Holiday</button>
											<div class="modal fade text-left" id="large" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
												<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h4 class="modal-title" id="myModalLabel17">Add New Holiday</h4>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
															</button>
														</div>
														<div class="modal-body">
															<div class="row">
																<div class="col-12">
																	<div class="form-group row">
																		<div class="col-md-4">
																			<span>Holiday Name</span>
																		</div>
																		<div class="col-md-8">
																			<select id="itemName" name="itemName" class="form-control">
																			    <option value="">Select Holiday</option>
																			    <?php

																					$holidayQuery = mysqli_query($conn, "SELECT * FROM holiday_title_list ORDER BY id ASC");

																			    	while($row = mysqli_fetch_assoc($holidayQuery)) 
																	    			{ 
																    			?>
																			        <option value="<?php echo $row['holiday_name']; ?>"><?php echo $row['holiday_name']; ?></option>
																			    <?php 
																					} 
																				?>
																			</select>
																		</div>
																	</div>
																</div>
																<div class="col-12">
																	<div class="form-group row">
																		<div class="col-md-4">
																			<span>Date &amp; Time</span>
																		</div>
																		<div class="col-md-8">
																			<input type="date" id="itemDateTime" class="form-control" name="itemDateTime">
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="modal-footer">
															<button type="button" onclick="addNewItem();" id="updateServicePaymentButton" class="btn btn-primary mr-1 mb-1">Add Holiday</button>
															<button style="display:none;" id="loadingUpdateServicePaymentButton" class="btn btn-danger mb-1" type="button" disabled>
																<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																Loading...
															</button>
														</div>
													</div>
												</div>
											</div>
										<?php 
											}
										?>
									<?php
					                    if(isset($_POST['selectYear']) && $_POST['selectYear']!="")
				                    	{
			                		?>										
										<button id="exportPdfBtn" class="btn btn-outline-danger mb-1">
											Convert to PDF
										</button>
											<div class="table-responsive">
												<table class="table table-bordered zero-configuration">
													<thead>
														<tr>
															<th>Serial No.</th>
															<th>Holiday Name</th>
															<th>Holiday Date</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$counter = 1;
														$selectHoliday = mysqli_query($conn,"select * from master_holiday_list where status='1' and YEAR(holiday_date) = '".$_POST['selectYear']."' order by holiday_name");
														while($rowHoliday = mysqli_fetch_array($selectHoliday))
														{
													?>
														<tr class="dark-Text">
															<td><?php echo $rowHoliday['id'];?></td>
															<td><?php echo $rowHoliday['holiday_name'];?></td> 
															<td><?php echo date('d-m-Y', strtotime($rowHoliday['holiday_date'])); ?></td>
															<td>
															<?php
																if(in_array(129, $user_roles))
																{
															?>	<input type="button" class="btn btn-success" value="Update" data-toggle="modal" data-target="#addNewitemModal<?php echo $counter;?>">
																	<div class="modal fade text-left" id="addNewitemModal<?php echo $counter;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
																		<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
																			<div class="modal-content">
																				<div class="modal-header">
																					<h4 class="modal-title" id="myModalLabel17">Edit Holiday</h4>
																					<input type="hidden" value="<?php echo $function->dataEncryption($rowHoliday['id']);?>" id="valueId<?php echo $counter;?>">
																					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																						<span aria-hidden="true">&times;</span>
																					</button>
																				</div>
																				<div class="modal-body">
																					<div class="row">
																						<div class="col-12">
																							<div class="form-group row">
																								<div class="col-md-4">
																									<span>Holiday Name</span>
																								</div>
																								<div class="col-md-8">
																									<input type="text" id="itemName<?php echo $counter;?>" class="form-control" name="itemName" value="<?php echo $rowHoliday['holiday_name'];?>" placeholder="Enter Holiday Name">
																								</div>
																							</div>
																						</div>
																						<div class="col-12">
																							<div class="form-group row">
																								<div class="col-md-4">
																									<span>Date &amp; Time</span>
																								</div>
																								<div class="col-md-8">
																									<input type="date" id="itemDateTime<?php echo $counter;?>" class="form-control" name="itemDateTime" value="<?php echo $rowHoliday['holiday_date']; ?>">
																								</div>
																							</div>
																						</div>
																					</div>
																				</div>
																				<div class="modal-footer">
																					<button type="button" onclick="editItem(<?php echo $counter;?>);" id="updateServicePaymentButton<?php echo $counter;?>" class="btn btn-primary mr-1 mb-1">Update Holiday</button>
																					<button style="display:none;" id="loadingUpdateServicePaymentButton<?php echo $counter;?>" class="btn btn-danger mb-1" type="button" disabled>
																						<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																						Loading...
																					</button>
																				</div>
																			</div>
																		</div>
																	</div>
																<?php
																	}
																?>
															</td>
														</tr>
													<?php
															$counter++;
														}
													?> 
													</tbody>
													<tfoot>
														<tr>
															<th>Serial No.</th>
															<th>Holiday Name</th>
															<th>Action</th>
														</tr>
													</tfoot>
												</table>
											</div>
										<?php
											}
											else
											{
										?>
											<button id="exportPdfBtn" class="btn btn-outline-danger mb-1">Convert to PDF</button>
											<div class="table-responsive">
												<table class="table table-bordered zero-configuration">
													<thead>
														<tr>
															<th>Serial No.</th>
															<th>Holiday Name</th>
															<th>Holiday Date</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$currentYear = date("Y");
														$counter = 1;
														$selectHoliday = mysqli_query($conn,"select * from master_holiday_list where status='1' and YEAR(holiday_date) = '".$currentYear."' order by holiday_name");
														while($rowHoliday = mysqli_fetch_array($selectHoliday))
														{
													?>
														<tr class="dark-Text">
															<td><?php echo $rowHoliday['id'];?></td>
															<td><?php echo $rowHoliday['holiday_name'];?></td> 
															<td><?php echo date('d-m-Y', strtotime($rowHoliday['holiday_date'])); ?></td>
															<td>
															<?php
																if(in_array(129, $user_roles))
																{
															?>	<input type="button" class="btn btn-success" value="Update" data-toggle="modal" data-target="#addNewitemModal<?php echo $counter;?>">
																	<div class="modal fade text-left" id="addNewitemModal<?php echo $counter;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
																		<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
																			<div class="modal-content">
																				<div class="modal-header">
																					<h4 class="modal-title" id="myModalLabel17">Edit Holiday</h4>
																					<input type="hidden" value="<?php echo $function->dataEncryption($rowHoliday['id']);?>" id="valueId<?php echo $counter;?>">
																					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																						<span aria-hidden="true">&times;</span>
																					</button>
																				</div>
																				<div class="modal-body">
																					<div class="row">
																						<div class="col-12">
																							<div class="form-group row">
																								<div class="col-md-4">
																									<span>Holiday Name</span>
																								</div>
																								<div class="col-md-8">
																									<input type="text" id="itemName<?php echo $counter;?>" class="form-control" name="itemName" value="<?php echo $rowHoliday['holiday_name'];?>" placeholder="Enter Holiday Name">
																								</div>
																							</div>
																						</div>
																						<div class="col-12">
																							<div class="form-group row">
																								<div class="col-md-4">
																									<span>Date &amp; Time</span>
																								</div>
																								<div class="col-md-8">
																									<input type="date" id="itemDateTime<?php echo $counter;?>" class="form-control" name="itemDateTime" value="<?php echo $rowHoliday['holiday_date']; ?>">
																								</div>
																							</div>
																						</div>
																					</div>
																				</div>
																				<div class="modal-footer">
																					<button type="button" onclick="editItem(<?php echo $counter;?>);" id="updateServicePaymentButton<?php echo $counter;?>" class="btn btn-primary mr-1 mb-1">Update Holiday</button>
																					<button style="display:none;" id="loadingUpdateServicePaymentButton<?php echo $counter;?>" class="btn btn-danger mb-1" type="button" disabled>
																						<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																						Loading...
																					</button>
																				</div>
																			</div>
																		</div>
																	</div>
																<?php
																	}
																?>
															</td>
														</tr>
													<?php
															$counter++;
														}
													?> 
													</tbody>
													<tfoot>
														<tr>
															<th>Serial No.</th>
															<th>Holiday Name</th>
															<th>Action</th>
														</tr>
													</tfoot>
												</table>
											</div>
										<?php
											}
										?>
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
		<script src="app-assets/js/scripts/modal/components-modal.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.3/jspdf.plugin.autotable.min.js"></script>
		<script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
		<script src="app-assets/js/scripts/forms/select/form-select2.js"></script>
		<script>
			$(document).ready(function() {
				// This moves the modal to the body element, which fixes the issue where the modal backdrop covers the modal.
				$('.modal').on('show.bs.modal', function () {
					$(this).appendTo('body');
				});
			});
		</script>
		<script>
			document.getElementById("exportPdfBtn").addEventListener("click", function () {
			const { jsPDF } = window.jspdf;
			const doc = new jsPDF();

			const selectYearEl = document.getElementById('selectYear');
			const year = (selectYearEl && selectYearEl.value) ? selectYearEl.value : new Date().getFullYear();
			const title = `Holiday List of ${year}`;
			const tableSelector = ".table.table-bordered.zero-configuration";
			const colIndexes = [0, 1, 2]; // Serial No., Holiday Name, Holiday Date

			// Helper: remove HTML tags and clean text
			const stripHtml = (html) => {
				if (!html) return "";
				const tmp = document.createElement("div");
				tmp.innerHTML = html;
				return tmp.textContent.replace(/\s+/g, " ").trim();
			};

			// Header extraction
			const ths = Array.from(document.querySelectorAll(`${tableSelector} thead th`));
			const headers = colIndexes.map(i => ths[i] ? ths[i].innerText.trim() : "");

			// Get all rows (for DataTables or plain table)
			let rows = [];
			if (window.jQuery && jQuery.fn && jQuery.fn.dataTable && jQuery.fn.dataTable.isDataTable(tableSelector)) {
				const dt = jQuery(tableSelector).DataTable();
				const data = dt.rows({ search: 'applied' }).data().toArray();
				rows = data.map((row, index) => {
					const r = colIndexes.map(i => stripHtml(row[i]));
					r[0] = index + 1;
					return r;
				});
			} else {
				const trs = Array.from(document.querySelectorAll(`${tableSelector} tbody > tr`));
				rows = trs.map((tr, index) => {
				const tds = Array.from(tr.querySelectorAll(":scope > td"));
				const r = colIndexes.map(i => stripHtml(tds[i]?.innerHTML || ""));
				r[0] = index + 1;
				return r;
				});
			}

			/* ============ PDF DESIGN ============ */
			// Draw heading background (Bootstrap info color)
			doc.setFillColor(23, 162, 184); // RGB for Bootstrap 'info'
			doc.rect(0, 0, 210, 20, "F"); // Fill top banner (A4 width = 210mm)

			// Centered bold heading text
			doc.setTextColor(255, 255, 255);
			doc.setFont("helvetica", "bold");
			doc.setFontSize(16);
			doc.text(title, 105, 13, { align: "center" });

			// Reset text color for table
			doc.setTextColor(0, 0, 0);
			doc.setFont("helvetica", "normal");

			// Draw table
			doc.autoTable({
				startY: 25,
				head: [headers],
				body: rows,
				theme: "grid",
				styles: { cellPadding: 3, halign: "left", valign: "middle" },
				headStyles: { fillColor: [240, 248, 255], textColor: [0, 0, 0], fontStyle: "bold" },
			});

			doc.save(`${title}.pdf`);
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