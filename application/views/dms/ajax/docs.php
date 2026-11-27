
<div class="card text-right newCardAjax">
													<div class="imagesDms text-right">
														<div class="card-header Mainheading blubgcolor text-left docType">
															<h2 style="font-size: 14px;">DOCUMENTS</h2>
														</div>
														<div class="docforalll">
															<div class="row setItHeight" style="margin: 0px;">
																<div class="col-lg-4">
																	<div class="rollBackCircle">
																		<div class="bgOrageCircle"></div>
																			<div class="bgOverlayContext">
																				<a href="<?=base_url('DMS/view_all_documents?search=1&from_date='.$from_date.'&to_date='.$to_date.'&search_input='.$search_input.'&document_tag='.$document_tag);?>">
																					<article class="orb" >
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
																						
																					</article>
																				</a>
																			</div>
																		</div>
																	
																	
																</div>
																<div class="col-lg-8">
																	<div class="carousel-doctype row">
																	<?php
																		if(!empty($docArr))
																			{
																				
																				$i=0;
																				foreach($docArr as $key => $docVal)
																				{ 
																					$docData[$i] = $docVal;
																					//$img_src=$imgData[$i]->img_path = base_url(ACTIVITY_IMAGE."/".$imgVal->image);
																					$doc_name=$docVal['project_document'];
                                                                                    $doc_upl = $docVal['created_on'];
                                                                                    $project_doc=$docVal['tbl_project'];
																					$observation_history_doc=$docVal['tbl_observation_history'];
																					$meeting_doc=$docVal['tbl_meeting_documents'];
																					$upload_doc=$docVal['tbl_images'];
                                                                                    //$doc_name=$docData[$i]->project_document = $docVal->project_document;
																					//$doc_upl=$docData[$i]->created_on = $docVal->created_on;
																					//$project_doc=$docData[$i]->tbl_project = $docVal->tbl_project;
																					//$observation_history_doc=$docData[$i]->tbl_observation_history = $docVal->tbl_observation_history;
																					//$meeting_doc=$docData[$i]->tbl_meeting_documents = $docVal->tbl_meeting_documents;
																					//$upload_doc=$docData[$i]->tbl_images = $docVal->tbl_images;
																					// $file_extension = explode('.', $doc_name);
																				    // $file_extension = end($file_extension);
																					// $doc_extension=$docData[$i]->extension = $file_extension;
																					// echo doc_extension;
																					$hide_class = '';
																					if($i > 9)
																					{
																						$hide_class = ' hide_class ';
																					}
																	?>
																	
																		
																	
																	    <div class="col-12 col-sm-6 col-lg-6  <?=$hide_class?>">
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
                                                            
                                                            else
                                                            {
														?>
                                                             
                                                             </div>           
																	    <div class="nodatafound">
																	    	<img src="<?=base_url('assets/images/not_foud_incon.png');?>">
																	    	<p>No Documents Found</p>
																	    </div>
																	            
																	          
																	    
                                                        <?php 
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
														
																<!-- <div class="col-lg-6">
																	<div onclick="showMoreDocs(this)" class="more-website show-more-dfms">Show more</div>
																	<div onclick="showLessDocs(this)" class="less-website show-less-dfms" style="display: none;">Show less</div>
																</div> -->
																
																	<?php if(sizeof($docArr)>9) { ?>
																		<div class="view-all show-view-more-dfms"><a href="<?=base_url('DMS/view_all_documents?search=1&from_date='.$from_date.'&to_date='.$to_date.'&search_input='.$search_input.'&document_tag='.$document_tag);?>">View All</a></div>
																	<?php } ?>
															
														
													</div>
												</div>
<script type="text/javascript">
$('.carousel-doctype .col-12:lt(6)').show();
$('.less-website').hide();
var items =  6;
var shown =  6;
</script>