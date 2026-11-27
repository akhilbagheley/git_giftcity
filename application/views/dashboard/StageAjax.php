<div class="card">
   <div class="card-body">
      <span class="note-title mb-3" style="font-weight: 500"><small>Click on Stage to view the task progress</small></span>
      <div class="row">
         <div class="col-md-12">
            <div class="row bs-wizard" style="border-bottom:0;">
               <?php foreach ($fullstageData as $key => $stage) { if($key==4){continue;}?>
            
               <div class="col-md-3 bs-wizard-step  <?php if($key==3){ echo 'active';}else{ echo 'complete';}  ?>">
                  <div class="text-center bs-wizard-stepnum"><?=$stage->stage_name?></div>
                  <div class="progress">
                     <div class="progress-bar"></div>
                  </div>
                  <a href="javascript:void(0)" data-toggle="tooltip" title="Completed" data-placement="bottom" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">
                     <div class="card boxshadow">
                        <div class="card-body p-2 text-center">
                           <div class="row align-items-center">
                              <div class="col-md-12 text-center">
                                 <ul class="list-inline stageTaskDetails">
                                    <li class="list-inline-item">
                                       <span class="dateStatus">Start Date:
                                       <strong style="font-size: 13px"> <?=$stage->start?> </strong> </span>
                                    </li>
                                    <li class="list-inline-item">
                                       <span class="dateStatus">End Date:
                                       <strong style="font-size: 13px"> <?=$stage->end?> </strong> </span>
                                    </li>
                                    <li class="list-inline-item">
                                       <span class="dateStatus">Completed on:
                                       <strong style="font-size: 13px"> <?=$stage->completedOn?> </strong> </span>
                                    </li>
                                    <li class="list-inline-item">
                                       <span class="dateStatus">Total Task:
                                       <strong style="font-size: 13px"> <?=$stage->totalTask?> </strong> </span>
                                    </li>
                                 </ul>
                                 <!-- <div class="">
                                    <span class="dateStatus">Start Date:
                                    	<strong style="font-size: 13px"> 12-01-2021 </strong> </span>
                                    
                                    </div>
                                    <div class="">
                                    <span class="dateStatus">End Date:
                                    	<strong style="font-size: 13px"> 12-02-2021 </strong> </span>
                                    
                                    </div>
                                    <div class="">
                                    <span class="dateStatus">Completed on:
                                    	<strong style="font-size: 13px"> 15-02-2021 </strong> </span>
                                    
                                    </div>
                                    <div class="">
                                    	<span class="totalTask">Total Task:
                                    		<strong style="font-size: 13px"> 18 </strong> </span>
                                    
                                    	</div> -->
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <?php } ?>
            </div>
         </div>
         <?php foreach ($fullstageData as $key => $stage) { if($key==4){continue;} ?>
         <div class="col-md-12 stagetaskReport" style="display: <?=($stage->project_stage_id==4) ? 'block' : 'none';?>">
            <div class="card boxshadow">
               <div class="card-body p-2 text-center">
                  <h4 class="card-title mb-2">Tasks</h4>
                  <div class="row align-items-center">
                     <div class="col-md-3 col-sm-6">
                        <div class="wrapper">
                           <div class="  p-1  text-center">
                              <svg class="progress1 green noselect" data-progress="<?=$stage->completedPer?>" x="0px" y="0px" viewBox="0 0 80 80">
                                 <path class="track" d="M5,40a35,35 0 1,0 70,0a35,35 0 1,0 -70,0" />
                                 <path class="fill" d="M5,40a35,35 0 1,0 70,0a35,35 0 1,0 -70,0" />
                                 <text class="value" x="50%" y="55%">0%</text>
                              </svg>
                              <p class="mb-0" id="completedteskpie"><?=$stage->completed?> Completed</p>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-3 col-sm-6">
                        <div class="wrapper">
                           <div class="  p-1  text-center">
                              <svg class="progress1 blue noselect" data-progress="<?=$stage->ontimePer?>" x="0px" y="0px" viewBox="0 0 80 80">
                                 <path class="track" d="M5,40a35,35 0 1,0 70,0a35,35 0 1,0 -70,0" />
                                 <path class="fill" d="M5,40a35,35 0 1,0 70,0a35,35 0 1,0 -70,0" />
                                 <text class="value" x="50%" y="55%">0%</text>
                              </svg>
                              <p class="mb-0" id="ontimeteskpie"><?=$stage->ontime?> Ontime</p>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-3 col-sm-6">
                        <div class="wrapper">
                           <div class="  p-1  text-center">
                              <svg class="progress1 red noselect" data-progress="<?=$stage->delayedPer?>" x="0px" y="0px" viewBox="0 0 80 80">
                                 <path class="track" d="M5,40a35,35 0 1,0 70,0a35,35 0 1,0 -70,0" />
                                 <path class="fill" d="M5,40a35,35 0 1,0 70,0a35,35 0 1,0 -70,0" />
                                 <text class="value" x="50%" y="55%">0%</text>
                              </svg>
                              <p class="mb-0" id="delayedteskpie"><?=$stage->delayed?> Delayed</p>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-3 col-sm-6">
                        <div class="wrapper">
                           <div class="  p-1  text-center">
                              <svg class="progress1 gray noselect" data-progress="<?=$stage->notStartPer?>" x="0px" y="0px" viewBox="0 0 80 80">
                                 <path class="track" d="M5,40a35,35 0 1,0 70,0a35,35 0 1,0 -70,0" />
                                 <path class="fill" d="M5,40a35,35 0 1,0 70,0a35,35 0 1,0 -70,0" />
                                 <text class="value" x="50%" y="55%">0%</text>
                              </svg>
                              <p class="mb-0" id="notstartedteskpie"><?=$stage->notStart?> Not Started</p>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <?php } ?>
      </div>
   </div>
</div>