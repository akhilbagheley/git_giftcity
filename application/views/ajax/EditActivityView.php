<!doctype html>
<html lang="en">

<head>

	<meta charset="utf-8" />
	<title>6666Edit Activity</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php $this->load->view('common/dashhead');?>
	<link rel="stylesheet" href="<?=base_url('assets/public/css/jquery.fancybox.min.css')?>">
	<!-- Summernote css -->
	<link href="<?=base_url('assets/public/css/summernote-bs4.min.css')?>" rel="stylesheet" type="text/css" />

	<style>
		body{
			overflow-x: hidden;
		}

		.user_img{
			float: left;
			width: 40px;
			position: relative;
			top: 3px;
		}
		.user_img img{
			width: 30px;
			border: 1px solid #ccc;
			border-radius: 20px;
		}
		.posted-by h6{
			margin-bottom: 2px;
		}
		#remark-list li.comment{
			border-bottom: 1px dashed #ccc;
			margin-bottom: 12px;
			margin-right: 15px;
		}
		#remark-list li.comment:last-child{
			border-bottom: 0;
		}
		.slidebox.active .single_project_report h4.card-title{
			background: #556fe6;
			padding: 12px 0;
			color: #fff;
			margin-bottom: 15px;
		}



		.avatar-upload {
			position: relative;
  /*max-width: 205px;
  margin: 50px auto;*/
}
.avatar-upload .avatar-edit {
	position: absolute;
	right: -12px;
	z-index: 1;
	top: -20px;
}
.avatar-upload .avatar-edit input {
	display: none;
}
.avatar-upload .avatar-edit input + label {
	display: inline-block;
	width: 30px;
	height: 30px;
	margin-bottom: 0;
	border-radius: 100%;
	background: #FFFFFF;
	border: 1px solid transparent;
	box-shadow: 0px 2px 4px 0px rgba(0, 0, 0, 0.12);
	cursor: pointer;
	font-weight: normal;
	transition: all 0.2s ease-in-out;
	position: relative;
}
.avatar-upload .avatar-edit input + label i{
	color: #000;
	position: absolute;
	font-size: 15px;
	top: 50%;
	left: 50%;
	transform: translate(-50%,-50%);
}
.avatar-upload .avatar-edit input + label:hover {
	background: #f1f1f1;
	border-color: #d6d6d6;
}
.avatar-upload .avatar-edit input + label:after {
	font-family: 'Font Awesome 5 Free';
	font-weight: 900;
	content: "\f007";
	color: #757575;
	position: absolute;
	top: 10px;
	left: 0;
	right: 0;
	text-align: center;
	margin: auto;
}
.avatar-upload .avatar-preview {
  /*width: 192px;
  height: 192px;*/
     /* width: 110px;
     height: 66px;*/
     border-radius: 0;
     position: relative;
     /*border-radius: 100%;*/
     /*border: 6px solid #F8F8F8;*/
     /*box-shadow: 0px 2px 4px 0px rgba(0, 0, 0, 0.1);*/
 }
 .avatar-upload .avatar-preview > div {
 	width: 100%;
 	height: 100%;
 	/*border-radius: 100%;*/
 	background-size: cover;
 	background-repeat: no-repeat;
 	background-position: center;
 }
.thumb-Images_show .img-wrap img {
    width: 59px;
    height: 50px;
}

 textarea.form-control{
 	margin-bottom: 12px;
 }
 .doc_upload{
 	width: 100%;
 	border: 1px solid #ccc;
 	padding: 6px 7px;
 	border-radius: 5px;
 }
 .remarks-history #remark-list{
 	padding-left: 0;
 }

 .col-form-label{max-width: 11%;
 	padding-right: 0; }

 	@media (min-width: 992px){
 		.form-group .col-lg-4 {
 			-webkit-box-flex: 0;
 			-ms-flex: 0 0 38.33333%;
 			flex: 0 0 38.33333%;
 			max-width: 38.33333%;
 			padding-left: 0;
 		}

 		.form-group .col-lg-10 {
 			-webkit-box-flex: 0;
 			-ms-flex: 0 0 83.33333%;
 			flex: 0 0 88.33333%;
 			max-width: 87.34333%;
 		}
 	}



 	.remarks-history ul#remark-list li:last-child{
 		position: absolute;
 		bottom: 1px;
 		right: 30px;
 		left: 13px;
 		background: #f9f8f8;
 		padding-top: 9px;
 		padding-bottom: 9px;
 	}


 	.error.text-danger {
 		font-size: 13px;
 		max-width: 175px;
 		display: block;
 	}

 	input[type=text]:disabled {
 		background: #dddddd;
 	}

 	.custom-file-label {
 		position: relative;
 		top: 0;
 		right: 0;
 		left: 0;
 		z-index: 1;
 		height: calc(1.5em + .94rem + 2px);
 		padding: .47rem .75rem;
 		font-weight: 400;
 		line-height: 1.5;
 		color: #495057;
 		background-color: #fff;
 		border: 1px solid #ced4da;
 		border-radius: .25rem;
 		width: inherit;
 	}
 </style>

