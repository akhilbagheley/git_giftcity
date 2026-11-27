<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Daily Status Report Summary</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
   <!-- DataTables CSS -->
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>
   


<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main>
     <div class="container-fluid mt-3"> 
        <div class="">
            <div class="table-responsive mb-0">
                <a href="<?=base_url('Dashboard/exportPDFdailyStatusReportSummery')?>" target="_blank" class="btn-primary mt-2 mb-2" id="ExportPdfProjectSummaryReport">Export pdf</a>

                <table id="agency" class="datatable table table-striped table-bordered task_table_list">
                    <thead>
                        <tr>
                            <th width="6%" class="text-center">S.no.</th>
                            <th>District Name(s)</th>
                            <th class="text-left" width="20%">Department Name</th>
                            <th class="text-left" width="20%">Agency Name</th>
                            <th width="">Project Name</th>

                            <th width="">Fund Type</th>
                            <th width="">Divisional Committee Approval </th>
                            <th width="">CS Committee Approval </th>
                            <th width="">Mantri Parishad Approval</th>
                            <th width="">DPR</th>

                            <th width="">SFC/EFC/PSC Approvals</th>

                            <th width="">Tender</th>
                            <th width="">WO Date/ LOI / Agreement date</th>

                            <th width="">Is Project Plan Created?</th>
                            
                            <th width="">Actual Physical Progress</th>
                            <th width="">Expected Physical Progress</th>
                            <th width="">Planned End Date</th>
                            <th width="">Expected End Date</th>
                            <th width="">Lastest Remark</th>
                            <th width="">Nodal Officer</th>
                            
                        </tr>
                    </thead>
                    <tbody id="ajax_list">
                        <?php if (isset($dataList) && !empty($dataList)) {
                        $i = 1;
                        foreach ($dataList as $user) { ?>
                            <tr class="text-left ">
                                <td class="text-center"><?= $i ?> </td>
                                <?php $user->districtNames = '';
                                $getDistrictIDS = (!empty($user->project_districts_id) && $user->project_districts_id!='')?explode(",",$user->project_districts_id):[];
                                if(!empty($getDistrictIDS) && count($getDistrictIDS) > 0){
                                    foreach($getDistrictIDS as $dkey=>$district){
                                        if($dkey==0){
                                            $user->districtNames .=getDistrictName($district);
                                        }else{
                                            $user->districtNames .=", ".getDistrictName($district);
                                        }
                                    }
                                } ?>
                                <td class="text-left"><?=$user->districtNames?> </td>
                                <td class="text-left"><?= getAgencyNameById($user->project_department_id); ?></td>
                                <td class="text-left"><?= $user->agency_name ?></td>
                                <td width="15%" class="text-center"><?= $user->project_title ?></td>

                                <td >
                                    <?php
                                    if(!empty($user->fundingData)){
                                        if(!empty($user->fundingData['department'])){
                                            foreach($user->fundingData['department'] as $fkey=>$fundDepart){
                                                if($fkey==0){
                                                echo $fundDepart['agency_name'].' ('.convertToReadableFormatData($fundDepart['dept_amount']).')';
                                                }else{
                                                    echo ',<br>'.$fundDepart['agency_name'].' ('.convertToReadableFormatData($fundDepart['dept_amount']).')';
                                                }
                                            }
                                        }
                                        if(!empty($user->fundingData['donor_agency'])){
                                            foreach($user->fundingData['donor_agency'] as $fkey=>$agencyDepart){
                                                if($fkey==0){
                                                echo $agencyDepart['agency_name'].' ('.convertToReadableFormatData($agencyDepart['agency_amount']).')';
                                                }else{
                                                    echo ',<br>'.$agencyDepart['agency_name'].' ('.convertToReadableFormatData($agencyDepart['agency_amount']).')';
                                                }
                                            }
                                        }
                                    } ?>

                                </td>

                                <td  class="<?= getApprovalClass($user->division_committee_approval); ?>">
                                    <?= cs_committee_approval($user->division_committee_approval); ?>

                                <?php if ($user->division_committee_approval == 1){ ?>
                                    <br>
                                    <small>
                                        <?php if (!empty($user->division_committee_approval_date)): ?>
                                            <?= date('d-m-Y', strtotime($user->division_committee_approval_date)) ?><br>
                                            <?= getDaysBetween2Dates($user->division_committee_approval_date, date('Y-m-d')); ?> Days 
                                        <?php else: ?>
                                            <span style="color:yellow;">Date Not Updated</span>
                                        <?php endif; ?>
                                        <br>
                                        <?php if (!empty($user->division_committee_sanctioned_amount)): ?>
                                            ₹ <?= convertToReadableFormatData($user->division_committee_sanctioned_amount) ?>
                                        <?php else: ?>
                                            <span style="color:yellow;">Amount Not Updated</span>
                                        <?php endif; ?>
                                        <!-- <br>
                                        <?php $remark = trim((string)($user->division_committee_completed_remark ?? '')); ?>
                                        <span class="remark-truncated" title="<?= htmlspecialchars($remark, ENT_QUOTES, 'UTF-8') ?>">
                                            <strong>Remark:</strong> <?= $remark ?: '-' ?>
                                        </span> -->
                                    </small>
                                <?php } ?>
                                <?php if ($user->division_committee_approval == 2){ ?>
                                        <br>
                                        <small>
                                            <?php 
                                            $remark = trim((string)($user->division_committee_pending_remark ?? '')); 
                                            $remarkText = $remark ?: '-';
                                            $extraClass = empty($remark) ? 'blink-remark' : '';
                                            ?>
                                            <span class="remark-truncated <?= $extraClass ?>" 
                                                title="<?= htmlspecialchars($remark, ENT_QUOTES, 'UTF-8') ?>">
                                                <strong>Remark:</strong> <?= $remarkText ?>
                                            </span>
                                        </small>
                                    <?php } ?>

                                <?php if ($user->division_committee_approval == 3){ ?>
                                    <br>
                                    <small>
                                        <?php 
                                        $remark = trim((string)($user->division_committee_not_required_remark ?? '')); 
                                        $remarkText = $remark ?: '-';
                                        $remarkColor = empty($remark) ? 'red' : 'inherit'; // blank hone par red
                                        ?>
                                        <span class="remark-truncated" 
                                            title="<?= htmlspecialchars($remark, ENT_QUOTES, 'UTF-8') ?>" 
                                            style="color:<?= $remarkColor ?>;">
                                            <strong>Remark:</strong> <?= $remarkText ?>
                                        </span>
                                    </small>
                                <?php } ?>
                                </td>

                                <td class="<?= getApprovalClass($user->committee_approval); ?>">
                                    <?= cs_committee_approval($user->committee_approval); ?>

                                <?php if ($user->committee_approval == 1){ ?>
                                    <br>
                                    <small>
                                        <?php if (!empty($user->committee_approval_date)): ?>
                                            <?= date('d-m-Y', strtotime($user->committee_approval_date)) ?><br>
                                            <?= getDaysBetween2Dates($user->committee_approval_date, date('Y-m-d')); ?> Days 
                                        <?php else: ?>
                                            <span style="color:yellow;">Date Not Updated</span>
                                        <?php endif; ?>
                                        <br>
                                        <?php if (!empty($user->cs_sanctioned_amount)): ?>
                                            ₹ <?= convertToReadableFormatData($user->cs_sanctioned_amount) ?>
                                        <?php else: ?>
                                            <span style="color:yellow;">Amount Not Updated</span>
                                        <?php endif; ?>
                                        <!-- <br>
                                        <?php $remark = trim((string)($user->committee_completed_remark ?? '')); ?>
                                        <span class="remark-truncated" title="<?= htmlspecialchars($remark, ENT_QUOTES, 'UTF-8') ?>">
                                            <strong>Remark:</strong> <?= $remark ?: '-' ?>
                                        </span> -->
                                    </small>
                                <?php } ?>

                                <?php if ($user->committee_approval == 2){ ?>
                                    <br>
                                    <small>
                                            <?php 
                                            $remark = trim((string)($user->committee_pending_remark ?? '')); 
                                            $remarkText = $remark ?: '-';
                                            $extraClass = empty($remark) ? 'blink-remark' : '';
                                            ?>
                                        <?php $remark = trim((string)($user->committee_pending_remark ?? '')); ?>
                                        <span class="remark-truncated <?= $extraClass ?>" title="<?= htmlspecialchars($remark, ENT_QUOTES, 'UTF-8') ?>">
                                            <strong>Remark:</strong> <?= $remark ?: '-' ?>
                                        </span>
                                    </small>
                                <?php } ?>

                                <?php if ($user->committee_approval == 3){ ?>
                                    <br>
                                    <small>
                                        <?php $remark = trim((string)($user->committee_not_required_remark ?? '')); ?>
                                        <span class="remark-truncated" 
                                            title="<?= htmlspecialchars($remark, ENT_QUOTES, 'UTF-8') ?>"
                                            style="<?= $remark === '' ? 'color:red;' : '' ?>">
                                            <strong>Remark:</strong> <?= $remark ?: '-' ?>
                                        </span>
                                    </small>
                                <?php } ?>
                                </td>
                                    
                                <td class="<?= getApprovalClass($user->mantri_approval); ?>">
                                
                                    <?= mantri_parishad_approval($user->mantri_approval); ?>

                                    <?php if ($user->mantri_approval == 1){ ?>
                                        <br>
                                        <small>
                                            <?php if (!empty($user->mantri_approval_date)): ?>
                                                <?= date('d-m-Y', strtotime($user->mantri_approval_date)) ?><br>
                                                <?= getDaysBetween2Dates($user->mantri_approval_date, date('Y-m-d')) ?> Days
                                            <?php else: ?>
                                                <span style="color:yellow;">Date Not Updated</span>
                                            <?php endif; ?>

                                            <br>
                                            <?php if (!empty($user->mantri_sanctioned_amount)): ?>
                                                ₹ <?= convertToReadableFormatData($user->mantri_sanctioned_amount) ?>
                                            <?php else: ?>
                                                <span style="color:yellow;">Amount Not Updated</span>
                                            <?php endif; ?>

                                            <!-- <br>
                                            <?php 
                                                $remarkCompleted = trim((string)($user->mantri_completed_remark ?? '')); 
                                                $remarkCompletedSafe = htmlspecialchars($remarkCompleted, ENT_QUOTES, 'UTF-8');
                                            ?>
                                            <span class="remark-truncated" title="<?= $remarkCompletedSafe ?>">
                                                <strong>Remark:</strong> <?= $remarkCompletedSafe ?: '-' ?>
                                            </span> -->
                                        </small>
                                    <?php } ?>

                                    <?php if ($user->mantri_approval == 2){ ?>
                                        <br>
                                        <small>
                                            <?php 
                                                $remarkPending = trim((string)($user->mantri_pending_remark ?? '')); 
                                                $remarkPendingSafe = htmlspecialchars($remarkPending, ENT_QUOTES, 'UTF-8');
                                                $extraClass = empty($remarkPendingSafe) ? 'blink-remark' : '';

                                            ?>
                                            <span class="remark-truncated <?=  $extraClass;?>" title="<?= $remarkPendingSafe ?>">
                                                <strong>Remark:</strong> <?= $remarkPendingSafe ?: '-' ?>
                                            </span>
                                        </small>
                                    <?php } ?>

                                <?php if ($user->mantri_approval == 3){ ?>
                                        <br>
                                        <small>
                                            <?php 
                                                $remarkNR = trim((string)($user->mantri_not_required_remark ?? '')); 
                                                $remarkNRSafe = htmlspecialchars($remarkNR, ENT_QUOTES, 'UTF-8');
                                            ?>
                                            <span class="remark-truncated <?= $remarkNR === '' ? 'text-danger' : '' ?>" 
                                                title="<?= $remarkNRSafe ?>">
                                                <strong>Remark:</strong> <?= $remarkNRSafe ?: '-' ?>
                                            </span>
                                        </small>
                                    <?php } ?>

                                </td>

                                <td class="text-center">
                                    <?php if($user->dpr_status==1){
                                        echo "Under  Preparation";
                                        }else if($user->dpr_status==2){
                                        echo "Prepared. ";
                                        echo '<br>'.'₹'.convertToReadableFormatData($user->dpr_amount);
                                        }else if($user->dpr_status==3){
                                        echo "Tender with DPR";
                                        }else if($user->dpr_status==4){
                                        echo "DPR Not Required";
                                    }else{
                                        echo "";
                                    }?>
                                </td>

                                <td class="<?= getApprovalClass($user->sfc_efc_psc_approvals); ?>">

                                        <?= sfc_efc_psc_approvals($user->sfc_efc_psc_approvals); ?>

                                        <?php if ($user->sfc_efc_psc_approvals == 1){ // Completed ?>
                                            <br>
                                            <small>
                                                <?= !empty($user->sfc_efc_psc_type) ? ' Type : ' . $user->sfc_efc_psc_type : ' - '; ?> <br>

                                                <?php if (!empty($user->efc_psc_approval_date)): ?>
                                                    Approval Date : <?= date('d-m-Y', strtotime($user->efc_psc_approval_date)) ?><br>
                                                    <?= getDaysBetween2Dates($user->efc_psc_approval_date, date('Y-m-d')) ?> Days
                                                <?php else: ?>
                                                    <span style="color:yellow;"> Approval Date : Not Updated</span>
                                                <?php endif; ?><br>

                                                <?php if (!empty($user->sfc_efc_psc_sanctioned_amount)): ?>
                                                    ₹ <?= convertToReadableFormatData($user->sfc_efc_psc_sanctioned_amount) ?>
                                                <?php else: ?>
                                                    <span style="color:yellow;">Amount Not Updated</span>
                                                <?php endif; ?>
                                                <!-- <br>

                                                <?php 
                                                $remarkCompleted = trim((string)($user->sfc_completed_remark ?? '')); 
                                                ?>
                                                <span class="remark-truncated"
                                                    title="<?= htmlspecialchars($remarkCompleted, ENT_QUOTES, 'UTF-8') ?>">
                                                    <strong>Remark:</strong> <?= htmlspecialchars($remarkCompleted, ENT_QUOTES, 'UTF-8') ?>
                                                </span> -->
                                            </small>
                                        <?php } ?>

                                        <?php if ($user->sfc_efc_psc_approvals == 2): ?>
                                            <br>
                                            <small>
                                                <?= !empty($user->sfc_efc_psc_type) ? ' Type : ' . $user->sfc_efc_psc_type : ' - '; ?> <br>
                                                <?= !empty($user->efc_psc_pending_date) 
                                                    ? 'Application Date: ' . date('d-m-Y', strtotime($user->efc_psc_pending_date)) . '<br>' . getDaysBetween2Dates($user->efc_psc_pending_date, date('Y-m-d')) . ' Days'  
                                                    : 'Date Not Mentioned'; ?> <br>

                                                <?= !empty($user->sfc_efc_psc_sanctioned_amount) 
                                                    ? ' ₹ ' . convertToReadableFormatData($user->sfc_efc_psc_sanctioned_amount) 
                                                    : ''; ?>
                                                <br>

                                                <?php 
                                                $remarkPending = trim((string)($user->sfc_pending_remark ?? '')); 
                                                ?>
                                                <span class="remark-truncated"
                                                    title="<?= htmlspecialchars($remarkPending, ENT_QUOTES, 'UTF-8') ?>">
                                                    <strong>Remark:</strong> <?= htmlspecialchars($remarkPending, ENT_QUOTES, 'UTF-8') ?>
                                                </span>
                                            </small>
                                        <?php endif; ?>

                                        <?php if ($user->sfc_efc_psc_approvals == 3): ?>
                                            <br>
                                            <small>
                                                <?php 
                                                $remarkNR = trim((string)($user->sfc_not_required_remark ?? '')); 
                                                ?>
                                                <span class="remark-truncated"
                                                    title="<?= htmlspecialchars($remarkNR, ENT_QUOTES, 'UTF-8') ?>">
                                                    <strong>Remark:</strong> <?= htmlspecialchars($remarkNR, ENT_QUOTES, 'UTF-8') ?>
                                                </span>
                                            </small>
                                        <?php endif; ?>
                                </td>

                                <?php
                                    $tenderClass = isset($user->tenderUpdatedCallDetails->callStatus)
                                        ? getTenderCallStatusClass($user->tenderUpdatedCallDetails->callStatus)
                                        : '';
                                ?>
                                <td data-title="<?= $this->lang->line('tendar_call') ?>" class="<?= $tenderClass ?>">
                                        <?php
                                        if (
                                            isset($user->tenderUpdatedCallDetails) &&
                                            !empty($user->tenderUpdatedCallDetails) &&
                                            trim($user->tenderUpdatedCallDetails->cntCall) != '' &&
                                            trim($user->tenderUpdatedCallDetails->cntCall) != '-'
                                        ) {
                                            echo $user->tenderUpdatedCallDetails->cntCall . "<br>";

                                            if ($user->tenderUpdatedCallDetails->callStatus == 1) {
                                                echo "(Successfull)";
                                                echo "<br><small><b>Call Status</b></small>";

                                                // Technical Sanction
                                                if (!empty($user->technical_evaluation_date)) {
                                                    echo "<br><small>T.E.: " . date('d-m-Y', strtotime($user->technical_evaluation_date)) . "/";
                                                    echo getDaysBetween2Dates($user->technical_evaluation_date, date('Y-m-d')) . " Days</small>";
                                                } else {
                                                    echo "<br><small><span style='color:yellow;'>T.E. Not Updated</span></small>";
                                                }

                                                // Financial Evaluation
                                                if (!empty($user->financial_evaluation_date)) {
                                                    echo "<br><small>F.E.: " . date('d-m-Y', strtotime($user->financial_evaluation_date)) . "/";
                                                    echo getDaysBetween2Dates($user->financial_evaluation_date, date('Y-m-d')) . " Days</small>";
                                                } else {
                                                    echo "<br><small><span style='color:yellow;'>F.E. Not Updated</span></small>";
                                                }

                                                // Financial Sanction Date + Amount
                                                if (!empty($user->financial_sanction_date)) {
                                                    echo "<br><small>F.S.: " . date('d-m-Y', strtotime($user->financial_sanction_date)) . "/";
                                                    echo getDaysBetween2Dates($user->financial_sanction_date, date('Y-m-d')) . " Days";

                                                    if (!empty($user->tender_financial_sanction_amount)) {
                                                        echo "<br>Amount: ₹ " . convertToReadableFormatData($user->tender_financial_sanction_amount);
                                                    } else {
                                                        echo "<br><span style='color:yellow;'>Amount Not Updated</span>";
                                                    }
                                                    echo "</small>";
                                                } else {
                                                    echo "<br><small><span style='color:yellow;'>F.S. Not Updated</span></small>";
                                                    echo "<br><small><span style='color:yellow;'>Amount Not Updated</span></small>";
                                                }

                                            } elseif ($user->tenderUpdatedCallDetails->callStatus == 0) {
                                                echo "(Failed)";
                                            } else {
                                                echo "(In-Progress)";
                                                echo "<br><small><b>Call Status</b></small>";
                                                // Technical Sanction 
                                                if (!empty($user->technical_evaluation_date)) {
                                                    echo "<br><small>T.E.: " . date('d-m-Y', strtotime($user->technical_evaluation_date)) . "/";
                                                    echo getDaysBetween2Dates($user->technical_evaluation_date, date('Y-m-d')) . " Days</small>";
                                                } else {
                                                    echo "<br><small><span style='color:red;'>T.E. Not Updated</span></small>";
                                                }

                                                // Financial Evaluation
                                                if (!empty($user->financial_evaluation_date)) {
                                                    echo "<br><small>F.E.: " . date('d-m-Y', strtotime($user->financial_evaluation_date)) . "/";
                                                    echo getDaysBetween2Dates($user->financial_evaluation_date, date('Y-m-d')) . " Days</small>";
                                                } else {
                                                    echo "<br><small><span style='color:red;'>F.E. Not Updated</span></small>";
                                                }

                                                // Financial Sanction Date + Amount
                                                if (!empty($user->financial_sanction_date)) {
                                                    echo "<br><small>F.S.: " . date('d-m-Y', strtotime($user->financial_sanction_date)) . "/";
                                                    echo getDaysBetween2Dates($user->financial_sanction_date, date('Y-m-d')) . " Days";

                                                    if (!empty($user->tender_financial_sanction_amount)) {
                                                        echo "<br>Amount: ₹ " . convertToReadableFormatData($user->tender_financial_sanction_amount);
                                                    } else {
                                                        echo "<br><span style='color:red;'>Amount Not Updated</span>";
                                                    }
                                                    echo "</small>";
                                                } else {
                                                    echo "<br><small><span style='color:red;'>F.S. Not Updated</span></small>";
                                                    echo "<br><small><span style='color:red;'>Amount Not Updated</span></small>";
                                                }
                                            }
                                        } else {
                                            echo '-';
                                        }
                                        ?>
                                </td>

                                <td class="text-center">
                                    <?= !empty($user->work_order_issued_date) && $user->work_order_issued_date!='0000-00-00'
                                    ? '<br>Work Order Date:'.date('d-m-Y',strtotime($user->work_order_issued_date)) : '' ?>

                                <?= !empty($user->loi_date) && $user->loi_issued==1 && $user->loi_date!='0000-00-00'
                                    ? '<br>Loi Issue Date:'.date('d-m-Y',strtotime($user->loi_date)) : '' ?>

                                <?= !empty($user->agreement_date) && $user->agreement_signed==1 && $user->agreement_date!='0000-00-00'
                                    ? '<br>Agreement Date:'.date('d-m-Y',strtotime($user->agreement_date)) : '' ?>
                                </td>

                                
                                <td class="text-center <?=($user->is_plan_ready=='Yes')?'bg-green-text-white':'bg-red text-white'?>"><?= $user->is_plan_ready ?></td>
                                <?php 
                                $classSet='';
                                if($user->requiredPhysicalPercentage!='' && $user->requiredPhysicalPercentage > 0 && $user->physical_progress!='' && $user->physical_progress > 0 && $user->physical_progress < $user->requiredPhysicalPercentage){
                                    $classSet='bg-red text-white';
                                }
                                if($user->requiredPhysicalPercentage!='' && $user->requiredPhysicalPercentage > 0 && $user->physical_progress!='' && $user->physical_progress > 0 && $user->physical_progress > $user->requiredPhysicalPercentage){
                                    $classSet='bg-green-text-white';
                                } ?>

                                <td width="" class="<?=$classSet?>">
                                    
                                <?=($user->physical_progress!='' && $user->physical_progress > 0)?$user->physical_progress:''?></td>
                                
                                <td width=""><?=($user->requiredPhysicalPercentage!='' && $user->requiredPhysicalPercentage > 0)?$user->requiredPhysicalPercentage:''?></td>
                                
                                <td width=""><?=($user->project_completion_date!='' && $user->project_completion_date!='0000-00-00')?date('d-m-Y',strtotime($user->project_completion_date)):''?></td>

                                <td width="" class="<?=($user->expected_completion_date!='' && $user->expected_completion_date!='0000-00-00' && $user->expected_completion_date > '2027-12-31')?'text-center bg-red text-white':''?>">
                                    <?=($user->expected_completion_date!='' && $user->expected_completion_date!='0000-00-00')?date('d-m-Y',strtotime($user->expected_completion_date)):''?>
                                </td>
                                <td >
                                    <?php
                                        if (!empty($user->projectRemark) && !empty($user->projectRemark->project_remark)) { ?>
                                        <span class="truncate" title="<?= $user->projectRemark->project_remark; ?>">
                                            <?php echo substr($user->projectRemark->project_remark, 0, 800); ?> 
                                        </span>
                                    <?php   } ?>
                                </td>
                                <?php 
                                    $getProjectContactDetails = getProjectContactDetails($user->project_id);
                                ?>
                                <td class="text-center <?=(!empty($getProjectContactDetails))?'bg-green-text-white':'text-center bg-red text-white'?>">
                                    <?php
                                    if(!empty($getProjectContactDetails)){
                                        echo $getProjectContactDetails->contact_user_name;
                                        echo ',<br>'.$getProjectContactDetails->contact_user_designation;
                                        echo ',<br>'.$getProjectContactDetails->contact_user_mobile;
                                    }else{
                                        echo "Not Updated!";
                                    }
                                    
                                    ?>


                                </td>
                            </tr>
                        <?php $i++;
                            }
                        } ?>
                    </tbody>
                </table>
            </div>
        </div> 
     </div>
    </main>

