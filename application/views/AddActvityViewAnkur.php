<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8" />
    <title>Add Activities</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/dashhead');?>

    <!-- Summernote css -->
    <link href="https://themesbrand.com/skote/layouts/assets/libs/summernote/summernote-bs4.min.css" rel="stylesheet" type="text/css" />

    <style>
        .add_multiple_task{
            border: 1px dashed #ccc;
            /*padding: 15px 15px 0px 15px;*/
            padding: 10px 12px 10px 12px;
            margin-bottom: 15px !important;
            position: relative;
        }
        .add_subTask{
            /*position: absolute;*/
            /*top: 21px;*/
            /*right: 6px;*/
            padding: 2px 6px;
            font-size: 12px;
            z-index: 99;
        }
        .delete_subTask{
            padding: 2px 6px;
            font-size: 12px;  
        }
        .activity_tabs{
            padding: 0;
        }
        .activity_tabs h4{
            text-align: center;
            background: #556fe6;
            color: #fff;
            padding: 9px;
            margin-bottom: 0px !important;
        }
        #accordion ul{
            margin: 0;
        }
        .card-header{
            background-color: #cdd6fe;
            padding: 5px 15px;
            position: relative;
        }
        /*.task_internal_tabs i{
                position: absolute;
    right: 0;
    font-size: 20px;
    top: 5px;
    }*/
    #accordion ul li .card-body{
        padding: 5px 15px;
    }
    .task_internal_tabs{
        display: flex;
        align-items: center;
    }

    .datepicker {
        border: 1px solid #eff2f7;
        padding: 8px;
        z-index: 99999!important;
    }

/*.collapse.show .mdi-chevron-down::before {
    content: "\F0143";
}

.task_internal_tabs a.text-dark .mdi-chevron-down::before{
    content: "\F0143";
}
.task_internal_tabs a.text-dark.collapsed .mdi-chevron-down::before{
    content: "\F0140";
    }*/
    .product-list li.active .card-header{
        background-color: #425195;
    }
    .product-list li.active .card-header h6 {
        color: #fff;
    }
    .product-list li.active .card-header h6 a{
        color: #fff !important;
    }
    .product-list li a{
        width: 100%;
    }
    .addTask_project_drop .bmd-form-group.form-group select{
        background: #fff;
    }
    .inner_tasks li a{
        color: #000;
    }
    .subTask ul{
        padding-left: 0;
    }
    .subTask ul li{
        /*padding-left: 35px;*/
        padding-left: 0;
        list-style: none;
    }
    .subTask ul li a{
        display: inherit;
            padding-left: 35px;
    }
    .inner_tasks li.case a{
    	padding-left: 55px;
    }
    .subTask ul li.active{
        background: #0c0e7e;
    }
    .subTask ul li.active a{
        color: #fff;
    }
    .subTask ul li::marker{
        display: none;
    }

    .add_delete_activity{
        display: flex;
        margin-bottom: 0;
    }
    .add_delete_activity li.list-inline-item:not(:last-child){
        margin-right: 5px;
    }
    .row_append{
        width: 100%;
    }
    .padd-0{
        padding: 0;
    }
    .appendRow{
        position: relative;
        left: 13px;
    }


</style>

</head>


