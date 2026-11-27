<!doctype html>
<html lang="en">
	
	<head>
		<meta charset="utf-8" />
		<title>Dashboard</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta content="" name="description" />
		<meta content="pwc" name="author" />
		<!-- App favicon -->
		<link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
		<link rel="stylesheet" href="<?= base_url('assets/public/css/theme1.css'); ?>" />
		<link rel="stylesheet" href="<?= base_url('assets/public/css/owl.carousel.min.css'); ?>" />
		<link rel="stylesheet" href="<?= base_url('assets/public/css/owl.theme.default.min.css'); ?>" />
		<link rel="stylesheet" href="<?= base_url('assets/public/css/jquery.fancybox.min.css'); ?>" />
		<link rel="stylesheet" href="<?= base_url('assets/public/css/style-new.css'); ?>" />
		<link rel="stylesheet" href="<?= base_url('assets/public/css/jquery-ui.css'); ?>" />
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
		
		<?php $this->load->view('common/dashhead'); ?>
		<?php $this->load->view('common/dashheader'); ?>

    <style type="text/css">
		.funOuter {
			position: relative;
		}

		.fundsSource {
			position: absolute;
			top: 0px;
			background: #6a0d0c;
			width: 100%;
			border-radius: 5px 5px 0px 0px;
		}

		.fundsSource h5 {
			color: white;
			text-align: center;
			margin-bottom: 0px;
			padding: 6px 1px;
			font-size: 14px;
		}

		.fundsSelection {
			border: 1px solid #6a0d0c;
			border-radius: 5px;
			padding-top: 37px;
				padding-right: 6px;
		}

		.fundsSelection ul {
			  padding-left: 12px;
			list-style: none;
			padding-right: 12px;
			max-height: 109px;/*10-07-2023*/
			overflow-y: auto;
			margin-bottom: 5px;
		}

		.fundsSelection ul li {
			background: #d6d6d6;
			margin-bottom: 6px;
			padding: 1px 7px; /*10-07-2023*/
			border-radius: 7px;
				font-size: 11px;
		}

		.fundsSelection ul li a {
			color: black;
		}
		.fundsSelection ul li.active_orange {
			background: #6a0d0c;
		}

		.fundsSelection ul li.active_orange a {
			color: white;
		}
		.funOuter ::-webkit-scrollbar {
		  width: 7px;
		  border-radius:0px;

		}

		/* Track */
		.funOuter ::-webkit-scrollbar-track {
		  background: #6a0d0c; 
			 border-radius:0px;
		}
		 
		/* Handle */
		.funOuter ::-webkit-scrollbar-thumb {
		  background: #6a0d0c; 
			 border-radius:0px;
		   }
		   .linebarchart , .linebarchart1 , .linebarchart2, .linebarchart3 , .linebarchart4{
			 border: 1px solid #cfcfcf;
			margin-top: 12px;
			border-radius: 4px;
			padding-top: 11px;
			padding-bottom: 12px;
		}
		/*#chartdiv , #chartdiv1 , #chartdiv2 {
			height: 400px;
		}
		*/
		.linebarchart4{
			border: none!important;
		}
		.amcharts-export-menu-top-right {
		  top: 10px;
		  right: 0;
		}



		/*10-07-2023*/
		.linebarchart{
			 padding-top: 6px;
			padding-bottom: 0px;
		}
		 
		 .gridItemSwing {
			display: grid;
			grid-gap: 0px;
			grid-template-columns: repeat(5, 1fr);
			padding-left: 7px;
			padding-right: 7px;
		}

		.actualAndReq {
			display: grid;
			grid-gap: 13px;
			grid-template-columns: repeat(2, 1fr);
		}

		.actualAndReq h4.actualHead {
			text-align: center;
			box-shadow: 1px 1px 1px 1px #a5a4a4;
			margin-bottom: 0px;
			border-radius: 2px;
			padding: 5px;
			font-size: 15px;
			background: #ececec;
		}

		.weekhead h3 {
			background: #495057;
			color: white;
			font-size: 13px;
			padding: 7px 7px;
			text-align: center;
			border-radius: 9px 9px 0px 0px;
			margin-bottom: 0px;
		}

		.departMentWise h3.mainProject {
			background: #3c0446;
			color: white;
			font-size: 12px;
			padding: 8px 10px;
			
			border-radius: 7px;
			margin-bottom: 0px;
		}

		.headingWeekly {
			margin-top: 18px;
		}


		.departMentWise {
		  
			padding: 0px 10px;
		} 
		.actualandRequiresText .actualAndReq h4 {
			font-size: 9px;
			background: #6a0d0c;
			color: white;
			padding: 3px 5px;
			border-radius: 6px;
		}
		.departMentWise {
		  
			padding-top: 7px;
			padding-bottom: 7px;
		}

		.actualandRequiresText .departMentWise {
			padding-bottom: 0px;
			padding-top: 8px;
			border-bottom: 0px;
		}
		.actualandRequiresText .actualAndReq h4 {
			margin-bottom: 0px;
		}
		/*.departMentWise.depart {
			padding: 0px;
			border-radius: 0px;
			background: #495057;
		}

		.departMentWise.depart h3 {
			font-size: 0px;
			padding: 0px;
		}*/
		.weekhead.singleDepart {
			position: relative;
		}

		/*.weekhead.singleDepart h3 {
			position: absolute;
			width: 100%;
			padding-top: 19px;
		}*/
		.timelineSwing .actualAndReq {
			position: absolute;
			width: 90%;
			top: 50%;
			left: 50%;
			transform: translate(-50%, -50%);
		}

		.timelineSwing .departMentWise {
			position: relative;
		}
		.currentWeekScroll {
			max-height: 170px;
			overflow-y: auto;

		}
		.weekly_progress {
			position: relative;
			margin-top: 14px;
		}

		.weekly_progress h4::after {
			content: "";
			position: absolute;
			top: 12px;
			height: 2px;
			width: 100%;
			background: #43124d;
			left: 0px;
		}

		.weekly_progress h4 span {
			background: #f8f8fb;
			z-index: 1;
			position: relative;
			padding: 0px 10px;
			padding-left: 0px;
			font-size: 17px;
		}

		.weekly_progress h4 {text-align: left;}
		.filter1 {
			text-align: right;
		}

		.filter1 select {
			border: none !important;
			width: 150px;
			padding: 3px;
			border-radius: 3px;
			box-shadow: 1px 1px 3px 1px #696969;
		}
		.weekFilter {
			display: flex;
			align-items: center;
			justify-content: end;
		}

		.filterIcon {
			margin: 0px 12px;
		}

		:focus-visible {
			outline: none;
		}
		.a_r p {
			margin-bottom: 0px;
			background: #6a0d0c;
			color: white;
			font-size: 10px;
			text-align: center;
			border-radius: 5px;
		}

		.row.a_r {
			margin: 0px;
		}

		.row.a_r .col-lg-6 {
			padding: 4px;
		}
		.weekHeadMain {
			padding: 0px 7px;
		}
		.headingWeekly {
			border: 1px solid #3c0446;
			padding: 12px 0px;
			border-radius: 16px;
		}

		.gridItemSwing.timelineSwing {
			border-bottom: 1px solid #c1c1c1;
		}

		.gridItemSwing.timelineSwing:last-child {
			border: none;
		}
		.weekHeadMain.singleDepart {
			background: #495057;
			margin: 0px 6px;
			display: flex;
			align-items: center;
			justify-content: center;
			height: 45px;
			border-radius: 9px 9px 0px 0px;
		}
		.alertRed {
			background: #ae230b !important;
			color: white;
		}

		.alertBlue {background: #082198 !important;color: white;}
		.alertGreen {
			background: #419738 !important;
			color: white;
		}
		.alertGrey {
			background: #767676 !important;
			color: white;
		}
		.filter1 input {
			border: 1px solid #c3c3c3;
			height: 29px;
			border-radius: 3px;
		}

		.linebarchart5{
			position: relative;
		}
		.weekFilter {
			position: absolute;
			top: 0px;
			right: 0px;
			background: #f8f8fb;
		}
		.filter_clear img {
			width: 16px;
		}

		.filter_clear {
			text-align: right;
		}


		.filterIcon p {
			margin-bottom: 0px;
			font-size: 13px;
		}
		.breadCrumb {
			display: flex;
			justify-content: end;
			position: absolute;
			top: 0px;
			right: 0px;
			background: #f8f8fb;
			padding-left: 7px;
			margin-bottom: 0px;
		}
		.seconBreadCrum {
			padding-left: 3px;
		}
		.week_filter_clear .weekly_progress {
			margin-top: 0px;
		}
		.week_filter_clear{
			position: relative;
			
		}
		.filter_Week {
			position: relative;
		}

		.filterClearUnclear {
			padding-left: 17px;
			position: absolute;
			top: 3px;
			left: 176px;
			background: #f8f8fb;
		}

		.filter_clear span {
			font-size: 12px;
			margin-left: 3px;
			font-weight: 600;
			color: #6a0d0c;
			background: #dfdfdf;
			color: #323232;
			padding: 2px 6px;
			border-radius: 9px;
			font-size: 11px;
			font-weight: 500;
		}
		.chart_border {
			box-shadow: 1px 1px 4px 1px grey;
				border-radius: 6px;

		}
		.chart_border h4 {
				text-align: center;
			font-size: 13px;
			padding-top: 0px;
			margin: 0px;
			margin-top: -7px;
			padding-bottom: 7px;
			font-weight: 400;
		}
		#chartdiv , #chartdiv1 , #chartdiv2 {
			height: 400px;
		}

		.amcharts-export-menu-top-right {
		top: 10px;
		right: 0;
		}
		#chartdiv a {
			font-size: 0px !important;
		}
		#chartdiv1 a {
			font-size: 0px !important;
		}
		.amcharts-export-menu.amcharts-export-menu-top-right.amExportButton {
			display: none;
		}
	

		#chartdiv .highcharts-container, #chartdiv1 .highcharts-container{
			background:#fff;
		}

    </style>
		

