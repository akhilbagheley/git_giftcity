<!doctype html>
<html lang="en">
	
	<head>
		
		<meta charset="utf-8" />
		<title>Activity Gallery</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<?php $this->load->view('common/dashhead');?>
		<link rel="stylesheet" href="<?=base_url('assets/public/css/jquery.fancybox.min.css')?>">
		<!-- Summernote css -->
		<link href="<?=base_url('assets/public/css/summernote-bs4.min.css')?>" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="<?=base_url('assets/public/css/jquery.fancybox.min.css');?>"/>
		<link rel="stylesheet" href="<?=base_url('assets/public/css/owl.carousel.min.css')?>"/>
		<link rel="stylesheet" href="<?=base_url('assets/public/css/owl.theme.default.min.css')?>"/>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		
		
		<style>
		.fa-chevron-left:before {
    font-family: fontawesome;
}
			.page-title-box {
			padding-bottom: 0px !important;
			}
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
		
		select#project_id_filter {
		font-size: 11px !important;
		box-shadow: 1px 2px 6px 1px #bbbbbb;
		border: 1px solid #50a5f1 !important;
		border-radius: 5px !important;
		height: 30px;
		background: none !important;
		}
		hr.Projecthr {
		border: 1px solid #ff9f00;
		width: 100%;
		margin: 0px;
		position: absolute;
		top: 9px;
		}
		body[data-layout=horizontal] .page-content{
		padding-top:60px !important;
		}
		.page-title-right {
		z-index: 1;
		background: #f8f8fb;
		}
		.card-body {
		box-shadow: 1px 1px 4px 1px #d4d4d4;
		}
		
		
		.dateImageSlider {
		position: relative;
		border: 2px solid #005caf;
		margin-bottom: 29px;
		border-radius: 10px;
		}
		
		.headingImgSlider {
    position: absolute;
    background: #005caf;
    color: white;
    padding: 4px 10px;
    font-size: 17px;
    border-radius: 13px;
    top: -18px;
    left: 18px;
}
		
		.headingImgSlider h5 {
		color: white;
		margin-bottom: 0px;
		}
		.activityImageAll .owl-stage {
		margin-left: 5px;
		margin-top: 5px;
		margin-bottom: 5px;
		}
		.activityImageAll .card-body.bodyCard {
		background: #f7f7fa !important;
		box-shadow: none;
		}
		
		.dateImageSlider:last-child {
		margin-bottom: 0px;
		}
		.row.borderforimage {
		margin: 0px;
		padding-top: 13px;
		padding-bottom: 10px;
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
		<div class="" style="position: relative;">
		
		<div class="page-title-box d-flex align-items-center justify-content-between" style="padding-bottom: 0px;">
		<h4 class="mb-0 font-size-18" style="background: #f5f5f8;z-index: 1;">Latest Project Images</h4>
		
		<div class="page-title-right">
		<ol class="breadcrumb m-0">
		<li class="breadcrumb-item"><a href="<?=base_url('dashboard/dashboardreporting');?>">Dashboard</a></li>
		
		<li class="breadcrumb-item active"> Latest Project  Images </li>
		</ol>
		</div>
		
		</div>
		<hr class="Projecthr">
		
		</div>
		<!-- end page title -->
		
		<div class="row" style="margin-bottom:10px;justify-content: center;    margin-top: 13px;margin-bottom: 10px;">
		<!-- <div class=""> -->
		
		<select class="form-control col-3" name="project_id" id="project_id_filter">
		<option value="<?=encrypt('0')?>">All Project</option>
		<?php foreach ($usersProject as $key => $project) { ?>
		<option value="<?=encrypt($project->project_id)?>" <?=(encrypt($project->project_id)==$this->uri->segment(3)) ? 'selected' : ''?>><?=$project->project_title?></option>
		<?php } ?>
		</select>
		<!-- </div> -->
		</div>
		
		<!-- Page-content -->
		<div class="row">
		
		<?php // print_data($activities_images); 
		$i = 1;
		if(!empty($activities_images)){
		foreach ($activities_images as $date => $activity) {   ?>
		
		<!-- thumb slider -->
		<div class="col-12 activityImageAll">							
		<div class="card">
		<div class="card-body bodyCard">
		
		<div class="dateImageSlider">	
		<div class="headingImgSlider">
		<h5> <?=$date?> </h5>
		</div>
		
		
		
		
		<div class="row borderforimage">
		<div class="col-md-12">
		
		
		<div class="owl-carousel carousel<?=$i?>">
		<?php if(is_array($activity)){ $j=1; foreach ($activity as $key => $value) { ?>
		
		<div class="item">
		<a href="<?php if($value['image']!=''){echo base_url(ACTIVITY_IMAGE."/".$value['image']);}else{ echo base_url("uploads/aqi_images/".$value['wk0_img']);}?>"
		class="fancybox" data-fancybox="gallery<?=$value['updated_month'].$value['updated_year']?>" 
		data-content="<?php if($value['activity_title']!=''){echo $value['activity_title'];}else{if(!$all_activity_image){echo 'Air Quality Index';}else{echo $value['project_title'];}}?>" 
		
		data-caption="
		<?php if($value['image']!=''){ if($all_activity_image) echo "Project : ".$value['project_title']."<br>";?><?='Task: '.$value['all_parent_tasks_title']?><br><?='Activity: '.$value['activity_title']?><br><?='Activity progress: '.$value['dataStatus']['activity_progress'].'%'?><br><?=$value['dataStatus']['delayedByLabel'].' '.$value['dataStatus']['taskDelayedBy'].' '?><?=$value['dataStatus']['expectedEndDateLabel'].$value['dataStatus']['expectedEndDate']?><br><?='Uploaded on: '.date('M j,Y', strtotime($value['created_on'])) ;} else{ if($all_activity_image) echo "Project : ".$value['project_title']."<br>";?><?='Title: Air Quality Index'?><br><?='Uploaded on: '.date('M j,Y', strtotime($value['created_on']));}?>">
		<img src="<?php if($value['image']!=''){echo base_url(ACTIVITY_IMAGE."/".$value['image']);}else{ echo base_url("uploads/aqi_images/".$value['wk0_img']);}?>" alt="">
		
		</a>
		</div>
		
		<?php if($j > 30){break;}  $j++;	}
		} ?>
		
		</div>
		
		</div>
		<!--<div class="col-md-1">
		
		
		<?php if($activity_total_count > $j){ 
		
		// if($all_activity_image){
		// 	$project_id = 0;
		
		// }else{
		
		// 	$project_id = $value['project_id'];
		
		// }
		
		
		?>
		<div class="row">
		<div class="ml-3">
		<a role='button' data-total-records="<?=$value['activity_total_count']?>" data-slider="carousel<?=$i?>" data-offset="<?=$j?>" class="btn btn-primary text-center view_more_activity" data-project-id="<?=$project_id?>"  data-month="<?=$value['updated_month']?>" data-year="<?=$value['updated_year']?>" title="Load more" > <i class="fa fa-ellipsis-h"></i> </a>
		</div>
		</div>
		<?php } ?>
		
		
		
		</div>-->
		</div>
		
		
		
		
		<!-- <div class="row">
		<div class="col-md-12 text-center">
		<a href="#" class="btn btn-primary text-center"> View More</a>
		
		</div>
		
		
		</div> -->							
		</div>
		</div>
		</div>
		</div>
		<?php $i++; } 
			}else{ ?>
			<div class="card-body message_data text-center" id="show_msg" style="color: #ccc;box-shadow: none !important;">
				<p><i class="fas fa-info-circle fa-4x"></i></p>
                <p>No images available </p>
            </div>
		<?php } ?>
		
		
		
		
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
		$(document).ready(function(){
		$(document).on('change', '#project_id_filter', function(){
		window.location = '<?=base_url("dashboard/activitygallery")?>/'+$('#project_id_filter option:selected').val();
		});
		})
		
		// var owlLoopStatus = false;
		// if(activity_total_count > 5){
		// 	 owlLoopStatus = true;
		// }else{
		// 		owlLoopStatus = false;
		// }
		
		$('.owl-carousel').owlCarousel({
		loop:false,
		margin:12,
		responsiveClass:true,
		autoplay:false,
		nav:true,
		autoplayHoverPause:true,
		responsive:{
		0:{
		items:1,
		nav:true
		},
		600:{
		items:3,
		nav:true
		},
		1000:{
		items:5,
		nav:true,
		
		}
		}
		});
		$( ".owl-prev").html('<i class=" btn btn-primary fa fa-chevron-left"></i>');
		$( ".owl-next").html('<i class=" btn btn-primary fa fa-chevron-right"></i>');
		
		// fancybox code
		
		$(".fancybox").fancybox({
		
		
		aspectRatio : true,
		'type' : 'image',
		fitToView : false,
		buttons: [
		"slideShow",
		"thumbs",
		"zoom",
		"fullScreen",
		"close"
		],
		afterShow: function() {
		var imageWidth = $(".fancybox-slide--current .fancybox-content").width();
		$(".fancybox-caption__body").css("width", imageWidth);
		}
		
		});
		
		// fancybox code
		
		
		// FUNCTION FOR LOAD MORE ACTIVITY IMAGES
		var offset = 0;
		var increase_limit = 30;
		$(document).on("click", ".view_more_activity", function(){
		var project_id =  $("#project_id").val();
		var slider_class =  $(this).attr('data-slider');
		var date_month =  $(this).attr('data-month');
		var date_year =  $(this).attr('data-year');
		var project_id =  $(this).attr('data-project-id');
		var data_total_records =  $(this).attr('data-total-records');
		// alert(data_total_records);
		// offset = offset + 5;
		var e = $(this);
		offset = offset + increase_limit;
		
		
		// alert(5);
		// $("html, body").animate({ scrollTop: $(document).height()-$(window).height() });
		var url = "<?=base_url('dashboard/activitygallery');?>";
		
		$.ajax({
		type: 'POST',
		url: url,
		data:{q:'loadmore',project_id:project_id,offset:offset,date_month:date_month,date_year:date_year},
		success:function(res){
		// $("#image_listing").html('');
		
		//console.log();
		//var res = JSON.parse(res);
		//$('.'+slider_class).html(res['_html']);
		// $("html, body").animate({ scrollTop: $(document).height()-$(window).height() });	
		
		
		// var owlLoopStatus = false;
		// if(data.activity_total_count > 5){
		// 	 owlLoopStatus = true;
		// }else{
		// 		owlLoopStatus = false;
		// }
		// var owl = $('.'+slider_class);
		// owl.data('.'+slider_class).destroy();
		
		
		
		res = JSON.parse(res);
		console.log(res.finalData.length);
		
		
		if ( res.finalData.length == 0) {
		$(e).hide();
		
		}
		
		if (res.load_more) {
		$(e).hide();
		
		}
		
		
		
		// $('#insert').on('click', function () {
		$.each(res.finalData,function(i,v){
		console.log(v, "element");
		console.log(i, "index");
		var element = "<div class='item'><a href='"+v.href+"'  class='fancybox'  data-fancybox='"+v.lightbox+"' data-content='"+v.content+"' data-caption='"+v.title+"'>  <img src='"+v.src+"' ></a> </div>";
		console.log(element, "OUTPUT")
		$('.'+slider_class)
		.trigger('add.owl.carousel', [element])
		.trigger('refresh.owl.carousel');
		})
		var total = $('.'+slider_class).find('.owl-item').length;
		var toBeAddedAfter = (total - 4) ? (total - 4) : 0;
		$('.'+slider_class).trigger("to.owl.carousel", [toBeAddedAfter, 500, true]);
		var allElement = $('.carousel1').find('.owl-item');
		
		$(".fancybox").fancybox({
		
		
		aspectRatio : true,
		'type' : 'image',
		fitToView : false,
		buttons: [
		"slideShow",
		"thumbs",
		"zoom",
		"fullScreen",
		"close"
		],
		afterShow: function() {
		var imageWidth = $(".fancybox-slide--current .fancybox-content").width();
		$(".fancybox-caption__body").css("width", imageWidth);
		}
		
		});
		}
		
		
		});
		
		});
		
		</script>
		<script>
		$(document).on('click','.fancybox-can-zoomIn',function(){		
		$('.fancybox-caption__body').show();
		});
		$(document).on('click','.fancybox-can-pan',function(){
		$('.fancybox-caption__body').hide();
		});
		</script>
		
		
		
		
		
		
		</body>
		</html>
				