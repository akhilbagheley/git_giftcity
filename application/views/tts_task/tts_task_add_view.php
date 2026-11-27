<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Quality Audit Plan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="" name="description" />
    <meta content="pwc" name="author" />
    <!-- App favicon -->
    <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/theme1.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/dashboard_new.css'); ?>" />

    <link href="<?= base_url('new_assets/css/select2.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>
    <link rel="stylesheet" href="<?= base_url('assets/public/css/qulaity_audit.css'); ?>" />
    <?php $this->load->view('common/dashheader'); ?>
    <?php  $accessMenu = userPermissionAllMenue(); ?>

</head>
<div class="">
    <div class="page-header-view py-2 mb-3">
        <div class="container-fluid">
            <div class="page-top-title page-header m-0">
                <h2>Task Add View</h2>

                <div class="d-flex">
                    
                    <?php if ((!empty($accessMenu)) && ($accessMenu->add_tp_qa_plan == 1 )) {  ?>
                    <button class="insp-btn-primary-dark mr-3" id="openAddQualityAuditPlanModal">
                        <i class="fa-solid fa-plus mr-2"></i>Add Quality Audit Plan
                    </button>
                    <?php } ?>

                    <?php if ((!empty($accessMenu)) && ($accessMenu->add_tp_qa_category == 1 )) {  ?>
                    <a href="<?= base_url('PortalMaster/QualityAuditCategory'); ?>" class="insp-btn-outline-dark text-decoration-none">
                        <i class="fa-solid fa-plus mr-2"></i>Add Quality Audit Category
                    </a>
                     <?php } ?>

                   <?php if ((!empty($accessMenu)) && ($accessMenu->add_tp_qa_map_project_cat == 1 )) {  ?>
                    <a href="<?= base_url('PortalMaster/ProjectMapCategory'); ?>" class="insp-btn-outline-dark text-decoration-none">
                        <i class="fa-solid fa-plus mr-2"></i>Map Category With Project
                    </a>
                     <?php } ?>

                </div>
            </div>




        </div>
    </div>
    <div class="page-content">
        <div class="insp-dashboard-root">
            <!-- Stat Cards -->
            <div class="row g-3 mb-3">
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="insp-stat-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="insp-stat-icon insp-icon-blue"><i class="fa-solid fa-clipboard-list"></i></div>
                            <div class="insp-stat-number">24</div>
                        </div>
                        <div class="insp-stat-label">Total Quality Audit Plans</div>
                        <!-- <a href="#" class="insp-stat-link">View Details <i class="fa-solid fa-chevron-right" style="font-size:10px;"></i></a> -->
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="insp-stat-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="insp-stat-icon insp-icon-green"><i class="fa-solid fa-clipboard-check"></i></div>
                            <div class="insp-stat-number">18</div>
                        </div>
                        <div class="insp-stat-label">Total Quality Audit</div>
                        <!-- <a href="#" class="insp-stat-link">View Details <i class="fa-solid fa-chevron-right" style="font-size:10px;"></i></a> -->
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="insp-stat-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="insp-stat-icon insp-icon-purple"><i class="fa-solid fa-clipboard"></i></div>
                            <div class="insp-stat-number">12</div>
                        </div>
                        <div class="insp-stat-label">Completed Quality Audit</div>
                        <!-- <a href="#" class="insp-stat-link">View Details <i class="fa-solid fa-chevron-right" style="font-size:10px;"></i></a> -->
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="insp-stat-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="insp-stat-icon insp-icon-orange"><i class="fa-solid fa-clock"></i></div>
                            <div class="insp-stat-number">06</div>
                        </div>
                        <div class="insp-stat-label">Pending Quality Audit</div>
                        <!-- <a href="#" class="insp-stat-link">View Details <i class="fa-solid fa-chevron-right" style="font-size:10px;"></i></a> -->
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="insp-stat-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="insp-stat-icon insp-icon-yellow"><i class="fa-solid fa-triangle-exclamation"></i></div>
                            <div class="insp-stat-number">03</div>
                        </div>
                        <div class="insp-stat-label">Overdue Quality Audit</div>
                        <!-- <a href="#" class="insp-stat-link">View Details <i class="fa-solid fa-chevron-right" style="font-size:10px;"></i></a> -->
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="insp-stat-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="insp-stat-icon insp-icon-teal"><i class="fa-solid fa-people-group"></i></div>
                            <div class="insp-stat-number">15</div>
                        </div>
                        <div class="insp-stat-label">Total Teams</div>
                        <!-- <a href="#" class="insp-stat-link">View Details <i class="fa-solid fa-chevron-right" style="font-size:10px;"></i></a> -->
                    </div>
                </div>
            </div>
            <!-- Action Buttons -->
            <!-- <div class="insp-action-row d-flex justify-content-end gap-2 flex-wrap">
               
            </div> -->
            <!-- Panels -->
            <div class="row g-3">
                
                <!-- QualityAuditPlan Schedule -->
                <div class="col-12 col-lg-12">
                    <div class="insp-panel">
                        <div class="insp-panel-header">
                            <span><i class="fa fa-table mr-2" aria-hidden="true"></i>Table View</span>
                        </div>
                        <div class="insp-panel-body">
                            <div class="table-responsive">
                                <table id="QualityAuditTable" class="datatable table table-striped table-bordered task_table_list dataTable no-footer">
                                    <thead>
                                        <tr>
                                            <th>Sr. No.</th>
                                            <th>Project Name</th>
                                            <th>Lead Department</th>
                                            <th>Executing Department</th>
                                            <th>Project Category</th>
                                            <th>Cost In Cr.</th>
                                            <th>Stages of Audit based on Progress</th>
                                            <th>Actual progress w.r.t. PIMS</th>
                                            <th>Propose Audit Schedule</th>
                                            <th>Users</th>
                                            <th class="text-center">Action</th> <!-- Added Action Header -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($Project_QA_Plan)): ?>
                                            <?php $sr_no = 1; ?>
                                            <?php foreach ($Project_QA_Plan as $row): ?>
                                                <tr>
                                                    <td><?= $sr_no++; ?></td>
                                                    <td><?= html_escape($row['project_title']); ?></td>
                                                    <td><?= html_escape($row['lead_department_name'] ?? 'N/A'); ?></td>
                                                    <td><?= html_escape($row['executing_agency_name'] ?? 'N/A'); ?></td>
                                                    <td><?= html_escape($row['quality_audit_category_name'] ?? 'N/A'); ?></td>
                                                    <td><?= !empty($row['proposed_tentative_cost']) ? number_format($row['proposed_tentative_cost'], 2) : '0.00'; ?></td>
                                                    <td>
                                                        <span class="insp-badge-status insp-badge-scheduled">
                                                            <?= html_escape($row['audit_stage_name'] ?? 'N/A'); ?>
                                                        </span>
                                                    </td>
                                                    <td><?= !empty($row['physical_progress']) ? number_format($row['physical_progress'], 1) . '%' : '0%'; ?></td>
                                                    <td>
                                                        <?php
                                                        if (!empty($row['start_date']) && !empty($row['end_date'])) {
                                                            echo formatProjectDate($row['start_date']) . ' To ' . formatProjectDate($row['end_date']);
                                                        } else {
                                                            echo 'Not Scheduled';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?= html_escape($row['assigned_user_names'] ?? 'N/A'); ?></td>

                                                    <!-- Action Buttons -->
                                                    <td class="text-center">
                                                         <?php if ((!empty($accessMenu)) && ($accessMenu->edit_tp_qa_plan == 1 )) {  ?>
                                                        <button class="btn btn-sm btn-outline-primary editAuditPlanBtn mr-1" data-id="<?= $row['audit_plan_id']; ?>" title="Edit">
                                                            <i class="fa-solid fa-pen-to-square"></i>
                                                        </button>
                                                        <?php } ?>

                                                         <?php if ((!empty($accessMenu)) && ($accessMenu->delete_tp_qa_plan == 1 )) {  ?>
                                                        <button class="btn btn-sm btn-outline-danger deleteAuditPlanBtn" data-id="<?= $row['audit_plan_id']; ?>" title="Delete">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="11" class="text-center">No Quality Audit Plans Found</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- add QualityAuditPlan modal -->
<div class="modal simastha-modal fade" id="dynamicModal" tabindex="-1" aria-labelledby="dynamicModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="dynamicModalLabel">Add Quality Audit Plan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <!-- Dynamic Content Load Target -->
            <div class="modal-body" id="dynamicModalBody">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- JAVASCRIPT -->
<!-- <script type="text/javascript">
      $(document).ready(function() {
          $(this).scrollTop(0);
      });
      </script> -->
<?php $this->load->view('common/dashfooter'); ?>
<!-- JAVASCRIPT -->
<?php $this->load->view('common/dashfoot'); ?>

<script type="text/javascript" src="<?= base_url('new_assets/js/select2.min.js'); ?>"></script>
<script type="text/javascript" src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
<script type="text/javascript" src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>

<script type="text/javascript" src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
<script type="text/javascript" src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
<script type="text/javascript" src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
<script type="text/javascript" src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
<script type="text/javascript" src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>

<!-- DataTables Buttons extension -->
<script>
    // 1. DataTables Warning Alerts (Blank Cell / Invalid Data Popups) ko Disable karein
    $.fn.dataTable.ext.errMode = 'none'; // 'none' se alert popups nahi aayenge

    $(document).ready(function() {

        $('#QualityAuditTable').DataTable({
            dom: 'Bfrtip', // 'B' adds the Export buttons at the top
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa-solid fa-file-excel mr-1"></i> Export to Excel',
                    className: 'btn  btn-sm m-1',
                    title: 'Quality Audit Report',
                    exportOptions: {
                        columns: ':visible' // Sirf visible columns ko export karega
                    }
                }
            ],
            pageLength: 10,
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search records...",
                emptyTable: "No data available in table" // Blank table par clean message
            }
        });

    });
