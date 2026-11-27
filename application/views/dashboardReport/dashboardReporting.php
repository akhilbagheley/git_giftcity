<div class="row mt-4">
    <!-- Basic Details-->
    <div class="col-lg-7">
        <div class="card-box mb-4">
            <div class="card-box-header">
                <h4 class="text-uppercase">Basic Details</h4>
            </div>
            <div class="card-box-content hover-listing py-3">
                <div class="row">
                    <div class="col">
                        <div class="card border h-100">
                            <div class="card-body shadow-sm listing p-3 py-4" onclick="basicDetailsPopup('total_departments')">
                                <span style="margin-bottom:16px !important;">Total <br>Departments </span>
                                <h6><?= isset($basicDetails['total_department']) ? count($basicDetails['total_department']) : 0; ?></h6>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card border h-100">
                            <div class="card-body shadow-sm listing p-3 py-4" onclick="basicDetailsPopup('total_executing_departments')">
                                <span style="margin-bottom:16px !important;">Total Executing <br>Departments </span>
                                <h6><?= isset($basicDetails['total_executing_departments']) ? count($basicDetails['total_executing_departments']) : 0; ?></h6>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card border h-100">
                            <div class="card-body shadow-sm listing p-3 py-4" onclick="basicDetailsPopup('total_proposed_projects')">
                                <span style="margin-bottom:16px !important;">Total <br>Proposed Projects </span>
                                <h6><?= isset($basicDetails['total_proposed_projects']) ? $basicDetails['total_proposed_projects'] : 0; ?></h6>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card border h-100">
                            <div class="card-body shadow-sm listing p-3 py-4" onclick="basicDetailsPopup('total_sanctioned_project')">
                                <span style="margin-bottom:16px !important;">Total <br>Sanctioned Projects </span>
                                <h6><?= isset($basicDetails['total_sanctioned_project']) ? count($basicDetails['total_sanctioned_project']) : 0; ?></h6>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card border h-100">
                            <div class="card-body shadow-sm listing p-3" onclick="basicDetailsPopup('total_critical_projects')">
                                <span style="margin-bottom:16px !important;">Total <br>Critical Projects </span>
                                <h6><?= isset($basicDetails['total_critical_project']) ? $basicDetails['total_critical_project'] : 0; ?></h6>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- End Basic Details-->

    <!-- Funding Agencies-->
    <div class="col-lg-5">
        <div class="card-box mb-4">
            <div class="card-box-header">
                <h4 class="text-uppercase">Funding Agencies</h4>
            </div>
            <?php //print_data($fundingAgencyArr); 
            ?>
            <div class="card-box-content hover-listing">
                <div class="row flex-nowrap overflow-auto" id="agency-row" style="padding-bottom: 12px !important;">
                    <input type="hidden" id="donor" value="<?= isset($fundingAgencyArr) && isset($fundingAgencyArr['donor_agency']) ? count($fundingAgencyArr['donor_agency']) : 0; ?>">
                    <?php
                    if (isset($fundingAgencyArr) && isset($fundingAgencyArr['department_cnt']) && $fundingAgencyArr['department_cnt'] > 0) { ?>
                        <div class="col-4">
                            <div class="card border h-100">
                                <div class="card-body shadow-sm listing p-3">
                                    <span>Department </span>
                                    <h6><?= $fundingAgencyArr['department_cnt']; ?></h6>
                                    <h5><?= isset($fundingAgencyArr['department']) ? number_format($fundingAgencyArr['department'] / 10000000, 2) . ' Cr.' : '0.00'; ?> </h5>
                                </div>
                            </div>
                        </div>
                        <?php }
                    if (!empty($fundingAgencyArr['donor_agency'])) {
                        foreach ($fundingAgencyArr['donor_agency'] as $value) { ?>
                            <div class="col-4">
                                <div class="card border h-100">
                                    <div class="card-body shadow-sm listing p-3">
                                        <span><?php echo $value['agency_name']; ?></span>
                                        <h6><?php echo $value['agency_cnt']; ?></h6>
                                        <!-- <h5><?= isset($value['agency_amount']) ? number_format($value['agency_amount'], 2) : '0.00'; ?> </h5> -->
                                        <h5><?= isset($value['agency_amount']) ? number_format($value['agency_amount'] / 10000000, 2) . ' Cr.' : '0.00 Cr.'; ?> </h5>
                                    </div>
                                </div>
                            </div>

                        <?php }
                    } else { ?>
                        <div class="col-12 pb-3">
                            <div class="card border h-100">
                                <div class="card-body shadow-sm listing p-3 py-5">
                                    <span class="mb-0">No funding agencies have been assigned to the projects.</span>
                                </div>
                            </div>
                        </div>
                    <?php
                    } ?>


                </div>
            </div>
        </div>
    </div>
    <!-- End Funding Agencies-->

