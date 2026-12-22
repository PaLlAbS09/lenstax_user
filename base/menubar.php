<style>
	/* Light Theme & Search Bar Styles */
	.menu-search-container {
		padding: 15px 20px;
		background: #ffffff;
		position: sticky;
		top: 0;
		z-index: 9;
	}

	.menu-search-input {
		width: 100%;
		padding: 10px 15px;
		border: 1px solid #f0f0f0;
		background-color: #f8f9fa;
		border-radius: 30px;
		font-size: 0.9rem;
			color: #444;
			transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
	}

	.menu-search-input:focus {
		outline: none;
		background-color: #ffffff;
			border-color: #7367f0;
		box-shadow: 0 4px 12px rgba(115, 103, 240, 0.15);
	}

	.menu-link {
		display: flex !important;
		justify-content: space-between;
		align-items: center;
		width: 100%;
	}

	.navigation-main li a {
			margin: 4px 15px !important;
			border-radius: 12px !important;
			transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1) !important;
			padding: 12px 15px !important;
		display: flex;
			opacity: 0.85;
	}

		/* Smooth fade for icons and text */
		.navigation-main li a i, 
	.navigation-main li a span {
			transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1) !important;
	}

	.menu-text {
		flex: 1;
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
		padding-right: 10px;
	}

	.count-badge {
		flex-shrink: 0;
		box-shadow: 0 2px 5px rgba(234, 84, 85, 0.3);
		font-weight: 600;
		font-size: 0.75rem;
	}

	body.vertical-layout.vertical-menu-modern.menu-expanded .main-menu .navigation li.has-sub>a:not(.mm-next):after {
		right: 20px !important;
	}

	.menu-tooltib {
		flex: 1;
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
		padding-right: 10px;
		position: static;
		cursor: pointer;
	}

	/* Tooltip (hidden state) */
	.menu-tooltib::after {
		content: attr(data-fulltext);
		position: absolute;
		left: 20%;
		top: 60%;
		margin-top: 6px;
		background: #283046;
		color: #fff;
		padding: 6px 10px;
		border-radius: 6px;
		font-size: 12px;
		max-width: 250px;
		white-space: nowrap;
		box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
		z-index: 9999;
		opacity: 0;
		transform: translateY(-4px);
			transition: opacity 0.4s ease, transform 0.4s ease;
		pointer-events: none;
	}

	.menu-tooltib:hover::after {
		opacity: 1;
			transform: translateY(4px);
		}

		/* Universal Hover Effect (Menu & Submenu) */
		.navigation-main li:not(.active) > a:hover {
			background: rgba(115, 103, 240, 0.08) !important;
			transform: translateX(1.5px) scale(1.02);
			opacity: 1;
			box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
		}

		/* Icon rotation and color shift on hover */
		.navigation-main li:not(.active) > a:hover i {
			transform: rotate(15deg) scale(1.1);
		color: #7367f0 !important;
		}

		.navigation-main li:not(.active) > a:hover span {
			color: #7367f0 !important;
			letter-spacing: 0.3px;
		}

		/* Active State Enhancements */
		.navigation-main li.active > a {
			box-shadow: 0 4px 15px rgba(115, 103, 240, 0.4) !important;
		}

	.main-menu.menu-light .navigation>li ul .active>a {
			background: linear-gradient(118deg, #7367f0, rgba(115, 103, 240, 0.7)) !important;
	}
	.main-menu.menu-light .navigation > li ul .active{
		background: none !important;;
		box-shadow: none !important;
	}
</style>
<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
	<div class="navbar-header">
		<ul class="nav navbar-nav flex-row">
			<li class="nav-item mr-auto"><a class="navbar-brand" href="https://system.lenstax.com/">
					<h2 class="brand-text mb-0">Lenstax CRM</h2>
				</a></li>
			<li class="nav-item nav-toggle"><a class="nav-link modern-nav-toggle pr-0" data-toggle="collapse"><i
						class="feather icon-x d-block d-xl-none font-medium-4 primary toggle-icon"></i><i
						class="toggle-icon feather icon-disc font-medium-4 d-none d-xl-block collapse-toggle-icon primary"
						data-ticon="icon-disc"></i></a></li>
		</ul>
	</div>
	<div class="shadow-bottom"></div>
	<div class="main-menu-content">
		<div class="menu-search-container">
			<input type="text" id="menuSearch" class="menu-search-input" placeholder="Search menu...">
		</div>
		<ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
			<li class="<?php if ($mainPageName == "Dashboard") {
				echo "active";
			} ?> nav-item"><a href="index"><i class="feather icon-airplay"></i><span class="menu-title"
						data-i18n="Email">Dashboard</span></a>
			</li>
			<li class="<?php if ($mainPageName == "Organization List") {
				echo "active";
			} ?> nav-item"><a href="organizationDMList"><i class="feather icon-home"></i><span class="menu-title"
						data-i18n="Email">Organization List</span></a></li>
			<li class="<?php if ($mainPageName == "Negative Organization") {
				echo "active";
			} ?> nav-item"><a
					href="https://system.lenstax.com/negativeOrganization/crmAgentCrmBridge?username=<?php echo $function->dataEncryption($_SESSION['userDataLenstaxCrm']['user_id']); ?>"
					target="_blank"><i class="feather icon-home"></i><span class="menu-title" data-i18n="Email">Negative
						Organization List</span></a></li>
			<!-- <li class="nav-item"><a href="https://agentsystem.lenstax.com/crmAgentCrmBridge?username=<?php echo $function->dataEncryption($_SESSION['userDataLenstaxCrm']['user_id']); ?>" target="_blank"><i class="feather icon-user"></i><span class="menu-title" data-i18n="Email">Agent CRM</span></a></li> -->
			<li class="nav-item"><a
					href="https://systemlead.lenstax.com/crmAgentCrmBridge?username=<?php echo $function->dataEncryption($_SESSION['userDataLenstaxCrm']['user_id']); ?>"
					target="_blank"><i class="feather icon-user"></i><span class="menu-title" data-i18n="Email">Lead
						CRM</span></a></li>
			<?php if ($_SESSION['userDataLenstaxCrm']['user_role'] == "1") { ?>
				<li class="nav-item"><a href="https://system.purifylooks.com" target="_blank"><i
							class="feather icon-anchor"></i><span class="menu-title" data-i18n="Email">PurifyLooks
							CRM</span></a></li>
				<li class="nav-item"><a href="https://system.tictoinfra.com" target="_blank"><i
							class="feather icon-codepen"></i><span class="menu-title" data-i18n="Email">Ticto CRM</span></a>
				</li>
				<li class="nav-item"><a href="https://system.lenspedia.co.in" target="_blank"><i
							class="feather icon-feather"></i><span class="menu-title" data-i18n="Email">Lenspedia
							CRM</span></a></li>
			<?php } ?>
			<?php if (in_array(32, $user_roles) || in_array(33, $user_roles) || in_array(34, $user_roles) || in_array(36, $user_roles) || in_array(37, $user_roles) || in_array(38, $user_roles) || in_array(40, $user_roles) || in_array(41, $user_roles) || in_array(42, $user_roles) || in_array(44, $user_roles) || in_array(45, $user_roles) || in_array(46, $user_roles)) { ?>
				<li class=" navigation-header"><span>Service & Order</span></li>
				<?php if (in_array(32, $user_roles) || in_array(33, $user_roles) || in_array(34, $user_roles)) { ?>
					<li class="<?php if ($mainPageName == "Manage Organization") {
						echo "active";
					} ?> nav-item"><a href="organizationOption"><i class="feather icon-airplay"></i><span class="menu-title"
								data-i18n="Email">Manage Organization</span></a></li>
				<?php } ?>
				<?php if (in_array(32, $user_roles)) { ?>
					<li class=" nav-item"><a href="#"><i class="feather icon-log-in"></i><span class="menu-title"
								data-i18n="Ecommerce">Cash Receive</span></a>
						<ul class="menu-content menuList">
							<?php if (in_array(32, $user_roles)) { ?>
								<li <?php if ($subPageName == "Cash Receive") { ?>class="active" <?php } ?>><a href="cashReceived"><i
											class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Cash
											Receive</span></a></li>
							<?php } ?>
							<li <?php if ($subPageName == "Cash Receive List") { ?>class="active" <?php } ?>><a
									href="listCashReceive"><i class="feather icon-circle"></i><span class="menu-item"
										data-i18n="Shop">Cash Receive List</span></a></li>
							<li <?php if ($subPageName == "Invoice List") { ?>class="active" <?php } ?>><a href="listInvoice"><i
										class="feather icon-list"></i><span class="menu-item" data-i18n="Shop">Invoice
										List</span></a></li>
						</ul>
					</li>
				<?php } ?>
				<?php if (in_array(33, $user_roles)) { ?>
					<li class=" nav-item"><a href="#"><i class="feather icon-log-out"></i><span class="menu-title"
								data-i18n="Ecommerce">Cash Payment</span></a>
						<ul class="menu-content">
							<?php if (in_array(33, $user_roles)) { ?>
								<li <?php if ($subPageName == "Cash Payment") { ?>class="active" <?php } ?>><a
										href="cashPaymentExpense"><i class="feather icon-circle"></i><span class="menu-item"
											data-i18n="Shop">Cash Payment</span></a></li>
							<?php } ?>
							<li <?php if ($subPageName == "Cash Payment List") { ?>class="active" <?php } ?>><a
									href="listCashPayment"><i class="feather icon-circle"></i><span class="menu-item"
										data-i18n="Shop">Cash Payment List</span></a></li>
						</ul>
					</li>
				<?php } ?>
				<?php if (in_array(34, $user_roles)) { ?>
					<li class="<?php if ($mainPageName == "Cash Transaction") {
						echo "active";
					} ?> nav-item"><a href="cashTransaction"><i class="feather icon-repeat"></i><span class="menu-title"
								data-i18n="Email">Cash Transaction</span></a></li>
				<?php } ?>
				<?php if (in_array(44, $user_roles) || in_array(45, $user_roles) || in_array(46, $user_roles)) { ?>
					<li class=" nav-item"><a href="#"><i class="feather icon-layers"></i><span class="menu-title"
								data-i18n="Ecommerce">Quotation Management</span></a>
						<ul class="menu-content">
							<?php if (in_array(44, $user_roles)) { ?>
								<li <?php if ($subPageName == "Add Quotation") { ?>class="active" <?php } ?>><a href="addQuotation"><i
											class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Add
											Quotation</span></a></li>
							<?php } ?>
							<?php if (in_array(46, $user_roles)) { ?>
								<li <?php if ($subPageName == "List Quotation" || $subPageName == "Edit Quotation") { ?>class="active"
									<?php } ?>><a href="listQuotation"><i class="feather icon-circle"></i><span class="menu-item"
											data-i18n="Shop">List Quotation</span></a></li>
							<?php } ?>
						</ul>
					</li>
				<?php } ?>
				<li class=" navigation-header"><span>Marketing</span></li>
				<?php if (in_array(115, $user_roles)) { ?>
					<li class="<?php if ($mainPageName == "Marketing Lead") {
						echo "active";
					} ?> nav-item"><a href="listMarketingData"><i class="feather icon-airplay"></i><span class="menu-title"
								data-i18n="Email">Marketing Data</span></a></li>
				<?php } ?>
				<?php if ($_SESSION['userDataLenstaxCrm']['user_id'] == '1000001' || $_SESSION['userDataLenstaxCrm']['user_id'] == '1000033' || $_SESSION['userDataLenstaxCrm']['user_id'] == '1000094' || $_SESSION['userDataLenstaxCrm']['user_id'] == '1000115') { ?>
					<li class="<?php if ($mainPageName == "Manage Marketing Staff Incentive") {
						echo "active";
					} ?> nav-item"><a href="marketingStaffPayroll"><i class="fa fa-inr"></i><span class="menu-title"
								data-i18n="Email">Field Staff Incentive</span></a></li>
				<?php } ?>
				<li class="<?php if ($mainPageName == "Manage Marketing Staff Ledger") {
					echo "active";
				} ?> nav-item"><a href="marketingStaffLedger"><i class="feather icon-book"></i><span class="menu-title"
							data-i18n="Email">Field Staff Ledger</span></a></li>
				<li class="<?php if ($mainPageName == "Marketing Lead Report") {
					echo "active";
				} ?> nav-item"><a href="marketingLeadReport"><i class="feather icon-bar-chart-2"></i><span class="menu-title"
							data-i18n="Email">Report</span></a></li>
				<?php
				if ($_SESSION['userDataLenstaxCrm']['user_role'] == "1") {
					?>
					<li class="<?php if ($mainPageName == "Marketing Expert Lead") {
						echo "active";
					} ?> nav-item"><a href="marketingExpertLeadData"><i class="feather icon-server"></i><span class="menu-title"
								data-i18n="Email">Expert Data</span></a></li>
					<?php
				}
				?>
				<li class="<?php if ($mainPageName == "Today's Follow Up") {
					echo "active";
				} ?> nav-item"><a href="todayFollowupDetails"><i class="feather icon-align-justify"></i><span class="menu-title"
							data-i18n="Email">Today's Followup</span></a></li>
				<li class=" navigation-header"><span>Freelancer</span></li>
				<?php if (in_array(32, $user_roles) || in_array(33, $user_roles) || in_array(34, $user_roles)) { ?>
					<li class="<?php if ($mainPageName == "Manage Freelancer") {
						echo "active";
					} ?> nav-item"><a href="freelancerOption"><i class="feather icon-airplay"></i><span class="menu-title"
								data-i18n="Email">Manage Freelancer</span></a></li>
				<?php } ?>
			<?php } ?>
			<?php if (in_array(106, $user_roles) || in_array(129, $user_roles) || $_SESSION['userDataLenstaxCrm']['user_id'] == '1000252') { ?>
				<li class=" navigation-header"><span>Employee Management</span></li>
				<!-- <?php if ($_SESSION['userDataLenstaxCrm']['user_role'] == "1") { ?>
					<li class="<?php if ($mainPageName == "Manage Advance & Incentive") {
						echo "active";
					} ?> nav-item"><a href="manageAdvanceIncentive"><i class="feather icon-command"></i><span class="menu-title"
								data-i18n="Email">Advance Incentive</span></a></li>
				<?php } ?>
				<?php if (in_array(106, $user_roles) && $_SESSION['userDataLenstaxCrm']['user_role'] != "15") { ?>
					<li class="<?php if ($mainPageName == "Salary Process") {
						echo "active";
					} ?> nav-item"><a href="manageSalary"><i class="fa fa-inr"></i><span class="menu-title" data-i18n="Email">Manage
								Salary</span></a></li>
				<?php } ?>
				<?php if ($_SESSION['userDataLenstaxCrm']['user_role'] == "15" || $_SESSION['userDataLenstaxCrm']['user_role'] == "1") { ?>
					<li class="<?php if ($mainPageName == "Salary Process WFH") {
						echo "active";
					} ?> nav-item"><a href="manageSalaryWFH"><i class="fa fa-home"></i><span class="menu-title"
								data-i18n="Email">Manage
								Salary WFH</span></a></li>
				<?php } ?> -->
				<?php
				if ($_SESSION['userDataLenstaxCrm']['user_role'] == "1") {
					?>
					<li class="<?php if ($mainPageName == "Incentive Management") {
						echo "active";
					} ?> nav-item"><a href="incentiveManagement"><i class="feather icon-percent"></i><span class="menu-title"
								data-i18n="Email">Incentive Master</span></a></li>
					<?php
				}
				?>
				<?php if (in_array(129, $user_roles) || $_SESSION['userDataLenstaxCrm']['user_id'] == '1000252') { ?>
					<li class="<?php if ($mainPageName == "Manage Attendence") {
						echo "active";
					} ?> nav-item"><a href="manageAttendence"><i class="fa-spin fa fa-asterisk"></i><span class="menu-title"
								data-i18n="Email">Manage Attendence</span></a></li>
				<?php } ?>
			<?php } ?>
			<?php if (in_array(64, $user_roles) || in_array(65, $user_roles) || in_array(66, $user_roles) || in_array(90, $user_roles) || in_array(91, $user_roles) || in_array(92, $user_roles) || in_array(128, $user_roles)) { ?>
				<li class=" navigation-header"><span>Financial Accounting</span></li>
				<!-- <?php if (in_array(64, $user_roles) || in_array(65, $user_roles) || in_array(66, $user_roles)) { ?>
					<li class=" nav-item"><a href="#"><i class="feather icon-check-circle"></i><span class="menu-title" data-i18n="Ecommerce">Accounts Approval</span></a>
						<ul class="menu-content">
							<?php if (in_array(64, $user_roles)) { ?> 
							<li <?php if ($subPageName == "Approve Payment Accounts") { ?>class="active"<?php } ?>><a href="accountsApprovalPayment"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Approve Payment</span></a></li>
							<?php } ?>
							<?php if (in_array(65, $user_roles)) { ?>
							<li <?php if ($subPageName == "Approve Receive Accounts") { ?>class="active"<?php } ?>><a href="accountsApprovalReceive"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Approve Receive</span></a></li>
							<?php } ?>
							<?php if (in_array(66, $user_roles)) { ?>
							<li <?php if ($subPageName == "List Approval Accounts") { ?>class="active"<?php } ?>><a href="listApprovalAccounts"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">List Approval</span></a></li>
							<?php } ?>
						</ul>
					</li>
					<?php } ?> -->
				<?php
				if (in_array(90, $user_roles) || in_array(91, $user_roles) || in_array(92, $user_roles) || in_array(104, $user_roles) || in_array(127, $user_roles)) {
					$selectWallet = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM wallet_details WHERE transaction_done_through!='1' and status='0' and transaction_type='Make Payment' order by user_id desc"));
					$selectWalletAccountSettlement = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM wallet_details WHERE status='0' and ((transaction_type = 'Bank Settlement' and account_approval_status = '0') or (transaction_type = 'Expense' and account_approval_status = '0')) and admin_approve_status='0' order by user_id desc"));

					$workApprovalCount = 0;
					$selectUserForWork = mysqli_query($conn, "SELECT user_id FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('1000001','1000029')");
					$userIds = [];
					while ($rowUser = mysqli_fetch_assoc($selectUserForWork)) {
						$userIds[] = "'" . $rowUser['user_id'] . "'";
					}

					if (!empty($userIds)) {
						$userIdsString = implode(',', $userIds);
						$tables = ['lenstax_work_details_table', 'lenspedia_work_details_table', 'lenspediamemes_work_details_table', 'purifylooks_work_details_table', 'ticto_work_details_table', 'gaaoo_work_details_table', 'eveningdesk_work_details_table'];
						
						$pendingSubmittedSlotCondition = " AND ( (work_slot_1 IS NOT NULL AND work_slot_1 != '' AND work_slot_1_approval = '0') OR (work_slot_2 IS NOT NULL AND work_slot_2 != '' AND work_slot_2_approval = '0') OR (work_slot_3 IS NOT NULL AND work_slot_3 != '' AND work_slot_3_approval = '0') OR (work_slot_4 IS NOT NULL AND work_slot_4 != '' AND work_slot_4_approval = '0') OR (work_slot_5 IS NOT NULL AND work_slot_5 != '' AND work_slot_5_approval = '0') ) ";
						
						$unionQueries = [];
						foreach ($tables as $table) {
							$unionQueries[] = "SELECT DISTINCT assign_to, target_date FROM $table WHERE work_status='1' AND work_status_approval='0' AND status='1' AND assign_to IN ($userIdsString) $pendingSubmittedSlotCondition";
						}
						// print_r($unionQueries);
						$fullQuery = implode(" UNION ", $unionQueries);

						$workApprovalCount = 0;
						$workResult = mysqli_query($conn, "SELECT * FROM ($fullQuery) as unique_works");
						while ($workRow = mysqli_fetch_assoc($workResult)) {
							$checkDate = date('d/m/Y', strtotime($workRow['target_date']));
							$checkAttendance = mysqli_query($conn, "SELECT * FROM master_attendance_punch_details WHERE employee_id = '" . $workRow['assign_to'] . "' AND fetched_date = '$checkDate'");
							if (mysqli_num_rows($checkAttendance) > 0) {
								$workApprovalCount++;
							}
						}
					}

					$total = $selectWallet + $selectWalletAccountSettlement + $workApprovalCount;
					?>
					<li class="nav-item">
						<a href="#" class="menu-link">
							<i class="feather icon-check-circle"></i>
							<span class="menu-text menu-title" data-i18n="Ecommerce">Admin Approval</span>
							<span class="badge badge-danger badge-pill count-badge"
								style="position: absolute; right: 29px; padding: 5px 9px;"><?php echo $total; ?></span>
						</a>

						<ul class="menu-content">
							<?php if (in_array(91, $user_roles)) { ?>
								<li <?php if ($subPageName == "Approve Receive Admin") { ?>class="active" <?php } ?>>
									<a href="adminApprovalReceive" class="menu-link">
										<i class="feather icon-circle"></i>
										<span class="menu-text menu-tooltib" data-fulltext="Approve Receive">Approve Receive</span>
										<span class="badge badge-danger badge-pill count-badge">
											<?php echo $selectWallet; ?>
										</span>
									</a>
								</li>
							<?php } ?>
							<?php if (in_array(127, $user_roles)) { ?>
								<li <?php if ($subPageName == "List Account Settlement") { ?>class="active" <?php } ?>>
									<a href="listAccountSettlement" class="menu-link">
										<i class="feather icon-circle"></i>
										<span class="menu-text menu-tooltib" data-fulltext="Account Settlement">Account
											Settlement</span>
										<span class="badge badge-danger badge-pill count-badge">
											<?php echo $selectWalletAccountSettlement; ?>
										</span>
									</a>
								</li>
							<?php } ?>
							<?php if (in_array(104, $user_roles)) { ?>
								<li <?php if ($subPageName == "Approve Organization Admin") { ?>class="active" <?php } ?>>
									<a href="adminApprovalOrganization" class="menu-link">
										<i class="feather icon-circle"></i>
										<span class="menu-text menu-tooltib" data-fulltext="Approve Organization">Approve
											Organization</span>
									</a>
								</li>
							<?php } ?>
							<?php if (in_array(92, $user_roles)) { ?>
								<li <?php if ($subPageName == "List Approval Admin") { ?>class="active" <?php } ?>>
									<a href="listApprovalAdmin" class="menu-link">
										<i class="feather icon-circle"></i>
										<span class="menu-text">List Approval</span>
									</a>
								</li>
							<?php } ?>
							<?php if (in_array(130, $user_roles)) { ?>
								<li <?php if ($subPageName == "List Approval Work") { ?>class="active" <?php } ?>>
									<a href="workListAdmin" class="menu-link">
										<i class="feather icon-circle"></i>
										<span class="menu-text">Work Approval</span>
										<span class="badge badge-danger badge-pill ">
											<?php echo $workApprovalCount; ?>
										</span>
									</a>
								</li>
							<?php } ?>
						</ul>
					</li>

				<?php } ?>
				<li class="<?php if ($mainPageName == "Closing Balance Reset") {
					echo "active";
				} ?> nav-item"><a href="closingBalanceReset"><i class="feather icon-clipboard"></i><span class="menu-title"
							data-i18n="Email">Balance Sheet</span></a></li>
				<?php if (in_array(128, $user_roles)) { ?>
					<li class="<?php if ($subPageName == "Employee Ledger") {
						echo "active";
					} ?> nav-item"><a href="<?php if ($_SESSION['userDataLenstaxCrm']['user_role'] == '1') {
						  echo "employeeLedgerAdmin";
					  } else {
						  echo "employeeLedgerIndividual";
					  } ?>""><i class=" fa fa-inr"></i><span class="menu-title" data-i18n="Email">Employee Ledger</span></a></li>
				<?php } ?>
			<?php } ?>
			<?php if (in_array(68, $user_roles) || in_array(69, $user_roles) || in_array(70, $user_roles) || in_array(71, $user_roles) || in_array(72, $user_roles) || in_array(127, $user_roles)) { ?>
				<li class=" nav-item"><a href="#"><i class="fa-brands fa-stack-overflow"></i><span class="menu-title"
							data-i18n="Ecommerce">Money Transaction</span></a>
					<ul class="menu-content">
						<!-- <?php if (in_array(68, $user_roles)) { ?>
						<li <?php if ($subPageName == "Add Money") { ?>class="active"<?php } ?>><a href="addMoney"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Add Transaction</span></a></li>
						<?php } ?>
						<?php if (in_array(70, $user_roles)) { ?>
						<li <?php if ($subPageName == "List Money Transaction") { ?>class="active"<?php } ?>><a href="listMoneyTransaction"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">List Money Transaction</span></a></li>
						<?php } ?> -->
						<?php if (in_array(71, $user_roles)) { ?>
							<li <?php if ($subPageName == "Money Transfer") { ?>class="active" <?php } ?>><a
									href="moneyTransfer"><i class="feather icon-circle"></i><span class="menu-item"
										data-i18n="Shop">Money
										Transfer</span></a></li>
						<?php } ?>
						<?php if (in_array(72, $user_roles)) { ?>
							<li <?php if ($subPageName == "List Money Transfer") { ?>class="active" <?php } ?>><a
									href="listMoneyTransfer"><i class="feather icon-circle"></i><span class="menu-item"
										data-i18n="Shop">List Money Transfer</span></a></li>
						<?php } ?>
					</ul>
				</li>
			<?php } ?>
			<li class=" navigation-header"><span>Miscellaneous</span></li>
			<?php if ($_SESSION['userDataLenstaxCrm']['user_role'] == "1" || $_SESSION['userDataLenstaxCrm']['user_role'] == "11") { ?>
				<li class="<?php if ($mainPageName == "Set Monthly Target") {
					echo "active";
				} ?> nav-item"><a href="setMonthlyTargetAdmin"><i class="fa fa-clipboard"></i><span class="menu-title"
							data-i18n="Email">Set Monthly Target</span></a></li>
				<li class="<?php if ($mainPageName == "Monthly Target History") {
					echo "active";
				} ?> nav-item"><a href="monthlyTargetHistory"><i class="fa fa-inbox"></i><span class="menu-title"
							data-i18n="Email">Monthly Target History</span></a></li>
			<?php } else { ?>
				<li class="<?php if ($mainPageName == "Set Monthly Target") {
					echo "active";
				} ?> nav-item"><a href="setMonthlyTargetEmployee"><i class="fa fa-clipboard"></i><span class="menu-title"
							data-i18n="Email">Set Monthly Target</span></a></li>
			<?php } ?>
			<li class=" nav-item"><a href="#"><i class="feather icon-clipboard"></i><span class="menu-title"
						data-i18n="Ecommerce">Send Notification</span></a>
				<ul class="menu-content">
					<?php if ($_SESSION['userDataLenstaxCrm']['user_role'] == "1" || $_SESSION['userDataLenstaxCrm']['user_role'] == "7") { ?>
						<li <?php if ($subPageName == "Add Notification") { ?>class="active" <?php } ?>><a
								href="addNotification"><i class="feather icon-circle"></i><span class="menu-item"
									data-i18n="Shop">Add Notification</span></a></li>
					<?php } ?>
					<li <?php if ($subPageName == "List Notification") { ?>class="active" <?php } ?>><a
							href="listNotification"><i class="feather icon-circle"></i><span class="menu-item"
								data-i18n="Shop">List Notification</span></a></li>
				</ul>
			</li>
			<li class=" navigation-header"><span>Report Boat</span></li>
			<li class="<?php if ($mainPageName == "Report Boat") {
				echo "active";
			} ?> nav-item"><a href="reportBoat"><i class="feather icon-umbrella"></i><span class="menu-title"
						data-i18n="Email">Report
						Details</span></a></li>
			<!-- <li class=" nav-item"><a href="#"><i class="feather icon-activity"></i><span class="menu-title" data-i18n="Ecommerce">Report Details</span></a>
					<ul class="menu-content">
					<?php if (in_array(32, $user_roles) || in_array(33, $user_roles) || in_array(34, $user_roles) || in_array(36, $user_roles) || in_array(37, $user_roles) || in_array(38, $user_roles) || in_array(40, $user_roles) || in_array(41, $user_roles) || in_array(42, $user_roles) || in_array(44, $user_roles) || in_array(45, $user_roles) || in_array(46, $user_roles)) { ?> 
						<li <?php if ($subPageName == "Organization Report") { ?>class="active"<?php } ?>><a href="reportOrganizationWise"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Organization Report</span></a></li>
						<li <?php if ($subPageName == "Service Status Report") { ?>class="active"<?php } ?>><a href="reportServiceWiseDetails"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Service Status Report</span></a></li>
						<li <?php if ($subPageName == "Service Filed/Not Filed") { ?>class="active"<?php } ?>><a href="reportNotFiledServiceOrganizationWise"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Service Filed/Not Filed</span></a></li>
						<li <?php if ($subPageName == "Service Report") { ?>class="active"<?php } ?>><a href="reportServiceWise"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Service Report</span></a></li>
						<li <?php if ($subPageName == "Order Report") { ?>class="active"<?php } ?>><a href="reportOrderWise"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Order Report</span></a></li>
						<li <?php if ($subPageName == "Total Fees Collection") { ?>class="active"<?php } ?>><a href="reportFeesCollectionWise"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Total Fees Collection Report</span></a></li>
						<li <?php if ($subPageName == "Fees Collection") { ?>class="active"<?php } ?>><a href="reportFeesCollectionDetails"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Fees Collection Report</span></a></li>
						<li <?php if ($subPageName == "Employee Ledger") { ?>class="active"<?php } ?>><a href="employeeLedgerDetails"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Employee Ledger</span></a></li>
						<li <?php if ($subPageName == "Branch Wise Report") { ?>class="active"<?php } ?>><a href="reportFeesCollectionBranchWise"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Branch Wise Report</span></a></li>
						<li <?php if ($subPageName == "Pending Fees Report") { ?>class="active"<?php } ?>><a href="reportPendingFees"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Pending Fees Report</span></a></li>
						<li <?php if ($subPageName == "Followup Report") { ?>class="active"<?php } ?>><a href="reportFollowupDetails"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Followup Report</span></a></li>
					<?php } ?>
					</ul>
				</li> -->
			<?php if (in_array(48, $user_roles) || in_array(49, $user_roles) || in_array(50, $user_roles)) { ?>
				<li class=" navigation-header"><span>Blog</span></li>
				<?php if (in_array(48, $user_roles) || in_array(49, $user_roles) || in_array(50, $user_roles)) { ?>
					<li class=" nav-item"><a href="#"><i class="fa-solid fa-comments"></i><span class="menu-title"
								data-i18n="Ecommerce">Blog Management</span></a>
						<ul class="menu-content">
							<?php if (in_array(48, $user_roles)) { ?>
								<li <?php if ($subPageName == "Add Blog") { ?>class="active" <?php } ?>><a href="addBlog"><i
											class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Add
											Blog</span></a></li>
							<?php } ?>
							<?php if (in_array(49, $user_roles)) { ?>
								<li <?php if ($subPageName == "List Blog") { ?>class="active" <?php } ?>><a href="listBlog"><i
											class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">List
											Blog</span></a></li>
							<?php } ?>
							<?php if (in_array(50, $user_roles)) { ?>
								<li <?php if ($subPageName == "Department") { ?>class="active" <?php } ?>><a href="manageCategory"><i
											class="feather icon-circle"></i><span class="menu-item"
											data-i18n="Shop">Department</span></a></li>
								<li <?php if ($subPageName == "Sub Department") { ?>class="active" <?php } ?>><a
										href="manageSubCategory"><i class="feather icon-circle"></i><span class="menu-item"
											data-i18n="Shop">Sub Department</span></a></li>
								<li <?php if ($subPageName == "Blog Catagory") { ?>class="active" <?php } ?>><a
										href="manageSubSubCategory"><i class="feather icon-circle"></i><span class="menu-item"
											data-i18n="Shop">Blog Catagory</span></a></li>
							<?php } ?>
							<?php if (in_array(48, $user_roles)) { ?>
								<li class=" navigation-header"><span>Product Management</span></li>
								<li <?php if ($subPageName == "Add Website Blog") { ?>class="active" <?php } ?>><a
										href="addWebsiteBlog"><i class="feather icon-umbrella"></i><span class="menu-item"
											data-i18n="Shop">Add Website Blog</span></a></li>
								<li <?php if ($subPageName == "Add Product") { ?>class="active" <?php } ?>><a href="addProduct"><i
											class="feather icon-umbrella"></i><span class="menu-item" data-i18n="Shop">Add
											Product</span></a></li>
							<?php } ?>
						</ul>
					</li>
				<?php } ?>
			<?php } ?>

			<?php if ($_SESSION['userDataLenstaxCrm']['user_role'] == "1") { ?>
				<li class=" navigation-header"><span>Location</span></li>
				<li class=" nav-item"><a href="#"><i class="feather icon-map-pin"></i><span class="menu-title"
							data-i18n="Ecommerce">Location Page Master</span></a>
					<ul class="menu-content">
						<li><a href="addLocationPincodePage"><i class="feather icon-user-plus"></i><span class="menu-item"
									data-i18n="Shop">Add New Page</span></a></li>
						<li><a href="uploadLocationPincodePage"><i class="feather icon-user-plus"></i><span
									class="menu-item" data-i18n="Shop">Upload CSV</span></a></li>
						<li><a href="locationPageList"><i class="feather icon-user-plus"></i><span class="menu-item"
									data-i18n="Shop">List Page Details</span></a></li>
					</ul>
				</li>
			<?php } ?>
			<?php if (in_array(85, $user_roles) || in_array(86, $user_roles) || in_array(87, $user_roles) || in_array(88, $user_roles)) { ?>
				<li class=" nav-item"><a href="#"><i class="feather icon-user-check"></i><span class="menu-title"
							data-i18n="Ecommerce">Lead Report</span></a>
					<ul class="menu-content">
						<?php if (in_array(85, $user_roles)) { ?>
							<li <?php if ($subPageName == "Report Details") { ?>class="active" <?php } ?>><a
									href="leadReportDetails"><i class="feather icon-user-plus"></i><span class="menu-item"
										data-i18n="Shop">Report Details</span></a></li>
						<?php } ?>
						<?php if (in_array(86, $user_roles)) { ?>
							<li <?php if ($subPageName == "Report Lead Wise") { ?>class="active" <?php } ?>><a
									href="reportLeadWise"><i class="feather icon-user-plus"></i><span class="menu-item"
										data-i18n="Shop">Report Lead Wise</span></a></li>
						<?php } ?>
						<?php if (in_array(87, $user_roles)) { ?>
							<li <?php if ($subPageName == "Report Date Wise") { ?>class="active" <?php } ?>><a
									href="reportLeadDateWise"><i class="feather icon-user-plus"></i><span class="menu-item"
										data-i18n="Shop">Report Date Wise</span></a></li>
						<?php } ?>
						<?php if (in_array(88, $user_roles)) { ?>
							<li <?php if ($subPageName == "Lead Process Log") { ?>class="active" <?php } ?>><a
									href="viewLeadProcessLog"><i class="feather icon-user-plus"></i><span class="menu-item"
										data-i18n="Shop">Lead Process Log</span></a></li>
						<?php } ?>
					</ul>
				</li>
			<?php } ?>
			<?php if (in_array(2, $user_roles) || in_array(3, $user_roles) || in_array(5, $user_roles) || in_array(6, $user_roles) || in_array(8, $user_roles) || in_array(9, $user_roles) || in_array(10, $user_roles) || in_array(12, $user_roles) || in_array(13, $user_roles) || in_array(15, $user_roles) || in_array(16, $user_roles) || in_array(18, $user_roles) || in_array(19, $user_roles) || in_array(21, $user_roles) || in_array(23, $user_roles) || in_array(24, $user_roles) || in_array(26, $user_roles) || in_array(27, $user_roles) || in_array(29, $user_roles) || in_array(30, $user_roles)) { ?>
				<li class=" navigation-header"><span>Master</span></li>
				<?php if (in_array(2, $user_roles) || in_array(3, $user_roles)) { ?>
					<li class=" nav-item"><a href="#"><i class="feather icon-package"></i><span class="menu-title"
								data-i18n="Ecommerce">Product Master</span></a>
						<ul class="menu-content">
							<?php if (in_array(2, $user_roles)) { ?>
								<li <?php if ($subPageName == "Product Group Management") { ?>class="active" <?php } ?>><a
										href="productGroupMaster"><i class="feather icon-circle"></i><span class="menu-item"
											data-i18n="Shop">Product Group Mgt.</span></a></li>
							<?php } ?>
							<?php if (in_array(3, $user_roles)) { ?>
								<li <?php if ($subPageName == "Product Management") { ?>class="active" <?php } ?>><a
										href="productMaster"><i class="feather icon-circle"></i><span class="menu-item"
											data-i18n="Shop">Product Mgt.</span></a></li>
							<?php } ?>
						</ul>
					</li>
				<?php } ?>
				<?php if (in_array(5, $user_roles) || in_array(6, $user_roles)) { ?>
					<li class=" nav-item"><a href="#"><i class="feather icon-activity"></i><span class="menu-title"
								data-i18n="Ecommerce">Service Master</span></a>
						<ul class="menu-content">
							<?php if (in_array(5, $user_roles)) { ?>
								<li <?php if ($subPageName == "Service Group Management") { ?>class="active" <?php } ?>><a
										href="serviceGroupMaster"><i class="feather icon-circle"></i><span class="menu-item"
											data-i18n="Shop">Service Group Mgt.</span></a></li>
							<?php } ?>
							<?php if (in_array(6, $user_roles)) { ?>
								<li <?php if ($subPageName == "Service Management") { ?>class="active" <?php } ?>><a
										href="serviceMaster"><i class="feather icon-circle"></i><span class="menu-item"
											data-i18n="Shop">Service Mgt.</span></a></li>
							<?php } ?>
						</ul>
					</li>
				<?php } ?>
				<?php if (in_array(101, $user_roles) || in_array(102, $user_roles)) { ?>
					<li class=" nav-item"><a href="#"><i class="feather icon-activity"></i><span class="menu-title"
								data-i18n="Ecommerce">Criteria Master</span></a>
						<ul class="menu-content">
							<?php if (in_array(101, $user_roles)) { ?>
								<li <?php if ($subPageName == "Criteria Group Management") { ?>class="active" <?php } ?>><a
										href="criteriaGroupMaster"><i class="feather icon-circle"></i><span class="menu-item"
											data-i18n="Shop">Criteria Group Mgt.</span></a></li>
							<?php } ?>
							<?php if (in_array(102, $user_roles)) { ?>
								<li <?php if ($subPageName == "Criteria Management") { ?>class="active" <?php } ?>><a
										href="criteriaMaster"><i class="feather icon-circle"></i><span class="menu-item"
											data-i18n="Shop">Criteria Mgt.</span></a></li>
							<?php } ?>
							<?php if (in_array(103, $user_roles)) { ?>
								<li <?php if ($subPageName == "Criteria Service Mapping") { ?>class="active" <?php } ?>><a
										href="criteriaServiceMapping"><i class="feather icon-circle"></i><span class="menu-item"
											data-i18n="Shop">Criteria Service Mapping</span></a></li>
							<?php } ?>
						</ul>
					</li>
				<?php } ?>
				<?php if (in_array(8, $user_roles) || in_array(10, $user_roles)) { ?>
					<li class=" nav-item"><a href="#"><i class="feather icon-users"></i><span class="menu-title"
								data-i18n="Ecommerce">Designation Master</span></a>
						<ul class="menu-content">
							<?php if (in_array(8, $user_roles)) { ?>
								<li <?php if ($subPageName == "Designation Management") { ?>class="active" <?php } ?>><a
										href="designationManagement"><i class="feather icon-circle"></i><span class="menu-item"
											data-i18n="Shop">Designation Management</span></a></li>
							<?php } ?>
							<?php if (in_array(10, $user_roles)) { ?>
								<li <?php if ($subPageName == "Edit Permission") { ?>class="active" <?php } ?>><a
										href="roleManagement"><i class="feather icon-circle"></i><span class="menu-item"
											data-i18n="Shop">Edit Permission</span></a></li>
							<?php } ?>
						</ul>
					</li>
				<?php } ?>
				<?php if (in_array(12, $user_roles) || in_array(13, $user_roles)) { ?>
					<li class=" nav-item"><a href="#"><i class="feather icon-user"></i><span class="menu-title"
								data-i18n="Ecommerce">Employee Master</span></a>
						<ul class="menu-content">
							<?php if (in_array(12, $user_roles)) { ?>
								<li <?php if ($subPageName == "Add Employee") { ?>class="active" <?php } ?>><a href="addEmployee"><i
											class="feather icon-user-plus"></i><span class="menu-item" data-i18n="Shop">Add
											Employee</span></a></li>
							<?php } ?>
							<li <?php if ($subPageName == "List Employee") { ?>class="active" <?php } ?>><a href="listEmployee"><i
										class="feather icon-user-check"></i><span class="menu-item" data-i18n="Shop">List
										Employee</span></a></li>
							<li <?php if ($subPageName == "List Inactive Employee") { ?>class="active" <?php } ?>><a
									href="listInactiveEmployee"><i class="feather icon-user-check"></i><span class="menu-item"
										data-i18n="Shop">List Inactive Employee</span></a></li>
						</ul>
					</li>
				<?php } ?>
				<?php if (in_array(111, $user_roles) || in_array(112, $user_roles) || in_array(118, $user_roles) || in_array(119, $user_roles) || in_array(121, $user_roles) || in_array(122, $user_roles)) { ?>
					<li class=" nav-item"><a href="#"><i class="feather icon-user"></i><span class="menu-title"
								data-i18n="Ecommerce">Marketing Staff Master</span></a>
						<ul class="menu-content">
							<?php if (in_array(111, $user_roles)) { ?>
								<li <?php if ($subPageName == "Add Marketing Staff") { ?>class="active" <?php } ?>><a
										href="addMarketingStaff"><i class="feather icon-user-plus"></i><span class="menu-item"
											data-i18n="Shop">Add Marketing Staff</span></a></li>
							<?php } ?>

							<?php
							$selectBranchDetails = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM branch_head_details where branch_head_id='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'"));
							if ($selectBranchDetails != 0) {
								?>
								<li <?php if ($subPageName == "List Marketing Staff") { ?>class="active" <?php } ?>><a
										href="listMarketingStaffBranchHeadWise"><i class="feather icon-user-check"></i><span
											class="menu-item" data-i18n="Shop">List Marketing Staff</span></a></li>
								<?php
							} else {
								?>
								<li <?php if ($subPageName == "List Marketing Staff") { ?>class="active" <?php } ?>><a
										href="listMarketingStaff"><i class="feather icon-user-check"></i><span class="menu-item"
											data-i18n="Shop">List Marketing Staff</span></a></li>
								<?php
							}
							?>
							<?php if (in_array(118, $user_roles) || in_array(119, $user_roles)) { ?>
								<li <?php if ($subPageName == "Add Marketing Location") { ?>class="active" <?php } ?>><a
										href="marketingLocationManagement"><i class="feather icon-map-pin"></i><span
											class="menu-item" data-i18n="Shop">Add Marketing Location</span></a></li>
							<?php } ?>
							<?php if (in_array(121, $user_roles) || in_array(122, $user_roles)) { ?>
								<li <?php if ($subPageName == "Marketing Staff Location") { ?>class="active" <?php } ?>><a
										href="marketingStaffLocation"><i class="feather icon-map-pin"></i><span class="menu-item"
											data-i18n="Shop">Add Staff Branch</span></a></li>
							<?php } ?>
						</ul>
					</li>
				<?php } ?>
				<?php if (in_array(15, $user_roles) || in_array(16, $user_roles)) { ?>
					<li class=" nav-item"><a href="#"><i class="feather icon-user"></i><span class="menu-title"
								data-i18n="Ecommerce">Customer Master</span></a>
						<ul class="menu-content">
							<!-- <?php if (in_array(15, $user_roles)) { ?>
								<li <?php if ($subPageName == "Add Customer") { ?>class="active" <?php } ?>><a href="addCustomer"><i
											class="feather icon-user-plus"></i><span class="menu-item" data-i18n="Shop">Add
											Customer</span></a></li>
							<?php } ?> -->
							<li <?php if ($subPageName == "List Customer") { ?>class="active" <?php } ?>><a href="listCustomer"><i
										class="feather icon-user-check"></i><span class="menu-item" data-i18n="Shop">List
										Customer</span></a></li>
						</ul>
					</li>
				<?php } ?>
				<?php if (in_array(18, $user_roles) || in_array(19, $user_roles) || in_array(62, $user_roles)) { ?>
					<li class=" nav-item"><a href="#"><i class="feather icon-award"></i><span class="menu-title"
								data-i18n="Ecommerce">Organization Master</span></a>
						<ul class="menu-content">
							<?php if (in_array(18, $user_roles)) { ?>
								<li <?php if ($subPageName == "Add Organization" || $subPageName == "Add Upcoming New Organization") { ?>class="active" <?php } ?>><a href="addOrganization"><i
											class="feather icon-file-plus"></i><span class="menu-item" data-i18n="Shop">Add
											Organization</span></a></li>
							<?php } ?>
							<li <?php if ($subPageName == "List Organization") { ?>class="active" <?php } ?>><a
									href="listOrganization"><i class="feather icon-file-minus"></i><span class="menu-item"
										data-i18n="Shop">List Organization</span></a></li>
							<li <?php if ($subPageName == "List Upcoming Organization") { ?>class="active" <?php } ?>><a
									href="listUpcomingOrganization"><i class="feather icon-file-minus"></i><span
										class="menu-item" data-i18n="Shop">List Upcoming Organization</span></a></li>
							<?php if (in_array(62, $user_roles)) { ?>
								<li <?php if ($subPageName == "Inactive Organization") { ?>class="active" <?php } ?>><a
										href="inactiveOrganization"><i class="feather icon-file-plus"></i><span class="menu-item"
											data-i18n="Shop">Inactive Organization</span></a></li>
							<?php } ?>
							<?php
							if ($_SESSION['userDataLenstaxCrm']['user_role'] == 1) {
								?>
								<li <?php if ($subPageName == "New Lead Organization") { ?>class="active" <?php } ?>><a
										href="newLeadOrganization"><i class="feather icon-file-plus"></i><span class="menu-item"
											data-i18n="Shop">New Lead Organization</span></a></li>
								<?php
							}
							?>
						</ul>
					</li>
				<?php } ?>
				<?php if (in_array(74, $user_roles) || in_array(75, $user_roles) || in_array(76, $user_roles) || in_array(77, $user_roles) || in_array(78, $user_roles) || in_array(79, $user_roles) || in_array(84, $user_roles)) { ?>
					<li class=" navigation-header"><span>Lead Module</span></li>
				<?php } ?>
				<?php if (in_array(74, $user_roles)) {
					if ($_SESSION['userDataLenstaxCrm']['user_role'] != '1' && $_SESSION['userDataLenstaxCrm']['user_role'] != '7') {
						?>
						<li class="<?php if ($mainPageName == "Lead Dashboard") {
							echo "active";
						} ?> nav-item"><a href="leadDashboard"><i class="feather icon-umbrella"></i><span class="menu-title"
									data-i18n="Email">Lead
									Dashboard</span></a></li>
						<?php
					} else {
						?>
						<li class="<?php if ($mainPageName == "Lead Dashboard") {
							echo "active";
						} ?> nav-item"><a href="leadDashboardAdmin"><i class="feather icon-umbrella"></i><span class="menu-title"
									data-i18n="Email">Lead Dashboard</span></a></li>
						<?php
					}
					?>
				<?php } ?>
				<li class=" nav-item"><a href="#"><i class="feather icon-users"></i><span class="menu-title"
							data-i18n="Ecommerce">Manage Lead</span></a>
					<ul class="menu-content">
						<?php if (in_array(75, $user_roles)) { ?>
							<li <?php if ($subPageName == "For Assign Lead") { ?>class="active" <?php } ?>><a href="assignLead"><i
										class="feather icon-user-plus"></i><span class="menu-item" data-i18n="Shop">For Assign
										Lead</span></a></li>
						<?php } ?>
						<?php if (in_array(76, $user_roles)) { ?>
							<li <?php if ($subPageName == "Unassigned Lead") { ?>class="active" <?php } ?>><a
									href="unassignedLeadList"><i class="feather icon-user-check"></i><span class="menu-item"
										data-i18n="Shop">Unassigned Lead</span></a></li>
						<?php } ?>
						<?php if (in_array(77, $user_roles)) { ?>
							<li <?php if ($subPageName == "Organic Lead") { ?>class="active" <?php } ?>><a
									href="organicLeadList"><i class="feather icon-user-minus"></i><span class="menu-item"
										data-i18n="Shop">Organic
										Lead</span></a></li>
						<?php } ?>
						<?php if (in_array(78, $user_roles)) { ?>
							<li <?php if ($subPageName == "Reassign Lead") { ?>class="active" <?php } ?>><a
									href="reassignedLeadList"><i class="feather icon-shuffle"></i><span class="menu-item"
										data-i18n="Shop">Reassign Lead</span></a></li>
						<?php } ?>
					</ul>
				</li>
				<?php if (in_array(80, $user_roles) || in_array(81, $user_roles) || in_array(82, $user_roles) || in_array(83, $user_roles) || in_array(93, $user_roles)) { ?>
					<li class=" nav-item"><a href="#"><i class="feather icon-user-check"></i><span class="menu-title"
								data-i18n="Ecommerce">Lead Master</span></a>
						<ul class="menu-content">
							<?php if (in_array(80, $user_roles)) { ?>
								<li <?php if ($subPageName == "Sub Location") { ?>class="active" <?php } ?>><a
										href="subLocationMaster"><i class="feather icon-map-pin"></i><span class="menu-item"
											data-i18n="Shop">Sub Location</span></a></li>
							<?php } ?>
							<?php if (in_array(81, $user_roles)) { ?>
								<li <?php if ($subPageName == "Nature Of Business") { ?>class="active" <?php } ?>><a
										href="natureOfBusinessMaster"><i class="feather icon-map-pin"></i><span class="menu-item"
											data-i18n="Shop">Nature Of Business</span></a></li>
							<?php } ?>
							<?php if (in_array(82, $user_roles)) { ?>
								<li <?php if ($subPageName == "Lead Source") { ?>class="active" <?php } ?>><a
										href="leadSourceMaster"><i class="feather icon-map"></i><span class="menu-item"
											data-i18n="Shop">Lead
											Source</span></a></li>
							<?php } ?>
							<?php if (in_array(83, $user_roles)) { ?>
								<li <?php if ($subPageName == "Generate Lead") { ?>class="active" <?php } ?>><a
										href="generateNewLead"><i class="feather icon-user-plus"></i><span class="menu-item"
											data-i18n="Shop">Generate
											Lead</span></a></li>
							<?php } ?>
							<?php if (in_array(93, $user_roles)) { ?>
								<li <?php if ($subPageName == "Upload Lead") { ?>class="active" <?php } ?>><a href="assignLead"><i
											class="feather icon-upload"></i><span class="menu-item" data-i18n="Shop">Upload
											Lead</span></a></li>
							<?php } ?>
						</ul>
					</li>
				<?php } ?>
			<?php } ?>
			<?php if (in_array(96, $user_roles) || in_array(99, $user_roles)) { ?>
				<li class=" navigation-header"><span>App Management</span></li>
				<?php if (in_array(95, $user_roles) || in_array(96, $user_roles)) { ?>
					<li class="<?php if ($mainPageName == "Notice Management") {
						echo "active";
					} ?> nav-item"><a href="noticeManagement"><i class="feather icon-aperture"></i><span class="menu-title"
								data-i18n="Email">Notice Management</span></a></li>
				<?php } ?>
				<?php if (in_array(98, $user_roles) || in_array(99, $user_roles)) { ?>
					<li class="<?php if ($mainPageName == "Advertisement Management") {
						echo "active";
					} ?> nav-item"><a href="advertisementManagement"><i class="feather icon-image"></i><span class="menu-title"
								data-i18n="Email">Image Management</span></a></li>
				<?php } ?>
				<?php if (in_array(129, $user_roles)) { ?>
					<li class="<?php if ($mainPageName == "Holiday Management") {
						echo "active";
					} ?> nav-item"><a href="holidayManagement"><i class="feather icon-bell-off"></i><span class="menu-title"
								data-i18n="Email">Holiday Management</span></a></li>
				<?php } ?>
			<?php } ?>
		</ul>
	</div>
