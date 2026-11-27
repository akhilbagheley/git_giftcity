<form id="inspectionForm" enctype="multipart/form-data" method="post">
  <div class="form-row">
    <div class="form-group col-md-6">
      <label for="ispection_allocated_id">Select Project</label>
      <select class="form-control" id="ispection_allocated_id" name="ispection_allocated_id" required>
        <option value="">Select Project</option>
        <?php foreach ($AssignedProjectData as $project): ?>
          <?php $projectIns = $project->project_title .' ('. $project->start_date.') Officer-Name - ' . $project->officer_name; ?>
          <option value="<?= $project->id ?>" data-projectid="<?= $project->project_id ?>"  data-startdate="<?= $project->start_date ?>">
            <?= htmlspecialchars($projectIns) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-group col-md-6">
      <label for="inspection_date">Date of Inspection</label>
      <input type="date" class="form-control" id="inspection_date" name="inspection_date" required>
    </div>
  </div>

  <div class="form-row" id="inspectionDataTable" style="display:none;" > <table class="table table-bordered mt-3" > <thead> <tr> <th>Officer Name</th> <th>Inspection Date</th> <th>Report File</th> <th>Inspection Remark</th> <th>Inspection Observation</th><th>Status</th> <th>Action</th> </tr> </thead> <tbody></tbody> </table> </div>

  <div class="form-row">
    <div class="form-group col-md-6">
      <label for="report_file">Upload Report</label>
      <input type="file" class="form-control" id="report_file" name="report_file" accept=".pdf,.doc,.docx" required>
    </div>
    <div class="form-group col-md-6">
      <label for="photos">Upload Photos (multiple)</label>
      <input type="file" class="form-control" id="photos" name="photos[]" multiple accept="image/*">
    </div>
  </div>

  <div class="form-group d-none">
    <label for="inspection_remark">Inspection Remark</label>
    <textarea class="form-control" id="inspection_remark" name="inspection_remark" rows="2"></textarea>
  </div>

  <div class="form-group">
    <label class="fw-bold mb-2">Inspection Observation (At least 5 observations are Mandatory) </label>

    <?php /* ?>

      <div id="commentWrapper">
          <?php if (!empty($ObservationData)) { ?>

              <!-- EDIT MODE (Load Old Observations) -->
              <?php 
              $i= 1;
              foreach ($ObservationData as $obs) { ?>
                  <div class="comment-box mb-2">
                      <input type="hidden" name="obs_id[]" value="<?= $obs->id ?>">

                      <div class="critical-box d-flex align-items-center gap-3 mt-1">
                          <label class="form-label fw-bold small text-secondary mb-0">Critical Observation?</label>
                          
                          <div class="form-check form-check-inline mb-0">
                              <input class="form-check-input" type="radio" 
                                    name="critical_observation[<?= $obs->id ?>]" 
                                    id="crit_yes_<?= $obs->id ?>" 
                                    value="1" 
                                    <?= (isset($obs->critical_observation) && $obs->critical_observation == 1) ? 'checked' : '' ?>>
                              <label class="form-check-input-label form-check-label text-success" for="crit_yes_<?= $obs->id ?>">Yes</label>
                          </div>
                          
                          <div class="form-check form-check-inline mb-0">
                              <input class="form-check-input" type="radio" 
                                    name="critical_observation[<?= $obs->id ?>]" 
                                    id="crit_no_<?= $obs->id ?>" 
                                    value="0" 
                                    <?= (!isset($obs->critical_observation) || $obs->critical_observation == 0) ? 'checked' : '' ?>> <!-- By default 'No' checked rahega -->
                              <label class="form-check-input-label form-check-label text-danger" for="crit_no_<?= $obs->id ?>">No</label>
                          </div>
                      </div>



                      <label class="form-label fw-bold">Observation <?= $i; ?><span class="text-danger">*</span></label>
                      <textarea class="form-control" name="comments[]" rows="1"><?= htmlspecialchars($obs->observation_text) ?></textarea>

                      
                  </div>
              <?php $i++;} ?>
          <?php } else { ?>
             
              <?php for ($i = 1; $i <= 5; $i++) { ?>
        <div class="comment-box mb-2">
            <input type="hidden" name="obs_id[]" value="">


            <div class="critical-box d-flex align-items-center gap-3 mt-1">
                  <label class="form-label fw-bold small text-secondary mb-0">Critical Observation?</label>
                  
                  <div class="form-check form-check-inline mb-0">
                      <!-- Name mein ($i-1) ya loop ka actual $key use karein taaki backend index perfectly match ho -->
                      <input class="form-check-input" type="radio" 
                            name="critical_observation[]" 
                            id="crit_yes_<?= $i ?>" 
                            value="1">
                      <label class="form-check-label text-success" for="crit_yes_<?= $i ?>">Yes</label>
                  </div>
                  
                  <div class="form-check form-check-inline mb-0">
                      <input class="form-check-input" type="radio" 
                            name="critical_observation[<?= $i-1 ?>]" 
                            id="crit_no_<?= $i ?>" 
                            value="0" checked> <!-- By default 'No' checked rahega -->
                      <label class="form-check-label text-danger" for="crit_no_<?= $i ?>">No</label>
                  </div>
              </div>

            <label class="form-label fw-bold">
                Observation <?= $i ?> <span class="text-danger">*</span>
            </label>

            <textarea class="form-control" name="comments[]" rows="1" placeholder="Enter comment"></textarea>
        </div>
         <?php } ?>
          <?php } ?>

      </div>

      <?php */ ?>

      <div id="commentWrapper" class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-light">
            <tr>
                <th style="width: 8%;">S.No.</th>
                <th style="width: 25%;">Critical Observation?</th>
                <th>Observation Text / Comment <span class="text-danger">*</span></th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($ObservationData)) { ?>
                <!-- ================= EDIT MODE (Load Old Observations) ================= -->
                <?php 
                $i = 1;
                foreach ($ObservationData as $obs) { ?>
                    <tr>
                        <!-- Serial Number & Hidden ID -->
                        <td>
                            <span class="fw-bold"><?= $i; ?></span>
                            <input type="hidden" name="obs_id[]" value="<?= $obs->id ?>">
                        </td>

                        <!-- Critical Radio Buttons -->
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="radio" 
                                           name="critical_observation[<?= $obs->id ?>]" 
                                           id="crit_yes_<?= $obs->id ?>" 
                                           value="1" 
                                           <?= (isset($obs->critical_observation) && $obs->critical_observation == 1) ? 'checked' : '' ?>>
                                    <label class="form-check-label text-success fw-semibold" for="crit_yes_<?= $obs->id ?>">Yes</label>
                                </div>
                                
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="radio" 
                                           name="critical_observation[<?= $obs->id ?>]" 
                                           id="crit_no_<?= $obs->id ?>" 
                                           value="0" 
                                           <?= (!isset($obs->critical_observation) || $obs->critical_observation == 0) ? 'checked' : '' ?>>
                                    <label class="form-check-label text-danger fw-semibold" for="crit_no_<?= $obs->id ?>">No</label>
                                </div>
                            </div>
                        </td>

                        <!-- Observation Textarea -->
                        <td>
                            <textarea class="form-control" name="comments[]" rows="1" required><?= htmlspecialchars($obs->observation_text) ?></textarea>
                        </td>
                    </tr>
                <?php $i++; } ?>

            <?php } else { ?>
                <!-- ================= ADD MODE (Blank Template Rows) ================= -->
                <?php for ($i = 1; $i <= 5; $i++) { ?>
                    <tr>
                        <!-- Serial Number & Empty Hidden ID -->
                        <td>
                            <span class="fw-bold"><?= $i; ?></span>
                            <input type="hidden" name="obs_id[]" value="">
                        </td>

                        <!-- Critical Radio Buttons -->
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="form-check mb-0">
                                    <!-- FIX: Dono inputs ka name exact match hona chahiye group banane ke liye -->
                                    <input class="form-check-input" type="radio" 
                                           name="critical_observation[<?= $i-1 ?>]" 
                                           id="crit_yes_blank_<?= $i ?>" 
                                           value="1">
                                    <label class="form-check-label text-success fw-semibold" for="crit_yes_blank_<?= $i ?>">Yes</label>
                                </div>
                                
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="radio" 
                                           name="critical_observation[<?= $i-1 ?>]" 
                                           id="crit_no_blank_<?= $i ?>" 
                                           value="0" checked>
                                    <label class="form-check-label text-danger fw-semibold" for="crit_no_blank_<?= $i ?>">No</label>
                                </div>
                            </div>
                        </td>

                        <!-- Observation Textarea -->
                        <td>
                            <textarea class="form-control" name="comments[]" rows="1" placeholder="Enter comment" required></textarea>
                        </td>
                    </tr>
                <?php } ?>
            <?php } ?>
        </tbody>
    </table>
</div>

    <button type="button" id="addMoreComment" class="btn btn-sm btn-secondary mt-2">Add More</button>
</div>

  <div class="form-group">
    <label for="inspection_status">Status</label>
    <select class="form-control" id="inspection_status" name="inspection_status" required>
      <option value="1">Completed</option>
    </select>
  </div>

  <div class="btn-toolbar justify-content-end">
    <button type="button" id="inspectionSubmit" class="btn btn-primary">Add Inspection Report</button>
  </div>
</form>

<style>
.comment-box {
    display: flex;
    align-items: flex-start;
    gap: 8px;
}

.comment-box textarea {
    flex: 1;   /* textarea full width rahega */
}

.comment-box button {
    height: 38px;  /* input height ke equal */
}
</style>

