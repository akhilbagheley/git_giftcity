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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css" media="all" />

		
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
    background: #b9b9b9 !important;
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
</style>
<body>
	<div class="main-content">
		<div class="page-content" style="padding: 0px 30px;padding-top: 20px;">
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
	                            <li class="active_orange"><a href="">All Fund Sources </a></li>
	                            <li><a href="">Kumbh Mela</a></li>
	                            <li><a href="">14th Finance Fund</a></li>
	                            <li><a href="">Infrastructure Fund</a></li>
	                            <li><a href="">Non Kumbh Mela</a></li>
	                            <li><a href="">Smart City</a></li>
	                            <li><a href="">Smart City Convergence</a></li>
	                            <li><a href="">Temporary Project</a></li>
	                            <li><a href="">Rajya Yojna Samanya</a></li>
	                          </ul>
	                       </div>
	                    </div>
	                </div>
	                 <div class="col-lg-2">
	                    <div class="funOuter">
	                       <div class="fundsSource"><h5>Category</h5></div>
	                       <div class="fundsSelection">
	                          <ul>
	                            <li><a href=""> Weekly as on Date  </a></li>
	                            <li class="active_orange"><a href=""> Overall Status</a></li>
	                            <li><a href=""> Project</a></li>
	                            <li><a href=""> Activity</a></li>
	                            <li><a href=""> Funds </a></li>
	                            <li><a href=""> Project Status </a></li>
	                          </ul>
	                       </div>
	                    </div>
	                </div>
	                <div class="col-lg-3">
	                    <div class="funOuter">
	                       <div class="fundsSource"><h5>Departments </h5></div>
	                       <div class="fundsSelection">
	                          <ul>
	                            <li><a href="">Public Project Department</a></li>
	                            <li><a href="">U.P. Power corporation Ltd</a></li>
	                            <li class="active_orange"><a href="">U.P. State Bridge Corporation</a></li>
	                            <li><a href="">U.P. Jal Nigam</a></li>
	                            <li><a href="">Allahabad Development Authority</a></li>
	                            <li><a href="">Electricity Department </a></li>
	                            <li><a href="">Medical & Health Department </a></li>
	                            <li><a href="">Mela Prashasan Physical</a></li>
	                            <li><a href="">Zila Prashasan / Mandalayukta </a></li>
	                            <li><a href="">Police Department Samaj Kalyan</a></li>
	                         </ul>
	                       </div>
	                    </div>
	                </div>
	                  <div class="col-lg-5">
	                    <div class="funOuter">
	                       <div class="fundsSource"><h5>Projects </h5></div>
	                       <div class="fundsSelection">
	                          <ul>
	                            <li><a href="">All Projects</a></li>
	                            <li><a href="">Soraon-Phoolpur-Handia Road</a></li>
	                            <li><a href="">Paved Shoulder both side of Allahabad Handia Road</a></li>
	                            <li class="active_orange"><a href="">Dhumanganj Pipalgaun Asrawal Road</a></li>
	                            <li><a href="">A.G. Road (Patel)Narayandas Ka Purwa to Chamanganj</a></li>
	                            <li><a href="">R.A.F. Phaphamau Railway Crossing to Soraon Road</a></li>
	                            <li><a href="">Jhalwa to Begam Bazar Via Bhagwatpur Road</a></li>
	                            <li><a href="">40 No Gomti to Kamla Nagar Link Road</a></li>
	                            <li><a href="">Makhaupur Bhagwatpur Road</a></li>
	                            <li><a href="">Jhunsi Garapur Km.-7 to Hetappati via Sahidaganj R</a></li>
	                         </ul>
	                       </div>
	                    </div>
	                </div>
	            </div>
	          
       	 	</div>
        <div class="graphSection">
        	<div class="linebarchart5">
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
		        					<h3 class="mainProject">Public Project Department</h3>
		        				</div>
		        				<div class="departMentWise">
		        					<div class="actualAndReq">
		        						<h4 class="actualHead">75%</h4>
		        						<h4 class="actualHead alertRed">43%</h4>
		        					</div>
		        				</div>
		        					<div class="departMentWise">
		        					<div class="actualAndReq">
		        						<h4 class="actualHead">54%</h4>
		        						<h4 class="actualHead alertBlue">77%</h4>
		        					</div>
		        				</div>
		        					<div class="departMentWise">
		        					<div class="actualAndReq ">
		        						<h4 class="actualHead">60%</h4>
		        						<h4 class="actualHead alertBlue">60%</h4>
		        					</div>
		        				</div>
		        					<div class="departMentWise">
		        					<div class="actualAndReq">
		        						<h4 class="actualHead">76%</h4>
		        						<h4 class="actualHead alertRed">34%</h4>
		        					</div>
		        				</div>
		        				
		        			</div>
		        			<div class="gridItemSwing timelineSwing">
		        				<div class="departMentWise">
		        					<h3 class="mainProject">Department of health</h3>
		        				</div>
		        				<div class="departMentWise">
		        					<div class="actualAndReq">
		        						<h4 class="actualHead alertGreen">100%</h4>
		        						<h4 class="actualHead alertGreen">100%</h4>
		        					</div>
		        				</div>
		        					<div class="departMentWise">
		        					<div class="actualAndReq">
		        						<h4 class="actualHead ">65%</h4>
		        						<h4 class="actualHead alertGrey">0%</h4>
		        					</div>
		        				</div>
		        					<div class="departMentWise">
		        					<div class="actualAndReq ">
		        						<h4 class="actualHead">66%</h4>
		        						<h4 class="actualHead alertRed">20%</h4>
		        					</div>
		        				</div>
		        					<div class="departMentWise">
		        					<div class="actualAndReq ">
		        						<h4 class="actualHead">66%</h4>
		        						<h4 class="actualHead alertRed">9%</h4>
		        					</div>
		        				</div>
		        				
		        			</div>
		        			<div class="gridItemSwing timelineSwing">
		        				<div class="departMentWise">
		        					<h3 class="mainProject">Irrigation</h3>
		        				</div>
		        				<div class="departMentWise">
		        					<div class="actualAndReq">
		        						<h4 class="actualHead ">55%</h4>
		        						<h4 class="actualHead alertRed">23%</h4>
		        					</div>
		        				</div>
		        					<div class="departMentWise">
		        					<div class="actualAndReq ">
		        						<h4 class="actualHead">12%</h4>
		        						<h4 class="actualHead alertBlue">43%</h4>
		        					</div>
		        				</div>
		        					<div class="departMentWise">
		        					<div class="actualAndReq ">
		        						<h4 class="actualHead">45%</h4>
		        						<h4 class="actualHead alertBlue">45%</h4>
		        					</div>
		        				</div>
		        					<div class="departMentWise">
		        					<div class="actualAndReq ">
		        						<h4 class="actualHead">75%</h4>
		        						<h4 class="actualHead alertGrey">0%</h4>
		        					</div>
		        				</div>
		        				
		        			</div>
	        			</div>
	        		</div>
				</div>
	        </div>
        	
            <div class=" by-work-status">
            	<div class="weekly_progress">
        			<h4><span>Project Wise Progress</span></h4>
        		</div>
        		<div class="linebarchart">
        			  <div id="graph1"></div>
        		</div>
               
            </div>
            <div class=" by-activity">
            	<div class="weekly_progress">
        			<h4><span>Activity Wise Progress</span></h4>
        		</div>
        		<div class="linebarchart1">
                 	<div id="graph2"></div>
             	</div>
            </div>
             <div class=" by-funds">
             	<div class="weekly_progress">
        			<h4><span>Funds Wise Progress</span></h4>
        		</div>
        		<div class="linebarchart2">
                	<div id="graph3"></div>
           		</div>
            </div>
             <div class=" by-work">
             	<div class="weekly_progress">
        			<h4><span>Department Wise Project Progress</span></h4>
        		</div>
        		<div class="linebarchart3">
        			<div id="graph4"></div>
        		</div>
                 
            </div>
            <div class="overall-status">
            	<div class="weekly_progress">
        			<h4><span>Overall Progress</span></h4>
        		</div>
        		<div class="linebarchart4">
        			 <div class="row" style="margin:0px;">
                  
                    <div class="col-md-4">
						<div class="chart_border">
							
                    		<div id="chartdiv"></div>
                    		<h4>Overall Project (in %)</h4>
                    	</div>
                    </div>
                	<div  class="col-md-8">
                    	<div class="chart_border" style="    padding-top: 16px;">
							<!-- <h4>Overall Activities </h4> -->
                    		<div id="chartdiv2"></div>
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
<script src="https://www.amcharts.com/lib/3/amcharts.js"></script>
<script src="https://www.amcharts.com/lib/3/serial.js"></script>
<script src="https://www.amcharts.com/lib/3/plugins/export/export.min.js"></script>
<script src="<?= base_url('assets/public/js/'); ?>jquery-ui.js" ></script>

						



