 <table id="tableFirst" class=" table table-striped table-bordered task_table_list">
              <thead>
                <tr>
                  <th class="text-center"><?= $this->lang->line('s_no') ?></th>
                  <th class="text-left">Officer Name , Designation, Office </th>
                   <th class="text-left"><?= $this->lang->line('project') ?></th>
                  <th class="text-left">Department</th>
                  <th class="text-left">Executing Department</th>
                  
                  <th class="text-left">Number of Submited Report</th>
                  <th class="text-left">Number of Action Taken</th>

                </tr>


              </thead>
              <tbody>
                  <?php
                  $s_no = 1;
                  if (!empty($listData)) {
                      foreach ($listData as $row) {
                         $agencyName = getAgencyNameById($row->officer_agency);

                          // Assigned By (assuming created_by field hai)
                          $assignedByName = '';
                          if (!empty($row->created_by)) {
                              $assignedByName = getUserDetailsByUserId($row->created_by);  // Agar aisa function available hai
                          }
                          ?>
                          <tr>
                              <td data-title="<?= $this->lang->line('s_no') ?>" class="text-center"><?= $s_no++; ?></td>
                              <td data-title="Officer Name , Designation, Office"><?= htmlspecialchars($row->officer_name); ?>, <?= htmlspecialchars($row->officer_designation); ?>, <?= htmlspecialchars($agencyName); ?>
                              <td data-title="<?= $this->lang->line('project') ?>"><?= $row->project_title;?></td>
                              <td data-title="Department"><?= getAgencyNameById($row->department_id);?></td>
                              <td data-title="Agency"><?= getAgencyNameById($row->agency_id);?></td>
                             
                            
                             <td data-title="Number of Submited Report"><a href="javascript:void(0);"  class="view-inspections"  data-toggle="modal" data-target="#inspectionModal"    data-type="completed"
                              data-project="<?= $row->project_id; ?>"
                              data-officer="<?= $row->officer_id; ?>"                             
                             ><?= $row->total_reports_submitted;?></a></td>

                              <td data-title="Number of Action Taken"><?= $row->action_taken_completed;?></td>
                            
                          </tr>
                          <?php
                      }
                  } 
                  ?>
                  </tbody>

            </table>




<div class="modal simastha-modal fade" id="inspectionModal" tabindex="-1" role="dialog"  aria-labelledby="inspectionModalLabel" aria-hidden="true"  data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="inspectionModalLabel">Inspection Details </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                     <span>×</span>
                 </button>
            </div>
            <div class="modal-body">
                <div id="inspectionDetails">
                    <p class="text-center">Loading...</p>
                </div>
            </div>
        </div>
    </div>
</div>