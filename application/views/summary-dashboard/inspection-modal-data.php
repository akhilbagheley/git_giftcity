  <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar">

<!--================================== Alloted Completed Section ====================================-->


  <?php if($type=='allotedProjectList'){ ?>
    <table id="" class="table table-striped table-bordered dataTbl">
      <thead>
        <tr>
          <th><?= $this->lang->line('s_no') ?></th>
          <th><?= $this->lang->line('department') ?></th>
          <th><?= $this->lang->line('agency') ?></th>
          <th><?= $this->lang->line('project') ?></th>
          <th>No Of Allotment</th>
        </tr>
      </thead>

      <tbody>
        <?php $accessModule = userPermissionAllMenue();
        $s_no = 1;
        if (!empty($allotedProject)) {
          foreach ($allotedProject as $row) {
        ?>
            <tr>
              <td data-title="<?= $this->lang->line('s_no') ?>"><?= $s_no++; ?></td>
              <td data-title="<?= $this->lang->line('department') ?>"><?= getAgencyNameById($row->project_department_id); ?></td>
              <td data-title="<?= $this->lang->line('agency') ?>"><?= htmlspecialchars($row->agency_name); ?></td>
              <td data-title="<?= $this->lang->line('project') ?>"><?= htmlspecialchars($row->project_title); ?></td>
              <td data-title="No Of Allotment"><?= $row->inspection_allotment_count; ?></td>
             
            </tr>
        <?php  } }  ?>
      </tbody>
    </table>

    <?php } ?>

<!--================================== Alloted Pending Section ====================================-->



    <?php if($type=='allotmentPendingProjectList'){ ?>
    <table id="" class="table table-striped table-bordered dataTbl">
      <thead>
        <tr>
          <th><?= $this->lang->line('s_no') ?></th>
          <th><?= $this->lang->line('department') ?></th>
          <th>Agency</th>
          <th>Project</th>
        </tr>
      </thead>

      <tbody>
        <?php $accessModule = userPermissionAllMenue();
        $s_no = 1;
        if (!empty($allotedPendingProject)) {
          foreach ($allotedPendingProject as $row) {
        ?>
            <tr>
              <td data-title="<?= $this->lang->line('s_no') ?>"><?= $s_no++; ?></td>
              <td data-title="<?= $this->lang->line('department') ?>"><?= getAgencyNameById($row->project_department_id); ?></td>
              <td data-title="<?= $this->lang->line('agency') ?>"><?= htmlspecialchars($row->agency_name); ?></td>
              <td data-title="<?= $this->lang->line('project') ?>"><?= htmlspecialchars($row->project_title); ?></td>
             
            </tr>
        <?php  } }  ?>
      </tbody>
    </table>

    <?php } ?>

<!--================================== Inspection Completed Div ====================================-->


    <?php if($type=='InspectionCompletedProjectList'){ ?>
    <table id="" class="table table-striped table-bordered dataTbl">
      <thead>
        <tr>
          <th><?= $this->lang->line('s_no') ?></th>
          <th><?= $this->lang->line('department') ?></th>
          <th>Agency</th>
          <th>Project</th>
          <th>Inspection Date</th>
          <th>Inspection Report</th>
          <th>Inspection Photo</th>
        </tr>
      </thead>

      <tbody>
        <?php $accessModule = userPermissionAllMenue();
        $s_no = 1;
        if (!empty($projectInspectionCompletedData)) {
         // print_r($projectInspectionCompletedData);
          foreach ($projectInspectionCompletedData as $row) {
        ?>
            <tr>
              <td data-title="<?= $this->lang->line('s_no') ?>"><?= $s_no++; ?></td>
              <td data-title="<?= $this->lang->line('department') ?>"><?= getAgencyNameById($row->project_department_id); ?></td>
              <td data-title="<?= $this->lang->line('agency') ?>"><?= htmlspecialchars($row->agency_name); ?></td>
              <td data-title="<?= $this->lang->line('project') ?>"><?= htmlspecialchars($row->project_title); ?></td>
               <td data-title="Inspection alloted Start Date">
             <?= !empty($row->inspection_date) ? date('d-m-Y', strtotime($row->inspection_date)) : '-' ?>
           </td>
              <td data-title="Inspection Report"> <?php if (!empty($row->report_file)) { ?>
               <a href="<?= base_url('uploads/inspection_document/' . $row->report_file); ?>" target="_blank">
                 <i class="fa fa-file-word-o" aria-hidden="true"></i>
               </a>
             <?php } ?></td>
              
             <td data-title="Inspection Photo">
                 <?php 
                    if(!empty($row->id)){
                         $photos = get_inspection_photos_by_inspection_summary_id($row->inspection_summary_id); 
                    }
                  if (!empty($photos)): ?>
                <a href="javascript:void(0);"
                  class="btn btn-sm btn-info view-photos"
                  data-photos='<?= json_encode(array_map(function ($p) { return base_url("uploads/inspection_document/" . $p->photo_path); }, $photos)); ?>'>
                  <i class="fa fa-picture-o"></i> Photos
                </a>
              <?php else: ?>
                <span class="text-muted">No Photos</span>
              <?php endif; ?>
            </td>

             </td>
            </tr>
        <?php  } }  ?>
      </tbody>
    </table>

    <?php } ?>


<!--================================== Inspection Pending Div ====================================-->


    <?php if($type=='InspectionPendingProjectList'){ ?>
    <table id="" class="table table-striped table-bordered dataTbl">
      <thead>
        <tr>
          <th><?= $this->lang->line('s_no') ?></th>
          <th><?= $this->lang->line('department') ?></th>
          <th>Agency</th>
          <th>Project</th>
          <th>Inspection Date</th>
          <th>Inspection Report</th>
        </tr>
      </thead>

      <tbody>
        <?php $accessModule = userPermissionAllMenue();
        $s_no = 1;
        if (!empty($InspectionPendingProjectData)) {
         // print_r($InspectionPendingProjectData);
          foreach ($InspectionPendingProjectData as $row) {
        ?>
            <tr>
              <td data-inspectionreportid="<?= $row->project_department_id; ?>" data-title="<?= $this->lang->line('s_no') ?>"><?= $s_no++; ?></td>
              <td data-title="<?= $this->lang->line('department') ?>"><?= getAgencyNameById($row->project_department_id); ?></td>
              <td data-title="<?= $this->lang->line('agency') ?>"><?= htmlspecialchars($row->agency_name); ?></td>
              <td data-title="<?= $this->lang->line('project') ?>"><?= htmlspecialchars($row->project_title); ?></td>
               <td data-title="Inspection alloted Start Date">
             <?= !empty($row->inspection_date) ? date('d-m-Y', strtotime($row->inspection_date)) : '-' ?>
           </td>
              <td data-title="Inspection Report"> <?php if (!empty($row->report_file)) { ?>
               <a href="<?= base_url('uploads/inspection_document/' . $row->report_file); ?>" target="_blank">
                 <i class="fa fa-file-word-o" aria-hidden="true"></i>
               </a>
             <?php } ?></td>
              
             
            </tr>
        <?php  } }  ?>
      </tbody>
    </table>

    <?php } ?>


<!--================================== Action Taken Completed Div ====================================-->
        <?php if($type=='ActionTakenCompletedProjectList'){ ?>
        <table id="" class="table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th><?= $this->lang->line('department') ?></th>
              <th>Agency</th>
              <th>Project</th>
              <th>Alloted Date</th>
              <th>Inspection Date</th>
              <th>Inspection Report</th>
              <th>Inspection Photo</th>
              <th>Action Taken Date</th>
            </tr>
          </thead>

          <tbody>
            <?php $accessModule = userPermissionAllMenue();
            $s_no = 1;
            if (!empty($actionTakenCompletedData)) {
              foreach ($actionTakenCompletedData as $row) {
            ?>
                <tr>
                  <td data-title="<?= $this->lang->line('s_no') ?>"><?= $s_no++; ?></td>
                  <td data-title="<?= $this->lang->line('department') ?>"><?= getAgencyNameById($row->project_department_id); ?></td>
                  <td data-title="<?= $this->lang->line('agency') ?>"><?= htmlspecialchars($row->agency_name); ?></td>
                  <td data-title="<?= $this->lang->line('project') ?>"><?= htmlspecialchars($row->project_title); ?></td>
                   <td data-title=" alloted Start Date">
                <?= !empty($row->start_date) ? date('d-m-Y', strtotime($row->start_date)) : '-' ?>
              </td>
                 
                  <td data-title="Inspection alloted Start Date">
                <?= !empty($row->inspection_date) ? date('d-m-Y', strtotime($row->inspection_date)) : '-' ?>
              </td>
                  <td data-title="Inspection Report"> <?php if (!empty($row->report_file)) { ?>
                  <a href="<?= base_url('uploads/inspection_document/' . $row->report_file); ?>" target="_blank">
                    <i class="fa fa-file-word-o" aria-hidden="true"></i>
                  </a>
                <?php } ?></td>
                  
                <td data-title="Inspection Photo">
                    <?php 
                        if(!empty($row->inspection_summary_id)){
                              $photos = get_inspection_photos_by_inspection_summary_id($row->inspection_summary_id); 
                        }
                      if (!empty($photos)): ?>
                    <a href="javascript:void(0);"
                      class="btn btn-sm btn-info view-photos"
                      data-photos='<?= json_encode(array_map(function ($p) { return base_url("uploads/inspection_document/" . $p->photo_path); }, $photos)); ?>'>
                      <i class="fa fa-picture-o"></i> Photos
                    </a>
                  <?php else: ?>
                    <span class="text-muted">No Photos</span>
                  <?php endif; ?>
                </td>
                   <td data-title=" Action Taken Date">
                    <?= !empty($row->action_taken_date) ? date('d-m-Y', strtotime($row->action_taken_date)) : '-' ?>
                  </td>
                </tr>
            <?php  } }  ?>
          </tbody>
        </table>

        <?php } ?>


