<!doctype html>
<html lang="en">

<head>
	<meta charset="utf-8" />
	<title>Update Task</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php $this->load->view('common/dashhead'); ?>
</head>

<body>
	<?php $this->load->view('common/dashheader'); ?>
	<main>
		<div class="page-header-view py-2 mb-0">
			<div class="container-fluid">
				<div class="page-top-title page-header m-0">
					<h2>Update Task</h2>
				</div>
			</div>
		</div>

		<div class="main-body-content py-3">
			<div class="container-fluid">
				<form action="" class="sm_inputs form-layout" id="add_tasks" enctype="multipart/form-data">
					<span id="err_global" class="text-danger"></span>
					<div class="row">
						<div class="col-lg-6 col-md-6 col-sm-6 col-12">
							<span class="tsk-lbl-err tle1"></span>
							<div class="form-group">
								<label for="" class="form-label">Task Name <span class="text-danger">*</span></label>
								<input type="text" class="inner form-control task1 task-inp" task-id="1" name="task" value="<?php echo @$edit_task_title; ?>" placeholder="Task Name" />
								<input type="hidden" class="taskId" name="taskId" value="1">
								<input type="hidden" class="taskParent" name="taskParent" value="<?php echo @$edit_project_task_parent_id; ?>">
								<input type="hidden" class="taskId" id="edit_taskId" name="edit_taskId" value="<?php echo @$edit_project_task_id; ?>">
								<input type="hidden" class="taskParent" name="edit_taskParent" value="<?php echo @$edit_project_task_parent_id; ?>">
							</div>
						</div>
						<?php $isProjectPlanVerified = getProjectPlanApprovalStatus($edit_project_id); ?>
						<div class="col-lg-6 col-md-6 col-sm-6 col-12<?= ($isProjectPlanVerified == 1) ? 'projectPlanVerified' : '' ?>">
							<div class="form-group" style="<?= ($isProjectPlanVerified == 1) ? 'pointer-events:none;' : '' ?>">
								<label for="" class="form-label">Unit of Measurement <span class="text-danger">*</span></label>
								<input type="text" class="form-control " id="task_unit_of_measurement" placeholder="Unit of Measurement " name="task_unit_of_measurement" value="<?php echo @$edit_task_unit_of_measurement; ?>" />
							</div>
						</div>

						<div class="col-lg-6 col-md-6 col-sm-6 col-12 <?= ($isProjectPlanVerified == 1) ? 'projectPlanVerified' : '' ?>">
							<div class="form-group " style="<?= ($isProjectPlanVerified == 1) ? 'pointer-events:none;' : '' ?>">
								<label for="" class="form-label">Task Target <span class="text-danger">*</span></label>
								<input type="text" class="form-control " id="task_target" placeholder="Task Target " name="task_target" value="<?php echo @$edit_task_target; ?>" />
							</div>
						</div>

						<div class="col-lg-6 col-md-6 col-sm-6 col-12 <?= ($isProjectPlanVerified == 1) ? 'projectPlanVerified' : '' ?>">
							<div class="form-group input-daterange input-group d-block" style="<?= ($isProjectPlanVerified == 1) ? 'pointer-events:none;' : '' ?>" data-provide="datepicker">
								<label for="" class="form-label">Task Date <span class="text-danger">*</span></label>
								<div class="date-range-warapper">
									<div class="row">
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="input-date-field">
												<i class="far fa-calendar-alt prefix1"></i><input type="text" class="form-control taskStartDate1" placeholder="Start Date " name="taskStartDate" value="<?php echo @$edit_task_start_date; ?>" readonly />
											</div>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="input-date-field">
												<i class="far fa-calendar-alt prefix2"></i><input type="text" class="form-control taskEndDate1" placeholder="End Date " name="taskEndDate" value="<?php echo @$edit_task_end_date; ?>" readonly />
											</div>
										</div>
									</div>
								</div>

							</div>
						</div>
					</div>

					<div class="form-group remarksAdd">
						<label for="taskname" class="form-label">Remarks <span class="text-danger">*</span></label>
						<textarea class="form-control" id="task_edit_reason" name="task_edit_reason" rows="4" placeholder="Please enter remarks"></textarea>
						<span id="error_task_edit_reason" class="tsk-lbl-err tle0"></span>
					</div>

					<div class="form-group remarksAdd">
						<label for="taskname" class="form-label">Document Upload</label>
						<div class="image-upload text-left uploadDocDropify">
							<input id="task_edit_doc" class="dropify" name="task_edit_doc" type="file" />
						</div>
						<span id="error_task_edit_doc" class="tsk-lbl-err"> </span>
					</div>

					<div class="btn-toolbar justify-content-center">
						<img id="load_icon" src="<?= base_url('assets/public/loading_icon.gif'); ?>" class="menu-icon">
						<a class="btn btn-primary createTask" href="javascript:void(0);" title="Click to update task" id="saveTasks">Update Task</a>
					</div>
				</form>
			</div>
		</div>
	</main>
	<!-- Impacted data Modal -->
	<div id="impacteddata" class="modal fade " role="dialog">
		<div class="modal-dialog">
			<div class="modal-content" id="imp_task_act_data">

			</div>
		</div>
	</div>
	<!-- End Modal -->
	<!-- Begin page -->

	<?php $this->load->view('common/dashfooter'); ?>
	<?php $this->load->view('common/dashfoot'); ?>

	<script>
		$(document).ready(function() {
			$('.dropify').dropify();
		});

		$(".js-select2").select2({
			closeOnSelect: false,
			placeholder: "Select Floor",
			allowHtml: true,
			allowClear: true,
			tags: true // создает новые опции на лету
		});
		$(".service-select2").select2({
			closeOnSelect: false,
			placeholder: "Select Service",
			allowHtml: true,
			allowClear: true,
			tags: true // создает новые опции на лету
		});

		$(document).on('click', '.toogleFloors', function(e) {
			var closest = $(this).parent('.sub_task_floors').next().slideToggle();
			console.log(closest);
		})

		$(document).on('click', '.projectPlanVerified', function() {
			swal({
				title: 'Project Plan is Already Verified !',
				text: 'No changes Allowed. Please connect to PMU GT for any changes.',
				html: '',
				type: 'warning'
			})
		})
	</script>

	<script>
		$("#saveProduct").show();
		$("#load_icon").hide();
		$("#load_icon_confirm").hide();

		$(function() {
			var count = 1;
			var parent_id = '';
			var sameLevel = '';
			var subLevel = '';
			//  var sameLevel = '<li> <div class="treeview__level" data-level="A"> <span class="level-title"> <div class="row"> <div class="col-md-4"> <div class="form-group"> <label for="" class="form-label">Task Name</label> <input type="text" class="inner form-control task-inp" task-id="" name="task[]" placeholder="Task Name..."/> <input type="hidden" class="taskParent" name="taskParent[]"><input type="hidden" class="taskId" name="taskId[]" value="1"> </div> </div> <div class="col-md-8"> <div class="form-group input-daterange input-group" data-provide="datepicker"> <label for="" class="form-label">Task Date</label> <input type="text" class="form-control taskStartDate" placeholder="Start Date" name="taskStartDate[]" /> <input type="text" class="form-control taskEndDate" placeholder="End Date" name="taskEndDate[]" /> </div> </div> </div> </span> <div class="treeview__level-btns sub_task_floors"> <div class="btn btn-default btn-sm level-add" data-toggle="tooltip" title="Add Task"><span class="fa fa-plus"></span></div> <div class="btn btn-default btn-sm level-remove" data-toggle="tooltip" title="Delete Task"><span class="fa fa-trash text-danger"></span></div> <div class="abc"> <div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div> <div class="btn btn-default btn-sm level-sub"><span>Add Sub Level</span></div> </div> </div> <div class="tab-pane filter_floors_services" style="display: none;"> <div class="table-responsive"> <table class="table table-hover table_cust offers_table table-bordered" id="listCustomerTable"> <thead> <tr class="bg-grey"> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Ground Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> First Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Second Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Third Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Fourth Floor </div> </span> </th> </tr> </thead> <tbody> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> </tr> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> </tr> </tbody> </table> </div> </div> </div> <ul class="subtasks"> </ul> </li>';
			//   var subLevel = '<li> <div class="treeview__level" data-level="A"> <span class="level-title"> <div class="row"> <div class="col-md-4"> <div class="form-group"> <label for="" class="form-label">Task Name</label> <input type="text" class="inner form-control task-inp" task-id="" name="task[]" placeholder="Task Name..."/> <input type="hidden" class="taskParent" name="taskParent[]"><input type="hidden" class="taskId" name="taskId[]" value="1"> </div> </div> <div class="col-md-8"> <div class="form-group input-daterange input-group" data-provide="datepicker"> <label for="" class="form-label">Task Date</label> <input type="text" class="form-control taskStartDate" placeholder="Start Date" name="taskStartDate[]" /> <input type="text" class="form-control taskEndDate" placeholder="End Date" name="taskEndDate[]" /> </div> </div> </div> </span> <div class="treeview__level-btns sub_task_floors"> <div class="btn btn-default btn-sm level-add" data-toggle="tooltip" title="Add Task"><span class="fa fa-plus"></span></div> <div class="btn btn-default btn-sm level-remove" data-toggle="tooltip" title="Delete Task"><span class="fa fa-trash text-danger"></span></div> <div class="btn btn-default btn-sm toogleFloors" data-toggle="tooltip" title="Add Floors"><span class="fa fa-plus-square"> </span> </div> <div class="abc"> <div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div> <div class="btn btn-default btn-sm level-sub"><span>Add Sub Level</span></div> </div> </div> <div class="tab-pane filter_floors_services" style="display: none;"> <div class="table-responsive"> <table class="table table-hover table_cust offers_table table-bordered" id="listCustomerTable"> <thead> <tr class="bg-grey"> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Ground Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> First Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Second Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Third Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Fourth Floor </div> </span> </th> </tr> </thead> <tbody> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> </tr> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> </tr> </tbody> </table> </div> </div> </div> <ul class="subtasks"> </ul> </li>';
			let treeview = {
				resetBtnToggle: function() {
					$(".js-treeview")
						.find(".level-add")
						.find("span")
						.removeClass()
						.addClass("fa fa-plus");
					$(".js-treeview")
						.find(".level-add")
						.siblings()
						.removeClass("in");
				},
				addSameLevel: function(target) {
					let ulElm = target.closest("ul");
					let sameLevelCodeASCII = target
						.closest("[data-level]")
						.attr("data-level")
						.charCodeAt(0);
					//ulElm.append(sameLevel);
					ulElm
						.children("li:last-child")
						.find("[data-level]")
						.attr("data-level", String.fromCharCode(sameLevelCodeASCII));
					var level = target.closest("[data-level]").attr("data-level");

					if (level == "A") {
						count = count + 1;
						var parent_id = target.closest(".treeview__level").find('.taskParent').val();
						var sameLevel = '<li> <div class="treeview__level" data-level="A"> <span class="level-title"> <div class="row"> <div class="col-md-4"> <div class="form-group"> <label for="" class="form-label">Task Name</label> <input type="text" class="inner form-control task-inp" task-id="' + count + '" name="task[]" placeholder="Task Name"/><input type="hidden" class="taskId" name="taskId[]" value="' + count + '"> <input type="hidden" class="taskParent" name="taskParent[]" value="' + parent_id + '"> </div> </div> <div class="col-md-8"> <div class="form-group input-daterange input-group" data-provide="datepicker"> <label for="" class="form-label">Task Date</label> <input type="text" class="form-control taskStartDate" placeholder="Start Date" name="taskStartDate[]" readonly /> <input type="text" class="form-control taskEndDate" placeholder="End Date" name="taskEndDate[]" readonly /> </div> </div> </div> </span> <div class="treeview__level-btns sub_task_floors"> <div class="btn btn-default btn-sm level-add"  title="Add Task"><span class="fa fa-plus"></span></div> <div class="btn btn-default btn-sm level-remove" title="Delete Task"><span class="fa fa-trash text-danger"></span></div> <div class="abc"> <div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div> </div> </div> <span class="tsk-lbl-err tle' + count + '"></span> <div class="tab-pane filter_floors_services" style="display: none;"> <div class="table-responsive"> <table class="table table-hover table_cust offers_table table-bordered" id="listCustomerTable"> <thead> <tr class="bg-grey"> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Ground Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> First Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Second Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Third Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Fourth Floor </div> </span> </th> </tr> </thead> <tbody> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> </tr> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> </tr> </tbody> </table> </div> </div> </div> <ul class="subtasks"> </ul> </li>';
						ulElm.append(sameLevel);
					} else {
						count = count + 1;
						// var parent_id = target.closest(".treeview__level").find('.task-inp').attr('task-id');
						var parent_id = target.closest(".treeview__level").find('.taskParent').val();
						//var parent_id = target.closest(".treeview__level").find('.taskId').val();
						var subLevel = '<li> <div class="treeview__level" data-level="A"> <span class="level-title"> <div class="row"> <div class="col-md-4"> <div class="form-group"> <label for="" class="form-label">Task Name</label> <input type="text" class="inner form-control task-inp" task-id="' + count + '" name="task[]" placeholder="Task Name"/><input type="hidden" class="taskId" name="taskId[]" value="' + count + '"> <input type="hidden" class="taskParent" name="taskParent[]" value="' + parent_id + '"> </div> </div> <div class="col-md-8"> <div class="form-group input-daterange input-group" data-provide="datepicker"> <label for="" class="form-label">Task Date</label> <input type="text" class="form-control taskStartDate" placeholder="Start Date" name="taskStartDate[]" readonly /> <input type="text" class="form-control taskEndDate" placeholder="End Date" name="taskEndDate[]" readonly /> </div> </div> </div> </span> <div class="treeview__level-btns sub_task_floors"> <div class="btn btn-default btn-sm level-add" title="Add Task"><span class="fa fa-plus"></span></div> <div class="btn btn-default btn-sm level-remove" title="Delete Task"><span class="fa fa-trash text-danger"></span></div> <span style="display:none;"><div class="btn btn-default btn-sm toogleFloors" title="Add Floors"><span class="fa fa-plus-square"> </span> </div></span> <div class="abc"> <div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div> </div> </div><span class="tsk-lbl-err tle' + count + '"></span> <div class="tab-pane filter_floors_services" style="display: none;"> <div class="table-responsive"> <table class="table table-hover table_cust offers_table table-bordered" id="listCustomerTable"> <thead> <tr class="bg-grey"> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Ground Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> First Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Second Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Third Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Fourth Floor </div> </span> </th> </tr> </thead> <tbody> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> </tr> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> </tr> </tbody> </table> </div> </div> </div> <ul class="subtasks"> </ul> </li>';
						ulElm.append(subLevel);
					}
				},
				addSubLevel: function(target) {

					let liElm = target.closest("li");
					let nextLevelCodeASCII = liElm.find("[data-level]").attr("data-level").charCodeAt(0) + 1;
					//console.log('ttt='+nextLevelCodeASCII);
					count = count + 1;
					var parent_id = target.closest(".treeview__level").find('.task-inp').attr('task-id');
					//parent_id = nextLevelCodeASCII
					var subLevel = '<li> <div class="treeview__level" data-level="A"> <span class="level-title"> <div class="row"> <div class="col-md-4"> <div class="form-group"> <label for="" class="form-label">Task Name</label> <input type="text" class="inner form-control task-inp" task-id="' + count + '" name="task[]" placeholder="Task Name"/> <input type="hidden" class="taskId" name="taskId[]" value="' + count + '"> <input type="hidden" class="taskParent" name="taskParent[]" value="' + parent_id + '"> </div> </div> <div class="col-md-8"> <div class="form-group input-daterange input-group" data-provide="datepicker"> <label for="" class="form-label">Task Date</label> <input type="text" class="form-control taskStartDate" placeholder="Start Date" name="taskStartDate[]" readonly /> <input type="text" class="form-control taskEndDate" placeholder="End Date" name="taskEndDate[]" readonly /> </div> </div> </div> </span> <div class="treeview__level-btns sub_task_floors"> <div class="btn btn-default btn-sm level-add"  title="Add Task"><span class="fa fa-plus"></span></div> <div class="btn btn-default btn-sm level-remove"  title="Delete Task"><span class="fa fa-trash text-danger"></span></div> <span style="display:none;"><div class="btn btn-default btn-sm toogleFloors" title="Add Floors"><span class="fa fa-plus-square"> </span> </div></span> <div class="abc"> <div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div> <div class="btn btn-default btn-sm level-sub"><span>Add Sub Level</span></div> </div> </div><span class="tsk-lbl-err tle' + count + '"></span> <div class="tab-pane filter_floors_services" style="display: none;"> <div class="table-responsive"> <table class="table table-hover table_cust offers_table table-bordered" id="listCustomerTable"> <thead> <tr class="bg-grey"> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Ground Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> First Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Second Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Third Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Fourth Floor </div> </span> </th> </tr> </thead> <tbody> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> </tr> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> </tr> </tbody> </table> </div> </div> </div> <ul class="subtasks"> </ul> </li>';

					liElm.children("ul").append(subLevel);
					liElm.children("ul").find("[data-level]")
						.attr("data-level", String.fromCharCode(nextLevelCodeASCII));
				},
				removeLevel: function(target) {
					target.closest("li").remove();

				}
			};

			// Treeview Functions
			var i = 0;
			$(".js-treeview").on("click", ".level-add", function() {
				i++;
				$('.filter_floors_services').addClass('filter_floors_services' + i);
				$(this).find("span").toggleClass("fa-plus").toggleClass("fa-times text-danger");
				$(this).parent('.treeview__level-btns').find('.abc').toggleClass("in");
			});




			// Add same level
			$(".js-treeview").on("click", ".level-same", function() {
				treeview.addSameLevel($(this));
				treeview.resetBtnToggle();
			});

			// Add sub level
			$(".js-treeview").on("click", ".level-sub", function() {
				treeview.addSubLevel($(this));
				treeview.resetBtnToggle();
				var ele = $(this).parents('.sub_task_floors').find('.toogleFloors').css('display', 'none');
				$(this).parents('.sub_task_floors').parent().find('.filter_floors_services').css('display', 'none');
				console.log(ele)
			});
			// Remove Level
			$(".js-treeview").on("click", ".level-remove", function() {

				var pElement = $(this).parents('.subtasks').parent().find('.treeview__level:first').find('.toogleFloors ').css('display', 'inline');
				//console.log(pElement);
				treeview.removeLevel($(this));

			});
		});



		function changeTrack(val) {

		}

		/** Show impacted Task or Activity on popup **/
		$(document).on("click", "#saveTasks", function() {
			var edit_taskId = $('#edit_taskId').val();
			var edit_taskParent = $('#edit_taskParent').val();
			var task1 = $('.task1').val();
			var task_unit_of_measurement = $('#task_unit_of_measurement').val();
			var task_target = $('#task_target').val();
			var taskStartDate1 = $('.taskStartDate1').val();
			var taskEndDate1 = $('.taskEndDate1').val();
			//alert(taskStartDate1);
			$("#err_global").html('');
			$(".tsk-lbl-err").html('');

			if (task1 == '') {
				$(".task1").focus();
				$(".tle1").html('Please enter task name.');
				return false;
			} else {
				$('.tle1').html('');
			}
			if (task_unit_of_measurement == '') {
				$("#task_unit_of_measurement").focus();
				$(".tle1").html('Please enter Unit of Measurement.');
				return false;
			} else {
				$('.tle1').html('');
			}
			if (task_target == '') {
				$("#task_target").focus();
				$(".tle1").html('Please enter task target.');
				return false;
			} else {
				$('.tle1').html('');
			}
			if (taskStartDate1 == '') {
				$(".taskStartDate1").focus();
				$(".tle1").html('Please enter task start date.');
				return false;
			} else {
				$('.tle1').html('');
			}
			if (taskEndDate1 == '') {
				$(".taskEndDate1").focus();
				$(".tle1").html('Please enter task end date.');
				return false;
			} else {
				$('.tle1').html('');
			}


			var task_edit_reason = $('#task_edit_reason').val();
			var task_edit_doc = $('input[name=task_edit_doc]').val();
			var extcat_task_edit_doc = task_edit_doc.split('.').pop();

			if (task_edit_reason == '') {
				$("#task_edit_reason").focus();
				$("#error_task_edit_reason").html('Please enter remarks.');
				return false;
			} else {
				$("#error_task_edit_reason").html('');
			}

			if (task_edit_doc != '') {
				var image_size = parseFloat($("#task_edit_doc")[0].files[0].size / 1024).toFixed(2);
				if (image_size > 5120) {
					$('#error_task_edit_doc').html('Please attach document below 5 MB');
					return false;
				} else {
					$('#error_task_edit_doc').html('');
				}
				if ($.inArray(extcat_task_edit_doc, ['pdf', 'png', 'PNG', 'jpg', 'JPG', 'jpeg', 'JPEG', 'doc', 'DOC', 'docx', 'DOCX']) == -1) {
					$('#error_task_edit_doc').html('Please attach document in  jpeg, png, pdf, docx and xlsx format only');
					return false;
				} else {
					$('#error_task_edit_doc').html('');
				}
			}

			//return false;

			var msg = 'Task updated successfully.'
			var form = $('#add_tasks')[0];
			var myFormData = new FormData(form);
			myFormData.append('action', 'update');
			$("#saveTasks").hide();
			$("#load_icon").show();
			$.ajax({
				type: "POST",
				url: '<?php echo base_url('taskactivity/impactedTaskActivityData/'); ?>',
				data: myFormData,
				cache: false,
				processData: false,
				contentType: false,
				async: true,
				success: function(response) {
					$("#impacteddata").modal('show');
					$('#impacteddata').modal({
						backdrop: 'static',
						keyboard: false
					});
					$("#imp_task_act_data").html(response['_html']);
					$("#saveTasks").show();
					$("#load_icon").hide();
				},
				error: function(response) {
					$("#saveTasks").show();
					$("#load_icon").hide();
					console.log(response);
				}

			});

		});


		$(document).on("click", "#change_cancel", function() {
			$("#impacteddata").modal('hide');
			//$('#impacteddata').modal({backdrop: 'static', keyboard: true});
		});


		/* ==================Add Bulk Task here =============================  */
		$(document).on("click", "#change_confirm", function() {
			var edit_taskId = $('#edit_taskId').val();
			var edit_taskParent = $('#edit_taskParent').val();
			var task1 = $('.task1').val();
			var taskStartDate1 = $('.taskStartDate1').val();
			var taskEndDate1 = $('.taskEndDate1').val();
			//alert(taskStartDate1);
			$("#err_global").html('');
			$(".tsk-lbl-err").html('');
			if (task1 == '') {
				$(".task1").focus();
				$(".tle1").html('Please enter task name.');
				return false;
			} else {
				$('.tle1').html('');
			}
			if (taskStartDate1 == '') {
				$(".taskStartDate1").focus();
				$(".tle1").html('Please enter task start date.');
				return false;
			} else {
				$('.tle1').html('');
			}
			if (taskEndDate1 == '') {
				$(".taskEndDate1").focus();
				$(".tle1").html('Please enter task end date.');
				return false;
			} else {
				$('.tle1').html('');
			}


			var task_edit_reason = $('#task_edit_reason').val();
			var task_edit_doc = $('input[name=task_edit_doc]').val();
			var extcat_task_edit_doc = task_edit_doc.split('.').pop();

			/* if(task_edit_reason == ''){
			$("#task_edit_reason").focus();
			$("#error_task_edit_reason").html('Please enter remarks.');
			return false;
			}
			else{
			$("#error_task_edit_reason").html('');
			} */

			if (task_edit_doc != '') {
				var image_size = parseFloat($("#task_edit_doc")[0].files[0].size / 1024).toFixed(2);
				if (image_size > 5120) {
					$('#error_task_edit_doc').html('Please attach document below 5 MB');
					return false;
				} else {
					$('#error_task_edit_doc').html('');
				}
				if ($.inArray(extcat_task_edit_doc, ['pdf', 'png', 'PNG', 'jpg', 'JPG', 'jpeg', 'JPEG', 'doc', 'DOC', 'docx', 'DOCX']) == -1) {
					$('#error_task_edit_doc').html('Please attach document in  jpeg, png, pdf, docx and xlsx format only');
					return false;
				} else {
					$('#error_task_edit_doc').html('');
				}
			}

			//return false;

			var msg = 'Task updated successfully.'
			var form = $('#add_tasks')[0];
			var myFormData = new FormData(form);
			myFormData.append('action', 'update');
			// $("#saveTasks").hide();
			// $("#load_icon").show();
			$("#change_confirm").hide();
			$("#load_icon_confirm").show();

			$.ajax({
				type: "POST",
				url: '<?php echo base_url('taskactivity/update_bulk_task_new'); ?>',
				data: myFormData,
				cache: false,
				processData: false,
				contentType: false,
				async: true,
				success: function(response) {
					var res = JSON.parse(response);
					console.log(res.row_no);
					msg = res.message;
					if (res.error == 0) {
						swal({
							title: msg,
							html: '',
							confirmButtonColor: "#0f9200",
							type: 'success'
						}).then((result) => {
							if (result.value) {
								$("#impacteddata").modal('hide');
								//window.location.href = "<?php echo base_url('taskactivity/add_task_view/'); ?>";
							}
						})
					} else {
						//alert('Network Issue');
						// $("#saveTasks").show();
						// $("#load_icon").hide();	
						$("#change_confirm").show();
						$("#load_icon_confirm").hide();
						$(".tle" + res.row_no).focus();
						$(".tle" + res.row_no).html(res.message);
					}
					// $("#saveTasks").show();
					// $("#load_icon").hide();	
					$("#change_confirm").show();
					$("#load_icon_confirm").hide();

				},
				error: function(response) {
					console.log(response);
				}
			});

		});
	</script>
	<script>
		$('th:nth-child(1) input').on('change', function() {
			$('td:nth-child(1) input').trigger('click');
		});
		$('th:nth-child(2) input').on('change', function() {
			$('td:nth-child(2) input').trigger('click');
		});
		$('th:nth-child(3) input').on('change', function() {
			$('td:nth-child(3) input').trigger('click');
		});
		$('th:nth-child(4) input').on('change', function() {
			$('td:nth-child(4) input').trigger('click');
		});
		$('th:nth-child(5) input').on('change', function() {
			$('td:nth-child(5) input').trigger('click');
		});
	</script>
	<script>
		$('#task_edit_doc').change(function() {
			var file = $('#task_edit_doc')[0].files[0].name;
			$('#File_Name_Upload').text(file);
		});
		$(document).ready(function() {

			$(".dropify-message .file-icon p").text("Click to upload file!");

		});
	</script>


</body>

</html>