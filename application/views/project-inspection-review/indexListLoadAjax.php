<div class="main-layout review-page-layout">
    <!-- Left Sidebar -->
    <aside id="reviewSideBar" class="review-asidebar custom_scrollbar">

        <div class="search-project-wrapper">
            <a href="javascript:void(0);" class="close-panel-btn btn btn-danger" id="close-panel-btn">
                <i class="fas fa-arrow-left"></i> Close Panel
            </a>
            <div class="icon-field-search">
                <input type="text" id="projectSearch" class="form-control" placeholder="Search project..." />
                <i class="fa fa-search"></i>
            </div>
        </div>
        <ul class="list-of-projects">
            <?php 
           // print_data($dataList);
            if (isset($dataList) && !empty($dataList)) {
                $i = 1;
                // echo count($dataList);
                foreach ($dataList as $projectsListVal) {
            ?>
                    <li class="project-item" >
                        <div class="project-review-card">
                            <span  class="project-name-text getProjectDetails " id="<?= $projectsListVal->project_id; ?>">
                                <i class="fas fa-project-diagram"></i><?= $projectsListVal->project_title; ?> (<?= $projectsListVal->total_inspections; ?>)
                </span>
    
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
    </div>
</div>