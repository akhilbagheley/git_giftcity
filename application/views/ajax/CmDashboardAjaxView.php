        <div class="row">            
            <div class="col-lg-3 col-md-4 col-sm-6 col-12 " onclick="basicDetailsPopup('total_projects')">
              <div class="card cm-dashboard-card card-bg-success  mb-3">
                <div class="card-body">
                  <div class="card-icon">
                    <i class="fas fa-tasks"></i>
                  </div>
                  <h3 class="card-title">कुल परियोजनाएँ</h3>
                  <h4 class="count-view"><?= isset($basicDetails['total_project']) ? count($basicDetails['total_project']) : 0; ?></h4>
                </div>
              </div>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 col-12 " onclick="basicDetailsPopup('total_projects_amout')">
              <div class="card cm-dashboard-card card-bg-primary  mb-3">
                <div class="card-body">
                  <div class="card-icon">
                    <i class="fas fa-rupee-sign"></i>
                  </div>
                  <h3 class="card-title">कुल लागत</h3>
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
                  <h3 class="card-title">कुल विभाग</h3>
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
                  <h3 class="card-title">क्रियान्वयन एजेंसी</h3>
                  <h4 class="count-view"><?= isset($basicDetails['total_executing_agency']) ? count($basicDetails['total_executing_agency']) : 0; ?></h4>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 mb-3">
              <div class="summary-of-simhasth">
                <table class="table border-none grid-column-fixed">
                  <tbody>
                    <tr>
                      <th></th>
                      <th>
                        <h3 class="label-title">सिंहस्थ मद</h3>
                      </th>
                      <th>
                        <h3 class="label-title">विभागीय मद</h3>
                      </th>
                      <th>
                        <h3 class="label-title">अन्य मद (PPP, CSR)</h3>
                      </th>
                    </tr>
                    <tr>
                      <th>
                        <h3 class="label-title data-label">परियोजनाएँ </h3>
                      </th>
                      <td onclick="funcdingAgenciesData('funcdingAgency','223')">
                        <div class="td-dash-card">
                          <?=(isset($fundingAgencyArr['simhastha_cnt']) && $fundingAgencyArr['simhastha_cnt'] > 0)?$fundingAgencyArr['simhastha_cnt']:0?>
                        </div>
                      </td>
                      <td onclick="funcdingAgenciesData('total_departments_fund')">
                        <div class="td-dash-card">
                          <?=(isset($fundingAgencyArr['department_cnt']) && $fundingAgencyArr['department_cnt'] > 0)?$fundingAgencyArr['department_cnt']:0?>
                        </div>
                      </td>
                      <td onclick="fundingAgenciesData('otherAgency')">
                        <div class="td-dash-card">
                          <?=(isset($fundingAgencyArr['Other_cnt']) && $fundingAgencyArr['Other_cnt'] > 0)?$fundingAgencyArr['Other_cnt']:0?>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <th>
                        <h3 class="label-title data-label">लागत (In Cr.) </h3>
                      </th>
                      <td onclick="funcdingAgenciesData('funcdingAgency','223')">
                        <div class="td-dash-card">
                          <?=convertToReadableFormatData($fundingAgencyArr['simhastha_fund'])?> 
                        </div>
                      </td>
                      <td onclick="funcdingAgenciesData('total_departments_fund')">
                        <div class="td-dash-card">
                          <?=convertToReadableFormatData($fundingAgencyArr['department'])?>
                        </div>
                      </td>
                      <td onclick="fundingAgenciesData('otherAgency')">
                        <div class="td-dash-card">
                          <?=convertToReadableFormatData($fundingAgencyArr['Other_fund'])?> 
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 mb-3">
              <div class="summary-of-simhasth summary_of__approval">
                <table class="table border-none grid-column-fixed">
                  <tbody>
                    <tr>
                      <th></th>
                      <th>
                        <h3 class="label-title">सीएस समिति अनुमोदन</h3>
                      </th>
                      <th>
                        <h3 class="label-title">मंत्रिपरिषद अनुमोदन</h3>
                      </th>
                      <th>
                        <h3 class="label-title">SFC/EFC/PSC अनुमोदन</h3>
                      </th>
                    </tr>
                    <tr>
                      <th>
                        <h3 class="label-title data-label">परियोजनाएँ </h3>
                      </th>
                      <td onclick="projectApprovalpopup('cs_committee_completed_cnt')">
                        <div class="td-dash-card">
                          <?= $ProjectApproval['cs_committee_completed_cnt'] ?>
                        </div>
                      </td>
                      <td>
                        <div class="td-dash-card" onclick="projectApprovalpopup('mantri_completed_cnt')">
                          <?= $ProjectApproval['mantri_completed_cnt'] ?>
                        </div>
                      </td>
                      <td onclick="projectApprovalpopup('sfc_efc_psc_completed_cnt')">
                        <div class="td-dash-card">
                          <?= $ProjectApproval['sfc_efc_psc_completed_cnt'] ?>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <th>
                        <h3 class="label-title data-label">लागत (In Cr.) </h3>
                      </th>
                      <td onclick="projectApprovalpopup('cs_committee_completed_cnt')">
                        <div class="td-dash-card">
                          <?= convertToReadableFormatData($ProjectApproval['cs_committee_completed_amt']); ?> 
                        </div>
                      </td>
                      <td onclick="projectApprovalpopup('mantri_completed_cnt')">
                        <div class="td-dash-card">
                          <?= convertToReadableFormatData($ProjectApproval['mantri_completed_amt']); ?>
                        </div>
                      </td>
                      <td onclick="projectApprovalpopup('sfc_efc_psc_completed_cnt')">
                        <div class="td-dash-card">
                          <?= convertToReadableFormatData($ProjectApproval['sfc_efc_psc_completed_amt']); ?>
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
                  <i class="fas fa-drafting-compass"></i> डीपीआर (पूर्ण) की स्थिति
                </h3>
                <ul class="sub-card-devider" onclick="basicDetailsPopup('dpr_completed')">
                  <li >
                    <a href="javascript:void(0);">
                      <span class="sub-card-label">
                        परियोजनाएँ
                      </span>
                      <span class="sub-card-label-vl"><?= isset($basicDetails['dpr_completed']) ? $basicDetails['dpr_completed'] : 0; ?></span>
                    </a>
                  </li>
                  <li>
                    <a href="javascript:void(0);">
                      <span class="sub-card-label">
                        राशि (In Cr.)
                      </span>
                      <span class="sub-card-label-vl"><?= isset($basicDetails['dpr_amount']) ? convertToReadableFormatData($basicDetails['dpr_amount']) : 0; ?></span>
                    </a>
                  </li>
                </ul>
              </div>
            </div> 
            <div class="col-xl-4 col-lg-4 col-sm-6 col-12 mb-3">
              <div class="summary-card cm-summary-card">
                <h3 class="summary-title">
                  <i class="fas fa-tools"></i> तकनीकी स्वीकृति (पूर्ण) की स्थिति
                </h3>
                <ul class="sub-card-devider" onclick="techAdministrativeApprovalPopup('technical_sanction_completed')">
                  <li>
                    <a href="javascript:void(0);">
                      <span class="sub-card-label">
                        परियोजनाएँ
                      </span>
                      <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['technical_sanction_completed_cnt']) ? $techAdministrativeApproval['technical_sanction_completed_cnt'] : 0; ?></span>
                    </a>
                  </li>
                  <li>
                    <a href="javascript:void(0);">
                      <span class="sub-card-label">
                        राशि (In Cr.)
                      </span>
                      <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['technical_sanction_completed_amt']) ? convertToReadableFormatData($techAdministrativeApproval['technical_sanction_completed_amt']) : 0; ?></span>
                    </a>
                  </li>
                </ul>
              </div>
            </div> 
            <div class="col-xl-4 col-lg-4 col-sm-6 col-12 mb-3">
              <div class="summary-card cm-summary-card">
                <h3 class="summary-title">
                  <i class="fas fa-check-circle"></i> प्रशासनिक अनुमोदन (पूर्ण) की स्थिति
                </h3>
                <ul class="sub-card-devider" onclick="techAdministrativeApprovalPopup('administrative_sanction_completed')">
                  <li>
                    <a href="javascript:void(0);">
                      <span class="sub-card-label">
                        परियोजनाएँ
                      </span>
                      <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['administrative_sanction_completed_cnt']) ? $techAdministrativeApproval['administrative_sanction_completed_cnt'] : 0; ?></span>
                    </a>
                  </li>
                  <li>
                    <a href="javascript:void(0);">
                      <span class="sub-card-label">
                        राशि (In Cr.)
                      </span>
                      <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['administrative_sanction_completed_amt']) ? convertToReadableFormatData($techAdministrativeApproval['administrative_sanction_completed_amt']) : 0; ?></span>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </div>

          <div class="row"> 
            <div class="col-xl-12 col-lg-12 col-sm-12 col-12 mb-3">
              <div class="summary-card cm-summary-card">
                <h3 class="summary-title">
                  <i class="fas fa-file-contract"></i> निविदा की स्थिति
                </h3>
                <div class="cm-summary-card-body bg-white">
                    <ul class="cm-list-dt bg-light-green">
                      <li onclick="tenderDetails('tender_status_total_tenders')">
                        <span class="nivida-count"><?= (isset($tenderDetail['tender_status_total_tenders'])) ? $tenderDetail['tender_status_total_tenders'] : 0 ?></span>
                        <span class="nivida-label">निविदा जारी</span>
                      </li> 
                      <li onclick="tenderDetails('technical_evaluation_completed')">
                        <span class="nivida-count"><?= $basicDetails['technical_evaluation_completed'] ?></span>
                        <span class="nivida-label">तकनीकी मूल्यांकन पूर्ण</span>
                      </li>
                      <li onclick="tenderDetails('financial_evaluation_completed')">
                        <span class="nivida-count"><?= $basicDetails['financial_evaluation_completed'] ?></span>
                        <span class="nivida-label">वित्तीय मूल्यांकन पूर्ण</span>
                      </li>
                      <li  onclick="tenderDetails('financial_sanction_completed')">
                        <span class="nivida-count"><?= $basicDetails['financial_sanction_completed'] ?></span>
                        <span class="nivida-label">वित्तीय स्वीकृति पूर्ण</span>
                      </li>
                      <li class="in__progress" onclick="tenderDetails('total_tender_successful_in_progress')">
                        <span class="nivida-count"><?= (isset($tenderDetail['tender_status_tender_ongoing'])) ? $tenderDetail['tender_status_tender_ongoing'] : 0 ?></span>
                        <span class="nivida-label">प्रक्रियाधीन</span>
                      </li>
                    </ul>
                    <ul class="cm-list-dt two-column-grid progress-status">
                      <li class="nivida-success" onclick="tenderDetails('total_tender_successful_yes')">
                        <span class="nivida-count"><?= (isset($tenderDetail['tender_status_tender_successful'])) ? $tenderDetail['tender_status_tender_successful'] : 0 ?></span>
                        <span class="nivida-label">निविदा सफल रही</span>
                      </li> 
                      <li class="nivida-progress" onclick="workProcessPopup('work_order_issued_yes')">
                        <span class="nivida-count"><?= isset($workProcess['work_order_issued_yes']) ? $workProcess['work_order_issued_yes'] : 0; ?></span>
                        <span class="nivida-label">कार्य आदेश जारी</span>
                      </li>
                    </ul>
                </div>
              </div>
            </div>
          </div>

          <div class="row"> 
            <div class="col-xl-12 col-lg-12 col-sm-12 col-12 mb-3">
              <div class="summary-card cm-summary-card physical_summary__card">
                <h3 class="summary-title">
                  <i class="fas fa-spinner"></i> भौतिक प्रगति की स्थिति  <small> (परियोजनाओं की संख्या)</small>
                </h3>
                <div class="cm-summary-card-body bg-white">
                    <ul class="cm-list-dt progress__stats__list">
                      <li class="work-not-started" onclick="physicalProgressPopup('not_started')">
                        <span class="nivida-count"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->no_Progress : 0 ?></span>
                        <span class="nivida-label">प्रारंभ नहीं हुआ</span>
                      </li> 
                      <li class="work-progress__step__1" onclick="physicalProgressPopup('stated_1_10')">
                        <span class="nivida-count"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_1_10 : 0 ?></span>
                        <span class="nivida-label">1-10%</span>
                      </li>
                      <li class="work-progress__step__2" onclick="physicalProgressPopup('stated_11_24')">
                        <span class="nivida-count"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_11_25 : 0 ?></span>
                        <span class="nivida-label">11-25%</span>
                      </li>
                      <li class="work-progress__step__3" onclick="physicalProgressPopup('stated_26_50')">
                        <span class="nivida-count"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_26_50 : 0 ?></span>
                        <span class="nivida-label">26-50%</span>
                      </li>
                      <li class="work-progress__step__4" onclick="physicalProgressPopup('stated_51_75')">
                        <span class="nivida-count"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_51_75 : 0 ?></span>
                        <span class="nivida-label">51-75%</span>
                      </li>
                      <li  class="work-progress__step__5" onclick="physicalProgressPopup('stated_76_99')">
                        <span class="nivida-count"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_76_99 : 0 ?></span>
                        <span class="nivida-label">76-99%</span>
                      </li>
                      <li class="work-progress__step__completed" onclick="physicalProgressPopup('completed')">
                        <span class="nivida-count"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_100 : 0 ?></span>
                        <span class="nivida-label">100%</span>
                      </li>
                    </ul>
                </div>
              </div>
            </div>
          </div>