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
  <?php $this->load->view('common/dashhead'); ?>
    <link href="<?= base_url('new_assets/css/ion.rangeSlider.min.css'); ?>" rel="stylesheet" /> 
</head>

<body>
  <?php $this->load->view('common/dashheader'); ?>
  <main>
    <div class="page-header-view py-2 mb-3">
      <div class="container-fluid">
        <div class="page-top-title page-header m-0">
          <h2>Add Random Allotment Inspection</h2>
          <div class="btn-toolbar">
           <!-- <a class="btn btn-info btn-sm " href="<?= base_url('ProjectInspection/addRandomAllotment'); ?>">
              <i class="fa fa-plus"></i>Add Random Allotment
            </a>
             <button class="btn btn-info btn-sm " data-toggle="modal" data-target="#addModal">
              <i class="fa fa-plus"></i>Add Manual Allotment
            </button> -->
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
            <form method="post" action="" class="needs-validation form-layout" id="addForm" novalidate>
              <div class="row">

                <div class="col-lg-6 col-md-6 col-sm-12">
                  <div class="form-group">
                    <label for="district_id" class="form-label">District</label>
                    <div class="multiple-selection-dropdown"> <select class="form-control select2" id="district_id" name="district_id" required>
                      <option value="">Select District</option>
                      <?php foreach ($district_data as $districtData): ?>
                        <option value="<?= $districtData->id ?>"><?= htmlspecialchars($districtData->district_name) ?></option>
                      <?php endforeach; ?>
                    </select></div>
                   
                    <div class="invalid-feedback">Please select an officer.</div>
                  </div>
                </div>
               
                <div class="col-lg-6 col-md-6 col-sm-12">
                  <div class="form-group">
                    <label for="no_of_project_assign" class="form-label">Number of project Assign per user </label>
                     <div class="multiple-selection-dropdown"> <select class="form-control select2" id="no_of_project_assign" name="no_of_project_assign" required>
                      <option value="">Select Number</option>
                      <?php for ($i = 1; $i <= 10; $i++): ?>
                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                      <?php endfor; ?>
                    </select></div>
                    <div class="invalid-feedback">Please select a project.</div>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div class="form-group">
                    <label for="no_of_project_assign" class="form-label">Physical Progress Range</label>
                    <div class="range-slider-view">
                      <div class="range-input-slider">
                        <input type="text" id="physicalProgress" name="physicalProgress" />
                      </div>
                    </div>
                  </div>
                </div>
                 <div class="col-lg-12">
                  <div class="form-group">
                    <label for="user_id " class="form-label">Users</label>
                     <div class="multiple-selection-dropdown"> 
                      <select class="form-control select2" id="user_id" name="user_id[]" multiple="multiple" required>
                      <option value="">Select Users</option>

                    </select></div>
                    <div class="invalid-feedback">Please select an officer.</div>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div class="form-group  ">
                    <label for="project_id" class="form-label">Project</label>
                     <div class="multiple-selection-dropdown"> <select class="form-control" id="project_id" name="project_id[]" multiple="multiple" required>
                      <option value="">Select Project</option>

                    </select></div>
                    <div class="invalid-feedback">Please select a project.</div>
                  </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                  <div class="form-group ">
                    <label for="inspection_frequency" class="form-label">Inspection Frequency</label>
                     <div class="multiple-selection-dropdown"> <select class="form-control select2" id="inspection_frequency" name="inspection_frequency" required>
                      <option value="">Select Frequency</option>
                      <option value="1">Weekly</option>
                      <option value="2">fortnightly</option>
                      <option value="3">Monthly</option>
                      <option value="4">Quarterly</option>
                    </select></div>
                    <div class="invalid-feedback">Please select frequency.</div>
                  </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                  <div class="form-group ">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" required>
                    <div class="invalid-feedback">Please select start date.</div>
                  </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                  <div class="form-group ">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" required>
                    <div class="invalid-feedback">Please select end date.</div>
                  </div>
                </div>
                
              </div> <!-- form-row -->

              <div class="btn-toolbar justify-content-end">
                <button type="reset" class="btn btn-secondary">Cancel</button>
                <button type="button" id="SaveInspectionData" class="btn btn-primary">Save Allotment</button>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
    <!-- MODAL: Add Allotment -->
     <!-- Modal -->
    <div class="modal simastha-modal fade" id="confirmAllotmentModal" tabindex="-1" role="dialog" aria-labelledby="confirmAllotmentLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="confirmAllotmentLabel">Confirm Allotments</h5>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true" style="color:#fff;">&times;</span>
              </button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered" id="allotmentsTable">
          <thead>
            <tr>
              <th>Officer</th>
              <th>Project</th>
              <th>Inspection Frequency</th>
              <th>Start Date</th>
              <th>End Date</th>
            </tr>
          </thead>
          <tbody>
            <!-- dynamically populated -->
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" id="confirmAllotmentsBtn" class="btn btn-primary">Confirm Allotments</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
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
  <script src="<?= base_url('new_assets/js/select2.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/ion.rangeSlider.min.js'); ?>"></script> 
