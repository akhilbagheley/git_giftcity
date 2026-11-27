<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Projct Bhoomipujan & Lokarpan</title>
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
          <h2>Bhoomipujan & Lokarpan List</h2>
          <div class="btn-toolbar">
             <?php if (userPermission('add_bhumipoojan')) { ?>
              <a href="<?= base_url('bhoomipoojanAndLokarpan/BhoomipoojanAndLokarpanAddEdit');?>" class="btn btn-info btn-sm">
                <i class="fa fa-plus"></i>
                <span class="btn-text">Add Bhoomipujan & Lokarpan</span>
              </a>
            <?php } ?>

          </div>
        </div>
      </div>
    </div>
   <div class="row">
    <!-- Bhoomipoojan Card -->
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-primary text-white">
               Bhoomipujan
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Pending -->
                    <div class="col-md-6">
                        <div class="card mb-2" style="background-color:#f8d7da;"> <!-- light red -->
                            <div class="card-body text-center">
                                <h6 class="text-danger">Pending</h6>
                                <p>
                                    <strong>
                                        <a href="javascript:void(0);" 
                                           class="viewEventDetail text-danger"
                                           data-type="bhoomi"
                                           data-status="pending">
                                           <?= $eventCounts->bhoomi_pending ?? 0 ?>
                                        </a>
                                    </strong>
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- Completed -->
                    <div class="col-md-6">
                        <div class="card mb-2" style="background-color:#d4edda;"> <!-- light green -->
                            <div class="card-body text-center">
                                <h6 class="text-success">Completed</h6>
                                <p>
                                    <strong>
                                        <a href="javascript:void(0);" 
                                           class="viewEventDetail text-success"
                                           data-type="bhoomi"
                                           data-status="completed">
                                           <?= $eventCounts->bhoomi_completed ?? 0 ?>
                                        </a>
                                    </strong>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lokarpan Card -->
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-info text-white">
               Lokarpan
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Pending -->
                    <div class="col-md-6">
                        <div class="card mb-2" style="background-color:#f8d7da;"> <!-- light red -->
                            <div class="card-body text-center">
                                <h6 class="text-danger">Pending</h6>
                                <p>
                                    <strong>
                                        <a href="javascript:void(0);" 
                                           class="viewEventDetail text-danger"
                                           data-type="lokarpan"
                                           data-status="pending">
                                           <?= $eventCounts->lokarpan_pending ?? 0 ?>
                                        </a>
                                    </strong>
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- Completed -->
                    <div class="col-md-6">
                        <div class="card mb-2" style="background-color:#d4edda;"> <!-- light green -->
                            <div class="card-body text-center">
                                <h6 class="text-success">Completed</h6>
                                <p>
                                    <strong>
                                        <a href="javascript:void(0);" 
                                           class="viewEventDetail text-success"
                                           data-type="lokarpan"
                                           data-status="completed">
                                           <?= $eventCounts->lokarpan_completed ?? 0 ?>
                                        </a>
                                    </strong>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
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
    <!-- MODAL: -->
     <div id="photosModal" class="modal simastha-modal fade" tabindex="-1" role="dialog" aria-labelledby="photosModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document"><!-- modal-xl for extra large -->
        <div class="modal-content">
           <div class="modal-header bg-primary text-white">
            <h5 class="modal-title" id="addModalLabel">Bhoomipujan & Lokarpan Photos</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true" style="color:#fff;">&times;</span>
            </button>
          </div>
          <div class="modal-body" id="modalPhotosContent" style="text-align:center;">
            <!-- Photos will be injected here -->
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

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
  <script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
  <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>

  <script>
    $(document).ready(function() {
      // Call on page load or button click, depending on your need
      BhoomipoojanAndLokarpanList();

      function BhoomipoojanAndLokarpanList() {
        $('#page-loader').fadeIn(); // Show loader

        $.ajax({
          url: "<?= base_url('BhoomipoojanAndLokarpan/BhoomipoojanAndLokarpanList') ?>",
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
         $(document).on('click', '.viewPhotosBtn', function(e) {
            var recordId = $(this).data('id');

            $.ajax({
              url: '<?= base_url("BhoomipoojanAndLokarpan/getPhotosByRecordId") ?>',
              method: 'POST',
              data: { id: recordId },
              dataType: 'json',
              success: function(response) {
                if(response.status === 'success') {
                  var htmlContent = '';
                  if(response.photos.length === 0) {
                    htmlContent = '<p>No photos available</p>';
                  } else {
                    response.photos.forEach(function(photo) {
                      var url = '<?= base_url("uploads/project_document/") ?>' + photo.photo;
                      htmlContent += '<img src="' + url + '" style="max-width:150px; margin:5px;" class="img-thumbnail">';
                    });
                  }
                  $('#modalPhotosContent').html(htmlContent);
                } else {
                  $('#modalPhotosContent').html('<p>Error loading photos</p>');
                }
              },
              error: function() {
                $('#modalPhotosContent').html('<p>AJAX error</p>');
              }
            });
          });

          $('#photosModal').on('hidden.bs.modal', function () {
            $('#modalPhotosContent').html('');
          });


    $(document).on('click', '.delete-bhomipoojan', function(e) {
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
            url: "<?= base_url('BhoomipoojanAndLokarpan/BhoomipoojanAndLokarpandelete/') ?>" + id,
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


  $(document).on("click", ".viewEventDetail", function () {
    let type = $(this).data("type");      // bhoomi / lokarpan
    let status = $(this).data("status");  // pending / completed

    // Modal header change
    let typeLabel = (type === "bhoomi") ? "Bhoomipujan" : "Lokarpan";
    let statusLabel = (status === "pending") ? "Pending" : "Completed";
    $("#addModalLabel").text(typeLabel + " - " + statusLabel + " Records");
    // Show modal
    $("#photosModal").modal("show");
    // AJAX request
    $.ajax({
        url: "<?= base_url('BhoomipoojanAndLokarpan/GetEventDetails') ?>",
        type: "POST",
        data: { type: type, status: status },
        success: function (response) {
          // Destroy any existing DataTable
          if ($.fn.DataTable.isDataTable('#modalEventTable')) {
              $('#popupTable').DataTable().destroy();
          }
            $("#modalPhotosContent").html(response);

            $('#popupTable').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    {
                        extend: 'excelHtml5',
                        title: typeLabel + '-' + statusLabel + '-Records'
                    }
                ],
                responsive: true
            });
        },
       
    });
});

  </script>


</body>

</html>