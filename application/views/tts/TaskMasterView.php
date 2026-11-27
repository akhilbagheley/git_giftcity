<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Ticket List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>

<body>

    <?php $this->load->view('common/dashheader'); ?>
    <div class="page-header-view py-2">
        <div class="container-fluid">
            <div class="page-top-title page-header m-0">
                <h2>Ticket List</h2>
                <div class="btn-toolbar">
                    <?php if (userPermission('create_tts_task')) { ?>
                        <a href="<?= base_url('tts/task/createtask'); ?>" class="btn btn-info">
                            <i class="fa fa-plus"> </i><span class="btn-text">Create Ticket</span>
                        </a>
                    <?php } ?>
                    <button class="btn btn-primary" id="searchFilterBtn">
                        <i class="fa fa-filter"></i><span class="btn-text">Filter</span>
                    </button>
                </div>
            </div>
            <!-- Breadcrumb menu -->
        </div>
    </div>

    <div class="review-serach-filter p-2 bg-light" id="searchFieldArea" style="display: none;">
        <div class="review-filter-container d-block">
            <form action="<?= base_url('tts/task/ttstaskslist') ?>" method="GET"
                onsubmit="return validateform()" class="filter-container-field">
                <input type="hidden" name="q" value="search">
                <div class="review-filter-field">
                    <span class="filter-label-text">Select Department</span>
                    <select name="dpt_id" id="dpt_id" class="form-control" onchange="filter_prolist()">
                        <option selected value="">Select Department</option>
                        <?php $dpt = $this->input->get('dpt_id'); ?>
                        <?php if (!empty($departmentList)) {
                            foreach ($departmentList as $dataVal) {
                                $agency_id = $dataVal->agency_id; ?>
                                <option value="<?php echo $dataVal->agency_id; ?>" <?php if ($dpt == $agency_id) {
                                                                                        echo "selected";
                                                                                    } ?>>
                                    <?php echo $dataVal->agency_name; ?></option>
                        <?php }
                        } ?>

                    </select>
                </div>
                <div class="review-filter-field">
                    <span class="filter-label-text">Select Project</span>
                    <select class="form-control" id="project_id"
                        name="project_id">
                        <option selected value="">Select Project</option>
                        <?php $project_id = $this->input->get('project_id'); ?>
                        <?php if (isset($projects) && !empty($projects)) {
                            foreach ($projects as $project) { ?>

                                <option
                                    <?php if ($project_id == $project->project_id) echo "selected"; ?>
                                    value="<?= $project->project_id ?>">
                                    <?= $project->project_title ?></option>
                        <?php  }
                        } ?>

                    </select>
                    <span class="text-danger" id="error_project_id"></span>
                </div>
                <div class="review-filter-field">
                    <span class="filter-label-text">Due Date
                    </span>
                    <div class="input-daterange dateRangePicker date-picker-field"
                        data-date-format="dd M, yyyy"
                        data-date-autoclose="true"
                        data-provide="datepicker">
                        <div class="datestartend">
                            <i class="far fa-calendar-alt prefix1  date-icon"></i>
                            <input type="text" class="form-control"
                                placeholder="Start Date"
                                id="due_start_date"
                                name="due_start_date"
                                value="<?php if (isset($due_start_date)) {
                                            echo $due_start_date;
                                        } ?>" />
                        </div>
                        <div class="datestartend">
                            <i class="far fa-calendar-alt prefix date-icon"></i>
                            <input type="text"
                                class="form-control endDate"
                                placeholder="End Date" id="due_end_date"
                                name="due_end_date"
                                value="<?php if (isset($due_end_date)) {
                                            echo $due_end_date;
                                        } ?>" />
                        </div>


                    </div>
                </div>
                <div class="review-filter-field">
                    <span class="filter-label-text">Select Status</span>
                    <select class="form-control" id="task_status"
                        name="task_status">
                        <option selected value="">Select Status</option>
                        <?php if (isset($tts_task_status) && !empty($tts_task_status)) {
                            foreach ($tts_task_status as $status) { ?>

                                <option
                                    <?php if (@$task_status == $status->tts_task_status_id) echo "selected"; ?>
                                    value="<?= $status->tts_task_status_id ?>">
                                    <?= $status->tts_task_status_title ?></option>
                        <?php  }
                        } ?>

                    </select>
                </div>
                <div class="review-filter-field btn-toolbar">
                    <button type="submit"
                        class="btn btn-primary btn_proceed search_btn"><i
                            class="fas fa-search"></i> Search</button>
                    <a href="<?= base_url('tts/task/ttstaskslist'); ?>"
                        class="btn btn-secondary btn_refresh search_btn clear_btn"><i
                            class="fas fa-sync"></i> Refresh</a>
                </div>

            </form>
        </div>
        <a href="javascript:void(0);" class="close__btn" title="Close" id="closeFilter"><i class="fa fa-times"></i></a>
    </div>

    <div class="container-fluid">
        <div class="main-body-content mt-2">
                    <?php if ($message = $this->session->flashdata('message')): ?>
                        <p class="alert alert-primary alert-dismissible fade show" role="alert">
                            <?= $message ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </p>
                    <?php endif; ?>


                    <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar">
                        <table id="project" class="table table-striped table-bordered create_task_table_list project task_table_list">
                            <thead class="header-dark">
                                <tr>
                                    <th>S.No.</th>
                                    <th>Ticket Name</th>
                                    <th>Project</th>
                                    <th>Due Date</th>
                                    <th>Assigned To</th>
                                    <th>Created By</th>
                                    <th class="created">Created On
                                    </th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Action</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 0;
                                if (isset($tasks) && !empty($tasks)) {
                                    foreach ($tasks as $task) {
                                        $i++ ?>
                                        <tr class="task-dynamic-<?= $task->tts_task_id; ?>">
                                            <td data-title=""><?= $i ?></td>
                                            <td data-title=""><?= $task->tts_task_title; ?></td>
                                            <td data-title=""><?= $task->project_title; ?></td>

                                            <td data-title="">
                                                <?= date('d-m-Y', strtotime($task->tts_task_due_date)) ?></td>
                                            <td data-title=""><?= $task->tts_task_assigned_to; ?></td>

                                            <td data-title=""><?= $task->tts_task_assigned_by; ?></td>

                                            <td data-title="">
                                                <?= date('d-m-Y', strtotime($task->created_on)) ?></td>


                                            <td data-title=""><?= $task->tts_task_priority_title; ?>
                                            </td>

                                            <?php switch ($task->tts_task_status_id) {
                                                case "1":
                                                    echo '<td data-title="" class="listingStatus "><span class="badge badge-success">' . $task->tts_task_status_title . '</span></td>';
                                                    break;
                                                case "2":
                                                    echo '<td data-title="" class="listingStatus"><span class="badge badge-danger">' . $task->tts_task_status_title . '</span></td>';
                                                    break;
                                                default:
                                                    echo '<td data-title="" class="listingStatus"><span class="badge badge-primary">' . $task->tts_task_status_title . '</span></td>';
                                            } ?>

                                            <td data-title="">
                                                <div class="act-edit-btn pdf-btn-view">
 <?php if (userPermission('update_tts_task')) { ?>
                                                       
                                                            <a class="text-success" href="<?= base_url('tts/task/insertandupdatetask/' . encrypt($task->tts_task_id)) ?>"
                                                                title="Edit Ticket Details"><i
                                                                    class="fa fa-edit color_green"></i> </a> 
                                                    <?php } ?>
                                                    <?php if (userPermission('delete_tts_task')) { ?> 
                                                            <a href="javascript:void(0)" class="deleteUser"
                                                                title="Delete Ticket"
                                                                onclick="deleteTask(<?= $task->tts_task_id; ?>)"><i
                                                                    class="fa fa-trash color_red"></i> </a> 
                                                    <?php } ?>
                                                </div>
                                                
                                            </td>
                                        </tr>
                                <?php }
                                } ?>

                            </tbody>
                        </table>
                    </div>
        </div>
    </div>
    <?php $this->load->view('common/dashfooter'); ?>
    <!-- JAVASCRIPT -->
    <?php $this->load->view('common/dashfoot'); ?>
    <!-- DataTables JS -->
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
    <!-- DataTables Buttons extension -->
    <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
    <script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
    <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
    <script>
        $(function() {
            var table = $('#project').DataTable({
                pagingType: "simple_numbers",

                language: {
                    searchPlaceholder: "Type Keywords"
                },

             dom: '<"dt-header"<"dt-left"l><"dt-right"f>>t<"dt-footer"<"dt-info"i><"dt-pagination"p>>',
                scrollX: true,
                scrollCollapse: true,
                autoWidth: false,

                fixedColumns: {
                    leftColumns: 3
                },

                columnDefs: [{
                        targets: 0,
                        width: "40px"
                    },
                    {
                        targets: 1,
                        width: "150px"
                    },
                    {
                        targets: 2,
                        width: "250px"
                    },
                    {
                        targets: "_all",
                        width: "80px"
                    }
                ],

                initComplete: function() {
                    var api = this.api();

                    $('#project').css({
                        'table-layout': 'fixed',
                        'width': '100%'
                    });

                    setTimeout(function() {
                        api.columns.adjust().draw(false);
                    }, 500);
                },

                drawCallback: function() {
                    this.api().columns.adjust();
                }
            });

            $(window).on('resize', function() {
                setTimeout(function() {
                    if ($.fn.DataTable.isDataTable('#project')) {
                        table.columns.adjust().draw(false);
                    }
                }, 300);
            });
        })

        $('#toggleFilter').click(function(event) {
            $('.filter_prodcuts').slideToggle();
        });
        $('.input-daterange').datepicker({
            format: 'dd-mm-yyyy',
        });

        function validateform() {

            var dpt_id = $('#dpt_id option:selected').val();
            var project_id = $('#project_id option:selected').val();
            var tts_category_id = $('#tts_category_id option:selected').val();
            // var task_title = $('#task_title').val();
            var due_start_date = $('#due_start_date').val();
            var due_end_date = $('#due_end_date').val();
            var task_status = $('#task_status option:selected').val();
            //alert(project_id);
            if (dpt_id == '' && project_id == '' && due_start_date == '' && task_status == '' && tts_category_id == '') {
                $('#project_id').show();
                $('#error_project_id').html('Please select atleast one option');
                return false;
            } else {
                $('#error_project_id').html('');
            }
        }

        function deleteTask(tts_task_id) {
            //  alert(project_task_id);
            swal({
                title: 'Are you sure you want to delete?',
                text: "",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Delete'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        url: '<?= base_url('tts/task/deleteTask'); ?>',
                        type: 'POST',
                        data: {
                            tts_task_id: tts_task_id
                        },
                        success: function(response) {
                            var res = JSON.parse(response);
                            if (res.status == 1) {
                                swal(
                                    '',
                                    res.message,
                                    'success'
                                )
                                $('.task-dynamic-' + tts_task_id).remove();
                                // $('#activity_tr_'+activity_id).remove();
                                //jQuery("#tab3-tab").trigger("click");
                            } else {
                                swal("", res.message);
                            }
                        }
                    });
                }
            })
        }
    </script>
    <script>
        $(document).ready(function() {
            $(".dataTables_length .custom-select-sm").removeClass('custom-select');
            // Show the search filter section
            $('#searchFilterBtn').click(function() {
                $('#searchFieldArea').slideDown(300);
                $(this).prop('disabled', true); // disable button while open (optional)
            });

            // Close the search filter section
            $('#searchFieldArea').on('click', '#closeFilter', function() {
                $('#searchFieldArea').slideUp(300);
                $('#searchFilterBtn').prop('disabled', false);
            });
        });
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
        });

        function filter_prolist() {
            var dpt_id = $('#dpt_id').val();
            if (dpt_id != '') {
                //$(".pay_frequency_tbl").show();
            }
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('tts/task/filter_prolist'); ?>",
                data: {
                    dpt_id: dpt_id
                },
                success: function(response) {
                    $('#project_id').html(response);
                }
            })
        }
    </script>

</body>

</html>