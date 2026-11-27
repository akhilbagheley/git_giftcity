  <div class="map-tab-panel p-2">
      <div class="filter-area-box form-layout form-group-label">
          <div class="row">
              <div class="col-lg-6 col-xl-6 col-sm-8">
                  <div class="form-group">
                      <label for="project_id_map">Projects</label>
                      <select class="form-select form-control" id="project_id_map" name="project_id_map" aria-label="Default select example">
                          <!-- <option value="0" data-id="<?= encrypt('0') ?>">All Projects</option> -->
                          <?php
                            if (!empty($project_list)) {
                                foreach ($project_list as $proVal) {
                                    if ($proVal->project_status != 1) {
                                        continue;
                                    } ?>
                                  <option value="<?= $proVal->project_id; ?>" data-id="<?= encrypt($proVal->project_id) ?>"><?= $proVal->project_title; ?></option>
                          <?php }
                            } ?>
                      </select>
                  </div>
              </div>
              <!-- ./col -->
              <!-- <div class="col-lg-3 col-sm-4 col-12">
                           <div class="form-group btn-toolbar filter-form-btn">
                             <button type="button" class="btn btn-primary btn-submit">Submit</button>
                             <button type="button" class="btn btn-secondary btn-cancel">Cancel</button>
                           </div>
                           </div> -->
          </div>
      </div>
      <div class="map-view-area" id="googleMap"> </div>
  </div>