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
                       Agency Wise NoC/Dependency
                    </h2>
                    <div class="btn-toolbar">
                        <a href="<?php echo base_url('projectNocDependency/nocdependencylist');?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i>
                            <span class="btn-text">Back</span>
                        </a> 
                        <button class="btn btn-info btn-sm " id="projectMonitoringListZoomBtn">
                            <i class="fa fa-expand mr-1" id="projectMonitoringListZoomIcon"></i><span class="btn-text">Full Screen</span>
                        </button>
                    </div>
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

            function loadProjectStatusReport() {
                $('#page-loader').fadeIn();
                var department_id = $('#department_id').val();
                var dependency_department_id = $('#dependency_department_id').val();
                var project_id = $('#project_id').val();
                var type_id = $('#type_id').val();
                var status_id = $('#status_id').val();
                $.ajax({
                    url: "<?= base_url('ProjectNocDependency/agencywisenocdependencylistAjax') ?>",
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
                        table = $('#MainTableId').DataTable({
                            scrollX: true,
                            scrollCollapse: true,
                            paging: false, // optional: show all rows
                            fixedColumns: {
                                leftColumns: 5
                            },
                            columnDefs: [
                                { targets: 1, width: '100px' } ,// 
                                { targets: 2, width: '100px' } // 
                            ],
                             dom: 'Bfrtip',
                              buttons: ['excelHtml5']
                        });
                    },
                    error: function(xhr, status, error) {
                        console.log("Error: ", error);
                        $('#ajaxDataTableRecord').html("<div class='alert alert-danger'>Unable to load data.</div>");
                        $('#page-loader').fadeOut('slow');
                    }
                });

            }

        });


        $(document).on('click', '.open-dependency-modal', function() {
            $('#page-loader').fadeIn();
            var noc_type = $(this).data('noc_type');
            var dependency = $(this).data('dependency');
            var executing = $(this).data('executing');
            $('#dependencyModalBody').html('Loading...');
            $.ajax({
                url: '<?= base_url("ProjectNocDependency/agencywisenocdependecyonclickAjax") ?>',
                type: 'POST',
                data: {
                    noc_type: noc_type,
                    dependency: dependency,
                    executing: executing
                },
                success: function(response) {
                      if ($.fn.DataTable.isDataTable('#modalPopupTable')) {
                            $('#modalPopupTable').DataTable().destroy();
                        }
                        $('#dependencyModalBody').html(response);
                        $('#page-loader').fadeOut('slow');
                        table = $('#modalPopupTable').DataTable({
                              paging: false,
                              dom: 'Bfrtip',
                              buttons: ['excelHtml5']
                        });                    
                },
                error: function() {
                    $('#dependencyModalBody').html('<div class="alert alert-danger">Error loading data</div>');
                     $('#page-loader').fadeOut('slow');
                }
            });
        });

         
    </script>


</body>

</html>