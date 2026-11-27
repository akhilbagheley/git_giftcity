<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Attendance</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="" name="description" />
    <meta content=" " name="author" />
    <?php $this->load->view('common/dashhead'); ?>
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />

    <style>
       table.dataTable thead th.dtfc-fixed-left {
    /* background-color: #28a745 !important; Matches your bg-success */
    /* color: white !important; */
    z-index: 5 !important;
}

table.dataTable tbody td.dtfc-fixed-left {
    background-color: #ffffff !important;
    z-index: 1 !important;
}

/* Fix for the overlapping headers when scrolling */
.dataTables_scrollHead {
    z-index: 10 !important;
    background-color: white;
}
    </style>

</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main>
        <div class="container-fluid">
            <h1>Site Visit Attendance Report</h1>
            <div>
                <form id="filterForm" action="<?= base_url('attendance/fetch_filtered_data') ?>" method="POST">
                    <h3 class="mb-4">Filter</h3>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="btn-group w-100">
                                <button type="button" class="btn btn-primary text-dark dropdown-toggle w-100 h6 font-weight-bold py-2" data-toggle="dropdown">
                                    District
                                </button>
                                <div class="dropdown-menu w-100 bg-light" style="max-height: 300px; overflow-y: auto;">
                                    <?php if (!empty($List['district'])): ?>
                                        <?php foreach ($List['district'] as $dis): ?>
                                            <label class="dropdown-item mb-0"><input type="checkbox" name="districts[]" value="<?= $dis->id ?>" class="mr-2"> <?= $dis->district_name ?></label>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="btn-group w-100">
                                <button type="button" class="btn btn-primary text-dark dropdown-toggle w-100 h6 font-weight-bold py-2" data-toggle="dropdown">
                                    Agency
                                </button>
                                <div class="dropdown-menu w-100 bg-light" style="max-height: 300px; overflow-y: auto;">
                                    <?php if (!empty($List['agency'])): ?>
                                        <?php foreach ($List['agency'] as $agency): ?>
                                            <label class="dropdown-item mb-0"><input type="checkbox" name="agency[]" value="<?= $agency->agency_id ?>" class="mr-2"> <?= $agency->agency_name ?></label>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>



                        <div class="col-md-4 mb-3">
                            <div class="btn-group w-100">
                                <button type="button" class="btn btn-primary text-dark dropdown-toggle w-100 h6 font-weight-bold py-2" data-toggle="dropdown">
                                    Month
                                </button>
                                <div class="dropdown-menu w-100 bg-light" style="max-height: 300px; overflow-y: auto;">
                                    <?php if (!empty($List['month'])): ?>
                                        <?php foreach ($List['month'] as $mon): ?>
                                            <label class="dropdown-item mb-0"><input type="checkbox" name="months[]" value="<?= $mon->month_num . '-' . $mon->year_num ?>" class="mr-2"> <?= htmlspecialchars($mon->month_name) . '-' . htmlspecialchars($mon->year_num) ?></label>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-4 mb-3">
                            <div class="btn-group w-100">
                                <button type="button" class="btn btn-primary text-dark dropdown-toggle w-100 py-2" data-toggle="dropdown">Project</button>
                                <div class="dropdown-menu w-100 bg-light" style="max-height: 300px; overflow-y: auto;">
                                    <?php if (!empty($List['projects'])): ?>
                                        <?php foreach ($List['projects'] as $project) : ?>
                                            <label class="dropdown-item mb-0"><input type="checkbox" name="project_id[]" value="<?= $project->project_id ?>" class="mr-2"> <?= $project->project_title ?></label>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="btn-group w-100">
                                <button type="button" class="btn btn-primary text-dark dropdown-toggle w-100 py-2" data-toggle="dropdown">Name </button>
                                <div class="dropdown-menu w-100 bg-light" style="max-height: 300px; overflow-y: auto;">
                                    <?php if (!empty($List['users'])): ?>
                                        <?php foreach ($List['users'] as $user): ?>
                                            <label class="dropdown-item mb-0"><input type="checkbox" name="user_id[]" value="<?= $user->user_id ?>" class="mr-2"> <?= ($user->user_full_name)  ?></label>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="btn-group w-100">
                                <button type="button" class="btn btn-primary text-dark dropdown-toggle w-100 py-2" data-toggle="dropdown"> Designation</button>
                                <div class="dropdown-menu w-100 bg-light" style="max-height: 300px; overflow-y: auto;">
                                    <?php if (!empty($List['designations'])): ?>
                                        <?php foreach ($List['designations'] as $user): ?>
                                            <label class="dropdown-item mb-0"><input type="checkbox" name="user_designation[]" value="<?= $user->user_designation ?>" class="mr-2"> <?= ($user->user_designation) ?></label>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-12">
                            <button type="button" id="resetFilters" class="btn btn-secondary btn-sm">Reset All Filters</button>
                        </div>
                    </div>
            </div>
            </form>
        </div>

        <!-- list section -->
        <div>
            <h3>List</h3>
            <div class="grid-view-tbl table-responsive custom_scrollbar mobile-table-view">
                <table class="table table-bordered table-stripped report-table" id="projectWiseMediaTable">

                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Name</th>
                            <th>Degination</th>
                            <th>Agency</th>
                            <th>Project</th>
                            <th>Total Site Visit Days</th>
                            <th>Total Media Uploaded</th>
                            <?php for ($d = 1; $d <= $days_in_month; $d++): ?>
                                <th class="text-center">
                                    <?= $d . ' ' . $current_month_name; ?>
                                </th>
                            <?php endfor; ?>

                        </tr>
                    </thead>
                    <tbody id="attendanceTableBody">
                        <?php if (!empty($fetch_filtered_data)): ?>
                            <?php $i = 0;
                            foreach ($fetch_filtered_data as $row): $i++ ?>
                                <tr>
                                    <td><?= $i ?></td>
                                    <td><?= htmlspecialchars($row->user_full_name) ?></td>
                                    <td><?= htmlspecialchars($row->user_designation) ?></td>
                                    <td><?= !empty($row->agency_name) ? htmlspecialchars($row->agency_name) : '' ?></td>
                                    <td><?= !empty($row->project_title) ? htmlspecialchars($row->project_title) : '' ?></td>
                                    <td><?= !empty($row->total_days) ? $row->total_days : 0 ?></td>
                                    <td><?= !empty($row->photo_count) ? $row->photo_count : 0 ?></td>

                                    <?php
                                    // Convert the day_list string (e.g. "1,1,2,5") into an array of counts
                                    // This maps [Day Number => Number of Photos]
                                    $days_uploaded = !empty($row->day_list) ? explode(',', $row->day_list) : [];
                                    $day_counts = array_count_values($days_uploaded);
                                    ?>

                                    <?php for ($d = 1; $d <= $days_in_month; $d++): ?>
                                        <?php
                                        // Check if data exists for this day
                                        $hasData = isset($day_counts[$d]);
                                        ?>
                                        <td class="text-center <?= $hasData ? 'bg-success text-white' : '' ?>">
                                            <?php if ($hasData): ?>
                                                <strong><?= $day_counts[$d] ?></strong>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endfor; ?>

                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <!-- Colspan should be 7 + 31 (max days) to span the whole table -->
                                <td colspan="40" class="text-center text-danger">No data found for this period</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>

                </table>
            </div>


        </div>

        </div>

    </main>
    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>

    <!-- Essential JS to keep menu open while selecting -->
    <script>
        document.querySelectorAll('.dropdown-menu').forEach(function(element) {
            element.addEventListener('click', function(e) {
                e.stopPropagation(); // Prevents menu from closing when clicking inside
            });
        });
    </script>

    <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <!-- DataTables Buttons extension -->
    <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>


    <script>
        $(document).ready(function() { 
            function filterAttendance() {
                var form = $('#filterForm');

                //  Destroy existing table if it exists to avoid re-initialization errors
                if ($.fn.DataTable.isDataTable('#projectWiseMediaTable')) {
                    attendanceTable.destroy();    
                }

                // Show loading state
                $('#attendanceTableBody').html('<tr><td colspan="40" class="text-center">Updating list...</td></tr>');

                $.ajax({
                    url: form.attr('action'),
                    type: "POST",
                    data: form.serialize(),
                    dataType: "json",
                    success: function(response) {
                        if (response.status) {
                            // 1. BUILD THE COMPLETE THEAD
                            let headerHtml = '<thead><tr>' +
                                '<th>Sr.no.</th>' +
                                '<th>Name</th>' +
                                '<th>Designation</th>' +
                                '<th>Agency</th>' +
                                '<th>Project</th>' +
                                '<th>Total Site Visit Days</th>' +
                                '<th>Total Media Uploaded</th>';

                            for (let d = 1; d <= response.days; d++) {
                                // Added 'bg-success text-white' classes to the <th>
                                headerHtml += `<th class="text-center bg-success text-white">${d} ${response.month_label}</th>`;
                            }
                            headerHtml += '</tr></thead>';

                            // 2. BUILD THE TBODY
                            let bodyHtml = `<tbody id="attendanceTableBody">${response.html}</tbody>`;

                            // 3. INJECT ALL HTML INTO THE TABLE FIRST
                            $('#projectWiseMediaTable').html(headerHtml + bodyHtml);

                            // 4. NOW INITIALIZE THE DATATABLE (After data is in the DOM)
                            attendanceTable = $('#projectWiseMediaTable').DataTable({
                                pageLength: 25,
                                orderCellsTop: true,
                                scrollX: true,
                                scrollY: 'calc(100vh - 240px)',
                                scrollCollapse: true,

                                fixedHeader: true,
                                fixedColumns: {
                                    leftColumns: 7
                                },

                                autoWidth: false,
                                deferRender: true,

                                columnDefs: [{
                                        targets: 0,width: "30px"},
                                    { targets: 1, width: "100px"},
                                    {targets: 2,width: "100px"},
                                    {targets: 3,width: "100px"},
                                    {targets: 4,width: "400px"},
                                    {targets: "_all",width: "30px"}
                                ],

                                destroy: true,
                                dom: 'Blfrtip',
                               
                                buttons: [{
                                    extend: 'excelHtml5',
                                    text: '<i class="fa fa-file-excel"></i> Export to Excel',
                                    className: 'btn btn-success',
                                    title: 'Attendance Report - ' + response.month_label + ' ' + response.year_label,
                                    exportOptions: {
                                        columns: ':visible'
                                    }
                                }],
                                initComplete: function() {
                                    var api = this.api();
                                    var tableNode = api.table().node();

                                    tableNode.style.tableLayout = 'fixed';
                                    tableNode.style.width = '100%';

                                    api.columns.adjust().draw(false);

                                    if (api.fixedHeader) {
                                        api.fixedHeader.adjust();
                                    }
                                }
                            });
                        } else {
                            $('#attendanceTableBody').html('<tr><td colspan="40" class="text-center">No records found</td></tr>');
                        }
                    },
                    error: function() {
                        $('#attendanceTableBody').html('<tr><td colspan="40" class="text-center text-danger">Error loading data.</td></tr>');
                    }
                });
            }

            $(document).on('change', '#filterForm input', function() {
                filterAttendance();
            });
                //reset button logic
            $('#resetFilters').on('click', function() {
                $('#filterForm')[0].reset(); // Clears all inputs
                filterAttendance(); // Refreshes table with default (empty) filter
            });

            // Prevent page reload on enter
            $('#filterForm').on('submit', function(e) {
                e.preventDefault();
            });

            //dataTable function in by default
            attendanceTable = $('#projectWiseMediaTable').DataTable({
                pageLength: 25,
                orderCellsTop: true,
                scrollX: true,
                scrollY: 'calc(100vh - 240px)',
                scrollCollapse: true,

                fixedHeader: true,
                fixedColumns: {
                    leftColumns: 7
                },

                autoWidth: false,
                deferRender: true,

                columnDefs: [{
                        targets: 0,
                        width: "30px"
                    },
                    {
                        targets: 1,
                        width: "100px"
                    },
                    {
                        targets: 2,
                        width: "100px"
                    },
                    {
                        targets: 3,
                        width: "100px"
                    },
                    {
                        targets: 4,
                        width: "400px"
                    },

                    {
                        targets: "_all",
                        width: "30px"
                    }
                ],

                dom: 'Blfrtip',
                buttons: [{
                    extend: 'excelHtml5',
                    text: `
                <i class="fa fa-file-excel"></i>
                <b class="tbl-text-btn">Export to Excel</b>
            `,
                    className: 'btn btn-export-pdf',
                    title: 'Project wise Simhasth Fund Summary'
                }],

                initComplete: function() {
                    var api = this.api();
                    var tableNode = api.table().node();

                    tableNode.style.tableLayout = 'fixed';
                    tableNode.style.width = '100%';

                    api.columns.adjust().draw(false);

                    if (api.fixedHeader) {
                        api.fixedHeader.adjust();
                    }
                }
            });

        });

        
    </script>

</body>

</html>