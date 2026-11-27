  <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar ">

<!--================================== Alloted Completed Section ====================================-->


  <?php if($type=='allotedProjectList'){ ?>
    <table id="" class="table table-striped table-bordered dataTableClass">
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
        if (!empty($allotedProject)) {
          foreach ($allotedProject as $row) {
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

<!--================================== Alloted Pending Section ====================================-->



    <?php if($type=='allotmentPendingProjectList'){ ?>
    <table id="" class="table table-striped table-bordered dataTableClass">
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
    <table id="" class="table table-striped table-bordered dataTableClass">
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
                          $photos = get_inspection_photos_by_inspection_report_id($row->id);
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
    <table id="" class="table table-striped table-bordered dataTableClass">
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
        <table id="" class="table table-striped table-bordered dataTableClass">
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
        <table id="" class="table table-striped table-bordered dataTableClass">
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
        <table id="" class="table table-striped table-bordered dataTableClass">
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
        <table id="" class="table table-striped table-bordered dataTableClass">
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

        <?php if($type=='showCauseNoticeTable'){ ?>

         <table id="tableFirst" class=" table table-striped table-bordered dataTableClass">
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
              <!-- <th>SCN Response By</th> -->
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

                  <!-- <td data-title="SCN Response By">
                    <?= !empty($row->scn_response_user_details) ? htmlspecialchars($row->scn_response_user_details) : ''; ?>
                  </td> -->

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



  </div>

