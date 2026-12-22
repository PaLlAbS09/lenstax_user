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

    	if(in_array(32, $user_roles) || in_array(33, $user_roles) || in_array(34, $user_roles))
		{		
			$mainPageName = "Invoice List";
			$subPageName = "Invoice List";
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Invoice List | Lenstax</title>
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

	<body class="vertical-layout vertical-menu-modern 2-columns navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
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
	                                    <h4 class="card-title">Invoice List</h4>
	                                </div>

	                                <div class="card-content">
	                                    <div class="card-body card-dashboard">
	                                        <div class="table-responsive">
	                                            <table class="table table-striped table-bordered complex-headers" id="invoiceListTable">
													<thead>
	                                                    <tr>
	                                                        <th rowspan="2">Invoice Number</th>
	                                                        <th colspan="2">Details</th>
	                                                        <th colspan="4">Fees Details</th>
	                                                        <th colspan="2">Other Details</th>
	                                                        <th rowspan="2">Action</th>
	                                                    </tr>
	                                                    <tr>
	                                                        <th>Organization</th>
	                                                        <th>Customer</th>
	                                                        <th>Professional</th>
	                                                        <th>Government</th>
	                                                        <th>Others</th>
	                                                        <th>Total</th>
	                                                        <th>Pay Through</th>
	                                                        <th>Remarks</th>
	                                                    </tr>
	                                                </thead> 

	                                                <tbody></tbody>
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

		<script>
			$(document).ready(function () {

				$("#invoiceListTable").DataTable({
					processing: true,
					serverSide: true,
					pageLength: 10,
					lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
					searchDelay: 600,
					order: [[0, "desc"]],
					ajax: {
						url: "listInvoiceBackend",
						type: "POST",
						error: function () {
							alert("Invoice list backend error. Please check invoiceListServer.php");
						}
					},
					columnDefs: [
						{
							targets: [1, 2, 9],
							orderable: false
						}
					]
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