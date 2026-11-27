<?php if (!empty($officerList)): ?>
    <div class="table-responsive table-grid-view mobile-table-view reports__table__list">
        <table class="table table-bordered table-stripped report-table" id="projectInspectionTbl">
            <thead class="header-dark">
                <tr>
                    <th>Sr. No.</th>
                    <th>Officer Detail</th>
                    <th>Total No. of Inspection</th>

                    <?php if (!empty($dateList)):
                        foreach ($dateList as $dataVal): ?>
                            <th id="<?= $dataVal->start_date ?>">
                                <?= $dataVal->day . '-' . $dataVal->month . '-' . $dataVal->year ?>
                            </th>
                    <?php endforeach;
                    endif; ?>

                </tr>
            </thead>
            <tbody>

                <?php
                if (!empty($officerList)):
                    $i = 0;
                    foreach ($officerList as $list):
                        $i++;

                        $projectDates = !empty($list->dayslist)
                            ? array_map('trim', explode(',', $list->dayslist))
                            : [];
                ?>
                        <tr>
                            <td data-title="Sr. No."><?= $i ?></td>

                            <td data-title="Officer Detail">
                                <div class="officer-info-dt">
                                    <span class="officer-name">
                                        <i class="fa fa-user"></i>
                                        <?= $list->user_full_name; ?>
                                    </span>

                                    <span class="officer-designation">
                                        <i class="fa fa-id-badge"></i>
                                        <?= $list->user_designation; ?>
                                    </span>

                                    <span class="officer-agency">
                                        <i class="fa fa-building"></i>
                                        <?= $list->agency_name; ?>
                                    </span>

                                    <span class="officer-mobile">
                                        <i class="fa fa-phone"></i>
                                        <a href="tel:<?= preg_replace('/\s+/', '', $list->user_mobile); ?>">
                                            <?= $list->user_mobile; ?>
                                        </a>
                                    </span>
                                </div>

                            </td>

                            <td data-title="Total No. of Inspection" class="text-center">
                                <b><?= $list->inspectionCount ?></b>
                            </td>

                            <?php
                            if (!empty($dateList)):
                                foreach ($dateList as $dataVal):

                                    $heading = $dataVal->day . '-' . $dataVal->month . '-' . $dataVal->year;

                                    if (in_array($dataVal->start_date, $projectDates)): ?>
                                        <td data-title="<?= $heading ?>"
                                            class="text-center bg-green-desktp">
                                            <b>1</b>
                                        </td>
                                    <?php else: ?>
                                        <td data-title="<?= $heading ?>" class="text-center"></td>
                            <?php endif;

                                endforeach;
                            endif;
                            ?>
                        </tr>
                <?php endforeach;
                endif; ?>



            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="alert alert-danger p-2 text-center">
        <span>No data found in the system </span>
    </div>
<?php endif; ?>