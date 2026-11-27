 <table id="tableFirst" class=" table table-striped table-bordered task_table_list">
              <thead>
                <tr>
                  <th  style="width: 5%;" class="text-center"><?= $this->lang->line('s_no') ?></th>
                  <th  style="width: 15%;" class="text-left"><?= $this->lang->line('department') ?></th>
                  <th  style="width: 15%;" class="text-left">Executing Department</th>
                  <th  style="width: 40%;" class="text-left"><?= $this->lang->line('project') ?></th>
                  <th  style="width: 40%;" class="text-left">Inspection Date </th>
                  <th  style="width: 40%;" class="text-left">Number Of Allotted Officer</th>
                  <th  style="width: 10%;" class="text-left"> Inspection Completed </th>
                  <th  style="width: 10%;" class="text-left">Last Inspection Done </th>
                  <th  style="width: 10%;" class="text-left">Action Taken Completed</th>
                  <th  style="width: 10%;" class="text-left">Action Taken Date</th>
                </tr>

              </thead>
              <tbody>
                  <?php
                  $s_no = 1;
                  if (!empty($listData)) {
                      foreach ($listData as $row) {
                      //  print_r($listData);
                      //  print_r(get_project_inspection_summary($row->project_id));
                       
                          if (!empty($row->created_by)) {
                              $assignedByName = getUserDetailsByUserId($row->created_by);  // Agar aisa function available hai
                          }
                          ?>
                          <tr>
                              <td  data-title="<?= $this->lang->line('s_no') ?>" class="text-center"><?= $s_no++; ?></td>
                              <td data-title="<?= $this->lang->line('department') ?>"><?= getAgencyNameById($row->department_id);?></td>
                              <td data-title="<?= $this->lang->line('agency') ?>"><?= getAgencyNameById($row->agency_id);?></td>
                              <td data-title="<?= $this->lang->line('project') ?>"><?= $row->project_title;?></td>
                                <td data-title="Duration">
                                   <span class="date-td">     <?php
                                        $start = (!empty($row->start_date) && $row->start_date != '0000-00-00') 
                                                    ? date('d-m-Y', strtotime($row->start_date)) 
                                                    : '';
                                        $end   = (!empty($row->end_date) && $row->end_date != '0000-00-00') 
                                                    ? date('d-m-Y', strtotime($row->end_date)) 
                                                    : '';

                                        if ($start && $end) {
                                            echo $start . ' To ' . $end;
                                        }  else {
                                            echo '-';
                                        }
                                        ?></span>
                                    </td>
                              <!-- <td><?= $row->total_allotted_inspections;?></td>
                              <td><?= $row->completed_count;?></td>
                              <td><?= $row->pending_count;?></td> -->
                              <td data-title="Number Of Allotted Officer"><a href="javascript:void(0);"  class="view-inspections"  data-toggle="modal" data-target="#inspectionModal"   data-type="total" data-project="<?= $row->project_id; ?>"><?= $row->total_allotted_inspections;?></a></td>
                              <td data-title="Inspection Completed"><a href="javascript:void(0);"  class="view-inspections"  data-toggle="modal" data-target="#inspectionModal"    data-type="completed" data-project="<?= $row->project_id; ?>"><?= $row->completed_count;?></a></td>

                              <td data-title="Last Inspection Done"><?= !empty($row->last_completed_date) ? date('d-m-Y', strtotime($row->last_completed_date)) : ''; ?>

                               <td data-title="Action Taken Completed"><a href="javascript:void(0);"  class="view-action-taken-complete" data-project="<?= $row->project_id; ?>" data-startdate="<?= $row->start_date; ?>" data-enddate="<?= $row->end_date; ?>"><?= $row->action_taken_completed;?></a></td>

                                 <td data-title="Action Taken Date"> <span class="date-td"><?= !empty($row->action_taken_date) ? date('d-m-Y', strtotime($row->action_taken_date)) : ''; ?>

                               </span></td>
                            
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
                <h5 class="modal-title" id="inspectionModalLabel">Inspection Details</h5>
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
