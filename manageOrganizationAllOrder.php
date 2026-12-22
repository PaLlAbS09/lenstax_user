										<div class="tab-pane <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="allOrder"){echo "active";}}?>" id="allOrder" aria-labelledby="allOrder-tab" role="tabpanel">
											<form novalidate>
												<div class="row mt-1">
													<div class="col-12 col-sm-12">
														<h5 class="mb-1 mt-2 mt-sm-0"><i class="feather icon-users mr-25"></i>Pending Order</h5>
														<div class="table-responsive">
															<table class="table data-list-view">
																<thead>
																	<tr>
																		<th>Product Name</th>
																		<th>Professional Fees</th>
																		<th>Govt Fees</th>
																		<th>Other Fees</th> 
																		<th>Status</th> 
																		<th>Assign To</th> 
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
																		$selectProductDetails = mysqli_query($conn,"SELECT * FROM order_product_details WHERE organization_id='".$org_id."' and status not in ('1')");
																	}
																	else
																	{
																		$selectProductDetails = mysqli_query($conn,"SELECT * FROM order_product_details WHERE organization_id='".$org_id."' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and status not in ('1')");
																	}
																	while($rowProductDetails = mysqli_fetch_assoc($selectProductDetails))
																	{
																		$rowID = $function->dataEncryption($rowProductDetails['id']);
																?>
																	<tr> 
																		<input type="hidden" value="<?php echo $rowID;?>" id="counter<?php echo $counter;?>">
																		<td>
																		<?php
																			$selectProductName = mysqli_query($conn, "SELECT * FROM product_master WHERE product_id='".$rowProductDetails['product_id']."'");
																			$rowProductName = mysqli_fetch_array($selectProductName);
																			echo $rowProductName['product_name'];
																		?>
																		</td>
																		<td><?php echo $rowProductDetails['professional_fees'];?></td>
																		<td><?php echo $rowProductDetails['government_fees'];?></td>
																		<td><?php echo $rowProductDetails['others_fees'];?></td>
																		<td>
																			<?php
																				$selectStatus = mysqli_query($conn, "SELECT * FROM service_status_master WHERE id='".$rowProductDetails['status']."'");
																				$rowStatus = mysqli_fetch_assoc($selectStatus);
																				
																				if($rowProductDetails['status']==1)
																				{
																					$class = "chip chip-warning";
																					$icon = "<i class='feather icon-alert-circle'> </i>";
																					$parcent = "0%";
																				}
																				else if($rowProductDetails['status']==2)
																				{
																					$class = "chip chip-info";
																					$icon = "<i class='feather icon-alert-circle'> </i>";
																					$parcent = "25%";
																				} 
																				else if($rowProductDetails['status']==3)
																				{
																					$class = "chip chip-info";
																					$icon = "<i class='feather icon-alert-circle'> </i>";
																					$parcent = "50%";
																				} 
																				else if($rowProductDetails['status']==4)
																				{
																					$class = "chip chip-danger";
																					$icon = "<i class='feather icon-alert-circle'> </i>";
																					$parcent = "50%";
																				}
																				else if($rowProductDetails['status']==5)
																				{
																					$class = "chip chip-info";
																					$icon = "<i class='feather icon-alert-circle'> </i>";
																					$parcent = "75%";
																				} 
																				else if($rowProductDetails['status']==6)
																				{
																					$class = "chip chip-success";
																					$icon = "<i class='feather icon-check-circle'> </i>";
																					$parcent = "100%";
																				}
																			?> 
																			<div class="<?php echo $class;?>">
																				<div class="chip-body">
																					<div class="chip-text">
																						<?php echo $icon.$rowStatus['status_name'];?>
																					</div>
																				</div>
																			</div>
																		</td>
																		<td> 
																		<?php
																			$selectAssignToOrder = mysqli_query($conn, "SELECT * FROM user_table WHERE user_id='".$rowProductDetails['assign_to']."'");
																			$rowAssignToOrder = mysqli_fetch_array($selectAssignToOrder);
																			echo $rowAssignToOrder['first_name']." ".$rowAssignToOrder['middle_name']." ".$rowAssignToOrder['last_name'];
																		?>
																		</td>
																	<?php
																		if($_SESSION['userDataLenstaxCrm']['user_id']==$dedicated_manager || $_SESSION['userDataLenstaxCrm']['user_id']==$relationship_manager || $_SESSION['userDataLenstaxCrm']['user_role']=="1")
																		{
																	?>	
																		<td>
																			<a class="btn btn-success btn-sm" href="editOrder?value=<?php echo $rowID;?>" target="_blank">Edit</a>
																		</td>
																	<?php
																		}
																	?>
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