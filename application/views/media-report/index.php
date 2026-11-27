<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Project Media Report</title>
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
          <h2>Project Document Report Status</h2>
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
                        <label for="department_id">District</label>
                        <div class="multiple-selection-dropdown">
                          <select name="project_districts_id" id="project_districts_id" class="form-control project_districts_id">
                            <option value="0">Select District</option>
                            <?php
                            if (!empty($district_list)) {
                              foreach ($district_list as $district) { ?>
                                <option value="<?= $district->id; ?>"
                                  data-id="<?= encrypt($district->id) ?>">
                                  <?= $district->district_name; ?></option>
                            <?php }
                            } ?>

                          </select>
                        </div>
                      </div>
                    </div>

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
    function indexAjaxList(statusFilter = '') {
      $('#page-loader').fadeIn();

      var department_id = $('#department_id').val();
      var project_id = $('#project_id').val();
      var project_districts_id = $('#project_districts_id').val();

      $.ajax({
        url: "<?= base_url('Mediareport/indexAjaxList') ?>",
        type: "POST",
        data: {
          department_id: department_id,
          project_id: project_id,
          project_districts_id: project_districts_id,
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
            fixedColumns: {
              leftColumns: 3 
            },
            buttons: [{
              extend: 'excelHtml5',
              text: 'Export to Excel',
              title: 'Action Taken Report',
              className: 'ct__btn btn btn-primary export-excel-btn',
              exportOptions: {
                columns: ':visible'
              }
            }],
          });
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


      indexAjaxList();




    });
  </script>

  <script>
    // Click event on any status card
    $(document).on('click', '.action-filter', function() {
      var status = $(this).data('status'); // "pending", "approval", or "approved"
      indexAjaxList(status);
    });

    $(document).on('click', '#btnSearch', function() {
      indexAjaxList();
    });
  </script>




</body>

</html>