</div>
<div class="row">
    <div class="col-lg-12">
        <div class="card-box mb-4">
            <div class="card-box-header">
                <h4 class="text-uppercase">Categories</h4>
            </div>
            <div class="card-box-content hover-listing">
                <!-- Flexbox Horizontal Scroll Section -->
                <?php
                if (!empty($categoryProjectArr)) {
                    $scrollClass = count($categoryProjectArr) > 6 ? 'scroll-width' : '';
                ?>
                    <div class="row flex-nowrap <?= $scrollClass; ?> pb-2" id="category-row">
                        <?php foreach ($categoryProjectArr as $projectCategoryData) {
                            if ($projectCategoryData->project_category_count > 0) { ?>
                                <div class="col-2">
                                    <div class="card border">
                                        <div class="card-body shadow-sm listing p-3" onclick="basicDetailsPopup('<?php echo $projectCategoryData->category_name; ?>',<?php echo $projectCategoryData->project_category_id; ?>)">
                                            <span><?= $projectCategoryData->category_name; ?></span>
                                            <h6><?= $projectCategoryData->project_category_count; ?></h6>
                                        </div>
                                    </div>
                                </div>
                        <?php }
                        } ?>

                    </div>
                <?php } else { ?>
                    <div class="row ">
                        <div class="col-12">
                            <div class="card border h-100">
                                <div class="card-body shadow-sm listing p-3 py-5">
                                    <span class="mb-0">No categories have been assigned to the projects.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                } ?>
            </div>
        </div>
    </div>
