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
		if(in_array(130, $user_roles))
		{
			if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7")
			{
			$errMsg = '<p class="text-danger">Select Employee, Assign Work and submit.</p>';
			if(isset($_GET['errMsg']) && $_GET['errMsg']!="")
			{
				$errMsg = '<p class="text-success">'.$_GET['errMsg'].'</p>';
			}
			$mainPageName = "Dashboard";
			$subPageName = "Assign Work";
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
		<style>
			.modal-sm-blog {
			    max-width: 914px !important;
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
                                        <h4 class="card-title">Assign Work</h4>
                                        <?php echo $errMsg;?> 
                                    </div> 
                                    <div class="card-content">
                                        <div class="card-body">
                                            <form class="form form-horizontal" id="formId" action="backendFilesFolders/assignWorkBackend" method="POST" enctype="multipart/form-data">
                                                <div class="form-body" id="assignWorkContainer">
                                                    <!-- First Set of Fields -->
                                                    <div class="row dynamic-field" id="assignField1">
                                                        <div class="col-6">
                                                            <div class="form-group row">
                                                                <div class="col-md-4">
                                                                    <span>Select User</span> 
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <div class="position-relative has-icon-left">
                                                                        <select class="select2 form-control" id="selectUserId" name="selectUserId[]" multiple="multiple">
                                                                            <option value="ALL">ALL</option>
                                                                            <?php
                                                                            $selectUser = mysqli_query($conn, "select * from user_table where status='ACTIVE' and user_id not in ('".$_SESSION['userDataLenstaxCrm']['user_id']."')");
                                                                            while($rowUser = mysqli_fetch_array($selectUser)) {
                                                                            ?>
                                                                            <option value="<?php echo $rowUser['user_id'];?>"><?php echo $rowUser['first_name']." ".$rowUser['last_name'];?></option>
                                                                            <?php } ?>
                                                                        </select>
                                                                        <div class="form-control-position">
                                                                            <i class="fa fa-user"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-6">
                                                            <div class="form-group row">
                                                                <div class="col-md-4">
                                                                    <span>Target Date</span>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <div class="position-relative has-icon-left">
                                                                        <input type="date" id="date" name="date" class="form-control">
                                                                        <div class="form-control-position">
                                                                            <i class="fa fa-calendar"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-8 offset-md-5">
                                                        <button type="button" id="addMore" class="btn btn-outline-success round mr-1 mb-1 waves-effect waves-light" onclick="addWorkAssign()"><span><i class="feather icon-plus"></i></span>Add Work</button>
                                                        <button type="button" onclick="assignWork();" id="submitButton" class="btn bg-gradient-success mr-1 mb-1 waves-effect waves-light">Submit</button>
                                                        <button style="display:none;" id="loadingButton" class="btn btn-danger mb-1" type="button" disabled>
                                                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                            Loading...
                                                        </button>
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
             let assignCount = 1; // Start counting variants

        // Function to add a new variant (add spare parts)
        function addWorkAssign() {
            let rowId = `assignRow_${assignCount}`;
            $('#assignWorkContainer').append(`
                <div class="row dynamic-field" id="${rowId}">
                    <div class="col-4">
                        <div class="form-group row">                            
                            <div class="col-md-12">
                                <div class="position-relative has-icon-left">
                                    <select class="select2 form-control" name="assignFor[]">
                                        <option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Platform</option>
                                        <option value="Lenstax">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Lenstax</option>
                                        <option value="Lenspedia">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Lenspedia</option>
                                        <option value="LenspediaMemes">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;LenspediaMemes</option>
                                        <option value="PurifyLooks">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;PurifyLooks</option>
                                        <option value="Ticto">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Ticto</option>
                                    </select>
                                    <div class="form-control-position">
                                        <i class="fa fa-cogs"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-7">
                        <div class="form-group row">                            
                            <div class="col-md-12">
                                <div class="position-relative has-icon-left">
                                    <textarea class="new-todo-item-desc form-control" rows="3" name="workDescriptiom[]" placeholder="Work Description"></textarea>
                                    <div class="form-control-position">
                                        <i class="feather icon-edit-1"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-1 text-center">
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeVariantRow('${rowId}')"><i class="feather icon-trash-2"></i></button>
                    </div>
                </div>
            `);
            assignCount++;
            $('.select2').select2(); // Reinitialize select2 for the new select elements
        }

        // Function to remove a variant
        function removeVariantRow(rowId) {
            $('#' + rowId).remove();
            assignCount--;
        }
			function assignWork()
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
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Module.');location.href='index';</script>";
		}
	}
?> 