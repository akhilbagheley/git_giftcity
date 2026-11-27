<div class="kpi-boxes-wrap">
    <div class="row">
        <div class="col-lg-2 p-0">
            <div class="tpqc-end-card">
                <h2>TPQC End</h2>
                <div class="kpi-box-card mb-2 openModalPopup" style="background: #ceff7b;" data-title="Total Projects Alloted"
                   data-type="totalproject">
                    <h3 class="m-0"><?= $total; ?></h3>
                    <p class="m-0">Total Projects Alloted  </p>
                </div>

                <div class="kpi-box-card mb-2 openModalPopup" style="background: #d2ff87;"  data-type="inspection_raised">
                    <h3 class="m-0"><?= $inspection_raised ?></h3>
                    <p class="m-0">Insp. Request Raised </p>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <div class="kpi-box-card mb-2 mr-2 openModalPopup" style="background: #d9ff99; min-height: 253px;" data-type="inspection_pending">
                        <h3 class="m-0"><?= $inspection_pending; ?></h3>
                        <p class="m-0">Inspection Pending</p>
                    </div>

                    <div>
                    <div class="kpi-box-card mb-2 openModalPopup" style="background: #d9ff99; min-height: 123px;" data-type="inspection_upcoming">
                        <h3 class="m-0"><?= $inspection_upcoming ?></h3>
                        <p class="m-0">Upcoming Inspection </p>
                    </div>
                    <div class="kpi-box-card mb-2 openModalPopup" style="background: #d9ff99; min-height: 123px;" data-type="inspection_delayed">
                        <h3 class="m-0"><?= $inspection_delayed ?></h3>
                        <p class="m-0">Inspection date crossed</p>
                    </div>
                   </div>


                </div>
            </div>
        </div>
        <div class="col-lg-9 p-0">
            <div class="tpqc-end-card">
                <!-- <h2>NCR Status</h2> -->
                <div class="row">
                    <div class="col-lg-4 px-1" style="margin-top: 23px;">
                        <div class="kpi-box-card mb-2 openModalPopup" style="background: #78ffa6;" data-type="inspection_report_submitted">
                            <h3 class="m-0"><?= $inspection_report_submitted; ?></h3>
                            <p class="m-0">Inspection Report Submitted</p>
                        </div>
                            <h2>Submission From Inspection Date</h2>
                            <div class="row">
                                <div class="col pr-0">
                                  <div class="kpi-box-card mb-2 openModalPopup" data-type="inspection_report_within_3_days" style="background: #78ffa6;">
                                    <h3 class="m-0"><?=$inspection_report_within_3_days?></h3>
                                    <p class="m-0">3 days</p>
                                  </div>  
                                </div>
                                <div class="col pr-0">
                                  <div class="kpi-box-card mb-2 openModalPopup" data-type="inspection_report_days_4_10" style="background: #78ffa6;">
                                    <h3 class="m-0"><?=$inspection_report_days_4_10?></h3>
                                    <p class="m-0">4-10 days</p>
                                  </div>  
                                </div>
                                <div class="col pr-0">
                                  <div class="kpi-box-card mb-2 openModalPopup" data-type="inspection_report_days_11_30"  style="background: #78ffa6;">
                                    <h3 class="m-0"><?=$inspection_report_days_11_30?></h3>
                                    <p class="m-0">11-30 days</p>
                                  </div>  
                                </div>
                                <div class="col">
                                  <div class="kpi-box-card mb-2 openModalPopup" data-type="inspection_report_above_30_days" style="background: #78ffa6;">
                                    <h3 class="m-0"><?=$inspection_report_above_30_days?></h3>
                                    <p class="m-0">30+ days</p>
                                  </div>  
                                </div>
                            </div>

                        <div class="kpi-box-card mb-2 openModalPopup" data-type="ncr_raised" style="background: #ffa7a7;">
                            <h3 class="m-0"><?= $ncr_raised; ?></h3>
                            <p class="m-0">Total NCR</p>
                        </div>
                            <h2>Compliance Duration</h2>
                            <div class="row">
                                <div class="col-lg-4 pr-0">
                                  <div class="kpi-box-card mb-2 openModalPopup" data-type="compliance_in_7_days" style="background: #78ffa6;">
                                    <h3 class="m-0"><?=$compliance_in_7_days?></h3>
                                    <p class="m-0">7 days </p>
                                  </div>  
                                </div>
                                <div class="col-lg-4 px-2">
                                  <div class="kpi-box-card mb-2 openModalPopup" data-type="compliance_in_15_days"  style="background: #78ffa6;">
                                    <h3 class="m-0"><?=$compliance_in_15_days?></h3>
                                    <p class="m-0">15 days</p>
                                  </div>  
                                </div>
                                <div class="col-lg-4 pl-0">
                                  <div class="kpi-box-card mb-2 openModalPopup" data-type="compliance_in_30_days" style="background: #78ffa6;">
                                    <h3 class="m-0"><?=$compliance_in_30_days?></h3>
                                    <p class="m-0">30 days</p>
                                  </div>  
                                </div>
                            </div>



                    </div>
                    <div class="col-lg-6 px-1">
                        <h2>NCR Status</h2>
                        <div class="kpi-box-card mb-2 openModalPopup" data-type="in_progress" style="background: #9860ff;" >
                            <h3 class="m-0"><?= $in_progress; ?></h3>
                            <p class="m-0">NCR Open</p>
                        </div>
                        
                        <div class="row">
                            <div class="col-lg-4 pr-0">
                                <div class="kpi-box-card mb-2 openModalPopup" data-type="atr_pending" style="background: #9f6affd1;" >
                                    <h3 class="m-0"><?= $atr_pending; ?></h3>
                                    <p class="m-0">ATR Pending</p>
                                </div>
                                <h2>Compliance Duration Delay</h2>
                                 <div class="row">
                                    <div class="col">
                                        <div class="kpi-box-card mb-2 openModalPopup" style="background: #bd99ff96; min-height: 71px;" data-type="delay_7_days">
                                            <h3 class="m-0"><?= $delay_data['delay_7_days']; ?></h3>
                                            <p class="m-0">7 Days</p>
                                        </div>
                                        <div class="kpi-box-card mb-2 openModalPopup" style="background: #bd99ff96; min-height: 71px;" data-type="delay_15_days">
                                            <h3 class="m-0"><?= $delay_data['delay_15_days']; ?></h3>
                                            <p class="m-0">15 Days</p>
                                        </div>
                                         <div class="kpi-box-card mb-2 openModalPopup" style="background: #bd99ff96;min-height: 72px;" data-type="delay_30_days">
                                            <h3 class="m-0"><?= $delay_data['delay_30_days']; ?></h3>
                                            <p class="m-0">30 Days</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-8" >
                                <div class="kpi-box-card mb-2 openModalPopup" data-type="atr_submitted" style="background: #9f6affd1;" data-type="atr_pending">
                                    <h3 class="m-0"><?= $atr_submitted; ?></h3>
                                    <p class="m-0">ATR Under Review</p>
                                </div>
                                <div class="row mx-n1">
                                    <div class="col-lg-4 px-1">
                                        <div class="kpi-box-card mb-2 openModalPopup" data-type="atr_submitted_not_verified" style="background: #bd99ff96;  min-height: 253px;" >
                                            <h3 class="m-0"><?=$atr_submitted_not_verified; ?></h3>
                                            <p class="m-0">Not Verified</p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 px-1">
                                        <div class="kpi-box-card mb-2 openModalPopup" data-type="atr_submitted_atr_rejected"  style="background: #bd99ff96;  min-height: 253px;" >
                                            <h3 class="m-0"><?= $atr_submitted_atr_rejected; ?></h3>
                                            <p class="m-0">ATR Rejected</p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 px-1">
                                        <div class="kpi-box-card mb-2 openModalPopup" data-type="atr_submitted_Reverification"  style="background: #bd99ff96;  min-height: 253px;" >
                                            <h3 class="m-0"><?= $atr_submitted_Reverification; ?></h3>
                                            <p class="m-0">Submitted for Reverification </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                     <div class="col-lg-2 px-1" style="margin-top: 23px;">
                        <div class="kpi-box-card mb-2 openModalPopup" data-type="ncr_Resolved" style="background: #9860ff;" >
                            <h3 class="m-0"><?= $ncr_Resolved; ?></h3>
                            <p class="m-0">NCR Closed</p>
                        </div>

                        <div class="row mx-n1">
                        <div class="col-lg-6 px-1">
                            <div class="kpi-box-card mb-2 openModalPopup" data-type="ncr_resolved_atr_closed" style="background:#ffa7a7;  min-height: 360px;">
                            <h3 class="m-0"><?=$ncr_resolved_atr_closed?></h3>
                            <p class="m-0">ATR Closed</p>
                            </div>
                        </div>

                        <div class="col-lg-6 px-1">
                            <div class="kpi-box-card mb-2 openModalPopup" data-type="ncr_resolved_atr_complied" style="background:#aa83ff;  min-height: 360px;">
                            <h3 class="m-0"><?=$ncr_resolved_atr_complied?></h3>
                            <p class="m-0">NCR Complied</p>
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
                <div class="kpi-box-card mb-2 openModalPopup" style="background: #1dceba; min-height: 468px;" data-type="inspection_closed">
                    <h3 class="m-0"><?= $inspection_closed; ?></h3>
                    <p class="m-0">Inspection Closed</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- kpi-boxes-wrap end -->
