<?php
session_start();
include 'base/databaseConnection.php';
include 'base/helpers.php'; // Assuming your dataEncryption function is here

if (!isset($_SESSION['userDataLenstaxCrm']['user_id'])) {
    echo '<p class="text-danger">Unauthorized access.</p>';
    exit;
}
?>
<div class="card-header" style="padding-bottom: 1.5rem;">
    <h4 class="mb-0">নিচের এই সমস্ত ক্লাইন্ট দের এই সার্ভিসগুলো করা হয়নি বা বাকি আছে</h4>
    <a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"
            style="font-family: FontAwesome, Bangla962, sans-serif;"></i></a>
    <div class="heading-elements">
        <ul class="list-inline mb-0">
            <li><a data-action="collapse" class=""><i class="feather icon-chevron-down"
                        style="font-family: feather, Bangla962, sans-serif;"></i></a></li>
        </ul>
    </div>
</div>
<div class="card-content collapse show" style="">
    <div class="card-body">
        <section id="dashboard-unfinished-services">
            <style>
                .icon-btn-grid .icon-btn { cursor: pointer; }
                .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.6); z-index: 1050; display: flex; align-items: center; justify-content: center; visibility: hidden; opacity: 0; transition: visibility 0s linear 0.2s, opacity 0.2s linear; }
                .modal-content-custom { background: white; border-radius: 8px; width: 90%; max-width: 800px; max-height: 90vh; display: flex; flex-direction: column; box-shadow: 0 5px 15px rgba(0,0,0,0.5); }
                .modal-header-custom { padding: 1rem; border-bottom: 1px solid #dee2e6; display: flex; justify-content: space-between; align-items: center; }
                .modal-header-custom h5 { margin: 0; font-size: 1.25rem; color: #333; }
                .modal-header-custom .close { border: none; background: transparent; font-size: 1.5rem; cursor: pointer; }
                .modal-body-custom { padding: 1rem; overflow-y: auto; color: #333; }
            </style>
            <script>
                function showUnfinishedListModal(managerId, serviceType) {
                    const listContent = $(`#${serviceType}-list-${managerId}`).html();
                    if (listContent) {
                        const modal = $('#unfinished-services-modal');
                        modal.find('.modal-body-custom').html(listContent);
                        modal.css({'visibility': 'visible', 'opacity': '1', 'transition-delay': '0s'});
                    }
                }
                function closeUnfinishedListModal() {
                    const modal = $('#unfinished-services-modal');
                    modal.css({'visibility': 'hidden', 'opacity': '0', 'transition-delay': '0.2s'});
                }
            </script>
            <div class="row">
                <?php
                function render_org_list_content($orgs, $title, $function) {
                    if (empty($orgs)) return '';
                    $html = "<h4 class='card-title' style='font-size:15px; color:#333; margin-bottom:1rem;'>{$title}</h4>";
                    $html .= "<div class='table-responsive'><table class='table table-striped table-bordered table-sm mb-0'><thead><tr class='table-secondary'><th>Org ID</th><th>Organization Name</th><th>Action</th></tr></thead><tbody>";
                    foreach ($orgs as $row) {
                        $encId = $function->dataEncryption($row['organization_id']);
                        $html .= "<tr><td>{$row['organization_id']}</td><td>{$row['organization_name']}</td><td><a href='manageOrganization?activeTab=information&value={$encId}' target='_blank' class='btn btn-sm btn-info'><i class='feather icon-eye'></i> View</a></td></tr>";
                    }
                    $html .= "</tbody></table></div>";
                    return $html;
                }

                // --- Refactored Logic to group by Manager ---
                $managerData = [];
                $userQuery = mysqli_query($conn, "SELECT user_id, first_name, middle_name, last_name FROM user_table WHERE status='ACTIVE'");
                while ($user = mysqli_fetch_assoc($userQuery)) {
                    $managerData[$user['user_id']] = [
                        'name' => trim($user['first_name'] . " " . $user['middle_name'] . " " . $user['last_name']),
                        'msme' => [], 'trade' => [], 'ptax' => [], 'it' => [], 'it_not_add' => []
                    ];
                }

                $base_condition = "status='1' AND based_on_lead NOT IN ('Upcoming New') AND dedicated_manager IS NOT NULL AND dedicated_manager != ''";

                // MSME
                $msmeQ = mysqli_query($conn, "SELECT organization_id, organization_name, dedicated_manager FROM organization_master WHERE $base_condition AND organization_id NOT IN (SELECT organization_id FROM order_product_details WHERE product_id='53')");
                if ($msmeQ) while ($r = mysqli_fetch_assoc($msmeQ)) if (isset($managerData[$r['dedicated_manager']])) $managerData[$r['dedicated_manager']]['msme'][] = $r;

                // Trade License
                $tradeQ = mysqli_query($conn, "SELECT organization_id, organization_name, dedicated_manager FROM organization_master WHERE $base_condition AND organization_id NOT IN (SELECT organization_id FROM order_product_details WHERE product_id='73')");
                if ($tradeQ) while ($r = mysqli_fetch_assoc($tradeQ)) if (isset($managerData[$r['dedicated_manager']])) $managerData[$r['dedicated_manager']]['trade'][] = $r;

                // P-TAX
                $ptaxQ = mysqli_query($conn, "SELECT organization_id, organization_name, dedicated_manager FROM organization_master WHERE $base_condition AND organization_ptax=''");
                if ($ptaxQ) while ($r = mysqli_fetch_assoc($ptaxQ)) if (isset($managerData[$r['dedicated_manager']])) $managerData[$r['dedicated_manager']]['ptax'][] = $r;

                // IT File Not Add
                $itNotAddQ = mysqli_query($conn, "SELECT organization_id, organization_name, dedicated_manager FROM organization_master WHERE $base_condition AND organization_id NOT IN (SELECT DISTINCT organization_id FROM service_subscribe ss JOIN service_master sm ON ss.service_id = sm.id WHERE sm.service_group = '3')");
                if ($itNotAddQ) while ($r = mysqli_fetch_assoc($itNotAddQ)) if (isset($managerData[$r['dedicated_manager']])) $managerData[$r['dedicated_manager']]['it_not_add'][] = $r;

                // IT File
                $year2 = (intval(date('m')) <= 6) ? intval(date('Y')) - 1 : intval(date('Y'));
                $itFileQuery = "
                    SELECT om.organization_id, om.organization_name, om.dedicated_manager
                    FROM organization_master om
                    INNER JOIN service_subscribe ss ON om.organization_id = ss.organization_id
                    INNER JOIN service_master sm ON ss.service_id = sm.id AND sm.service_group = '3'
                    LEFT JOIN (
                        SELECT service_subscribe_id, MAX(CAST(SUBSTRING_INDEX(for_period, '-', -1) AS UNSIGNED)) as last_year
                        FROM service_subscribe_log
                        GROUP BY service_subscribe_id
                    ) as last_filing ON ss.service_subscribe_id = last_filing.service_subscribe_id
                    WHERE om.status='1' AND om.based_on_lead NOT IN ('Upcoming New') AND om.dedicated_manager IS NOT NULL AND om.dedicated_manager != ''
                    AND COALESCE(last_filing.last_year, 0) < $year2
                ";
                $itFileResult = mysqli_query($conn, $itFileQuery);
                if ($itFileResult) {
                    while ($row = mysqli_fetch_assoc($itFileResult)) {
                        if (isset($managerData[$row['dedicated_manager']])) {
                            $managerData[$row['dedicated_manager']]['it'][] = $row;
                        }
                    }
                }

                foreach ($managerData as $managerId => $manager) {
                    $msmeCount = count($manager['msme']);
                    $tradeCount = count($manager['trade']);
                    $ptaxCount = count($manager['ptax']);
                    $itCount = count($manager['it']);
                    $itNotAddCount = count($manager['it_not_add']);
                    if ($msmeCount == 0 && $tradeCount == 0 && $ptaxCount == 0 && $itCount == 0 && $itNotAddCount == 0) continue;
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm mb-4" style="border-left: 4px solid #1e3a8a;">
                        <div class="card-header bg-light py-2">
                            <h5 class="card-title mb-0 font-weight-bold" style="font-size: 1rem;"><?php echo htmlspecialchars($manager['name']); ?></h5>
                        </div>
                        <div class="card-body" style="padding-bottom: 0.5rem;">
                            <div class="icon-btn-grid" style="grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 1rem;">
                                <div class="icon-btn btn-grad-common btn-grad-1" onclick="showUnfinishedListModal('<?php echo $managerId; ?>', 'msme')">
                                    <span style="font-size: 1.5rem; font-weight: bold;"><?php echo $msmeCount; ?></span>
                                    <span class="btn-text">MSME Pending</span>
                                </div>
                                <div class="icon-btn btn-grad-common btn-grad-5" onclick="showUnfinishedListModal('<?php echo $managerId; ?>', 'trade')">
                                    <span style="font-size: 1.5rem; font-weight: bold;"><?php echo $tradeCount; ?></span>
                                    <span class="btn-text">Trade License</span>
                                </div>
                                <div class="icon-btn btn-grad-common btn-grad-4" onclick="showUnfinishedListModal('<?php echo $managerId; ?>', 'ptax')">
                                    <span style="font-size: 1.5rem; font-weight: bold;"><?php echo $ptaxCount; ?></span>
                                    <span class="btn-text">P-TAX Pending</span>
                                </div>
                                <div class="icon-btn btn-grad-common btn-grad-7" onclick="showUnfinishedListModal('<?php echo $managerId; ?>', 'it')">
                                    <span style="font-size: 1.5rem; font-weight: bold;"><?php echo $itCount; ?></span>
                                    <span class="btn-text">IT File Pending</span>
                                </div>
                                <div class="icon-btn btn-grad-common btn-grad-8" onclick="showUnfinishedListModal('<?php echo $managerId; ?>', 'it_not_add')">
                                    <span style="font-size: 1.5rem; font-weight: bold;"><?php echo $itNotAddCount; ?></span>
                                    <span class="btn-text">IT File Not Add</span>
                                </div>
                            </div>
                            <!-- Hidden divs to store list content for the modal -->
                            <div style="display:none;" id="msme-list-<?php echo $managerId; ?>"><?php echo render_org_list_content($manager['msme'], 'MSME Registration Pending', $function); ?></div>
                            <div style="display:none;" id="trade-list-<?php echo $managerId; ?>"><?php echo render_org_list_content($manager['trade'], 'Trade License Pending', $function); ?></div>
                            <div style="display:none;" id="ptax-list-<?php echo $managerId; ?>"><?php echo render_org_list_content($manager['ptax'], 'P-TAX Pending', $function); ?></div>
                            <div style="display:none;" id="it-list-<?php echo $managerId; ?>"><?php echo render_org_list_content($manager['it'], 'IT File Pending', $function); ?></div>
                            <div style="display:none;" id="it_not_add-list-<?php echo $managerId; ?>"><?php echo render_org_list_content($manager['it_not_add'], 'IT File Not Added', $function); ?></div>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
            <!-- Modal Structure -->
            <div id="unfinished-services-modal" class="modal-overlay" onclick="closeUnfinishedListModal()">
                <div class="modal-content-custom" onclick="event.stopPropagation();">
                    <div class="modal-header-custom">
                        <h5>Pending Organizations</h5>
                        <button type="button" class="close" onclick="closeUnfinishedListModal()">&times;</button>
                    </div>
                    <div class="modal-body-custom">
                        <!-- Content will be injected here -->
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>