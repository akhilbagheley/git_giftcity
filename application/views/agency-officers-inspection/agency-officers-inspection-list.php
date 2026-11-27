

<div class="container-fluid funds-report-cards">
  <div class="card mb-3 ">
    <!-- <div class="card-header card-toolbar">
      <h2 class="card-title">
       Agency Officers Inspection Lists
      </h2>
      <div class="btn-header-toolbar">
        <a href="javascript:void(0);" class="btn btn-primary download-excel-btn">
          <i class="fas fa-file-excel"></i>
          <span class="btn-text">Download Excel</span>
        </a>
      </div>
    </div> -->
    <div class="card-body">
      <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar">
        <table id="tableFirst" class=" table table-striped table-bordered">
          <thead>
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th><?= $this->lang->line('project') ?></th>
              <th>Inspection Type</th>
              <th>Inspection By</th>
              <th>Inspection Date</th>
              <th>Inspection Document</th>
              <th>Inspection Photo</th>
              <th>Inspection Observation </th>
              <?php if(isset($pmuOfficerInspectionEdit) && $pmuOfficerInspectionEdit=='Yes'){?>
              <th><?= $this->lang->line('action') ?></th> 
              <?php } ?>
            </tr> 
          </thead>
          <tbody>
            <?php
            $s_no = 1;
            if (!empty($listData)) {
              foreach ($listData as $row) {

            ?>
                <tr>

                  <td data-title="Sr. No"><?= $s_no++; ?></td>

                  <td data-title="Project"><?= htmlspecialchars($row->project_title); ?></td>

                  <td data-title="Inspection Type">
                    <?= htmlspecialchars($row->inspection_type_name); ?>
                  </td>
                   <td data-title="Inspection By">
                    <?= htmlspecialchars($row->inspection_by); ?>
                  </td>

                 

                  <td data-title="Inspection Date">
                    <?= !empty($row->inspection_date) ? date('d-m-Y', strtotime($row->inspection_date)) : '' ?>
                  </td>
                  
                  <td data-title="Inspection Document">
                    <?php if (!empty($row->inspection_report )) { ?>
                      <a href="<?= base_url('uploads/inspection_document/' . $row->inspection_report ); ?>" target="_blank">
                        <i class="fa fa-file-word-o" aria-hidden="true"></i>
                      </a>
                    <?php } ?>
                  </td>

                   <td data-title="Inspection Photo">
                      <a href="javascript:void(0);"
                        class="btn btn-sm btn-info view-photos"
                        data-id="<?= $row->id ?>"
                        data-title="Inspection Photo">
                        <i class="fa fa-picture-o"></i> View Photos
                      </a>
                  
                   </td>
                   <td data-title="Inspection Observation"> 
                      
                        <a href="javascript:void(0);"
                          class="btn btn-sm btn-warning view-observation"
                          data-id="<?= $row->id ?>"
                          data-title="Inspection Observation">
                            <i class="fa fa-eye"></i> View
                        </a>

                   </td>

                   <?php if(isset($pmuOfficerInspectionEdit) && $pmuOfficerInspectionEdit=='Yes'){?>

                        <td data-title="Action">
                          <div class="tbl-btn-toolbar tooltip-toolbar">

                            <?php $hasPermission = userPermission('edit_scn');
                            if ($hasPermission) { ?>
                              <!-- Edit SCN -->
                              <a href="<?= base_url('AgencyOfficersInspection/addnewinspection/' . encrypt($row->id)); ?>"
                                data-title="Edit Inspection"
                                class="btn-icon text-primary tooltip-text">
                                <i class="fas fa-edit"></i>
                              </a>
                              <a href="javascript:void(0);" class="btn-icon text-danger delete-inspection ml-2" title="Delete" data-id="<?= $row->id; ?>">
                                        <i class="fas fa-trash-alt"></i>
                                      </a>
                            <?php } ?>
                          </div>
                        </td>
                      <?php } ?>
                </tr>

            <?php
              }
            }else {
                echo "<tr><td colspan='9'  class='text-center'>No record found!</td><tr>";
            }
            ?>
          </tbody>

        </table>
      </div>
    </div>
  </div>

</div>