<!-- table wrap -->
<div class="container-fluid d-none">
    <div class="dt-wrapper table-responsive">
  <table class="table table-bordered text-center">
    <thead>
      <tr>
        <th rowspan="2">Days</th>
        <th rowspan="2">Inspection Request</th>
        <th rowspan="2">NCR Pendency</th>
        <th rowspan="2">ATR Not Submitted</th>
        <th rowspan="2">ATR Not Verified</th>
        <th rowspan="2">ATR Rejected (Not Resubmitted)</th>
        <th rowspan="2">ATR Not Re-verified</th>

        <!-- Total Pendency grouped -->
        <th colspan="2">Total Pendency (NCR)</th>
      </tr>
      <tr>
        <th>Dept Side</th>
        <th>TPQC Side</th>
      </tr>
    </thead>

    <tbody>
      <tr>
        <th>7 Days</th>
        <td>1</td><td>1</td><td>1</td><td>1</td><td>1</td><td>1</td>
        <td>1</td><td>1</td>
      </tr>
      <tr>
        <th>15 Days</th>
        <td>1</td><td>1</td><td>1</td><td>1</td><td>1</td><td>1</td>
        <td>1</td><td>1</td>
      </tr>
      <tr>
        <th>30 Days</th>
        <td>1</td><td>1</td><td>1</td><td>1</td><td>1</td><td>1</td>
        <td>1</td><td>1</td>
      </tr>
      <tr>
        <th>30+ Days</th>
        <td>1</td><td>1</td><td>1</td><td>1</td><td>1</td><td>1</td>
        <td>1</td><td>1</td>
      </tr>
    </tbody>
  </table>
