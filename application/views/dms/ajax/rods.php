

<style>
	.show-view-more-dfms {
    margin: 0px auto !important;
    margin-bottom: 10px !important;
}
</style>
<div class="card text-right  newCardAjax">
	<div class="imagesDms text-right">
		<div class="card-header Mainheading blubgcolor text-left docType">
			<h2 style="font-size: 14px;">RODs</h2>
		</div>
		<div class="docforalll s">
			<div class="row setItHeight" style="margin: 0px;">
				<div class="col-lg-4">
					<div class="rollBackCircle">
						<div class="bgOrageCircle"></div>
							<div class="bgOverlayContext">
								<a href="<?=base_url('DMS/view_all_rods?search=1&from_date='.$from_date.'&to_date='.$to_date.'&search_input='.$search_input.'&document_tag='.$document_tag);?>">
									<article class="orb" >
											<div class="onb-lebel doc1" style="left: 55%;text-align: center;">
											<div class="ImageOfPdf Doc" style="    left: 0px;right: unset; text-align: center;">
												<img src="http://demopmis.in/g20/assets/public/images/doc-dfms.png">
											</div>
											<div class="labelfor2">
												<div class="orb_value"></div>
												<div class="orb_value count" style="position: relative;"><?php if(!empty($roddata)){ echo sizeof($roddata); } else { echo "0"; }?></div>
											</div>
											<div class="orb_label">RODS</div>
											<div class="orb_label">Uploaded</div>
											</div>
									</article>
								</a>
							</div>
						</div>
					
				</div>
				<div class="col-lg-8">
					<div class="rod-doctype row">
					<?php
						if (!empty($roddata)) { 
							$i=0;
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
								$hide_class = '';
								if($i >= 9)
								{
									$hide_class = ' hide_class ';
								}	
								//print_r($value);  die();																			
							//   $docs = ($value!='') ? explode(',', $value ) : [];
							//   	foreach($docs as $docKey =>$doc){
							//  					if($doc==""){
							//  					continue;
							//  					}
					?>
					<?php
								// $reqPresentationfileWithExtencion = explode('.', $doc);
								// $reqPresentationfileWithExtencion = end($reqPresentationfileWithExtencion);
								// if ($reqPresentationfileWithExtencion == 'pdf') {
					?>
					
					
					    <div class="col-12 col-sm-6 col-lg-6  <?=$hide_class?>">
					      <div class="coverBoth">
					        <div class="headingOfPdf text-left">
					          <h3>
					            <a title="<?php echo $doc; ?>"  href="<?= base_url('uploads/rod/') . trim($doc); ?>" target="_blank"><?php    echo $display_name;// $time = date_format($timestamp,"d-m-Y");  ?></a>
					          </h3>
					        </div>
					        <div class="ImageOfPdf">
					          <img src="http://demopmis.in/g20/assets/public/images/pdficon.png">
					        </div>
					      </div>
					    </div>
					
					<?php 		//}
								//} 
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
					    
					    
					    
					    
				
				</div>
			</div>
			
				<!-- <div class="col-lg-6">
				<div onclick="showMoreRods(this)" class="more-website1 show-more-dfms">Show more</div>
				<div onclick="showLessRods(this)"  class="less-website show-less-dfms" style="display: none;">Show less</div>
				</div> -->
				
					<?php if(sizeof($roddata)>9) { ?>
						<div class="view-all show-view-more-dfms"><a href="<?=base_url('DMS/view_all_rods?search=1&from_date='.$from_date.'&to_date='.$to_date.'&search_input='.$search_input.'&document_tag='.$document_tag);?>">View All</a></div>
					<?php } ?>
			
			
		</div>
	</div>
</div>
<script type="text/javascript">
$('.rod-doctype .col-12:lt(6)').show();
$('.less-website').hide();
var items =  6;
var shown =  6;
</script>





												