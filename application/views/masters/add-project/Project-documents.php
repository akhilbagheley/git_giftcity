<div class="card-body">
     <div class="list-add-table-view">
             <table class="table-sm table table-striped table-bordered task_table_list project_document_table">
        <thead class="text-left col-md-12">
            <tr>
                <th scope="col" style="width: 13%;"><?= $this->lang->line('s_no')?></th>
                <th scope="col" style="width: 20%;"><?= $this->lang->line('document_name')?></th>
                <th scope="col" style="width: 20%;"><?= $this->lang->line('upload_document')?></th>
                <th scope="col" style="width: 10%;"><?= $this->lang->line('action')?></th>
            </tr>
        </thead>
        <tbody class="project_documents_rows" id="project_documents_rows">
            <!-- Existing rows will be populated by PHP, as in your code -->
            <?php if(isset($projectDocument_data) && count($projectDocument_data) > 0){
                $cnt = 0;
                foreach($projectDocument_data as $projectDocumentData){
                    $cnt++; ?>
                    <tr class="tr_rowDocument" data-rowid="<?php echo $projectDocumentData->id;?>">
                        <td><?= $cnt;?></td>
                        <td><input class="form-control" disabled="disabled" type="text" name="documents_title[]" value="<?php echo $projectDocumentData->documents_title;?>"></td><!-- location name-->
                        <td>
                            <?php if(!empty($projectDocumentData->document_name)){ ?>
                                <a href="<?php echo base_url('uploads/location_document/'.$projectDocumentData->document_name); ?>" target="_blank">
                                    <i class="fa fa-file-word-o" aria-hidden="true"></i>
                                </a>
                            <?php } ?>
                        </td>
                        <td>
                            <div class="input-field add_sec_txt_tool deleteProjectDocumentRow">
                                <span class="tooltips_hover relative">
                                    <i class="viewOnly fas fa-trash-alt red-tooltip"
                                        data-placement="bottom" type="button"
                                        title="Delete Document"
                                        style="color:red !important;"></i>
                                </span>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            <?php } ?>
                <tr  class="tr_rowDocument">
                    <td>1</td>
                    <td><input type="text" class="form-control" name="documents_title[]" /></td>
                    <td><input type="file" class="form-control" name="document_name[]" /></td>
                    <td>
                        <div class="flexRow">
                            <div class="input-field add_sec_txt_tool addProjectDocumentRow">
                                <span class="tooltips_hover relative">
                                    <i class="viewOnly fa fas fa-plus red-tooltip"
                                        data-placement="bottom" type="button"
                                        title="Add Document"
                                        style="color: #28a319!important;" aria-hidden="true"></i>
                                </span>
                            </div>

                             <div class="input-field add_sec_txt_tool deleteProjectDocumentRow" style="display:none">
                                <span class="tooltips_hover relative">
                                    <i class="viewOnly fas fa-trash-alt red-tooltip"
                                        data-placement="bottom" type="button"
                                        title="Delete Document"
                                        style="color:red !important;"></i>
                                </span>
                            </div>
                        </div>
                    </td>
                </tr>
        </tbody>
    </table>
     </div>
</div>
