<?php $adminFlag = userPermission('tts_admin');
// echo "ss->".$adminFlag;die;
$readonly = '';
$readonlyVal = '';
$basicDisabled = '';
if (isset($adminFlag) && $adminFlag != 1) {
    $readonly = ""; //basicInformationReadOnly
    $readonlyVal = ''; //readonly
    $basicDisabled = '';
}

$statusMap = [
    1 => ['text' => 'Submitted', 'class' => 'badge-soft-primary'],       // Example badge color
    2 => ['text' => 'Approval Pending', 'class' => 'badge-soft-warning'],
    3 => ['text' => 'Approved', 'class' => 'badge-soft-success'],
    4 => ['text' => 'Rejected', 'class' => 'badge-soft-danger'],
];
?>


<div class="card-body">
    <div class="list-add-table-view mb-2">
        <!-- <div class="btn-toolbar justify-content-end mb-3">
            <button type="button" class="btn btn-primary btn-sm" id="addDesignDrawing">
                <i class="fas fa-plus"></i> Add Design & Drawing
            </button>
        </div> -->
        <table class=" table table-striped table-bordered table-sm task_table_list">
            <thead>
                <tr>
                    <th width="3%"><?= $this->lang->line('s_no') ?></th>
                    <th width="20%"><?= $this->lang->line('design_drawing_title') ?></th>
                    <th width="30%"><?= $this->lang->line('design_drawing_remark') ?></th>
                    <th width="6%"><?= $this->lang->line('design_drawing_document') ?></th>
                    <th width="15%"><?= $this->lang->line('created_date') ?></th>
                    <th width="10%"><?= $this->lang->line('status') ?></th>
                    <th scope="col" width="5%"><?= $this->lang->line('action') ?></th>
                </tr>
            </thead>
            <tbody class="project_features_rows">
                <?php if (isset($projectDesignDrawing) && !empty($projectDesignDrawing)) {
                    $i = 0;
                    foreach ($projectDesignDrawing as $DesignDrawingData) {
                        $i++; ?>
                        <tr data-rowid="<?php echo $DesignDrawingData['id']; ?>">
                            <td><span class="project_features_sr"><?php echo $i; ?> </span></td>
                            <td class="text-left"><?php echo $DesignDrawingData['design_drawing_title']; ?> </td>
                            <td class="text-left"><?php echo $DesignDrawingData['design_drawing_remark']; ?> </td>
                            <td>
                                <?php if (!empty($DesignDrawingData['design_drawing_document'])) { ?>
                                    <a href="<?php echo base_url('uploads/location_document/' . $DesignDrawingData['design_drawing_document']); ?>" target="_blank">
                                        <i class="fa fa-file-word-o" aria-hidden="true"></i>
                                    </a>
                                <?php } ?>
                            </td>
                            <td class="text-left">
                                <?php echo date('d-m-Y H:i', strtotime($DesignDrawingData['updated_on'])); ?> </td>
                            <?php
                            $status = $DesignDrawingData['design_drawing_status'];
                            // Assuming this is the numeric status (1 to 4)
                            // Default to some fallback if status is not in map
                            $statusText = $statusMap[$status]['text'] ?? 'Unknown';
                            $statusClass = $statusMap[$status]['class'] ?? 'badge-soft-secondary';
                            ?>
                            <td>
                                <span class="badge <?= $statusClass ?>">
                                    <?= $statusText ?>
                                </span>
                            </td>
                            <td>
                                <div class="flexRow">

                                    <!-- Edit Button -->
                                    <div class="input-field add_sec_txt_tool editProjectDesignDrawing" data-id="<?= $DesignDrawingData['id']; ?>"
                                        data-title="<?= htmlspecialchars($DesignDrawingData['design_drawing_title'], ENT_QUOTES); ?>"
                                        data-remark="<?= htmlspecialchars($DesignDrawingData['design_drawing_remark'], ENT_QUOTES); ?>"
                                        data-status="<?= $DesignDrawingData['design_drawing_status']; ?>">
                                        <span class="tooltips_hover relative">
                                        <i class="fas fa-edit blue-tooltip" title="Edit Design & Drawing" style="color:blue !important; cursor: pointer;"></i>
                                        </span>
                                    </div>

                                    <div class="input-field add_sec_txt_tool deleteProjectDesignDrawing">
                                        <span class=" tooltips_hover relative">
                                            <i class="viewOnly fas fa-trash-alt red-tooltip"
                                                data-placement="bottom" type="button"
                                                id="" name=""
                                                title="Delete Project Design & Drawing"
                                                style="color:red !important;"></i>
                                        </span>
                                    </div>
                                </div>
                            </td>
                        </tr>
                <?php }
                } ?>
            </tbody>
        </table>
    </div>


    <div id="designDrawingContainer">
        <div class="row design-drawing-item  mb-2 bg-cs-light">
            <div class="col-lg-12 col-sm-12 col-12">
                <div class="form-group">
                    <label class="form-label" for=" "> <?= $this->lang->line('design_drawing_title') ?></label>
                    <div class="inputFields">
                        <input type="text" class="form-control text-left" name="design_drawing_title[]" id="design_drawing_title" value="">
                        <input type="hidden" name="design_drawing_id[]" id="design_drawing_id" value="">

                    </div>
                </div>
                <!-- ./form-group -->
            </div>
            <!-- ./col -->

            <div class="col-lg-12 col-sm-12 col-12">
                <div class="form-group">
                    <label class="form-label" for=" "> <?= $this->lang->line('design_drawing_remark') ?></label>
                    <div class="inputFields">
                        <textarea class="form-control" name="design_drawing_remark[]" id="design_drawing_remark" rows="3"></textarea>
                    </div>
                </div>
                <!-- ./form-group -->
            </div>
            <!-- ./col -->
            <div class="col-lg-4 col-sm-6 col-12">
                <div class="form-group">
                    <label class="form-label" for=" "> <?= $this->lang->line('design_drawing_document') ?></label>
                    <div class="inputFields">
                        <input class="form-control <?= $readonly; ?>" type="file" id="design_drawing_document" name="design_drawing_document[]" accept=".pdf,.docx,.jpg,.jpeg,.png">
                        <small>Note: Design &amp; Drawing files must be uploaded in <b>.dwg</b> format.</small>
                    </div>
                </div>
                <!-- ./form-group -->
            </div>
            <!-- ./col -->

            <div class="col-lg-4 col-sm-6 col-12">
                <div class="form-group">
                    <label class="form-label" for=" "> <?= $this->lang->line('design_drawing_status') ?></label>
                    <div class="inputFields">
                        <select class="form-control"
                            name="design_drawing_status[]" id="design_drawing_status">
                            <option value="">--<?= $this->lang->line('design_drawing_status') ?>--</option>
                            <option value="1">Submitted</option>
                            <option value="2">Approval Pending</option>
                            <option value="3">Approved</option>
                            <option value="4">Rejected</option>
                        </select>
                    </div>
                </div>
                <!-- ./form-group -->
            </div>
            <!-- ./col -->
              <div class="btn-toolbar justify-content-end mt-4" id="UpdateDesignDrawingdiv" style="display:none">
                    <button type="button" class="btn btn-primary btn-sm" id="UpdateDesignDrawing" name="UpdateDesignDrawing">
                        Update Design & Drawing
                    </button>
                </div>

            <!-- Your fields here (as in your original HTML) -->
        </div>
    </div>
</div>