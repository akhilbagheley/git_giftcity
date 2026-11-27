<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f8f8f8
        }

        @page {
            margin: 0;
        }

        .font-size-16 {
            font-size: 16px;
        }

        .card {
            border: 1px solid #fbcaac !important;
            border-radius: 5px !important;
            padding: 15px;
            text-align: center;
            background-color: #fbcaac;
            width: 100%;
        }

        .main-card {
            width: 100%;
        }

        .width-33 {
            width: 20%;
            float: left;
        }
    </style>
</head>

<body>
    <div>
        <img src="<?= base_url('assets/public/images/pdf-head.png') ?>" alt="" width="100%">
    </div>
    <h3 style="text-align:center;margin-bottom:10px;"><?= $basicInfo['project_title']; ?></h3>
    <div style="margin-top: 0px; padding: 0 20px;">
        <h2 style="font-size: 16px;">Basic Information</h2>
        <table class="main-card" style="width: 100%; ">
            <tr>
                <td class="width-33 card">
                    <div class="card-box">
                        <p>Critical Project</p>
                        <h6 style="font-size: 14px;"><?= $basicInfo['critical_project']; ?></h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Budget Type </span>
                        <h6 style="font-size: 14px;"><?= $basicInfo['budget_type']; ?></h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Starting Date </span>
                        <h6 style="font-size: 14px;"><?= $basicInfo['starting_date']; ?> <br> <?= $basicInfo['starting_date_days']; ?> days</h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Expected<br>Completion Date</span>
                        <h6 style="font-size: 14px;"><?= $basicInfo['expected_completion_date']; ?> <br> <?= $basicInfo['expected_completion_date_days']; ?> days</h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Fund Sanctioned</span>
                        <h6 style="font-size: 14px;"><?= (isset($projectFinancial['fund_sanctioned']) && $projectFinancial['fund_sanctioned'] > 0) ? $projectFinancial['fund_sanctioned'] : "-"; ?></h6>
                    </div>
                </td>

            </tr>
        </table>

    </div>
    <div style="margin-top: 10px; padding: 0 20px;">
        <h2 style="font-size: 16px;">Important Dates</h2>
        <table class="main-card" style="width: 100%;">
            <tr>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Committee Approval</span>
                        <h6 style="font-size: 14px;"><?= $importantDate['committee_approval'] ?? '-'; ?></h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Mantri Parishad Samiti Approval </span>
                        <h6 style="font-size: 14px;"><?= isset($importantDate['mantri_parishad_samiti_approval']) ? date('d-m-Y', strtotime($importantDate['mantri_parishad_samiti_approval'])) : "-"; ?></h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>DPR Started </span>
                        <h6 style="font-size: 14px;"><?= isset($importantDate['dpr_started']) ? date('d-m-Y', strtotime($importantDate['dpr_started'])) : "-"; ?></h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>DPR Completion</span>
                        <h6 style="font-size: 14px;"><?= isset($importantDate['dpr_completion']) ? date('d-m-Y', strtotime($importantDate['dpr_completion'])) : "-"; ?></h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Technical Sanction</span>
                        <h6 style="font-size: 14px;"><?= isset($importantDate['technical_sanction']) ? date('d-m-Y', strtotime($importantDate['technical_sanction'])) : "-"; ?></h6>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Administrative Sanction</span>
                        <h6 style="font-size: 14px;"><?= isset($importantDate['administrative_sanction']) ? date('d-m-Y', strtotime($importantDate['administrative_sanction'])) : "-"; ?></h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Tender Publication</span>
                        <h6 style="font-size: 14px;"><?= $importantDate['tender_publication'] ?? '-'; ?></h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Tender Closing </span>
                        <h6 style="font-size: 14px;"><?= $importantDate['tender_closing'] ?? '-'; ?></h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Technical Evaluation</span>
                        <h6 style="font-size: 14px;"><?= $importantDate['technical_evaluation'] ?? '-'; ?><br>
                            524 days</h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Financial Evaluation</span>
                        <h6 style="font-size: 14px;"><?= $importantDate['financial_evaluation'] ?? '-'; ?></h6>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Financial Sanction</span>
                        <h6 style="font-size: 14px;"><?= $importantDate['financial_sanction'] ?? '-'; ?></h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>LOI </span>
                        <h6 style="font-size: 14px;"><?= $importantDate['loi']; ?></h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Agreement </span>
                        <h6 style="font-size: 14px;"><?= $importantDate['agreement']; ?></h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Work Order Issued</span>
                        <h6 style="font-size: 14px;"><?= $importantDate['work_order_issued']; ?></h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Work Completion</span>
                        <h6 style="font-size: 14px;"><?= $importantDate['work_completion']; ?></h6>
                    </div>
                </td>
            </tr>
        </table>

    </div>
    <div style="margin-top: 10px; padding: 0 20px;">
        <h2 style="font-size: 16px;">Project Financials</h2>
        <table class="main-card" style="width: 100%;">
            <tr>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Committee Approval</span>
                        <h6 style="font-size: 14px;"><?= (isset($projectFinancial['committee_approval']) && $projectFinancial['committee_approval'] > 0) ? number_format($projectFinancial['committee_approval'], 2) . " Cr." : "-"; ?></h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Mantri Parishad Samiti Approval </span>
                        <h6 style="font-size: 14px;"><?= (isset($projectFinancial['mantri_parishad_samiti_approval']) && $projectFinancial['mantri_parishad_samiti_approval'] > 0) ? number_format($projectFinancial['mantri_parishad_samiti_approval'], 2) . " Cr." : "-"; ?></h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Land Acquisition </span>
                        <h6 style="font-size: 14px;"><?= (isset($projectFinancial['land_acquisition']) && $projectFinancial['land_acquisition'] > 0) ? number_format($projectFinancial['land_acquisition'], 2) . " Cr." : "-"; ?></h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Compensation</span>
                        <h6 style="font-size: 14px;"><?= (isset($projectFinancial['compensation']) && $projectFinancial['compensation'] > 0) ? number_format($projectFinancial['compensation'], 2) . " Cr." : "-"; ?></h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Technical Sanction</span>
                        <h6 style="font-size: 14px;"><?= (isset($projectFinancial['technical_sanction']) && $projectFinancial['technical_sanction'] > 0)
                                                            ? number_format($projectFinancial['technical_sanction'], 2) . " Cr."
                                                            : "-"; ?></h6>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Administrative Sanction</span>
                        <h6 style="font-size: 14px;"><?= (isset($projectFinancial['administrative_sanction']) && $projectFinancial['administrative_sanction'] > 0) ? number_format($projectFinancial['administrative_sanction'], 2) . " Cr." : "-"; ?></h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Agreement</span>
                        <h6 style="font-size: 14px;"><?= (isset($projectFinancial['agreement']) && $projectFinancial['agreement'] > 0) ? number_format($projectFinancial['agreement'], 2) . " Cr." : "-"; ?></h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Financial Sanctioned</span>
                        <h6 style="font-size: 14px;"><?= (isset($projectFinancial['fund_sanctioned']) && $projectFinancial['fund_sanctioned'] > 0) ? $projectFinancial['fund_sanctioned']: "-"; ?></h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Fund Released</span>
                        <h6 style="font-size: 14px;"><?= (isset($projectFinancial['fund_released']) && $projectFinancial['fund_released'] > 0) ? number_format($projectFinancial['fund_released'], 2) . " Cr." : "-"; ?></h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Fund Utilized</span>
                        <h6 style="font-size: 14px;"><?= (isset($projectFinancial['fund_utilized']) && $projectFinancial['fund_utilized'] > 0) ? number_format($projectFinancial['fund_utilized'], 2) . " Cr." : "-"; ?></h6>
                    </div>
                </td>
            </tr>

        </table>

    </div>
    <div style="margin-top: 10px; padding: 0 20px;">
        <table class="main-card" style="width: 100%;">
            <tr>
                <td style="width:48%; background-color: #b38ce3; padding: 10px;">
                    <div class="actualProg">
                        <h2 style="font-size: 16px;">Physical Progress</h2>
                        <div class="progress">
                            <div>
                                <p><?php if (!empty($currentProjectData)) {
                                        echo $currentProjectData[0]['actualProgress'] . "%";
                                    } else {
                                        echo "0%";
                                    } ?></p>
                            </div>
                        </div>
                    </div>

                </td>
                <td style="width:48%;background-color: #f7931e; padding: 10px;">
                    <div class="requiredProg">
                        <h2 style="font-size: 16px;">Financial Progress</h2>
                        <div class="progress">
                            <div>
                                <p><?php if (!empty($currentProjectData)) {
                                        echo $currentProjectData[0]['requiredPercentage'] . "%";
                                    } ?></p>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    </div>
    <div style="margin-top: 10px; padding: 0 20px;">
        <h2 style="font-size: 16px;">Stakeholders</h2>
        <table class="main-card" style="width: 100%;">
            <tr>

                <?php if (!empty($stackeholder)) {
                    foreach ($stackeholder as $agencData) { ?>
                        <td class="width-33 card">
                            <div class="card-box">
                                <span><?= $agencData->agency_name; ?></span>
                            </div>
                        </td>
                <?php }
                } ?>
            </tr>
        </table>
    </div>
    <!-- <div style="margin-top: 10px; padding: 0 20px;">
        <h2 style="font-size: 16px;">Contact Information</h2>
         <table class="main-card" style="width: 100%;page-break-before: always;padding-top:10px;">

            <tr>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Administrative Sanction</span>
                        <h6 style="font-size: 14px;">10-01-2024</h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Tender Publication</span>
                        <h6 style="font-size: 14px;">01-01-2024</h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Tender Closing </span>
                        <h6 style="font-size: 14px;">2025-04-01</h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Technical Evaluation</span>
                        <h6 style="font-size: 14px;">2026-08-31<br>
                        524 days</h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Financial Evaluation</span>
                        <h6 style="font-size: 14px;">2026-08-31</h6>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Financial Sanction</span>
                        <h6 style="font-size: 14px;">10</h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>LOI </span>
                        <h6 style="font-size: 14px;">01-01-2024</h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Agreement </span>
                        <h6 style="font-size: 14px;">2025-04-01</h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Work Order Issued</span>
                        <h6 style="font-size: 14px;">2026-08-31<br>
                        524 days</h6>
                    </div>
                </td>
                <td class="width-33 card">
                    <div class="card-box">
                        <span>Work Completion</span>
                        <h6 style="font-size: 14px;">2026-08-31</h6>
                    </div>
                </td>
            </tr>
        </table> 
    </div> -->
</body>

</html>