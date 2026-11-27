<!doctype html>
<html lang="en">

<head>
	<meta charset="utf-8" />
	<title>Minutes & Orders  | Ujjain Simhasth 2028</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php $this->load->view('common/dashhead'); ?>
	<link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
	<!-- DataTables CSS -->
<!-- DataTables CSS -->
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
</head>

<body class="mom-page">
	<?php $this->load->view('common/dashheader'); ?>
	<main>
		<div class="page-header-view py-2 mb-3">
			<div class="container-fluid">
				<div class="page-top-title page-header m-0">
					<h2>Minutes & Orders </h2>
					<div class="btn-toolbar">						
						<?php if ($login_user_privilege && $login_user_privilege->add_mom == 1) { ?>
						<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addMomModal"><i class="fas fa-file-upload"></i>Add </button>
						<?php }?>
					</div>
				</div>
			</div>
		</div> 
		<div class="container-fluid">
			<div class="main-body-content">
				<div class="card shadow-none rounded-4 simastha-card">
					<div class="card-body p-2">
						<div class="accordion filter-accordian dark-accordian-title" id="accordionSidebarCount">
							<a class="accordian-btn collapsed" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCount"
								aria-expanded="false" aria-controls="collapseFilterCount">
								<i class="fas fa-search"></i>
								<span><?= $this->lang->line('search_button') ?></span>
							</a>
							<div id="collapseFilterCount" class="collapse" aria-labelledby="headingFilterCount"
								data-parent="#accordionSidebarCount">
								<div class="filter-accordian-content">
									<div class="form-layout form-group-label">
										<div class="row">

										   <div class="col-lg-3 col-sm-4 col-12">
												<div class="form-group">
													<label for="">Category</label>
													<div class="single-select">
														<select name="category_type_search" id="category_type_search" class="form-control">
																<option value="" disabled selected>Category Type</option>
																  <?php foreach ($CategoryType as $CategoryTypeVal) { ?>
																		<option value="<?= $CategoryTypeVal->id; ?>"><?= $CategoryTypeVal->name; ?></option>
																	<?php } ?>
														</select>
													</div>
												</div>
											</div>
											<div class="col-lg-3 col-sm-4 col-12">
												<div class="form-group">
													<label for="">Type</label>
													<div class="single-select">
														<select name="meetingTypeDropdown" id="meetingTypeDropdown" class="form-control">
																<option value="" disabled selected><?= $this->lang->line('meeting_type') ?></option>
																	<?php foreach ($meetingType as $meetingData) { ?>
																		<option value="<?= $meetingData->id; ?>"><?= $meetingData->meeting_type_name; ?></option>
																	<?php } ?>
														</select>
													</div>
												</div>
											</div>
											<!-- ./col -->
											<div class="col-lg-3 col-sm-4 col-12">
												<div class="form-group">
													<label for="meetingDate">Date</label>
													<div class="datepicker-field">
														<input type="text" placeholder="Select date" class="form-control" id="meetingDate" placeholder="<?= $this->lang->line('meeting_date') ?>" />
														<span class="datepicker-icon" data-target="#meetingDate">
															<i class="far fa-calendar"></i>
														</span>
													</div>
												</div>
											</div>
											<!-- ./col -->
											
											<div class="col-lg-3 col-sm-4 col-12  ">
												<div class="form-group">
													<label for=""><?= $this->lang->line('meeting_subject') ?></label>
													<input type="text" class="form-control" placeholder="<?= $this->lang->line('meeting_subject') ?>" />
												</div>
											</div>
											<!-- ./col -->
										</div>
										<div class="btn-toolbar justify-content-end">
											<button type="button" class="btn btn-primary" id="searchBtn"><?= $this->lang->line('search_button') ?></button>
											<button type="button" class="btn btn-secondary" id="clearBtn"><?= $this->lang->line('clear_button') ?></button>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- ./MoM Filter -->

				<!-- ./Count Summary -->
				  <div class="row text-center">
						<?php 
						$colors = ['primary','success','danger','warning']; // 4 alag alag colors
						$i = 0;
						foreach($summaryCount as $cat): 
						?>
							<div class="col-md-3">
								<a href="javascript:;" class="text-decoration-none summaryCountClick" data-category_id="<?= $cat['category_id'] ?>">
									<div class="card text-white bg-<?= $colors[$i % count($colors)] ?> mb-3 shadow">
										<div class="card-body">
											<h5 class="card-title text-white"><?= $cat['category_name'] ?></h5>
											<h2 class="card-text text-white"><?= $cat['total_meetings'] ?></h2>
										</div>
									</div>
						      </a>
							</div>
						<?php 
							$i++; 
						endforeach; 
						?>

					</div>


				<div class="card custom-card simhasth-c">
					<div class="card-header p-2">
						<h2 class="card-title"><?= $this->lang->line('mom_list') ?></h2>
					</div>
					<div class="card-body p-2">
						<div class="table-responsive table-grid-view mobile-table-view">


							<table class="table" id="meetingTable">
								<thead class="header-dark">
									<tr>
										<th><?= $this->lang->line('s_no') ?></th>
										<th>Category </th>
										<th>Type</th>
										<th>Subject</th>
										<th>Date</th>
										<th>Document</th>
										<!-- <th>Remark</th> -->
										<th><?= $this->lang->line('action') ?></th>
									</tr>
								</thead>
								<tbody id="resultsTableBody">
									<?php
									$count = 1;
									if (isset($meetingList) && !empty($meetingList)) {
										foreach ($meetingList as $meetingListData) {
											
									?>
											<tr>
												<td data-title="<?= $this->lang->line('s_no') ?>"><?= $count;?></td>
												<td data-title="Category">

												<?php
													$categories = [
														1 => 'Minutes of Meeting',
														2 => 'Letters',
														3 => 'Advisories',
														4 => 'Attendance'
													];

													echo $categories[$meetingListData['category_type']] ?? '-';
													?>

												</td>
												<td data-title="Type"><?= $meetingListData['meeting_type_name'] ?></td>
												<td data-title="Subject"><?= $meetingListData['subject'] ?></td>
												<td data-title="Date" data-order="<?= $meetingListData['meeting_date']?>"><?= date('d-M-Y', strtotime($meetingListData['meeting_date'])); ?></td>
												<td data-title="Document">
													<div class="pdf-btn-view">
														<?php if (!empty($meetingListData['document'])) { ?>
															<a href="<?php echo base_url('uploads/rod/' . $meetingListData['document']); ?>" target="_blank" title="Click here to view PDF"><i class="far fa-file-pdf"></i> View Document</a>

														<?php } ?>
													</div>

												</td>
												<!-- <td><//?= $meetingListData['remark']?> </td> -->
												<td data-title="<?= $this->lang->line('action') ?>">
												   <div class="act-edit-btn pdf-btn-view">
														<?php if ($login_user_privilege && $login_user_privilege->edit_mom == 1) { ?>
														<a href="javascript:void(0)" class="editMomBtn text-success"
															data-meeting_id="<?= $meetingListData['id']; ?>"
															data-category_type="<?= $meetingListData['category_type']; ?>"
															data-meeting_type="<?= $meetingListData['meeting_type']; ?>"
															data-meeting_date="<?= $meetingListData['meeting_date']; ?>"
															data-subject="<?= $meetingListData['subject']; ?>"
															data-remark="<?= $meetingListData['remark']; ?>"
															data-document_url="<?php echo base_url('uploads/rod/' . $meetingListData['document']); ?>">

															<i class="fa fa-edit"></i> Edit
														</a>
														<?php }?>
														<?php if ($login_user_privilege && $login_user_privilege->delete_mom == 1) { ?>
														 <a href="javascript:void(0)" class="deleteMeeting" onclick="deleteMeeting(<?php echo $meetingListData['id']; ?>)" data-backdrop="static"
													 data-keyboard="false" title="Delete Mom Type"><i class="fa fa-trash color_red"></i> </a>
														<?php }?>
													</div>
												</td>
											</tr>
									<?php $count++;
										}
									} ?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>
	<!-- Modal -->
	<div class="modal simastha-modal fade" id="addMomModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="addMomModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="addMomModalLabel"><?= $this->lang->line('upload_mom') ?></h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					 
					<form class="form-layout form-group-label" method="post" id="addMomForm" enctype="multipart/form-data" >
						<div class="row">

						    <div class="col-lg-4 col-sm-4 col-12  ">
								<div class="form-group">
									<label for="category_type">Category Type<sup class="text-danger">*</sup></label>
									<select name="category_type" id="category_type" class="form-control" required>
										 <option value="">Select Category</option>
										   <?php foreach ($CategoryType as $CategoryTypeData) { ?>
											<option value="<?= $CategoryTypeData->id; ?>"><?= $CategoryTypeData->name; ?></option>
										<?php } ?>
										
										<!-- Add more types as needed -->	
									</select>
								</div>
							</div>
							<!-- ./col -->
							<div class="col-lg-4 col-sm-4 col-12  ">
								<div class="form-group">
									<label for="meeting_type">Type<sup class="text-danger">*</sup></label>
									<select name="meeting_type" id="meeting_type" class="form-control" required>
										<option value="" disabled selected>Select Type</option>
										<?php foreach ($meetingType as $meetingData) { ?>
											<option value="<?= $meetingData->id; ?>"><?= $meetingData->meeting_type_name; ?></option>
										<?php } ?>
										<!-- Add more types as needed -->
									</select>
								</div>
							</div>
							<!-- ./col -->
							<div class="col-lg-4 col-sm-4 col-12  ">
								<div class="form-group">
									<label for="meetingDate">Date<sup class="text-danger">*</sup></label>
									<input type="date" name="meeting_date" class="form-control" required>
									<input type="hidden" name="id" id="meeting_id" value="">
									<input type="hidden" name="operation" id="operation" value="add">
									<!-- <div class="datepicker-field">
										<input type="text" placeholder="Select date" class="form-control" id="AddmeetingDate" placeholder="" />
										<span class="datepicker-icon" data-target="#AddmeetingDate">
											<i class="far fa-calendar"></i>
										</span>
									</div> -->
								</div>
							</div>
							<!-- ./col -->
						
							<!-- ./col -->
							<div class="col-lg-4 col-sm-4 col-12  ">
								<div class="form-group">
									<label for="">Upload Document<sup class="text-danger">*</sup></label> 
									<input type="file" class="form-control" name="document" placeholder="Upload Only PDF File" required accept=".pdf" />
									<small class="field-msg text-danger">Only PDF files are allowed. Maximum file size: 20 MB.</small>
								</div>
							</div>
							<!-- ./col -->
							<div class="col-lg-8 col-sm-8 col-12  ">
								<div class="form-group">
									<label for="">Subject<sup class="text-danger">*</sup></label>
									<input name="subject" class="form-control"  placeholder="Enter Subject" required/> 
								</div>
							</div>
							<!-- ./col -->
							<div class="col-lg-12 col-sm-12 col-12  ">
								<div class="form-group">
									<label for=""><?= $this->lang->line('remark_if_any') ?></label>
									<textarea  name="remark" id="" rows="3" cols="3" class="form-control" placeholder="Enter Remark here..."></textarea>
								</div>
							</div>
							<!-- ./col -->

						</div>
						<div class="btn-toolbar justify-content-end">
							<button type="button" class="btn btn-primary" id="saveMomBtn"><?= $this->lang->line('submit') ?></button>
							<button type="button" class="btn btn-secondary"><?= $this->lang->line('clear_button') ?></button>
						</div>
					</form>
				</div>

			</div>
		</div>
	</div>

	<?php $this->load->view('common/dashfooter'); ?>
	<!-- JAVASCRIPT -->
	<?php $this->load->view('common/dashfoot'); ?>
	<script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
	<!-- DataTables JS -->
	<script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
	<script src="<?= base_url('new_assets/js/jquery.validate.min.js'); ?>"></script>

  <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
  <script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
  <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>


	<script type="text/javascript">

       $(document).on("click", ".summaryCountClick", function() {
			var catId = $(this).data("category_id"); // category_id nikal lo

			// Select box me value set karo
			$("#category_type_search").val(catId).trigger("change");

			// Search button ko click trigger karo
			$("#searchBtn").trigger("click");
		});



		$(document).ready(function() {
			$('#category_type').on('change', function(){
            var categoryId = $(this).val(); // 1, 2, 3

        // Clear current options
        $('#meeting_type').html('<option value="" disabled selected>Loading...</option>');

        $.ajax({
            url: "<?= base_url('mom/getMeetingTypeByCategory') ?>",
            type: "POST",
            data: {category_type: categoryId},
            dataType: 'json',
            success: function(response){
                var options = '<option value="" disabled selected>Select Meeting Type</option>';
                if(response.length > 0){
                    $.each(response, function(index, item){
                        options += '<option value="'+item.id+'">'+item.meeting_type_name+'</option>';
                    });
                } else {
                    options += '<option value="">No Meeting Types</option>';
                }
                $('#meeting_type').html(options);
            }
        });
    });
			
			$('#addMomForm').validate({
				  rules: {
					meeting_type: {
					  required: true
					},
					meeting_date: {
					  required: true,
					  date: true
					},
					category_type: {
					  required: true,
					  date: true
					},
					 document: {
						  required: {
							depends: function() {
							  return $('#operation').val() === 'add';
							}
						  },
						  
						},
					subject: {
					  required: true
					}
				  },
				
				  submitHandler: function(form) {
					// Trigger AJAX submit here
					const frm = $('#addMomForm')[0];
					const formData = new FormData(frm);
					loader(1);
					$.ajax({
					  url: '<?php echo base_url("mom/addEditMom"); ?>',
					  type: 'POST',
					  data: formData,
					  processData: false,
					  contentType: false,
					  success: function(response) {
						loader(0);
						const res = JSON.parse(response);
						swal('', res.message, res.status == 1 ? 'success' : 'warning');
						if (res.status == 1) setTimeout(() => location.reload(), 2000);
					  },
					  error: function() { loader(0); }
					});
				  },
				  errorClass: 'text-danger',
				  errorElement: 'small',
				  highlight: function(el) { $(el).addClass('is-invalid'); },
				  unhighlight: function(el) { $(el).removeClass('is-invalid'); }
				});

				// Use the button to trigger validation + AJAX
				$('#saveMomBtn').on('click', function() {
				  $('#addMomForm').submit();
				});

			
			
			
             $(document).on("click", ".editMomBtn", function() {
				// Pre-fill the form
				$('#meeting_id').val($(this).data('meeting_id'));
				$('#category_type').val($(this).data('category_type'));
				$('#meeting_type').val($(this).data('meeting_type'));
				$('input[name=meeting_date]').val($(this).data('meeting_date'));
				$('input[name=subject]').val($(this).data('subject'));
				$('textarea[name=remark]').val($(this).data('remark'));

				// Set mode to edit
				$('#operation').val('edit');
				$('#addMomModal .modal-title').text('Edit MoM');
				$('#addMomModal').modal('show');
			});

			$(document).on("click", "[data-target='#addMomModal']", function() {
				$('#addMomForm')[0].reset();
				$('#meeting_id').val('');
				$('#operation').val('add');
				$('#addMomModal .modal-title').text('Add MoM');
			});

		});
	</script>
	<script type="text/javascript">
		$(document).ready(function() {
			
			 $('#searchBtn').on('click', function(){	
				const data = {
				  category_type: $('#category_type_search').val(),
				  meetingType: $('#meetingTypeDropdown').val(),
				  meetingDate: $('#meetingDate').val(),
				  subject: $('#meetingSubject').val()
				};
				$.ajax({
				  url: '<?= base_url("mom/filterMeetingData") ?>',
				  method: 'POST',
				  data: data,
				  beforeSend: () =>  loader(1),
				  success: function(html) {
						$('.meetingTable').DataTable().destroy();
						// Replace the tbody content only (not the entire table)						
	                     $('#resultsTableBody').html(html);
						// Reinitialize DataTable with default settings
						$('.meetingTable').DataTable();
					},
				  complete: () =>  loader(0),
				  error: () => alert('Search failed. Try again.')
				});
			  });

			  $('#clearBtn').on('click', function(){
				$('select, input').val('');
				$('#searchBtn').click();
			  });
			
			// datatable
			 $('#meetingTable').DataTable({
				pageLength: 10,
				lengthChange: true,
				searching: true,
				ordering: true,
				info: true,
				autoWidth: false,
				responsive: true,
				dom: 'Bfrtip',   // 👈 यह buttons दिखाने के लिए जरूरी है
				buttons: [
					{
						extend: 'excelHtml5',
						text: 'Export Excel',
						title: 'Meetings_Report'
					}
				],
				columns: [
					{ width: "40px" },   // Sr. No.
					{ width: "140px" },  // Category 
					{ width: "140px" },  // Meeting Type
					{ width: "220px" },  // Meeting Subject 
					{ width: "110px" },  // Meeting Date
					{ width: "150px" },  // Document 
					{ width: "80px" }    // Action
				]
			});
			 
			// datepicker plugin
			$('#meetingDate, #meetingReleaseDate, #AddmeetingDate, #AddmeetingReleaseDate').datepicker({
				format: 'dd-mm-yyyy',
				autoclose: true,
				todayHighlight: true
			});
			$('.datepicker-icon').on('click', function() {
				var inputSelector = $(this).data('target'); // "#meetingDate" or "#meetingReleaseDate"
				$(inputSelector).datepicker('show');
			});
		});
		
		
		  function deleteMeeting(meeting_id) {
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
                            url: '<?= base_url('Mom/deleteMeeting'); ?>',
                            type: 'POST',
                            data: {
                                id: meeting_id
                            },
                            success: function(response) {
                                // console.log(response);
                                var res = JSON.parse(response);
                                if (res.status == 1) {
                                    swal( '', res.message, 'success' );
                                    location.reload();
                                } else {
                                    swal("", res.message);
                                }
                            }
                        });
                    }
                })
            }
		
		
	</script>
</body>

</html>