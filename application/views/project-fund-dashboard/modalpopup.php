 <?php if ($type == 'projectSanctionAmount') { ?>
   <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper">
     <table id="modalPopupTable" class="table table-bordered table-striped text-wrap-table mb-0">
       <thead>
         <tr>
           <th>Sr. No.</th>
           <th>Project </th>
           <th>Sanctioned Amount </th>
         </tr>
       </thead>
       <tbody>
         <?php if (!empty($ProjectFundSanctionedAmount)) {
            $i = 1;
            foreach ($ProjectFundSanctionedAmount as $row) { ?>
             <tr>
               <td data-title="Sr. No."><?= $i++; ?></td>
               <td data-title="Project">
                <span class="project-td-wrapper">
                  <?= $row->project_title; ?>
                </span>
               </td>
               <td data-title="Sanctioned Amount">
                 <div class="amount-td-wrapper">
                   <?php if (!empty($row->total_fund_sanctioned)): ?>
                     <div class="amount-number">
                       <?= formatNumberIntl($row->total_fund_sanctioned); ?>
                     </div>
                     <div class="amount-words">
                       (<?= numberToIndianWords($row->total_fund_sanctioned); ?>)
                     </div>
                   <?php endif; ?>
                 </div> 
               </td>
             </tr>
         <?php }
          } ?>
       </tbody>
     </table>
   </div>
 <?php } ?>



 <?php if ($type == 'DemandProcessedProject' OR $type == 'DemandProcessedLA') { ?>


   <?php
    $totalDemandAmount    = 0;
    $totalProcessedAmount = 0;
    $totalPendingAmount   = 0;
    $totalSurrenderAmount   = 0;

    if (!empty($ProjectDPAmount)) {
      foreach ($ProjectDPAmount as $row) {
        $totalDemandAmount    += $row['total_demand_amount'] ?? 0;
        $totalProcessedAmount += $row['total_processed_amount'] ?? 0;
        $totalSurrenderAmount += $row['total_Surrender_amount'] ?? 0;
        $totalPendingAmount   += $row['pending_amount'] ?? 0;
      }
    }
    ?>

   <div class="primary-fund-container fund-modal-container">
     <div class="primary-fund-card modal-card bg-primary-light">
       <span class="dmn-amount-text"><i class="mdi mdi-cash-plus"></i>Demand Amount</span>
       <h2 class="dmnd-amount-value">
         <?= formatNumberIntl($totalDemandAmount); ?>
         <small>(<?= numberToIndianWords($totalDemandAmount); ?>)</small>
       </h2>
     </div>
     <div class="primary-fund-card modal-card bg-success-light">
       <span class="dmn-amount-text"><i class="mdi mdi-cash-check"></i>Processed Amount</span>
       <h2 class="dmnd-amount-value">
         <?= formatNumberIntl($totalProcessedAmount); ?>
         <small>(<?= numberToIndianWords($totalProcessedAmount); ?>)</small>
       </h2>
     </div>
     <div class="primary-fund-card modal-card bg-yellow-light">
       <span class="dmn-amount-text"><i class="mdi mdi-cash-clock"></i>Surrender Amount</span>
       <h2 class="dmnd-amount-value">
         <?= formatNumberIntl($totalSurrenderAmount); ?>
         <small>(<?= numberToIndianWords($totalSurrenderAmount); ?>)</small>
       </h2>
     </div>
   </div>

   <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper">
     <table class="table table-bordered table-striped text-wrap-table mb-0" id="modalPopupTable">
       <thead>
         <tr>
           <th>Sr. No.</th>
           <th>Department (Raised By)</th>
           <th>Agency</th>
           <th>Total Demands Raised</th>
           <th>Demand Amount (INR)</th>
           <th>Amount Processed (INR)</th>
           <th>Surrender Amount (INR)</th>
         </tr>
       </thead>
       <tbody>
         <?php if (!empty($ProjectDPAmount)) {
            $i = 1;
            foreach ($ProjectDPAmount as $row) {
          ?>
             <tr>
               <td data-title="Sr. No."><?= $i++; ?></td>
               <td data-title="Department (Raised By)"><?= $row['fund_rase_department']; ?></td>
               <td data-title="Agency" class="text-primary viewAgencyWiseSummary" style="cursor:pointer;"
                 data-department-id="<?= $row['department_id'] ?>"><b><?= $row['total_agencies']; ?></b>
               </td>

               <td data-title="Total Demands Raised" class="text-primary viewDepartmentDemands" style="cursor:pointer;"
                 data-department-id="<?= $row['department_id'] ?>"><b><?= $row['total_demands']; ?></b>
               </td>

               <td data-title="Demand Amount (INR)">
                 <div class="amount-td-wrapper">
                   <?php if (!empty($row['total_demand_amount'])): ?>
                     <span class="amount-number">
                       <?= formatNumberIntl($row['total_demand_amount']); ?>
                     </span>
                     <span class="amount-words">
                       (<?= numberToIndianWords($row['total_demand_amount']); ?>)
                     </span>
                   <?php endif; ?>
                 </div>
               </td>
               <td data-title="Amount Processed (INR)">
                 <div class="amount-td-wrapper">
                   <?php if (!empty($row['total_processed_amount'])): ?>
                     <span class="amount-number">
                       <?= formatNumberIntl($row['total_processed_amount']); ?>
                     </span>
                     <span class="amount-words">
                       (<?= numberToIndianWords($row['total_processed_amount']); ?>)
                     </span>
                   <?php endif; ?>
                 </div>
               </td>

               <td data-title="Pending Amount (INR)">
                 <div class="amount-td-wrapper">
                   <?php if (!empty($row['total_Surrender_amount'])): ?>
                     <span class="amount-number">
                       <?= formatNumberIntl($row['total_Surrender_amount']); ?>
                     </span>
                     <span class="amount-words">
                       (<?= numberToIndianWords($row['total_Surrender_amount']); ?>)
                     </span>
                   <?php endif; ?>
                 </div>
               </td>

             </tr>
         <?php }
          } ?>
       </tbody>
     </table>
   </div>
 <?php } ?>



  <?php if ($type == 'UtilizationCertificate') { ?>


    <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper">
     <table class="table table-bordered table-striped text-wrap-table mb-0" id="modalPopupTable">
       <thead>
         <tr>
           <th>Sr. No.</th>
           <th>Project</th>
           <th>No of UC Count</th>
           <th>UC Amount (INR)</th>
           
         </tr>
       </thead>
       <tbody>
         <?php if (!empty($ProjectUCAmount)) {
            $i = 1;
            foreach ($ProjectUCAmount as $row) {
             if (!empty($row->total_uc_amount) && $row->total_uc_amount > 0){
          ?>
             <tr>
               <td data-title="Sr. No."><?= $i++; ?></td>
               <td data-title="Project"> <?=  $row->project_title?></td>
               <td data-title="No Of UC Count"> 
                   <b class="uc-count" style="cursor:pointer;color:#007bff;" data-projectid="<?=  $row->project_id;?>"><?=  $row->total_uc_uploaded;?>
               </b> 
               </td>
              
              
               <td data-title="UC Amount Processed (INR)">
                <?=  $row->total_uc_amount?>
               </td>

             
             </tr>
         <?php }}
          } ?>
       </tbody>
     </table>
   </div>




  <?php } ?>


  <?php if ($type == 'FinancialProgress') { ?>


    <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper">
     <table class="table table-bordered table-striped text-wrap-table mb-0" id="modalPopupTable">
       <thead>
         <tr>
           <th>Sr. No.</th>
           <th>Project</th>
           <th>Agreement Amount (INR)</th>
           <th>Sanction Amount (INR)</th>
           <th>Fund Disbursed (INR)</th>
           
         </tr>
       </thead>
       <tbody>
         <?php if (!empty($ProjectFPAmount)) {
            $i = 1;
            foreach ($ProjectFPAmount as $row) {
             if (!empty($row->fund_disbursed) && $row->fund_disbursed > 0){
          ?>
             <tr>
               <td data-title="Sr. No."><?= $i++; ?></td>
               <td data-title="Project"> <?=  $row->project_title?></td>
              
              
               <td data-title="Agreement Amount (INR)"> <?=  $row->agreement_amount?></td>
               <td data-title="Sanction Amount (INR)"> <?=  $row->total_fund_sanctioned_amount?></td>
               <td data-title="Fund Disbursed  (INR)"> <?=  $row->fund_disbursed?></td>

             
             </tr>
         <?php }}
          } ?>
       </tbody>
     </table>
   </div>




  <?php } ?>