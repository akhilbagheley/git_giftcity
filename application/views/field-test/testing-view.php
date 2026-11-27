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
   <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
  <?php $this->load->view('common/dashhead'); ?>
</head>

<body>
  <?php $this->load->view('common/dashheader'); ?> 
  <main>
    <div class="page-header-view py-2 mb-3">
      <div class="container-fluid">
        <div class="page-top-title page-header m-0">
          <h2> Projects for Testing List</h2>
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
   <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet-plugins/3.0.0/layer/vector/KML.js"></script>


  <script>
    $(document).ready(function() {
      // Call on page load or button click, depending on your need
      projectAllotmentList();

      var currentAllotmentId = ''; // global variable

                $(document).on('click', '.allotmentId', function() {
                    currentAllotmentId = $(this).attr('id'); 
                    projectAllotmentList(); 
                });

            function projectAllotmentList() {
                $('#page-loader').fadeIn(); // Show loader

                $.ajax({
                url: "<?= base_url('Fieldtest/testingviewList') ?>",
                type: "POST",
                dataType: 'json', // important!

                data: {
                    allotment_id: currentAllotmentId, //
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
                    $('#ajaxDataTableRecord').html(response.viewHtml);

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

                    // Initialize map centered on Ujjain
                            // var map = L.map('map').setView([23.1793, 75.7849], 12); 
                            // L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            //     attribution: '&copy; OpenStreetMap contributors'
                            // }).addTo(map);

                        myMap(JSON.parse(response.kmlFiles))

                        
                        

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


function myMap(kmlArray = []) {
        var baseUrl = '<?=base_url()?>';
        var maptilerKey = "<?=MAPKEY_MAPTILER?>";
        if (window.map) {
            window.map.remove();
            window.map = null;
        }
        var container = L.DomUtil.get("googleMap");
        if (container != null) {
            container._leaflet_id = null;
        }
        // var map = L.map("googleMap").setView([23.1829, 75.7682], 12);
        var map = L.map("googleMap", {
            center: [23.1829, 75.7682], 
            zoom: 12,
            scrollWheelZoom: true,  
            dragging: true,
            doubleClickZoom: true,
            boxZoom: true,
            keyboard: true
        });
        L.tileLayer("https://api.maptiler.com/maps/hybrid/{z}/{x}/{y}.jpg?key=" + maptilerKey, {
          tileSize: 256,
          crossOrigin: true
        }).addTo(map);
        var allBounds = L.latLngBounds();
        var overlays = {};
        kmlArray.forEach(function(kmlData, i) {
          var url = baseUrl+'uploads/location_document/'+kmlData.location_data;
          var track = new L.KML(url, {async: true});
          track.on("loaded", function(e) {
            var kmlName = track.options.name || url.split('/').pop();
            overlays[kmlName] = track;
            map.removeControl(layerControl);
            track.eachLayer(function(layer) {
              // if (layer.feature && layer.feature.properties) {
                var name = kmlData.project_title;
                var popupContent = "<b><a  href='javascript:void(0);' onclick='getprojectListAjax("+kmlData.project_id+")'>" + name + "</a></b>";
                layer.bindPopup(popupContent);
                // layer.bindTooltip(name, {direction: "top"});
              // }
            });
          });
          map.addLayer(track);
        });
        var layerControl = L.control.layers(null, overlays, {collapsed: false}).addTo(map);
    }





$(document).on('click', '.view-testing-photos', function(){
    var reportId = $(this).data('testingallotmentsreportid');
    var modalBody = $('#photoModalBody');
    modalBody.html('<p>Loading photos...</p>');

    $.ajax({
        url: '<?= base_url("Fieldtest/getTestingPhotos") ?>',
        type: 'POST',
        data: { report_id: reportId },
        success: function(response) {
             $('#photoModalBody').html(response); // response is the HTML view
        },
        error: function(){
            modalBody.html('<p>Error loading photos.</p>');
        }
    });
});




  </script>


</body>

</html>