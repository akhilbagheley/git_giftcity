	<?php
		 if(!empty($activities_videos)){

		 $j=1; foreach ($activities_videos as $key => $value) {  ?>
		
	<div class="col-md-3  ">								
		<a href="<?= base_url(ACTIVITY_VIDEO.'/'.$value['video_name']) ?>"  data-content="<?=$value['activity_title']?>" data-caption="<?php if($all_activity_video) echo "Project: ".$value['project_title']."<br>";?><?='Task: '.$value['all_parent_tasks_title']?><br><?='Activity: '.$value['activity_title']?><br><?='Activity progress: '.$value['dataStatus']['activity_progress'].'%'?><br><?=$value['dataStatus']['delayedByLabel'].' '.$value['dataStatus']['taskDelayedBy'].' '?><?=$value['dataStatus']['expectedEndDateLabel'].$value['dataStatus']['expectedEndDate']?><br><?='Uploaded on: '.date('M j,Y', strtotime($value['created_on']))?>" data-fancybox class="videogallery" >	
			<video  class="">
				<source src="<?= base_url(ACTIVITY_VIDEO.'/'.$value['video_name']) ?>" type="">
			</video>
		</a>
	</div>

	    <?php $j++; } } ?>