<div class="grid-view-tbl table-responsive mobile-table-view">
    <table class="table table-hover table-bordered  PopupTableProjectApproval" id="PopupTableProjectApprovalTbl">
    <thead>
        <?php if ($whichpopup == 'cs_committee_completed_cnt') { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>District</th>
                <th>Category</th>
                <th>Department Name</th>
                <th>Executing Agency Name</th>
                <th>CS Committee Approval Status</th>
                <th>CS Committee Approval date</th>
                <th>CS Committee Approval Amount (in Cr.)</th>
                
                
            </tr>
        <?php } ?>

        <?php if ($whichpopup == 'cs_committee_pending_cnt') { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>District</th>
                <th>Category</th>
                <th>Department Name</th>
                <th>Executing Agency Name</th>
                <th>Critical Project</th>
                <th>Project Priority</th>
                <th>CS Committee Approval Status</th>
            </tr>
        <?php } ?>

        <?php if ($whichpopup == 'cs_committee_not_required_cnt' || $whichpopup =='cs_committee_not_updated_cnt') { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>District</th>
                <th>Category</th>
                <th>Department Name</th>
                <th>Executing Agency Name</th>
                <th>Critical Project</th>
                <th>Project Priority</th>
                <th>SFC/EFC/PSC Approval Status</th>
            </tr>
        <?php } ?>

        <?php if ($whichpopup == 'mantri_completed_cnt') { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>District</th>
                <th>Category</th>
                <th>Department Name</th>
                <th>Executing Agency Name</th>
                <th>CS Committee Approval Status</th>
                <th>CS Committee Approval date</th>
                <th>Days Since CS Committee Approval</th>
                <th>CS Committee Approval Amount (in Cr.)</th>
                <th>Mantri Parishad Approval Status</th>
                <th>Mantri Parishad Approval date</th>
                <th>Days Since Mantri Parishad Approval</th>
                <th>Mantri Parishad Approval Amount (in Cr.)</th>
                
            </tr>
        <?php } ?>
        <?php if ($whichpopup == 'mantri_pending_cnt') { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>District</th>
                <th>Category</th>
                <th>Department Name</th>
                <th>Executing Agency Name</th>
                <th>Critical Project</th>
                <th>Project Priority</th>
                <th>CS Committee Approval Status</th>
                <th>CS Committee Approval date</th>
                <th>Days Since CS Committee Approval</th>
                <th>SFC/EFC/PSC Approval Status</th>
                <th>CS Committee Approval Amount (in Cr.)</th>
                <th>Mantri Parishad Approval Status</th>
                
            </tr>
        <?php } ?>
        <?php if ($whichpopup == 'mantri_not_required_cnt' || $whichpopup == 'mantri_not_updated_cnt') { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>District</th>
                <th>Category</th>
                <th>Department Name</th>
                <th>Executing Agency Name</th>
                <th>Critical Project</th>
                <th>Project Priority</th>
                <th>SFC/EFC/PSC Approval Status</th>
                <th>SFC/EFC/PSC Approval Date</th>
                <th>Days Since SFC/EFC/PSC Approval</th>
               
            </tr>
        <?php } ?>
        <!-- sfc/efc/psc status -->
         <?php if ($whichpopup == 'sfc_efc_psc_completed_cnt') { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>District</th>
                <th>Category</th>
                <th>Department Name</th>
                <th>Executing Agency Name</th>
                <th>SFC/EFC/PSC Type</th>
                <th>Application Date</th>
                <th>SFC/EFC/PSC Approval  Date</th>
                <th>Days Since SFC/EFC/PSC Approval</th>
                <th>Status</th>
               
            </tr>
        <?php } ?>
        <?php if ($whichpopup == 'sfc_efc_psc_pending_cnt') { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>District</th>
                <th>Category</th>
                <th>Department Name</th>
                <th>Executing Agency Name</th>
                <th>SFC/EFC/PSC Type</th>
                <th>Application Date</th>
                <th>Pending Days</th>
                <th>Status</th>
                
            </tr>
        <?php } ?>
        <?php if ($whichpopup == 'sfc_efc_psc_not_required_cnt'  || $whichpopup == 'sfc_efc_psc_not_updated_cnt') { ?>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>District</th>
                <th>Category</th>
                <th>Department Name</th>
                <th>Executing Agency Name</th>
                <th>SFC/EFC/PSC Type</th>
                <th>Application Date</th>
                <th>Pending Days</th>
                <th>Status</th>
                
            </tr>
        <?php } ?>

    </thead>
    <tbody>
        <?php if ($whichpopup == 'cs_committee_completed_cnt') {
            if (!empty($projectApprovalArr)) {
                $i = 1;
                foreach ($projectApprovalArr as $proAppData) { ?>
                    <tr>
                        <td><?= $i ?></td> 
                        <td>
                            <a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($proAppData->project_id)) ?>"
                                target="_blank"
                                onclick="setProjectAndRunFunctions(<?= $proAppData->project_id; ?>);">
                                <?= $proAppData->project_title; ?>
                            </a>
                        </td> <!-- Project Name -->
                       <?php $districtNames = '';
                            $getDistrictIDS = (!empty($proAppData->project_districts_id) && $proAppData->project_districts_id!='')?explode(",",$proAppData->project_districts_id):[];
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
                        <td><?= getcategoryNameById($proAppData->project_category_id) ?></td>

                        <td><?= $proAppData->agency_name ?></td> <!-- Department Name -->


                        <td><?= getAgencyNameById($proAppData->executing_agency_id) ?></td><!-- Executing Department Name-->
                        <td><?php if($proAppData->committee_approval==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}elseif($proAppData->committee_approval==2){echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";}elseif($proAppData->committee_approval==3){echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}else{echo '-';} ?>
                        </td>
                        <td>
                            <?= (!empty($proAppData->committee_approval_date))
                                ? date('d-m-Y', strtotime($proAppData->committee_approval_date))."<br>".getDaysBetween2Dates($proAppData->committee_approval_date, date('Y-m-d'))." Days": '-' ?>
                        </td><!-- CS Committee Approval date -->
                        <td><?= !empty($proAppData->cs_sanctioned_amount) ? number_format($proAppData->cs_sanctioned_amount / 10000000, 2) . ' Cr.' : '-'; ?>
                        </td><!-- CS Committee Approval Amount (in Cr.) -->
                        
                    </tr>
                <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="7" class="text-center">No Data Found</td>
                </tr>
        <?php
            }
        } ?>

        <?php if ($whichpopup == 'cs_committee_pending_cnt') {
            if (!empty($projectApprovalArr)) {
                $i = 1;
                foreach ($projectApprovalArr as $proAppData) { ?>
                    <tr>
                        <td><?= $i ?></td> <!-- S.No. -->
                        <td>
                            <a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($proAppData->project_id)) ?>"
                                target="_blank"
                                onclick="setProjectAndRunFunctions(<?= $proAppData->project_id; ?>);">
                                <?= $proAppData->project_title; ?>
                            </a>
                        </td> <!-- Project Name -->
                        <?php $districtNames = '';
                            $getDistrictIDS = (!empty($proAppData->project_districts_id) && $proAppData->project_districts_id!='')?explode(",",$proAppData->project_districts_id):[];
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
                        <td><?= getcategoryNameById($proAppData->project_category_id) ?></td>
                        <td><?= $proAppData->agency_name ?></td> <!-- Department Name -->
                        <td><?= getAgencyNameById($proAppData->executing_agency_id) ?></td><!-- Executing Department Name-->
                        <td><?=($proAppData->is_critical_project==1)?'Yes':'No'?></td>
                        <td><?php if($proAppData->project_priority==1){echo "High";}elseif($proAppData->project_priority==2){echo "Medium";}elseif($proAppData->project_priority==3){echo "Low";}else{echo "-";}?></td>
                        <td><?php if($proAppData->committee_approval==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}elseif($proAppData->committee_approval==2){echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";}elseif($proAppData->committee_approval==3){echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}else{echo '-';} ?></td><!-- CS Committee Approval Pending -->
                    </tr>
                <?php }
            } else { ?>
                <tr>
                    <td colspan="5" class="text-center">No Data Found</td>
                </tr>
        <?php
            }
        } ?>

        <?php if ($whichpopup == 'cs_committee_not_required_cnt' || $whichpopup =='cs_committee_not_updated_cnt') {
            if (!empty($projectApprovalArr)) {
                $i = 1;
                foreach ($projectApprovalArr as $proAppData) { ?>
                    <tr>
                        <td><?= $i ?></td> <!-- S.No. -->
                        <td>
                            <a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($proAppData->project_id)) ?>"
                                target="_blank"
                                onclick="setProjectAndRunFunctions(<?= $proAppData->project_id; ?>);">
                                <?= $proAppData->project_title; ?>
                            </a>
                        </td> <!-- Project Name -->
                        <?php $districtNames = '';
                            $getDistrictIDS = (!empty($proAppData->project_districts_id) && $proAppData->project_districts_id!='')?explode(",",$proAppData->project_districts_id):[];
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
                        <td><?= getcategoryNameById($proAppData->project_category_id) ?></td>
                        <td><?= $proAppData->agency_name ?></td> <!-- Department Name -->
                        <td><?= getAgencyNameById($proAppData->executing_agency_id) ?></td><!-- Executing Department Name-->
                        <td><?=($proAppData->is_critical_project==1)?'Yes':'No'?></td>
                        <td><?php if($proAppData->project_priority==1){echo "High";}elseif($proAppData->project_priority==2){echo "Medium";}elseif($proAppData->project_priority==3){echo "Low";}else{echo "-";}?></td>
                        <td>
                            <?php if($proAppData->sfc_efc_psc_approvals==1){
                                echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";
                                if($proAppData->efc_psc_approval_date!='' && $proAppData->efc_psc_approval_date!='1970-01-01'){
                                    echo '<br>'.date('d-m-Y',strtotime($proAppData->efc_psc_approval_date))."<br>".getDaysBetween2Dates($proAppData->efc_psc_approval_date, date('Y-m-d')).' Days';
                                }
                                }elseif($proAppData->sfc_efc_psc_approvals==2){
                                    echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";
                                    }elseif($proAppData->sfc_efc_psc_approvals==3){
                                        echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";
                                        }else{echo "-";}?>
                        </td>
                    </tr>
                <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="5" class="text-center">No Data Found</td>
                </tr>
        <?php
            }
        } ?>

        <?php if ($whichpopup == 'mantri_completed_cnt') {
            if (!empty($projectApprovalArr)) {
                $i = 1;
                foreach ($projectApprovalArr as $proAppData) { ?>
                    <tr>
                        <td><?= $i ?></td> 
                        <td>
                            <a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($proAppData->project_id)) ?>"
                                target="_blank"
                                onclick="setProjectAndRunFunctions(<?= $proAppData->project_id; ?>);">
                                <?= $proAppData->project_title; ?>
                            </a>
                        </td> <!-- Project Name -->
                       <?php $districtNames = '';
                            $getDistrictIDS = (!empty($proAppData->project_districts_id) && $proAppData->project_districts_id!='')?explode(",",$proAppData->project_districts_id):[];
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
                        <td><?= getcategoryNameById($proAppData->project_category_id) ?></td>

                        <td><?= $proAppData->agency_name ?></td> <!-- Department Name -->


                        <td><?= getAgencyNameById($proAppData->executing_agency_id) ?></td><!-- Executing Department Name-->
                        <td><?php if($proAppData->committee_approval==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}elseif($proAppData->committee_approval==2){echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";}elseif($proAppData->committee_approval==3){echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}else{echo '-';} ?>
                        </td>
                        <td>
                            <?= (!empty($proAppData->committee_approval_date) && $proAppData->committee_approval_date!='1970-01-01')
                                ? date('d-m-Y', strtotime($proAppData->committee_approval_date))
                                : '-' ?>
                        </td><!-- CS Committee Approval date -->
                        <td>
                            <?= (!empty($proAppData->committee_approval_date) && $proAppData->committee_approval_date!='1970-01-01')
                                ? getDaysBetween2Dates($proAppData->committee_approval_date, date('Y-m-d'))." Days" : '-' ?>
                        </td>
                        <td><?= !empty($proAppData->cs_sanctioned_amount) ? number_format($proAppData->cs_sanctioned_amount / 10000000, 2) . ' Cr.' : '-'; ?>
                        </td><!-- CS Committee Approval Amount (in Cr.) -->

                        <td><?php if($proAppData->mantri_approval==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}elseif($proAppData->mantri_approval==2){echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";}elseif($proAppData->mantri_approval==3){echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}else{echo '-';} ?></td>
                        <td><?= (!empty($proAppData->mantri_approval_date) && $proAppData->mantri_approval_date!='1970-01-01')
                                ? date('d-m-Y', strtotime($proAppData->mantri_approval_date))
                                : '-' ?></td>

                        <td><?= (!empty($proAppData->mantri_approval_date) && $proAppData->mantri_approval_date!='1970-01-01')
                                ?getDaysBetween2Dates($proAppData->mantri_approval_date, date('Y-m-d'))." Days" : '-' ?>
                        </td>
                        <td><?= !empty($proAppData->mantri_sanctioned_amount) ? number_format($proAppData->mantri_sanctioned_amount / 10000000, 2) . ' Cr.' : '-'; ?></td>
                       

                    </tr>
                <?php
                    $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="7" class="text-center">No Data Found</td>
                </tr>
        <?php
            }
        }
        ?>

        <?php if ($whichpopup == 'mantri_pending_cnt') {
            if (!empty($projectApprovalArr)) {
                $i = 1;
                foreach ($projectApprovalArr as $proAppData) { ?>
                    <tr>
                        <td><?= $i ?></td> <!-- S.No. -->
                        <td>
                            <a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($proAppData->project_id)) ?>"
                                target="_blank"
                                onclick="setProjectAndRunFunctions(<?= $proAppData->project_id; ?>);">
                                <?= $proAppData->project_title; ?>
                            </a>
                        </td> <!-- Project Name -->
                        <?php $districtNames = '';
                            $getDistrictIDS = (!empty($proAppData->project_districts_id) && $proAppData->project_districts_id!='')?explode(",",$proAppData->project_districts_id):[];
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
                        <td><?= getcategoryNameById($proAppData->project_category_id) ?></td>
                        <td><?= $proAppData->agency_name ?></td> <!-- Department Name -->
                        <td><?= getAgencyNameById($proAppData->executing_agency_id) ?></td><!-- Executing Department Name-->
                        <td><?=($proAppData->is_critical_project==1)?'Yes':'No'?></td>
                        <td><?php if($proAppData->project_priority==1){echo "High";}elseif($proAppData->project_priority==2){echo "Medium";}elseif($proAppData->project_priority==3){echo "Low";}else{echo "-";}?></td>
                        <td><?php if($proAppData->committee_approval==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}elseif($proAppData->committee_approval==2){echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";}elseif($proAppData->committee_approval==3){echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}else{echo '-';} ?>
                        </td>
                        <td>
                            <?= (!empty($proAppData->committee_approval_date) && $proAppData->committee_approval_date!='1970-01-01')
                                ? date('d-m-Y', strtotime($proAppData->committee_approval_date))
                                : '-' ?>
                        </td><!-- CS Committee Approval date -->
                        <td>
                            <?= (!empty($proAppData->committee_approval_date) && $proAppData->committee_approval_date!='1970-01-01')
                                ? getDaysBetween2Dates($proAppData->committee_approval_date, date('Y-m-d'))." Days" : '-' ?>
                        </td>
                        <td><?php if($proAppData->sfc_efc_psc_approvals==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}elseif($proAppData->sfc_efc_psc_approvals==2){echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";}elseif($proAppData->sfc_efc_psc_approvals==3){echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}else{echo "-";}?></td>
                        <td><?= !empty($proAppData->cs_sanctioned_amount) ? number_format($proAppData->cs_sanctioned_amount / 10000000, 2) . ' Cr.' : '-'; ?>
                        </td>
                        <td><?php if($proAppData->mantri_approval==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}elseif($proAppData->mantri_approval==2){echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";}elseif($proAppData->mantri_approval==3){echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}else{echo '-';} ?></td>
                        

                    </tr>
                <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="5" class="text-center">No Data Found</td>
                </tr>
        <?php
            }
        } ?>

        <?php if ($whichpopup == 'mantri_not_required_cnt'  || $whichpopup == 'mantri_not_updated_cnt') {
            if (!empty($projectApprovalArr)) {
                $i = 1;
                foreach ($projectApprovalArr as $proAppData) { ?>
                    <tr>
                        <td><?= $i ?></td> <!-- S.No. -->
                        <td>
                            <a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($proAppData->project_id)) ?>"
                                target="_blank"
                                onclick="setProjectAndRunFunctions(<?= $proAppData->project_id; ?>);">
                                <?= $proAppData->project_title; ?>
                            </a>
                        </td> <!-- Project Name -->
                        <?php $districtNames = '';
                            $getDistrictIDS = (!empty($proAppData->project_districts_id) && $proAppData->project_districts_id!='')?explode(",",$proAppData->project_districts_id):[];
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
                        <td><?= getcategoryNameById($proAppData->project_category_id) ?></td>
                        <td><?= $proAppData->agency_name ?></td> <!-- Department Name -->
                        <td><?= getAgencyNameById($proAppData->executing_agency_id) ?></td><!-- Executing Department Name-->
                        <td><?=($proAppData->is_critical_project==1)?'Yes':'No'?></td>
                        <td><?php if($proAppData->project_priority==1){echo "High";}elseif($proAppData->project_priority==2){echo "Medium";}elseif($proAppData->project_priority==3){echo "Low";}else{echo "-";}?></td>
                        
                        <td>
                            <?php if($proAppData->sfc_efc_psc_approvals==1){
                                echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";
                                }elseif($proAppData->sfc_efc_psc_approvals==2){
                                    echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";
                                    }elseif($proAppData->sfc_efc_psc_approvals==3){
                                        echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";
                                        }else{echo "-";}?></td>
                        
                        <td><?php if($proAppData->sfc_efc_psc_approvals==1 && $proAppData->efc_psc_approval_date!='' && $proAppData->efc_psc_approval_date!='1970-01-01'){
                                echo date('d-m-Y',strtotime($proAppData->efc_psc_approval_date))." Days";
                                }else{echo '-';}?></td>

                        <td><?php if($proAppData->sfc_efc_psc_approvals==1 && $proAppData->efc_psc_approval_date!='' && $proAppData->efc_psc_approval_date!='1970-01-01'){
                                echo getDaysBetween2Dates($proAppData->efc_psc_approval_date, date('Y-m-d'))." Days";
                                }elseif($proAppData->sfc_efc_psc_approvals==2 && $proAppData->efc_psc_pending_date!='' && $proAppData->efc_psc_pending_date!='1970-01-01'){
                                    echo getDaysBetween2Dates($proAppData->efc_psc_pending_date, date('Y-m-d'))." Days";
                                    }else{echo '-';}?>
                                    </td>
                    </tr>
                <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="5" class="text-center">No Data Found</td>
                </tr>
        <?php
            }
        } ?>



<!-- sfc/efc/psc status -->
        <?php if ($whichpopup == 'sfc_efc_psc_completed_cnt') {
            if (!empty($projectApprovalArr)) {
                $i = 1;
                foreach ($projectApprovalArr as $proAppData) {  ?>
                    <tr>
                        <td><?= $i ?></td> 
                        <td>
                            <a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($proAppData->project_id)) ?>"
                                target="_blank"
                                onclick="setProjectAndRunFunctions(<?= $proAppData->project_id; ?>);">
                                <?= $proAppData->project_title; ?>
                            </a>
                        </td> <!-- Project Name -->
                       <?php $districtNames = '';
                            $getDistrictIDS = (!empty($proAppData->project_districts_id) && $proAppData->project_districts_id!='')?explode(",",$proAppData->project_districts_id):[];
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
                        <td><?= getcategoryNameById($proAppData->project_category_id) ?></td>

                        <td><?= $proAppData->agency_name ?></td> <!-- Department Name -->

                        <td><?= getAgencyNameById($proAppData->executing_agency_id) ?></td><!-- Executing Department Name-->

                        <td><?=$proAppData->sfc_efc_psc_type?></td>
                        <td>
                            <?= (!empty($proAppData->efc_psc_pending_date))
                                ? date('d-m-Y', strtotime($proAppData->efc_psc_pending_date))
                                : '-' ?>
                        </td><!-- CS Committee Approval date -->
                        <td><?= (!empty($proAppData->efc_psc_approval_date) && $proAppData->efc_psc_approval_date!=''  && $proAppData->efc_psc_approval_date!='1970-01-01')
                                ? date('d-m-Y', strtotime($proAppData->efc_psc_approval_date))
                                : '-' ?>
                        </td><!-- CS Committee Approval Amount (in Cr.) -->
                        <td><?= (!empty($proAppData->efc_psc_approval_date) && $proAppData->efc_psc_approval_date!=''  && $proAppData->efc_psc_approval_date!='1970-01-01')
                                ? getDaysBetween2Dates($proAppData->efc_psc_approval_date,date('Y-m-d'))." Days"
                                : '-' ?></td>

                        <td><?php if($proAppData->sfc_efc_psc_approvals==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}elseif($proAppData->sfc_efc_psc_approvals==2){echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";}elseif($proAppData->sfc_efc_psc_approvals==3){echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}else{echo '-';} ?></td>

                    </tr>
                <?php
                    $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="7" class="text-center">No Data Found</td>
                </tr>
        <?php
            }
        }
        ?>

        <?php if ($whichpopup == 'sfc_efc_psc_pending_cnt') {
            if (!empty($projectApprovalArr)) {
                $i = 1;
                foreach ($projectApprovalArr as $proAppData) { ?>
                     <tr>
                        <td><?= $i ?></td> 
                        <td>
                            <a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($proAppData->project_id)) ?>"
                                target="_blank"
                                onclick="setProjectAndRunFunctions(<?= $proAppData->project_id; ?>);">
                                <?= $proAppData->project_title; ?>
                            </a>
                        </td> <!-- Project Name -->
                       <?php $districtNames = '';
                            $getDistrictIDS = (!empty($proAppData->project_districts_id) && $proAppData->project_districts_id!='')?explode(",",$proAppData->project_districts_id):[];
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
                        <td><?= getcategoryNameById($proAppData->project_category_id) ?></td>

                        <td><?= $proAppData->agency_name ?></td> <!-- Department Name -->


                        <td><?= getAgencyNameById($proAppData->executing_agency_id) ?></td><!-- Executing Department Name-->

                        <td><?=$proAppData->sfc_efc_psc_type?></td>
                        <td>
                            <?= (!empty($proAppData->efc_psc_pending_date))
                                ? date('d-m-Y', strtotime($proAppData->efc_psc_pending_date))
                                : '-' ?>
                        </td><!-- CS Committee Approval date -->
                        <td><?= (!empty($proAppData->efc_psc_pending_date))
                                ? getDaysBetween2Dates($proAppData->efc_psc_pending_date, date('Y-m-d')): '-' ?>
                        </td><!-- CS Committee Approval Amount (in Cr.) -->

                        <td><?php if($proAppData->sfc_efc_psc_approvals==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}elseif($proAppData->sfc_efc_psc_approvals==2){echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";}elseif($proAppData->sfc_efc_psc_approvals==3){echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}else{echo '-';} ?></td>
                        
                      

                    </tr>
                <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="5" class="text-center">No Data Found</td>
                </tr>
        <?php
            }
        } ?>

        <?php if ($whichpopup == 'sfc_efc_psc_not_required_cnt' || $whichpopup == 'sfc_efc_psc_not_updated_cnt') {
            if (!empty($projectApprovalArr)) {
                $i = 1;
                foreach ($projectApprovalArr as $proAppData) { ?>
                    <tr>
                        <td><?= $i ?></td> 
                        <td>
                            <a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($proAppData->project_id)) ?>"
                                target="_blank"
                                onclick="setProjectAndRunFunctions(<?= $proAppData->project_id; ?>);">
                                <?= $proAppData->project_title; ?>
                            </a>
                        </td> <!-- Project Name -->
                       <?php $districtNames = '';
                            $getDistrictIDS = (!empty($proAppData->project_districts_id) && $proAppData->project_districts_id!='')?explode(",",$proAppData->project_districts_id):[];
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
                        <td><?= getcategoryNameById($proAppData->project_category_id) ?></td>

                        <td><?= $proAppData->agency_name ?></td> <!-- Department Name -->


                        <td><?= getAgencyNameById($proAppData->executing_agency_id) ?></td><!-- Executing Department Name-->

                        <td><?=$proAppData->sfc_efc_psc_type?></td>
                        <td>
                            <?= (!empty($proAppData->efc_psc_pending_date))
                                ? date('d-m-Y', strtotime($proAppData->efc_psc_pending_date))
                                : '-' ?>
                        </td><!-- CS Committee Approval date -->
                        <td><?= (!empty($proAppData->efc_psc_pending_date))
                                ? getDaysBetween2Dates($proAppData->efc_psc_pending_date, date('Y-m-d')): '-' ?>
                        </td><!-- CS Committee Approval Amount (in Cr.) -->

                        <td><?php if($proAppData->sfc_efc_psc_approvals==1){echo "<span class='badge badge-soft-success' style='color:green;'>Completed</span>";}elseif($proAppData->sfc_efc_psc_approvals==2){echo "<span class='badge badge-soft-danger' style='color:red;'>Pending</span>";}elseif($proAppData->sfc_efc_psc_approvals==3){echo "<span class='badge badge-soft-warning' style='color:organe;'>Not Required</span>";}else{echo '-';} ?></td>
                        
                       <!-- Summary -->

                    </tr>
                <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="5" class="text-center">No Data Found</td>
                </tr>
        <?php
            }
        } ?>
    </tbody>
</table>
</div>