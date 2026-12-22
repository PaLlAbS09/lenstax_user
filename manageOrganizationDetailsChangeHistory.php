										<div class="tab-pane <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="orgDetailsChangeHistory"){echo "active";}}?>" id="orgDetailsChangeHistory" aria-labelledby="orgDetailsChangeHistory-tab" role="tabpanel">
											<div class="row">
												<div class="col-12 mt-1">
													<div class="table-responsive border rounded px-1 ">
														<h6 class="border-bottom py-1 mx-1 mb-0 font-medium-2"><i class="feather icon-lock mr-50 "></i>Organization Details Change History</h6> 
														<table class="table table-borderless">
															<thead>
																<tr>
																	<th>Date</th>
																	<th>Update By</th>
																	<th>Old Org GST</th>
																	<th>New Org GST</th>
																	<th>Old Org PAN</th>
																	<th>New Org PAN</th>
																	<th>Old Org About</th>
																	<th>New Org About</th>
																</tr>
															</thead>
															<tbody> 
															<?php
																$organizationDetailsChangeHistory = mysqli_query($conn,"select * from organization_details_change_history where organization_id='".$org_id."' order by id desc");
																while($rowOrganizationDetailsChangeHistory = mysqli_fetch_array($organizationDetailsChangeHistory))
																{
																	$user = mysqli_query($conn,"select * from user_table where user_id='".$rowOrganizationDetailsChangeHistory['modify_by']."'");
																	$rowUser = mysqli_fetch_array($user);
															?>
																<tr>
																	<td><?php echo $rowOrganizationDetailsChangeHistory['modify_date_time'];?></td>
																	<td><?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];?></td>
																	<td><?php echo $rowOrganizationDetailsChangeHistory['old_organization_gst'];?></td>
																	<td><?php echo $rowOrganizationDetailsChangeHistory['new_organization_gst'];?></td>
																	<td><?php echo $rowOrganizationDetailsChangeHistory['old_organization_pan'];?></td>
																	<td><?php echo $rowOrganizationDetailsChangeHistory['new_organization_pan'];?></td>
																	<td><?php echo $rowOrganizationDetailsChangeHistory['old_organization_remarks'];?></td>
																	<td><?php echo $rowOrganizationDetailsChangeHistory['new_organization_remarks'];?></td>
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