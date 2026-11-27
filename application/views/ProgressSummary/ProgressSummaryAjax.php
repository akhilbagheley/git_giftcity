
<div class="table-responsive  table-grid-view table-responsive custom_scrollbar mobile-table-view">
    <table class="table table-bordered table-striped report-table departmentSectionTable" id="departmentSummaryTable">
        <thead>
            <tr>
                <th>Sr. No.</th>

                <!-- <th >District </th> -->
                <th>Department </th>
                <th>Agency </th>
                <th>Project Name</th>
                <th class="d-none">Project Name Hindi</th>
                <th class="d-none">Budget Type</th>
                <th class="d-none">Mantri Parishad </th>
                <th class="d-none">Mantri Parishad Date</th>
                <th class="d-none">Mandtri Parishad Cost (Cr.)</th>
                <th>Tender</th>
                <th>Tender Date</th>
                <th>Work Order </th>
                <th>Work Order Date </th>
                <th>Work Order Amount (Cr.) </th>
                <th>Duration <br> since Work Order Issued</th>
                <th>Expected Physical Progress (%) </th>
                <th>Actual Physical Progress (%) </th>
                <th>Expected Completion Date </th>
                <th>Expected Completion Date As per physical progress</th>
                <th>Financial Progress (%)</th>
                <th>Financial Progress Amount (Cr.)</th>
                <th>LA Status</th>
                <th>LA Amount (Cr.)</th>
                <th>Notice to Commencement / Notice to proceed</th>
                <th>Notice  of Start Date</th>
                <th>Notice of Completion Date</th>
                <th>Last Remark</th>
                <th>Last Remark By</th>
                <th>Last Remark Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // print_data($projectsData);
            if (!empty($projectsData)): ?>
                <?php $i = 0;
                foreach ($projectsData as $data): $i++; ?>
                <?php
                 $conArray = array('department_id' => array($data->project_department_id));
                                        ob_start();
                                        $getProgressDetails = projectPhysicalProgressNew($data->project_id, $conArray);
                                        ob_end_clean();
                    $actualProgress = isset($getProgressDetails[0]['actualProgress']) ? $getProgressDetails[0]['actualProgress'] : 0.00;
                    $expectedProgress = isset($getProgressDetails[0]['requiredPercentage']) ? $getProgressDetails[0]['requiredPercentage'] : 0.00;
                    $expectedEndDateValue = isset($getProgressDetails[0]['expectedEndDateValue']) ? $getProgressDetails[0]['expectedEndDateValue'] : 0.00;
                    $project_completion_date = isset($getProgressDetails[0]['project_completion_date']) ? $getProgressDetails[0]['project_completion_date'] : 0.00;

                    ?>

                    <tr>
                        <td><?= $i ?></td>

                        <!-- <td ><?= htmlspecialchars($data->district_name) ?></td> -->
                        <td><?= htmlspecialchars($data->department_name) ?></td>
                        <td><?= htmlspecialchars($data->agency_name) ?></td>
                        <td><?= htmlspecialchars($data->title) ?></td>
                        <td class="d-none"><?= htmlspecialchars($data->title_hi) ?></td>
                        <td class="d-none"><?= !empty($data->agency_category) ? htmlspecialchars($data->agency_category) : '' ?></td>
                        <td class="d-none"><?= !empty($data->mantri_approval_status) ? htmlspecialchars($data->mantri_approval_status) : '' ?></td>
                        <td class="d-none">
                            <?= ($data->mantri_approval == 1 && !empty($data->mantri_approval_date))
                                ? htmlspecialchars($data->mantri_approval_date)
                                : '' ?>
                        </td>
                        <td class="d-none"><?= !empty($data->mantri_total_cost) ? htmlspecialchars($data->mantri_total_cost) : '' ?></td>
                        <td><?= !empty($data->tender_published_status) ? htmlspecialchars($data->tender_published_status) : '' ?></td>
                        <td>
                            <?= ($data->tender_published == 1 && !empty($data->mantri_approval_date))
                                ? htmlspecialchars($data->mantri_approval_date)
                                : '' ?>
                        </td>
                        <td><?= !empty($data->work_order_issued_status) ? htmlspecialchars($data->work_order_issued_status) : '' ?></td>
                        <td><?= !empty($data->work_order_issued_date) ? htmlspecialchars($data->work_order_issued_date) : '' ?></td>
                        <td><?= !empty($data->agreement_amounts) ? htmlspecialchars($data->agreement_amounts) : '' ?></td>
                        <td><?= !empty($data->work_order_issued_days) ? htmlspecialchars($data->work_order_issued_days) : '' ?></td>
                        <td><?= !empty($expectedProgress) ? number_format((float)$expectedProgress, 2) . " %" : '0 %' ?></td>
                        <td><?= !empty($actualProgress) ? number_format((float)$actualProgress, 2) . " %" : '0 %' ?></td>
                        <td><?= date('d-m-Y', strtotime($project_completion_date)) ?></td>
                        <td><?= date('d-m-Y', strtotime($expectedEndDateValue)) ?></td>
                        <td><?= !empty($data->financial_progress) ? htmlspecialchars($data->financial_progress) : '' ?></td>
                        <td><?= !empty($data->fund_disbursed_amount) ? htmlspecialchars($data->fund_disbursed_amount) : '' ?></td>
                        <td><?= !empty($data->land_acquisition_status_text) ? htmlspecialchars($data->land_acquisition_status_text) : '' ?></td>
                        <td>
                            <?= ($data->land_acquisition_status == 1)
                                ? htmlspecialchars($data->land_acquisition_amounts ?? '')

                                : '' ?>
                        </td>
                       <td>
                            <?php
                                $implementation = [
                                    1 => 'Yes',
                                    2 => 'No',
                                    3 => 'Not Required'
                                ];

                                echo isset($implementation[$data->implementation_start])
                                    ? $implementation[$data->implementation_start]
                                    : '';
                            ?>
                        </td>

                        <td>
                            <?= !empty($data->project_start_date) && strtotime($data->project_start_date)
                                ? date('d-m-Y', strtotime($data->project_start_date))
                                : '' ?>
                        </td>

                        <td>
                            <?= !empty($data->project_completion_date) && strtotime($data->project_completion_date)
                                ? date('d-m-Y', strtotime($data->project_completion_date))
                                : '' ?>
                        </td>
                        <td><?= !empty($data->latest_remark) ? htmlspecialchars($data->latest_remark) : '' ?></td>
                        <td><?= !empty($data->remark_by) ? htmlspecialchars($data->remark_by) : '' ?></td>
                        <td><?= !empty($data->remark_date) ? htmlspecialchars($data->remark_date) : '' ?></td>


                    </tr>
            <?php endforeach;
            endif; ?>
        </tbody>
        <!-- <tfoot>
                                <tr class="table-warning" id="totalRow" style="font-weight:bold;">
                                    <th id="totalLabel">Total:</th>
                                    <th>0</th>
                                    <th>0</th>
                                    <th>0</th>
                                    <th>0</th>
                                    <th>0</th>
                                    <th>0</th>
                                    <th>0</th>
                                    <th>0</th>
                                    <th>0</th>
                                    <th>0</th>
                                    <th>0</th>
                                    <th>0</th>
                                    <th>0</th>
                                    <th>0</th>
                                </tr>
                            </tfoot> -->
    </table>
</div>