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
		if(in_array(18, $user_roles) || in_array(19, $user_roles))
		{		
			$mainPageName = "Organization Master";
			$subPageName = "List Organization";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title><?php echo $subPageName;?> | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
        <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/select/select2.min.css">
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
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Organization List View</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table zero-configuration table-bordered" id="customer_table"> 
													<thead>
														<tr>
															<th style="position: sticky; top: 0; z-index: 10; text-align: center; background-color: #f8fafc; width: 22px;">Org. ID</th>
															<th style="position: sticky; top: 0; z-index: 10; text-align: center; background-color: #f8fafc; width: 246px;">Org. Name</th>
															<th style="position: sticky; top: 0; z-index: 10; text-align: center; background-color: #f8fafc;">Lead From</th>
															<th style="position: sticky; top: 0; z-index: 10; text-align: center; background-color: #f8fafc;">Customer Name</th>
															<th style="position: sticky; top: 0; z-index: 10; text-align: center; background-color: #f8fafc;">Dedicated Manager</th>
															<th style="position: sticky; top: 0; z-index: 10; text-align: center; background-color: #f8fafc;">Relationship Manager</th>
															<th style="position: sticky; top: 0; z-index: 10; text-align: center; background-color: #f8fafc; width: 50px;">Opening Balance</th>
															<th style="position: sticky; top: 0; z-index: 10; text-align: center; background-color: #f8fafc;">Status</th>
															<th style="position: sticky; top: 0; z-index: 10; text-align: center; background-color: #f8fafc;">Action</th>
														</tr>
													</thead>
													<tbody></tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>  
							<div class="modal fade" id="exampleModalScrollable" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
								<div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
									<div class="modal-content">
										<div class="modal-header">
											<h5 class="modal-title" id="exampleModalScrollableTitle">Upload documents</h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">&times;</span>
											</button>
										</div>
										<div class="modal-body">
											<form action="backendFilesFolders/organizationDocumentsUpload" id="orderDocumentsUpload" method="POST" enctype="multipart/form-data">
												<input type="hidden" id="organizationDocuments" name="organizationDocuments" value="">
												<div class="row after-add-more">
													<div class="form-group col-md-4">
														<label>Document name</label>
														<input type="text" name="document_name[]" class="form-control"> 
													</div>
													<div class="form-group col-md-4">
														<label>Document</label>
														<input type="file" name="document[]" class="form-control">
													</div>
													<div class="form-group col change">
														<a class="btn btn-success add-more">+ Add More</a>
													</div>
												</div>
											</form>
										</div>
										<div class="modal-footer">
											<button type="button" onclick="submitForm();" id="submitButton" class="btn btn-primary mr-1 mb-1">Submit</button>
											<button style="display:none;" id="loadingButton" class="btn btn-danger mb-1" type="button" disabled>
												<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
												Loading...
											</button>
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
		<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
        <script src="app-assets/js/scripts/forms/select/form-select2.js"></script>
		<script>
			$(document).ready(function() {
				if ($.fn.DataTable.isDataTable('#customer_table')) {
					$('#customer_table').DataTable().destroy();
				}
				$('#customer_table').DataTable({
					"processing": true,
					"serverSide": true,
					"ajax": {
						"url": "listOrganizationBackend",
						"type": "POST"
					},
					"order": [[ 0, "asc" ]],
					"drawCallback": function(settings) {
						if($('.select2').length > 0) {
							$('.select2').select2();
						}
					}
				});
			});
		</script>
		<script>
			function documentModal(x)
			{
				$('#exampleModalScrollable').modal('show');
				$('#organizationDocuments').val(x); 
			}
			document.addEventListener("DOMContentLoaded", function() {
				if (typeof jQuery !== 'undefined') {
					$('.add-more').click(function(){
						var html = $(".after-add-more").first().clone(); 
						$(html).find(".change").html("<a class='btn btn-danger remove'>- Remove</a>"); 
						$(".after-add-more").last().after(html);
					});
			  
					$("body").on("click",".remove",function(){ 
						$(this).parents(".after-add-more").remove();
					});
				}
			});
			function submitForm()
			{
				document.getElementById("submitButton").style.display = "none";
				document.getElementById("loadingButton").style.display = "block";
				document.getElementById("orderDocumentsUpload").submit();
			}
			function manageOrganization(x)
			{
				window.open("manageOrganization?activeTab=information&value="+x,"_blank"); 
			}
			function setSelectValue(selector, value)
			{
				var $el = $(selector);
				if ($el.length > 0) {
					var onchangeAttr = $el.attr('onchange');
					$el.removeAttr('onchange');
					$el.val(value).trigger('change');
					if (onchangeAttr) {
						$el.attr('onchange', onchangeAttr);
					}
				}
			}
			function updateManager(x)
			{
				var managerId = $('#selectManager'+x).val();
				$.ajax({
					type: "POST",
					url: "backendFilesFolders/updateDedicatedManager",
					data:'managerId='+managerId+'&org_id='+x,
					success: function(data)
					{
						try {
							var res = typeof data === 'object' ? data : JSON.parse(data);
							if (res.rm_changed) {
								setSelectValue('#selectRelationshipManager'+x, res.relationship_manager);
							}
						} catch(e) {
							if ($('#selectRelationshipManager'+x).val() == managerId) {
								setSelectValue('#selectRelationshipManager'+x, '100001');
							}
						}
						alert("Updated Successfully...");
					}
				});
			}
			function updateRelationshipManager(x)
			{
				var managerId = $('#selectRelationshipManager'+x).val(); 
				$.ajax({
					type: "POST",
					url: "backendFilesFolders/updateRelationshipManager",
					data:'managerId='+managerId+'&org_id='+x,
					success: function(data)
					{
						try {
							var res = typeof data === 'object' ? data : JSON.parse(data);
							if (res.rm_changed) {
								setSelectValue('#selectRelationshipManager'+x, res.relationship_manager);
							}
						} catch(e) {
							if ($('#selectManager'+x).val() == managerId) {
								setSelectValue('#selectRelationshipManager'+x, '100001');
							}
						}
						alert("Updated Successfully...");
					}
				});
			} 
			function updateStatus(x)
			{
				valueId = document.getElementById("valueId"+x).value;
				customSwitch = document.getElementById("customSwitch"+x);
				if(confirm("Are You sure You Want To Update The Status ???"))
				{
					if (customSwitch.checked == true)
					{
					    var datastring = "statusRole=activeOrganization&valueId="+valueId;
				  	} 
				  	else 
				  	{
					    var datastring = "statusRole=inactiveOrganization&valueId="+valueId;
				  	}
				  	$.ajax({
						type: 'POST',
						url: 'backendFilesFolders/updateStatusOrganization',
						data: datastring,
						success: function (result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Status Updated Successfully !!!");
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
			} 
			function inactiveOrganization(x)
			{
				if(confirm("Want to Update?"))
		    	{
			    	var datastring="statusRole=inactiveOrganization&org_id="+x;
					$.ajax({
						url: "backendFilesFolders/updateStatusOrganization",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
							location.reload();
						}
					});
				}
			}
			function activeOrganization(x)
			{
				if(confirm("Want to Update?"))
		    	{
			    	var datastring="statusRole=activeOrganization&org_id="+x;
					$.ajax({
						url: "backendFilesFolders/updateStatusOrganization",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
							return;
						}
					});
				}
			}
			function updatePreviousDues(x)
			{
				var openingBalance = $('#openingBalance'+x).val();
				$.ajax({
					type: "POST",
					url: "backendFilesFolders/updatePreviousDues",
					data:'openingBalance='+openingBalance+'&org_id='+x,
					success: function(data)
					{
						alert("Updated Successfully...");
						location.reload();
					}
				});
			} 
			function deleteOrganization(x)
			{
				if(confirm("Are You Sure You Want To Delete?"))
				{
					var datastring="statusRole=deleteOrganization&org_id="+x;
					$.ajax({
						url: "listOrganizationBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
							return;
						}
					});
				}
			}
			function fetchledger(x)
			{
				location.href="organizationLedger?value="+x;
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