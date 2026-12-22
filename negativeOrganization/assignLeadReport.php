<?php
	include 'base/session.php';
	include "config/functionAnkush.php";
	$function = new commonFunctionAnkush;
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Pending Lead List | Lenstax</title>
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
	</head>
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
		<?php include 'base/header.php'; ?>
		<?php include 'base/menubar.php'; ?>
		<div class="app-content content">
			<div class="content-overlay"></div>
			<div class="header-navbar-shadow"></div>
			<div class="content-wrapper">
				<div class="content-header row">
					<div class="content-header-left col-md-9 col-12 mb-2">
						<div class="row breadcrumbs-top">
							<div class="col-12">
								<h2 class="content-header-title float-left mb-0">Pending Lead List</h2>
								<div class="breadcrumb-wrapper col-12">
									<ol class="breadcrumb"><li class="breadcrumb-item"><a href="index">Home</a></li>
										<li class="breadcrumb-item"><a href="#">Lead Master</a></li>
										<li class="breadcrumb-item active">Pending Lead List</li>
									</ol>
								</div>
							</div>
						</div>
					</div>
					<div class="content-header-right text-md-right col-md-3 col-12 d-md-block d-none">
						<div class="form-group breadcrum-right">
							<div class="dropdown">
								<button class="btn-icon btn btn-primary btn-round btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="feather icon-settings"></i></button>
								<div class="dropdown-menu dropdown-menu-right"><a class="dropdown-item" href="#">Chat</a><a class="dropdown-item" href="#">Email</a><a class="dropdown-item" href="#">Calendar</a></div>
							</div>
						</div>
					</div>
				</div>
				<div class="content-header row"></div>
				<div class="content-body">
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Unassigned Lead</h4>
									</div>
									<div class="card-content">
										<form class="form form-horizontal" id="formIdAssignBulk" action="unassignedLeadListBackend" method="POST">
											<div class="card-body card-dashboard">
												<div class="table-responsive"> 
													<table class="table zero-configuration" id="customer_table">
														<thead>
															<tr>
																<th>#</th>
																<th>Lead Id</th>
																<th>Lead Name</th>
																<th>Contact</th>
																<th>E-Mail</th>
																<th>Address</th>
																<th>Occupation</th>
																<th>Status</th>
																<th>Action</th>
															</tr>
														</thead>
														<tbody>
														<?php
															$counter = 1;
															$cate = mysqli_query($conn,"SELECT * FROM new_lead where status not in ('Pending')");
															while($order = mysqli_fetch_assoc($cate))
															{
														?>
															<tr>
																<td><input type="checkbox" value="<?php echo $order['lead_id']; ?>" name="leadIdDetails[]" id="leadIdDetails<?php echo $counter;?>"></td>
																<td><?php echo $order['lead_id']; ?></td>
																<td class="product-name"><?php $fullName = "";$fullName = $order['first_name']." ".$order['middle_name']." ".$order['last_name'];echo htmlentities($fullName); ?></td>
																<td><?php echo htmlentities($order['contact']); ?></td>
																<td><?php echo htmlentities($order['email_id']); ?></td>
																<td><?php echo $order['address']; ?></td>
																<td>
																<?php
																	$resultNB = mysqli_query($conn,"select * from occupation_details where id='".$order['occupation_details']."'");
																	$rowNB = mysqli_fetch_array($resultNB);
																	echo $rowNB['occupation_name'];
																?>
																</td>
																<td><?php echo $order['status']; ?></td>
																<td class="product-action">
																	<a class="btn btn-success" href="leadDetailsView?value=<?php echo $function->dataEncryption($order['lead_id']);?>" target="_blank">View</a>
																</td>
															</tr>
														<?php
																$counter++;
															}
														?>
														</tbody>
													</table>
												</div>
											</div>
										</form>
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
		<footer class="footer footer-static footer-light">
			<p class="clearfix blue-grey lighten-2 mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019<a class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent,</a>All rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafted & Made with<i class="feather icon-heart pink"></i></span>
				<button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button>
			</p>
		</footer>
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
		<script>
			$('.add-more').click(function(){
				var html = $(".after-add-more").first().clone();
				$(html).find(".change").html("<a class='btn btn-danger remove'>- Remove</a>");
				$(".after-add-more").last().after(html);
			});
         
			$("body").on("click",".remove",function(){ 
				$(this).parents(".after-add-more").remove();
			});
			function followUpModal(leadId)
			{
				$('#leadId').val(leadId);
				$('#modalUploadImage').modal('show');
			}
			function submitFormBulk()
			{
				document.getElementById("submitButtonBulk").style.display = "none";
				document.getElementById("loadingButtonBulk").style.display = "block";
				document.getElementById("formIdAssignBulk").submit();
			}
			function submitAssignLimtForm()
			{
				document.getElementById("submitAssignLimtButton").style.display = "none";
				document.getElementById("loadingAssignLimtButton").style.display = "block";
				document.getElementById("formIdAssignLimt").submit();
			}
			function submitForm()
			{
				document.getElementById("submitButton").style.display = "none";
				document.getElementById("loadingButton").style.display = "block";
				document.getElementById("formId").submit();
			}
			function deleteDetails(x)
			{
				if(confirm("Are You Sure You Want To Delete This Lead???"))
				{
					var datastring = "valueId="+x;
					$.ajax({
							type: "POST",
							url: "asignLeadDeleteBackend",
							data: datastring,
							success: function(result)
							{
								alert(result);
								location.reload();
							}
						});
				}
			}
			function deleteCustomer(x)
			{
				if(confirm("Are You Sure You Want To Delete This Customer?"))
				{
					var datastring="selectCustomer="+x;
					$.ajax({
						url: "deleteCustomer",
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
		</script>
	</body>
</html> 