<body>
	<div class="main-content">
		<div class="page-content" style="padding: 0px 30px;padding-top:20px;">
			<div class="week_filter_clear">
				<div class="filter_Week">
					<div class="weekly_progress">
        				<h4><span>Progress Parameters</span></h4>
        			</div>
        			<div class="filterClearUnclear">
	            		<div class="filter_clear"><img class="filterIcon1" src="<?= base_url('assets/public/images/filter.png'); ?>"><span>Select the parameters to view details</span></div>
	            		<div class="filter_clear" style="display: none;"><img class="filterIcon2" src="<?= base_url('assets/public/images/unclear.png'); ?>"><span>Clear Filter</span></div>
	            	</div> 
				</div>
				
        		<div class="breadCrumb">
					<div class="classFirst">Home / </div>
					<div class="seconBreadCrum">Back</div>
				</div> 
			</div>
		    <div class="uppSection">
            <div class="row">
                <div class="col-lg-2">
                    <div class="funOuter">
                       <div class="fundsSource"><h5>Fund Sources</h5></div>
                       <div class="fundsSelection">
                          <ul>
                            <li class="fundcls active_orange" data-fund_source_id="0"><a href="javascript:void(0)">All Fund Sources </a></li>
					<?php if(!empty($fundSourceList)){ 
							foreach($fundSourceList as $dataVal){ ?>
                            <li class="fundcls" data-fund_source_id="<?php echo $dataVal->agency_id; ?>"><a href="javascript:void(0)"><?php echo $dataVal->agency_name; ?></a></li>
					<?php } } ?>
                          </ul>
                       </div>
					   <input type="hidden" name="fund_source_id" id="fund_source_id" value="0"> 
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="funOuter">
                       <div class="fundsSource"><h5>Category</h5></div>
                       <div class="fundsSelection">
                          <ul>
						<!--  <li class="catcls active_orange" data-cat_id="0"><a href="javascript:void(0)">All Category </a></li> -->
					<?php if(!empty($categoryList)){ 
							foreach($categoryList as $dataVal){ ?>
                            <li class="catcls <?php if($dataVal->cat_id==2){ echo ' active_orange';} ?>" data-cat_id="<?php echo $dataVal->cat_id; ?>"><a href="javascript:void(0)"><?php echo $dataVal->cat_name; ?></a></li>
					<?php } } ?>
                          </ul>
                       </div>
					   <input type="hidden" name="cat_id" id="cat_id" value="2"> 
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="funOuter">
                       <div class="fundsSource"><h5>Departments </h5></div>
                       <div class="fundsSelection">
                          <ul id="dpt_list_option">
                             <li class="dptcls active_orange" data-dpt_id="0"><a href="javascript:void(0)">All Departments </a></li>
					<?php if(!empty($departmentList)){ 
							foreach($departmentList as $dataVal){ ?>
                            <li class="dptcls" data-dpt_id="<?php echo $dataVal->agency_id; ?>"><a href="javascript:void(0)"><?php echo $dataVal->agency_name; ?></a></li>
					<?php } } ?>
                         </ul>
                       </div>
					   <input type="hidden" name="dpt_id" id="dpt_id" value="0"> 
                    </div>
                </div>
                <div class="col-lg-5" id="pro_div">
                    <div class="funOuter">
                       <div class="fundsSource"><h5>Projects </h5></div>
                       <div class="fundsSelection">
                          <ul id="pro_list_option">
                            <li class="procls active_orange" data-pro_id="0"><a href="javascript:void(0)">All Projects </a></li>
					<?php if(!empty($usersProjectList)){ 
							foreach($usersProjectList as $dataVal){ ?>
                            <li class="procls" data-pro_id="<?php echo $dataVal->project_id; ?>"><a href="javascript:void(0)"><?php echo $dataVal->project_title; ?></a></li>
					<?php } } ?>
                         </ul>
                       </div>
					   <input type="hidden" name="pro_id" id="pro_id" value="0"> 
                    </div>
                </div>
            </div>
        </div>
        <div class="graphSection">
            <div class=" by-work-status" id="work_status_div" style="display:none;">
            	<div class="weekly_progress">
        			<h4><span>Project Wise Progress</span></h4>
        		</div>
        		<div class="linebarchart">
        			<div id="work_status_div_graph"></div>
        		</div>
            </div>
            <div class=" by-activity" id="activity_div" style="display:none;">
            	<div class="weekly_progress">
        			<h4><span>Activity Wise Progress</span></h4>
        		</div>
        		<div class="linebarchart1">
        			 <div id="activity_div_graph"></div>
        		</div>
                 
            </div>
            <div class=" by-funds" id="funds_div" style="display:none;">
            	<div class="weekly_progress">
        			<h4><span>Funds Wise Progress</span></h4>
        		</div>
        		<div class="linebarchart2">
        			<div id="funds_div_graph"></div>
        		</div>
                  
            </div>
            <div class=" by-work" id="work_div" style="display:none;">
            	<div class="weekly_progress">
        			<h4><span>Department Wise Project Progress</span></h4>
        		</div>
        		<div class="linebarchart3">
        			<div id="work_div_graph"></div>
        		</div>
                  
            </div>

			<div class=" by-issue" id="issue_div" style="display:none;">
            	<div class="weekly_progress">
        			<h4><span>Issue Wise Progress</span></h4>
        		</div>
        		<div class="linebarchart6">
        			 <div id="issue_div_graph"></div>
        		</div>
                 
            </div>

            <div class=" overall-status cat_overall_status" id="overall_status_div">
            	<div class="weekly_progress">
        			<h4><span>Overall Progress</span></h4>
        		</div>
        		<div class="linebarchart4">
        			<div class="row">
	                    <div id="chartdiv" class="col-md-6"></div>
	                    <div id="chartdiv1" class="col-md-6"></div>
                  <!-- <div id="chartdiv2" class="col-md-4"></div> -->
					</div>
        		</div>
				
            </div>
			<div class="linebarchart5" id="weekly_date_div" style="display:none;">
        		<div class="weekly_progress">
        			<h4><span>Weekly Progress</span></h4>
        		</div>
	        	<div class="weekFilter">
	        		<div class="filterIcon">
	        			<p>Select Date Range</p>
	        		</div>
	        		<div class="filter1">
	        			<input type="text" id="my_date_picker" placeholder="Select">
	        		</div>
	        	</div>
	        	<div class="weeklyUpdate">
	        		<div class="headingWeekly">
	        			<div class="gridItemSwing">
	        				<div class="weekHeadMain singleDepart">
	        					<div class="weekhead">
	        						<h3>Department</h3>
	        					</div>
	        				</div>
	        				<div class="weekHeadMain">
	        					<div class="weekhead">
	        						<h3>(W-3) Week</h3>
	        					</div>
	        					<div class="row a_r">
	        						<div class="col-lg-6"><p>Required Progress</p></div>
	        						<div class="col-lg-6"><p>Actual Progress</p></div>
	        					</div>
	        				</div>
	        				<div class="weekHeadMain">
	        					<div class="weekhead">
	        						<h3>(W-2) Week</h3>
	        					</div>
	        					<div class="row a_r">
	        						<div class="col-lg-6"><p>Required Progress</p></div>
	        						<div class="col-lg-6"><p>Actual Progress</p></div>
	        					</div>
	        				</div>
	        				<div class="weekHeadMain">
	        					<div class="weekhead">
	        						<h3>(W-1) Week</h3>
	        					</div>
	        					<div class="row a_r">
	        						<div class="col-lg-6"><p>Required Progress</p></div>
	        						<div class="col-lg-6"><p>Actual Progress</p></div>
	        					</div>
	        				</div>
	        				<div class="weekHeadMain">
	        					<div class="weekhead">
	        						<h3>Current Week Progress(W)</h3>
	        					</div>
	        					<div class="row a_r">
	        						<div class="col-lg-6"><p>Required Progress</p></div>
	        						<div class="col-lg-6"><p>Actual Progress</p></div>
	        					</div>
	        				</div>
	        				
	        			</div>
	        			<div class="currentWeekScroll">

							<div class="gridItemSwing timelineSwing">
								<div class="departMentWise">
									<h3 class="mainProject">Airport Authority of India</h3>
								</div>
								<div class="departMentWise">
									<div class="actualAndReq">
										<h4 class="actualHead">20%</h4>
										<h4 class="actualHead alertGrey">0%</h4>
									</div>
								</div>
								<div class="departMentWise">
									<div class="actualAndReq">
										<h4 class="actualHead">40%</h4>
										<h4 class="actualHead alertRed">35%</h4>
									</div>
								</div>
								<div class="departMentWise">
									<div class="actualAndReq ">
										<h4 class="actualHead">70%</h4>
										<h4 class="actualHead alertBlue">70%</h4>
									</div>
								</div>
								<div class="departMentWise">
									<div class="actualAndReq">
										<h4 class="actualHead">100%</h4>
										<h4 class="actualHead alertGreen">100%</h4>
									</div>
								</div>
							</div>
							<div class="gridItemSwing timelineSwing">
								<div class="departMentWise">
									<h3 class="mainProject">Construction Department</h3>
								</div>
								<div class="departMentWise">
									<div class="actualAndReq">
										<h4 class="actualHead">30%</h4>
										<h4 class="actualHead alertRed">20%</h4>
									</div>
								</div>
								<div class="departMentWise">
									<div class="actualAndReq">
										<h4 class="actualHead ">50%</h4>
										<h4 class="actualHead alertBlue">50%</h4>
									</div>
								</div>
								<div class="departMentWise">
									<div class="actualAndReq ">
										<h4 class="actualHead">65%</h4>
										<h4 class="actualHead alertRed">60%</h4>
									</div>
								</div>
								<div class="departMentWise">
									<div class="actualAndReq ">
										<h4 class="actualHead">90%</h4>
										<h4 class="actualHead alertRed">80%</h4>
									</div>
								</div>
							</div>
							<div class="gridItemSwing timelineSwing">
								<div class="departMentWise">
									<h3 class="mainProject">Department of Ayurvedic and Unani</h3>
								</div>
								<div class="departMentWise">
									<div class="actualAndReq">
										<h4 class="actualHead ">10%</h4>
										<h4 class="actualHead alertBlue">10%</h4>
									</div>
								</div>
								<div class="departMentWise">
									<div class="actualAndReq ">
										<h4 class="actualHead">35%</h4>
										<h4 class="actualHead alertRed">20%</h4>
									</div>
								</div>
								<div class="departMentWise">
									<div class="actualAndReq ">
										<h4 class="actualHead">55%</h4>
										<h4 class="actualHead alertBlue">55%</h4>
									</div>
								</div>
								<div class="departMentWise">
									<div class="actualAndReq ">
										<h4 class="actualHead">100%</h4>
										<h4 class="actualHead alertGreen">100%</h4>
									</div>
								</div>

							</div>
							</div>
	        		</div>
				</div>
	        </div>
        	
            
			
        </div>
		</div>
	</div>
	
	<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/highcharts.js"></script>
	<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/highcharts-3d.js"></script>
	<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/gantt.js"></script>
	<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/data.js"></script>
	<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/heatmap.js"></script>
	<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/drilldown.js"></script>
	<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/exporting.js"></script>
	<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/export-data.js"></script>
	<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/accessibility.js"></script>
	<script src="<?= base_url('assets/public/highcharts/core'); ?>/highcharts-more.js"></script>
	<script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/solid-gauge.js"></script>
	<script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/heatmap.js"></script>
	<script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/treemap.js"></script>		
	<script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/xrange.js"></script>		
	<script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/pattern-fill.js"></script>
	<script src="<?= base_url('assets/public/js/owl.carousel.min.js') ?>"></script>
	<script src="<?= base_url('assets/public/js/jquery.fancybox.min.js') ?>"></script>
	<script src="<?= base_url('assets/public/js/highchart-custom-event.js') ?>"></script>
	<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
	<!-- Resources -->
	<!-- Resources -->
	<!--
	<script src="https://www.amcharts.com/lib/3/amcharts.js"></script>
	<script src="https://www.amcharts.com/lib/3/serial.js"></script>
	<script src="https://www.amcharts.com/lib/3/plugins/export/export.min.js"></script>
	-->
		<script src="<?= base_url('assets/public/js/'); ?>jquery-ui.js" ></script>