<script type="text/javascript">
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
        
        
        
        // if in viewport:
        /*
        var handlers = onVisibilityChange(p, function() {
          console.log('visibility changed');
          tl.play();
        });
        $(window).on('DOMContentLoaded load resize scroll', handler); 
        */
        
        tl.play();        

      }      
    };
      
    progressbar_animate();
    
  })

})(jQuery);



// Highcharts.chart('graph1', {

//     title: {
//         text: '',
//         align: 'left'
//     },

//     subtitle: {
//         text: '',
//         align: 'left'
//     },

//     yAxis: {
//         title: {
//             text: 'Number of Employees'
//         }
//     },

//     xAxis: {
//         accessibility: {
//             rangeDescription: 'Range: 2010 to 2020'
//         }
//     },

//     legend: {
//         layout: 'vertical',
//         align: 'right',
//         verticalAlign: 'middle'
//     },

//     plotOptions: {
//         series: {
//             label: {
//                 connectorAllowed: false
//             },
//             pointStart: 2010
//         }
//     },

//     series: [{
//         name: 'Installation & Developers',
//         data: [43934, 48656, 65165, 81827, 112143, 142383,
//             171533, 165174, 155157, 161454, 154610]
//     }, {
//         name: 'Manufacturing',
//         data: [24916, 37941, 29742, 29851, 32490, 30282,
//             38121, 36885, 33726, 34243, 31050]
//     }, {
//         name: 'Sales & Distribution',
//         data: [11744, 30000, 16005, 19771, 20185, 24377,
//             32147, 30912, 29243, 29213, 25663]
//     }, {
//         name: 'Operations & Maintenance',
//         data: [null, null, null, null, null, null, null,
//             null, 11164, 11218, 10077]
//     }, {
//         name: 'Other',
//         data: [21908, 5548, 8105, 11248, 8989, 11816, 18274,
//             17300, 13053, 11906, 10073]
//     }],

