<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>... Ticket List</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <?php $this->load->view('tts/common/dashhead');?>
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
        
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
            .btn_refresh {
            background: #005caf;
            }
            hr.Projecthr {
            border: 1px solid #ff9f00;
            z-index: 0;
            margin-top: -34px;
            width: 72%;
            margin-left: 200px;
            }
            .bg-primary {
			background-color: #005eb5!important;
			padding: 8px;
			}
			.task_table_list thead tr th:nth-child(odd) {
            background: #045DB1 !important;
            color: white;
            font-size: 12px;
            }
            .task_table_list thead tr th:nth-child(even) {
            background: #2DC1FE !important;
            color: white;
            font-size: 12px;
            white-space: nowrap;
            }
        </style>
        
        <body >
            
            <!-- Begin page -->
            <div id="layout-wrapper">
                
                <!-- <div id="preloader">
                    <div id="status">
                    <div class="spinner-chase">
                    <div class="chase-dot"></div>
                    <div class="chase-dot"></div>
                    <div class="chase-dot"></div>
                    <div class="chase-dot"></div>
                    <div class="chase-dot"></div>
                    <div class="chase-dot"></div>
                    </div>
                    </div>
                </div> -->
                <?php $this->load->view('tts/common/dashheader');?>
                <!-- </div>  -->
                
                <!-- ============================================================== -->
                <!-- Start right Content here -->
                <!-- ============================================================== -->
                <div class="main-content">
                    
                    <div class="page-content">
                        <div class="container-fluid">
                            
                            <!-- start page title -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="page-title-box d-flex align-items-center justify-content-between">
                                        <ul class="list-inline project_name_drop">
                                            <li class="list-inline-item"><h4 class="mb-0 font-size-18">Ticket List</h4></li>
                                            <li class="list-inline-item"><a href="<?=base_url('tts/task/createtask');?>" class="btn btn-success btn-sm "><i class="fa fa-plus"> </i> Create Ticket </a></li>
                                        </ul>
                                        
                                        <div class="page-title-right">
                                            <ol class="breadcrumb m-0">
                                                <li class="breadcrumb-item"><a href="<?=base_url('dashboard');?>">Home</a></li>
                                                <li class="breadcrumb-item active">Ticket List</li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                            </div>
							<hr class="Projecthr">
							
							<!-- end page title -->
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <?php if(!empty($this->session->flashdata('message'))){ ?>
                                                <p class="alert alert-primary alert-dismissable" role="alert">
                                                <?php echo $this->session->flashdata('message'); }?> 
                                            </p> 
                                            
                                            <div class="">
                                                <div class="table-responsive mb-0">
                                                    
                                                    <table id="project" class="datatable table table-striped table-bordered create_task_table_list project">
                                                        <thead>
                                                            <tr>
                                                                <th>S.No.</th>
                                                                <th class="text-center">Ticket Name</th>
                                                                <th>Project Name</th>
                                                                
                                                                <th class="text-center">Due Date</th>
                                                                <th class="text-center">Assigned To</th>
                                                                <th class="text-center">Assigned By</th>
                                                                <th class="text-center">Assigned On</th>
                                                                <th class="text-center">Priority</th>
                                                                <th class="text-center">Status</th>
                                                                <th class="text-center">Action</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            <?php $i=0; if (isset($tts_tasks_assigned) && !empty($tts_tasks_assigned)){
                                                            foreach($tts_tasks_assigned as $task){ $i++ ?>
                                                            <tr class="task-dynamic-<?=$task->tts_task_id;?>">
                                                            <th><?=$i?></th>
                                                            <td class="text-center"><?=$task->tts_task_title;?></td>
                                                            <th><?=$task->project_title;?></th>
                                                            
                                                            <td class="text-center"><?=date('d-m-Y', strtotime($task->tts_task_due_date))?></td>
                                                            <td class="text-center"><?=$task->tts_task_assigned_to;?></td>
                                                            
                                                            <td class="text-center"><?=$task->tts_task_assigned_by;?></td>
                                                            
                                                            <td class="text-center"><?=date('d-m-Y', strtotime($task->created_on))?></td>
                                                            
                                                            
                                                            <td class="text-center"><?=$task->tts_task_priority_title;?></td>
                                                            
                                                            <?php switch ($task->tts_task_status_id) {
                                                            case "1":
                                                            echo '<td class="text-center listingStatus "><span class="badge badge-success">'.$task->tts_task_status_title.'</span></td>';
                                                            break;
                                                            case "2":
                                                            echo '<td class="text-center listingStatus"><span class="badge badge-danger">'.$task->tts_task_status_title.'</span></td>';
                                                            break;
                                                            default:
                                                            echo '<td class="text-center listingStatus"><span class="badge badge-primary">'.$task->tts_task_status_title.'</span></td>';
                                                            } ?>
                                                            
                                                            <td class="text-center">
                                                            <ul class="list-inline">
                                                            <li class="list-inline-item"><a href="<?=base_url('tts/task/insertandupdatetask/'.encrypt($task->tts_task_id))?>"><i class="fa fa-edit color_green"></i> </a></li>
                                                            <li class="list-inline-item"><a href="javascript:void(0)" class="deleteUser"  onclick="deleteTask(<?=$task->tts_task_id;?>)"><i class="fa fa-trash color_red"></i> </a></li>
                                                            </ul>
                                                            </td>
                                                            </tr>
                                                            <?php } } ?>
                                                            
                                                            </tbody>
                                                            </table>
                                                            <!-- </div> -->
                                                            
                                                            </div>
                                                            </div>
                                                            </div>
                                                            </div> <!-- end col -->
                                                            </div> <!-- end row -->
                                                            </div>
                                                            <!-- End Page-content -->
                                                            
                                                            <?php $this->load->view('tts/common/dashfooter');?>       
                                                            </div>
                                                            <!-- end main content-->
                                                            
                                                            </div>
                                                            </div>
                                                            <!-- END layout-wrapper -->
                                                            
                                                            <!-- JAVASCRIPT -->
                                                            <?php $this->load->view('tts/common/dashfoot');?>
                                                            <!-- <script src="<?=base_url('assets/tts/js/tasklist.init.js');?>"></script> -->
                                                            <script src="<?=base_url('assets/tts/js/tasklist.init.js');?>"></script>
                                                            <script src="<?=base_url('assets/tts/js/app.js');?>"></script>
                                                            <script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
                                                            <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
                                                            <script>
                                                            $(function(){
                                                            $("#project").dataTable({
                                                            "pagingType": "simple_numbers",
                                                            language: {
                                                            searchPlaceholder: "Type Keywords"
                                                            },
                                                            "dom": '<"row"<"pull-left col-md-6"f><"pull-right col-md-6"l>>t<"row"<"col-md-6"i><"col-md-6"p>>'
                                                            });
                                                            })
                                                            
                                                            $('#toggleFilter').click(function(event) {
                                                            $('.filter_prodcuts').slideToggle();
                                                            });
                                                            $('.input-daterange').datepicker({
                                                            format: 'dd-mm-yyyy',
                                                            });
                                                            
                                                            function validateform(){
                                                            
                                                            var project_id = $('#project_id option:selected').val();
                                                            var tts_category_id = $('#tts_category_id option:selected').val();
                                                            // var task_title = $('#task_title').val();
                                                            var due_start_date = $('#due_start_date').val();
                                                            var due_end_date = $('#due_end_date').val();
                                                            var task_status = $('#task_status option:selected').val();
                                                            //alert(project_id);
                                                            if(project_id == '' && due_start_date=='' && task_status=='' && tts_category_id==''){
                                                            $('#project_id').show();
                                                            $('#error_project_id').html('Please select atleast one option');
                                                            return false;
                                                            }
                                                            else{
                                                            $('#error_project_id').html(''); 
                                                            }
                                                            }
                                                            function deleteTask(tts_task_id){
                                                            //  alert(project_task_id);
                                                            swal({
                                                            title: 'Are you sure you want to delete?',
                                                            text: "",
                                                            type: 'warning',
                                                            showCancelButton: true,
                                                            confirmButtonColor: '#d33',
                                                            cancelButtonColor: '#3085d6',
                                                            confirmButtonText: 'Delete'
                                                            }).then((result) => {
                                                            if (result.value) {
                                                            $.ajax({
                                                            url: '<?=base_url('tts/task/deleteTask');?>',
                                                            type: 'POST',
                                                            data: {tts_task_id:tts_task_id},
                                                            success: function (response) {
                                                            var res = JSON.parse(response);
                                                            if(res.status==1){
                                                            swal(
                                                            '',
                                                            res.message,
                                                            'success'
                                                            )
                                                            $('.task-dynamic-'+tts_task_id).remove();
                                                            // $('#activity_tr_'+activity_id).remove();
                                                            //jQuery("#tab3-tab").trigger("click");
                                                            }else{
                                                            swal("",res.message);
                                                            }
                                                            }
                                                            });
                                                            }
                                                            })
                                                            }
                                                            </script>
                                                            
                                                            
                                                            </body>
                                                            </html>                                                            