<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="" name="description" />
    <meta content="pwc" name="author" />
    <!-- App favicon -->
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/theme1.css'); ?>" />

    <link rel="stylesheet" href="<?= base_url('assets/public/css/dashboard_new.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/tpqc-dashboard.css'); ?>" />
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous"> -->

    <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/css/select2.min.css" rel="stylesheet" /> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />

    <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/glightbox.min.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>
    <?php $this->load->view('common/dashheader'); ?>
    <style></style>
</head>
<div class="main-content">
    <div class="page-contents">
        <div class="tpqc-wrapper">
            <div class="container-fluid p-0">
                <div class="page-header-view py-2 mb-3">
                    <div class="container-fluid">
                        <div class="page-top-title page-header m-0">
                            <h2>TPQC</h2>
                            <button class="btn btn-filter"><i class="bi bi-funnel-fill"></i> Filter</button>
                        </div>
                    </div>
                </div>
                <div class="filter-box">
                    <div class="row">
                        <div class="col">
                            <!-- <div class="form-group">
                        <select class="form-select department_select" id="department" multiple="multiple" aria-label="Default select example">
                        <option value="1">Department1</option>
                        <option value="2">Department2</option>
                        <option value="3">Department3</option>
                        <option value="4">Department4</option>
                          
                        </select>
                        </div> -->
                            <label for="department">Department</label>
                            <select class="myMultiSelect" multiple="multiple" id="department">
                                <?php foreach ($departmentList as $department) { ?>
                                    <option value="<?= $department->agency_id; ?>"><?= $department->agency_name; ?></option>
                                <?php } ?>

                            </select>
                        </div>

                        <div class="col">
                            <label for="Agency">Agency</label>
                            <select class="myMultiSelect" multiple="multiple" id="agency">
                                <?php foreach ($agencyList as $agency) { ?>
                                    <option value="<?= $agency->agency_id; ?>"><?= $agency->agency_name; ?></option>
                                <?php } ?>

                            </select>
                        </div>

                        <div class="col">
                            <label for="Project">Project</label>
                            <select class="myMultiSelect" multiple="multiple" id="project">
                                <?php foreach ($usersProjectList as $project) { ?>
                                    <option value="<?= $project->project_id; ?>"><?= $project->project_title; ?></option>
                                <?php } ?>

                            </select>
                        </div>

                        <div class="col">
                            <label for="Vendor">Vendor</label>
                            <select class="myMultiSelect" multiple="multiple" id="vendor">
                                <?php foreach ($vendorList as $data) { ?>
                                    <option value="<?= $data->vendor_name ?>"><?= $data->vendor_name; ?></option>

                                <?php } ?>

                            </select>
                        </div>

                        <div class="col">
                            <label for="Status">Status</label>
                            <select class="myMultiSelect" multiple="multiple" id="status">
                                <option value="1">In Progress</option>
                                <option value="2">Completed </option>
                                <option value="3">Verified </option>
                                <option value="4">Delayed </option>
                            </select>
                        </div>

                    </div>
                    <div class="mt-2">

                        <button class="btn btn-primary" type="submit" onclick="DashboardTPIViewAjax();">Submit</button>
                        <button class="btn btn-secondary" type="reset" onclick="resetDashboardFilters();">Reset</button>
                    </div>
                </div>
                <!-- filter box row end -->
                <!-- kpi-boxes-wrap start -->

                <div id="DashboardTPIViewAjax">

                </div>

            </div>
        </div>
    </div>
    <!-- JAVASCRIPT -->
    <script type="text/javascript">
        $(document).ready(function() {
            $(this).scrollTop(0);
        });
    </script>
    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>
    <script type="text/javascript" src="<?= base_url('assets/public/js/caleandar.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/js/demo.js'); ?>"></script>
    <script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>
    <script src="https://unpkg.com/@google/markerclustererplus@4.0.1/dist/markerclustererplus.min.js"></script>


    <section class="social_meadia d-none">
        <div class="main_div">
            <ul>
                <li>
                    <a href="https://www.facebook.com/PrayagrajKumbh" target="_blank">
                        <img src="<?= base_url('assets/public/images/facebook_icon.png'); ?>"><span
                            style="position: relative;font-size: 14px;color: white;margin-left: 10px;">Facebook</span>
                    </a>
                </li>
                <li>
                    <a href="https://twitter.com/prayagrajkumbh?lang=en" target="_blank">
                        <img src="<?= base_url('assets/public/images/twitter_icon.png'); ?>"><span
                            style="position: relative; font-size: 14px; color: white; margin-left: 14px;">Twitter <span
                                style="visibility: hidden;">df</span></span>
                    </a>
                </li>
            </ul>
        </div>
    </section>
    <section class="footer_button d-none">
        <div class="button_type">
            <div class="icon">
                <img src="<?= base_url('assets/public/images/Recent_Activities.png'); ?>">
            </div>
            <label>Recent<br>Activities</label>
        </div>
    </section>
    <!-- pop up Recent -->
    <section class="Recent_popup" style="display: none;">
        <div class="card-header">
            <div class="card-title">Recent Activities <p class="close_icon"><i class="fa fa-times"
                        aria-hidden="true"></i></p>
            </div>
        </div>
        <div class="card-body">
            <?php $user_activities = get_user_activities($this->session->userdata('cv_user_id')) ?>
            <ul class="verti-timeline list-unstyled">
                <?php
                if (!empty($user_activities)) {
                    $i = 0;
                    foreach ($user_activities as $user_activity) {
                ?>
                        <li class="event-list">
                            <div class="event-timeline-dot">
                                <i class="bx bx-right-arrow-circle font-size-18"></i>
                            </div>
                            <div class="media">
                                <div class="mr-3">
                                    <h5 class="font-size-14"><?= date('d M,Y', strtotime($user_activity->created_on)); ?></h5>
                                </div>
                                <div class="media-body">
                                    <div>
                                        <?= $user_activity->action ?>
                                    </div>
                                </div>
                            </div>
                        </li>
                    <?php
                        $i++;
                        if ($i > 4) {
                            break;
                        }
                    }
                } else {
                    ?>
                    <span class="head_notification">No activities</span>
                <?php } ?>
            </ul>
            <?php if (!empty($user_activities)) { ?>
                <div class="text-center mt-4"><a href="<?= base_url('dashboard/useractivitylist') ?>"
                        class="btn btn-primary waves-effect waves-light btn-sm">View More <i
                            class="mdi mdi-arrow-right ml-1"></i></a></div>
            <?php } ?>
        </div>
    </section>
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script> -->

    <script type="text/javascript" src="<?= base_url('assets/public/js/caleandar.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/js/demo.js'); ?>"></script>

    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/js/select2.min.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>

    <script src="<?= base_url('assets/public/'); ?>countrymap_up.js"></script>
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/highcharts-3d.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>
    <script src="https://code.highcharts.com/themes/adaptive.js"></script>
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
    <script src="<?= base_url('new_assets/js/select2.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>


    <script>
        $(document).ready(function() {
            $('.myMultiSelect').multiselect({
                nonSelectedText: '--Select--',
                enableFiltering: true,
                enableCaseInsensitiveFiltering: true,
                buttonWidth: '100%',
                maxHeight: 300
            });
            DashboardTPIViewAjax();
        });

        function DashboardTPIViewAjax() {
            loader(1);
            const department_id = $('#department').val();
            const agency_id = $('#agency').val();
            const project_id = $('#project').val();
            const vendor_id = $('#vendor').val();
            const status_id = $('#status').val();

            $.ajax({
                url: '<?= base_url('TPI/DashboardTPIViewAjax'); ?>',
                type: 'POST',
                data: {
                    department_id: department_id,
                    agency_id: agency_id,
                    project_id: project_id,
                    vendor_id: vendor_id,
                    status_id: status_id
                },
                success: function(response) {
                    $('#DashboardTPIViewAjax').html(response);
                    initDataTable();
                    initCharts();
                    initswiper();
                    console.log(response);
                    loader(0);
                }
            })
        }

        function initDataTable() {
            const tableSelector = '.datatable';

            if ($(tableSelector).length) {
                if ($.fn.DataTable.isDataTable(tableSelector)) {
                    $(tableSelector).DataTable().destroy();
                }

                $(tableSelector).DataTable({
                    paging: true,
                    searching: true,
                    ordering: true,
                    info: true,
                    language: {
                        searchPlaceholder: "Type Keywords"
                    }
                });
            }
        }

        function initswiper() {
            const sliderClass = '.myswiper';
            if ($(sliderClass).length) {
                const swiper = new Swiper(sliderClass, {

                    slidesPerView: 4,
                    spaceBetween: 10,
                    loop: true,
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },

                    scrollbar: {
                        el: '.swiper-scrollbar',
                    },
                });

            }

        }

        function initCharts() {
            // --- Stage Pie Chart ---
            if ($('#stagepiechart').length) {
                Highcharts.chart('stagepiechart', {
                    chart: {
                        type: 'pie',
                        options3d: {
                            enabled: true,
                            alpha: 45,
                            beta: 0
                        }
                    },
                    title: {
                        text: ''
                    },
                    accessibility: {
                        point: {
                            valueSuffix: '%'
                        }
                    },
                    tooltip: {
                        pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
                    },
                    credits: {
                        enabled: false
                    },
                    plotOptions: {
                        pie: {
                            allowPointSelect: true,
                            cursor: 'pointer',
                            depth: 35,
                            dataLabels: [{
                                enabled: true,
                                format: '{point.name}'
                            }, {
                                enabled: true,
                                distance: -40,
                                format: '{point.percentage:.1f}%',
                                style: {
                                    fontSize: '10px',
                                    textOutline: 'none',
                                    opacity: 0.7
                                },
                            }]
                        }
                    },
                    series: [{
                        type: 'pie',
                        name: '',
                        data: [
                    ['Pending*', <?= $pending ?>],
                    ['Ongoing', <?= $ongoing ?>],
                    ['Closed', <?= $closed ?>]
                ]
                    }]
                });
            }

            // --- Inspection Status Chart ---
            if ($('#inspection-status').length) {
                Highcharts.chart('inspection-status', {
                    chart: {
                        type: 'column'
                    },
                    title: {
                        text: '',
                        align: 'center'
                    },
                    xAxis: {
                        categories: <?= json_encode(array_column($inspection_chart,'department_name')) ?>
                    },
                    yAxis: {
                        allowDecimals: false,
                        min: 0,
                        title: {
                            text: 'Count'
                        }
                    },
                    tooltip: {
                        format: '<b>{key}</b><br/>{series.name}: {y}<br/>' +
                            'Total: {point.stackTotal}'
                    },
                    credits: {
                        enabled: false
                    },
                    plotOptions: {
                        column: {
                            stacking: 'normal'
                        }
                    },
                    series: [{
                        name: 'Inspection Report Submitted',
                        data: <?= json_encode(array_map('intval', array_column($inspection_chart,'submitted'))) ?>,
                        stack: 'Inspection Report Submitted'
                    }, {
                        name: 'Inspection Closure',
                        data: <?= json_encode(array_map('intval', array_column($inspection_chart,'closed'))) ?>,
                        stack: 'Inspection Closure'
                    }]
                });
            }

            // --- NCR ATR Status Chart ---
            if ($('#ncr-atr-status').length) {
                Highcharts.chart('ncr-atr-status', {
                    chart: {
                        type: 'column'
                    },
                    title: {
                        text: 'NCR ATR Status',
                        align: 'center'
                    },
                    xAxis: {
                        categories: <?= json_encode(array_column($ncr_atr_chart,'department_name')) ?>
                    },
                    yAxis: {
                        allowDecimals: false,
                        min: 0,
                        title: {
                            text: 'Count'
                        }
                    },
                    credits: {
                        enabled: false
                    },
                    tooltip: {
                        format: '<b>{key}</b><br/>{series.name}: {y}<br/>' +
                            'Total: {point.stackTotal}'
                    },
                    plotOptions: {
                        column: {
                            stacking: 'normal'
                        }
                    },
                     series: [{
                name: 'ATR Rejected',
                data: <?= json_encode(array_map('intval', array_column($ncr_atr_chart,'rejected'))) ?>,
                stack: 'ATR Rejected'
            }, {
                name: 'ATR Resubmitted',
                data:  <?= json_encode(array_map('intval', array_column($ncr_atr_chart,'resubmitted'))) ?>,
                stack: 'ATR Resubmitted'
            }, {
                name: 'ATR Closed',
                data: <?= json_encode(array_map('intval', array_column($ncr_atr_chart,'closed'))) ?>,
                stack: 'ATR Closed'
            }, {
                name: 'NCR Compiled',
                data: <?= json_encode(array_map('intval', array_column($ncr_atr_chart,'complied'))) ?>,
                stack: 'NCR Compiled'
            }]
                });
            }

            // --- ATR Pending Chart ---
            if ($('#atr-pending').length) {
                Highcharts.chart('atr-pending', {
                    chart: {
                        type: 'column'
                    },
                    title: {
                        text: 'ATR Pending',
                        align: 'center'
                    },
                    xAxis: {
                        categories:  <?= json_encode(array_column($atr_full_chart,'department_name')) ?>
                    },
                    yAxis: {
                        allowDecimals: false,
                        min: 0,
                        title: {
                            text: 'Count'
                        }
                    },
                    credits: {
                        enabled: false
                    },
                    tooltip: {
                        format: '<b>{key}</b><br/>{series.name}: {y}<br/>' +
                            'Total: {point.stackTotal}'
                    },
                    plotOptions: {
                        column: {
                            stacking: 'normal'
                        }
                    },
                   series: [{
                name: 'ATR Rejected',
                data: <?= json_encode(array_map('intval', array_column($atr_full_chart,'rejected'))) ?>,
                stack: 'ATR Rejected'
            }, {
                name: 'ATR Resubmitted',
                data:  <?= json_encode(array_map('intval', array_column($atr_full_chart,'resubmitted'))) ?>,
                stack: 'ATR Resubmitted'
            }, {
                name: 'ATR Closed',
                data: <?= json_encode(array_map('intval', array_column($atr_full_chart,'closed'))) ?>,
                stack: 'ATR Closed'
            }, {
                name: 'NCR Compiled',
                data:<?= json_encode(array_map('intval', array_column($atr_full_chart,'complied'))) ?>,
                stack: 'NCR Compiled'
            }]
                });
            }

            // --- Agency Wise Chart ---
            if ($('#agencywise').length) {
                Highcharts.chart('agencywise', {
                    chart: {
                        type: 'column'
                    },
                    title: {
                        text: 'Agency Wise',
                        align: 'center'
                    },
                    xAxis: {
                        categories:  <?= json_encode(array_column($agency_wise_chart,'agency_name')) ?>
                    },
                    yAxis: {
                        allowDecimals: false,
                        min: 0,
                        title: {
                            text: 'Count'
                        }
                    },
                    credits: {
                        enabled: false
                    },
                    tooltip: {
                        format: '<b>{key}</b><br/>{series.name}: {y}<br/>' +
                            'Total: {point.stackTotal}'
                    },
                    plotOptions: {
                        column: {
                            stacking: 'normal'
                        }
                    },
                     series: [{
                name: 'ATR Rejected',
                data: <?= json_encode(array_map('intval', array_column($agency_wise_chart,'rejected'))) ?>,
                stack: 'ATR Rejected'
            }, {
                name: 'ATR Resubmitted',
                data:  <?= json_encode(array_map('intval', array_column($agency_wise_chart,'resubmitted'))) ?>,
                stack: 'ATR Resubmitted'
            }, {
                name: 'ATR Closed',
                data: <?= json_encode(array_map('intval', array_column($agency_wise_chart,'closed'))) ?>,
                stack: 'ATR Closed'
            }, {
                name: 'NCR Compiled',
                data:<?= json_encode(array_map('intval', array_column($agency_wise_chart,'complied'))) ?>,
                stack: 'NCR Compiled'
            }]
                });
            }
        }

        function resetDashboardFilters() {
            $('.myMultiSelect').val(null);
            $('.myMultiSelect').multiselect('refresh');
            DashboardTPIViewAjax();
        }
    </script>



    
    <!-- <script>
        Highcharts.chart('stagepiechart', {
            chart: {
                type: 'pie',
                options3d: {
                    enabled: true,
                    alpha: 45,
                    beta: 0
                }
            },
            title: {
                text: ''
            },

            accessibility: {
                point: {
                    valueSuffix: '%'
                }
            },
            tooltip: {
                pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
            },
            credits: {
                enabled: false
            },
            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    cursor: 'pointer',
                    depth: 35,
                    dataLabels: [{
                        enabled: true,
                        format: '{point.name}'
                    }, {
                        enabled: true,
                        distance: -40,
                        format: '{point.percentage:.1f}%',
                        style: {
                            fontSize: '10px',
                            textOutline: 'none',
                            opacity: 0.7
                        },
                    }]
                }
            },

            //     plotOptions: {
            //     pie: {
            //         allowPointSelect: true,
            //         cursor: 'pointer',
            //         dataLabels: [{
            //             enabled: true,
            //             distance: 20
            //         }, {
            //             enabled: true,
            //             distance: -40,
            //             format: '{point.percentage:.1f}%',
            //             style: {
            //                 fontSize: '1.2em',
            //                 textOutline: 'none',
            //                 opacity: 0.7
            //             },
            //             filter: {
            //                 operator: '>',
            //                 property: 'percentage',
            //                 value: 10
            //             }
            //         }]
            //     }
            // },
            series: [{
                type: 'pie',
                name: '',
                data: [

                    ['Pending*', 25],
                    ['Ongoing', 40],
                    ['Closed', 35]
                ]
            }]
        });
    </script>


    <script>
        Highcharts.chart('inspection-status', {

            chart: {
                type: 'column'
            },

            title: {
                text: '',
                align: 'center'
            },

            xAxis: {
                categories: ['Department1', 'Department2', 'Department3', 'Department4']
            },

            yAxis: {
                allowDecimals: false,
                min: 0,
                title: {
                    text: 'Count'
                }
            },

            tooltip: {
                format: '<b>{key}</b><br/>{series.name}: {y}<br/>' +
                    'Total: {point.stackTotal}'
            },
            credits: {
                enabled: false
            },

            plotOptions: {
                column: {
                    stacking: 'normal'
                }
            },

            series: [{
                name: 'Inspection Report Submitted',
                data: [148, 133, 124, 130],
                stack: 'Inspection Report Submitted'
            }, {
                name: 'Inspection Closure',
                data: [77, 72, 80, 100],
                stack: 'Inspection Closure'
            }]
        });
    </script>

    <script>
        Highcharts.chart('ncr-atr-status', {

            chart: {
                type: 'column'
            },

            title: {
                text: 'NCR ATR Status',
                align: 'center'
            },

            xAxis: {
                categories: ['Department1', 'Department2', 'Department3', 'Department4']
            },

            yAxis: {
                allowDecimals: false,
                min: 0,
                title: {
                    text: 'Count'
                }
            },
            credits: {
                enabled: false
            },

            tooltip: {
                format: '<b>{key}</b><br/>{series.name}: {y}<br/>' +
                    'Total: {point.stackTotal}'
            },

            plotOptions: {
                column: {
                    stacking: 'normal'
                }
            },

            series: [{
                name: 'ATR Rejected',
                data: [148, 133, 124, 130],
                stack: 'ATR Rejected'
            }, {
                name: 'ATR Resubmitted',
                data: [77, 72, 80, 100],
                stack: 'ATR Resubmitted'
            }, {
                name: 'ATR Closed',
                data: [77, 72, 80, 100],
                stack: 'ATR Closed'
            }, {
                name: 'NCR Compiled',
                data: [77, 72, 80, 100],
                stack: 'NCR Compiled'
            }]
        });
    </script>

    <script>
        Highcharts.chart('atr-pending', {

            chart: {
                type: 'column'
            },

            title: {
                text: 'ATR Pending',
                align: 'center'
            },

            xAxis: {
                categories: ['Department1', 'Department2', 'Department3', 'Department4']
            },

            yAxis: {
                allowDecimals: false,
                min: 0,
                title: {
                    text: 'Count'
                }
            },
            credits: {
                enabled: false
            },

            tooltip: {
                format: '<b>{key}</b><br/>{series.name}: {y}<br/>' +
                    'Total: {point.stackTotal}'
            },

            plotOptions: {
                column: {
                    stacking: 'normal'
                }
            },

            series: [{
                name: 'ATR Rejected',
                data: [148, 133, 124, 130],
                stack: 'ATR Rejected'
            }, {
                name: 'ATR Resubmitted',
                data: [77, 72, 80, 100],
                stack: 'ATR Resubmitted'
            }, {
                name: 'ATR Closed',
                data: [77, 72, 80, 100],
                stack: 'ATR Closed'
            }, {
                name: 'NCR Compiled',
                data: [77, 72, 80, 100],
                stack: 'NCR Compiled'
            }]
        });
    </script>

    <script>
        Highcharts.chart('agencywise', {

            chart: {
                type: 'column'
            },

            title: {
                text: 'Agency Wise',
                align: 'center'
            },

            xAxis: {
                categories: ['Department1', 'Department2', 'Department3', 'Department4']
            },

            yAxis: {
                allowDecimals: false,
                min: 0,
                title: {
                    text: 'Count'
                }
            },
            credits: {
                enabled: false
            },

            tooltip: {
                format: '<b>{key}</b><br/>{series.name}: {y}<br/>' +
                    'Total: {point.stackTotal}'
            },

            plotOptions: {
                column: {
                    stacking: 'normal'
                }
            },

            series: [{
                name: 'ATR Rejected',
                data: [148, 133, 124, 130],
                stack: 'ATR Rejected'
            }, {
                name: 'ATR Resubmitted',
                data: [77, 72, 80, 100],
                stack: 'ATR Resubmitted'
            }, {
                name: 'ATR Closed',
                data: [77, 72, 80, 100],
                stack: 'ATR Closed'
            }, {
                name: 'NCR Compiled',
                data: [77, 72, 80, 100],
                stack: 'NCR Compiled'
            }]
        });
    </script> -->

    <!-- <script>
        $('.datatable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            info: true,
            language: {
                searchPlaceholder: "Type Keywords"
            }
        });
    </script> -->
    <script>
        $(document).ready(function() {

        });
    </script>
    <script>
        $('.btn-filter').click(function() {
            $('.filter-box').slideToggle(300);
        });
        const lightbox = GLightbox({
            selector: '.glightbox',
            touchNavigation: true,
            loop: true,
            autoplayVideos: true,
            zoomable: true,
            draggable: true
        });
    </script>



    </body>

</html>