<body>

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
            
            <?php $this->load->view('common/dashheader');?>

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
                                    <h4 class="mb-0 font-size-18">Add Activities</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tasks</a></li>
                                            <li class="breadcrumb-item active">Add Activities</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-lg-12">
                                <ul class="list-inline addTask_project_drop">
                                    <li class="list-inline-item"><h4 class="card-title mb-2">Project Name:</h4></li>
                                    <li class="list-inline-item">
                                        <div class="form-group bmd-form-group">
                                          <select class="form-control" name="project_id" id="project_id" required="">
                                            <option value="0" selected="">Select Project...</option>
                                            <?php
                                            if (isset($user_projects) && !empty($user_projects))
                                            {
                                                foreach ($user_projects as $project)
                                                    { ?>
                                                        <option value="<?=$project->project_id; ?>"><?=$project->project_title; ?></option>
                                                        <?php
                                                    } } ?>
                                                </select>
                                                <input type="hidden" name="project_task_id" id="project_task_id">
                                            </div>
                                        </li>

                                        <li class="list-inline-item" id="track_dropdown"></li>
                                    </ul>
                                </div>
                                <div class="col-lg-3">
                                    <div class="card">

                                        <div id="task_sidebar">

                                        </div>

                                    </div>

                                </div>
                                <div class="col-lg-9">
                                    <div class="card ">
                                        <div class="card-body1">
                                            <div id="ajax_view"></div>

                                            <div class="card-body row justify-content-end activity-form-next-btn" style="display: none">
                                                <div class="col-lg-12 text-right" style="position: absolute; right: 0; left: 0; height: 30px; bottom: 0px; ">
                                                    <ul class="list-inline">

                                                        <li class="list-inline-item">
                                                            <a class=" nextActivity" style="    cursor: pointer;"  onclick="changeNextActivity(this)"  id="next1">Next>></a>
                                                        </li>

                                                    </ul>
                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- end row -->

                        </div> <!-- container-fluid -->
                    </div>
                    <!-- End Page-content -->


                    <?php $this->load->view('common/dashfooter');?>
                </div>
                <!-- end main content-->

            </div>
            <!-- END layout-wrapper -->

            <!-- JAVASCRIPT -->
            <?php $this->load->view('common/dashfoot');?>
            <!-- Summernote js -->
            <script src="https://themesbrand.com/skote/layouts/assets/libs/summernote/summernote-bs4.min.js"></script>

            <!-- form repeater js -->
            <script src="https://themesbrand.com/skote/layouts/assets/libs/jquery.repeater/jquery.repeater.min.js"></script>

            <script src="https://themesbrand.com/skote/layouts/assets/js/pages/task-create.init.js"></script>


        </div>

        <script>

            function changeNextActivity(e){

            var active = $(".product-list li.active:last");
            console.log(active, "CURRENT");
            var next = '';
            var flag = 0;

            if ($(active).has( "ul" ).length) {
                flag = 1;
                $(active).removeClass('active');
                if($(active).has( ".collapse" ).length) {
                    $(active).find('.collapse').addClass('show');
                } else {
                    $(active).find('ul:first').show();
                }
                $(active).find('ul li:first').addClass('active');
                active_task($(active).find('ul li:first').html(),0);

            } else {
                flag = 0;
                active_task(active.html(),0);
            }
            if(flag == 0) {
                if(active.hasClass('last_child')) {
                    //active_task(active.html(),0);
                    $('.collapse').removeClass('show');
                    if(active.parent('ul').hasClass('mainlist')) {
                        next = active.parents('li').next('li');
                    }else {
                        next = active.parent('ul').parent('li').next('li');
                    }
                    next.find('.collapse').addClass('show');
                } else {
                 next = active.next('.product-list li.case').closest("ul li.case");
                 next.find('.collapse').addClass('show');
                }

                if(next.length){
                    next.addClass('active');
                    active_task(next.html(),0);
                    active.removeClass('active');
                }
                console.log(next, "NEXT");
                var commingNext = next.find('li:first').addClass('active');
                console.log(next.find('li:first'), "commingNext");
            }
        }
</script>

<script>
    $(document).on("click", ".saveActivity", function(){
        project_id = $('#project_id option:selected').val();
        project_track_id = $('#project_track_id option:selected').val();
        project_task_id = $('#project_task_id').val();

        var a=0; var error='no';        
        $.each($(".activity_title"), function(){
            var activity_title=''; var activity_start_date=''; var activity_end_date='';
            a =  $(this).attr('rowcount');
            activity_title = $('#activity_title'+a).val();
            activity_start_date = $('#activity_start_date'+a).val();
            activity_end_date = $('#activity_end_date'+a).val();

             //var expected_date1 = activity_end_date.split('-');
            //var expected_date1_timestamp = new Date(expected_date1[2], parseInt(expected_date1[1], 10) - 1,  expected_date1[0]).getTime()

     //alert(activity_start_date);
      //console.log(a);
      if(activity_title == ''){ 
        $('#error_activity_title'+a).html('Please enter title');
        error='yes';
    }
    else{
        $('#error_activity_title'+a).html('');
    }
    if(activity_start_date == ''){ 
        $('#error_date'+a).html('Please enter date');
        error='yes';
    }
    else{
        $('#error_date'+a).html('');
    }
    if(activity_end_date == ''){ 
        $('#error_date'+a).html('Please enter date');
        error='yes';
    }
    else{
        $('#error_date'+a).html('');
    }
});  
        if(error=='yes'){
            return false;
        }    

        var form = $('#insert_activity')[0];
        var myFormData = new FormData(form);
        myFormData.append('project_id', project_id);
        myFormData.append('project_track_id', project_track_id);
        myFormData.append('project_task_id', project_task_id);
        myFormData.append('action', 'insert_activity');
        if(error=='no'){
          $.ajax({
            type: "POST",
            url:'<?=base_url('taskactivity/insert_activity');?>',  
            data: myFormData,
            cache: false,
            processData: false,
            contentType: false,
            async: true,
            beforeSend: function () {
               $(".saveActivity").hide();
               $("#load_icon").show();
           },
           complete: function () {
               $(".saveActivity").show();
               $("#load_icon").hide();        
           },

           success:function(response){
                 //$('#insert_activity')[0].reset();
                // $('#insert_activity').trigger("reset");
                
                var res = JSON.parse(response);
                if (res.status==1) {
                    $('.task-dynamic-'+project_task_id).trigger('click');
                  swal({
                    title : res.message,
                    html : '',
                    type: 'success'
                }).then((result) => {
                    if (result.value) { }
                })
            }
            else if (res.status==0) {
                $('#error_date'+res.row_no).text(res.message);
            }
            else{
                $('.task-dynamic-'+project_task_id).trigger('click');
             Swal.fire(
              'Error',
              res.message,
              'error'
              );
         }         
     } 

 });

      }   
  });

    $(document).ready(function() {
        $(".product-list li").click(function () {
            $(".product-list li").removeClass("active");
            $(this).addClass("active");        
        });
    });
