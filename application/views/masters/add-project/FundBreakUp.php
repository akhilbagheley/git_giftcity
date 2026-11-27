<div class="card-body">

    <div class="row">
        <div class="col-12">
            <div class="form-group">
                <label for="" class="form-label"><?= $this->lang->line('budget_type') ?><small class="text-muted d-block"> Note: Select Project Budget Type from dropdown </small></label>
                <div class="multiple-selection-dropdown">
                    <select
                        class="js-select2 form-control"
                        name="budget_type[]" id="budget_type"
                        placeholder="<?= $this->lang->line('budget_type') ?>"
                        multiple="multiple">
                    </select>
                    <input type="hidden" id="budget_type_selected_already" value=" <?php if (isset($project) && $project->budget_type != '') {  echo $project->budget_type; } ?>">


                </div>
                <span id="err_budget_type" class="text-danger"></span>
            </div>
        </div>
    </div>

    <div id="FundAjaxTable">
        <?php $this->load->view('masters/add-project/FundBreakUpAjax', $AgencyFundData); ?>
        <?php

        $simhastha_sanctioned_amount = 0;

        foreach ($AgencyFundData as $row) {
            if ($row['agency_id'] == 223) {
                $simhastha_sanctioned_amount += $row['fund_sanctioned_amount'];
            }
        }

        $simhastha_total_demand_amount = 0;
        $simhastha_total_processed_amt = 0;
        $simhastha_surrender_processed_amt = 0;



        if (!empty($ProjectSimhasthDemandList)) {
            foreach ($ProjectSimhasthDemandList as $row) {
                $simhastha_total_demand_amount  += floatval($row->project_demand_amount);
                $simhastha_total_processed_amt  += floatval($row->project_process_amount);
                $simhastha_surrender_processed_amt  += floatval($row->project_surrender_amount);
            }
        }
        ?>
    </div>

    <div class="fund-break-up-tab dms-tab-container cs-tabs-navbar cs-dashboard-tab-warapper">

        <ul class="nav nav-tabs" id="simhasthFundTabBar" role="tablist">
            <?php if ($simhastha_sanctioned_amount > 0) { ?>
                <li class="nav-item">
                    <a class="nav-link active" id="simhasthFund-tab" data-toggle="tab" data-title="Simhasth Fund" href="#simhasthFundTab" role="tab">
                        <i class="fa fa-landmark"></i> Simhasth Fund
                    </a>
                </li>
            <?php } ?>

            <?php
            $NonSimhasthFundCount = 0;

            foreach ($AgencyFundData as $row) {
                $amountStr = $row['fund_sanctioned_amount'] ?? '';
                $amount = (float) str_replace(',', '', $amountStr);
                if ($row['agency_id'] != 223 && $amount > 0) {
                    $NonSimhasthFundCount++;
                }
            }
            ?>
            <?php if ($NonSimhasthFundCount > 0) { ?>
                <li class="nav-item">
                    <a class="nav-link  <?php if ($simhastha_sanctioned_amount == 0) { ?>  active <?php } ?>" id="departmentalFund-tab" data-toggle="tab" data-title="Departmental Fund" href="#departmentalFundTab" role="tab">
                        <i class="fa fa-university"></i> Departmental Fund
                    </a>
                </li>
            <?php } ?>
        </ul>
        <div class="tab-content p-2" id="simhasthFundTabBarContent">
            <div class="tab-pane fade show active mt-0" id="simhasthFundTab" role="tabpanel">
                <!-- <div class="card custom-card simhasth-c ">
                    <div class="card-body p-2"> -->
                <!-- ======== Simhasth Fund Summary Section (Insert Anywhere) ======== -->
                <?php if ($simhastha_sanctioned_amount > 0) { ?>
                    <div class="repeater-devider">
                        <div class="flex-wrap-between mb-2">
                            <h2 class="title-edit-heading">
                                Simhasth Fund Summary
                                <span class="title-sub-tag">Note: Presenting data from the fund demand module</span>
                            </h2>
                            <div class="btn-toolbar">
                                <a href="<?= base_url('FundDemand/FundDemandList'); ?>" title="View Demand List" class="btn btn-primary btn-sm">
                                    <i class="fa fa-inr"></i> Raise Demand
                                </a>
                            </div>
                        </div>

                        <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper">
                            <table class="table table-bordered table-striped text-wrap-table mb-3">
                                <thead>
                                    <tr>
                                        <th colspan="3" class="text-start fw-bold">Summary of Demand and Processed</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td width="40">1</td>
                                        <td>Total Sanctioned amount (Simhasth Fund) (INR)</td>
                                        <td>
                                            <div class="amount-td-wrapper">
                                                <div class="amount-number"> <?= moneyFormatIndia($simhastha_sanctioned_amount) ?></div>
                                                <div class="amount-words">
                                                    <?= numberToIndianWords($simhastha_sanctioned_amount) ?>
                                                </div>
                                            </div>

                                        </td>
                                    </tr>

                                    <tr>
                                        <td>2</td>
                                        <td>Total Demand Raised Amount (INR)</td>
                                        <td>
                                            <div class="amount-td-wrapper">
                                                <div class="amount-number"> <?= moneyFormatIndia($simhastha_total_demand_amount) ?></div>
                                                <div class="amount-words">
                                                    <?= numberToIndianWords($simhastha_total_demand_amount) ?>
                                                </div>
                                            </div>

                                        </td>
                                    </tr>

                                    <tr class="bg-light-success">
                                        <td>3</td>
                                        <td>Total Processed Amount (INR) from UADD</td>
                                        <td>
                                             <div class="amount-td-wrapper">
                                                <div class="amount-number"> <?= moneyFormatIndia($simhastha_total_processed_amt) ?></div>
                                                <div class="amount-words"><?= numberToIndianWords($simhastha_total_processed_amt) ?></div>
                                            </div>


                                        </td>
                                    </tr>

                                     <tr class="bg-light-yellow">
                                        <td>4</td>
                                        <td>Total Surrender Amount (INR) </td>
                                        <td>
                                             <div class="amount-td-wrapper">
                                                <div class="amount-number"> <?= moneyFormatIndia($simhastha_surrender_processed_amt) ?></div>
                                                <div class="amount-words"><?= numberToIndianWords($simhastha_surrender_processed_amt) ?></div>
                                            </div>


                                        </td>
                                    </tr>

                                    <tr class="bg-light-red">
                                        <td>5</td>
                                        <td>
                                            <b>Pending for Processing</b>
                                            <small class="text-muted d-block">(Demand - Processed)</small>
                                        </td>
                                        <td>
                                        <div class="amount-td-wrapper">
                                                <div class="amount-number"> <?php $diffSimhasthAmount =  $simhastha_total_demand_amount -$simhastha_surrender_processed_amt - $simhastha_total_processed_amt; ?>
                                                <?= moneyFormatIndia($diffSimhasthAmount); ?></div>
                                                <div class="amount-words"><?= numberToIndianWords($diffSimhasthAmount) ?></div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <?php if (isset($simhastha_total_demand_amount) && !empty($simhastha_total_demand_amount) && $simhastha_total_demand_amount > 0) { ?>
                            <div class="flex-wrap-between mb-2">
                                <h2 class="title-edit-heading"> Demand Details </h2>
                            </div>
                        <?php } ?>
                        <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper">
                            <table class="table table-bordered table-striped text-wrap-table mb-3">
                                <thead>
                                    <tr>
                                        <th colspan="12">
                                            <center>Fund Demand</center>
                                        </th>
                                        <th colspan="6" class="bg-light-success">
                                            <center>Fund Processed</center>
                                        </th>
                                         <th colspan="4" class="bg-light-success">
                                            <center>Fund Surrender</center>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th>Demand ID</th>
                                        <th>Demand Type</th>
                                        <th>Demand Amt (INR)</th>
                                        <th>Financial Year</th>
                                        <th>Demand Date</th>
                                        <th>Demand Letter Ref No.</th>
                                        <th>Document</th>
                                        <th>Remarks</th>
                                        <th>Creation Date</th>
                                        <th>Raised By</th>
                                        <th>Addressed To</th>
                                        <th>Requesting From</th>
                                        <th class="bg-light-success">Letter Ref No</th>
                                        <th class="bg-light-success">Processing Letter</th>
                                        <th class="bg-light-success">Processed Amt (INR)</th>
                                        <th class="bg-light-success">Processed Remarks</th>
                                        <th class="bg-light-success">Processed By</th>
                                        <th class="bg-light-success">Processing Date</th>
                                        <th class="bg-light-success">Surrender Date</th>
                                        <th class="bg-light-success">Surrender Amount</th>
                                        <th class="bg-light-success">Surrender Remark</th>
                                        <th class="bg-light-success">Status</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php

                                    if (!empty($SimhasthDemandList)) {
                                        foreach ($SimhasthDemandList as $demandRow) {
                                            $project->project_id = (!empty($project->project_id ?? null)) ? $project->project_id : null;
                                            $ProjectdemandProcessAmount =  projectWiseDemandAndProcessAmount($demandRow->id, $project->project_id);

                                            //print_r($ProjectdemandProcessAmount);
                                    ?>
                                            <tr>
                                                <td><?= $demandRow->demand_id ?></td>
                                                 <td>
                                                        <?php
                                                        switch ($demandRow->project_amount_type) {
                                                            case 1:
                                                                echo 'Project Amount';
                                                                break;
                                                            case 2:
                                                                echo 'LA Amount';
                                                                break;
                                                            default:
                                                                echo '-';
                                                        }
                                                        ?>
                                                    </td>
                                                <td>

                                                    <?php if (!empty($ProjectdemandProcessAmount->demand_amount)) {
                                                        echo formatNumberIntl($ProjectdemandProcessAmount->demand_amount) . " (" . numberToIndianWords($ProjectdemandProcessAmount->demand_amount) . ")";
                                                    } ?>
                                                </td>
                                                <td><?= $demandRow->financial_year ?></td>
                                                <td><?= date("d M Y", strtotime($demandRow->letter_date)) ?></td>
                                                <td><?= $demandRow->demand_letter_no ?></td>
                                                <td><a href="<?= base_url($demandRow->letter_upload) ?>" target="_blank" class="btn btn-sm btn-info">Document</a></td>
                                                <td>
                                                    <div style="width:300px"><?php if (!empty($demandRow->demand_remarks)) {
                                                                                    echo htmlspecialchars($demandRow->demand_remarks);
                                                                                } ?></div>
                                                </td>
                                                <td><?= date("d M Y H:i:s", strtotime($demandRow->created_at)) ?></td>
                                                <td><?= $demandRow->user_full_name ?> <?= $demandRow->user_name ?></td>
                                                <td><?= $demandRow->letter_addressed_to ?></td>
                                                <td><?= $demandRow->requestFrom ?></td>
                                                <td><?= $demandRow->processing_letter_ref_no ?></td>
                                                <td><?php if (!empty($demandRow->processing_letter_upload)) { ?>
                                                        <a href="<?= base_url($demandRow->processing_letter_upload) ?>" target="_blank" class="btn btn-sm btn-info">Processing Letter</a><?php } ?>
                                                </td>
                                                <td><?php
                                                    if (!empty($ProjectdemandProcessAmount->process_amount)) {
                                                        echo formatNumberIntl($ProjectdemandProcessAmount->process_amount) . " (" . numberToIndianWords($ProjectdemandProcessAmount->process_amount) . ")";
                                                    }                        ?></td>
                                                <td>
                                                    <div style="width:300px"><?php if (!empty($demandRow->processed_remarks)) {
                                                                                    echo htmlspecialchars($demandRow->processed_remarks);
                                                                                } ?></div>
                                                </td>
                                                <td><?= $demandRow->process_by_name ?> <?= $demandRow->process_by_last_name ?></td>
                                                <td><?= !empty($demandRow->processed_at) ? date("d M Y H:i:s", strtotime($demandRow->processed_at)) : '' ?></td>


                                                <td><?= !empty($demandRow->surrender_date) ? date("d M Y H:i:s", strtotime($demandRow->surrender_date)) : '' ?></td>
                                                  <td><?php
                                                    if (!empty($ProjectdemandProcessAmount->surrender_amt)) {
                                                        echo formatNumberIntl($ProjectdemandProcessAmount->surrender_amt) . " (" . numberToIndianWords($ProjectdemandProcessAmount->surrender_amt) . ")";
                                                    }                        ?></td>
                                                <td>
                                                    <div style="width:300px"><?php if (!empty($demandRow->surrender_remarks)) {
                                                                                    echo htmlspecialchars($demandRow->surrender_remarks);
                                                                                } ?></div>
                                                </td>



                                                <td>
                                                    <?php if ($demandRow->status == 1) { ?>
                                                        <span class="badge badge-info">Demand Raised</span>
                                                    <?php } else if ($demandRow->status == 2) { ?>
                                                        <span class="badge badge-success">Processed</span>
                                                    <?php } ?>
                                                </td>

                                            </tr>
                                        <?php }
                                    } else { ?>
                                        <tr>
                                            <td colspan="18" class="text-center">
                                                <b> Currently, no fund demand has been raised. </b>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php } ?>
                <!-- </div>
                </div> -->
            </div>
            <?php if ($NonSimhasthFundCount > 0) { ?>
                <div class="tab-pane fade <?php if ($simhastha_sanctioned_amount == 0) { ?> show active <?php } ?> mt-0" id="departmentalFundTab" role="tabpanel">
                    <!-- <div class="card custom-card simhasth-c">
                    <div class="card-header p-2">
                        <h2 class="card-title">Other than Simhasth Fund Summary</h2>
                    </div>
                    <div class="card-body p-2"> -->
                    <?php foreach ($AgencyFundData as $row) {
                        if ($row['agency_id'] != 223) {
                            $fundSummary = get_fund_summary($row['project_id'], $row['agency_id']);
                            if ($row['fund_sanctioned_amount'] > 0) {

                    ?>
                                <div class="repeater-devider">
                                    <div class="flex-wrap-between mb-2">
                                        <h2 class="title-edit-heading">
                                            <?= $row['agency_name']; ?>
                                        </h2>
                                        <div class="btn-toolbar">
                                            <a href="javascript:void(0);" title="Add Fund Demand & Recived Details" class="other_fund_d_r_details btn btn-primary btn-sm"
                                                data-project-id="<?= $project->project_id ?>" data-agency-id="<?= $row['agency_id']; ?>">
                                                <i class="fa fa-exchange-alt"></i> Add Fund Details
                                            </a>
                                        </div>
                                    </div>
                                    <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper">
                                        <table class="table table-bordered table-striped text-wrap-table mb-3">
                                            <thead>
                                                <tr>
                                                    <th width="60">Sr. No.</th>
                                                    <th>Summary of Demand and Processed</th>
                                                    <th width="180">Amount (INR)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>Total Sanctioned amount (INR)</td>
                                                    <td>
                                                        <div class="amount-td-wrapper">
                                                            <div class="amount-number"> <?= moneyFormatIndia($row['fund_sanctioned_amount']) ?></div>
                                                            <div class="amount-words"><?= numberToIndianWords($row['fund_sanctioned_amount']) ?></div>
                                                        </div>

                                                    </span>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>2</td>
                                                    <td>Total Demand Raised amount (INR)</td>
                                                    <td>
                                                        <div class="amount-td-wrapper">
                                                            <div class="amount-number">  <?= moneyFormatIndia($fundSummary->total_fund_demand_amount) ?></div>
                                                            <div class="amount-words"><?= numberToIndianWords($fundSummary->total_fund_demand_amount) ?></div>
                                                        </div>

                                                    </td>
                                                </tr>

                                                <tr class="bg-light-success">
                                                    <td>3</td>
                                                    <td>Total Processed Amount (INR) from Budget</td>
                                                    <td>
                                                        <div class="amount-td-wrapper">
                                                            <div class="amount-number"> <?= moneyFormatIndia($fundSummary->total_fund_relase_amount) ?></div>
                                                            <div class="amount-words"><?= numberToIndianWords($fundSummary->total_fund_relase_amount) ?></div>
                                                        </div>

                                                    </td>
                                                </tr>

                                                <tr class="bg-light-red">
                                                    <td>4</td>
                                                    <td>Pending for processing</td>
                                                    <td>

                                                    <div class="amount-td-wrapper">
                                                            <div class="amount-number"> <?php $diffAmount = $fundSummary->total_fund_demand_amount - $fundSummary->total_fund_relase_amount; ?>
                                                        <?= moneyFormatIndia($diffAmount); ?></div>
                                                            <div class="amount-words"><?= numberToIndianWords($diffAmount) ?></div>
                                                        </div>


                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                    <?php }
                        }
                    } ?>
                    <!-- </div>
                </div> -->
                </div>
            <?php } ?>
        </div>
    </div>





    <!-- Fund Edit Modal -->
    <div class="modal simastha-modal fade" id="OtherFundModal" tabindex="-1" role="dialog" aria-labelledby="OtherFundModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="OtherFundModalLabel">Add Fund Data</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="dynamic_content"></div>
            </div>
        </div>
    </div>
</div>