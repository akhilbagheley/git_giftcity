<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Site Attendance Summary</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/dashhead'); ?>
    
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />

    
</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main>
        <div class="page-header-view py-2 mb-3">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>Site Visit Attendance Report</h2>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="reports__page">
                <div class="filter__report form-layout form-group-label mb-4">
                    <form id="filterForm" action="<?= base_url('attendance/fetch_filtered_data') ?>" method="POST">
                        <div class="row">
                            <div class="col-lg-4 col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label>District</label>
                                    <select name="districts[]" id="district_id" class="form-control" multiple onchange=filterAjax() >
                                        <?php if (!empty($List['district'])): foreach ($List['district'] as $dis): ?>
                                            <option value="<?= $dis->id ?>"><?= $dis->district_name ?></option>
                                        <?php endforeach; endif; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label>Executive Agency</label>
                                    <select name="agency[]" id="agency_id" class="form-control" multiple onchange=filterAjax()>
                                        <?php if (!empty($List['agency'])): foreach ($List['agency'] as $agency): ?>
                                            <option value="<?= $agency->agency_id ?>"><?= $agency->agency_name ?></option>
                                        <?php endforeach; endif; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label>Month</label>
                                    <select name="months[]" id="month_id" class="form-control" multiple onchange=filterAjax()>
                                        <?php if (!empty($List['month'])): foreach ($List['month'] as $mon): ?>
                                            <option value="<?= $mon->month_num . '-' . $mon->year_num ?>">
                                                <?= htmlspecialchars($mon->month_name) . '-' . htmlspecialchars($mon->year_num) ?>
                                            </option>
                                        <?php endforeach; endif; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-4 col-sm-6 mt-2">
                                <div class="form-group">
                                    <label>Project</label>
                                    <select name="project_id[]" id="project_id" class="form-control" multiple onchange=filterAjax()>
                                        <?php if (!empty($List['projects'])): foreach ($List['projects'] as $project): ?>
                                            <option value="<?= $project->project_id ?>"><?= $project->project_title ?></option>
                                        <?php endforeach; endif; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-4 col-sm-6 mt-2">
                                <div class="form-group">
                                    <label>Name</label>
                                    <select name="user_id[]" id="user_id" class="form-control" multiple >
                                        <?php if (!empty($List['users'])): foreach ($List['users'] as $user): ?>
                                            <option value="<?= $user->user_id ?>"><?= $user->user_full_name ?></option>
                                        <?php endforeach; endif; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-4 col-sm-6 mt-2">
                                <div class="form-group">
                                    <label>Designation</label>
                                    <select name="user_designation[]" id="designation_id" class="form-control" multiple >
                                        <?php if (!empty($List['designations'])): foreach ($List['designations'] as $des): ?>
                                            <option value="<?= $des->user_designation ?>"><?= $des->user_designation ?></option>
                                        <?php endforeach; endif; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="btn-toolbar mt-3 mb-3">
                                    <button type="button" class="btn btn-primary mr-2" onclick="filterAttendance()">Submit</button>
                                    <button type="button" class="btn btn-warning" id="ClearFilter">Clear Filter</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="grid-view-tbl table-responsive custom_scrollbar">
                <table class="table table-bordered table-stripped report-table" id="projectWiseMediaTable">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Name</th>
                            <th>Designation</th>
                            <th>Agency</th>
                            <th>Project</th>
                            <th>Total Site Visit Days</th>
                            <th>Total Media Uploaded</th>
                            <?php for ($d = 1; $d <= $days_in_month; $d++): ?>
                                <th class="text-center"><?= $d . ' ' . $current_month_name; ?></th>
                            <?php endfor; ?>
                        </tr>
                    </thead>
                    <tbody id="attendanceTableBody">
                        </tbody>
                </table>
            </div>
        </div>
    </main>

    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>

    <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>

    <script>
