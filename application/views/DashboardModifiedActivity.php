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
        
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
        <style type="text/css">
            
            .task_table_list thead tr th:nth-child(2) {
            width: 20%;
            }
            .task_table_list thead tr th:nth-child(6), .task_table_list thead tr th:nth-child(5) {
            width: 15%;}
            .highcharts-treegrid-node-level-1 {
            cursor: pointer !important;
            }
            .dataTables_length{text-align: right;}
            .dataTables_filter{text-align: left !important; width:250px;}
            .dataTables_filter input{ width:200px !important;}
        </style>
        
        <style>
            .dataTables_filter{
            float: left;
            }
            .dataTables_length{
            float: right;
            }
            .dataTables_filter input{
            width: 100% !important;
            }
            .dateRangePicker{
            display: flex;
            }
            .dateRangePicker input{
            width: 100%;
            }
            .dateRangePicker input.endDate{
            /*width: 100%;*/
            margin-left: 0;
            border-left: 1px solid #ccc;
            }
            .datepicker{
            z-index: 9999!important;
            }
            /*#DataTables_Table_0_length, #DataTables_Table_0_filter{
            display: none;
            }
            #DataTables_Table_0_length1, #DataTables_Table_0_filter1{
            display: block;
            }*/
            .search_filter_btns{
            text-align: center;
            }
            .search_filter_btns li button, .search_filter_btns li a{
            color: #fff;
            }
            .search_filter_btns li button:hover, .search_filter_btns li a:hover{
            color: #fff;
            }
            .btn_refresh{
            background: #556ee5;
            }
            .custom-select{
            max-width: 55px;
            }
            .projectline {
            margin-bottom: 0px;
            }
            
            .projectline .page-title-box {
            padding-bottom: 0px !important;
            }
            ul.list-inline.top_btns_action {
            margin-bottom: 0px;
            }
            
            .secondBox .form-group.bmd-form-group {
            display: flex;
            margin-bottom: 0px;
            align-items: center;
            }
            
            .bmd-form-group .bmd-label-floating {
            margin-left: 0px;
            width: auto;
            padding-right: 11px;
            }
            
            select#task_status_type {
            width: auto;
            font-size: 12px !important;
            box-shadow: none;
            border: 1px solid #6a0d0c !important;
            border-radius: 5px !important;
            padding: 0px 3px;
            height: 25px;
            }
            #project_filter label {
            margin-bottom: 0px;
            }
            
            .table-responsive.activityRefresh {
            padding-top: 13px;
            }
            
            .secondBox {
            position: relative;
            }
            
            .filter_prodcuts .filter_products_list li .btn-container .search_btn {
            background: #0159aa;
            }
            .filter_prodcuts {width: 42%;z-index: 1;margin-bottom: -32px;background: #ffffff;position: relative;display: flex;justify-content: center;top: 9px;}
            
            .tableBottom {
            border: 2px solid #0159aa;
            padding-top: 16px;
            padding-left: 12px;
            padding-right: 12px;
            }
            
            body[data-layout=horizontal] .page-content {
            padding-top: 67px !important;
            }
            .pageborderline {
            padding-top: 11px;
            }
            i.fa.fa-comment.openRemarksModelBtn {
            color: #6a0d0c !important;
            }
            path.highcharts-axis-line {
    display: none;
}

path.highcharts-tick {
    display: none;
}


        </style>
        
        
        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
    </head>
    <body>
        <div class="se-pre-con" style="display: none"></div>
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid ">
                    
                    <div class="projectline ">
                        <div class="page-title-box d-flex align-items-center justify-content-between pageHeadDetail">
                            <h4 class="mb-0 font-size-18"><span class="project-title-text"><strong>Project Name:</strong> <?=$project_title?></span> <br>
                            </h4><br>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="<?=base_url()?>">Home</a></li>
                                    <li class="breadcrumb-item"><a href="<?=base_url('dashboard/dashboardreporting/'); ?>">Dashboard</a></li>
                                    <!-- <li class="breadcrumb-item"><a href="<?=base_url('dashboard/projectreporting/'.$type)?>">Reporting</a></li> -->
                                    <li class="breadcrumb-item active">Activities</li>
						            <a href="javascript:void(0)" type="button" onclick="window.history.go(-1);" class="btn btn-primary btn-sm"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
                                </ol>
                            </div>
                        </div>
                        <hr class="Projecthr">
                    </div>
                    <div>
                        <small>
                            <?php if(isset($project_track_title)){ ?>
                                
                                <span class="project-title-text"><strong>Track Name:</strong>  <?=$project_track_title.' (Activities)';?></span>
                            <?php }else{ echo 'Activities'; } ?>
                        </small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body" style="padding-top: 0px;">
                                    <div class="pageborderline">
                                        <div class="table-responsive mb-0" style="position: relative;">
                                            <div class="filter_prodcuts">
                                                <input type="hidden" name="q" value="search">
                                                <input  type="hidden" id="project_id" name="project_id" value="<?=$records[0]['project_id']?>">
                                                <input  type="hidden" id="project_track_id" name="project_track_id" value="<?=$records[0]['project_track_id']?>">
                                                <ul class="list-inline filter_products_list">
                                                    <li class="firstBox list-inline-item">
                                                        <h5 class="title"><i class="fas fa-filter"></i> Filter By</h5>
                                                    </li>
                                                    <li class="list-inline-item width-22 secondBox">
                                                        <div class="form-group bmd-form-group">
                                                            <label for="Status" class="bmd-label-floating">Status</label>
                                                            <select class="form-control" id="task_status_type" name="task_status_type">
                                                                <option selected value="0">Select Status</option>
                                                                <option value="completed">Completed</option>
                                                                <option value="delayed">Delayed</option>
                                                                <option value="ontime">On Time</option>
                                                                <option value="notstart">Not Started</option>
                                                            </select>
                                                        </div>
                                                    </li>
                                                    <li class="list-inline-item thirdBox">
                                                        <div class="btn-container filter_search_button">
                                                            <button type="submit" id="search_btn" class="btn btn-raised btn-sm btn_proceed search_btn"><i class="fas fa-search"></i> Search</button>
                                                        </div>
                                                    </li> 
                                                    <li class="list-inline-item fourthBox">
                                                        <div class="btn-container filter_search_button">
                                                            <a href="javascript:void(0)" class="btn btn-raised btn-sm btn_refresh search_btn clear_btn"><i class="fas fa-sync"></i> Refresh</a>
                                                        </div>
                                                    </li>  
                                                </ul>
                                                <span class="text-danger" id="error_task_status_type"></span>
                                                <span class="text-danger" id="error_parent_task_id"></span>
                                                <span class="text-danger" id="error_project_track_id"></span>
                                            </div>
                                            <div class="table-responsive activityRefresh" style="overflow: hidden">
                                                <table id="project" class="datatable table table-striped table-bordered task_table_list">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-center">S.No.</th>
                                                            <th style="width:25%">Activity name</th>
                                                            <th style="width:15%">Parent Task</th>
                                                            <th class="text-center">Start Date</th>
                                                            <th class="text-center">End Date</th>
                                                            <th style="width:12%" class="text-center">Progess (%)</th>
                                                            <th class="text-center">Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="activity_ajax">
                                                        <?php $i=0; foreach ($records as $key => $activity) { ?>
                                                            <?php 
                                                                $i = $i+1;
                                                                $activity = (object)$activity;
                                                                ## CALCULATION OF REQUIRED %
                                                                $daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
                                                                $daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));
                                                                $percentageRequiredInOneDay = 0;
                                                                if($daysDiffWithEndDate){
                                                                    $percentageRequiredInOneDay = 100/$daysDiffWithEndDate;
                                                                }
                                                                $requiredPercentage = (round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2)>100) ? 100 : round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2);
                                                                if($requiredPercentage<0){
                                                                    $requiredPercentage = 0;
                                                                }
                                                                
                                                                $diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);
                                                                $daysDelayedOrBefore = 0;
                                                                if($percentageRequiredInOneDay){
                                                                    $daysDelayedOrBefore = ceil($diffrenceInProgress/$percentageRequiredInOneDay);
                                                                }
                                                                $taskDelayedBy = 0;
                                                                // if($daysDelayedOrBefore>=1){
                                                                // 	$taskDelayedBy = $daysDelayedOrBefore;
                                                                // }
                                                                if($daysDelayedOrBefore>0){
                                                                    $delayedByLabel = "Delayed by :";
                                                                    $taskDelayedBy = $daysDelayedOrBefore;
                                                                    $unit = " days";
                                                                    }else{
                                                                    $delayedByLabel = "Ahead by :";
                                                                    $taskDelayedBy = $daysDelayedOrBefore * (-1);
                                                                    $unit = " days";
                                                                }
                                                                if($activity->activity_progress==100){
                                                                $delayedByLabel = "Completed On :";
                                                                $taskDelayedBy = date('Y-m-d', strtotime($activity->activity_completed_on));
                                                                $unit = "";
                                                                }
                                                                $activity->diffrenceInProgress = $diffrenceInProgress;
                                                                $activity->delayedByLabel = $delayedByLabel;
                                                                $activity->taskDelayedBy = $taskDelayedBy;
                                                                $_SESSION['task_titles'] = array();
                                                                
                                                                $parents = $this->CustomMdl->allParentNames($activity->project_task_id);
                                                                $parentNames = "";
                                                                $parents = array_reverse($parents);
                                                                foreach ($parents as $key => $value) {
                                                                $connector = " -> ";
                                                                
                                                                $parentNames = ($parentNames!="") ? $parentNames.$connector.$value : $value;
                                                                }
                                                                
                                                                $activity->taskNames = $parentNames;
                                                                
                                                                
                                                                ## CALCULATION OF REQUIRED %
                                                                
                                                                ## STATUS OF TASK
                                                                $current_date = date('Y-m-d');
                                                                $activity->lastModifiedInDays = lastModifiedInDay($activity->updated_on, $current_date);
                                                                // if($diffrenceInProgress<0){
                                                                // 	echo $activity->actualProgress;exit;
                                                                // }
                                                                if($taskDelayedBy && $activity->activity_progress!=100 && $diffrenceInProgress>0){
                                                                $activity->status = "Delayed";
                                                                $activity->color = getStatusColor("delayed");
                                                                
                                                                }else if($activity->activity_progress==100){
                                                                $activity->status = "Completed";
                                                                $activity->color = getStatusColor("completed");
                                                                
                                                                }else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) < strtotime($current_date))){
                                                                $activity->status = "Delayed";
                                                                $activity->color = getStatusColor("delayed");
                                                                
                                                                }else if($activity->activity_progress==0 && (strtotime($activity->activity_start_date) > strtotime($current_date))){
                                                                $activity->status = "Not Started";
                                                                $delayedByLabel = "";
                                                                $taskDelayedBy = "";
                                                                $unit = "";
                                                                $activity->color = getStatusColor("notstart");
                                                                
                                                                }else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))){
                                                                $activity->status = "Ontime";
                                                                $activity->color = getStatusColor("ontime");
                                                                
                                                                }
                                                                
                                                                ?>
                                                                <tr>
                                                                
                                                                <td class="text-center"><?=$i?>
                                                                </td>
                                                                <td ><?php if($activity->status=='Delayed'){?>
                                                                <i class="fa fa-comment openRemarksModelBtn" data-id="<?=$activity->project_task_activity_id?>" data-type="activity" style="color: #556ee5"></i>
                                                                <?php }?><?=$activity->activity_title?></td>
                                                                <td><?=$activity->parent_task?></td>
                                                                <td class="text-center"><?=date('d-m-Y', strtotime($activity->activity_start_date))?></td>
                                                                <td class="text-center"><?=date('d-m-Y', strtotime($activity->activity_end_date))?></td>
                                                                <td class="text-center"><?=$activity->activity_progress?>%</td>
                                                                <td  class="text-center" style="color: <?=$activity->color?>"><?=$activity->status?></td>
                                                                </tr>
                                                                <?php } ?>
                                                                </tbody>
                                                                </table>
                                                                </div>
                                                                </div>
                                                                </div>
                                                                </div> <!-- end col -->
                                                                </div> <!-- end row -->
                                                                </div>
                                                                </div>
                                                                <!-- container-fluid -->
                                                                
                                                                </div>
                                                                </div>
                                                                <div class="modal fade remarksModel" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
                                                                </div>
                                                                <?php $this->load->view('common/dashfooter');?>
                                                                <?php $this->load->view('common/dashfoot');?>
                                                                <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
                                                                <script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
                                                                <script type="text/javascript">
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
                                                                <script type="text/javascript">
                                                                
                                                                $(function(){
                                                                $("#project").dataTable({
                                                                "pagingType": "simple_numbers",
                                                                language: {
                                                                searchPlaceholder: "Search by name"
                                                                },
                                                                "dom": '<"row"<"pull-left col-md-6"f><"pull-right col-md-6"l>>t<"row"<"col-md-6"i><"col-md-6"p>>'
                                                                });
                                                                })
                                                                
                                                                
                                                                $('#toggleFilter').click(function(event) {
                                                                $('.filter_prodcuts').slideToggle();
                                                                });
                                                                
                                                                
                                                                $(document).on("click", "#search_btn", function(){
                                                                var task_status_type = $('#task_status_type option:selected').val();
                                                                
                                                                var project_id = $('#project_id').val();
                                                                var project_track_id = $('#project_track_id').val();
                                                                var task_days_status_type = '<?=$task_days_status_type?>'
                                                                var task_ids = '<?=$task_ids?>';
                                                                var url = "<?=base_url('dashboard/activitylisting');?>";
                                                                
                                                                
                                                                if(task_status_type == 0){
                                                                $('#error_task_status_type').html('Please select status');
                                                                // $('html,body').animate({scrollTop: $("#task_status_type").offset().top - 190},'slow');
                                                                return false;
                                                                }
                                                                else{
                                                                $('#error_task_status_type').html('');
                                                                }
                                                                
                                                                
                                                                
                                                                if(task_status_type != 0){
                                                                
                                                                loader(1);
                                                                
                                                                $.ajax({
                                                                type: 'POST',
                                                                url: url,
                                                                data:{q:'filter',project_track_id:project_track_id, task_status_type:task_status_type, project_id:project_id,task_ids:task_ids,task_days_status_type:task_days_status_type},
                                                                success:function(res){ 
                                                                //$("#loading").css("display", "none");
                                                                console.log(res);
                                                                loader(0);
                                                                if ( $.fn.DataTable.isDataTable('#project') ) {
                                                                $('#project').DataTable().destroy();
                                                                }
                                                                //  $('.listCustomerTable tbody').empty();
                                                                // $('#project').DataTable().clear().draw();
                                                                $("#activity_ajax").html(res['_html']);
                                                                
                                                                // $('#project').DataTable().clear().draw();
                                                                
                                                                $(function(){
                                                                $("#project").dataTable({
                                                                "pagingType": "simple_numbers",
                                                                language: {
                                                                searchPlaceholder: "Search by name"
                                                                },
                                                                "dom": '<"row"<"pull-left col-md-6"f><"pull-right col-md-6"l>>t<"row"<"col-md-6"i><"col-md-6"p>>'
                                                                });
                                                                })
                                                                
                                                                
                                                                
                                                                }
                                                                });
                                                                }
                                                                
                                                                }); 
                                                                
                                                                
                                                                
                                                                
                                                                
                                                                
                                                                //  Populating Projects Tasks
                                                                function changeTrack(e)
                                                                {
                                                                $('.tasks-dropdown').html('');
                                                                var project_track_id = $(e).val();
                                                                // alert(project_track_id);
                                                                // AJAX request
                                                                $.ajax(
                                                                {
                                                                url: '<?= base_url('dashboard/projectTasksAjax');?>',
                                                                method: 'post',
                                                                async: false,
                                                                data:
                                                                {
                                                                project_track_id: project_track_id,
                                                                },
                                                                success: function(response)
                                                                {
                                                                //  $('.tasks-dropdown').show();
                                                                //  $('.tasks-dropdown').addClass('dropdown-active');
                                                                $(".tasks-dropdown").html(response['_html']);
                                                                
                                                                }
                                                                });
                                                                }
                                                                
                                                                
                                                                
                                                                
                                                                
                                                                
                                                                
                                                                
                                                                
                                                                </script>
                                                                
                                                                
                                                                <script>
                                                                $( document ).ready(function() {
                                                                $(".dataTables_length .custom-select-sm").removeClass('custom-select'); 
                                                                });
                                                                
                                                                
                                                                
                                                                </script>
                                                                </body>                                                                                                                                                                                        