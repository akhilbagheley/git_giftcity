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
		<link rel="stylesheet" href="<?= base_url('assets/public/css/dataTables.min.css'); ?>" />
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css" media="all" />
        <?php $this->load->view('common/dashhead'); ?>
		<?php $this->load->view('common/dashheader'); ?>
<style type="text/css">
.bottomColumnReport table {
     border: 1px solid #ddd;
}

.bottomColumnReport thead th {
    font-size: 10px;
    border-right: 1px solid #9a9a9a;
    padding: 5px;
    padding-right: 5px;
    font-weight: 500;
    color: white;
    text-align: center;
}



.bottomColumnReport thead {
    background: #501144;
}
.dataTables_scrollBody::-webkit-scrollbar {
    height: 4px;
}
.bottomColumnReport tbody td {
    padding: 5px 3px;
    font-size: 10px;
    text-align: center;
    border-right: 1px solid #501144;
    width: 100px;
}
.printingOptions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
}

.searchForDepartment input {
    border: 1px solid grey;
    height: 30px;
    border-radius: 4px;
}
.departmentAndWork {
    display: flex;
    justify-content: center;
}
.selectDepartW , .selectWorkD {
    margin: 0px 9px;
}
.selectDepartW select {
    width: 243px;
    height: 30px;
    border-radius: 4px;
    padding-left: 8px;
    padding-right: 8px;
}
.selectWorkD select {
    height: 30px;
    width: 400px;
    border-radius: 4px;
    padding-left: 8px;
    padding-right: 8px;
}
.departmentAndWork {
    display: flex;
    justify-content: center;
}
.selectDepartW , .selectWorkD {
    margin: 0px 9px;
}
.selectDepartW select {
    width: 243px;
    height: 30px;
    border-radius: 4px;
}
.selectWorkD select {
    height: 30px;
    width: 400px;
    border-radius: 4px;
}
.excelIocon {
    color: #00a800;
}
.pdfIocon {
    color: #dc0000;
}
.printIocon {
    color: #606060;
}
.flexItemForPrint a {
    padding: 0px 6px;
    font-size: 17px;
}
.headingDepart {
    text-align: center;
}
.headingDepart h4 {
    font-size: 19px;
    margin-bottom: 14px;
    font-weight: 700;
}
.bottomColumnReport table{
	 width: 2387px;
}

.weeklyReport_review th {
    background: #501144;
    font-size: 10px;
    border-right: 1px solid #9a9a9a;
    padding: 5px;
    padding-right: 5px;
    font-weight: 500;
    color: white;
    text-align: center;
    border-bottom: 1px solid #9a9a9a;
}
.weeklyReport_review td {
    padding: 5px 3px;
    font-size: 10px;
    text-align: center;
      border-right: 1px solid #501144;
}
.weeklyReport_review tr {
    border: 1px solid #501144;
}
.buttonSubmit1 button {
    background: #6a0d0c;
    height: 31px;
    line-height: 16px;
    font-size: 12px;
    padding-top: 7px;
}
.selectDepartment {
    position: relative;
}

