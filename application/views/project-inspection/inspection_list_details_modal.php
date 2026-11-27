    <?php
    if (!empty($showTable) && $showTable == 'Inspection Data') {?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Officer Name, Agency</th>            
                <th>Inspection Frequency</th> 
                <th>Assigned BY</th>
                <th>Alloted Date</th>           
            </tr>
        </thead>
        <tbody>
            <?php 
            if(!empty($records)){
            $i = 1; foreach ($records as $rec) {
                  $agencyName = getAgencyNameById($rec->officer_agency); 
                   $assignedByName = '';
                          if (!empty($rec->created_by)) {
                              $assignedByName = getUserDetailsByUserId($rec->created_by);  // Agar aisa function available hai
                          }
                  ?>
                <tr>
                    <td><?= $i++; ?></td>
                   <td><?= htmlspecialchars($rec->officer_name); ?>, <?= htmlspecialchars($rec->officer_designation); ?>, <?= htmlspecialchars($agencyName); ?>
                   <td><?= geFrequencyType($rec->inspection_frequency);?></td> 
                   <td><?= htmlspecialchars($assignedByName->user_full_name); ?></td>
                   <td><?= !empty($rec->created_on) ? date('d-m-Y', strtotime($rec->created_on)) : '' ?></td>
                              
                </tr>
            <?php } }?>
        </tbody>
    </table>
    <?php } // If close Inspection Data  ?>

 <!-- Inspection report Data -->
     <?php if (!empty($showTable) && $showTable == 'Inspection Report Data') { 
        ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>S.no.</th>
                <th>Officer Name, Agency</th>            
                <th>Project</th>            
                <th>Inspection Frequency</th> 
                <th>Inspection Report Date</th> 
                <th>Inspection Document</th> 
                 <th>Inspection Report Remark</th>         
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; 
             if(!empty($records)){
            foreach ($records as $rec) {
                  $agencyName = getAgencyNameById($rec->officer_agency); 
                   $assignedByName = '';
                          if (!empty($rec->created_by)) {
                              $assignedByName = getUserDetailsByUserId($rec->created_by);  // Agar aisa function available hai
                          }
                  ?>
                <tr>
                    <td data-title="S.no."><?= $i++; ?></td>
                   <td data-title="Officer Name, Agency"><?= htmlspecialchars($rec->officer_name); ?>, <?= htmlspecialchars($rec->officer_designation); ?>, <?= htmlspecialchars($agencyName); ?>
                   <td data-title="Project"><?= $rec->project_title;?></td> 
                   <td data-title="Inspection Frequency"><?= geFrequencyType($rec->inspection_frequency);?></td> 
                    <td data-title="Inspection Report Date"><?= !empty($rec->inspection_date) ? date('d-m-Y', strtotime($rec->inspection_date)) : '' ?></td>
                    <td data-title="Inspection Document"> <?php if (!empty($rec->report_file)) { ?>
                    <a href="<?= base_url('uploads/inspection_document/'.$rec->report_file); ?>" target="_blank">
                        <i class="fa fa-file-word-o" aria-hidden="true"></i>
                    </a>
                    <?php } ?></td>
                  <td data-title="Inspection Report Remark">
                  <span  title="<?= $rec->inspection_remark?>" class="remark-truncated"> <?= $rec->inspection_remark?></span>  
                  </td>
                  
                              
                </tr>
            <?php } } ?>
        </tbody>
    </table>
    <?php } // If close Inspection Report Data  ?>

