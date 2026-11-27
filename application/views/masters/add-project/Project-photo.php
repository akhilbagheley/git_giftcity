 
 <div class="notice-card shadow-lg d-none" id="noticeCard">
   <button class="close-btn" id="closeNotice">&times;</button>
   <div class="notice-header">
     <h4>📢 Official Notice</h4>
   </div>
   <div class="notice-body">
     <p><strong>Dear Officers,</strong></p>
     <p>You are requested to please upload the project photos<strong>through the Mobile Application</strong> only. This will help us track the location of the photos.</p>

     <p>To access the Mobile App, please contact<strong>+91-9589304197</strong> to receive the <strong>APK file</strong> for the Android App.</p>

     <p>Additionally, all officers are requested to share the<strong>details of their respective Project Field Officer</strong>, who will be responsible for uploading daily/weekly project photos via the Mobile App.</p>

     <p>User IDs and Passwords will be created for these designated field officers to enable photo uploads.</p>

     <p>Thank you for your cooperation.</p>

     <div class="notice-footer">
       <p>— <em>Project Management Team</em></p>
     </div>
   </div>
 </div>


 <div class="tiels-list__picture ">
  
   <div class="card shadow-none rounded-4 p-0 simastha-card bg-cs-light">
     <div class="card-body p-2 ">
       <div class="accordion filter-accordian dark-accordian-title" id="accordionSidebarCount">
         <a class="accordian-btn collapsed" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCount" aria-expanded="false" aria-controls="collapseFilterCount">
           <i class="fas fa-camera-retro"></i>
           <span>Add Photo/Video</span>
         </a>
         <div id="collapseFilterCount" class="collapse" aria-labelledby="headingFilterCount" data-parent="#accordionSidebarCount" style="">
           <div class="filter-accordian-content">
             <div class="row">
               <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                 <div class="form-group">
                   <label for="" class="form-label">Photo/Video Title</label>
                   <input type="text" class="form-control photo_title" name="photo_title" placeholder="Enter Title here..." />
                 </div>
               </div>
               <div class="col-lg-4 col-md-4 col-sm-6 col-12 desktop-view-only">
                 <div class="form-group">
                   <label for="" class="form-label">Upload Photo/Video<small class="text-danger ml-1">(Accepts only JPG,JPEG and PNG)</small></label>
                   <div class="upload__doc__field">
                     <input type="file" id="fileInput" name="photo_name_web" class="form-control photo_name" accept=".jpeg, .jpg, .png, .mp4, .mov, .avi, .webm" />
                     <div class="progress__bar" id="uploadProgress" style="display: none;">
                       <div class="progress" style="height: 8px;">
                         <div id="progressBar" class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0"
                           aria-valuemin="0" aria-valuemax="100"></div>
                       </div>
                       <span id="progressText">0%</span>
                     </div>
                   </div>
                 </div>
               </div>
               <!-- Only For mobile css -->
               <div class="col-lg-12 col-md-12 col-sm-12 col-12 mobile-view-only">
                 <div class="in-mobile-camera">
                   <div class="form-group">
                     <label for="" class="form-label">Upload Photo/Video<small class="text-danger ml-1">(Accepts only PNG and JPG)</small></label>
                     <input type="file" name="photo_name_gallery" id="galleryUpload" accept=".jpeg, .jpg, .png, .mp4, .mov, .avi, .webm" style="display:none">
                     <input type="file" name="photo_name_camera" id="cameraUpload" accept="image/*" capture="camera" style="display:none">
                     <input type="hidden" name="photo_latitude" id="photo_latitude" value="">
                     <input type="hidden" name="photo_longitude" id="photo_longitude" value="">
                     <div class="upload-picture form-mobile" id="uploadTrigger">
                       <i class="fas fa-upload"></i><span class="text-bt">Upload Photo</span>
                     </div>

                     <div class="upload-options" id="uploadOptions" style="display:none;">
                       <span class="close__preview"><i class="fas fa-times"></i></span>
                       <div class="btn-toolbar">
                         <!-- <button id="chooseGallery" type="button" class="btn btn-info btn-gallery"><i class="far fa-folder-open"></i>From Gallery</button> -->
                         <button id="chooseCamera" type="button" class="btn btn-info btn-camera"><i class="fas fa-camera"></i>From Camera</button>
                       </div>
                     </div>

                     <div class="preview__container" id="previewContainer" style="display:none;">
                       <div class="preview__mobile__photo">
                         <div class="preview-card">
                           <div class="preview__header__pic">
                             <h2 class="preview-title">Preview</h2>
                             <span class="close__preview"><i class="fas fa-times"></i></span>
                           </div>
                           <div class="preview-card-body">
                             <div class="location-details" id="locationInfo">
                               <ul class="cordinates-view">
                                 <li>
                                   <span class="cordinate-lable">Latitude </span>
                                   <span id="latSpan" class="cordinate-value"></span>
                                 </li>
                                 <li>
                                   <span class="cordinate-lable">Longitude </span>
                                   <span id="longSpan" class="cordinate-value"></span>
                                 </li>
                               </ul>
                             </div>
                             <div class="preview-img">
                               <a id="mapLink" href="#" target="_blank" class="map-icon">
                                 <i class="fas fa-map-marked-alt"></i> Map
                               </a>
                               <img id="preview">
                             </div>
                             <div class="btn-toolbar justify-content-center mt-2">
                               <button type="button" class="btn btn-info">Ok</button>
                             </div>
                           </div>
                         </div>
                       </div>
                     </div>
                   </div>
                 </div>
                 <!-- ./mobile view -->
               </div>
              <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                 <div class="btn-toolbar mt-4 pt-1">
                  <button type="button"  id="photo_submit"  class="btn btn-primary">Submit</button>
                 </div>
               </div>
             </div>
           </div>
         </div>
       </div>
     </div>
   </div>
   <div class="custom_scrollbar height_350 mb-3">
