	<h5> <span class="mr-5"><?php if(!empty($taskDetail)){ echo "Project Name : ".@$taskDetail->project_title; } ?></span> <?php if(!empty($taskDetail) && @$taskDetail->project_track_title !=''){  ?>    <span class="mr-5"><?php echo "Track Name : ".@$taskDetail->project_track_title; ?></span> <?php } ?>  <br> 

	<span><?php if(!empty($taskDetail)){ echo "Task Name: ".@$taskDetail->task_title; } ?></span></h5>
	<button type="button" class="close" data-dismiss="modal" aria-label="Close">
		<span aria-hidden="true">&times;</span>
	</button>