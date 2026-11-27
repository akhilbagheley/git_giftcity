
 
 
 <div class="row justify-content-center d-none"> 
          <!-- Pending for Action Taken -->
              <div class="col-12 col-sm-6 col-lg-4 mb-3">
                <div class="trend-card card-pending action-filter" data-status="pending">
                  <div class="icon">⏳</div>
                  <h6>Pending for Action Taken</h6>
                  <div class="count" id="pendingCount"><?=   $actionTakenCount->pendingForActionTaken; ?></div>
                </div>
              </div>

              <!-- Action Taken Pending for Approval -->
              <div class="col-12 col-sm-6 col-lg-4 mb-3">
                <div class="trend-card card-approval action-filter" data-status="approval">
                  <div class="icon">🕓</div>
                  <h6>Action Taken Pending for Approval</h6>
                  <div class="count" id="approvalCount"><?=   $actionTakenCount->ActionPendingforApproval; ?></div>
                </div>
              </div>

              <!-- Action Taken Approved -->
              <div class="col-12 col-sm-6 col-lg-4 mb-3">
                <div class="trend-card card-approved action-filter" data-status="approved">
                  <div class="icon">✅</div>
                  <h6>Action Taken Approved</h6>
                  <div class="count" id="approvedCount"><?=   $actionTakenCount->ActionTakenApproved; ?></div>
                </div>
              </div>



        </div> 
 
 <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar">
 <table id="tableFirst" class="table table-striped table-bordered" style="width: 100% !important;">
   <thead class="header-dark">
     <tr>
       <th class="text-center"><?= $this->lang->line('s_no') ?></th>
       <th class="text-left"><?= $this->lang->line('status') ?></th>
       <th class="text-center"><?= $this->lang->line('action') ?></th>
       <th class="text-center">Executing Department</th>
       <th class="text-left"><?= $this->lang->line('project') ?></th>
       <th class="text-left"> Date</th>
       <th class="text-left">Inspection Officer Details</th>
       <th class="text-left">Inspection observation</th>
       <th class="text-left">Observation Reply</th>
       <th class="text-left">Inspection Document/Photo</th>
       <th class="text-left">Inspection Remark</th>
       <th class="text-left">Action Taken Officer Details</th>
       <th class="text-left">Action Taken Date</th>
       <th class="text-left">Action Taken Approval By</th>
       <th class="text-left">Action Taken Approved Date</th>
       <th class="text-left">Action Taken Approved Remark</th>
     </tr>
   </thead>
<style>
  .light-red-blink {
    background-color: #ffcccc !important;
    animation: blinkBg 1s infinite;
}

