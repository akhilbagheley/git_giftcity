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
          <h2>Action Taken View</h2>
          <div class="btn-toolbar">
            <!-- <button id="downloadPdfBtn" class="btn btn-success">Download PDF</button> -->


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
           // print_r($ActionSummaryData);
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

              <div class="row">

                     <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                          <div class="form-group">
                              <label for="district_id" class="form-label">Select Inspection</label>
                              <select id="inspection_dates_select" class="form-control">
                                <option value="">Select Inspection</option>
                              </select>
                            </div>
                     </div>

                     <div class="col-lg-6 col-md-6 col-sm-6 col-6">

                          <div class="form-group">
                            <label for="officerSelect" name="officer_id[]" class="form-label">Select Inspection Users</label>
                            <div class="multiple-selection-dropdown">
                            <select id="officerSelect" multiple></select>
                            </div>
                     </div>
                </div>               
                </div>

                <div id="inspectionReportDetails"></div>
                <div id="inspectionReportObservastionDetails"></div>

              </div>
            </div>
            <!-- ./Inspection Details End -->

            <div class="project-details-card">
              <h3 class="header-title">Action Taken</h3>
              <div class="project-details-body">
                <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper">
                  <table id="actionTakenRemark" class="table table-striped table-bordered">
                    <thead>
                      <tr>
                        <th><?= $this->lang->line('s_no') ?></th>
                        <th>Inspection Report Remark</th>
                        <th>Action Taken Remark</th>
                        <th>Action Taken By</th>
                        <th>Action Taken Date</th>
                      </tr>
                    </thead>
                    <tbody>
                     
                    </tbody>
                  </table>
                </div>
                <hr class="devider-line-cst" />
               
              </div>
            </div>
            <!-- ./Action Taken End -->


            <div class="project-details-card">
              <h3 class="header-title">Action Taken Documents</h3>
              <div class="project-details-body">
                <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper">
                  <table id="actionTakenDocument" class="table table-striped table-bordered ">
                    <thead>
                      <tr>
                        <th><?= $this->lang->line('s_no') ?></th>
                        <th>Document Name</th>
                        <th>Action Taken Document</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
                <hr class="devider-line-cst" />
               
              </div>
            </div>
            <!-- ./Documents  -->

            <div class="project-details-card">
            <h3 class="header-title"> Signed ATR Document</h3>
              <div class="project-details-body">             
                <form method="post" enctype="multipart/form-data" class="needs-validation form-layout" id="addInspectionAtrCopy">
                  <div class="row">

                    <!-- File Upload -->
                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                      <div class="form-group">
                        <label for="signed_atr_document_file" class="form-label">Signed ATR Document</label>
                        <?php if( isset($ActionSummaryData) && !empty($ActionSummaryData->signed_document_atr)){?>
                         <a href="<?= base_url('uploads/inspection_document/'.$ActionSummaryData->signed_document_atr)?>" target="_blank" class="text-primary fw-bold">
                             <i class="fa fa-file-word-o"></i> Click here to Download ATR Signed Copy
                          </a>
                          <?php } ?>
                      </div>
                    </div>


                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                      <div class="form-group">
                        <label for="signed_atr_document_file" class="form-label">Signed ATR Approval Document</label>
                        <?php if( isset($ActionSummaryData) && !empty($ActionSummaryData->signed_atr_approval_document)){?>
                         <a href="<?= base_url('uploads/inspection_document/'.$ActionSummaryData->signed_atr_approval_document)?>" target="_blank" class="text-primary fw-bold">
                             <i class="fa fa-file-word-o"></i> Click here to Download ATR Signed Copy
                          </a>
                          <?php } ?>
                      </div>
                    </div>
                     
                  </div>
                </form>
              </div>
            </div>
            <!-- ./Documents  -->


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
  <script src="<?= base_url('new_assets/js/html2pdf.bundle.min.js'); ?>"></script>
</body>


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

                html += `<div class="inner-repeater-card"><ul class="list-view-data">
                          <li>
                            <span class="view-label">Officer</span>
                            <span class="view-label-vl">${item.officer_name}</span>
                          </li>
                          <li>
                            <span class="view-label">Date</span>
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
                        </ul></div><hr>`;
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
              var label =  formatDate(item.start_date) + ' to ' + formatDate(item.end_date);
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

                  // convert officers object to array for select2
                  let officerArray = [];
                  $.each(response.officers, function(key, value) {
                      officerArray.push({ id: key, text: value });
                  });

                  // init select2
                  $('#officerSelect').empty().select2({
                      data: officerArray,
                      placeholder: "Select Officer(s)",
                      multiple: true,
                      width: '100%'
                  });

                  //  preselect officers AFTER data + select2 init
                  if (response.preselected && response.preselected.length > 0) {
                      $('#officerSelect').val(response.preselected.map(String)).trigger('change');
                  }

                  $(document).trigger('inspectionDataLoaded', [response.preselected || []]);

                   getinspectionObservationData(response.inspectionReportId);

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
              <td data-title="Sr. No.">${index + 1}</td>
              <td data-title="Inspection Report Remark">${item.remark_for_inspection_report  || '-'}</td>
              <td data-title="Action Taken Remark">${item.remark_for_action_taken   || '-'}</td>
              <td data-title="Action Taken By">${item.created_by_user || '-'}</td>
              <td data-title="Action Taken Date">${item.created_on || '-'}</td>
            
            </tr>
          `;
          });
          $('#actionTakenRemark tbody').html(tbody);
        } else {
          $('#actionTakenRemark tbody').html('<tr><td colspan="4"><div class="alert alert-danger mb-0"><b>No documents found.</b></div></td></tr>');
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
              <td data-title="S.No">${index + 1}</td>
              <td data-title="Document Name">${item.document_name || '-'}</td>
              <td data-title="Action Taken Document">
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
          $('#actionTakenDocument tbody').html('<tr><td colspan="4" class="p-0"><div class="alert alert-danger text-center mb-0"><b>No documents found.</b></div></td></tr>');
        }
      },
      error: function() {
        $('#actionTakenDocument tbody').html('<tr><td colspan="4">Failed to load documents.</td></tr>');
      }
    });
  }
</script>

<script>
  $(document).ready(function () {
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
    setTimeout(function () {
      $('#inspection_dates_select').val(combinedValue).trigger('change');
    }, 700);

    $(document).on('inspectionDataLoaded', function (e, preselectedOfficers) {
      if (preselectedOfficers && preselectedOfficers.length > 0) {
        setTimeout(function () {
          $('#officerSelect').val(preselectedOfficers.map(String)).trigger('change');
        }, 800);
      }
    });

     setTimeout(function () {
          $('#project_id').prop('disabled', true);
          $('#inspection_dates_select').prop('disabled', true);
          $('#officerSelect').prop('disabled', true);
        }, 800);
   

  });
</script>




</html>