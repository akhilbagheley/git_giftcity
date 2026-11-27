<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Project Inspection Module</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/public/css/newDash.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/public/css/dashboard-new.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/public/css/project.css'); ?>" />
  <!-- DataTables CSS -->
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
          <h2>Submit Inspection Report</h2>
          <div class="btn-toolbar">
            <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addModal" id="addform">
              <i class="fa fa-clipboard-check"></i>
              <span class="btn-text">Submit Inspection Report</span>
            </button>

          </div>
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
            <div class="table-responsive table-grid-view mobile-table-view" id="ajaxDataTableRecord">

            </div>

          </div>

        </div>
      </div>
    </div>
  </main>


  <!-- MODAL: Add Ispection Report -->


<!-- Modal -->
<div class="modal simastha-modal fade" id="addModal" tabindex="-1" role="dialog"
  aria-labelledby="addModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addModalLabel">Add Inspection Report</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <!-- ✅ Dynamic form load here -->
      <div class="modal-body" id="ajaxFormContainer">
        <div class="text-center py-4 text-muted">Loading form...</div>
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
  <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>



  <script>
    $(document).ready(function() {
      var dropdownConfigs = {
                '#ispection_allocated_id': 'Select Project', 
            };
            $.each(dropdownConfigs, function(id, placeholder) {
                $(id).multiselect({
                    includeSelectAllOption: true,
                    enableFiltering: true,
                    buttonWidth: "100%",
                    nonSelectedText: placeholder,
                    enableCaseInsensitiveFiltering: true,
                });
            });
      //  var widths = ['60px', '350px', '80px', '100px', '100px', '250px', '50px'];
      var lightbox = GLightbox({
        selector: '.glightbox'
      });


      projectAllotmentList();
      function projectAllotmentList() {
        $('#page-loader').fadeIn();
        $.ajax({
          url: "<?= base_url('ProjectInspection/projectAssignedInspectionList') ?>",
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

            $('#tableFirst').DataTable({
              paging: true,
              searching: true,
              ordering: true,
              lengthChange: true,
              pageLength: 25,
              dom: 'Bfrtip',
              buttons: [{
                extend: 'excelHtml5',
                text: 'Export to Excel',
                titleAttr: 'Export table data to Excel',
                className: 'btn btn-success btn-sm'
              }],
              drawCallback: function(settings) {
                lightbox.reload();
              }
              //     ,
              //     initComplete: function() {
              //      $('#tableFirst thead th').each(function(index) {
              //          $(this).css('width', widths[index]);
              //      });
              //  }
            });

            $('#page-loader').fadeOut('slow');
          },
          error: function(xhr, status, error) {
            console.log("Error: ", error);
            $('#ajaxDataTableRecord').html("<div class='alert alert-danger'>Unable to load data.</div>");
            $('#page-loader').fadeOut('slow');
          }
        });
      }

      // Handle click event to view photos
      $(document).on('click', '.view-photos', function() {
        let photos = $(this).data('photos'); // JSON array of URLs
        let html = '';

        if (photos && photos.length > 0) {
          photos.forEach(function(url) {
            html += `
                    <li class="list-inline-item">
                        <a href="${url}" class="glightbox" data-gallery="gallery1">
                            <img src="${url}" class="img-fluid" alt="photo" />
                        </a>
                    </li>`;
          });
        } else {
          html = `<li><p>No photos available.</p></li>`;
        }

        // Set the content and show the modal
        $("#photoContainer").html(html);
        $("#photoModal").modal('show');

        // Reload GLightbox after images are in the DOM
        setTimeout(function() {
          lightbox.reload();
        }, 100); // Slight delay to ensure DOM is updated
      });
    });

      $(document).on('click', '#addform', function (e) {
        e.preventDefault();

        // Optional: show loader before content
        $('#ajaxFormContainer').html('<div class="text-center py-4 text-muted">Loading form...</div>');
        $('#addModalLabel').text('Add Inspection Report');
        $('#addModal').modal('show');

        $.ajax({
          url: "<?= base_url('ProjectInspection/loadInspectionForm'); ?>", // controller URL
          type: "POST",
           data: { actionType: 'add'},

          success: function (response) {
            $('#ajaxFormContainer').html(response); // inject full form

                    // Destroy previous multiselect instance if exists
            if ($("#ispection_allocated_id").data('multiselect')) {
                $("#ispection_allocated_id").multiselect('destroy');
            }

            // Reinitialize WITH your same config
            $("#ispection_allocated_id").multiselect({
                includeSelectAllOption: true,
                enableFiltering: true,
                buttonWidth: "100%",
                nonSelectedText: "Select Project",
                enableCaseInsensitiveFiltering: true
            });
          },
          error: function () {
            $('#ajaxFormContainer').html('<div class="alert alert-danger text-center">Failed to load form. Please try again.</div>');
          }
        });
      });
 