</style>
   <tbody>
     <?php $accessModule = userPermissionAllMenue();
       $s_no = 1;
      if (!empty($listData)) {
        foreach ($listData as $row) {
          
          $ActionTakenUseragencyName = '';
          if (!empty($row->action_taken_officer_agency)) {
            $ActionTakenUseragencyName = getAgencyNameById($row->action_taken_officer_agency);
          }
          
                $observationData = '';
                  if(!empty($row->inspection_summary_id)){
                     $observationData = getinspectionObservationDataBySummaryId($row->inspection_summary_id); 
                       
                }

                $observactionDepartmentUpdated  =  $observactionQCDate  = [];

                $observationCloseCount = 0;
                 foreach($observationData as $observationVal){
                       $observactionDepartmentUpdated[]  = $observationVal['updated_on'];
                       $observactionQCDate[]  = $observationVal['qc_date'];
                     if($observationVal['qc_checked']==1){
                        $observationCloseCount++;
                     }

                 }

                                // 1. Find max date for Department Updated (Filtering out empty values safely)
                  $timestampsDept = array_map('strtotime', array_filter($observactionDepartmentUpdated));
                  $maxDeptDate = !empty($timestampsDept) ? date('Y-m-d H:i:s', max($timestampsDept)) : 'No Date';

                  // 2. Find max date for QC Date
                  $timestampsQC = array_map('strtotime', array_filter($observactionQCDate));
                  $maxQCDate = !empty($timestampsQC) ? date('Y-m-d H:i:s', max($timestampsQC)) : 'No Date';

                

                 $InspectionReportData = (object)getInspectionReportCount($row->project_id, $row->start_date);
                

      ?>
         <tr >
         
           <td   class="text-center" data-title="<?= $this->lang->line('s_no') ?>"><?= $s_no++; ?> </td>
             <?php 
                // 1. Determine the clean text for searching
                $InspectionAllStatus = '';
               if(!empty($row->action_taken_summary_id) && $row->action_taken_summary_id !=0){
                     $InspectionAllStatus = (object)getstatusFormActiontakenSummaryId($row->action_taken_summary_id);
                    
               }else if(!empty($row->inspection_summary_id) && $row->inspection_summary_id !=0){
                     $InspectionAllStatus = (object)getstatusFormInspectionSummaryId($row->inspection_summary_id);
                     
               }
                $search_text = '';
                if ($InspectionAllStatus->inspection_status == '' OR $InspectionAllStatus->inspection_status == 0 AND ($InspectionAllStatus->action_taken_status != 1 && $InspectionAllStatus->action_taken_approved_status != 1)) {
                    $search_text = 'Pending Submission';
                } elseif ($InspectionAllStatus->action_taken_status == 0 && $InspectionAllStatus->action_taken_approved_status != 1) {
                    $search_text = 'Pending Action';
                } elseif ($row->atr_summery_closer_status == 0) {
                    $search_text = 'Closure Pending';
                } elseif ($InspectionAllStatus->action_taken_approved_status == 0) {
                    $search_text = 'Pending Approval';
                } elseif ($row->atr_summery_closer_status == 1) {
                    $search_text = 'Inspection Closed';
                }
                ?>


           <td  data-title="Status" data-search="<?= $search_text; ?>" data-inspectionsummaryid="<?= $row->inspection_summary_id; ?>" data-actiontakenid="<?= $row->action_taken_summary_id; ?>" data-inspection_status="<?= $row->inspection_status; ?>" data-action_taken_status="<?= $row->action_taken_status; ?>"
            data-action_taken_approved_status="<?= $row->action_taken_approved_status; ?>"   data-action_project_id="<?= $row->project_id; ?>"
            data-atr_observation_status="<?= $InspectionAllStatus->atr_observation_status ?>"  data-atr_summery_closer_status="<?= $row->atr_summery_closer_status; ?>" 
           >
             
             

              <?php
              
              if ($row->inspection_status != 1 AND ($InspectionAllStatus->action_taken_status != 1 && $InspectionAllStatus->action_taken_approved_status != 1)) {
                // Pending for Action Taken - Red
                echo '<span class="badge badge-danger">Inspection Report <br> Submission Pending</span>';
              } elseif (($InspectionAllStatus->action_taken_status == 0 || $InspectionAllStatus->action_taken_status == 1) && ($InspectionAllStatus->atr_observation_status==0 || $InspectionAllStatus->atr_observation_status==1) && $row->action_taken_approved_status==0 && $row->atr_summery_closer_status == 0) {
                // Pending for Action Taken - Red
                echo '<span class="badge badge-danger">Pending for <br>Action Taken</span>';
              } elseif ( $InspectionAllStatus->atr_observation_status==1 && $row->atr_summery_closer_status == 0 && $InspectionAllStatus->action_taken_approved_status == 0 ) {
                // Action Taken Pending for Approval - Yellow
                echo '<span class="badge badge-lightred">Action Taken <br> Closure Pending '.$observationCloseCount.'/'.count($observationData).'</span>';
              }elseif (($InspectionAllStatus->action_taken_status == 1  || $InspectionAllStatus->action_taken_status == 0)  && $InspectionAllStatus->action_taken_approved_status == 0 ) {
                // Action Taken Pending for Approval - Yellow
                echo '<span class="badge badge-warning">Action Taken <br> Pending for Approval</span>';
              } elseif ($InspectionAllStatus->action_taken_status == 1 && $InspectionAllStatus->action_taken_approved_status == 1 && $row->atr_summery_closer_status==0) {
                // Action Taken Approved - Green
                echo '<span class="badge badge-success">Action Taken  Approved  </span>';
                echo '<span class="badge badge-danger">Closure Pending '.$observationCloseCount.'/'.count($observationData).' </span>';

              }elseif ($InspectionAllStatus->action_taken_status == 1 && $InspectionAllStatus->action_taken_approved_status == 1 && $row->atr_summery_closer_status==1) {
                // Action Taken Approved - Green
                echo '<span class="badge badge-success">Inspection Closed</span>';
              } else {
              //  echo '<span class="badge badge-secondary">Unknown</span>';
              }
              ?>
           </td>

           <td style="<?= ($InspectionReportData->pending != 0) ? 'background-color:rgb(212 209 209); ' : ''; ?>" data-title="Action">


             <?php 
             
             if ($InspectionReportData->pending != 0) {
              ?>
               <div class="action-btn-ic view-all-bt mt-1">
                   Report Pending
               </div>

             <?php  }?>
             <?php
             $projectIdAndDate = $row->project_id . '|' . $row->start_date . '|' . $row->end_date;
             if ($InspectionAllStatus->action_taken_status == 0 && ($InspectionAllStatus->inspection_status != '' OR $InspectionAllStatus->inspection_status != 0)  && $InspectionReportData->pending==0 &&  $InspectionAllStatus->atr_observation_status==0) {   
              ?>
               <div class="action-btn-ic view-all-bt mt-1">
                 <a href="<?= base_url('ProjectInspection/actionTackingAdd/' . encrypt($projectIdAndDate)); ?>" class="text-link-bt">
                   <i class="fas fa-plus"></i> Add Action Taken
                 </a>
               </div>
               
             <?php  } 
           //  print_r($row);
             if (!empty($row->inspection_summary_id) && $row->inspection_summary_id != 0) {  ?>

               <?php   if ($InspectionAllStatus->action_taken_status==1   ||  $InspectionAllStatus->atr_observation_status==1 ) {                 
                ?>

                <a href="<?= base_url('ProjectInspection/actionTackingAdd/' . encrypt($projectIdAndDate)); ?>" class="text-link-bt d-none">
                   <i class="fas fa-plus"></i> Add Action Taken
                 </a> 
                 <div class="action-btn-ic view-all-bt mt-1">
                   <a href="<?= base_url('ProjectInspection/actionTackingEdit/' . encrypt($row->action_taken_summary_id)); ?>" class="text-link-bt">
                     <i class="fas fa-edit"></i> Edit Action Taken
                   </a>
                 </div>

                  <div class="action-btn-ic view-all-bt mt-1">
                 <a class="text-link-bt"
                   href="<?= base_url('ProjectInspection/actionTackingView/' . encrypt($row->action_taken_summary_id)); ?>">
                   <i class="fas fa-eye"></i> View Action Taken
                 </a>
               </div>

               <?php
                if (($InspectionAllStatus->inspection_status == 1) && $InspectionReportData->pending != 1   && $row->atr_summery_closer_status != 1) {
                ?>
                 <div class="action-btn-ic view-all-bt mt-1">
                   <!-- Modal Trigger Button -->
                     <a href="<?= base_url('ProjectInspection/actionTackingCloser/' . encrypt($row->action_taken_summary_id)); ?>" class="text-link-bt">
                     <i class="fas fa-lock"></i> ATR Closure 
                   </a>
                   
                 </div>
               <?php   }
               
               } 
              // if (($InspectionAllStatus->inspection_status != '' OR $InspectionAllStatus->inspection_status != 0) && $InspectionAllStatus->atr_observation_status==1 && $row->atr_summery_closer_status != 1) {
              
                  if (
                      $InspectionAllStatus->action_taken_status == 1 && 
                      $InspectionAllStatus->action_taken_approved_status == 0 && 
                      $accessModule->action_taken_approval_inspection == 1 && 
                      $row->atr_summery_closer_status == 1 && 
                      $row->signed_document_atr != '' &&
                      strtotime($row->signed_document_atr_date) > strtotime($row->atr_summery_closer_date)
                  ) {
                ?>
                 <div class="action-btn-ic view-all-bt mt-1">
                   <!-- Modal Trigger Button -->
                   <span class="text-link-bt open-approve-modal" data-project="<?= htmlspecialchars($row->project_title, ENT_QUOTES); ?>"
                     data-id="<?= $row->inspection_report_id; ?>" data-actiontakensummaryid="<?= $row->action_taken_summary_id; ?>"  data-atrsigneddocument="<?= base_url('uploads/inspection_document/').$row->signed_document_atr; ?>"   data-atrobservationstatus="<?= $row->atr_observation_status; ?>">
                     <i class="fas fa-check"></i> Approval Action
                   </span>
                 </div>
               <?php   } 
               
               if($row->atr_summery_closer_status == 0){
                 if(strtotime($maxDeptDate) < strtotime($maxQCDate)){
                              echo 'Last Update By : QC ';
                    }else{
                        echo 'Last Update By : Department User';
                    }
               }
                   

               }
               ?>
           </td>

           <td  data-title="<?= $this->lang->line('agency') ?>"><?= getAgencyNameById($row->executing_agency_id); ?></td>
           <td data-title="<?= $this->lang->line('project') ?>"><?= htmlspecialchars($row->project_title); ?></td>
           <td data-title=" Date">
            <p>Alloted<br><?= !empty($row->start_date) ? date('d-m-Y', strtotime($row->start_date)) : '' ?> </p>
             <p>Inspection <br> <?= !empty($InspectionAllStatus->inspection_date) ? date('d-m-Y', strtotime($InspectionAllStatus->inspection_date)) : '-' ?> </p>
          
          </td>



           <td data-title="Inspection Officer Name , Designation, Office">
             <?php /* ?> <?= htmlspecialchars($row->inspection_officer_name); ?>, <?= htmlspecialchars($row->inspection_officer_designation); ?>, <?= htmlspecialchars($agencyName); ?> <?php */ ?>
             <?= $row->inspection_officer_details; ?>
             <!-- #region -->
               <span class="no-export">
                  </br>
                <a href="javascript:void(0);" class="openInspectionModalPopup text-link badge badge-primary" data-inspectionsummaryid="<?= $row->inspection_summary_id; ?>" >
                      <b><?php 
                    echo  'Report(s) Submitted- '.$InspectionReportData->completed. ';<br> Click here to view report(s)';
                    ?></b>
                    </a> 
                </span>
            

           </td>
           
           <td data-title="Inspection Observaction">
            <div class="observation-box custom_scrollbar">
               <?php 
             $i=1;
            
              if(!empty($observationData)){
                    foreach($observationData as $observationVal){ ?>
                     <p><?= $observationVal['observation_text'] ?>  </p> 
                   <?php $i++;} } ?>   
            </div>
                     
           </td>

           <td data-title="Observaction Reply">
             <div class="observation-box custom_scrollbar">
                <?php 
             $i=1;
              if(!empty($observationData)){
                    foreach($observationData as $observationVal){ ?>
                      <p><?= $observationVal['observation_answer'] ?>  </p> 
                   <?php $i++;} } ?>   
             </div>
                    
           </td>
           <td data-title="Inspection Photo">
              <?php 
              if(!empty($row->action_taken_summary_id)){
                     $photos = get_inspection_photos_by_action_taken($row->action_taken_summary_id); 
              }else{
                 $photos = get_inspection_photos_by_inspection_summary_id($row->inspection_summary_id); 
                
              }
            ?>
              <?php if (!empty($photos)): ?>
                <a href="javascript:void(0);"
                  class="btn btn-sm btn-info view-photos"
                  data-photos='<?= json_encode(array_map(function ($p) { return base_url("uploads/inspection_document/" . $p->photo_path); }, $photos)); ?>'>
                  <i class="fa fa-picture-o"></i> Photos
                </a>
              <?php else: ?>
                <span class="text-muted">No Photos</span>
              <?php endif; ?>

               <?php if (!empty($row->signed_document_atr)){ ?>
               <br>
                     <a href="<?= base_url("uploads/inspection_document/" . $row->signed_document_atr) ?>"
                  class="btn btn-sm badge badge-primary">  View Signed ATR Report</a>
               <?php } ?>

                <?php if (!empty($row->signed_atr_approval_document)){ ?>
                 <br>
                     <a href="<?= base_url("uploads/inspection_document/" . $row->signed_atr_approval_document) ?>"
                  class="btn btn-sm badge badge-primary">  View Signed ATR Approval Report</a>
               <?php } ?>


            </td>
           <td class="" data-title="Inspection Remark"> <?= !empty($InspectionAllStatus->inspection_remark) ? htmlspecialchars($InspectionAllStatus->inspection_remark) : ''; ?>
           </td>
         

           <td data-title="Action Taken Officer Name , Designation, Office" data-actiontakenofficerid="<?= $row->action_taken_user_id; ?>">

             <?php 
             
              
             if (!empty($row->action_taken_officer_name) && $InspectionAllStatus->action_taken_status!=0) { ?>
               <?= htmlspecialchars($row->action_taken_officer_name); ?>,
               <?= htmlspecialchars($row->action_taken_officer_designation); ?>,
               <?= htmlspecialchars($ActionTakenUseragencyName); ?>
             <?php } ?>
           </td>
           <td data-title="Action Taken Date">
             <?= (!empty($InspectionAllStatus->action_taken_date) && $InspectionAllStatus->action_taken_date != '0000-00-00')
                ? date('d-m-Y', strtotime($InspectionAllStatus->action_taken_date))
                : '-' ?>
           </td>

           <td data-title="Action Taken Approval By">
             <?php
              $actionTakenApprovalUserDetails =   getUserDetailsByUserId($InspectionAllStatus->action_taken_approved_user_id);
             // print_r($actionTakenApprovalUserDetails);
             
             if (!empty($actionTakenApprovalUserDetails->user_full_name)) { ?>
               <?= htmlspecialchars($actionTakenApprovalUserDetails->user_full_name); ?>,
               <?= htmlspecialchars($actionTakenApprovalUserDetails->user_designation); ?>,
               <!-- <?= htmlspecialchars($ActionTakenUseragencyName); ?> -->
             <?php } ?>
           </td>
           <td data-title="Action Taken Approved Date">
             <?= (!empty($InspectionAllStatus->action_taken_approved_date) && $InspectionAllStatus->action_taken_approved_date != '0000-00-00')
                ? date('d-m-Y', strtotime($InspectionAllStatus->action_taken_approved_date))
                : '-' ?>
           </td>
           <td data-title="Action Taken Approved Remark">
             <?= !empty($InspectionAllStatus->action_taken_approved_remark) ? htmlspecialchars($InspectionAllStatus->action_taken_approved_remark) : '-' ?>

           </td>





         </tr>
     <?php
        }
      }  ?>
   </tbody>

 </table>