//     responsive: {
//         rules: [{
//             condition: {
//                 maxWidth: 500
//             },
//             chartOptions: {
//                 legend: {
//                     layout: 'horizontal',
//                     align: 'center',
//                     verticalAlign: 'bottom'
//                 }
//             }
//         }]
//     }

// });


// Highcharts.chart('graph1', {
//     chart: {
//         type: 'bar',
//         height: 280
//     },
//     title: {
//         text: '',
//         align: 'left'
//     },
//     subtitle: {
//         text: '',
//         align: 'left'
//     },
//     xAxis: {
//         categories: ['100% Completed' , '76-99%'],
//         title: {
//             text: null
//         },
//         gridLineWidth: 1,
//         lineWidth: 0
//     },
//     yAxis: {
//         min: 0,
//         title: {
//             text: '',
//             align: 'high'
//         },
//         labels: {
//             overflow: 'justify'
//         },
//         gridLineWidth: 0
//     },
//     tooltip: {
//         valueSuffix: ''
//     },
//     plotOptions: {
//         bar: {
//             borderRadius: '',
//             dataLabels: {
//                 enabled: true
//             },
//             pointWidth:20,
//             groupPadding: 1
//         }
//     },
//     // legend: {
//     //     layout: 'vertical',
//     //     align: 'right',
//     //     verticalAlign: 'top',
//     //     x: -40,
//     //     y: 80,
//     //     floating: true,
//     //     borderWidth: 1,
//     //     backgroundColor:
//     //         Highcharts.defaultOptions.legend.backgroundColor || '#FFFFFF',
//     //     shadow: true
//     // },
//     credits: {
//         enabled: false
//     },
//     series: [{
//         name: '0%',
//         data: [631],
//         color: '#AFCBF3 '
//     }, {
//         name: '1 to 25%',
//         data: [814],
//         color: '#6195C5'
//     }, {
//         name: '26% - 50%',
//         data: [1261],
//         color: '#EECD86'
//     }, {
//         name: '51% - 75%',
//         data: [1276],
//         color: '#E49E7A'
//     },
//     {
//         name: '76% - 90%',
//         data: [1276],
//         color: '#E39183'
//     },
//     {
//         name: '100% Completed',
//         data: [1276],
//         color: '#85d9bf'
//     }]
// });

