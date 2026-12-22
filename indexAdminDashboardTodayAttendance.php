<?php
session_start();
include 'base/databaseConnection.php';
include 'base/helpers.php';

if (!isset($_SESSION['userDataLenstaxCrm']['user_id'])) {
    echo '<p class="text-danger">Unauthorized access.</p>';
    exit;
}
?>
<div class="card-header d-flex justify-content-between align-items-center"
    style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
    <h4 class="card-title"><i class="fa-solid fa-calendar-day text-success mr-1"></i> Attendence of -
        <?php echo date("d F, Y") ?></h4>
    <button id="btnCsvTodayAttendance" class="btn btn-success btn-sm"><i class="fa-solid fa-file-csv"></i> Download
        CSV</button>
</div>
<div class="card-content">
    <div class="card-body">
        <section id="dashboard-ecommerce">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-content">
                            <div class="table-responsive mt-1">
                                <div class="color-indicator indicat-color mb-2">
                                    <p><strong>Color Legend:</strong>
                                        <span class="badge badge-pill badge-light-info legend-color">Wrok not assign
                                            and Out time
                                            not given</span> |
                                        <span class="badge badge-pill badge-light-warning legend-color">Work assign
                                            but not done
                                            yet and Out time not given</span> |
                                        <span class="badge badge-pill badge-light-danger legend-color">No Intime
                                            given or Work
                                            not completed or Work hour not completed</span> |
                                        <span class="badge badge-pill badge-light-success legend-color">Intime and
                                            out time given
                                            and Assigned work completed</span>
                                    </p>
                                </div>
                                <table class="table table-bordered mb-0">
                                    <thead>
                                        <tr class="table-primary">
                                            <th>Employee ID</th>
                                            <th>Branch Name</th>
                                            <th>Employee Name</th>
                                            <th>Intime</th>
                                            <th>Break Start Time</th>
                                            <th>Break End Time</th>
                                            <th>Outtime</th>
                                            <th>Rest Overtime</th>
                                            <th>Previous Month Leave Count</th>
                                            <th>Absent/Pesent</th>
                                            <th>Reason</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $attendenceCounter = 1;
                                        $totalOverTime = 0;

                                        $date = date('Y-m-d');
                                        $formattedDate = date("d/m/Y", strtotime($date));

                                        $previousMonth = date('m', strtotime('first day of last month'));
                                        $previousYear = date('Y', strtotime('first day of last month'));
                                        $currentMonth = date('m');
                                        $currentYear = date('Y');

                                        $selectuser = mysqli_query($conn, "select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029') and user_roll not in ('17','18')");
                                        $userList = [];
                                        $userIds = [];
                                        while ($rowUser = mysqli_fetch_array($selectuser)) {
                                            $userList[] = $rowUser;
                                            $userIds[] = $rowUser['user_id'];
                                        }
                                        $userIdsStr = count($userIds) > 0 ? "'" . implode("','", $userIds) . "'" : "''";

                                        $branchData = [];
                                        $qBranch = mysqli_query($conn, "SELECT branch_id, branch_name FROM branch_details");
                                        if ($qBranch) {
                                            while ($b = mysqli_fetch_assoc($qBranch)) {
                                                $branchData[$b['branch_id']] = $b['branch_name'];
                                            }
                                        }

                                        $todayPunches = [];
                                        $todayOvertime = [];
                                        $todayNotCompleted = [];
                                        $prevMonthLeaves = [];

                                        if (count($userIds) > 0) {
                                            $q1 = mysqli_query($conn, "SELECT * FROM master_attendance_punch_details WHERE employee_id IN ($userIdsStr) AND fetched_date='$formattedDate'");
                                            while ($r = mysqli_fetch_assoc($q1))
                                                $todayPunches[$r['employee_id']] = $r;

                                            $q2 = mysqli_query($conn, "SELECT employee_id, SEC_TO_TIME(SUM(TIME_TO_SEC(rest_over_time))) as totalOverTime FROM master_attendance_punch_details WHERE employee_id IN ($userIdsStr) GROUP BY employee_id");
                                            while ($r = mysqli_fetch_assoc($q2))
                                                $todayOvertime[$r['employee_id']] = $r['totalOverTime'];

                                            $q3 = mysqli_query($conn, "SELECT assign_to, COUNT(DISTINCT target_date) AS days_notcompleted_work FROM (SELECT target_date, assign_to FROM lenspediamemes_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM lenspedia_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM stonechips_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM purifylooks_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM lenstax_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM ticto_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM gaaoo_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM eveningdesk_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM solardharti_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM chakraplus_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM floorsathi_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM wheelslap_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM revobin_work_details_table WHERE work_status_approval != '1') AS wd WHERE target_date = '" . $date . "' AND assign_to IN ($userIdsStr) GROUP BY assign_to");
                                            while ($r = mysqli_fetch_assoc($q3))
                                                $todayNotCompleted[$r['assign_to']] = $r['days_notcompleted_work'];

                                            $q4 = mysqli_query($conn, "SELECT user_id, present_leave_count FROM user_attendance_count_details WHERE user_id IN ($userIdsStr) AND month='" . $previousMonth . "' AND year='" . $previousYear . "'");
                                            while ($r = mysqli_fetch_assoc($q4))
                                                $prevMonthLeaves[$r['user_id']] = $r['present_leave_count'];
                                        }

                                        foreach ($userList as $rowUser) {
                                            $userid = $rowUser['user_id'];
                                            $branchName = $branchData[$rowUser['branch_id']] ?? 'Unknown';
                                            $userName = $rowUser['first_name'] . " " . $rowUser['middle_name'] . " " . $rowUser['last_name'];

                                            $rowAttendencePunchDetails = $todayPunches[$userid] ?? null;
                                            $totalOverTime = $todayOvertime[$userid] ?? "00:00";
                                            list($hours, $minutes) = explode(":", $totalOverTime);

                                            $previousMonthLeaveCount = $prevMonthLeaves[$userid] ?? 0;
                                            $days_notcompleted_work = $todayNotCompleted[$userid] ?? 0;

                                            $trClass = '';
                                            $paName = '';
                                            $paReason = '';

                                            if (!$rowAttendencePunchDetails) {
                                                $paName = "Absent";
                                                $paReason = "No intime punch";
                                                $trClass = "table-danger";
                                            } else if (($rowAttendencePunchDetails['out_time'] ?? null) != null && ($rowAttendencePunchDetails['work_time'] ?? '') < '08:00') {
                                                $paName = "Absent";
                                                $paReason = "No out time punch or Work hour less than 8 hours";
                                                $trClass = "table-danger";
                                            } else if (($rowAttendencePunchDetails['out_time'] ?? null) != null && $days_notcompleted_work > 0) {
                                                $paName = "Absent";
                                                $paReason = "No out time punch or Assign work rejected by system";
                                                $trClass = "table-danger";
                                            } else if (($rowAttendencePunchDetails['out_time'] ?? null) == null && $days_notcompleted_work > 0) {
                                                $paName = "Pending";
                                                $paReason = "Assign work accepted/rejected by system is pending";
                                                $trClass = "table-warning";
                                            } else if (($rowAttendencePunchDetails['out_time'] ?? null) == null && $days_notcompleted_work == 0) {
                                                $paName = "Pending";
                                                $paReason = "Work not Assigned";
                                                $trClass = "table-info";
                                            } else if ($rowAttendencePunchDetails && ($rowAttendencePunchDetails['out_time'] ?? null) != null && ($rowAttendencePunchDetails['work_time'] ?? '') >= '08:00' && $days_notcompleted_work == 0) {
                                                $paName = "Present";
                                                $paReason = "Intime and Out time punch successfully and Assign work approved successfully by system";
                                                $trClass = "table-success";
                                            }
                                            ?>
                                            <tr class="<?php echo $trClass; ?>"
                                                onclick="window.open('reportAttendenceMonthWise?month=<?php echo $function->dataEncryption($currentMonth) ?>&year=<?php echo $function->dataEncryption($currentYear) ?>&userid=<?php echo $function->dataEncryption($userid) ?>', '_blank');"
                                                style="cursor:pointer;">
                                                <td>
                                                    <?php echo $userid; ?>
                                                    <a href="https://wa.me/91<?php echo $rowUser['mobile']; ?>"
                                                        target="_blank" class="btn btn-icon btn-sm btn-success ml-1"
                                                        onclick="event.stopPropagation();" title="WhatsApp"
                                                        style="padding: 2px 6px;"><i
                                                            class="fa-brands fa-whatsapp"></i></a>
                                                </td>
                                                <td><?php echo htmlspecialchars($branchName); ?></td>
                                                <td><?php echo htmlspecialchars($userName); ?></td>
                                                <td><?php echo !empty($rowAttendencePunchDetails['in_time']) ? date('h:i A', strtotime($rowAttendencePunchDetails['in_time'])) : ''; ?></td>
                                                <td><?php echo !empty($rowAttendencePunchDetails['inactive_start_time']) ? date('h:i A', strtotime($rowAttendencePunchDetails['inactive_start_time'])) : ''; ?></td>
                                                <td><?php echo !empty($rowAttendencePunchDetails['inactive_end_time']) ? date('h:i A', strtotime($rowAttendencePunchDetails['inactive_end_time'])) : ''; ?></td>
                                                <td><?php echo !empty($rowAttendencePunchDetails['out_time']) ? date('h:i A', strtotime($rowAttendencePunchDetails['out_time'])) : ''; ?></td>
                                                <td><?php echo (int) $hours . " hours " . (int) $minutes . " minutes"; ?>
                                                </td>
                                                <td><?php echo $previousMonthLeaveCount; ?></td>
                                                <td><?php echo $paName; ?></td>
                                                <td><?php echo $paReason; ?></td>
                                            </tr>
                                            <?php
                                            $attendenceCounter++;
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
<script>
	document.addEventListener('DOMContentLoaded', function () {
		const btnCsv = document.getElementById('btnCsvTodayAttendance');
		if (btnCsv) {
			btnCsv.addEventListener('click', function () {
				const tableEl = document.querySelector('#card-attendance-today table');
				if (!tableEl) return;
				let fileName = 'Today_Attendance_' + '<?php echo date("d_M_Y"); ?>' + '.csv';

				const rows = [];
				const trs = tableEl.querySelectorAll('thead tr, tbody tr');
				trs.forEach(tr => {
					const rowData = [];
					Array.from(tr.children).forEach(td => {
						let text = td.textContent.replace(/\s+/g, ' ').trim();
						text = text.replace(/"/g, '""');
						rowData.push('"' + text + '"');
					});
					rows.push(rowData.join(','));
				});

				const csv = rows.join('\r\n');
				const blob = new Blob(["\uFEFF" + csv], { type: 'text/csv;charset=utf-8;' });
				if (navigator.msSaveBlob) {
					navigator.msSaveBlob(blob, fileName);
				} else {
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
		}
	});
</script>