<?php /* ?>
  
     <ul class="picture__list__view ">

       <?php 
        if (isset($project) && !empty($project)){
            $combined_media = get_project_combined_media($project->project_id);
        }else{
            $combined_media = [];
        }
       
         echo count($projectPhoto_data).'===';
         echo count($combined_media).'===';
       if (isset($projectPhoto_data) && count(value: $projectPhoto_data) > 0) {
          $cnt = 0;
          foreach ($projectPhoto_data as $projectPhotoData) {
            $cnt++; ?>
           <li>
             
             <?php
              $fileName = $projectPhotoData->photo_name;
              $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
              $baseName = pathinfo($fileName, PATHINFO_FILENAME);
              $isImage = in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
              $isVideo = in_array($fileExt, ['mp4', 'mov', 'avi', 'webm']);
              $fileUrl = base_url('uploads/location_document/' . $baseName.'.webp');
              ?>

             <?php if ($isImage): ?>

               <a class="picture__preview stretched-link"
                 href="<?= $fileUrl; ?>"
                 data-lightbox="project-photos"
                 data-title="<?= htmlspecialchars($projectPhotoData->photo_title); ?>" >
                 <img
                   src="<?= $fileUrl; ?>"
                   class="img-fluid"
                   alt="<?= htmlspecialchars($projectPhotoData->photo_title); ?>" />
                 <?php if (!empty($projectPhotoData->photo_latitude) && !empty($projectPhotoData->photo_longitude)) { ?>
                   <span title="Map View" class="map-icon map__btn_view"
                     onclick="window.open('https://www.google.com/maps?q=<?= $projectPhotoData->photo_latitude; ?>,<?= $projectPhotoData->photo_longitude; ?>', '_blank')">
                     <i class="fas fa-map-marked-alt mr-0"></i>
                   </span>
                 <?php } ?>
               </a>

             <?php elseif ($isVideo): ?>
               <a href="<?= base_url('uploads/location_document/' . $projectPhotoData->photo_name); ?>"
                 class="glightbox-video picture__preview video__preview stretched-link d-flex align-items-center justify-content-center"
                 data-gallery="project-gallery"
                 data-type="video"
                 data-title="<?= htmlspecialchars($projectPhotoData->photo_title); ?>">

                 <!-- Video thumbnail (or preview) -->
                 <div class="video-view">
                   <video width="100%" height="200" muted preload="metadata">
                     <source src="<?= base_url('uploads/location_document/' . $projectPhotoData->photo_name); ?>" type="video/mp4">
                     Your browser does not support the video tag.
                   </video>
                   <i class="fas fa-play-circle"></i>
                 </div>
               </a>
             <?php else: ?>
               <!-- Optional: handle unknown format -->
               <p>Unsupported file format.</p>
             <?php endif; ?>


             <div class="picture__preview__content">
               <!-- <//?php if (!empty($projectPhotoData->photo_latitude) && !empty($projectPhotoData->photo_longitude)){?>
                    <a id="mapLink" href="#" target="_blank" class="map-icon map__btn_view">
                                <i class="fas fa-map-marked-alt"></i>
                                </a>
                <//?php }; ?>  -->
               <p class="picture__title"><?php echo htmlspecialchars($projectPhotoData->photo_title); ?></p>
               <p class="picture__date__time"><?= date('d-m-Y H:i', strtotime($projectPhotoData->created_on)); ?></p>
               <?php if (!empty($projectPhotoData->photo_latitude)) { ?>
                 <p class="picture__latitude mb-1"><small>Latitude: </small><b> <?= $projectPhotoData->photo_latitude; ?></b></p>
               <?php } ?>

               <?php if (!empty($projectPhotoData->photo_longitude)) { ?>
                 <p class="picture__longitude mb-1"><small>Longitude: </small><b> <?= $projectPhotoData->photo_longitude; ?></b></p>
               <?php } ?>
               <p class="picture__created__by"><?= htmlspecialchars($projectPhotoData->user_full_name); ?></p>
             </div>
             <a href="javascript:void(0);" data-rowid="<?php echo $projectPhotoData->id; ?>" title="Remove" class="remove__btn deleteProjectPhotoRow"><i class="fas fa-trash"></i></a>
           </li>
       <?php }
        } ?>
     </ul>
<?php */ ?>

     <ul class="picture__list__view">
    <?php 
    if (isset($project) && !empty($project)){
        $combined_media = get_project_combined_media($project->project_id);
    } else {
        $combined_media = [];
    }
   
    // Debugging ke liye counts agar chahiye toh rakhein ya hata sakte hain
    // echo count($combined_media).'===';

    if (isset($combined_media) && count($combined_media) > 0) {
        $cnt = 0;
        foreach ($combined_media as $media) {
            $cnt++; 

             $userData = getUserDetailsByUserId($media->created_by);
            
            // Data variables extract kar rahe hain aapke dusre structure ke mutabik
            $fileUrl  = $media->file_url;
            $title    = htmlspecialchars($media->file_title ?? '');
            
            // Format check karne ke liye media_type use kar rahe hain
            $isImage  = ($media->media_type === 'image');
            $isVideo  = ($media->media_type === 'video');
            ?>
            
            <li>
                <?php if ($isImage): ?>
                    <!-- IMAGE VIEW -->
                    <a class="picture__preview stretched-link glightbox"
                       href="<?= $fileUrl; ?>"
                        data-lightbox="project-photos"
                       data-gallery="project-gallery"
                       data-title="<?= $title; ?>">
                        <img src="<?= $fileUrl; ?>" class="img-fluid" alt="<?= $title; ?>" />
                        
                        <?php if (!empty($media->photo_latitude) && !empty($media->photo_longitude)) { ?>
                            <span title="Map View" class="map-icon map__btn_view"
                                  onclick="window.open('https://www.google.com/maps?q=<?= $media->photo_latitude; ?>,<?= $media->photo_longitude; ?>', '_blank')">
                                <i class="fas fa-map-marked-alt mr-0"></i>
                            </span>
                        <?php } ?>
                    </a>

                <?php elseif ($isVideo): ?>
                    <!-- VIDEO VIEW -->
                    <a href="<?= $fileUrl; ?>"
                       class="glightbox video__preview picture__preview stretched-link d-flex align-items-center justify-content-center"
                       data-gallery="project-gallery"
                       data-type="video"
                       data-title="<?= $title; ?>">

                        <div class="video-view">
                            <video width="100%" height="200" muted preload="metadata">
                                <source src="<?= $fileUrl; ?>" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                            <i class="fas fa-play-circle"></i>
                        </div>
                    </a>
                <?php else: ?>
                    <p>Unsupported file format.</p>
                <?php endif; ?>

                <!-- CONTENT SECTION (Niche ka saara description aur buttons) -->
                <div class="picture__preview__content">
                    <p class="picture__title"><?= $title; ?></p>
                    
                    <?php if (!empty($media->created_on)): ?>
                        <p class="picture__date__time"><?= date('d-m-Y H:i', strtotime($media->created_on)); ?></p>
                    <?php endif; ?>
                    
                    <?php if (!empty($media->photo_latitude)) { ?>
                        <p class="picture__latitude mb-1"><small>Latitude: </small><b> <?= $media->photo_latitude; ?></b></p>
                    <?php } ?>

                    <?php if (!empty($media->photo_longitude)) { ?>
                        <p class="picture__longitude mb-1"><small>Longitude: </small><b> <?= $media->photo_longitude; ?></b></p>
                    <?php } ?>
                    <?php if (!empty($userData->user_full_name)) { ?>
                        <p class="picture__created__by"><?= htmlspecialchars($userData->user_full_name); ?></p>
                    <?php } ?>
                </div>
                
                <!-- Delete row button (agar aapke query me id aa rahi hai) -->
                <?php if (!empty($media->id)): ?>
                    <a href="javascript:void(0);" data-rowid="<?= $media->id; ?>" title="Remove" class="remove__btn deleteProjectPhotoRow">
                        <i class="fas fa-trash"></i>
                    </a>
                <?php endif; ?>
            </li>
        <?php }
    } else { ?>
        <li>
            <p class="text-danger text-center m-0">No media found.</p>
        </li>
    <?php } ?>
</ul>
   </div>



 </div>






 <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
     <div class="modal-content">
       <div class="modal-header">
         <h5 class="modal-title" id="imageModalLabel">Image Title</h5>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
           <span aria-hidden="true">&times;</span>
         </button>
       </div>
       <div class="modal-body text-center">
         <img src="" alt="Image" id="modalImage" class="img-fluid mb-3" />
         <p><strong>Created On:</strong> <span id="modalDate"></span></p>
         <p><strong>Created By:</strong> <span id="modalUser"></span></p>
       </div>
     </div>
   </div>
 </div>