<!--================================== Action Taken Pending Div ====================================-->

        <?php if($type=='ActionTakenPendingProjectList'){ ?>
        <table id="" class="table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th><?= $this->lang->line('department') ?></th>
              <th>Agency</th>
              <th>Project</th>
              <th>Alloted Date</th>
              <th>Inspection Date</th>
              <th>Inspection Report</th>
              <th>Inspection Photo</th>
              <th>Action Taken Date</th>
            </tr>
          </thead>

          <tbody>
            <?php $accessModule = userPermissionAllMenue();
            $s_no = 1;
            if (!empty($actionTakenPendingData)) {
              foreach ($actionTakenPendingData as $row) {
            ?>
               <tr>
                  <td data-title="<?= $this->lang->line('s_no') ?>"><?= $s_no++; ?></td>
                  <td data-title="<?= $this->lang->line('department') ?>"><?= getAgencyNameById($row->project_department_id); ?></td>
                  <td data-title="<?= $this->lang->line('agency') ?>"><?= htmlspecialchars($row->agency_name); ?></td>
                  <td data-title="<?= $this->lang->line('project') ?>"><?= htmlspecialchars($row->project_title); ?></td>
                   <td data-title=" alloted Start Date">
                <?= !empty($row->start_date) ? date('d-m-Y', strtotime($row->start_date)) : '-' ?>
              </td>
                 
                  <td data-title="Inspection alloted Start Date">
                <?= !empty($row->inspection_date) ? date('d-m-Y', strtotime($row->inspection_date)) : '-' ?>
              </td>
                  <td data-title="Inspection Report"> <?php if (!empty($row->report_file)) { ?>
                  <a href="<?= base_url('uploads/inspection_document/' . $row->report_file); ?>" target="_blank">
                    <i class="fa fa-file-word-o" aria-hidden="true"></i>
                  </a>
                <?php } ?></td>
                  
                <td data-title="Inspection Photo" data-summaryid="<?= $row->inspection_summary_id ?>">
                    <?php 
                        if(!empty($row->inspection_summary_id)){
                              $photos = get_inspection_photos_by_inspection_summary_id($row->inspection_summary_id); 
                        }
                      if (!empty($photos)): ?>
                    <a href="javascript:void(0);"
                      class="btn btn-sm btn-info view-photos"
                      data-photos='<?= json_encode(array_map(function ($p) { return base_url("uploads/inspection_document/" . $p->photo_path); }, $photos)); ?>'>
                      <i class="fa fa-picture-o"></i> Photos
                    </a>
                  <?php else: ?>
                    <span class="text-muted">No Photos</span>
                  <?php endif; ?>
                </td>
                   <td data-title=" Action Taken Date">
                    <?= !empty($row->action_taken_date) ? date('d-m-Y', strtotime($row->action_taken_date)) : '-' ?>
                  </td>
                </tr>
            <?php  } }  ?>
          </tbody>
        </table>

        <?php } ?>


<!--================================== Action Taken Approval Completed Div ====================================-->
        <?php if($type=='ActionTakenApprovalCompletedProjectList'){ ?>
        <table id="" class="table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th><?= $this->lang->line('department') ?></th>
              <th>Agency</th>
              <th>Project</th>
              <th>Alloted Date</th>
              <th>Inspection Date</th>
              <th>Inspection Report</th>
              <th>Inspection Photo</th>
              <th>Action Taken Date</th>
            </tr>
          </thead>

          <tbody>
            <?php $accessModule = userPermissionAllMenue();
            $s_no = 1;
            if (!empty($ActionTakenApprovalCompletedProjectData)) {
              foreach ($ActionTakenApprovalCompletedProjectData as $row) {
            ?>
                <tr>
                  <td data-title="<?= $this->lang->line('s_no') ?>"><?= $s_no++; ?></td>
                  <td data-title="<?= $this->lang->line('department') ?>"><?= getAgencyNameById($row->project_department_id); ?></td>
                  <td data-title="<?= $this->lang->line('agency') ?>"><?= htmlspecialchars($row->agency_name); ?></td>
                  <td data-title="<?= $this->lang->line('project') ?>"><?= htmlspecialchars($row->project_title); ?></td>
                   <td data-title=" alloted Start Date">
                <?= !empty($row->start_date) ? date('d-m-Y', strtotime($row->start_date)) : '-' ?>
              </td>
                 
                  <td data-title="Inspection alloted Start Date">
                <?= !empty($row->inspection_date) ? date('d-m-Y', strtotime($row->inspection_date)) : '-' ?>
              </td>
                  <td data-title="Inspection Report"> <?php if (!empty($row->report_file)) { ?>
                  <a href="<?= base_url('uploads/inspection_document/' . $row->report_file); ?>" target="_blank">
                    <i class="fa fa-file-word-o" aria-hidden="true"></i>
                  </a>
                <?php } ?></td>
                  
                <td data-title="Inspection Photo">
                    <?php 
                        if(!empty($row->inspection_summary_id)){
                              $photos = get_inspection_photos_by_inspection_summary_id($row->inspection_summary_id); 
                        }
                      if (!empty($photos)): ?>
                    <a href="javascript:void(0);"
                      class="btn btn-sm btn-info view-photos"
                      data-photos='<?= json_encode(array_map(function ($p) { return base_url("uploads/inspection_document/" . $p->photo_path); }, $photos)); ?>'>
                      <i class="fa fa-picture-o"></i> Photos
                    </a>
                  <?php else: ?>
                    <span class="text-muted">No Photos</span>
                  <?php endif; ?>
                </td>
                   <td data-title=" Action Taken Date">
                    <?= !empty($row->action_taken_date) ? date('d-m-Y', strtotime($row->action_taken_date)) : '-' ?>
                  </td>
                </tr>
            <?php  } }  ?>
          </tbody>
        </table>

        <?php } ?>


<!--================================== Action Taken Approval Pending Div ====================================-->

        <?php if($type=='ActionTakenApprovalPendingProjectList'){ ?>
        <table id="" class="table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th><?= $this->lang->line('department') ?></th>
              <th>Agency</th>
              <th>Project</th>
              <th>Alloted Date</th>
              <th>Inspection Date</th>
              <th>Inspection Report</th>
              <th>Inspection Photo</th>
              <th>Action Taken Date</th>
            </tr>
          </thead>

          <tbody>
            <?php $accessModule = userPermissionAllMenue();
            $s_no = 1;
            if (!empty($actionTakenApprovalPendingData)) {
              foreach ($actionTakenApprovalPendingData as $row) {
            ?>
               <tr>
                  <td data-title="<?= $this->lang->line('s_no') ?>"><?= $s_no++; ?></td>
                  <td data-title="<?= $this->lang->line('department') ?>"><?= getAgencyNameById($row->project_department_id); ?></td>
                  <td data-title="<?= $this->lang->line('agency') ?>"><?= htmlspecialchars($row->agency_name); ?></td>
                  <td data-title="<?= $this->lang->line('project') ?>"><?= htmlspecialchars($row->project_title); ?></td>
                   <td data-title=" alloted Start Date">
                <?= !empty($row->start_date) ? date('d-m-Y', strtotime($row->start_date)) : '-' ?>
              </td>
                 
                  <td data-title="Inspection alloted Start Date">
                <?= !empty($row->inspection_date) ? date('d-m-Y', strtotime($row->inspection_date)) : '-' ?>
              </td>
                  <td data-title="Inspection Report"> <?php if (!empty($row->report_file)) { ?>
                  <a href="<?= base_url('uploads/inspection_document/' . $row->report_file); ?>" target="_blank">
                    <i class="fa fa-file-word-o" aria-hidden="true"></i>
                  </a>
                <?php } ?></td>
                  
                <td data-title="Inspection Photo" data-summaryid="<?= $row->inspection_summary_id ?>">
                    <?php 
                        if(!empty($row->inspection_summary_id)){
                              $photos = get_inspection_photos_by_inspection_summary_id($row->inspection_summary_id); 
                        }
                      if (!empty($photos)): ?>
                    <a href="javascript:void(0);"
                      class="btn btn-sm btn-info view-photos"
                      data-photos='<?= json_encode(array_map(function ($p) { return base_url("uploads/inspection_document/" . $p->photo_path); }, $photos)); ?>'>
                      <i class="fa fa-picture-o"></i> Photos
                    </a>
                  <?php else: ?>
                    <span class="text-muted">No Photos</span>
                  <?php endif; ?>
                </td>
                   <td data-title=" Action Taken Date">
                    <?= !empty($row->action_taken_date) ? date('d-m-Y', strtotime($row->action_taken_date)) : '-' ?>
                  </td>
                </tr>
            <?php  } }  ?>
          </tbody>
        </table>

        <?php } ?>

