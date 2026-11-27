<!doctype html>
<html lang="en">

<head>

	<meta charset="utf-8" />
	<title>Activity Gallery</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php $this->load->view('dashboard/common/dashhead');?>
	<link rel="stylesheet" href="<?=base_url('assets/public/css/jquery.fancybox.min.css')?>">
	<!-- Summernote css -->
	<link href="<?=base_url('assets/public/css/summernote-bs4.min.css')?>" rel="stylesheet" type="text/css" />
	<link rel="stylesheet" href="<?=base_url('assets/public/css/jquery.fancybox.min.css');?>"/>
	 <link rel="stylesheet" href="<?=base_url('assets/public/css/owl.carousel.min.css')?>"/>
      <link rel="stylesheet" href="<?=base_url('assets/public/css/owl.theme.default.min.css')?>"/>

	
	<meta content="" name="description" />
	<meta content="pwc" name="author" />
	<!-- App favicon -->
	<!-- <link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/> -->
	<link rel="stylesheet" href="<?=base_url('assets/public/css/theme1.css');?>"/>
	<link rel="stylesheet" href="<?=base_url('assets/public/css/owl.carousel.min.css');?>"/>
	<link rel="stylesheet" href="<?=base_url('assets/public/css/owl.theme.default.min.css');?>"/>
	<link rel="stylesheet" href="<?=base_url('assets/public/css/jquery.fancybox.min.css');?>"/>


	<style>
	.page-title-box {
    padding-bottom: 0px !important;
}
		body{
			overflow-x: hidden;
		}

		#page-topbar{
	background-image: linear-gradient(#3435f75c, #0b0c7900);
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




/* new css code for test*/

#ActivityImageSlider .owl-nav {
    position: absolute;
    top: 35%;
    right: 0;
    left: 0;
    height: 0;
}
#ActivityImageSlider .owl-nav button{
    background: #6373ff;
    width: 30px;
    height: 30px;
    line-height: 25px;
}
#ActivityImageSlider .owl-nav button.owl-prev{
	position: absolute;
	left: 0;
}
#ActivityImageSlider .owl-nav button.owl-next{
	position: absolute;
	right: 0;
}
#ActivityImageSlider .owl-nav button span{
	font-size: 40px;
    color: #fff;
}

#ActivityImageSlider .owl-item{
	border: 5px solid #fff;
	border-radius: 5px;
	box-shadow: 0 0 5px 0 #e3e3e3;
}
.activeThreeUsers li{
	border-right: 1px dashed #ccc;
	    font-size: 17px;
    padding-right: 8px;
}
.activeThreeUsers li:last-child{
	border-right: 0;
}
.activeThreeUsers li img{
width: 33px;
border: 1px solid #ccc;
padding: 3px;
border-radius: 20px;
}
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
				min-width: 150px;
				left: 0;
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
				/*height: 200px;*/
				height: 160px;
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
.highlights_info .project_name {
    float: left;
    /*width: 76%;*/
    margin-left: 0;
    margin-top: 5px;
}
.dataCount{
	float: right;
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
        top: 5px;
    font-weight: 600;
    font-size: 20px;
}
.highlights_info{
	    /*background: #5b5b7a;*/
	    position: relative;
	    background: url('https://www.theleaflet.in/wp-content/uploads/2020/04/Central-Vista-Project.png');
	    background-size: cover;
	    background-attachment: fixed;
	    padding-top: 10px;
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
    padding: 8px 25px;
        font-size: 20px;
}
.projectDetailsNew{
	border-radius: 6px;
    display: flow-root;
    padding: 8px;
}
[data-tooltip]{
   text-align:left;
 }

.fancybox-caption__body{
	margin:0 auto;
	text-align: left;
}
.highlight_counts{
	    min-width: 7%;
}
.highlight_counts a{
	display: block;
}
.tooltip .tooltip-inner {
        max-width: 600px;
        line-height: 20px;
    }

    /*responsive*/
    @media screen and (max-width: 1024px) {
  .top_two_right{
  	left: 0 !important;
  }
  .projectDetailsNew{
  	display: flex !important;
  	align-items: center;
  	    min-height: 86px;
  }
  .highlight_counts {
    min-width: 23%;
}
.highlights_info .project_name{
	width: 100% !important;
}
}
@media screen and (max-width: 768px) {
	body[data-layout=horizontal] .page-content {
    margin-top: 0;
    padding-top: 25px;
}
.project_name h5{
    font-size: 14px !important;
	}
	.project_name small{
		    font-size: 15px;
	}
	.highlight_counts {
    min-width: 35%;
}
.projectDetailsNew{
	min-height: 133px;
}
}
@media screen and (max-width: 767px){
.projectDetailsNew {
    min-height: 78px;
}
.highlights_info .row .col-md-6:first-child{
	margin-bottom: 15px;
}
.highlight_counts {
    min-width: 18%;
}
}
@media screen and (max-width: 480px){
.top_two_right {
    left: -85px !important;
}
.highlight_counts {
    min-width: 27%;
}
}
@media screen and (max-width: 414px){
	.project-title .d-inline-block h3{
		font-size: 20px;
	}
	.top_two_right {
    left: -25px !important;
}
.project_name ul.list-inline{
	float: none !important;
	/*margin-top: 25px;*/
	display: inline-block;
	text-align: center !important;
}
.project_name ul.list-inline li{
	display: block !important;
	text-align: center;
    float: left;
    padding-right: 4px !important;
    margin-right: 4px;
	}
	.activeThreeUsers li{
	border-right: 0;
	text-align: left !important;
	font-size: 16px;
}
	}
