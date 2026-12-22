<?php
session_start();
include 'base/databaseConnection.php';
include 'base/helpers.php';

if (!isset($_SESSION['userDataLenstaxCrm']['user_id'])) {
    echo '<p class="text-danger">Unauthorized access.</p>';
    exit;
}
?>
<section id="headers">
    <div class="row" id="table-contexual">
        <div class="col-12">
            <div class="card border-danger dark-section p-0">
                <div class="card-header">
                    <h4 class="card-title">Service Due Date</h4>
                </div>
                <div class="card-content">
                    <div class="card-body card-dashboard">
                        <div class="table-responsive">
                            <table class="table zero-configuration" id="customer_table">
                                <thead>
                                    <tr class="table-primary">
                                        <th>Service Name</th>
                                        <th>Details</th>
                                        <th>Period</th>
                                        <th>No Of Days</th>
                                        <th>Due Date</th>
                                        <th>No Of Org.</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $noOfOrganization = 0;
                                    
                                    $serviceCountsMap = [];
                                    $qSrvCounts = mysqli_query($conn, "SELECT ss.service_id, COUNT(ss.organization_id) as cnt FROM service_subscribe ss JOIN organization_master om ON ss.organization_id=om.organization_id WHERE om.status='1' GROUP BY ss.service_id");
                                    if($qSrvCounts) {
                                        while($r = mysqli_fetch_assoc($qSrvCounts)) {
                                            $serviceCountsMap[$r['service_id']] = $r['cnt'];
                                        }
                                    }
                                    $group6Count = 0;
                                    $qG6 = mysqli_query($conn, "SELECT COUNT(ss.organization_id) as cnt FROM service_subscribe ss JOIN organization_master om ON ss.organization_id=om.organization_id WHERE ss.service_id IN (SELECT id FROM service_master WHERE service_group='6') AND om.status='1'");
                                    if($qG6) {
                                        $group6Count = mysqli_fetch_assoc($qG6)['cnt'] ?? 0;
                                    }
                                    
                                    $selectService = mysqli_query($conn, "select service_master.id,service_master.service_name,service_master.service_period,service_master.service_due_date,service_master.service_group,service_group_master.service_group_name from service_master join service_group_master on service_group_master.id=service_master.service_group where service_master.service_due_date_status='1' order by service_master.service_name asc");
                                    while ($rowService = mysqli_fetch_array($selectService)) {
                                        $finalDateChk = '';
                                        $dueDate = '';
                                        $datediff = 0;

                                        if ($rowService['service_period'] == "1") { // Monthly
                                            $currentMonth = date("m");
                                            $currentYear = date("Y");
                                            $dueDateMonth = ($currentMonth % 12) + 1;
                                            $dueDateYear = ($currentMonth == 12) ? $currentYear + 1 : $currentYear;
                                            
                                            $dateObj = DateTime::createFromFormat('!m', $currentMonth);
                                            $finalDateChk = $dateObj->format('F') . ", " . $currentYear;
                                            $dueDate = date('Y-m-d', mktime(0, 0, 0, $dueDateMonth, $rowService['service_due_date'], $dueDateYear));

                                        } else if ($rowService['service_period'] == "2") { // Quarterly
                                            $currentMonth = date("m");
                                            $currentYear = date("Y");
                                            if ($currentMonth >= 4 && $currentMonth <= 6) {
                                                $finalDateChk = "April-June, " . $currentYear;
                                                $dueDate = $currentYear . "-07-" . $rowService['service_due_date'];
                                            } else if ($currentMonth >= 7 && $currentMonth <= 9) {
                                                $finalDateChk = "July-September, " . $currentYear;
                                                $dueDate = $currentYear . "-10-" . $rowService['service_due_date'];
                                            } else if ($currentMonth >= 10 && $currentMonth <= 12) {
                                                $finalDateChk = "October-December, " . $currentYear;
                                                $dueDate = ($currentYear + 1) . "-01-" . $rowService['service_due_date'];
                                            } else { // Jan-Mar
                                                $finalDateChk = "January-March, " . $currentYear;
                                                $dueDate = $currentYear . "-04-" . $rowService['service_due_date'];
                                            }
                                        } else if ($rowService['service_period'] == "4") { // Yearly
                                            $dueDate = $rowService['service_due_date'];
                                            $finalDateChk = "April-March, " . (date('Y')-1) . "-" . date('Y');
                                        }

                                        if($dueDate) {
                                            $now = strtotime(date("Y-m-d"));
                                            $your_date = strtotime($dueDate);
                                            $datediff = $your_date - $now;
                                        }
                                        ?>
                                        <tr>
                                            <?php
                                            if ($rowService['service_group'] == "6") {
                                                $noOfOrganization = $group6Count;
                                                $link = ($rowService['id'] == "25") ? "serviceWiseDueDateOrganizationCCD" : "serviceWiseDueDateOrganizationCC";
                                                ?>
                                                <td><a href="<?php echo $link; ?>?valueIds=<?php echo $rowService['id']; ?>"
                                                        target="_blank"><?php echo htmlspecialchars($rowService['service_name']); ?></a></td>
                                                <?php
                                            } else {
                                                $noOfOrganization = $serviceCountsMap[$rowService['id']] ?? 0;
                                                ?>
                                                <td><a href="serviceWiseDueDateOrganization?valueIds=<?php echo $rowService['id']; ?>"
                                                        target="_blank"><?php echo htmlspecialchars($rowService['service_name']); ?></a></td>
                                                <?php
                                            }
                                            ?>
                                            <td><?php echo htmlspecialchars($rowService['service_group_name']); ?></td>
                                            <td><?php echo htmlspecialchars($finalDateChk); ?></td>
                                            <td><?php echo round($datediff / (60 * 60 * 24)); ?></td>
                                            <td><?php echo htmlspecialchars($dueDate); ?></td>
                                            <td>
                                                <?php
                                                echo $noOfOrganization;
                                                ?>
                                            </td>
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