// Data retrieved from https://gs.statcounter.com/browser-market-share#monthly-202201-202201-bar

// Create the chart
// Highcharts.chart('graph1', {
//     chart: {
//         type: 'bar'
//     },
//     title: {
//         align: 'left',
//         text: ''
//     },
//     subtitle: {
//         align: 'left',
//         text: ''
//     },
//     accessibility: {
//         announceNewData: {
//             enabled: true
//         }
//     },
//     xAxis: {
//         type: 'category'
//     },
//     yAxis: {
//         title: {
//             text: 'Number of Projects'
//         }

//     },
//     legend: {
//         enabled: false
//     },
//     plotOptions: {
//         series: {
//             borderWidth: 0,
//             dataLabels: {
//                 enabled: true,
//                 format: '{point.y:.0f}'
//             }
//         }
//     },

//     tooltip: {
//         headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
//         pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.0f}</b> of total<br/>'
//     },

//     series: [
//         {
//             name: '',
//             colorByPoint: true,
//             data: [
//                 {
//                     name: '100% Completed',
//                     y: 63,
//                     color: '#85d9bf'
                  
//                 },
//                 {
//                     name: '76% - 90%',
//                     y: 19,
//                      color: '#E39183'
                   
//                 },
//                 {
//                     name: '51% - 75%',
//                     y: 4,
//                      color: '#E49E7A'
                  
//                 },
//                 {
//                     name: '26% - 50%',
//                     y: 45,
//                       color: '#EECD86'
                   
//                 },
//                 {
//                     name: '1 to 25%',
//                     y: 21,
//                     color: '#6195C5'
                   
//                 },
//                 {
//                     name: '0%',
//                     y: 12,
//                     color: '#AFCBF3'
                   
//                 },
               
//             ]
//         }
//     ],
 
// });


Highcharts.chart('graph1', {
    chart: {
        type: 'bar',
        height: 280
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
        type: 'category',
     
    },
     yAxis: {
        title: {
            text: 'Number of Projects'
        }

    },
    tooltip: {
        headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
        pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.0f}</b> of total<br/>'
    },
    plotOptions: {
        series: {
            borderWidth: 0,
            dataLabels: {
                enabled: true,
                format: '{point.y:.0f}'
            }
        }
    },

    // legend: {
    //     layout: 'vertical',
    //     align: 'right',
    //     verticalAlign: 'top',
    //     x: -40,
    //     y: 80,
    //     floating: true,
    //     borderWidth: 1,
    //     backgroundColor:
    //         Highcharts.defaultOptions.legend.backgroundColor || '#FFFFFF',
    //     shadow: true
    // },
    credits: {
        enabled: false
    },
   legend: {
        enabled: false
    },
     series: [
       {
            name: '',
            colorByPoint: true,
            data: [
                {
                    name: '100% Completed',
                    y: 63,
                    color: '#85d9bf'
                  
                },
                {
                    name: '76% - 90%',
                    y: 19,
                     color: '#E39183'
                   
                },
                {
                    name: '51% - 75%',
                    y: 4,
                     color: '#E49E7A'
                  
                },
                {
                    name: '26% - 50%',
                    y: 45,
                      color: '#EECD86'
                   
                },
                {
                    name: '1 to 25%',
                    y: 21,
                    color: '#6195C5'
                   
                },
                {
                    name: '0%',
                    y: 12,
                    color: '#AFCBF3'
                   
                },
               
            ]
        }
    ],
});


