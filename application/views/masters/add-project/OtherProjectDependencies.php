<div class="card-body">
    <div class="row">
        
        <div class="col-md-9">
            <div class="form-group row">
                <label class="col-form-label col-lg-4"> Does this Centre
                    have dependencies on other Project ?</label>
                <div class="input-group col-lg-3">
                    <?php $project_dependency = 'no'; if(isset($project) && $project->project_dependency == 'yes'){ $project_dependency = 'yes'; } ?>
                    <div class="switch-field1">
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="yes" name="project_dependency" value="yes"
                                <?php if($project_dependency == 'yes') echo "checked";  ?> class="custom-control-input"/>
                            <label for="yes" class="custom-control-label">Yes</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="no"
                                name="project_dependency" value="no"
                                <?php if(isset($project) && $project_dependency == 'no' &&$project->project_dependency!='') echo "checked"; ?> class="custom-control-input" />
                            <label for="no" class="custom-control-label">No</label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5" id="dependent-project-wraper"
                    <?php if($project_dependency == 'no'){ ?>
                    style="display:none;"
                    <?php } ?>>
                    <div class="row">
                        <label class="col-lg-12"> Dependent Projects</label>
                        <div class="input-group col-lg-12 " id="">
                            <select id="dependent-project"
                                name="project_dependency_ids[]"
                                placeholder=" Search Project"
                                class="js-select2 form-control"
                                multiple="multiple">
                                <?php foreach ($project_list as $proVal) { ?>
                                <option value="<?=$proVal->project_id ;?>"
                                    <?php if(in_array($proVal->project_id, $dependent_ids)) echo 'selected'; ?>>
                                    <?=$proVal->project_title;?>
                                </option>
                                <?php } ?>
                            </select>
                            <span id="error_dependent-project"
                                class="text-danger"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>