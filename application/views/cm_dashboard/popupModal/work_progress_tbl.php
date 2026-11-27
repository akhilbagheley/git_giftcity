<div class="grid-view-tbl table-responsive mobile-table-view">
    <?php $ordinals = [
		" -",
		"First Call",
		"Second Call",
		"Third Call",
		"Fourth Call",
		"Fifth Call",
		"Sixth Call",
		"Seventh Call",
		"Eighth Call",
		"Ninth Call",
		"Tenth Call",
		"Eleventh Call",
		"Twelfth Call",
		"Thirteenth Call",
		"Fourteenth Call",
		"Fifteenth Call",
		"Sixteenth Call",
		"Seventeenth Call",
		"Eighteenth Call",
		"Nineteenth Call",
		"Twentieth Call",
		"Twenty-First Call",
		"Twenty-Second Call",
		"Twenty-Third Call",
		"Twenty-Fourth Call",
		"Twenty-Fifth Call",
		"Twenty-Sixth Call",
		"Twenty-Seventh Call",
		"Twenty-Eighth Call",
		"Twenty-Ninth Call",
		"Thirtieth Call"
	];

    ?>
    <table class="table table-hover table-bordered PopupTableWorkProcess" id="PopupTableWorkProcessTbl">
        <thead>
            <?php if ($whichpopup == 'vender_on_board_yes' || $whichpopup =="vendor_onboarded") { ?>
                <tr>
                    <th>S.No.</th>
                    <th>Project Name</th>
                    <th>Department Name</th>
                    <th>Executing Department Name</th>
                    <th>Vendor Name</th>
                </tr>
            <?php } ?>

            <?php if ($whichpopup == 'vender_on_board_no') { ?>
                <tr>
                    <th>S.No.</th>
                    <th>Project Name</th>
                    <th>Department Name</th>
                    <th>Executing Department Name</th>
                    <th>Financial Date</th>
                    <th>Tender Successful</th>
                    <th>Days since Financial Sanction</th>

                </tr>
            <?php } ?>

            <?php if ($whichpopup == 'loi_issued_yes' ) { ?>
                <tr>
                    <th>S.No.</th>
                    <th>Project Name</th>
                    <th>District </th>
                    <th>Category  </th>
                    <th>Department</th>
                    <th>Executing Agency Name</th>
                    <th>Budget Type</th>
                    <th>Tender Call</th>
                    <th>Technical Evaluation</th>
                    <th>Financial Evaluation</th>
                    <th>Financial Sanction</th>
                    <th>Vendor Name</th>
                    <th>LOI Issue Date  </th>
                </tr>
            <?php } ?>

            <?php if ($whichpopup == 'loi_issued_awaiting') { ?>
                <tr>
                    <th>S.No.</th>
                    <th>Project Name</th>
                    <th>District</th>
                    <th>Category</th>
                    <th>Department</th>
                    <th>Executing Agency Name</th>
                    <th>Budget Type</th>
                    <th>Tender Call</th>
                    <th>Technical Evaluation</th>
                    <th>Days Since Technical Evaluation</th>
                    <th>Financial Evaluation  </th>
                    <th>Days Since Financial Evaluation</th>
                    <th>Financial Sanction</th>
                    <th>Days Since Financial Sanction</th>
                </tr>
            <?php } ?>

            <?php if ($whichpopup == 'agreement_signed_yes'|| $whichpopup ==  'agreement_not_updated' || $whichpopup == 'loi_not_updated') { ?>
                <tr>
                    <th>S.No.</th>
                    <th>Project Name</th>
                    <th>District</th>
                    <th>Category</th>
                    <th>Department Name</th>
                    <th>Executing Agency Name</th>
                    <th>Budget Type</th>
                    <th>Vendor Name</th>
                    <th>LOI Date</th>
                    <th>Agreement Date</th>
                    <th>Agreement Amount (in Cr.)</th>
                    <th>Day since Agreement</th>
                    <th>LOI & Agreement Document Link</th>
                </tr>
            <?php } ?>

            <?php if ($whichpopup == 'agreement_signed_awaiting') { ?>
                <tr>
                    <th>S.No.</th>
                    <th>Project Name</th>
                    <th>District</th>
                    <th>Category</th>
                    <th>Department Name</th>
                    <th>Executing Agency Name</th>
                    <th>Budget Type</th>

                    <th>Tender Call</th>
                    <th>Technical Evaluation Date</th>
                    <th>Days Since Technical Evaluation</th>
                    <th>Financial Evaluation</th>
                    <th>Days Since Financial Evaluation</th>
                    <th>Financial Sanction</th>
                    <th>Days Since Financial Sanction</th>

                    <th>LOI Date</th>
                    <th>Days since LOI</th>
                </tr>
            <?php } ?>

            <?php if ($whichpopup == 'agreement_amount') { ?>
                <tr>
                    <th>S.No.</th>
                    <th>Project Name</th>
                    <th>Department Name</th>
                    <th>Executing Department Name</th>
                    <th>CS Committee Approval Amount (in Cr.)</th>
                    <th>Mantri Parishad Samiti Approval Amount (in Cr.)</th>
                    <th>Technical Sanction Amount (in Cr.)</th>
                    <th>Administrative Sanction Amount (in Cr.)</th>
                    <th>Financial Sanction Amount (in Cr.)</th>
                    <th>Agreement Amount (in Cr.)</th>
                </tr>
            <?php } ?>


            <?php if ($whichpopup == 'work_order_issued_yes' || $whichpopup == 'work_order_issued_awaiting' || $whichpopup == 'work_order_not_updated') { ?>
                <tr>
                    <th>S.No.</th>
                    <th>Project Name</th>
                    <th>District</th>
                    <th>Category</th>
                    <th>Department Name</th>
                    <th>Executing Agency Name</th>
                    <th>Budget Type</th>
                    <th>Vendor Name</th>
                    <th>LOI Date</th>
                    <th>Agreement Date</th>
                    <th>Agreement Amount (in Cr.)</th>
                    <th>Work Order Issue date</th>
                    <!-- <th>LOI, Agreement <br>and Work Order<br> Document</th> -->
                <?php } ?>

                <?php if ($whichpopup == 'implementation_yes') { ?>
                <tr>
                    <th>S.No.</th>
                    <th>Project Name</th>
                    <th>Department Name</th>
                    <th>Executing Department Name</th>
                    <th>Vendor Name</th>
                    <th>LOI Date</th>
                    <th>Agreement Date</th>
                    <th>Agreement Amount (in Cr.)</th>
                    <th>Work Order Issue date</th>
                    <th>Implementation Started</th>
                    <th>All Document Link</th>
                    <th>Days Since Work Order Issue Date</th>
                </tr>
            <?php } ?>

            <?php if ($whichpopup == 'implementation_awaiting') { ?>
                <tr>
                    <th>S.No.</th>
                    <th>Project Name</th>
                    <th>Department Name</th>
                    <th>Executing Department Name</th>
                    <th>Vendor Name</th>
                    <th>LOI Date</th>
                    <th>Agreement Date</th>
                    <th>Agreement Amount (in Cr.)</th>
                    <th>Work Order Issue date</th>
                    <th>Days Since Work Order Issue Date</th>
                </tr>
            <?php } ?>
        </thead>
        <tbody>

            <?php if ($whichpopup == 'loi_issued_yes') {
                if (!empty($loi_issued_yes_no)) {
                    $i = 1;
                    foreach ($loi_issued_yes_no as $workData) { ?>
                        <tr>
                            <td><?= $i; ?></td><!-- S.No.-->
                            <td><a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($workData->project_id)) ?>"
                                    target="_blank"
                                    onclick="setProjectAndRunFunctions(<?= $workData->project_id; ?>);">
                                    <?= $workData->project_title; ?>
                                </a>
                            </td>
                             <?php $districtNames = '';
                            $getDistrictIDS = (!empty($workData->project_districts_id) && $workData->project_districts_id!='')?explode(",",$workData->project_districts_id):[];
                            if(!empty($getDistrictIDS) && count($getDistrictIDS) > 0){
                                foreach($getDistrictIDS as $dkey=>$district){
                                    if($dkey==0){
                                        $districtNames .=getDistrictName($district);
                                    }else{
                                        $districtNames .=", ".getDistrictName($district);
                                    }
                                }
                            }?>
                            <td><?=$districtNames?></td>
                            <td><?=getcategoryNameById($workData->project_category_id)?></td>
                            <td><?= getAgencyNameById($workData->project_department_id); ?></td><!-- Category Name-->
                            <td><?= getAgencyNameById($workData->executing_agency_id);?></td><!-- Department Name-->
                            <td><?=getBudgetHeadsCommaSalarated($workData->budget_type)?></td>
                            <td><?=$ordinals[$workData->cntCall]?></td>
                            <td>
                                <?php if($workData->technical_evaluation==1){
                                    echo (isset($workData->technical_evaluation_date) && $workData->technical_evaluation_date!='')?date('d-m-Y',strtotime($workData->technical_evaluation_date)).' <br>'.getDaysBetween2Dates($workData->technical_evaluation_date, date('Y-m-d')).' Days':'';
                                }?>
                            </td>
                            <td>
                                <?php if($workData->financial_evaluation==1){
                                    echo (isset($workData->financial_evaluation_date) && $workData->financial_evaluation_date!='')?date('d-m-Y',strtotime($workData->financial_evaluation_date)).' <br>'.getDaysBetween2Dates($workData->financial_evaluation_date, date('Y-m-d')).' Days':'';
                                }?>
                            </td>
                            <td>
                                <?php if($workData->financial_sanction==1){
                                    echo (isset($workData->financial_sanction_date) && $workData->financial_sanction_date!='')?date('d-m-Y',strtotime($workData->financial_sanction_date)).' <br>'.getDaysBetween2Dates($workData->financial_sanction_date, date('Y-m-d')).' Days':'';
                                }?>
                            </td>
                            <td><?=($workData->vendor_name!='')?$workData->vendor_name:'-'?></td>
                            <td><?=(isset($workData->loi_date) && $workData->loi_date!='')?date('d-m-Y',strtotime($workData->loi_date)):'-'?></td>

                        </tr>
                    <?php $i++;
                    }
                } else { ?>
                    <tr>
                        <td colspan="8" class="text-center">No Data Found</td>
                    </tr>
            <?php
                }
            } ?>


            <?php if ($whichpopup == 'loi_issued_awaiting') {
                if (!empty($workProcessArr)) {
                    $i = 1;
                    foreach ($loi_issued_yes_no as $workData) { ?>
                        <tr>
                            <td><?= $i; ?></td><!-- S.No.-->
                            <td><a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($workData->project_id)) ?>"
                                    target="_blank"
                                    onclick="setProjectAndRunFunctions(<?= $workData->project_id; ?>);">
                                    <?= $workData->project_title; ?>
                                </a>
                            </td>
                             <?php $districtNames = '';
                            $getDistrictIDS = (!empty($workData->project_districts_id) && $workData->project_districts_id!='')?explode(",",$workData->project_districts_id):[];
                            if(!empty($getDistrictIDS) && count($getDistrictIDS) > 0){
                                foreach($getDistrictIDS as $dkey=>$district){
                                    if($dkey==0){
                                        $districtNames .=getDistrictName($district);
                                    }else{
                                        $districtNames .=", ".getDistrictName($district);
                                    }
                                }
                            }?>
                            <td><?=$districtNames?></td>
                            <td><?=getcategoryNameById($workData->project_category_id)?></td>
                            <td><?= getAgencyNameById($workData->project_department_id); ?></td><!-- Category Name-->
                            <td><?= getAgencyNameById($workData->executing_agency_id);?></td><!-- Department Name-->
                            <td><?=getBudgetHeadsCommaSalarated($workData->budget_type)?></td>

                            <td><?=$ordinals[$workData->cntCall]?></td>
                            <td>
                                <?php if($workData->technical_evaluation==1){
                                    echo (isset($workData->technical_evaluation_date) && $workData->technical_evaluation_date!='')?date('d-m-Y',strtotime($workData->technical_evaluation_date)):'';
                                }?>
                            </td>
                            <td>
                                <?php if($workData->technical_evaluation==1){
                                    echo (isset($workData->technical_evaluation_date) && $workData->technical_evaluation_date!='')?getDaysBetween2Dates($workData->technical_evaluation_date, date('Y-m-d')).' Days':'';
                                }?>
                            </td>

                            
                            <td>
                                <?php if($workData->financial_evaluation==1){
                                    echo (isset($workData->financial_evaluation_date) && $workData->financial_evaluation_date!='')?date('d-m-Y',strtotime($workData->financial_evaluation_date)):'';
                                }?>
                            </td>
                            <td>
                                <?php if($workData->financial_evaluation==1){
                                    echo (isset($workData->financial_evaluation_date) && $workData->financial_evaluation_date!='')?getDaysBetween2Dates($workData->financial_evaluation_date, date('Y-m-d')).' Days':'';
                                }?>
                            </td>


                            <td>
                                <?php if($workData->financial_sanction==1){
                                    echo (isset($workData->financial_sanction_date) && $workData->financial_sanction_date!='')?date('d-m-Y',strtotime($workData->financial_sanction_date)):'';
                                }?>
                            </td>
                            <td>
                                <?php if($workData->financial_sanction==1){
                                    echo (isset($workData->financial_sanction_date) && $workData->financial_sanction_date!='')?getDaysBetween2Dates($workData->financial_sanction_date, date('Y-m-d')).' Days':'';
                                }?>
                            </td>



                            <!-- <th>Technical Evaluation</th>
                            <th>Days Since Technical Evaluation</th>
                            <th>Financial Evaluation </th>
                            <th>Days Since Financial Evaluation</th>
                            <th>Financial Sanction</th>
                            <th>Days Since Financial Sanction</th> -->


                            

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

            <?php if ($whichpopup == 'vender_on_board_yes' || $whichpopup =="vendor_onboarded" ) {
                if (!empty($workProcessArr)) {
                    $i = 1;
                    foreach ($workProcessArr as $workData) { ?>
                        <tr>
                            <td><?= $i ?></td> <!-- S.No. -->
                            <td>
                                <?php if (!empty($workData->project_title)) : ?>
                                    <a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($workData->project_id)) ?>"
                                        target="_blank"
                                        onclick="setProjectAndRunFunctions(<?= $workData->project_id; ?>);">
                                        <?= $workData->project_title; ?>
                                    </a>
                                <?php else : ?>
                                    -
                                <?php endif; ?>
                            </td> <!-- Project Name -->

                            <td><?= $workData->agency_name ?></td> <!-- Department Name -->
                            <td><?= isset($workData->executing_agency_id, $budgetMapping[$workData->executing_agency_id]) && $workData->executing_agency_id !== null
                                    ? $budgetMapping[$workData->executing_agency_id]
                                    : ''; ?>
                            </td><!-- Executing Department Name-->
                            <td>
                                <?= ($workData->vender_onboard == 1 && ($workData->vendor_name != ''))
                                    ? $workData->vendor_name
                                    : '-' ?>
                            </td> <!-- Vendor Name -->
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

            <?php if ($whichpopup == 'vender_on_board_no') {
                if (!empty($workProcessArr)) {
                    $i = 1;
                    foreach ($workProcessArr as $workData) { ?>
                        <tr>
                            <td><?= $i ?></td> <!-- S.No. -->
                            <td>
                                <?php if (!empty($workData->project_title)) : ?>
                                    <a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($workData->project_id)) ?>"
                                        target="_blank"
                                        onclick="setProjectAndRunFunctions(<?= $workData->project_id; ?>);">
                                        <?= $workData->project_title; ?>
                                    </a>
                                <?php else : ?>
                                    -
                                <?php endif; ?>
                            </td> <!-- Project Name -->

                            <td><?= $workData->agency_name ?></td> <!-- Department Name -->
                            <td><?= isset($workData->executing_agency_id, $budgetMapping[$workData->executing_agency_id]) && $workData->executing_agency_id !== null
                                    ? $budgetMapping[$workData->executing_agency_id]
                                    : ''; ?>
                            </td><!-- Executing Department Name-->
                            <td>
                                <?php
                                if (array_key_exists($workData->project_id, $projectCallMap) && !empty($projectCallMap[$workData->project_id]['financial_date'])) {
                                    echo $projectCallMap[$workData->project_id]['financial_date'];
                                } else {
                                    echo "-";
                                }
                                ?>
                            </td> <!-- Financial Date -->
                            <td>
                                <?php
                                if (array_key_exists($workData->project_id, $projectCallMap) && !empty($projectCallMap[$workData->project_id]['tender_successful'])) {
                                    echo $projectCallMap[$workData->project_id]['tender_successful'];
                                } else {
                                    echo "-";
                                }
                                ?>
                            </td> <!-- Tender Successful -->
                            <td>

                                <?php
                                if (array_key_exists($workData->project_id, $projectCallMap)) {
                                    if (!empty($projectCallMap[$workData->project_id]['financial_sanction_date'])) {
                                        $today = strtotime(date('Y-m-d'));
                                        $sanctionDate = strtotime($projectCallMap[$workData->project_id]['financial_sanction_date']);

                                        if ($sanctionDate !== false) {
                                            $daysSince = ($today - $sanctionDate) / (60 * 60 * 24);
                                            echo round($daysSince) . ' days';
                                        } else {
                                            echo 'Invalid date';
                                        }
                                    } else {
                                        echo '-';
                                    }
                                } else {
                                    echo '-';
                                }
                                ?>
                            </td> <!-- Days since Financial Sanction -->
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

            <?php if ($whichpopup == 'agreement_signed_yes'  || $whichpopup ==  'agreement_not_updated' || $whichpopup == 'loi_not_updated') {
                if (!empty($workProcessArr)) {
                    $i = 1;
                    foreach ($workProcessArr as $workData) { ?>
                        <tr>
                            <td><?= $i ?></td> <!-- S.No. -->
                            <td>
                                    <a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($workData->project_id)) ?>"
                                        target="_blank"
                                        onclick="setProjectAndRunFunctions(<?= $workData->project_id; ?>);">
                                        <?= $workData->project_title; ?>
                                    </a>
                                
                            </td> <!-- Project Name -->
                            <?php $districtNames = '';
                            $getDistrictIDS = (!empty($workData->project_districts_id) && $workData->project_districts_id!='')?explode(",",$workData->project_districts_id):[];
                            if(!empty($getDistrictIDS) && count($getDistrictIDS) > 0){
                                foreach($getDistrictIDS as $dkey=>$district){
                                    if($dkey==0){
                                        $districtNames .=getDistrictName($district);
                                    }else{
                                        $districtNames .=", ".getDistrictName($district);
                                    }
                                }
                            }?>
                            <td><?=$districtNames?></td>
                            <td><?=getcategoryNameById($workData->project_category_id)?></td>
                            <td><?= getAgencyNameById($workData->project_department_id); ?></td><!-- Category Name-->
                            <td><?= getAgencyNameById($workData->executing_agency_id);?></td><!-- Department Name-->
                            <td><?=getBudgetHeadsCommaSalarated($workData->budget_type)?></td>
                            <td>
                                <?= ($workData->vender_onboard == 1 && ($workData->vendor_name != ''))
                                    ? $workData->vendor_name
                                    : '-' ?>
                            </td> <!-- Vendor Name -->
                            <td>
                                <?= (
                                    $workData->vender_onboard == 1 &&
                                    $workData->loi_issued == 1 &&
                                    !empty($workData->loi_date)
                                )
                                    ? date('d-m-Y', strtotime($workData->loi_date))
                                    : '-' ?>
                            </td> <!-- LOI Date -->
                            <td>
                                <?= (
                                    $workData->vender_onboard == 1 &&
                                    $workData->agreement_signed == 1 &&
                                    !empty($workData->agreement_date)
                                )
                                    ? date('d-m-Y', strtotime($workData->agreement_date))
                                    : '-' ?>
                            </td> <!-- Agreement Date -->
                            <td>
                                <?= (
                                    $workData->vender_onboard == 1 &&
                                    $workData->agreement_signed == 1 &&
                                    !empty($workData->agreement_amount)
                                )
                                    ? number_format((Int)$workData->agreement_amount / 10000000, 2) . ' Cr'
                                    : '-' ?>
                            </td>
                            <!-- Agreement Amount (in Cr.) -->
                            <td><?php
                                if (
                                    $workData->vender_onboard == 1 &&
                                    $workData->agreement_signed == 1 &&
                                    !empty($workData->agreement_date)
                                ) {
                                    $agreementDate = strtotime($workData->agreement_date);
                                    $today = strtotime(date('Y-m-d'));
                                    $daysSince = ($today - $agreementDate) / (60 * 60 * 24);
                                    echo $daysSince . ' days';
                                } else {
                                    echo '-';
                                }
                                ?></td> <!-- Day since Agreement -->
                            <td>
                                <?php
                                $imageCounter = 1;
                                $docCounter = 1;

                                if (!empty($workProcessImageArr)) {
                                    foreach ($workProcessImageArr as $workImgData) {
                                        if (
                                            $workImgData->project_id == $workData->project_id &&
                                            ($workImgData->doc_field_name == 'vendor_doc_arr' || $workImgData->doc_field_name == 'agreement_doc_arr')
                                        ) {
                                            $ext = strtolower(pathinfo($workImgData->doc_field_value, PATHINFO_EXTENSION));
                                            $fileUrl = base_url($workImgData->doc_field_value);

                                            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                                                echo "<a href='{$fileUrl}' target='_blank'>Image {$imageCounter}</a><br>";
                                                $imageCounter++;
                                            } else {
                                                echo "<a href='{$fileUrl}' target='_blank'>Doc {$docCounter}</a><br>";
                                                $docCounter++;
                                            }
                                        }
                                    }
                                }
                                ?>
                            </td>
                        </tr>
                    <?php $i++;
                    }
                } else { ?>
                    <tr>
                        <td colspan="10" class="text-center">No Data Found</td>
                    </tr>
            <?php
                }
            } ?>


            <?php if ($whichpopup == 'agreement_signed_awaiting') {
                if (!empty($workProcessArr)) {
                    $i = 1;
                    foreach ($workProcessArr as $workData) { 
                        $tenderData = getTenderUpdatedCallByProjectId($workData->project_id); ?>
                        <tr>
                            <td><?= $i ?></td> <!-- S.No. -->
                            <td>
                                    <a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($workData->project_id)) ?>"
                                        target="_blank"
                                        onclick="setProjectAndRunFunctions(<?= $workData->project_id; ?>);">
                                        <?= $workData->project_title; ?>
                                    </a>
                                
                            </td> <!-- Project Name -->
                            <?php $districtNames = '';
                            $getDistrictIDS = (!empty($workData->project_districts_id) && $workData->project_districts_id!='')?explode(",",$workData->project_districts_id):[];
                            if(!empty($getDistrictIDS) && count($getDistrictIDS) > 0){
                                foreach($getDistrictIDS as $dkey=>$district){
                                    if($dkey==0){
                                        $districtNames .=getDistrictName($district);
                                    }else{
                                        $districtNames .=", ".getDistrictName($district);
                                    }
                                }
                            }?>
                            <td><?=$districtNames?></td>
                            <td><?=getcategoryNameById($workData->project_category_id)?></td>
                            <td><?= getAgencyNameById($workData->project_department_id); ?></td><!-- Category Name-->
                            <td><?= getAgencyNameById($workData->executing_agency_id);?></td><!-- Department Name-->
                            <td><?=getBudgetHeadsCommaSalarated($workData->budget_type)?></td>

                            <td><?=(isset($tenderData->cntCall))?$tenderData->cntCall."<br>":'-'?>
                            <?php if(!empty($tenderData)){
                                            
                                            if(isset($tenderData->callStatus) && $tenderData->callStatus==1){
                                                echo "<span class='badge badge-soft-success' style='color:green;'>Successful</span>";
                                            }elseif(isset($tenderData->callStatus) && $tenderData->callStatus==2){
                                                echo "<span class='badge badge-soft-warning' style='color:organe;'>In Progress</span>";
                                            }elseif(isset($tenderData->callStatus) && $tenderData->callStatus==0){
                                                echo "<span class='badge badge-soft-danger' style='color:red;'>Failed</span>";
                                            }
                                        } ?>
                            </td>
                            <!-- [technical_evaluation_date] => 
                            [financial_evaluation_date] => 
                            [financial_sanction_date] =>  -->

                            <td><?=(isset($tenderData->technical_evaluation_date))?date('d-m-Y',strtotime($tenderData->technical_evaluation_date)):'-'?></td>
                            <td><?=(isset($tenderData->technical_evaluation_date))?getDaysBetween2Dates($tenderData->technical_evaluation_date, date('Y-m-d'))." Days":'-'?></td>


                            <td><?=(isset($tenderData->financial_evaluation_date))?date('d-m-Y',strtotime($tenderData->financial_evaluation_date)):'-'?></td>
                            <td><?=(isset($tenderData->financial_evaluation_date))?getDaysBetween2Dates($tenderData->financial_evaluation_date, date('Y-m-d'))." Days":'-'?></td>

                            <td><?=(isset($tenderData->financial_sanction_date))?date('d-m-Y',strtotime($tenderData->financial_sanction_date)):'-'?></td>
                            <td><?=(isset($tenderData->financial_sanction_date))?getDaysBetween2Dates($tenderData->financial_sanction_date, date('Y-m-d'))." Days":'-'?></td>
                            <td>
                                <?= (
                                    $workData->vender_onboard == 1 &&
                                    $workData->loi_issued == 1 &&
                                    !empty($workData->loi_date)
                                )
                                    ? date('d-m-Y', strtotime($workData->loi_date))
                                    : '-' ?>
                            </td> <!-- LOI Date -->
                            <td><?php
                                if (
                                    $workData->vender_onboard == 1 &&
                                    $workData->loi_issued == 1 &&
                                    !empty($workData->loi_date)
                                ) {
                                    $loiDate = strtotime($workData->loi_date);
                                    $today = strtotime(date('Y-m-d'));
                                    $daysSince = ($today - $loiDate) / (60 * 60 * 24);
                                    echo $daysSince . ' days';
                                } else {
                                    echo '-';
                                }
                                ?></td> <!-- Days since LOI -->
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


            <?php if ($whichpopup == 'agreement_amount') {
                if (!empty($workProcessArr)) {
                    $i = 1;
                    foreach ($workProcessArr as $workData) { ?>
                        <tr>
                            <td><?= $i ?></td> <!-- S.No. -->
                            <td>
                                <?php if (!empty($workData->project_title)) : ?>
                                    <a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($workData->project_id)) ?>"
                                        target="_blank"
                                        onclick="setProjectAndRunFunctions(<?= $workData->project_id; ?>);">
                                        <?= $workData->project_title; ?>
                                    </a>
                                <?php else : ?>
                                    -
                                <?php endif; ?>
                            </td> <!-- Project Name -->

                            <td><?= $workData->agency_name ?></td> <!-- Department Name -->
                            <td><?= isset($workData->executing_agency_id, $budgetMapping[$workData->executing_agency_id]) && $workData->executing_agency_id !== null
                                    ? $budgetMapping[$workData->executing_agency_id]
                                    : ''; ?>
                            </td><!-- Executing Department Name-->
                            <td>
                                <?= (
                                    $workData->committee_approval == 1  &&
                                    !empty($workData->cs_sanctioned_amount)
                                )
                                    ? number_format($workData->cs_sanctioned_amount / 10000000, 2) . ' Cr'
                                    : '-' ?>
                            </td> <!-- CS Committee Approval Amount (in Cr.) -->
                            <td><?= (
                                    $workData->mantri_approval == 1  &&
                                    !empty($workData->mantri_sanctioned_amount)
                                )
                                    ? number_format($workData->mantri_sanctioned_amount / 10000000, 2) . ' Cr'
                                    : '-' ?></td> <!-- Mantri Parishad Samiti Approval Amount (in Cr.) -->
                            <td><?= (
                                    $workData->technical_sanction == 1  &&
                                    !empty($workData->technical_sanction_amount)
                                )
                                    ? number_format($workData->technical_sanction_amount / 10000000, 2) . ' Cr'
                                    : '-' ?>
                            </td> <!-- Technical Sanction Amount (in Cr.) -->
                            <td><?= (
                                    $workData->administrative_sanction == 1  &&
                                    !empty($workData->administrative_sanction_amount)
                                )
                                    ? number_format($workData->administrative_sanction_amount / 10000000, 2) . ' Cr'
                                    : '-' ?></td> <!-- Administrative Sanction Amount (in Cr.) -->
                            <td>
                                <?php
                                if (array_key_exists($workData->project_id, $projectCallMap) && !empty($projectCallMap[$workData->project_id]['financial_saction_amount'])) {
                                    echo $projectCallMap[$workData->project_id]['financial_saction_amount'];
                                } else {
                                    echo "-";
                                }
                                ?>
                            </td> <!-- Financial Sanction Amount (in Cr.) -->
                            <td>
                                <?= (
                                    $workData->vender_onboard == 1 &&
                                    $workData->agreement_signed == 1 &&
                                    !empty($workData->agreement_amount)
                                )
                                    ? number_format((Int)$workData->agreement_amount / 10000000, 2) . ' Cr'
                                    : '-' ?>
                            </td>
                            <!-- Agreement Amount (in Cr.) -->
                        </tr>
                    <?php $i++;
                    }
                } else { ?>
                    <tr>
                        <td colspan="10" class="text-center">No Data Found</td>
                    </tr>
            <?php
                }
            } ?>


            <?php if ($whichpopup == 'work_order_issued_yes' || $whichpopup == 'work_order_issued_awaiting' || $whichpopup == 'work_order_not_updated') {
                if (!empty($workProcessArr)) {
                    $i = 1;
                    foreach ($workProcessArr as $workData) { ?>
                        <tr>
                            <td><?= $i ?></td> <!-- S.No. -->
                            <td>
                                    <a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($workData->project_id)) ?>"
                                        target="_blank"
                                        onclick="setProjectAndRunFunctions(<?= $workData->project_id; ?>);">
                                        <?= $workData->project_title; ?>
                                    </a>
                                
                            </td> <!-- Project Name -->
                            <?php $districtNames = '';
                            $getDistrictIDS = (!empty($workData->project_districts_id) && $workData->project_districts_id!='')?explode(",",$workData->project_districts_id):[];
                            if(!empty($getDistrictIDS) && count($getDistrictIDS) > 0){
                                foreach($getDistrictIDS as $dkey=>$district){
                                    if($dkey==0){
                                        $districtNames .=getDistrictName($district);
                                    }else{
                                        $districtNames .=", ".getDistrictName($district);
                                    }
                                }
                            }?>
                            <td><?=$districtNames?></td>
                            <td><?=getcategoryNameById($workData->project_category_id)?></td>
                            <td><?= getAgencyNameById($workData->project_department_id); ?></td><!-- Category Name-->
                            <td><?= getAgencyNameById($workData->executing_agency_id);?></td><!-- Department Name-->
                            <td><?=getBudgetHeadsCommaSalarated($workData->budget_type)?></td>
                            <td>
                                <?= ($workData->vender_onboard == 1 && ($workData->vendor_name != ''))
                                    ? $workData->vendor_name
                                    : '-' ?>
                            </td> <!-- Vendor Name -->
                            <td>
                                <?= (
                                    $workData->vender_onboard == 1 &&
                                    $workData->loi_issued == 1 &&
                                    !empty($workData->loi_date)
                                )
                                    ? date('d-m-Y', strtotime($workData->loi_date))
                                    : '-' ?>
                            </td> <!-- LOI Date -->
                            <td>
                                <?= (
                                    $workData->vender_onboard == 1 &&
                                    $workData->agreement_signed == 1 &&
                                    !empty($workData->agreement_date)
                                )
                                    ? date('d-m-Y', strtotime($workData->agreement_date))
                                    : '-' ?>
                            </td> <!-- Agreement Date -->
                            <td>
                                <?= (
                                    $workData->vender_onboard == 1 &&
                                    $workData->agreement_signed == 1 &&
                                    !empty($workData->agreement_amount)
                                )
                                    ? number_format((Int)$workData->agreement_amount / 10000000, 2) . ' Cr'
                                    : '-' ?>
                            </td>
                            
                            <td><?= (
                                    $workData->vender_onboard == 1 &&
                                    $workData->work_order_issued == 1 &&
                                    !empty($workData->work_order_issued_date)
                                )
                                    ? date('d-m-Y', strtotime($workData->work_order_issued_date))
                                    : '-' ?></td> <!-- Work Order Issue date -->
                            <!-- <td><//?php if (!empty($workProcessImageArr)) {
                                    foreach ($workProcessImageArr as $workImgData) {
                                        if ($workImgData->project_id == $workData->project_id && ($workImgData->doc_field_name == 'vendor_doc_arr'  || $workImgData->doc_field_name == 'agreement_doc_arr')) {
                                            $ext = pathinfo($workImgData->doc_field_value, PATHINFO_EXTENSION);
                                            $label = ucfirst(str_replace('_', ' ', $workImgData->doc_field_name));
                                            if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif'])) {
                                                echo "<img src='" . base_url($workImgData->doc_field_value) . "' alt='$label' style='max-width:200px;'><br>";
                                            } elseif (strtolower($ext) === 'pdf') {
                                                echo "<a href='" . base_url($workImgData->doc_field_value) . "' target='_blank'>View PDF</a><br>";
                                            } else {
                                                echo "<a href='" . base_url($workImgData->doc_field_value) . "' target='_blank'>Download File</a><br>";
                                            }
                                        }
                                    }
                                }
                                ?></td> LOI, Agreement and Work Order Document -->
                        </tr>
                    <?php $i++;
                    }
                } else { ?>
                    <tr>
                        <td colspan="10" class="text-center">No Data Found</td>
                    </tr>
            <?php
                }
            } ?>


            <?php if ($whichpopup == 'implementation_yes') {
                if (!empty($workProcessArr)) {
                    $i = 1;
                    foreach ($workProcessArr as $workData) { ?>
                        <tr>
                            <td><?= $i ?></td> <!-- S.No. -->
                            <td>
                                <?php if (!empty($workData->project_title)) : ?>
                                    <a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($workData->project_id)) ?>"
                                        target="_blank"
                                        onclick="setProjectAndRunFunctions(<?= $workData->project_id; ?>);">
                                        <?= $workData->project_title; ?>
                                    </a>
                                <?php else : ?>
                                    -
                                <?php endif; ?>
                            </td> <!-- Project Name -->

                            <td><?= $workData->agency_name ?></td> <!-- Department Name -->
                            <td><?= isset($workData->executing_agency_id, $budgetMapping[$workData->executing_agency_id]) && $workData->executing_agency_id !== null
                                    ? $budgetMapping[$workData->executing_agency_id]
                                    : ''; ?>
                            </td><!-- Executing Department Name-->
                            <td>
                                <?= ($workData->vender_onboard == 1 && ($workData->vendor_name != ''))
                                    ? $workData->vendor_name
                                    : '-' ?>
                            </td> <!-- Vendor Name -->
                            <td>
                                <?= (
                                    $workData->vender_onboard == 1 &&
                                    $workData->loi_issued == 1 &&
                                    !empty($workData->loi_date)
                                )
                                    ? date('d-m-Y', strtotime($workData->loi_date))
                                    : '-' ?>
                            </td> <!-- LOI Date -->
                            <td>
                                <?= (
                                    $workData->vender_onboard == 1 &&
                                    $workData->agreement_signed == 1 &&
                                    !empty($workData->agreement_date)
                                )
                                    ? date('d-m-Y', strtotime($workData->agreement_date))
                                    : '-' ?>
                            </td> <!-- Agreement Date -->
                            <td>
                                <?= (
                                    $workData->vender_onboard == 1 &&
                                    $workData->agreement_signed == 1 &&
                                    !empty($workData->agreement_amount)
                                )
                                    ? number_format((Int)$workData->agreement_amount / 10000000, 2) . ' Cr'
                                    : '-' ?>
                            </td>
                            <!-- Agreement Amount (in Cr.) -->
                            <td><?= (
                                    $workData->vender_onboard == 1 &&
                                    $workData->work_order_issued == 1 &&
                                    !empty($workData->work_order_issued_date)
                                )
                                    ? date('d-m-Y', strtotime($workData->work_order_issued_date))
                                    : '-' ?></td> <!-- Work Order Issue date -->
                            <td>
                                <?= isset($workData->implementation_start) && $workData->implementation_start == 1 ? 'Yes' : (isset($workData->implementation_start) && $workData->implementation_start == 0 ? 'No' : '-'); ?>
                            </td> <!-- Implementation Started -->
                            <td>
                                <?php
                                if (!empty($workProcessImageArr)) {
                                    $imageCount = 1;
                                    $docCount = 1;

                                    foreach ($workProcessImageArr as $workImgData) {
                                        if ($workImgData->project_id == $workData->project_id) {
                                            $ext = pathinfo($workImgData->doc_field_value, PATHINFO_EXTENSION);
                                            $ext = strtolower($ext);

                                            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                                                echo "<a href='" . base_url($workImgData->doc_field_value) . "' target='_blank'>Image " . $imageCount . "</a><br>";
                                                $imageCount++;
                                            } elseif ($ext === 'pdf') {
                                                echo "<a href='" . base_url($workImgData->doc_field_value) . "' target='_blank'>Doc " . $docCount . "</a><br>";
                                                $docCount++;
                                            } else {
                                                echo "<a href='" . base_url($workImgData->doc_field_value) . "' target='_blank'>Download File</a><br>";
                                            }
                                        }
                                    }
                                }
                                ?>
                            </td> <!-- All Document Link -->

                            <td><?php
                                if (
                                    $workData->vender_onboard == 1 &&
                                    $workData->work_order_issued == 1 &&
                                    !empty($workData->work_order_issued_date)
                                ) {
                                    $workDate = strtotime($workData->work_order_issued_date);
                                    $today = strtotime(date('Y-m-d'));
                                    $daysSince = ($today - $workDate) / (60 * 60 * 24);
                                    echo $daysSince . ' days';
                                } else {
                                    echo '-';
                                }
                                ?></td> <!-- Days Since Work Order Issue Date -->
                        </tr>
                    <?php $i++;
                    }
                } else { ?>
                    <tr>
                        <td colspan="12" class="text-center">No Data Found</td>
                    </tr>
            <?php
                }
            } ?>


            <?php if ($whichpopup == 'implementation_awaiting') {
                if (!empty($workProcessArr)) {
                    $i = 1;
                    foreach ($workProcessArr as $workData) { ?>
                        <tr>
                            <td><?= $i ?></td> <!-- S.No. -->
                            <td>
                                <?php if (!empty($workData->project_title)) : ?>
                                    <a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($workData->project_id)) ?>"
                                        target="_blank"
                                        onclick="setProjectAndRunFunctions(<?= $workData->project_id; ?>);">
                                        <?= $workData->project_title; ?>
                                    </a>
                                <?php else : ?>
                                    -
                                <?php endif; ?>
                            </td> <!-- Project Name -->

                            <td><?= $workData->agency_name ?></td> <!-- Department Name -->
                            <td><?= isset($workData->executing_agency_id, $budgetMapping[$workData->executing_agency_id]) && $workData->executing_agency_id !== null
                                    ? $budgetMapping[$workData->executing_agency_id]
                                    : ''; ?>
                            </td><!-- Executing Department Name-->
                            <td>
                                <?= ($workData->vender_onboard == 1 && ($workData->vendor_name != ''))
                                    ? $workData->vendor_name
                                    : '-' ?>
                            </td> <!-- Vendor Name -->
                            <td>
                                <?= (
                                    $workData->vender_onboard == 1 &&
                                    $workData->loi_issued == 1 &&
                                    !empty($workData->loi_date)
                                )
                                    ? date('d-m-Y', strtotime($workData->loi_date))
                                    : '-' ?>
                            </td> <!-- LOI Date -->
                            <td>
                                <?= (
                                    $workData->vender_onboard == 1 &&
                                    $workData->agreement_signed == 1 &&
                                    !empty($workData->agreement_date)
                                )
                                    ? date('d-m-Y', strtotime($workData->agreement_date))
                                    : '-' ?>
                            </td> <!-- Agreement Date -->
                            <td>
                                <?= (
                                    $workData->vender_onboard == 1 &&
                                    $workData->agreement_signed == 1 &&
                                    !empty($workData->agreement_amount)
                                )
                                    ? number_format((Int)$workData->agreement_amount / 10000000, 2) . ' Cr'
                                    : '-' ?>
                            </td>
                            <!-- Agreement Amount (in Cr.) -->
                            <td><?= (
                                    $workData->vender_onboard == 1 &&
                                    $workData->work_order_issued == 1 &&
                                    !empty($workData->work_order_issued_date)
                                )
                                    ? date('d-m-Y', strtotime($workData->work_order_issued_date))
                                    : '-' ?></td> <!-- Work Order Issue date -->
                            <td><?php
                                if (
                                    $workData->vender_onboard == 1 &&
                                    $workData->work_order_issued == 1 &&
                                    !empty($workData->work_order_issued_date)
                                ) {
                                    $workDate = strtotime($workData->work_order_issued_date);
                                    $today = strtotime(date('Y-m-d'));
                                    $daysSince = ($today - $workDate) / (60 * 60 * 24);
                                    echo $daysSince . ' days';
                                } else {
                                    echo '-';
                                }
                                ?></td> <!-- Days Since Work Order Issue Date -->
                        </tr>
                    <?php $i++;
                    }
                } else { ?>
                    <tr>
                        <td colspan="10" class="text-center">No Data Found</td>
                    </tr>
            <?php
                }
            } ?>
        </tbody>
    </table>
</div>