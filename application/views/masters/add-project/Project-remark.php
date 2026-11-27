<style>
.important-notice {
  background: #fff8e1; /* light yellow for importance */
  border-left: 5px solid #f0ad4e;
  box-shadow: 0 2px 5px rgba(0,0,0,0.05);
  font-size: 15px;
  color: #444;
}
.important-notice h5 {
  color: #b35c00;
}
.important-notice i {
  color: #f0ad4e;
  margin-right: 5px;
}
</style> 
 <div class="card-body edit-sum">
     <div class="edit-summary">
        <div class="alert alert-warning border-warning important-notice" role="alert">
            <h5 class="fw-bold mb-2">
                <i class="fas fa-exclamation-triangle"></i>
                <span>🔔 Administrative Notice / प्रशासनिक सूचना</span>
            </h5>
            <hr class="my-2">
            
            <p><strong>English:</strong><br>
            Users are strictly advised not to modify or alter previously submitted remarks.
            The complete remark trail must remain intact as it is mandatory for audit and compliance purposes.
            </p>
            
           
            </div>
        <div class="list-add-table-view mb-3">
             <table class="table-sm table table-striped table-bordered task_table_list">
                 <thead class="text-left col-md-12">
                     <tr>
                         <th scope="col" class="sno" width="3%"><?= $this->lang->line('s_no') ?></th>
                         <th scope="col" class="text-left" style="width: 67%;"><?= $this->lang->line('project_remark') ?></th>
                         <th scope="col" style="width: 10%;"><?= $this->lang->line('created_by') ?></th>
                         <th scope="col" style="width: 10%;"><?= $this->lang->line('created_date') ?></th>
                         <th scope="col" style="width: 10%;"><?= $this->lang->line('action') ?></th>

                     </tr>
                 </thead>
                 <tbody>
                     <?php if (!empty($projectRemark)) {
                            $i = 1;
                            foreach ($projectRemark as $remarkData) { 
                                if(!empty($remarkData['project_remark'])){
                                ?>

                             <tr>
                                 <td><?php echo $i; ?></td>
                                 <td class="text-left" id="remark_<?php echo $remarkData['id']; ?>"> <?php echo $remarkData['project_remark']; ?></td>
                                 <td><?php echo $remarkData['user_full_name']; ?></td>
                                 <td><?php echo $remarkData['created_date']; ?></td>
                                 <td>
                                     <a href="javascript:;" class="editRemark" data-remarkid="<?php echo $remarkData['id']; ?>"><i class="fa fa-edit color_green"></i> </a>
                                 </td>
                             <tr>
                         <?php $i++;
                            } }
                        }  ?>
                 </tbody>
             </table>
         </div>
         <div class="form-group">
             <label class="form-label" for=" "> <?= $this->lang->line('project_remark') ?></label>
             <div class="inputFields">
                 <textarea id="project_Remark" name="project_Remark" class="form-control full-size-textarea" placeholder="<?= $this->lang->line('project_remark') ?>"
                     onkeyup="leftTrim(this)"
                     rows="4"></textarea>
                 <span id="error_project_Remark" class="text-danger"></span>
                 <input type="hidden" name="project_remark_id" id="project_remark_id">
             </div>
         </div> 
         <div class="btn-toolbar justify-content-end mb-2" id="remark-update-button" style="display:none">
             <input class="btn btn-primary red-tooltip" type="button" id="project_remark_edit" name="project_remark_edit" title="Click to Update Project Remark " value="Update Remark" fdprocessedid="bky4l">
         </div>  
     </div>
 </div>