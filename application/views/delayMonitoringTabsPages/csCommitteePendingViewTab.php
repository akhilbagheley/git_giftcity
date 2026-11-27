<?php if(isset($stage_name) && $stage_name!=''){
  $stage_name = $stage_name;
}else{
  $stage_name='';
}?>
<table id="<?=$stage_name.'TblData'?>" class="table table-bordered table-striped">
  <?php 
    $headLable1='Less Than 30 Days';
    $headLable2='30-45 Days';
    $headLable3='45-60 Days';
    $headLable4='More than 60 Days';

    $postfixLable1='_lt_30';
    $postfixLable2='_30_45';
    $postfixLable3='_45_60';
    $postfixLable4='_gt_60';

    if( $stage_name=='financial_sanction_pending' || $stage_name=='agreement_signed_pending' || $stage_name=='technical_sanction_pending'){

      $headLable1='Less Than 15 Days';
      $headLable2='15-30 Days';
      $headLable3='30-45 Days';
      $headLable4='More than 45 Days';

      $postfixLable1='_lt_15';
      $postfixLable2='_15_30';
      $postfixLable3='_30_45';
      $postfixLable4='_gt_45';

    }

    if($stage_name=='tender_successful_pending'){

      $headLable1='Less Than 60 Days';
      $headLable2='60-90 Days';
      $headLable3='90-120 Days';
      $headLable4='More than 120 Days';

      $postfixLable1='_lt_60';
      $postfixLable2='_60_90';
      $postfixLable3='_90_120';
      $postfixLable4='_gt_120';

    }
    if($stage_name=='technical_evaluation_pending' || $stage_name=='financial_evaluation_pending'){

      $headLable1='Less Than 8 Days';
      $headLable2='8-15 Days';
      $headLable3='15-30 Days';
      $headLable4='More than 30 Days';

      $postfixLable1='_lt_8';
      $postfixLable2='_8_15';
      $postfixLable3='_15_30';
      $postfixLable4='_gt_30';

    }
    if($stage_name=='loi_issued_pending' || $stage_name=='work_order_issued_pending'){

      $headLable1='Less Than 3 Days';
      $headLable2='3-10 Days';
      $headLable3='10-15 Days';
      $headLable4='More than 15 Days';

      $postfixLable1='_lt_3';
      $postfixLable2='_3_10';
      $postfixLable3='_10_15';
      $postfixLable4='_gt_15';
    }

    ?>
  <thead class="thead-dark">
    <tr>
      <th class="text-center">Sr. No.</th>
      <th class="text-center">Agency Name</th>
      <th class="text-center">Total</th>
      <th class="text-center"><?=$headLable1?></th>
      <th class="text-center"><?=$headLable2?></th>
      <th class="text-center"><?=$headLable3?></th>
      <th class="text-center"><?=$headLable4?></th>
    </tr>
  </thead>
  <tbody>
    <?php if(isset($stageWiseData) && !empty($stageWiseData)){
      foreach($stageWiseData as $key=>$agency){
        $agency = (array)$agency;?>
    <tr>
        <td ><?=$key + 1?></td>
        <td > <?=$agency['agency_name']?></td>
        <td class="total0 text-center "><b> <?=$agency[$stage_name]?></b></td>
        <td class="status-green text-center total1" onclick="getDelayMonitoringStageRowdata('<?=$agency['agency_id']?>','<?=$stage_name?>','<?=$postfixLable1?>')"><a href="javascript:void(0);" class="text__link"> <?=$agency[$stage_name.$postfixLable1]?></td>

        <td class="status-lightbrown text-center total2" onclick="getDelayMonitoringStageRowdata('<?=$agency['agency_id']?>','<?=$stage_name?>','<?=$postfixLable2?>')"><a href="javascript:void(0);" class="text__link"> <?=$agency[$stage_name.$postfixLable2]?></td>

        <td class="status-darkbrown text-center total3" onclick="getDelayMonitoringStageRowdata('<?=$agency['agency_id']?>','<?=$stage_name?>','<?=$postfixLable3?>')"><a href="javascript:void(0);" class="text__link"> <?=$agency[$stage_name.$postfixLable3]?></td>

        <td class="status-red text-center total4" onclick="getDelayMonitoringStageRowdata('<?=$agency['agency_id']?>','<?=$stage_name?>','<?=$postfixLable4?>')"><a href="javascript:void(0);" class="text__link"> <?=$agency[$stage_name.$postfixLable4]?></td>
      </tr>
    <?php  } ?>
    <tr class="font-weight-bold bg-light">
        <td ></td>
        <td > Total</td>
        <td id="total0" class="text-center "></td>
        <td id="total1" class="text-center "></td>
        <td id="total2" class="text-center "></td>
        <td id="total3" class="text-center "></td>
        <td id="total4" class="text-center "></td>
      </tr>

    <?php }else{ ?>
     <tr>
      <td></td>
      <td></td>
      <td></td>
      <td>No Data Available!</td>
      <td></td>
      <td></td>
      <td></td>
    </tr>
    <?php }?>
  </tbody>
</table>
