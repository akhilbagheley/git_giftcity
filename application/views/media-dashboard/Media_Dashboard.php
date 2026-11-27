<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title><?= $this->lang->line('project_meta_tittle') ?> Media Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/dashhead'); ?>
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="https://simhasthpmis.in/new_assets/css/owl.carousel.min.css" rel="stylesheet" />
    <link href="https://simhasthpmis.in/new_assets/css/owl.theme.default.min.css" rel="stylesheet" />
    <link href="https://simhasthpmis.in/new_assets/css/glightbox.min.css" rel="stylesheet" />

    <style>
        .btn-group .btn {
            padding: 5px 10px !important;
            font-size: 12px !important;
            height: 32px !important;
            line-height: 1.2 !important;
            text-overflow: ellipsis;
            overflow: hidden;
            white-space: nowrap;
        }

        .multiselect {
            width: 100% !important;
        }

        .btn-group {
            width: 100% !important;
        }
    </style>

</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main>
        <div class="main-view-area zoom-section" id="projectMonitoringListZoomSection">
            <div class="page-header-view py-2 mb-0">
                <div class="container-fluid">
                    <div class="page-top-title page-header m-0">
                        <h2>Media Dashboard </h2>
                        <div class="btn-toolbar">
                            <button class="btn btn-primary" id="searchFilterBtn">
                                <i class="fa fa-filter"></i><span class="btn-text">Filter</span>
                            </button>
                            <!-- <button class="btn btn-info" id="downloadPdfBtn">
                                <i class="fa fa-file-pdf"></i>
                                <span class="btn-text">Download PDF</span>
                            </button> -->
                        </div>
                    </div>
                    <!-- Breadcrumb menu -->
                </div>
            </div>

            <div class="review-serach-filter p-2 bg-light" id="searchFieldArea" style="display: none;">
                <div class="review-filter-container">
                    <div class="review-field">
                        <div class="multiple-selection-dropdown">
                            <label>District</label>
                            <select name="districts[]" class="form-control district_select" id="district_id" name="district_id" multiple onchange="Ajaxfilter()">
                                <!-- <option value="">District</option> -->
                                <?php if (!empty($districtList)) {
                                    foreach ($districtList as $dataVal) { ?>
                                        <option value="<?php echo $dataVal->district_id; ?>">
                                            <?php echo $dataVal->district_name; ?></option>
                                <?php }
                                } ?>
                            </select>
                        </div>
                    </div>

                    <div class="review-field">
                        <div class="multiple-selection-dropdown">
                            <label>Department</label>
                            <select class="form-control department_select" id="department_id" name="department_id" multiple onchange="Ajaxfilter()">
                                <?php if (!empty($departmentList)) {
                                    foreach ($departmentList as $dataVal) { ?>
                                        <option value="<?php echo $dataVal->department_id; ?>">
                                            <?php echo $dataVal->department; ?></option>
                                <?php }
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div class="review-field">
                        <div class="multiple-selection-dropdown">
                            <label>Agency</label>
                            <select class="form-control department_select" id="agency_id" name="agency_id" multiple onchange="Ajaxfilter()">
                                <?php if (!empty($agencyList)) {
                                    foreach ($agencyList as $dataVal) { ?>
                                        <option value="<?php echo $dataVal->agency_id; ?>">
                                            <?php echo $dataVal->agency; ?></option>
                                <?php }
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div class="review-field">
                        <div class="multiple-selection-dropdown">
                            <label>Project</label>
                            <select class="form-control department_select" id="project_id" name="project_id" multiple>
                                <?php if (!empty($projectList)) {
                                    foreach ($projectList as $dataVal) { ?>
                                        <option value="<?php echo $dataVal->project_id; ?>">
                                            <?php echo $dataVal->project_title; ?></option>
                                <?php }
                                } ?>
                            </select>
                        </div>
                    </div>
                    <!-- ./field -->

                    <div class="review-field btn-toolbar">
                        <button type="button" id="btnSearch" class="btn btn-primary" onclick="mediaDashboardAjax()">Search</button>
                        <button type="button" id="btnReset" class="btn btn-secondary" onclick="resetFilters()">Reset</button>
                    </div>
                </div>
                <a href="javascript:void(0);" class="close__btn" title="Close" id="closeFilter"><i class="fa fa-times"></i></a>
            </div>

            <div class="media-dashboard-page funds-report-cards" id="media_dashboard_ajax"> </div>

        </div>
    </main>
    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>
    <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>

    <!-- Add Highcharts -->
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/highcharts.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/exporting.js"> </script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/export-data.js"> </script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/accessibility.js"> </script>
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <!-- DataTables Buttons extension -->
    <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
    <script src="https://simhasthpmis.in/new_assets/js/owl.carousel.min.js"></script>
    <script src="https://simhasthpmis.in/new_assets/js/glightbox.min.js"></script>

    <script>
        var table;
        var $photoSlider = null;

        $(document).ready(function() {
            // Show the search filter section
            mediaDashboardAjax();

            $('[data-toggle="tab"]').on('shown.bs.tab', function() {
                if ($photoSlider) $photoSlider.trigger('refresh.owl.carousel');
                if ($photoSlider) $photoSlider.trigger('play.owl.autoplay', [3000]);
            });

            $('[data-toggle="tab"]').on('hide.bs.tab', function() {
                if ($photoSlider) $photoSlider.trigger('stop.owl.autoplay');
            });



            var dropdownConfigs = {
                '#district_id': 'Select District',
                '#department_id': 'Select Department',
                '#agency_id': 'Select Agency',
                '#project_id': 'Select Project',
            };

            $.each(dropdownConfigs, function(selector, placeholder) {
                $(selector).multiselect({
                    includeSelectAllOption: true,
                    enableFiltering: true,
                    enableCaseInsensitiveFiltering: true,
                    buttonWidth: '100%',
                    maxHeight: 250,
                    nonSelectedText: placeholder,
                    buttonText: function(options, select) {
                        if (options.length === 0) {
                            return placeholder;
                        }
                        // Always show count for compact display
                        return options.length + ' selected';
                    }
                });

                // Make button smaller and compact
                $(selector).siblings('.btn-group').css({
                    'width': '100%'
                }).find('.btn').css({
                    'width': '100%',
                    'padding': '5px 10px',
                    'font-size': '12px',
                    'min-height': 'auto',
                    'height': '32px',
                    'line-height': '1.2',
                    'text-overflow': 'ellipsis',
                    'overflow': 'hidden',
                    'white-space': 'nowrap'
                });
            });


            $('#searchFilterBtn').click(function() {
                $('#searchFieldArea').slideDown(300);
                $(this).prop('disabled', true); // disable button while open (optional)
            });

            // Close the search filter section
            $('#searchFieldArea').on('click', '#closeFilter', function() {
                $('#searchFieldArea').slideUp(300);
                $('#searchFilterBtn').prop('disabled', false);
            });
            $(document).on('click', '.fullscreen-btn', function() {
                var $btn = $(this);
                var targetSelector = $btn.data('fullscreen-target');
                var target = document.querySelector(targetSelector);


                if (!document.fullscreenElement) {
                    target.requestFullscreen();
                    $(target).addClass('is-fullscreen');
                    $btn.find('i')
                        .removeClass('fa-expand-arrows-alt')
                        .addClass('fa-compress-arrows-alt');
                    $btn.find('.btn-text').text('Exit Full Screen');
                } else {
                    document.exitFullscreen();
                }
            });

            $(document).on('fullscreenchange', function() {
                if (!document.fullscreenElement) {
                    $('.is-fullscreen').removeClass('is-fullscreen');
                    $('.fullscreen-btn').each(function() {
                        $(this).find('i')
                            .removeClass('fa-compress-arrows-alt')
                            .addClass('fa-expand-arrows-alt');
                        $(this).find('.btn-text').text('Full Screen');
                    });
                    $(window).trigger('resize');
                }
            });


        });
    </script>

    <script>
        function initCommonDataTable(title, tableId, countId = null, sumColumns = []) {
            // Destroy if already initialized
            if ($.fn.DataTable.isDataTable(tableId)) {
                $(tableId).DataTable().destroy();
            }
            let table = $(tableId).DataTable({
                pageLength: 17,
                orderCellsTop: true,
                dom: 'Blfrtip',
                buttons: [{
                    extend: 'excelHtml5',
                    text: `
                <i class="fa fa-file-excel"></i>
                <b class="tbl-text-btn">Export to Excel</b>
            `,
                    className: 'btn btn-export-pdf',
                    title: 'Project wise Photo Data',
                }],
                drawCallback: function() {
                    let api = this.api();
                    let intVal = function(i) {
                        return typeof i === 'string' ? i.replace(/[\$,]|<.*?>/g, '') * 1 : typeof i === 'number' ? i : 0;
                    };
                    sumColumns.forEach(function(colIdx) {
                        let total = api.column(colIdx, {
                                search: 'applied'
                            })
                            .data()
                            .reduce(function(a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);
                        $(`${countId} th`).eq(colIdx).html(total);
                    });
                }
            });

            return table;
        }

        var table = null;


        function initProjectStatusTable() {
            // console.log('🔧 Initializing project status table...');

            // Destroy existing DataTable if already initialized
            if ($.fn.DataTable.isDataTable('#projectStatusTable')) {
                // console.log('🗑️ Destroying existing table');
                $('#projectStatusTable').DataTable().clear().destroy();
            }

            table = $('#projectStatusTable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                lengthChange: true,
                pageLength: 10,

                scrollX: true,
                scrollY: 'calc(100vh - 240px)',
                scrollCollapse: true,

                fixedHeader: true,
                autoWidth: false,
                deferRender: true,

                columnDefs: [{
                        width: "60px",
                        targets: 0
                    },
                    {
                        width: "90px",
                        targets: 1
                    },
                    {
                        width: "150px",
                        targets: 2
                    },
                    {
                        width: "180px",
                        targets: 3
                    },
                    {
                        width: "250px",
                        targets: 4
                    },
                    {
                        width: "90px",
                        targets: 5
                    },
                    {
                        width: "100px",
                        targets: 6
                    },
                    {
                        width: "100px",
                        targets: 7
                    },
                    {
                        width: "100px",
                        targets: 8
                    },
                    {
                        width: "100px",
                        targets: 9
                    },
                    {
                        width: "100px",
                        targets: 10
                    },
                    {
                        width: "100px",
                        targets: 11
                    },
                    {
                        width: "100px",
                        targets: 12
                    },
                    {
                        width: "100px",
                        targets: 13
                    },
                    {
                        width: "100px",
                        targets: 14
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
                    title: 'Project wise Photo Data',
                    filename: 'Project_Photo_Data_' + new Date().getTime()
                }],

                initComplete: function() {
                    $('#projectStatusTable').css({
                        'table-layout': 'fixed',
                        'width': '100%'
                    });
                    // console.log('✅ Table initialized successfully');
                }
            });

            return table;
        }

        $.fn.dataTable.ext.errMode = 'none';


        window.projectWiseChart = null;
        window.agencyWiseChart = null;


        function renderAgencyWisePhotosChart(agencyNames, photoCounts) {

            if (!document.getElementById('agencyWisePhotosChart')) {
                // console.error('agencyWisePhotosChart div not found');
                return;
            }

            let combinedData = agencyNames.map((name, index) => ({
                name: name,
                photos: parseInt(photoCounts[index]) || 0
            }));

            combinedData.sort((a, b) => b.photos - a.photos);

            agencyNames = combinedData.map(item => item.name);
            photoCounts = combinedData.map(item => item.photos);

            if (window.agencyWiseChart) {
                // console.log(' Destroying old agency chart');
                window.agencyWiseChart.destroy();
            }

            // console.log('Creating new agency chart...');

            window.agencyWiseChart = Highcharts.chart('agencyWisePhotosChart', {
                chart: {
                    type: 'column',
                    backgroundColor: '#ffffff',
                    scrollablePlotArea: {
                        minWidth: agencyNames.length * 60,
                        scrollPositionX: 0
                    },
                    events: {
                        load: function() {
                            if (this.scrollingContainer) {
                                this.scrollingContainer.addClass('custom_scrollbar');
                            }
                        }
                    }
                },

                title: {
                    text: 'Agency wise Photos',
                    style: {
                        fontSize: '16px',
                        fontWeight: 'bold',
                        color: '#333'
                    }
                },

                xAxis: {
                    categories: agencyNames,
                    labels: {
                        rotation: -45
                    },
                    lineColor: '#ddd',
                    scrollbar: {
                        enabled: true
                    }
                },

                yAxis: {
                    min: 0,
                    title: {
                        text: 'Total Photos'
                    },
                    gridLineColor: '#ddd'
                },

                plotOptions: {
                    pointWidth: 35,
                    column: {
                        dataLabels: {
                            enabled: true,
                            style: {
                                fontSize: '11px',
                                fontWeight: 'bold'
                            }
                        },
                        borderWidth: 0
                    }
                },

                series: [{
                    name: 'Photos',
                    data: photoCounts,
                    color: '#bece30ff'
                }],

                credits: {
                    enabled: false
                },
                exporting: {
                    enabled: true,
                    buttons: {
                        contextButton: {
                            menuItems: ['viewFullscreen', 'printChart', 'separator', 'downloadPNG', 'downloadJPEG', 'downloadPDF', 'downloadSVG', 'downloadXLS', 'downloadCSV']
                        }
                    }
                }
            });

            // console.log('Agency chart created successfully');
            // console.log('Chart object:', window.agencyWiseChart);
        }

        function renderProjectWisePhotosChart(projectNames, projectPhotos, projectIDs) {
            // console.log('renderProjectWisePhotosChart called');

            if (!document.getElementById('projectWisePhotosChart')) {
                // console.error('projectWisePhotosChart div not found');
                return;
            }

            let combinedData = projectNames.map((name, index) => ({
                name: name,
                photos: Number(projectPhotos[index]) || 0,
                ids: projectIDs[index]
            }));

            combinedData.sort((a, b) => b.photos - a.photos);

            projectNames = combinedData.map(item => item.name);
            projectPhotos = combinedData.map(item => ({
                y: item.photos,
                ids: item.ids
            }));
            if (window.projectWiseChart) {
                // console.log('🗑️ Destroying old project chart');
                window.projectWiseChart.destroy();
            }

            // console.log('🎨 Creating new project chart...');

            window.projectWiseChart = Highcharts.chart('projectWisePhotosChart', {
                chart: {
                    type: 'column',
                    backgroundColor: '#ffffff',
                    scrollablePlotArea: {
                        minWidth: projectNames.length * 60,
                        scrollPositionX: 0
                    },
                    events: {
                        load: function() {
                            if (this.scrollingContainer) {
                                this.scrollingContainer.addClass('custom_scrollbar');
                            }
                        }
                    }
                },

                title: {
                    text: 'Project wise Photos',
                    style: {
                        fontSize: '16px',
                        fontWeight: 'bold',
                        color: '#333'
                    }
                },

                xAxis: {
                    categories: projectNames,
                    labels: {
                        useHTML: true,
                        style: {
                            whiteSpace: 'nowrap',
                            textOverflow: 'ellipsis',
                            overflow: 'hidden',
                            width: '140px',
                            display: 'inline-block'
                        }
                    },
                    lineColor: '#ccc'
                },

                tooltip: {
                    useHTML: true,
                    formatter: function() {
                        return `<b>${this.x}</b><br>Photos: ${this.y}`;
                    }
                },

                yAxis: {
                    min: 0,
                    title: {
                        text: ''
                    },
                    gridLineColor: '#ddd'
                },

                plotOptions: {
                    column: {
                        pointWidth: 35,
                        cursor: 'pointer',
                        borderWidth: 0,
                        dataLabels: {
                            enabled: true,
                            style: {
                                fontSize: '11px',
                                fontWeight: 'bold'
                            }
                        },
                        point: {
                            events: {
                                click: function() {
                                    let p_id = this.options.ids;

                                    let $modal = $('#myModal2');
                                    $modal.find('.modal-title').text('Project photo');
                                    $modal.find('.modal-body').html('<p>Loading list of Project Photos...</p>');
                                    $modal.modal('show');

                                    $.ajax({
                                        url: '<?= base_url("ProjectListingAjax/ajaxGetProjectPhotos") ?>',
                                        type: 'POST',
                                        data: {
                                            project_id: p_id
                                        },
                                        success: function(response) {
                                            $modal.find('.modal-body').html(response || '<p>No photos found for this project.</p>');
                                        },
                                        error: function(xhr, status, error) {
                                            $modal.find('.modal-body').html('<p>Error: ' + error + '</p>');
                                        }
                                    });
                                }
                            }
                        }
                    }
                },

                series: [{
                    name: 'Photos',
                    data: projectPhotos,
                    color: '#3ca7ff'
                }],

                credits: {
                    enabled: false
                },
                exporting: {
                    enabled: true,
                    buttons: {
                        contextButton: {
                            menuItems: ['viewFullscreen', 'printChart', 'separator', 'downloadPNG', 'downloadJPEG', 'downloadPDF', 'downloadSVG', 'downloadXLS', 'downloadCSV']
                        }
                    }
                }
            });

            // console.log('✅ Project chart created successfully');
            // console.log('Chart object:', window.projectWiseChart);
        }


        $(document).on('click', '.download-project-excel', function(e) {
            e.preventDefault();
            // console.log('🖱️ Project Excel button clicked');
            // console.log('window.projectWiseChart:', window.projectWiseChart);

            if (window.projectWiseChart) {
                // console.log('✅ Downloading project chart...');
                window.projectWiseChart.downloadXLS();
            } else {
                alert('Project chart not loaded. Please refresh the page.');
                console.error('❌ Project chart is null');
            }
        });

        $(document).on('click', '.download-agency-excel', function(e) {
            e.preventDefault();
            // console.log('🖱️ Agency Excel button clicked');
            // console.log('window.agencyWiseChart:', window.agencyWiseChart);

            if (window.agencyWiseChart) {
                // console.log('✅ Downloading agency chart...');
                window.agencyWiseChart.downloadXLS();
            } else {
                alert('Agency chart not loaded. Please refresh the page.');
                console.error('❌ Agency chart is null');
            }
        });
    </script>

    <script>
        function Ajaxfilter() {
            loader(1);
            var district_id = $('#district_id').val();
            var department_id = $('#department_id').val();
            var agency_id = $('#agency_id').val();
            var project_id = $('#project_id').val();

            // console.log('🔍 Ajaxfilter called');
            // console.log('Selected - District:', district_id, 'Department:', department_id, 'Agency:', agency_id, 'Project:', project_id);

            var type = '';


            //  DISTRICT SELECTED
            if (district_id && district_id.length > 0 && (!department_id || department_id.length === 0) && (!agency_id || agency_id.length === 0) && (!project_id || project_id.length === 0)) {
                type = 'department';
                // console.log(' DEPARTMENT (Only district selected)');
            }

            //  DISTRICT + DEPARTMENT SELECTED
            else if (district_id && district_id.length > 0 && department_id && department_id.length > 0 && (!agency_id || agency_id.length === 0) && (!project_id || project_id.length === 0)) {
                type = 'agency';
                // console.log(' AGENCY (District + Department selected)');
            }

            //  DISTRICT + DEPARTMENT + AGENCY SELECTED
            else if (district_id && district_id.length > 0 && department_id && department_id.length > 0 && agency_id && agency_id.length > 0 && (!project_id || project_id.length === 0)) {
                type = 'project';
                // console.log('PROJECT (District + Department + Agency selected)');
            }


            // ONLY DEPARTMENT SELECTED (No district)
            else if ((!district_id || district_id.length === 0) && department_id && department_id.length > 0 && (!agency_id || agency_id.length === 0) && (!project_id || project_id.length === 0)) {
                type = 'agency';
                console.log('AGENCY (Only department selected)');
            }

            //  ONLY AGENCY SELECTED (No district/department)
            else if ((!district_id || district_id.length === 0) && (!department_id || department_id.length === 0) && agency_id && agency_id.length > 0 && (!project_id || project_id.length === 0)) {
                type = 'project';
                // console.log('PROJECT (Only agency selected)');
            }

            //  DEPARTMENT + AGENCY SELECTED (No district)
            else if ((!district_id || district_id.length === 0) && department_id && department_id.length > 0 && agency_id && agency_id.length > 0 && (!project_id || project_id.length === 0)) {
                type = 'project';
                // console.log(' PROJECT (Department + Agency selected)');
            } else if (district_id.length === 0 && department_id.length === 0 && agency_id.length === 0) {
                type = 'reset';
            } else if (project_id && project_id.length > 0) {
                // console.log('⚠️ Project already selected - Checking if we need to reset it');

                if (district_id && district_id.length > 0 && department_id && department_id.length > 0 && agency_id && agency_id.length > 0) {
                    // console.log('✅ All parent selections valid - keeping project');
                    loader(0);
                    return false;
                } else {
                    // console.log('🔄 Resetting project due to parent change');
                    $('#project_id').val([]).multiselect('rebuild');
                    loader(0);
                    return false;
                }
            } else {
                // console.warn('No type determined - Invalid selection combination');
                return false;
            }

            // console.log('Sending AJAX request...');

            $.ajax({
                type: 'POST',
                url: "<?= base_url('MediaDashboard/filterAjax') ?>",
                dataType: 'json',
                data: {
                    district_id: district_id,
                    department_id: department_id,
                    agency_id: agency_id,
                    project_id: project_id,
                    type: type
                },
                success: function(response) {


                    if (type === 'department') {
                        // console.log(' Updating: Department, Agency, Project dropdowns');
                        $('#department_id').html(response.department).multiselect('rebuild');
                        $('#agency_id').html(response.agency).multiselect('rebuild');
                        $('#project_id').html(response.project).multiselect('rebuild');
                    } else if (type === 'agency') {
                        // console.log('Updating: Agency, Project dropdowns');
                        $('#agency_id').html(response.agency).multiselect('rebuild');
                        $('#project_id').html(response.project).multiselect('rebuild');
                    } else if (type === 'project') {
                        // console.log('Updating: Project dropdown');
                        $('#project_id').html(response.project).multiselect('rebuild');
                    }

                },
                error: function(xhr, status, error) {
                    console.error('❌ AJAX Error:', error);
                    console.error('Status:', status);
                    console.error('Response:', xhr.responseText);
                    alert('Error loading data: ' + error);
                },
                complete: function() {
                    loader(0);
                }
            });

        }

        function resetFilters() {
            loader(1);
            $.ajax({
                type: 'POST',
                url: "<?= base_url('MediaDashboard/filterAjax') ?>",
                dataType: 'json',
                data: {
                    type: 'reset'
                },
                success: function(res) {
                    if (res.success) {
                        $('#district_id').html(res.district);
                        $('#department_id').html(res.department);
                        $('#agency_id').html(res.agency);
                        $('#project_id').html(res.project);

                        // Destroy existing multiselect
                        $('#district_id, #department_id, #agency_id, #project_id').multiselect('destroy');

                        // Reinitialize with proper configuration
                        var dropdownConfigs = {
                            '#district_id': 'Select District',
                            '#department_id': 'Select Department',
                            '#agency_id': 'Select Agency',
                            '#project_id': 'Select Project',
                        };

                        $.each(dropdownConfigs, function(selector, placeholder) {
                            $(selector).multiselect({
                                includeSelectAllOption: true,
                                enableFiltering: true,
                                enableCaseInsensitiveFiltering: true,
                                buttonWidth: '100%',
                                maxHeight: 250,
                                nonSelectedText: placeholder,
                                buttonText: function(options, select) {
                                    if (options.length === 0) {
                                        return placeholder;
                                    }
                                    // Always show count for compact display
                                    return options.length + ' selected';
                                }
                            });

                            // Apply compact styling
                            $(selector).siblings('.btn-group').css({
                                'width': '100%'
                            }).find('.btn').css({
                                'width': '100%',
                                'padding': '5px 10px',
                                'font-size': '12px',
                                'min-height': 'auto',
                                'height': '32px',
                                'line-height': '1.2',
                                'text-overflow': 'ellipsis',
                                'overflow': 'hidden',
                                'white-space': 'nowrap'
                            });
                        });

                        // console.log('✅ Filters reset and reinitialized');
                        mediaDashboardAjax();
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Reset ERROR:', xhr.responseText);
                    alert('Reset failed');
                }
            });
            loader(0);
        }


        function mediaDashboardAjax() {
            loader(1);
            var district_id = $('#district_id').val();
            var department_id = $('#department_id').val();
            var agency_id = $('#agency_id').val();
            var project_id = $('#project_id').val();

            $.ajax({
                type: 'POST',
                data: {
                    district_id: district_id,
                    department_id: department_id,
                    agency_id: agency_id,
                    project_id: project_id,
                },
                url: "<?php echo base_url('MediaDashboard/mediaDashboarAjax') ?>",
                success: function(response) {
                    $('#media_dashboard_ajax').html(response._html);
                    initProjectStatusTable();
                    renderAgencyWisePhotosChart(response.agencyNames, response.photoCounts);
                    renderProjectWisePhotosChart(response.projectNames, response.projectPhotos, response.projectIDs);
                    loader(0);
                    photoAndVideoAjax();
                },
            });

        }

        function photoAndVideoAjax() {
            loader(1);
            var district_id = $('#district_id').val();
            var department_id = $('#department_id').val();
            var agency_id = $('#agency_id').val();
            var project_id = $('#project_id').val();

            $.ajax({
                type: 'POST',
                data: {
                    district_id: district_id,
                    department_id: department_id,
                    agency_id: agency_id,
                    project_id: project_id,
                },
                url: "<?php echo base_url('MediaDashboard/photoAndVideoAjax') ?>",
                success: function(response) {
                    $('#photoandVideo').html(response);
                    initializePhotoSlider();

                },
            });
            loader(0);
        }

        function initializePhotoSlider() {
            var $photoSlider = $(".photoSliderViewArea");

            // 1. Destroy existing instance if it exists (prevents initialization glitches)
            if ($photoSlider.hasClass('owl-loaded')) {
                $photoSlider.owlCarousel('destroy');
                $photoSlider.removeClass('owl-loaded');
            }

            // 2. Initialize Owl Carousel
            $photoSlider.owlCarousel({
                loop: true,
                margin: 15,
                nav: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 3000,
                autoplayHoverPause: true,
                navText: ["<i class='fa fa-chevron-left'></i>", "<i class='fa fa-chevron-right'></i>"], // Optional: Adds icons to buttons
                responsive: {
                    0: {
                        items: 1
                    },
                    576: {
                        items: 2
                    },
                    768: {
                        items: 3
                    },
                    992: {
                        items: 4
                    }
                }
            });
        }
        // function mediaDashboardAjax() {
        //     $.ajax({
        //         type: 'POST',
        //         url: "<?= base_url('MediaDashboard/mediaDashboarAjax') ?>",
        //         data: {
        //             district_id: $('#district_id').val(),
        //             department_id: $('#department_id').val(),
        //             agency_id: $('#agency_id').val(),
        //             project_id: $('#project_id').val()
        //         },
        //         dataType: 'json',
        //         success: function(response) {

        //             $('#media_dashboard_ajax').html(response._html);

        //             // ✅ SET GLOBAL VARIABLES
        //             window.agencyNames = response.agencyNames || [];
        //             window.photoCounts = response.photoCounts || [];
        //             window.projectNames = response.projectNames || [];
        //             window.projectPhotos = response.projectPhotos || [];
        //             window.projectIDs = response.projectIDs || [];

        //             // ✅ INIT CHARTS ONLY NOW
        //             initAgencyWisePhotosChart();
        //             initProjectWisePhotosChart();
        //         }
        //     });
        // }
        $('.download-agency-excel').off('click').on('click', function() {
            chart.downloadXLS();
        });
        $('.download-project-excel').off('click').on('click', function() {
            chart.downloadXLS();
        });

        // ==================== INDEPENDENT LOADPOPUP WITH ANY FILTERS ====================

        function loadPopup(el, config) {
            const $el = el ? $(el) : null;

            // Get context information from the clicked element
            let contextId = $el ? $el.data('id') : null;
            let contextType = $el ? $el.data('type') : null;
            const projectId = $el ? $el.data('projectid') : null;
            const days = $el ? $el.data('days') : null;

            // Detect context from element ID if data attributes are missing
            if (!contextType && $el) {
                const elementId = $el.attr('id');
                if (elementId === 'departmentsCard') {
                    contextType = 'department';
                } else if (elementId === 'agencyCard') {
                    contextType = 'agency';
                }
            }

            const modalId = config.modalId;
            const ajaxUrl = config.url;
            const title = config.title;
            const tableId = config.tableId || null;
            const countId = config.countId || null;
            const sumCols = config.sumColumns || [];
            const htmlKey = config.htmlKey || 'html';

            // Show loader
            $(`${modalId} .modal-title`).text(title);
            $(`${modalId} .modal-body`).html(`
             <div class="text-center p-4">
            <i class="fa fa-spinner fa-spin"></i> Loading...
            </div>
            `);
            $(modalId).modal('show');

            let postData = {};

            // Add context information
            if (contextType && contextId) {
                postData.context_type = contextType;
                postData.context_id = contextId;
            } else if (contextType) {
                postData.context_type = contextType;
            }

            if (projectId) postData.project_id = projectId;
            if (days) postData.days = days;

            // ✅ CRITICAL: Get ALL global filter values (whatever user selected)
            const district_id = $('#district_id').val();
            const department_id = $('#department_id').val();
            const agency_id = $('#agency_id').val();
            const project_id_f = $('#project_id').val();

            // ✅ Add ALL selected filters to postData (even if empty/null)
            if (district_id && district_id.length) {
                postData.district_id = district_id;
            }
            if (department_id && department_id.length) {
                postData.department_id = department_id;
            }
            if (agency_id && agency_id.length) {
                postData.agency_id = agency_id;
            }
            if (project_id_f && project_id_f.length) {
                postData.project_id = project_id_f;
            }



            $.ajax({
                url: ajaxUrl,
                type: 'POST',
                data: postData,
                dataType: 'json',

                success: function(res) {
                    // console.log('✅ AJAX Success:', res);

                    if (res.status === 1) {
                        $(`${modalId} .modal-body`).html(res[htmlKey]);
                        if (tableId) {
                            setTimeout(function() {
                                initCommonDataTable(title, tableId, countId, sumCols);
                            }, 100);
                        }
                    } else {
                        $(`${modalId} .modal-body`).html(
                            `<p class="text-danger"><strong>Error:</strong> ${res.msg}</p>`
                        );
                    }
                },
                error: function(xhr, status, error) {
                    console.error('❌ AJAX Error:', error);
                    $(`${modalId} .modal-body`).html(
                        `<p class="text-danger"><strong>Error loading data:</strong> ${error}</p>`
                    );
                }
            });
        }


        /**
         * Department Card Click
         */
        $(document).on('click', '#departmentsCard', function() {
            // console.log('📍 Department Card clicked');
            loadPopup(this, {
                modalId: '#myModal1',
                url: '<?= base_url("MediaDashboard/departmentAjax"); ?>',
                title: 'Department wise Media list',
                tableId: '#departementTable',
                countId: '#totalRow',
                sumColumns: [2, 3, 4, 5, 6, 7, 8, 9],
                htmlKey: 'projects_by_department_page'
            });
        });
        /**
         * Agency Card Click
         */
        $(document).on('click', '#agencyCard', function() {
            // console.log('📍 Agency Card clicked');
            loadPopup(this, {
                modalId: '#myModal1',
                url: '<?= base_url("MediaDashboard/agencyAjax"); ?>',
                title: 'Agency wise media list',
                tableId: '#agencyTable',
                countId: '#totalRow',
                sumColumns: [3, 4, 5, 6, 7, 8, 9, 10],
                htmlKey: 'projects_by_agency_page'
            });
        });
        /**
         * Project Count Click (from modal)
         */
        $(document).on('click', '.projectCount', function() {
            // console.log('📍 Project Count clicked');

            const $row = $(this).closest('tr');

            const department_id = $row.data('department-id');
            const agency_id = $row.data('agency-id');

            // ✅ Decide context ONLY ONCE
            if (agency_id) {
                // agency context
                $(this).data('type', 'agency');
                $(this).data('id', agency_id);
            } else if (department_id) {
                // department context
                $(this).data('type', 'department');
                $(this).data('id', department_id);
            }

            loadPopup(this, {
                modalId: '#myModal2',
                url: '<?= base_url("MediaDashboard/projectListAjax"); ?>',
                title: 'Projects wise media list',
                tableId: '#project_list_Status',
                countId: '',
                sumColumns: [],
                htmlKey: 'project_list_Department_list_page'
            });
        });
        /**
         * No Media Count Click
         */
        $(document).on('click', '.noMeidaCount', function() {
            // console.log('📍 No Media Count clicked');

            const $row = $(this).closest('tr');

            const department_id = $row.data('departmentId');
            const agency_id = $row.data('agencyId');

            // ✅ Set ONLY ONE context
            if (agency_id) {
                $(this).data('type', 'agency');
                $(this).data('id', agency_id);
            } else if (department_id) {
                $(this).data('type', 'department');
                $(this).data('id', department_id);
            }

            loadPopup(this, {
                modalId: '#myModal2',
                url: '<?= base_url("MediaDashboard/noMediaProjectWise"); ?>',
                title: 'No media update Project list',
                tableId: '#No_photo_update_project',
                countId: '',
                sumColumns: [],
                htmlKey: 'no_media_project_wise_page'
            });
        });


        /**
         * No Media Last 7 Days Count Click
         */
        $(document).on('click', '.noMeidaLast7DaysCount', function() {
            // console.log('📍 No Media Last 7 Days Count clicked');

            const $row = $(this).closest('tr');
            const department_id = $row.data('departmentId');
            const agency_id = $row.data('agencyId');

            if (agency_id) {
                // agency context
                $(this).data('type', 'agency');
                $(this).data('id', agency_id);
            } else if (department_id) {
                // department context
                $(this).data('type', 'department');
                $(this).data('id', department_id);
            }

            loadPopup(this, {
                modalId: '#myModal2',
                url: '<?= base_url("MediaDashboard/noMediaUpdatedInLast7Days"); ?>',
                title: 'Project where No Media Updated in Last 7 Days',
                tableId: '#meidia_uplaoded_status',
                countId: '#tableRow',
                sumColumns: [3, 4, 5],
                htmlKey: 'media_uploaded_since_7_15_days_list_page'
            });
        });

        /**
         * Total Project Card Click
         */
        $(document).on('click', '#totalProjectCard', function() {
            // console.log('📍 Total Project Card clicked');
            loadPopup(this, {
                modalId: '#myModal1',
                url: '<?= base_url("MediaDashboard/totalProjectAjax"); ?>',
                title: 'Total project wise photo',
                tableId: '#totalprojectTable',
                countId: '#totalRow',
                sumColumns: [5, 8, 9, 10, 11, 12, 13, 14],
                htmlKey: 'total_project_wise_photo_page'
            });
        });

        /**
         * Project Under Execution Card Click
         */
        $(document).on('click', '#projectUnderExecutionCard', function() {
            // console.log('📍 Project Under Execution Card clicked');
            loadPopup(this, {
                modalId: '#myModal1',
                url: '<?= base_url("MediaDashboard/projectUnderExecutionAjax"); ?>',
                title: 'project under execution list',
                tableId: '#projectUnderExecutionStatusTable',
                countId: '',
                sumColumns: [5, 8, 9],
                htmlKey: 'project_under_execution_page'
            });
        });

        /**
         * Project Media Card Click
         */
        $(document).on('click', '#projectMediaCard', function() {
            // console.log('📍 Project Media Card clicked');
            loadPopup(this, {
                modalId: '#myModal1',
                url: '<?= base_url("MediaDashboard/projectwiseMediaAjax"); ?>',
                title: 'Project wise media',
                tableId: '#projectWiseMediaTable',
                countId: '#totalRow',
                sumColumns: [5, 6, 7, 8],
                htmlKey: 'project_wise_photo_page'
            });
        });

        /**
         * No Photo Card Click
         */
        $(document).on('click', '#noPhotoCard', function() {
            // console.log('📍 No Photo Card clicked');
            loadPopup(this, {
                modalId: '#myModal1',
                url: '<?= base_url("MediaDashboard/noPhotoAjax"); ?>',
                title: 'No media uploaded project wise list',
                tableId: '#No_photo_update_project',
                countId: '#totalRow',
                sumColumns: [5, 6, 7, 8],
                htmlKey: 'no_photo_page'
            });
        });

        /**
         * Today Photo Card Click
         */
        // $(document).on('click', '#TodayPhotoCard', function() {
        //     // console.log('📍 Today Photo Card clicked');
        //     loadPopup(this, {
        //         modalId: '#myModal1',
        //         url: '<?= base_url("MediaDashboard/todayPhotoAjax"); ?>',
        //         title: 'Media uploaded today',
        //         tableId: '#No_photo_update_project',
        //         countId: '#totalRow',
        //         sumColumns: [5, 6, 7, 8],
        //         htmlKey: 'today_photo_page'
        //     });
        // });

        /**
         * Pending 8 Days Card Click
         */
        $(document).on('click', '#Pending8DaysCard', function() {
            // console.log('📍 Pending 8 Days Card clicked');
            $(this).data('days', 7);

            loadPopup(this, {
                modalId: '#myModal1',
                url: '<?= base_url("MediaDashboard/mediaUploadedin7DaysAjax"); ?>',
                title: 'Projects Where Photo Upload pending < 8 days',
                tableId: '#meidia_uplaoded_status',
                countId: '#totalRow',
                sumColumns: [3, 4, 5],
                htmlKey: 'pending_photo_page',
            });
        });
        $(document).on('click', '#TodayPhotoCard', function() {
            // console.log('📍 Pending 8 Days Card clicked');
            $(this).data('days', 1);

            loadPopup(this, {
                modalId: '#myModal1',
                url: '<?= base_url("MediaDashboard/mediaUploadedin7DaysAjax"); ?>',
                title: 'Projects Where Photo Upload Today',
                tableId: '#meidia_uplaoded_status',
                countId: '#totalRow',
                sumColumns: [3, 4, 5],
                htmlKey: 'pending_photo_page',
            });
        });

        $(document).on('click', '#YesterdayPhotoCard', function() {
            console.log('yesterday Card clicked');
            $(this).data('days', 2);

            loadPopup(this, {
                modalId: '#myModal1',
                url: '<?= base_url("MediaDashboard/mediaUploadedin7DaysAjax"); ?>',
                title: 'Projects Where Photo Upload Yesterday',
                tableId: '#meidia_uplaoded_status',
                countId: '#totalRow',
                sumColumns: [3, 4, 5],
                htmlKey: 'pending_photo_page',
            });
        });

        /**
         * Pending 15 Days Card Click
         */
        $(document).on('click', '#Pending15DaysCard', function() {
            // console.log('📍 Pending 15 Days Card clicked');
            $(this).data('days', 15);

            loadPopup(this, {
                modalId: '#myModal1',
                url: '<?= base_url("MediaDashboard/mediaUploadedin7DaysAjax"); ?>',
                title: 'Projects Where Photo Upload pending > 8 days',
                tableId: '#meidia_uplaoded_status',
                countId: '#totalRow',
                sumColumns: [3, 4, 5],
                htmlKey: 'pending_photo_page',
            });
        });

        /**
         * Total Media Card Click
         */
        $(document).on('click', '#totalMediaCard', function() {
            // console.log('📍 Total Media Card clicked');
            loadPopup(this, {
                modalId: '#myModal1',
                url: '<?= base_url("MediaDashboard/get_projects_json"); ?>',
                title: 'Total project wise photo',
                tableId: '#meidia_uplaoded_status',
                countId: '#',
                sumColumns: [],
                htmlKey: 'total_photo_page',
            });
        });

        /**
         * View Photos Button Click
         */
        $(document).on('click', '.viewPhotosBtn', function() {
            // console.log('📍 View Photos clicked');
            var projectId = $(this).data('projectid');

            $('#myModal2').find('.modal-title').text('Project photo');
            $('#myModal2 .modal-body').html('<p>Loading list of Project .....</p>');
            $('#myModal2').modal('show');

            $.ajax({
                url: '<?= base_url("ProjectListingAjax/ajaxGetProjectPhotos"); ?>',
                type: 'POST',
                data: {
                    project_id: projectId
                },
                success: function(response) {
                    // console.log('✅ Photos loaded');
                    $('#myModal2 .modal-body').html(response);
                    window.projectPhotosLightbox = GLightbox({
                        selector: '.glightbox'
                    });
                    initProjectLightbox();
                },
                error: function(xhr, status, error) {
                    console.error('❌ Photo load error:', error);
                    $('#myModal2 .modal-body').html('<p>Error: ' + error + '</p>');
                }
            });
        });

        /**
         * Close Button Click
         */
        $(document).on('click', '.close', function() {
            $(this).closest('.modal').modal('hide');
        });
    </script>


</body>

</html>