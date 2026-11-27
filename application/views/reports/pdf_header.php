		  
      
      <div class="imageHeader mainTable"  style="margin-top:0px;">
            <div class="banner" style="padding-bottom:0.5px;">
               <img style="height:390px;margin-top:-15px;padding-bottom:0.5px;border-bottom:1px solid #000;" src="<?php echo base_url('assets/public/images/kumb.jpg');?>">
            </div>
            <div class="reportsHeading" style="margin-top:-70px">
               <h4 style="color: #6a0d0c;font-style: italic;font-family: 'Tinos', serif;">
                  <?php if(@$list_type == 'dpt_data'){ 
                     echo $this->lang->line('project_meta_tittle'); }else{ echo 'Reports By Project'; } ?>
               </h4>
            </div>
        </div>
        <div class="secHeader" style="margin:2px 0px 12px 0px;text-align:center">
            <h3 style="font-size:13px;border:red solid 21px;"><?php echo @$headTitle ?></h3>
			<span style="font-size:10px;"><?php echo ' (As On:'. date("d-M-Y h:ia") . ')'; ?> <span>
        </div>