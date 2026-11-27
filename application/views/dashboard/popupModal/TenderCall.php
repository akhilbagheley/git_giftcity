<ul class="nav nav-tabs dash-tabs" id="myTab" role="tablist">
    <?php if (!empty($tenderCallArr)) {
        $savedCnt = 0;
        $ordinals = [
            "First",
            "Second",
            "Third",
            "Fourth",
            "Fifth",
            "Sixth",
            "Seventh",
            "Eighth",
            "Ninth",
            "Tenth",
            "Eleventh",
            "Twelfth",
            "Thirteenth",
            "Fourteenth",
            "Fifteenth",
            "Sixteenth",
            "Seventeenth",
            "Eighteenth",
            "Nineteenth",
            "Twentieth",
            "Twenty-First",
            "Twenty-Second",
            "Twenty-Third",
            "Twenty-Fourth",
            "Twenty-Fifth",
            "Twenty-Sixth",
            "Twenty-Seventh",
            "Twenty-Eighth",
            "Twenty-Ninth",
            "Thirtieth"
        ];
        foreach ($tenderCallArr as $index => $tenderCallData) {
            $classActive = ($index == 0) ? "active" : ""; // Set active class for the first tab
    ?>
            <li class="nav-item" role="presentation" >
                <a class="nav-link <?= $classActive; ?>" id="tab-<?= $index; ?>" style="background-color: #a4b8ee;" data-toggle="tab" href="#content-<?= $index; ?>" role="tab" aria-controls="content-<?= $index; ?>" aria-selected="<?= ($index == 0) ? "true" : "false"; ?>">
                    <?= $ordinals[$savedCnt]; ?> Call
                </a>
            </li>
    <?php $savedCnt++;
        }
    } ?>
</ul>

