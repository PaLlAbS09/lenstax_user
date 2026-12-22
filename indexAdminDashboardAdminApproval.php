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
            <div class="card dark-section p-0">
                <div class="card-header">
                    <h4 class="card-title">Admin Approval For New Lead Organization</h4>
                </div>
                <div class="card-content">
                    <div class="card-body card-dashboard">
                        <div class="table-responsive">
                            <table class="table zero-configuration" id="user_table">
                                <thead>
                                    <tr class="table-primary">
                                        <th>Org. ID</th>
                                        <th>Org. Name</th>
                                        <th>Customer Name</th>
                                        <th>Lead Source</th>
                                        <th>Dedicated Manager</th>
                                        <th>Relationship Manager</th>
                                        <th>Opening Balance</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $counter = 1;
                                    $cate = mysqli_query($conn, "SELECT * FROM organization_master where status='2' ORDER BY organization_id DESC");

                                    $adminApprovalOrgs = [];
                                    $customerIds = [];
                                    while ($order = mysqli_fetch_assoc($cate)) {
                                        $adminApprovalOrgs[] = $order;
                                        if (!empty($order['customer_id'])) {
                                            $customerIds[] = $order['customer_id'];
                                        }
                                    }

                                    $customersMap = [];
                                    if (count($customerIds) > 0) {
                                        $customerIdsStr = "'" . implode("','", array_unique($customerIds)) . "'";
                                        $q = mysqli_query($conn, "SELECT customer_id, first_name, middle_name, last_name FROM customer_master WHERE customer_id IN ($customerIdsStr)");
                                        while ($r = mysqli_fetch_assoc($q)) {
                                            $customersMap[$r['customer_id']] = trim($r['first_name'] . " " . $r['middle_name'] . " " . $r['last_name']);
                                        }
                                    }

                                    $activeUsersList = [];
                                    $q = mysqli_query($conn, "select user_id,first_name,last_name from user_table where status='ACTIVE' order by first_name");
                                    while ($r = mysqli_fetch_assoc($q)) {
                                        $activeUsersList[] = $r;
                                    }

                                    foreach ($adminApprovalOrgs as $order) {
                                        $customerName = $customersMap[$order['customer_id']] ?? 'Unknown';
                                        ?>
                                        <tr class="dark-Text">
                                            <td class="product-name">
                                                <?php echo $order['organization_id']; ?>
                                                <input type="hidden" id="valueId<?php echo $counter; ?>"
                                                    value="<?php echo $function->dataEncryption($order['organization_id']); ?>">
                                            </td>
                                            <td><?php echo htmlspecialchars($order['organization_name']); ?></td>
                                            <td id="payment_amount">
                                                <?php echo htmlspecialchars($customerName); ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($order['based_on_lead']); ?></td>
                                            <td>
                                                <select name="selectManager<?php echo $order['organization_id']; ?>"
                                                    id="selectManager<?php echo $order['organization_id']; ?>"
                                                    class="form-control"
                                                    onchange="updateManager(<?php echo $order['organization_id']; ?>);">
                                                    <option value="">-- Select Dedicated Manager --</option>
                                                    <?php
                                                    foreach ($activeUsersList as $rowDirectManager) {
                                                        $isSelected = ($order['dedicated_manager'] == $rowDirectManager['user_id']) ? 'selected' : '';
                                                        ?>
                                                        <option value="<?php echo $rowDirectManager['user_id']; ?>" <?php echo $isSelected; ?>>
                                                            <?php echo htmlspecialchars($rowDirectManager['first_name'] . " " . $rowDirectManager['last_name']); ?>
                                                        </option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select
                                                    name="selectRelationshipManager<?php echo $order['organization_id']; ?>"
                                                    id="selectRelationshipManager<?php echo $order['organization_id']; ?>"
                                                    class="form-control"
                                                    onchange="updateRelationshipManager(<?php echo $order['organization_id']; ?>);">
                                                    <option value="">-- Select Relationship Manager --</option>
                                                    <?php
                                                    foreach ($activeUsersList as $rowRelationshipManager) {
                                                        $isSelected = ($order['relationship_manager'] == $rowRelationshipManager['user_id']) ? 'selected' : '';
                                                        ?>
                                                        <option value="<?php echo $rowRelationshipManager['user_id']; ?>" <?php echo $isSelected; ?>>
                                                            <?php echo htmlspecialchars($rowRelationshipManager['first_name'] . " " . $rowRelationshipManager['last_name']); ?>
                                                        </option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                            </td>
                                            <td><?php echo number_format($order['opening_balance'], 2); ?></td>
                                            <td class="product-action">
                                                <input type="button"
                                                    onclick="approveOrganization(<?php echo $counter; ?>);"
                                                    value="Approve"
                                                    class="btn mr-1 mb-1 btn-success btn-sm waves-effect waves-light">
                                                <input type="button"
                                                    onclick="declineOrganization(<?php echo $counter; ?>);"
                                                    value="Decline"
                                                    class="btn mr-1 mb-1 btn-warning btn-sm waves-effect waves-light">
                                            </td>
                                        </tr>
                                        <?php
                                        $counter++;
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

