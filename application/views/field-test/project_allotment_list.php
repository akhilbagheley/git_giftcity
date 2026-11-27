 <table id="tableFirst" class=" table table-striped table-bordered task_table_list">
   <thead>
     <tr>
       <th style="width: 5%;" class="text-center"><?= $this->lang->line('s_no') ?></th>
       <th style="width: 40%;" class="text-left"><?= $this->lang->line('project') ?></th>
       <th style="width: 10%;" class="text-left">Testing Agency</th>
       <th style="width: 10%;" class="text-left">Testing Category</th>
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
      if (!empty($listData)) {
        foreach ($listData as $row) {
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
           <td><?= htmlspecialchars($row->testing_agency_name); ?></td>
           <td><?= htmlspecialchars($row->field_test_category_name); ?></td>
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
               class="btn btn-sm btn-danger delete-testing"
               data-id="<?= $row->id ?>">
               Delete
             </a>
           </td>
         </tr>
     <?php
        }
      }
      ?>
   </tbody>

 </table>





 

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

