<!doctype html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <title>All Documents</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta content="" name="description" />
      <meta content="pwc" name="author" />
      <!-- App favicon -->
      <link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
      <link rel="stylesheet" href="<?=base_url('assets/public/css/theme1.css');?>"/>
      <link rel="stylesheet" href="<?=base_url('assets/public/css/owl.carousel.min.css');?>"/>
      <link rel="stylesheet" href="<?=base_url('assets/public/css/owl.theme.default.min.css');?>"/>
      <link rel="stylesheet" href="<?=base_url('assets/public/css/jquery.fancybox.min.css');?>"/>
       
       <link rel="stylesheet" href="<?=base_url('assets/public/css/eport.css');?>"/>
       <link rel="stylesheet" href="<?=base_url('assets/public/css/report.css');?>"/>

       <link rel="stylesheet" href="<?=base_url('assets/public/css/new-lib/lightbox.min.css');?>"/>
     
      
      <?php $this->load->view('common/dashhead');?>
      <?php $this->load->view('common/dashheader');?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.css"  />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.css"  />
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/public/css/dms-inner.css">


     



      <style type="text/css">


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
							<div class="filtercover">
								<!-- <div class="eventsclas">
									<i class="fa fa-filter" aria-hidden="true"></i><h3>Events</h3>
								</div>
								<div class="eventsfilter">
									<select class="form-select" aria-label="Default select example">
										<option selected>Select Mission</option>
										<option value="1">AMRUT</option>
										<option value="2">SBM</option>
										<option value="3">JSA</option>
									</select>
								</div> -->
							</div>
						</div>
					</div>
				</div>
				<div class="imageViewall">
					<div class="viewallHead">
						<h4>RODs</h4>
					</div>
					<div class="documentsForAllview">
						<div class="listTypedoc">
						<?php
											if (!empty($roddata)) {
												foreach ($roddata as $key => $value) {
													$timestamp = date_create($value['rod_date']);
																				//$timestamp = $($rod_date);
																				$doc=$value['document'];
																				$meeting_id=$value['meeting_id'];	
																				$doc_name_date=date_create($value['meeting_date']);
																				$doc_name_start_time = $value['meeting_start_time'];
																				$doc_name_end_time = $value['meeting_end_time'];			
																				if(($meeting_id==0) OR ($meeting_id==NULL)){
																					$display_name= date_format($doc_name_date,"d-m-Y");
																				}
																				else{
																					$dt=date_format($doc_name_date,"d-m-Y");
																					$display_name=$dt.'_'.$doc_name_start_time.'_'.$doc_name_end_time;
																					//$display_name='1';
																				}
												//  $docs = ($value!='') ? explode(',', $value ) : [];
												// 	foreach($docs as $docKey =>$doc){
												// 					if($doc==""){
												// 					continue;
												// 					}
									        ?>
											
							<div class="coverBoth" style="display: flex;">
	                           <div class="headingOfPdf">
	                               <h3>
								   <a title="<?php echo $doc; ?>"  href="<?= base_url('uploads/rod/') . trim($doc); ?>" target="_blank"><?php echo $doc;  ?></a>
									</h3>
	                           </div>
	                           
								<div class="ImageOfPdf">
									<img src="http://demopmis.in/g20/assets/public/images/pdficon.png">
								</div>
																			
                        	</div>
                        	<!-- <div class="coverBoth" style="display: flex;">
	                           <div class="headingOfPdf">
	                               <h3><a href="" tabindex="0">PF Nomination Form Template.pdf</a></h3>
	                           </div>
	                           <div class="ImageOfPdf">
	                             <img src="<?=base_url('assets/public/images/dms/excel.png');?>">
	                          </div>
                        	</div> -->
                        	<?php
													//}
												}
											}		
							?>
						</div>
					</div>
				</div>
				
            </div>
        </div>
      			
      <?php $this->load->view('common/dashfooter');?>
	  <?php $this->load->view('common/dashfoot');?>
	  <script src="<?=base_url('assets/public/js/report.js');?>"></script> 
	   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>



<script type="text/javascript">
	$('.listTypedoc').slick({
		rows: 3,
		dots: false,
		arrows: true,
		infinite: true,
		speed: 300,
		slidesToShow: 4,
		slidesToScroll: 1,
		cssEase: 'linear'
});

</script>

 

	  </body>
</html>