<div class="table-responsive table-grid-view mobile-table-view monitoring-mobile-v custom_scrollbar">
<table id="MainTableId" class=" datatable table table-striped table-bordered task_table_list">
  <thead>
    <tr>
      <th><?= $this->lang->line('s_no') ?></th>
      <th><?= $this->lang->line('department') ?></th>
      <th><?= $this->lang->line('agency') ?></th>
      <th><?= $this->lang->line('project') ?></th>
      <th><?= $this->lang->line('dependency_type') ?></th>
      <th><?= $this->lang->line('dependency_on') ?></th>
      <th><?= $this->lang->line('description') ?></th>
      <th><?= $this->lang->line('application_communication_date') ?></th>
      <th><?= $this->lang->line('days_since_application') ?></th>
      <th><?= $this->lang->line('application_communication_document') ?></th>
      <th><?= $this->lang->line('completion_date') ?></th>
      <th><?= $this->lang->line('document_completion') ?></th>
      <th><?= $this->lang->line('remark') ?></th>
      <th><?= $this->lang->line('status') ?></th>
    </tr>
  </thead>
  <tbody>

    <?php if (isset($NocDependencylistData) && !empty($NocDependencylistData)) {
      $i = 1;
      foreach ($NocDependencylistData as $NocDpendencyData) { ?>
          <tr class="<?= ($NocDpendencyData->noc_status == 1) ? 'row-completed' : 'row-pending' ?>">
          <td  data-title="<?= $this->lang->line('s_no') ?>"><?= $i; ?></td>
          <td  data-title="<?= $this->lang->line('department') ?>"><?= $NocDpendencyData->department_name; ?></td>
          <td data-title="<?= $this->lang->line('agency') ?>"><?= $NocDpendencyData->executing_agency_name; ?></td>
          <td data-title="<?= $this->lang->line('project') ?>">
            <?= $NocDpendencyData->project_name; ?>
             <?php 
            if (is_user_allowed_for_project($NocDpendencyData->project_id)) { ?>
                 <a class="text-warning" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($NocDpendencyData->project_id)) ?>" target="_blank">View</a>
             <?php  } 
              ?>
           
          </td>
          <td><?= $NocDpendencyData->noc_type_name; ?></td>
          <td><?= $NocDpendencyData->dependency_department; ?></td>
          <td>
             <div class="remark-truncated " title="<?= htmlspecialchars($NocDpendencyData->noc_description) ?>">
                                 <?= nl2br($NocDpendencyData->noc_description) ?>
                             </div> 
            </td>
         <td>
              <?php if (empty($NocDpendencyData->noc_target_date) || $NocDpendencyData->noc_target_date == '0000-00-00') { ?>
                  <span style="color: red;">Date Not Updated</span>
              <?php } else { ?>
                  <?= date('d-m-Y', strtotime($NocDpendencyData->noc_target_date)); ?>
              <?php } ?>
          </td>
          <td>
            <?php
            $days = '';
            if (!empty($NocDpendencyData->noc_target_date) && $NocDpendencyData->noc_target_date != '0000-00-00') {
              $days = getDaysBetween2Dates($NocDpendencyData->noc_target_date, date('Y-m-d'));
            }
            echo $days;
            ?>
          </td>
          <td>
            <?php if (!empty($NocDpendencyData->noc_document_application)) { ?>
              <a href="<?= base_url('uploads/location_document/' . $NocDpendencyData->noc_document_application); ?>" target="_blank">
                <i class="fa fa-file-word-o" aria-hidden="true"></i>
              </a>
            <?php } ?>
          </td>
          <td><?= ($NocDpendencyData->noc_completion_date == '0000-00-00') ? '' : date('d-m-Y', strtotime($NocDpendencyData->noc_completion_date)); ?></td>
          <td>
            <?php if (!empty($NocDpendencyData->noc_document)) { ?>
              <a href="<?= base_url('uploads/location_document/' . $NocDpendencyData->noc_document); ?>" target="_blank">
                <i class="fa fa-file-word-o" aria-hidden="true"></i>
              </a>
            <?php } ?>
          </td>
          <td class="text-left">
              <div class="remark-truncated " title="<?= htmlspecialchars($NocDpendencyData->noc_remark) ?>">
                                 <?= nl2br($NocDpendencyData->noc_remark) ?>
                             </div>
         </td>
          <td>
            <span class="badge <?= ($NocDpendencyData->noc_status == 1) ? 'badge-soft-success' : 'badge-soft-warning' ?>">
              <?= ($NocDpendencyData->noc_status == 1) ? 'Completed' : 'Pending' ?>
            </span>
          </td>
        </tr>
      <?php
        $i++;
      }
    } else { ?>
      <!-- <tr>
    <td colspan="14" class="text-center alert alert-danger">No projects found.</td>
  </tr> -->
    <?php } ?>
  </tbody>
</table>
</div>

<style>
#MainTableId th:nth-child(4),
#MainTableId td:nth-child(4) {
    min-width: 300px !important;
    white-space: normal !important;
    word-break: break-word !important;
}
.row-completed {
    background-color: #d4edda !important; /* light green */
}

.row-pending {
    background-color: #f8d7da !important; /* light red */
}
</style>