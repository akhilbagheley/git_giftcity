<div class="card-body">
    <div class="list-add-table-view table-responsive">
        <table class="table table-striped table-bordered task_table_list project_kpi_table table-sm mb-2">
            <thead class="text-left col-md-12">
                <tr>
                    <th scope="col" style="width: 4%;"><?= $this->lang->line('s_no') ?></th>
                    <th scope="col" style="width: 50%;"><?= $this->lang->line('kpi') ?></th>
                    <th scope="col" style="width: 10%;"><?= $this->lang->line('target_kpi') ?></th>
                    <th scope="col" style="width: 10%;"><?= $this->lang->line('achieved_kpi') ?></th>
                    <th scope="col" style="width: 10%;"><?= $this->lang->line('last_7_days_achieved_kpi') ?></th>
                    <th scope="col" style="width: 10%;"><?= $this->lang->line('achieved_percentage') ?>(%)</th>
                    <th scope="col" style="width: 10%;"><?= $this->lang->line('last_updated') ?></th>
                    <th scope="col" style="width: 10%;"><?= $this->lang->line('action') ?></th>

                </tr>
            </thead>

            <tbody class="project_kpi_rows" id="project_kpi_rows">

                <?php
                if (isset($projectKpi) && count($projectKpi) > 0) {
                    $cnt = 0;
                    foreach ($projectKpi as $projectKpiData) {
                        if ($projectKpiData['kpi_name'] != '') {
                            $cnt++; ?>
                            <tr class="tr_rowKpi" data-rowid="<?php echo $projectKpiData['id']; ?>">
                                <td><?= $cnt; ?></td>
                                <td><?= $projectKpiData['kpi_name']; ?></td>
                                <td><?= $projectKpiData['kpi_target']; ?></td>
                                <td><?= $projectKpiData['kpi_achieved']; ?></td>
                                <td><?= $projectKpiData['last_7_days_achieved_kpi']; ?></td>
                                <td><?= $projectKpiData['kpi_achieved_percent']; ?></td>
                                <td><?= date('d-m-Y H:i', strtotime($projectKpiData['updated_on'])); ?></td>
                                <td>
                                    <div class="action-btn-ic ">
                                        <a class="text-primary updatekpiBtn d-none" href="javascript:void(0)" data-kpi_id="<?= $projectKpiData['id']; ?>"
                                            data-kpi_name="<?= $projectKpiData['kpi_name']; ?>"
                                            data-kpi_target="<?= $projectKpiData['kpi_target']; ?>"
                                            data-kpi_achieved="<?= $projectKpiData['kpi_achieved']; ?>"
                                            data-last_7_days_achieved_kpi="<?= $projectKpiData['last_7_days_achieved_kpi']; ?>"
                                            data-kpi_achieved_percent="<?= $projectKpiData['kpi_achieved_percent']; ?>">
                                            <i class="fas fa-pencil-alt"></i>Edit </a>

                                        <a class="text-warning editkpiBtn" href="javascript:void(0)" data-kpi_id="<?= $projectKpiData['id']; ?>"
                                            data-kpi_name="<?= $projectKpiData['kpi_name']; ?>"
                                            data-kpi_target="<?= $projectKpiData['kpi_target']; ?>"
                                            data-kpi_achieved="<?= $projectKpiData['kpi_achieved']; ?>"
                                            data-last_7_days_achieved_kpi="<?= $projectKpiData['last_7_days_achieved_kpi']; ?>"
                                            data-kpi_achieved_percent="<?= $projectKpiData['kpi_achieved_percent']; ?>">
                                            <i class="fas fa-edit"></i>Update
                                        </a>
                                        <a class="text-danger deletekpiRow" href="javascript:void(0)">
                                            <i class="fas fa-trash-alt"></i> Remove
                                        </a>
                                    </div>




                                    <!-- <div class="input-field add_sec_txt_tool deletekpiRow">
                                <span class="tooltips_hover relative">
                                    <i class="viewOnly fas fa-trash-alt red-tooltip"
                                        data-placement="bottom" type="button"
                                        title="Delete Document"
                                        style="color:red !important;"></i>
                                </span>
                            </div> -->

                                </td>

                                <!-- <td>
                            <div class="input-field add_sec_txt_tool deleteProjectDocumentRow">
                                <span class="tooltips_hover relative">
                                    <i class="viewOnly fas fa-trash-alt red-tooltip"
                                        data-placement="bottom" type="button"
                                        title="Delete Document"
                                        style="color:red !important;"></i>
                                </span>
                            </div>
                        </td> -->
                            </tr>
                    <?php }
                    } ?>
                <?php } ?>

            </tbody>
        </table>
    </div>

    <div class="card custom-card simhasth-c">
        <div class="card-header p-2">
            <h2 class="card-title"><?= $this->lang->line('kpi_add') ?></h2>
        </div>
        <div class="card-body p-2 form-layout edit-form">
            <div class="row">
                <div class="form-group col-lg-12" id="kpi_name_div">
                    <label for="kpi_name"><?= $this->lang->line('kpi') ?></label>
                    <textarea class="form-control" name="kpi_name" id="kpi_name" rows="3"></textarea>
                    <input type="hidden" name="action_kpi" id="action_kpi" value="Add Kpi" />
                    <input type="hidden" name="kpi_id" id="kpi_id" value="" />
                </div>
                <div class="form-group col-lg-4 col-sm-6 col-12" id="target_kpi_div">
                    <label for="kpi_target"><?= $this->lang->line('target_kpi') ?></label>
                    <input type="text" class="form-control" name="kpi_target" id="kpi_target">
                </div>
                <div class="form-group col-lg-4 col-sm-6 col-12 d-none" id="last_7_days_achieved_kpi_div">
                    <label for="last_7_days_achieved_kpi"><?= $this->lang->line('last_7_days_achieved_kpi') ?></label>
                    <input type="text" class="form-control" name="last_7_days_achieved_kpi" id="last_7_days_achieved_kpi">
                </div>
                <div class="form-group col-lg-4 col-sm-6 col-12 d-none" id="achieved_kpi_div">
                    <label for="kpi_achieved"><?= $this->lang->line('achieved_kpi') ?></label>
                    <input type="text" class="form-control" name="kpi_achieved" id="kpi_achieved">
                </div>
                <div class="form-group col-lg-4 col-sm-6 col-12 d-none" id="achieved_percentage_div">
                    <label for="kpi_achieved_percent"><?= $this->lang->line('achieved_percentage') ?></label>
                    <input type="text" class="form-control" name="kpi_achieved_percent" id="kpi_achieved_percent">
                </div>
                <?php if (isset($project) && !empty($project)) { ?>
                    <div class="col-md-12">
                        <div class="btn-toolbar justify-content-end">
                            <button type="button" id="submitKpi" class="btn btn-primary">Submit KPI</button>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>


</div>