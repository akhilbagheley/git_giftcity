<div class="photos-slider-sec document-file-card photos-card-container bg-light-sky mb-2">
    <div class="header-card-title btn-header-view">
        <h2><i class="fa-solid fa-photo-film"></i> Photos & Videos</h2>
        <div class="btn-toolbar btn__view__more">
            <a href="<?= base_url('MediaDashboard') ?>" class="btn btn-primary viewAllBtn"> 
                <i class="mdi mdi-image-multiple"></i> Media Dashboard
            </a>
            <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="photoAndVideo" data-target="#viewAllModal"> 
                <i class="fa-solid fa-eye"></i> View All
            </button>
        </div>
    </div>

    <div class="owl-carousel owl-theme photoSliderViewArea">
        
        <?php
        // echo "<pre>";
        // print_r($ProjectPhotoAndVideoData);
         foreach ($ProjectPhotoAndVideoData['ProjectPhotoAndVideoData'] as $ProjectPhotoAndVideoDataValue): 
            // Safety: Convert object to array if needed
            if (is_object($ProjectPhotoAndVideoDataValue)) {
                $ProjectPhotoAndVideoDataValue = (array) $ProjectPhotoAndVideoDataValue;
            }

            // Fallback for missing keys
            $p_id    = $ProjectPhotoAndVideoDataValue['project_id'] ?? 0;
            $p_title = $ProjectPhotoAndVideoDataValue['project_title'] ?? 'N/A';

            $cardClass = (($ProjectPhotoAndVideoDataValue['status'] ?? '') == 'Uploaded')
                ? 'custom-card-border-green'
                : 'custom-card-border-red';

            if (!empty($ProjectPhotoAndVideoDataValue['photo_name'])) {
                $fileName = $ProjectPhotoAndVideoDataValue['photo_name'];
                $onlyName = pathinfo($fileName, PATHINFO_FILENAME);
                $fileUrl  = base_url('/uploads/location_document/' . $fileName);
            } else {
                $fileName = '';
                $onlyName = '';
                $fileUrl  = '#';
            }

            $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $videoExtensions = ['mp4', 'mov', 'avi', 'mkv', 'webm'];
            $isVideo = in_array($ext, $videoExtensions);

            // Serve WebP version for images if available
            if (!$isVideo && !empty($onlyName)) {
                $fileUrl = base_url('/uploads/location_document/' . $onlyName . '.webp');
            }
        ?>
            <div class="item">
                <div class="custom-card <?= $cardClass ?>">
                    <div class="card-top">
                        <div class="media <?= $isVideo ? 'videos' : '' ?>">
                            <?php if ($isVideo): ?>
                                <video class="video-thumb viewPhotosBtn" 
                                       data-projectid="<?= $p_id; ?>" preload="metadata" muted playsinline>
                                    <source src="<?= $fileUrl ?>#t=0.1" type="video/mp4">
                                    Your browser does not support HTML video.
                                </video>
                                <span class="play-icon"><i class="fa-solid fa-circle-play"></i></span>
                            <?php else: ?>
                                <img class="viewPhotosBtn" 
                                     data-projectid="<?= $p_id; ?>" src="<?= $fileUrl ?>" alt="Document Preview">
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="card-bottom">
                        <div class="field">
                            <span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span>
                            <span class="value"><?= $p_title; ?></span>
                        </div>
                        <div class="field">
                            <span class="label-icon" title="Agency"><i class="fas fa-building"></i></span>
                            <span class="value"><?= $ProjectPhotoAndVideoDataValue['agency_name'] ?? 'N/A'; ?></span>
                        </div>
                        <div class="field">
                            <span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span>
                            <span class="value"><?= $ProjectPhotoAndVideoDataValue['created_by'] ?? 'N/A'; ?></span>
                        </div>
                        <div class="field">
                            <span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span>
                            <span class="value">
                                <?= !empty($ProjectPhotoAndVideoDataValue['photo_created_on'])
                                    ? date("d-m-Y h:i:s A", strtotime($ProjectPhotoAndVideoDataValue['photo_created_on']))
                                    : 'N/A'; ?>
                            </span>
                        </div>
                        <div class="view-all-icon">
                            <button type="button" class="btn btn-sm btn-info viewPhotosBtn"
                                    data-projectid="<?= $p_id; ?>"
                                    data-title_label='Project Photo & Video'>
                                <i class="fa-solid fa-eye"></i> View All
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>