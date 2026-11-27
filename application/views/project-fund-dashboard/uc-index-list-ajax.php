 <div class="primary-fund-container">
          <div class="primary-fund-card">
            <h2 class="primary-fund-title"><i class="bi bi-currency-rupee"></i>Sanctioned Amount</h2>
            <div class="primary-sub-fund-card  inner-two-column clickable-card" data-type="projectSanctionAmount" data-title="Project List and Sanction Amount">
              <div class="subcard-box">
                <span class="fund-no" id="sanctioned_cr_display"></span>
                <span class="fund-text">Amount <small>(In Cr.)</small></span>
              </div>
              <div class="subcard-box">
                <span class="fund-no" id="no_of_project"></span>
                <span class="fund-text">Projects</span>
              </div>
            </div>
          </div>
          <div class="primary-fund-card">
            <h2 class="primary-fund-title"><i class="fas fa-sync-alt"></i>Demand & Processed (In Cr.)</h2>

            <div class="primary-sub-fund-card  inner-three-column clickable-card" data-type="DemandProcessed" data-title="Demand & Processed">
              <div class="subcard-box bg-green-light">
                <span class="fund-no" id="demand_cr_display"></span>
                <span class="fund-text">Demand</span>
              </div>
              <div class="subcard-box bg-green-light">
                <span class="fund-no" id="process_cr_display"></span>
                <span class="fund-text">Processed</span>
              </div>
              <div class="subcard-box bg-warning-light">
                <span class="fund-no" id="process_pending_cr_display"></span>
                <span class="fund-text">Pending</span>
              </div>
            </div>
          </div>
          <div class="primary-fund-card">
            <h2 class="primary-fund-title"><i class="fas fa-certificate"></i>Utilization Certificate (In Cr.)</h2>
            <div class="primary-sub-fund-card inner-two-column  clickable-card" data-type="UtilizationCertificate" data-title="Utilization Certificate">
              <div class="subcard-box bg-green-light">
                <span class="fund-no" id="uc_cr_display"></span>
                <span class="fund-text">Received</span>
              </div>
              <div class="subcard-box bg-warning-light">
                <span class="fund-no" id="uc_pending_cr_display"></span>
                <span class="fund-text">Pending</span>
              </div>
            </div>
          </div>
        </div> 
 <div class="row">
   <div class="col-lg-6 col-md-6 col-sm-6 col-12 mb-3">
     <div class="graph-pie-card">
       <h2 class="graph-title">Demand</h2>
       <div id="demandChart"></div>
     </div>
   </div>
   <!-- ./col -->

   <div class="col-lg-6 col-md-6 col-sm-6 col-12 mb-3">
     <div class="graph-pie-card">
       <h2 class="graph-title">Utilisation Certificate</h2>
       <div id="utilisationChart"></div>
     </div>
   </div>
     <!-- ./col -->
          <div class="col-lg-12 col-md-12 col-sm-12 col-12 mb-3">
            <div class=" graph-pie-card ">
              <h2 class="graph-title">Budget Type Sanctioned, fund process and pending </h2>
              <!-- <div id="BudgetTypeChart"></div> -->
               <div class="budget-chart-scroll">
                  <div id="BudgetTypeChart"></div>
              </div>
            </div>
          </div>
          <!-- ./col -->
 </div>

 <div class="table-responsive mt-4">
    <table class="table table-bordered table-striped" id="budgetSummaryTable">
        <thead class="bg-primary text-white">
            <tr>
                <th>Sr. No.</th>
                <th>Budget Head / Agency</th>
                <th>Sanctioned <small>(Cr)</small></th>
                <th>Demand <small>(Cr)</small></th>
                <th>Processed <small>(Cr)</small></th>
                <th>Pending <small>(Demand-Proc)</small></th>
                <th>UC Received <small>(Cr)</small></th>
                <th>UC Pending <small>(Proc-UC Received)</small></th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (!empty($finalAgencyList)) {
                $sr = 1;
                foreach ($finalAgencyList as $row) {
                    // Calculations
                    $sanctioned = $row['agency_amount'];
                    $demand     = $row['total_demand'];
                    $process    = $row['total_process'];
                    $uc         = $row['total_uc'];
                    
                    $pendingProcess = $demand - $process;
                    $pendingUC      = $process - $uc;
            ?>
                <tr>
                    <td data-title="Sr. No."><?= $sr++; ?></td>
                    <td data-title="Budget Head / Agency"><strong><?= $row['agency_name']; ?></strong></td>
                    
                    <td data-title="Sanctioned (Cr)>" class="text-end"><?= amount_in_cr($sanctioned); ?></td>
                    <td data-title="Demand (Cr)" class="text-end"><?= amount_in_cr($demand); ?></td>
                    <td data-title="Processed (Cr)" class="text-end text-success"><?= amount_in_cr($process); ?></td>
                    <td data-title="Pending (Demand-Proc)" class="text-end text-danger"><?= amount_in_cr($pendingProcess); ?></td>
                    <td data-title="UC Received (Cr)" class="text-end text-primary"><?= amount_in_cr($uc); ?></td>
                    <td data-title="UC Pending (Proc-UC Received)" class="text-end fw-bold text-danger"><?= amount_in_cr($pendingUC); ?></td>
                </tr>
            <?php 
                } 
            } else {
                echo "<tr><td colspan='9' class='text-center'>No Data Found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

 <table id="demandProcessUCTable" class="table-bordered table">
   <thead>
     <tr>
       <th>Sr. No.</th>
       <th>Agency</th>
       <th>Project</th>
       <th>Sanctioned Amount</th>
       <th>Demand Amount</th>
       <th class="bg-light-success">Processed Amount</th>
       <th class="bg-light-red">Processed Pending Amount</th>
       <th>UC Submitted (Count)</th>
       <th class="bg-light-success">UC Raised</th>
       <th>Last UC Submitted</th>
       <th class="bg-light-red">UC Pending</th>
     </tr>
   </thead>
   <tbody>
     <?php
      $totalProjectSum  = 0;
      $totalSanctionedSum  = 0;
      $totalDemandSum  = 0;
      $totalProcessSum = 0;
      $totalUCSum      = 0;
      $totalProcessPendingSum       = 0;
      $totalUCPendingSum           = 0;

      if (!empty($DemandAndProcessData)) {
        $i = 1;
        foreach ($DemandAndProcessData as $row) {

          // ===== Calculations (Define once) =====
          $totalsanctioned   = (float)$row->total_fund_sanctioned;
          $totalDemand   = (float)$row->total_demand;
          $totalProcess  = (float)$row->total_process;
          $totalUC       = (float)$row->total_uc_released;

          $processPending = $totalDemand - $totalProcess;
          $ucPending      = $totalProcess - $totalUC;

          



          //=================Sum For PIE chart=============

          // ===== SUM for pie chart =====
        
          $totalProjectSum           += $totalProjectSum+1;
          $totalSanctionedSum        += $totalsanctioned;
          $totalDemandSum            += $totalDemand;
          $totalProcessSum           += $totalProcess;
          $totalUCSum                += $totalUC;
          $totalProcessPendingSum    += $processPending;
          $totalUCPendingSum         += $ucPending;



      ?>
         <tr>
           <td data-title="Sr. No."><?= $i++; ?></td>
           <td data-title="Agency"><?= $row->agency_name; ?></td>
           <td data-title="Project"><?= $row->project_title; ?></td>

           <td data-title="Sanctioned Amount">
             <div class="amount-number">
               <?= moneyFormatIndia($row->total_fund_sanctioned); ?>
             </div>
           </td>
           <td data-title="Demand Amount">
             <div class="amount-number">
               <?= moneyFormatIndia($totalDemand); ?>
             </div>
           </td>

           <td data-title="Processed Amount">
             <div class="amount-number">
               <?= moneyFormatIndia($totalProcess); ?>
             </div>
           </td>

           <td data-title="Processed Pending Amount">
             <div class="amount-number">
               <?= moneyFormatIndia($processPending); ?>
             </div>
           </td>

           <td data-title="UC Submitted (Count)">
             <b class="uc-count"
               style="cursor:pointer;color:#007bff;"
               data-projectid="<?= $row->project_id ?>">
               <?= $row->total_uc_count; ?>
             </b>
           </td>

           <td data-title="UC Raised">
             <div class="amount-number">
               <?= moneyFormatIndia($totalUC); ?>
             </div>
           </td>

           <td data-title="Last UC Submitted">
             <span class="date-td">
               <?= !empty($row->last_uc_created_on)
                  ? date('d-m-Y H:i:s', strtotime($row->last_uc_created_on))
                  : '' ?>
             </span>
           </td>

           <td data-title="UC Pending">
             <div class="amount-number">
               <b><?= moneyFormatIndia($ucPending); ?></b>
             </div>
           </td>
         </tr>
     <?php }
      } ?>
   </tbody>
 </table>
 
 <script>
   renderDemandChart(
     <?= round(max(0, $totalDemandSum), 2) ?>,
     <?= round(max(0, $totalProcessSum), 2) ?>,
     <?= round(max(0, $totalProcessPendingSum), 2) ?>
   );

   renderUtilisationChart(
     <?= round(max(0, $totalUCSum), 2) ?>,
     <?= round(max(0, $totalUCPendingSum), 2) ?>
   );
 
//    var categories = ['Simhasth Fund', 'Mandir Fund', 'Amrut Fund'];
// var sanction = [100, 200, 150];
// var demand = [80, 180, 120];
// var process = [70, 150, 100];
// var uc = [50, 100, 80];

// // Function Call
// renderBudgetTypeChart(categories, sanction, demand, process, uc);



$(document).ready(function() {
   $('#sanctioned_cr_display').text('<?= amount_in_cr($totalSanctionedSum) ?>');
   $('#no_of_project').text('<?= count($DemandAndProcessData) ?>');
   $('#demand_cr_display').text('<?= amount_in_cr($totalDemandSum) ?>');
   $('#process_cr_display').text('<?= amount_in_cr($totalProcessSum) ?>');
   $('#process_pending_cr_display').text('<?= amount_in_cr($totalProcessPendingSum) ?>');
   $('#uc_cr_display').text('<?= amount_in_cr($totalUCSum) ?>');
   $('#uc_pending_cr_display').text('<?= amount_in_cr($totalUCPendingSum) ?>');
});
 </script>

 <?php
// PHP Arrays initialize karein
$chartCategories = [];
$chartSanction   = [];
$chartDemand     = [];
$chartProcess    = [];
$chartUC          = [];

foreach ($finalAgencyList as $row) {
    // 1. Categories (Names)
    $chartCategories[] = $row['agency_name'];
    
    // 2. Data points (Amounts ko In Cr. mein convert karna behtar rahega graph ke liye)
    // Agar direct amount bhejna hai toh amount_in_cr() hata dein
    $chartSanction[]   = $row['agency_amount'];
    $chartDemand[]     = $row['total_demand'];
    $chartProcess[]    = $row['total_process'];
    $chartUC[]         = $row['total_uc'];
}
?>

<script>
    // PHP arrays ko JSON mein convert karke JS variables mein assign karein
    var categories = <?php echo json_encode($chartCategories); ?>;
    var sanction   = <?php echo json_encode($chartSanction); ?>;
    var demand     = <?php echo json_encode($chartDemand); ?>;
    var process    = <?php echo json_encode($chartProcess); ?>;
    var uc          = <?php echo json_encode($chartUC); ?>;

    // Function Call
    renderBudgetTypeChart(categories, sanction, demand, process, uc);
</script>