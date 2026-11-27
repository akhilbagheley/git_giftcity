     <?php  $accessModuleAj = userPermissionAllMenue();  ?>
	<?php if ($accessModuleAj->view_photo_video == 1) { ?>
	 
	 
	 
		<ul class="picture__list__view ">

       <?php if (isset($projectPhoto_data) && count($projectPhoto_data) > 0) {
          $cnt = 0;
          foreach ($projectPhoto_data as $projectPhotoData) {
            $cnt++; ?>
           <li>
             <!-- <div class="picture__preview">
            <img src="<?= base_url('uploads/location_document/' . $projectPhotoData->photo_name); ?>" class="img-fluid" alt="Image" />
            
          </div> -->
             <?php
              $fileName = $projectPhotoData->photo_name;
              $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
              $isImage = in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
              $isVideo = in_array($fileExt, ['mp4', 'mov', 'avi', 'webm']);
              $fileUrl = base_url('uploads/location_document/' . $fileName);
              ?>

             <?php if ($isImage): ?>
               <!-- Show image with lightbox -->
               <a class="picture__preview"
                 href="<?= $fileUrl; ?>"
                 data-lightbox="project-photos"
                 data-title="<?= htmlspecialchars($projectPhotoData->photo_title); ?>">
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
                 class="glightbox picture__preview video__preview  d-flex align-items-center justify-content-center"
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
                <?php if (!empty($projectPhotoData->photo_latitude)){?>
                  <p class="picture__latitude mb-1"><small>Latitude: </small><b> <?=$projectPhotoData->photo_latitude; ?></b></p>
               <?php } ?>
               
               <?php if (!empty($projectPhotoData->photo_longitude)){?>
                <p class="picture__longitude mb-1"><small>Longitude: </small><b> <?= $projectPhotoData->photo_longitude; ?></b></p>
                <?php } ?>
               <p class="picture__created__by"><?= htmlspecialchars($projectPhotoData->user_full_name); ?></p>
             </div>
			  <?php if ($accessModuleAj->edit_photo_video == 1) { ?> 
			 <a href="javascript:void(0);" 
				   class="editBtn editProjectPhotoRow remove__btn edit__btn" 
				   data-project_id="<?php echo $projectPhotoData->project_id; ?>"
				   data-title="<?php echo $projectPhotoData->photo_title; ?>" data-rowid="<?php echo $projectPhotoData->id; ?>" 
			   title="Edit" >
				   <i class="fas fa-edit"></i>
				</a>
			<?php } ?> 
			 <?php if ($accessModuleAj->delete_photo_video == 1) { ?> 
             <a href="javascript:void(0);" data-rowid="<?php echo $projectPhotoData->id; ?>" title="Remove" class="remove__btn deleteProjectPhotoRow"><i class="fas fa-trash"></i></a>
			 <?php } ?>
           </li>
       <?php }
        } ?>
     </ul>
	 
	 
	<?php } ?>
