

<!DOCTYPE html>
<html lang="utf-8">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ujjain Simhastha 2028 - Project Monitoring Information System</title>
<style>
    body {
        font-family: 'noto', sans-serif;
        margin: 10px;
    }
    .header {
        text-align: center;
        margin-bottom: 20px;
    }
    .report-title {
        font-weight: bold;
        margin-bottom: 10px;
    }
    .report-info {
        font-style: italic;
        margin-bottom: 20px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
        vertical-align: top;
    }
    th {
        
        background-color: yellow;
    }
    .section-header {
        font-weight: bold;
        background-color: yellow;
    }
    .sub-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 5px;
    }
    .sub-table th, .sub-table td {
        border: 1px solid #ccc;
        padding: 5px;
    }
    .divider {
        border-top: 1px solid #000;
        margin: 10px 0;
    }
    .bg-green-text-white{
        background-color: #28a745 !important;
        color: white !important;    
    }
    .bg-red{
        background-color: #f44336 !important;
    }
    .text-white{
        color:  #ffffff !important;   
    }


/* ===== TABLE BASE ===== */
table {
    font-family: 'noto', sans-serif;
    width: 100%;
    border-collapse: collapse;
    font-size: 10px;
}

/* ===== HEADER ===== */
thead th {
    background-color: #0d6efd;   /* Blue header */
    color: #ffffff;              /* White text */
    border: 1px solid #000000;   /* Black border */
    padding: 6px;
    text-align: center;
    font-weight: bold;
}

/* ===== BODY CELLS ===== */
tbody td {
    border: 1px solid #000000;   /* Black border */
    padding: 5px;
    vertical-align: top;
}

/* ===== OPTIONAL ROW STRIPES ===== */
tbody tr:nth-child(even) {
    background-color: #f2f2f2;
}

/* ===== STATUS COLORS ===== */
.bg-green {
    background-color: #28a745;
    color: #ffffff;
}

.bg-red {
    background-color: #dc3545;
    color: #ffffff;
}

.bg-yellow {
    background-color: #ffc107;
}

.text-center {
    text-align: center;
}
</style>
</head>
<body>
    <div class="header">
        <h2>Government of Madhya Pradesh</h2>
        <h3>Ujjain Simhastha 2028</h3>
        <h4>Project Monitoring Information System</h4>
        <h6>Report Generation Date : <?=date('j F Y');?></h6>
    </div>

<table>
<thead>
<tr>
    <th>S.No</th>
    <th>District</th>
    <th>Department</th>
    <th>Agency</th>
    <th>Project</th>
    <th>Fund Type</th>
    <th>Divisional Committee Approval</th>
    <th>CS Committee Approval</th>
    <th>Mantri Parishad Approval</th>
    <th>DPR</th>
    <th>SFC/EFC/PSC Approvals</th>
    <th>Tender</th>
    <th>WO Date/ LOI / Agreement date</th>
    <th>Is Plan Ready?</th>
    <th>Actual Physical Progress</th>
    <th>Expected Physical Progress</th>
    <th>Planned End Date</th>
    <th>Expected End Date</th>
    <th>Latest Remark</th>
    <th>Nodal Officer</th>
</tr>
</thead>

<tbody>
<?php $i=1; foreach ($dataList as $user): ?>

<tr>
<td class="text-center"><?= $i++ ?></td>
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

<td><?= $user->districtNames ?></td>
<td><?= getAgencyNameById($user->project_department_id) ?></td>
<td><?= $user->agency_name ?></td>
<td><?= $user->project_title ?>
<br><br>
<?= $user->project_title_hi ?>


</td>

<td>
<?php
if(!empty($user->fundingData)){
    foreach(['department','donor_agency'] as $type){
        if(!empty($user->fundingData[$type])){
            foreach($user->fundingData[$type] as $f){
                echo $f['agency_name'].' (₹'.convertToReadableFormatData(
                    $type=='department' ? $f['dept_amount'] : $f['agency_amount']
                ).')<br>';
            }
        }
    }
}
?>
</td>

<td class="<?= getApprovalClass($user->division_committee_approval) ?>">
<?= cs_committee_approval($user->division_committee_approval) ?>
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

<td class="<?= getApprovalClass($user->committee_approval) ?>">
<?= cs_committee_approval($user->committee_approval) ?>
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

<td class="<?= getApprovalClass($user->mantri_approval) ?>">
<?= mantri_parishad_approval($user->mantri_approval) ?>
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
<?php $tenderClass = isset($user->tenderUpdatedCallDetails->callStatus)
    ? getTenderCallStatusClass($user->tenderUpdatedCallDetails->callStatus)
    : ''; ?>
<td class="<?=$tenderClass?>">
    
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

<td class="<?= $user->is_plan_ready=='Yes'?'bg-green-text-white':'bg-red text-white' ?>">
<?= $user->is_plan_ready ?>
</td>

<?php
$physClass='';
if($user->physical_progress < $user->requiredPhysicalPercentage) $physClass='bg-red text-white';
if($user->physical_progress > $user->requiredPhysicalPercentage) $physClass='bg-green-text-white';
?>
<td class="<?= $physClass ?>"><?= $user->physical_progress ?></td>

<td><?= $user->requiredPhysicalPercentage ?></td>

<td>
    <?=($user->project_completion_date!='' && $user->project_completion_date!='0000-00-00')?date('d-m-Y',strtotime($user->project_completion_date)):'' ?>
</td>

<td class="<?= ($user->expected_completion_date > '2027-12-31')?'bg-red text-white':'' ?>">
<?=($user->expected_completion_date!='' && $user->expected_completion_date!='0000-00-00')? date('d-m-Y',strtotime($user->expected_completion_date)):'' ?>
</td>

<td style="width:200px;">
    <?php
    if(!empty($user->projectRemark)){ ?>
    <?= $user->projectRemark->project_remark ?? '-' ?>
    <br>
    <br>
    <?= getUserNameById($user->projectRemark->created_by)?>
    <br><br> <?=($user->projectRemark->created_date!='')?'('.date('d-m-Y',strtotime($user->projectRemark->created_date)).')':''?>
    <?php }?>


</td>

<td class="<?= !empty(getProjectContactDetails($user->project_id))?'bg-green-text-white':'bg-red text-white' ?>">
<?php
$contact = getProjectContactDetails($user->project_id);
if($contact){
    echo $contact->contact_user_name."<br>".$contact->contact_user_designation."<br>".$contact->contact_user_mobile;
}else{
    echo "Not Updated";
}
?>
</td>

</tr>

<?php endforeach; ?>
</tbody>
</table>
</body>
</html>
