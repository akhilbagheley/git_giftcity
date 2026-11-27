<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title><?= $this->lang->line('project_meta_tittle'); ?> Reports </title>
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

    .flexItemForPrint {
        position: relative;
        float: right;
        left: 0px;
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

    #table1 th:nth-of-type(2),
    #table1 td:nth-of-type(2) {
        width: 5% !important;
    }

    #table1 th:nth-of-type(3),
    #table1 td:nth-of-type(3) {
        width: 15% !important;
    }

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

    a.page-link.active {
        background: #6a0d0c !important;
        color: white !important;
    }

    /* td.fielsData span {
    border-bottom: #501144 solid 1px;
    display: block;
    padding: 0px 0px 3px;
} */
    .viewdatadoc {
        text-align: left;
        font-size: 13px;
        padding: 0px 5px 0px;
        overflow-y: auto;
        height: 19px;
    }

    table.insideBorder tr td {
        border-bottom: #501144 solid 1px;
    }

    table.insideBorder tr:last-child td {
        border-bottom: none !important;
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
                            <h4>Reports By Third Party</h4>
                            <span id="err_msg" style="color:red;"></span>
                        </div>

                        <div class="departmentAndWork">
                            <div class="selectDepartW">
                                <select name="" id="" onchange="()">
                                    <option value="">Select Department</option>
                                    <option value="107">Airport Authority of India</option>
                                    <option value="112">Construction Department</option>
                                    <option value="111">Department of Ayurvedic and Unani</option>
                                    <option value="110">Health department</option>
                                    <option value="102">PDA</option>
                                    <option value="34">Prayagraj Mela Authority</option>
                                    <option value="105">Prayagraj Nagar Nigam</option>
                                    <option value="100">Prayagraj PWD</option>
                                    <option value="104">Tourism Department</option>
                                    <option value="108">UP Bridges Dept</option>
                                    <option value="106">UP Jal Nigam</option>
                                    <option value="103">UP PCL</option>
                                    <option value="109">Uttar Pradesh State Road Transport Corporation</option>
                                </select>
                                <span id="err_dpt_id"> </span>
                            </div>
                            <div class="selectWorkD">
                                <select name="" id="">
                                    <option value="">Select Project</option>Construction of runway &amp; other ancillary
                                    buildings<option value="90">Construction of runway &amp; other ancillary buildings
                                    </option>Scheduling of additional shuttle services from Airport<option value="89">
                                        Scheduling of additional shuttle services from Airport</option>
                                </select>
                                <span id="err_project_id"> </span>
                            </div>
                            <div class="buttonSubmit1">
                                <button class="btn submitBtn" onclick="">Submit</button>
                            </div>
                        </div>
                        <div class="displayStyle mt-5">
                            <div class="printingOptions">

                                <div class="searchForDepartment">
                                    <input type="text" placeholder="Search">
                                </div>

                                <div class="flexItemForPrint">
                                    <span class="doFile">Download</span>
                                    <a href="" class="excelIocon"><i class="fa fa-file-excel-o"
                                            aria-hidden="true"></i></a>
                                    <a href="" class="pdfIocon"><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a>
                                    <a href="" class="printIocon"><i class="fa fa-print" aria-hidden="true"></i></a>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="weeklyReport_review mt-4">
                    <table class="mt-5" id="" style="width:100%!important;">
                        <thead>
                            <tr>
                                <th rowspan="2" style="width:4%;">S No.</th>
                                <th rowspan="2" style="width:7%;">Inspection Authority</th>
                                <th rowspan="2" style="width:11%;">Project Name</th>
                                <th rowspan="2" style="width:7%;">TPI Conducted Premises</th>
                                <th rowspan="2" style="width:6%;">Date of Inspection</th>
                                <th rowspan="2" style="width:6%;">Supervisor's Name</th>
                                <th rowspan="2" style="width:7%;">Supervisor Contact No.</th>
                                <th rowspan="2" style="width: 8%;">Inspection Status</th>
                                <th colspan="2" rowspan="1">TPI Comments</th>
                            </tr>
                            <tr>
                                <th style="width:35%;text-align:left;">Observations</th>
                                <th style="width:8%;">Document</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td style="">Unit Charge</td>
                                <td>Construction</td>
                                <td>Construction of Unit Allahabad</td>
                                <td>16-10-2018</td>
                                <td>M K Gupta</td>
                                <td>894464672</td>
                                <td>In Process</td>

                                <td colspan="2" rowspan="1" style="padding:0px;">
                                    <table style="width:100%;" class="insideBorder">
                                        <tr style="border:none;">
                                            <td class="fielsData" style="width:81.4%; text-align:left;">
                                                <span>1 Obseravtion Obseravtion Obseravtion lorem Obseravtion
                                                    Obseravtion Obseravtion lorem Obseravtion Obseravtion Obseravtion
                                                    lorem Obseravtion Obseravtion Obseravtion lorem Obseravtion
                                                    Obseravtion Obseravtion lorem Obseravtion Obseravtion Obseravtion
                                                    lorem Obseravtion Obseravtion Obseravtion lorem Obseravtion
                                                    Obseravtion Obseravtion lorem Obseravtion Obseravtion Obseravtion
                                                    lorem Obseravtion Obseravtion Obseravtion lorem </span>
                                            </td>
                                            <td style="width:35%;border-right:none;">
                                                <div class="viewdatadoc">
                                                    <a href="http://4.224.39.171/kumbh/uploads/tpi_doc/MAP-with-client-logos-01-2png11.png"
                                                        title="MAP-with-client-logos-01-2png11.png" style="color: green"
                                                        class="downTpi1" download="" target="_blank">
                                                        <i class="fa fa-file-image-o" aria-hidden="true"></i>
                                                    </a>
                                                    <a href="http://4.224.39.171/kumbh/uploads/tpi_doc/invoice-Receipt-Testpdf3.pdf"
                                                        title="invoice-Receipt-Testpdf3.pdf" style="color: green"
                                                        class="downTpi1" download="" target="_blank">
                                                        <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                    </a>
                                                    <a href="http://4.224.39.171/kumbh/uploads/tpi_doc/MAP-with-client-logos-01-2png10.png"
                                                        title="MAP-with-client-logos-01-2png10.png" style="color: green"
                                                        class="downTpi1" download="" target="_blank">
                                                        <i class="fa fa-file-image-o" aria-hidden="true"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr style="border:none;">
                                            <td class="fielsData" style="width:81.4%;text-align:left;">
                                                <span>2 Obseravtion Obseravtion Obseravtion Obseravtion lorem
                                                    Obseravtion Obseravtion Obseravtion lorem Obseravtion Obseravtion
                                                    Obseravtion lorem Obseravtion Obseravtion Obseravtion lorem
                                                    Obseravtion Obseravtion Obseravtion lorem Obseravtion Obseravtion
                                                    Obseravtion lorem Obseravtion Obseravtion Obseravtion lorem
                                                    Obseravtion Obseravtion Obseravtion lorem Obseravtion Obseravtion
                                                    Obseravtion lorem </span>
                                            </td>
                                            <td style="width:35%;border-right:none;">
                                                <div class="viewdatadoc">
                                                    <a href="http://4.224.39.171/kumbh/uploads/tpi_doc/MAP-with-client-logos-01-2png11.png"
                                                        title="MAP-with-client-logos-01-2png11.png" style="color: green"
                                                        class="downTpi1" download="" target="_blank">
                                                        <i class="fa fa-file-image-o" aria-hidden="true"></i>
                                                    </a>
                                                    <a href="http://4.224.39.171/kumbh/uploads/tpi_doc/invoice-Receipt-Testpdf3.pdf"
                                                        title="invoice-Receipt-Testpdf3.pdf" style="color: green"
                                                        class="downTpi1" download="" target="_blank">
                                                        <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                    </a>
                                                    <a href="http://4.224.39.171/kumbh/uploads/tpi_doc/MAP-with-client-logos-01-2png10.png"
                                                        title="MAP-with-client-logos-01-2png10.png" style="color: green"
                                                        class="downTpi1" download="" target="_blank">
                                                        <i class="fa fa-file-image-o" aria-hidden="true"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td>1</td>
                                <td style="">Unit Charge</td>
                                <td>Construction</td>
                                <td>Construction of Unit Allahabad</td>
                                <td>16-10-2018</td>
                                <td>M K Gupta</td>
                                <td>894464672</td>
                                <td>In Process</td>

                                <td colspan="2" rowspan="1" style="padding:0px;">
                                    <table style="width:100%;" class="insideBorder">
                                        <tr style="border:none;">
                                            <td class="fielsData" style="width:81.4%; text-align:left;">
                                                <span>3 Obseravtion</span>
                                            </td>
                                            <td style="width:35%;border-right:none;">
                                                <div class="viewdatadoc">
                                                    <a href="http://4.224.39.171/kumbh/uploads/tpi_doc/MAP-with-client-logos-01-2png11.png"
                                                        title="MAP-with-client-logos-01-2png11.png" style="color: green"
                                                        class="downTpi1" download="" target="_blank">
                                                        <i class="fa fa-file-image-o" aria-hidden="true"></i>
                                                    </a>
                                                    <a href="http://4.224.39.171/kumbh/uploads/tpi_doc/invoice-Receipt-Testpdf3.pdf"
                                                        title="invoice-Receipt-Testpdf3.pdf" style="color: green"
                                                        class="downTpi1" download="" target="_blank">
                                                        <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                    </a>
                                                    <a href="http://4.224.39.171/kumbh/uploads/tpi_doc/MAP-with-client-logos-01-2png10.png"
                                                        title="MAP-with-client-logos-01-2png10.png" style="color: green"
                                                        class="downTpi1" download="" target="_blank">
                                                        <i class="fa fa-file-image-o" aria-hidden="true"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr style="border:none;">
                                            <td class="fielsData" style="width:81.4%;text-align:left;">
                                                <span>4 Obseravtion</span>
                                            </td>
                                            <td style="width:35%;border-right:none;">
                                                <div class="viewdatadoc">
                                                    <a href="http://4.224.39.171/kumbh/uploads/tpi_doc/MAP-with-client-logos-01-2png11.png"
                                                        title="MAP-with-client-logos-01-2png11.png" style="color: green"
                                                        class="downTpi1" download="" target="_blank">
                                                        <i class="fa fa-file-image-o" aria-hidden="true"></i>
                                                    </a>
                                                    <a href="http://4.224.39.171/kumbh/uploads/tpi_doc/invoice-Receipt-Testpdf3.pdf"
                                                        title="invoice-Receipt-Testpdf3.pdf" style="color: green"
                                                        class="downTpi1" download="" target="_blank">
                                                        <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                    </a>
                                                    <a href="http://4.224.39.171/kumbh/uploads/tpi_doc/MAP-with-client-logos-01-2png10.png"
                                                        title="MAP-with-client-logos-01-2png10.png" style="color: green"
                                                        class="downTpi1" download="" target="_blank">
                                                        <i class="fa fa-file-image-o" aria-hidden="true"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <nav aria-label="Page navigation example" class="mt-3">
                    <ul class="pagination justify-content-end">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">Previous</a>
                        </li>
                        <li class="page-item"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>



        <?php $this->load->view('common/dashfooter');?>
        <?php $this->load->view('common/dashfoot');?>

        <script src="<?= base_url('assets/public/js/dataTables.min.js') ?>"></script>
        <script src="<?= base_url('assets/public/js/jquery.min.js') ?>"></script>







</body>

</html>