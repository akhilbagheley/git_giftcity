      <div class="summary-dashboard-wrapper mb-3">
                <!-- ================== PROJECT PLAN / PHYSICAL PROGRESS ================== -->
        <div class="summary-dashbpard-container">
          <div class="summary-dashboard-column" id="fullViewCard12">
            <div class="summary-header-toolbar">
              <h2 class="summary-heading">Project Plan Created / Verified</h2>
              <div class="btn-toolbar-links">
                <a href="javascript:void(0);" class="fullscreen-btn">
                  <i class="mdi mdi-finance"></i>
                  <span class="btn-text">Plan Created / Verified Dashboard</span>
                </a>
                <a href="javascript:void(0);" class="fullscreen-btn" data-fullscreen-target="#fullViewCard12">
                  <i class="fa fa-expand-arrows-alt"></i> <span class="btn-text">Full Screen</span>
                </a>
              </div>
            </div>
         
            <ul class="list-summary-wrapper five-column-grid">

              <!-- Work Order Issued -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-success openModalPopup"
                  data-title="Work Order Issued List"
                  data-showType="workOrderissued">
                  <span class="text-label">Work Order Issued</span>
                  <span class="text-count-label"><?= $projectPlanProgress['counts']['work_order_yes']; ?></span>
                  <i class="mdi mdi-file-send-outline card-right-icon"></i>
                </a>
              </li>

               <!-- Implement Started -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-success openModalPopup"
                  data-title="Work Order Issued List"
                  data-showType="ImplementStarted">
                  <span class="text-label"><?= $this->lang->line('implementation_started') ?></span>
                  <span class="text-count-label"><?= $projectPlanProgress['counts']['implementation_started']; ?></span>
                  <i class="mdi mdi-file-send-outline card-right-icon"></i>
                </a>
              </li>

              <!-- Plan Created -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-success openModalPopup"
                  data-title="Project Plan Created List"
                  data-showType="planCreated">
                  <span class="text-label">Plan Created</span>
                  <span class="text-count-label"><?= $projectPlanProgress['counts']['project_plan_created_yes']; ?></span>
                   <i class="mdi mdi-clipboard-check-outline card-right-icon"></i>
                </a>
              </li>

              <!-- Plan Pending -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-danger blink-card  openModalPopup"
                  data-title="Project Plan Pending List"
                  data-showType="planPending">
                  <span class="text-label">Plan Pending</span>
                  <span class="text-count-label"><?= $projectPlanProgress['counts']['project_plan_created_no']; ?></span>
                  <i class="mdi mdi-clock-outline card-right-icon"></i>
                </a>
              </li>

              <!-- Plan Incorrect -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area openModalPopup"
                  data-title="Project Plan Incorrect List"
                  data-showType="planIncorrect">
                  <span class="text-label">Plan Incorrect</span>
                  <span class="text-count-label"><?= $projectPlanProgress['counts']['project_plan_incorrect']; ?></span>
                  <i class="mdi mdi-alert-circle-outline card-right-icon"></i>
                </a>
              </li>

            </ul>
          </div>



          <div class="summary-dashboard-column" id="fullViewCard13">
            <div class="summary-header-toolbar bg-header-danger">
              <h2 class="summary-heading">Physical Progress Updated</h2>
              <div class="btn-toolbar-links">
                <a href="javascript:void(0);" class="fullscreen-btn">
                  <i class="mdi mdi-finance"></i>
                  <span class="btn-text">Physical Progress Dashboard</span>
                </a>
                <a href="javascript:void(0);" class="fullscreen-btn" data-fullscreen-target="#fullViewCard13">
                  <i class="fa fa-expand-arrows-alt"></i> <span class="btn-text">Full Screen</span>
                </a>
              </div>
            </div>

            <ul class="list-summary-wrapper four-column-grid">
              <!-- Plan Verified -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-success openModalPopup"
                  data-title="Project Plan Verified List"
                  data-showType="Project_plan_verified">
                  <span class="text-label">Plan Verified</span>
                  <span class="text-count-label"><?= $projectPlanProgress['counts']['Project_plan_verified']; ?></span>
                  <i class="mdi mdi-check-decagram-outline card-right-icon"></i>
                </a>
              </li>

              <!-- Progress updated in last 0 to 7 Days -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area  summary-bg-success blink-card  openModalPopup"
                  data-title="Progress updated in last 0 to 7 Days List"
                  data-showType="physcialProgress7days">
                  <span class="text-label">Progress updated in last 0 to 7 Days</span>
                  <span class="text-count-label"><?= $projectPlanProgress['within_7_days_count']; ?></span>
                   <i class="mdi mdi-progress-check card-right-icon"></i>
                </a>
              </li>

              <!-- Progress updated in last 8 to 15 Days -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-danger blink-card-dark  blink-card  openModalPopup"
                  data-title="Progress updated in last 8 to 15 Days List"
                  data-showType="physcialProgress8to15days">
                  <span class="text-label">Progress updated in last 8 to 15 Days</span>
                  <span class="text-count-label"><?= $projectPlanProgress['between_8_15_days_count']; ?></span>
                  <i class="mdi mdi-progress-clock card-right-icon"></i>
                </a>
              </li>

              <!-- Progress updated in last more > 15 Days -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-danger blink-card-dark  blink-card openModalPopup"
                  data-title="Progress updated in last more > 15 Days List"
                  data-showType="physcialProgressMoreThan15days">
                  <span class="text-label">Progress updated in last more &gt; 15 Days</span>
                  <span class="text-count-label"><?= $projectPlanProgress['more_than_15_days_count']; ?></span>
                  <i class="mdi mdi-progress-alert card-right-icon"></i>
                </a>
              </li>
            </ul>
          </div>
        </div>
        <!-- ==================  Photos ================== -->
        <div class="summary-dashbpard-container">
          <div class="summary-dashboard-column" id="fullViewCard4">
            <div class="summary-header-toolbar bg-header-info">
              <h2 class="summary-heading">Photos</h2>
              <div class="btn-toolbar-links">
                <a href="<?= base_url('MediaDashboard') ?>" class="fullscreen-btn">
                  <i class="fas fa-clipboard-check"></i>
                  <span class="btn-text">Media Dashboard</span>
                </a>
                <a href="javascript:void(0);" class="fullscreen-btn" data-fullscreen-target="#fullViewCard4">
                  <i class="fa fa-expand-arrows-alt"></i>
                  <span class="btn-text">Full Screen</span>
                </a>
              </div>
            </div>
            <ul class="list-summary-wrapper five-column-grid">
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area openModalPopup"
                  data-title="Total Project"
                  data-showType="total_project">
                  <span class="text-label">Total Project</span>
                  <span class="text-count-label"><?= count($mediaDashboard['total_project']); ?></span>
                  <i class="fas fa-project-diagram card-right-icon"></i>
                </a>
              </li>

              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area openModalPopup"
                  data-title="Project Under Execution (Work Order Issued)"
                  data-showType="projects_under_execution">
                  <span class="text-label">Project Under Execution </span>
                  <span class="text-count-label"><?= count($mediaDashboard['projects_under_execution']); ?></span> 
                </a>
              </li>
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area bg-white-text-green openModalPopup"
                  data-title="Total Media Uploaded"
                  data-showType="totalMedia">
                  <span class="text-label">Total Media Uploaded</span>
                  <span class="text-count-label"><?= $mediaDashboard['totalMediaCount']; ?></span>
                  <i class="fa-solid fa-photo-film card-right-icon"></i>
                </a>
              </li>

              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-danger blink-card  openModalPopup"
                  data-title="Projects Where No Media Uploaded List > 8 days"
                  data-showType="Nophoto">
                  <span class="text-label">Project Where No Photo Uploaded</span>
                  <span class="text-count-label"><?= count($mediaDashboard['Nophoto']); ?></span>
                  <i class="fas fa-exclamation-triangle card-right-icon"></i>
                </a>
              </li>
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-danger blink-card-dark  blink-card  openModalPopup"
                  data-title="No Upload (Greater than 7 Days)"
                  data-showType="list_pending_15_days">
                  <span class="text-label">No Upload (Greater than 7 Days)</span>
                  <span class="text-count-label"><?= count($mediaDashboard['list_pending_15_days']); ?></span>
                   <i class="mdi mdi-alert-circle-outline card-right-icon"></i>
                </a>
              </li>

              
              <?php //print_r( $mediaDashboard);?>
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area bg-white-text-green openModalPopup"
                  data-title="Uploaded From Web"
                  data-showType="total_project">
                  <span class="text-label">Uploaded From Web</span>
                  <span class="text-count-label"><?= $mediaDashboard['count_photo_web'][0]->count_photo_web; ?></span>
                  
                  <i class="fa-solid fa-globe card-right-icon"></i>
                </a>
              </li>

              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area bg-white-text-green openModalPopup"
                  data-title="Uploaded From Mobile App"
                  data-showType="total_project">

                  <span class="text-label">Uploaded From Mobile App</span>
                  <span class="text-count-label"><?= $mediaDashboard['count_photo_mobile'][0]->count_photo_mobile; ?></span>
                  

                  <i class="fa-solid fa-mobile-screen-button card-right-icon"></i>
                </a>
              </li>

              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area bg-white-text-green openModalPopup"
                  data-title="Uploaded From Task & Activity"
                  data-showType="total_project">

                  <span class="text-label">Uploaded From Task & Activity</span>
                  <span class="text-count-label"><?= $mediaDashboard['count_photo_activity'][0]->total_activity_photos; ?></span>

                  <i class="fa-solid fa-list-check card-right-icon"></i>
                </a>
              </li>

              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-success openModalPopup"
                  data-title="Project Where Media Uploaded Today"
                  data-showType="uploaded_today">
                  <span class="text-label">Project Where Media Uploaded Today</span>
                  <span class="text-count-label"><?= count($mediaDashboard['uploaded_today']); ?></span>
                   <i class="mdi mdi-cloud-upload-outline card-right-icon"></i>
                </a>
              </li>

              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-success blink-card  openModalPopup"
                  data-title="Uploaded in last 6 days"
                  data-showType="list_pending_7_days">
                  <span class="text-label">Uploaded in last 6 days</span>
                  <span class="text-count-label"><?= count($mediaDashboard['list_pending_7_days']); ?></span>
                  <i class="mdi mdi-clock-outline card-right-icon"></i>
                </a>
              </li>

              

            </ul>
          </div>
          <!-- ./grid-column -->
        </div>
        <!-- ==================  Inspections/Documents Uploads/Show Cause ================== -->
        <div class="summary-dashbpard-container three-column-grid">
          <div class="summary-dashboard-column" id="fullViewCard1">
            <div class="summary-header-toolbar">
              <h2 class="summary-heading">Inspections</h2>
              <div class="btn-toolbar-links">
                <a href="<?= base_url('ATRDashboard/index') ?>" class="fullscreen-btn">
                  <i class="fas fa-clipboard-check"></i>
                  <span class="btn-text">Inspection Dashboard</span>
                </a>
                <a href="javascript:void(0);" class="fullscreen-btn" data-fullscreen-target="#fullViewCard1">
                  <i class="fa fa-expand-arrows-alt"></i>
                  <span class="btn-text">Full Screen</span>
                </a>
              </div>
            </div>
            <ul class="list-summary-wrapper">
              <!-- <li>
                <a href="javascript:void(0);" class="stats-card-area summary-bg-primary openModalPopup" data-title="Inspection Alloted Project List" data-showType="allotedProjectList">
                  <span class="text-label">Allotted</span>
                  <span class="text-count-label"><?= $inspectionDetails['alloted']; ?></span>
                  <i class="fas fa-user-check card-right-icon"></i>
                </a>
              </li> -->

              <li>
                <a href="javascript:void(0);" class="stats-card-area summary-bg-info openModalPopup" data-title="Inspection Completed Project List" data-showType="InspectionCompletedProjectList">
                  <span class="text-label">Report Submitted</span>
                  <span class="text-count-label"><?= $inspectionDetails['ins_completed']; ?></span>
                  <i class="fas fa-file-alt card-right-icon"></i>
                </a>
              </li>

               <li>
                <a href="javascript:void(0);" class="stats-card-area summary-bg-info-secondary openModalPopup" data-title="Action Taken Completed Project List" data-showType="ActionTakenCompletedProjectList">
                  <span class="text-label">Action Taken</span>
                  <span class="text-count-label"><?= $inspectionDetails['action_completed']; ?></span>
                  <i class="fas fa-tools card-right-icon"></i>
                </a>
              </li>

              <li>
                <a href="javascript:void(0);" class="stats-card-area summary-bg-danger openModalPopup" data-title="Action Taken Pending Project List" data-showType="ActionTakenPendingProjectList">
                  <span class="text-label">Action Taken Pending</span>
                  <span class="text-count-label"><?= $inspectionDetails['action_pending']; ?></span>
                  <i class="fas fa-tools card-right-icon"></i>
                </a>
              </li>
             

              <li>
                <a href="javascript:void(0);" class="stats-card-area summary-bg-success openModalPopup" data-title="Action Taken Approval Completed Project List" data-showType="ActionTakenApprovalCompletedProjectList">
                  <span class="text-label">Approved</span>
                  <span class="text-count-label"><?= $inspectionDetails['approved_completed']; ?></span>
                  <i class="fas fa-check-circle card-right-icon"></i>
                </a>
              </li>


            </ul>
          </div>
          <!-- ./grid-column -->
          <div class="summary-dashboard-column" id="fullViewCard2">
            <?php
            //print_r( $countData['AllSummary']);
            $totalUploaded = 0;
            $totalPending = 0;
            $totalProjects = 0;

            if (!empty($countData['AllSummary'])) {
              foreach ($countData['AllSummary'] as $row) {
                $totalUploaded += $row->uploaded;
                $totalPending += $row->pending;
                $totalProjects += $row->total_projects;
              }
            }

            ?>
            <div class="summary-header-toolbar orange">
              <h2 class="summary-heading">Documents Uploads</h2>
              <div class="btn-toolbar-links">
                <a href="<?= base_url('DMSystem') ?>" class="fullscreen-btn">
                  <i class="fas fa-clipboard-check"></i>
                  <span class="btn-text">Documents Dashboard</span>
                </a>
                <a href="javascript:void(0);" class="fullscreen-btn" data-fullscreen-target="#fullViewCard2">
                  <i class="fa fa-expand-arrows-alt"></i>
                  <span class="btn-text">Full Screen</span>
                </a>
              </div>
            </div>
            <div class="inner-two-custom summary-card-body">
              <ul class="list-summary-wrapper  one-column-grid">
                <li>
                  <a href="javascript:void(0);" class="stats-card-area summary-bg-success openModalPopup" data-title="Document Uploaded" data-showType="documentUploaded" >
                    <span class="text-label">Uploaded</span>
                    <span class="text-count-label"><?= $totalUploaded; ?></span>
                    <i class="fas fa-cloud-upload-alt card-right-icon"></i>
                  </a>
                </li>

                <li>
                  <a href="javascript:void(0);" class="stats-card-area summary-bg-danger blink-card openModalPopup" data-title="Document Pending" data-showType="documentPending">
                    <span class="text-label">Pending</span>
                    <span class="text-count-label"><?= $totalPending; ?></span>
                    <i class="fas fa-hourglass-half card-right-icon"></i> 
                  </a>
                </li>
              </ul>
              <div class="doc-upload-graph">
                <div class="chart" id="mediaStatusChart"></div>
              </div>
            </div>
          </div>
          <!-- ./grid-column -->
          <div class="summary-dashboard-column" id="fullViewCard3">
            <div class="summary-header-toolbar bg-header-info">
              <h2 class="summary-heading">Show Cause</h2>
              <div class="btn-toolbar-links">
                <a href="javascript:void(0);" class="fullscreen-btn" data-fullscreen-target="#fullViewCard3">
                  <i class="fa fa-expand-arrows-alt"></i>
                  <span class="btn-text">Full Screen</span>
                </a>
              </div>
            </div>
            <ul class="list-summary-wrapper one-column-grid">
              <li>
                <a href="javascript:void(0);" class="stats-card-area summary-bg-success openModalPopup" data-title="Show Cause Notice Issued" data-showType="SCN_ISSUED">
                  <span class="text-label">Issued</span>
                  <span class="text-count-label"><?= $scn_release_count; ?></span>
                   <i class="fas fa-paper-plane card-right-icon"></i> 
                </a>
              </li>

              <li>
                <a href="javascript:void(0);" class="stats-card-area summary-bg-danger blink-card openModalPopup" data-title="Show Cause Notice Response Pending" data-showType="SCN_Response_Pending">
                  <span class="text-label">Response Pending</span>
                  <span class="text-count-label"><?= $scn_response_count; ?></span>
                   <i class="fas fa-clock card-right-icon"></i> 
                </a>
              </li>
            </ul>
          </div>
          <!-- ./grid-column -->
        </div>
       
        <!-- ==================  Dependency NOC / Bhumipoojan / Lokarpan ================== -->
        <div class="summary-dashbpard-container main-column-two">
          <div class="summary-dashboard-column" id="fullViewCard10">
            <div class="summary-header-toolbar bg-header-info">
              <h2 class="summary-heading">Dependency NOC</h2>
              <div class="btn-toolbar-links">
                <a href="javascript:void(0);" class="fullscreen-btn">
                  <i class="mdi mdi-finance"></i>
                  <span class="btn-text">Dependency NOC Dashboard</span>
                </a>
                <a href="javascript:void(0);" class="fullscreen-btn" data-fullscreen-target="#fullViewCard10">
                  <i class="fa fa-expand-arrows-alt"></i> <span class="btn-text">Full Screen</span>
                </a>
              </div>
            </div>
            <?php
            $distinctDependencyCreated = count($dependencyNOC['distinctDependencyCreated']);
            $totalDependencyCreated = count($dependencyNOC['totalDependencyCreated']);
            $totalDependencyCompeted = count($dependencyNOC['totalDependencyCompeted']);
            $totalDependencyPending = count($dependencyNOC['totalDependencyPending']);
            $projectWithNODependency = count($dependencyNOC['projectWithNODependency']);


            ?>
            <ul class="list-summary-wrapper column-2">

              <!-- Project Where Dependency Created -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-success openModalPopup"
                  data-title="Project Where Dependency Created List"
                  data-showType="distinctDependencyCreated">
                  <span class="text-label">Project Where Dependency Created</span>
                  <span class="text-count-label"><?= $distinctDependencyCreated; ?></span>
                  <i class="mdi mdi-source-branch-plus card-right-icon"></i>
                </a>
              </li>

              <!-- Total Dependency Created -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area openModalPopup"
                  data-title="Total Dependency Created List"
                  data-showType="totalDependencyCreated">
                  <span class="text-label">Total Dependency Created</span>
                  <span class="text-count-label"><?= $totalDependencyCreated; ?></span>
                   <i class="mdi mdi-link-variant card-right-icon"></i>
                </a>
              </li>

              <!-- Total Dependency Completed -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area openModalPopup"
                  data-title="Total Dependency Completed List"
                  data-showType="totalDependencyCompeted">
                  <span class="text-label">Total Dependency Completed</span>
                  <span class="text-count-label"><?= $totalDependencyCompeted; ?></span>
                  <i class="mdi mdi-check-network card-right-icon"></i>
                </a>
              </li>

              <!-- Total Dependency Pending -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-danger blink-card openModalPopup"
                  data-title="Total Dependency Pending List"
                  data-showType="totalDependencyPending">
                  <span class="text-label">Total Dependency Pending</span>
                  <span class="text-count-label"><?= $totalDependencyPending; ?></span>
                  <i class="mdi mdi-timer-sand card-right-icon"></i>
                </a>
              </li>

              <!-- Project where no Dependency Created -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-danger blink-card openModalPopup"
                  data-title="Project where no Dependency Created List"
                  data-showType="projectWithNODependency">
                  <span class="text-label">Project where no Dependency Created</span>
                  <span class="text-count-label"><?= $projectWithNODependency; ?></span>
                  <i class="mdi mdi-link-off card-right-icon"></i>
                </a>
              </li>

            </ul>
          </div>
          <div class="summary-dashboard-column" id="fullViewCard11">
            <div class="summary-header-toolbar">
              <h2 class="summary-heading">Bhumipoojan / Lokarpan</h2>
              <div class="btn-toolbar-links">
                <a href="javascript:void(0);" class="fullscreen-btn">
                  <i class="mdi mdi-finance"></i>
                  <span class="btn-text">Bhumipoojan / Lokarpan Dashboard</span>
                </a>
                <a href="javascript:void(0);" class="fullscreen-btn" data-fullscreen-target="#fullViewCard11">
                  <i class="fa fa-expand-arrows-alt"></i> <span class="btn-text">Full Screen</span>
                </a>
              </div>
            </div>
            <?php
            $projectReadyForBhumipoojan = count($bhumipoojanLokarpan['projectReadyForBhumipoojan']);
            $bhumipoojanCompleted = count($bhumipoojanLokarpan['bhumipoojanCompleted']);
            $projectReadyforLokarpan = count($bhumipoojanLokarpan['projectReadyforLokarpan']);
            $lokarpanCompleted = count($bhumipoojanLokarpan['lokarpanCompleted']);
            $projectwhereBhumipoojanLokarpanNotmarked = count($bhumipoojanLokarpan['projectwhereBhumipoojanLokarpanNotmarked']);
            ?>
            <ul class="list-summary-wrapper column-2">

              <!-- Project Ready for Bhumipoojan -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area openModalPopup"
                  data-title="Project Ready for Bhumipoojan List"
                  data-showType="projectReadyForBhumipoojan">
                  <span class="text-label">Project Ready for Bhumipoojan</span>
                  <span class="text-count-label"><?= $projectReadyForBhumipoojan; ?></span>
                </a>
              </li>

              <!-- Bhumipoojan Completed -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-success openModalPopup"
                  data-title="Bhumipoojan Completed List"
                  data-showType="bhumipoojanCompleted">
                  <span class="text-label">Bhumipoojan Completed</span>
                  <span class="text-count-label"><?= $bhumipoojanCompleted; ?></span>
                </a>
              </li>

              <!-- Project Ready for Lokarpan -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area openModalPopup"
                  data-title="Project Ready for Lokarpan List"
                  data-showType="projectReadyforLokarpan">
                  <span class="text-label">Project Ready for Lokarpan</span>
                  <span class="text-count-label"><?= $projectReadyforLokarpan; ?></span>
                </a>
              </li>

              <!-- Lokarpan Completed -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-success openModalPopup"
                  data-title="Lokarpan Completed List"
                  data-showType="lokarpanCompleted">
                  <span class="text-label">Lokarpan Completed</span>
                  <span class="text-count-label"><?= $lokarpanCompleted; ?></span>
                </a>
              </li>

              <!-- Project where Bhumipoojan / Lokarpan not marked -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-danger blink-card openModalPopup"
                  data-title="Project where Bhumipoojan / Lokarpan not marked List"
                  data-showType="projectwhereBhumipoojanLokarpanNotmarked">
                  <span class="text-label">Project where Bhumipoojan / Lokarpan not marked</span>
                  <span class="text-count-label"><?= $projectwhereBhumipoojanLokarpanNotmarked; ?></span>
                </a>
              </li>

            </ul>
          </div>
        </div>


        <!-- ================== Design & Drawing / Contact Information ================== -->
        <div class="summary-dashbpard-container main-column-two">
          <div class="summary-dashboard-column" id="fullViewCard14">
            <div class="summary-header-toolbar orange">
              <h2 class="summary-heading">Design & Drawing</h2>
              <div class="btn-toolbar-links">
                <a href="javascript:void(0);" class="fullscreen-btn">
                  <i class="mdi mdi-finance"></i>
                  <span class="btn-text">Design & Drawing Dashboard</span>
                </a>
                <a href="javascript:void(0);" class="fullscreen-btn" data-fullscreen-target="#fullViewCard14">
                  <i class="fa fa-expand-arrows-alt"></i> <span class="btn-text">Full Screen</span>
                </a>
              </div>
            </div>
            <?php
            $distinctDesignDrawing = count($designDrawing['distinctDesignDrawing']);
            $totalDesignDrawing = count($designDrawing['totalDesignDrawing']);
            $pendingDesignDrawing = count($designDrawing['pendingDesignDrawing']);
            $approvedDesignDrawing = count($designDrawing['approvedDesignDrawing']);
            $rejectedDesignDrawing = count($designDrawing['rejectedDesignDrawing']);
            $NoDesignDrawing = count($designDrawing['NoDesignDrawing']);

            ?>
            <ul class="list-summary-wrapper column-2">
              <!-- Project Where Design & Drawing Created -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area openModalPopup"
                  data-title="Project Where Design & Drawing Created List"
                  data-showType="distinctDesignDrawing">
                  <span class="text-label">Project Where Design & Drawing Created</span>
                  <span class="text-count-label"><?= $distinctDesignDrawing; ?></span>
                  <i class="fas fa-drafting-compass card-right-icon"></i>
                </a>
              </li>

              <!-- Total Design & Drawing -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area openModalPopup"
                  data-title="Total Design & Drawing List"
                  data-showType="totalDesignDrawing">
                  <span class="text-label">Total</span>
                  <span class="text-count-label"><?= $totalDesignDrawing; ?></span>
                  <i class="fas fa-layer-group card-right-icon"></i>
                </a>
              </li>

              <!-- Pending Design & Drawing -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-danger blink-card openModalPopup"
                  data-title="Pending Design & Drawing List"
                  data-showType="pendingDesignDrawing">
                  <span class="text-label">Pending</span>
                  <span class="text-count-label"><?= $pendingDesignDrawing; ?></span>
                  <i class="fas fa-hourglass-half card-right-icon"></i>
                </a>
              </li>

              <!-- Approved Design & Drawing -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-success openModalPopup"
                  data-title="Approved Design & Drawing List"
                  data-showType="approvedDesignDrawing">
                  <span class="text-label">Approved</span>
                  <span class="text-count-label"><?= $approvedDesignDrawing; ?></span>
                  <i class="fas fa-check-circle card-right-icon"></i>
                </a>
              </li>

              <!-- Rejected Design & Drawing -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-danger blink-card-dark  blink-card openModalPopup"
                  data-title="Rejected Design & Drawing List"
                  data-showType="rejectedDesignDrawing">
                  <span class="text-label">Rejected</span>
                  <span class="text-count-label"><?= $rejectedDesignDrawing; ?></span>
                  <i class="fas fa-times-circle card-right-icon"></i>
                </a>
              </li>

              <!-- No Design & Drawing -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-danger blink-card openModalPopup"
                  data-title="No Design & Drawing List"
                  data-showType="NoDesignDrawing">
                  <span class="text-label">No Design & Drawing</span>
                  <span class="text-count-label"><?= $NoDesignDrawing; ?></span>
                  <i class="fas fa-file-excel card-right-icon"></i>
                </a>
              </li>
            </ul>
          </div>
          <div class="summary-dashboard-column" id="fullViewCard15">
            <div class="summary-header-toolbar bg-header-info">
              <h2 class="summary-heading">Contact Information</h2>
              <div class="btn-toolbar-links">
                <a href="javascript:void(0);" class="fullscreen-btn">
                  <i class="mdi mdi-finance"></i>
                  <span class="btn-text">Contact Information Dashboard</span>
                </a>
                <a href="javascript:void(0);" class="fullscreen-btn" data-fullscreen-target="#fullViewCard15">
                  <i class="fa fa-expand-arrows-alt"></i> <span class="btn-text">Full Screen</span>
                </a>
              </div>
            </div>
            <?php
            $Directory = count($contactInformation['Directory']);
            $nodalOfficer = count($contactInformation['nodalOfficer']);
            $financeOfficer = count($contactInformation['financeOfficer']);
            $engineer = count($contactInformation['engineer']);
            $contractor = count($contactInformation['contractor']);
            $consultant = count($contactInformation['consultant']);

            ?>
            <ul class="list-summary-wrapper column-2">
              <!-- Directory -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area openModalPopup"
                  data-title="DirectoryList"
                  data-showType="Directory">
                  <span class="text-label">Directory</span>
                  <span class="text-count-label"><?= $Directory; ?></span>
                  <i class="mdi mdi-folder-account-outline card-right-icon"></i>
                </a>
              </li>

              <!-- Nodal Officer -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area openModalPopup"
                  data-title="Nodal Officer List"
                  data-showType="nodalOfficer">
                  <span class="text-label">Nodal Officer</span>
                  <span class="text-count-label"><?= $nodalOfficer; ?></span>
                  <i class="mdi mdi-account-star-outline card-right-icon"></i>
                </a>
              </li>

              <!-- Finance Officer -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area openModalPopup"
                  data-title="Finance Officer List"
                  data-showType="financeOfficer">
                  <span class="text-label">Finance Officer</span>
                  <span class="text-count-label"><?= $financeOfficer; ?></span>
                  <i class="mdi mdi-currency-inr card-right-icon"></i>
                </a>
              </li>

              <!-- Engineer -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area openModalPopup"
                  data-title="Engineer List"
                  data-showType="engineer">
                  <span class="text-label">Engineer</span>
                  <span class="text-count-label"><?= $engineer; ?></span>
                  <i class="mdi mdi-hard-hat card-right-icon"></i>
                </a>
              </li>

              <!-- Contractor -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area openModalPopup"
                  data-title="Contractor List"
                  data-showType="contractor">
                  <span class="text-label">Contractor</span>
                  <span class="text-count-label"><?= $contractor; ?></span>
                   <i class="mdi mdi-account-wrench-outline card-right-icon"></i>
                </a>
              </li>

              <!-- Consultant -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area openModalPopup"
                  data-title="Consultant List"
                  data-showType="consultant">
                  <span class="text-label">Consultant</span>
                  <span class="text-count-label"><?= $consultant; ?></span>
                  <i class="mdi mdi-account-tie-outline card-right-icon"></i>
                </a>
              </li>
            </ul>
          </div>
        </div>

        <!-- ================== Manpower & Machinery / Remark ================== -->
        <div class="summary-dashbpard-container main-column-two">
          <div class="summary-dashboard-column" id="fullViewCard16">
            <div class="summary-header-toolbar">
              <h2 class="summary-heading">Manpower & Machinery</h2>
              <div class="btn-toolbar-links">
                <a href="javascript:void(0);" class="fullscreen-btn">
                  <i class="mdi mdi-finance"></i>
                  <span class="btn-text">Manpower & Machinery Dashboard</span>
                </a>
                <a href="javascript:void(0);" class="fullscreen-btn" data-fullscreen-target="#fullViewCard16">
                  <i class="fa fa-expand-arrows-alt"></i> <span class="btn-text">Full Screen</span>
                </a>
              </div>
            </div>
            <?php
            $mMCreated = count($manpowerMachinery['mMCreated']);
            $mMPending = count($manpowerMachinery['mMPending']);
            $mMUpdated7Days = count($manpowerMachinery['mMUpdated7Days']);
            ?>
            <ul class="list-summary-wrapper column-3">
              <!-- Manpower & Machinery Updated -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-success openModalPopup"
                  data-title="Manpower & Machinery Updated"
                  data-showType="mMCreated">
                  <span class="text-label">Updated</span>
                  <span class="text-count-label"><?= $mMCreated ?></span>
                  <i class="fas fa-tools card-right-icon"></i>
                </a>
              </li>

              <!-- Manpower & Machinery Not Updated Once -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-danger blink-card openModalPopup"
                  data-title="Manpower & Machinery Not Updated Once"
                  data-showType="mMPending">
                  <span class="text-label">Not Updated Once</span>
                  <span class="text-count-label"><?= $mMPending ?></span>
                  <i class="fas fa-exclamation-circle card-right-icon"></i>
                </a>
              </li>

              <!-- Manpower & Machinery Not Updated Last 7 Days -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-danger blink-card-dark  blink-card openModalPopup"
                  data-title="Manpower & Machinery Not Updated Last 7 Days"
                  data-showType="mMUpdated7Days">
                  <span class="text-label">No Updated (Last 7 Days)</span>
                  <span class="text-count-label"><?= $mMUpdated7Days ?></span>
                  <i class="fas fa-calendar-times card-right-icon"></i>
                </a>
              </li>
            </ul>
          </div>

          <div class="summary-dashboard-column" id="fullViewCard17">
            <div class="summary-header-toolbar">
              <h2 class="summary-heading">Project Remark</h2>
              <div class="btn-toolbar-links">
                <a href="javascript:void(0);" class="fullscreen-btn">
                  <i class="mdi mdi-finance"></i>
                  <span class="btn-text">Remark Dashboard</span>
                </a>
                <a href="javascript:void(0);" class="fullscreen-btn" data-fullscreen-target="#fullViewCard17">
                  <i class="fa fa-expand-arrows-alt"></i> <span class="btn-text">Full Screen</span>
                </a>
              </div>
            </div>
            <?php
            $noRemark7Days = count($remark['noRemark7Days']);
            $noRemark15Days = count($remark['noRemark15Days']);
            $allRemark = count($remark['allRemark']);
            ?>
            <ul class="list-summary-wrapper column-3">
              <!-- All Remark -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area openModalPopup"
                  data-title="Project Last Remark"
                  data-showType="allRemark">
                  <span class="text-label">All Remark</span>
                  <span class="text-count-label"><?= $allRemark; ?></span>
                  <i class="mdi mdi-comment-text-multiple-outline card-right-icon"></i>
                </a>
              </li>

              <!-- No Remark in Last 7 Days -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-danger blink-card openModalPopup"
                  data-title="No Remark in Last 7 Days"
                  data-showType="NoRemark7">
                  <span class="text-label">Project No Remark given (7 Days)</span>
                  <span class="text-count-label"><?= $noRemark7Days; ?></span>
                  <!-- <i class="mdi mdi-comment-clock-outline card-right-icon"></i> -->
                </a>
              </li>

              <!-- No Remark in Last 15 Days -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-danger blink-card openModalPopup"
                  data-title="No Remark in Last 15 Days"
                  data-showType="NoRemark15">
                  <span class="text-label">Project No Remark given (15 Days)</span>
                  <span class="text-count-label"><?= $noRemark15Days; ?></span>
                   <!-- <i class="mdi mdi-comment-alert-outline card-right-icon"></i> -->
                </a>
              </li>
            </ul>
          </div>
        </div>

        <!-- ======================= Land Acquisition ======================== -->
        <div class="summary-dashbpard-container">
          <div class="summary-dashboard-column" id="fullViewCard18">
            <div class="summary-header-toolbar">
              <h2 class="summary-heading">Land Acquisition</h2>
              <div class="btn-toolbar-links">
                <a href="javascript:void(0);" class="fullscreen-btn">
                  <i class="mdi mdi-finance"></i>
                  <span class="btn-text"> Land Acquisition Dashboard</span>
                </a>
                <a href="javascript:void(0);" class="fullscreen-btn" data-fullscreen-target="#fullViewCard18">
                  <i class="fa fa-expand-arrows-alt"></i> <span class="btn-text">Full Screen</span>
                </a>
              </div>
            </div>
            <?php
            //la completed 
            $la_project_count = $landAcquisition['lATotal']->la_project_count;
            //  LA Status 
            $la_status_started = $landAcquisition['lATotal']->la_status_started;
            $la_status_to_be_started = $landAcquisition['lATotal']->la_status_to_be_started;
            $la_status_pending_for_Approval = $landAcquisition['lATotal']->la_status_pending_for_Approval;
            //LA land type
            $la_land_type_public = $landAcquisition['lATotal']->la_land_type_public;
            $la_land_type_private = $landAcquisition['lATotal']->la_land_type_private;
            $la_land_type_both = $landAcquisition['lATotal']->la_land_type_both;
            //LA land area according to land type
            $la_land_area_public = $landAcquisition['lATotal']->la_land_area_public;
            $la_land_area_private = $landAcquisition['lATotal']->la_land_area_private;
            $la_land_area_both = $landAcquisition['lATotal']->la_land_area_both;
            //la land area sum
            $sum_area = $landAcquisition['lATotal']->sum_area;
            //la sum_acquisition_amount
            $sum_acquisition_amount = $landAcquisition['lATotal']->sum_acquisition_amount;
            //la sum_compensation_amount
            $sum_compensation_amount = $landAcquisition['lATotal']->sum_compensation_amount;
            //la progress count
            $count_la_progress = $landAcquisition['lATotal']->count_la_progress;
            ?>
            <ul class="list-summary-wrapper five-column-grid">
              <!-- Land Acquisition Required -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area summary-bg-success openModalPopup"
                  data-title="Land Aquisition Required"
                  data-showType="LARequired">
                  <span class="text-label">Required</span>
                  <span class="text-count-label"><?= $la_project_count; ?></span>
                  <i class="mdi mdi-map-marker-plus-outline card-right-icon"></i>
                </a>
              </li>

              <!-- Land Acquisition Area -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area bg-white-text-green openModalPopup"
                  data-title="Land Aquisition Area"
                  data-showType="LAArea">
                  <span class="text-label">Area (In Acres)</span>
                  <span class="text-count-label"><?= $sum_area; ?></span>
                  <i class="mdi mdi-ruler-square card-right-icon"></i>
                </a>
              </li>

              <!-- Land Acquisition Amount -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area bg-white-text-green openModalPopup"
                  data-title="Land Aquisition Amount"
                  data-showType="AquisitionAmount">
                  <span class="text-label">Acquisition Amount</span>
                  <span class="text-count-label"><?= $sum_acquisition_amount . " Cr."; ?></span>
                  <i class="mdi mdi-currency-inr card-right-icon"></i>
                </a>
              </li>

              <!-- Land Acquisition Compensation Amount -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area bg-white-text-green openModalPopup"
                  data-title="Land Aquisition Compensation Amount"
                  data-showType="CompensationAmount">
                  <span class="text-label">Compensation Amount</span>
                  <span class="text-count-label"><?= $sum_compensation_amount . " Cr."; ?></span>
                  <i class="mdi mdi-hand-coin-outline card-right-icon"></i>
                </a>
              </li>

              <!-- Land Acquisition Progress -->
              <li>
                <a href="javascript:void(0);"
                  class="stats-card-area bg-white-text-green openModalPopup"
                  data-title="Land Aquisition Progress"
                  data-showType="LAProgress">
                  <span class="text-label">Progress</span>
                  <span class="text-count-label"><?= $count_la_progress; ?></span>
                  <i class="mdi mdi-progress-check card-right-icon"></i>
                </a>
              </li>
            </ul>
            <div class="sub-card-main-wrapper">
              <div class="summary-sub-card">
              <div class="summary-sub-card-header">
                <h2 class="sub-card-title">Status</h2>
              </div>
              <ul class="list-summary-wrapper column-3">
                <!-- Land Acquisition Status Started -->
                <li>
                  <a href="javascript:void(0);"
                    class="stats-card-area summary-bg-success openModalPopup"
                    data-title="Land Aquisition Status Started"
                    data-showType="LAStatusStarted">
                    <span class="text-label">Started</span>
                    <span class="text-count-label"><?= $la_status_started; ?></span>
                  </a>
                </li>

                <!-- Land Acquisition Status To Be Started -->
                <li>
                  <a href="javascript:void(0);"
                    class="stats-card-area summary-bg-warning openModalPopup"
                    data-title="Land Aquisition Status To Be Started"
                    data-showType="LAStatusToBeStarted">
                    <span class="text-label">To Be Started</span>
                    <span class="text-count-label"><?= $la_status_to_be_started; ?></span>
                  </a>
                </li>

                <!-- Land Acquisition Status Pending for Approval -->
                <li>
                  <a href="javascript:void(0);"
                    class="stats-card-area summary-bg-danger blink-card openModalPopup"
                    data-title="Land Aquisition Status Pending for Approval"
                    data-showType="LAStatusPending">
                    <span class="text-label">Pending for Approval</span>
                    <span class="text-count-label"><?= $la_status_pending_for_Approval; ?></span>
                  </a>
                </li>
              </ul>
            </div>
            <div class="summary-sub-card">
              <div class="summary-sub-card-header">
                <h2 class="sub-card-title">Type</h2>
              </div>
              <ul class="list-summary-wrapper column-3">
                <!-- Land Acquisition Type Public -->
                <li>
                  <a href="javascript:void(0);"
                    class="stats-card-area openModalPopup"
                    data-title="Land Aquisition Type Public"
                    data-showType="LATypePublic">
                    <span class="text-label">Public</span>
                    <span class="text-count-label">
                      <?= $la_land_type_public; ?> | <?= $la_land_area_public; ?> Acres
                    </span>
                  </a>
                </li>

                <!-- Land Acquisition Type Private -->
                <li>
                  <a href="javascript:void(0);"
                    class="stats-card-area openModalPopup"
                    data-title="Land Aquisition Type Private"
                    data-showType="LATypePrivate">
                    <span class="text-label">Private</span>
                    <span class="text-count-label">
                      <?= $la_land_type_private; ?> | <?= $la_land_area_private; ?> Acres
                    </span>
                  </a>
                </li>

                <!-- Land Acquisition Type Both -->
                <li>
                  <a href="javascript:void(0);"
                    class="stats-card-area openModalPopup"
                    data-title="Land Aquisition Type Both"
                    data-showType="LATypeBoth">
                    <span class="text-label">Both</span>
                    <span class="text-count-label">
                      <?= $la_land_type_both; ?> | <?= $la_land_area_both; ?> Acres
                    </span>
                  </a>
                </li>
              </ul>
            </div>
            </div>
          </div>
        </div>

        <div class="row d-none">
          <div class="col-lg-6 col-sm-12 col-12 ">
            <!-- ================== 9 Field Testing ================== -->
            <div class="summary-main-wrapper mb-3" id="fullViewCard9">
              <div class="module-header-wrapper">
                <h2 class="module-header-title mb-0">Field Testing</h2>
                <div class="module-btn-toolbar btn-toolbar">
                  <a href="javascript:void(0);" class="btn btn-primary btn-sm">
                    <i class="mdi mdi-clipboard-check-outline"></i>
                    <span class="btn-text">Field Testing Dashboard</span>
                  </a>
                  <a href="javascript:void(0);" class="fullscreen-btn" data-fullscreen-target="#fullViewCard9">
                    <i class="fa fa-expand-arrows-alt"></i> <span class="btn-text">Full Screen</span>
                  </a>
                </div>
              </div>
              <div class="summary-data-wrapper">
                <div class="media-card-wrapper summary-card-wrapper mt-0">
                  <!-- Field Testing Reports Submitted -->
                  <div class="media-card">
                    <a href="javascript:void(0);" class="media-count-title stretched-link openModalPopup">
                      Field Testing Reports Submitted
                    </a>
                    <div class="icon-toolbar-count">
                      <span class="media-count-no"><?= count($fieldTesting['fieldTestingReportsSubmitted']); ?></span>
                      <i class="mdi mdi-clipboard-check-outline media-card-icon text-success"></i>
                    </div>
                  </div>
                  <!-- Project where no Testing Report Submitted -->
                  <div class="media-card">
                    <a href="javascript:void(0);" class="media-count-title stretched-link openModalPopup">
                      Project where no Testing Report Submitted
                    </a>
                    <div class="icon-toolbar-count">
                      <span class="media-count-no"><?= count($fieldTesting['projectWhereNoTestingReportSubmitted']); ?></span>
                      <i class="mdi mdi-clipboard-remove-outline media-card-icon text-danger"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>



        <!-- ================== 1 INSPECTIONS ================== -->
        <div class="summary-graph-wrapper d-none">
          <div id="inspectionPieChart" class="chart"></div>
        </div>
        <div class="summary-graph-wrapper d-none">
          <div id="documentsUploadPieChart" class="chart"></div>
        </div>
        <div class="summary-graph-wrapper d-none">
          <div id="showCausePieChart" class="chart"></div>
        </div>
        <div class="summary-graph-wrapper d-none">
          <div id="photosGraphChart" class="chart"></div>
        </div>
        <div class="summary-graph-wrapper d-none">
          <div id="fundDashboardGraphChart" class="chart"></div>
        </div>
        <div class="summary-graph-wrapper d-none">
          <div id="demandDashboardGraphChart" class="chart"></div>
        </div>
        <div class="summary-graph-wrapper d-none">
          <div id="invoiceBarChart" class="chart"></div>
        </div>
        <div class="summary-graph-wrapper d-none">
          <div id="ucBarChart" class="chart"></div>
        </div>
        <div class="summary-graph-wrapper d-none">
          <div id="nocDependencyBarChart" class="chart"></div>
        </div>
        <div class="summary-graph-wrapper d-none">
          <div id="bhumiPoojanBarChart" class="chart"></div>
        </div>



        <script>
          $(document).ready(function() {
            var seriesData = [
              <?= (int)$inspectionDetails['alloted']; ?>,
              <?= (int)$inspectionDetails['ins_completed']; ?>,
              <?= (int)$inspectionDetails['action_completed']; ?>,
              <?= (int)$inspectionDetails['approved_completed']; ?>
            ];

            var labelsData = [
              'Allotted',
              'Report Submitted',
              'Action Taken',
              'Approved'
            ];

            var options = {
              series: seriesData,
              chart: {
                type: 'pie',
                height: 200
              },
              labels: labelsData,

              colors: [
                '#006D77', // Allotted
                '#3A86FF', // Report Submitted
                '#FF8A5B', // Action Taken
                '#3A7D44' // Approved
              ],

              /* 🔹 Slice ke upar VALUE show kare */
              dataLabels: {
                enabled: true,
                formatter: function(val, opts) {
                  return opts.w.config.series[opts.seriesIndex];
                },
                style: {
                  fontSize: '12px',
                  fontWeight: 'bold',
                  colors: ['#fff']
                }
              },

              /* 🔹 Legend me label + VALUE */
              legend: {
                position: 'bottom',
                fontSize: '12px',
                fontWeight: 500,
                markers: {
                  shape: 'square'
                },
                formatter: function(seriesName, opts) {
                  return seriesName + ' : ' + opts.w.globals.series[opts.seriesIndex];
                }
              },

              stroke: {
                width: 2,
                colors: ['#fff']
              },

              tooltip: {
                y: {
                  formatter: function(val) {
                    return val; // tooltip me bhi % nahi
                  }
                }
              }
            };

            var chart = new ApexCharts(
              document.querySelector("#inspectionPieChart"),
              options
            );
            chart.render();
            // Photo upload chart
            var mediaStatusChartOptions = {
              series: [<?= $totalUploaded; ?> , <?= $totalPending; ?>],

              chart: {
                type: 'pie',
                height: 170,
                toolbar: {
                  show: false
                }
              },

              labels: ['Uploaded', 'Pending'],

              colors: [
                '#22c55e', // modern green
                '#ef4444' // modern red
              ],

              stroke: {
                width: 3,
                colors: ['#ffffff']
              },

              dataLabels: {
                enabled: true,
                style: {
                  fontSize: '11px',
                  fontWeight: 600
                },
                formatter: function(val) {
                  return val.toFixed(0) + "%";
                }
              },

              legend: {
                position: 'bottom',
                fontSize: '10px',
                markers: {
                  width: 10,
                  height: 10,
                  radius: 6
                }
              },

              fill: {
                type: 'gradient',
                gradient: {
                  shade: 'light',
                  type: 'vertical',
                  opacityFrom: 1,
                  opacityTo: 0.8,
                  stops: [0, 100]
                }
              },

              tooltip: {
                y: {
                  formatter: function(val) {
                    return val + " Photos";
                  }
                }
              }
            };

            var mediaStatusChart = new ApexCharts(
              document.querySelector("#mediaStatusChart"),
              mediaStatusChartOptions
            );

            mediaStatusChart.render();

            // KML Media Status Pie Chart
var kmlMediaStatusChartOptions = {

  series: [1294, 804],

  chart: {
    type: 'pie',
    height: 170,
    toolbar: {
      show: false
    }
  },

  labels: ['Uploaded', 'Pending'],

  colors: [
    '#22c55e', // green
    '#ef4444'  // red
  ],

  stroke: {
    width: 3,
    colors: ['#ffffff']
  },

  dataLabels: {
    enabled: true,
    style: {
      fontSize: '11px',
      fontWeight: 600
    },
    colors: ['#000'],
    formatter: function (val) {
      return val.toFixed(0) + "%";
    }
  },

  

  legend: {
    position: 'bottom',
    fontSize: '10px',
    markers: {
      width: 10,
      height: 10,
      radius: 6
    }
  },

  fill: {
    type: 'gradient',
    gradient: {
      shade: 'light',
      type: 'vertical',
      opacityFrom: 1,
      opacityTo: 0.8,
      stops: [0, 100]
    }
  },

  tooltip: {
    y: {
      formatter: function (val) {
        return val + " Photos";
      }
    }
  }

};

var kmlMediaStatusChart = new ApexCharts(
  document.querySelector("#kmlMediaStatusChart"),
  kmlMediaStatusChartOptions
);

kmlMediaStatusChart.render();

            var options = {
              series: [{
                name: 'Media Status',
                data: [10, 20, 30, 40]
              }],
              chart: {
                type: 'bar',
                height: 200,
                toolbar: {
                  show: false
                }
              },
              plotOptions: {
                bar: {
                  distributed: true,
                  borderRadius: 4,
                  columnWidth: '45%'
                }
              },
              dataLabels: {
                enabled: true,
                style: {
                  fontSize: '12px',
                  fontWeight: 'bold',
                  colors: ['#000']
                }
              },
              xaxis: {
                categories: [
                  'Total Media Uploaded',
                  'No Media',
                  'No Upload (7 Days)',
                  'No Upload (15 Days)'
                ],
                labels: {
                  style: {
                    fontSize: '12px'
                  }
                }
              },
              yaxis: {
                labels: {
                  style: {
                    fontSize: '12px'
                  }
                }
              },
              colors: [
                '#3A7D44', // Total Media Uploaded - Green
                '#FF8A5B', // No Media - Orange
                '#FFD166', // No Upload (7 Days) - Yellow
                '#EF476F' // No Upload (15 Days) - Red
              ],
              legend: {
                show: false
              },
              tooltip: {
                y: {
                  formatter: function(val) {
                    return val + ' Inspections';
                  }
                }
              }
            };

            var chart = new ApexCharts(
              document.querySelector("#photosGraphChart"),
              options
            );
            chart.render();

            var seriesData = [
              <?= (int)$scn_release_count ?>,
              <?= (int)$scn_response_count ?>
            ];

            var labelsData = [
              'Released',
              'Response Pending'
            ];

            var showCauseOptions = {
              series: seriesData,

              chart: {
                type: 'pie',
                height: 200
              },

              labels: labelsData,

              /* 🎨 Correct Colors */
              colors: [
                '#198754', // Released → Green (Bootstrap success)
                '#DC3545' // Response Pending → Red (Bootstrap danger)
              ],

              /* 🔢 Slice ke upar NUMBER show kare (no %) */
              dataLabels: {
                enabled: true,
                formatter: function(val, opts) {
                  return opts.w.config.series[opts.seriesIndex];
                },
                style: {
                  fontSize: '12px',
                  fontWeight: 'bold',
                  colors: ['#fff']
                }
              },

              /* 🔹 Legend me label + count */
              legend: {
                position: 'bottom',
                fontSize: '12px',
                fontWeight: 500,
                markers: {
                  shape: 'square'
                },
                formatter: function(seriesName, opts) {
                  return seriesName + ' : ' + opts.w.globals.series[opts.seriesIndex];
                }
              },

              stroke: {
                width: 2,
                colors: ['#fff']
              },

              tooltip: {
                y: {
                  formatter: function(val) {
                    return val + ' Cases';
                  }
                }
              }
            };

            var showCauseChart = new ApexCharts(
              document.querySelector("#showCausePieChart"),
              showCauseOptions
            );
            showCauseChart.render();



            var documentsUploadOptions = {
              series: [<?= $totalUploaded; ?>, <?= $totalPending; ?>], // Uploaded, Pending
              chart: {
                type: 'pie',
                height: 200,
                fontFamily: 'Rubik, sans-serif'
              },
              labels: [
                'Uploaded',
                'Pending'
              ],
              colors: [
                '#28A745', // Uploaded → Success (completed upload)
                '#DC3545' // Pending → Danger (awaiting upload)
              ],
              legend: {
                position: 'bottom',
                fontSize: '12px',
                fontWeight: 500,
                markers: {
                  shape: 'square'
                }
              },
              dataLabels: {
                enabled: true,
                style: {
                  fontSize: '12px',
                  fontWeight: 'bold',
                  colors: ['#fff']
                }
              },
              stroke: {
                width: 2,
                colors: ['#fff']
              },
              tooltip: {
                y: {
                  formatter: function(val) {
                    return val + ' Documents';
                  }
                }
              }
            };

            var documentsUploadChart = new ApexCharts(
              document.querySelector("#documentsUploadPieChart"),
              documentsUploadOptions
            );
            documentsUploadChart.render();


           var fundDashboardOptions = {
                  series: [{
                      name: 'Funds (₹ Cr)',
                      data: [
                          <?= $fundSanction['department']['amount_crore']; ?>, 
                          <?= $fundSanction['simhastha']['amount_crore']; ?>, 
                          <?= $fundSanction['amrut']['amount_crore']; ?>,
                          <?= $fundSanction['ppp']['amount_crore']; ?>, 
                          <?= $fundSanction['mandir']['amount_crore']; ?>, 
                          <?= $fundSanction['csr']['amount_crore']; ?>
                      ]
                  }],

                //  const chartWidth = Math.max(
                //     window.innerWidth,
                //     categories.length * 80 
                //   );

                //   document.getElementById('chart-container').style.width =
                //     chartWidth + 'px';

                  chart: {
                      type: 'bar',
                      height: 350, // Increased height for better vertical clarity
                      toolbar: {
                          show: false
                      },
                      fontFamily: 'Rubik, sans-serif'
                  },
                  //  responsive: [
                  //   {
                  //     breakpoint: 768,
                  //     options: {
                  //       chart: {
                  //         height: 600 // Mobile height
                  //       }
                  //     }
                  //   }
                  // ],

                  plotOptions: {
                      bar: {
                          horizontal: true,
                          distributed: true,
                          borderRadius: 8,
                          barHeight: '60%',
                          dataLabels: {
                              position: 'top', // Place labels at the end of the bar
                          }
                      }
                  },

                  grid: {
                      borderColor: '#f1f1f1',
                      strokeDashArray: 4,
                      padding: {
                          left: 10,
                          right: 100 // Large right padding so labels have room to breathe
                      }
                  },

                  dataLabels: {
                      enabled: true,
                      textAnchor: 'start', // Start text at the end of the bar and grow right
                      formatter: function(val) {
                          return "₹ " + val.toLocaleString(undefined, {
                              minimumFractionDigits: 2,
                              maximumFractionDigits: 2
                          }) + " Cr";
                      },
                      offsetX: 15, // Gap between the bar and the label
                      style: {
                          fontSize: '12px',
                          fontWeight: '600',
                          colors: ['#444'] // Darker text for better readability
                      }
                  },

                  xaxis: {
                      categories: [
                          'Department',
                          'Simhasth Fund',
                          'Amrut',
                          'Public Private Partnership',
                          'Mandir Fund',
                          'CSR Fund'
                      ],
                      labels: {
                          show: true,
                          style: {
                              fontSize: '12px',
                              colors: '#6c757d'
                          }
                      }
                  },

                  yaxis: {
                      labels: {
                          style: {
                              fontSize: '13px',
                              fontWeight: '500',
                              colors: '#444'
                          }
                      }
                  },

                  colors: [
                      '#5A78C7',
                      '#32C48D',
                      '#3BC9DB',
                      '#FFC857',
                      '#9A8C98',
                      '#F06548'
                  ],

                  fill: {
                      type: 'gradient',
                      gradient: {
                          shade: 'light',
                          type: 'horizontal',
                          shadeIntensity: 0.3,
                          opacityFrom: 0.95,
                          opacityTo: 0.85,
                          stops: [0, 100]
                      }
                  },

                  tooltip: {
                      theme: 'light',
                      y: {
                          formatter: function(val) {
                              return "₹ " + val.toLocaleString() + " Crore";
                          }
                      }
                  },

                  legend: {
                      show: false
                  }
              };

              // Initialize and Render
              var fundDashboardGraphChart = new ApexCharts(
                  document.querySelector("#fundDashboardGraphChart"),
                  fundDashboardOptions
              );

              fundDashboardGraphChart.render();



            var demandDashboardOptions = {
              series: [{
                name: 'Demand Count',
                data: [<?= $demandRaised; ?>, <?= $demandProcessed; ?>, <?= $noDemandRaised; ?>, <?= $noDemandProcessed; ?>]
              }],
              chart: {
                type: 'bar',
                height: 150,
                toolbar: {
                  show: false
                }
              },

              responsive: [
                {
                  breakpoint: 768,
                  options: {
                    chart: {
                      height: 300
                    }
                  }
                }
              ],
              plotOptions: {
                bar: {
                  distributed: true, 
                  columnWidth: '45%',
                  borderRadius: 6
                }
              },
              xaxis: {
                categories: [
                  'Demand Raised',
                  'Demand Processed',
                  'No Demand Raised',
                  'No Demand Processed'
                ]
              },
              dataLabels: {
                enabled: true,
                style: {
                  fontSize: '12px',
                  fontWeight: '600',
                  colors: ['#000']
                }
              },
              colors: [
                '#0d6efd', // 🔵 Demand Raised
                '#198754', // 🟢 Demand Processed
                '#6c757d', // ⚪ No Demand Raised
                '#ffc107' // 🟡 No Demand Processed
              ],
              yaxis: {
                title: {
                  text: 'Number of Demands'
                }
              },
              tooltip: {
                y: {
                  formatter: function(val) {
                    return val + ' Demands';
                  }
                }
              },
              legend: {
                show: false
              }
            };
            var demandDashboardGraphChart = new ApexCharts(
              document.querySelector("#demandDashboardGraphChart"),
              demandDashboardOptions
            );
            demandDashboardGraphChart.render();


            var options = {
              chart: {
                type: 'bar',
                height: 350,
                toolbar: {
                  show: false
                }
              },
              series: [{
                name: 'Invoices',
                data: [<?= $totalInvoiceRaised; ?>, <?= $totalInvoiceProcessed; ?>, <?= $projectNoInvoiceRaised; ?>, <?= $projectNoInvoiceProcessed; ?>]
              }],
              xaxis: {
                categories: [
                  'Invoice Raised',
                  'Invoice Processed',
                  'No Invoice Raised',
                  'No Invoice Processed'
                ],
                labels: {
                  rotate: -15
                }
              },
              plotOptions: {
                bar: {
                  borderRadius: 6,
                  columnWidth: '50%',
                  distributed: true
                }
              },
              colors: [
                '#0d6efd', // primary
                '#198754', // success
                '#6c757d', // secondary
                '#ffc107' // warning
              ],
              dataLabels: {
                enabled: true
              },
              legend: {
                show: false
              },
              tooltip: {
                y: {
                  formatter: function(val) {
                    return val + " Projects";
                  }
                }
              }
            };

            var chart = new ApexCharts(
              document.querySelector("#invoiceBarChart"),
              options
            );

            chart.render();

            var options = {
              chart: {
                type: 'bar',
                height: 320,
                toolbar: {
                  show: false
                }
              },
              series: [{
                name: 'UC Count',
                data: [<?= $TotalUCSubmitted; ?>, 50, <?= $ProjectWhereNoUCSubmitted; ?>]
              }],
              xaxis: {
                categories: [
                  'UC Submitted',
                  'UC Pending',
                  'No UC Submitted'
                ],
                labels: {
                  rotate: -10
                }
              },
              plotOptions: {
                bar: {
                  borderRadius: 6,
                  columnWidth: '45%',
                  distributed: true
                }
              },
              colors: [
                '#198754', // success - submitted
                '#ffc107', // warning - pending
                '#6c757d' // secondary - not submitted
              ],
              dataLabels: {
                enabled: true
              },
              legend: {
                show: false
              },
              tooltip: {
                y: {
                  formatter: function(val) {
                    return val + " Projects";
                  }
                }
              }
            };

            var chart = new ApexCharts(
              document.querySelector("#ucBarChart"),
              options
            );

            chart.render();
            var options = {
              chart: {
                type: 'bar',
                height: 340,
                toolbar: {
                  show: false
                }
              },
              series: [{
                name: 'Dependencies',
                data: [<?= $totalDependencyCreated; ?>, <?= $totalDependencyCompeted; ?>, <?= $totalDependencyPending; ?>, <?= $projectWithNODependency; ?>]
              }],
              xaxis: {
                categories: [
                  'Dependency Created',
                  'Dependency Completed',
                  'Dependency Pending',
                  'No Dependency Created'
                ],
                labels: {
                  rotate: -15
                }
              },
              plotOptions: {
                bar: {
                  borderRadius: 6,
                  columnWidth: '45%',
                  distributed: true
                }
              },
              colors: [
                '#0d6efd', // primary - created
                '#198754', // success - completed
                '#ffc107', // warning - pending
                '#dc3545' // danger - none created
              ],
              dataLabels: {
                enabled: true
              },
              legend: {
                show: false
              },
              tooltip: {
                y: {
                  formatter: function(val) {
                    return val + " Projects";
                  }
                }
              }
            };

            var chart = new ApexCharts(
              document.querySelector("#nocDependencyBarChart"),
              options
            );

            chart.render();
            var options = {
              chart: {
                type: 'bar',
                height: 360,
                toolbar: {
                  show: false
                }
              },
              series: [{
                name: 'Projects',
                data: [<?= $projectReadyForBhumipoojan; ?>, <?= $bhumipoojanCompleted; ?>, <?= $projectReadyforLokarpan; ?>, <?= $lokarpanCompleted; ?>, <?= $projectwhereBhumipoojanLokarpanNotmarked; ?>]
              }],
              xaxis: {
                categories: [
                  'Ready for Bhumipoojan',
                  'Bhumipoojan Completed',
                  'Ready for Lokarpan',
                  'Lokarpan Completed',
                  'Not Marked'
                ],
                labels: {
                  rotate: -15
                }
              },
              plotOptions: {
                bar: {
                  borderRadius: 6,
                  columnWidth: '45%',
                  distributed: true
                }
              },
              colors: [
                '#0d6efd', // primary - ready for bhumipoojan
                '#198754', // success - bhumipoojan completed
                '#0dcaf0', // info - ready for lokarpan
                '#20c997', // success-alt - lokarpan completed
                '#dc3545' // danger - not marked
              ],
              dataLabels: {
                enabled: true
              },
              legend: {
                show: false
              },
              tooltip: {
                y: {
                  formatter: function(val) {
                    return val + " Projects";
                  }
                }
              }
            };

            var chart = new ApexCharts(
              document.querySelector("#bhumiPoojanBarChart"),
              options
            );

            chart.render();
          });
        </script>