<?php
// print_r($countData['AllSummary']);
$totalUploaded = 0;
$totalPending = 0;
$totalProjects = 0;

if (!empty($countData['AllSummary'])) {
  foreach ($countData['AllSummary'] as $row) {
    $totalUploaded += $row->uploaded;
    $totalPending += $row->pending;
    $totalProjects += $row->total_projects;
  }
}
?>

<div class="doc-card-v">
  <!-- <h2 style="margin-bottom:16px;">Document Summary</h2> -->

  <div class="cards">
    <div class="card">
      <div class="icon">📄</div>
      <div class="title">Total Documents</div>
      <div class="count"><?= $totalProjects; ?></div>
    </div>
    <div class="card">
      <div class="icon">✅</div>
      <div class="title">Document Uploaded</div>
      <div class="count"><?= $totalUploaded; ?></div>
    </div>
    <div class="card">
      <div class="icon">⏳</div>
      <div class="title">Document Pending</div>
      <div class="count"><?= $totalPending; ?></div>
    </div>
    <div class="card">
      <div class="icon">📷</div>
      <div class="title">Photos & Videos</div>
      <div class="count"><?= count($countData['ProjectPhotoAndVideoData']); ?></div>
    </div>
    <!-- <div class="card">
        <div class="icon">🎥</div>
        <div class="title">Videos</div>
        <div class="count">3</div>
      </div> -->
    <div class="card">
      <div class="icon">🗺️</div>
      <div class="title">KML</div>
      <div class="count"><?= count($countData['ProjectKMLData']); ?></div>
    </div>
  </div>
</div>

<div id="summaryChart"></div>

