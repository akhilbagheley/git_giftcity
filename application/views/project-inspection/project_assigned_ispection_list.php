 <table id="tableFirst" class="table table-striped table-bordered task_table_list" style="width: 100% !important;">
   <thead>
     <tr>
       <th style="width: 5%;" class="text-center"><?= $this->lang->line('s_no') ?></th>
       <th style="width: 5%;" class="text-center"><?= $this->lang->line('department') ?></th>
       <th style="width: 5%;" class="text-center">Executing Department </th>
       <th style="width: 30%;" class="text-left"><?= $this->lang->line('project') ?></th>
       <th style="width: 20%;" class="text-left">Officer Name , Designation, Office </th>
       <th style="width: 10%;" class="text-left">Inspection Frequency </th>
       <th style="width: 10%;" class="text-left">Assigned BY</th>
       <th style="width: 5%;" class="text-left">Allotted Date</th>
       <th style="width: 5%;" class="text-left">Inspection Date</th>
       <th style="width: 5%;" class="text-left">Inspection Report</th>
       <th style="width: 5%;" class="text-left">Inspection Photo</th>
       <th style="width: 5%;" class="text-left">Inspection Remark</th>
       <th style="width: 5%;" class="text-left d-none">Status</th>
       <th style="width: 5%;" class="text-center"> <?= $this->lang->line('action') ?> </th>
     </tr>


   </thead>
   <tbody>
     <?php
      $s_no = 1;
      if (!empty($listData)) {
        foreach ($listData as $row) {
         // print_r( $row);
          $agencyName = getAgencyNameById($row->officer_agency);
          // Assigned By (assuming created_by field hai)
          $assignedByName = '';
          if (!empty($row->created_by)) {
            $assignedByName = getUserDetailsByUserId($row->assigned_by);  // Agar aisa function available hai
          }
      ?>
         <tr>
          <td class="text-center" data-title="<?= $this->lang->line('s_no') ?>"><?= $s_no++; ?></td>
<td data-title="<?= $this->lang->line('department') ?>"><?= getAgencyNameById($row->project_department_id); ?></td>
<td data-title="<?= $this->lang->line('agency') ?>"><?= getAgencyNameById($row->executing_agency_id); ?></td>
<td data-title="<?= $this->lang->line('project') ?>"><?= htmlspecialchars($row->project_title); ?></td>
<td data-title="Officer Name , Designation, Office">
  <?= htmlspecialchars($row->officer_name); ?>, <?= htmlspecialchars($row->officer_designation); ?>, <?= htmlspecialchars($agencyName); ?>
</td>
<td data-title="Inspection Frequency"><?= geFrequencyType($row->inspection_frequency); ?></td>
<td data-title="Assigned BY"><?= htmlspecialchars($assignedByName->user_full_name); ?></td>
<td data-title="Allotted Date"><?= !empty($row->alloted_date) ? $row->alloted_date : '' ?></td>
<td data-title="Inspection Date"><?= !empty($row->inspection_date) ? date('d-m-Y', strtotime($row->inspection_date)) : '' ?></td>
<td data-title="Inspection Report">
  <?php if (!empty($row->report_file)) { ?>
    <a href="<?= base_url('uploads/inspection_document/' . $row->report_file); ?>" target="_blank">
      <i class="fa fa-file-word-o" aria-hidden="true"></i>
    </a>
  <?php } ?>
</td>
<td data-title="Inspection Photo">
  <?php
     if(!empty($row->action_taken_summary_id)){
                     $photos = get_inspection_photos_by_action_taken($row->action_taken_summary_id); 
              }else{
                 $photos = get_inspection_photos_by_inspection_summary_id($row->inspection_summary_id); 
                
              }
  
  
 // $photos = get_inspection_photos_by_action_taken($row->action_taken_summary_id); ?>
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
<td data-title="Inspection Remark">
  <span class="remark-truncated" data-toggle="tooltip" title="<?= htmlspecialchars($row->inspection_remark); ?>">
    <?= htmlspecialchars($row->inspection_remark); ?>
  </span>
</td>
<td class="d-none" data-title="Status"><?= get_status_badge($row->inspection_status); ?></td>
<td data-title="<?= $this->lang->line('action') ?>">
  <div class="btn-btn-toolbar">
    <a href="javascript:void(0);"
       class="btn-icon text-success edit-inspection" title="Edit"
       data-inspection_report_id="<?= $row->id ?>"
       data-inspection_allotments_id="<?= $row->tbl_inspection_allotments_id ?>"
       data-project_id="<?= $row->project_id ?>"
       data-date="<?= $row->inspection_date ?>"
       data-remark="<?= htmlspecialchars($row->inspection_remark) ?>"
       data-status="<?= $row->inspection_status ?>">
       <i class="fas fa-edit"></i>
    </a>

    <?php if ($this->session->userdata('cv_user_id') == 1) { ?>
      <a href="javascript:void(0);"
         class="btn-icon text-danger delete-inspection ml-2"
         title="Delete"
         data-id="<?= $row->id ?>">
         <i class="fas fa-trash-alt"></i>
      </a>
    <?php } ?>
  </div>
</td>

         </tr>
     <?php
        }
      }  ?>
   </tbody>

 </table>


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