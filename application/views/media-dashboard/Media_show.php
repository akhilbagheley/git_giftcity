 <div class="document-file-card photos-card-container mb-2 media-dashboard-modal">
     <div class="row px-2">
         <?php
            foreach ($total_photo as $ProjectPhotoAndVideoDataValue) {
                // $cardClass = ($ProjectPhotoAndVideoDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                if (!empty($ProjectPhotoAndVideoDataValue->preview_photo ?? '')) {
                    $fileName = $ProjectPhotoAndVideoDataValue->preview_photo;
                    $fileUrl = base_url('/uploads/location_document/' . $fileName);

                    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    $videoExtensions = ['mp4', 'mov', 'avi', 'mkv', 'webm'];

                    $isVideo = in_array($ext, $videoExtensions);
                    if (!$isVideo) {
                        $webImageName = pathinfo($fileName, PATHINFO_FILENAME);
                        $fileUrl = base_url('/uploads/location_document/' . $webImageName . '.webp');
                    }
                } else {
                    $fileName = '';
                    $fileUrl = base_url('new_assets/images/thumbnail-image.png');
                    $isVideo = false;
                }

            ?>
             <div class="col-12 col-md-4 mb-4">
                 <div class="custom-card shadow-sm border h-100 bg-white">
                     <div class="card-top">
                         <div class="media <?= $isVideo ? 'videos' : '' ?>">
                             <?php if ($isVideo): ?>
                                 <video class="video-thumb" preload="metadata" muted playsinline>
                                     <source src="<?= $fileUrl ?>#t=0.1" type="video/mp4">
                                     Your browser does not support HTML video.
                                 </video>
                                 <span class="play-icon"><i class="fa-solid fa-circle-play"></i></span>
                             <?php else: ?>
                                 <img src="<?= $fileUrl ?>" alt="Document Preview">
                             <?php endif; ?>
                         </div>
                     </div>

                     <div class="card-bottom">
                         <div class="field">
                             <span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span>
                             <span class="value"><?= $ProjectPhotoAndVideoDataValue->project_title; ?></span>
                         </div>
                         <div class="field">
                             <span class="label-icon" title="Agency"><i class="fas fa-building"></i></span>
                             <span class="value"><?= $ProjectPhotoAndVideoDataValue->agency ?? 'N/A'; ?></span>
                         </div>
                         <div class="field">
                             <span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span>
                             <span class="value"><?= $ProjectPhotoAndVideoDataValue->department ?? 'N/A'; ?></span>
                         </div>


                         <div class="view-all-icon">
                             <button type="button"
                                 class="btn btn-sm btn-info viewPhotosBtn"
                                 data-projectid="<?= $ProjectPhotoAndVideoDataValue->project_id; ?>" data-title_label='Project Photo & Video'>
                                 <i class="fa-solid fa-eye"></i> View All
                             </button>
                         </div>
                     </div>
                 </div>
             </div>
         <?php } ?>

     </div>
 </div>