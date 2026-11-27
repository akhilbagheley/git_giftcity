<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('assets/public/css/owl.carousel.min.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/owl.theme.default.min.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/jquery.fancybox.min.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/style-new.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/newDash.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/jquery-ui.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/dashboard-new.css'); ?>" />
    <!-- <link rel="stylesheet" href="<//?= base_url('assets/public/css/project.css'); ?>" /> -->
     <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    <!--  -->
    <?php $this->load->view('common/dashhead'); ?>
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <!-- Lightbox2 -->
    <!-- <link href="<//?= base_url('new_assets/css/lightbox.min.css'); ?>" rel="stylesheet" />  -->
    <link rel="stylesheet" href="<?= base_url('new_assets/css/glightbox.min.css'); ?>" />
    <style>
        .disabledashboard {
            pointer-events: none;
            opacity: 0.8;
        }
    </style>

</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <div class="page-header-view py-2 mb-3">
        <div class="container-fluid">
            <div class="page-top-title page-header m-0">
                <h2>Project in a Page(PIP)
                    <!-- <?= $projectDetailsData->project_title ?> -->
                </h2>
                <div class="header-btn btn-toolbar">
                    <a href="<?= base_url('master/projects/') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i><span class="btn-text">Back</span></a>
                    <a href="<?= base_url('ProjectMonitoring/downloadPIPpdf/' . encrypt($pro_id)) ?>" class="btn btn-warning ">
                        <i class=" fa fa-file-pdf"></i><span class="btn-text">Export PDF</span></a>

                    <?php if (userPermission('update_project')) { ?>
                        <a class="btn btn-success" href="<?= base_url('master/insertAndUpdateProjectData/' . encrypt($pro_id)); ?>">
                            <i class="fas fa-pencil-alt"></i><span class="btn-text">Edit</span></a>

                        <a href="<?= base_url('Dashboard/downloadProjectPlan/' . encrypt($pro_id)); ?>" class="btn btn-info d-none">
                            <i class="fas fa-download"></i><span class="btn-text">Download Project Plan</span></a>

                        <a href="<?= base_url('Dashboard/downloadProjectPlanView/' . encrypt($pro_id)); ?>" class="btn btn-info">
                            <i class="fas fa-download"></i><span class="btn-text">Download Project Plan</span></a>
                    <?php } ?>
                </div>
            </div>
        </div>
       
    </div>

    <div class="container-fluid">
         <?php if (isset($projectDetailsData) && !empty($projectDetailsData)) {
                        $userData = getUserDetailsByUserId($projectDetailsData->updated_by)
                    ?>
                    <p class="last__update">
                        <span class="update_icon"><i class="fas fa-clock"></i> Last Updated: </span>
                        <span class="update__time"><?= date('d M Y, h:i A', strtotime($projectDetailsData->updated_on)) ?></span>

                        <?php if (!empty($userData)) { ?>
                                <span class="update_icon"><i class="fas fa-user"></i> Last Updated By: </span>
                                <span class="update__time">
                                    <?= $userData->user_full_name . ' (' . $userData->user_designation . ')' ?>
                                </span>
                            <?php } ?>
                    </p>
                <?php  }; ?>
        <div class="main-body-content">
            <div class="card shadow-none rounded-4 simastha-card d-none">
                <div class="card-body p-2">
                    <div class="accordion filter-accordian dark-accordian-title" id="accordionSidebarCount">
                        <a class="accordian-btn collapsed" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCount"
                            aria-expanded="false" aria-controls="collapseFilterCount">
                            <i class="fas fa-search"></i>
                            <span>Search</span>
                        </a>
                        <div id="collapseFilterCount" class="collapse" aria-labelledby="headingFilterCount"
                            data-parent="#accordionSidebarCount">
                            <div class="filter-accordian-content">
                                <div class="counter-dashboard-card form-layout form-group-label">
                                    <div class="row">
                                        <div class="col-lg-12 col-sm-12 col-12">
                                            <div class="form-group">
                                                <label for="department_id">Department</label>

                                                <div class="multiple-selection-dropdown">
                                                    <select class="form-control department_select" id="department_id"
                                                        name="department_id[]" multiple="multiple">
                                                        <option value="<?= $agency_id ?>" selected><?= $agencyName ?></option>

                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-sm-4 col-12">
                                            <div class="form-group">
                                                <label for="is_critical">Critical</label>
                                                <select name="is_critical" id="is_critical" class="form-control">
                                                    <option value="" selected>Select Critical</option>
                                                    <option value="1" <?= ($is_critical_project == 1) ? 'selected' : '' ?>>Yes</option>
                                                    <option value="0" <?= ($is_critical_project == 0) ? 'selected' : '' ?>>No</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-3 col-sm-4 col-12">
                                            <div class="form-group">
                                                <label for="project_id">Project</label>

                                                <select class="form-control" name="project_id" id="project_id">
                                                    <option value="<?= $pro_id ?>" selected><?= $pro_title ?></option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            if (isset($basicInfo['updated_on']) && !empty($basicInfo['updated_on'])) : ?>
                <p class="last__update">
                    <span class="update_icon"><i class="fas fa-clock"></i> Last Updated: </span>
                    <span class="update__time"><?= date('d M Y, h:i A', strtotime($basicInfo['updated_on'])) ?></span>
                </p>
            <?php endif; ?>

            <section class="sectionWithGraph pip-view-area mt-0 pt-3">
                <div id="projectPhysicalProgressFilterB">
                    <?= $htmlReporting ?>
                </div>
                  <div id="projectActivityImageDocVideo">
                    <?= $dashboardReportImageDocSection ?>
                </div>

                <div id="projectPhysicalProgressFilter">
                    <?= $projectPhysicalProgressFilter ?>

                </div>

              

               
               

           


                <div id="projectPhysicalProgressC">
                    <div class="details-card-view graph-view-card">
                        <div class="card simastha-card-light mb-3" id="visualization">
                            <div class="card-header">
                                <h2 class="card-title">Visualizations</h2>
                            </div>
                            <div class="card-body pb-3 pt-2">
                                <div class="row mb-2">

                                    <div class="col-xl-4">
                                        <div class="card border">
                                            <div class="card-body">
                                                <figure class="highcharts-figure">
                                                    <div id="demo-pie" class="chart-container"></div>
                                                </figure>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 ">
                                        <div class="card border">
                                            <div class="card-body">
                                                <figure class="highcharts-figure">
                                                    <div id="demo-pie3" class="chart-container"></div>
                                                </figure>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-4">
                                        <div class="card border">
                                            <div class="card-body">
                                                <figure class="highcharts-figure">
                                                    <div id="demo-pie2" class="chart-container"></div>
                                                </figure>
                                            </div>
                                        </div>
                                    </div>


                                </div>

                                <div class="grid-container grid-container--fit">

                                    <div class="grid-element areaForAqiManpowerDiv" style="display:none;padding-left: 0px;padding-right: 15px;">

                                        <div class="card heightSetMan border">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <h3 class="Manpower">Actual Progress Vs. Planned Progress</h3>
                                                    </div>
                                                </div>
                                                <figure class="highcharts-figure">
                                                    <div id="chart_3" style="height:461px ;"></div>
                                                </figure>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="grid-element" style="display:block;">
                                        <div class="card heightSetMan border">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <h3 class="Manpower">Activity Status</h3>
                                                    </div>
                                                </div>
                                                <figure class="highcharts-figure">
                                                    <div id="heat_chart" style="height:461px ;"></div>
                                                </figure>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="grid-element" style="padding-left: 16px; padding-right: 0px;">
                                        <div class="card heightSetMan border">
                                            <div class="card-body">
                                                <div class="row text-center" style="margin: 0px;">
                                                    <div class="col-md-12" style="padding: 0px;">
                                                        <h4 class="Manpower" id="header-activity-status">Activity Status (<?= @$activityStatusData['schedule_started']['total_activity']; ?>)
                                                        </h4>
                                                    </div>
                                                    <div class="input-group mb-3 input-group-sm activitiesSchedules">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text">Activities scheduled to be</span>
                                                        </div>
                                                        <select onchange="refreshActivityStatusChart()" id="activity_status_progress_type" class="form-control form-control-sm">
                                                            <option value="started" selected="selected">Started</option>
                                                            <option value="completed">Completed</option>
                                                        </select>
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">in last</span>
                                                        </div>
                                                        <input onchange="getActivityStatusData()" id="activity_status_days" type="number" value="7" step="1" min="1" class="form-control">
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">days</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <figure class="highcharts-figure">
                                                    <div id="activity-status-chart"></div>
                                                </figure>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>

                </div>
                <!-- end for page load and department selectoin -->
            </section>
        </div>
    </div>

       <!--  Modal -->
  <div class="modal fade simastha-modal" id="PIPCommonModal" data-backdrop="static" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="PIPCommonModalTitle">Inspection Photos</h5>
          <button type="button" class="close" data-dismiss="modal">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body text-center">
          <div id="PIPCommonModalBody"> </div>
        </div>
      </div>
    </div>
  </div>
 
