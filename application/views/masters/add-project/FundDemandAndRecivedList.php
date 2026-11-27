<?php list($years, $currentFY) = getFinancialYears();

$totalDemandFund   = 0;
$totalProcessedFund = 0;
foreach ($FundDemandAndRecived as $row) {

    if ($row['fund_request_type'] == 1) {
        $totalDemandFund += (float)$row['fund_amount'];
    }

    if ($row['fund_request_type'] == 2) {
        $totalProcessedFund += (float)$row['fund_amount'];
    }
}
?>

<div class="inspection-project-details fund-header-dt---">
    <div class="insp-work-desc">
        <h2 class="work-name">
            <span class="work-label">Funding Agency Name</span>
            <?= $AgencyData->agency_name; ?>
        </h2> 
    </div>
</div>
<div class="primary-fund-container fund-modal-container"> 
    <div class="primary-fund-card modal-card bg-primary-light">
        <span class="dmn-amount-text">
            <i class="mdi mdi-cash-plus"></i>
            Fund Sanctioned
        </span>
        <h2 class="dmnd-amount-value" id="totalDemandAmount">
            <?= moneyFormatIndia($AgencyData->total_fund_sanctioned); ?> <small><?= numberToIndianWords($AgencyData->total_fund_sanctioned); ?></small>
        </h2>
    </div>

    <div class="primary-fund-card modal-card bg-success-light">
        <span class="dmn-amount-text">
            <i class="mdi mdi-cash-check"></i>
            Demand Fund
        </span>
        <h2 class="dmnd-amount-value" id="totalProcessedAmount">
            <?= moneyFormatIndia($totalDemandFund); ?><small><?= numberToIndianWords($totalDemandFund); ?></small>
        </h2>
    </div>

    <div class="primary-fund-card modal-card bg-yellow-light">
        <span class="dmn-amount-text">
            <i class="mdi mdi-clock-outline"></i>
            Processed Fund
        </span>
        <h2 class="dmnd-amount-value" id="totalPendingAmount">
            <?= moneyFormatIndia($totalProcessedFund); ?><small><?= numberToIndianWords($totalProcessedFund); ?></small>
        </h2>
    </div>