$(document).ready(function() {
  $("#resetFormBtn").on("click", function () {
    $("form")[0].reset();              // Reset all form fields
    $("form").trigger("reset");        // Trigger reset event if needed

    // Reset multiselect also
  //  $('#ispection_allocated_id').multiselect('reset');
});
    $(document).on('change', '#ispection_allocated_id', function () {
        var current_inspection_id = $(this).val();
        var startDate = $(this).find(':selected').data('startdate');
        var projectId = $(this).find(':selected').data('projectid');

        if (projectId !== "") {
            $.ajax({
                url: "<?= base_url('ProjectInspection/getInspectionSubmitData'); ?>",
                type: "POST",
                data: { project_id: projectId, start_date: startDate },
                dataType: "json",
                success: function(response) {
                    var tbody = $("#inspectionDataTable tbody");
                    tbody.empty();

                    if (response.status == "success" && response.data.length > 0) {
                        $("#inspectionDataTable").show();

                        $.each(response.data, function(index, item) {
                            var reportLink = item.report_file 
                                ? '<a href="<?= base_url('uploads/inspection_document/'); ?>' + item.report_file + '" target="_blank">View Report</a>'
                                : 'No File';
                            var status = item.inspection_status == 1 ? " Completed" : " Pending";
                            
                             var button = '<button class="btn btn-sm btn-primary submitIspectionSameAs" ' +
                                            'data-prefered-inspection-id="' + item.inspection_allotments_id + '" ' +
                                            'data-current-inspection-id="' + current_inspection_id + '">' +
                                            'Submit Inspection Report Same As</button>';

                            var obsList = "-";
                                  if (item.observations && item.observations.length > 0) {
                                      obsList = "<ul>";
                                      item.observations.forEach(function(text) {
                                          obsList += "<li>" + text + "</li>";
                                      });
                                      obsList += "</ul>";
                                  }
                            tbody.append(
                                "<tr>" +
                                  "<td>" + item.user_full_name + "</td>" +
                                  "<td>" + item.inspection_date + "</td>" +
                                  "<td>" + reportLink + "</td>" +
                                  "<td>" + (item.inspection_remark ?? '-') + "</td>" +
                                  "<td>" + obsList + "</td>" +  // 🔥 SHOW OBSERVATIONS HERE

                                  "<td>" + status + "</td>" +
                                  "<td>" + button + "</td>" +
                                "</tr>"
                            );
                        });
                    } else {
                        $("#inspectionDataTable").show();
                        tbody.append('<tr><td colspan="4" class="text-center text-danger">No completed inspections found.</td></tr>');
                    }
                },
                error: function() {
                    alert("Error fetching inspection data.");
                }
            });
        } else {
            $("#inspectionDataTable").hide();
        }
    });

    $(document).on('click', '#inspectionSubmit', function (e) {
    e.preventDefault();

        let ispection_allocated_id = $('#ispection_allocated_id').val();
        let inspection_date = $('#inspection_date').val();

        let reportFile = $('#report_file').val();
        let photos = $('#photos').val();

        let isEdit = $('#inspection_id').length > 0 ? true : false;



        if (!ispection_allocated_id) {
            Swal.fire('Error', 'Please select a Project', 'error');
            return;
        }

        if (!inspection_date) {
            Swal.fire('Error', 'Please select Inspection Date', 'error');
            return;
        }

       // Report File Validation (ONLY IN ADD MODE)
          if (!isEdit) {
              if (!reportFile) {
                  Swal.fire('Error', 'Please upload the Report file', 'error');
                  return;
              }

              let reportExt = reportFile.split('.').pop().toLowerCase();
              if ($.inArray(reportExt, ['pdf','doc','docx']) == -1) {
                  Swal.fire('Error', 'Report file must be PDF or DOC/DOCX', 'error');
                  return;
              }
          }

          // Photos Validation (ONLY IN ADD MODE)
          if (!isEdit) {
              if (!photos) {
                  Swal.fire('Error', 'Please upload at least one Photo', 'error');
                  return;
              }

              let validImageExt = ['jpg','jpeg','png','gif'];
              let invalidFiles = [];
              $.each($('#photos')[0].files, function(i, file){
                  let ext = file.name.split('.').pop().toLowerCase();
                  if($.inArray(ext, validImageExt) == -1){
                      invalidFiles.push(file.name);
                  }
              });

              if(invalidFiles.length > 0){
                  Swal.fire('Error', 'Invalid image files: ' + invalidFiles.join(', '), 'error');
                  return;
              }
          }



        // --- Mandatory 5 Observations Validation ---
        let commentFields = $("textarea[name='comments[]']");
        let mandatoryError = false;

        // Check first 5 observations
        commentFields.slice(0, 5).each(function(index) {
            if ($(this).val().trim() === "") {
                mandatoryError = true;
            }
        });

        if (mandatoryError) {
            Swal.fire('Error', 'Please fill at least the first 5 Observation fields', 'error');
            return;
        }

    var form = $('#inspectionForm')[0]; 
    var formData = new FormData(form); 
    $('#page-loader').fadeIn(); // Show loader
      $.ajax({
        url: '<?= base_url("projectInspection/saveInspectionReportAjax") ?>',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(res) {
          if(res.status == 'success') {
            
            Swal.fire('Success', res.message, 'success');
            $('#page-loader').fadeOut('slow'); // Show loader
            $('#addModal').modal('hide');
            $('#inspectionForm')[0].reset();
              setTimeout(function() {
                  location.reload();  // 1 second baad page reload
                }, 1000);  // 1000 milliseconds = 1 second
          } else {
            Swal.fire('Error', res.message || 'Failed to save', 'error');
          }
        },
        error: function(xhr, status, error) {
          Swal.fire('Error', 'AJAX error: ' + error, 'error');
        }
      });
    });
  });

  $(document).on('click', '.edit-inspection', function () {

  var inspection_report_id = $(this).data('inspection_report_id');
  var inspection_allotments_id = $(this).data('inspection_allotments_id');
  var date = $(this).data('date');
  var remark = $(this).data('remark');
  var status = $(this).data('status');

  $('#ajaxFormContainer').html('<div class="text-center py-4 text-muted">Loading form...</div>');

  $.ajax({
    url: "<?= base_url('ProjectInspection/loadInspectionForm'); ?>",
    type: "POST",
    data: { actionType: 'edit', inspection_report_id: inspection_report_id },

    success: function (response) {

      // Inject FORM
      $('#ajaxFormContainer').html(response);

      // NOW set values here (after form is loaded!)
      $('#ispection_allocated_id').val(inspection_allotments_id);
      $('#inspection_date').val(date);
      $('#inspection_remark').val(remark);
      $('#inspection_status').val(status);

      // Hidden Input
      if ($('#inspection_id').length === 0) {
        $('#inspectionForm').append('<input type="hidden" name="inspection_id" id="inspection_id">');
      }
      $('#inspection_id').val(inspection_report_id);

      // Change modal labels
      $('#addModalLabel').text('Edit Inspection Report');
      $('#inspectionSubmit').text('Update Inspection Report');

      // Open modal
      $('#addModal').modal('show');
    },

    error: function () {
      $('#ajaxFormContainer').html('<div class="alert alert-danger text-center">Failed to load form. Please try again.</div>');
    }
  });

});


