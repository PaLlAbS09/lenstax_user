	<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
        <div class="navbar-header">
            <ul class="nav navbar-nav flex-row">
                <li class="nav-item mr-auto"><a class="navbar-brand" href="https://crm.lenstax.com/"> 
                        <h2 class="brand-text mb-0">Lenstax CRM</h2>
                    </a></li>
                <li class="nav-item nav-toggle"><a class="nav-link modern-nav-toggle pr-0" data-toggle="collapse"><i class="feather icon-x d-block d-xl-none font-medium-4 primary toggle-icon"></i><i class="toggle-icon feather icon-disc font-medium-4 d-none d-xl-block collapse-toggle-icon primary" data-ticon="icon-disc"></i></a></li>
            </ul>
        </div> 
        <div class="shadow-bottom"></div>  
        <div class="main-menu-content">
            <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
                <li class="<?php if($mainPageName=="Dashboard"){echo "active";}?> nav-item"><a href="index"><i class="feather icon-airplay"></i><span class="menu-title" data-i18n="Email">Dashboard</span></a></li>
                <li class="<?php if($mainPageName=="Organization List"){echo "active";}?> nav-item"><a href="organizationDMList"><i class="feather icon-home"></i><span class="menu-title" data-i18n="Email">Organization List</span></a></li>
                <li class="nav-item"><a href="https://agentcrm.lenstax.com/crmAgentCrmBridge?username=<?php echo $function->dataEncryption($_SESSION['userDataLenstaxCrm']['user_id']);?>" target="_blank"><i class="feather icon-user"></i><span class="menu-title" data-i18n="Email">Agent CRM</span></a></li>
            <?php if(in_array(32, $user_roles) || in_array(33, $user_roles) || in_array(34, $user_roles) || in_array(36, $user_roles) || in_array(37, $user_roles) || in_array(38, $user_roles) || in_array(40, $user_roles) || in_array(41, $user_roles) || in_array(42, $user_roles) || in_array(44, $user_roles) || in_array(45, $user_roles) || in_array(46, $user_roles)){ ?> 
                <li class=" navigation-header"><span>Service & Order</span></li>
            	<?php  if(in_array(32, $user_roles) || in_array(33, $user_roles) || in_array(34, $user_roles)){ ?>
        		<li class="<?php if($mainPageName=="Manage Organization"){echo "active";}?> nav-item"><a href="organizationOption"><i class="feather icon-airplay"></i><span class="menu-title" data-i18n="Email">Manage Organization</span></a></li>
        		<?php }?> 
            	<?php  if(in_array(32, $user_roles)){ ?>
        		<li class=" nav-item"><a href="#"><i class="feather icon-log-in"></i><span class="menu-title" data-i18n="Ecommerce">Cash Receive</span></a>
					<ul class="menu-content">
						<?php if(in_array(32, $user_roles)){ ?>
						<li <?php if($subPageName=="Cash Receive"){ ?>class="active"<?php }?>><a href="cashReceived"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Cash Receive</span></a></li>
						<?php } ?>
						<li <?php if($subPageName=="Cash Receive List"){ ?>class="active"<?php }?>><a href="listCashReceive"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Cash Receive List</span></a></li>
						<li <?php if($subPageName=="Invoice List"){ ?>class="active"<?php }?>><a href="listInvoice"><i class="feather icon-list"></i><span class="menu-item" data-i18n="Shop">Invoice List</span></a></li>
					</ul>
				</li>
        		<?php }?>
            	<?php  if(in_array(33, $user_roles)){ ?>
        		<li class=" nav-item"><a href="#"><i class="feather icon-log-out"></i><span class="menu-title" data-i18n="Ecommerce">Cash Payment</span></a>
					<ul class="menu-content">
						<?php if(in_array(33, $user_roles)){ ?>
						<li <?php if($subPageName=="Cash Payment"){ ?>class="active"<?php }?>><a href="cashPaymentExpense"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Cash Payment</span></a></li>
						<?php } ?>
						<li <?php if($subPageName=="Cash Payment List"){ ?>class="active"<?php }?>><a href="listCashPayment"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Cash Payment List</span></a></li>
					</ul>
				</li>
        		<?php }?>
				<?php  if(in_array(34, $user_roles)){ ?>
        		<li class="<?php if($mainPageName=="Cash Transaction"){echo "active";}?> nav-item"><a href="cashTransaction"><i class="feather icon-repeat"></i><span class="menu-title" data-i18n="Email">Cash Transaction</span></a></li>
        		<?php }?> 
            	<?php  if(in_array(44, $user_roles) || in_array(45, $user_roles) || in_array(46, $user_roles)){ ?>
        		<li class=" nav-item"><a href="#"><i class="feather icon-layers"></i><span class="menu-title" data-i18n="Ecommerce">Quotation Management</span></a>
					<ul class="menu-content">
						<?php if(in_array(44, $user_roles)){ ?>
						<li <?php if($subPageName=="Add Quotation"){ ?>class="active"<?php }?>><a href="addQuotation"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Add Quotation</span></a></li>
						<?php } ?>
						<?php if(in_array(46, $user_roles)){ ?>
						<li <?php if($subPageName=="List Quotation"){ ?>class="active"<?php }?>><a href="listQuotation"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">List Quotation</span></a></li>
						<?php } ?>
					</ul>
				</li>
        		<?php }?> 
        		<?php  if(in_array(56, $user_roles) || in_array(57, $user_roles)){ ?>
        		<li class=" nav-item"><a href="#"><i class="fa fa-envelope"></i><span class="menu-title" data-i18n="Ecommerce">Requisition Management</span></a>
					<ul class="menu-content">
						<?php if(in_array(56, $user_roles)){ ?>
						<li <?php if($subPageName=="Pending Requisition"){ ?>class="active"<?php }?>><a href="pendingRequisition"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Pending Requisition</span></a></li>
						<?php } ?>
						<?php if(in_array(57, $user_roles)){ ?>
						<li <?php if($subPageName=="List Requisition"){ ?>class="active"<?php }?>><a href="listRequisition"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">List Requisition</span></a></li>
						<?php } ?>
					</ul>
				</li>
				<?php } ?>
				<li class=" navigation-header"><span>Freelancer</span></li>
				<?php  if(in_array(32, $user_roles) || in_array(33, $user_roles) || in_array(34, $user_roles)){ ?>
				<li class="<?php if($mainPageName=="Manage Freelancer"){echo "active";}?> nav-item"><a href="freelancerOption"><i class="feather icon-airplay"></i><span class="menu-title" data-i18n="Email">Manage Freelancer</span></a></li>
				<?php } ?> 
        	<?php }?>
        	<?php if(in_array(64, $user_roles) || in_array(65, $user_roles) || in_array(66, $user_roles) || in_array(90, $user_roles) || in_array(91, $user_roles) || in_array(92, $user_roles)){ ?> 
            	<li class=" navigation-header"><span>Financial Accounting</span></li>
            	<?php  if(in_array(64, $user_roles) || in_array(65, $user_roles) || in_array(66, $user_roles)){ ?>
        		<li class=" nav-item"><a href="#"><i class="feather icon-check-circle"></i><span class="menu-title" data-i18n="Ecommerce">Accounts Approval</span></a>
					<ul class="menu-content">
						<?php if(in_array(64, $user_roles)){ ?>
						<li <?php if($subPageName=="Approve Payment Accounts"){ ?>class="active"<?php }?>><a href="accountsApprovalPayment"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Approve Payment</span></a></li>
						<?php } ?>
						<?php if(in_array(65, $user_roles)){ ?>
						<li <?php if($subPageName=="Approve Receive Accounts"){ ?>class="active"<?php }?>><a href="accountsApprovalReceive"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Approve Receive</span></a></li>
						<?php } ?>
						<?php if(in_array(66, $user_roles)){ ?>
						<li <?php if($subPageName=="List Approval Accounts"){ ?>class="active"<?php }?>><a href="listApprovalAccounts"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">List Approval</span></a></li>
						<?php } ?>
					</ul>
				</li>
        		<?php } ?>
            	<?php  if(in_array(90, $user_roles) || in_array(91, $user_roles) || in_array(92, $user_roles)){ ?>
        		<li class=" nav-item"><a href="#"><i class="feather icon-check-circle"></i><span class="menu-title" data-i18n="Ecommerce">Admin Approval</span></a>
					<ul class="menu-content">
						<?php if(in_array(90, $user_roles)){ ?>
						<li <?php if($subPageName=="Approve Payment Admin"){ ?>class="active"<?php }?>><a href="adminApprovalPayment"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Approve Payment</span></a></li>
						<?php } ?>
						<?php if(in_array(91, $user_roles)){ ?>
						<li <?php if($subPageName=="Approve Receive Admin"){ ?>class="active"<?php }?>><a href="adminApprovalReceive"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Admin Approval</span></a></li>
						<?php } ?>
						<?php if(in_array(92, $user_roles)){ ?>
						<li <?php if($subPageName=="List Approval Admin"){ ?>class="active"<?php }?>><a href="listApprovalAdmin"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">List Approval</span></a></li>
						<?php } ?>
					</ul>
				</li>
        		<?php } ?>
        		<li class="<?php if($mainPageName=="Closing Balance Reset"){echo "active";}?> nav-item"><a href="closingBalanceReset"><i class="feather icon-clipboard"></i><span class="menu-title" data-i18n="Email">Balance Sheet</span></a></li>
        	<?php } ?>        	
        	<?php  if(in_array(68, $user_roles) || in_array(69, $user_roles) || in_array(70, $user_roles) || in_array(71, $user_roles) || in_array(72, $user_roles)){ ?>
    		<li class=" nav-item"><a href="#"><i class="fa fa-inr"></i><span class="menu-title" data-i18n="Ecommerce">Money Transaction</span></a>
				<ul class="menu-content">
					<?php if(in_array(68, $user_roles)){ ?>
					<li <?php if($subPageName=="Add Money"){ ?>class="active"<?php }?>><a href="addMoney"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Add Transaction</span></a></li>
					<?php } ?>
					<?php if(in_array(70, $user_roles)){ ?>
					<li <?php if($subPageName=="List Money Transaction"){ ?>class="active"<?php }?>><a href="listMoneyTransaction"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">List Money Transaction</span></a></li>
					<?php } ?>
					<?php if(in_array(71, $user_roles)){ ?>
					<li <?php if($subPageName=="Money Transfer"){ ?>class="active"<?php }?>><a href="moneyTransfer"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Money Transfer</span></a></li>
					<?php } ?>
					<?php if(in_array(72, $user_roles)){ ?>
					<li <?php if($subPageName=="List Money Transfer"){ ?>class="active"<?php }?>><a href="listMoneyTransfer"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">List Money Transfer</span></a></li>
					<?php } ?>
				</ul>
			</li>
    		<?php } ?>
        	<li class=" navigation-header"><span>Miscellaneous</span></li>
    		<?php if($_SESSION['userDataLenstaxCrm']['user_role']=="1"){ ?>
            <li class="<?php if($mainPageName=="Set Monthly Target"){echo "active";}?> nav-item"><a href="setMonthlyTargetAdmin"><i class="fa fa-clipboard"></i><span class="menu-title" data-i18n="Email">Set Monthly Target</span></a></li>
            <li class="<?php if($mainPageName=="Monthly Target History"){echo "active";}?> nav-item"><a href="monthlyTargetHistory"><i class="fa fa-inbox"></i><span class="menu-title" data-i18n="Email">Monthly Target History</span></a></li>
            <?php }else{ ?>
        	<li class="<?php if($mainPageName=="Set Monthly Target"){echo "active";}?> nav-item"><a href="setMonthlyTargetEmployee"><i class="fa fa-clipboard"></i><span class="menu-title" data-i18n="Email">Set Monthly Target</span></a></li>
        	<?php } ?>
        	<li class=" nav-item"><a href="#"><i class="feather icon-clipboard"></i><span class="menu-title" data-i18n="Ecommerce">Send Notification</span></a>
				<ul class="menu-content">
				<?php if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7"){ ?>
					<li <?php if($subPageName=="Add Notification"){ ?>class="active"<?php }?>><a href="addNotification"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Add Notification</span></a></li>
				<?php } ?>
					<li <?php if($subPageName=="List Notification"){ ?>class="active"<?php }?>><a href="listNotification"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">List Notification</span></a></li>
				</ul>
			</li> 
        	<li class=" navigation-header"><span>Report Boat</span></li> 
        	<li class="<?php if($mainPageName=="Report Boat"){echo "active";}?> nav-item"><a href="reportBoat"><i class="feather icon-umbrella"></i><span class="menu-title" data-i18n="Email">Report Details</span></a></li>
    		<!-- <li class=" nav-item"><a href="#"><i class="feather icon-activity"></i><span class="menu-title" data-i18n="Ecommerce">Report Details</span></a>
				<ul class="menu-content">
				<?php if(in_array(32, $user_roles) || in_array(33, $user_roles) || in_array(34, $user_roles) || in_array(36, $user_roles) || in_array(37, $user_roles) || in_array(38, $user_roles) || in_array(40, $user_roles) || in_array(41, $user_roles) || in_array(42, $user_roles) || in_array(44, $user_roles) || in_array(45, $user_roles) || in_array(46, $user_roles)){ ?> 
					<li <?php if($subPageName=="Organization Report"){ ?>class="active"<?php }?>><a href="reportOrganizationWise"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Organization Report</span></a></li>
					<li <?php if($subPageName=="Service Status Report"){ ?>class="active"<?php }?>><a href="reportServiceWiseDetails"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Service Status Report</span></a></li>
					<li <?php if($subPageName=="Service Filed/Not Filed"){ ?>class="active"<?php }?>><a href="reportNotFiledServiceOrganizationWise"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Service Filed/Not Filed</span></a></li>
					<li <?php if($subPageName=="Service Report"){ ?>class="active"<?php }?>><a href="reportServiceWise"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Service Report</span></a></li>
					<li <?php if($subPageName=="Order Report"){ ?>class="active"<?php }?>><a href="reportOrderWise"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Order Report</span></a></li>
					<li <?php if($subPageName=="Total Fees Collection"){ ?>class="active"<?php }?>><a href="reportFeesCollectionWise"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Total Fees Collection Report</span></a></li>
					<li <?php if($subPageName=="Fees Collection"){ ?>class="active"<?php }?>><a href="reportFeesCollectionDetails"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Fees Collection Report</span></a></li>
					<li <?php if($subPageName=="Employee Ledger"){ ?>class="active"<?php }?>><a href="employeeLedgerDetails"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Employee Ledger</span></a></li>
					<li <?php if($subPageName=="Branch Wise Report"){ ?>class="active"<?php }?>><a href="reportFeesCollectionBranchWise"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Branch Wise Report</span></a></li>
					<li <?php if($subPageName=="Pending Fees Report"){ ?>class="active"<?php }?>><a href="reportPendingFees"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Pending Fees Report</span></a></li>
					<li <?php if($subPageName=="Followup Report"){ ?>class="active"<?php }?>><a href="reportFollowupDetails"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Followup Report</span></a></li>
				<?php }?>
				</ul>
			</li> -->   
			<?php if(in_array(48, $user_roles) || in_array(49, $user_roles) || in_array(50, $user_roles)){ ?> 
            	<li class=" navigation-header"><span>Blog</span></li>
            	<?php  if(in_array(48, $user_roles) || in_array(49, $user_roles) || in_array(50, $user_roles)){ ?>
        		<li class=" nav-item"><a href="#"><i class="fa fa-comments-o"></i><span class="menu-title" data-i18n="Ecommerce">Blog Management</span></a>
					<ul class="menu-content">
						<?php if(in_array(48, $user_roles)){ ?>
						<li <?php if($subPageName=="Add Blog"){ ?>class="active"<?php }?>><a href="addBlog"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Add Blog</span></a></li>
						<?php } ?>
						<?php if(in_array(49, $user_roles)){ ?>
						<li <?php if($subPageName=="List Blog"){ ?>class="active"<?php }?>><a href="listBlog"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">List Blog</span></a></li>
						<?php } ?>
						<?php if(in_array(50, $user_roles)){ ?>
						<li <?php if($subPageName=="Department"){ ?>class="active"<?php }?>><a href="manageCategory"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Department</span></a></li>
						<li <?php if($subPageName=="Sub Department"){ ?>class="active"<?php }?>><a href="manageSubCategory"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Sub Department</span></a></li>
						<li <?php if($subPageName=="Blog Catagory"){ ?>class="active"<?php }?>><a href="manageSubSubCategory"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Blog Catagory</span></a></li>
						<?php } ?>
					</ul>
				</li>
        		<?php }?>   
        	<?php }?>
			<?php if($_SESSION['userDataLenstaxCrm']['user_role']=="1"){ ?>
				<li class=" navigation-header"><span>Location</span></li>
				<li class=" nav-item"><a href="#"><i class="feather icon-map-pin"></i><span class="menu-title" data-i18n="Ecommerce">Location Page Master</span></a>
					<ul class="menu-content">
						<li><a href="addLocationPincodePage"><i class="feather icon-user-plus"></i><span class="menu-item" data-i18n="Shop">Add New Page</span></a></li>
						<li><a href="uploadLocationPincodePage"><i class="feather icon-user-plus"></i><span class="menu-item" data-i18n="Shop">Upload CSV</span></a></li>
						<li><a href="locationPageList"><i class="feather icon-user-plus"></i><span class="menu-item" data-i18n="Shop">List Page Details</span></a></li>
					</ul>
				</li>
			<?php } ?>
        	<?php if(in_array(74, $user_roles) || in_array(75, $user_roles) || in_array(76, $user_roles) || in_array(77, $user_roles) || in_array(78, $user_roles) || in_array(79, $user_roles) || in_array(84, $user_roles)){ ?>
				<li class=" navigation-header"><span>Lead Module</span></li>
			<?php } ?>
			<?php  if(in_array(74, $user_roles)){ 
				if($_SESSION['userDataLenstaxCrm']['user_role']!='1' && $_SESSION['userDataLenstaxCrm']['user_role']!='7')
				{
			?>
					<li class="<?php if($mainPageName=="Lead Dashboard"){echo "active";}?> nav-item"><a href="leadDashboard"><i class="feather icon-umbrella"></i><span class="menu-title" data-i18n="Email">Lead Dashboard</span></a></li>
			<?php
				}
				else
				{
			?>
					<li class="<?php if($mainPageName=="Lead Dashboard"){echo "active";}?> nav-item"><a href="leadDashboardAdmin"><i class="feather icon-umbrella"></i><span class="menu-title" data-i18n="Email">Lead Dashboard</span></a></li>
			<?php	
				}
			?>
        	<?php }?>
        	<?php  /*if(in_array(75, $user_roles) || in_array(76, $user_roles) || in_array(77, $user_roles) || in_array(78, $user_roles)){ ?>
    		<li class=" nav-item"><a href="#"><i class="feather icon-users"></i><span class="menu-title" data-i18n="Ecommerce">Manage Lead</span></a>
				<ul class="menu-content">
					<?php if(in_array(75, $user_roles)){ ?>
					<li <?php if($subPageName=="For Assign Lead"){ ?>class="active"<?php }?>><a href="assignLead"><i class="feather icon-user-plus"></i><span class="menu-item" data-i18n="Shop">For Assign Lead</span></a></li>
					<?php } ?>
					<?php if(in_array(76, $user_roles)){ ?>
					<li <?php if($subPageName=="Unassigned Lead"){ ?>class="active"<?php }?>><a href="unassignedLeadList"><i class="feather icon-user-check"></i><span class="menu-item" data-i18n="Shop">Unassigned Lead</span></a></li>
					<?php } ?>
					<?php if(in_array(77, $user_roles)){ ?>
					<li <?php if($subPageName=="Organic Lead"){ ?>class="active"<?php }?>><a href="organicLeadList"><i class="feather icon-user-minus"></i><span class="menu-item" data-i18n="Shop">Organic Lead</span></a></li>
					<?php } ?>
					<?php if(in_array(78, $user_roles)){ ?>
					<li <?php if($subPageName=="Reassign Lead"){ ?>class="active"<?php }?>><a href="reassignedLeadList"><i class="feather icon-shuffle"></i><span class="menu-item" data-i18n="Shop">Reassign Lead</span></a></li>
					<?php } ?>
				</ul>
			</li>
    		<?php }*/ ?> 
        	<?php  if(in_array(80, $user_roles) || in_array(81, $user_roles) || in_array(82, $user_roles) || in_array(83, $user_roles) || in_array(93, $user_roles)){ ?>
    		<li class=" nav-item"><a href="#"><i class="feather icon-user-check"></i><span class="menu-title" data-i18n="Ecommerce">Lead Master</span></a>
				<ul class="menu-content">
					<?php if(in_array(80, $user_roles)){ ?>
					<li <?php if($subPageName=="Sub Location"){ ?>class="active"<?php }?>><a href="subLocationMaster"><i class="feather icon-map-pin"></i><span class="menu-item" data-i18n="Shop">Sub Location</span></a></li>
					<?php } ?>
					<?php if(in_array(81, $user_roles)){ ?>
					<li <?php if($subPageName=="Nature Of Business"){ ?>class="active"<?php }?>><a href="natureOfBusinessMaster"><i class="feather icon-map-pin"></i><span class="menu-item" data-i18n="Shop">Nature Of Business</span></a></li>
					<?php } ?>
					<?php if(in_array(82, $user_roles)){ ?>
					<li <?php if($subPageName=="Lead Source"){ ?>class="active"<?php }?>><a href="leadSourceMaster"><i class="feather icon-map"></i><span class="menu-item" data-i18n="Shop">Lead Source</span></a></li>
					<?php } ?>
					<?php if(in_array(83, $user_roles)){ ?>
					<li <?php if($subPageName=="Generate Lead"){ ?>class="active"<?php }?>><a href="generateNewLead"><i class="feather icon-user-plus"></i><span class="menu-item" data-i18n="Shop">Generate Lead</span></a></li>
					<?php } ?>
					<?php if(in_array(93, $user_roles)){ ?>
					<li <?php if($subPageName=="Upload Lead"){ ?>class="active"<?php }?>><a href="assignLead"><i class="feather icon-upload"></i><span class="menu-item" data-i18n="Shop">Upload Lead</span></a></li>
					<?php } ?>
				</ul>
			</li>
    		<?php } ?> 
    		<?php  if(in_array(85, $user_roles) || in_array(86, $user_roles) || in_array(87, $user_roles) || in_array(88, $user_roles)){ ?>
    		<li class=" nav-item"><a href="#"><i class="feather icon-user-check"></i><span class="menu-title" data-i18n="Ecommerce">Lead Report</span></a>
				<ul class="menu-content">
					<?php if(in_array(85, $user_roles)){ ?>
					<li <?php if($subPageName=="Report Details"){ ?>class="active"<?php }?>><a href="leadReportDetails"><i class="feather icon-user-plus"></i><span class="menu-item" data-i18n="Shop">Report Details</span></a></li>
					<?php } ?>
					<?php if(in_array(86, $user_roles)){ ?>
					<li <?php if($subPageName=="Report Lead Wise"){ ?>class="active"<?php }?>><a href="reportLeadWise"><i class="feather icon-user-plus"></i><span class="menu-item" data-i18n="Shop">Report Lead Wise</span></a></li>
					<?php } ?>
					<?php if(in_array(87, $user_roles)){ ?>
					<li <?php if($subPageName=="Report Date Wise"){ ?>class="active"<?php }?>><a href="reportLeadDateWise"><i class="feather icon-user-plus"></i><span class="menu-item" data-i18n="Shop">Report Date Wise</span></a></li>
					<?php } ?>
					<?php if(in_array(88, $user_roles)){ ?>
					<li <?php if($subPageName=="Lead Process Log"){ ?>class="active"<?php }?>><a href="viewLeadProcessLog"><i class="feather icon-user-plus"></i><span class="menu-item" data-i18n="Shop">Lead Process Log</span></a></li>
					<?php } ?>
				</ul>
			</li>
    		<?php } ?>
            <?php if(in_array(2, $user_roles) || in_array(3, $user_roles) || in_array(5, $user_roles) || in_array(6, $user_roles) || in_array(8, $user_roles) || in_array(9, $user_roles) || in_array(10, $user_roles) || in_array(12, $user_roles) || in_array(13, $user_roles) || in_array(15, $user_roles) || in_array(16, $user_roles) || in_array(18, $user_roles) || in_array(19, $user_roles) || in_array(21, $user_roles) || in_array(23, $user_roles) || in_array(24, $user_roles) || in_array(26, $user_roles) || in_array(27, $user_roles) || in_array(29, $user_roles) || in_array(30, $user_roles)){ ?> 
            	<li class=" navigation-header"><span>Master</span></li>
            	<?php  if(in_array(2, $user_roles) || in_array(3, $user_roles)){ ?>
        		<li class=" nav-item"><a href="#"><i class="feather icon-package"></i><span class="menu-title" data-i18n="Ecommerce">Product Master</span></a>
					<ul class="menu-content">
						<?php if(in_array(2, $user_roles)){ ?>
						<li <?php if($subPageName=="Product Group Management"){ ?>class="active"<?php }?>><a href="productGroupMaster"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Product Group Mgt.</span></a></li>
						<?php } ?>
						<?php if(in_array(3, $user_roles)){ ?>
						<li <?php if($subPageName=="Product Management"){ ?>class="active"<?php }?>><a href="productMaster"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Product Mgt.</span></a></li>
						<?php } ?>
					</ul>
				</li>
        		<?php }?> 
        		<?php  if(in_array(5, $user_roles) || in_array(6, $user_roles)){ ?>
        		<li class=" nav-item"><a href="#"><i class="feather icon-activity"></i><span class="menu-title" data-i18n="Ecommerce">Service Master</span></a>
					<ul class="menu-content">
						<?php if(in_array(5, $user_roles)){ ?>
						<li <?php if($subPageName=="Service Group Management"){ ?>class="active"<?php }?>><a href="serviceGroupMaster"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Service Group Mgt.</span></a></li>
						<?php } ?>
						<?php if(in_array(6, $user_roles)){ ?>
						<li <?php if($subPageName=="Service Management"){ ?>class="active"<?php }?>><a href="serviceMaster"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Service Mgt.</span></a></li>
						<?php } ?>
					</ul>
				</li>
        		<?php }?>
        		<?php  if(in_array(8, $user_roles) || in_array(10, $user_roles)){ ?>
        		<li class=" nav-item"><a href="#"><i class="feather icon-users"></i><span class="menu-title" data-i18n="Ecommerce">Designation Master</span></a>
					<ul class="menu-content">
						<?php if(in_array(8, $user_roles)){ ?>
						<li <?php if($subPageName=="Designation Management"){ ?>class="active"<?php }?>><a href="designationManagement"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Designation Management</span></a></li>
						<?php } ?>
						<?php if(in_array(10, $user_roles)){ ?>
						<li <?php if($subPageName=="Edit Permission"){ ?>class="active"<?php }?>><a href="roleManagement"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">Edit Permission</span></a></li>
						<?php } ?>
					</ul>
				</li> 
        		<?php }?> 
        		<?php  if(in_array(12, $user_roles) || in_array(13, $user_roles)){ ?>
        		<li class=" nav-item"><a href="#"><i class="feather icon-user"></i><span class="menu-title" data-i18n="Ecommerce">Employee Master</span></a>
					<ul class="menu-content">
						<?php if(in_array(12, $user_roles)){ ?>
						<li <?php if($subPageName=="Add Employee"){ ?>class="active"<?php }?>><a href="addEmployee"><i class="feather icon-user-plus"></i><span class="menu-item" data-i18n="Shop">Add Employee</span></a></li>
						<?php } ?>
						<li <?php if($subPageName=="List Employee"){ ?>class="active"<?php }?>><a href="listEmployee"><i class="feather icon-user-check"></i><span class="menu-item" data-i18n="Shop">List Employee</span></a></li>
					</ul>
				</li>
        		<?php }?>
        		<?php  if(in_array(15, $user_roles) || in_array(16, $user_roles)){ ?> 
        		<li class=" nav-item"><a href="#"><i class="feather icon-user"></i><span class="menu-title" data-i18n="Ecommerce">Customer Master</span></a>
					<ul class="menu-content">
						<?php if(in_array(15, $user_roles)){ ?> 
						<li <?php if($subPageName=="Add Customer"){ ?>class="active"<?php }?>><a href="addCustomer"><i class="feather icon-user-plus"></i><span class="menu-item" data-i18n="Shop">Add Customer</span></a></li>
						<?php } ?>
						<li <?php if($subPageName=="List Customer"){ ?>class="active"<?php }?>><a href="listCustomer"><i class="feather icon-user-check"></i><span class="menu-item" data-i18n="Shop">List Customer</span></a></li>
					</ul>
				</li>
        		<?php }?> 
        		<?php  if(in_array(18, $user_roles) || in_array(19, $user_roles) || in_array(62, $user_roles)){ ?>
        		<li class=" nav-item"><a href="#"><i class="feather icon-award"></i><span class="menu-title" data-i18n="Ecommerce">Organization Master</span></a>
					<ul class="menu-content">
						<?php if(in_array(18, $user_roles)){ ?>
						<li <?php if($subPageName=="Add Organization"){ ?>class="active"<?php }?>><a href="addOrganization"><i class="feather icon-file-plus"></i><span class="menu-item" data-i18n="Shop">Add Organization</span></a></li>
						<?php } ?>
						<li <?php if($subPageName=="List Organization"){ ?>class="active"<?php }?>><a href="listOrganization"><i class="feather icon-file-minus"></i><span class="menu-item" data-i18n="Shop">List Organization</span></a></li>
						<?php if(in_array(62, $user_roles)){ ?>
						<li <?php if($subPageName=="Inactive Organization"){ ?>class="active"<?php }?>><a href="inactiveOrganization"><i class="feather icon-file-plus"></i><span class="menu-item" data-i18n="Shop">Inactive Organization</span></a></li>
						<?php } ?>
					</ul>
				</li>
        		<?php }?> 
        		<?php  if(in_array(23, $user_roles) || in_array(24, $user_roles)){ ?> 
        		<li class="<?php if($mainPageName=="Item Management"){echo "active";}?> nav-item"><a href="itemManagement"><i class="feather icon-shopping-cart"></i><span class="menu-title" data-i18n="Email">Item Management</span></a></li>
            	<?php }?>
        		<?php  if(in_array(29, $user_roles) || in_array(30, $user_roles)){ ?>
        		<li class=" nav-item"><a href="#"><i class="feather icon-navigation"></i><span class="menu-title" data-i18n="Ecommerce">State District Master</span></a>
					<ul class="menu-content">
						<?php if(in_array(29, $user_roles)){ ?>
						<li <?php if($subPageName=="State Management"){ ?>class="active"<?php }?>><a href="stateManagement"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">State Management</span></a></li>
						<?php } ?>
						<?php if(in_array(30, $user_roles)){ ?>
						<li <?php if($subPageName=="District Management"){ ?>class="active"<?php }?>><a href="districtManagement"><i class="feather icon-circle"></i><span class="menu-item" data-i18n="Shop">District Management</span></a></li>
						<?php } ?>
					</ul>
				</li>
        		<?php }?>
            <?php }?>
            <?php if(in_array(96, $user_roles) || in_array(99, $user_roles)){ ?> 
            	<li class=" navigation-header"><span>App Management</span></li>
            	<?php  if(in_array(95, $user_roles) || in_array(96, $user_roles)){ ?>
        		<li class="<?php if($mainPageName=="Notice Management"){echo "active";}?> nav-item"><a href="noticeManagement"><i class="feather icon-aperture"></i><span class="menu-title" data-i18n="Email">Notice Management</span></a></li>
            	<?php }?>
            	<?php  if(in_array(98, $user_roles) || in_array(99, $user_roles)){ ?>
        		<li class="<?php if($mainPageName=="Advertisement Management"){echo "active";}?> nav-item"><a href="advertisementManagement"><i class="feather icon-image"></i><span class="menu-title" data-i18n="Email">Image Management</span></a></li>
            	<?php }?>
    		<?php }?>
            </ul>
        </div>
    </div>