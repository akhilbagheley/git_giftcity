<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>TPQC Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="" name="description" />
    <meta content="pwc" name="author" />
    <!-- App favicon -->
     <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/theme1.css'); ?>" />
    
    <link rel="stylesheet" href="<?= base_url('assets/public/css/dashboard_new.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/tpqc-dashboard.css'); ?>" />
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous"> -->
    
    <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/css/select2.min.css" rel="stylesheet" /> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"/>
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
    
    <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/glightbox.min.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>
    <?php $this->load->view('common/dashheader'); ?>
    <style></style>
</head>
<div class="main-content">
    <div class="page-contents">
        <div class="tpqc-wrapper">
        <div class="container-fluid p-0">
            <div class="page-header-view py-2 mb-3">
                <div class="container-fluid">
                    <div class="page-top-title page-header m-0">
                    <h2>TPQC</h2>
                    <button class="btn btn-filter"><i class="bi bi-funnel-fill"></i> Filter</button>        
                </div>
                </div>
                </div>
            <div class="filter-box">
            <div class="row">
              <div class="col">
                <!-- <div class="form-group">
                    <select class="form-select department_select" id="department" multiple="multiple" aria-label="Default select example">
                        <option value="1">Department1</option>
                        <option value="2">Department2</option>
                        <option value="3">Department3</option>
                        <option value="4">Department4</option>
                          
                    </select>
                </div> -->
                <select class="myMultiSelect" multiple="multiple">
                    <option value="1">Department 1</option>
                    <option value="2">Department 2</option>
                    <option value="3">Department 3</option>
                </select>
              </div>

              <div class="col">
                <select class="myMultiSelect" multiple="multiple">
                    <option value="1">Agency 1</option>
                    <option value="2">Agency 2</option>
                    <option value="3">Agency 3</option>
                </select>
              </div>

              <div class="col">
                <select class="myMultiSelect" multiple="multiple">
                    <option value="1">Project 1</option>
                    <option value="2">Project 2</option>
                    <option value="3">Project 3</option>
                </select>
              </div>

              <div class="col">
                <select class="myMultiSelect" multiple="multiple">
                    <option value="1">Vendor 1</option>
                    <option value="2">Vendor 2</option>
                    <option value="3">Vendor 3</option>
                </select>
              </div>

              <div class="col">
                <select class="myMultiSelect" multiple="multiple">
                    <option value="1">Status 1</option>
                    <option value="2">Status 2</option>
                    <option value="3">Status 3</option>
                </select>
              </div>
                
            </div>
            </div>
            <!-- filter box row end -->
             <!-- kpi-boxes-wrap start -->
            <div class="kpi-boxes-wrap">
            <div class="row">
                <div class="col-lg-2 p-0">
                    <div class="tpqc-end-card">
                        <h2>TPQC End</h2>
                        <div class="kpi-box-card mb-2" style="background: #75b804;">
                         <h3 class="m-0">67455</h3>
                         <p class="m-0">Total Projects Alloted</p>
                        </div>

                        <div class="kpi-box-card mb-2" style="background: #a4e23c;">
                         <h3 class="m-0">67455</h3>
                         <p class="m-0">Insp. Request Raised</p>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                        <div class="kpi-box-card mb-2" style="background: #b5dd73;">
                         <h3 class="m-0">675</h3>
                         <p class="m-0">Inspection Pending</p>
                        </div>
                        <div class="kpi-box-card mb-2" style="background: #b5dd73;">
                         <h3 class="m-0">675</h3>
                         <p class="m-0">Inspection Delayed</p>
                        </div>
                            
                        </div>
                    </div>
                </div>
                <div class="col-lg-9 p-0">
                    <div class="tpqc-end-card">
                    <h2>ATR Onging</h2>
                    <div class="row">
                        <div class="col-lg-3 px-1">
                            <div class="kpi-box-card mb-2 h-150" style="background: #15cc54;">
                            <h3 class="m-0">675</h3>
                            <p class="m-0">Inspection Report Submitted</p>
                            </div>
                            <div class="kpi-box-card mb-2" style="background: #15cc54;">
                            <h3 class="m-0">675</h3>
                            <p class="m-0">From Inspection Date</p>
                            </div>
                            <div class="row">
                                <div class="col-lg-3">
                                  <div class="kpi-box-card mb-2" style="background: #15cc54;">
                                    <h3 class="m-0">675</h3>
                                    <p class="m-0">3 days</p>
                                  </div>  
                                </div>
                                <div class="col-lg-3">
                                  <div class="kpi-box-card mb-2" style="background: #15cc54;">
                                    <h3 class="m-0">675</h3>
                                    <p class="m-0">4-10 days</p>
                                  </div>  
                                </div>
                                <div class="col-lg-3">
                                  <div class="kpi-box-card mb-2" style="background: #15cc54;">
                                    <h3 class="m-0">675</h3>
                                    <p class="m-0">11-30 days</p>
                                  </div>  
                                </div>
                                <div class="col-lg-3">
                                  <div class="kpi-box-card mb-2" style="background: #15cc54;">
                                    <h3 class="m-0">675</h3>
                                    <p class="m-0">30 days</p>
                                  </div>  
                                </div>
                            </div>


                            <div class="kpi-box-card mb-2 h-150" style="background: #d93838;">
                            <h3 class="m-0">675</h3>
                            <p class="m-0">NCR Raised</p>
                            </div>
                        </div>
                        <div class="col-lg-9 px-1">
                            <div class="kpi-box-card mb-2" style="background: #2c115e;">
                            <h3 class="m-0">675</h3>
                            <p class="m-0">Inspection Report Submitted</p>
                            </div>

                            <div class="row">
                              <div class="col-lg-5"> 
                                 <div class="kpi-box-card mb-2" style="background: #522b99;">
                                <h3 class="m-0">675</h3>
                                <p class="m-0">ATR Pending</p>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <div class="kpi-box-card mb-2" style="background: #7246c1;">
                                        <p class="m-0">Delayed by 7 Days</p>
                                        </div> 
                                    </div>
                                    <div class="col">
                                        <div class="kpi-box-card mb-2" style="background: #7246c1;">
                                        <p class="m-0">Delayed by 15 Days</p>
                                        </div> 
                                    </div>
                                    <div class="col">
                                        <div class="kpi-box-card mb-2" style="background: #7246c1;">
                                        <p class="m-0">Delayed by 30 Days</p>
                                        </div> 
                                    </div>
                                </div>

                              </div>
                              <div class="col-lg-7"> 
                                 <div class="kpi-box-card mb-2" style="background: #522b99">
                                <h3 class="m-0">675</h3>
                                <p class="m-0">ATR Submitted</p>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        <div class="kpi-box-card mb-2" style="background: #d93838;">
                                        <p class="m-0">ATR Rejected</p>
                                        </div> 
                                    </div>
                                    <div class="col">
                                        <div class="kpi-box-card mb-2" style="background: #7246c1;">
                                        <p class="m-0">ATR Resubmitted</p>
                                        </div> 
                                    </div>
                                    <div class="col">
                                        <div class="kpi-box-card mb-2" style="background: #7246c1;">
                                        <p class="m-0">ATR Closed</p>
                                        </div> 
                                    </div>
                                    <div class="col">
                                        <div class="kpi-box-card mb-2" style="background: #7246c1;">
                                        <p class="m-0">NCR Compiled</p>
                                        </div> 
                                    </div>
                                </div>
                                
                              </div>
                            </div>

                        </div>
                    </div>
                    </div>
                </div>
                <div class="col-lg-1 p-0">
                    <div class="tpqc-end-card">
                    <h2>Closure</h2>
                     <div class="kpi-box-card mb-2 h-317" style="background: #005a50;">
                         <h3 class="m-0">67455</h3>
                         <p class="m-0">Inspection Closed</p>
                     </div>
                    </div>
                </div>


            </div>
            </div>
            <!-- kpi-boxes-wrap end -->

            <div class="swiper myswiper">
            <div class="d-flex justify-content-end mb-2">
                 <button class="btn btn-filter"><i class="bi bi-eye"></i> View all</button>
            </div>
            <div class="swiper-wrapper">
                <!-- Slides -->
                <div class="swiper-slide">
                    <a href="<?= base_url('assets/public/images/tpqcimg/tpqc_dashboard.webp'); ?>" class="glightbox" data-gallery="edu-gallery3"><img src="<?= base_url('assets/public/images/tpqcimg/tpqc_dashboard.webp'); ?>"></a>
                </div>
                 <div class="swiper-slide">
                    <a href="<?= base_url('assets/public/images/tpqcimg/tpqc_dashboard.webp'); ?>" class="glightbox" data-gallery="edu-gallery3"><img src="<?= base_url('assets/public/images/tpqcimg/tpqc_dashboard.webp'); ?>"></a>
                </div>
                 <div class="swiper-slide">
                    <a href="<?= base_url('assets/public/images/tpqcimg/tpqc_dashboard.webp'); ?>" class="glightbox" data-gallery="edu-gallery3"><img src="<?= base_url('assets/public/images/tpqcimg/tpqc_dashboard.webp'); ?>"></a>
                </div>
                 <div class="swiper-slide">
                    <a href="<?= base_url('assets/public/images/tpqcimg/tpqc_dashboard.webp'); ?>" class="glightbox" data-gallery="edu-gallery3"><img src="<?= base_url('assets/public/images/tpqcimg/tpqc_dashboard.webp'); ?>"></a>
                </div>
                 <div class="swiper-slide">
                    <a href="<?= base_url('assets/public/images/tpqcimg/tpqc_dashboard.webp'); ?>" class="glightbox" data-gallery="edu-gallery3"><img src="<?= base_url('assets/public/images/tpqcimg/tpqc_dashboard.webp'); ?>"></a>
                </div>
            </div>

            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>

            </div>


            <div class="row mt-3 px-3">
                <div class="col-lg-4">
                    <div class="card graph-card">
                        <h5>Stage Pie Chart</h5>
                        <div id="stagepiechart"></div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="card graph-card">
                        <h5>Inspection Status</h5>
                        <div id="inspection-status"></div>
                    </div> 
                </div>
            </div>

            <div class="tabs-wrapper">
                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pills-home-tab" data-toggle="pill" data-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">NCR ATR Status</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-profile-tab" data-toggle="pill" data-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">ATR Pending</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-contact-tab" data-toggle="pill" data-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Agency Wise</button>
                </li>
                </ul>
                <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                        <div class="row">
                        <div class="col-lg-12">
                        <div class="card">
                            <div id="ncr-atr-status"></div>
                        </div> 
                        </div>
                        </div>
                </div>
                <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                    <div class="row">
                        <div class="col-lg-12">
                        <div class="card">
                            <div id="atr-pending"></div>
                        </div> 
                        </div>
                        </div>
                </div>
                <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
                    <div class="row">
                        <div class="col-lg-12">
                        <div class="card">
                            <div id="agencywise"></div>
                        </div> 
                        </div>
                        </div>
                </div>
                </div>
            </div>


            <div class="table-tabs-wrapper">
                <ul class="nav nav-pills mb-3" id="pills-tab-departments" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pills-tab-department" data-toggle="pill" data-target="#pills-department" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Department Wise</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-tab-status" data-toggle="pill" data-target="#pills-status" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Status</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-contact-tab" data-toggle="pill" data-target="#pills-project" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Project Wise</button>
                </li>
                 <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-contact-tab" data-toggle="pill" data-target="#pills-inspection" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Inspection Wise</button>
                </li>
                </ul>
                <div class="tab-content" id="pills-tabContents">
                <div class="tab-pane fade show active" id="pills-department" role="tabpanel" aria-labelledby="pills-home-tab">
                    <div class="dt-wrapper">
                        <table class="datatable table table-striped table-bordered" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Description</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Alphabet puzzle</td>
                                    <td>2016/01/15</td>
                                    <td>Done</td>
                                    <td data-order="1000">€1.000,00</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Layout for poster</td>
                                    <td>2016/01/31</td>
                                    <td>Planned</td>
                                    <td data-order="1834">€1.834,00</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>Image creation</td>
                                    <td>2016/01/23</td>
                                    <td>To Do</td>
                                    <td data-order="1500">€1.500,00</td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>Create font</td>
                                    <td>2016/02/26</td>
                                    <td>Done</td>
                                    <td data-order="1200">€1.200,00</td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>Sticker production</td>
                                    <td>2016/02/18</td>
                                    <td>Planned</td>
                                    <td data-order="2100">€2.100,00</td>
                                </tr>
                                
                                
                            

                                <tr>
                                    <td>30</td>
                                    <td>TV carton</td>
                                    <td>2019/02/08</td>
                                    <td>Offer</td>
                                    <td data-order="1369">€1.369,00</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="pills-status" role="tabpanel" aria-labelledby="pills-profile-tab">
                     <div class="dt-wrapper">
                        <table class=" datatable table table-striped table-bordered" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Description</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Alphabet puzzle</td>
                                    <td>2016/01/15</td>
                                    <td>Done</td>
                                    <td data-order="1000">€1.000,00</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Layout for poster</td>
                                    <td>2016/01/31</td>
                                    <td>Planned</td>
                                    <td data-order="1834">€1.834,00</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>Image creation</td>
                                    <td>2016/01/23</td>
                                    <td>To Do</td>
                                    <td data-order="1500">€1.500,00</td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>Create font</td>
                                    <td>2016/02/26</td>
                                    <td>Done</td>
                                    <td data-order="1200">€1.200,00</td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>Sticker production</td>
                                    <td>2016/02/18</td>
                                    <td>Planned</td>
                                    <td data-order="2100">€2.100,00</td>
                                </tr>
                                
                                
                            

                                <tr>
                                    <td>30</td>
                                    <td>TV carton</td>
                                    <td>2019/02/08</td>
                                    <td>Offer</td>
                                    <td data-order="1369">€1.369,00</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="pills-project" role="tabpanel" aria-labelledby="pills-contact-tab">tab3</div>
                <div class="tab-pane fade" id="pills-inspection" role="tabpanel" aria-labelledby="pills-contact-tab">tab4</div>
                </div>
            </div>


           

        </div>
        </div>
    </div>
    <!-- JAVASCRIPT -->
    <script type="text/javascript">
    $(document).ready(function() {
        $(this).scrollTop(0);
    });
    </script>
    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>
    <script type="text/javascript" src="<?= base_url('assets/public/js/caleandar.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/js/demo.js'); ?>"></script>
    <script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>
    <script src="https://unpkg.com/@google/markerclustererplus@4.0.1/dist/markerclustererplus.min.js"></script>
    

    <section class="social_meadia d-none">
        <div class="main_div">
            <ul>
                <li>
                    <a href="https://www.facebook.com/PrayagrajKumbh" target="_blank">
                        <img src="<?= base_url('assets/public/images/facebook_icon.png'); ?>"><span
                            style="position: relative;font-size: 14px;color: white;margin-left: 10px;">Facebook</span>
                    </a>
                </li>
                <li>
                    <a href="https://twitter.com/prayagrajkumbh?lang=en" target="_blank">
                        <img src="<?= base_url('assets/public/images/twitter_icon.png'); ?>"><span
                            style="position: relative; font-size: 14px; color: white; margin-left: 14px;">Twitter <span
                                style="visibility: hidden;">df</span></span>
                    </a>
                </li>
            </ul>
        </div>
    </section>
    <section class="footer_button d-none">
        <div class="button_type">
            <div class="icon">
                <img src="<?= base_url('assets/public/images/Recent_Activities.png'); ?>">
            </div>
            <label>Recent<br>Activities</label>
        </div>
    </section>
    <!-- pop up Recent -->
    <section class="Recent_popup" style="display: none;">
        <div class="card-header">
            <div class="card-title">Recent Activities <p class="close_icon"><i class="fa fa-times"
                        aria-hidden="true"></i></p>
            </div>
        </div>
        <div class="card-body">
            <?php $user_activities = get_user_activities($this->session->userdata('cv_user_id')) ?>
            <ul class="verti-timeline list-unstyled">
                <?php
                        if (!empty($user_activities)) {
                            $i = 0;
                            foreach ($user_activities as $user_activity) {
                                ?>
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
                <?php
        $i++;
        if ($i > 4) {
            break;
        }
    }
} else {
    ?>
                <span class="head_notification">No activities</span>
                <?php } ?>
            </ul>
            <?php if (!empty($user_activities)) { ?>
            <div class="text-center mt-4"><a href="<?= base_url('dashboard/useractivitylist') ?>"
                    class="btn btn-primary waves-effect waves-light btn-sm">View More <i
                        class="mdi mdi-arrow-right ml-1"></i></a></div>
            <?php } ?>
        </div>
    </section>
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script> -->
   
    <script type="text/javascript" src="<?= base_url('assets/public/js/caleandar.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/js/demo.js'); ?>"></script>

    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/js/select2.min.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>

    <script src="<?= base_url('assets/public/'); ?>countrymap_up.js"></script>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/highcharts-3d.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<script src="https://code.highcharts.com/themes/adaptive.js"></script>
