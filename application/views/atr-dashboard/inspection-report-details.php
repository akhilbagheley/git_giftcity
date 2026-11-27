<div class="inspection-project-details">
    <!-- <h2 class="insp-title">Project Information</h2> -->
    <div class="insp-work-desc">
        <h2 class="work-name">
            <span class="work-label">Project Title</span>
            <?= $AllotmentProjectDetailsData->project_title ?? ''; ?>
        </h2>
        <h2 class="work-name work-date">
            <span class="work-label">Inspection Allotment Date</span>
            <?= $AllotmentProjectDetailsData->start_date ?? ''; ?>
        </h2>
    </div>
</div>



<?php 
$inspectionCount = 1;

foreach ($reports as $reportItem) {
    if ($reportItem['report']->inspection_status == 1) { ?>
        
        <div class="inspection-wrapper"> 
            <div class="insp-card mb-2">
                <div class="insp-card-header">
                    <h2 class="insp-title">
                        <b class="text-primary mr-1"><?= $inspectionCount; ?>.</b> Inspection
                    </h2>
                </div>

                <div class="insp-card-body">
                    <ul class="list-view">
                        <li>
                            <span class="list-v-label">Officer</span>
                            <span class="label-value">
                                <?= $reportItem['report']->inspection_officer_details; ?>
                            </span>
                        </li>

                        <li>
                            <span class="list-v-label">Inspection Date</span>
                            <span class="label-value">
                                <?= $reportItem['report']->inspection_date; ?>
                            </span>
                        </li>

                        <li>
                            <span class="list-v-label">Inspection Report</span>
                            <span class="label-value file-text">
                                <?php if (!empty($reportItem['report']->report_file)) { ?>
                                    <a href="<?= base_url('uploads/inspection_document/' . $reportItem['report']->report_file); ?>"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fa fa-file-word-o"></i> View Document
                                    </a>
                                <?php } else { ?>
                                    <span class="text-muted">No File Uploaded</span>
                                <?php } ?>
                            </span>
                        </li>

                        <li class="full-row">
                            <span class="list-v-label">Inspection Remark</span>
                            <span class="label-value">
                                <?= $reportItem['report']->inspection_remark; ?>
                            </span>
                        </li>
                    </ul>

                    <div class="observetion-view">
                        <h2 class="insp-title">Inspection Observations</h2>

                        <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar">
                            <?php if (!empty($reportItem['observations'])) { ?>
                                <table class="table table-bordered table-sm obs-table mb-0">
                                    <thead class="header-dark">
                                        <tr>
                                            <th style="width: 50%;">Observation</th>
                                            <th style="width: 50%;">Reply</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($reportItem['observations'] as $obs) { ?>
                                            <tr>
                                                <td data-title="Observation">
                                                    <?= $obs->observation_text; ?>
                                                </td>
                                                <td data-title="Reply">
                                                    <?= $obs->observation_answer; ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            <?php } else { ?>
                                <div class="no-obs text-danger">
                                    <i class="fa fa-info-circle mr-1"></i>
                                    No Observations Found
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

<?php 
        $inspectionCount++; // ✅ increment only when status == 1
    }
}
?>
