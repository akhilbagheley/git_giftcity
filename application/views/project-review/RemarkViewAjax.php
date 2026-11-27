<?php 

$edit_review_remark = userPermission('edit_review_remark');
$delete_review_remark = userPermission('delete_review_remark');

?>
<ul class="timeline">
    <?php if (isset($remarkList) && !empty($remarkList)) {
        foreach ($remarkList as $key => $remark) {   ?>
            <li>
                <div class="timeline-panel-remark">
                    <p><?= $remark->remark; ?></p>
                    <div class="timeline-remark-time">
                        <span class="date-timeline-remark"><i class="fas fa-calendar-alt remark-icon"></i> <?= date('d-m-Y h:i:s', strtotime($remark->created_on)) ?> </span>
                        <span class="timeline-auth-remark"><i class="fas fa-user remark-icon"></i><?= getUserNameById($remark->created_by) ?> </span>
                    </div>
                </div>
                <div class="act-toolbar">
                    <?php if($delete_review_remark){?>
                        <span class="icon-bt delete-ic" id="deleteReviewRemark" data-review_id="<?=$remark->review_id?>">
                            <i class="fa fa-trash"></i> Delete
                        </span>
                    <?php }?>
                    <?php if($edit_review_remark){?>
                        <span class="icon-bt edit-ic" id="editReviewRemark" data-review_id="<?=$remark->review_id?>">
                            <i class="fa fa-edit"></i> Edit
                        </span>
                    <?php }?>

                </div>
            </li>
    <?php }
    } else {
        echo "<li>no record found!!</li>";
    }
    ?>
</ul>