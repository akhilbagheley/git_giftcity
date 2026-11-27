<div class="modal-header">
	<h4 class="modal-title">View Document</h4>
	<button type="button" class="close" data-dismiss="modal" aria-label="Close">
		<span aria-hidden="true">&times;</span>
	</button>
</div>
<div class="modal-body tpiedit-body">
	<div class="popupsame table-responsive table-grid-view mobile-table-view custom_scrollbar">
		<table class="table table-bordered">
			<thead class="header-dark">
				<tr>
					<th>S.No</th>
					<th>Observation</th>
					<th>Document uploaded by Third party Inspector</th>
					<th>Document uploaded by Assigned Agency</th>
				</tr>
			</thead>
			<tbody>
				<?php if (!empty($docs)) {
					$i = 0;
					foreach ($docs as $dataVal) {
						$i++; ?>
						<tr>
							<td data-title="S.No"><?php echo $i; ?></td>
							<td data-title="Observation">
								<div class="obserModal tpi-observation-data">
									<span class="tpi-observation-text">TPI Observation <?php echo $i; ?></span>
									<div class="toolTip">
										<span><?php echo $dataVal['description']; ?></span>
									</div>
								</div>
							</td>

							<td data-title="Document uploaded by Third party Inspector">
								<div class="viewdatadoc act-toolbar-tbl">
									<?php if (!empty($dataVal['observationDocObj'])) {
										foreach ($dataVal['observationDocObj'] as $parentDocVal) {
											$filename = $parentDocVal->doc_name;
											$arr = explode('/', $filename);
											$actual_file_name = end($arr);
											$icon = '';
											if ($filename) {
												$ext = pathinfo($filename, PATHINFO_EXTENSION);
												$extColor = 'green';
												if ($ext == 'pdf') {
													$icon = '<i class="fa fa-file-pdf-o" aria-hidden="true"></i>';
												} elseif ($ext == 'docx') {
													$icon = '<i class="fa fa-file-word-o" aria-hidden="true"></i>';
													$extColor = 'blue';
												} else {
													$icon = '<i class="fa fa-file-image-o" aria-hidden="true"></i>';
												}
											}
									?>
											<a class="icon-bt" href="<?php echo base_url($parentDocVal->doc_name); ?>" title="<?php echo $actual_file_name; ?>" style="color: <?php echo $extColor; ?>" class="downTpi1" download target="_blank"><?php echo $icon; ?></a>

									<?php }
									} else {
										echo '--';
									} ?>
								</div>
							</td>
							<td data-title="Document uploaded by Assigned Agency">
								<div class="viewdatadoc act-toolbar-tbl">
									<?php if (!empty($dataVal['childObservationDocObj'])) {
										foreach ($dataVal['childObservationDocObj'] as $parentDocVal) {
											$filename = $parentDocVal->doc_name;
											$arr = explode('/', $filename);
											$actual_file_name = end($arr);
											$icon = '';
											if ($filename) {
												$ext = pathinfo($filename, PATHINFO_EXTENSION);
												$extColor = 'green';
												if ($ext == 'pdf') {
													$icon = '<i class="fa fa-file-pdf-o" aria-hidden="true"></i>';
												} elseif ($ext == 'docx') {
													$icon = '<i class="fa fa-file-word-o" aria-hidden="true"></i>';
													$extColor = 'blue';
												} else {
													$icon = '<i class="fa fa-file-image-o" aria-hidden="true"></i>';
												}
											}
									?>
											<a  class="icon-bt" href="<?php echo base_url('uploads/tpi_doc/' . $parentDocVal->doc_name); ?>" title="<?php echo $actual_file_name; ?>" style="color: <?php echo $extColor; ?>" class="downTpi1" download target="_blank"><?php echo $icon; ?></a>
									<?php }
									} else {
										echo '--';
									} ?>
								</div>
							</td>
						</tr>
					<?php }
				} else { ?>
					<tr>
						<td colspan="4">Data not found.</td>
					</tr>
				<?php } ?>
			</tbody>

		</table>
	</div>
</div>