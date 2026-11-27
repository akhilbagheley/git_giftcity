<?php if (!empty($activities_images)) { ?>
	<div class="activeImageSlide card-box mt-0 border-0">
		<div class="card-box-header">
			<h4 class="text-uppercase">Project Related Photos</h4>
		</div>
		<div class="card-box-content">
			<div class="owl-carousel">
				<?php $i = 1;
				foreach ($activities_images as $key => $activity) { ?>

					<div class="item">
						<?php
						$activityImage = isset($activity['image']) ? base_url(ACTIVITY_IMAGE . "/" . $activity['image']) : '';
						$activityTitle = $activity['activity_title'] ?? '';
						$projectTitle = $activity['project_title'] ?? '';
						$taskTitle = $activity['all_parent_tasks_title'] ?? '';
						$activityProgress = $activity['dataStatus']['activity_progress'] ?? '0';
						$delayedByLabel = $activity['dataStatus']['delayedByLabel'] ?? '';
						$taskDelayedBy = $activity['dataStatus']['taskDelayedBy'] ?? '';
						$expectedEndDateLabel = $activity['dataStatus']['expectedEndDateLabel'] ?? '';
						$expectedEndDate = $activity['dataStatus']['expectedEndDate'] ?? '';
						$createdOn = isset($activity['created_on']) ? date('M j, Y', strtotime($activity['created_on'])) : 'N/A';
						?>

						<a href="<?= $activityImage ?>" data-fancybox="images" data-content="<?= $activityTitle ?>" class="fancybox" data-caption="
					<?= $all_activity_image ? 'Project: ' . $projectTitle . '<br>' : '' ?>
					<?= 'Task: ' . $taskTitle ?><br>
					<?= 'Activity: ' . $activityTitle ?><br>
					<?= 'Activity progress: ' . $activityProgress . '%' ?><br>
					<?= $delayedByLabel . ' ' . $taskDelayedBy . ' ' ?>
					<?= $expectedEndDateLabel . $expectedEndDate ?><br>
					<?= 'Uploaded on: ' . $createdOn ?>">
							<img src="<?= $activityImage ?>" alt="">
						</a>
					</div>


				<?php if ($i > 20) {
						break;
					}
					$i++;
				} ?>


				<?php
				if (!empty($aqi_images)) {

					$q = 1;
					foreach ($aqi_images as $key => $aqi) {
						if ($aqi['wk0_img'] != '') { ?>
							<div class="item">
								<a href="<?= base_url("uploads/aqi_images/" . $aqi['wk0_img']) ?>" data-fancybox="images" data-content="<?php if (!$all_activity_image) {
																																			echo 'Air Quality Index';
																																		} else {
																																			echo $aqi['project_title'];
																																		} ?>"
									class="fancybox" data-caption="<?php if ($all_activity_image) echo "Project : " . $aqi['project_title'] . "<br>"; ?><?= 'Title : Air Quality Index' ?><br><?= 'Uploaded on : ' . date('M j,Y', strtotime($aqi['updated_on'])) ?>">
									<img src="<?= base_url("uploads/aqi_images/" . $aqi['wk0_img']) ?>" alt="">
								</a>
							</div>
				<?php }
						if ($q > 10) {
							break;
						}
						$q++;
					}
				} ?>



				<?php if ($all_activity_image) {
					$project_id = 0;
				} else {

					$project_id = $activities_images[0]['project_id'];
				}

				?>


			</div>
			<?php if (!empty($activities_images) && count($activities_images) > 5) {  ?>
				<div class="col-xl-12 text-right">
					<a href="<?= base_url('dashboard/activitygallery/' . encrypt($project_id)); ?>" class="btn btn-primary">View All</a>

				</div>
			<?php } ?>
		</div>
	</div>
<?php } else { ?>

	<div class="aactiveImageSlide card-box mt-0 border-0">
		<div class="card-box-header">
			<h4 class="text-uppercase">Project Related Photos</h4>
		</div>
		<div class="noavailableImg card-box-content">
			<img src="<?= base_url('assets/images/not_foud_incon.png'); ?>" width="130px">
			<div>No Image available</div>
		</div>

	</div>
<?php } ?>