</div>

 <!-- Photo Modal -->
 <div class="modal fade simastha-modal" id="photoModal" data-backdrop="static" tabindex="-1" role="dialog">
   <div class="modal-dialog modal-lg" role="document">
     <div class="modal-content">
       <div class="modal-header">
         <h5 class="modal-title">Inspection Photos</h5>
         <button type="button" class="close" data-dismiss="modal">
           <span>&times;</span>
         </button>
       </div>
       <div class="modal-body text-center">
         <ul class="image-gallery-list" id="photoContainer"> </ul>
       </div>
     </div>
   </div>
 </div>


 <!-- Action Taken Approval Modal -->
 <div class="modal fade simastha-modal" id="approveActionModal" data-backdrop="static" tabindex="-1" role="dialog">
   <div class="modal-dialog modal-dialog-centered">
     <div class="modal-content">
       <div class="modal-header bg-warning">
         <h5 class="modal-title" id="approveActionModalLabel">Approve Action Taken</h5>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
           <span aria-hidden="true">&times;</span>
         </button>
       </div>

       <form id="approveActionForm" method="post" action="<?= base_url('ProjectInspection/approveActionTaken') ?>">
         <div class="modal-body">
           <input type="hidden" name="inspection_report_id" id="inspection_report_id">
           <input type="hidden" name="action_taken_summary_id" id="action_taken_summary_id">

           <div class="mb-3">
             <label class="form-label">Project Title</label>
             <input type="text" class="form-control" id="project_title" readonly>
           </div>
           <input type="hidden" name="atrobservationstatus" id="atrobservationstatus">

           <div class="mb-3">
             <label class="form-label">Status</label>
             <select class="form-control" name="action_taken_approved_status" id="action_taken_approved_status" required>
               <option value="1">Completed</option>
             </select>
           </div>

           <div class="mb-3 hide_atr_signed">
                <label class="form-label">Signed ATR Report</label><br>
                <a href="#" target="_blank" id="downloadAtrLink" class="btn btn-info btn-sm">
                  Download Signed ATR Report
                </a>
              </div>

              <!-- Upload Signed ATR Approval Copy -->
              <div class="mb-3 hide_atr_signed">
                <label class="form-label">Upload Signed ATR Approval Copy</label>
                <input type="file" name="signed_atr_approval_document" id="signed_atr_approval_document" class="form-control" accept=".pdf,.jpg,.png">
              </div>

           <div class="mb-3">
             <label class="form-label">Remark</label>
             <textarea class="form-control" name="action_taken_approved_remark" id="action_taken_approved_remark" rows="3" placeholder="Enter your remark..."></textarea>
           </div>
         </div>

         <div class="modal-footer">
           <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
           <button type="button" class="btn btn-success" id="approveActionBtn">Submit</button>

         </div>
       </form>
     </div>
   </div>
 </div>



   <div class="modal fade simastha-modal" id="InspectionReportDetailsModal" data-backdrop="static" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Inspection Report Details</h5>
          <button type="button" class="close" data-dismiss="modal">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body text-center">
          <div id="InspectionReportDetailsDiv"></div>
        </div>
      </div>
    </div>
  </div>

  <style>
    
.badge-lightred {
    background-color: #F8D811;   /* light red / light danger */
    color: #fbfafa;              /* dark red text */
    padding: 4px 8px;
    border-radius: 4px;
}

  </style>