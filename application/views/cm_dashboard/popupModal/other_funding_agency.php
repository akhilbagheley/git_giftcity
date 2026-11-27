<div class="grid-view-tbl table-responsive mobile-table-view">
    <table class="table table-hover table-bordered PopupTableBasicDetails" id="PopupTableBasicDetailsTbl">
    <thead>
        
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
    </thead>
    <tbody>
       
            <?php    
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
                        <td><a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($deptData->project_id)) ?>"
                                target="_blank"
                                onclick="setProjectAndRunFunctions(<?= $deptData->project_id; ?>);">
                                <?= $deptData->project_title; ?>
                            </a> </td><!-- Project Category Name-->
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
                    <td> No data found</td>
                    <td> </td>
                    <td> </td>
                    <td> </td>
                    <td> </td>
                    <td> </td>
                    <td> </td>
                    <td> </td>
                    <td> </td>
                    <td> </td>
                    <td> </td>
                    <td> </td>
                    <td> </td>
                    <td> </td>
                    <td> </td>
                    <td> </td>
                    <td> </td>
                    <td> </td>
                    <td> </td>
                    <td> </td>
                    <td> </td>
                </tr>
            <?php }  ?>
    </tbody>
</table>
</div>