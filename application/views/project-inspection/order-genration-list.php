 <table id="tableFirst" class=" table table-striped table-bordered task_table_list">
   <thead>
     <tr>
        <th style="width: 5%;" class="text-center">
        <input type="checkbox" id="checkAll" /> 
      </th>
       <th style="width: 5%;" class="text-center"><?= $this->lang->line('s_no') ?></th>
       <th style="width: 40%;" class="text-left"><?= $this->lang->line('project') ?></th>
       <th style="width: 20%;" class="text-left">Officer Name , Designation, Office </th>
       <th style="width: 10%;" class="text-left">Inspection Frequency </th>
        <th style="width: 10%;" class="text-left">Duration </th>
        <th style="width: 10%;" class="text-left">Type</th> 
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
             <td class="text-center">
                <input type="checkbox" class="row-checkbox" value="<?= $row->id ?>">
            </td>
           <td class="text-center" data-title="<?= $this->lang->line('s_no') ?>"><?= $s_no++; ?></td>
           <td  data-title="<?= $this->lang->line('project') ?>"><?= htmlspecialchars($row->project_title); ?></td>
           <td  data-title="Officer Name , Designation, Office"><?= htmlspecialchars($row->officer_name); ?>, <?= htmlspecialchars($row->officer_designation); ?>, <?= htmlspecialchars($agencyName); ?>
           </td>
           <td  data-title="Inspection Frequency"><?= geFrequencyType($row->inspection_frequency); ?></td>
           <td  data-title="Duration">
                    <?php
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
                    ?>
                  </td>
            

           <td data-title="Type"><?= $inspectionType; ?></td> 
          
         </tr>
     <?php
        }
      }
      ?>
   </tbody>

 </table>