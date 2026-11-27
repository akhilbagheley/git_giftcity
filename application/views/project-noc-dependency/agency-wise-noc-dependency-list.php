<div class="table-responsive table-grid-view noc-dependency-list mobile-table-view monitoring-mobile-v custom_scrollbar">
<table id="MainTableId" class=" datatable table table-striped table-bordered task_table_list">
  <thead>
    <tr>
      <th><?= $this->lang->line('s_no') ?></th>
      <th><?= $this->lang->line('agency') ?></th>
      <th>Dependecy On Agency</th>
      <th>Total Dependency</th>
      <th>Pending Dependency</th>
        <?php if (!empty($noc_type)) { 
               foreach ($noc_type as $noc_typeVal) { ?>
            <th><?php echo $noc_typeVal->noc_type_name; ?></th>
      <?php } } ?>
    </tr>
  </thead>

  
  <tbody>
    <?php if(!empty($AgenceyWiseDependencyData)){
        $i=1;
        foreach ($AgenceyWiseDependencyData as $AgenceyWiseDependency) {
           $dependencyId = !empty($AgenceyWiseDependency->dependency_agency_id) ? $AgenceyWiseDependency->dependency_agency_id : 0;
           $executingId = !empty($AgenceyWiseDependency->executing_agency_id) ? $AgenceyWiseDependency->executing_agency_id : 0;

            ?>
     <tr>
        <td data-title="<?= $this->lang->line('s_no') ?>"><?= $i;?></td>
        <td data-title="<?= $this->lang->line('agency') ?>"><?=  $AgenceyWiseDependency->executing_agency_name;?></td>
        <td data-title="Dependecy On Agency"><?=  $AgenceyWiseDependency->dependency_agency_name;?> </td>
        <td data-title="Total Dependency" class="text-center">
            <?php 
                  echo '<a href="javascript:void(0);" class="open-dependency-modal" 
                        data-toggle="modal" 
                        data-target="#dependencyModal"
                    data-noc_type="all" 
                    data-dependency="'.$dependencyId.'" 
                    data-executing="'.$executingId.'">'.$AgenceyWiseDependency->dependency_count.'</a>';
              
              ?>
            
       </td>
        <td data-title="Pending Dependency" class="bg-red text-white"> 
              <?php 
                  echo '<a href="javascript:void(0);" class="open-dependency-modal" 
                        data-toggle="modal" 
                        data-target="#dependencyModal"
                    data-noc_type="pending" 
                    data-dependency="'.$dependencyId.'" 
                    data-executing="'.$executingId.'">'.$AgenceyWiseDependency->pending_dependency_count.'</a>';
              
              ?>
         </td>
         <?php if (!empty($noc_type)) { 
               foreach ($noc_type as $noc_typeVal) { ?>
            <td data-title="<?php echo $noc_typeVal->noc_type_name; ?>" class="text-center">
                <?php 
                     $count = getDependencyCount($noc_typeVal->id, $dependencyId, $executingId);
                        if ($count > 0) {
                            echo '<a href="javascript:void(0);" class="open-dependency-modal" 
                                     data-toggle="modal" 
                                     data-target="#dependencyModal"
                                    data-noc_type="'.$noc_typeVal->id.'" 
                                    data-dependency="'.$dependencyId.'" 
                                    data-executing="'.$executingId.'">'.$count.'</a>';
                        } else {
                            echo '-';
                        }
                ?>
        
        </td>
           <?php } } ?>
       
     </tr>
     <?php $i++; }} ?>
  </tbody>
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

<style >

  #MainTableId th:nth-child(2),
#MainTableId td:nth-child(2) {
    min-width: 100px !important;
    white-space: normal !important;
    word-break: break-word !important;
}

  #MainTableId th:nth-child(3),
#MainTableId td:nth-child(3) {
    min-width: 100px !important;
    white-space: normal !important;
    word-break: break-word !important;
}
</style>
