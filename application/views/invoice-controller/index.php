<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Invoice Dashboard | Simhasth Ujjain 2028</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- DataTables CSS -->
  <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
  <?php $this->load->view('common/dashhead'); ?>
</head>
<body>
  <?php $this->load->view('common/dashheader'); ?>
  <main>
    <div class="page-header-view py-2 mb-0">
      <div class="container-fluid">
        <div class="page-top-title page-header m-0">
          <h2>Invoice Management </h2>
          <div class="btn-toolbar">
            <button class="btn btn-primary" id="searchFilterBtn">
                                <i class="fa fa-filter"></i><span class="btn-text">Filter</span>
                            </button>

            <?php if(userPermission('add_invoice')){?>
            <a href="<?=base_url('Invoice/invoiceList')?>" target="_blank" class="btn btn-primary">
              <i class="fa fa-plus-circle"></i>
              <span class="btn-text">Create Invoice</span>
            </a>
            <?php }?>

          <?php if(userPermission('process_invoice')){?>
            <a href="<?=base_url('Invoice/invoiceProcessList')?>" target="_blank" class="btn btn-info">
              <i class="fa fa-cogs"></i>
              <span class="btn-text">Process Invoice</span>
            </a>
          <?php }?>
          </div>
        </div>
      </div>
    </div>
    <div class="invoive-page-dashboard">
      <div class="container-fluid">
        <div class="searchbar-area mt-2">
            <div class="review-serach-filter p-2 bg-light mb-3" id="searchFieldArea" style="display: none;">
                <div class="review-filter-container">
                    <div class="review-field">
                        <div class="multiple-selection-dropdown">
                            <select name="project_districts_id" id="project_districts_id" class="form-control project_districts_id">
                                <option value="0">Select District</option>
                                <?php
                                if (!empty($district_list)) {
                                    foreach ($district_list as $district) { ?>
                                        <option value="<?= $district->id; ?>"
                                            data-id="<?= encrypt($district->id) ?>">
                                            <?= $district->district_name; ?></option>
                                <?php }
                                } ?>

                            </select>
                        </div>
                    </div>
                    <div class="review-field">
                        <div class="multiple-selection-dropdown">
                            <select class="form-control department_select" id="department_id"
                                name="department_id">
                                <?php if (!empty($department_list)) { ?>
                                    <option value="0">Department/Agency</option>
                                    <?php foreach ($department_list as $dptVal) { ?>
                                        <option value="<?php echo $dptVal->agency_id; ?>">
                                            <?php echo $dptVal->agency_name; ?></option>
                                <?php }
                                } ?>
                            </select>
                        </div>
                    </div>

                    <div class="review-field">
                        <div class="multiple-selection-dropdown">
                            <select name="mantri_approval" id="mantri_approval" class="form-control">
                                <option value="">--Select Mantri Parishad Approved--</option>
                                <option value="1">Yes</option>
                                <option value="2">Pending</option>
                                <option value="3">Not Required</option>
                            </select>
                        </div>
                    </div>

                    <div class="review-field">
                        <div class="multiple-selection-dropdown">
                            <select name="committee_approval" id="committee_approval" class="form-control">
                                <option value="">--Select CS Committee Approved--</option>
                                <option value="1">Yes</option>
                                <option value="2">Pending</option>
                                <option value="3">Not Required</option>
                            </select>
                        </div>
                    </div>

                    <div class="review-field">
                        <div class="multiple-selection-dropdown">
                            <select name="divisional_approval" id="divisional_approval" class="form-control">
                                <option value="">--Select Divisional Committee Approval--</option>
                                <option value="1">Yes</option>
                                <option value="2">Pending</option>
                                <option value="3">Not Required</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-12  cm-dashboard-layout ">
                        <div class="cm_data_filter">
                            <div class="switches-container switcher_btn_filter">
                                <input type="radio" id="switch1" value="223" name="switchGroup1" />
                                <input type="radio" id="switch2" value="" name="switchGroup1" checked />
                                <input type="radio" id="switch3" value="0" name="switchGroup1" />
                                <label for="switch1">Simhasth Fund</label>
                                <label for="switch2">All</label>
                                <label for="switch3">Other Fund</label>
                                <div class="switch-wrapper">
                                    <div class="switch">
                                        <div>Simhasth Fund</div>
                                        <div>All</div>
                                        <div>Other Fund</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="review-field btn-toolbar">
                        <button type="button" id="btnSearch" class="btn btn-primary">Search</button>
                        <button type="button" id="btnReset" class="btn btn-secondary">Reset</button>
                    </div>
                </div>
                <a href="javascript:void(0);" class="close__btn" title="Close" id="closeFilter"><i class="fa fa-times"></i></a>
            </div>
        </div>

        <div id="updateFilterAjaxDataHere">
          <div class="invoice-card-wrapper">
            <div class="media-card-wrapper">
              <div class="media-card bg-light-green">
                <div class="icon-toolbar-count">
                  <span class="media-count-no"><?=(isset($dashboardKPIdata) && !empty($dashboardKPIdata) && $dashboardKPIdata[0]->total_projects!='')?$dashboardKPIdata[0]->total_projects:0?></span>
                  <i class="mdi mdi-briefcase-outline media-card-icon"></i>
                </div>
                <a href="javascript:void(0);" class="media-count-title stretched-link">
                  Total <br />Projects
                </a>
              </div>

              <div class="media-card bg-light-blue">
                <div class="icon-toolbar-count">
                  <span class="media-count-no"><?=(isset($dashboardKPIdata) && !empty($dashboardKPIdata) && $dashboardKPIdata[0]->contractors_onboarded!='')?$dashboardKPIdata[0]->contractors_onboarded:0?></span>
                  <i class="mdi mdi-account-tie-outline media-card-icon"></i>
                </div>
                <a href="javascript:void(0);" class="media-count-title stretched-link">
                  Contractors <br />Onboarded
                </a>
              </div>

              <div class="media-card bg-light-gray">

                <div class="icon-toolbar-count">
                  <span class="media-count-no"><i class="mdi mdi-currency-inr"></i> <?=(isset($dashboardKPIdata) && !empty($dashboardKPIdata) && $dashboardKPIdata[0]->total_sanctioned_amount!='')?convertToReadableFormatData($dashboardKPIdata[0]->total_sanctioned_amount):0?></span>
                  <i class="mdi mdi-cash-multiple media-card-icon"></i>
                </div>
                <a href="javascript:void(0);" class="media-count-title stretched-link">
                  Total Sanctioned <br />Amount
                </a>
              </div>

              <div class="media-card bg-color-yellow">

                <div class="icon-toolbar-count">
                  <span class="media-count-no"><?=(isset($dashboardKPIdata) && !empty($dashboardKPIdata) && $dashboardKPIdata[0]->total_invoices!='')?$dashboardKPIdata[0]->total_invoices:0?></span>
                  <i class="mdi mdi-file-document-outline media-card-icon"></i>
                </div>
                <a href="javascript:void(0);" class="media-count-title stretched-link">
                  Total Invoices <br />Raised
                </a>
              </div>

              <div class="media-card bg-light-cyan">

                <div class="icon-toolbar-count">
                  <span class="media-count-no"><i class="mdi mdi-currency-inr"></i><?=(isset($dashboardKPIdata) && !empty($dashboardKPIdata) && $dashboardKPIdata[0]->total_invoice_amount!='')?convertToReadableFormatData($dashboardKPIdata[0]->total_invoice_amount):0?></span>
                  <i class="mdi mdi-receipt-text-outline media-card-icon"></i>
                </div>
                <a href="javascript:void(0);" class="media-count-title stretched-link">
                  Total Invoice <br />Amount
                </a>
              </div>

              <div class="media-card bg-light-green-2">

                <div class="icon-toolbar-count">
                  <span class="media-count-no"><?=(isset($dashboardKPIdata) && !empty($dashboardKPIdata) && $dashboardKPIdata[0]->invoices_processed!='')?$dashboardKPIdata[0]->invoices_processed:0?></span>
                  <i class="mdi mdi-check-circle-outline media-card-icon"></i>
                </div>
                <a href="javascript:void(0);" class="media-count-title stretched-link">
                  Invoices <br />Processed
                </a>
              </div>

              <div class="media-card bg-light-green-3">

                <div class="icon-toolbar-count">
                  <span class="media-count-no"><i class="mdi mdi-currency-inr"></i><?=(isset($dashboardKPIdata) && !empty($dashboardKPIdata) && $dashboardKPIdata[0]->processing_amount!='')?convertToReadableFormatData($dashboardKPIdata[0]->processing_amount):0?></span>
                  <i class="mdi mdi-progress-clock media-card-icon"></i>
                </div>
                <a href="javascript:void(0);" class="media-count-title stretched-link">
                  Processing <br />Amount
                </a>
              </div>

              <div class="media-card bg-color-red">

                <div class="icon-toolbar-count">
                  <span class="media-count-no"><i class="mdi mdi-currency-inr"></i><?=(isset($dashboardKPIdata) && !empty($dashboardKPIdata) && $dashboardKPIdata[0]->processing_amount!='' && $dashboardKPIdata[0]->total_invoice_amount!='')?convertToReadableFormatData($dashboardKPIdata[0]->total_invoice_amount - $dashboardKPIdata[0]->processing_amount):0?></span>
                  <i class="mdi mdi-alert-circle-outline media-card-icon"></i>
                </div>
                <a href="javascript:void(0);" class="media-count-title stretched-link">
                  Pending Invoice <br />Amount
                </a>
              </div>

            </div>

          </div>

          <div class="invoice-graph-wrapper">
            <div class="row">
              <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                <div class="atr-graph-container">
                  <div id="pendingStatusChart"></div>
                </div>
              </div>
              <div class="col-lg-8 col-md-12 col-sm-12 mb-3">
                <div class="atr-graph-container">
                  <h2 class="graph-title">Agency Wise Invoice Status </h2>
                  <div id="statusBarChart"></div>
                </div>
              </div>
              <div class="col-lg-12 col-md-12 col-sm-12 mb-3">
                <div class="atr-graph-container">
                  <h2 class="graph-title">Project Wise Invoice Status </h2>
                  <div id="projectStatusBarChart"></div>
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
                <div class="invoice-table-card card " id="fullViewCard1">
                  <div class="card-header card-toolbar">
                    <h2 class="card-title">Projects where No Invoice is Raised</h2>
                    <div class="btn-header-toolbar">
                      <a href="javascript:void(0);"  class="fullscreen-btn" data-fullscreen-target="#fullViewCard1">
                        <i class="fa fa-expand-arrows-alt"></i> <span class="btn-text">Full Screen</span>
                      </a>
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive new-table-wrapper table-grid-view mobile-table-view">
                      <table class="table table-bordered table-striped progress-table text-wrap-table" id="noInvoiceRaised">
                        <thead>
                          <tr>
                            <th>Sr. No.</th>
                            <th>Department</th>
                            <th>Agency</th>
                            <th>Project</th>
                            <th>Sanction Amount</th>
                            <th>Physical Progress (Actual)</th>
                            <th>Physical Progress (Expected)</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php if(isset($projectNoInvoiceRaised) && !empty($projectNoInvoiceRaised)){
                          foreach($projectNoInvoiceRaised as $key=>$project){ ?>
                          <tr>
                            <td data-title="Sr. No."><?=$key+1?></td>
                            <td data-title="Department"><?=getAgencyNameById($project->project_department_id)?></td>
                            <td data-title="Agency"><?=getAgencyNameById($project->executing_agency_id)?></td>
                            <td data-title="Project"><?=$project->project_title?></td>
                            <td data-title="Sanction Amount"> <?=($project->agreement_amount!='' && $project->agreement_amount!==null && $project->agreement_amount > 0)?'₹ '.convertToReadableFormatData((Int)$project->agreement_amount):''?></td>
                            <td data-title="Physical Progress (Actual)"><?=($project->physical_progress!='' && $project->physical_progress > 0)?$project->physical_progress.'%':''?></td>
                            <td data-title="Physical Progress (Expected)"><?=($project->requiredPhysicalPercentage!='' && $project->requiredPhysicalPercentage > 0)?$project->requiredPhysicalPercentage.'%':''?></td>
                          </tr>

                          <?php }}else{?>
                          <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>No data found!!</td>
                            <td></td>
                            <td></td>
                            <td></td>
                          </tr>
                          <?php }?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
                <div class="invoice-table-card card" id="fullViewCard2">
                  <div class="card-header card-toolbar">
                    <h2 class="card-title">Projects where Invoice is Raised</h2>
                    <div class="btn-header-toolbar">
                      <a href="javascript:void(0);"  class="fullscreen-btn" data-fullscreen-target="#fullViewCard2">
                        <i class="fa fa-expand-arrows-alt"></i> <span class="btn-text">Full Screen</span>
                      </a>
                    </div>
                  </div>
                  <div class="card-body">
                  <div class="table-responsive new-table-wrapper table-grid-view mobile-table-view">
                    <table class="table table-bordered table-striped progress-table text-wrap-table" id="invoiceRaised">
                      <thead>
                        <tr>
                          <th>Sr. no.</th>
                          <th>Department</th>
                          <th>Agency</th>
                          <th>Project</th>
                          <th>Sanction Amount</th>
                          <th>Total Invoice Raised</th>
                          <th>Total Invoice Process</th>
                          <th>Total Pending Invoice</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if(isset($projectraisedInvoice) && !empty($projectraisedInvoice)){
                          foreach($projectraisedInvoice as $key=>$project){ ?>
                          <td data-title="Sr. no."><?=$key+1?></td>
                          <td data-title="Department"><?=getAgencyNameById($project->project_department_id)?></td>
                          <td data-title="Agency"><?=getAgencyNameById($project->executing_agency_id)?></td>
                          <td data-title="Project"><?=$project->project_title?></td>
                          <td data-title="Sanction Amount">₹ <?=convertToReadableFormatData((Int)$project->agreement_amount)?></td>
                          <td data-title="Total Invoice Raised">₹ <?=convertToReadableFormatData((Int)$project->total_invoice_amount)?></td>
                          <td data-title="Total Invoice Process">₹ <?=convertToReadableFormatData((Int)$project->total_processed_amount)?></td>
                          <td data-title="Total Pending Invoice">₹ <?=convertToReadableFormatData((Int)$project->total_invoice_amount - (Int)$project->total_processed_amount)?></td>
                        <?php  }
                        }else{?>
                        <tr>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                        </tr>
                        <?php }?>
                      </tbody>
                    </table>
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
  </main>




  <?php $this->load->view('common/dashfooter'); ?>
  <!-- JAVASCRIPT -->
  <?php $this->load->view('common/dashfoot'); ?>
  <!-- DataTables JS -->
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
  <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>
  <script>
  $(document).on('click', '.fullscreen-btn', function () {

    var $btn = $(this);
    var targetSelector = $btn.data('fullscreen-target');
    var target = document.querySelector(targetSelector);

    if (!target) return;
 
    if (!document.fullscreenElement) {
      target.requestFullscreen();

      $btn.find('i')
          .removeClass('fa-expand-arrows-alt')
          .addClass('fa-compress-arrows-alt');

      $btn.find('.btn-text').text('Exit Full Screen');
    } 
    else {
      document.exitFullscreen();
    }
  });
 
  $(document).on('fullscreenchange', function () {
    if (!document.fullscreenElement) {
      $('.fullscreen-btn').each(function () {
        $(this).find('i')
          .removeClass('fa-compress-arrows-alt')
          .addClass('fa-expand-arrows-alt');

        $(this).find('.btn-text').text('Full Screen');
      });
 
      $(window).trigger('resize');
    }
  });
