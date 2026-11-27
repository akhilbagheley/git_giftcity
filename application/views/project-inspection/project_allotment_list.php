 <table id="tableFirst" class=" table table-striped table-bordered task_table_list">
   <thead>
     <tr>
       <th><?= $this->lang->line('s_no') ?></th>
       <th><?= $this->lang->line('project') ?></th>
       <th>Officer Name, Designation, Office</th>
       <th>Inspection Frequency</th>
       <th>Duration</th>
       <th>Type</th>
       <th>Assigned BY</th>
       <th>Alloted Date</th>
       <th><?= $this->lang->line('action') ?></th>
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

          $inspectionType = ($row->inspection_type == 1) ? "Manual" : "Random";
      ?>
         <tr>
           <td data-title="<?= $this->lang->line('s_no') ?>"><?= $s_no++; ?></td>
           <td data-title="<?= $this->lang->line('project') ?>"><?= htmlspecialchars($row->project_title); ?></td>
           <td data-title="Officer Name , Designation, Office"><?= htmlspecialchars($row->officer_name); ?>, <?= htmlspecialchars($row->officer_designation); ?>, <?= htmlspecialchars($agencyName); ?>
           </td>
           <td data-title="Inspection Frequency"><?= geFrequencyType($row->inspection_frequency); ?></td>
           <td data-title="Duration">
             <?php
              $start = (!empty($row->start_date) && $row->start_date != '0000-00-00')
                ? date('d-m-Y', strtotime($row->start_date))
                : '';
              $end   = (!empty($row->end_date) && $row->end_date != '0000-00-00')
                ? date('d-m-Y', strtotime($row->end_date))
                : '';

              if ($start && $end) {
                echo $start . ' To ' . $end;
              } else {
                echo '-';
              }
              ?>
           </td> 
           <td data-title="Type"><?= $inspectionType; ?></td> <!-- ✅ New Column Value -->
           <td data-title="Assigned BY"><?= htmlspecialchars($assignedByName->user_full_name); ?></td>
           <td data-title="Alloted Date"><?= !empty($row->created_on) ? date('d-m-Y', strtotime($row->created_on)) : '' ?></td>
           <td data-title="<?= $this->lang->line('action') ?>">
             <div class="tbl-btn-toolbar tooltip-toolbar">
               <a href="javascript:void(0);" data-title="Delete"  data-id="<?=  $row->id?>" class="btn-icon text-danger tooltip-text delete-inspection">
                 <i class="fas fa-trash-alt"></i>
               </a>
             </div>

           </td>
         </tr>
     <?php
        }
      }
      ?>
   </tbody>

 </table>