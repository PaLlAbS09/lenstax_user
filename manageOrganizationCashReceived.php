										<div class="tab-pane <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="cashReceived"){echo "active";}}?>" id="cashReceived" aria-labelledby="cashReceived-tab" role="tabpanel">
											<div class="row"> 
												<div class="col-12 mt-1">
													<div class="table-responsive border rounded px-1 "> 
														<h6 class="border-bottom py-1 mx-1 mb-0 font-medium-2"><i class="feather icon-lock mr-50 "></i>Instruction Details</h6>
														<table class="table table-striped table-bordered complex-headers">
															<thead>
			                                                    <tr class="table-primary">
			                                                        <th rowspan="2">Invoice Number</th> 
			                                                        <th colspan="4">Fees Details</th>
			                                                        <th rowspan="2">Action</th>
			                                                    </tr>
			                                                    <tr class="table-primary">
			                                                        <th>Professional</th>
			                                                        <th>Government</th>
			                                                        <th>Others</th>
			                                                        <th>Total</th>
			                                                    </tr>
			                                                </thead> 
			                                                <tbody>
		                                                	<?php
		                                                		$counter = 1;
		                                                		if($_SESSION['userDataLenstaxCrm']['user_role']==1)
		                                                		{
		                                                			$selectJoinQueryInvoice = mysqli_query($conn,"select invoice_payment_details.invoice_id, invoice_payment_details.total_professional_fees, invoice_payment_details.total_government_fees, invoice_payment_details.total_other_fees, invoice_payment_details.total_fees, invoice_payment_details.paid_through, invoice_payment_details.remerks, organization_master.organization_name, customer_master.first_name, customer_master.middle_name, customer_master.last_name from invoice_payment_details left join organization_master on organization_master.organization_id=invoice_payment_details.organization_id left join customer_master on customer_master.customer_id=invoice_payment_details.customer_id where invoice_payment_details.status='0' and invoice_payment_details.organization_id='".$org_id."'");
		                                                		}
		                                                		else
		                                                		{
		                                                			$selectJoinQueryInvoice = mysqli_query($conn,"select invoice_payment_details.invoice_id, invoice_payment_details.total_professional_fees, invoice_payment_details.total_government_fees, invoice_payment_details.total_other_fees, invoice_payment_details.total_fees, invoice_payment_details.paid_through, invoice_payment_details.remerks, organization_master.organization_name, customer_master.first_name, customer_master.middle_name, customer_master.last_name from invoice_payment_details left join organization_master on organization_master.organization_id=invoice_payment_details.organization_id left join customer_master on customer_master.customer_id=invoice_payment_details.customer_id where received_by='".$_SESSION['userDataLenstaxCrm']['user_id']."' and invoice_payment_details.status='0' and invoice_payment_details.organization_id='".$org_id."'");
		                                                		}
		                                                		while($row = mysqli_fetch_array($selectJoinQueryInvoice))
		                                                		{
		                                        			?>
		                                        				<tr>
																	<td><?php echo $row['invoice_id']; ?><input type="hidden" id="value<?php echo $counter;?>" value="<?php echo $function->dataEncryption($row['invoice_id']); ?>"></td>
																	<td><?php echo $row['total_professional_fees']; ?></td>
																	<td><?php echo $row['total_government_fees']; ?></td>
																	<td><?php echo $row['total_other_fees']; ?></td>
																	<td><?php echo $row['total_fees']; ?></td>
																	<td class="product-action">
																		<input type="button" class="btn btn-primary" value="Make Payment" onclick="makePaymentModal(<?php echo $counter;?>);">
																	</td>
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
										</div>
										<div class="modal fade text-left" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
				                            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
				                                <div class="modal-content">
				                                	<form id="makePaymentForm" action="backendFilesFolders/cashReceivedBackend" method="POST" enctype="multipart/form-data">
					                                    <div class="modal-header">
					                                        <h4 class="modal-title" id="myModalLabel17">Receive Details</h4>
					                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
					                                            <span aria-hidden="true">&times;</span>
					                                        </button>
					                                    </div>
					                                    <div class="modal-body">
															<div class="row">
																<input type="hidden" value="" id="counterVal" name="counterVal">
																<div class="col-6">
																	<div class="form-group row">
																		<div class="col-md-4">
																			<span>Pay Through</span>
																		</div>
																		<div class="col-md-8">
																			<select id="payThrough" name="payThrough" class="form-control">
																				<option value="Cash">Cash</option>
																				<option value="Cheque">Cheque</option>
																				<option value="Online">Online</option>
																			</select>
																		</div>
																	</div>
																</div>
																<div class="col-6">
																	<div class="form-group row">
																		<div class="col-md-4">
																			<span>Received In</span>
																		</div>
																		<div class="col-md-8">
																			<select id="receivedThrough" name="receivedThrough" class="form-control">
																			<?php
																				$selectReceivedThrough = mysqli_query($conn,"select * from received_in_out where status='1'");
																				while($rowReceivedThrough = mysqli_fetch_array($selectReceivedThrough))
																				{
																			?>
																				<option value="<?php echo $rowReceivedThrough['id'];?>"><?php echo $rowReceivedThrough['account_name'];?></option>
																			<?php
																				}
																			?>
																			</select>
																		</div>
																	</div>
																</div> 
																<div class="col-6">
																	<div class="form-group row">
																		<div class="col-md-4">
																			<span>Forfeit Amount</span>
																		</div>
																		<div class="col-md-8">
																			<div class="position-relative has-icon-left">
																				<input type="number" id="amountForfeit" name="amountForfeit" value="0.00" placeholder="Enter Forfeit Amount" class="form-control" required>
																				<div class="form-control-position">
																					<i class="feather icon-user"></i>
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
																<div class="col-6">
																	<div class="form-group row">
																		<div class="col-md-4">
																			<span>Perticuler</span>
																		</div>
																		<div class="col-md-8">
																			<div class="position-relative has-icon-left">
																				<textarea id="amountForfeitPerticuler" name="amountForfeitPerticuler" placeholder="Perticuler" class="form-control" required></textarea>
																				<div class="form-control-position">
																					<i class="feather icon-book"></i>
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
																<div class="col-6" id="uploadBill">
																	<div class="form-group row">
																		<div class="col-md-4">
																			<span>Upload Bill</span>
																		</div>
																		<div class="col-md-8">
																			<div class="position-relative has-icon-left">
																				<input type='file' onchange="readURL(this);" id="billFileExpense" class="form-control" name="billFileExpense">
																				<div class="form-control-position">
																					<i class="feather icon-at-help-circle"></i>
																				</div>
																				<script>
																					function readURL(input)
																					{
																						if (input.files && input.files[0])
																						{
																							var reader = new FileReader();
																							reader.onload = function (e)
																							{
																								$('#blah')
																									.attr('src', e.target.result)
																									.width(150)
																									.height(200);
																							};
																							reader.readAsDataURL(input.files[0]);
																						}
																					}
																				</script>
																			</div>
																		</div>
																	</div>
																</div>
																<div class="col-6">
																	<div class="form-group row">
																		<div class="col-md-4">
																			<span>Image</span>
																		</div>
																		<div class="col-md-8">
																			<div class="position-relative has-icon-left">
																				<img id="blah" src="app-assets/images/portrait/small/default.jpg" style="height:200px;width:200px;" alt="your image" />
																			</div>
																		</div>
																	</div>
																</div>
																<div class="col-12">
																	<div class="form-group row">
																		<div class="col-md-2">
																			<span>Remarks</span>
																		</div>
																		<div class="col-md-10">
																			<textarea class="form-control" id="remarks" name="remarks" placeholder="Remarks"></textarea>
																		</div>
																	</div>
																</div>
															</div>
					                                    </div>
					                                    <div class="modal-footer">
					                                        <button type="button" class="btn bg-gradient-primary mr-1 mb-1 waves-effect waves-light" id="renewServiceButton" onclick="makePayment();">Make Payment</button>
															<button style="display:none;" id="loadingRenewServiceButton" class="btn btn-danger mb-1" type="button" disabled>
																<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
																Loading...
															</button>
					                                    </div>
					                                </form>
				                                </div>
				                            </div>
				                        </div>