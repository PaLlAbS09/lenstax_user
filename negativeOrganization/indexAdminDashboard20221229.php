					<section id="dashboard-analytics"> 
						<div class="row"> 
							<div class="col-lg-6 col-md-12 col-sm-12">
								<div class="card bg-analytics text-white"> 
									<div class="card-content">
										<div class="card-body text-center">
											<img src="app-assets/images/elements/decore-left.png" class="img-left" alt="card-img-left">
											<img src="app-assets/images/elements/decore-right.png" class="img-right" alt="card-img-right">
											<div class="avatar avatar-xl bg-primary shadow mt-0">
												<div class="avatar-content">
													<i class="feather icon-award white font-large-1"></i>
												</div>
											</div>
											<div class="text-center">
												<h1 class="mb-2 text-white">Welcome <?php echo $_SESSION['userDataLenstaxCrm']['user_full_name']; ?>,</h1>
												<p class="m-auto w-75">You have done <strong>57.6%</strong> more sales today. Check your new badge in your profile.</p>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-3 col-md-6 col-12">
								<div class="card">
									<div class="card-header d-flex flex-column align-items-start pb-0">
										<div class="avatar bg-rgba-primary p-50 m-0">
											<div class="avatar-content">
												<i class="feather icon-users text-primary font-medium-5"></i>
											</div>
										</div>
										<h2 class="text-bold-700 mt-1 mb-25">
										<?php
											if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
											{
												$userCount = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM customer_master"));
											}
											else
											{
												$userCount = mysqli_num_rows(mysqli_query($conn,"select * from customer_master where customer_id in (SELECT customer_id FROM organization_master where dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."')"));
											}
											echo $userCount;
										?>
										</h2>
										<p class="mb-0">Active Users</p>
									</div>
									<div class="card-content">
										<div id="subscribe-gain-chart"></div>
									</div>
								</div>
							</div>
							<div class="col-lg-3 col-md-6 col-12">
								<div class="card">
									<div class="card-header d-flex flex-column align-items-start pb-0">
										<div class="avatar bg-rgba-warning p-50 m-0">
											<div class="avatar-content">
												<i class="feather icon-package text-warning font-medium-5"></i>
											</div>
										</div>
										<h2 class="text-bold-700 mt-1 mb-25">
										<?php
											$orgCount = 0;
											if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
											{
												$selectOrganization = mysqli_query($conn,"SELECT * FROM organization_master where status='1'");
											}
											else
											{
												$selectOrganization = mysqli_query($conn,"SELECT * FROM organization_master where dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."' and status='1'");
											}
											$orgCount = mysqli_num_rows($selectOrganization);
											echo $orgCount;
										?>
										</h2>
										<p class="mb-0">Active Organization</p>
									</div>
									<div class="card-content">
										<div id="orders-received-chart"></div>
									</div>
								</div>
							</div>
							<div class="col-lg-3 col-sm-6 col-12">
								<div class="card">
									<div class="card-header d-flex align-items-start pb-0">
										<div>
											<h2 class="text-bold-700 mb-0">
											<?php
												$orgCount1 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM organization_master where dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."'"));
												echo $orgCount1;
											?>
											</h2>
											<p>Organization's DM</p>
										</div>
										<div class="avatar bg-rgba-primary p-50 m-0">
											<div class="avatar-content">
												<i class="feather icon-cpu text-primary font-medium-5"></i>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-3 col-sm-6 col-12">
								<div class="card">
									<div class="card-header d-flex align-items-start pb-0">
										<div>
											<h2 class="text-bold-700 mb-0">
											<?php
												if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
												{
													$countTotalAsignedService = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log"));
												}
												else
												{
													$countTotalAsignedService = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where organization_id in (select organization_id from organization_master where dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."')"));
												}
												echo $countTotalAsignedService;
											?>
											</h2>
											<p>Total Service</p>
										</div>
										<div class="avatar bg-rgba-success p-50 m-0">
											<div class="avatar-content">
												<i class="feather icon-server text-success font-medium-5"></i>
											</div>
										</div>
									</div>
								</div>
							</div> 
							<div class="col-lg-3 col-sm-6 col-12">
								<div class="card">
									<div class="card-header d-flex align-items-start pb-0">
										<div>
											<h2 class="text-bold-700 mb-0">
											<?php
												if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
												{
													$countPendingAsignedService = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where status not in ('6')"));
												}
												else
												{
													$countPendingAsignedService = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where status not in ('6') and organization_id in (select organization_id from organization_master where dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."')"));
												}
												echo $countPendingAsignedService;
											?>	
											</h2>
											<p>Pending Services</p>
										</div>
										<div class="avatar bg-rgba-danger p-50 m-0">
											<div class="avatar-content">
												<i class="feather icon-activity text-danger font-medium-5"></i>
											</div>
										</div>
									</div>
								</div>
							</div> 
							<div class="col-lg-3 col-sm-6 col-12">
								<div class="card">
									<div class="card-header d-flex align-items-start pb-0">
										<div>
											<h2 class="text-bold-700 mb-0">
											<?php
												if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
												{
													$countDoneAsignedService = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where status='6'"));
												}
												else
												{
													$countDoneAsignedService = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where status='6' and organization_id in (select organization_id from organization_master where dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."')"));
												}
												echo $countDoneAsignedService;
											?>	
											</h2>
											<p>Done Services</p>
										</div>
										<div class="avatar bg-rgba-warning p-50 m-0">
											<div class="avatar-content">
												<i class="feather icon-check-circle text-success font-medium-5"></i> 
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
	                        <div class="col-12">
	                            <div class="card">
	                                <div class="card-header">
	                                    <h4 class="mb-0">Target List - <?php echo date("F, Y")?></h4>
	                                </div>
	                                <div class="card-content">
	                                    <div class="table-responsive mt-1">
	                                        <table class="table table-bordered mb-0">
	                                            <thead>
	                                                <tr>
	                                                    <th>#</th>
	                                                    <th>Employee Name</th>
	                                                    <th>Closing Balance<br>(This Financial Year)</th>
	                                                    <th>Target Amount By You</th>
	                                                    <th>Target Amount By Employee</th>
	                                                    <th>Received Amount</th>
	                                                </tr>
	                                            </thead>
	                                            <tbody> 
                                            	<?php 
                                            		$totalTargetByAdmin = 0.00; 
                                            		$totalTargetByUser = 0.00;
                                            		$totalAchivementAmountUser = 0.00;
                                            		$totalClosingHandAmount = 0.00;

                                            		if(date('m')>3)
													{
														$firstDate = date("Y")."-04-01";
													}
													else
													{
														$year = date('Y')-1;
														$firstDate = $year."-04-01";
													}
													$lastDate = date("Y-m-t");

                                            		$selectUser = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('1000001') order by user_id asc");
                                            		while($rowUser = mysqli_fetch_array($selectUser))
                                            		{
                                            			$closingHandAmount = 0.00;
                                            			$selectWallet = mysqli_query($conn,"select * from wallet_details WHERE user_id='".$rowUser['user_id']."' and transaction_type='Make Payment' and collection_date between '".$firstDate."' and '".$lastDate."' order by id asc");
														while($rowWallet = mysqli_fetch_assoc($selectWallet))
														{
															if($rowWallet['status']=="0")
															{
																$totalClosingHandAmount = $totalClosingHandAmount+$rowWallet['collection_amount'];
																$closingHandAmount = $closingHandAmount+$rowWallet['collection_amount'];
															}
														}

                                            			$selectMonthlyTarget = mysqli_query($conn,"select * from set_monthly_target where user_id='".$rowUser['user_id']."' and target_year='".date("Y")."' and target_month='".date("m")."'");
                                            			$rowMonthlyTarget = mysqli_fetch_array($selectMonthlyTarget);
                                            			$totalTargetByAdmin = $totalTargetByAdmin+$rowMonthlyTarget['target_amount_by_admin_org'];

                                            			$achivementAmountUser = "0.00";
														$selectInvoiceDetails = mysqli_query($conn,"select * from invoice_payment_details where received_by='".$rowUser['user_id']."' and payment_date like '".date("Y-m")."-%'");
														while ($rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails)) 
														{
															$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$rowInvoiceDetails['organization_id']."' and create_on<'".date("Y-m")."-06'");
															if(mysqli_num_rows($selectOrganization)>0)
															{
																$achivementAmountUser = $achivementAmountUser+$rowInvoiceDetails['total_professional_fees'];
															}
														}

														$selectInvoiceDetailsUpcoming = mysqli_query($conn,"select * from invoice_payment_details where received_by='".$rowUser['user_id']."' and payment_date like '".date("Y-m")."-%'");
														while ($rowInvoiceDetailsUpcoming = mysqli_fetch_array($selectInvoiceDetailsUpcoming)) 
														{
															$selectOrganizationUpcoming = mysqli_query($conn,"select * from organization_master where organization_id='".$rowInvoiceDetailsUpcoming['organization_id']."' and create_on>'".date("Y-m")."-05'");
															if(mysqli_num_rows($selectOrganizationUpcoming)>0)
															{
																$achivementAmountUser = $achivementAmountUser+$rowInvoiceDetailsUpcoming['total_professional_fees'];
															}
														}
														
														$selectAgentData = mysqli_query($conn,"select * from agent_data_table where user_id='".$rowUser['user_id']."' and invoice_date like '".date("Y-m")."-%'");
	                                    				if(mysqli_num_rows($selectAgentData)>0)
	                                    				{
															while($rowAgentData = mysqli_fetch_array($selectAgentData)) 
															{
	                                        					$achivementAmountUser = $achivementAmountUser+$rowAgentData['income_amount'];
															}
														}
                                            			$totalAchivementAmountUser = $totalAchivementAmountUser+$achivementAmountUser;
                                    			?>
                                    				<tr>
                                					<?php
                                						if($rowUser['image_file']=="")
														{
                                        			?>
	                                                    <td class="p-1">
	                                                        <ul class="list-unstyled users-list m-0  d-flex align-items-center">
	                                                            <li data-toggle="tooltip" data-popup="tooltip-custom" data-placement="bottom" data-original-title="<?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];?>" class="avatar pull-up">
	                                                                <img class="media-object rounded-circle" src="../../../app-assets/images/portrait/small/avatar-s-11.jpg" alt="Avatar" height="30" width="30">
	                                                            </li>
	                                                        </ul>
	                                                    </td> 
                                                    <?php
                                                    	}
                                                    	else
                                                    	{
                                                    ?>
	                                                    <td class="p-1">
	                                                        <ul class="list-unstyled users-list m-0  d-flex align-items-center">
	                                                            <li data-toggle="tooltip" data-popup="tooltip-custom" data-placement="bottom" data-original-title="<?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];?>" class="avatar pull-up">
	                                                                <img class="media-object rounded-circle" src="userImage/<?php echo $rowUser['image_file'];?>" alt="Avatar" height="30" width="30">
	                                                            </li>
	                                                        </ul>
	                                                    </td>
                                                    <?php
                                                		}
                                                	?>
	                                                    <td><a href="employeeLedgerDetailsPresentMonth?value=<?php echo $function->dataEncryption($rowUser['user_id']); ?>" target="_blank"><?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];?></a></td> 
	                                                    <td><a href="employeeLedgerDetailsPresentMonth?value=<?php echo $function->dataEncryption($rowUser['user_id']); ?>" target="_blank"><?php echo number_format($closingHandAmount,2,".","");?></a></td> 
                                                    	<td><a href="setTargetPresentMonth?id=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank" data-toggle="popover" data-content="From Organization - <?php echo $rowMonthlyTarget['target_amount_by_admin_org'];?>. From Upcoming Organization - <?php echo $rowMonthlyTarget['target_amount_by_admin_upcoming_org'];?>. From Agent - <?php echo $rowMonthlyTarget['target_amount_by_admin_agent'];?>" data-trigger="hover" data-original-title="Target Set By You"><?php echo number_format($rowMonthlyTarget['target_amount_by_admin_org']+$rowMonthlyTarget['target_amount_by_admin_upcoming_org']+$rowMonthlyTarget['target_amount_by_admin_agent'],2,".","");?></a></td>
	                                                    <td><a href="setTargetPresentMonthForOrganization?id=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank" data-toggle="popover" data-content="From Organization - <?php echo $rowMonthlyTarget['target_amount_by_user_org'];?>. From Upcoming Organization - <?php echo $rowMonthlyTarget['target_amount_by_user_upcoming_org'];?>. From Agent - <?php echo $rowMonthlyTarget['target_amount_by_user_agent'];?>" data-trigger="hover" data-original-title="Target Set By Employee"><?php echo number_format($rowMonthlyTarget['target_amount_by_user_org']+$rowMonthlyTarget['target_amount_by_user_upcoming_org']+$rowMonthlyTarget['target_amount_by_user_agent'],2,".","");?></a></td>
	                                                    <td><a href="reportCollectionForPreviousMonth?id=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank"><?php echo number_format($achivementAmountUser,2,".","");?></a></td>
	                                                </tr>
                                    			<?php
                                            		} 
                                            	?>
	                                            </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th></th>
	                                                    <th>Total </th>
	                                                    <th><?php echo number_format($totalClosingHandAmount,2,".","");?></th>
	                                                    <th><?php echo number_format($totalTargetByAdmin,2,".","");?></th>
	                                                    <th><?php echo number_format($totalTargetByUser,2,".","");?></th>
	                                                    <th><?php echo number_format($totalAchivementAmountUser,2,".","");?></th> 
                                                    </tr>
                                                </tfoot>
	                                        </table>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
                    </section> 