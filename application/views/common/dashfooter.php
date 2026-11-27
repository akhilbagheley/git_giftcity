 <footer class="footer">
     <div class="container-fluid">
         <div class="row">
             <div class="col-sm-12 text-center">
                 &copy; <script>
                     document.write(new Date().getFullYear())
                 </script> GIFT City, Government of Gujarat.
             </div>
         </div>
     </div>
 </footer>

 <!-- Recent Activity Button -->
<a href="javascript:void(0);" class="recent__activity__btn d-none" id="recentActivityBtn">
    <?php 

    $actionRequired = get_user_alertNotification($this->session->userdata('cv_user_id')) ?>
     <i class="fas fa-history"></i> <span class="btn__text"><?=count($actionRequired)?> Action Required</span>
 </a>

 <!-- Dialog Box -->
 <div id="activityBox" class="recent__activity__card">
     <div class="activity__header">
         <h3 class="activity__title">Action Required</h3>
         <span class="activity__close__btn" id="closeBtn"><i class="fa-regular fa-circle-xmark"></i></span>
     </div>
     <div class="activity__card__body">
         <div class="widget-timeline custom_scrollbar">
             <ul class="timeline">
                <?php if(!empty($actionRequired) && count($actionRequired)> 0){
                    foreach($actionRequired as $key => $records){
                        if($key < 10){
                        
                        ?>
                        <li>
                            <div class="timeline-badge <?=($records->is_read==1)?'primary':'danger'?>"></div>
                            <div class="timeline-panel text-muted" href="javascript:void(0);" data-discover="true">
                                <span><?=date('d-m-Y',strtotime($records->created_on))?></span>
                                <h6 class="mb-0"><?=$records->action_type?> <strong class="text-info"></strong></h6>
                                <p class="mb-0"><?=$records->action?></p>
                    </div>
                        </li>
                  <?php }  }
                } ?>
                 
             </ul>

         </div>
     </div>
    <div class="reset-panel">
        <div class="copyrights-accessibility">
           <a href="<?=base_url('dashboard/usersActionRequiredlist')?>" class="view__all__btn"> 
                <i class="fa-solid fa-eye"></i><span class="btn-text">View All</span>
           </a>
        </div>
    </div>
 </div>