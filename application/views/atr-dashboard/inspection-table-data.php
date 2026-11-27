  <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar">
    <table id="allotmentInspectionATRTable" class="table table-striped table-bordered">
      <thead class="header-dark">
        <tr>
          <th><?= $this->lang->line('s_no') ?></th>
          <th><?= $this->lang->line('status') ?></th>
          <th><?= $this->lang->line('department') ?></th>
          <th><?= $this->lang->line('agency') ?></th>
          <th><?= $this->lang->line('project') ?></th>
          <th>Alloted Date</th>
          <th>Inspection Officer Details</th>
          <th>Submitted Inspection Report</th>
          <th>Action Taken Officer Details</th>
          <th>Action Taken Date</th>
          <th>Action Taken Approval By</th>
          <th>Action Taken Approved Date</th>
          <th>Action Taken Approved Remark</th>
        </tr>
      </thead>

      <tbody>
        <?php $accessModule = userPermissionAllMenue();
        $s_no = 1;
        if (!empty($listData)) {
          foreach ($listData as $row) {
            //$agencyName = getAgencyNameById($row->inspection_officer_agency);

            $ActionTakenUseragencyName = '';
            if (!empty($row->action_taken_officer_agency)) {
              $ActionTakenUseragencyName = getAgencyNameById($row->action_taken_officer_agency);
            }


        ?>
            <tr>
              <td data-title="<?= $this->lang->line('s_no') ?>"><?= $s_no++; ?></td>
              <td data-title="Status" data-inspectionsummaryid="<?= $row->inspection_summary_id; ?>" data-actiontakenid="<?= $row->action_taken_summary_id; ?>" data-inspection_status="<?= $row->inspection_status; ?>" data-action_taken_status="<?= $row->action_taken_status; ?>"
                  data-action_taken_approved_status="<?= $row->action_taken_approved_status; ?>"   data-action_project_id="<?= $row->project_id; ?>"  
                >
                    <?php
                  //  print_r($row);
                  $InspectionAllStatus = '';
                    if(!empty($row->action_taken_summary_id) && $row->action_taken_summary_id !=0){
                          $InspectionAllStatus = (object)getstatusFormActiontakenSummaryId($row->action_taken_summary_id);
                    }else if(!empty($row->inspection_summary_id) && $row->inspection_summary_id !=0){
                      $InspectionAllStatus = (object)getstatusFormInspectionSummaryId($row->inspection_summary_id);
                    }
                    ?>
                  
                <?php 
                // echo $InspectionAllStatus->inspection_status;
                 if ($InspectionAllStatus->inspection_status == 0) {
                  // Pending for Action Taken - Red
                  echo '<span class="badge badge-danger">Inspection Report <br> Submission Pending</span>';
                } elseif ($InspectionAllStatus->inspection_status == '' or $InspectionAllStatus->inspection_status == 0 AND ($InspectionAllStatus->action_taken_status != 1 && $InspectionAllStatus->action_taken_approved_status != 1)) {
                  // Pending for Action Taken - Red
                  echo '<span class="badge badge-danger">Inspection Report <br> Submission Pending</span>';
                } elseif ($InspectionAllStatus->action_taken_status == 0) {
                  // Pending for Action Taken - Red
                  echo '<span class="badge badge-danger">Pending for <br>Action Taken</span>';
                } elseif ($InspectionAllStatus->action_taken_status == 1 && $InspectionAllStatus->action_taken_approved_status == 0) {
                  // Action Taken Pending for Approval - Yellow
                  echo '<span class="badge badge-warning">Action Taken <br> Pending for Approval</span>';
                } elseif ($InspectionAllStatus->action_taken_status == 1 && $InspectionAllStatus->action_taken_approved_status == 1) {
                  // Action Taken Approved - Green
                  echo '<span class="badge badge-success">Action Taken  <br> Approved</span>';
                } else {
                  //  echo '<span class="badge badge-secondary">Unknown</span>';
                }
                ?>
              </td>

              <td data-title="<?= $this->lang->line('department') ?>"><?= getAgencyNameById($row->project_department_id); ?>
              </td>
              <td data-title="<?= $this->lang->line('agency') ?>"><?= getAgencyNameById($row->executing_agency_id); ?></td>
              <td data-title="<?= $this->lang->line('project') ?>"><?= htmlspecialchars($row->project_title); ?></td>
              <td data-title="Allotted Date"><span class="date-td"><?= !empty($row->alloted_date) ? $row->alloted_date : '' ?></span></td>




              <td data-title="Inspection Officer Name , Designation, Office">
                <div class="tooltip-parent" data-tooltip="<?= $row->inspection_officer_details; ?>">
                  <span class="tooltip-td-text tooltip-td-wrapper"
                    tooltip-text="<?= $row->inspection_officer_details; ?>">
                    <?= $row->inspection_officer_details; ?>
                  </span>
                </div>
              </td>

              <td data-title="Submitted Inspection Report">
                <a href="javascript:void(0);" class="openInspectionModalPopup text-link" data-inspectionsummaryid="<?= $row->inspection_summary_id; ?>" >
                  <b><?php
                $InspectionReportData = (object)getInspectionReportCount($row->project_id, $row->start_date);
                 echo  $InspectionReportData->completed;

                ?></b>
                </a> 

                <br>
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
              </td>


              <td data-title="Action Taken Officer Name , Designation, Office" data-actiontakenofficerid="<?= $row->action_taken_user_id; ?>">
                <?php
                if (!empty($row->action_taken_officer_name) && $InspectionAllStatus->action_taken_status != 0) { ?>
                  <?= htmlspecialchars($row->action_taken_officer_name); ?>,
                  <?= htmlspecialchars($row->action_taken_officer_designation); ?>,
                  <?= htmlspecialchars($ActionTakenUseragencyName); ?>
                <?php } ?>
              </td>
              <td data-title="Action Taken Date">
                <span class="date-td"><?= (!empty($InspectionAllStatus->action_taken_date) && $InspectionAllStatus->action_taken_date != '0000-00-00')
                  ? date('d-m-Y', strtotime($InspectionAllStatus->action_taken_date))
                  : '-' ?> </span>
              </td>

              <td data-title="Action Taken Approval By">
                <div class="tooltip-parent"  data-tooltip="<?php
                $actionTakenApprovalUserDetails =   getUserDetailsByUserId($InspectionAllStatus->action_taken_approved_user_id);
                // print_r($actionTakenApprovalUserDetails);

                if (!empty($actionTakenApprovalUserDetails->user_full_name)) { ?>
                  <?= htmlspecialchars($actionTakenApprovalUserDetails->user_full_name); ?>,
                  <?= htmlspecialchars($actionTakenApprovalUserDetails->user_designation); ?> 
                <?php } ?>">
                  <span class="tooltip-td-text tooltip-td-wrapper" tooltip-text=" ">

                <?php
                $actionTakenApprovalUserDetails =   getUserDetailsByUserId($InspectionAllStatus->action_taken_approved_user_id);
                  if (!empty($actionTakenApprovalUserDetails->user_full_name)) { ?>
                  <?= htmlspecialchars($actionTakenApprovalUserDetails->user_full_name); ?>,
                  <?= htmlspecialchars($actionTakenApprovalUserDetails->user_designation); ?>,
                <?php } ?>
                  </span>
                </div> 
              </td>
              <td data-title="Action Taken Approved Date">
                <span class="date-td"><?= (!empty($InspectionAllStatus->action_taken_approved_date) && $InspectionAllStatus->action_taken_approved_date != '0000-00-00')
                  ? date('d-m-Y', strtotime($InspectionAllStatus->action_taken_approved_date))
                  : '-' ?></span>
              </td>
              <td data-title="Action Taken Approved Remark">
                <div class="tooltip-parent" data-tooltip="<?= !empty($InspectionAllStatus->action_taken_approved_remark) ? htmlspecialchars($InspectionAllStatus->action_taken_approved_remark) : '-' ?>">
                  <span class="tooltip-td-text tooltip-td-wrapper"
                    tooltip-text=" ">
                      <?= !empty($InspectionAllStatus->action_taken_approved_remark) ? htmlspecialchars($InspectionAllStatus->action_taken_approved_remark) : '-' ?>
                  </span>
                </div>  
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