<h5 class="font-size-14 mb-2">Users</h5>
<ul class="list-unstyled chat-list" data-simplebar="init">
   <div class="simplebar-wrapper" style="margin: 0px;">
      <div class="simplebar-height-auto-observer-wrapper">
         <div class="simplebar-height-auto-observer"></div>
      </div>
      <div class="simplebar-mask">
         <div class="simplebar-offset" style="right: -17px; bottom: 0px;">
            <!-- <div class="simplebar-content-wrapper" style="height: auto; overflow: hidden scroll;"> -->
            <div class="simplebar-content-wrapper">
               <div class="simplebar-content" style="padding: 0px;">
                  <?php foreach($chatUsers as $key => $user){  ?>
                  <li class="getMessages <?=($key==0) ? 'active' : ''?>" data-user="<?=$user['user_id']?>">
                     <a href="javascript:void(0)">
                        <div class="media">
                           <div class="align-self-center mr-3">
                            <?php
                            $loginTime = strtotime($user['login_time']);
                            $currentTime = strtotime(date('Y-m-d H:i:s'));
                            $diffrenceInMinutes = ($currentTime - $loginTime) / 60;
                            if($diffrenceInMinutes>5){
                              $user['is_login'] = "no";
                            }
                            ?>
                              <i class="mdi mdi-circle <?=($user['is_login']=='yes') ? 'text-success' : ''?> font-size-10"></i>
                           </div>
                           <div class="align-self-center mr-3">
                              <img src="<?=base_url('assets/public/images/user.jpg')?>" class="rounded-circle avatar-xs" alt="">
                           </div>
                           <div class="media-body overflow-hidden" style="font-weight:<?=(($user['is_read']=="no") && ($user['chat_message']!="Click here to start chat.") && $user['is_received'])?"bold":"normal"?>">
                              <h5 class="text-truncate font-size-14 mb-1"><?=$user['user_name']?></h5>
                              <span class="text-truncate mb-0">
                              <?php
                              $string = strip_tags($user['chat_message']);
                              if(strlen($string) > 8 && ($user['chat_message']!="Click here to start chat.")){
                                 // truncate string
                                  $stringCut = substr($string, 0, 8);
                                  $endPoint = strrpos($stringCut, ' ');

                                  //if the string doesn't contain any space then it will cut without word basis.
                                  $string = $endPoint? substr($stringCut, 0, $endPoint) : substr($stringCut, 0);
                                  $string .= '...';
                                  echo $string;
                              }else{
                                 echo $user['chat_message'];
                              }
                              ?></span>
                              <div class="align-self-center mr-3" style="color:#000d7d;display: <?=(($user['is_read']=="no") && ($user['chat_message']!="Click here to start chat.") && $user['is_received'])?"inline-block":"none"?>">
                                 <i class="mdi mdi-circle font-size-10"></i>
                              </div>
                              <!-- <p>RECIEVER : <?=$user['is_received']?></p> -->

                           </div>
                           <div class="font-size-11"><?=($user['chat_message']!="Click here to start chat.") ? date("d M, Y h:i A", strtotime($user['created_on'])) : ""; ?></div>
                        </div>
                     </a>
                  </li>
                  <?php } ?>
               </div>
            </div>
         </div>
      </div>
      <div class="simplebar-placeholder" style="width: auto; height: 476px;"></div>
   </div>
   <div class="simplebar-track simplebar-horizontal" style="visibility: hidden;">
      <div class="simplebar-scrollbar" style="transform: translate3d(0px, 0px, 0px); display: none;"></div>
   </div>
   <div class="simplebar-track simplebar-vertical" style="visibility: visible;">
      <div class="simplebar-scrollbar" style="height: 353px; transform: translate3d(0px, 0px, 0px); display: block;"></div>
   </div>
</ul>