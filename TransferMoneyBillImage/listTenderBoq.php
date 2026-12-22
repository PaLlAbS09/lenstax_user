<?php 
    // This file is now a module included in tenderManagementList.php
    if(in_array(83, $user_roles) || $_SESSION[$counterSessionName]['user_role'] == 44) 
    {		
        $subPageName = "Published Tenders";

        // Fetch all tenders
        $tenders = [];
        $query = mysqli_query($conn, "SELECT tm.*, s.site_name, v.organization_name as winner_name, ta.total_amount as winning_amount
                                        FROM ".$boqTenderMaster." tm 
                                        LEFT JOIN ".$siteManagerTbl." s ON tm.project_id = s.id
                                        LEFT JOIN ".$tenderApplications." ta ON tm.id = ta.tender_id AND ta.financial_status = 'Winner'
                                        LEFT JOIN ".$masterVendordetails." v ON ta.vendor_id = v.id
                                        ORDER BY tm.id DESC");
        while($row = mysqli_fetch_array($query)) {
            $tenders[] = $row;
        }
?>
        <div class="card shadow-sm rounded mt-2">
            <div class="card-header bg-gradient-primary d-flex justify-content-between align-items-center pb-1">
                <h4 class="card-title text-white mb-0"><i class="feather icon-list"></i> Manage Published Tenders</h4>
                <a href="tenderBoqPublish" class="btn btn-success shadow-sm font-weight-bold"><i class="feather icon-plus"></i> Publish New Tender</a>
            </div>
            <div class="card-content">
                <div class="card-body p-0 mt-1">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-uppercase">Reference No</th>
                                    <th class="text-uppercase">Tender Title</th>
                                    <th class="text-uppercase">Project</th>
                                    <th class="text-center text-uppercase">Category</th>
                                    <th class="text-center text-uppercase">Duration</th>
                                    <th class="text-center text-uppercase">Winner Details</th>
                                    <th class="text-center text-uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(count($tenders) > 0) { 
                                    foreach($tenders as $t) { ?>
                                    <tr>
                                        <td class="font-weight-bold text-primary align-middle"><?php echo $t['tender_reference_no']; ?></td>
                                        <td class="font-weight-bold align-middle"><?php echo $t['tender_title']; ?></td>
                                        <td class="align-middle"><?php echo $t['site_name']; ?></td>
                                        <td class="text-center align-middle"><span class="badge badge-light-info"><?php echo $t['category']; ?></span></td>
                                        <td class="text-center align-middle">
                                            <div class="d-flex flex-column align-items-center">
                                                <span class="badge badge-light-success mb-1">S: <?php echo date('d-M-y', strtotime($t['start_date'])); ?></span>
                                                <span class="badge badge-light-danger">E: <?php echo date('d-M-y', strtotime($t['end_date'])); ?></span>
                                            </div>
                                        </td>
                                        <td class="text-center align-middle">
                                            <?php if(!empty($t['winner_name'])) { ?>
                                                <div class="small">
                                                    <span class="badge badge-success mb-1" style="white-space: normal;"><i class="feather icon-award"></i> <?php echo htmlspecialchars($t['winner_name']); ?></span><br>
                                                    <span class="badge badge-light-success font-weight-bold">₹<?php echo number_format($t['winning_amount'], 2); ?></span>
                                                    <div class="mt-1">
                                                        <a href="generateAwardPdf?tender_id=<?php echo $function->dataEncryption($t['id']); ?>" target="_blank" class="btn btn-sm btn-outline-danger shadow-sm" title="Download Award PDF"><i class="feather icon-file-text"></i> Award PDF</a>
                                                    </div>
                                                </div>
                                            <?php } else { ?>
                                                <span class="badge badge-light-secondary">Not Awarded</span>
                                            <?php } ?>
                                        </td>
                                        <td class="text-center align-middle">
                                            <div class="d-inline-flex">
                                            <a href="editTenderBoqDetails?id=<?php echo $t['id']; ?>" class="btn btn-sm btn-warning shadow-sm mr-1" title="Edit">
                                                <i class="feather icon-edit"></i> Edit
                                            </a>
                                            <a href="https://tictoinfra.com/tenderDetails/<?php echo $t['tender_url']; ?>" target="_blank" class="btn btn-sm btn-primary shadow-sm mr-1" title="View on Website">
                                                <i class="feather icon-external-link"></i> Website
                                            </a>
                                            <button type="button" class="btn btn-sm btn-info shadow-sm show-bidders-btn" data-tender-id="<?php echo $t['id']; ?>" data-toggle="modal" data-target="#biddersModal" title="Show Bidders">
                                                <i class="feather icon-users"></i> Bidders
                                            </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php } 
                                } else { ?>
                                    <tr><td colspan="7" class="text-center p-3 text-muted"><i class="feather icon-alert-circle"></i> No tenders found.</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bidders Modal -->
        <div class="modal fade" id="biddersModal" tabindex="-1" role="dialog" aria-labelledby="biddersModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
                <div class="modal-content shadow-lg border-0">
                    <div class="modal-header bg-gradient-primary">
                        <h5 class="modal-title text-white" id="biddersModalLabel"><i class="feather icon-users"></i> Bidder Details</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-3" id="biddersModalBody">
                        <div class="text-center p-4"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div></div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            $(document).ready(function() {
                $('.show-bidders-btn').click(function() {
                    var tenderId = $(this).data('tender-id');
                    $('#biddersModalBody').html('<div class="text-center"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div></div>');
                    
                    $.ajax({
                        url: 'fetchBidders',
                        type: 'POST',
                        data: { tender_id: tenderId },
                        success: function(response) {
                            $('#biddersModalBody').html(response);
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            let errorMsg = 'Error fetching bidder details. Please try again.';
                            if (jqXHR.status === 401) { // Handle unauthorized access
                                errorMsg = jqXHR.responseText;
                            }
                            $('#biddersModalBody').html('<div class="alert alert-danger text-center">' + errorMsg + '</div>');
                        }
                    });
                });
            });
        </script>
<?php
    }
?>