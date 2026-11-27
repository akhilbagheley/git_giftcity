<div id="departmentWiseTable" class="zoom-section report-fullscreen-view custom_scrollbar">
    <div class="card-header card-toolbar p-2">
        <h4 class="card-title">Project Finance Report</h4>
        <div class="btn-toolbar">
            <button class="btn btn-info btn-sm " id="projectMonitoringListZoomBtn">
                <i class="fa fa-expand" id="projectMonitoringListZoomIcon"></i><span class="btn-text">Full Screen</span>
            </button>

        </div>
    </div>

    <div class="table-responsive table-grid-view table-responsive custom_scrollbar mobile-table-view">
        <table class="table table-bordered table-striped report-table departmentSectionTable">
            <thead>
                <tr>
                    <th>S.No</th>
                    <!-- <th>District</th> -->
                    <th>Department</th>
                    <th>Agency</th>
                    <th>Project Name</th>
                    <th><?= $this->lang->line('mantri_parishad_approval'); ?></th>
                    <th>Tentative Cost (Cr.)</th>
                    <th><?= $this->lang->line('simhasth_committee_approval'); ?> Cost (Cr.)</th>
                    <th><?= $this->lang->line('cs_committee_approval'); ?> Cost (Cr.)</th>
                    <th><?= $this->lang->line('mantri_parishad_approval'); ?> (Cr.)</th>
                    <th><?= $this->lang->line('sfc_efc_psc_approvals'); ?> Cost (Cr.) </th>
                    <th>DPR Cost (Cr.)</th>
                    <th>Tender Cost (Cr.)</th>
                    <th>Agreement Cost (Cr.)</th>
                    <th>Financial Progress (%)</th>
                    <th>Financial Progress Cost (Cr.)</th>
                    <th>Physical Progress (%)</th>
                    <th>Fund Received (Cr.)</th>

                </tr>
            </thead>

            <tbody>
                <?php $sno = 1;
                foreach ($projectProgress as $data): ?>
                    <tr>
                        <td><?php echo $sno++; ?></td>
                        <!-- <td><?php echo $data->district ?? ''; ?></td> -->
                        <td><?php echo $data->department ?? ''; ?></td>
                        <td><?php echo $data->agency ?? ''; ?></td>
                        <td><a href="<?= base_url('master/insertAndUpdateProjectData/' . encrypt($data->project_id)); ?>" target="_blank"><?= htmlspecialchars($data->project_title ?? '') ?></a></td>
                        <td><?php echo isset($data->mantri_approval) ? ($data->mantri_approval == 1 ? 'Yes' : ($data->mantri_approval == 2 ? 'No' : ($data->mantri_approval == 3 ? 'Not Required' : ''))) : ''; ?></td>

                        <td><?php echo (!empty($data->tentative_cost) && $data->tentative_cost > 0) ? number_format($data->tentative_cost, 2) : ''; ?></td>
                        <td><?php echo (!empty($data->div_comm_cost) && $data->div_comm_cost > 0) ? number_format($data->div_comm_cost, 2) : ''; ?></td>
                        <td><?php echo (!empty($data->cs_comm_cost) && $data->cs_comm_cost > 0) ? number_format($data->cs_comm_cost, 2) : ''; ?></td>
                        <td><?php echo (!empty($data->mantri_parishad_cost) && $data->mantri_parishad_cost > 0) ? number_format($data->mantri_parishad_cost, 2) : ''; ?></td>
                        <td><?php echo (!empty($data->sfc_efc_psc_cost) && $data->sfc_efc_psc_cost > 0) ? number_format($data->sfc_efc_psc_cost, 2) : ''; ?></td>
                        <td><?php echo (!empty($data->dpr_cost) && $data->dpr_cost > 0) ? number_format($data->dpr_cost, 2) : ''; ?></td>
                        <td><?php echo (!empty($data->tender_cost) && $data->tender_cost > 0) ? number_format($data->tender_cost, 2) : ''; ?></td>
                        <td><?php echo (!empty($data->agreement_cost) && $data->agreement_cost > 0) ? number_format($data->agreement_cost, 2) : ''; ?></td>
                        <td><?php echo (!empty($data->financial_progress_percentage) && $data->financial_progress_percentage > 0) ? number_format($data->financial_progress_percentage, 2) : ''; ?></td>
                        <td><?php echo (!empty($data->financial_progress_cost) && $data->financial_progress_cost > 0) ? number_format($data->financial_progress_cost, 2) : ''; ?></td>
                        <td><?php echo (!empty($data->actual_physical_progress) && $data->actual_physical_progress > 0) ? number_format($data->actual_physical_progress, 2) : ''; ?></td>
                        <td><?php echo (!empty($data->total_process_amount) && $data->total_process_amount > 0) ? number_format($data->total_process_amount, 2) : ''; ?></td>

                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>