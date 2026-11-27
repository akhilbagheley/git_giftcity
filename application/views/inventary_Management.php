<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="" name="description" />
    <meta content="pwc" name="author" />
    <!-- App favicon -->
    <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/theme1.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/dashboard_new.css'); ?>" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/css/select2.min.css" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>
    <?php $this->load->view('common/dashheader'); ?>
    <style>
        /*inventary management css code*/
.inventaryManagement
 .filter {
    background: #fff;
    box-shadow: 0px 0px 2px 1px #f2f2f2;
    margin-top: 29px;
    padding: 18px 5px 2px;
    border-radius: 4px;
    margin-bottom: 11px;
}

.inventaryManagement .filter select.form-control {
    padding: 7px 7px;
    height: auto;
    font-size: 12px;
    font-weight: 500;
}

.inventaryManagement button.btn.btn-primary.searchBtn {
    padding: 8px 37px;
    width: 100%;
}

.inventaryManagement input[type="date"] {
    text-transform: uppercase;
    font-weight: 500;
}

.inventaryManagement .sectionBox {
    margin: 0px -7px;
}

.inventaryManagement .sectionBox .bg {
    background: #fbcaac;
    text-align: center;
    padding: 9px 0px;
    border-radius: 4px;
    box-shadow: 0px 0px 1px 1px #f2f2f2;
}

.inventaryManagement .sectionBox .bg p {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 2px;
}

.inventaryManagement .sectionBox .bg h2 {
    font-size: 12px;
    font-weight: 500;
}

.inventaryManagement .sectionBox .col {
    padding: 0px 7px;
}

.inventaryManagement .sectionItem {
    margin: 10px -8px 0px;
    color: #fff;
}

.inventaryManagement .sectionItem .bg {
    border-radius: 4px;
    box-shadow: 0px 0px 2px 2px #f2f2f2;
}

.inventaryManagement .sectionItem .col-md-3 {
    padding: 0px 7px;
}

.inventaryManagement .sectionItem .header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: #fff;
}

.inventaryManagement .sectionItem .header h5 {
    font-size: 13px;
    color: #fff;
    margin-bottom: 1px;
}

.inventaryManagement .sectionItem .header p {
    margin: 0px 0px 0px;
    font-size: 12px;
    font-weight: 400;
    color: #fff;
}

.inventaryManagement .sectionItem .bg .header {
    background: #6a0d0c;
    padding: 14px 11px;
    text-align: right;
    border-radius: 4px 4px 0px 0px;
}

.inventaryManagement .sectionItem  .body {
    background: #fff;
}

.inventaryManagement .sectionItem  .body ul {
    list-style: none;
    padding: 13px 13px;
}

.inventaryManagement .sectionItem .body ul li {
    display: flex;
    align-items: baseline;
    margin-bottom: 13px;
}

.inventaryManagement .sectionItem .body ul li .text {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    width: calc(100% - 14px);
}

.inventaryManagement .sectionItem .body ul li .text h4 {
    font-size: 13px;
    color: #000;
}

.inventaryManagement .sectionItem .body ul li .text p {
    font-size: 12px;
    margin-bottom: 0px;
    color: #000;
}

.inventaryManagement .sectionItem .body ul li .text .numb {
    background: #6a0d0c;
    color: #fff;
    font-weight: 600;
    padding: 5px 7px;
    border-radius: 4px;
    margin-left: 11px;
}

.inventaryManagement .sectionItem .body ul li .text div {
    padding: 0px 8px;
}

.inventaryManagement .sectionItem .body ul li .num {
    font-size: 17px;
    font-weight: 600;
    padding: 0px 6px 0px 0px;
    width: 34px;
    color: #000;
}

.inventaryManagement ul.nav-tabs {
    display: flex;
    justify-content: end;
    margin: 0px -12px 0px;
    width: 100%;
}

.inventaryManagement.container-fluid {
    padding-top: 9px;
}

.inventaryManagement ul.nav-tabs .nav-link.active {
    background: #6a0d0c;
    color: #fff!important;
    border: none;
}

