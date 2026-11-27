<?php
// $adminFlag = userPermission('tts_admin');
$adminFlag = userPermission('add_project');
$adminFlagUpdated = userPermission('update_project');
// echo "ss->".$adminFlag;die;
$readonly = '';
$readonlyVal = '';
$basicDisabled = '';
if ((isset($adminFlag) && $adminFlag != 1) || (isset($adminFlagUpdated) && $adminFlagUpdated != 1)) {
    $readonly = "basicInformationReadOnly"; //basicInformationReadOnly
    $readonlyVal = 'readonly'; //readonly
    $basicDisabled = 'basicInformationDisabledOnly';
}
$land_acquisition_req = '';
if (!empty($project)) {
    $land_acquisition_req = $project->land_acquisition_req;
}
$status = isset($project->dpr_status) ? (int) $project->dpr_status : null;
?>
<div class="card-body financial-distribution-card-body">
    <div class="row">
        <!-- ./col -->
        <div class="col-lg-4 col-sm-6 col-12">
            <div class="form-group mb-0">
                <label class="form-label" for="proposed_tentative_cost"><?= $this->lang->line('proposed_tentative_cost') ?>
                 <span class="view-amount-log" 
                        data-project-id="<?php echo $project->project_id ?? ''; ?>" 
                        data-amount-type="proposed_tentative_cost" 
                        data-title="Proposed Tentative Cost History">
                        <i class="fa fa-info-circle"></i>
                    </span>
                </label>
                <div class="widget-input-field-wrapper inr-text input-field-property">
                    <span class="input-field-icon">
                        <i class="mdi mdi-currency-inr"></i>
                    </span>
                    <input type="text" class="form-control cost-sync-project-tentitive-cost" onpaste="return false;" oncopy="return false;" ondrop="return false;" onkeypress="onlynumeric(event)" id="proposed_tentative_cost" placeholder="<?= $this->lang->line('proposed_tentative_cost') ?>" name="proposed_tentative_cost" class="form-control"
                        value="<?php if (isset($project) && !empty($project->proposed_tentative_cost)) echo $project->proposed_tentative_cost ?? ''; ?>" />
                    <span class="amount-count">
                        <?= (!empty($project->proposed_tentative_cost)) ? convertToReadableFormatDataNumericSmall($project->proposed_tentative_cost) : '' ?>
                    </span>
                </div>
                <span class="amount-text-info">
                    <?= (!empty($project->proposed_tentative_cost)) ? numberToIndianWords($project->proposed_tentative_cost) : '' ?>
                </span>
            </div>
            <!-- ./form-group -->
        </div>
    </div>
    <hr/>

    <div class="row">

        <div class="col-lg-6 col-sm-6 col-6" style="<?php if (@$project->division_committee_approval != 1) {
                                                        echo 'display:none';
                                                    } ?>">
            <div class="form-group mb-0">
                <label class="form-label" for=""><?= $this->lang->line('simhasth_committee_approval') ?> <?= $this->lang->line('sanctioned_amount') ?>
                 <span class="view-amount-log" 
                        data-project-id="<?php echo $project->project_id ?? ''; ?>" 
                        data-amount-type="division_committee_sanctioned_amount" 
                        data-title="<?= $this->lang->line('simhasth_committee_approval') ?> Cost History">
                        <i class="fa fa-info-circle"></i>
                    </span>
            
            
            </label>
                <div class="widget-input-field-wrapper inr-text input-field-property">
                    <span class="input-field-icon">
                        <i class="mdi mdi-currency-inr"></i>
                    </span>
                    <input type="text" class="form-control cost-sync-project-div-comm-san-cost" onpaste="return false;" oncopy="return false;" ondrop="return false;" onkeypress="onlynumeric(event)" id="division_committee_sanctioned_amount" placeholder="<?= $this->lang->line('sanctioned_amount') ?>" name="division_committee_sanctioned_amount" class="form-control"
                        value="<?php if (isset($project) && !empty($project->division_committee_sanctioned_amount)) echo $project->division_committee_sanctioned_amount ?? ''; ?>" />
                    <span class="amount-count">
                        <?= (!empty($project->division_committee_sanctioned_amount)) ? convertToReadableFormatDataNumericSmall($project->division_committee_sanctioned_amount) : '' ?>
                    </span>
                </div>
                <span class="amount-text-info">
                    <?= (!empty($project->division_committee_sanctioned_amount)) ? numberToIndianWords($project->division_committee_sanctioned_amount) : '' ?>
                </span>
            </div>
        </div>
    

        <div class="col-lg-6 col-sm-6 col-6" style="<?php if (@$project->committee_approval != 1) {
                                                        echo 'display:none';
                                                    } ?>">
            <div class="form-group mb-0">
                <label class="form-label" for=""><?= $this->lang->line('cs_committee_approval') ?> <?= $this->lang->line('sanctioned_amount') ?>
                 <span class="view-amount-log" 
                        data-project-id="<?php echo $project->project_id ?? ''; ?>" 
                        data-amount-type="cs_sanctioned_amount" 
                        data-title="<?= $this->lang->line('cs_committee_approval') ?> Cost History">
                        <i class="fa fa-info-circle"></i>
                    </span>
            
            </label>
                <div class="widget-input-field-wrapper inr-text input-field-property">
                    <span class="input-field-icon">
                        <i class="mdi mdi-currency-inr"></i>
                    </span>
                    <input type="text" class="form-control cost-sync-cs-sanctioned-cost" onpaste="return false;" oncopy="return false;" ondrop="return false;" onkeypress="onlynumeric(event)" id="cs_sanctioned_amount" placeholder="<?= $this->lang->line('cs_sanctioned_amount') ?>" name="cs_sanctioned_amount" class="form-control"
                        value="<?php if (isset($project) && !empty($project->cs_sanctioned_amount)) echo $project->cs_sanctioned_amount ?? ''; ?>" />
                    <span class="amount-count">
                        <?= (!empty($project->cs_sanctioned_amount)) ? convertToReadableFormatDataNumericSmall($project->cs_sanctioned_amount) : '' ?>
                    </span>
                </div>
                <span class="amount-text-info">
                    <?= (!empty($project->cs_sanctioned_amount)) ? numberToIndianWords($project->cs_sanctioned_amount) : '' ?>
                </span>
            </div>
        </div>

        <div class="col-lg-6 col-sm-6 col-6 " style="<?php if (@$project->mantri_approval != 1) {
                                                            echo 'display:none;';
                                                        } ?>">
            <div class="form-group mb-0">
                <label for="" class="form-label"><?= $this->lang->line('cs_committee_approval') ?> <?= $this->lang->line('sanctioned_amount') ?>
                 <span class="view-amount-log" 
                        data-project-id="<?php echo $project->project_id ?? ''; ?>" 
                        data-amount-type="mantri_sanctioned_amount" 
                        data-title="<?= $this->lang->line('cs_committee_approval') ?> Cost History">
                        <i class="fa fa-info-circle"></i>
                    </span>
            </label>
                <div class="widget-input-field-wrapper inr-text input-field-property">
                    <span class="input-field-icon">
                        <i class="mdi mdi-currency-inr"></i>
                    </span>
                    <input type="text" class="form-control cost-sync-mantri-sanc-cost" onpaste="return false;" oncopy="return false;" ondrop="return false;" onkeypress="onlynumeric(event)" id="mantri_sanctioned_amount" placeholder="<?= $this->lang->line('sanctioned_amount') ?>" name="mantri_sanctioned_amount" class="form-control"
                        value="<?php if (isset($project) && !empty($project->mantri_sanctioned_amount)) echo $project->mantri_sanctioned_amount ?? ''; ?>" />
                    <span class="amount-count">
                        <?= (!empty($project->mantri_sanctioned_amount)) ? convertToReadableFormatDataNumericSmall($project->mantri_sanctioned_amount) : '' ?>
                    </span>
                </div>
                <span class="amount-text-info">
                    <?= (!empty($project->mantri_sanctioned_amount)) ? numberToIndianWords($project->mantri_sanctioned_amount) : '' ?>
                </span>
            </div>
        </div>

        <div class="col-lg-6 col-sm-6 col-6 " style="<?php if (@$project->sfc_efc_psc_approvals != 1) {
                                                            echo 'display:none;';
                                                        } ?>">
            <div class="form-group mb-0">
                <label for="" class="form-label"><?= $this->lang->line('sfc_efc_psc_approvals') ?> <?= $this->lang->line('sanctioned_amount') ?>
            <span class="view-amount-log" 
                        data-project-id="<?php echo $project->project_id ?? ''; ?>" 
                        data-amount-type="sfc_efc_psc_sanctioned_amount" 
                        data-title="<?= $this->lang->line('sfc_efc_psc_approvals') ?> Cost History">
                        <i class="fa fa-info-circle"></i>
                    </span>
            </label>
                <div class="widget-input-field-wrapper inr-text input-field-property">
                    <span class="input-field-icon">
                        <i class="mdi mdi-currency-inr"></i>
                    </span>
                    <input type="text" class="form-control cost-sync-project-sfc-cost" onpaste="return false;" oncopy="return false;" ondrop="return false;" onkeypress="onlynumeric(event)" id="sfc_efc_psc_sanctioned_amount" placeholder="<?= $this->lang->line('sanctioned_amount') ?>" name="sfc_efc_psc_sanctioned_amount" class="form-control"
                        value="<?php if (isset($project) && !empty($project->sfc_efc_psc_sanctioned_amount)) echo $project->sfc_efc_psc_sanctioned_amount ?? ''; ?>" />
                    <span class="amount-count">
                        <?= (!empty($project->sfc_efc_psc_sanctioned_amount)) ? convertToReadableFormatDataNumericSmall($project->sfc_efc_psc_sanctioned_amount) : '' ?>
                    </span>
                </div>
                <span class="amount-text-info">
                    <?= (!empty($project->sfc_efc_psc_sanctioned_amount)) ? numberToIndianWords($project->sfc_efc_psc_sanctioned_amount) : '' ?>
                </span>
            </div>
        </div>

    </div>
    <hr/>


    <div class="row">
        <div class="col-lg-6 col-sm-6 col-6" style="<?= isVisible($status, [2]) ?>">
            <div class="form-group mb-0">
                <label for="" class="form-label"><?= $this->lang->line('dpr_amount') ?>
                 <span class="view-amount-log" 
                        data-project-id="<?php echo $project->project_id ?? ''; ?>" 
                        data-amount-type="dpr_amount" 
                        data-title="DPR Cost History">
                        <i class="fa fa-info-circle"></i>
                    </span>
               </label>
                <div class="widget-input-field-wrapper inr-text input-field-property">
                    <span class="input-field-icon">
                        <i class="mdi mdi-currency-inr"></i>
                    </span>
                    <input type="text" class="form-control cost-sync-project-DPR-cost" onpaste="return false;" oncopy="return false;" ondrop="return false;" onkeypress="onlynumeric(event)" id="dpr_amount" placeholder="<?= $this->lang->line('dpr_amount') ?>" name="dpr_amount" class="form-control"
                        value="<?php if (isset($project) && !empty($project->dpr_amount)) echo $project->dpr_amount ?? ''; ?>" />
                    <span class="amount-count">
                        <?= (!empty($project->dpr_amount)) ? convertToReadableFormatDataNumericSmall($project->dpr_amount) : '' ?>
                    </span>
                </div>
                <span class="amount-text-info">
                    <?= (!empty($project->dpr_amount)) ? numberToIndianWords($project->dpr_amount) : '' ?>
                </span>
            </div>
        </div>
    </div>
    <hr/>



    <div class="row">
        <div class="col-md-6 " style="<?php if (@$project->technical_sanction != 1) {
                                            echo 'display:none;';
                                        } ?>">
            <div class="form-group mb-0">
                <label for="" class="form-label"><?= $this->lang->line('technical_sanction_amount') ?>
                  <span class="view-amount-log" 
                        data-project-id="<?php echo $project->project_id ?? ''; ?>" 
                        data-amount-type="technical_sanction_amount" 
                        data-title="<?= $this->lang->line('technical_sanction_amount') ?> Cost History">
                        <i class="fa fa-info-circle"></i>
                    </span>
               </label>
                <div class="widget-input-field-wrapper inr-text input-field-property">
                    <span class="input-field-icon">
                        <i class="mdi mdi-currency-inr"></i>
                    </span>
                    <input type="text" class="form-control cost-sync-project-tech-sen-cost" onpaste="return false;" oncopy="return false;" ondrop="return false;" onkeypress="onlynumeric(event)" id="technical_sanction_amount" placeholder="<?= $this->lang->line('technical_sanction_amount') ?>" name="technical_sanction_amount" class="form-control"
                        value="<?php if (isset($project) && !empty($project->technical_sanction_amount)) echo $project->technical_sanction_amount ?? ''; ?>" />
                    <span class="amount-count">
                        <?= (!empty($project->technical_sanction_amount)) ? convertToReadableFormatDataNumericSmall($project->technical_sanction_amount) : '' ?>
                    </span>
                </div>
                <span class="amount-text-info">
                    <?= (!empty($project->technical_sanction_amount)) ? numberToIndianWords($project->technical_sanction_amount) : '' ?>
                </span>


            </div>
        </div>

        <div class="col-md-6" style="<?php if (@$project->administrative_sanction != 1) {
                                            echo 'display:none;';
                                        } ?>">
            <div class="form-group mb-0">
                <label for="" class="form-label"><?= $this->lang->line('administrative_sanction_amount') ?>
                <span class="view-amount-log" 
                        data-project-id="<?php echo $project->project_id ?? ''; ?>" 
                        data-amount-type="administrative_sanction_amount" 
                        data-title="<?= $this->lang->line('administrative_sanction_amount') ?> Cost History">
                        <i class="fa fa-info-circle"></i>
                    </span>
            </label>

                <div class="widget-input-field-wrapper inr-text input-field-property">
                    <span class="input-field-icon">
                        <i class="mdi mdi-currency-inr"></i>
                    </span>
                    <input type="text" class="form-control cost-sync-project-admini-sen-cost" onpaste="return false;" oncopy="return false;" ondrop="return false;" onkeypress="onlynumeric(event)" id="administrative_sanction_amount" placeholder="<?= $this->lang->line('administrative_sanction_amount') ?>" name="administrative_sanction_amount" class="form-control"
                        value="<?php if (isset($project) && !empty($project->administrative_sanction_amount)) echo $project->administrative_sanction_amount ?? ''; ?>" />
                    <span class="amount-count">
                        <?= (!empty($project->administrative_sanction_amount)) ? convertToReadableFormatDataNumericSmall($project->administrative_sanction_amount) : '' ?>
                    </span>
                </div>
                <span class="amount-text-info">
                    <?= (!empty($project->administrative_sanction_amount)) ? numberToIndianWords($project->administrative_sanction_amount) : '' ?>
                </span>




            </div>
        </div>

    </div>
    <hr/>

    <!-- <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="" class="form-label">Tendar (Financial </?= $this->lang->line('sanctioned_amount') ?>)</label>
                <div class="position-relative">
                    <span class="currency"></?= $this->lang->line('inr') ?></span>
                    <div class="widget-input-field-wrapper inr-text input-field-property">
                        <span class="input-field-icon">
                            <i class="mdi mdi-currency-inr"></i>
                        </span>
                        <input type="text" class="form-control cost-sync-project-tender-financial-san-cost" onpaste="return false;" oncopy="return false;" ondrop="return false;" onkeypress="onlynumeric(event)" id="tender_financial_sanction_amount" placeholder="<?= $this->lang->line('sanctioned_amount') ?>" name="tender_financial_sanction_amount" class="form-control"
                            value="</?php if (isset($project) && !empty($project->tender_financial_sanction_amount)) echo $project->tender_financial_sanction_amount ?? ''; ?>" />
                        <span class="amount-count">
                            </?= (!empty($project->tender_financial_sanction_amount)) ? convertToReadableFormatDataNumericSmall($project->tender_financial_sanction_amount) : '' ?>
                        </span>
                    </div>
                    <span class="amount-text-info">
                        </?= (!empty($project->tender_financial_sanction_amount)) ? numberToIndianWords($project->tender_financial_sanction_amount) : '' ?>
                    </span>
                </div>

            </div>
        </div>
    </div> -->



    <div class="col-12 mt-2">
        
        <div class="d-flex align-items-center justify-content-between mt-2 mb-3">
            <h5 class="text-dark font-weight-bold mb-0">Financial Distribution Breakdown Setup</h5>
            <button type="button" class="btn btn-success btn-sm btn-add-row-fund-distribution">
                <i class="bi bi-plus-lg"></i> Add New Financial Distribution Row
            </button>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered" id="financeDistributionTable">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 32%;">Cost Component</th>
                        <th style="width: 20%;">Amount</th>
                        <th style="width: 10%;">GST (%)</th>
                        <th style="width: 15%;">GST Amount</th>
                        <th style="width: 20%;">Total (Amt + GST)</th>
                        <th style="width: 3%; text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    // 1. Saved finances ko ID ke mutabiq map kar lete hain taaki aasani se access ho sake
                    $saved_by_type = array();
                    if (!empty($saved_finances)) {
                        foreach ($saved_finances as $saved) {
                            $saved_by_type[$saved->finance_distribution_type_id] = $saved;
                        }
                    }
                    ?>

                    <?php
                    // LA SECTION
                    $la_saved = $saved_by_type[1] ?? null; // Check kya database me ID 1 saved hai?
                    $la_amount = $la_saved ? $la_saved->amount : ($project->land_acquisition_amount ?? '0.00');
                    $la_gst_per = $la_saved ? $la_saved->gst_percent : '';
                    $la_gst_amt = $la_saved ? $la_saved->gst_amount : '';
                    $la_total   = $la_saved ? $la_saved->total_amount : '';
                    ?>
                    <?php if(isset($project) && $project->land_acquisition_req==1){ ?>
                  
                    <tr data-distrtributionType="1">
                        <td>
                            <select name="finance_distribution_type_id[]" class="form-control finance_distribution-type" required>
                                <option value="1">Total amount for Land Acquisition & Compensation</option>
                            </select>
                        </td>

                        <!-- Amount -->
                        <td>
                            <div class="widget-input-field-wrapper inner-table-value inr-text input-field-property">
                                <span class="input-field-icon">
                                    <i class="mdi mdi-currency-inr"></i>
                                </span>

                                <input type="text"
                                    style="background-color: #e7e7e7 !important;"
                                    name="finance_distribution_amount[]"
                                    class="form-control finance_distribution-amount"
                                    onkeypress="onlynumeric(event)"
                                    value="<?= $la_amount; ?>"
                                    readonly>

                                
                            </div>
                            <span class="amount-count">
                                    <?= (!empty($la_amount)) ? convertToReadableFormatDataNumericSmall($la_amount) : '' ?>
                            </span>

                            <span class="amount-text-info">
                                <?= (!empty($la_amount)) ? numberToIndianWords($la_amount) : '' ?>
                            </span>
                        </td>

                        <!-- GST % -->
                        <td>
                            <input type="text"
                                name="finance_distribution_gst_percent[]"
                                class="form-control finance_distribution-gst-percent percent-box"
                                onkeypress="onlynumeric(event)"
                                value="<?= $la_gst_per; ?>">
                        </td>

                        <!-- GST Amount -->
                        <td>
                            <div class="widget-input-field-wrapper inner-table-value inr-text input-field-property">
                                <span class="input-field-icon">
                                    <i class="mdi mdi-currency-inr"></i>
                                </span>

                                <input type="text"
                                    style="background-color: #e7e7e7 !important;"
                                    name="finance_distribution_gst_amount[]"
                                    class="form-control finance_distribution-gst-amount"
                                    value="<?= $la_gst_amt; ?>"
                                    readonly>

                            </div>
                            <span class="amount-count">
                                    <?= (!empty($la_gst_amt)) ? convertToReadableFormatDataNumericSmall($la_gst_amt) : '' ?>
                            </span>

                            <span class="amount-text-info">
                                <?= (!empty($la_gst_amt)) ? numberToIndianWords($la_gst_amt) : '' ?>
                            </span>
                        </td>

                        <!-- Total -->
                        <td>
                            <div class="widget-input-field-wrapper inner-table-value inr-text input-field-property">
                                <span class="input-field-icon">
                                    <i class="mdi mdi-currency-inr"></i>
                                </span>

                                <input type="text"
                                    style="background-color: #e7e7e7 !important;"
                                    name="finance_distribution_total[]"
                                    class="form-control finance_distribution-total"
                                    value="<?= $la_total; ?>"
                                    readonly>
 
                            </div>
                             <span class="amount-count">
                                    <?= (!empty($la_total)) ? convertToReadableFormatDataNumericSmall($la_total) : '' ?>
                                </span>

                            <span class="amount-text-info">
                                <?= (!empty($la_total)) ? numberToIndianWords($la_total) : '' ?>
                            </span>
                        </td>

                        <td class="text-center"></td>
                    </tr>

                    <?php } ?>

                    <?php //agreement amount 
                    $ag_saved = $saved_by_type[2] ?? null; // Check kya database me ID 2 saved hai?
                    $ag_amount = $ag_saved ? $ag_saved->amount : ($project->agreement_amount ?? '0.00');
                    $ag_gst_per = $ag_saved ? $ag_saved->gst_percent : '';
                    $ag_gst_amt = $ag_saved ? $ag_saved->gst_amount : '';
                    $ag_total   = $ag_saved ? $ag_saved->total_amount : '';
                    ?>
                     <?php if(isset($project) && $project->agreement_signed==1){ ?>
                    <tr data-distrtributionType="2">
                        <td>
                            <select name="finance_distribution_type_id[]" class="form-control finance_distribution-type" required>
                                <option value="2">Agreement Amount</option>
                            </select>
                        </td>

                        <!-- Agreement Amount -->
                        <td>
                            <div class="widget-input-field-wrapper inner-table-value inr-text input-field-property">
                                <span class="input-field-icon">
                                    <i class="mdi mdi-currency-inr"></i>
                                </span>

                                <input type="text"
                                    style="background-color: #e7e7e7 !important;"
                                    name="finance_distribution_amount[]"
                                    class="form-control finance_distribution-amount"
                                    onkeypress="onlynumeric(event)"
                                    value="<?= $ag_amount; ?>"
                                    readonly>

                                
                            </div>
                            <span class="amount-count">
                                    <?= (!empty($ag_amount)) ? convertToReadableFormatDataNumericSmall($ag_amount) : '' ?>
                                </span>

                            <span class="amount-text-info">
                                <?= (!empty($ag_amount)) ? numberToIndianWords($ag_amount) : '' ?>
                            </span>
                        </td>

                        <!-- GST % -->
                        <td>
                            <input type="text"
                                name="finance_distribution_gst_percent[]"
                                class="form-control finance_distribution-gst-percent percent-box"
                                onkeypress="onlynumeric(event)"
                                value="<?= $ag_gst_per; ?>">
                        </td>

                        <!-- GST Amount -->
                        <td>
                            <div class="widget-input-field-wrapper inner-table-value inr-text input-field-property">
                                <span class="input-field-icon">
                                    <i class="mdi mdi-currency-inr"></i>
                                </span>

                                <input type="text"
                                    style="background-color: #e7e7e7 !important;"
                                    name="finance_distribution_gst_amount[]"
                                    class="form-control finance_distribution-gst-amount"
                                    value="<?= $ag_gst_amt; ?>"
                                    readonly>

                            </div>
                            <span class="amount-count">
                                    <?= (!empty($ag_gst_amt)) ? convertToReadableFormatDataNumericSmall($ag_gst_amt) : '' ?>
                            </span>

                            <span class="amount-text-info">
                                <?= (!empty($ag_gst_amt)) ? numberToIndianWords($ag_gst_amt) : '' ?>
                            </span>
                        </td>

                        <!-- Total Amount -->
                        <td>
                            <div class="widget-input-field-wrapper inner-table-value inr-text input-field-property">
                                <span class="input-field-icon">
                                    <i class="mdi mdi-currency-inr"></i>
                                </span>

                                <input type="text"
                                    style="background-color: #e7e7e7 !important;"
                                    name="finance_distribution_total[]"
                                    class="form-control finance_distribution-total"
                                    value="<?= $ag_total; ?>"
                                    readonly>
                                
                            </div>
                            <span class="amount-count">
                                    <?= (!empty($ag_total)) ? convertToReadableFormatDataNumericSmall($ag_total) : '' ?>
                                </span>

                            <span class="amount-text-info">
                                <?= (!empty($ag_total)) ? numberToIndianWords($ag_total) : '' ?>
                            </span>
                        </td>

                        <td class="text-center"></td>
                    </tr>

                    <?php } ?>
                    <?php
                    if (!empty($saved_finances)) {
                        foreach ($saved_finances as $saved) {
                            // Agar ID 1 ya 2 hai toh use skip kar do kyunki humne upar handle kar liya hai
                            if (in_array($saved->finance_distribution_type_id, [1, 2])) {
                                continue;
                            }

                           

                    ?>
                            <tr data-distrtributionType="<?= $saved->finance_distribution_type_id; ?>">
                                <td>
                                    <select name="finance_distribution_type_id[]" class="form-control finance_distribution-type" required>
                                        <?php foreach ($FundDistributionType as $type) { ?>
                                            <option value="<?= $type->id; ?>" <?= ($type->id == $saved->finance_distribution_type_id) ? 'selected' : ''; ?>>
                                                <?= $type->name; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </td>

                                <!-- Amount -->
                                <td>
                                    <div class="widget-input-field-wrapper inner-table-value inr-text input-field-property">
                                        <span class="input-field-icon">
                                            <i class="mdi mdi-currency-inr"></i>
                                        </span>

                                        <input type="text"
                                            name="finance_distribution_amount[]"
                                            class="form-control finance_distribution-amount"
                                            onkeypress="onlynumeric(event)"
                                            value="<?= $saved->amount; ?>">

                                       
                                    </div>
                                     <span class="amount-count">
                                            <?= (!empty($saved->amount)) ? convertToReadableFormatDataNumericSmall($saved->amount) : '' ?>
                                     </span>

                                    <span class="amount-text-info">
                                        <?= (!empty($saved->amount)) ? numberToIndianWords($saved->amount) : '' ?>
                                    </span>
                                </td>

                                <!-- GST % -->
                                <td>
                                    <input type="text"
                                        name="finance_distribution_gst_percent[]"
                                        class="form-control finance_distribution-gst-percent percent-box"
                                        onkeypress="onlynumeric(event)"
                                        value="<?= $saved->gst_percent; ?>">
                                </td>

                                <!-- GST Amount -->
                                <td>
                                    <div class="widget-input-field-wrapper inner-table-value inr-text input-field-property">
                                        <span class="input-field-icon">
                                            <i class="mdi mdi-currency-inr"></i>
                                        </span>

                                        <input type="text"
                                            style="background-color: #e7e7e7 !important;"
                                            name="finance_distribution_gst_amount[]"
                                            class="form-control finance_distribution-gst-amount"
                                            value="<?= $saved->gst_amount; ?>"
                                            readonly>

                                        
                                    </div>

                                    <span class="amount-count">
                                            <?= (!empty($saved->gst_amount)) ? convertToReadableFormatDataNumericSmall($saved->gst_amount) : '' ?>
                                        </span>

                                    <span class="amount-text-info">
                                        <?= (!empty($saved->gst_amount)) ? numberToIndianWords($saved->gst_amount) : '' ?>
                                    </span>
                                </td>

                                <!-- Total Amount -->
                                <td>
                                    <div class="widget-input-field-wrapper inner-table-value inr-text input-field-property">
                                        <span class="input-field-icon">
                                            <i class="mdi mdi-currency-inr"></i>
                                        </span>

                                        <input type="text"
                                            style="background-color: #e7e7e7 !important;"
                                            name="finance_distribution_total[]"
                                            class="form-control finance_distribution-total"
                                            value="<?= $saved->total_amount; ?>"
                                            readonly>

                                        
                                    </div>
                                    <span class="amount-count">
                                            <?= (!empty($saved->total_amount)) ? convertToReadableFormatDataNumericSmall($saved->total_amount) : '' ?>
                                    </span>

                                    <span class="amount-text-info">
                                        <?= (!empty($saved->total_amount)) ? numberToIndianWords($saved->total_amount) : '' ?>
                                    </span>
                                </td>

                                <td class="text-center">
                                    <button type="button" id="<?=  $saved->id ?>" class="btn btn-danger btn-sm fund-distribution-remove">
                                     <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                    <?php }
                    } ?>
                </tbody>
                <?php
                // Totals initialization
                $grand_amount = 0.00;
                $grand_gst    = 0.00;
                $grand_total  = 0.00;

                // 1. Land Compensation sum array me add karein
                $grand_amount += (float)$la_amount;
                $grand_gst    += (float)($la_gst_amt ?: 0);
                $grand_total  += (float)($la_total ?: 0);

                // 2. Agreement Amount sum array me add karein
                $grand_amount += (float)$ag_amount;
                $grand_gst    += (float)($ag_gst_amt ?: 0);
                $grand_total  += (float)($ag_total ?: 0);

                // 3. Baaki dynamic values ka sum loop chalakar add karein
                if (!empty($saved_finances)) {
                    foreach ($saved_finances as $saved) {
                        if (!in_array($saved->finance_distribution_type_id, [1, 2])) {
                            $grand_amount += (float)$saved->amount;
                            $grand_gst    += (float)$saved->gst_amount;
                            $grand_total  += (float)$saved->total_amount;
                        }
                    }
                }
                ?>
                <tfoot class="bg-light" style="font-weight: bold; background-color: #f8f9fa;">
                    <tr>
                        <td class="text-right" style="vertical-align: middle; text-align: right;">
                            <strong>Grand Total:</strong>
                        </td>
                        <!-- Grand Amount -->
                        <td>
                            <span id="footer_grand_amount"><?= number_format($grand_amount, 2, '.', ''); ?></span>
                            <div class="amount-count">
                                (<?= !empty($grand_amount) ? convertToReadableFormatDataNumericSmall($grand_amount) : '' ?>)
                            </div>
                            <div class="amount-text-info">
                                <?= !empty($grand_amount) ? numberToIndianWords($grand_amount) : '' ?>
                            </div>
                        </td>
                        <td></td>
                        <!-- Grand GST Amount -->
                        <td>
                            <span id="footer_grand_gst_amount"><?= number_format($grand_gst, 2, '.', ''); ?></span>
                            <div class="amount-count">
                                (<?= !empty($grand_gst) ? convertToReadableFormatDataNumericSmall($grand_gst) : '' ?>)
                            </div>
                            <div class="amount-text-info">
                                <?= !empty($grand_gst) ? numberToIndianWords($grand_gst) : '' ?>
                            </div>
                        </td>
                        <!-- Grand Total Amount -->
                        <td>
                            <span id="footer_grand_total"><?= number_format($grand_total, 2, '.', ''); ?></span>
                            <div class="amount-count">
                                (<?= !empty($grand_total) ? convertToReadableFormatDataNumericSmall($grand_total) : '' ?>)
                            </div>
                            <div class="amount-text-info">
                                <?= !empty($grand_total) ? numberToIndianWords($grand_total) : '' ?>
                            </div>
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>



