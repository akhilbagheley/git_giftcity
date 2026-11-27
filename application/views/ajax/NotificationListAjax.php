                            <?php $i=0; if (isset($notifications) && !empty($notifications)) {
                                                         foreach ($notifications as $result) { $i++ ?>
                                            <tr class="media side_note_<?=$result->notification_id;?> notification <?=($result->read_status == 0)?'active':''  ?>"  data-notification-id="<?=$result->notification_id;?>" data-notification-type="<?=$notification_type?>" >    

                                        <?php
                                            if($notification_type == "approval"){ ?>
                                                <td>
                                                    <i class="bx bx-task"></i> 
                                                    <?php
                                                    if($result->timeline_status =='pending'){ echo '<i class="fa fa-question-circle" style="font-size:20px;color:blue" title="Pending"></i>';}
                                                    if($result->timeline_status =='approve'){ echo '<i class="fas fa-check text-success" style="font-size:20px;" title="Accepted"></i>';}
                                                    if($result->timeline_status =='reject'){ echo '<i class="fas fa-times text-danger"style="font-size:20px;" title="Rejected"></i>';}                                                  
                                                    ?>
                                                </td>                                          
                                            <?php } else { ?>    
                                                <td><i class="bx bx-bell"></i></td>
                                            <?php } ?>


                                                <td>
                                                    <a href="javascript:void(0)" class="w-100">
                                                        <div class="media-body">
                                                            <small class="float-right"><?=date('d-m-Y h:i A', strtotime($result->created_on))?></small>
                                                            <h5 class="title mt-0 mb-1"><?=$result->user_name.'-'.$result->user_designation.' '.$result->notification_subject;?></h5>
                                                             <p class="decs"><?=$result->title;?></p>
                                                            <p class="decs"><?=$result->project_title;?></p>
                                                        </div>
                                                    </a>
                                                </td>                              

                                            </tr>

                                               <?php } }else{
                                                echo '<tr><td class="text-center">No Notifications</td><td style="width:0%"></td></tr>';
                                               } ?>