<?php if(!empty($activities_videos)){
	// STORE PROJECT ID 
	if($all_activity_video){
		$project_id = 0;
	}else{
		$project_id = $activities_videos[0]['project_id'];
	}
 ?>
 <div class="activeImageSlide card-box mt-0 border-0">
	<div class="card-box-header">
		<h4 class="text-uppercase">Project Related Videos</h4>
	</div>
	<div class="card-box-content">

		<div class="row video-gallery">
			<?php $i = 1; foreach ($activities_videos as $key => $activity) { ?>

			<div class="col-md-4  mt-3">								
				<a   href="<?= base_url(ACTIVITY_VIDEO.'/'.$activity['video_name']) ?>" data-content="<?=$activity['activity_title']?>" data-caption="<?php if($all_activity_video) echo "Project: ".$activity['project_title']."<br>";?><?='Task: '.$activity['all_parent_tasks_title']?><br><?='Activity: '.$activity['activity_title']?><br><?='Activity progress: '.$activity['dataStatus']['activity_progress'].'%'?><br><?=$activity['dataStatus']['delayedByLabel'].' '.$activity['dataStatus']['taskDelayedBy'].' '?><?=$activity['dataStatus']['expectedEndDateLabel'].$activity['dataStatus']['expectedEndDate']?><br><?='Uploaded on: '.date('M j,Y', strtotime($activity['created_on']))?>" data-fancybox class="videogallery" >	
					<video  class="">
						<source src="<?= base_url(ACTIVITY_VIDEO.'/'.$activity['video_name']) ?>" type="">
					</video>
				</a>
			</div>

		<?php $i++; if($i > 3){ break; } } ?>

		<?php if(count($activities_videos) > 3){ ?>
			<div class="col-md-12 text-right viewallVideo">
				<a href="<?=base_url('dashboard/activityvideos/'.encrypt($project_id));?>" class="btn btn-primary mt-3">View All</a>
			</div> 
		<?php } ?>

		</div>					

	</div>

</div>
<?php } else{ ?>

<div class="activeImageSlide card-box mt-0 border-0">
	<div class="card-box-header">
		<h4 class="text-uppercase">Project Related Videos</h4>
	</div>
	<div class="noavailableImg card-box-content">
		<img src="<?= base_url('assets/images/not_foud_incon.png'); ?>" width="130px">
		<div>No Video available</div>
	</div>
	
</div>
<?php } ?>