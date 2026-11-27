<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Projct Inspection Module</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/public/css/newDash.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/public/css/dashboard-new.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/public/css/project.css'); ?>" />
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
          <h2>Action Taken Add</h2>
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
            ?>
            <div class="form-group">
              <label for="district_id" class="form-label">Project</label>
              <div class="multiple-selection-dropdown">
                <select name="project_id" id="project_id" class="form-control select2" required>
                  <option value="">Select Project</option>
                  <?php if (!empty($inspectionProjectInfo)) { ?>
                    <?php foreach ($inspectionProjectInfo as $project) { ?>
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
                <div class="form-group">
                  <label for="inspection_dates_select" class="form-label">Select Inspection</label>
                   <div class="multiple-selection-dropdown">
                  <select id="inspection_dates_select" class="form-control">
                    <option value="">Select Inspection</option>
                  </select>
                   </div>
                </div>
                
                <div class="form-group">
                  <label for="officerSelect" name="officer_id[]" class="form-label">Select Inspection Users</label>
                  <select id="officerSelect" multiple></select>
                </div>

                <div id="inspectionReportDetails"></div>
              </div>
            </div>
            <!-- ./Inspection Details End -->


            <div class="project-details-card">
              <h3 class="header-title">Action Taken</h3>
              <div class="project-details-body">
                <div class="table-grid-view table-responsive">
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
                        <button type="button" id="actionTackingSave" class="btn btn-info">Save Action Taken</button>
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
                <div class="table-grid-view table-responsive">
                  <table id="actionTakenDocument" class="table table-striped table-bordered ">
                    <thead class="header-dark">
                      <tr>
                        <th><?= $this->lang->line('s_no') ?></th>
                        <th>Document Name</th>
                        <th>Action Taken Remark</th>
                        <th class="d-none"><?= $this->lang->line('action') ?></th>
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
                        <button type="button" id="actionTackingdocumentSave" class="btn btn-info">Save Document</button>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
            <!-- ./Documents  -->





<div class="btn-toolbar justify-content-center">
        <button class="btn btn-primary btn-sm" id="submitActionTakenReport">
          Submit Action Taken Report
          <!-- <i class="fa fa-clipboard-check"></i> -->
          <!-- <span class="btn-text">Submit Action Taken Report</span> -->
        </button>
      </div>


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
            icon: "success"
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

            html += `<ul class="list-view-data">
                      <li><span class="view-label">Officer</span> <span class="view-label-vl">${item.officer_name}</span></li>
                      <li><span class="view-label">Date</span> <span class="view-label-vl" >${item.inspection_date} <input type="hidden" name="inspection_report_id[]" value="${item.inspection_report_id}"></span></li>
                      <li><span class="view-label">Document</span> <span class="view-label-vl" >${docLink}</span></li>
                      <li class="full-width"><span class="view-label">Remarks</span> <span class="view-label-vl">${item.inspection_remark || 'N/A'}</span></li>
                    </ul><hr>`;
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
        url: '<?= base_url("ProjectInspection/getInspectionDatesByProject") ?>',
        type: 'POST',
        data: {
          project_id: projectId
        },
        dataType: 'json',
        success: function(response) {
          if (response.status === 'success') {
            var options = '<option value="">Select Inspection</option>';

            $.each(response.data, function(index, item) {
              var inspectionNumber = index + 1;
              var label = ordinal(inspectionNumber) + ' Inspection (' + formatDate(item.start_date) + ' to ' + formatDate(item.end_date) + ')';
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

              allInspectionData = response.data;

              // Convert officers object to array
                let officerArray = [];
                $.each(response.officers, function(key, value) {
                    officerArray.push({ id: key, text: value });
                });

                // Populate Select2
                $('#officerSelect').empty().select2({
                    data: officerArray,
                    placeholder: "Select Officer(s)",
                    multiple: true,
                    width: '100%'
                });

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
              <td>${index + 1}</td>
              <td>${item.remark_for_inspection_report  || '-'}</td>
              <td>${item.remark_for_action_taken   || '-'}</td>
              <td>${item.created_by_user || '-'}</td>
              <td>${item.created_on || '-'}</td>
              <td></td>
            </tr>
          `;
          });
          $('#actionTakenRemark tbody').html(tbody);
        } else {
          $('#actionTakenRemark tbody').html('<tr><td colspan="4">No documents found.</td></tr>');
        }
      },
      error: function() {
        $('#actionTakenRemark tbody').html('<tr><td colspan="4">Failed to load documents.</td></tr>');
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
              <td>${index + 1}</td>
              <td>${item.document_name || '-'}</td>
              <td>
                ${item.document_file ? `
                  <a href="<?= base_url('uploads/inspection_document/') ?>${item.document_file}" target="_blank" class="btn btn-sm btn-info">
                    <i class="fa fa-download"></i> View
                  </a>` : 'No File'}
              </td>
            </tr>
          `;
          });
          $('#actionTakenDocument tbody').html(tbody);
        } else {
          $('#actionTakenDocument tbody').html('<tr><td colspan="4">No documents found.</td></tr>');
        }
      },
      error: function() {
        $('#actionTakenDocument tbody').html('<tr><td colspan="4">Failed to load documents.</td></tr>');
      }
    });
  }


  $('#submitActionTakenReport').click(function(e) {
    e.preventDefault();

    // Get values from your form or wherever you store these
    let project_id = $('#project_id').val(); // adjust selector as per your form
    let inspection_date = $('#inspection_dates_select').val(); // assuming this has start|end date format
    let remark1 = $('#remark_inspection').val().trim();
    let remark2 = $('#remark_action').val().trim();

    if (!project_id || !inspection_date) {
      swal('Error', 'Please select Project and Inspection Date.', 'error');
      return;
    }

    if (!remark1 || !remark2) {
      swal('Error', 'Please fill in both remark fields.', 'error');
      return;
    }

     let reportIds = [];
      $('input[name="inspection_report_id[]"]').each(function() {
          reportIds.push($(this).val());
      });

    $.ajax({
      url: '<?= base_url("ProjectInspection/actionTackingReportSubmit") ?>', // Controller method that saves summary & data
      type: 'POST',
      dataType: 'json',
      data: {
        project_id: project_id,
        inspection_date: inspection_date,
        inspection_report_id : reportIds,
        remark_for_inspection_report : remark1,
        remark_for_action_taken : remark2,
        // add any other required data here if needed
      },
      success: function(response) {
        if (response.status === 'success') {
          swal({
            title: "Success!",
            text: response.message || "Data saved successfully.",
            icon: "success"
          }).then(() => {
            // Redirect after success
            window.location.href = '<?= base_url("ProjectInspection/actionTacking") ?>';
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


</html>