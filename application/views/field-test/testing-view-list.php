<div class="container-fluid">
  <div class="row">
    
    <!-- Left Column: Project Table -->
    <div class="col-md-6">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Assigned Projects</h5>
          <div class="table-responsive">
            <table id="tableFirst" class="table table-striped table-bordered task_table_list">
              <thead>
                <tr>
                  <th class="text-center"><?= $this->lang->line('s_no') ?></th>
                  <th><?= $this->lang->line('project') ?></th>
                  <th>Testing Agency</th>
                  <th>Testing Category</th>
                  <th>Officer Name , Designation, Office </th>
                  <th>Number Of Submitted Report</th>
                  <th>Assigned BY</th>
                  <th>Alloted Date</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $s_no = 1;
                if (!empty($listData)) {
                  foreach ($listData as $row) {
                    $agencyName = getAgencyNameById($row->officer_agency);
                    $assignedByName = !empty($row->created_by) ? getUserDetailsByUserId($row->created_by) : '';
                ?>
                    <tr>
                      <td class="text-center"><?= $s_no++; ?></td>
                      <td>  <a href="javascript:void(0);" id="<?= $row->id ?>" class="allotmentId"  ><?= htmlspecialchars($row->project_title); ?></a></td>
                      <td><?= htmlspecialchars($row->testing_agency_name); ?></td>
                      <td><?= htmlspecialchars($row->field_test_category_name); ?></td>
                      <td><?= htmlspecialchars($row->officer_name); ?>, <?= htmlspecialchars($row->officer_designation); ?>, <?= htmlspecialchars($agencyName); ?></td>
                      <td>
                        <a href="javascript:void(0);" 
                           class="text-primary view-report-count" 
                           data-toggle="modal" data-target="#viewReportsModal"
                           data-testingallotmentsid="<?= $row->id ?>">
                           <?= $row->report_count; ?>
                        </a>
                      </td>
                      <td><?= !empty($assignedByName->user_full_name) ? htmlspecialchars($assignedByName->user_full_name) : '' ?></td>
                      <td><?= !empty($row->created_on) ? date('d-m-Y', strtotime($row->created_on)) : '' ?></td>
                    </tr>
                <?php
                  }
                } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Column: Map on Top, Table Below -->
    <div class="col-md-6">
      <div class="card mb-3">
        <div class="card-body p-0">
          <div id="googleMap" style="height: 300px; width: 100%;"></div>
        </div>
      </div>

      <div class="card">
        <div class="card-body p-0">
          <div class="table-responsive">
            <table id="mapTable" class="table table-striped table-bordered">
              <thead>
                        <tr>
                            <th>Project Name</th>
                            <th>Testing Category</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Testing Report</th>
                            <th>Testing Photo</th>
                            <th>Remark</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if(!empty($testingReportData)): ?>
                        <?php foreach($testingReportData as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row->project_title); ?></td>
                                <td><?= htmlspecialchars($row->field_test_category_name); ?></td>
                                <td><?= !empty($row->start_date) ? date('d-m-Y', strtotime($row->start_date)) : ''; ?></td>
                                <td><?= !empty($row->end_date) ? date('d-m-Y', strtotime($row->end_date)) : ''; ?></td>
                                <td>
                                    <?php if(!empty($row->testing_report)): ?>
                                        <a href="<?= base_url('uploads/location_document/'.$row->testing_report); ?>" target="_blank">View PDF</a>
                                    <?php endif; ?>
                                </td>
                                <td>
                                        <a href="javascript:void(0);" 
                                        class="view-testing-photos text-primary" 
                                          data-toggle="modal" data-target="#photoModal"
                                        data-testingallotmentsreportid="<?= $row->id ?>">
                                        View Photos
                                        </a>
                                    </td>
                               <td>
                                    <span class="remark-truncated" title="<?= htmlspecialchars($row->remarks); ?>">
                                        <?= htmlspecialchars($row->remarks); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center">No records found.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>

            </table>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>


 

<div class="modal simastha-modal fade" id="viewReportsModal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title">Submitted Reports</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" style="color:#fff;">&times;</span>
        </button>
      </div>
      <div class="modal-body">
       
          <div id="submittedReportsBody"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>




<!-- Photo Modal -->
<div class="modal fade" id="photoModal" tabindex="-1" role="dialog" aria-labelledby="photoModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="photoModalLabel">Testing Photos</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" style="color:#fff;">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="photoModalBody" style="display:flex; flex-wrap:wrap; gap:10px;">
        <!-- Photos will be appended here dynamically -->
      </div>
    </div>
  </div>
</div>

