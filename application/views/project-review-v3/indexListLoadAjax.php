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
                    if ($projectsListVal->dpr_status == 1 || $projectsListVal->dpr_status == 0 || is_null($projectsListVal->dpr_status)) {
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
    <div class="review-body-area" id="projectDetailsContainersddsdd">
        <div class="main-content custom_scrollbar">
            <div class="widget-review-main-content-wrapper">
                <div class="widgtet-main-header widget-preview-header">
                    <h2 class="widget-project-title tooltip-hover-text tooltip-text-wrapper" data-title="(A) Construction work of new circuit house (rest house) of 50 rooms at Murlipura Ujjain)">(A) Construction work of new circuit house (rest house) of 50 rooms at Murlipura Ujjain </h2>
                    <div class="widget-btn-accordian">
                        <a href="javascript:void(0);"
                            class="widget-icon-text-btn js-toggle-section"
                            data-target="#toggleProjectInformation">
                            <i class="fas fa-chevron-down widget-toggle-icon"></i>
                            <span>Information</span>
                        </a>
                        <!-- <a href="javascript:void(0);" class="widget-icon-text-btn" id="toggleProjectInfo">
                            <i class="fas fa-chevron-down widget-toggle-icon"></i>
                            <span>information</span>
                        </a> -->
                    </div>
                </div>
                <div class="review-header-data taskbar-admin-info" id="toggleProjectInformation" style="display:none;">
                    <div class="last__update">
                        <div class="admin-info-wrapper">
                            <span class="update_icon"><i class="fas fa-clock"></i> Last Updated Project information: </span>
                            <span class="update__time">15 Jun 2026, 16:43</span>
                        </div>
                        <div class="admin-info-wrapper">
                            <span class="update_icon"><i class="fas fa-user"></i> Last Updated By: </span>
                            <span class="update__time  tooltip-hover-text tooltip-text-wrapper" data-title="Simhasth (Mela Administrator)">
                                Simhasth (Mela Administrator) </span>
                        </div>
                    </div>
                    <div class="header-btn btn-toolbar justify-content-end">
                        <input type="hidden" name="project_id" id="project_id" value="815">
                        <a href="javascript:void(0);" class="btn btn-warning ">
                            <i class=" fa fa-file-pdf"></i><span class="btn-text">Export PDF</span></a>

                        <a class="btn btn-success" target="_blank" href="javascript:void(0);">
                            <i class="fas fa-pencil-alt"></i><span class="btn-text">Edit</span></a>

                        <a href="javascript:void(0);" class="btn btn-info d-none">
                            <i class="fas fa-download"></i><span class="btn-text">Download Project Plan</span></a>

                        <a href="javascript:void(0);" class="btn btn-info">
                            <i class="fas fa-download"></i><span class="btn-text">Download Project Plan</span></a>
                        <button type="button" class="btn btn-primary" title="Stakeholder Details" data-toggle="modal" data-target="#stakeholderDetails"><i class="fas fa-users"></i><span class="btn-text">Stakeholders</span></button>
                        <button type="button" class="btn btn-success" title="Contact Information" data-toggle="modal" data-target="#viewContactInformation"><i class="fas fa-address-book"></i><span class="btn-text">Contact Information</span></button>
                    </div>
                </div>
            </div>
            <div class="widget-preview-rightbar-content preview-pd-lr pb-3">
                <div class="widget-preview-info-card-wrapper mb-2 widget-preview-top-wrapper">
                    <div class="widget-health-card-wrapper widget-preview-card-info widget-preview-light-green">
                        <div class="widget-card-header">
                            <h2 class="widget-header-title">
                                <span class="widget-header-icon">
                                    <i class="mdi mdi-format-list-checks"></i>
                                </span>Health Index
                            </h2>
                        </div>
                        <div class="widget-card-body">

                            <ul class="widget-preview-list-wrapper icon-list-wrapper">
                                <li>
                                    <span class="widget-list-label">
                                        <i class="fas fa-indian-rupee-sign"></i> Health Index
                                    </span>
                                    <span class="widget-list-value badge-count-no">10</span>
                                </li>
                                <li class="item-list-icon" title="Project Category">
                                    <span class="widget-list-label-icon"><i class="fas fa-layer-group"></i></span>
                                    <span class="widget-list-value">Critical</span>
                                </li>
                                <li class="item-list-icon" title="Project Type">
                                    <span class="widget-list-label-icon"><i class="fas fa-tools"></i></span>
                                    <span class="widget-list-value">Road/Bridge</span>
                                </li>
                                <li class="item-list-icon" title="Financing Head">
                                    <span class="widget-list-label-icon"><i class="fas fa-wallet"></i></span>
                                    <span class="widget-list-value">Simhasth</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="widget-actual-card-wrapper widget-preview-card-info widget-preview-light-blue">
                        <div class="widget-card-header">
                            <h2 class="widget-header-title">
                                <span class="widget-header-icon">
                                    <i class="fas fa-chart-line"></i>
                                </span>Actual Progress
                            </h2>
                            <div class="widget-icon-btn-toolbar">
                                <a href="javascript:void(0);" class="widget-icon-btn"><i class="fas fa-external-link-alt"></i></a>
                            </div>
                        </div>
                        <div class="widget-card-body">
                            <ul class="widget-preview-list-wrapper dependency-status-list icon-list-wrapper">
                                <li>
                                    <span class="widget-list-label">
                                        <i class="fas fa-hard-hat"></i> Physical
                                    </span>
                                    <span class="widget-list-value badge-count-no">45</span>
                                </li>

                                <li>
                                    <span class="widget-list-label">
                                        <i class="fas fa-indian-rupee-sign"></i> Financial
                                    </span>
                                    <span class="widget-list-value badge-count-no">10</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="widget-desired-card-wrapper widget-preview-card-info widget-preview-light-orange">
                        <div class="widget-card-header">
                            <h2 class="widget-header-title">
                                <span class="widget-header-icon">
                                    <i class="fas fa-chart-line"></i>
                                </span>Desired Progress
                            </h2>
                            <div class="widget-icon-btn-toolbar">
                                <a href="javascript:void(0);" class="widget-icon-btn"><i class="fas fa-external-link-alt"></i></a>
                            </div>
                        </div>
                        <div class="widget-card-body">
                            <ul class="widget-preview-list-wrapper dependency-status-list icon-list-wrapper">
                                <li>
                                    <span class="widget-list-label">
                                        <i class="fas fa-clipboard-list"></i> Plan
                                    </span>
                                    <span class="widget-list-value badge-count-no">45</span>
                                </li>

                                <li>
                                    <span class="widget-list-label">
                                        <i class="fas fa-file-signature"></i> Contract
                                    </span>
                                    <span class="widget-list-value badge-count-no">10</span>
                                </li>

                                <li>
                                    <span class="widget-list-label">
                                        <i class="fas fa-calendar-alt"></i> Timeline
                                    </span>
                                    <span class="widget-list-value badge-count-no">10</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="widget-last7days-card-wrapper widget-preview-card-info widget-preview-light-teal">
                        <div class="widget-card-header">
                            <h2 class="widget-header-title">
                                <span class="widget-header-icon">
                                    <i class="fas fa-arrow-trend-up"></i>
                                </span>Last 7 days
                            </h2>
                            <div class="widget-icon-btn-toolbar">
                                <a href="javascript:void(0);" class="widget-icon-btn"><i class="fas fa-external-link-alt"></i></a>
                            </div>
                        </div>
                        <div class="widget-card-body">
                            <ul class="widget-preview-list-wrapper dependency-status-list icon-list-wrapper">
                                <li>
                                    <span class="widget-list-label">
                                        <i class="fas fa-chart-line"></i> Progress
                                    </span>
                                    <span class="widget-list-value badge-count-no">45</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- ./ Progress Reports Card End Here -->
                <div class="project-preview-progress-timeline mb-2">
                    <div class="project-preview-progress-timeline__container">
                        <div class="project-preview-progress-timeline__header__main">
                            <h2 class="project-preview-progress-timeline__header--title m-0">
                                <span class="widget-header-icon">
                                    <i class="fas fa-history"></i>
                                </span>
                                Timeline
                            </h2>
                            <div class="widget-btn-accordian">
                                <a href="javascript:void(0);"
                                    class="widget-icon-text-btn js-toggle-section"
                                    data-target="#timelineContainer">
                                    <i class="fas fa-chevron-down widget-toggle-icon"></i>
                                    <span>Information</span>
                                </a>
                            </div>
                        </div>
                        <div id="timelineContainer" class="project-preview-progress-timeline__body" style="display: none;"></div>
                    </div>
                </div>
                <!-- ./Timeline End Here -->
                <div class="widget-preview-secondary-wrapper widget-preview-info-card-wrapper mb-2">
                    <div class="widget-features-card-wrapper widget-preview-card-info widget-primary">
                        <div class="widget-card-header">
                            <h2 class="widget-header-title">
                                <span class="widget-header-icon">
                                    <i class="mdi mdi-star-outline"></i>
                                </span>Features
                            </h2>
                            <div class="widget-icon-btn-toolbar">
                                <a href="javascript:void(0);" class="widget-icon-btn"><i class="fas fa-external-link-alt"></i></a>
                            </div>
                        </div>
                        <div class="widget-card-body">
                            <ul class="feature-list custom_scrollbar">
                                <li>Construction of Sewarkhedi Barrage to lift 51 MCM water of Kshipra River by pump during monsoon season and store in Silarkhedi Balancing Reservoir</li>
                                <li>Construction of Sewarkhedi Barrage to lift 51 MCM water of Kshipra River by pump during monsoon season and store in Silarkhedi Balancing Reservoir</li>
                                <li>Construction of Sewarkhedi Barrage to lift 51 MCM water of Kshipra River by pump during monsoon season and store in Silarkhedi Balancing Reservoir</li>
                            </ul>
                        </div>
                    </div>
                    <div class="widget-dependency-status-card-wrapper widget-preview-card-info widget-purple ">
                        <div class="widget-card-header">
                            <h2 class="widget-header-title">
                                <span class="widget-header-icon">
                                    <i class="fas fa-sitemap"></i>
                                </span>Dependency Status
                            </h2>
                            <div class="widget-icon-btn-toolbar">
                                <a href="javascript:void(0);" class="widget-icon-btn"><i class="fas fa-external-link-alt"></i></a>
                            </div>
                        </div>
                        <div class="widget-card-body">
                            <ul class="widget-preview-list-wrapper dependency-status-list icon-list-wrapper">
                                <li>
                                    <span class="widget-list-label">
                                        <i class="fas fa-hashtag"></i> Number
                                    </span>
                                    <span class="widget-list-value badge-count-no">45</span>
                                </li>

                                <li>
                                    <span class="widget-list-label">
                                        <i class="fas fa-check-circle"></i> Addressed
                                    </span>
                                    <span class="widget-list-value badge-count-no">10</span>
                                </li>

                                <li>
                                    <span class="widget-list-label">
                                        <i class="fas fa-clock"></i> Delay
                                    </span>
                                    <span class="widget-list-value badge-count-no">35</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="widget-desired-card-wrapper widget-preview-card-info  widget-teal ">
                        <div class="widget-card-header">
                            <h2 class="widget-header-title">
                                <span class="widget-header-icon">
                                    <i class="fas fa-shield-alt"></i>
                                </span>Quality Control
                            </h2>
                            <div class="widget-icon-btn-toolbar">
                                <a href="javascript:void(0);" class="widget-icon-btn"><i class="fas fa-external-link-alt"></i></a>
                            </div>
                        </div>
                        <div class="widget-card-body">
                            <ul class="widget-preview-list-wrapper dependency-status-list quality-control-list icon-list-wrapper">
                                <li>
                                    <span class="widget-list-label">
                                        <i class="fas fa-search"></i> Inspections
                                    </span>
                                    <span class="widget-list-value badge-count-no">45</span>
                                </li>

                                <li>
                                    <span class="widget-list-label">
                                        <i class="fas fa-file-signature"></i> SCN Served
                                    </span>
                                    <span class="widget-list-value badge-count-no">10</span>
                                </li>

                                <li>
                                    <span class="widget-list-label">
                                        <i class="fas fa-check-circle"></i> SCN Closed
                                    </span>
                                    <span class="widget-list-value badge-count-no">35</span>
                                </li>

                                <li>
                                    <span class="widget-list-label">
                                        <i class="fas fa-file-alt"></i> SCN Issued
                                    </span>
                                    <span class="widget-list-value badge-count-no">35</span>
                                </li>

                                <li class="full-width">
                                    <span class="widget-list-label">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        Major Quality Issue as per inspection report (if any)
                                    </span>
                                    <span class="widget-list-value badge-count-no">35</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="widget-slider-wrapper widget-preview-card-info min-height-auto widget-preview-light-teal">
                    <div class="widget-card-header">
                        <h2 class="widget-header-title">
                            <span class="widget-header-icon">
                                <i class="mdi mdi-image-outline"></i>
                            </span>Photos
                        </h2>
                        <div class="widget-icon-btn-toolbar">
                            <a href="javascript:void(0);" class="widget-icon-btn"><i class="fas fa-external-link-alt"></i></a>
                        </div>
                    </div>
                    <?php
                    $images = [
                        'https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=1200',
                        'https://images.unsplash.com/photo-1518837695005-2083093ee35b?w=1200',
                        'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=1200',
                        'https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=1200',
                        'https://images.unsplash.com/photo-1470770841072-f978cf4d019e?w=1200',
                        'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=1200',
                        'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=1200',
                        'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1200',
                        'https://images.unsplash.com/photo-1493246507139-91e8fad9978e?w=1200',
                        'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?w=1200',
                        'https://images.unsplash.com/photo-1511300636408-a63a89df3482?w=1200',
                        'https://images.unsplash.com/photo-1505765050516-f72dcac9c60b?w=1200'
                    ];
                    ?>
                    <div class="widget-slick-slider" id="projectReviewImageSlider">
                        <?php foreach ($images as $image): ?>
                            <div class="item-slide">
                                <div class="slick-item-card glightbox-trigger"
                                    data-image="<?= $image; ?>">
                                    <div class="widget-slider-image">
                                        <img src="<?= $image; ?>" alt="Slick Image" />
                                        <div class="widget-meta-info">
                                            <span class="uploaded-by">
                                                <i class="mdi mdi-account-circle-outline"></i>
                                                Simhasth Admin
                                            </span>
                                            <span class="uploaded-date">
                                                <i class="mdi mdi-calendar"></i>
                                                256 Days ago
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- ./item-slide -->
                        <?php endforeach; ?>

                    </div>
                </div>
                <!-- ./Project Preview Slider Images -->
            </div>
        </div>
    </div>
</div>
<script>
    $('.glightbox-trigger').on('click', function() {
        let items = [];
        $('.glightbox-trigger').each(function() {
            items.push({
                href: $(this).data('image'),
                type: 'image'
            });
        });
        let index = $(this).closest('.slick-slide').data('slick-index');
        const lightbox = GLightbox({
            elements: items
        });
        lightbox.openAt(index);
    });
</script>
<script type="text/javascript">
    $('#projectReviewImageSlider').slick({
        slidesToShow: 8,
        slidesToScroll: 1,
        infinite: true,
        autoplay: true,
        autoplaySpeed: 3000,
        arrows: true,
        dots: false,

        prevArrow: '<button type="button" class="slick-prev widget-slide-custom-arrow"><i class="mdi mdi-chevron-left"></i></button>',
        nextArrow: '<button type="button" class="slick-next widget-slide-custom-arrow"><i class="mdi mdi-chevron-right"></i></button>',

        responsive: [{
                breakpoint: 1200,
                settings: {
                    slidesToShow: 6
                }
            },
            {
                breakpoint: 992,
                settings: {
                    slidesToShow: 4
                }
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 2
                }
            }
        ]
    });
