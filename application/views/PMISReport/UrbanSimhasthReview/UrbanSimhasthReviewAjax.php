<!-- Hidden container holding your dynamic SQL data parsed into JSON -->
<div id="raw-project-data" style="display:none;" data-projects='<?php echo json_encode($projectProgress); ?>'></div>

<div class="ppt-container">
    <!-- Left PPT Navigation Thumbnails -->
    <div class="sidebar-ppt" id="thumbnail-container">
        <h3>Project Slides</h3>
        <!-- Small custom tables will auto-inject here -->
    </div>

    <!-- Right PPT Main Dynamic Active Slide Screen -->
    <div class="main-view-ppt">
        <div class="slide-card-ppt" id="active-slide">
            <h2 id="active-slide-title">Select a Project Slide</h2>
            <div id="slide-content-layout">
                <!-- Main detail presentation table displays here -->
                <p style="text-align:center; color:#999; margin-top:20%;">Click a mini slide preview from the sidebar to display metrics.</p>
            </div>
        </div>
    </div>
</div>
