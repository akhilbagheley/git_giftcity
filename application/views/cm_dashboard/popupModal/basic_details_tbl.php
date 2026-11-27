<div class="grid-view-tbl table-responsive mobile-table-view">
    <table class="table table-hover table-bordered PopupTableBasicDetails" id="PopupTableBasicDetailsTbl">
        
        <?php $i = 1; ?>

        <?php if ($whichpopup == 'total_departments') { ?>
            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Department Name</th>
                    <th>Project</th>
                    <th>Amount (in Cr.)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($deptProArr as $deptData) { //print_r($deptData); ?>
                    <tr>
                        <td data-title="S.No."><?= $i++; ?></td>
                        <td data-title="Department Name"><?= $deptData->agency_name; ?></td>
                        <td data-title="Project" data-toggle="collapse" 
                            data-target="#table_container_7" 
                            role="button" 
                            aria-expanded="false" 
                            data-department-id="<?= $deptData->project_department_id; ?>" 
                            onclick="ajaxDeptClick(this);">
                            
                            <a href="javascript:void(0);" style="cursor: pointer;">
                                <?= $deptData->totalProjectCnt ?: '-'; ?>
                            </a>
                        </td>
                        <td data-title="Amount (in Cr.)"><?= ($deptData->totalAmt > 0) ? number_format($deptData->totalAmt / 10000000, 2) . " Cr." : "-"; ?></td>
                    </tr>
                <?php } ?>
            </tbody>

        <?php } elseif ($whichpopup == 'total_agencies') { ?>
            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Department Name</th>
                    <th>Agency Name</th>
                    <th>Project</th>
                    <th>Amount (in Cr.)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($deptProArr as $deptData) { ?>
                    <tr>
                        <td data-title="S.No."><?= $i++; ?></td>
                        <td data-title="Department Name"><?= $deptData->department_name; ?></td>
                        <td data-title="Agency Name"><?= $deptData->agency_name; ?></td>
                        <td data-title="Project"
                            data-toggle="collapse" 
                            data-target="#table_container_7" 
                            role="button" 
                            aria-expanded="false" 
                            data-department-id="<?= $deptData->project_department_id; ?>"
                            data-agency-id="<?= $deptData->executing_agency_id; ?>"
                            onclick="ajaxDeptClick(this);">
                            
                            <a href="javascript:void(0);" style="cursor: pointer;">
                                <?= $deptData->totalProjectCnt ?: '-'; ?>
                            </a>
                        </td>
                        <td data-title="Amount (in Cr.)"><?= ($deptData->totalAmt > 0) ? number_format($deptData->totalAmt / 10000000, 2) . " Cr." : "-"; ?></td>
                    </tr>
                <?php } ?>
            </tbody>

        <?php } elseif ($whichpopup == 'total_executing_departments') { ?>
            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Lead Department</th>
                    <th>Project</th>
                    <th>Amount (in Cr.)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($deptProArr as $deptData) { ?>
                    <tr>
                        <td data-title="S.No."><?= $i++; ?></td>
                        <td data-title="Lead Department"><?= $deptData->agency_name; ?></td>
                        <td data-title="Project"><?= $deptData->totalProjectCnt ?: '-'; ?></td>
                        <td data-title="Amount (in Cr.)"><?= ($deptData->totalAmt > 0) ? number_format($deptData->totalAmt / 10000000, 2) . " Cr." : "-"; ?></td>
                    </tr>
                <?php } ?>
            </tbody>

        <?php } elseif ($whichpopup == 'total_executing_departments') { ?>
            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Lead Department</th>
                    <th>Project</th>
                    <th>Amount (in Cr.)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($deptProArr as $deptData) { ?>
                    <tr>
                        <td data-title="S.No."><?= $i++; ?></td>
                        <td data-title="Lead Department"><?= $deptData->agency_name; ?></td>
                        <td data-title="Project"><?= $deptData->totalProjectCnt ?: '-'; ?></td>
                        <td data-title="Amount (in Cr.)"><?= ($deptData->totalAmt > 0) ? number_format($deptData->totalAmt / 10000000, 2) . " Cr." : "-"; ?></td>
                    </tr>
                <?php } ?>
            </tbody>

        <?php } elseif (in_array($whichpopup, ['total_sanctioned_project', 'Total_Project_Proposed', 'Technical_Sanction_Pending', 'Administrative_Sanction_Pending'])) { ?>
            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Project Name</th>
                    <th>Category</th>
                    <th>Agency</th>
                    <th>CS Amount (Cr.)</th>
                    <th>Mantri Parishad (Cr.)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($deptProArr as $deptData) { ?>
                    <tr>
                        <td data-title="S.No."><?= $i++; ?></td>
                        <td data-title="Project Name"><a href="<?=base_url('dashboard/project_details/'.base64_encode($deptData->project_id))?>"><?= $deptData->project_title; ?></a></td>
                        <td data-title="Category"><?= $deptData->category_name; ?></td>
                        <td data-title="Agency"><?= $deptData->agency_name; ?></td>
                        <td data-title="CS Amount (Cr.)"><?= ($deptData->cs_sanctioned_amount > 0) ? number_format($deptData->cs_sanctioned_amount / 10000000, 2) : '-'; ?></td>
                        <td data-title="Mantri Parishad (Cr.)"><?= ($deptData->mantri_sanctioned_amount > 0) ? number_format($deptData->mantri_sanctioned_amount / 10000000, 2) : '-'; ?></td>
                    </tr>
                <?php } ?>
            </tbody>

        <?php } elseif ($whichpopup == 'DPR_Pending' || $whichpopup == 'DPR_Completed') { ?>
            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Project Name</th>
                    <th>DPR Status</th>
                    <th>Agency</th>
                    <th>Progress %</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($deptProArr as $deptData) { ?>
                    <tr>
                        <td data-title="S.No."><?= $i++; ?></td>
                        <td data-title="Project Name"><?= $deptData->project_title; ?></td>
                        <td data-title="DPR Status"><?= ($deptData->dpr_status == 1) ? 'Pending' : 'Completed'; ?></td>
                        <td data-title="Agency"><?= $deptData->agency_name; ?></td>
                        <td data-title="Progress %"><?= $deptData->physical_progress ?: 0; ?>%</td>
                    </tr>
                <?php } ?>
            </tbody>

        <?php } else if ($whichpopup == 'implementation_started') { ?>
            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Department Name</th>
                    <th>Project</th>
                    <th>Amount (in Cr.)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($deptProArr as $deptData) { //print_r($deptData); ?>
                    <tr>
                        <td data-title="S.No."><?= $i++; ?></td>
                        <td data-title="Department Name"><?= $deptData->agency_name; ?></td>
                        <td data-title="Project" 
                            data-toggle="collapse" 
                            data-target="#table_container_7" 
                            role="button" 
                            aria-expanded="false" 
                            data-department-id="<?= $deptData->project_department_id; ?>" 
                            data-whichpopup="<?= $whichpopup ?>" 
                            onclick="ajaxDeptClick(this);">
                            
                            <a href="javascript:void(0);" style="cursor: pointer;">
                                <?= $deptData->totalProjectCnt ?: '-'; ?>
                            </a>
                        </td>
                        <td data-title="Amount (in Cr.)"><?= ($deptData->totalAmt > 0) ? number_format($deptData->totalAmt / 10000000, 2) . " Cr." : "-"; ?></td>
                    </tr>
                <?php } ?>
            </tbody>

        <?php  } else if ($whichpopup == 'implementation_not_started') { ?>
            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Department Name</th>
                    <th>Project</th>
                    <th>Amount (in Cr.)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($deptProArr as $deptData) { //print_r($deptData); ?>
                    <tr>
                        <td data-title="S.No."><?= $i++; ?></td>
                        <td data-title="Department Name"><?= $deptData->agency_name; ?></td>
                        <td data-title="Project"
                            data-toggle="collapse" 
                            data-target="#table_container_7" 
                            role="button" 
                            aria-expanded="false" 
                            data-department-id="<?= $deptData->project_department_id; ?>" 
                            data-whichpopup="<?= $whichpopup ?>" 
                            onclick="ajaxDeptClick(this);">
                            
                            <a href="javascript:void(0);" style="cursor: pointer;">
                                <?= $deptData->totalProjectCnt ?: '-'; ?>
                            </a>
                        </td>
                        <td data-title="Amount (in Cr.)"><?= ($deptData->totalAmt > 0) ? number_format($deptData->totalAmt / 10000000, 2) . " Cr." : "-"; ?></td>
                    </tr>
                <?php } ?>
            </tbody>

        <?php }  ?>


        <?php if ($whichpopup == 'dpr_completed') { ?>
            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Department Name</th>
                    <th>Project</th>
                    <th>Amount (in Cr.)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($deptProArr as $deptData) { //print_r($deptData); ?>
                    <tr>
                        <td data-title="S.No."><?= $i++; ?></td>
                        <td data-title="Department Name"><?= $deptData->agency_name; ?></td>
                        <td data-title="Project"
                            data-toggle="collapse" 
                            data-target="#table_container_7" 
                            role="button" 
                            aria-expanded="false" 
                            data-department-id="<?= $deptData->project_department_id; ?>" 
                            data-whichpopup="<?= $whichpopup ?>" 
                            onclick="ajaxDeptClick(this);">
                            
                            <a href="javascript:void(0);" style="cursor: pointer;">
                                <?= $deptData->totalProjectCnt ?: '-'; ?>
                            </a>
                        </td>
                        <td data-title="Amount (in Cr.)"><?= ($deptData->totalAmt > 0) ? number_format($deptData->totalAmt / 10000000, 2) . " Cr." : "-"; ?></td>
                    </tr>
                <?php } ?>
            </tbody>

        <?php }  ?>

        <?php if ($whichpopup == 'technical_sanction_completed') { ?>
            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Department Name</th>
                    <th>Project</th>
                    <th>Amount (in Cr.)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($deptProArr as $deptData) { //print_r($deptData); ?>
                    <tr>
                        <td data-title="S.No."><?= $i++; ?></td>
                        <td data-title="Department Name"><?= $deptData->agency_name; ?></td>
                        <td data-title="Project"
                            data-toggle="collapse" 
                            data-target="#table_container_7" 
                            role="button" 
                            aria-expanded="false" 
                            data-department-id="<?= $deptData->project_department_id; ?>" 
                            data-whichpopup="<?= $whichpopup ?>" 
                            onclick="ajaxDeptClick(this);">
                            
                            <a href="javascript:void(0);" style="cursor: pointer;">
                                <?= $deptData->totalProjectCnt ?: '-'; ?>
                            </a>
                        </td>
                        <td data-title="Amount (in Cr.)"><?= ($deptData->totalAmt > 0) ? number_format($deptData->totalAmt / 10000000, 2) . " Cr." : "-"; ?></td>
                    </tr>
                <?php } ?>
            </tbody>

        <?php }  ?>
        <?php if ($whichpopup == 'administrative_sanction_completed') { ?>
            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Department Name</th>
                    <th>Project</th>
                    <th>Amount (in Cr.)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($deptProArr as $deptData) { //print_r($deptData); ?>
                    <tr>
                        <td data-title="S.No."><?= $i++; ?></td>
                        <td data-title="Department Name"><?= $deptData->agency_name; ?></td>
                        <td data-title="Project"
                            data-toggle="collapse" 
                            data-target="#table_container_7" 
                            role="button" 
                            aria-expanded="false" 
                            data-department-id="<?= $deptData->project_department_id; ?>" 
                            data-whichpopup="<?= $whichpopup ?>" 
                            onclick="ajaxDeptClick(this);">
                            
                            <a href="javascript:void(0);" style="cursor: pointer;">
                                <?= $deptData->totalProjectCnt ?: '-'; ?>
                            </a>
                        </td>
                        <td data-title="Amount (in Cr.)"><?= ($deptData->totalAmt > 0) ? number_format($deptData->totalAmt / 10000000, 2) . " Cr." : "-"; ?></td>
                    </tr>
                <?php } ?>
            </tbody>

        <?php }  ?>
        <?php if ($whichpopup == 'total_tender_successful_in_progress') { ?>
            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Department Name</th>
                    <th>Project</th>
                    <th>Amount (in Cr.)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($deptProArr as $deptData) { //print_r($deptData); ?>
                    <tr>
                        <td data-title="S.No."><?= $i++; ?></td>
                        <td data-title="Department Name"><?= $deptData->agency_name; ?></td>
                        <td data-title="Project" data-toggle="collapse" 
                            data-target="#table_container_7" 
                            role="button" 
                            aria-expanded="false" 
                            data-department-id="<?= $deptData->project_department_id; ?>" 
                            data-whichpopup="<?= $whichpopup ?>" 
                            onclick="ajaxDeptClick(this);">
                            
                            <a href="javascript:void(0);" style="cursor: pointer;">
                                <?= $deptData->totalProjectCnt ?: '-'; ?>
                            </a>
                        </td>
                        <td data-title="Amount (in Cr.)"><?= ($deptData->totalAmt > 0) ? number_format($deptData->totalAmt / 10000000, 2) . " Cr." : "-"; ?></td>
                    </tr>
                <?php } ?>
            </tbody>

        <?php }  ?>

         

         <?php if ($whichpopup == 'total_tender_successful_yes') { ?>
            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Department Name</th>
                    <th>Project</th>
                    <th>Amount (in Cr.)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($deptProArr as $deptData) { //print_r($deptData); ?>
                    <tr>
                        <td data-title="S.No."><?= $i++; ?></td>
                        <td data-title="Department Name"><?= $deptData->agency_name; ?></td>
                        <td data-title="Project"
                            data-toggle="collapse" 
                            data-target="#table_container_7" 
                            role="button" 
                            aria-expanded="false" 
                            data-department-id="<?= $deptData->project_department_id; ?>" 
                            data-whichpopup="<?= $whichpopup ?>" 
                            onclick="ajaxDeptClick(this);">
                            
                            <a href="javascript:void(0);" style="cursor: pointer;">
                                <?= $deptData->totalProjectCnt ?: '-'; ?>
                            </a>
                        </td>
                        <td data-title="Amount (in Cr.)"><?= ($deptData->totalAmt > 0) ? number_format($deptData->totalAmt / 10000000, 2) . " Cr." : "-"; ?></td>
                    </tr>
                <?php } ?>
            </tbody>

        <?php }  ?>

         <?php if ($whichpopup == 'work_order_issued_yes') { ?>
            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Department Name</th>
                    <th>Project</th>
                    <th>Amount (in Cr.)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($deptProArr as $deptData) { //print_r($deptData); ?>
                    <tr>
                        <td data-title="S.No."><?= $i++; ?></td>
                        <td data-title="Department Name"><?= $deptData->agency_name; ?></td>
                        <td data-title="Project"
                            data-toggle="collapse" 
                            data-target="#table_container_7" 
                            role="button" 
                            aria-expanded="false" 
                            data-department-id="<?= $deptData->project_department_id; ?>" 
                            data-whichpopup="<?= $whichpopup ?>" 
                            onclick="ajaxDeptClick(this);">
                            
                            <a href="javascript:void(0);" style="cursor: pointer;">
                                <?= $deptData->totalProjectCnt ?: '-'; ?>
                            </a>
                        </td>
                        <td data-title="Amount (in Cr.)"><?= ($deptData->totalAmt > 0) ? number_format($deptData->totalAmt / 10000000, 2) . " Cr." : "-"; ?></td>
                    </tr>
                <?php } ?>
            </tbody>

        <?php }  ?>
         <?php if ($whichpopup == 'fundingAgencyAmount') { 
          // print_r($allFundAmount);die;
            ?>
            <thead>
                <tr>
                    <th>S.No. </th>
                    <th>Department Name</th>
                    <th>Project</th>
                    <th>Sanction Amount (in Cr.)</th>
                    <th>Processed Amount (in Cr.)</th>
                    <th>Financial Amount (in Cr.)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($allFundAmount as $deptData) { //print_r($deptData);
                if(!empty( $deptData->department_name)){ 
                 ?>
                    <tr>
                        <td data-title="S.No."><?= $i++; ?></td>
                        <td data-title="Department Name"><?= $deptData->department_name; ?></td>
                        <td data-title="Project"
                            data-toggle="collapse" 
                            data-target="#table_container_7" 
                            role="button" 
                            aria-expanded="false" 
                            data-department-id="<?= $deptData->project_department_id; ?>" 
                            data-whichpopup="<?= $whichpopup ?>" 
                            onclick="ajaxDeptClick(this);">
                            
                            <a href="javascript:void(0);" style="cursor: pointer;">
                                <?= $deptData->project_count ?: '-'; ?>
                            </a>
                        </td>
                        <td data-title="Sanction Amount (in Cr.)"><?= ($deptData->total_sanctioned_amount > 0) ? number_format($deptData->total_sanctioned_amount / 10000000, 2) . " Cr." : "-"; ?></td>
                        <td data-title="Processed Amount (in Cr.)"><?= ($deptData->total_process_amount > 0) ? number_format($deptData->total_process_amount / 10000000, 2) . " Cr." : "-"; ?></td>
                        <td data-title="Financial Amount (in Cr.)"><?= ($deptData->total_financial_amount > 0) ? number_format($deptData->total_financial_amount / 10000000, 2) . " Cr." : "-"; ?></td>
                    </tr>
                <?php } } ?>
            </tbody>

        <?php }  ?>

    </table>
</div>

<script>
// $(document).ready(function() {
//     if ( ! $.fn.DataTable.isDataTable( '#PopupTableBasicDetailsTbl' ) ) {
//         $('#PopupTableBasicDetailsTbl').DataTable({
//             dom: 'lBfrtip', 
//             searching: false, 
//             buttons: [
//                 'csv', 'excel', 'pdf', 'print'
//             ],
//             lengthMenu: [
//                 [10, 20, 50, -1], 
//                 [10, 20, 50, "All"]
//             ],
//             pageLength: 10 // Default kitne records dikhane hain
//         });
//     }
// });
</script>