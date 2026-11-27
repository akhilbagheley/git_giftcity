<div class="table-responsive  table-grid-view table-responsive custom_scrollbar mobile-table-view">
    <table class="table table-bordered table-striped report-table departmentSectionTable" id="departmentSummaryTable">
        <thead>
            <tr>
                <th>Sr. No.</th>
                <th>Department </th>
                <th>Agency </th>
                <th>Project Name</th>
                <th>Project Name Hindi</th>
                <th>Budget Type</th>
                <th>Mantri Parishad </th>
                <th>Mandtri Parishad Cost</th>
                <th>Tender</th>
                <th>Work Order </th>
                <th>Work Order Date </th>
                <th>Work Order Amount </th>
                <th>Duration <br> since Work Order Issued</th>
                <th>Expected Physical Progress (%) </th>
                <th>Actual Physical Progress (%) </th>
                <th>Expected Completion Date </th>
                <th>Expected Completion Date As per physical progress</th>
                <th>Financial Progress (%)</th>
                <th>Financial Progress Amount</th>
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
                    <tr>
                        <td><?= $i ?></td>

                        <td><?= htmlspecialchars($data->department_name) ?></td>
                        <td><?= htmlspecialchars($data->agency_name) ?></td>
                        <td><?= htmlspecialchars($data->title) ?></td>
                        <td><?= htmlspecialchars($data->title_hi) ?></td>
                        <td><?=!empty($data->agency_category) ? htmlspecialchars($data->agency_category) : '' ?></td>
                        <td><?=!empty($data->mantri_approval_status) ? htmlspecialchars($data->mantri_approval_status) : '' ?></td>
                        <td><?= !empty($data->mantri_total_cost) ? htmlspecialchars($data->mantri_total_cost) : '' ?></td>
                        <td><?= !empty($data->tender_published_status) ? htmlspecialchars($data->tender_published_status) : '' ?></td>
                        <td><?= !empty($data->work_order_issued_status) ? htmlspecialchars($data->work_order_issued_status) : '' ?></td>
                        <td><?= !empty($data->work_order_issued_date) ? htmlspecialchars($data->work_order_issued_date) : '' ?></td>
                        <td><?= !empty($data->agreement_amounts) ? htmlspecialchars($data->agreement_amounts) : '' ?></td>
                        <td><?= !empty($data->work_order_issued_days) ? htmlspecialchars($data->work_order_issued_days) : '' ?></td>
                        <td><?= !empty($data->actual_physical_progress) ? htmlspecialchars($data->actual_physical_progress) : '' ?></td>
                        <td><?= !empty($data->expected_physical_progress) ? htmlspecialchars($data->expected_physical_progress) : '' ?></td>
                        <td><?= !empty($data->expected_completion_date) ? htmlspecialchars($data->expected_completion_date) : '' ?></td>
                        <td><?= !empty($data->calculated_actual_end_date) ? htmlspecialchars($data->calculated_actual_end_date) : '' ?></td>
                        <td><?= !empty($data->financial_progress) ? htmlspecialchars($data->financial_progress) : '' ?></td>
                        <td><?= !empty($data->fund_disbursed_amount) ? htmlspecialchars($data->fund_disbursed_amount) : '' ?></td>
                        <td><?= !empty($data->latest_remark) ? htmlspecialchars($data->latest_remark): '' ?></td>
                        <td><?= !empty($data->remark_by) ? htmlspecialchars($data->remark_by): '' ?></td>
                        <td><?= !empty($data->remark_date) ? htmlspecialchars($data->remark_date): '' ?></td>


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