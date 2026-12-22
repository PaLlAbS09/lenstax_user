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
			$subPageName = "Cash Payment";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Cash Payment | Lenstax</title>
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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
		<script>
			function uploadBill()
			{
				billDetails=document.getElementById("billExpense").value;
				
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
			function uploadList()
			{
				orgDetails=document.getElementById("selectFor").value;
				orgList=document.getElementById("orgList").value;
				itemList=document.getElementById("itemList").value;
				
				if(orgDetails==1)
				{
					document.getElementById("uploadOrg").style.display = "block";
					document.getElementById("uploadItem").style.display = "none";
				}
				else if(orgDetails==2)
				{					
					document.getElementById("uploadItem").style.display = "block";
					document.getElementById("uploadOrg").style.display = "none";
				}
				else
				{
					document.getElementById("uploadItem").style.display = "none";
					document.getElementById("uploadOrg").style.display = "none";
				}
			}
			function submitForm()
			{
				document.getElementById("submitButton").style.display = "block"; 
				document.getElementById("loadingButton").style.display = "none";
				
				// expenseDate=document.getElementById("expenseDate").value;
				selectFor=document.getElementById("selectFor").value;
				orgList=document.getElementById("orgList").value;
				itemList=document.getElementById("itemList").value;				
				amountExpense=document.getElementById("amountExpense").value;
				deductAmount=document.getElementById("deductAmount").value;
				remarksExpense=document.getElementById("remarksExpense").value;
				billExpense=document.getElementById("billExpense").value;
				BillFileExpense=document.getElementById("billFileExpense").value;
				
				/*if(expenseDate=="")
				{
					alert("Please Select Date Befor Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}								
				else*/ if(selectFor=="")
				{
					alert("Please Select Reason Befor Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}								
				else if(amountExpense=="")
				{
					alert("Please Provide Amount of the Item Befor Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else if(amountExpense<0)
				{
					alert("Please Provide Valid Amount Befor Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else if(deductAmount=="")
				{
					alert("Please Set Deducted From Befor Submit");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else if(billExpense=="")
				{
					alert("Please Select if There is Any Bill or Not");
					document.getElementById("submitButton").style.display = "block";
					document.getElementById("loadingButton").style.display = "none";
					return;
				}
				else if(billExpense==1)
				{	
					if(BillFileExpense=="")
					{
						alert("Please upload your bill");
						document.getElementById("submitButton").style.display = "block";
						document.getElementById("loadingButton").style.display = "none";
						return;
					}
					else
					{
						document.getElementById("formId").submit();
					}
				}
				else
				{
					document.getElementById("formId").submit(); 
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
										<h4 class="card-title">Add Expense</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="backendFilesFolders/cashPaymentBackend" method="POST" enctype="multipart/form-data">
												<div class="form-body">
													<div class="row">
														<!-- <div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Date</span> 
																</div>
																<div class="col-md-8"> 
																	<div class="position-relative has-icon-left">
																		<input type="date" class="form-control" value="<?php echo date("Y-m-d");?>" id="expenseDate" name="expenseDate">
																		<div class="form-control-position">
																			<i class="feather icon-calendar"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div> -->
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select For</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="selectFor" name="selectFor" class="form-control" onchange="uploadList()">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select For</option>
																			<option value="1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Organization</option>
																			<option value="2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Item</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-map"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6" id="uploadOrg" style="display:none;">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Organization</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="orgList" name="orgList" class="select2 form-control">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Organization</option>								
																		<?php
																		    if($_SESSION['userDataLenstaxCrm']['user_id']=='1000001' || $_SESSION['userDataLenstaxCrm']['user_id']=='1000027' || $_SESSION['userDataLenstaxCrm']['user_id']=='1000076')
																		    {
																		       $selectOrganization = mysqli_query($conn,"select * from organization_master where status='1'"); 
																		    }
																		    else
																		    {
																		        $selectOrganization = mysqli_query($conn,"select * from organization_master where status='1' and dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
																		    }
																			while ($rowOrganization = mysqli_fetch_array($selectOrganization))
																			{
																		?>
																			<option value="<?php echo $rowOrganization['organization_id'] ?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowOrganization['organization_name']?></option>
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
														<div class="col-6" id="uploadItem" style="display:none;">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Item</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="itemList" name="itemList" class="select2 form-control">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Item</option>								
																		<?php
																			$selectItem = mysqli_query($conn,"select * from item_list where status='1'");
																			while ($rowItem = mysqli_fetch_array($selectItem))
																			{
																		?>
																			<option value="<?php echo $rowItem['serial_no'] ?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowItem['item_name']?></option>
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
													</div>
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Amount</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="number" id="amountExpense" name="amountExpense" placeholder="Enter Amount" class="form-control" required>
																		<div class="form-control-position">
																			<i class="feather icon-user"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Deducted From</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="deductAmount" name="deductAmount" class="select2 form-control" onchange="uploadList()">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select</option>
																		<?php
																			$deductQuery = mysqli_query($conn, "SELECT * from received_in_out");
																			while ($deduct_fetch = mysqli_fetch_array($deductQuery))
																			{
																		?>
																			<option value="<?php echo $deduct_fetch['id'] ?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $deduct_fetch['account_name']?></option>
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
													</div>
													<div class="row">														
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Bill</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="billExpense" name="billExpense" class="select2 form-control" onchange="uploadBill()">
																			<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select</option>
																			<option value="1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Yes</option>
																			<option value="0">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;No</option>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-map"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div> 
													<div class="row">
														<div class="col-6" id="uploadBill" style="display:none;">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Upload Bill</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type='file' onchange="readURL(this);" id="billFileExpense" class="form-control" name="billFileExpense">
																		<div class="form-control-position">
																			<i class="feather icon-at-help-circle"></i>
																		</div>
																		<script>
																			function readURL(input)
																			{
																				if (input.files && input.files[0])
																				{
																					var reader = new FileReader();
																					reader.onload = function (e)
																					{
																						$('#blah')
																							.attr('src', e.target.result)
																							.width(150)
																							.height(200);
																					};
																					reader.readAsDataURL(input.files[0]);
																				}
																			}
																		</script>
																	</div>
																</div>
															</div>
														</div> 
														<div class="col-6" id="uploadBillImage" style="display:none;">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Image</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<img id="blah" src="app-assets/images/portrait/small/default.jpg" style="height:200px;width:200px;" alt="your image" />
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-12">
															<div class="form-group row">
																<div class="col-md-2">
																	<span>Remarks</span>
																</div>
																<div class="col-md-10">
																	<div class="position-relative has-icon-left">
																		<textarea id="remarksExpense" name="remarksExpense" placeholder="Remarks" class="form-control"></textarea>
																		<div class="form-control-position">
																			<i class="feather icon-user"></i>
																		</div>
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
		<div class="sidenav-overlay"></div>
		<div class="drag-target"></div>
		<?php include 'base/footer.php'; ?>
		<script src="app-assets/vendors/js/vendors.min.js"></script>
		<script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
		<script src="app-assets/js/scripts/forms/select/form-select2.js"></script>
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