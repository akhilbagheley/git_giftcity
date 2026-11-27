<?php if (!empty($inspectionList)): ?>
    <div class="table-responsive table-grid-view mobile-table-view reports__table__list">
        <table class="table table-bordered table-stripped report-table" id="projectInspectionTbl">
            <thead class="header-dark">
                <tr>
                    <th>Sr. No.</th>
                    <th>Department</th>
                    <th>Project Count</th>
                    <th>Work Order Issued</th>
                    <th>Projects With Physical Progress</th>
                    <th>Projects Covered In Inspection</th>
                    <th>Total No. of Inspection</th>

                    <?php if (!empty($dateList)):
                        foreach ($dateList as $dataVal): ?>
                            <th id="<?php echo $dataVal->start_date; ?>">
                                <?php echo $dataVal->day . '-' . $dataVal->month . '-' . $dataVal->year; ?>
                            </th>
                    <?php endforeach;
                    endif; ?>

                </tr>
            </thead>
            <tbody>

                <?php
                if (!empty($inspectionList)):
                    $i = 0;
                    foreach ($inspectionList as $list):
                        $i++;

                        // Process custom formatted string into an associative array: ['YYYY-MM-DD' => Count]
                        $projectDatesAndCounts = [];
                        if (!empty($list->dayslist)) {
                            $pairs = explode('|', $list->dayslist);
                            foreach ($pairs as $pair) {
                                $parts = explode(':', $pair);
                                if (count($parts) === 2) {
                                    $projectDatesAndCounts[trim($parts[0])] = (int)trim($parts[1]);
                                }
                            }
                        }
                ?>
                        <tr>
                            <td data-title="Sr. No."><?= $i ?> </td>
                            <td data-title="Department"><?= $list->agency_name ?></td>
                            <td data-title="Project Count" class="text-center"><b><?= $list->projectCount ?></b></td>
                            <td data-title="Work Order Issued" class="text-center"><b><?= $list->workOrderIssuedCount ?></b></td>
                            <td data-title="Projects With Physical Progress" class="text-center"><b><?= $list->projectsWithProgressCount ?></b></td>
                            <td data-title="Projects Covered In Inspection" class="text-center"><b><?= $list->projectsCoveredInInspectionCount ?></b></td>
                            <td data-title="Total No. of Inspection" class="text-center"><b><?= $list->inspectionCount ?></b></td>

                            <?php
                            if (!empty($dateList)):
                                foreach ($dateList as $dataVal):
                                    $heading = $dataVal->day . '-' . $dataVal->month . '-' . $dataVal->year;
                                    $currentQueryDate = $dataVal->start_date;

                                    // Check if inspections happened on this loop's date column
                                    if (array_key_exists($currentQueryDate, $projectDatesAndCounts)):
                                        $countForDay = $projectDatesAndCounts[$currentQueryDate]; // Get the real project count
                            ?>
                                        <td data-title="<?php echo $heading; ?>"
                                            class="text-center bg-success text-white">
                                            <b><?= $countForDay ?></b>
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