</div>
</div>
<div class="row">
    <!--Project Approvals -->
    <div class="col-lg-7">
        <div class="card-box mb-4">
            <div class="card-box-header">
                <h4 class="text-uppercase">Project Approvals</h4>
            </div>
            <div class="card-box-content">
                <div class="row">
                    <div class="col pr-0">
                        <div class="card border h-100">
                            <div class="card-body pt-2 px-2 pb-2">
                                <span>CS Committee Approval</span>
                                <div class="row h-75">
                                    <div class="col pr-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100">
                                            <span class="text-dark font-size-14 mb-1">Completed</span>
                                            <h6 class="font-size-18 mb-1" onclick="projectApprovalpopup('cs_committee_completed_cnt')" style="cursor: pointer;"><?= isset($ProjectApproval['cs_committee_completed_cnt']) ? $ProjectApproval['cs_committee_completed_cnt'] : 0; ?></h6>
                                            <h5 onclick="projectApprovalpopup('cs_committee_completed_cnt')" style="cursor: pointer;"><?= isset($ProjectApproval['cs_committee_completed_amt']) ? number_format($ProjectApproval['cs_committee_completed_amt'] / 10000000, 2) : 0; ?> Cr.</h5>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100">
                                            <span class="text-dark font-size-14 mb-1">Pending</span>
                                            <h6 class="font-size-18 mb-1" onclick="projectApprovalpopup('cs_committee_pending_cnt')" style="cursor: pointer;"><?= isset($ProjectApproval['cs_committee_pending_cnt']) ? $ProjectApproval['cs_committee_pending_cnt'] : 0; ?></h6>
                                        </div>
                                    </div>
                                    <div class="col pl-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-warning text-black text-center p-3 px-2 rounded h-100">
                                            <span class="text-dark font-size-14 mb-1">Not Required</span>
                                            <h6 class="font-size-18 mb-1" onclick="projectApprovalpopup('cs_committee_not_required_cnt')" style="cursor: pointer;"><?= isset($ProjectApproval['cs_committee_not_required_cnt']) ? $ProjectApproval['cs_committee_not_required_cnt'] : 0; ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card border ">
                            <div class="card-body pt-2 px-2 pb-2">
                                <span>Mantri Parishad Samiti Approval</span>
                                <div class="row">
                                    <div class="col pr-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100">
                                            <span class="text-dark font-size-14 mb-1">Completed</span>
                                            <h6 class="font-size-18 mb-1" onclick="projectApprovalpopup('mantri_completed_cnt')" style="cursor: pointer;"><?= isset($ProjectApproval['mantri_completed_cnt']) ? $ProjectApproval['mantri_completed_cnt'] : 0; ?></h6>
                                            <h5 onclick="projectApprovalpopup('mantri_completed_cnt')" style="cursor: pointer;"><?= isset($ProjectApproval['mantri_completed_amt']) ? number_format($ProjectApproval['mantri_completed_amt'] / 10000000, 2) : 0; ?> Cr.</h5>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100">
                                            <span class="text-dark font-size-14 mb-1">Pending</span>
                                            <h6 class="font-size-18 mb-1" onclick="projectApprovalpopup('mantri_pending_cnt')" style="cursor: pointer;"><?= isset($ProjectApproval['mantri_pending_cnt']) ? $ProjectApproval['mantri_pending_cnt'] : 0; ?></h6>
                                        </div>
                                    </div>
                                    <div class="col pl-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-warning text-black text-center p-3 px-2 rounded h-100">
                                            <span class="text-dark font-size-14 mb-1">Not Required</span>
                                            <h6 class="font-size-18 mb-1" onclick="projectApprovalpopup('mantri_not_required_cnt')" style="cursor: pointer;"><?= isset($ProjectApproval['mantri_not_required_cnt']) ? $ProjectApproval['mantri_not_required_cnt'] : 0; ?></h6>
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
    <!--end Project Approvals -->
    <!--Detailed Project Report (DPR) -->
    <div class="col-lg-5 mb-4">
        <div class="card-box h-100">
            <div class="card-box-header">
                <h4 class="text-uppercase">Detailed Project Report (DPR)</h4>
            </div>
            <div class="card-box-content h-100">
                <div class="row h-75">
                    <div class="col">
                        <div class="card border">
                            <div class="card-body pt-2 px-2 pb-2">
                                <span>Detailed Project Report (DPR)</span>
                                <div class="row">
                                    <div class="col pr-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-pink text-black text-center p-3 px-2 rounded h-100">
                                            <span class="text-dark font-size-14 mb-1">Under Preparation</span>
                                            <h6 class="font-size-18 mb-1" onclick="dprpopup('under_preparation')" style="cursor: pointer;"><?= isset($detailedProjectReport['under_preparation']) ? $detailedProjectReport['under_preparation'] : 0; ?></h6>
                                        </div>
                                    </div>
                                    <div class="col pr-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100">
                                            <span class="text-dark font-size-14 mb-1">Prepared</span>
                                            <h6 class="font-size-18 mb-1" onclick="dprpopup('prepared')" style="cursor: pointer;"><?= isset($detailedProjectReport['prepared']) ? $detailedProjectReport['prepared'] : 0; ?></h6>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-warning text-black text-center p-3 px-2 rounded h-100">
                                            <span class="text-dark font-size-14 mb-1">Tendor without DPR</span>
                                            <h6 class="font-size-18 mb-1" onclick="dprpopup('tendor_without_dpr')" style="cursor: pointer;"><?= isset($detailedProjectReport['tendor_without_dpr']) ? $detailedProjectReport['tendor_without_dpr'] : 0; ?></h6>
                                        </div>
                                    </div>
                                    <div class="col pl-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-primary text-black text-center p-3 px-2 rounded h-100">
                                            <span class="text-dark font-size-14 mb-1">DPR Not Required</span>
                                            <h6 class="font-size-18 mb-1" onclick="dprpopup('dpr_not_required')" style="cursor: pointer;"><?= isset($detailedProjectReport['dpr_not_required']) ? $detailedProjectReport['dpr_not_required'] : 0; ?></h6>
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
    <!-- End Detailed Project Report (DPR) -->