</head>


<body>
	<div class="dark-overlay"></div>
	<div class="box">
	</div>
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
					<div class="row">
						<div class="col-12">
							<div class="page-title-box d-flex align-items-center justify-content-between">
								<h4 class="mb-0 font-size-18">Edit Activity</h4>

								<div class="page-title-right">
									<ol class="breadcrumb m-0">
										<li class="breadcrumb-item"><a href="<?=base_url('');?>">Home</a></li>
										<li class="breadcrumb-item"><a href="<?=base_url('taskactivity/projectprogress');?>">Update Progress</a></li>
										<li class="breadcrumb-item active">Edit Activity</li>
									</ol>
								</div>

							</div>
						</div>
					</div>
					<!-- end page title -->

					<div class="row">
						<div class="col-lg-12">
							<div class="card">
								<div class="card-body">
									<ul class="list-inline addTask_project_drop">
										<li class="list-inline-item"><h4 class="card-title mb-2">Project Name:</h4></li>
										<li class="list-inline-item">
											<h4 class="card-title activity_topEdit mb-4"><?=$activityDetails->project_name?></h4>

										</li>
										<?php if($activityDetails->track_name!='No'){ ?> 
											<li class="list-inline-item"><h4 class="card-title mb-2">Track Name:</h4></li>
											
											<li class="list-inline-item">
												<h4 class="card-title activity_topEdit mb-4"><?=$activityDetails->track_name?></h4>
											</li>
										<?php } ?>

										<li class="list-inline-item"><h4 class="card-title mb-2"><?=$activityDetails->taskt?>:</h4></li>
										<li class="list-inline-item">
											<h4 class="card-title activity_topEdit mb-4"><?=$activityDetails->task_name?></h4>
										</li>
									</ul>
									<?php if(!empty($this->session->flashdata('message'))){ ?>
										<p class="alert alert-primary alert-dismissable" role="alert">
											<?php echo $this->session->flashdata('message'); }?> 
										</p> 
										<form id="activity_form" class="outer-repeater float-none" action="<?=base_url('Taskactivity/updateactivity')?>" method="POST" onsubmit="return validateForm()" enctype='multipart/form-data'>
											<input type="hidden" name="project_task_activity_id" value="<?=$activityDetails->project_task_activity_id?>">
											<div class="outer">
												<div class="row">
													<div class="col-md-6 mb-4">
														<div class="row">
															<div class="col-lg-3">
																<label for="Reference Id" class="form-label">Reference Id</label>					
															</div>
															
															<div class="col-lg-8">
																<div class="row">
																	<input id="activity_ref_id" name="activity_ref_id" type="text" class="form-control" value="<?=$activityDetails->activity_ref_id?>" onkeyup="leftTrim(this)" placeholder ="Reference Id">
																	<span id="error_activity_ref_id" class="text-danger"></span>
																</div>
															</div>
															
														</div>										

													</div>

													<div class="col-md-6 mb-4">
														<div class="row">
															<div class="col-lg-3">
																<label for="taskname" class="form-label">Activity Name</label>					
															</div>
															
															<div class="col-lg-8">
																<div class="row">
																	<input id="activity_title" name="activity_title" type="text" class="form-control" value="<?=$activityDetails->activity_title?>" onkeyup="leftTrim(this)" >
																	<span id="error_activity_title" class="text-danger"></span>
																</div>
															</div>
															
														</div>												

													</div>


													<div class="col-md-6 mb-4">
														<div class="row">
															<div class="col-lg-3">
																<label for="taskname" class="form-label">Activity Date</label>					
															</div>
															
															<div class="col-lg-8">
																<div class="row">
																	<div class="input-daterange input-group" data-provide="datepicker">
																		<input type="text" class="form-control" value="<?=date('d-m-Y', strtotime($activityDetails->activity_start_date));?>" id="activity_start_date" name="activity_start_date" />
																		
																		<input type="text" class="form-control" value="<?=date('d-m-Y', strtotime($activityDetails->activity_end_date));?>" id="activity_end_date" name="activity_end_date" />
																		
																	</div>
																	<span id="error_activity_start_date" class="text-danger"></span>
																</div>
															</div>
															
														</div>												

													</div>


													<div class="col-md-6 mb-4">
														<div class="row">
															<div class="col-lg-3">
																<label for="taskname" class="form-label"> Critical</label>					
															</div>
															
															<div class="col-lg-8">
																<div class="row">
																	<select class="activity_critical form-control" name="activity_critical" id="activity_critical">
																		<option value="no" <?=($activityDetails->activity_critical=="no")? 'selected' : ''?>> No</option>
                                    									<option value="yes" <?=($activityDetails->activity_critical=="yes")? 'selected' : ''?>> Yes</option>
																	</select>
																</div>
															</div>
															
														</div>												

													</div>
													<div class="col-md-6 mb-4">
														<div class="row">
															<div class="col-lg-3">
																<label for="taskname" class="form-label"> Progress (%)</label>					
															</div>
															
															<div class="col-lg-8">
																<div class="row">
																	<input onkeypress="onlynumeric(event)" id="activity_progress" name="activity_progress" type="text" class="form-control" value="<?=$activityDetails->activity_progress?>">
																	<span id="error_activity_progress" class="text-danger"></span>
																</div>
															</div>
															
														</div>												

													</div>

													

													<div class="col-md-6 mb-4">
														<div class="row">
															<div class="col-lg-3">
																<label for="taskname" class="form-label"> Status</label>					
															</div>


															<div class="activity_status">
																<?php if($activityDetails->activity_progress==100){
																	$status = 'Completed';
																} else if($activityDetails->activity_progress>0 && $activityDetails->activity_progress<99){
																	$status = 'WIP';
																}
																else{
																	$status = 'Not Started';
																}
																?>
																
															</div>
															
															<div class="col-lg-8">
																<div class="row">
																	<input id="" name="" type="text" class="form-control" value="<?=$status?>"  disabled readonly >
																	
																</div>
															</div>
															
														</div>												

													</div>



													<div class=" col-md-12 mb-4">

														<div class="row">
														<div class="col-lg-1">														
																<label for="taskname" class="form-label">Images</label>
															</div>
															
															<div class="col-lg-11">
																<div class="row">
																	<ul class="thumb-Images_show list-inline">
																		<li class="list-inline-item">
																			<div class="avatar-upload img-wrap">
																				<div class="avatar-edit">
																					<input class="img-input" type='file' data=""  id="imageUpload1" name="activity_image1" accept=".png, .jpg, .jpeg" data-currentelm="1" />
																					
																					<label for="imageUpload1" class="action_btn">
																						<i class="fas fa-edit"></i>
																					</label>
																				</div>
																				<div class="avatar-preview">
																					<a data-fancybox="photo-gallery" class="image1" href="<?php  if(!empty($activityDetails->activity_image1)) { echo base_url(ACTIVITY_IMAGE."/$activityDetails->activity_image1"); } else {  echo base_url('assets/public/images/landscape.png'); } ?>">	
																						<div class="gallery_img_container">
																							<img class="imgprw imgprw-1" src="<?php if(!empty($activityDetails->activity_image1)) { echo base_url(ACTIVITY_IMAGE."/$activityDetails->activity_image1"); } else {  echo base_url('assets/public/images/landscape.png'); } ?>" id="imagePreview" alt="">
																							<input type="hidden" id="old_activity_image1" value="$activityDetails->activity_image1">
																						</div>
																					</a>
																					<span id="error_activity_image1" class="error text-danger"></span>
																					
																				</div>

																			</div>

																		</li>
																		<li class="list-inline-item">
																			<div class="avatar-upload img-wrap">
																				<div class="avatar-edit">
																					<input class="img-input" type='file' data=""  id="imageUpload2" name="activity_image2" accept=".png, .jpg, .jpeg" data-currentelm="2"/>
																					
																					<label for="imageUpload2" class="action_btn">
																						<i class="fas fa-edit"></i>
																					</label>
																				</div>
																				<div class="avatar-preview">
																					<a data-fancybox="photo-gallery" class="image1" href="<?php if(!empty($activityDetails->activity_image2)) { echo base_url(ACTIVITY_IMAGE."/$activityDetails->activity_image2"); } else {  echo base_url('assets/public/images/landscape.png'); } ?>">	
																						<div class="gallery_img_container">
																							<img class="imgprw imgprw-2" src="<?php  if(!empty($activityDetails->activity_image2)) { echo base_url(ACTIVITY_IMAGE."/$activityDetails->activity_image2"); } else {  echo base_url('assets/public/images/landscape.png'); } ?>" id="imagePreview2" alt="">
																						</div>
																					</a>
																					<span id="error_activity_image2" class="error text-danger"></span>
																					
																				</div>
																			</div>
																		</li>
																		<li class="list-inline-item">
																			<div class="avatar-upload img-wrap">
																				<div class="avatar-edit">
																					<input class="img-input" type='file' data="" id="imageUpload3" name="activity_image3" accept=".png, .jpg, .jpeg" data-currentelm="3"/>
																					
																					<label for="imageUpload3" class="action_btn">
																						<i class="fas fa-edit"></i>
																					</label>
																				</div>
																				<div class="avatar-preview">
																					<a data-fancybox="photo-gallery" class="image1" href="<?php if(!empty($activityDetails->activity_image3)) { echo base_url(ACTIVITY_IMAGE."/$activityDetails->activity_image3"); } else {  echo base_url('assets/public/images/landscape.png'); } ?>">	
																						<div class="gallery_img_container">
																							<img class="imgprw imgprw-3" src="<?php  if(!empty($activityDetails->activity_image3)) { echo base_url(ACTIVITY_IMAGE."/$activityDetails->activity_image3"); } else {  echo base_url('assets/public/images/landscape.png'); } ?>" id="imagePreview3" alt="">
																						</div>
																					</a>
																					<span id="error_activity_image3" class="error text-danger"></span>
																				</div>
																			</div>
																		</li>
																		<li class="list-inline-item">
																			<div class="avatar-upload img-wrap">
																				<div class="avatar-edit">
																					<input class="img-input" type='file' data="images/1.jpeg" id="imageUpload4" name="activity_image4" accept=".png, .jpg, .jpeg" data-currentelm="4"/>
																					
																					<label for="imageUpload4"  class="action_btn">
																						<i class="fas fa-edit"></i>
																					</label>
																				</div>
																				<div class="avatar-preview">
																					<a data-fancybox="photo-gallery" class="image1" href="<?php if(!empty($activityDetails->activity_image4)) { echo base_url(ACTIVITY_IMAGE."/$activityDetails->activity_image4"); } else {  echo base_url('assets/public/images/landscape.png'); } ?>">	
																						<div class="gallery_img_container">
																							<img class="imgprw imgprw-4" src="<?php  if(!empty($activityDetails->activity_image4)) { echo base_url(ACTIVITY_IMAGE."/$activityDetails->activity_image4"); } else {  echo base_url('assets/public/images/landscape.png'); } ?>" id="imagePreview4" alt="">
																						</div>
																					</a>
																					<span id="error_activity_image4" class="error text-danger"></span>
																				</div>
																			</div>
																		</li>

																		<li class="list-inline-item">
																			<div class="avatar-upload img-wrap">
																				<div class="avatar-edit">
																					<input class="img-input" type='file' data="images/1.jpeg" id="imageUpload5" name="activity_image5" accept=".png, .jpg, .jpeg" data-currentelm="5"/>
																					
																					<label for="imageUpload5"  class="action_btn">
																						<i class="fas fa-edit"></i>
																					</label>
																				</div>
																				<div class="avatar-preview">
																					<a data-fancybox="photo-gallery" class="image1" href="<?php if(!empty($activityDetails->activity_image5)) { echo base_url(ACTIVITY_IMAGE."/$activityDetails->activity_image5"); } else {  echo base_url('assets/public/images/landscape.png'); } ?>">	
																						<div class="gallery_img_container">
																							<img class="imgprw imgprw-5" src="<?php  if(!empty($activityDetails->activity_image5)) { echo base_url(ACTIVITY_IMAGE."/$activityDetails->activity_image5"); } else {  echo base_url('assets/public/images/landscape.png'); } ?>" id="imagePreview4" alt="">
																						</div>
																					</a>
																					<span id="error_activity_image5" class="error text-danger"></span>
																				</div>
																			</div>
																		</li>
																		
																	</ul>
																</div>
																
															</div>
														</div>
														
													</div>





													<div class="col-md-6 mb-4">
														<div class="row">
															<div class="col-lg-3">
																<label for="taskname" class="form-label"> Description<br>(Attach any supporting document below)</label>					
															</div>
															
															<div class="col-lg-8">
																<div class="row">
																	<textarea class="form-control" id="remark_message" name="remark_message" rows="6" placeholder="Please enter remarks"></textarea>
																	<span id="error_remark_message" class="text-danger"></span>
																	<br>
																	<input type="file" id="remark_document" name="remark_document" class="doc_upload custom-file-input " style="display: none;" >
																	<label style="width: 100%" class="custom-file-label" for="remark_document" style="top:initial;"> click here to attach supporting document</label>
																	
																	<span > Only .jpg, .png, .pdf, .docx and .xlsx <br></span>

																	<span id="error_remark_document" class="text-danger"></span>
																</div>
															</div>
															
														</div>												

													</div>



													<?php $j=0;  if(isset($activityProgressHistory) && !empty($activityProgressHistory)){ ?>
														<div class="col-md-6 mb-4">
															<div class="row">
																<div class="col-lg-3">
																	<label for="taskname" class="form-label"> Observation History</label>					
																</div>
																
																<div class="col-lg-8">
																	<div class="remarks-history">
																		<ul id="remark-list">
																			<?php  foreach ($activityProgressHistory as $progress) {  $j++; 
																				if($j<3){ 
																					?>

																					<li class="comment clearfix" id="comment-1">
																						<div class="comment-container clearfix">
																							<div class="comment-details">
																								<div class="posted-by clearfix">
																									<h6><?=$progress->user_full_name?><span class="" title=""> (<?=$progress->user_designation?>) </span></h6>
																									<div class="user_info">
																										<span class="usermail" ><i class="fas fa-landmark"></i> <?=$progress->agency_name?></span>
																										<span class="usermail" ><i class="fas fa-envelope"></i> <?=$progress->user_email?></span>
																										
																										<span class="timeago" ><i class="fas fa-calendar-alt"></i> <?=date('d-m-Y', strtotime($progress->created_on));?></span>


																									</div>
																								</div>
																								<p>
																									<?=$progress->remark_message?>
																									<?php if($progress->remark_document!=''){ ?>
																										<br><a href="<?=base_url(OBSERVATION_DOCUMENT."/$progress->remark_document")?>" target="_blank"><i class="fas fa-paperclip"></i> Document</a>
																									<?php } ?>
																								</p>


																							</div>
																						</div>
																					</li>
																				<?php } } ?>


																				<li>
																					<a class="btn-raised" style="cursor: pointer;">View All</a>
																				</li>
																			</ul>

																		</div>
																	</div>
																	
																</div>												

															</div>

														<?php } ?>







														
														<div class="col-lg-12 text-center">
															<ul class="list-inline">
																<li class="list-inline-item">
																	<input class="btn btn-primary updateActivity" name="activity_update_submit" id="activity_update_submit" type="submit" value="Update Activity" />
																</li>
															</ul>
														</div>
														
													</div>
												</div>
											</form>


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
			<script async src="<?=base_url('assets/public/js/jquery.fancybox.min.js');?>"></script>
			<!-- Summernote js -->
			<script src="<?=base_url('assets/public/js/summernote-bs4.min.js');?>"></script>

		</div>

		<div class="slidebox">

			<div class="">
				<div class="single_project_report">
					<div class="row">
						<div class="col-md-12">
							<h4 class="card-title">Observation History</h4>
						</div>
						<ul id="remark-list">
							<?php  if(isset($activityProgressHistory)){ foreach ($activityProgressHistory as $progress) { ?>
								<li class="comment clearfix" id="">
									<div class="comment-container clearfix">
										<div class="comment-details">
											<div class="posted-by clearfix">
												<div class="user_img">
													<img src="<?=base_url('assets/public/images/dummy-user.png')?>" alt="">
												</div>
												<h6><?=$progress->user_full_name?> <span>(<?=$progress->user_designation?>)</span></h6>
												<div class="user_info">
													<span class="usermail" title=""><i class="fas fa-landmark"></i> <?=$progress->agency_name?></span>

													<span class="usermail" title=""><i class="fas fa-envelope"></i> <?=$progress->user_email?></span>
													
													<span class="timeago" title="<?=date('d-m-Y', strtotime($progress->created_on));?>"><i class="fas fa-calendar-alt"></i> <?=date('d-m-Y', strtotime($progress->created_on));?></span>
												</div>
											</div>
											<p>
												<?=$progress->remark_message?>
												<?php if($progress->remark_document!=''){ ?>
													<br><a href="<?=base_url(OBSERVATION_DOCUMENT."/$progress->remark_document")?>" target="_blank"><i class="fas fa-paperclip"></i> Document</a>
												<?php } ?>
											</p>
										</div>
									</div>
								</li>
							<?php } } else{ echo 'No Observation History'; } ?>
						</ul>
					</div>
				</div>
			</div>
			<i class="fa fa-times"></i>
		</div>
		<div class="overlay" ></div>

		<!-- bhavika 28-12-20 -->
		
		<script>


