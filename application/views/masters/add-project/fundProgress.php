<style>
    .physicalll-progress-header-card {
        background: #95b3e685;
        padding: 10px 10px;
        margin-bottom: 10px;
        border-radius: 7px;
        align-items: center;
    }

    .physicalll-progress-header-card .progress {
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        height: 16px;
        overflow: hidden;
        line-height: 0;
        font-size: .60938rem;
        background-color: #f6f6f6;
        border-radius: .25rem;
    }
</style>

<?php
// $adminFlag = userPermission('tts_admin');
$adminFlag = userPermission('add_project');
$adminFlagUpdated = userPermission('update_project');
$readonly = '';
$readonlyVal = '';
$basicDisabled = '';
if ((isset($adminFlag) && $adminFlag != 1) || (isset($adminFlagUpdated) && $adminFlagUpdated != 1)) {
    $readonly = "basicInformationReadOnly";
    $readonlyVal = 'readonly';
    $basicDisabled = 'basicInformationDisabledOnly';
}
?>
<div class="card-body">
    <div class="row">
        
        <div class="col-lg-5">
            <h5 class="text-dark font-weight-bold mb-2">Financial Progress Details</h5>
        </div>
        <div class="col-lg-7">
            <div class="row physicalll-progress-header-card">
                <div class="col-lg-8 col-sm-6 col-12">
                    <div class="form-group mb-1">
                        <?php
                        $actualProgress = ''; // Default blank
                        if (!empty($project->project_id)) {
                            $conArray = array('department_id' => array($project->project_department_id));
                            $getProgressDetails = projectPhysicalProgressNew($project->project_id, $conArray);

                            if (!empty($getProgressDetails) && isset($getProgressDetails[0]['actualProgress'])) {
                                $actualProgress = $getProgressDetails[0]['actualProgress'];
                            }
                        }

                        ?>
                        <label for="" class="form-label"><?= $this->lang->line('physical_progress') ?></label>
                        <!-- <input type="number" disabled  value="<?php echo $actualProgress; ?>" class="form-control"  min="0" max="100" step="0.01" placeholder="0.00 – 100.00 %">

                    <input type="hidden" name="physical_progress" id="physical_progress" value="<?php echo $actualProgress; ?>" class="form-control"
                        min="0" max="100" step="0.01" placeholder="0.00 – 100.00 %"> -->

                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: <?php echo $actualProgress; ?>%" aria-valuenow="<?php echo $actualProgress; ?>" aria-valuemin="0" aria-valuemax="100"><?php echo $actualProgress; ?>%</div>
                        </div>




                        <span id="err_physical_progress" class="text-danger"></span>
                    </div>
                </div>

                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="btn-toolbar mt-3">
                        <?php if (isset($project->project_id) && !empty($project->project_id)) { ?>
                            <a href="<?= base_url('Dashboard/downloadProjectPlanView/' . encrypt($project->project_id)); ?>" 
                            target="_blank" 
                            class="btn btn-info btn-sm">
                                <span class="btn-text">View Project Plan</span>
                            </a>
                        <?php } ?>
                    </div>
                </div>

                <small class="pl-2 mt-1">Note: Calculated from Task & Activity physical progress (As per project plan)</small>
            </div>
        </div>

        <div class="col-12">


            <div class="table-responsive">
                <table class="table table-bordered" id="financial-table">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 20%;">Finance Type <span class="text-danger">*</span></th>
                            <th style="width: 20%;">Amount <span class="text-danger">*</span></th>
                            <th style="width: 10%;">GST (%)</th>
                            <th style="width: 10%;">GST Amount</th>
                            <th style="width: 25%;">Total (Amt + GST)</th>
                            <th style="width: 25%;">Expenses (including GST)</th>
                            <th style="width: 5%;">% Progress</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($saved_finances)) {
                            foreach ($saved_finances as $saved) {
                        ?>
                                <tr>
                                    <td>
                                        <input type="hidden" name="finance_distribution_id[]" value="<?= $saved->id; ?>">
                                        <?php
                                        foreach ($FundProgressType as $type) {
                                            if ($type->id == $saved->finance_distribution_type_id) {
                                                echo $type->name.'<br>';
                                                if($saved->finance_distribution_type_id==2){
                                                    echo "<small style='font-weight: bold;'>Note: To be used for tracking Project Financial Progress.</small>";
                                                }
                                                break;
                                            }
                                        }
                                        ?>
                                    </td>

                                    <!-- Amount -->
                                    <td>
                                        <input type="text" class="form-control financial_progress-amount"
                                            value="<?= $saved->amount; ?>" disabled>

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
                                            class="form-control financial_progress-gst-percent"
                                            value="<?= $saved->gst_percent; ?>"
                                            disabled>
                                    </td>

                                    <!-- GST Amount -->
                                    <td>
                                        <input type="text"
                                            class="form-control financial_progress-gst-amount"
                                            value="<?= $saved->gst_amount; ?>"
                                            disabled>

                                        <span class="amount-count">
                                            <?= (!empty($saved->gst_amount)) ? convertToReadableFormatDataNumericSmall($saved->gst_amount) : '' ?>
                                        </span>

                                        <span class="amount-text-info">
                                            <?= (!empty($saved->gst_amount)) ? numberToIndianWords($saved->gst_amount) : '' ?>
                                        </span>
                                    </td>

                                    <!-- Total Amount -->
                                    <td>
                                        <input type="text"
                                            class="form-control row-total-amount"
                                            value="<?= $saved->total_amount; ?>"
                                            disabled>

                                        <span class="amount-count">
                                            <?= (!empty($saved->total_amount)) ? convertToReadableFormatDataNumericSmall($saved->total_amount) : '' ?>
                                        </span>

                                        <span class="amount-text-info">
                                            <?= (!empty($saved->total_amount)) ? numberToIndianWords($saved->total_amount) : '' ?>
                                        </span>
                                    </td>

                                    <!-- Expense Amount -->
                                    <td>
                                        <input type="text"
                                            name="financial_progress_total[]"
                                            class="form-control financial_expense-input"
                                            onpaste="return false;"
                                            oncopy="return false;"
                                            ondrop="return false;"
                                            autocomplete="off"
                                            onkeypress="return onlynumeric(event)"
                                            value="<?= $saved->expense_total_amount; ?>"
                                            placeholder="0.00">

                                        <span class="amount-count row-expense-count">
                                            <?= (!empty($saved->expense_total_amount)) ? convertToReadableFormatDataNumericSmall($saved->expense_total_amount) : '' ?>
                                        </span>

                                        <span class="amount-text-info row-expense-words">
                                            <?= (!empty($saved->expense_total_amount)) ? numberToIndianWords($saved->expense_total_amount) : '' ?>
                                        </span>
                                    </td>

                                    <!-- Progress -->
                                    <td class="text-center" style="vertical-align: middle; white-space: nowrap;">
                                        <span class="font-weight-bold row-progress-percent">
                                            <?= (!empty($saved->expense_percentage)) ? number_format((float)$saved->expense_percentage, 2, '.', '') : '0.00'; ?>%
                                        </span>

                                        <button type="button"
                                            class="btn btn-sm btn-outline-info ml-2 view-history-btn"
                                            data-id="<?= $saved->id; ?>"
                                            title="View Expense History">
                                            <i class="fa fa-info-circle"></i>
                                        </button>
                                    </td>
                                </tr>
                        <?php
                            }
                        }
                        ?>
                    </tbody>

                    <?php
                    $grand_amount = 0;
                    $grand_gst = 0;
                    $grand_total = 0;
                    $grand_expense = 0;
                    $grand_expense_percentage = 0;

                    if (!empty($saved_finances)) {
                        foreach ($saved_finances as $saved) {
                            $grand_amount += (float)$saved->amount;
                            $grand_gst += (float)$saved->gst_amount;
                            $grand_total += (float)$saved->total_amount;
                            $grand_expense += (float)($saved->expense_total_amount ?? 0);
                        }

                       if ((float)$grand_total > 0) {
                            $grand_expense_percentage += ((float)($grand_expense ?? 0) / (float)$grand_total) * 100;
                        } else {
                            $grand_expense_percentage += 0; 
                        }
                    }
                    ?>

                    <tfoot class="bg-light" style="font-weight:bold;background:#f8f9fa;">
                        <tr>

                            <td class="text-right">
                                <strong>Grand Total :</strong>
                            </td>

                            <!-- Grand Amount -->
                            <td>
                                <span id="footer_grand_amount">
                                    <?= number_format($grand_amount, 2, '.', ''); ?>
                                </span>

                                <div class="amount-count">
                                    (<?= ($grand_amount > 0) ? convertToReadableFormatDataNumericSmall($grand_amount) : ''; ?>)
                                </div>

                                <div class="amount-text-info">
                                    <?= ($grand_amount > 0) ? numberToIndianWords($grand_amount) : ''; ?>
                                </div>
                            </td>

                            <td></td>

                            <!-- Grand GST -->
                            <td>
                                <span id="footer_grand_gst_amount">
                                    <?= number_format($grand_gst, 2, '.', ''); ?>
                                </span>

                                <div class="amount-count">
                                    (<?= ($grand_gst > 0) ? convertToReadableFormatDataNumericSmall($grand_gst) : ''; ?>)
                                </div>

                                <div class="amount-text-info">
                                    <?= ($grand_gst > 0) ? numberToIndianWords($grand_gst) : ''; ?>
                                </div>
                            </td>

                            <!-- Grand Total -->
                            <td>
                                <span id="footer_grand_total">
                                    <?= number_format($grand_total, 2, '.', ''); ?>
                                </span>

                                <div class="amount-count">
                                    (<?= ($grand_total > 0) ? convertToReadableFormatDataNumericSmall($grand_total) : ''; ?>)
                                </div>

                                <div class="amount-text-info">
                                    <?= ($grand_total > 0) ? numberToIndianWords($grand_total) : ''; ?>
                                </div>
                            </td>

                            <!-- Grand Expense -->
                            <td>
                                <span id="footer_grand_expenses">
                                    <?= number_format($grand_expense, 2, '.', ''); ?>
                                </span>

                                <div class="amount-count">
                                    (<?= ($grand_expense > 0) ? convertToReadableFormatDataNumericSmall($grand_expense) : ''; ?>)
                                </div>

                                <div class="amount-text-info">
                                    <?= ($grand_expense > 0) ? numberToIndianWords($grand_expense) : ''; ?>
                                </div>
                            </td>

                            <!-- Progress -->
                            <td class="text-center">
                                <span id="footer_grand_progress">
                                    <?= number_format($grand_expense_percentage, 2, '.', ''); ?>%
                                </span>
                            </td>

                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>
</div>

<div class="modal simastha-modal fade" id="expenseHistoryModal" tabindex="-1" role="dialog" aria-labelledby="historyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="historyModalLabel"><i class="fa fa-history mr-2"></i> Expense Progress History Logs</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="history-modal-content">
                    <p class="text-center text-muted">Loading history records...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>