</div>
<div class="dms-tab-container cs-tabs-navbar cs-dashboard-tab-warapper">
    <ul class="nav nav-tabs" id="fundsTabEditProject" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="btnAddDemand" data-toggle="tab" data-title="Add Fund Demand" href="#FundDemandDiv" role="tab">
                <i class="fa fa-file-invoice-dollar"></i>Fund Demand
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="btnAddReceived" data-toggle="tab" data-title="Add Fund Received" href="#FundProcessView" role="tab">
                <i class="fa fa-hand-holding-usd"></i>Fund Processed
            </a>
        </li>
    </ul>
    <!-- Tab panels -->
    <div class="tab-content p-2" id="myTabContent">
        <div class="card shadow-none rounded-4 p-0 simastha-card bg-cs-light mb-3">
            <div class="card-body p-2 ">
                <div class="accordion filter-accordian dark-accordian-title" id="accordionSidebarCount44">
                    <a class="accordian-btn collapsed" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCount44" aria-expanded="false" aria-controls="collapseFilterCount" data-original-title="" title="">
                        <i class="fa fa-exchange-alt"></i>
                        <span>Add Fund Demand & Processed</span>
                    </a>
                    <div id="collapseFilterCount44" class="collapse" aria-labelledby="headingFilterCount" data-parent="#accordionSidebarCount44">
                        <div class="filter-accordian-content form-card-modal" id="fundFormStart">
                            <input type="hidden" id="fund_request_type" value="1">
                            <input type="hidden" id="fund_demand_recived_project_id" value="<?= $AgencyData->project_id ?>">
                            <input type="hidden" id="fund_demand_recived_agency_id" value="<?= $AgencyData->agency_id ?>">
                            <input type="hidden" id="total_fund_sanctioned_agency_id" value="<?= $AgencyData->total_fund_sanctioned ?>">
                            <div class="row">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                    <div class="form-group">
                                        <label for="financial_year" class="form-label">Financial Year <span class="text-danger">*</span></label>
                                        <select class="form-control" id="financial_year" name="financial_year" required>
                                            <?php foreach ($years as $fy) { ?>
                                                <option value="<?= $fy ?>"><?= $fy ?> </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <!-- ./col -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                    <div class="form-group">
                                        <label class="form-label">Fund Amount<span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="fund_amount" onkeypress="return onlynumeric(event)">
                                    </div>
                                </div>
                                <!-- ./col -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                    <div class="form-group ">
                                        <label class="form-label">Fund Relase Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="fund_date">
                                    </div>
                                </div>
                                <!-- ./col -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                    <div class="form-group">
                                        <label class="form-label">Upload Document<span class="text-danger">*</span></label>
                                        <input type="file" class="form-control" id="fund_document">
                                    </div>
                                </div>
                                <!-- ./col -->
                                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                    <div class="form-group">
                                        <label class="form-label">Remark</label>
                                        <textarea class="form-control" id="fund_remark" rows="3" placeholder="Enter any remark..."></textarea>
                                    </div>
                                </div>
                                <!-- ./col -->
                            </div>
                            <div class="btn-toolbar justify-content-end">
                                <button type="button" id="saveFundDemandRecivedBtn" class="btn btn-primary">Submit</button>
                                <!-- <button type="button" id="restFundDemandForm" class="btn btn-secondary">Reset</button> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade show active mt-0" id="FundDemandDiv" role="tabpanel">
            <div class="tabs-content-view fund-demand">
                <div class="list-view-tab-data">
                    <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper ">
                        <table class="table table-bordered table-striped text-wrap-table mb-0">
                            <thead>
                                <tr>
                                    <th width="60">S. No.</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Financial Year</th>
                                    <th>Document</th>
                                    <th>Remarks</th>
                                    <th>Last Update Date</th>
                                    <th width="80">Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php
                                $d = 1;
                                if (!empty($FundDemandAndRecived)) {
                                    foreach ($FundDemandAndRecived as $row) {
                                        if ($row['fund_request_type'] == 1) { ?>

                                            <tr>
                                                <td><?= $d++; ?></td>
                                                <td>₹ <?= moneyFormatIndia($row['fund_amount']) ?></td>
                                                <td><?= $row['fund_date']; ?></td>
                                                <td><?= $row['financial_year']; ?></td>
                                                <td>
                                                    <?php if (!empty($row['fund_document'])) { ?>
                                                        <div class="tbl-btn-toolbar tooltip-toolbar">
                                                            <a href="<?= base_url('uploads/project_document/' . $row['fund_document']); ?>" target="_blank" data-title="View Document" class="btn-icon text-danger tooltip-text">
                                                                <i class="fa fa-file-pdf"></i>
                                                            </a>
                                                        </div>

                                                    <?php } ?>
                                                </td>
                                                <td><?= $row['remark']; ?></td>
                                                <td>

                                                    <?= showCreatedOrUpdatedDate($row['created_on'], $row['updated_on']) ?>

                                                </td>

                                                <td>
                                                    <div class="tbl-btn-toolbar tooltip-toolbar">
                                                        <a
                                                            href="javascript:void(0);"
                                                            data-title="Edit Details"
                                                            class="btn-icon scroll__up_bt text-primary tooltip-text editFundDemandAndRecived" data-id="<?= $row['fund_relase_id']; ?>">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <a href="javascript:void(0);" data-title="Delete"
                                                            class="btn-icon text-danger tooltip-text DeleteFundDemandAndRecived" data-id="<?= $row['fund_relase_id']; ?>"><i class="fa fa-trash"></i></a>
                                                    </div>
                                                </td>
                                            </tr>

                                    <?php       }
                                    }
                                } else { ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">No Demand Records Found</td>
                                    </tr>
                                <?php } ?>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade mt-0" id="FundProcessView" role="tabpanel">
            <div class="tabs-content-view fund-received">
                <div class="list-view-tab-data">
                    <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper ">
                        <table class="table table-bordered table-striped text-wrap-table">
                            <thead>
                                <tr>
                                    <th width="60">S. No.</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Financial Year</th>
                                    <th>Document</th>
                                    <th>Remarks</th>
                                    <th>Last Update Date</th>
                                    <th width="80">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $r = 1;

                                if (!empty($FundDemandAndRecived)) {
                                    foreach ($FundDemandAndRecived as $row) {
                                        if ($row['fund_request_type'] == 2) { ?>

                                            <tr>
                                                <td><?= $r++; ?></td>
                                                <td>₹<?= moneyFormatIndia($row['fund_amount']) ?></td>
                                                <td><?= $row['fund_date']; ?></td>
                                                <td><?= $row['financial_year']; ?></td>
                                                <td>
                                                    <?php if (!empty($row['fund_document'])) { ?>
                                                        <div class="tbl-btn-toolbar tooltip-toolbar">
                                                            <a href="<?= base_url('uploads/project_document/' . $row['fund_document']); ?>" target="_blank" data-title="View Document" class="btn-icon text-danger tooltip-text">
                                                                <i class="fa fa-file-pdf"></i>
                                                            </a>
                                                        </div>
                                                    <?php } ?>
                                                </td>
                                                <td><?= $row['remark']; ?></td>
                                                <td>
                                                    <?= showCreatedOrUpdatedDate($row['created_on'], $row['updated_on']) ?>

                                                </td>

                                                <td>
                                                    <div class="tbl-btn-toolbar tooltip-toolbar">
                                                        <a
                                                            href="javascript:void(0);"
                                                            data-title="Edit Details"
                                                            class="btn-icon scroll__up_bt text-primary tooltip-text editFundDemandAndRecived" data-id="<?= $row['fund_relase_id']; ?>">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <a href="javascript:void(0);" data-title="Delete"
                                                            class="btn-icon text-danger tooltip-text DeleteFundDemandAndRecived" data-id="<?= $row['fund_relase_id']; ?>"><i class="fa fa-trash"></i></a>

                                                    </div>
                                                </td>
                                            </tr>

                                    <?php       }
                                    }
                                } else { ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">No Received Records Found</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>