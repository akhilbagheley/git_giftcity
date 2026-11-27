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
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
  <?php $this->load->view('common/dashhead'); ?>
</head>
<body>
  <?php $this->load->view('common/dashheader'); ?>
 
  <div class="page-header-view py-2 mb-3">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>Assigned Testing Project List</h2> 
                </div> 
            </div>
        </div>
  <div class="container-fluid">
    <div class="main-body-content">
      <div class="card shadow rounded-4 border-none">
        <div class="card-body zoom-content p-1 monitoring-list-view">
          <?php if (!empty($this->session->flashdata('message'))) { ?>
            <div class="alert alert-primary alert-dismissable" role="alert">
              <?php echo $this->session->flashdata('message');
              unset($_SESSION['message']); ?>
            </div>
          <?php  } ?>


           <div class="table-responsive table-grid-view mobile-table-view " id="ajaxDataTableRecord">
            
          </div>
          
        </div>

      </div>
    </div>
  </div>  


<!-- MODAL: Add Ispection Report -->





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
</body>

</html>

<script>

   $(document).ready(function() {
      // Call on page load or button click, depending on your need
      assignedTestingProjectList();

      function assignedTestingProjectList() {
        $('#page-loader').fadeIn(); // Show loader

        $.ajax({
          url: "<?= base_url('Fieldtest/assignedTestingProjectList') ?>",
          type: "POST",
          data: {
            department_id: '', // Replace with actual filter input values
            testing_allotments_id: '',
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

     $(document).on("click", ".Submit-testing-report", function () {
          var projectName = $(this).data("projectname");
          var testingallotmentsid   = $(this).data("testingallotmentsid");

          $("#projectname").text(projectName);
          $("#testing_allotments_id").val(testingallotmentsid);
      });


      $(document).on("click", "#SaveTestingReportData", function (e) {
          e.preventDefault();

          var form = $('#addForm')[0];  // pure form element
          var formData = new FormData(form); // FormData object for file uploads

          // Validation (agar aapko client side pe check karna ho to)
          var testing_allotments_id = $('#testing_allotments_id').val();
          if (!testing_allotments_id) {
              Swal.fire('Error', 'Project ID missing!', 'error');
              return;
          }

          $.ajax({
              url: "<?= base_url('Fieldtest/saveTestingReport') ?>", // <-- aap apna controller/method set karo
              type: "POST",
              data: formData,
              contentType: false,  // file upload ke liye required
              processData: false,  // file upload ke liye required
              dataType: "json",
              beforeSend: function () {
                  $("#SaveTestingReportData").prop("disabled", true).text("Saving...");
              },
              success: function (response) {
                  if (response.status == '1') {
                      $('#addModal').modal('hide');
                      $('#addForm')[0].reset();
                      Swal.fire('Success', 'Report saved successfully!', 'success');
                      setTimeout(function () {
                          location.reload();
                      }, 1000);
                  } else {
                      Swal.fire('Error', response.message || 'Something went wrong!', 'error');
                  }
              },
              error: function (xhr, status, error) {
                  Swal.fire('Error', 'AJAX error: ' + error, 'error');
              },
              complete: function () {
                  $("#SaveTestingReportData").prop("disabled", false).text("Submit Report");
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

    });



  </script>
