<!doctype html>
<html lang="en">
	<head>
		<meta charset="utf-8" />
		<title>Payment Milestone</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
		<link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
		
		<?php $this->load->view('common/dashhead');?>
		<style type="text/css">
		i.fas.fa-ban.pendingProPlan {
    		color: #005caf !important;
		}
			.switch-field label{ width: 50% }
			.table td, .table th{vertical-align:middle;}
			
			table.dataTable td {padding: 50px}
			.dataTables_filter{
            float: left;
			}
			.table td {
			padding: 0px 5px !important;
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
			table#agency {
			text-align: center;
			font-size: 11px;
			}
			table.dataTable>thead .sorting:after, table.dataTable>thead .sorting_asc:after, table.dataTable>thead .sorting_desc:after, table.dataTable>thead .sorting_asc_disabled:after, table.dataTable>thead .sorting_desc_disabled:after
			{
			opacity: initial !important;
			}
			.datatable.table.table-striped.table-bordered.task_table_list.dataTable.no-footer thead tr th {
			background: #2cbdf9;
			color: #fff;
			}	
			::-webkit-input-placeholder {
            color:#c9c9c9 !important;
            }
            
            ::-moz-placeholder {
            color:#c9c9c9 !important;
            }
            
            ::-ms-placeholder {
            color:#c9c9c9 !important;
            }
            
            ::placeholder {
            color:#c9c9c9 !important;
            }
            
			.tooltiptext { 
			visibility: hidden;
			width: 105px;
			background-color: #202020;
			color: white;
			text-align: center;
			top: 18px;
			border-radius: 5px;
			padding: 4px 2px;
			position: absolute;
			z-index: 1;
			font-size: 12px;
			left: 0px;
		line-height: 14px;
		margin-left: auto;
		margin-right: auto;
		}
		.Delete_txt_tool .tooltiptext::after {
		content: "";
		position: absolute;
		bottom: 100%;
		left: 14%;
		margin-left: -5px;
		border-width: 5px;
		border-style: solid;
		border-color: transparent transparent #202020 transparent;
		}
		.tool_tip_hov:hover .tooltiptext {visibility: visible;}
		.user-dynamic-1 td:nth-child(2) {text-align: left;}
		hr.Projecthr {
		border: 1px solid #ff9f00;
		z-index: 0;
		margin-top: -34px;
		width: 47%;
		margin-left: 328px;
		}
		.bg-primary {
		background-color: #005eb5!important;
		padding: 8px;
		}
		.task_table_list thead tr th:nth-child(odd) {
		background: #6a0d0c !important;
		color: white;
		font-size: 12px;
		}
		.task_table_list thead tr th:nth-child(even) {
		background: #6a0d0c !important;
		color: white;
		font-size: 12px;
		white-space: nowrap;
		}
		/* width */
		::-webkit-scrollbar {
		width: 5px;
		}
		
		/* Track */
		::-webkit-scrollbar-track {
		box-shadow: inset 0 0 5px grey; 
		border-radius: 10px;
		}
		
		/* Handle */
		::-webkit-scrollbar-thumb {
		background: orange; 
		border-radius: 10px;
		}
		
		/* Handle on hover */
		::-webkit-scrollbar-thumb:hover {
		background: #b30000; 
		}
		

		.normProj .list-inline {
		    margin-bottom: 0px !important;
		}

		 table.table-bordered.dataTable  tbody .normProj td {
		    padding-top: 6px !important;
		    padding-bottom: 6px !important;
		}
		hr.Projecthr {
    width: 100%;
    margin-left: 0px;
    margin-top: 0px;
    position: absolute;
    top: 10px;
}

.page-title-box h4 {
    background: #f8f8fb;
    z-index: 1;
    position: relative;
    padding-right: 8px;
}

.page-title-right {
    background: #f8f8fb;
    z-index: 1;
    padding-left: 8px;
}

