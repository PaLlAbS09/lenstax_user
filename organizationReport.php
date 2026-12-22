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
        // Assuming config/database.php establishes the $conn mysqli connection object.

    	// Assuming role 32 is appropriate for users who can view organization reports.
    	if(in_array(32, $user_roles))
		{
			$mainPageName = "Reports";
			$subPageName = "Organization Report";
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
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/datatable/datatables.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/select/select2.min.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
		<link rel="stylesheet" type="text/css" href="assets/css/style.css">
		<style>
		  body {
			background-color: #f0f2f5;
		  }
		  .card {
			border: none;
			border-radius: 15px;
			box-shadow: 0 4px 25px 0 rgba(0,0,0,0.1);
		  }
		  .card-header {
			background: linear-gradient(135deg, #7367F0 0%, #CE9FFC 100%);
			border-radius: 15px 15px 0 0 !important;
			padding: 1.5rem;
		  }
		  .card-title {
			color: white !important;
			font-weight: 600;
		  }
		  .table thead th {
			background-color: #f8f9fa;
			color: #7367F0;
			font-weight: 700;
			text-transform: uppercase;
			font-size: 0.85rem;
			border-bottom: 2px solid #7367F0;
		  }
		  .btn-gradient-primary {
			background: linear-gradient(135deg, #7367F0 0%, #CE9FFC 100%) !important;
			border: none;
			box-shadow: 0 4px 15px rgba(115, 103, 240, 0.4);
		  }
		  .ajax-result {
		  position: absolute;
		  top: 60px;
		  left: 0;
		  /* transform: translate(7%, 69%); */
		  z-index: 3;
		  min-height: 125px;
		  max-height: 500px;
		  overflow-y: scroll;
		  min-width: 178px;
		  }
		  .list-group-item {
		  border: 0;
		  }
		</style>
	</head>
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
		<?php include 'base/header.php'; ?>
		<?php include 'base/menubar.php'; ?>
		<div class="app-content content">
			<div class="content-overlay"></div>
			<div class="header-navbar-shadow"></div>
			<div class="content-wrapper">
				<?php include 'base/breadcrumb.php'; ?>
				<div class="content-header row"></div>
				<div class="content-body">
					<section id="organization-report">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header" style="padding: 10px;">
										<h4 class="card-title" style="margin-left: 10px;"><?php echo $subPageName; ?></h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
                                            <form method="GET" action="">
                                                <div class="form-group row align-items-center">
                                                    <label for="dedicated_manager_filter" class="col-sm-2 col-form-label">Dedicated Manager:</label>
                                                    <div class="col-sm-4">
                                                        <select class="form-control select2" id="dedicated_manager_filter" name="dedicated_manager_id">
                                                            <option value="">All Managers</option>
                                                            <?php
                                                                $selected_manager_id = isset($_GET['dedicated_manager_id']) ? $_GET['dedicated_manager_id'] : '';

                                                                $managers_query = mysqli_query($conn, "SELECT user_id, first_name, last_name FROM user_table WHERE status='ACTIVE' ORDER BY first_name ASC");
                                                                while($manager = mysqli_fetch_assoc($managers_query)) {
                                                                    $selected = ($manager['user_id'] == $selected_manager_id) ? 'selected' : '';
                                                                    echo "<option value='{$manager['user_id']}' {$selected}>" . htmlspecialchars($manager['first_name'] . ' ' . $manager['last_name']) . "</option>";
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-sm-6 text-right">
                                                        <button type="button" class="btn btn-success" id="whatsappReportBtn" disabled>
                                                            <i class="fab fa-whatsapp"></i> Send Report via WhatsApp
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
											<div class="table-responsive mt-3">
												<table class="table zero-configuration" id="organizationReportTable">
													<thead>
														<tr>
															<th>Business Name</th>
															<th>Phone Number</th>
															<th>Address</th>
															<th>Dedicated Manager</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$organizations_data = []; // To store data for WhatsApp
														$whatsapp_mobile_number = '';

                                                        // Assuming 'organization_master' table has 'organization_name', 'phone_number', and 'address' columns.
                                                        // If these columns have different names, please adjust the query accordingly.
														$sql = "SELECT om.organization_name, cm.mobile AS phone_number, cm.address, om.dedicated_manager, ut.first_name AS manager_first_name, ut.last_name AS manager_last_name, ut.mobile AS manager_mobile
																FROM organization_master om
																LEFT JOIN user_table ut ON om.dedicated_manager = ut.user_id
                                                                LEFT JOIN customer_master cm ON om.customer_id = cm.customer_id
																WHERE om.status='1'";

														if (!empty($selected_manager_id)) {
															$sql .= " AND om.dedicated_manager = '" . mysqli_real_escape_string($conn, $selected_manager_id) . "'";

                                                            // Fetch the mobile number of the selected dedicated manager for WhatsApp
                                                            $manager_mobile_query = mysqli_query($conn, "SELECT mobile FROM user_table WHERE user_id = '" . mysqli_real_escape_string($conn, $selected_manager_id) . "' AND status='ACTIVE'");
                                                            if ($manager_mobile_row = mysqli_fetch_assoc($manager_mobile_query)) {
                                                                $whatsapp_mobile_number = $manager_mobile_row['mobile'];
                                                            }
														}

														$sql .= " ORDER BY om.organization_name ASC";

														$result = mysqli_query($conn, $sql);

														if ($result) {
															if (mysqli_num_rows($result) > 0) {
																while($row = mysqli_fetch_assoc($result)) {
                                                                    $organizations_data[] = $row; // Store for WhatsApp message
														?>
															<tr>
																<td><?php echo htmlspecialchars($row['organization_name'] ?? 'N/A'); ?></td>
																<td><?php echo htmlspecialchars($row['phone_number'] ?? 'N/A'); ?></td>
																<td><?php echo htmlspecialchars($row['address'] ?? 'N/A'); ?></td>
																<td><?php echo htmlspecialchars(($row['manager_first_name'] ?? '') . ' ' . ($row['manager_last_name'] ?? '')); ?></td>
															</tr>
														<?php
																}
															} else {
																echo "<tr><td colspan='4'>No organizations found for the selected criteria.</td></tr>";
															}
														} else {
															echo "<tr><td colspan='4'>Error fetching data: " . mysqli_error($conn) . "</td></tr>";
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

		<!-- WhatsApp Recipient Selection Modal -->
		<div class="modal fade" id="whatsappRecipientModal" tabindex="-1" role="dialog" aria-labelledby="whatsappRecipientModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="whatsappRecipientModalLabel">Select WhatsApp Recipients</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button> 
					</div>
					<div class="modal-body">
						<form id="whatsappRecipientForm">
							<div class="form-group">
								<label for="whatsapp_recipients">Select Recipients:</label>
								<select class="form-control select2" id="whatsapp_recipients" style="width: 100%;">
                                    <option value="">Select Recipient</option>
									<?php
										// Fetch active users with mobile numbers to populate the modal
										$users_query = mysqli_query($conn, "SELECT user_id, first_name, last_name, mobile FROM user_table WHERE status='ACTIVE' ORDER BY first_name ASC");
										if ($users_query) {
											while($user = mysqli_fetch_assoc($users_query)) {
												if (!empty($user['mobile'])) { // Only show users with a mobile number
													echo '<option value="' . htmlspecialchars($user['mobile']) . '">' . htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) . ' (' . htmlspecialchars($user['mobile']) . ')</option>';
												}
											}
										} else {
											echo '<option value="">Error fetching users: ' . mysqli_error($conn) . '</option>';
										}
									?>
								</select>
							</div>
						</form>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
						<button type="button" class="btn btn-primary" id="sendWhatsappSelectedBtn">Send WhatsApp</button>
					</div>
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
		<!-- <script src="app-assets/js/scripts/datatables/datatable.js"></script> -->
		<script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>

        <script>
            var organizationsData = []; // Global variable to store fetched organization data
            var dataTable; // Global variable for DataTable instance

            $(document).ready(function() {
                // Initialize Select2 on the dedicated manager filter
                $('.select2').select2();
                $('#whatsapp_recipients').select2({dropdownParent: $('#whatsappRecipientModal')}); // Initialize Select2 for modal, important for correct styling

                // Initialize DataTable
                dataTable = $('#organizationReportTable').DataTable({
                    "order": [[ 0, "asc" ]], // Order by Business Name by default
                    "paging": true,
                    "searching": true,
                    "info": true,
                    "data": [], // Start with empty data, will be populated via AJAX
                    "columns": [
                        { "data": "organization_name" },
                        { "data": "phone_number" },
                        { "data": "address" },
                        { "data": "manager_full_name" } // This will be a combined field from AJAX response
                    ],
                    "columnDefs": [
                        {
                            "targets": [0, 1, 2, 3], // Apply to all data columns
                            "render": function (data, type, row) {
                                return data || 'N/A'; // Display 'N/A' for null or empty data
                            }
                        }
                    ]
                });

                // Function to fetch and update organizations via AJAX
                function fetchOrganizations(managerId) {
                    $.ajax({
                        url: 'fetch_organizations.php', // Your new PHP endpoint
                        type: 'GET',
                        dataType: 'json',
                        data: { dedicated_manager_id: managerId },
                        success: function(response) {
                            if (response.status === 'success') {
                                organizationsData = response.data.map(function(org) {
                                    // Combine first_name and last_name for manager display
                                    org.manager_full_name = (org.manager_first_name || '') + ' ' + (org.manager_last_name || '');
                                    return org;
                                });

                                dataTable.clear().rows.add(organizationsData).draw(); // Update DataTable

                                // Enable/disable WhatsApp button based on data availability
                                if (organizationsData.length > 0) {
                                    $('#whatsappReportBtn').prop('disabled', false);
                                } else {
                                    $('#whatsappReportBtn').prop('disabled', true);
                                }
                            } else {
                                alert('Error fetching organizations: ' + response.message);
                                dataTable.clear().draw(); // Clear table on error
                                organizationsData = []; // Clear stored data
                                $('#whatsappReportBtn').prop('disabled', true);
                            }
                        },
                        error: function(xhr, status, error) {
                            alert('AJAX Error: Could not fetch organizations. Status: ' + status + ', Error: ' + error);
                            dataTable.clear().draw(); // Clear table on AJAX error
                            organizationsData = []; // Clear stored data
                            $('#whatsappReportBtn').prop('disabled', true);
                        }
                    });
                }

                // Initial load of organizations when the page loads
                var initialManagerId = $('#dedicated_manager_filter').val();
                fetchOrganizations(initialManagerId);

                // Handle filter change event for Select2
                $('#dedicated_manager_filter').on('change', function() {
                    var managerId = $(this).val();
                    fetchOrganizations(managerId);
                });

                // WhatsApp button click handler - opens the modal
                $('#whatsappReportBtn').on('click', function() {
                    if (organizationsData.length === 0) {
                        alert('No organizations found to send in the report.');
                        return;
                    }
                    $('#whatsappRecipientModal').modal('show');
                });

                // Send WhatsApp from modal button click handler
                $('#sendWhatsappSelectedBtn').on('click', function() {
                    var selectedRecipients = $('#whatsapp_recipients').val(); // Get selected values from Select2

                    if (selectedRecipients.length === 0) {
                        alert('Please select at least one recipient.');
                        return;
                    }

                    var selectedManagerName = $('#dedicated_manager_filter option:selected').text();
                    var message = `Organization Report for ${selectedManagerName.trim()}:\n\n`;
                    organizationsData.forEach(function(org) {
                        message += `Business Name: ${org.organization_name || 'N/A'}\n`;
                        message += `Phone: ${org.phone_number || 'N/A'}\n`;
                        message += `Address: ${org.address || 'N/A'}\n`;
                        message += `--------------------\n`;
                    });

                    // Open a new WhatsApp chat for each selected recipient
                    selectedRecipients.forEach(function(mobileNumber) {
                        // Ensure mobile number starts with +91, if not already present
                        var formattedMobileNumber = mobileNumber;
                        if (!formattedMobileNumber.startsWith('+')) {
                            formattedMobileNumber = '+91' + formattedMobileNumber;
                        }

                        var whatsappUrl = `https://wa.me/${formattedMobileNumber}?text=${encodeURIComponent(message)}`;
                        window.open(whatsappUrl, '_blank');
                    });

                    $('#whatsappRecipientModal').modal('hide'); // Close the modal
                });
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