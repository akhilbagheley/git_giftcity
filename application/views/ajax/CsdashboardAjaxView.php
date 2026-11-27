  <div class="sidebar-nav-wrapper" >
        <div class="asidebar-view expanded d-none" id="sidebar">
          <ul class="sidebar-navigation cs-dashboard-nav">
            <li>
              <a href="javascript:void(0);">
                <span class="menu-icon"><i class="bi bi-cash"></i></span>
                <span class="menu-label">Funding Agencies</span>
                <span class="dropdown-icon"><i class="bi bi-chevron-down"></i></span>
              </a>
              <ul class="submenu dropdown-box">
                <?php if (isset($fundingAgencyArr) && !empty($fundingAgencyArr)) { ?>
                  <?php if ($fundingAgencyArr['department_cnt'] > 0) { ?>
                    <li>
                      <a href="javascript:void(0);" onclick="basicDetailsPopup('total_departments')">
                        <span class="submenu-label">Departments</span>
                        <span class="submenu-label-vl"><?= (isset($fundingAgencyArr['department_cnt'])) ? $fundingAgencyArr['department_cnt'] : 0 ?> ( <?= (isset($fundingAgencyArr['department'])) ? convertToReadableFormatData($fundingAgencyArr['department']) : 0 ?>)</span>
                      </a>
                    </li>
                    <?php  }
                  if (isset($fundingAgencyArr['donor_agency']) && !empty($fundingAgencyArr['donor_agency'])) {
                    foreach ($fundingAgencyArr['donor_agency'] as $ky => $agency) { ?>
                        <li>
                          <a href="javascript:void(0);" onclick="funcdingAgenciesData('funcdingAgency','<?= $agency['agency_id'] ?>')">
                            <span class="submenu-label"><?= $agency['agency_name'] ?></span>
                            <span class="submenu-label-vl"><?= (isset($agency['agency_cnt'])) ? $agency['agency_cnt'] : 0 ?> (<?= convertToReadableFormatData($agency['agency_amount']) ?>)</span>
                          </a>
                        </li>
                  <?php  }
                    }
                  } ?>
              </ul>
            </li>
            <li>
              <a href="javascript:void(0);">
                <span class="menu-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                <span class="menu-label">Project Approvals</span>
                <span class="dropdown-icon"><i class="bi bi-chevron-down"></i></span>
              </a>
              <ul class="submenu dropdown-box">
                <li class="box-label-title">CS Committee Approval</li>
                <li>
                  <a href="javascript:void(0);" onclick="projectApprovalpopup('cs_committee_completed_cnt')">
                    <span class="submenu-label">Completed</span>
                    <span class="submenu-label-vl"><?= $ProjectApproval['cs_committee_completed_cnt'] ?>(<?= convertToReadableFormatData($ProjectApproval['cs_committee_completed_amt']) ?>)</span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="projectApprovalpopup('cs_committee_pending_cnt')">
                    <span class="submenu-label">Pending</span>
                    <span class="submenu-label-vl"><?= $ProjectApproval['cs_committee_pending_cnt'] ?></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="projectApprovalpopup('cs_committee_not_required_cnt')">
                    <span class="submenu-label">Not Required</span>
                    <span class="submenu-label-vl"><?= $ProjectApproval['cs_committee_not_required_cnt'] ?></span>
                  </a>
                </li>
              </ul>
              <ul class="submenu dropdown-box">
                <li class="box-label-title">Mantriparishad Approval</li>
                <li>
                  <a href="javascript:void(0);" onclick="projectApprovalpopup('mantri_completed_cnt')">
                    <span class="submenu-label">Completed</span>
                    <span class="submenu-label-vl"><?= $ProjectApproval['mantri_completed_cnt'] ?> (<?= convertToReadableFormatData($ProjectApproval['mantri_completed_amt']) ?>)</span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="projectApprovalpopup('mantri_pending_cnt')">
                    <span class="submenu-label">Pending</span>
                    <span class="submenu-label-vl"><?= $ProjectApproval['mantri_pending_cnt'] ?></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="projectApprovalpopup('mantri_not_required_cnt')">
                    <span class="submenu-label">Not Required</span>
                    <span class="submenu-label-vl"><?= $ProjectApproval['mantri_not_required_cnt'] ?></span>
                  </a>
                </li>
              </ul>
            </li>

            <li>
              <a href="javascript:void(0);">
                <span class="menu-icon"><i class="bi bi-pencil-square"></i></span>
                <span class="menu-label">Detailed Project Reports(DPR)</span>
                <span class="dropdown-icon"><i class="bi bi-chevron-down"></i></span>
              </a>
              <ul class="submenu dropdown-box">
                <li>
                  <a href="javascript:void(0);" onclick="dprpopup('under_preparation')">
                    <span class="submenu-label">Under Preparation</span>
                    <span class="submenu-label-vl"><?= isset($detailedProjectReport['under_preparation']) ? $detailedProjectReport['under_preparation'] : 0; ?></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="dprpopup('prepared')">
                    <span class="submenu-label">Prepared</span>
                    <span class="submenu-label-vl"><?= isset($detailedProjectReport['prepared']) ? $detailedProjectReport['prepared'] : 0; ?></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="dprpopup('tendor_without_dpr')">
                    <span class="submenu-label">Tendor without DPR</span>
                    <span class="submenu-label-vl"><?= isset($detailedProjectReport['tendor_without_dpr']) ? $detailedProjectReport['tendor_without_dpr'] : 0; ?></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="dprpopup('dpr_not_required')">
                    <span class="submenu-label">DPR Not Required</span>
                    <span class="submenu-label-vl"><?= isset($detailedProjectReport['dpr_not_required']) ? $detailedProjectReport['dpr_not_required'] : 0; ?></span>
                  </a>
                </li>
              </ul>

            </li>
            <li>
              <a href="javascript:void(0);">
                <span class="menu-icon"><i class="bi bi-hand-thumbs-up"></i></span>
                <span class="menu-label">Technical / Administrative Approvals</span>
                <span class="dropdown-icon"><i class="bi bi-chevron-down"></i></span>
              </a>
              <ul class="submenu dropdown-box">
                <li>
                  <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('technical_sanction_completed')">
                    <span class="submenu-label">Completed</span>
                    <span class="submenu-label-vl"><?= isset($techAdministrativeApproval['technical_sanction_completed_cnt']) ? $techAdministrativeApproval['technical_sanction_completed_cnt'] : 0; ?>(<?= convertToReadableFormatData($techAdministrativeApproval['technical_sanction_completed_amt']) ?>)</span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('technical_sanction_pending')">
                    <span class="submenu-label">Pending</span>
                    <span class="submenu-label-vl"><?= isset($techAdministrativeApproval['technical_sanction_pending']) ? $techAdministrativeApproval['technical_sanction_pending'] : 0; ?></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('technical_sanction_no_required')">
                    <span class="submenu-label">Not Required</span>
                    <span class="submenu-label-vl"><?= isset($techAdministrativeApproval['technical_sanction_not_required']) ? $techAdministrativeApproval['technical_sanction_not_required'] : 0; ?></span>
                  </a>
                </li>

              </ul>

            </li>
            <li>
              <a href="javascript:void(0);">
                <span class="menu-icon"><i class="bi bi-buildings"></i></span>
                <span class="menu-label">Land Acquisition</span>
                <span class="dropdown-icon"><i class="bi bi-chevron-down"></i></span>
              </a>
              <ul class="submenu dropdown-box">
                <li class="box-label-title">Land Acquisition Required</li>
                <li>
                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_required_yes')">
                    <span class="submenu-label">Yes</span>
                    <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_required_yes']) ? $landAcquisition['land_acquisition_required_yes'] : 0; ?></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_required_no')">
                    <span class="submenu-label">No</span>
                    <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_required_no']) ? $landAcquisition['land_acquisition_required_no'] : 0; ?></span>
                  </a>
                </li>
              </ul>

              <ul class="submenu dropdown-box">
                <li class="box-label-title">Land Acquisition Status</li>
                <li>
                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_status_started')">
                    <span class="submenu-label">Started</span>
                    <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_status_started']) ? $landAcquisition['land_acquisition_status_started'] : 0; ?></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_status_to_be_started')">
                    <span class="submenu-label">To Be Started</span>
                    <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_status_to_be_started']) ? $landAcquisition['land_acquisition_status_to_be_started'] : 0; ?></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_status_pending_for_approval')">
                    <span class="submenu-label">Not Required</span>
                    <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_status_pending_for_approval']) ? $landAcquisition['land_acquisition_status_pending_for_approval'] : 0; ?></span>
                  </a>
                </li>
              </ul>

              <ul class="submenu dropdown-box">
                <li class="box-label-title">Land Acquisition Type</li>
                <li>
                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_type_public')">
                    <span class="submenu-label">Public</span>
                    <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_type_public']) ? $landAcquisition['land_acquisition_type_public'] : 0; ?></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_type_private')">
                    <span class="submenu-label">Private</span>
                    <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_type_private']) ? $landAcquisition['land_acquisition_type_private'] : 0; ?></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_type_both')">
                    <span class="submenu-label">Both</span>
                    <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_type_both']) ? $landAcquisition['land_acquisition_type_both'] : 0; ?></span>
                  </a>
                </li>
              </ul>

              <ul class="submenu dropdown-box">
                <li class="box-label-title">Total Land Acquisition Area/Amount</li>
                <li>
                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_area_area')">
                    <span class="submenu-label">Area(in Acres)</span>
                    <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_area_area']) ? $landAcquisition['land_acquisition_area_area'] : 0; ?></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_area_amt')">
                    <span class="submenu-label">Amount</span>
                    <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_area_amt']) ? number_format($landAcquisition['land_acquisition_area_amt'] / 10000000, 2) : 0; ?> Cr.</span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_area_compensation_amt')">
                    <span class="submenu-label">Compensation Amount</span>
                    <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_area_compensation_amt']) ? number_format($landAcquisition['land_acquisition_area_compensation_amt'] / 10000000, 2) : 0; ?> Cr.</span>
                  </a>
                </li>
              </ul>


            </li>
            <li>
              <a href="javascript:void(0);">
                <span class="menu-icon"><i class="bi bi-card-checklist"></i></span>
                <span class="menu-label">Tender Details</span>
                <span class="dropdown-icon"><i class="bi bi-chevron-down"></i></span>
              </a>
              <ul class="submenu dropdown-box">
                <li class="box-label-title">Tender Status</li>
                <li>
                  <a href="javascript:void(0);" onclick="tenderDetails('tender_status_total_tenders')">
                    <span class="submenu-label">Total Tenders</span>
                    <span class="submenu-label-vl"><?= isset($tenderDetail['tender_status_total_tenders']) ? $tenderDetail['tender_status_total_tenders'] : 0; ?></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="tenderDetails('tender_status_tender_pending')">
                    <span class="submenu-label">Tender Pending</span>
                    <span class="submenu-label-vl"><?= isset($tenderDetail['tender_status_tender_pending']) ? $tenderDetail['tender_status_tender_pending'] : 0; ?></span>
                  </a>
                </li>
              </ul>

              <ul class="submenu dropdown-box">
                <li class="box-label-title">Total Tender Successful</li>
                <li>
                  <a href="javascript:void(0);" onclick="tenderDetails('total_tender_successful_yes')">
                    <span class="submenu-label">Yes</span>
                    <span class="submenu-label-vl"><?= isset($tenderDetail['total_tender_successful_yes']) ? $tenderDetail['total_tender_successful_yes'] : 0; ?></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="tenderDetails('total_tender_successful_no')">
                    <span class="submenu-label">No</span>
                    <span class="submenu-label-vl"><?= isset($tenderDetail['total_tender_successful_no']) ? $tenderDetail['total_tender_successful_no'] : 0; ?></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="tenderDetails('total_tender_successful_in_progress')">
                    <span class="submenu-label">In Progress</span>
                    <span class="submenu-label-vl"><?= isset($tenderDetail['total_tender_successful_in_progress']) ? $tenderDetail['total_tender_successful_in_progress'] : 0; ?></span>
                  </a>
                </li>
              </ul>
            </li>
            <li>
              <a href="javascript:void(0);">
                <span class="menu-icon"><i class="bi bi-passport"></i></span>
                <span class="menu-label">Vendor Onboarding</span>
                <span class="dropdown-icon"><i class="bi bi-chevron-down"></i></span>
              </a>

              <ul class="submenu dropdown-box">
                <li class="box-label-title">Vender On Boarded</li>
                <li>
                  <a href="javascript:void(0);" onclick="workProcessPopup('vender_on_board_yes')">
                    <span class="submenu-label">Yes</span>
                    <span class="submenu-label-vl"><?= isset($workProcess['vender_on_board_yes']) ? $workProcess['vender_on_board_yes'] : 0; ?></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="workProcessPopup('vender_on_board_no')">
                    <span class="submenu-label">No</span>
                    <span class="submenu-label-vl"><?= isset($workProcess['vender_on_board_no']) ? $workProcess['vender_on_board_no'] : 0; ?></span>
                  </a>
                </li>
              </ul>


              <ul class="submenu dropdown-box">
                <li class="box-label-title">LOI Issued</li>
                <li>
                  <a href="javascript:void(0);" onclick="workProcessPopup('loi_issued_yes')">
                    <span class="submenu-label">Yes</span>
                    <span class="submenu-label-vl"><?= isset($workProcess['loi_issued_yes']) ? $workProcess['loi_issued_yes'] : 0; ?></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="workProcessPopup('loi_issued_awaiting')">
                    <span class="submenu-label">Awaiting</span>
                    <span class="submenu-label-vl"><?= isset($workProcess['loi_issued_awaiting']) ? $workProcess['loi_issued_awaiting'] : 0; ?></span>
                  </a>
                </li>
              </ul>

              <ul class="submenu dropdown-box">
                <li class="box-label-title">Agreement Signed</li>
                <li>
                  <a href="javascript:void(0);" onclick="workProcessPopup('agreement_signed_yes')">
                    <span class="submenu-label">Yes</span>
                    <span class="submenu-label-vl"><?= isset($workProcess['agreement_signed_yes']) ? $workProcess['agreement_signed_yes'] : 0; ?></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="workProcessPopup('agreement_signed_awaiting')">
                    <span class="submenu-label">Awaiting</span>
                    <span class="submenu-label-vl"><?= isset($workProcess['agreement_signed_awaiting']) ? $workProcess['agreement_signed_awaiting'] : 0; ?></span>
                  </a>
                </li>
              </ul>

              <ul class="submenu dropdown-box">
                <li class="box-label-title">Agreement Amount</li>
                <li>
                  <a href="javascript:void(0);" onclick="workProcessPopup('agreement_amount')">
                    <span class="submenu-label">Agreement Amount (In Cr.)</span>
                    <span class="submenu-label-vl"><?= isset($workProcess['agreement_amount']) ? number_format($workProcess['agreement_amount'] / 10000000, 2) : 0; ?> Cr.</span>
                  </a>
                </li>
              </ul>

              <ul class="submenu dropdown-box">
                <li class="box-label-title">Work Order Issued</li>
                <li>
                  <a href="javascript:void(0);" onclick="workProcessPopup('work_order_issued_yes')">
                    <span class="submenu-label">Yes</span>
                    <span class="submenu-label-vl"><?= isset($workProcess['work_order_issued_yes']) ? $workProcess['work_order_issued_yes'] : 0; ?></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="workProcessPopup('work_order_issued_awaiting')">
                    <span class="submenu-label">Awaiting</span>
                    <span class="submenu-label-vl"><?= isset($workProcess['work_order_issued_awaiting']) ? $workProcess['work_order_issued_awaiting'] : 0; ?></span>
                  </a>
                </li>
              </ul>

              <ul class="submenu dropdown-box">
                <li class="box-label-title">Implementation</li>
                <li>
                  <a href="javascript:void(0);" onclick="workProcessPopup('implementation_yes')">
                    <span class="submenu-label">Yes</span>
                    <span class="submenu-label-vl"><?= isset($workProcess['implementation_yes']) ? $workProcess['implementation_yes'] : 0; ?></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);" onclick="workProcessPopup('implementation_awaiting')">
                    <span class="submenu-label">Awaiting</span>
                    <span class="submenu-label-vl"><?= isset($workProcess['implementation_awaiting']) ? $workProcess['implementation_awaiting'] : 0; ?></span>
                  </a>
                </li>
              </ul>

            </li>


            <li>
              <a href="javascript:void(0);">
                <span class="menu-icon"><i class="bi bi-graph-up-arrow"></i></span>
                <span class="menu-label">Project Plan Details</span>
                <span class="dropdown-icon"><i class="bi bi-chevron-down"></i></span>
              </a>
              <ul class="submenu dropdown-box">
                <li>
                  <a href="javascript:void(0);" onclick="projectPlanData('projectplanCreated')">
                    <span class="submenu-label">Created</span>
                    <span class="submenu-label-vl"><?= isset($projectPlanDetailsCreated) ? $projectPlanDetailsCreated : ''; ?></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);">
                    <span class="submenu-label">Pending</span>
                    <span class="submenu-label-vl"><?= isset($projectPlanPending) ? $projectPlanPending : 0; ?></span>
                  </a>
                </li>
              </ul>
            </li>



            <li class="d-none">
              <a href="javascript:void(0);">
                <span class="menu-icon"><i class="bi bi-bezier2"></i></span>
                <span class="menu-label">Project Dependencies</span>
                <span class="dropdown-icon"><i class="bi bi-chevron-down"></i></span>
              </a>
              <ul class="submenu dropdown-box">
                <li>
                  <a href="javascript:void(0);">
                    <span class="submenu-label">Departmental</span>
                    <span class="submenu-label-vl">1000 Cr.</span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);">
                    <span class="submenu-label">Simhasth</span>
                    <span class="submenu-label-vl">3000 Cr.</span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);">
                    <span class="submenu-label">PPP</span>
                    <span class="submenu-label-vl">53.0 Cr.</span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0);">
                    <span class="submenu-label">Amrut</span>
                    <span class="submenu-label-vl">800 Cr.</span>
                  </a>
                </li>
              </ul>
            </li>

          </ul>
        </div>
        <div class="asidebar-content-view" id="content">
          <a href="javascript:void(0);" class="toggle-btn" id="toggleSidebar">
            <i class="fas fa-chevron-left"></i>
          </a>
          <!-- ./toggle btn -->
          <div class="cs-dashboard-tab-warapper">
            <div class="cs-tabs-navbar">
              <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="home-tab" data-toggle="tab" data-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true">Summary Dashboard</button>
                </li>
                <li class="nav-item" role="presentation" onclick="getDelayMonitoringData()">
                      <button class="nav-link" id="delay-tab" data-toggle="tab" data-target="#delay" type="button" role="tab" aria-controls="delay" aria-selected="true"> Delay Monitoring</button>
                  </li>

                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="department-tab" data-toggle="tab" data-target="#departmentTab" type="button" role="tab" aria-controls="profile" aria-selected="false">Department Wise Summary</button>
                </li>

                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="profile-tab" data-toggle="tab" data-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">Tender Call Wise Summary</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="contact-tab" data-toggle="tab" data-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Project Plan Timeline</button>
                </li>
                <li class="nav-item d-none" role="presentation">
                  <button class="nav-link" id="maps-tab" onclick="getallKmlAsperthefilter()" data-toggle="tab" data-target="#maps" type="button" role="tab" aria-controls="maps" aria-selected="false">Maps</button>
                </li>
              </ul>
            </div>
            <!-- ./tabsnavbar -->
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade " id="delay" role="tabpanel" aria-labelledby="delay-tab">
                <div class="tab__preview__delay p-2" id="completeDelayedMonitoringAjaxPage">
                  
                </div>
              </div>
                <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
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
                                  <h5><?= convertToReadableFormatData($basicDetails['total_project_cost']) ?></h5>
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
                                  <h5><?= convertToReadableFormatData($ProjectApproval['cs_committee_completed_amt']) ?></h5>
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
                                  <h5>0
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

                      <div class="tab-content-card bg-skyblue p-2">
                        <div class="photos-slider-sec document-file-card photos-card-container bg-light-sky mb-2 ">
                        <!-- <div class="header-card-title btn-header-view">
                          <h2><i class="fa-solid fa-photo-film"></i> Photos & Videos</h2>
                          <div class="btn-toolbar btn__view__more">
                              <a href="</?=base_url('MediaDashboard')?>" class="btn btn-primary viewAllBtn" > <i class="mdi mdi-image-multiple"></i> Media Dashboard</a> 
                              <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="photoAndVideo" data-target="#viewAllModal"> <i class="fa-solid fa-eye"></i>View All</button>
                          </div>
                        </div>
                        <div class="container-lg">
                          <div class="owl-carousel owl-theme slider-view" id="photoSliderView">
                            </?php
                            // foreach ($ProjectPhotoAndVideoData as $ProjectPhotoAndVideoDataValue) {
                            //   $cardClass = ($ProjectPhotoAndVideoDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';

                            //   if (!empty($ProjectPhotoAndVideoDataValue->photo_name)) {
                            //     $fileName = $ProjectPhotoAndVideoDataValue->photo_name;
                            //     $onlyName  = pathinfo($fileName, PATHINFO_FILENAME);
                            //     $fileUrl = base_url('/uploads/location_document/' . $fileName);
                            //   } else {
                            //     $fileName = '';
                            //     $fileUrl = '#';
                            //   }
                              
                            //   $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                            //   $videoExtensions = ['mp4', 'mov', 'avi', 'mkv', 'webm'];

                            //   $isVideo = in_array($ext, $videoExtensions);

                            //   if (!$isVideo){
                            //     $fileUrl = base_url('/uploads/location_document/' . $onlyName.'.webp');
                            //   }

                            ?>
                              <div class="item">
                                <div class="custom-card </?= $cardClass ?>">
                                  
                                  <div class="card-top">
                                    <div class="media </?= $isVideo ? 'videos' : '' ?>">
                                      </?php if ($isVideo): ?>
                                         
                                          <video class="video-thumb viewPhotosBtn"
                                        data-projectid="</?= $ProjectPhotoAndVideoDataValue->project_id; ?>" preload="metadata" muted playsinline>
                                            <source src="</?= $fileUrl ?>#t=0.1" type="video/mp4">
                                            Your browser does not support HTML video.
                                          </video>
                                          <span class="play-icon"><i class="fa-solid fa-circle-play"></i></span> 
                                      </?php else: ?> 
                                          <img class="viewPhotosBtn"
                                        data-projectid="</?= $ProjectPhotoAndVideoDataValue->project_id; ?>" src="<?= $fileUrl ?>" alt="Document Preview"> 
                                      </?php endif; ?>
                                    </div>
                                  </div>
                                  
                                  <div class="card-bottom">
                                    <div class="field">
                                      <span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span>
                                      <span class="value"></?= $ProjectPhotoAndVideoDataValue->project_title; ?></span>
                                    </div>
                                    <div class="field">
                                      <span class="label-icon" title="Agency"><i class="fas fa-building"></i></span>
                                      <span class="value"></?= $ProjectPhotoAndVideoDataValue->agency_name ?? 'N/A'; ?></span>
                                    </div>
                                    <div class="field">
                                      <span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span>
                                      <span class="value"></?= $ProjectPhotoAndVideoDataValue->created_by ?? 'N/A'; ?></span>
                                    </div>
                                    <div class="field">
                                      <span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span>
                                      <span class="value"></?= !empty($ProjectPhotoAndVideoDataValue->photo_created_on)
                                                            ? date("d-m-Y h:i:s A", strtotime($ProjectPhotoAndVideoDataValue->photo_created_on))
                                                            : 'N/A';
                                                          ?></span>
                                    </div>
                                    <div class="view-all-icon">
                                      <button type="button"
                                        class="btn btn-sm btn-info viewPhotosBtn"
                                        data-projectid="</?= $ProjectPhotoAndVideoDataValue->project_id; ?>"
                                         data-title_label='Project Photo & Video' >
                                        <i class="fa-solid fa-eye"></i> View All
                                      </button>

                                    </div>
                                  </div>
                                </div>
                              </div>
                            </?php } ?>
                          </div>
                        </div> -->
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
                                    <a href="javascript:void(0);" class="completed" onclick="basicDetailsPopup('total_departments')">
                                      <span class="sub-card-label text-success"><?= $this->lang->line('department') ?></span>
                                      <span class="sub-card-label-vl"><?= isset($basicDetails['total_department']) ? count($basicDetails['total_department']) : 0; ?></span>
                                    </a>
                                  </li>
                                  <li>
                                    <a href="javascript:void(0);" class="completed" onclick="basicDetailsPopup('total_agencies')">
                                      <span class="sub-card-label text-success"><?= $this->lang->line('executing_agency') ?></span>
                                      <span class="sub-card-label-vl"><?= isset($basicDetails['total_executing_agency']) ? count($basicDetails['total_executing_agency']) : 0; ?></span>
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
                                      <span class="sub-card-label-vl"><?= isset($basicDetails['total_project']) ? count($basicDetails['total_project']) : 0; ?></span>
                                    </a>
                                  </li>
                                  <li>
                                    <a href="javascript:void(0);" onclick="basicDetailsPopup('total_projects_amout')">
                                      <span class="sub-card-label text-success"><?= $this->lang->line('amount_cr') ?></span>
                                      <span class="sub-card-label-vl"><?= convertToReadableFormatData($basicDetails['total_project_cost']) ?></span>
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
                                      <span class="sub-card-label-vl"><?= isset($basicDetails['critical_projects']) ? $basicDetails['critical_projects'] : 0; ?><small><?=  isset($basicDetails['critical_projects_cost']) ? convertToReadableFormatData($basicDetails['critical_projects_cost']):0 ?></small></span>
                                    </a>
                                  </li>
                                  <li>
                                    <a href="javascript:void(0);" onclick="basicDetailsPopup('cm__announcement_projects')">
                                      <span class="sub-card-label text-success">CM Announcement Projects</span>
                                      <span class="sub-card-label-vl"><?= isset($basicDetails['cm__announcement_projects']) ? $basicDetails['cm__announcement_projects'] : 0; ?></span>
                                    </a>
                                  </li>
                                  <li>
                                    <a href="javascript:void(0);" onclick="basicDetailsPopup('national_priority_projects')">
                                      <span class="sub-card-label text-success">National Priority Projects</span>
                                      <span class="sub-card-label-vl"><?= isset($basicDetails['national_priority_projects']) ? $basicDetails['national_priority_projects'] : 0; ?></span>
                                    </a>
                                  </li>
                                </ul>
                              </div>
                            </div>
                           
                            
                            
                            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                              <div class="summary-card">
                                <h3 class="summary-title"><i class="fas fa-layer-group"></i>Fund Distribution</h3>
                                  <ul class="sub-card-devider">
                                    <?php if ($fundingAgencyArr['department_cnt'] > 0) { ?>
                                      <li>
                                        <li>
                                          <a href="javascript:void(0);" onclick="funcdingAgenciesData('total_departments_fund')">
                                            <span class="sub-card-label text-success"><?= $this->lang->line('department') ?></span>
                                            <span class="sub-card-label-vl"><?= (isset($fundingAgencyArr['department_cnt'])) ? $fundingAgencyArr['department_cnt'] : 0 ?> ( <?= (isset($fundingAgencyArr['department'])) ? convertToReadableFormatData($fundingAgencyArr['department']) : 0 ?>)</span>
                                          </a>
                                        </li>
                                      </li>
                                      <?php  }
                                        if (isset($fundingAgencyArr['donor_agency']) && !empty($fundingAgencyArr['donor_agency'])) {
                                          foreach ($fundingAgencyArr['donor_agency'] as $ky => $agency) { ?>
                                            <li>
                                              <a href="javascript:void(0);" onclick="funcdingAgenciesData('funcdingAgency','<?= $agency['agency_id'] ?>')">
                                                <span class="sub-card-label text-success"><?= $agency['agency_name'] ?></span>
                                                <span class="sub-card-label-vl"><?= (isset($agency['agency_cnt'])) ? $agency['agency_cnt'] : 0 ?> (<?= convertToReadableFormatData($agency['agency_amount']) ?>)</span>
                                              </a>
                                            </li>

                                      <?php  }
                                        } ?>
                                  </ul>
                              </div>
                            </div>
                           
                                
                            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2 d-none">
                              <div class="summary-card">
                                <h3 class="summary-title"><i class="fas fa-hand-holding-usd"></i>Simhasth Fund Projects </h3>
                                <ul class="sub-card-devider">
                                  <li>
                                    <a href="javascript:void(0);" onclick="basicDetailsPopup('simhasth_fund_project')">
                                      <span class="sub-card-label text-success"><?= $this->lang->line('projects') ?></span>
                                      <span class="sub-card-label-vl"><?= $basicDetails['simhasth_fund_project'] ?></span>
                                    </a>
                                  </li>
                                  <li>
                                    <a href="javascript:void(0);" onclick="basicDetailsPopup('simhasth_fund_project')">
                                      <span class="sub-card-label text-success"><?= $this->lang->line('amount_cr') ?></span>
                                      <span class="sub-card-label-vl"><?= convertToReadableFormatData($basicDetails['simhasth_fund_amount']) ?></span>
                                    </a>
                                  </li>
                                </ul>
                              </div>
                            </div>

                            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2 d-none">
                              <div class="summary-card">
                                <h3 class="summary-title"><i class="fas fa-landmark"></i>Department/Other Fund Projects </h3>
                                <ul class="sub-card-devider">
                                  <li>
                                    <a href="javascript:void(0);" onclick="basicDetailsPopup('departments_fund_project')">
                                      <span class="sub-card-label text-success"><?= $this->lang->line('projects') ?></span>
                                      <span class="sub-card-label-vl"><?= $basicDetails['departments_fund_project'] ?></span>
                                    </a>
                                  </li>
                                  <li>
                                    <a href="javascript:void(0);" onclick="basicDetailsPopup('departments_fund_project')">
                                      <span class="sub-card-label text-success"><?= $this->lang->line('amount_cr') ?></span>
                                      <span class="sub-card-label-vl"><?= convertToReadableFormatData($basicDetails['departments_fund_amount']) ?></span>
                                    </a>
                                  </li>
                                </ul>
                              </div>
                            </div>
                          <?php if ($this->session->userdata('cv_user_id') == 1) {  ?>
                            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2 d-none">
                              <div class="summary-card">
                                <h3 class="summary-title"><i class="fas fa-exclamation-triangle"></i>Funding Agency Not Updated</h3>
                                <ul class="sub-card-devider">
                                  <li>
                                    <a href="javascript:void(0);" onclick="basicDetailsPopup('fund_agency_not_updated_project')">
                                      <span class="sub-card-label text-success"><?= $this->lang->line('projects') ?></span>
                                      <span class="sub-card-label-vl"><?= $basicDetails['fund_agency_not_updated_project'] ?></span>
                                    </a>
                                  </li>
                                  <li>
                                    <a href="javascript:void(0);" onclick="basicDetailsPopup('fund_agency_not_updated_project')">
                                      <span class="sub-card-label text-success"><?= $this->lang->line('amount_cr') ?></span>
                                      <span class="sub-card-label-vl"><?= convertToReadableFormatData($basicDetails['fund_agency_not_updated_amount']) ?></span>
                                    </a>
                                  </li>
                                </ul>
                              </div>
                            </div>
                          <?php } ?>
                        </div> 

                        <div class="header-title-tab">
                          <h2><i class="fa-solid fa-circle-check"></i>Project Approvals</h2>
                        </div>
                        <div class="row ">

                          <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                            <div class="summary-card">
                              <h3 class="summary-title"><i class="fas fa-user-check"></i>Divisional Committee Approval</h3>
                              <ul class="sub-card-devider">
                                <li>
                                  <a href="javascript:void(0);" onclick="projectApprovalpopup('division_committee_approval_completed_cnt')">
                                    <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                    <span class="sub-card-label-vl"><?= $ProjectApproval['division_committee_approval_completed_cnt'] ?><small><?= convertToReadableFormatData($ProjectApproval['division_committee_approval_completed_amt']) ; ?></small></span>
                                    
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="projectApprovalpopup('division_committee_approval_pending_cnt')">
                                    <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?></span>
                                    <span class="sub-card-label-vl"><?= $ProjectApproval['division_committee_approval_pending_cnt'] ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="projectApprovalpopup('division_committee_approval_not_required_cnt')">
                                    <span class="sub-card-label text-danger"><?= $this->lang->line('not_required') ?></span>
                                    <span class="sub-card-label-vl"><?= $ProjectApproval['division_committee_approval_not_required_cnt'] ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="projectApprovalpopup('division_committee_approval_not_updated_cnt')">
                                    <span class="sub-card-label text-secondary">Not Updated</span>
                                    <span class="sub-card-label-vl"><?= $ProjectApproval['division_committee_approval_not_updated_cnt'] ?></span>
                                  </a>
                                </li>

                              </ul>
                            </div>
                          </div>
                          <!-- ./col -->
                          <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                            <div class="summary-card">
                              <h3 class="summary-title"><i class="fas fa-user-check"></i><?= $this->lang->line('cs_committee_approval') ?></h3>
                              <ul class="sub-card-devider">
                                <li>
                                  <a href="javascript:void(0);" onclick="projectApprovalpopup('cs_committee_completed_cnt')">
                                    <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                    <span class="sub-card-label-vl"><?= $ProjectApproval['cs_committee_completed_cnt'] ?><small><?= convertToReadableFormatData($ProjectApproval['cs_committee_completed_amt']) ; ?></small></span>
                                    
                                  </a>
                                </li>

                                <li>
                                  <a href="javascript:void(0);" onclick="projectApprovalpopup('dc_and_cs_committee_completed_cnt')">
                                    <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?><small>(Divisional Committee Approval Completed)</small></span>
                                    <span class="sub-card-label-vl"><?= $ProjectApproval['dc_and_cs_committee_completed_cnt'] ?></span>
                                  </a>
                                </li>

                                <li>
                                  <a href="javascript:void(0);" onclick="projectApprovalpopup('cs_committee_pending_cnt')">
                                    <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small>(CS Committee Approval Pending)</small></span>
                                    <span class="sub-card-label-vl"><?= $ProjectApproval['cs_committee_pending_cnt'] ?></span>
                                  </a>
                                </li>



                                <li>
                                  <a href="javascript:void(0);" onclick="projectApprovalpopup('division_committee_approval_pending_cnt')">
                                    <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small>(Divisional Committee Approval Pending)</small></span>
                                    <span class="sub-card-label-vl"><?= $ProjectApproval['division_committee_approval_pending_cnt'] ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="projectApprovalpopup('dc_not_and_cs_committee_completed_cnt')">
                                    <span class="sub-card-label  text-danger"><?= $this->lang->line('not_required') ?><small>(Divisional Committee Approval Not Required)</small></span>
                                    <span class="sub-card-label-vl"><?= $ProjectApproval['dc_not_and_cs_committee_completed_cnt'] ?></span>
                                  </a>
                                </li>

                                <li>
                                  <a href="javascript:void(0);" onclick="projectApprovalpopup('cs_committee_not_required_cnt')">
                                    <span class="sub-card-label text-danger"><?= $this->lang->line('not_required') ?> <small>(CS Approval Not Required)</small></span>
                                    <span class="sub-card-label-vl"><?= $ProjectApproval['cs_committee_not_required_cnt'] ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="projectApprovalpopup('cs_committee_not_updated_cnt')">
                                    <span class="sub-card-label text-secondary">Not Updated</span>
                                    <span class="sub-card-label-vl"><?= $ProjectApproval['cs_committee_not_updated_cnt'] ?></span>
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
                                    <span class="sub-card-label-vl"><?= $ProjectApproval['mantri_completed_cnt'] ?><small><?= convertToReadableFormatData($ProjectApproval['mantri_completed_amt']) ; ?></small></span>
                                    
                                  </a>
                                </li>
                                <!-- <li>
                                  <a href="javascript:void(0);" onclick="projectApprovalpopup('mantri_completed_cnt')">
                                    <span class="sub-card-label text-success">Administrative Approval Amt</span>
                                    <span class="sub-card-label-vl"><= $ProjectApproval['mantri_completed_cnt'] ?><small><= convertToReadableFormatData($ProjectApproval['mantri_Administrative_completed_amt']); ?></small></span>

                                  </a>
                                </li> -->
                                <li>
                                  <a href="javascript:void(0);" onclick="projectApprovalpopup('mantri_pending_cnt')">
                                    <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small>(Mantri Parishad Approval Pending)</small></span>
                                    <span class="sub-card-label-vl"><?= $ProjectApproval['mantri_pending_cnt'] ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="projectApprovalpopup('cs_committee_pending_cnt')">
                                    <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small>(CS Committee Approval Pending)</small></span>
                                    <span class="sub-card-label-vl"><?= $ProjectApproval['cs_committee_pending_cnt'] ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="projectApprovalpopup('division_committee_approval_pending_cnt')">
                                    <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small>(Divisional Committee Approval Pending)</small></span>
                                    <span class="sub-card-label-vl"><?= $ProjectApproval['division_committee_approval_pending_cnt'] ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="projectApprovalpopup('mantri_not_required_cnt')">
                                    <span class="sub-card-label text-danger"><?= $this->lang->line('not_required') ?><small>(Mantri Parishad Approval Not Required)</small></span>
                                    <span class="sub-card-label-vl"><?= $ProjectApproval['mantri_not_required_cnt'] ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="projectApprovalpopup('mantri_not_updated_cnt')">
                                    <span class="sub-card-label text-secondary">Not Updated</span>
                                    <span class="sub-card-label-vl"><?= $ProjectApproval['mantri_not_updated_cnt'] ?></span>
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
                                <li>
                                  <a href="javascript:void(0);" onclick="projectApprovalpopup('sfc_efc_psc_completed_cnt')">
                                    <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                    <span class="sub-card-label-vl"><?= $ProjectApproval['sfc_efc_psc_completed_cnt'] ?><small><?= convertToReadableFormatData($ProjectApproval['sfc_efc_psc_completed_amt']) ; ?></small></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="projectApprovalpopup('sfc_efc_psc_pending_cnt')">
                                    <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?></span>
                                    <span class="sub-card-label-vl"><?= $ProjectApproval['sfc_efc_psc_pending_cnt'] ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="projectApprovalpopup('sfc_efc_psc_not_required_cnt')">
                                    <span class="sub-card-label text-danger"><?= $this->lang->line('not_required') ?></span>
                                    <span class="sub-card-label-vl"><?= $ProjectApproval['sfc_efc_psc_not_required_cnt'] ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="projectApprovalpopup('sfc_efc_psc_not_updated_cnt')">
                                    <span class="sub-card-label text-secondary">Not Updated</span>
                                    <span class="sub-card-label-vl"><?= $ProjectApproval['sfc_efc_psc_not_updated_cnt'] ?></span>
                                  </a>
                                </li>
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
                                <li>
                                  <a href="javascript:void(0);" onclick="basicDetailsPopup('dpr_completed')">
                                    <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                    <span class="sub-card-label-vl"><?= isset($basicDetails['dpr_completed']) ? $basicDetails['dpr_completed'] : 0; ?><small><?= isset($basicDetails['dpr_amount']) ? convertToReadableFormatData($basicDetails['dpr_amount']) : 0; ?> </small></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="basicDetailsPopup('dpr_pending')">
                                    <span class="sub-card-label text-danger"> <?= $this->lang->line('pending') ?></span>
                                    <span class="sub-card-label-vl"><?= isset($basicDetails['dpr_pending']) ? $basicDetails['dpr_pending'] : 0; ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="basicDetailsPopup('tender_without_dpr')">
                                    <span class="sub-card-label text-danger">Tender Without DPR</span>
                                    <span class="sub-card-label-vl"><?= isset($basicDetails['tender_without_dpr']) ? $basicDetails['tender_without_dpr'] : 0; ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="basicDetailsPopup('dpr_not_required')">
                                    <span class="sub-card-label text-danger"> DPR Not Required</span>
                                    <span class="sub-card-label-vl"><?= isset($basicDetails['dpr_not_required']) ? $basicDetails['dpr_not_required'] : 0; ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="basicDetailsPopup('dpr_not_updated')">
                                    <span class="sub-card-label text-secondary">Not Updated</span>
                                    <span class="sub-card-label-vl"><?= isset($basicDetails['dpr_not_updated']) ? $basicDetails['dpr_not_updated'] : 0; ?></span>
                                  </a>
                                </li>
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
                                    <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['technical_sanction_completed_cnt']) ? $techAdministrativeApproval['technical_sanction_completed_cnt'] : 0; ?><small><?= isset($techAdministrativeApproval['technical_sanction_completed_amt']) ? convertToReadableFormatData($techAdministrativeApproval['technical_sanction_completed_amt']) : 0; ?></small></span>
                                  </a>
                                </li>

                                <li>
                                  <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('technical_sanction_pending')">
                                    <span class="sub-card-label text-danger"> <?= $this->lang->line('pending') ?><small>(DPR Prepared)</small></span>
                                    <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['technical_sanction_pending']) ? $techAdministrativeApproval['technical_sanction_pending'] : 0; ?></span>

                                  </a>
                                </li>

                                <li>
                                  <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('technical_sanction_pending_dpr')">
                                    <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?> <small>(DPR Under Preparation)</small></span>

                                    <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['technical_sanction_pending_dpr']) ? $techAdministrativeApproval['technical_sanction_pending_dpr'] : 0; ?></span>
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
                                    <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['technical_sanction_not_required']) ? $techAdministrativeApproval['technical_sanction_not_required'] : 0; ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('technical_sanction_not_updated')">
                                    <span class="sub-card-label text-secondary">Not Updated</span>
                                    <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['technical_sanction_not_updated']) ? $techAdministrativeApproval['technical_sanction_not_updated'] : 0; ?></span>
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
                                <li>
                                  <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('administrative_sanction_completed')">
                                    <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                    <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['administrative_sanction_completed_cnt']) ? $techAdministrativeApproval['administrative_sanction_completed_cnt'] : 0; ?><small><?= isset($techAdministrativeApproval['administrative_sanction_completed_amt']) ? convertToReadableFormatData($techAdministrativeApproval['administrative_sanction_completed_amt']) : 0; ?></small></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('administrative_sanction_pending')">
                                    <span class="sub-card-label text-danger"> <?= $this->lang->line('pending') ?> </span>
                                    <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['administrative_sanction_pending']) ? $techAdministrativeApproval['administrative_sanction_pending'] : 0; ?></span>
                                  </a>
                                </li>
                                <li class="avlokadminitrative">
                                  <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('administrative_sanction_no_required')">
                                    <span class="sub-card-label text-danger"> <?= $this->lang->line('not_required') ?></span>
                                    <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['administrative_sanction_no_required']) ? $techAdministrativeApproval['administrative_sanction_no_required'] : 0; ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('administrative_sanction_not_updated')">
                                    <span class="sub-card-label text-secondary">Not Updated</span>
                                    <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['administrative_sanction_not_updated']) ? $techAdministrativeApproval['administrative_sanction_not_updated'] : 0; ?></span>
                                  </a>
                                </li>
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
                                    <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_tender_pending'])) ? $tenderDetail['tender_status_tender_pending'] : 0 ?></span>
                                  </a>
                                </li>
                                <li onclick="tenderDetails('tender_status_total_tenders')">
                                  <a href="javascript:void(0);">
                                    <span class="sub-card-label text-success">Floated</span>
                                    <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_total_tenders'])) ? $tenderDetail['tender_status_total_tenders'] : 0 ?></span>
                                  </a>
                                </li>

                                <li onclick="tenderDetails('total_tender_successful_yes')">
                                  <a href="javascript:void(0);">
                                    <span class="sub-card-label text-success">Tender Successful </span>
                                    <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_tender_successful'])) ? $tenderDetail['tender_status_tender_successful'] : 0 ?></span>
                                  </a>
                                </li>


                                <li onclick="tenderDetails('total_tender_successful_in_progress')">
                                  <a href="javascript:void(0);">
                                    <span class="sub-card-label text-danger">Tender Ongoing </span>
                                    <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_tender_ongoing'])) ? $tenderDetail['tender_status_tender_ongoing'] : 0 ?></span>
                                  </a>
                                </li>
                                <li onclick="tenderDetails('tender_status_tender_firstCall')">
                                  <a href="javascript:void(0);">
                                    <span class="sub-card-label text-danger">Fisrt Call </span>
                                    <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_tender_firstCall'])) ? $tenderDetail['tender_status_tender_firstCall'] : 0 ?></span>
                                  </a>
                                </li>
                                <li onclick="tenderDetails('tender_status_tender_secondCall')">
                                  <a href="javascript:void(0);">
                                    <span class="sub-card-label text-danger">Second Call </span>
                                    <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_tender_secondCall'])) ? $tenderDetail['tender_status_tender_secondCall'] : 0 ?></span>
                                  </a>
                                </li>
                                <li onclick="tenderDetails('tender_status_tender_ThirdCall')">
                                  <a href="javascript:void(0);">
                                    <span class="sub-card-label text-danger">Third Call </span>
                                    <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_tender_ThirdCall'])) ? $tenderDetail['tender_status_tender_ThirdCall'] : 0 ?></span>
                                  </a>
                                </li>

                                <li onclick="tenderDetails('tender_status_tender_failed')">
                                  <a href="javascript:void(0);">
                                    <span class="sub-card-label text-danger">Latest Call (Failed) </span>
                                    <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_tender_failed'])) ? $tenderDetail['tender_status_tender_failed'] : 0 ?></span>
                                  </a>
                                </li>

                              </ul>
                            </div>
                          </div>
                        
                          <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 mb-2">
                            <div class="summary-card">
                              <h3 class="summary-title"><i class="fas fa-microscope"></i>Technical Evaluation (Out of Tender Floated)</h3>
                              <ul class="sub-card-devider">
                                <li>
                                    <a href="javascript:void(0);" onclick="tenderDetails('technical_evaluation_completed')">
                                      <span class="sub-card-label text-success"><?= $this->lang->line('completed')?></span>
                                      <span class="sub-card-label-vl"><?= $basicDetails['technical_evaluation_completed'] ?></span>
                                    </a>
                                  </li>
                                  <li>
                                    <a href="javascript:void(0);" onclick="tenderDetails('technical_evaluation_pending')">
                                      <span class="sub-card-label text-danger"><?= $this->lang->line('pending')?></span>
                                      <span class="sub-card-label-vl"><?= $basicDetails['technical_evaluation_pending'] ?></span>
                                    </a>
                                  </li>
                                  
                                  <li>
                                    <a href="javascript:void(0);" onclick="tenderDetails('technical_evaluation_not_updated')">
                                      <span class="sub-card-label text-secondary">Not Updated</span>
                                      <span class="sub-card-label-vl"><?=$basicDetails['technical_evaluation_not_updated']?></span>
                                    </a>
                                  </li>
                              </ul>
                            </div>
                          </div>
                          <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 mb-2">
                            <div class="summary-card">
                              <h3 class="summary-title"><i class="fas fa-calculator"></i>Financial Evaluation (Out of Tender Floated)</h3>
                              <ul class="sub-card-devider">
                                <li>
                                  <a href="javascript:void(0);" onclick="tenderDetails('financial_evaluation_completed')">
                                    <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                    <span class="sub-card-label-vl"><?= $basicDetails['financial_evaluation_completed'] ?></span>
                                  </a>
                                </li>
                                <li>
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
                                </li>
                              </ul>
                            </div>
                          </div>
                          <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 mb-2">
                            <div class="summary-card">
                              <h3 class="summary-title"><i class="fas fa-money-bill-wave"></i>Financial Sanction (Out of Tender Floated)</h3>
                              <ul class="sub-card-devider">
                                <li>
                                  <a href="javascript:void(0);" onclick="tenderDetails('financial_sanction_completed')" >
                                    <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                    <span class="sub-card-label-vl"><?= $basicDetails['financial_sanction_completed'] ?>

                                    <small><?=(isset($basicDetails['financial_sanction_completed_amount']) && $basicDetails['financial_sanction_completed_amount'] > 0)? convertToReadableFormatData($basicDetails['financial_sanction_completed_amount']) :0 ?></small>
                                  
                                  </span>
                                  </a>
                                </li>
                                <li>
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
                                </li>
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
                                <li>
                                  <a href="javascript:void(0);" onclick="workProcessPopup('vender_on_board_yes')">
                                    <span class="sub-card-label text-success"> <?= $this->lang->line('yes'); ?></span>
                                    <span class="sub-card-label-vl"><?= isset($workProcess['vendor_onboarded']) ? $workProcess['vendor_onboarded'] : 0; ?></span>
                                  </a>
                                </li>
                              </ul>
                            </div>
                          </div>

                          <!-- LOI status -->
                          <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                            <div class="summary-card">
                              <h3 class="summary-title"><i class="fas fa-envelope-open-text"></i><?= $this->lang->line('LOI_Status') ?></h3>
                              <ul class="sub-card-devider">
                                <li>
                                  <a href="javascript:void(0);" onclick="workProcessPopup('loi_issued_yes')">
                                    <span class="sub-card-label text-success"> <?= $this->lang->line('issued'); ?></span>
                                    <span class="sub-card-label-vl"><?= isset($workProcess['loi_issued_yes']) ? $workProcess['loi_issued_yes'] : 0; ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="workProcessPopup('loi_issued_awaiting')">
                                    <span class="sub-card-label text-danger"><?= $this->lang->line('pending'); ?></span>
                                    <span class="sub-card-label-vl"><?= isset($workProcess['loi_issued_awaiting']) ? $workProcess['loi_issued_awaiting'] : 0; ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="workProcessPopup('loi_not_updated')">
                                    <span class="sub-card-label text-secondary">Not Updated</span>
                                    <span class="sub-card-label-vl"><?= isset($workProcess['loi_not_updated']) ? $workProcess['loi_not_updated'] : 0; ?></span>
                                  </a>
                                </li>
                              </ul>
                            </div>
                          </div>
                          <!-- ./col -->


                          <!-- agreement status -->
                          <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                            <div class="summary-card">
                              <h3 class="summary-title"><i class="fas fa-file-contract"></i>Agreement Status </h3>
                              <ul class="sub-card-devider">
                                <li>
                                  <a href="javascript:void(0);" onclick="workProcessPopup('agreement_signed_yes')">
                                    <span class="sub-card-label text-success"> <?= $this->lang->line('yes'); ?></span>
                                    <span class="sub-card-label-vl"><?= isset($workProcess['agreement_signed_yes']) ? $workProcess['agreement_signed_yes'] : 0; ?><small><?= isset($workProcess['agreement_amount']) ? convertToReadableFormatData($workProcess['agreement_amount']) : 0; ?></small></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="workProcessPopup('agreement_signed_awaiting')">
                                    <span class="sub-card-label text-danger"><?= $this->lang->line('pending'); ?></span>
                                    <span class="sub-card-label-vl"><?= isset($workProcess['agreement_signed_awaiting']) ? $workProcess['agreement_signed_awaiting'] : 0; ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="workProcessPopup('agreement_not_updated')">
                                    <span class="sub-card-label text-secondary">Not Updated</span>
                                    <span class="sub-card-label-vl"><?= isset($workProcess['agreement_not_updated']) ? $workProcess['agreement_not_updated'] : 0; ?></span>
                                  </a>
                                </li>

                              </ul>
                            </div>
                          </div>
                          <!-- ./col -->


                          <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                            <div class="summary-card">
                              <h3 class="summary-title"><i class="fas fa-briefcase"></i><?= $this->lang->line('work_order') ?></h3>
                              <ul class="sub-card-devider">
                                <li>
                                  <a href="javascript:void(0);" onclick="workProcessPopup('work_order_issued_yes')">
                                    <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                    <span class="sub-card-label-vl"><?= isset($workProcess['work_order_issued_yes']) ? $workProcess['work_order_issued_yes'] : 0; ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="workProcessPopup('work_order_issued_awaiting')">
                                    <span class="sub-card-label text-danger"> <?= $this->lang->line('pending') ?></span>
                                    <span class="sub-card-label-vl"><?= isset($workProcess['work_order_issued_awaiting']) ? $workProcess['work_order_issued_awaiting'] : 0; ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="workProcessPopup('work_order_not_updated')">
                                    <span class="sub-card-label text-secondary">Not Updated</span>
                                    <span class="sub-card-label-vl"><?= isset($workProcess['work_order_not_updated']) ? $workProcess['work_order_not_updated'] : 0; ?></span>
                                  </a>
                                </li>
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
                                    <span class="sub-card-label-vl"><?= isset($projectPlanDetailsCreated) ? $projectPlanDetailsCreated : ''; ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="projectPlanData('projectPlanPending')">
                                    <span class="sub-card-label text-danger"> <?= $this->lang->line('pending') ?></span>
                                    <span class="sub-card-label-vl"><?= isset($projectPlanPending) ? $projectPlanPending : 0; ?></span>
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
                                    <span class="sub-card-label-vl"><?= isset($workProcess['implementation_yes']) ? $workProcess['implementation_yes'] : 0; ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="workProcessPopup('implementation_awaiting')">
                                    <span class="sub-card-label text-danger"><?= $this->lang->line('to_be_started'); ?></span>
                                    <span class="sub-card-label-vl"><?= isset($workProcess['implementation_awaiting']) ? $workProcess['implementation_awaiting'] : 0; ?></span>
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
                                    <span class="sub-card-label-vl"><?= isset($projectNocCounttWise->total_projects_with_noc) ? $projectNocCounttWise->total_projects_with_noc : 0; ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);">
                                    <span class="sub-card-label text-danger">NOC's Created</span>
                                    <span class="sub-card-label-vl"><?= isset($projectNocCounttWise->total_noc_created) ? $projectNocCounttWise->total_noc_created : 0; ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);">
                                    <span class="sub-card-label text-danger">NOC's Completed</span>
                                    <span class="sub-card-label-vl"><?= isset($projectNocCounttWise->total_noc_completed) ? $projectNocCounttWise->total_noc_completed : 0; ?></span>
                                  </a>
                                </li>

                                <li>
                                  <a href="javascript:void(0);">
                                    <span class="sub-card-label text-danger">NOC's Pending</span>
                                    <span class="sub-card-label-vl"><?= isset($projectNocCounttWise->total_noc_pending) ? $projectNocCounttWise->total_noc_pending : 0; ?></span>
                                  </a>
                                </li>
                              </ul>
                            </div>
                          </div>
                          
                          <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 mb-2">
                            <div class="summary-card">
                              <h3 class="summary-title"><i class="fas fa-id-badge"></i><?= $this->lang->line('land_acquisition'); ?></h3>
                              <ul class="sub-card-devider">

                                <li>
                                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_required_yes')">
                                    <span class="sub-card-label text-success"> <?= $this->lang->line('completed'); ?></span>
                                    <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_required_yes']) ? $landAcquisition['land_acquisition_required_yes'] : 0; ?></span>
                                  </a>
                                </li>

                                <li>
                                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_required_no')">
                                    <span class="sub-card-label text-danger"> <?= $this->lang->line('not_required'); ?></span>
                                    <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_required_no']) ? $landAcquisition['land_acquisition_required_no'] : 0; ?></span>
                                  </a>
                                </li>

                                <li>
                                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_status_started')">
                                    <span class="submenu-label"><?= $this->lang->line('started'); ?></span>
                                    <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_status_started']) ? $landAcquisition['land_acquisition_status_started'] : 0; ?></span>
                                  </a>
                                </li>

                                <li>
                                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_status_to_be_started')">
                                    <span class="submenu-label"><?= $this->lang->line('to_be_started'); ?></span>
                                    <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_status_to_be_started']) ? $landAcquisition['land_acquisition_status_to_be_started'] : 0; ?></span>
                                  </a>
                                </li>

                                <li>
                                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_status_pending_for_approval')">
                                    <span class="sub-card-label text-danger">Pending For Approval</span>
                                    <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_status_pending_for_approval']) ? $landAcquisition['land_acquisition_status_pending_for_approval'] : 0; ?></span>
                                  </a>
                                </li>
                               
                                <li>
                                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_type_public')">
                                    <span class="submenu-label"><?= $this->lang->line('public'); ?></span>
                                    <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_type_public']) ? $landAcquisition['land_acquisition_type_public'] : 0; ?> (<?= isset($landAcquisition['land_acquisition_type_public_area']) ? number_format($landAcquisition['land_acquisition_type_public_area'],2) : 0; ?> in Acres)</span>
                                  </a>
                                </li>

                                <li>
                                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_type_private')">
                                    <span class="submenu-label"><?= $this->lang->line('private'); ?></span>
                                    <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_type_private']) ? $landAcquisition['land_acquisition_type_private'] : 0; ?> (<?= isset($landAcquisition['land_acquisition_type_private_area']) ? number_format($landAcquisition['land_acquisition_type_private_area'],2) : 0; ?> in Acres)</span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_type_both')">
                                    <span class="submenu-label"><?= $this->lang->line('both'); ?></span>
                                    <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_type_both']) ? $landAcquisition['land_acquisition_type_both'] : 0; ?> (<?= isset($landAcquisition['land_acquisition_type_both_area']) ? number_format($landAcquisition['land_acquisition_type_both_area'],2) : 0; ?> in Acres)</span>
                                  </a>
                                </li>

                                <li>
                                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_area_amt')">
                                    <span class="submenu-label">LA <?= $this->lang->line('amount'); ?></span>
                                    <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_area_amt']) ? number_format($landAcquisition['land_acquisition_area_amt'] / 10000000, 2) : 0; ?> Cr.(<?=  $landAcquisition['land_acquisition_area_amt_count'] ?>)</span>
                                  </a>
                                </li>

                                <li>
                                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_area_compensation_amt')">
                                    <span class="submenu-label"><?= $this->lang->line('compensation_amount'); ?></span>
                                    <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_area_compensation_amt']) ? number_format($landAcquisition['land_acquisition_area_compensation_amt'] / 10000000, 2) : 0; ?> Cr.(<?=$landAcquisition['land_acquisition_area_compensation_amt_count'] ?>)</span>
                                  </a>
                                </li>
                
                              </ul>
                            </div>
                          </div>

                          <!-- tendet status -->
                          <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 mb-2 d-none">
                            <div class="summary-card">
                              <h3 class="summary-title"><i class="fas fa-chart-line"></i>Physical Progress (Where contractor Onboarded)</h3>
                              <ul class="cm-list-dt progress__stats__list">
                              <li class="work-not-started" onclick="physicalProgressPopup('not_started')">
                                <span class="nivida-count"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->no_Progress : 0 ?></span>
                                <span class="nivida-label">NO Progress</span>
                              </li>
                              <li class="work-progress__step__1" onclick="physicalProgressPopup('started_1_10')">
                                <span class="nivida-count text-dark"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_1_10 : 0 ?></span>
                                <span class="nivida-label text-dark">1-10% </span>
                              </li>
                              <li class="work-progress__step__2" onclick="physicalProgressPopup('started_11_25')">
                                <span class="nivida-count text-dark"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_11_25 : 0 ?></span>
                                <span class="nivida-label text-dark">11-25% </span>
                              </li>
                              <li class="work-progress__step__3" onclick="physicalProgressPopup('started_26_50')">
                                <span class="nivida-count text-dark"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_26_50 : 0 ?></span>
                                <span class="nivida-label text-dark">26-50% </span>
                              </li>
                              <li class="work-progress__step__4" onclick="physicalProgressPopup('started_51_75')">
                                <span class="nivida-count text-dark"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_51_75 : 0 ?></span>
                                <span class="nivida-label text-dark">51-75% </span>
                              </li>
                              <li class="work-progress__step__5" onclick="physicalProgressPopup('started_76_99')">
                                <span class="nivida-count"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_76_99 : 0 ?></span>
                                <span class="nivida-label">76-99% </span>
                              </li>
                              <li class="work-progress__step__completed" onclick="physicalProgressPopup('completed')">
                                <span class="nivida-count"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_100 : 0 ?></span>
                                <span class="nivida-label">100%</span>
                              </li>
                            </ul>
                            </div>
                          </div>

                          <!-- /.row -->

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
                                  <button class="nav-link active" id="physicalProgress-tab" data-toggle="tab" data-target="#physicalProgress" type="button" role="tab" aria-controls="physicalProgress" aria-selected="true">भौतिक प्रगति की स्थिति (परियोजनाओं की संख्या )</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                  <button class="nav-link" id="physicalProgressdelay-tab" data-toggle="tab" data-target="#physicalProgressdelay" type="button" role="tab" aria-controls="physicalProgressdelay" aria-selected="true">भौतिक प्रगति में देरी (परियोजनाओं की संख्या )</button>
                                </li>
                              </ul>
                            </div>
                            <div class="tab-content p-2">
                              <div class="tab-pane fade show active" id="physicalProgress">
                                <!-- tendet status -->
                                <div class="tender__status__card mb-1">
                                  <div class="summary-card cm-summary-card physical_summary__card cs__dashboard__progress">
                                    <h3 class="summary-title"><i class="fas fa-chart-line"></i>Physical Progress (Where contractor Onboarded)
                                      <div class="btn-toolbar btn__view__more">
                                        <button type="button" class="btn btn-info" id="viewMoreBtn">View More <i class="fas fa-arrow-right"></i></button>
                                      </div>
                                    </h3>
                                    <div class="cm-summary-card-body bg-white">
                                      <ul class="cm-list-dt progress__stats__list">
                                        <li class="work-not-started" onclick="physicalProgressPopup('not_started')">
                                          <span class="nivida-count"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->no_Progress : 0 ?></span>
                                          <span class="nivida-label">NO Progress</span>
                                        </li>
                                        <li class="work-progress__step__1" onclick="physicalProgressPopup('started_1_10')">
                                          <span class="nivida-count text-dark"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_1_10 : 0 ?></span>
                                          <span class="nivida-label text-dark">1-10% </span>
                                        </li>
                                        <li class="work-progress__step__2" onclick="physicalProgressPopup('started_11_25')">
                                          <span class="nivida-count text-dark"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_11_25 : 0 ?></span>
                                          <span class="nivida-label text-dark">11-25% </span>
                                        </li>
                                        <li class="work-progress__step__3" onclick="physicalProgressPopup('started_26_50')">
                                          <span class="nivida-count text-dark"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_26_50 : 0 ?></span>
                                          <span class="nivida-label text-dark">26-50% </span>
                                        </li>
                                        <li class="work-progress__step__4" onclick="physicalProgressPopup('started_51_75')">
                                          <span class="nivida-count text-dark"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_51_75 : 0 ?></span>
                                          <span class="nivida-label text-dark">51-75% </span>
                                        </li>
                                        <li class="work-progress__step__5" onclick="physicalProgressPopup('started_76_99')">
                                          <span class="nivida-count"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_76_99 : 0 ?></span>
                                          <span class="nivida-label">76-99% </span>
                                        </li>
                                        <li class="work-progress__step__completed" onclick="physicalProgressPopup('completed')">
                                          <span class="nivida-count"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_100 : 0 ?></span>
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
                                    <h3 class="summary-title"><i class="fas fa-chart-line"></i>Physical Progress (Where contractor Onboarded)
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

                        <div class="header-title-tab d-none">
                          <h2><i class="fa-solid fa-desktop"></i>Task And Activity Monitoring</h2>
                        </div>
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

                <div class="tab-pane fade" id="departmentTab" role="tabpanel" aria-labelledby="department-tab">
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


                                        <td <?php if ($department->totalProjectCnt > 0) { ?>onclick="departmentWiseData('Total_Project_Proposed','<?= $department->agency_id ?>')" style="cursor:pointer;" <?php } ?>><?= $department->totalProjectCnt ?></td>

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
                                        <td>No record found!</td>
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

                <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">

                    <div class="tender-details-tab p-2">
                    <div class="row">
                        <div class="col mb-2">
                        <div class="summary-card">
                            <h3 class="summary-title">Technical Sanction</h3>
                            <ul class="sub-card-devider">
                            <li>
                                <a href="javascript:void(0);">
                                <span class="sub-card-label text-success">Completed</span>
                                <span class="sub-card-label-vl"><?= (isset($tenderDetail['technical_sanction_complete'])) ? $tenderDetail['technical_sanction_complete'] : 0 ?></span>
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0);">
                                <span class="sub-card-label text-orange">Pending</span>
                                <span class="sub-card-label-vl"><?= (isset($tenderDetail['technical_sanction_pending'])) ? $tenderDetail['technical_sanction_pending'] : 0 ?></span>
                                </a>
                            </li>
                            </ul>
                        </div>
                        </div>
                        <!-- ./col -->
                        <div class="col mb-2">
                        <div class="summary-card">
                            <h3 class="summary-title">Administrative Sanction</h3>
                            <ul class="sub-card-devider">
                            <li>
                                <a href="javascript:void(0);">
                                <span class="sub-card-label text-success">Completed</span>
                                <span class="sub-card-label-vl"><?= (isset($tenderDetail['administrative_sanction_complete'])) ? $tenderDetail['administrative_sanction_complete'] : 0 ?></span>
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0);">
                                <span class="sub-card-label text-orange">Pending</span>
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
                                <span class="sub-card-label text-success">Completed</span>
                                <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_total_tenders'])) ? $tenderDetail['tender_status_total_tenders'] : 0 ?></span>
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0);">
                                <span class="sub-card-label text-orange">Pending</span>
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
                                <span class="sub-card-label text-success">Completed</span>
                                <span class="sub-card-label-vl"><?= (isset($tenderDetail['technical_evaluation_complete'])) ? $tenderDetail['technical_evaluation_complete'] : 0 ?></span>
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0);">
                                <span class="sub-card-label text-orange">Pending</span>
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
                                <span class="sub-card-label text-success">Completed</span>
                                <span class="sub-card-label-vl"><?= (isset($tenderDetail['financial_evaluation_complete'])) ? $tenderDetail['financial_evaluation_complete'] : 0 ?></span>
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0);">
                                <span class="sub-card-label text-orange">Pending</span>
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


                                                <td><a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($tenderPubData->newProjectIDforall)) ?>" target="_blank" ><?= $tenderPubData->project_title; ?></a></td>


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


                                                <td><a href="javascript:void(0);" onclick="tendercallPopup(<?= $tenderPubData->project_id; ?>)"><?= $tenderPubData->cntCall; ?></a></td><!-- data-target="#tenderModal" data-toggle="modal"-->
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
                                        <td colspan="9" class="text-center text-muted">No data available</td>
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

                <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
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

                <div class="tab-pane fade" id="maps" role="tabpanel" aria-labelledby="maps-tab">
                    <div class="map-tab-panel p-2">
                    <div class="filter-area-box form-layout form-group-label">
                        <div class="row">
                        <div class="col-lg-6 col-xl-6 col-sm-8">
                            <div class="form-group">
                            <label for="">Projects</label>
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
                        <div class="col-lg-3 col-sm-4 col-12">
                            <div class="form-group btn-toolbar filter-form-btn">
                            <button type="button" class="btn btn-primary btn-submit">Submit</button>
                            <button type="button" class="btn btn-secondary btn-cancel">Cancel</button>
                            </div>
                        </div>
                        </div>
                    </div>
                    <div class="map-view-area" id="googleMap"> </div>
                    </div>

                </div>
            </div>
            <!-- ./tabscontent -->
          </div>

          
        </div>
      </div>