										<div class="tab-pane <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="rmChangeHistory"){echo "active";}}?>" id="rmChangeHistory" aria-labelledby="rmChangeHistory-tab" role="tabpanel">
											<div class="row">
												<div class="col-12 mt-1">
													<div class="table-responsive border rounded px-1 ">
														<h6 class="border-bottom py-1 mx-1 mb-0 font-medium-2"><i class="feather icon-lock mr-50 "></i>DM Change History</h6>
														<table class="table table-borderless">
															<thead>
																<tr>
																	<th>Date</th>
																	<th>Old Manager</th>
																	<th>New Manager</th>
																</tr>
															</thead>
															<tbody> 
															<?php
																$organizationDMChangeHistoryDetails = mysqli_query($conn,"select * from organization_relationship_manager_change_history where organization_id='".$org_id."' order by id desc");
																while($rowDMChangeHistoryDetails = mysqli_fetch_array($organizationDMChangeHistoryDetails))
																{
																	$selectOldDM = mysqli_query($conn,"select * from user_table where user_id='".$rowDMChangeHistoryDetails['old_relationship_manager']."'");
																	$rowOldDM = mysqli_fetch_array($selectOldDM);
																	$selectNewDM = mysqli_query($conn,"select * from user_table where user_id='".$rowDMChangeHistoryDetails['new_relationship_manager']."'");
																	$rowNewDM = mysqli_fetch_array($selectNewDM);
															?>
																<tr>
																	<td><?php echo $rowDMChangeHistoryDetails['modify_date_time'];?></td>
																	<td><?php echo $rowOldDM['first_name']." ".$rowOldDM['middle_name']." ".$rowOldDM['last_name'];?></td>
																	<td><?php echo $rowNewDM['first_name']." ".$rowNewDM['middle_name']." ".$rowNewDM['last_name'];?></td>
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