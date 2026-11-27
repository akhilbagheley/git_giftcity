<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>PMU/Officers Inspection</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- DataTables CSS -->
  <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/glightbox.min.css'); ?>" rel="stylesheet" />
  <?php $this->load->view('common/dashhead'); ?>
</head>

<body>
  <?php $this->load->view('common/dashheader'); ?>
  <main>
    <div class="page-header-view py-2 mb-3">
      <div class="container-fluid">
        <div class="page-top-title page-header m-0">
          <h2>PMU/Officers Inspection</h2>
          <?php $hasPermission = userPermission('add_scn');
          //  if ($hasPermission) {
          ?>
          <div class="btn-toolbar">
            <a href="<?= base_url('AgencyOfficersInspection/addnewinspection'); ?>" class="btn btn-info btn-sm" data-bs-toggle="modal">
              <i class="fa fa-plus"></i> <span class="btn-text">Add New PMU/Officers Inspection</span>
            </a>
          </div>
          <?php // } 
          ?>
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


  <!--  Modal -->
  <div class="modal fade simastha-modal" id="commonModal" data-backdrop="static" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="commonModalTitle">Inspection Photos</h5>
          <button type="button" class="close" data-dismiss="modal">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body text-center">
          <div id="commonModalBody"> </div>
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
  <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>
  <script>
    $(document).ready(function() { 
      socausenoticelist();

      var lightbox; 
      $('#commonModal').on('shown.bs.modal', function() {
        if (lightbox) {
          lightbox.destroy();
        }

        lightbox = GLightbox({
          selector: '#commonModal .glightbox'
        });
      });



      function socausenoticelist() {
        $('#page-loader').fadeIn(); // Show loader

        $.ajax({
          url: "<?= base_url('AgencyOfficersInspection/socausenoticelist') ?>",
          type: "POST",
          data: {
            department_id: '',  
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


            $('#page-loader').fadeOut('slow');
          },
          error: function() {
            $('#ajaxDataTableRecord').html("<div class='alert alert-danger'>Unable to load data.</div>");
            $('#page-loader').fadeOut('slow');
          }

        });
      }
    });


    $(document).on('click', '.view-photos', function() {
      let inspectionId = $(this).data('id');
      let title = $(this).data('title') || 'Inspection Photos';

      // Reset old content (important for reuse)
      $("#commonModalBody").html('<li>Loading...</li>');
      $("#commonModalTitle").text(title);
      $("#commonModal").modal('show');

      $.ajax({
        url: "<?= base_url('AgencyOfficersInspection/getAgencyOfficerInspectionPhotos') ?>",
        type: "POST",
        data: {
          id: inspectionId,
          <?= $this->security->get_csrf_token_name() ?>: "<?= $this->security->get_csrf_hash() ?>"
        },
        success: function(html) {
          $("#commonModalBody").html(html);

          // Re-bind GLightbox after AJAX content is injected
          if (lightbox) {
            lightbox.reload();
          } else {
            lightbox = GLightbox({
              selector: '#commonModal .glightbox'
            });
          }
        }
      });
    });

   
    $(document).on('click', '.view-observation', function() {
      let inspectionId = $(this).data('id');
      let title = $(this).data('title') || 'Inspection Observation';

      $('#commonModalTitle').text(title);
      $('#commonModalBody').html('Loading...');
      $('#commonModal').modal('show');

      $.ajax({
        url: "<?= base_url('AgencyOfficersInspection/getInspectionObservation') ?>",
        type: "POST",
        data: {
          inspection_id: inspectionId,
          <?= $this->security->get_csrf_token_name() ?>: "<?= $this->security->get_csrf_hash() ?>"
        },
        success: function(html) {
          $('#commonModalBody').html(html);
        },
        error: function() {
          $('#commonModalBody').html('<p class="text-danger">Unable to load observation.</p>');
        }
      });
    });
   
 $(document).on('click', '.delete-inspection', function () {
    var id = $(this).data('id');

    Swal.fire({
        title: 'Are you sure?',
        text: 'Do you really want to delete this inspection?',
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {
          alert(result.value);
        if (result.value) {
            $.ajax({
                url: '<?= base_url("AgencyOfficersInspection/deleteInspectionReport") ?>',
                type: 'POST',
                data: {
                    id: id,
                    '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>'
                },
                dataType: 'json',
                success: function (response) {
                    if (response.status === 'success') {
                        Swal.fire(
                            'Success',
                            'Inspection deleted successfully!',
                            'success'
                        );

                        setTimeout(function () {
                            location.reload();
                        }, 1200);

                    } else {
                        Swal.fire(
                            'Error',
                            'Failed to delete inspection.',
                            'error'
                        );
                    }
                },
                error: function () {
                    Swal.fire(
                        'Error',
                        'Something went wrong. Please try again.',
                        'error'
                    );
                }
            });
        }
    });
});

 </script>


</body>

</html>