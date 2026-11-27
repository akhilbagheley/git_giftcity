<!doctype html>
<html lang="en">

<head>
	<meta charset="utf-8" />
	<title>Update Activity Timeline</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php $this->load->view('common/dashhead'); ?>
</head>

<body>
	<?php $this->load->view('common/dashheader'); ?>

	<main>
		<div class="page-header-view py-2 mb-0">
			<div class="container-fluid">
				<div class="page-top-title page-header m-0">
					<h2>Update Activity Timeline</h2>
				</div>
			</div>
		</div>

		<div class="main-body-content py-3">
			<div class="container-fluid">
				<form action="" class="sm_inputs form-layout" id="add_tasks" enctype="multipart/form-data">
					<span id="err_global" class="text-danger"></span>
					<div class="treeview__levelfgfgf" data-level="A">
						<div class="row">
							<div class="col-md-4">
								<div class="form-group">
									<label for="" class="form-label">Activity Name</label>
									<input type="text" class="inner form-control task1 task-inp" task-id="1" name="task" value="<?php if (isset($activityDetail)) {
																																	echo @$activityDetail->activity_title;
																																} ?>" placeholder="Activity Name" readonly />
									<input type="hidden" class="taskId" id="edit_taskId" name="edit_taskId" value="<?php if (isset($activityDetail)) {
																														echo @$activityDetail->project_task_activity_id;
																													} ?>">
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="" class="form-label">Unit of Measurement</label>
									<input type="text" class="inner form-control " name="unit_of_measurement" id="unit_of_measurement" value="<?php if (isset($activityDetail)) {
																																					echo @$activityDetail->unit_of_measurement;
																																				} ?>" placeholder="unit of measurement" />
									<span class="text-danger unit_of_measurement" style="white-space: nowrap;font-size: 11px;top:5px;position: relative;"></span>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="" class="form-label">Target</label>
									<input type="text" class="inner form-control " id="target_value" name="target_value" value="<?php if (isset($activityDetail)) {
																																	echo @$activityDetail->target_value;
																																} ?>" placeholder="Target" />
									<span class="text-danger target_value" style="white-space: nowrap;font-size: 11px;top:5px;position: relative;"></span>
								</div>
							</div>
							<?php $isProjectPlanVerified = getProjectPlanApprovalStatus($activityDetail->project_id); ?>
							<div class="col-md-12 <?= ($isProjectPlanVerified == 1) ? 'projectPlanVerified' : '' ?>">
								<div class=" input-daterange input-group d-block" data-provide="datepicker" style="<?= ($isProjectPlanVerified == 1) ? 'pointer-events:none;' : '' ?>">
									<label for="" class="form-label">Activity Date</label>
									<div class="date-range-warapper">
										<div class="row">
											<div class="col-lg-4 col-md-6 col-sm-12">
												<div class="form-group">
													<div class="input-date-field">
														<i class="far fa-calendar-alt prefix1"></i>
														<input type="text" class="form-control taskStartDate1" placeholder="Start Date " name="taskStartDate" value="<?php if (isset($activityDetail)) {
																																											echo date('d-m-Y', strtotime(@$activityDetail->activity_start_date));
																																										} ?>" readonly />
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-6 col-sm-12">
												<div class="form-group">
													<div class="input-date-field">
														<i class="far fa-calendar-alt prefix2"></i><input type="text" class="form-control taskEndDate1" placeholder="End Date " name="taskEndDate" value="<?php if (isset($activityDetail)) {
																																																				echo date('d-m-Y', strtotime(@$activityDetail->activity_end_date));
																																																			} ?>" readonly />
													</div>
												</div>
											</div>
										</div>



									</div>
								</div>
							</div>


						</div>

						<span class="tsk-lbl-err tle1"></span>
					</div>
					<div class="form-group">
						<label for="" class="form-label">Remarks</label>
						<textarea class="form-control" id="task_edit_reason" name="task_edit_reason" rows="4" placeholder="Please enter remarks"></textarea>
						<span id="error_task_edit_reason" class="tsk-lbl-err tle0"></span>
					</div>
					<div class="form-group">
						<label for="" class="form-label">Document Upload</label>
						<div class="image-upload text-left uploadDocDropify">
							<!--<label for="task_edit_doc" >
															<img title="Click to upload document" src="<?= base_url(); ?>assets/public/images/UploadDoc.png" alt="" >
														</label>-->
							<input id="task_edit_doc" class="dropify" name="task_edit_doc" type="file" />
						</div>
						<!--<span class="ml-3" > Only .jpg, .png, .pdf, .docx and .xlsx <br></span>-->
						<span id="error_task_edit_doc" class="tsk-lbl-err"> </span>

					</div>
					<div class="btn-toolbar justify-content-center">
						<img id="load_icon" src="<?= base_url('assets/public/loading_icon.gif'); ?>" class="menu-icon">
						<a title="Click to update activity" class="btn btn-primary createTask" id="saveTasks">Update Activity</a>
					</div>
				</form>
			</div>
		</div>

	</main>



	<!-- Impacted data Modal -->
	<div id="impacteddata" class="modal fade " role="dialog">
		<div class="modal-dialog">
			<div class=" modal-content" id="imp_task_act_data" style="border: none;">

			</div>
		</div>
	</div>
	<!-- End Modal -->
	<?php $this->load->view('common/dashfooter'); ?>
	<!-- JAVASCRIPT -->
	<?php $this->load->view('common/dashfoot'); ?>

	<script>
		$(document).ready(function() {
			$('.dropify').dropify();
		});
		$("#saveProduct").show();
		$("#load_icon").hide();
		$("#load_icon_confirm").hide();

		function changeTrack(val) {

		}

		/** Show impacted Task or Activity on popup **/
		$(document).on("click", "#saveTasks", function() {
			var edit_taskId = $('#edit_taskId').val();
			var task1 = $('.task1').val();
			var unit_of_measurement = $('#unit_of_measurement').val();
			var target_value = $('#target_value').val();

			var taskStartDate1 = $('.taskStartDate1').val();
			var taskEndDate1 = $('.taskEndDate1').val();
			//alert(taskStartDate1);
			$("#err_global").html('');
			$(".tsk-lbl-err").html('');

			if (task1 == '') {
				$(".task1").focus();
				$(".tle1").html('Please enter activity name.');
				return false;
			} else {
				$('.tle1').html('');
			}


			if (unit_of_measurement == '') {
				$("#unit_of_measurement").focus();
				$(".unit_of_measurement").html('Please enter unit of measurement.');
				return false;
			} else {
				$('.unit_of_measurement').html('');
			}

			if (target_value == '') {
				$("#target_value").focus();
				$(".target_value").html('Please enter target value.');
				return false;
			} else {
				$('.target_value').html('');
			}

			if (taskStartDate1 == '') {
				$(".taskStartDate1").focus();
				$(".tle1").html('Please enter activity start date.');
				return false;
			} else {
				$('.tle1').html('');
			}
			if (taskEndDate1 == '') {
				$(".taskEndDate1").focus();
				$(".tle1").html('Please enter activity end date.');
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
			var form = $('#add_tasks')[0];
			var myFormData = new FormData(form);
			myFormData.append('action', 'update');
			$("#saveTasks").hide();
			$("#load_icon").show();
			$.ajax({
				type: "POST",
				url: '<?php echo base_url('taskactivity/impactedTaskOnlyByActId/'); ?>',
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

			var unit_of_measurement = $('#unit_of_measurement').val();
			var target_value = $('#target_value').val();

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


			if (unit_of_measurement == '') {
				$("#unit_of_measurement").focus();
				$(".unit_of_measurement").html('Please enter unit of measurement.');
				return false;
			} else {
				$('.unit_of_measurement').html('');
			}

			if (target_value == '') {
				$("#target_value").focus();
				$(".target_value").html('Please enter target value.');
				return false;
			} else {
				$('.target_value').html('');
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

			var msg = 'Timeline updated successfully.'
			var form = $('#add_tasks')[0];
			var myFormData = new FormData(form);
			myFormData.append('action', 'update');
			// $("#saveTasks").hide();
			// $("#load_icon").show();
			$("#change_confirm").hide();
			$("#load_icon_confirm").show();

			$.ajax({
				type: "POST",
				url: '<?php echo base_url('taskactivity/updateActivityTimeLine'); ?>',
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

</body>

</html>