<?php if ($type == 'both') { ?>
    <div class="list-view-card">
        <div class="list-header-card">
            <h3 class="list-card-title">Project Demand Amounts</h3>
            <div class="count-view-card">
                <p class="label-text m-0">Total Selected Projects <span class="count-text"><?= count($projects) ?></span></p>
            </div>
        </div>
        <div class="list-card-body">
            <div class="grid-view-tbl">
                <table class="table table-bordered table-striped mb-0">
                    <thead class="thead-dark">
                        <tr>
                            <th width="40%">Project Name</th>
                            <th width="30%">Demand Amount (INR)</th>
                            <th width="30%">Process Amount (INR)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($projects as $p) { ?>
                            <tr>
                                <!-- Project Name -->
                                <td>
                                    <?= htmlspecialchars($p->project_title) ?>
                                    <input type="hidden" name="project_wise_fund_demand_process_id[]" value="<?= $p->id ?>">
                                    <input type="hidden" name="project_ids_selected[]" value="<?= $p->project_id ?>">
                                </td>

                                <!-- Demand Amount (readonly) -->
                                <td>
                                    <input type="text" class="form-control project_demand_amount"
                                        name="project_demand_amount[<?= $p->project_id ?>]"
                                        value="<?= isset($p->project_demand_amount) ? $p->project_demand_amount : '' ?>"
                                        placeholder="Enter Process Amount"
                                        onkeypress="onlynumeric(event)"
                                        onkeyup="calculateTotalDemand(this)"
                                        required>
                                </td>

                                <!-- Process Amount (input) -->
                                <td>
                                    <input type="text" class="form-control project_process_amount"
                                        name="project_process_amount[<?= $p->project_id ?>]"
                                        value="<?= isset($p->project_process_amount) ? $p->project_process_amount : '' ?>"
                                        placeholder="Enter Process Amount"
                                        onkeypress="onlynumeric(event)"
                                        onkeyup="calculateTotalProcess(this)"
                                        required>
                                    <div class="invalid-feedback">Please enter process amount.</div>
                                </td>
                            </tr>
                        <?php } ?>
                        <!--========================================= Add New Project ================================== -->
                        <?php
                        if (isset($NewprojectsAdded) && !empty($NewprojectsAdded)) {
                            foreach ($NewprojectsAdded as $pData) { ?>
                                <tr>
                                    <!-- Project Name -->
                                    <td>
                                        <?= htmlspecialchars($pData->project_title) ?>
                                        <input type="hidden" name="project_wise_fund_demand_process_id[]" value="">
                                        <input type="hidden" name="project_ids_selected[]" value="<?= $pData->project_id ?>">
                                    </td>

                                    <!-- Demand Amount (readonly) -->
                                    <td>
                                        <input type="text" class="form-control project_demand_amount"
                                            name="project_demand_amount[<?= $pData->project_id ?>]"
                                            value=""
                                            placeholder="Enter Process Amount"
                                            onkeypress="onlynumeric(event)"
                                            onkeyup="calculateTotalDemand(this)"
                                            required>
                                    </td>

                                    <!-- Process Amount (input) -->
                                    <td>
                                        <input type="text" class="form-control project_process_amount"
                                            name="project_process_amount[<?= $pData->project_id ?>]"
                                            value=""
                                            placeholder="Enter Process Amount"
                                            onkeypress="onlynumeric(event)"
                                            onkeyup="calculateTotalProcess(this)"
                                            required>
                                        <div class="invalid-feedback">Please enter process amount.</div>
                                    </td>
                                </tr>


                        <?php }  } ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php
} else if ($type == 'FUND_DEMAND_ONLY_ADD') { ?>

    <div class="list-view-card">
        <div class="list-header-card">
            <h3 class="list-card-title">Project Demand Amounts</h3>
            <div class="count-view-card">
                <p class="label-text m-0">Total Selected Projects <span class="count-text"><?= count($projects) ?></span></p>
            </div>
        </div>
        <div class="list-card-body">
            <div class="grid-view-tbl">
                <table class="table table-bordered table-striped mb-0">
                    <thead class="thead-dark">
                        <tr>
                            <th width="40%">Project Name</th>
                            <th width="30%">Demand Amount (INR)</th>

                        </tr>
                    </thead>
                    <tbody>


                        <?php foreach ($projects as $p) { ?>
                            <tr>
                                <!-- Project Name -->
                                <td>
                                    <?= htmlspecialchars($p->project_title) ?>
                                    <input type="hidden" name="project_wise_fund_demand_process_id[]" value="<?= $p->id ?>">
                                    <input type="hidden" name="project_ids_selected[]" value="<?= $p->project_id ?>">
                                </td>

                                <!-- Demand Amount (readonly) -->
                                <td>
                                    <input type="text" class="form-control project_demand_amount"
                                        name="project_demand_amount[<?= $p->project_id ?>]"
                                        value="<?= isset($p->project_demand_amount) ? $p->project_demand_amount : '' ?>"
                                        placeholder="Enter Process Amount"
                                        onkeypress="onlynumeric(event)"
                                        onkeyup="calculateTotalDemand(this)"
                                        required>
                                </td>


                            </tr>
                        <?php } ?>
                        <!--========================================= Add New Project ================================== -->
                        <?php
                        if (isset($NewprojectsAdded) && !empty($NewprojectsAdded)) {
                            foreach ($NewprojectsAdded as $pData) { ?>
                                <tr>
                                    <!-- Project Name -->
                                    <td>
                                        <?= htmlspecialchars($pData->project_title) ?>
                                        <input type="hidden" name="project_wise_fund_demand_process_id[]" value="">
                                        <input type="hidden" name="project_ids_selected[]" value="<?= $pData->project_id ?>">
                                    </td>

                                    <!-- Demand Amount (readonly) -->
                                    <td>
                                        <input type="text" class="form-control project_demand_amount"
                                            name="project_demand_amount[<?= $pData->project_id ?>]"
                                            value=""
                                            placeholder="Enter Process Amount"
                                            onkeypress="onlynumeric(event)"
                                            onkeyup="calculateTotalDemand(this)"
                                            required>
                                    </td>


                                </tr>
                        <?php }
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


<?php } else { ?>
    <div class="list-view-card">
        <div class="list-header-card">
            <h3 class="list-card-title">Project Demand Amounts</h3>
            <div class="count-view-card">
                <p class="label-text m-0">Total Selected Projects <span class="count-text"><?= count($projects) ?></span></p>
            </div>
        </div>
        <div class="list-card-body">
            <div class="grid-view-tbl">
                <table class="table table-bordered table-striped mb-0">
                    <thead class="thead-dark">
                        <tr>
                            <th width="40%">Project Name</th>
                            <th width="30%">Demand Amount (INR)</th>
                            <th width="30%">Process Amount (INR)</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php foreach ($projects as $p) { ?>
                            <tr>
                                <!-- Project Name -->
                                <td>
                                    <?= htmlspecialchars($p->project_title) ?>
                                    <input type="hidden" name="project_wise_fund_demand_process_id[]" value="<?= $p->id ?>">
                                    <input type="hidden" name="project_ids_selected[]" value="<?= $p->project_id ?>">
                                </td>
                                <!-- Demand Amount (readonly) -->
                                <td>
                                    <div class="form-control"><?= isset($p->project_demand_amount) ? $p->project_demand_amount : '' ?></div>
                                    <input type="hidden" name="project_demand_amount[<?= $p->id ?>]"
                                        value="<?= isset($p->project_demand_amount) ? $p->project_demand_amount : '' ?>">
                                </td>
                                <!-- Process Amount (input) -->
                                <td>
                                    <input type="text" class="form-control project_process_amount"
                                        name="project_process_amount[<?= $p->id ?>]"
                                        value="<?= isset($p->project_process_amount) ? $p->project_process_amount : '' ?>"
                                        placeholder="Enter Process Amount"
                                        onkeypress="onlynumeric(event)"
                                        onkeyup="calculateTotalProcess(this)"
                                        required>
                                    <div class="invalid-feedback">Please enter process amount.</div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


<?php } ?>