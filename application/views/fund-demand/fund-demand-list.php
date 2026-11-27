<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Project Fund Demand Module</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- DataTables CSS -->
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
  <?php $this->load->view('common/dashhead'); ?>

  <style>
    .multiselect-all {
      color: #000000 !important;
    }

    .multiselect-option {
      color: #000000 !important;
    }

    .bg-light-pinks,
    .bg-light-pinks * {
      background-color: #e8d1e8 !important;
      color: #a98fd5 !important;
    }
    .widget-simhasth-wrapper .card-header, .widget-simhasth-wrapper .card-body{
      padding: 10px;
    }
     .widget-simhasth-wrapper .card-toolbar .card-title i{
      margin-right: 10px;
     }
     .raised-fund-demand-list-wrapper .raise-fund-list-dashboard{
grid-template-columns: repeat(4, 1fr);
     }
  </style>
</head>

<body>
  <?php $this->load->view('common/dashheader'); ?>
  <main>
    <?php $accessModule = userPermissionAllMenue();  ?>
    <div class="page-header-view py-2 mb-3">
      <div class="container-fluid">
        <div class="page-top-title page-header m-0">
          <h2 class="ft-15">Raised Fund Demand List</h2>
          <div class="btn-toolbar">
            <?php if ($accessModule->raised_demand == 1) { ?>
              <button class="btn btn-info btn-sm addFund" data-toggle="modal" data-target="#addModal">
                <i class="fa fa-plus-circle"></i>
                <span class="btn-text">Raise Fund Demand</span>
              </button>
            <?php } ?>

            <?php if ($accessModule->process_demand == 1 || $accessModule->edit_process_demand == 1) { ?>
              <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#ProcessDemandModal">
                <i class="fa fa-cogs"></i>
                <span class="btn-text">Process Fund Demand</span>
              </button>
            <?php } ?>

            <?php if ($accessModule->demand_view_demand_summary == 1) { ?>
              <button class="btn btn-primary btn-sm viewSummary">
                <i class="fa fa-list-alt"></i>
                <span class="btn-text">View Fund Demand Summary</span>
              </button>
            <?php } ?>

            <?php if ($accessModule->view_demand == 1) { ?>
              <button class="btn btn-info btn-sm" onClick="downloadexcel();">
                <i class="fa fa-file-excel-o"></i>
                <span class="btn-text">Export Excel</span>
              </button>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
    <?php

    ?>
    <?php

    $userId = $this->session->userdata('cv_user_id');
    ?>


    <div class="container-fluid">
      <div class="main-body-content mb-3 raised-fund-demand-list-wrapper">
        <div class="card shadow rounded-4 border-none">
          <div class="card-body zoom-content p-1 monitoring-list-view">
            <?php if (!empty($this->session->flashdata('message'))) { ?>
              <div class="alert alert-primary alert-dismissable" role="alert">
                <?php echo $this->session->flashdata('message');
                unset($_SESSION['message']); ?>
              </div>
            <?php  } ?>

            <div class="widget-simhasth-wrapper">

              <div class="card custom-card mb-3">
                <div class="card-header card-toolbar">
                  <h2 class="card-title"><i class="mdi mdi-file-document-multiple"></i> Number Of Demand Raised (Project Amount)</h2>
                  <span class="dmnd-amount-value" id="totalProjectDemandCount">
                    <?= !empty($projectCount) ? $projectCount : '0' ?>
                  </span>
                </div>
                <div class="card-body">
                  <div class="primary-fund-container fund-modal-container raise-fund-list-dashboard mb-0">


                    <div class="primary-fund-card modal-card bg-green-light">
                      <span class="dmn-amount-text">
                        <i class="mdi mdi-cash-plus"></i>
                        Amount Demand Raised
                      </span>
                      <h2 class="dmnd-amount-value" id="totalProjectDemandAmount" data-demandA="<?= $projectTotalDemand ?>">
                        <?= !empty($projectTotalDemand) ? moneyFormatIndia($projectTotalDemand) : '-' ?>
                        <small><?= !empty($projectTotalDemand) ? numberToIndianWords($projectTotalDemand) : '-' ?></small>
                      </h2>
                    </div>

                    <div class="primary-fund-card modal-card bg-success-light">
                      <span class="dmn-amount-text">
                        <i class="mdi mdi-cash-check"></i>
                       Amount Issued (By UADD)
                      </span>
                      <h2 class="dmnd-amount-value" id="totalProjectProcessedAmount">
                        <?= !empty($projectTotalProcess) ? moneyFormatIndia($projectTotalProcess) : '-' ?>
                        <small><?= !empty($projectTotalProcess) ? numberToIndianWords($projectTotalProcess) : '-' ?></small>
                      </h2>
                    </div>

                    <!-- <div class="primary-fund-card modal-card bg-yellow-light">
                        <span class="dmn-amount-text">
                          <i class="mdi mdi-clock-outline"></i>
                          Amount Pending
                        </span>
                        <h2 class="dmnd-amount-value" id="totalProjectPendingAmount">
                          <?= !empty($projectPendingProcess) ? moneyFormatIndia($projectPendingProcess) : '-' ?>
                          <small><?= !empty($projectPendingProcess) ? numberToIndianWords($projectPendingProcess) : '-' ?></small>
                        </h2>
                      </div> -->

                    <div class="primary-fund-card modal-card bg-pinks-light">
                      <span class="dmn-amount-text">
                        <i class="mdi mdi-handshake"></i>
                        Amount Surrendered
                      </span>
                      <h2 class="dmnd-amount-value" id="totalProjectSurrenderAmount">
                        <?= !empty($projectTotalSurrender) ? moneyFormatIndia($projectTotalSurrender) : '-' ?>
                        <small><?= !empty($projectTotalSurrender) ? numberToIndianWords($projectTotalSurrender) : '-' ?></small>
                      </h2>
                    </div>

                    <?php $finalProjectUcAmount = $projectTotalProcess - $projectTotalSurrender; ?>
                    <div class="primary-fund-card modal-card bg-success-light">
                      <span class="dmn-amount-text">
                        <i class="mdi mdi-cash-check"></i>
                        Amount For UC
                      </span>
                      <h2 class="dmnd-amount-value" id="totalProjectUcAmount">
                        <?= ($finalProjectUcAmount > 0) ? moneyFormatIndia($finalProjectUcAmount) : '-' ?>
                        <small><?= ($finalProjectUcAmount > 0) ? numberToIndianWords($finalProjectUcAmount) : '-' ?></small>
                      </h2>
                    </div>
                  </div>
                </div>
              </div>

              <!-- <div class="primary-fund-card modal-card bg-primary-light">
                  <span class="dmn-amount-text">
                    <i class="mdi mdi-file-document-multiple"></i>
                    Number Of Demand Raised (Project Amount)
                  </span>
                  <h2 class="dmnd-amount-value mt-2" id="totalProjectDemandCount">
                    <?= !empty($projectCount) ? $projectCount : '0' ?>
                  </h2>
                </div> -->

              <div class="card custom-card mb-3">
                <div class="card-header card-toolbar">
                  <h2 class="card-title"><i class="mdi mdi-file-document-multiple"></i> Number Of Demand Raised (LA Amount)</h2>
                  <span class="dmnd-amount-value" id="totalLaDemandCount">
                    <?= !empty($laCount) ? $laCount : '0' ?>
                  </span>
                </div>
                <div class="card-body">
                  <div class="primary-fund-container fund-modal-container raise-fund-list-dashboard mb-0">

                    <div class="primary-fund-card modal-card bg-green-light">
                      <span class="dmn-amount-text">
                        <i class="mdi mdi-cash-plus"></i>
                        Amount Demand Raised
                      </span>
                      <h2 class="dmnd-amount-value" id="totalLaDemandAmount" data-demandA="<?= $laTotalDemand ?>">
                        <?= !empty($laTotalDemand) ? moneyFormatIndia($laTotalDemand) : '-' ?>
                        <small><?= !empty($laTotalDemand) ? numberToIndianWords($laTotalDemand) : '-' ?></small>
                      </h2>
                    </div>

                    <div class="primary-fund-card modal-card bg-success-light">
                      <span class="dmn-amount-text">
                        <i class="mdi mdi-cash-check"></i>
                        Amount Issued (By UADD)
                      </span>
                      <h2 class="dmnd-amount-value" id="totalLaProcessedAmount">
                        <?= !empty($laTotalProcess) ? moneyFormatIndia($laTotalProcess) : '-' ?>
                        <small><?= !empty($laTotalProcess) ? numberToIndianWords($laTotalProcess) : '-' ?></small>
                      </h2>
                    </div>

                    <!-- <div class="primary-fund-card modal-card bg-yellow-light">
                  <span class="dmn-amount-text">
                    <i class="mdi mdi-clock-outline"></i>
                    Amount Pending
                  </span>
                  <h2 class="dmnd-amount-value" id="totalLaPendingAmount">
                    <?= !empty($laPendingProcess) ? moneyFormatIndia($laPendingProcess) : '-' ?>
                    <small><?= !empty($laPendingProcess) ? numberToIndianWords($laPendingProcess) : '-' ?></small>
                  </h2>
                </div> -->

                    <div class="primary-fund-card modal-card bg-pinks-light">
                      <span class="dmn-amount-text">
                        <i class="mdi mdi-handshake"></i>
                        Amount Surrendered
                      </span>
                      <h2 class="dmnd-amount-value" id="totalLaSurrenderAmount">
                        <?= !empty($laTotalSurrender) ? moneyFormatIndia($laTotalSurrender) : '-' ?>
                        <small><?= !empty($laTotalSurrender) ? numberToIndianWords($laTotalSurrender) : '-' ?></small>
                      </h2>
                    </div>

                    <?php $finalLaUcAmount = $laTotalProcess - $laTotalSurrender; ?>
                    <div class="primary-fund-card modal-card bg-success-light">
                      <span class="dmn-amount-text">
                        <i class="mdi mdi-cash-check"></i>
                        Amount For UC
                      </span>
                      <h2 class="dmnd-amount-value" id="totalLaUcAmount">
                        <?= ($finalLaUcAmount > 0) ? moneyFormatIndia($finalLaUcAmount) : '-' ?>
                        <small><?= ($finalLaUcAmount > 0) ? numberToIndianWords($finalLaUcAmount) : '-' ?></small>
                      </h2>
                    </div>
                  </div>
                </div>
              </div>
              <!-- 
              <div class="primary-fund-container fund-modal-container raise-fund-list-dashboard mt-4">

                <div class="primary-fund-card modal-card bg-primary-light">
                  <span class="dmn-amount-text">
                    <i class="mdi mdi-file-document-multiple"></i>
                    Number Of Demand Raised (LA Amount)
                  </span>
                  <h2 class="dmnd-amount-value mt-2" id="totalLaDemandCount">
                    <//?= !empty($laCount) ? $laCount : '0' ?>
                  </h2>
                </div>


              </div> -->
            </div>


            <div class="row">
              <div class="col-lg-4 col-md-6 col-sm-6 col-12 mb-3">
                <div class="graph-pie-card">
                  <h2 class="graph-title">Demand</h2>
                  <div id="demandChart"></div>
                </div>
              </div>
              <!-- ./col -->

              <div class="col-lg-8 col-md-12 col-sm-12 col-12 mb-3">
                <div class="graph-pie-card">
                  <h2 class="graph-title">Financial year wise fund process and pending </h2>
                  <div id="fundChart"></div>
                </div>
              </div>
              <!-- ./col -->
            </div>
            <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper" id="ajaxDataTableRecord1">

              <table class="table table-bordered text-wrap-table table-striped table-hover">
                <thead>
                  <tr>
                    <th colspan="8">
                      <center>Fund Demand</center>
                    </th>
                    <th colspan="5" class="bg-light-success">
                      <center>Fund Processed</center>
                    </th>
                    <th colspan="4" class="bg-light-pinks">
                      <center>Fund Surrender</center>
                    </th>
                  </tr>
                  <tr>
                    <th>Demand ID</th>
                    <th>Amount Type</th>
                    <th>Department</th>
                    <th>Agency</th>
                    <th>No. of Projects</th>
                    <th>Demand Amt <br> (INR)</th>
                    <th>Financial Year /<br> Demand Date</th>
                    <th>Document</th>
                    <th class="bg-light-success">Processed Amt <br> (INR)</th>
                    <th class="bg-light-success">Processing <br> Date</th>
                    <th class="bg-light-success">Document</th>
                    <th class="bg-light-success">Status</th>
                    <th style="width:250px;" class="bg-light-success">Action (Edit/Del)</th>

                    <th class="bg-light-pinks">Surrender Amt <br> (INR)</th>
                    <th class="bg-light-pinks">Surrender <br> Date</th>
                    <th class="bg-light-pinks">Document</th>
                    <th style="width:250px;" class="bg-light-pinks">Action</th>
                  </tr>
                </thead>
                <tbody>

                  <?php if (!empty($DemandList)) {

                    foreach ($DemandList as $demandRow) {
                  ?>
                      <tr>
                        <td data-title="Demand ID"><?= $demandRow->demand_id ?></td>
                        <td data-title="Amount Type"><?php
                                                      if ($demandRow->project_amount_type == 1) {
                                                        echo "Project Amount";
                                                      } elseif ($demandRow->project_amount_type == 2) {
                                                        echo "LA Amount";
                                                      } else {
                                                        echo "-"; // Agar dono me se kuch na ho toh blank ya dash dikhane ke liye
                                                      }
                                                      ?></td>
                        <td data-title="Department"><?= $demandRow->department_name ?></td>
                        <td data-title="Agency"><?= $demandRow->agency_name ?></td>
                        <td data-title="No. of Projects"><a href="javascript:;" <?php if (!empty($demandRow->project_id)) { ?> class="viewSummaryProject" data-allid="<?= $demandRow->id ?>" <?php } ?>><?= !empty($demandRow->project_id) ? count(explode(",", $demandRow->project_id)) : 'Not Selected' ?></a></td>
                        <td data-title="Demand Amt (INR)">
                          <div class="amount-td-wrapper">
                            <?php if (!empty($demandRow->demand_amount)): ?>
                              <div class="amount-number">
                                <?= formatNumberIntl($demandRow->demand_amount); ?>
                              </div>
                              <div class="amount-words">
                                (<?= numberToIndianWords($demandRow->demand_amount); ?>)
                              </div>
                            <?php endif; ?>
                          </div>
                        </td>
                        <td data-title="Financial Year"><?= $demandRow->financial_year ?> <br>
                          <small><?= date("d M Y", strtotime($demandRow->letter_date)) ?></small>
                        </td>
                        <td data-title="Document">
                          <div class="tbl-btn-toolbar tooltip-toolbar">
                            <a href="<?= base_url($demandRow->letter_upload) ?>" data-title="View Document" target="_blank" class="btn-icon tooltip-text text-primary">
                              <i class="fas fa-file-pdf text-danger"></i>
                            </a>
                          </div>
                        </td>
                        <td data-title="Processed Amt (INR)">
                          <div class="amount-td-wrapper">
                            <?php if (!empty($demandRow->processed_amt)): ?>
                              <div class="amount-number">
                                <?= formatNumberIntl($demandRow->processed_amt); ?>
                              </div>
                              <div class="amount-words">
                                (<?= numberToIndianWords($demandRow->processed_amt); ?>)
                              </div>
                            <?php endif; ?>
                          </div>
                        </td>
                        <td data-title="Processing Date"><?= !empty($demandRow->processed_at) ? date("d M Y", strtotime($demandRow->processed_at)) : '' ?></td>
                        <td data-title="Processing Letter">
                          <div class="tbl-btn-toolbar tooltip-toolbar">

                            <?php if (!empty($demandRow->processing_letter_upload)) { ?>
                              <a href="<?= base_url($demandRow->processing_letter_upload) ?>" target="_blank" data-title="View Document" class="btn-icon tooltip-text text-primary"><i class="fas fa-file-pdf text-danger"></i></a><?php } ?>
                          </div>

                        </td>
                        <td data-title="Status">
                          <?php if ($demandRow->status == 1) { ?>
                            <span class="badge badge-info">Demand Raised</span>
                          <?php } else if ($demandRow->status == 2) { ?>
                            <span class="badge badge-success">Processed</span>
                          <?php } ?>
                        </td>
                        <td data-title="Action (Edit/Del)">



                          <div class="btn-toolbar tooltip-toolbar table-btn-toolbar">

                            <a href="javascript:void(0);" data-title="View Demand & Process Details" class="tooltip-text text-btn btn-icon ViewDemandProcessDetails" data-fundid="<?= $demandRow->id ?>"><i class="fas fa-eye"></i> </a><br>
                            <?php
                            if ($accessModule->edit_raise_process_demand_summary == 1) { ?>
                              <a href="javascript:void(0);" data-title="Edit Demand & Process" class="tooltip-text text-btn btn-icon editFundAndDemandBoth" data-fundid="<?= $demandRow->id ?>"><i class="fas fa-pencil"></i> </a>
                            <?php } ?>

                            <?php if ($accessModule->edit_raised_demand == 1 && $demandRow->status == 1) { ?>
                              <!-- <a href="javascript:void(0);" class="tooltip-text text-btn btn-icon editFundDemand" data-title="Edit Demand" data-fundid="<?= $demandRow->id ?>" data-toggle="modal" data-target="#addModal"><i class="fa fa-edit color_green"></i> </a> -->
                              <a href="<?= base_url('FundDemand/EditDemandDetail/' . encrypt($demandRow->id)) ?>" class="tooltip-text text-btn btn-icon" data-title="Edit Demand"><i class="fa fa-edit color_green"></i> </a>
                            <?php }
                            if ($accessModule->delete_raised_demand == 1) { ?>
                              <a href="javascript:void(0);" title="delete demand" data-title="Delete Demand" class="tooltip-text text-btn btn-icon deleteDemand" data-fundid="<?= $demandRow->id ?>"><i class="fa fa-trash color_red"></i></a>
                            <?php } ?>
                            <?php if ($accessModule->demand_view_demand_summary == 1) { ?>
                              <a class="tooltip-text btn-icon text-btn text-info" data-title="Download Report" title="Download Report" href="<?= base_url('FundDemand/FundDemandPDf?demandid=' . $demandRow->demand_id); ?>" target="_blank"><i class="fas fa-file-download"></i></a>

                            <?php } ?>



                          </div>
                        </td>
                        <td data-title="Surrender Amount">
                          <div class="amount-td-wrapper">
                            <?php if (!empty($demandRow->surrender_amt)): ?>
                              <div class="amount-number">
                                <?= formatNumberIntl($demandRow->surrender_amt); ?>
                              </div>
                              <div class="amount-words">
                                (<?= numberToIndianWords($demandRow->surrender_amt); ?>)
                              </div>
                            <?php endif; ?>
                          </div>
                        </td>
                        <td data-title="Surrender Date"><?= !empty($demandRow->surrender_date) ? date("d M Y", strtotime($demandRow->surrender_date)) : '' ?></td>
                        <td data-title="Surrender Letter">
                          <div class="tbl-btn-toolbar tooltip-toolbar">

                            <?php if (!empty($demandRow->surrender_letter_upload)) { ?>
                              <a href="<?= base_url($demandRow->surrender_letter_upload) ?>" target="_blank" data-title="View Document" class="btn-icon tooltip-text text-primary"><i class="fas fa-file-pdf text-danger"></i></a><?php } ?>
                          </div>

                        </td>
                        <td data-title="Action (Edit/Del)">



                          <div class="btn-toolbar tooltip-toolbar table-btn-toolbar">

                            <a href="javascript:void(0);" data-title="View Demand & Process Details" class="tooltip-text text-btn btn-icon ViewDemandProcessDetails" data-fundid="<?= $demandRow->id ?>"><i class="fas fa-eye"></i> </a><br>
                            <?php

                            if ($accessModule->delete_raised_demand == 1) { ?>
                              <a href="javascript:void(0);" title="delete demand" data-title="Delete Demand" class="tooltip-text text-btn btn-icon deleteDemand" data-fundid="<?= $demandRow->id ?>"><i class="fa fa-trash color_red"></i></a>
                            <?php } ?>

                            <a href="javascript:void(0);" data-title="Surrender Demand & Process Details" class="tooltip-text text-btn btn-icon SurrenderDemandProcessDetails" data-fundid="<?= $demandRow->id ?>"><i class="fa fa-handshake"></i> </a>


                          </div>
                        </td>
                      </tr>
                    <?php }
                  } else { ?>
                    <tr>
                      <td colspan="21">
                        <center> Currently, no fund demand has been raised. </center>
                      </td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- MODAL: Add Allotment -->
  </main>

  <!-- Modal -->

  <?php if ($accessModule->demand_view_demand_summary == 1) { ?>
    <div class="modal simastha-modal fade" id="FundSummaryModal" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title text-white">Fund Demand Summary</h5>
            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
          </div>
          <div class="modal-body">

            <div class="primary-fund-container fund-modal-container">
              <div class="primary-fund-card modal-card bg-primary-light">
                <span class="dmn-amount-text"><i class="mdi mdi-cash-plus"></i>Demand Amount</span>
                <h2 class="dmnd-amount-value" id="totalDemandAmountViewSummary">
                  0.00
                </h2>
              </div>
              <div class="primary-fund-card modal-card bg-success-light">
                <span class="dmn-amount-text"><i class="mdi mdi-cash-check"></i>Processed Amount</span>
                <h2 class="dmnd-amount-value" id="totalProcessedAmountViewSummary">
                  0.00
                </h2>
              </div>
              <div class="primary-fund-card modal-card bg-yellow-light">
                <span class="dmn-amount-text"><i class="mdi mdi-cash-clock"></i>Pending Amount</span>
                <h2 class="dmnd-amount-value" id="totalPendingAmountViewSummary">
                  0.00

                </h2>
              </div>
            </div>


            <div class="btn-toolbar justify-content-end mb-2">
              <?php if ($accessModule->demand_view_demand_summary == 1) { ?>
                <button class="btn btn-primary" onClick="downloadSummaryExcel()">
                  <i class="fas fa-file-excel"></i>
                  <span class="btn-text">Export Fund Demand Summary</span>
                </button>
              <?php } ?>
            </div>
            <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper">
              <table class="table table-bordered table-striped text-wrap-table" id="summaryTable">
                <thead>
                  <tr>
                    <th>S.No.</th>
                    <!-- <th>Department</th> -->
                    <th>Department (Raised By)</th>
                    <th>Agency</th>
                    <th>Total Demands Raised</th>
                    <th>Sanctioned Amount (INR)</th>
                    <th>Demand Amount (INR)</th>
                    <th>Amount Processed (INR)</th>
                    <th>Pending Amount (INR)</th>
                    <th>Surrender Amount (INR)</th>
                  </tr>
                </thead>
                <tbody id="summaryData">
                  <!-- Filled dynamically -->
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  <?php } ?>

  <div class="modal simastha-modal fade" id="projectModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title text-white">Fund Demand Summary</h5>
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <div class="modal-body">
          <div id="summaryDataProject"></div>
        </div>
      </div>
    </div>
  </div>




  <?php if ($accessModule->raised_demand == 1) {



    // Generate dropdown
    list($years, $currentFY) = getFinancialYears();
  ?>
    <div class="modal simastha-modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
      <div class="modal-dialog modal-xl modal-dialog-centered" role="document"><!-- modal-xl for extra large -->
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="addModalLabel">Raise Fund Demand</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form method="post" action="" class="needs-validation form-layout w-100" id="addForm" enctype="multipart/form-data" novalidate>
              <input type="hidden" name="fundid" id="fundid" value="">
              <div class="row">

                <div class="form-group col-md-4">
                  <label for="project_amount_type" class="form-label">Amount Type <span class="text-danger">*</span></label>
                  <select class="form-control" id="project_amount_type" name="project_amount_type" required>
                    <option value="">Select Amount Type</option>
                    <option value="1">Project Amount</option>
                    <option value="2">LA Amount</option>

                  </select>
                  <div class="invalid-feedback">Please select a Amount Type.</div>
                </div>

                <div class="form-group col-md-4">
                  <label for="department_id" class="form-label">Department <span class="text-danger">*</span></label>
                  <select class="form-control" id="department_id" name="department_id" required>
                    <option value="">Select Department</option>
                    <?php foreach ($project_data as $proj) { ?>
                      <option value="<?= $proj->agency_id ?>"><?= htmlspecialchars($proj->agency_name) ?></option>
                    <?php } ?>
                  </select>
                  <div class="invalid-feedback">Please select a Department.</div>
                </div>

                <div class="form-group col-md-4">
                  <label for="executive_agency_id" class="form-label">Executive Agency <span class="text-danger">*</span></label>
                  <select class="form-control" id="executive_agency_id" name="executive_agency_id" required>
                    <option value="">Select Agency</option>
                    <?php foreach ($agency as $row): ?>
                      <option value="<?= $row->agency_id ?>"><?= htmlspecialchars($row->agency_name) ?> </option>
                    <?php endforeach; ?>
                  </select>
                  <div class="invalid-feedback">Please select an Agency.</div>
                </div>

                <div class="form-group col-md-12">
                  <label for="project_id" class="form-label">Project (Simhasth Fund) <span class="text-danger">*</span></label>
                  <select class="form-control form-select" id="project_id" name="project_id[]" multiple onchange="loadProjectAmounts(this)">
                    <?php foreach ($projects as $off): ?>
                      <option value="<?= $off->project_id ?>"><?= htmlspecialchars($off->project_title) ?> </option>
                    <?php endforeach; ?>
                  </select>
                  <div class="invalid-feedback">Please select an Project.</div>
                </div>



                <!-- List View In Table -->
                <div class="col-lg-12">
                  <div id="projectDemandAmountContainer"> </div>
                  <div class="grid-view-tbl mt-2">
                    <table class="table table-bordered table-striped fund-demand-tbl">
                      <tr>
                        <th width="50%" class="text-right">Total Demand Amount (INR)</th>
                        <th width="50%"><input type="text" class="form-control " id="demand_amount" name="demand_amount" onkeypress="onlynumeric(event)"
                            placeholder="Enter Total Amount" required></th>
                      </tr>
                    </table>
                  </div>
                </div>



                <div class="form-group col-lg-4 col-md-6 col-sm-12">
                  <label for="financial_year" class="form-label">Financial Year <span class="text-danger">*</span></label>
                  <select class="form-control" id="financial_year" name="financial_year" required>
                    <?php foreach ($years as $fy) {
                      $selected = ($fy == $currentFY) ? 'selected' : '';
                    ?>
                      <option value="<?= $fy ?>" <?= $selected ?>><?= $fy ?> </option>
                    <?php } ?>
                  </select>
                  <div class="invalid-feedback">Please select financial year.</div>
                </div>

                <div class="form-group  col-lg-4 col-md-6 col-sm-12">
                  <label for="demand_letter_no" class="form-label">Demand Letter No. <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="demand_letter_no" name="demand_letter_no" placeholder="Enter Demand Letter no." required>
                  <div class="invalid-feedback">Please Enter Demand Letter No..</div>
                </div>

                <div class="form-group  col-lg-4 col-md-6 col-sm-12">
                  <label for="letter_date" class="form-label">Demand Letter Date <span class="text-danger">*</span></label>
                  <input type="date" class="form-control" id="letter_date" name="letter_date" placeholder="Enter Demand Letter Date" required>
                  <div class="invalid-feedback">Please Enter Demand Letter Date</div>
                </div>
                <div class="form-group  col-lg-4 col-md-6 col-sm-12">
                  <label for="letter_addressed_to" class="form-label">Letter Addressed to <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="letter_addressed_to" name="letter_addressed_to" placeholder="Enter Letter Addressed to" required>
                  <div class="invalid-feedback">Please Enter Letter Addressed to</div>
                </div>

                <div class="form-group  col-lg-4 col-md-6 col-sm-12">
                  <label for="letter_upload" class="form-label">Letter Upload <span class="text-danger">*</span></label>
                  <input type="file" class="form-control" id="letter_upload" name="letter_upload" accept="application/pdf" required>
                  <div class="invalid-feedback">Please Select File</div>
                </div>



                <div class="form-group  col-lg-4 col-md-6 col-sm-12">
                  <label for="requesting_from_department" class="form-label">Requesting to Department</label>
                  <select class="form-control" id="requesting_from_department" name="requesting_from_department" readonly>
                    <!--<option value="">Select department</option>-->
                    <?php foreach ($departmentList as $list):

                      $select = '';
                      if ($list->agency_id == 207) {
                        $select = 'selected';
                      }
                    ?>
                      <option value="<?= $list->agency_id ?>" <?= $select ?>><?= htmlspecialchars($list->agency_name) ?> </option>
                    <?php endforeach; ?>
                  </select>
                  <div class="invalid-feedback">Please select department.</div>
                </div>


                <div class="form-group col-md-12">
                  <label for="demand_remarks" class="form-label">Demand Remarks</label>
                  <textarea class="form-control" id="demand_remarks" name="demand_remarks" placeholder="Enter Demand Remarks"></textarea>
                  <div class="invalid-feedback">Please Enter Remarks</div>
                </div>


              </div> <!-- form-row -->
              <div class="btn-toolbar justify-content-end">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" id="SaveRaiseFund" class="btn btn-primary">Submit</button>
              </div>
            </form>
          </div> <!-- modal-body -->
        </div>

      </div>
    </div>
  <?php } ?>

  <?php if ($accessModule->process_demand == 1 || $accessModule->edit_process_demand == 1) { ?>
    <div class="modal simastha-modal fade" id="ProcessDemandModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
      <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <form method="post" class="needs-validation form-layout w-100" id="processForm" enctype="multipart/form-data" novalidate>
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title changeModalHeading" id="addModalLabel">Process Fund Demand</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true" style="color:#fff;">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <input type="hidden" id="fund_id" name="fund_id">
              <div class="row">
                <div class="form-group col-lg-6 col-md-8 col-sm-12 Demand_Id_div">
                  <label class="form-label">Demand Id </label>
                  <select class="form-control" id="demand_id" name="demand_id" required>
                    <option value="">Select Demand Id</option>
                    <?php foreach ($DemandListId as $demandid) { ?>
                      <option value="<?= $demandid->id ?>"><?= $demandid->demand_id ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>

              <div class="row" id="openDiv" style="display:none;">
                <div class="form-group col-lg-4 col-md-6 col-sm-12">
                  <label class="form-label">Demand Raised by </label>
                  <div class="form-control" id="demand_raised_by"></div>
                </div>

                <div class="form-group col-lg-4 col-md-6 col-sm-12">
                  <label class="form-label">Department</label>
                  <div class="form-control" id="department_id_text"></div>
                </div>

                <div class="form-group col-lg-4 col-md-6 col-sm-12">
                  <label class="form-label">Executive Agency</label>
                  <div class="form-control" id="executive_agency_id_text"></div>
                </div>

                <div class="form-group col-lg-12 col-md-12 col-sm-12" id="">
                  <label class="form-label">Project(s)</label>
                  <div class="form-control" style="height: auto;" id="project_text"></div>
                </div>




                <div class="form-group col-lg-4 col-md-6 col-sm-12">
                  <label class="form-label">Financial Year</label>
                  <div class="form-control" id="financial_year_text"></div>
                </div>

                <div class="form-group col-lg-4 col-md-6 col-sm-12">
                  <label class="form-label">Demand Letter No.</label>
                  <div class="form-control" id="demand_letter_no_text"></div>
                </div>

                <div class="form-group col-lg-4 col-md-6 col-sm-12">
                  <label class="form-label">Demand Letter Date</label>
                  <div class="form-control" id="letter_date_text"></div>
                </div>

                <div class="form-group col-lg-4 col-md-6 col-sm-12">
                  <label class="form-label">Letter Addressed To</label>
                  <div class="form-control" id="letter_addressed_to_text"></div>
                </div>



                <div class="form-group col-lg-4 col-md-6 col-sm-12">
                  <label class="form-label">Requesting to Department </label>
                  <div class="form-control" id="requesting_from_department_text"></div>
                </div>

                <div class="form-group col-lg-4 col-md-6 col-sm-12">
                  <label class="form-label">Uploaded Document</label>
                  <input type="file" class="form-control" id="letter_upload" name="letter_upload" accept="application/pdf" required>
                  <div class="invalid-feedback">Please Select File</div>
                  <a href="javascript:void(0);" id="letter_upload_text" target="_blank"><small>View Uploaded Document</small></a>
                </div>

                <div class="form-group col-md-12">
                  <label class="form-label">Demand Remarks</label>
                  <div class="form-control" style="height: auto; min-height: 60px;" id="demand_remarks_text"></div>
                </div>

                <div class="col-lg-12">
                  <div class="list-view-card mb-2">
                    <div class="list-header-card">
                      <h3 class="list-card-title">Process Demand Field</h3>
                    </div>
                    <div class="list-card-body">
                      <div class="row">
                        <!-- NEW PROCESSING FIELDS -->
                        <div class="form-group col-lg-4 col-md-6 col-sm-12">
                          <label class="form-label">Processing Letter Ref No. <span class="text-danger">*</span></label>
                          <input type="text" class="form-control" id="processing_letter_ref_no" name="processing_letter_ref_no" required>
                        </div>
                        <!-- #region -->

                        <div class="form-group col-lg-4 col-md-6 col-sm-12">
                          <label for="process_letter_date" class="form-label">Processing Letter Date <span class="text-danger">*</span></label>
                          <input type="date" class="form-control" id="process_letter_date" name="process_letter_date" placeholder="Enter Processing Letter Date" required>
                          <div class="invalid-feedback">Please Enter Processing Letter Date</div>
                        </div>


                        <div class="form-group col-lg-4 col-md-6 col-sm-12">
                          <label class="form-label">Processing Letter Upload (PDF) <span class="text-danger">*</span></label>
                          <input type="file" class="form-control" id="procesing_letter_upload" name="procesing_letter_upload" accept="application/pdf">
                          <input type="hidden" name="hidden_procesing_letter_upload" id="hidden_procesing_letter_upload" value="">
                          <a href="javascript:void(0);" id="procesing_letter_upload_text" target="_blank"><small>View Uploaded Document</small></a>
                        </div>

                        <div class="form-group col-lg-12 col-md-12 col-sm-12">
                          <label class="form-label">Processed Remarks </label>
                          <textarea class="form-control" id="processed_remarks" name="processed_remarks"></textarea>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-lg-12">
                  <div id="projectDemandProcessAmountContainer"></div>
                  <div class="grid-view-tbl mt-2">
                    <table class="table table-bordered table-striped">
                      <tr>
                        <th width="40%" class="text-right">Total Demand Amount (INR)</th>
                        <th width="30%"><input type="text" step="0.01" class="form-control" id="demand_amount" name="demand_amount" onkeypress="onlynumeric(event)" required></th>
                        <th width="30%"> <input type="text" step="0.01" class="form-control" id="processed_amt" name="processed_amt" onkeypress="onlynumeric(event)" required></th>
                      </tr>
                    </table>
                  </div>
                </div>

              </div> <!-- form-row -->

              <div class="btn-toolbar justify-content-end">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" id="UpdateProcessDemand" class="btn btn-primary">Process Fund Demand</button>
              </div>
            </div> <!-- modal-body -->
          </div>
        </form>
      </div>
    </div>
  <?php } ?>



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
            <table class="table table-bordered table-striped text-wrap-table">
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
            <table class="table table-bordered table-striped text-wrap-table">
              <thead>
                <tr>
                  <th>Sr. No.</th>
                  <th>Agency</th>
                  <th>Demand Letter No</th>
                  <th>Letter Date</th>
                  <th>Letter Addressed To</th>
                  <th>Demand Amount (₹)</th>
                  <th>Processed Amount (₹)</th>
                  <th>Pending Amount (₹)</th>
                  <th>Surrender Amount (₹)</th>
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


  <div class="modal simastha-modal fade" id="ViewDemandProcessModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">View Demand & Process Details</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true" style="color:#fff;">&times;</span>
          </button>
        </div>

        <div class="modal-body">
          <div id="ViewdemandProcessContent">
            <div class="text-center">Loading...</div>
          </div>
        </div>

      </div>
    </div>
  </div>



  <div class="modal simastha-modal fade" id="EditDemandProcessModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">Edit Demand & Process Details</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true" style="color:#fff;">&times;</span>
          </button>
        </div>

        <div class="modal-body">
          <div id="EditdemandProcessContent">
            <div class="text-center">Loading...</div>
          </div>
        </div>

      </div>
    </div>
  </div>


  <div class="modal simastha-modal fade" id="SurrenderDemandProcessModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">Surrender Demand & Process Details</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true" style="color:#fff;">&times;</span>
          </button>
        </div>

        <div class="modal-body">
          <div id="SurrenderdemandProcessContent">
            <div class="text-center">Loading...</div>
          </div>
        </div>

      </div>
    </div>
  </div>


  </div>

  </div>
  </div>
  </div>




  <?php $this->load->view('common/dashfooter'); ?>
  <!-- JAVASCRIPT -->
  <?php $this->load->view('common/dashfoot'); ?>
  <!-- DataTables JS -->
  <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
  <!-- DataTables Buttons extension -->
  <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
  <script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
  <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>


  <script>
    document.getElementById('demand_amount').addEventListener('input', function() {
      this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');
    });
    document.getElementById('processed_amt').addEventListener('input', function() {
      this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');
    });

    $(document).on("click", ".ViewDemandProcessDetails", function() {
      let fundId = $(this).data("fundid");
      $("#ViewDemandProcessModal").modal("show");
      $("#ViewdemandProcessContent").html('<div class="text-center">Loading...</div>');
      $.ajax({
        url: "<?= base_url('FundDemand/ViewDemandProcessDetails') ?>",
        type: "POST",
        data: {
          fundId: fundId
        },
        success: function(res) {
          $("#ViewdemandProcessContent").html(res);
          $("#ViewDemandProcessForm").find("input, select, textarea, button").prop("disabled", true);

        },
        error: function() {
          $("#ViewdemandProcessContent").html(
            '<div class="alert alert-danger">Something went wrong.</div>'
          );
        }
      });
    });

    $(document).on("click", ".editFundAndDemandBoth", function() {
      let fundId = $(this).data("fundid");
      $("#EditDemandProcessModal").modal("show");
      $("#EditdemandProcessContent").html('<div class="text-center">Loading...</div>');
      $.ajax({
        url: "<?= base_url('FundDemand/EditDemandAndProcessDetails') ?>",
        type: "POST",
        data: {
          fundId: fundId
        },
        success: function(res) {
          $("#EditdemandProcessContent").html(res);
          $('#EditRaiseAndProcessDemandForm #project_id').multiselect({
            includeSelectAllOption: true,
            enableFiltering: true,
            enableCaseInsensitiveFiltering: true,
            buttonWidth: '100%',
            nonSelectedText: 'Select Project',
            allSelectedText: 'All Selected',
            nSelectedText: 'selected'
          });
        },
        error: function() {
          $("#EditdemandProcessContent").html(
            '<div class="alert alert-danger">Something went wrong.</div>'
          );
        }
      });
    });

    $(document).on("click", ".SurrenderDemandProcessDetails", function() {
      let fundId = $(this).data("fundid");
      $("#SurrenderDemandProcessModal").modal("show");
      $("#SurrenderdemandProcessContent").html('<div class="text-center">Loading...</div>');
      $.ajax({
        url: "<?= base_url('FundDemand/SurrenderDemandProcessDetails') ?>",
        type: "POST",
        data: {
          fundId: fundId
        },
        success: function(res) {
          $("#SurrenderdemandProcessContent").html(res);
          $("#SurrenderDemandProcessForm").find("input, select, textarea, button").prop("disabled", true);
          $("#SurrenderDemandProcessForm").find("#fund_demand_id,.project_wise_fund_demand_process_id,.project_ids_selected,#surrender_letter_ref_no, #surrender_letter_date, #surrender_letter_upload, #surrender_remarks,.project_surrender_amount,#surrender_amt,#surrenderAmountSubmit").prop("disabled", false);

        },
        error: function() {
          $("#SurrenderdemandProcessContent").html(
            '<div class="alert alert-danger">Something went wrong.</div>'
          );
        }
      });
    });



    function GetProjectFundDemandBothEditDetail(fundid = null) {
      let demand_id = fundid ? fundid : $("#demand_id").val();
      if (!demand_id) {
        $("#projectDemandProcessAmountBothEditContainer").html("");
        return;
      }
      $.ajax({
        url: "<?= base_url('FundDemand/GetProjectFundDemandDetail') ?>",
        type: "POST",
        data: {
          fundid: demand_id,
          type: 'both'
        },
        dataType: "html",
        success: function(response) {
          $("#projectDemandProcessAmountBothEditContainer").html(response);
        }
      });
    }


    function GetProjectFundDemandDetail(fundid = null) {

      let demand_id = fundid ? fundid : $("#demand_id").val();
      if (!demand_id) {
        $("#projectDemandProcessAmountContainer").html("");
        return;
      }
      $.ajax({
        url: "<?= base_url('FundDemand/GetProjectFundDemandDetail') ?>",
        type: "POST",
        data: {
          fundid: demand_id
        },
        dataType: "html",
        success: function(response) {
          $("#projectDemandProcessAmountContainer").html(response);

        }
      });
    }

    function loadProjectAmounts(el) {
      let project_ids = $(el).val(); // <-- this se value     
      if (!project_ids || project_ids.length === 0) {
        $("#projectDemandAmountContainer").html("");
        return;
      }
      $.ajax({
        url: "<?= base_url('FundDemand/getProjectDetails') ?>",
        type: "POST",
        data: {
          type: 'Add',
          project_ids: project_ids
        },
        dataType: "html",
        success: function(response) {
          $('#projectDemandAmountContainer').html(response);

        }
      });
    }

    function AddNewloadProjectAmounts(el) {
      let project_ids = $(el).val(); // <-- this se value     
      let fundid = $(el).closest('form').find('input[name="fund_demand_id"]').val();
      if (!fundid) {
        $("#projectDemandProcessAmountBothEditContainer").html("");
        return;
      }
      $.ajax({
        url: "<?= base_url('FundDemand/GetProjectFundDemandDetail') ?>",
        type: "POST",
        data: {
          project_ids: project_ids,
          fundid: fundid,
          type: 'both'
        },
        dataType: "html",
        success: function(response) {
          $("#projectDemandProcessAmountBothEditContainer").html(response);
        }
      });
    }

    function calculateTotalDemand(inputElement) {
      let total = 0;
      let formId = $(inputElement).closest("form").attr("id");
      $(".project_demand_amount").each(function() {
        let val = $(this).val().trim();

        if (val !== "" && !isNaN(val)) {
          total += parseFloat(val);
        }
      });

      // total को main demand_amount input में set करो
      //$("#demand_amount").val(total);
      $("#" + formId + " #demand_amount").val(total);
    }


    function calculateTotalProcess(inputElement) {
      let total = 0;
      let formId = $(inputElement).closest("form").attr("id");
      // सभी demand amount inputs की value लो
      $(".project_process_amount").each(function() {
        let val = $(this).val().trim();

        if (val !== "" && !isNaN(val)) {
          total += parseFloat(val);
        }
      });

      //  $("#processed_amt").val(total);
      $("#" + formId + " #processed_amt").val(total);

    }

    function calculateTotalSurrender(inputElement) {
      let total = 0;
      let formId = $(inputElement).closest("form").attr("id");
      // सभी Surrender amount inputs की value लो
      $(".project_surrender_amount").each(function() {
        let val = $(this).val().trim();

        if (val !== "" && !isNaN(val)) {
          total += parseFloat(val);
        }
      });

      //  $("#processed_amt").val(total);
      $("#" + formId + " #surrender_amt").val(total);

    }





    $(document).ready(function() {
      //  $("#project_id").select2();


      $(document).on('click', '.deleteDemand', function(e) {
        e.preventDefault();
        var fundid = $(this).data('fundid');
        swal({
          title: 'Are you sure you want to delete?',
          text: "",
          type: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#3085d6',
          confirmButtonText: 'Delete'
        }).then((result) => {
          if (result.value) {
            $.ajax({
              url: "<?= base_url('FundDemand/deleteFundDemand') ?>",
              type: "POST",
              data: {
                fundid: fundid
              },
              dataType: "json",
              success: function(response) {
                if (response.status == 1) {
                  Swal.fire('Deleted!', 'Fund Demand has been deleted.', 'success');
                  setTimeout(function() {
                    location.reload();
                  }, 1000);
                } else {
                  Swal.fire('Error', response.message || 'Delete failed.', 'error');
                }
              },
              error: function(xhr, status, error) {
                Swal.fire('Error', 'AJAX Error: ' + error, 'error');
              }
            });
          }
        })
      });
    });


    $(document).ready(function() {

      const dropdownConfigs = {
        '#dpt_id': 'Select Department',
        '#project_id': 'Select Project'
      };

      $.each(dropdownConfigs, function(id, placeholder) {
        $(id).multiselect({
          includeSelectAllOption: true,
          enableFiltering: true,
          enableCaseInsensitiveFiltering: true,
          buttonWidth: '100%',
          nonSelectedText: placeholder,
          allSelectedText: 'All Selected',
          nSelectedText: 'selected'
        });
      });




      $("#demand_id").change(function() {

        let fundid = $(this).val();
        let formId = $(this).closest("form").attr("id"); // 🔥 IMPORTANT

        if (fundid) {
          loadDemandDetail(fundid, formId);
        }
      });



      $(".addFund").click(function() {
        $("#fundid").val('');
        $("#addForm")[0].reset();
      });

    });


    $("#department_id").change(function() {
      var dpt_id = $('#department_id').val();
      var dep_type = 'department';
      $.ajax({
        type: "POST",
        url: "<?= base_url('FundDemand/get_project_list'); ?>",
        data: {
          dpt_id: dpt_id,
          // dep_type: dep_type,
          '<?= $this->security->get_csrf_token_name(); ?>': "<?= $this->security->get_csrf_hash(); ?>"
        },
        success: function(response) {
          $('#project_id').html(response);
          $('#project_id').multiselect('rebuild');
        }
      });
    });
  </script>

  <script>
    $(document).ready(function() {
      $('#SaveRaiseFund').on('click', function(e) {
        var project_amount_type = $('#project_amount_type').val();
        var department_id = $('#department_id').val();
        var demand_amount = $('#demand_amount').val();
        var demand_letter_no = $('#demand_letter_no').val();
        var letter_date = $('#letter_date').val();
        var letter_addressed_to = $('#letter_addressed_to').val();
        var requesting_from_department = $('#requesting_from_department').val();
        var financial_year = $('#financial_year').val();
        var demand_amount = parseFloat($('#demand_amount').val()) || 0;

        var total = 0;
        var invalidAmount = false;

        $(".project_demand_amount").each(function() {
          var val = $(this).val().trim();

          // empty ya non-numeric skip
          if (val === "" || isNaN(val)) {
            return;
          }

          val = parseFloat(val);

          //  validation: amount must be > 0
          if (val <= 0) {
            invalidAmount = true;
            return false; // break loop
          }

          total += val;
        });

        if (!project_amount_type) {
          Swal.fire('Error', 'Please select a Amount Type', 'error');
          return;
        }

        if (!department_id) {
          Swal.fire('Error', 'Please select a department', 'error');
          return;
        }

        if (!demand_amount) {
          Swal.fire('Error', 'Please enter demand amount', 'error');
          return;
        }

        if (invalidAmount) {
          Swal.fire('Error', 'Project demand amount must be greater than 0', 'error');
          return;
        }

        if (total !== demand_amount) {

          Swal.fire('Error', "Total Project Demand Amount  must be equal to Total Demand Amount ", 'error');
          return; // Stop form submit
        }
        if (!financial_year) {
          Swal.fire('Error', 'Please select financial year', 'error');
          return;
        }
        if (!demand_letter_no) {
          Swal.fire('Error', 'Please enter demand letter no.', 'error');
          return;
        }
        if (!letter_date) {
          Swal.fire('Error', 'Please select letter date', 'error');
          return;
        }
        if (!letter_addressed_to) {
          Swal.fire('Error', 'Please enter letter addressed to', 'error');
          return;
        }
        if (!requesting_from_department) {
          Swal.fire('Error', 'Please select requesting from department', 'error');
          return;
        }

        var form = $('#addForm')[0];
        var formData = new FormData(form);

        $.ajax({
          url: "<?= base_url('FundDemand/addFundDeamand') ?>",
          type: 'POST',
          data: formData,
          dataType: 'json',
          processData: false,
          contentType: false,
          beforeSend: function() {
            $(form).find('button[type="submit"]').prop('disabled', true).text('Saving...');
          },
          success: function(response) {
            if (response.status == '1') {
              $('#addModal').modal('hide');
              $(form)[0].reset();
              Swal.fire('Success', 'Fund demand saved successfully!', 'success');
              setTimeout(function() {
                location.reload();
              }, 1000);
            } else {
              Swal.fire('Error', response.message || 'Something went wrong!', 'error');
            }
          },
          error: function(xhr, status, error) {
            Swal.fire('Error', 'AJAX error: ' + error, 'error');
          },
          complete: function() {
            $(form).find('button[type="button"]').prop('disabled', false).text('Submit');
          }
        });
      });


      $('#UpdateProcessDemand').on('click', function(e) {
        var process_letter_date = $('#process_letter_date').val();
        var processing_letter_ref_no = $('#processing_letter_ref_no').val();
        var processed_amt = parseFloat($('#processed_amt').val()); // FIXED
        var demand_letter_no = $('#demand_letter_no').val();
        var letter_date = $('#letter_date').val();
        var letter_addressed_to = $('#letter_addressed_to').val();
        var requesting_from_department = $('#requesting_from_department').val();
        var hidden_procesing_letter_upload = $('#hidden_procesing_letter_upload').val();


        var total = 0;
        $(".project_process_amount").each(function() {
          var val = $(this).val().trim();

          if (val !== "" && !isNaN(val)) {
            total += parseFloat(val);
          }
        });

        if (!processing_letter_ref_no) {
          Swal.fire('Error', 'Please enter processing letter ref no', 'error');
          return;
        }
        if (!process_letter_date) {
          Swal.fire('Error', 'Please enter processing letter Date', 'error');
          return;
        }
        if (!processed_amt) {
          Swal.fire('Error', 'Please enter Process amount', 'error');
          return;
        }

        if (total !== processed_amt) {
          Swal.fire('Error', "Total Project Process Amount  must be equal to Total Process Amount ", 'error');
          return; // Stop form submit
        }

        var fileInput = $('#procesing_letter_upload')[0];
        if (hidden_procesing_letter_upload == '') {
          if (fileInput.files.length === 0) {
            Swal.fire('Error', 'Please upload processing letter (PDF)', 'error');
            return;
          }
        }


        var form = $('#processForm')[0];
        var formData = new FormData(form);

        $.ajax({
          url: "<?= base_url('FundDemand/ProcessedFundDeamandAmount') ?>",
          type: 'POST',
          data: formData,
          dataType: 'json',
          processData: false,
          contentType: false,
          beforeSend: function() {
            $(form).find('button[type="submit"]').prop('disabled', true).text('Saving...');
          },
          success: function(response) {
            if (response.status == '1') {
              $('#addModal').modal('hide');
              $(form)[0].reset();
              Swal.fire('Success', 'Fund demand proceesed successfully!', 'success');
              setTimeout(function() {
                location.reload();
              }, 1000);
            } else {
              Swal.fire('Error', response.message || 'Something went wrong!', 'error');
            }
            $(form).find('button[type="button"]').prop('disabled', false).text('Submit');
          },
          error: function(xhr, status, error) {
            Swal.fire('Error', 'AJAX error: ' + error, 'error');
          },
          complete: function() {
            $(form).find('button[type="button"]').prop('disabled', false).text('Submit');
          }
        });
      });

      $(document).on("click", "#EditRaiseAndProcessDemand", function() {

        const form = $("#EditRaiseAndProcessDemandForm");

        var processing_letter_ref_no = form.find('#processing_letter_ref_no').val();
        var process_letter_date = form.find('#process_letter_date').val();
        var processed_amt = form.find('#processed_amt').val();
        var demand_letter_no = form.find('#demand_letter_no').val();
        var letter_date = form.find('#letter_date').val();
        var letter_addressed_to = form.find('#letter_addressed_to').val();
        var requesting_from_department = form.find('#requesting_from_department').val();

        if (!processing_letter_ref_no) {
          Swal.fire('Error', 'Please enter processing letter ref no', 'error');
          return;
        }
        if (!process_letter_date) {
          Swal.fire('Error', 'Please enter processing letter Date', 'error');
          return;
        }

        if (!processed_amt) {
          Swal.fire('Error', 'Please enter processed amount', 'error');
          return;
        }
        var formSubmit = $('#EditRaiseAndProcessDemandForm')[0];
        var formData = new FormData(formSubmit);

        $.ajax({
          url: "<?= base_url('FundDemand/EditRaiseAndProcessDemand') ?>",
          type: 'POST',
          data: formData,
          dataType: 'json',
          processData: false,
          contentType: false,
          beforeSend: function() {
            $(form).find('button[type="submit"]').prop('disabled', true).text('Saving...');
          },
          success: function(response) {
            if (response.status == '1') {
              $('#addModal').modal('hide');
              $(form)[0].reset();
              Swal.fire('Success', 'Fund demand proceesed successfully!', 'success');
              setTimeout(function() {
                window.location.href = window.location.href; // Same URL reload
              }, 1000);
            } else {
              Swal.fire('Error', response.message || 'Something went wrong!', 'error');
            }
            $(form).find('button[type="button"]').prop('disabled', false).text('Submit');
          },
          error: function(xhr, status, error) {
            Swal.fire('Error', 'AJAX error: ' + error, 'error');
          },
          complete: function() {
            $(form).find('button[type="button"]').prop('disabled', false).text('Submit');
          }
        });
      });

    });


    $(document).on('click', '.viewSummary', function(e) {
      e.preventDefault();
      $('#page-loader').fadeIn();
      $.ajax({
        url: "<?= base_url('FundDemand/getFundDemandSummary') ?>",
        type: "GET",
        dataType: "json",
        success: function(response) {
          if (response.status == 1) {
            var rows = "";
            let totalDemandAmountForPt = 0;
            let totalProcessedAmountForPt = 0;
            let totalPendingAmount = 0;
            $.each(response.data, function(index, row) {

              let totalSanctionedAmount = parseFloat(row.total_sanctioned_amount || 0).toLocaleString('en-US', {
                minimumFractionDigits: 2
              });
              let totalSanctionedAmountWords = numberToWords(row.total_sanctioned_amount);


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

              let totalSurrenderAmount = parseFloat(row.total_surrender_amount || 0).toLocaleString('en-US', {
                minimumFractionDigits: 2
              });
              let totalSurrenderAmountWords = numberToWords(row.total_surrender_amount);


              let pendingAmountWords = numberToWords(row.pending_amount);
              totalDemandAmountForPt += parseFloat(row.total_demand_amount) || 0;
              totalProcessedAmountForPt += parseFloat(row.total_processed_amount) || 0;
              totalPendingAmount += parseFloat(row.pending_amount) || 0;
              rows += `
							 <tr>
								<td data-title="Sr. No.">${index + 1}</td>
								<td data-title="Department (Raised By)">${row.fund_rase_department}</td>
                 <td data-title="Agency" class="text-primary viewAgencyWiseSummary" style="cursor:pointer;" 
                    data-department-id="${row.department_id}">
                   <b> ${row.total_agencies}</b>
                </td>
								<td data-title="Total Demands Raised" class="text-primary viewDepartmentDemands" style="cursor:pointer;" 
                    data-department-id="${row.department_id}">
                    <b>${row.total_demands}</b>
                </td>
								<td data-title="Sanctioned Amount (INR)" class="demand-amount">${formatAmount(totalSanctionedAmount, totalSanctionedAmountWords)}</td>
								<td data-title="Demand Amount (INR)" class="demand-amount">${formatAmount(totalDemandAmount, totalDemandAmountWords)}</td>
								<td data-title="Amount Processed (INR)" class="demand-amount">${formatAmount(totalProcessedAmount, totalProcessedAmountWords)}</td>
								<td data-title="Pending Amount (INR)" class="demand-amount">${formatAmount(pendingAmount, pendingAmountWords)}</td>
								<td data-title="Pending Amount (INR)" class="demand-amount">${formatAmount(totalSurrenderAmount, totalSurrenderAmountWords)}</td>
							</tr>
						`;
            });
            $("#summaryData").html(rows);
            let inWordsDemand = ucwords(numberToWords(totalDemandAmountForPt.toFixed(2)));
            let inWordsDemandProcessed = ucwords(numberToWords(totalProcessedAmountForPt.toFixed(2)));
            let inWordsDemandPending = ucwords(numberToWords(totalPendingAmount.toFixed(2)));

            // Indian comma format
            let formattedDemand = parseFloat(totalDemandAmountForPt).toLocaleString('en-US', {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
            });
            let formattedProcessed = parseFloat(totalProcessedAmountForPt).toLocaleString('en-US', {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
            });
            let formattedPending = parseFloat(totalPendingAmount).toLocaleString('en-US', {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
            });

            $("#totalDemandAmountViewSummary").html(
              formattedDemand +
              ' <small>(' + inWordsDemand + ')</small>'
            );

            $("#totalProcessedAmountViewSummary").html(
              formattedProcessed +
              ' <small>(' + inWordsDemandProcessed + ')</small>'
            );

            $("#totalPendingAmountViewSummary").html(
              formattedPending +
              ' <small>(' + inWordsDemandPending + ')</small>'
            );

            $("#FundSummaryModal").modal("show");
          } else {
            Swal.fire("Error", "Unable to fetch summary", "error");
          }
          $('#page-loader').fadeOut();
        },
        error: function(xhr, status, error) {
          Swal.fire("Error", "AJAX Error: " + error, "error");
          $('#page-loader').fadeOut();
        }
      });
    });

    function ucwords(str) {
      return str.toLowerCase().replace(/\b[a-z]/g, function(letter) {
        return letter.toUpperCase();
      });
    }

    function formatAmount(value, words) {
      if (parseFloat(value) === 0 || value === null || value === "") {
        return ""; // blank return karega
      }
      return `<div class="amount-td-wrapper">
    <div class="amount-number">
      ${value}
    </div>
    <div class="amount-words">
      (${words})
    </div>
  </div>`;
    }


    $(document).on('click', '.viewSummaryProject', function(e) {
      e.preventDefault();
      $('#page-loader').fadeIn();
      var demand_id = $(this).data('allid');
      $.ajax({
        url: "<?= base_url('FundDemand/GetProjectFundDemandDetail') ?>",
        type: "POST",
        data: {
          fundid: demand_id,
          type: 'both'
        },
        dataType: "html",
        success: function(response) {
          $("#summaryDataProject").html(response);
          $("#summaryDataProject").find("input").prop("disabled", true);
          $("#projectModal").modal("show");
          $('#page-loader').fadeOut();
        },
        error: function(xhr, status, error) {
          Swal.fire("Error", "AJAX Error: " + error, "error");
          $('#page-loader').fadeOut();
        }
      });
    });


    function downloadexcel() {
      var url = "<?php echo base_url('FundDemand/fundExportExcel?dpt_id='); ?>";
      window.open(url, '_blank');
    }

    function downloadSummaryExcel() {
      var url = "<?php echo base_url('FundDemand/getFundDemandSummaryExcel'); ?>";
      window.open(url, '_blank');
    }
  </script>
  <script>
    $(document).ready(function() {
      // Format demand amounts
      $('.demand-amount').each(function() {
        var val = parseFloat($(this).text());
        if (!isNaN(val)) {
          $(this).text(val.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
          }));
        }
      });

      // Format processed amounts
      $('.processed-amount').each(function() {
        var val = parseFloat($(this).text());
        if (!isNaN(val)) {
          $(this).text(val.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
          }));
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

    function loadDemandDetail(fundid, formId) {
      $('#page-loader').fadeIn();
      $.ajax({
        url: "<?= base_url('FundDemand/GetFundDemandDetail') ?>",
        type: "POST",
        data: {
          fundid: fundid
        },
        dataType: "json",
        success: function(data) {
          $("#fund_id").val(data.id);
          $("#openDiv").show();
          $("#" + formId + " #department_id_text").html(data.department_name || 'Not selected');
          $("#" + formId + " #executive_agency_id_text").html(data.agency_name || '');
          $("#" + formId + " #project_text").html(data.project_titles || 'Not selected');
          $("#" + formId + " #demand_amount_text").html(data.demand_amount);
          $("#" + formId + " #demand_amount").val(data.demand_amount);
          $("#" + formId + " #demand_letter_no_text").html(data.demand_letter_no);
          $("#" + formId + " #letter_date_text").html(data.letter_date);
          $("#" + formId + " #letter_addressed_to_text").html(data.letter_addressed_to);
          $("#" + formId + " #demand_remarks_text").html(data.demand_remarks);
          $("#" + formId + " #financial_year_text").html(data.financial_year);
          $("#" + formId + " #requesting_from_department_text").html(data.requestFrom);

          var user_full_name = data.user_full_name + ' ' + data.user_name;
          var urlPfd = "<?= base_url(); ?>" + data.letter_upload;

          $("#" + formId + " #demand_raised_by").html(data.user_full_name);
          $("#" + formId + " #letter_upload_text").attr('href', urlPfd);


          $("#" + formId + " #processing_letter_ref_no").val(data.processing_letter_ref_no || "");
          $("#" + formId + " #processed_amt").val(data.processed_amt || "");
          $("#" + formId + " #processed_remarks").val(data.processed_remarks || "");
          $("#" + formId + " #process_letter_date").val(data.processed_at);

          $("#" + formId + " #letter_upload").prop("disabled", true);

          var ProcessingurlPfd = "<?= base_url(); ?>" + data.processing_letter_upload;
          $("#" + formId + " #procesing_letter_upload_text").attr('href', ProcessingurlPfd);
          $("#" + formId + " #hidden_procesing_letter_upload").val(data.processing_letter_upload);


          $('#page-loader').fadeOut('slow');
          GetProjectFundDemandDetail();

        },
        error: function(xhr, status, error) {
          console.log("Error: ", error);
          $('#page-loader').fadeOut('slow');
          alert("Unable to load demand details.");
        }
      });
    }


    function loadRaiseAndDemandDetail(fundid) {
      $('#page-loader').fadeIn();

      $.ajax({
        url: "<?= base_url('FundDemand/GetFundDemandDetail') ?>",
        type: "POST",
        data: {
          fundid: fundid
        },
        dataType: "json",
        success: function(data) {
          const form = $("#EditRaiseAndProcessDemandForm");

          // Hidden field
          form.find("#fund_id").val(data.id);

          // Non-editable display fields
          var user_full_name = data.user_full_name + ' (' + data.user_name + ')';
          form.find("#demand_raised_by").html(user_full_name);

          // Selects and inputs
          form.find("#department_id").val(data.department_id).trigger('change');
          form.find("#executive_agency_id").val(data.executive_agency_id).trigger('change');
          form.find("#financial_year").val(data.financial_year).trigger('change');
          form.find("#requesting_from_department").val(data.requesting_from_department).trigger('change');

          // Multi-select projects
          // Multi-select projects (wait until options exist)
          if (data.project_id) {
            const projectArr = data.project_id.split(",").map(id => id.trim());
            const waitForOptions = setInterval(() => {
              const projectSelect = form.find("#project_id");
              if (projectSelect.find("option").length > 0) {
                projectSelect.val(projectArr);
                projectSelect.multiselect("refresh");
                clearInterval(waitForOptions);
              }
            }, 300);
          }

          // Editable text inputs
          form.find("#demand_amount").val(data.demand_amount || "");
          form.find("#demand_letter_no").val(data.demand_letter_no || "");
          form.find("#letter_date_text").val(data.letter_date || "");
          form.find("#letter_addressed_to_text").val(data.letter_addressed_to || "");
          form.find("#demand_remarks_text").val(data.demand_remarks || "");

          // Uploaded file
          if (data.letter_upload) {
            const urlPdf = "<?= base_url(); ?>" + data.letter_upload;
            form.find("#letter_upload_text").attr("href", urlPdf).show();
          } else {
            form.find("#letter_upload_text").hide();
          }
          // Process fields
          form.find("#processing_letter_ref_no").val(data.processing_letter_ref_no || "");
          form.find("#process_letter_date").val(data.processed_at || "");
          form.find("#processed_amt").val(data.processed_amt || "");
          form.find("#processed_remarks").val(data.processed_remarks || "");

          if (data.processing_letter_upload) {
            const urlPdf = "<?= base_url(); ?>" + data.processing_letter_upload;
            form.find("#processing_letter_upload_text").attr("href", urlPdf).show();
          } else {
            form.find("#processing_letter_upload_text").hide();
          }

          $('#page-loader').fadeOut('slow');
          GetProjectFundDemandBothEditDetail(fundid)

        },
        error: function(xhr, status, error) {
          console.log("Error:", error);
          $('#page-loader').fadeOut('slow');
          alert("Unable to load demand details.");
        }
      });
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
              let surrenderAmount = (parseFloat(demand.surrender_amt || 0)).toLocaleString('en-IN', {
                minimumFractionDigits: 2
              });

              rows += `
                        <tr>
                            <td data-title="Sr. No.">${index + 1}</td>
                            <td data-title="Sr. No.">${demand.executive_agency_name}</td>
                            <td data-title="Demand Letter No">${demand.demand_letter_no}</td>
                            <td data-title="Letter Date">${demand.letter_date ? demand.letter_date.split(' ')[0] : ''}</td>
                            <td data-title="Letter Addressed To">${demand.letter_addressed_to}</td>
                            <td data-title="Demand Amount (₹)">₹ ${demandAmount}</td>
                            <td data-title="Processed Amount (₹)">₹ ${processedAmount}</td>
                            <td data-title="Pending Amount (₹)">₹ ${pendingAmount}</td>
                            <td data-title="Surrender Amount (₹)">₹ ${surrenderAmount}</td>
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
        },
         responsive: [{
          breakpoint: 768,
          options: {
            legend: {
              formatter: function (seriesName) {
                // 👉 MOBILE: only name, NO value
                return seriesName;
              }
            }
          }
        }]
      };

      new ApexCharts(
        document.querySelector("#demandChart"),
        demandOptions
      ).render();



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

        colors: ['#1e88e5', '#43a047', '#fb8c00']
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
  </script>
  <script>
    $(document).ready(function() {

      $('#project_surrender').multiselect({

        includeSelectAllOption: true,

        enableFiltering: true,

        enableCaseInsensitiveFiltering: true,

        buttonWidth: '100%',

        maxHeight: 300,

        nonSelectedText: 'Select Project',

        selectAllText: 'Select all',

        filterPlaceholder: 'Search',

        numberDisplayed: 1

      });

    });


    $(document).on("click", "#surrenderAmountSubmit", function() {

      const form = $("#SurrenderDemandProcessForm");

      var surrender_letter_ref_no = form.find('#surrender_letter_ref_no').val();
      var surrender_letter_date = form.find('#surrender_letter_date').val();
      var surrender_amt = form.find('#surrender_amt').val();
      var demand_letter_no = form.find('#demand_letter_no').val();
      var letter_date = form.find('#letter_date').val();
      var letter_addressed_to = form.find('#letter_addressed_to').val();
      var requesting_from_department = form.find('#requesting_from_department').val();

      if (!surrender_letter_ref_no) {
        Swal.fire('Error', 'Please enter Surrender letter ref no', 'error');
        return;
      }
      if (!surrender_letter_date) {
        Swal.fire('Error', 'Please enter Surrender letter Date', 'error');
        return;
      }

      if (!surrender_amt) {
        Swal.fire('Error', 'Please enter Surrender amount', 'error');
        return;
      }
      var formSubmit = $('#SurrenderDemandProcessForm')[0];
      var formData = new FormData(formSubmit);

      $.ajax({
        url: "<?= base_url('FundDemand/surrenderAmountSubmit') ?>",
        type: 'POST',
        data: formData,
        dataType: 'json',
        processData: false,
        contentType: false,
        beforeSend: function() {
          $(form).find('button[type="submit"]').prop('disabled', true).text('Saving...');
        },
        success: function(response) {
          if (response.status == '1') {
            $('#addModal').modal('hide');
            $(form)[0].reset();
            Swal.fire('Success', 'Fund Surrender successfully!', 'success');
            setTimeout(function() {
              window.location.href = window.location.href; // Same URL reload
            }, 1000);
          } else {
            Swal.fire('Error', response.message || 'Something went wrong!', 'error');
          }
          $(form).find('button[type="button"]').prop('disabled', false).text('Submit');
        },
        error: function(xhr, status, error) {
          Swal.fire('Error', 'AJAX error: ' + error, 'error');
        },
        complete: function() {
          $(form).find('button[type="button"]').prop('disabled', false).text('Submit');
        }
      });
    });
  </script>

</body>

</html>