/*function checkValue(e){

		var message = '';
	  var activity_progress = $('#activity_progress').val();

	  if ( activity_progress == 0) {
	  		message = 'Not Started';
 				
		} else if (activity_progress >= 1 &&  activity_progress <= 99) {

			message = 'Work in Progress';

	} else {
				message = 'Completed';
		}
						
		$(".activity_status").html(message);									

	}*/
	
	function validateForm(){

		var task_start_date = '<?=date('d-m-Y', strtotime($task->task_start_date))?>';
		var task_start_date1 = task_start_date.split('-');
		var task_start_date_timestamp = new Date(task_start_date1[2], parseInt(task_start_date1[1], 10) - 1,  task_start_date1[0]).getTime();

		var task_end_date = '<?=date('d-m-Y', strtotime($task->task_end_date))?>';
		var task_end_date1 = task_end_date.split('-');
		var task_end_date_timestamp = new Date(task_end_date1[2], parseInt(task_end_date1[1], 10) - 1,  task_end_date1[0]).getTime();

		var activity_start_date = $('#activity_start_date').val();
		var activity_start_date1 = activity_start_date.split('-');
		var activity_start_date_timestamp = new Date(activity_start_date1[2], parseInt(activity_start_date1[1], 10) - 1,  activity_start_date1[0]).getTime();

		var activity_end_date = $('#activity_end_date').val();
		var activity_end_date1 = activity_end_date.split('-');
		var activity_end_date_timestamp = new Date(activity_end_date1[2], parseInt(activity_end_date1[1], 10) - 1,  activity_end_date1[0]).getTime();


		var activity_title = $('#activity_title').val();
		var activity_progress = $('#activity_progress').val();
		var remark_document = $('#remark_document').val();
		var remark_message = $('#remark_message').val();
		var remark_document =  $('input[name=remark_document]').val();
		var extcat_remark_document = remark_document.split('.').pop();

		//var old_activity_image1 = $('#old_activity_image1').val();
		var activity_image1 =  $('input[name=activity_image1]').val();
		var extcat_activity_image1 = activity_image1.split('.').pop();

		var activity_image2 =  $('input[name=activity_image2]').val();
		var extcat_activity_image2 = activity_image2.split('.').pop(); 

		var activity_image3 =  $('input[name=activity_image3]').val();
		var extcat_activity_image3 = activity_image3.split('.').pop();

		var activity_image4 =  $('input[name=activity_image4]').val();
		var extcat_activity_image4 = activity_image4.split('.').pop();

		var activity_image5 =  $('input[name=activity_image5]').val();
		var extcat_activity_image5 = activity_image5.split('.').pop();  

     //alert(activity_image1);


 //alert(activity_image2);

 if(activity_title == ''){
 	$('#error_activity_title').html('Please enter activity name');
 	$('html,body').animate({scrollTop: $("#activity_title").offset().top - 190},'slow');
        	// alert('hi');
        	return false;
        }
        else{
        	$('#error_activity_title').html('');
        }

        if(activity_progress!='' && activity_progress>100){
        	$('#error_activity_progress').html('You can not enter progress greater than 100%');
        	$('html,body').animate({scrollTop: $("#activity_progress").offset().top - 190},'slow');
        	// alert('hi');
        	return false;
        }
        else{
        	$('#error_activity_progress').html('');
        }

        if(activity_start_date!='' && activity_end_date!=''){ 
             //alert('test1');
             if((activity_start_date_timestamp< task_start_date_timestamp) || (activity_end_date_timestamp> task_end_date_timestamp)){
          	//alert('test');
          	$('#error_activity_start_date').show();
          	$('#error_activity_start_date').html('Please enter date between '+task_start_date+' and '+task_end_date);
          	$('html,body').animate({scrollTop: $("#error_activity_start_date").offset().top - 190},'slow');
          	return false;
          }
          else{
          	$('#error_activity_start_date').html('');
          }
          
      }

      if(activity_image1!=''){
      	var image_size=parseFloat($("#imageUpload1")[0].files[0].size / 1024).toFixed(2);
      	if(image_size>5120){
      		$('#error_activity_image1').html('Please attach document below 5 MB');
      		return false;
      	}
      	else{
      		$('#error_activity_image1').html('');
      	}

      	if($.inArray(extcat_activity_image1,['png','PNG','jpg','JPG','jpeg','JPEG']) == -1){
      		$('#error_activity_image1').html('Please attach document in png, jpg, jpeg format only');     
      		return false; 
      	}
      	else{
      		$('#error_activity_image1').html('');
      	}

      }

      if(activity_image2!=''){
      	var image_size=parseFloat($("#imageUpload2")[0].files[0].size / 1024).toFixed(2);
      	if(image_size>5120){
      		$('#error_activity_image2').html('Please attach document below 5 MB');
      		return false;
      	}
      	else{
      		$('#error_activity_image2').html('');
      	}

      	if($.inArray(extcat_activity_image2,['png','PNG','jpg','JPG','jpeg','JPEG']) == -1){
      		$('#error_activity_image2').html('Please attach document in png, jpg, jpeg format only');     
      		return false; 
      	}
      	else{
      		$('#error_activity_image2').html('');
      	}

      }

      if(activity_image3!=''){
      	var image_size=parseFloat($("#imageUpload3")[0].files[0].size / 1024).toFixed(2);
      	if(image_size>5120){
      		$('#error_activity_image3').html('Please attach document below 5 MB');
      		return false;
      	}
      	else{
      		$('#error_activity_image3').html('');
      	}

      	if($.inArray(extcat_activity_image3,['png','PNG','jpg','JPG','jpeg','JPEG']) == -1){
      		$('#error_activity_image3').html('Please attach document in png, jpg, jpeg format only');     
      		return false; 
      	}
      	else{
      		$('#error_activity_image3').html('');
      	}

      }

      if(activity_image4!=''){
      	var image_size=parseFloat($("#imageUpload4")[0].files[0].size / 1024).toFixed(2);
      	if(image_size>5120){
      		$('#error_activity_image4').html('Please attach document below 5 MB');
      		return false;
      	}
      	else{
      		$('#error_activity_image4').html('');
      	}

      	if($.inArray(extcat_activity_image4,['png','PNG','jpg','JPG','jpeg','JPEG']) == -1){
      		$('#error_activity_image4').html('Please attach document in png, jpg, jpeg format only');     
      		return false; 
      	}
      	else{
      		$('#error_activity_image4').html('');
      	}

      }

      if(activity_image5!=''){
      	var image_size=parseFloat($("#imageUpload5")[0].files[0].size / 1024).toFixed(2);
      	if(image_size>5120){
      		$('#error_activity_image5').html('Please attach document below 5 MB');
      		return false;
      	}
      	else{
      		$('#error_activity_image5').html('');
      	}

      	if($.inArray(extcat_activity_image5,['png','PNG','jpg','JPG','jpeg','JPEG']) == -1){
      		$('#error_activity_image5').html('Please attach document in png, jpg, jpeg format only');     
      		return false; 
      	}
      	else{
      		$('#error_activity_image5').html('');
      	}

      }

      if(remark_document!='' && remark_message==''){

      	$('#error_remark_message').html('Please enter remarks');
      	$('html,body').animate({scrollTop: $("#remark_message").offset().top - 190},'slow');
        	// alert('hi');
        	return false;
        }
        else{
        	$('#error_remark_message').html('');
        }

        if(remark_document!=''){
        	var image_size=parseFloat($("#remark_document")[0].files[0].size / 1024).toFixed(2);
        	if(image_size>5120){
        		$('#error_remark_document').html('Please attach document below 5 MB');
        		return false;
        	}
        	else{
        		$('#error_remark_document').html('');
        	}

        	if($.inArray(extcat_remark_document,['pdf','png','PNG','jpg','JPG','jpeg','JPEG','doc','DOC','docx','DOCX', 'xlsx', 'XLSX', 'xls', 'XLS']) == -1){
        		$('#error_remark_document').html('Please attach document in  jpeg, png, pdf, docx and xlsx format only');     
        		return false; 
        	}
        	else{
        		$('#error_remark_document').html('');
        	}

        }


    }




