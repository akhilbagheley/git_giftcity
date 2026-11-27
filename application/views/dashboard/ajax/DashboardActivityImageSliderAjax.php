<?php if(!empty($activities_images)){ 
	?>
	<div class="row">
	<div class="col-md-12 mt-3 text-center">
		<h4 class="card-title mb-4">Project Images</h4>
	</div>
	<div class="col-md-12">
		<div class="owl-carousel owl-theme" id="ActivityImageSlider">
				<?php $i = 1; foreach ($activities_images as $key => $activity) { ?>
					<div class="item">
						<a href="<?=base_url(ACTIVITY_IMAGE."/".$activity['image'])?>" class="fancybox" data-fancybox="gallery" data-content="<?=$activity['activity_title']?>" data-caption="<?php if($all_activity_image) echo "Project: ".$activity['project_title']."<br>";?><?='Task: '.$activity['all_parent_tasks_title']?><br><?='Activity: '.$activity['activity_title']?><br><?='Activity progress: '.$activity['dataStatus']['activity_progress'].'%'?><br><?=$activity['dataStatus']['delayedByLabel'].' '.$activity['dataStatus']['taskDelayedBy'].' '?><?=$activity['dataStatus']['expectedEndDateLabel'].$activity['dataStatus']['expectedEndDate']?><br><?='Uploaded on: '.date('M j,Y', strtotime($activity['created_on']))?>" >
							<img src="<?=base_url(ACTIVITY_IMAGE."/".$activity['image'])?>" alt="">
						</a>
					</div>
					<?php if($i > 20){ break; } $i++; } ?>

					<?php if(!empty($aqi_images)){
										 $q = 1; foreach ($aqi_images as $key => $aqi) { 
											if($aqi['wk0_img']!=''){?>
												<div class="item">
													<a href="<?=base_url("uploads/aqi_images/".$aqi['wk0_img'])?>" data-fancybox="gallery" data-content="<?php if(!$all_activity_image){echo 'Air Quality Index';}else{echo $aqi['project_title'];}?>"
													class="fancybox"  data-caption="<?php if($all_activity_image) echo "Project : ".$aqi['project_title']."<br>";?><?='Title : Air Quality Index'?><br><?='Uploaded on : '.date('M j,Y', strtotime($aqi['updated_on']))?>" >
														<img src="<?=base_url("uploads/aqi_images/".$aqi['wk0_img'])?>" alt="">
													</a>
												</div>
										<?php } if($q >10){
										 break; 
										} $q++; } }?>





					<?php if($all_activity_image){
						$project_id = 0;
					}else{
						$project_id = $activities_images[0]['project_id'];
					}
					?>
				</div>
			</div>
			<div class="col-md-12 text-center">
				<a href="<?=base_url('dashboard/managementgallery/'.encrypt($project_id));?>" class="btn btn-primary mt-3">View All</a>
			</div>
		</div> 
		<?php } ?>