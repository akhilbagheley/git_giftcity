 <table id="summaryTableView" class="table table-bordered table-hover">
     <thead class="thead-dark">
         <tr>
             <!-- <th>Sr. No</th> -->
             <th>Stage</th>
             <th>Total</th>
             <th>Delay Stage 1</th>
             <th>Delay Stage 2</th>
             <th>Delay Stage 3</th>
             <th>Delay Stage 4</th>
         </tr>
     </thead>
     <tbody>
      <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->division_committee_pending!='' && $summaryData->division_committee_pending > 0){?>
         <tr>
              <!-- <td>1</td> -->
              <td>Divisional Committee Pending</td>
              <td><?=(isset($summaryData) && !empty($summaryData) && $summaryData->division_committee_pending!='')?$summaryData->division_committee_pending:''?></td>
              <td onclick="getDelayMonitoringStageRowdata('0','division_committee_pending','_lt_30')">
                <span class="status-green lable-text-days">Less Than 30 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->division_committee_pending_lt_30!='')?$summaryData->division_committee_pending_lt_30:''?></a>
              </td>
              <td onclick="getDelayMonitoringStageRowdata('0','division_committee_pending','_30_45')">
                <span class="status-lightbrown lable-text-days">30-45 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->division_committee_pending_30_45!='')?$summaryData->division_committee_pending_30_45:''?></a>
              </td>
              <td onclick="getDelayMonitoringStageRowdata('0','division_committee_pending','_45_60')">
                <span class="status-darkbrown lable-text-days">45-60 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->division_committee_pending_45_60!='')?$summaryData->division_committee_pending_45_60:''?></a>
              </td>
              <td onclick="getDelayMonitoringStageRowdata('0','division_committee_pending','_gt_60')">
                <span class="status-red lable-text-days">More than 60 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->division_committee_pending_gt_60!='')?$summaryData->division_committee_pending_gt_60:''?></a>
              </td> 
         </tr>
         <?php }?>
         <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->committee_approvale_pending!='' && $summaryData->committee_approvale_pending > 0){?>
         <tr>
             <!-- <td>2</td> -->
             <td>CS Committee Pending</td>
             <td><?=(isset($summaryData) && !empty($summaryData) && $summaryData->committee_approvale_pending!='')?$summaryData->committee_approvale_pending:''?></td>
             <td onclick="getDelayMonitoringStageRowdata('0','committee_approvale_pending','_lt_30')">
                <span class="status-green lable-text-days">Less Than 30 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->committee_approval_lt_30!='')?$summaryData->committee_approval_lt_30:''?></a>
            </td>
             <td onclick="getDelayMonitoringStageRowdata('0','committee_approvale_pending','_30_45')">
                <span class="status-lightbrown lable-text-days">30-45 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->committee_approval_30_45!='')?$summaryData->committee_approval_30_45:''?></a>
              </td>
             <td onclick="getDelayMonitoringStageRowdata('0','committee_approvale_pending','_45_60')">
                <span class="status-darkbrown lable-text-days">45-60 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->committee_approval_45_60!='')?$summaryData->committee_approval_45_60:''?></a>
              </td>
             <td onclick="getDelayMonitoringStageRowdata('0','committee_approvale_pending','_gt_60')">
                <span class="status-red lable-text-days">More than 60 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->committee_approval_gt_60!='')?$summaryData->committee_approval_gt_60:''?></a>
              </td> 
         </tr>
         <?php }?>
         <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->mantri_approval_pending!='' && $summaryData->mantri_approval_pending > 0){?>
         <tr>
             <!-- <td >3</td> -->
             <td >Mantri Parishad Pending</td>
             <td><?=(isset($summaryData) && !empty($summaryData) && $summaryData->mantri_approval_pending!='')?$summaryData->mantri_approval_pending:''?></td>
            <td onclick="getDelayMonitoringStageRowdata('0','mantri_approval_pending','_lt_30')">
                <span class="status-green lable-text-days">Less Than 30 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->mantri_approval_pending_lt_30!='')?$summaryData->mantri_approval_pending_lt_30:''?></a>
            </td>
             <td onclick="getDelayMonitoringStageRowdata('0','mantri_approval_pending','_30_45')">
                <span class="status-lightbrown lable-text-days">30-45 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->mantri_approval_pending_30_45!='')?$summaryData->mantri_approval_pending_30_45:''?></a>
              </td>
             <td onclick="getDelayMonitoringStageRowdata('0','mantri_approval_pending','_45_60')">
                <span class="status-darkbrown lable-text-days">45-60 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->mantri_approval_pending_45_60!='')?$summaryData->mantri_approval_pending_45_60:''?></a>
              </td>
             <td onclick="getDelayMonitoringStageRowdata('0','mantri_approval_pending','_gt_60')">
                <span class="status-red lable-text-days">More than 60 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->mantri_approval_pending_gt_60!='')?$summaryData->mantri_approval_pending_gt_60:''?></a>
              </td> 
         </tr>
         <?php }?>
         <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->sfc_approvals_pending!='' && $summaryData->sfc_approvals_pending > 0){?>
         <tr>
             <!-- <td >4</td> -->
             <td >SFC Pending</td>
             <td><?=(isset($summaryData) && !empty($summaryData) && $summaryData->sfc_approvals_pending!='')?$summaryData->sfc_approvals_pending:''?></td>
             <td onclick="getDelayMonitoringStageRowdata('0','sfc_approvals_pending','_lt_30')">
                <span class="status-green lable-text-days">Less Than 30 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->sfc_approvals_pending_lt_30!='')?$summaryData->sfc_approvals_pending_lt_30:''?></a>
             </td>
             <td onclick="getDelayMonitoringStageRowdata('0','sfc_approvals_pending','_30_45')">
                <span class="status-lightbrown lable-text-days">30-45 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->sfc_approvals_pending_30_45!='')?$summaryData->sfc_approvals_pending_30_45:''?></a>
              </td>
             <td onclick="getDelayMonitoringStageRowdata('0','sfc_approvals_pending','_45_60')">
                <span class="status-darkbrown lable-text-days">45-60 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->sfc_approvals_pending_45_60!='')?$summaryData->sfc_approvals_pending_45_60:''?></a>
              </td>
             <td onclick="getDelayMonitoringStageRowdata('0','sfc_approvals_pending','_gt_60')">
                <span class="status-red lable-text-days">More than 60 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->sfc_approvals_pending_gt_60!='')?$summaryData->sfc_approvals_pending_gt_60:''?></a>
              </td> 
         </tr>
         <?php }?>
         <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->efc_approvals_pending!='' && $summaryData->efc_approvals_pending > 0){?>
         <tr>
             <!-- <td >5</td> -->
             <td >EFC Pending</td>
             <td><?=(isset($summaryData) && !empty($summaryData) && $summaryData->efc_approvals_pending!='')?$summaryData->efc_approvals_pending:''?></td>
             <td  onclick="getDelayMonitoringStageRowdata('0','efc_approvals_pending','_lt_30')">
                <span class="status-green lable-text-days">Less Than 30 Days</span>
               <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->efc_approvals_pending_lt_30!='')?$summaryData->efc_approvals_pending_lt_30:''?></a>
             </td>
             <td  onclick="getDelayMonitoringStageRowdata('0','efc_approvals_pending','_30_45')">
                <span class="status-lightbrown lable-text-days">30-45 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->efc_approvals_pending_30_45!='')?$summaryData->efc_approvals_pending_30_45:''?></a>
              </td>
             <td  onclick="getDelayMonitoringStageRowdata('0','efc_approvals_pending','_45_60')">
                <span class="status-darkbrown lable-text-days">45-60 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->efc_approvals_pending_45_60!='')?$summaryData->efc_approvals_pending_45_60:''?></a>
              </td>
             <td onclick="getDelayMonitoringStageRowdata('0','efc_approvals_pending','_gt_60')">
                <span class="status-red lable-text-days">More than 60 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->efc_approvals_pending_gt_60!='')?$summaryData->efc_approvals_pending_gt_60:''?></a>
              </td> 
         </tr>
         <?php }?>
         <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->psc_approvals_pending!='' && $summaryData->psc_approvals_pending > 0){?>
         <tr>
             <!-- <td >6</td> -->
             <td >PSC Pending</td>
             <td><?=(isset($summaryData) && !empty($summaryData) && $summaryData->psc_approvals_pending!='')?$summaryData->psc_approvals_pending:''?></td>
             <td  onclick="getDelayMonitoringStageRowdata('0','psc_approvals_pending','_lt_30')">
                <span class="status-green lable-text-days">Less Than 30 Days</span>
               <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->psc_approvals_pending_lt_30!='')?$summaryData->psc_approvals_pending_lt_30:''?></a>
             </td>
             <td onclick="getDelayMonitoringStageRowdata('0','psc_approvals_pending','_30_45')">
                <span class="status-lightbrown lable-text-days">30-45 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->psc_approvals_pending_30_45!='')?$summaryData->psc_approvals_pending_30_45:''?></a>
              </td>
             <td onclick="getDelayMonitoringStageRowdata('0','psc_approvals_pending','_45_60')">
                <span class="status-darkbrown lable-text-days">45-60 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->psc_approvals_pending_45_60!='')?$summaryData->psc_approvals_pending_45_60:''?></a>
              </td>
             <td onclick="getDelayMonitoringStageRowdata('0','psc_approvals_pending','_gt_60')">
                <span class="status-red lable-text-days">More than 60 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->psc_approvals_pending_gt_60!='')?$summaryData->psc_approvals_pending_gt_60:''?></a>
              </td>
         </tr>
         <?php }?>
         <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->dpr_status_pending!='' && $summaryData->dpr_status_pending > 0){?>
         <tr>
             <!-- <td >7</td> -->
             <td >DPR Pending</td>
             <td><?=(isset($summaryData) && !empty($summaryData) && $summaryData->dpr_status_pending!='')?$summaryData->dpr_status_pending:''?></td>
             <td onclick="getDelayMonitoringStageRowdata('0','dpr_status_pending','_lt_30')">
                <span class="status-green lable-text-days">Less Than 30 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->dpr_status_pending_lt_30!='')?$summaryData->dpr_status_pending_lt_30:''?></a>
             </td>
             <td onclick="getDelayMonitoringStageRowdata('0','dpr_status_pending','_30_45')">
                <span class="status-lightbrown lable-text-days">30-45 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->dpr_status_pending_30_45!='')?$summaryData->dpr_status_pending_30_45:''?></a>
              </td>
             <td onclick="getDelayMonitoringStageRowdata('0','dpr_status_pending','_45_60')">
                <span class="status-darkbrown lable-text-days">45-60 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->dpr_status_pending_45_60!='')?$summaryData->dpr_status_pending_45_60:''?></a>
              </td>
             <td  onclick="getDelayMonitoringStageRowdata('0','dpr_status_pending','_gt_60')">
                <span class="status-red lable-text-days">More than 60 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->dpr_status_pending_gt_60!='')?$summaryData->dpr_status_pending_gt_60:''?></a>
              </td> 
         </tr>
         <?php }?>
         <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->technical_sanction_pending!='' && $summaryData->technical_sanction_pending > 0){?>
         <tr>
             <!-- <td >8</td> -->
             <td >Technical Sanction Pending</td>
             <td><?=(isset($summaryData) && !empty($summaryData) && $summaryData->technical_sanction_pending!='')?$summaryData->technical_sanction_pending:''?></td>
             <td  onclick="getDelayMonitoringStageRowdata('0','technical_sanction_pending','_lt_15')">
                <span class="status-green lable-text-days">Less Than 15 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->technical_sanction_pending_lt_15!='')?$summaryData->technical_sanction_pending_lt_15:''?></a>
             </td>
             <td  onclick="getDelayMonitoringStageRowdata('0','technical_sanction_pending','_15_30')">
                <span class="status-lightbrown lable-text-days">15-30 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->technical_sanction_pending_15_30!='')?$summaryData->technical_sanction_pending_15_30:''?></a>
              </td>
             <td  onclick="getDelayMonitoringStageRowdata('0','technical_sanction_pending','_30_45')">
                <span class="status-darkbrown lable-text-days">30-45 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->technical_sanction_pending_30_45!='')?$summaryData->technical_sanction_pending_30_45:''?></a>
              </td>
             <td onclick="getDelayMonitoringStageRowdata('0','technical_sanction_pending','_gt_45')">
                <span class="status-red lable-text-days">More than 45 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->technical_sanction_pending_gt_45!='')?$summaryData->technical_sanction_pending_gt_45:''?></a>
              </td> 
         </tr>
         <?php }?>
         <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->administrative_sanction_pending!='' && $summaryData->administrative_sanction_pending > 0){?>
         <tr>
             <!-- <td >9</td> -->
             <td >Administrative Sanction Pending</td>
             <td><?=(isset($summaryData) && !empty($summaryData) && $summaryData->administrative_sanction_pending!='')?$summaryData->administrative_sanction_pending:''?></td>
             <td  onclick="getDelayMonitoringStageRowdata('0','administrative_sanction_pending','_lt_30')">
                <span class="status-green lable-text-days">Less Than 30 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->administrative_sanction_pending_lt_30!='')?$summaryData->administrative_sanction_pending_lt_30:''?></a>
             </td>
             <td  onclick="getDelayMonitoringStageRowdata('0','administrative_sanction_pending','_30_45')">
                <span class="status-lightbrown lable-text-days">30-45 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->administrative_sanction_pending_30_45!='')?$summaryData->administrative_sanction_pending_30_45:''?></a>
              </td>
             <td onclick="getDelayMonitoringStageRowdata('0','administrative_sanction_pending','_45_60')">
                <span class="status-darkbrown lable-text-days">45-60 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->administrative_sanction_pending_45_60!='')?$summaryData->administrative_sanction_pending_45_60:''?></a>
              </td>
             <td onclick="getDelayMonitoringStageRowdata('0','administrative_sanction_pending','_gt_60')">
                <span class="status-red lable-text-days">More than 60 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->administrative_sanction_pending_gt_60!='')?$summaryData->administrative_sanction_pending_gt_60:''?></a>
              </td> 
         </tr>
         <?php }?>
         <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->tender_successful_pending!='' && $summaryData->tender_successful_pending > 0){?>
         <tr>
             <!-- <td >10</td> -->
             <td >Tender Issue Pending</td>
             <td><?=(isset($summaryData) && !empty($summaryData) && $summaryData->tender_successful_pending!='')?$summaryData->tender_successful_pending:''?></td>
             <td onclick="getDelayMonitoringStageRowdata('0','tender_successful_pending','_lt_60')">
                <span class="status-green lable-text-days">Less Than 60 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->tender_successful_pending_lt_60!='')?$summaryData->tender_successful_pending_lt_60:''?></a>
             </td>
             <td onclick="getDelayMonitoringStageRowdata('0','tender_successful_pending','_60_90')">
                <span class="status-lightbrown lable-text-days">60-90 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->tender_successful_pending_60_90!='')?$summaryData->tender_successful_pending_60_90:''?></a>
              </td>
             <td  onclick="getDelayMonitoringStageRowdata('0','tender_successful_pending','_90_120')">
                <span class="status-darkbrown lable-text-days">90-120 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->tender_successful_pending_90_120!='')?$summaryData->tender_successful_pending_90_120:''?></a>
              </td>
             <td  onclick="getDelayMonitoringStageRowdata('0','tender_successful_pending','_gt_120')">
                <span class="status-red lable-text-days">More than 120 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->tender_successful_pending_gt_120!='')?$summaryData->tender_successful_pending_gt_120:''?></a>
              </td> 
         </tr>
         <?php }?>
         <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->technical_evaluation_pending!='' && $summaryData->technical_evaluation_pending > 0){?>
         <tr>
             <!-- <td >11</td> -->
             <td >Technical Evaluation Pending</td>
             <td><?=(isset($summaryData) && !empty($summaryData) && $summaryData->technical_evaluation_pending!='')?$summaryData->technical_evaluation_pending:''?></td>
             <td onclick="getDelayMonitoringStageRowdata('0','technical_evaluation_pending','_lt_8')">
                <span class="status-green lable-text-days">Less Than 8 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->technical_evaluation_pending_lt_8!='')?$summaryData->technical_evaluation_pending_lt_8:''?></a>
             </td>
             <td onclick="getDelayMonitoringStageRowdata('0','technical_evaluation_pending','_8_15')">
                <span class="status-lightbrown lable-text-days">8-15 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->technical_evaluation_pending_8_15!='')?$summaryData->technical_evaluation_pending_8_15:''?></a>
              </td>
             <td onclick="getDelayMonitoringStageRowdata('0','technical_evaluation_pending','_15_30')">
                <span class="status-darkbrown lable-text-days">15-30 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->technical_evaluation_pending_15_30!='')?$summaryData->technical_evaluation_pending_15_30:''?></a>
              </td>
             <td  onclick="getDelayMonitoringStageRowdata('0','technical_evaluation_pending','_gt_30')">
                <span class="status-red lable-text-days">More than 30 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->technical_evaluation_pending_gt_30!='')?$summaryData->technical_evaluation_pending_gt_30:''?></a>
              </td> 
         </tr>
         <?php }?>
         <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->financial_evaluation_pending!='' && $summaryData->financial_evaluation_pending > 0){?>
         <tr>
             <!-- <td >12</td> -->
             <td >Financial Evaluation Pending</td>
             <td><?=(isset($summaryData) && !empty($summaryData) && $summaryData->financial_evaluation_pending!='')?$summaryData->financial_evaluation_pending:''?></td>
             <td  onclick="getDelayMonitoringStageRowdata('0','financial_evaluation_pending','_lt_8')">
                <span class="status-green lable-text-days">Less Than 8 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->financial_evaluation_pending_lt_8!='')?$summaryData->financial_evaluation_pending_lt_8:''?></a>
             </td>
             <td onclick="getDelayMonitoringStageRowdata('0','financial_evaluation_pending','_8_15')">
                <span class="status-lightbrown lable-text-days">8-15 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->financial_evaluation_pending_8_15!='')?$summaryData->financial_evaluation_pending_8_15:''?></a>
              </td>
             <td  onclick="getDelayMonitoringStageRowdata('0','financial_evaluation_pending','_15_30')">
                <span class="status-darkbrown lable-text-days">15-30 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->financial_evaluation_pending_15_30!='')?$summaryData->financial_evaluation_pending_15_30:''?></a>
              </td>
             <td  onclick="getDelayMonitoringStageRowdata('0','financial_evaluation_pending','_gt_30')">
                <span class="status-red lable-text-days">More than 30 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->financial_evaluation_pending_gt_30!='')?$summaryData->financial_evaluation_pending_gt_30:''?></a>
              </td> 
         </tr>
         <?php }?>
         <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->financial_sanction_pending!='' && $summaryData->financial_sanction_pending > 0){?>
         <tr>
             <!-- <td >13</td> -->
             <td >Financial Sanction Pending</td>
             <td><?=(isset($summaryData) && !empty($summaryData) && $summaryData->financial_sanction_pending!='')?$summaryData->financial_sanction_pending:''?></td>
             <td  onclick="getDelayMonitoringStageRowdata('0','financial_sanction_pending','_lt_15')">
                <span class="status-green lable-text-days">Less Than 15 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->financial_sanction_pending_lt_15!='')?$summaryData->financial_sanction_pending_lt_15:''?></a>
             </td>
             <td  onclick="getDelayMonitoringStageRowdata('0','financial_sanction_pending','_15_30')">
                <span class="status-lightbrown lable-text-days">15-30 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->financial_sanction_pending_15_30!='')?$summaryData->financial_sanction_pending_15_30:''?></a>
              </td>
             <td  onclick="getDelayMonitoringStageRowdata('0','financial_sanction_pending','_30_45')">
                <span class="status-darkbrown lable-text-days">30-45 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->financial_sanction_pending_30_45!='')?$summaryData->financial_sanction_pending_30_45:''?></a>
              </td>
             <td  onclick="getDelayMonitoringStageRowdata('0','financial_sanction_pending','_gt_45')">
                <span class="status-red lable-text-days">More than 45 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->financial_sanction_pending_gt_45!='')?$summaryData->financial_sanction_pending_gt_45:''?></a>
              </td>  
         </tr>
         <?php }?>
         <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->loi_issued_pending!='' && $summaryData->loi_issued_pending > 0){?>
         <tr>
             <!-- <td >14</td> -->
             <td >LOI Issue Pending</td>
             <td><?=(isset($summaryData) && !empty($summaryData) && $summaryData->loi_issued_pending!='')?$summaryData->loi_issued_pending:''?></td>
             <td  onclick="getDelayMonitoringStageRowdata('0','loi_issued_pending','_lt_3')">
                <span class="status-green lable-text-days">Less Than 3 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->loi_issued_pending_lt_3!='')?$summaryData->loi_issued_pending_lt_3:''?></a>
             </td>
             <td onclick="getDelayMonitoringStageRowdata('0','loi_issued_pending','_3_10')">
                <span class="status-lightbrown lable-text-days">3-10 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->loi_issued_pending_3_10!='')?$summaryData->loi_issued_pending_3_10:''?></a>
              </td>
             <td onclick="getDelayMonitoringStageRowdata('0','loi_issued_pending','_10_15')">
                <span class="status-darkbrown lable-text-days">10-15 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->loi_issued_pending_10_15!='')?$summaryData->loi_issued_pending_10_15:''?></a>
              </td>
             <td onclick="getDelayMonitoringStageRowdata('0','loi_issued_pending','_gt_15')">
                <span class="status-red lable-text-days">More than 15 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->loi_issued_pending_gt_15!='')?$summaryData->loi_issued_pending_gt_15:''?></a>
              </td> 
         </tr>
         <?php }?>
         <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->agreement_signed_pending!='' && $summaryData->agreement_signed_pending > 0){?>
         <tr>
             <!-- <td >14</td> -->
             <td >Agreement Signing Pending</td>
             <td><?=(isset($summaryData) && !empty($summaryData) && $summaryData->agreement_signed_pending!='')?$summaryData->agreement_signed_pending:''?></td>
             <td onclick="getDelayMonitoringStageRowdata('0','agreement_signed_pending','_lt_15')">
                <span class="status-green lable-text-days">Less Than 15 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->agreement_signed_pending_lt_15!='')?$summaryData->agreement_signed_pending_lt_15:''?></a>
             </td>
             <td onclick="getDelayMonitoringStageRowdata('0','agreement_signed_pending','_15_30')">
                <span class="status-lightbrown lable-text-days">15-30 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->agreement_signed_pending_15_30!='')?$summaryData->agreement_signed_pending_15_30:''?></a>
              </td>
             <td  onclick="getDelayMonitoringStageRowdata('0','agreement_signed_pending','_30_45')">
                <span class="status-darkbrown lable-text-days">30-45 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->agreement_signed_pending_30_45!='')?$summaryData->agreement_signed_pending_30_45:''?></a>
              </td>
             <td  onclick="getDelayMonitoringStageRowdata('0','agreement_signed_pending','_gt_45')">
                <span class="status-red lable-text-days">More than 45 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->agreement_signed_pending_gt_45!='')?$summaryData->agreement_signed_pending_gt_45:''?></a>
              </td> 
         </tr>
         <?php }?>
         <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->work_order_issued_pending!='' && $summaryData->work_order_issued_pending > 0){?>
         <tr>
             <!-- <td >15</td> -->
             <td >Work Order Pending</td>
             <td><?=(isset($summaryData) && !empty($summaryData) && $summaryData->work_order_issued_pending!='')?$summaryData->work_order_issued_pending:''?></td>
             <td  onclick="getDelayMonitoringStageRowdata('0','work_order_issued_pending','_lt_3')">
                <span class="status-green lable-text-days">Less Than 3 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->work_order_issued_pending_lt_3!='')?$summaryData->work_order_issued_pending_lt_3:''?></a>
             </td>
             <td onclick="getDelayMonitoringStageRowdata('0','work_order_issued_pending','_3_10')">
                <span class="status-lightbrown lable-text-days">3-10 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->work_order_issued_pending_3_10!='')?$summaryData->work_order_issued_pending_3_10:''?></a>
              </td>
             <td onclick="getDelayMonitoringStageRowdata('0','work_order_issued_pending','_10_15')">
                <span class="status-darkbrown lable-text-days">10-15 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->work_order_issued_pending_10_15!='')?$summaryData->work_order_issued_pending_10_15:''?></a>
              </td>
             <td onclick="getDelayMonitoringStageRowdata('0','work_order_issued_pending','_gt_15')">
                <span class="status-red lable-text-days">More than 15 Days</span>
                <a href="javascript:void(0);" class="count_view text__link"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->work_order_issued_pending_gt_15!='')?$summaryData->work_order_issued_pending_gt_15:''?></a>
              </td>  
         </tr>
         <?php }?>
     </tbody>
 </table>