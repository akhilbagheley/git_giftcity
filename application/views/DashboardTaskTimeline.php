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


  .modal.right .modal-dialog {
    position: fixed;
    margin: auto;
    width: 420px;
    height: 100%;
    -webkit-transform: translate3d(0%, 0, 0);
        -ms-transform: translate3d(0%, 0, 0);
         -o-transform: translate3d(0%, 0, 0);
            transform: translate3d(0%, 0, 0);
  }

  
  .modal.right .modal-content {
    height: 100%;
    overflow-y: auto;
  }
  
  
  .modal.right .modal-body {
    padding: 15px 15px 80px;
  }

/*Left*/
  .modal.left.fade .modal-dialog{
    left: -420px;
    -webkit-transition: opacity 0.3s linear, left 0.3s ease-out;
       -moz-transition: opacity 0.3s linear, left 0.3s ease-out;
         -o-transition: opacity 0.3s linear, left 0.3s ease-out;
            transition: opacity 0.3s linear, left 0.3s ease-out;
  }
  
  .modal.left.fade.in .modal-dialog{
    left: 0;
  }
        
/*Right*/
  .modal.right.fade .modal-dialog {
    right: -320px;
    -webkit-transition: opacity 0.3s linear, right 0.3s ease-out;
       -moz-transition: opacity 0.3s linear, right 0.3s ease-out;
         -o-transition: opacity 0.3s linear, right 0.3s ease-out;
            transition: opacity 0.3s linear, right 0.3s ease-out;
  }
  
  .modal.right.fade.in .modal-dialog {
    right: 0;
  }

