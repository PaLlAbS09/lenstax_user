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
    	// Assuming a role check is needed. Adjust role ID if necessary.
    	if(in_array(1, $user_roles) || in_array(15, $user_roles)) // Example: Admin or other role
		{		
			$mainPageName = "Finance";
			$subPageName = "Monthly Recurring Expense"; 
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Monthly Recurring Expense | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet"> 
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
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
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Monthly Recurring Expense Items</h4>
                                        <button type="button" class="btn btn-primary" onclick="openAddItemModal()">
                                            <i class="feather icon-plus"></i> Add Item
                                        </button>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table zero-configuration">
													<thead>
														<tr>
															<th>#</th>
															<th>Item Name</th>
															<th>Amount</th>
															<th>Status</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
														<?php
															$query = mysqli_query($conn, "SELECT * FROM monthly_recurring_expance_item ORDER BY item_name ASC");
															$count = 1;
															while($row = mysqli_fetch_array($query)) {
														?>
														<tr>
															<td><?php echo $count++; ?></td>
															<td><?php echo htmlspecialchars($row['item_name']); ?></td>
															<td><?php echo htmlspecialchars($row['item_amount']); ?></td>
															<td>
                                                                <div class="custom-control custom-switch custom-control-inline">
                                                                    <input type="checkbox" class="custom-control-input" id="statusSwitch<?php echo $row['id']; ?>" <?php echo (isset($row['status']) && $row['status'] == 1) ? 'checked' : ''; ?> onchange="toggleStatus('<?php echo $row['id']; ?>', this.checked)">
                                                                    <label class="custom-control-label" for="statusSwitch<?php echo $row['id']; ?>"></label>
                                                                </div>
                                                            </td>
															<td>
																<button class="btn btn-sm btn-info" onclick="openEditItemModal('<?php echo $row['id']; ?>', '<?php echo htmlspecialchars(addslashes($row['item_name'])); ?>', '<?php echo htmlspecialchars($row['item_amount']); ?>')">
																	<i class="feather icon-edit"></i> Edit
																</button>
                                                                
															</td>
														</tr>
														<?php } ?>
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

        <!-- Modal -->
        <div class="modal fade" id="itemModal" tabindex="-1" role="dialog" aria-labelledby="itemModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="itemModalLabel">Add New Item</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="itemForm">
                            <input type="hidden" id="itemId" name="itemId">
                            <div class="form-group">
                                <label for="itemName">Item Name</label>
                                <input type="text" class="form-control" id="itemName" name="itemName" placeholder="Enter item name" required>
                            </div>
                            <div class="form-group">
                                <label for="itemAmount">Amount</label>
                                <input type="number" class="form-control" id="itemAmount" name="itemAmount" placeholder="Enter amount" required step="0.01">
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="saveButton" onclick="saveItem()">Save Item</button>
                        <button type="button" class="btn btn-primary" id="updateButton" onclick="updateItem()">Update Item</button>
                    </div>
                </div>
            </div>
        </div>

		<div class="sidenav-overlay"></div>
		<div class="drag-target"></div>
		<footer class="footer footer-static footer-light">
			<p class="clearfix blue-grey lighten-2 mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019<a class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent,</a>All rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafte & Made with<i class="feather icon-heart pink"></i></span> <button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button></p>
		</footer>
		<script src="app-assets/vendors/js/vendors.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>

        <script>
            function openAddItemModal() {
                $('#itemForm')[0].reset();
                $('#itemModalLabel').text('Add New Item');
                $('#itemId').val('');
                $('#saveButton').show();
                $('#updateButton').hide();
                $('#itemModal').modal('show');
            }

            function openEditItemModal(id, name, amount) {
                $('#itemForm')[0].reset();
                $('#itemModalLabel').text('Edit Item');
                $('#itemId').val(id);
                $('#itemName').val(name);
                $('#itemAmount').val(amount);
                $('#saveButton').hide();
                $('#updateButton').show();
                $('#itemModal').modal('show');
            }

            function handleAjax(action) {
                const itemName = $('#itemName').val().trim();
                const itemAmount = $('#itemAmount').val().trim();
                const itemId = $('#itemId').val();

                if (itemName === '' || itemAmount === '') {
                    alert('Please fill out all fields.');
                    return;
                }

                let data = {
                    action: action,
                    itemName: itemName,
                    itemAmount: itemAmount
                };

                if (action === 'update') {
                    data.itemId = itemId;
                }

                $.ajax({
                    url: 'backendFilesFolders/manageMonthlyExpense',
                    type: 'POST',
                    data: data,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            location.reload();
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('An unexpected error occurred. Please try again.');
                    }
                });
            }

            function saveItem() {
                handleAjax('add');
            }

            function updateItem() {
                handleAjax('update');
            }

            function toggleStatus(itemId, isChecked) {
                const newStatus = isChecked ? 1 : 0;

                $.ajax({
                    url: 'backendFilesFolders/manageMonthlyExpense.php',
                    type: 'POST',
                    data: {
                        action: 'toggle_status',
                        itemId: itemId,
                        status: newStatus
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (!response.success) {
                            alert('Error: ' + response.message);
                            location.reload(); // Reload to reset the switch on failure
                        }
                    },
                    error: function() {
                        alert('An unexpected error occurred. Please try again.');
                        location.reload(); // Reload to reset the switch on failure
                    }
                });
            }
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
