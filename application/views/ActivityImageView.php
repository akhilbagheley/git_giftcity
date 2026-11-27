<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<title>Activity Listing</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
	<?php $this->load->view('common/dashhead');?>
	<style type="text/css">
		.switch-field label{ width: 50% }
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

		table.table-bordered.dataTable tbody th, table.table-bordered.dataTable tbody td{
			padding-bottom: 7px;
			padding-top: 7px;
		}
		/*.table-striped tbody tr:nth-of-type(odd) {
			background-color: #0c0d7d1c;
		}*/
		body[data-layout=horizontal] .container-fluid, body[data-layout=horizontal] .navbar-header {
			max-width: 100%;
		}
		.custom-file-control, .form-control, .is-focused .custom-file-control, .is-focused .form-control{
			/*background-image: none;*/
		}
          .search_filter_btns li button, .search_filter_btns li a {
          color: #fff;
          }
           .search_filter_btns li button:hover, .search_filter_btns li a:hover {
          color: #fff;
          }
          .btn_refresh, .btn_refresh:hover {
              background: #556ee5;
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
     					<div class="page-title-box d-flex align-items-center justify-content-between" style="    padding-bottom: 0px;">
     						<ul class="list-inline project_name_drop">
     							<li class="list-inline-item">
     								<h4 class="mb-0 font-size-18">Activity Listing</h4>
     							</li>
     						</ul>
     						<div class="page-title-right">
     							<ol class="breadcrumb m-0">
     								<li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
     								<li class="breadcrumb-item active">Activity Listing</li>
     							</ol>
     						</div>
     					</div>
     				</div>

     				
     			</div>

                    <div class="row" style="width: 80%;margin: 0 auto;">

                         <div class="col-md-12 text-center">
                              <div class="page-title-box row justify-content-between mb-2">
                                   <div class=" col-md-3 form-group bmd-form-group mb-0 w20 text-center">
                                        <label class="col-form-label" style="width: 100%;text-align: left;">Select Suvidha Centre </label>
                                        <select class="form-control " name="" id="projects" style="font-size: 14px; font-weight: 500;border: 1px solid #ccc;border-radius: 5px;background-image: none;margin-left: 0;width: 100%;">
                                            <option value="">All</option>
                                             <?php foreach($projects as $project){ ?>
                                             <option value="<?=$project->project_id?>" <?=($selected==$project->project_id)? 'selected' : ''?>><?=$project->project_title?></option>
                                             <?php } ?>         
                                        </select>
                                   </div>
                              </div>
                         </div>
                    </div>
     			<!-- end page title -->
     			<div class="row">
     				<div class="col-md-12">
     					<div class="card">
     						<div class="card-body">
     							<div class="">
     								<div class="table-responsive mb-0">
     									<table id="activity_list" class="datatable table table-striped table-bordered create_task_table_list project">
     										<thead>
     											<tr>
     												<th>S.No.</th>
                                                                 <th class="text-center">Suvidha Centre  Name</th>
     												<th class="text-center">Task</th>
     												<th class="text-center">Activity Name</th>
     												<th class="text-center">Image</th>
     												<th class="text-center">Created On</th>
     											</tr>
     										</thead>
     										<tbody>
                                                            <?php $i=1; foreach($activities as $activity){ ?>
												<tr class="">
													<td><?=$i?></td>
                                                                 <td class="text-center"><?=$activity->project_title?></td>
													<td class="text-center"><?=$activity->task_title?></td>
													<td class="text-center"><?=$activity->activity_title?></td>
													<td class="text-center"><a href="<?=base_url(ACTIVITY_IMAGE.'/'.$activity->image)?>" download><img src="<?=base_url(ACTIVITY_IMAGE.'/'.$activity->image)?>" width=100></a></td>
													<td class="text-center"><?=date('Y-m-d',strtotime($activity->created_on))?></td>
													
												</tr>
                                                            <?php $i= $i+1; } ?>
											</tbody>
     										</table>
     									</div>
     								</div>
     							</div>
     						</div>
     					</div>

     				</div>
     				<!-- End Page-content -->
     				
     			<!-- end main content-->
                <?php if($selected){ ?>
                    <div class="col-md-12">
                        <h3>Deleted</h3>
                        <div class="card">
                            <div class="card-body">
                                <div class="">
                                    <div class="table-responsive mb-0">
                                        <table id="activity_list2" class="datatable table table-striped table-bordered create_task_table_list project">
                                            <thead>
                                                <tr>
                                                    <th>S.No.</th>
                                                                 <th class="text-center">Suvidha Centre  Name</th>
                                                    <th class="text-center">Task</th>
                                                    <th class="text-center">Activity Name</th>
                                                    <th class="text-center">Image</th>
                                                    <th class="text-center">Created On</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                            <?php $i=1; foreach($deletedImages as $activity){ ?>
                                                <tr class="">
                                                    <td><?=$i?></td>
                                                                 <td class="text-center"><?=$activity->project_title?></td>
                                                    <td class="text-center"><?=$activity->task_title?></td>
                                                    <td class="text-center"><?=$activity->activity_title?></td>
                                                    <td class="text-center"><?=str_replace('data-toggle="modal"',"download",$activity->message);?></a></td>
                                                    <td class="text-center"><?=date('Y-m-d',strtotime($activity->created_on))?></td>
                                                    
                                                </tr>
                                                            <?php $i= $i+1; } ?>
                                            </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    
                <!-- end main content-->
                <?php } ?>
                <!-- End Page-content -->
                    <?php $this->load->view('common/dashfooter');?>
                </div>
     		</div>
     	</div>
     	<!-- END layout-wrapper -->
     	<!-- JAVASCRIPT -->
     	<?php $this->load->view('common/dashfoot');?>
     	<script src="<?=base_url('assets/public/js/tasklist.init.js');?>"></script>
     	<script src="<?=base_url('assets/public/js/bootstrap-datepicker.min.js');?>"></script>
     	<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
     	<script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>

     	<script type="text/javascript">
     		$(function(){
     			$("#activity_list").dataTable({
     				"ordering": false,
     				"pagingType": "simple_numbers",
     				language: {
     					searchPlaceholder: "Search by Activity Name"
     				},
     				"dom": '<"row"<"pull-left col-md-6"f><"pull-right col-md-6"l>>t<"row"<"col-md-6"i><"col-md-6"p>>'
     			});
                $("#activity_list2").dataTable({
                    "ordering": false,
                    "pagingType": "simple_numbers",
                    language: {
                        searchPlaceholder: "Search by Activity Name"
                    },
                    "dom": '<"row"<"pull-left col-md-6"f><"pull-right col-md-6"l>>t<"row"<"col-md-6"i><"col-md-6"p>>'
                });
                    $('#projects').change(function(){
                         var projectId = $(this).val();
                         window.location.href = "<?=base_url('listingimg/activityImages')?>/"+projectId;
                    })
     		})
     	</script>

     	<script>
     		$('.input-daterange').datepicker({
     			format: 'dd-mm-yyyy',
     			autoclose: true
     		});
     	</script>
     </body>
     </html>