<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Projct Inspection Module</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- DataTables CSS -->
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <?php $this->load->view('common/dashhead'); ?>
  <link href="<?= base_url('new_assets/css/ion.rangeSlider.min.css'); ?>" rel="stylesheet" />
</head>

<body>
  <?php $this->load->view('common/dashheader'); ?>
  <main>
    <div class="page-header-view py-2 mb-3">
      <div class="container-fluid">
        <div class="page-top-title page-header m-0">
          <h2>Action Taken Edit</h2>
          <div class="btn-toolbar">

          </div>
        </div>
      </div>
    </div>
    <div class="container-fluid">
      <div class="main-body-content mb-3">
        <div class="card shadow rounded-4 border-none">
          <div class="card-body zoom-content p-1 monitoring-list-view">
            <?php if (!empty($this->session->flashdata('message'))) { ?>
              <div class="alert alert-primary alert-dismissable" role="alert">
                <?php echo $this->session->flashdata('message');
                unset($_SESSION['message']); ?>
              </div>
            <?php  } ?>



            <?php // Convert project info to JSON for use in JS
             $projectJson = json_encode($inspectionProjectInfo);
            //  print_r($projectJson);
            //  print_r($ActionSummaryData);die;
            $atr_observation_status = $ActionSummaryData->atr_observation_status;
            $atr_closer_status = $ActionSummaryData->atr_summery_closer_status;
            $observations = [];
              if(!empty($ActionSummaryData->inspection_summary_id)){
                     $observations = getinspectionObservationDataBySummaryId($ActionSummaryData->inspection_summary_id); 
                }

              
           
            ?>
            <div class="form-group">
              <label for="district_id" class="form-label">Project</label>
              <div class="multiple-selection-dropdown">
                <select name="project_id" id="project_id" class="form-control select2" required>
                  <?php if (!empty($inspectionProjectInfo)) { ?>
                    <?php foreach ($inspectionProjectInfo as $project) { 
                        
                      ?>
                      <option value="<?= $project->project_id ?>">
                        <?= htmlspecialchars($project->project_title, ENT_QUOTES, 'UTF-8'); ?>
                      </option>
                    <?php }; ?>
                  <?php }; ?>
                </select>
              </div>
            </div>
            <div class="project-details-card" id="project_details_box" style="display: none;">
              <h3 class="header-title">Project Details</h3>
              <div class="project-details-body">
                <ul class="list-view-data">
                  <li class="full-width"><span class="view-label">Project Title</span> <span class="view-label-vl" id="project_title"></span></li>
                  <li><span class="view-label">Department Name</span> <span class="view-label-vl" id="department_name"></span></li>
                  <li><span class="view-label">Executing Agency</span> <span class="view-label-vl" id="executing_agency_name"></span></li>
                </ul>
              </div>
            </div>
            <!-- ./project Details End -->

            <div class="project-details-card">
              <h3 class="header-title">Inspection Details</h3>
              <div class="project-details-body">

              <div class="row d-none">

                     <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                        <div class="form-group">
                          <label for="district_id" class="form-label">Select Inspection</label>
                          <select id="inspection_dates_select" class="form-control">
                          </select>
                        </div>
                      </div>
                      
                      <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                        <div class="form-group">
                            <label for="officerSelect" name="officer_id[]" class="form-label">Select Inspection Users</label>
                            <select id="officerSelect" multiple></select>
                          </div>
                      </div>
              </div>
               

                <div class="mt-2" id="inspectionReportDetails"></div>
                <div class="mt-2" id="inspectionReportObservastionDetails">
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
                                       // print_r( $obs);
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

                </div>
              </div>
            </div>
            <!-- ./Inspection Details End -->

            <div class="project-details-card d-none">
              <h3 class="header-title">Action Taken Inspection Review Remark</h3>
              <div class="project-details-body">
                <div class="table-grid-view table-responsive"></div>
                <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="form-group">

                      <?php
                      $hasPermission = userPermission('action_taken_inspection_review');
                      $remarkValue = !empty($ActionSummaryData->inspection_review_remark) ? $ActionSummaryData->inspection_review_remark : '';
                      ?>

                      <?php if ($hasPermission) { ?>
                        <!--  Editable textarea for users WITH permission -->
                        <textarea class="form-control"
                          id="inspection_review_remark"
                          name="inspection_review_remark"
                          lang="hi"
                          rows="3"
                          required><?= htmlspecialchars($remarkValue); ?></textarea>
                      <?php } else { ?>
                        <!--  Read-only textarea for users WITHOUT permission -->
                        <textarea class="form-control"
                          id="inspection_review_remark"
                          name="inspection_review_remark"
                          lang="hi"
                          rows="3"
                          readonly
                          disabled><?= htmlspecialchars($remarkValue); ?></textarea>
                      <?php } ?>

                    </div>
                  </div>
                  <?php if ($hasPermission) { ?>
                    <div class="col-lg-12">
                      <div class="btn-toolbar justify-content-end">
                        <button type="button" id="submitInspectionReviewRemark" class="btn btn-info">Save Action Taken Review Remark</button>
                      </div>
                    </div>
                  <?php } ?>
                </div>
              </div>
            </div>


            <div class="project-details-card">
              <h3 class="header-title">Action Taken</h3>
              <div class="project-details-body">
                <div class="table-responsive table-grid-view mobile-table-view ">
                  <table id="actionTakenRemark" class="table table-striped table-bordered">
                    <thead class="header-dark">
                      <tr>
                        <th><?= $this->lang->line('s_no') ?></th>
                        <th>Inspection Report Remark</th>
                        <th>Action Taken Remark</th>
                        <th>Action Taken By</th>
                        <th>Action Taken Date</th>
                        <th><?= $this->lang->line('action') ?></th>
                      </tr>
                    </thead>
                    <tbody>

                    </tbody>
                  </table>
                </div>
                <hr class="devider-line-cst" />
                <form method="post" enctype="multipart/form-data" class="needs-validation form-layout" id="addactionTackingForm">
                  <div class="row">
                    <!-- Remark for Inspection Report -->
                    <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                      <div class="form-group">
                        <label for="remark_inspection" class="form-label">Remark By Inspection Officer (Hindi allowed)</label>
                        <textarea class="form-control" id="remark_inspection" name="remark_for_inspection_report" lang="hi" rows="3" required></textarea>
                        <div class="invalid-feedback">Please enter a remark by inspection Officer.</div>
                      </div>
                    </div>

                    <!-- Remark for Action Taken -->
                    <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                      <div class="form-group">
                        <label for="remark_action" class="form-label">Action Taken Remark (Hindi allowed)</label>
                        <textarea class="form-control" id="remark_action" name="remark_for_action_taken" lang="hi" rows="3" required></textarea>
                        <div class="invalid-feedback">Please enter a remark for action taken.</div>
                      </div>
                    </div>
                    <div class="col-lg-12">
                      <div class="btn-toolbar justify-content-end">
                        <button type="reset" class="btn btn-secondary">Cancel</button>
                        <button type="button" id="actionTackingSave" class="btn btn-info">Add Action Taken Remark</button>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
            <!-- ./Action Taken End -->


            <div class="project-details-card">
              <h3 class="header-title">Action Taken Documents</h3>
              <div class="project-details-body">
               <div class="table-responsive table-grid-view mobile-table-view ">
                  <table id="actionTakenDocument" class="table table-striped table-bordered ">
                    <thead class="header-dark">
                      <tr>
                        <th><?= $this->lang->line('s_no') ?></th>
                        <th>Document Name</th>
                        <th>Action Taken Document</th>
                        <th><?= $this->lang->line('action') ?></th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
                <hr class="devider-line-cst" />
                <form method="post" enctype="multipart/form-data" class="needs-validation form-layout" id="addactionTackingDcoumentForm">
                  <div class="row">
                    <!-- File Upload -->
                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                      <div class="form-group">
                        <label for="report_action_taken" class="form-label">Document Name</label>
                        <input type="text" class="form-control" id="document_name" name="document_name">
                        <small class="form-text text-muted">Allowed: PDF, DOC, JPG</small>
                      </div>
                    </div>

                    <!-- File Upload -->
                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                      <div class="form-group">
                        <label for="document_file" class="form-label">Document file</label>
                        <input type="file" class="form-control" id="document_file" name="document_file" accept=".pdf,.doc,.docx,.jpg,.png,.jpeg">
                        <small class="form-text text-muted">Allowed: PDF, DOC, JPG</small>
                      </div>
                    </div>

                    <div class="col-lg-12">
                      <div class="btn-toolbar justify-content-end ">
                        <button type="reset" class="btn btn-secondary">Cancel</button>
                        <button type="button" id="actionTackingdocumentSave" class="btn btn-info">Add Document</button>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
            <!-- ./Documents  -->

             <!-- <div class="btn-toolbar justify-content-center mb-2">
              <p> All Officers are requested to upload signed copy of the Action Taken report</p>
              <button class="btn btn-primary btn-sm" id="submitActionTakenReport">
               Please proceed to print the Action Taken Report
               
              </button>
            </div> -->

            <div class="d-flex justify-content-between align-items-center mb-3">

              <!-- Note -->
               <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                  <div class=" alert alert-warning mb-0 py-2 px-3 flex-grow-1 me-3">
                    <strong>Note:</strong> All Officers are requested to upload the signed copy of the Action Taken Report.
                  </div>
                </div>

              <!-- Button -->
              <div class="col-lg-6 col-md-6 col-sm-12 col-12 ">
                 <div class="btn-toolbar justify-content-end mb-2 ">
                <button class="btn btn-primary btn-sm" id="submitActionTakenReport">
                  Save and proceed for Quality cell review
                </button>
              </div>
              </div>

            </div>

             <?php if($atr_observation_status==1 && $atr_closer_status==1){ ?>
             <div class="project-details-card">
              <h3 class="header-title">Upload Signed Copy</h3>
              <div class="project-details-body">             
                <form method="post" enctype="multipart/form-data" class="needs-validation form-layout" id="addInspectionAtrCopy">
                  <div class="row">

                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                      <p class="mb-0">
                          All Officers are requested to upload signed copy of the Action Taken report.<br/>
                          <a href="<?= base_url('ProjectInspection/downloadAtrCopy/'.encrypt($ActionTakensummaryId)) ?>" class="text-primary fw-bold  fs-5" style="font-size: 16px;
    font-weight: bold;cursor: pointer;">
                              Click here to print a copy of the ATR report
                          </a>.
                      </p>
                  </div>
                    <!-- File Upload -->
                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                      <div class="form-group">
                        <label for="signed_atr_document_file" class="form-label">Signed Copy</label>
                        <input type="file" class="form-control" id="signed_atr_document_file" name="signed_atr_document_file" accept=".pdf,.doc,.docx,.jpg,.png,.jpeg">
                        <small class="form-text text-muted">Allowed: PDF, DOC, JPG</small>
                        <?php if( isset($ActionSummaryData) && !empty($ActionSummaryData->signed_document_atr)){?>
                         <a href="<?= base_url('uploads/inspection_document/'.$ActionSummaryData->signed_document_atr)?>" target="_blank" class="text-primary fw-bold">
                             <i class="fa fa-file-word-o"></i> Click here to Download ATR Signed Copy
                          </a>
                          <?php } ?>
                      </div>
                    </div>
                     <div class="col-lg-12">
                      <div class="btn-toolbar justify-content-center mb-2 ">
                        <button type="button" id="uploadSignedDocument" class="btn btn-primary">Submit ATR To Signed Document</button>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
            <!-- ./Documents  -->
            <?php } ?>



           
          </div>
        </div>
      </div> <!-- form-row -->
    </div>
    </div>
    </div>
    </div>
    <!-- MODAL: Add Allotment -->


  </main>


  <?php $this->load->view('common/dashfooter'); ?>
  <!-- JAVASCRIPT -->
  <?php $this->load->view('common/dashfoot'); ?>
  <!-- DataTables JS -->
  <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
  <!-- DataTables Buttons extension -->
  <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