</body>
<script>

$(document).ready(function () {

 // Initialize the financial range slider
   var slider = $("#physicalProgress").ionRangeSlider({
      skin: "round",
      type: "double",
      min: 0,
      max: 100,
      from: 7,
      to: 26,
      grid: true,
      grid_num: 10,
      onFinish: function (data) {
          // Call project loading function when range changes
          loadProjectsByRange(data.from, data.to);
      }
  }).data("ionRangeSlider");

 $('.select2').select2({
      placeholder: "Select options",
      allowClear: true,
      width: '100%'
    });

      function initUserSelect2() {
        $('#user_id').select2({
            closeOnSelect: false,
            placeholder: "Select Users",
            allowClear: true,
            width: '100%',

            // ✅ SEARCH ENABLE (always show)
            minimumResultsForSearch: 0,

            templateResult: formatUser,
            templateSelection: formatUserSelection
        });
    }
    function formatUser(state) {
        if (!state.id) return state.text;
         return $(`
              <span class="select2-checkbox-option">
                  ${state.text}
              </span>
          `);
       
    }

    function formatUserSelection(state) {
        return state.text;
    }


   
   

    $('#district_id').change(function() {
      let district_id = $(this).val();
        if (!district_id) {
          $('#user_id').html('<option value="">Select Users</option>');
          $('#project_id').html('<option value="">Select Project</option>');
          return;
      }
      if (district_id) {

        $.ajax({
          url: '<?= base_url("ProjectInspection/get_users_by_district") ?>',
          type: 'POST',
          data: {
            district_id: district_id
          },
          dataType: 'json',
          success: function(response) {
           let options = '<option value="all">Select All</option>';

            $.each(response, function (i, user) {
                options += `
                    <option value="${user.user_id}" selected>
                        ${user.user_full_name} (${user.agency_name})
                    </option>
                `;
            });

           //  Purana Select2 destroy
            $('#user_id').select2('destroy');

            //  New options set
            $('#user_id').html(options);

            // Dobara initialize
            initUserSelect2();

            // Trigger change for checkbox sync
            $('#user_id').trigger('change');
          },
          error: function() {
            $('#user_id').html('<option value="">Error loading users</option>');
          }
        });


        $(document).on('change', '#user_id', function () {

              let selected = $(this).val() || [];

              // All user IDs (except Select All)
              let allUsers = $('#user_id option').map(function () {
                  return this.value !== 'all' ? this.value : null;
              }).get();

              // ✅ Select All clicked
              if (selected.includes('all')) {

                  // Already all selected → deselect all
                  if (selected.length - 1 === allUsers.length) {
                      $('#user_id').val([]).trigger('change');
                  } 
                  // Else select all
                  else {
                      $('#user_id').val(allUsers).trigger('change');
                  }
                  return;
              }

              // ❌ Manual unselect → remove Select All
              if (selected.length < allUsers.length) {
                  $('#user_id option[value="all"]').prop('selected', false);
              }
          });

        // Load Projects
         // Get current slider values and call project load
      let slider = $("#physicalProgress").data("ionRangeSlider");
      let sliderValues = slider.result;
      loadProjectsByRange(sliderValues.from, sliderValues.to);


      } else {
        $('#user_id').html('<option value="">Select Users</option>');
      }
    });
     
   

  });

  function loadProjectsByRange(rangeStart, rangeEnd) {
    let district_id = $('#district_id').val();

    if (!district_id) {
        alert("Please select a district first.");
        return;
    }

    $.ajax({
        url: '<?= base_url("ProjectInspection/get_projects_by_district") ?>',
        type: 'POST',
        data: {
            district_id: district_id,
            physical_progress_start: rangeStart,
            physical_progress_end: rangeEnd
        },
        dataType: 'json',
        success: function(projects) {
           let options = '<option value="all">Select All</option>';
            $.each(projects, function(i, project) {
                options += `
                    <option value="${project.project_id}" selected>
                        ${project.project_title} (${project.agency_name}) (${project.physical_progress})
                    </option>
                `;
            });

               
            // ❗ Destroy old Select2
                  // $('#project_id').select2('destroy');
                  // $('#project_id').removeAttr('size');
                  $('#project_id').html(options);

          
              initProjectSelect2();

               $('#project_id').trigger('change'); 
        },
        error: function() {
            $('#project_id').html('<option value="">Error loading projects</option>');
        }
    });
}

