<!doctype html>
<html lang="en">
	<head>
		<meta charset="utf-8" />
		<title>Dashboard</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta content="" name="description" />
		<meta content="pwc" name="author" />
		<!-- App favicon -->
		<link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
		<link rel="stylesheet" href="<?=base_url('assets/public/css/theme1.css');?>"/>
		<link rel="stylesheet" href="<?=base_url('assets/public/css/owl.carousel.min.css');?>"/>
		<link href="<?=base_url('assets/public/css/fund_module.css');?>" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="<?=base_url('assets/public/css/owl.theme.default.min.css');?>"/>
		<link rel="stylesheet" href="<?=base_url('assets/public/css/jquery.fancybox.min.css');?>"/>
		<link rel="stylesheet" type="text/css" href="https://jeremyfagis.github.io/dropify/dist/css/dropify.min.css">
		<?php $this->load->view('common/dashhead');?>
		<?php $this->load->view('common/dashheader');?>
		<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.min.css">
		<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick-theme.min.css">
		<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.min.css"> <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick-theme.min.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		<link href="http://demopmis.in/g20/assets/public/css/select2.min.css" rel="stylesheet" />
		<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
		<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
		<link rel="stylesheet" href="<?php echo base_url(); ?>assets/public/css/dfms.css">
		<link rel="stylesheet" href="<?php echo base_url(); ?>assets/public/css/datamgt.css">
	
		<style>
			h5{
				color: black !important;
			}
			.SecondRowofRightDms .dropify-wrapper .dropify-clear {top: 5px;left: 0px;right: 0px;padding: 0px;font-size: 10px;width: 77%;margin: 0 auto;text-transform: none;}
			.SecondRowofRightDms .dropify-wrapper .dropify-preview {
    padding: 0px;
}
		</style>
		
	</head>
	<body>
		
		<!-- ============================================================== -->
		<!-- Start right Content here -->
		<!-- ============================================================== -->
		<div class="main-content">
			<div class="page-content" style="padding-left:0px;">
				<div class="container-fluid" style="max-width: 100% !important" >
					<section class="dataMgtSys">
						<div class="container">
							<div class="dataHeadingMain text-center">
								<h3>Document Managements System</h3>
							</div>
							<div class="row" style="justify-content: space-between;">
								<div class="rightDms mt-3">
									<section class="firstrow">
										<div class="SecondRowofRightDms">
											<div class="row" style="width: 1200px;">
												<div class="col-lg-5 typeFlex card" style="position: relative;left: -10px;">
													<div class="card-header uploadDocHeading">
														<h2 class="UploadHeading">UPLOAD DOCUMENT</h2>
													</div>
													<form method="POST" action="" id="image_form" enctype="multipart/form-data" name="image_form">
													<?php 
														if($this->session->flashdata('myMsj'))
														{
														$message = $this->session->flashdata('myMsj');
													?>  <div class="<?php echo $message['class']?>"> <?php echo $message['message']; ?> </div>
													<?php
														} 
													?>
														
														<div class="card-body w-100 p-0">
															<div class="form-group row mt-2">
																<label for="colFormLabel" class="col-sm-4 col-form-label" style="font-size: 12px;">Document Title</label>
																<div class="col-sm-8">
																	<input type="text" name="document_title" class="form-control" id="doc_title" style="
																	background-image: linear-gradient(0deg,#bfbfbf 2px,rgba(0, 150, 136, 0) 0),linear-gradient(0deg,#aba9a9 1px,transparent 0) !important;font-size: 12px;" placeholder="Document Ttitle">
																</div>
															</div>
															<div class="form-group row">
																<label for="colFormLabel" class="col-sm-4 col-form-label" style="white-space: nowrap;font-size: 12px;">Document Description</label>
																<div class="col-sm-8">
																	<div class=" input-group">
																		<textarea class="form-control" name="document_description" id="doc_desc" style="
																	background-image: linear-gradient(0deg,#bfbfbf 2px,rgba(0, 150, 136, 0) 0),linear-gradient(0deg,#aba9a9 1px,transparent 0) !important;font-size: 12px;" ></textarea>
																		<span id="error_project_id" class="text-danger"></span>
																	</div>
																</div>
															</div>
															
															<div class="row">
																<div class="col-lg-7">
																	<div class="form-group row" style="margin-bottom: 0px;">
																		<label for="colFormLabel" class="col-sm-5 col-form-label" style="white-space: nowrap;font-size: 12px;">Document Tags</label>
																		<div class="col-sm-7">
																			<div class=" input-group">
																				<select class="js-select2 form-control project_on_meeting" placeholder="PDF Document (.pdf)" name="document_tag[]" id="js-select2" multiple="multiple">
																				
																				<?php
																					if(!empty($tagArr))
																					{
																						$i=0;
																						foreach($tagArr as $tagVal)
																						{
																							$tagData[$i] = $tagVal;
																							$doc_tag=$tagData[$i]->tag = $tagVal->agency_name;
																				?>
																					<option value="<?php echo $doc_tag; ?>"><?php echo $doc_tag; ?></option>      
																				<?php
																							$i++;
																								}
																							}
																				?>
																				</select>
																				<span id="document_tag" class="text-danger"></span>
																			</div>
																		</div>
																	</div>
																</div>
																<div class="col-lg-5">
																	<div class="row col-lg-12" style="padding-right: 0px;justify-content: space-between;">
																		<div class="col-lg-5" style="padding-left: 0px;padding-right: 0px;">
																			<input type="file" id="doc_upl" name="img_name" class="dropify" data-allowed-file-extensions='["pdf", "ppt", "doc", "docx", "xls", "xlsx"]'>
																			<div id="err_doc_upl" style="color:red;"></div>
																		</div>
																		
																		<!-- <div class="col-lg-4">
																			<div class="row" id="scroll_section_images" style="height: auto;overflow: hidden;max-height: 61px;    justify-content: space-between;">
																				<div id="div1" ondrop="drop(event)" ondragover="allowDrop(event)">
																					<ul>
																						<li class="relative" style="position: relative;margin-top: 2px;">
																							<img src="https://amrut.mohua.gov.in/assets/img/no_image.jpg"  width="88" height="31" style="width: 39px;border: 1px solid #556ee6;border-radius: 3px;">
																							<i class="fa fa-times cross_cancel" aria-hidden="true"></i>
																						</li>
																					</ul>
																					
																				</div>
																				<div id="div2" ondrop="drop(event)" ondragover="allowDrop(event)">
																					<i class="fa fa-trash-o" aria-hidden="true"></i>
																					<p class="drapdel">Drag to delete</p>
																				</div>
																			</div>
																			
																		</div> -->
																		<div class="col-lg-6" style="padding: 0px;padding-top: 4px;">

																			<div><button type="button" class="uploadbtn1" id="saveImage" name="saveImage">Upload</button></div>
																		</div>
																	</div>
																</div>
															</div>
															
														</div>
													</form>
												</div>
												<?php 
												if(!empty($imgArr)){
													      
													//print_data($imgArr);
													$sql="SELECT * from tbl_task_activity_image_log WHERE project_id !='' order by task_activity_image_log_id";    
        											$query = $this->db->query($sql);
													 $total_images=count($query->result());
												}

												?>
												<div class="col-lg-7 card">
													<div class="card-header Mainheading blubgcolor imgType">
														<h2 style="font-size: 14px;">IMAGES</h2>
													</div>
													<div class="row">
														<div class="col-lg-3" style="     flex: 0 0 22%;">
															<article class="orb" style="    padding-top: 30px;">
																		<div class="orb_graphic" style="    text-align: left;">
																			<svg style="width: 110px;height: 110px;">
																				<circle class="fill"></circle>
																				<circle class="progress prog1"></circle>
																			</svg>
																			
																			<div class="onb-lebel doc1" style="left: 48%;text-align: center;">
																			<div class="ImageOfPdf Doc" style="    left: 0px;right: unset; text-align: center;">
																				<i class="fa fa-file-image-o" aria-hidden="true"></i>
																			</div>
																			<div class="labelfor2">
																			
																				<div class="orb_value"></div>
																				<div class="orb_value count" style="position: relative;"><?php echo $total_images; ?></div>
																			</div>
																			<div class="orb_label">Images</div>
																			<div class="orb_label">Uploaded</div>
																			</div>
																			
																		</div>
																		
																	</article>
														</div>	
														<div class="col-lg-9">
															<div class="sliderDocumentType">
														<?php
														if(!empty($imgArr))
															{
																$i=0;
																foreach($imgArr as $imgVal)
																{
																	$imgData[$i] = $imgVal;
																	$img_src=$imgData[$i]->img_path = base_url(ACTIVITY_IMAGE."/".$imgVal->image);
																	$img_upl=$imgData[$i]->uploaded = $imgVal->created_on;
														?>
															<div class="InnerslideDocType" OnClick="SelectImage('<?php echo $img_src; ?>','<?php echo $img_upl; ?>');">
																	<img src="<?=$imgData[$i]->img_path;?>">
																	
																	<div class="overlay-ImageInfo">
																		<div class="overlay-ImageInfotext">
																			<p>Uploaded On: <span><?php echo $imgData[$i]->uploaded; ?></span></p>
																			<!-- <p>Size: <span>1233kb</span></p> -->
																		</div>
																	</div>
															</div>
														<?php
																	$i++;
																}
															}
														?>
															
														
														<!-- <div class="InnerslideDocType lightboxed">
															<img src="<?=base_url('assets/public/images/dms/cv-img1.jpg');?>">
						        		 					
															<div class="overlay-ImageInfo">
																<div class="overlay-ImageInfotext">
																	<p>Uploaded On: <span>12.09.2022</span></p>
																	<p>Size: <span>1233kb</span></p>
																</div>
															</div>
														</div>
														<div class="InnerslideDocType">
															<img src="<?=base_url('assets/public/images/dms/cv-img2.jpg');?>">
						        		 					
															<div class="overlay-ImageInfo">
																<div class="overlay-ImageInfotext">
																	<p>Uploaded On: <span>12.09.2022</span></p>
																	<p>Size: <span>1233kb</span></p>
																</div>
															</div>
														</div> -->
														
														
													</div>
														</div>
													</div>
													
													<div class="viewAllFordoctype mt-3" style="margin-right: 0px;"><a href="<?=base_url('DMS/view_all_images');?>">View All</a></div>
												</div>
											</div>
										</div>
									</section>
									
									<section class="secondrow">
										<div class="row sameheightcol" style="width: 1225px;margin-left: -32px; ">
											<div class="col-lg-6">
												<div class="card text-right">
													<div class="imagesDms text-right">
														<div class="card-header Mainheading blubgcolor text-left docType">
															<h2 style="font-size: 14px;">DOCUMENT TYPE</h2>
														</div>
														<div class="docforalll">
															<div class="row col-lg-12">
																<div class="col-lg-3">
																	<article class="orb">
																		<div class="orb_graphic" style="    text-align: left;">
																			<svg style="width: 110px;height: 110px;">
																				<circle class="fill"></circle>
																				<circle class="progress prog2"></circle>
																			</svg>
																			<div class="onb-lebel doc1" style="left: 55%;text-align: center;">
																			<div class="ImageOfPdf Doc" style="    left: 0px;right: unset; text-align: center;">
																				<i class="fa fa-file-text" aria-hidden="true"></i>
																			</div>
																			<div class="labelfor2">
																				<div class="orb_value"></div>
																				<div class="orb_value count" style="position: relative;">
																				<?php if(!empty($docArr)){ echo sizeof($docArr); } else { echo "0"; }?>
																				</div>
																			</div>
																			<div class="orb_label">Documents</div>
																			<div class="orb_label">Uploaded</div>
																			</div>
																		</div>
																	</article>
																</div>
																<div class="col-lg-9">
																	<div class="carousel-doctype row">
																		
																	<?php
																		if(!empty($docArr))
																			{
																				
																				$i=0;
																				foreach($docArr as $docVal)
																				{ 
																					$docData[$i] = $docVal;
																					//$img_src=$imgData[$i]->img_path = base_url(ACTIVITY_IMAGE."/".$imgVal->image);
																					$doc_name=$docData[$i]->project_document = $docVal->project_document;
																					$doc_upl=$docData[$i]->created_on = $docVal->created_on;
																					$project_doc=$docData[$i]->tbl_project = $docVal->tbl_project;
																					$observation_history_doc=$docData[$i]->tbl_observation_history = $docVal->tbl_observation_history;
																					$meeting_doc=$docData[$i]->tbl_meeting_documents = $docVal->tbl_meeting_documents;
																					$upload_doc=$docData[$i]->tbl_images = $docVal->tbl_images;
																					// $file_extension = explode('.', $doc_name);
																				    // $file_extension = end($file_extension);
																					// $doc_extension=$docData[$i]->extension = $file_extension;
																					// echo doc_extension;
																	?>
																	    <div class="col-12 col-sm-6 col-lg-4">
																	      <div class="coverBoth">
																	        <div class="headingOfPdf text-left">
																			<h3>
																				<?php if(($project_doc!='') AND ($observation_history_doc == NULL) AND ($meeting_doc == NULL)){
																						$path= base_url('uploads/project_document/'); 
																					}
																					elseif(($project_doc == NULL) AND ($observation_history_doc !='') AND ($meeting_doc == NULL)){
																						$path= base_url('uploads/observation_document/');
																					}
																					elseif(($project_doc == NULL) AND ($observation_history_doc == NULL) AND ($meeting_doc!='')){
																						$path= base_url('uploads/meeting_file/'); 
																					}
																					elseif(($project_doc == NULL) AND ($observation_history_doc == NULL) AND ($meeting_doc == NULL) AND ($upload_doc!='')){
																						$path= base_url('uploads/dms/'); 
																					}
																				?>
																	            <a href="<?= $path.$doc_name; ?>" target="_blank"><?php echo $doc_name;  ?></a>
																				
																	        </h3>
																	        </div>
																			<?php
																				$file_extension = explode('.', $doc_name);
																				$file_extension = end($file_extension);
																				if ($file_extension == 'pdf') {
																			?>
																	        <div class="ImageOfPdf">
																	          <img src="http://demopmis.in/g20/assets/public/images/pdficon.png">
																	        </div>
																			<?php }
																				elseif ($file_extension == 'docx') { 
																			?>
																			<div class="ImageOfPdf">
																	          <img src="<?=base_url('assets/public/images/dms/word_icon.jfif'); ?>">
																	        </div>
																			<?php }
																				elseif ($file_extension == 'ppt' || $file_extension == 'pptm' || $file_extension == 'pptx') {
																			?>
																			<div class="ImageOfPdf">
																	          <img src="<?=base_url('assets/public/images/dms/ppt_icon.png');?>">
																	        </div>
																			<?php }
																				elseif ($file_extension == 'jpeg' || $file_extension == 'jpg' || $file_extension == 'JPEG' || $file_extension == 'JPG' || $file_extension == 'jfif') {
																			?>
																			<div class="ImageOfPdf">
																				<img src="<?=base_url('assets/public/images/dms/jpeg_icon.jfif');?>">
																			</div>
																			<?php }
																				elseif ( $file_extension == 'png') {
																			?>
																			<div class="ImageOfPdf">
																				<img src="<?=base_url('assets/public/images/dms/png_icon.png');?>">
																			</div>
																			<?php }
																				elseif ( $file_extension == 'xlsx' || $file_extension == 'xls') {
																			?>
																			<div class="ImageOfPdf">
																				<img src="<?=base_url('assets/public/images/dms/excel_icon.jfif');?>">
																			</div>
																			<?php 
																				}
																			?>
																			
																	      </div>
																	    </div>
																		<?php
																	$i++;
																}
															}
														?>
																	    <!-- <div class="col-12 col-sm-6 col-lg-4">
																	      <div class="coverBoth">
																	        <div class="headingOfPdf text-left">
																	          <h3>
																	            <a href="">G-20_Proposal_USA.pdf.pdf</a>
																	          </h3>
																	        </div>
																	        <div class="ImageOfPdf">
																	          <img src="http://demopmis.in/g20/assets/public/images/pdficon.png">
																	        </div>
																	      </div>
																	    </div> -->
																	    
																	    
																	</div>
																</div>
															</div>
															<div class="row" style="    margin-top: 7px;">
																<div class="col-lg-6">
																	<div class="more-website show-more-dfms">Show more</div>
																	<div class="less-website show-less-dfms" style="display: none;">Show less</div>
																</div>
																<div class="col-lg-6">
																	<div class="view-all show-view-more-dfms"><a href="<?=base_url('DMS/view_all_documents');?>">View All</a></div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="col-lg-6">
												<div class="card">
												    <div class="card-header Mainheading blubgcolor videosHead">
												      <h2 style="font-size: 14px;">VIDEOS</h2>
												    </div>
												    <div class="videosAndMaps">
												      <div style="display:flex;">
												        <article class="orb">
												          <div class="orb_graphic" style="    text-align: left;">
												            <svg style="width: 110px;height: 110px;">
												              <circle class="fill"></circle>
												              <circle class="progress prog3"></circle>
												            </svg>
												            <div class="onb-lebel doc1" style="left: 50%;text-align: center;">
												              <div class="ImageOfPdf Doc" style="    left: 0px;right: unset; text-align: center;">
												                <i class="fa fa-video-camera" aria-hidden="true"></i>
												              </div>
												              <div class="labelfor2">
												                <div class="orb_value"></div>
												                <div class="orb_value count" style="position: relative;">
																<?php 
																if(!empty($videoArr)){
																		
																	// $sql="SELECT * from tbl_task_activity_video_log WHERE project_id !='' order by task_activity_video_log_id";    
																	// $query = $this->db->query($sql);
																	// $total_videos=count($query->result());
																	//echo $total_videos;
																	echo sizeof($videoArr);
																}
																else { echo "0";}
																?></div>
												              </div>
												              <div class="orb_label">Videos</div>
												              <div class="orb_label">Uploaded</div>
												            </div>
												          </div>
												        </article>
												        <div class="comic-content row">
														<?php
														if(!empty($videoArr))
															{
																
																$i=0;
																foreach($videoArr as $videoVal)
																{
																	$videoData[$i] = $videoVal;
																	$video_src=$videoData[$i]->video_path = base_url(ACTIVITY_VIDEO."/".$videoVal->video_name);
																	$id = $videoData[$i]->id = $videoVal->task_activity_video_log_id;
																	//$video_upl=$videoData[$i]->uploaded = $videoVal->created_on;
														?>
																
												          <div class="col-12 col-sm-6 col-lg-3">
												            <a href="" class="social-content">
															<video  class="social-photo">
															<source src="<?php echo $video_src;?>" type="video/mp4" id="vdisk<?php echo $id ?>">
															</video>
												            <i class="fa fa-play popup-btn" aria-hidden="true" id="<?php echo $id ?>"></i>
												            </a>
												          </div>
														<?php
																	//echo $video_src;
																	
																	$i++;
																	//die();
																}
															}

														?>
												          
												        </div>
												      </div>
												      <div class="row" style="    margin-top: 7px;">
												        <div class="col-lg-6" style="display:flex;">
												          <div class="more show-more-dfms">Show more</div>
												          <div class="less show-less-dfms">Show less</div>
												        </div>
												        <div class="col-lg-6">
												          <div class="view-all show-view-more-dfms">
												            <a href="<?=base_url('DMS/view_all_videos');?>">View All </a>
												          </div>
												        </div>
												      </div>
												    </div>
												 </div>
											</div>
										</div>
									</section>
									<section class="thirdrow">
										<div class="card" style="width: 1200px;margin-left: -20px;">
											<div class="card-header Mainheading blubgcolor surveysHead">
												<h2 style="font-size: 14px;">RODs</h2>
											</div>
											<div class="surveyformweb row">
											<?php
											if (!empty($roddata)) {
												foreach ($roddata as $key => $value) {
												 $docs = ($value!='') ? explode(',', $value ) : [];
													foreach($docs as $docKey =>$doc){
																	if($doc==""){
																	continue;
																	}
									        ?>
											<?php
														$reqPresentationfileWithExtencion = explode('.', $doc);
														$reqPresentationfileWithExtencion = end($reqPresentationfileWithExtencion);
														if ($reqPresentationfileWithExtencion == 'pdf') {
											?>
												<div class="col-12 col-sm-2 col-lg-2">
													<div class="coverBoth">
													<a title="<?php echo $doc; ?>"  href="<?= base_url('uploads/rod/') . trim($doc); ?>" target="_blank">
													<img src="<?=base_url('assets/public/images/dms/pdf_icon.png');?>"></a>
													</div>
												</div>
											
											<?php
														}
														elseif ($reqPresentationfileWithExtencion == 'docx') 
														{ 
											?>
												<div class="col-12 col-sm-2 col-lg-2">
													<div class="coverBoth">
													<a title="<?php echo $doc; ?>"  href="<?= base_url('uploads/rod/' . $doc . ''); ?>" download>
													<img src="<?=base_url('assets/public/images/dms/word_icon.jfif');?>"></a>
													</div>
												</div>
											<?php  
														} 
														elseif ($reqPresentationfileWithExtencion == 'ppt' || $reqPresentationfileWithExtencion == 'pptm' || $reqPresentationfileWithExtencion == 'pptx')
														{ 
															if ($reqPresentationfileWithExtencion == 'pptm') { 
											?>
												<div class="col-12 col-sm-2 col-lg-2">
													<div class="coverBoth">
													<a title="<?php echo $doc; ?>"  href="<?= base_url('uploads/rod/' . $doc . ''); ?>" download>
													<img src="<?=base_url('assets/public/images/dms/ppt_icon.png');?>"></a>
													</div>
												</div>
											<?php		    } else { ?>
												<div class="col-12 col-sm-2 col-lg-2">
													<div class="coverBoth">
													<a href="javascript:void(0)" title="<?php echo $doc; ?>" onclick="pptModalClick('https://view.officeapps.live.com/op/view.aspx?src=<?= base_url('uploads/rod/') . trim($doc); ?>')">
													<img src="<?=base_url('assets/public/images/dms/ppt_icon.png');?>"></a>
													</div>
												</div>
											<?php 		    }
														} 
													}
												}
											}
											?>
											<!-- <div class="col-12 col-sm-2 col-lg-2">
													<div class="coverBoth">
														<a href="<?=base_url('assets/public/images/dms/cv-img2.jpg');?>">
															<img src="<?=base_url('assets/public/images/dms/cv-img2.jpg');?>">
														</a>
													</div>
												</div>
											</div> -->
											</div>
											<div class="row" style="    margin-top: 7px;padding-bottom: 17px;">
												<div class="col-lg-6" style="display:flex;">
													<div class="more-survey show-more-dfms">Show more</div>
													<div class="less-survey show-less-dfms">Show less</div>
												</div>
												<div class="col-lg-6">
													<div class="view-all show-view-more-dfms"><a href="<?=base_url('DMS/view_all_rods');?>">View All</a></div>
												</div>
											</div>
										</div>
									</section>
								</div>
							</div>
							<!-------  Right Section -------->
						</div>
						<div class="video-popup">
						<div class="popup-bg"></div>
						<div class="popup-content">
							<video class="video1"  controls id="video_pop" >
								 
							</video>
							
						</div>
						</div>
					</section>
				</div>
			</div>
		</div>


		<section class="filterrows">
			<div class="row Btn-Filter">
			<button type="button" class="btn btn-primary btn-lg btn-raised w-25 slide-toggle" id="btn-raised" style="cursor: pointer;width: 370px !important;">Filter</button>
			
			</div>
			<div class="box">
				  <div class="box-inner">
				    <div class="slidebox-filter12p">
				      <div class="">
				        <div class="single_project_report">
				          <div class="row">
				            <ul id="remark-list text-dark bg-light" style="width: 100%;padding-right: 12px;padding-left: 12px;">
				              <div class="input-group new-search-tyoe mt-2">
				                <button id="search-button" type="button" class="btn btn-primary button-search-input">
				                  <i class="fa fa-search" aria-hidden="true"></i>
				                </button>
				                <div class="form-outline form-search-input ">
				                  <input id="search-input" type="search" class="form-control" placeholder="Search" style="font-size: 12px;">
				                </div>
				              </div>
				              <div class="documentType mt-2">
				                <div class="documentTypeHead iconClassBefore1">
				                  <h3>Document Type</h3>
				                </div>
				                <div class="documentTypeSelect">
				                  <select class="form-select" aria-label="Default select example">
				                    <option selected="">Word Document(.doc,.docx)</option>
				                    <option value="1">JPEG File(.jpg)</option>
				                    <option value="2">PDF Document(.pdf)</option>
				                    <option value="3">Excel Sheet(.xlsx)</option>
				                  </select>
				                </div>
				              </div>
				              <div class="documentType mt-2">
				                <div class="documentTypeHead iconClassBefore2  ">
				                  <h3>Uploaded On</h3>
				                </div>
				                <div class="date-section">
				                  <form>
				                    <div class="row justify-content-md-center">
				                      <div class="col" style="padding-right: 0px;">
				                        <div class="form-group text-light">
				                          <div class="input-group ">
				                            <div class="input-group-prepend">
				                              <span class="input-group-text" style="
																			font-size: 12px;
																			">From</span>
				                            </div>
				                            <input type="date" class="form-control" name="from_date" id="pure-date" aria-describedby="date-design-prepend" style="
																		font-size: 11px;
																		">
				                          </div>
				                        </div>
				                      </div>
				                      <div class="col" style="padding-left: 0px;">
				                        <div class="form-group text-light">
				                          <div class="input-group constrained">
				                            <div class="input-group-prepend">
				                              <span class="input-group-text" style="
																			font-size: 12px;
																			">To</span>
				                            </div>
				                            <input type="date" class="form-control ppDate" name="to_date" id="from-date" aria-describedby="date-design-prepend" style="
																		font-size: 11px;
																		">
				                          </div>
				                        </div>
				                      </div>
				                    </div>
				                  </form>
				                </div>
				              </div>
				              <div class="documentType mt-2">
				                <div class="documentTypeHead iconClassBefore3" style="">
				                  <h3>Tags</h3>
				                </div>
				                <div class="documentTypeSelect">
				                  <input id="searchTag" type="search" class="form-control" placeholder="Start Typing...">
				                </div>
				                <div class="selectTagsAll">
				                  <ul class="tags">
				                    <li>
				                      <a href="#" class="tag">Proposal Documents</a>
				                      <i class="fa fa-times" aria-hidden="true"></i>
				                    </li>
				                    <li>
				                      <a href="#" class="tag">G-20</a>
				                      <i class="fa fa-times" aria-hidden="true"></i>
				                    </li>
				                    <li>
				                      <a href="#" class="tag">Recommendation</a>
				                      <i class="fa fa-times" aria-hidden="true"></i>
				                    </li>
				                  </ul>
				                </div>
				              </div>
							  <div><input type="submit" value="search" id="search_result" onclick="searchFunction();"></div>
				          </div>
				        </div>
				      </div>
				      <i class="fa fa-caret-left active slide-toggle" id="closeFilter">
				        <!-- <p style="font-size: 10px;transform: rotate(270deg);top: -29px;position: relative;right: -22px;text-decoration: underline;font-family: sans-serif;font-weight: 400;">Collapse</p> -->
				      </i>
				    </div>
				  </div>
			</div>
		</section>
		<div class="main-popup-slider">
		  <div class="slider-popup">
		    <div class="butn-close-all">
		      <i class="fa fa-times close-item" aria-hidden="true"></i>
		    </div>
		    <!-- <img src="" class="imgpopup" /> -->
		    <div class="slider-section">
			<?php
					if(!empty($imgArr))
					{
						$i=0;
						foreach($imgArr as $imgVal)
						{
							$imgData[$i] = $imgVal;
							$img_src=$imgData[$i]->img_path = base_url(ACTIVITY_IMAGE."/".$imgVal->image);
							$img_upl=$imgData[$i]->uploaded = $imgVal->created_on;
			?>
						<div class="InnerslideDocTypes lightboxed">
							<a href="<?=$img_src;?>" data-lightbox="roadtrip">
							<img src="<?=$img_src;?>" height="50px" width="70px">
							</a>
							<div class="overlayInfo">
							<div class="overlayInfotext">
							<p>Uploaded On: <span><?=$img_upl;?></span></p>
							<!-- <p>Size: <span>1233kb</span> --></p>
							</div>
							</div>
						</div>
			<?php
					$i++;
						}
					}
			?>
		      
		    </div>
		  </div>
		</div>




<?php $this->load->view('common/dashfooter');?>
<?php $this->load->view('common/dashfoot');?>
<script src="<?=base_url('assets/public/js/dfms.js');?>"></script> 

<script type="text/javascript" src="https://jeremyfagis.github.io/dropify/dist/js/dropify.min.js"></script>

<script src="http://demopmis.in/g20/assets/public/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.min.js"></script>
<script src="<?=base_url('assets/public/js/dashboard-report.js');?>"></script> 
 <script src="<?=base_url('assets/public/js/new-lib/lightboxed.js');?>"></script> 
 

<script type="text/javascript">

	$(document).ready(function(){
		
		$('.dropify').dropify();
	});
	
	

		/* jQuery('.sliderDocumentType .InnerslideDocType').click(function () {
			jQuery('.main-popup-slider').addClass('inactive');
			let storeImg = jQuery(this).children('a').attr('href');
			jQuery('.slider-section .InnerslideDocTypes.slick-active img').attr('src', storeImg);
		});
		jQuery('.main-popup-slider .butn-close-all i.fa').click(function () {
			jQuery('.main-popup-slider').removeClass('inactive');
		}); */


		$('.slider-section').slick({
					slidesToShow: 1,
					slidesToScroll: 1,
					autoplay: false,
					centerMode: false,
					autoplaySpeed: 2000,

			});
</script>
<script type="text/javascript">
$(document).on("click", "#play", function(){
//    var videoURL = $("#vdisk").attr("src");
//    alert(videoURL);
//    var source = $("<source>");
//    source.attr("src", videoURL);
//    source.attr("type", "video/mp4");
//    //video.append(source);
//    //video.get(0).play()
//    //$(this).attr("src")
//    $('#video1').append(source);
//    //$("video").append(source);
//    $('#video1').get(0).play()
});
</script>

<script type="text/javascript">




$(document).on("click", "#saveImage", function(){
        
        var is_form_valid=true;
		var formData=new FormData($('#image_form')[0]);
		
		var doc_title = $('#doc_title').val();
		var doc_desc = $('#doc_desc').val();
		var doc_upl = $('#doc_upl').val();
		//var document_tag = document.getElementsByName('document_tag[]');
		if(doc_title=="")
		{
			$('#doc_title').addClass('is-invalid').focus();
			document.getElementById("doc_title").placeholder = "Please Enter Title";
		    is_form_valid = false;
            return false;
        }else{
            $('#doc_title').removeClass('is-invalid');
            
        }
		if(doc_desc=="")
		{
			$('#doc_desc').addClass('is-invalid').focus();
			document.getElementById("doc_desc").placeholder = "Please Enter Description";
		    is_form_valid = false;
            return false;
        }else{
            $('#doc_desc').removeClass('is-invalid');
            
        }
		if(formData.getAll("document_tag[]").length < 1)
		{
			$('#document_tag').text('Please select atleast 1 Tag'); 
		    is_form_valid = false;
            return false;
        }else{
            $('#document_tag').text(''); 
        }
		if(doc_upl=="")
		{
			$('#err_doc_upl').addClass('is-invalid');
			$('#err_doc_upl').text('Please select a File'); 
		    is_form_valid = false;
            return false;
        }else{
            $('#err_doc_upl').text(''); 
        }
		
		//var formData = $('#image_form').serialize();
        
        //formData.append('invoice_status','1');
        if(is_form_valid)
        {                                                    
            //$("#loader_icon").show();
            //$("#saveFund").hide();
            //return false;
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('DMS/upload'); ?>",
                data: formData,
                mimeType: "multipart/form-data",
                contentType: false,
                cache: false,
                processData: false,
				dataType: 'json',
                success: function (response) {
						if(response.status==1){ 
							swal({
                            title : ""+response.msg+"",
                            html : '',
                            type: 'success'
                        })
						}
                        
                }
			});
			//return false;
        }
        
   });
   
