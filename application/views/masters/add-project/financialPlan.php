<div class="card shadow-sm border-0 milestone-container mb-4">
    <div class="card-header bg-light border-bottom py-3">
        <h5 class="mb-0 text-primary fw-semibold">
            <i class="bi bi-calendar-check me-2"></i>Progress Milestones (as per contract)
        </h5>
    </div>
    <div class="card-body p-4">
        <div class="row g-3 mb-2 border-bottom pb-4">
            <div class="col-md-2">
                <div class="form-group">
                    <label class="form-label text-muted fw-medium small">Start Date (As per Agreement)</label>
                    <div class="input-group">
                        <?php if (isset($project) && !empty($project->project_start_date)) echo date('d-m-Y', strtotime($project->project_start_date)); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label class="form-label text-muted fw-medium small">End Date (As per Agreement)</label>
                    <div class="input-group">
                        <?php if (isset($project) && !empty($project->project_completion_date)) echo date('d-m-Y', strtotime($project->project_completion_date)); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label text-muted fw-medium small"> Agreement Amount(Without GST)</label>
                    <div class="">
                        <p><span class="amount-count">
                                <?= (!empty($project->agreement_amount)) ? convertToReadableFormatDataNumericSmall($project->agreement_amount) : '' ?>
                            </span></p>
                        <p><span class="amount-text-info">
                                <?= (!empty($project->agreement_amount)) ? numberToIndianWords($project->agreement_amount) : '' ?>
                            </span></p>
                    </div>
                </div>
            </div>
            <?php
            foreach ($saved_finances as $saved) {
                if ($saved->finance_distribution_type_id == 2) {
                    $agreement_gst_percent = $saved->gst_percent;
                    $agreement_gst_amount = $saved->gst_amount;
                    $agreement_total_amount = $saved->total_amount;
                }
            }
            ?>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label text-muted fw-medium small"> Agreement Amount (With GST)</label>
                    <div class="">
                        <span class="amount-count">
                            <?= (!empty($agreement_total_amount)) ? convertToReadableFormatDataNumericSmall($agreement_total_amount) : '' ?>
                        </span>

                        <span class="amount-text-info">
                            <?= (!empty($agreement_total_amount)) ? numberToIndianWords($agreement_total_amount) : '' ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <input type="hidden" id="milestone_id" value="">
                <label for="milestone_name" class="form-label fw-medium small text-secondary">Milestone Name</label>
                <input type="text" id="milestone_name" class="form-control" placeholder="Milestone Name">
            </div>

            <div class="col-md-3">
                <label for="milestone_date" class="form-label fw-medium small text-secondary">Milestone Date</label>
                <input type="date" id="milestone_date" class="form-control">
            </div>

            <div class="col-md-4">
                <label for="milestone_amount" class="form-label fw-medium small text-secondary">Payable Amount (As per contract)</label>
                <div class="input-group">
                    <input type="number" id="milestone_amount" class="form-control" placeholder="Contract Amount" min="0">

                </div>
            </div>

            <div class="col-md-2">
                <button type="button" id="btn-add-milestone" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-1 py-2">
                    Add Milestone
                </button>
            </div>
        </div>

        <hr class="my-4 text-muted">

        <div class="row">
            <div class="col-12">
                <h6 class="fw-semibold text-secondary mb-3">
                    <i class="bi bi-list-ul me-2"></i>Added Milestones List
                </h6>

                <?php
                $totalWithoutGST = 0;
                $totalWithGST    = 0;

                if (!empty($project_milestoneList)) {
                    foreach ($project_milestoneList as $mileStone) {

                        $amount = (float) $mileStone->milestone_amount;

                        $totalWithoutGST += $amount;
                        $totalWithGST    += ($amount * 1.18);
                    }
                }

                $agreementAmount = (float) ($project->agreement_amount ?? 0);

                /*
|--------------------------------------------------------------------------
| Round amounts for accurate comparison
|--------------------------------------------------------------------------
*/

                $milestoneAmountCompare = round($totalWithoutGST, 2);
                $agreementAmountCompare = round($agreementAmount, 2);

                /*
|--------------------------------------------------------------------------
| Compare Milestone Amount with Agreement Amount
|--------------------------------------------------------------------------
*/

                if ($milestoneAmountCompare > $agreementAmountCompare) {

                    // Greater → Red
                    $summaryBgClass = 'bg-danger-subtle border-danger';
                    $messageClass   = 'text-danger';
                    $iconClass      = 'bi-exclamation-triangle-fill';

                    $message = 'Milestone Amount is greater than Agreement Amount.';
                } elseif ($milestoneAmountCompare < $agreementAmountCompare) {

                    // Less → Yellow
                    $summaryBgClass = 'bg-warning-subtle border-warning';
                    $messageClass   = 'text-warning';
                    $iconClass      = 'bi-exclamation-circle-fill';

                    $message = 'Milestone Amount is less than Agreement Amount.';
                } else {

                    // Equal → Green
                    $summaryBgClass = 'bg-success-subtle border-success';
                    $messageClass   = 'text-success';
                    $iconClass      = 'bi-check-circle-fill';

                    $message = 'Milestone Amount is equal to Agreement Amount.';
                }
                ?>

                <div class="p-3 mb-3 rounded border <?= $summaryBgClass; ?>">

                    <!-- Status Message -->
                    <div class="fw-bold <?= $messageClass; ?> mb-3">

                        <i class="bi <?= $iconClass; ?> me-1"></i>

                        <?= $message; ?>

                    </div>

                    <div class="row g-3">

                        <!-- Without GST -->
                        <div class="col-md-6">

                            <div class="card border-0 shadow-sm h-100">

                                <div class="card-body">

                                    <div class="text-muted small mb-1">
                                        Total Payable Amount (Without GST)
                                    </div>

                                    <span class="amount-count">

                                        <?= (!empty($totalWithoutGST))
                                            ? convertToReadableFormatDataNumericSmall($totalWithoutGST)
                                            : '' ?>

                                    </span>

                                    <span class="amount-text-info">

                                        <?= (!empty($totalWithoutGST))
                                            ? numberToIndianWords($totalWithoutGST)
                                            : '' ?>

                                    </span>

                                </div>

                            </div>

                        </div>


                        <!-- With GST -->
                        <div class="col-md-6">

                            <div class="card border-0 shadow-sm h-100">

                                <div class="card-body">

                                    <div class="text-muted small mb-1">
                                        Total Payable Amount (With 18% GST)
                                    </div>

                                    <span class="amount-count">

                                        <?= (!empty($totalWithGST))
                                            ? convertToReadableFormatDataNumericSmall($totalWithGST)
                                            : '' ?>

                                    </span>

                                    <span class="amount-text-info">

                                        <?= (!empty($totalWithGST))
                                            ? numberToIndianWords($totalWithGST)
                                            : '' ?>

                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle border" id="milestones-table">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 8%;">#</th>
                                <th>Milestone Name</th>
                                <th>Milestone Date</th>
                                <th>Payable Amount (Without GST)</th>
                                <th>Payable Amount (With GST)</th>
                                <th style="width: 12%;" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody id="milestone-list-body">
                            <?php
                            $MS = 1;
                            if (!empty($project_milestoneList)) {
                                foreach ($project_milestoneList as $mileStoneList) {
                                    $milestoneWithGSTAmount =  number_format($mileStoneList->milestone_amount * 1.18, 2);
                            ?>
                                    <tr>
                                        <td><?= $MS;  ?></td>
                                        <td><?= $mileStoneList->milestone_name ?></td>
                                        <td><?= formatProjectDate($mileStoneList->milestone_date) ?></td>
                                        <td><?= $mileStoneList->milestone_amount ?></td>
                                        <td><?= $milestoneWithGSTAmount ?></td>
                                        <td class="text-center">
                                            <button type="button"
                                                class="btn btn-sm btn-primary btn-edit-milestone"
                                                data-id="<?= $mileStoneList->id; ?>"
                                                data-name="<?= htmlspecialchars($mileStoneList->milestone_name, ENT_QUOTES); ?>"
                                                data-date="<?= $mileStoneList->milestone_date; ?>"
                                                data-amount="<?= $mileStoneList->milestone_amount; ?>">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button type="button"
                                                class="btn btn-sm btn-info view-amount-log"
                                                data-project-id="<?= $project->project_id ?? ''; ?>"
                                                data-amount-type="mile_stone"
                                                data-related-id="<?= $mileStoneList->id; ?>"
                                                data-title="Milestone Amount History"
                                                title="View Amount History">
                                                <i class="fa fa-info-circle"></i>
                                            </button>
                                            <button type="button"
                                                class="btn btn-sm btn-danger btn-delete-milestone"
                                                data-id="<?= $mileStoneList->id; ?>"
                                                data-name="<?= htmlspecialchars($mileStoneList->milestone_name, ENT_QUOTES); ?>"
                                                title="Delete Milestone">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>

                                    </tr>

                                <?php $MS++;
                                }
                            } else { ?>
                                <tr id="no-data-row">
                                    <td colspan="6" class="text-center text-muted py-3">No milestones added yet.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>