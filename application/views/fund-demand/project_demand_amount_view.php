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
                        <th width="60%">Project Name</th>
                        <th width="40%">Demand Amount (INR)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $p) { ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($p->project_title) ?>
                                <input type="hidden" name="project_ids_selected[]" value="<?= $p->project_id ?>">
                            </td>

                            <td>
                                <input type="text" class="form-control project_demand_amount" name="project_demand_amount[<?= $p->project_id ?>]" placeholder="Enter Demand Amount" onkeypress="onlynumeric(event)" onkeyup="calculateTotalDemand(this)" required>
                                <div class="invalid-feedback">Please enter amount.</div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>