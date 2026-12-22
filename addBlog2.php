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
		if(in_array(48, $user_roles))
		{
			$mainPageName = "Blog Management";
			$subPageName = "Add Blog";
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
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.4/jquery.min.js"></script>
		<script>
			function getSubDepartment()
			{
				categoryId=document.getElementById("categoryId").value;
				var datastring="categoryId="+categoryId+"&role=getSubDepartment";
				$.ajax({
					url: "backendFilesFolders/getSubDepartment",
					type:"post",
					catch:false,
					data:datastring,
					success: function(result)
					{
						document.getElementById("subCategoryId").innerHTML = result; 
					}
				});
			}
			function getBlogCategory()
			{
				subCategoryId=document.getElementById("subCategoryId").value;
				var datastring="subCategoryId="+subCategoryId+"&role=getBlogCategory";
				$.ajax({
					url: "backendFilesFolders/getSubDepartment",
					type:"post",
					catch:false,
					data:datastring,
					success: function(result)
					{
						document.getElementById("blogCategoryId").innerHTML = result; 
					}
				});
			}
			function addNewDepartment()
			{
				document.getElementById("submitButton").style.display = "none";
				document.getElementById("loadingButton").style.display = "block";
				
				departmentName=document.getElementById("departmentName").value;
				departmentName = departmentName.replaceAll("&","~");
				
				if(departmentName=="")
				{
					alert("Please Provide Product Group Name Befor Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else
				{ 
					var datastring="departmentName="+departmentName+"&role=departmentAdd";
					$.ajax({
						url: "backendFilesFolders/productMasterBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Product Group Added Successfully !!!");
								location.reload();
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Product Group Added Already !!!");
								document.getElementById("submitButton").style.display = "block";
								document.getElementById("loadingButton").style.display = "none";
								return;
							}
							else
							{
								alert("Database error "+result+" !!!");
								document.getElementById("submitButton").style.display = "block";
								document.getElementById("loadingButton").style.display = "none";
								return;
							}
						}
					});
				}
			}
			function editDepartment(x)
			{
				document.getElementById("submitButton"+x).style.display = "none";
				document.getElementById("loadingButton"+x).style.display = "block";
				
				valueId=document.getElementById("valueId"+x).value;
				departmentName=document.getElementById("departmentName"+x).value;
				departmentName = departmentName.replaceAll("&","~");
				
				if(departmentName=="")
				{
					alert("Please Provide Product Group Name Befor Submit");
					document.getElementById("submitButton"+x).style.display = "block";
					document.getElementById("loadingButton"+x).style.display = "none";
					return;
				}
				else
				{
					var datastring="departmentName="+departmentName+"&role=departmentUpdate&valueId="+valueId;
					$.ajax({
						url: "backendFilesFolders/productMasterBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Product Group Updated Successfully !!!");
								location.reload();
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Product Group Added Already !!!");
								document.getElementById("submitButton"+x).style.display = "block";
								document.getElementById("loadingButton"+x).style.display = "none";
								return;
							}
							else
							{
								alert("Database error "+result+" !!!");
								document.getElementById("submitButton"+x).style.display = "block";
								document.getElementById("loadingButton"+x).style.display = "none";
								return;
							}
						}
					});
				}
			}
		</script>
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
										<h4 class="card-title">Write a Blog</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="backendFilesFolders/cashPaymentBackend" method="POST" enctype="multipart/form-data">
												
		                                        <div class="row g-0 position-relative">
			                                        <div class="col-md-5 mb-md-0 p-md-4" id="test1">
			                                            <input type="file" class="d-none" name="insert_image" id="insert_image" accept=".jpg">
			                                            <label for="insert_image" class="image-holder" style="cursor: pointer;" title="Click to Browse Files">
			                                                <label for="" style="margin-bottom: 7px;">Blog Image</label>
			                                                <img src="app-assets/images/place.png" class="w-100 blog-img" alt="browse">
			                                                <p class="small mb-0 text-center">Click to Browse Files</p>
			                                            </label>
			                                        </div>
			                                        <div class="col-md-5 mb-md-0 p-md-4" id="test2" style="display: none;">
			                                            <div class="image-holder">
			                                                <img src="" class="w-100 img-thumbnail" alt="image">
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
	        <div class="modal-dialog modal-sm" style="height:500px;">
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
		<script src="app-assets/vendors/croppie/croppie.js"></script>
		<script src="app-assets/js/scripts/forms/select/form-select2.js"></script>
		<script>
		        CKEDITOR.add
		        CKEDITOR.config.contentsCss = 'https://lenstax.com/css/ck.css' ;
			$(document).ready(function () {
		        $image_crop = $('#image_demo').croppie({
		            enableExif: true,
		            viewport: {
		                width: 342,
		                height: 171,
		                type:'square' //circle
		            },
		            boundary: {
		                width: 380,
		                height: 200
		            }
		        });
		        $('#insert_image').on('change', function () {
		            var reader = new FileReader();
		            reader.onload = function (event) {
		                $image_crop.croppie('bind', {
		                    url: event.target.result
		                }).then(function () {
		                    console.log('jQuery bind complete');
		                });
		            }
		            reader.readAsDataURL(this.files[0]);
		            $('#insertimageModal').modal('show');
		        });  
		        $('.crop_image').click(function (event) {
		            $('.crop_image').attr('disabled', 'disabled');
		            $('.crop_image').html('Uploading <i class="fa fa-spinner fa-pulse"></i>');
		            $image_crop.croppie('result', {
		                type: 'canvas',
		                size: 'viewport'
		            }).then(function (response) {
		                $.ajax({
		                    url: 'backendFilesFolders/blogImageUpload',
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