</script>




<script>
	function readURL(input,a) {
		console.log(a);
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			reader.onload = function(e) {
				console.log(a);
				$('.imgprw-'+a).attr('src', e.target.result);
			}
			reader.readAsDataURL(input.files[0]);
		}
	}
	$(".img-input").change(function() {
		var a=$(this).attr('data-currentelm');
		readURL(this,a);
	});
</script>

<script>
//I added event handler for the file upload control to access the files properties.
document.addEventListener("DOMContentLoaded", init, false);

//To save an array of attachments
var AttachmentArray = [];

//counter for attachment array
var arrCounter = 0;

//to make sure the error message for number of files will be shown only one time.
var filesCounterAlertStatus = false;

//un ordered list to keep attachments thumbnails
var ul = document.createElement("ul");
ul.className = "thumb-Images";
ul.id = "imgList";

function init() {
  //add javascript handlers for the file upload event
  document
  .querySelector("#files")
  .addEventListener("change", handleFileSelect, false);
}

//the handler for file upload event
function handleFileSelect(e) {
  //to make sure the user select file/files
  if (!e.target.files) return;

  //To obtaine a File reference
  var files = e.target.files;

  // Loop through the FileList and then to render image files as thumbnails.
  for (var i = 0, f; (f = files[i]); i++) {
    //instantiate a FileReader object to read its contents into memory
    var fileReader = new FileReader();

    // Closure to capture the file information and apply validation.
    fileReader.onload = (function(readerEvt) {
    	return function(e) {
        //Apply the validation rules for attachments upload
        ApplyFileValidationRules(readerEvt);

        //Render attachments thumbnails.
        RenderThumbnail(e, readerEvt);

        //Fill the array of attachment
        FillAttachmentArray(e, readerEvt);
    };
})(f);

    // Read in the image file as a data URL.
    // readAsDataURL: The result property will contain the file/blob's data encoded as a data URL.
    // More info about Data URI scheme https://en.wikipedia.org/wiki/Data_URI_scheme
    fileReader.readAsDataURL(f);
}
document
.getElementById("files")
.addEventListener("change", handleFileSelect, false);
}

