<style type="text/css">
g.highcharts-axis-labels.highcharts-xaxis-labels.highcharts-grid-axis text {
    color: white !important;
    fill: white !important;
}
.card-header .track h5 {
    color: #ff9f00;
}
button.btn.btn-info.back {
    position: absolute;
    top: 24px;
    right: 11px;
    z-index: 1;
    padding: 4px 11px;
}
</style>
<div class="row">
  <div class="col-md-12" >
     <div class="">
        <div class="stageConstructProgress card-box mb-4">
          <div class="card-box-header">
            <h4 class="text-uppercase">Stage Wise Task Progress</h4>
          </div>
            
          <div class="multipl_txt card-box-content">
              <div class="row" style="margin-left:-5px;margin-right:-5px;">
                  <div class="col-md-12 border_rounds">
                    <div class="row">
                      <div class="col-md-4 text-right">
                        <span class="stage_txt">&nbsp; Stage &nbsp;</span>
                      </div>
                        <div class="col-md-8">
                          <div class="scrollers_btm">
                            <div class="col-md-8s line_fle">
                              <ul class="nav nav-tabs" role="tablist">
                                  
                                  <?php $i = 0;
                                  foreach ($projectPhysicalProgressFilterData as $key => $data) {
                                      $i = $key; ?>
                                      <li class="nav-item">
                                          <a class="nav-link <?= ($i == 0) ? 'active' : '' ?>" data-toggle="tab" href="#project-<?= $i ?>" role="tab"><?= $data['stage_title'] ?></a>
                                      </li>
                                  <?php $i = $i++;
                                  } ?>
                              </ul>
                            </div>
                          </div>
                        </div>
                    </div>
                      
                        <div class="tab-content neeTabAjx">
                          <?php $i = 0;
                          foreach ($projectPhysicalProgressFilterData as $key => $data) {
                              $i = $key; ?>
                              <div class="row tab-pane <?= ($i == 0) ? 'active' : '' ?> " id="project-<?= $i ?>" role="tabpanel" style="margin: 0px;">
                                  <?php if ($data['tracks'] == 1) { ?>
                                      <div class="card-header stage p-0 my-3" role="button" data-toggle="collapse" href="#project-<?=$i?>" class="collapsed <?=($i==0)? 'show' : ''?>" aria-expanded="false" aria-controls="project-<?=$i?>" id="heading-<?=$i?>">
                          
                            </div>
                            <div id="project-<?=$i?>" class="collapse <?=($i==0)? 'show' : ''?>" data-parent="#accordion-<?=$i?>" aria-labelledby="heading-<?=$i?>">
                              <div id="accordion-track<?=$i?>">
                                  <?php $j=0; foreach ($data['tracksTimelinedata'] as $key1 => $data1) { $j=$key1?>
                                  <div class=" ">
                                    
                                    <div class="card-header track py-1" role="button" data-toggle="collapse" href="#project-<?=$j?>-stage-<?=$j?>-track-<?=$j?>" class="collapsed" aria-expanded="false" aria-controls="collapse-<?=$j?>-<?=$j?>" id="heading-<?=$j?>-<?=$j?>"> <h5 class="mb-0 ">
                                          <a > Track : <?=$data1['track_title']?> <i class="fa fa-caret-down" aria-hidden="true"></i></a>
                                        </h5>
                                    </div>
                                    
                                    <div id="project-<?=$j?>-stage-<?=$j?>-track-<?=$j?>" class="collapse <?=($j==0)? 'show' : ''?>" aria-labelledby="heading-<?=$j?>-<?=$j?>">
                                        <div class="card-body">
                                        <button class="btn btn-info back timelinetrack-<?=$key?>-<?=$key1?>" data-referId="timelinetrack-<?=$key?>-<?=$key1?>" style="display: none;margin-left: auto;">Back</button>
                                          <div id="timelinetrack-<?=$key?>-<?=$key1?>"></div>
                                        </div>
                                    </div>
                                  
                                  </div>
                                  <?php } ?>
                              </div>
                            </div>

                            <?php } else { ?>
                                <button class="btn btn-info back timeline-<?= $key ?>" data-referId="timeline-<?= $key ?>" style="display: none;">Back</button>
                                <div id="timeline-<?= $key ?>"></div>
                            <?php } ?>
                        </div>
                    <?php $i = $i++;
                    } ?>
                      </div>
                  </div>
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
                 <h4 class="mb-0 text-center">
                    <b ><?=$project['project']['project_title']?></b>
                 </h4>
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
                             <div class="card-header stage stageNew" role="button" data-toggle="collapse" href="#project-<?=$project['project']['project_id']?>-project-<?=$i?>" class="collapsed <?=($i==0)? 'show' : ''?>" aria-expanded="false" aria-controls="project-<?=$project['project']['project_id']?>-project-<?=$i?>" id="project-<?=$project['project']['project_id']?>-heading-<?=$i?>">
                                <h5 class="mb-0  text-light">
                                   <a data-toggle="tooltip" data-placement="right" title="Text1"><strong>Stage:</strong> <?=$data['stage_title']?> <i class="fa fa-caret-down" aria-hidden="true"></i></a>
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
                                <div class="card-header stage stageNew" role="button" data-toggle="collapse" href="#project-<?=$project['project']['project_id']?>-project-<?=$i?>" class="collapsed <?=($i==0)? 'show' : ''?>" aria-expanded="false" aria-controls="project-<?=$project['project']['project_id']?>-project-<?=$i?>" id="project-<?=$project['project']['project_id']?>-heading-<?=$i?>">
                                <h5 class="mb-0  text-light">
                                   <a data-toggle="tooltip" data-placement="right" title="Text1"><strong>Stage:</strong> <?=$data['stage_title']?> <i class="fa fa-caret-down" aria-hidden="true"></i></a>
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
  
  
   <script>
    $(document).ready(function () {
     $('[data-toggle="tooltip"]').tooltip();
     });
  
   </script>
   <script>
    $(document).ready(function () {
     $(document).on("click", ".text-light a", function () {
      if ($(this).parents(".card-header").hasClass("collapsed")){
          $(this).attr('data-original-title', 'Text2');
      }else{
        $(this).attr('data-original-title', 'Text1');
      }
      });
   });
   </script>
  
  <script>
     // THE CHART


        // THE CHART
    function drawXAxisBackground() {
        var chart = this,
            xAxis = chart.xAxis[0],
            height = 48,
            position = {
                x: chart.plotLeft,
                y: chart.plotTop - height,
                width: xAxis.len,
                height: height
            };

        if (!xAxis.background) {
            xAxis.background = chart.renderer.rect().attr({
                fill: '#005bae',
                color:'white',
                zIndex: 0
            }).attr(position).add();
        } else {
            xAxis.background.animate(position);
        }
    }
