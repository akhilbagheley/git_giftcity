<?php $adminFlag = userPermission('tts_admin');
// echo "ss->".$adminFlag;die;
$readonly = '';
$readonlyVal = '';
$basicDisabled = '';
if (isset($adminFlag) && $adminFlag != 1) {
    $readonly = ""; //basicInformationReadOnly
    $readonlyVal = ''; //readonly
    $basicDisabled = '';
}
?>

 <?php
$selected_priority = (isset($project->project_priority) && !empty($project->project_priority)) 
    ? $project->project_priority 
    : '';
?>
<div class="card-body">
     <div class="card custom-card simhasth-c mb-3">
                <div class="card-header p-2">
                    <h2 class="card-title"><?= $this->lang->line('project_features_list') ?></h2>
                </div>
                <div class="card-body p-2">
                    <div class="list-add-table-view">
                        <table class=" table table-striped table-bordered table-sm task_table_list">
                            <thead class=" text-left col-md-12">
                                <tr>
                                    <th scope="col" class="sno" width="3%"><?= $this->lang->line('s_no') ?></th>
                                    <th scope="col" class="text-left" width="30%"><?= $this->lang->line('project_features') ?></th>
                                    <th scope="col" width="5%"><?= $this->lang->line('action') ?></th>
                                </tr>
                            </thead>
                            <tbody class="project_features_rows" id="project_features_rows">
                                <?php

                                if (isset($project_feature) && !empty($project_feature)) {
                                    $i = 0;
                                    foreach ($project_feature as $projectFeaturesData) {
                                        $i++; ?>
                                        <tr class="tr_project_features" data-rowid="<?php echo $projectFeaturesData->id; ?>">
                                            <td><span class="project_features_sr"><?php echo $i; ?> </span></td>
                                            <td class="text-left"><?php echo $projectFeaturesData->project_features; ?> </td>
                                            <td>
                                                <div class="flexRow">
                                                    <div class="input-field add_sec_txt_tool deleteProjectFeatureRow">
                                                        <span class=" tooltips_hover relative">
                                                            <i class="viewOnly fas fa-trash-alt red-tooltip"
                                                                data-placement="bottom" type="button"
                                                                id="" name=""
                                                                title="Delete Project Feature"
                                                                style="color:red !important;"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                <?php }
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
    <div class="row"> 
        <div class="col-lg-4 col-sm-6 col-12">
            <div class="form-group">
                <label class="form-label" for=" "> <?= $this->lang->line('project_priority') ?></label>
                <div class="inputFields">
                    <select class="form-control <?= $readonly; ?>"
                        name="project_priority" id="project_priority">
                        <option value="">--<?= $this->lang->line('project_priority') ?>--</option>
                        --<?= $this->lang->line('project_priority') ?>--</option>
                        <option value="1" class="high-p" <?= ($selected_priority == 1) ? 'selected' : ''; ?>>High</option>

                        <option value="2" class="medium-p"
                            <?= ($selected_priority == 2) ? 'selected' : ''; ?>>Medium</option>

                        <option value="3" class="low-p"
                            <?= ($selected_priority == 3) ? 'selected' : ''; ?>>Low</option>
                    </select>
                </div>
            </div>
            <!-- ./form-group -->
        </div>
       
        <!-- ./col -->
        <div class="col-lg-4 col-sm-6 col-12">
            <div class="form-group">
                <?php
                $selected_infra = (isset($project->infrastructure_type) && $project->infrastructure_type !== '')
                    ? $project->infrastructure_type
                    : '';
                ?>
                <label class="form-label" for=" "> <?= $this->lang->line('infrastructure_type') ?></label>
                <div class="inputFields">
                    <select class="form-control <?= $readonly; ?>"
                        name="infrastructure_type" id="infrastructure_type">
                        <option value="">--<?= $this->lang->line('infrastructure_type') ?>--</option>
                        <option value="1" <?= ($selected_infra == '1') ? 'selected' : ''; ?>>Temporary</option>
                        <option value="2" <?= ($selected_infra == '2') ? 'selected' : ''; ?>>Permanent</option>
                    </select>
                </div>
            </div>
            <!-- ./form-group -->
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-sm-6 col-12">
            <div class="form-group">
                <?php
                $selected_monitoring_time = (isset($project->monitoring_time) && $project->monitoring_time !== '')
                    ? $project->monitoring_time
                    : '';
                ?>
                <label class="form-label" for=" "> <?= $this->lang->line('monitoring_time') ?></label>
                <div class="inputFields">
                    <select class="form-control <?= $readonly; ?>"
                        name="monitoring_time" id="monitoring_time">
                        <option value="">--<?= $this->lang->line('monitoring_time') ?>--</option>
                        <option value="1" <?= ($selected_monitoring_time == '1') ? 'selected' : ''; ?>>Week Wise</option>
                        <option value="2" <?= ($selected_monitoring_time == '2') ? 'selected' : ''; ?>>Half Month Wise</option>
                        <option value="3" <?= ($selected_monitoring_time == '3') ? 'selected' : ''; ?>>Month Wise</option>

                    </select>
                </div>
            </div>
            <!-- ./form-group -->
        </div>
        <!-- ./col -->
        <div class="col-lg-12 col-sm-12 col-12">
            <div class="form-group">
                <label class="form-label" for=" "> <?= $this->lang->line('project_features') ?></label>
                <div class="inputFields d-flex align-items-center">
                    <textarea id="project_features" name="project_features[]"
                        class="form-control full-size-textarea"
                        placeholder="<?= $this->lang->line('project_features') ?>"
                        onkeyup="leftTrim(this)"></textarea>

                    <button type="button" id="addFeature" class="btn btn-primary btn-light ml-2" title="Add Feature">
                        <i class="fas fa-plus"></i> <!-- FontAwesome plus icon -->
                    </button>
                </div>
                <span id="error_project_title" class="text-danger"></span>
            </div>
            <!-- ./form-group -->
            <!-- Container where new input rows will be appended -->
            <div id="additionalFeatures" class="row repeater-row"></div>
        </div>
        <!-- ./col --> 
    </div>
    <!-- ./row --> 
</div>
