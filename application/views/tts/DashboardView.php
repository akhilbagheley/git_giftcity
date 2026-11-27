<!doctype html>
<html lang="en">    
<head>
    <meta charset="utf-8" />
    <title>User Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="" name="description" />
    <meta content="pwc" name="author" />
    <!-- App favicon -->
    <link rel="stylesheet" href="<?=base_url('assets/tts/');?>css/demo.css"/>
    <link rel="stylesheet" href="<?=base_url('assets/tts/');?>css/theme1.css"/>
    <?php $this->load->view('tts/common/dashhead');?>
    <?php $this->load->view('tts/common/dashheader');?>

    <style>
 .highcharts-figure, .highcharts-data-table table {
  min-width: 320px; 
  max-width: 100%;
  margin: 1em auto;
}

.highcharts-data-table table {
    font-family: Verdana, sans-serif;
    border-collapse: collapse;
    border: 1px solid #EBEBEB;
    margin: 10px auto;
    text-align: center;
    width: 100%;
    max-width: 500px;
}
.highcharts-data-table caption {
  padding: 1em 0;
  font-size: 1.2em;
  color: #555;
}
.highcharts-data-table th {
    font-weight: 600;
  padding: 0.5em;
}
.highcharts-data-table td, .highcharts-data-table th, .highcharts-data-table caption {
  padding: 0.5em;
}
.highcharts-data-table thead tr, .highcharts-data-table tr:nth-child(even) {
  background: #f8f8f8;
}
.highcharts-data-table tr:hover {
  background: #f1f7ff;
}
.highcharts-a11y-proxy-button{
    display: none !important;
}

#chart1,#chart2{ height: 400px; }
.mini-stat-icon{
        margin-top: 20px !important;
}
    </style>
    

    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <!-- <div class="col-xl-4">
                        <div class="card overflow-hidden">
                            <div class="bg-soft-primary">
                                <div class="row">
                                    <div class="col-8">
                                        <div class="text-primary p-3">
                                            <h5 >Welcome Back !</h5>
                                            <h5 class="text-primary">Mr. Sandeep Kanaujiya</h5>
                                            <p style="margin-bottom: 0; ">SE - Civil</p>
                                        </div>
                                    </div>
                                    <div class="col-4 align-self-center">
                                        <img src="images/user.jpg" alt="" class="img-fluid" style="height: 84px;width: 90px;border-radius: 5px;box-shadow: 0 0 3px 0 #aaa;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->


                    

                    <div class="col-xl-12">


                        <div class="row">

                            <div class="col-md-4">
                                <div class="">
                                    <div class="card overflow-hidden">
                                      <div class="bg-soft-primary">
                                        <div class="row">
                                          <div class="col-8">
                                            <div class="text-primary p-3">
                                             <h5>Welcome Back !</h5>
                                              <h5 class="text-primary"><?=$this->session->userdata('cv_user_full_name');?></h5>
                                              <p style="margin-bottom: 0; "><?=$this->session->userdata('cv_user_designation');?></p>
                                            </div>
                                          </div>
                                         <div class="col-4 align-self-center text-right pr-4">
                                            <?php if($userDetail && $userDetail->user_image!=''){?>
                     <img src="<?=base_url('uploads/profile/'.$userDetail->user_image);?>" alt="" class="img-fluid" style="height: 84px;
                    width: 90px;
                    border-radius: 5px;
                    box-shadow: 0 0 3px 0 #aaa;">

                  <?php } else{ ?> 
                    <img src="<?=base_url('assets/public/images/user.jpg');?>" alt="" class="img-fluid" style="height: 84px;
                    width: 90px;
                    border-radius: 5px;
                    box-shadow: 0 0 3px 0 #aaa;">
                  <?php } ?>

                                         </div>
                                        </div>
                                      </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="row">


                            <!-- <div class="col-md-3">
                                <a  href="<?=base_url('tts/dashboard/projectlisting')?>">
                                    <div class="card mini-stats-wid">
                                        <div class="card-body">
                                            <div class="media">
                                                <div class="media-body">
                                                    <p class="text-muted font-weight-medium">Total Projects <br>&nbsp;</p>
                                                    <h2 class="mb-0"><?=$projects?></h2>
                                                </div>

                                                <div class="mini-stat-icon avatar-sm rounded-circle bg-primary align-self-center">
                                                    <span class="avatar-title">
                                                        <i class="bx bx-task font-size-24"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div> -->
                            <div class="col-md-4">
                                <a   href="<?=base_url('tts/dashboard/projectlisting?project-type=cv')?>">
                                    <div class="card mini-stats-wid">
                                        <div class="card-body">
                                            <div class="media">
                                                <div class="media-body">
                                                    <p class="text-muted font-weight-medium">Total Projects</p>
                                                    <h2 class="mb-0"><?=$cvprojects?></h2>
                                                </div>

                                                <div class="mini-stat-icon avatar-sm rounded-circle bg-primary align-self-center">
                                                    <span class="avatar-title">
                                                        <i class="bx bx-task font-size-24"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>

                          <!--   <div class="col-md-3">
                                <a  href="<?=base_url('tts/dashboard/projectlisting?project-type=tts')?>">
                                    <div class="card mini-stats-wid">
                                        <div class="card-body">
                                            <div class="media">
                                                <div class="media-body">
                                                    <p class="text-muted font-weight-medium">Total ATS Projects</p>
                                                    <h2 class="mb-0"><?=$ttsprojects?></h2>
                                                </div>

                                                <div class="avatar-sm rounded-circle bg-primary align-self-center mini-stat-icon">
                                                    <span class="avatar-title rounded-circle bg-primary">
                                                        <i class="bx bx-check font-size-24"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div> -->
                                    
                             
                            <div class="col-md-4">
                                <a  href="<?=($tts_tasks_created) ? base_url('tts/dashboard/ttsTasksListCreated') : 'javascript:void(0)'?>">
                                    <div class="card mini-stats-wid">
                                        <div class="card-body">
                                            <div class="media">
                                                <div class="media-body">
                                                    <p class="text-muted font-weight-medium">Tickets Created By You</p>
                                                    <h2 class="mb-0"><?=$tts_tasks_created?></h2>
                                                </div>

                                                <div class="avatar-sm rounded-circle bg-primary align-self-center mini-stat-icon">
                                                    <span class="avatar-title rounded-circle bg-primary">
                                                        <i class="bx bx-check font-size-24"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-4">
                                <a  href="<?=($tts_tasks_assigned) ? base_url('tts/dashboard/ttsTasksListAssigned') : 'javascript:void(0)'?>">
                                    <div class="card mini-stats-wid">
                                        <div class="card-body" style="padding: 10px;">
                                            <div class="media">
                                                <div class="media-body">
                                                    <p class="text-muted font-weight-medium">Tickets Assigned To You</p>
                                                    <h2 class="mb-0"><?=$tts_tasks_assigned?></h2>
                                                </div>

                                                <div class="avatar-sm rounded-circle bg-primary align-self-center mini-stat-icon">
                                                    <span class="avatar-title rounded-circle bg-primary">
                                                        <i class="bx bx-check font-size-24"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            

                            </div>
                                


                            </div>
                          
                            
                        </div>
                         <?php if($tts_tasks > 0){ ?>
                        <div class="row">
                          <div class="col-md-12 text-center mt-3">
                            <div class="chartHead">
                              <h3>Ticket Distribution</h3>
                            </div>
                          </div>
                            <div class="col-md-6">
                                <figure class="highcharts-figure">
                                  <div id="chart1"></div>
                                </figure>
                            </div>
                            <div class="col-md-6">
                                <figure class="highcharts-figure">
                                  <div id="chart2"></div>
                                </figure>
                            </div>
                        </div>
                          <?php } ?>
                    </div>
                    <!-- end row -->
                </div>
            </div>
            <!-- end row -->
        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

    <!-- JAVASCRIPT -->

    <?php $this->load->view('tts/common/dashfooter');?>

    <?php $this->load->view('tts/common/dashfoot');?>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/data.js"></script>
