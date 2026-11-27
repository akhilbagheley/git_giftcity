<?php
/*
 * AJAX PARTIAL – loaded into #pdmPhotosBody (Photos tab) by ProjectDelayMonitring/projectPhotosAjax.
 * Variables: $projectDetails (tbl_project row + plan dates + actualProgress / requiredPercentage), $combined_media
 */
?>
<div class="project-dt-header">
    <div class="data-top-modal-header">


        <ul class="project-progress-view">
            <li>
                <span class="progres-label">Duration of Project</span>
                <span class="progres-label-vl">
                        <?= (!empty($projectDetails->project_start_date) && $projectDetails->project_start_date !='' && $projectDetails->project_start_date != '0000-00-00') ? date('d-m-Y', strtotime($projectDetails->project_start_date)) : '' ?>
                        To
                        <?= (!empty($projectDetails->project_completion_date) && $projectDetails->project_completion_date!='' && $projectDetails->project_completion_date != '0000-00-00') ? date('d-m-Y', strtotime($projectDetails->project_completion_date)) : '' ?>

                        </span>
            </li>


             <?php
                $projCostCheck = 0;
                if (!empty($projectDetails->mantri_sanctioned_amount) && $projectDetails->mantri_sanctioned_amount > 0) {
                    $projCostCheck = $projectDetails->mantri_sanctioned_amount;
                } elseif (!empty($projectDetails->cs_sanctioned_amount) && $projectDetails->cs_sanctioned_amount > 0) {
                    $projCostCheck = $projectDetails->cs_sanctioned_amount;
                } elseif (!empty($projectDetails->proposed_tentative_cost) && $projectDetails->proposed_tentative_cost > 0) {
                    $projCostCheck = $projectDetails->proposed_tentative_cost;
                }
                ?>
            <li>
                <span class="progres-label">Project cost</span>
                <span class="progres-label-vl"><?= convertToReadableFormatData($projCostCheck); ?></span>
            </li>
            <li>
                <span class="progres-label">Actual Progress</span>
                <span class="progres-label-vl"><?= (!empty($projectDetails->actualProgress) && $projectDetails->actualProgress > 0) ? number_format($projectDetails->actualProgress,2) . '%' : '0' ?></span>
            </li>
            <li>
                <span class="progres-label">Required Progress</span>
                <span class="progres-label-vl"><?= (!empty($projectDetails->requiredPercentage) && $projectDetails->requiredPercentage > 0) ? number_format($projectDetails->requiredPercentage, 2). '%' : '0' ?></span>
            </li>
        </ul>
        <div class="action-btn-ic">
            <?php if (userPermission('update_project')) { ?>
                <a class="btn btn-success btn-sm" href="<?= base_url('master/insertAndUpdateProjectData/' . encrypt($projectDetails->project_id)); ?>">
                    <i class="fa fa-edit"></i>Edit </a>
            <?php } ?>
            <a class="btn btn-warning btn-sm" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($projectDetails->project_id)) ?>"
                target="_blank">
                <i class="fas fa-eye"></i>View
            </a>
            <a class="btn btn-primary btn-sm" href="<?= base_url('ProjectMonitoring/downloadPIPpdf/' . encrypt($projectDetails->project_id)) ?>"
                target="_blank">
                <i class="far fa-file-pdf"></i>Report
            </a>
            <a href="<?= base_url('Dashboard/downloadProjectPlanView/' . encrypt($projectDetails->project_id)); ?>" class="btn btn-info btn-sm">
                <i class="fas fa-download"></i><span class="btn-text">Project Plan</span></a>
        </div>
    </div>
    <h2 class="project-name-text"><?= $projectDetails->project_title ?></h2>
</div>

<div class="custom_scrollbar height_350---- mb-3">
    <ul class="picture__list__view">
        <?php if (!empty($combined_media)) {
            foreach ($combined_media as $media) {
                $isImage = ($media->media_type === 'image');
                $isVideo = ($media->media_type === 'video');

                $photoTitle = htmlspecialchars($media->file_title ?? '');
                $photoDateTime = !empty($media->created_on)
                    ? date('d-m-Y H:i', strtotime($media->created_on))
                    : '';
                $photoUserData = getUserDetailsByUserId($media->created_by ?? '');
                $photoUser = $photoUserData->user_full_name;
                $fileUrl = $media->file_url;

                $lightboxDescription = "<div class='lightbox-info'><small>{$photoDateTime}</small><br></div>";
        ?>
                <li>
                    <?php if ($isImage): ?>
                        <a href="<?= $fileUrl; ?>"
                            class="glightbox picture__preview stretched-link"
                            data-gallery="combined-gallery"
                            data-title="<?= $photoTitle; ?>"
                            data-description="<?= htmlspecialchars($lightboxDescription); ?>">
                            <img src="<?= $fileUrl; ?>" class="img-fluid" alt="<?= $photoTitle; ?>" />
                        </a>
                    <?php elseif ($isVideo): ?>
                        <a href="<?= $fileUrl; ?>"
                            class="glightbox picture__preview video__preview stretched-link d-flex align-items-center justify-content-center"
                            data-gallery="combined-gallery"
                            data-type="video"
                            data-title="<?= $photoTitle; ?>"
                            data-description="<?= htmlspecialchars($lightboxDescription); ?>">
                            <div class="video-view">
                                <video width="100%" height="200" muted preload="metadata">
                                    <source src="<?= $fileUrl; ?>" type="video/mp4">
                                </video>
                                <i class="fas fa-play-circle"></i>
                            </div>
                        </a>
                    <?php endif; ?>

                    <!-- 🔹 Map / Activity icon overlay -->
                    <?php if (!empty($media->photo_latitude) && !empty($media->photo_longitude)): ?>
                        <span title="View on Map"
                            class="map-icon map__btn_view category-icons"
                            onclick="window.open('https://www.google.com/maps?q=<?= $media->photo_latitude; ?>,<?= $media->photo_longitude; ?>', '_blank')">
                            <i class="fas fa-map-marked-alt"></i>
                        </span>
                    <?php elseif ($media->type === 'task_activity'): ?>
                        <span title="Task / Activity"
                            class="map-icon map__btn_view  category-icons">
                            <i class="fas fa-tasks"></i>
                        </span>
                    <?php endif; ?>

                    <div class="picture__preview__content">
                        <p class="picture__title"><?= $photoTitle; ?></p>
                        <p class="picture__date__time"><?= $photoDateTime; ?></p>
                        <?php if (!empty($photoUser)): ?>
                            <p class="picture__created__by"><?= $photoUser; ?></p>
                        <?php endif; ?>
                    </div>
                </li>
            <?php }
        } else { ?>
            <li>
                <p class="text-danger text-center m-0">No media found.</p>
            </li>
        <?php } ?>
    </ul>
</div>