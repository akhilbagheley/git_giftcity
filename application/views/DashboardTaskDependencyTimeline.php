 <!doctype html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <title>User-Dashboard</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta content="" name="description" />
      <meta content="pwc" name="author" />
      <!-- App favicon -->
      <link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
      <link rel="stylesheet" href="<?=base_url('assets/public/css/theme1.css');?>"/>
      
      <?php $this->load->view('common/dashhead');?>
      <?php $this->load->view('common/dashheader');?>
      <style type="text/css">
        
         .task_table_list thead tr th:nth-child(2) {
             width: 20%;
         }
         .task_table_list thead tr th:nth-child(6), .task_table_list thead tr th:nth-child(5) {
             width: 15%;}
                         .highcharts-treegrid-node-level-1 {
    cursor: pointer !important;
}
span i.fa-user-cog {
    /* position: absolute; */
    margin-right: 0 !important;
    /* right: 0; */
    background: #ffffff;
    padding: 5px;
    border-radius: 50px;
    width: 22px;
    height: 22px;
    font-size: 11px;
    line-height: 11px;
    /* bottom: 5px; */
    color: #546ee5;
}
.switch .btn{
  padding: 2px;
}
.card-header.stage h5 a {
    background: #6a0d0c !important;
}
               </style>
               <!-- ============================================================== -->
               <!-- Start right Content here -->
               <!-- ============================================================== -->
   </head>
<body>
  <?php
  $titlePrefix = "";
  if(!isset($graphType)){
    $graphType = "";
  }
  switch ($graphType) {
    case 'dependreverse':
      $titlePrefix = "Prerequisite for other projects";
      break;
    case 'depend':
      $titlePrefix = "Dependent";
      break;
    case 'dependlisting':
      $titlePrefix = "Impacted Task";
      break;
    default:
      $titlePrefix = "";
      break;
  }
  ?>