</body>
 <?php $this->load->view('common/dashfooter'); ?>

    <?php $this->load->view('common/dashfoot'); ?>
<script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>
<script>
  $(document).ready(function () { 
    const lightbox = GLightbox({ selector: ".glightbox__profile" });

    let $slides = $(".slider-fade li");
    let current = 0;
 
    $slides.eq(current).fadeIn(); 
    function nextSlide() {
      $slides.eq(current).fadeOut(1000);
      current = (current + 1) % $slides.length;
      $slides.eq(current).fadeIn(1000);
    }
 
    setInterval(nextSlide, 3000);
  });
</script>

<script>
    $(document).ready(function () {
        let $container = $(".stepper-container");
        let scrollSpeed = 2; // px per step
        let direction = 1;   // 1 = right, -1 = left
        let interval;
        let autoScrollActive = true;

        // Auto scroll function
        function startScrolling() {
            interval = setInterval(function () {
                let newScrollLeft = $container.scrollLeft() + (scrollSpeed * direction);

                // If scrolling to the right and reached the end
                if (newScrollLeft + $container.innerWidth() >= $container[0].scrollWidth) {
                    direction = -1; // reverse direction
                }

                // If scrolling to the left and reached the start
                if (newScrollLeft <= 0) {
                    direction = 1; // reverse direction
                }

                $container.scrollLeft($container.scrollLeft() + (scrollSpeed * direction));
            }, 20);
        }

        // Start auto scroll
        startScrolling();
 
        $container.hover(
            function () {
                if (autoScrollActive) clearInterval(interval);
            },
            function () {
                if (autoScrollActive) startScrolling();
            }
        );
 
        function stopAutoScroll() {
            clearInterval(interval);
            autoScrollActive = false;
        }
 
        $("#nextStep").on("click", function () {
            stopAutoScroll();
            $container.stop().animate({
                scrollLeft: $container.scrollLeft() + 600
            }, 300);
        });
 
        $("#prevStep").on("click", function () {
            stopAutoScroll();
            $container.stop().animate({
                scrollLeft: $container.scrollLeft() - 600
            }, 300);
        });
    });
