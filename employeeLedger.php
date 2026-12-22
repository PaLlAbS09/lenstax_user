<?php
	ob_start();
	session_start(); 
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")  
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
        exit;
	}
	else
	{
		include 'base/databaseConnection.php';		
		$mainPageName = "Employee Ledger";
		$subPageName = "Employee Ledger";

        $isAdmin = ($_SESSION['userDataLenstaxCrm']['user_id'] == '1000001');

        $employeeIdFilter = isset($_GET['employee_id']) ? $_GET['employee_id'] : '';
        $particularDateFilter = isset($_GET['particular_date']) ? $_GET['particular_date'] : '';
        $fromDateFilter = isset($_GET['from_date']) ? $_GET['from_date'] : '';
        $toDateFilter = isset($_GET['to_date']) ? $_GET['to_date'] : '';
        $transactionTypeFilter = isset($_GET['transaction_type']) ? $_GET['transaction_type'] : '';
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
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/select/select2.min.css">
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
										<h4 class="card-title">Filter Ledger</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
                                            <form method="GET" action="">
                                                <div class="row">
                                                    <div class="col-md-2 col-12 mb-1">
                                                        <label>Employee Name</label>
                                                        <?php if($isAdmin) { ?>
                                                            <select class="select2 form-control" name="employee_id">
                                                                <option value="">All Employees</option>
                                                                <?php
                                                                    $empRes = mysqli_query($conn, "SELECT user_id, first_name, middle_name, last_name FROM user_table WHERE status='ACTIVE' ORDER BY first_name ASC");
                                                                    while($emp = mysqli_fetch_array($empRes)) {
                                                                        $empName = trim($emp['first_name'] . " " . $emp['middle_name'] . " " . $emp['last_name']);
                                                                        $selected = ($employeeIdFilter == $emp['user_id']) ? "selected" : "";
                                                                        echo "<option value='".$emp['user_id']."' $selected>$empName</option>";
                                                                    }
                                                                ?>
                                                            </select>
                                                        <?php } else { 
                                                            $currentEmpRes = mysqli_query($conn, "SELECT first_name, middle_name, last_name FROM user_table WHERE user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
                                                            $currentEmp = mysqli_fetch_array($currentEmpRes);
                                                            $empName = trim($currentEmp['first_name'] . " " . $currentEmp['middle_name'] . " " . $currentEmp['last_name']);
                                                        ?>
                                                            <input type="hidden" name="employee_id" value="<?php echo $_SESSION['userDataLenstaxCrm']['user_id']; ?>">
                                                            <input type="text" class="form-control" value="<?php echo $empName; ?>" disabled>
                                                        <?php } ?>
                                                    </div>
                                                    <div class="col-md-2 col-12 mb-1">
                                                        <label>Transaction Type</label>
                                                        <select class="select2 form-control" name="transaction_type">
                                                            <option value="">All</option>
                                                            <option value="Salary Process" <?php echo ($transactionTypeFilter == 'Salary Process') ? 'selected' : ''; ?>>Salary Process</option>
                                                            <option value="Advance Given" <?php echo ($transactionTypeFilter == 'Advance Given') ? 'selected' : ''; ?>>Advance Given</option>
                                                            <option value="Advance Adjusted" <?php echo ($transactionTypeFilter == 'Advance Adjusted') ? 'selected' : ''; ?>>Advance Adjusted</option>
                                                            <option value="Lenstax Incentive" <?php echo ($transactionTypeFilter == 'Lenstax Incentive') ? 'selected' : ''; ?>>Lenstax Incentive</option>
                                                            <option value="Ticto Incentive" <?php echo ($transactionTypeFilter == 'Ticto Incentive') ? 'selected' : ''; ?>>Ticto Incentive</option>
                                                            <option value="Evening Incentive" <?php echo ($transactionTypeFilter == 'Evening Incentive') ? 'selected' : ''; ?>>Evening Incentive</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-2 col-12 mb-1">
                                                        <label>Particular Date</label>
                                                        <input type="date" class="form-control" id="particular_date" name="particular_date" value="<?php echo $particularDateFilter; ?>">
                                                    </div>
                                                    <div class="col-md-2 col-12 mb-1">
                                                        <label>From Date</label>
                                                        <input type="date" class="form-control" id="from_date" name="from_date" value="<?php echo $fromDateFilter; ?>">
                                                    </div>
                                                    <div class="col-md-2 col-12 mb-1">
                                                        <label>To Date</label>
                                                        <input type="date" class="form-control" id="to_date" name="to_date" value="<?php echo $toDateFilter; ?>">
                                                    </div>
                                                    <div class="col-md-2 col-12 mb-1 d-flex align-items-end">
                                                        <button type="submit" class="btn btn-primary w-100"><i class="feather icon-search"></i> Search</button>
                                                    </div>
                                                </div>
                                            </form>
										</div>
									</div>
								</div>
							</div>
						</div>
                        
						<div class="row" id="table-contexual">
							<div class="col-12">
								<div class="card"> 
									<div class="card-header">
										<h4 class="card-title">Transactions</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table table-striped table-bordered complex-headers dataTable">  
													<thead class="thead-dark">
	                                                    <tr>
	                                                        <th>Date</th>
	                                                        <th class="text-left">Employee Name</th>
	                                                        <th>Transaction Type</th>
	                                                        <th>Basic Salary</th>
	                                                        <th>Incentive</th>
	                                                        <th>Advance Given</th>
	                                                        <th>Advance Adjusted</th>
	                                                        <th>Remarks</th>
	                                                    </tr> 
	                                                </thead>
													<tbody>
													<?php
                                                        $conditions = "ut.status = 'ACTIVE'";
                                                        if (!$isAdmin) {
                                                            $currentUserId = $_SESSION['userDataLenstaxCrm']['user_id'];
                                                            $conditions .= " AND ut.user_id = '$currentUserId'";
                                                        } else if (!empty($employeeIdFilter)) {
                                                            $empId = mysqli_real_escape_string($conn, $employeeIdFilter);
                                                            $conditions .= " AND ut.user_id = '$empId'";
                                                        }

                                                        if (!empty($fromDateFilter) && !empty($toDateFilter)) {
                                                            $fromDate = mysqli_real_escape_string($conn, $fromDateFilter) . " 00:00:00";
                                                            $toDate = mysqli_real_escape_string($conn, $toDateFilter) . " 23:59:59";
                                                            $conditions .= " AND ledger.date BETWEEN '$fromDate' AND '$toDate'";
                                                        } elseif (!empty($particularDateFilter)) {
                                                            $pDate = mysqli_real_escape_string($conn, $particularDateFilter);
                                                            $conditions .= " AND DATE(ledger.date) = '$pDate'";
                                                        }

                                                        if (!empty($transactionTypeFilter)) {
                                                            $txnType = mysqli_real_escape_string($conn, $transactionTypeFilter);
                                                            $conditions .= " AND ledger.type = '$txnType'";
                                                        }

                                                        $query = "
                                                        SELECT ledger.*, ut.first_name, ut.middle_name, ut.last_name 
                                                        FROM (
                                                            SELECT 
                                                                user_id,
                                                                upload_date_time as date,
                                                                'Salary Process' as type,
                                                                (IFNULL(basic_salary,0) + 0) as basic_salary,
                                                                ((IFNULL(total_incentive,0) + 0) + (IFNULL(ticto_incentive,0) + 0) + (IFNULL(eveningdesk_incentive,0) + 0)) as incentives,
                                                                0 as advance_given,
                                                                (IFNULL(advance_amount,0) + 0) as advance_adjusted,
                                                                CONCAT('Salary for ', salary_month, '/', salary_year) as remarks
                                                            FROM ems_salary_details
                                                            WHERE status='1'
                                                            
                                                            UNION ALL
                                                            
                                                            SELECT 
                                                                user_id,
                                                                created_on as date,
                                                                'Advance Given' as type,
                                                                0 as basic_salary,
                                                                0 as incentives,
                                                                (IFNULL(advance_amount,0) + 0) as advance_given,
                                                                0 as advance_adjusted,
                                                                remarks
                                                            FROM user_advance_table
                                                            WHERE advance_amount > 0
                                                            
                                                            UNION ALL
                                                            
                                                            SELECT 
                                                                user_id,
                                                                created_on as date,
                                                                'Advance Adjusted' as type,
                                                                0 as basic_salary,
                                                                0 as incentives,
                                                                0 as advance_given,
                                                                (IFNULL(adjusted_amount,0) + 0) as advance_adjusted,
                                                                remarks
                                                            FROM user_advance_table
                                                            WHERE advance_amount = 0 AND adjusted_amount > 0 AND remarks != 'Adjusted with Salary'

                                                            UNION ALL
                                                            
                                                            SELECT 
                                                                user_id,
                                                                incentive_taken_date as date,
                                                                'Lenstax Incentive' as type,
                                                                0 as basic_salary,
                                                                SUM(IFNULL(incentive_amount,0) + 0) as incentives,
                                                                0 as advance_given,
                                                                0 as advance_adjusted,
                                                                'Standalone Incentive Payout' as remarks
                                                            FROM user_incentive_table
                                                            WHERE incentive_taken = '1' AND incentive_taken_date IS NOT NULL
                                                              AND NOT EXISTS (
                                                                  SELECT 1 FROM ems_salary_details 
                                                                  WHERE user_id = user_incentive_table.user_id 
                                                                    AND ABS(TIMESTAMPDIFF(SECOND, upload_date_time, incentive_taken_date)) < 60
                                                              )
                                                            GROUP BY user_id, incentive_taken_date

                                                            UNION ALL
                                                            
                                                            SELECT 
                                                                user_id,
                                                                incentive_lock_date_time as date,
                                                                'Ticto Incentive' as type,
                                                                0 as basic_salary,
                                                                SUM(IFNULL(incentive_amount,0) + 0) as incentives,
                                                                0 as advance_given,
                                                                0 as advance_adjusted,
                                                                'Standalone Ticto Payout' as remarks
                                                            FROM user_ticto_incentive
                                                            WHERE incentive_taken = '1' AND incentive_lock_date_time IS NOT NULL
                                                              AND NOT EXISTS (
                                                                  SELECT 1 FROM ems_salary_details 
                                                                  WHERE user_id = user_ticto_incentive.user_id 
                                                                    AND ABS(TIMESTAMPDIFF(SECOND, upload_date_time, incentive_lock_date_time)) < 60
                                                              )
                                                            GROUP BY user_id, incentive_lock_date_time

                                                            UNION ALL
                                                            
                                                            SELECT 
                                                                user_id,
                                                                incentive_lock_date_time as date,
                                                                'Evening Incentive' as type,
                                                                0 as basic_salary,
                                                                SUM(IFNULL(incentive_amount,0) + 0) as incentives,
                                                                0 as advance_given,
                                                                0 as advance_adjusted,
                                                                'Standalone Evening Payout' as remarks
                                                            FROM user_eveningdesk_incentive
                                                            WHERE incentive_taken = '1' AND incentive_lock_date_time IS NOT NULL
                                                              AND NOT EXISTS (
                                                                  SELECT 1 FROM ems_salary_details 
                                                                  WHERE user_id = user_eveningdesk_incentive.user_id 
                                                                    AND ABS(TIMESTAMPDIFF(SECOND, upload_date_time, incentive_lock_date_time)) < 60
                                                              )
                                                            GROUP BY user_id, incentive_lock_date_time

                                                        ) as ledger
                                                        JOIN user_table ut ON ledger.user_id = ut.user_id
                                                        WHERE $conditions
                                                        ORDER BY ledger.date DESC
                                                        ";

                                                        $result = mysqli_query($conn, $query);
                                                        $totalBasic = 0;
                                                        $totalIncentive = 0;
                                                        $totalAdvGiven = 0;
                                                        $totalAdvAdj = 0;

                                                        if($result && mysqli_num_rows($result) > 0) {
                                                            while($row = mysqli_fetch_array($result)) {
                                                                $totalBasic += $row['basic_salary'];
                                                                $totalIncentive += $row['incentives'];
                                                                $totalAdvGiven += $row['advance_given'];
                                                                $totalAdvAdj += $row['advance_adjusted'];

                                                                $fullName = trim($row['first_name']." ".$row['middle_name']." ".$row['last_name']);
                                                                $typeClass = "badge-secondary";
                                                                if($row['type'] == 'Salary Process') $typeClass = "badge-success";
                                                                else if($row['type'] == 'Advance Given') $typeClass = "badge-danger";
                                                                else if($row['type'] == 'Advance Adjusted') $typeClass = "badge-warning";
                                                                else if(strpos($row['type'], 'Incentive') !== false) $typeClass = "badge-info";
													?>
                                                        <tr>
                                                            <td class="align-middle" style="white-space: nowrap;" data-sort="<?php echo strtotime($row['date']); ?>"><?php echo date('d M Y, h:i A', strtotime($row['date'])); ?></td>
                                                            <td class="align-middle text-left"><b style="color: #ea5455; white-space: nowrap;"><?php echo $fullName; ?></b></td>
                                                            <td class="align-middle"><span class="badge badge-pill <?php echo $typeClass; ?>"><?php echo $row['type']; ?></span></td>
                                                            <td class="align-middle"><?php echo ($row['basic_salary'] > 0) ? $row['basic_salary'] : '-'; ?></td>
                                                            <td class="align-middle"><?php echo ($row['incentives'] > 0) ? number_format($row['incentives'], 2, '.', '') : '-'; ?></td>
                                                            <td class="align-middle"><?php echo ($row['advance_given'] > 0) ? '<b style="color: #ea5455;">'.$row['advance_given'].'</b>' : '-'; ?></td>
                                                            <td class="align-middle"><?php echo ($row['advance_adjusted'] > 0) ? '<b style="color: #28c76f;">'.$row['advance_adjusted'].'</b>' : '-'; ?></td>
                                                            <td class="align-middle text-left"><?php echo $row['remarks']; ?></td>
                                                        </tr>
                                                    <?php
                                                            }
                                                        } else {
                                                            echo "<tr><td colspan='8' class='text-center'>No ledger entries found</td></tr>";
                                                        }
                                                    ?>
													</tbody>
                                                    <tfoot class="bg-dark text-white font-weight-bold">
                                                        <tr>
                                                            <th colspan="3" class="text-right align-middle">Total:</th>
                                                            <th class="align-middle"><?php echo ($totalBasic > 0) ? $totalBasic : '-'; ?></th>
                                                            <th class="align-middle"><?php echo ($totalIncentive > 0) ? number_format($totalIncentive, 2, '.', '') : '-'; ?></th>
                                                            <th class="align-middle"><?php echo ($totalAdvGiven > 0) ? '<b style="color: #ea5455;">'.$totalAdvGiven.'</b>' : '-'; ?></th>
                                                            <th class="align-middle"><?php echo ($totalAdvAdj > 0) ? '<b style="color: #28c76f;">'.$totalAdvAdj.'</b>' : '-'; ?></th>
                                                            <th></th>
                                                        </tr>
                                                    </tfoot>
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
		<script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
		<script src="app-assets/js/scripts/datatables/datatable.js"></script>  
		<script type="text/javascript">
		    $(document).ready(function () {
                $(".select2").select2();
			    $('#myTable').DataTable({
			        "order": [[ 0, "desc" ]],
                    "pageLength": 50,
                    dom: 'Bfrtip',
                    buttons: [
                        {
                            extend: 'excelHtml5',
                            text: '<i class="feather icon-file"></i> Copy to Excel',
                            className: 'btn btn-success mb-1'
                        }
                    ]
			    });
			});

            document.addEventListener('DOMContentLoaded', function() {
                const particularDate = document.getElementById('particular_date');
                const fromDate = document.getElementById('from_date');
                const toDate = document.getElementById('to_date');

                function updateDateFilters() {
                    if (particularDate.value !== '') {
                        fromDate.disabled = true;
                        toDate.disabled = true;
                        fromDate.value = '';
                        toDate.value = '';
                    } else if (fromDate.value !== '' || toDate.value !== '') {
                        particularDate.disabled = true;
                        particularDate.value = '';
                    } else {
                        particularDate.disabled = false;
                        fromDate.disabled = false;
                        toDate.disabled = false;
                    }
                }

                particularDate.addEventListener('input', updateDateFilters);
                fromDate.addEventListener('input', updateDateFilters);
                toDate.addEventListener('input', updateDateFilters);

                updateDateFilters();
            });
		</script>
	</body>
</html> 
<?php
	}
?> 