// TIMELINE
    // function projectPhysicalProgressFilterGraph() {
        // Helper function to create a Gantt chart
        // function createGanttChart(containerId, data, title) {
        //     Highcharts.ganttChart(containerId, {
        //         chart: {
        //             events: {
        //                 render: drawXAxisBackground
        //             }
        //         },
        //         title: {
        //             text: title
        //         },
        //         xAxis: [{
        //             //tickInterval: 1000 * 60 * 60 * 24 * 30 // MONTH
        //             tickInterval: 1000 * 60 * 60 * 24 * 30 * 4  // MONTH
        //         }],
        //         navigator: {
        //             enabled: false,
        //             liveRedraw: true,
        //             series: {
        //                 type: 'gantt',
        //                 pointPlacement: 0.5,
        //                 pointPadding: 0.25
        //             },
        //             yAxis: {
        //                 min: 0,
        //                 max: 3,
        //                 reversed: true,
        //                 categories: []
        //             }
        //         },
        //         scrollbar: {
        //             enabled: false
        //         },
        //         rangeSelector: {
        //             enabled: false,
        //             selected: 5
        //         },
        //         plotOptions: {
        //             series: {
        //                 cursor: 'pointer',
        //                 point: {
        //                     events: {
        //                         click: function (e) {
        //                             if (e.point.childType === "subtask") {
        //                                 $('#tracks').css('display', 'none');
        //                                 taskDrill('subtask', e.point.ids, e.point.task_id, containerId);
        //                             } else if (e.point.childType === "activity") {
        //                                 $('#tracks').css('display', 'none');
        //                                 taskDrill('activities', e.point.ids, e.point.task_id, containerId);
        //                             }
        //                         }
        //                     }
        //                 },
        //                 tooltip: {
        //                     pointFormat: '<b>Last Updated On: </b>{point.lastModified}<br/><b>Actual Progress: </b>{point.weightageProgress}%<br/><b>Required Progress: </b>{point.requiredPercentage}%<br/><b>Difference: </b>{point.diffrenceInProgress}%<br/><b>{point.expectedEndDateLabel}</b>{point.expectedEndDateValue}<b>{point.childStatusLabel} </b>{point.childStatus}{point.delayReason}'
        //                 }
        //             },
        //             gantt: {
        //                 dataLabels: {
        //                     enabled: true,
        //                     style: {
        //                         strokeWidth: 0
        //                     },
        //                     formatter: function () {
        //                         return this.point.text;
        //                     }
        //                 }
        //             }
        //         },
        //         yAxis: {
        //             opposite: false,
        //             labels: {
        //                 formatter: function () {
        //                     const pos = this.pos;
        //                     const s_no = pos + 1;
        //                     const currentElement = data;
        //                     let remarks = '';
        //                     if (currentElement[pos].status === 'delayed') {
        //                         remarks = `<i title="View Remarks" data-type="task" data-id="${currentElement[pos].task_id}" class="fas fa-comment openRemarksModelBtn" style="color: #556ee6;margin-right:5px !important"></i>`;
        //                     }
        //                     const icon = currentElement[pos].tts_url ? `<a href="${currentElement[pos].tts_url}" target="_blank"><i class="fas fa-user-cog mr-1" title="Assign ATS Task"></i></a>&nbsp;` : '';
        //                     return remarks + icon + `${s_no}. ${currentElement[pos].name}`;
        //                 },
        //                 useHTML: true
        //             }
        //         },
        //         series: [{
        //             name: '',
        //             data: data
        //         }]
        //     });
        // }
        function createGanttChart(containerId, data, title) {
        Highcharts.ganttChart(containerId, {
        chart: {
            events: {
                render: drawXAxisBackground
            }
        },
        title: {
            text: title
        },
        xAxis: [{
            tickPositions: getQuarterTicks(data), // Custom function below
            labels: {
                formatter: function () {
                    const date = new Date(this.value);
                    const month = date.getMonth();
                    const year = date.getFullYear();
                    const quarter = Math.floor(month / 3) + 1;
                    return `Q${quarter}-${year}`;
                },
                style: {
                    fontSize: '15px'
                }
            }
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
                        click: function (e) {
                            if (e.point.childType === "subtask") {
                                $('#tracks').css('display', 'none');
                                taskDrill('subtask', e.point.ids, e.point.task_id, containerId);
                            } else if (e.point.childType === "activity") {
                                $('#tracks').css('display', 'none');
                                taskDrill('activities', e.point.ids, e.point.task_id, containerId);
                            }
                        }
                    }
                },
                tooltip: {
                    pointFormat: '<b>Last Updated On: </b>{point.lastModified}<br/><b>Actual Progress: </b>{point.weightageProgress}%<br/><b>Required Progress: </b>{point.requiredPercentage}%<br/><b>Difference: </b>{point.diffrenceInProgress}%<br/><b>{point.expectedEndDateLabel}</b>{point.expectedEndDateValue}<b>{point.childStatusLabel} </b>{point.childStatus}{point.delayReason}'
                }
            },
            gantt: {
                dataLabels: {
                    enabled: true,
                    style: {
                        fontSize: '15px',
                        strokeWidth: 0
                    },
                    formatter: function () {
                        return this.point.text;
                    }
                }
            }
        },
        yAxis: {
            opposite: false,
            labels: {
                formatter: function () {
                    const pos = this.pos;
                    const s_no = pos + 1;
                    const currentElement = data;
                    let remarks = '';
                    if (currentElement[pos].status === 'delayed') {
                        remarks = `<i title="View Remarks" data-type="task" data-id="${currentElement[pos].task_id}" class="fas fa-comment openRemarksModelBtn" style="color: #556ee6;margin-right:5px !important"></i>`;
                    }
                    const icon = currentElement[pos].tts_url ? `<a href="${currentElement[pos].tts_url}" target="_blank"><i class="fas fa-user-cog mr-1" title="Assign ATS Task"></i></a>&nbsp;` : '';
                    return `<span style="font-size:15px;">${remarks}${icon}${s_no}. ${currentElement[pos].name}</span>`;
                },
                useHTML: true
            }
        },
        series: [{
            name: '',
            data: data
        }]
    });
}
function getQuarterTicks(data) {
    const allDates = data.flatMap(d => [d.start, d.end]).map(d => new Date(d).getTime());
    const min = Math.min(...allDates);
    const max = Math.max(...allDates);

    const ticks = [];
    const date = new Date(min);
    date.setDate(1);

    // Snap to next quarter
    const startMonth = date.getMonth();
    date.setMonth(startMonth - (startMonth % 3));

    while (date.getTime() <= max) {
        ticks.push(date.getTime());
        date.setMonth(date.getMonth() + 3);
    }
    return ticks;
}



        // Helper function to render "No data found" message
        function renderNoDataMessage(containerId) {
            $(`#${containerId}`).html('<span>No data found.</span>');
        }

        // Iterate through projectPhysicalProgressFilterData
        <?php foreach ($projectPhysicalProgressFilterData as $key => $data) { ?>
            var containerId = <?= $data['tracks'] == 1 ? "'timelinetrack-{$key}-{$key1}'" : "'timeline-{$key}'" ?>;
            var chartData = <?= json_encode($data['timelines'] ?? []) ?>;

            if (chartData.length === 0) {
                renderNoDataMessage(containerId);
            } else {
                createGanttChart(containerId, chartData, 'Tasks Timeline');
                // projectPhysicalProgressFilterGraph(containerId, chartData, 'Tasks Timeline')
            }
        <?php } ?>
    // }
    function tasktimelinegraphfill(data, id){
      console.log(data);
       // if(!mainData.length){mainData.push(data);}
       if(data.type=="TASK"){
          Highcharts.ganttChart(id, {
               chart: {
                    events: {
                        render: drawXAxisBackground
                    }
                },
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
                          remarks = '<i title="View Remarks 5" data-type="task" data-id="'+currentElement[pos].task_id+'" class="fas fa-comment openRemarksModelBtn" style="color: #556ee6;margin-right:5px !important"></i>';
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
            chart: {
                    events: {
                        render: drawXAxisBackground
                    }
                },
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
                          remarks = '<i title="View Remarks 6" data-type="activity" data-id="'+currentElement[pos].activity_id+'" class="fas fa-comment openRemarksModelBtn" style="color: #556ee6;margin-right:5px !important"></i>';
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
                          //   //window.open(currentElement[pos].tts_url, '_blank');
                          //   if(currentElement[pos].tts_url){
                          //       window.open(currentElement[pos].tts_url, '_blank');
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
       }
    }
  
  
      
  // Create the chart  Physical Graph
  Highcharts.chart('physical_gap', {
    chart: {
      type: 'column',
      // background: '#000'
    },
    title: {
      align: 'center',
     //text: '<span>Physical Progress</span>'
    },
    //subtitle: {
   //   align: 'left',
    //  text: 'Gap in Physical & Financial //Progress'
    //},
    accessibility: {
      announceNewData: {
        enabled: false 
      }
    },
    xAxis: {
      type: 'category'
    },
    yAxis: {
      title: {
        text: ''
      }
  
    },
    legend: {
      enabled: false
    },
    colors: ['#7cb5ec'],
    plotOptions: {
      series: {
        borderWidth: 0,
        pointPadding:0.3,
        pointWidth:45,
        dataLabels: {
          enabled: false,
          format: '{point.y:.1f}%'
        }
      }
    },
  
    tooltip: {
      headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
      pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.2f}%</b> of total<br/>'
    },
  
    series: [
      {
        name: "No. of Activities",
        colorByPoint: true,
        data: [
          {
            name: "<5%",
            y: 7.5,
            drilldown: "dummy"
          },
          {
            name: "5%-10%",
            y: 5,
            drilldown: "dummy",
           
          },
          {
            name: "10%-20%",
            y: 15,
            drilldown: "dummy"
          },
          {
            name: ">20%",
            y: 25,
            drilldown: "dummy"
          },
          
        ]
      }
    ],
    drilldown: {
      breadcrumbs: {
        position: {
          align: 'right'
        }
      },
      series: [
        {
          name: "Dummy1",
          id: "Dummy1",
          data: [
            [
              "v65.0",
              0.1
            ],
            [
              "v64.0",
              1.3
            ],
            [
              "v63.0",
              53.02
            ],
            [
              "v62.0",
              1.4
            ],
            [
              "v61.0",
              0.88
            ],
            [
              "v60.0",
              0.56
            ],
            [
              "v59.0",
              0.45
            ],
            [
              "v58.0",
              0.49
            ],
            [
              "v57.0",
              0.32
            ],
            [
              "v56.0",
              0.29
            ],
            [
              "v55.0",
              0.79
            ],
            [
              "v54.0",
              0.18
            ],
            [
              "v51.0",
              0.13
            ],
            [
              "v49.0",
              2.16
            ],
            [
              "v48.0",
              0.13
            ],
            [
              "v47.0",
              0.11
            ],
            [
              "v43.0",
              0.17
            ],
            [
              "v29.0",
              0.26
            ]
          ]
        },
        {
          name: "Dummy2",
          id: "Dummy2",
          data: [
            [
              "v58.0",
              1.02
            ],
            [
              "v57.0",
              7.36
            ],
            [
              "v56.0",
              0.35
            ],
            [
              "v55.0",
              0.11
            ],
            [
              "v54.0",
              0.1
            ],
            [
              "v52.0",
              0.95
            ],
            [
              "v51.0",
              0.15
            ],
            [
              "v50.0",
              0.1
            ],
            [
              "v48.0",
              0.31
            ],
            [
              "v47.0",
              0.12
            ]
          ]
        },
        {
          name: "Dummy3",
          id: "Dummy3",
          data: [
            [
              "v11.0",
              6.2
            ],
            [
              "v10.0",
              0.29
            ],
            [
              "v9.0",
              0.27
            ],
            [
              "v8.0",
              0.47
            ]
          ]
        },
        {
          name: "Dummy4",
          id: "Dummy4",
          data: [
            [
              "v11.0",
              3.39
            ],
            [
              "v10.1",
              0.96
            ],
            [
              "v10.0",
              0.36
            ],
            [
              "v9.1",
              0.54
            ],
            [
              "v9.0",
              0.13
            ],
            [
              "v5.1",
              0.2
            ]
          ]
        },
        
      
      ]
    }
  });       
  
  
  
     
  // Create the chart  Financial Graph
  Highcharts.chart('financial_gap', {
    chart: {
      type: 'column', 
      // background: '#000'
    },
    title: {
      align: 'center',
     text: ' '
    },
    //subtitle: {
   //   align: 'left',
    //  text: 'Gap in Physical & Financial //Progress'
    //},
    accessibility: {
      announceNewData: {
        enabled: false
      }
    },
    xAxis: {
      type: 'category'
    },
    yAxis: {
      title: {
        text: ''
      }
  
    },
    legend: {
      enabled: false
    },
    colors: ['#7cb5ec'],
    plotOptions: {
      series: {
        borderWidth: 0,
        pointPadding:0.3,
        pointWidth:45,
        dataLabels: {
          enabled: false,
          format: '{point.y:.1f}%'
        }
      }
    },
  
    tooltip: {
      headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
      pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.2f}%</b> of total<br/>'
    },
  
    series: [
      {
        name: "No. of Activities",
        colorByPoint: true,
        data: [
          {
            name: "<5%",
            y: 7.5,
            drilldown: "dummy"
          },
          {
            name: "5%-10%",
            y: 5,
            drilldown: "dummy",
           
          },
          {
            name: "10%-20%",
            y: 15,
            drilldown: "dummy"
          },
          {
            name: ">20%",
            y: 25,
            drilldown: "dummy"
          },
          
        ]
      }
    ],
    drilldown: {
      breadcrumbs: {
        position: {
          align: 'right'
        }
      },
      series: [
        {
          name: "Dummy1",
          id: "Dummy1",
          data: [
            [
              "v65.0",
              0.1
            ],
            [
              "v64.0",
              1.3
            ],
            [
              "v63.0",
              53.02
            ],
            [
              "v62.0",
              1.4
            ],
            [
              "v61.0",
              0.88
            ],
            [
              "v60.0",
              0.56
            ],
            [
              "v59.0",
              0.45
            ],
            [
              "v58.0",
              0.49
            ],
            [
              "v57.0",
              0.32
            ],
            [
              "v56.0",
              0.29
            ],
            [
              "v55.0",
              0.79
            ],
            [
              "v54.0",
              0.18
            ],
            [
              "v51.0",
              0.13
            ],
            [
              "v49.0",
              2.16
            ],
            [
              "v48.0",
              0.13
            ],
            [
              "v47.0",
              0.11
            ],
            [
              "v43.0",
              0.17
            ],
            [
              "v29.0",
              0.26
            ]
          ]
        },
        {
          name: "Dummy2",
          id: "Dummy2",
          data: [
            [
              "v58.0",
              1.02
            ],
            [
              "v57.0",
              7.36
            ],
            [
              "v56.0",
              0.35
            ],
            [
              "v55.0",
              0.11
            ],
            [
              "v54.0",
              0.1
            ],
            [
              "v52.0",
              0.95
            ],
            [
              "v51.0",
              0.15
            ],
            [
              "v50.0",
              0.1
            ],
            [
              "v48.0",
              0.31
            ],
            [
              "v47.0",
              0.12
            ]
          ]
        },
        {
          name: "Dummy3",
          id: "Dummy3",
          data: [
            [
              "v11.0",
              6.2
            ],
            [
              "v10.0",
              0.29
            ],
            [
              "v9.0",
              0.27
            ],
            [
              "v8.0",
              0.47
            ]
          ]
        },
        {
          name: "Dummy4",
          id: "Dummy4",
          data: [
            [
              "v11.0",
              3.39
            ],
            [
              "v10.1",
              0.96
            ],
            [
              "v10.0",
              0.36
            ],
            [
              "v9.1",
              0.54
            ],
            [
              "v9.0",
              0.13
            ],
            [
              "v5.1",
              0.2
            ]
          ]
        },
        
      
      ]
    }
  });      
      
  </script>