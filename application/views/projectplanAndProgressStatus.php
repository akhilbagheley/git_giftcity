<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Agency Wise Project Photos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>



<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main>

        <div class="page-header-view py-2 mb-3">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>Project Plan Status Report</h2>
                </div>
            </div>
        </div>


        <div class="container-fluid">

            <div class="card shadow-none rounded-4 simastha-card mb-3 d-none">
                <div class="card-body p-2 ">
                    <div class="accordion filter-accordian dark-accordian-title" id="accordionSidebarCount">
                        <a class="accordian-btn collapsed" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCount" aria-expanded="false" aria-controls="collapseFilterCount">
                            <i class="fas fa-search"></i>
                            <span>Search</span>
                        </a>
                        <div id="collapseFilterCount" class="collapse" aria-labelledby="headingFilterCount" data-parent="#accordionSidebarCount">
                            <div class="filter-accordian-content">
                                <div class="counter-dashboard-card form-layout form-group-label">
                                    <div class="row">



                                        <div class="col-lg-3 col-sm-4 col-12">
                                            <div class="form-group">
                                                <label for="department_id">District</label>
                                                <div class="multiple-selection-dropdown">
                                                    <select name="project_districts_id" id="project_districts_id" class="form-control project_districts_id">
                                                        <option value="0">Select District</option>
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
                                        </div>

                                        <div class="col-lg-3 col-sm-4 col-12">
                                            <div class="form-group">
                                                <label for="department_id"><?= $this->lang->line('department') ?>/<?= $this->lang->line('agency') ?></label>
                                                <div class="multiple-selection-dropdown">
                                                    <select class="form-control filter-field" id="department_id" name="department_id">
                                                        <?php if (!empty($department_agencies)) { ?>
                                                            <option value=""><?= $this->lang->line('department') ?></option>
                                                            <?php foreach ($department_agencies as $dptVal) { ?>
                                                                <option value="<?php echo $dptVal->agency_id; ?>">
                                                                    <?php echo $dptVal->agency_name; ?></option>
                                                        <?php }
                                                        } ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-3 col-sm-4 col-12">
                                            <div class="form-group">
                                                <label for="project_id"><?= $this->lang->line('project') ?></label>
                                                <div class="multiple-selection-dropdown">
                                                    <select class="form-control filter-field" id="project_id" name="project_id">
                                                        <?php if (!empty($project_data)) { ?>
                                                            <option value=""><?= $this->lang->line('project') ?></option>
                                                            <?php foreach ($project_data as $projectData) { ?>
                                                                <option value="<?php echo $projectData->project_id; ?>">
                                                                    <?php echo $projectData->project_title; ?></option>
                                                        <?php }
                                                        } ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-12 col-12">
                                            <div class="form-group btn-toolbar filter-form-btn mt-0 justify-content-end">
                                                <button type="button" id="btnSearch" class="btn btn-primary">Search</button>
                                                <button type="button" id="btnReset" class="btn btn-secondary" onclick="location.reload();"><?= $this->lang->line('clear') ?></button>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="main-body-content">
                <div class="card shadow rounded-4 border-none">
                    <div class="card-body zoom-content p-1 monitoring-list-view">
                        <div class="table-responsive mb-0">
                            <!-- <div class="table-responsive mb-0"> -->
                            <table id="agency" class="datatable table table-striped table-bordered task_table_list">
                                <thead>
                                    <tr>
                                        <th width="6%" class="text-center"><?= $this->lang->line('s_no'); ?>.</th>
                                        <th>District Name(s)</th>
                                        <th class="text-left" width="20%">Department Name</th>
                                        <th class="text-left" width="20%">Agency Name</th>
                                        <th width="">Project Name</th>
                                        <th width="">Work Order Date</th>
                                        <th width="">Agreement Date</th>
                                        <th width="">Is Project Plan Created?</th>
                                        <th width="">Total Task</th>
                                        <th width="">Total Activity</th>
                                        <th width="">No. of Activities not started</th>
                                        <th width=""> No. of Activities in progress</th>
                                        <th width=""> No. of Activities Completed</th>

                                        <th width=""> Actual Physical Progress</th>
                                        <th width="">Expected Physical Progress</th>
                                        <th width="">Planned End Date</th>
                                        <th width="">Expected End Date</th>

                                        <th width="">Task/subtask Without Activity</th>


                                        <th width="">Progress Updated On</th>
                                        <th class="text-center">Is Plan Verified?</th>
                                        <th class="text-center" width="13%">Plan Verification Date / Time</th>
                                    </tr>
                                </thead>
                                <tbody id="ajax_list">
                                    <?php

                                    if (isset($dataList) && !empty($dataList)) {
                                        $i = 1;
                                        foreach ($dataList as $user) { ?>
                                            <tr class="text-left ">
                                                <td class="text-center"><?= $i ?> </td>
                                                <?php $user->districtNames = '';
                                                $getDistrictIDS = (!empty($user->project_districts_id) && $user->project_districts_id != '') ? explode(",", $user->project_districts_id) : [];
                                                if (!empty($getDistrictIDS) && count($getDistrictIDS) > 0) {
                                                    foreach ($getDistrictIDS as $dkey => $district) {
                                                        if ($dkey == 0) {
                                                            $user->districtNames .= getDistrictName($district);
                                                        } else {
                                                            $user->districtNames .= ", " . getDistrictName($district);
                                                        }
                                                    }
                                                } ?>
                                                <td class="text-left"><?= $user->districtNames ?> </td>
                                                <td class="text-left"><?= getAgencyNameById($user->project_department_id); ?></td>
                                                <td class="text-left"><?= $user->agency_name ?></td>
                                                <td width="15%" class="text-center"><?= $user->project_title ?></td>
                                                <td class="text-center"><?= ($user->work_order_issued_date != '' && $user->work_order_issued_date != '1970-01-01' && $user->work_order_issued_date != '0000-00-00') ? date('d-m-Y', strtotime($user->work_order_issued_date)) : '' ?></td>

                                                <td class="text-center"><?= ($user->agreement_date != '' && $user->agreement_date != '1970-01-01' && $user->agreement_date != '0000-00-00') ? date('d-m-Y', strtotime($user->agreement_date)) : '' ?></td>
                                                <td class="text-center"><?= $user->is_plan_ready ?></td>
                                                <td class="text-center"><?= $user->totalTask ?></td>
                                                <td class="text-center"><?= $user->totalActivity ?></td>
                                                <td class="text-center"><?= !empty($user->notstarted) ? $user->notstarted : 0 ?></td>
                                                <td class="text-center"><?= !empty($user->inprogress) ? $user->inprogress : 0 ?></td>
                                                <td class="text-center"><?= !empty($user->completed) ? $user->completed : 0 ?></td>


                                                <td width=""><?= ($user->physical_progress != '' && $user->physical_progress > 0) ? $user->physical_progress : '' ?></td>

                                                <td width=""><?= ($user->requiredPhysicalPercentage != '' && $user->requiredPhysicalPercentage > 0) ? $user->requiredPhysicalPercentage : '' ?></td>

                                                <td width=""><?= ($user->project_completion_date != '' && $user->project_completion_date != '0000-00-00') ? date('d-m-Y', strtotime($user->project_completion_date)) : '' ?></td>

                                                <td width=""><?= ($user->calculated_expectedEndDateValue != '' && $user->calculated_expectedEndDateValue != '0000-00-00') ? date('d-m-Y', strtotime($user->calculated_expectedEndDateValue)) : '' ?></td>

                                                <?php
                                                $planDetails = getProjectPlanTaskValidDetails($user->project_id);
                                                $invalidTaskDetails = '';
                                                if (!empty($planDetails) && !empty($planDetails['invalid_tasks'])) {
                                                    $invalidTaskDetails = count($planDetails['invalid_tasks']);
                                                }
                                                ?>
                                                <td class="text-center"><?= $invalidTaskDetails ?></td>








                                                <td class="text-center"><?= $user->lastProgressUpdated ?></td>
                                                <td class="text-center"><?= $user->is_plan_verified ?></td>
                                                <td class="text-center"><?= $user->plan_verified_date ?></td>
                                            </tr>
                                    <?php $i++;
                                        }
                                    } ?>
                                </tbody>
                            </table>
                            <!-- </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>







    </main>

    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
    <script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
    <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script> <!-- Init js -->
    <script src="<?= base_url('assets/public/js/table-responsive.init.js'); ?>"></script>


    <script>
        setTimeout(function() {
            $(".alert-dismissable").hide();
        }, 5000);

        $(".parentInput").change(function() {
            if (this.checked) {
                console.log($(this).parents('fieldset').find('.children'));

                $(this).parents('fieldset').find('.children').attr('checked', 'checked');

                //Do stuff
            } else {
                $(this).parents('fieldset').find('.children').removeAttr('checked');

            }

        });


        $(".children").change(function() {
            if (this.checked) {
                $(this).attr('checked', 'checked');
            } else {

                $(this).removeAttr('checked');

            }
        });
    </script>






    <script type="text/javascript">
        $(function() {
            $("#agency").dataTable({
                pagingType: "simple_numbers",
                language: {
                    searchPlaceholder: "Type keywords"
                },
                dom: '<"row"<"col-md-6"B><"col-md-6 text-end"f>>t<"row"<"col-md-6"i><"col-md-6"p>>',
                buttons: [{
                    extend: 'excelHtml5',
                    text: 'Export Excel',
                    title: 'ProjectPlanStatus'
                }]
            });
        });
    </script>


    <script>
        $(".form-control").click(function() {
            $(this).parents(".bmd-form-group").siblings(".bmd-label-floating").addClass("is-focused");
        });

        $('#toggleFilter').click(function(event) {
            $('.filter_prodcuts').slideToggle();
        });
    </script>

    <script>
        $(function() {
            $("[name=agency_length]").removeClass('custom-select');
        });
    </script>

</body>

</html>