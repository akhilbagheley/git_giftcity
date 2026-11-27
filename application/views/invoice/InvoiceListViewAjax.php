<table id="agency" class="datatable table table-striped table-bordered task_table_list">
    <thead>
        <tr>
            <th>S.No.</th>
            <th style="width: 12%;">Reference ID</th>
            <th style="width: 16%;">Project Name</th>
            <th style="width: 11%;">Invoice Amount</th>
            <th style="width: 10%;">Submitted On</th>
            <th>View Document</th>
            <th>Status</th>
            <th style="width: 9%;">Action</th>
        </tr>
    </thead>
    <tbody id="ajax_list">
        <?php 
            $cv_agency_role_id = @$this->session->userdata('cv_agency_role_id');
            if(!empty($invoiceList)){ $i=0;
                foreach($invoiceList as $inVal){$i++; $inVal = (object)$inVal; ?>
                <tr class="user-dynamic-1">
                    <td class=""><?php echo $i; ?></td>
                    <td class="text-center"><?php echo 'IN'.date('dmy', strtotime($inVal->created_on)).'0'.($inVal->invoice_id); ?></td>
                    <td class="text-left"><?php echo $inVal->project_title; ?></td>
                    <!-- <td class=""><?php echo $inVal->milestone_name; ?></td> -->
                    <td class=""><?php echo moneyFormatIndia($inVal->total_amount); ?></td>
                    <td class=""><?php echo date('d-m-Y', strtotime($inVal->invoice_date)); ?></td>
                    <!-- <td class=""><?php //echo date('d-m-Y', strtotime($inVal->updated_on)); ?></td> -->
                    <td class=""><a   data-backdrop="static" data-keyboard="false" title="Download Invoice" href="<?php echo $inVal->invoice_doc; ?>" download=""><?php if(!empty($inVal->invoice_doc)) { ?><i class="fa fa-download"></i> <?php }?></a></td>
                    <td class=""><?php if($inVal->invoice_status==1){ echo 'Draft';}  if(($inVal->invoice_status==6)){ echo 'Payment Released';} ?></td>
                    <td class="pt-3">
                        <ul class="list-inline" style="/* text-align: center; */">
                            <?php
                            if(($inVal->invoice_status=='1') || ($inVal->invoice_status=='6')){ 
                            ?>
                            <li class="list-inline-item text-primary"><a href="<?=base_url('ProjectInvoice/view_only_invoice/'.$inVal->invoice_id)?>"  data-backdrop="static" data-keyboard="false" title="View Invoice"><i class="fa fa-eye color_blue"></i></a></li> 
                            <?php 
                            }
                            if($inVal->invoice_status==1){ 
                                ?>
                                <li class="list-inline-item"><a href="<?=base_url('ProjectInvoice/manage_invoice/'.$inVal->invoice_id)?>"  data-backdrop="static" data-keyboard="false" title="Edit Invoice"><i class="fa fa-edit color_green"></i> </a></li> 
                            <?php 
                            }
                               
                            if(userPermission('delete_invoice') && ($inVal->invoice_status==1)){ ?>
                                <li class="list-inline-item"><a href="javascript:void(0)" class="deleteInvoice" onclick="deleteInvoice(<?php echo $inVal->invoice_id; ?>)"  data-backdrop="static" data-keyboard="false" title="Delete Invoice"><i class="fa fa-trash color_red"></i> </a></li>
                                
                            <?php } ?>	   
                        </ul>
                    </td>
                </tr>
            <?php } }else{ ?>	
            <tr class="user-dynamic-1">
                
                <td class=""></td>
                <td class=""></td>
                <td class=""></td>
                <td class="">Data not found</td>
                <td class=""></td>
                <td class=""></td>
                <td class=""></td>
                <td class=""></td>
                
            </tr>
        <?php } ?>	
    </tbody>
</table>