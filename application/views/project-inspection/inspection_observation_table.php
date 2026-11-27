 
       
        <div class="inner-repeater-card">
             <h2 class="inner-repeater-title mb-2">Observation & Response</h2>
            <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper">
                <table class="table table-bordered table-striped align-middle text-wrap-table">
                    <thead class="table-dark">
                        <tr>
                            <th>Sr.No</th>
                            <th>Inspection Observation</th>
                            <th>Inspection Observation Answer</th>
                            <th>Comments by Quality Control Cell</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($observations)) {
                            $i = 1;
                            foreach ($observations as $obs) {
                                $rowClass = '';
                                            if (isset($obs['qc_checked'])) {
                                                $rowClass = ($obs['qc_checked'] == 1) ? 'table-success' : 'table-danger';
                                            }
                                    ?>
                                 <tr class="<?= $rowClass ?>" data-rowId="<?= $obs['id'] ?>">
                                    <td data-title="Sr.No"><?= $i++ ?></td>
                                    <td data-title="Inspection Observation"><?= htmlspecialchars($obs['observation_text']) ?>
                                     
                                       <?php if (!empty($obs['created_on'])) { ?>
                                                  <br>
                                                  <small class="badge bg-light text-primary border mt-2 px-2 py-1">
                                                      <?= date('Y-m-d H:i:s', strtotime($obs['created_on'])) ?>
                                                  </small>
                                              <?php } ?>
                                </td>
                                    <td data-title="Inspection Observation Answer">
                                        <?php if(isset($obs['qc_checked'])) { ?>

                                              <?php if($obs['qc_checked'] ==1){ ?> 
                                                        <?= htmlspecialchars($obs['observation_answer'] ?? '') ?> <br>
                                              
                                              <?php }else if($obs['qc_checked'] == 0) {?>
                                                         <!-- #region -->
                                                          <?= htmlspecialchars($obs['observation_answer'] ?? '') ?> <br>
                                                        Latest Remark : 
                                                        <textarea class="form-control observation-answer-second" name="observation_answer_second[<?= $obs['id'] ?>]" rows="2"
                                                        placeholder="Enter Updated observation Comments here..."><?= htmlspecialchars($obs['observation_answer_second'] ?? '') ?></textarea>
                                              
                                              <?php } ?>
                                            
                                               <textarea class="form-control observation-answer1 d-none" name="observation_answer[<?= $obs['id'] ?>]" rows="2"
                                            placeholder="Enter answer  here..."><?= htmlspecialchars($obs['observation_answer'] ?? '') ?></textarea>

                                      <?php  }else{ ?> 
                                      
                                              <textarea class="form-control observation-answer" name="observation_answer[<?= $obs['id'] ?>]" rows="2"
                                            placeholder="Enter answer  here..."><?= htmlspecialchars($obs['observation_answer'] ?? '') ?></textarea>
                                      
                                      <?php } ?>
                                          <?php if (!empty($obs['updated_on'])) { ?>
                                                      <br>
                                                      <small class="badge bg-light text-primary border mt-2 px-2 py-1">
                                                          <?= date('Y-m-d H:i:s', strtotime($obs['updated_on'])) ?>
                                                      </small>
                                                  <?php } ?>

                                     
                                    </td>
                                     <td data-title="Comments by Quality Control Cell"><?= htmlspecialchars($obs['qc_comments'] ?? '') ?></td>
                                </tr>

                            <?php }
                        } else { ?>
                            <tr>
                                <td colspan="3" class="text-center p-0">
                                    <div class="alert alert-danger mb-0">
                                        <b>No Observation Found</b>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>

                </table>
            </div>
        </div>
 