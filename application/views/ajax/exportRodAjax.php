<!DOCTYPE html>
<html>

<head>
    <title></title>
    <style>
        .heading {
            font-family: "Times New Roman", serif;
            font-size: 12px;
            color: black;
            margin-bottom: 0px;
            font-weight: 900;
            font-family: Poppins, sans-serif
        }

        .logo {
            height: 100px;
            width: 150px;
            display: inline-block;
        }

        td {
            font-size: 20px;
            padding: 10px 20px;
            border-top: none;
            border-left: 1pt solid black;
            border-bottom: 1pt solid black;
            border-right: 1pt solid black;
            height: 23.35pt;
            vertical-align: top;
        }

        th {
            padding: 10px;
            font-size: 20px;
        }

        /*@page {
            border: solid black thick;
            margin: 0;
            padding: 2cm
        }*/
    </style>
</head>

<body><?php if (!empty($meeting_data)) {
    $p = 1;
    $pCount = count($meeting_data);
            foreach ($meeting_data as $keyM => $valData) {
                if (!empty($valData['meeting_schedule']) && !empty($valData['attendees'])) {
        ?>


                <div style="margin-top: -70px;">
                    <img src="<?= base_url() ?>/assets/public/images/logo-new-white.jpg" style="width:100px">
                </div>
                <div style="width:500px;position: absolute;left:19%;top:7%;text-align:center;">
                    <h4 class="heading"><strong>Record of Discussion of meeting chaired by <?= $valData['attendees'][0]->attendess_designation ?> <br>
                            to review the progress of Central Vista Project<br>
                            ( <?= date('l', strtotime($valData['meeting_schedule'][0]->meeting_date)) ?>, <?= date('j F, Y', strtotime($valData['meeting_schedule'][0]->meeting_date)) ?> )
                        </strong>
                    </h4>
                </div>
                <div style="margin-left:600px;margin-top: -100px;">
                    <img src="<?= base_url(); ?>/assets/public/images/cpwd_1.png" class="logo">
                </div> <br />
                <hr style="border: 1px solid black;">
                <?php
                    if (!empty($valData['meeting_schedule'])) {
                        foreach ($valData['meeting_schedule'] as $key => $ValM) { ?>
                        <div class="sub_header" style="margin-left: 5px;">
                            <p style="font-size: 15px;color:black;font-family: Poppins,sans-serif;font-weight: 900;margin-top: 0px;margin-bottom: 7px;"> <?= $valData['attendees'][0]->attendess_designation ?> chaired a meeting in Ministry of Housing and Urban Affairs, regarding development/redevelopment of Central Vista on <?= date('l', strtotime($ValM->meeting_date)) ?>, <?= date('j F, Y', strtotime($ValM->meeting_date)) ?> in Delhi. List of participants is enclosed in Annexure.
                            </p>

                        </div>
                <?php }
                    } ?>

                <p style='margin:0cm;font-size:13px;font-family:"Georgia",serif;'><strong><span style="font-size:14px;">&nbsp;</span></strong></p>
                <p style='margin:0cm;font-size:15px;font-family:Poppins,sans-serif;margin-left:2.0pt;'><strong><span style="font-size:16px;color:black;margin-left: 30px;">Details of discussion</span></strong></p>
                <p style='margin:0cm;font-size:13px;font-family:Poppins,sans-serif;margin-top:.5pt;'><strong>&nbsp;</strong></p>
                <table style="margin-left:5.5pt;border-collapse:collapse;border:none;">
                    <tbody>
                        <thead>
                            <tr>
                                <td style="width: 11.4pt;border: 1pt solid black;background: #3c7ba6;height: 17.25pt;vertical-align: top;">
                                    <p style='margin:0cm;font-size:16px;font-family:"Georgia",serif;margin-top:2.2pt;margin-right:  0cm;margin-bottom:.0001pt;margin-left:.4pt;text-align:center;'><strong><span style="font-size:18px;color:white;width:10px;">S.No.</span></strong></p>
                                </td>
                                <td style="width:590pt;border-top: 1pt solid black;border-right: 1pt solid black;border-bottom: 1pt solid black;border-image: initial;border-left: none;background: #3c7ba6;height: 17.25pt;vertical-align: top;">
                                    <p style='margin:0cm;font-size:16px;font-family:"Georgia",serif;margin-top:2.45pt;margin-right:0cm;margin-bottom:.0001pt;margin-left:2.15pt;'><strong><span style="font-size:18px;color:white;">Discussion / Decision points</span></strong></p>
                                </td>

                            </tr>
                        </thead>
                        <?php
                        if (!empty($valData['meeting_point'])) {
                            foreach ($valData['meeting_point'] as $key => $Value) { ?>
                                <tr>
                                    <td>
                                        <p style='margin:0cm;font-size:15px;font-family:"Georgia",serif;margin-top:5.35pt;margin-right:  0cm;margin-bottom:.0001pt;margin-left:.4pt;text-align:center;'><span style="font-size:18px;"><?= $key + 1; ?></span></p>
                                    </td>
                                    <td>


                                        <p style='margin:0cm;font-size:15px;font-family:"Georgia",serif;margin-top:5.35pt;margin-right:0cm;margin-bottom:.0001pt;margin-left:2.1pt;'><span style="font-size:18px;color:#f18e08;"><strong><?= $Value->point; ?></strong></span></p>
                                        <br>
                                        <p style='margin:0cm;font-size:15px;font-family:"Georgia",serif;margin-top:5.35pt;margin-right:0cm;margin-bottom:.0001pt;margin-left:2.1pt;'><span style="font-size:18px;"><?php
                                                                                                                                                                                                                    $action = json_decode($Value->action);
                                                                                                                                                                                                                    $a = 'a';
                                                                                                                                                                                                                    foreach ($action as $key => $value) {
                                                                                                                                                                                                                        echo $a . ". " . $value . '<br/>';
                                                                                                                                                                                                                        $a++;
                                                                                                                                                                                                                    }
                                                                                                                                                                                                                    ?>
                                            </span></p>
                                    </td>
                                </tr>
                        <?php }
                        } ?>
                    </tbody>
                </table>
                <pagebreak>
                    <p style='margin:0cm;font-size:15px;font-family:Poppins,sans-serif;margin-left:2.0pt;text-align:center'><strong><span style="font-size:16px;color:black;margin-left:0px;">Annexure</span></strong></p>
                    <p style='margin:0cm;font-size:15px;font-family:Poppins,sans-serif;margin-left:2.0pt;'><strong><span style="font-size:16px;color:black;margin-left:0px;">Attendees</span></strong></p>
                    <p style='margin:0cm;font-size:13px;font-family:Poppins,sans-serif;margin-top:.5pt;'><strong>&nbsp;</strong></p>
                    <table style="margin-left:5.5pt;border-collapse:collapse;border:none;">
                        <tbody>
                            <tr>
                                <td style="width: 11.4pt;border: 1pt solid black;background: #3c7ba6;height: 17.25pt;vertical-align: top;">
                                    <p style='margin:0cm;font-size:15px;font-family:"Georgia",serif;margin-top:2.2pt;margin-right:  0cm;margin-bottom:.0001pt;margin-left:.4pt;text-align:center;'><strong><span style="font-size:19px;color:white;">S.No.</span></strong></p>
                                </td>
                                <td style="width: 240pt;border-top: 1pt solid black;border-right: 1pt solid black;border-bottom: 1pt solid black;border-image: initial;border-left: none;background:#3c7ba6;height: 17.25pt;vertical-align: top;">
                                    <p style='margin:0cm;font-size:15px;font-family:"Georgia",serif;margin-top:2.45pt;margin-right:0cm;margin-bottom:.0001pt;margin-left:2.15pt;'><strong><span style="font-size:19px;color:white;">Meeting Attendees</span></strong></p>
                                </td>
                                <td style="width:320px;border-top: 1pt solid black;border-right: 1pt solid black;border-bottom: 1pt solid black;border-image: initial;border-left: none;background: #3c7ba6;height: 17.25pt;vertical-align: top;">
                                    <p style='margin:0cm;font-size:15px;font-family:"Georgia",serif;margin-top:2.45pt;margin-right:0cm;margin-bottom:.0001pt;margin-left:2.15pt;'><strong><span style="font-size:19px;color:white;">Designation</span></strong></p>
                                </td>
                                <td style="width:250px;border-top: 1pt solid black;border-right: 1pt solid black;border-bottom: 1pt solid black;border-image: initial;border-left: none;background: #3c7ba6;height: 17.25pt;vertical-align: top;">
                                    <p style='margin:0cm;font-size:15px;font-family:"Georgia",serif;margin-top:2.45pt;margin-right:0cm;margin-bottom:.0001pt;margin-left:2.15pt;'><strong><span style="font-size:19px;color:white;width: 200px;">Organization Name</span></strong></p>
                                </td>
                            </tr>
                            <?php
                            if (!empty($valData['attendees'])) {
                                foreach ($valData['attendees'] as $key => $Val) { ?>
                                    <tr>
                                        <td>
                                            <p style='margin:0cm;font-size:15px;font-family:"Georgia",serif;margin-top:5.35pt;margin-right:  0cm;margin-bottom:.0001pt;margin-left:.4pt;text-align:center;'><span style="font-size:19px;"><?= $key + 1; ?></span></p>
                                        </td>
                                        <td>
                                            <p style='margin:0cm;font-size:15px;font-family:"Georgia",serif;margin-top:5.35pt;margin-right:  0cm;margin-bottom:.0001pt;margin-left:.4pt;text-align:center;'><span style="font-size:19px;"><?= $Val->attendess_name; ?></span></p>
                                        </td>
                                        <td>
                                            <p style='margin:0cm;font-size:15px;font-family:"Georgia",serif;margin-top:5.35pt;margin-right:  0cm;margin-bottom:.0001pt;margin-left:.4pt;text-align:center;'><span style="font-size:19px;"><?= $Val->attendess_designation; ?></span></p>
                                        </td>
                                        <td>
                                            <p style='margin:0cm;font-size:15px;font-family:"Georgia",serif;margin-top:5.35pt;margin-right:  0cm;margin-bottom:.0001pt;margin-left:.4pt;text-align:center;'><span style="font-size:19px;"><?= $Val->attendess_organisation; ?></span></p>
                                        </td>
                                    </tr>
                            <?php }
                            } ?>
                        </tbody>
                    </table>
              <div style="page-break-before:always">&nbsp;</div>
              <?php } $p++;}} else{
            echo 'No data found';
        }?>

</body>

</html>