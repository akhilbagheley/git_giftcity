<?php 

$statusMap = [
    1 => ['text' => 'Submitted', 'class' => 'badge-soft-primary'],       // Example badge color
    2 => ['text' => 'Approval Pending', 'class' => 'badge-soft-warning'],
    3 => ['text' => 'Approved', 'class' => 'badge-soft-success'],
    4 => ['text' => 'Rejected', 'class' => 'badge-soft-danger'],
];
?>

<table class=" table table-striped table-bordered table-sm task_table_list">
            <thead>
                <tr>
                    <th width="3%"><?= $this->lang->line('s_no') ?></th>
                    <th width="20%"><?= $this->lang->line('design_drawing_title') ?></th>
                    <th width="30%"><?= $this->lang->line('design_drawing_remark') ?></th>
                    <th width="6%"><?= $this->lang->line('design_drawing_document') ?></th>
                    <th width="15%"><?= $this->lang->line('created_date') ?></th>
                    <th width="10%"><?= $this->lang->line('status') ?></th>
                </tr>
            </thead>
            <tbody class="project_features_rows">
                <?php if (isset($projectDesignDrawing) && !empty($projectDesignDrawing)) {
                    $i = 0;
                    foreach ($projectDesignDrawing as $DesignDrawingData) {
                        $i++; ?>
                        <tr data-rowid="<?php echo $DesignDrawingData->id; ?>">
                            <td><span class="project_features_sr"><?php echo $i; ?> </span></td>
                            <td class="text-left"><?php echo $DesignDrawingData->design_drawing_title; ?> </td>
                            <td class="text-left"><?php echo $DesignDrawingData->design_drawing_remark; ?> </td>
                            <td>
                                <?php if (!empty($DesignDrawingData->design_drawing_document)) { ?>
                                    <a href="<?php echo base_url('uploads/location_document/' . $DesignDrawingData->design_drawing_document); ?>" target="_blank">
                                        <i class="fa fa-file-word-o" aria-hidden="true"></i>
                                    </a>
                                <?php } ?>
                            </td>
                            <td class="text-left">
                                <?php echo date('d-m-Y H:i', strtotime($DesignDrawingData->updated_on)); ?> </td>
                            <?php
                            $status = $DesignDrawingData->design_drawing_status;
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
                           
                        </tr>
                <?php }
                } ?>
            </tbody>
        </table>