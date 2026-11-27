  <div class="card-body zoom-content p-1 monitoring-list-view">


    <?php
    // Generate dropdown
    list($years, $currentFY) = getFinancialYears();
    ?>

    <form method="post" action="" class="needs-validation form-layout w-100" id="EditRaiseAndProcessDemandForm" enctype="multipart/form-data" novalidate>
      <input type="hidden" name="fund_demand_id" id="fund_demand_id" value="<?= $DemandData->id ?>">
      <div class="row">

        <div class="col-lg-12">
          <div class="list-view-card mb-2">
            <div class="list-header-card">
              <h3 class="list-card-title">Fund Demand Details</h3>
            </div>
            <div class="list-card-body">
              <div class="row">

               <div class="form-group col-md-4">
                  <label for="project_amount_type" class="form-label">Amount Type <span class="text-danger">*</span></label>
                  <select class="form-control" id="project_amount_type" name="project_amount_type" required>
                    <option value="">Select Amount Type</option>
                    <option <?= (isset($DemandData->project_amount_type) && $DemandData->project_amount_type == 1) ? 'selected' : '' ?> value="1">Project Amount</option>
                    <option <?= (isset($DemandData->project_amount_type) && $DemandData->project_amount_type == 2) ? 'selected' : '' ?> value="2">LA Amount</option>
                  </select>
                </div>

                <div class="form-group col-md-4">
                  <label for="department_id" class="form-label">Department</label>
                  <select class="form-control" id="department_id" name="department_id" required>
                    <option value="">Select Department</option>
                    <?php foreach ($project_data as $proj) { ?>
                      <option value="<?= $proj->agency_id ?>"
                        <?= (isset($DemandData->department_id) && $DemandData->department_id == $proj->agency_id) ? 'selected' : '' ?>><?= htmlspecialchars($proj->agency_name) ?></option>
                    <?php } ?>
                  </select>
                </div>



                <div class="form-group col-md-4">
                  <label for="executive_agency_id" class="form-label">Executive Agency</label>
                  <select class="form-control" id="executive_agency_id" name="executive_agency_id" required>
                    <option value="">Select Agency</option>
                    <?php foreach ($agency as $row): ?>
                      <option value="<?= $row->agency_id ?>"
                        <?= (isset($DemandData->executive_agency_id) && $DemandData->executive_agency_id == $row->agency_id) ? 'selected' : '' ?>><?= htmlspecialchars($row->agency_name) ?> </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <!-- #region -->
                <div class="form-group col-lg-4">
                  <label for="financial_year" class="form-label">Financial Year</label>
                  <select class="form-control" id="financial_year" name="financial_year" required>
                    <?php foreach ($years as $fy) {
                    ?>
                      <option value="<?= $fy ?>"
                        <?= (isset($DemandData->financial_year) && $DemandData->financial_year == $fy) ? 'selected' : '' ?>><?= $fy ?> </option>
                    <?php } ?>
                  </select>
                </div>

                <?php
                $selectedProjects = [];

                if (!empty($DemandData->project_id)) {
                  // $selectedProjects = explode(',', $DemandData->project_id);
                  $selectedProjects = array_map(
                    'intval',
                    explode(',', (string)$DemandData->project_id)
                  );
                }


                ?>

                <div class="form-group col-md-12">
                  <label for="project_id" class="form-label">Project</label>
                  <select class="form-control form-select" id="project_id" name="project_id[]" multiple onchange="AddNewloadProjectAmounts(this)">
                    <?php foreach ($projectsList as $off): ?>
                      <option value="<?= $off->project_id ?>"
                        <?= in_array($off->project_id, $selectedProjects) ? 'selected' : '' ?>><?= htmlspecialchars($off->project_title) ?> </option>
                    <?php endforeach; ?>
                  </select>
                  <div class="invalid-feedback">Please select an Project.</div>
                </div>



                <div class="form-group  col-lg-4">
                  <label for="demand_letter_no" class="form-label">Demand Letter No.</label>
                  <input type="text" class="form-control" id="demand_letter_no" name="demand_letter_no" value="<?= $DemandData->demand_letter_no ?>" placeholder="Enter Demand Letter no." required>
                </div>

                <div class="form-group  col-lg-4 ">
                  <label for="letter_date" class="form-label">Demand Letter Date</label>
                  <input type="date" class="form-control" id="letter_date" name="letter_date" placeholder="Enter Demand Letter Date"
                    value="<?= isset($DemandData->letter_date) ? date('Y-m-d', strtotime($DemandData->letter_date)) : '' ?>"
                    required>
                </div>
                <div class="form-group  col-lg-4">
                  <label for="letter_addressed_to" class="form-label">Letter Addressed to</label>
                  <input type="text" class="form-control" id="letter_addressed_to" name="letter_addressed_to" placeholder="Enter Letter Addressed to"
                    value="<?= isset($DemandData->letter_addressed_to) ? htmlspecialchars($DemandData->letter_addressed_to) : '' ?>"

                    required>
                </div>

                <div class="form-group  col-lg-4">
                  <label for="letter_upload" class="form-label">Letter Upload</label>
                  <input type="file" class="form-control" id="letter_upload" name="letter_upload" accept="application/pdf" required>
                  <?php if (!empty($DemandData->letter_upload)) { ?>
                    <small class="text-success">
                      Existing File:
                      <a href="<?= base_url($DemandData->letter_upload) ?>" target="_blank">
                        View PDF
                      </a>
                    </small>
                  <?php } ?>
                </div>

                <div class="form-group  col-lg-4">
                  <label for="requesting_from_department" class="form-label">Requesting to Department</label>
                  <select class="form-control" id="requesting_from_department" name="requesting_from_department" readonly>
                    <!--<option value="">Select department</option>-->
                    <?php foreach ($departmentList as $list):

                      $select = '';
                      if ($list->agency_id == 207) {
                        $select = 'selected';
                      }
                    ?>
                      <option value="<?= $list->agency_id ?>" <?= $select ?>><?= $list->agency_name ?> </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="form-group col-md-12">
                  <label for="demand_remarks" class="form-label">Demand Remarks</label>
                  <textarea class="form-control" id="demand_remarks" name="demand_remarks" placeholder="Enter Demand Remarks"><?= isset($DemandData->demand_remarks) ? trim($DemandData->demand_remarks) : '' ?></textarea>
                  <div class="invalid-feedback">Please Enter Remarks</div>
                </div>
              </div>
            </div>
          </div>
        </div>





        <div class="col-lg-12">
          <div class="list-view-card mb-2">
            <div class="list-header-card">
              <h3 class="list-card-title">Fund Process Details</h3>
            </div>
            <div class="list-card-body">
              <div class="row">
                <!-- NEW PROCESSING FIELDS -->
                <div class="form-group col-lg-4 col-md-6 col-sm-12">
                  <label class="form-label">Processing Letter Ref No.</label>
                  <input type="text" class="form-control" id="processing_letter_ref_no" value="<?= $DemandData->processing_letter_ref_no ?>" name="processing_letter_ref_no" required>
                </div>
                <!-- #region -->

                <div class="form-group col-lg-4 col-md-6 col-sm-12">
                  <label for="process_letter_date" class="form-label">Processing Letter Date</label>
                  <input type="date" class="form-control" id="process_letter_date" name="process_letter_date" value="<?= $DemandData->processed_at ?>" placeholder="Enter Processing Letter Date" required>
                  <div class="invalid-feedback">Please Enter Processing Letter Date</div>
                </div>


                <div class="form-group col-lg-4 col-md-6 col-sm-12">
                  <label class="form-label">Processing Letter Upload (PDF)</label>
                  <input type="file" class="form-control" id="procesing_letter_upload" name="procesing_letter_upload" accept="application/pdf">
                  <?php if (!empty($DemandData->processing_letter_upload)) { ?>
                    <small class="text-success">
                      Existing File:
                      <a href="<?= base_url($DemandData->processing_letter_upload) ?>" target="_blank">
                        View PDF
                      </a>
                    </small>
                  <?php } ?>
                </div>

                <div class="form-group col-lg-12 col-md-12 col-sm-12">
                  <label class="form-label">Processed Remarks</label>
                  <textarea class="form-control" id="processed_remarks" name="processed_remarks"><?= isset($DemandData->processed_remarks) ? trim($DemandData->processed_remarks) : '' ?></textarea>
                </div>
              </div>
            </div>
          </div>
        </div>



        <!-- List View In Table -->
        <div class="col-lg-12">
          <div >

            <div class="list-view-card" id="projectDemandProcessAmountBothEditContainer">
              <div class="list-header-card">
                <h3 class="list-card-title">Project Demand & Process Amount Details</h3>
                <div class="count-view-card">
                  <p class="label-text m-0">Total Selected Projects <span class="count-text"><?= count($ProjectFundDemandData) ?></span></p>
                </div>
              </div>
              <div class="list-card-body">
                <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper">
                  <table class="table table-striped table-bordered text-wrap-table mb-0">
                    <thead>
                      <tr>
                        <th width="40%">Project Name</th>
                        <th width="30%">Demand Amount (INR)</th>
                        <th width="30%">Process Amount (INR)</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php

                      foreach ($ProjectFundDemandData as $p) { ?>
                        <tr>
                          <td data-title="Project Name">
                            <?= htmlspecialchars($p->project_title) ?>
                            <input type="hidden" name="project_wise_fund_demand_process_id[]" value="<?= $p->id ?>">
                            <input type="hidden" name="project_ids_selected[]" value="<?= $p->project_id ?>">
                          </td>

                          <td data-title="Demand Amount (INR)">
                            <input type="text" class="form-control project_demand_amount" name="project_demand_amount[<?= $p->project_id ?>]" placeholder="Enter Demand Amount" value="<?= $p->project_demand_amount ?>" onkeypress="onlynumeric(event)" onkeyup="calculateTotalDemand(this)" required>
                            <div class="invalid-feedback">Please enter amount.</div>
                          </td>

                          <td data-title="Process Amount (INR)">
                            <input type="text" class="form-control project_process_amount" name="project_process_amount[<?= $p->project_id ?>]" placeholder="Enter Process Amount" value="<?= $p->project_process_amount ?>" onkeypress="onlynumeric(event)" onkeyup="calculateTotalProcess(this)" required>
                            <div class="invalid-feedback">Please enter amount.</div>
                          </td>
                        </tr>
                      <?php } ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
          <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper mt-2">
            <table class="table table-striped table-bordered text-wrap-table mb-0">
              <tr>
                <th width="40%" class="text-right">Total Demand Amount (INR)</th>
                <th width="30%"><input type="text" class="form-control" id="demand_amount" value="<?= $DemandData->demand_amount ?>" name="demand_amount" onkeypress="onlynumeric(event)"
                    placeholder="Enter Total Amount" required></th>
                <th width="30%"><input type="text" class="form-control" id="processed_amt" value="<?= $DemandData->processed_amt ?>" name="processed_amt" onkeypress="onlynumeric(event)"
                    placeholder="Enter Total Amount" required></th>
              </tr>
            </table>
          </div>
        </div>
      </div>
      <div class="btn-toolbar justify-content-end">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="button" id="EditRaiseAndProcessDemand" class="btn btn-primary">Process Fund Demand</button>
      </div>
    </form>

  </div>