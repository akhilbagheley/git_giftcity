<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Projct Testing Module</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/public/css/newDash.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/public/css/dashboard-new.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/public/css/project.css'); ?>" />
  <!-- DataTables CSS -->
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
  <?php $this->load->view('common/dashhead'); ?>
</head>

<body>
  <?php $this->load->view('common/dashheader'); ?> 
  <main>
    <div class="page-header-view py-2 mb-3">
      <div class="container-fluid">
        <div class="page-top-title page-header m-0">
          <h2>Allot Projects for Testing</h2>
          <div class="btn-toolbar">
            <button class="btn btn-info btn-sm " data-toggle="modal" data-target="#addModal">
              <i class="fa fa-plus"></i>Add User For field Testing 
            </button>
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
            <div class="table-responsive table-grid-view mobile-table-view" id="ajaxDataTableRecord">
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
              <h5 class="modal-title" id="addModalLabel">Add Testing Allotment</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true" style="color:#fff;">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-row">

               <div class="form-group col-md-6">
                  <label for="agency_id" class="font-weight-bold">Testing Agency</label>
                  <select class="form-control" id="agency_id" name="agency_id" required>
                    <option value="">Select Testing Agency</option>
                    <?php foreach ($testingAgencyData as $testingAgency) { ?>
                      <option value="<?= $testingAgency->agency_id; ?>"><?= htmlspecialchars($testingAgency->agency_name) ?></option>
                    <?php } ?>
                  </select>
                  <div class="invalid-feedback">Please select a Testing Agency.</div>
                </div>

                <div class="form-group col-md-6">
                  <label for="officer_id" class="font-weight-bold">Officer</label>
                  <select class="form-control" id="officer_id" name="officer_id" required>
                    <option value="">Select Officer</option>
                  </select>
                  <div class="invalid-feedback">Please select an Testing officer.</div>
                </div>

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
                  <label for="testing_category_id" class="font-weight-bold">Testing Category</label>
                  <select class="form-control" id="testing_category_id" name="testing_category_id" required>
                    <option value="">Testing Category</option>
                    
                     <?php foreach ($testingCategoryData as $CategoryData) { ?>
                      <option value="<?= $CategoryData->id ?>"><?= htmlspecialchars($CategoryData->field_test_category_name) ?></option>
                    <?php } ?>
                  </select>
                  <div class="invalid-feedback">Please Testing Category.</div>
                </div>

                <div class="form-group col-md-12">
                <label for="remark" class="font-weight-bold">Remark</label>
                <textarea class="form-control" id="testing_remark" name="testing_remark" rows="3"></textarea>
                <div class="invalid-feedback">Please enter remark.</div>
              </div>

              </div> <!-- form-row -->
               <div class="btn-toolbar justify-content-end">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
              <button type="button" id="SaveTestingData" class="btn btn-primary">Save</button>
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
          url: "<?= base_url('Fieldtest/projectAllotmentList') ?>",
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
              buttons: [{
                extend: 'excelHtml5',
                text: 'Export to Excel',
                titleAttr: 'Export table data to Excel',
                className: 'btn btn-success btn-sm'
              }]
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
         $('#agency_id').change(function() {
              var agency_id = $(this).val();
              if (agency_id !== "") {
                $.ajax({
                  url: "<?= base_url('Fieldtest/get_officers_by_agency'); ?>",
                  type: "POST",
                  data: {agency_id: agency_id},
                  dataType: "json",
                  success: function(response) {
                    $('#officer_id').empty();
                    $('#officer_id').append('<option value="">Select Officer</option>');
                    $.each(response, function(index, officer) {
                      $('#officer_id').append('<option value="'+officer.user_id+'">'+officer.user_full_name+'</option>');
                    });
                  }
                });
              } else {
                $('#officer_id').empty().append('<option value="">Select Officer</option>');
              }
         });




      $('#SaveTestingData').on('click', function(e) {
        var agency_id = $('#agency_id').val();
        var officer_id = $('#officer_id').val();
        var project_id = $('#project_id').val();
        var testing_category_id = $('#testing_category_id').val();
        var testing_remark = $('#testing_remark').val();

        if (!agency_id) {
          Swal.fire('Error', 'Please select a Testing Agency', 'error');
          return;
        }
        if (!officer_id) {
          Swal.fire('Error', 'Please select an officer', 'error');
          return;
        }
        if (!project_id) {
          Swal.fire('Error', 'Please select a Project', 'error');
          return;
        }
        if (!testing_category_id) {
          Swal.fire('Error', 'Please select Testing Category', 'error');
          return;
        }

        var form = $('#addForm'); // form ka ID hai addForm
        var formData = form.serialize();

        $.ajax({
          url: "<?= base_url('Fieldtest/addTestingAllotment') ?>",
          type: 'POST',
          data: formData,
          dataType: 'json',
          beforeSend: function() {
            $(form).find('#SaveTestingData').prop('disabled', true).text('Saving...');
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
           $(form).find('#SaveTestingData').prop('disabled', false).text('Save Allotment');
          }
        });
      });
    });

    $(document).on('click', '.delete-testing', function(e) {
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
            url: "<?= base_url('Fieldtest/projectTestingAllotmentdelete/') ?>" + id,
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

     $(document).on("click", ".view-report-count", function (e) {
              var allotmentId = $(this).data('testingallotmentsid');

              // Load view content via AJAX
              $.ajax({
                  url: '<?= base_url("Fieldtest/getSubmittedReports") ?>',
                  type: 'POST',
                  data: { testing_allotments_id: allotmentId },
                  success: function(html){
                      $('#submittedReportsBody').html(html);
                  }
              });
          });
  </script>


</body>

</html>