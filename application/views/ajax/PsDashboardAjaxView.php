<div class="row">
            <div class="col-lg-3 col-md-4 col-sm-6 col-12 " onclick="basicDetailsPopup('total_projects')">
              <div class="card cm-dashboard-card card-bg-success  mb-3">
                <div class="card-body">
                  <div class="card-icon">
                    <i class="fas fa-tasks"></i>
                  </div>
                  <h3 class="card-title"><?= $this->lang->line('ps_dashboard_total_projects') ?></h3>
                  <h4 class="count-view"><?= isset($basicDetails['total_project']) ? count($basicDetails['total_project']) : 0; ?></h4>
                </div>
              </div>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 col-12 " onclick="basicDetailsPopup('total_projects_amout')">
              <div class="card cm-dashboard-card card-bg-primary  mb-3">
                <div class="card-body">
                  <div class="card-icon">
                    <i class="bi bi-currency-rupee"></i>
                  </div>
                  <h3 class="card-title"><?= $this->lang->line('ps_dashboard_total_cost') ?></h3>
                  <h4 class="count-view"><?= convertToReadableFormatData($basicDetails['total_project_cost']) ?></h4>
                </div>
              </div>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 col-12 " onclick="basicDetailsPopup('total_departments')">
              <div class="card cm-dashboard-card card-bg-info  mb-3">
                <div class="card-body">
                  <div class="card-icon">
                    <i class="fas fa-building"></i>
                  </div>
                  <h3 class="card-title"><?= $this->lang->line('ps_dashboard_total_departments') ?></h3>
                  <h4 class="count-view"><?= isset($basicDetails['total_department']) ? count($basicDetails['total_department']) : 0; ?></h4>
                </div>
              </div>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 col-12 " onclick="basicDetailsPopup('total_agencies')">
              <div class="card cm-dashboard-card card-bg-warning  mb-3">
                <div class="card-body">
                  <div class="card-icon">
                    <i class="fas fa-users-cog"></i>
                  </div>
                  <h3 class="card-title"><?= $this->lang->line('ps_dashboard_executing_agency') ?></h3>
                  <h4 class="count-view"><?= isset($basicDetails['total_executing_agency']) ? count($basicDetails['total_executing_agency']) : 0; ?></h4>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-lg-12">
              <div class="header-title-tab">
                <h2><i class="fas fa-coins"></i><?= $this->lang->line('fund_distribution') ?></h2>
              </div>
            </div>
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-3">
              <div class="summary-of-simhasth fund_distribution custom_scrollbar">
                <table class="table border-none grid-column-fixed">
                  <tbody>
                    <tr> 
                      <th>
                        <div class="header__ps__data">
                          <h3 class="label-title"><?= $this->lang->line('ps_dashboard_department_fund') ?></h3>
                           <div class="sub__header__tbl">
                           <span class="sub__header__tbl__label"><?= $this->lang->line('ps_dashboard_project') ?></span>
                            <span class="sub__header__tbl__amount"><?= $this->lang->line('ps_dashboard_cost') ?></span>
                           </div>
                        </div> 
                      </th>
                      <?php  if (isset($fundingAgencyArr['donor_agency']) && !empty($fundingAgencyArr['donor_agency'])) {
                        foreach ($fundingAgencyArr['donor_agency'] as $ky => $agency) { 
                          $agencyName = '';
                          if( $agency['agency_name']=='Simhastha Fund'){
                            $agencyName = $this->lang->line('ps_dashboard_simhastha_fund');
                          } elseif( $agency['agency_name']=='Amrut'){
                            $agencyName = $this->lang->line('ps_dashboard_amrut');
                          } elseif( $agency['agency_name']=='Public Private Partnership'){
                            $agencyName = $this->lang->line('ps_dashboard_ppp');
                          } elseif( $agency['agency_name']=='Mandir Fund'){
                            $agencyName = $this->lang->line('ps_dashboard_mandir_fund');
                          } elseif( $agency['agency_name']=='CSR Fund'){
                            $agencyName = $this->lang->line('ps_dashboard_csr_fund');
                          } elseif( $agency['agency_name']=='No Agency Mapped'){
                            $agencyName = $this->lang->line('ps_dashboard_no_agency_mapped');
                          }
                          
                          ?>
                        <th>
                         <div class="header__ps__data">
                          <h3 class="label-title"><?= $agencyName ?></h3>
                           <div class="sub__header__tbl">
                            <span class="sub__header__tbl__label"><?= $this->lang->line('ps_dashboard_project') ?></span>
                            <span class="sub__header__tbl__amount"><?= $this->lang->line('ps_dashboard_cost') ?></span>
                           </div>
                        </div>  
                      </th>

                    <?php  }
                      } ?>
                      
                      
                    </tr>
                    <tr>
                      <td onclick="funcdingAgenciesData('total_departments_fund')">
                        <div class="box__table_ps">
                          <div class="td-dash-card">
                           <?=(isset($fundingAgencyArr['department_cnt']) && $fundingAgencyArr['department_cnt'] > 0)?$fundingAgencyArr['department_cnt']:0?>
                          </div>
                          <div class="td-dash-card">
                            <?=convertToReadableFormatData($fundingAgencyArr['department'])?> 
                          </div>
                        </div>
                      </td>

                      <?php  if (isset($fundingAgencyArr['donor_agency']) && !empty($fundingAgencyArr['donor_agency'])) {
                        foreach ($fundingAgencyArr['donor_agency'] as $kye => $agency) {  ?>
                        <td  onclick="funcdingAgenciesData('funcdingAgency','<?=$agency['agency_id']?>')">
                        <div class="box__table_ps">
                          <div class="td-dash-card">
                           <?= (isset($agency['agency_cnt'])) ? $agency['agency_cnt'] : 0 ?>
                          </div>
                          <div class="td-dash-card">
                            <?= convertToReadableFormatData($agency['agency_amount']) ?>
                          </div>
                        </div>
                      </td>

                    <?php   }
                      } ?>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="header-title-tab">
                <h2><i class="fas fa-check-circle"></i><?= $this->lang->line('ps_dashboard_project_approvals') ?></h2>
              </div>
            </div>
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-3">
              <div class="summary-of-simhasth summary_of__approval ps_project_approval custom_scrollbar">
                <table class="table border-none grid-column-fixed">
                  <tbody>
                    <tr>
                      <th></th>
                      <th>
                        <div class="header__ps__data">
                          <h3 class="label-title"><?= $this->lang->line('simhasth_committee_approval') ?></h3>
                           <div class="sub__header__tbl">
                            <span class="sub__header__tbl__label"><?= $this->lang->line('ps_dashboard_project') ?></span>
                            <span class="sub__header__tbl__amount"><?= $this->lang->line('ps_dashboard_cost') ?></span>
                           </div>
                        </div>
                      </th>
                      <th>
                        <div class="header__ps__data">
                          <h3 class="label-title"><?= $this->lang->line('cs_committee_approval') ?></h3>
                           <div class="sub__header__tbl">
                            <span class="sub__header__tbl__label"><?= $this->lang->line('ps_dashboard_project') ?></span>
                            <span class="sub__header__tbl__amount"><?= $this->lang->line('ps_dashboard_cost') ?></span>
                           </div>
                        </div>
                       
                      </th>
                      <th>
                         <div class="header__ps__data">
                           <h3 class="label-title"><?= $this->lang->line('mantri_parishad_approval') ?></h3>
                           <div class="sub__header__tbl">
                            <span class="sub__header__tbl__label"><?= $this->lang->line('ps_dashboard_project') ?></span>
                            <span class="sub__header__tbl__amount"><?= $this->lang->line('ps_dashboard_cost') ?></span>
                           </div>
                        </div>
                      
                      </th>
                    </tr>
                    <tr>
                      <th>
                        <h3 class="label-title data-label"><?= $this->lang->line('ps_dashboard_approved_projects') ?></h3>
                      </th>
                      <td onclick="projectApprovalpopup('cs_committee_completed_cnt')">
                        <div class="box__table_ps">
                          <div class="td-dash-card">
                           <?= $ProjectApproval['cs_committee_completed_cnt'] ?>
                          </div>
                          <div class="td-dash-card">
                            <?= convertToReadableFormatData($ProjectApproval['cs_committee_completed_amt']); ?> 
                          </div>
                        </div>
                      </td>
                      <td onclick="projectApprovalpopup('mantri_completed_cnt')">
                        <div class="box__table_ps">
                          <div class="td-dash-card">
                            <?= $ProjectApproval['mantri_completed_cnt'] ?>
                          </div>
                          <div class="td-dash-card">
                            <?= convertToReadableFormatData($ProjectApproval['mantri_completed_amt']); ?> 
                          </div>
                        </div>
                      </td>
                      <td onclick="projectApprovalpopup('sfc_efc_psc_completed_cnt')">
                        <div class="box__table_ps">
                          <div class="td-dash-card">
                            <?= $ProjectApproval['sfc_efc_psc_completed_cnt'] ?>
                          </div>
                          <div class="td-dash-card">
                            <?= convertToReadableFormatData($ProjectApproval['sfc_efc_psc_completed_amt']); ?> 
                          </div>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <th>
                        <h3 class="label-title data-label"><?= $this->lang->line('ps_dashboard_pending') ?></h3>
                      </th>
                      <td onclick="projectApprovalpopup('cs_committee_pending_cnt')">
                        <div class="box__table_ps">
                          <div class="td-dash-card">
                            <?= $ProjectApproval['cs_committee_pending_cnt'] ?>
                          </div>
                          <div class="td-dash-card">
                            <?= convertToReadableFormatData($ProjectApproval['cs_committee_pending_amt']) ?> 
                          </div>
                        </div>
                      </td>
                      <td  onclick="projectApprovalpopup('mantri_pending_cnt')">
                        <div class="box__table_ps">
                          <div class="td-dash-card">
                            <?= $ProjectApproval['mantri_pending_cnt'] ?>
                          </div>
                          <div class="td-dash-card">
                            <?= convertToReadableFormatData($ProjectApproval['mantri_pending_amt']) ?>
                          </div>
                        </div>
                      </td>
                      <td  onclick="projectApprovalpopup('sfc_efc_psc_pending_cnt')">
                        <div class="box__table_ps">
                          <div class="td-dash-card">
                            <?= $ProjectApproval['sfc_efc_psc_pending_cnt'] ?>
                          </div>
                          <div class="td-dash-card">
                            <?= convertToReadableFormatData($ProjectApproval['sfc_efc_psc_pending_amt']) ?> 
                          </div>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <th>
                        <h3 class="label-title data-label"><?= $this->lang->line('ps_dashboard_not_required') ?></h3>
                      </th>
                      <td onclick="projectApprovalpopup('cs_committee_not_required_cnt')">
                        <div class="box__table_ps">
                          <div class="td-dash-card">
                            <?= $ProjectApproval['cs_committee_not_required_cnt'] ?>
                          </div>
                          <div class="td-dash-card">
                            <?= convertToReadableFormatData($ProjectApproval['cs_committee_not_required_amt']) ?> 
                          </div>
                        </div>
                      </td>
                      <td onclick="projectApprovalpopup('mantri_not_required_cnt')">
                        <div class="box__table_ps">
                          <div class="td-dash-card">
                            <?= $ProjectApproval['mantri_not_required_cnt'] ?>
                          </div>
                          <div class="td-dash-card">
                            <?= convertToReadableFormatData($ProjectApproval['mantri_not_required_amt']) ?> 
                          </div>
                        </div>
                      </td>
                      <td onclick="projectApprovalpopup('sfc_efc_psc_not_required_cnt')">
                        <div class="box__table_ps">
                          <div class="td-dash-card">
                            <?= $ProjectApproval['sfc_efc_psc_not_required_cnt'] ?>
                          </div>
                          <div class="td-dash-card">
                            <?= convertToReadableFormatData($ProjectApproval['sfc_efc_psc_not_required_amt']) ?> 
                          </div>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-xl-4 col-lg-4 col-sm-6 col-12 mb-3">
              <div class="summary-card cm-summary-card">
                <h3 class="summary-title">
                  <i class="fas fa-drafting-compass"></i> <?= $this->lang->line('ps_dashboard_dpr_status') ?>
                </h3>
                <ul class="sub-card-devider">
                  <li  onclick="basicDetailsPopup('dpr_completed')">
                    <a href="javascript:void(0);">
                      <span class="sub-card-label">
                        <?= $this->lang->line('ps_dashboard_projects') ?>
                      </span>
                      <span class="sub-card-label-vl"><?= isset($basicDetails['dpr_completed']) ? $basicDetails['dpr_completed'] : 0; ?><small><?= isset($basicDetails['dpr_amount']) ? convertToReadableFormatData($basicDetails['dpr_amount']) : 0; ?></small></span>
                    </a>
                  </li>
                  <li  onclick="basicDetailsPopup('dpr_pending')">
                    <a href="javascript:void(0);">
                      <span class="sub-card-label text-danger">
                        <?= $this->lang->line('ps_dashboard_pending') ?>
                      </span>
                      <span class="sub-card-label-vl"><?= isset($basicDetails['dpr_pending']) ? $basicDetails['dpr_pending'] : 0; ?></span>
                    </a>
                  </li>
                  <li  onclick="basicDetailsPopup('tender_without_dpr')">
                    <a href="javascript:void(0);">
                      <span class="sub-card-label text-danger">
                        <?= $this->lang->line('ps_dashboard_tender_without_dpr') ?>
                      </span>
                      <span class="sub-card-label-vl"><?= isset($basicDetails['tender_without_dpr']) ? $basicDetails['tender_without_dpr'] : 0; ?></span>
                    </a>
                  </li>
                  <li onclick="basicDetailsPopup('dpr_not_required')">
                    <a href="javascript:void(0);">
                      <span class="sub-card-label text-danger">
                       <?= $this->lang->line('ps_dashboard_not_required') ?>
                      </span>
                      <span class="sub-card-label-vl"><?= isset($basicDetails['dpr_not_required']) ? $basicDetails['dpr_not_required'] : 0; ?></span>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
            <div class="col-xl-4 col-lg-4 col-sm-6 col-12 mb-3">
              <div class="summary-card cm-summary-card">
                <h3 class="summary-title">
                  <i class="fas fa-tools"></i> <?= $this->lang->line('ps_dashboard_technical_approval_status') ?>
                </h3>
                <ul class="sub-card-devider" >
                  <li onclick="techAdministrativeApprovalPopup('technical_sanction_completed')">
                    <a href="javascript:void(0);">
                      <span class="sub-card-label">
                        <?= $this->lang->line('ps_dashboard_projects') ?>
                      </span>
                      <span class="sub-card-label-vl">
                        <?= isset($techAdministrativeApproval['technical_sanction_completed_cnt']) ? $techAdministrativeApproval['technical_sanction_completed_cnt'] : 0; ?><small><?= isset($techAdministrativeApproval['technical_sanction_completed_amt']) ? convertToReadableFormatData($techAdministrativeApproval['technical_sanction_completed_amt']) : 0; ?></small></span>
                    </a>
                  </li>
                  <li onclick="techAdministrativeApprovalPopup('technical_sanction_pending')">
                    <a href="javascript:void(0);">
                      <span class="sub-card-label text-danger">
                        <?= $this->lang->line('ps_dashboard_pending') ?> <small>(<?= $this->lang->line('ps_dashboard_dpr_prepared') ?>)</small>
                      </span>
                      <span class="sub-card-label-vl">
                        <?= isset($techAdministrativeApproval['technical_sanction_pending']) ? $techAdministrativeApproval['technical_sanction_pending'] : 0; ?></span>
                    </a>
                  </li>
                  <li>
                    <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('technical_sanction_pending_dpr')">
                      <span class="sub-card-label text-danger"><?= $this->lang->line('ps_dashboard_pending') ?> <small>(<?= $this->lang->line('ps_dashboard_dpr_in_progress') ?>)</small></span>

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
                      <span class="sub-card-label text-danger"><?= $this->lang->line('ps_dashboard_not_required') ?></span>
                      <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['technical_sanction_not_required']) ? $techAdministrativeApproval['technical_sanction_not_required'] : 0; ?></span>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
            <div class="col-xl-4 col-lg-4 col-sm-6 col-12 mb-3">
              <div class="summary-card cm-summary-card">
                <h3 class="summary-title">
                  <i class="fas fa-check-circle"></i> <?= $this->lang->line('ps_dashboard_administrative_approval_status') ?>
                </h3>
                <ul class="sub-card-devider" >
                  <li onclick="techAdministrativeApprovalPopup('administrative_sanction_completed')">
                    <a href="javascript:void(0);">
                      <span class="sub-card-label">
                        <?= $this->lang->line('ps_dashboard_projects') ?>
                      </span>
                      <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['administrative_sanction_completed_cnt']) ? $techAdministrativeApproval['administrative_sanction_completed_cnt'] : 0; ?><small><?= isset($techAdministrativeApproval['administrative_sanction_completed_amt']) ? convertToReadableFormatData($techAdministrativeApproval['administrative_sanction_completed_amt']) : 0; ?> </small></span>
                    </a>
                  </li>
                  <li  onclick="techAdministrativeApprovalPopup('administrative_sanction_pending')">
                    <a href="javascript:void(0);">
                      <span class="sub-card-label">
                        <?= $this->lang->line('ps_dashboard_pending') ?>
                      </span>
                      <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['administrative_sanction_pending']) ? $techAdministrativeApproval['administrative_sanction_pending'] : 0; ?></span>
                    </a>
                  </li>
                  <li class="avlokadminitrative">
                    <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('administrative_sanction_no_required')">
                      <span class="sub-card-label text-danger"><?= $this->lang->line('ps_dashboard_not_required') ?></span>
                      <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['administrative_sanction_no_required']) ? $techAdministrativeApproval['administrative_sanction_no_required'] : 0; ?></span>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-xl-12 col-lg-12 col-sm-12 col-12 mb-3">
              <div class="summary-card cm-summary-card ps-nividita-status">
                <h3 class="summary-title">
                  <i class="fas fa-file-contract"></i><?= $this->lang->line('ps_dashboard_tender_status') ?>
                </h3>
                <div class="cm-summary-card-body bg-white">
                 
                  <ul class="cm-list-dt bg-light-green">
                      <li class="work-not-started" onclick="tenderDetails('tender_status_tender_pending')">
                        
                          <span class="nivida-count"><?= (isset($tenderDetail['tender_status_tender_pending'])) ? $tenderDetail['tender_status_tender_pending'] : 0 ?></span>
                          <span class="nivida-label text-danger"><?= $this->lang->line('ps_dashboard_pending') ?></span>
                          
                        
                      </li>
                      <li onclick="tenderDetails('tender_status_total_tenders')">
                        
                          <span class="nivida-count"><?= (isset($tenderDetail['tender_status_total_tenders'])) ? $tenderDetail['tender_status_total_tenders'] : 0 ?></span>
                          <span class="nivida-label text-success"><?= $this->lang->line('ps_dashboard_tender_issued') ?></span>
                          
                        
                      </li>

                      <li onclick="tenderDetails('total_tender_successful_yes')">
                        
                          <span class="nivida-count"><?= (isset($tenderDetail['tender_status_tender_successful'])) ? $tenderDetail['tender_status_tender_successful'] : 0 ?></span>
                          <span class="nivida-label text-success"><?= $this->lang->line('ps_dashboard_tender_successful') ?></span>
                          
                        
                      </li>
                      <li onclick="tenderDetails('total_tender_successful_in_progress')">
                        
                          <span class="nivida-count"><?= (isset($tenderDetail['tender_status_tender_ongoing'])) ? $tenderDetail['tender_status_tender_ongoing'] : 0 ?></span>
                          <span class="nivida-label text-danger"><?= $this->lang->line('ps_dashboard_tender_in_progress') ?></span>
                          
                        
                      </li>
                      <li onclick="tenderDetails('tender_status_tender_firstCall')">
                        
                          <span class="nivida-count"><?= (isset($tenderDetail['tender_status_tender_firstCall'])) ? $tenderDetail['tender_status_tender_firstCall'] : 0 ?></span>
                          <span class="nivida-label text-danger"><?= $this->lang->line('ps_dashboard_first_call') ?></span>
                          
                        
                      </li>
                      <li onclick="tenderDetails('tender_status_tender_secondCall')">
                        
                          <span class="nivida-count"><?= (isset($tenderDetail['tender_status_tender_secondCall'])) ? $tenderDetail['tender_status_tender_secondCall'] : 0 ?></span>
                          <span class="nivida-label text-danger"><?= $this->lang->line('ps_dashboard_second_call') ?></span>
                          
                        
                      </li>
                      <li onclick="tenderDetails('tender_status_tender_ThirdCall')">
                        
                          <span class="nivida-count"><?= (isset($tenderDetail['tender_status_tender_ThirdCall'])) ? $tenderDetail['tender_status_tender_ThirdCall'] : 0 ?></span>
                          <span class="nivida-label text-danger"><?= $this->lang->line('ps_dashboard_third_call') ?></span>
                          
                        
                      </li>

                      <li onclick="tenderDetails('tender_status_tender_failed')">
                        
                          <span class="nivida-count"><?= (isset($tenderDetail['tender_status_tender_failed'])) ? $tenderDetail['tender_status_tender_failed'] : 0 ?></span>
                          <span class="nivida-label text-danger"><?= $this->lang->line('ps_dashboard_latest_call_failed') ?></span>
                          
                        </a>
                      </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>

           <div class="row">
            
            <div class="col-xl-4 col-lg-4 col-sm-6 col-12 mb-3">
              <div class="summary-card cm-summary-card">
                <h3 class="summary-title"><i class="fas fa-microscope"></i><?= $this->lang->line('ps_dashboard_technical_evaluation') ?></h3>
                <ul class="sub-card-devider">
                  <li onclick="tenderDetails('technical_evaluation_completed')">
                    <a href="javascript:void(0);">
                      <span class="sub-card-label">
                        <?= $this->lang->line('ps_dashboard_projects') ?>
                      </span>
                      <span class="sub-card-label-vl"><?= $basicDetails['technical_evaluation_completed'] ?><small>0 Cr.</small></span>
                    </a>
                  </li>
                  <li  onclick="tenderDetails('technical_evaluation_pending')">
                    <a href="javascript:void(0);">
                      <span class="sub-card-label text-danger">
                        <?= $this->lang->line('ps_dashboard_pending') ?>
                      </span>
                      <span class="sub-card-label-vl"><?= $basicDetails['technical_evaluation_pending'] ?><small>0 Cr.</small></span>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
            <div class="col-xl-4 col-lg-4 col-sm-6 col-12 mb-3">
              <div class="summary-card cm-summary-card">
                <h3 class="summary-title"><i class="fas fa-calculator"></i><?= $this->lang->line('ps_dashboard_financial_evaluation') ?></h3>
                <ul class="sub-card-devider" >
                  <li  onclick="tenderDetails('financial_evaluation_completed')">
                    <a href="javascript:void(0);">
                      <span class="sub-card-label">
                        <?= $this->lang->line('ps_dashboard_projects') ?>
                      </span>
                      <span class="sub-card-label-vl">
                        <?= $basicDetails['financial_evaluation_completed'] ?><small>0  Cr.</small></span>
                    </a>
                  </li>
                  <li onclick="tenderDetails('financial_evaluation_pending')">
                    <a href="javascript:void(0);">
                      <span class="sub-card-label text-danger">
                        <?= $this->lang->line('ps_dashboard_pending') ?> <small>(<?= $this->lang->line('ps_dashboard_te_completed') ?>)</small>
                      </span>
                      <span class="sub-card-label-vl"><?= $basicDetails['financial_evaluation_pending'] ?><small>0  Cr.</small></span>
                    </a>
                  </li>
                  <li>
                    <a href="javascript:void(0);" onclick="tenderDetails('financial_evaluation_pending_te_pendnig')">
                      <span class="sub-card-label text-danger"><?= $this->lang->line('ps_dashboard_pending') ?> <small>(<?= $this->lang->line('ps_dashboard_te_pending') ?>)</small></span>
                      <span class="sub-card-label-vl"><?= $basicDetails['financial_evaluation_pending_te_pendnig'] ?></span>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
            <div class="col-xl-4 col-lg-4 col-sm-6 col-12 mb-3">
              <div class="summary-card cm-summary-card">
                <h3 class="summary-title"><i class="fas fa-money-bill-wave"></i><?= $this->lang->line('ps_dashboard_financial_approval') ?></h3>
                <ul class="sub-card-devider" >
                  <li onclick="tenderDetails('financial_sanction_completed')" >
                    <a href="javascript:void(0);">
                      <span class="sub-card-label">
                        <?= $this->lang->line('ps_dashboard_projects') ?>
                      </span>
                      <span class="sub-card-label-vl"><?= $basicDetails['financial_sanction_completed'] ?><small><?=(isset($basicDetails['financial_sanction_completed_amount']) && $basicDetails['financial_sanction_completed_amount'] > 0)? convertToReadableFormatData($basicDetails['financial_sanction_completed_amount']):0 ?></small></span>
                    </a>
                  </li>
                  <li onclick="tenderDetails('financial_sanction_pending')">
                    <a href="javascript:void(0);">
                      <span class="sub-card-label text-danger">
                        <?= $this->lang->line('ps_dashboard_pending') ?> <small>(<?= $this->lang->line('ps_dashboard_fe_completed') ?>)</small>
                      </span>
                      <span class="sub-card-label-vl"><?= $basicDetails['financial_sanction_pending'] ?></span>
                    </a>
                  </li>
                  <li>
                    <a href="javascript:void(0);" onclick="tenderDetails('financial_sanction_pending_fe_pending')">
                      <span class="sub-card-label text-danger"><?= $this->lang->line('ps_dashboard_pending') ?> <small>(<?= $this->lang->line('ps_dashboard_fe_pending') ?>)</small></span>
                      <span class="sub-card-label-vl"><?= $basicDetails['financial_sanction_pending_fe_pending'] ?></span>
                    </a>
                  </li>
                  <li>
                    <a href="javascript:void(0);" onclick="tenderDetails('financial_sanction_pending_Te_pending')">
                      <span class="sub-card-label text-danger"><?= $this->lang->line('ps_dashboard_pending') ?> <small>(<?= $this->lang->line('ps_dashboard_te_pending') ?>)</small></span>
                      <span class="sub-card-label-vl"><?= $basicDetails['financial_sanction_pending_Te_pending'] ?></span>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </div>

          <div class="row ">
            <div class="col-lg-12">
              <div class="header-title-tab">
                  <h2><i class="fa-solid fa-users"></i><?= $this->lang->line('ps_dashboard_contractor_appointment') ?></h2>
              </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
              <div class="summary-card cm-summary-card">
                <h3 class="summary-title"><i class="fas fa-user-plus"></i><?= $this->lang->line('ps_dashboard_contractor_appointment') ?></h3>
                <ul class="sub-card-devider">
                  <li>
                    <a href="javascript:void(0);" onclick="workProcessPopup('vender_on_board_yes')">
                      <span class="sub-card-label text-success"><?= $this->lang->line('ps_dashboard_yes') ?></span>
                      <span class="sub-card-label-vl"><?= isset($workProcess['vendor_onboarded']) ? $workProcess['vendor_onboarded'] : 0; ?></span>
                    </a>
                  </li>
                </ul>
              </div>
            </div>

            <!-- LOI status -->
            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
              <div class="summary-card cm-summary-card">
                <h3 class="summary-title"><i class="fas fa-envelope-open-text"></i><?= $this->lang->line('ps_dashboard_loi_status') ?></h3>
                <ul class="sub-card-devider">
                  <li>
                    <a href="javascript:void(0);" onclick="workProcessPopup('loi_issued_yes')">
                      <span class="sub-card-label text-success"><?= $this->lang->line('ps_dashboard_issued') ?></span>
                      <span class="sub-card-label-vl"><?= isset($workProcess['loi_issued_yes']) ? $workProcess['loi_issued_yes'] : 0; ?></span>
                    </a>
                  </li>
                  <li>
                    <a href="javascript:void(0);" onclick="workProcessPopup('loi_issued_awaiting')">
                      <span class="sub-card-label text-danger"><?= $this->lang->line('ps_dashboard_pending') ?></span>
                      <span class="sub-card-label-vl"><?= isset($workProcess['loi_issued_awaiting']) ? $workProcess['loi_issued_awaiting'] : 0; ?></span>
                    </a>
                  </li>
                  
                </ul>
              </div>
            </div>
            <!-- ./col -->


            <!-- agreement status -->
            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
              <div class="summary-card cm-summary-card">
                <h3 class="summary-title"><i class="fas fa-file-contract"></i><?= $this->lang->line('ps_dashboard_agreement_status') ?></h3>
                <ul class="sub-card-devider">
                  <li>
                    <a href="javascript:void(0);" onclick="workProcessPopup('agreement_signed_yes')">
                      <span class="sub-card-label text-success"><?= $this->lang->line('ps_dashboard_agreement_completed') ?></span>
                      <span class="sub-card-label-vl"><?= isset($workProcess['agreement_signed_yes']) ? $workProcess['agreement_signed_yes'] : 0; ?><small><?= isset($workProcess['agreement_amount']) ? convertToReadableFormatData($workProcess['agreement_amount']) : 0; ?></small></span>
                    </a>
                  </li>
                  <li>
                    <a href="javascript:void(0);" onclick="workProcessPopup('agreement_signed_awaiting')">
                      <span class="sub-card-label text-danger"><?= $this->lang->line('ps_dashboard_agreement_pending') ?></span>
                      <span class="sub-card-label-vl"><?= isset($workProcess['agreement_signed_awaiting']) ? $workProcess['agreement_signed_awaiting'] : 0; ?></span>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
            <!-- ./col -->


            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
              <div class="summary-card cm-summary-card">
                <h3 class="summary-title"><i class="fas fa-briefcase"></i><?= $this->lang->line('ps_dashboard_work_order') ?></h3>
                <ul class="sub-card-devider">
                  <li>
                    <a href="javascript:void(0);" onclick="workProcessPopup('work_order_issued_yes')">
                      <span class="sub-card-label text-success"><?= $this->lang->line('ps_dashboard_work_order_completed') ?></span>
                      <span class="sub-card-label-vl"><?= isset($workProcess['work_order_issued_yes']) ? $workProcess['work_order_issued_yes'] : 0; ?></span>
                    </a>
                  </li>
                  <li>
                    <a href="javascript:void(0);" onclick="workProcessPopup('work_order_issued_awaiting')">
                      <span class="sub-card-label text-danger"><?= $this->lang->line('ps_dashboard_work_order_pending') ?></span>
                      <span class="sub-card-label-vl"><?= isset($workProcess['work_order_issued_awaiting']) ? $workProcess['work_order_issued_awaiting'] : 0; ?></span>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </div>

          <div class="row ">
            <div class="col-lg-12">
              <div class="header-title-tab">
                  <h2><i class="fas fa-desktop"></i><?= $this->lang->line('ps_dashboard_progress_monitoring') ?></h2>
              </div>
            </div>



            <div class="col-xl-4 col-lg-4 col-sm-6 col-12 mb-3">
              <div class="summary-card cm-summary-card">
                <h3 class="summary-title"><i class="fas fa-project-diagram"></i><?= $this->lang->line('ps_dashboard_project_plan') ?></h3>
                <ul class="sub-card-devider">
                  <li>
                    <a href="javascript:void(0);" onclick="projectPlanData('projectplanCreated')">
                      <span class="sub-card-label text-success"><?= $this->lang->line('ps_dashboard_prepared') ?></span>
                      <span class="sub-card-label-vl"><?= isset($projectPlanDetailsCreated) ? $projectPlanDetailsCreated : ''; ?></span>
                    </a>
                  </li>
                  <li>
                    <a href="javascript:void(0);" onclick="projectPlanData('projectPlanPending')">
                      <span class="sub-card-label text-danger"><?= $this->lang->line('ps_dashboard_pending') ?></span>
                      <span class="sub-card-label-vl"><?= isset($projectPlanPending) ? $projectPlanPending : 0; ?></span>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
            <div class="col-xl-4 col-lg-4 col-sm-6 col-12 mb-3">
              <div class="summary-card cm-summary-card">
                <h3 class="summary-title"><i class="fas fa-cogs"></i><?= $this->lang->line('ps_dashboard_implementation') ?></h3>
                <ul class="sub-card-devider">
                  <li>
                    <a href="javascript:void(0);" onclick="workProcessPopup('implementation_yes')">
                      <span class="sub-card-label text-success"><?= $this->lang->line('ps_dashboard_started') ?></span>
                      <span class="sub-card-label-vl"><?= isset($workProcess['implementation_yes']) ? $workProcess['implementation_yes'] : 0; ?></span>
                    </a>
                  </li>
                  <li>
                    <a href="javascript:void(0);" onclick="workProcessPopup('implementation_awaiting')">
                      <span class="sub-card-label text-danger"><?= $this->lang->line('ps_dashboard_yet_to_start') ?></span>
                      <span class="sub-card-label-vl"><?= isset($workProcess['implementation_awaiting']) ? $workProcess['implementation_awaiting'] : 0; ?></span>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
            <div class="col-xl-4 col-lg-4 col-sm-6 col-12 mb-3">
              <div class="summary-card cm-summary-card">
                <h3 class="summary-title"><i class="fas fa-id-badge"></i><?= $this->lang->line('ps_dashboard_noc') ?></h3>
                <ul class="sub-card-devider">
                  <li>
                    <a href="javascript:void(0);">
                      <span class="sub-card-label text-success"><?= $this->lang->line('ps_dashboard_projects_noc_issued') ?></span>
                      <span class="sub-card-label-vl"><?= isset($projectNocCounttWise->total_projects_with_noc) ? $projectNocCounttWise->total_projects_with_noc : 0; ?></span>
                    </a>
                  </li>
                  <li>
                    <a href="javascript:void(0);">
                      <span class="sub-card-label text-danger"><?= $this->lang->line('ps_dashboard_noc_created') ?></span>
                      <span class="sub-card-label-vl"><?= isset($projectNocCounttWise->total_noc_created) ? $projectNocCounttWise->total_noc_created : 0; ?></span>
                    </a>
                  </li>
                  <li>
                    <a href="javascript:void(0);">
                      <span class="sub-card-label text-danger"><?= $this->lang->line('ps_dashboard_noc_completed') ?></span>
                      <span class="sub-card-label-vl"><?= isset($projectNocCounttWise->total_noc_completed) ? $projectNocCounttWise->total_noc_completed : 0; ?></span>
                    </a>
                  </li>

                  <li>
                    <a href="javascript:void(0);">
                      <span class="sub-card-label text-danger"><?= $this->lang->line('ps_dashboard_noc_pending') ?></span>
                      <span class="sub-card-label-vl"><?= isset($projectNocCounttWise->total_noc_pending) ? $projectNocCounttWise->total_noc_pending : 0; ?></span>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
          <div class="tender-progress-tab">
                        <div class="cs-dashboard-tab-warapper">
                          <div class="cs-tabs-navbar">
                            <ul class="nav nav-tabs" id="projectProgressMyTab" role="tablist">
                              <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="physicalProgress-tab" data-toggle="tab" data-target="#physicalProgress" type="button" role="tab" aria-controls="physicalProgress" aria-selected="true"><?= $this->lang->line('ps_dashboard_physical_progress_status') ?></button>
                              </li>
                              <li class="nav-item" role="presentation">
                                <button class="nav-link" id="physicalProgressdelay-tab" data-toggle="tab" data-target="#physicalProgressdelay" type="button" role="tab" aria-controls="physicalProgressdelay" aria-selected="true"><?= $this->lang->line('ps_dashboard_physical_progress_delay') ?></button>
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