Highcharts.chart('graph2', {
    chart: {
        type: 'bar'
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
        categories: ['Shifting of Pipeline Karappa Dwar to Eklavya Chau' , 'Pipe Line Shifting Pani Tank high court' , 'Pipe Line Shifting naini malhara' , 'Pipe Line Shifting MNNIT','Pure Surdas Gram water supply scheme' , 'Heta Patti Gram water Supply Scheme' , 'Madpur Gram water supply scheme' , 'Arail Gram water supply Scheme' , 'Pure Pandey Gram water supply scheme' , 'Installation H.P and provide drinking water' , 'Permanent w/s, PL. & Drainage PL. in Parade aria' , 'Repair of OHT & Laying of Pipe Lene in Chhatanag'],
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
        valueSuffix: ' millions'
    },
    plotOptions: {
        bar: {
            borderRadius: '50%',
            dataLabels: {
                enabled: true
            },
            groupPadding: 0.1
        }
    },
    // legend: {
    //     layout: 'vertical',
    //     align: 'right',
    //     verticalAlign: 'top',
    //     x: -40,
    //     y: 80,
    //     floating: true,
    //     borderWidth: 1,
    //     backgroundColor:
    //         Highcharts.defaultOptions.legend.backgroundColor || '#FFFFFF',
    //     shadow: true
    // },
    credits: {
        enabled: false
    },
    series: [{
        name: 'Total no. of activities Not Started',
        data: [34, 45 ,46,82, 75, 87, 53, 64, 65, 53, 52],
         color: '#E39183'
    }, {
        name: 'Total no. of activities In Progress',
        data: [14, 81, 44, 72 , 92, 52, 54, 66, 3, 63, 61],
         color: '#6195C5'
    }, {
        name: 'Total no. of activities Completed',
        data: [54, 71, 34, 11 , 38, 13, 59, 66, 31, 63, 97],
        color: '#85d9bf'
    }]
});



Highcharts.chart('graph3', {
    chart: {
        type: 'bar'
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
        categories: ['Soraon-Phoolpur Handia Road' , 'Phaphamau-Sahso-HanumanganiRoad' , 'Jhusi-Kakra Durwasa Lilalpur (Pt. Tikaram Tripath)' , 'Sikandara-Baharia-Dandupur Road' , 'Garapur to Sikandara Road' , 'Jhunsi Garapur Road'],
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
        valueSuffix: ' millions'
    },
    plotOptions: {
        bar: {
           
            dataLabels: {
                enabled: true
            },
            groupPadding: 0.1
        }
    },
    // legend: {
    //     layout: 'vertical',
    //     align: 'right',
    //     verticalAlign: 'top',
    //     x: -40,
    //     y: 80,
    //     floating: true,
    //     borderWidth: 1,
    //     backgroundColor:
    //         Highcharts.defaultOptions.legend.backgroundColor || '#FFFFFF',
    //     shadow: true
    // },
    credits: {
        enabled: false
    },
    series: [{
        name: 'Funds Sanctioned(Lakhs)',
        data: [75, 87, 53, 65, 53, 52],
         color: '#79addc'
    }, {
        name: 'Funds Released(Lakhs)',
        data: [92, 52, 54, 66, 23, 63,],
         color: '#ffc09f'
    }, {
        name: 'Funds Spent(Lakhs)',
        data: [ 13, 59, 66, 31, 63, 97],
        color: '#ffee92'
    }]
});


