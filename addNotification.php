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
		if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7")
		{
			$errMsg = '<p class="text-danger">Select Employee, Give Title and submit new Notification.</p>';
			if(isset($_GET['errMsg']) && $_GET['errMsg']!="")
			{
				$errMsg = '<p class="text-success">'.$_GET['errMsg'].'</p>';
			}
			$mainPageName = "Send Notification";
			$subPageName = "Add Notification";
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
		<link rel="shortcut icon" type="image/x-icon" href="./app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/select/select2.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
		<link rel="stylesheet" type="text/css" href="assets/css/style.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/croppie/croppie.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
		<style>
			.modal-sm-blog {
			    max-width: 437px !important;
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
				<div class="content-body">
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12"> 
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Add Notification</h4>
										<?php echo $errMsg;?> 
									</div> 
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="backendFilesFolders/sendNotificationBackend" method="POST" enctype="multipart/form-data">
												<div class="form-body">
													<div class="row">
														<div class="col-12">
															<div class="form-group row">
																<div class="col-md-2">
																	<span>Select User</span> 
																</div>
																<div class="col-md-10">
																	<div class="position-relative has-icon-left">
																		<select class="select2 form-control" id="selectUserId" name="selectUserId[]" multiple="multiple">
					                                                	<option value="ALL">ALL</option>
					                                                	<?php
					                                                		$selectUser = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('".$_SESSION['userDataLenstaxCrm']['user_id']."')");
					                                                		while($rowUser = mysqli_fetch_array($selectUser))
					                                                		{
					                                                	?>
					                                                        <option value="<?php echo $rowUser['user_id'];?>"><?php echo $rowUser['first_name']." ".$rowUser['last_name'];?></option>
					                                                    <?php
																			}
					                                                    ?>
					                                                    </select>
																		<div class="form-control-position">
																			<i class="feather icon-map"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-12">
															<div class="form-group row">
																<div class="col-md-2">
																	<span>Title</span>
																</div>
																<div class="col-md-10">
																	<div class="position-relative has-icon-left">
																		<input type="text" class="new-todo-item-title form-control" id="notificationTitle" name="notificationTitle" placeholder="Title">
																		<div class="form-control-position">
																			<i class="feather icon-edit-1"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-12">
															<div class="form-group row">
																<div class="col-md-2">
																	<span>Add Description</span>
																</div>
																<div class="col-md-10">
																	<div class="position-relative has-icon-left">
																		<textarea class="new-todo-item-desc form-control" rows="3" id="notificationDescription" name="notificationDescription" placeholder="Add description"></textarea>
																		<div class="form-control-position">
																			<i class="feather icon-edit-1"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-12">
															<div class="form-group row">
																<div class="col-md-2">
																	<span>Upload Image/PDF/CSV/XLS/XLSX</span>
																</div>
																<div class="col-md-10">
																	<div class="position-relative has-icon-left">
																		<input type="file" class="form-control" id="imageFile" name="imageFile">
																		<div class="form-control-position">
																			<i class="feather icon-edit-1"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<input type="hidden" name="ref" id="ref" value="">
														<div class="col-12">
															<div class="form-group row">
																<div class="col-md-2">
																	<span>Upload Image</span>
																</div>
																<div class="col-md-5" id="test1">
						                                            <input type="file" class="d-none" name="insert_image" id="insert_image">
						                                            <label for="insert_image" class="image-holder" style="cursor: pointer;" title="Click to Browse Files">
						                                                <img src="app-assets/images/place.png" class="w-100 blog-img" alt="browse">
						                                                <p class="small mb-0 text-center">Click to Browse Files</p>
						                                            </label>
						                                        </div>
						                                        <div class="col-md-5" id="test2" style="display: none;">
						                                            <div class="image-holder">
						                                                <img src="" class="w-100 img-thumbnail" alt="image">
						                                            </div>
						                                        </div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-8 offset-md-4">
															<button type="button" onclick="submitForm();" id="submitButton" class="btn btn-primary mr-1 mb-1">Submit</button>
															<button style="display:none;" id="loadingButton" class="btn btn-danger mb-1" type="button" disabled>
																<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																Loading...
															</button>
														</div>
													</div>
												</div>
											</form>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
				</div>
			</div>
		</div>
		<div id="insertimageModal" class="modal" role="dialog">
	        <div class="modal-dialog modal-sm-blog" style="height:500px;">
	            <div class="modal-content">
	                <div class="modal-body">
	                    <div class="row mx-0">
	                        <div class="col-md-12 px-0 text-center" style="padding:0;">
	                            <div id="image_demo"></div>
	                        </div>
	                        <div class="col-md-12 px-0 text-center">
	                            <p class="text-muted">Drag & Scroll Image for best fit</p>
	                            <button class="btn btn-success crop_image"> <i class="fa fa-upload"></i> Upload Image</button>
	                        </div>
	                    </div>
	                </div>
	                <div class="modal-footer">
	                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
	                </div>
	            </div>
	        </div>
	    </div>
		<div class="sidenav-overlay"></div>
        <div class="drag-target"></div>
        <?php include 'base/footer.php'; ?>
        <script src="blog/jquery.min.js"></script>
        <script src="https://cdn.ckeditor.com/4.6.2/full/ckeditor.js"></script>
        <script src="app-assets/vendors/js/vendors.min.js"></script>
        <script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
        <script src="app-assets/js/core/app-menu.js"></script>
        <script src="app-assets/js/core/app.js"></script>
        <script src="app-assets/js/scripts/components.js"></script>
        <script src="app-assets/vendors/croppie/croppieTanmoy.js"></script>
        <script src="app-assets/js/scripts/forms/select/form-select2.js"></script>		
		<script>
				CKEDITOR.add
		        CKEDITOR.config.contentsCss = 'https://lenstax.com/css/ck.css' ;
			$(document).ready(function () {
				var $image_crop = $('#image_demo').croppie({
					enableExif: true,
					// Initial settings for the viewport and boundary
					viewport: {
						width: 400,  // placeholder, will be updated dynamically
						height: 500, // placeholder, will be updated dynamically
						type: 'square' // or 'circle'
					},
					boundary: {
						width: 400,  // placeholder, will be updated dynamically
						height: 500  // placeholder, will be updated dynamically
					}
				});

				$('#insert_image').on('change', function () {
					var reader = new FileReader();
					reader.onload = function (event) {
						// Bind the image to the croppie
						$image_crop.croppie('bind', {
							url: event.target.result
						}).then(function () {
							console.log('jQuery bind complete');

							// Create a new Image object to get the image's natural width and height
							var img = new Image();
							img.src = event.target.result;
							img.onload = function () {
								// Get the actual width and height of the image
								var imgWidth = img.width;
								var imgHeight = img.height;

								// Dynamically set the viewport and boundary sizes based on the image's natural dimensions
								$image_crop.croppie('bind', {
									url: event.target.result,
									viewport: {
										width: imgWidth, // Set viewport width to the image width
										height: imgHeight // Set viewport height to the image height
									},
									boundary: {
										width: imgWidth + 50,  // Slightly larger boundary for a better fit
										height: imgHeight + 50  // Slightly larger boundary for a better fit
									},
									tanmoyNew: {
										width: imgWidth,  // placeholder, will be updated dynamically
										height: imgHeight, // placeholder, will be updated dynamically
										// type: 'square' // or 'circle'
									}
								});

								// Optionally, you can print the dimensions to the console for debugging
								console.log("Image width: " + imgWidth + ", Image height: " + imgHeight);
							};
						});
					};
					reader.readAsDataURL(this.files[0]);
					$('#insertimageModal').modal('show');
				});

				$('.crop_image').click(function (event) {
					$('.crop_image').attr('disabled', 'disabled');
					$('.crop_image').html('Uploading <i class="fa fa-spinner fa-pulse"></i>');
					$image_crop.croppie('result', {
						type: 'canvas',
						size: 'tanmoyNew'
					}).then(function (response) {
						$.ajax({
							url: 'backendFilesFolders/notificationImageUpload',
							type: 'POST',
							data: {
								"image": response
							},
							success: function (data) {
								var data = $.parseJSON(data);
								$('#insertimageModal').modal('hide');
								$('#test1').hide();
								$('#test2 img').attr('src', data.path);
								$('#ref').attr('value', data.ref);
								$('#test2').show();
							}
						})
					});
				});
			});


			function uploadBill()
			{
				billDetails=document.getElementById("bill").value; 
				
				if(billDetails==1)
				{
					document.getElementById("uploadBill").style.display = "block";
					document.getElementById("uploadBillImage").style.display = "block";
				}
				else
				{
					document.getElementById("uploadBill").style.display = "none";
					document.getElementById("uploadBillImage").style.display = "none";
				}
			}

			function submitForm()
			{
				document.getElementById("submitButton").style.display = "block";
				document.getElementById("loadingButton").style.display = "none";
				document.getElementById("formId").submit();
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