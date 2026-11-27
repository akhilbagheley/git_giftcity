<div class="col-md-12" >
   <div class="">
      <div class=" ">
         <div id="accordion">
            <!-- heading  -->
            <div role="button" class="card-header project">
               <h4 class="mb-0 text-center" style="font-weight: 700;color: #000d7d">
                  <a >Stage Wise Progress</a>
               </h4>
            </div>
            <!-- heading   -->
            <div id="main" class="collapse show">
               <?php $i=0; 
               foreach ($projectPhysicalProgressFilterData as $key => $data) { $i=$key; ?>
               <div class="">
                  <div id="accordion-<?=$i?>">
                     <!-- card -->
                     <div class="card mb-0 ">
                        <!-- heading   -->
                        
                        <!-- heading   -->
                        <!-- block -->
                        
                           <?php if($data['tracks']==1){ ?>
                           <div class="card-header stage p-0 my-3" role="button" data-toggle="collapse" href="#project-<?=$i?>" class="collapsed <?=($i==0)? 'show' : ''?>" aria-expanded="false" aria-controls="project-<?=$i?>" id="heading-<?=$i?>">
                              <h5 class="mb-0  text-light">
                                 <a > <?=$data['stage_title']?> <i class="fa fa-caret-down" aria-hidden="true"></i></a>
                              </h5>
                           </div>
                           <div id="project-<?=$i?>" class="collapse <?=($i==0)? 'show' : ''?>" data-parent="#accordion-<?=$i?>" aria-labelledby="heading-<?=$i?>">
                              <div id="accordion-track<?=$i?>">
                                 <?php $j=0; foreach ($data['tracksTimelinedata'] as $key1 => $data1) { $j=$key1?>
                                 <div class=" ">
                                    <!-- heading   -->
                                    <div class="card-header track py-1" role="button" data-toggle="collapse" href="#project-<?=$j?>-stage-<?=$j?>-track-<?=$j?>" class="collapsed" aria-expanded="false" aria-controls="collapse-<?=$j?>-<?=$j?>" id="heading-<?=$j?>-<?=$j?>"> <h5 class="mb-0 ">
                                          <a > Track : <?=$data1['track_title']?> <i class="fa fa-caret-down" aria-hidden="true"></i></a>
                                       </h5>
                                    </div>
                                    <!-- heading   -->
                                    <!-- block -->
                                    <div id="project-<?=$j?>-stage-<?=$j?>-track-<?=$j?>" class="collapse <?=($j==0)? 'show' : ''?>" aria-labelledby="heading-<?=$j?>-<?=$j?>">
                                       <div class="card-body">
                                        <button class="btn btn-info back timelinetrack-<?=$key?>-<?=$key1?>" data-referId="timelinetrack-<?=$key?>-<?=$key1?>" style="display: none;margin-left: auto;">Back</button>
                                          <div id="timelinetrack-<?=$key?>-<?=$key1?>"></div>
                                       </div>
                                    </div>
                                    <!-- block -->
                                 </div>
                                 <?php } ?>
                              </div>
                           </div>
                           <?php }else{ ?>
                              <div class="card-header stage p-0 my-3" role="button" data-toggle="collapse" href="#project-<?=$i?>" class="collapsed <?=($i==0)? 'show' : ''?>" aria-expanded="false" aria-controls="project-<?=$i?>" id="heading-<?=$i?>">
                              <h5 class="mb-0  text-light">
                                 <a > <?=$data['stage_title']?> <i class="fa fa-caret-down" aria-hidden="true"></i></a>
                              </h5>
                           </div>
                           <div id="project-<?=$i?>" class="collapse <?=($i==0)? 'show' : ''?>" data-parent="#accordion-<?=$i?>" aria-labelledby="heading-<?=$i?>">
                              <div id="accordion-track<?=$i?>">
                                 <div class=" ">
                                    <!-- heading   -->
                                    <!-- heading   -->
                                    <!-- block -->
                                    <div id="project-<?=$i?>" class="collapse <?=($i==0)? 'show' : ''?>" aria-labelledby="heading-<?=$i?>">
                                      
                                       <div class="card-body">
                                        <button class="btn btn-info back timeline-<?=$key?>" data-referId="timeline-<?=$key?>" style="display: none;margin-left: auto;">Back</button>
                                          <div id="timeline-<?=$key?>"></div>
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
<?php if(!empty($projects)){ ?>
<div class="col-md-12" style="margin-top: 10px;">
<div role="button" class="card-header project">
   <h4 class="mb-0 text-center" style="font-weight: 700;color: #000d7d">
      <a >Dependent Tasks</a>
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
<script>
   // THE CHART
   
   function projectPhysicalProgressFilterGraph(){
    <?php $i=0; 
   foreach ($projectPhysicalProgressFilterData as $key => $data) { $i=$key; 
   if($data['tracks']==1){ 
      $j=0; foreach ($data['tracksTimelinedata'] as $key1 => $data1) { 
         if(empty($data1['timelines'])){ ?>
            $('#timelinetrack-<?=$key?>-<?=$key1?>').html('<span>No data found.</span>');

         <?php continue; } 
         ?>
      var Id = 'timelinetrack-<?=$key?>-<?=$key1?>';
      historyData[Id] = [];
      historyPath[Id] = [];
      mainData[Id] = [];
      console.log(historyData);
      mainData[Id].push(<?=json_encode($data1['timelines'])?>);
      Highcharts.ganttChart('timelinetrack-<?=$key?>-<?=$key1?>', {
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
                                 taskDrill('subtask', e.point.ids, e.point.task_id,'timelinetrack-<?=$key?>-<?=$key1?>');
                              }else if(e.point.childType=="activity"){
                                 //alert(Id);
                                 $('#tracks').css('display', 'none');
                                 taskDrill('activities',e.point.ids, e.point.task_id,'timelinetrack-<?=$key?>-<?=$key1?>');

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
                    var currentElement = <?=json_encode($data1['timelines'])?>;
                    var icon = '<i class="fas fa-user-cog mr-1" title="Assign ATS Task"></i>&nbsp;'
                    var returnDiv = s_no+'. '+currentElement[pos].name;
                    if(currentElement[pos].tts_url){
                      returnDiv = icon + returnDiv;
                    }
                    return returnDiv;
                  },
                  events: {
                      click: function(e) {
                        console.log(this);
                        var pos = this.pos;
                        var s_no = pos + 1;
                        var currentElement = <?=json_encode($data1['timelines'])?>;
                        //alert(currentElement[pos].tts_url);
                        //window.location.href = currentElement[pos].tts_url;
                        // if(currentElement[pos].tts_url){
                        //   window.open(currentElement[pos].tts_url, '_blank');
                        // }
                      }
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
      var Id = 'timeline-<?=$key?>';
      historyData[Id] = [];
      historyPath[Id] = [];
      mainData[Id] = [];
      console.log(historyData);
      mainData[Id].push(<?=json_encode($data['timelines'])?>);
         Highcharts.ganttChart('timeline-<?=$key?>', {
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
                                 taskDrill('subtask', e.point.ids, e.point.task_id,'timeline-<?=$key?>');
                              }else if(e.point.childType=="activity"){
                                 $('#tracks').css('display', 'none');
                                 taskDrill('activities',e.point.ids, e.point.task_id,'timeline-<?=$key?>');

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
                    var currentElement = <?=json_encode($data['timelines'])?>;
                    var icon = '<i class="fas fa-user-cog mr-1" title="Assign ATS Task"></i>&nbsp;'
                    var returnDiv = s_no+'. '+currentElement[pos].name;
                    if(currentElement[pos].tts_url){
                      returnDiv = icon + returnDiv;
                    }
                    return returnDiv;
                  },
                  events: {
                      click: function(e) {
                        console.log(this);
                        var pos = this.pos;
                        var s_no = pos + 1;
                        var currentElement = <?=json_encode($data['timelines'])?>;
                        //alert(currentElement[pos].tts_url);
                        //window.location.href = currentElement[pos].tts_url;
                        // if(currentElement[pos].tts_url){
                        //   window.open(currentElement[pos].tts_url, '_blank');
                        // }
                      }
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
                                }else if(e.point.childType=="activity"){
                                   //alert(Id);
                                   $('#tracks').css('display', 'none');
                                   taskDrill('activities',e.point.ids, e.point.task_id,'project-<?=$project['project']['project_id']?>-timelinetrack-<?=$key?>-<?=$key1?>');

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
                      var currentElement = <?=json_encode($data1['timelines'])?>;
                      var icon = '<i class="fas fa-user-cog mr-1" title="Assign ATS Task"></i>&nbsp;'
                      var returnDiv = s_no+'. '+currentElement[pos].name;
                      if(currentElement[pos].tts_url){
                        returnDiv = icon + returnDiv;
                      }
                      return returnDiv;
                    },
                    events: {
                        click: function(e) {
                          console.log(this);
                          var pos = this.pos;
                          var s_no = pos + 1;
                          var currentElement = <?=json_encode($data1['timelines'])?>;
                          //alert(currentElement[pos].tts_url);
                          //window.location.href = currentElement[pos].tts_url;
                          // if(currentElement[pos].tts_url){
                          //   window.open(currentElement[pos].tts_url, '_blank');
                          // }
                        }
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
                      var currentElement = <?=json_encode($data['timelines'])?>;
                      var icon = '<i class="fas fa-user-cog mr-1" title="Assign ATS Task"></i>&nbsp;'
                      var returnDiv = s_no+'. '+currentElement[pos].name;
                      if(currentElement[pos].tts_url){
                        returnDiv = icon + returnDiv;
                      }
                      return returnDiv;
                    },
                    events: {
                        click: function(e) {
                          console.log(this);
                          var pos = this.pos;
                          var s_no = pos + 1;
                          var currentElement = <?=json_encode($data['timelines'])?>;
                          //alert(currentElement[pos].tts_url);
                          //window.location.href = currentElement[pos].tts_url;
                          // if(currentElement[pos].tts_url){
                          //   window.open(currentElement[pos].tts_url, '_blank');
                          // }
                        }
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
                      var currentElement = data.graphDataTimeline;
                      var icon = '<i class="fas fa-user-cog mr-1" title="Assign ATS Task"></i>&nbsp;'
                      var returnDiv = s_no+'. '+currentElement[pos].name;
                      if(currentElement[pos].tts_url){
                        returnDiv = icon + returnDiv;
                      }
                      return returnDiv;
                    },
                    events: {
                        click: function(e) {
                          console.log(this);
                          var pos = this.pos;
                          var s_no = pos + 1;
                          var currentElement = data.graphDataTimeline;
                          //alert(currentElement[pos].tts_url);
                          //window.location.href = currentElement[pos].tts_url;
                          if(currentElement[pos].tts_url){
                            window.open(currentElement[pos].tts_url, '_blank');
                          }
                        }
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
                      var icon = '<i class="fas fa-user-cog mr-1" title="Assign ATS Task"></i>&nbsp;'
                      var returnDiv = s_no+'. '+currentElement[pos].name;
                      if(currentElement[pos].tts_url){
                        returnDiv = icon + returnDiv;
                      }
                          
                      return returnDiv;
                    },
                    events: {
                        click: function(e) {
                          console.log(this);
                          var pos = this.pos;
                          var s_no = pos + 1;
                          var currentElement = data.graphDataTimeline;
                          //alert(currentElement[pos].tts_url);
                          //window.location.href = currentElement[pos].tts_url;
                          window.open(currentElement[pos].tts_url, '_blank');

                        }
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
</script>