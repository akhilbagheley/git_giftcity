<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <?php $this->load->view('common/dashhead'); ?>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/public/css/owl.carousel.min.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/owl.theme.default.min.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/jquery.fancybox.min.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/style-new.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/jquery-ui.css'); ?>" />
    <link rel="stylesheet" href="<?=base_url('assets/public/css/dashboard-new.css');?>">

    <?php $this->load->view('common/dashheader'); ?>

</head>
<body>
    <div class="main-content">
        <div class="page-content pt-3">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="projectline" style="position: relative;">
                            <div class="page-title-box d-flex align-items-center justify-content-between">
                                <h4 class="mb-0 font-size-18">Dashboard</h4>
                            </div>
                            <hr class="Projecthr">
                        </div>
                    </div>
                </div>
                <div class="row">
                   <div class="col-12">
                    <div class="card-box-filter">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <select name="department" id="department" class="form-control">
                                            <option value="0" selected>Select Department</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <select name="project" id="project" class="form-control">
                                            <option value="0" selected>Select Project</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <select name="project_type" id="project_type" class="form-control">
                                            <option value="0" selected>Select Project Type</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <select name="physical_progress" id="physical_progress" class="form-control">
                                            <option value="0" selected>Select Physical Progress ​</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <select name="financial_progress" id="financial_progress" class="form-control">
                                            <option value="0" selected>Select Financial Progress​</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="w-100"></div>
                                <div class="col">
                                    <div class="form-group mb-0">
                                        <select name="group_project" id="group_project" class="form-control">
                                            <option value="0" selected>Select Group Project​</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group mb-0">
                                        <input type="text" class="form-control" id="start_date" placeholder="Select From Date">
                                        <i class="fa fa-calendar-alt"></i>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group mb-0 ">
                                        <input type="text" class="form-control" id="end_date" placeholder="Select To Date">
                                        <i class="fa fa-calendar-alt"></i>
                                    </div>
                                </div>
                                <div class="col">
                                    <button type="button" class="btn btn-custom px-4 w-100">Search</button>
                                </div>
                                <div class="col"></div>
                            </div>
                        </div>
                    </div>
                   </div>
                </div>
                <div class="row mt-4">
                    <div class="col-lg-8">
                        <div class="card-box mb-4">
                            <div class="card-box-header">
                                <h4 class="text-uppercase">Basic Details</h4>
                            </div>
                            <div class="card-box-content">
                                <div class="row">
                                    <div class="col">
                                        <div class="card border">
                                            <div class="card-body">
                                                <span>Total <br>Departments </span>
                                                <h6>6</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="card border">
                                            <div class="card-body">
                                                <span>Total Executing <br>Departments </span>
                                                <h6>74</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="card border">
                                            <div class="card-body">
                                                <span>Total <br>Projects </span>
                                                <h6>6</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="card border">
                                            <div class="card-body">
                                                <span>Total <br>Critical Projects </span>
                                                <h6>53</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card-box mb-4">
                            <div class="card-box-header">
                                <h4 class="text-uppercase">Funding Agencies</h4>
                            </div>
                            <div class="card-box-content">
                                <div class="row">
                                    <div class="col">
                                        <div class="card border">
                                            <div class="card-body">
                                                <span>Simhasth </span>
                                                <h6>6</h6>
                                                <h5>200 Cr.</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="card border">
                                            <div class="card-body">
                                                <span>Department </span>
                                                <h6>74</h6>
                                                <h5>150 Cr.</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="card border">
                                            <div class="card-body">
                                                <span>PPP </span>
                                                <h6>6</h6>
                                                <h5>100 Cr.</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-7">
                        <div class="card-box mb-4">
                            <div class="card-box-header">
                                <h4 class="text-uppercase">Project Approvals</h4>
                            </div>
                            <div class="card-box-content">
                                <div class="row">
                                    <div class="col">
                                        <div class="card border ">
                                            <div class="card-body pt-2 px-2 pb-2">
                                                <span>CS Committee Approval</span>
                                                <div class="row">
                                                    <div class="col pr-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Completed</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                            <h5>100 Cr.</h5>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Pending</span>
                                                            <h6 class="font-size-18 mb-1">13</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col pl-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-warning text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Not Required</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="card border ">
                                            <div class="card-body pt-2 px-2 pb-2">
                                                <span>Mantri Parishad Samiti Approval</span>
                                                <div class="row">
                                                    <div class="col pr-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Completed</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                            <h5>100 Cr.</h5>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Pending</span>
                                                            <h6 class="font-size-18 mb-1">13</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col pl-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-warning text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Not Required</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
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
                    <div class="col-lg-5">
                        <div class="card-box mb-4">
                            <div class="card-box-header">
                                <h4 class="text-uppercase">Detailed Project Report (DPR)</h4>
                            </div>
                            <div class="card-box-content">
                                <div class="row">
                                    <div class="col">
                                        <div class="card border">
                                            <div class="card-body pt-2 px-2 pb-2">
                                                <span>Detailed Project Report (DPR)</span>
                                                <div class="row">
                                                    <div class="col pr-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-pink text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Under Preparation</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col pr-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Prepared</span>
                                                            <h6 class="font-size-18 mb-1">13</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-warning text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Tendor without DPR</span>
                                                            <h6 class="font-size-18 mb-1">13</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col pl-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-primary text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">DPR Not Required</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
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
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card-box mb-4">
                            <div class="card-box-header">
                                <h4 class="text-uppercase">Land Acquisition Details</h4>
                            </div>
                            <div class="card-box-content">
                                <div class="row">
                                    <div class="col-lg-2">
                                        <div class="card border h-100">
                                            <div class="card-body pt-2 px-2 pb-2">
                                                <span>Land Acquisition Required</span>
                                                <div class="row h-75" >
                                                    <div class="col pr-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Yes</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">No</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="card border">
                                            <div class="card-body pt-2 px-2 pb-2">
                                                <span>Land Acquisition Status</span>
                                                <div class="row">
                                                    <div class="col pr-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Started</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-warning text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">To Be Started</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col pl-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Pending for Approval</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="card border h-100">
                                            <div class="card-body pt-2 px-2 pb-2">
                                                <span>Land Acquisition Type</span>
                                                <div class="row h-75">
                                                    <div class="col pr-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Public</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-warning text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Private</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col pl-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-info text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Both</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="card border">
                                            <div class="card-body pt-2 px-2 pb-2">
                                                <span>Total Land Acquisition Area/Amount</span>
                                                <div class="row">
                                                    <div class="col pr-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Area <br> (in Acres)</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-warning text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Amount</span>
                                                            <h6 class="font-size-18 mb-1">100 Cr.</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col pl-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-info text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Compensation <br>Amount</span>
                                                            <h6 class="font-size-18 mb-1">50 Cr.</h6>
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
                </div>
                <div class="row">
                    <div class="col-lg-7">
                        <div class="card-box mb-4">
                            <div class="card-box-header">
                                <h4 class="text-uppercase">Technical/Administrative Approval</h4>
                            </div>
                            <div class="card-box-content">
                                <div class="row">
                                    <div class="col">
                                        <div class="card border">
                                            <div class="card-body pt-2 px-2 pb-2">
                                                <span>Technical Sanction</span>
                                                <div class="row " >
                                                    <div class="col pr-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Completed</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                            <h5>100 Cr.</h5>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Pending</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col pl-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-warning text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">No Required</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="card border">
                                            <div class="card-body pt-2 px-2 pb-2">
                                                <span>Administrative Sanction </span>
                                                <div class="row " >
                                                    <div class="col pr-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Completed</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                            <h5>100 Cr.</h5>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Pending</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col pl-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-warning text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">No Required</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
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
                    <div class="col-lg-5">
                        <div class="card-box mb-4">
                            <div class="card-box-header">
                                <h4 class="text-uppercase">Tender Details</h4>
                            </div>
                            <div class="card-box-content">
                                <div class="row">
                                    <div class="col">
                                        <div class="card border">
                                            <div class="card-body pt-2 px-2 pb-2">
                                                <span>Tender Status</span>
                                                <div class="row" >
                                                    <div class="col pr-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Total Tenders</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Tender Pending</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 pl-0">
                                        <div class="card border">
                                            <div class="card-body pt-2 px-2 pb-2">
                                                <span>Total Tender Successful </span>
                                                <div class="row " >
                                                    <div class="col pr-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Yes</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">No</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col pl-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-info text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">In Progress</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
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
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card-box mb-4">
                            <div class="card-box-header">
                                <h4 class="text-uppercase">Tender Inside Information and Call Details</h4>
                            </div>
                            <div class="card-box-content">
                                <table id="project_dashboard" class="datatable table table-striped table-bordered">
                                    <thead>
                                        <tr class="text-center">
                                            <th>S.No.</th>
                                            <th>Department Name</th>
                                            <th>Project Name</th>
                                            <th>Published Date</th>
                                            <th>Techical Evaluation</th>
                                            <th>Financial Evaluation</th>
                                            <th>Financial Sanction</th>
                                            <th>Tender Calls</th>
                                            <th width="7%">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="text-center">
                                            <td>1</td>
                                            <td>Agency 1</td>
                                            <td>Project 1</td>
                                            <td>02-02-2025</td>
                                            <td>Yes</td>
                                            <td>Yes</td>
                                            <td>Yes</td>
                                            <td><a href="">3</a></td>
                                            <td><span class="badge badge-soft-warning p-1 px-2">In-Progress</span></td>
                                        </tr>
                                        <tr class="text-center">
                                            <td>2</td>
                                            <td>Agency 2</td>
                                            <td>Project 2</td>
                                            <td>02-02-2025</td>
                                            <td>Yes</td>
                                            <td>Yes</td>
                                            <td>Yes</td>
                                            <td><a href="">4</a></td>
                                            <td><span class="badge badge-soft-success p-1 px-2">Succesful on 17-02-2025</span></td>
                                        </tr>
                                        <tr class="text-center">
                                            <td>3</td>
                                            <td>Agency 3</td>
                                            <td>Project 3</td>
                                            <td>02-02-2025</td>
                                            <td>Yes</td>
                                            <td>Yes</td>
                                            <td>Yes</td>
                                            <td><a href="">3</a></td>
                                            <td><span class="badge badge-soft-danger p-1 px-2">Failed</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card-box mb-4">
                            <div class="card-box-header">
                                <h4 class="text-uppercase">Work Process</h4>
                            </div>
                            <div class="card-box-content">
                                <div class="row">
                                    <div class="col">
                                        <div class="card border ">
                                            <div class="card-body pt-2 px-2 pb-2">
                                                <span>Vender On Boarded</span>
                                                <div class="row">
                                                    <div class="col pr-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Yes</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">No</span>
                                                            <h6 class="font-size-18 mb-1">13</h6>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="card border ">
                                            <div class="card-body pt-2 px-2 pb-2">
                                                <span>LOI Issued</span>
                                                <div class="row">
                                                    <div class="col pr-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Yes</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Awaiting</span>
                                                            <h6 class="font-size-18 mb-1">13</h6>
                                                        </div>
                                                    </div>
                                                   
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="card border ">
                                            <div class="card-body pt-2 px-2 pb-2">
                                                <span>Agreement Signed</span>
                                                <div class="row">
                                                    <div class="col pr-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Yes</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Awaiting</span>
                                                            <h6 class="font-size-18 mb-1">13</h6>
                                                        </div>
                                                    </div>
                                                   
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="card border h-100">
                                            <div class="card-body">
                                                <span>Agreement <br>Amount (In Cr.​)</span>
                                                <h5>100 Cr.</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="card border ">
                                            <div class="card-body pt-2 px-2 pb-2">
                                                <span>Work Order Issued</span>
                                                <div class="row">
                                                    <div class="col pr-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Yes</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Awaiting</span>
                                                            <h6 class="font-size-18 mb-1">13</h6>
                                                        </div>
                                                    </div>
                                                   
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="card border ">
                                            <div class="card-body pt-2 px-2 pb-2">
                                                <span>Implementation</span>
                                                <div class="row">
                                                    <div class="col pr-0">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Yes</span>
                                                            <h6 class="font-size-18 mb-1">14</h6>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100">
                                                            <span class="text-dark font-size-14 mb-1">Awaiting</span>
                                                            <h6 class="font-size-18 mb-1">13</h6>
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
                    
                </div>
            </div>
        </div>
    </div>
    <?php $this->load->view('common/dashfoot'); ?>
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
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
    <script>
        
        function getDefaultDataTableConfig() {
            return {
                paging: true,
                pagingType: "simple_numbers",
                searching: false,
                ordering: true,
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50],
                order: [
                    [0, 'asc']
                ]
            };
        }

        $(document).ready(function() {
            $('#start_date, #end_date').datepicker({
                startDate: new Date()
            });
            $('#project_dashboard').DataTable($.extend(true, {}, getDefaultDataTableConfig(), {}));
        });
    </script>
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
            
        }

    </script>
</body>
</html>