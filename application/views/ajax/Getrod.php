<div class="accordion md-accordion" id="accordionEx" role="tablist" aria-multiselectable="true">
	<?php if (!empty($rod)) { ?>
		<div class="card">
			<?php
			$years = [];
			foreach ($rod as $result) {
				$years[] = date('Y', strtotime($result->rod_date));
			}

			$sorted_year = array();
			$unique_year = [];
			foreach ($years as $key => $row) {
				$sorted_year[$key] = $row;
			}
			array_multisort($sorted_year, SORT_DESC, $years);
			$unique_year = array_unique($sorted_year);

			foreach ($unique_year as $key => $value) {

				
			?>
				
				<div class="card-header" role="tab" id="headingOne<?= $key ?>" onclick="collapseFunction(<?= ($value) ? $value : ''; ?>,<?= $key ?>)">
					<a data-toggle="collapse" data-parent="#accordionEx" href="#collapseOne<?= $key ?>" aria-expanded="<?= ($key == 0) ? 'true' : 'false' ?>" aria-controls="collapseOne<?= $key ?>">
						<h5 class="mb-0">
							<?= ($value) ? $value : ''; ?><i class="fas fa-arrow-down rotate-icon"></i>
						</h5>
					</a>
				</div>

				<div id="collapseOne<?= $key ?>" class="collapse <?= ($key == 0) ? 'show' : '' ?>" role="tabpanel" aria-labelledby="headingOne<?= $key ?>" data-parent="#accordionEx">
					

					</div>
			<?php } ?>
		<?php } ?>