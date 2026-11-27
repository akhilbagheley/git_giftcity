<div class="w-100 user-chat" style="border-radius: 10px 10px 0px 0px;">
   <div class="card" style="border-radius: 10px 10px 0px 0px;">
      <div class="p-2 border-bottom text-nowrap" style="border-radius: 10px 10px 0px 0px;background: #6a0d0c;">
         <div class="row">
            <div class="col-md-4 col-9">
               <!-- <h5 class="font-size-15 mb-1 text-light">Construction Site - Updated Activity</h5> -->
               <!--  <?= $activeUser['user_name'] ?> <p class="text-muted mb-0"><i class="mdi mdi-circle text-success align-middle mr-1"></i> Active now</p> -->
               <!-- my code -->
               <div class="col-md-4 col-9">
                  <div class="media">
                     <div class="mr-3 align-self-center">
                        <!-- Profile Picture -->
                        <img src="<?= base_url('assets/public/images/user.jpg') ?>" class="avatar-xs rounded-circle" alt="">
                     </div>
                     <div class="media-body">
                        <?php if ($this->session->userdata('cv_user_id') != 1): ?>
                           <!-- NORMAL USER: Always sees "Admin" -->
                           <h5 class="font-size-15 mb-1 text-light">Support Admin</h5>
                           <p class="text-white-50 mb-0 small">
                              <i class="mdi mdi-circle text-success align-middle mr-1"></i> Online
                           </p>
                        <?php else: ?>
                           <!-- ADMIN: Sees the name of the user they clicked on -->
                           <h5 class="font-size-15 mb-1 text-light">
                              <?= !empty($activeUser['user_name']) ? htmlspecialchars($activeUser['user_name']) : 'Select a User' ?>
                           </h5>
                           <p class="text-white-50 mb-0 small">
                              <i class="mdi mdi-circle <?= ($activeUser['is_login'] == 'yes') ? 'text-success' : 'text-secondary' ?> align-middle mr-1"></i>
                              <?= ($activeUser['is_login'] == 'yes') ? 'Active now' : 'Offline' ?>
                           </p>
                        <?php endif; ?>
                     </div>
                  </div>
               </div>

               <!-- end of my code -->
            </div>
         </div>
      </div>
      <div>
         <div class="chat-conversation p-3" style="max-height: 285px;" id="internal-chat">
            <ul class="list-unstyled mb-0" style="max-height: 486px;">
               <div class="simplebar-content-wrapper" style="height: auto;">
                  <div id="current-messages" data-maxId="<?= $maxId ?>" class="simplebar-content" style="overflow-y: auto;padding: 4px;min-height: 270px;max-height: 30px;overflow-x: hidden;">
                     <?php include "internal-chat.php" ?>
                  </div>
               </div>
            </ul>
         </div>
         <form id="messagesForm">
            <div class="p-3 chat-input-section">
               <span class="file" style="display: none"><strong>FILES: </strong><span class="fileUploaded"></span></span>
               <div class="row">
                  <div class="col">

                     <div class="position-relative">
                        <!-- <input type="text" class="form-control chat-input" placeholder="Enter Message..."> -->

                        <textarea class="form-control chat-input" rows="1" name="msgBox" id="msgBox" placeholder="Enter Message..."></textarea>
                        <div class="chat-input-links">
                           <label for="attachment">
                              <span class="mdi mdi-attachment" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add Files" style="font-size: 24px; color: #556ee6;cursor: pointer;"></span>
                              <input type="file" id="attachment" name="attachment[]" style="display:none" multiple>
                           </label>

                        </div>
                     </div>
                  </div>
                  <div class="col-auto">
                     <button type="submit" class="btn btn-primary btn-rounded chat-send w-md waves-effect waves-light postMessage"><span class="d-none d-sm-inline-block mr-2">Send</span> <i class="mdi mdi-send"></i></button>
                  </div>
               </div>
            </div>
         </form>
      </div>
   </div>
</div>