</div>
<script>
	// Menu Search Functionality
	document.getElementById('menuSearch').addEventListener('keyup', function () {
		var value = this.value.toLowerCase();
		var mainItems = document.querySelectorAll('#main-menu-navigation > li.nav-item');
		var headers = document.querySelectorAll('#main-menu-navigation > li.navigation-header');

		if (value === "") {
			mainItems.forEach(function (item) {
				item.style.display = "";
				item.classList.remove('open');
				var subItems = item.querySelectorAll('ul.menu-content > li');
				subItems.forEach(function (sub) { sub.style.display = ""; });
			});
			headers.forEach(function (header) { header.style.display = ""; });
			return;
		}

		headers.forEach(function (header) { header.style.display = "none"; });

		mainItems.forEach(function (item) {
			var titleEl = item.querySelector('.menu-title');
			var mainText = titleEl ? titleEl.textContent : item.innerText;
			var mainMatches = mainText.toLowerCase().indexOf(value) > -1;
			var subItems = item.querySelectorAll('ul.menu-content > li');
			var childMatches = false;

			subItems.forEach(function (sub) {
				var subText = sub.textContent || sub.innerText;
				if (subText.toLowerCase().indexOf(value) > -1) {
					sub.style.display = "";
					childMatches = true;
				} else {
					sub.style.display = mainMatches ? "" : "none";
				}
			});

			if (mainMatches || childMatches) {
				item.style.display = "";
				if (subItems.length > 0) item.classList.add('open');
			} else {
				item.style.display = "none";
			}
		});
	});
</script>