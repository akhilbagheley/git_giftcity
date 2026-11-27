<div class="card-body">
  <div class="form-check">

    <input class="form-check-input" type="checkbox" id="noc_not_required_chk" <?= (isset($project) && $project->is_noc_dependency_requried == 1) ? 'checked' : '' ?>>
    <label class="form-check-label" for="noc_not_required_chk">
      NOC & Dependency are not required
    </label>

    <!-- Hidden input (actual value 0 / 1 send karega) -->
    <input type="hidden" name="noc_not_required" id="noc_not_required" value="<?= (isset($project) && $project->is_noc_dependency_requried == 1) ? 1 : 0 ?>">
  </div>

  <?php if (isset($project) && $project->is_noc_dependency_requried != 1) { ?>

    <div class="btn-toolbar justify-content-end mb-2">
      <button type="button" class="btn btn-primary" data-toggle="modal" id="addNewNocBtn"><?= $this->lang->line('add') ?></button>
    </div>

    <div class="list-add-table-view">
      <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar">
        <table class="table-sm table table-striped table-bordered task_table_list project_noc_table">
          <thead class="header-dark">
            <tr>
              <th><?= $this->lang->line('s_no') ?></th>
              <th><?= $this->lang->line('dependency_type') ?></th>
              <th><?= $this->lang->line('dependency_on') ?></th>
              <th><?= $this->lang->line('description') ?></th>
              <th><?= $this->lang->line('application_communication_date') ?></th>
              <th><?= $this->lang->line('application_communication_document') ?></th>
              <th><?= $this->lang->line('completion_date') ?></th>
              <th><?= $this->lang->line('document_completion') ?></th>
              <th><?= $this->lang->line('remark') ?></th>
              <th><?= $this->lang->line('last_updated') ?></th>
              <th><?= $this->lang->line('status') ?></th>
              <th><?= $this->lang->line('action') ?></th>
            </tr>
          </thead>
          <tbody class="project_noc_rows" id="project_noc_rows">

            <?php
            if (isset($projectNoc_data) && count($projectNoc_data) > 0) {
              $cnt = 0;
              foreach ($projectNoc_data as $projectNocData) {
                $cnt++; ?>
                <tr class="tr_rowNoc" data-rowid="<?php echo $projectNocData['id']; ?>">
                  <td><?= $cnt; ?></td>
                  <td><?php echo $projectNocData['noc_type_name']; ?></td>
                  <td><?php echo $projectNocData['agency_name']; ?></td>
                  <td><?php echo $projectNocData['noc_description']; ?></td>
                  <td><?php echo ($projectNocData['noc_target_date'] == '0000-00-00') ? '' : date('d-m-Y', strtotime($projectNocData['noc_target_date'])); ?></td>

                  <td>
                    <?php if (!empty($projectNocData['noc_document_application'])) { ?>
                      <a href="<?php echo base_url('uploads/location_document/' . $projectNocData['noc_document_application']); ?>" target="_blank">
                        <i class="fa fa-file-word-o" aria-hidden="true"></i>
                      </a>
                    <?php } ?>
                  </td>

                  <td><?php echo ($projectNocData['noc_completion_date'] == '0000-00-00') ? '' : date('d-m-Y', strtotime($projectNocData['noc_completion_date'])); ?> </td>

                  <td>
                    <?php if (!empty($projectNocData['noc_document'])) { ?>
                      <a href="<?php echo base_url('uploads/location_document/' . $projectNocData['noc_document']); ?>" target="_blank">
                        <i class="fa fa-file-word-o" aria-hidden="true"></i>
                      </a>
                    <?php } ?>
                  </td>
                  <td class="text-left "><?php echo $projectNocData['noc_remark']; ?></td>
                  <td class="text-left"><?php echo date('d-m-Y', strtotime($projectNocData['created_on'])); ?></td>
                  <td>
                    <span class="badge <?= ($projectNocData['noc_status'] == 1) ? 'badge-soft-success' : 'badge-soft-warning' ?>">
                      <?= ($projectNocData['noc_status'] == 1) ? 'Completed' : 'Pending' ?>
                    </span>
                  </td>
                  <td>

                    <a href="javascript:void(0)" class="editNocBtn"
                      data-noc_id="<?= $projectNocData['id']; ?>"
                      data-noc_type="<?= $projectNocData['noc_type']; ?>"
                      data-dependency_department_id="<?= $projectNocData['dependency_department_id']; ?>"
                      data-noc_target_date="<?= $projectNocData['noc_target_date']; ?>"
                      data-noc_description="<?= $projectNocData['noc_description']; ?>"
                      data-noc_completion_date="<?= $projectNocData['noc_completion_date']; ?>"
                      data-noc_remark="<?= $projectNocData['noc_remark']; ?>"
                      data-noc_status="<?= $projectNocData['noc_status']; ?>"
                      data-noc_document_url="<?php echo base_url('uploads/location_document/' . $projectNocData['noc_document']); ?>">
                      <i class="fa fa-edit"></i>
                    </a>

                    <div class="input-field add_sec_txt_tool deleteProjectNocRow">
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

          </tbody>
        </table>
      </div>
    </div>



    <div class="modal simastha-modal fade" id="nocModal" tabindex="-1" role="dialog" aria-labelledby="nocModalLabel" aria-hidden="true" data-backdrop="static">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="nocModalLabel"><?= $this->lang->line('add') ?></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-lg-6 col-sm-6 col-12">
                <div class="form-group">
                  <label for="dependency_type" class="form-label"><?= $this->lang->line('dependency_type') ?></label>
                  <select class="form-control" name="dependency_type" id="dependency_type" required>
                    <option value="">Select Dependency Type</option>
                    <?php foreach ($nocType as $dependencyTypeData) { ?>
                      <option value="<?= $dependencyTypeData->id ?>"><?= $dependencyTypeData->noc_type_name; ?></option>
                    <?php } ?>
                  </select>
                  <small class="form-text text-muted mt-1">
                    <strong>Note :</strong> Could not find the dependency type Please call us at <strong>+91 9752779958</strong>, we will add it for you.
                  </small>
                </div>
              </div>
              <!-- ./col -->

              <div class="col-lg-6 col-sm-6 col-12">
                <div class="form-group">
                  <label for="dependency_department_id" class="form-label"><?= $this->lang->line('dependency_on') ?></label>
                  <select class="form-control" name="dependency_department_id" id="dependency_department_id" required>
                    <option value="">Select Dependency Department</option>
                    <?php foreach ($agencies as $agenciesData) { ?>
                      <option value="<?= $agenciesData->agency_id ?>"><?= $agenciesData->agency_name; ?></option>
                    <?php } ?>
                  </select>
                  <small class="form-text text-muted mt-1">
                    <strong>Note :</strong> Could not find the department/agency? Please call us at <strong>+91 9752779958</strong>, we will add it for you.
                  </small>
                </div>
              </div>
              <!-- ./col -->

              <div class="col-lg-12 col-sm-12 col-12">
                <div class="form-group">
                  <label for="noc_description" class="form-label"><?= $this->lang->line('description') ?></label>
                  <textarea class="form-control" name="noc_description" id="noc_description" rows="3" required></textarea>
                </div>
              </div>
              <!-- ./col -->
              <div class="col-lg-12 col-sm-12 col-12">
                <div class="form-group">
                  <label for="noc_remark" class="form-label"><?= $this->lang->line('remark') ?></label>
                  <textarea class="form-control" name="noc_remark" id="noc_remark" rows="2"></textarea>
                </div>
              </div>
              <div class="col-lg-6 col-sm-6 col-12">
                <div class="form-group">
                  <label for="noc_target_date" class="form-label"><?= $this->lang->line('application_communication_date') ?></label>
                  <input type="date" class="form-control" name="noc_target_date" id="noc_target_date" required>
                </div>
              </div>
              <!-- ./col -->
              <div class="col-lg-6 col-sm-6 col-12">
                <div class="form-group">
                  <label for="noc_document_application" class="form-label"><?= $this->lang->line('application_communication_document') ?></label>
                  <input type="file" class="form-control" name="noc_document_application" id="noc_document_application">
                </div>
              </div>
              <!-- ./col -->
              <!-- ./col -->
              <div class="col-lg-6 col-sm-6 col-12">
                <div class="form-group">
                  <label for="noc_status" class="form-label"><?= $this->lang->line('status') ?></label>
                  <select class="form-control" name="noc_status" id="noc_status" required>
                    <option value="0">Pending</option>
                    <option value="1">Completed</option>
                  </select>
                </div>
              </div>
              <!-- ./col -->
              <div class="col-lg-6 col-sm-6 col-12 noc_completion" style="display: none;">
                <div class="form-group">
                  <label for="noc_target_date" class="form-label"><?= $this->lang->line('completion_date') ?></label>
                  <input type="date" class="form-control" name="noc_completion_date" id="noc_completion_date">
                </div>
              </div>
              <!-- ./col -->
              <div class="col-lg-6 col-sm-6 col-12 noc_completion" style="display: none;">
                <div class="form-group">
                  <label for="noc_document" class="form-label"><?= $this->lang->line('document_completion') ?></label>
                  <input type="file" class="form-control" name="noc_document" id="noc_document">
                </div>
              </div>
              <!-- ./col -->
            </div>
            <!-- ./row -->


            <div class="row">
              <div class="col-md-12">
                <div class="btn-toolbar justify-content-end">
                  <input type="hidden" name="noc_id" id="noc_id" value="">
                  <button type="button" id="project_noc_submit" name="project_noc_submit" class="btn btn-primary"><?= $this->lang->line('submit') ?></button>
                  <button type="button" class="btn btn-secondary" data-dismiss="modal"><?= $this->lang->line('cancel') ?></button>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

  <?php } ?>
</div>