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
            <div class="table-responsive new-table-wrapper">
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
                    <td><?=$key+1?></td>
                    <td><?=getAgencyNameById($project->project_department_id)?></td>
                    <td><?=getAgencyNameById($project->executing_agency_id)?></td>
                    <td><?=$project->project_title?></td>
                    <td> <?=($project->agreement_amount!='' && $project->agreement_amount!==null && $project->agreement_amount > 0)?'₹ '.convertToReadableFormatData((Int)$project->agreement_amount):''?></td>
                    <td><?=($project->physical_progress!='' && $project->physical_progress > 0)?$project->physical_progress.'%':''?></td>
                    <td><?=($project->requiredPhysicalPercentage!='' && $project->requiredPhysicalPercentage > 0)?$project->requiredPhysicalPercentage.'%':''?></td>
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
            <div class="table-responsive new-table-wrapper">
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
                    <td><?=$key+1?></td>
                    <td><?=getAgencyNameById($project->project_department_id)?></td>
                    <td><?=getAgencyNameById($project->executing_agency_id)?></td>
                    <td><?=$project->project_title?></td>
                    <td>₹ <?=convertToReadableFormatData((Int)$project->agreement_amount)?></td>
                    <td>₹ <?=convertToReadableFormatData((Int)$project->total_invoice_amount)?></td>
                    <td>₹ <?=convertToReadableFormatData((Int)$project->total_processed_amount)?></td>
                    <td>₹ <?=convertToReadableFormatData((Int)$project->total_invoice_amount - (Int)$project->total_processed_amount)?></td>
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

<script>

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
</script>