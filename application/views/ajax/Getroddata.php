<?php
if (!empty($roddata)) {
  // $newArry = [];
  // foreach ($roddata as $key => $value) {
  //   $newArry[] = date('d-m-Y', strtotime($value['rod_date']));
  // }
  

  // $sorted = array();
  // $unique_year = [];
  // foreach ($newArry as $key => $row) {
  //   $sorted_year[$key] = $row;
  // }
  // array_multisort($sorted_year, SORT_ASC, $newArry);
  // $unique_year = array_unique($sorted_year);

  // echo '<pre>';
  // print_r($unique_year);


  foreach ($roddata as $key => $value) {
?>
    <div class="row mrgin_tp doc_row_<?= $key ?>">
      <div class="col-md-6 greed_ht">
        <P class="meeting_txt"><span class="date_cr">
            <?php
            echo date('d-m-Y', $key);
            ?>
          </span></P>
      </div>
      <div class="col-md-6 greed_ht ml_20">
        <ul class="list-inline actions_btn meeting_schedule_action5 mb-0">
          <?php $docs = ($value!='') ? explode(',', $value ) : [];
          // print_data($docs);
         
          foreach($docs as $docKey =>$doc){
            
            if($doc==""){
              continue;
            }
            
            if($docKey < 1){
          ?>
          
          <li style="padding: 2px 8px;border-radius: 4px;cursor: pointer;" class="m-0" id="doc_<?= $docKey ?>">
            <?php
           // $reqPresentationfileWithExtencion = substr(strrchr($doc, '.'), 1);
           $reqPresentationfileWithExtencion = explode('.', $doc);
           $reqPresentationfileWithExtencion = end($reqPresentationfileWithExtencion);
            if ($reqPresentationfileWithExtencion == 'pdf') {
            ?>
              <a title="<?php echo $doc; ?>" class="m-1" href="<?= base_url('uploads/rod/') . trim($doc); ?>" target="_blank"><i class="fas fa-file-pdf text-danger"></i></a>

            <?php } elseif ($reqPresentationfileWithExtencion == 'docx') { ?>

              <a title="<?php echo $doc; ?>" class="m-1" href="<?= base_url('uploads/rod/' . $doc . ''); ?>" download><i class="fas fa-file-word text-primary"></i></a>

            <?php } elseif ($reqPresentationfileWithExtencion == 'ppt' || $reqPresentationfileWithExtencion == 'pptm' || $reqPresentationfileWithExtencion == 'pptx') { ?>
              <?php if ($reqPresentationfileWithExtencion == 'pptm') { ?>

                <a title="<?php echo $doc; ?>" class="m-1" href="<?= base_url('uploads/rod/' . $doc . ''); ?>" download> <i class="fas fa-file-powerpoint text-warning"></i></a>

              <?php } else { ?>

                <a href="javascript:void(0)" title="<?php echo $doc; ?>" onclick="pptModalClick('https://view.officeapps.live.com/op/view.aspx?src=<?= base_url('uploads/rod/') . trim($doc); ?>')" class="m-1">
                  <i class="fas fa-file-powerpoint text-warning "></i>
                </a>

            <?php }
            } ?>
            <div class="doc_<?= $docKey ?>" style="position: relative; top: -17px; right: -2px;"> <span class="fa fa-close removeEdit close_crosss " style="display: block;"> <a href="javascript:void(0)" onclick="delete_rod('<?= $doc ?>','doc_<?= $docKey?>')">&times </a></span></div>
          </li>
          
          <?php } else{
            
            echo '<b style="margin-top: -10px;">'.$doc.'</b>';

          } 
          
          }?>
        </ul>

        

      </div>
    </div>
  <?php }
} else { ?>
  <div style="position: relative; border: 1px dotted #cccccc;padding: 0px;margin-top:2rem; width:329px;">
    <div> <img src="<?php echo base_url('assets/images/not_foud_incon.png'); ?>" style="width:77%;object-fit:cover;margin-left:-30px;"></div>
    <div class="">
      <ul class="not_font" style="margin-left:-50px;">
        <li style="list-style: none;">No Data Found </li>
      </ul>
    </div>
  </div>
<?php } ?>



<script>
        $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();   
        });
</script>
