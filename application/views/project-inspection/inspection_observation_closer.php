 
       
        <div class="inner-repeater-card">
             <h2 class="inner-repeater-title mb-2">Observation & Response</h2>
            <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper">
                <table class="table table-bordered table-striped align-middle text-wrap-table">
                   <thead class="table-dark">
                                    <tr>
                                        <th>Sr.No</th>
                                        <th>Inspection Observation</th>
                                        <th>Inspection Observation Answer</th>
                                        <th>Check by Quality Control Cell</th>
                                        <th>Comments by Quality Control Cell</th>
                                        <th>Critical Observation</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($observations)) {
                                        $i = 1;
                                        foreach ($observations as $obs) {
                                            $id              = (int) ($obs['id'] ?? 0);
                                            $observationText = htmlspecialchars($obs['observation_text'] ?? '');
                                            $answerText      = htmlspecialchars($obs['observation_answer'] ?? '');
                                            // Expecting qc_checked as 1/0 or true/false
                                            $qcChecked       = !empty($obs['qc_checked']) ? 1 : 0;
                                            $critical_observation       = !empty($obs['critical_observation']) ? 1 : 0;
                                            $qcComments      = htmlspecialchars($obs['qc_comments'] ?? '');

                                            $rowClass = '';
                                            if (isset($obs['qc_checked'])) {
                                                $rowClass = ($obs['qc_checked'] == 1) ? 'table-success' : 'table-danger';
                                            }
                                    ?>
                                        <tr class="<?= $rowClass ?>">
                                            <td data-title="Sr.No"><?= $i++ ?></td>

                                            <td data-title="Inspection Observation">
                                               <span style="<?= ($critical_observation == 1) ? 'color: red; font-weight: bold;' : '' ?>">
                                                        <?= $observationText ?>
                                                    </span>
                                               
                                                 <?php if (!empty($obs['created_on'])) { ?>
                                                  <br>
                                                  <small class="badge bg-light text-primary border mt-2 px-2 py-1">
                                                      <?= date('Y-m-d H:i:s', strtotime($obs['created_on'])) ?>
                                                  </small>
                                              <?php } ?>
                                            </td>

                                            <td data-title="Inspection Observation Answer">

                                                <span><?= $answerText ?></span> <br>
                                               
                                                <?php if (!empty(trim($obs['observation_answer_second'] ?? ''))) : ?>
                                                    <?= 'Latest Remark : ' . htmlspecialchars($obs['observation_answer_second']) ?>
                                                <?php endif; ?>

                                                <textarea
                                                    class="form-control observation-answer d-none"
                                                    name="observation_answer[<?= $id ?>]"
                                                    rows="2"
                                                    placeholder="Enter answer here..."><?= $answerText ?></textarea>

                                                      <?php if (!empty($obs['updated_on'])) { ?>
                                                      <br>
                                                      <small class="badge bg-light text-primary border mt-2 px-2 py-1">
                                                          <?= date('Y-m-d H:i:s', strtotime($obs['updated_on'])) ?>
                                                      </small>
                                                  <?php } ?>
                                            </td>

                                            <!-- Check by Quality Control Cell -->
                                            <td data-title="Check by Quality Control Cell" class="text-center">
                                                <!-- Hidden field ensures 0 is sent when checkbox is unchecked -->
                                                <input type="hidden" name="qc_checked[<?= $id ?>]" value="0">
                                                <div class="form-check d-inline-block">
                                                    <input
                                                        class="form-check-input"
                                                        type="checkbox"
                                                        id="qc_checked_<?= $id ?>"
                                                        name="qc_checked[<?= $id ?>]"
                                                        value="1"
                                                        <?= $qcChecked ? 'checked' : '' ?>>
                                                  
                                                </div>
                                            </td>

                                            <!-- Comments by Quality Control Cell -->
                                            <td data-title="Comments by Quality Control Cell">
                                                <textarea
                                                    class="form-control qc_comments"
                                                    name="qc_comments[<?= $id ?>]"
                                                    rows="2"
                                                    placeholder="Enter QC comments here..."><?= $qcComments ?></textarea>
                                            </td>
                                            <td data-title="Critical Observation">
                                               <!-- <div class="form-check d-inline-block">
                                                    <input
                                                        class="form-check-input"
                                                        type="radio"
                                                        id="critical_observation_<?= $id ?>"
                                                        name="critical_observation[<?= $id ?>]"
                                                        value="1"
                                                        <?= $critical_observation ? 'checked' : '' ?>>
                                                </div> -->
                                                
                                                <div class="form-check d-inline-block me-3">
                                                        <input
                                                            class="form-check-input"
                                                            type="radio"
                                                            id="critical_observation_yes_<?= $id ?>"
                                                            name="critical_observation[<?= $id ?>]"
                                                            value="1"
                                                            <?= ($critical_observation == 1) ? 'checked' : '' ?>>
                                                        <label class="form-check-label" for="critical_observation_yes_<?= $id ?>">
                                                            Yes
                                                        </label>
                                                    </div>

                                                    <div class="form-check d-inline-block">
                                                        <input
                                                            class="form-check-input"
                                                            type="radio"
                                                            id="critical_observation_no_<?= $id ?>"
                                                            name="critical_observation[<?= $id ?>]"
                                                            value="0"
                                                            <?= ($critical_observation == 0 || $critical_observation === null || $critical_observation === '') ? 'checked' : '' ?>>
                                                        <label class="form-check-label" for="critical_observation_no_<?= $id ?>">
                                                            No
                                                        </label>
                                                    </div>

                                            </td>

                                        </tr>
                                    <?php }
                                    } else { ?>
                                        <tr>
                                            <td colspan="5" class="text-center p-0">
                                                <div class="alert alert-danger mb-0">
                                                    <b>No Observation Found</b>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                                ``

                </table>
            </div>
        </div>
 