</script>

 <script type="text/javascript">
	
        $(".box").hide();
        $(".slide-toggle").click(function(){
            $(".box").animate({
                width: "toggle"
            });
        });

    
</script>



<script>
function allowDrop(ev) {
  ev.preventDefault();
}

function drag(ev) {
  ev.dataTransfer.setData("text", ev.target.id);
}

function drop(ev) {
  ev.preventDefault();
  var data = ev.dataTransfer.getData("text");
 var el = document.getElementById(data);
  el.parentNode.removeChild(el);
}

function SelectImage(name,uploaded_on)
	{ 
		jQuery('.main-popup-slider').addClass('inactive');
		let storeImg = name;
		let storeDate = uploaded_on;
		jQuery('.slider-section .InnerslideDocTypes.slick-active img').attr('src', storeImg);
	}
	jQuery('.main-popup-slider .butn-close-all i.fa').click(function () {
			jQuery('.main-popup-slider').removeClass('inactive');
		});
</script>




 <script>
// Get the modal
var modal = document.getElementById("myModal");

// Get the image and insert it inside the modal - use its "alt" text as a caption
var img = document.getElementById("myImg");
var modalImg = document.getElementById("img01");
var captionText = document.getElementById("caption");
img.onclick = function(){
  modal.style.display = "block";
  modalImg.src = this.src;
  captionText.innerHTML = this.alt;
}

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks on <span> (x), close the modal
span.onclick = function() { 
  modal.style.display = "none";
}
</script>


