<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Noc/Dependecy</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/newDash.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/dashboard-new.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/project.css'); ?>" />
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>
</head>

<body>

    <?php $this->load->view('common/dashheader'); ?>
    <div class="main-view-area zoom-section" id="projectMonitoringListZoomSection">
        <div class="page-header-view py-2 mb-3">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>
                        NoC/Dependency
                    </h2>
                    <div class="btn-toolbar">
                        <a href="<?php echo base_url('projectNocDependency/agencywisenocdependency');?>" class="btn btn-primary btn-sm"><i class="fas fa-building"></i> <span class="btn-text">Agency Wise Summary</span> </a>
                        <a href="<?php echo base_url('projectNocDependency/projectwisenocdependency');?>" class="btn btn-warning btn-sm"> <i class="fas fa-project-diagram"></i> <span class="btn-text">Project Wise Summary</span> </a>
                        <button class="btn btn-info btn-sm " id="projectMonitoringListZoomBtn">
                            <i class="fa fa-expand mr-1" id="projectMonitoringListZoomIcon"></i><span class="btn-text">Full Screen</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="main-body-content">
                <div id="getnocdependencyOnCount">
                </div>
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

                                            <div class="col-lg-3 col-sm-4 col-12 ">
                                                <div class="form-group">
                                                    <label for="dependency_department_id"><?= $this->lang->line('dependency_on_department') ?></label>
                                                    <div class="multiple-selection-dropdown">
                                                        <select class="form-control filter-field" id="dependency_department_id" name="dependency_department_id">
                                                            <?php if (!empty($NocDependencyDpartmentList)) { ?>
                                                                <option value=""><?= $this->lang->line('dependency_on_department') ?></option>
                                                                <?php foreach ($NocDependencyDpartmentList as $DependendAgencyVal) { ?>
                                                                    <option value="<?= $DependendAgencyVal->dependency_department_id; ?>">
                                                                        <?= getAgencyNameById($DependendAgencyVal->dependency_department_id); ?></option>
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

                                            <div class="col-lg-3 col-sm-4 col-12">
                                                <div class="form-group">
                                                    <label for="type_id"><?= $this->lang->line('type') ?></label>
                                                    <div class="multiple-selection-dropdown">
                                                        <select class="form-control filter-field" id="type_id" name="type_id">
                                                            <?php if (!empty($noc_type)) { ?>
                                                                <option value=""><?= $this->lang->line('type') ?></option>
                                                                <?php foreach ($noc_type as $noc_typeVal) { ?>
                                                                    <option value="<?php echo $noc_typeVal->id; ?>">
                                                                        <?php echo $noc_typeVal->noc_type_name; ?></option>
                                                            <?php }
                                                            } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 col-sm-4 col-12">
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
                                            </div>
                                            <div class="col-lg-12 col-12">
                                                <div class="form-group btn-toolbar filter-form-btn mt-0 justify-content-end">
                                                    <!-- <button type="button" class="btn btn-primary">Search</button> -->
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
                <!-- ./filter -->



                <div class="card shadow rounded-4 border-none">
                    <div class="card-body zoom-content p-1 monitoring-list-view">
                        <?php if (!empty($this->session->flashdata('message'))) { ?>
                            <div class="alert alert-primary alert-dismissable" role="alert">
                                <?php echo $this->session->flashdata('message');
                                unset($_SESSION['message']); ?>
                            </div>
                        <?php  } ?>
                        

                             <div  id="ajaxDataTableRecord"> 
                            </div>  
                    </div>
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
    <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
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

            $('#projectMonitoringListZoomBtn').on('click', function() {
                $('#projectMonitoringListZoomSection').toggleClass('fullscreen');
                $('#projectMonitoringListZoomIcon').toggleClass('fa-expand fa-compress');
            });

            $('.filter-field').on('change', function() {
                loadProjectStatusReport();
            });

            loadProjectStatusReport();
            getnocdependencyOnCount();

            function loadProjectStatusReport() {
                $('#page-loader').fadeIn();

                var department_id = $('#department_id').val();
                var dependency_department_id = $('#dependency_department_id').val();
                var project_id = $('#project_id').val();
                var type_id = $('#type_id').val();
                var status_id = $('#status_id').val();

                $.ajax({
                    url: "<?= base_url('ProjectNocDependency/nocdependencylistAjax') ?>",
                    type: "POST",
                    data: {
                        department_id: department_id,
                        dependency_department_id: dependency_department_id,
                        project_id: project_id,
                        type_id: type_id,
                        status_id: status_id
                    },
                    success: function(response) {
                        if ($.fn.DataTable.isDataTable('#MainTableId')) {
                            $('#MainTableId').DataTable().destroy();
                        }
                        $('#ajaxDataTableRecord').html(response);
                        $('#page-loader').fadeOut('slow');

                        var table = $('#MainTableId').DataTable({
                            scrollX: true,
                            scrollY: "500px",
                            scrollCollapse: true,
                            paging: false,
                            fixedHeader: true,
                            autoWidth: false,
                            dom: 'Bfrtip',
                            buttons: [{
                                extend: 'excelHtml5',
                                text: 'Export to Excel',
                                title: 'NOC & Dependency List',
                                className: 'ct__btn btn btn-primary export-excel-btn',
                                exportOptions: {
                                    columns: ':visible'
                                }
                            }],
                            deferRender: true,
                            fixedColumns: {
                                leftColumns: 4
                            },
                           columnDefs: [
                                { targets: 3, width: '300px' } // ✅ Only Project column fixed
                            ]

                        });


                    },
                    error: function(xhr, status, error) {
                        console.log("Error: ", error);
                        $('#ajaxDataTableRecord').html("<div class='alert alert-danger'>Unable to load data.</div>");
                        $('#page-loader').fadeOut('slow');
                    }
                });
                    $('#MainTableId thead th:nth-child(4), #MainTableId tbody td:nth-child(4)').css('min-width', '300px');

            }


            function getnocdependencyOnCount() {
                $('#page-loader').fadeIn();

                var department_id = $('#department_id').val();
                var dependency_department_id = $('#dependency_department_id').val();
                var project_id = $('#project_id').val();
                var type_id = $('#type_id').val();
                var status_id = $('#status_id').val();
                $.ajax({
                    url: "<?= base_url('ProjectNocDependency/getnocdependencyOnCount') ?>",
                    type: "POST",
                    data: {
                        department_id: department_id,
                        dependency_department_id: dependency_department_id,
                        project_id: project_id,
                        type_id: type_id,
                        status_id: status_id
                    },
                    success: function(response) {
                        console.log(response)
                        $('#getnocdependencyOnCount').html(response);
                        $('#page-loader').fadeOut('slow');
                    },
                });
            }
        });
    </script>


</body>

</html>