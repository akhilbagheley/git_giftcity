<!-- SimhasthFundSummaryProjectTableDataAjax  -->

                                <?php if (!empty($projectList)): ?>
                                    <?php $i = 0;
                                    foreach ($projectList as $data): $i++;

                                        // Helper to check if a date value is valid
                                        $hasDate = function ($val) {
                                            return !empty($val) && $val != '0000-00-00' && $val != '0';
                                        };

                                        ?>
                                        <?php
                                        $conArray = array('department_id' => array($data->project_department_id));
                                        ob_start();
                                        $getProgressDetails = projectPhysicalProgressNew($data->project_id, $conArray);
                                        ob_end_clean();

                                        $actualProgress   = isset($getProgressDetails[0]['actualProgress']) ? $getProgressDetails[0]['actualProgress'] : 0.00;
                                        $expectedProgress   = isset($getProgressDetails[0]['requiredPercentage']) ? $getProgressDetails[0]['requiredPercentage'] : 0.00;
                                        $expectedEndDateValue   = isset($getProgressDetails[0]['expectedEndDateValue']) ? $getProgressDetails[0]['expectedEndDateValue'] : 0.00;
                                        $project_completion_date   = isset($getProgressDetails[0]['project_completion_date']) ? $getProgressDetails[0]['project_completion_date'] : 0.00;

                                        $progressCalss = '';
                                        if ($actualProgress >= $expectedProgress or $actualProgress == 100) {
                                            $progressCalss = 'bg-green';
                                        } else {
                                            $progressCalss = 'bg-red';
                                        }
                                        ?>
                                        <tr>
                                            <!-- serial No -->
                                            <td data-title="स. क्र "><?= $i ?></td>
                                            <!-- project title, agency  -->
                                            <td data-title="कार्य का नाम">
                                                <div class="project-dt-td">
                                                    <a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($data->project_id)); ?>" target="_blank">
                                                        <?= htmlspecialchars($data->title ?? '') ?>
                                                    </a>
                                                    <hr class="devider-line" />
                                                    <span class="project-name-hindi"><?= htmlspecialchars($data->title_hi) ?></span>
                                                    <hr class="devider-line" />
                                                    <span class="project-name-agency"><i><?= htmlspecialchars($data->agency_name ?? '') ?></i></span>
                                                </div>
                                            </td>
                                            <!-- totat budget,  -->
                                            <td data-title="बजट प्रावधान (करोड़ में )">
                                                <div class="budget-td">
                                                    <div class="td-budget-row td-bg-light-card"> 
                                                        <span class="budget-label">कुल लागत</span>
                                                        <span class="budget-vl"><?= htmlspecialchars($data->total_cost) ?></span>
                                                    </div>

                                                    <!-- <p>
                                                                <span class="budget-label">बजट प्रावधान </span>
                                                                <span class="budget-vl"><?= htmlspecialchars($data->agency_category ?? '') ?></span>
                                                         </p> -->
                                                    <div class="td-budget-row td-bg-light-card"> <span class="budget-label">सिंहस्थ लागत</span>
                                                        <span class="budget-vl"><?= htmlspecialchars($data->simhasth_cost ?? '') ?></span>
                                                    </div>
                                                    <?php if($data->agreement_signed==1): ?>
                                                    <div class="td-budget-row td-bg-light-card"> <span class="budget-label">अनुबंध राशि </span>
                                                        <span class="budget-vl"><?= htmlspecialchars($data->agreement_amounts ?? '') ?></span>
                                                    </div>
                                                    <?php endif; ?>

                                                </div>

                                            </td>
                                            <!-- mantri parisad approval  -->
                                            <td data-title="मंत्री मंडलीय समिति द्वारा अनुशंसित"><?= $hasDate($data->mantri_approval_date) ? date('d-m-y', strtotime($data->mantri_approval_date)) : '' ?></td>
                                            <!-- <td><?= htmlspecialchars($data->agency_category ?? '') ?></td>
                                                <td><?= htmlspecialchars($data->simhasth_cost ?? '') ?></td> -->

                                            <!-- DPR -->

                                            <td data-title="डीपीआर ">
                                                <div class="budget-td">

                                                    <?php

                                                    $dprStatus = '';
                                                    $dprClass = '';
                                                    if ($data->dpr_status == 1) {
                                                        $dprStatus =  htmlspecialchars('Under Preparation');
                                                        $dprClass = ' bg-yellow ';
                                                    } elseif ($data->dpr_status == 2) {
                                                        $dprStatus =  htmlspecialchars('Prepared');
                                                        $dprClass = ' bg-green ';
                                                    } elseif ($data->dpr_status == 3) {
                                                        $dprStatus =  htmlspecialchars('Tender Without DPR');
                                                        $dprClass = ' bg-gray ';
                                                    } else {
                                                        $dprStatus =  htmlspecialchars('DPR Not Required');
                                                        $dprClass = ' bg-gray ';
                                                    }

                                                    ?>
                                                    <?php if (!empty($data->dpr_status)): ?>
                                                        <div class="td-budget-row td-bg-light-card <?= $dprClass; ?>">
                                                            <span class="budget-label">स्थिती </span>
                                                            <span class="budget-vl">
                                                                <?= $dprStatus; ?>

                                                            </span>
                                                        </div>

                                                    <?php endif; ?>
                                                    <?php if (!empty($data->pro_completion_date)): ?>
                                                        <div class="td-budget-row td-bg-light-card bg-green"> <span class="budget-label">दिनांक </span>
                                                            <span class="budget-vl"><?= $hasDate($data->pro_completion_date) ? date('d-m-Y', strtotime($data->pro_completion_date)) : '' ?>
                                                            </span>
                                                            <b class="days-td"><?= $hasDate($data->pro_completion_day) ? htmlspecialchars($data->pro_completion_day) . ' Days' : '' ?> </b>
                                                        </div>

                                                    <?php endif; ?>
                                                    <!-- <div class="td-budget-row td-bg-light-card"> <span class="budget-label">डीपीआर Remark </span>
                                                            <span class="budget-vl"><?= $hasDate($data->administrative_sanction_date) ? date('d-m-Y', strtotime($data->administrative_sanction_date)) : '' ?>
                                                            </span>
                                                            <b class="days-td"><?= $hasDate($data->administrative_sanction_day) ? htmlspecialchars($data->administrative_sanction_day) . ' Days' : '' ?> </b>
                                                        </div> -->
                                                </div>
                                            </td>

                                            <td data-title="तकनीकी/प्रशासकीय स्वीकृति दिनांक">
                                                <div class="budget-td">
                                                    <?php

                                                    $techStatus = '';
                                                    $techClass = '';
                                                    if ($data->technical_sanction == 1 ) {
                                                        $techStatus =  htmlspecialchars('completed');
                                                        $techClass = ' bg-green ';
                                                    } elseif ($data->technical_sanction == 2 ) {
                                                        $techStatus =  htmlspecialchars('Pending');
                                                        $techClass = ' bg-red ';
                                                    } elseif ($data->technical_sanction == 3) {
                                                        $techStatus =  htmlspecialchars('Not Required');
                                                        $techClass = ' bg-gray ';
                                                    }

                                                    ?>
                                                    <?php

                                                    $admStatus = '';
                                                    $admClass = '';
                                                    if ($data->administrative_sanction == 1) {
                                                        $admStatus =  htmlspecialchars('completed');
                                                        $admClass = ' bg-green ';
                                                    } elseif ($data->administrative_sanction == 2) {
                                                        $admStatus =  htmlspecialchars('Pending');
                                                        $admClass = ' bg-red ';
                                                    } elseif ($data->administrative_sanction == 3) {
                                                        $admStatus =  htmlspecialchars('Not Required');
                                                        $admClass = ' bg-gray ';
                                                    }

                                                    ?>
                                                    <?php if ($data->dpr_status == 2 ): ?>
                                                        <div class="td-budget-row td-bg-light-card <?= $techClass; ?>"> <span class="budget-label">तकनीकी स्वीकृति</span>
                                                        
                                                            <span class="budget-vl"> <?= $hasDate($data->technical_sanction_date) ? date('d-m-Y', strtotime($data->technical_sanction_date)) : '' ?></span>
                                                            <b class="days-td"><?= $hasDate($data->technical_sanction_day) ? htmlspecialchars($data->technical_sanction_day) . ' Days' : '' ?> </b>
                                                            <?php if(!empty($data->technical_sanction_amounts)): ?>
                                                            <span class="budget-label">Amount </span>
                                                            <span class="budget-vl"> <?= $data->technical_sanction_amounts ? htmlspecialchars($data->technical_sanction_amounts).' Cr.' : '' ?></span>
                                                            <?php endif; ?>
                                                        </div>

                                                    <?php endif; ?>
                                                    <?php if ($data->technical_sanction == 1 ): ?>
                                                        <div class="td-budget-row td-bg-light-card <?= $admClass; ?>"> <span class="budget-label">प्रशासकीय स्वीकृति </span>
                                                            <span class="budget-vl"><?= $hasDate($data->administrative_sanction_date) ? date('d-m-Y', strtotime($data->administrative_sanction_date)) : '' ?>
                                                            </span>
                                                            <b class="days-td"><?= $hasDate($data->administrative_sanction_day) ? htmlspecialchars($data->administrative_sanction_day) . ' Days' : '' ?> </b>
                                                            <?php if(!empty($data->administrative_sanction_amounts)): ?>
                                                            <span class="budget-label">Amount </span>
                                                            <span class="budget-vl"> <?= $data->administrative_sanction_amounts ? htmlspecialchars($data->administrative_sanction_amounts).' Cr.' : '' ?></span>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </td>


                                            <!-- Tender Published -->
                                            <td data-title="निविदा दिनांक">
                                                <?php
                                                $tenderCall = htmlspecialchars(numberToWords($data->tender_call));
                                                $tenderCallClass = '';
                                                if ($tenderCall != 'zero') {
                                                    $tenderCallClass = 'bg-green';
                                                } else {
                                                    $tenderCall = '';
                                                    $tenderCallClass = 'bg-gray';
                                                }
                                                ?>
                                                <?php if (!empty($data->tender_call)): ?>
                                                    <div class="budget-td">
                                                        <div class="td-budget-row td-bg-light-card <?= $tenderCallClass; ?>"> <span class="budget-label">Tender Call</span>
                                                            <span class="budget-vl">
                                                                <?= $tenderCall; ?>
                                                            </span>
                                                        </div>

                                                    <?php endif; ?>
                                                    <?php
                                                    $tenderpublicshedDate = $data->tender_published_date;
                                                    $tenderDateClass = '';
                                                    if ($tenderpublicshedDate) {
                                                        $tenderDateClass = 'bg-green';
                                                    } else {
                                                        $tenderDateClass = '';
                                                    }

                                                    ?>

                                                    <?php if (!empty($data->tender_published_date)): ?>
                                                        <div class="td-budget-row td-bg-light-card <?= $tenderDateClass;  ?>"> <span class="budget-label">End Date </span>
                                                            <span class="budget-vl text-nowrap">
                                                                <?= $hasDate($data->tender_published_date) ? date('d-m-Y', strtotime($data->tender_published_date)) : '' ?>
                                                            </span>
                                                            <b class="days-td"><?= $data->tender_published_day ? htmlspecialchars($data->tender_published_day) . ' Days' : '' ?></b>
                                                        </div>

                                                    <?php endif; ?>
                                                    <?php if (($data->technical_evaluation) == 1): ?>
                                                        <?php
                                                        $techEval = '';
                                                        $techEvalClass = '';
                                                        if ($data->technical_evaluation_date == '') {
                                                            $techEvalClass = 'bg-red';
                                                        } else {
                                                            $techEvalClass = 'bg-green';
                                                        }


                                                        ?>
                                                        <div class="td-budget-row td-bg-light-card <?= $techEvalClass;  ?>"> <span class="budget-label">Technical Evaluation </span>
                                                            <span class="budget-vl text-nowrap">
                                                                <?= $hasDate($data->technical_evaluation_date) ? date('d-m-Y', strtotime($data->technical_evaluation_date)) : '' ?>
                                                            </span>
                                                            <b class="days-td"><?= $data->technical_evaluation_day ? htmlspecialchars($data->technical_evaluation_day) . ' Days' : '' ?></b>
                                                        </div>

                                                    <?php endif; ?>
                                                    <?php if (($data->financial_evaluation) == 1): ?>
                                                        <?php
                                                        $finEval = '';
                                                        $finEvalClass = '';
                                                        if ($data->financial_evaluation_date == '') {
                                                            $finEvalClass = 'bg-red';
                                                        } else {
                                                            $finEvalClass = 'bg-green';
                                                        }


                                                        ?>
                                                        <div class="td-budget-row td-bg-light-card <?= $finEvalClass;  ?>"> <span class="budget-label">Financial Evaluation </span>
                                                            <span class="budget-vl text-nowrap">
                                                                <?= $hasDate($data->financial_evaluation_date) ? date('d-m-Y', strtotime($data->financial_evaluation_date)) : '' ?>
                                                            </span>
                                                            <b class="days-td"><?= $data->financial_evaluation_day ? htmlspecialchars($data->financial_evaluation_day) . ' Days' : '' ?></b>
                                                        </div>

                                                    <?php endif; ?>
                                                    <?php
                                                    $tenderStatus = '';
                                                    $tenderClass = '';
                                                    if ($data->tender_successful == 1) {
                                                        $tenderStatus = htmlspecialchars('Successful');
                                                        $tenderClass = 'bg-green';
                                                    } elseif ($data->tender_successful == 2) {
                                                        $tenderStatus = htmlspecialchars('Ongoing');
                                                        $tenderClass = 'bg-orange';
                                                    } else {
                                                        $tenderStatus = '';
                                                    }

                                                    ?>
                                                    <?php if (!empty($data->tender_successful)): ?>
                                                        <div class="td-budget-row td-bg-light-card <?= $tenderClass; ?>"> <span class="budget-label">Status </span>
                                                            <span class="budget-vl">
                                                                <?= $tenderStatus; ?>
                                                            </span>
                                                        </div>
                                                    <?php endif; ?>
                                                    </div>
                                            </td>


                                            <td data-title="LOI-LOA/अनुबंध/कार्यादेश दिनांक ">
                                                <div class="budget-td">
                                                    <?php if (!empty($data->loi_date)):  ?>
                                                        <div class="td-budget-row td-bg-light-card bg-green">
                                                            <span class="budget-label">LOI/LOA दिनांक </span>
                                                            <span class="budget-vl text-nowrap">
                                                                <?= $hasDate($data->loi_date) ? date('d-m-y', strtotime($data->loi_date)) : '' ?>
                                                            </span>
                                                            <b class="days-td"><?= $hasDate($data->loi_day) ? htmlspecialchars($data->loi_day) . ' Days' : '' ?></b>
                                                        </div>

                                                    <?php endif; ?>
                                                    <?php if (!empty($data->loi_date) and !empty($data->agreement_date)):  ?>
                                                        <div class="td-budget-row td-bg-light-card bg-green">
                                                            <span class="budget-label">अनुबंध दिनांक</span>
                                                            <span class="budget-vl">
                                                                <?= $hasDate($data->agreement_date) ? date('d-m-y', strtotime($data->agreement_date)) : '' ?>
                                                            </span>
                                                            <b class="days-td"><?= $hasDate($data->agreement_day) ? htmlspecialchars($data->agreement_day) . ' Days' : '' ?></b>
                                                        </div>

                                                    <?php endif; ?>
                                                    <?php if (!empty($data->agreement_date) and !empty($data->work_order_issued_date)):  ?>
                                                        <div class="td-budget-row td-bg-light-card bg-green">
                                                            <span class="budget-label">कार्यादेश दिनांक</span>
                                                            <span class="budget-vl">
                                                                <?= $hasDate($data->work_order_issued_date) ? htmlspecialchars($data->work_order_issued_date) : '' ?>
                                                            </span>
                                                            <b class="days-td"><?= $hasDate($data->work_order_issued_day) ? htmlspecialchars($data->work_order_issued_day) . ' Days' : '' ?></b>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </td>



                                            <td data-title="कार्य पूर्णता की दिनांक ">
                                                <div class="budget-td">


                                                   
                                                    <?php if ($hasDate($project_completion_date)): ?>
                                                        <?php
                                                        $daysPlanned = (new DateTime())->diff(new DateTime($project_completion_date))->days;
                                                        ?>
                                                        <?php 
                                                        $completionDateColor='';
                                                        if (strtotime($project_completion_date) > strtotime('2027-05-01')) {
                                                            $completionDateColor = 'bg-orange';
                                                            }
                                                        ?>
                                                        <div class="td-budget-row td-bg-light-card <?= $completionDateColor ?>">
                                                            <span class="budget-label">नियोजित</span>
                                                            <span class="budget-vl text-nowrap">
                                                                <?= date('d-m-Y', strtotime($project_completion_date)) ?>
                                                            </span>
                                                            <b class="days-td"><?= $daysPlanned ?> Days</b>
                                                        </div>

                                                    <?php endif; ?>
                                                     <?php if ($hasDate($expectedEndDateValue)): ?>
                                                        <?php
                                                        $daysExpected = (new DateTime())->diff(new DateTime($expectedEndDateValue))->days;
                                                        ?>
                                                        <?php 
                                                        $expectedDateColor='bg-green';
                                                        if (strtotime($expectedEndDateValue) > strtotime($project_completion_date)) {
                                                            $expectedDateColor = 'bg-red';
                                                            }
                                                        ?>
                                                        <div class="td-budget-row td-bg-light-card <?= $expectedDateColor ?> ">
                                                            <span class="budget-label">अपेक्षित</span>
                                                            <span class="budget-vl text-nowrap">
                                                                <?= date('d-m-Y', strtotime($expectedEndDateValue)) ?>
                                                            </span>
                                                            <b class="days-td"><?= $daysExpected ?> Days</b>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </td>



                                            <td data-title="भौतिक प्रगति %">
                                                <div class="budget-td">
                                                    <?php if (!empty($expectedProgress)): ?>
                                                        <div class="td-budget-row td-bg-light-card ">
                                                            <span class="budget-label">लक्षित प्रगति </span>
                                                            <span class="budget-vl">
                                                                <?= !empty($expectedProgress) ? number_format((float)$expectedProgress, 2) . " %" : '' ?>
                                                            </span>
                                                        </div>

                                                    <?php endif; ?>
                                                    <?php if (!empty($expectedProgress)): ?>
                                                        <div class="td-budget-row td-bg-light-card <?= $progressCalss; ?>">
                                                            <span class="budget-label">प्राप्त प्रगति</span>
                                                            <span class="budget-vl">
                                                                <?= !empty($actualProgress) ? number_format((float)$actualProgress, 2) . " %" : '0 %' ?>
                                                            </span>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </td>


                                            <td data-title="वित्तीय प्रगति %"><?= !empty($data->financial_progress) ? htmlspecialchars($data->financial_progress) . " %" : '' ?></td>

                                            <td data-title="Land Acquisition">
                                                <div class="budget-td land-area-wrapper">

                                                    <?php if (!empty($data->land_acquisition_req)) : ?>

                                                        <div class="td-budget-row td-bg-light-card land-acq-card">

                                                            <div class="budget-item">
                                                                <span class="budget-label">La. Aq. Required</span>
                                                                <span class="budget-vl">Yes</span>
                                                            </div>

                                                            <?php
                                                            // Status
                                                            $statusMap = [
                                                                1 => 'Started',
                                                                2 => 'To Be Started',
                                                                3 => 'Pending for Approval'
                                                            ];
                                                            if (!empty($data->land_acquisition_status) && isset($statusMap[$data->land_acquisition_status])) :
                                                            ?>
                                                                <div class="budget-item">
                                                                    <span class="budget-label">La. Aq. Status</span>
                                                                    <span class="budget-vl"><?php echo htmlspecialchars($statusMap[$data->land_acquisition_status]); ?></span>
                                                                </div>
                                                            <?php endif; ?>

                                                            <?php
                                                            // Land Type
                                                            $typeMap = [
                                                                1 => 'Public',
                                                                2 => 'Private',
                                                                3 => 'Public and Private'
                                                            ];
                                                            if (!empty($data->land_type) && isset($typeMap[$data->land_type])) :
                                                            ?>
                                                                <div class="budget-item">
                                                                    <span class="budget-label">Land Type</span>
                                                                    <span class="budget-vl"><?php echo htmlspecialchars($typeMap[$data->land_type]); ?></span>
                                                                </div>
                                                            <?php endif; ?>

                                                            <?php if (!empty($data->land_area)) : ?>
                                                                <div class="budget-item">
                                                                    <span class="budget-label">Land Area</span>
                                                                    <span class="budget-vl"><?php echo htmlspecialchars($data->land_area); ?></span>
                                                                </div>
                                                            <?php endif; ?>
                                                            <?php if (!empty($data->la_progress)) : ?>
                                                                <div class="budget-item">
                                                                    <span class="budget-label">La. Aq. Progress</span>
                                                                    <span class="budget-vl"><?php echo htmlspecialchars($data->la_progress); ?></span>
                                                                </div>
                                                            <?php endif; ?>

                                                            <?php if (!empty($data->land_acquisition_amount)) : ?>
                                                                <div class="budget-item">
                                                                    <span class="budget-label">La. Aq. Amount</span>
                                                                    <span class="budget-vl">
                                                                        <?php
                                                                        $amountInCr = $data->land_acquisition_amount / 10000000;
                                                                        echo htmlspecialchars(number_format($amountInCr, 2) . ' Cr.');
                                                                        ?>
                                                                    </span>
                                                                </div>
                                                            <?php endif; ?>

                                                            <?php if (!empty($data->land_compensation_amount)) : ?>
                                                                <div class="budget-item">
                                                                    <span class="budget-label">Land Compensation Amount</span>
                                                                    <span class="budget-vl">
                                                                        <?php
                                                                        $LAamountInCr = $data->land_compensation_amount / 10000000;
                                                                        echo htmlspecialchars(number_format($LAamountInCr, 2) . ' Cr.');
                                                                        ?>
                                                                    </span>
                                                                </div>
                                                            <?php endif; ?>

                                                            <?php if (!empty($data->land_description)) : ?>
                                                                <div class="budget-item">
                                                                    <span class="budget-label">Description</span>
                                                                    <span class="budget-vl"><?php echo htmlspecialchars($data->land_description); ?></span>
                                                                </div>
                                                            <?php endif; ?>

                                                        </div>

                                                    <?php else : ?>

                                                        <div class="td-budget-row td-bg-light-card">
                                                            <span class="budget-label">La. Aq. Required</span>
                                                            <span class="budget-vl">No</span>
                                                        </div>

                                                    <?php endif; ?>

                                                </div>


                                            </td>

                                            <td data-title="रिमार्क">
                                                <div class="remark-td-box">
                                                    <?= htmlspecialchars($data->latest_remark ?? '') ?>
                                                    <hr class="devider-line" />
                                                    <div class="author-dt-info">
                                                        <span class="auth-name"><i class="fa fa-user"></i><?= htmlspecialchars($data->remark_by ?? '') ?></span>
                                                        <span class="auth-date"> <i class="fa fa-calendar-alt"></i><?= !empty($data->remark_date) ? date('d-m-Y h:i A', strtotime($data->remark_date)) : '' ?></span>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <h4>No data available</h4>
                                <?php endif; ?>

                           