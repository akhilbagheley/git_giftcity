							 

<div class="card newCardAjax">
												    <div class="card-header Mainheading blubgcolor videosHead">
												      <h2 style="font-size: 14px;">VIDEOS</h2>
												    </div>
												    <div class="videosAndMaps">
												      <div class="setItHeight row" style="margin: 0px;">
														<div class="col-lg-4">
															<div class="rollBackCircle">
																<div class="bgOrageCircle"></div>
																	<div class="bgOverlayContext">
																		<a href="<?=base_url('DMS/view_all_videos?search=1&from_date='.$from_date.'&to_date='.$to_date.'&search_input='.$search_input.'&document_tag='.$document_tag);?>">
																		        <article class="orb">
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
																										echo $size=sizeof($videoArr);
																									}
																								else { echo "0";}
																								?>
																							
																							
																						</div>
																		              </div>
																		              <div class="orb_label">Videos</div>
																		              <div class="orb_label">Uploaded</div>
																		            </div>
																		        </article>
																			</a>
																	</div>
																</div>
														</div>
														<div class="col-lg-8">
																
															<?php
																if(!empty($videoArr))
																	{
																		
																		$i=0;
																		foreach($videoArr as $key =>  $videoVal)
																		{
																			$videoData[$i] = $videoVal;
																			//$video_src= base_url(ACTIVITY_VIDEO."/".$videoVal['video_name']);
																			$id = $videoVal['task_activity_video_log_id'];
																			$hide_video = '';
																			if($i >= 9)
																			{
																				$hide_video = ' hide_video ';
																			}


																			$project_id =  $videoVal['project_id'];
																			//$video_upl=$videoData[$i]->uploaded = $videoVal->created_on;
																			if($project_id!='')
																			{
																				$video_src= base_url(ACTIVITY_VIDEO."/".$videoVal['video_name']);
																			}
																			else if($project_id==NULL)
																			{
																				$video_src = base_url('uploads/dms/'.$videoVal['video_name']);
																			}
																			//$video_upl=$videoData[$i]->uploaded = $videoVal->created_on;
																?>
														        <div class="comic-content row">
																
																		<div class="col-12 col-sm-6 slider_video col-lg-4 <?=$hide_video?>">
																		<a href="" class="social-content">
																		<video  class="social-photo">
																		<source src="<?php echo $video_src;?>" type="video/mp4" id="vdisk<?php echo $id ?>">
																		</video>
																		<i class="fa fa-play popup-btn" aria-hidden="true" id="<?php echo $id ?>"></i>
																		</a>
																		</div>
																</div>	
																
																<?php
																			//echo $video_src;
																			
																			$i++;
																			//die();
																		}
																	}
																else
																	{
																?>
																<div class="nodatafound">
																		    	<img src="<?=base_url('assets/images/not_foud_incon.png');?>">
																		    	<p>No Documents Found</p>
																		    </div>
																<?php
																	}
																?>
														</div>
													 </div>
												      <div class="row" style="    margin-top: 7px;">
												        <!-- <div class="col-lg-6" style="display:flex;">
												          <div onclick="showMoreVideos(this)" class="more show-more-dfms">Show more</div>
												          <div onclick="showLessVideos(this)" class="less show-less-dfms" style="display:none;" >Show less</div>
												        </div> -->
												        <div class="col-lg-12">
															<?php if(!empty($videoArr))
																{
																	if($size>9){ ?>
															<div class="view-all show-view-more-dfms">
																<!-- <a href="<?=base_url('DMS/view_all_videos?from_date='.$from_date.'&to_date='.$to_date.'&search_input='.$search_input);?>">View All </a> -->
																<a href="<?=base_url('DMS/view_all_videos?search=1&from_date='.$from_date.'&to_date='.$to_date.'&search_input='.$search_input.'&document_tag='.$document_tag);?>">View All </a>
															</div>
															<?php } 
                                                            }?>
												        </div>
												      </div>
												    </div>
</div>



<script>
$(document).ready(function() {
	$('.popup-btn').on('click', function(){
      //alert();
    $('.video-popup').fadeIn('slow');
    var id1 = $(this).attr('id');
    var videoURL = $("#vdisk"+id1).attr("src");
   //alert(videoURL);
   var source = document.getElementById('video_pop');
   source.src = videoURL;
  //  var source = $("<source>");
  //  source.attr("src", videoURL);
  //  source.attr("type", "video/mp4");
  //  source.attr("id", id1);
  //  //video.append(source);
  //  //video.get(0).play()
  //  //$(this).attr("src")
  //  $('.video1').append(source);
   //$("video").append(source);
   //$('.video1').get(0).play()
    return false;
      });
  
  $('.popup-bg').on('click', function(){
    $('.video-popup').slideUp('slow');
    return false;
  });
  
   $('.close-btn').on('click', function(){
     $('.video-popup').fadeOut('slow');
      return false;
   });    
});    
</script>