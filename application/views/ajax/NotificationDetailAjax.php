<head>
	<style>
		.chat-conversation .chat-day-title {
		position: relative;
		text-align: center;
		margin-bottom: 8px !important;
		}
	</style>
	
</head>

<div class="p-2 border-bottom notification-detail-header" style="border-radius:10px 10px 0px 0px;">
    <div class="row">
        <div class="col-md-12 col-12">
            <h6 class="font-size-13 mb-1 text-light"><?=($notification[0]->project_id != null && $notification[0]->project_id != '')?$notification[0]->project_title.' - ':'';?> <?=$notification[0]->notification_subject?></h5>
            <!-- <p class="text-muted mb-0">SE-Civil, CPWD writes:</p> -->
		</div>
		
	</div>
</div>


<div>
    <div class="chat-conversation p-3">
        <ul class="list-unstyled mb-0" style="max-height: 486px;overflow: auto;">
            <li> 
                <div class="chat-day-title">
				<?php if(@$notification[0]->mask_user != 1 && @$notification[0]->timeline_status != 'invoice'){ ?>
                    <span class="title"><?=$notification[0]->user_name." - ".$notification[0]->user_designation?></span>
				<?php } ?>
				</div>
			</li>
            <li>
                <div class="conversation-list">
					
                    <div class="ctext-wrap">
					
					<p>
					<?=$notification[0]->notification_message;?>
				</p>
				<p class="chat-time mb-0"><i class='bx bxs-calendar mr-1'></i> <?=date('d/m/Y h:i A', strtotime($notification[0]->created_on))?>
					
					<!-- <i class="bx bx-time-five mr-1"></i> 10:00 -->
				</p>
                </div>
				</div>
			</li>     
			<li>
				<div class="ctext-wrap" style="margin-top: -10px;">
				<?php if($notification[0]->notification_other !=''){ ?>
					<p>
						<strong>Remarks:</strong> <?php if($notification[0]->notification_other != '' && $notification[0]->notification_other != null){echo $notification[0]->notification_other; }else{ echo 'No Remark';} ?>
					</p>
				<?php } ?>
					<?php if($notification[0]->notification_doc !=''){ ?>
					<p class="chat-time mb-0">
						<strong>Document:</strong>
						<?php if($notification[0]->notification_doc!='' && $notification[0]->notification_for=='Task'){?><a target="_blank" href="<?=base_url('uploads/task_document/'.$notification[0]->notification_doc)?>">Download Document</a><?php } else if($notification[0]->notification_doc!='' && $notification[0]->notification_for=='Activity'){ ?><a href="<?=base_url('uploads/task_document/'.$notification[0]->notification_doc)?>">Download Document</a> <?php }else{ echo "NA";} ?>
						<!-- <i class="bx bx-time-five mr-1"></i> 10:00 -->
					</p>
					<?php } ?>
					<p>
						<!-- <a class="float-right" href="<?=base_url($notification[0]->notification_url)?>">Read more</a> -->
					</p>
				</div>
			</li>  
			
			<div class="mt-3" id="approve_reject_html">
				<?php if($notification[0]->timeline_status =='pending'){?>
					<a href="javascript:void(0)" title="Accept" ><span class="mr-3 impactedDetail" data-val="approve" data-for="<?=$notification[0]->notification_for; ?>" data-timeid="<?=$notification[0]->timeline_approval_id; ?>" data-notid="<?=$notification[0]->notification_id; ?>"><i class="fas fa-check text-success"></i> View/Accept</span></a>
					<a href="javascript:void(0)" title="Reject"><span  class="RejectDetail" data-val="reject" data-timeid="<?=$notification[0]->timeline_approval_id; ?>" data-notid="<?=$notification[0]->notification_id; ?>"><i class="fas fa-times text-danger"></i> Reject</span></a>
					<?php }else if($notification[0]->timeline_status =='approve'){ ?>
					<span class="mr-3"><i class="fas fa-check text-success"></i> Accepted</span>
					<?php }else if($notification[0]->timeline_status =='reject'){ ?>
					<span><i class="fas fa-times text-danger"></i> Rejected</span>
				<?php } ?>
			</div>
		</ul>
	</div>
</div>