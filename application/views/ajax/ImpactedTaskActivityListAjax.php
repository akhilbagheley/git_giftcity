		 <div class="modal-header bg-primary p-2" style="background: #6a0d0c !important;">
			<h5 class="modal-title text-light">Impacted Tasks/Activites</h4>
			<button type="button" class="close" data-dismiss="modal">&times;</button>
		 </div>
	<?php if(!empty($impacted_task_arr) || !empty($impacted_activity_arr)){ ?>

            <div class="modal-body">
                <div class="row">                   
                  <div class="col-sm-12 mt-1"><span id="error_user_privilage" class="text-danger"></span></div>
                    <div class="col-md-12">
                        <div class="row" style="max-height: 300px; overflow-y: auto;">
                           <div class="col-md-12">
				<?php if(!empty($impacted_task_arr)){ ?> 
                         <div class="col-md-12"> 
                           <h5> Task List</h5>
                         </div>
                         <table id="task" style="width:1024px" class="datatable table table-striped table-bordered task_table_list">
                              <thead>
                                 <tr>
                                    <th>S.No.</th>
                                    <th style="width: 40%">Task Name</th>
                                    <th class="text-center">Start Date</th>
                                    <th class="text-center">End Date</th>
                                    <th class="text-center">New Start Date</th>
                                    <th class="text-center">New End Date</th>
                                 </tr>
                              </thead>
                              <tbody id="ajax_list">
						<?php $k=0;
							foreach($impacted_task_arr as $impVal){ $k++; ?>
                                 <tr class="user-dynamic-37">
                                    <td class=""><?php echo $k; ?> </td>
                                    <td class=""  title="<?php echo $impVal['path']; ?>"><?php echo $impVal['task_title']; ?></td>
                                    <td class="text-center"><?php echo $impVal['task_start_date']; ?></td>
                                    <td class="text-center"><?php echo $impVal['task_end_date']; ?></td>
                                    <td class="text-center"><?php if($impVal['task_start_date_new']!=''){ echo $impVal['task_start_date_new'];}else{ echo '-';} ?></td>
                                    <td class="text-center"><?php if($impVal['task_end_date_new']!=''){ echo $impVal['task_end_date_new'];}else{ echo '-';} ?></td>
                                 </tr>
						<?php } ?>	 
                              </tbody>
                           </table> 
						<?php } ?> 
					<?php if(!empty($impacted_activity_arr)){ ?>  
                          <div class="col-md-12 mt-2 p-0"> 
                           <h5> Activity List</h5>
                         </div>                    
                           <table style="width:1024px" id="activity" class="datatable table table-striped table-bordered task_table_list">
                              <thead>
                                 <tr>
                                    <th>S.No.</th>
                                    <th style="width: 40%">Activity Name</th>
                                    <th class="text-center">Start Date</th>
                                    <th class="text-center">End Date</th>
                                    <th class="text-center">New Start Date</th>
                                    <th class="text-center">New End Date</th>
                                 </tr>
                              </thead>
                              <tbody id="ajax_list">
					<?php $k=0;
						foreach($impacted_activity_arr as $impVal){ $k++; ?>  
                                 <tr class="user-dynamic-37">
									<td class=""><?php echo $k; ?> </td>
                                    <td class=""  title="<?php echo $impVal['path']; ?>"><?php echo $impVal['activity_title']; ?></td>
                                    <td class="text-center"><?php echo $impVal['activity_start_date']; ?></td>
                                    <td class="text-center"><?php echo $impVal['activity_end_date']; ?></td>
                                    <td class="text-center"><?php if($impVal['activity_start_date_new']!=''){ echo $impVal['activity_start_date_new'];}else{ echo '-';} ?></td>
                                    <td class="text-center"><?php if($impVal['activity_end_date_new']!=''){ echo $impVal['activity_end_date_new'];}else{ echo '-';} ?></td>
                                 </tr>
						<?php } ?> 
                              </tbody>
                           </table>   
					<?php } ?> 
                           </div> 
                        </div>
                    </div>   
                </div>
            </div>
	<?php }else{ ?>
			<div class="modal-body">
                <div class="row">                   
                  <div class="col-sm-12 mt-1"><span id="error_user_privilage" class="text-danger"></span></div>
                    <div class="col-md-12">
                        <div class="row" style="max-height: 300px; overflow-y: auto;">
                           <div class="col-md-12 items-align-center text-center text-light ">
								<i class=" fa fa-info-circle fa-4x"></i>
							   <h5 class="text-center text-light"> Not Any Impacted Tasks/Activites </h5>
                         </div> 
                        </div>
                    </div>   
                </div>
            </div>
			
	<?php } ?>
            <div class="modal-footer text-center">
				
				<?php if(!empty($impacted_task_arr) && !empty($impacted_activity_arr)){ ?>
					<span class=""><sup>*</sup> <?php echo count($impacted_task_arr); ?> tasks and <?php echo count($impacted_activity_arr); ?> activities will be impacted by this action. Do you want to proceed?</span>
				<?php } elseif(!empty($impacted_task_arr)){ ?>
					<span class=""><sup>*</sup> <?php echo count($impacted_task_arr); ?> tasks will be impacted by this action. Do you want to proceed?</span>
				<?php } elseif(!empty($impacted_activity_arr)){ ?>
					<span class=""><sup>*</sup> <?php echo count($impacted_activity_arr); ?> activities will be impacted by this action. Do you want to proceed?</span>
				<?php } ?>
			   <img id="load_icon_confirm" src="<?=base_url('assets/public/loading_icon.gif');?>" class="menu-icon">
                <button type="button" class="btn btn-primary text-center user_privilege_btn" id="change_confirm" >Confirm</button>
				<button type="button" class="btn btn-primary text-center user_privilege_btn" id="change_cancel" >Cancel</button>
				
		   </div>
			
			<script>
				$("#load_icon_confirm").hide();

       
			</script>