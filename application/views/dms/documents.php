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
		body[data-layout=horizontal] .page-content {
			margin-top: 0px !important;
			padding-top: 0px!important;
		}
      </style>
	  </head>
	  <body>
	  
      <!-- ============================================================== -->
      <!-- Start right Content here -->
      <!-- ============================================================== -->
	  <div class="main-content">
	  
	  
         <div class="page-content">
         	
            <div class="container-fluid mt-1" style="max-width: 100% !important">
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
				<div class="page-title-box d-flex float-right">
                   <div class="page-title-right mr-4 pr-2">
						<ol class="breadcrumb m-0">
							<li class="breadcrumb-item"><a href="http://135.181.21.33/DMS/dms">DMS</a></li>
							<li class="breadcrumb-item active">Back</li>
						</ol>
					</div>
				</div>
				<div class="imageViewall">
					<div class="viewallHead">
						<h4>Documents</h4>
					</div>
					<div class="documentsForAllview">
						<div class="listTypedoc">
						<?php
							if(!empty($docArr))
							{
								$i=0;
								foreach($docArr as $docVal)
									{ 
										$docData[$i] = $docVal;
										$doc_name=$docData[$i]->project_document = $docVal->project_document;
										$doc_upl=$docData[$i]->created_on = $docVal->created_on;
										$project_doc=$docData[$i]->tbl_project = $docVal->tbl_project;
										$observation_history_doc=$docData[$i]->tbl_observation_history = $docVal->tbl_observation_history;
										$meeting_doc=$docData[$i]->tbl_meeting_documents = $docVal->tbl_meeting_documents;
										$upload_doc=$docData[$i]->tbl_images = $docVal->tbl_images;
						?>
							<div class="coverBoth" style="display: flex;">
	                           <div class="headingOfPdf">
	                               <h3>
								   <?php if(($project_doc!='') AND ($observation_history_doc == NULL) AND ($meeting_doc == NULL) AND ($upload_doc == NULL)){
											$path= base_url('uploads/project_document/'); 
										}
										elseif(($project_doc == NULL) AND ($observation_history_doc !='') AND ($meeting_doc == NULL) AND ($upload_doc == NULL)){
											$path= base_url('uploads/observation_document/');
										}
										elseif(($project_doc == NULL) AND ($observation_history_doc == NULL) AND ($meeting_doc!='') AND ($upload_doc == NULL)){
											$path= base_url('uploads/meeting_file/'); 
										}
										elseif(($project_doc == NULL) AND ($observation_history_doc == NULL) AND ($meeting_doc == NULL) AND ($upload_doc!='')){
											$path= base_url('uploads/dms/'); 
										}
									?><a href="<?= $path.$doc_name; ?>" target="_blank"><?php echo $doc_name;  ?></a>
									</h3>
	                           </div>
	                           <?php
																				$file_extension = explode('.', $doc_name);
																				$file_extension = end($file_extension);
																				if ($file_extension == 'pdf') {
																			?>
																	        <div class="ImageOfPdf">
																	          <img src="../assets/public/images/pdfImg.png">
																	        </div>
																			<?php }
																				elseif ($file_extension == 'docx') { 
																			?>
																			<div class="ImageOfPdf">
																	          <img src="<?=base_url('../assets/public/images/pdfImg.png'); ?>">
																	        </div>
																			<?php }
																				elseif ($file_extension == 'ppt' || $file_extension == 'pptm' || $file_extension == 'pptx') {
																			?>
																			<div class="ImageOfPdf">
																	          <img src="<?=base_url('../assets/public/images/pdfImg.png');?>">
																	        </div>
																			<?php }
																				elseif ($file_extension == 'jpeg' || $file_extension == 'jpg' || $file_extension == 'JPEG' || $file_extension == 'JPG' || $file_extension == 'jfif') {
																			?>
																			<div class="ImageOfPdf">
																				<img src="<?=base_url('../assets/public/images/pdfImg.png');?>">
																			</div>
																			<?php }
																				elseif ( $file_extension == 'png') {
																			?>
																			<div class="ImageOfPdf">
																				<img src="<?=base_url('../assets/public/images/pdfImg.png');?>">
																			</div>
																			<?php }
																				elseif ( $file_extension == 'xlsx' || $file_extension == 'xls') {
																			?>
																			<div class="ImageOfPdf">
																				<img src="<?=base_url('../assets/public/images/pdfImg.png');?>">
																			</div>
																			<?php 
																				}
																			?>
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
																	$i++;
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