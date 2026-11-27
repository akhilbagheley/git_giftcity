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
      <link rel="stylesheet" href="<?=base_url('assets/public/css/owl.carousel.min.css');?>"/>
      <link rel="stylesheet" href="<?=base_url('assets/public/css/owl.theme.default.min.css');?>"/>
      <link rel="stylesheet" href="<?=base_url('assets/public/css/lightbox.min.css');?>"/>

      
      <?php $this->load->view('common/dashhead');?>
      <?php $this->load->view('common/dashheader');?>
      <style type="text/css">
        
        .task_table_list thead tr th:nth-child(2) {
    width: 20%;
}
.project{ background: #fff; }

       .card-header[aria-expanded="true"] h5 a i:before{transform: rotate(-180deg);}
       .card-header h5 a i:before{transition: 0.5s;display: inline-block;}
.container-fluid{ max-width: 100%!important; }
       .card-header.stage, .card-header.track{background: none;}
       .card-header.stage h5 a{ background: #556ee6; padding: .30rem 1.25rem; font-size: 15px;}
       .card-header.track h5 a{ font-size: 15px; color:#e56b15; }
 .task_table_list thead tr th:nth-child(6), .task_table_list thead tr th:nth-child(5) {
    width: 15%;}
  .projectNameSelect{
    background: #ffffff;
    border: 1px solid #ccc !important;
    border-radius: 4px !important;
    margin-left: 0 !important;
    width: 100% !important;
  }
  .w20{
    width: 20%;
  }


  .main-block div{background: #f7f7f7;
    position: absolute;
    top: -34px;
    width: 196px;
    padding: 7px;
    left: 5px;
    border-radius: 4px;
}

.bg-danger{background:#ef5252 !important;}
select {
  text-align: center;
  text-align-last: center;
  /* webkit*/
}
option {
  text-align: left;
  /* reset to left*/
}

.item a {
    position: relative;
    display: block;
}

.item a:before{
  content: attr(data-content);
  position: absolute;
  background: #fff;
  opacity: 0;
  transition: 0.5s;
    position: absolute;
    background: #38383866;
    padding: 20px;
    margin: 51px 10px;
    bottom: 0;
    top: 0;
    color: #fff;
    text-align: center;
    font-size: 12px;
    overflow: hidden;
    min-width: 184px;
}

.item:hover a:before {
  opacity: 1;
    
}
.owl-nav{
position: absolute;
    top: 37%;
    right: 0;
    left: 0;
    height: 0;
}
.owl-next{right: 0;
    position: absolute;
}

.item a img {
    height: 200px;
    width: 200px;
}

span i.fa-user-cog {
    /* position: absolute; */
    /*margin-right: 0 !important;*/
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
span i.fa-comment{
  cursor: pointer;
}
.remarksModel .accordion .card{margin-bottom: 1px;}

.remarksModel .singlecomment{border:dashed 1px #bbb; padding: 10px 20px; border-radius: 7px; margin-bottom: 10px;}
.remarksModel .singlecomment .comment{max-width: 90%}
.remarksModel .singlecomment .comment .author{ font-weight: 600 }
.remarksModel .singlecomment .document{width: 90px; border-left: dashed 1px #ccc;}
.remarksModel .card-header {cursor: pointer;}

.card-accordian h5.mb-0{

  font-size: 13px;
}


      </style>
    </head>
    <body>
    
      <!-- ============================================================== -->
      <!-- Start right Content here -->
      <!-- ============================================================== -->
    <div class="main-content">
    
    
         <div class="page-content">
          <div class="se-pre-con"></div>
            <div class="container-fluid" style="max-width: 100% !important">


                            <div class="col-12">
                                <div class="page-title-box d-flex align-items-center justify-content-between pb-0">
                                    <ul class="list-inline project_name_drop">
                                    <li class="list-inline-item"><h4 class="mb-0 font-size-18">Task (<?=$titlePrefix?>)</h4></li>
                                    
                                </ul>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="<?= base_url('dashboard/dashboardreporting')?>">Dashboard</a></li>
                                            <li class="breadcrumb-item active">Task (<?=$titlePrefix?>)</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        

                              <div class="col-12">
                                 <div class="page-title-box d-flex align-items-center justify-content-between pageHeadDetail mb-2">
                                  <div></div>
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
                      <?php if(!empty($projects)){ ?>
<div class="col-md-12" >
<div role="button" class="card-header project">
   <h4 class="mb-0 text-center" style="font-weight: 700;color: #000d7d">
      <a >Prerequisite for other projects</a>
   </h4>
</div>
</div>
<?php } ?>
<?php foreach ($projects as $key => $project) { $project['project']['project_id']=$key?>
<div class="col-md-12" >
   <div class="">
      <div class=" ">
         <div id="accordion">
            <!-- heading  -->
            <div role="button" class="card-header project bg-soft-primary">
               <h5 class="mb-0 text-center">
                  <a ><?=$project['project']['project_title']?></a>
               </h5>
            </div>
            <!-- heading   -->
            <div id="main" class="collapse show">
               <?php $i=0; 
               foreach ($project['data'] as $key => $data) { $i=$key; ?>
               <div class="">
                  <div id="project-<?=$project['project']['project_id']?>-accordion-<?=$i?>">
                     <!-- card -->
                     <div class="card  ">
                        <!-- heading   -->
                        
                        <!-- heading   -->
                        <!-- block -->
                        
                           <?php if($data['tracks']==1){ ?>
                           <div class="card-header stage p-0 my-3" role="button" data-toggle="collapse" href="#project-<?=$project['project']['project_id']?>-project-<?=$i?>" class="collapsed <?=($i==0)? 'show' : ''?>" aria-expanded="false" aria-controls="project-<?=$project['project']['project_id']?>-project-<?=$i?>" id="project-<?=$project['project']['project_id']?>-heading-<?=$i?>">
                              <h5 class="mb-0  text-light">
                                 <a > <?=$data['stage_title']?> <i class="fa fa-caret-down" aria-hidden="true"></i></a>
                              </h5>
                           </div>
                           <div id="project-<?=$project['project']['project_id']?>-project-<?=$i?>" class="collapse <?=($i==0)? 'show' : ''?>" data-parent="#project-<?=$project['project']['project_id']?>-accordion-<?=$i?>" aria-labelledby="project-<?=$project['project']['project_id']?>-heading-<?=$i?>">
                              <div id="project-<?=$project['project']['project_id']?>-accordion-track<?=$i?>">
                                 <?php $j=0; foreach ($data['tracksTimelinedata'] as $key1 => $data1) { $j=$key1?>
                                 <div class=" ">
                                    <!-- heading   -->
                                    <div class="card-header track py-1" role="button" data-toggle="collapse" href="#project-<?=$project['project']['project_id']?>-project-<?=$j?>-stage-<?=$j?>-track-<?=$j?>" class="collapsed" aria-expanded="false" aria-controls="project-<?=$project['project']['project_id']?>-collapse-<?=$j?>-<?=$j?>" id="project-<?=$project['project']['project_id']?>-heading-<?=$j?>-<?=$j?>"> <h5 class="mb-0 ">
                                          <a > Track : <?=$data1['track_title']?> <i class="fa fa-caret-down" aria-hidden="true"></i></a>
                                       </h5>
                                    </div>
                                    <!-- heading   -->
                                    <!-- block -->
                                    <div id="project-<?=$project['project']['project_id']?>-project-<?=$j?>-stage-<?=$j?>-track-<?=$j?>" class="collapse <?=($j==0)? 'show' : ''?>" aria-labelledby="project-<?=$project['project']['project_id']?>-heading-<?=$j?>-<?=$j?>">
                                       <div class="card-body">
                                        <button class="btn btn-info back project-<?=$project['project']['project_id']?>-timelinetrack-<?=$key?>-<?=$key1?>" data-referId="project-<?=$project['project']['project_id']?>-timelinetrack-<?=$key?>-<?=$key1?>" style="display: none;margin-left: auto;">Back</button>
                                          <div id="project-<?=$project['project']['project_id']?>-timelinetrack-<?=$key?>-<?=$key1?>"></div>
                                       </div>
                                    </div>
                                    <!-- block -->
                                 </div>
                                 <?php } ?>
                              </div>
                           </div>
                           <?php }else{ ?>
                              <div class="card-header stage p-0 my-3" role="button" data-toggle="collapse" href="#project-<?=$project['project']['project_id']?>-project-<?=$i?>" class="collapsed <?=($i==0)? 'show' : ''?>" aria-expanded="false" aria-controls="project-<?=$project['project']['project_id']?>-project-<?=$i?>" id="project-<?=$project['project']['project_id']?>-heading-<?=$i?>">
                              <h5 class="mb-0  text-light">
                                 <a > <?=$data['stage_title']?> <i class="fa fa-caret-down" aria-hidden="true"></i></a>
                              </h5>
                           </div>
                           <div id="project-<?=$project['project']['project_id']?>-project-<?=$i?>" class="collapse <?=($i==0)? 'show' : ''?>" data-parent="#project-<?=$project['project']['project_id']?>-accordion-<?=$i?>" aria-labelledby="project-<?=$project['project']['project_id']?>-heading-<?=$i?>">
                              <div id="project-<?=$project['project']['project_id']?>-accordion-track<?=$i?>">
                                 <div class=" ">
                                    <!-- heading   -->
                                    <!-- heading   -->
                                    <!-- block -->
                                    <div id="project-<?=$project['project']['project_id']?>-project-<?=$i?>" class="collapse <?=($i==0)? 'show' : ''?>" aria-labelledby="project-<?=$project['project']['project_id']?>-heading-<?=$i?>">
                                      
                                       <div class="card-body">
                                        <button class="btn btn-info back project-<?=$project['project']['project_id']?>-timeline-<?=$key?>" data-referId="project-<?=$project['project']['project_id']?>-timeline-<?=$key?>" style="display: none;margin-left: auto;">Back</button>
                                          <div id="project-<?=$project['project']['project_id']?>-timeline-<?=$key?>"></div>
                                       </div>
                                    </div>
                                    <!-- block -->
                                 </div>
                              </div>
                           </div>
                           <?php } ?>
                        
                        <!-- block -->
                     </div>
                     <!-- card -->
                  </div>
               </div>
               <?php $i=$i++; } ?>
            </div>
            
         </div>
      </div>
   </div>
</div>
 <?php } ?>
            </div>
            <!-- end row -->
         </div>
         <!-- container-fluid -->
      </div>
    </div>
  </body>

      <!-- End Page-content -->
     
      <!-- Modal -->
      <div class="modal fade remarksModel" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
      </div>
      <?php $this->load->view('common/dashfooter');?>
    <?php $this->load->view('common/dashfoot');?>
    <script src="https://code.highcharts.com/gantt/highcharts-gantt.js"></script>
      <script src="https://code.highcharts.com/highcharts.js"></script>
      <script src="https://code.highcharts.com/highcharts-more.js"></script>
      <script src="https://code.highcharts.com/modules/solid-gauge.js"></script>
      <script src="https://code.highcharts.com/modules/exporting.js"></script>
      <script src="https://code.highcharts.com/modules/export-data.js"></script>
      <script src="https://code.highcharts.com/modules/accessibility.js"></script>
      <script src="<?=base_url('assets/public/js/owl.carousel.min.js') ?>"></script>
      <script src="<?=base_url('assets/public/js/lightbox.min.js') ?>"></script>


  <script src="https://code.highcharts.com/modules/xrange.js"></script>

  <script src="https://code.highcharts.com/modules/pattern-fill.js"></script>
  <script src="<?=base_url('assets/public/js/highchart-custom-event.js')?>"></script>
<script type="text/javascript">
      Highcharts.AST.allowedAttributes.push('data-id');
      Highcharts.AST.allowedAttributes.push('data-type');
      Highcharts.AST.allowedAttributes.push('title');

      $(document).on('click', '.card-accordian', function(){
        $('.card-accordian').find('.collapse').removeClass('show');
        $(this).find('.collapse').toggleClass("show");;
      })
      $(document).on('click', '.close', function(){
        $('.remarksModel').modal('hide');
      })
      $(document).on('click', '.openRemarksModelBtn', function(e){
        e.preventDefault();
        //alert("HI")
        var type = $(this).attr('data-type');
        var id = $(this).attr('data-id');
        openRemarksModel(type, id);
      });
      function openRemarksModel(type, id){
        loader(1);
        $.ajax({
          type: 'post',
          data: {type: type, id: id},
          dataType: 'json',
          url: '<?=base_url('Dashboard/openRemarksModel');?>'
        }).done(function(data) {
          $('.remarksModel').html(data.html);
          $('.remarksModel').modal('show');
          loader(0);
        });
        
      }
</script>
<script>
    $(window).on('load', function () {
          projectPhysicalProgressFilterGraph();
          $(".se-pre-con").fadeOut("slow");

        
    });
  Highcharts.setOptions({
      chart: {
          style: {
              fontFamily: 'Poppins, sans-serif'
          }
      }
  });
      var historyData = {};
        var historyPath = {};
        var mainData = {};
   function projectPhysicalProgressFilterGraph(){
  // DEPENDENT GRAPH //
  <?php foreach ($projects as $key => $project) { $project['project']['project_id']=$key?>
     <?php $i=0; 
     foreach ($project['data'] as $key => $data) { $i=$key; 
     if($data['tracks']==1){ 
        $j=0; foreach ($data['tracksTimelinedata'] as $key1 => $data1) { 
           if(empty($data1['timelines'])){ ?>
              $('#project-<?=$project['project']['project_id']?>-timelinetrack-<?=$key?>-<?=$key1?>').html('<span>No data found.</span>');

           <?php continue; } 
           ?>
        var Id = 'project-<?=$project['project']['project_id']?>-timelinetrack-<?=$key?>-<?=$key1?>';
        historyData[Id] = [];
        historyPath[Id] = [];
        mainData[Id] = [];
        console.log(historyData);
        mainData[Id].push(<?=json_encode($data1['timelines'])?>);
        Highcharts.ganttChart('project-<?=$project['project']['project_id']?>-timelinetrack-<?=$key?>-<?=$key1?>', {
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
                enabled: false,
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
                                if(e.point.childType=="subtask"){
                                $('#tracks').css('display', 'none');
                                //alert(Id);
                                //alert(e.point.childType);
                                   taskDrill('subtask', e.point.ids, e.point.task_id,'project-<?=$project['project']['project_id']?>-timelinetrack-<?=$key?>-<?=$key1?>');
                                }else{
                                   //alert(Id);
                                   $('#tracks').css('display', 'none');
                                   taskDrill('activities',e.point.ids, e.point.task_id,'project-<?=$project['project']['project_id']?>-timelinetrack-<?=$key?>-<?=$key1?>');

                                }
                                  
                            }
                        }
                    },
                    tooltip: {
                        //headerFormat: '',
                        pointFormat: '<b>Last Updated On: </b>{point.lastModified}<br/><b>Actual Progress: </b>{point.weightageProgress}%<br/><b>Required Progress: </b>{point.requiredPercentage}%<br/><b>Difference: </b>{point.diffrenceInProgress}%<br/><b>{point.expectedEndDateLabel}</b>{point.expectedEndDateValue}<b>{point.childStatusLabel} </b>{point.childStatus}{point.delayReason}',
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
                      var currentElement = <?=json_encode($data1['timelines'])?>;
                      var returnDiv = '';
                      var icon = '';
                      var remarks = '';
                      if(currentElement[pos].status=='delayed'){
                        remarks = '<i title="View Remarks" data-type="task" data-id="'+currentElement[pos].task_id+'" class="fas fa-comment openRemarksModelBtn" style="color: #556ee6;margin-right:5px !important"></i>';
                      }
                      if(currentElement[pos].tts_url){
                        icon = '<a href="'+currentElement[pos].tts_url+'" target="_blank"><i class="fas fa-user-cog mr-1" title="Assign ATS Task"></i></a>&nbsp;'
                        returnDiv = s_no+'. '+currentElement[pos].name;
                        returnDiv = icon + returnDiv;
                        var dependencyIcon = '<a href="<?=base_url()?>dashboard/dependreversetask/'+currentElement[pos].task_id+'/'+currentElement[pos].track_id+'/'+currentElement[pos].project_id+'"><i class="fa fa-code-branch mr-1" title="View Impacted Tasks" style="padding: 5px;"></i></a>&nbsp;';
                        returnDiv = icon + dependencyIcon + returnDiv;
                      }
                      return remarks+returnDiv;
                    },
                    events: {
                        // click: function(e) {
                        //   console.log(this);
                        //   var pos = this.pos;
                        //   var s_no = pos + 1;
                        //   var currentElement = <?=json_encode($data1['timelines'])?>;
                        //   //alert(currentElement[pos].tts_url);
                        //   //window.location.href = currentElement[pos].tts_url;
                        //   // if(currentElement[pos].tts_url){
                        //   //   window.open(currentElement[pos].tts_url, '_blank');
                        //   // }
                        // }
                    },
                    useHTML: true
                }
            },
            series: [{
                name: '',
                data: <?=json_encode($data1['timelines'])?>
            }]
        });
     <?php $j=$j+1;}}else{ ?>
        var Id = 'project-<?=$project['project']['project_id']?>-timeline-<?=$key?>';
        historyData[Id] = [];
        historyPath[Id] = [];
        mainData[Id] = [];
        console.log(historyData);
        mainData[Id].push(<?=json_encode($data['timelines'])?>);
           Highcharts.ganttChart('project-<?=$project['project']['project_id']?>-timeline-<?=$key?>', {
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
                enabled: false,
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
                                if(e.point.childType=="subtask"){
                                $('#tracks').css('display', 'none');
                                   taskDrill('subtask', e.point.ids, e.point.task_id,'project-<?=$project['project']['project_id']?>-timeline-<?=$key?>');
                                }else{
                                   $('#tracks').css('display', 'none');
                                   taskDrill('activities',e.point.ids, e.point.task_id,'project-<?=$project['project']['project_id']?>-timeline-<?=$key?>');

                                }
                                  
                            }
                        }
                    },
                    tooltip: {
                        //headerFormat: '',
                        pointFormat: '<b>Last Updated On: </b>{point.lastModified}<br/><b>Actual Progress: </b>{point.weightageProgress}%<br/><b>Required Progress: </b>{point.requiredPercentage}%<br/><b>Difference: </b>{point.diffrenceInProgress}%<br/><b>{point.expectedEndDateLabel}</b>{point.expectedEndDateValue}<b>{point.childStatusLabel} </b>{point.childStatus}{point.delayReason}',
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
                      var currentElement = <?=json_encode($data['timelines'])?>;
                      var returnDiv = '';
                      var icon = '';
                      var remarks = '';
                      if(currentElement[pos].status=='delayed'){
                        remarks = '<i title="View Remarks" data-type="task" data-id="'+currentElement[pos].task_id+'" class="fas fa-comment openRemarksModelBtn" style="color: #556ee6;margin-right:5px !important"></i>';
                      }
                      if(currentElement[pos].tts_url){
                        icon = '<a href="'+currentElement[pos].tts_url+'" target="_blank"><i class="fas fa-user-cog mr-1" title="Assign ATS Task"></i></a>&nbsp;'
                        returnDiv = s_no+'. '+currentElement[pos].name;
                        var dependencyIcon = '<a href="<?=base_url()?>dashboard/dependreversetask/'+currentElement[pos].task_id+'/'+currentElement[pos].track_id+'/'+currentElement[pos].project_id+'"><i class="fa fa-code-branch mr-1" title="View Impacted Tasks" style="padding: 5px;"></i></a>&nbsp;';
                        returnDiv = icon + dependencyIcon + returnDiv;
                      }
                      return remarks+returnDiv;
                    },
                    events: {
                        // click: function(e) {
                        //   console.log(this);
                        //   var pos = this.pos;
                        //   var s_no = pos + 1;
                        //   var currentElement = <?=json_encode($data['timelines'])?>;
                        //   //alert(currentElement[pos].tts_url);
                        //   //window.location.href = currentElement[pos].tts_url;
                        //   // if(currentElement[pos].tts_url){
                        //   //   window.open(currentElement[pos].tts_url, '_blank');
                        //   // }
                        // }
                    },
                    useHTML: true
                }
            },
            series: [{
                name: '',
                data: <?=json_encode($data['timelines'])?>
            }]
        });
     <?php }
     } ?>
    <?php } ?>
   }

  function tasktimelinegraphfill(data, id){
    console.log(data);
     // if(!mainData.length){mainData.push(data);}
     if(data.type=="TASK"){
        Highcharts.ganttChart(id, {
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
                enabled: false,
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
                                   
                                   if(e.point.childType=="subtask"){
                                      $('#tracks').css('display', 'none');
                                      taskDrill('subtask', e.point.ids, e.point.task_id,id);
                                   }else{
                                      $('#tracks').css('display', 'none');
                                      taskDrill('activities',e.point.ids, e.point.task_id,id);

                                   }
                                }
                                  
                            }
                        }
                    },
                    tooltip: {
                        //headerFormat: '',
                        pointFormat: '<b>Last Updated On: </b>{point.lastModified}<br/><b>Actual Progress: </b>{point.weightageProgress}%<br/><b>Required Progress: </b>{point.requiredPercentage}%<br/><b>Difference: </b>{point.diffrenceInProgress}%<br/><b>{point.expectedEndDateLabel}</b>{point.expectedEndDateValue}<b>{point.childStatusLabel} </b>{point.childStatus}{point.delayReason}',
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
                      var currentElement = data.graphDataTimeline;
                      var remarks = '';
                      if(currentElement[pos].status=='delayed'){
                        remarks = '<i title="View Remarks" data-type="task" data-id="'+currentElement[pos].task_id+'" class="fas fa-comment openRemarksModelBtn" style="color: #556ee6;margin-right:5px !important"></i>';
                      }
                      var icon = '<a href="'+currentElement[pos].tts_url+'" target="_blank"><i class="fas fa-user-cog mr-1" title="Assign ATS Task"></i></a>&nbsp;'
                      var returnDiv = s_no+'. '+currentElement[pos].name;
                      if(currentElement[pos].tts_url){
                        var dependencyIcon = '<a href="<?=base_url()?>dashboard/dependreversetask/'+currentElement[pos].task_id+'/'+currentElement[pos].track_id+'/'+currentElement[pos].project_id+'"><i class="fa fa-code-branch mr-1" title="View Impacted Tasks" style="padding: 5px;"></i></a>&nbsp;';
                        returnDiv = icon + dependencyIcon + returnDiv;
                      }
                      return remarks + returnDiv;
                    },
                    events: {
                        // click: function(e) {
                        //   console.log(this);
                        //   var pos = this.pos;
                        //   var s_no = pos + 1;
                        //   var currentElement = data.graphDataTimeline;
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
                data: data.graphDataTimeline
            }]
        });
     }else{
        Highcharts.ganttChart(id, {
            title: {
                text: 'Activity Timeline'
            },
            xAxis :[{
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
                enabled: false,
                selected: 5
            },
            plotOptions: {
                series: {
                    cursor: 'pointer',
                    colors: {
                        formatter: function() {
                          return this.point.color;
                        }
                    },
                    tooltip: {
                        // headerFormat: '',
                        pointFormat: '<b>Last Updated On: </b>{point.lastModified}<br/><b>Actual Progress: </b>{point.actualProgress}%<br/><b>Required Progress: </b>{point.requiredPercentage}%<br/><b>Difference: </b>{point.diffrenceInProgress}%<br/><b>{point.expectedEndDateLabel}</b>{point.expectedEndDateValue}<br/>',
                        //'{point.name}<br>Total Image: {point.totalImage}<br/><b>Last Modified: </b>{point.lastModified}',
                        // clusterFormat: 'Clustered points: {point.clusterPointsAmount}'
                    },
                    point: {
                      events: {
                          click: function(e) {
                              console.log(e.point.name);
                              if(e.point.url){
                                window.open(e.point.url, '_blank');
                                //location.href = e.point.url;
                              }
                                
                          }
                      }
                  }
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
                      var currentElement = data.graphDataTimeline;
                      var remarks = '';
                      if(currentElement[pos].status=='delayed'){
                        remarks = '<i title="View Remarks" data-type="activity" data-id="'+currentElement[pos].activity_id+'" class="fas fa-comment openRemarksModelBtn" style="color: #556ee6;margin-right:5px !important"></i>';
                      }
                      var icon = '<a href="'+currentElement[pos].tts_url+'" target="_blank"><i class="fas fa-user-cog mr-1" title="Assign ATS Task"></i></a>&nbsp;'
                      var returnDiv = s_no+'. '+currentElement[pos].name;
                      if(currentElement[pos].tts_url){
                        returnDiv = icon + returnDiv;
                      }
                          
                      return remarks + returnDiv;
                    },
                    events: {
                        // click: function(e) {
                        //   console.log(this);
                        //   var pos = this.pos;
                        //   var s_no = pos + 1;
                        //   var currentElement = data.graphDataTimeline;
                        //   //alert(currentElement[pos].tts_url);
                        //   //window.location.href = currentElement[pos].tts_url;
                        //   window.open(currentElement[pos].tts_url, '_blank');

                        // }
                    },
                    useHTML: true
                }
            },
            series: [{
                name: '',
                data: data.graphDataTimeline
            }]
        });
     }
  }


  function tasktimelinegraphfill(data, id){
    console.log(data);
     // if(!mainData.length){mainData.push(data);}
     if(data.type=="TASK"){
        Highcharts.ganttChart(id, {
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
                enabled: false,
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
                                   
                                   if(e.point.childType=="subtask"){
                                      $('#tracks').css('display', 'none');
                                      taskDrill('subtask', e.point.ids, e.point.task_id,id);
                                   }else{
                                      $('#tracks').css('display', 'none');
                                      taskDrill('activities',e.point.ids, e.point.task_id,id);

                                   }
                                }
                                  
                            }
                        }
                    },
                    tooltip: {
                        //headerFormat: '',
                        pointFormat: '<b>Last Updated On: </b>{point.lastModified}<br/><b>Actual Progress: </b>{point.weightageProgress}%<br/><b>Required Progress: </b>{point.requiredPercentage}%<br/><b>Difference: </b>{point.diffrenceInProgress}%<br/><b>{point.delayedByLabel}</b>{point.taskDelayedBy}<b>{point.expectedEndDateLabel}</b>{point.expectedEndDateValue}<b>{point.childStatusLabel} </b>{point.childStatus}{point.delayReason}',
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
                      var currentElement = data.graphDataTimeline;
                      var remarks = '';
                      if(currentElement[pos].status=='delayed'){
                        remarks = '<i title="View Remarks" data-type="task" data-id="'+currentElement[pos].task_id+'" class="fas fa-comment openRemarksModelBtn" style="color: #556ee6;margin-right:5px !important"></i>';
                      }
                      var icon = '<a href="'+currentElement[pos].tts_url+'" target="_blank"><i class="fas fa-user-cog mr-1" title="Assign ATS Task"></i></a>&nbsp;'
                      var returnDiv = s_no+'. '+currentElement[pos].name;
                      if(currentElement[pos].tts_url){
                        var dependencyIcon = '<a href="<?=base_url()?>dashboard/dependreversetask/'+currentElement[pos].task_id+'/'+currentElement[pos].track_id+'/'+currentElement[pos].project_id+'"><i class="fa fa-code-branch mr-1" title="View Impacted Tasks" style="padding: 5px;"></i></a>&nbsp;';
                        returnDiv = icon + dependencyIcon + returnDiv;
                      }
                      return remarks + returnDiv;
                    },
                    events: {
                        // click: function(e) {
                        //   console.log(this);
                        //   var pos = this.pos;
                        //   var s_no = pos + 1;
                        //   var currentElement = data.graphDataTimeline;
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
                data: data.graphDataTimeline
            }]
        });
     }else{
        Highcharts.ganttChart(id, {
            title: {
                text: 'Activity Timeline'
            },
            xAxis :[{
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
                enabled: false,
                selected: 5
            },
            plotOptions: {
                series: {
                    cursor: 'pointer',
                    colors: {
                        formatter: function() {
                          return this.point.color;
                        }
                    },
                    tooltip: {
                        // headerFormat: '',
                        pointFormat: '<b>Last Updated On: </b>{point.lastModified}<br/><b>Actual Progress: </b>{point.actualProgress}%<br/><b>Required Progress: </b>{point.requiredPercentage}%<br/><b>Difference: </b>{point.diffrenceInProgress}%<br/><b>{point.delayedByLabel}</b>{point.taskDelayedBy}<b>{point.expectedEndDateLabel}</b>{point.expectedEndDateValue}<br/>',
                        //'{point.name}<br>Total Image: {point.totalImage}<br/><b>Last Modified: </b>{point.lastModified}',
                        // clusterFormat: 'Clustered points: {point.clusterPointsAmount}'
                    },
                    point: {
                      events: {
                          click: function(e) {
                              console.log(e.point.name);
                              if(e.point.url){
                                window.open(e.point.url, '_blank');
                                //location.href = e.point.url;
                              }
                                
                          }
                      }
                  }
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
                      var currentElement = data.graphDataTimeline;
                      var remarks = '';
                      if(currentElement[pos].status=='delayed'){
                        remarks = '<i title="View Remarks" data-type="activity" data-id="'+currentElement[pos].activity_id+'" class="fas fa-comment openRemarksModelBtn" style="color: #556ee6;margin-right:5px !important"></i>';
                      }
                      var icon = '<a href="'+currentElement[pos].tts_url+'" target="_blank"><i class="fas fa-user-cog mr-1" title="Assign ATS Task"></i></a>&nbsp;'
                      var returnDiv = s_no+'. '+currentElement[pos].name;
                      if(currentElement[pos].tts_url){
                        returnDiv = icon + returnDiv;
                      }
                          
                      return remarks + returnDiv;
                    },
                    events: {
                        // click: function(e) {
                        //   console.log(this);
                        //   var pos = this.pos;
                        //   var s_no = pos + 1;
                        //   var currentElement = data.graphDataTimeline;
                        //   //alert(currentElement[pos].tts_url);
                        //   //window.location.href = currentElement[pos].tts_url;
                        //   window.open(currentElement[pos].tts_url, '_blank');

                        // }
                    },
                    useHTML: true
                }
            },
            series: [{
                name: '',
                data: data.graphDataTimeline
            }]
        });
     }
  }


        $(document).on('click', '.back', function(){
      // historyData.pop();
      // historyPath.pop();
      var referId = $(this).attr('data-referId');

      historyData[referId].pop();
      historyPath[referId].pop();
      
      console.log(historyData[referId].length, 'TOTAL RECORDS ON BACK');
      if(historyData[referId].length){
        console.log("MOVING TO", historyData[referId][historyData[referId].length - 1]);
        $('#path-'.referId).text(historyData[referId][historyData[referId].length - 1]);
        $('#path-'.referId).css('display', 'block');
        tasktimelinegraphfill(historyData[referId][historyData[referId].length - 1], referId);
        ////$('#reset').css('display', 'block');
        $('.'+referId).css('display', 'block');
      }else{
        console.log( mainData[referId])
        $('#path-'.referId).text("");
        $('#path-'.referId).css('display', 'none');
        var data = {};
        data.graphDataTimeline = mainData[referId][0];
        data.type = "TASK";
        tasktimelinegraphfill(data, referId);
      
        $('.'+referId).css('display', 'none');
      }
    });
    function taskDrill(type, ids, id, ele=''){
      $('.'+ele).css('display', 'block');
      if(type=="subtask"){
        $.ajax({
          type: 'post',
          data: {elementtype: type, ids: ids, id: id},
          dataType: 'json',
          url: '<?=base_url('dashboard/dashboardTaskTimelineGraphDrill');?>'
        }).done(function(data) {
          // If successful
          //alert(data.path)
          $('#path').text(data.path);
          $('#path').css('display', 'block');
          historyPath[ele].push(data.path);
           tasktimelinegraphfill(data.task_timeline, ele);
           historyData[ele].push(data.task_timeline);
           console.log(historyData.length, 'TOTAL RECORDS');
           ////$('#reset').css('display', 'block');
               $('.'+ele).css('display', 'block');
        }).fail(function(jqXHR, textStatus, errorThrown) {
          // If fail
          console.log(textStatus + ': ' + errorThrown);
        });
      }else{
        $.ajax({
          type: 'post',
          data: {elementtype: type, ids: ids, id: id},
          dataType: 'json',
          url: '<?=base_url('dashboard/dashboardTaskTimelineGraphDrill');?>'
        }).done(function(data) {
          // If successful
          // $('#path').text(data.path);
          // $('#path').css('display', 'block');
           $('#path').text(data.path);
           $('#path').css('display', 'block');
           tasktimelinegraphfill(data.task_timeline,ele);
           historyData[ele].push(data.task_timeline);
           historyPath[ele].push(data.path);
           ////$('#reset').css('display', 'block');
               $('.'+ele).css('display', 'block');
        }).fail(function(jqXHR, textStatus, errorThrown) {
          // If fail
          console.log(textStatus + ': ' + errorThrown);
        });
      }
    }

</script>