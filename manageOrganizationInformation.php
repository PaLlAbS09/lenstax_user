										<div class="tab-pane <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="information"){echo "active";}}?>" id="information" aria-labelledby="information-tab" role="tabpanel">
											<style>
												/* High-End Modern Glowing Buttons */
												.btn-glow-primary {
													background: linear-gradient(135deg, #7367F0 0%, #CE9FFC 100%);
													border: none !important;
													color: #fff !important;
													font-weight: 700;
													box-shadow: 0 8px 20px rgba(115, 103, 240, 0.4) !important;
													transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
													border-radius: 12px;
													letter-spacing: 0.5px;
													padding: 12px 24px;
												}
												.btn-glow-primary:hover {
													transform: translateY(-3px);
													box-shadow: 0 12px 25px rgba(115, 103, 240, 0.6) !important;
												}
											
												.btn-glow-success {
													background: linear-gradient(135deg, #28c76f 0%, #81fbb8 100%);
													border: none !important;
													color: #fff !important;
													font-weight: 700;
													box-shadow: 0 8px 20px rgba(40, 199, 111, 0.4) !important;
													transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
													border-radius: 12px;
													letter-spacing: 0.5px;
													padding: 12px 24px;
												}
												.btn-glow-success:hover {
													transform: translateY(-3px);
													box-shadow: 0 12px 25px rgba(40, 199, 111, 0.6) !important;
												}
											
												.btn-glow-danger {
													background: linear-gradient(135deg, #ea5455 0%, #feb692 100%);
													border: none !important;
													color: #fff !important;
													font-weight: 700;
													box-shadow: 0 8px 20px rgba(234, 84, 85, 0.4) !important;
													transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
													border-radius: 12px;
													letter-spacing: 0.5px;
													padding: 12px 24px;
												}
												.btn-glow-danger:hover {
													transform: translateY(-3px);
													box-shadow: 0 12px 25px rgba(234, 84, 85, 0.6) !important;
												}
											
												/* Sleek Glass Cards */
												.card-unrealistic {
													background: rgba(255, 255, 255, 0.95);
													backdrop-filter: blur(20px);
													border: 1px solid rgba(255, 255, 255, 0.8);
													box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
													border-radius: 20px;
													position: relative;
													overflow: hidden;
													transition: all 0.4s ease;
												}
												.card-unrealistic::before {
													content: '';
													position: absolute;
													top: 0; left: 0; right: 0; height: 4px;
													background: linear-gradient(90deg, #7367F0, #28c76f, #ea5455, #ff9f43);
													background-size: 400% 400%;
													animation: gradientBar 6s ease infinite;
												}
												.card-unrealistic:hover {
													transform: translateY(-5px);
													box-shadow: 0 20px 45px rgba(0, 0, 0, 0.1);
												}
												@keyframes gradientBar {
													0% { background-position: 0% 50%; }
													50% { background-position: 100% 50%; }
													100% { background-position: 0% 50%; }
												}
												.card-unrealistic .card-header { 
										            background: transparent; 
										            border-bottom: 1px solid rgba(0,0,0,0.05); 
										            padding: 20px 25px; 
										        }
												.card-unrealistic .card-title { 
										            color: #333; 
										            font-weight: 800; 
										            font-size: 1.2rem;
										            letter-spacing: 0.5px; 
										        }
												
												/* Sleek Data Lists */
												.card-unrealistic dl.row { margin-bottom: 10px; align-items: center; }
												.card-unrealistic dl.row dt { color: #82868b; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px; text-align: right; padding-right: 15px; }
												.card-unrealistic dl.row dt.col-sm-1 { text-align: center; padding: 0; color: #d8d6de; }
												.card-unrealistic dl.row dd { 
										            color: #4b4b4b; 
										            font-weight: 600; 
										            background: #f8f8f8; 
										            border-radius: 8px; 
										            padding: 8px 15px; 
										            margin-bottom: 0; 
										            box-shadow: inset 0 2px 4px rgba(0,0,0,0.02); 
										            border-left: 4px solid #7367F0; 
										            transition: all 0.2s ease;
										        }
										        .card-unrealistic dl.row:hover dd {
										            background: #fff;
										            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
										            transform: translateX(3px);
										        }
												.heading-glow { 
										            font-weight: 900; 
										            font-size: 1.8rem;
										            letter-spacing: 0.5px; 
										            background: linear-gradient(135deg, #7367F0 0%, #ea5455 100%); 
										            -webkit-background-clip: text; 
										            -webkit-text-fill-color: transparent; 
										            margin-bottom: 15px;
										        }
												.btnAdjust{
													font-size: 1.3rem !important;
												}
											</style>
											<div class="media mb-2">
												<div class="media-body mt-50">  
													<h4 class="media-heading heading-glow"><?php echo $org_name ?> - [ LENS<?php echo $org_id ?> ]</h4>
													<div class="col-12 d-flex mt-1 px-0">
													<?php
														if($dedicated_manager==$_SESSION['userDataLenstaxCrm']['user_id'] || $relationship_manager==$_SESSION['userDataLenstaxCrm']['user_id'] || $_SESSION['userDataLenstaxCrm']['user_role']==1)
														{ 
													?>
														<button class="btn btn-glow-primary mr-1 btnAdjust" onclick="assignModal();"><i class="feather icon-edit-1"></i> Add New Service</button>
														<button class="btn btn-glow-success btnAdjust" onclick="assignOrderModal();"><i class="feather icon-edit-1"></i> Add New Order</button>
													<?php
														} 
													?>
														<input type="hidden" id="org_id" value="<?php echo $org_id; ?>"/>
														<input type="hidden" id="customer_id" value="<?php echo $org_cust; ?>" />
													</div>
													<div class="modal fade" id="service_assign_modal" tabindex="-1" role="dialog">
														<div class="modal-dialog" role="document">
															<div class="modal-content">
																<div class="modal-header">
																	<h5 class="modal-title">Assign New Service</h5>
																	<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																		<span aria-hidden="true">&times;</span>
																	</button>
																</div> 
																<div class="modal-body">
																	<div class="row">
																		<div class="col-md-6 mb-1">
																			<select name="categoryId" required id="service_id" onchange="getsubService();" class="form-control"> 
																				<option value="">Select Service Group</option>
																				<?php
																					$select_service = mysqli_query($conn, "select * from service_group_master where status='1'");
																					while($service_data = mysqli_fetch_assoc($select_service))
																					{
																						echo '<option value="'.$service_data['id'].'">'.$service_data['service_group_name'].'</option>';
																					}
																				?>
																			</select>
																		</div>
																		<div class="col-md-6 mb-1"> 
																			<select required="" name="categoryId" required id="sub_service" class="form-control">
																				<option value="">Select Service</option>
																				
																			</select> 
																		</div>
																		<div class="col-md-6 mb-1">
																			<input type="number" class="form-control" placeholder="Service Charge Annually" id="service_charge"/>
																		</div>
																		<div class="col-md-6 mb-1"> 
																			<select required="" name="cycle" required id="service_cycle" class="form-control">
																				<option value="">Service Cycle</option>
																				<option value="Monthly">Monthly</option>
																				<option value="Quaterly">Quaterly</option>
																				<option value="Yearly">Yearly</option>
																			</select>
																		</div>
																		<div class="col-md-12 mb-1">
																			<input type="text" class="form-control" placeholder="Remarks (If Any)" id="remarks"/> 
																		</div> 
																		<div class="col-12">
																			<p class="small mt-2"> Assign service for genarate productivity </p>
																		</div>
																	</div>
																</div>
																<div class="modal-footer">
																	<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
																	<button type="button" class="btn btn-primary" id="subcategoryTitle_btn" onclick="assignService();"><i class="feather icon-check"> </i>Assign Service</button>
																</div>
															</div>
														</div>
													</div>  
													<div class="modal fade" id="order_assign_modal" tabindex="-1" role="dialog">
														<div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
															<div class="modal-content">
																<div class="modal-header">
																	<h5 class="modal-title">Assign New Order</h5>
																	<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																		<span aria-hidden="true">&times;</span>
																	</button>
																</div>
																<div class="modal-body">
																	<div class="row">
																		<div class="form-group col-md-6">
																			<label>Select Product</label>
																			<select id="selectProduct" class="select2 form-control">
																				<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;--SELECT PRODUCT--</option>
																			<?php
																				$productGroup = mysqli_query($conn,"select * from product_group_master order by group_name");
																				while($rowProductGroup = mysqli_fetch_array($productGroup))
																				{
																			?>	
																				<optgroup label="<?php echo $rowProductGroup['group_name'];?>">
																				<?php 
																					$selectService = mysqli_query($conn,"select * from product_master where group_id='".$rowProductGroup['group_id']."' order by product_name");
																					while($rowService = mysqli_fetch_array($selectService))
																					{
																				?>	
																					<option value="<?php echo $rowService['product_id'];?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowService['product_name'];?></option>
																				<?php
																					}
																				?>
																				</optgroup>
																			<?php
																				}
																			?>
																			</select> 
																		</div> 
																		<div class="form-group col-md-6">
																			<label>Assign To</label>
																			<select class="select2 form-control" id="selectAssignTo">
																			<?php
																				$sqlUserDetails = mysqli_query($conn,"SELECT * FROM user_table where status='ACTIVE' order by first_name");
																				while($rowUserDetails = mysqli_fetch_assoc($sqlUserDetails))
																				{     
																			?>
																					<option value="<?php echo $rowUserDetails['user_id'];?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowUserDetails['first_name']." ".$rowUserDetails['last_name'];?></option>
																			<?php
																				}
																			?>
																			</select>
																		</div>
																	</div>
																	<div class="row">
																		<div class="form-group col-md-4">
																			<label>Professional Fees</label>
																			<input type="number" class="form-control" id="professionalFees" placeholder="Professional Fees">
																			<!-- <input type="text" class="form-control" id="test" name="test" placeholder="Professional Fees"> -->
																		</div>
																		<div class="form-group col-md-4">
																			<label>Government Fees</label>
																			<input type="number" class="form-control" id="governmentFees" placeholder="Government Fees">
																		</div>
																		<div class="form-group col-md-4">
																			<label>Others Fees</label>
																			<input type="number" class="form-control" id="othersFees" placeholder="Others Fees">
																		</div>
																	</div>
																</div>
																<div class="modal-footer">
																	<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
																	<button type="button" class="btn btn-primary" id="subcategoryTitle_btn" onclick="createNewOrder();"><i class="feather icon-check"> </i>Assign Order</button>
																</div>
															</div>
														</div>
													</div>
												</div> 
											</div> 
											<form action="manageOrganizationBackend" method="POST">
												<div class="row">
	                                                <div class="col-12">
	                                                    <div class="table-responsive px-1 mt-1">
	                                                        <h6 class="font-medium-2 header-3d"><i class="feather icon-clock mr-50 "></i>Yearly Service Due Date</h6>
	                                                        <table class="table table-3d text-center">
	                                                            <thead>
	                                                                <tr>
	                                                                    <th>Service Name</th>
	                                                                    <th>Due Date</th>
	                                                                    <th>Status</th>
	                                                                </tr>
	                                                            </thead>
	                                                            <tbody>
                                                            	<?php
                                                            		$endYear = date("Y-m-d");
                                                            		$startDate = "2022-04-01";
																	$endDate = date("Y-m-d");
                                                            		$selectServiceSubscribe = mysqli_query($conn,"select service_master.service_name,service_master.service_period,service_master.service_due_date,service_subscribe.service_subscribe_id,service_subscribe.service_charge_cycle,service_subscribe.created_on from service_subscribe join service_master on service_master.id=service_subscribe.service_id where service_subscribe.organization_id='".$org_id."' and service_master.service_due_date_status='1' and service_subscribe.status='1'");
                                                            		while($rowServiceSubscribe = mysqli_fetch_assoc($selectServiceSubscribe))
																	{
																		$presentDate = date("Y-m-d");

																		$selectServiceLogDetails = mysqli_query($conn, "select * from service_subscribe_log where service_subscribe_id='".$rowServiceSubscribe['service_subscribe_id']."' and filing_date like '".date("Y-m-")."%'");
																		$rowServiceLogDetails = mysqli_fetch_array($selectServiceLogDetails);

																		$dueDate = "";
																		if($rowServiceSubscribe['service_period']=="1")
																		{
																			if(date("m")=="04")
			                                                    			{
			                                                    				$finalDateChk = "April, ".date("Y");
			                                                    				$dueDate = date("Y")."-05-".$rowServiceSubscribe['service_due_date'];
			                                                    			}
			                                                    			else if(date("m")=="05")
			                                                    			{
			                                                    				$finalDateChk = "May, ".date("Y");
			                                                    				$dueDate = date("Y")."-06-".$rowServiceSubscribe['service_due_date'];
			                                                    			}
			                                                    			else if(date("m")=="06")
			                                                    			{
			                                                    				$finalDateChk = "June, ".date("Y");
			                                                    				$dueDate = date("Y")."-07-".$rowServiceSubscribe['service_due_date'];
			                                                    			}
			                                                    			else if(date("m")=="07")
			                                                    			{
			                                                    				$finalDateChk = "July, ".date("Y");
			                                                    				$dueDate = date("Y")."-08-".$rowServiceSubscribe['service_due_date'];
			                                                    			}
			                                                    			else if(date("m")=="08")
			                                                    			{
			                                                    				$finalDateChk = "August, ".date("Y");
			                                                    				$dueDate = date("Y")."-09-".$rowServiceSubscribe['service_due_date'];
			                                                    			}
			                                                    			else if(date("m")=="09")
			                                                    			{
			                                                    				$finalDateChk = "September, ".date("Y");
			                                                    				$dueDate = date("Y")."-10-".$rowServiceSubscribe['service_due_date'];
			                                                    			}
			                                                    			else if(date("m")=="10")
			                                                    			{
			                                                    				$finalDateChk = "October, ".date("Y");
			                                                    				$dueDate = date("Y")."-11-".$rowServiceSubscribe['service_due_date'];
			                                                    			}
			                                                    			else if(date("m")=="11")
			                                                    			{
			                                                    				$finalDateChk = "November, ".date("Y");
			                                                    				$dueDate = date("Y")."-12-".$rowServiceSubscribe['service_due_date'];
			                                                    			}
			                                                    			else if(date("m")=="12")
			                                                    			{
			                                                    				$finalDateChk = "December, ".date("Y");
			                                                    				$newYear = date("Y")+1;
			                                                    				$dueDate = $newYear."-01-".$rowServiceSubscribe['service_due_date'];
			                                                    			}
			                                                    			else if(date("m")=="01")
			                                                    			{
			                                                    				$finalDateChk = "January, ".date("Y");
			                                                    				$dueDate = date("Y")."-02-".$rowServiceSubscribe['service_due_date'];
			                                                    			}
			                                                    			else if(date("m")=="02")
			                                                    			{
			                                                    				$finalDateChk = "February, ".date("Y");
			                                                    				$dueDate = date("Y")."-03-".$rowServiceSubscribe['service_due_date'];
			                                                    			}
			                                                    			else if(date("m")=="03")
			                                                    			{
			                                                    				$finalDateChk = "March, ".date("Y");
			                                                    				$dueDate = date("Y")."-04-".$rowServiceSubscribe['service_due_date'];
			                                                    			}
																		}
																		else if($rowServiceSubscribe['service_period']=="2")
																		{
																			if(date("m")=="04" || date("m")=="05" || date("m")=="06")
			                                                    			{
			                                                    				$finalDateChk = "April-June, ".date("Y");
			                                                    				$dueDate = date("Y")."-07-".$rowServiceSubscribe['service_due_date'];
			                                                    			}
			                                                    			else if(date("m")=="07" || date("m")=="08" || date("m")=="09")
			                                                    			{
			                                                    				$finalDateChk = "July-September, ".date("Y");
			                                                    				$dueDate = date("Y")."-10-".$rowServiceSubscribe['service_due_date'];
			                                                    			}
			                                                    			else if(date("m")=="10" || date("m")=="11" || date("m")=="12")
			                                                    			{
			                                                    				$finalDateChk = "October-December, ".date("Y");
			                                                    				$dateYear = date("Y")+1;
			                                                    				$dueDate = $dateYear."-01-".$rowServiceSubscribe['service_due_date'];
			                                                    			}
			                                                    			else if(date("m")=="01" || date("m")=="02" || date("m")=="03")
			                                                    			{
			                                                    				$finalDateChk = "January-March, ".date("Y");
			                                                    				$dueDate = date("Y")."-04-".$rowServiceSubscribe['service_due_date'];
			                                                    			}
																		}
																		else if($rowServiceSubscribe['service_period']=="4")
																		{
																			$dueDate = $rowServiceSubscribe['service_due_date'];
																		}

																		if($dueDate!="")
																		{
																			$postDate = date('Y-m-d', strtotime('-7 days', strtotime($dueDate)));
																		}
																		if($dueDate!="")
																		{
																			if (($presentDate >= $postDate) && ($presentDate <= $dueDate))
																			{
                                                            	?>
	                                                                <tr class="table-danger">
                                                            	<?php
	                                                            			}
	                                                            			else
	                                                            			{
                                                				?>
                                                					<tr class="table-success">
                                                				<?php
                                                            				}
                                                            			}
                                                            			else
                                                            			{
                                                				?>
                                                					<tr>
                                                				<?php
                                                            			}
                                                            	?>
	                                                                    <td><?php echo $rowServiceSubscribe['service_name'];?></td>
	                                                                    <td><?php echo $dueDate;?></td> 
	                                                                    <td>
                                                                    	<?php 
                                                                    		if($rowServiceSubscribe['service_charge_cycle']=="Monthly") 
			                                                        		{
			                                                        			if($rowServiceSubscribe['created_on']>$startDate)
				                                                        		{
				                                                        			$limitYear = $rowServiceSubscribe['created_on'];
				                                                        		}
				                                                        		else
				                                                        		{
				                                                        			$limitYear = "2022-04-01";
				                                                        		} 
			                                                        			while($limitYear<$endYear)
			                                                        			{
			                                                        				$time = strtotime($limitYear);
																					$final = date("F, Y",$time);

																					$selectServiceSubscribeLog = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_subscribe_id='".$rowServiceSubscribe['service_subscribe_id']."' and organization_id='".$org_id."' and for_period='".$final."'"));
																					if($selectServiceSubscribeLog==0) 
																					{
																						echo "Not Filed - ".$final."<br>";
																					}
																					$limitYear = date("Y-m-d", strtotime("+1 month", $time));
			                                                        			}
			                                                        		}
			                                                        		else if($rowServiceSubscribe['service_charge_cycle']=="Quaterly")
			                                                        		{
			                                                        			if($rowServiceSubscribe['created_on']>$startDate)
				                                                        		{
				                                                        			$limitYear = $rowServiceSubscribe['created_on'];
				                                                        			$limitYearArray = explode("-",$limitYear);

																					if($limitYearArray[1]=="04" || $limitYearArray[1]=="05" || $limitYearArray[1]=="06")
					                                                    			{
					                                                    				$finalDateChk = "April-June, ".$limitYearArray[0];
					                                                    				$limitYearD = $limitYearArray[0]."-07-".$rowServiceSubscribe['service_due_date'];
					                                                    			}
					                                                    			else if($limitYearArray[1]=="07" || $limitYearArray[1]=="08" || $limitYearArray[1]=="09")
					                                                    			{
					                                                    				$finalDateChk = "July-September, ".$limitYearArray[0];
					                                                    				$limitYearD = $limitYearArray[0]."-10-".$rowServiceSubscribe['service_due_date'];
					                                                    			}
					                                                    			else if($limitYearArray[1]=="10" || $limitYearArray[1]=="11" || $limitYearArray[1]=="12")
					                                                    			{
					                                                    				$finalDateChk = "October-December, ".$limitYearArray[0];
					                                                    				$dateYear = $limitYearArray[0]+1;
					                                                    				$limitYearD = $dateYear."-01-".$rowServiceSubscribe['service_due_date'];
					                                                    			}
					                                                    			else if($limitYearArray[1]=="01" || $limitYearArray[1]=="02" || $limitYearArray[1]=="03")
					                                                    			{
					                                                    				$finalDateChk = "January-March, ".$limitYearArray[0];
					                                                    				$limitYearD = $limitYearArray[0]."-04-".$rowServiceSubscribe['service_due_date'];
					                                                    			}
				                                                        		}
				                                                        		else
				                                                        		{
				                                                        			$limitYearD = "April-June, 2022";
				                                                        		}
				                                                        		if(date("m")=="04" || date("m")=="05" || date("m")=="06")
				                                                    			{
				                                                    				$finalDateChk = "April-June, ".date("Y");
				                                                    				$dueDate = date("Y")."-07-".$rowServiceSubscribe['service_due_date'];
				                                                    			}
				                                                    			else if(date("m")=="07" || date("m")=="08" || date("m")=="09")
				                                                    			{
				                                                    				$finalDateChk = "July-September, ".date("Y");
				                                                    				$dueDate = date("Y")."-10-".$rowServiceSubscribe['service_due_date'];
				                                                    			}
				                                                    			else if(date("m")=="10" || date("m")=="11" || date("m")=="12")
				                                                    			{
				                                                    				$finalDateChk = "October-December, ".date("Y");
				                                                    				$dateYear = date("Y")+1;
				                                                    				$dueDate = $dateYear."-01-".$rowServiceSubscribe['service_due_date'];
				                                                    			}
				                                                    			else if(date("m")=="01" || date("m")=="02" || date("m")=="03")
				                                                    			{
				                                                    				$finalDateChk = "January-March, ".date("Y");
				                                                    				$dueDate = date("Y")."-04-".$rowServiceSubscribe['service_due_date'];
				                                                    			}

				                                                    			$limitDatePeriod1 = mysqli_fetch_array(mysqli_query($conn,"select period_id from period_details where cycle_id='2' and status='1' and period_details='".$limitYearD."'"));
				                                                    			$limitDatePeriod2 = mysqli_fetch_array(mysqli_query($conn,"select period_id from period_details where cycle_id='2' and status='1' and period_details='".$finalDateChk."'"));

				                                                    			$selectPeriod = mysqli_query($conn,"select * from period_details where cycle_id='2' and status='1' and period_id between '".$limitDatePeriod1['period_id']."' and '".$limitDatePeriod2['period_id']."' order by period_id asc");
			                                                        			while($rowPeriod = mysqli_fetch_array($selectPeriod))
			                                                        			{
			                                                        				$selectServiceSubscribeLog = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_subscribe_id='".$rowServiceSubscribe['service_subscribe_id']."' and organization_id='".$org_id."' and for_period='".$rowPeriod['period_details']."'"));
			                                                        				if($selectServiceSubscribeLog==0) 
																					{
																						echo "Not Filed - ".$rowPeriod['period_details']."<br>";
																					}
			                                                        			}
			                                                        		}
			                                                        		else if($rowServiceSubscribe['service_charge_cycle']=="Yearly") 
			                                                        		{
			                                                        			if($presentDate>$dueDate)
			                                                        			{
				                                                        			if(date("m")=="01" || date("m")=="02" || date("m")=="03")
				                                                        			{
				                                                        				$yearValue1 = date("Y")-1;
				                                                        				$yearValue2 = date("Y");
				                                                        				$finalDateChk = "April-March, ".$yearValue1."-".$yearValue2;
				                                                        			}
				                                                        			else
				                                                        			{
				                                                        				$yearValue1 = date("Y");
				                                                        				$yearValue2 = date("Y")+1;
				                                                        				$finalDateChk = "April-March, ".$yearValue1."-".$yearValue2;
				                                                        			}
				                                                        		}
				                                                        		else
				                                                        		{
				                                                        			if(date("m")=="01" || date("m")=="02" || date("m")=="03")
				                                                        			{
				                                                        				$yearValue1 = date("Y")-2;
				                                                        				$yearValue2 = date("Y");
				                                                        				$finalDateChk = "April-March, ".$yearValue1."-".$yearValue2;
				                                                        			}
				                                                        			else
				                                                        			{
				                                                        				$yearValue1 = date("Y")-1;
				                                                        				$yearValue2 = date("Y");
				                                                        				$finalDateChk = "April-March, ".$yearValue1."-".$yearValue2;
				                                                        			}
				                                                        		}

																				$selectServiceSubscribeLog = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_subscribe_id='".$rowServiceSubscribe['service_subscribe_id']."' and organization_id='".$org_id."' and for_period='".$final."'"));
																				if($selectServiceSubscribeLog==0) 
																				{
																					echo "Not Filed - ".$finalDateChk."<br>";
																				}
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
	                                                </div>
                                                <?php
													if($organization_type=="Company" || $organization_type=="LLP")
													{
                                                ?>
	                                                <div class="col-12 mt-1">
	                                                    <div class="table-responsive px-1 mt-1">
	                                                        <h6 class="font-medium-2 header-3d-alt"><i class="feather icon-users mr-50 "></i>Director DIN Details</h6>
	                                                        <table class="table table-3d text-center">
	                                                            <thead>
	                                                                <tr>
	                                                                    <th>Director Name</th>
	                                                                    <th>DIN Number</th>
                                                                    <?php 
                                                                    	if($dedicated_manager==$_SESSION['userDataLenstaxCrm']['user_id'] || $relationship_manager==$_SESSION['userDataLenstaxCrm']['user_id'] || $_SESSION['userDataLenstaxCrm']['user_role']==1)
																		{
                                                                    ?>
	                                                                    <th></th>
                                                                    <?php 
                                                                    	}
                                                                    ?>
	                                                                </tr>
	                                                            </thead> 
	                                                            <tbody> 
                                                            	<?php
                                                            		$counterDINNumber = 1;
                                                            		$selectOrganizationDINNumber = mysqli_query($conn,"select * from organization_din_number_details where organization_id='".$org_id."'");
                                                            		while($rowOrganizationDINNumber = mysqli_fetch_assoc($selectOrganizationDINNumber))
																	{
                                                				?>
                                                					<tr>
	                                                                    <td><?php echo $rowOrganizationDINNumber['director_name'];?></td>
	                                                                    <td><?php echo $rowOrganizationDINNumber['din_number'];?></td>
                                                                    <?php 
                                                                    	if($dedicated_manager==$_SESSION['userDataLenstaxCrm']['user_id'] || $relationship_manager==$_SESSION['userDataLenstaxCrm']['user_id'] || $_SESSION['userDataLenstaxCrm']['user_role']==1) 
																		{
                                                                    ?> 
	                                                                    <td>
	                                                                    	<div class="position-relative d-inline-block mr-2">
									                                            <a href="#" data-toggle="modal" data-target="#din_update_modal<?php echo $counterDINNumber;?>"><i class="feather icon-edit font-medium-5 text-primary"></i></a>
									                                            <input type="hidden" value="<?php echo $rowOrganizationDINNumber['id'];?>" id="hotListId<?php echo $counterDINNumber;?>">
									                                            <div class="modal fade" id="din_update_modal<?php echo $counterDINNumber;?>" tabindex="-1" role="dialog">
																					<div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
																						<div class="modal-content">
																							<div class="modal-header">
																								<h5 class="modal-title">Update DIN</h5>
																								<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																									<span aria-hidden="true">&times;</span>
																								</button>
																							</div>
																							<div class="modal-body">
																								<div class="row">
																									<div class="form-group col-md-6">
																										<label>Director Name</label>
																										<input type="text" class="form-control" id="directorName<?php echo $counterDINNumber;?>" placeholder="Director Name" value="<?php echo $rowOrganizationDINNumber['director_name'];?>">
																									</div>
																									<div class="form-group col-md-6">
																										<label>DIN Number</label>
																										<input type="text" class="form-control" id="dinNumber<?php echo $counterDINNumber;?>" placeholder="DIN Number" value="<?php echo $rowOrganizationDINNumber['din_number'];?>">
																									</div>
																								</div>
																							</div>
																							<div class="modal-footer">
																								<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
																								<button type="button" class="btn btn-primary" id="subcategoryTitle_btn" onclick="updateNewDIN(<?php echo $counterDINNumber;?>);"><i class="feather icon-check"> </i>Update DIN</button>
																							</div> 
																						</div>
																					</div>
																				</div>
									                                        </div>
	                                                                    </td>
                                                                    <?php 
                                                                    	}
                                                                    ?>
	                                                                </tr> 
                                                                <?php 
                                                                		$counterDINNumber++; 
                                                                	} 
                                                                ?>
	                                                            </tbody>
	                                                        </table> 
	                                                    </div>
	                                                </div> 
                                                <?php 
                                                	}
                                                ?> 
													<div class="col-12 col-sm-6"> 
														<div class="card card-unrealistic">
							                                <div class="card-header">
							                                    <h4 class="card-title">Organization Details</h4>
							                                </div>
							                                <div class="card-content">
							                                    <div class="card-body">
							                                        <div class="card-text">
							                                            <dl class="row">
							                                                <dt class="col-sm-5">Organization Type</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $organization_type;?></dd>
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">Organization Nature</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $organization_nature;?></dd>
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">Organization Group</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $organization_group;?></dd>
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">GST Type</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $organization_gst_type;?></dd> 
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">Audit Status</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $is_gst_audited;?></dd>
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">Positivity Status</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $based_on_positivity;?></dd> 
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">Opening Balance</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $opening_balance;?></dd>
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">Dedicated Manager</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $first_nameDM.' '.$middle_nameDM.' '.$last_nameDM;?></dd>
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">Status</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo strtoupper($status);?></dd>
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">About Organization</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $organization_remarks;?></dd> 
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">Branch ID</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $branch_name;?></dd> 
							                                            </dl>
							                                        </div>
							                                    </div>
							                                </div>
							                            </div>
						                            </div>
													<div class="col-12 col-sm-6">
														<div class="card card-unrealistic">
							                                <div class="card-header">
							                                    <h4 class="card-title">Others Details</h4>
							                                </div>
							                                <div class="card-content">
							                                    <div class="card-body">
							                                        <div class="card-text">
							                                            <dl class="row">
							                                                <dt class="col-sm-5">Lead Status</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $organization_lead_status;?></dd> 
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">Customer Name</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $first_name.' '.$middle_name.' '.$last_name.' ('.$org_cust.') ';?></dd>
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">E - Mail ID</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $email;?></dd>
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">Mobile</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $mobile;?></dd>
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">Alternate Mobile</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $whatsapp;?></dd>
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">Address</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $org_address;?></dd>
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">PAN Number</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $organization_pan;?></dd>
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">GST Number</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $organization_gst;?></dd>
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">PF</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $organization_pfr;?></dd>
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">ESIC</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $organization_esicr;?></dd>
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">P - TAX</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $organization_ptax;?></dd>
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">TAN Number</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $organization_tan;?></dd>
							                                            </dl>
							                                            <dl class="row">
							                                                <dt class="col-sm-5">CIN Number</dt>
							                                                <dt class="col-sm-1">:</dt>
							                                                <dd class="col-sm-6"><?php echo $organization_cin;?></dd>
							                                            </dl>
							                                        </div>
							                                    </div>
							                                </div>
							                            </div>
						                            </div>
												</div>
												<div class="row">
													<div class="col-12 col-sm-8">
														<div class="col-12 d-flex flex-sm-row flex-column justify-content-end mt-1">
													<?php
														if($dedicated_manager==$_SESSION['userDataLenstaxCrm']['user_id'] || $relationship_manager==$_SESSION['userDataLenstaxCrm']['user_id'] || $_SESSION['userDataLenstaxCrm']['user_role']==1)
														{
													?>
														
															<button type="button" class="btn btn-glow-primary mb-1 mb-sm-0 mr-1" onclick="updateOrganization(<?php echo "'".$_GET['value']."'";?>);">Update Organization</button>
													<?php 
															if($organization_type=="Company" || $organization_type=="LLP")
															{ 
													?>  
															<button type="button" class="btn btn-glow-danger mb-1 mb-sm-0 mr-1" onclick="addOrganizationDin();">DIN Add</button>
															<div class="modal fade" id="din_manage_modal" tabindex="-1" role="dialog">
																<div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
																	<div class="modal-content">
																		<div class="modal-header">
																			<h5 class="modal-title">Manage DIN</h5>
																			<button type="button" class="close" data-dismiss="modal" aria-label="Close"> 
																				<span aria-hidden="true">&times;</span>
																			</button>
																		</div>
																		<form action="backendFilesFolders/uploadDinNumberBackend" id="uploadDinNumber" method="POST" enctype="multipart/form-data">
																			<input type="hidden" id="organizationId" name="organizationId" value="<?php echo $_GET['value'];?>">
																			<div class="modal-body">
																				<div class="row after-add-more-din">
																					<!-- <div class="form-group col-md-6">
																						<label>Director Name</label>
																						<input type="text" class="form-control" name="directorName[]" placeholder="Director Name">
																					</div>
																					<div class="form-group col-md-6">
																						<label>DIN Number</label>
																						<input type="text" class="form-control" name="dinNumber[]" placeholder="DIN Number">
																					</div>
																					<div class="form-group col-md-6 change-din">
																						<a class="btn btn-success add-more-din">+ Add More</a>
																					</div> -->
																					<div class="form-group col-md-6">
																						<label>Director Name</label>
																						<input type="text" class="form-control" id="directorName" name="directorName" placeholder="Director Name">
																					</div>
																					<div class="form-group col-md-6">
																						<label>DIN Number</label>
																						<input type="text" class="form-control" id="dinNumber" name="dinNumber" placeholder="DIN Number">
																					</div>
																				</div>
																			</div>
																			<div class="modal-footer">
																				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
																				<button type="button" class="btn btn-primary" id="createDin" onclick="createNewDIN();"><i class="feather icon-check"> </i>Add DIN</button>
																			</div>
																		</form>
																	</div>
																</div>
															</div>
													<?php
															} 
														}
													?>
															<button type="button" class="btn btn-glow-success mb-1 mb-sm-0 mr-1" onClick="window.open('http://system.lenstax.com/document-loader?order_id=<?php echo $_GET['value'];?>','Document Upload','width=600,height=400');">View Files</button>
														</div>
													</div>
												</div>
											</form>
										</div> 