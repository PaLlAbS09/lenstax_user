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
        $mainPageName = "Salary Process";
		$subPageName = "Attendance Wise Salary Report";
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
										<h4 class="card-title">Attendance Wise Salary Report</h4>
									</div> 
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="attendanceWiseSalaryReport" method="POST" enctype="multipart/form-data">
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
															// If month was chosen and is before Oct, bump it to Oct
															if ($selectedMonth !== null) {
																$selectedMonth = max($selectedMonth, $minMonth);
															}
														} elseif ($selectedYear !== null && $selectedYear == $minYear && $selectedMonth !== null && $selectedMonth < $minMonth) {
															$selectedMonth = $minMonth;
														}
													}
												?>
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Month</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="selectMonth" name="selectMonth" class="select2 form-control">
																			<option value="" <?php echo ($selectedMonth === null ? 'selected' : ''); ?>>
																				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Month
																			</option>
																			<?php
																				for ($m = 1; $m <= 12; $m++) 
																				{
																					$value     = str_pad($m, 2, '0', STR_PAD_LEFT);
																					$monthName = date('F', mktime(0, 0, 0, $m, 1));

																					// Disable Jan–Sep only if user has picked 2025
																					$disableForMinYear = ($selectedYear !== null && $selectedYear == $minYear && $m < $minMonth);
																					$disabled  = $disableForMinYear ? 'disabled' : '';

																					$sel = ($selectedMonth !== null && $selectedMonth === $m) ? 'selected' : '';

																					echo "<option value='{$value}' {$sel} {$disabled}>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{$monthName}</option>";
																				}
																			?>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-map"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>

														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Year</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="selectYear" name="selectYear" class="select2 form-control">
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
																		<div class="form-control-position">
																			<i class="feather icon-map"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>

												<script>
													document.getElementById('selectYear').addEventListener('change', function () {
														const minYear  = 2025;
														const minMonth = 10; // October
														const year     = parseInt(this.value || '0', 10);
														const monthEl  = document.getElementById('selectMonth');

														// Enable all months first
														[...monthEl.options].forEach(opt => opt.disabled = false);

														// If min year selected, disable Jan–Sep
														if (year === minYear) {
															[...monthEl.options].forEach(opt => {
																const v = parseInt(opt.value || '0', 10);
																if (v && v < minMonth) opt.disabled = true;
															});
															// If selected month is now disabled, set to October
															if (monthEl.selectedOptions[0]?.disabled) {
																monthEl.value = String(minMonth).padStart(2, '0');
															}
														}
													});
												</script>

												<div class="divider">
													<div class="divider-text">OR</div>
												</div>
												<div class="row">
													<div class="col-6">
														<div class="form-group row">
															<div class="col-md-4">
																<span>Select Employee</span> 
															</div>
															<div class="col-md-8">
																<div class="position-relative has-icon-left">																	
																	<select id="selectEmployee" name="selectEmployee" class="select2 form-control">
																		<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Employee</option>
																		<?php
																			if($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='7')  
																			{
																				$userDetails = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029','1000063') order by first_name asc");
																			}
																			else
																			{
																				$userDetails = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
																			}
																			while($rowUserDetails = mysqli_fetch_array($userDetails))
																			{
																		?>
																		<option value="<?php echo $rowUserDetails['user_id']?>" <?php if(isset($_POST['selectEmployee']) && ($_POST['selectEmployee'] == $rowUserDetails['user_id'] || $_SESSION['userDataLenstaxCrm']['user_id'] == $rowUserDetails['user_id'])){echo "Selected";}?>>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowUserDetails['first_name']." ".$rowUserDetails['middle_name']." ".$rowUserDetails['last_name']?></option>
																		<?php
																			}
																		?>
																	</select>
																	<div class="form-control-position">
																		<i class="feather icon-map"></i>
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
									<div class="card-header">
										<?php
											$headingMonthYear = "";
											if(isset($_POST['selectMonth']) && $_POST['selectMonth']!="" && isset($_POST['selectYear']) && $_POST['selectYear']!="") {
												$dt = DateTime::createFromFormat('Y-m-d', $_POST['selectYear']."-".$_POST['selectMonth']."-01");
												$headingMonthYear = $dt->format('F, Y');
											} else {
												$dt = new DateTime('first day of this month');
												$dt->modify('-1 month');
												$headingMonthYear = $dt->format('F, Y');
											}

											$employeeNameHeading = "";
											if(isset($_POST['selectEmployee']) && $_POST['selectEmployee']!="") {
												$userIdForHeading = $_POST['selectEmployee'];
												$employeeDetails = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$userIdForHeading."'");
												if($rowEmployeeDetails = mysqli_fetch_array($employeeDetails)) {
													$employeeNameHeading = " of <b class='text-info'>" . $rowEmployeeDetails['first_name']." ".$rowEmployeeDetails['middle_name']." ".$rowEmployeeDetails['last_name'] . "</b>";
												}
											}
										?>
										<h4 class="card-title">Attendance Wise Salary Report<?php echo $employeeNameHeading; ?> for <b class="text-info"><?php echo $headingMonthYear; ?></b></h4> 	
										<div>									
											<button id="btnPdf" class="btn btn-danger">
												<i class="fa fa-file-pdf-o"></i> Convert to PDF
											</button>
											<button id="btnCsv" class="btn btn-success">
												<i class="fa fa-file-excel-o"></i> Download CSV
											</button>
										</div>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table id="attendanceWiseSalaryReportTable" class="table table-striped zero-configuration dataTable">
													<thead>
														<tr>
															<th>Branch Name</th>
															<th>User ID</th>
															<th>User Name</th>
															<th>Basic Salary</th>
															<th>Attendance till last month</th>
															<th>Add/ Deduct Amount</th>
															<th>Net Basic Salary</th>
														</tr>
													</thead>
													<tbody>
													<?php
                                                        $currentMonth = (int)($selectedMonth ?? date('m'));
                                                        $currentYear  = (int)($selectedYear  ?? date('Y'));

                                                        $dtSelected = DateTime::createFromFormat('Y-m-d', sprintf('%04d-%02d-01', $currentYear, $currentMonth));

                                                        // Move to the PREVIOUS month to get "Previous Leave Count" = attendance till last month
                                                        $dtPrev = (clone $dtSelected)->modify('-1 month');
                                                        $prevMonthNum     = (int)$dtPrev->format('n');
                                                        $prevYear         = (int)$dtPrev->format('Y');

                                                        if ($_SESSION['userDataLenstaxCrm']['user_role'] == '1' || $_SESSION['userDataLenstaxCrm']['user_role'] == '7') {
                                                            $queryUser = "select * from user_table where status='ACTIVE' AND user_id NOT IN ('1000001','1000029','1000063')";
                                                            if(isset($_POST['selectEmployee']) && $_POST['selectEmployee'] != "") {
                                                                $queryUser .= " AND user_id='".$_POST['selectEmployee']."'";
                                                            }
                                                            $queryUser .= " order by branch_id asc";
                                                            $selectUser = mysqli_query($conn, $queryUser);
                                                        } else {
                                                            $selectUser = mysqli_query($conn, "select * from user_table where status='ACTIVE' and user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
                                                        }
														
														while ($rowUser = mysqli_fetch_array($selectUser)) 
														{
                                                            $userId = $rowUser['user_id'];
														    $userFullName = $rowUser["first_name"]." ".$rowUser["middle_name"]." ".$rowUser["last_name"];

															$selectBranch = mysqli_query($conn,"select * from branch_details where branch_id='".$rowUser['branch_id']."'");
															$rowBranch = mysqli_fetch_array($selectBranch);
															$branchName = $rowBranch ? $rowBranch['branch_name'] : '';

                                                            $basicSalary = $rowUser['basic_amount'];
                                                            if($basicSalary == "" || $basicSalary == null) {
                                                                $basicSalary = 0;
                                                            }

                                                            $selectAttendanceCount = mysqli_query($conn,"select * from user_attendance_count_details where user_id='".$userId."' and month='".$prevMonthNum."' and year='".$prevYear."'");
                                                            
                                                            $attendanceTillLastMonth = 0;
                                                            if(mysqli_num_rows($selectAttendanceCount) > 0)
                                                            {
                                                                $rowAttendenceCount = mysqli_fetch_array($selectAttendanceCount);
                                                                if(isset($rowAttendenceCount['present_leave_count'])) {
                                                                    $attendanceTillLastMonth = (int)$rowAttendenceCount['present_leave_count'];
                                                                }
                                                            }

                                                            // Calculate Per Day Salary
                                                            $perDaySalary = round($basicSalary / 25);

                                                            // Calculate Add/ Deduct Amount
                                                            $addDeductAmount = $attendanceTillLastMonth * $perDaySalary;

                                                            // Calculate Net Basic Salary
                                                            $netBasicSalary = $basicSalary + $addDeductAmount;

                                                            $addDeductAmountFormatted = number_format((float)$addDeductAmount, 2, '.', '');
                                                            $netBasicSalaryFormatted = number_format((float)$netBasicSalary, 2, '.', '');
                                                            
                                                            if($attendanceTillLastMonth < 0) {
                                                                $leaveClass = "text-danger";
                                                            } else if($attendanceTillLastMonth > 0) {
                                                                $leaveClass = "text-success";
                                                            } else {
                                                                $leaveClass = "";
                                                            }
													?>
														    <tr>
														        <td><?php echo $branchName; ?></td>
														        <td><?php echo $userId; ?></td>
														        <td><?php echo ucwords(strtolower($userFullName)); ?></td>
														        <td><?php echo $basicSalary; ?></td>
														        <td><b class="<?php echo $leaveClass;?>"><?php echo $attendanceTillLastMonth; ?></b></td>
														        <td><b class="<?php echo $leaveClass;?>"><?php echo $addDeductAmountFormatted; ?></b></td>
														        <td><?php echo $netBasicSalaryFormatted; ?></td>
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
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
		<script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
		<script src="app-assets/js/scripts/forms/select/form-select2.js"></script>
		<!-- CSV -->
		<script>
			document.getElementById('btnCsv').addEventListener('click', function () {
			const tableEl = document.getElementById('attendanceWiseSalaryReportTable');
			if (!tableEl) return;

			// ===== Grab the title core (without the bold month-year) =====
			const headingEl = document.querySelector('.card-header .card-title');
			let titleCore = 'Attendance Wise Salary Report';
			if (headingEl) 
			{
				const firstTextNode = Array.from(headingEl.childNodes)
				.find(n => n.nodeType === Node.TEXT_NODE && n.textContent.trim().length);
				titleCore = (firstTextNode ? firstTextNode.textContent : headingEl.textContent).trim();
			}

			// ===== Extract Month, Year (mirror the PDF logic) =====
			let monthYear = '';
			const myInTitle = headingEl && headingEl.querySelector('b.text-info:last-child');
			if (myInTitle) monthYear = myInTitle.textContent.trim();

			if (!monthYear) 
			{
				const d = new Date();
				monthYear = d.toLocaleString('en-US', { month: 'long', year: 'numeric' });
			}

			let fileName = `${titleCore}${monthYear ? ' - ' + monthYear : ''}`;
			fileName = fileName.replace(/[\\\/:*?"<>|]/g, '').trim() + '.csv';

			const hasDT = window.jQuery && jQuery.fn && jQuery.fn.dataTable && jQuery.fn.dataTable.isDataTable(tableEl);
			const textify = el => el.textContent.replace(/\s+/g, ' ').trim();
			const rows = [];

			if (hasDT) 
			{
				const api = jQuery(tableEl).DataTable();

				const header = api.columns().header().toArray().map(th => th.textContent.trim());
				rows.push(header);

				api.rows({ search: 'applied' }).every(function () {
					const data = this.data();
					const row = (Array.isArray(data) ? data : Object.values(data)).map(v => 
						String(v).replace(/<[^>]*>/g, '').replace(/\s+/g, ' ').trim()
					);
					rows.push(row);
				});
			} 
			else 
			{
				const trs = tableEl.querySelectorAll('thead tr, tbody tr');
				trs.forEach(tr => rows.push(Array.from(tr.children).map(textify)));
			}

			const csvLine = arr => arr.map(v => {
				v = String(v ?? '');
				const needsQuote = /[",\n]/.test(v);
				v = v.replace(/"/g, '""');
				return needsQuote ? `"${v}"` : v;
			}).join(',');

			const csv = rows.map(csvLine).join('\r\n');

			const blob = new Blob(["\uFEFF" + csv], { type: 'text/csv;charset=utf-8;' });
			if (navigator.msSaveBlob) 
			{
				navigator.msSaveBlob(blob, fileName);
			} 
			else 
			{
				const url = URL.createObjectURL(blob);
				const a = document.createElement('a');
				a.href = url;
				a.download = fileName;
				document.body.appendChild(a);
				a.click();
				document.body.removeChild(a);
				URL.revokeObjectURL(url);
			}
			});
		</script>
		<!-- PDF -->
		<script>
			document.getElementById('btnPdf').addEventListener('click', function () {
			const { jsPDF } = window.jspdf;

			const tableEl = document.getElementById('attendanceWiseSalaryReportTable');
			if (!tableEl) return;

			const headingEl = document.querySelector('.card-header .card-title');

			let titleCore = 'Attendance Wise Salary Report';
			if (headingEl) 
			{
				const firstTextNode = Array.from(headingEl.childNodes)
				.find(n => n.nodeType === Node.TEXT_NODE && n.textContent.trim().length);
				titleCore = (firstTextNode ? firstTextNode.textContent : headingEl.textContent).trim();
			}

			let monthYear = '';
			const myInTitle = headingEl && headingEl.querySelector('b.text-info:last-child');
			if (myInTitle) monthYear = myInTitle.textContent.trim();

			if (!monthYear) 
			{
				const d = new Date();
				monthYear = d.toLocaleString('en-US', { month: 'long', year: 'numeric' });
			}

			let fileName = `${titleCore}${monthYear ? ' - ' + monthYear : ''}`;
			fileName = fileName.replace(/[\\\/:*?"<>|]/g, '').trim() + '.pdf';

			const doc = new jsPDF({ orientation: 'portrait', unit: 'pt', format: 'a4' });
			const pageW = doc.internal.pageSize.getWidth();
			const pageH = doc.internal.pageSize.getHeight();
			const marginX = 30;
			const topGap = 26;

			doc.setFillColor(146, 208, 80);
			doc.rect(marginX, topGap, pageW - marginX * 2, 36, 'F');
			doc.setFont('helvetica', 'bold');
			doc.setFontSize(13);
			doc.setTextColor(0, 0, 0);
			const bannerText = (titleCore || 'Attendance Wise Salary Report').toUpperCase();
			doc.text(bannerText, pageW / 2, topGap + 23, { align: 'center', baseline: 'middle' });

			const hasDT = window.jQuery && jQuery.fn && jQuery.fn.dataTable && jQuery.fn.dataTable.isDataTable(tableEl);
			const sanitize = v => String(v ?? '').replace(/<[^>]*>/g, '').replace(/\s+/g, ' ').trim();

			if (hasDT) 
			{
				const api = jQuery(tableEl).DataTable();

				const headers = api.columns().header().toArray().map(th => th.textContent.trim());
				const head = [headers];

				const body = [];
				api.rows({ search: 'applied' }).every(function (rowIdx) {
					const data = this.data();
					const row = Array.isArray(data) ? data : Object.values(data);
					const rowArr = row.map(v => sanitize(v));
					body.push(rowArr);
				});

				doc.autoTable({
				head,
				body,
				startY: topGap + 52,
				margin: { left: marginX, right: marginX },
				theme: 'grid',
				styles: { font: 'helvetica', fontSize: 9, cellPadding: 5, lineColor: [180,180,180], lineWidth: 0.4 },
				headStyles: { fillColor: [255,230,128], textColor: [0,0,0], fontStyle: 'bold', halign: 'center' },
				didDrawPage: function () {
					doc.setFontSize(8);
					doc.setTextColor(80);
					doc.text('Page ' + doc.internal.getNumberOfPages(), pageW - marginX, pageH - 12, { align: 'right' });
				}
				});

			} 
			else 
			{
				const ths = Array.from(tableEl.querySelectorAll('thead th'));
				const headers = ths.map(th => th.textContent.trim());
				const head = [headers];

				const trs = Array.from(tableEl.querySelectorAll('tbody tr'));
				const body = trs.map(tr => {
				    const tds = Array.from(tr.children);
				    return tds.map(td => sanitize(td.innerHTML));
				});

				doc.autoTable({
				head,
				body,
				startY: topGap + 52,
				margin: { left: marginX, right: marginX },
				theme: 'grid',
				styles: { font: 'helvetica', fontSize: 9, cellPadding: 5, lineColor: [180,180,180], lineWidth: 0.4 },
				headStyles: { fillColor: [255,230,128], textColor: [0,0,0], fontStyle: 'bold', halign: 'center' },
				didDrawPage: function () {
					doc.setFontSize(8);
					doc.setTextColor(80);
					doc.text('Page ' + doc.internal.getNumberOfPages(), pageW - marginX, pageH - 12, { align: 'right' });
				}
				});
			}

			doc.save(fileName);
			});
		</script>
	</body>
</html>
<?php
	}
?>