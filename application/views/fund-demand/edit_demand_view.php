<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Edit Fund Demand</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- DataTables CSS -->
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/glightbox.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
  <?php $this->load->view('common/dashhead'); ?>
</head>

<body>
  <?php $this->load->view('common/dashheader'); ?>
  <main>
    <div class="page-header-view py-2 mb-3">
      <div class="container-fluid">
        <div class="page-top-title page-header m-0">
          <h2>Edit Fund Demand</h2>
          <div class="btn-toolbar">
            <!-- <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addModal">
              <i class="fa fa-clipboard-check"></i>
              <span class="btn-text">Action Tracking Report</span>
            </button> -->

            <a href="<?= base_url('FundDemand/FundDemandList'); ?>" class="btn btn-sm">
              <span class="btn-text">Back</span>
            </a>

          </div>
        </div>
      </div>
    </div>
    <div class="container-fluid">

      <div class="main-body-content">
        
        

        <div class="card shadow rounded-4 border-none">
          <div class="card-body zoom-content p-1 monitoring-list-view">
           

   <?php
    // Generate dropdown
    list($years, $currentFY) = getFinancialYears();
   ?>       
 
            <form method="post" action="" class="needs-validation form-layout w-100" id="addForm" enctype="multipart/form-data" novalidate>
              <input type="hidden" name="fundid" id="fundid" value="<?= $DemandData->id ?>">
              <div class="row">

                <div class="form-group col-md-6">
                  <label for="department_id" class="form-label">Department</label>
                  <select class="form-control" id="department_id" name="department_id" required>
                    <option value="">Select Department</option>
                    <?php foreach ($project_data as $proj) { ?>
                      <option value="<?= $proj->agency_id ?>"
                       <?= (isset($DemandData->department_id) && $DemandData->department_id == $proj->agency_id) ? 'selected' : '' ?>
                      ><?= htmlspecialchars($proj->agency_name) ?></option>
                    <?php } ?>
                  </select>
                  <div class="invalid-feedback">Please select a Department.</div>
                </div>

                <div class="form-group col-md-6">
                  <label for="executive_agency_id" class="form-label">Executive Agency</label>
                  <select class="form-control" id="executive_agency_id" name="executive_agency_id" required>
                    <option value="">Select Agency</option>
                    <?php foreach ($agency as $row): ?>
                      <option value="<?= $row->agency_id ?>"
                       <?= (isset($DemandData->executive_agency_id) && $DemandData->executive_agency_id == $row->agency_id) ? 'selected' : '' ?>
                      ><?= htmlspecialchars($row->agency_name) ?> </option>
                    <?php endforeach; ?>
                  </select>
                  <div class="invalid-feedback">Please select an Agency.</div>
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
                        <?= in_array($off->project_id, $selectedProjects) ? 'selected' : '' ?>
                      ><?= htmlspecialchars($off->project_title) ?> </option>
                    <?php endforeach; ?>
                  </select>
                  <div class="invalid-feedback">Please select an Project.</div>
                </div>



                <!-- List View In Table -->
                <div class="col-lg-12">
                  <div id="projectDemandAmountContainer">
                    
                    <div class="list-view-card" id="projectDemandProcessAmountBothEditContainer">
                            <div class="list-header-card">
                                <h3 class="list-card-title">Project Demand Amounts</h3>
                                <div class="count-view-card">
                                    <p class="label-text m-0">Total Selected Projects <span class="count-text"><?= count($ProjectFundDemandData) ?></span></p>
                                </div>
                            </div>
                            <div class="list-card-body">
                                <div class="grid-view-tbl">
                                    <table class="table table-bordered table-striped mb-0">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th width="60%">Project Name</th>
                                                <th width="40%">Demand Amount (INR)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($ProjectFundDemandData as $p) { ?>
                                                <tr>
                                                    <td>
                                                        <?= htmlspecialchars($p->project_title) ?>
                                                        <input type="hidden" name="project_ids_selected[]" value="<?= $p->project_id ?>">
                                                    </td>

                                                    <td>
                                                        <input type="text" class="form-control project_demand_amount" name="project_demand_amount[<?= $p->project_id ?>]" placeholder="Enter Demand Amount" value="<?= $p->project_demand_amount ?>" onkeypress="onlynumeric(event)" onkeyup="calculateTotalDemand(this)" required>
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
                  <div class="grid-view-tbl mt-2">
                    <table class="table table-bordered table-striped">
                      <tr>
                        <th width="60%" class="text-right">Total Demand Amount (INR)</th>
                        <th width="40%"><input type="text" class="form-control" id="demand_amount"  value="<?= $DemandData->demand_amount ?>" name="demand_amount" onkeypress="onlynumeric(event)"
                            placeholder="Enter Total Amount" required></th>
                      </tr>
                    </table>
                  </div>
                </div>


                 <!-- <div class="form-group col-md-12" id="projectDemandProcessAmountBothEditContainer"></div> -->



                <div class="form-group col-lg-4 col-md-6 col-sm-12">
                  <label for="financial_year" class="form-label">Financial Year</label>
                  <select class="form-control" id="financial_year" name="financial_year" required>
                    <?php foreach ($years as $fy) {
                    ?>
                      <option value="<?= $fy ?>"
                        <?= (isset($DemandData->financial_year) && $DemandData->financial_year == $fy) ? 'selected' : '' ?>
                      ><?= $fy ?> </option>
                    <?php } ?>
                  </select>
                  <div class="invalid-feedback">Please select financial year.</div>
                </div>

                <div class="form-group  col-lg-4 col-md-6 col-sm-12">
                  <label for="demand_letter_no" class="form-label">Demand Letter No.</label>
                  <input type="text" class="form-control" id="demand_letter_no" name="demand_letter_no" value="<?= $DemandData->demand_letter_no ?>" placeholder="Enter Demand Letter no." required>
                  <div class="invalid-feedback">Please Enter Demand Letter No..</div>
                </div>

                <div class="form-group  col-lg-4 col-md-6 col-sm-12">
                  <label for="letter_date" class="form-label">Demand Letter Date</label>
                  <input type="date" class="form-control" id="letter_date" name="letter_date" placeholder="Enter Demand Letter Date"
                   value="<?= isset($DemandData->letter_date) ? date('Y-m-d', strtotime($DemandData->letter_date)) : '' ?>"
                  required>
                  <div class="invalid-feedback">Please Enter Demand Letter Date</div>
                </div>
                <div class="form-group  col-lg-4 col-md-6 col-sm-12">
                  <label for="letter_addressed_to" class="form-label">Letter Addressed to</label>
                  <input type="text" class="form-control" id="letter_addressed_to" name="letter_addressed_to" placeholder="Enter Letter Addressed to"
                  value="<?= isset($DemandData->letter_addressed_to) ? htmlspecialchars($DemandData->letter_addressed_to) : '' ?>"

                  required>
                  <div class="invalid-feedback">Please Enter Letter Addressed to</div>
                </div>

                <div class="form-group  col-lg-4 col-md-6 col-sm-12">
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
                  <div class="invalid-feedback">Please Select File</div>
                </div>



                <div class="form-group  col-lg-4 col-md-6 col-sm-12">
                  <label for="requesting_from_department" class="form-label">Requesting to Department</label>
                  <select class="form-control" id="requesting_from_department" name="requesting_from_department" readonly>
                    <!--<option value="">Select department</option>-->
                    <?php foreach ($departmentList as $list):

                      $select = '';
                      if ($list->agency_id == 207) {
                        $select = 'selected';
                      }
                    ?>
                      <option value="<?= $list->agency_id ?>" <?= $select ?>><?=$list->agency_name?> </option>
                    <?php endforeach; ?>
                  </select>
                  <div class="invalid-feedback">Please select department.</div>
                </div>


                <div class="form-group col-md-12">
                  <label for="demand_remarks" class="form-label">Demand Remarks</label>
                 <textarea class="form-control" id="demand_remarks" name="demand_remarks" placeholder="Enter Demand Remarks"><?= isset($DemandData->demand_remarks) ? trim($DemandData->demand_remarks) : '' ?></textarea>

                  <div class="invalid-feedback">Please Enter Remarks</div>
                </div>


              </div> <!-- form-row -->
              <div class="btn-toolbar justify-content-end">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" id="SaveRaiseFund" class="btn btn-primary">Submit</button>
              </div>
            </form>
           
           

            </div>

          </div>

        </div>
      </div>
    </div>
  </main>


  <!-- MODAL: Add Ispection Report -->





  <?php $this->load->view('common/dashfooter'); ?>
  <!-- JAVASCRIPT -->
  <?php $this->load->view('common/dashfoot'); ?>
  <!-- DataTables JS -->
  <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
  <!-- DataTables Buttons extension -->
  <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
  <script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
  <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>

<script>    

$(document).ready(function() {

            $('#project_id').multiselect({
            includeSelectAllOption: true,
            enableFiltering: true,
            enableCaseInsensitiveFiltering: true,
            buttonWidth: '100%',
            nonSelectedText: 'Select Project',
            allSelectedText: 'All Selected',
            nSelectedText: 'selected'
        });


        $('#SaveRaiseFund').on('click', function(e) {
        var department_id = $('#department_id').val();
        var demand_amount = $('#demand_amount').val();
        var demand_letter_no = $('#demand_letter_no').val();
        var letter_date = $('#letter_date').val();
        var letter_addressed_to = $('#letter_addressed_to').val();
        var requesting_from_department = $('#requesting_from_department').val();
        var financial_year = $('#financial_year').val();
        var demand_amount = parseFloat($('#demand_amount').val()) || 0;

        var total = 0;
       var invalidAmount = false;

        $(".project_demand_amount").each(function () {
            var val = $(this).val().trim();

            // empty ya non-numeric skip
            if (val === "" || isNaN(val)) {
                return;
            }

            val = parseFloat(val);

            //  validation: amount must be > 0
            if (val <= 0) {
                invalidAmount = true;
                return false; // break loop
            }

            total += val;
        });

        if (!department_id) {
          Swal.fire('Error', 'Please select a department', 'error');
          return;
        }

        if (!demand_amount) {
          Swal.fire('Error', 'Please enter demand amount', 'error');
          return;
        }

        if (invalidAmount) {
            Swal.fire('Error', 'Project demand amount must be greater than 0','error');
            return;
        }

        if (total !== demand_amount) {

          Swal.fire('Error', "Total Project Demand Amount  must be equal to Total Demand Amount ", 'error');
          return; // Stop form submit
        }
        if (!financial_year) {
          Swal.fire('Error', 'Please select financial year', 'error');
          return;
        }
        if (!demand_letter_no) {
          Swal.fire('Error', 'Please enter demand letter no.', 'error');
          return;
        }
        if (!letter_date) {
          Swal.fire('Error', 'Please select letter date', 'error');
          return;
        }
        if (!letter_addressed_to) {
          Swal.fire('Error', 'Please enter letter addressed to', 'error');
          return;
        }
        if (!requesting_from_department) {
          Swal.fire('Error', 'Please select requesting from department', 'error');
          return;
        }

        var form = $('#addForm')[0];
        var formData = new FormData(form);

        $.ajax({
          url: "<?= base_url('FundDemand/addFundDeamand') ?>",
          type: 'POST',
          data: formData,
          dataType: 'json',
          processData: false,
          contentType: false,
          beforeSend: function() {
            $(form).find('button[type="submit"]').prop('disabled', true).text('Saving...');
          },
          success: function(response) {
            if (response.status == '1') {
              Swal.fire('Success', 'Fund demand saved successfully!', 'success');
              setTimeout(function() {
                location.reload();
              }, 1000);
            } else {
              Swal.fire('Error', response.message || 'Something went wrong!', 'error');
            }
          },
          error: function(xhr, status, error) {
            Swal.fire('Error', 'AJAX error: ' + error, 'error');
          },
          complete: function() {
            $(form).find('button[type="button"]').prop('disabled', false).text('Submit');
          }
        });
      });

});

function calculateTotalDemand(inputElement) {
      let total = 0;
      let formId = $(inputElement).closest("form").attr("id");
      $(".project_demand_amount").each(function() {
        let val = $(this).val().trim();

        if (val !== "" && !isNaN(val)) {
          total += parseFloat(val);
        }
      });

      // total को main demand_amount input में set करो
      //$("#demand_amount").val(total);
      $("#" + formId + " #demand_amount").val(total);
    }

function AddNewloadProjectAmounts(el) {
        // alert('aaaa');
          let project_ids = $(el).val();   // <-- this se value     
          let fundid = $(el).closest('form').find('input[name="fundid"]').val();
          if (!fundid) {
              $("#projectDemandProcessAmountBothEditContainer").html("");
              return;
          }
          $.ajax({
            url: "<?= base_url('FundDemand/GetProjectFundDemandDetail') ?>",
            type: "POST",
            data: {
              project_ids : project_ids,
              fundid: fundid,
              type: 'FUND_DEMAND_ONLY_ADD'
            },
            dataType: "html",
            success: function(response) {
              $("#projectDemandProcessAmountBothEditContainer").html(response);
            }
          });
        }
</script>
</body>

</html> 
 
 
 