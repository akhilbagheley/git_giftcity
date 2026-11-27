<ul class="ul_list" >
                                        <?php
                                        if (isset($inactive_categories) && !empty($inactive_categories)) {
                                           $i = 1;
                                            foreach ($inactive_categories as $inactive_category) { 
                                                //print_r($categories); 
                                        ?><input type="hidden" value="<?php echo $inactive_category->category_id; ?>" id="cat_id">
                                            <li style="color: white;"><?=$inactive_category->category_name?>     
                                                <span class="list_edits_icons"  onClick="showPopup(<?php echo $inactive_category->category_id; ?>)">
                                                    <a href="#"><i class="fa fa-edit color_white"></i> </a>
                                                 </span>
                                            </li>
                                        <?php
                                       $i++;
                                               } 
                                           } 
                                        ?>
                                        </ul>
                                        <?php
                                       if (isset($inactive_categories) && !empty($inactive_categories)) {
                                        $i = 1;
                                        foreach ($inactive_categories as $inactive_category) { 
                                                //print_r($categories); 
                                        ?>
                                        <section class="inactive_type" id="inactive_type<?php echo $inactive_category->category_id; ?>" style="display: none;">
                                            <h4 class="text-center">Edit IEC category<?php // echo $inactive_category->category_id; ?></h4>
                                            <form id="edit_category_form<?php echo $inactive_category->category_id; ?>" class="outer-repeater float-none" action="<?= base_url('DMS/insertAndUpdateIecCategory/'.$inactive_category->category_id); ?>" method="POST" onsubmit="return validateForm()">      
                                            <input type="hidden" class="txt_csrfname" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>"> 
                                           <div class="">
                                               <div class="row">
                                                    <div class="col-md-5 ">
                                                        <label style="text-align: left;width: 200px;">IEC Category Name</label>
                                                    </div>
                                                    <div class="col-md-7 pd_left">
                                                    <input type="hidden" name="category_edit_id" value="<?php echo $inactive_category->category_id; ?>" placeholder="Title" class="form-control" id="edit_category_id<?php echo $inactive_category->category_id; ?>">
                                                       <input type="text" name="category_name" placeholder="Title" class="form-control" value="<?=$inactive_category->category_name?>">
                                                   </div>
                                               </div>
                                               <div class="">
                                                   <div class="row mt-2">
                                                       <div class="col-md-5" style="text-align: left;">
                                                           <label>Status</label>
                                                       </div>
                                                       <div class="col-md-7 pd_left">
                                                            <div class="btn-group btn-toggle">
                                                                <div class="switch-field">
                                                                    <input type="radio" id="edit_category_status<?php echo $inactive_category->category_id; ?>" name= "category_status" value="1">
                                                                    <label for="edit_category_status<?php echo $inactive_category->category_id; ?>" class="button_type" id="active1<?php echo $inactive_category->category_id; ?>" onClick="showActiveRadio(<?php echo $inactive_category->category_id; ?>)">Active</label>
                                                                    <input type="radio" id="edit_category_status_<?php echo $inactive_category->category_id; ?>" name= "category_status" value="0">
                                                                    <label for="edit_category_status_<?php echo $inactive_category->category_id; ?>" class="button_type active_new" id="inactive1<?php echo $inactive_category->category_id; ?>" onClick="showInactiveRadio(<?php echo $inactive_category->category_id; ?>)">Inactive</label>
                                                                </div>
                                                            </div>
                                                       </div>
                                                   </div>
                                               </div>
                                               <div class="row" style="text-align: center; display: contents;">
                                                 <!--   <div class="col-md-12 mt-2">
                                                        <i class="fa fa-check" aria-hidden="true"></i>
                                                        <i class="fa fa-times inactive_close_icon" aria-hidden="true"></i>
                                                    </div> -->
                                                    <div class="col-md-12 mt-2" style="display: flex;padding: 0px 77px 0px 148px;">
													   	<div class="tool_tip_hov" style="padding:2px;">
													        <i class="fa fa-check" aria-hidden="true" onClick="edit_category(<?php echo $inactive_category->category_id; ?>)">
													        	<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
													                <div class="tooltips_hover">
													                    <div class="tooltiptext" style="width:118px;padding:0px; background-color: #ffa000; top: 18px; left: 0!important;z-index: 99;">Edit Category
													                    </div>
													                </div>
													            </div>
													        </i>
													    </div>
													    <div class="tool_tip_hov" style="padding:2px;">
													        <i class="fa fa-times inactive_close_icon" aria-hidden="true" >
													        	<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
													                <div class="tooltips_hover">
													                    <div class="tooltiptext" style="width:118px;padding:3px; background-color: #ffa000; top: 18px; left: 0!important;z-index: 99;">Close without saving
													                    </div>
													                </div>
													            </div>
													        </i>
													    </div>
													</div>

                                               </div>
                                           </div>
                                        </form>
                                        </section>
                                        <?php
                                        $i++;
                                               } 
                                           } 
                                        ?>