<h5 class="font-size-14 mb-2">Users</h5>
<div class="list-unstyled chat-list" data-simplebar="init">
   <div class="simplebar-wrapper">
      <div class="simplebar-height-auto-observer-wrapper">
         <div class="simplebar-height-auto-observer"></div>
      </div>
      <div class="simplebar-mask">
         <div class="simplebar-offset">
            <div class="simplebar-content-wrapper">
               <ul class="simplebar-content">
                  <?php foreach ($chatUsers as $key => $user) {  ?>
                     <li class="getMessages <?= ($key == 0) ? 'active' : '' ?>" data-user="<?= $user['user_id'] ?>">
                        <a href="javascript:void(0)">

                           <div class="chat-user-card">

                              <!-- Status + Avatar -->
                              <div class="chat-avatar">
                                 <?php
                                 $loginTime = strtotime($user['login_time']);
                                 $currentTime = strtotime(date('Y-m-d H:i:s'));
                                 $diffrenceInMinutes = ($currentTime - $loginTime) / 60;
                                 if ($diffrenceInMinutes > 5) {
                                    $user['is_login'] = "no";
                                 }
                                 ?>
                                 <span class="status-dot <?= ($user['is_login'] == 'yes') ? 'online' : 'offline' ?>"></span>

                                 <img src="<?= base_url('assets/public/images/user.jpg') ?>"
                                    alt="User"
                                    class="avatar-img">
                              </div>

                              <!-- User Content -->
                              <div class="chat-user-content"
                                 style="font-weight:<?= (($user['is_read'] == "no") && ($user['chat_message'] != "Click here to start chat.") && $user['is_received']) ? '600' : '400' ?>">

                                 <div class="chat-user-top">
                                    <h5 class="chat-user-name"><?= $user['user_name'] ?></h5>
                                    <span class="chat-time">
                                       <?= ($user['chat_message'] != "Click here to start chat.")
                                          ? date("d M h:i A", strtotime($user['created_on']))
                                          : "" ?>
                                    </span>
                                 </div>

                                 <div class="chat-user-bottom">
                                    <p class="chat-last-message">
                                       <?php
                                       $string = strip_tags($user['chat_message']);
                                       if (strlen($string) > 25 && ($user['chat_message'] != "Click here to start chat.")) {
                                          echo substr($string, 0, 25) . '...';
                                       } else {
                                          echo $user['chat_message'];
                                       }
                                       ?>
                                    </p>

                                    <?php if (($user['is_read'] == "no") && ($user['chat_message'] != "Click here to start chat.") && $user['is_received']): ?>
                                       <span class="unread-dot"></span>
                                    <?php endif; ?>
                                 </div>

                              </div>

                           </div>

                        </a>
                     </li>
                  <?php } ?>
                  </li>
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
</div>