</div>
</div>

<!-- table end -->

<div class="swiper myswiper">
    <div class="d-flex justify-content-end mb-2">
        <button class="btn btn-view d-none"><i class="bi bi-eye"></i> View all <?=count($ProjectPhotoAndVideoData)?></button>
    </div>
    <div class="swiper-wrapper">
        <?php if (!empty($ProjectPhotoAndVideoData)) { ?>
            <?php foreach ($ProjectPhotoAndVideoData as $photo) { ?>
                <div class="swiper-slide">
                    <a href="<?= base_url($photo->photo_name); ?>" class="glightbox" data-gallery="edu-gallery3">
                       <img src="<?= base_url($photo->photo_name); ?>">
                    </a>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="swiper-slide">
                <div class="text-center p-5" style="background: #f5f5f5;">
                    <p>No photos available</p>
                </div>
            </div>
        <?php } ?>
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
        <!-- <li class="nav-item" role="presentation">
            <button class="nav-link" id="pills-profile-tab" data-toggle="pill" data-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">ATR Pending</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="pills-contact-tab" data-toggle="pill" data-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Agency Wise</button>
        </li> -->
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
            <button class="nav-link active" id="pills-tab-department" data-toggle="pill" data-target="#pills-department" type="button" role="tab" aria-controls="pills-home" aria-selected="true">NCR/ATR Wise</button>
        </li>
        <li class="nav-item d-none" role="presentation">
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
                            <th>S No.</th>
                            <th>Project ID</th>
                            <th>Project</th>
                            <th>Department</th>
                            <th>Premises</th>
                            <th>Inspection Date</th>
                            <th>Observation</th>
                            <th>Status</th>
                            <th>Last Updated</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($ncr_atr_list as $i => $row) { ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                 <td><?= $row->pmis_id ?></td>
                                <td><?= $row->project_title ?></td>
                                <td><?= $row->department ?></td>
                                <td><?= $row->tpi_premises ?></td>
                                <td><?= $row->inspection_date ?></td>
                                <td><?= $row->description ?></td>
                                <td><?= $row->ncr_atr_status ?></td>
                                <td><?= $row->last_updated ?></td>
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
                            <!-- <th>Department</th> -->
                            <th>Total</th>
                            <th>Raised</th>
                            <th>Submitted</th>
                            <th>Rejected</th>
                            <th>Complied</th>
                            <th>Closed</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($status_table as $i => $row) { ?>
                            <tr>
                                <td><?= (int)$i + 1 ?></td>
                                <td><?= $row->total ?></td>
                                <td><?= $row->ncr_raised ?></td>
                                <td><?= $row->atr_submitted ?></td>
                                <td><?= $row->atr_rejected ?></td>
                                <td><?= $row->complied ?></td>
                                <td><?= $row->closed ?></td>

                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="pills-project" role="tabpanel" aria-labelledby="pills-contact-tab">
            <div class="dt-wrapper">
                <table class="datatable table table-striped table-bordered" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>S No.</th>
                            <th>Department</th>
                            <th>Project</th>
                            <th>Project ID</th>
                            <th>Total</th>
                            <th>status</th>
                            <th>Rejected</th>
                            <th>Complied</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($project_table as $i => $row) { ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= $row->agency_name ?></td>
                                <td><?= $row->project_title ?></td>
                                 <td><?= $row->pmis_id ?></td>
                                <td><?= $row->total_obs ?></td>
                                <td><?= $row->status ?></td>
                                <td><?= $row->rejected ?></td>
                                <td><?= $row->complied ?></td>


                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        </div>
        <div class="tab-pane fade" id="pills-inspection" role="tabpanel" aria-labelledby="pills-contact-tab">
            <div class="dt-wrapper">
                <table class="datatable table table-striped table-bordered" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>S No.</th>
                            
                            <th>Project</th>
                            <th>Project ID</th>
                            <th>Department</th>
                            <th>Premises</th>
                            <th>Inspection Date</th>
                            <th>Inspection Status</th>
                            <th>NCR Raised</th>
                            
                            <th>ATR Rejected</th>
                            <th>ATR Resubmitted</th>
                            <th>ATR Closed</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($inspection_list)) { ?>
                            <?php foreach ($inspection_list as $i => $row) { ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                   
                                    <td><?= $row->project_title ?></td>
                                     <td><?= $row->pmis_id ?></td>
                                    <td><?= $row->department ?></td>
                                    <td><?= $row->tpi_premises ?></td>
                                    <td><?= $row->inspection_date ?></td>
                                    <td><?= $row->inspection_status ?></td>
                                    <td><?= $row->ncr_raised ?></td>
                                   
                                    <td><?= $row->atr_rejected ?></td>
                                    <td><?= $row->atr_resubmitted ?></td>
                                    <td><?= $row->atr_closed ?></td>
                                </tr>
                            <?php } ?>
                        <?php }  ?>
                            
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
<?php //print_r($department_id); 
?>
<?php //print_r($condi); 
?>
<?php //print_r($total); 
?>
<!-- <div class="modal fade" id="commonModal">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Details</h5>
                <button type="button" class="close" data-dismiss="modal">×</button>
            </div>
            <div class="modal-body"></div>
        </div>
    </div>
</div> -->
<script type="text/javascript">
// Chart data embedded in response
window.chartData = {
    pending: <?= $pending ?? 0; ?>,
    ongoing: <?= $ongoing ?? 0; ?>,
    closed: <?= $closed ?? 0; ?>,
    inspection_chart: <?= json_encode($inspection_chart ?? []) ?>,
    ncr_atr_chart: <?= json_encode($ncr_atr_chart ?? []) ?>,
    atr_full_chart: <?= json_encode($atr_full_chart ?? []) ?>,
    agency_wise_chart: <?= json_encode($agency_wise_chart ?? []) ?>
};

// Initialize charts with filtered data
$(document).ready(function() {
    initChartsWithData();
});

function initChartsWithData() {
    // --- Stage Pie Chart ---
    if ($('#stagepiechart').length) {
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
                    }, {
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
            series: [{
                type: 'pie',
                name: '',
                data: [
                    ['Pending*', window.chartData.pending],
                    ['Ongoing', window.chartData.ongoing],
                    ['Closed', window.chartData.closed]
                ]
            }]
        });
    }

    // --- Inspection Status Chart ---
    if ($('#inspection-status').length) {
        var inspectionCategories = window.chartData.inspection_chart.map(function(item) {
            return item.department_name;
        });
        var inspectionSubmitted = window.chartData.inspection_chart.map(function(item) {
            return parseInt(item.submitted) || 0;
        });
        var inspectionClosed = window.chartData.inspection_chart.map(function(item) {
            return parseInt(item.closed) || 0;
        });

        Highcharts.chart('inspection-status', {
            chart: {
                type: 'column'
            },
            title: {
                text: '',
                align: 'center'
            },
            xAxis: {
                categories: inspectionCategories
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
                            pointPadding: 0.2,
                            borderWidth: 0,
                        dataLabels: {
                                enabled: true
                            },
                        }
            },
            series: [{
                name: 'Inspection Report Submitted',
                data: inspectionSubmitted,
                stack: 'Inspection Report Submitted'
            }, {
                name: 'Inspection Closure',
                data: inspectionClosed,
                stack: 'Inspection Closure'
            }]
        });
    }

    // --- NCR ATR Status Chart ---
    if ($('#ncr-atr-status').length) {
        var ncrAtrCategories = window.chartData.ncr_atr_chart.map(function(item) {
            return item.department_name;
        });
         var ncr_raised = window.chartData.ncr_atr_chart.map(function(item) {
        return parseInt(item.ncr_raised) || 0;
    });
        var rejected = window.chartData.ncr_atr_chart.map(function(item) {
            return parseInt(item.rejected) || 0;
        });
        var resubmitted = window.chartData.ncr_atr_chart.map(function(item) {
            return parseInt(item.resubmitted) || 0;
        });
        var closed = window.chartData.ncr_atr_chart.map(function(item) {
            return parseInt(item.closed) || 0;
        });
        var complied = window.chartData.ncr_atr_chart.map(function(item) {
            return parseInt(item.complied) || 0;
        });

        Highcharts.chart('ncr-atr-status', {
            chart: {
                type: 'column'
            },
            title: {
                text: 'NCR ATR Status',
                align: 'center'
            },
            xAxis: {
                categories: ncrAtrCategories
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
                            pointPadding: 0.2,
                            borderWidth: 0,
                        dataLabels: {
                                enabled: true
                            },
                        }
            },
            series: [
                {
                name: 'NCR Raised',
                data: ncr_raised,
                stack: 'NCR Raised'
            },{
                name: 'ATR Rejected',
                data: rejected,
                stack: 'ATR Rejected'
            }, {
                name: 'ATR Resubmitted',
                data: resubmitted,
                stack: 'ATR Resubmitted'
            }, {
                name: 'ATR Closed',
                data: closed,
                stack: 'ATR Closed'
            }, {
                name: 'NCR Complied',
                data: complied,
                stack: 'NCR Complied'
            }]
        });
    }

    // --- ATR Pending Chart ---
    if ($('#atr-pending').length) {
        var atrCategories = window.chartData.atr_full_chart.map(function(item) {
            return item.department_name;
        });
        var atrRejected = window.chartData.atr_full_chart.map(function(item) {
            return parseInt(item.rejected) || 0;
        });
        var atrResubmitted = window.chartData.atr_full_chart.map(function(item) {
            return parseInt(item.resubmitted) || 0;
        });
        var atrClosed = window.chartData.atr_full_chart.map(function(item) {
            return parseInt(item.closed) || 0;
        });
        var atrComplied = window.chartData.atr_full_chart.map(function(item) {
            return parseInt(item.complied) || 0;
        });

        Highcharts.chart('atr-pending', {
            chart: {
                type: 'column'
            },
            title: {
                text: 'ATR Pending',
                align: 'center'
            },
            xAxis: {
                categories: atrCategories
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
                            pointPadding: 0.2,
                            borderWidth: 0,
                        dataLabels: {
                                enabled: true
                            },
                        }
            },
            series: [{
                name: 'ATR Rejected',
                data: atrRejected,
                stack: 'ATR Rejected'
            }, {
                name: 'ATR Resubmitted',
                data: atrResubmitted,
                stack: 'ATR Resubmitted'
            }, {
                name: 'ATR Closed',
                data: atrClosed,
                stack: 'ATR Closed'
            }, {
                name: 'NCR Compiled',
                data: atrComplied,
                stack: 'NCR Compiled'
            }]
        });
    }

    // --- Agency Wise Chart ---
    if ($('#agencywise').length) {
        var agencyCategories = window.chartData.agency_wise_chart.map(function(item) {
            return item.agency_name;
        });
        var agencyRejected = window.chartData.agency_wise_chart.map(function(item) {
            return parseInt(item.rejected) || 0;
        });
        var agencyResubmitted = window.chartData.agency_wise_chart.map(function(item) {
            return parseInt(item.resubmitted) || 0;
        });
        var agencyClosed = window.chartData.agency_wise_chart.map(function(item) {
            return parseInt(item.closed) || 0;
        });
        var agencyComplied = window.chartData.agency_wise_chart.map(function(item) {
            return parseInt(item.complied) || 0;
        });

        Highcharts.chart('agencywise', {
            chart: {
                type: 'column'
            },
            title: {
                text: 'Agency Wise',
                align: 'center'
            },
            xAxis: {
                categories: agencyCategories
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
                            pointPadding: 0.2,
                            borderWidth: 0,
                        dataLabels: {
                                enabled: true
                            },
                        }
            },
            series: [{
                name: 'ATR Rejected',
                data: agencyRejected,
                stack: 'ATR Rejected'
            }, {
                name: 'ATR Resubmitted',
                data: agencyResubmitted,
                stack: 'ATR Resubmitted'
            }, {
                name: 'ATR Closed',
                data: agencyClosed,
                stack: 'ATR Closed'
            }, {
                name: 'NCR Complied',
                data: agencyComplied,
                stack: 'NCR Complied'
            }]
        });
    }
}
</script>
<script>
$(document).ready(function () {

    var swiper = new Swiper(".myswiper", {
        slidesPerView: 4,
        spaceBetween: 15,
        loop: true,

        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },

        breakpoints: {
            320: { slidesPerView: 1 },
            768: { slidesPerView: 2 },
            1024: { slidesPerView: 3 }
        }
    });

});
</script>
<!-- <script>
    $(document).on('click', '.kpi-box-card', function () {

    let type = $(this).data('type');

    $.ajax({
        url: "<= base_url('TPI/modalPopUpData') ?>",
        type: "POST",
        data: {
            type: type,
            department_id: $('#department').val(),
            agency_id: $('#agency').val(),
            project_id: $('#project').val(),
            vendor_id: $('#vendor').val(),
            status_id: $('#status').val()
        },
        success: function (res) {
            $('#commonModal .modal-body').html(res);
            $('#commonModal').modal('show');
        }
    });

});

</script> -->
