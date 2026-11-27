 <div class="atr-main-wrapper">
   <div class="container-fluid">
     <div class="atr-count-wrapper">
       <div class="atr-card-wrapper">
         <h2 class="atr-card-title"><i class="fas fa-clipboard-list"></i>Project Allotment</h2>
         <div class="atr-card-toolbar">
           <div class="atr-inner-wrapper openModalPopup" data-title="Inspection Alloted Project List" data-showType="allotedProjectList">
             <span class="atr-wrapper-no text-success-hover"><?=  $allotedProject->allotted_projects ?? 0; ?></span>
             <h3 class="atr-subtitle text-success">Allotted</h3>
           </div>
           <div class="atr-inner-wrapper openModalPopup" data-title="Inspection Alloted Pending Project List" data-showType="allotmentPendingProjectList">
             <span class="atr-wrapper-no text-pending-hover"><?=  $allotedPendingProject->pending_projects  ?? 0; ?></span>
             <h3 class="atr-subtitle text-orange">Pending</h3>
           </div>
         </div>
       </div>
       <!-- ./card-warapper -->
       <div class="atr-card-wrapper">
         <h2 class="atr-card-title"><i class="fas fa-magnifying-glass"></i>Inspection Status</h2>
         <div class="atr-card-toolbar">
           <div class="atr-inner-wrapper openModalPopup" data-title="Inspection Completed Project List" data-showType="InspectionCompletedProjectList">
             <span class="atr-wrapper-no text-success-hover"><?= $projectInspectionData->completed_count ?? 0; ?></span>
             <h3 class="atr-subtitle text-success">Completed</h3>
           </div>
           <div class="atr-inner-wrapper openModalPopup" data-title="Inspection Pending Project List" data-showType="InspectionPendingProjectList">
             <span class="atr-wrapper-no text-pending-hover"><?= $projectInspectionData->pending_count ?? 0; ?></span>
             <h3 class="atr-subtitle text-orange">Pending</h3>
           </div>
         </div>
       </div>
       <!-- ./card-warapper -->
       <div class="atr-card-wrapper">
         <h2 class="atr-card-title"><i class="fas fa-clipboard-check"></i>Action Taken Status</h2>
         <div class="atr-card-toolbar">
           <div class="atr-inner-wrapper openModalPopup" data-title="Action Taken Completed Project List" data-showType="ActionTakenCompletedProjectList">
             <span class="atr-wrapper-no text-success-hover"><?= $projectActionTakenData->total_action_taken_completed_groups ?? 0; ?></span>
             <h3 class="atr-subtitle text-success">Completed</h3>
           </div>
           <div class="atr-inner-wrapper openModalPopup" data-title="Action Taken Pending Project List" data-showType="ActionTakenPendingProjectList">
             <span class="atr-wrapper-no text-pending-hover"><?= $projectActionTakenData->total_action_taken_pending_groups  ?? 0;  ?></span>
             <h3 class="atr-subtitle text-orange">Pending</h3>
           </div>
         </div>
       </div>
       <!-- ./card-warapper -->
       <div class="atr-card-wrapper">
         <h2 class="atr-card-title"><i class="fas fa-check-circle"></i>Approval Status</h2>
         <div class="atr-card-toolbar">
           <div class="atr-inner-wrapper  openModalPopup" data-title="Action Taken Approval Completed Project List" data-showType="ActionTakenApprovalCompletedProjectList">
             <span class="atr-wrapper-no text-success-hover"><?= $projectActionTakenApprovalData->total_action_taken_approval_completed  ?? 0;  ?></span>
             <h3 class="atr-subtitle text-success">Completed</h3>
           </div>
           <div class="atr-inner-wrapper  openModalPopup" data-title="Action Taken Approval Pending Project List" data-showType="ActionTakenApprovalPendingProjectList">
             <span class="atr-wrapper-no text-pending-hover"><?= $projectActionTakenApprovalData->total_action_taken_approval_pending  ?? 0;  ?></span>
             <h3 class="atr-subtitle text-orange">Pending</h3>
           </div>
         </div>
       </div>
       <!-- ./card-warapper  showCauseNoticeTable-->
       <div class="atr-card-wrapper openModalPopup" data-title="Show Cause Notice List" data-showType="showCauseNoticeTable">
         <h2 class="atr-card-title"><i class="fas fa-flag"></i>Show Cause Notice</h2>
         <div class="atr-card-toolbar">
           <div class="atr-inner-wrapper">
             <span class="atr-wrapper-no text-success-hover"><?= $scn_release_count  ?? 0;  ?></span>
             <h3 class="atr-subtitle text-success">Issued</h3>
           </div>
           <div class="atr-inner-wrapper">
             <span class="atr-wrapper-no text-pending-hover"><?= $scn_response_count  ?? 0;  ?></span>
             <h3 class="atr-subtitle text-orange">Response Pending</h3>
           </div>
         </div>
       </div>
       <!-- ./card-warapper -->
     </div>
   </div>
 </div>
 <div class="container-fluid mb-3">
   <div class="row">
     <div class="col-lg-4 col-md-6 col-sm-12">
       <div class="atr-graph-container">
         <div id="pendingStatusChart"></div>
       </div>
     </div>
     <div class="col-lg-8 col-md-12 col-sm-12">
       <div class="atr-graph-container">
        <div class="chart-wrapper">
          <div id="statusBarChart"></div>
      </div>
       </div>
     </div>
   </div>
 </div>

 <script>
   $(document).ready(function() {

     var options = {
       series: [<?= $projectInspectionData->pending_count ?>, <?= $projectActionTakenData->total_action_taken_pending_groups ?>, <?= $projectActionTakenApprovalData->total_action_taken_approval_pending ?>],
       chart: {
         type: 'pie',
         height: 300
       },
       labels: [
         'Inspection Pending',
         'Action Taken Pending',
         'Approval Pending'
       ],
       colors: ['#006D77', '#FF8A5B', '#3A7D44'],
       legend: {
         position: 'bottom',
         fontSize: '14px',
         fontWeight: 500,
         markers: {
           shape: 'square'
         }
       },
       dataLabels: {
         enabled: true,
         style: {
           fontSize: '14px',
           fontWeight: 'bold',
           colors: ['#000']
         }
       },
       stroke: {
         width: 2,
         colors: ['#fff']
       }
     };

     var chart = new ApexCharts(document.querySelector("#pendingStatusChart"), options);
     chart.render();




     var highchartData = <?= json_encode($HighchartData); ?>;

     var dates = highchartData.map(item => item.date);
     var alloted = highchartData.map(item => item.total_alloted);
     var inspection = highchartData.map(item => item.total_inspection);
     var actionTaken = highchartData.map(item => item.total_action_taken);
     var approval = highchartData.map(item => item.total_approval);

         const widthPerCategory = 90; // 90-100px works well for 4 bars
    const chartWidth = Math.max(
        document.querySelector(".chart-wrapper").clientWidth,
        dates.length * widthPerCategory
    );
    document.getElementById("statusBarChart").style.width = chartWidth + "px";

     var options = {
    series: [
        {
            name: 'Alloted',
            data: alloted
        },
        {
            name: 'Inspection',
            data: inspection
        },
        {
            name: 'Action Taken',
            data: actionTaken
        },
        {
            name: 'Approval',
            data: approval
        }
    ],

    chart: {
        type: 'bar',
        height: 400,
        toolbar: {
            show: true
        }
    },

    colors: [
        '#006D77',
        '#FF8A5B',
        '#3A7D44',
        '#118AB2'
    ],

    plotOptions: {
        bar: {
            horizontal: false,
            columnWidth: '80%',
            borderRadius: 2
        }
    },

    dataLabels: {
        enabled: true,
        style: {
           colors: ['#000']
         }
    },

    legend: {
        position: 'top'
    },

    xaxis: {
        categories: dates,
        labels: {
            rotate: -45,
            rotateAlways: true,
            hideOverlappingLabels: true,
            trim: false
        }
    },

    grid: {
        borderColor: '#e5e5e5'
    }
}

     var chart = new ApexCharts(document.querySelector("#statusBarChart"), options);
     chart.render();

   });
 </script>