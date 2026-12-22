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
                    <h4 class="mb-0">Cash Transaction - <?php echo date("d F, Y") ?></h4>
                    <p><b><a href="tenDaysCashTransaction" target="_blank">Click Here</a> For Previous 10 Days
                            Transaction</b></p>
                </div>
                <div class="card-content">
                    <div class="table-responsive mt-1">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr class="table-primary">
                                    <th>#</th>
                                    <th>Employee Name</th>
                                    <th>Item/Organization</th>
                                    <th>Perticuler</th>
                                    <th>Debit</th>
                                    <th>Credit</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $todayDateAdmin = date("Y-m-d");
                                $counterIncomeExpense = 1;
                                $totalIncome = 0;
                                $totalExpense = 0;
                                $selectIncomeExpense = mysqli_query($conn, "select * from income_expense_details where transaction_date between '" . $todayDateAdmin . "' and '" . $todayDateAdmin . "'");

                                $transactions = [];
                                $addedByIds = [];
                                while ($rowIncomeExpense = mysqli_fetch_array($selectIncomeExpense)) {
                                    $transactions[] = $rowIncomeExpense;
                                    $addedByIds[] = $rowIncomeExpense['added_by'];
                                }

                                $addedByMap = [];
                                if (count($addedByIds) > 0) {
                                    $addedByIdsStr = "'" . implode("','", array_unique($addedByIds)) . "'";
                                    $q = mysqli_query($conn, "SELECT user_id, first_name, middle_name, last_name FROM user_table WHERE user_id IN ($addedByIdsStr)");
                                    while ($r = mysqli_fetch_assoc($q)) {
                                        $addedByMap[$r['user_id']] = trim($r['first_name'] . " " . $r['middle_name'] . " " . $r['last_name']);
                                    }
                                }

                                foreach ($transactions as $rowIncomeExpense) {
                                    $totalIncome = $totalIncome + $rowIncomeExpense['credit_amount'];
                                    $totalExpense = $totalExpense + $rowIncomeExpense['debit_amount'];
                                    $userName = $addedByMap[$rowIncomeExpense['added_by']] ?? 'Unknown';

                                    $rowClass = $rowIncomeExpense['transaction_type'] == "Expense" ? "table-danger" : "table-success";
                                    ?>
                                    <tr class="<?php echo $rowClass; ?>">
                                        <td><?php echo $counterIncomeExpense; ?></td>
                                        <td><?php echo htmlspecialchars($userName); ?></td>
                                        <td>
                                            <?php if ($rowIncomeExpense['transaction_type'] == "Expense"): ?>
                                                <?php echo htmlspecialchars($rowIncomeExpense['transaction_id']); ?>
                                            <?php else: ?>
                                                <a href="taxInvoice?value=<?php echo $function->dataEncryption($rowIncomeExpense['transaction_id']); ?>"
                                                    target="_blank"><?php echo htmlspecialchars($rowIncomeExpense['transaction_id']); ?></a>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($rowIncomeExpense['particular_details']); ?></td>
                                        <td><?php echo number_format($rowIncomeExpense['debit_amount'], 2); ?></td>
                                        <td><?php echo number_format($rowIncomeExpense['credit_amount'], 2); ?></td>
                                        <td><?php echo htmlspecialchars($rowIncomeExpense['remarks']); ?></td>
                                    </tr>
                                    <?php
                                    $counterIncomeExpense++;
                                }
                                ?>
                            </tbody>
                            <tfoot>
                                <tr class="table-primary">
                                    <td colspan="4">Total</td>
                                    <td class="table-danger"><?php echo number_format($totalExpense, 2, ".", ""); ?></td>
                                    <td class="table-success"><?php echo number_format($totalIncome, 2, ".", ""); ?></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

