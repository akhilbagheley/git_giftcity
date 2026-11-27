
<div class=" modal-dialog modal-xl">
   <div class="modal-content" style="border:none;">
      <div class="modal-header" style="background: #214aab;">
         <div class="row m-0">

         <h5 class="modal-title text-light" id="exampleModalLabel">Project : <?=$title?> </h5> 
        
            
         </div>
       
        
         <button type="button" class="close text-light" data-dismiss="modal" aria-label="Close">
         <span aria-hidden="true">&times;</span>
         </button>
      </div>
      <div class="modal-body" style="max-height: 500px; overflow: auto;">
        <?php if( $task =="" ){ ?>
         <?php } else{ ?>
          	<div class="row align-items-center mb-2">
          		<div class="col-md-4">
				     <?php if($task){ ?>
				         <h5 class="modal-title" style="font-size: 15px" id="exampleModalLabel"><strong> Task : </strong><?=$task?> </h5> 
				     <?php } ?> 
          		</div>
          		
          	</div>
        	<?php } ?> 
         <div class="accordion" >
            <?php $oldTrack=''; foreach ($records as $key => $record) { 
              if($type=='project'){
                if($oldTrack!=$record->track_title && $record->track_title!=''){
              ?>
                <h5 class="text-primary mt-3" ><?=$record->track_title?></h5>
              
              <?php 
                  $oldTrack = $record->track_title;
                }
              }
            ?>
            <div class="card card-accordian mt-2">
               <div class="card-header bg-soft-warning" >
                  <h5 class="mb-0"><span class="number"><?=$key+1?>.</span> <?=$record->path?></h5>
               </div>
               <div class="collapse <?=($key==0)? 'show': ''?>">
                  <div class="card-body"     style="background-color: aliceblue;">
                     <?php $i=0; foreach ($record->remarks as $key1 => $remark) { ?>
                     <!-- comment -->
                     <?php if($i<=4){ ?>
                        <?php if($key1 > 0){ echo "<hr>";}?>
                     <div class="singlecomment">
                        <div class="row justify-content-between align-items-center">
                           <div class="comment">
                              <p class="mb-1 ml-3">
                                <b style="font-size: 14px;"><?=$remark->remark_message?></b>
                              </p>

                              <div class="ml-3 mt-2"><span class="author mb-1"><b>Remark Date :</b> <span class="date"> <?=date('d-m-Y', strtotime($remark->created_on))?> </span>  <b>Remark By</b> : <?=$remark->user_full_name?> || <?=$remark->user_designation?> ||  <?=$remark->agency_name?></span> </div>
                              
                           </div>
                           <?php if($remark->remark_document){ ?>
                           <div class="document text-center" >
                              <a href="<?=OBSERVATION_DOCUMENT.'/'.$remark->remark_document?>" style="color: #000; cursor: pointer" download>
                              <?php 
                              $ext     = explode('.', $remark->remark_document);
                              $my_ext  = end($ext);
                              if($my_ext=='pdf'){
                                 echo "<i class='fa fa-file-pdf' style='font-size: 16px;color: red'></i>";
                              }else if($my_ext=='xlsx'){
                                 echo "<i class='fa fa-file-excel' style='font-size: 16px;color: green'></i>";
                              }else if($my_ext=='docx' || $my_ext=='doc'){
                                 echo "<i class='fa fa-file-word' style='font-size: 16px;color: blue'></i>";
                              } else{
                                 echo "<i class='fa fa-file' style='font-size: 16px;color: red'></i>";
                              }
                              ?>
                              <label>Attachment</label>
                              </a>
                           </div>
                           <?php } ?>
                        </div>
                     </div>
                     <?php $i++; } ?>
                     <?php } ?>
                     <!-- comment -->
                     <!-- view more -->
                     <?php if($record->total_remarks>5){ ?>
                     <div class="col-12 text-center p-1 bg-light rounded"> <a href="<?=base_url('taskactivity/editactivity/'.encrypt($record->project_task_activity_id))?>" class="text-primary " target="_blank"> View more</a></div>
                     <?php } ?>

                  </div>
               </div>
            </div>
            <?php } ?>
            <?php if(empty($records)){ ?>
               <div class="card card-accordian text-center">
               	<div class="card-body">
                  <strong>No records available</strong>
               		
               	</div>
               </div>
            <?php } ?>
         </div>
      </div>
   </div>
</div>

<!-- Large modal