<div class="card-body">
    <div class="list-add-table-view">
    <table class="table-sm table table-striped table-bordered task_table_list locationTable">
        <thead class="text-left col-md-12">
            <tr>
                <th scope="col" style="width: 13%;"> <?= $this->lang->line('location')?></th>
                <th scope="col" style="width: 20%;"> <?= $this->lang->line('name')?></th>
                <th scope="col" style="width: 20%;"> <?= $this->lang->line('location_upload_type')?></th>
                <th scope="col" style="width: 20%;"><?= $this->lang->line('location_file_type')?></th>
                <th scope="col" style="width: 20%;"> <?= $this->lang->line('upload_document')?></th>
                <th scope="col" style="width: 10%;"> <?= $this->lang->line('action')?></th>
            </tr>
        </thead>
        <tbody class="project_location_rows" id="project_location_rows">
            <?php if(isset($location_data) && count($location_data)>0){
                $cnt = 0;
                foreach($location_data as $locatoinData){
                    $cnt++;?>
                    <tr class="rowLocation" data-rowid="<?php echo $locatoinData->id;?>">
                        <!-- <td><?= $cnt;?></td> -->
                        <td> <?= $this->lang->line('location')?> <?= $cnt;?></td>
                        <td><input class="form-control" disabled="disabled" type="text" name="location_name" value="<?php echo $locatoinData->name;?>"></td><!-- location name-->
                        <td><input class="form-control" disabled="disabled" type="text" name="location_upload_type" value="<?php echo $locatoinData->location_upload_type;?>"></td><!-- location lat-->
                        <td><input class="form-control" disabled="disabled" type="text" name="location_file_type" value="<?php echo $locatoinData->location_file_type;?>"></td><!-- location lng-->
                        <td>
                            <?php if($locatoinData->location_file_type == 'KML'){ ?>
                                  <a href="<?php echo base_url('uploads/location_document/'.$locatoinData->location_data); ?>" target="_blank">
                                <!-- <i class="fa fa-file-word-o" aria-hidden="true"></i> -->
                                 <i class="bi bi-filetype-doc"></i>
                            </a>
                           <?php }else{?>
                            <input class="form-control"  disabled="disabled" type="text" name="location_data" value="<?php echo $locatoinData->location_data;?>">
                           <?php } ?>
                        </td>
                         <td>
                        <div class="flexRow">
                                <div class="input-field add_sec_txt_tool addLocationRow"
                                    style="display:<?php if(count($location_data)==$cnt){echo 'block';}else{ echo 'none'; } ?>">
                                    <span class="tooltips_hover relative" id="">
                                        <i class="viewOnly fa fas fa-plus red-tooltip"
                                            data-placement="bottom" type="button"
                                            id="" name="" title="Add Location"
                                            style="color: #28a319!important;"
                                            aria-hidden="true"></i>
                                    </span>
                                </div>
                                <div class="input-field add_sec_txt_tool deleteLocationRow"
                                    style="display:<?php if(count($location_data)!=$cnt){echo 'block';}else{ echo 'block'; } ?>">
                                    <span class=" tooltips_hover relative">
                                        <i class="viewOnly fas fa-trash-alt red-tooltip"
                                            data-placement="bottom" type="button"
                                            id="" name=""
                                            title="Delete Location"
                                            style="color:red !important;"></i>
                                    </span>
                                </div>
                            </div>     
                    </td><!-- location action-->
                    </tr>
                <?php }
            }else{?>
                <tr class="rowLocation">
                <td><?= $this->lang->line('location')?> 1</td>
                <td>
                    <input type="text" class="form-control" name="location_name[]" placeholder="<?= $this->lang->line('name')?>" />
                </td>
                 <td>
                    <select class="inner form-control"  name="location_upload_type[]" id="location_upload_type1">
                    <option value="0" selected=""><?= $this->lang->line('location_upload_type')?></option>
                    <option value="Proposed">Proposed</option>
                    <option value="Developed">Developed</option>                                                         
                </select> 
                </td>
                 <td>
                    <select class="inner form-control location_file_type" data-location_file_type="1" name="location_file_type[]" id="location_file_type1">
                      <option value="0" ><?= $this->lang->line('location_file_type')?></option>
                    <option value="KML"> KML</option>
                                                        
                </select> 
                </td>
               
                <td id="input_type_1">
             
                <td>
                <div class="flexRow">
                                <div class="input-field add_sec_txt_tool addLocationRow">
                                    <span class="tooltips_hover relative" id="">
                                        <i class="viewOnly fa fas fa-plus red-tooltip"
                                            data-placement="bottom" type="button"
                                            id="" name="" title="Add Location"
                                            style="color: #28a319!important;"
                                            aria-hidden="true"></i>
                                    </span>
                                </div>
                                
                            </div>
                    
                </td>
            </tr>
            <?php }?>
        </tbody>
    </table>
    </div>
</div>