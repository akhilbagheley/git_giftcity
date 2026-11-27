<form id="ProvessViewForm" class="form-layout">
<div class="row">
    <div class="form-group col-lg-12">
    <label>Invoice Number</label>
    <div class="multiple-select-dropdown">
        
        <select class="form-control" id="invoice_id" name="invoice_id">
       
            <option value="" data-invoiceData="" selected><?=$processDetails->invoice_number?></option>
            
        </select>
    </div>
    </div>
    <table class="table table-bordered align-middle" style="border: 10px solid #b1bbcc;">
        <tbody>
            <tr>
                <th width="20%">Invoice No.</th>
                <td width="30%" id="invoice_number"><?=$processDetails->invoice_number?></td>
                <th width="20%">Invoice Date</th>
                <td width="30%" id="invoice_date"><?=date('d-m-Y',strtotime($processDetails->invoice_date))?></td>
            </tr>
            <tr>
                <th>Base Amount</th>
                <td id="invoice_base_amount"><?=$processDetails->invoice_base_amount?></td>
                <th>Tax Amount</th>
                <td id="tax_amount"><?=$processDetails->tax_amount?></td>
            </tr>
            <tr>
                <th>Total Amount</th>
                <td id="total_invoice_amount"><?=$processDetails->total_invoice_amount?></td>
                <th>Upload Invoice</th>
                <td id="invoice_document">
                <a href="<?=base_url('uploads/location_document/'.$processDetails->invoice_document)?>" target="_blank" ><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a>
            </td>
            </tr>
            <tr>
                <th>Physical Progress %</th>
                <td id="actual_physical_progress"><?=$processDetails->actual_physical_progress?>%</td>
                <th>Remarks</th>
                <td  id="invoice_remark"><?=$processDetails->invoice_remark?></td>
            </tr>
        </tbody>
    </table>

    <div class="form-group col-lg-4  col-md-4  col-sm-6 col-12">
    <label>Process Date</label>
    <input type="date" name="process_date" id="process_date" value="<?=$processDetails->process_date?>" class="form-control">
    </div>
    <div class="form-group  col-lg-4  col-md-4  col-sm-6 col-12">
    <label>Process Invoice Amount</label>
    <input type="number" name="process_amount" id="process_amount" value="<?=$processDetails->process_amount?>" class="form-control">
    </div> 
    <div class="form-group  col-lg-4  col-md-4  col-sm-6 col-12">
    <label>Upload Invoice</label>
    <a href="<?=base_url('uploads/location_document/'.$processDetails->process_document)?>" id="process_document" name="process_document"  target="_blank"  class="form-control"><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a>
    </div>
    <div class="form-group col-lg-12 col-md-12 col-sm-12 col-12">
    <label>Remarks</label>
    <textarea class="form-control" id="process_remark" name="process_remark" rows="3"><?=$processDetails->process_remark?></textarea>
    </div>
</div>
</form>
<div class="btn-toolbar justify-content-end">
<button type="reset" class="btn btn-secondary" onclick="reloadThisPage()">Close</button>
</div>