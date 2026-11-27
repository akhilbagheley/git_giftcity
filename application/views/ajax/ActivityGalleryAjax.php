	<div class="col-12">							
							<div class="card">
								<div class="card-body">

									<div class="row">	

										<?php $i = 1; foreach ($activities_images as $key => $activity) { ?>

										<div class=" col-lg-3 mb-4 item">
									      	<a style="background: url('<?=base_url(ACTIVITY_IMAGE."/".$activity['image'])?>'); background-size: cover;" href="<?=base_url(ACTIVITY_IMAGE."/".$activity['image'])?>"  data-lightbox="gallery"  data-title="<?=$activity['activity_title']?>"  >
								      		</a>
								    	</div>

								    		<?php $i++; } ?>
								    

									</div>	

									<?php if($activity_total_count >= $i){ ?>

							
									<div class="row">
										<div class="col-md-12 text-center">
										
										<button id="view_more_activity" role='button' class="btn btn-primary text-center">View More</button>
											
										</div>
										

									</div>		

										<?php	} ?>					
								</div>
							</div>
						</div>