</script>

<script>
$(document).ready(function() {

  $('#searchFilterBtn').click(function() {
      $('#searchFieldArea').slideDown(300);
      $(this).prop('disabled', true);
  });
  $('#searchFieldArea').on('click', '#closeFilter', function() {
      $('#searchFieldArea').slideUp(300);
      $('#searchFilterBtn').prop('disabled', false);
  });
  var pieChartData = '<?=(isset($pieChartdata) && !empty($pieChartdata))?$pieChartdata:[]?>';
  pieChartPendingProcess(JSON.parse(pieChartData));
  var agencyWiseChartdata = '<?=(isset($agencyWiseChartdata) && !empty($agencyWiseChartdata))?$agencyWiseChartdata:[]?>';
  updateAgencyWiseBarChart(JSON.parse(agencyWiseChartdata));
  var projectWiseChartdata = '<?=(isset($projectWiseChartdata) && !empty($projectWiseChartdata))?$projectWiseChartdata:[]?>';
  updateProjecrWiseBarChart(JSON.parse(projectWiseChartdata));

  $("#noInvoiceRaised").dataTable({
      "pagingType": "simple_numbers",
      paging: true,         
      lengthChange: true,  
      info: true,
      searching: true
  });
  $("#invoiceRaised").dataTable({
      "pagingType": "simple_numbers",
      paging: true,         
      lengthChange: true,  
      info: true,
      searching: true
  });

  var dropdownConfigs = {
    '#department_id': 'Select',
    '#project_districts_id':'Select'
  };
  $.each(dropdownConfigs, function(id, placeholder) {
    $(id).multiselect({
      includeSelectAllOption: true,
      enableFiltering: true,
      buttonWidth: "100%",
      nonSelectedText: placeholder,
    });
  });
});

