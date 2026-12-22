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
			$subPageName = "List Blog"; 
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
	    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/file-uploaders/dropzone.min.css">
	    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/datatable/datatables.min.css">
	    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/datatable/extensions/dataTables.checkboxes.css">
	    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
	    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
	    <link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
	    <link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
	    <link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
	    <link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
	    <link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
	    <link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
	    <link rel="stylesheet" type="text/css" href="app-assets/css/plugins/file-uploaders/dropzone.css">
	    <link rel="stylesheet" type="text/css" href="app-assets/css/pages/data-list-view.css">
	    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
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
					<section id="data-thumb-view" class="data-thumb-view-header">
						<div class="table-responsive">
	                        <table class="table data-thumb-view">
	                            <thead>
	                                <tr>
	                                    <th></th>
	                                    <th>Image</th>
	                                    <th>Title</th>
	                                    <th>Details</th>
	                                    <th>Status</th>
	                                    <th>Action</th>
	                                </tr>
	                            </thead>
	                            <tbody>
                            	<?php
	                            	if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
	                            	{
	                            		$selectBlog = mysqli_query($conn,"select * from blog_content order by blog_id desc");
	                            	}
	                            	else
	                            	{
	                            		$selectBlog = mysqli_query($conn,"select * from blog_content where blog_by='".$_SESSION['userDataLenstaxCrm']['user_id']."' order by blog_id desc");
	                            	}
                            		while($rowBlog = mysqli_fetch_array($selectBlog))
                            		{
                            	?>
	                                <tr>
	                                    <td></td>
	                                    <td class="product-img"><img src="<?php echo $rowBlog['blog_image_path']; ?>" alt="Img placeholder"></td>
	                                    <td class="product-name"><?php echo $rowBlog['blog_title']; ?></td>
	                                    <td class="product-category"><?php echo $rowBlog['blog_added_time']; ?></td>
	                                    <td>
                                    	<?php
                                    		if($rowBlog['status']=="active")
                                    		{
                            			?>
                            				<div class="chip chip-success">
	                                            <div class="chip-body">
	                                                <div class="chip-text">Active</div>
	                                            </div>
	                                        </div>
                            			<?php
                                    		}
                                    		else
                                    		{
                            			?>
                            				<div class="chip chip-danger">
	                                            <div class="chip-body">
	                                                <div class="chip-text">Inactive</div>
	                                            </div>
	                                        </div>
                            			<?php
                                    		}
                                    	?>
	                                    </td>
	                                    <td class="product-action">
										<?php
                                    		if($rowBlog['status']=="active")
                                    		{
                            			?>
											<span class="action-delete" onclick="inactiveBlog('<?php echo $function->dataEncryption($rowBlog['blog_id']);?>');"><i class="feather icon-eye-off"></i></span>
                            			<?php
                                    		}
                                    		else
                                    		{
                            			?>
											<span class="action-delete" onclick="activeBlog('<?php echo $function->dataEncryption($rowBlog['blog_id']);?>');"><i class="feather icon-eye"></i></span>
                            			<?php
                                    		}
                                    	?>
										<?php
											if(in_array(49, $user_roles))
											{
										?>
											<span class="action-edit" onclick="editBlog('<?php echo $function->dataEncryption($rowBlog['blog_id']);?>');"><i class="feather icon-edit"></i></span>
											<span class="action-delete" onclick="deleteBlog('<?php echo $function->dataEncryption($rowBlog['blog_id']);?>');"><i class="feather icon-trash"></i></span>
										<?php
											} 
										?>
	                                    </td>
	                                </tr>
                                <?php 
									}
                                ?>
	                            </tbody>
	                        </table>
	                    </div>
					</section>
				</div>
			</div>
		</div>
		<div class="sidenav-overlay"></div>
		<div class="drag-target"></div>
		<footer class="footer footer-static footer-light">
			<p class="clearfix blue-grey lighten-2 mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019<a class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent,</a>All rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafted & Made with<i class="feather icon-heart pink"></i></span>
				<button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button>
			</p>
		</footer>
		<script src="app-assets/vendors/js/vendors.min.js"></script>
		<script src="app-assets/vendors/js/extensions/dropzone.min.js"></script>
	    <script src="app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
	    <script src="app-assets/vendors/js/tables/datatable/datatables.buttons.min.js"></script>
	    <script src="app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js"></script> 
	    <script src="app-assets/vendors/js/tables/datatable/buttons.bootstrap.min.js"></script>
	    <script src="app-assets/vendors/js/tables/datatable/dataTables.select.min.js"></script>
	    <script src="app-assets/vendors/js/tables/datatable/datatables.checkboxes.min.js"></script>
	    <script src="app-assets/js/core/app-menu.js"></script>
	    <script src="app-assets/js/core/app.js"></script>
	    <script src="app-assets/js/scripts/components.js"></script>
		<script src="app-assets/js/scripts/ui/data-list-view.js"></script>
		<script>
			function editBlog(x)
			{
				location.href="editBlog?value="+x;
			}
			function activeBlog(x)
			{
				var datastring="role=activeBlog&blogId="+x;
				
				$.ajax({
					url: "backendFilesFolders/updateBlogStatus",
					type:"post",
					catch:false,
					data:datastring,
					success: function(result)
					{
						str1=result;
						str1=str1.trim();
						
						if(!(str1.localeCompare("1")))
						{
							alert("Status Updated Successfully !!!");
							location.reload();
						}
						else if(!(str1.localeCompare("3")))
						{
							alert("Wrong Role !!!");
							return;
						}
						else if(!(str1.localeCompare("4")))
						{
							alert("Wrong Blog ID !!!");
							return;
						}
						else
						{
							alert("Database error "+result+" !!!");
							return;
						}
					}
				});
			}
			function inactiveBlog(x)
			{
				var datastring="role=inactiveBlog&blogId="+x;

				$.ajax({
					url: "backendFilesFolders/updateBlogStatus",
					type:"post",
					catch:false,
					data:datastring,
					success: function(result)
					{
						str1=result;
						str1=str1.trim();
						
						if(!(str1.localeCompare("1")))
						{
							alert("Status Updated Successfully !!!");
							location.reload();
						}
						else if(!(str1.localeCompare("3")))
						{
							alert("Wrong Role !!!");
							return;
						}
						else if(!(str1.localeCompare("4")))
						{
							alert("Wrong Blog ID !!!");
							return;
						}
						else
						{
							alert("Database error "+result+" !!!");
							return;
						}
					}
				});
			}
			function deleteBlog(x)
			{
				var datastring="role=deleteBlog&blogId="+x;
				$.ajax({
					url: "backendFilesFolders/updateBlogStatus",
					type:"post",
					catch:false,
					data:datastring,
					success: function(result)
					{
						str1=result;
						str1=str1.trim();
						
						if(!(str1.localeCompare("1")))
						{
							alert("Blog Deleted Successfully !!!");
							location.reload();
						}
						else if(!(str1.localeCompare("3")))
						{
							alert("Wrong Role !!!");
							return;
						}
						else if(!(str1.localeCompare("4")))
						{
							alert("Wrong Blog ID !!!");
							return;
						}
						else
						{
							alert("Database error "+result+" !!!");
							return;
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