.inventaryManagement ul.nav-tabs .nav-link {
    font-size: 11px;
    background: #fff;
}

.inventaryManagement .reports  .filter {
    margin-top: 0px;
    justify-content: space-between;
}

.inventaryManagement .reports .filter ul {
    display: flex;
    list-style: none;
    margin: 7px 0px;
}

.inventaryManagement .reports .table thead {
    background: #6a0d0c;
    color: #fff;
    font-size: 11px;
    font-weight: 600;
}

.inventaryManagement .reports .table table {
    width: 100%;
    border: #fff solid 1px!important;
}
.inventaryManagement .reports .table thead th {
    padding: 11px 8px!important;
    border: #fff solid 1px;
}
.inventaryManagement .reports .table tbody td {
    font-size: 11px;
    background: #fff;
    padding: 8px 11px!important;
}
body[data-layout=horizontal] .page-content {
    padding-top: 0px !important;
}
.inventaryManagement .sectionItem .bg .header .img img {
    filter: invert(1);
    width: 30px;
}
.inventaryManagement .reports .filter ul li {
    font-size: 14px;
    font-weight: 600;
    margin-right: 4px;
}
/*end css code*/
    </style>
</head>

    <body>
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid p-0">
                         <!--tansInventary-->
            <div class="inventaryManagement container-fluid">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Dashboard</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="contact-tab" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">Reports</a>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                    <div class="row filter">
                        <div class="col-md-2">
                            <div class="form-group">
                                <select class="form-control">
                                    <option>Select From Department</option>
                                    <?php foreach($agencies as $agency){ ?>
                                        <option value="<?php echo $agency->agency_id; ?>"><?php echo $agency->agency_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select class="form-control">
                                        <option>Select From Office</option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select class="form-control">
                                        <option>Select To Department</option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select class="form-control">
                                        <option>Select To Office</option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select class="form-control">
                                        <option>Select Main Item</option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select class="form-control">
                                        <option>Select Sub Item </option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select class="form-control">
                                        <option>Select Type  </option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="date" class="form-control" >
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="date" class="form-control" >
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary searchBtn">Search</button>
                            </div>
                        </div>
                        <div class="sectionBox">
                            <div class="row">
                                <div class="col">
                                    <div class="bg">
                                        <p>3</p>
                                        <h2>Total Departments</h2>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="bg">
                                        <p>4</p>
                                        <h2>Total Offices</h2>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="bg">
                                        <p>13</p>
                                        <h2>Total Main Items</h2>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="bg">
                                        <p>56</p>
                                        <h2>Total Sub Items</h2>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="bg">
                                        <p>313</p>
                                        <h2>Used</h2>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="bg">
                                        <p>313</p>
                                        <h2>Received</h2>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="bg">
                                        <p>325</p>
                                        <h2>Transferred</h2>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="bg">
                                        <p>325</p>
                                        <h2>Available</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="sectionItem">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="bg">
                                        <div class="header">
                                            <div class="img">
                                                <img src="<?= base_url('assets/images/Picture3.png'); ?>" alt=""/>
                                            </div>
                                            <div>
                                                <h5>Received Items</h5>
                                                <p>Top 5 Departments </p>
                                            </div>
                                        </div>
                                        <div class="body">
                                            <ul>
                                                <li>
                                                    <div class="num">
                                                        1st
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        2nd
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        3rd
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        4th
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        5th
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="bg">
                                        <div class="header">
                                            <div class="img">
                                                <img src="<?= base_url('assets/images/Picture3.png'); ?>" alt=""/>
                                            </div>
                                            <div>
                                                <h5>Used Items                                                </h5>
                                                <p>Top 5 Departments </p>
                                            </div>
                                        </div>
                                        <div class="body">
                                            <ul>
                                                <li>
                                                    <div class="num">
                                                        1st
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        2nd
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        3rd
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        4th
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        5th
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="bg">
                                        <div class="header">
                                            <div class="img">
                                                <img src="<?= base_url('assets/images/Picture3.png'); ?>" alt=""/>
                                            </div>
                                            <div>
                                                <h5>Available Items
                                                </h5>
                                                <p>Top 5 Departments </p>
                                            </div>
                                        </div>
                                        <div class="body">
                                            <ul>
                                                <li>
                                                    <div class="num">
                                                        1st
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        2nd
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        3rd
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        4th
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        5th
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="bg">
                                        <div class="header">
                                            <div class="img">
                                                <img src="<?= base_url('assets/images/Picture3.png'); ?>" alt=""/>
                                            </div>
                                            <div>
                                                <h5>Transferred Items
                                                </h5>
                                                <p>Top 5 Departments </p>
                                            </div>
                                        </div>
                                        <div class="body">
                                            <ul>
                                                <li>
                                                    <div class="num">
                                                        1st
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        2nd
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        3rd
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        4th
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        5th
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">...</div>
                    <div class="tab-pane fade reports" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                        <div class="row filter">
                            <div class="col-md-2">
                                <div class="form-group search">
                                    <input type="text" class="form-control" placeholder="Search">
                                </div>
                            </div>
                            <div>
                                <ul>
                                    <li>Export</li>
                                    <li><img src="<?= base_url('assets/images/pdf.jpg'); ?>" style="width:17px;" alt=""></li>
                                    <li><img src="<?= base_url('assets/images/doc.png'); ?>" alt=""></li>
                                </ul>
                            </div>
                        </div>
                        <div class="table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>
                                        Sr. No.
                                        </th>
                                        <th>Department</th>
                                        <th>Office Name</th>
                                        <th>Main Item</th>
                                        <th>Sub Items
                                        </th>
                                        <th>Transaction Date
                                        </th>
                                        <th>Units
                                        </th>
                                        <th>Carry Balance
                                        </th>
                                        <th>Received</th>
                                        <th>Used</th>
                                        <th>Transferred</th>
                                        <th>Available Quantity
                                        </th>
                                        <th>Contact Number
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>MPPHED </td>
                                            <td>Store Ujjain </td>
                                            <td>Pipe Lines </td>
                                            <td>50 MM Pipes </td>
                                            <td>DD/MM/YY</td>
                                            <td>Meters</td>
                                            <td>50</td>
                                            <td>12</td>
                                            <td>40</td>
                                            <td>10</td>
                                            <td>12</td>
                                            <td>Mr. Mulayam <br> 9909909909 </td>
                                        </tr>
                                        
                                        <tr>
                                            <td>2</td>
                                            <td>MPPHED </td>
                                            <td>Store Indore </td>
                                            <td>Handpumps</td>
                                            <td>Heads</td>
                                            <td>DD/MM/YY</td>
                                            <td>Numbers </td>
                                            <td>45</td>
                                            <td>34</td>
                                            <td>40</td>
                                            <td>10</td>
                                            <td>12</td>
                                            <td>Mr. Mulayam <br> 9909909909 </td>
                                        </tr>
                                       
                                        <tr>
                                            <td>3</td>
                                            <td>MPPHED </td>
                                            <td>Store Bhopal </td>
                                            <td>Toilets </td>
                                            <td>Modular </td>
                                            <td>DD/MM/YY</td>
                                            <td>Meters</td>
                                            <td>32</td>
                                            <td>56</td>
                                            <td>40</td>
                                            <td>10</td>
                                            <td>12</td>
                                            <td>Mr. Mulayam <br> 9909909909 </td>
                                        </tr>
                                        
                                        <tr>
                                            <td>4</td>
                                            <td>PWD </td>
                                            <td>Store Ujjain </td>
                                            <td>Gravels</td>
                                            <td>50 MM Pipes </td>
                                            <td>DD/MM/YY</td>
                                            <td>Numbers </td>
                                            <td>123</td>
                                            <td>45</td>
                                            <td>40</td>
                                            <td>10</td>
                                            <td>12</td>
                                            <td>Mr. Mulayam <br> 9909909909 </td>
                                        </tr>
                                        
                                        <tr>
                                            <td>5</td>
                                            <td>PWD </td>
                                            <td>Store Indore </td>
                                            <td>Drainage Pipes </td>
                                            <td>Heads</td>
                                            <td>DD/MM/YY</td>
                                            <td>Meters</td>
                                            <td>12</td>
                                            <td>67</td>
                                            <td>40</td>
                                            <td>10</td>
                                            <td>12</td>
                                            <td>Mr. Mulayam <br> 9909909909 </td>
                                        </tr>
                                        
                                        <tr>
                                            <td>6</td>
                                            <td>PWD </td>
                                            <td>Store Bhopal </td>
                                            <td>Sewage Pipes </td>
                                            <td>Modular </td>
                                            <td>DD/MM/YY</td>
                                            <td>Numbers </td>
                                            <td>453</td>
                                            <td>78</td>
                                            <td>40</td>
                                            <td>10</td>
                                            <td>12</td>
                                            <td>Mr. Mulayam <br> 9909909909 </td>
                                        </tr>
                                        
                                        <tr>
                                            <td>7</td>
                                            <td>Jal Nigam </td>
                                            <td>Store Ujjain </td>
                                            <td>HDPE Tanks</td>
                                            <td>50 MM Pipes </td>
                                            <td>DD/MM/YY</td>
                                            <td>Meters</td>
                                            <td>23</td>
                                            <td>89</td>
                                            <td>40</td>
                                            <td>10</td>
                                            <td>12</td>
                                            <td>Mr. Mulayam <br> 9909909909 </td>
                                        </tr>
                                        
                                        <tr>
                                            <td>8</td>
                                            <td>Jal Nigam </td>
                                            <td>Store Indore </td>
                                            <td>Pipelines </td>
                                            <td>Heads</td>
                                            <td>DD/MM/YY</td>
                                            <td>Numbers </td>
                                            <td>53</td>
                                            <td>98</td>
                                            <td>40</td>
                                            <td>10</td>
                                            <td>12</td>
                                            <td>Mr. Mulayam <br> 9909909909 </td>
                                        </tr>
                                        
                                        <tr>
                                            <td>9</td>
                                            <td>Jal Nigam </td>
                                            <td>Store Bhopal </td>
                                            <td>Sewage Pipes </td>
                                            <td>Modular </td>
                                            <td>DD/MM/YY</td>
                                            <td>Meters</td>
                                            <td>13</td>
                                            <td>76</td>
                                            <td>40</td>
                                            <td>10</td>
                                            <td>12</td>
                                            <td>Mr. Mulayam <br> 9909909909 </td>
                                        </tr>
                                        
                                        <tr>
                                            <td>10</td>
                                            <td>WRD </td>
                                            <td>Store Ujjain </td>
                                            <td>HDPE Tanks</td>
                                            <td>Heads</td>
                                            <td>DD/MM/YY</td>
                                            <td>Numbers </td>
                                            <td>23</td>
                                            <td>65</td>
                                            <td>40</td>
                                            <td>10</td>
                                            <td>12</td>
                                            <td>Mr. Mulayam <br> 9909909909 </td>
                                        </tr>
                                        
                                        <tr>
                                            <td>11</td>
                                            <td>WRD </td>
                                            <td>Store Indore </td>
                                            <td>Pipelines </td>
                                            <td>Modular </td>
                                            <td>DD/MM/YY</td>
                                            <td>Meters</td>
                                            <td>65</td>
                                            <td>43</td>
                                            <td>40</td>
                                            <td>10</td>
                                            <td>12</td>
                                            <td>Mr. Mulayam <br> 9909909909 </td>
                                        </tr>
                                        
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!--emd-->
                </div>
            </div>
        </div>
        <script src="<?= base_url('assets/public/js/jquery.min.js'); ?>"></script>
        <script src="<?= base_url('assets/public/js/bootstrap.bundle.min.js'); ?>"></script>
    <body>


</html>