@media screen and (max-width: 411px){
	.top_two_right {
    left: -20px !important;
}
.projectDetailsNew{
	display: grid !important;
	    text-align: center;
	}
	.highlights_info .project_icon, .avatar-sm{
		width: 100%;
	}
	.highlight_counts {
    min-width: auto;
    margin-bottom: 10px;
}
.project_name h5 a{
	width: 100% !important;
    font-size: 16px;
}
.project_name ul.list-inline{
	float: none !important;
	margin-top: 25px;
	display: inline-block;
	text-align: center !important;
}
.project_name ul.list-inline li{
	display: block !important;
	text-align: center;
    float: left;
    padding-right: 6px !important;
    margin-right: 6px;
	}
.project-title .d-inline-block h3{
	font-size: 20px;
} 
.activeThreeUsers li{
	border-right: 0;
}
}
@media screen and (max-width: 375px){
	.project_name ul.list-inline li{
		 padding-right: 5px !important;
		 font-size: 15px;
	}
	.project_name h5 a{
		font-size: 14px;
	}
	.top_two_right {
    left: -5px !important;
}
.project-title .d-inline-block h3 {
    font-size: 18px;
}
	}
	@media screen and (max-width: 360px){
		.project_name h5 a {
    font-size: 13px;
}
	}
/*new css codw ends here*/
</style>

</head>


<body>
	<div class="dark-overlay"></div>
	<div class="box">
	</div>
	<!-- Begin page -->
	<div id="layout-wrapper">

		<?php $this->load->view('common/cvdashheader');?> 

		<!-- ============================================================== -->
		<!-- Start right Content here -->
		<!-- ============================================================== -->
		<div class="main-content">

			<div class="page-content">
				<div class="container">

					<!-- start page title -->
					<div class="row">
						<div class="col-12">
							<div class="page-title-box d-flex align-items-center justify-content-between">
								<h4 class="mb-0 font-size-18">Latest Project Images</h4>

								<div class="page-title-right">
									<ol class="breadcrumb m-0">
										<li class="breadcrumb-item"><a href="<?=base_url('management/dashboard');?>">Management Dashboard</a></li>
										
										<li class="breadcrumb-item active"> Latest Project Images </li>
									</ol>
								</div>

							</div>
						</div>
					</div>
					<!-- end page title -->


					<!-- Page-content -->
					<div class="row">

					<?php // print_data($activities_images); 
							$i = 1;
						foreach ($activities_images as $date => $activity) {   ?>
										
						<!-- thumb slider -->
						<div class="col-12">							
							<div class="card">
								<div class="card-body">

									<div class="row align-items-center">	

										<div class="col-1 pr-0">
											<h5> <?=$date?> </h5>
										</div>
										<div class="col-11">
											<div class="row align-items-center">
												<div class="col-md-11">


												<div class="owl-carousel carousel<?=$i?>">
													<?php if(is_array($activity)){ $j=1; foreach ($activity as $key => $value) { ?>
													
													<div class="item">
												      <a href="<?php if($value['image']!=''){echo base_url(ACTIVITY_IMAGE."/".$value['image']);}else{ echo base_url("uploads/aqi_images/".$value['wk0_img']);}?>"
												       class="fancybox" data-fancybox="gallery<?=$value['updated_month'].$value['updated_year']?>" 

												       data-content="<?php if($value['activity_title']!=''){echo $value['activity_title'];}else{if(!$all_activity_image){echo 'Air Quality Index';}else{echo $value['project_title'];}}?>"

												       data-caption="
												       <?php if($value['image']!=''){ if($all_activity_image) echo "Project: ".$value['project_title']."<br>";?><?='Task: '.$value['all_parent_tasks_title']?><br><?='Activity: '.$value['activity_title']?><br><?='Activity progress: '.$value['dataStatus']['activity_progress'].'%'?><br><?=$value['dataStatus']['delayedByLabel'].' '.$value['dataStatus']['taskDelayedBy'].' '?><?=$value['dataStatus']['expectedEndDateLabel'].$value['dataStatus']['expectedEndDate']?><br><?='Uploaded on: '.date('M j,Y', strtotime($value['created_on'])) ;} else{ if($all_activity_image) echo "Project: ".$value['project_title']."<br>";?><?='Title: Air Quality Index'?><br><?='Uploaded on: '.date('M j,Y', strtotime($value['created_on']));}?>">
												        <img src="<?php if($value['image']!=''){echo base_url(ACTIVITY_IMAGE."/".$value['image']);}else{ echo base_url("uploads/aqi_images/".$value['wk0_img']);}?>" alt="">
												        
												      </a>
												    </div>

												    <?php if($j > 30){break;}  $j++;	}
												} ?>

												</div>

											</div>
											<div class="col-md-1">

												 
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
												


											</div>
										</div>
										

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
					<?php $i++; } ?>

					

					
					<!-- End Page-content -->


					<?php $this->load->view('dashboard/common/dashfooter');?>
				</div>
				<!-- end main content-->

			</div>


			<!-- END layout-wrapper -->

			<!-- JAVASCRIPT -->
			<?php $this->load->view('dashboard/common/dashfoot');?>
			<script async src="<?=base_url('assets/public/js/jquery.fancybox.min.js');?>"></script>
			<!-- Summernote js -->
			<script src="<?=base_url('assets/public/js/summernote-bs4.min.js');?>"></script>
			<script src="<?=base_url('/assets/public/js/owl.carousel.min.js');?>"></script>
			<script src="<?=base_url('assets/public/js/jquery.fancybox.min.js') ?>"></script>

		</div>
		<script>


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
			   		

				}

			});
		});
	</script>
	






</body>
</html>
