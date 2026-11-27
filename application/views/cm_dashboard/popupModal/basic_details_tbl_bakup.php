

<div class="grid-view-tbl table-responsive mobile-table-view">
    <table class="table table-hover table-bordered PopupTableBasicDetails" id="PopupTableBasicDetailsTbl">
    <thead>
        <?php if ($whichpopup == 'total_departments' || $whichpopup == 'total_agencies') { ?>
            <tr>
                <th>S.No.</th>
                <th><?=($whichpopup == 'total_departments')?'Department':'Agency'?> Name</th>
                <th>Project Count</th>
                <th class="d-none">Critical Project Count </th>
                <th>Amount (in Cr.)</th>
                <?php if($whichpopup == 'total_agencies'){?>
                    <!-- <th>Simhasth Funded</th>
                    <th>Department Funded</th>
                    <th>To be Tendered</th>
                    <th>Under Implementation</th>                -->
                <?php } ?>
            </tr>
        <?php } elseif ($whichpopup == 'total_executing_departments') { ?>
            <tr>
                <th>S.No.</th>
                <th>Lead Department</th>
                <th>Project Count</th>
                <th class="d-none">Critical Project Count </th>
                <th>Amount (in Cr.)</th>
                
            </tr>
        <?php } elseif ($whichpopup == 'total_departments_fund') { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>Agency Name</th>
                <th>Amount (in Cr.)</th>
            </tr>
        <?php } elseif ($whichpopup == 'funcdingAgency') { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>Agency Name</th>
                <th>Amount (in Cr.)</th>
            </tr>
        <?php } elseif (($whichpopup == 'total_sanctioned_project' || $whichpopup == 'Total_Project_Proposed' ) ) { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>Category</th>
                <th>Department Name</th>

                <th>Technical Sanction</th>
                <th>Administrative Approval</th>
                <th>Tender Status</th>
                <th>Work Order Status</th>

                <?php if ($whichpopup == 'Total_Project_Proposed' ) { ?>
                    <th>CS Committee Approval Date</th>
                    <th>Mantri Parishad Approval Date</th>
                <?php } else { ?>
                    <th>CS Committee Approval Amount</th>
                    <th>Mantri Parishad Amount (in Cr.)</th>
                <?php } ?>
            </tr>
        <?php } elseif ($whichpopup == 'Total_Project_Sanctioned' || $whichpopup == 'Technical_Sanction_Pending' || $whichpopup == 'Administrative_Approval_Pending' || $whichpopup == 'Tender_Pending' || $whichpopup == 'Work_Order_Pending') { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>Category</th>
                <th>Department Name</th>
                
                <th>Technical Sanction</th>
                <th>Administrative Approval</th>
                <th>Tender Issued</th>
                <th>Work Order Issued</th>
                
                <?php if ($whichpopup == 'Total_Project_Proposed' ) { ?>
                    <th>CS Committee Approval Date</th>
                    <th>Mantri Parishad Approval Date</th>
                <?php } else { ?>
                    <th>CS Committee Approval Amount</th>
                    <th>Mantri Parishad Amount (in Cr.)</th>
                <?php } ?>
            </tr>
        <?php } elseif ($whichpopup == 'total_projects' || $whichpopup == 'total_projects_amout' ||$whichpopup == 'simhasth_fund_project' || $whichpopup == 'departments_fund_project'|| $whichpopup == 'fund_agency_not_updated_project' || $whichpopup == 'cm__announcement_projects' || $whichpopup == 'national_priority_projects' ) { ?>
            <tr>

                <th>S.No.</th>
                <th>Project Name</th>
                <th>Department Name</th>
                <th>Executing Agency Name</th>
                <th>Budget Head</th>
                <th>Sanctioned Cost</th>
                <th>Is Critical</th>
                <th>Project Priority</th>

                <th>CS Committee Approval</th>
                <th>CS Committee Sanctioned Amount</th>
                <th>CS Committee Approval Date</th>
                <th>Days Since CS Committee Approval</th>

                <th>Mantri Parishad Approval  </th>
                <th>Mantri Parishad Sanctioned Amount</th>
                <th>Mantri Parishad Approval Date</th>
                <th>Days Since Mantri Parishad Approval</th>



                <th>SFC/EFC/PSC</th>
                <th>DPR Status</th>
                <th>Tender Issued</th>
                <th>Physical Progress</th>
                <th>Expected Completion Date</th>
               
            </tr>
        <?php } elseif ($whichpopup == 'total_critical_projects') { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>Department Name</th>
                <th>Mantri Parishad Amount (in Cr.)</th>
            </tr>
        <?php } elseif ($whichpopup == 'tender_status_total_tenders' || $whichpopup == 'tender_status_tender_pending'|| $whichpopup == 'total_tender_successful_yes'|| $whichpopup == 'total_tender_successful_no'|| $whichpopup == 'total_tender_successful_in_progress' || $whichpopup == 'tender_status_tender_firstCall' || $whichpopup == 'tender_status_tender_secondCall' || $whichpopup == 'tender_status_tender_ThirdCall' ||   $whichpopup == 'tender_status_tender_failed' ||$whichpopup == 'technical_evaluation_completed' || $whichpopup == 'technical_evaluation_pending' || $whichpopup == 'technical_evaluation_not_updated' || $whichpopup ==  'financial_evaluation_completed' || $whichpopup ==  'financial_evaluation_pending' || $whichpopup ==  'financial_evaluation_pending_te_pendnig' || $whichpopup ==  'financial_evaluation_not_updated' || $whichpopup ==  'financial_sanction_completed' || $whichpopup ==  'financial_sanction_pending' || $whichpopup ==  'financial_sanction_pending_fe_pending' || $whichpopup ==  'financial_sanction_pending_Te_pending' || $whichpopup ==  'financial_sanction_not_updated' || $whichpopup == 'critical_projects') { ?>

            
                <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>District </th>
                <th>Category </th>
                <th>Department</th>
                <th>Executing Agency</th>
                <th>Budget Head</th>
                <th>Sanctioned Cost</th>
                <?php if($whichpopup == 'tender_status_total_tenders'){?>
                    <th>CS Committee Approval  </th>
                    <th>CS Committee Approval Date</th>
                    <th>Days Since CS Committee Approval</th>
                    <th>CS Committee Approval Cost</th>
                    <th>Mantri Parishad Approval</th>
                    <th>Mantri Parishad Approval Date</th>
                    <th>Days Since Mantri Parishad Approval</th>
                    <th>Mantri Parishad Approval Cost</th>
                    <th>SFC/EFC/PSC Status</th>
                    <th>SFC/EFC/PSC Type</th>
                    <th>SFC/EFC/PSC Approval Date</th>
                    <th>Days Since SFC/EFC/PSC Approval</th>
                    <th>Technical Sanction</th>
                    <th>Technical Sanction Date</th>
                    <th>Days Since Technical Sanction</th>
                    <th>Technical Sanction Cost</th>
                    <th>Administrative Sanction </th>
                    <th>Administrative Sanction Date</th>
                    <th>Days Since Administrative Sanction </th>
                    <th>Administrative Sanction Cost</th>
                    <th>Tender Call</th>
                    <th>Tender Publication Date </th>
                    <th>Tender Closing Date  </th>
                    <th>Technical Evaluation</th>
                    <th>Financial Evaluation</th>
                    <th>Financial Sanction </th>
                    <th>Tender Status</th>
                <?php }?>
                <?php if($whichpopup == 'tender_status_tender_pending'){?>
                    <th>CS Committee Approval  </th>
                    <th>CS Committee Approval Date</th>
                    <th>Days Since CS Committee Approval</th>
                    <th>CS Committee Approval Cost</th>
                    <th>Mantri Parishad Approval</th>
                    <th>Mantri Parishad Approval Date</th>
                    <th>Days Since Mantri Parishad Approval</th>
                    <th>Mantri Parishad Approval Cost</th>
                    <th>DPR Status </th>
                    <th>Technical Sanction</th>
                    <th>Administrative Sanction</th>
                    <th>Tender Status</th>
                <?php }?>
            </tr>
        <?php } elseif ($whichpopup == 'dpr_completed' || $whichpopup == 'dpr_pending' || $whichpopup == 'tender_without_dpr'  || $whichpopup == 'dpr_not_required'  || $whichpopup=='dpr_not_updated') { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>District </th>
                <th>Category </th>
                <th>Department</th>
                <th>Executing Agency</th>
                <?php if($whichpopup == 'dpr_completed'){ ?>
                <th>DPR Completion Date</th>
                <th>Technical Sanction</th>
                <th>Technical Sanction date</th>
                <th>Days Since Technical Sanction</th>
                <th>Administrative Sanction </th>
                <th>Administrative Sanction date</th>
                <th>Days Since Administrative Sanction</th>
                <th>Tender Status </th>
                <th>Physical Progress %</th>
                <?php } ?>
                <?php if($whichpopup == 'dpr_pending'){ ?>
                <th>DPR Start Date </th>
                <th>Days Pending </th>
                <th>Technical Sanction</th>
                <th>Technical Sanction date</th>
                <th>Days Since Technical Sanction</th>
                <th>Administrative Sanction </th>
                <th>Administrative Sanction date</th>
                <th>Days Since Administrative Sanction</th>
                <th>Tender Status </th>
                <th>Physical Progress %</th>
                <?php } ?>
                <?php if($whichpopup == 'tender_without_dpr' || $whichpopup == 'dpr_not_required'  || $whichpopup=='dpr_not_updated'){ ?>
                <th>DPR Status</th>
                <th>Technical Sanction</th>
                <th>Technical Sanction date</th>
                <th>Days Since Technical Sanction</th>
                <th>Administrative Sanction </th>
                <th>Administrative Sanction date</th>
                <th>Days Since Administrative Sanction</th>
                <th>Tender Status </th>
                <th>Physical Progress %</th>
                <?php } ?>
            </tr>
        <?php } elseif ($whichpopup == 'projectplanCreated') { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>District </th>
                <th>Category </th>
                <th>Department</th>
                <th>Executing Agency</th>
                <th>Budget Head</th>
                <th>Tender Status</th>
                <th>Technical Evaluation</th>
                <th>Financial Evaluation</th>
                <th>Financial Sanction </th>
                <th>LOI Issue Date  </th>
                <th>Agreement Date</th>
                <th>Work Order Issue date</th>
                <th>Implementation Started</th>
                <th>Physical Progress %</th>
            </tr>
        <?php } elseif ($whichpopup == 'projectPlanPending') { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>District </th>
                <th>Category </th>
                <th>Department</th>
                <th>Executing Agency</th>
                <th>Budget Head</th>
                <th>Tender Status</th>
                <th>Technical Evaluation</th>
                <th>Financial Evaluation</th>
                <th>Financial Sanction </th>
                <th>LOI Issue Date  </th>
                <th>Agreement Date</th>
                <th>Work Order Issue date</th>
                <th>Implementation Started</th>
                <th>Physical Progress %</th>
            </tr>
        <?php } ?>
    </thead>
    <tbody>
        <?php if ($whichpopup == 'total_departments' || $whichpopup == 'total_agencies') {
            if (!empty($deptProArr)) {
                $i = 1;
                foreach ($deptProArr as $deptData) { 
                    $dataagency= getAgencyWiseFundingProjectAndAmount($deptData->agency_id);?>
                    <tr>
                        <td data-title="S.No."><?= $i; ?></td><!--S.No. -->
                        <td data-title="Name"><?= $deptData->agency_name; ?></td><!-- Department Name-->
                        <td data-title="Project Count" style="cursor: pointer;" onclick='getdepartmentWiseprojectData("<?=$deptData->agency_id;?>","<?=$whichpopup?>","")' ><?= isset($deptData->totalProjectCnt) && $deptData->totalProjectCnt == 0 ? '-' : $deptData->totalProjectCnt; ?></td><!-- Project Count-->
                        <td class="d-none" data-title="Critical Project Count"  style="cursor: pointer;" onclick='getdepartmentWiseprojectData("<?=$deptData->agency_id;?>","<?=$whichpopup?>","1")'  ><?= isset($deptData->totalCritialCnt) && $deptData->totalCritialCnt == 0 ? '-' : $deptData->totalCritialCnt; ?></td><!--Critical Project Count  -->
                        <td data-title="Amount (in Cr.)">
                            <?= (!empty($deptData->totalAmt) && is_numeric($deptData->totalAmt) && (float)$deptData->totalAmt > 0)? number_format((float)$deptData->totalAmt / 10000000, 2) . " Cr.": "-"; ?>
                        </td><!-- project amount-->
                        <?php if($whichpopup == 'total_agencies'){?>
                            <!-- <td><//?=$dataagency['simhasthProjects']?></td>
                            <td><//?=$dataagency['departmentProject']?></td>
                            <td data-title="To be Tendered"><//?= isset($deptData->totalTenderpublished) && $deptData->totalTenderpublished == 0 ? '-' : $deptData->totalTenderpublished; ?></td>
                            <td data-title="Under Implementation"><//?= isset($deptData->totalImplementation) && $deptData->totalImplementation == 0 ? '-' : $deptData->totalImplementation; ?></td>                -->
                        <?php } ?>
                    </tr>
                <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="5"> No data found</td>
                </tr>
            <?php } ?>

            <?php } elseif ($whichpopup == 'total_executing_departments') {
            if (!empty($deptProArr)) {
                $i = 1;
                foreach ($deptProArr as $deptData) {
                    if ($deptData->agency_role_id == 4) { ?>
                        <tr>
                            <td><?= $i; ?></td><!-- S.No.-->
                            <td><?= $deptData->agency_name; ?></td><!-- Lead Department-->
                            <td><?= isset($deptData->totalProjectCnt) && $deptData->totalProjectCnt == 0 ? '-' : $deptData->totalProjectCnt; ?></td><!-- Project Count-->
                            <td class="d-none"><?= isset($deptData->totalCritialCnt) && $deptData->totalCritialCnt == 0 ? '-' : $deptData->totalCritialCnt; ?></td><!--Critical Project Count  -->
                            <td>
                                <?= (!empty($deptAmtkeyValArr[$deptData->project_department_id]) && is_numeric($deptAmtkeyValArr[$deptData->project_department_id]) && (float)$deptAmtkeyValArr[$deptData->project_department_id] > 0)
                                    ? number_format((float)$deptAmtkeyValArr[$deptData->project_department_id] / 10000000, 2) . " Cr."
                                    : "-"; ?>

                            </td><!-- project amount-->
                        </tr>
                <?php $i++;
                    }
                }
            } else { ?>
                <tr>
                    <td colspan="5"> No data found</td>
                </tr>
            <?php } ?>
            <?php } elseif ($whichpopup == 'funcdingAgency' && $agencyid!='') {
            if (!empty($deptProArr)) {
                $i = 1;
                foreach ($deptProArr as $deptData) {
                    if ($deptData->agency_role_id == 5) { ?>
                        <tr>
                            <td><?= $i; ?></td><!-- S.No.-->
                            <td><a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($deptData->project_id)) ?>"
                                    target="_blank"
                                    onclick="setProjectAndRunFunctions(<?= $deptData->project_id; ?>);">
                                    <?= $deptData->project_title; ?>
                                </a></td><!-- Lead Department-->
                            <td><?= $deptData->agency_name; ?></td><!-- Project Count--><!--Critical Project Count  -->
                            <td>
                                <?= (!empty($deptData->fund_sanctioned_amount) && is_numeric($deptData->fund_sanctioned_amount) && (float)$deptData->fund_sanctioned_amount > 0)
                                    ? number_format((float)$deptData->fund_sanctioned_amount / 10000000, 2) . " Cr."
                                    : "-"; ?>
                            </td><!-- project amount-->
                        </tr>
                <?php $i++;
                    }
                }
            } else { ?>
                <tr>
                    <td colspan="5"> No data found</td>
                </tr>
            <?php } ?>
            <?php } elseif ($whichpopup == 'total_departments_fund') {
            if (!empty($deptProArr)) {
                $i = 1;
                foreach ($deptProArr as $deptData) {
                    if ($deptData->agency_role_id == 4) { ?>
                        <tr>
                            <td><?= $i; ?></td><!-- S.No.-->
                            <td><a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($deptData->project_id)) ?>"
                                    target="_blank"
                                    onclick="setProjectAndRunFunctions(<?= $deptData->project_id; ?>);">
                                    <?= $deptData->project_title; ?>
                                </a></td><!-- Lead Department-->
                            <td><?= $deptData->agency_name; ?></td><!-- Project Count--><!--Critical Project Count  -->
                            <td>
                                <?= (!empty($deptData->fund_sanctioned_amount) && is_numeric($deptData->fund_sanctioned_amount) && (float)$deptData->fund_sanctioned_amount > 0)
                                    ? number_format((float)$deptData->fund_sanctioned_amount / 10000000, 2) . " Cr."
                                    : "-"; ?>
                            </td><!-- project amount-->
                        </tr>
                <?php $i++;
                    }
                }
            } else { ?>
                <tr>
                    <td colspan="5"> No data found</td>
                </tr>
            <?php } ?>
         
            <?php } elseif ($whichpopup == 'funcdingAgency' && $agencyid=='') {
            if (!empty($deptProArr)) {
                $i = 1;
                foreach ($deptProArr as $deptData) {
                     ?>
                        <tr>
                            <td><?= $i; ?></td><!-- S.No.-->
                            <td><a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($deptData->project_id)) ?>"
                                    target="_blank"
                                    onclick="setProjectAndRunFunctions(<?= $deptData->project_id; ?>);">
                                    <?= $deptData->project_title; ?>
                                </a></td><!-- Lead Department-->
                            <td><?= (isset($deptData->agency_name) && $deptData->agency_name!='')?$deptData->agency_name:'-'; ?></td><!-- Project Count--><!--Critical Project Count  -->
                            <td>
                                <?= (!empty($deptData->fund_sanctioned_amount) && is_numeric($deptData->fund_sanctioned_amount) && (float)$deptData->fund_sanctioned_amount > 0)
                                    ? number_format((float)$deptData->fund_sanctioned_amount / 10000000, 2) . " Cr."
                                    : "-"; ?>
                            </td><!-- project amount-->
                        </tr>
                <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="5"> No data found</td>
                </tr>
            <?php } ?>
            <?php } elseif (($whichpopup == 'total_sanctioned_project' || $whichpopup == 'Total_Project_Proposed') ) {
                if (!empty($deptProArr)) {
                    $i = 1;
                    foreach ($deptProArr as $deptData) { ?>
                        <tr>
                            <td><?= $i; ?></td><!-- S.No.-->
                            <td><a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($deptData->project_id)) ?>"
                                    target="_blank"
                                    onclick="setProjectAndRunFunctions(<?= $deptData->project_id; ?>);">
                                    <?= $deptData->project_title; ?>
                                </a></td><!-- Project Name-->
                            <td><?= $deptData->category_name; ?></td><!-- Category Name-->
                            <td><?= $deptData->agency_name; ?></td><!-- Department Name-->



                            <?php if ($whichpopup == 'Total_Project_Proposed') { ?>
                                <td><?= (!empty($deptData->committee_approval_date))
                                    ? date('d-m-Y', strtotime($deptData->committee_approval_date))
                                    : '-' ?></td><!-- CS Committee approval date-->
                                <td><?= (!empty($deptData->mantri_approval_date))
                                    ? date('d-m-Y', strtotime($deptData->mantri_approval_date))
                                    : '-' ?></td><!-- Mantri Parishad Approval Date-->
                            <?php } else { ?>
                                <td><?= isset($deptData->cs_sanctioned_amount) && !empty($deptData->cs_sanctioned_amount)
                                    ? number_format($deptData->cs_sanctioned_amount / 10000000, 2)
                                    : '-'; ?>
                            </td><!-- CS Committee approval amount-->

                            <td><?= isset($deptData->mantri_sanctioned_amount) && !empty($deptData->mantri_sanctioned_amount)
                                    ? number_format($deptData->mantri_sanctioned_amount / 10000000, 2)
                                    : '-'; ?>
                            </td><!-- Mantri Parishad Amount-->
                            <?php } ?>


                        
                        </tr>
                    <?php $i++;
                    }
                } else { ?>
                <tr>
                    <td colspan="5"> No data found</td>
                </tr>
                <?php } ?>
                <?php } elseif ($whichpopup == 'total_projects' || $whichpopup == 'total_projects_amout' ||$whichpopup == 'simhasth_fund_project' || $whichpopup == 'departments_fund_project'|| $whichpopup == 'fund_agency_not_updated_project'  || $whichpopup == 'cm__announcement_projects' || $whichpopup == 'national_priority_projects') {
            if (!empty($deptProArr)) {
                $i = 1;
                // print_data($deptProArr);
                foreach ($deptProArr as $deptData) { 
                    
                    $tenderData = getTenderUpdatedCallByProjectId($deptData->project_id);
                        $tenderdetailscallsatus ='-';
                        
                        if(!empty($tenderData)){
                            $tenderdetailscallsatus = (isset($tenderData->cntCall))?$tenderData->cntCall."<br>":'';
                            if(isset($tenderData->callStatus) && $tenderData->callStatus==1){
                                $tenderdetailscallsatus .= 'Successful';
                            }elseif(isset($tenderData->callStatus) && $tenderData->callStatus==2){
                                $tenderdetailscallsatus .= 'In Progress';
                            }elseif(isset($tenderData->callStatus) && $tenderData->callStatus==0){
                                $tenderdetailscallsatus .= 'Failed';
                            }
                        }
                    ?>
                    <tr>
                        <td><?= $i; ?></td><!-- S.No.-->
                        <td><a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($deptData->project_id)) ?>"
                                target="_blank"
                                onclick="setProjectAndRunFunctions(<?= $deptData->project_id; ?>);">
                                <?= $deptData->project_title; ?>
                            </a></td><!-- Project Category Name-->
                        <td><?= getAgencyNameById($deptData->project_department_id); ?></td><!-- Category Name-->
                        <td><?= getAgencyNameById($deptData->executing_agency_id); ?></td><!-- Department Name-->
                        <td><?=getBudgetHeadsCommaSalarated($deptData->budget_type)?></td>

                        <td>
                            <?php if($deptData->mantri_sanctioned_amount!='' && $deptData->mantri_sanctioned_amount > 0){
                                echo (isset($deptData->mantri_sanctioned_amount) && $deptData->mantri_sanctioned_amount!='')?number_format($deptData->mantri_sanctioned_amount / 10000000, 2).' Cr.':'';
                            }elseif($deptData->cs_sanctioned_amount!='' && $deptData->cs_sanctioned_amount > 0){
                                echo (isset($deptData->cs_sanctioned_amount) && $deptData->cs_sanctioned_amount!='')?number_format($deptData->cs_sanctioned_amount / 10000000, 2).' Cr.':'';
                            }else{
                                echo (isset($deptData->proposed_tentative_cost) && $deptData->proposed_tentative_cost!='')?number_format($deptData->proposed_tentative_cost / 10000000, 2).' Cr.':'-';
                            } ?>
                        </td>
                        <td><?=($deptData->is_critical_project==1)?'Yes':'No'?></td>
                        <td><?php if($deptData->project_priority==1){echo "High";}elseif($deptData->project_priority==2){echo "Medium";}else{echo "Low";}?></td>


                        <td>
                            <?php 
                            if($deptData->committee_approval==1){
                              echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";
                            }elseif($deptData->committee_approval==2){
                                echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";
                            }elseif($deptData->committee_approval==3){
                                    echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";
                            }else{
                                        echo "-";
                            }?>
                        </td>
                        <td><?php if(isset($deptData->cs_sanctioned_amount) && $deptData->cs_sanctioned_amount!='' && $deptData->cs_sanctioned_amount>0){
                                echo "<br> Cost:".number_format($deptData->cs_sanctioned_amount / 10000000, 2).' Cr.';
                            }else{echo "-";}?>
                        </td>
                        <td> 
                            <?php if($deptData->committee_approval==1 && isset($deptData->committee_approval_date) && $deptData->committee_approval_date!='' && $deptData->committee_approval_date!='1970-01-01'){
                                echo "<br>".date('d-m-Y',strtotime($deptData->committee_approval_date))."<br>";
                            }else{echo "-";}?>
                        </td>
                        <td><?php
                            if($deptData->committee_approval==1 && isset($deptData->committee_approval_date) && $deptData->committee_approval_date!='' && $deptData->committee_approval_date!='1970-01-01'){
                                echo getDaysBetween2Dates($deptData->committee_approval_date, date('Y-m-d'))." Days";
                            }else{
                                echo "-";
                            }
                            ?>
                        </td>
                        
                        <td><?php 
                        if($deptData->mantri_approval==1){
                            echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";
                        }elseif($deptData->mantri_approval==2){
                            echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";
                        }elseif($deptData->mantri_approval==3){
                            echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";
                        }else{echo '-';} ?>
                        </td>
                        <td>
                            <?php 
                                if(isset($deptData->mantri_sanctioned_amount) && $deptData->mantri_sanctioned_amount!='' && $deptData->mantri_sanctioned_amount>0){
                                    echo "<br> Cost:".number_format($deptData->mantri_sanctioned_amount / 10000000, 2).' Cr.';
                                }else{
                                    echo "-";
                                }
                            ?>
                        </td>

                        <td>
                            <?php 
                                if(isset($deptData->mantri_approval_date) && $deptData->mantri_approval_date!='' && $deptData->mantri_approval_date!='1970-01-01'){
                                    echo "<br>".date('d-m-Y',strtotime($deptData->mantri_approval_date));
                                }else{
                                    echo "-";
                                }
                            ?>
                        </td>
                        
                        <td>
                            <?php 
                            if(isset($deptData->mantri_approval_date) && $deptData->mantri_approval_date!='' && $deptData->mantri_approval_date!='1970-01-01'){
                                echo getDaysBetween2Dates($deptData->mantri_approval_date, date('Y-m-d'))." Days";
                            }else{
                                echo "-";
                            } 
                            ?>
                        </td>


                        <td><?php                       
                        if($deptData->sfc_efc_psc_approvals==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>"; echo "<br>".$deptData->sfc_efc_psc_type;}elseif($deptData->sfc_efc_psc_approvals==2){echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>"; echo "<br>".$deptData->sfc_efc_psc_type;}elseif($deptData->sfc_efc_psc_approvals==3){echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}else{echo "-";}?></td>
                        
                        <td><?php                       
                        if($deptData->dpr_status==1){echo "Under  Preparation";}elseif($deptData->dpr_status==2){echo "Prepared";}elseif($deptData->dpr_status==3){echo "Tender without DPR";}elseif($deptData->dpr_status==4){echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}else{echo "-";}?></td>

                        <td><?=$tenderdetailscallsatus?></td>




                        <td><?=($deptData->physical_progress!='' && $deptData->physical_progress>0)?$deptData->physical_progress.'%':0?></td>
                        <td><?=($deptData->expected_completion_date!='')?date('d-m-Y',strtotime($deptData->expected_completion_date)):''?></td>
                    </tr>
                <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="5"> No data found</td>
                </tr>
                <?php } ?>
        <?php } elseif ($whichpopup == 'Total_Project_Sanctioned' || $whichpopup == 'Technical_Sanction_Pending' || $whichpopup == 'Administrative_Approval_Pending' || $whichpopup == 'Tender_Pending' || $whichpopup == 'Work_Order_Pending') { 
                if (!empty($deptProArr)) { 
                $i = 1;
                foreach ($deptProArr as $deptData) { ?>
                    <tr>
                        <td><?= $i; ?></td><!-- S.No.-->
                        <td><a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($deptData->project_id)) ?>"
                                target="_blank"
                                onclick="setProjectAndRunFunctions(<?= $deptData->project_id; ?>);">
                                <?= $deptData->project_title; ?>
                            </a></td><!-- Project Name-->
                        <td><?= $deptData->category_name; ?></td><!-- Category Name-->
                        <td><?= $deptData->agency_name; ?></td><!-- Department Name-->
                        <td><?php if(isset($deptData->technical_sanction) && $deptData->technical_sanction==2){echo 'Pending'; }elseif(isset($deptData->technical_sanction) &&$deptData->technical_sanction==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}else{echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}?></td>
                        
                        <td><?php if(isset($deptData->administrative_sanction) && $deptData->administrative_sanction==2){echo 'Pending'; }elseif(isset($deptData->administrative_sanction) && $deptData->administrative_sanction==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}else{echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}?></td>
                        
                        <td><?=(isset($deptData->tender_published) && $deptData->tender_published==1)?'Yes':'No'?></td>
                        
                        <td><?=(isset($deptData->work_order_issued) && $deptData->work_order_issued==1)?'Yes':'No'?></td>
                    

                        <?php if ($whichpopup == 'Total_Project_Proposed') { ?>
                              <td><?= (!empty($deptData->committee_approval_date))
                                ? date('d-m-Y', strtotime($deptData->committee_approval_date))
                                : '-' ?></td><!-- CS Committee approval date-->
                              <td><?= (!empty($deptData->mantri_approval_date))
                                ? date('d-m-Y', strtotime($deptData->mantri_approval_date))
                                : '-' ?></td><!-- Mantri Parishad Approval Date-->
                        <?php } else { ?>
                             <td><?= isset($deptData->cs_sanctioned_amount) && !empty($deptData->cs_sanctioned_amount)
                                ? number_format($deptData->cs_sanctioned_amount / 10000000, 2)
                                : '-'; ?>
                        </td><!-- CS Committee approval amount-->

                        <td><?= isset($deptData->mantri_sanctioned_amount) && !empty($deptData->mantri_sanctioned_amount)
                                ? number_format($deptData->mantri_sanctioned_amount / 10000000, 2)
                                : '-'; ?>
                        </td><!-- Mantri Parishad Amount-->
                        <?php } ?>
                    </tr>
                  <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="4"> No data found</td>
                </tr>
        <?php }

        } elseif ($whichpopup == 'total_critical_projects') {
            if (!empty($deptProArr)) {
                $i = 1;
                foreach ($deptProArr as $deptData) {
                    if ($deptData->is_critical_project == 1) { ?>
                        <tr>
                            <td><?= $i; ?></td><!-- S.No.-->
                            <td><a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($deptData->project_id)) ?>"
                                    target="_blank"
                                    onclick="setProjectAndRunFunctions(<?= $deptData->project_id; ?>);">
                                    <?= $deptData->project_title; ?>
                                </a></td><!-- Project Name-->
                            <td><?= $deptData->agency_name; ?></td><!-- Department Name-->
                            <td><?= isset($deptData->mantri_sanctioned_amount) && !empty($deptData->mantri_sanctioned_amount)
                                    ? number_format($deptData->mantri_sanctioned_amount / 10000000, 2)
                                    : '-'; ?></td><!-- project amount-->
                        </tr>
                <?php $i++;
                    }
                }
            } else { ?>
                <tr>
                    <td colspan="4"> No data found</td>
                </tr>
        <?php }
        } elseif ($whichpopup == 'tender_status_total_tenders' || $whichpopup == 'tender_status_tender_pending'|| $whichpopup == 'total_tender_successful_yes'|| $whichpopup == 'total_tender_successful_no'|| $whichpopup == 'total_tender_successful_in_progress'|| $whichpopup == 'tender_status_tender_firstCall' || $whichpopup == 'tender_status_tender_secondCall' || $whichpopup == 'tender_status_tender_ThirdCall' ||   $whichpopup == 'tender_status_tender_failed' ||$whichpopup == 'technical_evaluation_completed' || $whichpopup == 'technical_evaluation_pending' || $whichpopup == 'technical_evaluation_not_updated'|| $whichpopup ==  'financial_evaluation_completed' || $whichpopup ==  'financial_evaluation_pending' || $whichpopup ==  'financial_evaluation_pending_te_pendnig' || $whichpopup ==  'financial_evaluation_not_updated' || $whichpopup ==  'financial_sanction_completed' || $whichpopup ==  'financial_sanction_pending' || $whichpopup ==  'financial_sanction_pending_fe_pending' || $whichpopup ==  'financial_sanction_pending_Te_pending' || $whichpopup ==  'financial_sanction_not_updated' || $whichpopup == 'critical_projects') {
            if (!empty($deptProArr)) {
                $i = 1;
                foreach ($deptProArr as $deptData) {
                    // print_data($deptData);
                    $tenderData = getTenderUpdatedCallByProjectId($deptData->newProjectIDforall);
                    ?>
                        <tr>
                            <td><?= $i; ?></td><!-- S.No.-->
                            <td><a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($deptData->newProjectIDforall)) ?>"
                                    target="_blank"
                                    onclick="setProjectAndRunFunctions(<?= $deptData->newProjectIDforall; ?>);">
                                    <?= $deptData->project_title; ?>
                                </a>
                            </td>
                             <?php $districtNames = '';
                            $getDistrictIDS = (!empty($deptData->project_districts_id) && $deptData->project_districts_id!='')?explode(",",$deptData->project_districts_id):[];
                            if(!empty($getDistrictIDS) && count($getDistrictIDS) > 0){
                                foreach($getDistrictIDS as $dkey=>$district){
                                    if($dkey==0){
                                        $districtNames .=getDistrictName($district);
                                    }else{
                                        $districtNames .=", ".getDistrictName($district);
                                    }
                                }
                            }?>
                            <td><?=$districtNames?></td>
                            <td><?=getcategoryNameById($deptData->project_category_id)?></td>
                            <td><?= getAgencyNameById($deptData->project_department_id); ?></td><!-- Category Name-->
                            <td><?= getAgencyNameById($deptData->executing_agency_id);?></td><!-- Department Name-->
                            <td><?=getBudgetHeadsCommaSalarated($deptData->budget_type)?></td>
                            <td>
                                <?php if($deptData->mantri_sanctioned_amount!='' && $deptData->mantri_sanctioned_amount > 0){
                                    echo number_format($deptData->mantri_sanctioned_amount / 10000000, 2).' Cr.';
                                }elseif($deptData->cs_sanctioned_amount!='' && $deptData->cs_sanctioned_amount > 0){
                                    echo number_format($deptData->cs_sanctioned_amount / 10000000, 2).' Cr.';
                                }else{
                                    echo number_format($deptData->proposed_tentative_cost / 10000000, 2).' Cr.';
                                } ?>
                            </td>
                            <?php if($whichpopup == 'tender_status_total_tenders'){?>

                                   
                                <td>
                                    <?php 
                                    if($deptData->committee_approval==1){
                                    echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";
                                    }elseif($deptData->committee_approval==2){
                                        echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";
                                    }elseif($deptData->committee_approval==3){
                                            echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";
                                    }else{
                                                echo "-";
                                    }?>
                                </td>


                                <td> 
                                    <?php if($deptData->committee_approval==1 && isset($deptData->committee_approval_date) && $deptData->committee_approval_date!='' && $deptData->committee_approval_date!='1970-01-01'){
                                        echo date('d-m-Y',strtotime($deptData->committee_approval_date))."<br>";
                                    }else{echo "-";}?>
                                </td>

                                <td><?php
                                    if($deptData->committee_approval==1 && isset($deptData->committee_approval_date) && $deptData->committee_approval_date!='' && $deptData->committee_approval_date!='1970-01-01'){
                                        echo getDaysBetween2Dates($deptData->committee_approval_date, date('Y-m-d'))." Days";
                                    }else{
                                        echo "-";
                                    }
                                    ?>
                                </td>

                                <td><?php if(isset($deptData->cs_sanctioned_amount) && $deptData->cs_sanctioned_amount!='' && $deptData->cs_sanctioned_amount>0){
                                        echo number_format($deptData->cs_sanctioned_amount / 10000000, 2).' Cr.';
                                    }else{echo "-";}?>
                                </td>
                                
                                
                                <td><?php 
                                    if($deptData->mantri_approval==1){
                                        echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";
                                    }elseif($deptData->mantri_approval==2){
                                        echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";
                                    }elseif($deptData->mantri_approval==3){
                                        echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";
                                    }else{echo '-';} ?>
                                </td>
                                <td>
                                    <?php 
                                        if(isset($deptData->mantri_approval_date) && $deptData->mantri_approval_date!='' && $deptData->mantri_approval_date!='1970-01-01'){
                                            echo "<br>".date('d-m-Y',strtotime($deptData->mantri_approval_date));
                                        }else{
                                            echo "-";
                                        }
                                    ?>
                                </td>
                                
                                <td>
                                    <?php 
                                    if(isset($deptData->mantri_approval_date) && $deptData->mantri_approval_date!='' && $deptData->mantri_approval_date!='1970-01-01'){
                                        echo getDaysBetween2Dates($deptData->mantri_approval_date, date('Y-m-d'))." Days";
                                    }else{
                                        echo "-";
                                    } 
                                    ?>
                                </td>
                                <td>
                                    <?php 
                                        if(isset($deptData->mantri_sanctioned_amount) && $deptData->mantri_sanctioned_amount!='' && $deptData->mantri_sanctioned_amount>0){
                                            echo  number_format($deptData->mantri_sanctioned_amount / 10000000, 2).' Cr.';
                                        }else{
                                            echo "-";
                                        }
                                    ?>
                                </td>


                                <td><?php                       
                                        if($deptData->sfc_efc_psc_approvals==1){
                                            echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";
                                            }elseif($deptData->sfc_efc_psc_approvals==2){
                                                echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>"; 
                                               
                                                }elseif($deptData->sfc_efc_psc_approvals==3){
                                                    echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";
                                                    }else{echo "-";}?>
                                </td>
                                <td><?php                       
                                        if($deptData->sfc_efc_psc_approvals==1 || $deptData->sfc_efc_psc_approvals==2){
                                            echo $deptData->sfc_efc_psc_type;
                                        }else{echo "-";}?>
                                    
                                </td>
                                <td><?php                       
                                        if($deptData->efc_psc_approval_date!='' && $deptData->efc_psc_approval_date!='1970-01-01'){
                                            echo date('d-m-Y',strtotime($deptData->efc_psc_approval_date));
                                        }else{echo "-";}?>
                                </td>
                                <td><?php                       
                                        if($deptData->efc_psc_approval_date!='' && $deptData->efc_psc_approval_date!='1970-01-01'){
                                            echo getDaysBetween2Dates($deptData->efc_psc_approval_date, date('Y-m-d')).' Days';
                                        }else{echo "-";}?>
                                </td>




                                <td><?php 
                                    if($deptData->technical_sanction==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}elseif($deptData->technical_sanction==2){echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";}elseif($deptData->technical_sanction==3){echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}else{echo "-";}?>
                                </td>
                                <td><?php if($deptData->technical_sanction==1 && $deptData->technical_sanction_date!='' && $deptData->technical_sanction_date!='1970-01-01' ){
                                    echo date('d-m-Y',strtotime($deptData->technical_sanction_date));
                                    }else{echo "-";}?>
                                </td>
                                <td>
                                    <?php if($deptData->technical_sanction==1 && $deptData->technical_sanction_date!='' && $deptData->technical_sanction_date!='1970-01-01' ){
                                    echo getDaysBetween2Dates($deptData->technical_sanction_date, date('Y-m-d')).' Days';
                                    }else{echo "-";}?>
                                </td>

                                <td>
                                    <?php if($deptData->technical_sanction==1 && $deptData->technical_sanction_amount!='' && $deptData->technical_sanction_amount >0 ){
                                    echo number_format($deptData->technical_sanction_amount / 10000000, 2).' Cr.';
                                    }else{echo "-";}?>
                                </td>
                                
                                
                                <td>
                                    <?php if($deptData->administrative_sanction==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}elseif($deptData->administrative_sanction==2){echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";}elseif($deptData->administrative_sanction==3){echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}else{echo "-";}?> 
                                </td>
                                <td><?php 
                                    if($deptData->administrative_sanction==1 && $deptData->administrative_sanction_date!='' && $deptData->administrative_sanction_date!='1970-01-01' ){
                                    echo date('d-m-Y',strtotime($deptData->administrative_sanction_date));
                                    }else{echo "-";}?>
                                </td>
                                <td>
                                    <?php if($deptData->administrative_sanction==1 && $deptData->administrative_sanction_date!='' && $deptData->administrative_sanction_date!='1970-01-01' ){
                                    echo getDaysBetween2Dates($deptData->administrative_sanction_date, date('Y-m-d')).' Days';
                                    }else{echo "-";}?>
                                </td>
                                <td>
                                    <?php if($deptData->administrative_sanction==1 && $deptData->administrative_sanction_amount!='' && $deptData->administrative_sanction_amount >0 ){
                                    echo number_format($deptData->administrative_sanction_amount / 10000000, 2).' Cr.';
                                    }else{echo "-";}?>
                                </td>


                                <td><?=(isset($tenderData->cntCall))?$tenderData->cntCall:'-'?></td>
                                <td><?=(isset($tenderData->tender_published_date))?date('d-m-Y',strtotime($tenderData->tender_published_date)):'-'?></td>
                                <td><?=(isset($tenderData->tender_closing_date))?date('d-m-Y',strtotime($tenderData->tender_closing_date)):'-'?></td>
                                <td><?=(isset($tenderData->technical_evaluation) && $tenderData->technical_evaluation==1)?'Yes':'No'?></td>
                                <td><?=(isset($tenderData->financial_evaluation) && $tenderData->financial_evaluation==1)?'Yes':'No'?></td>
                                <td><?=(isset($tenderData->financial_sanction) && $tenderData->financial_sanction==1)?'Yes':'No'?></td>
                                <td>
                                 <?php 
                                        if(!empty($tenderData)){
                                            if(isset($tenderData->callStatus) && $tenderData->callStatus==1){
                                                echo "<span class='badge badge-soft-success' style='color:green;'>Successful</span>";
                                            }elseif(isset($tenderData->callStatus) && $tenderData->callStatus==2){
                                                echo "<span class='badge badge-soft-warning' style='color:organe;'>In Progress</span>";
                                            }elseif(isset($tenderData->callStatus) && $tenderData->callStatus==0){
                                                echo "<span class='badge badge-soft-danger' style='color:red;'>Failed</span>";
                                            }
                                        }
                                ?>
                                </td>
                            <?php }?>
                            <?php if($whichpopup == 'tender_status_tender_pending'){?>
                                <td>
                                    <?php 
                                    if($deptData->committee_approval==1){
                                    echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";
                                    }elseif($deptData->committee_approval==2){
                                        echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";
                                    }elseif($deptData->committee_approval==3){
                                            echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";
                                    }else{
                                                echo "-";
                                    }?>
                                </td>
                                <td> 
                                    <?php if($deptData->committee_approval==1 && isset($deptData->committee_approval_date) && $deptData->committee_approval_date!='' && $deptData->committee_approval_date!='1970-01-01'){
                                        echo date('d-m-Y',strtotime($deptData->committee_approval_date))."<br>";
                                    }else{echo "-";}?>
                                </td>
                                <td><?php
                                    if($deptData->committee_approval==1 && isset($deptData->committee_approval_date) && $deptData->committee_approval_date!='' && $deptData->committee_approval_date!='1970-01-01'){
                                        echo getDaysBetween2Dates($deptData->committee_approval_date, date('Y-m-d'))." Days";
                                    }else{
                                        echo "-";
                                    }
                                    ?>
                                </td>
                                <td><?php if(isset($deptData->cs_sanctioned_amount) && $deptData->cs_sanctioned_amount!='' && $deptData->cs_sanctioned_amount>0){
                                        echo number_format($deptData->cs_sanctioned_amount / 10000000, 2).' Cr.';
                                    }else{echo "-";}?>
                                </td>
                                <td><?php 
                                    if($deptData->mantri_approval==1){
                                        echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";
                                    }elseif($deptData->mantri_approval==2){
                                        echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";
                                    }elseif($deptData->mantri_approval==3){
                                        echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";
                                    }else{echo '-';} ?>
                                </td>
                                <td>
                                    <?php 
                                        if(isset($deptData->mantri_approval_date) && $deptData->mantri_approval_date!='' && $deptData->mantri_approval_date!='1970-01-01'){
                                            echo "<br>".date('d-m-Y',strtotime($deptData->mantri_approval_date));
                                        }else{
                                            echo "-";
                                        }
                                    ?>
                                </td>
                                <td>
                                    <?php 
                                    if(isset($deptData->mantri_approval_date) && $deptData->mantri_approval_date!='' && $deptData->mantri_approval_date!='1970-01-01'){
                                        echo getDaysBetween2Dates($deptData->mantri_approval_date, date('Y-m-d'))." Days";
                                    }else{
                                        echo "-";
                                    } 
                                    ?>
                                </td>
                                <td>
                                    <?php 
                                        if(isset($deptData->mantri_sanctioned_amount) && $deptData->mantri_sanctioned_amount!='' && $deptData->mantri_sanctioned_amount>0){
                                            echo  number_format($deptData->mantri_sanctioned_amount / 10000000, 2).' Cr.';
                                        }else{
                                            echo "-";
                                        }
                                    ?>
                                </td>
                                <td><?php if($deptData->dpr_status==1){echo "Under  Preparation";}elseif($deptData->dpr_status==2){echo "Prepared";}elseif($deptData->dpr_status==3){echo "Tender without DPR";}elseif($deptData->dpr_status==4){echo "DPR Not Required";}else{echo "-";}?></td>
                                <td>
                                    <?php if(isset($deptData->technical_sanction) && $deptData->technical_sanction==2){echo 'Pending'; }elseif(isset($deptData->technical_sanction) &&$deptData->technical_sanction==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}else{echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}?>
                                </td>
                                <td>
                                    <?php if(isset($deptData->administrative_sanction) && $deptData->administrative_sanction==2){echo 'Pending'; }elseif(isset($deptData->administrative_sanction) && $deptData->administrative_sanction==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}else{echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}?>
                                </td>
                                <td>
                                 <?php   $tenderdetailscallsatus ='';
                                        if(!empty($tenderData)){
                                            $tenderdetailscallsatus = (isset($tenderData->cntCall))?$tenderData->cntCall."<br>":'';
                                            if(isset($tenderData->callStatus) && $tenderData->callStatus==1){
                                                $tenderdetailscallsatus = 'Successful';
                                            }elseif(isset($tenderData->callStatus) && $tenderData->callStatus==2){
                                                $tenderdetailscallsatus = 'In Progress';
                                            }elseif(isset($tenderData->callStatus) && $tenderData->callStatus==0){
                                                $tenderdetailscallsatus = 'Failed';
                                            }
                                        }
                                ?>
                                </td>
                            <?php }?>
                        </tr>
                <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="4"> No data found</td>
                </tr>
         <?php }
        } elseif ($whichpopup == 'dpr_completed' || $whichpopup == 'dpr_pending'  || $whichpopup == 'tender_without_dpr'  || $whichpopup == 'dpr_not_required' || $whichpopup=='dpr_not_updated') {
            if (!empty($deptProArr)) {
                $i = 1;
                foreach ($deptProArr as $deptData) { 
                        $tenderData = getTenderUpdatedCallByProjectId($deptData->project_id);
                        // print_data($tenderData);
                        $tenderdetailscallsatus ='-';
                        if(!empty($tenderData)){
                            $tenderdetailscallsatus = (isset($tenderData->cntCall))?$tenderData->cntCall."<br>":'';
                            if(isset($tenderData->callStatus) && $tenderData->callStatus==1){
                                $tenderdetailscallsatus .= 'Successful';
                            }elseif(isset($tenderData->callStatus) && $tenderData->callStatus==2){
                                $tenderdetailscallsatus .= 'In Progress';
                            }elseif(isset($tenderData->callStatus) && $tenderData->callStatus==0){
                                $tenderdetailscallsatus .= 'Failed';
                            }
                        }
                    ?>
                        <tr>
                            <td><?= $i; ?></td><!-- S.No.-->
                            <td>
                            <a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($deptData->project_id)) ?>"
                                target="_blank"
                                onclick="setProjectAndRunFunctions(<?= $deptData->project_id; ?>);">
                                <?= $deptData->project_title; ?>
                            </a>
                        </td> <!-- Project Name -->
                       <?php $districtNames = '';
                            $getDistrictIDS = (!empty($deptData->project_districts_id) && $deptData->project_districts_id!='')?explode(",",$deptData->project_districts_id):[];
                            if(!empty($getDistrictIDS) && count($getDistrictIDS) > 0){
                                foreach($getDistrictIDS as $dkey=>$district){
                                    if($dkey==0){
                                        $districtNames .=getDistrictName($district);
                                    }else{
                                        $districtNames .=", ".getDistrictName($district);
                                    }
                                }
                            }?>
                        <td><?=$districtNames?></td>
                        <td><?= getcategoryNameById($deptData->project_category_id) ?></td>
                        <td><?=getcategoryNameById($deptData->executing_agency_id)?></td>
                        <td><?= getAgencyNameById($deptData->executing_agency_id) ?></td>
                        <?php if($whichpopup == 'dpr_completed'){ ?>

                            

                        <td><?=(isset($deptData->pro_completion_date) && $deptData->pro_completion_date!='')?date('d-m-Y',strtotime($deptData->pro_completion_date)):'-'?></td>
                        <td><?php if($deptData->technical_sanction==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}elseif($deptData->technical_sanction==2){echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";}elseif($deptData->technical_sanction==3){echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}else{echo "-";}?></td>
                        <td><?php if($deptData->technical_sanction==1 && $deptData->technical_sanction_date!='' && $deptData->technical_sanction_date!='1970-01-01' ){
                            echo date('d-m-Y',strtotime($deptData->technical_sanction_date));
                            }else{echo "-";}?>
                        </td>
                        <td>
                            <?php if($deptData->technical_sanction==1 && $deptData->technical_sanction_date!='' && $deptData->technical_sanction_date!='1970-01-01' ){
                            echo getDaysBetween2Dates($deptData->technical_sanction_date, date('Y-m-d')).' Days';
                            }else{echo "-";}?>
                        </td>
                        
                        
                        <td><?php if($deptData->administrative_sanction==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}elseif($deptData->administrative_sanction==2){echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";}elseif($deptData->administrative_sanction==3){echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}else{echo "-";}?> </td>
                        <td><?php if($deptData->administrative_sanction==1 && $deptData->administrative_sanction_date!='' && $deptData->administrative_sanction_date!='1970-01-01' ){
                            echo date('d-m-Y',strtotime($deptData->administrative_sanction_date));
                            }else{echo "-";}?>
                        </td>
                        <td>
                            <?php if($deptData->administrative_sanction==1 && $deptData->administrative_sanction_date!='' && $deptData->administrative_sanction_date!='1970-01-01' ){
                            echo getDaysBetween2Dates($deptData->administrative_sanction_date, date('Y-m-d')).' Days';
                            }else{echo "-";}?>
                        </td>
                        <td><?=$tenderdetailscallsatus ?></td>
                        <td><?=($deptData->physical_progress > 0)?$deptData->physical_progress.'%':'0'?></td>
                        <?php } ?>
                        <?php if($whichpopup == 'dpr_pending'){ ?>
                        <td><?=(isset($deptData->pro_start_date) && $deptData->pro_start_date!='')?date('d-m-Y',strtotime($deptData->pro_start_date)):'-'?></td>
                        <td><?=(isset($deptData->pro_start_date) && $deptData->pro_start_date!='')?getDaysBetween2Dates($deptData->pro_start_date, date('Y-m-d')):'-';?></td>
                        <td><?php if($deptData->technical_sanction==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}elseif($deptData->technical_sanction==2){echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";}elseif($deptData->technical_sanction==3){echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}else{echo "-";}?></td>
                        <td><?php if($deptData->technical_sanction==1 && $deptData->technical_sanction_date!='' && $deptData->technical_sanction_date!='1970-01-01' ){
                            echo date('d-m-Y',strtotime($deptData->technical_sanction_date));
                            }else{echo "-";}?>
                        </td>
                        <td>
                            <?php if($deptData->technical_sanction==1 && $deptData->technical_sanction_date!='' && $deptData->technical_sanction_date!='1970-01-01' ){
                            echo getDaysBetween2Dates($deptData->technical_sanction_date, date('Y-m-d')).' Days';
                            }else{echo "-";}?>
                        </td>
                        <td><?php if($deptData->administrative_sanction==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}elseif($deptData->administrative_sanction==2){echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";}elseif($deptData->administrative_sanction==3){echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}else{echo "-";}?> </td>
                        <td><?php if($deptData->administrative_sanction==1 && $deptData->administrative_sanction_date!='' && $deptData->administrative_sanction_date!='1970-01-01' ){
                            echo date('d-m-Y',strtotime($deptData->administrative_sanction_date));
                            }else{echo "-";}?>
                        </td>
                        <td>
                            <?php if($deptData->administrative_sanction==1 && $deptData->administrative_sanction_date!='' && $deptData->administrative_sanction_date!='1970-01-01' ){
                            echo getDaysBetween2Dates($deptData->administrative_sanction_date, date('Y-m-d')).' Days';
                            }else{echo "-";}?>
                        </td>
                        <td><?=$tenderdetailscallsatus ?></td>
                        <td><?=($deptData->physical_progress > 0)?$deptData->physical_progress.'%':'0'?></td>
                        <?php } ?>
                        <?php if($whichpopup == 'tender_without_dpr' || $whichpopup == 'dpr_not_required'  || $whichpopup=='dpr_not_updated'){ ?>
                        <td><?php if($deptData->dpr_status==1){echo "Under  Preparation";}elseif($deptData->dpr_status==2){echo "Prepared";}elseif($deptData->dpr_status==3){echo "Tender without DPR";}elseif($deptData->dpr_status==4){echo "DPR Not Required";}else{echo "-";}?></td>
                        
                        <td><?php if($deptData->technical_sanction==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}elseif($deptData->technical_sanction==2){echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";}elseif($deptData->technical_sanction==3){echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}else{echo "-";}?></td>
                        <td><?php if($deptData->technical_sanction==1 && $deptData->technical_sanction_date!='' && $deptData->technical_sanction_date!='1970-01-01' ){
                            echo date('d-m-Y',strtotime($deptData->technical_sanction_date));
                            }else{echo "-";}?>
                        </td>
                        <td>
                            <?php if($deptData->technical_sanction==1 && $deptData->technical_sanction_date!='' && $deptData->technical_sanction_date!='1970-01-01' ){
                            echo getDaysBetween2Dates($deptData->technical_sanction_date, date('Y-m-d')).' Days';
                            }else{echo "-";}?>
                        </td>
                        
                        
                        <td><?php if($deptData->administrative_sanction==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}elseif($deptData->administrative_sanction==2){echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";}elseif($deptData->administrative_sanction==3){echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}else{echo "-";}?> </td>
                        <td><?php if($deptData->administrative_sanction==1 && $deptData->administrative_sanction_date!='' && $deptData->administrative_sanction_date!='1970-01-01' ){
                            echo date('d-m-Y',strtotime($deptData->administrative_sanction_date));
                            }else{echo "-";}?>
                        </td>
                        <td>
                            <?php if($deptData->administrative_sanction==1 && $deptData->administrative_sanction_date!='' && $deptData->administrative_sanction_date!='1970-01-01' ){
                            echo getDaysBetween2Dates($deptData->administrative_sanction_date, date('Y-m-d')).' Days';
                            }else{echo "-";}?>
                        </td>
                        <td><?=$tenderdetailscallsatus ?></td>
                        <td><?=($deptData->physical_progress > 0)?$deptData->physical_progress.'%':'0'?></td>
                        <?php } ?>
                        </tr>
                <?php $i++;
                    
                }
            } else { ?>
                <tr>
                    <td colspan="4"> No data found</td>
                </tr>
        <?php }
        }elseif ($whichpopup == 'projectplanCreated') {
            if (!empty($deptProArr)) {
                $i = 1;
                foreach ($deptProArr as $deptData) { 
                    $deptData = (object)$deptData;
                    $tenderData = getTenderUpdatedCallByProjectId($deptData->p_id);
                    $tenderdetailscallsatus ='-';
                        if(!empty($tenderData)){
                            $tenderdetailscallsatus = (isset($tenderData->cntCall))?$tenderData->cntCall."<br>":'';
                            if(isset($tenderData->callStatus) && $tenderData->callStatus==1){
                                $tenderdetailscallsatus .= 'Successful';
                            }elseif(isset($tenderData->callStatus) && $tenderData->callStatus==2){
                                $tenderdetailscallsatus .= 'In Progress';
                            }elseif(isset($tenderData->callStatus) && $tenderData->callStatus==0){
                                $tenderdetailscallsatus .= 'Failed';
                            }
                        }
                    ?>
                        <tr>
                            <td><?= $i; ?></td>
                            <td><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($deptData->p_id) ) ?>"
                                    target="_blank"
                                    onclick="setProjectAndRunFunctions(<?= $deptData->p_id; ?>);">
                                    <?= $deptData->project_title; ?>
                                </a>
                            </td>
                             <?php $districtNames = '';
                            $getDistrictIDS = (!empty($deptData->project_districts_id) && $deptData->project_districts_id!='')?explode(",",$deptData->project_districts_id):[];
                            if(!empty($getDistrictIDS) && count($getDistrictIDS) > 0){
                                foreach($getDistrictIDS as $dkey=>$district){
                                    if($dkey==0){
                                        $districtNames .=getDistrictName($district);
                                    }else{
                                        $districtNames .=", ".getDistrictName($district);
                                    }
                                }
                            }?>
                            <td><?=$districtNames?></td><!-- district Name-->
                            <td><?=getcategoryNameById($deptData->project_category_id)?></td>
                            <td><?= getAgencyNameById($deptData->project_department_id); ?></td><!-- Category Name-->
                            <td><?= getAgencyNameById($deptData->executing_agency_id);?></td><!-- Department Name-->
                            <td><?=getBudgetHeadsCommaSalarated($deptData->budget_type)?></td><!-- budget heads Name-->
                            <td><?=$tenderdetailscallsatus?></td><!-- Tender status-->

                            <td><?=(isset($tenderData->technical_evaluation) && $tenderData->technical_evaluation==1 && $tenderData->technical_evaluation_date!=''  && $tenderData->technical_evaluation_date!='1970-01-01')?date('d-m-Y',strtotime($tenderData->technical_evaluation_date)).'<br>'.getDaysBetween2Dates($tenderData->technical_evaluation_date, date('Y-m-d'))." Days":'-'?></td>

                            <td><?=(isset($tenderData->financial_evaluation) && $tenderData->financial_evaluation==1 && $tenderData->financial_evaluation_date!=''  && $tenderData->financial_evaluation_date!='1970-01-01')?date('d-m-Y',strtotime($tenderData->financial_evaluation_date)).'<br>'.getDaysBetween2Dates($tenderData->financial_evaluation_date, date('Y-m-d')).' Days':'-'?></td>

                            <td><?=(isset($tenderData->financial_sanction) && $tenderData->financial_sanction==1 && $tenderData->financial_sanction_date!=''  && $tenderData->financial_sanction_date!='1970-01-01')?date('d-m-Y',strtotime($tenderData->financial_sanction_date)).'<br>'.getDaysBetween2Dates($tenderData->financial_sanction_date, date('Y-m-d')).' Days':'-'?></td>

                            <td><?=(isset($deptData->loi_issued) && $deptData->loi_issued==1 && $deptData->loi_date!=''  && $deptData->loi_date!='1970-01-01')?date('d-m-Y',strtotime($deptData->loi_date)).'<br>'.getDaysBetween2Dates($deptData->loi_date, date('Y-m-d')).' Days':'-'?></td> 
                            
                            <td><?=(isset($deptData->agreement_signed) && $deptData->agreement_signed==1 && $deptData->agreement_date!=''  && $deptData->agreement_date!='1970-01-01')?date('d-m-Y',strtotime($deptData->agreement_date)).'<br>'.getDaysBetween2Dates($deptData->agreement_date, date('Y-m-d')).' Days':'-'?></td>
                            
                            <td><?=(isset($deptData->work_order_issued) && $deptData->work_order_issued==1 && $deptData->work_order_issued_date!=''  && $deptData->work_order_issued_date!='1970-01-01')?date('d-m-Y',strtotime($deptData->work_order_issued_date)).'<br>'.getDaysBetween2Dates($deptData->work_order_issued_date, date('Y-m-d')).' Days':'-'?></td>

                            <td><?=(isset($deptData->implementation_start) && $deptData->implementation_start==1 )?'Yes':'No'?></td>
                            <td><?=(isset($deptData->physical_progress) && $deptData->physical_progress!='' && $deptData->physical_progress > 0 )?$deptData->physical_progress.'%':'0'?></td>
                        </tr>
                <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="4"> No data found</td>
                </tr>
        <?php }
        }elseif ($whichpopup == 'projectPlanPending') {
            if (!empty($deptProArr)) {
                $i = 1;
                foreach ($deptProArr as $deptData) {
                    $tenderData = getTenderUpdatedCallByProjectId($deptData->project_id);
                    $tenderdetailscallsatus ='-';
                        if(!empty($tenderData)){
                            $tenderdetailscallsatus = (isset($tenderData->cntCall))?$tenderData->cntCall."<br>":'';
                            if(isset($tenderData->callStatus) && $tenderData->callStatus==1){
                                $tenderdetailscallsatus .= 'Successful';
                            }elseif(isset($tenderData->callStatus) && $tenderData->callStatus==2){
                                $tenderdetailscallsatus .= 'In Progress';
                            }elseif(isset($tenderData->callStatus) && $tenderData->callStatus==0){
                                $tenderdetailscallsatus .= 'Failed';
                            }
                        }
                    ?>
                        <tr>
                            <td><?= $i; ?></td><!-- S.No.-->
                            <td><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($deptData->project_id) ) ?>"
                                    target="_blank"
                                    onclick="setProjectAndRunFunctions(<?= $deptData->project_id; ?>);">
                                    <?= $deptData->project_title; ?>
                                </a>
                            </td>
                             <?php $districtNames = '';
                            $getDistrictIDS = (!empty($deptData->project_districts_id) && $deptData->project_districts_id!='')?explode(",",$deptData->project_districts_id):[];
                            if(!empty($getDistrictIDS) && count($getDistrictIDS) > 0){
                                foreach($getDistrictIDS as $dkey=>$district){
                                    if($dkey==0){
                                        $districtNames .=getDistrictName($district);
                                    }else{
                                        $districtNames .=", ".getDistrictName($district);
                                    }
                                }
                            }?>
                            <td><?=$districtNames?></td><!-- district Name-->
                            <td><?=getcategoryNameById($deptData->project_category_id)?></td>
                            <td><?= getAgencyNameById($deptData->project_department_id); ?></td><!-- Category Name-->
                            <td><?= getAgencyNameById($deptData->executing_agency_id);?></td><!-- Department Name-->
                            <td><?=getBudgetHeadsCommaSalarated($deptData->budget_type)?></td>  <!-- budget heads Name-->
                            <td><?=$tenderdetailscallsatus?></td><!-- Tender status-->

                            <td><?=(isset($tenderData->technical_evaluation) && $tenderData->technical_evaluation==1 && $tenderData->technical_evaluation_date!=''  && $tenderData->technical_evaluation_date!='1970-01-01')?date('d-m-Y',strtotime($tenderData->technical_evaluation_date)).'<br>'.getDaysBetween2Dates($tenderData->technical_evaluation_date, date('Y-m-d')).' Days':'-'?></td>

                            <td><?=(isset($tenderData->financial_evaluation) && $tenderData->financial_evaluation==1 && $tenderData->financial_evaluation_date!=''  && $tenderData->financial_evaluation_date!='1970-01-01')?date('d-m-Y',strtotime($tenderData->financial_evaluation_date)).'<br>'.getDaysBetween2Dates($tenderData->financial_evaluation_date, date('Y-m-d')).' Days':'-'?></td>

                            <td><?=(isset($tenderData->financial_sanction) && $tenderData->financial_sanction==1 && $tenderData->financial_sanction_date!=''  && $tenderData->financial_sanction_date!='1970-01-01')?date('d-m-Y',strtotime($tenderData->financial_sanction_date)).'<br>'.getDaysBetween2Dates($tenderData->financial_sanction_date, date('Y-m-d')).' Days':'-'?></td>

                            <td><?=(isset($deptData->loi_issued) && $deptData->loi_issued==1 && $deptData->loi_date!=''  && $deptData->loi_date!='1970-01-01')?date('d-m-Y',strtotime($deptData->loi_date)).'<br>'.getDaysBetween2Dates($deptData->loi_date, date('Y-m-d')).' Days':'-'?></td> 
                            
                            <td><?=(isset($deptData->agreement_signed) && $deptData->agreement_signed==1 && $deptData->agreement_date!=''  && $deptData->agreement_date!='1970-01-01')?date('d-m-Y',strtotime($deptData->agreement_date)).'<br>'.getDaysBetween2Dates($deptData->agreement_date, date('Y-m-d')).' Days':'-'?></td>
                            
                            <td><?=(isset($deptData->work_order_issued) && $deptData->work_order_issued==1 && $deptData->work_order_issued_date!=''  && $deptData->work_order_issued_date!='1970-01-01')?date('d-m-Y',strtotime($deptData->work_order_issued_date)).'<br>'.getDaysBetween2Dates($deptData->work_order_issued_date, date('Y-m-d')).' Days':'-'?></td>

                            <td><?=(isset($deptData->implementation_start) && $deptData->implementation_start==1 )?'Yes':'No'?></td>

                            <td><?=(isset($deptData->physical_progress) && $deptData->physical_progress!='' && $deptData->physical_progress > 0 )?$deptData->physical_progress.'%':'0'?></td>
                            

                            
                        </tr>
                <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="4"> No data found</td>
                </tr>
        <?php }
        } ?>
    </tbody>
</table>
</div>