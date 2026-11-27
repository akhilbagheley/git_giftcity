<style>
.revision-history-scroll {
    max-height: 165px;
    overflow-y: auto;
    overflow-x: auto;
}

.revision-history-scroll thead th {
    position: sticky;
    top: 0;
    z-index: 2;
    background: #f8f9fa;
}

</style>
<div class="modal-header">

    <h5 class="modal-title"><?= $modal_title; ?></h5>

    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>

</div>


<?php if (!empty($project_revisions)) { ?>

    <div class="card-body p-2 pb-0">
        <div class="col-12">
            <label class="form-label text-primary"> <strong> Revision History / संशोधित विवरण </strong> </label>
            <div class="table-responsive revision-history-scroll">
                <table class="table table-bordered table-sm mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Rev No.</th>
                            <th>Revision Type</th>
                            <th>Revised Date</th>
                            <th>Base Amount</th>
                            <th>GST Amount</th>
                            <th>Total Amount</th>
                            <th>Remark</th>
                            <th>Document</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($project_revisions as $rev) { ?>
                            <tr>
                                <td>v<?= htmlspecialchars($rev->revision_number ?? ''); ?></td>

                                <td>
                                    <?= ucfirst(htmlspecialchars($rev->revision_type ?? '')); ?>
                                </td>

                                <td>
                                    <?= !empty($rev->sanction_date)
                                        ? date('d-m-Y', strtotime($rev->sanction_date))
                                        : '-'; ?>
                                </td>

                                <!-- Base Amount Logic -->
                                <td>
                                    <?php if (!empty($rev->amount) && is_numeric($rev->amount)) { ?>
                                        ₹<?= number_format((float)$rev->amount, 2); ?> Cr.
                                    <?php } else { ?>
                                        -
                                    <?php } ?>
                                </td>

                                <!-- GST Amount Logic -->
                                <td>
                                    <?php if (!empty($rev->gst_amount) && is_numeric($rev->gst_amount)) { ?>
                                        ₹<?= number_format((float)$rev->gst_amount, 2); ?>
                                    <?php } else { ?>
                                        -
                                    <?php } ?>
                                </td>

                                <!-- Total Amount Logic -->
                                <td>
                                    <strong>
                                        <?php if (!empty($rev->total_amount) && is_numeric($rev->total_amount)) { ?>
                                            ₹<?= number_format((float)$rev->total_amount, 2); ?>
                                        <?php } else { ?>
                                            -
                                        <?php } ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= htmlspecialchars($rev->remarks ?? ''); ?>
                                </td>
                                
                                <td class="text-center">
                                    <?php if (!empty($rev->document_path)) { ?>
                                        <a href="<?= base_url($rev->document_path); ?>"
                                        target="_blank"
                                        title="View Document"
                                        class="text-primary">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    <?php } else { ?>
                                        <span class="text-muted">-</span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

<?php } ?>
<?php 
$hide_gst_fields = (isset($revision_type) && ($revision_type == 'technical' || $revision_type == 'administrative' || $revision_type == 'simhasth_committee_revised' ||  $revision_type == 'cs_committee_revised' ||  $revision_type == 'mantri_parishad_revised' ||  $revision_type == 'sfc_efc_psc_revised')); 
?>

<form id="form_project_revision"   enctype="multipart/form-data">
    <input type="hidden" name="project_id" value="<?= $project_id; ?>">
    <input type="hidden" name="revision_type" id="rev_type" value="<?= $revision_type; ?>">
    <div class="modal-body">
        <div class="row">

            <div class="col-md-6 form-group d-none">
                <label> Revision Category </label>
                <input type="text" class="form-control" value="<?= ucfirst($revision_type); ?> Revision" readonly>
            </div>

            <div class="col-md-6 form-group">
                <label> Revised Date <span class="text-danger">*</span> </label>
                <input type="date" name="sanction_date" id="sanction_date" class="form-control" required>
            </div>

            <div class="col-md-4 form-group">
                <label> <?= $amount_label; ?> <span class="text-danger">*</span> </label>
                <input type="text" name="amount" id="rev_amount" class="form-control" onkeypress="onlynumeric(event)" required>
            </div>

            <div class="col-md-4 form-group <?= $hide_gst_fields ? 'd-none' : ''; ?>">
                <label> GST (%) </label>
                <input type="text" name="gst_percent" id="rev_gst_percent" class="form-control" value="18.00">
            </div>

            <div class="col-md-4 form-group <?= $hide_gst_fields ? 'd-none' : ''; ?>">
                <label> Total (With GST) </label>
                <input type="text" name="total_amount" id="rev_total_amount" class="form-control" readonly>
            </div>

            <div class="col-md-12 form-group">
                <label> Revision Reason / Remark <span class="text-danger">*</span> </label>
                <textarea name="remarks" id="remarks" class="form-control" rows="2" required></textarea>
            </div>

            <div class="col-md-12 form-group">
                <label> Upload Revised Authority Letter / Order </label>
                <input type="file" name="revision_doc" id="revision_doc" class="form-control">
            </div>

        </div>

    </div>


    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
            Close
        </button>
        <button type="button" id="btn_save_revision" class="btn btn-success">
            Save Revision
        </button>

    </div>

</form>