<!--================================== Show Cause Notice List Div ====================================-->

        <?php if($type=='SCN_ISSUED' || $type=='SCN_Response_Pending'){ ?>

         <table id="tableFirst" class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th><?= $this->lang->line('project') ?></th>
              <th>SCN Category</th>
              <th>Inspection Date</th>
              <th>SCN Release Date</th>
              <th>Subject</th>
              <th>SCN Remark</th>
              <th>SCN Document</th>
              <th>SCN Response Date</th>
              <th>SCN Response Document</th>
              <th>SCN Response Remark</th>
              <th>SCN Response By</th>
              <th>Response Status</th>
            </tr> 
          </thead>
          <tbody>
            <?php
            $s_no = 1;
            if (!empty($listData)) {
              foreach ($listData as $row) {
            ?>
                <tr>
                  <td data-title="Sr. No"><?= $s_no++; ?></td>
                  <td data-title="Project"><?= htmlspecialchars($row->project_title); ?></td>
                  <td data-title="SCN Category">
                    <?= htmlspecialchars($row->scn_category); ?>
                    <?php if ($row->scn_category_id == 1 && !empty($row->inspection_user_details)) { ?>
                      <br> (<?= htmlspecialchars($row->inspection_user_details); ?>)
                    <?php } ?>
                  </td>

                  <td data-title="Inspection Date">
                    <?= !empty($row->allotment_start_date) ? date('d-m-Y', strtotime($row->allotment_start_date)) : '' ?>
                    -
                    <?= !empty($row->allotment_end_date) ? date('d-m-Y', strtotime($row->allotment_end_date)) : '' ?>
                  </td>

                  <td data-title="SCN Release Date">
                    <?= !empty($row->scn_release_date) ? date('d-m-Y', strtotime($row->scn_release_date)) : '' ?>
                  </td>

                  <td data-title="Subject">
                    <?= htmlspecialchars($row->subject); ?>
                  </td>

                  <td data-title="SCN Remark">
                    <?= htmlspecialchars($row->scn_remark); ?>
                  </td>

                  <td data-title="SCN Document">
                    <?php if (!empty($row->scn_document)) { ?>
                      <a href="<?= base_url('uploads/inspection_document/' . $row->scn_document); ?>" target="_blank">
                        <i class="fa fa-file-word-o" aria-hidden="true"></i>
                      </a>
                    <?php } ?>
                  </td>

                  <td data-title="SCN Response Date">
                    <?= !empty($row->scn_response_date) ? date('d-m-Y', strtotime($row->scn_response_date)) : '' ?>
                  </td>

                  <td data-title="SCN Response Document">
                    <?php if (!empty($row->scn_response_document)) { ?>
                      <a href="<?= base_url('uploads/inspection_document/' . $row->scn_response_document); ?>" target="_blank">
                        <i class="fa fa-file-word-o" aria-hidden="true"></i>
                      </a>
                    <?php } ?>
                  </td>

                  <td data-title="SCN Response Remark">
                    <?= !empty($row->scn_response_remark) ? htmlspecialchars($row->scn_response_remark) : ''; ?>
                  </td>

                  <td data-title="SCN Response By">
                    <?= !empty($row->scn_response_user_details) ? htmlspecialchars($row->scn_response_user_details) : ''; ?>
                  </td>

                  <td data-title="Response Status">
                    <?= ($row->scn_response_status == 1)
                      ? '<span class="badge bg-success">Completed</span>'
                      : '<span class="badge bg-warning text-dark">Pending</span>'; ?>
                  </td>

                  

                </tr>

            <?php
              }
            }
            ?>
          </tbody>

        </table>

  <?php } ?>




  <!-- ========================mediaDashboard============================== -->
       <?php if ($type=='total_project' ): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th> Work Order Issued</th>
              <th> Actual Physical Progress </th>
              <th> Expected Physical Progress</th>
              <th> Total Media Uploaded</th>
              <th> Uploaded from Web</th>
              <th> Uploaded from App</th>
              <th> Uploaded from Activity</th>
              <th> Uploaded in < 7 Days </th>
              <th> Uploaded in 7-15 Days</th>
              <th> Uploaded in 15+ Days </th>
            
              
              
             
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($mediaDashboardList)):
              foreach($mediaDashboardList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title=" Work Order Issued"><?= ($row->work_order_issued === 1 || $row->work_order_issued === '1')  ? 'Yes' : (($row->work_order_issued === 0 || $row->work_order_issued === '0') ? 'No': ''); ?></td>
              <td data-title="Actual Physical Progress"><?= !empty($row->physical_progress)? htmlspecialchars($row->physical_progress):'';   ?> </td>
              <td data-title="Expected Physical Progress"><?= !empty($row->requiredPhysicalPercentage)? htmlspecialchars($row->requiredPhysicalPercentage):'';   ?> </td>
              <?php $total = $row-> uploadedByPMIS + $row->uploadedByMobile + $row->uploadedInActivityTotal;?>
              <td data-title=" Total Media Uploaded"><?= !empty($total)? htmlspecialchars($total):'';   ?> </td>
              <td data-title="Uploaded from Web"><?= !empty($row->uploadedByPMIS)? htmlspecialchars($row->uploadedByPMIS):'';   ?> </td>
              <td data-title=" Uploaded from App"><?= !empty($row->uploadedByMobile)? htmlspecialchars($row->uploadedByMobile):'';   ?> </td>
              <td data-title="Uploaded from Activity"><?= !empty($row->uploadedInActivityTotal)? htmlspecialchars($row->uploadedInActivityTotal):'';   ?> </td>
              <td data-title="Uploaded in < 7 Days"><?= !empty($row->photos_0_7_days)? htmlspecialchars($row->photos_0_7_days):'';   ?> </td>
              <td data-title="Uploaded in 7-15 Days"><?= !empty($row->photos_7_15_days)? htmlspecialchars($row->photos_7_15_days):'';   ?> </td>
              <td data-title="Uploaded in 15+ Days"><?= !empty($row->photos_15_plus_days)? htmlspecialchars($row->photos_15_plus_days):'';   ?> </td>
              
              
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>
     <?php if ($type=='totalMedia'): ?>
       <div class="document-file-card photos-card-container mb-2 media-dashboard-modal">
     <div class="row px-2">
         <?php
            foreach ($mediaDashboardList as $ProjectPhotoAndVideoDataValue) {
                // $cardClass = ($ProjectPhotoAndVideoDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                if (!empty($ProjectPhotoAndVideoDataValue->preview_photo ?? '')) {
                    $fileName = $ProjectPhotoAndVideoDataValue->preview_photo;
                    $fileUrl = base_url('/uploads/location_document/' . $fileName);

                    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    $videoExtensions = ['mp4', 'mov', 'avi', 'mkv', 'webm'];

                    $isVideo = in_array($ext, $videoExtensions);
                    if (!$isVideo) {
                        $webImageName = pathinfo($fileName, PATHINFO_FILENAME);
                        $fileUrl = base_url('/uploads/location_document/' . $webImageName . '.webp');
                    }
                } else {
                    $fileName = '';
                    $fileUrl = base_url('new_assets/images/thumbnail-image.png');
                    $isVideo = false;
                }

            ?>
             <div class="col-12 col-md-4 mb-4">
                 <div class="custom-card shadow-sm border h-100 bg-white">
                     <div class="card-top">
                         <div class="media <?= $isVideo ? 'videos' : '' ?>">
                             <?php if ($isVideo): ?>
                                 <video class="video-thumb" preload="metadata" muted playsinline>
                                     <source src="<?= $fileUrl ?>#t=0.1" type="video/mp4">
                                     Your browser does not support HTML video.
                                 </video>
                                 <span class="play-icon"><i class="fa-solid fa-circle-play"></i></span>
                             <?php else: ?>
                                 <img src="<?= $fileUrl ?>" alt="Document Preview">
                             <?php endif; ?>
                         </div>
                     </div>

                     <div class="card-bottom">
                         <div class="field">
                             <span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span>
                             <span class="value"><?= $ProjectPhotoAndVideoDataValue->project_title; ?></span>
                         </div>
                         <div class="field">
                             <span class="label-icon" title="Agency"><i class="fas fa-building"></i></span>
                             <span class="value"><?= $ProjectPhotoAndVideoDataValue->agency ?? 'N/A'; ?></span>
                         </div>
                         <div class="field">
                             <span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span>
                             <span class="value"><?= $ProjectPhotoAndVideoDataValue->department ?? 'N/A'; ?></span>
                         </div>


                         <div class="view-all-icon">
                             <button type="button"
                                 class="btn btn-sm btn-info viewPhotosBtn " 
                                 data-projectid="<?= $ProjectPhotoAndVideoDataValue->project_id; ?>" data-title_label='Project Photo & Video'>
                                 <i class="fa-solid fa-eye"></i> View All
                             </button>
                         </div>
                     </div>
                 </div>
             </div>
         <?php } ?>

     </div>
 </div>
       
    <?php  endif; ?>


    <?php if ($type=='Nophoto' || $type == 'projects_under_execution'): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th> Work Order Issued</th>
              <th> work Order Issued Date</th>
              <th> Days since Work Order Issued </th>
              <th> Agreement Date </th>
              <th> Days since Agreement</th>
              <th> Actual Progress</th>
              <th> Physical Progress</th>

            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($mediaDashboardList)):
              foreach($mediaDashboardList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name ?? '');?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department ?? '');?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency ?? '');?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title="Work Order Issued"><?= ($row->work_order_issued === 1 || $row->work_order_issued === '1')  ? 'Yes' : (($row->work_order_issued === 0 || $row->work_order_issued === '0') ? 'No': ''); ?></td>
              <td data-title="Work Order Issued Date"><?= !empty($row->work_order_issued_date)? htmlspecialchars($row->work_order_issued_date):'';   ?> </td>
              <td data-title="Days since Work Order Issued"><?= !empty($row->days_since_issued)? htmlspecialchars($row->days_since_issued):'';   ?> </td>
              <td data-title="Agreement Date"><?= !empty($row->agreement_date)? htmlspecialchars($row->agreement_date):'';   ?> </td>
              <td data-title="Days since Agreement"><?= !empty($row->days_since_agreement)? htmlspecialchars($row->days_since_agreement):'';   ?> </td>
              <td data-title="Actual Progress"><?= !empty($row->physical_progress)? htmlspecialchars($row->physical_progress):'';   ?> </td>
              <td data-title="Physical Progress"><?= !empty($row->requiredPhysicalPercentage)? htmlspecialchars($row->requiredPhysicalPercentage):'';   ?> </td>
              
              
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>

    <?php if ($type=='list_pending_15_days' || $type == 'list_pending_7_days' ||$type =='uploaded_today'): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th> Uploaded in < 7 Days </th>
              <th> Uploaded in 7-15 Days</th>
              <th> Uploaded in 15+ Days </th>
            
              
              
             
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($mediaDashboardList)):
              foreach($mediaDashboardList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title="Uploaded in < 7 Days"><?= !empty($row->media_0_8_days)? htmlspecialchars($row->media_0_8_days):'';   ?> </td>
              <td data-title="Uploaded in 7-15 Days"><?= !empty($row->media_8_15_days)? htmlspecialchars($row->media_8_15_days):'';   ?> </td>
              <td data-title="Uploaded in 15+ Days"><?= !empty($row->media_15_plus_days)? htmlspecialchars($row->media_15_plus_days):'';   ?> </td>
              
              
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>

  <!-- ========================uc============================== -->
  <?php if ($type=='distinctUC' || $type == 'TotalUCSubmitted' || $type == 'ProjectWhereNoUCSubmitted'): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th> Total Sanctioned </th>
              <th> Total Demand Raised </th>
              <th> Total Processed </th>
              <th> UC Submitted (Count)</th>
              <th> UC Submitted (Amount) </th>
              <th> UC Last Updated  </th>
              
              
             
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($ucList)):
              foreach($ucList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title="Total Sanctioned"><?= !empty($row->total_fund_sanctioned)? htmlspecialchars($row->total_fund_sanctioned):'';   ?> </td>
              <td data-title="Total Demand Raised"><?= !empty($row->total_demand)? htmlspecialchars($row->total_demand):'';   ?> </td>
              <td data-title="Total Processed"><?= !empty($row->total_process)? htmlspecialchars($row->total_process):'';   ?> </td>
              <td data-title="UC Submitted (Count)"><?= !empty($row->total_uc_count)? htmlspecialchars($row->total_uc_count):'';   ?> </td>
              <td data-title="UC Submitted (Amount)"><?= !empty($row->total_uc_released)? htmlspecialchars($row->total_uc_released):'';   ?> </td>
              <td data-title="UC Last Updated"><?= !empty($row->last_uc_created_on)? htmlspecialchars($row->last_uc_created_on):'';   ?> </td>
              
              
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>
  <!-- ========================fundSanction============================== -->
<?php if (in_array($type, ['department','simhastha','ppp','amrut','csr','mandir','other'])): ?>


<table class="table table-striped table-bordered dataTbl">
    <thead>
        <tr>
            <th><?= $this->lang->line('s_no') ?></th>
            <th>District</th>
            <th>Department</th>
            <th>Agency</th>
            <th><?= $this->lang->line('project') ?></th>
            <th>Amount</th>
        </tr> 
    </thead>
    <tbody>
        <?php 
        $s_no = 0;
        if (!empty($fundingAgencyProjectListList)):
            foreach ($fundingAgencyProjectListList as $row):
                $s_no++;
        ?>
        <tr>
            <td data-title="S.no"><?= $s_no; ?></td>
            <td data-title="District"><?= htmlspecialchars($row['district'] ?? ''); ?></td>
            <td data-title="Department"><?= htmlspecialchars($row['department'] ?? ''); ?></td>
            <td data-title="Agency"><?= htmlspecialchars($row['agenceis'] ?? ''); ?></td>
            <td data-title="<?= $this->lang->line('project') ?>">
                <a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row['project_id'])); ?>" target="_blank">
                    <?= htmlspecialchars($row['project_title'] ?? '') ?>
                </a>
            </td>
            <td data-title="Amount"><?= number_format($row['amount'] ?? 0,2); ?></td>
        </tr>
        <?php endforeach; endif; ?>
    </tbody>
