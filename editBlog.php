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
		if(in_array(49, $user_roles))
		{
			$mainPageName = "Blog Management";
			$subPageName = "Edit Blog";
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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css" />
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
										<?php 
											$select = mysqli_query($conn,"select * from blog_content where blog_id='".$function->dataDecryption($_GET['value'])."'");
											if(mysqli_num_rows($select)>0)
											{
												$row = mysqli_fetch_array($select);
										?>
											<form class="form form-horizontal" id="formId" action="#" method="POST" enctype="multipart/form-data">
												<div class="row g-0 position-relative">
													<div class="col-md-6 px-4">
			                                            <div class="form-group">
			                                                <label for="meta_tags" style="margin-bottom: 7px;">Department</label>
			                                                <select id="categoryId" class="form-control" onchange="getSubDepartment();">
				                                                <option value="">Select Department</option>
			                                                <?php 
			                                                	$selectDepartment = mysqli_query($conn,"select * from content_code where parent_name='0' order by con_code_name asc");
			                                                	while($rowDepartment = mysqli_fetch_array($selectDepartment))
			                                                	{
	                                                		?>
	                                                			<option value="<?php echo $rowDepartment['id'];?>" <?php if($rowDepartment['id']==$row["department"]){echo "selected";}?>><?php echo $rowDepartment['con_code_name'];?></option>
	                                                		<?php
			                                                	}
			                                                ?>
				                                            </select>
			                                            </div>
		                                            </div>
	                                            </div>
	                                            <div class="row g-0 position-relative">
		                                            <div class="col-md-6 px-4">
			                                            <div class="form-group">
			                                                <label for="gtm_tag" style="margin-bottom: 7px;">Sub Department</label>
			                                                <select id="subCategoryId" class="form-control" onchange="getBlogCategory();">
				                                                <option value="">Select Sub Department</option>
			                                                <?php 
			                                                	$selectSubDepartment = mysqli_query($conn,"select * from content_code where parent_name='".$row["department"]."' order by con_code_name asc");
			                                                	while($rowSubDepartment = mysqli_fetch_array($selectSubDepartment))
			                                                	{
	                                                		?>
	                                                			<option value="<?php echo $rowSubDepartment['id'];?>" <?php if($rowSubDepartment['id']==$row["sub_department"]){echo "selected";}?>><?php echo $rowSubDepartment['con_code_name'];?></option>
	                                                		<?php
			                                                	}
			                                                ?>
				                                            </select>
			                                            </div>
		                                            </div>
		                                            <div class="col-md-6 px-4">
			                                            <div class="form-group">
			                                                <label for="meta_desc" style="margin-bottom: 7px;">Blog Catagory</label>
			                                                <select id="blogCategoryId" class="form-control">
				                                                <option value="">Select Blog Catagory</option>
			                                                <?php 
			                                                	$selectCatagory = mysqli_query($conn,"select * from content_code where parent_name='".$row["sub_department"]."' order by con_code_name asc");
			                                                	while($rowCatagory = mysqli_fetch_array($selectCatagory))
			                                                	{
	                                                		?>
	                                                			<option value="<?php echo $rowCatagory['id'];?>" <?php if($rowCatagory['id']==$row["content_code"]){echo "selected";}?>><?php echo $rowCatagory['con_code_name'];?></option>
	                                                		<?php
			                                                	}
			                                                ?>
				                                            </select>
			                                            </div>
			                                        </div>
		                                        </div>
		                                        <div class="row g-0 position-relative">
			                                        <div class="col-md-5 mb-md-0 p-md-4" id="test1">
			                                            <input type="file" class="d-none" name="insert_image" id="insert_image" accept=".jpg">
			                                            <label for="insert_image" class="image-holder" style="cursor: pointer;" title="Click to Browse Files">
			                                                <label for="" style="margin-bottom: 7px;">Blog Image</label>
			                                                <img src="<?php echo $row["blog_image_path"]; ?>" class="w-100 blog-img" alt="browse">
			                                                <p class="small mb-0 text-center">Click to Browse Files</p>
			                                            </label>
			                                        </div>
			                                        <div class="col-md-5 mb-md-0 p-md-4" id="test2" style="display: none;">
			                                            <div class="image-holder">
			                                                <img src="" class="w-100 img-thumbnail" alt="image">
			                                            </div>
			                                        </div>
			                                        <div class="col-md-7 p-4 pl-md-0">
			                                            <div class="form-group">
			                                                <label for="blog_title" style="margin-bottom: 7px;">Blog Title</label>
			                                                <input type="text" value="<?php echo $row['blog_title'];?>" class="form-control" style="margin-bottom: 7px;" id="blog_title" aria-describedby="titlehelp">
			                                                <small id="titlehelp" class="form-text text-muted">Keep the title as brief & descriptive as possible</small>
			                                            </div>
			                                            <div class="form-group">
			                                                <label for="blog_desc_short" style="margin-bottom: 7px;">Blog Short Description</label>
			                                                <textarea name="blog_desc_short" id="blog_desc_short" class="form-control" style="margin-bottom: 7px;min-height: 105px;max-height: 200px;"><?php echo $row['blog_desc_short'];?></textarea>
			                                            </div>
			                                        </div>
			                                        <div class="col-md-12 px-4">
			                                            <div class="form-group">
			                                                <label for="meta_tags" style="margin-bottom: 7px;">Meta Tags</label>
			                                                <input type="text" value="<?php echo $row['meta_tags'];?>" class="form-control" style="margin-bottom: 7px;" id="meta_tags" aria-describedby="titlehelp">
			                                                <small id="titlehelp" class="form-text text-muted">Keep all tag for on-page</small>
			                                            </div>
			                                            <div class="form-group">
			                                                <label for="gtm_tag" style="margin-bottom: 7px;">Tags for G-TAG Manager</label>
			                                                <input type="text" value="<?php echo $row['gtm_tag'];?>" class="form-control" style="margin-bottom: 7px;" id="gtm_tag" aria-describedby="titlehelp">
			                                                <small id="titlehelp" class="form-text text-muted">Keep a brief of TAG for Google Tag Manager</small>
			                                            </div>
			                                            <div class="form-group">
			                                                <label for="meta_desc" style="margin-bottom: 7px;">Meta Description</label>
			                                                <textarea name="meta_desc" id="meta_desc" class="form-control" style="margin-bottom: 7px;min-height: 105px;max-height: 200px;"><?php echo $row["meta_desc"];?></textarea>
			                                            </div>
			                                        </div>
			                                        <div class="col-12 px-4">
			                                            <textarea name="editor" id="editor" style="white-space: nowrap;"><?php echo $row["blog_content"];?></textarea>
			                                        </div>
			                                        <div class="col-12 text-right px-4 my-4">
			                                            <input type="hidden" name="ref" id="ref" value="<?php echo $row['ref'];?>">
			                                            <p class="mb-2" id="blogErr" style="display:none"></p>
			                                            <button type="button" class="btn btn-success" name="save_blog" id="save_blog" title="Tap Here to Save Blog"> Save & Next <i class="fa fa-chevron-right"></i> </button>
			                                        </div>
			                                    </div>
											</form>
										<?php 
											}
										?>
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
		<script src="app-assets/vendors/croppie/croppie.js"></script>
		<script src="app-assets/js/scripts/forms/select/form-select2.js"></script>
		<script>
			CKEDITOR.replace( 'editor', {
		        height: 300,
		        filebrowserUploadUrl: "backendFilesFolders/blogEditorImageUpload.php",
		    });
		    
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
		                    url: 'backendFilesFolders/blogImageUploadEdit',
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
		    // Assuming there is a <button id="submit">Submit</button> in your application.
		    document.querySelector( '#save_blog' ).addEventListener( 'click', () => {
		        $('#save_blog').html('Please Wait...').prop("disabled", true);
		        var title = $('#blog_title').val();
		        var desc = $('#blog_desc_short').val();
		        var meta_tags = $('#meta_tags').val();
		        var meta_desc = $('#meta_desc').val();
		        var gtm_tag = $('#gtm_tag').val();
		        var cat_id = $('#categoryId').val();
		        var sub_cat_id = $('#subCategoryId').val();
		        var sub_cat = $('#blogCategoryId').val();
		        var body = CKEDITOR.instances.editor.getData();
		        var ref = $('#ref').val();
		        $('#blogErr').removeClass('text-success').removeClass('text-danger').html('').hide();

		        if(cat_id=="")
		        {
		        	$('#blogErr').addClass('text-danger').html('Select Department Name').show();
		        	$('#save_blog').html('Save & Next <i class="fa fa-chevron-right"></i>').prop("disabled", false);
		        	return;
		        }
		        else if(sub_cat_id=="")
		        {
		        	$('#blogErr').addClass('text-danger').html('Select Sub Department Name').show();
		        	$('#save_blog').html('Save & Next <i class="fa fa-chevron-right"></i>').prop("disabled", false);
		        	return;
		        }
		        else if(sub_cat=="")
		        {
		        	$('#blogErr').addClass('text-danger').html('Select Blog Category Name').show();
		        	$('#save_blog').html('Save & Next <i class="fa fa-chevron-right"></i>').prop("disabled", false);
		        	return;
		        }
		        else if(title=="")
		        {
		        	$('#blogErr').addClass('text-danger').html('Provide Title Befor Submit').show();
		        	$('#save_blog').html('Save & Next <i class="fa fa-chevron-right"></i>').prop("disabled", false);
		        	return;
		        }
		        else if(desc=="")
		        {
		        	$('#blogErr').addClass('text-danger').html('Provide Blog Short Description Befor Submit').show();
		        	$('#save_blog').html('Save & Next <i class="fa fa-chevron-right"></i>').prop("disabled", false);
		        	return;
		        }
		        else if(meta_tags=="")
		        {
		        	$('#blogErr').addClass('text-danger').html('Provide Meta Tags Befor Submit').show();
		        	$('#save_blog').html('Save & Next <i class="fa fa-chevron-right"></i>').prop("disabled", false);
		        	return;
		        }
		        else if(meta_desc=="")
		        {
		        	$('#blogErr').addClass('text-danger').html('Provide Meta Description Befor Submit').show();
		        	$('#save_blog').html('Save & Next <i class="fa fa-chevron-right"></i>').prop("disabled", false);
		        	return;
		        }
		        else if(gtm_tag=="")
		        {
		        	$('#blogErr').addClass('text-danger').html('Provide G-TAG Befor Submit').show();
		        	$('#save_blog').html('Save & Next <i class="fa fa-chevron-right"></i>').prop("disabled", false);
		        	return;
		        }
		        else
		        {
		        	$.ajax({
			            url: 'backendFilesFolders/addBlogBanckend',
			            type: 'POST',
			            data: {
			                insert: "blog", title: title, desc: desc, meta_tags: meta_tags, meta_desc: meta_desc, body: body, ref: ref, gtm_tag:gtm_tag, cat_id:cat_id,sub_cat_id:sub_cat_id,sub_cat:sub_cat
			            },
			            success: function (data) {
			                $('#save_blog').html('Save & Next <i class="fa fa-chevron-right"></i>').prop("disabled", false);
			                // console.log("done");
			                var data = $.parseJSON(data);
			                if ( data.resp_code == 200 ) {
			                    $('#blogErr').addClass('text-success').html(data.message).show();
			                } else {
			                    $('#blogErr').addClass('text-danger').html(data.message).show();
			                }
			            }
			        });
		        }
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