<div class="kpi-boxes-wrap">
                    <div class="row">
                        <div class="col-lg-2 p-0">
                            <div class="tpqc-end-card">
                                <h2>TPQC End</h2>
                                <div class="kpi-box-card mb-2" style="background: #a4e23c;" >
                                    <h3 class="m-0"><?= $total ?></h3>
                                    <p class="m-0">Total Projects Alloted</p>
                                </div>

                                <div class="kpi-box-card mb-2" style="background: #b5dd73;">
                                    <h3 class="m-0"><?= $inspection_raised ?></h3>
                                    <p class="m-0">Insp. Request Raised</p>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <div class="kpi-box-card mb-2" style="background: #b5dd73;">
                                        <h3 class="m-0"><?= $inspection_pending ?></h3>
                                        <p class="m-0">Inspection Pending</p>
                                    </div>
                                    <div class="kpi-box-card mb-2" style="background: #b5dd73;">
                                        <h3 class="m-0"><?= $inspection_delayed ?></h3>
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
                                            <h3 class="m-0"><?= $inspection_report_submitted ?></h3>
                                            <p class="m-0">Inspection Report Submitted</p>
                                        </div>
                                        <div class="kpi-box-card mb-2 h-150" style="background: #d93838;">
                                            <h3 class="m-0"><?= $ncr_raised ?></h3>
                                            <p class="m-0">NCR Raised</p>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 px-1">
                                        <div class="kpi-box-card mb-2" style="background: #2c115e;">
                                            <h3 class="m-0"><?= $in_progress ?></h3>
                                            <p class="m-0">In Progress</p>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-5">
                                                <div class="kpi-box-card mb-2" style="background: #522b99;">
                                                    <h3 class="m-0"><?= $atr_pending ?></h3>
                                                    <p class="m-0">ATR Pending</p>
                                                </div>
                                                <div class="row">
                                                    <div class="col">
                                                        <div class="kpi-box-card mb-2" style="background: #7246c1;">
                                                             <h3 class="m-0"><?php echo $delay_data->delay_7_days; ?></h3>
                                                            <p class="m-0">Delayed by 7 Days</p>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="kpi-box-card mb-2" style="background: #7246c1;">
                                                            <h3 class="m-0"><?php echo $delay_data->delay_15_days; ?></h3>
                                                            <p class="m-0">Delayed by 15 Days</p>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="kpi-box-card mb-2" style="background: #7246c1;">
                                                            <h3 class="m-0"><?php echo $delay_data->delay_30_days; ?></h3>
                                                            <p class="m-0">Delayed by 30 Days</p>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-lg-7">
                                                <div class="kpi-box-card mb-2" style="background: #522b99">
                                                    <h3 class="m-0"><?= $atr_submitted ?></h3>
                                                    <p class="m-0">ATR Submitted</p>
                                                </div>

                                                <div class="row">
                                                    <div class="col">
                                                        <div class="kpi-box-card mb-2" style="background: #d93838;">
                                                            <h3 class="m-0"><?= $atr_rejected ?></h3>
                                                            <p class="m-0">ATR Rejected</p>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="kpi-box-card mb-2" style="background: #7246c1;">
                                                             <h3 class="m-0"><?= $atr_resubmitted ?></h3>
                                                            <p class="m-0">ATR Resubmitted</p>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="kpi-box-card mb-2" style="background: #7246c1;">
                                                             <h3 class="m-0"><?= $atr_closed ?></h3>
                                                            <p class="m-0">ATR Closed</p>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="kpi-box-card mb-2" style="background: #7246c1;">
                                                            <h3 class="m-0"><?= $ncr_complied ?></h3>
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
                                    <h3 class="m-0"><?= $inspection_closed ?></h3>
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
                            <button class="nav-link" id="pills-tab-status" data-toggle="pill" data-target="#pills-status" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Project Wise</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-contact-tab" data-toggle="pill" data-target="#pills-project" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Status</button>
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
                                             <th>S No.</th>
                                            <th>Department</th>
                                            <th>Total</th>
                                            <th>Submitted</th>
                                            <th>Rejected</th>
                                            <th>Complied</th>
                                            <th>Closed</th>
                                        </tr>
                                    </thead>
                                     <tbody>
                                        <?php foreach ($department_table as $i => $row) { ?>
                                            <tr>
                                                <td><?= $i + 1 ?></td>
                                                <td><?= $row->department ?></td>
                                                <td><?= $row->total ?></td>
                                                <td><?= $row->status ?></td>
                                                <td><?= $row->rejected ?></td>
                                                <td><?= $row->complied ?></td>
                                                <td><?= $row->closed ?></td>

                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-status" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <div class="dt-wrapper">
                                <table class=" datatable table table-striped table-bordered" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th>S No.</th>
                                            <th>Project</th>
                                            <th>Agency Name</th>
                                            <th>Status</th>
                                           
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($project_table as $i => $row) { ?>
                                            <tr>
                                                <td><?= $i + 1 ?></td>
                                                <td><?= $row->project_title ?></td>
                                                <td><?= $row->agency_name ?></td>
                                                <td><?= $row->status ?></td>
                                             
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-project" role="tabpanel" aria-labelledby="pills-contact-tab">tab3</div>
                        <div class="tab-pane fade" id="pills-inspection" role="tabpanel" aria-labelledby="pills-contact-tab">tab4</div>
                    </div>
                </div>
                <?php //print_r($department_id);?>
                <?php //print_r($condi);?>