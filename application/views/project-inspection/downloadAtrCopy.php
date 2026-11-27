<!DOCTYPE html>
<html lang="utf-8">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujjain Simhastha 2028 - ATR Inspection</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .report-title {
            font-weight: bold;
            margin-bottom: 10px;
        }

        .report-info {
            font-style: italic;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            /* background-color: #f2f2f2; */
            background-color: yellow;
        }

        .section-header {
            font-weight: bold;
            /* background-color: #e6e6e6; */
            background-color: yellow;
        }

        .sub-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        .sub-table th,
        .sub-table td {
            border: 1px solid #ccc;
            padding: 5px;
        }

        .divider {
            border-top: 1px solid #000;
            margin: 10px 0;
        }
    </style>
</head>
<style>
    body {
        font-family: 'noto';
    }
</style>


<body>
    <div style="width:100%; background:#f5f9ff; border-top:4px solid #0056a3; padding:12px 20px; box-sizing:border-box; font-family: Arial, sans-serif;">

        <table style="width:100%; border-collapse:collapse; border:0; margin:0;">
            <tr>
                <!-- Left Section -->
                <td style="width:30%; vertical-align:middle; border:0;    padding: 0;">
                    <div style="display:flex; align-items:center;">
                        <img src="<?= base_url('new_assets/images/mp-logo.png') ?>" alt="MP Logo" style="height:75px; margin-right:10px;">
                        <div>
                            <div style="font-size:14px; color:#333;">Government of</div>
                            <div style="font-size:18px; font-weight:bold; color:#000;">Madhya Pradesh</div>
                        </div>
                    </div>
                </td>

                <!-- Center Section -->
                <td style="    padding: 0;width:40%; text-align:center; vertical-align:middle; border:0;">
                    <div style="
    font-size:26px; 
    font-weight:800; 
    letter-spacing:1px;
    background: linear-gradient(135deg, #023e8a 0%, #0077b6 20%, #00bcd4 55%, #c08127 80%, #ff9933 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
">
                        Ujjain Simhasth 2028
                    </div>

                    <div style="font-size:14px; color:#555; margin-top:4px;">
                        Random Inspection
                    </div>
                </td>

                <!-- Right Section -->
                <td style="    padding: 0;width:30%; text-align:right; vertical-align:middle; border:0;">
                    <img src="<?= base_url('assets/public/images/logoMain.png') ?>" alt="Logo" style="height:75px;">
                </td>
            </tr>
        </table>
    </div>
                <table width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse; font-family:Arial, sans-serif; font-size:13px;">
                   
                                <tr>
                                    <th colspan="2" style="background:#0056a3; border:1px solid #0056a3; color:#ffffff; text-align:left; padding:8px;">Project Details</th>
                                </tr>
                                <?php if (!empty($inspectionProjectInfo)) { ?>
                                    <?php foreach ($inspectionProjectInfo as $project) { ?>
                                        <tr>
                                            <td>Project Name</td>
                                            <td> <?= htmlspecialchars($project->project_title, ENT_QUOTES, 'UTF-8'); ?></td>
                                        </tr>
                                        <tr>
                                            <td>Project Description</td>
                                            <td><?= $project->project_details; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Lead Department</td>
                                            <td><?= getAgencyNameById($project->project_department_id) ?></td>
                                        </tr>
                                        <tr>
                                            <td>Executing Agencies</td>
                                            <td><?= getAgencyNameById($project->executing_agency_id) ?></td>
                                        </tr>
                                    <?php }; ?>
                                <?php }; ?>

                                <tr>
                                    <th colspan="2" style="background:#0056a3; border:1px solid #0056a3; color:#ffffff; text-align:left; padding:8px;">Inspection Details</th>
                                </tr>
                                <tr>
                                    <td>Inspection Date :</td>
                                    <td><?= !empty($ActionSummaryData->start_date) ? date('d-m-Y', strtotime($ActionSummaryData->start_date))  : '' ?>
                                        To
                                        <?= !empty($ActionSummaryData->end_date)  ? date('d-m-Y', strtotime($ActionSummaryData->end_date)) : ''  ?>
                                    </td>
                                </tr>

                                <?php
                                if (!empty($inspectionUserReport['data'])) {
                                    foreach ($inspectionUserReport['data'] as $inspectionUserDetails) { ?>
                                        <tr>
                                            <td>Inspection Users : </th>
                                            <td><?= $inspectionUserDetails['officer_name'] ?>
                                                <p> Inspection Date <?= !empty($inspectionUserDetails['inspection_date'])  ? date('d-m-Y', strtotime($inspectionUserDetails['inspection_date'])) : ''  ?></p>
                                                <p> Inspection Remark <?= !empty($inspectionUserDetails['inspection_remark'])  ? $inspectionUserDetails['inspection_remark'] : ''  ?></p>
                                                <p>Document
                                                    <?php if (!empty($inspectionUserDetails['report_file'])) { ?>
                                                        <a href="<?= base_url('uploads/inspection_document/' . $inspectionUserDetails['report_file']) ?>" target="_blank">
                                                            View File
                                                        </a>
                                                    <?php } ?>
                                                </p>
                                            </td>
                                        </tr>
                                <?php }
                                } ?>

                </table>

                <table width="100%" cellpadding="6" cellspacing="0"
                    style="border-collapse:collapse; border:1px solid #0b2c3d; margin-bottom:15px; background:#ffffff; box-shadow:0 2px 4px rgba(0,0,0,0.08);">

                    <tr>
                        <th colspan="3"
                            style="background:#0056a3; border:1px solid #0056a3; color:#ffffff; text-align:left; padding:10px; font-size:14px;">
                            Inspection Observation
                        </th>
                    </tr>

                    <tr>
                        <th style="border:1px solid #0b2c3d; background:#e6f0f7; color:#000; text-align:left; padding:8px; width:60px;">
                            Sr.No
                        </th>

                        <th style="border:1px solid #0b2c3d; background:#e6f0f7; color:#000; text-align:left; padding:8px; width:360px;">
                            Observation Question
                        </th>

                        <th style="border:1px solid #0b2c3d; background:#e6f0f7; color:#000; text-align:left; padding:8px; width:360px;">
                            Observation Reply
                        </th>

                    </tr>

                    <?php
                    $i = 1;
                    if (!empty($observationData)) {
                        foreach ($observationData as $observationDataVal) {
                    ?>
                            <tr>
                                <td style="border:1px solid #0b2c3d; padding:8px; vertical-align:top;">
                                    <?= $i; ?>
                                </td>
                                <td style="border:1px solid #0b2c3d; padding:8px; vertical-align:top;">
                                    <?= $observationDataVal['observation_text'] ?>
                                </td>
                                <td style="border:1px solid #0b2c3d; padding:8px; vertical-align:top;">
                                    <?= $observationDataVal['observation_answer'] ?>
                                    <?php 
                                     if(!empty($observationDataVal['observation_answer_second'])){
                                      echo "<p> Latest Remark : ".$observationDataVal['observation_answer_second'].'</p>'; 
                                     }
                                    ?>
                                </td>
                            </tr>
                    <?php
                            $i++;
                        }
                    }
                    ?>
                </table>


                <table width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse; border:1px solid #0b2c3d; margin-bottom:15px;">
                    <tr>
                        <th colspan="3" style="background:#0056a3; border:1px solid #0056a3; color:#ffffff; text-align:left; padding:8px;">Inspection & Action Taken Remark</th>
                    </tr>
                    <tr>
                        <th style="border:1px solid #0b2c3d; background:#e6f0f7; color:#000; text-align:left; padding:8px; width:60px;">
                            Sr.No
                        </th>

                        <th style="border:1px solid #0b2c3d; background:#e6f0f7; color:#000; text-align:left; padding:8px; width:320px;">
                            Inspection Remark
                        </th>

                        <th style="border:1px solid #0b2c3d; background:#e6f0f7; color:#000; text-align:left; padding:8px; width:320px;">
                            Action Taken Remark
                        </th>

                    </tr>
                    <?php
                    $i = 1;
                    if (!empty($inspectionRemark)) {
                        foreach ($inspectionRemark as $inspectionRemarkVal) { ?>
                            <tr>
                                <td style="border:1px solid #0b2c3d; padding:8px; vertical-align:top;"><?= $i; ?></td>
                                <td style="border:1px solid #0b2c3d; padding:8px; vertical-align:top;"><?= $inspectionRemarkVal->remark_for_inspection_report ?></td>
                                <td style="border:1px solid #0b2c3d; padding:8px; vertical-align:top;"><?= $inspectionRemarkVal->remark_for_action_taken ?> </td>
                            </tr>
                    <?php $i++;
                        }
                    } ?>
                </table>


                <table width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse; border:1px solid #0b2c3d; margin-bottom:15px;">
                    <tr>
                        <th colspan="3" style="background:#0056a3; border:1px solid #0056a3; color:#ffffff; text-align:left; padding:8px;">Inspection Upload Document</th>
                    </tr>

                    <tr>
                        <th style="border:1px solid #0b2c3d; background:#e6f0f7; color:#000; text-align:left; padding:8px; width:60px;">
                            Sr.No
                        </th>

                        <th style="border:1px solid #0b2c3d; background:#e6f0f7; color:#000; text-align:left; padding:8px; width:380px;">
                            Document Name
                        </th>

                        <th style="border:1px solid #0b2c3d; background:#e6f0f7; color:#000; text-align:left; padding:8px; width:180px;">
                            Document File
                        </th>

                    </tr>

                    <?php
                    $i = 1;
                    if (!empty($inspectionUploadDocument)) {
                        foreach ($inspectionUploadDocument as $inspectionUploadDocumentVal) {

                    ?>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= $inspectionUploadDocumentVal->document_name ?></td>
                                <td> <a href="<?= base_url('uploads/inspection_document/' . $inspectionUploadDocumentVal->document_file) ?>" target="_blank" class="btn btn-sm btn-info">
                                        <i class="fa fa-download"></i> View
                                    </a></td>
                            </tr>
                    <?php $i++;
                        }
                    } ?>
                </table>


                <table width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse; border:1px solid #0b2c3d; margin-bottom:15px;">

                    <!-- ===== First Section ===== -->
                    <tr>
                        <td colspan="2"><strong>Note:</strong></td>
                    </tr>

                    <tr>
                        <td style="border:2px solid #0b2c3d; height:60px;" colspan="2"></td>
                    </tr>

                    <tr>
                        <td width="70%">
                            <strong>Date:</strong>
                             <br>
                             <strong>Name:</strong> 
                            <br>
                             <strong>Designation:</strong> 
                        </td>
                        <td width="30%" align="center">
                            <div style="border:2px solid #0b2c3d; height:60px; width:150px; margin:auto;"></div>
                            <br>
                            <strong>ATR Officer Signature</strong>
                           
                        </td>
                    </tr>


                    <!-- ===== Second Section ===== -->
                    <tr>
                        <td colspan="2" style="padding-top:30px;"><strong>Note:</strong></td>
                    </tr>

                    <tr>
                        <td colspan="2" style="border:2px solid #0b2c3d; height:60px;"></td>
                    </tr>

                    <tr>
                        <td width="70%">
                            <strong>Date:</strong>
                             <br>
                             <strong>Name:</strong> 
                            <br>
                             <strong>Designation:</strong> 
                            
                        </td>
                        <td width="30%" align="center">
                            <div style="border:2px solid #0b2c3d; height:60px; width:150px; margin:auto;"></div>
                            <br>
                            <strong>ATR Approval Officer Signature</strong>
                           
                        </td>
                    </tr>

                </table>


            