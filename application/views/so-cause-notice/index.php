<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Show Cause Notice</title>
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
          <h2>Show Cause Notice</h2>
          <?php $hasPermission = userPermission('add_scn');
          if ($hasPermission) {
          ?>
            <div class="btn-toolbar">
              <a href="<?= base_url('SoCauseNotice/addnewsocausenoticelist'); ?>" class="btn btn-info btn-sm" data-bs-toggle="modal">
                <i class="fa fa-plus"></i> <span class="btn-text">Add New Show Cause Notice</span>
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>
    <?php if (!empty($this->session->flashdata('message'))) { ?>
      <div class="alert alert-primary alert-dismissable" role="alert">
        <?php echo $this->session->flashdata('message');
        unset($_SESSION['message']); ?>
      </div>
    <?php  } ?>
    <div class="show-cause-notice-page" id="ajaxDataTableRecord"> </div>
    <!-- MODAL: Add Allotment -->
  </main>

  <div class="modal simastha-modal fade" aria-modal="true" role="dialog" id="AddScnresponseModal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">SCN Response</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div> 
          <div class="modal-body">
<form id="responseForm" method="post" enctype="multipart/form-data">
          <input type="hidden" name="scn_id" id="scn_response_id">
            <!-- Row 1: Project -->
            <div class="row mb-2">
              <div class="col-md-1 font-weight-bold">Project:</div>
              <div class="col-md-10" id="m_project"></div>
            </div>

            <!-- Row 2: Officer + Allotment + Release -->
            <div class="row mb-2">
              <div class="col-md-1 font-weight-bold">Officer:</div>
              <div class="col-md-3" id="m_officer"></div>

              <div class="col-md-2 font-weight-bold">Allotment Date:</div>
              <div class="col-md-2" id="m_dates"></div>

              <div class="col-md-2 font-weight-bold">SCN Release Date:</div>
              <div class="col-md-2" id="m_release"></div>
            </div>


            <!-- Row 3: Subject -->
            <div class="row mb-2">
              <div class="col-md-1 font-weight-bold">Subject:</div>
              <div class="col-md-10" id="m_subject"></div>
            </div>

            <!-- Row 4: Remark -->
            <div class="row mb-2">
              <div class="col-md-1 font-weight-bold">Remark:</div>
              <div class="col-md-10" id="m_remark"></div>
            </div>

            <hr>

            <h5>Submit Response</h5>

            <div class="row">
              <div class="form-group col-md-6">
                <label class="required">Response Date</label>
                <input type="date" name="scn_response_date" id="scn_response_date" class="form-control">
              </div>

              <div class="form-group col-md-6">
                <label class="required">Response Document</label>
                <input type="file" name="scn_response_document" id="scn_response_document" class="form-control">
                <div id="existing_response_file" class="mt-2"></div> <!-- placeholder for file link -->
              </div>
            </div>



            <div class="form-group">
              <label class="required">Response Remark</label>
              <textarea name="scn_response_remark" id="scn_response_remark" class="form-control"></textarea>
            </div>
            <div class="btn-toolbar justify-content-end">
              <button type="button" id="AddResponse" class="btn btn-success">Save Response</button>
            </div>
              </form>
          </div> 
      </div>
    </div>
  </div>


  <div class="modal simastha-modal fade" aria-modal="true" role="dialog" id="ScnCloserModal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">SCN Closer</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div> 
          <div class="modal-body">
            <div id="ajaxScnCloserForm"></div>

          </div> 
      </div>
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
  <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
  <script>
    $(document).ready(function() {
      // Call on page load or button click, depending on your need
      socausenoticelist();

      function socausenoticelist() {
        $('#page-loader').fadeIn(); // Show loader

        $.ajax({
          url: "<?= base_url('SoCauseNotice/socausenoticelist') ?>",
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

            var dt = $('#tableFirst').DataTable({
              paging: true,
              searching: true,
              ordering: true,
              lengthChange: true,
              pageLength: 25,

              scrollX: true,
              scrollCollapse: true,

              fixedColumns: {
                leftColumns: 3
              },
              autoWidth: false, // IMPORTANT: prevents auto-resizing
              tableLayout: "fixed",

              columnDefs: [

                {
                  width: "60px",
                  targets: 0
                }, // Sr No
                {
                  width: "300px",
                  targets: 1
                }, // Project
                {
                  width: "200px",
                  targets: 2
                }, // SCN Category
                {
                  width: "150px",
                  targets: 3
                }, // Inspection Date
                {
                  width: "150px",
                  targets: 4
                }, // SCN Release Date
                {
                  width: "250px",
                  targets: 5
                }, // Subject
                {
                  width: "250px",
                  targets: 6
                }, // SCN Remark
                {
                  width: "120px",
                  targets: 7
                }, // SCN Document
                {
                  width: "150px",
                  targets: 8
                }, // SCN Response Date
                {
                  width: "150px",
                  targets: 9
                }, // SCN Response Document
                {
                  width: "260px",
                  targets: 10
                }, // SCN Response Remark
                {
                  width: "120px",
                  targets: 11
                }, // SCN Response By
                 {
                  width: "150px",
                  targets: 12
                }, // SCN Closed Date
                {
                  width: "150px",
                  targets: 13
                }, // SCN Closed Document
                {
                  width: "260px",
                  targets: 14
                }, // SCN Closed Remark
                {
                  width: "120px",
                  targets: 15
                }, // SCN Closed By
                {
                  width: "90px",
                  targets: 16
                }, // Response Status
                {
                  width: "80px",
                  targets: 17
                } // Action
              ],

              dom: 'Bfrtip',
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

            $('#page-loader').fadeOut('slow');
          },
          error: function() {
            $('#ajaxDataTableRecord').html("<div class='alert alert-danger'>Unable to load data.</div>");
            $('#page-loader').fadeOut('slow');
          }

        });
      }
    });


     $(document).on("click", ".scn-closer-btn", function() {

     var scnResponseId = $(this).data("id");
       $('#page-loader').fadeIn('slow'); // Hide loader after success
      $.ajax({
        url: '<?= base_url("SoCauseNotice/scncloserform"); ?>',
        type: 'POST',
        data: {scn_id :scnResponseId },
       
        success: function(response) {
          $('#page-loader').fadeOut('slow'); // Hide loader after success
          $('#ajaxScnCloserForm').html(response);

           $("#ScnCloserModal").modal("show");
        },
        error: function() {
          Swal.fire('Error', 'Something went wrong!', 'error');
        }
      });

    });


    $(document).on("click", ".add-response-btn", function() {

      $("#scn_response_id").val($(this).data("id"));
      $("#m_project").text($(this).data("project"));
      $("#m_officer").text($(this).data("officer") + ", " + $(this).data("designation"));
      $("#m_dates").text($(this).data("start") + " - " + $(this).data("end"));
      $("#m_release").text($(this).data("release"));
      $("#m_subject").text($(this).data("subject"));
      $("#m_remark").text($(this).data("remark"));
      $("#scn_response_date").val($(this).data("scn_response_date"));
      $("#scn_response_remark").text($(this).data("scn_response_remark"));

      // Fixed if statement
      if ($(this).data("scn_response_document")) {
        let fileHtml = `<p>Existing File: <a href="${$(this).data("scn_response_document")}" target="_blank">View Document</a></p>`;
        $("#existing_response_file").html(fileHtml);
      } else {
        $("#existing_response_file").html(""); // Clear if no file
      }

      $("#AddScnresponseModal").modal("show");
    });






    $(document).on("click", "#AddResponse", function() {
      var form = $('#responseForm')[0]; // real form element
      var formData = new FormData(form); // for file upload

      // Basic validation
      var responseDate = form.scn_response_date.value;
      var responseRemark = form.scn_response_remark.value;

      if (!responseDate) {
        Swal.fire('Warning', 'Please select Response Date', 'warning');
        return false;
      }
      if (!responseRemark) {
        Swal.fire('Warning', 'Please enter Response Remark', 'warning');
        return false;
      }
      $('#page-loader').fadeIn('slow'); // Hide loader after success
      $.ajax({
        url: '<?= base_url("SoCauseNotice/UpdateScnResponse"); ?>',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        dataType: 'json',
        success: function(response) {
          $('#page-loader').fadeOut('slow'); // Hide loader after success
          if (response.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Updated!',
                text: response.message
              })
              .then(() => {
                $('#AddScnresponseModal').modal('hide');
                location.reload(); // reload page or update table
              });
          } else {
            Swal.fire('Error', response.message, 'error');
          }
        },
        error: function() {
          Swal.fire('Error', 'Something went wrong!', 'error');
        }
      });

    });


    $(document).on("click", "#CloaseResponse", function() {
      var form = $('#SCNCloserForm')[0]; // real form element
      var formData = new FormData(form); // for file upload

      // Basic validation
      var closed_date = form.closed_date.value;
      var closed_by = form.closed_by.value;

      if (!closed_date) {
        Swal.fire('Warning', 'Please select Close Date', 'warning');
        return false;
      }
      if (!closed_by) {
        Swal.fire('Warning', 'Please enter Closed By', 'warning');
        return false;
      }
      $('#page-loader').fadeIn('slow'); // Hide loader after success
      $.ajax({
        url: '<?= base_url("SoCauseNotice/ScnColserSave"); ?>',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        dataType: 'json',
        success: function(response) {
          $('#page-loader').fadeOut('slow'); // Hide loader after success
          if (response.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Updated!',
                text: response.message
              })
              .then(() => {
                $('#AddScnresponseModal').modal('hide');
                //location.reload(); // reload page or update table
              });
          } else {
            Swal.fire('Error', response.message, 'error');
          }
        },
        error: function() {
          Swal.fire('Error', 'Something went wrong!', 'error');
        }
      });

    });
  </script>


</body>

</html>