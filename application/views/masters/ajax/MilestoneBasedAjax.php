	<table class="table task_table_list" id="html_ajax_milestone_based">
			<thead class="thead-dark text-center">
				<tr>
					<th scope="col" style="width: 5%;">S.No.</th>
					<th scope="col" style="text-align: left;    width: 80%;">Payment Milestones</th>
					<th style="width: 15%;text-align: left;" scope="col">% of Payment</th>
				</tr>
			</thead>
			<tbody id="milestone_based_add_row">
				<?php 
					if(!empty($milestoneList)){ $i=0;
						foreach($milestoneList as $dataVal){ $i++; 
							$invoideGenerateCount = $this->CommonMdl->fetchNumRows('tbl_project_invoice_paid_milestone',array('is_delete'=>0, 'fund_milestone_id'=>$dataVal->fund_milestone_id));
						?>
						
						<tr id="milestone_based_tbl" class="milestone_based_cls <?php if($invoideGenerateCount>0){ echo 'grayoutcls';} ?>" >
							<span>
							<th scope="col" width="5%" class="mile_based_sr text-center"><?php echo $i; ?></th>
							<?php if($invoideGenerateCount>0){ ?>
								<input type="hidden" name="locked_fund_milestone_id[]" value="<?php echo $dataVal->fund_milestone_id; ?>">
							<?php } ?>
							<input type="hidden" name="milestone_based_edit_id[]" value="<?php echo $dataVal->fund_milestone_id; ?>">
							<td class="paymilestone" width="80%" scope="col" style="<?php if($invoideGenerateCount>0){ echo 'pointer-events: none';}?>" ><input type="text" name="milestone_based_name[]" value="<?php echo $dataVal->milestone_name; ?>" placeholder="Milestone name" class="form-control milestone_based_name"><div class="err_cls_txt" id="err_milestone_based_name"></div></td>
							<td scope="col" width="12%" style="width: 10%; <?php if($invoideGenerateCount>0){ echo 'pointer-events: none';}?>"><input type="text" name="milestone_based_per[]" id="milestone_based_per"  value="<?php echo $dataVal->milestone_per; ?>" placeholder="" class="form-control milestone_based_per decimaltwo"><div class="err_cls_txt" id="err_milestone_based_per"></div></td>
							
							<td scope="col" width="6%" class="treeview__level-btns sub_task_floors">
								<div class="btn btn-default btn-sm level-add mile_based_add tool_tip_hov">
									<span class="fa fa-plus" style="display:<?php if(count($milestoneList)==$i){echo 'block';}else{ echo 'none'; } ?>">
										<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
											<div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 85px;  top: 22px; left: 0!important; font-size: 12px;background: #000; padding: 5px;">Add milestone</div></div>
										</div>
									</span>
								</div> 
								<div class="btn btn-default btn-sm level-remove mile_based_remove tool_tip_hov"  style="display:<?php if(count($milestoneList)!=1){echo 'block;';}else{ echo 'none; '; } ?> <?php if($invoideGenerateCount>0){ echo 'pointer-events: none';}?>">
									<span class="fa fa-trash text-danger">
										<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
											<div class="tooltips_hover">
												<div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; left: 0!important; font-size: 12px; padding: 5px;background: #000;">Delete milestone</div>
											</div>
										</div>
									</span>
								</div>  
							</td>
						</tr>
						
						<tr class="milestone_based_cls <?php if($invoideGenerateCount>0){ echo 'grayoutcls';}?>" style="<?php if($invoideGenerateCount>0){ echo 'pointer-events: none';}?>"><td>
							<table class="task_table_list 33">
								<thead>
									<tr>
										<th style="width: 7%"></th>
										<th style="width: 13%"><label><b>Milestone Level</b></label></th>
										<th style="width: 30%"><label><b>Task/Activities Included</b></label></th>
										<th style="width: 13%"><label><b>Monitor Progress</b></label></th>
										<th style="width: 32%"><label><b>Progress Target(in %)</b></label></th>
									</tr>
								</thead>
								
								<tbody id="milestone_based_add_row_child" class="milestone_based_add_row_child_<?=$i;?>">
									<input type="hidden" class="parent_unique_id" name="parent_unique_id[]" value="<?=$i;?>">
									<?php
										$fund_milestone_id = $dataVal->fund_milestone_id;
										$milestoneCriteriaList = $this->CommonMdl->getResult('tbl_project_fund_milestone_criteria','*',array('is_delete'=>0,'fund_milestone_id'=>$fund_milestone_id));
										if(!empty($milestoneCriteriaList)){ $k=0;
											foreach($milestoneCriteriaList as $dataValChild){ $k++;
											?>
											<tr id="milestone_based_tbl_child" class="milestone_based_cls_child" style="border: none;">
												<td style="border:none;font-weight: 700;width: 7%;">Criteria <span class="mile_based_sr_child"><?=$k; ?> </span> </td>
												<td width="13%" style="width: 14.5%;">
													<select class="activity_critical form-control milestone_label selectRaise" name="milestone_label_<?=$i;?>[]" id="milestone_label">
														<option value="project" <?php if(($dataValChild->milestone_label=='project')){ echo 'selected'; } ?>> Stage</option>
														<option value="task" <?php if(($dataValChild->milestone_label=='task')){ echo 'selected'; } ?>>Task</option>
														<option value="activity" <?php if(($dataValChild->milestone_label=='activity')){ echo 'selected'; } ?>>Activity</option>
													</select>
													<span class="err_cls" id="err_milestone_label" style="color:red"> </span>
												</td>
												<td width="40%" class="task_activity_opr" style="width: 31.5% !important; <?php if($dataValChild->milestone_label=='project'){ echo 'pointer-events: none';}?>">
													<input type="hidden" name="tasks_activitys_ids_<?=$i;?>[]" id="hidden_<?=$i.$k;?>" value="<?php echo $dataValChild->tasks_activity_ids; ?>">
													<input style="padding-left:10px;padding-right: 20px; <?php if(@$dataValChild->milestone_label=='project'){ echo ' background: #cacaca !important;'; } ?>"type="text" name="tasks_activitys_<?=$i;?>[]" id="<?=$i.$k; ?>" value="<?php echo $dataValChild->tasks_activity_name; ?>" title="<?php echo $dataValChild->tasks_activity_name; ?>" placeholder="" class="form-control tasks_activitys" style="position: relative;top: 8px;">
													<i class="fa fa-edit icon taskActMdlBtn red-tooltip"  title="Click to select task/activity" data-row_uniqid="<?=$i.$k;?>" data-valtype="<?php echo $dataValChild->milestone_label;?>" data-toggle="modal" style="top: -24px; position: relative; right: left; left: 110px; cursor:pointer;"></i>
													<div class="err_cls_txt" id="err_tasks_activitys"></div>
												</td>
												<td scope="col" width="13%" style="width: 13.5%;padding-left: 3px !important;">
													<select class="activity_critical form-control monitor_progress selectRaise" name="monitor_progress_<?=$i;?>[]" id="monitor_progress">
														<option value="" >--select--</option>
														<option value="physical" <?php if(($dataValChild->monitor_progress=='physical')){ echo 'selected'; } ?>>Physical</option>
														<option value="financial" <?php if(($dataValChild->monitor_progress=='financial')){ echo 'selected'; } ?>> Financial</option>
													</select>
													<span class="err_cls mt-1" id="err_monitor_progress" style="color:red"> </span>
												</td>
												<td scope="col" width="12%" style="width: 29%;"><input type="text" name="target_progress_<?=$i;?>[]" id="target_progress" value="<?php echo $dataValChild->target_progress; ?>" placeholder="" class="form-control target_progress decimaltwo"><div class="err_cls_txt" id="err_target_progress"></div></td>
												
												<td class="spillsec">
													<div class="btn btn-default btn-sm level-remove mile_based_remove_child tool_tip_hov" style="display:<?php if(count($milestoneCriteriaList)!=$k){echo 'block';}else{ echo 'none'; } ?>">
														<span class="fa fa-trash text-danger" >
															<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
																<div class="tooltips_hover">
																	<div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; background: #000;left: 0!important; font-size: 12px; padding: 5px;">Delete criteria</div>
																</div>
															</div>
														</span>
													</div>
													<div class="btn btn-default btn-sm level-add mile_based_add_child tool_tip_hov" style="display:<?php if(count($milestoneCriteriaList)==$k){echo 'block';}else{ echo 'none'; } ?>">
														<span class="fa fa-plus">
															<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
																<div class="tooltips_hover">
																	<div class="tooltiptext" style="border-radius: 4px; width: 85px;  top: 22px; left: 0!important; font-size: 12px;background: #000; padding: 5px;">Add criteria</div>
																</div>
															</div>
														</span>
													</div>
												</td>
											</tr>
										<?php } } ?>
								</tbody>
							</table>
						</td></tr>
					<?php } }else{ ?>
					
					<tr id="milestone_based_tbl" class="milestone_based_cls">
						<th scope="col" width="5%" class="mile_based_sr text-center">1</th>
						<td class="paymilestone" width="80%" scope="col"><input type="text" name="milestone_based_name[]" placeholder="Milestone name" class="form-control milestone_based_name"><div class="err_cls_txt" id="err_milestone_based_name"></div></td>
						<td scope="col" width="12%" style="width: 10%;"><input type="text" name="milestone_based_per[]" id="milestone_based_per" placeholder="" class="form-control milestone_based_per decimaltwo"><div class="err_cls_txt" id="err_milestone_based_per"></div></td>
						<td scope="col" width="6%" class="treeview__level-btns sub_task_floors">
							<div class="btn btn-default btn-sm level-add mile_based_add tool_tip_hov">
								<span class="fa fa-plus">
									<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
										<div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 85px;  top: 22px; left: 0!important; font-size: 12px;background: #000; padding: 5px;">Add milestone</div></div>
									</div>
								</span>
							</div> 
						<div class="btn btn-default btn-sm level-remove mile_based_remove tool_tip_hov" style="display:none;"><span class="fa fa-trash text-danger"><div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;"><div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; left: 0!important; font-size: 12px; padding: 5px;background: #000;">Delete milestone</div></div></div></span></span></div>  
					</td>
				</tr>
				
				<tr class="milestone_based_cls task_table_list"><td>
					<table>
						<thead>
							<tr>
								<th style="width: 7%"></th>
								<th style="width: 13%"><label><b>Milestone Level</b></label></th>
								<th style="width: 30%"><label><b>Task/Activities Included</b></label></th>
								<th style="width: 13%"><label><b>Monitor Progress</b></label></th>
								<th style="width: 32%"><label><b>Progress Target(in %)</b></label></th>
							</tr>
						</thead>	
						<tbody id="milestone_based_add_row_child" class="milestone_based_add_row_child_333">
							<input type="hidden" class="parent_unique_id" name="parent_unique_id[]" value="333">
							<tr id="milestone_based_tbl_child" class="milestone_based_cls_child" style="border: none;">
								<td style="border:none;font-weight: 700;width: 7%;">Criteria <span class="mile_based_sr_child">1 </span> </td>
								<td width="13%" style="width: 14.5%;">
									<select class="activity_critical form-control milestone_label selectRaise" name="milestone_label_333[]" id="milestone_label">
										<option value="project"> Stage</option>
										<option value="task">Task</option>
										<option value="activity">Activity</option>
									</select>
									<span class="err_cls" id="err_milestone_label" style="color:red"> </span>
								</td>
								<td width="40%" class="task_activity_opr" style="pointer-events: none; width: 31.4% !important; padding-left: 0px !important;">
									<input type="hidden" name="tasks_activitys_ids_333[]" id="hidden_111">
									<input style="padding-left:10px;padding-right: 20px;height: 33px; background: #cacaca !important;"type="text" name="tasks_activitys_333[]" id="111" placeholder="" class="form-control tasks_activitys" style="position: relative;top: 8px;" readonly>
									<i class="fa fa-edit icon taskActMdlBtn red-tooltip" data-placement="bottom"  title="Click to select task/activity" data-row_uniqid="111" data-valtype="task" data-toggle="modal" style="top: -24px; position: relative; right: left; left: 110px; cursor:pointer;"></i>
									<div class="err_cls_txt" id="err_tasks_activitys"></div>
								</td>
								<td scope="col" width="13%" style="    width: 13.5%;padding-left: 3px !important;">
									<select class="activity_critical form-control monitor_progress selectRaise" name="monitor_progress_333[]" id="monitor_progress">
										<option value="" >--select--</option>
										<option value="physical">Physical</option>
										<option value="financial"> Financial</option>
									</select>
									<span class="err_cls mt-1" id="err_monitor_progress" style="color:red"> </span>
								</td>
								<td scope="col" width="12%" style="width: 29%;"><input type="text" name="target_progress_333[]" id="target_progress" placeholder="" class="form-control target_progress decimaltwo"><div class="err_cls_txt" id="err_target_progress"></div></td>
								<td class="spillsec">
									<div class="btn btn-default btn-sm level-remove mile_based_remove_child tool_tip_hov" style="display:none;">
										<span class="fa fa-trash text-danger">
											<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
												<div class="tooltips_hover">
													<div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; background: #000;left: 0!important; font-size: 12px; padding: 5px;">Delete criteria</div>
												</div>
											</div>
										</span>
									</div>
									<div class="btn btn-default btn-sm level-add mile_based_add_child tool_tip_hov">
										<span class="fa fa-plus">
											<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
												<div class="tooltips_hover">
													<div class="tooltiptext" style="border-radius: 4px; width: 85px;  top: 22px; left: 0!important; font-size: 12px;background: #000; padding: 5px;">Add criteria</div>
												</div>
											</div>
										</span>
									</div>
								</td>
							</tr>
						</tbody>
					</table>
				</td></tr>
				<!-- start here -->
				<!-- end here -->
				
			<?php } ?>					
		</tbody>
	</table>