<?php $this->load->view('common/dashfooter'); ?>
<?php $this->load->view('common/dashfoot'); ?>
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
<script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
<script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
<script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
<script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
<script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
<script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
<script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
<script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>    <!-- Init js -->
<script src="<?= base_url('assets/public/js/table-responsive.init.js'); ?>"></script>


<script>
    setTimeout(function() {
        $(".alert-dismissable").hide();
    }, 5000);

    $(".parentInput").change(function() {
        if (this.checked) {
            console.log($(this).parents('fieldset').find('.children'));

            $(this).parents('fieldset').find('.children').attr('checked', 'checked');

            //Do stuff
        } else {
            $(this).parents('fieldset').find('.children').removeAttr('checked');

        }

    });


    $(".children").change(function() {
        if (this.checked) {
            $(this).attr('checked', 'checked');
        } else {

            $(this).removeAttr('checked');

        }
    });
</script>

<script type="text/javascript">
    $(function() {
        $("#agency").dataTable({
            pagingType: "simple_numbers",
            paging: false,
            searching: true,
            info: false,
            language: {
                searchPlaceholder: "Type keywords"
            },
                dom: '<"row"<"col-md-6"B><"col-md-6 text-end"f>>t<"row"<"col-md-6"i><"col-md-6"p>>',
                buttons: [
                    {
                        extend: 'excelHtml5',
                        text: 'Export Excel',
                        title: 'ProjectSummaryReport'
                    }
                ]
        });
    });
 
</script>


<script>
    $(".form-control").click(function() {
        $(this).parents(".bmd-form-group").siblings(".bmd-label-floating").addClass("is-focused");
    });

    $('#toggleFilter').click(function(event) {
        $('.filter_prodcuts').slideToggle();
    });
</script>

<script>
    $(function() {
        $("[name=agency_length]").removeClass('custom-select');
    });
</script>

</body>

</html>