<script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
    <!-- DataTables Buttons extension -->
    <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
    <script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
    <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script> 
    <script src="<?= base_url('new_assets/js/select2.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>

    <script>
        const swiper = new Swiper('.myswiper', {
        
        slidesPerView: 4,
        spaceBetween: 10,
        loop: true,
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },

        scrollbar: {
            el: '.swiper-scrollbar',
        },
        });
    </script>

    <script>
        Highcharts.chart('stagepiechart', {
    chart: {
        type: 'pie',
        options3d: {
            enabled: true,
            alpha: 45,
            beta: 0
        }
    },
    title: {
        text: ''
    },
    
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    tooltip: {
        pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
    },
    credits: {
        enabled: false
    },
    plotOptions: {
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            depth: 35,
            dataLabels: [{
                enabled: true,
                format: '{point.name}'
            },{
                enabled: true,
                distance: -40,
                format: '{point.percentage:.1f}%',
                style: {
                    fontSize: '10px',
                    textOutline: 'none',
                    opacity: 0.7
                },
                }]
        }
    },

    //     plotOptions: {
    //     pie: {
    //         allowPointSelect: true,
    //         cursor: 'pointer',
    //         dataLabels: [{
    //             enabled: true,
    //             distance: 20
    //         }, {
    //             enabled: true,
    //             distance: -40,
    //             format: '{point.percentage:.1f}%',
    //             style: {
    //                 fontSize: '1.2em',
    //                 textOutline: 'none',
    //                 opacity: 0.7
    //             },
    //             filter: {
    //                 operator: '>',
    //                 property: 'percentage',
    //                 value: 10
    //             }
    //         }]
    //     }
    // },
    series: [{
        type: 'pie',
        name: '',
        data: [
           
            ['Pending*', 25],
            ['Ongoing', 40],
            ['Closed', 35]
        ]
    }]
});
    </script>
    

    <script>
