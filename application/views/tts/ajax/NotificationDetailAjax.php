 <div class="p-4 border-bottom notification-detail-header">
    <div class="row">
        <div class="col-md-12 col-12">
            <h5 class="font-size-15 mb-1"><?=($notification[0]->project_id != null && $notification[0]->project_id != '')?$notification[0]->project_title.' - ':'';?> <?=$notification[0]->notification_subject?></h5>
            <!-- <p class="text-muted mb-0">SE-Civil, CPWD writes:</p> -->
        </div>

    </div>
</div>


<div>
    <div class="chat-conversation p-3">
        <ul class="list-unstyled mb-0" style="max-height: 486px;overflow: auto;">
            <li> 
                <div class="chat-day-title">
                    <span class="title"><?=$notification[0]->user_name." - ".$notification[0]->user_designation?></span>
                </div>
            </li>
            <li>
              <div class="conversation-list">
                
                <div class="ctext-wrap">
                    
                    <p><?=$notification[0]->notification_message;?>
                </p>
                <p class="chat-time mb-0"><i class='bx bxs-calendar mr-1'></i> <?=date('d/m/Y h:i A', strtotime($notification[0]->created_on))?>

                <!-- <i class="bx bx-time-five mr-1"></i> 10:00 -->

            </p>
        </div>
    </div>
</li>     
<li>

    <div class="ctext-wrap">
        <p>
            <strong>Remarks:</strong> <?php if($notification[0]->tts_task_status_remarks != '' && $notification[0]->tts_task_status_remarks != null){echo $notification[0]->tts_task_status_remarks; }else{ echo 'No Remark';
        }?>

    </p>

    <p class="chat-time mb-0">
        <strong>Document:</strong>
        <?php if($notification[0]->tts_task_status_doc!=''){ ?><a target="_blank" href="<?=base_url(TTS_TASK_DOCUMENT.'/'.$notification[0]->tts_task_status_doc)?>">Download Document</a><?php }  ?>

        <!-- <i class="bx bx-time-five mr-1"></i> 10:00 -->

    </p>
    <p>
        <a class="float-right" href="<?=base_url($notification[0]->notification_url)?>">Read more</a>

    </p>
</div>

</li>                                          
</ul>
</div>
</div>