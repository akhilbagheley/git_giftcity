<table class="table table-bordered">
    <thead>
         <tr>
          <th scope="col" style="width: 13%;"><?= $this->lang->line('s_no') ?></th>
          <th scope="col" style="width: 20%;"><?= $this->lang->line('dependency_type') ?></th>
          <th scope="col" style="width: 20%;"><?= $this->lang->line('dependency_on') ?></th>
           <th scope="col" style="width: 20%;"><?= $this->lang->line('description') ?></th>
          <th scope="col" style="width: 10%;"><?= $this->lang->line('application_communication_date') ?></th>
          <th scope="col" style="width: 10%;">Days Since Application</th>
           <th scope="col" style="width: 10%;"><?= $this->lang->line('application_communication_document') ?></th>
          <th scope="col" style="width: 10%;"><?= $this->lang->line('completion_date') ?></th>
          <th scope="col" style="width: 10%;"><?= $this->lang->line('document_completion') ?></th>
          <th scope="col" style="width: 30%;"><?= $this->lang->line('remark') ?></th>         
          <th scope="col" style="width: 10%;"><?= $this->lang->line('status') ?></th>

        </tr>
    </thead>
    <tbody>
        <?php if (!empty($noc_list)) {
            $i = 1;
            foreach ($noc_list as $noc) { ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= $noc->noc_type_name ?></td>
                    <td><?= getAgencyNameById($noc->dependency_department_id) ?></td>
                    <td><?= $noc->noc_description ?></td>
                   <td>
                        <?php 
                        if (!empty($noc->noc_target_date) && $noc->noc_target_date != '0000-00-00' && strtotime($noc->noc_target_date)) {
                            echo date('d-m-Y', strtotime($noc->noc_target_date));
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>
                     <td>
                          <?php 
                        if (!empty($noc->noc_target_date) && $noc->noc_target_date != '0000-00-00' && strtotime($noc->noc_target_date)) {
                           echo  getDaysBetween2Dates($noc->noc_target_date, date('Y-m-d')) . ' Days';
                          
                        } else {
                            echo '-';
                        }
                        ?>
                   
                    </td>
                    <td>
                         <?php if (!empty($noc->noc_document_application)) { ?>
                            <a href="<?php echo base_url('uploads/location_document/' . $noc->noc_document_application); ?>" target="_blank">
                                <i class="fa fa-file-word-o" aria-hidden="true"></i>
                            </a>
                            <?php } ?>
                    </td>
                   
                    <td>
                        <?php 
                        if (!empty($noc->noc_completion_date) && $noc->noc_completion_date != '0000-00-00' && strtotime($noc->noc_completion_date)) {
                            echo date('d-m-Y', strtotime($noc->noc_completion_date));
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>
                    <td>
                         <?php if (!empty($noc->noc_document)) { ?>
                        <a href="<?php echo base_url('uploads/location_document/' . $noc->noc_document); ?>" target="_blank">
                            <i class="fa fa-file-word-o" aria-hidden="true"></i>
                        </a>
                        <?php } ?>
                    </td>
                     <td class="text-left"><?php echo $noc->noc_remark; ?></td>
                    <td>
                        <?= $noc->noc_status == 1 ? '<span class="badge badge-success">Completed</span>' : '<span class="badge badge-warning">Pending</span>' ?>
                    </td>
                </tr>
        <?php }
        } else { ?>
            <tr><td colspan="7">No NOC data found.</td></tr>
        <?php } ?>
    </tbody>
</table>