Highcharts.chart('inspection-status', {

    chart: {
        type: 'column'
    },

    title: {
        text: '',
        align: 'center'
    },

    xAxis: {
        categories: ['Department1', 'Department2', 'Department3', 'Department4']
    },

    yAxis: {
        allowDecimals: false,
        min: 0,
        title: {
            text: 'Count'
        }
    },

    tooltip: {
        format: '<b>{key}</b><br/>{series.name}: {y}<br/>' +
            'Total: {point.stackTotal}'
    },
    credits: {
        enabled: false
    },

    plotOptions: {
        column: {
            stacking: 'normal'
        }
    },

    series: [{
        name: 'Inspection Report Submitted',
        data: [148, 133, 124, 130],
        stack: 'Inspection Report Submitted'
    }, {
        name: 'Inspection Closure',
        data: [77, 72, 80, 100],
        stack: 'Inspection Closure'
    }]
});

    </script>

     <script>
Highcharts.chart('ncr-atr-status', {

    chart: {
        type: 'column'
    },

    title: {
        text: 'NCR ATR Status',
        align: 'center'
    },

    xAxis: {
        categories: ['Department1', 'Department2', 'Department3', 'Department4']
    },

    yAxis: {
        allowDecimals: false,
        min: 0,
        title: {
            text: 'Count'
        }
    },
    credits: {
        enabled: false
    },

    tooltip: {
        format: '<b>{key}</b><br/>{series.name}: {y}<br/>' +
            'Total: {point.stackTotal}'
    },

    plotOptions: {
        column: {
            stacking: 'normal'
        }
    },

    series: [{
        name: 'ATR Rejected',
        data: [148, 133, 124, 130],
        stack: 'ATR Rejected'
    }, {
        name: 'ATR Resubmitted',
        data: [77, 72, 80, 100],
        stack: 'ATR Resubmitted'
    }, {
        name: 'ATR Closed',
        data: [77, 72, 80, 100],
        stack: 'ATR Closed'
    }, {
        name: 'NCR Compiled',
        data: [77, 72, 80, 100],
        stack: 'NCR Compiled'
    }]
});

    </script>

         <script>