<script type="text/javascript">
	$('.carousel-doctype .col-12:lt(6)').show();
    $('.less-website').hide();
    var items =  9;
    var shown =  6;
    $('.more-website').click(function () {
        $('.less-website').show();
        shown = $('.carousel-doctype .col-12:visible').length+4;
        if(shown< items) {
          $('.carousel-doctype .col-12:lt('+shown+')').show(300);
        } else {
          $('.carousel-doctype .col-12:lt('+items+')').show(300);
          $('.more-website').hide();
        }
    });
    $('.less-website').click(function () {
        $('.carousel-doctype .col-12').not(':lt(6)').hide(300);
        $('.more-website').show();
        $('.less-website').hide();
    });
</script>



<script type="text/javascript">
	$('.surveyformweb .col-12:lt(6)').show();
    $('.less-survey').hide();
    var items2 =  12;
    var shown2 =  6;
    $('.more-survey').click(function () {
        $('.less-survey').show();
        shown2 = $('.surveyformweb .col-12:visible').length+6;
        if(shown2 < items2) {
          $('.surveyformweb .col-12:lt('+shown2+')').show(300);
        } else {
          $('.surveyformweb .col-12:lt('+items2+')').show(300);
          $('.more-survey').hide();
        }
    });
    $('.less-survey').click(function () {
        $('.surveyformweb .col-12').not(':lt(6)').hide(300);
        $('.more-survey').show();
        $('.less-survey').hide();
    });
