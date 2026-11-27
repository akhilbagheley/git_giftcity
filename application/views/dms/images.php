<!doctype html>
<html lang="en">
	<head>
		<meta charset="utf-8" />
		<title>All Images</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta content="" name="description" />
		<meta content="pwc" name="author" />
		<!-- App favicon -->
		<link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
		<link rel="stylesheet" href="<?=base_url('assets/public/css/theme1.css');?>"/>
		<link rel="stylesheet" href="<?=base_url('assets/public/css/owl.carousel.min.css');?>"/>
		<link rel="stylesheet" href="<?=base_url('assets/public/css/owl.theme.default.min.css');?>"/>
		<link rel="stylesheet" href="<?=base_url('assets/public/css/jquery.fancybox.min.css');?>"/>
		
		<link rel="stylesheet" href="<?=base_url('assets/public/css/dashboardreport.css');?>"/>
		<link rel="stylesheet" href="<?=base_url('assets/public/css/dashboard-report.css');?>"/>
		
		<link rel="stylesheet" href="<?=base_url('assets/public/css/new-lib/lightbox.min.css');?>"/>
		
		
		<?php $this->load->view('common/dashhead');?>
		<?php $this->load->view('common/dashheader');?>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.css"  />
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.css"  />
		<link rel="stylesheet" href="<?php echo base_url(); ?>assets/public/css/dms-inner.css">
		<style>
			body[data-layout=horizontal] .page-content {
			margin-top: 51px !important;
			padding: calc(42px + 25px) calc(23px / 2) 60px calc(0px / 1) !important;
			}
			.slick-prev:before {
			content: '←';
			color: var(--secondry-color);
			}
			.slick-next:before {
			content: '→';
			color: var(--secondry-color);
			}
		</style>
	</head>
	<body>
		
		<!-- ============================================================== -->
		<!-- Start right Content here -->
		<!-- ============================================================== -->
		<div class="main-content">
			
			
			<div class="page-content">
				
				<div class="container-fluid" style="max-width: 100% !important">
					<div class="filter-sec">
						<div class="row">
							<div class="col-lg-6">
								
							</div>
							<div class="col-lg-6">
								<!-- <div class="filtercover">
									<div class="eventsclas">
									<i class="fa fa-filter" aria-hidden="true"></i><h3>Events</h3>
									</div>
									<div class="eventsfilter">
									<select class="form-select" aria-label="Default select example">
									<option selected>Select Mission</option>
									<option value="1">AMRUT</option>
									<option value="2">SBM</option>
									<option value="3">JSA</option>
									</select>
									</div>
								</div> -->
							</div>
						</div>
					</div>
					<div class="imageViewall">
						<div class="viewallHead">
							<h4>Image Gallery</h4>
						</div>
						<div class="viewAllImages">
							<?php
								if(!empty($imgArr))
								{
									$i=0;
									foreach($imgArr as $imgVal)
									{
										$imgData[$i] = $imgVal;
										//$img_src=$imgData[$i]->img_path = base_url(ACTIVITY_IMAGE."/".$imgVal->image);
										$project_id = $imgData[$i]->project_id = $imgVal->project_id;
										$img_upl=$imgData[$i]->uploaded = $imgVal->created_on;
										if($project_id!='')
										{
											$img_src=$imgData[$i]->img_path = base_url(ACTIVITY_IMAGE."/".$imgVal->image);
										}
										else if($project_id==NULL)
										{
											$img_src=$imgData[$i]->img_path  = base_url('uploads/dms/'.$imgVal->image);
										}	
									?>
									<a href="<?=$imgData[$i]->img_path;?>" data-lightbox="imagegal">
										<img src="<?=$imgData[$i]->img_path;?>">
									</a>
									<?php
										$i++;
									}
								}
							?>
							<!--         		    
								<a href="<?=base_url('assets/public/images/dms/cv-img6.jpg');?>" data-lightbox="imagegal">
								<img src="<?=base_url('assets/public/images/dms/cv-img6.jpg');?>">
							</a> -->
						</div>
					</div>
					
				</div>
			</div>
			
			<?php $this->load->view('common/dashfooter');?>
			<?php $this->load->view('common/dashfoot');?>
			<script src="<?=base_url('assets/public/js/dashboard-report.js');?>"></script> 
			<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
			<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
			
			
			
			<script type="text/javascript">
				$('.viewAllImages').slick({
					rows: 1,
					dots: false,
					arrows: true,
					infinite: true,
					speed: 300,
					autoplay: true,
					slidesToShow: 6,
					slidesToScroll: 1,
					cssEase: 'linear'
				});
				
			</script>
			
			
			
		</body>
	</html>							