</div>
<!-- Land Acquisition Details-->
<div class="row">
    <div class="col-12">
        <div class="card-box mb-4">
            <div class="card-box-header">
                <h4 class="text-uppercase">Land Acquisition Details</h4>
            </div>
            <div class="card-box-content">
                <div class="row">
                    <div class="col-lg-2 pr-0">
                        <div class="card border h-100">
                            <div class="card-body pt-2 px-2 pb-2">
                                <span>Land Acquisition Required</span>
                                <div class="row h-75">
                                    <div class="col pr-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100 listing" onclick="landAcqisitionPopup('land_acquisition_required_yes')"><!-- data-target="#listingModal2" data-toggle="modal"-->
                                            <span class="text-dark font-size-14 mb-1">Yes</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($landAcquisition['land_acquisition_required_yes']) ? $landAcquisition['land_acquisition_required_yes'] : 0; ?></h6>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100 listing" onclick="landAcqisitionPopup('land_acquisition_required_no')">
                                            <span class="text-dark font-size-14 mb-1">No</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($landAcquisition['land_acquisition_required_no']) ? $landAcquisition['land_acquisition_required_no'] : 0; ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col pr-0">
                        <div class="card border">
                            <div class="card-body pt-2 px-2 pb-2">
                                <span>Land Acquisition Status</span>
                                <div class="row">
                                    <div class="col pr-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100 listing" onclick="landAcqisitionPopup('land_acquisition_status_started')">
                                            <span class="text-dark font-size-14 mb-1">Started</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($landAcquisition['land_acquisition_status_started']) ? $landAcquisition['land_acquisition_status_started'] : 0; ?></h6>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-warning text-black text-center p-3 px-2 rounded h-100 listing" onclick="landAcqisitionPopup('land_acquisition_status_to_be_started')">
                                            <span class="text-dark font-size-14 mb-1">To Be Started</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($landAcquisition['land_acquisition_status_to_be_started']) ? $landAcquisition['land_acquisition_status_to_be_started'] : 0; ?></h6>
                                        </div>
                                    </div>
                                    <div class="col pl-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100 listing" onclick="landAcqisitionPopup('land_acquisition_status_pending_for_approval')">
                                            <span class="text-dark font-size-14 mb-1">Pending for Approval</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($landAcquisition['land_acquisition_status_pending_for_approval']) ? $landAcquisition['land_acquisition_status_pending_for_approval'] : 0; ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 pr-0">
                        <div class="card border h-100">
                            <div class="card-body pt-2 px-2 pb-2">
                                <span>Land Acquisition Type</span>
                                <div class="row h-75">
                                    <div class="col pr-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100 listing" onclick="landAcqisitionPopup('land_acquisition_type_public')">
                                            <span class="text-dark font-size-14 mb-1">Public</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($landAcquisition['land_acquisition_type_public']) ? $landAcquisition['land_acquisition_type_public'] : 0; ?></h6>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-warning text-black text-center p-3 px-2 rounded h-100 listing" onclick="landAcqisitionPopup('land_acquisition_type_private')">
                                            <span class="text-dark font-size-14 mb-1">Private</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($landAcquisition['land_acquisition_type_private']) ? $landAcquisition['land_acquisition_type_private'] : 0; ?></h6>
                                        </div>
                                    </div>
                                    <div class="col pl-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-info text-black text-center p-3 px-2 rounded h-100 listing" onclick="landAcqisitionPopup('land_acquisition_type_both')">
                                            <span class="text-dark font-size-14 mb-1">Both</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($landAcquisition['land_acquisition_type_both']) ? $landAcquisition['land_acquisition_type_both'] : 0; ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card border">
                            <div class="card-body pt-2 px-2 pb-2">
                                <span>Total Land Acquisition Area/Amount</span>
                                <div class="row">
                                    <div class="col pr-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100 listing" onclick="landAcqisitionPopup('land_acquisition_area_area')">
                                            <span class="text-dark font-size-14 mb-1">Area <br> (in Acres)</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($landAcquisition['land_acquisition_area_area']) ? $landAcquisition['land_acquisition_area_area'] : 0; ?></h6>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-warning text-black text-center p-3 px-2 rounded h-100 listing" onclick="landAcqisitionPopup('land_acquisition_area_amt')">
                                            <span class="text-dark font-size-14 mb-1">Amount</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($landAcquisition['land_acquisition_area_amt']) ? number_format($landAcquisition['land_acquisition_area_amt'] / 10000000, 2) : 0; ?> Cr.</h6>
                                        </div>
                                    </div>
                                    <div class="col pl-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-info text-black text-center p-3 px-2 rounded h-100 listing" onclick="landAcqisitionPopup('land_acquisition_area_compensation_amt')">
                                            <span class="text-dark font-size-14 mb-1">Compensation <br>Amount</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($landAcquisition['land_acquisition_area_compensation_amt']) ? number_format($landAcquisition['land_acquisition_area_compensation_amt'] / 10000000, 2) : 0; ?> Cr.</h6>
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
<!--End  Land Acquisition Details-->