$('#addModal').on('hidden.bs.modal', function () {
  $('#inspectionForm')[0].reset();
  $('#inspection_id').remove(); // Remove hidden field
  $('#addModalLabel').text('Add Inspection Report');
  $('#inspectionSubmit').text('Add Inspection Report');
});


$(document).on('click', '.delete-inspection', function () {
    var id = $(this).data('id');
    if (confirm("Are you sure you want to delete this inspection?")) {
        $.ajax({
            url: '<?= base_url("ProjectInspection/deleteInspectionReport") ?>',
            type: 'POST',
            data: {
                id: id,
                '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>'
            },
            dataType: 'json',
            success: function (response) {
                if (response.status === 'success') {
                    alert('Inspection deleted successfully!');
                    location.reload(); // Or remove row from DOM
                } else {
                    alert('Failed to delete inspection.');
                }
            },
            error: function () {
                alert('An error occurred. Please try again.');
            }
        });
    }
});



$(document).on('click', '.submitIspectionSameAs', function() {
    var preferedInspectionId = $(this).data('prefered-inspection-id');
    var currentInspectionId = $(this).data('current-inspection-id');
      $('#page-loader').fadeIn(); // Show loader
    if(confirm("Are you sure you want to copy this inspection data?")) {
        $.ajax({
            url: "<?= base_url('ProjectInspection/copyInspectionReportData'); ?>",
            type: "POST",
            data: {
                prefered_inspection_id: preferedInspectionId,
                current_inspection_id: currentInspectionId
            },
            dataType: "json",
            beforeSend: function() {
                $('.submitIspectionSameAs').prop('disabled', true).text('Processing...');
            },
            success: function(response) {
                 $('#page-loader').fadeOut(); // Show loader
                $('.submitIspectionSameAs').prop('disabled', false).text('Submit Inspection Report Same As');
                if (response.status === "success") {
                    alert("Inspection data copied successfully!");
                } else {
                    alert(response.message || "Failed to copy inspection data.");
                }

                 setTimeout(function() {
                        window.location.reload();
                    }, 1000);

            },
            error: function() {
                $('.submitIspectionSameAs').prop('disabled', false).text('Submit Inspection Report Same As');
                alert("Server error! Please try again.");
            }
        });
    }
});

