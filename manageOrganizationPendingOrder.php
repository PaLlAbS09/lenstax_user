										<div class="tab-pane <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="order"){echo "active";}}?>" id="order" aria-labelledby="order-tab" role="tabpanel">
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
																		$selectProductDetails = mysqli_query($conn,"SELECT * FROM order_product_details WHERE organization_id='$org_id' and status='1'");
																	}
																	else
																	{
																		$selectProductDetails = mysqli_query($conn,"SELECT * FROM order_product_details WHERE organization_id='$org_id' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and status='1'");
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
																			$selectUserName = mysqli_query($conn, "SELECT * FROM user_table WHERE user_id='".$rowProductDetails['assign_to']."'");
																			$rowUserName = mysqli_fetch_array($selectUserName);
																			echo $rowUserName['first_name']." ".$rowUserName['middle_name']." ".$rowUserName['last_name'];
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