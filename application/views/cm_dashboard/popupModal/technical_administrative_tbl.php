 
<div class="grid-view-tbl table-responsive mobile-table-view">
<table class="table table-hover table-bordered PopupTableTechnicalAdministrative" id="PopupTableTechnicalAdministrativeTbl">
    <thead>
        <?php if (isset($whichpopup) && ($whichpopup == 'technical_sanction_completed' || $whichpopup == 'technical_sanction_pending' || $whichpopup == 'technical_sanction_not_required' || $whichpopup == 'technical_sanction_not_updated' || $whichpopup=='technical_sanction_pending_dpr')) { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>District</th>
                <th>Category</th>
                <th>Department Name</th>
                <th>Executing Agency Name</th>
                <?php if($whichpopup == 'technical_sanction_completed'){?>
                    <th>Budget Type </th>
                    <th>Sanctioned Cost</th>
                    <th>DPR Completion Date </th>
                    <th>Technical Sanction</th>
                    <th>Technical Sanction Date</th>
                    <th>Dasy Since Technical Sanction</th>
                    <th>Technical Sanction Cost</th>
                <?php }?>
                <?php if($whichpopup == 'technical_sanction_pending'){?>
                    <th>DPR Completion Date </th>
                    <th>Days Pending</th>
                    <th>Technical Sanction</th>
                <?php }?>
                <?php if($whichpopup == 'technical_sanction_not_required'  || $whichpopup == 'technical_sanction_not_updated' || $whichpopup=='technical_sanction_pending_dpr'){?>
                    <th>Technical Sanction</th>
                    <th>Technical Sanction Cost</th>
                <?php }?>
                <th>Tender Status</th>
                <th>Physical Progress</th>
            </tr>
        <?php } ?>
        <?php if (isset($whichpopup) && ($whichpopup == 'administrative_sanction_completed' || $whichpopup == 'administrative_sanction_pending' || $whichpopup == 'administrative_sanction_no_required' || $whichpopup == 'administrative_sanction_not_updated')) { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>District</th>
                <th>Category</th>
                <th>Department Name</th>
                <th>Executing Agency Name</th>
                <th>Budget Type</th>
                <th>Sanctioned Cost</th>
                <?php if($whichpopup == 'administrative_sanction_completed'){?>
                    <th>DPR Completion Date</th>
                    <th>Technical Sanction</th>
                    <th>Technical Sanction Date</th>
                    <th>Dasy Since Technical Sanction</th>
                    <th>Technical Sanction Cost (In CR.)</th>
                    <th>Administrative Sanction</th>
                    <th>Administrative Sanction Date</th>
                    <th>Dasy Since Administrative Sanction</th>
                    <th>AA Sanction Amount (In Cr)</th>
                <?php }?>
                <?php if($whichpopup == 'administrative_sanction_pending'){?>
                    <th>DPR Completion Date  </th>
                    <th>Technical Sanction</th>
                    <th>Technical Sanction Cost (In CR.)</th>
                    <th>Technical Sanction Date</th>
                    <th>Days Pending</th>
                <?php }?>
                <?php if($whichpopup == 'administrative_sanction_no_required' || $whichpopup == 'administrative_sanction_not_updated'){?>
                    <th>Administrative Sanction</th>
                <?php }?>
                <th>Tender Status</th>
                <th>Physical Progress % </th>
            </tr>
        <?php } ?>
    </thead>
    <tbody>
        <?php if (isset($whichpopup) && ($whichpopup == 'technical_sanction_completed' || $whichpopup == 'technical_sanction_pending' || $whichpopup == 'technical_sanction_not_required'  || $whichpopup == 'technical_sanction_not_updated' || $whichpopup=='technical_sanction_pending_dpr')) {
            if (!empty($technicalAdministrativeApprovalArr)) {
                $i = 1;
                foreach ($technicalAdministrativeApprovalArr as $deptData) { 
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
                        <td><?= $i ?></td> 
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
                        <td><?= $deptData->agency_name ?></td> <!-- Department Name -->
                        <td><?= getAgencyNameById($deptData->executing_agency_id) ?></td><!-- Executing Department Name-->
                        <?php if($whichpopup == 'technical_sanction_completed'){?>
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
                             <td>
                                <?=(isset($deptData->pro_completion_date) && $deptData->pro_completion_date!='')?date('d-m-Y',strtotime($deptData->pro_completion_date)):'-'?>
                            </td>
                            <td>
                                <?php if (isset($deptData->technical_sanction) && $deptData->technical_sanction == 1) { ?>
                                    <span class="badge badge-soft-success" style="color:green;" >Completed</span>
                                <?php } elseif (isset($deptData->technical_sanction) && $deptData->technical_sanction == 2) { ?>
                                    <span class="badge badge-soft-danger" style="color:red;">Pending</span>
                                <?php } elseif (isset($deptData->technical_sanction) && $deptData->technical_sanction == 3) { ?>
                                    <span class="badge badge-soft-warning" style="color:organe;">No Required</span>
                                <?php } ?>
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
                            <td><?=(isset($deptData->technical_sanction_amount) && $deptData->technical_sanction_amount > 0)? number_format($deptData->technical_sanction_amount / 10000000, 2).' Cr.':''?></td>
                        <?php }?>
                <?php if($whichpopup == 'technical_sanction_pending'){?>
                    <td>
                        <?=(isset($deptData->pro_completion_date) && $deptData->pro_completion_date!='')?date('d-m-Y', strtotime($deptData->pro_completion_date)):'-';?>
                    </td>
                    <td style="color:red;">
                            <?php if(isset($deptData->pro_completion_date) && !empty($deptData->pro_completion_date) && $deptData->pro_completion_date!=''){
                            echo getDaysBetween2Dates(date('d-m-Y',strtotime($deptData->pro_completion_date)), date('Y-m-d'));
                            }?>
                        </td>
                    <td>
                        <?php if (isset($deptData->technical_sanction) && $deptData->technical_sanction == 1) { ?>
                            <span class="badge badge-soft-success" style="color:green;" >Completed</span>
                        <?php } elseif (isset($deptData->technical_sanction) && $deptData->technical_sanction == 2) { ?>
                            <span class="badge badge-soft-danger" style="color:red;">Pending</span>
                        <?php } elseif (isset($deptData->technical_sanction) && $deptData->technical_sanction == 3) { ?>
                            <span class="badge badge-soft-warning" style="color:organe;">No Required</span>
                        <?php } ?>
                    </td>
                <?php }?>
                <?php if($whichpopup == 'technical_sanction_not_required'  || $whichpopup == 'technical_sanction_not_updated' || $whichpopup=='technical_sanction_pending_dpr'){?>
                    <td><?php if (isset($deptData->technical_sanction) && $deptData->technical_sanction == 1) { ?>
                            <span class="badge badge-soft-success" style="color:green;" >Completed</span>
                        <?php } elseif (isset($deptData->technical_sanction) && $deptData->technical_sanction == 2) { ?>
                            <span class="badge badge-soft-danger" style="color:red;">Pending</span>
                        <?php } elseif (isset($deptData->technical_sanction) && $deptData->technical_sanction == 3) { ?>
                            <span class="badge badge-soft-warning" style="color:organe;">No Required</span>
                        <?php } ?></td>
                     <td><?=(isset($deptData->technical_sanction_amount) && $deptData->technical_sanction_amount > 0)? number_format($deptData->technical_sanction_amount / 10000000, 2).' Cr.':''?></td>
                <?php }?>
                <td><?=$tenderdetailscallsatus?></td>
                <td><?=($deptData->physical_progress > 0)?$deptData->physical_progress.'%':'0'?></td>
                    </tr>
                <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="6"> No data found</td>
                </tr>
            <?php } ?>
        <?php } ?>
        <?php if (isset($whichpopup) && ($whichpopup == 'administrative_sanction_completed' || $whichpopup == 'administrative_sanction_pending' || $whichpopup == 'administrative_sanction_no_required'|| $whichpopup == 'administrative_sanction_not_updated')) {
            if (!empty($technicalAdministrativeApprovalArr)) {
                $i = 1;
                foreach ($technicalAdministrativeApprovalArr as $deptData) {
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
                        <td><?= $i ?></td> 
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
                        <td><?= $deptData->agency_name ?></td> <!-- Department Name -->
                        <td><?= getAgencyNameById($deptData->executing_agency_id) ?></td><!-- Executing Department Name-->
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
                         <?php if($whichpopup == 'administrative_sanction_completed'){?>
                            <td><?=(isset($deptData->pro_completion_date) && $deptData->pro_completion_date!='')?date('d-m-Y',strtotime($deptData->pro_completion_date)):'-'?></td>
                            <td>
                                <?php if (isset($deptData->technical_sanction) && $deptData->technical_sanction == 1) { ?>
                                    <span class="badge badge-soft-success" style="color:green;" >Completed</span>
                                <?php } elseif (isset($deptData->technical_sanction) && $deptData->technical_sanction == 2) { ?>
                                    <span class="badge badge-soft-danger" style="color:red;">Pending</span>
                                <?php } elseif (isset($deptData->technical_sanction) && $deptData->technical_sanction == 3) { ?>
                                    <span class="badge badge-soft-warning" style="color:organe;">No Required</span>
                                <?php } ?>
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
                             <td><?=(isset($deptData->technical_sanction_amount) && $deptData->technical_sanction_amount > 0)? number_format($deptData->technical_sanction_amount / 10000000, 2).' Cr.':''?></td>
                            <td>
                                <?php if (isset($deptData->administrative_sanction) && $deptData->administrative_sanction == 1) { ?>
                                    <span class="badge badge-soft-success" style="color:green;">Completed</span>
                                <?php } elseif (isset($deptData->administrative_sanction) && $deptData->administrative_sanction == 2) { ?>
                                    <span class="badge badge-soft-danger" style="color:red;">Pending</span>
                                <?php } elseif (isset($deptData->administrative_sanction) && $deptData->administrative_sanction == 3) { ?>
                                    <span class="badge badge-soft-warning"  style="color:orange;">No Required</span>
                                <?php } ?>
                            </td>
                            <td><?php if($deptData->administrative_sanction==1 && $deptData->administrative_sanction_date!='' && $deptData->administrative_sanction_date!='1970-01-01' ){
                                echo date('d-m-Y',strtotime($deptData->administrative_sanction_date));
                                }else{echo "-";}?>
                            </td>
                            <td>
                                <?php if($deptData->administrative_sanction==1 && $deptData->administrative_sanction_date!='' && $deptData->administrative_sanction_date!='1970-01-01' ){
                                echo getDaysBetween2Dates($deptData->administrative_sanction_date, date('Y-m-d')).' Days';
                                }else{echo "-";}?>
                            </td>
                            
                            <td><?=(isset($deptData->administrative_sanction_amount) && $deptData->administrative_sanction_amount > 0)? number_format($deptData->administrative_sanction_amount / 10000000, 2).' Cr.':''?></td>
                        <?php } ?>
                        <?php if($whichpopup == 'administrative_sanction_pending'){?>
                            <td><?=(isset($deptData->pro_completion_date) && $deptData->pro_completion_date!='')?date('d-m-Y',strtotime($deptData->pro_completion_date)):'-'?></td>
                            <td><?php if (isset($deptData->technical_sanction) && $deptData->technical_sanction == 1) { ?>
                                    <span class="badge badge-soft-success" style="color:green;" >Completed</span>
                                <?php } elseif (isset($deptData->technical_sanction) && $deptData->technical_sanction == 2) { ?>
                                    <span class="badge badge-soft-danger" style="color:red;">Pending</span>
                                <?php } elseif (isset($deptData->technical_sanction) && $deptData->technical_sanction == 3) { ?>
                                    <span class="badge badge-soft-warning" style="color:organe;">No Required</span>
                                <?php } ?></td>
                             <td><?=(isset($deptData->technical_sanction_amount) && $deptData->technical_sanction_amount > 0)? number_format($deptData->technical_sanction_amount / 10000000, 2).' Cr.':''?></td>
                            <td><?= (isset($deptData->technical_sanction_date) && $deptData->technical_sanction_date!='' && $deptData->technical_sanction_date!='-')?date('d-m-Y',strtotime($deptData->technical_sanction_date)):''?>
                        </td>
                        <td style="color:red;">
                            <?php if(isset($deptData->technical_sanction_date) && !empty($deptData->technical_sanction_date) && $deptData->technical_sanction_date!=''){
                           echo getDaysBetween2Dates(date('d-m-Y',strtotime($deptData->technical_sanction_date)), date('Y-m-d'));
                             }?>
                        </td>
                        <?php } ?>
                        <?php if($whichpopup == 'administrative_sanction_no_required' || $whichpopup == 'administrative_sanction_not_updated'){?>
                        <td>
                            <?php if (isset($deptData->administrative_sanction) && $deptData->administrative_sanction == 1) { ?>
                                <span class="badge badge-soft-success" style="color:green;">Completed</span>
                            <?php } elseif (isset($deptData->administrative_sanction) && $deptData->administrative_sanction == 2) { ?>
                                <span class="badge badge-soft-danger" style="color:red;">Pending</span>
                            <?php } elseif (isset($deptData->administrative_sanction) && $deptData->administrative_sanction == 3) { ?>
                                <span class="badge badge-soft-warning"  style="color:orange;">No Required</span>
                            <?php } ?>
                        </td>
                        <?php }?>
                        <td><?=$tenderdetailscallsatus?></td>
                        <td><?=($deptData->physical_progress > 0)?$deptData->physical_progress.'%':'0'?></td>
                    </tr>
                <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="6"> No data found</td>
                </tr>
            <?php } ?>
        <?php } ?>
    </tbody>
</table>
</div>