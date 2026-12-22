										<div class="tab-pane <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="information"){echo "active";}}?>" id="information" aria-labelledby="information-tab" role="tabpanel">
											<div class="media mb-2">
												<div class="media-body mt-50"> 
													<h4 class="media-heading"><?php echo $org_name ?> - [ LENS<?php echo $org_id ?> ]</h4>
													<div class="col-12 d-flex mt-1 px-0">
													<?php
														if($_SESSION['userDataLenstaxCrm']['user_id']==$dedicated_manager || $_SESSION['userDataLenstaxCrm']['user_role']=="1")
														{ 
													?>
														<button class="btn btn-primary mr-1" onclick="assignModal();"><i class="feather icon-edit-1"></i> Add New Service</button>
														<button class="btn btn-success" onclick="assignOrderModal();"><i class="feather icon-edit-1"></i> Add New Order</button>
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
	                                                    <div class="table-responsive border rounded px-1 ">
	                                                        <h6 class="border-bottom py-1 mx-1 mb-0 font-medium-2"><i class="feather icon-lock mr-50 "></i>Yearly Service Due Date</h6>
	                                                        <table class="table table-bordered">
	                                                            <thead>
	                                                                <tr class="table-light">
	                                                                    <th>Service Name</th>
	                                                                    <th>Due Date</th>
	                                                                </tr>
	                                                            </thead> 
	                                                            <tbody>
                                                            	<?php
                                                            		$selectServiceSubscribe = mysqli_query($conn,"select service_master.service_name,service_master.service_period,service_master.service_due_date,service_subscribe.service_subscribe_id from service_subscribe join service_master on service_master.id=service_subscribe.service_id where service_subscribe.organization_id='".$org_id."'");
                                                            		while($rowServiceSubscribe = mysqli_fetch_assoc($selectServiceSubscribe))
																	{
																	$presentDate = date("Y-m-d");
																		
																		$dueDate = "";
																		if($rowServiceSubscribe['service_period']=="1")
																		{
																			$dueDate = date("Y-m-").$rowServiceSubscribe['service_due_date'];
																		}
																		else if($rowServiceSubscribe['service_period']=="4")
																		{
																			$dueDate = $rowServiceSubscribe['service_due_date'];
																		}

																		if($dueDate!="")
																		{
																			$postDate = date('Y-m-d', strtotime('-7 days', strtotime($dueDate)));
																		}

																		$selectServiceLogDetails = mysqli_query($conn, "select * from service_subscribe_log where service_subscribe_id='".$rowServiceSubscribe['service_subscribe_id']."' and filing_date like '".date("Y-m-")."%'");
																		$rowServiceLogDetails = mysqli_fetch_array($selectServiceLogDetails);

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
	                                                                </tr>
                                                                <?php 
                                                                	}
                                                                ?>
	                                                            </tbody>
	                                                        </table>
	                                                    </div>
	                                                </div> 
													<div class="col-12 col-sm-6">
														<div class="card">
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
							                                        </div>
							                                    </div>
							                                </div>
							                            </div>
						                            </div>
													<div class="col-12 col-sm-6">
														<div class="card">
							                                <div class="card-header">
							                                    <h4 class="card-title">Others Details</h4>
							                                </div>
							                                <div class="card-content">
							                                    <div class="card-body">
							                                        <div class="card-text">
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
														if($_SESSION['userDataLenstaxCrm']['user_id']==$dedicated_manager || $_SESSION['userDataLenstaxCrm']['user_role']=="1")
														{
													?>
														
															<button type="button" class="btn btn-primary glow mb-1 mb-sm-0 mr-0 mr-sm-1" onclick="updateOrganization(<?php echo "'".$_GET['value']."'";?>);">Update Organization</button>
													<?php
														}
													?>
															<button type="button" class="btn btn-primary glow mb-1 mb-sm-0 mr-0 mr-sm-1" onClick="window.open('http://crm.lenstax.com/document-loader?order_id=<?php echo $_GET['value'];?>','Document Upload','width=600,height=400');">View Files</button>
														</div>
													</div>
												</div>
											</form>
										</div> 