/* ----- MODAL STYLE ----- */
  .modal-content {
    border-radius: 0;
    border: none;
  }

  .modal-header {
    border-bottom-color: #EEEEEE;
    background-color: #FAFAFA;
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
      $titlePrefix = "Dependency Reverse";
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
  if($graphType=="physical"){
    switch ($currentStatus) {
      case 'notstart':
        $titlePrefix = "Not Started";
        break;
      case 'ontime':
        $titlePrefix = "On Time";
        break;
      case 'delayed':
        $titlePrefix = "Delayed";
        break;
      case 'completed':
        $titlePrefix = "Compleated";
        break;
    }
  }
  if($graphType=="percentage"){
    switch ($currentStatus) {
      case '0_10P':
        $titlePrefix = "0 to 10%";
        break;
      case '11_20P':
        $titlePrefix = "11 to 20%";
        break;
      case '21_30P':
        $titlePrefix = "21 to 30%";
        break;
      case '31_40P':
        $titlePrefix = "31 to 40%";
        break;
      case '41_50P':
        $titlePrefix = "41 to 50%";
        break;

      case '51_60P':
        $titlePrefix = "51 to 60%";
        break;

      case '61_70P':
        $titlePrefix = "61 to 70%";
        break;

      case '71_80P':
        $titlePrefix = "71 to 80%";
        break;

      case '81_90P':
        $titlePrefix = "81 to 90%";
        break;
      case '91_100P':
        $titlePrefix = "91 to 100%";
        break;

    }
  }

  if($graphType=="taskdelayed"){
    switch ($currentStatus) {
      case '1_5D':
        $titlePrefix = "Delayed by 1 to 5 Days";
        break;
      case '6_10D':
        $titlePrefix = "Delayed by 6 to 10 Days";
        break;
      case '11_20D':
        $titlePrefix = "Delayed by 11 to 20 Days";
        break;
      case '21_30D':
        $titlePrefix = "Delayed by 21 to 30 days";
        break;
      case '30_PLUSD':
        $titlePrefix = "Delayed by More than 30 days";
        break;
    }
  }
  ?>
<div class="main-content">
   <div class="page-content">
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
                <?php if($graphType=="depend" || $graphType=="dependreverse" || $graphType=="dependlisting"){ ?>
                  <h4></h4>
                  <?php } ?>
				  
                <?php if($graphType=="physical"){ ?>
                 <div class="mb-0 switch"> <p class="mb-0"> <strong>Jump to : </strong> 
                  <?php if($currentStatus!='notstart') {?>
                 <a href="<?=base_url('dashboard/projectreporting/notstart')?>" class="d-inline"><span class="btn btn-light text-dark" style="background: #d6ddea; border-color: #d6ddea"> Not Started </span></a>
               <?php } ?>
               <?php if($currentStatus!='ontime') {?>
                 <a href="<?=base_url('dashboard/projectreporting/ontime')?>" class="d-inline"><span class="btn btn-primary"> On Time </span></a> 
                  <?php } ?>
                  <?php if($currentStatus!='delayed') {?>
                 <a href="<?=base_url('dashboard/projectreporting/delayed')?>" class="d-inline"><span class="btn btn-danger"> Delayed </span></a>
                  <?php } ?>
                  <?php if($currentStatus!='completed') {?>
                 <a href="<?=base_url('dashboard/projectreporting/completed')?>" class="d-inline"><span class="btn btn-success"> Completed </span></a> 
                  <?php } ?>
                  </p> </div>
                <?php } ?>
				<?php  
				if(!empty($trackArr)){ ?>
				<div class="mb-0 switch row" style="margin:0"> 
                    <p class="mb-0" style="display: table-cell;"> <strong style="vertical-align: sub">Track : </strong>
					<div class="form-group" style="width:265px;margin-left: 10px; margin-bottom: 0px">
					<select name="tracks" id="tracks" class="form-control" style="height: 31px;padding: 0px;">>
					<option value="" selected> All Tracks </option>
					<?php foreach($trackArr as $trackVal){ ?>
					<option value="<?php echo $trackVal['project_track_id']; ?>" <?php if($trackVal['project_track_id'] == @$this->uri->segment(6)){ echo 'selected';} ?>><?php echo $trackVal['project_track_title']; ?> </option>
					<?php } ?>
					</select>
				</div>
                  </div>
				<?php } ?>
                <?php if($graphType=="percentage"){ ?>
                  <div class="mb-0 switch row" style="margin:0"> 
                    <p class="mb-0" style="display: table-cell;"> <strong style="vertical-align: sub">Jump to : </strong> 
                    <div class="form-group" style="margin-left: 10px; margin-bottom: 0px">
                      <select class="form-control percentage" name="percentage" style="height: 31px;padding: 0px;">
                        <option value="0">Select Percentage</option>
                        <?php if($currentStatus!="0_10P"){ ?>
                        <option value="0_10P">0 to 10%</option>
                        <?php } ?>
                        <?php if($currentStatus!="11_20P"){ ?>
                        <option value="11_20P">11 to 20%</option>
                        <?php } ?>
                        <?php if($currentStatus!="21_30P"){ ?>
                        <option value="21_30P">21 to 30%</option>
                        <?php } ?>
                        <?php if($currentStatus!="31_40P"){ ?>
                        <option value="31_40P">31 to 40%</option>
                        <?php } ?>
                        <?php if($currentStatus!="41_50P"){ ?>
                        <option value="41_50P">41 to 50%</option>
                        <?php } ?>
                        <?php if($currentStatus!="51_60P"){ ?>
                        <option value="51_60P">51 to 60%</option>
                        <?php } ?>
                        <?php if($currentStatus!="61_70P"){ ?>
                        <option value="61_70P">61 to 70%</option>
                        <?php } ?>
                        <?php if($currentStatus!="71_80P"){ ?>
                        <option value="71_80P">71 to 80%</option>
                        <?php } ?>
                        <?php if($currentStatus!="81_90P"){ ?>
                        <option value="81_90P">81 to 90%</option>
                        <?php } ?>
                        <?php if($currentStatus!="91_100P"){ ?>
                        <option value="91_100P">91 to 100%</option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                <?php } ?>
				
				
                <?php if($graphType=="taskdelayed"){ ?>
                  <div class="mb-0 switch row" style="margin:0 "> 
                    <p class="mb-0" style="display: table-cell;"> <strong style="vertical-align: sub">Jump to : </strong> 
                    <div class="form-group" style="margin-left: 10px; margin-bottom: 0px">

                      <select class="form-control taskdelayed" name="taskdelayed" style="height: 31px;padding: 0px;">
                        <option value="0">Select Delayed By</option>
                        <?php if($currentStatus!="1_5D"){ ?>
                        <option value="1_5D">1 to 5 Days</option>
                        <?php } ?>
                        <?php if($currentStatus!="6_10D"){ ?>
                        <option value="6_10D">6 to 10 Days</option>
                        <?php } ?>
                        <?php if($currentStatus!="11_20D"){ ?>
                        <option value="11_20D">11 to 20 Days</option>
                        <?php } ?>
                        <?php if($currentStatus!="21_30D"){ ?>
                        <option value="21_30D">21 to 30 Days</option>
                        <?php } ?>
                        <?php if($currentStatus!="30_PLUSD"){ ?>
                        <option value="30_PLUSD">More than 30 Days</option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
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


<!-- Modal -->
  <div class="modal right fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2">
    <div class="modal-dialog" role="document">
      <div class="modal-content">

        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel2">Right Sidebar</h4>
        </div>

        <div class="modal-body">
          <p>Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
          </p>
        </div>

      </div><!-- modal-content -->
    </div><!-- modal-dialog -->
  </div><!-- modal -->






      <!-- Modal -->
      <div class="modal fade remarksModel" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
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
<?php 
	$status_type = @$this->uri->segment(3);
	$task_ids = @$this->uri->segment(4);
	$data['graphType'] = @$this->uri->segment(5);
	$currentUrl = base_url('dashboard/taskreporting/'.@$status_type.'/'.$task_ids.'/trackinfo');
?>
<?php if(@$this->uri->segment(6)==''){?>
	<script>
		 $(document).ready(function(){
			 $('#tracks').val('');
		 });
	</script>
<?php } ?>
<script type="text/javascript">
	$(document).on('change', '#tracks', function() {
		var track_id = $(this).val();
		//alert(track_id);
		if(track_id){
			window.location.href = "<?php echo $currentUrl;?>/"+track_id;
		}
	});
	

  $(document).ready(function(){
    $('.percentage').change(function(){
      if($(this).val()!='0'){
        var key = $(this).val();
        var url = ""
        if(key=="0_10P"){
          url = "<?=base_url('dashboard/projectwisetaskpercentage/'.encrypt('0_10P'))?>";
        }
        if(key=="11_20P"){
          url = "<?=base_url('dashboard/projectwisetaskpercentage/'.encrypt('11_20P'))?>";
        }
        if(key=="21_30P"){
          url = "<?=base_url('dashboard/projectwisetaskpercentage/'.encrypt('21_30P'))?>";
        }
        if(key=="31_40P"){
          url = "<?=base_url('dashboard/projectwisetaskpercentage/'.encrypt('31_40P'))?>";
        }
        if(key=="41_50P"){
          url = "<?=base_url('dashboard/projectwisetaskpercentage/'.encrypt('41_50P'))?>";
        }
        if(key=="51_60P"){
          url = "<?=base_url('dashboard/projectwisetaskpercentage/'.encrypt('51_60P'))?>";
        }
        if(key=="61_70P"){
          url = "<?=base_url('dashboard/projectwisetaskpercentage/'.encrypt('61_70P'))?>";
        }
        if(key=="71_80P"){
          url = "<?=base_url('dashboard/projectwisetaskpercentage/'.encrypt('71_80P'))?>";
        }
        if(key=="81_90P"){
          url = "<?=base_url('dashboard/projectwisetaskpercentage/'.encrypt('81_90P'))?>";
        }
        if(key=="91_100P"){
          url = "<?=base_url('dashboard/projectwisetaskpercentage/'.encrypt('91_100P'))?>";
        }
        window.location = url;
      }
    });

    $('.taskdelayed').change(function(){
      if($(this).val()!='0'){
        var key = $(this).val();
        var url = ""
        if(key=="1_5D"){
          url = "<?=base_url('dashboard/ProjectWiseTaskDelayed/'.encrypt('1_5D'))?>";
        }
        if(key=="6_10D"){
          url = "<?=base_url('dashboard/ProjectWiseTaskDelayed/'.encrypt('6_10D'))?>";
        }
        if(key=="11_20D"){
          url = "<?=base_url('dashboard/ProjectWiseTaskDelayed/'.encrypt('11_20D'))?>";
        }
        if(key=="21_30D"){
          url = "<?=base_url('dashboard/ProjectWiseTaskDelayed/'.encrypt('21_30D'))?>";
        }
        if(key=="30_PLUSD"){
          url = "<?=base_url('dashboard/ProjectWiseTaskDelayed/'.encrypt('30_PLUSD'))?>";
        }
        window.location = url;
      }
    });
  })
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
                    
                    var returnDiv = s_no+'. '+currentElement[pos].name;
                    var remarks = '';
                    if(currentElement[pos].status=='delayed'){
                      remarks = '<i title="View Remarks" data-type="task" data-id="'+currentElement[pos].task_id+'" class="fas fa-comment openRemarksModelBtn" style="color: #556ee6;margin-right:5px !important"></i>';
                    }
                    if(currentElement[pos].tts_url){
                      var icon = '<a href="'+currentElement[pos].tts_url+'" target="_blank"><i class="fas fa-user-cog mr-1" title="Assign ATS Task"></i></a>&nbsp;'
                      returnDiv = icon + returnDiv;
                    }
                    return remarks+returnDiv;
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
</script>
</body>