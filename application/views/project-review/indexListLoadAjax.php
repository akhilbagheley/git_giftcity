<div class="main-layout review-page-layout widget-sidebar-main-wrapper">
    <!-- Left Sidebar -->
    <aside id="reviewSideBar" class="review-asidebar custom_scrollbar"> 
        <div class="widget-preview-header">
            <h2 class="widget-priview-title">Project List</h2>
            <button type="button" class="sidebar-toggle-btn" id="sidebar-toggle-btn">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <div class="search-project-wrapper">
            <a href="javascript:void(0);" class="close-panel-btn btn btn-danger" id="close-panel-btn">
                <i class="fas fa-arrow-left"></i> Close Panel
            </a>
            <div class="icon-field-search">
                <input type="text" id="projectSearch" class="form-control" placeholder="Search project..." />
                <i class="fa fa-search"></i>
            </div>
        </div>
        <ul class="list-of-projects widget-menu-list">
            <?php
            // print_data($dataList);
            if (isset($dataList) && !empty($dataList)) {
                $i = 1;
                foreach ($dataList as $projectsListVal) {
                    $projectRemark = remark_letest($projectsListVal->project_id);


                    // Variables for calculation
                    $expected = (float)$projectsListVal->requiredPhysicalPercentage;
                    $actual = (float)$projectsListVal->physical_progress;
                    $expectedEndDate = $projectsListVal->calculated_expectedEndDateValue;
                    $delay = $expected - $actual;

                    // --- New Date Comparison Logic ---
                    $thresholdDate = "2027-09-30";
                    // Check if expectedEndDate is beyond 30-Sept-2027
                    // 1. Pehle check karein ki date null ya empty toh nahi hai
                    if (!empty($expectedEndDate)) {
                        // 2. Agar date hai, tabhi strtotime chalayein
                        $isBeyondDate = (strtotime($expectedEndDate) > strtotime($thresholdDate));
                    } else {
                        // 3. Agar date null hai, toh isse false maan kar chalein
                        $isBeyondDate = false;
                    }

                    // Default values
                    $bgStyle = "";
                    $category = "";
                    $textColor = "";


                    $lastUpdated = $projectsListVal->physical_progress_last_updated_on;

                    $daysDiff = null;
                    if (!empty($lastUpdated)) {
                        $currentDate = new DateTime(date('Y-m-d'));
                        $updatedDate = new DateTime(date('Y-m-d', strtotime($lastUpdated)));
                        $daysDiff = $currentDate->diff($updatedDate)->days;
                    }


                    // --- Logic to set Category and BG Style ---

                    $category .= " total-project ";

                    // ---- Physical Progress Update Buckets ----
                    if (!is_null($daysDiff)) {

                        // Last 7 days
                        if ($daysDiff <= 7) {
                            $category .= " progress-updated-0-7 ";
                        } else {
                            $category .= " progress-not-updated-7 ";
                        }
                    } else if ($projectsListVal->is_plan_ready == 'Yes') {
                        $category .= " progress-not-updated-7 ";
                    }

                    if ($isBeyondDate) {
                        $bgStyle = 'style="background-color: #d1c4e9; border-left: 5px solid #673ab7;"'; // Purple theme
                        $category .= " Beond-expected-End-Date-30-Sept-2027 ";
                    }



                    // 1. DPR Stage
                    if ($projectsListVal->dpr_status == 1) {
                        $bgStyle = 'style="background-color: #f8f9fa; border-left: 5px solid #ccc;"';
                        $category .= " dpr ";
                    }
                    // 2. Tender Stage
                    else if ($projectsListVal->tender_successful == 0 || is_null($projectsListVal->tender_successful)) {
                        $bgStyle = 'style="background-color: #e2e6ea; border-left: 5px solid #adb5bd;"';
                        $category .= " tender ";
                    }
                    // 3. LOI Stage
                    else if ($projectsListVal->loi_issued == 0 || is_null($projectsListVal->loi_issued)) {
                        $bgStyle = 'style="background-color: #fff9e6; border-left: 5px solid #ffd700;"';
                        $category .= " loi ";
                    }
                    // 4. Work Order Stage
                    else if ($projectsListVal->work_order_issued == 0 || is_null($projectsListVal->work_order_issued)) {
                        $bgStyle = 'style="background-color: #ffecb3; border-left: 5px solid #ffa000;"';
                        $category .= " wo ";
                    }
                    // 5. Plan Ready check
                    else if ($projectsListVal->work_order_issued == 1 && $projectsListVal->is_plan_ready === 'No') {
                        $bgStyle = 'style="background-color: #ffbab3; border-left: 5px solid #de210c;"';
                        $category .= "plan";
                        $textColor = 'style="color: white;"';
                    }
                    // 6. Delay more than 10% (Critical) - Hum ise priority upar de rahe hain
                    else if ($actual == 100) {
                        $bgStyle = 'style="background-color: #2196f3; border-left: 5px solid #0d47a1; color: white;"';
                        $category .= " completed-project ";
                        //  $textColor = 'style="color: white;"';
                    } else  if ($delay > 10) {
                        $bgStyle = 'style="background-color: #ef9a9a; border-left: 5px solid #cf6d6d;"';
                        $category .= "delay-high";
                        $textColor = 'style="color: white;"';
                    }
                    // 7. Delay less than 10%
                    else if ($delay >= 0 && $delay <= 10) {
                        $bgStyle = 'style="background-color: #88dd85; border-left: 5px solid #4caf50;"';
                        $category .= "delay-low";
                        $textColor = 'style="color: white;"';
                    }
                    // 8. On Track
                    else if ($actual >= $expected && $expected > 0) {
                        $bgStyle = 'style="background-color: #0c680f; border-left: 5px solid #0c680f;"';
                        $category .= "on-track";
                        $textColor = 'style="color: white;"';
                    }




                    //  $bgStyle ='';
                    //  $textColor='';
            ?>
                    <li class="project-item" data-category="<?= $category; ?>">
                        <div class="project-review-card getProjectDetails" <?= $bgStyle; ?> id="<?= $projectsListVal->project_id; ?>">
                            <span class="project-id-label stretched-link">
                                <?= $projectsListVal->project_code; ?>
                            </span>
                            <span class="project-name-text">
                                <i class="fas fa-project-diagram"></i><?= $projectsListVal->project_title; ?>
                            </span>
                            <?php /* if (!empty($projectRemark->project_remark)) { ?>
                        <hr class="devider-line-review" />
                        <p class="desc-remark icon-tag">
                            <i class="fas fa-comment-dots"></i>
                            <?= nl2br($projectRemark->project_remark) ?>
                        </p>
                        <hr class="devider-line-review" />
                        <div class="meta-info-wrapper">
                            <span class="meta-left icon-tag">
                                <i class="fas fa-user"></i> <?= $projectRemark->created_by_name ?>
                            </span>
                            <span class="meta-right icon-tag">
                                <i class="fas fa-calendar-alt"></i> <?= date('d-m-Y', strtotime($projectRemark->created_date)) ?>
                            </span>
                        </div>
                        <?php } */ ?>
                        </div>
                    </li>

            <?php }
            } ?>


        </ul>
    </aside>

    <!-- Main and Right Side -->
    <div class="review-body-area" id="projectDetailsContainer">
        <div class="main-content custom_scrollbar">
            <h2 class="sticky-top header-title">Please Select Project For Review</h2>
        </div>
        <?php //$this->load->view('project-review/project-pip'); 
        ?>
    </div>
</div>