</body>
<script>
  $('#actionTackingSave').click(function(e) {
    e.preventDefault();
    let form = $('#addactionTackingForm')[0];
    let formData = new FormData(form); // includes file inputs
    //  Get form values
    let projectId = $('#project_id').val();
    let inspectionDate = $('#inspection_dates_select').val();
    let remark1 = $('#remark_inspection').val().trim();
    let remark2 = $('#remark_action').val().trim();

    //  Client-side validation
    if (!projectId) {
      swal('Error', 'Please select a project.', 'error');
      return;
    }

    if (!inspectionDate) {
      swal('Error', 'Please select an inspection date.', 'error');
      return;
    }

    if (!remark1 || !remark2) {
      swal('Error', 'Please fill in both remark fields.', 'error');
      return;
    }

    //  Append extra values to FormData
    formData.append('project_id', projectId);
    formData.append('inspection_date', inspectionDate);
    $.ajax({
      url: '<?= base_url("ProjectInspection/actionTackingSave") ?>',
      type: 'POST',
      data: formData,
      dataType: 'json',
      processData: false, // important for file upload
      contentType: false, // important for file upload
      beforeSend: function() {
        $('#actionTackingSave').prop('disabled', true).text('Saving...');
      },
      success: function(response) {
        if (response.status === 'success') {
          swal({
            title: "Success!",
            text: response.message || "Data saved successfully.",
            type: "success"
          }).then(() => {
            // Optional: Reset the form or redirect
            $('#addactionTackingForm')[0].reset();
            loadActionTakenRemark(response.data.summaryId);
          });
        } else {
          swal('Error', response.message || 'Something went wrong', 'error');
        }
      },
      error: function() {
        swal('Error', 'Failed to save data. Please try again.', 'error');
      },
      complete: function() {
        $('#actionTackingSave').prop('disabled', false).text('Save Action Taken');
      }
    });
  });
