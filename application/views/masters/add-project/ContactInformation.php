<div class="card-body">
    <div class="list-add-table-view">
        <table class="table-sm table table-striped table-bordered task_table_list">
            <thead>
                <tr>
                    <th class="sno" width="3%"> <?= $this->lang->line('s_no') ?></th>
                    <th class="sno" width="15%"> <?= $this->lang->line('type') ?></th>
                    <th style="width: 15%;"><?= $this->lang->line('designation') ?></th>
                    <th style="width: 15%;"><?= $this->lang->line('name') ?></th>
                    <th style="width: 15%;"><?= $this->lang->line('agency') ?></th>
                    <th style="width: 15%;"><?= $this->lang->line('email') ?></th>
                    <th style="width: 15%;"><?= $this->lang->line('mobile') ?></th>
                    <th style="width: 3%;"><?= $this->lang->line('action') ?></th>
                </tr>
            </thead>
            <tbody class="inputTypeAmt" id="contactUserTable">

                <?php
                $cnt = 0;
                if (isset($projectContact_data) && count($projectContact_data) > 0) {

                    foreach ($projectContact_data as $projectContactData) {
                        if (!empty($projectContactData->contact_user_officer_type)) {
                            $cnt++; ?>
                            <tr class="tr_rowDocument" data-rowid="<?php echo $projectContactData->id; ?>">
                                <td><?= $cnt; ?>
                                    <input type="hidden" name="contact_user_officer_id[]" value="<?php echo $projectContactData->id; ?>">
                                </td>
                                <td>
                                    <select class="inner form-control" id="officer_type" name="contact_user_officer_type[]">
                                        <option value="">-- Select Officer Type --</option>
                                        <option value="<?= $this->lang->line('nodal_officer') ?>" <?= ($projectContactData->contact_user_officer_type == $this->lang->line('nodal_officer')) ? 'selected' : '' ?>>
                                            <?= $this->lang->line('nodal_officer') ?>
                                        </option>
                                        <option value="<?= $this->lang->line('engineer_officer') ?>" <?= ($projectContactData->contact_user_officer_type == $this->lang->line('engineer_officer')) ? 'selected' : '' ?>>
                                            <?= $this->lang->line('engineer_officer') ?>
                                        </option>
                                        <option value="<?= $this->lang->line('finance_officer') ?>" <?= ($projectContactData->contact_user_officer_type == $this->lang->line('finance_officer')) ? 'selected' : '' ?>>
                                            <?= $this->lang->line('finance_officer') ?>
                                        </option>
                                        <option value="<?= $this->lang->line('contractor_officer') ?>" <?= ($projectContactData->contact_user_officer_type == $this->lang->line('contractor_officer')) ? 'selected' : '' ?>>
                                            <?= $this->lang->line('contractor_officer') ?>
                                        </option>
                                        <option value="<?= $this->lang->line('consultant_officer') ?>" <?= ($projectContactData->contact_user_officer_type == $this->lang->line('consultant_officer')) ? 'selected' : '' ?>>
                                            <?= $this->lang->line('consultant_officer') ?>
                                        </option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text"
                                        class="disbleCls contact_user_designation form-control"
                                        name="contact_user_designation[]" id="contact_user_designation"
                                        value="<?php echo $projectContactData->contact_user_designation; ?>">
                                </td>
                                <td> <input type="text" class="form-control" name="contact_user_name[]"
                                        value="<?php echo $projectContactData->contact_user_name; ?>">
                                </td>
                                <td>
                                    <input type="text"
                                        class="disbleCls contact_user_agency form-control"
                                        name="contact_user_agency[]" id="contact_user_agency"
                                        value="<?php echo $projectContactData->contact_user_agency; ?>">

                                </td>
                                <td>
                                    <input type="text" class="disbleCls contact_user_email form-control"
                                        name="contact_user_email[]" id="contact_user_email"
                                        value="<?php echo $projectContactData->contact_user_email; ?>">


                                </td>
                                <td>
                                    <input type="text" class="disbleCls contact_user_mobile form-control"
                                        name="contact_user_mobile[]" id="contact_user_mobile" onkeypress="onlynumeric(event)" maxlength="10"
                                        value="<?php echo $projectContactData->contact_user_mobile; ?>">


                                </td>

                                <td>
                                    <div class="input-field add_sec_txt_tool deleteProjectContactUserDataRow">
                                        <span class="tooltips_hover relative">
                                            <i class="viewOnly fas fa-trash-alt red-tooltip"
                                                data-placement="bottom" type="button"
                                                title="Delete Document"
                                                style="color:red !important;"></i>
                                        </span>
                                    </div>
                                </td>
                            </tr>
                    <?php }
                    } ?>
                <?php } ?>

                <tr class="contactUserRow" data-rowid="">
                    <td class="serial_number"><?= $cnt + 1; ?> <input type="hidden" name="contact_user_officer_id[]" value=""></td>
                    <td>
                        <select class="inner form-control" id="officer_type" name="contact_user_officer_type[]">
                            <option value="">-- Select Officer Type --</option>
                            <option value="<?= $this->lang->line('nodal_officer') ?>"><?= $this->lang->line('nodal_officer') ?></option>
                            <option value="<?= $this->lang->line('engineer_officer') ?>"><?= $this->lang->line('engineer_officer') ?></option>
                            <option value="<?= $this->lang->line('finance_officer') ?>"><?= $this->lang->line('finance_officer') ?></option>
                            <option value="<?= $this->lang->line('contractor_officer') ?>"><?= $this->lang->line('contractor_officer') ?></option>
                            <option value="<?= $this->lang->line('consultant_officer') ?>"><?= $this->lang->line('consultant_officer') ?></option>
                        </select>
                    </td>
                    <td>
                        <input type="text"
                            class="disbleCls contact_user_designation form-control"
                            name="contact_user_designation[]" id="contact_user_designation"
                            value="">
                    </td>
                    <td>
                        <input type="text"
                            class="disbleCls contact_user_name form-control"
                            name="contact_user_name[]" id="contact_user_name"
                            value="">
                    </td>
                    <td>
                        <input type="text"
                            class="disbleCls contact_user_agency form-control"
                            name="contact_user_agency[]" id="contact_user_agency"
                            value="">
                    </td>
                    <td>
                        <input type="text"
                            class="disbleCls contact_user_email form-control"
                            name="contact_user_email[]" id="contact_user_email"
                            value="">
                    </td>
                    <td>
                        <input type="text"
                            class="disbleCls contact_user_mobile form-control"
                            name="contact_user_mobile[]" id="contact_user_mobile" onkeypress="onlynumeric(event)" maxlength="10"
                            value="">
                    </td>
                    <td>
                        <div class="flexRow">
                            <div class="input-field add_sec_txt_tool addProjectContactUserRow">
                                <span class="tooltips_hover relative">
                                    <i class="viewOnly fa fas fa-plus red-tooltip" data-placement="bottom" type="button" title="Add Document" style="color: #28a319!important;" aria-hidden="true"></i>
                                </span>
                            </div>

                            <div class="input-field add_sec_txt_tool deleteProjectContactUserRow">
                                <span class="tooltips_hover relative">
                                    <i class="viewOnly fas fa-trash-alt red-tooltip" data-placement="bottom" type="button" title="Delete Document" style="color:red !important;"></i>
                                </span>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php /*?>
        <tbody class="inputTypeAmt">
            <tr>
                <td>1</td>
                <td><?= $this->lang->line('nodal_officer')?></td>
                <td><input type="text"
                        class="disbleCls contact_user_designation form-control"
                        name="contact_user_designation" id="contact_user_designation"
                        value=""></td>
                <td>
                    <!-- <input type="text"
                        class="disbleCls contact_user_designation form-control"
                        name="contact_user_designation" id="contact_user_designation"
                        value=""> -->
                    <select class="inner form-control" id="contact_user_id"
                        name="contact_user_id">
                        <option value="">--<?= $this->lang->line('user_list')?>-- </option>
                        <?php $contact_user_agency = ''; $contact_user_email = ''; $contact_user_mobile = '';
                                    if(!empty($userList)){
                                    foreach($userList as $userVal){ 
                                    if(!empty($project) && (@$project->contact_user_id == $userVal['user_id'])){ $contact_user_agency = $userVal['agency_name']; }
                                    if(!empty($project) && (@$project->contact_user_id == $userVal['user_id'])){ $contact_user_email = $userVal['user_email']; }
                                    if(!empty($project) && (@$project->contact_user_id == $userVal['user_id'])){ $contact_user_mobile = $userVal['user_mobile']; }
                                ?>
                        <option
                            data-agency="<?php echo $userVal['agency_name']; ?>"
                            data-email="<?php echo $userVal['user_email']; ?>"
                            data-mobile="<?php echo $userVal['user_mobile']; ?>"
                            value="<?php echo $userVal['user_id']; ?>"
                            <?php if(!empty($project) && (@$project->contact_user_id == $userVal['user_id'])){ echo 'selected'; }?>>
                            <?php echo $userVal['user_full_name']; ?>
                        </option>
                        <?php } } ?>
                    </select>
                    <span class="err_cls" id="err_contact_user_id"></span>
                </td>
                <td><input type="text"
                        class="disableCls contact_user_agency form-control"
                        name="contact_user_agency" id="contact_user_agency"
                        value="<?php echo $contact_user_agency;?>" readonly>
                </td>
                <td><input type="text" class="disableCls contact_user_email form-control"
                        name="contact_user_email" id="contact_user_email"
                        value="<?php echo $contact_user_email;?>" readonly>
                </td>
                <td><input type="text"
                        class="disableCls contact_user_mobile form-control"
                        name="contact_user_mobile" id="contact_user_mobile"
                        value="<?php echo $contact_user_mobile;?>" readonly>
                </td>
            </tr>
            <tr>
                <td>2</td>
                <td><?= $this->lang->line('engineer_officer')?></td>
                <td><input type="text"
                        class="disbleCls contact_user_designation form-control"
                        name="contact_user_designation" id="contact_user_designation"
                        value=""></td>
                <td>
                    <select class="inner form-control" id="engineer_contact_user_id" name="engineer_contact_user_id">
                        <option value="">--<?= $this->lang->line('user_list')?>-- </option>
                        <?php 
                        $engineer_contact_user_agency = ''; $engineer_contact_user_email = ''; $engineer_contact_user_mobile = '';
                        if(!empty($userList)){
                            foreach($userList as $userVal){ 
                                if(!empty($project) && (@$project->engineer_contact_user_id == $userVal['user_id'])){
                                    $engineer_contact_user_agency = $userVal['agency_name'];
                                    $engineer_contact_user_email = $userVal['user_email'];
                                    $engineer_contact_user_mobile = $userVal['user_mobile'];
                                }
                        ?>
                        <option 
                            data-agency="<?= $userVal['agency_name']; ?>" 
                            data-email="<?= $userVal['user_email']; ?>" 
                            data-mobile="<?= $userVal['user_mobile']; ?>" 
                            value="<?= $userVal['user_id']; ?>"
                            <?php if(!empty($project) && (@$project->engineer_contact_user_id == $userVal['user_id'])) echo 'selected'; ?>>
                            <?= $userVal['user_full_name']; ?>
                        </option>
                        <?php } } ?>
                    </select>
                    <span class="err_cls" id="err_engineer_contact_user_id"></span>
                </td>
                <td><input type="text" class="disableCls engineer_contact_user_agency form-control" name="engineer_contact_user_agency" id="engineer_contact_user_agency" value="<?= $engineer_contact_user_agency;?>" readonly></td>
                <td><input type="text" class="disableCls engineer_contact_user_email form-control" name="engineer_contact_user_email" id="engineer_contact_user_email" value="<?= $engineer_contact_user_email;?>" readonly></td>
                <td><input type="text" class="disableCls engineer_contact_user_mobile form-control" name="engineer_contact_user_mobile" id="engineer_contact_user_mobile" value="<?= $engineer_contact_user_mobile;?>" readonly></td>
            </tr>
            <tr>
                <td>3</td>
                <td><?= $this->lang->line('finance_officer')?></td>
                <td><input type="text"
                        class="disbleCls contact_user_designation form-control"
                        name="contact_user_designation" id="contact_user_designation"
                        value=""></td>
                <td>
                    <select class="inner form-control"
                        id="finance_contact_user_id"
                        name="finance_contact_user_id">
                        <option value="">--<?= $this->lang->line('user_list')?>-- </option>
                        <?php $finance_contact_user_agency = ''; $finance_contact_user_email = ''; $finance_contact_user_mobile = '';
                            if(!empty($userList)){
                            foreach($userList as $userVal){ 
                            if(!empty($project) && (@$project->finance_contact_user_id == $userVal['user_id'])){ $finance_contact_user_agency = $userVal['agency_name']; }
                            if(!empty($project) && (@$project->finance_contact_user_id == $userVal['user_id'])){ $finance_contact_user_email = $userVal['user_email']; }
                            if(!empty($project) && (@$project->finance_contact_user_id == $userVal['user_id'])){ $finance_contact_user_mobile = $userVal['user_mobile']; }
                            
                            ?>
                        <option
                            data-agency="<?php echo $userVal['agency_name']; ?>"
                            data-email="<?php echo $userVal['user_email']; ?>"
                            data-mobile="<?php echo $userVal['user_mobile']; ?>"
                            value="<?php echo $userVal['user_id']; ?>"
                            <?php if(!empty($project) && (@$project->finance_contact_user_id == $userVal['user_id'])){ echo 'selected'; }?>>
                            <?php echo $userVal['user_full_name']; ?>
                        </option>
                        <?php } } ?>
                    </select>
                    <span class="err_cls"
                        id="err_finance_contact_user_id"></span>
                </td>
                <td><input type="text"
                        class="disableCls finance_contact_user_agency form-control"
                        name="finance_contact_user_agency"
                        id="finance_contact_user_agency"
                        value="<?php echo $finance_contact_user_agency;?>"
                        readonly></td>
                <td><input type="text"
                        class="disableCls finance_contact_user_email form-control"
                        name="finance_contact_user_email"
                        id="finance_contact_user_email"
                        value="<?php echo $finance_contact_user_email;?>"
                        readonly></td>
                <td><input type="text"
                        class="disableCls finance_contact_user_mobile form-control"
                        name="finance_contact_user_mobile"
                        id="finance_contact_user_mobile"
                        value="<?php echo $finance_contact_user_mobile;?>"
                        readonly></td>
            </tr>
            <tr>
                <td>4</td>
                <td><?= $this->lang->line('contractor_officer')?></td>
                <td><input type="text"
                        class="disbleCls contact_user_designation form-control"
                        name="contact_user_designation" id="contact_user_designation"
                        value=""></td>
                <td>
                    <select class="inner form-control"
                        id="contractor_contact_user_id"
                        name="contractor_contact_user_id">
                        <option value="">--<?= $this->lang->line('user_list')?>-- </option>
                        <?php $contractor_contact_user_agency = ''; $contractor_contact_user_email = ''; $contractor_contact_user_mobile = '';
                            if(!empty($userList)){
                            foreach($userList as $userVal){ 
                            if(!empty($project) && (@$project->contractor_contact_user_id == $userVal['user_id'])){ $contractor_contact_user_agency = $userVal['agency_name']; }
                            if(!empty($project) && (@$project->contractor_contact_user_id == $userVal['user_id'])){ $contractor_contact_user_email = $userVal['user_email']; }
                            if(!empty($project) && (@$project->contractor_contact_user_id == $userVal['user_id'])){ $contractor_contact_user_mobile = $userVal['user_mobile']; }
                            
                            ?>
                        <option
                            data-agency="<?php echo $userVal['agency_name']; ?>"
                            data-email="<?php echo $userVal['user_email']; ?>"
                            data-mobile="<?php echo $userVal['user_mobile']; ?>"
                            value="<?php echo $userVal['user_id']; ?>"
                            <?php if(!empty($project) && (@$project->contractor_contact_user_id == $userVal['user_id'])){ echo 'selected'; }?>>
                            <?php echo $userVal['user_full_name']; ?>
                        </option>
                        <?php } } ?>
                    </select>
                    <span class="err_cls"
                        id="err_contractor_contact_user_id"></span>
                </td>
                <td><input type="text"
                        class="disableCls contractor_contact_user_agency form-control"
                        name="contractor_contact_user_agency"
                        id="contractor_contact_user_agency"
                        value="<?php echo $contractor_contact_user_agency;?>"
                        readonly></td>
                <td><input type="text"
                        class="disableCls contractor_contact_user_email form-control"
                        name="contractor_contact_user_email"
                        id="contractor_contact_user_email"
                        value="<?php echo $contractor_contact_user_email;?>"
                        readonly></td>
                <td><input type="text"
                        class="disableCls contractor_contact_user_mobile form-control"
                        name="contractor_contact_user_mobile"
                        id="contractor_contact_user_mobile"
                        value="<?php echo $contractor_contact_user_mobile;?>"
                        readonly></td>
            </tr>
        

            <tr>
                <td>5</td>
                <td><?= $this->lang->line('consultant_officer')?></td>
                <td><input type="text"
                        class="disbleCls contact_user_designation form-control"
                        name="contact_user_designation" id="contact_user_designation"
                        value=""></td>
                <td>
                    <select class="inner form-control" id="consultant_contact_user_id" name="consultant_contact_user_id">
                        <option value="">--<?= $this->lang->line('user_list')?>-- </option>
                        <?php 
                        $consultant_contact_user_agency = ''; $consultant_contact_user_email = ''; $consultant_contact_user_mobile = '';
                        if(!empty($userList)){
                            foreach($userList as $userVal){ 
                                if(!empty($project) && (@$project->consultant_contact_user_id == $userVal['user_id'])){
                                    $consultant_contact_user_agency = $userVal['agency_name'];
                                    $consultant_contact_user_email = $userVal['user_email'];
                                    $consultant_contact_user_mobile = $userVal['user_mobile'];
                                }
                        ?>
                        <option 
                            data-agency="<?= $userVal['agency_name']; ?>" 
                            data-email="<?= $userVal['user_email']; ?>" 
                            data-mobile="<?= $userVal['user_mobile']; ?>" 
                            value="<?= $userVal['user_id']; ?>"
                            <?php if(!empty($project) && (@$project->consultant_contact_user_id == $userVal['user_id'])) echo 'selected'; ?>>
                            <?= $userVal['user_full_name']; ?>
                        </option>
                        <?php } } ?>
                    </select>
                    <span class="err_cls" id="err_consultant_contact_user_id"></span>
                </td>
                <td><input type="text" class="disableCls consultant_contact_user_agency form-control" name="consultant_contact_user_agency" id="consultant_contact_user_agency" value="<?= $consultant_contact_user_agency;?>" readonly></td>
                <td><input type="text" class="disableCls consultant_contact_user_email form-control" name="consultant_contact_user_email" id="consultant_contact_user_email" value="<?= $consultant_contact_user_email;?>" readonly></td>
                <td><input type="text" class="disableCls consultant_contact_user_mobile form-control" name="consultant_contact_user_mobile" id="consultant_contact_user_mobile" value="<?= $consultant_contact_user_mobile;?>" readonly></td>
            </tr>

        </tbody>
	<?php */ ?>
        </table>
    </div>

</div>