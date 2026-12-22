										<div class="tab-pane <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="history"){echo "active";}}?>" id="history" aria-labelledby="history-tab" role="tabpanel">
											<div class="row">
												<form action="backendFilesFolders/addNewHistoryBackend" method="POST" id="submitFormHistory">
													<div class="col-12 col-sm-12">
														<div class="form-group">
															<div class="controls">
																<label>Add History</label>
																<textarea id="descriptionHistory" name="descriptionHistory" class="form-control" placeholder="Add History"></textarea>
																<input type="hidden" value="<?php echo $_GET['value'];?>" name="organisationId">
															</div>
														</div>
													</div> 
												<?php 
			                                    	if($dedicated_manager==$_SESSION['userDataLenstaxCrm']['user_id'] || $relationship_manager==$_SESSION['userDataLenstaxCrm']['user_id'] || $_SESSION['userDataLenstaxCrm']['user_role']==1)
			                                    	{
			                                    ?>
													<div class="col-12 d-flex flex-sm-row flex-column justify-content-end mt-1">
														<button type="submit" class="btn btn-primary glow mb-1 mb-sm-0 mr-0 mr-sm-1">Add History</button> 
													</div>
			                                    <?php 
			                                    	}
			                                    ?> 
													<script type="text/javascript">
														CKEDITOR.replace( 'descriptionHistory', {
															height: 300,
															filebrowserUploadUrl: "historyImageUpload.php",
														});
														
															CKEDITOR.add
															CKEDITOR.config.contentsCss = 'https://lenstax.com/css/ck.css' ; 
														function submitHistory()
														{
															descriptionHistory = document.getElementById('descriptionHistory').value; 
															
															if(descriptionHistory=="")
															{
																alert("History Submission can't left blank.");
																return;
															}
															else
															{
																document.getElementById('submitFormHistory').submit();
															}
														}
													</script>
												</form> 
												<div class="col-12 mt-1">
													<div class="table-responsive border rounded px-1 ">
														<h6 class="border-bottom py-1 mx-1 mb-0 font-medium-2"><i class="feather icon-lock mr-50 "></i>Permission</h6>
														<table class="table table-borderless">
															<thead>
																<tr>
																	<th>Date</th>
																	<th>History</th>
																	<th>Submit By</th>
																</tr>
															</thead>
															<tbody>
															<?php
																$organizationHistoryDetails = mysqli_query($conn,"select * from organization_history_details where organization_id='".$org_id."' order by id desc");
																while($rowHistoryDetails = mysqli_fetch_array($organizationHistoryDetails))
																{
																	$selectHistoryUser = mysqli_query($conn,"select * from user_table where user_id='".$rowHistoryDetails['submit_by']."'");
																	$rowHistoryUser = mysqli_fetch_array($selectHistoryUser);
															?>
																<tr>
																	<td><?php echo $rowHistoryDetails['submit_date'];?></td>
																	<td><?php echo $rowHistoryDetails['history_details'];?></td>
																	<td><?php echo $rowHistoryUser['first_name']." ".$rowHistoryUser['middle_name']." ".$rowHistoryUser['last_name'];?></td>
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