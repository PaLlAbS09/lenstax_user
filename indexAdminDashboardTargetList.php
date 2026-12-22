<?php
session_start();
include 'base/databaseConnection.php';
include 'base/helpers.php';

if (!isset($_SESSION['userDataLenstaxCrm']['user_id'])) {
    echo '<p class="text-danger">Unauthorized access.</p>';
    exit;
}
?>
<section id="dashboard-ecommerce">
    <div class="row">
        <div class="col-12">
            <div class="card dark-section">
                <div class="card-header">
                    <h4 class="mb-0">Target List - <?php echo date("F, Y") ?></h4>
                </div>
                <div class="card-content">
                    <div class="table-responsive mt-1">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Employee Name</th>
                                    <th>Closing Balance<br>(This Financial Year)</th>
                                    <th>Target Amount By Admin</th>
                                    <th>Target Amount By Employee</th>
                                    <th>Total Professional Amount</th>
                                    <th>Forfeit Amount</th>
                                    <th>Received Professional Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $totalTargetByAdmin = 0.00;
                                $totalTargetByUser = 0.00;
                                $totalAchivementAmountUser = 0.00;
                                $totalClosingHandAmount = 0.00;
                                $totalForfeitAmount = 0.00;


                                if (date('m') > 3) {
                                    $firstDate = date("Y") . "-04-01";
                                } else {
                                    $year = date('Y') - 1;
                                    $firstDate = $year . "-04-01";
                                }
                                $lastDate = date("Y-m-t");

                                $walletData = [];
                                $qWallet = mysqli_query($conn, "SELECT user_id, SUM(collection_amount) as total FROM wallet_details WHERE transaction_type='Make Payment' AND status='0' AND collection_date BETWEEN '$firstDate' AND '$lastDate' GROUP BY user_id");
                                while ($w = mysqli_fetch_assoc($qWallet))
                                    $walletData[$w['user_id']] = $w['total'];

                                $targetData = [];
                                $qTarget = mysqli_query($conn, "SELECT user_id, target_amount_by_admin_org, target_amount_by_admin_upcoming_org, target_amount_by_admin_agent, target_amount_by_user_org, target_amount_by_user_upcoming_org, target_amount_by_user_agent FROM set_monthly_target WHERE target_year='" . date("Y") . "' AND target_month='" . date("m") . "'");
                                while ($t = mysqli_fetch_assoc($qTarget))
                                    $targetData[$t['user_id']] = $t;

                                $invRegData = [];
                                $qInvReg = mysqli_query($conn, "SELECT ipd.received_by, SUM(ipd.total_professional_fees) as pf, SUM(ipd.forfeit_amount) as fa FROM invoice_payment_details ipd JOIN organization_master om ON ipd.organization_id = om.organization_id WHERE om.create_on < '" . date("Y-m") . "-06 00:00:00' AND ipd.payment_date LIKE '" . date("Y-m") . "-%' GROUP BY ipd.received_by");
                                while ($i = mysqli_fetch_assoc($qInvReg))
                                    $invRegData[$i['received_by']] = $i;

                                $invUpData = [];
                                $qInvUp = mysqli_query($conn, "SELECT ipd.received_by, SUM(ipd.total_professional_fees) as pf, SUM(ipd.forfeit_amount) as fa FROM invoice_payment_details ipd JOIN organization_master om ON ipd.organization_id = om.organization_id WHERE om.create_on > '" . date("Y-m") . "-05 23:59:59' AND ipd.payment_date LIKE '" . date("Y-m") . "-%' GROUP BY ipd.received_by");
                                while ($i = mysqli_fetch_assoc($qInvUp))
                                    $invUpData[$i['received_by']] = $i;

                                $agentData = [];
                                $qAgent = mysqli_query($conn, "SELECT user_id, SUM(income_amount) as total FROM agent_data_table WHERE invoice_date LIKE '" . date("Y-m") . "-%' GROUP BY user_id");
                                while ($a = mysqli_fetch_assoc($qAgent))
                                    $agentData[$a['user_id']] = $a['total'];

                                $selectUser = mysqli_query($conn, "select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029','1000076','1000089','1000099') order by user_id asc");
                                while ($rowUser = mysqli_fetch_array($selectUser)) {
                                    $closingHandAmount = $walletData[$rowUser['user_id']] ?? 0.00;
                                    $totalClosingHandAmount += $closingHandAmount;

                                    $rowMonthlyTarget = $targetData[$rowUser['user_id']] ?? ['target_amount_by_admin_org' => 0, 'target_amount_by_admin_upcoming_org' => 0, 'target_amount_by_admin_agent' => 0, 'target_amount_by_user_org' => 0, 'target_amount_by_user_upcoming_org' => 0, 'target_amount_by_user_agent' => 0];
                                    $totalTargetByAdmin = $totalTargetByAdmin + $rowMonthlyTarget['target_amount_by_admin_org'];

                                    $achivementAmountUser = "0.00";
                                    $forfeitAmount = "0.00";

                                    $invR = $invRegData[$rowUser['user_id']] ?? ['pf' => 0, 'fa' => 0];
                                    $invU = $invUpData[$rowUser['user_id']] ?? ['pf' => 0, 'fa' => 0];
                                    $agtT = $agentData[$rowUser['user_id']] ?? 0;

                                    $achivementAmountUser = $invR['pf'] + $invU['pf'] + $agtT;
                                    $forfeitAmount = $invR['fa'] + $invU['fa'];

                                    $receivedMoney = $achivementAmountUser - $forfeitAmount;
                                    $totalAchivementAmountUser = $totalAchivementAmountUser + $achivementAmountUser;
                                    $totalForfeitAmount = $totalForfeitAmount + $forfeitAmount;

                                    $totalreceivedMoney = $totalAchivementAmountUser - $totalForfeitAmount;
                                    ?>
                                    <tr>
                                        <td class="p-1">
                                            <ul class="list-unstyled users-list m-0  d-flex align-items-center">
                                                <li data-toggle="tooltip" data-popup="tooltip-custom"
                                                    data-placement="bottom"
                                                    data-original-title="<?php echo htmlspecialchars($rowUser['first_name'] . " " . $rowUser['middle_name'] . " " . $rowUser['last_name']); ?>"
                                                    class="avatar pull-up">
                                                    <img class="media-object rounded-circle"
                                                        src="<?php echo !empty($rowUser['image_file']) ? 'userImage/' . $rowUser['image_file'] : '../../../app-assets/images/portrait/small/avatar-s-11.jpg'; ?>"
                                                        alt="Avatar" height="30" width="30">
                                                </li>
                                            </ul>
                                        </td>
                                        <td><a href="employeeLedgerDetailsPresentMonth?value=<?php echo $function->dataEncryption($rowUser['user_id']); ?>"
                                                target="_blank"><?php echo htmlspecialchars($rowUser['first_name'] . " " . $rowUser['middle_name'] . " " . $rowUser['last_name']); ?></a>
                                        </td>
                                        <td><a href="employeeLedgerDetailsPresentMonth?value=<?php echo $function->dataEncryption($rowUser['user_id']); ?>"
                                                target="_blank"><?php echo number_format($closingHandAmount, 2, ".", ""); ?></a>
                                        </td>
                                        <td><a href="setTargetPresentMonth?id=<?php echo $function->dataEncryption($rowUser['user_id']); ?>"
                                                target="_blank" data-toggle="popover"
                                                data-content="From Organization - <?php echo $rowMonthlyTarget['target_amount_by_admin_org']; ?>. From Upcoming Organization - <?php echo $rowMonthlyTarget['target_amount_by_admin_upcoming_org']; ?>. From Agent - <?php echo $rowMonthlyTarget['target_amount_by_admin_agent']; ?>"
                                                data-trigger="hover"
                                                data-original-title="Target Set By You"><?php echo number_format($rowMonthlyTarget['target_amount_by_admin_org'] + $rowMonthlyTarget['target_amount_by_admin_upcoming_org'] + $rowMonthlyTarget['target_amount_by_admin_agent'], 2, ".", ""); ?></a>
                                        </td>
                                        <td><a href="setTargetPresentMonthForOrganization?id=<?php echo $function->dataEncryption($rowUser['user_id']); ?>"
                                                target="_blank" data-toggle="popover"
                                                data-content="From Organization - <?php echo $rowMonthlyTarget['target_amount_by_user_org']; ?>. From Upcoming Organization - <?php echo $rowMonthlyTarget['target_amount_by_user_upcoming_org']; ?>. From Agent - <?php echo $rowMonthlyTarget['target_amount_by_user_agent']; ?>"
                                                data-trigger="hover"
                                                data-original-title="Target Set By Employee"><?php echo number_format($rowMonthlyTarget['target_amount_by_user_org'] + $rowMonthlyTarget['target_amount_by_user_upcoming_org'] + $rowMonthlyTarget['target_amount_by_user_agent'], 2, ".", ""); ?></a>
                                        </td>
                                        <td><a href="reportCollectionForPreviousMonth?id=<?php echo $function->dataEncryption($rowUser['user_id']); ?>"
                                                target="_blank"><?php echo number_format($achivementAmountUser, 2, ".", ""); ?></a>
                                        </td>
                                        <td><a class="text-danger"
                                                href="reportCollectionForPreviousMonth?id=<?php echo $function->dataEncryption($rowUser['user_id']); ?>"
                                                target="_blank"><?php echo number_format($forfeitAmount, 2, ".", ""); ?></a>
                                        </td>
                                        <td><a class="text-success"
                                                href="reportCollectionForPreviousMonth?id=<?php echo $function->dataEncryption($rowUser['user_id']); ?>"
                                                target="_blank"><?php echo number_format($receivedMoney, 2, ".", ""); ?></a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th></th>
                                    <th>Total </th>
                                    <th><?php echo number_format($totalClosingHandAmount, 2, ".", ""); ?></th>
                                    <th><?php echo number_format($totalTargetByAdmin, 2, ".", ""); ?></th>
                                    <th><?php echo number_format($totalTargetByUser, 2, ".", ""); ?></th>
                                    <th><?php echo number_format($totalAchivementAmountUser, 2, ".", ""); ?></th>
                                    <th class="text-danger">
                                        <?php echo number_format($totalForfeitAmount, 2, ".", ""); ?>
                                    </th>
                                    <th class="text-success">
                                        <?php echo number_format($totalreceivedMoney, 2, ".", ""); ?>
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

