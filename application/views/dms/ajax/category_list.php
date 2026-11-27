<ul class="ul_list" id="ul_list">
    <li <?php $cat="All";  ?>class="knowledge_guides" ><a href="<?=base_url('DMS/iec/'.$cat);?>">All</a><span class="edits_icons" ></span></li>
<?php
if (isset($categories) && !empty($categories)) {
    $i = 1;
    foreach ($categories as $category) { 
        //print_r($categories); 
?>
    <li ><a href="<?=base_url('DMS/iec/'.$category->category_id);?>"><?=$category->category_name?></a><span class="edits_icons" onClick="showPopup1(<?php echo $category->category_id; ?>)"><a href="#"><i class="fa fa-edit color_white"></i> </a></span></li>
        <section class="edit_pop_up" id="active_type<?php echo $category->category_id; ?>" style="display: none;">
            <form id="edit_category_form<?php echo $category->category_id; ?>" class="outer-repeater float-none" action="<?= base_url('DMS/insertAndUpdateIecCategory/'.$category->category_id); ?>" method="POST" onsubmit="return validateForm()">
                <input type="hidden" class="txt_csrfname" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>"> 
                <h3>Edit IEC category<?php //echo $category->category_id; ?></h3>
                <p class="edit-flash-message">
                </p>
                <div class="col-md-12">
                <div class="row">
                    <div class="col-md-5 pd_left">
                        <label style="text-align: left;width: 200px;">IEC Category Name</label>
                    </div>
                    <div class="col-md-7 pd_left">
                        <input type="hidden" name="category_edit_id" value="<?php echo $category->category_id; ?>" placeholder="Title" class="form-control" id="edit_category_id<?php echo $category->category_id; ?>">
                        <input type="text" name="category_name" value="<?php echo $category->category_name; ?>" placeholder="Title" class="form-control" id="edit_category_name<?php echo $category->category_id; ?>">
                        <span id="error_edit_category_name<?php echo $category->category_id; ?>" class="text-danger"></span>
                    </div>
                </div>
                </div>
                <div class="row">
                <div class="col-md-12">
                    <div class="row mt-2">
                        <div class="col-md-5" style="text-align: left;">
                            <label style="color: Black;">Status</label>
                        </div>
                        <div class="col-md-7" style="    margin-left: -7px;">
                            <div class="btn-group btn-toggle">
                                <div class="switch-field">
                                    <input type="radio" id="edit_category_status<?php echo $category->category_id; ?>" name="category_status" value="1">
                                    <label for="edit_category_status<?php echo $category->category_id; ?>" class="button_type active_new" id="active1<?php echo $category->category_id; ?>" onClick="showActiveRadio(<?php echo $category->category_id; ?>)">Active</label>
                                    <input type="radio" id="edit_category_status_<?php echo $category->category_id; ?>"  name="category_status" value="0">
                                    <label for="edit_category_status_<?php echo $category->category_id; ?>" class="button_type" id="inactive1<?php echo $category->category_id; ?>" onClick="showInactiveRadio(<?php echo $category->category_id; ?>)">Inactive</label>
                                </div>
                            </div>
                            <!-- <input type="radio" name= "category_status" id="edit_category_status<?php echo $category->category_id; ?>"   value="1" <?php if($category->category_status==1) { ?> checked="checked" <?php } ?>>Active
                            <input type="radio"  name= "category_status" id="edit_category_status<?php echo $category->category_id; ?>"   value="0">Inactive -->
                        </div>
                    </div>
                </div>
                </div>
                <div class="row " style="text-align: center;">
                <div class="col-md-4"></div>
                <div class="col-md-2 mt-2 left_p">
                    <div class="tool_tip_hov" style="padding:2px;">
                        <i class="fa fa-check" aria-hidden="true" id="edit_category" onClick="edit_category(<?php echo $category->category_id; ?>)">
                        <div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
                            <div class="tooltips_hover">
                                <div class="tooltiptext" style="width:118px;padding:0px; background-color: #ffa000; top: 18px; left: 0!important;z-index: 99;">Edit Category
                                </div>
                            </div>
                        </div>
                        </i>
                    </div>
                </div>
                <div class="col-md-2 mt-2 right_p">
                    <div class="tool_tip_hov" style="padding:2px;">
                        <i class="fa fa-times edit_close_icon" aria-hidden="true">
                        <div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
                            <div class="tooltips_hover">
                                <div class="tooltiptext" style="width:118px;padding:3px; background-color: #ffa000; top: 18px; left: 0!important;z-index: 99;">Close without saving
                                </div>
                            </div>
                        </div>
                        </i>              
                    </div>
                </div>
                <div class="col-md-4"></div>
            </div>
            </form>
        </section>
    <?php
    $i++;
        } 
    } 
    ?>
                                        <!-- <li>New &  <span class="list_edits_icons"><a href="#"><i class="fa fa-edit color_white"></i> </a></span></li>
                                        <li>Press Kits  <span class="list_edits_icons"><a href="#"><i class="fa fa-edit color_white"></i> </a></span></li>
                                        <li>Brochures  <span class="list_edits_icons"><a href="#"><i class="fa fa-edit color_white"></i> </a></span></li>
                                        <li>Promotion Activities  <span class="list_edits_icons"><a href="#"><i class="fa fa-edit color_white"></i> </a></span></li> -->
</ul>