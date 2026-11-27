<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Projct Inspection Order Relase  </title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
          <h2>Order Relase Module </h2> 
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

  <!-- Modal -->
<div class="modal fade" id="pdfPreviewModal" tabindex="-1" aria-labelledby="pdfPreviewLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" style="max-width: 90vw;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="pdfPreviewLabel">Order Release PDF Preview</h5>
        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body 1">
        <iframe id="pdfPreviewFrame" src="" style="width: 100%; height: 80vh;" frameborder="0"></iframe>
      </div>
      <div class="modal-footer">
        <button type="button" id="confirmReleaseBtn" class="btn btn-success">Confirm & Release</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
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
  <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>

  <script>
    $(document).ready(function() {
      // Call on page load or button click, depending on your need
      orderRelaseList();

      function orderRelaseList() {
        $('#page-loader').fadeIn(); // Show loader

        $.ajax({
          url: "<?= base_url('ProjectInspection/orderRelaseList') ?>",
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
 
 
 // Handle "Release Now" click
$(document).on('click', '.release-now-link', function () {
    let transaction_id = $(this).data('transaction-id');

    $.ajax({
        url: "<?= base_url('ProjectInspection/previewReleasePDF') ?>", 
        method: "POST",
        data: {
            transaction_id: transaction_id,
            '<?= $this->security->get_csrf_token_name(); ?>': "<?= $this->security->get_csrf_hash(); ?>"
        },
        success: function (response) {
            let res = JSON.parse(response);
            if (res.status === "success") {
                // Load PDF into modal iframe
                $('#pdfPreviewFrame').attr('src', res.pdf_url);
                $('#pdfPreviewModal').modal('show');

                // Store transaction_id in Confirm button
                $('#confirmReleaseBtn').data('transaction_id', transaction_id);
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: res.message || 'Unable to load PDF.' });
            }
        },
        error: function () {
            Swal.fire({ icon: 'error', title: 'Server Error', text: 'Error while sending request.' });
        }
    });
});


$(document).on('click', '#confirmReleaseBtn', function() {
    let transaction_id = $(this).data('transaction_id');
    if (!transaction_id) {
        Swal.fire({icon: 'error', title: 'Error', text: 'Transaction ID missing!'});
        return;
    }

    // Make AJAX to update status and force PDF download
    $.ajax({
        url: "<?= base_url('ProjectInspection/confirmRelease') ?>",
        method: "POST",
        data: {
            transaction_id: transaction_id,
            '<?= $this->security->get_csrf_token_name(); ?>': "<?= $this->security->get_csrf_hash(); ?>"
        },
        success: function(response) {
            let res = JSON.parse(response);
            if (res.status === "success") {
                $('#pdfPreviewModal').modal('hide');
                Swal.fire({
                    icon: 'success',
                    title: 'Released!',
                    text: 'Order has been confirmed and released.',
                    timer: 2000,
                    showConfirmButton: false
                });

                // Trigger PDF download
                window.open(res.pdf_url, '_blank');

                // Reload page or refresh table
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                Swal.fire({icon: 'error', title: 'Error', text: 'Unable to confirm release.'});
            }
        },
        error: function() {
            Swal.fire({icon: 'error', title: 'Server Error', text: 'Error while sending request.'});
        }
    });
});

</script>



</body>

</html>