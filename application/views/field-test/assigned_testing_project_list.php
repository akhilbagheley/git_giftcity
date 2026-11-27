<table id="tableFirst" class="datatable table table-striped table-bordered task_table_list">
              <thead>
                <tr>
                 <th style="width: 5%;" class="text-center"><?= $this->lang->line('s_no') ?></th>
                  <th style="width: 40%;" class="text-left"><?= $this->lang->line('project') ?></th>
                  <th style="width: 10%;" class="text-left">Testing Category</th>
                  <th style="width: 10%;" class="text-left">Testing Agency</th>
                  <th style="width: 20%;" class="text-left">Officer Name , Designation, Office </th>
                  <th style="width: 20%;" class="text-left">Number Of Submitted Report</th>
                  <th style="width: 10%;" class="text-left">Assigned BY</th>
                  <th style="width: 10%;" class="text-left">Alloted Date</th>
                   <th style="width: 5%;" class="text-center"> <?= $this->lang->line('action') ?> </th>
                </tr>
              </thead>
              <tbody>
                  <?php
                  $s_no = 1;
                  if (!empty($AssignedProjectData)) {
                      foreach ($AssignedProjectData as $row) {
                          // Officer ke agency name nikalna agar chahiye toh
                          // Agar getAgencyNameById function available hai
                          $agencyName = getAgencyNameById($row->officer_agency);

                          // Assigned By (assuming created_by field hai)
                          $assignedByName = '';
                          if (!empty($row->created_by)) {
                              $assignedByName = getUserDetailsByUserId($row->created_by);  // Agar aisa function available hai
                          }
                          ?>
                          <tr>
                              <td class="text-center"><?= $s_no++; ?></td>
                              <td><?= htmlspecialchars($row->project_title); ?></td>
                              <td><?= htmlspecialchars($row->field_test_category_name); ?></td>
                              <td><?= htmlspecialchars($row->testing_agency_name); ?></td>
                              <td><?= htmlspecialchars($row->officer_name); ?>, <?= htmlspecialchars($row->officer_designation); ?>, <?= htmlspecialchars($agencyName); ?>
                              </td>
                              <td>
                                <a href="javascript:void(0);" 
                                  class="text-primary view-report-count" 
                                     data-toggle="modal" data-target="#viewReportsModal"
                                  data-testingallotmentsid="<?= $row->id ?>">
                                  <?= $row->report_count; ?>
                                </a>
                              </td>
                              <td><?= htmlspecialchars($assignedByName->user_full_name); ?></td>
                              <td><?= !empty($row->created_on) ? date('d-m-Y', strtotime($row->created_on)) : '' ?></td>
                              <td>
                                      <a href="javascript:void(0);"
                                        class="btn btn-sm btn-primary Submit-testing-report"
                                         data-toggle="modal" data-target="#addModal"
                                        data-projectname="<?= htmlspecialchars($row->project_title) ?>"
                                        data-testingallotmentsid="<?= $row->id ?>">
                                        Submit Report
                                      </a>
                              </td>
                          </tr>
                          <?php
                      }
                  } 
                  ?>
                  </tbody>

            </table>


<div class="modal simastha-modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
    <form method="post" action="" class="needs-validation" id="addForm" enctype="multipart/form-data" novalidate>
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="addModalLabel">Submit Testing Project Report</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true" style="color:#fff;">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <h4 id="projectname" class="mb-3"></h4>
          <input type="hidden" name="testing_allotments_id" id="testing_allotments_id">
          <input type="hidden" name="project_id" id="project_id">

          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Start Date of Testing</label>
              <input type="date" class="form-control" name="start_date" required>
            </div>
            <div class="form-group col-md-6">
              <label>End Date of Testing</label>
              <input type="date" class="form-control" name="end_date" required>
            </div>
          </div>

          <div class="form-group">
            <label>Location of Testing (Upload KML Only)</label>
            <input type="file" class="form-control" name="location_kml" accept=".kml" required>
          </div>

          <div class="form-group">
            <label>Testing Photos</label>
            <input type="file" class="form-control" name="testing_photos[]" accept="image/*" multiple>
          </div>

          <div class="form-group">
            <label>Upload Testing Report (PDF only, max 20MB)</label>
            <input type="file" class="form-control" name="testing_report" accept="application/pdf">
          </div>

          <div class="form-group">
            <label>Testing Remarks</label>
            <textarea class="form-control" name="testing_remarks" rows="3"></textarea>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" id="SaveTestingReportData" class="btn btn-primary">Submit Report</button>
        </div>
      </div>
    </form>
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

