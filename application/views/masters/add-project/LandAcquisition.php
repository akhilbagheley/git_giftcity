<div class="card-body">
    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="" class="form-label"><?= $this->lang->line('land_acquisition_required') ?></label>
                <div class="custom-radio-btn">
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="land1" name="land_acquisition_req" value="1" class="custom-control-input land_acquisition_req" <?php if (isset($project) && $project->land_acquisition_req == 1 && $project->land_acquisition_req != '') echo "checked";  ?>>
                        <label class="custom-control-label" for="land1"> <?= $this->lang->line('yes') ?></label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="land2" name="land_acquisition_req" value="0" class="custom-control-input land_acquisition_req" <?php if (isset($project) && $project->land_acquisition_req == 0 && $project->land_acquisition_req != '') echo "checked";  ?>>
                        <label class="custom-control-label" for="land2"> <?= $this->lang->line('no') ?></label>
                    </div>
                </div>
                <span class="text-danger" id="err_pro_detail_doc"></span>
            </div>
        </div>
    </div>
    <?php
    $land_acquisition_req = '';
    if (!empty($project)) {
        $land_acquisition_req = $project->land_acquisition_req;
    }

    ?>

    <div class="show-on-radio bg-cs-light land_acquisition_req_div" style="<?php if ($land_acquisition_req != 1) { echo 'display:none;'; } ?>">
        <div class="row">

            <div class="col-lg-12 land_acquisition_req_div" style="<?php if ($land_acquisition_req != 1) {
                                                                        echo 'display:none;';
                                                                    } ?>">
                <div class="form-group">
                    <label for="" class="form-label"><?= $this->lang->line('land_acquisition_status') ?></label>
                    <div class="custom-radio-btn">
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="status1" name="land_acquisition_status" value="1" class="custom-control-input land_acquisition_status" <?php if (isset($project) && $project->land_acquisition_status == 1) echo "checked";  ?>>
                            <label class="custom-control-label" for="status1"><?= $this->lang->line('started') ?></label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="status2" name="land_acquisition_status" value="2" class="custom-control-input land_acquisition_status" <?php if (isset($project) && $project->land_acquisition_status == 2) echo "checked";  ?>>
                            <label class="custom-control-label" for="status2"><?= $this->lang->line('to_be_started') ?>
                            </label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="status3" name="land_acquisition_status" value="3" class="custom-control-input land_acquisition_status" <?php if (isset($project) && $project->land_acquisition_status == 3) echo "checked";  ?>>
                            <label class="custom-control-label" for="status3"><?= $this->lang->line('pending_for_approval') ?>
                            </label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="status4" name="land_acquisition_status" value="4" class="custom-control-input land_acquisition_status" <?php if (isset($project) && $project->land_acquisition_status == 4) echo "checked";  ?>>
                            <label class="custom-control-label" for="status4"><?= $this->lang->line('la_completed') ?>
                            </label>
                        </div>

                    </div>
                    <span class="text-danger" id="err_land_acquisition_status"></span>
                </div>
            </div>
        </div>
    </div>
    <div class="show-on-radio bg-cs-light land_acquisition_status_div mb-2" style="<?php if ($land_acquisition_req != 1) {echo 'display:none;';  } ?>">
        <div class="row">

            <?php
            $land_acquisition_req = '';
            if (!empty($project)) {
                $land_acquisition_req = $project->land_acquisition_status;
            }
            ?>

            <div class="col-lg-12 land_acquisition_status_div" style="<?php if ($land_acquisition_req != 1 && $land_acquisition_req != 4) {
                                                                            echo 'display:none;';
                                                                        } ?>">
                <div class="form-group">
                    <label for="" class="form-label"><?= $this->lang->line('land_type') ?></label>
                    <div class="custom-radio-btn">
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="type1" name="land_type" value="1" class="custom-control-input" <?php if (isset($project) && $project->land_type == 1) echo "checked";  ?>>
                            <label class="custom-control-label" for="type1"><?= $this->lang->line('public') ?></label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="type2" name="land_type" value="2" class="custom-control-input" <?php if (isset($project) && $project->land_type == 2) echo "checked";  ?>>
                            <label class="custom-control-label" for="type2"><?= $this->lang->line('private') ?>
                            </label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="type3" name="land_type" value="3" class="custom-control-input" <?php if (isset($project) && $project->land_type == 3) echo "checked";  ?>>
                            <label class="custom-control-label" for="type3"><?= $this->lang->line('both_public_private') ?>
                            </label>
                        </div>
                    </div>
                    <span class="text-danger" id="err_land_type"></span>
                </div>
            </div>


            <div class="col-12 land_acquisition_status_div" style="<?php if ($land_acquisition_req != 1 && $land_acquisition_req != 4) {
                                                                        echo 'display:none;';
                                                                    } ?>">
                <div class="form-group">
                    <label for="land_acquisition_document" class="form-label"><?= $this->lang->line('land_acquisition_description') ?></label>
                    <textarea name="land_description" id="land_description" rows="3" placeholder="Type here.." class="form-control"><?php if (isset($project)) echo $project->land_description; ?></textarea>
                </div>
                <span id="err_land_description" class="text-danger"></span>
            </div>


            <div class="col-lg-6 col-md-6 col-sm-6 col-12 land_acquisition_status_div" style="<?php if ($land_acquisition_req != 1 && $land_acquisition_req != 4) {
                                                                                                    echo 'display:none;';
                                                                                                } ?>">
                <div class="form-group">
                    <label for="land_acquisition_document" class="form-label"><?= $this->lang->line('land_acquisition_area_unit') ?></label>
                    <select id="la_area_unit" name="la_area_unit" class="form-control">
                        <option value="">Slect Unit</option>
                        <?php foreach ($laUnit as $laUnitVal): ?>
                            <option value="<?= $laUnitVal->id ?>"  
                               <?php if (!empty($project) && ($project->la_area_unit == $laUnitVal->id)) {
                                        echo 'selected';
                                    } ?>>
                                <?= $laUnitVal->name ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <span id="err_la_area_unit" class="text-danger"></span>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-6 col-12 land_acquisition_status_div" style="<?php if ($land_acquisition_req != 1 && $land_acquisition_req != 4) {
                                                                                                    echo 'display:none;';
                                                                                                } ?>">
                <div class="form-group">
                    <label for="land_acquisition_document" class="form-label"><?= $this->lang->line('land_acquisition_area') ?></label>
                    <input type="text" id="land_area" name="land_area"
                        value="<?php if (isset($project)) echo $project->land_area; ?>"
                        class="form-control" />
                </div>
                <span id="err_land_area" class="text-danger"></span>
            </div>



            <div class="col-lg-6 col-md-6 col-sm-6 col-12 land_acquisition_status_div" style="<?php if ($land_acquisition_req != 1 && $land_acquisition_req != 4) {
                                                                                                    echo 'display:none;';
                                                                                                } ?>">
                <div class="form-group">
                    <label for="" class="form-label"><?= $this->lang->line('land_acquisition_amount') ?></label>

                    <div class="widget-input-field-wrapper inr-text input-field-property">
                    <span class="input-field-icon">
                        <i class="mdi mdi-currency-inr"></i>
                    </span>
                    <input type="text" class="form-control cost-sync-project-land-acq-cost"onpaste="return false;" oncopy="return false;" ondrop="return false;"  onkeypress="onlynumeric(event)" id="land_acquisition_amount" placeholder="<?= $this->lang->line('land_acquisition_amount') ?>" name="land_acquisition_amount" class="form-control"
                        value="<?php if (isset($project) && !empty($project->land_acquisition_amount)) echo $project->land_acquisition_amount ?? ''; ?>" />
                    <span class="amount-count">
                         <?= (!empty($project->land_acquisition_amount)) ? convertToReadableFormatDataNumericSmall($project->land_acquisition_amount) : '' ?>
                    </span>
                </div>
                <span class="amount-text-info">
                    <?= (!empty($project->land_acquisition_amount)) ? numberToIndianWords($project->land_acquisition_amount) : '' ?>
                </span> 
                    <span id="err_land_acquisition_amount" class="text-danger"></span>
                </div>
            </div>


            <div class="col-lg-6 col-md-6 col-sm-6 col-12 land_acquisition_status_div" style="<?php if ($land_acquisition_req != 1 && $land_acquisition_req != 4) {
                                                                                                    echo 'display:none;';
                                                                                                } ?>">
                <div class="form-group">
                    <label for="" class="form-label"><?= $this->lang->line('compensation_amount') ?></label>

                    <div class="widget-input-field-wrapper inr-text input-field-property">
                    <span class="input-field-icon">
                        <i class="mdi mdi-currency-inr"></i>
                    </span>
                    <input type="text" class="form-control cost-sync-project-land-compe-cost"onpaste="return false;" oncopy="return false;" ondrop="return false;"  onkeypress="onlynumeric(event)" id="land_compensation_amount" placeholder="<?= $this->lang->line('compensation_amount') ?>" name="land_compensation_amount" class="form-control"
                        value="<?php if (isset($project) && !empty($project->land_compensation_amount)) echo $project->land_compensation_amount ?? ''; ?>" />
                    <span class="amount-count">
                         <?= (!empty($project->land_compensation_amount)) ? convertToReadableFormatDataNumericSmall($project->land_compensation_amount) : '' ?>
                    </span>
                </div>
                <span class="amount-text-info">
                    <?= (!empty($project->land_compensation_amount)) ? numberToIndianWords($project->land_compensation_amount) : '' ?>
                </span> 
                    <span id="err_land_compensation_amount" class="text-danger"></span>
                </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-6 col-12 land_acquisition_status_div" style="<?php if ($land_acquisition_req != 1 && $land_acquisition_req != 4) {
                                                                                                    echo 'display:none;';
                                                                                                } ?>">
                <div class="form-group">
                    <label for="" class="form-label"><?= $this->lang->line('la_progress') ?></label>
                    <div class="position-relative">
                        <span class="currency"> %</span>
                        <input type="text" onkeypress="onlynumeric(event)" name="la_progress" id="la_progress" value="<?php if (isset($project)) echo $project->la_progress; ?>" class="form-control pl-5"
                            placeholder="<?= $this->lang->line('la_progress') ?>" min="0" max="100">
                    </div>
                    <span id="err_la_progress" class="text-danger"></span>
                </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-6 col-12 land_acquisition_status_div" style="<?php if ($land_acquisition_req != 1 && $land_acquisition_req != 4) {
                                                                                                    echo 'display:none;';
                                                                                                } ?>">
                <div class="form-group">
                    <label for="" class="form-label"><?= $this->lang->line('la_paid_amount') ?></label>

                    <div class="widget-input-field-wrapper inr-text input-field-property">
                    <span class="input-field-icon">
                        <i class="mdi mdi-currency-inr"></i>
                    </span>
                    <input type="text" class="form-control cost-sync-project-la-paid-cost"onpaste="return false;" oncopy="return false;" ondrop="return false;"  onkeypress="onlynumeric(event)" id="la_paid_amount" placeholder="<?= $this->lang->line('la_paid_amount') ?>" name="la_paid_amount" class="form-control"
                        value="<?php if (isset($project) && !empty($project->la_paid_amount)) echo $project->la_paid_amount ?? ''; ?>" />
                    <span class="amount-count">
                         <?= (!empty($project->la_paid_amount)) ? convertToReadableFormatDataNumericSmall($project->la_paid_amount) : '' ?>
                    </span>
                </div>
                <span class="amount-text-info">
                    <?= (!empty($project->la_paid_amount)) ? numberToIndianWords($project->la_paid_amount) : '' ?>
                </span> 
                    <span id="err_la_paid_amount" class="text-danger"></span>
                </div>
            </div>
            <!-- #region -->
        </div>
    </div>
    <div class=" land_acquisition_status_div" style="<?php if ($land_acquisition_req != 1 && $land_acquisition_req != 4) {
                                                                                    echo 'display:none;';
                                                                                } ?>">
        <div id="infraRows">
            <div class="gird-row-column mb-2 infra-row vertical-line show-on-radio bg-cs-light">
                <div class="grid-column-wrapper">
                    <div class="form-group">
                        <label class="form-label">Type of Entity Affected</label>
                        <select name="la_entity_affected_type[]" class="form-control">
                            <option value="">Select Unit</option>
                            <?php foreach ($laEntityAffected as $laEntityAffectedVal): ?>
                                <option value="<?= $laEntityAffectedVal->id ?>">
                                    <?= htmlspecialchars($laEntityAffectedVal->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="text-danger err_la_entity_affected_type"></span>
                    </div>
                </div>
                <div class="grid-column-wrapper">
                    <div class="form-group">
                        <label class="form-label">Number of Entity Affected</label>
                        <input type="number" onkeypress="onlynumeric(event)" min="0" step="1" name="la_entity_affected_value[]" value="" class="form-control" />
                        <input type="hidden" name="la_entity_affected_id[]" value="" class="form-control" />
                        <span class="text-danger err_la_entity_affected_value"></span>
                    </div>
                </div>

                 <div class="grid-column-wrapper">
                    <div class="form-group">
                        <label class="form-label">Number of Entity Completed</label>
                        <input type="number" onkeypress="onlynumeric(event)" min="0" step="1" name="la_entity_affected_value_completed[]" value="" class="form-control" />
                        <span class="text-danger err_la_entity_affected_value"></span>
                    </div>
                </div>


                <div class="grid-column-wrapper grid-btn-toolbar"> 
                    <div class="icon-btn-toolbar btn-inline"> 
                        <button type="button" class="btn btn-primary add-row" title="Add Row">
                            <i class="fa fa-plus"></i>
                        </button>
                        <button type="button" class="btn btn-danger remove-row" style="display:none;" title="Remove">
                            <i class="mdi mdi-trash-can"></i>
                        </button>
                    </div>
                </div>
            </div>

        </div>
        <?php
        foreach ($projectLaEntityAffected as  $EntityAffectedrow) { ?>
         <div class="gird-row-column  mb-2 infra-row vertical-line show-on-radio bg-cs-light">
                <div class="grid-column-wrapper">
                     <div class="form-group">
                        <label class="form-label">Type of Entity Affected</label>
                        <select name="la_entity_affected_type[]" class="form-control">
                            <option value="">Select Unit</option>
                            <?php foreach ($laEntityAffected as $laEntityAffectedVal): ?>
                                <option value="<?= $laEntityAffectedVal->id ?>"
                                    <?= ($EntityAffectedrow->la_entity_affected_type == $laEntityAffectedVal->id) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($laEntityAffectedVal->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="text-danger err_la_entity_affected_type"></span>
                    </div>
                </div>
                <div class="grid-column-wrapper">
                    <div class="form-group">
                        <label class="form-label">Number of Entity Affected</label>
                        <input type="number" onkeypress="onlynumeric(event)" min="0" step="1" name="la_entity_affected_value[]" value="<?= $EntityAffectedrow->la_entity_affected_value ?>" class="form-control" />
                        <input type="hidden" name="la_entity_affected_id[]" value="<?= $EntityAffectedrow->id ?>" class="form-control" />
                        <span class="text-danger err_la_entity_affected_value"></span>
                    </div>
                </div>
                 <div class="grid-column-wrapper">
                    <div class="form-group">
                        <label class="form-label">Number of Entity Completed</label>
                        <input type="number" onkeypress="onlynumeric(event)" min="0" step="1" name="la_entity_affected_value_completed[]" value="<?= $EntityAffectedrow->la_entity_affected_value_completed ?>" class="form-control" />
                        <span class="text-danger err_la_entity_affected_value"></span>
                    </div>
                </div>
                 <div class="grid-column-wrapper grid-btn-toolbar"> 
                    <div class="icon-btn-toolbar btn-inline">  
                        <button type="button" class="btn btn-danger  deleteLAEntityAffected" data-rowid="<?= $EntityAffectedrow->id ?>" title="Remove">
                            <i class="mdi mdi-trash-can"></i>
                        </button>
                    </div>
                </div>
         </div>
             
        <?php  } ?>
    </div>
</div>