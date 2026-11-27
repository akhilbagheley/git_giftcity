 <div class="cm-dashboard-box-wrapper">
     <div class="atr-count-wrapper">
         <div class="atr-card-wrapper border-blue">

             <a href="javascript:void(0);" onclick="basicDetailsPopup('total_departments')">
                 <h2 class="atr-card-title"><i class="fas fa-clipboard-list"></i>कुल परियोजनाएं</h2>
                 <div class="atr-card-toolbar">
                     <div class="atr-inner-wrapper">
                         <span class="atr-wrapper-no text-success-hover"><?= isset($basicDetails['total_project']) ? count($basicDetails['total_project']) : 0; ?></span>
                         <h3 class="atr-subtitle text-success">परियोजनाएं</h3>
                     </div>

                     <div class="atr-inner-wrapper">
                         <span class="atr-wrapper-no text-pending-hover"><?= convertToReadableFormatData($basicDetails['total_project_cost']) ?></span>
                         <h3 class="atr-subtitle text-orange">लागत</h3>
                     </div>
                 </div>
             </a>
         </div>

         <div class="atr-card-wrapper border-blue">
             <a href="javascript:void(0);">
                 <h2 class="atr-card-title"><i class="fas fa-magnifying-glass"></i>विभाग / एजेंसी</h2>
                 <div class="atr-card-toolbar">
                     <div class="atr-inner-wrapper" onclick="basicDetailsPopup('total_departments')">
                         <span class="atr-wrapper-no text-success-hover"><?= isset($basicDetails['total_department']) ? count($basicDetails['total_department']) : 0; ?></span>
                         <h3 class="atr-subtitle text-success">विभाग</h3>
                     </div>

                     <div class="atr-inner-wrapper" onclick="basicDetailsPopup('total_agencies')">
                         <span class="atr-wrapper-no text-pending-hover"><?= isset($basicDetails['total_executing_agency']) ? count($basicDetails['total_executing_agency']) : 0; ?></span>
                         <h3 class="atr-subtitle text-orange">एजेंसियां</h3>
                     </div>
                 </div>
             </a>
         </div>

         <div class="atr-card-wrapper border-blue">

             <a href="javascript:void(0);" onclick="basicDetailsPopup('implementation_started')">
                 <h2 class="atr-card-title"><i class="fas fa-clipboard-check"></i>पूर्व-कार्यान्वयन परियोजनाएं</h2>
                 <div class="atr-card-toolbar">
                     <div class="atr-inner-wrapper">
                         <span class="atr-wrapper-no text-success-hover"><?= isset($workProcess['agreement_not_updated']) ? $workProcess['agreement_not_updated'] : 0; ?></span>
                         <h3 class="atr-subtitle text-success">परियोजनाएं</h3>
                     </div>

                     <div class="atr-inner-wrapper">
                         <span class="atr-wrapper-no text-pending-hover"><?= isset($workProcess['agreement_not_updated_amount']) ? convertToReadableFormatData($workProcess['agreement_not_updated_amount']) : 0; ?></span>
                         <h3 class="atr-subtitle text-orange">लागत</h3>
                     </div>
                 </div>
             </a>
         </div>

         <div class="atr-card-wrapper border-blue">
             <a href="javascript:void(0);" onclick="basicDetailsPopup('implementation_not_started')">
                 <h2 class="atr-card-title"><i class="fas fa-check-circle"></i> कार्यान्वयन परियोजनाएं</h2>
                 <div class="atr-card-toolbar">
                     <div class="atr-inner-wrapper">
                         <span class="atr-wrapper-no text-success-hover"><?= isset($workProcess['agreement_signed_yes']) ? $workProcess['agreement_signed_yes'] : 0; ?></span>
                         <h3 class="atr-subtitle text-success">परियोजनाएं</h3>
                     </div>

                     <div class="atr-inner-wrapper">
                         <span class="atr-wrapper-no text-pending-hover"><?= isset($workProcess['agreement_proposed_tentative_cost_amount']) ? convertToReadableFormatData($workProcess['agreement_proposed_tentative_cost_amount']) : 0; ?></span>
                         <h3 class="atr-subtitle text-orange">लागत</h3>
                     </div>
                 </div>
             </a>
         </div>
         <?php



            $grand_total = [
                'project_count'      => 0,
                'financial_amount'   => 0,
                'la_amount'          => 0,
                'sanctioned_amount'  => 0,
                'demand_amount'      => 0,
                'process_amount'     => 0,
                'pending_amount'     => 0,
                'uc_amount'          => 0,
                'uc_count'           => 0
            ];

            if (!empty($allFundAmount)) {
                foreach ($allFundAmount as $row) {
                    $grand_total['project_count']     += $row->project_count;
                    $grand_total['financial_amount']  += $row->total_financial_amount;
                    $grand_total['la_amount']         += $row->total_la_progress_amount;
                    $grand_total['sanctioned_amount'] += $row->total_sanctioned_amount;
                    $grand_total['demand_amount']     += $row->total_demand_amount;
                    $grand_total['process_amount']    += $row->total_process_amount;
                    $grand_total['pending_amount']    += $row->total_pending_amount;
                    $grand_total['uc_amount']         += $row->total_uc_amount;
                    $grand_total['uc_count']          += $row->total_uc_count;
                }
            }
            $grandTotalSanctioned = $grand_total['sanctioned_amount'];
            $grandTotalProcess = $grand_total['process_amount'];
            $grandTotalDisbursed = $grand_total['financial_amount'];


            ?>
         <div class="atr-card-wrapper border-blue">
             <h2 class="atr-card-title"><i class="fas fa-flag"></i>राशि</h2>
             <div class="atr-card-toolbar cm-column-three" onclick="basicDetailsPopup('fundingAgencyAmount')">
                 <div class="atr-inner-wrapper">
                     <span class="atr-wrapper-no text-success-hover"><?= $grandTotalSanctioned ? convertToReadableFormatData($grandTotalSanctioned) : 0; ?></span>
                     <h3 class="atr-subtitle text-success">स्वीकृत</h3>
                 </div>
                 <div class="atr-inner-wrapper">
                     <span class="atr-wrapper-no text-pending-hover"><?= $grandTotalProcess ? convertToReadableFormatData($grandTotalProcess) : 0; ?></span>
                     <h3 class="atr-subtitle text-orange">वितरित</h3>
                 </div>
                 <div class="atr-inner-wrapper">
                     <span class="atr-wrapper-no text-pending-hover"><?= $grandTotalDisbursed ? convertToReadableFormatData($grandTotalDisbursed) : 0; ?></span>
                     <h3 class="atr-subtitle text-orange">वित्तीय प्रगति</h3>
                 </div>
             </div>
         </div>

     </div>
 </div>
 <div class="cm-dashboard-map new-cm-dashboard-media">
     <div class="row">
         <!-- DPR Completed -->
         <div class="col-xl-12 col-lg-12 col-sm-12 col-12 mb-2">
             <div class="summary-card cm-summary-card card-height-auto">
                 <h3 class="summary-title">
                     <i class="fas fa-drafting-compass"></i> परियोजना स्थलों की तस्वीरें<div class="btn-toolbar btn__view__more">
                         <a href="<?= base_url('MediaDashboard') ?>" class="btn btn-info" target="_blank"> <span class="btn-text">Media Dashboard</span> <i class="fas fa-arrow-right"></i></a>
                         <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="photoAndVideo" data-target="#viewAllModal"><span class="btn-text">View All</span> <i class="fa-solid fa-eye"></i></button>
                     </div>
                 </h3>

                 <div class="sub-card-devider d-block">
                     <div class="slick-media-slider photos-slider" id="mediaSliderCard">
                         <?php
                            foreach ($ProjectPhotoAndVideoData as $ProjectPhotoAndVideoDataValue) {
                                $cardClass = ($ProjectPhotoAndVideoDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                                if (!empty($ProjectPhotoAndVideoDataValue->photo_name)) {
                                    $fileName = $ProjectPhotoAndVideoDataValue->photo_name;
                                    $onlyName  = pathinfo($fileName, PATHINFO_FILENAME);
                                    $fileUrl = base_url('/uploads/location_document/' . $fileName);
                                } else {
                                    $fileName = '';
                                    $fileUrl = '#';
                                }

                                $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                $videoExtensions = ['mp4', 'mov', 'avi', 'mkv', 'webm'];
                                $isVideo = in_array($ext, $videoExtensions);
                                if (!$isVideo) {
                                    $fileUrl = base_url('/uploads/location_document/' . $onlyName . '.webp');
                                }
                            ?>
                             <div class="cm-slider-item">
                                 <div class="slic-item-card" title="<?= $ProjectPhotoAndVideoDataValue->project_title; ?>">
                                     <?php if ($isVideo) { ?>
                                         <div class="image-box">
                                             <video class="video-thumb viewPhotosBtn"
                                                 data-projectid="<?= $ProjectPhotoAndVideoDataValue->project_id; ?>" preload="metadata" muted playsinline>
                                                 <source src="<?= $fileUrl ?>#t=0.1" type="video/mp4">
                                                 Your browser does not support HTML video.
                                             </video>
                                         </div>
                                     <?php } else { ?>
                                         <div class="image-box">
                                             <img class="viewPhotosBtn" data-projectid="<?= $ProjectPhotoAndVideoDataValue->project_id; ?>" src="<?= $fileUrl ?>" alt="Project Image" />
                                             <!-- <img class="viewPhotosBtn" src="https://simhasthpmis.in/uploads/location_document/6a71c34eecffcb4b3046a34e224e6669.webp" alt="Project Image" /> -->
                                         </div>
                                     <?php } ?>

                                     <div class="project-name-view">
                                         <h2 class="poject-text-name"><?= $ProjectPhotoAndVideoDataValue->project_title; ?></h2>
                                     </div>
                                 </div>
                             </div>
                         <?php } ?>
                     </div>
                 </div>
             </div>
         </div>


         <!-- KML Sanction -->
         <!-- <div class="col-xl-6 col-lg-6 col-sm-12 col-12 mb-2">

             <div class="summary-card cm-summary-card card-height-auto">
                 <h3 class="summary-title">
                     <i class="fas fa-tools"></i> KML
                     <div class="btn-toolbar btn__view__more">
                         <a href="<?= base_url('Map') ?>" class="btn btn-info" target="_blank"> View More<i class="fas fa-arrow-right"></i></a>
                     </div>
                 </h3>

                 <div class="sub-card-devider kml-view">
                     <div id="googleMap"></div>
                     <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d48389.78314118045!2d-74.006138!3d40.710059!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a22a3bda30d%3A0xb89d1fe6bc499443!2sDowntown%20Conference%20Center!5e0!3m2!1sen!2sus!4v1676961268712!5m2!1sen!2sus" frameborder="0" style="border:0; width: 100%;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                 </div>
             </div>
         </div> -->


     </div>
 </div>
 <div class="row">
     <!-- DPR Completed -->
     <div class="col-xl-3 col-lg-3 col-sm-6 col-12 mb-2">
         <div class="summary-card cm-summary-card" onclick="basicDetailsPopup('dpr_completed')">
             <h3 class="summary-title">
                 <i class="fas fa-drafting-compass"></i> डीपीआर (पूर्ण) की स्थिति
             </h3>
             <ul class="sub-card-devider">
                 <li><a href="javascript:void(0);">
                         <span class="sub-card-label">परियोजनाएँ</span>
                         <span class="sub-card-label-vl"><?= isset($basicDetails['dpr_completed']) ? $basicDetails['dpr_completed'] : 0; ?></span></a>
                 </li>
                 <li><a href="javascript:void(0);">
                         <span class="sub-card-label">राशि (in Cr.)</span>
                         <span class="sub-card-label-vl"><?= isset($basicDetails['dpr_amount']) ? convertToReadableFormatData($basicDetails['dpr_amount']) : 0; ?> </span></a>
                 </li>
             </ul>
         </div>
     </div>


     <!-- Technical Sanction -->
     <div class="col-xl-3 col-lg-3 col-sm-6 col-12 mb-2">
         <div class="summary-card cm-summary-card" onclick="basicDetailsPopup('technical_sanction_completed')">
             <h3 class="summary-title">
                 <i class="fas fa-tools"></i> तकनीकी स्वीकृति (पूर्ण) की स्थिति
             </h3>

             <ul class="sub-card-devider">

                 <li><a href="javascript:void(0);">
                         <span class="sub-card-label">परियोजनाएँ</span>
                         <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['technical_sanction_completed_cnt']) ? $techAdministrativeApproval['technical_sanction_completed_cnt'] : 0; ?></span></a>
                 </li>

                 <li><a href="javascript:void(0);">
                         <span class="sub-card-label">राशि (in Cr.)</span>
                         <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['technical_sanction_completed_amt']) ? convertToReadableFormatData($techAdministrativeApproval['technical_sanction_completed_amt']) : 0; ?></span></a>
                 </li>

             </ul>
         </div>
     </div>


     <!-- Administrative Approval -->
     <div class="col-xl-3 col-lg-3 col-sm-6 col-12 mb-2">
         <div class="summary-card cm-summary-card" onclick="basicDetailsPopup('administrative_sanction_completed')">
             <h3 class="summary-title">
                 <i class="fas fa-check-circle"></i> प्रशासनिक अनुमोदन (पूर्ण) की स्थिति
             </h3>

             <ul class="sub-card-devider">

                 <li><a href="javascript:void(0);">
                         <span class="sub-card-label">परियोजनाएँ</span>
                         <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['administrative_sanction_completed_cnt']) ? $techAdministrativeApproval['administrative_sanction_completed_cnt'] : 0; ?></span></a>
                 </li>

                 <li><a href="javascript:void(0);">
                         <span class="sub-card-label">राशि (in Cr.)</span>
                         <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['administrative_sanction_completed_amt']) ? convertToReadableFormatData($techAdministrativeApproval['administrative_sanction_completed_amt']) : 0; ?></span></a>
                 </li>

             </ul>
         </div>
     </div>


     <!-- Tender Status -->
     <div class="col-xl-3 col-lg-3 col-sm-6 col-12 mb-2">
         <div class="summary-card cm-summary-card tender-card">
             <h3 class="summary-title">
                 <i class="fas fa-check-circle"></i>निविदा की स्थिति
             </h3>
             <ul class="sub-card-devider">

                 <li><a href="javascript:void(0);" onclick="basicDetailsPopup('total_tender_successful_in_progress')">
                         <span class="sub-card-label">निविदा जारी</span>
                         <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_tender_ongoing'])) ? $tenderDetail['tender_status_tender_ongoing'] : 0 ?></span></a>
                 </li>

                 <li><a href="javascript:void(0);" onclick="basicDetailsPopup('total_tender_successful_yes')">
                         <span class="sub-card-label">निविदा सफल रही</span>
                         <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_tender_successful'])) ? $tenderDetail['tender_status_tender_successful'] : 0 ?></span></a>
                 </li>

                 <li><a href="javascript:void(0);" onclick="basicDetailsPopup('work_order_issued_yes')">
                         <span class="sub-card-label">कार्य आदेश जारी</span>
                         <span class="sub-card-label-vl"><?= isset($workProcess['work_order_issued_yes']) ? $workProcess['work_order_issued_yes'] : 0; ?></span></a>
                 </li>

             </ul>

         </div>
     </div>

 </div>
 <div class="tender-progress-tab mb-2">
     <div class="cs-dashboard-tab-warapper new-cm-dashboard-tab">
         <!-- Tabs -->
         <div class="cs-tabs-navbar">
             <ul class="nav nav-tabs" id="projectProgressMyTab" role="tablist">
                 <li class="nav-item">
                     <button class="nav-link active"
                         id="physicalProgress-tab"
                         data-toggle="tab"
                         data-target="#physicalProgress"
                         type="button"
                         role="tab">
                         भौतिक प्रगति की स्थिति (परियोजनाओं की संख्या)
                     </button>
                 </li>

                 <li class="nav-item">
                     <button class="nav-link"
                         id="physicalProgressdelay-tab"
                         data-toggle="tab"
                         data-target="#physicalProgressdelay"
                         type="button"
                         role="tab">
                         भौतिक प्रगति में देरी (परियोजनाओं की संख्या)
                     </button>
                 </li>
             </ul>
         </div>

         <!-- Tab Content -->
         <div class="tab-content p-2">
             <!-- Tab 1 -->
             <div class="tab-pane fade show active" id="physicalProgress">
                 <div class="tender__status__card mb-1">
                     <!-- <div class="toggle-switch-bt-container  mb-2 d-none">
                                            <div class="toggle-switch-bt-btn active" data-value="department">Department</div>
                                            <div class="toggle-switch-bt-btn" data-value="agency">Agency</div>
                                            <div class="toggle-switch-bt-slider"></div>
                                        </div> -->
                     <div class="progress-graph-bar atr-graph-container">
                         <div id="physicalProgressBar"></div>
                     </div>

                     <div class="tender-report-data  mt-3" id="onClickViewMoreToShow">
                         <div class="table-responsive table-grid-view reports__table__list">
                             <table class="table table-bordered" id="physicalProgressTable">
                                 <thead class="dark-header">
                                     <tr>
                                         <th class="align-middle">S.No</th>
                                         <th class="align-middle">Executing Agency Name</th>
                                         <th class="text-center align-middle">100%</th>
                                         <th class="text-center align-middle">Above 75%</th>
                                         <th class="text-center align-middle">51-75%</th>
                                         <th class="text-center align-middle">26-50%</th>
                                         <th class="text-center align-middle">11-25%</th>
                                         <th class="text-center align-middle">1-10%</th>
                                         <th class="text-center align-middle">No Progress <br> (Contractor Onboarded) </th>
                                     </tr>
                                 </thead>
                                 <tbody id="ajaxDataTableRecord">
                                     <?php if (!empty($projectProgressListData) && count($projectProgressListData) > 0) {
                                            foreach ($projectProgressListData as $key => $project) {
                                        ?>
                                             <tr>
                                                 <td><?= $key + 1 ?></td>

                                                 <td>
                                                     <?php
                                                        if ($site_lang == 'hindi' && !empty($project['department_name_hi'])) {
                                                            echo $project['department_name_hi'];
                                                        } else {
                                                            echo $project['department_name'];
                                                        }
                                                        ?>
                                                 </td>

                                                 <td class="text-center work-progress__step__completed text-white" <?= ($project['progress_100'] > 0) ? 'style="cursor: pointer;"' : '' ?>data-agency-id="<?= $project['agency_id']; ?>" data-department-id="<?= $project['project_department_id']; ?>" data-whichpopup="completed" onclick="ajaxDeptClick(this)"> <?= ($project['progress_100'] > 0) ? $project['progress_100'] : '' ?></td>

                                                 <td class="text-center work-progress__step__5 text-white" <?= ($project['progress_above_75'] > 0) ? 'style="cursor: pointer;"' : '' ?> data-agency-id="<?= $project['agency_id']; ?>" data-department-id="<?= $project['project_department_id']; ?>" data-whichpopup="started_76_99" onclick="ajaxDeptClick(this)"> <?= ($project['progress_above_75'] > 0) ? $project['progress_above_75'] : '' ?></td>

                                                 <td class="text-center work-progress__step__4 text-white" <?= ($project['progress_51_75'] > 0) ? 'style="cursor: pointer;"' : '' ?> data-agency-id="<?= $project['agency_id']; ?>" data-department-id="<?= $project['project_department_id']; ?>" data-whichpopup="started_51_75" onclick="ajaxDeptClick(this)"> <?= ($project['progress_51_75'] > 0) ? $project['progress_51_75'] : '' ?></td>

                                                 <td class="text-center work-progress__step__3" <?= ($project['progress_26_50'] > 0) ? 'style="cursor: pointer;"' : '' ?> data-agency-id="<?= $project['agency_id']; ?>" data-department-id="<?= $project['project_department_id']; ?>" data-whichpopup="started_26_50" onclick="ajaxDeptClick(this)"> <?= ($project['progress_26_50'] > 0) ? $project['progress_26_50'] : '' ?></td>

                                                 <td class="text-center work-progress__step__2" <?= ($project['progress_11_25'] > 0) ? 'style="cursor: pointer;"' : '' ?> data-agency-id="<?= $project['agency_id']; ?>" data-department-id="<?= $project['project_department_id']; ?>" data-whichpopup="started_11_25" onclick="ajaxDeptClick(this)"><?= ($project['progress_11_25'] > 0) ? $project['progress_11_25'] : '' ?></td>

                                                 <td class="text-center work-progress__step__1" <?= ($project['progress_1_10'] > 0) ? 'style="cursor: pointer;"' : '' ?> data-agency-id="<?= $project['agency_id']; ?>" data-department-id="<?= $project['project_department_id']; ?>" data-whichpopup="started_1_10" onclick="ajaxDeptClick(this)"> <?= ($project['progress_1_10'] > 0) ? $project['progress_1_10'] : '' ?></td>

                                                 <td class="text-center work-not-started" <?= ($project['no_progress'] > 0) ? 'style="cursor: pointer;"' : '' ?> data-agency-id="<?= $project['agency_id']; ?>" data-department-id="<?= $project['project_department_id']; ?>" data-whichpopup="not_started" onclick="ajaxDeptClick(this)"><?= ($project['no_progress'] > 0) ? $project['no_progress'] : '' ?></td>




                                             </tr>
                                     <?php  }
                                        } ?>
                                 </tbody>
                             </table>
                         </div>
                     </div>
                 </div>
             </div>

             <div class="tab-pane fade" id="physicalProgressdelay">

                 <div class="tender__status__card project-progress-delay mb-1">
                     <!-- <div class="toggle-switch-bt-container mb-2">
                                            <div class="toggle-switch-bt-btn active" data-value="department2">Department</div>
                                            <div class="toggle-switch-bt-btn" data-value="agency2">Agency</div>
                                            <div class="toggle-switch-bt-slider"></div>
                                        </div> -->
                     <div class="progress-graph-bar atr-graph-container">
                         <div id="progressDelayBar"></div>
                     </div>
                     <div class="table-responsive table-grid-view reports__table__list">
                         <table class="table table-bordered" id="physicalProgressTableDelay">
                             <thead class="dark-header">
                                 <tr>
                                     <th class=" align-middle">S.No</th>
                                     <th class=" align-middle">Executing Agency Name</th>
                                     <th class="text-center align-middle">On Track</th>
                                     <th class="text-center align-middle">1-10%</th>
                                     <th class="text-center align-middle">11-25%</th>
                                     <th class="text-center align-middle">26-50%</th>
                                     <th class="text-center align-middle">51-75%</th>
                                     <th class="text-center align-middle">76-100 %</th>
                                 </tr>
                             </thead>
                             <tbody id="ajaxDataTableRecord">
                                 <?php if (!empty($projectdelayaProgressData) && count($projectdelayaProgressData) > 0) {
                                        foreach ($projectdelayaProgressData as $key => $project) {
                                    ?>
                                         <tr>
                                             <td><?= $key + 1 ?></td>
                                             <td><?= $project['department_name'] ?></td>
                                             <td class="text-center work-not-started" <?= ($project['no_difference'] > 0) ? 'style="cursor: pointer;"' : '' ?>
                                                 data-agency-id="<?= $project['agency_id']; ?>" data-department-id="<?= $project['project_department_id']; ?>" data-whichpopup="no_difference" onclick="ajaxDeptClick(this)"> <?= ($project['no_difference'] > 0) ? $project['no_difference'] : '' ?></td>

                                             <td class="text-center work-progress__step__1" <?= ($project['diff_1_10'] > 0) ? 'style="cursor: pointer;"' : '' ?> data-agency-id="<?= $project['agency_id']; ?>" data-department-id="<?= $project['project_department_id']; ?>" data-whichpopup="diff_1_10" onclick="ajaxDeptClick(this)"> <?= ($project['diff_1_10'] > 0) ? $project['diff_1_10'] : '' ?></td>

                                             <td class="text-center work-progress__step__2" <?= ($project['diff_11_25'] > 0) ? 'style="cursor: pointer;"' : '' ?> data-agency-id="<?= $project['agency_id']; ?>" data-department-id="<?= $project['project_department_id']; ?>" data-whichpopup="diff_11_25" onclick="ajaxDeptClick(this)"><?= ($project['diff_11_25'] > 0) ? $project['diff_11_25'] : '' ?></td>

                                             <td class="text-center work-progress__step__3" <?= ($project['diff_26_50'] > 0) ? 'style="cursor: pointer;"' : '' ?> data-agency-id="<?= $project['agency_id']; ?>" data-department-id="<?= $project['project_department_id']; ?>" data-whichpopup="diff_26_50" onclick="ajaxDeptClick(this)"> <?= ($project['diff_26_50'] > 0) ? $project['diff_26_50'] : '' ?></td>

                                             <td class="text-center work-progress__step__4 text-white" <?= ($project['diff_51_75'] > 0) ? 'style="cursor: pointer;"' : '' ?> data-agency-id="<?= $project['agency_id']; ?>" data-department-id="<?= $project['project_department_id']; ?>" data-whichpopup="diff_51_75" onclick="ajaxDeptClick(this)"> <?= ($project['diff_51_75'] > 0) ? $project['diff_51_75'] : '' ?></td>

                                             <td class="text-center work-progress__step__5 text-white" <?= ($project['diff_76_100'] > 0) ? 'style="cursor: pointer;"' : '' ?> data-agency-id="<?= $project['agency_id']; ?>" data-department-id="<?= $project['project_department_id']; ?>" data-whichpopup="diff_76_100" onclick="ajaxDeptClick(this)"> <?= ($project['diff_76_100'] > 0) ? $project['diff_76_100'] : '' ?></td>
                                         </tr>
                                 <?php  }
                                    } ?>
                             </tbody>
                         </table>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </div>

 <div class="row">
     <div class="col-lg-12 mb-2">
         <div class="chart-card">
             <h3 class="chart-title">वित्तीय प्रगति</h3>
             <div id="financialProgressChart"></div>
         </div>
     </div>
     <div class="col-lg-12 mb-2">
         <div class="chart-card d-sm-nonedsddsd">
             <h3 class="chart-title">क्रियान्वयन एजेंसी वार वित्तीय प्रगति</h3>
             <div class="filter-group">
                 <label>Search By:</label>
                 <select id="graphdeptFilter" class="form-select">
                     <option value="By_department">Department Wise</option>
                     <option value="By_agency">Agency Wise</option>
                 </select>
             </div>
             <div id="agencyFinancialChart"></div>
         </div>
     </div>
 </div>
 </div>


 <!-- <div class="chart-grid">
 
 </div> -->

 <?php
    // Data Calculation (Purana logic)
    $sanctionedCr = round($grandTotalSanctioned / 10000000);
    $processCr    = round($grandTotalProcess / 10000000);
    $disbursedCr  = round($grandTotalDisbursed / 10000000);
    $agencies = [];
    $sanctionedData = [];
    $processData = [];
    $disbursedData = [];
    //print_r($allFundAmount);
    foreach ($allFundAmount as $row) {
        if ($row->total_sanctioned_amount > 0) {
            $deptName = $row->department_name;
            if (empty($deptName) || is_null($deptName)) {
                $agencies[] = "No Agency Mapped";
            } else {
                $agencies[] = $deptName;
            }
            $sanctionedData[] = round($row->total_sanctioned_amount / 10000000, 2);
            $processData[] = round($row->total_process_amount / 10000000, 2);
            $disbursedData[] = round($row->total_financial_amount / 10000000, 2);
        }
    }
    ?>

 <input type="hidden" id="json_financial_main" value='<?= json_encode([$sanctionedCr, $processCr, $disbursedCr]); ?>'>
 <input type="hidden" id="json_agencies" value='<?= json_encode($agencies); ?>'>
 <input type="hidden" id="json_sanctioned" value='<?= json_encode($sanctionedData); ?>'>
 <input type="hidden" id="json_process" value='<?= json_encode($processData); ?>'>
 <input type="hidden" id="json_disbursed" value='<?= json_encode($disbursedData); ?>'>

 <script>
     $(document).ready(function() {
         physicalProgressData(JSON.parse('<?= $projectProgresspercentWise ?>'));

         delayphysicalProgressData(JSON.parse('<?= $projectdelayaProgresspercent ?>'));

         var mainFinData = JSON.parse($('#json_financial_main').val());
         var agencies = JSON.parse($('#json_agencies').val());
         var sanc = JSON.parse($('#json_sanctioned').val());
         var proc = JSON.parse($('#json_process').val());
         var disb = JSON.parse($('#json_disbursed').val());

         // 2. Functions call karein
         renderFinancialProgressChart(mainFinData);
         renderAgencyFinancialChart(agencies, sanc, proc, disb);

         $('#physicalProgressTable, #physicalProgressTableDelay').DataTable({
             pageLength: 10,
             lengthMenu: [10, 25, 50, 100],
             ordering: true,
             searching: true,
             paging: true,
             info: true,
             responsive: true,
             autoWidth: false,
             columnDefs: [{
                     width: "30px",
                     targets: 0
                 },
                 {
                     width: "400px",
                     targets: 1
                 },
                 {
                     width: "90px",
                     targets: "_all"
                 }
             ],
         });
     });
     document.querySelectorAll(".toggle-switch-bt-container").forEach(container => {
         const buttons = container.querySelectorAll(".toggle-switch-bt-btn");
         const slider = container.querySelector(".toggle-switch-bt-slider");
         buttons.forEach((btn, index) => {
             btn.addEventListener("click", () => {
                 buttons.forEach(b => b.classList.remove("active"));
                 btn.classList.add("active");
                 if (index === 1) {
                     slider.style.left = "49%";
                 } else {
                     slider.style.left = "4px";
                 }
             });
         });
     });

     function physicalProgressData(graphData = []) {
         var keyArray = Object.keys(graphData);
         var valueArray = Object.values(graphData).map(value => parseInt(value));
         keyArray.reverse();
         valueArray.reverse();
         var options = {
             series: [{
                 name: "Projects",
                 data: valueArray
             }],
             chart: {
                 type: 'bar',
                 height: 320,
                 toolbar: {
                     show: false
                 }
             },
             plotOptions: {
                 bar: {
                     distributed: true,
                     columnWidth: '70%',
                     borderRadius: 6
                 }
             },
             colors: [
                 '#006d2c', // 100
                 '#238b45', // 76-99
                 '#41ab5d', // 51-75
                 '#74c476', // 26-50
                 '#a1d99b', // 11-25
                 '#c7e9c0', // 1-10
                 '#ff6b6b' // NO Progress
             ],
             dataLabels: {
                 enabled: true,
                 style: {
                     fontSize: '18px',
                     fontWeight: 'bold',
                     colors: ['#fff', '#fff', '#000', '#000', '#000', '#000', '#fff', ]
                 },
                 formatter: function(val) {
                     return val;
                 },
                 distributed: true,
                 offsetY: -5
             },
             xaxis: {
                 categories: [
                     '100%',
                     '76-99%',
                     '51-75%',
                     '26-50%',
                     '11-25%',
                     '1-10%',
                     'NO Progress'
                 ]
             },
             yaxis: {
                 title: {
                     text: "Projects"
                 }
             },
             fill: {
                 type: 'solid'
             },
             dataLabels: {
                 enabled: true,
                 style: {
                     fontSize: '18px',
                     fontWeight: 'bold',
                     colors: ['#fff', '#fff', '#fff', '#000', '#000', '#000', '#000']
                 },
                 formatter: function(val) {
                     return val;
                 }
             },
             theme: {
                 monochrome: {
                     enabled: false
                 }
             }
         };
         var chart = new ApexCharts(
             document.querySelector("#physicalProgressBar"),
             options
         );
         chart.render();
     }
 </script>
 <script>
     function delayphysicalProgressData(graphData = []) {
         var keyArray1 = Object.keys(graphData);
         var valueArray1 = Object.values(graphData).map(value => parseInt(value));
         var options = {
             series: [{
                 name: "Projects",
                 data: valueArray1
             }],
             chart: {
                 type: 'bar',
                 height: 320,
                 toolbar: {
                     show: false
                 }
             },
             plotOptions: {
                 bar: {
                     distributed: true,
                     columnWidth: '70%',
                     borderRadius: 6
                 }
             },
             colors: [
                 '#a8c6a8', // On Track
                 '#d9c7c7', // 1-10
                 '#e6a9a9', // 11-25
                 '#f08a8a', // 26-50
                 '#f86464', // 51-75
                 '#d92c2c' // 76-100
             ],
             dataLabels: {
                 enabled: true,
                 style: {
                     fontSize: '18px',
                     fontWeight: 'bold',
                     colors: ['#000', '#000', '#000', '#000', '#fff', '#fff']
                 }
             },
             xaxis: {
                 categories: [
                     'On Track',
                     '1-10%',
                     '11-25%',
                     '26-50%',
                     '51-75%',
                     '76-100%'
                 ],
                 labels: {
                     style: {
                         fontSize: '14px'
                     }
                 }
             },
             yaxis: {
                 title: {
                     text: "Projects"
                 }
             },
             grid: {
                 borderColor: '#eee'
             }
         };
         var chart = new ApexCharts(
             document.querySelector("#progressDelayBar"),
             options
         );
         chart.render();
     };



     // 1. Financial Progress Chart Function
     function renderFinancialProgressChart(dataArr) {
         if (!document.querySelector("#financialProgressChart")) return;
         $('#financialProgressChart').html(''); // Purana chart clear karein

         var options1 = {
             series: [{
                 data: dataArr
             }],
             chart: {
                 type: 'bar',
                 height: 320
             },
             plotOptions: {
                 bar: {
                     horizontal: true,
                     distributed: true,
                     barHeight: '55%'
                 }
             },
             colors: ['#E4B12F', '#D68BC2', '#56BFC2'],
             dataLabels: {
                 enabled: true,
                 textAnchor: 'start',
                 offsetX: 35, // Move label outside bar
                 style: {
                     fontSize: '16px',
                     fontWeight: 600,
                     colors: ['#000'] // Black color
                 },
                 formatter: (val) => "₹ " + val.toLocaleString('en-IN') + " Cr"
             }, 
              grid: {
        padding: {
            right: 120
        }
    },
             responsive: [{
                 breakpoint: 768,
                 options: {
                     dataLabels: {
                         enabled: true,
                         offsetX: 20,
                         align: 'right',
                         style: {
                             colors: ['#111']
                         },
                         formatter: (val) => "₹ " + val.toLocaleString('en-IN') + " Cr"
                     }
                 }
             }],
             xaxis: {
                 categories: ['स्वीकृत मद', 'वितरित राशि', 'वित्तीय प्रगति']
             },
             legend: {
                 show: false
             }
         };
         new ApexCharts(document.querySelector("#financialProgressChart"), options1).render();
     }

     // 2. Agency Financial Chart Function
     function renderAgencyFinancialChart(agencies, sanctioned, process, disbursed) {
         if (!document.querySelector("#agencyFinancialChart")) return;
         $('#agencyFinancialChart').html(''); // Container clear karein

         // --- STEP 1: Data ko Sort Karein (High to Low based on Sanctioned Amount) ---
         let list = [];
         for (let j = 0; j < agencies.length; j++) {
             list.push({
                 'agency': agencies[j],
                 'sanc': sanctioned[j],
                 'proc': process[j],
                 'disb': disbursed[j]
             });
         }

         // Sanctioned amount ke basis par sort (Descending order)
         list.sort(function(a, b) {
             return b.sanc - a.sanc;
         });

         // Sorted arrays wapas nikalein
         let sortedAgencies = list.map(item => item.agency);
         let sortedSanc = list.map(item => item.sanc);
         let sortedProc = list.map(item => item.proc);
         let sortedDisb = list.map(item => item.disb);

         // Dynamic width based on agencies count
         let dynamicWidth = Math.max(sortedAgencies.length * 180, 1200);


         var options2 = {
             series: [{
                     name: 'कुल लागत',
                     data: sortedSanc
                 },
                 {
                     name: 'प्रक्रियाधीन',
                     data: sortedProc
                 },
                 {
                     name: 'वितरित',
                     data: sortedDisb
                 }
             ],
             chart: {
                 type: 'bar',
                 height: 520,
                 width: dynamicWidth,
                 toolbar: {
                     show: true
                 },
                 animations: {
                     enabled: true,
                     easing: 'easeinout',
                     speed: 800
                 }
             },
             plotOptions: {
                 bar: {
                     columnWidth: '65%', // More gap between bars
                     borderRadius: 4,
                     endingShape: 'rounded',
                     dataLabels: {
                         position: 'top'
                     }
                 }
             },
             dataLabels: {
                 enabled: true,
                 formatter: function(val) {
                     return val > 0 ? val.toFixed(1) : '';
                 },
                 offsetY: -18,
                 offsetX: 5,
                 style: {
                     fontSize: '12px',
                     fontWeight: 600,
                     colors: ['#333']
                 }
             },
             colors: ['#1E88E5', '#F9A825', '#43A047'],
             xaxis: {
                 categories: sortedAgencies,
                 labels: {
                     rotate: -25,
                     hideOverlappingLabels: true,
                     trim: true,
                     maxHeight: 120,
                     style: {
                         fontSize: '10px',
                         fontWeight: 400
                     }
                 }
             },
             yaxis: {
                 title: {
                     text: 'Amount (in Crores)',
                     style: {
                         fontSize: '13px'
                     }
                 }
             },
             tooltip: {
                 theme: 'light',
                 shared: true,
                 intersect: false,
                 y: {
                     formatter: (val) => "₹ " + val.toLocaleString('en-IN') + " Cr"
                 }
             },
             legend: {
                 position: 'top',
                 horizontalAlign: 'center',
                 fontSize: '13px',
                 markers: {
                     radius: 12
                 }
             },
             grid: {
                 borderColor: '#f0f0f0',
                 strokeDashArray: 3,
                 padding: {
                     top: 40, // Add top spacing
                     right: 10,
                     bottom: 0,
                     left: 10
                 }
             }
         };
         var chart2 = new ApexCharts(document.querySelector("#agencyFinancialChart"), options2);
         chart2.render();
     }


     $(document).ready(function() {
         // Dropdown change event
         $('#graphdeptFilter').on('change', function() {
             updateChartData();
         });
     });

     function updateChartData() {
         // Loader dikhane ke liye (Optional)
         $('#agencyFinancialChart').html('<div class="text-center p-5">Loading Chart...</div>');
         var graphdeptFilter = $("#graphdeptFilter option:selected").val();
         var project_id = $("#project_id option:selected").val();
         var department_id = $('#department_id').val();
         var is_critical = $('#is_critical').val();
         var start_date = $('#start_date').val();
         var end_date = $('#end_date').val();
         var project_category = $('#project_category_id').val();
         var project_districts_id = $('#project_districts_id').val();
         var national_priority = $('#national_priority').val();
         var infrastructure_type = $('#infrastructure_type').val();
         var monitoring_time = $('#monitoring_time').val();
         var project_priority = $('#project_priority').val();
         var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
         var committee_approval = $('#committee_approval').val();
         var mantri_approval = $('#mantri_approval').val();

         var budget_type = $('#budget_type').val();
         var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
         var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();
         var dpr_status = $('#dpr_status').val();
         var technical_sanction = $('#technical_sanction').val();
         var administrative_sanction = $('#administrative_sanction').val();
         var tender_published = $('#tender_published').val();
         var technical_evaluation = $('#technical_evaluation').val();
         var financial_evaluation = $('#financial_evaluation').val();
         var financial_sanction = $('#financial_sanction').val();
         var loi_issued = $('#loi_issued').val();
         var agreement_signed = $('#agreement_signed').val();
         var work_order_issued = $('#work_order_issued').val();
         var project_plan = $('#project_plan').val();
         var cost_range = $('#cost_range').val();
         var call_by = 'ajax';


         $.ajax({
             url: '<?= base_url("CMdashboardAjax/loadDemandProcessUCData") ?>', // Path sahi karein
             type: 'POST',
             data: {
                 department_id: department_id,
                 project_id: project_id,
                 is_critical: is_critical,
                 start_date: start_date,
                 end_date: end_date,
                 project_category: project_category,
                 project_districts_id: project_districts_id,
                 national_priority: national_priority,
                 infrastructure_type: infrastructure_type,
                 monitoring_time: monitoring_time,
                 committee_approval: committee_approval,
                 mantri_approval: mantri_approval,
                 project_priority: project_priority,
                 budget_type: budget_type,
                 sfc_efc_psc_type: sfc_efc_psc_type,
                 sfc_efc_psc_approvals: sfc_efc_psc_approvals,
                 dpr_status: dpr_status,
                 technical_sanction: technical_sanction,
                 administrative_sanction: administrative_sanction,
                 tender_published: tender_published,
                 technical_evaluation: technical_evaluation,
                 financial_evaluation: financial_evaluation,
                 financial_sanction: financial_sanction,
                 loi_issued: loi_issued,
                 agreement_signed: agreement_signed,
                 work_order_issued: work_order_issued,
                 project_plan: project_plan,
                 cost_range: cost_range,
                 switchValue: switchValue,
                 graphdeptFilter: graphdeptFilter,
                 call_by: call_by

             },
             dataType: 'json',
             success: function(response) {
                 // console.log(response)
                 if (response.agencies.length > 0) {
                     renderAgencyFinancialChart(
                         response.agencies,
                         response.sanc,
                         response.proc,
                         response.disb
                     );
                 } else {
                     $('#agencyFinancialChart').html('<div class="alert alert-info">No data available for this selection.</div>');
                 }
             },
             error: function() {
                 alert('Error fetching chart data');
             }
         });
     }
 </script>


 <style>
     #agencyFinancialChart {
         overflow-x: auto;
         overflow-y: hidden;
         min-width: 100%;
     }
 </style>