$(document).ready(function() {
    // Initialize Multiselects
    const selectors = ['#district_id', '#agency_id', '#month_id', '#project_id', '#user_id', '#designation_id'];
    
    selectors.forEach(id => {
        $(id).multiselect({
            includeSelectAllOption: true,
            enableFiltering: true,
            buttonWidth: '100%',
            nonSelectedText: 'Select Option'
        });
    });

    // Handle the Click Event for Submit
    $('#submitFilter').on('click', function(e) {
        e.preventDefault();
        filterAttendance(); // Call the AJAX function
    });

    // Handle Clear Filter
    $('#ClearFilter').on('click', function() {
        selectors.forEach(id => {
            $(id).multiselect('deselectAll', false);
            $(id).multiselect('updateButtonText');
        });
        filterAttendance();
    });
});

function filterAttendance() {
    let form = $('#filterForm');
    let formData = form.serialize(); // This captures all selected array values

    // Destroy table before reload
    if ($.fn.DataTable.isDataTable('#projectWiseMediaTable')) {
        $('#projectWiseMediaTable').DataTable().destroy();
    }

    $('#attendanceTableBody').html('<tr><td colspan="40" class="text-center">Processing...</td></tr>');

    $.ajax({
        url: form.attr('action'),
        type: "POST",
        data: formData,
        dataType: "json",
        success: function(response) {
            if (response.status) {
                // Rebuild Header with dynamic dates from response
                let headerHtml = '<thead><tr><th>S.No.</th><th>Name</th><th>Designation</th><th>Agency</th><th>Project</th><th>Total Site Visit Days</th><th>Total Media Uploaded</th>';
                for (let d = 1; d <= response.days; d++) {
                    headerHtml += `<th class="text-center bg-success text-white">${d} ${response.month_label}</th>`;
                }
                headerHtml += '</tr></thead>';

                // Update Table Content
                $('#projectWiseMediaTable').html(headerHtml + `<tbody id="attendanceTableBody">${response.html}</tbody>`);

                // Re-initialize DataTable with Fixed Columns
                $('#projectWiseMediaTable').DataTable({
                    pageLength: 25,
                    scrollX: true,
                    scrollY: '50vh',
                    scrollCollapse: true,
                    fixedColumns: { leftColumns: 5 },
                    dom: 'Blfrtip',
                    buttons: ['excelHtml5']
                });
            } else {
                $('#attendanceTableBody').html('<tr><td colspan="40" class="text-center text-danger">No data found for the selected filters.</td></tr>');
            }
        },
        error: function(xhr) {
            console.error(xhr.responseText);
            alert("Error fetching data. Check Console.");
        }
    });
}

function filterAjax(){

    var district_id = $('#district_id').val() || [];
    var agency_id = $('#agency_id').val() || [];
    var month_id = $('#month_id').val() || [];
    var project_id = $('#project_id').val() || [];
    var user_id = $('#user_id').val() || [];
    var designation_id = $('#designation_id').val() || [];

    var type = '';

    if (district_id.length > 0 && agency_id.length === 0) {
        type = 'agency';
    } 
    else if (agency_id.length > 0 && project_id.length === 0) {
        type = 'project';
    } 
    else if (district_id.length === 0 && agency_id.length === 0 && project_id.length === 0) {
        type = 'reset';
    } 
    else {
        loader(0);
        return false;
    }

    $.ajax({
        type: 'POST',
        dataType: 'json',
        url: "<?= base_url('Attendance/filterAjax') ?>",
        data: {
            district_id: district_id,
            agency_id: agency_id,
            month_id: month_id,
            project_id: project_id,
            user_id: user_id,
            designation_id: designation_id,
            type: type
        },
        success: function(response){
            if (type === 'agency' || type === 'reset') {
                        $('#agency_id').html(response.agency).multiselect('rebuild');
                           $('#project_id').html(response.project).multiselect('rebuild');
                        $('#user_id').html(response.user).multiselect('rebuild');
                        $('#designation_id').html(response.designation).multiselect('rebuild');
                    } else if (type === 'project') {
                        $('#project_id').html(response.project).multiselect('rebuild');
                        $('#user_id').html(response.user).multiselect('rebuild');
                        $('#designation_id').html(response.designation).multiselect('rebuild');
                    }
        },
        error: function(xhr, status, error){
            console.error("Error in filter:", error);
        },
        complete: function(){
            loader(0);
        }
    });
}

</script>
</body>
</html>