Highcharts.chart('atr-pending', {

    chart: {
        type: 'column'
    },

    title: {
        text: 'ATR Pending',
        align: 'center'
    },

    xAxis: {
        categories: ['Department1', 'Department2', 'Department3', 'Department4']
    },

    yAxis: {
        allowDecimals: false,
        min: 0,
        title: {
            text: 'Count'
        }
    },
    credits: {
        enabled: false
    },

    tooltip: {
        format: '<b>{key}</b><br/>{series.name}: {y}<br/>' +
            'Total: {point.stackTotal}'
    },

    plotOptions: {
        column: {
            stacking: 'normal'
        }
    },

    series: [{
        name: 'ATR Rejected',
        data: [148, 133, 124, 130],
        stack: 'ATR Rejected'
    }, {
        name: 'ATR Resubmitted',
        data: [77, 72, 80, 100],
        stack: 'ATR Resubmitted'
    }, {
        name: 'ATR Closed',
        data: [77, 72, 80, 100],
        stack: 'ATR Closed'
    }, {
        name: 'NCR Compiled',
        data: [77, 72, 80, 100],
        stack: 'NCR Compiled'
    }]
});

    </script>

         <script>
Highcharts.chart('agencywise', {

    chart: {
        type: 'column'
    },

    title: {
        text: 'Agency Wise',
        align: 'center'
    },

    xAxis: {
        categories: ['Department1', 'Department2', 'Department3', 'Department4']
    },

    yAxis: {
        allowDecimals: false,
        min: 0,
        title: {
            text: 'Count'
        }
    },
    credits: {
        enabled: false
    },

    tooltip: {
        format: '<b>{key}</b><br/>{series.name}: {y}<br/>' +
            'Total: {point.stackTotal}'
    },

    plotOptions: {
        column: {
            stacking: 'normal'
        }
    },

    series: [{
        name: 'ATR Rejected',
        data: [148, 133, 124, 130],
        stack: 'ATR Rejected'
    }, {
        name: 'ATR Resubmitted',
        data: [77, 72, 80, 100],
        stack: 'ATR Resubmitted'
    }, {
        name: 'ATR Closed',
        data: [77, 72, 80, 100],
        stack: 'ATR Closed'
    }, {
        name: 'NCR Compiled',
        data: [77, 72, 80, 100],
        stack: 'NCR Compiled'
    }]
});

    </script>

    <script>
        $('.datatable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        language: {
            searchPlaceholder: "Type Keywords"
        }
        });
    </script>
    <script>
       $(document).ready(function () {
    $('.myMultiSelect').multiselect({
        nonSelectedText: '--Select--',
        enableFiltering: true,
        enableCaseInsensitiveFiltering: true,
        buttonWidth: '100%',
        maxHeight: 300
    });
    });
    </script>
    <script>
        $('.btn-filter').click(function () {
        $('.filter-box').slideToggle(300);
    });
    const lightbox = GLightbox({
    selector: '.glightbox',
    touchNavigation: true,
    loop: true,
    autoplayVideos: true,
    zoomable: true,
    draggable: true
    });
    </script>

    

    </body>

</html>