<div class="row">
    <!--Technical/Administrative Approval -->
    <div class="col-lg-7">
        <div class="card-box mb-4">
            <div class="card-box-header">
                <h4 class="text-uppercase">Technical/Administrative Approval</h4>
            </div>
            <div class="card-box-content">
                <div class="row">
                    <div class="col pr-0">
                        <div class="card border">
                            <div class="card-body pt-2 px-2 pb-2">
                                <span>Technical Sanction</span>
                                <div class="row ">
                                    <div class="col pr-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100 cursor" data-toggle="modal" data-target="#listingModalTechnical">
                                            <span class="text-dark font-size-14 mb-1">Completed</span>
                                            <h6 class="font-size-18 mb-1" onclick="techAdministrativeApprovalPopup('technical_sanction_completed')">
                                                <?= isset($techAdministrativeApproval['technical_sanction_completed_cnt']) ? $techAdministrativeApproval['technical_sanction_completed_cnt'] : 0; ?>
                                            </h6>
                                            <h5 onclick="techAdministrativeApprovalPopup('technical_sanction_completed')"><?= isset($techAdministrativeApproval['technical_sanction_completed_amt']) ? number_format($techAdministrativeApproval['technical_sanction_completed_amt'] / 10000000, 2) : 0; ?> Cr.</h5>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100 cursor" data-toggle="modal" data-target="#listingModalTechnical">
                                            <span class="text-dark font-size-14 mb-1">Pending</span>
                                            <h6 class="font-size-18 mb-1" onclick="techAdministrativeApprovalPopup('technical_sanction_pending')"><?= isset($techAdministrativeApproval['technical_sanction_pending']) ? $techAdministrativeApproval['technical_sanction_pending'] : 0; ?></h6>
                                        </div>
                                    </div>
                                    <div class="col pl-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-warning text-black text-center p-3 px-2 rounded h-100 cursor" data-toggle="modal" data-target="#listingModalTechnical">
                                            <span class="text-dark font-size-14 mb-1">No Required</span>
                                            <h6 class="font-size-18 mb-1" onclick="techAdministrativeApprovalPopup('technical_sanction_no_required')"><?= isset($techAdministrativeApproval['technical_sanction_not_required']) ? $techAdministrativeApproval['technical_sanction_not_required'] : 0; ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card border">
                            <div class="card-body pt-2 px-2 pb-2">
                                <span>Administrative Sanction </span>
                                <div class="row ">
                                    <div class="col pr-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100 cursor" data-toggle="modal" data-target="#listingModalTechnical">
                                            <span class="text-dark font-size-14 mb-1">Completed</span>
                                            <h6 class="font-size-18 mb-1" onclick="techAdministrativeApprovalPopup('administrative_sanction_completed')"><?= isset($techAdministrativeApproval['administrative_sanction_completed_cnt']) ? $techAdministrativeApproval['administrative_sanction_completed_cnt'] : 0; ?></h6>
                                            <h5 onclick="techAdministrativeApprovalPopup('administrative_sanction_completed')"><?= isset($techAdministrativeApproval['administrative_sanction_completed_amt']) ? number_format($techAdministrativeApproval['administrative_sanction_completed_amt'] / 10000000, 2) : 0; ?> Cr.</h5>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100 cursor" data-toggle="modal" data-target="#listingModalTechnical">
                                            <span class="text-dark font-size-14 mb-1">Pending</span>
                                            <h6 class="font-size-18 mb-1" onclick="techAdministrativeApprovalPopup('administrative_sanction_pending')"><?= isset($techAdministrativeApproval['administrative_sanction_pending']) ? $techAdministrativeApproval['administrative_sanction_pending'] : 0; ?></h6>
                                        </div>
                                    </div>
                                    <div class="col pl-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-warning text-black text-center p-3 px-2 rounded h-100 cursor" data-toggle="modal" data-target="#listingModalTechnical">
                                            <span class="text-dark font-size-14 mb-1">No Required</span>
                                            <h6 class="font-size-18 mb-1" onclick="techAdministrativeApprovalPopup('administrative_sanction_no_required')"><?= isset($techAdministrativeApproval['administrative_sanction_no_required']) ? $techAdministrativeApproval['administrative_sanction_no_required'] : 0; ?></h6>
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
    <!--End Technical/Administrative Approval -->
    <!--Tender Details -->
    <div class="col-lg-5 mb-4">
        <div class="card-box h-100">
            <div class="card-box-header">
                <h4 class="text-uppercase">Tender Details</h4>
            </div>
            <div class="card-box-content h-100">
                <div class="row">
                    <div class="col">
                        <div class="card border">
                            <div class="card-body pt-2 px-2 pb-2">
                                <span>Tender Status</span>
                                <div class="row">
                                    <div class="col pr-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100">
                                            <span class="text-dark font-size-14 mb-1">Total Tenders</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($tenderDetail['tender_status_total_tenders']) ? $tenderDetail['tender_status_total_tenders'] : 0; ?></h6>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100">
                                            <span class="text-dark font-size-14 mb-1">Tender Pending</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($tenderDetail['tender_status_tender_pending']) ? $tenderDetail['tender_status_tender_pending'] : 0; ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7 pl-0">
                        <div class="card border">
                            <div class="card-body pt-2 px-2 pb-2">
                                <span>Total Tender Successful </span>
                                <div class="row ">
                                    <div class="col pr-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100">
                                            <span class="text-dark font-size-14 mb-1">Yes</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($tenderDetail['total_tender_successful_yes']) ? $tenderDetail['total_tender_successful_yes'] : 0; ?></h6>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100">
                                            <span class="text-dark font-size-14 mb-1">No</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($tenderDetail['total_tender_successful_no']) ? $tenderDetail['total_tender_successful_no'] : 0; ?></h6>
                                        </div>
                                    </div>
                                    <div class="col pl-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-info text-black text-center p-3 px-2 rounded h-100">
                                            <span class="text-dark font-size-14 mb-1">In Progress</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($tenderDetail['total_tender_successful_in_progress']) ? $tenderDetail['total_tender_successful_in_progress'] : 0; ?></h6>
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
    <!-- End Tender Details -->