</script>

<script>

    function changeToggle(e){
    // alert('toggle');
    // $('.inner_tasks').hide();
    // $('.toggle').click(function(e) {
        // e.preventDefault();

        var $this = $(e);

        if ($this.next().hasClass('show')) {
            $this.next().removeClass('show');
            $this.next().slideUp(350);
        } else {
            $this.parent().parent().find('li .inner').removeClass('show');
            $this.parent().parent().find('li .inner').slideUp(350);
            $this.next().toggleClass('show');
            $this.next().slideToggle(350);
        }
    // });

}
</script>
<script type="text/javascript">

    $('.input-daterange').datepicker({
        format: 'dd/mm/yyyy',
    });
</script>



<script>
    //  Populating Projects Tracks
    $('#project_id').change(function()
    {
        $(".activity-form-next-btn").hide();
        var project_id = $(this).val();
        var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';

        var csrfName = $('.txt_csrfname').attr('name'); // Value specified in $config['csrf_token_name']
        $('.txt_csrfname').val(csrfHash); // CSRF hash
        $('#ajax_view').html('');
        // AJAX request
        $.ajax(
        {
            url: '<?= base_url('Taskactivity/projectTracksAjax');?>',
            method: 'post',
            data:
            {
               project_id: project_id,
               [csrfName]: csrfHash
           },
           success: function(response)
           {
               if(response==0){
                 $("#track_dropdown").html('');
                 /* This method used for show task listing without track name */
                 $.ajax(
                 {
                   url: '<?= base_url('Taskactivity/projectTasksAjax');?>',
                   method: 'post',
                   data:
                   {project_id: project_id},
                   success: function(response)
                   {
                      $("#task_sidebar").html(response['_html']);
                $(".first-active"). trigger('click');
                 $("#collapse1").collapse('show');
                      if($("p").hasClass('task-none')){
                         $(".activity-form-next-btn").hide();
                     }else{
                         $(".activity-form-next-btn").show();
                     }
                 }
             });
             }
             else{
                 $("#task_sidebar").html('');
                 $("#insert_activity").hide();
						  // $("#activity-form-msg").show();
                       $("#track_dropdown").html(response['_html']);
                   }
               }
           });
    });


 //  Populating Projects Tasks
 function changeTrack(e)
 {
    var project_track_id = $(e).val();
    var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';
        var csrfName = $('.txt_csrfname').attr('name'); // Value specified in $config['csrf_token_name']
        $('.txt_csrfname').val(csrfHash); // CSRF hash
        $('#ajax_view').html('');
        // AJAX request
        $.ajax(
        {
            url: '<?= base_url('Taskactivity/projectTasksAjax');?>',
            method: 'post',
            data:
            {
                project_track_id: project_track_id,
                [csrfName]: csrfHash
            },
            success: function(response)
            {
               $("#task_sidebar").html(response['_html']);
                 $(".first-active"). trigger('click');
                 $("#collapse1").collapse('show');
               if($("p").hasClass('task-none')){
                $(".activity-form-next-btn").hide();
            }else{
               $(".activity-form-next-btn").show();
           }

       }
   });
    }


    function active_task(e,active=1)
    {

        var task_id = $(e).attr('data-task-id');
        var level = $(e).attr('data-subtask-count');
        if(active == 1){
            toggle_active_class(e);
        }

        if(level == 0 )
        {
            // AJAX request
            $.ajax({
                url: '<?= base_url('taskactivity/getActivityListAjax');?>',
                method: 'post',
                data:
                {
                    task_id: task_id,
                    delete_edit_option: 'delete',
                },
                success: function(response)
                {
                  $("#ajax_view").html(response['_html']);
              }
          });


            // $("#activity-form-msg").hide();
            //$("#insert_activity").show();
            $('#project_task_id').val(task_id);
       // $('#insert_activity')[0].reset();
        // $(".activity-form-next-btn").hide();
       // $('#insert_activity').trigger("reset");

   }else
   {

   $("#ajax_view").html('');
        // $("#activity-form-msg").show();
        // $(".activity-form-next-btn").show();


    }
}


function delete_activity(activity_id,project_task_id){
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
                url: '<?=base_url('taskactivity/deleteActivity');?>',
                type: 'POST',
                data: {activity_id:activity_id},
                success: function (response) {
                     var res = JSON.parse(response);
                    if(res.status==1){
                        swal(
                            'Deleted!',
                            res.message,
                            'success'
                            )
                        $('.task-dynamic-'+project_task_id).trigger('click');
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

function toggle_active_class(e)
{
    $(".product-list *").removeClass('active');
    $(e).parent().addClass('active');
    $(e).parents('li.parent').addClass('active');

}
</script>

</body>
</html>