//To remove attachment once user click on x button
jQuery(function($) {
	$("div").on("click", ".img-wrap .close", function() {
		var id = $(this)
		.closest(".img-wrap")
		.find("img")
		.data("id");

    //to remove the deleted item from array
    var elementPos = AttachmentArray.map(function(x) {
    	return x.FileName;
    }).indexOf(id);
    if (elementPos !== -1) {
    	AttachmentArray.splice(elementPos, 1);
    }

    //to remove image tag
    $(this)
    .parent()
    .find("img")
    .not()
    .remove();

    //to remove div tag that contain the image
    $(this)
    .parent()
    .find("div")
    .not()
    .remove();

    //to remove div tag that contain caption name
    $(this)
    .parent()
    .parent()
    .find("div")
    .not()
    .remove();

    //to remove li tag
    var lis = document.querySelectorAll("#imgList li");
    for (var i = 0; (li = lis[i]); i++) {
    	if (li.innerHTML == "") {
    		li.parentNode.removeChild(li);
    	}
    }
});
});

//Apply the validation rules for attachments upload
function ApplyFileValidationRules(readerEvt) {
  //To check file type according to upload conditions
  if (CheckFileType(readerEvt.type) == false) {
  	alert(
  		"The file (" +
  		readerEvt.name +
  		") does not match the upload conditions, You can only upload jpg/png/gif files"
  		);
  	e.preventDefault();
  	return;
  }

  //To check file Size according to upload conditions
  if (CheckFileSize(readerEvt.size) == false) {
  	alert(
  		"The file (" +
  		readerEvt.name +
  		") does not match the upload conditions, The maximum file size for uploads should not exceed 300 KB"
  		);
  	e.preventDefault();
  	return;
  }

  //To check files count according to upload conditions
  if (CheckFilesCount(AttachmentArray) == false) {
  	if (!filesCounterAlertStatus) {
  		filesCounterAlertStatus = true;
  		alert(
  			"You have added more than 5 files. According to upload conditions you can upload 5 files maximum"
  			);
  	}
  	e.preventDefault();
  	return;
  }
}