</div>

<!-- Tender Inside Information and Call Details-->
<div class="row">
    <div class="col-lg-12">
        <div class="card-box mb-4">
            <div class="card-box-header">
                <h4 class="text-uppercase">Tender Inside Information and Call Details</h4>
            </div>
            <div class="card-box-content">
                <table id="project_dashboard" class="datatable table table-striped table-bordered">
                    <thead>
                        <tr class="text-center">
                            <th>S.No.</th>
                            <th>Project Name</th>
                            <th>Department Name</th>
                            <th>Published Date</th>
                            <th>Techical Evaluation</th>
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
                                <tr class="text-center">
                                    <td><?= $i; ?></td>
                                    <td><?= $tenderPubData->project_title; ?></td>
                                    <td><?= $tenderPubData->department_name; ?></td>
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
                                        <span class="<?= $textClass; ?>"><?= $status; ?></span>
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
<!--End Tender Inside Information and Call Details-->

<!-- Work Process-->
<div class="row">
    <div class="col-lg-10">
        <div class="card-box mb-4">
            <div class="card-box-header">
                <h4 class="text-uppercase">Work Process</h4>
            </div>
            <div class="card-box-content">
                <div class="row">
                    <div class="col pr-0">
                        <div class="card border ">
                            <div class="card-body pt-2 px-2 pb-2">
                                <span>Vender On Boarded</span>
                                <div class="row">
                                    <div class="col pr-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100 cursor" data-toggle="modal" data-target="#listingModalWork" onclick="workProcessPopup('vender_on_board_yes')">
                                            <span class="text-dark font-size-14 mb-1">Yes</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($workProcess['vender_on_board_yes']) ? $workProcess['vender_on_board_yes'] : 0; ?></h6>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100 cursor" data-toggle="modal" data-target="#listingModalWork" onclick="workProcessPopup('vender_on_board_no')">
                                            <span class="text-dark font-size-14 mb-1">No</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($workProcess['vender_on_board_no']) ? $workProcess['vender_on_board_no'] : 0; ?></h6>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col pr-0">
                        <div class="card border ">
                            <div class="card-body pt-2 px-2 pb-2">
                                <span>LOI Issued</span>
                                <div class="row">
                                    <div class="col pr-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100 cursor" data-toggle="modal" data-target="#listingModalWork" onclick="workProcessPopup('loi_issued_yes')">
                                            <span class="text-dark font-size-14 mb-1">Yes</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($workProcess['loi_issued_yes']) ? $workProcess['loi_issued_yes'] : 0; ?></h6>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100 cursor" data-toggle="modal" data-target="#listingModalWork" onclick="workProcessPopup('loi_issued_awaiting')">
                                            <span class="text-dark font-size-14 mb-1">Awaiting</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($workProcess['loi_issued_awaiting']) ? $workProcess['loi_issued_awaiting'] : 0; ?></h6>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col pr-0">
                        <div class="card border ">
                            <div class="card-body pt-2 px-2 pb-2">
                                <span>Agreement Signed</span>
                                <div class="row">
                                    <div class="col pr-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100 cursor" data-toggle="modal" data-target="#listingModalWork" onclick="workProcessPopup('agreement_signed_yes')">
                                            <span class="text-dark font-size-14 mb-1">Yes</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($workProcess['agreement_signed_yes']) ? $workProcess['agreement_signed_yes'] : 0; ?></h6>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100 cursor" data-toggle="modal" data-target="#listingModalWork" onclick="workProcessPopup('agreement_signed_awaiting')">
                                            <span class="text-dark font-size-14 mb-1">Awaiting</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($workProcess['agreement_signed_awaiting']) ? $workProcess['agreement_signed_awaiting'] : 0; ?></h6>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col pr-0">
                        <div class="card border h-100 cursor" data-toggle="modal" data-target="#listingModalWork">
                            <div class="card-body">
                                <span>Agreement <br>Amount (In Cr.)</span>
                                <h5 onclick="workProcessPopup('agreement_amount')"><?= isset($workProcess['agreement_amount']) ? number_format($workProcess['agreement_amount'] / 10000000, 2) : 0; ?> Cr.</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col pr-0">
                        <div class="card border ">
                            <div class="card-body pt-2 px-2 pb-2">
                                <span>Work Order Issued</span>
                                <div class="row">
                                    <div class="col pr-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100 cursor" data-toggle="modal" data-target="#listingModalWork" onclick="workProcessPopup('work_order_issued_yes')">
                                            <span class="text-dark font-size-14 mb-1">Yes</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($workProcess['work_order_issued_yes']) ? $workProcess['work_order_issued_yes'] : 0; ?></h6>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100 cursor" data-toggle="modal" data-target="#listingModalWork" onclick="workProcessPopup('work_order_issued_awaiting')">
                                            <span class="text-dark font-size-14 mb-1">Awaiting</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($workProcess['work_order_issued_awaiting']) ? $workProcess['work_order_issued_awaiting'] : 0; ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card border ">
                            <div class="card-body pt-2 px-2 pb-2">
                                <span>Implementation</span>
                                <div class="row">
                                    <div class="col pr-0">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100 cursor" data-toggle="modal" data-target="#listingModalWork" onclick="workProcessPopup('implementation_yes')">
                                            <span class="text-dark font-size-14 mb-1">Yes</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($workProcess['implementation_yes']) ? $workProcess['implementation_yes'] : 0; ?></h6>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100 cursor" data-toggle="modal" data-target="#listingModalWork" onclick="workProcessPopup('implementation_awaiting')">
                                            <span class="text-dark font-size-14 mb-1">Awaiting</span>
                                            <h6 class="font-size-18 mb-1"><?= isset($workProcess['implementation_awaiting']) ? $workProcess['implementation_awaiting'] : 0; ?></h6>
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
    <div class="col-lg-2 mb-4">
        <div class="card-box h-100">
            <div class="card-box-header">
                <h4 class="text-uppercase">Project Plan Details</h4>
            </div>
            <div class="card-box-content h-100">
                <div class="row h-75">
                    <div class="col pr-0">
                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-success text-black text-center p-3 px-2 rounded h-100 listing plan-complete">
                            <span class="text-dark font-size-14 mb-1">Created</span>
                            <h6 class="font-size-18 mb-1"><?= isset($projectPlanDetailsCreated) ? $projectPlanDetailsCreated : ''; ?>
                            </h6>
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-flex flex-column justify-content-center align-items-center bg-soft-danger text-black text-center p-3 px-2 rounded h-100 listing plan-pending">
                            <span class="text-dark font-size-14 mb-1">Pending</span>
                            <h6 class="font-size-18 mb-1">
                                <!-- <?= (isset($basicDetails['total_sanctioned_project']) && isset($projectPlanDetailsCreated))
                                            ? abs($workProcess['implementation_yes'] - $projectPlanDetailsCreated)
                                            : 0; ?> -->

                                <?= isset($projectPlanPending) ? $projectPlanPending : 0; ?>

                            </h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--End Work Process-->

<script>
    $(document).ready(function() {
        const donorCount = <?= count($fundingAgencyArr['donor_agency'] ?? []); ?>;

        if (donorCount > 3) {
            $('#agency-row').addClass('overflow-x-scroll');
        }
        // console.log(donorCount);
    });
</script>