<table id="projectdemandProcessUCTable" class="table-bordered table text-wrap-table">
    <thead>
        <tr>
            <th>Sr. No.</th> 
            <th>Department</th>
            <th>Agency</th>
            <th>Project</th>
            <th>Sanctioned Amount</th>
            <th>Demand Amount</th>
            <th class="bg-light-success">Processed Amount</th>
            <th class="bg-light-red">Processed Pending Amount</th>
            <th class="bg-light-success">UC Raised</th>
            <th class="bg-light-red">UC Pending</th>
            <th>Financial Amount (₹)</th>
            <th>LA Progress Amount (₹)</th>
        </tr>
    </thead>

    <tbody>
        <?php
        if (!empty($DemandAndProcessData)) {
            $i = 1;
            foreach ($DemandAndProcessData as $row) {

                $pendingAmount = $row->total_process_amount - $row->total_uc_amount;
        ?>
                <tr>
                    <td data-title="Sr. No."><?= $i++; ?></td>  
                    <td data-title="Department"><?= $row->department_name; ?></td>
                    <td data-title="Agency"><?= $row->agency_name; ?></td>
                    <td data-title="Project"><?= $row->project_title; ?></td> 
                    <td data-title="Sanctioned Amount">
                        <?php if (!empty($row->total_sanctioned_amount && $row->total_sanctioned_amount > 0)) { ?>
                            <div class="amount-td-wrapper">
                                <div class="amount-number">
                                    <?= moneyFormatIndia($row->total_sanctioned_amount) ?>
                                </div>
                                <div class="amount-words">
                                    <?= numberToIndianWords($row->total_sanctioned_amount) ?>
                                </div>
                            </div>  
                        <?php } else { ?> 
                        <?php } ?>
                    </td>
                    <td data-title="Demand Amount">
                        <?php if (!empty($row->total_demand_amount && $row->total_demand_amount > 0)) { ?>
                            <div class="amount-td-wrapper">
                                <div class="amount-number">
                                    <?= moneyFormatIndia($row->total_demand_amount) ?>
                                </div>
                                <div class="amount-words">
                                    <?= numberToIndianWords($row->total_demand_amount) ?>
                                </div>
                            </div>  
                        <?php } else { ?> 
                        <?php } ?>
                    </td>

                    <td data-title="Processed Amount">
                        <?php if (!empty($row->total_process_amount && $row->total_process_amount > 0)) { ?>
                            <div class="amount-td-wrapper">
                                <div class="amount-number">
                                    <?= moneyFormatIndia($row->total_process_amount) ?>
                                </div>
                                <div class="amount-words">
                                    <?= numberToIndianWords($row->total_process_amount) ?>
                                </div>
                            </div>
                            
                        <?php } else { ?>
                            -
                        <?php } ?>
                    </td>

                    <td data-title="Processed Pending Amount">
                        <?php if (!empty($row->total_pending_amount) && $row->total_pending_amount > 0) { ?>
                            <div class="amount-td-wrapper">
                                <div class="amount-number">
                                    <?= moneyFormatIndia($row->total_pending_amount) ?>
                                </div>
                                <div class="amount-words">
                                    <?= numberToIndianWords($row->total_pending_amount) ?>
                                </div>
                            </div>
                            
                        <?php } else { ?>
                            -
                        <?php } ?>
                    </td>

                    <td data-title="UC Raised">
                        <?php if (!empty($row->total_uc_amount) && $row->total_uc_amount != '0.00' && $row->total_uc_amount > 0) { ?>
                            <div class="amount-td-wrapper">
                                <div class="amount-number">
                                    <?= moneyFormatIndia($row->total_uc_amount) ?>
                                </div>
                                <div class="amount-words">
                                    <?= numberToIndianWords($row->total_uc_amount) ?>
                                </div>
                            </div>
                             
                        <?php } else { ?>
                            -
                        <?php } ?>
                    </td>

                    <td data-title="UC Pending">
                        <?php if (!empty($pendingAmount) && $pendingAmount > 0) { ?>
                            <div class="amount-td-wrapper">
                                <div class="amount-number">
                                    <?= moneyFormatIndia($pendingAmount) ?>
                                </div>
                                <div class="amount-words">
                                  <?= numberToIndianWords($pendingAmount) ?>
                                </div>
                            </div> 
                        <?php } else { ?>
                            -
                        <?php } ?>
                    </td>

                     <td data-title="Financial Amount (₹)">
                            
                             <div class="amount-td-wrapper">
                               
                                <div class="amount-number" >
                                    <?= moneyFormatIndia($row->total_financial_amount) ?>
                                  
                                </div>
                                <div class="amount-words">
                                    <?= numberToIndianWords($row->total_financial_amount) ?>
                                </div>
                            </div> 
                        </td>

                     <td data-title="LA Progress Amount (₹)">
                            
                             <div class="amount-td-wrapper">
                               
                                <div class="amount-number" >
                                    <?= moneyFormatIndia($row->total_la_progress_amount) ?>
                                  
                                </div>
                                <div class="amount-words">
                                    <?= numberToIndianWords($row->total_la_progress_amount) ?>
                                </div>
                            </div> 
                        </td>


                </tr>
        <?php
            }
        }
        ?>
    </tbody>
</table>