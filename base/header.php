<script>
    if (localStorage.getItem('glassDarkMode') === 'enabled') {
        document.body.classList.add('glass-dark-mode');
    }
</script>
<!-- BEGIN: Header-->
<nav class="header-navbar navbar-expand-lg navbar navbar-with-menu floating-nav navbar-light navbar-shadow">
    <div class="navbar-wrapper">
        <div class="navbar-container content">
            <div class="navbar-collapse" id="navbar-mobile">
                <div class="mr-auto float-left bookmark-wrapper d-flex align-items-center">
                    <ul class="nav navbar-nav">
                        <li class="nav-item mobile-menu d-xl-none mr-auto"><a
                                class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i
                                    class="ficon feather icon-menu"></i></a></li>
                    </ul>
                    <ul class="nav navbar-nav bookmark-icons">
                        <li class="nav-item d-none d-lg-block"><a class="nav-link" href="leadDashboard"
                                data-toggle="tooltip" data-placement="top" title="Lead Dashboard"><i
                                    class="ficon feather icon-umbrella primary"></i></a></li>
                        <li class="nav-item d-none d-lg-block"><a class="nav-link" href="myOrganization"
                                data-toggle="tooltip" data-placement="top" title="My Organization"><i
                                    class="ficon feather icon-airplay warning"></i></a></li>
                        <li class="nav-item d-none d-lg-block"><a class="nav-link" href="cashReceived"
                                data-toggle="tooltip" data-placement="top" title="Cash Receive"><i
                                    class="ficon feather icon-check-circle success"></i></a></li>
                        <li class="nav-item d-none d-lg-block"><a class="nav-link" href="cashPaymentExpense"
                                data-toggle="tooltip" data-placement="top" title="Cash Payment"><i
                                    class="ficon feather icon-arrow-down-circle danger"></i></a></li>
                    </ul>
                </div>
                <ul class="nav navbar-nav float-right">
                    
                    <!-- Mobile Performance Icon -->
                    <li class="nav-item d-xl-none performance-bouncy-item"><a class="nav-link performance-mobile-link" href="#" data-toggle="modal" data-target="#attendanceModal" title="View Attendance" style="padding: 10px;">
                        <i class="ficon feather icon-activity"></i><span class="performance-label">Performance</span>
                    </a></li>
                    
                    <!-- Attendance Info -->
                    <?php
                    if ($_SESSION['userDataLenstaxCrm']['user_id'] != 1000001) {
                        $attQuery = mysqli_query($conn, "select * from master_attendance_punch_details where employee_id='".$_SESSION['userDataLenstaxCrm']['user_id']."' and fetched_date='".date("d/m/Y")."'");
                        $attendanceFound = false;
                        if ($attQuery && mysqli_num_rows($attQuery) > 0) {
                            $attRow = mysqli_fetch_array($attQuery);
                            if (!empty($attRow['in_time'])) {
                                $attendanceFound = true;
                                $inTimeTimestamp = strtotime($attRow['in_time']);
                                $limitTimeStart = strtotime(date("Y-m-d") . " 10:59:00");
                                $limitTimeEnd = strtotime(date("Y-m-d") . " 11:59:00");
                                $workHours = ($inTimeTimestamp > $limitTimeStart && $inTimeTimestamp <= $limitTimeEnd) ? 9 : 8;
                                $expectedOutTimestamp = $inTimeTimestamp + ($workHours * 3600);

                                $inactiveStart = $attRow['inactive_start_time'] ?? '';
                                $inactiveEnd = $attRow['inactive_end_time'] ?? '';
                                if (!empty($inactiveStart) && !empty($inactiveEnd)) {
                                    $inactStartTs = strtotime($inactiveStart);
                                    $inactEndTs = strtotime($inactiveEnd);
                                    $inactiveDiff = $inactEndTs - $inactStartTs;
                                    if ($inactiveDiff < 0) $inactiveDiff += 24 * 3600;
                                    $expectedOutTimestamp += $inactiveDiff;
                                }

                                $outTimeTimestamp = (!empty($attRow['out_time']) && $attRow['out_time'] != '00:00:00') ? strtotime($attRow['out_time']) : 0;
                                $outTime = strtotime($attRow['out_time']);
                                ?>
                                <li class="nav-item d-none d-lg-flex align-items-center" id="attendance-present-block">
                                    <div class="datetime-display">
                                        <span class="time" data-toggle="tooltip" title="In Time"><i class="ficon feather icon-log-in icon success"></i><?php echo date("h:i A", $inTimeTimestamp); ?></span>
                                        <?php if (!empty($inactiveStart)) { ?>
                                        <span class="time" data-toggle="tooltip" title="Inactive Start"><i class="fa-solid fa-mug-hot icon warning"></i><?php echo date("h:i A", strtotime($inactiveStart)); ?></span>
                                        <?php } ?>
                                        <?php if (!empty($inactiveEnd)) { ?>
                                        <span class="time" data-toggle="tooltip" title="Inactive End"><i class="fa-solid fa-briefcase icon success"></i><?php echo date("h:i A", strtotime($inactiveEnd)); ?></span>
                                        <?php } ?>
                                        <?php if(empty($outTime)){?>
                                        <span class="time" data-toggle="tooltip" title="Expected Out Time"><i class="ficon feather icon-log-out icon danger"></i><?php echo date("h:i A", $expectedOutTimestamp); ?></span>
                                        <?php } else {?>
                                        <span class="time" data-toggle="tooltip" title="Out Time"><i class="ficon feather icon-log-out icon danger"></i><?php echo date("h:i A", $outTime) ?></span>
                                        <?php } ?>
                                        <?php if ($outTimeTimestamp > 0) { 
                                            if ($outTimeTimestamp > $expectedOutTimestamp) {
                                                $diff = $outTimeTimestamp - $expectedOutTimestamp;
                                                $h = floor($diff / 3600);
                                                $m = floor(($diff % 3600) / 60);
                                                $s = $diff % 60;
                                                $timeString = sprintf('%02d:%02d:%02d', $h, $m, $s);
                                                echo '<span class="time"><i class="feather icon-check-circle icon success"></i><span class="success font-weight-bold">Overtime: ' . $timeString . '</span></span>';
                                            } else if($outTimeTimestamp == $expectedOutTimestamp) {
                                                echo '<span class="time"><i class="feather icon-check-circle icon success"></i><span class="success font-weight-bold">Shift Ended</span></span>';
                                            }
                                            else
                                                {
                                                    $diff = $expectedOutTimestamp - $outTimeTimestamp;
                                                    $h = floor($diff / 3600);
                                                    $m = floor(($diff % 3600) / 60);
                                                    $s = $diff % 60;
                                                    $timeString = sprintf('%02d:%02d:%02d', $h, $m, $s);
                                                    echo '<span class="time"><i class="feather icon-check-circle icon danger"></i><span class="danger font-weight-bold">Absent For: ' . $timeString . '</span></span>';}
                                        } else { ?>
                                            <?php if (!empty($inactiveStart) && empty($inactiveEnd)) { ?>
                                            <span class="time on-break-indicator" data-toggle="tooltip" title="Currently on Break"><i class="fa-solid fa-mug-hot icon warning"></i><span class="warning font-weight-bold">On Break</span></span>
                                            <?php } else { ?>
                                            <span class="time" id="work-timer" data-endtime="<?php echo $expectedOutTimestamp; ?>"></span>
                                            <?php } ?>
                                        <?php } ?>
                                    </div>
                                </li>
                                <?php
                            }
                        }

                        if (!$attendanceFound) {
                            ?>
                            <li class="nav-item d-none d-lg-flex align-items-center" id="attendance-absent-block">
                                <div class="datetime-display">
                                    <span class="time" data-toggle="tooltip" title="Attendance Status"><i class="feather icon-x-circle icon danger"></i><span class="danger font-weight-bold">Absent</span></span>
                                </div>
                            </li>
                            <?php
                        }
                    }
                    ?>
                    <!-- Date and Time Display -->
                    <li class="nav-item d-none d-lg-flex align-items-center">
                        <div class="datetime-display">
                            <span class="date"><i class="feather icon-calendar icon"></i><span id="current-date"></span></span>
                            <span class="time"><i class="feather icon-clock icon"></i><span id="current-time"></span></span>
                        </div>
                    </li>
                    <!-- Dark Mode Toggle -->
                    <li class="nav-item position-relative">
                        <a class="nav-link" id="glassModeToggle" href="javascript:void(0);">
                            <i class="ficon feather icon-moon" id="glassModeIcon"></i>
                            <span id="themeTooltip" class="theme-tooltip">Change to Dark</span>
                        </a>
                    </li>
                    <!-- / Dark Mode Toggle -->
                    <li class="nav-item d-none d-lg-block"><a class="nav-link nav-link-expand"><i
                                class="ficon feather icon-maximize"></i></a></li>
                    <?php
                    $countNewMessageHeaderNo = mysqli_num_rows(mysqli_query($conn, "select * from organization_hot_link_details where assign_to='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' and status='1' and assign_date='" . date("Y-m-d") . "' order by id desc"));
                    ?>
                    <li class="dropdown dropdown-notification nav-item"><a class="nav-link nav-link-label" href="#"
                            data-toggle="dropdown"><i class="ficon feather icon-bell"></i><span
                                class="badge badge-pill badge-primary badge-up"><?php echo $countNewMessageHeaderNo; ?></span></a>
                        <ul class="dropdown-menu dropdown-menu-media dropdown-menu-right">
                            <li class="dropdown-menu-header">
                                <div class="dropdown-header m-0 p-2">
                                    <h3 class="white"><?php echo $countNewMessageHeaderNo; ?> New</h3><span
                                        class="notification-title"> Notifications</span>
                                </div>
                            </li>
                            <?php
                            $selectHeaderNotification = mysqli_query($conn, "select * from organization_hot_link_details where assign_to='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' and status='1' and assign_date='" . date("Y-m-d") . "' order by id desc");
                            while ($rowHeaderNotification = mysqli_fetch_array($selectHeaderNotification)) {
                                $selectOrganizationHeaderNotification = mysqli_query($conn, "select * from organization_master where organization_id='" . $rowHeaderNotification['organization_id'] . "'");
                                $rowOrganizationHeaderNotification = mysqli_fetch_array($selectOrganizationHeaderNotification);
                                ?>
                                <li class="scrollable-container media-list">
                                    <a class="d-flex justify-content-between" href="listNotification">
                                        <div class="media d-flex align-items-start">
                                            <div class="media-left"><i
                                                    class="feather icon-alert-triangle font-medium-5 danger"></i></div>
                                            <div class="media-body">
                                                <h6 class="danger media-heading">
                                                    <?php echo $rowOrganizationHeaderNotification['organization_name']; ?>
                                                </h6>
                                                <small class="notification-text">
                                                    <?php echo $rowHeaderNotification['instruction_details']; ?></small>
                                            </div>
                                            <small>
                                                <time class="media-meta"
                                                    datetime="2015-06-11T18:29:20+08:00"><?php echo $rowHeaderNotification['dead_line_date']; ?></time>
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
                        $countNewMessageHeader = mysqli_query($conn, "select * from push_notification_user_status where read_status='0' and notify_to='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'");
                        $countNewMessageHeaderNo = mysqli_num_rows($countNewMessageHeader);
                        ?>
                        <li class="dropdown dropdown-notification nav-item"><a class="nav-link nav-link-label" href="#" data-toggle="dropdown"><i class="ficon feather icon-bell"></i><span class="badge badge-pill badge-primary badge-up"><?php echo $countNewMessageHeaderNo; ?></span></a>
                            <ul class="dropdown-menu dropdown-menu-media dropdown-menu-right">
                                <li class="dropdown-menu-header">
                                    <div class="dropdown-header m-0 p-2">
                                        <h3 class="white"><?php echo $countNewMessageHeaderNo; ?> New</h3><span class="notification-title"> Notifications</span>
                                    </div>
                                </li>
                                <?php
                                $selectHeaderNotification = mysqli_query($conn, "select push_notification_details.notification_date_time,push_notification_details.notification_title from push_notification_details join push_notification_user_status on push_notification_details.notification_id=push_notification_user_status.notification_id where push_notification_user_status.notify_to='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' and push_notification_details.status='1'");
                                while ($rowHeaderNotification = mysqli_fetch_array($selectHeaderNotification)) {
                                    ?>
                                <li class="scrollable-container media-list">
                                    <a class="d-flex justify-content-between" href="listNotification">
                                        <div class="media d-flex align-items-start">
                                            <div class="media-left"><i class="feather icon-alert-triangle font-medium-5 primary"></i></div>
                                            <div class="media-body">
                                                <h6 class="primary media-heading">You have new notification!</h6>
                                                <small class="notification-text"> <?php echo $rowHeaderNotification['notification_title']; ?></small> 
                                            </div>
                                            <small>
                                                <time class="media-meta" datetime="2015-06-11T18:29:20+08:00"><?php echo $rowHeaderNotification['notification_date_time']; ?></time>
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
                                <span
                                    class="user-name text-bold-600"><?php echo $_SESSION['userDataLenstaxCrm']['user_full_name']; ?></span>
                                <span class="user-status">Online</span>
                            </div>
                            <?php
                            $selectUserProfilePic = mysqli_query($conn, "select * from user_table where user_id='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'");
                            $rowUserProfilePic = mysqli_fetch_array($selectUserProfilePic);

                            if ($rowUserProfilePic['image_file'] == "") {
                                ?>
                                <span><img class="round" src="../../../app-assets/images/portrait/small/avatar-s-11.jpg"
                                        alt="avatar" height="40" width="40"></span>
                                <?php
                            } else {
                                ?>
                                <span><img class="round" src="userImage/<?php echo $rowUserProfilePic['image_file']; ?>"
                                        alt="avatar" height="40" width="40"></span>
                                <?php
                            }
                            ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item"
                                href="updateProfileDetails?id=<?php echo $function->dataEncryption($_SESSION['userDataLenstaxCrm']['user_id']); ?>"><i
                                    class="feather icon-user"></i> Edit Profile</a>
                            <a class="dropdown-item" href="myOrganization"><i class="feather icon-check-square"></i> My
                                Organization</a>
                            <?php
                            if ($_SESSION['userDataLenstaxCrm']['user_role'] == "1" || $_SESSION['userDataLenstaxCrm']['user_role'] == "7") {
                                ?>
                                <a class="dropdown-item" href="design/a/b/dashboard-ecommerce.html" target="_blank"><i
                                        class="feather icon-file"></i> CRM Design</a>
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
<!-- Attendance Modal -->
<div class="modal fade" id="attendanceModal" tabindex="-1" role="dialog" aria-labelledby="attendanceModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="attendanceModalLabel">Today's Attendance</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <!-- Content will be injected here by JavaScript -->
      </div>
    </div>
  </div>
</div>
<ul class="main-search-list-defaultlist d-none">
    <li class="d-flex align-items-center"><a class="pb-25" href="#">
            <h6 class="text-primary mb-0">Files</h6>
        </a></li>
    <li class="auto-suggestion d-flex align-items-center cursor-pointer"><a
            class="d-flex align-items-center justify-content-between w-100" href="#">
            <div class="d-flex">
                <div class="mr-50"><img src="../../../app-assets/images/icons/xls.png" alt="png" height="32"></div>
                <div class="search-data">
                    <p class="search-data-title mb-0">Two new item submitted</p><small class="text-muted">Marketing
                        Manager</small>
                </div>
            </div><small class="search-data-size mr-50 text-muted">&apos;17kb</small>
        </a></li>
    <li class="auto-suggestion d-flex align-items-center cursor-pointer"><a
            class="d-flex align-items-center justify-content-between w-100" href="#">
            <div class="d-flex">
                <div class="mr-50"><img src="../../../app-assets/images/icons/jpg.png" alt="png" height="32"></div>
                <div class="search-data">
                    <p class="search-data-title mb-0">52 JPG file Generated</p><small class="text-muted">FontEnd
                        Developer</small>
                </div>
            </div><small class="search-data-size mr-50 text-muted">&apos;11kb</small>
        </a></li>
    <li class="auto-suggestion d-flex align-items-center cursor-pointer"><a
            class="d-flex align-items-center justify-content-between w-100" href="#">
            <div class="d-flex">
                <div class="mr-50"><img src="../../../app-assets/images/icons/pdf.png" alt="png" height="32"></div>
                <div class="search-data">
                    <p class="search-data-title mb-0">25 PDF File Uploaded</p><small class="text-muted">Digital
                        Marketing Manager</small>
                </div>
            </div><small class="search-data-size mr-50 text-muted">&apos;150kb</small>
        </a></li>
    <li class="auto-suggestion d-flex align-items-center cursor-pointer"><a
            class="d-flex align-items-center justify-content-between w-100" href="#">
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
    <li class="auto-suggestion d-flex align-items-center cursor-pointer"><a
            class="d-flex align-items-center justify-content-between py-50 w-100" href="#">
            <div class="d-flex align-items-center">
                <div class="avatar mr-50"><img src="../../../app-assets/images/portrait/small/avatar-s-8.jpg" alt="png"
                        height="32"></div>
                <div class="search-data">
                    <p class="search-data-title mb-0">John Doe</p><small class="text-muted">UI designer</small>
                </div>
            </div>
        </a></li>
    <li class="auto-suggestion d-flex align-items-center cursor-pointer"><a
            class="d-flex align-items-center justify-content-between py-50 w-100" href="#">
            <div class="d-flex align-items-center">
                <div class="avatar mr-50"><img src="../../../app-assets/images/portrait/small/avatar-s-1.jpg" alt="png"
                        height="32"></div>
                <div class="search-data">
                    <p class="search-data-title mb-0">Michal Clark</p><small class="text-muted">FontEnd
                        Developer</small>
                </div>
            </div>
        </a></li>
    <li class="auto-suggestion d-flex align-items-center cursor-pointer"><a
            class="d-flex align-items-center justify-content-between py-50 w-100" href="#">
            <div class="d-flex align-items-center">
                <div class="avatar mr-50"><img src="../../../app-assets/images/portrait/small/avatar-s-14.jpg" alt="png"
                        height="32"></div>
                <div class="search-data">
                    <p class="search-data-title mb-0">Milena Gibson</p><small class="text-muted">Digital Marketing
                        Manager</small>
                </div>
            </div>
        </a></li>
    <li class="auto-suggestion d-flex align-items-center cursor-pointer"><a
            class="d-flex align-items-center justify-content-between py-50 w-100" href="#">
            <div class="d-flex align-items-center">
                <div class="avatar mr-50"><img src="../../../app-assets/images/portrait/small/avatar-s-6.jpg" alt="png"
                        height="32"></div>
                <div class="search-data">
                    <p class="search-data-title mb-0">Anna Strong</p><small class="text-muted">Web Designer</small>
                </div>
            </div>
        </a></li>
</ul>
<ul class="main-search-list-defaultlist-other-list d-none">
    <li class="auto-suggestion d-flex align-items-center justify-content-between cursor-pointer"><a
            class="d-flex align-items-center justify-content-between w-100 py-50">
            <div class="d-flex justify-content-start"><span class="mr-75 feather icon-alert-circle"></span><span>No
                    results found.</span></div>
        </a></li>
</ul>
<!-- END: Header-->

<style>
    /* Glass Dark Mode Styles */
    body.glass-dark-mode {
        background: #0f172a !important;
        /* background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important; */
        color: #cbd5e1 !important;
    }

    body.glass-dark-mode .content-wrapper,
    body.glass-dark-mode .app-content {
        background: transparent !important;
    }

    /* Glass Effect for Containers */
    body.glass-dark-mode .card,
    body.glass-dark-mode .header-navbar,
    body.glass-dark-mode .main-menu,
    body.glass-dark-mode .modal-content,
    body.glass-dark-mode .dropdown-menu,
    body.glass-dark-mode .footer,
    body.glass-dark-mode .search-input {
        background-color: rgba(30, 41, 59, 0.75) !important;
        backdrop-filter: blur(16px) !important;
        -webkit-backdrop-filter: blur(16px) !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1) !important;
    }

    /* Text Colors */
    body.glass-dark-mode h1,
    body.glass-dark-mode h2,
    body.glass-dark-mode h3,
    body.glass-dark-mode h4,
    body.glass-dark-mode h5,
    body.glass-dark-mode h6,
    body.glass-dark-mode strong,
    body.glass-dark-mode .card-title,
    body.glass-dark-mode .nav-link,
    body.glass-dark-mode .dropdown-item {
        color: #e2e8f0 !important;
    }

    body.glass-dark-mode p,
    body.glass-dark-mode span,
    body.glass-dark-mode small,
    body.glass-dark-mode li,
    body.glass-dark-mode .text-muted,
    body.glass-dark-mode .breadcrumb-item {
        color: #cbd5e1;
        z-index: 0;
    }

    /* Tables */
    body.glass-dark-mode .table th,
    body.glass-dark-mode .table td,
    body.glass-dark-mode .table-bordered,
    body.glass-dark-mode .list-group-item {
        border: 1px solid rgb(139 139 139 / 53%) !important;
    }

    body.glass-dark-mode .table thead th {
        background-color: rgba(15, 23, 42, 0.8) !important;
        color: #fff !important;
    }

    /* Enhanced Modal Styling for Dark Mode */
    body.glass-dark-mode .modal-content {
        border-radius: 1rem !important;
        /* Softer corners */
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37), 0 0 4px 1px rgba(136, 192, 255, 0.2) !important;
        /* Deeper shadow + subtle glow */
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        /* Slightly more visible border */
    }

    body.glass-dark-mode .modal-header {
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.8), rgba(15, 23, 42, 0.9));
        border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
        /* Match parent border-radius */
        border-top-left-radius: calc(1rem - 1px);
        border-top-right-radius: calc(1rem - 1px);
    }

    body.glass-dark-mode .modal-header .modal-title {
        color: #f1f5f9 !important;
        font-weight: 600;
    }

    body.glass-dark-mode .modal-header .close {
        color: #e2e8f0 !important;
        text-shadow: none;
        opacity: 0.9;
    }

    body.glass-dark-mode .modal-footer {
        background-color: rgba(15, 23, 42, 0.7);
        border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-bottom-left-radius: calc(1rem - 1px);
        border-bottom-right-radius: calc(1rem - 1px);
    }

    /* Inputs */
    body.glass-dark-mode .form-control,
    body.glass-dark-mode .select2-container--default .select2-selection--single {
        background-color: rgba(15, 23, 42, 0.6) !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
        color: #fff !important;
    }

    body.glass-dark-mode .form-control::placeholder,
    body.glass-dark-mode .input::placeholder {
        /* Chrome, Firefox, Opera, Safari 10.1+ */
        color: white !important;
        opacity: 0.7;
        /* Make it slightly less prominent than typed text */
    }

    body.glass-dark-mode .form-control:-ms-input-placeholder,
    body.glass-dark-mode .input:-ms-input-placeholder {
        /* Internet Explorer 10-11 */
        color: white !important;
    }

    body.glass-dark-mode input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1);
    }

    /* Icons */
    body.glass-dark-mode i,
    body.glass-dark-mode .feather {
        color: #e2e8f0;
    }

    body.glass-dark-mode .editIcon {
        color: #4e53fa;
    }

    body.glass-dark-mode .fa-pen-to-square {
        color: #4e53fa;
    }

    body.glass-dark-mode .menu-search-container,
    body.glass-dark-mode .main-menu.menu-light .navigation {
        background: #101622 !important;
    }

    .list-group-item {
        background-color: #ffffff00;
    }

    .list-group .list-group-item:hover {
        background-color: #f8f8f821;
    }

    .main-menu .shadow-bottom {
        background: linear-gradient(#ffffff00 41%, rgba(255, 255, 255, 0.11) 95%, rgba(255, 255, 255, 0));
    }

    body.glass-dark-mode .navbar-floating .header-navbar-shadow {
        background: linear-gradient(180deg, rgba(4, 13, 36, 0.95) 44%, rgba(5, 3, 21, 0.46) 73%, rgba(255, 255, 255, 0)) !important;
    }

    body:not(.glass-dark-mode) .header-navbar-shadow {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.95) 44%, rgba(255, 255, 255, 0.46) 73%, rgba(255, 255, 255, 0)) !important;
    }

    body.glass-dark-mode .main-menu.menu-light .navigation>li.open>a {
        background: #1b2638 !important;
    }

    body.glass-dark-mode .main-menu.menu-light .navigation>li>ul {
        background: #101622 !important;
    }

    body.glass-dark-mode table.dataTable {
        border: 2px solid #f8f8f817;
    }

    body.glass-dark-mode label {
        color: #fff;
    }

    body.glass-dark-mode .ck-reset_all :not(.ck-reset_all-excluded *){
        color: #cccccc !important;
    }

    body.glass-dark-mode .ck.ck-toolbar {
        background: #ffffff00 !important;
    }

    body.glass-dark-mode .dark-Text {
        color: #c2c2c2 !important;
    }

    body.glass-dark-mode .ck.ck-editor__main>.ck-editor__editable {
        background: #ffffff00 !important;
    }

    body.glass-dark-mode .ck .ck-placeholder:before{
        color: #dadada !important;
    }

    body.glass-dark-mode .ck.ck-button:not(.ck-disabled):hover{
        background: #101622 !important;
    }

    body.glass-dark-mode .ck.ck-list {
        background: #101622 !important;
    }

    body.glass-dark-mode .ck.ck-button.ck-on{
        background: #101622 !important;
    }

    body.glass-dark-mode .ck.ck-list__item .ck-button:hover:not(.ck-disabled) {
        background: #1a2537 !important;
    }

    body.glass-dark-mode .datetime-display .time,
    body.glass-dark-mode .datetime-display .date {
        color: #cbd5e1 !important;
    }
    body.glass-dark-mode .datetime-display .icon {
        color: #94a3b8 !important;
    }
    /* Keep In/Out time icon colors in dark mode */
    body.glass-dark-mode .datetime-display .icon.success {
        color: #28C76F !important;
    }
    body.glass-dark-mode .datetime-display .icon.danger {
        color: #EA5455 !important;
    }
    body.glass-dark-mode .datetime-display .icon.warning {
        color: #FF9F43 !important;
    }


    /* Keep work-timer colors same in dark mode as in light mode */
    body.glass-dark-mode #work-timer .danger,
    body.glass-dark-mode #work-timer .danger i {
        color: #EA5455 !important;
    }
    body.glass-dark-mode #work-timer .success,
    body.glass-dark-mode #work-timer .success i {
        color: #28C76F !important;
    }

    body.glass-dark-mode .table-Background {
        background-color: #ffffff00 !important;
    }

    body.glass-dark-mode .Dark-Back {
        background-color: #babfc700 !important;
    }

    body.glass-dark-mode .header-navbar .navbar-container ul.nav li i.ficon {
        font-size: 1.5rem;
        color: #bebebe;
    }

    body.glass-dark-mode .btn-secondary {
        background-color: #101622 !important;
    }

    body.glass-dark-mode table.dataTable.table-striped tbody tr:nth-of-type(odd) {
        background-color: #ffffff00;
        color: aliceblue;
    }

    body.glass-dark-mode .ag-header {
        background-color: #101622 !important;
    }

    body.glass-dark-mode .ag-theme-material {
            background-color: #ffffff29 !important;
    }

    body.glass-dark-mode .ag-theme-material .ag-header-cell:not(.ag-column-resizing) + .ag-header-cell:hover{
        background-color: #f2f2f240 !important;
    }

    body.glass-dark-mode .select2-dropdown {
        background-color: #151e31;
    }

    body.glass-dark-mode .select2-container--default .select2-results__option[aria-selected=true] {
        background-color: #e45358;
    }

    body.glass-dark-mode .divider-text {
        background-color: #ffffff00;
    }

    body.glass-dark-mode .has-icon-left .form-control-position i {
        color: #e2e8f0;
    }

    body.glass-dark-mode .addBtn:hover,
    body.glass-dark-mode .addBtn2:hover,
    body.glass-dark-mode .addBtn3:hover,
    body.glass-dark-mode .addBtn4:hover,
    body.glass-dark-mode .addBtn5:hover {
        box-shadow: 0px 10px 5px #cccccc00;
    }

    body.glass-dark-mode .main-menu.menu-light .navigation>li.sidebar-group-active>a {
        color: #494949;
        background: #101622;
    }

    body.glass-dark-mode .dropdown .dropdown-menu .dropdown-item:hover {
        background-color: #101622 !important;
    }

    body.glass-dark-mode .dropdown .dropdown-menu::before {
        background: #10162200 !important;
    }

    body.glass-dark-mode table.dataTable.table-Darkmode tbody tr:nth-of-type(even) {
        background-color: #101622;
        color: #bebebe;
    }
    body.glass-dark-mode .mainCard{
        background: #071326 !important;
        border: 1px solid #1e3765 !important;
        border-radius: 14px;
        padding: 16px;
        box-shadow: 0 0 20px #0006 !important;
    }
    body.glass-dark-mode .layoutPanel{
        background: #071326;        
        border: 1px solid #1e3765;        
    }
    body.glass-dark-mode .dark-section{
        background: #071326 !important;        
        border: 1px solid #1e3765 !important;        
    }
    body.glass-dark-mode .layoutPanel .panel-title{color: #e2e8f0 ;}
    body.glass-dark-mode .donut:after{background: #071326;}
    body.glass-dark-mode .bar-chart:before{color: #8fa7db;}
    body.glass-dark-mode .gauge:after{background: #071326; color: #e2e8f0;}
    body.glass-dark-mode .legend-item{color: #e2e8f0;}
    body.glass-dark-mode .label{fill: #e2e8f0;}
    body.glass-dark-mode .axis{stroke:rgba(255,255,255,0.18);}
    body.glass-dark-mode .grid polygon{stroke:rgba(255,255,255,0.18);}

    @media(max-width:768px){
        body.glass-dark-mode .attendance-mobile{border-bottom: 1px solid #1e3765;}
    }


    /* Tooltip Styles */
    .theme-tooltip {
        position: absolute;
        top: 50px;
        left: 50%;
        transform: translateX(-50%);
        background: linear-gradient(45deg, #ff357a, #fff172);
        color: #fff;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 12px;
        min-width: 120px;
        display: flex;
        justify-content: center;
        align-items: center;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s;
        z-index: 1000;
        pointer-events: none;
        font-weight: bold;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    .theme-tooltip.active {
        opacity: 1;
        visibility: visible;
        animation: bounce 1s infinite;
    }

    /* Bouncy Performance Label */
    .performance-bouncy-item {
        animation: performance-bounce 2.5s infinite ease-in-out;
        display: flex;
        align-items: center;
    }

    .performance-mobile-link {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        background: linear-gradient(45deg, #7367f0, #ce9ffc);
        color: white !important;
        box-shadow: 0 4px 15px rgba(115, 103, 240, 0.4);
    }

    .performance-mobile-link .ficon,
    .performance-mobile-link .performance-label {
        color: white !important;
    }

    .performance-label {
        font-size: 12px;
        font-weight: 600;
    }

    @keyframes performance-bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
    }

    @keyframes bounce {

        0%,
        100% {
            transform: translateX(-50%) translateY(0);
        }

        50% {
            transform: translateX(-50%) translateY(-5px);
        }
    }

    /* Datetime Display Styles */
    .datetime-display {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 0 15px;
        height: 100%;
    }
    .datetime-display .time, .datetime-display .date {
        font-weight: 500;
        font-size: 14px;
        color: #626262;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
    }
    .datetime-display .icon {
        font-size: 1.2rem;
        color: #626262;
        margin-right: 8px;
    }
</style>

<?php
$showThemeTooltip = false;
if (!isset($_SESSION['theme_tooltip_shown'])) {
    $showThemeTooltip = true;
    $_SESSION['theme_tooltip_shown'] = true;
}
?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let modalTimerInterval = null; // Variable to hold the modal's timer interval
        const toggleBtn = document.getElementById('glassModeToggle');
        const icon = document.getElementById('glassModeIcon');
        const body = document.body;
        const tooltip = document.getElementById('themeTooltip');
        const showTooltipOnLoad = <?php echo $showThemeTooltip ? 'true' : 'false'; ?>;

        function showTooltip(text) {
            if (tooltip) {
                tooltip.innerText = text;
                tooltip.classList.add('active');
                setTimeout(() => {
                    tooltip.classList.remove('active');
                }, 3000);
            }
        }

        // Check saved preference
        if (localStorage.getItem('glassDarkMode') === 'enabled') {
            body.classList.add('glass-dark-mode');
            if (icon) {
                icon.classList.remove('icon-moon');
                icon.classList.add('icon-sun');
            }
            if (showTooltipOnLoad) {
                showTooltip("Change to Light");
            }
        } else {
            // For light mode, only show tooltip on first load
            if (showTooltipOnLoad) {
                showTooltip("Change to Dark");
            }
        }

        if (toggleBtn) {
            toggleBtn.addEventListener('click', function () {
                body.classList.toggle('glass-dark-mode');

                if (body.classList.contains('glass-dark-mode')) {
                    localStorage.setItem('glassDarkMode', 'enabled');
                    icon.classList.remove('icon-moon');
                    icon.classList.add('icon-sun');
                    showTooltip("Change to Light");
                } else {
                    localStorage.setItem('glassDarkMode', 'disabled');
                    icon.classList.remove('icon-sun');
                    icon.classList.add('icon-moon');
                    showTooltip("Change to Dark");
                }
            });
        }

        // Date & Time Display
        function updateDateTime() {
            const now = new Date();
            
            // Time: hr-min-sec (HH:MM:SS)
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const timeString = `${hours}:${minutes}:${seconds}`;
            
            const timeEl = document.getElementById('current-time');
            if (timeEl) {
                timeEl.textContent = timeString;
            }

            // Date: date with month short name, year
            const day = now.getDate();
            const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
            const month = monthNames[now.getMonth()];
            const year = now.getFullYear();
            const dateString = `${day} ${month}, ${year}`;
            
            const dateEl = document.getElementById('current-date');
            if (dateEl) {
                dateEl.textContent = dateString;
            }
        }

        // Check if the elements exist before setting up the interval
        if (document.getElementById('current-time') && document.getElementById('current-date')) {
            updateDateTime(); // initial call
            setInterval(updateDateTime, 1000);
        }

        // Work Timer Logic
        function updateWorkTimer() {
            const timerEl = document.getElementById('work-timer');
            if (timerEl) {
                const endTime = parseInt(timerEl.getAttribute('data-endtime')) * 1000;
                const now = new Date().getTime();
                const diff = endTime - now;
                
                const absDiff = Math.abs(diff);
                const h = Math.floor(absDiff / (1000 * 60 * 60));
                const m = Math.floor((absDiff % (1000 * 60 * 60)) / (1000 * 60));
                const s = Math.floor((absDiff % (1000 * 60)) / 1000);
                
                const timeString = `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
                
                if (diff > 0) {
                    // Working: Countdown (Red)
                    timerEl.innerHTML = `<i class="feather icon-clock icon danger"></i><span class="danger font-weight-bold">Remaining: ${timeString}</span>`;
                } else {
                    // Complete: Overtime (Green)
                    timerEl.innerHTML = `<i class="feather icon-check-circle icon success"></i><span class="success font-weight-bold">Overtime: ${timeString}</span>`;
                }
            }
        }

        // Always run the timer check.
        updateWorkTimer(); // Initial call
        setInterval(updateWorkTimer, 1000);

        // Attendance Modal Logic
        $('#attendanceModal').on('show.bs.modal', function () {
            const modal = $(this);
            const modalBody = modal.find('.modal-body');
            modalBody.empty(); // Clear previous content

            // Find the attendance info block (present or absent)
            let attendanceContent = $('#attendance-present-block .datetime-display').clone();
            if (attendanceContent.length === 0) {
                attendanceContent = $('#attendance-absent-block .datetime-display').clone();
            }

            if (attendanceContent.length > 0) {
                attendanceContent.removeClass('datetime-display').addClass('d-flex flex-column align-items-start');
                attendanceContent.find('.time').addClass('mb-2 w-100');
                modalBody.append(attendanceContent);

                // Check for the work timer inside the modal to make it live
                const modalTimerEl = modalBody.find('#work-timer');
                if (modalTimerEl.length > 0) {
                    const endTime = parseInt(modalTimerEl.attr('data-endtime')) * 1000;

                    const updateModalTimer = function() {
                        const now = new Date().getTime();
                        const diff = endTime - now;
                        const absDiff = Math.abs(diff);
                        const h = Math.floor(absDiff / (1000 * 60 * 60));
                        const m = Math.floor((absDiff % (1000 * 60 * 60)) / (1000 * 60));
                        const s = Math.floor((absDiff % (1000 * 60)) / 1000);
                        const timeString = `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;

                        if (diff > 0) {
                            modalTimerEl.html(`<i class="feather icon-clock icon danger"></i><span class="danger font-weight-bold">Remaining: ${timeString}</span>`);
                        } else {
                            modalTimerEl.html(`<i class="feather icon-check-circle icon success"></i><span class="success font-weight-bold">Overtime: ${timeString}</span>`);
                        }
                    };
                    
                    updateModalTimer(); // Initial call
                    modalTimerInterval = setInterval(updateModalTimer, 1000);
                }
            } else {
                modalBody.html('<p>Attendance information not available.</p>');
            }
        });

        $('#attendanceModal').on('hide.bs.modal', function () {
            // Clear the interval when the modal is hidden to save resources
            if (modalTimerInterval) {
                clearInterval(modalTimerInterval);
                modalTimerInterval = null;
            }
        });
    });
</script>