</script>

<script>
  // Project data from PHP
  var projectData = <?= $projectJson ?>;

  $(document).ready(function() {

    $('#officerSelect').select2({
      placeholder: "Select Inspection Officers",
      allowClear: true,
      multiple: true,
      width: '100%'
    });


    $('#officerSelect').on('change', function() {
      let selected = $(this).val() || [];
      let html = '';

      allInspectionData.forEach(function(item) {
        if (selected.includes(String(item.officer_id))) {
          const docLink = item.report_file ?
            `<a href="<?= base_url("uploads/inspection_document/") ?>${item.report_file}" target="_blank">View File</a>` :
            'No File';

          html += `<div class="inner-repeater-card">
          <ul class="list-view-data">
    <li>
        <span class="view-label">Officer</span>
        <span class="view-label-vl">${item.officer_name}</span>
    </li>

    <li>
        <span class="view-label">Inspection Date</span>
        <span class="view-label-vl">
            ${item.inspection_date}
            <input type="hidden" name="inspection_report_id[]" value="${item.inspection_report_id}">
        </span>
    </li>

    <li>
        <span class="view-label">Document</span>
        <span class="view-label-vl">${docLink}</span>
    </li>

    <li class="full-width">
        <span class="view-label">Remarks</span>
        <span class="view-label-vl">${item.inspection_remark || 'N/A'}</span>
    </li>
</ul>

          </div>`;
        }
      });
      $('#inspectionReportDetails').html(html || '<p class="text-muted">No details found for selected officer(s).</p>');
    });


    $('#project_id').on('change', function() {
      var selectedId = $(this).val();
      if (selectedId) {
        // Find selected project from array
        var selectedProject = projectData.find(function(p) {
          return p.project_id == selectedId;
        });

        if (selectedProject) {
          $('#department_name').text(selectedProject.department_name);
          $('#executing_agency_name').text(selectedProject.executing_agency_name);
          $('#project_title').text(selectedProject.project_title);
          $('#project_details_box').slideDown();
        } else {
          $('#project_details_box').slideUp();
        }
      } else {
        $('#project_details_box').slideUp();
      }

      //===================  Get Inspection Details =================

      var projectId = $(this).val();
      if (!projectId) {
        $('#inspection_dates_select').html('<option value="">Select Inspection</option>');
        return;
      }
      $.ajax({
        url: '<?= base_url("ProjectInspection/getInspectionDatesByActionTakenSummaryId") ?>',
        type: 'POST',
        data: {
          project_id: projectId,
          action_taken_summary_id: <?= $ActionTakensummaryId; ?>
        },
        dataType: 'json',
        success: function(response) {
          if (response.status === 'success') {
            var options = '<option value="">Select Inspection</option>';

            $.each(response.data, function(index, item) {
              var inspectionNumber = index + 1;
              var label = formatDate(item.start_date) + ' to ' + formatDate(item.end_date);
              var value = item.start_date + '|' + item.end_date;
              options += '<option value="' + value + '">' + label + '</option>';
            });
            $('#inspection_dates_select').html(options);
          } else {
            $('#inspection_dates_select').html('<option value="">No inspections found</option>');
          }
        },
        error: function() {
          alert('Failed to fetch inspection data');
        }
      });
    });
  });

  // Convert 1 => First, 2 => Second, etc.
  function ordinal(n) {
    var s = ["th", "st", "nd", "rd"],
      v = n % 100;
    return n + (s[(v - 20) % 10] || s[v] || s[0]);
  }

  // Format date from YYYY-MM-DD to DD-MM-YYYY
  function formatDate(dateStr) {
    var d = new Date(dateStr);
    var day = ("0" + d.getDate()).slice(-2);
    var month = ("0" + (d.getMonth() + 1)).slice(-2);
    var year = d.getFullYear();
    return day + '-' + month + '-' + year;
  }

  $('#inspection_dates_select').on('change', function() {
    const startDate = $(this).val();
    const projectId = $('#project_id').val();

    if (!projectId || !startDate) {
      $('#inspectionReportDetails').html('<p class="text-danger">Project or inspection date missing.</p>');
      return;
    }

    $.ajax({
      url: '<?= base_url("ProjectInspection/getSubmittedInspectionReports") ?>',
      type: 'POST',
      data: {
        project_id: projectId,
        start_date: startDate
      },
      dataType: 'json',
      success: function(response) {
        if (response.status === 'success') {
          // save inspection data for later use
          allInspectionData = response.data;
         // console.log(response);

          // convert officers object to array for select2
          let officerArray = [];
          $.each(response.officers, function(key, value) {
            officerArray.push({
              id: key,
              text: value
            });
          });

          // init select2
          $('#officerSelect').empty().select2({
            data: officerArray,
            placeholder: "Select Officer(s)",
            multiple: true,
            width: '100%'
          });


          setTimeout(function() {
            let allOfficerIds = officerArray.map(o => o.id.toString()); // make sure IDs are strings
            $('#officerSelect').val(allOfficerIds).trigger('change');
          }, 300);

          //  preselect officers AFTER data + select2 init
          if (response.preselected && response.preselected.length > 0) {
            $('#officerSelect').val(response.preselected.map(String)).trigger('change');
          }

          $(document).trigger('inspectionDataLoaded', [response.preselected || []]);

          
        // console.log(response)
        //  getinspectionObservationData(response.inspection_summary_id);

          $('#inspectionReportDetails').html('<p class="text-muted">Select officer(s) to view inspection details.</p>');

        } else {
          $('#inspectionReportDetails').html(`<li class="full-width"><span class="text-danger">${response.message}.</span></li>`);
        }
      },
      error: function() {
        $('#inspectionReportDetails').html('<li class="full-width"><span class="text-danger">Failed to load data. Please try again.</span></li>');
      }
    });
  });

  $('#actionTackingdocumentSave').click(function(e) {
    e.preventDefault();

    let form = $('#addactionTackingDcoumentForm')[0];
    let formData = new FormData(form);

    // Get hidden fields
    let projectId = $('#project_id').val();
    let inspectionDate = $('#inspection_dates_select').val(); // Format: "start|end"
    let docName = $('#document_name').val().trim();
    let docFile = $('#document_file').val().trim();

    // Basic validation
    if (!projectId || !inspectionDate || !docName || !docFile) {
      swal('Error', 'Please fill in all required fields.', 'error');
      return;
    }

    formData.append('project_id', projectId);
    formData.append('inspection_date', inspectionDate); // Will be exploded in PHP

    $.ajax({
      url: "<?= base_url('ProjectInspection/saveActionDocument') ?>",
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      dataType: "json",
      beforeSend: function() {
        $('#actionTackingdocumentSave').prop('disabled', true).text('Saving...');
      },
      success: function(response) {
        if (response.status === 'success') {
          swal('Success', response.message, 'success').then(() => {
            $('#addactionTackingDcoumentForm')[0].reset();
            console.log(response.data);
            loadActionTakenDocuments(response.data.summaryId);
          });
        } else {
          swal('Error', response.message || 'Something went wrong.', 'error');
        }
      },
      error: function() {
        swal('Error', 'Server error occurred.', 'error');
      },
      complete: function() {
        $('#actionTackingdocumentSave').prop('disabled', false).text('Save Document');
      }
    });
  });


  function getinspectionObservationData(IspectionReportId) {
    $.ajax({
      url: "<?= base_url('ProjectInspection/getinspectionObservationData') ?>",
      type: "POST",
      data: {
        IspectionReportId: IspectionReportId
      },
      success: function(response) {
        $('#inspectionReportObservastionDetails').html(response);
      },
      error: function() {
        $('#inspectionReportObservastionDetails').html('<tr><td colspan="3">Failed to load documents.</td></tr>');
      }
    });
  }


  function loadActionTakenRemark(summaryId) {
    $.ajax({
      url: "<?= base_url('ProjectInspection/getActionTakenRemarkBySummaryId') ?>",
      type: "POST",
      data: {
        action_taken_summary_id: summaryId
      },
      dataType: "json",
      success: function(response) {
        if (response.status === 'success') {
          let tbody = '';
          $.each(response.data, function(index, item) {
            tbody += `
            <tr>
              <td data-title="<?= $this->lang->line('s_no') ?>">${index + 1}</td>
              <td data-title="Inspection Report Remark">${item.remark_for_inspection_report  || '-'}</td>
              <td data-title="Action Taken Remark">${item.remark_for_action_taken   || '-'}</td>
              <td data-title="Action Taken By">${item.created_by_user || '-'}</td>
              <td data-title="Action Taken Date">${item.created_on || '-'}</td>
             <td data-title="Action">
             <div class="btn-btn-toolbar">
             <a href="javascript:void(0);" class="deleteRemark btn-icon text-danger" data-id="${item.id}">
              <i class="fa fa-trash"></i>
             </a>
             </div> 
              </td>
            </tr>
          `;
          });
          $('#actionTakenRemark tbody').html(tbody);
        } else {
          $('#actionTakenRemark tbody').html('<tr><td colspan="6">No Remark found.</td></tr>');
        }
      },
      error: function() {
        $('#actionTakenRemark tbody').html('<tr><td colspan="6">Failed to load Remark.</td></tr>');
      }
    });
  }


  function loadActionTakenDocuments(summaryId) {
    $.ajax({
      url: "<?= base_url('ProjectInspection/getDocumentsBySummaryId') ?>",
      type: "POST",
      data: {
        action_taken_summary_id: summaryId
      },
      dataType: "json",
      success: function(response) {
        if (response.status === 'success') {
          let tbody = '';
          $.each(response.data, function(index, item) {
            tbody += `
            <tr>
              <td data-title="<?= $this->lang->line('s_no') ?>">${index + 1}</td>
              <td data-title="Document Name">${item.document_name || '-'}</td>
              <td data-title="Action Taken Document">
                ${item.document_file ? `
                  <a href="<?= base_url('uploads/inspection_document/') ?>${item.document_file}" target="_blank" class="btn btn-sm btn-info">
                    <i class="fa fa-download"></i> View
                  </a>` : 'No File'}
              </td>
              <td data-title="Action">
              <div class="btn-btn-toolbar">
             <a href="javascript:void(0);" class="deleteDocument btn-icon text-danger" data-id="${item.id}">
              <i class="fa fa-trash"></i>
             </a>
             </div>  
              </td>
            </tr>
          `;
          });
          $('#actionTakenDocument tbody').html(tbody);
        } else {
          $('#actionTakenDocument tbody').html('<tr> <td colspan="4"><div class="alert alert-danger mb-0"><b>No documents found.</b></div></td> </tr>');
        }
      },
      error: function() {
        $('#actionTakenDocument tbody').html('<tr><td colspan="4"><div class="alert alert-danger mb-0"><b>Failed to load documents.</b></div></td></tr>');
      }
    });
  }


  $('#submitActionTakenReport').click(function(e) {
    e.preventDefault();
    // Get values from your form or wherever you store these
    let project_id = $('#project_id').val(); // adjust selector as per your form
    let inspection_date = $('#inspection_dates_select').val(); // assuming this has start|end date format
    let inspection_review_remark = $('#inspection_review_remark').val(); // assuming this has start|end date format
    let reportIds = [];
    $('input[name="inspection_report_id[]"]').each(function() {
      reportIds.push($(this).val());
    });

    let allFilled = true;
    $('textarea.observation-answer').each(function() {
      let val = $(this).val().trim();

      if (val === "") {
        allFilled = false;
        $(this).addClass('is-invalid');
      } else {
        $(this).removeClass('is-invalid');
      }
    });

    if (!allFilled) {
      swal('Error', 'Please fill all Observation Answers before submitting.', 'error');
      return;
    }

    let observation_answers = {};
    $('textarea.observation-answer').each(function() {
      let fullName = $(this).attr('name'); // observation_answer[140]
      let id = fullName.match(/\[(.*?)\]/)[1]; // extract only 140
      observation_answers[id] = $(this).val();
    });

    let observation_answer_second = {};
    $('textarea.observation-answer-second').each(function() {
      let fullName = $(this).attr('name'); // observation-answer-second[140]
      let id = fullName.match(/\[(.*?)\]/)[1]; // extract only 140
      observation_answer_second[id] = $(this).val();
    });

    if (!project_id || !inspection_date) {
      swal('Error', 'Please select Project and Inspection Date.', 'error');
      return;
    }

    // let form = $('#addInspectionAtrCopy')[0];
    // let formData = new FormData(form);

    $.ajax({
      url: '<?= base_url("ProjectInspection/actionTackingReportSubmit") ?>', // Controller method that saves summary & data
      type: 'POST',
      dataType: 'json',
      data: {
        project_id: project_id,
        inspection_date: inspection_date,
        inspection_report_id: reportIds,
        inspection_review_remark: inspection_review_remark,
        observation_answers: observation_answers,
        observation_answer_second : observation_answer_second
        // add any other required data here if needed
      },
      success: function(response) {
        if (response.status === 'success') {
          swal({
            title: "Data has been saved successfully",
            text: " Please print the Action Taken Report and upload the signed copy to complete the final ATR submission",
            type: "success"
          }).then(() => {
            // Redirect after success
           // window.location.href = '<?= base_url("ProjectInspection/actionTacking") ?>';
           window.location.reload(true);

          });
        } else {
          swal('Error', response.message || 'Something went wrong.', 'error');
        }
      },
      error: function() {
        swal('Error', 'Failed to save data. Please try again.', 'error');
      }
    });
  });


  
   $('#uploadSignedDocument').click(function(e) {
    e.preventDefault();

    let form = $('#addInspectionAtrCopy')[0];
    let formData = new FormData(form);
    // Get hidden fields
    let projectId = $('#project_id').val();
    let inspectionDate = $('#inspection_dates_select').val(); // Format: "start|end"
    let docFile = $('#signed_atr_document_file').val().trim();
     let reportIds = [];
    $('input[name="inspection_report_id[]"]').each(function() {
      reportIds.push($(this).val());
    });

    // Basic validation
    if (!projectId || !inspectionDate  || !docFile) {
      swal('Error', 'Please fill in all required fields.', 'error');
      return;
    }

    formData.append('project_id', projectId);
    formData.append('inspection_date', inspectionDate); // Will be exploded in PHP
    formData.append('inspection_report_id', reportIds); // Will be exploded in PHP

    $.ajax({
      url: "<?= base_url('ProjectInspection/SaveSignedDocumentAtr') ?>",
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      dataType: "json",
      beforeSend: function() {
        $('#uploadSignedDocument').prop('disabled', true).text('Saving...');
      },
      success: function(response) {
        if (response.status === 'success') {
          swal('Success', response.message, 'success').then(() => {
            $('#addactionTackingDcoumentForm')[0].reset();
            window.location.href = '<?= base_url("ProjectInspection/actionTacking") ?>';
          });
        } else {
          swal('Error', response.message || 'Something went wrong.', 'error');
        }
      },
      error: function() {
        swal('Error', 'Server error occurred.', 'error');
      },
      complete: function() {
        $('#uploadSignedDocument').prop('disabled', false).text('Save Document');
      }
    });
  });




  $('#submitInspectionReviewRemark').click(function(e) {
    e.preventDefault();
    // Get values from your form or wherever you store these
    let project_id = $('#project_id').val(); // adjust selector as per your form
    let inspection_date = $('#inspection_dates_select').val(); // assuming this has start|end date format
    let inspection_review_remark = $('#inspection_review_remark').val(); // assuming this has start|end date format
    let reportIds = [];
    $('input[name="inspection_report_id[]"]').each(function() {
      reportIds.push($(this).val());
    });

    if (!project_id || !inspection_date) {
      swal('Error', 'Please select Project and Inspection Date.', 'error');
      return;
    }

    $.ajax({
      url: '<?= base_url("ProjectInspection/submitInspectionReviewRemark") ?>', // Controller method that saves summary & data
      type: 'POST',
      dataType: 'json',
      data: {
        project_id: project_id,
        inspection_date: inspection_date,
        inspection_report_id: reportIds,
        inspection_review_remark: inspection_review_remark,
        // add any other required data here if needed
      },
      success: function(response) {
        if (response.status === 'success') {
          swal({
            title: "Success!",
            text: response.message || "Data saved successfully.",
            type: "success"
          }).then(() => {
            // Redirect after success
            window.location.reload();

          });
        } else {
          swal('Error', response.message || 'Something went wrong.', 'error');
        }
      },
      error: function() {
        swal('Error', 'Failed to save data. Please try again.', 'error');
      }
    });
  });
