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
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>
</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main>
        <div class="page-header-view py-2 mb-3">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>Officer Wise Inspection Summary </h2>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="main-body-content">

                <div class="card shadow-none rounded-4 simastha-card mb-3">
                    <div class="card-body p-2">
                        <div class="accordion filter-accordian dark-accordian-title" id="accordionSidebarCount">
                            <a class="accordian-btn collapsed" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCount" aria-expanded="false" aria-controls="collapseFilterCount">
                                <i class="fas fa-search"></i>
                                <span>Search</span>
                            </a>
                            <div id="collapseFilterCount" class="collapse" aria-labelledby="headingFilterCount" data-parent="#accordionSidebarCount">
                                <div class="filter-accordian-content">
                                    <div class="counter-dashboard-card form-layout form-group-label">
                                        <div class="row">
                                            <div class="col-lg-3 col-sm-4 col-12">
                                                <div class="form-group">
                                                    <label for="department_id"><?= $this->lang->line('department') ?>/<?= $this->lang->line('agency') ?></label>
                                                    <div class="multiple-selection-dropdown">
                                                        <select class="form-control filter-field" id="department_id" name="department_id">
                                                            <?php if (!empty($department_agencies)) { ?>
                                                                <option value=""><?= $this->lang->line('department') ?></option>
                                                                <?php foreach ($department_agencies as $dptVal) { ?>
                                                                    <option value="<?php echo $dptVal->agency_id; ?>">
                                                                        <?php echo $dptVal->agency_name; ?></option>
                                                            <?php }
                                                            } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 col-sm-4 col-12">
                                                <div class="form-group">
                                                    <label for="project_id"><?= $this->lang->line('project') ?></label>
                                                    <div class="multiple-selection-dropdown">
                                                        <select class="form-control filter-field" id="project_id" name="project_id">
                                                            <?php if (!empty($project_data)) { ?>
                                                                <option value=""><?= $this->lang->line('project') ?></option>
                                                                <?php foreach ($project_data as $projectData) { ?>
                                                                    <option value="<?php echo $projectData->project_id; ?>">
                                                                        <?php echo $projectData->project_title; ?></option>
                                                            <?php }
                                                            } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>



                                            <!-- <div class="col-lg-3 col-sm-4 col-12">
                                                <div class="form-group">
                                                    <label for="status_id"><?= $this->lang->line('status') ?></label>
                                                    <div class="multiple-selection-dropdown">
                                                        <select class="form-control filter-field" id="status_id" name="status_id">
                                                            <option value=""><?= $this->lang->line('status') ?></option>
                                                            <option value="0">Pending</option>
                                                            <option value="1">Completed</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div> -->
                                            <div class="col-lg-12 col-12">
                                                <div class="form-group btn-toolbar filter-form-btn mt-0 justify-content-end">

                                                    <button type="button" class="btn btn-primary" onclick="projectAllotmentList()"> Search </button>
                                                   <button type="button" class="btn btn-secondary" onclick="location.reload();"><?= $this->lang->line('clear') ?></button>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow rounded-4 border-none">
                    <div class="card-body zoom-content p-1 monitoring-list-view">
                        <?php if (!empty($this->session->flashdata('message'))) { ?>
                            <div class="alert alert-primary alert-dismissable" role="alert">
                                <?php echo $this->session->flashdata('message');
                                unset($_SESSION['message']); ?>
                            </div>
                        <?php  } ?>


                        <div class="table-responsive table-grid-view mobile-table-view " id="ajaxDataTableRecord">

                        </div>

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
           function projectAllotmentList() {
                $('#page-loader').fadeIn(); // Show loader
                var department_id = $('#department_id').val();
                var project_id = $('#project_id').val();

                $.ajax({
                    url: "<?= base_url('ProjectInspection/userInspectionReportList') ?>",
                    type: "POST",
                    data: {
                        department_id: department_id, // Replace with actual filter input values
                        project_id: project_id,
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
        
        $(document).ready(function() {
            // Call on page load or button click, depending on your need
            projectAllotmentList();

         
           });
        $(document).on('click', '.view-inspections', function() {
            var projectId = $(this).data('project');
            var type = $(this).data('type');
            var userId = $(this).data('officer');

            $('#inspectionModalLabel').text(type.charAt(0).toUpperCase() + type.slice(1) + ' Inspection Details');
            $('#inspectionDetails').html('<p class="text-center">Loading...</p>');

            $.ajax({
                url: '<?= base_url("ProjectInspection/getInspectionDetails"); ?>', // Your controller function
                type: 'POST',
                data: {
                    project_id: projectId,
                    type: type,
                    userId: userId
                },
                success: function(response) {
                    $('#inspectionDetails').html(response);
                },
                error: function() {
                    $('#inspectionDetails').html('<p class="text-danger text-center">Error loading data.</p>');
                }
            });
        });
    </script>



</body>

</html>