</script>
<script>
    // 1. Category change par Projects fetch karna
    // Category Change Event
    $(document).on('change', '#quality_audit_category_id', function() {
        var category_id = $(this).val();
        var projectSelect = $('#project_id');
        var auditStageSelect = $('#audit_stage');

        // Reset Dropdowns & Fields
        projectSelect.html('<option value="" selected disabled>Loading projects...</option>');
        auditStageSelect.html('<option value="" selected disabled>Loading stages...</option>');
        $('#lead_department_id').val('');
        $('#executing_department_id').val('');
        $('#cost').val('');
        $('#progress').val('');

        if (category_id) {
            $.ajax({
                url: '<?= base_url("tts/task/getProjectsByCategory"); ?>',
                type: 'POST',
                data: {
                    category_id: category_id
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {

                        // 1. Projects Dropdown Populate karein
                        if (response.data && response.data.length > 0) {
                            var projectOptions = '<option value="" selected disabled>Select Project</option>';
                            $.each(response.data, function(index, project) {
                                projectOptions += `<option value="${project.project_id}" 
                                            data-dept-name="${project.lead_department_name || ''}" 
                                            data-exec-name="${project.executing_agency_name || ''}" 
                                            data-cost="${project.proposed_tentative_cost || ''}" 
                                            data-progress="${project.physical_progress || ''}">
                                            ${project.project_title}
                                        </option>`;
                            });
                            projectSelect.html(projectOptions);
                        } else {
                            projectSelect.html('<option value="" selected disabled>No Projects Mapped</option>');
                        }

                        // 2. Audit Stage Steps Dropdown Populate karein
                        if (response.steps && response.steps.length > 0) {
                            var stageOptions = '<option value="" selected disabled>Select Audit Stage</option>';
                            $.each(response.steps, function(index, step) {
                                stageOptions += `<option value="${step.id}">${step.step_name}</option>`;
                            });
                            auditStageSelect.html(stageOptions);
                        } else {
                            auditStageSelect.html('<option value="" selected disabled>No Stages Found</option>');
                        }

                    }
                },
                error: function() {
                    projectSelect.html('<option value="" selected disabled>Error loading data</option>');
                    auditStageSelect.html('<option value="" selected disabled>Error loading stages</option>');
                }
            });
        } else {
            projectSelect.html('<option value="" selected disabled>Select Project</option>');
            auditStageSelect.html('<option value="" selected disabled>Select Audit Stage</option>');
        }
    });

    // 2. Project select hone par Baaki Details Auto-fill karna
    $(document).on('change', '#project_id', function() {
        var selectedOption = $(this).find('option:selected');

        $('#lead_department_id').val(selectedOption.data('dept-name'));
        $('#executing_department_id').val(selectedOption.data('exec-name'));
        $('#cost').val(selectedOption.data('cost'));
        $('#progress').val(selectedOption.data('progress'));

      
    });

  

   $(document).ready(function() {

    // -------------------------------------------------------------
    // 1. Helper Function: Safe Select2 Initialization with Search
    // -------------------------------------------------------------
    function initUserSelect2() {
        // Dropdown instance pehle se ho toh reset karein
        if ($('#user_id').hasClass("select2-hidden-accessible")) {
            $('#user_id').select2('destroy');
        }

        // Search enabled Select2 initialize karein
        $('#user_id').select2({
            dropdownParent: $('#dynamicModal'), // Modal ke andar search box active aur clickable rakhne ke liye
            placeholder: "Search & Select Users",
            allowClear: true,
            width: '100%'
        });
    }

    // Modal Display setup
    $('#dynamicModal').on('shown.bs.modal', function () {
        initUserSelect2();
    });

    // Modal Content Load Helper
    function loadModalForm(callback) {
        $('#dynamicModalBody').html(`
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="mt-2 text-muted">Loading form...</p>
            </div>
        `);
        $('#dynamicModal').modal('show');

        $.ajax({
            type: "POST",
            url: '<?= base_url('tts/task/QualityAuditForm'); ?>',
            success: function(response) {
                $('#dynamicModalBody').html(response);
                initUserSelect2(); // Form DOM mein aane ke baad Select2 Init
                if (typeof callback === "function") callback();
            },
            error: function() {
                $('#dynamicModalBody').html('<div class="alert alert-danger">Failed to load form.</div>');
            }
        });
    }

    // -------------------------------------------------------------
    // 2. ADD BUTTON CLICK
    // -------------------------------------------------------------
    $('#openAddQualityAuditPlanModal').on('click', function(e) {
        e.preventDefault();
        $('#dynamicModalLabel').text('Add Quality Audit Plan');
        
        loadModalForm(function() {
            // Form clear karein
            $('#user_id').val([]).trigger('change');
            $('#inspectionPlanForm button[type="submit"]').html('<i class="fa-solid fa-floppy-disk mr-2"></i>Save Quality Audit Plan');
        });
    });

    // -------------------------------------------------------------
    // 3. EDIT BUTTON CLICK
    // -------------------------------------------------------------
    $(document).on('click', '.editAuditPlanBtn', function() {
        var plan_id = $(this).data('id');
        $('#dynamicModalLabel').text('Edit Quality Audit Plan');

        loadModalForm(function() {
            // Data fetch AJAX request
            $.ajax({
                url: '<?= base_url("tts/task/get_audit_plan_by_id"); ?>',
                type: 'POST',
                data: { id: plan_id },
                dataType: 'json',
                success: function(res) {
                    if (res.status === 'success') {
                        var d = res.data;

                        // Fill inputs
                        $('#audit_plan_id').val(d.id);
                        $('#start_date').val(d.start_date);
                        $('#end_date').val(d.end_date);

                        // Trigger Category Change for dependent projects
                        $('#quality_audit_category_id').val(d.quality_audit_category_id).trigger('change');

                        // Project & Users set with delay for dynamic dynamic AJAX options
                        setTimeout(function() {
                            $('#project_id').val(d.project_id).trigger('change');
                            $('#audit_stage').val(d.audit_stage_id);

                            // --- USERS SELECTION FIX ---
                            if (d.assigned_users && d.assigned_users.length > 0) {
                                // Integer IDs ko String mein Convert karein (Required for Select2)
                                var userIds = d.assigned_users.map(function(id) {
                                    return String(id);
                                });
                                $('#user_id').val(userIds).trigger('change');
                            } else {
                                $('#user_id').val([]).trigger('change');
                            }
                        }, 500);

                        $('#inspectionPlanForm button[type="submit"]').html('<i class="fa-solid fa-pen-to-square mr-2"></i>Update Quality Audit Plan');
                    } else {
                        Swal.fire('Error', res.message, 'error');
                    }
                }
            });
        });
    });

    // -------------------------------------------------------------
    // 4. FORM SUBMIT (Handles Add & Edit Both)
    // -------------------------------------------------------------
    $(document).on('submit', '#inspectionPlanForm', function(e) {
        e.preventDefault();

        var form = $(this);
        var submitBtn = form.find('button[type="submit"]');

        submitBtn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin mr-2"></i>Processing...');

        $.ajax({
            url: '<?= base_url("tts/task/save_audit_plan"); ?>',
            type: 'POST',
            data: form.serialize(),
            dataType: 'json',
            success: function(response) {
                submitBtn.prop('disabled', false);

                if (response.status === 'success') {
                    $('#dynamicModal').modal('hide');

                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(function() {
                        location.reload(); // Success ke baad table update ke liye
                    });

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        html: response.message
                    });
                }
            },
            error: function() {
                submitBtn.prop('disabled', false);
                Swal.fire({
                    icon: 'error',
                    title: 'Server Error',
                    text: 'Something went wrong. Please try again.'
                });
            }
        });
    });

    // -------------------------------------------------------------
    // 5. DELETE BUTTON CLICK
    // -------------------------------------------------------------
     $(document).on('click', '.deleteAuditPlanBtn', function(e) {
        e.preventDefault();
        
        var plan_id = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "You want to delete this Quality Audit Plan?",
            type: 'warning',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then(function(result) {
            
            var isConfirmed = false;
            if (typeof result === 'object' && result !== null) {
                isConfirmed = result.value || result.isConfirmed;
            } else if (result === true) {
                isConfirmed = true;
            }

            if (isConfirmed) {
                $.ajax({
                    url: '<?= base_url("tts/task/delete_audit_plan"); ?>',
                    type: 'POST',
                    data: { id: plan_id },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                title: 'Deleted!',
                                text: response.message,
                                type: 'success',
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(function() {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error!', response.message || 'Unable to delete.', 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error:", error);
                        Swal.fire('Server Error!', 'Something went wrong on the server.', 'error');
                    }
                });
            }
        });
    });
});
</script>
</body>

</html>