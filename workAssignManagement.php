<?php 
	ob_start();
	session_start();
	include 'base/databaseConnection.php';
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
	}
	else
	{
    	if(in_array(131, $user_roles))
		{		
			$mainPageName = "Dashboard";
			$subPageName = "Work Assign Management";
?> 
<!DOCTYPE html> 
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title><?php echo $subPageName;?> | <?php echo $rowOrganizationDetails['organization_name'];?></title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="./app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/datatable/datatables.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
		<link rel="stylesheet" type="text/css" href="assets/css/style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/select/select2.min.css">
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
										<h4 class="card-title">Work Assign Management</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
										<?php 
											if(in_array(131, $user_roles))
											{
										?>
											<button class="btn btn-primary mb-2" data-toggle="modal" data-target="#large"><i class="feather icon-plus"></i>&nbsp; Add Work Description</button>
											<div class="modal fade text-left" id="large" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
												<div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
													<div class="modal-content">
                                                        <form id="addWorkForm">
														<div class="modal-header">
															<h4 class="modal-title" id="myModalLabel17">Add Work Description</h4>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
															</button>
														</div>
														<div class="modal-body">
                                                            <div id="assignWorkContainer">
                                                                <!-- Dynamic fields will be added here -->
                                                            </div>
                                                            <button type="button" class="btn btn-outline-success round mr-1 mt-1 waves-effect waves-light" onclick="addWorkAssign()"><span><i class="feather icon-plus"></i></span>Add More</button>
														</div>
														<div class="modal-footer">
															<button type="button" onclick="addNewWorkDescription();" id="submitButton" class="btn btn-primary mr-1 mb-1">Submit</button>
															<button style="display:none;" id="loadingButton" class="btn btn-danger mb-1" type="button" disabled>
																<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																Loading...
															</button>
														</div>
                                                        </form>
													</div>
												</div>
											</div>
										<?php 
											}
										?>
											<div class="table-responsive">
												<table class="table table-bordered zero-configuration">
													<thead>
														<tr>
															<th>#</th>
															<th>Platform</th>
															<th>Work Description</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
													<?php
														$counter = 1;
														$work_descriptions = mysqli_query($conn,"SELECT * FROM work_description_master ORDER BY platform, work_description");
														while($row_work = mysqli_fetch_array($work_descriptions))
														{
													?>
														<tr>
															<td><?php echo $counter;?></td>
															<td><?php echo htmlspecialchars($row_work['platform']);?></td> 
															<td><?php echo htmlspecialchars($row_work['work_description']);?></td> 
															<td>
															<?php
																if(in_array(131, $user_roles))
																{
															?>	<button type="button" class="btn btn-success" data-toggle="modal" data-target="#editWorkModal<?php echo $counter;?>">Update</button>
																	<div class="modal fade text-left" id="editWorkModal<?php echo $counter;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
																		<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
																			<div class="modal-content">
																				<div class="modal-header">
																					<h4 class="modal-title" id="myModalLabel17">Edit Work Description</h4>
																					<input type="hidden" value="<?php echo $row_work['id'];?>" id="valueId<?php echo $counter;?>">
																					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																						<span aria-hidden="true">&times;</span>
																					</button>
																				</div>
																				<div class="modal-body">
																					<div class="row">
                                                                                        <div class="col-12">
                                                                                            <div class="form-group">
                                                                                                <label>Platform</label>
                                                                                                <select class="select2 form-control" id="platform<?php echo $counter;?>">
                                                                                                    <option value="Lenstax" <?php if($row_work['platform'] == 'Lenstax') echo 'selected'; ?>>Lenstax</option>
                                                                                                    <option value="Lenspedia" <?php if($row_work['platform'] == 'Lenspedia') echo 'selected'; ?>>Lenspedia</option>
                                                                                                    <option value="LenspediaMemes" <?php if($row_work['platform'] == 'LenspediaMemes') echo 'selected'; ?>>LenspediaMemes</option>
                                                                                                    <option value="PurifyLooks" <?php if($row_work['platform'] == 'PurifyLooks') echo 'selected'; ?>>PurifyLooks</option>
                                                                                                    <option value="Ticto" <?php if($row_work['platform'] == 'Ticto') echo 'selected'; ?>>Ticto</option>
                                                                                                    <option value="Gaaoo" <?php if($row_work['platform'] == 'Gaaoo') echo 'selected'; ?>>Gaaoo</option>
                                                                                                    <option value="Eveningdesk" <?php if($row_work['platform'] == 'Eveningdesk') echo 'selected'; ?>>Eveningdesk</option>
																									<option value="Stonechips" <?php if($row_work['platform'] == 'Stonechips') echo 'selected'; ?>>Stonechips</option>
																									<option value="RevoBin" <?php if($row_work['platform'] == 'RevoBin') echo 'selected'; ?>>RevoBin</option>
																									<option value="SolarDharti" <?php if($row_work['platform'] == 'SolarDharti') echo 'selected'; ?>>SolarDharti</option>
																									<option value="FloorSathi" <?php if($row_work['platform'] == 'FloorSathi') echo 'selected'; ?>>FloorSathi</option>
																									<option value="ChakraPlus" <?php if($row_work['platform'] == 'ChakraPlus') echo 'selected'; ?>>ChakraPlus</option>
																									<option value="Wheelslap" <?php if($row_work['platform'] == 'Wheelslap') echo 'selected'; ?>>Wheelslap</option>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-12">
                                                                                            <div class="form-group">
                                                                                                <label>Work Description</label>
                                                                                                <textarea id="workDescription<?php echo $counter;?>" class="form-control" rows="3"><?php echo htmlspecialchars($row_work['work_description']);?></textarea>
                                                                                            </div>
                                                                                        </div>
																					</div>
																				</div>
																				<div class="modal-footer">
																					<button type="button" onclick="editWorkDescription(<?php echo $counter;?>);" id="updateButton<?php echo $counter;?>" class="btn btn-primary mr-1 mb-1">Update</button>
																					<button style="display:none;" id="loadingUpdateButton<?php echo $counter;?>" class="btn btn-danger mb-1" type="button" disabled>
																						<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																						Loading...
																					</button>
																				</div>
																			</div>
																		</div>
																	</div>
																<?php
																	}
																?>
															</td>
														</tr>
													<?php
															$counter++;
														}
													?> 
													</tbody>
													<tfoot>
														<tr>
															<th>#</th>
															<th>Platform</th>
															<th>Work Description</th>
															<th>Action</th>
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
        <script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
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
		<script src="app-assets/js/scripts/datatables/datatable.js"></script>
		<script src="app-assets/js/scripts/modal/components-modal.js"></script>
        <script src="app-assets/js/scripts/forms/select/form-select2.js"></script>
        <script>
            let assignCount = 1; // Start counting variants

            // Initial call to add the first row when the modal is opened
            $('#large').on('shown.bs.modal', function () {
                if ($('#assignWorkContainer').children().length === 0) {
                    addWorkAssign();
                }
            });

            function addWorkAssign() {
                let rowId = `assignRow_${assignCount}`;
                $('#assignWorkContainer').append(`
                    <div class="row dynamic-field" id="${rowId}">
                        <div class="col-md-5">
                            <div class="form-group">
                                <label>Platform</label>
                                <select class="select2 form-control" name="platform[]">
                                    <option value="">Select</option>
                                    <option value="Lenstax">Lenstax</option>
                                    <option value="Lenspedia">Lenspedia</option>
                                    <option value="LenspediaMemes">LenspediaMemes</option>
                                    <option value="PurifyLooks">PurifyLooks</option>
                                    <option value="Ticto">Ticto</option>
                                    <option value="Gaaoo">Gaaoo</option>
                                    <option value="Eveningdesk">Eveningdesk</option>
									<option value="Stonechips">Stonechips</option>
									<option value="RevoBin">RevoBin</option>
									<option value="SolarDharti">SolarDharti</option>
									<option value="FloorSathi">FloorSathi</option>
									<option value="ChakraPlus">ChakraPlus</option>
									<option value="Wheelslap">Wheelslap</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Work Description</label>
                                <input type="text" class="form-control" name="work_description[]" placeholder="Enter Work Description">
                            </div>
                        </div>
                        <div class="col-md-1 text-center" style="margin-top: 20px;">
                            <button type="button" class="btn btn-danger btn-sm" onclick="removeVariantRow('${rowId}')"><i class="feather icon-trash-2"></i></button>
                        </div>
                    </div>
                `);
                assignCount++;
                $('.select2').select2();
            }

            function removeVariantRow(rowId) {
                $('#' + rowId).remove();
            }

            function addNewWorkDescription()
			{
				document.getElementById("submitButton").style.display = "none";
				document.getElementById("loadingButton").style.display = "block";
				
				var form = document.getElementById('addWorkForm');
                var formData = new FormData(form);
                formData.append('role', 'addWorkDescription');
				
				$.ajax({
					url: "backendFilesFolders/workAssignManagementBackend",
					type:"post",
					data: formData,
                    processData: false,
                    contentType: false,
					success: function(result)
					{
						str1=result.trim();
						
						if(str1 === "1")
						{
							alert("Work Description Added Successfully!");
							location.reload();
						}
						else if(str1 === "2")
						{
							alert("One or more descriptions were not added because they already exist.");
							location.reload();
						} 
						else
						{
							alert("Database error: " + result);
							document.getElementById("submitButton").style.display = "block";
							document.getElementById("loadingButton").style.display = "none";
						}
					}
				});
			}

			function editWorkDescription(counter)
			{
				document.getElementById("updateButton"+counter).style.display = "none";
				document.getElementById("loadingUpdateButton"+counter).style.display = "block";
				
				let valueId = document.getElementById("valueId"+counter).value;
				let platform = document.getElementById("platform"+counter).value;
				let workDescription = document.getElementById("workDescription"+counter).value;
				
				if(platform === "" || workDescription === "")
				{
					alert("Please select a platform and enter a description.");
					document.getElementById("updateButton"+counter).style.display = "block";
					document.getElementById("loadingUpdateButton"+counter).style.display = "none";
					return;
				}

                var datastring = "role=updateWorkDescription&id=" + valueId + "&platform=" + platform + "&workDescription=" + encodeURIComponent(workDescription);

                $.ajax({
                    url: "backendFilesFolders/workAssignManagementBackend",
                    type: "post",
                    data: datastring,
                    success: function(result) {
                        str1 = result.trim();
                        if (str1 === "1") {
                            alert("Work Description Updated Successfully!");
                            location.reload();
                        } else {
                            alert("Database error: " + result);
                            document.getElementById("updateButton"+counter).style.display = "block";
                            document.getElementById("loadingUpdateButton"+counter).style.display = "none";
                        }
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