Highcharts.chart('graph4', {
    chart: {
        type: 'bar'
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
        categories: ['Name of the Department'],
        title: {
            text: null
        },
        gridLineWidth: 1,
        lineWidth: 0,
         title: {
            text: 'Department Names',
          
        },
    },
    yAxis: {
        min: 0,
        title: {
            text: '',
            align: 'middle'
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
        }
    },
    // legend: {
    //     layout: 'vertical',
    //     align: 'right',
    //     verticalAlign: 'top',
    //     x: -40,
    //     y: 80,
    //     floating: true,
    //     borderWidth: 1,
    //     backgroundColor:
    //         Highcharts.defaultOptions.legend.backgroundColor || '#FFFFFF',
    //     shadow: true
    // },
    credits: {
        enabled: false
    },
    series: [{
        name: 'Projects Not Started',
        data: [75, 87, 53, 65, 53, 52],
         color: '#f79256'
    }, {
        name: 'Projects in Progress',
        data: [92, 52, 54, 66, 23, 63,],
         color: '#00b2ca'
    }, {
        name: 'Projects Completed',
        data: [ 13, 59, 66, 31, 63, 97],
        color: '#7dcfb6'
    }]
});



</script>

<!-- Chart code -->
<script>
	/**
 * In the chart render event, add icons on top of the circular shapes
 */
function renderIcons() {

    // Move icon
    if (!this.series[0].icon) {
        this.series[0].icon = this.renderer.path(['M', -8, 0, 'L', 8, 0, 'M', 0, -8, 'L', 8, 0, 0, 8])
            .attr({
                stroke: '#303030',
                'stroke-linecap': 'round',
                'stroke-linejoin': 'round',
                'stroke-width': 2,
                zIndex: 10
            })
            .add(this.series[2].group);
    }
    this.series[0].icon.translate(
        this.chartWidth / 2 - 10,
        this.plotHeight / 2 - this.series[0].points[0].shapeArgs.innerR -
            (this.series[0].points[0].shapeArgs.r - this.series[0].points[0].shapeArgs.innerR) / 2
    );

    // Exercise icon
    if (!this.series[1].icon) {
        this.series[1].icon = this.renderer.path(
            ['M', -8, 0, 'L', 8, 0, 'M', 0, -8, 'L', 8, 0, 0, 8,
                'M', 8, -8, 'L', 16, 0, 8, 8]
        )
            .attr({
                stroke: '#ffffff',
                'stroke-linecap': 'round',
                'stroke-linejoin': 'round',
                'stroke-width': 2,
                zIndex: 10
            })
            .add(this.series[2].group);
    }
    this.series[1].icon.translate(
        this.chartWidth / 2 - 10,
        this.plotHeight / 2 - this.series[1].points[0].shapeArgs.innerR -
            (this.series[1].points[0].shapeArgs.r - this.series[1].points[0].shapeArgs.innerR) / 2
    );

    // Stand icon
    if (!this.series[2].icon) {
        this.series[2].icon = this.renderer.path(['M', 0, 8, 'L', 0, -8, 'M', -8, 0, 'L', 0, -8, 8, 0])
            .attr({
                stroke: '#303030',
                'stroke-linecap': 'round',
                'stroke-linejoin': 'round',
                'stroke-width': 2,
                zIndex: 10
            })
            .add(this.series[2].group);
    }

    this.series[2].icon.translate(
        this.chartWidth / 2 - 10,
        this.plotHeight / 2 - this.series[2].points[0].shapeArgs.innerR -
            (this.series[2].points[0].shapeArgs.r - this.series[2].points[0].shapeArgs.innerR) / 2
    );
}