//To check file type according to upload conditions
function CheckFileType(fileType) {
	if (fileType == "image/jpeg") {
		return true;
	} else if (fileType == "image/png") {
		return true;
	} else if (fileType == "image/gif") {
		return true;
	} else {
		return false;
	}
	return true;
}

//To check file Size according to upload conditions
function CheckFileSize(fileSize) {
	if (fileSize < 300000) {
		return true;
	} else {
		return false;
	}
	return true;
}

//To check files count according to upload conditions
function CheckFilesCount(AttachmentArray) {
  //Since AttachmentArray.length return the next available index in the array,
  //I have used the loop to get the real length
  var len = 0;
  for (var i = 0; i < AttachmentArray.length; i++) {
  	if (AttachmentArray[i] !== undefined) {
  		len++;
  	}
  }
  //To check the length does not exceed 5 files maximum
  if (len > 4) {
  	return false;
  } else {
  	return true;
  }
}

//Render attachments thumbnails.
function RenderThumbnail(e, readerEvt) {
	var li = document.createElement("li");
	ul.appendChild(li);
	li.innerHTML = [
	'<div class="img-wrap"> <span class="close">&times;</span>' +
	'<img class="thumb" src="',
	e.target.result,
	'" title="',
	escape(readerEvt.name),
	'" data-id="',
	readerEvt.name,
	'"/>' + "</div>"
	].join("");

	var div = document.createElement("div");
	div.className = "FileNameCaptionStyle";
	li.appendChild(div);
	div.innerHTML = [readerEvt.name].join("");
	document.getElementById("Filelist").insertBefore(ul, null);
}

