										<div class="tab-pane <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="service"){echo "active";}}?>" id="service" aria-labelledby="details-tab" role="tabpanel">
											<form novalidate>
												<div class="row mt-1"> 
													<div class="col-12 col-sm-12">
														<h5 class="header-3d-alt"><i class="feather icon-users mr-25"></i>All Service</h5>
														<div class="table-responsive">
															<table class="table table-3d"> 
																<thead>
																	<tr> 
																		<th>Service</th>
																		<th>Period</th>
																		<th>Due Date</th>
																		<th>Audited</th>
																		<th>Progress</th>
																		<th>File Status</th>
																		<th>Filing Date</th>
																		<th>Last Modify</th>
																	<?php
																		if($_SESSION['userDataLenstaxCrm']['user_id']==$dedicated_manager || $_SESSION['userDataLenstaxCrm']['user_id']==$relationship_manager || $_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_id']==$rowServiceLog['assign_to']) 
																		{
																	?>
																		<th>Action</th>
																	<?php 
																		}
																	?>
																	</tr>
																</thead>
																<tbody>
																<?php
																	if($dedicated_manager==$_SESSION['userDataLenstaxCrm']['user_id'] || $relationship_manager==$_SESSION['userDataLenstaxCrm']['user_id'] || $_SESSION['userDataLenstaxCrm']['user_role']=="1")
																	{
																		$selectServiceLog = mysqli_query($conn,"select * from service_subscribe_log where organization_id='$org_id' and status='6'");
																	}
																	else
																	{
																		$selectServiceLog = mysqli_query($conn,"select * from service_subscribe_log where organization_id='$org_id' and status='6' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
																	}
																	while($rowServiceLog = mysqli_fetch_array($selectServiceLog))
																	{
																		$selectServiceName = mysqli_query($conn,"select * from service_master where id='".$rowServiceLog['service_id']."'");
																		$rowServiceName = mysqli_fetch_array($selectServiceName);
																		
																		if($_SESSION['userDataLenstaxCrm']['user_id']==$dedicated_manager || $_SESSION['userDataLenstaxCrm']['user_id']==$relationship_manager || $_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_id']==$rowServiceLog['assign_to']) 
																		{
																?>
																	<tr>
																		<td><?php echo $rowServiceName['service_name'];?></td>
																		<td><?php echo $rowServiceLog['for_period'];?></td>
																		<td><?php echo $rowServiceLog['service_due_date'];?></td>
																		<td>
																			<div class="chip chip-info">
																				<div class="chip-body">
																					<div class="chip-text">
																						<i class='feather icon-check-circle'> </i>
																			<?php
																				if($rowServiceLog['audit_type']==1)
																				{
																					echo "Audited";
																				}
																				else if($rowServiceLog['audit_type']==2)
																				{
																					echo "Not Audited";
																				} 
																				else
																				{
																					echo "NA";
																				} 
																			?>
																					</div>
																				</div>
																			</div>
																		</td> 
																		<td> 
																			<?php
																				$selectStatus = mysqli_query($conn, "SELECT * FROM service_status_master WHERE id='".$rowServiceLog['status']."'");
																				$rowStatus = mysqli_fetch_assoc($selectStatus);
																				
																				if($rowServiceLog['status']==1)
																				{
																					$class = "chip chip-warning";
																					$icon = "<i class='feather icon-alert-circle'> </i>";
																					$parcent = "0%";
																				}
																				else if($rowServiceLog['status']==2)
																				{
																					$class = "chip chip-info";
																					$icon = "<i class='feather icon-alert-circle'> </i>";
																					$parcent = "25%";
																				} 
																				else if($rowServiceLog['status']==3)
																				{
																					$class = "chip chip-info";
																					$icon = "<i class='feather icon-alert-circle'> </i>";
																					$parcent = "50%";
																				} 
																				else if($rowServiceLog['status']==4)
																				{
																					$class = "chip chip-danger";
																					$icon = "<i class='feather icon-alert-circle'> </i>";
																					$parcent = "50%";
																				}
																				else if($rowServiceLog['status']==5)
																				{
																					$class = "chip chip-info";
																					$icon = "<i class='feather icon-alert-circle'> </i>";
																					$parcent = "75%";
																				} 
																				else if($rowServiceLog['status']==6)
																				{
																					$class = "chip chip-success";
																					$icon = "<i class='feather icon-check-circle'> </i>";
																					$parcent = "100%";
																				}
																			?> 
																			<div class="progress progress-bar-success">
																				<div class="progress-bar" role="progressbar" aria-valuenow="40" aria-valuemin="40" aria-valuemax="100" style="width:<?php echo $parcent; ?>"></div>
																			</div>
																		</td>
																		<td>
																			<div class="<?php echo $class;?>">
																				<div class="chip-body">
																					<div class="chip-text">
																						<?php echo $icon.$rowStatus['status_name'];?>
																					</div>
																				</div>
																			</div>
																		</td>
																		<td><?php echo $rowServiceLog['filing_date'];?></td>
																		<td><?php echo $rowServiceLog['modify_on'];?></td>
																		<td class="product-action" style="font-size:20px">
																			<span class="action-edit">
																		<?php
																			if($rowServiceLog['status']==6)
																			{
																				if($_SESSION['userDataLenstaxCrm']['user_id']==$dedicated_manager || $_SESSION['userDataLenstaxCrm']['user_id']==$relationship_manager || $_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_id']==$rowServiceLog['assign_to']) 
																				{
																		?>
																				<a href="editService?value=<?php echo $function->dataEncryption($rowServiceLog['log_id']);?>" target="_blank"><i data-placement="top" data-original-title="Service Update" class="feather icon-edit"></i></a></span>
																		<?php
																					if($rowServiceLog['payment_status']==1)
																					{
																		?>
																				&nbsp;<?php if($_SESSION['userDataLenstaxCrm']['user_role']=="1") { ?><i data-placement="top" data-original-title="Service Delete" onclick="deleteServiceLog('<?php echo $function->dataEncryption($rowServiceLog['log_id']);?>');" class="feather icon-trash-2"></i><?php } ?>
																		<?php
																					}
																				}
																			}
																		?>
																			</span>
																		</td>
																	</tr>
																	<?php      
																			$counter++;
																		}
																		else
																		{
																	?>
																	<tr>
																		<td colspan="8"> No Data Found </td>
																	</tr>
																<?php
																		}
																	}
																?>
																</tbody>
															</table>
														</div>
													</div>
												</div>
											</form>
										</div>