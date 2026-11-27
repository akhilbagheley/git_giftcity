<?php if (!empty($inspectionList)): ?>
    <div class="table-responsive table-grid-view mobile-table-view reports__table__list">
        <table class="table table-bordered table-stripped report-table" id="projectInspectionTbl">
            <thead class="header-dark">
                <tr>
                    <th>Sr. No.</th>
                    <th>Agency</th>
                    <th>Project</th>
                    <th>Critical Project</th>
                    <th>Total No. of Inspection</th>

                    <?php if (!empty($dateList)):
    foreach ($dateList as $dataVal): ?>
        <th id="<?php echo $dataVal->start_date; ?>">
            <?php echo $dataVal->day . '-' . $dataVal->month . '-' . $dataVal->year; ?>
        </th>
<?php endforeach; endif; ?>

                </tr>
            </thead>
            <tbody>

                <?php
                if (!empty($inspectionList)):
                    $i = 0;
                    foreach ($inspectionList as $list):
                        $i++;

                        $projectDates = !empty($list->dayslist) ? explode(',', $list->dayslist) : [];
                        $projectDates = array_map('trim', $projectDates);
                ?>
                        <tr>
                            <td data-title="Sr. No."><?= $i ?> </td>
                            <td data-title="Agency"><?= $list->agency_name ?></td>
                            <td data-title="Project"><?= $list->project_title ?></td>
                            <td data-title="Critical Project"><?= ($list->is_critical_project == 1) ? 'Yes' : 'No'; ?></td>
                            <td data-title="Total No. of Inspection" class="text-center"><b><?= $list->inspectionCount ?></b>
                             <small><a target="new" href="<?= base_url('InspectionReport/projectWiseInspectionSummary/'.$list->project_id) ?>" class="btn btn-primary">View All Inspection</a></small>
                        </td>
                            <?php
                            if (!empty($dateList)):
                                foreach ($dateList as $dataVal):

                                    $heading = $dataVal->day . '-' . $dataVal->month . '-' . $dataVal->year;

                                    if (in_array($dataVal->start_date, $projectDates)): ?>
                                        <td data-title="<?php echo $heading; ?>"
                                            class="text-center bg-success text-white">
                                            <b>1</b>
                                        </td>
                                    <?php else: ?>
                                        <td data-title="<?php echo $heading; ?>"
                                            class="text-center"></td>
                            <?php endif;

                                endforeach;
                            endif;
                            ?>

                        </tr>
                    <?php endforeach; ?>


                <?php endif; ?>


            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="alert alert-danger p-2 text-center mb-0">
        <b>No data found.</b>
    </div>
<?php endif; ?>