<script src="https://code.highcharts.com/modules/drilldown.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>

<script>



 
Highcharts.chart('chart1', {
    chart: {
        type: 'column'
    },
    title: {
        text: 'User Wise'
    },

    xAxis: <?=$tts_tasks_users?>,
    
    yAxis: {
        min: 0,
        title: {
            text: 'Tickets '
        },
        stackLabels: {
            enabled: false,
            style: {
                fontWeight: 'bold',
                color: ( // theme
                    Highcharts.defaultOptions.title.style &&
                    Highcharts.defaultOptions.title.style.color
                ) || 'gray'
            }
        }
    },
    legend: {
        align: 'right',
        x: -30,
        verticalAlign: 'top',
        y: 25,
        floating: false,
        backgroundColor:
            Highcharts.defaultOptions.legend.backgroundColor || 'white',
        borderColor: '#CCC',
        borderWidth: 1,
        shadow: false
    },
    tooltip: {
        headerFormat: '<b>{point.x}</b><br/>',
        pointFormat: '{series.name}: {point.y}<br/>Total: {point.stackTotal}'
    },
    plotOptions: {
        column: {
            stacking: 'normal',
            dataLabels: {
                enabled: false
            },
            point: {
              events: {

                  click: function(e) { 

                    var categories = e.point.series.xAxis.userOptions.categories;
                    a = categories.indexOf(e.point.category);
                   location.href = this.series.userOptions.url+'tts_task_status_id='+this.series.userOptions.datatype+'&tts_task_assigned_to='+e.point.series.xAxis.userOptions.users_id[a];  

                  }
              }
          }
      }
        

        

    },
    series: <?=$user_series?>

},





);



Highcharts.chart('chart2', {
    chart: {
        type: 'column'
    },
    title: {
        text: 'Project Wise'
    },
    xAxis:  <?=$tts_tasks_projects?>,
    yAxis: {
        min: 0,
        title: {
            text: 'Tickets '
        },
        stackLabels: {
            enabled: false,
            style: {
                fontWeight: 'bold',
                color: ( // theme
                    Highcharts.defaultOptions.title.style &&
                    Highcharts.defaultOptions.title.style.color
                ) || 'gray'
            }
        }
    },
    legend: {
        align: 'right',
        x: -30,
        verticalAlign: 'top',
        y: 25,
        floating: false,
        backgroundColor:
            Highcharts.defaultOptions.legend.backgroundColor || 'white',
        borderColor: '#CCC',
        borderWidth: 1,
        shadow: false
    },
    tooltip: {
        headerFormat: '<b>{point.x}</b><br/>',
        pointFormat: '{series.name}: {point.y}<br/>Total: {point.stackTotal}'
    },
    plotOptions: {
        column: {
            stacking: 'normal',
            dataLabels: {
                enabled: false
            },
                        point: {
              events: {

                  click: function(e) { 

                    var categories = e.point.series.xAxis.userOptions.categories;
                    a = categories.indexOf(e.point.category);
                   location.href = this.series.userOptions.url+'tts_task_status_id='+this.series.userOptions.datatype+'&project_id='+e.point.series.xAxis.userOptions.project_id[a];  

                  }
              }
          }

        }

        

    },
    series: <?=$project_series?>

},





);
              
</script>
  </body>
  </html>
