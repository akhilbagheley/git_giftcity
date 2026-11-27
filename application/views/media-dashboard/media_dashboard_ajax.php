<div>
    <div class="media-bg-light media-top-card  mb-3">
        <div class="container-fluid">
            <div class="media-card-wrapper">
                <div class="media-card ">
                    <a href="javascript:void(0);" data-toggle="modal" data-target="#myModal" id="departmentsCard" class="media-count-title stretched-link">Department</a>
                    <div class="icon-toolbar-count">
                        <span class="media-count-no"><?= $count_list_media['total_departments'] ?></span>
                        <i class="mdi mdi-domain media-card-icon text-success"></i>
                    </div>
                </div>

                <div class="media-card">
                    <a href="javascript:void(0);" data-toggle="modal" data-target="#myModal" id="agencyCard" class="media-count-title stretched-link">Agency</a>
                    <div class="icon-toolbar-count">
                        <span class="media-count-no"><?= $count_list_media['total_agencies'] ?></span>
                        <i class="mdi mdi-account-group media-card-icon text-primary"></i>
                    </div>
                </div>

                <div class="media-card">
                    <a href="javascript:void(0);" data-toggle="modal" data-target="#myModal" id="totalProjectCard" class="media-count-title stretched-link">Total Projects</a>
                    <div class="icon-toolbar-count">
                        <span class="media-count-no"><?= $count_list_media['total_projects'] ?></span>
                        <i class="mdi mdi-briefcase-check media-card-icon text-warning"></i>
                    </div>
                </div>

                <div class="media-card">
                    <a href="javascript:void(0);" data-toggle="modal" data-target="#myModal" id="projectUnderExecutionCard" class="media-count-title stretched-link">Project under Execution <br> (work Order Issued)</a>
                    <div class="icon-toolbar-count">
                        <span class="media-count-no"><?= $count_list_media['total_projects_under_exection'] ?></span>
                        <i class="mdi mdi-progress-wrench media-card-icon text-info"></i>
                    </div>
                </div>



                <div class="media-card">
                    <a href="javascript:void(0);" class="media-count-title stretched-link " data-toggle="modal" data-target="#myModal" id="totalMediaCard">Total Media</a>
                    <div class="icon-toolbar-count">
                        <span class="media-count-no"><?= $count_list_media['total_media'] ?></span>
                        <i class="mdi mdi-image-multiple media-card-icon text-orange"></i>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- ./card-wrapper-top -->
    <div class="container-fluid">
        <div class="media-status-wrapper mb-3">
            <div class="media-status-card light-blue">
                <a href="javascript:void(0);" class="status-title stretched-link" data-toggle="modal" data-target="#myModal" id="projectMediaCard">Uploaded from Web</a>
                <div class="status-toolbar">
                    <span class="status-count"><?= $count_list_media['count_photo_web'] ?></span>
                    <i class="mdi mdi-web status-icon"></i>
                </div>
            </div>

            <div class="media-status-card light-blue">
                <a href="javascript:void(0);" class="status-title stretched-link " data-toggle="modal" data-target="#myModal" id="projectMediaCard">Uploaded from Mobile App</a>
                <div class="status-toolbar">
                    <span class="status-count"><?= $count_list_media['count_photo_mobile'] ?></span>
                    <i class="mdi mdi-cellphone status-icon"></i>
                </div>
            </div>

            <div class="media-status-card light-blue">
                <a href="javascript:void(0);" class="status-title stretched-link " data-toggle="modal" data-target="#myModal" id="projectMediaCard">Upload from Task & Activity</a>
                <div class="status-toolbar">
                    <span class="status-count"><?= $count_list_media['count_photo_activity'] ?></span>
                    <i class="mdi mdi-briefcase-check status-icon"></i>
                </div>
            </div>

            <div class="media-status-card danger-card">
                <a href="javascript:void(0);" data-toggle="modal" data-target="#myModal" id="noPhotoCard" class="status-title stretched-link white-text">Projects with no photo uploaded <br> (work Order Issued)</a>
                <div class="status-toolbar">
                    <span class="status-count white-text"><?= $count_list_media['count_no_photo'] ?></span>
                    <i class="mdi mdi-alert-circle status-icon"></i>
                </div>
            </div>
            <div class="media-status-card bg-green">
                <a href="javascript:void(0);" data-toggle="modal" data-target="#myModal" id="TodayPhotoCard" class="status-title stretched-link white-text">Projects Where Media Uploaded Today</a>
                <div class="status-toolbar">
                    <span class="status-count white-text"><?= $count_list_media['count_uploaded_today'] ?></span>
                    <i class="mdi mdi-alert-circle status-icon"></i>
                </div>
            </div>
            <div class="media-status-card bg-green">
                <a href="javascript:void(0);" data-toggle="modal" data-target="#myModal" id="YesterdayPhotoCard" class="status-title stretched-link white-text">Projects Where Media Uploaded Yesterday</a>
                <div class="status-toolbar">
                    <span class="status-count white-text"><?= $count_list_media['count_uploaded_yesterday'] ?></span>
                    <i class="mdi mdi-alert-circle status-icon"></i>
                </div>
            </div>

            <div class="media-status-card peach">
                <a href="javascript:void(0);" data-toggle="modal" data-target="#myModal" id="Pending8DaysCard" class="status-title stretched-link" data-days="7">Projects Where Phtoto Upload <br> Pending &lt; 8 days</a>
                <div class="status-toolbar">
                    <span class="status-count"><?= $count_list_media['count_pending_7_days'] ?></span>
                    <i class="mdi mdi-clock-outline status-icon"></i>
                </div>
            </div>

            <div class="media-status-card peach">
                <a href="javascript:void(0);" data-toggle="modal" data-target="#myModal" id="Pending15DaysCard" class="status-title stretched-link" data-days="15"> Projects Where Phtoto Upload <br> Pending &gt; 8 Days</a>
                <div class="status-toolbar">
                    <span class="status-count"><?= $count_list_media['count_pending_15_days'] ?></span>
                    <i class="mdi mdi-clock-alert status-icon"></i>
                </div>
            </div>

        </div>
        <div id="photoandVideo"></div>

        <div class="card mb-3" id="fullViewCard1">
            <div class="card-header card-toolbar">
                <h2 class="card-title">Agency wise Photos</h2>
                <div class="btn-header-toolbar">
                    <a href="javascript:void(0);" class="btn btn-primary download-agency-excel"><i class="fas fa-file-excel"></i><span class="btn-text">Download Excel</span></a>
                    <a href="javascript:void(0);" class="fullscreen-btn" data-fullscreen-target="#fullViewCard1">
                        <i class="fa fa-expand-arrows-alt"></i> <span class="btn-text">Full Screen</span>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div id="agencyWisePhotosChart" style="width:100%; height:350px;"></div>
            </div>
        </div>



        <!-- ./Bar Chart Agency -->

        <div class="card mb-3" id="fullViewCard2">
            <div class="card-header card-toolbar">
                <h2 class="card-title"> Project wise Photos </h2>
                <div class="btn-header-toolbar">
                    <a href="javascript:void(0);" class="btn btn-primary download-project-excel">
                        <i class="fas fa-file-excel"></i>
                        <span class="btn-text">Download Excel</span>
                    </a>
                    <a href="javascript:void(0);" class="fullscreen-btn" data-fullscreen-target="#fullViewCard2">
                        <i class="fa fa-expand-arrows-alt"></i> <span class="btn-text">Full Screen</span>
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div id="projectWisePhotosChart" style="width:100%; height:350px;"></div>
            </div>
        </div>

        <!-- ./Project Chart -->
        <div class="card mb-3 " id="fullViewCard3">
            <div class="card-header card-toolbar">
                <h2 class="card-title">
                    Project Photos Summary
                </h2>
                <div class="btn-header-toolbar">
                    <a href="javascript:void(0);" class="fullscreen-btn" data-fullscreen-target="#fullViewCard3">
                        <i class="fa fa-expand-arrows-alt"></i> <span class="btn-text">Full Screen</span>
                    </a>
                </div>
            </div>
            <div class="card-body zoom-scrollbar custom_scrollbar">
                <div class="grid-view-tbl table-responsive custom_scrollbar mobile-table-view">
                    <table class="table table-bordered table-stripped report-table" id="projectStatusTable">
                        <thead>
                            <tr>
                                <th>Sr.no.</th>
                                <th>District</th>
                                <th>Department</th>
                                <th>Agency</th>
                                <th>Project</th>
                                <th class="td-middel">Work order<br>issued</th>
                                <th class="td-middel">Actual physical<br>progress</th>
                                <th class="td-middel">Expected physical<br>progress</th>
                                <th class="td-middel">Total photos<br>uploaded</th>
                                <th class="td-middel">Uploaded<br>from web</th>
                                <th class="td-middel">Uploaded<br>from app</th>
                                <th class="td-middel">Uploaded in<br>from Activity</th>
                                <th class="td-middel">Uploaded in<br>&lt; 7 days</th>
                                <th class="td-middel">Uploaded in<br>&gt; 7-15 days</th>
                                <th class="td-middel">Uploaded in<br>15+ days</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($all_media_data)): ?>
                                <?php $i = 0;
                                foreach ($all_media_data as $data): $i++; ?>
                                    <tr>
                                        <td data-title="Sr.no."><?php echo $i; ?></td>
                                        <td data-title="District"><?= htmlspecialchars($data->district_name ?? '') ?></td>
                                        <td data-title="Department"><?= htmlspecialchars($data->department ?? '') ?></td>
                                        <td data-title="Agency"><?= htmlspecialchars($data->agency ?? '') ?></td>
                                        <td data-title="Project"><?= htmlspecialchars($data->project_title ?? '') ?></td>
                                        <td data-title="Work order issued" class="td-middel"><?= ($data->work_order_issued == 1) ? 'Yes' : 'No'; ?></td>
                                        <td data-title="Actual physical progress" class="td-middel"><?= ($data->physical_progress == 0) ? '' : htmlspecialchars($data->physical_progress) ?></td>
                                        <td data-title="Expected physical progress" class="td-middel"><?= ($data->requiredPhysicalPercentage == 0) ? '' : htmlspecialchars($data->requiredPhysicalPercentage) ?></td>
                                        <?php $total = $data->uploadedByPMIS + $data->uploadedByMobile + $data->uploadedInActivityTotal; ?>
                                        <td data-title="Total photos uploaded" class="td-middel"><?= ($total == 0) ? '' : htmlspecialchars($total ?? '') ?></td>
                                        <td data-title="Uploaded from web" class="td-middel"><?= ($data->uploadedByMobile == 0) ? '' : htmlspecialchars($data->uploadedByMobile) ?></td>
                                        <td data-title="Uploaded from app" class="td-middel"><?= ($data->uploadedByPMIS == 0) ? '' : htmlspecialchars($data->uploadedByPMIS) ?></td>
                                        <td data-title="Uploaded in from Activity" class="td-middel"><?= ($data->uploadedInActivityTotal == 0) ? '' : htmlspecialchars($data->uploadedInActivityTotal) ?></td>
                                        <!-- <td"></?php echo htmlspecialchars($data->last_photo_date) ?></td> -->
                                        <!-- <td"></?php echo htmlspecialchars($data->days_since_last_photo) ?></td> -->
                                        <td data-title="Uploaded in &lt; 7 days" class="td-middel"><?= ($data->photos_0_7_days == 0) ? '' : htmlspecialchars($data->photos_0_7_days) ?></td>
                                        <td data-title="Uploaded in &gt; 7-15 days" class="td-middel"><?= ($data->photos_7_15_days == 0) ? '' : htmlspecialchars($data->photos_7_15_days) ?></td>
                                        <td data-title="Uploaded in 15+ days" class="td-middel"><?= ($data->photos_15_plus_days == 0) ? '' : htmlspecialchars($data->photos_15_plus_days) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="10" class="text-center">No records found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>

        <!-- ./Project Chart -->


    </div>
    <!-- popup info -->
    <!-- The Modal 1 -->
    <div class="modal fade simastha-modal" id="myModal1" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Modal Heading</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    Modal body..
                </div>

            </div>
        </div>
    </div>


    <!-- modal 2 -->
    <div class="modal fade simastha-modal" id="myModal2" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title">Modal Heading</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Modal body..
                </div>
            </div>
        </div>
    </div>
</div>