 <div class="cs-dashboard-tab-warapper">

    <!-- ./tabsnavbar -->
    <div class="tab-content" id="myTabContentcxcxc">
       <div class="tab-pane fade " id="delaycccc" role="tabpanel" aria-labelledby="delay-tab">
          <div class="tab__preview__delay p-2" id="completeDelayedMonitoringAjaxPage">
          </div>
       </div>
       <div class="tab-pane fade show active" id="homexcxc" role="tabpanel" aria-labelledby="home-tab">
          <div class="row gx-2 p-2 mt-3 bg-skyblue d-none">
             <div class="row">
                <div class="col" onclick="basicDetailsPopup('total_departments')">
                   <div class="tender-call-card">
                      <h4><?= $this->lang->line('department') ?></h4>
                      <div class="d-flex justify-content-center">
                         <div>
                            <p></p>
                            <h5><?= isset($basicDetails['total_department']) ? count($basicDetails['total_department']) : 0; ?></h5>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="col">
                   <div class="tender-call-card">
                      <h4><?= $this->lang->line('proposed_projects') ?></h4>
                      <div class="d-flex justify-content-center">
                         <div class="completed" onclick="basicDetailsPopup('total_projects')">
                            <p><?= $this->lang->line('projects') ?></p>
                            <h5><?= isset($basicDetails['total_project']) ? count($basicDetails['total_project']) : 0; ?></h5>
                         </div>
                         <div class="Pending" onclick="basicDetailsPopup('total_projects')">
                            <p style="color:green;"><?= $this->lang->line('amount_cr') ?></p>
                            <h5><?= "" ?></h5>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="col">
                   <div class="tender-call-card">
                      <h4><?= $this->lang->line('cs_committee_approval') ?></h4>
                      <div class="d-flex justify-content-center">
                         <div class="completed" onclick="projectApprovalpopup('cs_committee_completed_cnt')">
                            <p><?= $this->lang->line('projects') ?></p>
                            <h5><?= isset($ProjectApproval['cs_committee_completed_cnt']) ? $ProjectApproval['cs_committee_completed_cnt'] : 0; ?></h5>
                         </div>
                         <div class="Pending" onclick="projectApprovalpopup('cs_committee_completed_cnt')">
                            <p style="color:green;"><?= $this->lang->line('amount_cr') ?></p>
                            <h5><?= "" ?></h5>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="col">
                   <div class="tender-call-card">
                      <h4><?= $this->lang->line('mantri_parishad_approval') ?></h4>
                      <div class="d-flex justify-content-center">
                         <div class="completed" onclick="basicDetailsPopup('total_sanctioned_project')">
                            <p><?= $this->lang->line('projects') ?></p>
                            <h5><?= isset($basicDetails['total_sanctioned_project']) ? count($basicDetails['total_sanctioned_project']) : 0; ?></h5>
                         </div>
                         <div class="Pending" onclick="basicDetailsPopup('total_sanctioned_project')">
                            <p style="color:green;"><?= $this->lang->line('amount_cr') ?></p>
                            <h5><?= isset($basicDetails['total_sanctioned_cost']) ? convertToReadableFormatData($basicDetails['total_sanctioned_cost']) : 0; ?></h5>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="col">
                   <div class="tender-call-card">
                      <h4><?= $this->lang->line('dpr') ?></h4>
                      <div class="d-flex justify-content-center">
                         <div class="completed" onclick="basicDetailsPopup('dpr_completed')">
                            <p><?= $this->lang->line('completed') ?></p>
                            <h5><?= isset($basicDetails['dpr_completed']) ? $basicDetails['dpr_completed'] : 0; ?></h5>
                         </div>
                         <div class="Pending" onclick="basicDetailsPopup('dpr_pending')">
                            <p> <?= $this->lang->line('pending') ?></p>
                            <h5><?= isset($basicDetails['dpr_pending']) ? $basicDetails['dpr_pending'] : 0; ?></h5>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="col">
                   <div class="tender-call-card">
                      <h4> <?= $this->lang->line('noc'); ?></h4>
                      <div class="d-flex justify-content-center">
                         <div class="completed" onclick="">
                            <p><?= $this->lang->line('completed') ?></p>
                            <h5><?= 0; ?></h5>
                         </div>
                         <div class="Pending" onclick="">
                            <p> <?= $this->lang->line('pending') ?></p>
                            <h5><?= 0; ?></h5>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
             <div class="row mt-4">
                <div class="col">
                   <div class="tender-call-card">
                      <h4><?= $this->lang->line('technical_sanction') ?></h4>
                      <div class="d-flex justify-content-center">
                         <div class="completed" onclick="techAdministrativeApprovalPopup('technical_sanction_completed')">
                            <p><?= $this->lang->line('completed') ?></p>
                            <h5><?= isset($techAdministrativeApproval['technical_sanction_completed_cnt']) ? $techAdministrativeApproval['technical_sanction_completed_cnt'] : 0; ?></h5>
                         </div>
                         <div class="Pending" onclick="techAdministrativeApprovalPopup('technical_sanction_pending')">
                            <p> <?= $this->lang->line('pending') ?></p>
                            <h5><?= isset($techAdministrativeApproval['technical_sanction_pending']) ? $techAdministrativeApproval['technical_sanction_pending'] : 0; ?></h5>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="col">
                   <div class="tender-call-card">
                      <h4><?= $this->lang->line('administrative_approval') ?></h4>
                      <div class="d-flex justify-content-center">
                         <div class="completed" onclick="techAdministrativeApprovalPopup('administrative_sanction_completed')">
                            <p><?= $this->lang->line('completed') ?></p>
                            <h5><?= isset($techAdministrativeApproval['administrative_sanction_completed_cnt']) ? $techAdministrativeApproval['administrative_sanction_completed_cnt'] : 0; ?></h5>
                         </div>
                         <div class="Pending" onclick="techAdministrativeApprovalPopup('administrative_sanction_pending')">
                            <p> <?= $this->lang->line('pending') ?></p>
                            <h5><?= isset($techAdministrativeApproval['administrative_sanction_pending']) ? $techAdministrativeApproval['administrative_sanction_pending'] : 0; ?></h5>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="col">
                   <div class="tender-call-card avlok">
                      <h4><?= $this->lang->line('tender') ?></h4>
                      <div class="d-flex justify-content-center">
                         <div class="completed" onclick="tenderDetails('tender_status_total_tenders')">
                            <p><?= $this->lang->line('issued') ?></p>
                            <h5><?= (isset($tenderDetail['tender_status_total_tenders'])) ? $tenderDetail['tender_status_total_tenders'] : 0 ?></h5>
                         </div>
                         <div class="Pending" onclick="tenderDetails('tender_status_tender_pending')">
                            <p> <?= $this->lang->line('pending') ?></p>
                            <h5><?= (isset($tenderDetail['tender_status_tender_pending'])) ? $tenderDetail['tender_status_tender_pending'] : 0 ?></h5>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="col">
                   <div class="tender-call-card">
                      <h4><?= $this->lang->line('work_order') ?></h4>
                      <div class="d-flex justify-content-center">
                         <div class="completed" onclick="workProcessPopup('work_order_issued_yes')">
                            <p><?= $this->lang->line('completed') ?></p>
                            <h5><?= isset($workProcess['work_order_issued_yes']) ? $workProcess['work_order_issued_yes'] : 0; ?></h5>
                         </div>
                         <div class="Pending" onclick="workProcessPopup('work_order_issued_awaiting')">
                            <p> <?= $this->lang->line('pending') ?></p>
                            <h5><?= isset($workProcess['work_order_issued_awaiting']) ? $workProcess['work_order_issued_awaiting'] : 0; ?></h5>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="col">
                   <div class="tender-call-card">
                      <h4><?= $this->lang->line('implementation') ?> </h4>
                      <div class="d-flex justify-content-center">
                         <div class="completed" onclick="workProcessPopup('implementation_yes')">
                            <p><?= $this->lang->line('started'); ?></p>
                            <h5><?= isset($workProcess['implementation_yes']) ? $workProcess['implementation_yes'] : 0; ?></h5>
                         </div>
                         <div class="Pending">
                            <p><?= $this->lang->line('to_be_started'); ?></p>
                            <h5>
                               0
                               <!-- onclick="workProcessPopup('implementation_awaiting')"<//?= isset($workProcess['implementation_awaiting']) ? $workProcess['implementation_awaiting'] : 0; ?> -->
                            </h5>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="col">
                   <div class="tender-call-card">
                      <h4><?= $this->lang->line('menu_project_plan') ?></h4>
                      <div class="d-flex justify-content-center">
                         <div class="completed" onclick="projectPlanData('projectplanCreated')">
                            <p>Created</p>
                            <h5><?= isset($projectPlanDetailsCreated) ? $projectPlanDetailsCreated : ''; ?></h5>
                         </div>
                         <div class="Pending">
                            <p> <?= $this->lang->line('pending') ?></p>
                            <h5><?= isset($projectPlanPending) ? $projectPlanPending : 0; ?></h5>
                         </div>
                      </div>
                   </div>
                </div>
                <!-- <div class="col">
                        <div class="tender-call-card">
                          <h4>Financial Outlay (in Cr.)</h4>
                          <div class="d-flex justify-content-center">
                            <div class="completed"><p>Sanctioned</p><h5><?= isset($basicDetails['total_sanctioned_Outlay']) ? convertToReadableFormatData($basicDetails['total_sanctioned_Outlay']) : 0; ?></h5></div>
                            <div class="Pending"><p>Disbursed</p><h5>0</h5></div>
                          </div>
                        </div>
                        </div> -->
             </div>
          </div>


          <div class="header-title-tab">
             <h2><i class="fas fa-chart-pie"></i>Summary of Projects</h2>
          </div>
          <div class="row ">
             <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-building"></i><?= $this->lang->line('department_agency') ?></h3>
                   <ul class="sub-card-devider">
                      <li>
                         <a href="javascript:void(0);" class="completed">
                            <span class="sub-card-label text-success"><?= $this->lang->line('department') ?></span>
                            <span class="sub-card-label-vl"><?= isset($getDepartment) ? count($getDepartment) : 0; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" class="completed" onclick="basicDetailsPopup('total_agencies')">
                            <span class="sub-card-label text-success"><?= $this->lang->line('executing_agency') ?></span>
                            <span class="sub-card-label-vl"><?= isset($getAgency) ? count($getAgency) : 0;  ?></span>
                         </a>
                      </li>
                   </ul>
                </div>
             </div>
             <!-- ./col -->
             <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-layer-group"></i><?= $this->lang->line('proposed_projects') ?></h3>
                   <ul class="sub-card-devider">
                      <li>
                         <a href="javascript:void(0);" class="completed" onclick="basicDetailsPopup('total_projects')">
                            <span class="sub-card-label text-success"><?= $this->lang->line('projects') ?></span>
                            <span class="sub-card-label-vl"><?= isset($total_project) ? count($total_project) : 0; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0); " class="avlok" onclick="basicDetailsPopup('total_projects_amout')">
                            <span class="sub-card-label text-success"><?= $this->lang->line('amount_cr') ?></span>
                            <span class="sub-card-label-vl"><?= convertToReadableFormatData($totalAmount[0]->total_cost_cr) ?></span>
                         </a>
                      </li>
                   </ul>
                </div>
             </div>
             <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-layer-group"></i>Project Features</h3>
                   <ul class="sub-card-devider">
                      <li>
                         <a href="javascript:void(0);" class="completed" onclick="basicDetailsPopup('critical_projects')">
                            <span class="sub-card-label text-success">Critical <?= $this->lang->line('projects') ?></span>
                            <span class="sub-card-label-vl"><?= isset($criticalProject[0]->project_count) ? $criticalProject[0]->project_count : 0; ?><small><?= isset($criticalProject[0]->total_cost_cr) ? convertToReadableFormatData($criticalProject[0]->total_cost_cr) : 0 ?></small></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="basicDetailsPopup('cm__announcement_projects')">
                            <span class="sub-card-label text-success">CM Announcement Projects</span>
                            <span class="sub-card-label-vl"><?= isset($CMProject[0]->project_count) ? $CMProject[0]->project_count : 0; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="basicDetailsPopup('national_priority_projects')">
                            <span class="sub-card-label text-success">National Priority Projects</span>
                            <span class="sub-card-label-vl"><?= isset($nationalPriorityProject[0]->project_count) ? $nationalPriorityProject[0]->project_count : 0; ?></span>
                         </a>
                      </li>
                   </ul>
                </div>
             </div>


             <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-layer-group"></i>Fund Distribution</h3>
                   <ul class="sub-card-devider">
                      <?php if (!empty($getFundDistribution)) :
                           foreach ($getFundDistribution as $getfundDetail) :
                        ?>
                            <li>
                               <a href="javascript:void(0);">
                                  <span class="sub-card-label text-success">
                                     <?= $getfundDetail->grouping_name ?>
                                  </span>

                                  <span class="sub-card-label-vl">
                                     <?= isset($getfundDetail->total_projects) ? $getfundDetail->total_projects : 0 ?>
                                     (<?= isset($getfundDetail->total_sanction) && $getfundDetail->total_sanction != ''
                                          ? convertToReadableFormatData($getfundDetail->total_sanction)
                                          : '0' ?>)
                                  </span>
                               </a>
                            </li>
                      <?php
                           endforeach;
                        endif; ?>

                   </ul>
                </div>
             </div>


          </div>
          <div class="header-title-tab">
             <h2><i class="fa-solid fa-circle-check"></i>Project Approvals</h2>
          </div>
          <div class="row ">
             <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-user-check"></i>Divisional Committee Approval</h3>
                   <ul class="sub-card-devider">
                      <?php if (!empty($divisionalCommittee)):
                           foreach ($divisionalCommittee as $data):
                        ?>

                            <li>
                               <a href="javascript:void(0);">
                                  <span class="sub-card-label text-success"><?= $data->divisional_status; ?></span>
                                  <span class="sub-card-label-vl"><?= $data->project_count; ?> <?php if (!empty($data->amount)) { ?><small><?= convertToReadableFormatData($data->amount);
                                                                                                                                          } ?></small></span>
                               </a>
                            </li>
                      <?php
                           endforeach;
                        endif; ?>

                   </ul>
                </div>
             </div>
             <!-- ./col -->
             <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-user-check"></i><?= $this->lang->line('cs_committee_approval') ?> </h3>
                   <ul class="sub-card-devider">
                      <li>
                         <a href="javascript:void(0);" onclick="projectApprovalpopup('cs_committee_completed_cnt')">
                            <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                            <span class="sub-card-label-vl"><?= $csCompleted[0]->project_count ?><small><?= convertToReadableFormatData($csCompleted[0]->amount); ?></small></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="projectApprovalpopup('dc_and_cs_committee_completed_cnt')">
                            <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?><small>(Divisional Committee Approval Completed)</small></span>
                            <span class="sub-card-label-vl"><?= $divisionalCompleted[0]->project_count; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="projectApprovalpopup('cs_committee_pending_cnt')">
                            <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small>(CS Committee Approval Pending)</small></span>
                            <span class="sub-card-label-vl"><?= $csPending[0]->project_count; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="projectApprovalpopup('division_committee_approval_pending_cnt')">
                            <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small>(Divisional Committee Approval Pending)</small></span>
                            <span class="sub-card-label-vl"><?= $DivisionalPending[0]->project_count; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="projectApprovalpopup('dc_not_and_cs_committee_completed_cnt')">
                            <span class="sub-card-label  text-danger"><?= $this->lang->line('not_required') ?><small>(Divisional Committee Approval Not Required)</small></span>
                            <span class="sub-card-label-vl"><?= $DivisionalNotRequired[0]->project_count; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="projectApprovalpopup('cs_committee_not_required_cnt')">
                            <span class="sub-card-label text-danger"><?= $this->lang->line('not_required') ?><small>(CS Committee Approval Not Required)</small></span>
                            <span class="sub-card-label-vl"><?= $csNotRequired[0]->project_count; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="projectApprovalpopup('cs_committee_not_updated_cnt')">
                            <span class="sub-card-label text-secondary">Not Updated</span>
                            <span class="sub-card-label-vl"><?= $csNotUpdated[0]->project_count; ?></span>
                         </a>
                      </li>
                   </ul>
                </div>
             </div>
             <!-- ./col -->
             <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-users-gear"></i><?= $this->lang->line('mantri_parishad_approval') ?></h3>
                   <ul class="sub-card-devider">
                      <li>
                         <a href="javascript:void(0);" onclick="projectApprovalpopup('mantri_completed_cnt')">
                            <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                            <span class="sub-card-label-vl"><?= $mantriCompleted[0]->project_count; ?><small><?= convertToReadableFormatData($mantriCompleted[0]->amount); ?></small></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="projectApprovalpopup('mantri_pending_cnt')">
                            <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small>(Mantri Parishad Approval Pending)</small></span>
                            <span class="sub-card-label-vl"><?= $mantriPending[0]->project_count; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="projectApprovalpopup('cs_committee_pending_cnt')">
                            <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small>(CS Committee Approval Pending)</small></span>
                            <span class="sub-card-label-vl"><?= $mantricsPending[0]->project_count; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="projectApprovalpopup('division_committee_approval_pending_cnt')">
                            <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small>(Divisional Committee Approval Pending)</small></span>
                            <span class="sub-card-label-vl"><?= $mantriDivisionalPending[0]->project_count; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="projectApprovalpopup('mantri_not_required_cnt')">
                            <span class="sub-card-label text-danger"><?= $this->lang->line('not_required') ?><small>(Mantri Parishad Approval Not Required)</small></span>
                            <span class="sub-card-label-vl"><?= $mantriNotRequired[0]->project_count; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="projectApprovalpopup('mantri_not_updated_cnt')">
                            <span class="sub-card-label text-secondary">Not Updated</span>
                            <span class="sub-card-label-vl"><?= $mantriNotUpdated[0]->project_count; ?></span>
                         </a>
                      </li>
                   </ul>
                </div>
             </div>
             <!-- ./col -->
             <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-people-roof"></i>SFC/EFC/PSC Approval</h3>
                   <ul class="sub-card-devider">
                      <?php if (!empty($sfc_efc_psc_approvals)):
                           foreach ($sfc_efc_psc_approvals as $data): ?>
                            <li>
                               <a href="javascript:void(0);" onclick="projectApprovalpopup('sfc_efc_psc_completed_cnt')">
                                  <span class="sub-card-label text-success"><?= $data->sfc_status; ?></span>
                                  <span class="sub-card-label-vl"><?= $data->project_count; ?><small><?= convertToReadableFormatData($data->amount); ?></small></span>
                               </a>
                            </li>
                      <?php
                           endforeach;
                        endif; ?>

                   </ul>
                </div>
             </div>
             <!-- ./col -->
          </div>
          <div class="header-title-tab">
             <h2><i class="far fa-hourglass-half"></i>DPR Process</h2>
          </div>
          <div class="row ">
             <div class="col-xl-4 col-lg-4 col-md-5 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-file-alt"></i><?= $this->lang->line('dpr') ?></h3>
                   <ul class="sub-card-devider">
                      <?php if (!empty($dpr_status)):
                           foreach ($dpr_status as $data): ?>
                            <li>
                               <a href="javascript:void(0);" onclick="basicDetailsPopup('dpr_completed')">
                                  <span class="sub-card-label text-success"><?= $data->status ?></span>
                                  <span class="sub-card-label-vl"><?= isset($data->project_count) ? $data->project_count : 0; ?><small><?= isset($data->amount) ? convertToReadableFormatData($data->amount) : 0; ?> </small></span>
                               </a>
                            </li>
                      <?php
                           endforeach;
                        endif; ?>

                   </ul>
                </div>
             </div>
             <!-- ./col -->
             <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-tools"></i><?= $this->lang->line('technical_sanction') ?></h3>
                   <ul class="sub-card-devider">
                      <li>
                         <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('technical_sanction_completed')">
                            <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                            <span class="sub-card-label-vl"><?= isset($TechnicalCompleted[0]->project_count) ? $TechnicalCompleted[0]->project_count : 0; ?><small><?= isset($TechnicalCompleted[0]->amount) ? convertToReadableFormatData($TechnicalCompleted[0]->amount) : 0; ?></small></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('technical_sanction_pending')">
                            <span class="sub-card-label text-danger"> <?= $this->lang->line('pending') ?><small>(DPR Prepared)</small></span>
                            <span class="sub-card-label-vl"><?= isset($TechnicalPending[0]->project_count) ? $TechnicalPending[0]->project_count : 0; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('technical_sanction_pending_dpr')">
                            <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?> <small>(DPR Under Preparation)</small></span>
                            <span class="sub-card-label-vl"><?= isset($TechnicalDPRPending[0]->project_count) ? $TechnicalDPRPending[0]->project_count : 0; ?></span>
                         </a>
                      </li>
                      <!-- <li>
                                 <a href="javascript:void(0);">
                                   <span class="sub-card-label text-danger"></?= $this->lang->line('pending')?> (DPR Not Updated)</span>
                                   
                                   <span class="sub-card-label-vl"></?= isset($techAdministrativeApproval['technical_sanction_pending_dpr_null']) ? $techAdministrativeApproval['technical_sanction_pending_dpr_null'] : 0; ?></span>
                                 </a>
                                 </li> -->
                      <li>
                         <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('technical_sanction_not_required')">
                            <span class="sub-card-label text-danger"><?= $this->lang->line('not_required') ?></span>
                            <span class="sub-card-label-vl"><?= isset($TechnicalNotRequired[0]->project_count) ? $TechnicalNotRequired[0]->project_count : 0; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('technical_sanction_not_updated')">
                            <span class="sub-card-label text-secondary">Not Updated</span>
                            <span class="sub-card-label-vl"><?= isset($TechnicalNotUpdated[0]->project_count) ? $TechnicalNotUpdated[0]->project_count : 0; ?></span>
                         </a>
                      </li>
                   </ul>
                </div>
             </div>
             <!-- ./col -->
             <div class="col-xl-4 col-lg-4 col-md-3 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-user-tie"></i><?= $this->lang->line('administrative_approval') ?></h3>
                   <ul class="sub-card-devider">
                      <?php if (!empty($administrative_sanction)):
                           foreach ($administrative_sanction as $data): ?>
                            <li>
                               <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('administrative_sanction_completed')">
                                  <span class="sub-card-label text-success"><?= $data->status ?></span>
                                  <span class="sub-card-label-vl"><?= isset($data->project_count) ? $data->project_count : 0; ?><small><?= isset($data->amount) ? convertToReadableFormatData($data->amount) : 0; ?></small></span>
                               </a>
                            </li>
                      <?php
                           endforeach;
                        endif; ?>

                   </ul>
                </div>
             </div>
             <!-- ./col -->
          </div>
          <div class="header-title-tab">
             <h2><i class="fa-solid fa-circle-half-stroke"></i>Tender Process</h2>
          </div>
          <div class="row ">
             <!-- tendet status -->
             <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-file-signature"></i><?= $this->lang->line('tender') ?></h3>
                   <ul class="sub-card-devider">
                      <li onclick="tenderDetails('tender_status_tender_pending')">
                         <a href="javascript:void(0);">
                            <span class="sub-card-label text-danger"> <?= $this->lang->line('pending') ?></span>
                            <span class="sub-card-label-vl"><?= (isset($tender_published->project_count)) ? $tender_published->project_count : 0 ?></span>
                         </a>
                      </li>
                      <li onclick="tenderDetails('tender_status_total_tenders')">
                         <a href="javascript:void(0);">
                            <span class="sub-card-label text-success">Floated</span>
                            <span class="sub-card-label-vl"><?= (isset($tenderSummary->tender_status_total_tenders)) ? $tenderSummary->tender_status_total_tenders : 0 ?></span>
                         </a>
                      </li>
                      <li onclick="tenderDetails('total_tender_successful_yes')">
                         <a href="javascript:void(0);">
                            <span class="sub-card-label text-success">Tender Successful </span>
                            <span class="sub-card-label-vl"><?= (isset($tenderSummary->tender_status_tender_successful)) ? $tenderSummary->tender_status_tender_successful : 0 ?></span>
                         </a>
                      </li>
                      <li onclick="tenderDetails('total_tender_successful_in_progress')">
                         <a href="javascript:void(0);">
                            <span class="sub-card-label text-danger">Tender Ongoing </span>
                            <span class="sub-card-label-vl"><?= (isset($tenderSummary->tender_status_tender_ongoing)) ? $tenderSummary->tender_status_tender_ongoing : 0 ?></span>
                         </a>
                      </li>
                      <li onclick="tenderDetails('tender_status_tender_firstCall')">
                         <a href="javascript:void(0);">
                            <span class="sub-card-label text-danger">Fisrt Call </span>
                            <span class="sub-card-label-vl"><?= (isset($tenderSummary->tender_status_tender_firstCall)) ? $tenderSummary->tender_status_tender_firstCall : 0 ?></span>
                         </a>
                      </li>
                      <li onclick="tenderDetails('tender_status_tender_secondCall')">
                         <a href="javascript:void(0);">
                            <span class="sub-card-label text-danger">Second Call </span>
                            <span class="sub-card-label-vl"><?= (isset($tenderSummary->tender_status_tender_secondCall)) ? $tenderSummary->tender_status_tender_secondCall : 0 ?></span>
                         </a>
                      </li>
                      <li onclick="tenderDetails('tender_status_tender_ThirdCall')">
                         <a href="javascript:void(0);">
                            <span class="sub-card-label text-danger">Third Call </span>
                            <span class="sub-card-label-vl"><?= (isset($tenderSummary->tender_status_tender_ThirdCall)) ? $tenderSummary->tender_status_tender_ThirdCall : 0 ?></span>
                         </a>
                      </li>
                      <li onclick="tenderDetails('tender_status_tender_failed')">
                         <a href="javascript:void(0);">
                            <span class="sub-card-label text-danger">Latest Call (Failed) </span>
                            <span class="sub-card-label-vl"><?= (isset($tenderSummary->tender_status_tender_failed)) ? $tenderSummary->tender_status_tender_failed : 0 ?></span>
                         </a>
                      </li>
                   </ul>
                </div>
             </div>
             <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-microscope"></i>Technical Evaluation (Out of Tender Floated)</h3>
                   <ul class="sub-card-devider">

                      <?php if (!empty($technical_evaluation)):
                           foreach ($technical_evaluation as $data): ?>
                            <li>
                               <a href="javascript:void(0);" onclick="basicDetailsPopup('dpr_completed')">
                                  <span class="sub-card-label text-success"><?= $data->status ?></span>
                                  <span class="sub-card-label-vl"><?= isset($data->project_count) ? $data->project_count : 0; ?></span>
                               </a>
                            </li>
                      <?php
                           endforeach;
                        endif; ?>
                      <!-- <li>
                                 <a href="javascript:void(0);" onclick="tenderDetails('technical_evaluation_pending')">
                                    <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?></span>
                                    <span class="sub-card-label-vl"><?= $basicDetails['technical_evaluation_pending'] ?></span>
                                 </a>
                              </li>
                              <li>
                                 <a href="javascript:void(0);" onclick="tenderDetails('technical_evaluation_not_updated')">
                                    <span class="sub-card-label text-secondary">Not Updated</span>
                                    <span class="sub-card-label-vl"><?= $basicDetails['technical_evaluation_not_updated'] ?></span>
                                 </a>
                              </li> -->
                   </ul>
                </div>
             </div>
             <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-calculator"></i>Financial Evaluation (Out of Tender Floated)</h3>
                   <ul class="sub-card-devider">

                      <?php if (!empty($financial_evaluation)):
                           foreach ($financial_evaluation as $data): ?>
                            <li>
                               <a href="javascript:void(0);" onclick="basicDetailsPopup('dpr_completed')">
                                  <span class="sub-card-label text-success"><?= $data->status ?></span>
                                  <span class="sub-card-label-vl"><?= isset($data->project_count) ? $data->project_count : 0; ?></span>
                               </a>
                            </li>
                      <?php
                           endforeach;
                        endif; ?>
                      <!-- <li>
                                 <a href="javascript:void(0);" onclick="tenderDetails('financial_evaluation_pending')">
                                    <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small>(TE Completed)</small></span>
                                    <span class="sub-card-label-vl"><?= $basicDetails['financial_evaluation_pending'] ?></span>
                                 </a>
                              </li>
                              <li>
                                 <a href="javascript:void(0);" onclick="tenderDetails('financial_evaluation_pending_te_pendnig')">
                                    <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small>(TE Pending)</small></span>
                                    <span class="sub-card-label-vl"><?= $basicDetails['financial_evaluation_pending_te_pendnig'] ?></span>
                                 </a>
                              </li>
                              <li>
                                 <a href="javascript:void(0);" onclick="tenderDetails('financial_evaluation_not_updated')">
                                    <span class="sub-card-label text-secondary">Not Updated</span>
                                    <span class="sub-card-label-vl"><?= $basicDetails['financial_evaluation_not_updated'] ?></span>
                                 </a>
                              </li> -->
                   </ul>
                </div>
             </div>
             <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-money-bill-wave"></i>Financial Sanction (Out of Tender Floated)</h3>
                   <ul class="sub-card-devider">

                      <?php if (!empty($financial_sanction)):
                           foreach ($financial_sanction as $data): ?>
                            <li>
                               <a href="javascript:void(0);" onclick="basicDetailsPopup('dpr_completed')">
                                  <span class="sub-card-label text-success"><?= $data->status ?></span>
                                  <span class="sub-card-label-vl"><?= isset($data->project_count) ? $data->project_count : 0; ?></span>
                               </a>
                            </li>
                      <?php
                           endforeach;
                        endif; ?>
                      <!-- <li>
                                 <a href="javascript:void(0);" onclick="tenderDetails('financial_sanction_pending')">
                                    <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small> (FE Completed)</small></span>
                                    <span class="sub-card-label-vl"><?= $basicDetails['financial_sanction_pending'] ?></span>
                                 </a>
                              </li>
                              <li>
                                 <a href="javascript:void(0);" onclick="tenderDetails('financial_sanction_pending_fe_pending')">
                                    <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?> <small>(FE Pending)</small></span>
                                    <span class="sub-card-label-vl"><?= $basicDetails['financial_sanction_pending_fe_pending'] ?></span>
                                 </a>
                              </li>
                              <li>
                                 <a href="javascript:void(0);" onclick="tenderDetails('financial_sanction_pending_Te_pending')">
                                    <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?> <small>(TE Pending)</small></span>
                                    <span class="sub-card-label-vl"><?= $basicDetails['financial_sanction_pending_Te_pending'] ?></span>
                                 </a>
                              </li>
                              <li>
                                 <a href="javascript:void(0);" onclick="tenderDetails('financial_sanction_not_updated')">
                                    <span class="sub-card-label text-secondary">Not Updated</span>
                                    <span class="sub-card-label-vl"><?= $basicDetails['financial_sanction_not_updated'] ?></span>
                                 </a>
                              </li> -->
                   </ul>
                </div>
             </div>
          </div>
          <div class="header-title-tab">
             <h2><i class="fa-solid fa-users"></i>Contractor Onboarding</h2>
          </div>
          <div class="row ">
             <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-user-plus"></i>Contractor Onboarded</h3>
                   <ul class="sub-card-devider">
                      <?php if (!empty($vender_onboard)):
                           foreach ($vender_onboard as $data):

                        ?>
                            <li>
                               <a href="javascript:void(0);" onclick="workProcessPopup('vender_on_board_yes')">
                                  <span class="sub-card-label text-success"> <?= $data->status; ?></span>
                                  <span class="sub-card-label-vl"><?= isset($data->project_count) ? $data->project_count : 0; ?></span>
                               </a>
                            </li>
                      <?php
                           endforeach;
                        endif; ?>
                   </ul>
                </div>
             </div>
             <!-- LOI status -->
             <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-envelope-open-text"></i><?= $this->lang->line('LOI_Status') ?></h3>
                   <ul class="sub-card-devider">
                      <?php if (!empty($loi_issued)):
                           foreach ($loi_issued as $data):

                        ?>
                            <li>
                               <a href="javascript:void(0);" onclick="workProcessPopup('vender_on_board_yes')">
                                  <span class="sub-card-label text-success"> <?= $data->status; ?></span>
                                  <span class="sub-card-label-vl"><?= isset($data->project_count) ? $data->project_count : 0; ?></span>
                               </a>
                            </li>
                      <?php
                           endforeach;
                        endif; ?>

                   </ul>
                </div>
             </div>
             <!-- ./col -->
             <!-- agreement status -->
             <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-file-contract"></i>Agreement Status </h3>
                   <ul class="sub-card-devider">
                      <?php if (!empty($agreement_signed)):
                           foreach ($agreement_signed as $data):

                        ?>
                            <li>
                               <a href="javascript:void(0);" onclick="workProcessPopup('vender_on_board_yes')">
                                  <span class="sub-card-label text-success"> <?= $data->status; ?></span>
                                  <span class="sub-card-label-vl"><?= isset($data->project_count) ? $data->project_count : 0; ?></span>
                               </a>
                            </li>
                      <?php
                           endforeach;
                        endif; ?>
                   </ul>
                </div>
             </div>
             <!-- ./col -->
             <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-briefcase"></i><?= $this->lang->line('work_order') ?></h3>
                   <ul class="sub-card-devider">
                      <?php if (!empty($work_order_issued)):
                           foreach ($work_order_issued as $data):

                        ?>
                            <li>
                               <a href="javascript:void(0);" onclick="workProcessPopup('vender_on_board_yes')">
                                  <span class="sub-card-label text-success"> <?= $data->status; ?></span>
                                  <span class="sub-card-label-vl"><?= isset($data->project_count) ? $data->project_count : 0; ?></span>
                               </a>
                            </li>
                      <?php
                           endforeach;
                        endif; ?>
                   </ul>
                </div>
             </div>
          </div>
          <div class="header-title-tab">
             <h2><i class="fa-solid fa-desktop"></i>Progress Monitoring</h2>
          </div>
          <div class="row ">
             <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-project-diagram"></i><?= $this->lang->line('menu_project_plan') ?></h3>
                   <ul class="sub-card-devider">
                      <li>
                         <a href="javascript:void(0);" onclick="projectPlanData('projectplanCreated')">
                            <span class="sub-card-label text-success">Created</span>
                            <span class="sub-card-label-vl"><?= isset($prjectPlanSummary->planCreatedCnt) ? $prjectPlanSummary->planCreatedCnt : ''; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="projectPlanData('projectPlanPending')">
                            <span class="sub-card-label text-danger"> <?= $this->lang->line('pending') ?></span>
                            <span class="sub-card-label-vl"><?= isset($prjectPlanSummary->pendingCnt) ? $prjectPlanSummary->pendingCnt : 0; ?></span>
                         </a>
                      </li>
                   </ul>
                </div>
             </div>
             <!-- ./col -->
             <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-cogs"></i><?= $this->lang->line('implementation') ?></h3>
                   <ul class="sub-card-devider">
                      <li>
                         <a href="javascript:void(0);" onclick="workProcessPopup('implementation_yes')">
                            <span class="sub-card-label text-success"><?= $this->lang->line('started'); ?></span>
                            <span class="sub-card-label-vl"><?= isset($implementationSummary->implementation_start) ? $implementationSummary->implementation_start : 0; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="workProcessPopup('implementation_awaiting')">
                            <span class="sub-card-label text-danger"><?= $this->lang->line('to_be_started'); ?></span>
                            <span class="sub-card-label-vl"><?= isset($implementationSummary->implementation_pending) ? $implementationSummary->implementation_pending : 0; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="workProcessPopup('implementation_awaiting')">
                            <span class="sub-card-label text-danger">
                               <?= $this->lang->line('not_updated') ?>
                            </span>
                            <span class="sub-card-label-vl">
                               <?= isset($implementationSummary->implementation_not_updated)
                                    ? $implementationSummary->implementation_not_updated
                                    : 0; ?>
                            </span>
                         </a>
                      </li>
                   </ul>
                </div>
             </div>
             <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-id-badge"></i>NOC's</h3>
                   <ul class="sub-card-devider">
                      <li>
                         <a href="javascript:void(0);">
                            <span class="sub-card-label text-success">Projects Where NOC's Created</span>
                            <span class="sub-card-label-vl"><?= isset($NocSummary->distinct_noc) ? $NocSummary->distinct_noc : 0; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);">
                            <span class="sub-card-label text-danger">NOC's Created</span>
                            <span class="sub-card-label-vl"><?= isset($NocSummary->totol_noc) ? $NocSummary->totol_noc : 0; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);">
                            <span class="sub-card-label text-danger">NOC's Completed</span>
                            <span class="sub-card-label-vl"><?= isset($NocSummary->noc_completed) ? $NocSummary->noc_completed : 0; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);">
                            <span class="sub-card-label text-danger">NOC's Pending</span>
                            <span class="sub-card-label-vl"><?= isset($NocSummary->noc_pending) ? $NocSummary->noc_pending : 0; ?></span>
                         </a>
                      </li>
                   </ul>
                </div>
             </div>
             <!-- ./col -->
             <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 mb-2">
                <div class="summary-card">
                   <h3 class="summary-title"><i class="fas fa-id-badge"></i><?= $this->lang->line('land_acquisition'); ?></h3>
                   <ul class="sub-card-devider">
                      <li>
                         <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_required_yes')">
                            <span class="sub-card-label text-success"> <?= $this->lang->line('completed'); ?></span>
                            <span class="submenu-label-vl"><?= isset($laAcquisition->la_project_count) ? $laAcquisition->la_project_count : 0;  ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_required_no')">
                            <span class="sub-card-label text-danger"> <?= $this->lang->line('not_required'); ?></span>
                            <span class="submenu-label-vl"><?= isset($laAcquisition->la_project_count_No) ? $laAcquisition->la_project_count_No : 0; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_status_started')">
                            <span class="submenu-label"><?= $this->lang->line('started'); ?></span>
                            <span class="submenu-label-vl"><?= isset($laAcquisition->la_status_started) ? $laAcquisition->la_status_started : 0; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_status_to_be_started')">
                            <span class="submenu-label"><?= $this->lang->line('to_be_started'); ?></span>
                            <span class="submenu-label-vl"><?= isset($laAcquisition->la_status_to_be_started) ? $laAcquisition->la_status_to_be_started : 0; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_status_pending_for_approval')">
                            <span class="sub-card-label text-danger">Pending For Approval</span>
                            <span class="submenu-label-vl"><?= isset($laAcquisition->la_status_pending_for_Approval) ? $laAcquisition->la_status_pending_for_Approval : 0; ?></span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_type_public')">
                            <span class="submenu-label"><?= $this->lang->line('public'); ?></span>
                            <span class="submenu-label-vl"><?= isset($laAcquisition->la_land_type_public) ? $laAcquisition->la_land_type_public : 0; ?> (<?= isset($laAcquisition->la_land_area_public) ? number_format($laAcquisition->la_land_area_public, 2) : 0; ?> in Acres)</span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_type_private')">
                            <span class="submenu-label"><?= $this->lang->line('private'); ?></span>
                            <span class="submenu-label-vl"><?= isset($laAcquisition->la_land_type_private) ? $laAcquisition->la_land_type_private : 0; ?> (<?= isset($laAcquisition->la_land_area_private) ? number_format($laAcquisition->la_land_area_private, 2) : 0; ?> in Acres)</span>
                         </a>
                      </li>
                      <li>
                         <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_type_both')">
                            <span class="submenu-label"><?= $this->lang->line('both'); ?></span>
                            <span class="submenu-label-vl"><?= isset($laAcquisition->la_land_type_both) ? $laAcquisition->la_land_type_both : 0; ?> (<?= isset($laAcquisition->la_land_area_both) ? number_format($laAcquisition->la_land_area_both, 2) : 0; ?> in Acres)</span>
                         </a>
                      </li>
                      <!-- <li>
                                 <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_area_area')">
                                   <span class="submenu-label"><= $this->lang->line('area_acres'); ?></span>
                                   <span class="submenu-label-vl"><= isset($landAcquisition['land_acquisition_area_area']) ? $landAcquisition['land_acquisition_area_area'] : 0; ?></span>
                                 </a>
                                 </li> -->
                      <li>
                         <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_area_amt')">
                            <span class="submenu-label">LA <?= $this->lang->line('amount'); ?></span>
                            <span class="submenu-label-vl">
                               <?= isset($laAcquisition->sum_acquisition_amount)
                                    ? number_format($laAcquisition->sum_acquisition_amount, 2)
                                    : '0.00'; ?> Cr.
                               (<?= isset($laAcquisition->acquisition_project_count) ? $laAcquisition->acquisition_project_count : 0 ?>)
                            </span>
                         </a>
                      </li>

                      <li>
                         <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_area_compensation_amt')">
                            <span class="submenu-label"><?= $this->lang->line('compensation_amount'); ?></span>
                            <span class="submenu-label-vl">
                               <?= isset($laAcquisition->sum_compensation_amount)
                                    ? number_format($laAcquisition->sum_compensation_amount, 2)
                                    : '0.00'; ?> Cr.
                               (<?= isset($laAcquisition->compensation_project_count) ? $laAcquisition->compensation_project_count : 0 ?>)
                            </span>
                         </a>
                      </li>
                   </ul>
                </div>
             </div>
             <div class=" bg-skyblue">
                <div class=" ">
                   <?php if (isset($categoryProjectArr) && !empty($categoryProjectArr)) {
                        $totalItems = count($categoryProjectArr);
                        foreach ($categoryProjectArr as $key => $category) { ?>
                         <?php if ($key % 6 == 0) { ?>
                            <div class="row mt-4 d-none">
                            <?php } ?>
                            <div class="col" onclick="basicDetailsPopup('<?= $category->category_name ?>',<?= $category->project_category_id ?>)">
                               <div class="category-card">
                                  <p><?= $category->category_name ?></p>
                                  <h3><?= $category->project_category_count ?></h3>
                               </div>
                            </div>
                            <?php if ($key % 6 == 5 || $key == $totalItems - 1) { ?>
                            </div>
                         <?php } ?>
                   <?php  }
                     } ?>
                   <div class="header-title-tab d-none">
                      <h2><?= $this->lang->line('financial_outlay') ?></h2>
                   </div>
                   <div class="row d-none">
                      <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 mb-2">
                         <div class="summary-card">
                            <h3 class="summary-title"><?= $this->lang->line('department') ?></h3>
                            <ul class="sub-card-devider">
                               <li>
                                  <a href="javascript:void(0);" onclick="basicDetailsPopup('total_departments')">
                                     <span class="sub-card-label text-success"><?= $this->lang->line('sanctioned') ?></span>
                                     <span class="sub-card-label-vl"><?= (isset($fundingAgencyArr['department'])) ? convertToReadableFormatData($fundingAgencyArr['department']) : 0 ?></span>
                                  </a>
                               </li>
                               <li>
                                  <a href="javascript:void(0);">
                                     <span class="sub-card-label text-secondary"><?= $this->lang->line('finance_released') ?></span>
                                     <span class="sub-card-label-vl"><?= 0; ?></span>
                                  </a>
                               </li>
                               <li>
                                  <a href="javascript:void(0);">
                                     <span class="sub-card-label text-danger"> <?= $this->lang->line('finance_disbursed') ?></span>
                                     <span class="sub-card-label-vl"><?= 0; ?></span>
                                  </a>
                               </li>
                            </ul>
                         </div>
                      </div>
                      <!-- ./col -->
                      <?php
                        if (isset($fundingAgencyArr['donor_agency']) && !empty($fundingAgencyArr['donor_agency'])) {
                           foreach ($fundingAgencyArr['donor_agency'] as $ky => $agency) {  ?>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 mb-2">
                               <div class="summary-card">
                                  <h3 class="summary-title"><?= $agency['agency_name'] ?></h3>
                                  <ul class="sub-card-devider">
                                     <li>
                                        <a href="javascript:void(0);" onclick="funcdingAgenciesData('funcdingAgency','<?= $agency['agency_id'] ?>')">
                                           <span class="sub-card-label text-success"><?= $this->lang->line('sanctioned') ?></span>
                                           <span class="sub-card-label-vl"><?= convertToReadableFormatData($agency['agency_amount']) ?></span>
                                        </a>
                                     </li>
                                  </ul>
                               </div>
                            </div>
                      <?php   }
                        }
                        ?>
                      <!-- ./col -->
                   </div>
                </div>
             </div>
          </div>
          <div class="tender-progress-tab">
             <div class="cs-dashboard-tab-warapper">
                <div class="cs-tabs-navbar">
                   <ul class="nav nav-tabs" id="projectProgressMyTab" role="tablist">
                      <li class="nav-item" role="presentation">
                         <button class="nav-link active" id="physicalProgress-tab" data-toggle="tab" data-target="#physicalProgress" type="button" role="tab" aria-controls="physicalProgress" aria-selected="true"><?= $this->lang->line('no_of_project_physical_progress') ?></button>
                      </li>
                      <li class="nav-item" role="presentation">
                         <button class="nav-link" id="physicalProgressdelay-tab" data-toggle="tab" data-target="#physicalProgressdelay" type="button" role="tab" aria-controls="physicalProgressdelay" aria-selected="true"><?= $this->lang->line('no_of_project_physical_progress_late') ?></button>
                      </li>
                   </ul>
                </div>
                <div class="tab-content p-2">
                   <div class="tab-pane fade show active" id="physicalProgress">
                      <!-- tendet status -->
                      <div class="tender__status__card mb-1">
                         <div class="summary-card cm-summary-card physical_summary__card cs__dashboard__progress">
                            <h3 class="summary-title">
                               <i class="fas fa-chart-line"></i>Physical Progress (Where contractor Onboarded)
                               <div class="btn-toolbar btn__view__more">
                                  <button type="button" class="btn btn-info" id="viewMoreBtn">View More <i class="fas fa-arrow-right"></i></button>
                               </div>
                            </h3>
                            <div class="cm-summary-card-body bg-white">
                               <ul class="cm-list-dt progress__stats__list">
                                  <li class="work-not-started" onclick="physicalProgressPopup('not_started')">
                                     <span class="nivida-count"><?= (isset($physicalProgressSummary) && !empty($physicalProgressSummary)) ? $physicalProgressSummary->no_progress : 0 ?></span>
                                     <span class="nivida-label">NO Progress</span>
                                  </li>
                                  <li class="work-progress__step__1" onclick="physicalProgressPopup('started_1_10')">
                                     <span class="nivida-count text-dark"><?= (isset($physicalProgressSummary) && !empty($physicalProgressSummary)) ? $physicalProgressSummary->progress_1_10 : 0 ?></span>
                                     <span class="nivida-label text-dark">1-10% </span>
                                  </li>
                                  <li class="work-progress__step__2" onclick="physicalProgressPopup('started_11_25')">
                                     <span class="nivida-count text-dark"><?= (isset($physicalProgressSummary) && !empty($physicalProgressSummary)) ? $physicalProgressSummary->progress_11_25 : 0 ?></span>
                                     <span class="nivida-label text-dark">11-25% </span>
                                  </li>
                                  <li class="work-progress__step__3" onclick="physicalProgressPopup('started_26_50')">
                                     <span class="nivida-count text-dark"><?= (isset($physicalProgressSummary) && !empty($physicalProgressSummary)) ? $physicalProgressSummary->progress_26_50 : 0 ?></span>
                                     <span class="nivida-label text-dark">26-50% </span>
                                  </li>
                                  <li class="work-progress__step__4" onclick="physicalProgressPopup('started_51_75')">
                                     <span class="nivida-count text-dark"><?= (isset($physicalProgressSummary) && !empty($physicalProgressSummary)) ? $physicalProgressSummary->progress_51_75 : 0 ?></span>
                                     <span class="nivida-label text-dark">51-75% </span>
                                  </li>
                                  <li class="work-progress__step__5" onclick="physicalProgressPopup('started_76_99')">
                                     <span class="nivida-count"><?= (isset($physicalProgressSummary) && !empty($physicalProgressSummary)) ? $physicalProgressSummary->progress_76_99 : 0 ?></span>
                                     <span class="nivida-label">76-99% </span>
                                  </li>
                                  <li class="work-progress__step__completed" onclick="physicalProgressPopup('completed')">
                                     <span class="nivida-count"><?= (isset($physicalProgressSummary) && !empty($physicalProgressSummary)) ? $physicalProgressSummary->progress_100 : 0 ?></span>
                                     <span class="nivida-label">100%</span>
                                  </li>
                               </ul>
                            </div>
                         </div>
                         <div class="tender-report-data" id="onClickViewMoreToShow" style="display: none; margin-top: 15px;">
                            <div class="table-responsive table-grid-view reports__table__list" id="updateDepartmentWiseProgressDataa">
                            </div>
                         </div>
                      </div>
                   </div>
                   <div class="tab-pane fade" id="physicalProgressdelay">
                      <div class="tender__status__card project-progress-delay mb-1">
                         <div class="summary-card cm-summary-card physical_summary__card cs__dashboard__progress">
                            <h3 class="summary-title">
                               <i class="fas fa-chart-line"></i>Physical Progress (Where contractor Onboarded)
                               <div class="btn-toolbar btn__view__more">
                                  <button type="button" class="btn btn-info" id="viewMoreBtnDelay">View More <i class="fas fa-arrow-right"></i></button>
                               </div>
                            </h3>
                            <div class="cm-summary-card-body bg-white">
                               <ul class="cm-list-dt progress__stats__list delaydatacards">
                                  <li class="work-not-started" onclick="physicalProgressPopup('no_difference')">
                                     <span class="nivida-count"><?= (isset($projectdelayaProgresspercent) && !empty($projectdelayaProgresspercent)) ? $projectdelayaProgresspercent->no_difference : 0 ?></span>
                                     <span class="nivida-label">On Track</span>
                                  </li>
                                  <li class="work-progress__step__1" onclick="physicalProgressPopup('diff_1_10')">
                                     <span class="nivida-count text-dark"><?= (isset($projectdelayaProgresspercent) && !empty($projectdelayaProgresspercent)) ? $projectdelayaProgresspercent->diff_1_10 : 0 ?></span>
                                     <span class="nivida-label text-dark">1-10% </span>
                                  </li>
                                  <li class="work-progress__step__2" onclick="physicalProgressPopup('diff_11_25')">
                                     <span class="nivida-count text-dark"><?= (isset($projectdelayaProgresspercent) && !empty($projectdelayaProgresspercent)) ? $projectdelayaProgresspercent->diff_11_25 : 0 ?></span>
                                     <span class="nivida-label text-dark">11-25% </span>
                                  </li>
                                  <li class="work-progress__step__3" onclick="physicalProgressPopup('diff_26_50')">
                                     <span class="nivida-count text-dark"><?= (isset($projectdelayaProgresspercent) && !empty($projectdelayaProgresspercent)) ? $projectdelayaProgresspercent->diff_26_50 : 0 ?></span>
                                     <span class="nivida-label text-dark">26-50% </span>
                                  </li>
                                  <li class="work-progress__step__4" onclick="physicalProgressPopup('diff_51_75')">
                                     <span class="nivida-count text-dark"><?= (isset($projectdelayaProgresspercent) && !empty($projectdelayaProgresspercent)) ? $projectdelayaProgresspercent->diff_51_75 : 0 ?></span>
                                     <span class="nivida-label text-dark">51-75% </span>
                                  </li>
                                  <li class="work-progress__step__5" onclick="physicalProgressPopup('diff_76_100')">
                                     <span class="nivida-count"><?= (isset($projectdelayaProgresspercent) && !empty($projectdelayaProgresspercent)) ? $projectdelayaProgresspercent->diff_76_100 : 0 ?></span>
                                     <span class="nivida-label">76-100% </span>
                                  </li>
                                  <!-- <li class="work-progress__step__completed" onclick="physicalProgressPopup('diff_0_100')">
                                             <span class="nivida-count"><= (isset($projectdelayaProgresspercent) && !empty($projectdelayaProgresspercent)) ? $projectdelayaProgresspercent->diff_0_100 : 0 ?></span>
                                             <span class="nivida-label">100%</span>
                                             </li> -->
                               </ul>
                            </div>
                         </div>
                         <div class="tender-report-data" id="onClickViewMoreToShowdelay" style="display: none; margin-top: 15px;">
                            <div class="table-responsive table-grid-view reports__table__list" id="updateDepartmentWisedelayProgressDataa">
                            </div>
                         </div>
                      </div>
                   </div>
                   <!-- ./physicalProgressdelay -->
                </div>
             </div>
          </div>
          <div class="anlytics-dashboard d-none">
             <div class="header-title-tab">
                <h2><i class="fa-solid fa-desktop"></i>Task And Activity Monitoring
                   <span class="toggle-accordian-btn stretched-link" id="anlyticsDashboardBtn">
                      <i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span>
                </h2>
             </div>
             <div class="card-hide">
                <div class="row d-none" id="visualization">
                   <div class="details-card-view graph-view-card col-md-12">
                      <div class="card simastha-card-light mb-3">
                         <div class="card-body pb-3 pt-2">
                            <div class="row mb-2">
                               <div class="col-xl-4">
                                  <div class="card border">
                                     <div class="card-body avlok">
                                        <figure class="highcharts-figure">
                                           <div id="demo-pie" class="chart-container"></div>
                                        </figure>
                                     </div>
                                  </div>
                               </div>
                               <div class="col-xl-4 ">
                                  <div class="card border">
                                     <div class="card-body pachouri">
                                        <figure class="highcharts-figure">
                                           <div id="demo-pie3" class="chart-container"></div>
                                        </figure>
                                     </div>
                                  </div>
                               </div>
                               <div class="col-xl-4">
                                  <div class="card border">
                                     <div class="card-body avni ke papa">
                                        <figure class="highcharts-figure">
                                           <div id="demo-pie2" class="chart-container"></div>
                                        </figure>
                                     </div>
                                  </div>
                               </div>
                            </div>
                            <div class="grid-container grid-container--fit d-flex">
                               <div class="grid-element col-md-6" style="display:block;">
                                  <div class="card heightSetMan border">
                                     <div class="card-body">
                                        <div class="row">
                                           <div class="col-md-12">
                                              <h3 class="Manpower">Activity Status</h3>
                                           </div>
                                        </div>
                                        <figure class="highcharts-figure">
                                           <div id="heat_chart" style="height:461px ;"></div>
                                        </figure>
                                     </div>
                                  </div>
                               </div>
                               <div class="grid-element col-md-6" style="padding-left: 16px; padding-right: 0px;">
                                  <div class="card heightSetMan border">
                                     <div class="card-body">
                                        <div class="row text-center" style="margin: 0px;">
                                           <div class="col-md-12" style="padding: 0px;">
                                              <h4 class="Manpower" id="header-activity-status">Activity Status (<?= @$activityStatusData['schedule_started']['total_activity']; ?>)
                                              </h4>
                                           </div>
                                           <div class="input-group mb-3 input-group-sm activitiesSchedules">
                                              <div class="input-group-prepend">
                                                 <span class="input-group-text">Activities scheduled to be</span>
                                              </div>
                                              <select onchange="refreshActivityStatusChart()" id="activity_status_progress_type" class="form-control form-control-sm">
                                                 <option value="started" selected="selected">Started</option>
                                                 <option value="completed">Completed</option>
                                              </select>
                                              <div class="input-group-append">
                                                 <span class="input-group-text">in last</span>
                                              </div>
                                              <input onchange="getActivityStatusData()" id="activity_status_days" type="number" value="7" step="1" min="1" class="form-control">
                                              <div class="input-group-append">
                                                 <span class="input-group-text">days</span>
                                              </div>
                                           </div>
                                        </div>
                                        <figure class="highcharts-figure">
                                           <div id="activity-status-chart"></div>
                                        </figure>
                                     </div>
                                  </div>
                               </div>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
          </div>
       </div>
       <div class="tab-pane fade" id="departmentTabcxcxc" role="tabpanel" aria-labelledby="department-tab">
          <div class="card shadow-none rounded-4 m-2 simastha-card">
             <div class="card-body p-2">
                <div class="accordion filter-accordian dark-accordian-title" id="tabAccordianView">
                   <a class="accordian-btn" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCountTabsView"
                      aria-expanded="true" aria-controls="collapseFilterCountTabsView">
                      <i class="bi bi-table"></i>
                      <span>Department Wise Summary</span>
                   </a>
                   <div id="collapseFilterCountTabsView" class="collapse show" aria-labelledby="headingFilterCount"
                      data-parent="#tabAccordianView">
                      <div class="filter-accordian-content pt-2 ">
                         <div class="table-view-tab">
                            <table class="table table-responsive inner-tab-table px-2 mb-0">
                               <thead>
                                  <tr>
                                     <th scope="col" style="width: 23%;">
                                        <div class="tbl-card">
                                           <p>Department Name</p>
                                        </div>
                                     </th>
                                     <th scope="col">
                                        <div class="tbl-card">
                                           <p>Total Project Proposed</p>
                                        </div>
                                     </th>
                                     <th scope="col">
                                        <div class="tbl-card">
                                           <p>Total Project Sanctioned</p>
                                        </div>
                                     </th>
                                     <th scope="col">
                                        <div class="tbl-card">
                                           <p>Technical Sanction Pending</p>
                                        </div>
                                     </th>
                                     <th scope="col">
                                        <div class="tbl-card">
                                           <p>Administrative Approval Pending</p>
                                        </div>
                                     </th>
                                     <th scope="col">
                                        <div class="tbl-card">
                                           <p>Tender Pending</p>
                                        </div>
                                     </th>
                                     <th scope="col">
                                        <div class="tbl-card">
                                           <p>Work Order Pending</p>
                                        </div>
                                     </th>
                                  </tr>
                               </thead>
                               <?php if (isset($departmentWiseDataList) && !empty($departmentWiseDataList)) {
                                    foreach ($departmentWiseDataList as $dkey => $department) { ?>
                                     <tbody style="top:<?= $dkey + 1 ?>0px">
                                        <tr>
                                           <td scope="row"><?= $department->agency_name ?></td>
                                           <!-- <td <//?php if ($department->totalProjectCnt > 0) { ?>onclick="departmentWiseData('Total_Project_Proposed','</?= $department->agency_id ?>')" style="cursor:pointer;" </?php } ?>></?= $department->totalProjectCnt ?></td> -->
                                           <td><?= $department->totalProjectCnt ?></td>
                                           <td <?php if ($department->totalSanctionProject > 0) { ?> onclick="departmentWiseData('Total_Project_Sanctioned','<?= $department->agency_id ?>')" style="cursor:pointer;" <?php } ?>><?= $department->totalSanctionProject ?></td>
                                           <td <?php if ($department->technicalPending > 0) { ?> onclick="departmentWiseData('Technical_Sanction_Pending','<?= $department->agency_id ?>')" style="cursor:pointer;" <?php } ?>><?= $department->technicalPending ?></td>
                                           <td <?php if ($department->totalAAPending > 0) { ?> onclick="departmentWiseData('Administrative_Approval_Pending','<?= $department->agency_id ?>')" style="cursor:pointer;" <?php } ?>><?= $department->totalAAPending ?></td>
                                           <td <?php if ($department->tenderPending > 0) { ?> onclick="departmentWiseData('Tender_Pending','<?= $department->agency_id ?>')" style="cursor:pointer;" <?php } ?>><?= $department->tenderPending ?></td>
                                           <td <?php if ($department->workOrderPending > 0) { ?> onclick="departmentWiseData('Work_Order_Pending','<?= $department->agency_id ?>')" style="cursor:pointer;" <?php } ?>><?= $department->workOrderPending ?></td>
                                        </tr>
                                     </tbody>
                                  <?php  }
                                 } else { ?>
                                  <tbody style="top:10px">
                                     <tr>
                                        <th scope="row"></th>
                                        <td></td>
                                        <td></td>
                                        <td> <?= $this->lang->line('no'); ?> record found!</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                     </tr>
                                  </tbody>
                               <?php } ?>
                            </table>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
          </div>
       </div>
       <div class="tab-pane fade" id="profilexcxcxc" role="tabpanel" aria-labelledby="profile-tab">
          <div class="tender-details-tab p-2">
             <div class="row">
                <div class="col mb-2">
                   <div class="summary-card">
                      <h3 class="summary-title"><?= $this->lang->line('technical_sanction') ?></h3>
                      <ul class="sub-card-devider">
                         <li>
                            <a href="javascript:void(0);">
                               <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                               <span class="sub-card-label-vl"><?= (isset($tenderDetail['technical_sanction_complete'])) ? $tenderDetail['technical_sanction_complete'] : 0 ?></span>
                            </a>
                         </li>
                         <li>
                            <a href="javascript:void(0);">
                               <span class="sub-card-label text-orange"> <?= $this->lang->line('pending') ?></span>
                               <span class="sub-card-label-vl"><?= (isset($tenderDetail['technical_sanction_pending'])) ? $tenderDetail['technical_sanction_pending'] : 0 ?></span>
                            </a>
                         </li>
                      </ul>
                   </div>
                </div>
                <!-- ./col -->
                <div class="col mb-2">
                   <div class="summary-card">
                      <h3 class="summary-title"><?= $this->lang->line('administrative_approval') ?></h3>
                      <ul class="sub-card-devider">
                         <li>
                            <a href="javascript:void(0);">
                               <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                               <span class="sub-card-label-vl"><?= (isset($tenderDetail['administrative_sanction_complete'])) ? $tenderDetail['administrative_sanction_complete'] : 0 ?></span>
                            </a>
                         </li>
                         <li>
                            <a href="javascript:void(0);">
                               <span class="sub-card-label text-orange"> <?= $this->lang->line('pending') ?></span>
                               <span class="sub-card-label-vl"><?= (isset($tenderDetail['administrative_sanction_pendnig'])) ? $tenderDetail['administrative_sanction_pendnig'] : 0 ?></span>
                            </a>
                         </li>
                      </ul>
                   </div>
                </div>
                <!-- ./col -->
                <div class="col mb-2">
                   <div class="summary-card">
                      <h3 class="summary-title">Tender Published</h3>
                      <ul class="sub-card-devider">
                         <li>
                            <a href="javascript:void(0);">
                               <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                               <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_total_tenders'])) ? $tenderDetail['tender_status_total_tenders'] : 0 ?></span>
                            </a>
                         </li>
                         <li>
                            <a href="javascript:void(0);">
                               <span class="sub-card-label text-orange"> <?= $this->lang->line('pending') ?></span>
                               <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_tender_pending'])) ? $tenderDetail['tender_status_tender_pending'] : 0 ?></span>
                            </a>
                         </li>
                      </ul>
                   </div>
                </div>
                <!-- ./col -->
                <div class="col mb-2">
                   <div class="summary-card">
                      <h3 class="summary-title">Technical Evaluation</h3>
                      <ul class="sub-card-devider">
                         <li>
                            <a href="javascript:void(0);">
                               <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                               <span class="sub-card-label-vl"><?= (isset($tenderDetail['technical_evaluation_complete'])) ? $tenderDetail['technical_evaluation_complete'] : 0 ?></span>
                            </a>
                         </li>
                         <li>
                            <a href="javascript:void(0);">
                               <span class="sub-card-label text-orange"> <?= $this->lang->line('pending') ?></span>
                               <span class="sub-card-label-vl"><?= (isset($tenderDetail['technical_evaluation_pending'])) ? $tenderDetail['technical_evaluation_pending'] : 0 ?></span>
                            </a>
                         </li>
                      </ul>
                   </div>
                </div>
                <!-- ./col -->
                <div class="col mb-2">
                   <div class="summary-card">
                      <h3 class="summary-title">Financial Evaluation</h3>
                      <ul class="sub-card-devider">
                         <li>
                            <a href="javascript:void(0);">
                               <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                               <span class="sub-card-label-vl"><?= (isset($tenderDetail['financial_evaluation_complete'])) ? $tenderDetail['financial_evaluation_complete'] : 0 ?></span>
                            </a>
                         </li>
                         <li>
                            <a href="javascript:void(0);">
                               <span class="sub-card-label text-orange"> <?= $this->lang->line('pending') ?></span>
                               <span class="sub-card-label-vl"><?= (isset($tenderDetail['financial_evaluation_pending'])) ? $tenderDetail['financial_evaluation_pending'] : 0 ?></span>
                            </a>
                         </li>
                      </ul>
                   </div>
                </div>
                <!-- ./col -->
             </div>
             <div class="card shadow-none rounded-4 mb-1 simastha-card bg-light">
                <div class="card-body p-2">
                   <div class="accordion filter-accordian dark-accordian-title" id="tabAccordianViewReport">
                      <a class="accordian-btn" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCountTabsViewReport"
                         aria-expanded="true" aria-controls="collapseFilterCountTabsViewReport">
                         <i class="bi bi-table"></i>
                         <span>Tender Summary</span>
                      </a>
                      <div id="collapseFilterCountTabsViewReport" class="collapse show" aria-labelledby="headingFilterCount"
                         data-parent="#tabAccordianViewReport">
                         <div class="filter-accordian-content pt-2 bg-white px-2">
                            <div class="counter-dashboard-card form-layout">
                               <div class="table-grid-view">
                                  <div class="table-responsive">
                                     <table id="tendersummary" class="table table-hover">
                                        <thead>
                                           <tr>
                                              <th>Sr No.</th>
                                              <th>Department Name </th>
                                              <th>Project Name</th>
                                              <th>Published date</th>
                                              <th>Technical Evaluation</th>
                                              <th>Financial Evaluation</th>
                                              <th>Financial Sanction</th>
                                              <th>Tender Calls</th>
                                              <th>Status</th>
                                           </tr>
                                        </thead>
                                        <tbody>
                                           <?php if (!empty($tenderPublished)) {
                                                $i = 1;
                                                foreach ($tenderPublished as $tenderPubData) {
                                                   $status = $tenderPubData->tender_successful;
                                                   $badgeClass = ($status == 0) ? "badge-soft-danger" : (($status == 1) ? "badge-soft-success" : (($status == 2) ? "badge-soft-warning" : "badge-soft-secondary"));

                                                   $statusText = ($status == 0) ? "No" : (($status == 1) ? "Yes" : (($status == 2) ? "In Progress" : ""));
                                             ?>
                                                 <tr>
                                                    <td><?= $i; ?></td>
                                                    <td><?= $tenderPubData->department_name; ?></td>
                                                    <td><a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($tenderPubData->newProjectIDforall)) ?>" target="_blank"><?= $tenderPubData->project_title; ?></a></td>
                                                    <td><?= !empty($tenderPubData->tender_published_date) ? date('d-m-Y', strtotime($tenderPubData->tender_published_date)) : ''; ?></td>
                                                    <td>
                                                       <?= isset($tenderPubData->technical_evaluation) && $tenderPubData->technical_evaluation !== ''
                                                            ? ($tenderPubData->technical_evaluation == 1 ? 'Yes' : ($tenderPubData->technical_evaluation == 0 ? 'No' : '-'))
                                                            : '-';
                                                         ?>
                                                    </td>
                                                    <td>
                                                       <?= isset($tenderPubData->financial_evaluation) && $tenderPubData->financial_evaluation !== ''
                                                            ? ($tenderPubData->financial_evaluation == 1 ? 'Yes' : ($tenderPubData->financial_evaluation == 0 ? 'No' : '-'))
                                                            : '-';
                                                         ?>
                                                    </td>
                                                    <td>
                                                       <?= isset($tenderPubData->financial_sanction) && $tenderPubData->financial_sanction !== ''
                                                            ? ($tenderPubData->financial_sanction == 1 ? 'Yes' : ($tenderPubData->financial_sanction == 0 ? 'No' : '-'))
                                                            : '-';
                                                         ?>
                                                    </td>
                                                    <td><a href="javascript:void(0);" onclick="tendercallPopup(<?= $tenderPubData->project_id; ?>)"><?= $tenderPubData->cntCall; ?></a></td>
                                                    <!-- data-target="#tenderModal" data-toggle="modal"-->
                                                    <td>
                                                       <?php
                                                         $status = "";
                                                         $textClass = ""; // Define text class variable

                                                         if ($tenderPubData->cntCall == 0) {
                                                            $status = "Not Started";
                                                            $textClass = "text-muted"; // Gray color
                                                         } else {
                                                            if ($tenderPubData->tender_successful == 0) {
                                                               $status = "Failed";
                                                               $textClass = "text-danger"; // Red color
                                                            } elseif ($tenderPubData->tender_successful == 1) {
                                                               $status = "Successfull on " . date('d-m-Y', strtotime($tenderPubData->updated_on));
                                                               $textClass = "text-success"; // Green color
                                                            } elseif ($tenderPubData->tender_successful == 2) {
                                                               $status = "In Process";
                                                               $textClass = "text-dark"; // Black color
                                                            }
                                                         }
                                                         ?>
                                                       <div class="status">
                                                          <span class="<?= $textClass; ?>"><?= $status; ?></span>
                                                       </div>
                                                    </td>
                                                 </tr>
                                              <?php $i++;
                                                }
                                             } else { ?>
                                              <!-- <tr>
                                                   <td colspan="9" class="text-center text-muted">  <?= $this->lang->line('no'); ?> data available</td>
                                                   </tr> -->
                                           <?php } ?>
                                        </tbody>
                                     </table>
                                  </div>
                               </div>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
          </div>
       </div>
       <div class="tab-pane fade" id="contactxcxcxc" role="tabpanel" aria-labelledby="contact-tab">
          <div class="project-plan-tab p-2">
             <div class="card shadow-none rounded-4 mb-1 simastha-card">
                <div class="card-body p-2">
                   <div class="accordion filter-accordian dark-accordian-title" id="tabAccordianViewProjectPlan">
                      <a class="accordian-btn" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCountTabsProjectPlan"
                         aria-expanded="true" aria-controls="collapseFilterCountTabsProjectPlan">
                         <i class="fas fa-search"></i>
                         <span>Project Plan (Stages, Task, Activities)</span>
                      </a>
                      <div id="collapseFilterCountTabsProjectPlan" class="collapse show" aria-labelledby="headingFilterCount"
                         data-parent="#tabAccordianViewProjectPlan">
                         <div class="filter-accordian-content pt-2 px-2">
                            <div class="counter-dashboard-card form-layout">
                               <div id="project-plan"></div>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
          </div>
       </div>
       <div class="tab-pane fade" id="mapsxcxcxc" role="tabpanel" aria-labelledby="maps-tab">
          <div class="map-tab-panel p-2">
             <div class="filter-area-box form-layout form-group-label">
                <div class="row">
                   <div class="col-lg-6 col-xl-6 col-sm-8">
                      <div class="form-group">
                         <label for="project_id_map">Projects</label>
                         <select class="form-select form-control" id="project_id_map" name="project_id_map" aria-label="Default select example">
                            <!-- <option value="0" data-id="<?= encrypt('0') ?>">All Projects</option> -->
                            <?php
                              if (!empty($project_list)) {
                                 foreach ($project_list as $proVal) {
                                    if ($proVal->project_status != 1) {
                                       continue;
                                    } ?>
                                  <option value="<?= $proVal->project_id; ?>" data-id="<?= encrypt($proVal->project_id) ?>"><?= $proVal->project_title; ?></option>
                            <?php }
                              } ?>
                         </select>
                      </div>
                   </div>
                   <!-- ./col -->
                   <!-- <div class="col-lg-3 col-sm-4 col-12">
                           <div class="form-group btn-toolbar filter-form-btn">
                             <button type="button" class="btn btn-primary btn-submit">Submit</button>
                             <button type="button" class="btn btn-secondary btn-cancel">Cancel</button>
                           </div>
                           </div> -->
                </div>
             </div>
             <div class="map-view-area" id="googleMap"> </div>
          </div>
       </div>
    </div>
    <!-- ./tabscontent -->
 </div>