</script>


<script>
  $(document).ready(function() {
    const summaryId = <?= intval($ActionSummaryData->id) ?>;
    const projectId = <?= intval($ActionSummaryData->project_id) ?>;
    const startDate = "<?= date('Y-m-d', strtotime($ActionSummaryData->start_date)) ?>";
    const endDate = "<?= date('Y-m-d', strtotime($ActionSummaryData->end_date)) ?>";
    const combinedValue = `${startDate}|${endDate}`;
    loadActionTakenRemark(summaryId);
    loadActionTakenDocuments(summaryId);
    if (projectId) {
      $('#project_id').val(projectId).trigger('change');

    }
    setTimeout(function() {
      $('#inspection_dates_select').val(combinedValue).trigger('change');
    }, 700);

    $(document).on('inspectionDataLoaded', function(e, preselectedOfficers) {
      if (preselectedOfficers && preselectedOfficers.length > 0) {
        setTimeout(function() {
          $('#officerSelect').val(preselectedOfficers.map(String)).trigger('change');
        }, 800);
      }
    });

  });

  // Delete remark with SweetAlert
  $(document).on('click', '.deleteRemark', function() {
    const remarkId = $(this).data('id');

    Swal.fire({
      title: 'Are you sure?',
      text: "This remark will be permanently deleted!",
      type: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!',
      cancelButtonText: 'Cancel'
    }).then((result) => {
      if (result.isConfirmed || result.value === true) {
        $.ajax({
          url: "<?= base_url('ProjectInspection/deleteActionTakenRemark') ?>",
          type: "POST",
          data: {
            id: remarkId
          },
          dataType: "json",
          success: function(response) {
            if (response.status === 'success') {
              Swal.fire({
                type: 'success',
                title: 'Deleted!',
                text: 'Remark deleted successfully.',
                timer: 1500,
                showConfirmButton: false
              });
              loadActionTakenRemark(response.summary_id);
            } else {
              Swal.fire({
                type: 'error',
                title: 'Failed!',
                text: response.message || 'Failed to delete remark.',
              });
            }
          },
          error: function() {
            Swal.fire({
              type: 'error',
              title: 'Error!',
              text: 'Something went wrong while deleting the remark.',
            });
          }
        });
      }
    });
  });

  $(document).on('click', '.deleteDocument', function() {
    const docId = $(this).data('id');

    Swal.fire({
      title: 'Are you sure?',
      text: "This document will be permanently deleted!",
      type: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!',
      cancelButtonText: 'Cancel'
    }).then((result) => {
      if (result.isConfirmed || result.value === true) {
        $.ajax({
          url: "<?= base_url('ProjectInspection/deleteActionTakenDocument') ?>",
          type: "POST",
          data: {
            id: docId
          },
          dataType: "json",
          success: function(response) {
            if (response.status === 'success') {
              Swal.fire({
                type: 'success',
                title: 'Deleted!',
                text: 'Document deleted successfully.',
                timer: 1500,
                showConfirmButton: false
              });

              // Reload the document list using returned summary_id
              loadActionTakenDocuments(response.summary_id);
            } else {
              Swal.fire({
                type: 'error',
                title: 'Failed!',
                text: response.message
              });
            }
          },
          error: function() {
            Swal.fire({
              type: 'error',
              title: 'Error!',
              text: 'Something went wrong while deleting the document.'
            });
          }
        });
      }
    });
  });
</script>

</html>