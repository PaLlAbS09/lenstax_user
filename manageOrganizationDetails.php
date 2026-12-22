										<div class="tab-pane <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="details"){echo "active";}}?>" id="details" aria-labelledby="details-tab" role="tabpanel">
											<form novalidate>
												<div class="row mt-1">
													<div class="col-12 col-sm-12">
														<h5 class="mb-1 mt-2 mt-sm-0"><i class="feather icon-users mr-25"></i>Service Asigned</h5>
														<div class="table-responsive">
															<table class="table data-list-view">
																<thead>
																	<tr>
																		<th>Service</th>
																		<th>Service Charge</th>
																		<th>Service Cost/Service Cycle</th>
																		<th>Service Cycle</th>
																		<th>Remarks</th>
																		<!--<th>Created On</th>
																		<th>Created By</th>-->
																	<?php
																		if($_SESSION['userDataLenstaxCrm']['user_id']==$dedicated_manager || $_SESSION['userDataLenstaxCrm']['user_id']==$relationship_manager || $_SESSION['userDataLenstaxCrm']['user_role']=="1") 
																		{
																	?>
																		<th>ACTION</th>
																	<?php
																		}
																	?>
																	</tr>
																</thead>
																<tbody> 
																<?php 
																	$counter = 1;
																	if($dedicated_manager==$_SESSION['userDataLenstaxCrm']['user_id'] || $relationship_manager==$_SESSION['userDataLenstaxCrm']['user_id'] || $_SESSION['userDataLenstaxCrm']['user_role']=="1")
																	{
																		$selectServiceSubscribe = mysqli_query($conn,"SELECT * FROM service_subscribe WHERE organization_id='$org_id' and service_subscribe_id in (select service_subscribe_id from service_subscribe_log where status not in ('6'))");
																	}
																	else
																	{
																		$selectServiceSubscribe = mysqli_query($conn,"SELECT * FROM service_subscribe WHERE organization_id='$org_id' and service_subscribe_id in (select service_subscribe_id from service_subscribe_log where assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and status not in ('6'))");
																	}
																	while($rowServiceSubscribe = mysqli_fetch_assoc($selectServiceSubscribe))
																	{
																		$rowID = $function->dataEncryption($rowServiceSubscribe['service_subscribe_id']);
																?> 
																	<tr> 
																		<input type="hidden" value="<?php echo $rowID;?>" id="counterServiceSubscribeId<?php echo $counter;?>">
																		<td>
																		<?php
																			$selectServiceName = mysqli_query($conn, "SELECT * FROM service_master WHERE id='".$rowServiceSubscribe['service_id']."'");
																			$rowServiceName = mysqli_fetch_array($selectServiceName); 
																			echo $rowServiceName['service_name'];
																		?>
																		</td>
																		<td><?php echo $rowServiceSubscribe['service_charge'];?></td>
																		<td><?php echo $rowServiceSubscribe['service_cost'];?></td>
																		<td><?php echo $rowServiceSubscribe['service_charge_cycle'];?></td>
																		<td><?php echo $rowServiceSubscribe['remarks'];?></td>
																		<td><?php echo $rowServiceSubscribe['created_on'];?></td> 
																		<!--<td>
																		<?php
																			/*$selectCreatedBy = mysqli_query($conn, "SELECT * FROM user_table WHERE user_id='".$rowServiceSubscribe['created_by']."'"); 
																			$rowCreatedBy = mysqli_fetch_array($selectCreatedBy);
																			echo $rowCreatedBy['first_name']." ".$rowCreatedBy['middle_name']." ".$rowCreatedBy['last_name'];*/
																		?>
																		</td>-->
																	<?php
																		if($_SESSION['userDataLenstaxCrm']['user_id']==$dedicated_manager || $_SESSION['userDataLenstaxCrm']['user_id']==$relationship_manager || $_SESSION['userDataLenstaxCrm']['user_role']=="1")
																		{
																	?>	
																		<td> 
																			<input type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#modaleditService<?php echo $counter;?>" value="Edit">
																		</td>
																	<?php
																		}
																		if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
																		{
																	?>
																		<td>
																		<?php 
																			if($rowServiceSubscribe['status']==1)
																			{
																		?>
																			<input type="button" class="btn btn-warning btn-sm" onclick="withdrawService(<?php echo $counter;?>);" value="Withdraw">
																		<?php 
																			}
																			else
																			{
																		?>
																			<input type="button" class="btn btn-primary btn-sm" onclick="reassignService(<?php echo $counter;?>);" value="Reassign">
																		<?php 
																			}
																		?>
																			<input type="button" class="btn btn-danger btn-sm" onclick="deleteAssignee(<?php echo $counter;?>);" value="Delete">
																	<?php
																		}
																	?>
																		</td>
																		<div class="modal fade" id="modaleditService<?php echo $counter;?>" role="dialog" aria-hidden="false"> 
																			<div class="modal-dialog modal-lg" role="document">
																				<div class="modal-content">
																					<div class="modal-header">
																						<h5 id="service_title" class="modal-title">Update Service Details</h5>
																						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																							<span aria-hidden="true">&times;</span>
																						</button>
																					</div>
																					<form action="" method="POST" enctype="multipart/form-data">
																						<input type="hidden" value="<?php echo $_GET['activeTab'];?>" name="activeTab">
																						<div class="modal-body">
																							<div class="row">
																								<div class="col-md-6 mb-1">
																									<label>Service Charge</label>
																									<input type="number" class="form-control" value="<?php echo $rowServiceSubscribe['service_charge'];?>" id="serviceCharge<?php echo $counter;?>" placeholder="Service Charge">
																								</div>
																								<div class="col-6">
																									<label>Service Cycle</label>
																									<select id="serviceCycle<?php echo $counter;?>" class="form-control">
																										<option value="Monthly" <?php if($rowServiceSubscribe['service_charge_cycle']=="Monthly"){echo "selected";}?>>Monthly</option>
																										<option value="Quaterly" <?php if($rowServiceSubscribe['service_charge_cycle']=="Quaterly"){echo "selected";}?>>Quaterly</option>
																										<option value="Yearly" <?php if($rowServiceSubscribe['service_charge_cycle']=="Yearly"){echo "selected";}?>>Yearly</option>
																									</select>
																								</div>
																								<div class="col-md-12 mb-1">
																									<label>Remarks</label>
																									<textarea id="serviceRemarks<?php echo $counter;?>" class="form-control"><?php echo $rowServiceSubscribe['remarks'];?></textarea>
																								</div>
																							</div>
																						</div>
																						<div class="modal-footer">
																							<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
																							<button type="button" class="btn btn-primary" onclick="updateServiceDetails(<?php echo $counter;?>);"><i class="feather icon-check"> </i>Update Service</button>
																						</div>
																					</form>
																				</div>
																			</div>
																		</div>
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
											</form>
										</div> 