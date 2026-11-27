 <div class="tender-details-tab p-2">
    <div class="row">
       <div class="col mb-2">
          <div class="summary-card">
             <h3 class="summary-title"><?= $this->lang->line('technical_sanction') ?></h3>
             <ul class="sub-card-devider">
                <li>
                   <a href="javascript:void(0);">
                      <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                      <span class="sub-card-label-vl"><?= (isset($TechnicalCompleted[0]->project_count)) ? $TechnicalCompleted[0]->project_count : 0 ?></span>
                   </a>
                </li>
                <li>
                   <a href="javascript:void(0);">
                      <span class="sub-card-label text-orange"> <?= $this->lang->line('pending') . "(DPR Prepared)"  ?> </span>
                      <span class="sub-card-label-vl"><?= (isset($TechnicalPending[0]->project_count)) ? $TechnicalPending[0]->project_count : 0 ?></span>
                   </a>
                </li>
                <li>
                   <a href="javascript:void(0);">
                      <span class="sub-card-label text-orange"> <?= $this->lang->line('pending') . "(DPR Under Preparation)" ?></span>
                      <span class="sub-card-label-vl"><?= (isset($TechnicalDPRPending[0]->project_count)) ? $TechnicalDPRPending[0]->project_count : 0 ?></span>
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
                   <a href="javascript:void(0);" onclick="departmentPopupList('asCompleted')">
                      <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                      <span class="sub-card-label-vl">
                         <?= isset($asCompleted[0]->project_count) ? $asCompleted[0]->project_count : 0; ?>
                         <small><?= (isset($asCompleted[0]->amount) && $asCompleted[0]->amount > 0) ? convertToReadableFormatData($asCompleted[0]->amount) : 0; ?></small>
                      </span>
                   </a>
                </li>

                <li>
                   <a href="javascript:void(0);" onclick="departmentPopupList('asPending')">
                      <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?></span>
                      <span class="sub-card-label-vl">
                         <?= isset($asPending[0]->project_count) ? $asPending[0]->project_count : 0; ?>
                         <small><?= (isset($asPending[0]->amount) && $asPending[0]->amount > 0) ? convertToReadableFormatData($asPending[0]->amount) : 0; ?></small>
                      </span>
                   </a>
                </li>

                <li class="avlokadminitrative">
                   <a href="javascript:void(0);" onclick="departmentPopupList('asNotRequired')">
                      <span class="sub-card-label text-danger"><?= $this->lang->line('not_required') ?></span>
                      <span class="sub-card-label-vl">
                         <?= isset($asNotRequired[0]->project_count) ? $asNotRequired[0]->project_count : 0; ?>
                         <small><?= (isset($asNotRequired[0]->amount) && $asNotRequired[0]->amount > 0) ? convertToReadableFormatData($asNotRequired[0]->amount) : 0; ?></small>
                      </span>
                   </a>
                </li>

                <li>
                   <a href="javascript:void(0);" onclick="departmentPopupList('asNotUpdated')">
                      <span class="sub-card-label text-secondary">Not Updated</span>
                      <span class="sub-card-label-vl">
                         <?= isset($asNotUpdated[0]->project_count) ? $asNotUpdated[0]->project_count : 0; ?>
                         <small><?= (isset($asNotUpdated[0]->amount) && $asNotUpdated[0]->amount > 0) ? convertToReadableFormatData($asNotUpdated[0]->amount) : 0; ?></small>
                      </span>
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
                      <span class="sub-card-label-vl"><?= (isset($tenderSummary->tender_status_total_tenders)) ? $tenderSummary->tender_status_total_tenders : 0 ?></span>
                   </a>
                </li>
                <li>
                   <a href="javascript:void(0);">
                      <span class="sub-card-label text-orange"> <?= $this->lang->line('pending') ?></span>
                      <span class="sub-card-label-vl"><?= (isset($tender_published->project_count)) ? $tender_published->project_count : 0 ?></span>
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
                   <a href="javascript:void(0);" onclick="departmentPopupList('technical_evaluation_completed')">
                      <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                      <span class="sub-card-label-vl"><?= isset($technical_evaluation->te_completed) ? $technical_evaluation->te_completed : 0; ?></span>
                   </a>
                </li>
                <li>
                   <a href="javascript:void(0);" onclick="departmentPopupList('technical_evaluation_pending')">
                      <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?></span>
                      <span class="sub-card-label-vl"><?= isset($technical_evaluation->te_pending) ? $technical_evaluation->te_pending : 0; ?></span>
                   </a>
                </li>

                <li>
                   <a href="javascript:void(0);" onclick="departmentPopupList('technical_evaluation_not_updated')">
                      <span class="sub-card-label text-secondary">Not Updated</span>
                      <span class="sub-card-label-vl"><?= isset($technical_evaluation->te_not_updated) ? $technical_evaluation->te_not_updated : 0; ?></span>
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
                   <a href="javascript:void(0);" onclick="departmentPopupList('financial_evaluation_completed')">
                      <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                      <span class="sub-card-label-vl"><?= isset($financial_evaluation->fe_completed) ? $financial_evaluation->fe_completed : 0; ?></span>
                   </a>
                </li>
                <li>
                   <a href="javascript:void(0);" onclick="departmentPopupList('financial_evaluation_pending')">
                      <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small>(TE Completed)</small></span>
                      <span class="sub-card-label-vl"><?= isset($financial_evaluation->fe_pending_te_completed) ? $financial_evaluation->fe_pending_te_completed : 0; ?></span>
                   </a>
                </li>
                <li>
                   <a href="javascript:void(0);" onclick="departmentPopupList('financial_evaluation_pending_te_pendnig')">
                      <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small>(TE Pending)</small></span>
                      <span class="sub-card-label-vl"><?= isset($financial_evaluation->fe_pending_te_pending) ? $financial_evaluation->fe_pending_te_pending : 0; ?></span>
                   </a>
                </li>

                <li>
                   <a href="javascript:void(0);" onclick="departmentPopupList('financial_evaluation_not_updated')">
                      <span class="sub-card-label text-secondary">Not Updated</span>
                      <span class="sub-card-label-vl"><?= isset($financial_evaluation->fe_not_updated) ? $financial_evaluation->fe_not_updated : 0; ?></span>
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
                                  <?php if (!empty($tableTenderSummary)) {
                                       $i = 1;
                                       foreach ($tableTenderSummary as $tenderPubData) {
                                          $status = $tenderPubData->tender_successful;
                                          $badgeClass = ($status == 0) ? "badge-soft-danger" : (($status == 1) ? "badge-soft-success" : (($status == 2) ? "badge-soft-warning" : "badge-soft-secondary"));

                                          $statusText = ($status == 0) ? "No" : (($status == 1) ? "Yes" : (($status == 2) ? "In Progress" : ""));
                                    ?>
                                        <tr>
                                           <td><?= $i; ?></td>
                                           <td><?= $tenderPubData->department_name; ?></td>
                                           <td><a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($tenderPubData->project_id)) ?>" target="_blank"><?= $tenderPubData->project_title; ?></a></td>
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
                                           <td><a href="javascript:void(0);" onclick="tendercallPopup(<?= $tenderPubData->project_id; ?>)"><?= $tenderPubData->tender_call; ?></a></td>
                                           <!-- data-target="#tenderModal" data-toggle="modal"-->
                                           <td>
                                              <?php
                                                $status = "";
                                                $textClass = ""; // Define text class variable

                                                if ($tenderPubData->tender_call == 0) {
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