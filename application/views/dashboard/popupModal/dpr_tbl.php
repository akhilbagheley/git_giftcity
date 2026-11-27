<div class="mobile-table-view">
<table class="datatable table table-striped table-bordered dataTable no-footer PopupTableDpr" id="PopupTableDprTbl">
    <thead class="thead-dark">
        <?php if ($whichpopup == 'under_preparation') { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>Department Name</th>
                <th>Executing Department Name</th>
                <th>DPR Start Date</th>
                <th>Under Preparation</th>
            </tr>
        <?php } ?>

        <?php if ($whichpopup == 'prepared') { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>Department Name</th>
                <th>Executing Department Name</th>
                <th>DPR Start Date</th>
                <th>DPR Completion Date</th>
                <th>Documents</th>

            </tr>
        <?php } ?>

        <?php if ($whichpopup == 'tendor_without_dpr') { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>Department Name</th>
                <th>Executing Department Name</th>
                <th>Tender Without DPR</th>
            </tr>
        <?php } ?>

        <?php if ($whichpopup == 'dpr_not_required') { ?>
            <tr>
                <th>S.No.</th>
                <th>Project Name</th>
                <th>Department Name</th>
                <th>Executing Department Name</th>
                <th>DPR Not Required</th>
            </tr>
        <?php } ?>


    </thead>
    <tbody>

        <?php if ($whichpopup == 'under_preparation') {
            if (!empty($dprArr)) {
                $i = 1;
                foreach ($dprArr as $dprData) { ?>
                    <tr>
                        <td><?= $i; ?></td><!-- S.No. -->
                        <td><a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($dprData->project_id)) ?>"
                                target="_blank"
                                onclick="setProjectAndRunFunctions(<?= $dprData->project_id; ?>);">
                                <?= $dprData->project_title; ?>
                            </a></td><!-- Project Name-->
                        <td><?= $dprData->agency_name ?></td> <!-- Department Name -->
                        <td><?= isset($dprData->executing_agency_id, $budgetMapping[$dprData->executing_agency_id]) && $dprData->executing_agency_id !== null
                                ? $budgetMapping[$dprData->executing_agency_id]
                                : ''; ?>
                        </td><!-- Executing Department Name-->
                        <td><?= (!empty($dprData->pro_start_date))
                                ? date('d-m-Y', strtotime($dprData->pro_start_date))
                                : '-' ?></td><!-- DPR Start Date -->
                        <td>Yes</td><!-- Under Preparation -->
                    </tr>
                <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="6" class="text-center">No Data Found</td>
                </tr>
        <?php
            }
        } ?>

        <?php if ($whichpopup == 'prepared') {
            if (!empty($dprArr)) {
                $i = 1;
                foreach ($dprArr as $dprData) { ?>
                    <tr>
                        <td><?= $i; ?></td><!-- S.No. -->
                        <td><a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($dprData->project_id)) ?>"
                                target="_blank"
                                onclick="setProjectAndRunFunctions(<?= $dprData->project_id; ?>);">
                                <?= $dprData->project_title; ?>
                            </a></td><!-- Project Name-->
                        <td><?= $dprData->agency_name ?></td> <!-- Department Name -->
                        <td><?= isset($dprData->executing_agency_id, $budgetMapping[$dprData->executing_agency_id]) && $dprData->executing_agency_id !== null
                                ? $budgetMapping[$dprData->executing_agency_id]
                                : ''; ?>
                        </td><!-- Executing Department Name-->
                        <td><?= (!empty($dprData->pro_start_date))
                                ? date('d-m-Y', strtotime($dprData->pro_start_date))
                                : '-' ?></td><!-- DPR Start Date -->
                        <td><?= (!empty($dprData->pro_completion_date))
                                ? date('d-m-Y', strtotime($dprData->pro_completion_date))
                                : '-' ?></td>
                        </td><!-- DPR Completion Date -->
                        <td>
                            <?php if (!empty($dprImagesArr)) {
                                foreach ($dprImagesArr as $dprImgData) {
                                    if ($dprImgData->project_id == $dprData->project_id && $dprImgData->doc_field_name == 'pro_detail_doc') {
                                        $ext = pathinfo($dprImgData->doc_field_value, PATHINFO_EXTENSION);
                                        $label = ucfirst(str_replace('_', ' ', $dprImgData->doc_field_name));
                                        if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif'])) {
                                            echo "<img src='" . base_url($dprImgData->doc_field_value) . "' alt='$label' style='max-width:200px;'><br>";
                                        } elseif (strtolower($ext) === 'pdf') {
                                            echo "<a href='" . base_url($dprImgData->doc_field_value) . "' target='_blank'>View PDF</a><br>";
                                        } else {
                                            echo "<a href='" . base_url($dprImgData->doc_field_value) . "' target='_blank'>Download File</a><br>";
                                        }
                                    }
                                }
                            }
                            ?></td><!-- Documents -->
                    </tr>
                <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="7" class="text-center">No Data Found</td>
                </tr>
        <?php
            }
        } ?>

        <?php if ($whichpopup == 'tendor_without_dpr') {
            if (!empty($dprArr)) {
                $i = 1;
                foreach ($dprArr as $dprData) { ?>
                    <tr>
                        <td><?= $i; ?></td><!-- S.No. -->
                        <td><a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($dprData->project_id)) ?>"
                                target="_blank"
                                onclick="setProjectAndRunFunctions(<?= $dprData->project_id; ?>);">
                                <?= $dprData->project_title; ?>
                            </a></td><!-- Project Name-->
                        <td><?= $dprData->agency_name ?></td> <!-- Department Name -->
                        <td><?= isset($dprData->executing_agency_id, $budgetMapping[$dprData->executing_agency_id]) && $dprData->executing_agency_id !== null
                                ? $budgetMapping[$dprData->executing_agency_id]
                                : ''; ?>
                        </td><!-- Executing Department Name-->
                        <td>Yes</td><!-- Tender Without DPR -->
                    </tr>
                <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="5" class="text-center">No Data Found</td>
                </tr>
        <?php
            }
        } ?>

        <?php if ($whichpopup == 'dpr_not_required') {
            if (!empty($dprArr)) {
                $i = 1;
                foreach ($dprArr as $dprData) { ?>
                    <tr>
                        <td><?= $i; ?></td><!-- S.No. -->
                        <td><a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($dprData->project_id)) ?>"
                                target="_blank"
                                onclick="setProjectAndRunFunctions(<?= $dprData->project_id; ?>);">
                                <?= $dprData->project_title; ?>
                            </a></td><!-- Project Name-->
                        <td><?= $dprData->agency_name ?></td> <!-- Department Name -->
                        <td><?= isset($dprData->executing_agency_id, $budgetMapping[$dprData->executing_agency_id]) && $dprData->executing_agency_id !== null
                                ? $budgetMapping[$dprData->executing_agency_id]
                                : ''; ?>
                        </td><!-- Executing Department Name-->
                        <td>Yes</td><!-- DPR Not Required -->
                    </tr>
                <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="5" class="text-center">No Data Found</td>
                </tr>
        <?php
            }
        } ?>

    </tbody>
</table>
</div>
