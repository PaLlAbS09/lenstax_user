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
		$mainPageName = "Manage Advance & Incentive";
		$subPageName = "Manage Advance & Incentive";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="">
		<title><?php echo $subPageName;?> | Lenstax</title>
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
		<style>
			/* UI Enhancements */
			body {
				background-color: #f8f8f8;
			}
			.card {
				border-radius: 16px;
				box-shadow: 0 10px 30px 0 rgba(0,0,0,0.08);
				border: none;
			}
			.card-header {
				border-bottom: 1px solid rgba(0,0,0,0.05);
				background-color: #fff;
				border-radius: 16px 16px 0 0 !important;
				padding: 1.5rem 1.5rem;
			}
			.card-title {
				font-weight: 600;
				color: #5e5873;
			}
			#myTable {
				border-collapse: separate;
				border-spacing: 0;
				width: 100%;
			}
			#myTable thead th {
				background-color: #f3f2f7;
				color: #5e5873;
				border-bottom: 2px solid #ebe9f1 !important;
				border-top: none;
				font-size: 0.85rem;
				font-weight: 700;
				text-transform: uppercase;
				letter-spacing: 0.5px;
				padding: 14px 10px;
				vertical-align: middle;
				white-space: nowrap;
			}
			#myTable thead th:first-child {
				border-top-left-radius: 8px;
			}
			#myTable thead th:last-child {
				border-top-right-radius: 8px;
			}
			#myTable tbody tr {
				transition: all 0.2s ease;
			}
			#myTable tbody tr:hover {
				background-color: #f6f6f9;
				transform: scale(1.002);
			}
			#myTable td {
				padding: 8px 6px;
				vertical-align: middle;
				border-top: none;
				border-bottom: 1px solid #ebe9f1;
				color: #6e6b7b;
			}
			.form-control {
				border-radius: 6px;
				border: 1px solid #d8d6de;
				transition: all 0.2s ease-in-out;
				padding: 0.4rem 0.6rem;
				font-size: 0.85rem;
				height: auto;
				background-color: #fff;
			}
			.form-control:focus {
				border-color: #7367f0;
				box-shadow: 0 3px 10px 0 rgba(115,103,240,0.1);
				background-color: #fff;
			}
			.form-control:disabled {
				background-color: #efefef;
				color: #5e5873;
				font-weight: 700;
				cursor: not-allowed;
				border-color: #efefef;
			}
			.btn-outline-success {
				background: linear-gradient(118deg, #28c76f, rgba(40,199,111,.7));
				color: #fff !important;
				border: none !important;
				border-radius: 8px !important;
				font-weight: 600;
				padding: 0.5rem 1.2rem;
				transition: all 0.3s ease;
				box-shadow: 0 4px 15px 0 rgba(40,199,111,.2);
			}
			.btn-outline-success:hover {
				box-shadow: 0 6px 20px 0 rgba(40,199,111,.35);
				transform: translateY(-2px);
			}
			.btn-outline-warning {
				border-radius: 6px !important;
				font-weight: 500;
				color: #ff9f43;
				border-color: #ff9f43;
				transition: all 0.2s ease;
			}
			.btn-outline-warning:hover {
				background-color: #ff9f43;
				color: #fff;
				box-shadow: 0 4px 12px 0 rgba(255,159,67,.2);
			}
			.btn-sm-compact {
				padding: 0.25rem 0.5rem;
				font-size: 0.75rem;
			}
			.chip {
				border-radius: 16px;
				font-weight: 600;
				padding: 4px 8px;
			}
			textarea.form-control {
				resize: none;
				min-height: 32px;
				line-height: 1.4;
			}
			.mb-compact {
				margin-bottom: 4px !important;
			}
			/* Styling the Net Amount specifically */
			input[id^="netAmount"] {
				font-weight: 700;
				color: #28c76f;
				background-color: rgba(40,199,111,.1) !important;
				border: 1px solid rgba(40,199,111,.2);
			}
			/* Better scrollbar for table responsive */
			.table-responsive::-webkit-scrollbar {
				height: 8px;
			}
			.table-responsive::-webkit-scrollbar-thumb {
				background: #c2c6dc;
				border-radius: 4px;
			}
			.table-responsive::-webkit-scrollbar-track {
				background: #f1f1f1;
			}
		</style>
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
					<section id="headers">
						<div class="row" id="table-contexual">
							<div class="col-12">
								<div class="card"> 
									<div class="card-header">
										<h4 class="card-title">Manage Advances & Incentives</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table table-hover mb-0 text-center" id="myTable">  
													<thead>
	                                                    <tr>
	                                                        <th>ID</th>
	                                                        <th class="text-left">Name</th>
	                                                        <th>Not Adj.<br>Adv.</th>
	                                                        <th>Adj.<br>Adv.</th>
	                                                        <th>Pend.<br>Lenstax</th>
	                                                        <th>Pend.<br>Ticto</th>
	                                                        <th>Pend.<br>Evening</th>
	                                                        <th style="min-width: 150px;">New Adv.</th>
	                                                        <!-- <th style="min-width: 120px;">Adv. Deduction</th>
	                                                        <th style="min-width: 150px;">Remarks</th> -->
	                                                        <th>Pay<br>Lenstax</th>
	                                                        <th>Pay<br>Ticto</th>
	                                                        <th>Pay<br>Evening</th>
	                                                        <th>Net Amount</th>
	                                                        <th>Action</th>
	                                                        <th>Status</th>
	                                                    </tr> 
	                                                </thead>
													<tbody>
													<?php
														$currentMonth = date('m');
														$currentYear = date('Y');
														$counter = 1;  
														if($_SESSION['userDataLenstaxCrm']['user_id']=='1000001') 
														{
															$selectEmployee = mysqli_query($conn,"select * from user_table where status='ACTIVE' and salary_status = '1' and user_id not in ('1000001','1000029','1000063') and user_roll not in ('17','18') order by first_name asc"); 
														}
														else
														{
															$selectEmployee = mysqli_query($conn,"select * from user_table where status='ACTIVE' and salary_status = '1' and user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."' and user_roll not in ('17','18')"); 
														}
														while($rowEmployee = mysqli_fetch_array($selectEmployee)) 
														{
															$full_name = $rowEmployee['first_name']." ".$rowEmployee['middle_name']." ".$rowEmployee['last_name'];
															
															$selectIncentive = mysqli_query($conn,"select sum(incentive_amount) as incentive from user_incentive_table where user_id='".$rowEmployee['user_id']."' and incentive_taken='0' and admin_approve='1'");
															$rowIncentive = mysqli_fetch_array($selectIncentive);
															$total_incentive = ($rowIncentive['incentive']=="") ? "0.00" : $rowIncentive['incentive']; 

															$selectTicto = mysqli_query($conn,"select sum(incentive_amount) as tictoIncentive from user_ticto_incentive where user_id='".$rowEmployee['user_id']."' and incentive_taken='0'");
															$rowTicto = mysqli_fetch_array($selectTicto);
															$total_ticto_incentive = ($rowTicto['tictoIncentive']=="") ? "0.00" : $rowTicto['tictoIncentive']; 

															$selectEveningdesk = mysqli_query($conn,"select sum(incentive_amount) as eveningdeskIncentive from user_eveningdesk_incentive where user_id='".$rowEmployee['user_id']."' and incentive_taken='0'");
															$rowEveningdesk = mysqli_fetch_array($selectEveningdesk);
															$total_eveningdesk_incentive = ($rowEveningdesk['eveningdeskIncentive']=="") ? "0.00" : $rowEveningdesk['eveningdeskIncentive']; 

															$selectPendingAdvance = mysqli_query($conn,"select sum(advance_amount - adjusted_amount) as pending_advance from user_advance_table where user_id='".$rowEmployee['user_id']."' and advance_taken='0'");
															$rowPendingAdvance = mysqli_fetch_array($selectPendingAdvance);
															$total_pending_advance = ($rowPendingAdvance['pending_advance']=="") ? "0.00" : $rowPendingAdvance['pending_advance'];

															$selectAdvance = mysqli_query($conn,"select sum(advance_amount - adjusted_amount) as advance from user_advance_table where user_id='".$rowEmployee['user_id']."' and advance_taken='0'");
															$rowAdvance = mysqli_fetch_array($selectAdvance);
															$total_advance = ($rowAdvance['advance']=="") ? "0.00" : $rowAdvance['advance'];

															$selectAdjustedAdvance = mysqli_query($conn,"select sum(adjusted_amount) as adjusted from user_advance_table where user_id='".$rowEmployee['user_id']."'");
															$rowAdjustedAdvance = mysqli_fetch_array($selectAdjustedAdvance);
															$total_adjusted_advance = ($rowAdjustedAdvance['adjusted']=="") ? "0.00" : $rowAdjustedAdvance['adjusted'];
													?>
														<tr class="dark-Text">
															<td class="align-middle">
	                                                        	<?php echo $rowEmployee['user_id'];?> 
	                                                        	<input type="hidden" id="userId<?php echo $counter;?>" value="<?php echo $rowEmployee['user_id'];?>">
	                                                        	<input type="hidden" id="pendingAdvanceAmount<?php echo $counter;?>" value="<?php echo round($total_pending_advance);?>">
                                                        	</td>
	                                                        <td class="align-middle text-left"><b style="white-space: nowrap;"><?php echo $full_name;?></b></td>
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="pendingAdvance<?php echo $counter;?>" value="<?php echo round($total_advance);?>" disabled></td>
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="adjustedAdvance<?php echo $counter;?>" value="<?php echo round($total_adjusted_advance);?>" disabled></td>
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="pendingIncentive<?php echo $counter;?>" value="<?php echo round($total_incentive);?>" disabled></td>
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="pendingTictoIncentive<?php echo $counter;?>" value="<?php echo round($total_ticto_incentive);?>" disabled></td>
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="pendingEveningdeskIncentive<?php echo $counter;?>" value="<?php echo round($total_eveningdesk_incentive);?>" disabled></td>
	                                                        <td class="align-middle">
																<input type="number" class="form-control text-center mb-compact" style="min-width: 90px;" id="advAmount<?php echo $counter;?>" placeholder="Adv." oninput="updateAdvanceIncentiveView(<?php echo $counter; ?>)">
																<textarea id="advRemarks<?php echo $counter;?>" placeholder="Adv. Remarks" class="form-control text-center" rows="1"></textarea>
															</td>
	                                                        <!-- <td class="align-middle">
																<select id="adjMode<?php echo $counter;?>" class="form-control mb-compact" onchange="toggleAdjustmentMode(<?php echo $counter;?>)">
																	<option value="incentive">With Incentiue</option>
																	<option value="manual">Manual Adjustment</option>
																</select>
																<button type="button" id="autoAdjustBtn<?php echo $counter;?>" class="btn btn-outline-warning btn-sm-compact round mb-compact w-100" onclick="autoAdjustAdvance(<?php echo $counter;?>)"><i class="feather icon-refresh-cw"></i> Auto</button>
																<input type="number" class="form-control text-center" id="advDeduction<?php echo $counter;?>" placeholder="Deduct" oninput="updateAdvanceIncentiveView(<?php echo $counter; ?>)">
															</td> -->
	                                                        <!-- <td class="align-middle"><textarea id="remarks<?php echo $counter;?>" placeholder="Remarks" style="display: none;" class="form-control" rows="1" disabled></textarea></td> -->
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="incIncentiveAmount<?php echo $counter;?>" placeholder="Pay" oninput="updateAdvanceIncentiveView(<?php echo $counter; ?>)" <?php if($total_incentive <= 0) echo "disabled"; ?>></td>
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="tictoIncentiveAmount<?php echo $counter;?>" placeholder="Pay" oninput="updateAdvanceIncentiveView(<?php echo $counter; ?>)" <?php if($total_ticto_incentive <= 0) echo "disabled"; ?>></td>
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="eveningdeskIncentiveAmount<?php echo $counter;?>" placeholder="Pay" oninput="updateAdvanceIncentiveView(<?php echo $counter; ?>)" <?php if($total_eveningdesk_incentive <= 0) echo "disabled"; ?>></td>
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="netAmount<?php echo $counter;?>" placeholder="Net" disabled></td>
	                                                        <td class="align-middle">
																<button type="button" class="btn btn-outline-success btn-sm round" onclick="submitData(<?php echo $counter; ?>);"><i class="feather icon-check"></i> Generate</button>
															</td>
															<td class="align-middle" id="tdSubmitStatus<?php echo $counter;?>">
	                                                        	<div class="chip chip-danger">
						                                            <div class="chip-body">
						                                                <div class="avatar"><i class="feather icon-slash"></i></div>
						                                                <span class="chip-text">Unlocked</span>
						                                            </div>
						                                        </div>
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
			function updateAdvanceIncentiveView(x) {
				var advAmountEl = document.getElementById("advAmount"+x);
				var advanceAmount = advAmountEl ? advAmountEl.value : "";
				var advDeductionEl = document.getElementById("advDeduction"+x);
				var advDeduction = advDeductionEl ? advDeductionEl.value : "";
				var incIncentiveAmountEl = document.getElementById("incIncentiveAmount"+x);
				var incentiveAmount = incIncentiveAmountEl ? incIncentiveAmountEl.value : "";
				var tictoIncentiveAmountEl = document.getElementById("tictoIncentiveAmount"+x);
				var tictoIncentiveAmount = tictoIncentiveAmountEl ? tictoIncentiveAmountEl.value : "";
				var eveningdeskIncentiveAmountEl = document.getElementById("eveningdeskIncentiveAmount"+x);
				var eveningdeskIncentiveAmount = eveningdeskIncentiveAmountEl ? eveningdeskIncentiveAmountEl.value : "";

				var adv = advanceAmount == "" ? 0 : parseFloat(advanceAmount);
				var advDed = advDeduction == "" ? 0 : parseFloat(advDeduction);
				var inc = incentiveAmount == "" ? 0 : parseFloat(incentiveAmount);
				var tictoInc = tictoIncentiveAmount == "" ? 0 : parseFloat(tictoIncentiveAmount);
				var eveningInc = eveningdeskIncentiveAmount == "" ? 0 : parseFloat(eveningdeskIncentiveAmount);
				var netAmount = adv + inc + tictoInc + eveningInc - advDed;
				document.getElementById("netAmount"+x).value = netAmount.toFixed(2);
			}

			function toggleAdjustmentMode(x) {
				var modeEl = document.getElementById("adjMode"+x);
				if (!modeEl) return;
				var mode = modeEl.value;
				var remarksField = document.getElementById("remarks"+x);
				var autoAdjustBtn = document.getElementById("autoAdjustBtn"+x);
				
				var incField = document.getElementById("incIncentiveAmount"+x);
				var tictoField = document.getElementById("tictoIncentiveAmount"+x);
				var eveningField = document.getElementById("eveningdeskIncentiveAmount"+x);

				var total_incentive = parseFloat(document.getElementById("pendingIncentive"+x).value) || 0;
				var total_ticto = parseFloat(document.getElementById("pendingTictoIncentive"+x).value) || 0;
				var total_evening = parseFloat(document.getElementById("pendingEveningdeskIncentive"+x).value) || 0;

				if (mode === 'manual') {
					remarksField.style.display = "block";
					remarksField.disabled = false;
					autoAdjustBtn.style.display = "none";
					
					incField.disabled = true; incField.value = "";
					tictoField.disabled = true; tictoField.value = "";
					eveningField.disabled = true; eveningField.value = "";
				} else {
					remarksField.style.display = "none";
					remarksField.disabled = true;
					remarksField.value = "";
					autoAdjustBtn.style.display = "inline-block";
					
					if(total_incentive > 0) incField.disabled = false;
					if(total_ticto > 0) tictoField.disabled = false;
					if(total_evening > 0) eveningField.disabled = false;
				}
				updateAdvanceIncentiveView(x);
			}

			function autoAdjustAdvance(x) {
				var pendingAdvance = parseFloat(document.getElementById("pendingAdvanceAmount"+x).value) || 0;
				var incentiveAmount = parseFloat(document.getElementById("incIncentiveAmount"+x).value) || 0;
				var tictoIncentiveAmount = parseFloat(document.getElementById("tictoIncentiveAmount"+x).value) || 0;
				var eveningdeskIncentiveAmount = parseFloat(document.getElementById("eveningdeskIncentiveAmount"+x).value) || 0;
				
				var totalIncentiveEntered = incentiveAmount + tictoIncentiveAmount + eveningdeskIncentiveAmount;
				
				var deductionInput = document.getElementById("advDeduction"+x);
				if (!deductionInput) return;
				if (pendingAdvance > 0 && totalIncentiveEntered > 0) {
					var maxDeduction = Math.min(pendingAdvance, totalIncentiveEntered);
					deductionInput.value = maxDeduction;
				} else if (pendingAdvance > 0) {
					deductionInput.value = pendingAdvance;
				} else {
					deductionInput.value = '';
					alert("No pending advance to adjust.");
				}
				updateAdvanceIncentiveView(x);
			}

			function submitData(x) {
				var userId = document.getElementById("userId"+x).value;
				
				var advAmountEl = document.getElementById("advAmount"+x);
				var advanceAmount = advAmountEl ? advAmountEl.value : "";
				var advRemarksEl = document.getElementById("advRemarks"+x);
				var advRemarks = advRemarksEl ? advRemarksEl.value : "";
				var advDeductionEl = document.getElementById("advDeduction"+x);
				var advDeduction = advDeductionEl ? advDeductionEl.value : "";
				var remarksEl = document.getElementById("remarks"+x);
				var remarks = remarksEl ? remarksEl.value : "";
				var incIncentiveAmountEl = document.getElementById("incIncentiveAmount"+x);
				var incentiveAmount = incIncentiveAmountEl ? incIncentiveAmountEl.value : "";
				var tictoIncentiveAmountEl = document.getElementById("tictoIncentiveAmount"+x);
				var tictoIncentiveAmount = tictoIncentiveAmountEl ? tictoIncentiveAmountEl.value : "";
				var eveningdeskIncentiveAmountEl = document.getElementById("eveningdeskIncentiveAmount"+x);
				var eveningdeskIncentiveAmount = eveningdeskIncentiveAmountEl ? eveningdeskIncentiveAmountEl.value : "";
				
				if(advanceAmount == "" && incentiveAmount == "" && tictoIncentiveAmount == "" && eveningdeskIncentiveAmount == "" && (advDeduction == "" || advDeduction == 0)) {
					alert("Please provide at least one amount to Generate !!!");
					return;
				}

				if (advanceAmount !== "" && parseFloat(advanceAmount) !== 0 && advRemarks.trim() === "") {
					alert("Please provide remarks for the new advance.");
					return;
				}

				var modeEl = document.getElementById("adjMode"+x);
				var mode = modeEl ? modeEl.value : "";
				if (mode === 'manual' && advDeduction > 0 && remarks.trim() === "") {
					alert("Please provide payment/deduction details in the remarks field for manual adjustment.");
					return;
				}

				updateAdvanceIncentiveView(x);

				var datastring = "action=submitData&userId="+userId+"&advanceAmount="+advanceAmount+"&advRemarks="+encodeURIComponent(advRemarks)+"&advDeduction="+advDeduction+"&remarks="+encodeURIComponent(remarks)+"&incentiveAmount="+incentiveAmount+"&tictoIncentiveAmount="+tictoIncentiveAmount+"&eveningdeskIncentiveAmount="+eveningdeskIncentiveAmount;
				
				$.ajax({
					type: 'POST',
					url: 'backendFilesFolders/manageAdvanceIncentiveBackend',
					data: datastring,
					success: function (result) 
					{
                        // alert(result);
						var str1 = result.trim();
						
						if(!(str1.localeCompare("1"))) {
						alert("Transaction Locked Successfully !!!"); 
						document.getElementById("tdSubmitStatus"+x).innerHTML = '<div class="chip chip-success mr-1"><div class="chip-body"><div class="avatar"><i class="feather icon-check-circle"></i></div><span class="chip-text">Locked</span></div></div>';
						location.reload(); 
					} else { 
						alert("Database Error!"); 
					}
					}
				});
			}
		</script>
		<script type="text/javascript">
		    $(document).ready(function () {
			    $('#myTable').DataTable({
			        paging: false
			    });
			});
		</script>
	</body>
</html> 
<?php
	}
?> 