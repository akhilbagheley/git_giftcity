 <div class="delay-tab-view delay__tab__dashboard">
     <div class="d-flex flex-column flex-md-row">
         <!-- Side Menu -->
         <ul class="nav flex-column nav-pills custom_scrollbar mr-md-1 mb-3 mb-md-0" id="sideMenuTabBarView" role="tablist">
             <li class="nav-item">
                 <a class="nav-link active" data-toggle="pill" href="#summaryDelay"><i class="far fa-chart-bar"></i>Summary</a>
             </li>
             <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->division_committee_pending!='' && $summaryData->division_committee_pending > 0){?>
             <li class="nav-item" onclick="getStageWiseDelayedMonitoringData('division_committee_pending')">
                 <a class="nav-link" data-toggle="pill" href="#divisionalDelay"><i class="fas fa-users"></i><?= $this->lang->line('simhasth_committee_approval') ?><span class="count__project"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->division_committee_pending!='')?$summaryData->division_committee_pending:''?></span></a>
             </li>
             <?php }?>
             <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->committee_approvale_pending!='' && $summaryData->committee_approvale_pending > 0){?>
             <li class="nav-item" onclick="getStageWiseDelayedMonitoringData('committee_approvale_pending')">
                 <a class="nav-link" data-toggle="pill" href="#csDelay"><i class="fas fa-users"></i> <?= $this->lang->line('cs_committee_approval') ?> Pending<span class="count__project"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->committee_approvale_pending!='')?$summaryData->committee_approvale_pending:''?></span></a>
             </li>
             <?php }?>
             <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->mantri_approval_pending!='' && $summaryData->mantri_approval_pending > 0){?>
             <li class="nav-item" onclick="getStageWiseDelayedMonitoringData('mantri_approval_pending')">
                 <a class="nav-link" data-toggle="pill" href="#mantriDelay"><i class="fas fa-landmark"></i> <?= $this->lang->line('mantri_parishad_approval') ?> Pending<span class="count__project"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->mantri_approval_pending!='')?$summaryData->mantri_approval_pending:''?></span></a>
             </li>
             <?php }?>
            
             <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->dpr_status_pending!='' && $summaryData->dpr_status_pending > 0){?>
             <li class="nav-item" onclick="getStageWiseDelayedMonitoringData('dpr_status_pending')">
                 <a class="nav-link" data-toggle="pill" href="#dprDelay"><i class="fas fa-file-alt"></i> DPR Pending<span class="count__project"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->dpr_status_pending!='')?$summaryData->dpr_status_pending:''?></span></a>
             </li>
             <?php }?>
             <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->technical_sanction_pending!='' && $summaryData->technical_sanction_pending > 0){?>
             <li class="nav-item" onclick="getStageWiseDelayedMonitoringData('technical_sanction_pending')">
                 <a class="nav-link" data-toggle="pill" href="#techDelay"><i class="fas fa-wrench"></i> Technical Sanction Pending<span class="count__project"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->technical_sanction_pending!='')?$summaryData->technical_sanction_pending:''?></span></a>
             </li>
             <?php }?>
             <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->administrative_sanction_pending!='' && $summaryData->administrative_sanction_pending > 0){?>
             <li class="nav-item" onclick="getStageWiseDelayedMonitoringData('administrative_sanction_pending')">
                 <a class="nav-link" data-toggle="pill" href="#adminDelay"><i class="fas fa-gavel"></i> Administrative Sanction Pending<span class="count__project"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->administrative_sanction_pending!='')?$summaryData->administrative_sanction_pending:''?></span></a>
             </li>
             <?php }?>
             <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->tender_successful_pending!='' && $summaryData->tender_successful_pending > 0){?>
             <li class="nav-item" onclick="getStageWiseDelayedMonitoringData('tender_successful_pending')">
                 <a class="nav-link" data-toggle="pill" href="#tenderDelay"><i class="fas fa-file-contract"></i> Tender Issue Pending<span class="count__project"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->tender_successful_pending!='')?$summaryData->tender_successful_pending:''?></span></a>
             </li>
             <?php }?>
             <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->technical_evaluation_pending!='' && $summaryData->technical_evaluation_pending > 0){?>
             <li class="nav-item" onclick="getStageWiseDelayedMonitoringData('technical_evaluation_pending')">
                 <a class="nav-link" data-toggle="pill" href="#techevalDelay"><i class="fas fa-search"></i> Technical Evaluation Pending<span class="count__project"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->technical_evaluation_pending!='')?$summaryData->technical_evaluation_pending:''?></span></a>
             </li>
             <?php }?>
             <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->financial_evaluation_pending!='' && $summaryData->financial_evaluation_pending > 0){?>
             <li class="nav-item" onclick="getStageWiseDelayedMonitoringData('financial_evaluation_pending')">
                 <a class="nav-link" data-toggle="pill" href="#fineqDelay"><i class="fas fa-calculator"></i> Financial Evaluation Pending<span class="count__project"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->financial_evaluation_pending!='')?$summaryData->financial_evaluation_pending:''?></span></a>
             </li>
             <?php }?>
             <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->financial_sanction_pending!='' && $summaryData->financial_sanction_pending > 0){?>
             <li class="nav-item" onclick="getStageWiseDelayedMonitoringData('financial_sanction_pending')">
                 <a class="nav-link" data-toggle="pill" href="#finsanDelay"><i class="fas fa-money-bill-wave"></i> Financial Sanction Pending<span class="count__project"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->financial_sanction_pending!='')?$summaryData->financial_sanction_pending:''?></span></a>
             </li>
             <?php }?>
             <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->loi_issued_pending!='' && $summaryData->loi_issued_pending > 0){?>
             <li class="nav-item" onclick="getStageWiseDelayedMonitoringData('loi_issued_pending')">
                 <a class="nav-link" data-toggle="pill" href="#loiDelay"><i class="fas fa-stamp"></i> LOI Issue Pending<span class="count__project"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->loi_issued_pending!='')?$summaryData->loi_issued_pending:''?></span></a>
             </li>
             <?php }?>
             <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->agreement_signed_pending!='' && $summaryData->agreement_signed_pending > 0){?>
             <li class="nav-item" onclick="getStageWiseDelayedMonitoringData('agreement_signed_pending')">
                 <a class="nav-link" data-toggle="pill" href="#agreeDelay"><i class="fas fa-pen-fancy"></i> Agreement Signing Pending<span class="count__project"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->agreement_signed_pending!='')?$summaryData->agreement_signed_pending:''?></span></a>
             </li>
             <?php }?>
             <?php if(isset($summaryData) && !empty($summaryData) && $summaryData->work_order_issued_pending!='' && $summaryData->work_order_issued_pending > 0){?>
             <li class="nav-item" onclick="getStageWiseDelayedMonitoringData('work_order_issued_pending')">
                 <a class="nav-link" data-toggle="pill" href="#workorderDelay"><i class="fas fa-briefcase"></i> Work Order Pending<span class="count__project"><?=(isset($summaryData) && !empty($summaryData) && $summaryData->work_order_issued_pending!='')?$summaryData->work_order_issued_pending:''?></span></a>
             </li>
             <?php }?>
            
         </ul>
         <!-- Right Content -->
         <div class="tab-content flex-grow-1 custom_scrollbar" id="sideMenuContent">
             <div class="tab-pane fade show active" id="summaryDelay">
                 <div class="delay-tab-card">
                     <h2 class="delay-tab-title">Summary List</h2>
                     <div class="delay__grid__view" id="summaryViewTab">
                        <?=$summaryhtml?>
                     </div>
                 </div>
             </div>
             <div class="tab-pane fade" id="divisionalDelay">
                 <div class="delay-tab-card">
                     <h2 class="delay-tab-title"> <?= $this->lang->line('simhasth_committee_approval') ?></h2>
                     <p class="font12Zise"> ( Calculated from Date of Project Creation)</p>
                     <div class="delay__grid__view" id="division_committee_pending">
                         <?php $this->load->view('delayMonitoringTabsPages/csCommitteePendingViewTab'); ?>
                     </div>
                 </div>
             </div>
             <div class="tab-pane fade" id="csDelay">
                 <div class="delay-tab-card">
                     <h2 class="delay-tab-title"> <?= $this->lang->line('cs_committee_approval') ?> Pending List</h2>
                     <p class="font12Zise"> ( Calculated from Date of <?= $this->lang->line('simhasth_committee_approval') ?> )</p>
                     <div class="delay__grid__view" id="committee_approvale_pending">
                         <?php $this->load->view('delayMonitoringTabsPages/csCommitteePendingViewTab'); ?>
                     </div>
                 </div>
             </div>
             <div class="tab-pane fade" id="mantriDelay">
                <div class="delay-tab-card">
                 <h2 class="delay-tab-title"><?= $this->lang->line('mantri_parishad_approval') ?> Pending</h2>
                 <p class="font12Zise"> ( Calculated from Date of <?= $this->lang->line('cs_committee_approval') ?> Approval )</p>
                 <div class="delay__grid__view" id="mantri_approval_pending">
                    <?php $this->load->view('delayMonitoringTabsPages/csCommitteePendingViewTab'); ?>
                </div>
                </div>
             </div>
            
             <div class="tab-pane fade" id="dprDelay">
                 <div class="delay-tab-card">
                 <h2 class="delay-tab-title">DPR Pending</h2>
                 <p class="font12Zise"> ( Calculated from Date of <?= $this->lang->line('cs_committee_approval') ?> Approval or DPR Start Date )</p>
                 <div class="delay__grid__view" id="dpr_status_pending">
                    <?php $this->load->view('delayMonitoringTabsPages/csCommitteePendingViewTab'); ?>
                </div>
                </div>
             </div>
             <div class="tab-pane fade" id="techDelay">
                 <div class="delay-tab-card">
                 <h2 class="delay-tab-title">Technical Sanction Pending</h2>
                 <p class="font12Zise"> ( Calculated from Date of DPR Completion Date  )</p>
                 <div class="delay__grid__view" id="technical_sanction_pending">
                    <?php $this->load->view('delayMonitoringTabsPages/csCommitteePendingViewTab'); ?>
                </div>
                </div>
             </div>
             <div class="tab-pane fade" id="adminDelay">
                 <div class="delay-tab-card">
                 <h2 class="delay-tab-title">Administrative Sanction Pending</h2>
                 <p class="font12Zise"> ( Calculated from Date of DPR Completion Date  )</p>
                 <div class="delay__grid__view" id="administrative_sanction_pending">
                    <?php $this->load->view('delayMonitoringTabsPages/csCommitteePendingViewTab'); ?>
                </div>
                </div>
             </div>
             <div class="tab-pane fade" id="tenderDelay">
                <div class="delay-tab-card">
                 <h2 class="delay-tab-title">Tender Issue Pending</h2>
                 <p class="font12Zise"> ( Calculated from Date of <?= $this->lang->line('cs_committee_approval') ?> Approval )</p>
                 <div class="delay__grid__view" id="tender_successful_pending">
                    <?php $this->load->view('delayMonitoringTabsPages/csCommitteePendingViewTab'); ?>
                </div>
                </div>
             </div>
             <div class="tab-pane fade" id="techevalDelay">
                 <div class="delay-tab-card">
                 <h2 class="delay-tab-title">Technical Evaluation Pending</h2>
                 <p class="font12Zise"> ( Calculated from Date of Tender Closing )</p>
                 <div class="delay__grid__view" id="technical_evaluation_pending">
                    <?php $this->load->view('delayMonitoringTabsPages/csCommitteePendingViewTab'); ?>
                </div>
                </div>
             </div>
             <div class="tab-pane fade" id="fineqDelay">
                 <div class="delay-tab-card">
                 <h2 class="delay-tab-title">Financial Evaluation Pending</h2>
                 <p class="font12Zise"> ( Calculated from Date of Technical Evaluation Closing )</p>
                 <div class="delay__grid__view" id="financial_evaluation_pending">
                    <?php $this->load->view('delayMonitoringTabsPages/csCommitteePendingViewTab'); ?>
                </div>
                </div>
             </div>
             <div class="tab-pane fade" id="finsanDelay">
                 <div class="delay-tab-card">
                 <h2 class="delay-tab-title">Financial Sanction Pending</h2>
                 <p class="font12Zise"> ( Calculated from Date of Financial Evaluation Closing )</p>
                 <div class="delay__grid__view" id="financial_sanction_pending">
                    <?php $this->load->view('delayMonitoringTabsPages/csCommitteePendingViewTab'); ?>
                </div>
                </div>
             </div>
             <div class="tab-pane fade" id="loiDelay">
                <div class="delay-tab-card">
                 <h2 class="delay-tab-title">LOI Issue Pending</h2>
                 <p class="font12Zise"> ( Calculated from Date of Financial Sanction )</p>
                 <div class="delay__grid__view" id="loi_issued_pending">
                    <?php $this->load->view('delayMonitoringTabsPages/csCommitteePendingViewTab'); ?>
                </div>
                </div>
             </div>
             <div class="tab-pane fade" id="agreeDelay">
                 <div class="delay-tab-card">
                 <h2 class="delay-tab-title">Agreement Signing Pending</h2>
                 <p class="font12Zise"> ( Calculated from Date of LOI Issued )</p>
                 <div class="delay__grid__view" id="agreement_signed_pending">
                    <?php $this->load->view('delayMonitoringTabsPages/csCommitteePendingViewTab'); ?>
                </div>
                </div>
             </div>
             <div class="tab-pane fade" id="workorderDelay">
                 <div class="delay-tab-card">
                 <h2 class="delay-tab-title">Work Order Pending</h2>
                 <p class="font12Zise"> ( Calculated from Date of Agreement )</p>
                 <div class="delay__grid__view" id="work_order_issued_pending">
                    <?php $this->load->view('delayMonitoringTabsPages/csCommitteePendingViewTab'); ?>
                </div>
                </div>
             </div>
             <!-- <div class="tab-pane fade" id="projplanDelay">
                 <h2 class="delay-tab-title">Project Plan Pending</h2>
                 <p>Content for Project Plan...</p>
             </div> -->
             <!-- <div class="tab-pane fade" id="taskdaysDelay">
                 <h2 class="delay-tab-title">Task & Activities (Pending by Days)</h2>
                 <p>Content for Tasks (Days)...</p>
             </div>
             <div class="tab-pane fade" id="taskperDelay">
                 <h2 class="delay-tab-title">Task & Activities (Pending by %)</h2>
                 <p>Content for Tasks (%)...</p>
             </div>
             <div class="tab-pane fade" id="taskdelay">
                 <h2 class="delay-tab-title">Task & Activities (Delayed)</h2>
                 <p>Content for Delayed Tasks...</p>
             </div>
             <div class="tab-pane fade" id="nocDelay">
                 <h2 class="delay-tab-title">NOC & Dependency Pending</h2>
                 <p>Content for NOC...</p>
             </div>
             <div class="tab-pane fade" id="photosDelay">
                 <h2 class="delay-tab-title">Photos Pending</h2>
                 <p>Content for Photos...</p>
             </div> -->
         </div>
     </div>
 </div>