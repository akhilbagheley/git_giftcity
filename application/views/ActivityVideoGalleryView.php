<!doctype html>
<html lang="en">

<head>

	<meta charset="utf-8" />
	<title>Activity Videos Gallery</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php $this->load->view('common/dashhead');?>
	<link rel="stylesheet" href="<?=base_url('assets/public/css/jquery.fancybox.min.css')?>">
	<!-- Summernote css -->
	<link href="<?=base_url('assets/public/css/summernote-bs4.min.css')?>" rel="stylesheet" type="text/css" />
	<link rel="stylesheet" href="<?=base_url('assets/public/css/jquery.fancybox.min.css');?>"/>
	 <link rel="stylesheet" href="<?=base_url('assets/public/css/owl.carousel.min.css')?>"/>
      <link rel="stylesheet" href="<?=base_url('assets/public/css/owl.theme.default.min.css')?>"/>


	<style>
		body{
			overflow-x: hidden;
		}
.item a {
    height: auto;
    width: 100%;
    display: block;
    background-size: cover;
}
.owl-dots{display: none;}

.item img {
height: 130px;

}

.item a:before {
    content: attr(data-content);
    position: absolute;
    background: #fff;
    opacity: 0;
    transition: 0.5s;   
    position: absolute;
    background: #38383866;
    padding: 20px;
    margin: 15px auto;
    bottom: 0;
    top: 0;
    color: #fff;
    text-align: center;
    font-size: 12px;
    overflow: hidden;
    min-height: 58px;
    right: 15px;
    left: 15px;
}

.item:hover a:before {
    opacity: 1;
}
.owl-nav{    position: absolute;
    height: 0;
    right: 0;
    left: 0;
    margin: auto;
    top: 35%;
}
.owl-next{position: absolute;
right: 0}

.owl-prev{position: absolute;
left: 0}

.card-body {
    padding: 0.25rem;
}
.owl-carousel .owl-item{
	border: solid 5px #fff;
	border-radius: 5px;
	box-shadow: 0 0 5px 0 #a3a3a3;
}


.fancybox-caption__body{
	margin:0 auto;
	text-align: left;
}


.video-gallery .embed-responsive{

	height: 200px;
}


.video-gallery a:before {
    content: attr(data-content);
    position: absolute;
    background: #fff;
    opacity: 0;
    transition: 0.5s;
    position: absolute;
    background: #38383866;
    padding: 20px;
    margin: 15px auto;
    bottom: 43px;
    top: 19px;
    color: #fff;
    text-align: center;
    font-size: 12px;
    overflow: hidden;
    min-height: 58px;
    right: 15px;
    left: 15px;
    z-index: 1;
    display: flex;
    justify-content: center;
    align-items: center;
}

.video-gallery div.col-md-3:hover a:before {
    opacity: 1;
}

.video-gallery video{
	width: 100%;

}
.video-gallery div.col-md-3 a{
    display: flex;
    height: 100%;
    background: #111;
    height: 190px;
    margin-bottom: 26px;
    }



.video-gallery.innerpagegallery a:before {
    height: 190px;
    top: 0px;
    margin-top: 0px;
    background: #000000b3;
    margin-bottom: 0px;
    width: 92%;
    left: 0px;
    margin-left: 11px;
    margin-right: 11px;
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
					
						<div class="projectline" style="position: relative;">
							<div class="page-title-box d-flex align-items-center justify-content-between">
								<h4 class="mb-0 font-size-18">Latest Project Videos</h4>

								<div class="page-title-right">
									<ol class="breadcrumb m-0">
										<li class="breadcrumb-item"><a href="<?=base_url('dashboard/dashboardreporting');?>">Dashboard</a></li>
										
										<li class="breadcrumb-item active"> Latest Project Videos </li>
									</ol>
								</div>

							</div>
							 <hr class="Projecthr">
						</div>
					
					<!-- end page title -->


					<!-- Page-content -->
											
						<!-- thumb slider -->
						<div class="col-md-12 card">

							<div class="row video-gallery innerpagegallery card-body pt-4">

									<?php
									 if(!empty($activities_videos)){

									 $j=1; foreach ($activities_videos as $key => $value) {  ?>
									
								<div class="col-md-3 ">								
									<a href="<?= base_url(ACTIVITY_VIDEO.'/'.$value['video_name']) ?>"  data-content="<?=$value['activity_title']?>" data-caption="<?php if($all_activity_video) echo "Project: ".$value['project_title']."<br>";?><?='Task: '.$value['all_parent_tasks_title']?><br><?='Activity: '.$value['activity_title']?><br><?='Activity progress: '.$value['dataStatus']['activity_progress'].'%'?><br><?=$value['dataStatus']['delayedByLabel'].' '.$value['dataStatus']['taskDelayedBy'].' '?><?=$value['dataStatus']['expectedEndDateLabel'].$value['dataStatus']['expectedEndDate']?><br><?='Uploaded on: '.date('M j,Y', strtotime($value['created_on']))?>" data-fancybox class="videogallery" >	
										<video  class="" >
											<source src="<?= base_url(ACTIVITY_VIDEO.'/'.$value['video_name']) ?>" type="">
										</video>
									</a>
								</div>

								    <?php  $j++; } } ?>

							</div>

									
							<div class="row mb-4">
								<?php if(count($activities_videos) > 7){ ?>	
								<div class="col-md-12 text-center">
									<button class="btn btn-primary text-center view_more_activity" data-project-id="<?=$project_id?>"> View More</button>
								</div>
								<?php } ?>
								

							</div>							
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
			<script src="<?=base_url('/assets/public/js/owl.carousel.min.js');?>"></script>
			<script src="<?=base_url('assets/public/js/jquery.fancybox.min.js') ?>"></script>

		</div>
		<script>
		// fancybox code
			// $(".fancybox").fancybox({
			// 	    aspectRatio : true,
			// 	    'type' : 'image',
			// 	    fitToView : false,
			// 	     buttons: [
			// 	    "slideShow",
			// 	    "thumbs",
			// 	    "zoom",
			// 	    "fullScreen",
			// 	    "close"
			// 	  ],
			// 	  afterShow: function() {
			// 	             var imageWidth = $(".fancybox-slide--current .fancybox-content").width();
			// 	             $(".fancybox-caption__body").css("width", imageWidth);
			// 	        }
				   
			// 	});

			// FUNCTION FOR LOAD MORE ACTIVITY VIDEOS
			var page_no = 0;
			$(document).on("click", ".view_more_activity", function(){
			var project_id =  $(this).attr('data-project-id');
			page_no = page_no + 1;
			var url = "<?=base_url('dashboard/activityvideos');?>";

			$.ajax({
				type: 'POST',
				url: url,
				data:{q:'loadmore',project_id:project_id,page_no:page_no},
				success:function(res){
					var data = JSON.parse(res);
					
					 $(".video-gallery").append(data.html);
					if(!data.more_videos){
						$(".view_more_activity").remove();
					}

					// fancybox	


					$(".videogallery").fancybox({
   
					    aspectRatio : true,   
					    buttons: [
					    "close"
					  ],
					  afterShow: function() {
					             var imageWidth = $(".fancybox-content").width();
					             $(".fancybox-caption__body").css("width", imageWidth);
					        }
					});
				}
			});


			

		});


			$(".videogallery").fancybox({   
			    aspectRatio : true,   
			    buttons: [	    
			    "close"
			  ],
			  afterShow: function() {
			             var imageWidth = $(".fancybox-content").width();
			             $(".fancybox-caption__body").css("width", imageWidth);
			        }
			});

	</script>

</body>
</html>