</script>


<script type="text/javascript">
	$( document ).ready(function() {
		var changeCounter = function(){
			document.getElementById('documentCount').innerHTML = Math.floor(Math.random() * 20);
			document.getElementById('videoCount').innerHTML = Math.floor(Math.random() * 20);
		}
		setInterval(() => changeCounter, 5000);
		$('.btn-raised').on('click', function() {
			$('.slidebox-filter, .overlay, .fa-angle-left').addClass('active');
			
		});
		$('#closeFilter').on('click', function() {
			$('.slidebox-filter, .overlay, .fa-angle-left').removeClass('active');
		});


	$('.count').each(function () {
    $(this).prop('Counter',0).animate({
        Counter: $(this).text()
    }, {
        duration: 3000,
        easing: 'linear',
        step: function (now) {
            $(this).text(Math.ceil(now));
        }
    });
});






	});
</script>
<script>
	$("#js-select2").select2({
		closeOnSelect: false,
		placeholder: "Select ",
		allowHtml: true,
		allowClear: true,
		tags: true // создает новые опции на лету
	});
</script>
<script>
	$(document).ready(function() {
		
		var counters = $(".count-doc");
		var countersQuantity = counters.length;
		var counter = [];
		
		for (i = 0; i < countersQuantity; i++) {
			counter[i] = parseInt(counters[i].innerHTML);
		}
		
		var count = function(start, value, id) {
			var localStart = start;
			setInterval(function() {
				if (localStart < value) {
					localStart++;
					counters[id].innerHTML = localStart;
				}
			}, 40);
		}
		
		for (j = 0; j < countersQuantity; j++) {
			count(0, counter[j], j);
		}
	});