<div class="tab-content mt-3" id="myTabContent">
    <?php if (!empty($tenderCallArr)) {
        $savedCnt = 0;
        foreach ($tenderCallArr as $index => $tenderCallData) {
            $classActive = ($index == 0) ? "show active" : ""; // Set active class for the first tab content
    ?>
            <div class="tab-pane fade <?= $classActive; ?>" id="content-<?= $index; ?>" role="tabpanel" aria-labelledby="tab-<?= $index; ?>">
                <div class="card">
                    <div class="card-body bg-light rounded">
                        <div class="edit-summary">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="d-flex justify-content-between">
                                        <strong>Project Name:</strong>
                                        <span class="text-success"><?= $tenderCallData->project_title; ?></span>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="d-flex justify-content-between">
                                        <strong>Lead Department:</strong>
                                        <span class="text-success"><?= $tenderCallData->agency_name; ?></span>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="d-flex justify-content-between">
                                        <strong>Executing Agency:</strong>
                                        <span class="text-success"><?= $tenderCallData->agency_name; ?></span>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="d-flex justify-content-between">
                                        <strong>First Call Status:</strong>
                                        <?php if (!empty($tenderCallData->tender_successful) == 0) { ?>
                                            <span class="text-danger"><?php echo "Failed"; ?></span>
                                        <?php } else {
                                            echo "";
                                        } ?>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="d-flex justify-content-between">
                                        <strong>Tender Published Date:</strong>
                                        <span class="text-success">
                                            <?php
                                            if (!empty($tenderCallData->tender_published_date)) {
                                                echo date('d/m/Y', strtotime($tenderCallData->tender_published_date));
                                            }
                                            ?></span>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="d-flex justify-content-between">
                                        <strong>Tender Closing Date:</strong>
                                        <span class="text-success">
                                            <?php
                                            if (!empty($tenderCallData->tender_closing_date)) {
                                                echo date('d/m/Y', strtotime($tenderCallData->tender_closing_date));
                                            }
                                            ?></span>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="d-flex justify-content-between">
                                        <strong>Tender Published Document:</strong>
                                    </div>
                                    <?php
                                    if (!empty($tenderImgKeyValArr)) {
                                        foreach ($tenderImgKeyValArr as $key => $valueArr) {
                                            if ($key == $tenderCallData->id && array_key_exists('tender_published_doc_arr', $valueArr)) {
                                                $imgCount = 1;
                                                $pdfCount = 1;
                                                $fileCount = 1; // For other file types if needed

                                                foreach ($valueArr['tender_published_doc_arr'] as $docUrl) {
                                                    $ext = pathinfo($docUrl, PATHINFO_EXTENSION);
                                                    $ext = strtolower($ext); // Make extension lowercase

                                                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                                                        echo "<a href='" . $docUrl . "' target='_blank'>Image " . $imgCount . "</a><br>";
                                                        $imgCount++;
                                                    } elseif ($ext === 'pdf') {
                                                        echo "<a href='" . $docUrl . "' target='_blank'>PDF " . $pdfCount . "</a><br>";
                                                        $pdfCount++;
                                                    } else {
                                                        echo "<a href='" . $docUrl . "' target='_blank'>File " . $fileCount . "</a><br>";
                                                        $fileCount++;
                                                    }
                                                }
                                            }
                                        }
                                    }
                                    ?>


                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="d-flex justify-content-between">
                                        <strong>Technical Evaluation Date:</strong>
                                        <span class="text-success">
                                            <?php
                                            if (!empty($tenderCallData->technical_evaluation_date)) {
                                                echo date('d/m/Y', strtotime($tenderCallData->technical_evaluation_date));
                                            }
                                            ?></span>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="d-flex justify-content-between">
                                        <strong>Financial Evaluation Date:</strong>
                                        <span class="text-success">
                                            <?php
                                            if (!empty($tenderCallData->financial_evaluation_date)) {
                                                echo date('d/m/Y', strtotime($tenderCallData->financial_evaluation_date));
                                            }
                                            ?></span>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="d-flex justify-content-between">
                                        <strong>Financial Sanction Date:</strong>
                                        <span class="text-success">
                                            <?php
                                            if (!empty($tenderCallData->financial_sanction_date)) {
                                                echo date('d/m/Y', strtotime($tenderCallData->financial_sanction_date));
                                            }
                                            ?></span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex justify-content-between">
                                        <strong>Financial Sanction Document:</strong>
                                        <span class="text-success"></span>
                                    </div>
                                    <?php
                                    if (!empty($tenderImgKeyValArr)) {
                                        foreach ($tenderImgKeyValArr as $key => $valueArr) {
                                            if ($key == $tenderCallData->id && array_key_exists('financial_doc_arr', $valueArr)) {
                                                $imgCount = 1;
                                                $pdfCount = 1;
                                                $fileCount = 1; // For other file types if needed

                                                foreach ($valueArr['financial_doc_arr'] as $docUrl) {
                                                    $ext = pathinfo($docUrl, PATHINFO_EXTENSION);
                                                    $ext = strtolower($ext); // Make extension lowercase

                                                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                                                        echo "<a href='" . $docUrl . "' target='_blank'>Image " . $imgCount . "</a><br>";
                                                        $imgCount++;
                                                    } elseif ($ext === 'pdf') {
                                                        echo "<a href='" . $docUrl . "' target='_blank'>PDF " . $pdfCount . "</a><br>";
                                                        $pdfCount++;
                                                    } else {
                                                        echo "<a href='" . $docUrl . "' target='_blank'>File " . $fileCount . "</a><br>";
                                                        $fileCount++;
                                                    }
                                                }
                                            }
                                        }
                                    }
                                    ?>

                                </div>
                                <div class="col-md-12">
                                    <div class="d-block ">
                                        <strong>Reason:</strong>
                                        <?php
                                        if (!empty($tenderCallData->tender_reason) && $tenderCallData->tender_reason != "") {
                                            echo ($tenderCallData->tender_reason);
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <?php $savedCnt++;
        }
    } ?>
</div>