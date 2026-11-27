<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Project Inspection Action Tacking</title>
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
          <h2>Action Taken Report</h2>
          <div class="btn-toolbar">
            <!-- <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addModal">
              <i class="fa fa-clipboard-check"></i>
              <span class="btn-text">Action Tracking Report</span>
            </button> -->

            <a href="<?= base_url('ProjectInspection/actionTackingAdd'); ?>" class="btn btn-primary btn-sm">
              <i class="fa fa-clipboard-check"></i>
              <span class="btn-text">Add Action Taken Report</span>
            </a>

          </div>
        </div>
      </div>
    </div>
    <div class="container-fluid">

      <div class="card shadow-none rounded-4 simastha-card mb-3">
        <div class="card-body p-2">
          <div class="accordion filter-accordian dark-accordian-title" id="accordionSidebarCount">
            <a class="accordian-btn collapsed" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCount" aria-expanded="false" aria-controls="collapseFilterCount">
              <i class="fas fa-search"></i>
              <span>Search</span>
            </a>
            <div id="collapseFilterCount" class="collapse" aria-labelledby="headingFilterCount" data-parent="#accordionSidebarCount">
              <div class="filter-accordian-content">
                <div class="counter-dashboard-card form-layout form-group-label">
                  <div class="row">
                    <div class="col-lg-3 col-sm-4 col-12">
                      <div class="form-group">
                        <label for="department_id"><?= $this->lang->line('department') ?>/<?= $this->lang->line('agency') ?></label>
                        <div class="multiple-selection-dropdown">
                          <select class="form-control filter-field" id="department_id" name="department_id">
                            <?php if (!empty($department_agencies)) { ?>
                              <option value=""><?= $this->lang->line('department') ?></option>
                              <?php foreach ($department_agencies as $dptVal) { ?>
                                <option value="<?php echo $dptVal->agency_id; ?>">
                                  <?php echo $dptVal->agency_name; ?></option>
                            <?php }
                            } ?>
                          </select>
                        </div>
                      </div>
                    </div>

                    <div class="col-lg-3 col-sm-4 col-12">
                      <div class="form-group">
                        <label for="project_id"><?= $this->lang->line('project') ?></label>
                        <div class="multiple-selection-dropdown">
                          <select class="form-control filter-field" id="project_id" name="project_id">
                            <?php if (!empty($project_data)) { ?>
                              <option value=""><?= $this->lang->line('project') ?></option>
                              <?php foreach ($project_data as $projectData) { ?>
                                <option value="<?php echo $projectData->project_id; ?>">
                                  <?php echo $projectData->project_title; ?></option>
                            <?php }
                            } ?>
                          </select>
                        </div>
                      </div>
                    </div>


                    <div class="col-lg-3 col-sm-4 col-12">
                      <div class="form-group">
                        <label for="project_id">Inspection Date</label>
                        <div class="multiple-selection-dropdown">
                          <select class="form-control filter-field" id="inspection_date" name="inspection_date">
                            <?php if (!empty($InspectionDateData)) { ?>
                              <option value="">Inspection Date</option>
                              <?php foreach ($InspectionDateData as $InspectionDateVal) { ?>
                                <option value="<?php echo $InspectionDateVal->start_date; ?>">
                                  <?php echo  $InspectionDateVal->start_date; ?></option>
                            <?php }
                            } ?>
                          </select>
                        </div>
                      </div>
                    </div>

                    <div class="col-lg-3 col-sm-4 col-12">
                      <div class="form-group">
                        <label for="project_id">Status</label>
                        <div class="multiple-selection-dropdown">
                          <select id="statusFilter" class="form-control">
                            <option value="">All Statuses</option>
                            <option value="Pending Submission">Pending Submission</option>
                            <option value="Pending Action">Pending Action</option>
                            <option value="Closure Pending">Closure Pending</option>
                            <option value="Pending Approval">Pending Approval</option>
                            <option value="Inspection Closed">Inspection Closed</option>
                          </select>
                        </div>
                      </div>
                    </div>


                    <div class="col-lg-12 col-12">
                      <div class="form-group btn-toolbar filter-form-btn mt-0 justify-content-end">
                        <button type="button" id="btnSearch" class="btn btn-primary">Search</button>
                        <button type="button" id="btnReset" class="btn btn-secondary" onclick="location.reload();"><?= $this->lang->line('clear') ?></button>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="main-body-content">



        <div class="card shadow rounded-4 border-none">
          <div class="card-body zoom-content p-1 monitoring-list-view">
            <?php if (!empty($this->session->flashdata('message'))) { ?>
              <div class="alert alert-primary alert-dismissable" role="alert">
                <?php echo $this->session->flashdata('message');
                unset($_SESSION['message']); ?>
              </div>
            <?php  } ?>
            <!-- #region -->

            <div class="table-responsive table-grid-view mobile-table-view" id="ajaxDataTableRecord">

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

  <?php $this->load->view('project-inspection/project_ispection_report_modal_add'); ?>

  <!-- Smooth Count Animation -->

  <script>
    function projectAllotmentList(statusFilter = '') {
      $('#page-loader').fadeIn();

      var department_id = $('#department_id').val();
      var project_id = $('#project_id').val();
      var inspection_date = $('#inspection_date').val();
      var selectedStatus = $('#statusFilter').val();

      $.ajax({
        url: "<?= base_url('ProjectInspection/actionTackingList') ?>",
        type: "POST",
        data: {
          department_id: department_id,
          project_id: project_id,
          inspection_date: inspection_date,
          status: statusFilter //  Pass selected status
        },
        success: function(response) {
          // Destroy old DataTable if exists
          if ($.fn.DataTable.isDataTable('#MainTableId')) {
            $('#MainTableId').DataTable().destroy();
          }

          // Inject response HTML into container
          $('#ajaxDataTableRecord').html(response);

          // Hide loader after data load
          $('#page-loader').fadeOut('slow');

          // Initialize DataTable
          var table = $('#tableFirst').DataTable({
            scrollX: true,
            scrollY: "650px",
            scrollCollapse: true,
            paging: true,
            fixedHeader: true,
            autoWidth: false,
            dom: 'Bfrtip',
            buttons: [{
              extend: 'excelHtml5',
              text: 'Export to Excel',
              title: 'Action Taken Report',
              className: 'ct__btn btn btn-primary export-excel-btn',
              exportOptions: {
                columns: ':visible',
                format: {
                  body: function(data, row, column, node) {
                    return $(node).find('.no-export').remove().end().text();
                  }
                }
              }
            }],
            fixedColumns: {
              leftColumns: 4
            },
            columnDefs: [{
                targets: 0,
                width: '60px',
                className: 'text-center'
              }, // S.No
              {
                targets: 1,
                width: '100px',
                className: 'text-left'
              }, // Status
              {
                targets: 2,
                width: '130px',
                className: 'text-center'
              }, // Action
              {
                targets: 3,
                width: '120px',
                className: 'text-center'
              }, // Department
              {
                targets: 4,
                width: '300px',
                className: 'text-center'
              }, // Agency
              {
                targets: 5,
                width: '120px',
                className: 'text-left'
              }, // Project
              {
                targets: 6,
                width: '250px',
                className: 'text-left'
              }, // Alloted Date
              {
                targets: 7,
                width: '250px',
                className: 'text-left'
              }, // Inspection Date
              {
                targets: 8,
                width: '150px',
                className: 'text-left'
              }, // Inspection Officer Details
              {
                targets: 9,
                width: '150px',
                className: 'text-left'
              }, // Inspection Report 
              {
                targets: 10,
                width: '150px',
                className: 'text-center'
              }, //  Inspection Photo (NEW COLUMN ADDED)
              {
                targets: 11,
                width: '250px',
                className: 'text-left'
              }, // Inspection Remark
              {
                targets: 12,
                width: '250px',
                className: 'text-left'
              }, // Inspection Review Remark
              {
                targets: 13,
                width: '250px',
                className: 'text-left'
              }, // Action Taken Officer Details
              {
                targets: 14,
                width: '180px',
                className: 'text-left'
              }, // Action Taken Date
              {
                targets: 15,
                width: '250px',
                className: 'text-left'
              }, // Action Taken Approval By

            ],

            initComplete: function() {
              var $table = $('#tableFirst');

              // Use auto layout initially to get natural widths
              $table.css('table-layout', 'auto');

              // Wait for render to stabilize before locking widths
              setTimeout(() => {
                var colWidths = [];

                // Measure actual widths from first visible row
                $table.find('thead th').each(function(index) {
                  var width = $table.find('tbody tr:first td').eq(index).outerWidth() || $(this).outerWidth();
                  colWidths.push(width);
                });

                // Apply consistent widths to header and first row
                $table.find('thead th').each(function(i) {
                  $(this).css('width', colWidths[i] + 'px');
                });
                $table.find('tbody tr:first td').each(function(i) {
                  $(this).css('width', colWidths[i] + 'px');
                });

                // Fix layout after applying widths
                $table.css('table-layout', 'fixed');

                // Adjust and redraw DataTable
                table.columns.adjust().draw(false);

                // Call loader complete (if defined)
                if (typeof loader === 'function') loader(0);
              }, 500);
            },
            drawCallback: function() {
              if (typeof lightbox !== 'undefined' && lightbox.reload) {
                lightbox.reload();
              }
            }
          });
           if (selectedStatus !== "") {
                // column(1) assumes 'Status' is the second column (index 1)
                table.column(1).search(selectedStatus).draw();
            }

        },
        error: function(xhr, status, error) {
          console.log("Error: ", error);
          $('#ajaxDataTableRecord').html("<div class='alert alert-danger'>Unable to load data.</div>");
          $('#page-loader').fadeOut('slow');
        }
      });
    }

    $(document).ready(function() {
      //  var widths = ['60px', '350px', '80px', '100px', '100px', '250px', '50px'];
      var lightbox = GLightbox({
        selector: '.glightbox'
      });


      projectAllotmentList();



      // Handle click event to view photos
      $(document).on('click', '.view-photos', function() {
        let photos = $(this).data('photos'); // JSON array of URLs
        let html = '';

        if (photos && photos.length > 0) {
          photos.forEach(function(url) {
            html += `
                    <li class="list-inline-item">
                        <a href="${url}" class="glightbox" data-gallery="gallery1">
                            <img src="${url}" class="img-fluid" alt="photo" />
                        </a>
                    </li>`;
          });
        } else {
          html = `<li><p>No photos available.</p></li>`;
        }

        // Set the content and show the modal
        $("#photoContainer").html(html);
        $("#photoModal").modal('show');

        // Reload GLightbox after images are in the DOM
        setTimeout(function() {
          lightbox.reload();
        }, 100); // Slight delay to ensure DOM is updated
      });
    });
  </script>

  <script>
    // Custom click event for all buttons having this class
    $(document).on('click', '.open-approve-modal', function() {
      var projectTitle = $(this).data('project');
      var inspection_report_id = $(this).data('id');
      var inspection_atr_signed_report = $(this).data('atrsigneddocument');
      var actiontakensummaryid = $(this).data('actiontakensummaryid');
      var atrobservationstatus = $(this).data('atrobservationstatus');

      if (atrobservationstatus == 1) {
        $('.hide_atr_signed').show();

      } else {
        $('.hide_atr_signed').hide();
      }





      console.log('Clicked:', projectTitle, inspection_report_id);

      // Bind data to modal fields
      $('#project_title').val(projectTitle);
      $('#inspection_report_id').val(inspection_report_id);
      $('#action_taken_summary_id').val(actiontakensummaryid);
      $('#atrobservationstatus').val(atrobservationstatus);
      $('#action_taken_approved_remark').val('');

      // Set download link
      if (inspection_atr_signed_report) {
        $('#downloadAtrLink').attr('href', inspection_atr_signed_report).show();
      } else {
        $('#downloadAtrLink').hide();
      }

      // Show the modal manually
      $('#approveActionModal').modal('show');
    });

    $(document).on('click', '#approveActionBtn', function() {
      // Get form values
      var summaryId = $('#inspection_report_id').val();
      var status = $('#action_taken_approved_status').val();
      var remark = $('#action_taken_approved_remark').val();
      var action_taken_summary_id = $('#action_taken_summary_id').val();
      var fileInput = $('#signed_atr_approval_document')[0].files[0];
      var atrobservationstatus = $('#atrobservationstatus').val();


      if (status === '') {
        Swal.fire({
          type: 'warning',
          title: 'Oops...',
          text: 'Please select a status.'
        });
        return;
      }



      if (atrobservationstatus == 1) {

        if (!fileInput) {
          Swal.fire({
            type: 'warning',
            title: 'Oops...',
            text: 'Please Upload ATR Approval Signed Copy'
          });
          return;
        }



      }



      let form = $('#approveActionForm')[0];
      let formData = new FormData(form);

      formData.append('inspection_report_id', summaryId);
      formData.append('action_taken_summary_id', action_taken_summary_id);
      formData.append('action_taken_approved_status', status);
      formData.append('action_taken_approved_remark', remark);
      formData.append('signed_atr_approval_document', fileInput); // 👈 FILE

      $.ajax({
        url: "<?= base_url('ProjectInspection/approvalActionTaken') ?>",
        type: "POST",
        data: formData,
        dataType: "json",
        processData: false,
        contentType: false,
        beforeSend: function() {
          $('#approveActionBtn').prop('disabled', true).text('Saving...');
        },
        success: function(response) {
          if (response.status == 'success') {
            Swal.fire({
              type: 'success',
              title: 'Approved!',
              text: 'Action Approved Successfully!',
              timer: 2000,
              showConfirmButton: false
            }).then(() => {
              $('#approveActionModal').modal('hide');
              location.reload(); // refresh table
            });
          } else {
            Swal.fire({
              type: 'error',
              title: 'Error',
              text: response.message
            });
          }
        },
        error: function() {
          Swal.fire({
            type: 'error',
            title: 'Oops...',
            text: 'Something went wrong, please try again.'
          });
        },
        complete: function() {
          $('#approveActionBtn').prop('disabled', false).text('Submit');
        }
      });
    });

    // Click event on any status card
    $(document).on('click', '.action-filter', function() {
      var status = $(this).data('status'); // "pending", "approval", or "approved"
      projectAllotmentList(status);
    });

    $(document).on('click', '#btnSearch', function() {
      projectAllotmentList();
    });



    $(document).on("click", ".openInspectionModalPopup", function() {

      let inspectionSummaryId = $(this).data("inspectionsummaryid");
      // Show modal
      $("#InspectionReportDetailsModal").modal('show');

      // Optional: AJAX Call if needed based on showType

      $.ajax({
        url: "<?= base_url('ATRDashboard/InspectionReportDetailsBySummaryId') ?>",
        type: "POST",
        data: {
          inspectionSummaryId: inspectionSummaryId
        },
        success: function(response) {
          $("#InspectionReportDetailsDiv").html(response);
        }
      });

    });


  
  </script>




</body>

</html>