@media screen and (min-width: 1920px) {
                .dataTables_scrollHeadInner {
                    width: 100% !important;
                }

                table.datatable.table.table-striped.table-bordered.task_table_list.dataTable.no-footer {
                    width: 100% !important;
                }
               
                .card-title {
                    font-size: 18px;
                }
               

                .card-title {
                    font-size: 18px;
                }

                .col-form-label {
                    font-size: 15px;
                }

                input.form-control {
                    font-size: 15px !important;
                }

                .form-control {
                    font-size: 1;
                }

               label {
                    font-size: 17px;
                }
                .task_table_list thead tr th {
                    font-size: 16px !important;
                }

                table.table-bordered.dataTable tbody td {
                    font-size: 16px !important;
                }

                div.dataTables_wrapper div.dataTables_length select {
                    font-size: 16px;
                }
               
            }

			body[data-layout=horizontal] .page-content {
    			padding: calc(15px + 24px) calc(24px / 2) 60px calc(24px / 2)!important;
			}

		</style>
		
		
		<body >
		
		<!-- Begin page -->
		<div id="layout-wrapper">
		
		
		<?php $this->load->view('common/dashheader');?>
		
		
		<!-- ============================================================== -->
		<!-- Start right Content here -->
		<!-- ============================================================== -->
		<div class="main-content">
		
		<div class="page-content">
		<div class="container-fluid">
		<!-- start page title -->
		<div class="topspace-20" style="position: relative;">
		
		<div class="page-title-box d-flex align-items-center justify-content-between">
		<ul class="list-inline project_name_drop">
		<li class="list-inline-item"><h4 class="mb-0 font-size-18">Payment Milestones for Project </h4></li>
		
		</ul>
		
		<div class="page-title-right">
		<ol class="breadcrumb m-0">
		<li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
		<li class="breadcrumb-item active">Payment Milestone for Project </li>
		</ol>
		</div>
	
		</div>
		<hr class="Projecthr">
		</div>
		
		
		<!-- end page title -->
		
		
		<div class="row">
		<div class="col-md-12">
		<div class="card">
		<div class="card-body" style="padding-top: 0px;">
		<?php if(!empty($this->session->flashdata('message'))){ ?>
		<p class="alert alert-primary alert-dismissable" role="alert">
		<?php echo $this->session->flashdata('message'); unset($_SESSION['message']); }?> 
		</p> 
		<div class="">
		<div class="table-responsive mb-0">
		
		<!-- <div class="table-responsive mb-0"> -->
		<table id="agency" class="datatable table table-striped table-bordered task_table_list dataTable no-footer" role="grid" aria-describedby="agency_info">
		<thead>
		<tr role="row"><th class="sorting_asc" tabindex="0" aria-controls="agency" rowspan="1" colspan="1" aria-sort="ascending" aria-label="S.No.: activate to sort column descending" style="width: 30.9167px;">S.No.</th><th class="sorting text-left" tabindex="0" aria-controls="agency" rowspan="1" colspan="1" aria-label="Name: activate to sort column ascending" style="width: 89.792px;">Name</th><th class="sorting" tabindex="0" aria-controls="agency" rowspan="1" colspan="1" aria-label="Start Date: activate to sort column ascending" style="/* width: 55.1458px; */width: 11%;">Start Date</th><th class="sorting" tabindex="0" aria-controls="agency" rowspan="1" colspan="1" aria-label="Completion Date: activate to sort column ascending" style="/* width: 102.0104px; */width: 14%;">Completion Date</th><th width="30%" class="sorting" tabindex="0" aria-controls="agency" rowspan="1" colspan="1" aria-label="Budgeted Cost(in Cr.): activate to sort column ascending" style="/* width: 133.625px; */width: 25%;">Sanctioned Cost(in ₹)</th><th class="sorting" tabindex="0" aria-controls="agency" rowspan="1" colspan="1" aria-label="Payment Module: activate to sort column ascending" style="width: 50.6562px;">Payment Mode</th><th style="width: 43.9688px;" class="sorting" tabindex="0" aria-controls="agency" rowspan="1" colspan="1" aria-label="Action: activate to sort column ascending">Action</th></tr>
		</thead>
		<tbody id="ajax_list">
		<?php if (isset($projects) && !empty($projects)) {
		$i = 0;
		foreach ($projects as $project) { $i++;?>
		<tr class="user-dynamic-1 odd normProj" role="row">
		<td class="sorting_1"><?php echo $i; ?> </td>
		<td class=""><?php echo $project->project_title; ?></td>
		<td class=""><?=($project->project_start_date!='NA') ? date('d-m-Y', strtotime($project->project_start_date)) : 'NA'?></td>
		<td class=""><?=($project->project_completion_date!='NA') ? date('d-m-Y', strtotime($project->project_completion_date)) : 'NA'?></td>
		<td class=""><?=moneyFormatIndia($project->mantri_sanctioned_amount)?></td>
		<td class=""><?php if($project->payment_mode == 'tm'){ echo 'T&M'; } 
		if($project->payment_mode == 'milestone_based'){ echo 'Milestone based '; }
		if($project->payment_mode == 'other'){ echo 'Other'; }
		if($project->payment_mode == ''){ echo '-'; }?></td>
		
		<td class="">
		<ul class="list-inline">
		<li class="list-inline-item text-primary">
		<?php if($project->project_start_date!='NA'){ ?>
		<a href="<?php echo base_url('ProjectFund/manage_milestone/'.encrypt($project->project_id)); ?>"   title="Add/Edit Payment Milestone" style="position:relative"><i class="fa fa-edit color_green "></i> </a>
		<?php }else{ ?>
		<a title="Project Plan does not exist for this Project"> <i class="fas fa-ban pendingProPlan1"></i> </a>
		<?php } ?>
		</li>
		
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
		
		<?php $this->load->view('common/dashfooter');?>
		</div>
		<!-- end main content-->
		
		</div>
		</div>
		
		<!-- END layout-wrapper -->
		
		<!-- JAVASCRIPT -->
		<?php $this->load->view('common/dashfoot');?>
		<!-- <script src="<?=base_url('assets/public/js/tasklist.init.js');?>"></script> -->
		
		
		<script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
		<script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
		
		<!-- user privilege model -->
		
		
		<div id="user-privilege" class="modal fade" role="dialog">
		<div class="modal-dialog">
		
		<!-- Modal content-->
		<div class="modal-content">
		<div class="modal-header bg-primary">
		
		<h4 class="modal-title text-light">Assign Privilege</h4>
		<button type="button" class="close" data-dismiss="modal">&times;</button>
		</div>
		<form id="user_privilege_form">
		<div class="modal-body" id="Ajax_body">
		
		</div>
		<div class="modal-footer text-center">
		<button type="button" class="btn btn-primary text-center user_privilege_btn">Submit</button>
		</div>
		</form>
		</div>
		
		</div>
		</div>
		
		<!-- user privilege model -->
		
		
		
		
		
		<!-- Init js -->
		<script src="<?=base_url('assets/public/js/table-responsive.init.js');?>"></script>
		
		
		<script>
		$(".parentInput").change(function(){
		
		if(this.checked){
		console.log($(this).parents('fieldset').find('.children'));
		
		$(this).parents('fieldset').find('.children').attr('checked', 'checked');
		
		//Do stuff
		}else{
		$(this).parents('fieldset').find('.children').removeAttr('checked');
		
		}
		
		});
		
		
		$(".children").change(function(){
		if(this.checked){
		$(this).attr('checked', 'checked');
		}else{
		
		$(this).removeAttr('checked');
		
		}
		});
		</script>
		
		<script type="text/javascript">
		$(function(){
		$("#agency").dataTable({
		"pagingType": "simple_numbers",
		language: {
		searchPlaceholder: "Type keywords"
		},
		"dom": '<"row"<"pull-left col-md-6"f><"pull-right col-md-6"l>>t<"row"<"col-md-6"i><"col-md-6"p>>'
		});
		})
		// $(function(){
		//     $("#agency").dataTable();
		//   })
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
		$(document).on("click", ".pendingProPlan", function(){
			swal("", "Project Plan does not exist for this Project", "error");
		});
		
		$(document).on("click", "#search_user", function(){
		var agency_id = $('#agency_id option:selected').val();
		// alert(agency_id);
		var url = "<?=base_url('master/Users');?>";
		url = url + '?q=filter';
		
		if(agency_id == ''){
		$('#error_agency_id').html('Please select agency name');
		return false;
		}
		else{
		$('#error_agency_id').html('');
		}
		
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
		
		$(document).on("click", ".user_privilege_mdl", function(){
		var user_id = $(this).attr('user_id');
		var title = $(this).attr('title');
		$.ajax({
		type: 'POST',
		url: '<?=base_url('master/privialgeModal');?>',
		data:{user_id:user_id},
		success:function(res){ 
		//$("#loading").css("display", "none");
		$(".modal-title").html(title);
		$("#Ajax_body").html(res['_html']);
		}
		});
		
		}); 
		
		$(document).on("click", ".user_privilege_btn", function(){
		var privilege_count = $('.children:checked').length;
		//alert(privilege_count);
		if(privilege_count == ''){
		$('#error_user_privilage').html('Please select atleast one permission');
		return false;
		}
		else{
		$('#error_user_privilage').html('');
		}
		
		
		var form = $('#user_privilege_form')[0];
		var myFormData = new FormData(form);
		$.ajax({
		type: 'POST',
		url: '<?=base_url('master/assignUserPrivialge');?>',
		data: myFormData,
		cache: false,
		processData: false,
		contentType: false,
		async: true,
		success:function(response){ 
		var res = JSON.parse(response);
		if(res.status==1){
		swal(
		'',
		res.message,
		'success'
		)
		$('#user-privilege').modal('hide');
		// $('#activity_tr_'+activity_id).remove();
		//jQuery("#tab3-tab").trigger("click");
		}else{
		swal("",res.message);
		} 
		}
		});
		
		});
		
		</script>
		
		<script>
		$(function() {
		$("[name=agency_length]").removeClass('custom-select'); 
		});
		</script>
		<script type="text/javascript">
		$(document).ready(function(){
		$('[data-toggle="tooltip"]').tooltip();   
		});
		</script>
		
		</body>
		</html>																																									