Highcharts.chart('chartdiv', {

    chart: {
        type: 'solidgauge',
        height: '110%',
        events: {
            render: renderIcons
        },
        height:300
    },

    title: {
        text: '',
        style: {
            fontSize: '24px'
        }
    },

    tooltip: {
        borderWidth: 0,
        backgroundColor: 'none',
        shadow: false,
        style: {
            fontSize: '16px'
        },
        valueSuffix: '%',
        pointFormat: '{series.name}<br><span style="font-size:2em; color: {point.color}; font-weight: bold">{point.y}</span>',
        positioner: function (labelWidth) {
            return {
                x: (this.chart.chartWidth - labelWidth) / 2,
                y: 100
            };
        }
    },

    pane: {
        startAngle: 0,
        endAngle: 360,
        background: [{ // Track for Move
            outerRadius: '112%',
            innerRadius: '88%',
            backgroundColor: Highcharts.color(Highcharts.getOptions().colors[0])
                .setOpacity(0.3)
                .get(),
            borderWidth: 0
        }, { // Track for Exercise
            outerRadius: '87%',
            innerRadius: '63%',
            backgroundColor: Highcharts.color(Highcharts.getOptions().colors[1])
                .setOpacity(0.3)
                .get(),
            borderWidth: 0
        }]
    },

    yAxis: {
        min: 0,
        max: 100,
        lineWidth: 0,
        tickPositions: []
    },

    plotOptions: {
        solidgauge: {
            dataLabels: {
                enabled: false
            },
            linecap: 'round',
            stickyTracking: false,
            rounded: true
        }
    },

    series: [{
        name: 'Target',
        data: [{
            color: Highcharts.getOptions().colors[0],
            radius: '112%',
            innerRadius: '88%',
            y: 80
        }]
    }, {
        name: 'Actual',
        data: [{
            color: Highcharts.getOptions().colors[1],
            radius: '87%',
            innerRadius: '63%',
            y: 65
        }]
    }]
});

// var chart = AmCharts.makeChart("chartdiv", {
//   "type": "serial",
//   "theme": "none",
//   "marginRight": 70,
//   "dataProvider": [{
//     "country": "Target as per Pert",
//     "visits": 35,
//     "color": "#ef476f "
//   }, {
//     "country": "Actual",
//     "visits": 12,
//     "color": "#ff9d3c"
//   }],
//   "valueAxes": [{
//     "integersOnly":true,
//         "position": "left",
//     "minimum":0,
//         "title": "Overall Work %" 
//     }],
//   "startDuration": 1,
//   "graphs": [{
//         "balloonText": "[[category]]: <b>[[value]]</b>",
//         "fillColorsField": "color",
//         "fillAlphas": 1,
//         "lineAlpha": 0.1,
//         "type": "column",
//         "valueField": "visits"
//     }],
//      // "depth3D": 20,  
//      // "angle": 30,
//   "chartCursor": {
//     "categoryBalloonEnabled": false,
//     "cursorAlpha": 0,
//     "zoomable": false
//   },
//   "categoryField": "country",
//   "categoryAxis": {
//     "gridPosition": "start",
//     "labelRotation": 0
//   },
//   "export": {
//     "enabled": true
//   }

// });


</script>

<script type="text/javascript">
	// Data retrieved from https://gs.statcounter.com/browser-market-share#monthly-202201-202201-bar

// Create the chart
Highcharts.chart('chartdiv2', {
    chart: {
        type: 'column',
        height:300
    },
    title: {
        align: 'left',
        text: ''
    },
    subtitle: {
        align: 'left',
        text: ''
    },
    accessibility: {
        announceNewData: {
            enabled: true
        }
    },
    xAxis: {
        type: 'category'
    },
    yAxis: {
        title: {
            text: 'Overall Activities'
        }

    },
    legend: {
        enabled: false
    },
    plotOptions: {
        series: {
            borderWidth: 0,
            dataLabels: {
                enabled: true,
                format: '{point.y:.0f}'
            }
        }
    },

    tooltip: {
        headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
        pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.0f}</b><br/>'
    },

    series: [
        {
            name: 'Activities',
            colorByPoint: true,
            data: [
                {
                    name: 'Not Started',
                    y: 45,
                     color: '#afcbf3'
                  
                },
                {
                    name: 'Ongoing',
                    y: 76,
                     color: '#5f93c3'
                  
                },
                {
                    name: 'Delayed',
                    y: 12,
                     color: '#e39183'
                   
                },
                 {
                    name: 'Completed',
                    y: 34,
                    color: '#85d9bf'
                   
                },
               
            ]
        }
    ],
   
});

</script>

<script>
        $(document).ready(function() {
          
            $(function() {
                $( "#my_date_picker" ).datepicker();
            });
        })
    </script>



</body>

</html>								