</script>


<script>
    var lightbox = GLightbox({
        selector: '.glightbox'
    });
</script>
<!-- Status Progress View  -->
<script>
    $(function() {
        $('.step').each(function() {
            const status = $(this).data('status');
            $(this).addClass(status);
        });
    });
</script>

<script>
    $(document).ready(function() {
        var graphRecords = '<?= json_encode($graphRecords) ?>';
        var totalTask = '<?= $totalTask ?>';
        loadPhysicalProgress(graphRecords, totalTask);


        var delayedPro = '<?= json_encode($delayedPro) ?>';
        var total_delayedPro = '<?= $total_delayedPro ?>';
        taskDelayed(delayedPro, total_delayedPro);

        var lastModifiedInDays = '<?= json_encode($lastModifiedInDays) ?>';
        var total_activites = '<?= $total_activites ?>';
        loadModifiedProgress(lastModifiedInDays, total_activites);

        var chartData = '<?= json_encode($chartData) ?>'
        activityStatus(chartData);
        getActivityStatusData()


    })
    var historyData = {};
    var historyPath = {};
    var mainData = {};

    $(document).on('click', '.back', function() {
        // historyData.pop();
        // historyPath.pop();
        var referId = $(this).attr('data-referid');

        historyData[referId].pop();
        historyPath[referId].pop();

        // console.log(historyData[referId].length, 'TOTAL RECORDS ON BACK');
        if (historyData[referId].length) {
            console.log("MOVING TO", historyData[referId][historyData[referId].length - 1]);
            $('#path-'.referId).text(historyData[referId][historyData[referId].length - 1]);
            $('#path-'.referId).css('display', 'block');
            tasktimelinegraphfill(historyData[referId][historyData[referId].length - 1], referId);
            ////$('#reset').css('display', 'block');
            $('.' + referId).css('display', 'block');
        } else {
            console.log(mainData[referId]);
            $('#path-'.referId).text("");
            $('#path-'.referId).css('display', 'none');
            var data = {};
            data.graphDataTimeline = mainData[referId][0];
            data.type = "TASK";
            tasktimelinegraphfill(data, referId);

            $('.' + referId).css('display', 'none');
        }
    });

    function taskDrill(type, ids, id, ele = '') {
        $('.' + ele).css('display', 'block');

        // Initialize historyData[ele] and historyPath[ele] as arrays if undefined
        if (!historyData[ele]) {
            historyData[ele] = [];
        }
        if (!historyPath[ele]) {
            historyPath[ele] = [];
        }

        if (type == "subtask") {
            $.ajax({
                type: 'post',
                data: {
                    elementtype: type,
                    ids: ids,
                    id: id
                },
                dataType: 'json',
                url: '<?= base_url('dashboard/dashboardTaskTimelineGraphDrill'); ?>'
            }).done(function(data) {
                // If successful
                console.log("timeline:->", data.task_timeline);
                $('#path').text(data.path);
                $('#path').css('display', 'block');
                historyPath[ele].push(data.path);
                tasktimelinegraphfill(data.task_timeline, ele);
                historyData[ele].push(data.task_timeline);
                // console.log(historyData.length, 'TOTAL RECORDS');
                ////$('#reset').css('display', 'block');
                $('.' + ele).css('display', 'block');
            }).fail(function(jqXHR, textStatus, errorThrown) {
                // If fail
                console.log(textStatus + ': ' + errorThrown);
            });
        } else {
            $.ajax({
                type: 'post',
                data: {
                    elementtype: type,
                    ids: ids,
                    id: id
                },
                dataType: 'json',
                url: '<?= base_url('dashboard/dashboardTaskTimelineGraphDrill'); ?>'
            }).done(function(data) {
                // If successful
                // $('#path').text(data.path);
                // $('#path').css('display', 'block');
                console.log("timeline:->", data.task_timeline)
                $('#path').text(data.path);
                $('#path').css('display', 'block');
                tasktimelinegraphfill(data.task_timeline, ele);
                historyData[ele].push(data.task_timeline);
                historyPath[ele].push(data.path);
                ////$('#reset').css('display', 'block');
                $('.' + ele).css('display', 'block');
            }).fail(function(jqXHR, textStatus, errorThrown) {
                // If fail
                console.log(textStatus + ': ' + errorThrown);
            });
        }
    }

    function loadPhysicalProgress(graphRecords, totalTask) {
        Highcharts.chart('demo-pie', {
            plotOptions: {
                series: {
                    cursor: 'pointer',
                    point: {
                        events: {
                            click: function() {
                                var departmentId = $('#department-filter option:selected').val();
                                if (departmentId) {
                                    var url = this.options.url;
                                    var department = encodeURI(departmentId);
                                    location.href = url + "&department=" + department;
                                } else {
                                    location.href = this.options.url;
                                }
                                // location.href = "http://demopwc.in/centralvista/html/reporting.php";
                            }
                        }
                    }
                }
            },
            series: [{
                type: 'treemap',
                showInLegend: true,
                legendType: 'point',
                layoutAlgorithm: 'squarified',

                data: JSON.parse(graphRecords),
                dataLabels: {
                    enabled: true,
                    distance: -55,
                    style: {
                        fontSize: 15
                    },
                    formatter: function() {
                        //return this.point.total1;
                        return this.point.name;
                    }
                },
            }],
            credits: {
                enabled: false
            },
            title: {
                text: 'Task Progress Status (' + totalTask + ' Tasks)',
                style: {
                    fontSize: 13,
                    fontWeight: '600'
                },
            },
            tooltip: {
                formatter: function() {
                    //var a = '<br/>';
                    var b = "<br/>";
                    /* $.each(this.point.departments,function(i,v){
                        a = a + v.Group_Name+': '+v.total_number+'<br/>';       
                        }) 
                    */
                    console.log(this.point.total1, this.point.overallAvg);
                    b = 'Total Tasks =' + this.point.total1 + '<br/>';
                    return ' ' + b +
                        this.point.total_records + '<br>';
                }
            }
        });
    }

    function loadModifiedProgress(graphRecords, totalTask) {
        Highcharts.chart('demo-pie2', {
            chart: {
                type: 'pie',
                options3d: {
                    enabled: true,
                    alpha: 45,
                    beta: 0
                }
            },

            title: {
                text: 'Activity Progress (Last Updated)',
                style: {
                    fontSize: 15,
                    fontWeight: '600'
                },
            },

            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    cursor: 'pointer',
                    depth: 35
                },
                series: {
                    cursor: 'pointer',
                    showInLegend: true,
                    dataLabels: {
                        enabled: true,
                        distance: -40,
                        style: {
                            fontSize: 15
                        },
                        formatter: function() {
                            //return this.point.total1;
                            return this.point.percentage.toFixed() + "%";
                        }
                    },
                    point: {
                        events: {
                            click: function() {
                                location.href = this.options.url;
                                // location.href = "http://demopwc.in/centralvista/html/reporting.php";
                            }
                        }
                    }
                }
            },

            series: [{
                name: 'Projects',
                colorByPoint: true,
                data: JSON.parse(graphRecords)
            }],
            credits: {
                enabled: false
            },
            tooltip: {
                formatter: function() {
                    // console.log(this.point);
                    return "<b>Total Activities: </b>" + this.point.total + "<br/><b>" + this.point.name +
                        ':</b> ' + this.point.y + ' Activities<br>';
                }
            }
        });
    }

    function taskDelayed(graphRecords, totalTask) {
        Highcharts.chart('demo-pie3', {
            chart: {
                type: 'pie',
                options3d: {
                    enabled: true,
                    alpha: 45
                }
            },

            title: {
                text: 'Task Delay In Days (' + totalTask + ')',
                style: {
                    fontSize: 15,
                    fontWeight: '600'
                },
            },

            plotOptions: {
                pie: {
                    innerSize: 100,
                    depth: 45
                },
                series: {
                    cursor: 'pointer',
                    showInLegend: true,
                    dataLabels: {
                        enabled: true,
                        distance: -40,
                        style: {
                            fontSize: 15
                        },
                        formatter: function() {
                            //return this.point.total1;
                            return this.point.percentage.toFixed() + "%";
                        }
                    },
                    point: {
                        events: {
                            click: function() {
                                location.href = this.options.url;
                                // location.href = "http://demopwc.in/centralvista/html/reporting.php";
                            }
                        }
                    }
                }
            },

            series: [{
                name: 'Projects',
                colorByPoint: true,
                data: JSON.parse(graphRecords)
            }],
            credits: {
                enabled: false
            },
            tooltip: {
                formatter: function() {
                    // console.log(this.point);
                    //return "<b>Total Task: </b>"+this.point.total+"<br/><b>"+this.point.name + ':</b> '+this.point.y+' Delayed<br>';
                    return "" + this.point.name + ':</b> ' + this.point.y + ' <br>';
                }
            }
        });
    }

    function loadActualVsRequiredGraphPerProject(data) {
        $('#title').text("Project: " + data.project_title);
        Highcharts.chart('chart_3', {
            chart: {
                type: 'areaspline'
            },
            title: {
                text: ''
            },

            xAxis: {
                categories: data.graphDates
            },
            yAxis: {
                title: {
                    text: 'Progress (in %)'
                }
            },
            tooltip: {
                shared: true,
                valueSuffix: ' %'
            },
            credits: {
                enabled: false
            },
            plotOptions: {
                areaspline: {
                    fillOpacity: 0.5
                }
            },
            series: data.graphData
        });
    }

    function activityStatus(chartData) {
        // console.log($.type(JSON.parse(chartData)))
        Highcharts.chart('heat_chart', {
            chart: {
                backgroundColor: 'transparent',
                type: 'heatmap',
                marginTop: 40,
                marginBottom: 80,
                plotBorderWidth: 1
            },

            plotOptions: {
                series: {
                    cursor: 'pointer',
                    point: {
                        events: {
                            click: function() {
                                // alert('Category: ' + this.x + ', value: ' + this.y);
                                var activityType = this.x;
                                var percentage = this.y;
                                var project = $('#project_id').val();
                                if (project == '') {
                                    project = 'All';
                                }
                                window.location =
                                    "<?= base_url() ?>dashboard/activityListingHeatChart/delayedontime/" +
                                    activityType + "/" + percentage + "/" + project;
                            }
                        }
                    }
                }
            },

            title: {
                text: '',
                display: false
            },

            xAxis: {
                categories: ['', 'Delayed', 'Ontime'],
                labels: {
                    rotation: 0
                }


            },

            yAxis: {
                categories: ['0% - 25%', '26% - 50%', '51% - 75%', '76% - 100%'],
                text: '',
                display: true,
                title: {
                    text: 'Physical Progress'
                }
            },



            colorAxis: {
                min: 0,
                minColor: '#fba968',
                maxColor: '#F37500'
            },

            legend: {
                align: 'right',
                layout: 'vertical',
                margin: 0,
                verticalAlign: 'top',
                y: 25,
                symbolHeight: 280
            },

            tooltip: {
                formatter: function() {
                    // return getPointCategoryName(this.point, 'x') + ' activities with progress between <b>' +
                    // getPointCategoryName(this.point, 'y') + '</b> = <b>' + this.point.value + '</b> ';
                    //return '<b>' + getPointCategoryName(this.point, 'x') + '</b>  <br><b>' +this.point.value + '</b> Activities <br> Activities <br><b>' + getPointCategoryName(this.point, 'y') + '</b>';
                }
            },
            exporting: {
                buttons: {
                    contextButton: {
                        enabled: false
                    }
                }
            },
            series: [{
                name: 'Activity Status',
                borderWidth: 1,
                data: JSON.parse(chartData),
                dataLabels: {
                    enabled: true,
                    color: '#000000'
                }
            }],
            credits: {
                enabled: false
            },
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 100
                    },
                    chartOptions: {
                        yAxis: {
                            labels: {
                                formatter: function() {
                                    return this.value.charAt(0);
                                }
                            }
                        }
                    }
                }]
            }

        });
    }

    function refreshActivityStatusChart() {
        let status_type = $("#activity_status_progress_type").val();
        var categories;
        var data;
        if (status_type == 'started') {
            $("#header-activity-status").html("Activity Status (" + activityStatusChartData.schedule_started
                .total_activity + ")");
            // console.log("Activity Status (" + activityStatusChartData.schedule_started.total_activity + ")");
            categories = ['Delayed', 'Ontime', 'Completed'];
            data = [activityStatusChartData.schedule_started.delayed, activityStatusChartData.schedule_started.ontime,
                activityStatusChartData.schedule_started.completed
            ];
        } else if (status_type == 'completed') {
            $("#header-activity-status").html("Activity Status (" + activityStatusChartData.schedule_completed
                .total_activity + ")");
            // console.log("Activity Status (" + activityStatusChartData.schedule_completed.total_activity + ")");
            //categories = [ 'Delayed Not Started', 'Delayed Started', 'Completed'];
            categories = ['Delayed Not Started', 'Delayed Started'];
            //data = [activityStatusChartData.schedule_completed.notstart, activityStatusChartData.schedule_completed.delayed, activityStatusChartData.schedule_completed.completed];
            data = [activityStatusChartData.schedule_completed.notstart, activityStatusChartData.schedule_completed
                .delayed
            ];
        }
        // console.log(activityStatusChartData);
        Highcharts.chart('activity-status-chart', {
            chart: {
                type: 'bar'
            },
            title: {
                text: ''
            },
            xAxis: {
                categories: categories,
                title: {
                    text: null
                }
            },
            yAxis: {
                min: 0,
                title: {
                    text: '',
                    align: 'high'
                },
                labels: {
                    overflow: 'justify'
                }
            },
            tooltip: {
                valueSuffix: ' activities'
            },
            plotOptions: {
                bar: {
                    dataLabels: {
                        enabled: true
                    }
                },
                series: {
                    cursor: 'pointer',
                    point: {
                        events: {
                            click: function() {
                                openActivityStatusListing(this.category);
                                //location.href = "<?= base_url() ?>dashboard/DashboardTasksActivityStatusListing/YTNjN1gwdEduWVNzYnl5MnJBNm9Idz09/ZlRWK09vaUNaK2NsSVFMY3QvK1NDdz09";
                                // location.href = "http://demopwc.in/centralvista/html/reporting.php";
                            }
                        }
                    }
                }
            },

            credits: {
                enabled: false
            },
            series: [{
                name: 'Activity',
                data: data,
                color: '#fbef96'
            }]
        });

    }

    function getActivityStatusData() {
        let project_id = $("#project_id option:selected").val();
        let days = $("#activity_status_days").val();
        let department_id = $("#department_id").val();
        $.ajax({
            type: 'post',
            data: {
                project_id: project_id,
                days: days,
                department_id: department_id,
            },
            dataType: 'json',
            url: '<?= base_url('Dashboard/DashboardReportingActivityAjaxReq'); ?>'
        }).done(function(data) {
            // If successful
            loader(0);
            activityStatusChartData = data;
            refreshActivityStatusChart();

        }).fail(function(jqXHR, textStatus, errorThrown) {
            // If fail
            loader(0);
            console.log(textStatus + ': ' + errorThrown);
        });

    }

    function downloadProjectPlan(project_id) {
        $('#page-loader').fadeIn();
        $.ajax({
            type: "POST",
            url: "<?php echo base_url('Dashboard/downloadProjectPlan'); ?>",
            data: {
                project_id: project_id
            },

            success: function(response) {
                response = JSON.parse(response);
                if (response.status == 'success') {
                    // Create a temporary <a> element
                    var link = document.createElement('a');
                    link.href = response.link; // Set the file link
                    link.download = ''; // Optional: Set a default filename if needed
                    document.body.appendChild(link); // Append the link to the body
                    link.click(); // Trigger the click event
                    document.body.removeChild(link); // Remove the link after triggering the download
                    $('#page-loader').fadeOut('slow')
                } else {
                    alert(response.msg);
                }

            }
        });
    }


     $(document).on('click', '.view-photos', function() {
      let inspectionId = $(this).data('id');
      let title = $(this).data('title') || 'Inspection Photos';
    //   alert('aaaa');

      // Reset old content (important for reuse)
      $("#PIPCommonModalBody").html('<li>Loading...</li>');
      
      $("#PIPCommonModalTitle").text(title);
      $("#PIPCommonModal").modal('show');

      $.ajax({
        url: "<?= base_url('AgencyOfficersInspection/getAgencyOfficerInspectionPhotos') ?>",
        type: "POST",
        data: {
          id: inspectionId,
          <?= $this->security->get_csrf_token_name() ?>: "<?= $this->security->get_csrf_hash() ?>"
        },
        success: function(html) {
          $("#PIPCommonModalBody").html(html);

          // Re-bind GLightbox after AJAX content is injected
          if (lightbox) {
            lightbox.reload();
          } else {
            lightbox = GLightbox({
              selector: '#PIPCommonModal .glightbox'
            });
          }
        }
      });
    });

   
    $(document).on('click', '.view-observation', function() {
      let inspectionId = $(this).data('id');
      let title = $(this).data('title') || 'Inspection Observation';

      $('#PIPCommonModalTitle').text(title);
      $('#PIPCommonModalBody').html('Loading...');
      $('#PIPCommonModal').modal('show');

      $.ajax({
        url: "<?= base_url('AgencyOfficersInspection/getInspectionObservation') ?>",
        type: "POST",
        data: {
          inspection_id: inspectionId,
          <?= $this->security->get_csrf_token_name() ?>: "<?= $this->security->get_csrf_hash() ?>"
        },
        success: function(html) {
          $('#PIPCommonModalBody').html(html);
        },
        error: function() {
          $('#PIPCommonModalBody').html('<p class="text-danger">Unable to load observation.</p>');
        }
      });
    });
   
</script>

<script>

 $(document).on('click', '#showCauseNoticeZoomBtn', function() {
            $('#showCauseNoticeZoomSection').toggleClass('fullscreen');
            $('#showCauseNoticeZoomIcon').toggleClass('fa-expand fa-compress');
        });

  $(document).on('click', '#InspectionAllotmentAtrZoomBtn', function() {
            $('#InspectionAllotmentAtrZoomSection').toggleClass('fullscreen');
            $('#InspectionAllotmentAtrZoomIcon').toggleClass('fa-expand fa-compress');
        });

   $(document).on("click", ".showCauseNoticeFullScreen", function() {
            $("#showCauseNoticeZoomBtn").trigger("click");
        });


        $(document).on('click', '#demandAndProcessZoomBtn', function() {
            $('#demandAndProcessZoomSection').toggleClass('fullscreen');
            $('#demandAndProcessZoomIcon').toggleClass('fa-expand fa-compress');
        });

            $(document).on('click', '#PMUOfficersInspectionZoomBtn', function() {
            $('#PMUOfficersInspectionZoomSection').toggleClass('fullscreen');
            $('#PMUOfficersInspectionZoomIcon').toggleClass('fa-expand fa-compress');
        });



</script>



</html>