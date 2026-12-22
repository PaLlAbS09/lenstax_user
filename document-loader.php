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
?>
<!DOCTYPE html>
	<html class="loading" lang="en" data-textdirection="ltr">
	<?php include 'base/head.php'; ?>
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
		<?php include 'base/header.php'; ?>
		<?php include 'base/menubar.php'; ?>
		<div class="app-content content" style="margin-left: 0;">
			<div class="content-overlay"></div>
			<div class="header-navbar-shadow"></div>
			<div class="content-wrapper">
				<?php include 'base/breadcrumb.php'; ?>
				<div class="content-body">
					<section class="invoice-print mb-1">
					   <div class="row" id="table-striped">
						<div class="col-12">
							<div class="card">
								<div class="card-header">
									<h4 class="card-title">Document Master</h4>
								</div>
								<div class="card-content">
									<div class="card-body">
										<p class="card-text b-1"><span>LOG ID: <?php echo $function->dataDecryption($_GET['order_id']); ?></span></p>
									</div>
									<div class="table-responsive">
										<table class="table table-striped mb-0">
											<thead>
												<tr>
													<th scope="col">File Name</th>
													<th scope="col">Upload On</th>
													<th scope="col">Download</th>
												</tr>
											</thead>
											<tbody>
												<?php
													$organizationId = $function->dataDecryption($_GET['order_id']);
													$select_document = mysqli_query($conn, "SELECT * FROM upload_bill WHERE organization_id='$organizationId'");
													while($document = mysqli_fetch_assoc($select_document))
													{
												?>
												<tr>
													<td><?php echo $document['bill_name']; ?></td>
													<td><?php echo $document['upload_date']; ?></td>
													<td><a href="http://system.lenstax.com/uploads/bill/<?php echo $document['file_name'];?>" download><i class="feather icon-download"> </i>Download</a></td>
												</tr>
												<?php
													}
													$select_document = mysqli_query($conn, "SELECT * FROM organization_file WHERE organization_id='$organizationId'");
													while($document = mysqli_fetch_assoc($select_document))
													{
												?>
												<tr>
													<td><?php echo $document['file_details']; ?></td>
													<td><?php echo $document['upload_date']; ?></td>
													<td>
													    <a href="http://system.lenstax.com/uploads/<?php echo $document['file_name']; ?>" download="<?php echo $document['file_name']; ?>">
													        <i class="feather icon-download"></i> Download
													    </a>
													</td>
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
					</section>
					<!-- invoice functionality end -->
					<!-- invoice page -->
				</div>
			</div>
		</div>
		<!-- END: Content-->

		<div class="sidenav-overlay"></div>
		<div class="drag-target"></div>

		<!-- BEGIN: Footer-->
		<footer class="footer footer-static footer-light">
			<p class="clearfix blue-grey lighten-2 mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2020<a class="text-bold-800 grey darken-2" href="https://lenstax.com" target="_blank">Lenstax CRM V 1.1.0,</a>All rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafted & Made with<i class="feather icon-heart pink"></i></span>
				<button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button>
			</p>
		</footer>
		<script src="../../../app-assets/vendors/js/vendors.min.js"></script>
		<script src="../../../app-assets/js/core/app-menu.js"></script>
		<script src="../../../app-assets/js/core/app.js"></script>
		<script src="../../../app-assets/js/scripts/components.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.1/js/all.min.js" integrity="sha512-M+hXwltZ3+0nFQJiVke7pqXY7VdtWW2jVG31zrml+eteTP7im25FdwtLhIBTWkaHRQyPrhO2uy8glLMHZzhFog==" crossorigin="anonymous"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js" integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/" crossorigin="anonymous"></script>
		<script src="../../../app-assets/js/scripts/pages/invoice.js"></script>
	</body>
</html>
<?php
	}
?>