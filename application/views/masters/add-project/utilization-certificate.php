<?php list($years, $currentFY) = getFinancialYears();
$simhastha_total_demand_amount = 0;
$simhastha_total_processed_amt = 0;

if (!empty($ProjectSimhasthDemandList)) {
    foreach ($ProjectSimhasthDemandList as $row) {
        $simhastha_total_demand_amount  += floatval($row->project_demand_amount);
        $simhastha_total_processed_amt  += floatval($row->project_process_amount);
    }
}
?>

<div class="card-body">
    <div class="btn-toolbar tooltip-toolbar justify-content-end mb-2">
        <a href="<?= base_url('uploads/project_document/GFR-12C_Utilization.docx') ?>" target="_blank" class="btn btn-primary btn-sm tooltip-text" > <i class="fa fa-download"></i>Download UC Format</a>
        <button type="button" data-title="Upload Utilization Certificate" class="btn btn-primary btn-sm tooltip-text" data-toggle="modal" id="btnUploadUC">
            <i class="fa fa-upload"></i>Upload Certificate
        </button>
    </div>
    <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper">
        <table class="table table-striped table-bordered  mb-0">
            <thead class="header-dark">
                <tr>
                    <th width="60">Sr. No.</th>
                    <th>Agency Name</th>
                    <th>Total Fund Sanctioned</th>
                    <th>Total Fund Demanded</th>
                    <th class="bg-light-success">Total Fund Received</th>
                    <th class="bg-light-success" width="100">Total UC Upload</th>
                    <th class="bg-light-red">Total UC Pending</th>
                    <th width="80">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total_fund_sanctioned = 0;
                $total_fund_demanded = 0;
                $total_fund_received = 0;
                $total_uc_amount = 0;
                $total_uc_pending_amount = 0;

                if (!empty($FundUcData)) {
                    $sn = 1; // Serial number

                    foreach ($FundUcData as $row) {

                        if ($row['agency_id'] == '223') {
                            $total_fund_demanded += $simhastha_total_demand_amount;
                            $total_fund_received += $simhastha_total_processed_amt;
                        } else {
                            $total_fund_demanded += $row['total_fund_demanded'];
                            $total_fund_received += $row['total_fund_received'];
                        }

                        $total_uc_amount += $row['total_uc_amount'];
                        $total_fund_sanctioned += $row['total_fund_sanctioned'];



                        //===============Simhasth Fund===================
                        if ($row['agency_id'] == '223') {

                            $TotalucPending = $simhastha_total_processed_amt - $row['total_uc_amount'];
                            $total_uc_pending_amount += $TotalucPending;
                ?>

                            <tr>
                                <td data-title="Sr. No."><?= $sn++; ?></td>
                                <td data-title="Agency Name"><?= $row['agency_name']; ?></td>
                                <td data-title="Total Fund Sanctioned">
                                    <div class="amount-td-wrapper">
                                        <div class="amount-number">   <?= moneyFormatIndia($row['total_fund_sanctioned']); ?></div>
                                        <div class="amount-words"><?= numberToIndianWords($row['total_fund_sanctioned']); ?></div>
                                    </div>
                                 
                                </td>
                                <td data-title="Total Fund Demanded">
                                    <div class="amount-td-wrapper">
                                        <div class="amount-number"><?= moneyFormatIndia($simhastha_total_demand_amount); ?></div>
                                        <div class="amount-words"><?= numberToIndianWords($simhastha_total_demand_amount); ?></div>
                                    </div>
                                
                                </td>
                                <td data-title="Total Fund Received">
                                    <div class="amount-td-wrapper">
                                        <div class="amount-number">  <?= moneyFormatIndia($simhastha_total_processed_amt); ?></div>
                                        <div class="amount-words"><?= numberToIndianWords($simhastha_total_processed_amt); ?></div>
                                    </div>
                               
                                </td>
                                <td data-title="Total UC Upload">
                                    <div class="amount-td-wrapper">
                                        <div class="amount-number">  <?= moneyFormatIndia($row['total_uc_amount']); ?></div>
                                        <div class="amount-words"><?= numberToIndianWords($row['total_uc_amount']); ?></div>
                                    </div>
                               
                                </td>
                                <td data-title="Total UC Pending">
                                    <div class="amount-td-wrapper">
                                        <div class="amount-number"><?= moneyFormatIndia($TotalucPending) ?></div>
                                        <div class="amount-words"><?= numberToIndianWords($TotalucPending); ?></div>
                                    </div>
                                 
                                </td>
                                <td data-title="Action">
                                    <div class="tbl-btn-toolbar tooltip-toolbar">
                                        <a href="javascript:void(0);" data-title="View Details" class="btn-icon scroll__up_bt text-primary tooltip-text viewUcDetails" data-project_id="<?= $project->project_id ?>"
                                            data-agency_id="<?= $row['agency_id'] ?>">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>


                        <?php   } else {
                            $TotalucPending = $row['total_fund_received'] - $row['total_uc_amount'];
                            $total_uc_pending_amount += $TotalucPending;
                        ?>
                            <tr>
                                <td data-title="Sr. No."><?= $sn++; ?></td>
                                <td data-title="Agency Name"><?= $row['agency_name']; ?></td>
                                <td data-title="Total Fund Sanctioned">
                                    <div class="amount-td-wrapper">
                                        <div class="amount-number"> <?= moneyFormatIndia($row['total_fund_sanctioned']); ?></div>
                                        <div class="amount-words"><?= numberToIndianWords($row['total_fund_sanctioned']); ?></div>
                                    </div>
                                
                                </td>
                                <td data-title="Total Fund Demanded">
                                      <div class="amount-td-wrapper">
                                        <div class="amount-number"><?= moneyFormatIndia($row['total_fund_demanded']); ?></div>
                                        <div class="amount-words"><?= numberToIndianWords($row['total_fund_demanded']); ?></div>
                                    </div>
                                 
                                </td>
                                <td data-title="Total Fund Received">
                                      <div class="amount-td-wrapper">
                                        <div class="amount-number">  <?= moneyFormatIndia($row['total_fund_received']); ?></div>
                                        <div class="amount-words"><?= numberToIndianWords($row['total_fund_received']); ?></div>
                                    </div>
                               
                                </td>
                                <td data-title="Total UC Upload">
                                      <div class="amount-td-wrapper">
                                        <div class="amount-number"> <?= moneyFormatIndia($row['total_uc_amount']); ?></div>
                                        <div class="amount-words"><?= numberToIndianWords($row['total_uc_amount']); ?></div>
                                    </div>
                               
                                    <span class="amount-text-name">
                                </td>
                                <td data-title="Total UC Pending">
                                     <?php if($row['total_fund_received']==0){ ?>

                            <?php } else{?> 
                                      <div class="amount-td-wrapper">
                                        <div class="amount-number"><?= moneyFormatIndia($TotalucPending) ?></div>
                                        <div class="amount-words"><?= numberToIndianWords($TotalucPending); ?></div>
                                    </div>
                                <?php } ?>
                                 
                                </td>
                                <td data-title="Action">
                                    <div class="tbl-btn-toolbar tooltip-toolbar">
                                        <a href="javascript:void(0);" data-title="View Details" class="btn-icon scroll__up_bt text-primary tooltip-text viewUcDetails" data-project_id="<?= $project->project_id ?>"
                                            data-agency_id="<?= $row['agency_id'] ?>">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                    <?php }
                    }
                } else {
                    ?>
                    <tr>
                        <td colspan="6" class="text-center">No data found</td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="2" class="text-right"><b>Total</b></th>
                    <th>
                        <div class="amount-td-wrapper">
                                        <div class="amount-number"><?= moneyFormatIndia($total_fund_sanctioned); ?></div>
                                        <div class="amount-words"><?= numberToIndianWords($total_fund_sanctioned); ?></div>
                                    </div>
                        
                    </th>
                    <th>
                        <div class="amount-td-wrapper">
                                        <div class="amount-number"> <?= moneyFormatIndia($total_fund_demanded); ?></div>
                                        <div class="amount-words"><?= numberToIndianWords($total_fund_demanded); ?></div>
                                    </div>
                    
                    </th>
                    <th>
                    <div class="amount-td-wrapper">
                                        <div class="amount-number"> <?= moneyFormatIndia($total_fund_received); ?></div>
                                        <div class="amount-words"><?= numberToIndianWords($total_fund_received); ?></div>
                                    </div>    
                    
                    </th>
                    <th>
                        <div class="amount-td-wrapper">
                                        <div class="amount-number"> <?= moneyFormatIndia($total_uc_amount); ?></div>
                                        <div class="amount-words"><?= numberToIndianWords($total_uc_amount); ?></div>
                                    </div> 
                    </th>
                    <th  colspan="2" >
                        <div class="amount-td-wrapper">
                            <?php if($total_fund_received==0){ ?>

                            <?php } else{?> 
                                        <div class="amount-number"><?= moneyFormatIndia($total_uc_pending_amount); ?></div>
                                        <div class="amount-words"><?= numberToIndianWords($total_uc_pending_amount); ?></div>
                                    </div>
                            <?php } ?>
                     
                    </th>

                </tr>
            </tfoot>
        </table>
    </div>
    <!-- <div class="list-add-table-view mb-3">
        <table class="table-sm table table-striped table-bordered task_table_list323">
           
            
        </table>
    </div> -->
</div>


<div id="ucDetailsdiv"></div>


<!-- Fund Edit Modal -->
<div class="modal simastha-modal fade" id="FuncUCModal" tabindex="-1" role="dialog" aria-labelledby="FuncUCModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="FuncUCModalLabel">Upload UC</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body" id="uc_upload_form">
                <div class="row">
                    <div class="col-lg-6 col-md-12 col-sm-12">
                        <div class="form-group">
                            <label>Agency <span class="text-danger">*</span></label>
                            <select class="inner form-control uc_agency_id" id="uc_agency_id" name="uc_agency_id">
                                <option value=""> Select <?= $this->lang->line('funding_agency') ?></option>
                                <?php if (!empty($selectedAgenciesList)) {
                                    foreach ($selectedAgenciesList as $agencyVal) { ?>
                                        <option value="<?php echo $agencyVal->agency_id; ?>">
                                            <?php echo $agencyVal->agency_name; ?>
                                        </option>
                                <?php }
                                } ?>
                            </select>

                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <ul class="project-summary-list bg-light p-2 mb-2" id="amountSection" style="display:none;">
                            <li>
                                <span class="label-text">Total Sanction Amount</span>
                                <span class="label-vl">₹ <b id="totalSanction">0</b></span>
                            </li>
                            <li>
                                <span class="label-text">Demand Amount</span>
                                <span class="label-vl">₹ <b id="demandAmount">0</b></span>
                            </li>
                            <li>
                                <span class="label-text">Process Amount</span>
                                <span class="label-vl">₹ <b id="processAmount">0</b></span>
                            </li>
                            <li>
                                <span class="label-text">Total UC Upload Amount</span>
                                <span class="label-vl">₹ <b id="totalUcAmount">0</b></span>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="form-group">
                            <label>UC Amount <span class="text-danger">*</span></label>
                            <input type="hidden" id="uc_id" name="uc_id">
                            <input type="number" class="form-control" name="uc_amount" id="uc_amount" onkeypress="onlynumeric(event)" required>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="form-group">
                            <label>UC Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="uc_date" id="uc_date" required>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="form-group">
                            <label>Upload Document <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" name="uc_document" id="uc_document" required>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="form-group">
                            <label>Remark</label>
                            <textarea class="form-control" name="remark" id="remark"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer btn-toolbar p-2">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveUCBtn">Save</button>
            </div>
        </div>


    </div>
</div>