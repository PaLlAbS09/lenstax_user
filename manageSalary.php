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
		$mainPageName = "Salary Process";
		$subPageName = "Salary Process";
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
										<?php
											$previousMonthLastDate = date('t', strtotime(date('Y-m-d')."-1 month"));     
											$previousMonth = date('m', strtotime(date('Y-m-d')."-1 month"));
											$previousMonthLetter = date('F', strtotime(date('Y-m-d')."-1 month")); 

											$presentMonthLastDate = date('t', strtotime(date('Y-m-d')."-0 month")); 
											$presentMonth = date('m', strtotime(date('Y-m-d')."-0 month"));
											$presentMonthLetter = date('F', strtotime(date('Y-m-d')."-0 month"));

											$previousYear = date('Y', strtotime(date('Y-m-d')."-0 month"));
											$previousMonthLastDate = date('t', strtotime(date('Y-m-d')."-1 month"));

											$firstDate = $previousYear."-".$previousMonth."-01 00:00:00";
											$lastDate = $previousYear."-".$previousMonth."-".$previousMonthLastDate." 23:59:59";
										?> 
										<h4 class="card-title">Salary - <?php echo $presentMonthLetter.", ".$previousYear;?></h4>
										<!-- <input type="text" id="test">  -->
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table table-bordered table-striped mb-0 text-center" id="myTable">  
													<thead class="thead-dark">
	                                                    <tr>
	                                                        <th>ID</th>
	                                                        <th class="text-left">Name</th>
	                                                        <th>Basic</th>
	                                                        <th>Lenstax Inc.</th>
	                                                        <th>Ticto Inc.</th>
															<th>Evening Inc.</th>
	                                                        <th>Gross</th>
	                                                        <th>Advance Amount</th>
	                                                        <th>Need To Pay</th>
	                                                        <th>Extra Allowance</th>
	                                                        <th>Net Salary</th>
	                                                        <th>Action</th>
	                                                        <th>Status</th>
	                                                    </tr> 
	                                                </thead>
													<tbody>
													<?php
														$counter = 1;  
														if($_SESSION['userDataLenstaxCrm']['user_id']=='1000001') 
														{
															$selectEmployee = mysqli_query($conn,"select * from user_table where status='ACTIVE' and salary_status = '1' and user_id not in ('1000001','1000029','1000063') and user_roll not in ('15','17','18') order by first_name asc"); 
														}
														else
														{
															$selectEmployee = mysqli_query($conn,"select * from user_table where status='ACTIVE' and salary_status = '1' and user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."' and user_roll not in ('15','17','18')"); 
														}
														while($rowEmployee = mysqli_fetch_array($selectEmployee)) 
														{
															$currentMonthStartDate = date('Y-m-01 00:00:00');
															$currentMonthEndDate = date('Y-m-t 23:59:59');

															$tictoIncentive= mysqli_query($conn,"select sum(incentive_amount) as tictoIncentive from user_ticto_incentive where user_id='".$rowEmployee['user_id']."' and incentive_taken='1' and incentive_lock_date_time >= '$currentMonthStartDate' and incentive_lock_date_time <= '$currentMonthEndDate'");
															$tictoIncentive= mysqli_fetch_array($tictoIncentive);

															$eveningdeskIncentive= mysqli_query($conn,"select sum(incentive_amount) as eveningdeskIncentive from user_eveningdesk_incentive where user_id='".$rowEmployee['user_id']."' and incentive_taken='1' and incentive_lock_date_time >= '$currentMonthStartDate' and incentive_lock_date_time <= '$currentMonthEndDate'");
															$eveningdeskIncentive= mysqli_fetch_array($eveningdeskIncentive);

															$addedDate = $rowEmployee['created_on'];
															$todayDate = date("Y-m-d");
															$previousDate = strtotime("-7 day", strtotime($todayDate)); 
															$toPreviousdate = date("Y-m-d", $previousDate);	

															$full_name = $rowEmployee['first_name']." ".$rowEmployee['middle_name']." ".$rowEmployee['last_name'];
															$selectIncentive = mysqli_query($conn,"select sum(incentive_amount) as incentive from user_incentive_table where user_id='".$rowEmployee['user_id']."' and incentive_taken='0' and admin_approve='1'");
															$rowIncentive = mysqli_fetch_array($selectIncentive);
															if($rowIncentive['incentive']=="")
															{
																$total_incentive = "0.00";
															}
															else
															{
																$total_incentive = $rowIncentive['incentive']; 
																// $total_incentive = "0.00";
															}
															
															$selectPaidIncentive = mysqli_query($conn,"select sum(incentive_amount) as paidIncentive from user_incentive_table where user_id='".$rowEmployee['user_id']."' and incentive_taken='1' and admin_approve='1' and incentive_taken_date >= '$currentMonthStartDate' and incentive_taken_date <= '$currentMonthEndDate'");
															$rowPaidIncentive = mysqli_fetch_array($selectPaidIncentive);
															$total_paid_incentive = ($rowPaidIncentive['paidIncentive']=="") ? "0.00" : $rowPaidIncentive['paidIncentive'];

															if($tictoIncentive['tictoIncentive']=="")
															{
																$total_paid_ticto_incentive = "0.00";
															}
															else
															{
																$total_paid_ticto_incentive = $tictoIncentive['tictoIncentive']; 
															}

															if($eveningdeskIncentive['eveningdeskIncentive']=="")
															{
																$total_paid_eveningdesk_incentive = "0.00";
															}
															else
															{
																$total_paid_eveningdesk_incentive = $eveningdeskIncentive['eveningdeskIncentive']; 
															}

															$selectAdvance = mysqli_query($conn,"select sum(advance_amount - adjusted_amount) as advance from user_advance_table where user_id='".$rowEmployee['user_id']."' and advance_taken='0'");
															$rowAdvance = mysqli_fetch_array($selectAdvance);
															if($rowAdvance['advance']=="")
															{
																$total_advance = "0.00";
															}
															else
															{
																$total_advance = $rowAdvance['advance'];
															}

															$basic_amt = empty($rowEmployee['basic_amount']) ? 0 : $rowEmployee['basic_amount'];
															$gross_salary = $basic_amt + $total_paid_incentive + $total_paid_ticto_incentive + $total_paid_eveningdesk_incentive;

															$selectSalaryDetails = mysqli_query($conn, "select * from ems_salary_details where user_id='".$rowEmployee['user_id']."' and salary_month='".$presentMonth."' and salary_year='".$previousYear."'");
															if(mysqli_num_rows($selectSalaryDetails)>0)
															{
																$rowSalaryDetails = mysqli_fetch_array($selectSalaryDetails); 
													?>
														<tr class="dark-Text">
															<td class="align-middle">
	                                                        	<?php echo $rowEmployee['user_id'];?> 
	                                                        	<input type="hidden" id="valueId<?php echo $counter;?>" value="<?php echo $rowEmployee['user_id'];?>">  
                                                        	</td>
	                                                        <td class="align-middle text-left"><b style="color: #ea5455; white-space: nowrap;"><?php echo $full_name;?></b></td>
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="basicSalary<?php echo $counter;?>" value="<?php echo $rowSalaryDetails['basic_salary'];?>" disabled></td>
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="paidIncentive<?php echo $counter;?>" value="<?php echo round($total_paid_incentive);?>" disabled></td>
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="tictoIncentive<?php echo $counter;?>" value="<?php echo $rowSalaryDetails['ticto_incentive'];?>" disabled></td>
															<td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="eveningdeskIncentive<?php echo $counter;?>" value="<?php echo $rowSalaryDetails['eveningdesk_incentive'];?>" disabled></td>
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="grossSalary<?php echo $counter;?>" value="<?php echo $rowSalaryDetails['gross_salary'];?>" disabled></td>
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="advanceAmount<?php echo $counter;?>" value="<?php echo $rowSalaryDetails['advance_amount'];?>" disabled></td>
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="needToPay<?php echo $counter;?>" value="<?php echo round($rowSalaryDetails['gross_salary'] - $rowSalaryDetails['advance_amount']);?>" disabled></td>
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="extraAllowance<?php echo $counter;?>" value="<?php echo $rowSalaryDetails['extra_allowance'];?>" disabled></td>
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="netSalary<?php echo $counter;?>" placeholder="Net Salary" value="<?php echo $rowSalaryDetails['net_salary'];?>" disabled></td>
	                                                        <td class="align-middle"><a href="paySlip?value=<?php echo $function->dataEncryption($rowEmployee['user_id']); ?>" target="_blank"><button type="button" class="btn btn-outline-danger btn-sm round"><i class="feather icon-file-text"></i> Slip</button></a></td>
	                                                        <td class="align-middle" id="tdSubmitStatus<?php echo $counter;?>">
	                                                        	<div class="chip chip-success">
						                                            <div class="chip-body">
						                                                <div class="avatar">
						                                                    <i class="feather icon-slash"></i> 
						                                                </div>
						                                                <span class="chip-text">Locked</span>  
						                                            </div>
						                                        </div>
	                                                        </td>
	                                                    </tr> 
													<?php
															}
															else 
															{
													?>
														<tr class="dark-Text">
	                                                        <td class="align-middle">
	                                                        	<?php echo $rowEmployee['user_id'];?>
	                                                        	<input type="hidden" id="valueId<?php echo $counter;?>" value="<?php echo $rowEmployee['user_id'];?>"> 
                                                        	</td>
	                                                        <td class="align-middle text-left" style="white-space: nowrap;">
	                                                        	<?php 
		                                                        	if($addedDate>=$toPreviousdate)
		                                                        	{
		                                                        ?>
		                                                        		<?php echo $full_name;?>
		                                                        <?php
		                                                        	}
		                                                        	else
		                                                        	{
		                                                        		echo $full_name;
		                                                        	}
	                                                        	?>
                                                        	</td>
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="basicSalary<?php echo $counter;?>" value="<?php if($rowEmployee['basic_amount']==Null){echo "0.00";} else{echo $rowEmployee['basic_amount'];}?>" disabled></td>
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="paidIncentive<?php echo $counter;?>" value="<?php echo round($total_paid_incentive);?>" disabled></td>
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="tictoIncentive<?php echo $counter;?>" value="<?php echo ($total_paid_ticto_incentive);?>" disabled></td>
															<td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="eveningdeskIncentive<?php echo $counter;?>" value="<?php echo ($total_paid_eveningdesk_incentive);?>" disabled></td>
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="grossSalary<?php echo $counter;?>" value="<?php echo round(number_format($gross_salary,2,'.','' ));?>" disabled></td>
	                                                        <td class="align-middle">
	                                                        <?php
	                                                        	if($_SESSION['userDataLenstaxCrm']['user_id']=='1000001')
	                                                        	{
	                                                        ?>
																<div class="d-flex justify-content-center mb-1">
																	<div class="custom-control custom-radio custom-control-inline">
																		<input type="radio" id="adjustYes<?php echo $counter;?>" name="adjustAdvance<?php echo $counter;?>" class="custom-control-input" onchange="updateSalaryView(<?php echo $counter; ?>)" value="yes" checked>
																		<label class="custom-control-label" for="adjustYes<?php echo $counter;?>">Yes</label>
																	</div>
																	<div class="custom-control custom-radio custom-control-inline">
																		<input type="radio" id="adjustNo<?php echo $counter;?>" name="adjustAdvance<?php echo $counter;?>" class="custom-control-input" onchange="updateSalaryView(<?php echo $counter; ?>)" value="no">
																		<label class="custom-control-label" for="adjustNo<?php echo $counter;?>">No</label>
																	</div>
																</div>
	                                                        	<input type="number" class="form-control text-center" style="min-width: 110px;" id="advanceAmount<?php echo $counter;?>" value="<?php echo round($total_advance);?>" placeholder="Advance" oninput="updateSalaryView(<?php echo $counter; ?>)">
	                                                        <?php
	                                                        	}
	                                                        	else
	                                                        	{
	                                                        ?>
	                                                        	<input type="number" class="form-control text-center" style="min-width: 110px;" id="advanceAmount<?php echo $counter;?>" value="<?php echo round($total_advance);?>" placeholder="Advance" disabled>
	                                                        <?php	
	                                                    		}
	                                                        ?>
	                                                        </td>
	                                                        <td class="align-middle">
	                                                        	<input type="number" class="form-control text-center" style="min-width: 110px;" id="needToPay<?php echo $counter;?>" value="<?php echo round($gross_salary - $total_advance);?>" disabled>
	                                                        </td>
	                                                        <td class="align-middle">
	                                                        <?php
	                                                        	if($_SESSION['userDataLenstaxCrm']['user_id']=='1000001')
	                                                        	{
	                                                        ?>
	                                                        	<input type="number" class="form-control text-center" style="min-width: 110px;" id="extraAllowance<?php echo $counter;?>" placeholder="Extra Allow." oninput="updateSalaryView(<?php echo $counter; ?>)">
	                                                        <?php
	                                                        	}
	                                                        	else
	                                                        	{
	                                                        ?>
	                                                        	<input type="number" class="form-control text-center" style="min-width: 110px;" id="extraAllowance<?php echo $counter;?>" placeholder="Extra Allow." disabled>
	                                                        <?php	
	                                                    		}
	                                                        ?>
	                                                        </td>
	                                                        <td class="align-middle"><input type="number" class="form-control text-center" style="min-width: 110px;" id="netSalary<?php echo $counter;?>" placeholder="Net Salary" disabled></td>
	                                                        <td class="align-middle">
	                                                        <?php
	                                                        	if($_SESSION['userDataLenstaxCrm']['user_id']=='1000001')
	                                                        	{
	                                                        ?>
	                                                        		<button type="button" class="btn btn-outline-info btn-sm round" onclick="lockSalary(<?php echo $counter; ?>);"><i class="feather icon-settings"></i> Generate</button>
	                                                        <?php
	                                                        	}
	                                                        	else
	                                                        	{
	                                                        		echo "Not Generated";
	                                                        	}
	                                                        ?>
	                                                        </td>
	                                                        <td class="align-middle" id="tdSubmitStatus<?php echo $counter;?>">
	                                                        	<div class="chip chip-danger">
						                                            <div class="chip-body">
						                                                <div class="avatar">
						                                                    <i class="feather icon-slash"></i>
						                                                </div>
						                                                <span class="chip-text">Unlocked</span>
						                                            </div>
						                                        </div>
	                                                        </td>
	                                                    </tr> 
													<?php
															}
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
			function updateSalaryView(x)
			{
				var basicSalary = document.getElementById("basicSalary"+x).value;
				var incEl = document.getElementById("incentive"+x);
				var incentive = incEl ? incEl.value : 0;
				var paidIncentive = document.getElementById("paidIncentive"+x).value;
				var tictoIncentive = document.getElementById("tictoIncentive"+x).value;
				var eveningdeskIncentive = document.getElementById("eveningdeskIncentive"+x).value;
				var advanceAmountInput = document.getElementById("advanceAmount"+x);
				var extraAllowance = document.getElementById("extraAllowance"+x).value;

				var adjustAdvanceRadio = document.querySelector('input[name="adjustAdvance'+x+'"]:checked');
				
				var adv = 0;
				if (adjustAdvanceRadio && adjustAdvanceRadio.value === 'yes') {
					advanceAmountInput.disabled = false;
					adv = advanceAmountInput.value ? parseFloat(advanceAmountInput.value) : 0;
				} else {
					advanceAmountInput.disabled = true;
				}

				var ext = extraAllowance ? parseFloat(extraAllowance) : 0;
				var bas = basicSalary ? parseFloat(basicSalary) : 0;
				var paidInc = paidIncentive ? parseFloat(paidIncentive) : 0;
				var tictoInc = tictoIncentive ? parseFloat(tictoIncentive) : 0;
				var eveningInc = eveningdeskIncentive ? parseFloat(eveningdeskIncentive) : 0;
				
				var grossSalary = bas + paidInc + tictoInc + eveningInc;
				document.getElementById("grossSalary"+x).value = grossSalary.toFixed(2);
				
				var needToPayAmt = grossSalary - adv;
				document.getElementById("needToPay"+x).value = needToPayAmt.toFixed(2);
				
				var netSalary = grossSalary + ext; 
				document.getElementById("netSalary"+x).value=netSalary.toFixed(2); 
			}

			function getSalaryValues(x) {
				var basicSalary = document.getElementById("basicSalary"+x).value;
				var incEl = document.getElementById("incentive"+x);
				var incentive = incEl ? incEl.value : 0;
				var tictoIncentive = document.getElementById("tictoIncentive"+x).value;
				var eveningdeskIncentive = document.getElementById("eveningdeskIncentive"+x).value;
				var grossSalary = document.getElementById("grossSalary"+x).value;
				var extraAllowance = document.getElementById("extraAllowance"+x).value;
				var netSalary = document.getElementById("netSalary"+x).value;
				var advanceAmount = 0;

				var adjustAdvanceRadio = document.querySelector('input[name="adjustAdvance'+x+'"]:checked');
				if (adjustAdvanceRadio && adjustAdvanceRadio.value === 'yes') {
					advanceAmount = document.getElementById("advanceAmount"+x).value;
				}

				return {
					basicSalary, incentive, tictoIncentive, eveningdeskIncentive, grossSalary, advanceAmount, extraAllowance, netSalary
				};
			}

			function lockSalary(x)
			{
				updateSalaryView(x); // Recalculate to ensure data is fresh
				var valueId = document.getElementById("valueId"+x).value;
				var { basicSalary, incentive, tictoIncentive, eveningdeskIncentive, grossSalary, advanceAmount, extraAllowance, netSalary } = getSalaryValues(x);
				
				var datastring = "status=lockSalary&userId="+valueId+"&basicSalary="+basicSalary+"&incentive="+incentive+"&tictoIncentive="+tictoIncentive+"&eveningdeskIncentive="+eveningdeskIncentive+"&grossSalary="+grossSalary+"&advanceAmount="+advanceAmount+"&extraAllowance="+extraAllowance+"&netSalary="+netSalary;
				$.ajax({
						type: 'POST',
						url: 'backendFilesFolders/manageSalaryBackend',
						data: datastring,
						success: function (result) 
						{
							// alert(result);
							// document.getElementById('test').value=result;
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Salary Locked Successfully !!!");
								document.getElementById("tdSubmitStatus"+x).innerHTML = '<div class="chip chip-success mr-1"><div class="chip-body"><div class="avatar"><i class="feather icon-check-circle"></i></div><span class="chip-text">Locked</span></div></div>';
								location.reload();
							}
							else if(!(str1.localeCompare("3")))
							{
								alert("Error in salary status !!!");
								location.reload();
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