// $(document).on("click", "#addMoreComment", function () {
//     let html = `
//         <div class="comment-box mb-2">
//             <textarea class="form-control" name="comments[]" rows="1" placeholder="Enter comment"></textarea>
//              <button type="button" class="btn btn-danger btn-sm removeComment">X</button>
//         </div>`;
//     $("#commentWrapper").append(html);
// });

$(document).on("click", "#addMoreComment", function () {
    // 1. Pehle se table mein kitne rows hain wo count karo
    let index = $("#commentWrapper tbody tr").length;
    let sNo = index + 1; // Agla serial number

    // 2. Naya Table Row (TR) design
    let html = `
        <tr>
            <!-- Serial Number & Empty Hidden ID -->
            <td>
                <span class="fw-bold row-sno">${sNo}</span>
                <input type="hidden" name="obs_id[]" value="">
            </td>

            <!-- Critical Radio Buttons with Dynamic Index -->
            <td>
                <div class="d-flex align-items-center gap-3">
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="radio" 
                               name="critical_observation[${index}]" 
                               id="crit_yes_dynamic_${sNo}" 
                               value="1">
                        <label class="form-check-label text-success fw-semibold" for="crit_yes_dynamic_${sNo}">Yes</label>
                    </div>
                    
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="radio" 
                               name="critical_observation[${index}]" 
                               id="crit_no_dynamic_${sNo}" 
                               value="0" checked>
                        <label class="form-check-label text-danger fw-semibold" for="crit_no_dynamic_${sNo}">No</label>
                    </div>
                </div>
            </td>

            <!-- Comment Textarea and Remove Button side-by-side -->
            <td>
                <div class="d-flex gap-2">
                    <textarea class="form-control" name="comments[]" rows="1" placeholder="Enter comment" required></textarea>
                   
                </div>
            </td>
        </tr>`;

    // 3. Table ke tbody ke andar append karo
    $("#commentWrapper tbody").append(html);
});

// Remove Specific Comment
$(document).on("click", ".removeComment", function () {
    $(this).closest(".comment-box").remove();
});


</script>




</body>

</html>