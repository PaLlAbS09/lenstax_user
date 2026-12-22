	<!-- BEGIN: Header-->
    <nav class="header-navbar navbar-expand-lg navbar navbar-with-menu floating-nav navbar-light navbar-shadow">
        <div class="navbar-wrapper">
            <div class="navbar-container content"> 
                <div class="navbar-collapse" id="navbar-mobile">
                    <div class="mr-auto float-left bookmark-wrapper d-flex align-items-center">
                        <ul class="nav navbar-nav">
                            <li class="nav-item mobile-menu d-xl-none mr-auto"><a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i class="ficon feather icon-menu"></i></a></li>
                        </ul>
                        <ul class="nav navbar-nav bookmark-icons">
                            <li class="nav-item d-none d-lg-block"><a class="nav-link" href="leadDashboard" data-toggle="tooltip" data-placement="top" title="Lead Dashboard"><i class="ficon feather icon-umbrella primary"></i></a></li>
                            <li class="nav-item d-none d-lg-block"><a class="nav-link" href="myOrganization" data-toggle="tooltip" data-placement="top" title="My Organization"><i class="ficon feather icon-airplay warning"></i></a></li>
                            <li class="nav-item d-none d-lg-block"><a class="nav-link" href="cashReceived" data-toggle="tooltip" data-placement="top" title="Cash Receive"><i class="ficon feather icon-log-in success"></i></a></li>
                            <li class="nav-item d-none d-lg-block"><a class="nav-link" href="cashPaymentExpense" data-toggle="tooltip" data-placement="top" title="Cash Payment"><i class="ficon feather icon-log-out danger"></i></a></li>
                        </ul>
                    </div>
                    <ul class="nav navbar-nav float-right"> 
                        <li class="nav-item d-none d-lg-block"><a class="nav-link nav-link-expand"><i class="ficon feather icon-maximize"></i></a></li>
                        <?php 
                            $countNewMessageHeaderNo = mysqli_num_rows(mysqli_query($conn,"select * from organization_hot_link_details where assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and status='1' and assign_date='".date("Y-m-d")."' order by id desc"));
                        ?>
                        <li class="dropdown dropdown-notification nav-item"><a class="nav-link nav-link-label" href="#" data-toggle="dropdown"><i class="ficon feather icon-bell"></i><span class="badge badge-pill badge-primary badge-up"><?php echo $countNewMessageHeaderNo;?></span></a>
                            <ul class="dropdown-menu dropdown-menu-media dropdown-menu-right">
                                <li class="dropdown-menu-header">
                                    <div class="dropdown-header m-0 p-2">
                                        <h3 class="white"><?php echo $countNewMessageHeaderNo;?> New</h3><span class="notification-title"> Notifications</span>
                                    </div>
                                </li>
                                <?php
                                    $selectHeaderNotification = mysqli_query($conn,"select * from organization_hot_link_details where assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and status='1' and assign_date='".date("Y-m-d")."' order by id desc");
                                    while($rowHeaderNotification = mysqli_fetch_array($selectHeaderNotification))
                                    {
                                        $selectOrganizationHeaderNotification = mysqli_query($conn,"select * from organization_master where organization_id='".$rowHeaderNotification['organization_id']."'");
                                        $rowOrganizationHeaderNotification = mysqli_fetch_array($selectOrganizationHeaderNotification);
                                ?>
                                <li class="scrollable-container media-list">
                                    <a class="d-flex justify-content-between" href="listNotification">
                                        <div class="media d-flex align-items-start">
                                            <div class="media-left"><i class="feather icon-alert-triangle font-medium-5 danger"></i></div>
                                            <div class="media-body">
                                                <h6 class="danger media-heading"><?php echo $rowOrganizationHeaderNotification['organization_name'];?></h6>
                                                <small class="notification-text"> <?php echo $rowHeaderNotification['instruction_details'];?></small>
                                            </div>
                                            <small>
                                                <time class="media-meta" datetime="2015-06-11T18:29:20+08:00"><?php echo $rowHeaderNotification['dead_line_date'];?></time>
                                            </small>
                                        </div>
                                    </a>
                                </li>
                                <?php 
                                    }
                                ?>
                            </ul>
                        </li> 
                        <!-- <li class="nav-item nav-search"><a class="nav-link nav-link-search"><i class="ficon feather icon-search"></i></a>
                            <div class="search-input">
                                <div class="search-input-icon"><i class="feather icon-search primary"></i></div>
                                <input class="input" type="text" placeholder="Search..." tabindex="-1" data-search="template-list">
                                <div class="search-input-close"><i class="feather icon-x"></i></div>
                                <ul class="search-list search-list-main"></ul>
                            </div>
                        </li>
                        <?php 
                            $countNewMessageHeader = mysqli_query($conn,"select * from push_notification_user_status where read_status='0' and notify_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
                            $countNewMessageHeaderNo = mysqli_num_rows($countNewMessageHeader);
                        ?>
                        <li class="dropdown dropdown-notification nav-item"><a class="nav-link nav-link-label" href="#" data-toggle="dropdown"><i class="ficon feather icon-bell"></i><span class="badge badge-pill badge-primary badge-up"><?php echo $countNewMessageHeaderNo;?></span></a>
                            <ul class="dropdown-menu dropdown-menu-media dropdown-menu-right">
                                <li class="dropdown-menu-header">
                                    <div class="dropdown-header m-0 p-2">
                                        <h3 class="white"><?php echo $countNewMessageHeaderNo;?> New</h3><span class="notification-title"> Notifications</span>
                                    </div>
                                </li>
                                <?php
                                    $selectHeaderNotification = mysqli_query($conn,"select push_notification_details.notification_date_time,push_notification_details.notification_title from push_notification_details join push_notification_user_status on push_notification_details.notification_id=push_notification_user_status.notification_id where push_notification_user_status.notify_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and push_notification_details.status='1'");
                                    while($rowHeaderNotification = mysqli_fetch_array($selectHeaderNotification))
                                    {
                                ?>
                                <li class="scrollable-container media-list">
                                    <a class="d-flex justify-content-between" href="listNotification">
                                        <div class="media d-flex align-items-start">
                                            <div class="media-left"><i class="feather icon-alert-triangle font-medium-5 primary"></i></div>
                                            <div class="media-body">
                                                <h6 class="primary media-heading">You have new notification!</h6>
                                                <small class="notification-text"> <?php echo $rowHeaderNotification['notification_title'];?></small> 
                                            </div>
                                            <small>
                                                <time class="media-meta" datetime="2015-06-11T18:29:20+08:00"><?php echo $rowHeaderNotification['notification_date_time'];?></time>
                                            </small>
                                        </div>
                                    </a>
                                </li>
                                <?php 
                                    }
                                ?>
                                <li class="dropdown-menu-footer"><a class="dropdown-item p-1 text-center" href="listNotification">Read all notifications</a></li>
                            </ul>
                        </li> -->
                        <li class="dropdown dropdown-user nav-item">
							<a class="dropdown-toggle nav-link dropdown-user-link" href="#" data-toggle="dropdown">
                                <div class="user-nav d-sm-flex d-none">
									<span class="user-name text-bold-600"><?php echo $_SESSION['userDataLenstaxCrm']['user_full_name']; ?></span>
									<span class="user-status">Online</span>
								</div>
								<?php 
									$selectUserProfilePic = mysqli_query($conn,"select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
									$rowUserProfilePic = mysqli_fetch_array($selectUserProfilePic);
									
									if($rowUserProfilePic['image_file']=="")
									{
								?>
								<span><img class="round" src="../../../app-assets/images/portrait/small/avatar-s-11.jpg" alt="avatar" height="40" width="40"></span>
								<?php 
									}
									else
									{
								?>
								<span><img class="round" src="userImage/<?php echo $rowUserProfilePic['image_file'];?>" alt="avatar" height="40" width="40"></span>
								<?php
									}
								?>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right">
								<a class="dropdown-item" href="updateProfileDetails?id=<?php echo $function->dataEncryption($_SESSION['userDataLenstaxCrm']['user_id']); ?>"><i class="feather icon-user"></i> Edit Profile</a>
								<a class="dropdown-item" href="myOrganization"><i class="feather icon-check-square"></i> My Organization</a>
                            <?php
                                if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7")
                                {
                            ?>
								<a class="dropdown-item" href="design/a/b/dashboard-ecommerce.html" target="_blank"><i class="feather icon-file"></i> CRM Design</a>
                            <?php
                                }
                            ?>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item" href="logout"><i class="feather icon-power"></i> Logout</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    <ul class="main-search-list-defaultlist d-none">
        <li class="d-flex align-items-center"><a class="pb-25" href="#">
                <h6 class="text-primary mb-0">Files</h6>
            </a></li>
        <li class="auto-suggestion d-flex align-items-center cursor-pointer"><a class="d-flex align-items-center justify-content-between w-100" href="#">
                <div class="d-flex">
                    <div class="mr-50"><img src="../../../app-assets/images/icons/xls.png" alt="png" height="32"></div>
                    <div class="search-data">
                        <p class="search-data-title mb-0">Two new item submitted</p><small class="text-muted">Marketing Manager</small>
                    </div>
                </div><small class="search-data-size mr-50 text-muted">&apos;17kb</small>
            </a></li>
        <li class="auto-suggestion d-flex align-items-center cursor-pointer"><a class="d-flex align-items-center justify-content-between w-100" href="#">
                <div class="d-flex">
                    <div class="mr-50"><img src="../../../app-assets/images/icons/jpg.png" alt="png" height="32"></div>
                    <div class="search-data">
                        <p class="search-data-title mb-0">52 JPG file Generated</p><small class="text-muted">FontEnd Developer</small>
                    </div>
                </div><small class="search-data-size mr-50 text-muted">&apos;11kb</small>
            </a></li>
        <li class="auto-suggestion d-flex align-items-center cursor-pointer"><a class="d-flex align-items-center justify-content-between w-100" href="#">
                <div class="d-flex">
                    <div class="mr-50"><img src="../../../app-assets/images/icons/pdf.png" alt="png" height="32"></div>
                    <div class="search-data">
                        <p class="search-data-title mb-0">25 PDF File Uploaded</p><small class="text-muted">Digital Marketing Manager</small>
                    </div>
                </div><small class="search-data-size mr-50 text-muted">&apos;150kb</small>
            </a></li>
        <li class="auto-suggestion d-flex align-items-center cursor-pointer"><a class="d-flex align-items-center justify-content-between w-100" href="#">
                <div class="d-flex">
                    <div class="mr-50"><img src="../../../app-assets/images/icons/doc.png" alt="png" height="32"></div>
                    <div class="search-data">
                        <p class="search-data-title mb-0">Anna_Strong.doc</p><small class="text-muted">Web Designer</small>
                    </div>
                </div><small class="search-data-size mr-50 text-muted">&apos;256kb</small>
            </a></li>
        <li class="d-flex align-items-center"><a class="pb-25" href="#">
                <h6 class="text-primary mb-0">Members</h6>
            </a></li>
        <li class="auto-suggestion d-flex align-items-center cursor-pointer"><a class="d-flex align-items-center justify-content-between py-50 w-100" href="#">
                <div class="d-flex align-items-center">
                    <div class="avatar mr-50"><img src="../../../app-assets/images/portrait/small/avatar-s-8.jpg" alt="png" height="32"></div>
                    <div class="search-data">
                        <p class="search-data-title mb-0">John Doe</p><small class="text-muted">UI designer</small>
                    </div>
                </div>
            </a></li>
        <li class="auto-suggestion d-flex align-items-center cursor-pointer"><a class="d-flex align-items-center justify-content-between py-50 w-100" href="#">
                <div class="d-flex align-items-center">
                    <div class="avatar mr-50"><img src="../../../app-assets/images/portrait/small/avatar-s-1.jpg" alt="png" height="32"></div>
                    <div class="search-data">
                        <p class="search-data-title mb-0">Michal Clark</p><small class="text-muted">FontEnd Developer</small>
                    </div>
                </div>
            </a></li>
        <li class="auto-suggestion d-flex align-items-center cursor-pointer"><a class="d-flex align-items-center justify-content-between py-50 w-100" href="#">
                <div class="d-flex align-items-center">
                    <div class="avatar mr-50"><img src="../../../app-assets/images/portrait/small/avatar-s-14.jpg" alt="png" height="32"></div>
                    <div class="search-data">
                        <p class="search-data-title mb-0">Milena Gibson</p><small class="text-muted">Digital Marketing Manager</small>
                    </div>
                </div>
            </a></li>
        <li class="auto-suggestion d-flex align-items-center cursor-pointer"><a class="d-flex align-items-center justify-content-between py-50 w-100" href="#">
                <div class="d-flex align-items-center">
                    <div class="avatar mr-50"><img src="../../../app-assets/images/portrait/small/avatar-s-6.jpg" alt="png" height="32"></div>
                    <div class="search-data">
                        <p class="search-data-title mb-0">Anna Strong</p><small class="text-muted">Web Designer</small>
                    </div>
                </div>
            </a></li>
    </ul>
    <ul class="main-search-list-defaultlist-other-list d-none">
        <li class="auto-suggestion d-flex align-items-center justify-content-between cursor-pointer"><a class="d-flex align-items-center justify-content-between w-100 py-50">
                <div class="d-flex justify-content-start"><span class="mr-75 feather icon-alert-circle"></span><span>No results found.</span></div>
            </a></li>
    </ul>
    <!-- END: Header-->