function pieChartPendingProcess(data=[]){
   var pieOptions = {
    series: data.series, 
    chart: {
      type: 'pie',
      height: 300
    },
    labels: data.labels,
    colors: ['#ff8800ff', '#708c1bff'],
    legend: {
      position: 'bottom',
      fontSize: '13px',
      markers: {
        shape: 'square'
      }
    },
    dataLabels: {
      enabled: false
    },
    stroke: {
      width: 2,
      colors: ['#ffffff']
    }
  };

  var pendingStatusChart = new ApexCharts(
    document.querySelector("#pendingStatusChart"),
    pieOptions
  );
  pendingStatusChart.render();
}

function updateAgencyWiseBarChart(data=[]){
  var agencies = data.agencies;
  var requestData =data.requestData;
  var processedData = data.processedData;
  var barOptions = {
    series: [{
        name: 'Request',
        data: requestData
      },
      {
        name: 'Processed',
        data: processedData
      }
    ],
    chart: {
      type: 'bar',
      height: 300,
      toolbar: {
        show: true, // ✅ enable toolbar
        tools: {
          download: true, // PNG / SVG
          selection: false,
          zoom: false,
          zoomin: false,
          zoomout: false,
          pan: false,
          reset: false
        },
        export: {
          csv: {
            filename: 'agency-wise-invoice-status',
            headerCategory: 'Agency',
            headerValue: 'Value'
          },
          svg: {
            filename: 'agency-wise-invoice-status'
          },
          png: {
            filename: 'agency-wise-invoice-status'
          }
        }
      }
    },
    title: {
      text: ' ',
      align: 'center',
      style: {
        fontSize: '14px',
        fontWeight: 600
      }
    },
    colors: ['#0B5ED7', '#FD7E14'], // Request | Processed
    plotOptions: {
      bar: {
        columnWidth: '45%',
        borderRadius: 4
      }
    },
    dataLabels: {
      enabled: false
    },
    legend: {
      position: 'bottom'
    },
    xaxis: {
      categories: agencies,
      labels: {
        rotate: -20
      }
    },
    yaxis: {
      min: 0
    },
    grid: {
      strokeDashArray: 4
    }
  };
  var statusBarChart = new ApexCharts(
    document.querySelector("#statusBarChart"),
    barOptions
  );
  statusBarChart.render();
}

