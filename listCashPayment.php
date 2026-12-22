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
    	if(in_array(33, $user_roles))
		{		
			$mainPageName = "Cash Payment";
			$subPageName = "Cash Payment List";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Cash Payment List | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
	</head>
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
		<?php include 'base/header.php'; ?>
		<?php include 'base/menubar.php'; ?>
		<div class="app-content content">
			<div class="content-overlay"></div>
			<div class="header-navbar-shadow"></div>
			<div class="content-wrapper">
				<?php include 'base/breadcrumb.php'; ?>
				<div class="content-header row"></div>
				<div class="content-body">
					<section id="headers">
	                    <div class="row">
	                        <div class="col-12">
	                            <div class="card">
	                                <div class="card-header">
	                                    <h4 class="card-title">Cash Payment List</h4> 
	                                </div>
	                                <div class="card-content">
	                                    <div class="card-body card-dashboard">
	                                        <div class="table-responsive">
	                                            <table class="table table-striped dataex-html5-selectors">
													<thead>
	                                                    <tr>
	                                                        <th>Payment Date</th>
	                                                        <th>Payment For</th>
	                                                        <th>Item/Organization</th>
	                                                        <th>Particular</th>
	                                                        <th>Debit Amount</th>
	                                                        <th>Payment By</th>
	                                                    </tr>
	                                                </thead> 
	                                                <tbody>
                                                	<?php
														if($_SESSION['userDataLenstaxCrm']['user_id']=="1000001")
                                                		{
                                                			$select = mysqli_query($conn,"select * from expense_details");
                                                		}
                                                		else
                                                		{
                                                			$select = mysqli_query($conn,"select * from expense_details where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
                                                		}
                                                		while($row = mysqli_fetch_array($select))
                                                		{
                                        			?>
                                        				<tr>
															<td><?php echo $row['expense_date']; ?></td>
															<td><?php echo $row['expense_for_type']; ?></td>
															
														<?php
															if($row['expense_for_type']=='Item')
															{
																$selectItem = mysqli_query($conn,"select item_name from item_list where serial_no='".$row['expense_for_id']."'");
																$rowItem = mysqli_fetch_array($selectItem);
														?>
															<td><?php echo $rowItem['item_name'];?></td>
														<?php
															}
															else
															{
																$selectOrganization = mysqli_query($conn,"select organization_name from organization_master where organization_id='".$row['expense_for_id']."'");
																$rowOrganization = mysqli_fetch_array($selectOrganization);
														?>
																<td><?php echo $rowOrganization['organization_name'];?></td>
														<?php
															}
														?>
															</td>
															<td><?php echo $row['remarks']; ?></td>
															<td><?php echo $row['expense_amount']; ?></td>
													<?php
														$selectUser = mysqli_query($conn,"select first_name,last_name from user_table where user_id='".$row['user_id']."'");
														$rowUser = mysqli_fetch_array($selectUser);
													?>
															<td><?php echo $rowUser['first_name']." ".$rowUser['last_name']; ?></td>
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
		<script src="app-assets/js/scripts/datatables/datatable.js"></script>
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