.displayStyle {
    position: absolute;
    top: 36px;
    right: 0px;
}
</style>
<body>
	<div class="main-content">
		<div class="page-content" style="padding: 0px 30px;padding-top: 56px;">
			<div class="reportColumn">
                  <div class="topColumnReport">
                    <div class="selectDepartment">
                        <div class="headingDepart">
                            <h4>Reports By Department</h4>
                        </div>
                        <div class="departmentAndWork">
                            <div class="selectDepartW">
                                 <select>
                                 	  <option>Select Department</option>
                                      <option>Department 1</option>
                                      <option>Department 2</option>
                                      <option>Department 3</option>
                                  </select>
                            </div>
                            <div class="selectWorkD">
                                 <select>
                                 	  <option>Select Project</option>
                                      <option>Project 1</option>
                                      <option>Project 2</option>
                                      <option>Project 3</option>
                                  </select>
                            </div>
                            <div class="buttonSubmit1">
                                <button class="btn submitBtn">Save Draft</button>
                                <button class="btn saveBtn">Save</button>
                            </div>
                        </div>
                        <div class="displayStyle">
                            <div class="printingOptions">
                               
                              <!--   <div class="searchForDepartment">
                                     <input type="text" placeholder="Search">
                                </div> -->
                                 <div class="flexItemForPrint">
                                     <a href="" class="excelIocon"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a>
                                     <a href="" class="pdfIocon"><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a>
                                     <a href="" class="printIocon"><i class="fa fa-print" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                      </div>
                  </div>  
                  <div class="bottomColumnReport mt-3">
                        <table class="" id="table1">
                        	<thead>
                        		<tr>
                        			<th>S No.</th>
                        			<th style="text-align: left;">Total No. of Projects</th>
                        			<th>Projects not started</th>
                        			<th>Projects in progress</th>
                        			<th>Projects Completed</th>
                        			<th>Project ID</th>
                        			<th>Project Name</th>
                        			<th>0%</th>
                        			<th>1 to 25%</th>
                        			<th>26 to 50%</th>
                        			<th>51 to 75%</th>
                        			<th>76 to 99%</th>
                        			<th>100% completed</th>
                        			<th>Total Funds Approved(in Lakhs)</th>
                        			<th>Total Funds Released(in Lakhs)</th>
                        			<th>Total Funds Spent(in Lakhs)</th>
                        			<th>% Projects done</th>
                        			<th>Total no. of activities</th>
                        			<th>Total no. of activities in progress</th>
                        			<th>Total no. of activities completed</th>
                        			<th>As on today activities started</th>
                        			<th>Total no. of  activities pertaining to other departments</th>
                        			<th>Total no. of issues</th>
                        			<th>Total no. of issues  pending</th>
                        			<th>Total no. of issues  closed</th>
                        			<th>Total no. of  issues pertaining to other departments</th>
                        			<th>Fund Sanctioned (lakhs)</th>
                        			<th>Fund Released (lakhs)</th>
                        			<th>Fund Spent (lakhs)</th>
                        			<th>% Spent by Fund Released</th>
                        			<th>% Spent by Fund Approved</th>
                        		</tr>
                        	</thead>
                        	<tbody>
                        		<tr>
                        		  <td>1</td>
							      <td style="text-align: left;">UP State Bridge Coorperation </td>
							      <td>12</td>
							      <td>25</td>
							      <td>12</td>
							      <td>12</td>
							      <td>12</td>
							      <td>25</td>
							      <td>12</td>
							      <td>12</td>
							      <td>12</td>
							      <td>25</td>
							      <td>12</td>
							      <td>12</td>
							      <td>12</td>
							      <td>25</td>
							      <td>12</td>
							      <td>12</td>
							      <td>12</td>
							      <td>25</td>
							      <td>12</td>
							      <td>12</td>
							      <td>12</td>
							      <td>25</td>
							      <td>12</td>
							      <td>12</td>
							      <td>12</td>
							      <td>25</td>
							      <td>12</td>
							      <td>12</td>
							      <td>12</td>
                        		</tr>
                        	</tbody>
                        </table>	
                        
                   </div> 
                   <div class="weeklyReport_review mt-4">
                         <table class="" id="">
                            <thead>
                                <tr>
                                    <th rowspan="2" style="width: 4%;">S No.</th>
                                    <th rowspan="2" style="width: 17%;text-align: left;">Department Name</th>
                                    <th rowspan="2" style="width: 9%;">Source of Funding </th>
                                    <th rowspan="2" style="width: 5%;">Total No. of Projects</th>
                                    <th rowspan="2" style="    width: 7%;">Approved amount of project</th>
                                    <th rowspan="2">Available Amount</th>
                                    <th rowspan="2">Expended Amount</th>
                                    <th colspan="2" rowspan="1" style="width: 19%;text-align: center;border-bottom: 1px solid grey;">Physical Progress as on Date<br>(26-June-2023)(in %)</th>
                                    <th colspan="6" rowspan="1" style="text-align: center;border-bottom: 1px solid grey;">Progress as on (26-June-2023)</th>
                                </tr>
                                 <tr>
                                    <th>No. of Projects lagging behind</th>
                                    <th>Total No. of activities planned</th>
                                    <th style="width: 10%;">Target Activities which should have been started </th>
                                    <th style="width: 12%;">Actual Activities which are actually in progress or completed </th>
                                    <th style="width: 13%;">Target Monthly Milestone which should have been completed</th>
                                    <th>Actual Milestones Completed</th>
                               </tr>
                            </thead>
                            <tbody>
                                <tr>
                                   <td>1</td>
                                   <td style="text-align: left;">U.P State Bridge Corperation </td>
                                   <td>Khumbh Mela </td>
                                   <td>21</td>
                                    <td>45091</td>
                                    <td>45091</td>
                                    <td>45091</td>
                                    <td>34%</td>
                                    <td>12%</td>
                                    <td>1</td>
                                    <td>133</td>
                                    <td>244</td>
                                    <td>121</td>

                               </tr>
                            </tbody>
                              
                               
                         </table>
                   </div>
                  
            </div>
		</div>
	</div>



	 <?php $this->load->view('common/dashfooter');?>
                        <?php $this->load->view('common/dashfoot');?>	
	
 <script src="<?= base_url('assets/public/js/dataTables.min.js') ?>"></script>
  <script src="<?= base_url('assets/public/js/jquery.min.js') ?>"></script>


<script type="text/javascript">
    let table = new DataTable('#table1' , {
         scrollX: true,
         "autoWidth": false
    }); 

   
    
</script>

</body>

</html>								