//Fill the array of attachment
function FillAttachmentArray(e, readerEvt) {
	AttachmentArray[arrCounter] = {
		AttachmentType: 1,
		ObjectType: 1,
		FileName: readerEvt.name,
		FileDescription: "Attachment",
		NoteText: "",
		MimeType: readerEvt.type,
		Content: e.target.result.split("base64,")[1],
		FileSizeInBytes: readerEvt.size
	};
	arrCounter = arrCounter + 1;
}

</script>

<script>
	$('.activity_doc').dropify({
		messages: {
			'default': 'Click here to upload Document',
			'replace': 'Click here to replace',
		}
	});
	$('[data-fancybox="photo-gallery"]').fancybox({})
</script>


<script>

	$(document).on('click', '#button', function(){        
		$('.box').toggleClass('boxopen');
		$('.dark-overlay').toggle();
	});


	$(document).on('click', '.dark-overlay', function(){        
		$('.dark-overlay').hide();
		$('.box').removeClass('boxopen');
	});
</script>

<script type="text/javascript">
	$( document ).ready(function() {

		$('.btn-raised').on('click', function() {
			$('.slidebox, .overlay, .fa-times').addClass('active');
			console.log('hit');
		});
		$('.overlay, .fa-times').on('click', function() {
			$('.slidebox, .overlay, .fa-times').removeClass('active');
		});
	});

$('#activity_ref_id').keyup(function(){
    var activity_ref_id = $('#activity_ref_id').val();
    var project_task_activity_id = '<?=$activityDetails->project_task_activity_id?>';
    if (activity_ref_id != '') {
        $.ajax({
            type:'post',
            url:'<?=base_url('taskactivity/check_unique_activity_ref_id');?>',
            data:{activity_ref_id:activity_ref_id,project_task_activity_id:project_task_activity_id},
            success: function(data){
                if (data == 1) {
                    $('#error_activity_ref_id').html("Reference id is alredy exist");
                    $(':input[type="submit"]').prop('disabled', true);
                }
                else{
                    $('#error_activity_ref_id').html("");
                    $(':input[type="submit"]').prop('disabled', false);
                }
            }
        })

    }

});

</script> 

</body>
</html>
