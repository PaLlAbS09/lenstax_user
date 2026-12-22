<?php include 'email-imap.php';?>
<?php if($emails){?>
<ul class="users-list-wrapper media-list">
<?php
	/* begin output var */
	$output = '';
	/* put the newest emails on top */
	rsort($emails);
	/* for every email... */
	foreach($emails as $email_number) {		
		/* get information specific to this email */
		$overview = imap_fetch_overview($inbox,$email_number,0);
		$message_text = getBody($email_number, $inbox, true);
		$message_text = htmlspecialchars(str_replace('[image: Google]','',$message_text));
		//$message_html = getBody($email_number, $inbox);
	?>	
		<li class="media <?=($overview[0]->seen ? 'mail-read' : '')?>" id="email_<?=$email_number?>">
			<div class="media-left pr-50">
				<div class="user-action">
					<div class="vs-checkbox-con">
						<input type="checkbox">
						<span class="vs-checkbox vs-checkbox-sm">
							<span class="vs-checkbox--check">
								<i class="vs-icon feather icon-check"></i>
							</span>
						</span>
					</div>
					<span class="favorite"><i class="feather icon-star"></i></span>
				</div>
			</div>
			<div class="media-body">
				<div class="user-details">
					<div class="mail-items">
						<h5 class="list-group-item-heading text-bold-600 mb-25"><?=$overview[0]->from?></h5>
						<span class="list-group-item-text text-truncate"><?=$overview[0]->subject?></span>
					</div>
					<div class="mail-meta-item">
						<span class="float-right">
							<span class="mr-1 bullet bullet-success bullet-sm"></span><span class="mail-date"><?=date('D, jS M, Y H:i A',strtotime($overview[0]->date))?></span>
						</span>
					</div>
				</div>
				<div class="mail-message">
					<p class="list-group-item-text truncate mb-0"><?=(!empty($message_text)?$message_text:'')?></p>
				</div>
			</div>
		</li>
	<?php }?>
</ul>
<?php }else{?>
<div class="no-results">
	<h5>No Items Found</h5>
</div>
<?php }?>
<div class="loader_wrap"><div class="loader_inner"><div class="loader"></div></div></div>