$(document).on('change', '#project_id', function () {

    let selected = $(this).val() || [];

    // Get all project IDs except "all"
    let allProjects = $('#project_id option').map(function () {
        return this.value !== 'all' ? this.value : null;
    }).get();

    //  Select All clicked
    if (selected.includes('all')) {

        // Already all selected → deselect all
        if (selected.length - 1 === allProjects.length) {
            $('#project_id').val([]).trigger('change');
        } 
        // Else select all
        else {
            $('#project_id').val(allProjects).trigger('change');
        }
        return;
    }

    //  If any project unselected → remove Select All
    if (selected.length < allProjects.length) {
        $('#project_id option[value="all"]').prop('selected', false);
    }
});

$('#SaveInspectionData').click(function(e) {
    e.preventDefault();

    // Get values
    let district_id = $('#district_id').val();
    let user_id = $('#user_id').val();
    let no_of_project_assign = $('#no_of_project_assign').val();
    let physicalProgress = $('#physicalProgress').val();
    let project_id = $('#project_id').val();
    let inspection_frequency = $('#inspection_frequency').val();
    let start_date = $('#start_date').val();
    let end_date = $('#end_date').val();

    // Simple validations
    if (!district_id) {
        swal('Error', 'Please select a district.', 'error');
        return false;
    }

    if (!user_id || user_id.length === 0) {
        swal('Error', 'Please select at least one user.', 'error');
        return false;
    }

    if (!no_of_project_assign) {
        swal('Error', 'Please select number of projects to assign.', 'error');
        return false;
    }

    if (!physicalProgress) {
        swal('Error', 'Please select physical progress range.', 'error');
        return false;
    }

    if (!project_id || project_id.length === 0) {
        swal('Error', 'Please select at least one project.', 'error');
        return false;
    }

    if (!inspection_frequency || inspection_frequency.length === 0) {
        swal('Error', 'Please select inspection frequency.', 'error');
        return false;
    }

    if (!start_date) {
        swal('Error', 'Please select start date.', 'error');
        return false;
    }

    if (!end_date) {
        swal('Error', 'Please select end date.', 'error');
        return false;
    }

    if (start_date > end_date) {
        swal('Error', 'Start date cannot be greater than end date.', 'error');
        return false;
    }

    // If all good, serialize and send ajax
    var formData = $('#addForm').serialize();

    $.ajax({
        url: '<?= base_url("ProjectInspection/saveRandomAllotment") ?>',
        type: 'POST',
        data: formData,
        dataType: 'json',
        beforeSend: function() {
            $('#SaveInspectionData').prop('disabled', true).text('Saving...');
        },
        success: function(response) {
           if(response.status == 'success') {
            let rows = '';
            response.data.forEach(function(item) {
                let freq_text = getFrequencyText(item.inspection_frequency);
                rows += `<tr>
                            <td>${item.user_full_name}</td>
                            <td>${item.project_title}</td>
                            <td>${freq_text}</td>
                            <td>${item.start_date}</td>
                            <td>${item.end_date}</td>
                         </tr>`;
            });
            $('#allotmentsTable tbody').html(rows);
            $('#confirmAllotmentModal').modal('show'); // Bootstrap 4 modal open
        } else {
            swal('Error', response.message || 'Something went wrong', 'error');
        }
           
        },
        error: function() {
            swal('Error', 'Failed to save allotment. Please try again.', 'error');
        },
        complete: function() {
            $('#SaveInspectionData').prop('disabled', false).text('Save Allotment');
        }
    });
});

$('#confirmAllotmentsBtn').click(function() {
    $.ajax({
        url: '<?= base_url("ProjectInspection/confirmAllotments") ?>',
        type: 'POST',
        dataType: 'json',
        success: function(response) {
            if(response.status === 'success') {
                alert(response.message);
                 swal('success', 'Allotments confirmed successfully.', 'success');
                $('#confirmAllotmentModal').modal('hide');
                // Optionally reset form or reload page
               window.location.href = '<?= base_url("ProjectInspection/manageAllotment") ?>';

            } else {
                swal('Error', 'Failed to save allotment. Please try again.', 'error');
            }
        },
        error: function() {
           swal('Error', 'Ajax error confirming allotments', 'error');
        }
    });
});

function getFrequencyText(freq) {
  // if freq is comma-separated string like '1,2', split and map
  const freqMap = {
    '1': 'Weekly',
    '2': 'Fortnightly',
    '3': 'Monthly',
    '4': 'Quarterly'
  };
  if (!freq) return '';
  let freqs = freq.toString().split(',');
  return freqs.map(f => freqMap[f] || f).join(', ');
}

 function initProjectSelect2() {
    $('#project_id').select2({
        closeOnSelect: false,
        placeholder: "Select Projects",
        width: '100%',
         allowClear: true,
        minimumResultsForSearch: 0   // search force enable
    });
}
</script>

<style>
  /* 👇 FORCE SEARCH BOX VISIBLE */
.select2-search--dropdown {
    display: block !important;
}

/* Better spacing */
.select2-results__option {
    padding-left: 10px;
}
</style>

</html>