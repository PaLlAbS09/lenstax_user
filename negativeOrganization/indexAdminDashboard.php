					<section id="profile-info"> 
	                    <div class="row">
	                        <div class="col-lg-6 col-12">  
	                            <div class="card border-success text-white text-left" style="background-image: linear-gradient(30deg, #bbf0cf, rgba(12, 128, 164, 0.8));">
	                                <div class="card-content d-flex">   
	                                    <div class="card-body">
	                                    <?php 
	                                        $selectUserProfilePic = mysqli_query($conn,"select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
	                                        $rowUserProfilePic = mysqli_fetch_array($selectUserProfilePic);
	                                        
	                                        if($rowUserProfilePic['image_file']=="")
	                                        {
	                                    ?>
	                                    <img src="app-assets/images/portrait/small/avatar-s-11.jpg" alt="element 01" width="175" class="float-left px-1" style="border-radius:50rem;"> 
	                                    <?php 
	                                        }
	                                        else
	                                        {
	                                    ?>
	                                    <img src="../userImage/<?php echo $rowUserProfilePic['image_file'];?>" alt="element 01" width="175" class="float-left px-1" style="border-radius:50rem;">
	                                    <?php
	                                        }
	                                    ?>
	                                        <h4 class="card-title text-white mt-3"><?php echo $_SESSION['userDataLenstaxCrm']['user_full_name']; ?></h4>
	                                        <p class="card-text">
	                                            Employee ID : <?php echo $_SESSION['userDataLenstaxCrm']['user_id']; ?><br>
	                                            Contact No. : <?php echo $rowUserProfilePic['mobile']; ?>
	                                        </p>
	                                    </div>
	                                </div>
	                            </div>
	                            <div class="card">
	                                <div class="card-content">
	                                    <ul class="list-group list-group-flush">
	                                        <li class="list-group-item">
	                                            <span class="badge badge-pill bg-info float-right">
	                                            <?php
	                                                $orgCount1 = mysqli_num_rows(mysqli_query($conn,"select * from organization_master where status='0'"));
	                                                echo $orgCount1;
	                                            ?>
	                                            </span>
	                                            Negative Organization
	                                        </li>
	                                        <li class="list-group-item">
	                                            <span class="badge badge-pill bg-success float-right">
	                                            <?php
	                                                $orgCount1 = mysqli_num_rows(mysqli_query($conn,"select distinct(customer_id) from organization_master where status='0'"));
	                                                echo $orgCount1;
	                                            ?>
	                                            </span>
	                                            Negative Customer
	                                        </li>
	                                    </ul>
	                                </div>
	                            </div>
	                        </div>
	                        <div class="col-lg-6 col-md-6 col-sm-12">
	                            <div class="card chat-application">
	                                <div class="card-header">
	                                    <h4 class="card-title">Notification</h4>
	                                </div>
	                                <div class="chat-app-window">
	                                    <div class="user-chats">
	                                        <marquee direction="up" scrolldelay="100">
	                                    <?php 
	                                        $notificationCounter = 1;
	                                        $selectNotification = mysqli_query($conn,"select * from push_notification_details where status='1' order by notification_id desc limit 0,10"); 
	                                        while($rowNotification = mysqli_fetch_array($selectNotification)) 
	                                        {
	                                            $limitDate = "";
	                                            $limitDate = date('Y-m-d', strtotime("+8 days", strtotime($rowNotification['notification_date_time'])));
	                                    ?>
	                                        <div class="chats">
	                                            <div class="chat chat-left">
	                                                <div class="chat-body">
	                                                    <div class="chat-content">
	                                                    <?php 
	                                                        if(date("Y-m-d")<$limitDate)
	                                                        {
	                                                    ?>
	                                                        <div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">New</div>
	                                                    <?php 
	                                                        }
	                                                    ?>
	                                                        <p><?php echo $notificationCounter.". ".strtolower($rowNotification['notification_title']);?></p>
	                                                    </div>
	                                                </div>
	                                            </div>
	                                        </div>
	                                    <?php
	                                            $notificationCounter++;
	                                        }
	                                    ?>
	                                        </marquee>
	                                    </div>
	                                    <div class="chat-footer">
	                                        <div class="card-body d-flex pt-1">
	                                            <a href="addNotification" class="btn btn-icon btn-success mr-1"><i class="feather icon-plus"></i> &nbsp;Add New</a>
	                                            <a href="listNotification" class="btn btn-icon btn-primary mr-1"><i class="feather icon-navigation"></i> &nbsp;Read More</a>
	                                        </div>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                </section>
	                <section id="component-swiper-centered-slides">
	                    <div class="card bg-transparent shadow-none"> 
	                        <div class="card-content">
	                            <div class="card-body">
	                                <div class="swiper-centered-slides swiper-container p-1">
	                                    <div class="swiper-wrapper">
	                                        <div class="swiper-slide rounded swiper-shadow"> 
	                                            <a href="myOrganization">
	                                                <i class="feather icon-activity font-large-1"></i>
	                                                <div class="swiper-text pt-md-1 pt-sm-50">My Organization</div> 
	                                            </a>
	                                        </div>
	                                        <div class="swiper-slide rounded swiper-shadow"> 
	                                            <a href="cashTransaction">
	                                                <i class="feather icon-repeat font-large-1"></i>
	                                                <div class="swiper-text pt-md-1 pt-sm-50">Cash Transaction</div>
	                                            </a>
	                                        </div>
	                                        <div class="swiper-slide rounded swiper-shadow"> 
	                                            <a href="adminApprovalReceive">
	                                                <i class="feather icon-log-in font-large-1"></i>
	                                                <div class="swiper-text pt-md-1 pt-sm-50">Approve Received</div>
	                                            </a>
	                                        </div>
	                                        <div class="swiper-slide rounded swiper-shadow"> 
	                                            <a href="adminApprovalPayment">
	                                                <i class="feather icon-log-out font-large-1"></i>
	                                                <div class="swiper-text pt-md-1 pt-sm-50">Approve Payment</div>
	                                            </a>
	                                        </div>
	                                        <div class="swiper-slide rounded swiper-shadow"> 
	                                            <a href="closingBalanceReset">
	                                                <i class="feather icon-clipboard font-large-1"></i>
	                                                <div class="swiper-text pt-md-1 pt-sm-50">Balance Sheet</div>
	                                            </a>
	                                        </div>
	                                    </div>
	                                    <!-- Add Arrows -->
	                                    <div class="swiper-button-next"></div>
	                                    <div class="swiper-button-prev"></div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                </section> 
	               