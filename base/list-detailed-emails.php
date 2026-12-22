<?php 
if(sizeof($_POST)>0 && !empty($_POST['folder']) && !empty($_POST['call_type'])){
	include 'email-imap.php';
}
?>
<?php if($emails){
/* begin output var */
$output = '';
/* put the newest emails on top */
rsort($emails);
/* for every email... */
foreach($emails as $email_number) {		
	/* get information specific to this email */
	$overview = imap_fetch_overview($inbox,$email_number,0);
	$header = imap_header($inbox,$email_number);
	$message_html = getBody($email_number, $inbox);
?>
	<!-- Detailed Email View -->
	<div class="email-app-details" id="email_details_<?=$email_number?>">
		<div class="email-detail-header">
			<div class="email-header-left d-flex align-items-center mb-1">
				<span class="go-back mr-1"><i class="feather icon-arrow-left font-medium-4"></i></span>
				<h3 id="ms_<?=$email_number?>"><?=$overview[0]->subject?></h3>
			</div>
			<div class="email-header-right mb-1 ml-2 pl-1">
				<ul class="list-inline m-0">
					<li class="list-inline-item"><span class="action-icon favorite"><i class="feather icon-star font-medium-5"></i></span></li>
					<li class="list-inline-item">
						<div class="dropdown no-arrow">
							<a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								<i class="feather icon-folder font-medium-5"></i>
							</a>
							<div class="dropdown-menu dropdown-menu-right" aria-labelledby="folder">
								<a class="dropdown-item d-flex font-medium-1" href="#"><i class="font-medium-3 feather icon-edit-2 mr-50"></i> Draft</a>
								<a class="dropdown-item d-flex font-medium-1" href="#"><i class="font-medium-3 feather icon-info mr-50"></i> Spam</a>
								<a class="dropdown-item d-flex font-medium-1" href="#"><i class="font-medium-3 feather icon-trash mr-50"></i> Trash</a>
							</div>
						</div>
					</li>
					<li class="list-inline-item">
						<div class="dropdown no-arrow">
							<a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								<i class="feather icon-tag font-medium-5"></i>
							</a>
							<div class="dropdown-menu dropdown-menu-right" aria-labelledby="tag">
								<a href="#" class="dropdown-item font-medium-1"><span class="mr-1 bullet bullet-success bullet-sm"></span> Personal</a>
								<a href="#" class="dropdown-item font-medium-1"><span class="mr-1 bullet bullet-primary bullet-sm"></span> Company</a>
								<a href="#" class="dropdown-item font-medium-1"><span class="mr-1 bullet bullet-warning bullet-sm"></span> Important</a>
								<a href="#" class="dropdown-item font-medium-1"><span class="mr-1 bullet bullet-danger bullet-sm"></span> Private</a>
							</div>
						</div>
					</li>
					<li class="list-inline-item"><span class="action-icon"><i class="feather icon-mail font-medium-5"></i></span></li>
					<li class="list-inline-item"><span class="action-icon"><i class="feather icon-trash font-medium-5"></i></span></li>
					<li class="list-inline-item email-prev"><span class="action-icon"><i class="feather icon-chevrons-left font-medium-5"></i></span></li>
					<li class="list-inline-item email-next"><span class="action-icon"><i class="feather icon-chevrons-right font-medium-5"></i></span></li>
				</ul>
			</div>
		</div>
		<div class="email-scroll-area">
			<!--<div class="row">
				<div class="col-12">
					<div class="email-label ml-2 my-2 pl-1">
						<span class="mr-1 bullet bullet-primary bullet-sm"></span><small class="mail-label">Company</small>
					</div>
				</div>
			</div>-->
			<?php
				/*echo "<pre>";
					print_r($header);
				echo "</pre>";*/
			?>
			<div class="row">
				<div class="col-12">
					<div class="card px-1">
						<div class="card-header email-detail-head ml-75">
							<div class="user-details d-flex justify-content-between align-items-center flex-wrap">
								<div class="avatar mr-75">
									<img src="../../../app-assets/images/portrait/small/avatar-s-18.jpg" alt="avtar img holder" width="61" height="61">
								</div>
								<div class="mail-items">
									<h4 class="list-group-item-heading mb-0"><?=$header->fromaddress?> &lt;<?=$header->from[0]->mailbox.'@'.$header->from[0]->host?>&gt;</h4>
									<div class="email-info-dropup dropdown">
										<span class="dropdown-toggle font-small-3" id="dropdownMenuButton200" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											to <?=$header->toaddress?>
										</span>
										<div class="dropdown-menu dropdown-menu-right p-50" aria-labelledby="dropdownMenuButton200">
											<div class="px-25 dropdown-item" id="fe_<?=$email_number?>" data-from-email="<?=$header->from[0]->mailbox.'@'.$header->from[0]->host?>"><strong>From: </strong><?=$header->fromaddress?> &lt;<?=$header->from[0]->mailbox.'@'.$header->from[0]->host?>&gt;</div>
											<div class="px-25 dropdown-item" id="rt_<?=$email_number?>" data-reply-txt="On <?=date('D, jS M, Y h:i A',strtotime($overview[0]->date))?> <?=$header->fromaddress.' '.$header->from[0]->mailbox.'@'.$header->from[0]->host?> wrote:"><strong>Reply-To: </strong><?=$header->reply_toaddress?> &lt;<?=$header->reply_to[0]->mailbox.'@'.$header->reply_to[0]->host?>&gt;</div>
											<div class="px-25 dropdown-item"><strong>Reply-To: </strong><?=$header->toaddress?> &lt;<?=$header->to[0]->mailbox.'@'.$header->to[0]->host?>&gt;</div>
											<div class="px-25 dropdown-item"><strong>Date: </strong> <?=date('D, jS M, Y h:i A',strtotime($overview[0]->date))?></div>
										</div>
									</div>
								</div>
							</div>
							<div class="mail-meta-item">
								<div class="mail-time d-none" id="fwd_txt_<?=$email_number?>">
<p>---------- Forwarded message ---------<br />
From: <?=$header->from[0]->personal?> &lt;<?=$header->from[0]->mailbox.'@'.$header->from[0]->host?>&gt;<br />
Date: <?=date('D, jS M, Y h:i A',strtotime($overview[0]->date))?><br />
Subject: <?=$overview[0]->subject?><br />
To: <?=$header->to[0]->personal?> &lt;<?=$header->to[0]->mailbox.'@'.$header->to[0]->host?>&gt;
</p>
								</div>
								<div class="mail-date"><?=date('D, jS M, Y h:i A',strtotime($overview[0]->date))?></div>
							</div>
						</div>
						<div class="card-body mail-message-wrapper pt-2 mb-0">
							<div class="mail-message" id="mailbody_<?=$email_number?>">
								<?=(!empty($message_html)?$message_html:'')?>
							</div>
							<!--<div class="mail-attachements d-flex">
								<i class="feather icon-paperclip font-medium-5 mr-50"></i>
								<span>Attachments</span>
							</div>-->
						</div> 
						<!--<div class="mail-files py-2">
							<div class="chip chip-primary">
								<div class="chip-body py-50">
									<span class="chip-text">interdum.docx</span>
								</div>
							</div>
						</div>-->
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-body">
							<div class="d-flex justify-content-between">
								<span class="font-medium-1">Click here to <span class="primary cursor-pointer reply-message" data-toggle="modal" data-target="#composeForm" data-email-number="<?=$email_number?>"><strong>Reply</strong></span> or <span class="primary cursor-pointer forward-message" data-toggle="modal" data-target="#composeForm" data-email-number="<?=$email_number?>"><strong>Forward</strong></span></span>
								<!--<i class="feather icon-paperclip font-medium-5 mr-50"></i>-->
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!--/ Detailed Email View -->
<?php }?>
<?php }?>