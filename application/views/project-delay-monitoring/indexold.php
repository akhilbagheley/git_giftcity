<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Document Management System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- DataTables CSS -->
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/glightbox.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/slick.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/slick-theme.css'); ?>" rel="stylesheet" />
  <?php $this->load->view('common/dashhead'); ?>
</head>

<body>
  <?php $this->load->view('common/dashheader'); ?>
  <main>
    <div class="page-header-view py-2 mb-0">
      <div class="container-fluid">
        <div class="page-top-title page-header m-0">
          <h2>Document Management System</h2>
        </div>
      </div>
    </div>

    <div class="main-body-content py-3">
      <div class="container-fluid">
        <div class="searchbar-area d-none">
          <div class="row">
            <div class="col-lg-4 col-sm-4 col-12">
              <div class="form-group">
                <label for="department" class="form-label">Department</label>
                <select class="form-control" id="department_id" name="department_id">
                  <?php if (!empty($department_list)) {
                    foreach ($department_list as $dptVal) { ?>
                      <option value="<?php echo $dptVal->agency_id; ?>">
                        <?php echo $dptVal->agency_name; ?></option>
                  <?php }
                  } ?>
                </select>
              </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-4 col-sm-4 col-12">
              <div class="form-group">
                <label for="agency" class="form-label">Project</label>
                <select class="form-control" name="project_id" id="project_id">
                  <option value="">--Select--</option>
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

            <!-- ./col -->
            <div class="col-lg-3 col-sm-4 col-12">
              <div class="form-group  mt-lg-4 pt-lg-2 mt-0 pt-0">
                <div class="btn-toolbar">
                  <button type="button" id="btnSearch" class="btn btn-primary">Search</button>
                  <button type="button" class="btn btn-secondary">Reset</button>
                </div>
              </div>
            </div>
            <!-- ./col -->
          </div>
          <!-- ./row -->
        </div>

        <div class="row">
          <div class="col-lg-7 col-md-12 col-sm-12 col-12">
            <div class="card-height-set custom_scrollbar">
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
                  <!-- custom-card-border-green  custom-card-border-red -->

                  <div class="card-container">

                    <!-- Dummy cards -->
                    <?php foreach ($divisnalData as $divisnalValue) {
                      $cardClass = ($divisnalValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';

                    ?>
                      <!-- Dummy cards -->
                      <div class="custom-card <?= $cardClass ?>">
                        <div class="card-top">
                          <a href="<?= !empty($divisnalValue->document_link) ? base_url($divisnalValue->document_link) : '#' ?>" target="_blank">
                            <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                          </a>
                        </div>
                        <div class="card-bottom">
                          <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $divisnalValue->project_title; ?></span></div>
                          <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $divisnalValue->agency_name; ?></span></div>
                          <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $divisnalValue->created_by ?? '--'; ?></span></div>
                          <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                              !empty($divisnalValue->created_on) ? date("d-m-Y h:i:s A", strtotime($divisnalValue->created_on)) : '--';
                                                                                                                                                              ?></span></div>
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
                        <div class="card-top">
                          <a href="<?= !empty($csCommitteeDataValue->document_link) ? base_url($csCommitteeDataValue->document_link) : '#' ?>" target="_blank">
                            <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                          </a>
                        </div>
                        <div class="card-bottom">
                          <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $csCommitteeDataValue->project_title; ?></span></div>
                          <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $csCommitteeDataValue->agency_name; ?></span></div>
                          <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $csCommitteeDataValue->created_by ?? '--'; ?></span></div>
                          <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                              !empty($csCommitteeDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($csCommitteeDataValue->created_on)) : '--';
                                                                                                                                                              ?></span></div>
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
                    <span> <i class="fa-solid fa-layer-group"></i> <?= $this->lang->line('mantri_parishad_approval') ?> <i class="fa-solid fa-chevron-up toggle-icon"></i></span>
                  </h3>
                  <div class="card-container">

                    <?php foreach ($mantriData as $mantriDataValue) {
                      $cardClass = ($mantriDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                    ?>
                      <div class="custom-card  <?= $cardClass ?>">
                        <div class="card-top">
                          <a href="<?= !empty($mantriDataValue->document_link) ? base_url($mantriDataValue->document_link) : '#' ?>" target="_blank">
                            <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                          </a>
                        </div>
                        <div class="card-bottom">
                          <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $mantriDataValue->project_title; ?></span></div>
                          <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $mantriDataValue->agency_name; ?></span></div>
                          <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $mantriDataValue->created_by ?? '--'; ?></span></div>
                          <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                              !empty($mantriDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($mantriDataValue->created_on)) : '--';
                                                                                                                                                              ?></span></div>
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
                        <div class="card-top">
                          <a href="<?= !empty($sfcDataValue->document_link) ? base_url($sfcDataValue->document_link) : '#' ?>" target="_blank">
                            <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                          </a>
                        </div>
                        <div class="card-bottom">
                          <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $sfcDataValue->project_title; ?></span></div>
                          <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $sfcDataValue->agency_name; ?></span></div>
                          <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $sfcDataValue->created_by ?? '--'; ?></span></div>
                          <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                              !empty($sfcDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($sfcDataValue->created_on)) : '--';
                                                                                                                                                              ?></span></div>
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
                        <div class="card-top">
                          <a href="<?= !empty($dprDataValue->document_link) ? base_url($dprDataValue->document_link) : '#' ?>" target="_blank">
                            <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                          </a>
                        </div>
                        <div class="card-bottom">
                          <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $dprDataValue->project_title; ?></span></div>
                          <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $dprDataValue->agency_name; ?></span></div>
                          <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $dprDataValue->created_by ?? '--'; ?></span></div>
                          <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                              !empty($dprDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($dprDataValue->created_on)) : '--';
                                                                                                                                                              ?></span></div>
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
              <!--=========================== Technical / Administrative Approval ===========================================-->
              <div class="document-file-card bg-light-sky mb-2">
                <div class="header-title-tab">
                  <h2><i class="fa-solid fa-file-import"></i>Technical / Administrative Approval <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>

                </div>
                <div class="header-document-card card-hide">
                  <h3 class="subheading-project-title">
                    <span>
                      <i class="fa-solid fa-layer-group"></i> Technical Sanction
                      <i class="fa-solid fa-chevron-up toggle-icon"></i>
                    </span>
                  </h3>
                  <div class="card-container">

                    <?php foreach ($TechnicalSanctionData as $TechnicalSanctionDataValue) {
                      $cardClass = ($TechnicalSanctionDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                    ?>
                      <div class="custom-card  <?= $cardClass ?>">
                        <div class="card-top">
                          <a href="<?= !empty($TechnicalSanctionDataValue->document_link) ? base_url($TechnicalSanctionDataValue->document_link) : '#' ?>" target="_blank">
                            <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                          </a>
                        </div>
                        <div class="card-bottom">
                          <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $TechnicalSanctionDataValue->project_title; ?></span></div>
                          <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $TechnicalSanctionDataValue->agency_name; ?></span></div>
                          <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $TechnicalSanctionDataValue->created_by ?? '--'; ?></span></div>
                          <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                              !empty($TechnicalSanctionDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($TechnicalSanctionDataValue->created_on)) : '--';
                                                                                                                                                              ?></span></div>
                        </div>
                      </div>
                    <?php } ?>

                    <div class="full-div btn-toolbar justify-content-end">
                      <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="TechnicalSanction" data-target="#viewAllModal">
                        <i class="fa-solid fa-eye"></i> View All
                      </button>
                    </div>
                  </div>
                </div>
                <div class="header-document-card card-hide">
                  <h3 class="subheading-project-title">
                    <span> <i class="fa-solid fa-layer-group"></i> Administrative Sanction<i class="fa-solid fa-chevron-up toggle-icon"></i></span>
                  </h3>
                  <div class="card-container">
                    <?php foreach ($AdministrativeSanctionData as $AdministrativeSanctionDataValue) {
                      $cardClass = ($AdministrativeSanctionDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                    ?>
                      <div class="custom-card  <?= $cardClass ?>">
                        <div class="card-top">
                          <a href="<?= !empty($AdministrativeSanctionDataValue->document_link) ? base_url($AdministrativeSanctionDataValue->document_link) : '#' ?>" target="_blank">
                            <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                          </a>
                        </div>
                        <div class="card-bottom">
                          <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $AdministrativeSanctionDataValue->project_title; ?></span></div>
                          <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $AdministrativeSanctionDataValue->agency_name; ?></span></div>
                          <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $AdministrativeSanctionDataValue->created_by ?? '--'; ?></span></div>
                          <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                              !empty($AdministrativeSanctionDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($AdministrativeSanctionDataValue->created_on)) : '--';
                                                                                                                                                              ?></span></div>
                        </div>
                      </div>
                    <?php } ?>

                    <div class="full-div btn-toolbar justify-content-end">
                      <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="AdministrativeSanction" data-target="#viewAllModal">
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
                        <div class="card-top">
                          <a href="<?= !empty($TenderPublishedDataValue->document_link) ? base_url($TenderPublishedDataValue->document_link) : '#' ?>" target="_blank">
                            <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                          </a>
                        </div>
                        <div class="card-bottom">
                          <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $TenderPublishedDataValue->project_title; ?></span></div>
                          <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $TenderPublishedDataValue->agency_name; ?></span></div>
                          <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $TenderPublishedDataValue->created_by ?? '--'; ?></span></div>
                          <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                              !empty($TenderPublishedDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($TenderPublishedDataValue->created_on)) : '--';
                                                                                                                                                              ?></span></div>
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
                        <div class="card-top">
                          <a href="<?= !empty($FinancialSanctionDataValue->document_link) ? base_url($FinancialSanctionDataValue->document_link) : '#' ?>" target="_blank">
                            <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                          </a>
                        </div>
                        <div class="card-bottom">
                          <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $FinancialSanctionDataValue->project_title; ?></span></div>
                          <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $FinancialSanctionDataValue->agency_name; ?></span></div>
                          <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $FinancialSanctionDataValue->created_by ?? '--'; ?></span></div>
                          <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                              !empty($FinancialSanctionDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($FinancialSanctionDataValue->created_on)) : '--';
                                                                                                                                                              ?></span></div>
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
                        <div class="card-top">
                          <a href="<?= !empty($LOIIssuedDataValue->document_link) ? base_url($LOIIssuedDataValue->document_link) : '#' ?>" target="_blank">
                            <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                          </a>
                        </div>
                        <div class="card-bottom">
                          <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $LOIIssuedDataValue->project_title; ?></span></div>
                          <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $LOIIssuedDataValue->agency_name; ?></span></div>
                          <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $LOIIssuedDataValue->created_by ?? '--'; ?></span></div>
                          <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                              !empty($LOIIssuedDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($LOIIssuedDataValue->created_on)) : '--';
                                                                                                                                                              ?></span></div>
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
                        <div class="card-top">
                          <a href="<?= !empty($AgreementSignedDataValue->document_link) ? base_url($AgreementSignedDataValue->document_link) : '#' ?>" target="_blank">
                            <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                          </a>
                        </div>
                        <div class="card-bottom">
                          <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $AgreementSignedDataValue->project_title; ?></span></div>
                          <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $AgreementSignedDataValue->agency_name; ?></span></div>
                          <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $AgreementSignedDataValue->created_by ?? '--'; ?></span></div>
                          <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                              !empty($AgreementSignedDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($AgreementSignedDataValue->created_on)) : '--';
                                                                                                                                                              ?></span></div>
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
                        <div class="card-top">
                          <a href="<?= !empty($WorkOrderIssuedDataValue->document_link) ? base_url($WorkOrderIssuedDataValue->document_link) : '#' ?>" target="_blank">
                            <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                          </a>
                        </div>
                        <div class="card-bottom">
                          <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $WorkOrderIssuedDataValue->project_title; ?></span></div>
                          <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $WorkOrderIssuedDataValue->agency_name; ?></span></div>
                          <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $WorkOrderIssuedDataValue->created_by ?? '--'; ?></span></div>
                          <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                              !empty($WorkOrderIssuedDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($WorkOrderIssuedDataValue->created_on)) : '--';
                                                                                                                                                              ?></span></div>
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
                        <div class="card-top">
                          <a href="<?= !empty($ProjectDesignDrawingDataValue->design_drawing_document) ? base_url('uploads/location_document/' . $ProjectDesignDrawingDataValue->design_drawing_document) : '#' ?>" target="_blank">
                            <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                          </a>
                        </div>
                        <div class="card-bottom">
                          <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $ProjectDesignDrawingDataValue->project_title; ?></span></div>
                          <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $ProjectDesignDrawingDataValue->agency_name; ?></span></div>
                          <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $ProjectDesignDrawingDataValue->created_by ?? '--'; ?></span></div>
                          <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                              !empty($ProjectDesignDrawingDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($ProjectDesignDrawingDataValue->created_on)) : '--';
                                                                                                                                                              ?></span></div>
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
                        <div class="card-top">
                          <a href="<?= !empty($ProjectOtherDocumentsDataValue->document_name) ? base_url('uploads/location_document/' . $ProjectOtherDocumentsDataValue->document_name) : '#' ?>" target="_blank">
                            <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                          </a>
                        </div>
                        <div class="card-bottom">
                          <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $ProjectOtherDocumentsDataValue->project_title; ?></span></div>
                          <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $ProjectOtherDocumentsDataValue->agency_name; ?></span></div>
                          <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $ProjectOtherDocumentsDataValue->created_by ?? '--'; ?></span></div>
                          <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?=
                                                                                                                                                              !empty($ProjectOtherDocumentsDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($ProjectOtherDocumentsDataValue->created_on)) : '--';
                                                                                                                                                              ?></span></div>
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
          <!-- ./col -->
          <div class="col-lg-5 col-md-12 col-sm-12 col-12">
            <div class="card-height-set custom_scrollbar">
              <div class="document-file-card photos-card-container bg-light-sky mb-2">
                <div class="header-title-tab">
                  <h2><i class="fa-solid fa-photo-film"></i>Photos & Videos <span class="toggle-accordian-btn stretched-link" id="photosAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>

                </div>
                <div class="card-container44434 card-hide p-2 pt-0">
                  <?php  // print_r($ProjectPhotoAndVideoData);
                  ?>
                  <div class="photos-slider">
                    <?php
                    foreach ($ProjectPhotoAndVideoData as $ProjectPhotoAndVideoDataValue) {
                      $cardClass = ($ProjectPhotoAndVideoDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';

                      if (!empty($ProjectPhotoAndVideoDataValue->photo_name)) {
                        $fileName = $ProjectPhotoAndVideoDataValue->photo_name;
                        $fileUrl = base_url('/uploads/location_document/' . $fileName);
                        // Check file extension

                      } else {
                        $fileName = '';
                        $fileUrl = '#';
                      }
                      // Check file extension
                      $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                      $videoExtensions = ['mp4', 'mov', 'avi', 'mkv', 'webm'];

                      $isVideo = in_array($ext, $videoExtensions);

                    ?>
                      <div class="custom-card <?= $cardClass ?>">
                        <!-- Card Top -->
                        <div class="card-top">
                          <div class="media <?= $isVideo ? 'videos' : '' ?>">
                            <?php if ($isVideo): ?>
                              <a href="<?= $fileUrl ?>"
                                class="glightbox"
                                data-gallery="media-gallery"
                                data-type="video"
                                data-title="<?= $ProjectPhotoAndVideoDataValue->project_title ?>">
                                <video class="video-thumb" preload="metadata" muted playsinline>
                                  <source src="<?= $fileUrl ?>#t=0.1" type="video/mp4">
                                  Your browser does not support HTML video.
                                </video>
                                <span class="play-icon"><i class="fa-solid fa-circle-play"></i></span>
                              </a>
                            <?php else: ?>
                              <a href="<?= $fileUrl ?>"
                                class="glightbox"
                                data-gallery="media-gallery"
                                data-title="<?= $ProjectPhotoAndVideoDataValue->project_title ?>">
                                <img src="<?= $fileUrl ?>" alt="Document Preview">
                              </a>
                            <?php endif; ?>
                          </div>
                        </div>

                        <!-- Card Bottom -->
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
                            <span class="value"><?= !empty($ProjectPhotoAndVideoDataValue->photo_created_on)
                                                  ? date("d-m-Y h:i:s A", strtotime($ProjectPhotoAndVideoDataValue->photo_created_on))
                                                  : 'N/A';
                                                ?></span>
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

                <!-- Slick Slider Container -->
                <div class="slider-card-view card-hide p-2">
                  <div class="document-slider ">
                    <?php
                    foreach ($ProjectKMLData as $ProjectKMLDataValue) {
                      $cardClass = ($ProjectKMLDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                    ?>

                      <div class="custom-card">
                        <div class="card-top">

                          <a href="<?= !empty($ProjectKMLDataValue->location_data) ? base_url('uploads/location_document/' . $ProjectKMLDataValue->location_data) : '#' ?>" target="_blank">
                            <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                          </a>
                        </div>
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
                            <span class="value"><?=
                                                !empty($ProjectKMLDataValue->created_on)
                                                  ? date("d-m-Y h:i:s A", strtotime($ProjectKMLDataValue->created_on))
                                                  : 'N/A';
                                                ?></span>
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
        </div>
      </div>
      <!-- ./row -->
    </div>
    </div>
  </main>

  <div class="modal simastha-modal fade" id="viewAllModal" tabindex="-1" role="dialog" aria-labelledby="viewAllModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="viewAllModalLabel">All Documents</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body modal-grid-view">
          <!-- Data will be loaded here -->
          <div id="modalDataContainer" class="text-center">
            <i class="fa fa-spinner fa-spin"></i> Loading...
          </div>
        </div>
      </div>
    </div>
  </div>


  <!-- Reusable Modal -->
  <div class="modal simastha-modal fade" id="dynamicModal" tabindex="-1" role="dialog" aria-labelledby="dynamicModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="dynamicModalLabel"></h5>
          <button type="button" class="close dynamicModalClose" aria-label="Close">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="grid-view-tbl table-responsive" id="dynamicModalContent">
            loading...
          </div>
        </div>
      </div>
    </div>
  </div>


  <?php $this->load->view('common/dashfooter'); ?>
  <!-- JAVASCRIPT -->
  <?php $this->load->view('common/dashfoot'); ?>
  <!-- DataTables JS -->
  <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
  <!-- DataTables Buttons extension -->
  <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
  <script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
  <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/slick.min.js'); ?>"></script>
  <script>
    $(document).ready(function() {

      // Photos Slider
      $('.photos-slider').slick({
        slidesToShow: 2,
        slidesToScroll: 1,
        infinite: true,
        dots: false,
        arrows: true,
        autoplay: true,
        autoplaySpeed: 2500,
        responsive: [{
            breakpoint: 992,
            settings: {
              slidesToShow: 1
            }
          },
          {
            breakpoint: 576,
            settings: {
              slidesToShow: 1
            }
          }
        ]
      });

      // Document Slider
      $('.document-slider').slick({
        slidesToShow: 2,
        slidesToScroll: 1,
        infinite: true,
        dots: false,
        arrows: true,
        autoplay: true,
        autoplaySpeed: 2500,
        responsive: [{
            breakpoint: 992,
            settings: {
              slidesToShow: 2
            }
          },
          {
            breakpoint: 576,
            settings: {
              slidesToShow: 1
            }
          }
        ]
      });

      $('.photos-slider, .document-slider').on('setPosition', function() {
        let gap = 10;
        $(this).find('.slick-slide').css({
          'margin': '0 ' + gap + 'px'
        });
        $(this).find('.slick-list').css({
          'margin': '0 -' + gap + 'px'
        });
      });

    });
  </script>
  <script>
    $(document).ready(function() {
      var dropdowns = {
        '#deptDropDown': 'Select Department',
        '#agencyDropDown': 'Select Agency',
        '#projectDropDown': 'Select Project'
      };
      $.each(dropdowns, function(selector, placeholder) {
        $(selector).multiselect({
          includeSelectAllOption: true,
          enableFiltering: true,
          buttonWidth: "100%",
          nonSelectedText: placeholder,
          onChange: function() {
            /* loadAjaxData(); */
          },
          onSelectAll: function() {
            /* loadAjaxData(); */
          },
          onDeselectAll: function() {
            /* loadAjaxData(); */
          }
        });
      });

      // Initially show card-hide
      $('.card-hide').show();
      $('#documentsAccordianBtn i.fa-caret-down, #photosAccordianBtn i.fa-caret-down, #kmlAccordianBtn i.fa-caret-down').hide();
      $('#documentsAccordianBtn, #photosAccordianBtn, #kmlAccordianBtn').click(function() {
        var container = $(this).closest('.document-file-card').find('.card-hide');
        // Toggle slide
        container.slideToggle(300);
        // Toggle icons
        $(this).find('i.fa-caret-up, i.fa-caret-down').toggle();
      });

      var lightbox = GLightbox({
        selector: '.glightbox',
        touchNavigation: true,
        loop: true,
        zoomable: true,
        autoplayVideos: true,
        plyr: {
          config: {
            ratio: '16:9',
            fullscreen: {
              enabled: true
            },
          }
        }
      });
      $(".subheading-project-title").click(function() {
        const cardHeader = $(this);
        const cardContainer = cardHeader.next(".card-container");
        const icon = cardHeader.find(".toggle-icon");
        // Slide toggle
        cardContainer.slideToggle(300);

        // Toggle active class for rotation
        cardHeader.toggleClass("active");
        // Change icon up/down
        if (cardHeader.hasClass("active")) {
          icon.removeClass("fa-chevron-up").addClass("fa-chevron-down");
        } else {
          icon.removeClass("fa-chevron-down").addClass("fa-chevron-up");
        }
      });
    });


    $(document).on('click', '.viewAllBtn', function() {
      var documentType = $(this).data('documenttype');
      var modalBody = $('#modalDataContainer');
      modalBody.html('<div class="text-center p-4"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');
      $.ajax({
        url: '<?= base_url("DMSystem/ajaxLoadDocumentviewall") ?>',
        type: 'POST',
        data: {
          document_type: documentType
        },
        dataType: 'html',
        success: function(response) {
          modalBody.html(response);
          setTimeout(() => {
            const lightbox = GLightbox({
              selector: '#modalDataContainer .glightbox'
            });
          }, 200); // small delay ensures content is rendered
        },
        error: function() {
          modalBody.html('<div class="text-danger p-3">Error loading data.</div>');
        }
      });
    });



    /*
     $(document).on('click', '.view-all-btn', function() {
      var projectId = $(this).data('project-id');

      $.ajax({
        url: '<?= base_url("DMSystem/getProjectMedia") ?>',
        type: "POST",
        data: { project_id: projectId },
        dataType: "json",
        success: function(response) {
          if (response.status === true && response.media.length > 0) {
            let galleryItems = [];

            response.media.forEach(function(item) {
              const ext = item.photo_name.split('.').pop().toLowerCase();
              const fileUrl = '<?= base_url('uploads/location_document/') ?>' + item.photo_name;
              const isVideo = ['mp4', 'mov', 'avi', 'mkv', 'webm'].includes(ext);

              // Prepare footer HTML
              const footerHtml = `
                <div class="glightbox-footer" style="font-size:13px; line-height:1.4; padding-top:8px;">
                  <strong>Title:</strong> ${item.photo_title || 'N/A'}<br>
                  <strong>Uploaded By:</strong> ${item.user_full_name || 'N/A'}<br>
                  <strong>Date:</strong> ${item.created_on ? formatDate(item.created_on) : 'N/A'}
                </div>
              `;

              galleryItems.push({
                href: fileUrl,
                type: isVideo ? 'video' : 'image',
                title: footerHtml // GLightbox shows this under the media
              });
            });

            const lightbox = GLightbox({
              elements: galleryItems,
              autoplayVideos: false,
              zoomable: false,
              touchNavigation: true,
            });
            lightbox.open();
          } else {
            alert('No media found for this project.');
          }
        },
        error: function() {
          alert('Error fetching project media.');
        }
      });

      // Helper function for formatting date
      function formatDate(dateStr) {
        const date = new Date(dateStr);
        return date.toLocaleString('en-IN', {
          day: '2-digit',
          month: 'short',
          year: 'numeric',
          hour: '2-digit',
          minute: '2-digit'
        });
      }
    });
    */



    function loadPhotosAjax(projectId, title_label) {
      $('#dynamicModal .modal-body').html('Loading...');
      $('#dynamicModal').modal('show');
      const modalContentLabel = title_label;
      $('#dynamicModalLabel').html(modalContentLabel);

      $.post('<?= base_url("ProjectListingAjax/ajaxGetProjectPhotos") ?>', {
        project_id: projectId
      }, function(response) {
        $('#dynamicModal .modal-body').html(response);

        // IMPORTANT: re-init GLightbox after injecting HTML
        initProjectLightbox();
      }, 'html').fail(function() {
        $('#dynamicModal .modal-body').html('<p class="text-danger">Error loading photos</p>');
      });
    }

    $(document).on('click', '.dynamicModalClose', function() {
      $('#dynamicModal').modal('hide');
    });

    $(document).on('click', '.viewPhotosBtn', function() {
      var id = $(this).data('projectid');
      var title_label = $(this).data('title_label');
      loadPhotosAjax(id, title_label);
    });

    function initProjectLightbox() {
      try {
        if (window.projectPhotosLightbox && typeof window.projectPhotosLightbox.destroy === 'function') {
          window.projectPhotosLightbox.destroy();
        }
      } catch (e) {
        console.warn(e);
      }
      // create new instance that will pick newly added anchors
      window.projectPhotosLightbox = GLightbox({
        selector: '.glightbox'
      });
    }
  </script>




</body>

</html>