<div class="dms-tab-container cs-tabs-navbar cs-dashboard-tab-warapper">
  <!-- Tabs -->
  <ul class="nav nav-tabs" id="myTab" role="tablist">
    <li class="nav-item">
      <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab">
        <i class="fas fa-file-alt"></i> Documents
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab">
        <i class="fa-solid fa-photo-film"></i> Photos & Videos
      </a>
    </li>
  </ul>

  <!-- Tab panels -->
  <div class="tab-content p-2" id="myTabContent">
    <div class="tab-pane fade show active mt-0" id="home" role="tabpanel">
      <!-- <div class="tab-panel-header">
                <h2 class="tab-title">Documents</h2>
              </div> -->
      <div class="tab-panel-content">
        <!--=========================== Project Approvals  ===========================================-->
        <div class="document-file-card bg-light-sky mb-2">
          <div class="header-title-tab">
            <h2><i class="fa-solid fa-file-import"></i>Project Approvals <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>
          </div>
          <div class="header-document-card card-hide">
            <h3 class="subheading-project-title">
              <span>
                <i class="fa-solid fa-layer-group"></i> <?= $this->lang->line('simhasth_committee_approval') ?>
                <i class="fa-solid fa-chevron-up toggle-icon"></i>
              </span>
            </h3>

            <div class="card-container">
              <?php foreach ($divisnalData as $divisnalValue) {
                $cardClass = ($divisnalValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
              ?>
                <div class="custom-card <?= $cardClass ?>">
                  <?php if (!empty($divisnalValue->document_link) && $divisnalValue->document_link !== '#'): ?>
                    <div class="card-top">
                      <a href="<?= base_url($divisnalValue->document_link) ?>" target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-download"></i></span>
                      </a>
                    </div>
                  <?php endif; ?>
                  <div class="card-bottom">
                    <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $divisnalValue->project_title; ?></span></div>
                    <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $divisnalValue->agency_name; ?></span></div>
                    <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $divisnalValue->created_by ?? '--'; ?></span></div>
                    <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= !empty($divisnalValue->created_on) ? date("d-m-Y h:i:s A", strtotime($divisnalValue->created_on)) : '--'; ?></span></div>
                  </div>
                </div>
              <?php } ?>

              <div class="full-div btn-toolbar justify-content-end">
                <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="DivisionalCommitteeApproval" data-target="#viewAllModal">
                  <i class="fa-solid fa-eye"></i> View All
                </button>
              </div>
            </div>
          </div>

          <div class="header-document-card card-hide">
            <h3 class="subheading-project-title">
              <span> <i class="fa-solid fa-layer-group"></i> <?= $this->lang->line('cs_committee_approval') ?><i class="fa-solid fa-chevron-up toggle-icon"></i></span>
            </h3>
            <div class="card-container">
              <?php foreach ($csCommitteeData as $csCommitteeDataValue) {
                $cardClass = ($csCommitteeDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
              ?>
                <div class="custom-card  <?= $cardClass ?>">
                  <?php if (!empty($csCommitteeDataValue->document_link) && $csCommitteeDataValue->document_link !== '#'): ?>
                    <div class="card-top">
                      <a href="<?= base_url($csCommitteeDataValue->document_link) ?>" target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-download"></i></span>
                      </a>
                    </div>
                  <?php endif; ?>

                  <div class="card-bottom">
                    <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $csCommitteeDataValue->project_title; ?></span></div>
                    <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $csCommitteeDataValue->agency_name; ?></span></div>
                    <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $csCommitteeDataValue->created_by ?? '--'; ?></span></div>
                    <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= !empty($csCommitteeDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($csCommitteeDataValue->created_on)) : '--'; ?></span></div>
                  </div>
                </div>
              <?php } ?>

              <div class="full-div btn-toolbar justify-content-end">
                <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="CSCommitteeApproval" data-target="#viewAllModal">
                  <i class="fa-solid fa-eye"></i> View All
                </button>
              </div>
            </div>
          </div>

          <div class="header-document-card card-hide">
            <h3 class="subheading-project-title">
              <span> <i class="fa-solid fa-layer-group"></i><?= $this->lang->line('mantri_parishad_approval') ?> <i class="fa-solid fa-chevron-up toggle-icon"></i></span>
            </h3>
            <div class="card-container">
              <?php foreach ($mantriData as $mantriDataValue) {
                $cardClass = ($mantriDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
              ?>
                <div class="custom-card  <?= $cardClass ?>">
                  <?php if (!empty($mantriDataValue->document_link) && $mantriDataValue->document_link !== '#'): ?>
                    <div class="card-top">
                      <a href="<?= base_url($mantriDataValue->document_link) ?>" target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-download"></i></span>
                      </a>
                    </div>
                  <?php endif; ?>
                  <div class="card-bottom">
                    <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $mantriDataValue->project_title; ?></span></div>
                    <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $mantriDataValue->agency_name; ?></span></div>
                    <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $mantriDataValue->created_by ?? '--'; ?></span></div>
                    <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= !empty($mantriDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($mantriDataValue->created_on)) : '--'; ?></span></div>
                  </div>
                </div>
              <?php } ?>

              <div class="full-div btn-toolbar justify-content-end">
                <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="MantriParishadApproval" data-target="#viewAllModal">
                  <i class="fa-solid fa-eye"></i> View All
                </button>
              </div>
            </div>
          </div>

          <div class="header-document-card card-hide">
            <h3 class="subheading-project-title">
              <span> <i class="fa-solid fa-layer-group"></i><?= $this->lang->line('sfc_efc_psc_approvals') ?> <i class="fa-solid fa-chevron-up toggle-icon"></i></span>
            </h3>
            <div class="card-container">
              <?php foreach ($sfcData as $sfcDataValue) {
                $cardClass = ($sfcDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
              ?>
                <div class="custom-card  <?= $cardClass ?>">

                  <?php if (!empty($sfcDataValue->document_link) && $sfcDataValue->document_link !== '#'): ?>
                    <div class="card-top">
                      <a href="<?= base_url($sfcDataValue->document_link) ?>" target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-download"></i></span>
                      </a>
                    </div>
                  <?php endif; ?>

                  <div class="card-bottom">
                    <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $sfcDataValue->project_title; ?></span></div>
                    <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $sfcDataValue->agency_name; ?></span></div>
                    <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $sfcDataValue->created_by ?? '--'; ?></span></div>
                    <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= !empty($sfcDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($sfcDataValue->created_on)) : '--'; ?></span></div>
                  </div>
                </div>
              <?php } ?>

              <div class="full-div btn-toolbar justify-content-end">
                <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="sfdData" data-target="#viewAllModal">
                  <i class="fa-solid fa-eye"></i> View All
                </button>
              </div>
            </div>
          </div>
        </div>

        <!--=========================== Detailed Project Report  ===========================================-->
        <div class="document-file-card bg-light-sky mb-2">
          <div class="header-title-tab">
            <h2><i class="fa-solid fa-file-import"></i>Detailed Project Report <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>
          </div>
          <div class="header-document-card card-hide">
            <h3 class="subheading-project-title">
              <span>
                <i class="fa-solid fa-layer-group"></i> DPR Status
                <i class="fa-solid fa-chevron-up toggle-icon"></i>
              </span>
            </h3>
            <div class="card-container">
              <?php foreach ($dprData as $dprDataValue) {
                $cardClass = ($dprDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
              ?>
                <div class="custom-card  <?= $cardClass ?>">

                  <?php if (!empty($dprDataValue->document_link) && $dprDataValue->document_link !== '#'): ?>
                    <div class="card-top">
                      <a href="<?= base_url($dprDataValue->document_link) ?>" target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-download"></i></span>
                      </a>
                    </div>
                  <?php endif; ?>

                  <div class="card-bottom">
                    <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $dprDataValue->project_title; ?></span></div>
                    <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $dprDataValue->agency_name; ?></span></div>
                    <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $dprDataValue->created_by ?? '--'; ?></span></div>
                    <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= !empty($dprDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($dprDataValue->created_on)) : '--'; ?></span></div>
                  </div>
                </div>
              <?php } ?>

              <div class="full-div btn-toolbar justify-content-end">
                <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="dprData" data-target="#viewAllModal">
                  <i class="fa-solid fa-eye"></i> View All
                </button>
              </div>
            </div>
          </div>
        </div>


        <!--=========================== Tender Process ===========================================-->
        <div class="document-file-card bg-light-sky mb-2">
          <div class="header-title-tab">
            <h2><i class="fa-solid fa-file-import"></i>Tender Process <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>
          </div>
          <div class="header-document-card card-hide">
            <h3 class="subheading-project-title">
              <span>
                <i class="fa-solid fa-layer-group"></i> Tender Published
                <i class="fa-solid fa-chevron-up toggle-icon"></i>
              </span>
            </h3>
            <div class="card-container">
              <?php foreach ($TenderPublishedData as $TenderPublishedDataValue) {
                $cardClass = ($TenderPublishedDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
              ?>
                <div class="custom-card  <?= $cardClass ?>">
                  <?php if (!empty($TenderPublishedDataValue->document_link) && $TenderPublishedDataValue->document_link !== '#'): ?>
                    <div class="card-top">
                      <a href="<?= base_url($TenderPublishedDataValue->document_link) ?>" target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-download"></i></span>
                      </a>
                    </div>
                  <?php endif; ?>
                  <div class="card-bottom">
                    <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $TenderPublishedDataValue->project_title; ?></span></div>
                    <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $TenderPublishedDataValue->agency_name; ?></span></div>
                    <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $TenderPublishedDataValue->created_by ?? '--'; ?></span></div>
                    <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= !empty($TenderPublishedDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($TenderPublishedDataValue->created_on)) : '--'; ?></span></div>
                  </div>
                </div>
              <?php } ?>

              <div class="full-div btn-toolbar justify-content-end">
                <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="TenderPublished" data-target="#viewAllModal">
                  <i class="fa-solid fa-eye"></i> View All
                </button>
              </div>
            </div>
          </div>

          <div class="header-document-card card-hide">
            <h3 class="subheading-project-title">
              <span> <i class="fa-solid fa-layer-group"></i> Financial Sanction<i class="fa-solid fa-chevron-up toggle-icon"></i></span>
            </h3>
            <div class="card-container">
              <?php foreach ($FinancialSanctionData as $FinancialSanctionDataValue) {
                $cardClass = ($FinancialSanctionDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
              ?>
                <div class="custom-card  <?= $cardClass ?>">
                  <?php if (!empty($FinancialSanctionDataValue->document_link) && $FinancialSanctionDataValue->document_link !== '#'): ?>
                    <div class="card-top">
                      <a href="<?= base_url($FinancialSanctionDataValue->document_link) ?>" target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-download"></i></span>
                      </a>
                    </div>
                  <?php endif; ?>

                  <div class="card-bottom">
                    <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $FinancialSanctionDataValue->project_title; ?></span></div>
                    <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $FinancialSanctionDataValue->agency_name; ?></span></div>
                    <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $FinancialSanctionDataValue->created_by ?? '--'; ?></span></div>
                    <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= !empty($FinancialSanctionDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($FinancialSanctionDataValue->created_on)) : '--'; ?></span></div>
                  </div>
                </div>
              <?php } ?>

              <div class="full-div btn-toolbar justify-content-end">
                <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="FinancialSanction" data-target="#viewAllModal">
                  <i class="fa-solid fa-eye"></i> View All
                </button>
              </div>
            </div>
          </div>
        </div>

        <!--=========================== Contractor Onboarding ===========================================-->
        <div class="document-file-card bg-light-sky mb-2">
          <div class="header-title-tab">
            <h2><i class="fa-solid fa-file-import"></i>Contractor Onboarding <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>
          </div>
          <div class="header-document-card card-hide">
            <h3 class="subheading-project-title">
              <span>
                <i class="fa-solid fa-layer-group"></i>LOI Issued
                <i class="fa-solid fa-chevron-up toggle-icon"></i>
              </span>
            </h3>
            <div class="card-container">
              <?php foreach ($LOIIssuedData as $LOIIssuedDataValue) {
                $cardClass = ($LOIIssuedDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
              ?>
                <div class="custom-card  <?= $cardClass ?>">
                  <?php if (!empty($LOIIssuedDataValue->document_link) && $LOIIssuedDataValue->document_link !== '#'): ?>
                    <div class="card-top">
                      <a href="<?= base_url($LOIIssuedDataValue->document_link) ?>" target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-download"></i></span>
                      </a>
                    </div>
                  <?php endif; ?>

                  <div class="card-bottom">
                    <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $LOIIssuedDataValue->project_title; ?></span></div>
                    <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $LOIIssuedDataValue->agency_name; ?></span></div>
                    <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $LOIIssuedDataValue->created_by ?? '--'; ?></span></div>
                    <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= !empty($LOIIssuedDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($LOIIssuedDataValue->created_on)) : '--'; ?></span></div>
                  </div>
                </div>
              <?php } ?>

              <div class="full-div btn-toolbar justify-content-end">
                <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="LOIIssued" data-target="#viewAllModal">
                  <i class="fa-solid fa-eye"></i> View All
                </button>
              </div>
            </div>
          </div>

          <div class="header-document-card card-hide">
            <h3 class="subheading-project-title">
              <span> <i class="fa-solid fa-layer-group"></i>Agreement Signed<i class="fa-solid fa-chevron-up toggle-icon"></i></span>
            </h3>
            <div class="card-container">
              <?php foreach ($AgreementSignedData as $AgreementSignedDataValue) {
                $cardClass = ($AgreementSignedDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
              ?>
                <div class="custom-card  <?= $cardClass ?>">
                  <?php if (!empty($AgreementSignedDataValue->document_link) && $AgreementSignedDataValue->document_link !== '#'): ?>
                    <div class="card-top">
                      <a href="<?= base_url($AgreementSignedDataValue->document_link) ?>" target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-download"></i></span>
                      </a>
                    </div>
                  <?php endif; ?>

                  <div class="card-bottom">
                    <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $AgreementSignedDataValue->project_title; ?></span></div>
                    <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $AgreementSignedDataValue->agency_name; ?></span></div>
                    <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $AgreementSignedDataValue->created_by ?? '--'; ?></span></div>
                    <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= !empty($AgreementSignedDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($AgreementSignedDataValue->created_on)) : '--'; ?></span></div>
                  </div>
                </div>
              <?php } ?>

              <div class="full-div btn-toolbar justify-content-end">
                <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="AgreementSigned" data-target="#viewAllModal">
                  <i class="fa-solid fa-eye"></i> View All
                </button>
              </div>
            </div>
          </div>

          <div class="header-document-card card-hide">
            <h3 class="subheading-project-title">
              <span> <i class="fa-solid fa-layer-group"></i>Work Order Issued<i class="fa-solid fa-chevron-up toggle-icon"></i></span>
            </h3>
            <div class="card-container">
              <?php foreach ($WorkOrderIssuedData as $WorkOrderIssuedDataValue) {
                $cardClass = ($WorkOrderIssuedDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
              ?>
                <div class="custom-card  <?= $cardClass ?>">
                  <?php if (!empty($WorkOrderIssuedDataValue->document_link) && $WorkOrderIssuedDataValue->document_link !== '#'): ?>
                    <div class="card-top">
                      <a href="<?= base_url($WorkOrderIssuedDataValue->document_link) ?>" target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-download"></i></span>
                      </a>
                    </div>
                  <?php endif; ?>

                  <div class="card-bottom">
                    <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $WorkOrderIssuedDataValue->project_title; ?></span></div>
                    <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $WorkOrderIssuedDataValue->agency_name; ?></span></div>
                    <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $WorkOrderIssuedDataValue->created_by ?? '--'; ?></span></div>
                    <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= !empty($WorkOrderIssuedDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($WorkOrderIssuedDataValue->created_on)) : '--'; ?></span></div>
                  </div>
                </div>
              <?php } ?>

              <div class="full-div btn-toolbar justify-content-end">
                <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="WorkOrderIssued" data-target="#viewAllModal">
                  <i class="fa-solid fa-eye"></i> View All
                </button>
              </div>
            </div>
          </div>
        </div>

        <!--=========================== Design & Drawing ===========================================-->
        <div class="document-file-card bg-light-sky mb-2">
          <div class="header-title-tab">
            <h2><i class="fa-solid fa-file-import"></i>Design & Drawing <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>
          </div>
          <div class="header-document-card card-hide">
            <h3 class="subheading-project-title">
              <span>
                <i class="fa-solid fa-layer-group"></i> Design & Drawing
                <i class="fa-solid fa-chevron-up toggle-icon"></i>
              </span>
            </h3>
            <div class="card-container">
              <?php
              foreach ($ProjectDesignDrawingData as $ProjectDesignDrawingDataValue) {
                $cardClass = ($ProjectDesignDrawingDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
              ?>
                <div class="custom-card  <?= $cardClass ?>">
                  <?php if (!empty($ProjectDesignDrawingDataValue->design_drawing_document) && $ProjectDesignDrawingDataValue->design_drawing_document !== '#'): ?>
                  <div class="card-top">
                      <a href="<?= base_url('uploads/location_document/' . $ProjectDesignDrawingDataValue->design_drawing_document) ?>" target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-download"></i></span>
                      </a>
                  </div>
                   <?php endif; ?>
                  <div class="card-bottom">
                    <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $ProjectDesignDrawingDataValue->project_title; ?></span></div>
                    <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $ProjectDesignDrawingDataValue->agency_name; ?></span></div>
                    <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $ProjectDesignDrawingDataValue->created_by ?? '--'; ?></span></div>
                    <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= !empty($ProjectDesignDrawingDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($ProjectDesignDrawingDataValue->created_on)) : '--'; ?></span></div>
                  </div>
                </div>
              <?php } ?>

              <div class="full-div btn-toolbar justify-content-end">
                <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="DesignDrawing" data-target="#viewAllModal">
                  <i class="fa-solid fa-eye"></i> View All
                </button>
              </div>
            </div>
          </div>
        </div>

        <!--=========================== Mislenious Project Documents (Other Documents) ==========================================-->
        <div class="document-file-card bg-light-sky mb-2">
          <div class="header-title-tab">
            <h2><i class="fa-solid fa-file-import"></i>Mislenious Project Documents (Other Documents) <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>
          </div>
          <div class="header-document-card card-hide">
            <h3 class="subheading-project-title">
              <span>
                <i class="fa-solid fa-layer-group"></i> Othet Document
                <i class="fa-solid fa-chevron-up toggle-icon"></i>
              </span>
            </h3>
            <div class="card-container">
              <?php
              foreach ($ProjectOtherDocumentsData as $ProjectOtherDocumentsDataValue) {
                $cardClass = ($ProjectOtherDocumentsDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
              ?>
                <div class="custom-card  <?= $cardClass ?>">
                <?php if (!empty($ProjectOtherDocumentsDataValue->document_name) && $ProjectOtherDocumentsDataValue->document_name !== '#'): ?>
                  <div class="card-top">
                      <a href="<?= base_url('uploads/location_document/' . $ProjectOtherDocumentsDataValue->document_name) ?>" target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-download"></i></span>
                      </a>
                  </div>
                  <?php endif; ?>

                  <div class="card-bottom">
                    <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $ProjectOtherDocumentsDataValue->project_title; ?></span></div>
                    <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $ProjectOtherDocumentsDataValue->agency_name; ?></span></div>
                    <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $ProjectOtherDocumentsDataValue->created_by ?? '--'; ?></span></div>
                    <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= !empty($ProjectOtherDocumentsDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($ProjectOtherDocumentsDataValue->created_on)) : '--'; ?></span></div>
                  </div>
                </div>
              <?php } ?>

              <div class="full-div btn-toolbar justify-content-end">
                <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="OtherDocument" data-target="#viewAllModal">
                  <i class="fa-solid fa-eye"></i> View All
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- ./tab-1 -->

    <div class="tab-pane fade mt-0" id="profile" role="tabpanel">
      <div class="tab-panel-content">
        <div class="document-file-card photos-card-container bg-light-sky mb-2">
          <div class="header-title-tab">
            <h2><i class="fa-solid fa-photo-film"></i>Photos & Videos <span class="toggle-accordian-btn stretched-link" id="photosAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>
          </div>
          <div class="card-container44434 card-hide p-2 pt-0">
            <div class="photos-slider">
              <?php
              foreach ($ProjectPhotoAndVideoData as $ProjectPhotoAndVideoDataValue) {
                $cardClass = ($ProjectPhotoAndVideoDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';

                if (!empty($ProjectPhotoAndVideoDataValue->photo_name)) {
                  $fileName = $ProjectPhotoAndVideoDataValue->photo_name;
                  $fileUrl = base_url('/uploads/location_document/' . $fileName);
                } else {
                  $fileName = '';
                  $fileUrl = '#';
                }
                $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $videoExtensions = ['mp4', 'mov', 'avi', 'mkv', 'webm'];
                $isVideo = in_array($ext, $videoExtensions);
              ?>
                <div class="custom-card <?= $cardClass ?>">
                  <div class="card-top">
                    <div class="media <?= $isVideo ? 'videos' : '' ?>">
                      <?php if ($isVideo): ?>
                        <video class="video-thumb" preload="metadata" muted playsinline>
                          <source src="<?= $fileUrl ?>#t=0.1" type="video/mp4">
                          Your browser does not support HTML video.
                        </video>
                        <span class="play-icon"><i class="fa-solid fa-circle-play"></i></span>
                      <?php else: ?>
                        <img src="<?= $fileUrl ?>" alt="Document Preview">
                      <?php endif; ?>
                    </div>
                  </div>

                  <div class="card-bottom">
                    <div class="field">
                      <span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span>
                      <span class="value"><?= $ProjectPhotoAndVideoDataValue->project_title; ?></span>
                    </div>
                    <div class="field">
                      <span class="label-icon" title="Agency"><i class="fas fa-building"></i></span>
                      <span class="value"><?= $ProjectPhotoAndVideoDataValue->agency_name ?? 'N/A'; ?></span>
                    </div>
                    <div class="field">
                      <span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span>
                      <span class="value"><?= $ProjectPhotoAndVideoDataValue->created_by ?? 'N/A'; ?></span>
                    </div>
                    <div class="field">
                      <span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span>
                      <span class="value"><?= !empty($ProjectPhotoAndVideoDataValue->photo_created_on) ? date("d-m-Y h:i:s A", strtotime($ProjectPhotoAndVideoDataValue->photo_created_on)) : 'N/A'; ?></span>
                    </div>
                    <div class="view-all-icon">
                      <button type="button"
                        class="btn btn-sm btn-info viewPhotosBtn"
                        data-projectid="<?= $ProjectPhotoAndVideoDataValue->project_id; ?>"
                        data-toggle='modal' data-title_label='Project Photo & Video' data-target='#dynamicModal'>
                        <i class="fa-solid fa-eye"></i> View All
                      </button>
                    </div>
                  </div>
                </div>
              <?php } ?>
            </div>

            <div class="full-div btn-toolbar justify-content-end mt-2">
              <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="photoAndVideo" data-target="#viewAllModal">
                <i class="fa-solid fa-eye"></i> View All Project List
              </button>
            </div>
          </div>
        </div>

        <!-- KML Section Start Here -->
        <div class="document-file-card kml-map-card bg-light-sky">
          <div class="header-title-tab">
            <h2><i class="fa-solid fa-earth-americas"></i>KML <span class="toggle-accordian-btn stretched-link" id="kmlAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>
          </div>

          <div class="slider-card-view card-hide p-2">
            <div class="document-slider ">
              <?php
              foreach ($ProjectKMLData as $ProjectKMLDataValue) {
                $cardClass = ($ProjectKMLDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
              ?>
                <div class="custom-card">                    
                  <?php if (!empty($ProjectKMLDataValue->location_data) && $ProjectKMLDataValue->location_data !== '#'): ?>
                  <div class="card-top">
                      <a href="<?= base_url('uploads/location_document/' . $ProjectKMLDataValue->location_data) ?>" target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-download"></i></span>
                      </a>
                  </div>                    
                  <?php endif; ?>

                  <div class="card-bottom">
                    <div class="field">
                      <span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span>
                      <span class="value"><?= $ProjectKMLDataValue->project_title; ?></span>
                    </div>
                    <div class="field">
                      <span class="label-icon" title="Agency"><i class="fas fa-building"></i></span>
                      <span class="value"><?= $ProjectKMLDataValue->agency_name ?? 'N/A'; ?></span>
                    </div>
                    <div class="field">
                      <span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span>
                      <span class="value"><?= $ProjectKMLDataValue->created_by ?? 'N/A'; ?></span>
                    </div>
                    <div class="field">
                      <span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span>
                      <span class="value"><?= !empty($ProjectKMLDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($ProjectKMLDataValue->created_on)) : 'N/A'; ?></span>
                    </div>
                  </div>
                </div>
              <?php } ?>
            </div>
            <div class="full-div btn-toolbar justify-content-end mt-2">
              <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="KML" data-target="#viewAllModal">
                <i class="fa-solid fa-eye"></i> View All
              </button>
            </div>
          </div>
        </div>

      </div>
    </div>
    <!-- ./tab-2 -->
  </div>
</div>