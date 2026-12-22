										<div class="tab-pane <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="mobileNoChangeHistory"){echo "active";}}?>" id="mobileNoChangeHistory" aria-labelledby="mobileNoChangeHistory-tab" role="tabpanel">
											<div class="row">
												<div class="col-12 mt-1">
													<div class="table-responsive border rounded px-1 ">
														<h6 class="border-bottom py-1 mx-1 mb-0 font-medium-2"><i class="feather icon-lock mr-50 "></i>DM Change History</h6>
														<table class="table table-borderless">
															<thead>
																<tr>
																	<th>Date</th>
																	<th>Update By</th>
																	<th>Old Mobile No</th>
																	<th>New Mobile No</th>
																	<th>Old Alternate Mobile No</th>
																	<th>New Alternate Mobile No</th>
																</tr>
															</thead>
															<tbody> 
															<?php
																$customerDetailsChangeHistory = mysqli_query($conn,"select * from customer_details_update_history where customer_id='".$org_cust."' order by id desc"); 
																while($rowCustomerDetailsChangeHistory = mysqli_fetch_array($customerDetailsChangeHistory))
																{
																	$user = mysqli_query($conn,"select * from user_table where user_id='".$rowCustomerDetailsChangeHistory['modify_by']."'");
																	$rowUser = mysqli_fetch_array($user);
															?>
																<tr>
																	<td><?php echo $rowCustomerDetailsChangeHistory['modify_date_time'];?></td>
																	<td><?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];?></td>
																	<td><?php echo $rowCustomerDetailsChangeHistory['old_mobile_no'];?></td>
																	<td><?php echo $rowCustomerDetailsChangeHistory['new_mobile_no'];?></td>
																	<td><?php echo $rowCustomerDetailsChangeHistory['old_alternate_mobile_no'];?></td>
																	<td><?php echo $rowCustomerDetailsChangeHistory['new_alternate_mobile_no'];?></td>
																</tr>
															<?php
																}
															?>
															</tbody>
														</table>
													</div>
												</div>
											</div>
										</div>