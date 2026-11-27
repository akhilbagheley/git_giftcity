<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Fund Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- DataTables CSS -->
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/glightbox.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/slick.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/slick-theme.css'); ?>" rel="stylesheet" />
  <?php $this->load->view('common/dashhead'); ?>
</head>

<body class="bg-light">
  <?php $this->load->view('common/dashheader'); ?>
  <main>
    <div class="page-header-view py-2 mb-0">
      <div class="container-fluid">
        <div class="page-top-title page-header m-0">
          <h2 class="w-72"> Fund <small> (Demand | Process | UC )</small> Dashboard</h2>
          <div class="btn-toolbar">
            <a href="<?= base_url('FundDemand/FundDemandList'); ?>" class="btn btn-primary btn-sm">
              <i class="fas fa-hand-holding-usd"></i>
              <span class="btn-text">Fund Demand & Processed</span>
            </a>

            <a href="<?= base_url('ProjectFundDashboard/Utilizationcertificate'); ?>" class="btn btn-info btn-sm">
              <i class="fas fa-certificate"></i>
              <span class="btn-text">Utilization Certification</span>
            </a>

          </div>
        </div>
      </div>
    </div>

    <div class="main-body-content py-3">
      <div class="container-fluid">
        <div class="searchbar-area d-none ">
          <div class="row">
            <div class="col-lg-4 col-sm-8 col-12">
              <div class="form-group">
                <label for="department" class="form-label">Department</label>
                <select class="form-control" id="project_districts_id" name="department_id[]" multiple>
                  <!-- Dummy Static Data -->
                  <option value="1">Finance Department</option>
                  <option value="2">Human Resource (HR)</option>
                  <option value="3">Information Technology (IT)</option>
                  <option value="4">Marketing & Communications</option>
                  <option value="5">Research & Development (R&D)</option>
                </select>

              </div>
            </div>
          </div>
        </div>

        <div class="primary-fund-container simhasth-fund-dashboard___page">
          <div class="primary-fund-card">
            <h2 class="primary-fund-title"><i class="bi bi-currency-rupee"></i>Sanctioned Amount</h2>
            <div class="primary-sub-fund-card  inner-two-column clickable-card" data-type="projectSanctionAmount" data-title="Project List and Sanction Amount">
              <div class="subcard-box">
                <span class="fund-no"><?= !empty($ProjectFundSanctionedAmount->total_fund_sanctioned) ? amount_in_cr($ProjectFundSanctionedAmount->total_fund_sanctioned) : '' ?></span>
                <span class="fund-text">Amount <small>(In Cr.)</small></span>
              </div>
              <div class="subcard-box">
                <span class="fund-no"><?= !empty($ProjectFundSanctionedAmount->project_cnt) ? $ProjectFundSanctionedAmount->project_cnt : '' ?></span>
                <span class="fund-text">Projects</span>
              </div>
            </div>
          </div>
          <div class="primary-fund-card">
            <h2 class="primary-fund-title"><i class="fas fa-sync-alt"></i>Demand & Processed (In Cr.)</h2>

            <div class="primary-sub-fund-card  inner-three-column clickable-card" data-type="DemandProcessedProject" data-title="Demand & Processed">
              <div class="subcard-box bg-green-light">
                <span class="fund-no"><?= !empty($project_demand) ? amount_in_cr($project_demand) : '' ?></span>
                <span class="fund-text">Demand</span>
              </div>
               

              <div class="subcard-box bg-green-light">
                <span class="fund-no"><?= !empty($project_process) ? amount_in_cr($project_process) : '' ?></span>
                <span class="fund-text">Processed</span>
              </div>
              


              <div class="subcard-box bg-warning-light">
                <span class="fund-no"><?= !empty($project_surrender) ? amount_in_cr($project_surrender) : '' ?></span>
                <span class="fund-text">Surrender</span>
              </div>
              
            </div>
          </div>
          <div class="primary-fund-card">
            <h2 class="primary-fund-title"><i class="fas fa-sync-alt"></i>Demand & Processed (LA) (In Cr.)</h2>

            <div class="primary-sub-fund-card  inner-three-column clickable-card" data-type="DemandProcessedLA" data-title="Demand & Processed">
              
                <div class="subcard-box bg-green-light">
                <span class="fund-no"><?= !empty($la_demand) ? amount_in_cr($la_demand) : '' ?></span>
                <span class="fund-text">Demand</span>
              </div>


               <div class="subcard-box bg-green-light">
                <span class="fund-no"><?= !empty($la_process) ? amount_in_cr($la_process) : '' ?></span>
                <span class="fund-text">Processed</span>
              </div>


             
               <div class="subcard-box bg-warning-light">
                <span class="fund-no"><?= !empty($la_surrender) ? amount_in_cr($la_surrender) : '' ?></span>
                <span class="fund-text">Surrender</span>
              </div>
            </div>
          </div>
          <div class="primary-fund-card">
            <h2 class="primary-fund-title"><i class="bi bi-currency-rupee"></i>Financial Progress (In Cr.)</h2>
            <div class="primary-sub-fund-card  inner-single-column clickable-card-" data-type="FinancialProgress" data-title="Financial Progress">
              <div class="subcard-box bg-green-light">
                <span class="fund-no" id="show_tolal_financial_progress"></span>
                <span class="fund-text">Amount</span>
              </div>
            </div>
          </div>
          <div class="primary-fund-card">
            <h2 class="primary-fund-title"><i class="fas fa-certificate"></i>Utilization Certificate (In Cr.)</h2>
            <div class="primary-sub-fund-card inner-two-column  clickable-card" data-type="UtilizationCertificate" data-title="Utilization Certificate">
              <div class="subcard-box bg-green-light">
                <span class="fund-no"><?= !empty($totalUCAmount) ? amount_in_cr($totalUCAmount) : '' ?></span>
                <span class="fund-text">Received</span>
              </div>
              <div class="subcard-box bg-warning-light">
                <span class="fund-no"><?= !empty($totalUCPendingAmount) ? amount_in_cr($totalUCPendingAmount) : '' ?></span>
                <span class="fund-text">Pending</span>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
            <div class="graph-pie-card">
              <h2 class="graph-title">Demand</h2>
              <div id="demandChart"></div>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
            <div class="graph-pie-card">
              <h2 class="graph-title">Utilisation Certificate</h2>
              <div id="utilisationChart"></div>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-6 col-md-12 col-sm-12 col-12 mb-3">
            <div class="graph-pie-card">
              <h2 class="graph-title">Financial year wise fund process and pending </h2>
              <div id="fundChart"></div>
            </div>
          </div>
          <!-- ./col -->
        </div>

        <div class="dms-tab-container cs-tabs-navbar cs-dashboard-tab-warapper">
          <!-- Tabs -->
          <ul class="nav nav-tabs" id="ucDashboardTab" role="tablist">
            <li class="nav-item">
              <a class="nav-link active" id="ucTab1-tab" data-toggle="tab" href="#ucTab1" role="tab">
                <i class="fas fa-file-alt"></i> Sanctioned Fund Summary
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" id="ucTab2-tab" data-toggle="tab" href="#ucTab2" role="tab">
                <i class="fa-solid fa-photo-film"></i> Fund Processed And UC Uploded
              </a>
            </li>
          </ul>

          <!-- Tab panels -->
          <div class="tab-content p-2" id="ucDashboardTabContent">
            <div class="tab-pane fade show active mt-0" id="ucTab1" role="tabpanel">
              <div class="us-dahboard-inner-content mt-3">
                <div class="row align-items-center my-2 justify-content-end table-select-filter">
                  <div class="col-lg-6 col-sm-8 col-12">
                    <div class="filter-flex">
                      <label for="report_type_sensaction_amount" class="form-label mb-0">Select Report Type</label>
                    <div class="form-group mb-0"> 
                      <select class="form-control" id="report_type_sensaction_amount" name="report_type_sensaction_amount">
                        <option value="Department">Department Wise</option>
                        <option value="Agency">Agency Wise</option>
                        <option value="Project">Project Wise</option>
                      </select>

                    </div>
                   </div>
                  </div>
                </div>
                <div id="sensactionAmountDiv" class="table-responsive fund-table-bg table-grid-view mobile-table-view custom_scrollbar">

                </div>
              </div>
            </div>
            <div class="tab-pane fade mt-0" id="ucTab2" role="tabpanel">
              <div class="us-dahboard-inner-content mt-3">
                <div class="row align-items-center my-2 justify-content-end table-select-filter">
                  <div class="col-lg-6 col-sm-8 col-12">
                    <div class="filter-flex">
                    
                      <label for="report_type" class="form-label">Select Report Type</label>
                      <div class="form-group">
                      <select class="form-control" id="report_type" name="report_type">
                        <option value="Department">Department Wise</option>
                        <option value="Agency">Agency Wise</option>
                        <option value="Project" selected>Project Wise</option>
                      </select>
                    </div>
                    </div>
                  </div>
                </div>
                <div id="demandProcessUcDiv" class="table-responsive fund-table-bg table-grid-view mobile-table-view custom_scrollbar ">

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    </div>
  </main>


  <div class="modal simastha-modal fade" id="CommonModal" tabindex="-1" role="dialog" aria-labelledby="staticModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title" id="CommonModalTitle"></h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body table-grid-view" id="CommonModalBody">
          <div class="text-center">Loading...</div>
        </div>

      </div>
    </div>
  </div>


  <div class="modal simastha-modal fade" id="AgencyWiseSummaryModal" tabindex="-1" role="dialog" aria-labelledby="AgencyWiseSummaryLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="AgencyWiseSummaryLabel">Agency-wise Fund Demand Summary</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true" style="color:#fff;">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper">
            <table class="table table-bordered table-striped text-wrap-table mb-0">
              <thead>
                <tr>
                  <th>Sr. No.</th>
                  <th>Executive Agency</th>
                  <th>Total Demands</th>
                  <th>Total Demand Amount (₹)</th>
                  <th>Processed Amount (₹)</th>
                  <th>Pending Amount (₹)</th>
                </tr>
              </thead>
              <tbody id="agencyWiseSummaryData"></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal simastha-modal fade" id="DepartmentDemandModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Department Fund Demands</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true" style="color:#fff;">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper">
            <table class="table table-bordered table-striped text-wrap-table mb-0">
              <thead>
                <tr>
                  <th>Sr. No.</th>
                  <th>Demand Letter No</th>
                  <th>Letter Date</th>
                  <th>Letter Addressed To</th>
                  <th>Demand Amount (₹)</th>
                  <th>Processed Amount (₹)</th>
                  <th>Pending Amount (₹)</th>
                </tr>
              </thead>
              <tbody id="departmentDemandData">
                <!-- AJAX data will populate here -->
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>


 <!-- MODAL: Add Ispection Report -->
  <div class="modal simastha-modal fade" id="ucDetailsModal" tabindex="-1" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="FuncUCModalLabel">UC Details</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>

        <div class="modal-body" id="uc_details_body">

        </div>
      </div>
    </div>
  </div>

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
  <script src="<?= base_url('new_assets/js/slick.min.js'); ?>"></script>
  <script>
    let ucTab2Loaded = false;

    $('#ucTab2-tab').on('shown.bs.tab', function() {

      // Load only once
      if (!ucTab2Loaded) {
        loadDemandProcessUCData();
        ucTab2Loaded = true;
      }

      // Always adjust columns when tab becomes visible
      // setTimeout(function() {
      //   $.fn.dataTable.tables({
      //       visible: true,
      //       api: true
      //     })
      //     .columns.adjust()
      //     .fixedColumns().relayout();
      // }, 100);

    });

    function loadDemandProcessUCData() {
      var report_type = $('#report_type').val();

      $.ajax({
        url: "<?= base_url('ProjectFundDashboard/loadDemandProcessUCData') ?>",
        type: "POST",
        data: {
          report_type: report_type
        },

        success: function(response) {

          $('#demandProcessUcDiv').html(response);

          // $('#demandProcessUcDiv').html(response);

          if ($.fn.DataTable.isDataTable('#demandProcessUCTable')) {
            $('#demandProcessUCTable').DataTable().clear().destroy();
          }

          var table = $('#demandProcessUCTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            pageLength: 10,
            lengthChange: true,
            lengthMenu: [
              [10, 20, -1],
              [10, 20, "All"]
            ],
            scrollX: true,
            scrollCollapse: true,
            autoWidth: false,
            deferRender: true,
            fixedColumns: {
              leftColumns: 3,
              heightMatch: 'none'
            },
            dom: 'Blfrtip',
            buttons: [{
              extend: 'excelHtml5',
              title: 'Sanctioned_Fund_Summary',
              text: 'Export Excel',
              className: 'btn btn-success',
              exportOptions: {
                format: {
                  body: function(data, row, column, node) {
                    var $node = $(node).clone();
                    $node.find('.amount-words').remove();
                    return $node.text().trim();
                  }
                }
              }
            }],
            columnDefs: [{
                targets: 0,
                width: "50px"
              },
              {
                targets: 1,
                width: "150px"
              },
              {
                targets: 2,
                width: "150px"
              },
              {
                targets: 3,
                width: "200px"
              },
              {
                targets:'_all',
                width:"150px"
              }
            ],

            initComplete: function() {
              var api = this.api();

              $('#demandProcessUCTable').css({
                'table-layout': 'fixed',
                'width': '100%'
              });

              setTimeout(function() {
                api.columns.adjust().draw(false);
              }, 500);
            },

            drawCallback: function() {
              this.api().columns.adjust();
            }
          });


          $(window).on('resize', function() {
            setTimeout(function() {
              if ($.fn.DataTable.isDataTable('#demandProcessUCTable')) {
                table.columns.adjust().draw(false);
              }
            }, 300);
          });

          setTimeout(function() {
            var totalFinancialAmount = $('#total_financial_amount_txt').val();

            if (totalFinancialAmount) {
              $('#show_tolal_financial_progress')
                .text(parseFloat(totalFinancialAmount).toLocaleString('en-IN'));
            }
          }, 3000);

        },

        error: function() {
          $('#demandProcessUcDiv').html(
            "<div class='alert alert-danger'>Unable to load data</div>"
          );
        }
      });


    }



    function loadSensactionAmountData() {
      var report_type = $('#report_type_sensaction_amount').val();
      $.ajax({
        url: "<?= base_url('ProjectFundDashboard/loadSensactionAmountData') ?>",
        type: "POST",
        data: {
          report_type: report_type,
        },
        success: function(response) {
          $('#sensactionAmountDiv').html(response);
          $('#sanctionedTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            responsive: true,
            pageLength: 10,

            dom: 'Bfrtip', // 🔥 Button position
             language: {
            emptyTable: "No data found",
            zeroRecords: "No matching records found"
        },

            buttons: [{
              extend: 'excelHtml5',
              title: 'Sanctioned_Fund_Summary',
              text: 'Export Excel',
              className: 'btn btn-success',
              exportOptions: {
                format: {
                  body: function(data, row, column, node) {

                    // clone cell
                    var $node = $(node).clone();

                    // remove amount-words div
                    $node.find('.amount-words').remove();

                    return $node.text().trim();
                  }
                }
              }
            }]
          });
        },
        error: function() {
          $('#demandProcessUcDiv').html(
            "<div class='alert alert-danger'>Unable to load data</div>"
          );
        }
      });
    }

    $(document).on('change', '#report_type', function() {
      loadDemandProcessUCData();
    });
    $(document).on('change', '#report_type_sensaction_amount', function() {
      loadSensactionAmountData();
    });

    $(document).on('click', '.clickable-card', function() {
      let type = $(this).data('type'); // amount | project
      let title = $(this).data('title');
      // set modal title
      $('#CommonModalTitle').text(title);
      $('#CommonModalBody').html('<div class="text-center">Loading...</div>');
      $('#CommonModal').modal('show');

      $.ajax({
        url: "<?= base_url('ProjectFundDashboard/getModalData') ?>",
        type: "POST",
        data: {
          type: type,
        },
        success: function(response) {
          $('#CommonModalBody').html(response);
          $('#modalPopupTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            responsive: true,
            pageLength: 10,

            dom: 'Bfrtip', // 🔥 Button position
            buttons: [{
              extend: 'excelHtml5',
              title: 'Sanctioned_Fund_Summary',
              text: 'Export Excel',
              className: 'btn btn-success',
              exportOptions: {
                format: {
                  body: function(data, row, column, node) {

                    // clone cell
                    var $node = $(node).clone();

                    // remove amount-words div
                    $node.find('.amount-words').remove();

                    return $node.text().trim();
                  }
                }
              }
            }]
          });
        },
        error: function() {
          $('#CommonModalBody').html(
            "<div class='alert alert-danger'>Unable to load data</div>"
          );
        }
      });


    });



    $(document).on('click', '.projectWisesanctionedSummary', function() {
      let type = $(this).data('type');
      let title = $(this).data('title');
      let departmentId = $(this).data('departmentid');
      // Modal title set
      $('#CommonModalTitle').text(title);
      $('#CommonModalBody').html('<div class="text-center">Loading...</div>');
      $('#CommonModal').modal('show');

      $.ajax({
        url: "<?= base_url('ProjectFundDashboard/projectsesanctionedSummaryData') ?>",
        type: "POST",
        data: {
          type: type,
          departmentId: departmentId,
        },
        success: function(response) {
          $('#CommonModalBody').html(response);
          $('#projectsesanctionedSummaryTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            responsive: true,
            pageLength: 10,

            dom: 'Bfrtip', // 🔥 Button position
            buttons: [{
              extend: 'excelHtml5',
              title: 'Sanctioned_Fund_Summary',
              text: 'Export Excel',
              className: 'btn btn-success',
              exportOptions: {
                format: {
                  body: function(data, row, column, node) {

                    // clone cell
                    var $node = $(node).clone();

                    // remove amount-words div
                    $node.find('.amount-words').remove();

                    return $node.text().trim();
                  }
                }
              }
            }]
          });
        },
        error: function() {
          $('#CommonModalBody').html(
            "<div class='alert alert-danger'>Unable to load data</div>"
          );
        }
      });
    });

    $(document).on('click', '.projectWiseDemandProcess', function() {
      let type = $(this).data('type');
      let title = $(this).data('title');
      let departmentId = $(this).data('departmentid');
      let agencyId = $(this).data('agencyid'); // Department case me undefined hoga

      // Modal title set
      $('#CommonModalTitle').text(title);
      $('#CommonModalBody').html('<div class="text-center">Loading...</div>');
      $('#CommonModal').modal('show');

      $.ajax({
        url: "<?= base_url('ProjectFundDashboard/projectloadDemandProcessUCData') ?>",
        type: "POST",
        data: {
          type: type,
          departmentId: departmentId,
          agencyId: agencyId,
        },
        success: function(response) {
          $('#CommonModalBody').html(response);
          $('#projectdemandProcessUCTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            responsive: true,
            pageLength: 10,

            dom: 'Bfrtip', // 🔥 Button position
            buttons: [{
              extend: 'excelHtml5',
              title: 'Sanctioned_Fund_Summary',
              text: 'Export Excel',
              className: 'btn btn-success',
              exportOptions: {
                format: {
                  body: function(data, row, column, node) {

                    // clone cell
                    var $node = $(node).clone();

                    // remove amount-words div
                    $node.find('.amount-words').remove();

                    return $node.text().trim();
                  }
                }
              }
            }]
          });
        },
        error: function() {
          $('#CommonModalBody').html(
            "<div class='alert alert-danger'>Unable to load data</div>"
          );
        }
      });



      // yahan aap AJAX call bhi kar sakte ho
    });


    $(document).ready(function() {

      // ================Load Demand Process UC Data =============================
      loadDemandProcessUCData();
      loadSensactionAmountData();

      $('#sanctionedTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        responsive: true,
        pageLength: 10,

        dom: 'Bfrtip', // 🔥 Button position
        buttons: [{
          extend: 'excelHtml5',
          title: 'Sanctioned_Fund_Summary',
          text: 'Export Excel',
          className: 'btn btn-success',
          exportOptions: {
            format: {
              body: function(data, row, column, node) {

                // clone cell
                var $node = $(node).clone();

                // remove amount-words div
                $node.find('.amount-words').remove();

                return $node.text().trim();
              }
            }
          }
        }]
      });


      var dropdownConfigs = {
        '#project_districts_id': 'Select',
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
  </script>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      // Demand Chart

      var totalDemand = <?= !empty($totalDemand) ? (float)$totalDemand : 0 ?>;
      var totalProcess = <?= !empty($totalProcess) ? (float)$totalProcess : 0 ?>;
      var totalPending = <?= !empty($totalPendingProcess) ? (float)$totalPendingProcess : 0 ?>;

      var demandOptions = {
        chart: {
          type: 'pie',
          toolbar: {
            show: true
          }
        },

        series: [totalDemand, totalProcess, totalPending],

        labels: ['Demand', 'Processed', 'Pending'],

        colors: ['#1e88e5', '#2e7d32', '#d32f2f'],

        dataLabels: {
          formatter: function(val, opts) {
            let amount = opts.w.config.series[opts.seriesIndex];
            return '₹ ' + amount.toLocaleString('en-IN');
          }
        },

        tooltip: {
          y: {
            formatter: function(value) {
              return '₹ ' + value.toLocaleString('en-IN');
            }
          }
        },

        legend: {
          position: 'bottom',
          formatter: function(seriesName, opts) {
            let amount = opts.w.globals.series[opts.seriesIndex];
            return seriesName + ' - ₹ ' + amount.toLocaleString('en-IN');
          }
        }
      };

      new ApexCharts(
        document.querySelector("#demandChart"),
        demandOptions
      ).render();


      // Utilisation Certificate Chart
      var totalUCReceived = <?= !empty($totalUCAmount) ? (float)$totalUCAmount : 0 ?>;
      var totalUCPending = <?= !empty($totalUCPendingAmount) ? (float)$totalUCPendingAmount : 0 ?>;

      var utilisationOptions = {
        chart: {
          type: 'pie',
          toolbar: {
            show: true
          }
        },

        series: [totalUCReceived, totalUCPending],
        labels: ['Received', 'Pending'],
        colors: ['#aecc34', '#d32f2f'],

        dataLabels: {
          formatter: function(val, opts) {
            let amount = opts.w.config.series[opts.seriesIndex];
            return '₹ ' + amount.toLocaleString('en-IN');
          }
        },

        tooltip: {
          y: {
            formatter: function(value) {
              return '₹ ' + value.toLocaleString('en-IN');
            }
          }
        },

        legend: {
          position: 'bottom',
          formatter: function(seriesName, opts) {
            let amount = opts.w.globals.series[opts.seriesIndex];
            return seriesName + ' - ₹ ' + amount.toLocaleString('en-IN');
          }
        }
      };

      new ApexCharts(document.querySelector("#utilisationChart"), utilisationOptions).render();


      var options = {
        chart: {
          type: 'bar',
          height: 360,
          toolbar: {
            show: true
          }
        },

        plotOptions: {
          bar: {
            columnWidth: '45%',
            borderRadius: 4,
            dataLabels: {
              position: 'top'
            }
          }
        },

        dataLabels: {
          enabled: true,
          formatter: function(val) {
            return val > 0 ? formatAmount(val) : '';
          },
          offsetY: -12,
          rotate: -95,
          style: {
            fontSize: '11px',
            colors: ['#000']
          }
        },

        series: [{
            name: 'Demand',
            data: <?= json_encode($demandArr) ?>
          },
          {
            name: 'Processed',
            data: <?= json_encode($processArr) ?>
          },
          {
            name: 'Pending',
            data: <?= json_encode($pendingArr) ?>
          }
        ],

        xaxis: {
          categories: <?= json_encode($categories) ?>,
          labels: {
            rotate: -15
          }
        },

        yaxis: {
          labels: {
            formatter: formatAmount
          }
        },

        tooltip: {
          y: {
            formatter: function(val) {
              return '₹ ' + formatAmount(val);
            }
          }
        },

        legend: {
          position: 'top'
        },

        colors: ['#1e88e5', '#43a047', '#d32f2f']
      };

      var chart = new ApexCharts(
        document.querySelector("#fundChart"),
        options
      );
      chart.render();

    });


    function formatAmount(value) {
      if (value >= 10000000) {
        return (value / 10000000).toFixed(2) + ' Cr';
      } else if (value >= 100000) {
        return (value / 100000).toFixed(2) + ' L';
      } else if (value >= 1000) {
        return (value / 1000).toFixed(2) + ' K';
      } else {
        return value;
      }
    }


    $(document).on('click', '.viewAgencyWiseSummary', function() {
      const departmentId = $(this).data('department-id');
      $('#page-loader').fadeIn();

      $.ajax({
        url: "<?= base_url('FundDemand/getAgencyWiseFundDemandSummary') ?>",
        type: "POST",
        data: {
          department_id: departmentId
        },
        dataType: "json",
        success: function(response) {
          if (response.status == 1) {
            var rows = "";
            $.each(response.data, function(index, row) {

              let totalDemandAmount = parseFloat(row.total_demand_amount || 0).toLocaleString('en-US', {
                minimumFractionDigits: 2
              });
              let totalDemandAmountWords = numberToWords(row.total_demand_amount);

              let totalProcessedAmount = parseFloat(row.total_processed_amount || 0).toLocaleString('en-US', {
                minimumFractionDigits: 2
              });
              let totalProcessedAmountWords = numberToWords(row.total_processed_amount);

              let pendingAmount = parseFloat(row.pending_amount || 0).toLocaleString('en-US', {
                minimumFractionDigits: 2
              });
              let pendingAmountWords = numberToWords(row.pending_amount);

              rows += `
            <tr>
              <td data-title="Sr. No.">${index + 1}</td>
              <td data-title="Executive Agency">${row.executive_agency_name}</td>
              <td data-title="Total Demands">${row.total_demands}</td>
             	<td data-title="Total Demand Amount (₹)" class="demand-amount">${formatAmount(totalDemandAmount, totalDemandAmountWords)}</td>
              <td data-title="Processed Amount (₹)" class="demand-amount">${formatAmount(totalProcessedAmount, totalProcessedAmountWords)}</td>
              <td data-title="Pending Amount (₹)" class="demand-amount">${formatAmount(pendingAmount, pendingAmountWords)}</td>
            </tr>
          `;
            });

            $('#agencyWiseSummaryData').html(rows);
            $('#AgencyWiseSummaryModal').modal('show');
          } else {
            Swal.fire("Error", "No data found for this department.", "error");
          }
          $('#page-loader').fadeOut();
        },
        error: function(xhr, status, error) {
          Swal.fire("Error", "AJAX Error: " + error, "error");
          $('#page-loader').fadeOut();
        }
      });
    });

    $(document).on('click', '.viewDepartmentDemands', function() {
      const departmentId = $(this).data('department-id');
      $('#page-loader').fadeIn();

      $.ajax({
        url: "<?= base_url('FundDemand/getDepartmentDemandDetails') ?>",
        type: "POST",
        data: {
          department_id: departmentId
        },
        dataType: "json",
        success: function(response) {
          if (response.status == 1) {
            let rows = '';
            $.each(response.data, function(index, demand) {
              let demandAmount = parseFloat(demand.demand_amount || 0).toLocaleString('en-IN', {
                minimumFractionDigits: 2
              });
              let processedAmount = parseFloat(demand.processed_amt || 0).toLocaleString('en-IN', {
                minimumFractionDigits: 2
              });
              let pendingAmount = (parseFloat(demand.demand_amount || 0) - parseFloat(demand.processed_amt || 0)).toLocaleString('en-IN', {
                minimumFractionDigits: 2
              });

              rows += `
                        <tr>
                            <td data-title="Sr. No.">${index + 1}</td>
                            <td data-title="Demand Letter No">${demand.demand_letter_no}</td>
                            <td data-title="Letter Date">${demand.letter_date ? demand.letter_date.split(' ')[0] : ''}</td>
                            <td data-title="Letter Addressed To">${demand.letter_addressed_to}</td>
                            <td data-title="Demand Amount (₹)">₹ ${demandAmount}</td>
                            <td data-title="Processed Amount (₹)">₹ ${processedAmount}</td>
                            <td data-title="Pending Amount (₹)">₹ ${pendingAmount}</td>
                        </tr>
                    `;
            });

            $('#departmentDemandData').html(rows);
            $('#DepartmentDemandModal').modal('show');
          } else {
            Swal.fire("Error", "No demands found for this department.", "error");
          }
          $('#page-loader').fadeOut();
        },
        error: function(xhr, status, error) {
          Swal.fire("Error", "AJAX Error: " + error, "error");
          $('#page-loader').fadeOut();
        }
      });
    });


    function numberToWords(num) {
      if (num === 0) return 'zero';

      const a = ['', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten',
        'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen',
        'eighteen', 'nineteen'
      ];
      const b = ['', '', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety'];

      function twoDigitWords(n) {
        if (n < 20) return a[n];
        else return b[Math.floor(n / 10)] + (n % 10 !== 0 ? ' ' + a[n % 10] : '');
      }

      function threeDigitWords(n) {
        let word = '';
        if (Math.floor(n / 100) > 0) {
          word += a[Math.floor(n / 100)] + ' hundred ';
        }
        if (n % 100 > 0) {
          word += twoDigitWords(n % 100);
        }
        return word.trim();
      }

      let str = '';
      const crore = Math.floor(num / 10000000);
      num %= 10000000;
      const lakh = Math.floor(num / 100000);
      num %= 100000;
      const thousand = Math.floor(num / 1000);
      num %= 1000;
      const hundred = num;

      if (crore > 0) str += threeDigitWords(crore) + ' crore ';
      if (lakh > 0) str += threeDigitWords(lakh) + ' lakh ';
      if (thousand > 0) str += threeDigitWords(thousand) + ' thousand ';
      if (hundred > 0) str += threeDigitWords(hundred);

      return str.trim();
    }

    $(document).on('click', '.uc-count', function() {
      var projectId = $(this).data('projectid');
      $('#ucDetailsModal').modal('show');
      $('#uc_details_body').html('<p class="text-center">Loading...</p>');

      $.ajax({
        url: '<?= base_url("ProjectFundDashboard/getProjectWiseUCDetails") ?>', // Controller URL
        type: 'POST',
        data: {
          projectId: projectId
        },
        success: function(response) {
          $('#uc_details_body').html(response);
        },
        error: function() {
          $('#uc_details_body').html('<p class="text-danger text-center">Error loading data</p>');
        }
      });
    });
  </script>







</body>

</html>