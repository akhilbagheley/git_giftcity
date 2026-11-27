<style type="text/css">
   .rollBackCircle{
   top: 12px;
   }
   .card-header.Mainheading.blubgcolor.imgType.imageAJaxTtpe h2 {margin-bottom: 0px;}

.card-header.Mainheading.blubgcolor.imgType.imageAJaxTtpe {
    padding-bottom: 6px;
}
</style>
<div class="card-header Mainheading blubgcolor imgType  imageAJaxTtpe">
   <h2 style="font-size: 14px;">IMAGES</h2>
</div>
<div class="card" style="border-radius: 0px 0px 11px 11px;height: auto;">
	<div class="row" id="old roddatabyajax" style="margin: 0px;    height: 177px;">
   <div class="col-lg-4" style="     flex: 0 0 22%;">
      <div class="rollBackCircle">
         <div class="bgOrageCircle"></div>
         <div class="bgOverlayContext">
            <a href="<?=base_url('DMS/view_all_images?search=1&from_date='.$from_date.'&to_date='.$to_date.'&search_input='.$search_input.'&document_tag='.$document_tag);?>">
               <article class="orb" >
                  <div class="onb-lebel doc1" style="left: 48%;text-align: center;">
                     <div class="ImageOfPdf Doc" style="    left: 0px;right: unset; text-align: center;">
                        <i class="fa fa-file-image-o" aria-hidden="true"></i>
                     </div>
                     <div class="labelfor2">
                        <div class="orb_value"></div>
                        <div class="orb_value count" style="position: relative;"><?php echo sizeof($imgArr2); ?></div>
                     </div>
                     <div class="orb_label">Images</div>
                     <div class="orb_label">Uploaded</div>
                  </div>
               </article>
            </a>
         </div>
      </div>
   </div>
   <div class="col-lg-9" id="divImageSlider">
      <div class="gallery js-gallery">
         <?php
            if(!empty($imgArr))
            	{
            		if(sizeof($imgArr)>1)
            		{
            			$i=0;
            			foreach($imgArr as $key => $imgVal)
            			{
            				
            				$imgData[$i] = $imgVal;
            				//$img_src=$imgVal['image'];//$imgData[$i]->img_path = base_url(ACTIVITY_IMAGE."/".$imgArr->image);
            				//$img_upl=$imgVal['created_on'];//$imgData[$i]->uploaded = $imgArr->created_on;
            				$project_id = $imgVal['project_id'];
            				$agency_name= $imgVal['agency_name'];
            				$stage_name= $imgVal['stage_name'];
            				$project_title= $imgVal['project_title'];
            				$img_upl=$imgVal['created_on'];
            				if($project_id!='')
            				{
            					$img_src = base_url(ACTIVITY_IMAGE."/".$imgVal['image']);
            				}
            				else if($project_id==NULL)
            				{
            					$img_src  = base_url('uploads/dms/'.$imgVal['image']);
            				}	
            ?>
         <div class="gallery-item" >
            <div class="gallery-img-holder js-gallery-popup">
               <img src="<?=$img_src;?>">
               <div class="overlay-ImageInfo">
                  <div class="overlay-ImageInfotext">
                     <p>Project Title: <span><?=$project_title; ?></span> </p>
                     <p>Agency Name: <span><?=$agency_name; ?></span></p>
                     <p>Stage Name: <span><?=$stage_name; ?></span></p>
                     <p>Uploaded On: <span><?php echo $img_upl; ?></span></p>
                     <!-- <p>Size: <span>1233kb</span></p> -->
                  </div>
               </div>
            </div>
         </div>
         <?php
            $i++;
            }
            }
            else
            {
            $i=0;
            foreach($imgArr as $key => $imgVal)
            {
            
            	$imgData[$i] = $imgVal;
            	$img_src=base_url(ACTIVITY_IMAGE."/".$imgVal['image']);//$imgData[$i]->img_path = base_url(ACTIVITY_IMAGE."/".$imgArr->image);
            	$img_upl=$imgVal['created_on'];//$imgData[$i]->uploaded = $imgArr->created_on;
            	$project_id = $imgVal['project_id'];
            	$project_title= $imgVal['project_title'];
            	$agency_name= $imgVal['agency_name'];
            	$stage_name= $imgVal['stage_name'];
            	$project_title= $imgVal['project_title'];
            	$img_upl=$imgVal['created_on'];
            	if($project_id!='')
            	{
            		$img_src = base_url(ACTIVITY_IMAGE."/".$imgVal['image']);
            	}
            	else if($project_id==NULL)
            	{
            		$img_src  = base_url('uploads/dms/'.$imgVal['image']);
            	}	
            
            ?>
         <div class="gallery-item">
            <div class="gallery-img-holder js-gallery-popup">
               <img src="<?=$img_src;?>">
               <div class="overlay-ImageInfo">
                  <div class="overlay-ImageInfotext">
                     <p>Project Title: <span><?=$project_title; ?></span> </p>
                     <p>Agency Name: <span><?=$agency_name; ?></span></p>
                     <p>Stage Name: <span><?=$stage_name; ?></span></p>
                     <p>Uploaded On: <span><?php echo $img_upl; ?></span></p>
                     <!-- <p>Size: <span>1233kb</span></p> -->
                  </div>
               </div>
            </div>
         </div>
         <?php
            $i++;
            }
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
</div>
<?php if(!empty($imgArr) && count($imgArr)>4){ ?>
<div class="viewAllFordoctype mt-3" style="margin-right: 0px;"><a href="<?=base_url('DMS/view_all_images?search=1&from_date='.$from_date.'&to_date='.$to_date.'&search_input='.$search_input.'&document_tag='.$document_tag);?>">View All</a></div>
<?php } ?>
</div>

<script type="text/javascript">
   $('.js-gallery').slick({
    slidesToShow: 3,
   	slidesToScroll: 1,
   	arrows: true,
   	dots: false,
   	centerMode: true,
   	variableWidth: true,
   	infinite: true,
   	focusOnSelect: true,
   	cssEase: 'ease-in',
   	draggable: false,
   	prevArrow:'<button class="slick-prev"> <i class="fa fa-caret-left" aria-hidden="true"></i> </button>',
   	nextArrow:'<button class="slick-next"> <i class="fa fa-caret-right" aria-hidden="true"></i> </button>'
   });
   
   $('.js-gallery').slickLightbox({
     src: 'src',
     itemSelector: '.js-gallery-popup img',
     background: 'rgba(0, 0, 0, .7)',
     caption:function(element, info) {
      var span=$(element).parent().find(".overlay-ImageInfo");	
    
     console.log(element);
     return span.html(); }
   });
   
</script>