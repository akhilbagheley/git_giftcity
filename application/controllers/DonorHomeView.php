<!doctype html>

<html lang="en">    
    <head>
        <meta charset="utf-8" />
        <title>Home</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="" name="description" />
        <meta content="pwc" name="author" />
        <!-- App favicon -->
        <link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
        <link rel="stylesheet" href="<?=base_url('assets/public/css/theme1.css');?>"/>
        <?php $this->load->view('common/dashhead');?>
        <?php $this->load->view('common/dashheader');?>
        <style>

.button_type {
    background: #ff9f00;
    padding: 19px;
    border-radius: 23px 0px 0px 0px;
    cursor: pointer;
    box-shadow: -5px -1px 9px 0px #000000;
}
section.footer_button {
    bottom: 0px;
    right: 0%;
    position: fixed;
    z-index: 9;
}
.icon {
    position: relative;
    margin: 0 auto;
    text-align: center;
}
.Recent_popup {
    top: 22%;
    right: 0%;
    position: fixed;
    background: white;
    z-index: 999;
    width: 380px;
    height: 100vh;
    box-shadow: 7px 6px 12px 8px;
}
.close_icon {
    position: relative;
    margin-bottom: 0px;
    cursor: pointer;
}
.close_icon .fa.fa-times {
    position: absolute;
    top: -24px;
    right: 2px;
    border-radius: 50%;
    font-size: 13px;
}
.fa-times:before {
    content: "\f00d";
}
.Recent_popup .card-header {
    background: #0059ac;
    color: white;
    text-align: center;
    border-bottom: 2px dotted white;
    padding: 6px;
}
.icon img {
    width: 30px;
    margin: 0 auto;
}
.icon {
    position: relative;
    margin: 0 auto;
    text-align: center;
}
.footer_button label {
    color: white;
    text-align: center;
    font-size: 10px;
    cursor: pointer;
}

			.activecalendardate .date_data, .active-meeting.date_data {
			color: #ff9f00;
			border: 2px solid #ff9f00;
			border-radius: 3px;
			padding-top: 9px !important;
			padding-bottom: 9px !important;
			}
            #container {
            height: 400px;
            }
            
            .highcharts-figure,
            .highcharts-data-table table {
            min-width: 310px;
            max-width: 800px;
            margin: 1em auto;
            }
            .r-1mlwlqe {
            flex-basis: auto;
            width: 93% !important;
            }
            .Meeting_Sch {
            height: auto !important;
            padding-bottom: 7px;
            }
            
            .highcharts-data-table table {
            font-family: Verdana, sans-serif;
            border-collapse: collapse;
            border: 1px solid #ebebeb;
            margin: 10px auto;
            text-align: center;
            width: 100%;
            max-width: 500px;
            }
            
            .highcharts-data-table caption {
            padding: 1em 0;
            font-size: 1.2em;
            color: #555;
            }
            
            .highcharts-data-table th {
            font-weight: 600;
            padding: 0.5em;
            }
            
            .highcharts-data-table td,
            .highcharts-data-table th,
            .highcharts-data-table caption {
            padding: 0.5em;
            }
            
            .highcharts-data-table thead tr,
            .highcharts-data-table tr:nth-child(even) {
            background: #f8f8f8;
            }
            
            .highcharts-data-table tr:hover {
            background: #f1f7ff;
            }
            .newcalandarwrapper{margin:0px auto; width:700px; max-width: 100%;}
            .newcalandarwrapper {
            margin: 0px auto;
            max-width: 100%;
            padding: 0px 0;
            }
            #calandardays, #smallcalandardays {
            margin: 0 auto 0;
            padding: 0;
            max-width: 100%;
            font-size: 8px;
            font-weight: 600;
            }
            
            ul#calandardays li, ul#smallcalandardays li {
            display: inline;
            /* padding: 5px 10px !important;*/
            width: 13.286%;
            float: left;
            margin-right: 1%;
            margin-bottom: 10px;
            border-radius: 4px;
            color: #000;
            position: relative;
            text-align: center;
            text-transform: uppercase;
            }
            
            #currentmonth i {
            font-size: 10px;
            cursor: pointer;
            margin: 0 25px;
            color: #ff8900;
            width: 10px;
            border-radius: 20px;
            padding: 0;
            margin-top: 2px;
            }
            
            /*body {
            overflow: hidden;
            }*/
            g.highcharts-no-tooltip.highcharts-button.highcharts-contextbutton.highcharts-button-normal {
            display: none;
            }
            text.highcharts-title {
            display: none !important;
            }
            text.highcharts-subtitle {
            display: none;
            }
            /* svg.highcharts-root {
            overflow: hidden;
            vertical-align: middle;
            height: 160px;
            width: 100% !important;
            }*/
            g.highcharts-no-tooltip.highcharts-button.highcharts-contextbutton {
            display: none;
            }
            
            
            .tab-menu { 
            margin-top:0px; 
            width: 278px;
            margin: 0 auto;
            position: absolute;
            top: -10px;
            right: 12px;
            background: #f8f8fb;
            }
            .tab-menu ul { margin:0; padding:0; list-style:none; display: -webkit-box; display: -webkit-flex; display: -ms-flexbox; display: flex; }
            .tab-menu ul li { -ms-flex-preferred-size: 0; flex-basis: 0; -ms-flex-positive: 1; flex-grow: 1; max-width: 100%; text-align:center; }
            .tab-menu ul li a { 
            color: #fff; 
            text-transform: capitalize; 
            letter-spacing: 0.44px; 
            font-weight:bold; 
            display:inline-block; 
            padding:18px 26px; 
            display:block; text-decoration:none; 
            transition:0.5s all; 
            background: #d0d062; 
            border: 2px solid #d0d062; 
            border-bottom: 0;
            border: none;
            background: none;
            color: #495057;
            padding: 2px 1px; 
            border: 1px solid #ff9f00;
            font-weight: 600;
            font-size: 11px;
            }
            .tab-menu ul li a:hover { 
            background:#d0d062; 
            color:#fff; 
            text-decoration:none; 
            background:#ff9f00;
            }
            .tab-menu ul li a.active { 
            background:#f4fcce; 
            color:#000; 
            text-decoration:none; 
            color: white;
            background: #ff9f00;
            padding: 2px 1px;
            font-weight: 600;
            }
            
            .tab-box { 
            display:none; 
            }
            
            .tab-teaser { max-width:800px; width:100%; margin:0 auto; }
            .tab-main-box { 
            background:#f4fcce; 
            padding: 0px 0px; 
            border:2px solid #d0d062; 
            margin-top:-2px;
            background: none;
            border: 1px solid #d4d4d4;
            padding-top: 16px;
            border: none;
            }
            
            text.highcharts-credits {
            display: none;
            }
            .cont1 {
            width: 277px;
            margin: 0 auto;
            }
            
            .cont2 {
            width: 115px;
            margin: 0 auto;
            position: absolute !important;
            }
            .row.Second_Row{
            margin: 0px;
            }
            ul.verti-timeline.list-unstyled {
            margin-left: 0px;
            }
            
            .verti-timeline .event-list {
            padding: 0 0 10px 15px;
            }
            
            .verti-timeline .event-list .event-timeline-dot {
            left: 0px;
            }
            
            .media {
            margin: 0px 11px;
            }
            .Second_Row .Card_Border {
            height: 300px;
            }
            .waves-effect {
            border: none;
            }
            
			
			.activecalendardate .date_data{
            border:none;
			}
            .date_data {
            
            width: 31px;
            
            margin-bottom: 11px;
            
            }
			.activecalendardate .date_data , .active-meeting.date_data{color: #ff9f00; border: 1px solid #ff9f00; border-radius: 3px;    padding-top: 9px !important; padding-bottom:  9px !important;  }
			.activecalendardate1 .date_data{background: #ff9f00; color: #fff;}
            
            iframe#twitter-widget-0 {
            width: 197px !important;
            }
            
            .Card-3, .Card-1, .Card-2 {
            width: 100%;
            height: 75px !important;
            align-items: center;
            justify-content: space-around;
            margin-left: 0px;
            margin-right: 0px;
            }
            
            .com1 p {margin-bottom: 0px;}
            
            .row20 {
            text-align: center;
            border-right: 1px solid white;
            }
            
            .com1 h2.Project2 {
            margin-bottom: 0px;
            }
            
            .row20:last-child {
            border-right: 0px;
            }
            
            @media screen and (max-width: 768px) {
            .col-md-3.Left_Panel {
            max-width: 20%;
            }
            }
            
            .media-body {
            font-size: 11px;
            }
            .media-body div {
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            }
			
            
            @media screen and (min-width: 768px) {
            .Left_Panel.col-md-2 {
            max-width: 20.66667%;
            }
            
            .col-md-10.Right_Sec {
            flex: 0 0 80.33333%;
            max-width: 79.33333%;
            }
            }
			
            ul.schedule-list {
			margin-bottom: 0px;
			margin-top: 4px;
            }
            ul.schedule-list li {
			font-size: 11px;
			display: flex;
			justify-content: space-between;
			}
            .schedule-list span {
			float: unset;
			}
            
            .schedule-list :before{
			
			left: 23px;
			height: 5px;
			width: 5px;
			
			margin: 5px 0 0;
			
            }
            #currentmonth{
			justify-content: center;
            }
            .card.Social {
			border-radius: 0px 0px 10px 10px;
            }
            .set_pd input[type=radio] {
			accent-color: #005bae !important;
			}
			
			.TaskCard {
			margin-top: 0px ; 
			}
			.card-body.Meeting_Sch {
			padding: 5px 3px;
			
			}
			.schedule-list :before {
			left: 7px;
			}
			.Meeting_Title{
			margin-top: 0px !important;
			}
			.card.meetingScheduler {
			border-radius: 0px 0px 10px 10px;
			}
			
			.card.meetingScheduler .Meeting_Title {
			padding: 0px 8px;
			} 
			p.text-dark.Subtitle{
			margin-bottom: 0px;
			}
			.Project {
			width: 100%;
			padding-left: 1px;
			padding-right: 1px;
			font-size: 10px;
			font-weight: 500;
			}
			.Project2 {
			font-size: 20px;
			}
			.row20 {
			width: 50%;
			}
			.col-md-4.kpi-section {
			padding-left: 0px;
			padding-right: 10px;
			}
			.com1 h2.Project2 {
			margin-bottom: 0px;
			font-size: 15px;
			margin-top: 4px;
			}
			.com1 p.Project {
			font-size: 11px;
			}
			@media (min-width: 1580px) and (max-width:2000px){
			.card-body.Twitter_Card {
			height: 250px !important;
			}
			.css-1dbjc4n.r-1udh08x {
			max-height: 240px !important;
			}
			}
			
			.welcomeShare{
			margin-top: 18px !important;
			}
			
			.card.Social {
			height: 216px;
			}
			
			.Card-3 {
			margin-bottom: 0px;
			}
			
			
			
			.activecalendardate .date_data, .active-meeting.date_data {
			padding: 0px 0px !important;
			}
			
			.date_data {
			margin-bottom: 4px;
			border: none !important;
			margin-top: 3px;
			}
			
			.item.activecalendardate1.activecalendardate span.day {
			background: #ff9f00;
			color: white;
			padding: 3px 6px;
			border-radius: 3px;
			}
			
			
			
			.activecalendardate1 .date_data {
			background: none;
			}
			
			
			.active-meeting span.day {
			border: 1px solid #ff9f00;
			padding: 1px 6px;
			border-radius: 3px;
			}
			
			.date_data 
			span.day {color: black;}
			
			.activecalendardate .date_data {
			background: none;
			}
			
			
			
			.activecalendardate1 span.day {
			background: #ff9f00;
			color: white;
			padding: 2px 6px;
			border-radius: 2px;
			}
			
			.activecalendardate .date_data span.day {
			background: #ff9f00;
			color: white;
			padding: 2px 6px;
			border-radius: 3px;
			}
			.Add-View a, .View_ROD a {
			color: #015aab;
			}
			.date_data span.day {
			color: black;
			
			}
			
			/*.activecalendardate .date_data, .active-meeting.date_data {
			padding: 0px 0px !important;
			}
			
			.date_data {
			margin-bottom: 9px;
			border: none !important;
			}
			
			.item.activecalendardate1.activecalendardate span.day {
			background: #ff9f00;
			color: white;
			padding: 3px 6px;
			border-radius: 3px;
			}
			
			
			
			.activecalendardate1 .date_data {
			background: none;
			}
			
			
			.date_data.active-meeting span.day {
			border: 1px solid;
			padding: 1px 6px;
			border-radius: 3px;
			}*/
			
			
			body[data-layout=horizontal] .page-content {
			padding-bottom: 21px;
			}
			.Left_Panel {
			min-height: 606px;
			}
			.socialFortwitter::-webkit-scrollbar {
			width: 0px;
			}
			
			/* rack */
			.socialFortwitter::-webkit-scrollbar-track {
			background: #ffffff; 
			}
			
			/* Handle */
			.socialFortwitter::-webkit-scrollbar-thumb {
			background: #fff; 
			}
			
			/* Handle on hover */
			.socialFortwitter::-webkit-scrollbar-thumb:hover {
			background: #ffffff; 
			}
			/* Track */
			.socialFortwitter::-webkit-scrollbar-track {
			background: white; 
			}
			
			/* Handle */
			.socialFortwitter::-webkit-scrollbar-thumb {
			background: white; 
			}
			
			/* Handle on hover */
			.socialFortwitter::-webkit-scrollbar-thumb:hover {
			background: white; 
			}
			
			.financeForheight{
			height: 244px;
			}
			.recentBtn {
			margin-top: 0.5rem;
			}
			.donorWiseDis{
			width: 250px;
			margin: 0 auto;
			}
			.bordersection {
			border: 3px solid #0159aa ;
			height: 42px;
			border-radius: 10px;
			width: 6px;
			}
			.Team_Meeting {
			font-size: 12px;
			line-height: 17px;
			margin-bottom: 0px;
			}
			.Team_Meeting span {
			font-size: 11px;
			color: #8c8686;
			}
			
			.meetingrow .row {
			margin: 0px;
			}
			.meetinghi {
			max-height: 123px;
			overflow-y: auto;
			overflow-x: hidden;
			padding-bottom:8px;
			}
			.card.card_body {
			background: white;
			height: 51px;
			box-shadow: 0px 0px 3px 0px #7b7777;
			padding: 4px;
			margin-bottom: 9px;
			margin:0px 12px;
			}
			.Team_Meeting a {
			overflow: hidden;
			display: -webkit-box;
			-webkit-line-clamp: 1;
			-webkit-box-orient: vertical;
			
			}
			.meetTeam{
			display: flex;
			align-items: center;
			padding-left: 0px;
			}
			.nomeetingavail {
			height: 36px !important;
			margin-bottom: 7px !important;
			}
			
			.nomeetingavail .row {
			margin: 0px !important;
			}
			
			.nomeetingavail .bordersection {
			height: 27px;
			}
			iframe#twitter-widget-0 {
			height: 153px !important;
			}
			.Twitter_Card {
			height: 156px !important;
			}
			.card.Social.socialFortwitter {
			height: 156px;
			}
			@media screen and (min-width: 1920px) {
			
			.Left_Panel {
			min-height: 100vh;
			}
			
			.Left-1 {
			font-size: 18px !important;
			}
			
			.card.Suvidha_1 h6 {
			font-size: 17px;
			}
			
			.card.Suvidha_1 p {
			font-size: 17px;
			}
			
			.card.Suvidha_1 {
			padding: 0px 14px;
			}
			
			.card.meetingScheduler .Meeting_Title {
			}
			
			.Add-View {
			font-size: 17px;
			}
			
			.View_ROD {
			font-size: 18px;
			}
			
			#currentmonth {
			font-size: 19px;
			align-items: center;
			}
			
			#currentmonth i {
			display: flex;
			align-items: center;
			margin-top: 0px;
			}
			
			ul#calandardays li, ul#smallcalandardays li {
			font-size: 13px;
			margin-bottom: 1px;
			}
			
			#calandardays, #smallcalandardays {
			font-size: 13px;
			}
			
			.welcomeShare {
			margin-bottom: 17px;
			}
			
			.meetingSchedulerCl {
			margin-bottom: 19px;
			}
			
			.financeForheight {
			height: 342px;
			margin-bottom: 23px;
			}
			.card.Social.recentActivityGr{
			height: 306px;
			margin-bottom: 23px;
			}
			.Project {
			font-size: 14px;
			}
			
			.Card-3, .Card-1, .Card-2 {
			height: 108px !important;
			}
			
			.event-list .media h5 {
			font-size: 15px !important;
			}
			
			.media-body {
			font-size: 16px;
			}
			
			.verti-timeline .event-list {
			padding-bottom: 13px;
			}
			h5.card-title.Financial {
			font-size: 18px;
			}
			
			.donorWiseDis {
			width: 295px;
			}
			
			.cont1 {
			width: 355px;
			}
			.recentBtn {
			margin-top: 19px;
			}
			.date_data {
			width: 49px;
			margin-bottom: 5px;
			}
			.date_data span.day {
			font-size: 11px;
			}.com1 h2.Project2 {
			margin-top: 7px;
			}
			.tab-menu ul li a {
			font-size: 15px;
			}
			
			.tab-menu {
			width: 384px;
			}
			
			.tab-main-box {padding-top: 38px;}
			
			.cont2 {
			width: 147px;
			}
			.Second_Row .Card_Border {
			height: 338px;
			}
			iframe#twitter-widget-0 {
			height: 194px !important;
			}
			.card.Social.socialFortwitter {
			height: 194px;
			}
			.card-body.Twitter_Card {
			height: 194px !important;
			}
			.com1 p.Project {
			font-size: 15px;
			}
			
			.com1 h2.Project2 {
			font-size: 20px;
			
			}
			}
			
			
