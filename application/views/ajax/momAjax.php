<!DOCTYPE html>
<html>
    <head>
        <title></title>
        <style>
            .heading{font-family: "Poppins,sans-serif",serif;font-size:12px;color:black;    margin-bottom: 0px;font-weight: 900; font-family: Poppins,sans-serif}
            .logo{ height: 100px;width:150px; display: inline-block; }
            
            td{font-size:20px;padding:10px 20px;border-top: none;border-left: 1pt solid black ;border-bottom: 1pt solid black;border-right: 1pt solid black;height: 23.35pt;vertical-align: top;}
            th{padding: 10px;font-size:20px;}
            /*@page {
            border: solid black thick;
            margin: 0;
            padding: 2cm
            }*/
        </style>
    </head>
    <body>
        <div style="margin-top: -100px;">    
            <!--  <img src="http://demopwc.in/centralvista/dev-prod/assets/public/images/logo_left.PNG" class="" style="width: 300px">  -->
            <img src="<?php echo base_url('/assets/public/images/logoos.png'); ?>" style="width:70px">
        </div>
        <div style="width:500px;position: absolute;left:19%;top:5%;text-align:center;">
            <h4 class="heading"><strong><!--Minutes of meeting chaired by <?php if(!empty(@$attendees)){ echo @$attendees[0]->attendess_designation; } ?> <br>
				to review the progress of Suvidha Centre<br>-->Minutes of Meeting to review progress of <br>Kumbh Mela held on <br>
                <?php if(!empty(@$attendees)){ ?>( <?=date('l', strtotime($meeting_schedule[0]->meeting_date))?>, <?=date('j F, Y', strtotime($meeting_schedule[0]->meeting_date))?> ) <?php } ?>
            </strong>
            </h4>
            
            
        </div>
        <!--<div style="margin-left:600px;margin-top: -53px;">    
            <img src="<?php echo base_url('assets/public/images/suvidha_logopdf.jpg'); ?>" class="logo">  
        </div>  -->
        <hr style="border: 1px solid black;margin-top: 20px;">
        <?php foreach($meeting_schedule as $key =>$Value){?>
            <div class="sub_header" style="margin-left: 5px;">
                <p style="font-size: 15px;color:black;font-family: Poppins,sans-serif;font-weight: 900;margin-top: 0px;margin-bottom: 7px;"> <?php if(!empty(@$attendees)){ @$attendees[0]->attendess_designation; } ?>  A meeting was held to discuss the progress on <?=date('l', strtotime($Value->meeting_date))?>, <?=date('j F, Y', strtotime($Value->meeting_date))?>   in Prayagraj. List of participants is enclosed in Annexure.
                </p>
              </div>
        <?php }?>
        
        <p style='margin:0cm;font-size:13px;font-family:"Poppins,sans-serif;'><strong><span style="font-size:14px;">&nbsp;</span></strong></p>
        <p style='margin:0cm;font-size:15px;font-family:Poppins,sans-serif;margin-left:2.0pt;'><strong><span style="font-size:16px;color:black;margin-left: 30px;">Details of discussion</span></strong></p>
        <p style='margin:0cm;font-size:13px;font-family:Poppins,sans-serif;margin-top:.5pt;'><strong>&nbsp;</strong></p>
        <table style="margin-left:5.5pt;border-collapse:collapse;border:none;">
            <tbody>
                <thead>
                    <tr>
                        <td style="width: 11.4pt;border: 1pt solid black;background: #6a0d0c;height: 17.25pt;vertical-align: top;">
                            <p style='margin:0cm;font-size:16px;font-family:"Poppins,sans-serif;margin-top:2.2pt;margin-right:  0cm;margin-bottom:.0001pt;margin-left:.4pt;text-align:center;'><strong><span style="font-size:18px;color:white;width:10px;font-family:Poppins,sans-serif">S.No.</span></strong></p>
                        </td>
                        <td style="width:590pt;border-top: 1pt solid black;border-right: 1pt solid black;border-bottom: 1pt solid black;border-image: initial;border-left: none;background: #6a0d0c;height: 17.25pt;vertical-align: top;">
                        <p style='margin:0cm;font-size:16px;font-family:"Poppins,sans-serif;margin-top:2.45pt;margin-right:0cm;margin-bottom:.0001pt;margin-left:2.15pt;'><strong><span style="font-size:18px;color:white;font-family:Poppins,sans-serif">Discussion / Decision points</span></strong></p>
                        </td>
                        <!--  <td style="width:390pt;border-top: 1pt solid black;border-right: 1pt solid black;border-bottom: 1pt solid black;border-image: initial;border-left: none;background: #3c7ba6;height: 17.25pt;vertical-align: top;">
                        <p style='margin:0cm;font-size:16px;font-family:"Poppins,sans-serif;margin-top:2.45pt;margin-right:0cm;margin-bottom:.0001pt;margin-left:2.15pt;'><strong><span style="font-size:20px;color:white;">Action to be taken</span></strong></p>
                        </td> -->
                        </tr>
                        </thead>
                        <?php foreach($meeting_point as $key =>$Value){?>
                        <tr>
                        <td >
                        <p style='margin:0cm;font-size:15px;font-family:"Poppins,sans-serif;margin-top:5.35pt;margin-right:  0cm;margin-bottom:.0001pt;margin-left:.4pt;text-align:center;'><span style="font-size:18px;font-family:Poppins,sans-serif;"><?= $key +1;?></span></p>
                        </td>
                        <td >
                        
                        
                        <p style='margin:0cm;font-size:15px;font-family:"Poppins,sans-serif;margin-top:5.35pt;margin-right:0cm;margin-bottom:.0001pt;margin-left:2.1pt;'><span style="font-size:18px;color:#f18e08;font-family:Poppins,sans-serif;"><strong><?= $Value->point;?></strong></span></p>
                        <br>
                        <p style='margin:0cm;font-size:15px;font-family:"Poppins,sans-serif;margin-top:5.35pt;margin-right:0cm;margin-bottom:.0001pt;margin-left:2.1pt;'><span style="font-size:18px;font-family:Poppins,sans-serif;"><?php
                        $action= json_decode($Value->action); 
                        $a = 'a';
                        foreach ($action as $key => $value) {
                        echo $a.". ".$value.'<br/>';
                        $a++;
                        }
                        ?>
                        </span></p>
                        </td>
                        </tr>
                        <?php }?>
                        </tbody>
                        </table>
                        <pagebreak> 
                        <p style='margin:0cm;font-size:15px;font-family:Poppins,sans-serif;margin-left:2.0pt;text-align:center'><strong><span style="font-size:16px;color:black;margin-left:0px;">Annexure</span></strong></p>
                        <p style='margin:0cm;font-size:15px;font-family:Poppins,sans-serif;margin-left:2.0pt;'><strong><span style="font-size:16px;color:black;margin-left:0px;">Attendees</span></strong></p>
                        <p style='margin:0cm;font-size:13px;font-family:Poppins,sans-serif;margin-top:.5pt;'><strong>&nbsp;</strong></p>
                        <table style="margin-left:5.5pt;border-collapse:collapse;border:none;">
                        <tbody>
                        <tr>
                        <td style="width: 11.4pt;border: 1pt solid black;background: #6a0d0c;height: 17.25pt;vertical-align: top;">
                        <p style='margin:0cm;font-size:15px;font-family:"Poppins,sans-serif;margin-top:2.2pt;margin-right:  0cm;margin-bottom:.0001pt;margin-left:.4pt;text-align:center;'><strong><span style="font-size:19px;color:white;font-family:Poppins,sans-serif">S.No.</span></strong></p>
                        </td>
                        <td style="width: 240pt;border-top: 1pt solid black;border-right: 1pt solid black;border-bottom: 1pt solid black;border-image: initial;border-left: none;background:#6a0d0c;height: 17.25pt;vertical-align: top;">
                        <p style='margin:0cm;font-size:15px;font-family:"Poppins,sans-serif;margin-top:2.45pt;margin-right:0cm;margin-bottom:.0001pt;margin-left:2.15pt;'><strong><span style="font-size:19px;color:white;font-family:Poppins,sans-serif">Meeting Attendees</span></strong></p>
                        </td>
                        <td style="width:320px;border-top: 1pt solid black;border-right: 1pt solid black;border-bottom: 1pt solid black;border-image: initial;border-left: none;background: #6a0d0c;height: 17.25pt;vertical-align: top;">
                        <p style='margin:0cm;font-size:15px;font-family:"Poppins,sans-serif;margin-top:2.45pt;margin-right:0cm;margin-bottom:.0001pt;margin-left:2.15pt;'><strong><span style="font-size:19px;color:white;font-family:Poppins,sans-serif">Designation</span></strong></p>
                        </td>
                        <td style="width:250px;border-top: 1pt solid black;border-right: 1pt solid black;border-bottom: 1pt solid black;border-image: initial;border-left: none;background: #6a0d0c;height: 17.25pt;vertical-align: top;" >
                        <p style='margin:0cm;font-size:15px;font-family:"Poppins,sans-serif;margin-top:2.45pt;margin-right:0cm;margin-bottom:.0001pt;margin-left:2.15pt;'><strong><span style="font-size:19px;color:white;width: 200px;font-family:Poppins,sans-serif">Organization Name</span></strong></p>
                        </td>
                        </tr>
                        <?php 
                        if(!empty($attendees)){
                        foreach($attendees as $key =>$Val){?>
                        <tr>
                        <td >
                        <p style='margin:0cm;font-size:15px;font-family:"Poppins,sans-serif;margin-top:5.35pt;margin-right:  0cm;margin-bottom:.0001pt;margin-left:.4pt;text-align:center;'><span style="font-size:19px;font-family:Poppins,sans-serif;"><?= $key +1;?></span></p>
                        </td> <td >
                        <p style='margin:0cm;font-size:15px;font-family:"Poppins,sans-serif;margin-top:5.35pt;margin-right:  0cm;margin-bottom:.0001pt;margin-left:.4pt;text-align:center;'><span style="font-size:19px;font-family:Poppins,sans-serif;"><?= $Val->attendess_name;?></span></p>
                        </td> <td >
                        <p style='margin:0cm;font-size:15px;font-family:"Poppins,sans-serif;margin-top:5.35pt;margin-right:  0cm;margin-bottom:.0001pt;margin-left:.4pt;text-align:center;'><span style="font-size:19px;font-family:Poppins,sans-serif;"><?= $Val->attendess_designation;?></span></p>
                        </td> <td >
                        <p style='margin:0cm;font-size:15px;font-family:"Poppins,sans-serif;margin-top:5.35pt;margin-right:  0cm;margin-bottom:.0001pt;margin-left:.4pt;text-align:center;'><span style="font-size:19px;font-family:Poppins,sans-serif;"><?= $Val->attendess_organisation;?></span></p>
                        </td>
                        </tr>
                        <?php } } ?>
                        </tbody>
                        </table>
                        
                        
                        
                        
                        
                        </body>
                        </html>
                        
                        
                        
                                                