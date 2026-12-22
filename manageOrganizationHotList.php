										<div class="tab-pane <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="hotList"){echo "active";}}?>" id="hotList" aria-labelledby="hotList-tab" role="tabpanel">
											<div class="row">
												<div class="col-12 mt-1">
													<div class="table-responsive border rounded px-1 "> 
														<h6 class="border-bottom py-1 mx-1 mb-0 font-medium-2"><i class="feather icon-lock mr-50 "></i>Instruction Details</h6>
														<table class="table table-borderless">
															<thead>
				                                                <tr>
				                                                    <th>#</th>
				                                                    <th>Employee Name</th>
				                                                    <th>Perticuler</th>
				                                                    <th>Dead Line</th>
				                                                    <th>Assign By</th>
				                                                    <th>Status</th>
				                                                    <th></th>
				                                                </tr>
				                                            </thead>
				                                            <tbody>
				                                            <?php 
				                                            	$counterHotLinks = 1;
				                                            	$selectHotLinks = mysqli_query($conn,"select * from organization_hot_link_details where organization_id='".$org_id."' and status not in ('2') order by id desc");
				                                            	while($rowHotLinks = mysqli_fetch_array($selectHotLinks))
				                                            	{
				                                            		$selectUserAssignTo = mysqli_query($conn,"select * from user_table where user_id='".$rowHotLinks['assign_to']."'");
																	$rowUserAssignTo = mysqli_fetch_array($selectUserAssignTo);
				                                            		$selectUserAssignBy = mysqli_query($conn,"select * from user_table where user_id='".$rowHotLinks['assign_by']."'");
																	$rowUserAssignBy = mysqli_fetch_array($selectUserAssignBy);
				                                            		$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$rowHotLinks['organization_id']."'");
																	$rowOrganization = mysqli_fetch_array($selectOrganization);

																	if(date("Y-m-d")<$rowHotLinks['dead_line_date'])
																	{
																		echo '<tr class="table-success">';
																	}
																	else
																	{
																		echo '<tr class="table-danger">';
																	}
			                                				?>
			                                        				<td><?php echo $counterHotLinks;?></td>
			                                        				<td><?php echo $rowUserAssignTo['first_name']." ".$rowUserAssignTo['middle_name']." ".$rowUserAssignTo['last_name'];?></td>
			                                        				<td><?php echo $rowHotLinks['instruction_details'];?></td>
			                                        				<td><?php echo $rowHotLinks['dead_line_date'];?></td>
			                                        				<td><?php echo $rowUserAssignBy['first_name']." ".$rowUserAssignBy['middle_name']." ".$rowUserAssignBy['last_name'];?></td>
			                                        				<td>
		                                        					<?php 
		                                        						if($rowHotLinks['status']=="1")
		                                        						{
		                                        							echo "Pending";
		                                        						}
		                                        						else if($rowHotLinks['status']=="0")
		                                        						{
		                                        							echo "Closed";
		                                        						}
		                                        						else if($rowHotLinks['status']=="2") 
		                                        						{
		                                        							echo "Deleted";
		                                        						}
		                                        					?>
			                                        				</td>
			                                        				<td>
		                                        					<?php 
		                                        						if($rowHotLinks['status']=="1")
		                                        						{
		                                							?> 
		                                								<input type="button" class="btn btn-danger" data-toggle="modal" data-target="#openModalHotListEntry<?php echo $counterHotLinks;?>" value="Close">
				                                        				<div class="modal fade text-left" id="openModalHotListEntry<?php echo $counterHotLinks;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
																			<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
																				<div class="modal-content">
																					<div class="modal-header">
																						<h4 class="modal-title" id="myModalLabel17">Close instruction</h4>
																						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																							<span aria-hidden="true">&times;</span>
																						</button>
																					</div>
																					<div class="modal-body">
																						<div class="row">
										                                                    <div class="col-12">
										                                                        <div class="form-group">
										                                                            <label for="password-icon">Close Remarks</label>
										                                                            <div class="position-relative has-icon-left">
										                                                            	<input type="hidden" id="hotLinkId<?php echo $counterHotLinks;?>" value="<?php echo $rowHotLinks['id'];?>">
										                                                                <textarea id="closeRemarksDetails<?php echo $counterHotLinks;?>" class="form-control" name="contact-icon" placeholder="Close Remarks"></textarea>
										                                                                <div class="form-control-position">
										                                                                    <i class="feather icon-edit"></i>
										                                                                </div>
										                                                            </div>
										                                                        </div>
										                                                    </div>
																						</div>
																					</div>
																					<div class="modal-footer">
																						<button type="button" onclick="closeHotLinkDetails(<?php echo $counterHotLinks;?>);" id="submitHotLinkDetailsButton<?php echo $counterHotLinks;?>" class="btn btn-primary mr-1 mb-1">Submit</button>
																						<button style="display:none;" id="loadingSubmitHotLinkDetailsButton<?php echo $counterHotLinks;?>" class="btn btn-danger mb-1" type="button" disabled>
																							<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																							Loading...
																						</button>
																					</div>
																				</div>
																			</div>
																		</div>
		                                							<?php
		                                        						}
		                                        					?>
																	</td>
			                                        			</tr>
			                                        		<?php
			                                        				$counterHotLinks++;
				                                            	}
			                                                ?>
				                                            </tbody>
														</table>
													</div>
												</div>
											</div>
										</div>