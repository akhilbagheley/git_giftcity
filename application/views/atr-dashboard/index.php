<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Inspection and Action Taken Report Management | Simhasth Ujjain 2028</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- DataTables CSS -->
  <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
  <?php $this->load->view('common/dashhead'); ?>
</head>

<body>
  <?php $this->load->view('common/dashheader'); ?>
  <main>
    <div class="page-header-view py-2 mb-0">
      <div class="container-fluid">
        <div class="page-top-title page-header m-0">
          <h2 class="w-75">Inspection and Action Taken Report Management</h2>
          <div class="btn-toolbar dropdown">
            <button type="button" class="btn btn-info dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="fa fa-clipboard" id="reportIcon"></i>
              <span class="btn-text">Inspection Report</span>
              <i class="fa fa-caret-down ml-1"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-right">
              <a class="dropdown-item" href="<?= base_url('ReportPMIS/projectInspectionSummary'); ?>"> Project Inspection Summary </a>
              <a class="dropdown-item" href="<?= base_url('ReportPMIS/officerInspectionSummary'); ?>"> Officer Inspection Summary </a>
              <a class="dropdown-item" href="<?= base_url('PMISReport/DepartmentInspectionSummary'); ?>"> Department Inspection Summary </a>
            </div>
            <button class="btn btn-primary" id="searchFilterBtn">
              <i class="fa fa-filter"></i><span class="btn-text">Filter</span>
            </button>
          </div>
        </div>
      </div>
    </div>
    <div class="inspection-atr-page">
      <div class="review-serach-filter p-2 bg-light" id="searchFieldArea" style="display: none;">
        <div class="review-filter-container d-block">
          <!-- Search by District -->
          <?php $district_list = getProjectDistrictList(); ?>
          <div class="row">
            <div class="col-lg-3 col-md-4 col-sm-6 mb-2">
              <div class="review-field">
                <div class="multiple-selection-dropdown">
                  <select class="form-control styled-tab-select" id="district_id" name="district_id" multiple>
                    <option value="">Select District</option>
                    <?php foreach ($district_list as $districtData) { ?>
                      <option value="<?= $districtData->id ?>"><?= $districtData->district_name ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
            </div>
            <!-- Search by Department -->
            <div class="col-lg-3 col-md-4 col-sm-6 mb-2">
              <?php $department_agencies = getDepartmentAgencies(); ?>

              <div class="review-field">
                <div class="multiple-selection-dropdown">
                  <select class="form-control filter-field" id="department_id" name="department_id">
                    <option value="">Select Department/Agenices</option>
                    <?php if (!empty($department_agencies)) { ?>
                      <?php foreach ($department_agencies as $dptVal) { ?>
                        <option value="<?php echo $dptVal->agency_id; ?>">
                          <?php echo $dptVal->agency_name; ?></option>
                    <?php }
                    } ?>
                  </select>
                </div>
              </div>

            </div>
            <!-- Search by Project -->
            <div class="col-lg-3 col-md-4 col-sm-6 mb-2">
              <?php $project_data = getUsersAssignedProject(); ?>
              <div class="review-field">
                <div class="multiple-selection-dropdown">
                  <select class="form-control filter-field" id="project_id" name="project_id">
                    <option value="">Select Project</option>
                    <?php if (!empty($project_data)) { ?>

                      <?php foreach ($project_data as $projectData) { ?>
                        <option value="<?php echo $projectData->project_id; ?>">
                          <?php echo $projectData->project_title; ?></option>
                    <?php }
                    } ?>
                  </select>
                </div>
              </div>
            </div>
            <!-- Search by Inspection Date -->
            <div class="col-lg-3 col-md-4 col-sm-6  d-none mb-2">
              <div class="review-field">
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
            <div class="col-lg-3 col-md-4 col-sm-6">
              <div class="review-field btn-toolbar">
                <button type="button" id="btnSearch" class="btn btn-primary">Search</button>
                <button type="button" id="btnReset" class="btn btn-secondary">Reset</button>
              </div>
            </div>

          </div>
        </div>
        <a href="javascript:void(0);" class="close__btn" title="Close" id="closeFilter"><i class="fa fa-times"></i></a>
      </div>

      <div id="ajaxGraphData"></div>
      <div class="container-fluid">
        <div class="atr-tab-view">
          <ul class="nav nav-tabs trending-tabs" role="tablist">
            <li class="nav-item">
              <a class="nav-link active" data-toggle="tab" href="#tab1" role="tab">
                <i class="fas fa-chart-line"></i>
                <span class="tab-text">Inspection Wise Summary</span>
              </a>
            </li>

            <li class="nav-item d-none">
              <a class="nav-link" data-toggle="tab" href="#tab2" role="tab">
                <i class="fas fa-info-circle"></i>
                <span class="tab-text">Details</span>
              </a>
            </li>

            <li class="nav-item d-none">
              <a class="nav-link" data-toggle="tab" href="#tab3" role="tab">
                <i class="fas fa-star"></i>
                <span class="tab-text">Reviews</span>
              </a>
            </li>
          </ul>
          <div class="tab-content">
            <div class="tab-pane fade show active" id="tab1">
              <div class="inspection-tab-content" id="inspectionTableData"></div>
            </div>
            <div class="tab-pane fade  d-none" id="tab2">
              Tab 2 content
            </div>
            <div class="tab-pane fade d-none" id="tab3">Tab 3 content</div>
          </div>

        </div>
      </div>

    </div>
  </main>


  <div class="modal simastha-modal fade " id="customModal" tabindex="-1" aria-modal="true">
    <div class="modal-dialog">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Modal Title</h5>
          <button type="button" class="close" data-dismiss="modal">×</button>
        </div>

        <div class="modal-body" id="modalBody">
          Loading...
        </div>

      </div>
    </div>
  </div>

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

      indexAjaxGraph();
      projectAllotmentInspectionList();

      var dropdownConfigs = {
        '#district_id': 'Search by District',
        '#department_id': 'Search by Department',
        '#agency_id': 'Search by Agency',
        '#project_id': 'Search by Project',
        '#inspection_date': 'Search by Inspection Date'
      };

      $.each(dropdownConfigs, function(id, placeholder) {
        $(id).multiselect({
          includeSelectAllOption: true,
          enableFiltering: true,
          buttonWidth: "100%",
          nonSelectedText: placeholder,
          enableCaseInsensitiveFiltering: true
        });
      });

      // Show the search filter section
      $('#searchFilterBtn').click(function() {
        $('#searchFieldArea').slideDown(300);
        $(this).prop('disabled', true); // disable button while open (optional)
      });

      // Close the search filter section
      $('#searchFieldArea').on('click', '#closeFilter', function() {
        $('#searchFieldArea').slideUp(300);
        $('#searchFilterBtn').prop('disabled', false);
      });
      // $('#projectStatusTable').DataTable();

    });


    $(document).on('click', '#btnSearch', function() {
      indexAjaxGraph(); // Call graph loading
      projectAllotmentInspectionList(); // Call table loading

    });
  </script>
  <script>
    function indexAjaxGraph() {
      $('#page-loader').fadeIn(); // Show loader
      var district_id = $('#district_id').val();
      var department_id = $('#department_id').val();
      var project_id = $('#project_id').val();
      var inspection_date = $('#inspection_date').val();

      $.ajax({
        url: "<?= base_url('ATRDashboard/indexAjaxGraph') ?>",
        type: "POST",
        data: {
          district_id: district_id, // Replace with actual filter input values
          department_id: department_id, // Replace with actual filter input values
          project_id: project_id,
          inspection_date: inspection_date
        },
        success: function(response) {
          $('#ajaxGraphData').html(response);
          $('#page-loader').fadeOut('slow'); // Hide loader after success
        },
        error: function(xhr, status, error) {
          console.log("Error: ", error);
          $('#ajaxGraphData').html("<div class='alert alert-danger'>Unable to load data.</div>");
          $('#page-loader').fadeOut('slow'); // Hide loader even on error
        }
      });
    }


    function projectAllotmentInspectionList(statusFilter = '') {
      var district_id = $('#district_id').val();
      var department_id = $('#department_id').val();
      var project_id = $('#project_id').val();
      var inspection_date = $('#inspection_date').val();

      $.ajax({
        url: "<?= base_url('ATRDashboard/AllotmentinspectionAtrData') ?>",
        type: "POST",
        data: {
          district_id: district_id, // Replace with actual filter input values
          department_id: department_id, // Replace with actual filter input values
          project_id: project_id,
          inspection_date: inspection_date
        },
        success: function(response) {

          if ($.fn.DataTable.isDataTable('#allotmentInspectionATRTable')) {
            $('#allotmentInspectionATRTable').DataTable().destroy();
          }

          $('#inspectionTableData').html(response);

          var table = $('#allotmentInspectionATRTable').DataTable({
            paging: true,
            pageLength: 10,
            scrollX: true,
            scrollCollapse: true,

            fixedColumns: {
              leftColumns: 3
            },
            autoWidth: false,
            tableLayout: "fixed",
            dom: 'Bfrtip',
            buttons: [{
              extend: 'excelHtml5',
              text: 'Export to Excel',
              title: 'Action Taken Report',
              className: 'ct__btn btn btn-primary export-excel-btn',
              exportOptions: {
                columns: ':visible'
              }
            }],
            fixedColumns: {
              leftColumns: 4
            },

            columnDefs: [{
                targets: 0,
                width: '60px',
                className: 'text-left'
              },
              {
                targets: 1,
                width: '100px',
                className: 'text-left'
              },
              {
                targets: 2,
                width: '120px',
                className: 'text-left'
              },
              {
                targets: 3,
                width: '120px',
                className: 'text-left'
              },
              {
                targets: 4,
                width: '300px',
                className: 'text-left'
              },
              {
                targets: 5,
                width: '140px',
                className: 'text-left'
              },
              {
                targets: 6,
                width: '140px',
                className: 'text-left'
              },
              {
                targets: 7,
                width: '250px',
                className: 'text-left'
              },
              {
                targets: 8,
                width: '250px',
                className: 'text-left'
              },
              {
                targets: 9,
                width: '180px',
                className: 'text-left'
              },
              {
                targets: 10,
                width: '180px',
                className: 'text-left'
              },
              {
                targets: 11,
                width: '250px',
                className: 'text-left'
              },
              {
                targets: 12,
                width: '250px',
                className: 'text-left'
              },
            ],

            initComplete: function() {
              var $table = $('#allotmentInspectionATRTable');
              $table.css('table-layout', 'auto');

              setTimeout(() => {
                var colWidths = [];
                $table.find('thead th').each(function(index) {
                  var width = $table.find('tbody tr:first td').eq(index).outerWidth() || $(this).outerWidth();
                  colWidths.push(width);
                });

                $table.find('thead th').each(function(i) {
                  $(this).css('width', colWidths[i] + 'px');
                });

                $table.find('tbody tr:first td').each(function(i) {
                  $(this).css('width', colWidths[i] + 'px');
                });

                $table.css('table-layout', 'fixed');
                table.columns.adjust().draw(false);
              }, 500);
            },

            drawCallback: function() {
              if (typeof lightbox !== 'undefined' && lightbox.reload) {
                lightbox.reload();
              }
            }
          });

        },
        error: function(xhr, status, error) {
          console.log("Error: ", error);
          $('#inspectionTableData').html("<div class='alert alert-danger'>Unable to load data.</div>");
        }
      });
    }


    $(document).on("click", ".openModalPopup", function() {

      var title = $(this).data("title");
      var showType = $(this).data("showtype");

      var district_id = $('#district_id').val();
      var department_id = $('#department_id').val();
      var project_id = $('#project_id').val();

      // Set title in modal
      $("#modalTitle").text(title);

      // Show modal
      $("#customModal").modal('show');

      // Optional: AJAX Call if needed based on showType

      $.ajax({
        url: "<?= base_url('ATRDashboard/getDataForModalBox') ?>",
        type: "POST",
        data: {
          type: showType,
          district_id: district_id,
          department_id: department_id,
          project_id: project_id
        },
        success: function(response) {
          $("#modalBody").html(response);
          initializeAllotmentInspectionATRTable();
        }
      });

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

    function initializeAllotmentInspectionATRTable() {
      var tableClass = '.dataTableClass';

      if ($(tableClass).length === 0 || !$(tableClass).is('table')) {
        return;
      }

      if ($.fn.DataTable.isDataTable(tableClass)) {
        $(tableClass).DataTable().clear().destroy();
      }

      var table = $(tableClass).DataTable({
        destroy: true,
        paging: true,
        pageLength: 10,
        scrollX: true,
        scrollCollapse: true,
        autoWidth: false,
        lengthMenu: [
          [10, 25, 50, 100, -1],
          [10, 25, 50, 100, "All"]
        ],
        dom: '<"row mb-3 align-items-center"<"col-sm-7 d-flex flex-wrap align-items-center"B l><"col-sm-5 text-right"f>>' +
          't' +
          '<"row mt-3"<"col-sm-12 d-flex flex-wrap align-items-center"p i>>',
        buttons: [{
          extend: 'excelHtml5',
          text: 'Export to Excel',
          title: 'Action Taken Report',
          className: 'ct__btn btn btn-primary export-excel-btn',
          exportOptions: {
            columns: ':visible'
          }
        }]
      });

      $('#customModal').off('shown.bs.modal').on('shown.bs.modal', function() {
        table.columns.adjust().draw();
      });
    }
  </script>

</body>

</html>