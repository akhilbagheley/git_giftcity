<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Project Inspection Module</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- DataTables CSS -->
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
  <?php $this->load->view('common/dashhead'); ?>
</head>

<body class="bg-light">
  <?php $this->load->view('common/dashheader'); ?>
  <main>
    <div class="page-header-view py-2 mb-3">
      <div class="container-fluid">
        <div class="page-top-title page-header m-0">
          <h2>Add New Inspection</h2>
          <div class="btn-toolbar">
            <a class="btn btn-primary btn-sm" href="<?= base_url('ProjectInspection/ordergenration'); ?>">
              <i class="fas fa-file-alt"></i>
              <span class="btn-text">Order Generation</span>
            </a>

            <a class="btn btn-info btn-sm" href="<?= base_url('ProjectInspection/addRandomAllotment'); ?>">
              <i class="fas fa-random"></i>
              <span class="btn-text">Add Random Allotment</span>
            </a>

            <button class="btn btn-secondary btn-sm" data-toggle="modal" data-target="#addModal">
              <i class="fas fa-keyboard"></i>
              <span class="btn-text">Add Manual Allotment</span>
            </button>
          </div>
        </div>
      </div>
    </div>
    <div class="container-fluid">
      <div class="inspection-card funds-report-cards mb-3">
        <div class="card">
          <div class="card-body">
            <?php if (!empty($this->session->flashdata('message'))) { ?>
              <div class="alert alert-primary alert-dismissable" role="alert">
                <?php echo $this->session->flashdata('message');
                unset($_SESSION['message']); ?>
              </div>
            <?php  } ?>
            <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar" id="ajaxDataTableRecord">
            </div>
          </div>
        </div>
      </div>

    </div>
    <!-- MODAL: Add Allotment -->
  </main>
  <div class="modal simastha-modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document"><!-- modal-xl for extra large -->
      <form method="post" action="" class="needs-validation" id="addForm" novalidate>
        <div class="modal-content">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title" id="addModalLabel">add manual allotment</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true" style="color:#fff;">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-row">

              <div class="form-group col-md-6">
                <label for="project_id" class="font-weight-bold">Project</label>
                <select class="form-control" id="project_id" name="project_id" required>
                  <option value="">Select Project</option>
                  <?php foreach ($project_data as $proj) { ?>
                    <option value="<?= $proj->project_id ?>"><?= htmlspecialchars($proj->project_title) ?></option>
                  <?php } ?>
                </select>
                <div class="invalid-feedback">Please select a project.</div>
              </div>

              <div class="form-group col-md-6">
                <label for="officer_id" class="font-weight-bold">Officer</label>
                <select class="form-control" id="officer_id" name="officer_id" required>
                  <option value="">Select Officer</option>
                  <?php foreach ($officers_data as $off): ?>
                    <option value="<?= $off->user_id ?>"><?= htmlspecialchars($off->user_full_name) ?> (<?= htmlspecialchars($off->user_designation) ?>, <?= htmlspecialchars(getAgencyNameById($off->agency_id)) ?>)</option>
                  <?php endforeach; ?>
                </select>
                <div class="invalid-feedback">Please select an officer.</div>
              </div>

              <div class="form-group col-md-6">
                <label for="inspection_frequency" class="font-weight-bold">Inspection Frequency</label>
                <select class="form-control" id="inspection_frequency" name="inspection_frequency" required>
                  <option value="">Select Frequency</option>
                  <option value="1">Weekly</option>
                  <option value="2">Fornightly</option>
                  <option value="3">Monthly</option>
                  <option value="4">Quarterly</option>
                </select>
                <div class="invalid-feedback">Please select frequency.</div>
              </div>

              <div class="form-group col-md-6">
                <label for="start_date" class="font-weight-bold">Start Date</label>
                <input type="date" class="form-control" id="start_date" name="start_date" required>
                <div class="invalid-feedback">Please select start date.</div>
              </div>

              <div class="form-group col-md-6">
                <label for="end_date" class="font-weight-bold">End Date</label>
                <input type="date" class="form-control" id="end_date" name="end_date" required>
                <div class="invalid-feedback">Please select end date.</div>
              </div>


            </div> <!-- form-row -->
            <div class="btn-toolbar justify-content-end">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
              <button type="button" id="SaveInspectionData" class="btn btn-primary">Save Allotment</button>
            </div>
          </div> <!-- modal-body -->
        </div>
      </form>
    </div>
  </div>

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
  <script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
  <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>

  <script>
    $(document).ready(function() {
      // Call on page load or button click, depending on your need
      projectAllotmentList();

      function projectAllotmentList() {
        $('#page-loader').fadeIn(); // Show loader

        $.ajax({
          url: "<?= base_url('ProjectInspection/projectAllotmentList') ?>",
          type: "POST",
          data: {
            department_id: '', // Replace with actual filter input values
            project_id: '',
            is_critical: '',
            project_category_id: '',
            start_date: '',
            end_date: ''
          },
          success: function(response) {
            if ($.fn.DataTable.isDataTable('#tableFirst')) {
              $('#tableFirst').DataTable().clear().destroy();
            }
            $('#ajaxDataTableRecord').html(response);

            $('#tableFirst').DataTable({
              paging: true,
              searching: true,
              ordering: true,
              lengthChange: true,
              pageLength: 25,
              dom: 'Bfrtip', // Important: to show buttons on top
              columnDefs: [{
                  width: "60px",
                  targets: 0
                }, // Sr No
                {
                  width: "300px",
                  targets: 1
                }, // Project
                {
                  width: "220px",
                  targets: 2
                }, // Officer Name, Designation, Office
                {
                  width: "150px",
                  targets: 3
                }, // Inspection Frequency
                {
                  width: "120px",
                  targets: 4
                }, // Duration
                {
                  width: "120px",
                  targets: 5
                }, // Type
                {
                  width: "120px",
                  targets: 6
                }, // Assigned BY
                {
                  width: "120px",
                  targets: 7
                }, // Alloted Date
                {
                  width: "60px",
                  targets: 8
                } // Action
              ],
              buttons: [{
                extend: 'excelHtml5',
                text: 'Export to Excel',
                titleAttr: 'Export table data to Excel',
                className: 'btn btn-success btn-sm'
              }],
              // Fix table layout after draw
              initComplete: function() {
                $('#tableFirst').css('table-layout', 'fixed');
              }

            });
            // Fix column alignment after load
            setTimeout(() => {
              dt.columns.adjust().draw(false);
            }, 200);
            $('#page-loader').fadeOut('slow'); // Hide loader after success
          },
          error: function(xhr, status, error) {
            console.log("Error: ", error);
            $('#ajaxDataTableRecord').html("<div class='alert alert-danger'>Unable to load data.</div>");
            $('#page-loader').fadeOut('slow'); // Hide loader even on error
          }
        });
      }
    });
  </script>

  <script>
    $(document).ready(function() {
      $('#SaveInspectionData').on('click', function(e) {
        var project = $('#project_id').val();
        var officer = $('#officer_id').val();
        var inspection_frequency = $('#inspection_frequency').val();
        var start_date = $('#start_date').val();
        var end_date = $('#end_date').val();

        if (!project) {
          Swal.fire('Error', 'Please select a project', 'error');
          return;
        }
        if (!officer) {
          Swal.fire('Error', 'Please select an officer', 'error');
          return;
        }
        if (!inspection_frequency) {
          Swal.fire('Error', 'Please select inspection frequency', 'error');
          return;
        }
        if (!start_date) {
          Swal.fire('Error', 'Please Enter Start Date', 'error');
          return;
        }
        if (!end_date) {
          Swal.fire('Error', 'Please Enter End Date', 'error');
          return;
        }

        var form = $('#addForm'); // form ka ID hai addForm
        var formData = form.serialize();

        $.ajax({
          url: "<?= base_url('ProjectInspection/addInspectionAllotment') ?>",
          type: 'POST',
          data: formData,
          dataType: 'json',
          beforeSend: function() {
            $(form).find('button[type="submit"]').prop('disabled', true).text('Saving...');
          },
          success: function(response) {
            if (response.status == '1') {
              $('#addModal').modal('hide');
              $(form)[0].reset();
              Swal.fire('Success', 'Allotment saved successfully!', 'success');
              setTimeout(function() {
                location.reload(); // 1 second baad page reload
              }, 1000); // 1000 milliseconds = 1 second
              // TODO: Update allotment list here if needed
            } else {
              Swal.fire('Error', response.message || 'Something went wrong!', 'error');
            }
          },
          error: function(xhr, status, error) {
            Swal.fire('Error', 'AJAX error: ' + error, 'error');
          },
          complete: function() {
            $(form).find('button[type="button"]').prop('disabled', false).text('Save Allotment');
          }
        });
      });
    });

    $(document).on('click', '.delete-inspection', function(e) {
      e.preventDefault();

      let id = $(this).data('id');

      Swal.fire({
        title: 'Are you sure?',
        text: "This will mark the entry as deleted.",
        type: 'warning', // icon = warning, not 'type'
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
      }).then((result) => {
        if (result.value) { // v2 uses result.value
          $.ajax({
            url: "<?= base_url('projectInspection/projectAllotmentdelete/') ?>" + id,
            type: "POST",
            dataType: "json",
            success: function(res) {
              if (res.status == '1') {
                Swal.fire({
                  type: 'success',
                  title: 'Deleted!',
                  text: res.message || 'Deleted successfully.',
                  timer: 1500,
                  showConfirmButton: false,
                });

              //  setTimeout(() => location.reload(), 1600);
              } else {
                Swal.fire('Error', res.message || 'Failed to delete.', 'error');
              }
            },
            error: function(xhr, status, error) {
              Swal.fire('Error', 'AJAX request failed: ' + error, 'error');
            }
          });
        }
      });
    });
  </script>


</body>

</html>