</script>
<script>
    const projects = [{
            title: "Contract",
            startDate: "2025-04-10",
            endDate: "2027-06-10",
            color: "blue"
        },
        {
            title: "Plan",
            startDate: "2025-05-10",
            endDate: "2027-05-10",
            color: "green"
        }
    ];

    function formatDate(date) {
        const months = [
            "Jan", "Feb", "Mar", "Apr", "May", "Jun",
            "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
        ];

        return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
    }

    function getCurrentDate() {
        return formatDate(new Date());
    }

    function calculateProgress(start, end) {
        const today = new Date();
        const startDate = new Date(start);
        const endDate = new Date(end);

        const totalTime = endDate.getTime() - startDate.getTime();
        const elapsedTime = today.getTime() - startDate.getTime();

        let progress = (elapsedTime / totalTime) * 100;

        return Math.max(0, Math.min(progress, 100));
    }

    function createTimeline(item, index) {

        const progress = calculateProgress(
            item.startDate,
            item.endDate
        );

        const fillClass =
            item.color === "blue" ?
            "project-preview-progress-timeline__fill--blue" :
            "project-preview-progress-timeline__fill--green";

        const textClass =
            item.color === "blue" ?
            "project-preview-progress-timeline__progress-text--blue" :
            "project-preview-progress-timeline__progress-text--green";

        const iconClass =
            item.color === "blue" ?
            "project-preview-progress-timeline__icon--blue" :
            "project-preview-progress-timeline__icon--green";

        return `
        <div class="project-preview-progress-timeline__row">

            <div class="project-preview-progress-timeline__left">

                <div class="project-preview-progress-timeline__icon ${iconClass}">
                    <i class="fa-solid fa-file-lines"></i>
                </div>

                <div class="project-preview-progress-timeline__title">
                    ${item.title}
                </div>

            </div>

            <div class="project-preview-progress-timeline__center">

                <div class="project-preview-progress-timeline__track">

                    <div class="project-preview-progress-timeline__fill ${fillClass}"
                        style="width:${progress}%">
                    </div>

                    ${
                        index === 0
                        ? `
                        <div class="project-preview-progress-timeline__today-marker"
                            style="left:${progress}%">

                            <div class="project-preview-progress-timeline__today-dot"></div>

                            <div class="project-preview-progress-timeline__today-label">
                                <span>Today</span>
                                <small>${getCurrentDate()}</small>
                            </div>

                        </div>
                        `
                        : ""
                    }

                </div>

                <div class="project-preview-progress-timeline__dates">
                    <span>${formatDate(new Date(item.startDate))}</span>
                    <span>${formatDate(new Date(item.endDate))}</span>
                </div>

            </div>

            <div class="project-preview-progress-timeline__progress-text ${textClass}">
                ${Math.round(progress)}%
            </div>

        </div>
    `;
    }
    setTimeout(() => {
        $("#timelineContainer").html(
            projects.map((item, index) => createTimeline(item, index)).join("")
        );
    }, 1000);
</script>