</script>


<script>
	$(document).ready(function()
	{
		myFunctiononload();
		$('.item.activecalendardate1').trigger('click');
		
	});
</script>
<script>
	// Calender script end
	var global_arr = '';
	var month = new Array();
	month[0] = "Jan";
	month[1] = "Feb";
	month[2] = "Mar";
	month[3] = "Apr";
	month[4] = "May";
	month[5] = "Jun";
	month[6] = "Jul";
	month[7] = "Aug";
	month[8] = "Sep";
	month[9] = "Oct";
	month[10] = "Nov";
	month[11] = "Dec";
	
	
	var abc = new Date().getFullYear();
	var d = new Date();
	var sdf = d;
	var kkk = month[d.getMonth()];
	var x = month[d.getMonth() + 1];
	var n = d.getMonth();
	
	function myFunctiononload()
	{
		var today1 = new Date();
		var llll = today1.getDate();
		todayfomatted = today1.getFullYear() + " " + today1.getMonth() + " " + today1.getDate();
		jQuery("#dateRange").empty();
		
		
		
		var lastday = function(y, m)
		{
			return new Date(y, m + 1, 0).getDate();
		}
		var count1 = lastday(abc, n);
		
		i = 1;
		for (i; i <= count1; i++)
		{
			var getDaysInweek = function(year, month, i)
			{
				return new Date(year, month, i).getDate();
			};
			
			var ndf = new Date(abc, n, i);
			daysformatted = ndf.getFullYear() + " " + ndf.getMonth() + " " + ndf.getDate();
			//alert(daysformatted);
			var bbb = ndf.toString();
			
			var cdf = bbb.split(month[n])[0];
			
			var classname = '';
			if (global_arr[i - 1] == 1)
			{
				classname = 'active-meeting';
			}
			else
			{
				classname = '';
			}
			
			
			if (todayfomatted == daysformatted)
			{
				jQuery("#dateRange").append('<div class="item activecalendardate1"><a href="javascript:void(0)"><div class="date_data ' + classname + '"><input type="radio" name="rGroup" value="1" /><span class="week">' + cdf + '</span><span class="day">' + i + '</span> <span class="availableseat"></span></div></a></div>');
			}
			else
			{
				jQuery("#dateRange").append('<div class="item"><a href="javascript:void(0)"><div class="date_data ' + classname + '"><input type="radio" name="rGroup" value="1" /><span class="week">' + cdf + '</span><span class="day">' + i + '</span> <span class="availableseat"></span></div></a></div>');
			}
			
			jQuery("#monthname").html(month[n]);
			jQuery("#yearname").html(abc);
			
		}
		var rrr = jQuery("#dateRange .item:nth-child(1)").find(".week").text();
		qqq = rrr.toLowerCase();
		jQuery("#dateRange .item:nth-child(1)").addClass(qqq);
		
		
	}
	
    // myFunctiononload();
	
	function myFunction()
	{
		var today1 = new Date();
		var llll = today1.getDate();
		
		jQuery("#dateRange").empty();
		var lastday = function(y, m)
		{
			return new Date(y, m + 1, 0).getDate();
		}
		var count1 = lastday(abc, n);
		
		i = 1;
		for (i; i <= count1; i++)
		{
			var getDaysInweek = function(year, month, i)
			{
				return new Date(year, month, i).getDate();
			};
			
			var ndf = new Date(abc, n, i);
			var bbb = ndf.toString();
			
			var cdf = bbb.split(month[n])[0];
			
			
			var lrt = [];
			var gyu = $('.meeting_schedules_hidden').text();
			lrt = gyu.split(',');
			
			
			
			jQuery("#dateRange").append('<div class="item"><a href="javascript:void(0)"><div class="date_data"><input type="radio" name="rGroup" value="1" /><span class="week">' + cdf + '</span><span class="day">' + i + '</span> <span class="availableseat">' + lrt[i - 1] + '/<span class="total_slot">' + brt[i - 1] + '</span></span></div></a></div>');
			jQuery("#monthname").html(month[n]);
			jQuery("#yearname").html(abc);
			
		}
		var rrr = jQuery("#dateRange .item:nth-child(1)").find(".week").text();
		qqq = rrr.toLowerCase();
		jQuery("#dateRange .item:nth-child(1)").addClass(qqq);
		
		$('.date_data').each(function()
		{
			$(this).removeClass("fullfilled,fullavailable,fewavailable");
			var mgh = $(this).find('.availableseat').text();
			var mmm = mgh.split('/')[0];
			var rrr = mgh.split('/')[1];
			mmm = Number(mmm);
			rrr = Number(rrr);
			
			if (mmm == rrr)
			{
				$(this).addClass("fullfilled");
			}
			if (mmm < rrr)
			{
				$(this).addClass("fewavailable");
			}
			if (mmm == 0)
			{
				$(this).removeClass('fewavailable').addClass("fullavailable")
			};
			if (mmm == 0 & rrr == 0)
			{
				$(this).removeClass('fullfilled fullavailable').addClass('disabledate');
			};
		});
		
		
	}
	
	// Get upcoming meeting schedules via ajax 
	jQuery("#nextmonth").on("click", function()
	{
		
		var today1 = new Date();
		var llll = today1.getDate();
		todayfomatted = today1.getFullYear() + " " + today1.getMonth() + " " + today1.getDate();
		
		// Clear active date meetings list
		$("#schedule-list-container").html('');
		
		
		var month = new Array();
		month[0] = "Jan";
		month[1] = "Feb";
		month[2] = "Mar";
		month[3] = "Apr";
		month[4] = "May";
		month[5] = "Jun";
		month[6] = "Jul";
		month[7] = "Aug";
		month[8] = "Sep";
		month[9] = "Oct";
		month[10] = "Nov";
		month[11] = "Dec";
		
		
		var abc = jQuery("#yearname").text();
		var hhh = jQuery("#monthname").text();
		
		function nextmonth(month)
		{
			return month == hhh;
		}
		var d = new Date();
		var n = d.getMonth();
		
		var d = new Date();
		var sdf = d;
		var ttt = month.findIndex(nextmonth);
		var x = month[ttt + 1];
		
		var n = d.getMonth();
		setTimeout(function()
		{
			
			jQuery("#monthname").html(x);
			var n = ttt + 1;
			
			jQuery("#dateRange").empty();
			
			
			
			
			var lastday = function(y, m)
			{
				return new Date(y, m + 1, 0).getDate();
			}
			
			// Get meeting schedules
			$.ajax(
			{
				type: "POST",
				async: false,
				url: '<?=base_url('dashboard/checkMeetingSchedules');?>',
				data:
				{
					month: month,
					year: year
				},
				success: function(res)
				{
					
					var result = JSON.parse(res);
					$('.meeting_schedules_hidden').text(result.test);
					var brt = [];
					var mgh = $('.meeting_schedules_hidden').text();
					brt = mgh.split(',');
					global_arr = brt;
					// populateCalendar(brt);
				}
			});
			
			var count1 = lastday(abc, n);
			
			i = 1;
			for (i; i <= count1; i++)
			{
				
				var getDaysInweek = function(year, month, i)
				{
					return new Date(year, month, i).getDate();
				};
				
				var ndf = new Date(abc, n, i);
				daysformatted = ndf.getFullYear() + " " + ndf.getMonth() + " " + ndf.getDate();
				
				var bbb = ndf.toString();
				if (todayfomatted == daysformatted)
				{
					
					jQuery("#dateRange").append('<div class="item activecalendardate1"><a href="javascript:void(0)"><div class="date_data ' + classname + '"><input type="radio" name="rGroup" value="1" /><span class="week">' + cdf + '</span><span class="day">' + i + '</span> <span class="availableseat"></span></div></a></div>');
					setTimeout(function(){jQuery('.item.activecalendardate1').next('.item').remove(); $('.item.activecalendardate1').trigger('click');},100);
					
				}
				else
				{ 
					
				}
				
				if (hhh == "Dec")
				{
					
					jQuery("#monthname").text("Jan");
					jQuery("#yearname").text(Number(abc) + 1);
					var cdf = bbb.split("Jan")[0];
				}
				else
				{
					jQuery("#monthname").html(x);
					jQuery("#yearname").html(abc);
					var cdf = bbb.split(month[n])[0];
				}
				
				var classname = '';
				if (global_arr[i - 1] == 1)
				{
					classname = 'active-meeting';
				}
				else
				{
					classname = '';
				}
				
				jQuery("#dateRange").append('<div class="item"><a href="javascript:void(0)"><div class="date_data ' + classname + '"><input type="radio" name="rGroup" value="1" /><span class="week">' + cdf + '</span><span class="day">' + i + '</span></div></a></div>');
			}
			
			var rrr = jQuery("#dateRange .item:nth-child(1)").find(".week").text();
			qqq = rrr.toLowerCase();
			
			jQuery("#dateRange .item:nth-child(1)").addClass(qqq);
			
			$('.date_data').each(function()
			{
				var mgh = $(this).find('.availableseat').text();
				var mmm = mgh.split('/')[0];
				var rrr = mgh.split('/')[1];
				mmm = Number(mmm);
				rrr = Number(rrr);
				if (mmm == rrr)
				{
					$(this).addClass("fullfilled");
				}
				if (mmm < rrr)
				{
					$(this).addClass("fewavailable");
				}
				if (mmm == 0)
				{
					$(this).removeClass('fewavailable').addClass("fullavailable")
				};
				if (mmm == 0 & rrr == 0)
				{
					$(this).removeClass('fullfilled fullavailable').addClass('disabledate');
				};
			});
			
			var acd = $("#sportspopup ul li.selected .sport_name").text();
			$("#s_text").text(acd);
			
			
		}, 100);
		
		//var month =$("#monthname").text();
		var month = x;
		var year = $("#yearname").text();
		if (month == undefined)
		{
			var month = 'Jan';
			year = Number(year) + 1;
		}
		
		// alert(year);
		// alert(month+year);
		
	});
	
	jQuery("#prevmonth").on("click", function()
	{
		var today1 = new Date();
		var llll = today1.getDate();
		todayfomatted = today1.getFullYear() + " " + today1.getMonth() + " " + today1.getDate();
		
		// Clear active date meetings list
		$("#schedule-list-container").html('');
		
		var month = new Array();
		month[0] = "Jan";
		month[1] = "Feb";
		month[2] = "Mar";
		month[3] = "Apr";
		month[4] = "May";
		month[5] = "Jun";
		month[6] = "Jul";
		month[7] = "Aug";
		month[8] = "Sep";
		month[9] = "Oct";
		month[10] = "Nov";
		month[11] = "Dec";
		
		
		var abc = jQuery("#yearname").text();
		var hhh = jQuery("#monthname").text();
		
		function nextmonth(month)
		{
			return month == hhh;
		}
		
		
		
		var d = new Date();
		var sdf = d;
		var ttt = month.findIndex(nextmonth);
		var x = month[ttt - 1];
		var n = d.getMonth();
		setTimeout(function()
		{
			
			jQuery("#monthname").html(x);
			var n = ttt - 1;
			
			jQuery("#dateRange").empty();
			
			
			
			
			var lastday = function(y, m)
			{
				return new Date(y, m + 1, 0).getDate();
			}
			
			
			
			// Get meeting schedules
			$.ajax(
			{
				type: "POST",
				async: false,
				url: '<?=base_url('dashboard/checkMeetingSchedules');?>',
				data:
				{
					month: month,
					year: year
				},
				success: function(res)
				{
					
					var result = JSON.parse(res);
					$('.meeting_schedules_hidden').text(result.test);
					var brt = [];
					var mgh = $('.meeting_schedules_hidden').text();
					brt = mgh.split(',');
					global_arr = brt;
				}
			});
			
			
			
			var count1 = lastday(abc, n);
			
			i = 1;
			for (i; i <= count1; i++)
			{
				var getDaysInweek = function(year, month, i)
				{
					return new Date(year, month, i).getDate();
				};
				
				var ndf = new Date(abc, n, i);
				daysformatted = ndf.getFullYear() + " " + ndf.getMonth() + " " + ndf.getDate();
				var bbb = ndf.toString();
				
				if (todayfomatted == daysformatted)
				{
					
					jQuery("#dateRange").append('<div class="item activecalendardate1"><a href="javascript:void(0)"><div class="date_data ' + classname + '"><input type="radio" name="rGroup" value="1" /><span class="week">' + cdf + '</span><span class="day">' + i + '</span> <span class="availableseat"></span></div></a></div>');
					setTimeout(function(){jQuery('.item.activecalendardate1').next('.item').remove(); 
					$('.item.activecalendardate1').trigger('click');},100);
					
				}
				else
				{ 
					
				}
				
				if (hhh == "Jan")
				{
					
					jQuery("#monthname").text("Dec");
					jQuery("#yearname").text(Number(abc) - 1);
					var cdf = bbb.split("Dec")[0];
					
				}
				else
				{
					jQuery("#monthname").html(x);
					jQuery("#yearname").html(abc);
					var cdf = bbb.split(month[n])[0];
				}
				
				
				
				var brt = [];
				var mgh = $('.total_slot_hidden').text();
				brt = mgh.split(',');
				
				var lrt = [];
				var gyu = $('.booked_slot_hidden').text();
				lrt = gyu.split(',');
				
				
				
				var classname = '';
				if (global_arr[i - 1] == 1)
				{
					classname = 'active-meeting';
				}
				else
				{
					classname = '';
				}
				
				jQuery("#dateRange").append('<div class="item"><a href="javascript:void(0)"><div class="date_data ' + classname + '"><input type="radio" name="rGroup" value="1" /><span class="week">' + cdf + '</span><span class="day">' + i + '</span></div></a></div>');
				
				
				
				
			}
			var rrr = jQuery("#dateRange .item:nth-child(1)").find(".week").text();
			qqq = rrr.toLowerCase();
			jQuery("#dateRange .item:nth-child(1)").addClass(qqq);
			
			$('.date_data').each(function()
			{
				var mgh = $(this).find('.availableseat').text();
				var mmm = mgh.split('/')[0];
				var rrr = mgh.split('/')[1];
				mmm = Number(mmm);
				rrr = Number(rrr);
				if (mmm == rrr)
				{
					$(this).addClass("fullfilled");
				}
				if (mmm < rrr)
				{
					$(this).addClass("fewavailable");
				}
				if (mmm == 0)
				{
					$(this).removeClass('fewavailable').addClass("fullavailable")
				};
				if (mmm == 0 & rrr == 0)
				{
					$(this).removeClass('fullfilled fullavailable').addClass('disabledate');
				};
			});
			
			
			var acd = $("#sportspopup ul li.selected .sport_name").text();
			$("#s_text").text(acd);
			
		}, 1500);
		/*Ajax start*/
		var sport_id = $("input[name='sport_id']:checked").val();
		var fac_id = $("#headeracademyfacility option:selected").val();
		var fac_name = $("#headeracademyfacility option:selected").text();
		var sport_id = $("input[name='sport_id']:checked").val();
		var fac_type = $("#headeracademyfacility option:selected").attr('fac_type');
		var sport_name = $(this).find('.sport_name').text();
		var month = x;
		var year = $("#yearname").text();
		if (month == undefined)
		{
			var month = 'Dec';
			year = Number(year) - 1;
		}
		
		// showingLoader();
		
		/*Ajax End*/
		
		
		
		
		
	});
	
	
	/*    function calandardate(){
		jQuery(".date_data.selected").parents('.owl-item').each(function(){var yyy = jQuery("#monthname").text(); var ddd = jQuery("#yearname").text(); var mgh = jQuery(this).find(".day").text(); var cdf = mgh.split(" "); var kkk = cdf[0]; var eee = ddd + "-" + yyy + "-" + kkk; jQuery(this).append('<div style="display:none" id="ymd">'+eee+'</div>') });
		
		jQuery(".date_data.selected").parents(".owl-item").each(function(){var mgh = jQuery(this).find("#ymd").text(); var mghweek = jQuery(this).find(".week").text(); });
		}
		
	calandardate();*/
	
	
	$(document).on("click", '.item', function(e) {
		
		var month = new Array();
		month[0] = "Jan";
		month[1] = "Feb";
		month[2] = "Mar";
		month[3] = "Apr";
		month[4] = "May";
		month[5] = "Jun";
		month[6] = "Jul";
		month[7] = "Aug";
		month[8] = "Sep";
		month[9] = "Oct";
		month[10] = "Nov";
		month[11] = "Dec";
		
		$(this).addClass('activecalendardate');
		var today1 = new Date();
		var yyy = jQuery("#monthname").text();
		
		function nextmonth(month) {
			return month == yyy;
		}
		
		
		
		var ttt = month.findIndex(nextmonth);
		
		
		
		var ddd = jQuery("#yearname").text(); var mgh = jQuery(this).find(".day").text();
		var monthpop = jQuery('#monthname').text();
		
		var cdf = mgh.split(" ");  var kkk = cdf[0];  var datetime = ddd + "-" + (ttt + 1) + "-" + kkk;
		
		
		$('.item').removeClass('activecalendardate');
		$(this).addClass('activecalendardate');
		// alert(ddd+ '-'+monthpop+ '-' + mgh) ;
		if (mgh >=1 && mgh <= 9) {
			mgh = '0'+mgh;
		}
		var today = ddd+ '-'+monthpop+ '-' + mgh;
		
		// get meeting schedules via ajax
		get_meeting_schedules(today);
		
		// alert(eee);
		var fac_id =$("#headeracademyfacility option:selected" ).val();
		var sport_id =$("input[name='sport_id']:checked").val();
		var fac_type =$("#headeracademyfacility option:selected" ).attr('fac_type');
		//var datetime = $(this).find('#ymd').text();
		var day = $(this).find('.week').text();
		//alert(sport_id);
		
		
		
	});
	
	
	
	
	//  Calender script end
	
	
	
	$(window).on('load', function(){
		$(".rightDataDms .file-icon p").text("Upload File");
	});
	
	
	function searchFunction() {
				
				var from_date = $('#pure-date').val();
				var to_date = $('#from-date').val();
			//alert(from_date+''+to_date);
			$.ajax(
			{
				type: "POST",
				async: false,
				url: '<?=base_url('DMS/searchResult');?>',
				data:
				{
					from_date: from_date,
					to_date: to_date
				},
				// success: function(res)
				// {
					
				// 	var result = JSON.parse(res);
				// 	$('.meeting_schedules_hidden').text(result.test);
				// 	var brt = [];
				// 	var mgh = $('.meeting_schedules_hidden').text();
					
				// }
			}).done(function(response) {
					//$('.month_div_class').removeClass("focus_month");
				//	$('.month_' + month).addClass("focus_month");
					$('#roddatabyajax' + from_date).html(response['_html']);
				});
				
	}
	
</script>



</body>
</html>