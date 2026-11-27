<!DOCTYPE html>
<html lang="utf-8">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Monitoring Information System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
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
            /* background-color: #f2f2f2; */
            background-color: yellow;
        }
        .section-header {
            font-weight: bold;
            /* background-color: #e6e6e6; */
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

        table {
            page-break-inside: auto;
        }

        tr {
            page-break-inside: auto;
        }

        td {
            page-break-inside: auto;
        }
        
    </style>
</head>
<style>
    body {
        font-family: 'noto';
    }
</style>


<body>
    <div class="header">
        <h2><?= $this->lang->line('gov_name') ?></h2>
        <h3><?= $this->lang->line('project_name_tittle') ?></h3>
        <h4>Project Monitoring Information System</h4>
        <!-- <div class="divider"></div>
        <div class="report-title">Report Type: Project in a Page Report</div>
        <div class="report-info">Generation: Date & Time</div> -->
    </div>

    <table>
        <tr>
            <th width="30%">Field</th>
            <th width="70%">Details</th>
        </tr>
        <tr>
            <td>Project Name</td>
            <td><?= $projectData->project_title;?></td>
        </tr>
        
        <tr>
            <td>Project Description</td>
            <td><?= $projectData->project_details;?></td>
        </tr>
        <tr>
           
            <td>Lead Department</td>
            <td><?=  getAgencyNameById($projectData->project_department_id)?></td>
        </tr>
        <tr>
            <td>Executing Agencies</td>
            <td><?=  getAgencyNameById($projectData->executing_agency_id)?></td>
        </tr>
        <tr>
            <td>Budget Type</td>
            <td><?= getBudgetHeadsCommaSalarated($projectData->budget_type)?></td>
        </tr>
        <?php 
        
        $projectCategoryArr = [];
		$CategoryListArr = $this->CommonMdl->getResult('tbl_project_category', '*', array('category_status' => 1, 'category_delete_status' => 'no'));
		if (!empty($CategoryListArr)) {
			foreach ($CategoryListArr as $deptData) {
				$projectCategoryArr[$deptData->project_category_id] = $deptData->category_name;
			}
		}
        ?>
        <tr>
            <td>Project Category</td>
            <td><?=  $projectCategoryArr[$projectData->project_category_id] ?? '-';?></td>
        </tr>
        
       <?php 
       $projectData->districtNames = '-';
			$getDistrictIDS = (!empty($projectData->project_districts_id) && $projectData->project_districts_id!='')?explode(",",$projectData->project_districts_id):[];
			if(!empty($getDistrictIDS) && count($getDistrictIDS) > 0){
				foreach($getDistrictIDS as $dkey=>$district){
					if($dkey==0){
						$projectData->districtNames .=getDistrictName($district);
					}else{
						$projectData->districtNames .=", ".getDistrictName($district);
					}
				}
			}
       
       ?>
        <tr>
            <td>Project District</td>
            <td><?= $projectData->districtNames ?? '-';?></td>
        </tr>
        <tr>
            <td>Physical Progress %</td>
            <td><?= $projectData->physical_progress ?? '-';?></td>
        </tr>
        <tr>
            <td>Financial Progress %</td>
            <td><?= $projectData->financial_progress ?? '-';?></td>
        </tr>
        <tr>
            <td>Financial Progress (INR Cr.)</td>
            <td><?= $projectData->fund_disbursed ?? '0.00' ;?> </td>
        </tr>
        <tr>
            <td colspan="3" class="section-header">Project Mappings</td>
        </tr>
        <?php 
         $isCritical = $projectData->is_critical_project;

				if ($isCritical === null || $isCritical === '') {
					 $isCriticalType =  '-';
				} elseif ($isCritical == 1) {
					 $isCriticalType =  'Yes';
				} elseif ($isCritical == 0) {
					 $isCriticalType =  'No';
				} else {
					 $isCriticalType =  '-';
				} // Critical Project
        ?>
        <tr>
            <td>Critical Project</td>
            <td><?=  $isCriticalType;?></td>
        </tr>
        <?php 
         $priorityMap = [1 => 'High',2 => 'Medium',3 => 'Low',];
				// Lookup the label, defaulting to '-'
				$projectPriority = $priorityMap[$projectData->project_priority] ?? '-';
        ?>
        <tr>
            <td>Project Priority</td>
            <td><?=$projectPriority;?></td>
        </tr>
       
        <?php 
         $typeMap = [ 1 => 'Temporary',  2 => 'Permanent',];
		$infrastructureLabel = $typeMap[$projectData->infrastructure_type] ?? '-';
        ?>
        <tr>
            <td>Infrastructure Type</td>
            <td><?= $infrastructureLabel;?></td>
        </tr>
        <?php 
          $typeMap = [ 1 => 'Weekly',  2 => 'Half Monthly',  3 => 'Monthly',];
		  $monitoringTimeLabel = $typeMap[$projectData->monitoring_time] ?? '-';
        ?>
        <tr>
            <td>Monitoring Frequency</td>
            <td><?= $monitoringTimeLabel;?></td>
        </tr>
        <tr>
            <td colspan="3" class="section-header">Project Approvals</td>
        </tr>
        <?php 
        $DivisionalCommitteeApproval = '-';
        $DivisionalCommitteeApprovalDate = '-';
        $DivisionalSanctionedAmount ='-';
          if (isset($projectData->division_committee_approval)) {
					switch ($projectData->division_committee_approval) {
						case 1:
							$DivisionalCommitteeApproval = 'Completed';
							$DivisionalCommitteeApprovalDate = $projectData->division_committee_approval_date ? date('d-m-Y', strtotime($projectData->division_committee_approval_date)) : '-';
							if (!empty($projectData->division_committee_sanctioned_amount)) {
                                    $DivisionalSanctionedAmount = convertToReadableFormatData($projectData->division_committee_sanctioned_amount);
                                }
							break;
						case 2:
							$DivisionalCommitteeApproval = 'Pending';
							break;
						case 3:
							$DivisionalCommitteeApproval = 'Not Required';
							break;
					}
				}
        ?>
         <tr>
            <td><?= $this->lang->line('simhasth_committee_approval') ?></td>
            <td>
                 <?= $DivisionalCommitteeApproval;?><br>
                <br>
                Date of Approval:<?= $DivisionalCommitteeApprovalDate;?><br>
                <br>

                Sanctioned Cost:<?= $DivisionalSanctionedAmount;?>
            </td>
        </tr>
         <?php 
        $csCommitteeApproval = '-';
        $csCommitteeApprovalDate = '-';
        $csSanctionedAmount ='-';
          if (isset($projectData->committee_approval)) {
					switch ($projectData->committee_approval) {
						case 1:
							$csCommitteeApproval = 'Completed';
							$csCommitteeApprovalDate = $projectData->committee_approval_date ? date('d-m-Y', strtotime($projectData->committee_approval_date)) : '-';
                            if (!empty($projectData->cs_sanctioned_amount)) {
                                $csSanctionedAmount = convertToReadableFormatData($projectData->cs_sanctioned_amount);
                            }
							break;
						case 2:
							$csCommitteeApproval = 'Pending';
							break;
						case 3:
							$csCommitteeApproval = 'Not Required';
							break;
					}
				}
        ?>
        <tr>
            <td><?= $this->lang->line('cs_committee_approval') ?></td>
            <td>
                 <?= $csCommitteeApproval;?><br>
                <br>
                Date of Approval:<?= $csCommitteeApprovalDate;?><br>
                <br>
                Sanctioned Cost:<?= $csSanctionedAmount;?>
            </td>
        </tr>

        <?php 
          $mantriCommitteeApproval = '-';
				$mantriCommitteeApprovalDate = '-';
				$mantriSanctionedAmount = '-';
				if (isset($projectData->mantri_approval)) {
					switch ($projectData->mantri_approval) {
						case 1:
							$mantriCommitteeApproval = 'Completed';
							$mantriCommitteeApprovalDate = $projectData->mantri_approval_date ? date('d-m-Y', strtotime($projectData->mantri_approval_date)) : '-';
                             if (!empty($projectData->mantri_sanctioned_amount)) {
                                $mantriSanctionedAmount = convertToReadableFormatData($projectData->mantri_sanctioned_amount);
                            }
							break;
						case 2:
							$mantriCommitteeApproval = 'Pending';
							break;
						case 3:
							$mantriCommitteeApproval = 'Not Required';
							break;
					}
				}
        ?>
        <tr>
            <td><?= $this->lang->line('mantri_parishad_approval') ?></td>
            <td><?= $mantriCommitteeApproval;?><br>
                <br>
                Date of Approval:<?= $mantriCommitteeApprovalDate;?><br>
                <br>
                Sanctioned Cost:<?= $mantriSanctionedAmount;?>
            </td>
        </tr>
        <?php 
           //==============================
				$approvalMap = [1 => 'Completed', 2 => 'Pending', 3 => 'Not Required',];
				$SFCapprovalLabel = $approvalMap[$projectData->sfc_efc_psc_approvals] ?? '';

				$SFCEFCPendingDate = $projectData->efc_psc_pending_date ? date('d-m-Y', strtotime($projectData->efc_psc_pending_date)) : '-';

				$SFCEFCapprovalDate = $projectData->efc_psc_approval_date ? date('d-m-Y', strtotime($projectData->efc_psc_approval_date)) : '-';
        ?>
        <tr>
            <td><?= $this->lang->line('sfc_efc_psc_approvals') ?></td>
            <td><?= $SFCapprovalLabel ;?><br>
                <br>
                Type:<?= $projectData->sfc_efc_psc_type ;?><br>
                <br>
                Date of Application:<?= $SFCEFCPendingDate ;?><br>
                <br>
                Approval Date: <?= $SFCEFCapprovalDate;?>
            </td>
        </tr>
        <tr>
            <td colspan="3" class="section-header">DPR, Technical & Administrative Sanction</td>
        </tr>
      <?php 
               $dprStatus = '-';
				$dprStatusStartDate = '-';
				$dprStatusCompletionDate = '-';
				if (isset($projectData->dpr_status)) {
					switch ($projectData->dpr_status) {
						case 1:
							$dprStatus = 'Under Preparation';
							$dprStatusStartDate = $projectData->pro_start_date ? date('d-m-Y', strtotime($projectData->pro_start_date)) : '-';
							break;
						case 2:
							$dprStatus = 'Prepared';
							$dprStatusStartDate = $projectData->pro_start_date ? date('d-m-Y', strtotime($projectData->pro_start_date)) : '-';
							$dprStatusCompletionDate = $projectData->pro_completion_date ? date('d-m-Y', strtotime($projectData->pro_completion_date)) : '-';
							break;
						case 3:
							$dprStatus = 'Tender with DPR';
							break;
						case 4:
							$dprStatus = 'DPR Not Required';
							break;
					}
				}
      ?>
        <tr>
            <td>DPR Status</td>
            <td><?= $dprStatus;?></td>
        </tr>
        <tr>
            <td>DPR Dates</td>
            <td>
                Start Date : <?= $dprStatusStartDate;?><br>
                <br>
                Completion Date : <?= $dprStatusCompletionDate;?>
            </td>
        </tr>

        <?php 
              $technicalSanction = '-';
				$technicalSanctionDate = '-';
				$technicalSanctionAmount = '-';

				if (isset($projectData->technical_sanction)) {
					switch ($projectData->technical_sanction) {
						case 1:
							$technicalSanction = 'Completed';
							$technicalSanctionDate = $projectData->technical_sanction_date ? date('d-m-Y', strtotime($projectData->technical_sanction_date)) : '-';
							$technicalSanctionAmount = $projectData->technical_sanction_amount;
							break;
						case 2:
							$technicalSanction = 'Pending';
							break;
						case 3:
							$technicalSanction = 'Not Required';
							break;
					}
				}
        ?>
       


        <tr>
            <td colspan="3" class="section-header">Tender Status</td>
        </tr>
        <?php   $tenderLabel = $projectData->tender_published == 1  ? 'Yes' : ($projectData->tender_published == 0  ? 'No' : '-');?>
        <tr>
            <td>Tender Published</td>
            <td><?= $tenderLabel;?></td>
        </tr>
       <tr>
            <td>Tender Call Number (Latest)</td>
            <td>
                <?= isset($tenderCallArr[$projectData->project_id]['cntcall'])
                    ? $tenderCallArr[$projectData->project_id]['cntcall']
                    : '-'; ?>
            </td>
        </tr>


        <?php  $TenderPublishedDate = $projectData->tender_published_date ? date('d-m-Y', strtotime($projectData->tender_published_date)) : '-';?>
        <tr>
            <td>Tender Published Date</td>
            <td><?= $TenderPublishedDate;?></td>
        </tr>
        <?php 	$TenderClosingDate = $projectData->tender_closing_date ? date('d-m-Y', strtotime($projectData->tender_closing_date)) : '-';?>
        <tr>
            <td>Tender Closing Date</td>
            <td><?= $TenderClosingDate;?></td>
        </tr>
        <?php 
         	$TechnicalEvaluation = $projectData->technical_evaluation == 1  ? 'Yes' : ($projectData->technical_evaluation == 0  ? 'No' : '-');
           	$TechnicalEvaluationDate = $projectData->technical_evaluation_date ? date('d-m-Y', strtotime($projectData->technical_evaluation_date)) : '-';

        ?>
        <tr>
            <td>Technical Evaluation</td>
            <td><?= $TechnicalEvaluation ; ?>, Date:<?= $TechnicalEvaluationDate ; ?></td>
        </tr>
        <?php 
        $FinancialEvaluation = $projectData->financial_evaluation == 1  ? 'Yes' : ($projectData->financial_evaluation == 0  ? 'No' : '-');
        $FinancialEvaluationDate = $projectData->financial_evaluation_date ? date('d-m-Y', strtotime($projectData->financial_evaluation_date)) : '-';             
        ?>
        <tr>
            <td>Financial Evaluation</td>
            <td><?= $FinancialEvaluation ; ?>, Date:<?= $FinancialEvaluationDate ; ?></td>
        </tr>
        <?php 
        	 $FinancialSanction = $projectData->financial_sanction == 1  ? 'Yes' : ($projectData->financial_sanction == 0  ? 'No' : '-');
             $FinancialSanctionDate = $projectData->financial_sanction_date ? date('d-m-Y', strtotime($projectData->financial_sanction_date)) : '-';

        ?>
        <tr>
            <td>Financial Sanction</td>
             <td><?= $FinancialSanction ; ?>, Date:<?= $FinancialSanctionDate ; ?> </td>
        </tr>
        <?php 
          if ($projectData->tender_successful == 1) {
					$LatestTenderCallStatus = 'Successful (Yes)';
				} elseif ($projectData->tender_successful == 0) {
					$LatestTenderCallStatus = 'Failed (No)';
				} elseif ($projectData->tender_successful == 2) {
					$LatestTenderCallStatus = 'In Progress';
				} else {
					$LatestTenderCallStatus = '-';
				}
        ?>
        <tr>
            <td>Tender Status</td>
            <td><?= $LatestTenderCallStatus;?></td>
        </tr>
        <tr>
            <td colspan="3" class="section-header">Contractor Onboarding</td>
        </tr>
        <?php 
                $venderOnboard = $projectData->vender_onboard;
                $venderOnboardStatus = '';
				$vendorName = '-';
				$loiIssued = '-';
				$agreementSigned = '-';
				$workOrderIssued = '-';
				$implementationStarted = '-';

				if ($venderOnboard === null || $venderOnboard === '') {
					$venderOnboardStatus =  '-';
				} elseif ($venderOnboard == 1) {
					$venderOnboardStatus =  'Yes';
					$vendorName = $projectData->vendor_name;
					
				} elseif ($venderOnboard == 0) {
					$venderOnboardStatus =  'No';
				} else {
					$venderOnboardStatus =  '-';
				}
        ?>
        <tr>
            <td>Vendor Onboarded</td>
            <td><?= $venderOnboardStatus;?></td>
        </tr>

         <tr>
            <td>Vendor Name</td>
            <td><?= $projectData->vendor_name;?></td>
        </tr>


        <?php  $loiIssued = $projectData->loi_issued == 1  ? 'Yes' : ($projectData->loi_issued == 0  ? 'No' : '-'); ?>
        <tr>
            <td>LOI Issued</td>
            <td><?= $loiIssued;?></td>
        </tr>
        <?php   $loi_date = $projectData->loi_date ? date('d-m-Y', strtotime($projectData->loi_date)) : '-';
                $noofDaysLOI = '';
                if(!empty($loi_date) && $loi_date !='-')
                {
                     $noofDaysLOI = getDaysBetween2Dates($loi_date, date('Y-m-d'))." Days";
 
                }
        
        ?>
        <tr>
            <td>Date of LOI</td>
            <td>Date: <?= $loi_date;?> | Days Since LOI: <?= $noofDaysLOI;?></td>
        </tr>
        
        
        <?php  $agreementSigned = $projectData->agreement_signed == 1  ? 'Yes' : ($projectData->agreement_signed == 0  ? 'No' : '-'); ?>

        <tr>
            <td>Agreement Signed</td>
            <td><?= $agreementSigned;?></td>
        </tr>
        <?php   $agreement_date = $projectData->agreement_date ? date('d-m-Y', strtotime($projectData->agreement_date)) : '-';
        
                $noofDaysagreement_date = '';
                if(!empty($agreement_date) && $agreement_date !='-')
                {
                     $noofDaysagreement_date = getDaysBetween2Dates($agreement_date, date('Y-m-d'))." Days";
 
                }
        ?>

        <tr>
            <td>Date of Agreement</td>
            <td>Date: <?= $agreement_date;?> | Days Since Agreement: <?= $noofDaysagreement_date;?></td>
        </tr>
         <?php   $agreement_amount = $projectData->agreement_amount;?>
        <tr>
            <td>Amount as per Agreement (INR Cr.)</td>
            <td><?= $agreement_amount;?></td>
        </tr>

         <?php  $workOrderIssued =  $projectData->work_order_issued == 1  ? 'Yes' : ($projectData->work_order_issued == 0  ? 'No' : '-'); ?>


        <tr>
            <td>Work Order Issued</td>
            <td><?= $workOrderIssued;?></td>
        </tr>
        <?php   $work_order_issued_date = $projectData->work_order_issued_date ? date('d-m-Y', strtotime($projectData->work_order_issued_date)) : '-';
          $noofDayswork_order_issued_date = '';
                if(!empty($work_order_issued_date) && $work_order_issued_date !='-')
                {
                     $noofDayswork_order_issued_date = getDaysBetween2Dates($work_order_issued_date, date('Y-m-d'))." Days";
 
                }
        ?>

        <tr>
            <td>Date of Work Order</td>
            <td>Date: <?= $work_order_issued_date;?> | Days since Work Order: <?= $noofDayswork_order_issued_date;?></td>
        </tr>

        <?php   $implementationStarted =  $projectData->implementation_start == 1  ? 'Yes' : ($projectData->implementation_start == 0  ? 'No' : '-'); ?>
        <tr>
            <td>Implementation Started</td>
            <td><?= $implementationStarted;?></td>
        </tr>
         <?php  
            $implementionStartDate = $projectData->project_start_date ? date('d-m-Y', strtotime($projectData->project_start_date)) : '-';
            $implementionCompletionDate	= $projectData->project_completion_date ? date('d-m-Y', strtotime($projectData->project_completion_date)) : '-';

            $implementionStartDateDays = '';
            if(!empty($implementionStartDate) && $implementionStartDate !='-'){
                $implementionStartDateDays = getDaysBetween2Dates($implementionStartDate, date('Y-m-d'))." Days";
            }

             $implementionCompletionDateDays = '';
            if(!empty($implementionCompletionDate) && $implementionCompletionDate !='-'){
                $implementionCompletionDateDays = getDaysBetween2Dates($implementionCompletionDate, date('Y-m-d'))." Days";
            }
         ?>

        <tr>
            <td>Start Date as per Agreement</td>
            <td>Date : <?= $implementionStartDate;?> | Days since Agreement : <?= $implementionStartDateDays?></td>
        </tr>
        <tr>
            <td>Completion Date as per Agreement</td>
            <td>Date: <?= $implementionCompletionDate;?> | Days to Completion: <?= $implementionCompletionDateDays;?></td>
        </tr>

        <tr>
            <td colspan="3" class="section-header">Project Plan</td>
        </tr>
        <tr>
            <td>Created in PMIS</td>
            <td><?= isProjectPlanReady($projectData->project_id)?></td>
        </tr>
        <tr>
            <td>Total Number of Tasks</td>
            <td><?= NumberofProjectTask($projectData->project_id)?></td>
        </tr>
        <tr>
            <td>Total Number of Activities</td>
            <td><?= NumberProjectTaskActivity($projectData->project_id)?></td>
        </tr>
        <tr>
            <td>Activities with 100% Physical Work Completion</td>
            <td><?= completedProjectTaskActivity($projectData->project_id)?> Activities</td>
        </tr>
        
        <tr>
            <td colspan="3" class="section-header">Project NOCs</td>
        </tr>
        <tr>
            <td>Project NOCs</td>
            <td>
                List of NOCs mentioned in the Project<br><br>
                <table class="sub-table">
                    <tr>
                        <th width="10%">Sr. No.</th>
                        <th width="30%">NOC</th>
                        <th width="20%">Application Date</th>
                        <th width="20%">Completion Date</th>
                        <th width="20%">Status</th>
                    </tr>
                    <?php
                    $i=1;
                    foreach($projectNoc_data as $NocData){
                        if(!empty($NocData->noc_description)){?>
                    <tr>
                        <td><?= $i;?></td>
                        <td><?= $NocData->noc_description;?></td>
                        <td><?= ($NocData->noc_target_date == '0000-00-00') ? '' : date('d-m-Y', strtotime($NocData->noc_target_date)); ?></td>
                        <td><?= ($NocData->noc_completion_date == '0000-00-00') ? '' : date('d-m-Y', strtotime($NocData->noc_completion_date)); ?></td>
                        <td><span class="badge <?= ($NocData->noc_status == 1) ? 'badge-soft-success' : 'badge-soft-warning' ?>">
										 <?= ($NocData->noc_status == 1) ? 'Completed' : 'Pending' ?>
									   </span></td>
                    </tr>
                    <?php $i++; }} ?>
                   
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="3" class="section-header">Project Features & KPIs</td>
        </tr>
        <tr>
            <td>Project Features</td>
            <td>
                <table class="sub-table">
                    <tr>
                        <th width="10%">Sr. No.</th>
                        <th width="90%">Features</th>
                    </tr>
                    <?php if (isset($project_feature) && !empty($project_feature)) {
								   $i = 0;
									foreach ($project_feature as $projectFeaturesData) {
										$i++; ?>
                                 <tr>
                                     <td><?php echo $i; ?></td>
                                     <td><?php echo $projectFeaturesData->project_features;?> </td>
                                 </tr>
                                   <?php } } ?>  
                   
                </table>
            </td>
        </tr>


        
        <tr>
            <td>Project KPIs</td>
            <td>
                <table class="sub-table">
                    <tr>
                        <th width="10%">Sr. No.</th>
                        <th width="30%">KPI</th>
                        <th width="20%">Target KPI</th>
                        <th width="20%">Achieved KPI</th>
                        <th width="20%">Achieved Percentage</th>
                    </tr>
           <?php
            if (isset($projectKpi) && count($projectKpi) > 0) {
                $cnt = 0;
                foreach ($projectKpi as $projectKpiData) {
					if(!empty($projectKpiData['kpi_name'])){
                    $cnt++; ?>
                    <tr>
                        <td><?= $cnt; ?></td>
                        <td><?= $projectKpiData['kpi_name']; ?></td>
                        <td><?= $projectKpiData['kpi_target']; ?></td>
                        <td><?= $projectKpiData['kpi_achieved']; ?></td>
                        <td><?= $projectKpiData['kpi_achieved_percent']; ?></td>
                    </tr>
                    <?php  } } }?>
                   
                </table>
            </td>
        </tr>




        <tr>
            <td colspan="3" class="section-header">Project Remarks</td>
        </tr>
        <tr>
            <td>Project Remarks</td>
            <td>
                Date and Remarks (Latest at the Top)<br><br>
                <table class="sub-table">
                    <tr>
                        <th width="10%">Sr. No.</th>
                        <th width="20%">Date</th>
                        <th width="70%">Remark</th>
                    </tr>
                     <?php if (isset($remarksList) && !empty($remarksList)) {
                        foreach ($remarksList as $key => $remark) { ?>
                            <tr>
                                <td><?= $key + 1 ?></td>
                                <td><?= date('d-m-Y', strtotime($remark->created_date)) ?></td>
                                <td><?= $remark->project_remark ?></td>
                            
                            </tr>
                    <?php   } }  ?>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>