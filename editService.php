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
		if(in_array(32, $user_roles))
		{
			$mainPageName = "Manage Organization";
			$subPageName = "My Organization"; 
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Service Edit | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/pages/app-user.css">
		<link rel="stylesheet" type="text/css" href="assets/css/style.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css" />
	</head>
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
		<?php include 'base/header.php'; ?>
		<?php include 'base/menubar.php'; ?> 
		<div class="app-content content">
			<div class="content-overlay"></div>
			<div class="header-navbar-shadow"></div>
			<div class="content-wrapper">
				<div class="content-header row"></div>
				<div class="content-body">
					<section class="page-users-view"> 
					<?php 
						$selectServiceSubscribeLog = mysqli_query($conn,"select * from service_subscribe_log where log_id='".$function->dataDecryption($_GET['value'])."'");
						$rowServiceSubscribeLog = mysqli_fetch_array($selectServiceSubscribeLog);
						
						$selectServiceSubscribe = mysqli_query($conn,"select * from service_subscribe where service_subscribe_id='".$rowServiceSubscribeLog['service_subscribe_id']."'");
						$rowServiceSubscribe = mysqli_fetch_array($selectServiceSubscribe);
						
						$selectOrderPaymentDetails = mysqli_query($conn,"select * from payment_details where transaction_id='".$function->dataDecryption($_GET['value'])."' and transaction_type='Service'");
						$rowOrderPaymentDetails = mysqli_fetch_array($selectOrderPaymentDetails);

						$freelancerFees = "0.00";
						$freelancerRemarks = "";
						$freelancerRowId = "";
						$selectFreelancerChargeDetails = mysqli_query($conn,"select * from freelancer_charge_details where transaction_id='".$function->dataDecryption($_GET['value'])."' and transaction_type='Service'");
						if(mysqli_num_rows($selectFreelancerChargeDetails)>0)
						{
							$rowFreelancerChargeDetails = mysqli_fetch_array($selectFreelancerChargeDetails);
							$freelancerRowId = $rowFreelancerChargeDetails['freelancer_id'];
							$freelancerFees = $rowFreelancerChargeDetails['transaction_fees'];
							$freelancerRemarks = $rowFreelancerChargeDetails['remarks'];
						}
					?> 
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<div class="card-title">Service Details</div>
									</div>
									<div class="card-body">
										<div class="row">
											<div class="users-view-image">
												<img src="https://lenstax.com/images/logo.png" class="users-avatar-shadow w-100 rounded mb-2 pr-2 ml-1" alt="avatar">
											</div>
											<div class="col-12 col-sm-9 col-md-6 col-lg-5">
												<table>
													<tr>
														<td class="font-weight-bold">Service ID :&nbsp;&nbsp;</td>
														<td>#<?php echo $rowServiceSubscribeLog['log_id'];?><input type="hidden" value="<?php echo $_GET['value'];?>" id="serviceId"></td>
													</tr>
													<tr>
														<td class="font-weight-bold">Service Name :&nbsp;&nbsp;</td>
														<td>
														<?php 
															$selectServiceName = mysqli_query($conn,"SELECT * from service_master WHERE id='".$rowServiceSubscribeLog['service_id']."'");
															$rowServiceName = mysqli_fetch_array($selectServiceName);
															echo $rowServiceName['service_name'];
														?>
														</td>
													</tr>
													<tr>
														<td class="font-weight-bold">Service Status :&nbsp;&nbsp;</td>
														<td>
														<?php 
															$selectStatus = mysqli_query($conn,"SELECT * from service_status_master WHERE id='".$rowServiceSubscribeLog['status']."'");
															$rowStatus = mysqli_fetch_array($selectStatus);
															echo $rowStatus['status_name'];
														?>
														</td>
													</tr>
												</table>
											</div>
											<div class="col-12 col-md-12 col-lg-5">
												<table class="ml-0 ml-sm-0 ml-lg-0">
													<tr>
														<td class="font-weight-bold">Customer Name :&nbsp;&nbsp;</td>
														<td>
															<?php
																$selectCustomer = mysqli_query($conn,"select * from customer_master where customer_id='".$rowServiceSubscribeLog['customer_id']."'");
																$rowCustomer = mysqli_fetch_array($selectCustomer);
																echo $rowCustomer['first_name']." ".$rowCustomer['last_name'];
															?>
														</td>
													</tr>
													<tr>
														<td class="font-weight-bold">Organization Name :&nbsp;&nbsp;</td>
														<td>
															<?php
																$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$rowServiceSubscribeLog['organization_id']."'");
																$rowOrganization = mysqli_fetch_array($selectOrganization);
																echo $rowOrganization['organization_name'];
															?>
														</td>
													</tr>
													<tr>
														<td class="font-weight-bold">Payment Status :&nbsp;&nbsp;</td>
														<td>
															<?php 
																$selectPaymentStatus = mysqli_query($conn,"SELECT * from payment_status_master WHERE id='".$rowServiceSubscribeLog['payment_status']."'");
																$rowPaymentStatus = mysqli_fetch_array($selectPaymentStatus);
																echo $rowPaymentStatus['status_name'];
															?>
														</td>
													</tr>
												</table>
											</div>
											<div class="col-12">
												<button class="btn btn-primary mr-1" onclick="editModal();"><i class="feather icon-edit"></i> Update Details</button>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-6 col-12 ">
								<div class="card">
									<div class="card-header">
										<div class="card-title mb-2">Fees Details</div>
									</div>
									<div class="card-body">
										<table>
											<tr>
												<td style="min-width:170px;"><b>Professional Fees : </b></td>
												<td>Rs. <?php echo number_format($rowOrderPaymentDetails['professional_fees'],2);?> /-</td>
											</tr>
											<tr>
												<td class="font-weight-bold">Tax : </td>
												<td>Rs. <?php echo number_format($rowOrderPaymentDetails['tax_percent'],2);?> /-</td>
											</tr>
											<tr>
												<td class="font-weight-bold">Tax Amount : </td>
												<td>Rs. <?php echo number_format($rowOrderPaymentDetails['tax_amount'],2);?> /-</td>
											</tr>
											<tr>
												<td class="font-weight-bold">Government Fees : </td>
												<td>Rs. <?php echo number_format($rowOrderPaymentDetails['govt_fees'],2);?> /-</td>
											</tr>
											<tr>
												<td class="font-weight-bold">Others Fees : </td>
												<td>Rs. <?php echo number_format($rowOrderPaymentDetails['other_fees'],2);?> /-</td>
											</tr>
											<?php
												$totalFeesPayment = 0;
												$totalCustomerFeesPayment = 0;
												$totalFeesPayment = $rowOrderPaymentDetails['professional_fees']+$rowOrderPaymentDetails['tax_amount']+$rowOrderPaymentDetails['govt_fees']+$rowOrderPaymentDetails['other_fees'];
												$totalCustomerFeesPayment = $rowOrderPaymentDetails['customer_professional_fees']+$rowOrderPaymentDetails['customer_tax_amount']+$rowOrderPaymentDetails['customer_govt_fees']+$rowOrderPaymentDetails['customer_other_fees'];
											?>
											<tr>
												<td class="font-weight-bold" style="color:red;">Total Fees : </td>
												<td style="color:red;">Rs. <?php echo number_format($totalFeesPayment,2);?> /-</td>
											</tr>
											<tr>
												<td colspan="2">
													<button class="btn btn-outline-primary waves-effect waves-light" onclick="feesModal();"><i class="feather icon-edit"></i> Update fees</button>
												</td>
											</tr>
										</table>
									</div>
								</div>
							</div> 
							<div class="col-md-6 col-12 ">
								<div class="card">
									<div class="card-header">
										<div class="card-title mb-2">Others Details</div>
									</div>
									<div class="card-body">
										<table>
											<tr>
												<td class="font-weight-bold">Audit Type</td>
												<td>
													<?php
														if($rowServiceSubscribeLog['audit_type']==1)
														{
															echo "Audited";
														}
														else if($rowServiceSubscribeLog['audit_type']==2)
														{
															echo "Non Audited";
														}
														else if($rowServiceSubscribeLog['audit_type']==3)
														{
															echo "NA";
														}
													?>
												</td>
											</tr>
											<tr>
												<td class="font-weight-bold">For Period</td>
												<td><?php echo $rowServiceSubscribeLog['for_period'];?></td>
											</tr>
											<tr>
												<td class="font-weight-bold">Financial Year</td>
												<td><?php echo $rowServiceSubscribeLog['financial_year'];?></td>
											</tr>
											<tr>
												<td class="font-weight-bold">Created By</td>
												<td>
													<?php
														$selectCreatedBy = mysqli_query($conn,"select * from user_table where user_id='".$rowServiceSubscribeLog['create_by']."'");
														$rowCreatedBy = mysqli_fetch_array($selectCreatedBy);
														echo $rowCreatedBy['first_name']." ".$rowCreatedBy['last_name'];
													?>
												</td>
											</tr>
											<tr>
												<td class="font-weight-bold">Creation Date</td>
												<td><?php echo $rowServiceSubscribeLog['create_on'];?></td>
											</tr>
											<tr>
												<td class="font-weight-bold">Assign To</td>
												<td>
												<?php
													$selectAssignTo = mysqli_query($conn,"select * from user_table where user_id='".$rowServiceSubscribeLog['assign_to']."'");
													$rowAssignTo = mysqli_fetch_array($selectAssignTo);
													echo $rowAssignTo['first_name']." ".$rowAssignTo['last_name'];
												?>
												</td>
											</tr>
										</table>
									</div>
								</div>
							</div>
							<div class="col-md-6 col-12 ">
								<div class="card">
									<div class="card-header">
										<div class="card-title mb-2">Freelancer Details</div>
									</div>
									<div class="card-body">
										<table>
											<tr>
												<td><b>Select Freelancer : </b></td>
												<td>
													<select class="form-control" id="selectFreelancer">
														<option value="">Select Freelancer</option>
													<?php 
														$selectFreelancer = mysqli_query($conn,"select * from freelancer_details where status='1'");
														while($rowFreelancer = mysqli_fetch_array($selectFreelancer))
														{
													?>
														<option value="<?php echo $rowFreelancer['freelancer_id']; ?>" <?php if($rowFreelancer['freelancer_id']==$freelancerRowId){echo "selected";}?>><?php echo $rowFreelancer['freelancer_full_name'];?></option>
													<?php 
														}
													?>
													</select>
												</td>
											</tr>
											<tr>
												<td><b>Provide Amount : </b></td>
												<td><input type="number" class="form-control" placeholder="Provide Amount" value="<?php echo $freelancerFees;?>" id="amountFreelancer"></td>
											</tr>
											<tr>
												<td><b>Remarks : </b></td>
												<td><textarea class="form-control" placeholder="Remarks" id="remarksFreelancer"><?php echo $freelancerRemarks;?></textarea></td>
											</tr>
											<tr>
												<td colspan="2">
													<button type="button" onclick="submitFreelancerAmount();" id="submitButtonFreelancer" class="btn btn-primary mr-1 mb-1">Submit</button>
													<button style="display:none;" id="loadingButtonFreelancer" class="btn btn-danger mb-1" type="button" disabled>
														<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
														Loading...
													</button>
												</td>
											</tr>
										</table>
									</div>
								</div>
							</div>
							<div class="col-md-6 col-12 ">
								<div class="card">
									<div class="card-header">
										<div class="card-title mb-2">Remarks And Perticuler</div>
									</div>
									<div class="card-body">
										<table>
											<tr>
												<td class="font-weight-bold">Perticuler</td>
												<td><?php echo $rowServiceSubscribeLog['perticuler_details'];?></td> 
											</tr>
											<tr>
												<td class="font-weight-bold">Remarks</td>
												<td><?php echo $rowServiceSubscribeLog['remarks'];?></td>
											</tr>
										</table>
									</div>
								</div>
							</div>
							<div class="col-md-6 col-12 ">
								<div class="card">
									<div class="card-header">
										<div class="card-title mb-2">Documents</div>
									</div>
									<div class="card-body">
										<table>
										<?php
											$uploadedDocument = mysqli_query($conn,"select * from service_files where log_id='".$rowServiceSubscribeLog['log_id']."'");
											if(mysqli_num_rows($uploadedDocument)>0)
											{
												while($rowProductFile = mysqli_fetch_array($uploadedDocument))
												{
										?>
											<tr>
												<td class="font-weight-bold"><?php echo $rowProductFile['remarks'];?></td>
												<td><a class="download_file" href="uploads/<?php echo $rowProductFile['upl_file_name'];?>" download><button class="btn btn-success">Download <i class="fa fa-download"></i></button></a></td>
											</tr>
										<?php
												}
											}
											else
											{
										?>
											<tr>
												<td class="font-weight-bold">No Documents Uploaded</td> 
												<td></td>
											</tr>
										<?php
											}
										?>
											<tr>
												<td>&nbsp;</td> 
												<td><button class="btn btn-outline-success waves-effect waves-light" onclick="documentModal();"><i class="feather icon-upload-cloud"></i> Document Upload</button></td>
											</tr>
										</table>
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
											<form action="backendFilesFolders/serviceDocumentsUpload" id="orderDocumentsUpload" method="POST" enctype="multipart/form-data">
												<input type="hidden" name="value" value="<?php echo $_GET['value'];?>">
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
							<div class="modal fade" id="feesCollectionModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
								<div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
									<div class="modal-content">
										<div class="modal-header">
											<h5 class="modal-title" id="exampleModalScrollableTitle">Update Fees</h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">&times;</span>
											</button>
										</div>
										<div class="modal-body">
											<div class="row">
												<div class="form-group col-md-3">
													<label>Professional Fees</label> 
													<input type="number" id="professionalFees" value="<?php echo $rowOrderPaymentDetails['professional_fees'];?>" class="form-control" disabled>
												</div>
												<div class="form-group col-md-3">
													<label>Tax Percent</label>
													<input type="number" id="taxPercent" value="<?php echo $rowOrderPaymentDetails['tax_percent'];?>" class="form-control" disabled>
												</div>
												<div class="form-group col-md-3">
													<label>Tax Amount</label>
													<input type="number" id="taxAmount" value="<?php echo $rowOrderPaymentDetails['tax_amount'];?>" class="form-control" disabled>
												</div>
												<div class="form-group col-md-3">
													<label>Total</label>
													<input type="number" id="totalProfessionalFeesAmount" value="<?php echo $rowOrderPaymentDetails['total_professional_fees'];?>" class="form-control" onchange="calcProfessionalFees();">
												</div>
												<div class="form-group col-md-3">
													<label>Government Fees</label>
													<input type="number" id="governmentFees" value="<?php echo $rowOrderPaymentDetails['govt_fees'];?>" class="form-control">
												</div>
												<div class="form-group col-md-3">
													<label>Others Fees</label>
													<input type="number" id="othersFees" value="<?php echo $rowOrderPaymentDetails['other_fees'];?>" class="form-control">
												</div>
											</div>
											<script>
												function calcProfessionalFees()
												{
													totalProfessionalFeesAmount = document.getElementById("totalProfessionalFeesAmount").value;
													
													var taxPercent = 18;
													var professionalFees = 0;
													professionalFees = (totalProfessionalFeesAmount*100)/118;
													professionalFees = professionalFees.toFixed(2);
													document.getElementById("professionalFees").value = professionalFees;
													taxAmount = parseFloat(totalProfessionalFeesAmount)-parseFloat(professionalFees);
													document.getElementById("taxAmount").value = taxAmount.toFixed(2);
												}
											</script>
										</div>
										<div class="modal-footer">
											<button type="button" onclick="updateServicePayment();" id="updateServicePaymentButton" class="btn btn-primary mr-1 mb-1">Update</button>
											<button style="display:none;" id="loadingUpdateServicePaymentButton" class="btn btn-danger mb-1" type="button" disabled>
												<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
												Loading...
											</button>
										</div>
									</div>
								</div>
							</div>
							<div class="modal fade" id="updateServiceModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
								<div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
									<div class="modal-content">
										<div class="modal-header">
											<h5 class="modal-title" id="exampleModalScrollableTitle">Update Details</h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">&times;</span>
											</button>
										</div>
										<div class="modal-body">
											<div class="row">
												<div class="form-group col-md-4">
													<label>Audit Status</label>
													<select id="auditType" class="form-control">
														<option value="">Select Audit Status</option>
														<option value="1" <?php if($rowServiceSubscribeLog['audit_type']==1){echo "selected";}?>>Audited</option>
														<option value="2" <?php if($rowServiceSubscribeLog['audit_type']==2){echo "selected";}?>>Not Audited</option>
														<option value="3" <?php if($rowServiceSubscribeLog['audit_type']==3){echo "selected";}?>>NA</option>
													</select>
												</div>
												<div class="form-group col-md-4">
													<label>For Period</label>
													<select id="forPeriod" class="form-control">
														<option value="">Select Period</option>
													<?php
														if($rowServiceSubscribe['service_charge_cycle']=="Monthly")
														{
															$selectPeriod = mysqli_query($conn,"select * from period_details where cycle_id='1' and status='1' order by period_id desc");
														}
														else if($rowServiceSubscribe['service_charge_cycle']=="Quaterly")
														{
															$selectPeriod = mysqli_query($conn,"select * from period_details where cycle_id='2' and status='1' order by period_id desc");
														}
														else
														{
															$selectPeriod = mysqli_query($conn,"select * from period_details where cycle_id='3' and status='1' order by period_id desc");
														}
														while($rowPeriod = mysqli_fetch_array($selectPeriod)) 
														{
													?> 
															<option value="<?php echo $rowPeriod['period_details'];?>" <?php if($rowServiceSubscribeLog['for_period']==$rowPeriod['period_details']){echo "selected";}?>><?php echo $rowPeriod['period_details'];?></option>
													<?php
														}
													?>
													</select>
												</div> 
												<?php
													$filinnDateArr = explode(" ",$rowServiceSubscribeLog['filing_date']);
												?>
												<div class="form-group col-md-4">
													<label>Filing Date</label>
													<input type="date" id="filingDate" value="<?php echo $filinnDateArr[0];?>" class="form-control">
												</div>
												<div class="form-group col-md-4">
													<label>Service Due Date</label>
													<input type="date" id="serviceDueDate" value="<?php echo $rowServiceSubscribeLog['service_due_date'];?>" class="form-control">
												</div>
												<div class="form-group col-md-4">
													<label>Assign To</label>
													<select class="form-control" id="asignTo">
													<?php
														$selectAsinee = mysqli_query($conn, "SELECT * FROM user_table where status='ACTIVE' order by first_name");
														while($rowAsinee = mysqli_fetch_assoc($selectAsinee))
														{
															if($rowAsinee['user_id']==$rowServiceSubscribeLog['assign_to'])
															{
													?>
															<option value="<?php echo $rowAsinee['user_id'];?>" selected><?php echo $rowAsinee['first_name'].' '.$rowAsinee['mddle_name'].' '.$rowAsinee['last_name'];?></option>
													<?php
															}
															else
															{
													?>
															<option value="<?php echo $rowAsinee['user_id'];?>"><?php echo $rowAsinee['first_name'].' '.$rowAsinee['mddle_name'].' '.$rowAsinee['last_name'];?></option>
													<?php
															}
														}
													?>
													</select>
												</div>
												<div class="form-group col-md-4">
													<label>Service Status</label>
													<select class="form-control" id="serviceStatus">
													<?php
														$selectStatus = mysqli_query($conn, "SELECT * FROM service_status_master where id>='".$rowServiceSubscribeLog['status']."' order by id");
														while($rowStatus = mysqli_fetch_assoc($selectStatus))
														{
															if($rowStatus['id']==$rowServiceSubscribeLog['status'])
															{
													?>
															<option value="<?php echo $rowStatus['id'];?>" selected><?php echo $rowStatus['status_name'];?></option>
													<?php
															}
															else 
															{
													?>
															<option value="<?php echo $rowStatus['id'];?>"><?php echo $rowStatus['status_name'];?></option>
													<?php
															}
														}
													?>
													</select>
												</div>
												<div class="form-group col-md-4">
													<label>Renew Service</label>
													<select id="renewService" class="form-control">
														<option value="Yes">Yes</option>
														<option value="No" selected>No</option>
													</select>
												</div>
												<div class="form-group col-md-12">
													<label>Particuler Details</label>
													<input type="text" id="particulerDetails" value="<?php echo $rowServiceSubscribeLog['perticuler_details'];?>" class="form-control">
												</div>
												<div class="form-group col-md-12">
													<label>Remarks</label>
													<input type="text" id="remarksDetails" value="<?php echo $rowServiceSubscribeLog['remarks'];?>" class="form-control">
												</div>
											</div>
										</div>
										<div class="modal-footer">
											<button type="button" onclick="updateServiceDetails();" id="updateServiceDetailsButton" class="btn btn-primary mr-1 mb-1">Update</button>
											<button style="display:none;" id="loadingUpdateServiceDetailsButton" class="btn btn-danger mb-1" type="button" disabled>
												<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
												Loading...
											</button>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
					<!-- page users view end -->
				</div>
			</div>
		</div>
		<div class="sidenav-overlay"></div>
		<div class="drag-target"></div>
	   <!-- BEGIN: Footer-->
		<footer class="footer footer-static footer-light">
			<p class="clearfix blue-grey lighten-2 mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019<a class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent,</a>All rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafted & Made with<i class="feather icon-heart pink"></i></span>
				<button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button>
			</p>
		</footer>
		<script src="app-assets/vendors/js/vendors.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
		<script src="app-assets/js/scripts/pages/app-user.js"></script>
		<script> 
			function submitFreelancerAmount() 
			{
				document.getElementById("submitButtonFreelancer").style.display = "none";
				document.getElementById("loadingButtonFreelancer").style.display = "block";

				serviceId = $('#serviceId').val();
				selectFreelancer = $('#selectFreelancer').val();
				amountFreelancer = $('#amountFreelancer').val();
				remarksFreelancer = $('#remarksFreelancer').val();

				remarksFreelancer = remarksFreelancer.replaceAll("&","~");

				var datastring = "selectFreelancer="+selectFreelancer+"&amountFreelancer="+amountFreelancer+"&remarksFreelancer="+remarksFreelancer+"&role=submitFreelancerAmount&serviceId="+serviceId; 
				$.ajax({
					type: 'POST',
					url: 'backendFilesFolders/editServiceBackend',
					data: datastring,
					success: function (result)
					{ 
						str1=result;
						str1=str1.trim();
						
						if(!(str1.localeCompare("1")))
						{
							alert("Fees Upgdated Successfully !!!");
							location.reload();
						}
						else if(!(str1.localeCompare("2")))
						{
							alert("Error In Payment Table !!!");
							return;
						}
						else if(!(str1.localeCompare("3")))
						{
							alert("Due Amount Collected Already !!!");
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
			function documentModal()
			{
				$('#exampleModalScrollable').modal('show');
			}
			function editModal()
			{
				$('#updateServiceModal').modal('show');
			}
			function feesModal()
			{
				$('#feesCollectionModal').modal('show');
			}
			function renewModal()
			{
				$('#renewServiceModal').modal('show');
			}
			function updateServicePayment()
			{
				document.getElementById("updateServicePaymentButton").style.display = "none"; 
				document.getElementById("loadingUpdateServicePaymentButton").style.display = "block";
				
				serviceId = $('#serviceId').val();
				professionalFees = $('#professionalFees').val();
				taxPercent = $('#taxPercent').val();
				taxAmount = $('#taxAmount').val();
				governmentFees = $('#governmentFees').val();
				othersFees = $('#othersFees').val();
				professionalFeesCustomer = $('#professionalFees').val();
				taxPercentCustomer = $('#taxPercent').val();
				taxAmountCustomer = $('#taxAmount').val();
				governmentFeesCustomer = $('#governmentFees').val();
				othersFeesCustomer = $('#othersFees').val();
				
				var datastring = "professionalFees="+professionalFees+"&taxPercent="+taxPercent+"&taxAmount="+taxAmount+"&governmentFees="+governmentFees+"&othersFees="+othersFees+"&professionalFeesCustomer="+professionalFeesCustomer+"&taxPercentCustomer="+taxPercentCustomer+"&taxAmountCustomer="+taxAmountCustomer+"&governmentFeesCustomer="+governmentFeesCustomer+"&othersFeesCustomer="+othersFeesCustomer+"&role=updateFeesDetails&serviceId="+serviceId; 
				$.ajax({
					type: 'POST',
					url: 'backendFilesFolders/editServiceBackend',
					data: datastring,
					success: function (result)
					{ 
						str1=result;
						str1=str1.trim();
						
						if(!(str1.localeCompare("1")))
						{
							alert("Fees Upgdated Successfully !!!");
							location.reload();
						}
						else if(!(str1.localeCompare("2")))
						{
							alert("Error In Payment Table !!!");
							return;
						}
						else if(!(str1.localeCompare("3")))
						{
							alert("Due Amount Collected Already !!!");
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
			function updateServiceDetails()
			{
				document.getElementById("updateServiceDetailsButton").style.display = "none";
				document.getElementById("loadingUpdateServiceDetailsButton").style.display = "block";
				
				serviceId = $('#serviceId').val();
				auditType = $('#auditType').val();
				forPeriod = $('#forPeriod').val();
				filingDate = $('#filingDate').val();
				serviceDueDate = $('#serviceDueDate').val();
				asignTo = $('#asignTo').val();
				serviceStatus = $('#serviceStatus').val();
				renewService = $('#renewService').val();
				particulerDetails = $('#particulerDetails').val();
				remarksDetails = $('#remarksDetails').val();
				
				particulerDetails = particulerDetails.replace("&","~");
				remarksDetails = remarksDetails.replace("&","~");
				
				if(auditType=="")
				{
					alert("Please Provide Audit Type.");
					document.getElementById("updateServiceDetailsButton").style.display = "block";
					document.getElementById("loadingUpdateServiceDetailsButton").style.display = "none";
					return;
				}
				else if(filingDate=="")
				{
					alert("Please Provide Filing Date.");
					document.getElementById("updateServiceDetailsButton").style.display = "block";
					document.getElementById("loadingUpdateServiceDetailsButton").style.display = "none";
					return;
				}
				else if(serviceDueDate=="")
				{
					alert("Please Provide Service Due Date.");
					document.getElementById("updateServiceDetailsButton").style.display = "block";
					document.getElementById("loadingUpdateServiceDetailsButton").style.display = "none";
					return;
				}
				else
				{ 
					var datastring = "auditType="+auditType+"&forPeriod="+forPeriod+"&filingDate="+filingDate+"&serviceDueDate="+serviceDueDate+"&asignTo="+asignTo+"&serviceStatus="+serviceStatus+"&renewService="+renewService+"&particulerDetails="+particulerDetails+"&remarksDetails="+remarksDetails+"&role=updateServiceDetails&serviceId="+serviceId; 
					$.ajax({
						type: 'POST',
						url: 'backendFilesFolders/editServiceBackend',
						data: datastring,
						success: function (result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Details Upgdated Successfully !!!");
								location.reload();
							}
							else
							{
								alert("Database error "+result+" !!!");
								document.getElementById("updateServiceDetailsButton").style.display = "block";
								document.getElementById("loadingUpdateServiceDetailsButton").style.display = "none";
								return;
							}
						}
					});
				}
			}
			$('.add-more').click(function(){
				var html = $(".after-add-more").first().clone();
                $(html).find(".change").html("<a class='btn btn-danger remove'>- Remove</a>");
				$(".after-add-more").last().after(html);
			});
      
			$("body").on("click",".remove",function(){ 
				$(this).parents(".after-add-more").remove();
			});
			function submitForm()
			{
				document.getElementById("submitButton").style.display = "none";
				document.getElementById("loadingButton").style.display = "block";
				document.getElementById("orderDocumentsUpload").submit();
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