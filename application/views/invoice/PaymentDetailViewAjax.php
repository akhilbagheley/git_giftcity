<div class="col-lg-12 text-center border-top">
    <h6 class="mt-3 text-left"><b>Payment Release Information</b></h6>
</div>
<div class="card m-2">
    <div class="card-body">
        <div class="col-lg-12 text-center">
            <div class="manageDownOne">
                <div class="row">
                    <div class="col-md-6 mb-2 p-0">
                        <div class="row">
                        <div class="col-lg-3">
                            <label for="Reference Id" class="form-label mt-2">Transaction No.</label>                   
                        </div>
                        <div class="col-lg-7">
                            <div class="row">
                                <input id="transaction_no" name="transaction_no" type="text" class="form-control " value="<?php if(!empty($invoiceDetail)){ echo $invoiceDetail->transaction_no; }?>" placeholder="Enter Transaction Number" >
                                <span id="err_transaction_no" class="err_cls_txt text-danger"></span>
                            </div>
                        </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-2 p-0">
                        <div class="row" style="    align-items: center;">
                        <div class="col-lg-4">
                            <label for="taskname" class="form-label" style="text-align: left;">Payment Release Date</label>                   
                        </div>
                        <div class="col-lg-8">
                            <div class=" input-daterange" data-provide="datepicker" style="width: 366px;">
                                <input type="text" class="form-control release_date text-left" placeholder="Click to select date" autocomplete="off" readonly id="release_date" name="release_date" value="<?php if(!empty($invoiceDetail) && $invoiceDetail->release_date !='' && $invoiceDetail->release_date !='1970-01-01' ){ echo date('d-m-Y', strtotime($invoiceDetail->release_date));} ?>" >                                                    
                                <span id="err_release_date" class="err_cls_txt text-danger"></span>
                            </div>
                        </div>
                        </div>
                    </div>
                    <input type="hidden" id="projectDonorAgencyCount" value="<?php if(!empty($projectDonorAgency)){ echo count($projectDonorAgency); }else{ echo 0; } ?>">
                    <table class=" row table col-md-12 text-center" style="text-align: center;display: table;">
                        <thead class="thead-dark text-center col-md-12">
                        <tr>
                            <th scope="col" style="width: 4.6%">S.No.</th>
                            <th scope="col" style="width: 33%" class="">Funding Agency</th>
                            <th scope="col" class="">Fund Available</th>
                             <th scope="col" style="width: 24%;">Net Amount Released</th>
                            <th scope="col" style="width: 13%;">TDS Amount</th>  
                            <th scope="col" style="width: 7%;">Action</th>
                         
                            
                        </tr>
                        </thead>
                        <tbody id="donor_payment_tbl">
                        <?php 
                            if(!empty($projectDonorAgencyByPayRelese) && !empty($projectDonorAgency)){ $i=0;  $donar_amount_available='';
                            foreach($projectDonorAgencyByPayRelese as $paymentReleseVal){ $i++; ?>
                        <tr class="other_milestone">
                            <td width="5%" scope="col" class="donar_sr"><?php echo $i; ?></td>
                            <td width="32.5%" scope="col">
                                <select class="activity_critical form-control pay_release_donar_agency_id" name="pay_release_donar_agency_id[]" id="pay_release_donar_agency_id">
                                    <option value="" selected=""> Select Funding Agency </option>
                                    <?php if(!empty($projectDonorAgency)){  
                                    foreach($projectDonorAgency as $PDAVal){  
                                    if($PDAVal->agency_id==$paymentReleseVal->agency_id){ $donar_amount_available=$PDAVal->donar_amount_available; } ?>
                                    <option data-donar_amount_available="<?php echo $PDAVal->donar_amount_available;?>" value="<?php echo $PDAVal->agency_id; ?>" <?php if($PDAVal->agency_id==$paymentReleseVal->agency_id){ echo 'selected';}?>><?php echo $PDAVal->agency_name; ?></option>
                                    <?php } } ?>
                                </select>
                                <div class="err_cls_txt err_pay_release_donar_agency_id" id="err_pay_release_donar_agency_id"></div>
                            </td>
                           
                            <td width="19%" scope="col">
                                <input type="text" name="pay_release_donar_agency_amount_available[]" value="<?php echo $donar_amount_available; ?>" id="pay_release_donar_agency_amount_available" onkeypress="onlynumeric(event)" class="form-control pay_release_donar_agency_amount_available" readonly />
                                <div class="err_cls_txt" id="err_pay_release_donar_agency_amount_available"></div>
                            </td>
                          
                            <td width="24%" scope="col">
                                <input type="text" name="pay_release_donar_agency_amount[]" value="<?php echo $paymentReleseVal->release_amount ?>" id="pay_release_donar_agency_amount" onkeypress="onlynumeric(event)" class="form-control pay_release_donar_agency_amount">
                                <div class="err_cls_txt" id="err_pay_release_donar_agency_amount"></div>
                            </td>
                            <td width="12.5%" scope="col">
                                <input type="text" name="pay_relese_tds_amount[]" value="<?php echo $paymentReleseVal->release_tds_amount ?>" id="pay_relese_tds_amount" class="form-control pay_tds_amount" onkeypress="onlynumeric(event)">
                                <div class="err_cls_txt" id="err_pay_relese_tds_amount"></div>
                            </td>
                           
                            <td width="8%" style="justify-content: center;display: flex;" scope="col" class="treeview__level-btns sub_task_floors mt-1 d-flex ml-2">
                                <div class="btn btn-default btn-sm tool_tip_hov add_donor_pay" style="display:<?php //if(count($projectDonorAgencyByPayRelese)==$i){echo 'block';}else{ echo 'none'; } ?>">
                                    <span class="fa fa-plus">
                                    <div class="Delete_txt_tool2" style="right: 29px!important;top: 0px!important;left:0px !important;">
                                        <div class="tooltips_hover">
                                            <div class="tooltiptext" style="border-radius: 4px; width: 85px;  top: 22px; left: 0!important; font-size: 12px; background: #000; padding: 5px;">Add </div>
                                        </div>
                                    </div>
                                    </span>
                                </div>
                                <div class="btn btn-default btn-sm tool_tip_hov remove_donor_pay" style="display:<?php //if(count($projectDonorAgencyByPayRelese)>1){echo 'inline-block';}else{ echo 'none'; } ?>">
                                    <span class="fa fa-trash text-danger">
                                    <div class="Delete_txt_tool2" style="right: 29px!important;top: 0px!important;left:0px !important;">
                                        <div class="tooltips_hover">
                                            <div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; left: 0!important; font-size: 12px; padding: 5px; background: #000;">Delete </div>
                                        </div>
                                    </div>
                                    </span>
                                    </span>
                                </div>
                            </td>
                         
                        </tr>
                        <?php }  
                            }else{ ?>
                        <tr class="other_milestone">
                            <th width="5%" scope="col" class="donar_sr">1</th>
                            <td width="32.5%" scope="col">
                                <select class="activity_critical form-control pay_release_donar_agency_id" name="pay_release_donar_agency_id[]" id="pay_release_donar_agency_id">
                                    <option value="" selected=""> Select Funding Agency </option>
                                    <?php if(!empty($projectDonorAgency)){ 
                                    foreach($projectDonorAgency as $PDAVal){ ?>
                                    <option data-donar_amount_available="<?php echo $PDAVal->donar_amount_available;?>" value="<?php echo $PDAVal->agency_id; ?>"><?php echo $PDAVal->agency_name; ?></option>
                                    <?php } } ?>
                                </select>
                                <div class="err_cls_txt err_pay_release_donar_agency_id" id="err_pay_release_donar_agency_id"></div>
                            </td>
                            <td width="19%" scope="col">
                                <input type="text" name="pay_release_donar_agency_amount_available[]" value="" id="pay_release_donar_agency_amount_available" onkeypress="onlynumeric(event)" class="form-control pay_release_donar_agency_amount_available" readonly />
                                <div class="err_cls_txt" id="err_pay_release_donar_agency_amount_available"></div>
                            </td>
                            <td width="24%" scope="col">
                                <input type="text" name="pay_release_donar_agency_amount[]" value="" id="pay_release_donar_agency_amount" onkeypress="onlynumeric(event)" class="form-control pay_release_donar_agency_amount">
                                <div class="err_cls_txt" id="err_pay_release_donar_agency_amount"></div>
                            </td>
                            <td width="12.5%" scope="col">
                                <input type="text" name="pay_relese_tds_amount[]" value="" id="pay_relese_tds_amount" class="form-control pay_tds_amount" onkeypress="onlynumeric(event)">
                                <div class="err_cls_txt" id="err_pay_relese_tds_amount"></div>
                            </td>
                            <td width="8%"  scope="col" class="treeview__level-btns sub_task_floors mt-1 d-flex ml-2">
                                <div class="btn btn-default btn-sm tool_tip_hov add_donor_pay" style="display:<?php //if(count($projectDonorAgencyByPayRelese)==$i){echo 'block';}else{ echo 'none'; } ?>">
                                    <span class="fa fa-plus">
                                    <div class="Delete_txt_tool2" style="right: 29px!important;top: 0px!important;left:0px !important;">
                                        <div class="tooltips_hover">
                                            <div class="tooltiptext" style="border-radius: 4px; width: 85px;  top: 22px; left: 0!important; font-size: 12px; background: #000; padding: 5px;">Add </div>
                                        </div>
                                    </div>
                                    </span>
                                </div>
                                <div class="btn btn-default btn-sm tool_tip_hov remove_donor_pay" style="display:none;<?php //if(count($projectDonorAgencyByPayRelese)>1){echo 'inline-block';}else{ echo 'none'; } ?>">
                                    <span class="fa fa-trash text-danger">
                                    <div class="Delete_txt_tool2" style="right: 29px!important;top: 0px!important;left:0px !important;">
                                        <div class="tooltips_hover">
                                            <div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; left: 0!important; font-size: 12px; padding: 5px; background: #000;">Delete </div>
                                        </div>
                                    </div>
                                    </span>
                                    </span>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                    <div class="col-lg-12 text-center border-top">
                        <div class="row mt-3 text-left">
                        <div class="col-lg-3 d-flex">
                            <div class="col-lg-6">
                                <label for="taskname" class="form-label ">Total Payment Released</label>                 
                            </div>
                            <div class="col-lg-6">
                                <div class="row">
                                    <input name="total_release_amount" id="total_release_amount" type="text" onkeypress="onlynumeric(event)" class="form-control" value="<?php if(!empty($invoiceDetail)){ echo $invoiceDetail->total_release_amount;}?>" min="" readonly>
                                    <span id="err_total_release_amount" class="text-danger"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 d-flex">
                            <div class="col-lg-6">
                                <label for="taskname" class="form-label ">TDS Amount Total</label>                 
                            </div>
                            <div class="col-lg-6">
                                <div class="row">
                                    <input name="total_release_tds_amount" id="total_release_tds_amount" type="text" class="form-control" value="<?php if(!empty($invoiceDetail)){ echo $invoiceDetail->total_release_tds_amount; }?>" min="" readonly>
                                    <span id="err_total_release_tds_amount" class="text-danger"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 d-flex">
                            <div class="col-lg-7">
                                <label for="taskname" class="form-label ">Penalty Deducted if applicable</label>                 
                            </div>
                            <div class="col-lg-5">
                                <div class="row">
                                    <input name="relese_penalty_amount" id="relese_penalty_amount" type="text" class="form-control relese_penalty_amount" value="<?php if(!empty($invoiceDetail)){ echo $invoiceDetail->relese_penalty_amount; }?>" min="">
                                    <span id="err_relese_penalty_amount" class="text-danger"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 d-flex al">
                            <div class="col-lg-6">
                                <label for="taskname" class="form-label mt-2">Amount Total</label>                 
                            </div>
                            <div class="col-lg-6">
                                <div class="row">
                                    <input name="final_amount" id="final_amount" type="text" class="form-control" value="<?php if(!empty($invoiceDetail)){ echo ($invoiceDetail->total_release_amount + $invoiceDetail->total_release_tds_amount + $invoiceDetail->relese_penalty_amount); }?>" readonly />
                                    <span id="err_final_amount" class="text-danger"></span>
                                </div>
                            </div>
                        </div>
                        </div>
                        <div class="row mt-3 text-left">
                        <div class="col-lg-6 d-flex">
                            <div class="col-lg-2">
                                <label for="taskname" class="form-label mt-2">Remarks</label>                 
                            </div>
                            <div class="col-lg-10">
                                <div class="row">
                                    <textarea name="pay_relese_remarks" id="pay_relese_remarks" class="form-control"> <?php if(!empty($invoiceDetail)){ echo $invoiceDetail->pay_relese_remarks; }?></textarea>
                                    <span id="err_pay_relese_remarks" class="text-danger"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 d-flex">
                            <div class="col-lg-4 text-nowrap">
                                <label for="taskname" class="form-label mt-2">Upload Utilization Certificate</label>                 
                            </div>
                            <div class="col-lg-8">
                                <div class="uploadDocDropify">
                                    <input type="file"  data="" id="pay_release_donar_agency_doc"  name="pay_release_donar_agency_doc" data-currentelm="1" accept=".doc,.docx,.pdf" class="img-input dropify">
                                       <ul class="d-flex" id="pay_release_donar_agency_doc_section">
                                            <?php if(!empty($invoiceReleseDocList)){
                                                foreach($invoiceReleseDocList as $docVal){ ?>
                                            <li class="doc_li_cls" style="margin-left:5px">
                                                <a href="<?=base_url()."".$docVal->doc_name?>" target="_blank"><i class="fa fa-download"></i> Download </a>
                                                <input type="hidden" value="<?php echo $docVal->doc_name; ?>" id="pay_release_donar_agency_document" name="pay_release_donar_agency_document[]">
                                            </li>
                                            <?php } } ?>
                                        </ul>
                                    <span id="err_pay_release_donar_agency_document" class="text-danger"></span>
                                </div> 
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready( function() {
    $(".dropify-message p").text("Click or drag and drop a file here");
});
var donor_payment_tbl = '<tr class="other_milestone"><th width="5%" scope="col" class="donar_sr">1</th><td width="32.5%" scope="col"><select class="activity_critical form-control pay_release_donar_agency_id" name="pay_release_donar_agency_id[]" id="pay_release_donar_agency_id"><option value="" selected=""> Select Funding Agency </option><?php if(!empty($projectDonorAgency)){ foreach($projectDonorAgency as $PDAVal){ ?><option data-donar_amount_available="<?php echo $PDAVal->donar_amount_available;?>" value="<?php echo $PDAVal->agency_id; ?>"><?php echo $PDAVal->agency_name; ?></option><?php } } ?></select><div class="err_cls_txt err_pay_release_donar_agency_id" id="err_pay_release_donar_agency_id"></div></td><td width="19%" scope="col"><input type="text" name="pay_release_donar_agency_amount_available[]" value="" id="pay_release_donar_agency_amount_available" onkeypress="onlynumeric(event)" class="form-control pay_release_donar_agency_amount_available" readonly /><div class="err_cls_txt" id="err_pay_release_donar_agency_amount_available"></div></td><td width="24%" scope="col"><input type="text" name="pay_release_donar_agency_amount[]" placeholder="" class="form-control pay_release_donar_agency_amount"><div class="err_cls_txt" id="err_pay_release_donar_agency_amount"></div></td><td width="12.5%" scope="col"><input type="text" name="pay_relese_tds_amount[]" value="" id="pay_relese_tds_amount"  class="form-control pay_tds_amount"><div class="err_cls_txt" id="err_pay_relese_tds_amount"></div></td><td width="8%" scope="col" class="treeview__level-btns sub_task_floors mt-3"><div class="btn btn-default btn-sm tool_tip_hov add_donor_pay" ><span class="fa fa-plus"><div class="Delete_txt_tool2" style="right: 29px!important;top: 0px!important;left:0px !important;"><div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 85px; top: 22px; left: 0!important; font-size: 12px; background: #000; padding: 5px;">Add </div></div></div></span></div><div class="btn btn-default btn-sm tool_tip_hov remove_donor_pay"><span class="fa fa-trash text-danger"><div class="Delete_txt_tool2" style="right: 29px!important;top: 0px!important;left:0px !important;"><div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; left: 0!important; font-size: 12px; padding: 5px; background: #000;">Delete </div></div></div></span></span></div></td></tr>';
</script>