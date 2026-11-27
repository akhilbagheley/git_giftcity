<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: noto;
            font-size: 9px;
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            border: 1px solid #1f2655;
            padding: 4px;
            vertical-align: middle;
        }

        table th {
            background: #d9d9d9;
            text-align: center;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }
    </style>
</head>

<body>

    <h2>Photo Count Report</h2>

    <table>

        <thead>
            <tr>
                <th>S.No.</th>
                <th>District(s)</th>
                <th>Agency Name</th>
                <th>Project Name</th>
                <th>Work Order Date</th>
                <th>Days Since WO</th>
                <th>Agreement Date</th>
                <th>Days Since Agreement</th>
                <th>Actual Physical Progress</th>
                <th>Expected Physical Progress</th>
                <th>Uploaded By PMIS</th>
                <th>Uploaded By Mobile</th>
                <th>Uploaded In Activity</th>
                <th>Total Photos</th>
            </tr>
        </thead>

        <tbody>

            <?php if (isset($dataList) && !empty($dataList)) {
                                            $i = 1;
                                            foreach ($dataList as $user) { ?>
                                                <tr class="text-left ">
                                                    <td class="text-center"><?= $i ?> </td>
                                                    <?php
                                                    $user->districtNames = '';
                                                    $getDistrictIDS = (!empty($user->project_districts_id) && $user->project_districts_id!='')?explode(",",$user->project_districts_id):[];
                                                    if(!empty($getDistrictIDS) && count($getDistrictIDS) > 0){
                                                        foreach($getDistrictIDS as $dkey=>$district){
                                                            if($dkey==0){
                                                                $user->districtNames .=getDistrictName($district);
                                                            }else{
                                                                $user->districtNames .=", ".getDistrictName($district);
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                    <td class="text-left"><?= $user->districtNames ?></td>
                                                    <td class="text-left"><?= $user->agency_name ?></td>
                                                    <td width="15%" class="text-center"><?= $user->project_title ?></td>



                                                    <td class="text-center"><?= ($user->work_order_issued_date!='' && $user->work_order_issued_date!='1970-01-01' && $user->work_order_issued_date!='0000-00-00')?date('d-m-Y',strtotime($user->work_order_issued_date)):'' ?></td>
                                                    <td class="text-center"><?= ($user->work_order_issued_date!='' && $user->work_order_issued_date!='1970-01-01' && $user->work_order_issued_date!='0000-00-00')?getDaysBetween2Dates($user->work_order_issued_date,date('Y-m-d')):'' ?></td>

                                                    <td class="text-center"><?= ($user->agreement_date!='' && $user->agreement_date!='1970-01-01' && $user->agreement_date!='0000-00-00')?date('d-m-Y',strtotime($user->agreement_date)):'' ?></td>
                                                    <td class="text-center"><?= ($user->agreement_date!='' && $user->agreement_date!='1970-01-01' && $user->agreement_date!='0000-00-00')?getDaysBetween2Dates($user->agreement_date,date('Y-m-d')):'' ?></td>

                                                    <td class="text-center"><?= $user->physical_progress ?></td>
                                                    <td class="text-center"><?= $user->requiredPhysicalPercentage ?></td>

                                                    <td class="text-center"><?= $user->uploadedByPMIS ?></td>
                                                    <td class="text-center"><?= $user->uploadedByMobile ?></td>
                                                    <td class="text-center"><?= $user->uploadedInActivityTotal ?></td>
                                                    <?php
                                                    $total =$user->uploadedByPMIS + $user->uploadedByMobile + $user->uploadedInActivityTotal;
                                                    ?>



                                                    <td class="text-center"><?= $total ?></td>
                                                </tr>
                                        <?php $i++;
                                            }
                                        } ?>

        </tbody>

    </table>

</body>

</html>