#chartdiv3 {
    padding: 0px;
    position: relative;
    left: 0px;
    width: 653px;
    top: 7px;
    padding-right: 32px;
}

.card-title {
    font-size: 14px;
    margin: 0px !important;
    font-weight: 600;
}
#chartdiv3 text.highcharts-drilldown-axis-label {
    text-decoration: none !important;
    color: red !important;
    fill: #282727 !important;
    font-weight: 600 !important;
}

#chartdiv3 text{
	text-decoration: none !important;
	fill: #000 !important;
}
#chartdiv3 text tspan.highcharts-text-outline {
    stroke: none !important;
} 

			
		</style>
        
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid p-0">
                    <div class="row">
                        
                        <!--Left Panel-->
                        
                        <div class="col-md-2 Left_Panel">
                            <div class="card-2 welcomeShare">
                                <div class="card-title Left-1 mt-2 text-center">Welcome Back!</div>
                                <div class="card Suvidha_1">
                                    <div class="row">
                                        <div class="col-3 align-self-center p-0">
											<?php if($userDetail && $userDetail->user_image!=''){?>
												<img src="<?=base_url('uploads/profile/'.$userDetail->user_image);?>" alt="" class="img-fluid Profile-pic">
												<?php } else{ ?> 
												<img src="<?=base_url();?>assets/public/images/user.jpg" alt="" class="img-fluid Profile-pic">
											<?php } ?>
										</div>
                                        <div class="col-9 mt-2">
                                            <div class="text-primary p-2">
                                                <h6 class="text-dark"><?=$this->session->userdata('cv_user_full_name');?></h6>
                                                <p class="text-dark Subtitle"><?=$this->session->userdata('cv_user_designation');?></p>
											</div>
										</div>
									</div> 
								</div>
							</div>
                            <div class="card-2 mt-2 meetingSchedulerCl">
                                <div class="card-title Left-1 text-center" style="margin-bottom: 0px;">Meeting Schedule</div>
                                <div class="card meetingScheduler">
                                    <div class="card-body Meeting_Sch">
                                        <span class="meeting_schedules_hidden d-none"></span>
                                        <h4 class="card-title d-flex Meeting_Title" style="justify-content: space-between;" style="padding: 0px 10px;">
                                            <span class="Add-View">
                                                <a href="<?=base_url('dashboard/createmeetingschedule');?>" title="Click here">Add/View Meeting</a> 
											</span>
                                            <span class="View_ROD">
                                                <a href="<?=base_url('dashboard/viewrod');?>" title="Click here">View MoM</a>
											</span>
										</h4>
                                        <div class="col-md-12 newcalandarwrapper">
                                            <span class="total_slot_hidden"></span>
                                            <span class="booked_slot_hidden"></span>
                                            <div id="currentmonth"><i class="fa fa-angle-left fa-2x" id="prevmonth"  aria-hidden="true"></i> <span id="monthname"></span> <span id="yearname"></span> <i class="fa fa-angle-right fa-2x" id="nextmonth"  aria-hidden="true"></i></div>
                                            <ul id="calandardays" >
                                                <ul id="smallcalandardays">
                                                    <li>Mon</li>
                                                    <li>Tue</li>
                                                    <li>Wed</li>
                                                    <li>Thu</li>
                                                    <li>Fri</li>
                                                    <li>Sat</li>
                                                    <li>Sun</li>
												</ul>
                                                <div class="disablecalandar"></div>
                                                <div class="dateRange checkbox_divs" id="dateRange"></div>
                                                <div id="bookingresultdaily"></div>
											</div>
                                            <div id="schedule-list-container">
                                                <ul class="schedule-list"></ul>
											</div>
										</div>
										
                                        <div class="pd" id="divMeetingSchedles">
											
											<!--
												<hr style="background: #a73136; margin-bottom: 6px; opacity: 0.3; margin-top: 6px;">
												<p style="margin-bottom: 0px; font-size: 12px; color: black; font-weight: 600;text-align: center;">05 Apr | Wed</p>
												<hr style="background: #a73136; margin-bottom: 2px; opacity: 0.3; margin-top: 6px;">
												<div class="meetinghi">
												<div class="card card_body mt-2 meetingrow">
												<div class="row">
												<div class="col-md-2">
												<div class="bordersection"></div>
												</div>
												<div class="col-md-9 meetTeam" >
												<h4 class="Team_Meeting">
												<a href="" title="Review Meeting12">Review Meeting12</a>
												<span>03:00 PM-04:00 PM</span>
												
												</h4>
												</div>
												</div>
                                                </div>
												<div class="card card_body mt-2 meetingrow">
												<div class="row">
												<div class="col-md-2">
												<div class="bordersection"></div>
												</div>
												<div class="col-md-9 meetTeam">
												<h4 class="Team_Meeting">
												<a href="" title="Review Meeting121">Review Meeting121</a>
												<span>03:00 PM-04:00 PM</span>
												</h4>
												</div>
												</div>
												</div>
                                                <div class="card card_body mt-2 meetingrow">
												<div class="row">
												<div class="col-md-2">
												<div class="bordersection"></div>
												</div>
												<div class="col-md-9 meetTeam">
												<h4 class="Team_Meeting">
												<a href="" title="Review Meeting121">Review Meeting121</a>
												<span>03:00 PM-04:00 PM</span>
												</h4>
												</div>
												</div>
												</div>
												</div>
											-->
											
										</div>
									</div>
								</div>
								<!--   <div class="card-2 TaskCard mt-2">
									
                                    <div class="card-title Left-1 text-center w-100" style="    margin-bottom: 6px;">Social Sources</div>
                                    <div class="card Social socialFortwitter">
									<div class="card-body Twitter_Card" style="height: 200px;padding:0px;">
									<a class="twitter-timeline" href="https://twitter.com/UWMumbai?ref_src=twsrc%5Etfw" data-widget-id="twt1" data-chrome="nofooter noborders transparent" >Tweets by UWMumbai</a> <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>
									</div>
                                    </div>
								</div>  -->
								
							</div>
                            
                            <!--Left Panel Ends-->
                            
                            <!--Right Panel Begins-->
                            
                            <div class="col-md-10 Right_Sec">
                                <div class="">
                                    <div class="row" style="margin: 0px;">
                                        <div class="col-md-4 kpi-section">
                                            <div class="">
                                                <div class="Card-1 card-body d-flex p-1">
                                                    <div class="row20">
                                                        <div class="com1">
                                                            <p class="text-light Project">Total No. of<br>Suvidha Centres</p>
														</div>
                                                        <div class="com1">
                                                            <a href="<?=base_url()?>master/projects" target="_blank" title="Click here">
                                                                <h2 class="Project2 "><?=$project_status['total_projects']?></h2>
															</a>
														</div>
													</div>
                                                    <div class="row20" >
                                                        <div class="com1 ">
                                                            <p class="text-light Project ">Active No. of<br>Suvidha Centres</p>
														</div>
                                                        <div class="com1">
                                                            <a href="<?=base_url()?>master/projects?status=1" target="_blank" title="Click here">
                                                                <h2 class="Project2"><?=$project_status['active_projects']?></h2>
															</a>
														</div>
													</div>
                                                    <div class="row20">
                                                        <div class="com1">
                                                            <p class="text-light Project">Completed No. of <br>Suvidha Centres</p>
														</div>
                                                        <div class="com1">
                                                            <a href="<?=base_url()?>master/projects?completed=1" target="_blank" title="Click here">
                                                                <h2 class="Project2"><?=$project_status['completed_projects']?></h2>
															</a>
														</div>
													</div>
												</div>
                                                <div class="Card-2 card-body d-flex p-2">
                                                    <div class="row20">
                                                        <div class="com1">
                                                            <p class="text-dark Project">Cost Allocated <br>(in ₹)</p>
														</div>
                                                        <div class="com1">
                                                            <a href="<?=base_url()?>dashboard/project_list_kpi" target="_blank" title="Click here">
                                                                <h2 class="Project2"><?=number_format(round($project_status['total_allocated_cost'], 4))?></h2>
															</a>
														</div>
													</div>
                                                    
                                                    <div class="row20">
                                                        <div class="com1">
                                                            <p class="text-dark Project">Expenditure Incurred (in ₹)</p>
														</div>
                                                        <div class="com1">
                                                            <a href="<?=base_url()?>dashboard/project_list_kpi" target="_blank" title="Click here">
                                                                <h2 class="Project2 "><?=number_format(round($project_status['total_expenditure_incurred'], 4))?></h2>
															</a>
														</div>
													</div>
                                                    <div class="row20">
                                                        <div class="com1">
                                                            <p class="text-dark Project">Funds <br>Utilized</p>
														</div>
                                                        <div class="com1">
                                                            <a href="<?=base_url()?>dashboard/project_list_kpi" target="_blank" title="Click here">
                                                                <h2 class="Project2 "><?=number_format(round($project_status['total_fund_utilized'], 4))?></h2>
															</a>
														</div>
													</div>
												</div>
                                                
                                                <div class="Card-3 card-body d-flex p-1">
                                                    <div class="row20">
                                                        <?php if($apr_type=='approver'){ ?>
                                                            <div class="com1">
                                                                <p class="text-dark Project">Approvals  <br>
																Pending</p>
															</div>
                                                            <div class="com1">                                                            
                                                                <a href="<?=base_url('notification/index/'.encrypt('approval'))?>" title="Click here">
                                                                    <h2 class="Project2"><?php if(!empty($approval_req)){ echo number_format_custom(count($approval_req)); }else{ echo '0'; } ?>
																	</h2>
																</a>
															</div>
															<?php }else{ ?>
                                                            <div class="com1">
                                                                <p class="text-dark Project">Approval   <br>
																Request</p>
															</div>
                                                            <div class="com1">                                                            
                                                                <a href="<?=base_url('notification/approvalrequest/')?>" title="Click here">
                                                                    <h2 class="Project2"><?php if(!empty($approval_req)){ echo number_format_custom(count($approval_req)); }else{ echo '0'; } ?>
																	</h2>
																</a>
															</div>
														<?php } ?>
													</div>
                                                    <div class="row20">
                                                        <div class="com1">
                                                            <p class="text-dark Project">Tickets Created  <br>by you</p>
														</div>
                                                        <div class="com1">
                                                            <a  href="<?=($tts_tasks_created) ? base_url('tts/dashboard/ttsTasksListCreated') : 'javascript:void(0)'?>" title="Click here">
                                                                <h2 class="Project2"><?=number_format_custom($tts_tasks_created)?></h2>
															</a>
														</div>
													</div>
                                                    <div class="row20">
                                                        <div class="com1">
                                                            <p class="text-dark Project">Tickets Assigned  <br>
															to you</p>
														</div>
                                                        <div class="com1">
                                                            <a  href="<?=($tts_tasks_assigned) ? base_url('tts/dashboard/ttsTasksListAssigned') : 'javascript:void(0)'?>" title="Click here">
                                                                <h2 class="Project2 "><?=number_format_custom($tts_tasks_assigned)?></h2>
															</a>
														</div>
													</div>
												</div>
											</div>
										</div>
										
                                        <div class="col-md-4 Card_Border financeForheight" style=" display:none"> 
                                            <h5 class="card-title Financial donorWiseDis">Total Allocated Fund (<?php echo  @$donor_funds['total_donor_amount'];?> in ₹)</h5>
                                            <div id="finance"></div>
										</div>
										
                                        <div class="col-md-8 Card_Border" style="height: 242px;">
											<h5 class="card-title Financial cont1 text-center float-left" style="width: 124px !important;">Fund Utilization</h5>
											<h5 class="card-title Financial cont1 text-right float-right" style="position: relative;top: 8px;width: 249px;font-size: 13px;font-weight: 400;">Total Amount Donated:(₹ <?php echo number_format(@$donor_funds['total_donor_amount']);?>)</h5>
											<!-- <a href="<?php echo base_url()?>/Dashboard/suvidhaCenterList" style="float: right;position: relative;left: 247px;top: 23px;">Amount Breakup</a> -->

										<figure class="highcharts-figure">
										<div id="chartdiv3"></div>
									</figure>	
										</div>
									</div>
									
								</div>
                                
                                <div class="row Second_Row mt-4">
                                    <div class="col-md-12 d-flex" style="    padding-left: 0px;">
                                        <div class="kpi-section">
										</div>
                                        <div class="col-md-6 ml-2 Card_Border">
                                            <h5 class="card-title Financial cont1">Suvidha Centre Progress Summary</h5>
                                            
                                            
                                            
                                            <div id="constructionProjectSummary"></div>
                                            
                                            
										</div>
                                        <div class="col-md-6 ml-2 Card_Border">
                                            <h5 class="card-title Financial cont2">Ticket Status</h5>
                                            <div class="tab-teaser">
                                                <div class="tab-menu">
                                                    <ul>
                                                        <li><a href="#" class="active" data-rel="tab-1" style="border-radius: 8px 0px 0px 0px;">Partner Wise</a></li>
                                                        <li><a href="#" data-rel="tab-2" class="" style="border-radius: 0px 9px 0px 0px;">Suvidha Centre Wise</a></li>
                                                        
													</ul>
												</div>
                                                
                                                <div class="tab-main-box">
                                                    <div class="tab-box" id="tab-1" style="display:block;">
                                                        <div id="agencyWise" style="height:280px"></div>
													</div>
                                                    <div class="tab-box" id="tab-2">
                                                        <div id="ProjectWise" style="height:280px"></div>
													</div>
												</div>
											</div>
										</div>
                                        <!-- <div class="col-md-4">
                                            <div class="card-title Left-1 text-center w-100">Recent Activities</div>
                                            <div class="card Social">
                                            <div class="card-body">
                                            <ul class="verti-timeline list-unstyled">
                                            <?php if(!empty($user_activities)){ $i = 0;
                                                foreach ($user_activities as $user_activity) { ?>
                                                <li class="event-list">
                                                <div class="event-timeline-dot">
                                                <i class="bx bx-right-arrow-circle font-size-18"></i>
                                                </div>
                                                <div class="media">
                                                <div class="mr-3">
                                                <h5 class="font-size-14"><?=date('d M,Y', strtotime($user_activity->created_on));?></h5>
                                                </div>
                                                <div class="media-body">
                                                <div>
                                                <?=$user_activity->action?>
                                                </div>
                                                </div>
                                                </div>
                                                </li>
                                                
											<?php $i++; if($i > 4){break;} }  } else{ ?>
                                            <span class="head_notification">No activities</span>
                                            <?php  } ?>
                                            </ul>
                                            <?php if(!empty($user_activities)){ ?>
                                                <div class="text-center mt-4"><a href="<?=base_url('dashboard/useractivitylist')?>" class="btn btn-primary waves-effect waves-light btn-sm">View More <i class="mdi mdi-arrow-right ml-1"></i></a></div>
											<?php } ?>
                                            </div>
                                            </div>
										</div> -->
									</div>
								</div>
								
								<!-- Pie of pie chart here -->
								<div class="row" style="margin: 0px;display:none;">
									<div class="col-md-12 p-2 mt-1"> 
										<div class="">
											<div class="card-title Left-1 text-center">Recent Activities</div>
											<div class="card Social recentActivityGr">
												<div class="card-body" style="padding:5px 6px;">
													<?php $user_activities = get_user_activities($this->session->userdata('cv_user_id')) ?>
													<ul class="verti-timeline list-unstyled">
														<?php if(!empty($user_activities)){ $i = 0;
															foreach ($user_activities as $user_activity) { ?>
															<li class="event-list">
																<div class="event-timeline-dot">
																	<i class="bx bx-right-arrow-circle font-size-18"></i>
																</div>
																<div class="media">
																	<div class="mr-3">
																		<h5 class="font-size-14"><?=date('d M,Y', strtotime($user_activity->created_on));?></h5>
																	</div>
																	<div class="media-body">
																		<div>
																			<?=$user_activity->action?>
																		</div>
																	</div>
																</div>
															</li>
															
														<?php $i++; if($i > 3){break;} }  } else{ ?>
														<span class="head_notification">No activities</span>
														<?php  } ?>
													</ul>
													<?php if(!empty($user_activities)){ ?>
														<div class="text-center recentBtn"><a href="<?=base_url('dashboard/useractivitylist')?>" title="Click here" class="btn btn-primary waves-effect waves-light btn-sm">View More <i class="mdi mdi-arrow-right ml-1"></i></a></div>
													<?php } ?>
												</div>
											</div>
										</div>
										
									</div>
								</div>
								
								<!-- New Graph 31-05-23 start-->
								<!-- <div>
									<span class="note-title" style="font-weight: 500"><small>Click on chart elements to view drill-down</small></span>
									<figure class="highcharts-figure">
										<div id="chartdiv3"></div>
									</figure>	
								</div> -->
								<!-- New Graph 31-05-23 end-->

							</div>
							
							
                            
                            <!--Left Panel Ends-->
                            
						</div>
						
						
					</div>
					
				</div>
                
				<!-- JAVASCRIPT -->
				<script type="text/javascript">
					$(document).ready(function(){
						$(this).scrollTop(0);
					});
					
				</script>
				
				<?php $this->load->view('common/dashfooter');?>
				<?php $this->load->view('common/dashfoot');?>
				<script type="text/javascript" src="<?= base_url('assets/public/js/caleandar.js'); ?>"></script>
				<script type="text/javascript" src="<?= base_url('assets/public/js/demo.js'); ?>"></script>
				<script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>
				<script src="https://unpkg.com/@google/markerclustererplus@4.0.1/dist/markerclustererplus.min.js"></script>
				<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyANHYWLPKpXfd5Fv0JNEiNgGoQBhYjCFDc&callback=initMap&libraries=&v=weekly&" defer></script>
				
				
                <section class="footer_button">
					<div class="button_type">
						<div class="icon">
							<img src="<?=base_url('assets/public/images/Recent_Activities.png');?>">
						</div>
						<label>Recent<br>Activities</label>
					</div>
				</section>
				<!-- pop up Recent -->
				<section class="Recent_popup" style="display: none;">
					<div class="card-header">
						<div class="card-title">Recent Activities <p class="close_icon"><i class="fa fa-times" aria-hidden="true"></i></p>
						</div>
					</div>
					<div class="card-body">
						<?php $user_activities = get_user_activities($this->session->userdata('cv_user_id')) ?>
						
						<ul class="verti-timeline list-unstyled">
							<?php if (!empty($user_activities)) {
								$i = 0;
								foreach ($user_activities as $user_activity) { ?>
								<li class="event-list">
									<div class="event-timeline-dot">
										<i class="bx bx-right-arrow-circle font-size-18"></i>
									</div>
									<div class="media">
										<div class="mr-3">
											<h5 class="font-size-14"><?= date('d M,Y', strtotime($user_activity->created_on)); ?></h5>
										</div>
										<div class="media-body">
											<div>
												<?= $user_activity->action ?>
											</div>
										</div>
									</div>
								</li>
								<?php $i++;
									if ($i > 4) {
										break;
									}
								}
							} else { ?>
							<span class="head_notification">No activities</span>
							<?php  } ?>
						</ul>
						<?php if (!empty($user_activities)) { ?>
							<div class="text-center mt-4" style="display: none;"><a href="<?= base_url('dashboard/useractivitylist') ?>" class="btn btn-primary waves-effect waves-light btn-sm">View More <i class="mdi mdi-arrow-right ml-1"></i></a></div>
						<?php } ?>
					</div>
				</section>
				
				
				<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/highcharts.js"></script>
				<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/data.js"></script>
				<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/heatmap.js"></script>
				<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/drilldown.js"></script>
				<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/exporting.js"></script>
				<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/export-data.js"></script>
				<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/accessibility.js"></script>
				
				<!-- Resources -->
				<script src="https://cdn.amcharts.com/lib/5/index.js"></script>
				<script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
				<script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
				
				
				
				<script>
					 var baseUrl = '<?php echo base_url()?>';
					 Highcharts.chart('chartdiv3', {
                            chart: {
                                type: 'column',
                                inverted: true,
                                height: 210,
                                backgroundColor: null,
                                style: {
                                    fontFamily: 'Poppins,Helvetica,sans-serif',

                                }
                            },
                            credits: {
                                enabled: false
                            },
                            title: {
                                text: ''
                            },
                           
                            accessibility: {
                                announceNewData: {
                                    enabled: true
                                }
                            },
                            xAxis: {
                                type: 'category',
									labels: {
										style: {
										color: '#000',
										fontSize: '12px',
										

										}
									}
                            },
                            yAxis: {
                                title: {
                                    text: ''
                                }
                            },
                            legend: {
                                enabled: false,
									itemStyle: {
										color: '#000000',
										fontWeight: '100',
										fontSize: '15px'
									}
                            },
                            lang: {
                                drillUpText: '<<Back'
                            },
                            plotOptions: {
                                series: {
                                 cursor: 'pointer',
                                    borderWidth: 0,
                                    dataLabels: {
                                        enabled: true,
                                        format: '{point.y}'
                                    }
                                 //    point: {
                                 //     events: {
                                 //         click: function () {
                                 //             location.href = 'http://demopwc.in/nip/listing.php';
                                 //         }
                                 //     }
                                 // }
                                }
                            },
                            tooltip: {
                                headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
                                pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y}</b><br/>'
                            },
                            series: [{
                                name: "< Back ",
                                colorByPoint: true,
                                // colors: ['#2f7ed8','#910000','#8bbc21','#1aadce'],
                                data: [
                                    {
                                        name: "Allocated Amount",
                                        y: <?=@$donor_funds['total_donar_amount_donated'];?>,
                                        color: '#00c583',
                                       
                                        drilldown: "Firefox",
                                    },
                                    {
                                        name: "Unallocated Amount",
                                        y:<?=@$donor_funds['total_donar_amount_undonated'];?>,
                                        color: '#1572a1',
                                        
                                        drilldown: "Internet Explorer"
                                    }
                                ],
                                 dataLabels: {
						        style: {
						            fontSize: '12px', // Adjust the font size as per your requirement
						             fontWeight: 100,
						             textDecoration: 'none',
						        }
								},
                            }],
                            drilldown: {
                              drillUpButton: {
                                    position: {
                                        x: 0,
                                        y: -45,
                                    }
                                },
                                series: [{
                                        name: "Allocated Amount",
                                        id: "Firefox",
                                        
										  events: {
											 click: function (e) {
												var arrVal = e.point.index;
												//window.open(baseUrl+'listing/gaps_graph_list/'+arrVal+'/allocated'); 
												window.open(baseUrl+'Dashboard/suvidhaCenterList'); 
											 }
										  },
                                        data: [
                                               [
                                                   "Utilized Amount",
                                                   <?=@$donor_funds['total_donar_amount_donated_utlized'];?>
                                               ],
                                               [
                                                   "Unutilized Amount",
                                                   <?=@$donor_funds['total_donar_amount_undonated'];?>
                                               ]
											],
											dataLabels: {
										        style: {
										            fontSize: '12px', // Adjust the font size as per your requirement,
										            fontWeight: 500,
										            textDecoration: 'none',
										        }
										    },


										},
										{
										name: "Unallocated Amount",
										id: "Internet Explorer",
										events: {
												click: function (e) {
												var arrVal = e.point.index;
												//window.open(baseUrl+'listing/gaps_graph_list/'+arrVal+'/unallocated'); 
											}
										},
										data: [
											   [
												   "Utilized Amount",
												   0
											   ],
											   [
												   "Unutilized Amount",
												   <?=@$donor_funds['total_donar_amount_undonated'];?>
											   ]                   
										   ],

										     dataLabels: {
										        style: {
										            fontSize: '12px', // Adjust the font size as per your requirement
										             fontWeight: 400,
										              textDecoration: 'none',
										        }
										    },

										}
                                ]
                            }
                        });

                    
				

                    
				
				
				</script>
				<!-- Chart code -->
				
				
				
				<script>
					Highcharts.chart('agencyWise', {
						chart: {
							type: 'column'
						},
						title: {
							text: 'Agency Wise Assigned Ticket Status'
						},
						
						xAxis: <?=$tts_tasks_users?>,
						
						yAxis: {
							min: 0,
							title: {
								text: 'No. of Tickets '
							},
							stackLabels: {
								enabled: false,
								style: {
									fontWeight: 'bold',
									color: ( // theme
                                    Highcharts.defaultOptions.title.style &&
                                    Highcharts.defaultOptions.title.style.color
									) || 'gray'
								}
							}
						},
						legend: {
							align: 'center',
							x: 0,
							verticalAlign: 'bottom',
							y: 0,
							floating: false,
							backgroundColor:
                            Highcharts.defaultOptions.legend.backgroundColor || 'white',       
							
							shadow: false
						},
						tooltip: {
							headerFormat: '<b>{point.x}</b><br/>',
							pointFormat: '{series.name}: {point.y}<br/>Total: {point.stackTotal}'
						},
						plotOptions: {
							column: {
								stacking: 'normal',
								dataLabels: {
									enabled: false
								},
								cursor: 'pointer',
								point: {
									events: {
										
										click: function(e) { 
											
											var categories = e.point.series.xAxis.userOptions.categories;
											a = categories.indexOf(e.point.category);
											location.href = this.series.userOptions.url+'tts_task_status_id='+this.series.userOptions.datatype+'&agency_id='+e.point.series.xAxis.userOptions.users_id[a];  
											
										}
									}
								}
							}
							
						},
						series: <?=$user_series?>
						
					});
                    
                    
                    Highcharts.chart('ProjectWise', {
                        chart: {
                            type: 'column'
						},
                        title: {
                            text: 'Project Wise Ticket Status'
						},
                        xAxis:  <?=$tts_tasks_projects?>,
                        yAxis: {
                            min: 0,
                            title: {
                                text: 'No. of Tickets '
							},
                            stackLabels: {
                                enabled: false,
                                style: {
                                    fontWeight: 'bold',
                                    color: ( // theme
									Highcharts.defaultOptions.title.style &&
									Highcharts.defaultOptions.title.style.color
                                    ) || 'gray'
								}
							}
						},
                        legend: {
                            align: 'center',
                            x: 0,
                            verticalAlign: 'bottom',
                            y: 0,
                            floating: false,
                            backgroundColor:
							Highcharts.defaultOptions.legend.backgroundColor || 'white',
							
                            shadow: false
						},
                        tooltip: {
                            headerFormat: '<b>{point.x}</b><br/>',
                            pointFormat: '{series.name}: {point.y}<br/>Total: {point.stackTotal}'
						},
                        plotOptions: {
                            column: {
                                stacking: 'normal',
                                dataLabels: {
                                    enabled: false
								},
								point: {
									events: {
										
										click: function(e) { 
											
											var categories = e.point.series.xAxis.userOptions.categories;
											a = categories.indexOf(e.point.category);
											location.href = this.series.userOptions.url+'tts_task_status_id='+this.series.userOptions.datatype+'&project_id='+e.point.series.xAxis.userOptions.project_id[a];  
											
										}
									}
								}
								
							}
							
							
							
						},
                        series: <?=$project_series?>
						
					});
                    
					/*
						var donor_funds = <?= json_encode($donor_funds['donarFunds'])?>;
						console.log(donor_funds);
						Highcharts.chart('finance', {
						chart: {
						plotBackgroundColor: null,
						plotBorderWidth: null,
						plotShadow: false,
						type: 'pie',
						height:220,
						backgroundColor: null
						},
						title: {
						text: 'Donor Wise Fund Distribution',
						align: 'center'
						},
						tooltip: {
						pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
						},
						accessibility: {
						point: {
						valueSuffix: '%'
						}
						},
						plotOptions: {
						                    pie: {
						                        allowPointSelect: true,
						                        cursor: 'pointer',
						                        depth: 35,
						                        dataLabels: {
						                            enabled: false,
						                            format: '{point.name}'
						                        },
						                        showInLegend: true
						                    },
						                      series: {
						                            cursor: 'pointer',
						                            point: {
						                                events: {
						                                    click: function (e) {
						console.log(this);
						console.log(this.agency_id);
						var donarUrl = '<?= base_url('dashboard/donor_fund/')?>' + this.agency_id;
						window.location.href = donarUrl;
						//console.log('okkkkkkkkkkkkk');
						                                    }
						                                }
						                            }
						                        }
						                },
						legend: {
						layout: 'vertical',
						align: 'right',
						verticalAlign: 'middle',
						itemStyle: {
						fontSize:'10px',
						},
						},
						series: [{
						name: '',
						showInLegend: true, 
						colorByPoint: true,
						data: donor_funds
						}],
						
						});
						
					*/
					
					
                    
                    Highcharts.chart('constructionProjectSummary', {
						chart: {
							type: 'bar',
							backgroundColor: null,
							height: 280,
							
						},
						title: {
							text: ''
						},
						xAxis: {
							categories: ['Payment released', 'Invoice in-progress', 'Invoice submitted', 'Expenditure Incurred', 'Amount Allocated']
						},
						yAxis: {
							min: 0,
							title: {
								text: 'In ₹'
							}
						},
						legend: {
							reversed: true
						},
						
						plotOptions: {
							series: {
								stacking: 'normal',
								colorByPoint: true,
								dataLabels: {
									enabled: false,
								},
								cursor: 'pointer',
								                            point: {
									                                events: {
										                                    click: function () {
											//console.log(this);
											//console.log(this.category);
											var url = '';
											if(this.category == 'Payment released'){
												url = '<?= base_url('dashboard/finance_kpi/invoice_approved')?>';
											}
											if(this.category == 'Invoice in-progress'){
												url = '<?= base_url('dashboard/finance_kpi/invoice_inprogress')?>';
											}
											if(this.category == 'Invoice submitted'){
												url = '<?= base_url('dashboard/finance_kpi/invoice_raised')?>';
											}
											if(this.category == 'Expenditure Incurred'){
												url = '<?= base_url('dashboard/project_list_kpi/expenditure_incurred')?>';
											}
											if(this.category == 'Amount Allocated'){
												url = '<?= base_url('dashboard/project_list_kpi/amount_allocated')?>';
											}
											location.href = url;  
											
											                                        //Add URl
										                                    }
									                                }
								                            }
							},
							
						},
						series: [ {
							showInLegend: false, 
							name: '',
							data: <?= json_encode($suvidha_centre_progress_summary_graph)?>,
							colors: ['#43baee', '#a78ca5' , '#00c583' , '#1572a1', '#e28d00']
						}],
                        
					});
					
					// Highcharts.chart('constructionProjectSummary', {
                    //     chart: {
                    //         type: 'column'
                    //     },
                    //     title: {
                    //         text: 'World\'s largest cities per 2021'
                    //     },
                    //     subtitle: {
                    //         text: 'Source: <a href="https://worldpopulationreview.com/world-cities" target="_blank">World Population Review</a>'
                    //     },
                    //     xAxis: {
                    //         type: 'category',
                    //         labels: {
                    //             rotation: -45,
                    //             style: {
                    //                 fontSize: '13px',
                    //                 fontFamily: 'Verdana, sans-serif'
                    //             }
                    //         }
                    //     },
                    //     yAxis: {
                    //         min: 0,
                    //         title: {
                    //             text: 'Population (millions)'
                    //         }
                    //     },
                    //     legend: {
                    //         enabled: false
                    //     },
                    //     tooltip: {
                    //         pointFormat: 'Population in 2021: <b>{point.y:.1f} millions</b>'
                    //     },
                    //     series: [{
                    //         name: 'Population',
                    //         data: [
                    //         ['Tokyo', 37.33],
                    //         ['Delhi', 31.18],
                    //         ['Shanghai', 27.79],
                    //         ['Sao Paulo', 22.23],
                    //         ['Mexico City', 21.91],
                    //         ['Dhaka', 21.74],
                    //         ['Cairo', 21.32],
                    
                    //         ],
                    //         dataLabels: {
                    //             enabled: true,
                    //             rotation: -90,
                    //             color: '#FFFFFF',
                    //             align: 'right',
                    //             format: '{point.y:.1f}', // one decimal
                    //             y: 10, // 10 pixels down from the top
                    //             style: {
                    //                 fontSize: '13px',
                    //                 fontFamily: 'Verdana, sans-serif'
                    //             }
                    //         }
                    //     }]
                    // });
				</script>
				<script>
                    $(document).ready(function()
                    {
						
						myFunctiononload();
						
						$('.item.activecalendardate1').trigger('click');
						
					});
				</script>
				<script>
                    function get_meeting_schedules(meeting_date) {
						$.ajax({
							type: "POST",
							url: '<?=base_url('dashboard/getActiveMeetingSchedules');?>',
							data:{
								meeting_date: meeting_date,
							},
							success: function(response){
								//$("#schedule-list-container").html(response['_html']);
								$("#divMeetingSchedles").html(response['_html']);
							}
						});
					}
					
				</script>
				
				<script>
                    // Calender script end
					var global_arr = '';
					var month = new Array();
					month[0] = "Jan";
					month[1] = "Feb";
					month[2] = "Mar";
					month[3] = "Apr";
					month[4] = "May";
					month[5] = "Jun";
					month[6] = "Jul";
					month[7] = "Aug";
					month[8] = "Sep";
					month[9] = "Oct";
					month[10] = "Nov";
					month[11] = "Dec";
					
					
					var abc = new Date().getFullYear();
					var d = new Date();
					var sdf = d;
					var kkk = month[d.getMonth()];
					var x = month[d.getMonth() + 1];
					var n = d.getMonth();
                    
                    function myFunctiononload()
					{
						var today1 = new Date();
						var llll = today1.getDate();
						todayfomatted = today1.getFullYear() + " " + today1.getMonth() + " " + today1.getDate();
						jQuery("#dateRange").empty();
						
						// Get meeting schedules
						$.ajax(
						{
							type: "POST",
							async: false,
							url: '<?=base_url('dashboard/checkMeetingSchedules');?>',
							success: function(res)
							{
								
								var result = JSON.parse(res);
								$('.meeting_schedules_hidden').text(result.test);
								var brt = [];
								var mgh = $('.meeting_schedules_hidden').text();
								brt = mgh.split(',');
								global_arr = brt;
								// populateCalendar(brt);
							}
						});
						
						var lastday = function(y, m)
						{
							return new Date(y, m + 1, 0).getDate();
						}
						var count1 = lastday(abc, n);
						
						i = 1;
						for (i; i <= count1; i++)
						{
							var getDaysInweek = function(year, month, i)
							{
								return new Date(year, month, i).getDate();
							};
							
							var ndf = new Date(abc, n, i);
							daysformatted = ndf.getFullYear() + " " + ndf.getMonth() + " " + ndf.getDate();
							//alert(daysformatted);
							var bbb = ndf.toString();
							
							var cdf = bbb.split(month[n])[0];
							
							
							
							// var brt = [];
							// var mgh = $('.total_slot_hidden').text();
							// brt = mgh.split(',');
							
							// var lrt = [];
							// var gyu = $('.booked_slot_hidden').text();
							// lrt = gyu.split(',');
							
							
							
							
							var classname = '';
							if (global_arr[i - 1] == 1)
							{
								classname = 'active-meeting';
							}
							else
							{
								classname = '';
							}
							
							
							if (todayfomatted == daysformatted)
							{
								jQuery("#dateRange").append('<div class="item activecalendardate1"><a href="javascript:void(0)"><div class="date_data ' + classname + '"><input type="radio" name="rGroup" value="1" /><span class="week">' + cdf + '</span><span class="day">' + i + '</span> <span class="availableseat"></span></div></a></div>');
							}
							else
							{
								jQuery("#dateRange").append('<div class="item"><a href="javascript:void(0)"><div class="date_data ' + classname + '"><input type="radio" name="rGroup" value="1" /><span class="week">' + cdf + '</span><span class="day">' + i + '</span> <span class="availableseat"></span></div></a></div>');
							}
							
							jQuery("#monthname").html(month[n]);
							jQuery("#yearname").html(abc);
							
						}
						var rrr = jQuery("#dateRange .item:nth-child(1)").find(".week").text();
						qqq = rrr.toLowerCase();
						jQuery("#dateRange .item:nth-child(1)").addClass(qqq);
						
						
					}
					
                    // myFunctiononload();
                    
					function myFunction()
					{
						var today1 = new Date();
						var llll = today1.getDate();
						
						jQuery("#dateRange").empty();
						var lastday = function(y, m)
						{
							return new Date(y, m + 1, 0).getDate();
						}
						var count1 = lastday(abc, n);
						
						i = 1;
						for (i; i <= count1; i++)
						{
							var getDaysInweek = function(year, month, i)
							{
								return new Date(year, month, i).getDate();
							};
							
							var ndf = new Date(abc, n, i);
							var bbb = ndf.toString();
							
							var cdf = bbb.split(month[n])[0];
							
							
							var lrt = [];
							var gyu = $('.meeting_schedules_hidden').text();
							lrt = gyu.split(',');
							
							
							
							jQuery("#dateRange").append('<div class="item"><a href="javascript:void(0)"><div class="date_data"><input type="radio" name="rGroup" value="1" /><span class="week">' + cdf + '</span><span class="day">' + i + '</span> <span class="availableseat">' + lrt[i - 1] + '/<span class="total_slot">' + brt[i - 1] + '</span></span></div></a></div>');
							jQuery("#monthname").html(month[n]);
							jQuery("#yearname").html(abc);
							
						}
						var rrr = jQuery("#dateRange .item:nth-child(1)").find(".week").text();
						qqq = rrr.toLowerCase();
						jQuery("#dateRange .item:nth-child(1)").addClass(qqq);
						
						$('.date_data').each(function()
						{
							$(this).removeClass("fullfilled,fullavailable,fewavailable");
							var mgh = $(this).find('.availableseat').text();
							var mmm = mgh.split('/')[0];
							var rrr = mgh.split('/')[1];
							mmm = Number(mmm);
							rrr = Number(rrr);
							
							if (mmm == rrr)
							{
								$(this).addClass("fullfilled");
							}
							if (mmm < rrr)
							{
								$(this).addClass("fewavailable");
							}
							if (mmm == 0)
							{
								$(this).removeClass('fewavailable').addClass("fullavailable")
							};
							if (mmm == 0 & rrr == 0)
							{
								$(this).removeClass('fullfilled fullavailable').addClass('disabledate');
							};
						});
						
						
					}
					
					
					
                    //  Calender script end
                    
                    
					// Get upcoming meeting schedules via ajax 
					jQuery("#nextmonth").on("click", function()
					{
						
						var today1 = new Date();
						var llll = today1.getDate();
						todayfomatted = today1.getFullYear() + " " + today1.getMonth() + " " + today1.getDate();
						
						// Clear active date meetings list
						$("#schedule-list-container").html('');
						
						
						var month = new Array();
						month[0] = "Jan";
						month[1] = "Feb";
						month[2] = "Mar";
						month[3] = "Apr";
						month[4] = "May";
						month[5] = "Jun";
						month[6] = "Jul";
						month[7] = "Aug";
						month[8] = "Sep";
						month[9] = "Oct";
						month[10] = "Nov";
						month[11] = "Dec";
						
						
						var abc = jQuery("#yearname").text();
						var hhh = jQuery("#monthname").text();
						
						function nextmonth(month)
						{
							return month == hhh;
						}
						var d = new Date();
						var n = d.getMonth();
						
						var d = new Date();
						var sdf = d;
						var ttt = month.findIndex(nextmonth);
						var x = month[ttt + 1];
						
						var n = d.getMonth();
						setTimeout(function()
						{
							
							jQuery("#monthname").html(x);
							var n = ttt + 1;
							
							jQuery("#dateRange").empty();
							
							
							
							
							var lastday = function(y, m)
							{
								return new Date(y, m + 1, 0).getDate();
							}
							
							// Get meeting schedules
							$.ajax(
							{
								type: "POST",
								async: false,
								url: '<?=base_url('dashboard/checkMeetingSchedules');?>',
								data:
								{
									month: month,
									year: year
								},
								success: function(res)
								{
									
									var result = JSON.parse(res);
									$('.meeting_schedules_hidden').text(result.test);
									var brt = [];
									var mgh = $('.meeting_schedules_hidden').text();
									brt = mgh.split(',');
									global_arr = brt;
									// populateCalendar(brt);
								}
							});
							
							var count1 = lastday(abc, n);
							
							i = 1;
							for (i; i <= count1; i++)
							{
								
								var getDaysInweek = function(year, month, i)
								{
									return new Date(year, month, i).getDate();
								};
								
								var ndf = new Date(abc, n, i);
								daysformatted = ndf.getFullYear() + " " + ndf.getMonth() + " " + ndf.getDate();
								
								var bbb = ndf.toString();
								if (todayfomatted == daysformatted)
								{
									
									jQuery("#dateRange").append('<div class="item activecalendardate1"><a href="javascript:void(0)"><div class="date_data ' + classname + '"><input type="radio" name="rGroup" value="1" /><span class="week">' + cdf + '</span><span class="day">' + i + '</span> <span class="availableseat"></span></div></a></div>');
									setTimeout(function(){jQuery('.item.activecalendardate1').next('.item').remove(); $('.item.activecalendardate1').trigger('click');},100);
									
								}
								else
								{ 
									
								}
								
								if (hhh == "Dec")
								{
									
									jQuery("#monthname").text("Jan");
									jQuery("#yearname").text(Number(abc) + 1);
									var cdf = bbb.split("Jan")[0];
								}
								else
								{
									jQuery("#monthname").html(x);
									jQuery("#yearname").html(abc);
									var cdf = bbb.split(month[n])[0];
								}
								
								var classname = '';
								if (global_arr[i - 1] == 1)
								{
									classname = 'active-meeting';
								}
								else
								{
									classname = '';
								}
								
								jQuery("#dateRange").append('<div class="item"><a href="javascript:void(0)"><div class="date_data ' + classname + '"><input type="radio" name="rGroup" value="1" /><span class="week">' + cdf + '</span><span class="day">' + i + '</span></div></a></div>');
							}
							
							var rrr = jQuery("#dateRange .item:nth-child(1)").find(".week").text();
							qqq = rrr.toLowerCase();
							
							jQuery("#dateRange .item:nth-child(1)").addClass(qqq);
							
							$('.date_data').each(function()
							{
								var mgh = $(this).find('.availableseat').text();
								var mmm = mgh.split('/')[0];
								var rrr = mgh.split('/')[1];
								mmm = Number(mmm);
								rrr = Number(rrr);
								if (mmm == rrr)
								{
									$(this).addClass("fullfilled");
								}
								if (mmm < rrr)
								{
									$(this).addClass("fewavailable");
								}
								if (mmm == 0)
								{
									$(this).removeClass('fewavailable').addClass("fullavailable")
								};
								if (mmm == 0 & rrr == 0)
								{
									$(this).removeClass('fullfilled fullavailable').addClass('disabledate');
								};
							});
							
							var acd = $("#sportspopup ul li.selected .sport_name").text();
							$("#s_text").text(acd);
							
							
						}, 100);
						
						//var month =$("#monthname").text();
						var month = x;
						var year = $("#yearname").text();
						if (month == undefined)
						{
							var month = 'Jan';
							year = Number(year) + 1;
						}
						
						// alert(year);
						// alert(month+year);
						
					});
					
					jQuery("#prevmonth").on("click", function()
					{
						var today1 = new Date();
						var llll = today1.getDate();
						todayfomatted = today1.getFullYear() + " " + today1.getMonth() + " " + today1.getDate();
						
						// Clear active date meetings list
						$("#schedule-list-container").html('');
						
						var month = new Array();
						month[0] = "Jan";
						month[1] = "Feb";
						month[2] = "Mar";
						month[3] = "Apr";
						month[4] = "May";
						month[5] = "Jun";
						month[6] = "Jul";
						month[7] = "Aug";
						month[8] = "Sep";
						month[9] = "Oct";
						month[10] = "Nov";
						month[11] = "Dec";
						
						
						var abc = jQuery("#yearname").text();
						var hhh = jQuery("#monthname").text();
						
						function nextmonth(month)
						{
							return month == hhh;
						}
						
						
						
						var d = new Date();
						var sdf = d;
						var ttt = month.findIndex(nextmonth);
						var x = month[ttt - 1];
						var n = d.getMonth();
						setTimeout(function()
						{
							
							jQuery("#monthname").html(x);
							var n = ttt - 1;
							
							jQuery("#dateRange").empty();
							
							
							
							
							var lastday = function(y, m)
							{
								return new Date(y, m + 1, 0).getDate();
							}
							
							
							
							// Get meeting schedules
							$.ajax(
							{
								type: "POST",
								async: false,
								url: '<?=base_url('dashboard/checkMeetingSchedules');?>',
								data:
								{
									month: month,
									year: year
								},
								success: function(res)
								{
									
									var result = JSON.parse(res);
									$('.meeting_schedules_hidden').text(result.test);
									var brt = [];
									var mgh = $('.meeting_schedules_hidden').text();
									brt = mgh.split(',');
									global_arr = brt;
								}
							});
							
							
							
							var count1 = lastday(abc, n);
							
							i = 1;
							for (i; i <= count1; i++)
							{
								var getDaysInweek = function(year, month, i)
								{
									return new Date(year, month, i).getDate();
								};
								
								var ndf = new Date(abc, n, i);
								daysformatted = ndf.getFullYear() + " " + ndf.getMonth() + " " + ndf.getDate();
								var bbb = ndf.toString();
								
								if (todayfomatted == daysformatted)
								{
									
									jQuery("#dateRange").append('<div class="item activecalendardate1"><a href="javascript:void(0)"><div class="date_data ' + classname + '"><input type="radio" name="rGroup" value="1" /><span class="week">' + cdf + '</span><span class="day">' + i + '</span> <span class="availableseat"></span></div></a></div>');
									setTimeout(function(){jQuery('.item.activecalendardate1').next('.item').remove(); 
									$('.item.activecalendardate1').trigger('click');},100);
									
								}
								else
								{ 
									
								}
								
								if (hhh == "Jan")
								{
									
									jQuery("#monthname").text("Dec");
									jQuery("#yearname").text(Number(abc) - 1);
									var cdf = bbb.split("Dec")[0];
									
								}
								else
								{
									jQuery("#monthname").html(x);
									jQuery("#yearname").html(abc);
									var cdf = bbb.split(month[n])[0];
								}
								
								
								
								var brt = [];
								var mgh = $('.total_slot_hidden').text();
								brt = mgh.split(',');
								
								var lrt = [];
								var gyu = $('.booked_slot_hidden').text();
								lrt = gyu.split(',');
								
								
								
								var classname = '';
								if (global_arr[i - 1] == 1)
								{
									classname = 'active-meeting';
								}
								else
								{
									classname = '';
								}
								
								jQuery("#dateRange").append('<div class="item"><a href="javascript:void(0)"><div class="date_data ' + classname + '"><input type="radio" name="rGroup" value="1" /><span class="week">' + cdf + '</span><span class="day">' + i + '</span></div></a></div>');
								
								
								
								
							}
							var rrr = jQuery("#dateRange .item:nth-child(1)").find(".week").text();
							qqq = rrr.toLowerCase();
							jQuery("#dateRange .item:nth-child(1)").addClass(qqq);
							
							$('.date_data').each(function()
							{
								var mgh = $(this).find('.availableseat').text();
								var mmm = mgh.split('/')[0];
								var rrr = mgh.split('/')[1];
								mmm = Number(mmm);
								rrr = Number(rrr);
								if (mmm == rrr)
								{
									$(this).addClass("fullfilled");
								}
								if (mmm < rrr)
								{
									$(this).addClass("fewavailable");
								}
								if (mmm == 0)
								{
									$(this).removeClass('fewavailable').addClass("fullavailable")
								};
								if (mmm == 0 & rrr == 0)
								{
									$(this).removeClass('fullfilled fullavailable').addClass('disabledate');
								};
							});
							
							
							var acd = $("#sportspopup ul li.selected .sport_name").text();
							$("#s_text").text(acd);
							
						}, 1500);
						/*Ajax start*/
						var sport_id = $("input[name='sport_id']:checked").val();
						var fac_id = $("#headeracademyfacility option:selected").val();
						var fac_name = $("#headeracademyfacility option:selected").text();
						var sport_id = $("input[name='sport_id']:checked").val();
						var fac_type = $("#headeracademyfacility option:selected").attr('fac_type');
						var sport_name = $(this).find('.sport_name').text();
						var month = x;
						var year = $("#yearname").text();
						if (month == undefined)
						{
							var month = 'Dec';
							year = Number(year) - 1;
						}
						
						// showingLoader();
						
						/*Ajax End*/
						
						
						
						
						
					});
					
					
                    /*    function calandardate(){
						jQuery(".date_data.selected").parents('.owl-item').each(function(){var yyy = jQuery("#monthname").text(); var ddd = jQuery("#yearname").text(); var mgh = jQuery(this).find(".day").text(); var cdf = mgh.split(" "); var kkk = cdf[0]; var eee = ddd + "-" + yyy + "-" + kkk; jQuery(this).append('<div style="display:none" id="ymd">'+eee+'</div>') });
						
						jQuery(".date_data.selected").parents(".owl-item").each(function(){var mgh = jQuery(this).find("#ymd").text(); var mghweek = jQuery(this).find(".week").text(); });
						}
						
					calandardate();*/
                    
                    
                    $(document).on("click", '.item', function(e) {
						
						var month = new Array();
						month[0] = "Jan";
						month[1] = "Feb";
						month[2] = "Mar";
						month[3] = "Apr";
						month[4] = "May";
						month[5] = "Jun";
						month[6] = "Jul";
						month[7] = "Aug";
						month[8] = "Sep";
						month[9] = "Oct";
						month[10] = "Nov";
						month[11] = "Dec";
						
						$(this).addClass('activecalendardate');
						var today1 = new Date();
						var yyy = jQuery("#monthname").text();
						
						function nextmonth(month) {
							return month == yyy;
						}
						
						
						
						var ttt = month.findIndex(nextmonth);
						
						
						
						var ddd = jQuery("#yearname").text(); var mgh = jQuery(this).find(".day").text();
						var monthpop = jQuery('#monthname').text();
						
						var cdf = mgh.split(" ");  var kkk = cdf[0];  var datetime = ddd + "-" + (ttt + 1) + "-" + kkk;
						
						
						$('.item').removeClass('activecalendardate');
						$(this).addClass('activecalendardate');
						// alert(ddd+ '-'+monthpop+ '-' + mgh) ;
						if (mgh >=1 && mgh <= 9) {
							mgh = '0'+mgh;
						}
						var today = ddd+ '-'+monthpop+ '-' + mgh;
						
						// get meeting schedules via ajax
						get_meeting_schedules(today);
						
						// alert(eee);
						var fac_id =$("#headeracademyfacility option:selected" ).val();
						var sport_id =$("input[name='sport_id']:checked").val();
						var fac_type =$("#headeracademyfacility option:selected" ).attr('fac_type');
						//var datetime = $(this).find('#ymd').text();
						var day = $(this).find('.week').text();
						//alert(sport_id);
						
						
						
					});
                    
                    
                    
                    $('.tab-menu li a').on('click', function(){
						var target = $(this).attr('data-rel');
						$('.tab-menu li a').removeClass('active');
						$(this).addClass('active');
						$("#"+target).fadeIn('slow').siblings(".tab-box").hide();
						return false;
					});
                    
                    
				</script>
				
			</body>
		</html>                                                                                                    		