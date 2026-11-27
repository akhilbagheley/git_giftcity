<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title><?= $this->lang->line('project_meta_tittle'); ?> | Reports</title>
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
    <link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css"
        media="all" />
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
        width: 100%;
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

    .selectDepartW,
    .selectWorkD {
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

    .selectDepartW,
    .selectWorkD {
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

    .bottomColumnReport table {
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
        top: 28px;
        display: flex;
        width: auto;
        justify-content: space-between;
        right: 0px;
    }

    #table1 th {
        text-align: center;
    }

    #table1 th:first-child,
    #table1 td:first-child {
        width: 4% !important;
    }

    /* #table1 th:nth-of-type(2), #table1 td:nth-of-type(2){
			width:5%!important;
			} */
    /* #table1 th:nth-of-type(3), #table1 td:nth-of-type(3){
			width:15%!important;
			} */
    .spinner {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        padding: 1.1px;
        background: conic-gradient(#0000 10%, #ffffff) content-box;
        -webkit-mask: repeating-conic-gradient(#0000 0deg, #000 1deg 20deg, #0000 21deg 36deg), radial-gradient(farthest-side, #0000 calc(100% - 9px), #000 calc(100% - 9px));
        -webkit-mask-composite: destination-in;
        mask-composite: intersect;
        animation: spinner-d55elj 1s infinite steps(10);
    }

    div#filterLoader {
        position: fixed;
        background-color: rgba(000, 000, 000, 0.4);
        width: 100%;
        height: 100%;
        top: 0px;
        left: 0px;
        right: 0px;
        z-index: 999;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    @keyframes spinner-d55elj {
        to {
            transform: rotate(1turn);
        }
    }

    table#table1 {
        border-collapse: collapse;
    }

    table#table1 td {
        border: 1px solid rgba(0, 0, 0, 0.3);
    }

    table#table1 {
        width: 100%;
    }

    a.page-link.active {
        background: #6a0d0c !important;
        color: white !important;
    }

    .flexItemForPrint {
        position: relative;
        float: right;
        left: 0px;
    }

    .flexItemForPrint span.doFile {
        font-weight: 600;
        font-size: 13px;
        margin-right: 7px;
    }
	/*Responsive start*/
    .topnav,
    #page-topbar {
        position: relative !important;
    }

    body[data-layout=horizontal] .page-content {
        margin-top: 0px !important;
    }

    body[data-layout=horizontal] .navbar-header {
        flex-wrap: wrap !important;
    }

    .topnav {
        top: 0px !important;
    }

    @media only screen and (max-width:100000px) {
        header#page-topbar {
            position: relative !important;
        }
    }
    </style>

<body>
    <div class="main-content">
        <div class="page-content" style="padding: 0px 30px;padding-top: 20px;">
            <div class="reportColumn">
                <div class="topColumnReport">
                    <div class="selectDepartment">
                        <div class="headingDepart">
                            <h4>Report By Project Details</h4>
                            <span id="err_msg" style="color:red;"></span>
                        </div>

                        <div class="departmentAndWork">
                            <div class="selectDepartW">
                                <select name="dpt_id" id="dpt_id" onchange="filter_prolist()">
                                    <option value="">Select Department</option>
                                    <?php if(!empty($departmentList)){ 
											foreach($departmentList as $dataVal){ ?>
                                    <option value="<?php echo $dataVal->agency_id; ?>">
                                        <?php echo $dataVal->agency_name; ?></option>
                                    <?php } } ?>

                                </select>
                                <span id="err_dpt_id"> </span>
                            </div>
                            <div class="selectWorkD">
                                <select name="project_id" id="project_id">
                                    <option value="">Select Project</option>
                                    <?php if(!empty($usersProjectList)){ 
													foreach($usersProjectList as $dataVal){ ?>
                                    <option value="<?php echo $dataVal->project_id; ?>">
                                        <?php echo $dataVal->project_title; ?></option>
                                    <?php } } ?>
                                </select>
                                <span id="err_project_id"> </span>
                            </div>

                            <div class="buttonSubmit1">
                                <button class="btn submitBtn" onclick="ajax_by_dpt_data()">Submit</button>
                            </div>

                        </div>

                        <div class="displayStyle mt-2">
                            <div class="printingOptions">

                                <div class="searchForDepartment">
                                    <!--<input type="text" placeholder="Search"> -->
                                </div>

                                <div class="flexItemForPrint">

                                    <?php	 
												$accessMenu = userPermissionAllMenue();
												if((!empty($accessMenu)) && ($accessMenu->download_report == 1)){ ?>
                                    <span class="doFile">Download</span>
                                    <a href="javascript:void(0)" title="Export Excel" onclick="downloadexcel()"
                                        class="excelIocon"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a>

                                    <a href="javascript:void(0)" title="Export Pdf" onclick="downloadpdf()"
                                        class="pdfIocon"><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a>
                                    <!--<a href="" class="excelIocon"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a>
												<a href="" class="printIocon"><i class="fa fa-print" aria-hidden="true"></i></a>-->
                                    <?php } ?>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- <div class="weeklyReport_review mt-4">
							<table class="mt-5" >
								<php if(isset($html)){ echo $html; }?>
							</table>	
						</div> -->
                <div class="bottomColumnReport mt-3">
                    <table class="w-100 mm" id="table1">
                        <thead>
                            <tr>
                                <th>S No.</th>
                                <th>Project</th>
                                <th>Planned Start Date</th>
                                <th>Planned End Date</th>
                                <th>Actual Start Date</th>
                                <th>Actual End Date</th>
                                <th>Fund Approved (₹ in Lakhs)</th>
                                <th>Fund Released (₹ in Lakhs)</th>
                                <th>Fund Spent (₹ in Lakhs)</th>
                                <th>Fund Available (₹ in Lakhs)</th>
                                <th>Physical Progress as on today (%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>10000 round Tree guard plantation at ganga river</td>
                                <td>20-10-2023</td>
                                <td>20-10-2024</td>
                                <td>30-10-2023</td>
                                <td>-</td>
                                <td>108</td>
                                <td>100</td>
                                <td>20</td>
                                <td>80</td>
                                <td>25</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>



        <?php $this->load->view('common/dashfooter');?>
        <?php $this->load->view('common/dashfoot');?>

        <script src="<?= base_url('assets/public/js/dataTables.min.js') ?>"></script>
        <script src="<?= base_url('assets/public/js/jquery.min.js') ?>"></script>




        <script>
        let table = new DataTable('#table1', {
            // scrollX: true,
            "autoWidth": false,
        });
        </script>


</body>

</html>