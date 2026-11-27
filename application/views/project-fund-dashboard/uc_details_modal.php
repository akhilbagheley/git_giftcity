<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Project Details</h5>
    </div>

    <div class="card-body">
        <div class="row mb-2">
            <div class="col-md-4"><strong>Project Name:</strong></div>
            <div class="col-md-8"><?= !empty($ProjectDetailsData->project_title) ? $ProjectDetailsData->project_title : '' ?>
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-md-4"><strong>Department:</strong></div>
            <div class="col-md-8"><?= !empty($ProjectDetailsData->department_name) ? $ProjectDetailsData->department_name : '' ?>
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-md-4"><strong>Agency:</strong></div>
            <div class="col-md-8"><?= !empty($ProjectDetailsData->agency_name) ? $ProjectDetailsData->agency_name : '' ?></div>
        </div>

        <hr>

        <!-- <div class="row mb-2">
            <div class="col-md-4"><strong>Sanctioned Amount:</strong></div>
            <div class="col-md-8">₹ 12,00,000</div>
        </div>

        <div class="row mb-2">
            <div class="col-md-4"><strong>Demand Raised:</strong></div>
            <div class="col-md-8">₹ 8,00,000</div>
        </div>

        <div class="row mb-2">
            <div class="col-md-4"><strong>Demand Processed:</strong></div>
            <div class="col-md-8">₹ 5,00,000</div>
        </div>

        <div class="row mb-2">
            <div class="col-md-4"><strong>UC Amount Submitted:</strong></div>
            <div class="col-md-8">₹ 4,00,000</div>
        </div>

        <div class="row">
            <div class="col-md-4"><strong>Pending UC Amount:</strong></div>
            <div class="col-md-8 text-danger font-weight-bold">
                ₹ 1,00,000
            </div> -->
    </div>
</div>
</div>


<table id="demandProcessUCTable" class="table-bordered table">
    <thead>
        <tr>
            <th>Sr. No.</th>
            <th>UC Relase Amount</th>
            <th>UC Relase Date</th>
            <th>Document</th>
            <th>Remark</th>

        </tr>
    </thead>
    <tbody>
        <?php if (!empty($ProjectUCData)) {
            $i = 1;
            foreach ($ProjectUCData as $row) { ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= $row->uc_amount ?></td>
                    <td><?= !empty($row->uc_date) ? date('d-m-Y', strtotime($row->uc_date)) : '' ?></td>
                    <td> <?php if (!empty($row->uc_document)) { ?>
                            <div class="tbl-btn-toolbar tooltip-toolbar">
                                <a href="<?= base_url('uploads/project_document/' . $row->uc_document); ?>" data-title="View Documents" target="_blank" class="btn-icon scroll__up_bt text-primary tooltip-text">
                                    <i class="fa fa-file-pdf text-danger"></i>
                                </a>
                            </div>
                        <?php } ?>
                    </td>
                    <td><?= $row->remark; ?></td>
                </tr>
        <?php }
        } ?>
    </tbody>
</table>