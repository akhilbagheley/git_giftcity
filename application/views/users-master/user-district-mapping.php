<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Users & District Mapping - Simhasth Ujjain PMIS Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php $this->load->view('common/admin-component/adminCssLinks'); ?>
  <!-- DataTables CSS -->
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
  <!-- sweetalert -->
  <link href="<?= base_url('assets/public/css/sweetalert2.min.css'); ?>" rel="stylesheet" type="text/css" />
</head>

<body>
  <!-- Top Headerbar -->
  <?php $this->load->view('common/admin-component/top-bar'); ?>
  <!-- Sidebar -->
  <?php $this->load->view('common/admin-component/sidebar'); ?>
  <main class="main">
    <div class="main-content">
      <!-- Page Header -->
      <div class="page-header page-top-header">
        <h1 class="page-title">Users & District Mapping</h1>
        <div class="btn-toolbar">
          <button class="btn btn-primary btn-sm " data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fa fa-plus"></i><span class="btn-text">Users Mapped With District</span>
          </button>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <h2 class="card-title">Users & District Mapping List</h2>
          <div class="btn-toolbar tbl-append-btn">
            <div id="exportExcelButtonContainer"></div>
          </div>
        </div>
        <div class="card-body">
          <?php if (!empty($this->session->flashdata('message'))) { ?>
            <div class="alert alert-primary alert-dismissable" role="alert">
              <?php echo $this->session->flashdata('message');
              unset($_SESSION['message']); ?>
            </div>
          <?php  } ?>
          <div class="table-responsive table-grid-view mobile-table-view" id="ajaxDataTableRecord">
          </div>
        </div>
      </div>
      <!-- MODAL: Add Allotment -->
    </div>
    <!-- Footer -->
    <?php $this->load->view('common/admin-component/adminFooter'); ?>
  </main>
  <div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true" data-bs-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document"><!-- modal-xl for extra large -->
      <form method="post" action="" class="needs-validation" id="addForm" novalidate>
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="addModalLabel">Mapped Users with district</h5>
            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body form-layout">
            <div class="form-group">
              <label for="district_id" class="form-label">District</label>
              <select class="form-control" id="district_id" name="district_id" required>
                <option value="">Select District</option>
                <?php foreach ($districts as $districtData) { ?>
                  <option value="<?= $districtData->id; ?>"><?= htmlspecialchars($districtData->district_name) ?></option>
                <?php } ?>
              </select>
              <div class="invalid-feedback">Please select a District.</div>
            </div>
            <div class="form-group">
              <label for="user_id" class="form-label">Users</label>
              <select class="form-control" id="user_id" name="user_id" required>
                <option value="">Select Users</option>
                <?php foreach ($users as $usersData) { ?>
                  <option value="<?= $usersData->user_id; ?>"><?= htmlspecialchars($usersData->user_full_name) ?></option>
                <?php } ?>
              </select>
              <div class="invalid-feedback">Please select an Testing officer.</div>
            </div>

            <div class="btn-toolbar justify-content-end">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="button" id="SaveData" class="btn btn-primary">Save</button>
            </div>
          </div> <!-- modal-body -->



        </div>
      </form>
    </div>
  </div>

  <?php $this->load->view('common/admin-component/adminJsLinks'); ?>
  <!-- DataTables Buttons extension -->
  <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
  <!-- sweet alert -->
  <script src="<?= base_url('assets/public/js/sweetalert2.min.js'); ?>"></script>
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
      UserDistrictMappingList();

      function UserDistrictMappingList() {
        $('#page-loader').fadeIn(); // Show loader

        $.ajax({
          url: "<?= base_url('usersmaster/UserDistrictMappingList') ?>",
          type: "POST",
          data: {
            department_id: '', // Replace with actual filter input values
            project_id: '',

          },
          success: function(response) {
            if ($.fn.DataTable.isDataTable('#tableFirst')) {
              $('#tableFirst').DataTable().clear().destroy();
            }
            $('#ajaxDataTableRecord').html(response);

            $('#tableFirst').DataTable({
              autoWidth: false,
              scrollX: true,
              scrollCollapse: true,

              fixedColumns: {
                leftColumns: 2
              },
              // dom: 'Bfrtip', 
              buttons: [{
                extend: 'excelHtml5',
                text: '<i class="fa fa-file-excel-o"></i> <small class="btn-text">Export to Excel</small>',
                className: 'btn btn-success dt-table-bt',
                titleAttr: 'Export table data to Excel'
              }],
              columnDefs: [{
                  width: "30px",
                  targets: 0
                },
                {
                  width: "150px",
                  targets: 1
                },
                {
                  width: "150px",
                  targets: 2
                },
                {
                  width: "70px",
                  targets: "_all"
                }
              ],
              initComplete: function() {
                $('#tableFirst').css({
                  'table-layout': 'fixed',
                  'width': '100%'
                });
                var table = this.api();
                table.buttons().container().appendTo('#exportExcelButtonContainer');
                setTimeout(function() {
                  table.columns.adjust().draw();

                  if (table.fixedColumns) {
                    table.fixedColumns().relayout();
                  }
                }, 200);
              }
            });
            $('#exportExcelBtn').on('click', function(e) {
              e.preventDefault();
              table.button('.buttons-excel').trigger();
            });
            $(window).on('resize', function() {
              if (tblAgency) {
                tblAgency.columns.adjust().draw();

                if (tblAgency.fixedColumns) {
                  tblAgency.fixedColumns().relayout();
                }
              }
            });
            // Destroy previous DataTable if initialized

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

      $('#SaveData').on('click', function(e) {
        var district_id = $('#district_id').val();
        var user_id = $('#user_id').val();


        if (!district_id) {
          Swal.fire('Error', 'Please select a District', 'error');
          return;
        }
        if (!user_id) {
          Swal.fire('Error', 'Please select an Users', 'error');
          return;
        }


        var form = $('#addForm'); // form ka ID hai addForm
        var formData = form.serialize();

        $.ajax({
          url: "<?= base_url('usersmaster/addUserDistrictMapping') ?>",
          type: 'POST',
          data: formData,
          dataType: 'json',
          beforeSend: function() {
            $(form).find('#SaveData').prop('disabled', true).text('Saving...');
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
            $(form).find('#SaveData').prop('disabled', false).text('Save Allotment');
          }
        });
      });
    });

    $(document).on('click', '.delete-row', function(e) {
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
            url: "<?= base_url('usersmaster/deleteUserDistrictMapping/') ?>" + id,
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

                setTimeout(() => location.reload(), 1600);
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

    $(document).on('click', '.toggle-status', function() {
      var button = $(this);
      var id = button.data('id');
      var currentStatus = button.data('status');

      Swal.fire({
        title: 'Are you sure?',
        text: "Do you want to change the status?",
        showCancelButton: true,
        confirmButtonText: 'Yes, change it!',
        cancelButtonText: 'Cancel'
      }).then((result) => {
        if (result.value) {
          $.ajax({
            url: '<?= base_url("usersmaster/statusUpdateUserDistrictMapping") ?>',
            type: 'POST',
            data: {
              id: id,
              status: currentStatus
            },
            success: function(response) {
              Swal.fire('Success', 'Status updated successfully!', 'success');
              setTimeout(function() {
                location.reload(); // reload after 1 sec
              }, 1000);
            },
            error: function() {
              Swal.fire('Error', 'AJAX request failed!', 'error');
            }
          });
        }
      });
    });
  </script>


</body>

</html>