<script type="text/javascript">

	$(window).on("load", function(){
		overallWorkGraph();
	});
	
	$(document).ready(function() { 

	});
	
	function displayGraphsCondition(){
		var cat_id = $('#cat_id').val();
		if(cat_id == 1){
			$("#work_status_div").hide();
			$("#activity_div").hide();
			$("#funds_div").hide();
			$("#work_div").hide();
			$("#overall_status_div").hide();			
			$("#weekly_date_div").show();	
			$("#issue_div").hide();		
		}
		if(cat_id == 2){
			$("#work_status_div").hide();
			$("#activity_div").hide();
			$("#funds_div").hide();
			$("#work_div").hide();
			$("#weekly_date_div").hide();	
			$("#overall_status_div").show();
			$("#issue_div").hide();			
		}if(cat_id == 3){
			$("#work_status_div").hide();
			$("#activity_div").hide();
			$("#funds_div").hide();
			$("#overall_status_div").hide();
			$("#weekly_date_div").hide();
			$("#work_div").show();
			$("#issue_div").hide();		
		}if(cat_id == 4){
			$("#work_status_div").hide();
			$("#work_div").hide();
			$("#funds_div").hide();
			$("#overall_status_div").hide();
			$("#weekly_date_div").hide();
			$("#activity_div").show();	
			$("#issue_div").hide();	
		}
		if(cat_id == 5){
			$("#work_status_div").hide();
			$("#work_div").hide();
			$("#activity_div").hide();
			$("#overall_status_div").hide();
			$("#weekly_date_div").hide();
			$("#funds_div").show();	
			$("#issue_div").hide();	
		}
		if(cat_id == 6){
			$("#work_div").hide();
			$("#activity_div").hide();
			$("#overall_status_div").hide();
			$("#weekly_date_div").hide();
			$("#work_status_div").show();	
			$("#issue_div").hide();	
			$("#funds_div").hide();	
		}
		if(cat_id == 7){
			$("#work_div").hide();
			$("#activity_div").hide();
			$("#overall_status_div").hide();
			$("#weekly_date_div").hide();
			$("#work_status_div").hide();
			$("#issue_div").show();	
			$("#funds_div").hide();	
		}
	}
	
	$(document).on('click', '.fundcls', function(){ 
		$('.fundcls').removeClass('active_orange');
		$(this).addClass('active_orange');
		var fund_source_id = $(this).attr("data-fund_source_id");
		$('#fund_source_id').val(fund_source_id);
		filter_dpt_list();
		overallWorkGraph();
	});
	
	
	
	$(document).on('click', '.catcls', function(){ 
		$('.catcls').removeClass('active_orange');
		$(this).addClass('active_orange');
		var cat_id = $(this).attr("data-cat_id");
		$('#cat_id').val(cat_id);
		// for project filter show hide;
		if(cat_id == 0 || cat_id == 2 || cat_id == 4 || cat_id == 5 || cat_id == 7){
			$('#pro_div').show();
		}else{
			$('#pro_div').hide();
		}
		// for graph section show hide---------
		displayGraphsCondition();
		
		// for graph data load here---------
		overallWorkGraph();
		
	});
	$(document).on('click', '.dptcls', function(){ 
		$('.dptcls').removeClass('active_orange');
		$(this).addClass('active_orange');
		var dpt_id = $(this).attr("data-dpt_id");
		$('#dpt_id').val(dpt_id);
		filter_prolist();
	});
	$(document).on('click', '.procls', function(){ 
		$('.procls').removeClass('active_orange');
		$(this).addClass('active_orange');
		var pro_id = $(this).attr("data-pro_id");
		$('#pro_id').val(pro_id);
		overallWorkGraph();
	});
	
	/** Upload DPR document here**/	
	//$(document).on('change','#dptcls',function() {
	function filter_prolist(){
		var fund_source_id = $('#fund_source_id').val();
		var dpt_id = $('#dpt_id').val();
		if(dpt_id!=''){
			//$(".pay_frequency_tbl").show();
		}
		$.ajax({
			type: "POST",
			url: "<?php echo base_url('ProgressBuilder/filter_prolist'); ?>",
			data:{dpt_id:dpt_id,fund_source_id:fund_source_id},
			success: function(response){
				$('#pro_list_option').html(response);
				$('#pro_id').val(0);
				overallWorkGraph();
			}
		})
	}
	//});
	
	function filter_dpt_list(){
		var fund_source_id = $('#fund_source_id').val();
		$.ajax({
			type: "POST",
			url: "<?php echo base_url('ProgressBuilder/filter_dpt_list'); ?>",
			data:{fund_source_id:fund_source_id},
			success: function(response){
				response = JSON.parse(response);
				//console.log('ns hereeeeeeeeeeee');
				//console.log(response);
				$('#dpt_list_option').html(response.html);
				$('#pro_list_option').html(response.project_html);
				$('#dpt_id').val(0);
				$('#pro_id').val(0);
			}
		})
	}
	
	/* function catOverallStatusGraph(){
		var dpt_id = $('#dpt_id').val();
		var pro_id = $('#pro_id').val();
		if(dpt_id!=''){
			//$(".pay_frequency_tbl").show();
		}
		$.ajax({
			type: "POST",
			url: "<?php echo base_url('ProgressBuilder/filter_prolist'); ?>",
			data:{dpt_id:dpt_id,pro_id:pro_id},
			success: function(response){
				$('#pro_list_option').html(response);
			}
		})
	}
	 */
	
	function overallWorkGraph(){
		var fund_source_id = $('#fund_source_id').val();
		var cat_id = $('#cat_id').val();
		var dpt_id = $('#dpt_id').val();
		var pro_id = $('#pro_id').val();
		if(cat_id == 2){
			var call_url = "<?php echo base_url('ProgressBuilder/overallWorkGraph'); ?>";
		}
		if(cat_id == 4){
			var call_url = "<?php echo base_url('ProgressBuilder/activity_div_graph'); ?>";
		}
		if(cat_id == 6){
			var call_url = "<?php echo base_url('ProgressBuilder/work_status_div_graph'); ?>";
		}
		if(cat_id == 5){
			var call_url = "<?php echo base_url('ProgressBuilder/funds_div_graph'); ?>";
		}
		if(cat_id == 3){
			var call_url = "<?php echo base_url('ProgressBuilder/work_div_graph'); ?>";
		}
		if(cat_id == 7){
			var call_url = "<?php echo base_url('ProgressBuilder/issue_div_graph'); ?>";
		}
		$.ajax({
			type: "POST",
			url: call_url,
			data:{fund_source_id:fund_source_id,cat_id:cat_id,dpt_id:dpt_id,pro_id:pro_id},
			success: function(response){
				response = JSON.parse(response);
				if(cat_id == 2){
					overallGraphData1(response.overallGraph1);
					overallGraphData2(response.overallGraph2);
				}if(cat_id == 4){
					// for project activity graph data
					activity_div_graph(response.pro_activity_graph);
				}
				if(cat_id == 6){
					// for project progress graph data
					work_status_div_graph(response.dpt_progress_graph);
				}
				if(cat_id == 5){
					// for project fund progress graph data
					funds_div_graph(response.pro_fund_graph);
				}
				if(cat_id == 3){
					// for department progress graph data
					work_div_graph(response.dpt_progress_graph);
				}
				if(cat_id == 7){
					// for Issue progress graph data
					issue_div_graph(response.issue_activity_graph);
				}
				
			}
		})
	}
								

	function isElementInViewport (el) {
		//special bonus for those using jQuery
		if (typeof jQuery === "function" && el instanceof jQuery) {
			el = el[0];
		}
		var rect = el.getBoundingClientRect();
		return (
			rect.top >= 0 &&
			rect.left >= 0 &&
			rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) && /*or $(window).height() */
			rect.right <= (window.innerWidth || document.documentElement.clientWidth) /*or $(window).width() */
		);
	}

	function onVisibilityChange(el, callback) {
		var old_visible;
		return function () {
			var visible = isElementInViewport(el);
			if (visible != old_visible) {
				old_visible = visible;
				if (typeof callback == 'function') {
					callback();
				}
			}
		}
	}


	(function($) {  
	  $(document).ready(function(){
	
		function progressbar_animate() {
		  
		  var progressbar_containers = document.querySelectorAll('.progressbar__container');
		  
		  for(var p_i = 0; p_i < progressbar_containers.length; p_i++) {                     
			var p = progressbar_containers[p_i];        
			var tl = new TimelineLite();
				tl.pause();

			els = p.querySelectorAll('.progressbar__bar .progressbar__bar-item, .progressbar__bar .progressbar__bar-inner');
			for(var i = 0; i < els.length; i++) {  // for-loop to get each data-width attrib
			  var el = els[i];
			  tl.to(el, 2, { width: el.dataset.width }, 0);
			};

			tl.to(p.querySelectorAll('.progressbar__bar-item'), 1, {opacity: 1}, 0.5) 
			  .to(p.querySelectorAll('.progressbar__bar-item .progressbar__bar-max-label'), 2, { opacity: 1}, 2)
			  .to(p.querySelectorAll('.progressbar__label-bottom'), 2, { opacity: 1}, 2);
			
			tl.play();        

		  }      
		};
		  
		progressbar_animate();
		
	  })

	})(jQuery);

		
	function work_status_div_graph(dpt_progress_graph){
		Highcharts.chart('work_status_div_graph', {
			chart: {
				type: 'bar',
				margin: [5, 10, 100, 300],
				 events: {
				      load: function() {
				        var chart = this,
				          marginTop = chart.margin[0],
				          marginBottom = chart.margin[2],
				          seriesLength = chart.series[0].points.length,
				          lengthPerPoint = 100;

				        chart.setSize(null, (lengthPerPoint * seriesLength + marginTop + marginBottom));
				      }
				    },
			},
			title: {
				text: '',
				align: 'left'
			},
			subtitle: {
				text: '',
				align: 'left'
			},
			xAxis: {
				categories: dpt_progress_graph.gragh_categories,
				title: {
					text: null
				},
				gridLineWidth: 1,
				lineWidth: 0,
				 title: {
					text: '',
				  
				},
			},
			yAxis: {
				min: 0,
				title: {
					text: '',
					align: 'high'
				},
				labels: {
					overflow: 'justify'
				},
				gridLineWidth: 0
			},
			tooltip: {
				valueSuffix: ''
			},
			plotOptions: {
				bar: {
				   
					dataLabels: {
						enabled: true
					},
					groupPadding: 0.1
				},
				series: {
					point: {
						events: {
							click: function(){
								location.href = this.url
							}
						}
					}
				}
			},
		
			credits: {
				enabled: false
			},
			series: [{
				name: '0%',
				data: dpt_progress_graph.gragh_per0,
				color: '#ef476f'
			}, {
				name: '1 to 25%',
				data: dpt_progress_graph.gragh_per1_25,
				color: '#ffd166'
			}, {
				name: '26% - 50%',
				data: dpt_progress_graph.gragh_per26_50,
				color: '#073b4c'
			}, {
				name: '51% - 75%',
				data: dpt_progress_graph.gragh_per51_75,
				color: '#ff9900'
			}, {
				name: '76% - 99%',
				data: dpt_progress_graph.gragh_per76_99,
				color: '#118ab2'
			}, {
				name: '100% Completed',
				data: dpt_progress_graph.gragh_per100,
				color: '#06d6a0'
			}]
		});
	}
		
	
	function activity_div_graph(pro_activity_graph){
		Highcharts.chart('activity_div_graph', {
			chart: {
				type: 'bar',
				height:700,
				margin: [5, 10, 100, 300],
				 events: {
				      load: function() {
				        var chart = this,
				          marginTop = chart.margin[0],
				          marginBottom = chart.margin[2],
				          seriesLength = chart.series[0].points.length,
				          lengthPerPoint = 100;

				        chart.setSize(null, (lengthPerPoint * seriesLength + marginTop + marginBottom));
				      }
				    },
			},
			title: {
				text: '',
				align: 'left'
			},
			subtitle: {
				text: '',
				align: 'left'
			},
			xAxis: {
				categories: pro_activity_graph.gragh_categories,
				title: {
					text: null
				},
				gridLineWidth: 1,
				lineWidth: 0
			},
			yAxis: {
				min: 0,
				title: {
					text: '',
					align: 'high'
				},
				labels: {
					overflow: 'justify'
				},
				gridLineWidth: 0.1
			},
			tooltip: {
				valueSuffix: ''
			},
			
			plotOptions: {
				 // bar: {
		   //          dataLabels: {
		   //              enabled: true
		   //          }
		   //      },
				bar: {
					borderRadius: '50%',
					dataLabels: {
						enabled: true
					},
					groupPadding: 0.1
				},
				series: {
					point: {
						events: {
							click: function(){
								/* 
								alert('Category: ' + this.category + ', value: ' + this.y + ', test val:' + this.url);
								var cat_id = $('#cat_id').val();
								var dpt_id = $('#dpt_id').val();
								var pro_id = $('#pro_id').val();
								//window.location = "<?= base_url() ?>dashboard/activityListingHeatChart/delayedontime/"+activityType+"/"+percentage+"/"+project;
								if(dpt_id){
									location.href = base_url+"?dpt_id="+dpt_id+"&pro_id="+pro_id;
								}else{
									location.href = base_url;
								} 
								*/
								location.href = this.url
							   // do whatever here
							}
						}
					}
				}
			},
			
			credits: {
				enabled: false
			},
			series: [{
				name: 'Total no. of delayed activities:'+pro_activity_graph.delayedActivityTotal,
				data:  pro_activity_graph.gragh_delayedActivity,
				color: '#d70000',
				maxPointWidth: 40
			}, {
				name: 'Total no. of on time activities:'+pro_activity_graph.ontimeActivityTotal,
				data:  pro_activity_graph.gragh_ontimeActivity,
				color: '#6195C5',
				maxPointWidth: 40
			}, {
				name: 'Total no. of completed activities:'+pro_activity_graph.completedActivityTotal,
				data:  pro_activity_graph.gragh_completedActivity,
				color: '#85d9bf',
				maxPointWidth: 40
			}, {
				name: 'Total no. of not started activities:'+pro_activity_graph.notstartActivityTotal,
				data:  pro_activity_graph.gragh_notstartActivity,
				color: '#ababab',
				maxPointWidth: 40
			}]
		});
	}

	function issue_div_graph(issue_activity_graph){
		Highcharts.chart('issue_div_graph', {
			chart: {
				type: 'bar',
				height:700,
				margin: [5, 10, 100, 300],
				 events: {
				      load: function() {
				        var chart = this,
				          marginTop = chart.margin[0],
				          marginBottom = chart.margin[2],
				          seriesLength = chart.series[0].points.length,
				          lengthPerPoint = 100;

				        chart.setSize(null, (lengthPerPoint * seriesLength + marginTop + marginBottom));
				      }
				    },
			},
			title: {
				text: '',
				align: 'left'
			},
			subtitle: {
				text: '',
				align: 'left'
			},
			xAxis: {
				categories: issue_activity_graph.gragh_categories,
				title: {
					text: null
				},
				gridLineWidth: 1,
				lineWidth: 0
			},
			yAxis: {
				min: 0,
				title: {
					text: '',
					align: 'high'
				},
				labels: {
					overflow: 'justify'
				},
				gridLineWidth: 0.1
			},
			tooltip: {
				valueSuffix: ''
			},
			
			plotOptions: {
				bar: {
					borderRadius: '50%',
					dataLabels: {
						enabled: true
					},
					groupPadding: 0.1
				},
				series: {
					point: {
						events: {
							click: function(){	
								location.href = this.url
							}
						}
					}
				}
			},
			
			credits: {
				enabled: false
			},
			series: [{
				name: 'Total no. of tickets',
				data:  issue_activity_graph.gragh_ticket_raised,
				color: '#6195C5',
				maxPointWidth: 40
			}, {
				name: 'Ongoing',
				data:  issue_activity_graph.gragh_ongoing,
				color: '#FFFDD0',
				maxPointWidth: 40
			}, {
				name: 'Delayed',
				data:  issue_activity_graph.gragh_delayed,
				color: '#C2B280',
				maxPointWidth: 40
			}, {
				name: 'Completed',
				data:  issue_activity_graph.gragh_completed,
				color: '#85d9bf',
				maxPointWidth: 40
			}]
		});
	}

	function funds_div_graph(pro_fund_graph){	
		Highcharts.chart('funds_div_graph', {
			chart: {
				type: 'bar',
				 margin: [5, 10, 100, 300],
				 events: {
				      load: function() {
				        var chart = this,
				          marginTop = chart.margin[0],
				          marginBottom = chart.margin[2],
				          seriesLength = chart.series[0].points.length,
				          lengthPerPoint = 100;

				        chart.setSize(null, (lengthPerPoint * seriesLength + marginTop + marginBottom));
				      }
				    },
			},
			title: {
				text: '',
				align: 'left'
			},
			subtitle: {
				text: '',
				align: 'left'
			},
			xAxis: {
				categories: pro_fund_graph.gragh_categories,
				title: {
					text: null
				},
				gridLineWidth: 1,
				lineWidth: 0
			},
			yAxis: {
				min: 0,
				title: {
					text: '',
					align: 'high'
				},
				labels: {
					overflow: 'justify'
				},
				gridLineWidth: 0
			},
			tooltip: {
				valueSuffix: ''
			},
			plotOptions: {
				bar: {
					borderRadius: '50%',
					dataLabels: {
						enabled: true
					},
					groupPadding: 0.1
				},
				series: {
					point: {
						events: {
							click: function(){
								location.href = this.url
							}
						}
					}
				}
			},
			
			credits: {
				enabled: false
			},
			series: [{
				name: 'Funds Sanctioned In Lakhs',
				data: pro_fund_graph.gragh_fund_sanctioned,
				 color: '#79addc'
			}, {
				name: 'Funds Released In Lakhs',
				data: pro_fund_graph.gragh_fund_released,
				 color: '#ffc09f'
			}, {
				name: 'Funds Spent In Lakhs',
				data: pro_fund_graph.gragh_fund_spent,
				color: '#ffee92'
			}]
		});
	}

	function work_div_graph(dpt_progress_graph){
		Highcharts.chart('work_div_graph', {
			chart: {
				type: 'bar',
				margin: [5, 10, 100, 300],
				 events: {
				      load: function() {
				        var chart = this,
				          marginTop = chart.margin[0],
				          marginBottom = chart.margin[2],
				          seriesLength = chart.series[0].points.length,
				          lengthPerPoint = 100;

				        chart.setSize(null, (lengthPerPoint * seriesLength + marginTop + marginBottom));
				      }
				    },
			},
			title: {
				text: '',
				align: 'left'
			},
			subtitle: {
				text: '',
				align: 'left'
			},
			xAxis: {
				categories: dpt_progress_graph.gragh_categories,
				title: {
					text: null
				},
				gridLineWidth: 1,
				lineWidth: 0,
				 title: {
					text: '',
				  
				},
			},
			yAxis: {
				min: 0,
				title: {
					text: '',
					align: 'high'
				},
				labels: {
					overflow: 'justify'
				},
				gridLineWidth: 0
			},
			tooltip: {
				valueSuffix: ' millions'
			},
			plotOptions: {
				bar: {
				   
					dataLabels: {
						enabled: true
					},
					groupPadding: 0.1
				},
				series: {
					point: {
						events: {
							click: function(){
								location.href = this.url
							}
						}
					}
				}
			},
			
			credits: {
				enabled: false
			},
			series: [{
				name: 'Project Not Started',
				data: dpt_progress_graph.gragh_notstarted_pro,
				 color: '#f79256'
			}, {
				name: 'Project in Progress',
				data: dpt_progress_graph.gragh_inprogress_pro,
				 color: '#00b2ca'
			}, {
				name: 'Project Completed',
				data: dpt_progress_graph.gragh_completed_pro,
				color: '#7dcfb6'
			}]
		});
	}
	
	function overallGraphData1(dataVal){
		const chart = new Highcharts.Chart({
			chart: {
				renderTo: 'chartdiv',
				type: 'column',
				options3d: {
					enabled: true,
					alpha: 0,
					beta: 25,
					depth: 50,
					viewDistance: 35
				}
			},
			xAxis: {
				categories: ['Required Progress', 'Actual Progress']
			},
			yAxis: {
				title: {
					enabled: false
				}
			},
			tooltip: {
				headerFormat: '<b>{point.key}</b>:',
				pointFormat: '{point.y}'
			},
			title: {
				text: '',
				align: 'left'
			},
			subtitle: {
				text: 'Overall Project Progress %',
				align: 'center'
			},
			legend: {
				enabled: false
			},
			plotOptions: {
				column: {
					depth: 25
				},
				series: {
					point: {
						events: {
							click: function(){
								var cat_id = $('#cat_id').val();
								var dpt_id = $('#dpt_id').val();
								var pro_id = $('#pro_id').val();
								location.href = "<?= base_url('dashboard/dashboardreporting') ?>"+"?dpt_id="+dpt_id+"&pro_id="+pro_id;
							}
						}
					}
				}
			},
		   
			series: [{
				data: [{ 
					y: dataVal.requiredProgress, 
					color: '#ef476f'
				},{ 
					y: dataVal.actualProgress, 
					color: '#ff9d3c'
				}]
			}]
		});
		
		/* var chart = AmCharts.makeChart("chartdiv", {
			"type": "serial",
			"theme": "none",
			"marginRight": 70,
			"dataProvider": [{
				"country": "Required Progress",
				"visits": dataVal.requiredProgress,
				"color": "#ef476f "
			}, {
				"country": "Actual Progress",
				"visits": dataVal.actualProgress,
				"color": "#ff9d3c"
			}],
			"valueAxes": [{
				"integersOnly":true,
				"position": "left",
				"minimum":0,
				"title": "Overall Work Progress %" 
			}],
			"startDuration": 1,
			"graphs": [{
				"balloonText": "[[category]]: <b>[[value]]</b>",
				"fillColorsField": "color",
				"fillAlphas": 1,
				"lineAlpha": 0.1,
				"type": "column",
				"valueField": "visits"
			}],
			"depth3D": 20,  
			"angle": 30,
			"chartCursor": {
				"categoryBalloonEnabled": false,
				"cursorAlpha": 0,
				"zoomable": false
			},
			"categoryField": "country",
			"categoryAxis": {
				"gridPosition": "start",
				"labelRotation": 0
			},
			"export": {
				"enabled": true
			}

		});
		 */
		
	}
	
	function overallGraphData2(dataVal2){
		
		const chart = new Highcharts.Chart({
			chart: {
				renderTo: 'chartdiv1',
				type: 'column',
				options3d: {
					enabled: true,
					alpha: 0,
					beta: 25,
					depth: 50,
					viewDistance: 35
				}
			},
			xAxis: {
				categories: ['Not Started', 'On Time', 'Delayed', 'Completed']
			},
			yAxis: {
				title: {
					enabled: false
				}
			},
			tooltip: {
				headerFormat: '<b>{point.key}</b>:',
				pointFormat: '{point.y}'
			},
			title: {
				text: '',
				align: 'left'
			},
			subtitle: {
				text: 'Overall Activity Count',
				align: 'center'
			},
			legend: {
				enabled: false
			},
			plotOptions: {
				column: {
					depth: 25
				},
				series: {
					point: {
						events: {
							click: function(){
								var cat_id = $('#cat_id').val();
								var dpt_id = $('#dpt_id').val();
								var pro_id = $('#pro_id').val();
								location.href = "<?= base_url('dashboard/dashboardreporting') ?>"+"?dpt_id="+dpt_id+"&pro_id="+pro_id;
							}
						}
					}
				}
			},
		   
			series: [{
				data: [{ 
					y: dataVal2.notstartActivity, 
					color: '#d3d3d3'
				},{ 
					y: dataVal2.ontimeActivity, 
					color: '#ADD8E6'
				},{ 
					y: dataVal2.delayedActivity, 
					color: '#6a0d0c'
				},{ 
					y: dataVal2.completedActivity, 
					color: '#06d6a0'
				}]
			}]
		});
		
		/*
		var chart = AmCharts.makeChart("chartdiv1", {
			"type": "serial",
			"theme": "none",
			"marginRight": 70,
			"dataProvider": [{
				"country": "Not Started", 
				"visits": dataVal2.notstartActivity,
				"color": "#d3d3d3"
			}, {
			   "country": "On Time",
				"visits": dataVal2.ontimeActivity,
				"color": "#ADD8E6"
			},{
				"country": "Delayed",
				"visits": dataVal2.delayedActivity,
				"color": "#ef476f"
			}, {
			   "country": "Completed",
				"visits": dataVal2.completedActivity,
				"color": "#06d6a0"
			}
			],
			"valueAxes": [{
				"integersOnly":true,
				"position": "left",
				"minimum":0,
				"title": "Overall Activity Count" 
			}],
			"startDuration": 1,
			"graphs": [{
				"balloonText": "[[category]]: <b>[[value]]</b>",
				"fillColorsField": "color",
				"fillAlphas": 1,
				"lineAlpha": 0.1,
				"type": "column",
				"valueField": "visits"
			}],
			"depth3D": 20,  
			"angle": 30,
			"chartCursor": {
			"categoryBalloonEnabled": false,
			"cursorAlpha": 0,
			"zoomable": false
			},
			"categoryField": "country",
			"categoryAxis": {
				"gridPosition": "start",
				"labelRotation": 0
			},
			"export": {
				"enabled": true
			}
		});
		*/
	}

	// $(document).ready(function() {
		// $(function() {
			// $( "#my_date_picker" ).datepicker();
		// });
	// })

</script>

<!-- Chart code -->
<script>
	

/*
var chart = AmCharts.makeChart("chartdiv2", {
  "type": "serial",
  "theme": "none",
  "marginRight": 70,
  "dataProvider": [{
    "country": "To be Started",
    "visits": 4782,
    "color": "#ffd166"
  }, {
  "country": "In Progress/Completed",
  "visits": 3758,
  "color": "#073b4c"
  }],
  "valueAxes": [{
    "integersOnly":true,
        "position": "left",
    "minimum":0,
    "title": "Overall Activities" 
    }],
  "startDuration": 1,
  "graphs": [{
        "balloonText": "[[category]]: <b>[[value]]</b>",
        "fillColorsField": "color",
        "fillAlphas": 1,
        "lineAlpha": 0.1,
        "type": "column",
        "valueField": "visits"
    }],
     "depth3D": 20,  
     "angle": 30,
  "chartCursor": {
    "categoryBalloonEnabled": false,
    "cursorAlpha": 0,
    "zoomable": false
  },
  "categoryField": "country",
  "categoryAxis": {
    "gridPosition": "start",
    "labelRotation": 0
  },
  "export": {
    "enabled": true
  }

});

*/

</script>



</body>

</html>								