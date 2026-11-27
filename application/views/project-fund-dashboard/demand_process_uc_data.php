<table id="demandProcessUCTable" class="table-bordered table text-wrap-table">
    <thead>
        <tr>
            <th>Sr. No.</th>

            <?php if ($reportType === 'Department') { ?>
                <th>Department</th>
                <th>No. of Projects</th>

            <?php } elseif ($reportType === 'Agency') { ?>
                <th>Department</th>
                <th>Agency</th>
                <th>No. of Projects</th>

            <?php } else { // Project 
            ?>
                <th>Department</th>
                <th>Agency</th>
                <th>Project</th>
               
            <?php } ?>

            <th>Sanctioned Amount</th>
            <th>Demand Amount</th>
            <th class="bg-light-success">Processed Amount</th>
            <th class="bg-light-red">Surrender Amount</th>
            <th class="bg-light-success">UC Raised</th>
            <th class="bg-light-red">UC Pending</th>
              <?php if ($reportType === 'Project') { ?>
               <th>Agreement Amount (₹)</th>
                <th>Financial Progress (%)</th>
              <?php } ?>
                <th>Financial Amount (₹)</th>
                <th>LA Progress Amount (₹)</th>
        </tr>
    </thead>

    <tbody>
        <?php
        $totalFinacialAmount = 0;
        if (!empty($DemandAndProcessData)) {
            $i = 1;
            foreach ($DemandAndProcessData as $row) {

                
                 $totalFinacialAmount += $row->total_financial_amount;

                $pendingAmount = $row->total_process_amount - $row->total_uc_amount - $row->total_surrender_amount;
        ?>
                <tr>
                    <td data-title="Sr. No."><?= $i++; ?></td>

                    <?php if ($reportType === 'Department') { ?>

                        <td data-title="Department"><?= $row->department_name; ?></td>
                        <td data-title="No. of Projects" style="cursor:pointer;color:#007bff;" class="projectWiseDemandProcess text-center" data-title="Department : <?= $row->department_name; ?>" data-type="Department" data-departmentId="<?= $row->project_department_id; ?>"><b><?= $row->project_count; ?></b></td>

                    <?php } elseif ($reportType === 'Agency') { ?>

                        <td data-title="Department"><?= $row->department_name; ?></td>
                        <td data-title="Agency"><?= $row->agency_name; ?></td>
                        <td data-title="No. of Projects" style="cursor:pointer;color:#007bff;" class="projectWiseDemandProcess text-center" data-title="Agency : <?= $row->agency_name; ?> (<?= $row->department_name; ?>)" data-type="agency" data-departmentId="<?= $row->project_department_id; ?>" data-agencyId="<?= $row->executing_agency_id; ?>"><b><?= $row->project_count; ?></b></td>

                    <?php } else { // Project 
                    ?>

                        <td data-title="Department"><?= $row->department_name; ?></td>
                        <td data-title="Agency"><?= $row->agency_name; ?></td>
                        <td data-title="Project"><?= $row->project_title; ?></td>


                    <?php } ?>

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
                            -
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
                            -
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
                    <td data-title="Surrender Amount">
                        <?php if (!empty($row->total_surrender_amount && $row->total_surrender_amount > 0)) { ?>
                             <div class="amount-td-wrapper">
                                <div class="amount-number">
                                    <?= moneyFormatIndia($row->total_surrender_amount) ?>
                                </div>
                                <div class="amount-words">
                                    <?= numberToIndianWords($row->total_surrender_amount) ?>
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
                            <b></b>
                            
                        <?php } else { ?>
                            -
                        <?php } ?>
                    </td>

                     <?php if ($reportType === 'Project') { ?>
                          <td data-title="Agreement Amount (₹)">
                            <div class="amount-td-wrapper">
                                <div class="amount-number">
                                    <?= moneyFormatIndia($row->agreement_amount) ?>
                                </div>
                                <div class="amount-words">
                                    <?= $row->agreement_amount;?>
                                    <?= !empty($row->agreement_amount) ? numberToIndianWords(round((float)str_replace(',', '', $row->agreement_amount))) : '' ?>                                </div>
                            </div> 
                        </td>
                        <td data-title="Financial Progress (%)"><?= $row->financial_progress; ?></td>

                       

                    <?php } ?>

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
     <input type="hidden" name="total_financial_amount_txt" id="total_financial_amount_txt" value="<?= amount_in_cr($totalFinacialAmount)?>" >
</table>