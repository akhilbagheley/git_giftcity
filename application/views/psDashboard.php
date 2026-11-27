<!DOCTYPE html>
<html lang="en">

<head>
  <title><?= $this->lang->line('ps_dashboard_page_title') ?></title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />

  <?php $this->load->view('common/dashhead'); ?>
  <style>
    .cm-list-dt>li {
      padding: 10px;
      position: relative;
      cursor: pointer;
    }

    .form-check>label {

      color: block !important;

    }
  </style>
</head>

<body>
  <?php $this->load->view('common/dashheader'); ?>
  <man>
    <div class="page-header-view py-2 mb-3">
      <div class="container-fluid">
        <div class="page-top-title page-header m-0">
          <h2><?= $this->lang->line('ps_dashboard_title') ?></h2>
        </div>
      </div>
    </div>
    <div class="main-body-content cm-dashboard-layout bg-offset">
      <div class="container-fluid">
        <div class="cm_data_filter">
          <div class="row counter-dashboard-card form-layout form-group-label">
            <!-- First Switcher -->
            <div class="col-lg-3 col-md-4 col-sm-6 col-12  mb-3">
              <div class="switches-container switcher_btn_filter">
                <input type="radio" id="switch1" value="223" name="switchGroup1" />
                <input type="radio" id="switch2" value="" name="switchGroup1" checked />
                <input type="radio" id="switch3" value="0" name="switchGroup1" />

                <label for="switch1"><?= $this->lang->line('fund_name_local_lang') ?> <?= $this->lang->line('ps_dashboard_fund_item') ?></label>
                <label for="switch2">All</label>
                <label for="switch3"><?= $this->lang->line('ps_dashboard_other_fund') ?></label>

                <div class="switch-wrapper">
                  <div class="switch">
                    <div><?= $this->lang->line('fund_name_local_lang') ?> <?= $this->lang->line('ps_dashboard_fund_item') ?></div>
                    <div>All</div>
                    <div><?= $this->lang->line('ps_dashboard_other_fund') ?></div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Second Switcher -->
            <div class="col-lg-3 col-md-4 col-sm-6 col-12  mb-3">
              <div class="switches-container switcher_btn_filter">
                <input type="radio" id="switchY1" value="1" name="switchGroup2" />
                <input type="radio" id="switchY2" value="" name="switchGroup2" checked />
                <input type="radio" id="switchY3" value="0" name="switchGroup2" />

                <label for="switchY1"><?= $this->lang->line('ps_dashboard_priority_project') ?></label>
                <label for="switchY2">All</label>
                <label for="switchY3"><?= $this->lang->line('ps_dashboard_normal_project') ?></label>

                <div class="switch-wrapper">
                  <div class="switch">
                    <div><?= $this->lang->line('ps_dashboard_priority_project') ?></div>
                    <div>All</div>
                    <div><?= $this->lang->line('ps_dashboard_normal_project') ?></div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col  mb-2">
              <div class="form-group">
                <select name="project_districts_id[]" id="project_districts_id" class="form-control " multiple="multiple" aria-label="Default select example">
                  <!-- <option value="" selected>All Districts</option> -->
                  <?php
                  if (!empty($district_list)) {
                    foreach ($district_list as $district) { ?>
                      <option value="<?= $district->id; ?>"
                        data-id="<?= encrypt($district->id) ?>">
                        <?= $district->district_name; ?></option>
                  <?php }
                  } ?>
                </select>
              </div>
            </div>

            <div class="col  mb-2">
              <div class="form-group">
                <select name="department_id[]" id="department_id" class="form-control " multiple="multiple" aria-label="Default select example">
                  <?php if (!empty($department_list)) {
                    foreach ($department_list as $dptVal) { ?>
                      <option value="<?php echo $dptVal->agency_id; ?>">
                        <?php echo $dptVal->agency_name; ?></option>
                  <?php }
                  } ?>
                </select>
              </div>
            </div>

            </div>
          <div class="row counter-dashboard-card form-layout form-group-label">

          <div class="col  mb-2">
              <div class="multiple-selection-dropdown">
                  <select name="divisional_approval" id="divisional_approval" class="form-control">
                      <option value=""> <?= $this->lang->line('simhasth_committee_approval') ?></option>
                      <option value="1">Yes</option>
                      <option value="2">Pending</option>
                      <option value="3">Not Required</option>
                  </select>
              </div>
          </div>

          <div class="col  mb-2">
              <div class="multiple-selection-dropdown">
                  <select name="committee_approval" id="committee_approval" class="form-control">
                      <option value=""> <?= $this->lang->line('cs_committee_approval') ?></option>
                      <option value="1">Yes</option>
                      <option value="2">Pending</option>
                      <option value="3">Not Required</option>
                  </select>
              </div>
          </div>

          
          <div class="col  mb-2">
              <div class="multiple-selection-dropdown">
                  <select name="mantri_approval" id="mantri_approval" class="form-control">
                      <option value=""> <?= $this->lang->line('mantri_parishad_approval') ?></option>
                      <option value="1">Yes</option>
                      <option value="2">Pending</option>
                      <option value="3">Not Required</option>
                  </select>
              </div>
          </div>

            <!-- <div class="col  mb-2">
            <div class="form-group">
              <select name="" id="" class="form-control">
                <option value="" selected>All Executing Agencies</option>
                <option value="">Option 1</option>
                <option value="">Option 2</option>
                <option value="">Option 3</option>
              </select>
            </div>
          </div> -->

          </div>
        </div>
        <div class="cm-dashboard__inner__cards ps__dashboard__inner__view" id="psdashboardajaxview">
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
                      <span class="sub-card-label-vl"><?= $basicDetails['financial_sanction_completed'] ?><small><?=(isset($basicDetails['financial_sanction_completed_amount']) && $basicDetails['financial_sanction_completed_amount'] > 0)? convertToReadableFormatData($basicDetails['financial_sanction_completed_amount']) :0 ?></small></span>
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





        </div>




          
        </div>
      </div>
    </div>
    <!-- Basic Details Popu-->
    <div id="listingModal" class="modal fade simastha-modal" role="dialog">
      <div class="modal-dialog modal-xl">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title" id="headingpopup">Total Department</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <!-- <button onclick="exportPopupTable('PopupTableBasicDetailsTbl','BasicDetails')">Export Table</button> -->
          </div>
          <div class="modal-body">
          </div>
        </div>
      </div>
    </div>
    <!-- end Basic Details Popup-->
    <!-- Land Acquistion Details-->
    <div id="listingModal2" class="modal fade simastha-modal" role="dialog">
      <div class="modal-dialog modal-xl">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Land Acquisition Details </h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <!-- <button onclick="exportPopupTable('PopupTableLandAcquisitionTbl','LandAcquisition')">Export Table</button> -->
          </div>
          <div class="modal-body">
          </div>
        </div>
      </div>
    </div>
    <!-- end Land Acquistion Details-->

    <!-- Technical Administrative-->
    <div id="listingModal3" class="modal fade simastha-modal" role="dialog">
      <div class="modal-dialog modal-xl">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Technical Administrative Details </h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <!-- <button onclick="exportPopupTable('PopupTableTechnicalAdministrativeTbl','TechnicalAdministrative')">Export Table</button> -->
          </div>
          <div class="modal-body">
          </div>
        </div>
      </div>
    </div>
    <!-- end Land Acquistion Details-->

    <!--   work process -->
    <div id="listingModal4" class="modal fade simastha-modal" role="dialog">
      <div class="modal-dialog modal-xl">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Work Process Details </h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <!-- <button onclick="exportPopupTable('PopupTableWorkProcessTbl','WorkProcess')">Export Table</button> -->
          </div>
          <div class="modal-body">
          </div>
        </div>
      </div>
    </div>
    <!-- end work process-->

    <!-- Tener Call popup-->

    <div id="tenderModal" class="modal fade simastha-modal" role="dialog">
      <div class="modal-dialog modal-xl">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Tender Details </h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>

          </div>
          <div class="modal-body">
          </div>
        </div>
      </div>
    </div>
    <!-- end tender call popup-->

    <!-- Project Approval Popup-->
    <div id="listingModal6" class="modal fade simastha-modal" role="dialog">
      <div class="modal-dialog modal-xl">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Project Approval Details</h4>
            <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
            <!-- <button onclick="exportPopupTable('PopupTableProjectApprovalTbl','ProjectApproval')">Export Table</button> -->
          </div>
          <div class="modal-body">
          </div>
        </div>
      </div>
    </div>
    <!-- end Project Approval Popup-->

    <!--   Dpr -->
    <div id="listingModal5" class="modal fade simastha-modal" role="dialog">
      <div class="modal-dialog modal-xl">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">DPR Details </h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>
          <div class="modal-body">
          </div>
        </div>
      </div>
    </div>
    <!-- end Dpr-->

    </main>
    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>

    <!-- DataTables JS -->
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <!-- DataTables Buttons extension -->
    <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
    <!-- Chart JS -->
    <script src="<?= base_url('new_assets/chartJs/highcharts-gantt.js'); ?>"></script>
    <script src="<?= base_url('new_assets/chartJs/exporting.js'); ?>"></script>
    <script src="<?= base_url('new_assets/chartJs/accessibility.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/custom-theme.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/select2.min.js'); ?>"></script>
    <script>
      $(document).ready(function() {
        if (window.innerWidth < 991.98) {
          // Prevent label click/tap in mobile
          $(document).on('click touchstart', '.multiselect-container .form-check-label', function(e) {
            e.preventDefault(); // stop label-triggered checkbox selection
          });
        }
      });
    </script>
    <script>
      $(document).ready(function() {
        // const $sidebar = ;
        // const $toggleIcon = ;


        // Toggle sidebar


        // Submenu open
        // Hide all submenus initially
        $('.submenu').hide();



        // Optional: submenu item active highlight

        //Multiple select checkbox
        const dropdownConfigs = {
          '#department_id': '--Select--',
          '#is_critical': '--Select--',
          '#project_id': '--Select--',
          '#project_category_id': '--Select--',
          '#project_districts_id': '--Select--',
          '#national_priority': '--Select--',
          '#infrastructure_type': '--Select--',
          '#monitoring_time': '--Select--',
          '#project_priority': '--Select--'
        };

        $.each(dropdownConfigs, function(id, placeholder) {
          $(id).multiselect({
            includeSelectAllOption: true,
            enableFiltering: true,
            buttonWidth: "100%",
            nonSelectedText: placeholder
          });
        });
      });

      $(document).on('click', '.sidebar-navigation > li > a', function(e) {
        e.preventDefault();
        const $parentLi = $(this).parent('li');
        if ($parentLi.hasClass('active')) {
          $parentLi.removeClass('active').find('.submenu').slideUp();
        } else {
          $('.sidebar-navigation li.active').removeClass('active').find('.submenu').slideUp();
          $parentLi.addClass('active').find('.submenu').slideDown();
        }
      });

      $(document).on('click', '.submenu li a', function() {
        $('.submenu li').removeClass('active');
        $(this).parent('li').addClass('active');
      });

      $(document).on('click', '#toggleSidebar', function() {
        $('#sidebar').toggleClass('expanded');

        if ($('#sidebar').hasClass('expanded')) {
          $('#toggleSidebar i').removeClass('fa-chevron-left').addClass('fa-chevron-right');
        } else {
          $('#toggleSidebar i').removeClass('fa-chevron-right').addClass('fa-chevron-left');
        }

      });
    </script>

    <script>
      var markers = [];
      var zoomin = 10;
      var state_center = {
        lat: 23.1829,
        lng: 75.7682
      };
      // var baseUrl = '<//?= base_url() ?>'
      var baseUrl = 'https://simhasthpmis.in/';

      function myMap(kmlUrls = []) {
        if (kmlUrls.length == 0) {
          var mplocation = {
            location_data: 'Madhya_Pradesh.kml'
          };
          var ujjainlocation = {
            location_data: 'Ujjain2.kml'
          };
          kmlUrls.push(mplocation);
          kmlUrls.push(ujjainlocation);
        }


        const map = new google.maps.Map(document.getElementById("googleMap"), {
          zoom: parseInt(zoomin),
          center: state_center,
          mapTypeId: 'satellite',
          styles: [{
            "featureType": "road",
            "stylers": [{
              "visibility": "off"
            }]
          }]
        });

        // Add markers.ready
        if (markers.length > 0) {
          $.each(markers, function(i, v) {
            if (v.lat && v.long) {
              new google.maps.Marker({
                position: {
                  lat: parseFloat(v.lat),
                  lng: parseFloat(v.long)
                },
                map,
                title: v.name,
                icon: v.icon,
              });
            }
          });
        }

        // Add KML layers
        if (kmlUrls.length > 0) {
          kmlUrls.forEach(function(urls) {
            // var kmlurlupdate ='<//?=base_url("KmlController/serve/")''
            console.log(baseUrl + 'uploads/location_document/' + urls.location_data, ' location')
            var kmlLayer = new google.maps.KmlLayer({
              url: baseUrl + 'uploads/location_document/' + urls.location_data,
              suppressInfoWindows: true,
              preserveViewport: true,
              map: map
            });
            kmlLayer.addListener('status_changed', function() {
              const status = kmlLayer.getStatus();
              console.log('KML Status Code:', status);
            });
            // google.maps.event.addListener(kmlLayer, 'click', function (event) {
            //   console.log(urls);
            //   if (urls.project_id != null && urls.project_id !== undefined) {
            //     window.open(baseUrl + 'dashboard/dashboardreporting?project_id=' + urls.project_id, '_blank');
            //   } else {
            //     console.log('KML clicked but no project_id found');
            //   }
            // });
            google.maps.event.addListener(kmlLayer, 'click', function(event) {

              // Show tooltip using featureData.name or description
              // const content = `
              //   <div style="min-width: 200px;">
              //     <strong>${event.featureData.name || 'No name'}</strong><br>
              //     ${event.featureData.description || ''}
              //   </div>
              // `;
              // infoWindow.setContent(content);
              // infoWindow.setPosition(event.latLng);
              // infoWindow.open(map);

              if (urls.project_id != null && urls.project_id !== undefined) {
                setTimeout(() => {
                  window.open(baseUrl + 'dashboard/dashboardreporting?project_id=' + urls.project_id, '_blank');
                }, 100); // wait 2 sec before redirect to let user see tooltip
              }
            });
          });
        }
      }
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDK-6q96DCyyr5qidA5Dih_Pv_y0yucE9Y&callback=myMap" async defer></script>


    <script>
      function basicDetailsPopup(whichpopup, projectCategoryId = '') {
        loader(1);
        console.log(whichpopup, ' whichpopup')
        console.log(projectCategoryId, ' projectCategoryId')
        var department_id = $('#department_id').val();
        var is_critical = $('input[name="switchGroup2"]:checked').attr('value');
        var start_date = $('#start_date').val();
        var end_date = $('#end_date').val();
        var project_category = $('#project_category_id').val();
        var project_districts_id = $('#project_districts_id').val();
        var national_priority = $('#national_priority').val();
        var infrastructure_type = $('#infrastructure_type').val();
        var monitoring_time = $('#monitoring_time').val();
        var project_priority = $('#project_priority').val();
        var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
        var mantri_approval= $('#mantri_approval').val();
        var committee_approval= $('#committee_approval').val();
        var divisional_approval= $('#divisional_approval').val();

        let headingPopup = "";
        if (whichpopup == 'total_departments') {
          headingPopup = 'Total Department';
        } else if (whichpopup == 'total_agencies') {
          headingPopup = 'Total Executing Agency';
        } else if (whichpopup == 'total_executing_departments') {
          headingPopup = 'Total Executing Departments';
        } else if (whichpopup == 'total_projects' || whichpopup == 'total_projects_amout') {
          headingPopup = 'Total Projects';
        } else if (whichpopup == 'total_critical_projects') {
          headingPopup = 'Total Critical Projects';
        } else if (project_category != '') {
          headingPopup = whichpopup + " Category";
        } else if (whichpopup == 'dpr_completed') {
          headingPopup = 'DPR Completed';
        } else if (whichpopup == 'dpr_pending') {
          headingPopup = 'DPR Pending';
        } else if (whichpopup == 'tender_without_dpr') {
          headingPopup = 'Tender Without DPR';
        } else if (whichpopup == 'dpr_not_required') {
          headingPopup = 'DPR Not Required';
        } else if (whichpopup == 'total_projects_amout') {
          headingPopup = 'Summary of Project Cost';
        } else if (whichpopup == 'simhasth_fund_project') {
          headingPopup = 'Simhasth Funded Project';
        } else if (whichpopup == 'departments_fund_project') {
          headingPopup = 'Department Funded Project';
        } else if (whichpopup == 'fund_agency_not_updated_project') {
          headingPopup = 'Projects Where Funding Agency Not Updated';
        }


        $.ajax({
          type: "POST",
          url: "<?php echo base_url('Dashboard/basicDetailsData'); ?>",
          data: {
            department_id: department_id,
            is_critical: is_critical,
            start_date: start_date,
            end_date: end_date,
            whichpopup: whichpopup,
            project_category: project_category,
            project_districts_id: project_districts_id,
            national_priority: national_priority,
            infrastructure_type: infrastructure_type,
            monitoring_time: monitoring_time,
            project_priority: project_priority,
            switchValue: switchValue,
            mantri_approval:mantri_approval,
            committee_approval:committee_approval,
            divisional_approval:divisional_approval,
          },
          success: function(response) {
            loader(0);
            $('#listingModal .modal-body').html(response); // Insert response in modal body
            $('#headingpopup').html(headingPopup);
            $('#listingModal').modal('show'); // Show modal
            var $popupTable = $('.PopupTableBasicDetails');
            // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            //     searching: true
            // }));
            let filenameExport = "BasicDetails";
            if (whichpopup != '') {
              filenameExport = whichpopup;
            }
            $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
              searching: true,
              dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
              initComplete: function() {
                $("div.Export-Excel").html(
                  '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableBasicDetailsTbl", "' + filenameExport + '")\'>' +
                  '<i class="fa fa-file-excel"></i> Export Excel</button>'
                );
              }
            }));
          }
        });
      }

      function landAcqisitionPopup(whichpopup) {
        loader(1);
        var department_id = $('#department_id').val();
        var is_critical = $('input[name="switchGroup2"]:checked').attr('value');
        var start_date = $('#start_date').val();
        var end_date = $('#end_date').val();
        var project_category = $('#project_category_id').val();
        var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
        var mantri_approval= $('#mantri_approval').val();
        var committee_approval= $('#committee_approval').val();
        var divisional_approval= $('#divisional_approval').val();

        $.ajax({
          type: "POST",
          url: "<?php echo base_url('Dashboard/landAcquisitionDetails'); ?>",
          data: {
            department_id: department_id,
            is_critical: is_critical,
            project_category: project_category,
            start_date: start_date,
            end_date: end_date,
            switchValue: switchValue,
            mantri_approval:mantri_approval,
            committee_approval:committee_approval,
            divisional_approval:divisional_approval,
            whichpopup: whichpopup
          },
          success: function(response) {
            loader(0);
            $('#listingModal2 .modal-body').html(response); // Insert response in modal body
            $('#listingModal2').modal('show'); // Show modal
            var $popupTable = $('.PopupTableLandAcquisition');
            // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            //     searching: true
            // }));
            $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
              searching: true,
              dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
              initComplete: function() {
                $("div.Export-Excel").html(
                  '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableLandAcquisitionTbl", "LandAcquisition")\'>' +
                  '<i class="fa fa-file-excel"></i> Export Excel</button>'
                );

              }
            }));

          }
        })
      }

      function tendercallPopup(project_id) {
        loader(1);
        var department_id = $('#department_id').val();
        var is_critical = $('input[name="switchGroup2"]:checked').attr('value');
        var start_date = $('#start_date').val();
        var end_date = $('#end_date').val();
        var project_category = $('#project_category_id').val();
        var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
        var mantri_approval= $('#mantri_approval').val();
        var committee_approval= $('#committee_approval').val();
        var divisional_approval= $('#divisional_approval').val();

        $.ajax({
          type: "POST",
          url: "<?php echo base_url('Dashboard/tenderCallDetails'); ?>",
          data: {
            department_id: department_id,
            is_critical: is_critical,
            start_date: start_date,
            project_category: project_category,
            end_date: end_date,
            switchValue: switchValue,
            mantri_approval:mantri_approval,
            committee_approval:committee_approval,
            divisional_approval:divisional_approval,
            project_id: project_id
          },
          success: function(response) {
            loader(0);
            $('#tenderModal .modal-body').html(response); // Insert response in modal body
            $('#tenderModal').modal('show'); // Show modal

          }
        })
      }

      function techAdministrativeApprovalPopup(whichpopup) {
        loader(1);
        var department_id = $('#department_id').val();
        var is_critical = $('input[name="switchGroup2"]:checked').attr('value');
        var start_date = $('#start_date').val();
        var end_date = $('#end_date').val();
        var project_category = $('#project_category_id').val();
        var project_districts_id = $('#project_districts_id').val();
        var national_priority = $('#national_priority').val();
        var infrastructure_type = $('#infrastructure_type').val();
        var monitoring_time = $('#monitoring_time').val();
        var project_priority = $('#project_priority').val();
        var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
        var mantri_approval= $('#mantri_approval').val();
        var committee_approval= $('#committee_approval').val();
        var divisional_approval= $('#divisional_approval').val();

        $.ajax({
          type: "POST",
          url: "<?php echo base_url('Dashboard/techAdministrativeApproval'); ?>",
          data: {
            department_id: department_id,
            project_category: project_category,
            is_critical: is_critical,
            start_date: start_date,
            end_date: end_date,
            project_districts_id: project_districts_id,
            national_priority: national_priority,
            infrastructure_type: infrastructure_type,
            monitoring_time: monitoring_time,
            project_priority: project_priority,
            switchValue: switchValue,
            mantri_approval:mantri_approval,
            committee_approval:committee_approval,
            divisional_approval:divisional_approval,
            whichpopup: whichpopup
          },
          success: function(response) {
            loader(0);
            $('#listingModal3 .modal-body').html(response); // Insert response in modal body
            $('#listingModal3').modal('show'); // Show modal
            var $popupTable = $('.PopupTableTechnicalAdministrative');
            // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            //     searching: true
            // }));
            $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
              searching: true,
              dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
              initComplete: function() {
                $("div.Export-Excel").html(
                  '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableTechnicalAdministrativeTbl", "TechnicalAdministrative")\'>' +
                  '<i class="fa fa-file-excel"></i> Export Excel</button>'
                );

              }
            }));
          }
        })
      }

      function workProcessPopup(whichpopup) {
        loader(1);
        var department_id = $('#department_id').val();
        var is_critical = $('input[name="switchGroup2"]:checked').attr('value');
        var start_date = $('#start_date').val();
        var end_date = $('#end_date').val();
        var project_category = $('#project_category_id').val();
        var project_districts_id = $('#project_districts_id').val();
        var national_priority = $('#national_priority').val();
        var infrastructure_type = $('#infrastructure_type').val();
        var monitoring_time = $('#monitoring_time').val();
        var project_priority = $('#project_priority').val();
        var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
        var mantri_approval= $('#mantri_approval').val();
        var committee_approval= $('#committee_approval').val();
        var divisional_approval= $('#divisional_approval').val();

        $.ajax({
          type: "POST",
          url: "<?php echo base_url('Dashboard/workProcess'); ?>",
          data: {
            department_id: department_id,
            is_critical: is_critical,
            project_category: project_category,
            start_date: start_date,
            end_date: end_date,
            project_districts_id: project_districts_id,
            national_priority: national_priority,
            infrastructure_type: infrastructure_type,
            monitoring_time: monitoring_time,
            project_priority: project_priority,
            switchValue: switchValue,
            mantri_approval:mantri_approval,
            committee_approval:committee_approval,
            divisional_approval:divisional_approval,
            whichpopup: whichpopup
          },
          success: function(response) {
            loader(0);
            $('#listingModal4 .modal-body').html(response); // Insert response in modal body
            $('#listingModal4').modal('show'); // Show modal
            var $popupTable = $('.PopupTableWorkProcess');
            // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            //     searching: true
            // }));
            $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
              searching: true,
              dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
              initComplete: function() {
                $("div.Export-Excel").html(
                  '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableWorkProcessTbl", "WorkProcess")\'>' +
                  '<i class="fa fa-file-excel"></i> Export Excel</button>'
                );

              }
            }));
          }
        })
      }

      function dprpopup(whichpopup) {
        loader(1);
        var department_id = $('#department_id').val();
        var is_critical = $('input[name="switchGroup2"]:checked').attr('value');
        var start_date = $('#start_date').val();
        var end_date = $('#end_date').val();
        var project_category = $('#project_category_id').val();
        var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
        var mantri_approval= $('#mantri_approval').val();
        var committee_approval= $('#committee_approval').val();
        var divisional_approval= $('#divisional_approval').val();

        $.ajax({
          type: "POST",
          url: "<?php echo base_url('Dashboard/dprPopup'); ?>",
          data: {
            department_id: department_id,
            is_critical: is_critical,
            start_date: start_date,
            end_date: end_date,
            project_category: project_category,
            switchValue: switchValue,
            mantri_approval:mantri_approval,
            committee_approval:committee_approval,
            divisional_approval:divisional_approval,
            whichpopup: whichpopup
          },
          success: function(response) {
            loader(0);
            $('#listingModal5 .modal-body').html(response); // Insert response in modal body
            $('#listingModal5').modal('show'); // Show modal
            var $popupTable = $('.PopupTableDpr');
            $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
              searching: true,
              dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
              initComplete: function() {
                $("div.Export-Excel").html(
                  '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableDprTbl", "Dpr")\'>' +
                  '<i class="fa fa-file-excel"></i> Export Excel</button>'
                );

              }
            }));
          }
        })
      }

      function projectApprovalpopup(whichpopup) {
        loader(1);
        var department_id = $('#department_id').val();
        var is_critical = $('input[name="switchGroup2"]:checked').attr('value');
        var start_date = $('#start_date').val();
        var end_date = $('#end_date').val();
        var project_category = $('#project_category_id').val();
        var project_districts_id = $('#project_districts_id').val();
        var national_priority = $('#national_priority').val();
        var infrastructure_type = $('#infrastructure_type').val();
        var monitoring_time = $('#monitoring_time').val();
        var project_priority = $('#project_priority').val();
        var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
        var mantri_approval= $('#mantri_approval').val();
        var committee_approval= $('#committee_approval').val();
        var divisional_approval= $('#divisional_approval').val();
        let headingPopup = "";


        if (whichpopup == 'cs_committee_completed_cnt') {
          headingPopup = 'CS Committee Approval (Completed)';
        } else if (whichpopup == 'cs_committee_pending_cnt') {
          headingPopup = 'CS Committee Approval (Pending)';
        } else if (whichpopup == 'cs_committee_not_required_cnt') {
          headingPopup = 'CS Committee Approval (Not Required)';
        } else if (whichpopup == 'cs_committee_not_updated_cnt') {
          headingPopup = 'CS Committee Approval (Not Updated)';
        } else if (whichpopup == 'mantri_completed_cnt') {
          headingPopup = 'Mantri Parishad Approval (Completed)';
        } else if (whichpopup == 'mantri_pending_cnt') {
          headingPopup = 'Mantri Parishad Approval (Pending)';
        } else if (whichpopup == 'mantri_not_required_cnt') {
          headingPopup = 'Mantri Parishad Approval (Not Required)';
        } else if (whichpopup == 'mantri_not_updated_cnt') {
          headingPopup = 'Mantri Parishad Approval (Not Updated)';
        } else if (whichpopup == 'sfc_efc_psc_completed_cnt') {
          headingPopup = 'SFC/EFC/PSC Approval (Completed)';
        } else if (whichpopup == 'sfc_efc_psc_pending_cnt') {
          headingPopup = 'SFC/EFC/PSC Approval (Pending)';
        } else if (whichpopup == 'sfc_efc_psc_not_required_cnt') {
          headingPopup = 'SFC/EFC/PSC Approval (Not Required)';
        } else if (whichpopup == 'sfc_efc_psc_not_updated_cnt') {
          headingPopup = 'SFC/EFC/PSC Approval (Not Updated)';
        }

        $.ajax({
          type: "POST",
          url: "<?php echo base_url('Dashboard/projectApprovalPopup'); ?>",
          data: {
            department_id: department_id,
            is_critical: is_critical,
            start_date: start_date,
            end_date: end_date,
            project_category: project_category,
            project_districts_id: project_districts_id,
            national_priority: national_priority,
            infrastructure_type: infrastructure_type,
            monitoring_time: monitoring_time,
            project_priority: project_priority,
            switchValue: switchValue,
            mantri_approval:mantri_approval,
            committee_approval:committee_approval,
            divisional_approval:divisional_approval,
            whichpopup: whichpopup
          },
          success: function(response) {
            loader(0);
            $('#listingModal6 .modal-body').html(response); // Insert response in modal body
            $('#listingModal6').modal('show'); // Show modal
            $('#listingModal6 .modal-title').html(headingPopup);
            var $popupTable = $('.PopupTableProjectApproval');
            // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            //     searching: true
            // }));
            $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
              searching: true,
              dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
              initComplete: function() {
                $("div.Export-Excel").html(
                  '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableProjectApprovalTbl", "ProjectApproval")\'>' +
                  '<i class="fa fa-file-excel"></i> Export Excel</button>'
                );

              }
            }));
          }
        })
      }

      function departmentWiseData(datatype, agency_id) {
        loader(1);
        var department_id = $('#department_id').val();
        var is_critical = $('input[name="switchGroup2"]:checked').attr('value');
        var start_date = $('#start_date').val();
        var end_date = $('#end_date').val();
        var project_category = $('#project_category_id').val();
        var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
        var mantri_approval= $('#mantri_approval').val();
        var committee_approval= $('#committee_approval').val();
        var divisional_approval= $('#divisional_approval').val();

        $.ajax({
          type: "POST",
          url: "<?php echo base_url('Dashboard/departmentWiseDataListPopUp'); ?>",
          data: {
            datatype: datatype,
            agency_id: agency_id,
            switchValue: switchValue,
            mantri_approval:mantri_approval,
            committee_approval:committee_approval,
            divisional_approval:divisional_approval,
            is_critical: is_critical
          },
          success: function(response) {
            loader(0);
            $('#listingModal6 .modal-body').html(response); // Insert response in modal body
            $('#listingModal6').modal('show'); // Show modal
            var $popupTable = $('.PopupTableProjectApproval');
            // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            //     searching: true
            // }));
            $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
              searching: true,
              dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
              initComplete: function() {
                $("div.Export-Excel").html(
                  '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableProjectApprovalTbl", "ProjectApproval")\'>' +
                  '<i class="fa fa-file-excel"></i> Export Excel</button>'
                );
              }
            }));
          }
        })

      }

      function loader(input = 1) {
        if (!input) {
          $(".se-pre-con").fadeOut("slow");
        } else {
          $(".se-pre-con").show();
        }
      }







      function funcdingAgenciesData(whichpopup, projectCategoryId) {
        loader(1);
        var agency_id = '';
        var department_id = $('#department_id').val();
        var is_critical = $('input[name="switchGroup2"]:checked').attr('value');
        var project_districts_id = $('#project_districts_id').val();
        var start_date = $('#start_date').val();
        var end_date = $('#end_date').val();
        var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
        var project_category = $('#project_category_id').val();
        var mantri_approval= $('#mantri_approval').val();
        var committee_approval= $('#committee_approval').val();
        var divisional_approval= $('#divisional_approval').val();
        if (projectCategoryId != '') {
          agency_id = projectCategoryId;
        }

        let headingPopup = "Funding Agency Data";

        $.ajax({
          type: "POST",
          url: "<?php echo base_url('Dashboard/funcdingAgenciesData'); ?>",
          data: {
            department_id: department_id,
            is_critical: is_critical,
            start_date: start_date,
            end_date: end_date,
            whichpopup: whichpopup,
            project_districts_id: project_districts_id,
            project_category: project_category,
            switchValue: switchValue,
            mantri_approval:mantri_approval,
            committee_approval:committee_approval,
            divisional_approval:divisional_approval,
            agency_id: agency_id
          },
          success: function(response) {
            loader(0);
            $('#listingModal .modal-body').html(response); // Insert response in modal body
            $('#headingpopup').html(headingPopup);
            $('#listingModal').modal('show'); // Show modal
            var $popupTable = $('.PopupTableBasicDetails');
            // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            //     searching: true
            // }));
            let filenameExport = "BasicDetails";
            if (whichpopup != '') {
              filenameExport = whichpopup;
            }
            $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
              searching: true,
              dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
              initComplete: function() {
                $("div.Export-Excel").html(
                  '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableBasicDetailsTbl", "' + filenameExport + '")\'>' +
                  '<i class="fa fa-file-excel"></i> Export Excel</button>'
                );
              }
            }));
          }
        });
      }



      function fundingAgenciesData(whichpopup) {
        loader(1);
        var agency_id = '';
        var department_id = $('#department_id').val();
        var is_critical = $('input[name="switchGroup2"]:checked').attr('value');
        var project_districts_id = $('#project_districts_id').val();
        var start_date = $('#start_date').val();
        var end_date = $('#end_date').val();
        var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
        var project_category = $('#project_category_id').val();
        var mantri_approval= $('#mantri_approval').val();
        var committee_approval= $('#committee_approval').val();
        var divisional_approval= $('#divisional_approval').val();


        let headingPopup = "Funding Agency Data";

        $.ajax({
          type: "POST",
          url: "<?php echo base_url('PSdashboard/fundingAgenciesData'); ?>",
          data: {
            department_id: department_id,
            is_critical: is_critical,
            start_date: start_date,
            end_date: end_date,
            whichpopup: whichpopup,
            project_category: project_category,
            project_districts_id: project_districts_id,
            switchValue: switchValue,
            mantri_approval:mantri_approval,
            committee_approval:committee_approval,
            divisional_approval:divisional_approval,
            agency_id: agency_id
          },
          success: function(response) {
            loader(0);
            $('#listingModal .modal-body').html(response);
            $('#headingpopup').html(headingPopup);
            $('#listingModal').modal('show'); // Show modal
            var $popupTable = $('.PopupTableBasicDetails');

            let filenameExport = "BasicDetails";
            if (whichpopup != '') {
              filenameExport = whichpopup;
            }
            $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
              searching: true,
              dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
              initComplete: function() {
                $("div.Export-Excel").html(
                  '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableBasicDetailsTbl", "' + filenameExport + '")\'>' +
                  '<i class="fa fa-file-excel"></i> Export Excel</button>'
                );
              }
            }));
          }
        });
      }

      function tenderDetails(tenderType) {
        loader(1);
        var agency_id = '';
        var department_id = $('#department_id').val();
        var is_critical = $('input[name="switchGroup2"]:checked').attr('value');
        var start_date = $('#start_date').val();
        var end_date = $('#end_date').val();
        var project_category = $('#project_category_id').val();
        var project_districts_id = $('#project_districts_id').val();
        var national_priority = $('#national_priority').val();
        var infrastructure_type = $('#infrastructure_type').val();
        var monitoring_time = $('#monitoring_time').val();
        var project_priority = $('#project_priority').val();
        var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
        var whichpopup = tenderType;
        var mantri_approval= $('#mantri_approval').val();
        var committee_approval= $('#committee_approval').val();
        var divisional_approval= $('#divisional_approval').val();


        let headingPopup = tenderType;

        if (headingPopup == 'tender_status_total_tenders') {
          headingPopup = 'Tender Issued'
        } else if (headingPopup == 'tender_status_tender_pending') {
          headingPopup = 'Pending Tenders'
        } else {
          headingPopup = 'Tender Details'
        }

        $.ajax({
          type: "POST",
          url: "<?php echo base_url('Dashboard/tenderDetails'); ?>",
          data: {
            department_id: department_id,
            is_critical: is_critical,
            start_date: start_date,
            end_date: end_date,
            whichpopup: tenderType,
            project_category: project_category,
            project_districts_id: project_districts_id,
            national_priority: national_priority,
            infrastructure_type: infrastructure_type,
            monitoring_time: monitoring_time,
            project_priority: project_priority,
            switchValue: switchValue,
            mantri_approval:mantri_approval,
            committee_approval:committee_approval,
            divisional_approval:divisional_approval,
            tenderType: tenderType
          },
          success: function(response) {
            loader(0);
            $('#listingModal .modal-body').html(response); // Insert response in modal body
            $('#headingpopup').html(headingPopup);
            $('#listingModal').modal('show'); // Show modal
            var $popupTable = $('.PopupTableBasicDetails');
            // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            //     searching: true
            // }));
            let filenameExport = "BasicDetails";
            if (whichpopup != '') {
              filenameExport = whichpopup;
            }
            $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
              searching: true,
              dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
              initComplete: function() {
                $("div.Export-Excel").html(
                  '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableBasicDetailsTbl", "' + filenameExport + '")\'>' +
                  '<i class="fa fa-file-excel"></i> Export Excel</button>'
                );
              }
            }));
          }
        });

      }

      function projectPlanData(plantype) {
        loader(1);
        var agency_id = '';
        var department_id = $('#department_id').val();
        var is_critical = $('input[name="switchGroup2"]:checked').attr('value');
        var start_date = $('#start_date').val();
        var end_date = $('#end_date').val();
        var project_category = $('#project_category_id').val();
        var project_districts_id = $('#project_districts_id').val();
        var national_priority = $('#national_priority').val();
        var infrastructure_type = $('#infrastructure_type').val();
        var monitoring_time = $('#monitoring_time').val();
        var project_priority = $('#project_priority').val();
        var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
        let headingPopup = plantype;
        var whichpopup = plantype;
        var mantri_approval= $('#mantri_approval').val();
        var committee_approval= $('#committee_approval').val();
        var divisional_approval= $('#divisional_approval').val();
        $.ajax({
          type: "POST",
          url: "<?php echo base_url('Dashboard/projectPlanData'); ?>",
          data: {
            department_id: department_id,
            is_critical: is_critical,
            start_date: start_date,
            end_date: end_date,
            whichpopup: plantype,
            project_category: project_category,
            project_districts_id: project_districts_id,
            national_priority: national_priority,
            infrastructure_type: infrastructure_type,
            monitoring_time: monitoring_time,
            project_priority: project_priority,
            switchValue: switchValue,
            mantri_approval:mantri_approval,
            committee_approval:committee_approval,
            divisional_approval:divisional_approval,
            plantype: plantype
          },
          success: function(response) {
            loader(0);
            $('#listingModal .modal-body').html(response); // Insert response in modal body
            $('#headingpopup').html(headingPopup);
            $('#listingModal').modal('show'); // Show modal
            var $popupTable = $('.PopupTableBasicDetails');
            // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            //     searching: true
            // }));
            let filenameExport = "BasicDetails";
            if (whichpopup != '') {
              filenameExport = whichpopup;
            }
            $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
              searching: true,
              dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
              initComplete: function() {
                $("div.Export-Excel").html(
                  '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableBasicDetailsTbl", "' + filenameExport + '")\'>' +
                  '<i class="fa fa-file-excel"></i> Export Excel</button>'
                );
              }
            }));
          }
        });
      }

      $(document).on('change', 'input[name="switchGroup1"]', function() {
        let switchValue = $('input[name="switchGroup1"]:checked').attr('value');

        console.log('Selected ID:', switchValue);
        loadAjaxData(dept = '')

      });

      $(document).on('change', 'input[name="switchGroup2"]', function() {
        let is_critical = $('input[name="switchGroup2"]:checked').attr('value');

        console.log('Selected ID:', is_critical);
        loadAjaxData(dept = '')

      });




      $(document).on('change', '#department_id', function() {

        loadAjaxData();

      });

      $(document).on('change', '#project_districts_id', function() {

        loadAjaxData();

      });

      $(document).on('change', '#project_category_id', function() {
        loadAjaxData();
      });

      $(document).on('change', '#mantri_approval,#committee_approval,#divisional_approval', function() {
        loadAjaxData();
      });



      function loadAjaxData(dept = '') {
        loader(1);

        var department_id = $('#department_id').val();
        var project_districts_id = $('#project_districts_id').val();
        var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
        var is_critical = $('input[name="switchGroup2"]:checked').attr('value');
        var mantri_approval= $('#mantri_approval').val();
      var committee_approval= $('#committee_approval').val();
      var divisional_approval= $('#divisional_approval').val();

        $.ajax({
          type: "POST",
          url: "<?php echo base_url('PSdashboard/cmdashboardAjaxfilter'); ?>",
          data: {
            department_id: department_id,
            is_critical: is_critical,
            project_districts_id: project_districts_id,
            mantri_approval:mantri_approval,
      committee_approval:committee_approval,
      divisional_approval:divisional_approval,
            switchValue: switchValue,
            action: 'cmDashboard'
          },
          success: function(response) {
            var res = JSON.parse(response);
            $('#psdashboardajaxview').html(res.filterView);
            $('.submenu').hide();
            loader(0);
          }
        });
      }


      $(document).on('change', '#project_id', function() {
        loader(1);
        var project = $('#project_id option:selected').attr('data-id');
        console.log("project", project);
        window.location = '<?= base_url() ?>' + 'dashboard/getDetailsOnProjectIdBased/' + project;
      });

      function exportPopupTable(popupId, fileName) {
        let table = $('#' + popupId).DataTable();
        let headers = [];
        $('#' + popupId + ' thead th').each(function() {
          headers.push($(this).text().trim());
        });
        let exportData = [headers];
        let allData = table.rows().data();
        allData.each(function(rowData) {
          let row = [];
          rowData.forEach(function(cellData) {
            let cellText = $('<div>').html(cellData).text().trim();
            row.push(cellText);
          });
          exportData.push(row);
        });
        let worksheet = XLSX.utils.aoa_to_sheet(exportData);
        let workbook = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(workbook, worksheet, "AllData");
        let dateStr = new Date().toISOString().slice(0, 10);
        let finalFileName = `${fileName}_${dateStr}.xlsx`;
        XLSX.writeFile(workbook, finalFileName);
      }

      function getDefaultDataTableConfig() {
        return {
          paging: true,
          pagingType: "simple_numbers",
          searching: false,
          destroy: true,
          ordering: true,
          pageLength: 10,
          lengthMenu: [5, 10, 25, 50],
          order: [
            [0, 'asc']
          ]
        };
      }





      function physicalProgressPopup(whichpopup, dept_id = '') {
      loader(1);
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
      var mantri_approval = $('#mantri_approval').val();
      var project_id = $("#project_id option:selected").val();

      if (dept_id != '' && dept_id > 0) {
        department_id = [dept_id];
      }

      let headingPopup = "Physical Progress";
      if (whichpopup == 'not_started') {
        headingPopup = 'Physical Progress Not Started';
      } else if (whichpopup == 'started_1_10') {
        headingPopup = 'Physical Progress 1 to 10%';
      } else if (whichpopup == 'started_11_25') {
        headingPopup = 'Physical Progress 11 to 25%';
      } else if (whichpopup == 'started_26_50') {
        headingPopup = 'Physical Progress 26 to 50%';
      } else if (whichpopup == 'started_51_75') {
        headingPopup = 'Physical Progress 51 to 75%';
      } else if (whichpopup == 'started_76_99') {
        headingPopup = 'Physical Progress 76 to 99%';
      } else if (whichpopup == 'completed') {
        headingPopup = 'Physical Progress Completed';
      }

      $.ajax({
        type: "POST",
        url: "<?php echo base_url('PSdashboard/physicalDataPopUP'); ?>",
        data: {
          department_id: department_id,
          project_id: project_id,
          is_critical: is_critical,
          start_date: start_date,
          end_date: end_date,
          whichpopup: whichpopup,
          project_category: project_category,
          project_districts_id: project_districts_id,
          national_priority: national_priority,
          infrastructure_type: infrastructure_type,
          monitoring_time: monitoring_time,
          switchValue: switchValue,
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
          mantri_approval: mantri_approval,
          project_priority: project_priority
        },
        success: function(response) {
          loader(0);
          $('#listingModal .modal-body').html(response);
          $('#headingpopup').html(headingPopup);
          $('#listingModal').modal('show');
          var $popupTable = $('.PopupTableBasicDetails');

          let filenameExport = "PhysicalProgressData";
          if (whichpopup != '') {
            filenameExport = whichpopup;
          }
          $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            searching: true,
            dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
            initComplete: function() {
              $("div.Export-Excel").html(
                '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableBasicDetailsTbl", "PhysicalProgressData")\'>' +
                '<i class="fa fa-file-excel"></i> Export Excel</button>'
              );
            }
          }));
        }
      });
    }

      $(document).on("click", "#viewMoreBtn", function() {
      let $btn = $(this);
      var department_id = $('#department_id').val(); // will return array of selected values
      var project_id = $("#project_id option:selected").val();
      var is_critical = $("#is_critical option:selected").val();
      var project_category_id = $("#project_category_id option:selected").val();
      var start_date = $('#start_date').val();
      var end_date = $('#end_date').val();
      var project_districts_id = $('#project_districts_id').val();
      var national_priority = $('#national_priority').val();
      var infrastructure_type = $('#infrastructure_type').val();
      var monitoring_time = $('#monitoring_time').val();
      var project_priority = $('#project_priority').val();
      var committee_approval = $('#committee_approval').val();
      var mantri_approval = $('#mantri_approval').val();
      var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
      var cost_range = $('#cost_range').val();
      // var project_id = $("#project_id option:selected").val();
      $.ajax({
        type: "POST",
        async: false,
        url: '<?= base_url('dashboard/getdepartmentWiseProjedtProgressData'); ?>',
        data: {
          department_id: department_id,
          project_id: project_id,
          project_category_id: project_category_id,
          is_critical: is_critical,
          start_date: start_date,
          end_date: end_date,
          project_districts_id: project_districts_id,
          national_priority: national_priority,
          infrastructure_type: infrastructure_type,
          monitoring_time: monitoring_time,
          project_priority: project_priority,
          committee_approval: committee_approval,
          mantri_approval: mantri_approval,
          switchValue: switchValue,
          cost_range: cost_range
        },
        success: function(res) {
          $('#updateDepartmentWiseProgressDataa').html(res)
          $("#onClickViewMoreToShow").slideToggle(300, function() {
            if ($(this).is(":visible")) {
              $btn.html('View Less <i class="fas fa-arrow-up"></i>');
            } else {
              $btn.html('View More <i class="fas fa-arrow-right"></i>');
            }
          });
          $('#dailyProjectReportOnePageTable').DataTable().destroy();
          var table = $('#dailyProjectReportOnePageTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            info: true,
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            autoWidth: false,
            // columnDefs: [
            //     { width: "50px", targets: 0 },
            //     { width: "210px", targets: 1 },
            //     { width: "210px", targets: 2 },
            //     { width: "250px", targets: 3 },
            //     { width: "80px", targets: [4,5,6,7,8,9] }
            // ],
            initComplete: function() {
              this.api().columns.adjust().draw();
            }
          });
          $(window).on('resize', function() {
            table.columns.adjust();
          });

          // Adjust columns after init
          table.columns.adjust().draw();

        }
      });
    });


    $(document).on("click", "#viewMoreBtnDelay", function() {
      let $btn = $(this);
      var department_id = $('#department_id').val(); // will return array of selected values
      var project_id = $("#project_id option:selected").val();
      var is_critical = $("#is_critical option:selected").val();
      var project_category_id = $("#project_category_id option:selected").val();
      var start_date = $('#start_date').val();
      var end_date = $('#end_date').val();
      var project_districts_id = $('#project_districts_id').val();
      var national_priority = $('#national_priority').val();
      var infrastructure_type = $('#infrastructure_type').val();
      var monitoring_time = $('#monitoring_time').val();
      var project_priority = $('#project_priority').val();
      var committee_approval = $('#committee_approval').val();
      var mantri_approval = $('#mantri_approval').val();
      var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
      var cost_range = $('#cost_range').val();
      // var project_id = $("#project_id option:selected").val();
      $.ajax({
        type: "POST",
        async: false,
        url: '<?= base_url('dashboard/getdepartmentWiseProjectDelayProgressData'); ?>',
        data: {
          department_id: department_id,
          project_id: project_id,
          project_category_id: project_category_id,
          is_critical: is_critical,
          start_date: start_date,
          end_date: end_date,
          project_districts_id: project_districts_id,
          national_priority: national_priority,
          infrastructure_type: infrastructure_type,
          monitoring_time: monitoring_time,
          project_priority: project_priority,
          committee_approval: committee_approval,
          mantri_approval: mantri_approval,
          switchValue: switchValue,
          cost_range: cost_range
        },
        success: function(res) {
          $('#updateDepartmentWisedelayProgressDataa').html(res)
          $("#onClickViewMoreToShowdelay").slideToggle(300, function() {
            if ($(this).is(":visible")) {
              $btn.html('View Less <i class="fas fa-arrow-up"></i>');
            } else {
              $btn.html('View More <i class="fas fa-arrow-right"></i>');
            }
          });
          $('#dailyProjectReportOnePageTableDelay').DataTable().destroy();
          var table = $('#dailyProjectReportOnePageTableDelay').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            info: true,
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            autoWidth: false,
            initComplete: function() {
              this.api().columns.adjust().draw();
            }
          });
          $(window).on('resize', function() {
            table.columns.adjust();
          });

          // Adjust columns after init
          table.columns.adjust().draw();

        }
      });
    });
    </script>
    <script src="<?= base_url('new_assets/js/xlsx.full.min.js'); ?>"></script>
</body>

</html>