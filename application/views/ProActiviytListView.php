<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title><?=@$project_title.' List of '.@$activities[0]->status.' Activities'?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
      <?php $this->load->view('common/dashhead');?>
      <style type="text/css">
      i.fa.fa-comment.openRemarksModelBtn {
    color: #6a0d0c !important;
}
          .switch-field label{ width: 50% }

          table.dataTable td {padding: 10px}
          .dataTables_filter{
            float: left;
        }
        .dataTables_length{
            float: right;
        }
        .dataTables_filter input{
            width: 100% !important;
        }
        .top_btns_action li a{
            font-weight: 700 !important;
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
                  <?php $this->load->view('common/dashheader');?>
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
                                    <?php if($this->uri->segment(3) !='delayedontime'){?>
                                    <ul class="list-inline project_name_drop">
                                    <li class="list-inline-item"><h4 class="mb-0 font-size-18"><strong>Project Name: </strong><?=$project_title?><br><small><span class="project-title-text"> <?=$activities[0]->status.' Activities'?></span></small></h4></li>
                                    
                                </ul>
                                <?php }?>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                             <?php if($this->uri->segment(3) !='delayedontime'){?>
                                                <li class="breadcrumb-item"><a href="<?=base_url('dashboard/dashboardreporting')?>">Dashboard</a></li>
                                           <li class="breadcrumb-item active"><?=$activities[0]->status.' Activities'?></li>
                                            <?php }else{  $activityType='';
                                                          $percentage='';
                                                
                                                          if($this->uri->segment(4)==1){
                                                            $activityType='Delayed';
                                                          }elseif($this->uri->segment(4)==2){
                                                            $activityType='Ontime';
                                                          }

                                                          if($this->uri->segment(5)==0){
                                                            $percentage='0% - 25%';
                                                          }elseif($this->uri->segment(5)==1){
                                                            $percentage='26% - 50%';
                                                          }elseif($this->uri->segment(5)==2){
                                                            $percentage='51% - 75%';
                                                          }elseif($this->uri->segment(5)==3){
                                                            $percentage='76% - 100%';
                                                          }
                                                ?>
                                                <li class="breadcrumb-item"><a href="<?=base_url('dashboard/dashboardreporting')?>"><?=$activityType?> activities with physical progress between <?=$percentage?></a></li>
                                        
                                                <?php }?>

                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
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

                                            
                                            <!-- <div class="table-responsive mb-0"> -->
                                                <table id="agency" class="datatable table table-striped table-bordered task_table_list">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 6%">S.No.</th>
                                                            
                                                            <?php if($this->uri->segment(3) =='delayedontime'){?>
                                                                <th style="width: 20%" >Project Name</th>
                                                                <?php } ?>
                                                              <?php if(!empty($activities[0]->stage_name)){ ?>
                                                            <th style="width: 12%">Stage Name</th>
                                                            <?php } ?>
                                                            <?php if(!empty($activities[0]->project_track_title)){ ?>
                                                            <th style="width: 12%">Track Name</th>
                                                            <?php } ?>
                                                           
                                                            <th style="width: 20%" >Task Name</th> 
                                                            <th style="width: 20%" >Activity Name</th>                                                           
                                                            <th style="width: 11%" class="text-center" >Start Date</th>
                                                            <th style="width: 11%"class="text-center">End Date</th>
                                                            <?php if(!empty($activities[0]->status) && $activities[0]->status  == 'Delayed'){ ?>
                                                            <th class="text-center" >Delayed By (in Days)</th>
                                                            <?php } ?>
                                                            <th class="text-center" style="width: 10%">Progress (%)</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="ajax_list">

                                            <?php if (isset($activities) && !empty($activities)) {
                                                        $i = 1;
                                                            foreach ($activities as $activity) { ?>
                                                        <tr >
                                                            <td class="text-center"><?=$i?> </td>
                                                            <?php if($this->uri->segment(3) =='delayedontime'){?>
                                                                <td style="width: 20%" ><?=$activity->project_name?></td>
                                                                <?php } ?>
                                                             <?php if(!empty($activity->stage_name)){ ?>
                                                                <td class=""><?=$activity->stage_name?></td>
                                                            <?php } ?>
                                                            <?php if(!empty($activity->project_track_title)){ ?>
                                                                <td class=""><?=$activity->project_track_title?></td>
                                                            <?php } ?>                                                            
                                                            
                                                            <td class=""><?=$activity->taskNames?></td>
                                                            <td class="">
                                                                <?php if($activity->status=='Delayed'){?>
                                                                    <i class="fa fa-comment openRemarksModelBtn" data-id="<?=$activity->project_task_activity_id?>" data-type="activity" style="color: #556ee5"></i>
                                                                 <?php }?>
                                                                <?=$activity->activity_title?>

                                                             </td>
                                                            <td class="text-center" ><?=date('d-m-Y', strtotime($activity->activity_start_date))?></td>
                                                            <td class="text-center" ><?=date('d-m-Y', strtotime($activity->activity_end_date))?></td>
                                                            <?php if(!empty($activity->status) && $activity->status  == 'Delayed'){ ?>
                                                             <td class="text-center"><?=$activity->taskDelayedBy?></td>
                                                            <?php } ?>
                                                            <td class="text-center"><?=$activity->activity_progress?></td>

                                                        </tr>
                                                    <?php $i++;
                                                } } ?>
                                                      
                                                    </tbody>
                                                </table>
                                                    <!-- </div> -->
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div> <!-- end col -->
                                </div> <!-- end row -->

                                
                        </div>
                        <!-- End Page-cent -->
    <div class="modal fade remarksModel" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
      </div>
                        <?php $this->load->view('common/dashfooter');?>
                    </div>
                    <!-- end main content-->

                </div>
            </div>
                <!-- END layout-wrapper -->

                <!-- JAVASCRIPT -->
                 <?php $this->load->view('common/dashfoot');?>
                <script src="<?=base_url('assets/public/js/tasklist.init.js');?>"></script>
                
             
                <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
                <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>


                <!-- Init js -->
                <script src="js/table-responsive.init.js"></script>

                <script type="text/javascript">
                     $(function(){
                        $("#agency").dataTable({
                             "pagingType": "simple_numbers",
                              language: {
                                    searchPlaceholder: "Search by name"
                                },
                                 "dom": '<"row"<"pull-left col-md-6"f><"pull-right col-md-6"l>>t<"row"<"col-md-6"i><"col-md-6"p>>'
                        });
                      })
                    // $(function(){
                    //     $("#agency").dataTable();
                    //   })
                </script>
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
                 
                <script>
        
                    $(".form-control").click(function(){
                        $(this).parents(".bmd-form-group").siblings(".bmd-label-floating").addClass("is-focused");
                    });

                    $('#toggleFilter').click(function(event) {
                        $('.filter_prodcuts').slideToggle();
                    });




                </script>

                <script>
            $(document).on("click", "#search_user", function(){
                var agency_id = $('#agency_id option:selected').val();
               // alert(agency_id);
                 var url = "<?=base_url('master/Users');?>";
                  url = url + '?q=filter';

                  if(agency_id != ''){
                      url = url + '&agency_id='+agency_id;
                  } 
                  
                 // $("#loading").css("display", "block");
                  $.ajax({
                      type: 'GET',
                      url: url,
                      data:{},
                      success:function(res){ 
                         //$("#loading").css("display", "none");
                         $("#ajax_list").html(res['_html']);
                     }
                    });

        }); 

    function deleteUser(user_id){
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
                url: '<?=base_url('master/deleteUser');?>',
                type: 'POST',
                data: {user_id:user_id},
                success: function (response) {
                     var res = JSON.parse(response);
                    if(res.status==1){
                        swal(
                            '',
                            res.message,
                            'success'
                            )
                        $('.user-dynamic-'+user_id).remove();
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
     <script>
                 $( document ).ready(function() {
                     $(".dataTables_length .custom-select-sm").removeClass('custom-select'); 
                  });
                 

                </script>
            </body>
            </html>