<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<title>User-Dashboard</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta content="" name="description" />
	<meta content="pwc" name="author" />
	<!-- App favicon -->
	<link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
	<link rel="stylesheet" href="<?=base_url('assets/public/css/theme1.css');?>"/>
	<link rel="stylesheet" href="<?=base_url('assets/public/css/owl.carousel.min.css');?>"/>
	<link rel="stylesheet" href="<?=base_url('assets/public/css/owl.theme.default.min.css');?>"/>
	<link rel="stylesheet" href="<?=base_url('assets/public/css/lightbox.min.css');?>"/>


	<?php $this->load->view('common/dashhead');?>
	<?php $this->load->view('common/cvdashheader');?>
	<style type="text/css">

		.task_table_list thead tr th:nth-child(2) {
			width: 20%;
		}
		.project{ background: #fff; }

		.card-header[aria-expanded="true"] h5 a i:before{transform: rotate(-180deg);}
		.card-header h5 a i:before{transition: 0.5s;display: inline-block;}
		.container-fluid{ max-width: 100%!important; }
		.card-header.stage, .card-header.track{background: none;}
		.card-header.stage h5 a{ background: #556ee6; padding: .30rem 1.25rem; font-size: 15px;}
		.card-header.track h5 a{ font-size: 15px; color:#e56b15; }
		.task_table_list thead tr th:nth-child(6), .task_table_list thead tr th:nth-child(5) {
			width: 15%;}
			.projectNameSelect{
				background: #ffffff;
				border: 1px solid #ccc !important;
				border-radius: 4px !important;
				margin-left: 0 !important;
				width: 100% !important;
			}
			.w20{
				width: 20%;
			}


			.main-block div{background: #f7f7f7;
				position: absolute;
				/*top: -34px;*/
				top: -87px;
				/*width: 196px;*/
				width: 275px;
				padding: 7px;
				left: 5px;
				border-radius: 4px;
				/*height: 194px;*/
			}

			/*.bg-danger{background:#ef5252 !important;}*/
			select {
				text-align: center;
				text-align-last: center;
				/* webkit*/
			}
			option {
				text-align: left;
				/* reset to left*/
			}

			.item a {
				position: relative;
				display: block;
			}

			.item a:before{
				content: attr(data-content);
				position: absolute;
				background: #fff;
				opacity: 0;
				transition: 0.5s;
				position: absolute;
				background: #38383866;
				padding: 20px;
				margin: 51px 10px;
				bottom: 0;
				top: 0;
				color: #fff;
				text-align: center;
				font-size: 12px;
				overflow: hidden;
				min-width: 184px;
			}

			.item:hover a:before {
				opacity: 1;

			}
			.owl-nav{
				position: absolute;
				top: 37%;
				right: 0;
				left: 0;
				height: 0;
			}
			.owl-next{right: 0;
				position: absolute;
			}

			.item a img {
				height: 200px;
				width: 200px;
			}

			span i.fa-user-cog {
				/* position: absolute; */
				/*margin-right: 0 !important;*/
				/* right: 0; */
				background: #ffffff;
				padding: 5px;
				border-radius: 50px;
				width: 22px;
				height: 22px;
				font-size: 11px;
				line-height: 11px;
				/* bottom: 5px; */
				color: #546ee5;
			}
			body[data-layout=horizontal] .page-content{
				margin-top: 50px;
			}
			.card.boxshadow .boxshadow{

				background: linear-gradient(
					90deg
					, #00000047, #00000000, #00000047);

			}

			/*bhavika 23-02-21*/
			/*.bs-wizard {margin-top: 40px;}*/

			/*Form Wizard*/
			.bs-wizard {border-bottom: solid 1px #e0e0e0; padding: 0 0 10px 0;}
			.bs-wizard > .bs-wizard-step {padding: 0; position: relative;}
			.bs-wizard > .bs-wizard-step + .bs-wizard-step {}
			.bs-wizard > .bs-wizard-step .bs-wizard-stepnum {color: #595959; font-size: 16px; margin-bottom: 5px;}
			.bs-wizard > .bs-wizard-step .bs-wizard-info {color: #999; font-size: 14px;margin-top: 35px;margin-left: 15px;margin-right: 15px;}
			.bs-wizard > .bs-wizard-step > .bs-wizard-dot {position: absolute; width: 40px; height: 40px; display: block; background: #fbe8aa; top: 45px; left: 50%; margin-top: -15px; margin-left: -15px; border-radius: 50%;} 
			.bs-wizard > .bs-wizard-step > .bs-wizard-dot:after {content: ''; width: 23px; height: 23px; background: #fbbd19; border-radius: 50px; position: absolute; top: 8px; left: 8px;font-family: 'Font Awesome 5 Free';font-weight: 900;color: #fff;text-align: center;padding-top: 2px;font-size: 13px;} 
			.bs-wizard > .bs-wizard-step > .progress {position: relative; border-radius: 0px; height: 3px; box-shadow: none; margin: 20px 0;}
			.bs-wizard > .bs-wizard-step > .progress > .progress-bar {width:0px; box-shadow: none; background: #fbe8aa;}
			.bs-wizard > .bs-wizard-step.complete > .progress > .progress-bar {width:100%;}
			.bs-wizard > .bs-wizard-step.active > .progress > .progress-bar {width:100%;}
			.bs-wizard > .bs-wizard-step:first-child.active > .progress > .progress-bar {width:0%;}
			.bs-wizard > .bs-wizard-step:last-child.active > .progress > .progress-bar {width: 100%;}
			.bs-wizard > .bs-wizard-step.disabled > .bs-wizard-dot {background-color: #f5f5f5;}
			.bs-wizard > .bs-wizard-step.disabled > .bs-wizard-dot:after {opacity: 0;}
			.bs-wizard > .bs-wizard-step:first-child  > .progress {left: 50%; width: 50%;}
			.bs-wizard > .bs-wizard-step:last-child  > .progress {width: 50%;}
			.bs-wizard > .bs-wizard-step.disabled a.bs-wizard-dot{ pointer-events: none; }

			.bs-wizard > .bs-wizard-step.complete > .bs-wizard-dot{
				background: #6ec46eb3;
			}
			.bs-wizard > .bs-wizard-step.complete > .bs-wizard-dot:after{
				background: #079b07;
				content: '\f00c';
			}
			.bs-wizard > .bs-wizard-step.notStarted > .bs-wizard-dot:after{
				background: #dc3d3d;
				content: '\f2f1';
			}
			.bs-wizard > .bs-wizard-step.notStarted > .bs-wizard-dot{
				background: #f753538f;
			}
			.bs-wizard > .bs-wizard-step.notStarted > .progress > .progress-bar {
				width: 100%;
			}

			.bs-wizard > .bs-wizard-step.active > .bs-wizard-dot:after{
				/*background: #079b07;*/
				content: '\f013';
				animation: rotation 2s infinite linear;
			}
			@keyframes rotation {
				from {
					transform: rotate(0deg);
				}
				to {
					transform: rotate(359deg);
				}
			}
			.bs-wizard > .bs-wizard-step.active > .bs-wizard-info{
				position: relative;
			}
			.bs-wizard > .bs-wizard-step.active > .bs-wizard-info::before{
				content: '';
				position: absolute;
				background: url('<?php echo base_url('assets/public/images/arrow.png');?>');
				bottom: -55px;
				left: 50%;
				/* right: 0; */
				background-size: auto;
				background-repeat: no-repeat;
				width: 14%;
				height: 37%;
				z-index: 9;
				transform: translate(-50%, -50%);
				filter: contrast(0.5);
			}
			span.dateStatus{
				/*display: grid;*/
				/*margin-bottom: 4px;*/
				font-size: 12px;
			}
			span.totalTask{
				font-size: 12px;
			}
			/*END Form Wizard*/

			.progress1{
				width: 130px;
				height: 130px;
				line-height: 130px;
				background: none;
				margin: 0 auto;
				box-shadow: none;
				position: relative;
			}
			.progress1:after{
				content: "";
				width: 100%;
				height: 100%;
				border-radius: 50%;
				border: 12px solid #fff;
				position: absolute;
				top: 0;
				left: 0;
			}
			.progress1 > span{
				width: 50%;
				height: 100%;
				overflow: hidden;
				position: absolute;
				top: 0;
				z-index: 1;
			}
			.progress1 .progress-left{
				left: 0;
			}
			.progress1 .progress-bar{
				width: 100%;
				height: 100%;
				background: none;
				border-width: 12px;
				border-style: solid;
				position: absolute;
				top: 0;
			}
			.progress1 .progress-left .progress-bar{
				left: 100%;
				border-top-right-radius: 80px;
				border-bottom-right-radius: 80px;
				border-left: 0;
				-webkit-transform-origin: center left;
				transform-origin: center left;
			}
			.progress1 .progress-right{
				right: 0;
			}
			.progress1 .progress-right .progress-bar{
				left: -100%;
				border-top-left-radius: 80px;
				border-bottom-left-radius: 80px;
				border-right: 0;
				-webkit-transform-origin: center right;
				transform-origin: center right;
				animation: loading-1 1.8s linear forwards;
			}
			.progress1 .progress-value{
				width: 90%;
				height: 90%;
				border-radius: 50%;
				background: #44484b;
				font-size: 24px;
				color: #fff;
				line-height: 115px;
				text-align: center;
				position: absolute;
				top: 5%;
				left: 5%;
			}
			.progress1.blue .progress-bar{
				border-color: #4f66d5;
			}
			.progress1.blue .progress-left .progress-bar{
				animation: loading-2 1.5s linear forwards 1.8s;
			}
			.progress1.gray .progress-bar{
				/*border-color: #8c8c8c;*/
				border-color: #eb4444;
			}
			.progress1.gray .progress-left .progress-bar{
				animation: loading-3 1s linear forwards 1.8s;
			}
			.progress1.red .progress-bar{
				border-color: #8c8c8c;
			}
			.progress1.red .progress-left .progress-bar{
				animation: loading-4 0.4s linear forwards 1.8s;
			}
			.progress1.green .progress-bar{
				/*border-color: #1abc9c;*/
				border-color: #54af80;
			}
			.progress1.green .progress-left .progress-bar{
				animation: loading-5 1.2s linear forwards 1.8s;
			}
			@keyframes loading-1{
				0%{
					-webkit-transform: rotate(0deg);
					transform: rotate(0deg);
				}
				100%{
					-webkit-transform: rotate(180deg);
					transform: rotate(180deg);
				}
			}
			@keyframes loading-2{
				0%{
					-webkit-transform: rotate(0deg);
					transform: rotate(0deg);
				}
				100%{
					-webkit-transform: rotate(14deg);
					transform: rotate(14deg);
				}
			}
			@keyframes loading-3{
				0%{
					-webkit-transform: rotate(0deg);
					transform: rotate(0deg);
				}
				100%{
					-webkit-transform: rotate(10deg);
					transform: rotate(10deg);
				}
			}
			@keyframes loading-4{
				0%{
					-webkit-transform: rotate(0deg);
					transform: rotate(0deg);
				}
				100%{
					-webkit-transform: rotate(10deg);
					transform: rotate(10deg);
				}
			}
			@keyframes loading-5{
				0%{
					-webkit-transform: rotate(0deg);
					transform: rotate(0deg);
				}
				100%{
					-webkit-transform: rotate(70deg);
					transform: rotate(70deg);
				}
			}
			@media only screen and (max-width: 990px){
				.progress1{ margin-bottom: 20px; }
			}
			.progress1 .progress-bar{
				background: transparent !important;
			}

			.stageTaskDetail{
				padding-left: 0;
				list-style: none;
				text-align: left;
				margin-top: 15px;
			}
			.stageTaskDetail li{
				padding-bottom: 5px;
				border-bottom: 1px solid #ccc;
				margin-bottom: 5px;
			}
			.stageTaskDetail li:last-child{
				border-bottom: 0;
			}



			/*===== Not The CSS :P =====*/
/*@import url('https://fonts.googleapis.com/css?family=Open+Sans:400,700');
body {
	background: rgb(35, 51, 64);
}
h1 {
	font-family: 'Open Sans';
	color: rgb(255, 255, 255);
	text-align: center;
	margin: 50px 0 -80px;
}
a {
	font-family: 'Open Sans';
	color: rgb(255, 255, 255);
	margin: 50px 0 -80px;
	text-align: center;
	width: 100%;
	font-size: 12px;
	text-decoration: none;
	}*/
	.wrapper{
		position: relative;
		top: 0;
		width: auto;
	}
/*.center {
	left: 50%;
	-webkit-transform: translate( -50% );
	-ms-transform: translate( -50% );
	transform: translate( -50% );
	}*/

	/*===== The CSS =====*/
	.progress1{
		width: 110px;
		height: 110px;
		/*top: -15px;*/
	/*width: 200px;
	height: 280px;*/
}
.progress1 .track, .progress1 .fill{
	fill: rgba(0, 0, 0, 0);
	stroke-width: 9;
	transform: rotate(90deg)translate(0px, -80px);
}
.progress1 .track{
	/*stroke: rgb(56, 71, 83);*/
	stroke: #eee
}
.progress1 .fill {
	stroke: rgb(255, 255, 255);
	stroke-dasharray: 219.99078369140625;
	stroke-dashoffset: -219.99078369140625;
	transition: stroke-dashoffset 1s;
}
.progress1.blue .fill {
	/*stroke: rgb(104, 214, 198);*/
	stroke: rgb(78 101 212);
}
.progress1.green .fill {
	/*stroke: rgb(186, 223, 172);*/
	stroke: rgb(82 171 125);
}
.progress1.gray .fill {
	/*stroke: rgb(186, 223, 172);*/
	stroke: rgb(43 48 53);
}
.progress1.red .fill {
	/*stroke: rgb(186, 223, 172);*/
	stroke: rgb(203 88 88);
}
.progress1 .value, .progress1 .text {
	/*font-family: 'Open Sans';*/
	fill: rgb(105 105 105);
	text-anchor: middle;
}
.progress1 .text {
	font-size: 12px;
}
.noselect {
	-webkit-touch-callout: none;
	-webkit-user-select: none;
	-khtml-user-select: none;
	-moz-user-select: none;
	-ms-user-select: none;
	user-select: none;
	cursor: default;
}

.projectSummHead{
	margin-bottom: 0;
	padding: 6px 15px;
	border-top-left-radius: 20px;
	border-top-right-radius: 20px;
	border: 1px solid #0b0c7b;
	background: #0b0d77;
	color: #fff;
	font-size: 20px;
	display: inline-block;
}
#upcoming-task .card.boxshadow, #BoxTaskActivity .card.boxshadow{
	margin-bottom: 0;
}
#upcoming-task .card-body.p-2.text-center {
	min-height: 178px;
}
#BoxTaskActivity .card-body.p-2.text-center{
	min-height: 193px;
}
.bs-wizard-info.text-center .card-body.p-2.text-center{
	min-height: auto !important;
}
.summaryHead{
	min-height: 30px;
}
#page-topbar{
	background-image: linear-gradient(#3435f75c, #0b0c7900);
}

.scroll-top.animated-element {
	position: fixed;
	visibility: visible;
	display: block;
	width: 40px;
	padding: 0;
	/* padding: 10px 0; */
	background: rgb(12 13 125);
	right: 30px;
	bottom: 30px;
	text-align: center;
	z-index: 2;
	-webkit-transition: background 0.2s ease 0s;
	-moz-transition: background 0.2s ease 0s;
	transition: background 0.2s ease 0s;
	height: 40px;
	line-height: 40px;
}
.template-arrow-vertical-3::before {
	font-family: 'Font Awesome 5 Free';
	font-weight: 900;
	content: "\f106";
	font-size: 22px;
}
.scroll-top:before {
	font-size: 25px;
	color: #FFF;
}
.stageTaskDetails{
	margin-bottom: 0;
	min-height: 87px;
}
.stageTaskDetails li{
	display: block;
	text-align: left;
	border-bottom: 1px dashed #e1e1e1;
}
.stageTaskDetails li:last-child{
	border-bottom: 0;
	margin-right: .5rem !important;
}
.stageTaskDetails li strong{
	float: right;
}
.stagetaskReport{
	margin-top: 30px;
}

/*bhavika*/
.highlights_info .project_icon{
	width: 50px;float: left;
}
.highlights_info .project_name{
	float: left;width: 78%;margin-left: 15px;margin-top: 5px;

}
.projectDetailsNew{ 
	box-shadow: 0 0px 7px 0 rgb(0 0 0 / 4%), 0 0px 15px 0 rgb(218 218 218 / 8%);
	/*-webkit-box-shadow: 0 15px 30px 0 rgb(0 0 0 / 11%), 0 5px 15px 0 rgb(0 0 0 / 8%);
	box-shadow: 0 15px 30px 0 rgb(0 0 0 / 11%), 0 5px 15px 0 rgb(0 0 0 / 8%);*/
	-webkit-transition: all 0.3s ease-in-out;
	-moz-transition: all 0.3s ease-in-out;
	-o-transition: all 0.3s ease-in-out;
	transition: all 0.3s ease-in-out;
	background: #fff;
}
.projectDetailsNew:hover{
	box-shadow: 0 0.75rem 1.5rem rgb(18 38 63 / 11%) !important;
}

.project_name small{
	font-size: 18px;
	font-weight: 700;
}
.project_name h5{
	    font-weight: 400;
}
.project_icon .avatar-sm img{
	width: 45px;
	position: relative;
	top: 4px;
}

.dataCount a{
	background: #ffe8e8;
    border: 1px dashed #fae8e8;
    padding: 4px 8px;
    border-radius: 20px;
    position: relative;
        top: 10px;
    font-weight: 600;
    font-size: 20px;
}
.highlights_info{
	    /*background: #5b5b7a;*/
	    position: relative;
	    background: url('https://www.theleaflet.in/wp-content/uploads/2020/04/Central-Vista-Project.png');
	    background-size: cover;
	    background-attachment: fixed;
}
.projectSnapshots{
	background: #5b5b7a;
}
.highlights_info::before{
position: absolute;
content: '';
top: 0;
left: 0;
width: 100%;
height: 100%;
background: #0000008f;
}
.highlights_info .card-title{
	color: #fff;
	    font-size: 20px;
	    position: relative;
}

.h2-bg{
    margin: 0 0;
    background: repeating-linear-gradient(
        -45deg,
        #0c0d7d,
        #0c0d7d 2px,
        #ffffff03 3px,
        #ffffff0a 8px
);
}
.h2-bg-white{
    background: #f8f8fb;
    padding: 1px 12px;
        font-size: 20px;
}
.projectDetailsNew{
	border-radius: 6px;
    display: flow-root;
    padding: 8px;
}


#ActivityImageSlider .owl-nav {
    position: absolute;
    top: 37%;
    right: 0;
    left: 0;
    height: 0;
}


</style>
</head>
<body>

	<!-- ============================================================== -->
	<!-- Start right Content here -->
	<!-- ============================================================== -->
	<div class="main-content">


		<div class="page-content">
			<!-- <div class="se-pre-con"></div> -->
			<div class="container-fluid" style="max-width: 100% !important">

				<!-- breadcrum -->

					<!-- <div class="row">
						<div class="col-12">
							<div class="page-title-box row d-flex align-items-center justify-content-between mb-2">
								<div class="col-4">
									<h4 class="mb-0 font-size-18" style="display: none">Dashboard<br><small><span class="project-title-text"></span></small></h4>

								</div>

							<div class="col-4 page-title-right text-right">
								<ol class="breadcrumb m-0 text-right" style="float: right">
									<li class="breadcrumb-item"><a href="<?=base_url()?>">Home</a></li>
									<li class="breadcrumb-item">Dashboard</li>


								</ol>
							</div>
						</div>
					</div>
				</div> -->

				<!-- breadcrum -->
				<div class="row">
					<div class="col-md-12">
						<!-- <div class="card">
                			<div class="card-body highlights_info"> -->
                				<!-- <h4 class="card-title mb-4">Central Vista Snapshots</h4> -->
						<div class="row justify-content-center">
							<div class="col-md-12">
								<!-- <h4 class="card-title mb-4" style="background: #0c0c7d;color: #fff;padding: 8px;text-align: center;font-size: 20px;">Central Vista Snapshots</h4> -->
								<h4 class="card-title mb-4 h2-bg text-center"><span class="h2-bg-white">Central Vista Snapshot</span></h4>
							</div>
							<div class="col-md-4">
                        <div class="card card-block card-stretch card-height">
                        	<div class="card-body" style="padding: 10px;">
                        		<a href="javascript:void(0)"><div class="top-block-one d-flex align-items-center justify-content-between">
                        			<div class=" icon iq-icon-box-2 mr-2 rounded">
                        				<img src="<?php echo base_url('assets/public/images/briefing.png');?>" style="width: 47px;" alt="">
                        				<!-- <svg width="36" height="48" viewBox="0 0 36 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                        					<path d="M9.10495 33.9964C8.29026 33.1817 8.71495 33.4114 6.74995 32.8855C5.85838 32.6464 5.07463 32.1871 4.36588 31.6367L0.112441 42.0655C-0.299122 43.0752 0.469629 44.1721 1.559 44.1308L6.4987 43.9424L9.8962 47.5311C10.6462 48.3224 11.9624 48.0758 12.374 47.0661L17.2537 35.1017C16.2375 35.668 15.1096 35.9999 13.9434 35.9999C12.1153 35.9999 10.3978 35.2883 9.10495 33.9964V33.9964ZM35.8875 42.0655L31.634 31.6367C30.9253 32.188 30.1415 32.6464 29.25 32.8855C27.2746 33.4142 27.7078 33.1836 26.895 33.9964C25.6021 35.2883 23.8837 35.9999 22.0556 35.9999C20.8893 35.9999 19.7615 35.6671 18.7453 35.1017L23.625 47.0661C24.0365 48.0758 25.3537 48.3224 26.1028 47.5311L29.5012 43.9424L34.4409 44.1308C35.5303 44.1721 36.299 43.0742 35.8875 42.0655V42.0655ZM24.6562 31.8749C26.0887 30.4171 26.2528 30.5427 28.2928 29.9867C29.595 29.6314 30.6131 28.5955 30.9618 27.2699C31.6631 24.6074 31.4812 24.9289 33.3946 22.9808C34.3481 22.0105 34.7203 20.5958 34.3715 19.2702C33.6712 16.6096 33.6703 16.9808 34.3715 14.3174C34.7203 12.9917 34.3481 11.5771 33.3946 10.6067C31.4812 8.65862 31.6631 8.97925 30.9618 6.31768C30.6131 4.99206 29.595 3.95612 28.2928 3.60081C25.679 2.88737 25.994 3.07393 24.0787 1.12487C23.1253 0.154558 21.735 -0.225129 20.4328 0.130183C17.82 0.842683 18.1846 0.843621 15.5671 0.130183C14.2649 -0.225129 12.8746 0.153621 11.9212 1.12487C10.0078 3.073 10.3228 2.88737 7.70807 3.60081C6.40588 3.95612 5.38776 4.99206 5.03901 6.31768C4.33869 8.97925 4.51963 8.65862 2.60619 10.6067C1.65275 11.5771 1.27963 12.9917 1.62932 14.3174C2.32963 16.9761 2.33057 16.6049 1.62932 19.2692C1.28057 20.5949 1.65275 22.0096 2.60619 22.9808C4.51963 24.9289 4.33776 24.6074 5.03901 27.2699C5.38776 28.5955 6.40588 29.6314 7.70807 29.9867C9.8062 30.5586 9.96276 30.4686 11.3437 31.8749C12.584 33.1377 14.5162 33.3636 16.0068 32.4205C16.6029 32.0421 17.2944 31.8411 18.0004 31.8411C18.7065 31.8411 19.3979 32.0421 19.994 32.4205C21.4837 33.3636 23.4159 33.1377 24.6562 31.8749ZM9.15557 16.4961C9.15557 11.5246 13.1156 7.49425 18 7.49425C22.8843 7.49425 26.8443 11.5246 26.8443 16.4961C26.8443 21.4677 22.8843 25.498 18 25.498C13.1156 25.498 9.15557 21.4677 9.15557 16.4961V16.4961Z" fill="#4788ff"></path>
                        				</svg> -->
                        			</div>
                        			<div class="" style="position: relative;left: -67px;">
                        				<h4 style="margin-bottom: 2px;font-size: 17px;font-weight: 400;">Total no. of Projects Underway: <span style="font-weight: 700;">7</span></h4>
                        				<span class="mb-0" style="border-right: 1px solid #ccc;padding-right: 5px;font-size: 18px;font-weight: 700;color: #546de4;letter-spacing: .77px;">Ontime: 4</span>
                        				<span class="mb-0" style="font-size: 18px;font-weight: 700;color: #fa6f57;letter-spacing: .77px;">Delayed: 2</span>
                        			</div>
                        		</div></a>
                        	</div>
                        </div>
                    </div>
							<div class="col-md-4">
						<div class="card card-block card-stretch card-height">
							<div class="card-body" style="padding: 10px;">
								<div class="top-block-one d-flex align-items-center justify-content-between">
									<div class=" icon iq-icon-box-2 mr-2 rounded">
										<svg width="36" height="48" viewBox="0 0 36 48" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M9.10495 33.9964C8.29026 33.1817 8.71495 33.4114 6.74995 32.8855C5.85838 32.6464 5.07463 32.1871 4.36588 31.6367L0.112441 42.0655C-0.299122 43.0752 0.469629 44.1721 1.559 44.1308L6.4987 43.9424L9.8962 47.5311C10.6462 48.3224 11.9624 48.0758 12.374 47.0661L17.2537 35.1017C16.2375 35.668 15.1096 35.9999 13.9434 35.9999C12.1153 35.9999 10.3978 35.2883 9.10495 33.9964V33.9964ZM35.8875 42.0655L31.634 31.6367C30.9253 32.188 30.1415 32.6464 29.25 32.8855C27.2746 33.4142 27.7078 33.1836 26.895 33.9964C25.6021 35.2883 23.8837 35.9999 22.0556 35.9999C20.8893 35.9999 19.7615 35.6671 18.7453 35.1017L23.625 47.0661C24.0365 48.0758 25.3537 48.3224 26.1028 47.5311L29.5012 43.9424L34.4409 44.1308C35.5303 44.1721 36.299 43.0742 35.8875 42.0655V42.0655ZM24.6562 31.8749C26.0887 30.4171 26.2528 30.5427 28.2928 29.9867C29.595 29.6314 30.6131 28.5955 30.9618 27.2699C31.6631 24.6074 31.4812 24.9289 33.3946 22.9808C34.3481 22.0105 34.7203 20.5958 34.3715 19.2702C33.6712 16.6096 33.6703 16.9808 34.3715 14.3174C34.7203 12.9917 34.3481 11.5771 33.3946 10.6067C31.4812 8.65862 31.6631 8.97925 30.9618 6.31768C30.6131 4.99206 29.595 3.95612 28.2928 3.60081C25.679 2.88737 25.994 3.07393 24.0787 1.12487C23.1253 0.154558 21.735 -0.225129 20.4328 0.130183C17.82 0.842683 18.1846 0.843621 15.5671 0.130183C14.2649 -0.225129 12.8746 0.153621 11.9212 1.12487C10.0078 3.073 10.3228 2.88737 7.70807 3.60081C6.40588 3.95612 5.38776 4.99206 5.03901 6.31768C4.33869 8.97925 4.51963 8.65862 2.60619 10.6067C1.65275 11.5771 1.27963 12.9917 1.62932 14.3174C2.32963 16.9761 2.33057 16.6049 1.62932 19.2692C1.28057 20.5949 1.65275 22.0096 2.60619 22.9808C4.51963 24.9289 4.33776 24.6074 5.03901 27.2699C5.38776 28.5955 6.40588 29.6314 7.70807 29.9867C9.8062 30.5586 9.96276 30.4686 11.3437 31.8749C12.584 33.1377 14.5162 33.3636 16.0068 32.4205C16.6029 32.0421 17.2944 31.8411 18.0004 31.8411C18.7065 31.8411 19.3979 32.0421 19.994 32.4205C21.4837 33.3636 23.4159 33.1377 24.6562 31.8749ZM9.15557 16.4961C9.15557 11.5246 13.1156 7.49425 18 7.49425C22.8843 7.49425 26.8443 11.5246 26.8443 16.4961C26.8443 21.4677 22.8843 25.498 18 25.498C13.1156 25.498 9.15557 21.4677 9.15557 16.4961V16.4961Z" fill="#4788ff"></path>
										</svg>
									</div>
									<div class="" style="position: relative;left: 0;">
										<h4 style="margin-bottom: 2px;font-size: 17px;font-weight: 400;">Best Perfoming Project</h4>
										<span class="mb-0" style="font-size: 18px;font-weight: 700;color: #54af80;letter-spacing: .77px;">New Parliament Building</span>
									</div>
                                    <!-- <h4 style="margin-left: -43px;margin-top: -15px;">Best Perfoming Project</h4>
                                    	<p>New Parliament Building</p> -->
                                    	<a href="javascript:void(0)" data-toggle="tooltip" title="Actual Progress: 7.11%; Required Progress: 7.57%; Difference: 0.46%; Expected End Date: Oct 15,2022" data-placement="right" class="text-primary"> Know More <i class="fas fa-info-circle" style="font-size: 15px;"></i></a>
                                    </div>

                                <!-- <div class="mt-4">
                                    <h3>4,043</h3>
                                    <span class="mb-0">Google Ads Clicks</span>
                                </div> -->
                            </div>
                        </div>
                    </div>
                    <!-- </div>
                </div> -->
            </div>
                    </div>
                </div>

                <div class="row">
                	<div class="col-lg-12">
                		<div class="card mb-0">
                			<div class="card-body highlights_info">
                				<h4 class="card-title mb-4">Highlights</h4>
                				<div class="row">

                					<div class="col-md-6">
                                        	<div class="projectDetailsNew">
                                        		<div class="project_icon">
                                        			<div class="avatar-sm">
                                        				<img src="<?php echo base_url('assets/public/images/updated.png');?>" alt="">
                                                        <!-- <span class="avatar-title rounded-circle bg-primary bg-soft text-primary font-size-24">
                                                            <i class="bx bxs-file-doc"></i>
                                                        </span> -->
                                                    </div>
                                                </div>
                                                <div class="project_name">
                                                	<h5 class="font-size-17 mb-1"><a href="#" class="text-dark">Project with max. completed activities (in %)</a></h5>
                                                	<small>Central Vista Avenue</small>
                                                </div>
                                                <div class="dataCount">
                                                    <div class="text-center">
                                                        <a href="#" class="text-dark">60%</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                					<div class="col-md-6">
                                        	<div class="projectDetailsNew">
                                        		<div class="project_icon">
                                        			<div class="avatar-sm">
                                        				<img src="<?php echo base_url('assets/public/images/edit.png');?>" alt="">
                                                        <!-- <span class="avatar-title rounded-circle bg-primary bg-soft text-primary font-size-24">
                                                            <i class="bx bxs-file-doc"></i>
                                                        </span> -->
                                                    </div>
                                                </div>
                                                <div class="project_name">
                                                	<h5 class="font-size-17 mb-1"><a href="#" class="text-dark">Project with max. updated activities in last 7 Days (in %)</a></h5>
                                                	<small>Africa Avenue</small>
                                                </div>
                                                <div class="dataCount">
                                                    <div class="text-center">
                                                        <a href="#" class="text-dark">08%</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-6 mt-3">
                                        	<div class="projectDetailsNew">
                                        		<div class="project_icon">
                                        			<div class="avatar-sm">
                                        				<img src="<?php echo base_url('assets/public/images/gallery.png');?>" alt="">
                                                        <!-- <span class="avatar-title rounded-circle bg-primary bg-soft text-primary font-size-24">
                                                            <i class="bx bxs-file-doc"></i>
                                                        </span> -->
                                                    </div>
                                                </div>
                                                <div class="project_name">
                                                	<h5 class="font-size-17 mb-1"><a href="#" class="text-dark">Project with max. uploaded photograph in last 7 Days</a></h5>
                                                	<small>GPOA-2 KG Marg</small>
                                                </div>
                                                <div class="dataCount">
                                                    <div class="text-center">
                                                        <a href="#" class="text-dark">20</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                					<div class="col-md-6 mt-3" style="">
                						<div class="projectDetailsNew">
                							<div class="project_icon">
                								<div class="avatar-sm">
                									<img src="<?php echo base_url('assets/public/images/clock.png');?>" alt="">
                                                        <!-- <span class="avatar-title rounded-circle bg-primary bg-soft text-primary font-size-24">
                                                            <i class="bx bxs-file-doc"></i>
                                                        </span> -->
                                                    </div>
                                                </div>
                                                <div class="project_name">
                                                	<h5 class="font-size-17 mb-1"><a href="#" class="text-dark">Project with max. delayed activities (in %)</a></h5>
                                                	<small>New Parliament Building</small>
                                                </div>
                                                        <div class="dataCount">
                                                            <div class="text-center">
                                                                <a href="#" class="text-dark">50%</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mt-3" style="">
                                                	<div class="projectDetailsNew">
                                                		<div class="project_icon">
                                                			<div class="avatar-sm">
                                                				<img src="<?php echo base_url('assets/public/images/critical-delay.png');?>" alt="">
                                                        <!-- <span class="avatar-title rounded-circle bg-primary bg-soft text-primary font-size-24">
                                                            <i class="bx bxs-file-doc"></i>
                                                        </span> -->
                                                    </div>
                                                </div>
                                                <div class="project_name">
                                                	<h5 class="font-size-17 mb-1"><a href="#" class="text-dark">Project with max.  delayed critical activities (in %)</a></h5>
                                                	<small>Janpath Actiivity Program</small>
                                                </div>
                                                <div class="dataCount">
                                                    <div class="text-center">
                                                        <a href="#" class="text-dark">25%</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        

                                        <div class="col-md-6 mt-3">
                                        	<div class="projectDetailsNew">
                                        		<div class="project_icon">
                                        			<div class="avatar-sm">
                                        				<img src="<?php echo base_url('assets/public/images/calendar.png');?>" alt="">
                                                        <!-- <span class="avatar-title rounded-circle bg-primary bg-soft text-primary font-size-24">
                                                            <i class="bx bxs-file-doc"></i>
                                                        </span> -->
                                                    </div>
                                                </div>
                                                <div class="project_name">
                                                	<h5 class="font-size-17 mb-1"><a href="#" class="text-dark">Project with min. activities updation in last 7 Days</a></h5>
                                                	<small>KG Marg</small>
                                                </div>
                                                <div class="dataCount">
                                                    <div class="text-center">
                                                        <a href="#" class="text-dark">12</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    </div>

                                </div>
                                <span style="display: block;text-align: right;color: #ed4848;font-size: 12px;">Numbers / %age highlighted in circular shape gives corresponding value of the parameter</span>
                            </div>

                        </div>



                        <div class="row">
                        	<div class="col-md-12 mt-4">
								<h4 class="card-title mb-4 h2-bg text-center"><span class="h2-bg-white">Project Wise Snapshot</span></h4>
							</div>
                        	<div class="col-md-12">
                        		<div class="page-title-box row d-flex align-items-center justify-content-center mb-2"> 
							<div class=" col-4 form-group bmd-form-group mb-0 w20 text-center">
							   <select class="form-control projectNameSelect" name="project_id" id="project_id" onchange="loadAjaxData()" style="font-size: 17px; font-weight: 700;">
								  <option value="" selected>----Select Project----</option>
									<option value="1" selected="selected">New Parliament Building</option>  
							   </select>
							   <span>Select project name from the dropdown to view details</span>
							</div>
		               </div>
                        	</div>
                        </div>

                        <div class="row">
                	<div class="col-lg-12">
                		<div class="card">
                			<div class="card-body highlights_info projectSnapshots">
                				<!-- <h4 class="card-title mb-4">Project wise Snapshot</h4> -->
                				<div class="row">

                					<div class="col-md-6">
                                        	<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                        		<div class="project_icon">
                                        			<div class="avatar-sm">
                                        				<img src="<?php echo base_url('assets/public/images/schedule.png');?>" alt="">
                                                    </div>
                                                </div>
                                                <div class="project_name">
                                                	<h5 class="font-size-17 mb-1 mt-2"><a href="#" class="text-dark">Air Quality Index (AQI) at the project site in last 7 Days</a></h5>
                                                </div>
                                                <div class="dataCount">
                                                    <div class="text-center">
                                                        <a href="#" class="text-dark">350</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                        	<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                        		<div class="project_icon">
                                        			<div class="avatar-sm">
                                        				<img src="<?php echo base_url('assets/public/images/calendar.png');?>" alt="">
                                                        <!-- <span class="avatar-title rounded-circle bg-primary bg-soft text-primary font-size-24">
                                                            <i class="bx bxs-file-doc"></i>
                                                        </span> -->
                                                    </div>
                                                </div>
                                                <div class="project_name">
                                                	<h5 class="font-size-17 mb-1 mt-2"><a href="#" class="text-dark">Project Progress (in %)</a></h5>
                                                	<!-- <small>KG Marg</small> -->
                                                </div>
                                                <div class="dataCount">
                                                    <div class="text-center">
                                                        <a href="javascript:void(0)" data-toggle="tooltip" title="Completed" data-placement="bottom" class="text-dark">50%</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                					<div class="col-md-6 mt-3">
                                        	<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                        		<div class="project_icon">
                                        			<div class="avatar-sm">
                                        				<img src="<?php echo base_url('assets/public/images/schedule.png');?>" alt="">
                                                    </div>
                                                </div>
                                                <div class="project_name">
                                                	<h5 class="font-size-17 mb-1"><a href="#" class="text-dark">No. of activities moved from delayed to ontime in last 7 Days</a></h5>
                                                </div>
                                                <div class="dataCount">
                                                    <div class="text-center">
                                                        <a href="#" class="text-dark">08</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- <div class="col-md-6">
                                        	<div class="projectDetailsNew">
                                        		<div class="project_icon">
                                        			<div class="avatar-sm">
                                        				<img src="<?php echo base_url('assets/public/images/project-management.png');?>" alt="">
                                                    </div>
                                                </div>
                                                <div class="project_name">
                                                	<h5 class="font-size-17 mb-1 mt-2"><a href="#" class="text-dark">New technologies interventions</a></h5>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-6 mt-3">
                                        	<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                        		<div class="project_icon">
                                        			<div class="avatar-sm">
                                        				<img src="<?php echo base_url('assets/public/images/list.png');?>" alt="">
                                                    </div>
                                                </div>
                                                <div class="project_name">
                                                	<h5 class="font-size-17 mb-1 mt-2"><a href="#" class="text-dark">Highlights in last 1 week</a></h5>
                                                </div>
                                                <div class="dataCount">
                                                    <div class="text-center">
                                                        <a href="#" class="text-dark">20</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> -->
                                        <div class="col-md-6 mt-3">
                                        	<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                        		<div class="project_icon">
                                        			<div class="avatar-sm">
                                        				<img src="<?php echo base_url('assets/public/images/calendar.png');?>" alt="">
                                                        <!-- <span class="avatar-title rounded-circle bg-primary bg-soft text-primary font-size-24">
                                                            <i class="bx bxs-file-doc"></i>
                                                        </span> -->
                                                    </div>
                                                </div>
                                                <div class="project_name">
                                                	<h5 class="font-size-17 mb-1 mt-2"><a href="#" class="text-dark">No. of new   activities started in last 7 Days</a></h5>
                                                	<!-- <small>KG Marg</small> -->
                                                </div>
                                                <div class="dataCount">
                                                    <div class="text-center">
                                                        <a href="#" class="text-dark">12</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                					<div class="col-md-6 mt-3" style="">
                						<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                							<div class="project_icon">
                								<div class="avatar-sm">
                									<img src="<?php echo base_url('assets/public/images/clock.png');?>" alt="">
                                                        <!-- <span class="avatar-title rounded-circle bg-primary bg-soft text-primary font-size-24">
                                                            <i class="bx bxs-file-doc"></i>
                                                        </span> -->
                                                    </div>
                                                </div>
                                                <div class="project_name">
                                                	<h5 class="font-size-17 mb-1 mt-2"><a href="#" class="text-dark">No. of tickets created in last 7 Days</a></h5>
                                                	<!-- <small>New Parliament Building</small> -->
                                                </div>
                                                        <div class="dataCount">
                                                            <div class="text-center">
                                                                <a href="#" class="text-dark">50</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mt-3" style="">
                                                	<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                                		<div class="project_icon">
                                                			<div class="avatar-sm">
                                                				<img src="<?php echo base_url('assets/public/images/critical-delay.png');?>" alt="">
                                                        <!-- <span class="avatar-title rounded-circle bg-primary bg-soft text-primary font-size-24">
                                                            <i class="bx bxs-file-doc"></i>
                                                        </span> -->
                                                    </div>
                                                </div>
                                                <div class="project_name">
                                                	<h5 class="font-size-17 mb-1 mt-2"><a href="#" class="text-dark">No. of tickets completed in last 7 Days</a></h5>
                                                	<!-- <small>Janpath Actiivity Program</small> -->
                                                </div>
                                                <div class="dataCount">
                                                    <div class="text-center">
                                                        <a href="#" class="text-dark">25</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        

                                        <div class="col-md-6 mt-3">
                                        	<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                        		<div class="project_icon">
                                        			<div class="avatar-sm">
                                        				<img src="<?php echo base_url('assets/public/images/critical-delay.png');?>" alt="">
                                                        <!-- <span class="avatar-title rounded-circle bg-primary bg-soft text-primary font-size-24">
                                                            <i class="bx bxs-file-doc"></i>
                                                        </span> -->
                                                    </div>
                                                </div>
                                                <div class="project_name">
                                                	<h5 class="font-size-17 mb-1 mt-2"><a href="#" class="text-dark">No. of open  delayed tickets</a></h5>
                                                	<!-- <small>KG Marg</small> -->
                                                </div>
                                                <div class="dataCount">
                                                    <div class="text-center">
                                                        <a href="#" class="text-dark">12</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6 mt-3">
                                        	<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                        		<div class="project_icon">
                                        			<div class="avatar-sm">
                                        				<img src="<?php echo base_url('assets/public/images/calendar.png');?>" alt="">
                                                        <!-- <span class="avatar-title rounded-circle bg-primary bg-soft text-primary font-size-24">
                                                            <i class="bx bxs-file-doc"></i>
                                                        </span> -->
                                                    </div>
                                                </div>
                                                <div class="project_name">
                                                	<h5 class="font-size-17 mb-1 mt-2"><a href="#" class="text-dark">No. of task/activity timeline update request</a></h5>
                                                	<!-- <small>KG Marg</small> -->
                                                </div>
                                                <div class="dataCount">
                                                    <div class="text-center">
                                                        <a href="#" class="text-dark">12</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6 mt-3">
                                        	<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                        		<div class="project_icon">
                                        			<div class="avatar-sm">
                                        				<img src="<?php echo base_url('assets/public/images/calendar.png');?>" alt="">
                                                        <!-- <span class="avatar-title rounded-circle bg-primary bg-soft text-primary font-size-24">
                                                            <i class="bx bxs-file-doc"></i>
                                                        </span> -->
                                                    </div>
                                                </div>
                                                <div class="project_name">
                                                	<h5 class="font-size-17 mb-1 mt-2"><a href="#" class="text-dark">No. of active users in last 7 Days</a></h5>
                                                	<!-- <small>KG Marg</small> -->
                                                </div>
                                                <div class="dataCount">
                                                    <div class="text-center">
                                                        <a href="#" class="text-dark">13</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                        	<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                        		<div class="project_icon">
                                        			<div class="avatar-sm">
                                        				<img src="<?php echo base_url('assets/public/images/calendar.png');?>" alt="">
                                                        <!-- <span class="avatar-title rounded-circle bg-primary bg-soft text-primary font-size-24">
                                                            <i class="bx bxs-file-doc"></i>
                                                        </span> -->
                                                    </div>
                                                </div>
                                                <div class="project_name">
                                                	<h5 class="font-size-17 mb-1"><a href="#" class="text-dark">No. of Dormant User (not performed any activity in last 1 month)</a></h5>
                                                	<!-- <small>KG Marg</small> -->
                                                </div>
                                                <div class="dataCount">
                                                    <div class="text-center">
                                                        <a href="#" class="text-dark">13</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mt-3">
                                        	<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                        		<div class="project_icon">
                                        			<div class="avatar-sm">
                                        				<img src="<?php echo base_url('assets/public/images/calendar.png');?>" alt="">
                                                    </div>
                                                </div>
                                                <div class="project_name" style="width: 73%;">
                                                	<h5 class="font-size-17 mb-1 mt-2"><a href="#" class="text-dark">Top 3 active users</a>
                                                		<span style="float: right;font-size: 17px;"><img src="<?php echo base_url('assets/public/images/dummy-user.png');?>" alt="" style="width: 33px;border: 1px solid #ccc;padding: 3px;border-radius: 20px;"> Sh. Sandeep Kr. Kanaujiya</span>
                                                		<span style="float: right;font-size: 17px;margin-right: 12px;border-right: 1px dashed #ccc;padding-right: 12px;"><img src="<?php echo base_url('assets/public/images/dummy-user.png');?>" alt="" style="width: 33px;border: 1px solid #ccc;padding: 3px;border-radius: 20px;"> Sh. P S Chauhan</span>
                                                		<span style="float: right;font-size: 17px;margin-right: 12px;border-right: 1px dashed #ccc;padding-right: 12px;"><img src="<?php echo base_url('assets/public/images/dummy-user.png');?>" alt="" style="width: 33px;border: 1px solid #ccc;padding: 3px;border-radius: 20px;"> Sh. Ashwani Mittal</span>
                                                	</h5>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mt-3">
                                        	<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                        		<div class="project_icon">
                                        			<div class="avatar-sm">
                                        				<img src="<?php echo base_url('assets/public/images/calendar.png');?>" alt="">
                                                    </div>
                                                </div>
                                                <div class="project_name" style="width: 94%;">
                                                	<div class="row form-group mb-0">
                                                		<label class="font-size-17 text-dark col-form-label col-md-3 pt-0">Notable project done in last 7 Days</label>
                                                		<div class="col-md-9">
                                                			<input class="form-control" type="text" name="" id="" value="" style="height: 50px;">
                                                		</div>
                                                	</div>
                                                		
                                                
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-12 mt-3">
                                        	<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                        		<div class="project_icon">
                                        			<div class="avatar-sm">
                                        				<img src="<?php echo base_url('assets/public/images/calendar.png');?>" alt="">
                                                    </div>
                                                </div>
                                                <div class="project_name" style="width: 94%;">
                                                	<div class="row form-group mb-0">
                                                		<label class="font-size-17 text-dark col-form-label col-md-3 pt-0">New technology interventions adopted in the project</label>
                                                		<div class="col-md-9">
                                                			<input class="form-control" type="text" name="" id="" value="" style="height: 50px;">
                                                		</div>
                                                	</div>
                                                		
                                                
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                    	<div class="col-md-12">
                                    		<h4 class="card-title mb-4">Project Images</h4>
                                    	</div>

                                    	<div class="owl-carousel owl-theme" id="ActivityImageSlider">
									
										<div class="item">
											<a href="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/excavation_activities.jpeg" data-lightbox="gallery" data-content="Excavation, Dressing and Compaction" data-title="Project: New Parliament Building<br>Task: Raft & Foundation ( All Block )<br>Activity: Excavation, Dressing and Compaction<br>Activity progress: 62%<br>Ahead by : 11  days <br/>Expected End date: Apr 7, 2021<br>Uploaded on: Feb 24,2021" >
												<img src="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/excavation_activities.jpeg" alt="">

											</a>
										</div>

										
										<div class="item">
											<a href="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/Next_planed_pour-_Reinforcement_work_in_progress.jpeg" data-lightbox="gallery" data-content="Reinforcement" data-title="Project: New Parliament Building<br>Task: Raft & Foundation ( All Block )<br>Activity: Reinforcement<br>Activity progress: 14%<br>Ahead by : 6  days <br/>Expected End date: May 10, 2021<br>Uploaded on: Feb 24,2021" >
												<img src="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/Next_planed_pour-_Reinforcement_work_in_progress.jpeg" alt="">

											</a>
										</div>

										
										<div class="item">
											<a href="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/31st_Mar21.JPG" data-lightbox="gallery" data-content="Concrete" data-title="Project: New Parliament Building<br>Task: Raft & Foundation ( All Block )<br>Activity: Concrete<br>Activity progress: 6%<br>Ahead by : 4  days <br/>Expected End date: May 25, 2021<br>Uploaded on: Feb 24,2021" >
												<img src="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/31st_Mar21.JPG" alt="">

											</a>
										</div>

										
										<div class="item">
											<a href="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/28th_feb21.JPG" data-lightbox="gallery" data-content="Concrete" data-title="Project: New Parliament Building<br>Task: Raft & Foundation ( All Block )<br>Activity: Concrete<br>Activity progress: 6%<br>Ahead by : 4  days <br/>Expected End date: May 25, 2021<br>Uploaded on: Feb 24,2021" >
												<img src="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/28th_feb21.JPG" alt="">

											</a>
										</div>

										
										<div class="item">
											<a href="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/support_from_CPWD.jpg" data-lightbox="gallery" data-content="Final area handover by client" data-title="Project: New Parliament Building<br>Task: Site Clearance<br>Activity: Final area handover by client<br>Activity progress: 98%<br>Delayed by : 1  days <br/>Expected End date: Mar 2, 2021<br>Uploaded on: Feb 24,2021" >
												<img src="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/support_from_CPWD.jpg" alt="">

											</a>
										</div>

										
										<div class="item">
											<a href="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/se11.jpg" data-lightbox="gallery" data-content="Lightening Protection System" data-title="Project: New Parliament Building<br>Task: Raft & Foundation ( All Block )<br>Activity: Lightening Protection System<br>Activity progress: 29%<br>Ahead by : 3  days <br/>Expected End date: Apr 21, 2021<br>Uploaded on: Feb 24,2021" >
												<img src="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/se11.jpg" alt="">

											</a>
										</div>

										
										<div class="item">
											<a href="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/se2_(1).jpg" data-lightbox="gallery" data-content="Lightening Protection System" data-title="Project: New Parliament Building<br>Task: Raft & Foundation ( All Block )<br>Activity: Lightening Protection System<br>Activity progress: 29%<br>Ahead by : 3  days <br/>Expected End date: Apr 21, 2021<br>Uploaded on: Feb 24,2021" >
												<img src="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/se2_(1).jpg" alt="">

											</a>
										</div>

										
										<div class="item">
											<a href="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/IMG_20210224_095910940.jpg" data-lightbox="gallery" data-content="Reinforcement" data-title="Project: New Parliament Building<br>Task: Raft & Foundation ( All Block )<br>Activity: Reinforcement<br>Activity progress: 14%<br>Ahead by : 6  days <br/>Expected End date: May 10, 2021<br>Uploaded on: Feb 24,2021" >
												<img src="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/IMG_20210224_095910940.jpg" alt="">

											</a>
										</div>

										
										<div class="item">
											<a href="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/IMG_20210224_100551070.jpg" data-lightbox="gallery" data-content="PCC and HDPE sheet laying" data-title="Project: New Parliament Building<br>Task: Raft & Foundation ( All Block )<br>Activity: PCC and HDPE sheet laying<br>Activity progress: 27%<br>Ahead by : 9  days <br/>Expected End date: Apr 30, 2021<br>Uploaded on: Feb 24,2021" >
												<img src="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/IMG_20210224_100551070.jpg" alt="">

											</a>
										</div>

										
										<div class="item">
											<a href="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/IMG_20210224_095850453.jpg" data-lightbox="gallery" data-content="PCC and HDPE sheet laying" data-title="Project: New Parliament Building<br>Task: Raft & Foundation ( All Block )<br>Activity: PCC and HDPE sheet laying<br>Activity progress: 27%<br>Ahead by : 9  days <br/>Expected End date: Apr 30, 2021<br>Uploaded on: Feb 24,2021" >
												<img src="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/IMG_20210224_095850453.jpg" alt="">

											</a>
										</div>

										
										<div class="item">
											<a href="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/IMG_20210224_1048225131.jpg" data-lightbox="gallery" data-content="Excavation, Dressing and Compaction" data-title="Project: New Parliament Building<br>Task: Raft & Foundation ( All Block )<br>Activity: Excavation, Dressing and Compaction<br>Activity progress: 62%<br>Ahead by : 11  days <br/>Expected End date: Apr 7, 2021<br>Uploaded on: Feb 24,2021" >
												<img src="http://demopwc.in/centralvista/dev-prod/uploads/activity_images/IMG_20210224_1048225131.jpg" alt="">

											</a>
										</div>

																				

									</div>

									<div class="col-xl-12 text-center">
										<a href="javascript:void(0)" class="btn btn-primary mt-3">View All</a>

									</div>

                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- <div class="row">
                        	<div class="col-md-12 mt-4">
								<h4 class="card-title mb-4 h2-bg text-center"><span class="h2-bg-white">AQI</span></h4>
							</div>
                        	<div class="col-lg-12">
                        	<div class="card">
                			<div class="card-body">
                				<div class="row">
							<div class="col-md-6 form-group">
								<label class="col-form-label">Highlights in last 1 week</label>
								<input class="form-control" type="text" name="" id="" value="">
							</div>
							<div class="col-md-6 form-group">
							   <label class="col-form-label">New Technologies Interventions</label>
								<input class="form-control" type="text" name="" id="" value="">
							</div>
                				</div>
                			</div>
                		</div>
                	</div>
                        </div> -->

                    </div>
                    <!-- end row -->
                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <!-- Modal -->
            <?php $this->load->view('common/dashfooter');?>

            <!-- <a href="#" id="back-to-top" class="scroll-top animated-element template-arrow-vertical-3" title="Scroll to Projects" style="display: block;"></a> -->
            <?php $this->load->view('common/dashfoot');?>

	 <!-- <?php
	  
		$data['totalTask'] = $this->CustomMdl->getTasksList();	
		$data['not_startedTask'] = $this->CustomMdl->getTasksList('not_started');	
		$data['on_timeTask'] = $this->CustomMdl->getTasksList('on_time');	
		$data['completedTask'] = $this->CustomMdl->getTasksList('completed');	
		$data['delayedTask'] = $this->CustomMdl->getTasksList('delayed');
		
		$totalTask = count($totalTask);
		$not_startedTask = count($not_startedTask);
		$on_timeTask = count($on_timeTask);
		$completedTask = count($completedTask);
		//$on_timeTask = ($on_timeTask-$completedTask);
		$delayedTask = count($delayedTask);
		
		$baseUrl = base_url('dashboard/projectreportingtimeline/');
		$graphData = array();
		
	   
	   ## push not started task data
	   $percentage_Completed = ($totalTask) ? round(($not_startedTask/$totalTask) * 100) : 0;
	   $name = 'Not Started '.$not_startedTask;
	   $total = $not_startedTask;
	   $completed = array(
		   'name' => $name,
		   'total1' => $totalTask,
		   'y' => $percentage_Completed,
		   'url' => $baseUrl.'notstart',
		   'total_records' => "<b>Total not started task: ".$total."</b>",
		   'color' => "#a7a7a7"
	   );
	   array_push($graphData, $completed);
		
	   ## push ontime task data
	   $percentage_Completed = ($totalTask) ? round(($on_timeTask/$totalTask) * 100) : 0;
	   $name = 'On Time Task '.$on_timeTask;
	   $total = $on_timeTask;
	   $completed = array(
		   'name' => $name,
		   'total1' => $totalTask,
		   'y' => $percentage_Completed,
		   'url' => $baseUrl.'ontime',
		   'total_records' => "<b>Total on track task: ".$total."</b>",
		   'color' => "#546de4"
	   );
	   array_push($graphData, $completed);
	   
	   
	   ## push delayed tasks data
	   $percentage_Completed = ($totalTask) ? round(($delayedTask/$totalTask) * 100) : 0;
	   $name = 'Delayed Task '.$delayedTask;
	   $total = $delayedTask;
	   $delayed = array(
		   'name' => $name,
		   'total1' => $totalTask,
		   'y' => $percentage_Completed,
		   'url' => $baseUrl.'delayed',
		   'total_records' => "<b>Total delayed : ".$total."</b>",
		   'color' => "#fa6f57"
	   );
	   array_push($graphData, $delayed);
	   
	   ## push Completed task data
	   $percentage_Completed = ($totalTask) ? round(($completedTask/$totalTask) * 100) : 0;
	   $name = 'Completed Tasks '.$completedTask;
	   $total = $completedTask;
	   $completed = array(
		   'name' => $name,
		   'total1' => $totalTask,
		   'y' => $percentage_Completed,
		   'url' => $baseUrl.'completed',
		   'total_records' => "<b>Total completed : ".$total."</b>",
		   'color' => "#8eb15a"
	   );
	   array_push($graphData, $completed);
	  
	   $graphRecords = json_encode($graphData);
	  
	   ?> -->
	   <script src="https://code.highcharts.com/gantt/highcharts-gantt.js"></script>
	   <script src="https://code.highcharts.com/highcharts.js"></script>
	   <script src="https://code.highcharts.com/highcharts-more.js"></script>
	   <script src="https://code.highcharts.com/modules/solid-gauge.js"></script>
	   <script src="https://code.highcharts.com/modules/exporting.js"></script>
	   <script src="https://code.highcharts.com/modules/export-data.js"></script>
	   <script src="https://code.highcharts.com/modules/accessibility.js"></script>
	    <script src="<?=base_url('assets/public/js/owl.carousel.min.js') ?>"></script>
	   <script src="<?=base_url('assets/public/js/lightbox.min.js') ?>"></script>


	   <script src="https://code.highcharts.com/modules/xrange.js"></script>

	   <script src="https://code.highcharts.com/modules/pattern-fill.js"></script>
	   <script src="<?=base_url('assets/public/js/highchart-custom-event.js')?>"></script>

	   <script>
	   	$('#ActivityImageSlider').owlCarousel({
		    loop:false,
		    margin:10,
		    responsiveClass:true,
		    autoplay:false,
		    autoplayHoverPause:true,
		    dots: false,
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
	   </script>

	   <script>
	   	$('#back-to-top').hide();
	   	$(window).scroll(function() {
	   		if ($(this).scrollTop() >= 700) {    
	   			$('#back-to-top').fadeIn(200);   
	   		} else {
	   			$('#back-to-top').fadeOut(200);  
	   		}
	   	});
	   	$('#back-to-top').click(function() {    
	   		$('body,html').animate({
	   			scrollTop : 300                     
	   		}, 2000);
	   	});
	   </script>

	   <script>
	   	var forEach = function (array, callback, scope) {
	   		for (var i = 0; i < array.length; i++) {
	   			callback.call(scope, i, array[i]);
	   		}
	   	};
	   	window.onload = function(){
	   		var max = -219.99078369140625;
	   		forEach(document.querySelectorAll('.progress1'), function (index, value) {
	   			percent = value.getAttribute('data-progress');
	   			value.querySelector('.fill').setAttribute('style', 'stroke-dashoffset: ' + ((100 - percent) / 100) * max);
	   			value.querySelector('.value').innerHTML = percent + '%';
	   		});
	   	}
	   </script>

	   <script>

	   	Highcharts.setOptions({
	   		chart: {
	   			style: {
	   				fontFamily: 'Poppins, sans-serif'
	   			}
	   		}
	   	});


	   	Highcharts.chart('critical-activities', {
	   		chart: {
	   			plotBackgroundColor: null,
	   			plotBorderWidth: 0,
	   			plotShadow: false
	   		},
	   		title: {
	   			text: 'Critical Activities',
	   			align: 'center',
    // verticalAlign: 'middle',
    // y: 60
},
  // title: {
  //   text: 'Browser<br>shares<br>2017',
  //   align: 'center',
  //   verticalAlign: 'middle',
  //   y: 60
  // },
  tooltip: {
  	pointFormat: '{series.name}: <b>{point.percentage:.1f}</b>'
  },
  accessibility: {
  	point: {
  		valueSuffix: '%'
  	}
  },
  plotOptions: {
  	pie: {
  		dataLabels: {
  			enabled: true,
  			distance: -50,
  			style: {
  				fontWeight: 'bold',
  				color: 'white'
  			}
  		},
  		startAngle: -90,
  		endAngle: 90,
  		center: ['50%', '75%'],
  		size: '110%'
  	}
  },
  series: [{
  	type: 'pie',
  	name: 'Activities',
  	innerSize: '50%',
  	data: [
  	['Complete', 58.9],
  	['Ontime', 13.29],
  	['Delayed', 13],
  	['Not Started', 3.78],
      // {
      //   name: 'Other',
      //   y: 7.61,
      //   dataLabels: {
      //     enabled: false
      //   }
      // }
      ],
      showInLegend: true
  }]
});
</script>

<script>
// 	   	Highcharts.chart('critical-activities', {
// 	   		chart: {
// 	   			type: 'column'
// 	   		},
// 	   		title: {
// 	   			text: 'Critical Activities'
// 	   		},
// 	   		subtitle: {
// 	   			text: 'Source: <a href="http://en.wikipedia.org/wiki/List_of_cities_proper_by_population">Wikipedia</a>'
// 	   		},
// 	   		xAxis: {
// 	   			type: 'category',
// 	   			labels: {
// 	   				rotation: -45,
// 	   				style: {
// 	   					fontSize: '13px',
// 	   					fontFamily: 'Verdana, sans-serif'
// 	   				}
// 	   			}
// 	   		},
// 	   		yAxis: {
// 	   			min: 0,
// 	   			title: {
// 	   				text: 'Number'
// 	   			}
// 	   		},
// 	   		legend: {
// 	   			enabled: false
// 	   		},
// 	   		tooltip: {
// 	   			pointFormat: 'Count: <b>{point.y:.1f} </b>'
// 	   		},
// 	   		series: [{
// 	   			name: 'Population',
// 	   			data: [
// 	   			['Activity 1', 24.2],
// 	   			['Activity 2', 20.8],
// 	   			['Activity 3', 14.9],
// 	   			['Activity 4', 13.7],
// 	   			['Activity 5', 13.1]
// 	   			],
// 	   			dataLabels: {
// 	   				enabled: true,
// 	   				rotation: -90,
// 	   				color: '#FFFFFF',
// 	   				align: 'right',
//       format: '{point.y:.1f}', // one decimal
//       y: 10, // 10 pixels down from the top
//       style: {
//       	fontSize: '13px',
//       	fontFamily: 'Verdana, sans-serif'
//       }
//   }
// }]
// });

Highcharts.chart('delay-task', {
	chart: {
		type: 'column'
	},
	title: {
		text: 'Delay Task in Days'
	},
	   		// subtitle: {
	   		// 	text: 'Source: <a href="http://en.wikipedia.org/wiki/List_of_cities_proper_by_population">Wikipedia</a>'
	   		// },
	   		xAxis: {
	   			type: 'category',
	   			labels: {
	   				rotation: -45,
	   				style: {
	   					fontSize: '13px',
	   					// fontFamily: 'Verdana, sans-serif'
	   				}
	   			}
	   		},
	   		yAxis: {
	   			min: 0,
	   			title: {
	   				text: 'Number'
	   			}
	   		},
	   		legend: {
	   			enabled: false
	   		},
	   		tooltip: {
	   			pointFormat: 'Count: <b>{point.y:.1f} </b>'
	   		},
	   		series: [{
	   			name: 'Population',
	   			data: [
	   			['0-5 Days', 24.2],
	   			['6-10 Days', 20.8],
	   			['11-20 Days', 14.9],
	   			['21-30 Days', 13.7],
	   			['More than 30 Days', 13.1]
	   			],
	   			dataLabels: {
	   				enabled: true,
	   				rotation: -90,
	   				color: '#FFFFFF',
	   				align: 'right',
      format: '{point.y:.1f}', // one decimal
      y: 10, // 10 pixels down from the top
      style: {
      	fontSize: '13px',
      	fontFamily: 'Verdana, sans-serif'
      }
  }
}]
});
</script>



<script>
	Highcharts.ganttChart('projectPhysicalProgress', {
		// title: {
		// 	text: 'Central Vista Project Timeline'
		// },
		xAxis : [{
	    //tickInterval: 1000 * 60 * 60 * 24 * 30 // MONTH
	}],
	navigator: {
		enabled: false,
		liveRedraw: true,
		series: {
			type: 'gantt',
			pointPlacement: 0.5,
			pointPadding: 0.25
		},
		yAxis: {
			min: 0,
			max: 3,
			reversed: true,
			categories: []
		}
	},
	scrollbar: {
		enabled: false
	},
	rangeSelector: {
		enabled: false,
		selected: 5
	},
	plotOptions: {
		series: {
			cursor: 'pointer',
			point: {
				events: {
					click: function(e) {

	                      //console.log(e.point.name);
	                      var currentElementIndex = this.series.index;
	                      var currentElement = this.series.data[currentElementIndex]
	                      console.log(currentElement);
	                      //alert(currentElement.id)
	                      $('#project_id').val(e.point.p_id)
	                      loadAjaxData();

	                  }
	              }
	          },
	          tooltip: {
	              //headerFormat: '',
	              pointFormat: '<b>Actual Progress: </b>{point.weightageProgress}%<br/><b>Required Progress: </b>{point.requiredPercentage}%<br/><b>Difference: </b>{point.diffrenceInProgress}%<br/><b>{point.expectedEndDateLabel}</b>{point.expectedEndDateValue}',
	              // clusterFormat: 'Clustered points: {point.clusterPointsAmount}'
	          },
	      },
	      gantt: {
	      	dataLabels: {
	      		enabled: true,
	      		style: {
	      			strokeWidth: 0,
	      		},
	      		formatter: function() {
	                  // var no = this.point.index+1;
	                  return this.point.text
	              },
	          },
	      }
	  },
	  yAxis: {
	  	opposite: false,
	  	labels: {
	  		formatter: function(e) {
	  			var pos = this.pos;
	  			var s_no = pos + 1;
	  			var currentElement = <?=json_encode($projectPhysicalProgress)?>;
	  			var returnDiv = s_no+'. '+currentElement[pos].name;
	  			return returnDiv;
	  		},
	  		events: {
	  			click: function(e) {
	  				console.log(this);
	  				var pos = this.pos;
	  				var s_no = pos + 1;
	  				var currentElement = <?=json_encode($projectPhysicalProgress)?>;
	  				$("#BoxTaskActivity").show();
	  				$('html,body').animate({
	  					scrollTop: $("#BoxTaskActivity").offset().top -170},
	  					'slow');
	                // alert(currentElement[pos].tts_url);
	            }
	        },
	        useHTML: true
	    }
	},
	series: [{
		name: '',
		data: <?=json_encode($projectPhysicalProgress)?>
	}]
});

</script>


	  <!--  <script>
	   	$('.owl-carousel').owlCarousel({
	   		loop:false,
	   		margin:10,
	   		responsiveClass:true,
	   		autoplay:false,
	   		autoplayHoverPause:true,
	   		responsive:{
	   			0:{
	   				items:1,
	   				nav:true
	   			},
	   			600:{
	   				items:3,
	   				nav:false
	   			},
	   			1000:{
	   				items:5,
	   				nav:true,

	   			}
	   		}
	   	});
	   	$( ".owl-prev").html('<i class=" btn btn-primary fa fa-chevron-left"></i>');
	   	$( ".owl-next").html('<i class=" btn btn-primary fa fa-chevron-right"></i>');
	   </script>


	   <script type='text/javascript'>

	   	$(window).on('load', function () {
        // Animate loader off screen
        if(localStorage.getItem('project_selected') == 0){
        	$(".se-pre-con").fadeOut("slow");
        }
        
    });
	   	$(document).ready(function(){
	   		if(localStorage.getItem('project_selected')!=0){
	   			loadAjaxDataWindowLoad(localStorage.getItem('project_selected'));
	   			$('#projectPhysicalProgressC').css('display', 'none');
	   		}
	   		$('.navbar-nav a').click(function(){
	   			localStorage.setItem('project_selected', 0);
	   		});
	   	});

	   	Highcharts.setOptions({
	   		chart: {
	   			style: {
	   				fontFamily: 'Poppins, sans-serif'
	   			}
	   		}
	   	});              
	   	/***********************  PIE CHART  Dynamic value set here *********************/
	   	function loadAjaxData(){
	   		loader(1);
	   		var project_id = $("#project_id option:selected").val();
	   		$.ajax({
	   			type: 'post',
	   			data: {project_id: project_id, action: 'dashboard'},
	   			dataType: 'json',
	   			url: '<?=base_url('Dashboard/DashboardReportingAjaxReq');?>'
	   		}).done(function(data) {
			// If successful
			loader(0);
			if(project_id){
				$('#projectPhysicalProgressC').css('display', 'none');
				localStorage.setItem('project_selected', project_id);
				$('.project-title-text').html('<strong>Project Name:</strong> '+$("#project_id option:selected").text());
				$('#projectPhysicalProgressFilter').html(data.projectPhysicalProgressFilter);
				projectPhysicalProgressFilterGraph();
				$('#projectPhysicalProgressFilter').css('display', 'block');
			}else{
				$('#projectPhysicalProgressC').css('display', 'block');
				$('.project-title-text').html('');
				localStorage.setItem('project_selected', 0);
				$('#projectPhysicalProgressFilter').html('');
				$('#projectPhysicalProgressFilter').css('display', 'none');
			// }
			console.log(data.activity_image_slider);


			var owlLoopStatus = false;
			if(data.last_modified_activity_count > 5){
				owlLoopStatus = true;
			}else{
				owlLoopStatus = false;
			}

			$('#ActivityImageSlider').html(data.activity_image_slider);
			$('.owl-carousel').owlCarousel({
				loop:false,
				margin:10,
				responsiveClass:true,
				autoplay:false,
				autoplayHoverPause:true,
				responsive:{
					0:{
						items:1,
						nav:true
					},
					600:{
						items:3,
						nav:false
					},
					1000:{
						items:5,
						nav:true,

					}
				}
			});
			$('#BoxTaskActivity').html(data.box_task_activity);
			loadPhysicalProgress(data.graphRecords,data.totalTask);
			loadPercentageProgress(data.percentagePro, data.totalTask);
			loadModifiedProgress(data.lastModifiedInDays, data.total_activites);
			taskDelayed(data.delayedPro, data.total_delayedPro);
			if(data.task_timeline.tracks==0){
				$('#tracks').html('').css('display', 'none');
			}
			$( ".owl-prev").html('<i class=" btn btn-primary fa fa-chevron-left"></i>');
			$( ".owl-next").html('<i class=" btn btn-primary fa fa-chevron-right"></i>');

		}).fail(function(jqXHR, textStatus, errorThrown) {
			// If fail
			loader(0);
			console.log(textStatus + ': ' + errorThrown);
		});
	}

	function loadAjaxDataWindowLoad(proVal=0){
		loader(1);
		var project_id = proVal;
		$('#project_id option:selected').attr("selected",null);
		$('#project_id option[value="'+proVal+'"]').attr("selected","selected");
		$.ajax({
			type: 'post',
			data: {project_id: project_id, action: 'dashboard'},
			dataType: 'json',
			url: '<?=base_url('Dashboard/DashboardReportingAjaxReq');?>'
		}).done(function(data) {
			// If successful
			loader(0);
			if(project_id){
				$('#projectPhysicalProgressC').css('display', 'none');
				$('#projectPhysicalProgressFilter').html(data.projectPhysicalProgressFilter);
				projectPhysicalProgressFilterGraph()
				localStorage.setItem('project_selected', project_id);
				$('.project-title-text').html('<strong>Project Name:</strong> '+$("#project_id option:selected").text());
				$('#projectPhysicalProgressFilter').css('display', 'block')
			}else{
				$('#projectPhysicalProgressC').css('display', 'block');
				$('.project-title-text').html('');
				localStorage.setItem('project_selected', 0);
				$('#projectPhysicalProgressFilter').html("");
				$('#projectPhysicalProgressFilter').css('display', 'none');
			}
			console.log(data);

			var owlLoopStatus = false;
			if(data.last_modified_activity_count > 5){
				owlLoopStatus = true;
			}else{
				owlLoopStatus = false;
			}
			$('#ActivityImageSlider').html(data.activity_image_slider);
			$('.owl-carousel').owlCarousel({
				loop:false,
				margin:10,
				responsiveClass:true,
				autoplay:false,
				autoplayHoverPause:true,
				responsive:{
					0:{
						items:1,
						nav:true
					},
					600:{
						items:3,
						nav:false
					},
					1000:{
						items:5,
						nav:true,

					}
				}
			});
			$( ".owl-prev").html('<i class=" btn btn-primary fa fa-chevron-left"></i>');
			$( ".owl-next").html('<i class=" btn btn-primary fa fa-chevron-right"></i>');
			$('#BoxTaskActivity').html(data.box_task_activity);
			loadPhysicalProgress(data.graphRecords,data.totalTask);
			loadPercentageProgress(data.percentagePro, data.totalTask);
			loadModifiedProgress(data.lastModifiedInDays, data.total_activites);
			taskDelayed(data.delayedPro, data.total_delayedPro);

		}).fail(function(jqXHR, textStatus, errorThrown) {
			// If fail
			loader(0);
			console.log(textStatus + ': ' + errorThrown);
		});
	}

	function loadPhysicalProgress(graphRecords,totalTask){ 
		Highcharts.chart('demo-pie', {
			chart: {
				type: 'pie'
			},

			title: {
				text: 'Physical Progress ('+totalTask+' Tasks)'
			},

			plotOptions: {
				series: {
					cursor: 'pointer',
					showInLegend: true,
					dataLabels: {
						enabled: true,
						distance: -40,
						style: {
							fontSize: 15 
						},
						formatter: function(){
							//return this.point.total1;
							return this.point.percentage.toFixed()+"%";
						}
					},
					point: {
						events: {
							click: function() {
								var departmentId= $('#department-filter option:selected').val();
								if(departmentId){
									var url = this.options.url;
									var department = encodeURI(departmentId);
									location.href = url+"&department="+department;
								}
								else{
									location.href = this.options.url;
								}
							   // location.href = "http://demopwc.in/centralvista/html/reporting.php";
							}
						}
					}
				}
			},

			series: [{
				name: 'Brands',
				colorByPoint: true,
				data: graphRecords
			}],

			tooltip: {
				formatter: function() {
						//var a = '<br/>';
						var b = "<br/>";
						/* $.each(this.point.departments,function(i,v){
							a = a + v.Group_Name+': '+v.total_number+'<br/>';       
						}) 
						*/
						console.log(this.point.total1, this.point.overallAvg);
						b = 'Total Tasks ='+this.point.total1+'<br/>';
						return ' '+b+
						this.point.total_records + '<br>';
					}
				}
			});	
	}

	function loadPercentageProgress(graphRecords, totalTask){
		Highcharts.chart('demo-pie1', {
			chart: {
				type: 'pie'
			},

			title: {
				text: 'Task Progress (Percentage Completion)'
			},

			plotOptions: {
				series: {
					cursor: 'pointer',
					showInLegend: true,
					dataLabels: {
						enabled: true,
						distance: -40,
						style: {
							fontSize: 15 
						},
						formatter: function(){
                            //return this.point.total1;
                            return this.point.percentage.toFixed()+"%";
                        }
                    },
                    point: {
                    	events: {
                    		click: function() {
                    			location.href = this.options.url;
                               // location.href = "http://demopwc.in/centralvista/html/reporting.php";
                           }
                       }
                   }
               }
           },

           series: [{
           	name: 'Projects',
           	colorByPoint: true,
           	data : graphRecords
           }],

           tooltip: {
           	formatter: function() {
           		console.log(this.point);
           		return "<b>"+this.point.name + ':</b> '+this.point.y+' Tasks<br>';
           	}
           }
       });
	}
	function loadModifiedProgress(graphRecords, totalTask){
		Highcharts.chart('demo-pie2', {
			chart: {
				type: 'pie'
			},

			title: {
				text: 'Activity Progress (Last Updated)'
			},

			plotOptions: {
				series: {
					cursor: 'pointer',
					showInLegend: true,
					dataLabels: {
						enabled: true,
						distance: -40,
						style: {
							fontSize: 15 
						},
						formatter: function(){
                            //return this.point.total1;
                            return this.point.percentage.toFixed()+"%";
                        }
                    },
                    point: {
                    	events: {
                    		click: function() {
                    			location.href = this.options.url;
                               // location.href = "http://demopwc.in/centralvista/html/reporting.php";
                           }
                       }
                   }
               }
           },

           series: [{
           	name: 'Projects',
           	colorByPoint: true,
           	data : graphRecords
           }],

           tooltip: {
           	formatter: function() {
           		console.log(this.point);
           		return "<b>Total Activities: </b>"+this.point.total+"<br/><b>"+this.point.name + ':</b> '+this.point.y+' Activities<br>';
           	}
           }
       });
	}
	function taskDelayed(graphRecords, totalTask){
		Highcharts.chart('demo-pie3', {
			chart: {
				type: 'pie'
			},

			title: {
				text: 'Delayed Tasks ('+totalTask+')'
			},

			plotOptions: {
				series: {
					cursor: 'pointer',
					showInLegend: true,
					dataLabels: {
						enabled: true,
						distance: -40,
						style: {
							fontSize: 15 
						},
						formatter: function(){
                        //return this.point.total1;
                        return this.point.percentage.toFixed()+"%";
                    }
                },
                point: {
                	events: {
                		click: function() {
                			location.href = this.options.url;
                           // location.href = "http://demopwc.in/centralvista/html/reporting.php";
                       }
                   }
               }
           }
       },

       series: [{
       	name: 'Projects',
       	colorByPoint: true,
       	data : graphRecords
       }],	

       tooltip: {
       	formatter: function() {
       		console.log(this.point);
                    //return "<b>Total Task: </b>"+this.point.total+"<br/><b>"+this.point.name + ':</b> '+this.point.y+' Delayed<br>';
                    return ""+this.point.name + ':</b> '+this.point.y+' <br>';
                }
            }
        });
	}
	Highcharts.chart('container-speed', {
		chart: {
			type: 'column'
		},
		title: {
			text: 'Project Cost Utilization'
		},
		xAxis: {
			categories: ['Janpath', 'KG Marg', 'Africa Avenue', 'GPOA-2 KG Marg']
		},
		yAxis: {
			allowDecimals: false,
			min: 0,
			title: {
				text: 'Project Cost (In Cr.)'
			}
		},
		tooltip: {
			formatter: function () {
				return '<b>' + this.x + '</b><br/>' +
				this.series.name + ': ' + this.y + '<br/>' + '';
					//'Total: ' + this.point.stackTotal;
				}
			},
			plotOptions: {
				column: {
					stacking: 'normal'
				}
			},
			series: [
			{
				name: 'Additional Budget',
				data: [0, 0, 0, 5],
				legendIndex: 3,
				stack: 'In Cr.',
				color: 'rgb(250, 111, 87)'
			},{
				name: 'Budgeted Cost',
				data: [25, 30, 40, 15],
				legendIndex: 1,
				stack: 'In Cr.',
				color: 'rgb(84, 109, 228)'
			},  {
				name: 'Actual Expenditure',
				data: [15, 20, 28, 16],
				legendIndex: 2,
				stack: 'In Cr1.',
				color: 'rgb(142, 177, 90)'
			}, ]
		});
	var taskcount = <?php echo $totalTask; ?>;
	Highcharts.chart('demo-pie', {
		chart: {
			type: 'pie'
		},

		title: {
			text: 'Physical Progress (<?php echo $totalTask; ?> Tasks)'
		},
		plotOptions: {
			series: {
				cursor: 'pointer',
				showInLegend: true,
				dataLabels: {
					enabled: true,
					distance: -40,
					style: {
						fontSize: 15 
					},
					formatter: function(){
                        //return this.point.total1;
                        return this.point.percentage.toFixed()+"%";
                    }
                },
                point: {
                	events: {
                		click: function() {
                			var departmentId= $('#department-filter option:selected').val();
                			if(departmentId){
                				var url = this.options.url;
                				var department = encodeURI(departmentId);
                				location.href = url+"&department="+department;
                			}
                			else{
                				location.href = this.options.url;
                			}
                           // location.href = "http://demopwc.in/centralvista/html/reporting.php";
                       }
                   }
               }
           }
       },

       series: [{
       	name: 'Brands',
       	colorByPoint: true,
       	data: <?=$graphRecords?>
       }],

       tooltip: {
       	formatter: function() {
                    //var a = '<br/>';
                    var b = "<br/>";
                    /* $.each(this.point.departments,function(i,v){
                        a = a + v.Group_Name+': '+v.total_number+'<br/>';       
                    }) 
                    */
                    console.log(this.point.total1, this.point.overallAvg);
                    b = 'Total Tasks ='+this.point.total1+'<br/>';
                    return ' '+b+
                    this.point.total_records + '<br>';
                }
            }
        }); 
	Highcharts.chart('demo-pie1', {
		chart: {
			type: 'pie'
		},

		title: {
			text: 'Task Progress (Percentage Completion)'
		},

		plotOptions: {
			series: {
				cursor: 'pointer',
				showInLegend: true,
				dataLabels: {
					enabled: true,
					distance: -40,
					style: {
						fontSize: 15 
					},
					formatter: function(){
                        //return this.point.total1;
                        return this.point.percentage.toFixed()+"%";
                    }
                },
                point: {
                	events: {
                		click: function() {
                			location.href = this.options.url;
                           // location.href = "http://demopwc.in/centralvista/html/reporting.php";
                       }
                   }
               }
           }
       },

       series: [{
       	name: 'Projects',
       	colorByPoint: true,
       	data : <?=json_encode($percentagePro)?>
       }],

       tooltip: {
       	formatter: function() {
       		console.log(this.point);
       		return "<b>"+this.point.name + ':</b> '+this.point.y+' Tasks<br>';
       	}
       }
   });
	Highcharts.chart('demo-pie2', {
		chart: {
			type: 'pie'
		},

		title: {
			text: 'Activity Progress (Last Updated)'
		},

		plotOptions: {
			series: {
				cursor: 'pointer',
				showInLegend: true,
				dataLabels: {
					enabled: true,
					distance: -40,
					style: {
						fontSize: 15 
					},
					formatter: function(){
                        //return this.point.total1;
                        return this.point.percentage.toFixed()+"%";
                    }
                },
                point: {
                	events: {
                		click: function() {
                			location.href = this.options.url;
                           // location.href = "http://demopwc.in/centralvista/html/reporting.php";
                       }
                   }
               }
           }
       },

       series: [{
       	name: 'Projects',
       	colorByPoint: true,
       	data : <?=json_encode($lastModifiedInDays)?>
       }],

       tooltip: {
       	formatter: function() {
       		console.log(this.point);
       		return "<b>Total Activities: </b>"+this.point.total+"<br/><b>"+this.point.name + ':</b> '+this.point.y+' Activities<br>';
       	}
       }
   });
	Highcharts.chart('demo-pie3', {
		chart: {
			type: 'pie'
		},

		title: {
			text: 'Delayed Tasks (<?=$total_delayedPro ?>)'
		},

		plotOptions: {
			series: {
				cursor: 'pointer',
				showInLegend: true,
				dataLabels: {
					enabled: true,
					distance: -40,
					style: {
						fontSize: 15 
					},
					formatter: function(){
                        //return this.point.total1;
                        return this.point.percentage.toFixed()+"%";
                    }
                },
                point: {
                	events: {
                		click: function() {
                			location.href = this.options.url;
                           // location.href = "http://demopwc.in/centralvista/html/reporting.php";
                       }
                   }
               }
           }
       },

       series: [{
       	name: 'Projects',
       	colorByPoint: true,
       	data : <?=json_encode($delayedPro)?>
       }],	

       tooltip: {
       	formatter: function() {
       		console.log(this.point);
                    //return "<b>Total Task: </b>"+this.point.total+"<br/><b>"+this.point.name + ':</b> '+this.point.y+' Delayed<br>';
                    return ""+this.point.name + ':</b> '+this.point.y+' <br>';
                }
            }
        });
	Highcharts.ganttChart('projectPhysicalProgress', {
		title: {
			text: 'Central Vista Project Timeline'
		},
		xAxis : [{
	    //tickInterval: 1000 * 60 * 60 * 24 * 30 // MONTH
	}],
	navigator: {
		enabled: false,
		liveRedraw: true,
		series: {
			type: 'gantt',
			pointPlacement: 0.5,
			pointPadding: 0.25
		},
		yAxis: {
			min: 0,
			max: 3,
			reversed: true,
			categories: []
		}
	},
	scrollbar: {
		enabled: false
	},
	rangeSelector: {
		enabled: false,
		selected: 5
	},
	plotOptions: {
		series: {
			cursor: 'pointer',
			point: {
				events: {
					click: function(e) {

	                      //console.log(e.point.name);
	                      var currentElementIndex = this.series.index;
	                      var currentElement = this.series.data[currentElementIndex]
	                      console.log(currentElement);
	                      //alert(currentElement.id)
	                      $('#project_id').val(e.point.p_id)
	                      loadAjaxData();

	                  }
	              }
	          },
	          tooltip: {
	              //headerFormat: '',
	              pointFormat: '<b>Actual Progress: </b>{point.weightageProgress}%<br/><b>Required Progress: </b>{point.requiredPercentage}%<br/><b>Difference: </b>{point.diffrenceInProgress}%<br/><b>{point.expectedEndDateLabel}</b>{point.expectedEndDateValue}',
	              // clusterFormat: 'Clustered points: {point.clusterPointsAmount}'
	          },
	      },
	      gantt: {
	      	dataLabels: {
	      		enabled: true,
	      		style: {
	      			strokeWidth: 0,
	      		},
	      		formatter: function() {
	                  // var no = this.point.index+1;
	                  return this.point.text
	              },
	          },
	      }
	  },
	  yAxis: {
	  	opposite: false,
	  	labels: {
	  		formatter: function(e) {
	  			var pos = this.pos;
	  			var s_no = pos + 1;
	  			var currentElement = <?=json_encode($projectPhysicalProgress)?>;
	  			var returnDiv = s_no+'. '+currentElement[pos].name;
	  			return returnDiv;
	  		},
	  		events: {
	  			click: function(e) {
	  				console.log(this);
	  				var pos = this.pos;
	  				var s_no = pos + 1;
	  				var currentElement = <?=json_encode($projectPhysicalProgress)?>;
	                //alert(currentElement[pos].tts_url);
	            }
	        },
	        useHTML: true
	    }
	},
	series: [{
		name: '',
		data: <?=json_encode($projectPhysicalProgress)?>
	}]
});
	var historyData = {};
	var historyPath = {};
	var mainData = {};

	$(document).on('click', '.back', function(){
			// historyData.pop();
			// historyPath.pop();
			var referId = $(this).attr('data-referId');

			historyData[referId].pop();
			historyPath[referId].pop();
			
			console.log(historyData[referId].length, 'TOTAL RECORDS ON BACK');
			if(historyData[referId].length){
				console.log("MOVING TO", historyData[referId][historyData[referId].length - 1]);
				$('#path-'.referId).text(historyData[referId][historyData[referId].length - 1]);
				$('#path-'.referId).css('display', 'block');
				tasktimelinegraphfill(historyData[referId][historyData[referId].length - 1], referId);
				////$('#reset').css('display', 'block');
				$('.'+referId).css('display', 'block');
			}else{
				console.log( mainData[referId])
				$('#path-'.referId).text("");
				$('#path-'.referId).css('display', 'none');
				var data = {};
				data.graphDataTimeline = mainData[referId][0];
				data.type = "TASK";
				tasktimelinegraphfill(data, referId);

				$('.'+referId).css('display', 'none');
			}
		});
	function taskDrill(type, ids, id, ele=''){
		$('.'+ele).css('display', 'block');
		if(type=="subtask"){
			$.ajax({
				type: 'post',
				data: {elementtype: type, ids: ids, id: id},
				dataType: 'json',
				url: '<?=base_url('dashboard/dashboardTaskTimelineGraphDrill');?>'
			}).done(function(data) {
					// If successful
					//alert(data.path)
					$('#path').text(data.path);
					$('#path').css('display', 'block');
					historyPath[ele].push(data.path);
					tasktimelinegraphfill(data.task_timeline, ele);
					historyData[ele].push(data.task_timeline);
					console.log(historyData.length, 'TOTAL RECORDS');
				   ////$('#reset').css('display', 'block');
				   $('.'+ele).css('display', 'block');
				}).fail(function(jqXHR, textStatus, errorThrown) {
					// If fail
					console.log(textStatus + ': ' + errorThrown);
				});
			}else{
				$.ajax({
					type: 'post',
					data: {elementtype: type, ids: ids, id: id},
					dataType: 'json',
					url: '<?=base_url('dashboard/dashboardTaskTimelineGraphDrill');?>'
				}).done(function(data) {
					// If successful
					// $('#path').text(data.path);
					// $('#path').css('display', 'block');
					$('#path').text(data.path);
					$('#path').css('display', 'block');
					tasktimelinegraphfill(data.task_timeline,ele);
					historyData[ele].push(data.task_timeline);
					historyPath[ele].push(data.path);
				   ////$('#reset').css('display', 'block');
				   $('.'+ele).css('display', 'block');
				}).fail(function(jqXHR, textStatus, errorThrown) {
					// If fail
					console.log(textStatus + ': ' + errorThrown);
				});
			}
		}
	</script> -->
</body>
</html>