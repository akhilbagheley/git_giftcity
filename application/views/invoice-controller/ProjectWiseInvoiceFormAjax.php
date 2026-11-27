<form id="invoiceForm" class="form-layout" method="POST" enctype='multipart/form-data'>
    <div class="row">
        
        <div class="form-group col-lg-12">
        <label>Project Name</label>
        <div class="multiple-select-dropdown">
            <input type="hidden" value="<?=(isset($invoiceData) && !empty($invoiceData))?$invoiceData->invoice_id:''?>" name="invoice_id" id="invoice_id">
            <select class="form-control" id="project_id" name="project_id">
            <option value="" data-physicalProgress="">Select Project</option>
            <?php  if(!empty($invoiceList) && count($invoiceList) > 0){
                foreach($invoiceList as $key=>$project){ ?>
                <option value="<?=$project->project_id?>"  <?=(isset($invoiceData) && !empty($invoiceData) && $invoiceData->project_id == $project->project_id)?'selected':''?>    data-physicalProgress="<?=$project->physical_progress?>"><?=$project->project_title?></option>
            <?php  }
            } ?>
            </select>
        </div>
        </div>
        <div class="form-group col-lg-3  col-md-4  col-sm-6 col-12">
        <label>Invoice No.</label>
        <input type="text" id="invoice_number" name="invoice_number" value="<?=(isset($invoiceData) && !empty($invoiceData))?$invoiceData->invoice_number:''?>" class="form-control numeric">
        </div>
        <div class="form-group col-lg-3  col-md-4  col-sm-6 col-12">
        <label>Invoice Date</label>
        <input type="date" id="invoice_date" name="invoice_date" value="<?=(isset($invoiceData) && !empty($invoiceData))?date('Y-m-d',strtotime($invoiceData->invoice_date)):''?>" class="form-control">
        </div>
        <div class="form-group  col-lg-3  col-md-4  col-sm-6 col-12">
        <label>Base Amount</label>
        <input type="number" id="invoice_base_amount" value="<?=(isset($invoiceData) && !empty($invoiceData))?$invoiceData->invoice_base_amount:''?>" name="invoice_base_amount" class="form-control numeric">
        </div>
        <div class="form-group  col-lg-3  col-md-4  col-sm-6 col-12">
        <label>Tax Amount</label>
        <input type="number" id="tax_amount" value="<?=(isset($invoiceData) && !empty($invoiceData))?$invoiceData->tax_amount:''?>" name="tax_amount" class="form-control numeric">
        </div>
        <div class="form-group  col-lg-3  col-md-4  col-sm-6 col-12">
        <label>Total Amount</label>
        <input type="number" id="total_invoice_amount" value="<?=(isset($invoiceData) && !empty($invoiceData))?$invoiceData->total_invoice_amount:''?>" name="total_invoice_amount" class="form-control numeric" readonly>
        </div> 
        <div class="form-group  col-lg-3  col-md-4  col-sm-6 col-12">
        <label>Upload Invoice</label>
        <input type="file" id="invoice_document" name="invoice_document" class="form-control">
        </div>
        <div class="form-group  col-lg-3  col-md-4  col-sm-6 col-12">
        <label>Physical Progress % at the time of invoicing</label>
        <input type="text" readonly id="actual_physical_progress" value="<?=(isset($invoiceData) && !empty($invoiceData))?$invoiceData->actual_physical_progress:''?>" name="actual_physical_progress" class="form-control">
        </div>
        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-12">
        <label>Remarks</label>
        <textarea class="form-control" id="invoice_remark" name="invoice_remark" rows="3"><?=(isset($invoiceData) && !empty($invoiceData))?$invoiceData->invoice_remark:''?></textarea>
        </div>
    </div>
</form>
<div class="btn-toolbar justify-content-end">
    <button type="submit" class="btn btn-success" id="submitInvoiceData"><?=(isset($invoiceData) && !empty($invoiceData) && $invoiceData->invoice_id > 0 && $invoiceData->invoice_id!='')?'Update':'Submit'?></button>
    <button type="reset" class="btn btn-secondary" onclick="reloadThisPage()">Clear</button>
</div>