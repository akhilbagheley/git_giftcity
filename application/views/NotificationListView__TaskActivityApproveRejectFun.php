<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Notifications</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <?php $this->load->view('common/dashhead');?>
    <!-- <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css"> -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/rowreorder/1.2.5/css/rowReorder.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.1.5/css/fixedHeader.dataTables.min.css">

   <style>
        .main_container_dashboard {
            margin-bottom: 6px;
            padding: 15px;
            position: relative;
            background: #fff;
            -webkit-box-shadow: 3px 5px 9px 4px rgba(204,204,204,0.34);
            box-shadow: 3px 5px 9px 4px rgba(204,204,204,0.34);
        }
        .stats ul {
            margin-bottom: 0;
            margin-top: 2px;
        }
        .stats ul li {
            position: relative;
        }
        .stats .no-border {
            position: relative;
        }
        .stats .stat-contain .icon {
            padding: 2px 10px;
            font-size: 13px;
        }
        .stats .stat-contain .badge {
            margin-top: 3px;
            font-weight: 300;
            font-size: 11px;
        }
        .stat-contain .badge-primary {
            color: #fff;
            background: #f05c5c;
        }
        .stats ul li::before {
            content: '';
            position: absolute;
            width: 2px;
            height: 24px;
            background-color: #ccc;
            left: 0px;
        }
        .stats ul li:first-child::before{
            display: none;
        }
        .top_btns_action {
            margin-top: 0;
            margin-bottom: 15px;
            float: right;
            position: relative;
            top: -1px;
            z-index: 99;
        }
        .show_datatable {
            position: relative;
            margin-top: 1rem;
        }
        .notification_list .media {
            padding: 10px 1rem;
            border-bottom: 1px solid #efeeee;
            background: #fff;
        }
        .notification_list .media.active {
            background-color: #f7fbff;
            border-color: #eef1f3;
            z-index: 0;
        }
        .notification_list ul li.media i.fa-bell {
            color: #366da8;
            font-size: 20px;
            position: relative;
            top: 6px;
            border-right: 1px solid #ccc;
            padding-right: 5px;
            margin-right: 8px;
        }
        .notification_list .media .media-body .title {
            font-size: 13px;
            color: #565656;
            font-weight: 600;
        }
        .notification_list .media .media-body .decs {
            white-space: nowrap;
            width: 160px;
            overflow: hidden;
            text-overflow: ellipsis;
            font-size: 11px;
            font-weight: 300;
            color: #7a7a7a;
            margin-bottom: 0;
        }
        .notification_list tr td i {
            color: #366da8;
            font-size: 20px;
            position: relative;
            top: 7px;
            border-right: 1px solid #ccc;
            padding-right: 5px;
            margin-right: 8px;
        }
        .notification_list tr td {
            background-color: transparent !important;
            border: 0 !important;
            padding: 0 !important;
        }
        .notification_list tr td:nth-child(2){
            width: 100%;
        }
        .view_notifications{
            width: 100% !important;
    margin-left: 0 !important;
        }
        #notificationList{
            border-bottom: 0;
        }
        #notificationList thead{
            display: none;
        }
        .stats .addTask_project_drop{
            border-bottom: 0;
        }
        .notification_list .dataTables_length, .notification_list .dataTables_filter{
            display: none;
        }

        .notification-detail-header{
            background: rgb(214, 224, 245);
        }

        .notification-current-active{
            background: #d6e0f5!important;
        }

        i.fa-times {
     position: inherit; 
     top: 0; 
     right: -53px; 
     background: none; 
     z-index: 21; 
     box-shadow: none; 
     transition:none; 
    color:inherit;
    padding:0;
    font-size: inherit;
    cursor: pointer;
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
                                    <h4 class="mb-0 font-size-18">Notifications</h4>
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="<?=base_url('dashboard')?>">Home</a></li>
                                            <li class="breadcrumb-item active">Notifications</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="data-container-all mt-2">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="main_container_dashboard">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="stats">
                                                        <ul class="list-inline addTask_project_drop">
                                                            <li class="list-inline-item">
                                                                <div class="form-group bmd-form-group">
                                                                   <select class="form-control view_notifications" id="change_notification">
                                                                      <option value="all" selected="">All</option>
                                                                      <option value="unread">Unread</option>
                                                                   </select>
                                                                </div>
                                                             </li>
                                                            
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 text-right">
                                                    <ul class="list-inline top_btns_action">
                                                        <li class="list-inline-item">
                                                            <a href="javascript:void(0)" class="btn btn-raised btn-sm filter_btn text-transaform-none btn-primary waves-effect waves-light clear_btn"> Refresh</a>
                                                        </li>
                                                        <li class="list-inline-item">
                                                            <a href="javascript:void(0)" class="btn btn-raised btn-sm filter_btn text-transaform-none btn-primary waves-effect waves-light mark_read"> Mark all as read</a>
                                                        </li>
                                                    </ul>
                                                </div>

                                            </div>

                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="show_datatable">

                                                        <div class="tab-pane fade show active" id="products" role="tabpanel" aria-labelledby="products-tab">
                                                            <!-- <div class="notification_list"> -->
                                                                <table id="notificationList" class="datatable table table-bordered table-hover hover-design  table-css"> 
                                                                <thead>
                                                                    <th></th>
                                                                    <th></th>
                                                                </thead>                                  
																<tbody class="notification_list total_noti list-unstyled"> 
													<?php $i=0; if (isset($notifications) && !empty($notifications)) {
																				 foreach ($notifications as $result) { $i++ ?>
																	<tr class="media side_note_<?=$result->notification_id;?> notification <?=($i == 1)?'notification-current-active':''?>   <?=($result->read_status == 0)?'active':''?>" data-notification-id="<?=$result->notification_id;?>">    

																		<td><i class="fa fa-bell"></i></td>

																		<td>
																			<a href="javascript:void(0)" class="w-100">
																				<div class="media-body">
																					<small class="float-right"><?=date('d-m-Y h:i A', strtotime($result->created_on))?></small>
																					<h5 class="title mt-0 mb-1"><?=$result->user_name.'-'.$result->user_designation.' '.$result->notification_subject;?>
																				   </h5>
																					<p class="decs"><?=$result->title;?></p>
																					<p class="decs"><?=$result->project_title;?></p>
																				</div>
																			</a>
																		</td>                              

																	</tr>

																	   <?php } }else{
																	   echo '<tr><td col="2" class="text-center">No Notifications</td></tr>';
																	   } ?>

																</tbody>
															</table>
                                                           
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                           <?php if(isset($notifications[0]->notification_id) && !empty($notifications[0]->notification_id)){ 
                                            // print_data($notifications[0]->notification_subject);
                                            ?>
                                        <div class="w-100 user-chat">
                                <div class="card">
                                 <div class="notification-detail">
                                                                         <div class="p-4 border-bottom notification-detail-header">
                                        <div class="row">
                                            <div class="col-md-12 col-12">

                                             
                                                <h5 class="font-size-15 mb-1"><?=($notifications[0]->project_id != null && $notifications[0]->project_id != '')?$notifications[0]->project_title.' - ':'';?> <?=$notifications[0]->notification_subject?></h5>
                                            </div>
                                            
                                        </div>
                                    </div>
    
    
                                    <div>
                                        <div class="chat-conversation p-3">
                                            <ul class="list-unstyled mb-0" style="max-height: 486px;overflow: auto;">
                                                <li> 
                                                    <div class="chat-day-title">
                                                        <span class="title"><?=$notifications[0]->user_name." - ".$notifications[0]->user_designation?></span>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="conversation-list">
                                                        
                                                        <div class="ctext-wrap">
                                                            
                                                            <p><?=$notifications[0]->notification_message;?>
                                                            </p>
                                                            <p class="chat-time mb-0"><i class='bx bxs-calendar mr-1'></i> <?=date('d/m/Y h:i A', strtotime($notifications[0]->created_on))?>

                                                             <!-- <i class="bx bx-time-five mr-1"></i> 10:00 -->

                                                         </p>
                                                        </div>
                                                    </div>
                                                </li>     
                                                 <li>
                                                        
                                                        <div class="ctext-wrap">
                                                            <p>
                                                                <strong>Remarks:</strong> <?php if($notifications[0]->notification_other != '' && $notifications[0]->notification_other != null){echo $notifications[0]->notification_other; }else{ echo 'No Remark';
                                                                }?>

                                                            </p>
                                                          
                                                            <p class="chat-time mb-0">
                                                                <strong>Document:</strong>
                                                            <?php if($notifications[0]->notification_doc!='' && $notifications[0]->notification_for=='Task'){?><a target="_blank" href="<?=base_url('uploads/task_document/'.$notifications[0]->notification_doc)?>">Download Document</a><?php } else if($notifications[0]->notification_doc!='' && $notifications[0]->notification_for=='Activity'){ ?><a href="<?=base_url('uploads/task_document/'.$notifications[0]->notification_doc)?>">Download Document</a> <?php }else{ echo "NA";} ?>

                                                             <!-- <i class="bx bx-time-five mr-1"></i> 10:00 -->

                                                         </p>
														
                                                        <div class="mt-3">
														<?php if($notifications[0]->timeline_status =='pending'){?>
                                                            <a href="javascript:void(0)" title="Accept" ><span class="mr-3 ApproveReject" data-val="approve" data-timeid="<?=$notifications[0]->timeline_approval_id; ?>" data-notid="<?=$notifications[0]->notification_id; ?>"><i class="fas fa-check text-success"></i> Accept</span></a>
                                                            <a href="javascript:void(0)" title="Reject"><span  class="ApproveReject" data-val="reject" data-timeid="<?=$notifications[0]->timeline_approval_id; ?>" data-notid="<?=$notifications[0]->notification_id; ?>"><i class="fas fa-times text-danger"></i> Reject</span></a>
														<?php }else if($notifications[0]->timeline_status =='approve'){ ?>
														   <span class="mr-3"><i class="fas fa-check text-success"></i> Accept</span>
                                                        <?php }else if($notifications[0]->timeline_status =='reject'){ ?>
															<span><i class="fas fa-times text-danger"></i> Reject</span>
														<?php } ?>
														</div>
														

                                                           <p>
                                                                <a class="float-right" href="<?=base_url($notifications[0]->notification_url)?>">Read more</a>
                                                                
                                                            </p>
                                                        </div>


                                                   
                                                </li>                                          
                                            </ul>
                                        </div>
                                    </div>

                                 </div>
                                </div>
                            </div>
                             <?php }?>
                                    </div>
                                  
                                </div>
                            </div>
                        </div>
                        <!-- End Page-content -->

                         <?php $this->load->view('common/dashfooter');?>     
                    </div>
                    <!-- end main content-->

                </div>
            </div>
            <!-- END layout-wrapper -->

            <!-- JAVASCRIPT -->
            <?php $this->load->view('common/dashfoot');?>

            <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
            <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>

            <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.js"></script>
            <script src="https://cdn.datatables.net/rowreorder/1.2.5/js/dataTables.rowReorder.min.js"></script>
            <script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
            <script src="https://cdn.datatables.net/fixedheader/3.1.5/js/dataTables.fixedHeader.min.js"></script>
            <!-- <script src="js/tasklist.init.js"></script> -->

            <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.9.4/jquery.dataTables.min.js"></script> -->
            <!-- <script src="js/bootstrap-datepicker.min.js"></script> -->

            <!-- Init js -->
            <script src="<?=base_url('assets/public/js/table-responsive.init.js');?>"></script>

            <script type="text/javascript">
                // $(function(){
                //     $("#notificationList").dataTable();
                // })
            </script>
            
            <script>

				//$(".ApproveReject").on("click", function() {
				$(document).on('click', '.ApproveReject', function(){
                    var action = $(this).val();
                    var timeline_type = $(this).attr('data-val');
                    var timeline_approval_id = $(this).attr('data-timeid');
                    var notification_id = $(this).attr('data-notid');
					//alert(timeline_approval_id);
					var msg = "Time line updating request rejected";
					if(timeline_type == 'approve'){ msg = "Time line updating request approved"; }
					
                    $.ajax({
                        type: 'POST',
                        url: '<?=base_url('notification/timeline_approval');?>',
                        data: {timeline_type: timeline_type, timeline_approval_id:timeline_approval_id, notification_id:notification_id},
						success: function(response)
						{
							if(response == 'done'){
								swal({
									title : msg,
									html : '',
									confirmButtonColor: "#0f9200",
									type: 'success'
								}).then((result) => {
									if (result.value) {
										// $("#dpt_popup_header").html('');
										// $("#dpt_popup_body").html('');
										//window.location.href = "<?php echo base_url('taskactivity/edittasklist/');?>";
									}
								})
							}
						}

                    }) 
					
                });
				

                $(document).ready(function(){
                     // setInterval(function(){
                     //    $("tr.notification:first").trigger('click');
                     //     },700);
                     });


                $(document).ready(function() {
                    var historiektable = $('.displaytable').DataTable({
                        "paging" : true,
                        "ordering" : true,
                        "responsive": true,  
                        scrollY: '350px',
                        fixedHeader: {
                           "header": true
                       },
                       "scrollCollapse" : true,
                       "searching" : true,
                       "columnDefs" : [{
                         "targets":[2,3,4,5,6,7,9],
                         'orderable': false,
                     },
                     {type: 'date-uk', targets: 8}
                     /*,{ "type": "date-uk", targets: [ edit_date_col_num, entry_date_col_num ] }*/
                     ],                 

                     "bInfo": true
                 });

                        // setInterval(function(){
                        // $("tr.notification:first").trigger('click');
                        //  },700);

                });
            </script>

            <script type="text/javascript">
                $(function(){
                    $("#notificationList").dataTable({searching: false, "bLengthChange": false,"bInfo": false,});
                })
            </script>

            <script>
                $('.deleteevent').click(function() {
                    swal({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this !",
                        type: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it !'
                    }).then((result) => {
                        if (result.value) {
                            swal(
                                'Deleted!',
                                'Task has been deleted.',
                                'success'
                                )
                        }

                    })
                });
                $(".form-control").click(function(){
                    $(this).parents(".bmd-form-group").siblings(".bmd-label-floating").addClass("is-focused");
                });

                $('#toggleFilter').click(function(event) {
                    $('.filter_prodcuts').slideToggle();
                });



                $("#change_notification").on("change", function() {
                    var action = $(this).val();
                    $(".notification-detail").html('');
                    $.ajax({
                        type: 'POST',
                        url: '<?=base_url('notification/notification_filter');?>',
                        data: {
                            action: action
                        },

                    success: function(response)
					{
                    console.log(response);

                      $(".notification_list").html(response['_html']);
                       // setInterval(function(){
                        $("tr.notification:first").trigger('click');
                         // },700);
                    }

                    })

                });

            $(document).on("click", ".notification", function(){

                // $(".").on("click", function() {
                    // var action = $(this).val();
                    $(this).removeClass('active');
                    $("tr.notification").removeClass('notification-current-active');
                    // $("tr.notification").css('background',"#fff");
                    //  $(this).css('background',"#d6e0f5");
                    $(this).addClass('notification-current-active');
                    var notification_id = $(this).attr('data-notification-id');
                    console.log(notification_id);
                    $.ajax({
                        type: 'POST',
                        url: '<?=base_url('notification/change_notification_status');?>',
                        data: {
                            notification_id: notification_id
                        },
                         success: function(response)
					   {
							console.log(response);
							
						  // $(this).addClass('active');
						  $(".notification-detail").html(response['_html']);
					 }
                    })

                });



                    $(document).on("click", ".mark_read", function(){

                    $.ajax({
                        type: 'POST',
                        url: '<?=base_url('notification/markread_notification_status');?>',

                         success: function(response)
                   {

                      location = location.href
                 }
                    })

                });
                

              $(document).ready(function(){
					setTimeout(function(){
						var id = '<?=$this->input->get('id')?>';
					   // alert('.side_note_'+id);
						 $('.side_note_'+id).trigger('click');
						 history.pushState(null, "", location.href.split("?")[0]);
					},300);
				});  

                
            </script>


        </body>
        </html>