function updateProjecrWiseBarChart(data=[]){
  var projects =data.projects;
  // Values matched to visual pattern
  var requestData = data.requestData;
  var processedData = data.processedData;

  var barOptions = {
    series: [{
        name: 'Request',
        data: requestData
      },
      {
        name: 'Processed',
        data: processedData
      }
    ],

    chart: {
      type: 'bar',
      height: 320,
      toolbar: {
        show: true,
        tools: {
          download: true,
          selection: false,
          zoom: false,
          zoomin: false,
          zoomout: false,
          pan: false,
          reset: false
        },
        export: {
          csv: {
            filename: 'project-wise-invoice-status'
          },
          png: {
            filename: 'project-wise-invoice-status'
          },
          svg: {
            filename: 'project-wise-invoice-status'
          }
        }
      }
    },

    title: {
      text: ' ',
      align: 'center',
      style: {
        fontSize: '14px',
        fontWeight: 600
      }
    },

    colors: ['#0B5ED7', '#FD7E14'], // Request | Processed

    plotOptions: {
      bar: {
        columnWidth: '42%',
        borderRadius: 4
      }
    },
    dataLabels: {
      enabled: false
    },
    legend: {
      position: 'bottom'
    },
    xaxis: {
      categories: projects,
      labels: {
        rotate: -25
      }
    },
    yaxis: {
      min: 0
    },
    grid: {
      strokeDashArray: 4
    }
  };
  var projectChart = new ApexCharts(
    document.querySelector("#projectStatusBarChart"),
    barOptions
  );
  projectChart.render();
}

$(document).on('click','#btnSearch',function(){
  pageloadAjaxData();
})


function pageloadAjaxData() {
  var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
  loader(1);
  $.ajax({
      url: '<?= base_url("Invoice/indexListLoadAjax") ?>',
      type: 'POST',
      data: {
          mantri_approval: $('#mantri_approval').val(),
          committee_approval: $('#committee_approval').val(),
          divisional_approval: $('#divisional_approval').val(),
          project_id: $('#project_id').val(),
          department_id: $('#department_id').val(),
          project_districts_id: $('#project_districts_id').val(),
          switchValue: switchValue
      },
      success: function(response) {
          // Replace the HTML content
          $('#updateFilterAjaxDataHere').html(response);
          loader(0);
      },
  });
}
    
  </script>
</body>
</html>