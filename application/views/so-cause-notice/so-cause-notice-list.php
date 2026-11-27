<div class="media-bg-light media-top-card mb-3" id="scnSummaryBoxes">
  <div class="container-fluid">
    <div class="media-card-wrapper">

      <!-- Total SCNs -->
      <div class="media-card">
        <a href="javascript:void(0);" class="media-count-title stretched-link">Total SCNs</a>
        <div class="icon-toolbar-count">
          <span class="media-count-no" id="totalSCN"><?= $countData->total_scn; ?></span>
          <i class="mdi mdi-file-document-multiple media-card-icon text-success"></i>
        </div>
      </div>

      <!-- Completed Responses -->
      <div class="media-card">
        <a href="javascript:void(0);" class="media-count-title stretched-link">Completed Responses</a>
        <div class="icon-toolbar-count">
          <span class="media-count-no" id="completedResponse"><?= $countData->completed_scn; ?></span>
          <i class="mdi mdi-check-circle media-card-icon text-primary"></i>
        </div>
      </div>

      <!-- Pending Responses -->
      <div class="media-card">
        <a href="javascript:void(0);" class="media-count-title stretched-link">Pending Responses</a>
        <div class="icon-toolbar-count">
          <span class="media-count-no" id="pendingResponse"><?= $countData->total_scn - $countData->completed_scn; ?></span>
          <i class="mdi mdi-timer-sand media-card-icon text-warning"></i>
        </div>
      </div>

      <!-- Pending Responses -->
      <div class="media-card">
        <a href="javascript:void(0);" class="media-count-title stretched-link">SCN Closer</a>
        <div class="icon-toolbar-count">
          <span class="media-count-no" id="pendingResponse"><?= $countData->scn_closer_count ; ?></span>
         <i class="mdi mdi-lock media-card-icon text-warning"></i>

        </div>
      </div>

    </div>
  </div>
</div>

<div class="container-fluid funds-report-cards">
  <div class="card mb-3 ">
    <div class="card-header card-toolbar">
      <h2 class="card-title">
        Show Cause Notice Lists
      </h2>
      <!-- <div class="btn-header-toolbar">
        <a href="javascript:void(0);" class="btn btn-primary download-excel-btn">
          <i class="fas fa-file-excel"></i>
          <span class="btn-text">Download Excel</span>
        </a>
      </div> -->
    </div>
    <div class="card-body">
      <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar">
        <table id="tableFirst" class=" table table-striped table-bordered">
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
              <th class="d-none">SCN Response By</th>

              <th>SCN Closer Date</th>
              <th>SCN Closer Document</th>
              <th>SCN Closer Remark</th>
              <th>SCN Closed By</th>

              <th>Status</th>
              <th><?= $this->lang->line('action') ?></th> 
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
                   <?= (!empty($row->allotment_start_date) && $row->allotment_start_date !== '0000-00-00') 
                              ? date('d-m-Y', strtotime($row->allotment_start_date)) 
                              : '' ?>
                          -
                          <?= (!empty($row->allotment_end_date) && $row->allotment_end_date !== '0000-00-00') 
                              ? date('d-m-Y', strtotime($row->allotment_end_date)) 
                              : '' ?>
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

                  <td data-title="SCN Response By" class="d-none">
                    <?= !empty($row->scn_response_user_details) ? htmlspecialchars($row->scn_response_user_details) : ''; ?>
                  </td>



                  <td data-title="SCN Closer Date">
                    <?= !empty($row->closed_date) ? date('d-m-Y', strtotime($row->closed_date)) : '' ?>
                  </td>

                  <td data-title="SCN Closed Document">
                    <?php if (!empty($row->upload_signed_document)) { ?>
                      <a href="<?= base_url('uploads/inspection_document/' . $row->upload_signed_document); ?>" target="_blank">
                        <i class="fa fa-file-word-o" aria-hidden="true"></i>
                      </a>
                    <?php } ?>
                  </td>

                  <td data-title="SCN Close Remark">
                    <?= !empty($row->scn_close_remark) ? htmlspecialchars($row->scn_close_remark) : ''; ?>
                  </td>

                  <td data-title="SCN Closed By">
                    <?= !empty($row->closed_by) ? htmlspecialchars($row->closed_by) : ''; ?>
                  </td>

                  <td data-title="Response Status">

                    <?php
                            if ($row->scn_close_status == 1) {
                                echo '<span class="badge bg-success text-white">SCN Closed</span>';
                            } else {
                                echo ($row->scn_response_status == 1)
                                    ? '<span class="badge bg-primary text-white">Respons Submited</span>'
                                    : '<span class="badge bg-warning text-dark"> Response Pending</span>';
                            }
                            ?>
                  </td>

                  <td data-title="Action">
                    <div class="tbl-btn-toolbar tooltip-toolbar">

                      <?php $hasPermission = userPermission('edit_scn');
                      if ($hasPermission) { ?>

                        <!-- Edit SCN -->
                        <a href="<?= base_url('SoCauseNotice/addnewsocausenoticelist/' . encrypt($row->id)); ?>"
                          data-title="Edit SCN"
                          class="btn-icon text-primary tooltip-text">
                          <i class="fas fa-edit"></i>
                        </a>

                        <?php
                        // Determine label + icon
                        $label = ($row->scn_response_status == 1) ? 'Edit Response' : 'Add Response';
                        $icon  = ($row->scn_response_status == 1) ? 'fa-pencil-alt' : 'fa-plus-circle';
                        ?>

                        <!-- Add/Edit Response -->
                        <a href="javascript:void(0);"
                          class="btn-icon text-success add-response-btn tooltip-text"
                          data-title="<?= $label; ?>"
                          data-id="<?= $row->id ?>"
                          data-project="<?= htmlspecialchars($row->project_title); ?>"
                          data-officer="<?= htmlspecialchars($row->scn_created_officer_name); ?>"
                          data-designation="<?= htmlspecialchars($row->scn_created_officer_designation); ?>"
                          data-start="<?= $row->allotment_start_date ?>"
                          data-end="<?= $row->allotment_end_date ?>"
                          data-release="<?= $row->scn_release_date ?>"
                          data-scn_document="<?= !empty($row->scn_document) ? base_url('uploads/inspection_document/' . $row->scn_document) : ''; ?>"
                          data-subject="<?= htmlspecialchars($row->subject); ?>"
                          data-remark="<?= htmlspecialchars($row->scn_remark); ?>"
                          data-scn_response_date="<?= $row->scn_response_date ?>"
                          data-scn_response_remark="<?= $row->scn_response_remark ?>"
                          data-scn_response_document="<?= !empty($row->scn_response_document) ? base_url('uploads/inspection_document/' . $row->scn_response_document) : ''; ?>">
                          <i class="fas <?= $icon ?>"></i>
                        </a>

                            <?php if($row->scn_response_status == 1){?>

                             <?php if($row->scn_close_status == 1){?>
                            <a href="javascript:void(0);"   class="btn-icon text-success scn-closer-btn tooltip-text"
                            data-title="SCN Closer"   data-id="<?= $row->id ?>" >
                              <i class="fas fa-lock me-1"></i> </a>
                            <?php } else { ?>

                               <a href="javascript:void(0);"   class="btn-icon text-success scn-closer-btn tooltip-text"
                            data-title="SCN Closer"   data-id="<?= $row->id ?>" >
                              <i class="fas fa-lock-open me-1"></i> </a>
                          <?php } } ?>


                      <?php } ?>

                    </div>
                  </td>

                </tr>

            <?php
              }
            }
            ?>
          </tbody>

        </table>
      </div>
    </div>
  </div>

</div>