                            <?php $i=0; if (isset($notifications) && !empty($notifications)) {
                               foreach ($notifications as $result) { $i++ ?>
                                 <tr class="media side_note_<?=$result->tts_notification_id;?> notification <?=($i == 1)?'notification-current-active':''?>   <?=($result->read_status == 0)?'active':''?>" data-notification-id="<?=$result->tts_notification_id;?>">    

                                    <td><i class="fa fa-bell"></i></td>

                                    <td>
                                        <a href="javascript:void(0)" class="w-100">
                                            <div class="media-body">
                                                <small class="float-right"><?=date('d-m-Y h:i A', strtotime($result->created_on))?></small>
                                                <h5 class="title mt-0 mb-1"><?=$result->user_name.'-'.$result->user_designation.' '.$result->notification_subject;?>
                                            </h5>
                                            <p class="decs"><?=$result->tts_task_title_title;?></p>
                                            <p class="decs"><?=$result->project_title;?></p>
                                        </div>
                                    </a>
                                </td>                              

                            </tr>

                        <?php } }else{
                            echo '<tr><td col="2" class="text-center">No Notifications</td></tr>';
                        } ?>