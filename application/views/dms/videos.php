<!doctype html>
<html lang="en">
	<head>
		<meta charset="utf-8" />
		<title>All Videos</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta content="" name="description" />
		<meta content="pwc" name="author" />
		<!-- App favicon -->
		<link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
		<link rel="stylesheet" href="<?=base_url('assets/public/css/theme1.css');?>"/>
		<link rel="stylesheet" href="<?=base_url('assets/public/css/owl.carousel.min.css');?>"/>
		<link rel="stylesheet" href="<?=base_url('assets/public/css/owl.theme.default.min.css');?>"/>
		<link rel="stylesheet" href="<?=base_url('assets/public/css/jquery.fancybox.min.css');?>"/>
		
		<link rel="stylesheet" href="<?=base_url('assets/public/css/dashboardreport.css');?>"/>
		<link rel="stylesheet" href="<?=base_url('assets/public/css/dashboard-report.css');?>"/>
		
		<link rel="stylesheet" href="<?=base_url('assets/public/css/new-lib/lightbox.min.css');?>"/>
		
		
		<?php $this->load->view('common/dashhead');?>
		<?php $this->load->view('common/dashheader');?>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.css"  />
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.css"  />
		<link rel="stylesheet" href="<?php echo base_url(); ?>assets/public/css/dms-inner.css">
		
		
		
		
		
		<style type="text/css">
			
			body[data-layout=horizontal] .page-content {
			margin-top: 51px !important;
			padding: calc(42px + 25px) calc(23px / 2) 60px calc(0px / 1) !important;
			}
			.showButton a {
			padding: 7px 14px;
			font-size: 13px;
			background: var(--secondry-color) !important;
			border: none;
			color: white !important;
			box-shadow: none !important;
			border-radius: 12px;
			}
			
			
		</style>
	</head>
	<body>
		
		<!-- ============================================================== -->
		<!-- Start right Content here -->
		<!-- ============================================================== -->
		<div class="main-content">
			
			
			<div class="page-content">
				
				<div class="container-fluid" style="max-width: 100% !important">
					<div class="filter-sec">
						<div class="row">
							<div class="col-lg-6">
								
							</div>
							<div class="col-lg-6">
								<!-- <div class="filtercover">
									<div class="eventsclas">
									<i class="fa fa-filter" aria-hidden="true"></i><h3>Events</h3>
									</div>
									<div class="eventsfilter">
									<select class="form-select" aria-label="Default select example">
									<option selected>Select Mission</option>
									<option value="1">AMRUT</option>
									<option value="2">SBM</option>
									<option value="3">JSA</option>
									</select>
									</div>
								</div> -->
							</div>
						</div>
					</div>
					<div class="imageViewall">
						<div class="viewallHead">
						<h4>Videos</h4>
						</div>
						<div class="all-post">
						<?php
						if(!empty($videoArr))
						{
						
						$i=0;
						foreach($videoArr as $videoVal)
						{
						$videoData[$i] = $videoVal;
						//$video_src=$videoData[$i]->video_path = base_url(ACTIVITY_VIDEO."/".$videoVal->video_name);
						//$id = $videoData[$i]->id = $videoVal->task_activity_video_log_id;
						//$video_upl=$videoData[$i]->uploaded = $videoVal->created_on;	
						//new code added
						$project_id = $videoData[$i]->project_id = $videoVal->project_id;
						//$video_upl=$videoData[$i]->uploaded = $videoVal->created_on;
						if($project_id!='')
						{
						$video_src=$videoData[$i]->video_path = base_url(ACTIVITY_VIDEO."/".$videoVal->video_name);
						}
						else if($project_id==NULL)
						{
						$video_src=$videoData[$i]->video_path = base_url('uploads/dms/'.$videoVal->video_name);
						}								
						?>
						<div class="post-list">
						<div class="video-item">
						<iframe id="video0" src="<?php echo $video_src;?>" type="video/mp4" frameborder="0" allowfullscreen></iframe>
						</div>
						</div>
						<?php	$i++;
						}
						}
						?>
						
						<!-- 						
						<div class="post-list">
						<div class="video-item">
						<iframe id="video6" src="https://www.youtube.com/embed/ypqF5JtXhW4" frameborder="0" allowfullscreen></iframe>
						</div>
						</div> -->
						</div>
						<div class="showButton">
						<a href="javascript:void(0)" id="loadMore" class="load-more">View more</a>
						</div>
						
						</div>
						
						</div>
						</div>
						
						
						<?php $this->load->view('common/dashfooter');?>
						<?php $this->load->view('common/dashfoot');?>
						<script src="<?=base_url('assets/public/js/dashboard-report.js');?>"></script> 
						<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
						<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
						
						
						
						<script type="text/javascript">
						jQuery(document).ready(function () {
						var shown = 4;
						jQuery(".post-list").hide();
						jQuery(".post-list:lt(" + shown + ")").show();
						
						var items = jQuery(".post-list").length;
						jQuery("#loadMore").click(function () {
						shown = jQuery(".post-list:visible").length + 4;
						if (shown < items) {
						jQuery(".post-list:lt(" + shown + ")").show();
						jQuery("#loadless").hide();
						} else {
						jQuery(".post-list:lt(" + items + ")").show();
						jQuery("#loadMore").hide();
						jQuery("#loadless").show();
						}
						jQuery("html, body").animate({ scrollTop: "+=150px" }, 800);
						});
						});
						
						
						
						</script>
						
						
						
						</body>
						</html>						