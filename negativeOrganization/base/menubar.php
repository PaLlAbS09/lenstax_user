	<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
        <div class="navbar-header">
            <ul class="nav navbar-nav flex-row">
                <li class="nav-item mr-auto"><a class="navbar-brand" href="https://system.lenstax.com/">   
                        <h2 class="brand-text mb-0">Lenstax CRM</h2> 
                    </a></li>
                <li class="nav-item nav-toggle"><a class="nav-link modern-nav-toggle pr-0" data-toggle="collapse"><i class="feather icon-x d-block d-xl-none font-medium-4 primary toggle-icon"></i><i class="toggle-icon feather icon-disc font-medium-4 d-none d-xl-block collapse-toggle-icon primary" data-ticon="icon-disc"></i></a></li>
            </ul>
        </div> 
        <div class="shadow-bottom"></div>  
        <div class="main-menu-content">
            <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
                <li class="<?php if($mainPageName=="Dashboard"){echo "active";}?> nav-item"><a href="index"><i class="feather icon-airplay"></i><span class="menu-title" data-i18n="Email">Dashboard</span></a></li>
                <li class="<?php if($mainPageName=="Negative Organization List"){echo "active";}?> nav-item"><a href="organizationDMList"><i class="feather icon-home"></i><span class="menu-title" data-i18n="Email">Negative Org. List</span></a></li>
                <li class="nav-item"><a href="https://system.lenstax.com/crmAgentCrmBridge?username=<?php echo $function->dataEncryption($_SESSION['userDataLenstaxCrm']['user_id']);?>" target="_blank"><i class="feather icon-user"></i><span class="menu-title" data-i18n="Email">CRM</span></a></li>
                <li class="nav-item"><a href="https://agentsystem.lenstax.com/crmAgentCrmBridge?username=<?php echo $function->dataEncryption($_SESSION['userDataLenstaxCrm']['user_id']);?>" target="_blank"><i class="feather icon-user"></i><span class="menu-title" data-i18n="Email">Agent CRM</span></a></li>
            <?php if(in_array(32, $user_roles) || in_array(33, $user_roles) || in_array(34, $user_roles) || in_array(36, $user_roles) || in_array(37, $user_roles) || in_array(38, $user_roles) || in_array(40, $user_roles) || in_array(41, $user_roles) || in_array(42, $user_roles) || in_array(44, $user_roles) || in_array(45, $user_roles) || in_array(46, $user_roles)){ ?> 
                <li class=" navigation-header"><span>Manage Negative Org.</span></li>
            	<?php  if(in_array(32, $user_roles) || in_array(33, $user_roles) || in_array(34, $user_roles)){ ?> 
        		<li class="<?php if($mainPageName=="Manage Negative Organization"){echo "active";}?> nav-item"><a href="organizationOption"><i class="feather icon-airplay"></i><span class="menu-title" data-i18n="Email">Manage Organization</span></a></li> 
        		<?php }?>
        	<?php }?>
            </ul>
        </div>
    </div>