</table>
        
<?php endif; ?>
      <!-- ==================  Demand / Process ================== -->
             <?php if ($type=='demandRaised' || $type == 'demandProcessed'): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th> Demand Amount</th>
              <th> Processed Amount</th>
              
              
             
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($demandAndProcessList)):
              foreach($demandAndProcessList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title="Demand Amount"><?= !empty($row->demand_raised)? htmlspecialchars($row->demand_raised):'';   ?> </td>
              <td data-title="Processed Amount"><?= !empty($row->demand_processed)? htmlspecialchars($row->demand_processed):'';   ?> </td>
              
              
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>


      <?php if ($type=='noDemandRaised' || $type == 'noDemandProcessed' ): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th> Nodal Officer</th>
             
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($demandAndProcessList)):
              foreach($demandAndProcessList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title="Nodal Officer"><?= !empty($row->contact_user_name)? htmlspecialchars($row->contact_user_name)."<br> ".htmlspecialchars($row->contact_user_mobile):'';   ?> </td>
              
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>

      <!-- ================== Invoice ===================== -->
      <?php if ($type=='distinctInvoiceRaised' || $type == 'totalInvoiceRaised' || $type =='totalInvoiceProcessed' ||$type == 'distinctInvoiceProcessed'): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th> Sanction Amount (Cr.)</th>
              <th> Total Invoice Raised</th>
              <th> Total Invoice Process</th>
              <th> Total Invoice Pending</th>
              
             
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($invoiceList)):
              foreach($invoiceList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title="Sanction Amount (Cr.)"><?= !empty($row->sanctioned_amount_crore)? htmlspecialchars($row->sanctioned_amount_crore):'';   ?> </td>
              <td data-title="Total Invoice Raised"><?= !empty($row->total_amount)? htmlspecialchars($row->total_amount):'';   ?> </td>
              <td data-title="Total Invoice Process"><?= !empty($row->process_amount)? htmlspecialchars($row->process_amount):'';   ?> </td>
              <td data-title="Total Invoice Pending"><?= !empty($row->total_invoice_amount)? htmlspecialchars($row->total_invoice_amount):'';   ?> </td>
              
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>


      <?php if ($type=='projectNoInvoiceRaised' || $type == 'projectNoInvoiceProcessed' ): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th> Nodal Officer</th>
             
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($invoiceList)):
              foreach($invoiceList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
               <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
               <td data-title="Nodal Officer"><?= !empty($row->contact_user_name)? htmlspecialchars($row->contact_user_name)."<br> ".htmlspecialchars($row->contact_user_mobile):'';   ?> </td>
              
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>



      <!-- ================== KML ================== -->
      <?php if ($type=='klmUploaded' ): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th>Total KML</th>
       

              
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($kmlList)):
              foreach($kmlList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title="Total KML" class="openModalPopup2" data-project_id="<?= $row->project_id; ?>" data-type='total_kml' data-project_title="<?= $row->project_title; ?>"><?= !empty($row->kml_count)? htmlspecialchars($row->kml_count):'';   ?> </td>
        
              
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>
      <!-- ================== KML (on click total kml) ================== -->
              <?php if ($type=='total_kml' ): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>Name</th>
              <th>File Type</th>
              <th>KML File</th>
              <th>Updated Date</th>
              <th>Updated Days </th>
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($totalKMLList)):
              foreach($totalKMLList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="Name"> <?= htmlspecialchars($row->name);?> </td>
               <td data-title="File Type"> <?= htmlspecialchars($row->location_file_type);?> </td>
                <td data-title="kml"> <?php if (!empty($row->location_data)) { ?>
               <a href="<?= base_url('uploads/location_document/' . $row->location_data); ?>" target="_blank">
                 <i class="fa fa-file-word-o" aria-hidden="true"></i>
               </a>
             <?php } ?></td>
              <td data-title="Updated Date"><?= !empty($row->updated_on)? htmlspecialchars($row->updated_on):'';   ?> </td>
              <td data-title="Updated Days"><?= !empty($row->kml_days)? htmlspecialchars($row->kml_days):'';   ?> </td>
              
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>
       <!-- ================== KML (Pending) ================== -->

                 <?php if ($type=='klmPending' ): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th> Nodal Officer</th>
             
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($kmlList)):
              foreach($kmlList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title="Nodal Officer"><?= !empty($row->contact_user_name)? htmlspecialchars($row->contact_user_name)."<br> ".htmlspecialchars($row->contact_user_mobile):'';   ?> </td>
              
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>

      <!-- ================== 10 Dependency NOC ================== -->
                     <?php if ($type=='distinctDependencyCreated' ||$type=='totalDependencyCreated' ||$type=='totalDependencyCompeted' ||$type=='totalDependencyPending'): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th>Dependency Type</th>
              <th>Dependency On </th>
              <th>Description </th>
              <th>Application or Communication Date </th>
              <th>Days Since Application </th>
              <th>Application or Communication Document </th>
              <th>Completion Date</th>
              <th>Completion Document</th>
              <th>Remark</th>
              <th>Status</th>

              
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($dependencyNOCList)):
              foreach($dependencyNOCList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title="Dependency Type"><?= !empty($row->noc_type_name)? htmlspecialchars($row->noc_type_name):'';   ?> </td>
              <td data-title="Dependency On"><?= !empty($row->dependency_department)? htmlspecialchars($row->dependency_department):'';   ?> </td>
              <td data-title="Description"><?= !empty($row->noc_description)? htmlspecialchars($row->noc_description):'';   ?> </td>
              <td data-title="Application or Communication Date"> <?= (!empty($row->noc_target_date) && $row->noc_target_date != '0000-00-00') ? htmlspecialchars($row->noc_target_date) : ''; ?> </td>
              <td data-title="Days Since Application"><?= !empty($row->application_days)? htmlspecialchars($row->application_days):'';   ?> </td>

              <td data-title="Application or Communication Document"> <?php if (!empty($row->noc_document_application)) { ?>
               <a href="<?= base_url('uploads/location_document/' . $row->noc_document_application); ?>" target="_blank">
                 <i class="fa fa-file-word-o" aria-hidden="true"></i>
               </a>
             <?php } ?></td>
             <td data-title="Completion Date"> <?= (!empty($row->noc_completion_date) && $row->noc_completion_date != '0000-00-00') ? htmlspecialchars($row->noc_completion_date) : ''; ?> </td>

              <td data-title="Completion Document"> <?php if (!empty($row->noc_document)) { ?>
               <a href="<?= base_url('uploads/location_document/' . $row->noc_document); ?>" target="_blank">
                 <i class="fa fa-file-word-o" aria-hidden="true"></i>
               </a>
             <?php } ?></td>
             
             <td data-title="Remark"><?= !empty($row->noc_remark)? htmlspecialchars($row->noc_remark):'';   ?> </td>
             <td data-title="Status"> <?= $row->noc_status == 0 ? 'Pending' : ($row->noc_status == 1 ? 'Completed' : '') ?> </td>
              
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>

            <?php if ($type=='projectWithNODependency' ): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th> Nodal Officer</th>
             
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($dependencyNOCList)):
              foreach($dependencyNOCList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title="Nodal Officer"><?= !empty($row->contact_user_name)? htmlspecialchars($row->contact_user_name)."<br> ".htmlspecialchars($row->contact_user_mobile):'';   ?> </td>
              
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>




      <!-- ================= BHUMIPOOJAN ===================== -->
              <?php if ($type=='projectReadyForBhumipoojan' ||$type=='bhumipoojanCompleted' ||$type=='projectReadyforLokarpan' ||$type=='lokarpanCompleted'): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th>Event Date</th>
              <th>Document </th>
              <th>Photos </th>
              <th>Remark </th>
              <th>Status </th>
              <th>Status Date </th>

              
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($bhumipoojanLokarpanList)):
              foreach($bhumipoojanLokarpanList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
                <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
                <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
                <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
               <td data-title="Event Date"><?= !empty($row->event_date)? htmlspecialchars($row->event_date):'';   ?> </td>
              <td data-title="Document"> <?php if (!empty($row->document)) { ?>
               <a href="<?= base_url('uploads/project_document/' . $row->document); ?>" target="_blank">
                 <i class="fa fa-file-word-o" aria-hidden="true"></i>
               </a>
             <?php } ?></td>
              <td data-title="Photos"> <?php if (!empty($row->photos)) { ?>
               <a href="<?= base_url('uploads/project_document/' . $row->photos); ?>" target="_blank">
                 <i class="fa fa-file-word-o" aria-hidden="true"></i>
               </a>
             <?php } ?></td>
              <td data-title="Remark"><?= !empty($row->remark)? htmlspecialchars($row->remark):'';   ?> </td>
              <td data-title="Status"> <?= $row->status == 1 ? 'Pending' : ($row->status == 2 ? 'Completed' : '') ?> </td>
              <td data-title="Status Date"><?= !empty($row->status_date)? htmlspecialchars($row->status_date):'';   ?> </td>
              
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>
 <!-- ================= BHUMIPOOJAN(not Marked) ===================== -->

           <?php if ($type=='projectwhereBhumipoojanLokarpanNotmarked' ): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th> Nodal Officer</th>
             
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($bhumipoojanLokarpanList)):
              foreach($bhumipoojanLokarpanList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title="Nodal Officer"><?= !empty($row->contact_user_name)? htmlspecialchars($row->contact_user_name)."<br> ".htmlspecialchars($row->contact_user_mobile):'';   ?> </td>
              
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>
      <!-- ================== 12 PROJECT PLAN ================== -->
     <?php if ($type=='workOrderissued' || $type=='ImplementStarted' || $type=='planCreated' ||$type=='planPending' || $type=='planIncorrect' ): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th> LOI/LOA Date (Days)</th>
              <th> Agreement Date (Days)</th>
              <th><?= $type == 'ImplementStarted' ? 'Notice to Commencement / Notice to proceed Date (Days)' : 'Work Order Date (Days)' ?></th>
              <th> Project Plan created Status</th>
              <th> Valid /Invalid Project Plan</th>
              <th>Verified Status </th>
              <th> Verified By</th>
              <th> Date of Verification (Days)</th>
              
             
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($projectPlanProgressList)):
              foreach($projectPlanProgressList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title="LOI/LOA Date (Days)"><?= !empty($row->loi_date)? htmlspecialchars($row->loi_date)." (".htmlspecialchars($row->loi_days).") ":'';   ?> </td>
              <td data-title="Agreement Date (Days)"><?= !empty($row->agreement_date)? htmlspecialchars($row->agreement_date)." (".htmlspecialchars($row->agreement_days).") ":'';   ?> </td>
              <td data-title="<?= $type == 'ImplementStarted' ? 'Notice to Commencement / Notice to proceed Date (Days)' : 'Work Order Date (Days)' ?>"><?= !empty($row->project_start_date) ? htmlspecialchars($row->project_start_date)." (".htmlspecialchars($row->implementation_start_days).") " : (!empty($row->work_order_issued_date) ? htmlspecialchars($row->work_order_issued_date)." (".htmlspecialchars($row->work_order_days).") " : '');   ?> </td>
              <td data-title="Project Plan created Status"><?= !empty($row->project_plan_created_or_pending)? htmlspecialchars($row->project_plan_created_or_pending):'';   ?> </td>
              <td data-title="Valid /Invalid Project Plan"><?= !empty($row->task_details['is_valid'])? htmlspecialchars($row->task_details['is_valid']):'';   ?> </td>
              <td data-title="Verified Status"><?= isset($row->approval_status) ? ($row->approval_status == 1 ? 'Yes' : ($row->approval_status == 0 ? 'No' : ''))  : '';  ?></td>
              <td data-title="Verified By"><?= !empty($row->user_full_name)? htmlspecialchars($row->user_full_name):'';   ?> </td>
              <td data-title="Date of Verification (Days)"><?= !empty($row->verified_on)? htmlspecialchars($row->verified_on)." (".htmlspecialchars($row->verified_day).") ":'';   ?> </td>
              
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>



         <!-- ================== Physical Progress Updated ====================== -->
          <?php if ($type=='Project_plan_verified' ): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th> Project Plan created Status</th>
              <th> Valid /Invalid Project Plan</th>
              <th>Verified Status </th>
              <th> Verified By</th>
              <th> Date of Verification (Days)</th>
              
             
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($projectPlanProgressList)):
              foreach($projectPlanProgressList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title=" Project Plan created Status"><?= !empty($row->project_plan_created_or_pending)? htmlspecialchars($row->project_plan_created_or_pending):'';   ?> </td>
              <td data-title="Valid /Invalid Project Plan"><?= !empty($row->task_details['is_valid'])? htmlspecialchars($row->task_details['is_valid']):'';   ?> </td>
              <td data-title="Verified Status"><?= isset($row->approval_status) ? ($row->approval_status == 1 ? 'Yes' : ($row->approval_status == 0 ? 'No' : ''))  : '';  ?></td>
              <td data-title="Verified By"><?= !empty($row->user_full_name)? htmlspecialchars($row->user_full_name):'';   ?> </td>
              <td data-title="Date of Verification (Days)"><?= !empty($row->verified_on)? htmlspecialchars($row->verified_on)." (".htmlspecialchars($row->verified_day).") ":'';   ?> </td>
              
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>

  <!-- ================== Physical Progress Updated (days 7 ,15 )====================== -->

    <?php if ($type=='physcialProgress7days' || $type=='physcialProgress8to15days' || $type=='physcialProgressMoreThan15days'  ): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th> Project Plan created Status</th>
              <th> Valid /Invalid Project Plan</th>
              <th>Verified Status </th>
              <th>Last Updated </th>
              <th> Updated By</th>
              <th> Days since Updated</th>
              
             
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($projectPlanProgressList)):
              foreach($projectPlanProgressList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title="Project Plan created Status"><?= !empty($row->project_plan_created_or_pending)? htmlspecialchars($row->project_plan_created_or_pending):'';   ?> </td>
              <td data-title="Valid /Invalid Project Plan"><?= !empty($row->task_details['is_valid'])? htmlspecialchars($row->task_details['is_valid']):'';   ?> </td>
              <td data-title="Verified Status"><?= isset($row->approval_status) ? ($row->approval_status == 1 ? 'Yes' : ($row->approval_status == 0 ? 'No' : ''))  : '';  ?></td>
              <td data-title="Last Updated"><?= !empty($row->physical_progress_last_updated_on)? htmlspecialchars($row->physical_progress_last_updated_on):'';   ?> </td>
              <td data-title=" Updated By"><?= !empty($row->user_full_name)? htmlspecialchars($row->user_full_name):'';   ?> </td>
              <td data-title=" Days since Updated"><?= !empty($row->verified_day)? htmlspecialchars($row->verified_day):'';   ?> </td>
              
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>



      <!-- ================= Design & Drawing ===================== -->
      <?php if ($type=='distinctDesignDrawing' ): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th>Total</th>
              <th>Pending </th>
              <th>Approved </th>
              <th>Rejected</th>
              
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($designDrawingList)):
              foreach($designDrawingList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td  data-title="Total" class="openModalPopup2" data-project_id="<?= $row->project_id; ?>" data-type='total_designDrawing' data-project_title="<?= $row->project_title; ?>"><?= !empty($row->total_designDrawing)? htmlspecialchars($row->total_designDrawing):'';   ?> </td>
              <td  data-title="Pending" class="openModalPopup2" data-project_id="<?= $row->project_id; ?>" data-type='pendingDesignDrawing' data-project_title="<?= $row->project_title; ?>"><?= !empty($row->pendingDesignDrawing)? htmlspecialchars($row->pendingDesignDrawing):'';   ?> </td>
              <td  data-title="Approved" class="openModalPopup2" data-project_id="<?= $row->project_id; ?>" data-type='approvedDesignDrawing' data-project_title="<?= $row->project_title; ?>"><?= !empty($row->approvedDesignDrawing)? htmlspecialchars($row->approvedDesignDrawing):'';   ?> </td>
              <td  data-title="Rejected" class="openModalPopup2" data-project_id="<?= $row->project_id; ?>" data-type='rejectedDesignDrawing' data-project_title="<?= $row->project_title; ?>"><?= !empty($row->rejectedDesignDrawing)? htmlspecialchars($row->rejectedDesignDrawing):'';   ?> </td>
           
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>

 <!-- ==================Design & Drawing (On click) ====================== -->

       <?php if ($type=='totalDesignDrawing' ||$type=='pendingDesignDrawing' ||$type=='approvedDesignDrawing' ||$type=='rejectedDesignDrawing'): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th>Remark</th>
              <th>Document </th>
              <th>Status </th>
              
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($designDrawingList)):
              foreach($designDrawingList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title="Remark"><?= !empty($row->design_drawing_remark)? htmlspecialchars($row->design_drawing_remark):'';   ?> </td>
              <td data-title="Document" data-title="Inspection Report"> <?php if (!empty($row->design_drawing_document)) { ?>
               <a href="<?= base_url('uploads/location_document/' . $row->design_drawing_document); ?>" target="_blank">
                 <i class="fa fa-file-word-o" aria-hidden="true"></i>
               </a>
             <?php } ?></td>
              <td data-title="Status"><?= isset($row->design_drawing_status) ? ($row->design_drawing_status == 1 ? 'Submitted' : ($row->design_drawing_status == 2 ? 'Approval Pending' : ($row->design_drawing_status == 3 ? 'Approved' : ($row->design_drawing_status == 4 ? 'Rejected' : '')))) : ''; ?> </td>
              
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>

       <!-- ==================Design & Drawing (No Design & Drawing) ====================== -->
        <?php if ($type=='NoDesignDrawing' ): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th> Nodal Officer</th>
             
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($designDrawingList)):
              foreach($designDrawingList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title="Nodal Officer"><?= !empty($row->contact_user_name)? htmlspecialchars($row->contact_user_name):'';   ?> </td>
              
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>


      <!-- ================= Contact Information  ===================== -->
                    <?php if ($type=='Directory' ): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th>Nodal Officer </th>
              <th>Finance Officer </th>
              <th>Engineer</th>
              <th>Contractor </th>
              <th>Consultant </th>
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($contactInformationList)):
              foreach($contactInformationList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title="Nodal Office"><?= ($row->contact_user_officer_type=='Nodal Officer')? htmlspecialchars($row->contact_user_name):'';   ?> </td>
              <td data-title="Finance Officer"><?= ($row->contact_user_officer_type=='Finance Officer')? htmlspecialchars($row->contact_user_name):'';   ?> </td>
              <td data-title="Engineer"><?= ($row->contact_user_officer_type=='Engineer')? htmlspecialchars($row->contact_user_name):'';   ?> </td>
              <td data-title="Contractor"><?= ($row->contact_user_officer_type=='Contractor')? htmlspecialchars($row->contact_user_name):'';   ?> </td>
              <td data-title="Consultant"><?= ($row->contact_user_officer_type=='Consultant')? htmlspecialchars($row->contact_user_name):'';   ?> </td>
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>

        <?php if ($type=='nodalOfficer' || $type == 'financeOfficer' ||$type=='engineer' || $type == 'contractor'||$type=='consultant' ): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th> Officer Name </th>
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($contactInformationList)):
              foreach($contactInformationList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title=" Officer Name"><?= !empty($row->contact_user_name)? htmlspecialchars($row->contact_user_name):'';   ?> </td>
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>


      <!-- ================= Manpower & Machinery  ===================== -->
             <?php if ($type=='mMCreated' || $type == 'mMUpdated7Days'): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th> Manpower Deployed </th>
              <th> Machinery Deployed </th>
              <th> Remark </th>
              <th> Updation Days </th>
              <th> Updation Date </th>
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($manpowerMachineryList)):
              foreach($manpowerMachineryList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title="Manpower Deployed" class="openModalPopup2" data-project_id="<?= $row->project_id; ?>" data-type='manmachinery' data-project_title="<?= $row->project_title; ?>" ><?= !empty($row->no_of_manpower)? htmlspecialchars($row->no_of_manpower):'';   ?> </td>
              <td data-title="Machinery Deployed"><?= !empty($row->no_of_machinery)? htmlspecialchars($row->no_of_machinery):'';   ?> </td>
              <td data-title="Remark"><?= !empty($row->manpower_machinery_remark)? htmlspecialchars($row->manpower_machinery_remark):'';   ?> </td>
              <td data-title="Updation Days"><?= !empty($row->mm_days)? htmlspecialchars($row->mm_days):'';   ?> </td>
              <td data-title="Updation Date"><?= !empty($row->manpower_machinery_date)? htmlspecialchars($row->manpower_machinery_date):'';   ?> </td>
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>
       <!-- ==================Manpower & Machinery(Not Updated Once) ====================== -->
        <?php if ($type=='mMPending' ): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th> Nodal Officer</th>
             
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($manpowerMachineryList)):
              foreach($manpowerMachineryList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title="Nodal Officer"><?= !empty($row->contact_user_name)? htmlspecialchars($row->contact_user_name):'';   ?> </td>
              
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>

      <!-- ================= Manpower & Machinery  on click ===================== -->

             <?php if ($type=='manmachinery'): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th> Manpower Deployed </th>
              <th> Machinery Deployed </th>
              <th> Remark </th>
              <th> Updation Days </th>
              <th> Updation Date </th>
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($ManMachineryList)):
              foreach($ManMachineryList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
          
              <td data-title="Manpower Deployed"><?= !empty($row->no_of_manpower)? htmlspecialchars($row->no_of_manpower):'';   ?> </td>
              <td data-title="Machinery Deployed"><?= !empty($row->no_of_machinery)? htmlspecialchars($row->no_of_machinery):'';   ?> </td>
              <td data-title="Remark"><?= !empty($row->manpower_machinery_remark)? htmlspecialchars($row->manpower_machinery_remark):'';   ?> </td>
              <td data-title="Updation Days"><?= !empty($row->remark_days)? htmlspecialchars($row->remark_days):'';   ?> </td>
              <td data-title="Updation Date"><?= !empty($row->last_remark_date)? htmlspecialchars($row->last_remark_date):'';   ?> </td>
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      <?php  endif; ?>


      <!-- ================= Land Acquisition ===================== -->

      <?php if (in_array($type, ['LARequired', 'LAStatusStarted', 'LAStatusToBeStarted', 'LAStatusPending','LATypePublic','LATypePrivate','LATypeBoth','LAArea','AquisitionAmount','CompensationAmount','LAProgress'])): ?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th> LA Required </th>
              <th> LA Status </th>
              <th> LA Type </th>
              <th> LA Area </th>
              <th> LA Acquisition Amount </th>
              <th> LA Compensation Amount </th>
              <th> LA Progress % </th>
              <th> LA Description </th>
              <th> Nodal Officer </th>
           
             
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($landAcquisitionList)):
              foreach($landAcquisitionList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank"> <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title="LA Required"><?= $row->land_acquisition_req == 1 ? 'Yes' : ($row->land_acquisition_req == 2 ? 'No' : ''); ?></td>
              <td data-title="LA Status"><?= isset($row->land_acquisition_status) ? ($row->land_acquisition_status == 1 ? 'Started' : ($row->land_acquisition_status == 2 ? 'To be Started' : ($row->land_acquisition_status == 3 ? 'Pending for Approval' : ''))) : ''; ?></td>
              <td data-title="LA Type"><?= isset($row->land_type) ? ($row->land_type == 1 ? 'Public' : ($row->land_type == 2 ? 'Private' : ($row->land_type == 3 ? 'Both' : ''))) : ''; ?></td>
              <td data-title="LA Area"><?= !empty($row->land_area)? htmlspecialchars($row->land_area_roundOff):'';   ?> </td>
              <td data-title="LA Acquisition Amount"><?= !empty($row->land_acquisition_amount)? htmlspecialchars($row->acquisition_amount):'';   ?> </td>
              <td data-title="LA Compensation Amount"><?= !empty($row->land_compensation_amount)? htmlspecialchars($row->compensation_amount):'';   ?> </td>
              <td data-title=" LA Progress % "><?= !empty($row->la_progress)? htmlspecialchars($row->la_progress):'';   ?> </td>
              <td data-title="LA Description"><?= !empty($row->land_description)? htmlspecialchars($row->land_description):'';   ?> </td>
              <td data-title=" Nodal Officer"><?= !empty($row->contact_user_name)? htmlspecialchars($row->contact_user_name):'';   ?> </td>
              
            
            </tr>
            <?php endforeach; endif; ?>

          </tbody>

        </table>
      <?php  endif; ?>


      <!-- ========================== Remark =========================== -->
        <?php if($type== 'NoRemark7' || $type== 'NoRemark15' || $type == 'allRemark'):?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th>District</th>
              <th>Department</th>
              <th>Agency</th>
              <th><?= $this->lang->line('project') ?></th>
              <th>Last Remark</th>
              <th>Last Remark Date</th>
              <th>Day Since last Remark</th>
              <th>Updated By</th>
              
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($RemarkList)):
              foreach($RemarkList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
               <td data-title="District"> <?= htmlspecialchars($row->district_name);?> </td>
               <td data-title="Department"> <?= htmlspecialchars($row->department);?> </td>
               <td data-title="Agency"> <?= htmlspecialchars($row->agency);?> </td>
              <td data-title="Project"><a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($row->project_id)); ?>" target="_blank">
                                                        <?= htmlspecialchars($row->project_title ?? '') ?> </a></td>
              <td data-title="Last Remark" class="openModalPopup2" data-project_id="<?= $row->project_id; ?>" data-type='lastRemark' data-project_title="<?= $row->project_title; ?>" > <?= htmlspecialchars($row->last_remark);?> </td>
              <td data-title="Last Remark Date"> <?= htmlspecialchars($row->last_remark_date);?> </td>
              <td data-title="Day Since last Remark"><?= !empty($row->remark_days)? htmlspecialchars($row->remark_days):'';   ?> </td>
              <td data-title="Updated By"> <?= !empty($row->user_full_name)? htmlspecialchars($row->user_full_name):'';?> </td>
            </tr>
            <?php endforeach; endif; ?>

          </tbody>

        </table>
      <?php  endif; ?>


      <!-- ============================== onclick on LastRemark =======================  -->
        <?php if($type== 'lastRemark' ):?>
        <table class=" table table-striped table-bordered dataTbl">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th> Remark</th>
              <th> Remark Date</th>
              <th>Day Since Remark</th>
              <th>Updated By</th>
              
            </tr> 
          </thead>
          <tbody>
            <?php 
            $s_no=0;
            if(!empty($lastRemarkList)):
              foreach($lastRemarkList as $row ):
                $s_no++;
            ?>
            <tr>
               <td data-title="Sr. No"><?= $s_no; ?></td>
              <td data-title="Remark"> <?= htmlspecialchars($row->project_remark);?> </td>
              <td data-title="Remark Date"> <?= htmlspecialchars($row->last_remark_date);?> </td>
              <td data-title="Day Since Remark"><?= !empty($row->remark_days)? htmlspecialchars($row->remark_days):'';   ?> </td>
              <td data-title="Updated By"> <?= !empty($row->user_full_name)? htmlspecialchars($row->user_full_name):'';?> </td>
            </tr>
            <?php endforeach; endif; ?>

          </tbody>

        </table>
      <?php  endif; ?>






      <!-- ================================= document uploaded ==============================  -->
       <?php if($type== 'documentUploaded' ):?>
        <div class="tab-pane fade show active mt-0" id="home" role="tabpanel">
              <!-- <div class="tab-panel-header">
                <h2 class="tab-title">Documents</h2>
              </div> -->
              <div class="tab-panel-content">
                <!--=========================== Project Approvals  ===========================================-->
                <div class="document-file-card bg-light-sky mb-2">
                  <div class="header-title-tab">
                    <h2><i class="fa-solid fa-file-import"></i>Project Approvals <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>

                  </div>
                  <div class="header-document-card card-hide">
                    <h3 class="subheading-project-title">
                      <span>
                        <i class="fa-solid fa-layer-group"></i><?= $this->lang->line('simhasth_committee_approval') ?>
                        <i class="fa-solid fa-chevron-up toggle-icon"></i>
                      </span>
                    </h3>
                    <!-- custom-card-border-green  custom-card-border-red -->

                    <div class="card-container">

                      <!-- Dummy cards -->
                      <?php foreach ($documentuploadedList['divisnalData'] as $divisnalValue) {
    $cardClass = ($divisnalValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
?>
                        <!-- Dummy cards -->
                        <div class="custom-card <?= $cardClass ?>">
                          <div class="card-top">
                            <a href="<?= !empty($divisnalValue->document_link) ? base_url($divisnalValue->document_link) : '#' ?>" target="_blank">
                              <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                            </a>
                          </div>
                          <div class="card-bottom">
                            <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $divisnalValue->project_title; ?></span></div>
                            <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $divisnalValue->agency_name; ?></span></div>
                            <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $divisnalValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                                !empty($divisnalValue->created_on) ? date("d-m-Y h:i:s A", strtotime($divisnalValue->created_on)) : '--';
                                                                                                                                                                ?></span></div>
                          </div>
                        </div>
                      <?php } ?>


                      <div class="full-div btn-toolbar justify-content-end">
                        <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="DivisionalCommitteeApproval" data-target="#viewAllModal">
                          <i class="fa-solid fa-eye"></i> View All
                        </button>
                      </div>
                    </div>
                  </div>
                  <div class="header-document-card card-hide">
                    <h3 class="subheading-project-title">
                      <span> <i class="fa-solid fa-layer-group"></i> <?= $this->lang->line('cs_committee_approval') ?><i class="fa-solid fa-chevron-up toggle-icon"></i></span>
                    </h3>
                    <div class="card-container">

                      <?php foreach ($documentuploadedList['csCommitteeData'] as $csCommitteeDataValue) {
                        $cardClass = ($csCommitteeDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                      ?>
                        <div class="custom-card  <?= $cardClass ?>">
                          <div class="card-top">
                            <a href="<?= !empty($csCommitteeDataValue->document_link) ? base_url($csCommitteeDataValue->document_link) : '#' ?>" target="_blank">
                              <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                            </a>
                          </div>
                          <div class="card-bottom">
                            <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $csCommitteeDataValue->project_title; ?></span></div>
                            <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $csCommitteeDataValue->agency_name; ?></span></div>
                            <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $csCommitteeDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                                !empty($csCommitteeDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($csCommitteeDataValue->created_on)) : '--';
                                                                                                                                                                ?></span></div>
                          </div>
                        </div>
                      <?php } ?>

                      <div class="full-div btn-toolbar justify-content-end">
                        <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="CSCommitteeApproval" data-target="#viewAllModal">
                          <i class="fa-solid fa-eye"></i> View All
                        </button>
                      </div>
                    </div>
                  </div>
                  <div class="header-document-card card-hide">
                    <h3 class="subheading-project-title">
                      <span> <i class="fa-solid fa-layer-group"></i> <?= $this->lang->line('mantri_parishad_approval') ?> <i class="fa-solid fa-chevron-up toggle-icon"></i></span>
                    </h3>
                    <div class="card-container">

                      <?php foreach ($documentuploadedList['mantriData'] as $mantriDataValue) {
                        $cardClass = ($mantriDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                      ?>
                        <div class="custom-card  <?= $cardClass ?>">
                          <div class="card-top">
                            <a href="<?= !empty($mantriDataValue->document_link) ? base_url($mantriDataValue->document_link) : '#' ?>" target="_blank">
                              <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                            </a>
                          </div>
                          <div class="card-bottom">
                            <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $mantriDataValue->project_title; ?></span></div>
                            <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $mantriDataValue->agency_name; ?></span></div>
                            <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $mantriDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                                !empty($mantriDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($mantriDataValue->created_on)) : '--';
                                                                                                                                                                ?></span></div>
                          </div>
                        </div>
                      <?php } ?>

                      <div class="full-div btn-toolbar justify-content-end">
                        <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="MantriParishadApproval" data-target="#viewAllModal">
                          <i class="fa-solid fa-eye"></i> View All
                        </button>
                      </div>
                    </div>
                  </div>

                  <div class="header-document-card card-hide">
                    <h3 class="subheading-project-title">
                      <span> <i class="fa-solid fa-layer-group"></i><?= $this->lang->line('sfc_efc_psc_approvals') ?> <i class="fa-solid fa-chevron-up toggle-icon"></i></span>
                    </h3>
                    <div class="card-container">
                      <?php foreach ($documentuploadedList['sfcData'] as $sfcDataValue) {
                        $cardClass = ($sfcDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                      ?>
                        <div class="custom-card  <?= $cardClass ?>">
                          <div class="card-top">
                            <a href="<?= !empty($sfcDataValue->document_link) ? base_url($sfcDataValue->document_link) : '#' ?>" target="_blank">
                              <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                            </a>
                          </div>
                          <div class="card-bottom">
                            <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $sfcDataValue->project_title; ?></span></div>
                            <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $sfcDataValue->agency_name; ?></span></div>
                            <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $sfcDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                                !empty($sfcDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($sfcDataValue->created_on)) : '--';
                                                                                                                                                                ?></span></div>
                          </div>
                        </div>
                      <?php } ?>

                      <div class="full-div btn-toolbar justify-content-end">
                        <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="sfdData" data-target="#viewAllModal">
                          <i class="fa-solid fa-eye"></i> View All
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <!--=========================== Detailed Project Report  ===========================================-->
                <div class="document-file-card bg-light-sky mb-2">
                  <div class="header-title-tab">
                    <h2><i class="fa-solid fa-file-import"></i>Detailed Project Report <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>

                  </div>
                  <div class="header-document-card card-hide">
                    <h3 class="subheading-project-title">
                      <span>
                        <i class="fa-solid fa-layer-group"></i> DPR Status
                        <i class="fa-solid fa-chevron-up toggle-icon"></i>
                      </span>
                    </h3>
                    <div class="card-container">

                      <?php foreach ($documentuploadedList['dprData'] as $dprDataValue) {
                        $cardClass = ($dprDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                      ?>
                        <div class="custom-card  <?= $cardClass ?>">
                          <div class="card-top">
                            <a href="<?= !empty($dprDataValue->document_link) ? base_url($dprDataValue->document_link) : '#' ?>" target="_blank">
                              <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                            </a>
                          </div>
                          <div class="card-bottom">
                            <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $dprDataValue->project_title; ?></span></div>
                            <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $dprDataValue->agency_name; ?></span></div>
                            <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $dprDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                                !empty($dprDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($dprDataValue->created_on)) : '--';
                                                                                                                                                                ?></span></div>
                          </div>
                        </div>
                      <?php } ?>

                      <div class="full-div btn-toolbar justify-content-end">
                        <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="dprData" data-target="#viewAllModal">
                          <i class="fa-solid fa-eye"></i> View All
                        </button>
                      </div>
                    </div>
                  </div>

                </div>
                <!--=========================== Technical / Administrative Approval ===========================================-->
                <div class="document-file-card bg-light-sky mb-2">
                  <div class="header-title-tab">
                    <h2><i class="fa-solid fa-file-import"></i>Technical / Administrative Approval <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>

                  </div>
                  <div class="header-document-card card-hide">
                    <h3 class="subheading-project-title">
                      <span>
                        <i class="fa-solid fa-layer-group"></i> Technical Sanction
                        <i class="fa-solid fa-chevron-up toggle-icon"></i>
                      </span>
                    </h3>
                    <div class="card-container">

                      <?php foreach ($documentuploadedList['TechnicalSanctionData'] as $TechnicalSanctionDataValue) {
                        $cardClass = ($TechnicalSanctionDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                      ?>
                        <div class="custom-card  <?= $cardClass ?>">
                          <div class="card-top">
                            <a href="<?= !empty($TechnicalSanctionDataValue->document_link) ? base_url($TechnicalSanctionDataValue->document_link) : '#' ?>" target="_blank">
                              <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                            </a>
                          </div>
                          <div class="card-bottom">
                            <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $TechnicalSanctionDataValue->project_title; ?></span></div>
                            <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $TechnicalSanctionDataValue->agency_name; ?></span></div>
                            <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $TechnicalSanctionDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                                !empty($TechnicalSanctionDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($TechnicalSanctionDataValue->created_on)) : '--';
                                                                                                                                                                ?></span></div>
                          </div>
                        </div>
                      <?php } ?>

                      <div class="full-div btn-toolbar justify-content-end">
                        <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="TechnicalSanction" data-target="#viewAllModal">
                          <i class="fa-solid fa-eye"></i> View All
                        </button>
                      </div>
                    </div>
                  </div>
                  <div class="header-document-card card-hide">
                    <h3 class="subheading-project-title">
                      <span> <i class="fa-solid fa-layer-group"></i> Administrative Sanction<i class="fa-solid fa-chevron-up toggle-icon"></i></span>
                    </h3>
                    <div class="card-container">
                      <?php foreach ($documentuploadedList['AdministrativeSanctionData'] as $AdministrativeSanctionDataValue) {
                        $cardClass = ($AdministrativeSanctionDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                      ?>
                        <div class="custom-card  <?= $cardClass ?>">
                          <div class="card-top">
                            <a href="<?= !empty($AdministrativeSanctionDataValue->document_link) ? base_url($AdministrativeSanctionDataValue->document_link) : '#' ?>" target="_blank">
                              <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                            </a>
                          </div>
                          <div class="card-bottom">
                            <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $AdministrativeSanctionDataValue->project_title; ?></span></div>
                            <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $AdministrativeSanctionDataValue->agency_name; ?></span></div>
                            <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $AdministrativeSanctionDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                                !empty($AdministrativeSanctionDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($AdministrativeSanctionDataValue->created_on)) : '--';
                                                                                                                                                                ?></span></div>
                          </div>
                        </div>
                      <?php } ?>

                      <div class="full-div btn-toolbar justify-content-end">
                        <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="AdministrativeSanction" data-target="#viewAllModal">
                          <i class="fa-solid fa-eye"></i> View All
                        </button>
                      </div>

                    </div>
                  </div>
                </div>
                <!--=========================== Tender Process ===========================================-->
                <div class="document-file-card bg-light-sky mb-2">
                  <div class="header-title-tab">
                    <h2><i class="fa-solid fa-file-import"></i>Tender Process <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>

                  </div>
                  <div class="header-document-card card-hide">
                    <h3 class="subheading-project-title">
                      <span>
                        <i class="fa-solid fa-layer-group"></i> Tender Published
                        <i class="fa-solid fa-chevron-up toggle-icon"></i>
                      </span>
                    </h3>
                    <div class="card-container">

                      <?php foreach ($documentuploadedList['TenderPublishedData'] as $TenderPublishedDataValue) {
                        $cardClass = ($TenderPublishedDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                      ?>
                        <div class="custom-card  <?= $cardClass ?>">
                          <div class="card-top">
                            <a href="<?= !empty($TenderPublishedDataValue->document_link) ? base_url($TenderPublishedDataValue->document_link) : '#' ?>" target="_blank">
                              <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                            </a>
                          </div>
                          <div class="card-bottom">
                            <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $TenderPublishedDataValue->project_title; ?></span></div>
                            <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $TenderPublishedDataValue->agency_name; ?></span></div>
                            <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $TenderPublishedDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                                !empty($TenderPublishedDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($TenderPublishedDataValue->created_on)) : '--';
                                                                                                                                                                ?></span></div>
                          </div>
                        </div>
                      <?php } ?>

                      <div class="full-div btn-toolbar justify-content-end">
                        <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="TenderPublished" data-target="#viewAllModal">
                          <i class="fa-solid fa-eye"></i> View All
                        </button>
                      </div>
                    </div>
                  </div>
                  <div class="header-document-card card-hide">
                    <h3 class="subheading-project-title">
                      <span> <i class="fa-solid fa-layer-group"></i> Financial Sanction<i class="fa-solid fa-chevron-up toggle-icon"></i></span>
                    </h3>
                    <div class="card-container">
                      <?php foreach ($documentuploadedList['FinancialSanctionData'] as $FinancialSanctionDataValue) {
                        $cardClass = ($FinancialSanctionDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                      ?>
                        <div class="custom-card  <?= $cardClass ?>">
                          <div class="card-top">
                            <a href="<?= !empty($FinancialSanctionDataValue->document_link) ? base_url($FinancialSanctionDataValue->document_link) : '#' ?>" target="_blank">
                              <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                            </a>
                          </div>
                          <div class="card-bottom">
                            <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $FinancialSanctionDataValue->project_title; ?></span></div>
                            <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $FinancialSanctionDataValue->agency_name; ?></span></div>
                            <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $FinancialSanctionDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                                !empty($FinancialSanctionDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($FinancialSanctionDataValue->created_on)) : '--';
                                                                                                                                                                ?></span></div>
                          </div>
                        </div>
                      <?php } ?>

                      <div class="full-div btn-toolbar justify-content-end">
                        <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="FinancialSanction" data-target="#viewAllModal">
                          <i class="fa-solid fa-eye"></i> View All
                        </button>
                      </div>

                    </div>
                  </div>
                </div>
                <!--=========================== Contractor Onboarding ===========================================-->
                <div class="document-file-card bg-light-sky mb-2">
                  <div class="header-title-tab">
                    <h2><i class="fa-solid fa-file-import"></i>Contractor Onboarding <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>

                  </div>
                  <div class="header-document-card card-hide">
                    <h3 class="subheading-project-title">
                      <span>
                        <i class="fa-solid fa-layer-group"></i>LOI Issued
                        <i class="fa-solid fa-chevron-up toggle-icon"></i>
                      </span>
                    </h3>
                    <div class="card-container">

                      <?php foreach ($documentuploadedList['LOIIssuedData'] as $LOIIssuedDataValue) {
                        $cardClass = ($LOIIssuedDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                      ?>
                        <div class="custom-card  <?= $cardClass ?>">
                          <div class="card-top">
                            <a href="<?= !empty($LOIIssuedDataValue->document_link) ? base_url($LOIIssuedDataValue->document_link) : '#' ?>" target="_blank">
                              <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                            </a>
                          </div>
                          <div class="card-bottom">
                            <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $LOIIssuedDataValue->project_title; ?></span></div>
                            <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $LOIIssuedDataValue->agency_name; ?></span></div>
                            <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $LOIIssuedDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                                !empty($LOIIssuedDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($LOIIssuedDataValue->created_on)) : '--';
                                                                                                                                                                ?></span></div>
                          </div>
                        </div>
                      <?php } ?>

                      <div class="full-div btn-toolbar justify-content-end">
                        <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="LOIIssued" data-target="#viewAllModal">
                          <i class="fa-solid fa-eye"></i> View All
                        </button>
                      </div>
                    </div>
                  </div>
                  <div class="header-document-card card-hide">
                    <h3 class="subheading-project-title">
                      <span> <i class="fa-solid fa-layer-group"></i>Agreement Signed<i class="fa-solid fa-chevron-up toggle-icon"></i></span>
                    </h3>
                    <div class="card-container">
                      <?php foreach ($documentuploadedList['AgreementSignedData'] as $AgreementSignedDataValue) {
                        $cardClass = ($AgreementSignedDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                      ?>
                        <div class="custom-card  <?= $cardClass ?>">
                          <div class="card-top">
                            <a href="<?= !empty($AgreementSignedDataValue->document_link) ? base_url($AgreementSignedDataValue->document_link) : '#' ?>" target="_blank">
                              <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                            </a>
                          </div>
                          <div class="card-bottom">
                            <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $AgreementSignedDataValue->project_title; ?></span></div>
                            <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $AgreementSignedDataValue->agency_name; ?></span></div>
                            <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $AgreementSignedDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                                !empty($AgreementSignedDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($AgreementSignedDataValue->created_on)) : '--';
                                                                                                                                                                ?></span></div>
                          </div>
                        </div>
                      <?php } ?>

                      <div class="full-div btn-toolbar justify-content-end">
                        <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="AgreementSigned" data-target="#viewAllModal">
                          <i class="fa-solid fa-eye"></i> View All
                        </button>
                      </div>

                    </div>
                  </div>
                  <div class="header-document-card card-hide">
                    <h3 class="subheading-project-title">
                      <span> <i class="fa-solid fa-layer-group"></i>Work Order Issued<i class="fa-solid fa-chevron-up toggle-icon"></i></span>
                    </h3>
                    <div class="card-container">
                      <?php foreach ($documentuploadedList['WorkOrderIssuedData'] as $WorkOrderIssuedDataValue) {
                        $cardClass = ($WorkOrderIssuedDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                      ?>
                        <div class="custom-card  <?= $cardClass ?>">
                          <div class="card-top">
                            <a href="<?= !empty($WorkOrderIssuedDataValue->document_link) ? base_url($WorkOrderIssuedDataValue->document_link) : '#' ?>" target="_blank">
                              <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                            </a>
                          </div>
                          <div class="card-bottom">
                            <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $WorkOrderIssuedDataValue->project_title; ?></span></div>
                            <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $WorkOrderIssuedDataValue->agency_name; ?></span></div>
                            <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $WorkOrderIssuedDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                                !empty($WorkOrderIssuedDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($WorkOrderIssuedDataValue->created_on)) : '--';
                                                                                                                                                                ?></span></div>
                          </div>
                        </div>
                      <?php } ?>

                      <div class="full-div btn-toolbar justify-content-end">
                        <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="WorkOrderIssued" data-target="#viewAllModal">
                          <i class="fa-solid fa-eye"></i> View All
                        </button>
                      </div>

                    </div>
                  </div>
                </div>
                <!--=========================== Design & Drawing ===========================================-->
                <div class="document-file-card bg-light-sky mb-2">
                  <div class="header-title-tab">
                    <h2><i class="fa-solid fa-file-import"></i>Design & Drawing <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>

                  </div>
                  <div class="header-document-card card-hide">
                    <h3 class="subheading-project-title">
                      <span>
                        <i class="fa-solid fa-layer-group"></i> Design & Drawing
                        <i class="fa-solid fa-chevron-up toggle-icon"></i>
                      </span>
                    </h3>
                    <div class="card-container">

                      <?php
                      foreach ($documentuploadedList['ProjectDesignDrawingData'] as $ProjectDesignDrawingDataValue) {
                        $cardClass = ($ProjectDesignDrawingDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                      ?>
                        <div class="custom-card  <?= $cardClass ?>">
                          <div class="card-top">
                            <a href="<?= !empty($ProjectDesignDrawingDataValue->design_drawing_document) ? base_url('uploads/location_document/' . $ProjectDesignDrawingDataValue->design_drawing_document) : '#' ?>" target="_blank">
                              <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                            </a>
                          </div>
                          <div class="card-bottom">
                            <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $ProjectDesignDrawingDataValue->project_title; ?></span></div>
                            <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $ProjectDesignDrawingDataValue->agency_name; ?></span></div>
                            <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $ProjectDesignDrawingDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                                !empty($ProjectDesignDrawingDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($ProjectDesignDrawingDataValue->created_on)) : '--';
                                                                                                                                                                ?></span></div>
                          </div>
                        </div>
                      <?php } ?>

                      <div class="full-div btn-toolbar justify-content-end">
                        <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="DesignDrawing" data-target="#viewAllModal">
                          <i class="fa-solid fa-eye"></i> View All
                        </button>
                      </div>
                    </div>
                  </div>

                </div>
                <!--=========================== Mislenious Project Documents (Other Documents) ==========================================-->
                <div class="document-file-card bg-light-sky mb-2">
                  <div class="header-title-tab">
                    <h2><i class="fa-solid fa-file-import"></i>Mislenious Project Documents (Other Documents) <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>

                  </div>
                  <div class="header-document-card card-hide">
                    <h3 class="subheading-project-title">
                      <span>
                        <i class="fa-solid fa-layer-group"></i> Othet Document
                        <i class="fa-solid fa-chevron-up toggle-icon"></i>
                      </span>
                    </h3>
                    <div class="card-container">

                      <?php
                      foreach ($documentuploadedList['ProjectOtherDocumentsData'] as $ProjectOtherDocumentsDataValue) {
                        $cardClass = ($ProjectOtherDocumentsDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                      ?>
                        <div class="custom-card  <?= $cardClass ?>">
                          <div class="card-top">
                            <a href="<?= !empty($ProjectOtherDocumentsDataValue->document_name) ? base_url('uploads/location_document/' . $ProjectOtherDocumentsDataValue->document_name) : '#' ?>" target="_blank">
                              <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                            </a>
                          </div>
                          <div class="card-bottom">
                            <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $ProjectOtherDocumentsDataValue->project_title; ?></span></div>
                            <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $ProjectOtherDocumentsDataValue->agency_name; ?></span></div>
                            <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $ProjectOtherDocumentsDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                                !empty($ProjectOtherDocumentsDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($ProjectOtherDocumentsDataValue->created_on)) : '--';
                                                                                                                                                                ?></span></div>
                          </div>
                        </div>
                      <?php } ?>

                      <div class="full-div btn-toolbar justify-content-end">
                        <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="OtherDocument" data-target="#viewAllModal">
                          <i class="fa-solid fa-eye"></i> View All
                        </button>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>

        <?php  endif; ?>

  </div>

