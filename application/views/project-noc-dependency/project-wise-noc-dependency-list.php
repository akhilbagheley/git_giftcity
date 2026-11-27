<div class="table-responsive table-grid-view noc-dependency-list mobile-table-view monitoring-mobile-v custom_scrollbar">
<table id="MainTableId" class=" datatable table table-striped table-bordered task_table_list">
  <thead>
    <tr>
      <th><?= $this->lang->line('s_no') ?></th>
      <th><?= $this->lang->line('agency') ?></th>
      <th>Project Name</th>
      <th>Total Dependency</th>
      <th>Pending Dependency</th>
        <?php if (!empty($noc_type)) { 
               foreach ($noc_type as $noc_typeVal) { ?>
            <th><?php echo $noc_typeVal->noc_type_name; ?></th>
      <?php } } ?>
    </tr>
  </thead>

  
  <tbody>
    <?php 
    $totalDependency = 0;
    $totalPending = 0;
    $nocTypeTotals = array_fill_keys(array_column($noc_type, 'id'), 0); // initialize with 0    
    if(!empty($projectWiseDependencyData)){
        $i=1;
        foreach ($projectWiseDependencyData as $ProjectWiseDependency) {
            $executingId = !empty($ProjectWiseDependency->executing_agency_id) ? $ProjectWiseDependency->executing_agency_id : 0;
            $projectId   = !empty($ProjectWiseDependency->project_id) ? $ProjectWiseDependency->project_id : 0;

            $totalDependency += $ProjectWiseDependency->dependency_count;
            $totalPending += $ProjectWiseDependency->pending_dependency_count;
            ?>
     <tr>
        <td data-title="<?= $this->lang->line('s_no') ?>"><?= $i;?></td>
        <td data-title="<?= $this->lang->line('agency') ?>"><?=  $ProjectWiseDependency->executing_agency_name;?></td>
         <td data-title="Project Name"><?=  $ProjectWiseDependency->project_name;?></td>
        <td data-title="Total Dependency">
            <?php 
                  echo '<a href="javascript:void(0);" class="open-dependency-modal" 
                        data-toggle="modal" 
                        data-target="#dependencyModal"
                    data-noc_type="all" 
                    data-projectid="'.$projectId.'">'.$ProjectWiseDependency->dependency_count.'</a>';            
              ?>  
       </td>
        <td data-title="Pending Dependency" class="bg-red text-white" style="">   <?php 
                  echo '<a href="javascript:void(0);" class="open-dependency-modal" 
                        data-toggle="modal" 
                        data-target="#dependencyModal"
                    data-noc_type="pending" 
                    data-projectid="'.$projectId.'">'.$ProjectWiseDependency->pending_dependency_count.'</a>';              
              ?>
         </td>
         <?php if (!empty($noc_type)) { 
               foreach ($noc_type as $noc_typeVal) { ?>
            <td data-title="<?php echo $noc_typeVal->noc_type_name; ?>">
                <?php 
                     $count = getProjectDependencyCount($noc_typeVal->id, $projectId);
                      $nocTypeTotals[$noc_typeVal->id] += $count;
                        if ($count > 0) {
                            echo '<a href="javascript:void(0);" class="open-dependency-modal" 
                                     data-toggle="modal" 
                                     data-target="#dependencyModal"
                                    data-noc_type="'.$noc_typeVal->id.'" 
                                    data-projectid="'.$projectId.'" >'.$count.'</a>';
                        } else {
                            echo '-';
                        }
                ?>
        
        </td>
           <?php } } ?>
       
     </tr>
     <?php $i++; }} ?>
  </tbody>
  <!-- <tfoot>
    <tr style="font-weight: bold; background: #f9f9f9;">
     <td class="text-right "></td>
      <td  class="text-right "></td>
    <td class="text-right">Total</td>
    <td><?= $totalDependency; ?></td>
    <td><?= $totalPending; ?></td>
    <?php if (!empty($noc_type)) {
        foreach ($noc_type as $noc_typeVal) {
            echo "<td>".$nocTypeTotals[$noc_typeVal->id]."</td>";
        }
    } ?>
</tr>
  </tfoot> -->
</table>
</div>


<div class="modal simastha-modal fade" id="dependencyModal" tabindex="-1" role="dialog" aria-labelledby="dependencyModalLabel" aria-hidden="true"  data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="dependencyModalLabel">Dependency Details</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="dependencyModalBody">
        Loading...
      </div>
    </div>
  </div>
</div>