<div class="main-content">
   <div class="page-content">
    <div class="se-pre-con" style="display: none"></div>
      <div class="container-fluid ">
         <div class="row">
            <div class="col-12">
               <div class="page-title-box d-flex align-items-center justify-content-between pageHeadDetail pb-0">
                  <h4 class="mb-0 font-size-18"><strong>Project Name:</strong> <?=$projectTitle->project_title?><br><small><span class="project-title-text">Tasks <?=($titlePrefix!="") ? " (".$titlePrefix.")" : ""?></span></small></h4>
                  <div class="page-title-right">
                     <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="<?=base_url()?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?=base_url('dashboard/dashboardreporting/'); ?>">Dashboard</a></li>
                        
                        <!-- <li class="breadcrumb-item"><a href="<?=base_url('dashboard/projectreporting/'.$type)?>">Reporting</a></li> -->
                        <li class="breadcrumb-item active">Tasks</li>
						 <a href="javascript:void(0)" type="button" onclick="window.history.go(-1);" class="btn btn-primary btn-sm"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
                     </ol>
					  
                  </div>
               </div>
            </div>
         </div>


          <div class="row">
            <div class="col-12">
               <div class="page-title-box d-flex align-items-center justify-content-between pageHeadDetail mb-2">
                  <?php if($graphType!="dependlisting"){ ?>
                    <div class="mb-0 switch row" style="margin:0 "> 
                      <p class="mb-0" style="display: table-cell;"> 
                      <div class="form-group" style="margin-left: 0px; margin-bottom: 0px">

                        <select class="form-control projectSwitch" name="projectSwitch" style="height: 31px;padding: 0px;" id="projectSwitch">
                          <option value="0">All Projects</option>
                          <?php foreach ($allProjects as $key => $project) { ?>
                            <option value="<?=$project->project_id?>"><?=$project->project_title?></option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>

                    <div class="mb-0 switch row trackSwitchFilter" style="margin:0;display: none; flex: auto;"> 
                      <div class="d-inline-flex" style="padding-left: 20px;">
                      <p class="mb-0 d-inline" style="display: table-cell;"> 
                      <strong style="vertical-align: sub">Track : </strong> 
                      </p>
                      <div class="form-group d-inline" style="margin-left: 10px; margin-bottom: 0px">

                        <select class="form-control trackSwitch" name="trackSwitch" style="height: 31px;padding: 0px;" id="trackSwitch">
                          
                        </select>
                      </div>
                      </div>
                    </div>
                  <?php }else{ ?>
                    <h4></h4>
                  <?php } ?>
                  <div class="page-title-right">
                     
            <ul class="list-inline statusDots">
            <li class="list-inline-item"><div class="dot not_started"></div><strong>Not Started</strong></li>
            <li class="list-inline-item"><div class="dot on_time"></div><strong>On Time</strong></li>
            <li class="list-inline-item"><div class="dot delayed_status"></div><strong>Delayed</strong></li>
            <li class="list-inline-item"><div class="dot completed_status"></div><strong>Completed</strong></li>
            </ul>
                  </div>
               </div>
            </div>
         </div>



         <div class="card">
            <div class="card-box">
               <div id="container" class="col-md-12 highcharts-figure">
               </div>
            </div>
         </div>
      </div>
      <!-- container-fluid -->
   </div>
</div>
<?php $this->load->view('common/dashfooter');?>
<?php $this->load->view('common/dashfoot');?>
<script src="https://code.highcharts.com/gantt/highcharts-gantt.js"></script>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/xrange.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<script src="https://code.highcharts.com/modules/pattern-fill.js"></script>
<script src="<?=base_url('assets/public/js/highchart-custom-event.js')?>"></script>
<script type="text/javascript">
  $(document).ready(function(){
    $('.projectSwitch').change(function(){
      $('#trackSwitch').html('');
      // if($(this).val()!='0'){
        //getGraphData();
        var project_id = $('.projectSwitch option:selected').val();
        var trackdata = "<?=$trackdata?>";
        $.ajax({
           type: "POST",
           url: "<?=base_url('dashboard/getTracks')?>",
           data: {
              project_id : project_id,
              trackdata: trackdata
           },
           dataType:'json',
           success: function(data){
            if(data.status==1){
              $('.trackSwitchFilter').css('display', 'block');
              $('#trackSwitch').html(data.tracks);
            }else{
               $('.trackSwitchFilter').css('display', 'none');
              getGraphData();
            }
           }
        });
      // }
    });
  })
$('.trackSwitchFilter').change(function(){
  getGraphData();
})
function getGraphData(){
  var taskIds = "<?=$task_ids?>";
  var task_status_type = "<?=$task_status_type?>";
  var graphType = "<?=$graphType?>";
  //alert(taskIds);
  var trackId = $('#trackSwitch option:selected').val();
  var project_id = $('.projectSwitch option:selected').val();
  loader(1);
  $.ajax({
     type: "POST",
     url: "<?=base_url('dashboard/taskdependencyreportingAjax')?>",
     data: {
        taskIds : taskIds,
        project_id : project_id,
        task_status_type: task_status_type,
        graphType: graphType,
        trackId: trackId
     },
     dataType:'json',
     success: function(data){
      loader(0);
      Highcharts.ganttChart('container', {
          title: {
              text: 'Tasks Timeline'
          },
          xAxis : [{
            tickInterval: 1000 * 60 * 60 * 24 * 30 // MONTH
          }],
          navigator: {
              enabled: false,
              liveRedraw: true,
              series: {
                  type: 'gantt',
                  pointPlacement: 0.5,
                  pointPadding: 0.25
              },
              yAxis: {
                  min: 0,
                  max: 3,
                  reversed: true,
                  categories: []
              }
          },
          scrollbar: {
              enabled: false
          },
          rangeSelector: {
              enabled: true,
              selected: 5
          },
          plotOptions: {
              series: {
                  cursor: 'pointer',
                  point: {
                      events: {
                          click: function(e) {
                              console.log(e.point.name);
                              var currentElementIndex = this.series.index;
                              var currentElement = this.series.data[currentElementIndex]
                              console.log(currentElement.name);
                              // return false;
                              console.log(currentElement);
                              if(e.point.url){
                                var url = "<?=base_url()?>"+e.point.url;
                                location.href = url;
                              }
                                
                          }
                      }
                  },
                  tooltip: {
                      //headerFormat: '',
                      pointFormat: '<b>Last Updated On: </b>{point.lastModified}<br/><b>Actual Progress: </b>{point.weightageProgress}%<br/><b>Required Progress: </b>{point.requiredPercentage}%<br/><b>Difference: </b>{point.diffrenceInProgress}%<br/><b>{point.expectedEndDateLabel}</b>{point.expectedEndDateValue}<b>{point.childStatusLabel} </b>{point.childStatus}<br/>',
                      // clusterFormat: 'Clustered points: {point.clusterPointsAmount}'
                  },
              },
              gantt: {
                  dataLabels: {
                      enabled: true,
                      style: {
                          strokeWidth: 0,
                      },
                      formatter: function() {
                          // var no = this.point.index+1;
                          return this.point.text
                      },
                  },
              }
          },
          yAxis: {
              opposite: false,
              labels: {
                  formatter: function(e) {
                    var pos = this.pos;
                    var s_no = pos + 1;
                    var currentElement = <?=json_encode($graphData)?>;
                    var icon = '<a href="'+currentElement[pos].tts_url+'"><i class="fas fa-user-cog mr-1" title="Assign ATS Task"></i></a>'
                    var returnDiv = s_no+'. '+currentElement[pos].name;
                    if(currentElement[pos].tts_url){
                      // returnDiv = icon + returnDiv;task_id
                      var graphType = "<?=$graphType?>";
                      if(graphType=="dependreverse"){
                        var dependencyIcon = '<a href="<?=base_url()?>dashboard/dependreversetask/'+currentElement[pos].task_id+'/'+currentElement[pos].track_id+'/'+currentElement[pos].project_id+'"><i class="fa fa-code-branch mr-1" title="View Impacted Tasks" style="padding: 5px;"></i></a>&nbsp;';
                        returnDiv = icon + dependencyIcon + returnDiv;
                      }else{
                        returnDiv = icon + returnDiv;
                      }
                    }
                    return returnDiv;
                  },
                  events: {
                      // click: function(e) {
                      //   console.log(this);
                      //   var pos = this.pos;
                      //   var s_no = pos + 1;
                      //   var currentElement = data.graphData;
                      //   //alert(currentElement[pos].tts_url);
                      //   //window.location.href = currentElement[pos].tts_url;
                      //   if(currentElement[pos].tts_url){
                      //     window.open(currentElement[pos].tts_url, '_blank');
                      //   }
                      // }
                  },
                  useHTML: true
              }
          },
          series: [{
              name: '',
              data: data.graphData
          }]
      });
     }
  });
}

    Highcharts.setOptions({
        chart: {
            style: {
                fontFamily: 'Poppins, sans-serif'
            }
        }
    });


   $(document).ready(function(){
      Highcharts.ganttChart('container', {
          title: {
              text: 'Tasks Timeline'
          },
          xAxis : [{
            tickInterval: 1000 * 60 * 60 * 24 * 30 // MONTH
          }],
          navigator: {
              enabled: false,
              liveRedraw: true,
              series: {
                  type: 'gantt',
                  pointPlacement: 0.5,
                  pointPadding: 0.25
              },
              yAxis: {
                  min: 0,
                  max: 3,
                  reversed: true,
                  categories: []
              }
          },
          scrollbar: {
              enabled: false
          },
          rangeSelector: {
              enabled: true,
              selected: 5
          },
          plotOptions: {
              series: {
                  cursor: 'pointer',
                  point: {
                      events: {
                          click: function(e) {
                              console.log(e.point.name);
                              var currentElementIndex = this.series.index;
                              var currentElement = this.series.data[currentElementIndex]
                              console.log(currentElement.name);
                              // return false;
                              console.log(currentElement);
                              if(e.point.url){
                                var url = "<?=base_url()?>"+e.point.url;
                                location.href = url;
                              }
                                
                          }
                      }
                  },
                  tooltip: {
                      //headerFormat: '',
                      pointFormat: '<b>Last Updated On: </b>{point.lastModified}<br/><b>Actual Progress: </b>{point.weightageProgress}%<br/><b>Required Progress: </b>{point.requiredPercentage}%<br/><b>Difference: </b>{point.diffrenceInProgress}%<br/><b>{point.expectedEndDateLabel}</b>{point.expectedEndDateValue}<b>{point.childStatusLabel} </b>{point.childStatus}<br/>',
                      // clusterFormat: 'Clustered points: {point.clusterPointsAmount}'
                  },
              },
              gantt: {
                  dataLabels: {
                      enabled: true,
                      style: {
                          strokeWidth: 0,
                      },
                      formatter: function() {
                          // var no = this.point.index+1;
                          return this.point.text
                      },
                  },
              }
          },
          yAxis: {
              opposite: false,
              labels: {
                  formatter: function(e) {
                    var pos = this.pos;
                    var s_no = pos + 1;
                    var currentElement = <?=json_encode($graphData)?>;
                    var icon = '<a href="'+currentElement[pos].tts_url+'"><i class="fas fa-user-cog mr-1" title="Assign ATS Task"></i></a>'
                    var returnDiv = s_no+'. '+currentElement[pos].name;
                    if(currentElement[pos].tts_url){
                      // returnDiv = icon + returnDiv;task_id
                      var graphType = "<?=$graphType?>";
                      if(graphType=="dependreverse"){
                        var dependencyIcon = '<a href="<?=base_url()?>dashboard/dependreversetask/'+currentElement[pos].task_id+'/'+currentElement[pos].track_id+'/'+currentElement[pos].project_id+'"><i class="fa fa-code-branch mr-1" title="View Impacted Tasks" style="padding: 5px;"></i></a>&nbsp;';
                        returnDiv = icon + dependencyIcon + returnDiv;
                      }else{
                        returnDiv = icon + returnDiv;
                      }
                    }
                    return returnDiv;
                  },
                  events: {
                      // click: function(e) {
                      //   console.log(this);
                      //   var pos = this.pos;
                      //   var s_no = pos + 1;
                      //   var currentElement = <?=json_encode($graphData)?>;
                      //   //alert(currentElement[pos].tts_url);
                      //   //window.location.href = currentElement[pos].tts_url;
                      //   if(currentElement[pos].tts_url){
                      //     window.open(currentElement[pos].tts_url, '_blank');
                      //   }
                      // }
                  },
                  useHTML: true
              }
          },
          series: [{
              name: '',
              data: <?=json_encode($graphData)?>
          }]
      });
   });
 // $(document).ready(function(){
 //  $('')
 // })
</script>
</body>