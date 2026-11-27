 <div class="chat-body-wrapper chat-wrapper-card">
    <div class="chat-sidebar-header bg-primary-sidebar">
       <div class="user-profile">
          <img src="<?= base_url('assets/public/images/user.jpg') ?>"
             class="img-fluid rounded-circle"
             alt="User Profile" />
       </div>

       <h2 class="user-info-name text-light">
          <?php if ($this->session->userdata('cv_user_id') != 1): ?>
             <!-- NORMAL USER -->
             Support Admin
             <span class="user-status stats-point active__stats">
                Online
             </span>
          <?php else: ?>
             <!-- ADMIN -->
             <?= !empty($activeUser['user_name']) ? htmlspecialchars($activeUser['user_name']) : 'Select a User' ?>
             <span class="user-status stats-point 
    <?= ($activeUser['is_login'] == 'yes')
                  ? 'active__stats'
                  : 'offline__stats inactive__stats' ?>">
                <?= ($activeUser['is_login'] == 'yes') ? 'Active now' : 'Offline' ?>
             </span>

          <?php endif; ?>
       </h2>
       <?php if ($this->session->userdata('cv_user_id') == 1): ?>
       <div class="chat-toggle-btn">
          <i class="fa fa-bars"></i>
       </div>
       <?php endif; ?>
    </div>

    <div class="message-inner-body">
       <div class="chat-conversation custom_scrollbar" id="internal-chat">
          <div class="message-list-wrapper">
             <div class="simplebar-content-wrapper">
                <ul id="current-messages" data-maxId="<?= $maxId ?>" class="simplebar-content chat-list-view">
                   <?php include "internal-chat.php" ?>
                </ul>
             </div>
          </div>
       </div>
       <form id="messagesForm" class="typing-message-area">
          <div class="text-area-toolbar send-message-area">
             <div class="text-field-input text-input-icon">
                <textarea class="form-control" rows="1" name="msgBox" id="msgBox" placeholder="Enter Message..."></textarea>
                <div class="chat-input-links">
                   <label class="attached-file-links" for="attachment">
                      <span class="mdi mdi-attachment icon-attached" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add Files"></span>
                      <input type="file" id="attachment" name="attachment[]" style="display:none" multiple />
                   </label>
                </div>
             </div>
             <div class="btn-toolbar">
                <button type="submit" class="btn btn-primary chat-send postMessage"> <i class="mdi mdi-send"></i><span class="btn-text">Send</span></button>
             </div>
          </div>
          <div class="file-uploaded-label file" style="display: none">
             <p class="text-file-label mb-0"><i class="fa fa-files-o"></i>Files :</p>
             <span class="fileUploaded"></span>
          </div>

       </form>
    </div>
 </div>