<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Process Invoice | Simhasth Ujjain 2028</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- DataTables CSS -->
  <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
  <?php $this->load->view('common/dashhead'); ?>

</head>

<body>
  <?php $this->load->view('common/dashheader'); ?>
  <main>
    <div class="page-header-view py-2 mb-0">
      <div class="container-fluid">
        <div class="page-top-title page-header m-0">
          <h2>Process Invoice</h2>
          <div class="btn-toolbar">
            <button class="btn btn-primary" data-toggle="modal" data-target="#addInvoiceModal">
              <i class="fa fa-file-invoice"></i>
              <span class="btn-text">Process Invoice</span>
            </button>
            <a href="<?=base_url('Invoice/invoiceProcessList')?>" class="btn btn-secondary">
              <i class="fa fa-arrow-left"></i>
              <span class="btn-text">Back</span>
            </a>
          </div>
        </div>
      </div>
    </div>

    <div class="invoive-page-dashboard">
      <div class="bg-filter-search bg-light pt-3 pb-3 mb-3">
        <div class="container-fluid">
          <div class="searchbar-area mb-2">
           <?=(isset($projectData) && !empty($projectData))?$projectData->project_title:''?>
          </div>
          <div class="invoice-data-view">
            <ul class="project-summary-list">
              <li>
                <span class="label-text">Sanctioned Amount </span>
                <span class="label-vl">₹ <?=(isset($projectData) && !empty($projectData) && $projectData->agreement_amount!='')?convertToReadableFormatData($projectData->agreement_amount):0?></span>
              </li>
              <li>
                <span class="label-text">Contractor Name</span>
                <span class="label-vl"><?=(isset($projectData) && !empty($projectData))?$projectData->vendor_name:''?></span>
              </li>
              <li>
                <span class="label-text">Project Start Date</span>
                <span class="label-vl"><?=(isset($projectData) && !empty($projectData) && $projectData->pro_start_date!='')?date('d-m-Y',strtotime($projectData->pro_start_date)):''?></span>
              </li>
              <li>
                <span class="label-text">Project End Date</span>
                <span class="label-vl"><?=(isset($projectData) && !empty($projectData) && $projectData->calculated_expectedEndDateValue!='')?date('d-m-Y',strtotime($projectData->calculated_expectedEndDateValue)):''?></span>
              </li>
              <li>
                <span class="label-text">Invoice Raised</span>
                <span class="label-vl"><?=(isset($projectData) && !empty($projectData) && $projectData->total_invoice!='')?$projectData->total_invoice:''?></span>
              </li>
              <li>
                <span class="label-text">Invoice Amount</span>
                <span class="label-vl">₹ <?=(isset($projectData) && !empty($projectData) && $projectData->total_invoice_amount!='')?convertToReadableFormatData($projectData->total_invoice_amount):''?></span>
              </li>
              <li>
                <span class="label-text">Process Amount</span>
                <span class="label-vl">₹ <?=(isset($projectData) && !empty($projectData) && $projectData->total_processed_amount!='')?convertToReadableFormatData($projectData->total_processed_amount):''?></span>
              </li>
              <li>
                <span class="label-text">Pending Invoice Amount</span>
                <span class="label-vl">₹ <?=(isset($projectData) && !empty($projectData) && $projectData->total_invoice_amount!='' &&  $projectData->total_processed_amount!='' )?convertToReadableFormatData($projectData->total_invoice_amount - $projectData->total_processed_amount):''?></span>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <div class="container-fluid">
        <div class="invoice-graph-wrapper list-of-invoice">
          <div class="row">
            <div class="col-lg-12 mb-3">
              <div class="invoice-table-card card" id="fullViewCard2">
                <div class="card-header card-toolbar">
                  <h2 class="card-title">List of Invoice Processed</h2>
                  <div class="btn-header-toolbar">
                    <a href="javascript:void(0);" class="fullscreen-btn" data-fullscreen-target="#fullViewCard2">
                      <i class="fa fa-expand-arrows-alt"></i> <span class="btn-text">Full Screen</span>
                    </a>
                  </div>
                </div>
                <div class="card-body">
                  <div class="table-responsive new-table-wrapper custom_scrollbar">
                    <table class="table table-bordered table-striped progress-table text-wrap-table">
                      <thead>
                        <tr>
                          <th>Sr. no.</th>
                          <th>Invoice No.</th>
                          <th>Invoice Date</th>
                          <th>Base Amount</th>
                          <th>Tax Value<br>(Including GST)</th>
                          <th>Invoice Amount</th>
                          <th>Project Status<br>(Physical Progress %)</th>
                          <th>Remarks</th>
                          <th>Document</th>
                          <th>Raised By</th>
                          <th>Processed Amount</th>
                          <th>Remark Upon Processing</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if(!empty($processList) && count($processList) > 0){
                          foreach($processList as $pkey =>$process){ ?>
                          <tr>
                          <td><?=$pkey+1?></td>
                          <td><?=$process->invoice_number?></td>
                          <td><?=date('d-m-Y',strtotime($process->invoice_date))?></td>
                          <td>₹ <?=convertToReadableFormatData($process->invoice_base_amount)?></td>
                          <td>₹ <?=convertToReadableFormatData($process->tax_amount)?></td>
                          <td>₹ <?=convertToReadableFormatData($process->total_invoice_amount)?></td>
                          <td><?=$process->actual_physical_progress?>%</td>
                          <td><?=$process->invoice_remark?></td>
                          <td>
                            <div class="tbl-btn-toolbar tooltip-toolbar">
                              <a href="<?=base_url('uploads/location_document/'.$process->invoice_document)?>" data-title="View Document" target="_blank" class="btn-icon text-primary tooltip-text">
                                <i class="fa fa-file-pdf-o text-danger"></i>
                              </a>
                            </div>
                          </td>
                        
                          <td>
                            <?php
                            $userDetails = getUserDetailsByUserId($process->created_by);
                            // echo "<pre>";
                            // print_r($userDetails);
                             if(!empty($userDetails)){
                              echo $userDetails->user_full_name.',<br>';
                              echo $userDetails->user_designation.',<br>';
                              echo getAgencyNameById($userDetails->agency_id);
                            }else{
                              echo '';
                            }?>
                            
                        
                          </td>
                          <td>₹ <?=convertToReadableFormatData($process->process_amount)?></td>
                          <td><?=$process->process_remark?></td>
                          <td>
                            <div class="tbl-btn-toolbar tooltip-toolbar">
                              <a href="javascript:void(0);" data-title="View" id="viewProcessDetails" class="btn-icon text-primary tooltip-text" data-process_id="<?=$process->process_id?>">
                                <i class="fa fa-eye"></i>
                              </a>
                            </div>
                          </td>
                        </tr>

                        <?php  }
                        }else{ ?>
                        <tr>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td>No Record Found!!</td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                        </tr>
                        <?php }?>
                        
                      </tbody>
                    </table>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
    </div>



  </main>

  <div class="modal simastha-modal fade" id="addInvoiceModal" tabindex="-1" role="dialog" aria-labelledby="addInvoiceModalLabel" aria-hidden="true">
    <div class="modal-dialog " role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addInvoiceModalLabel">Process Invoice</h5>
          <button type="button" class="close" data-dismiss="modal">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form id="invoiceForm" class="form-layout">
            <div class="row">
              <div class="form-group col-lg-12">
                <label>Invoice Number</label>
                <div class="multiple-select-dropdown">
                  <input type="hidden" id="project_id" name="project_id" value="<?=$projectData->project_id?>">
                  <select class="form-control" id="invoice_id" name="invoice_id">
                    <?php if(isset($projectInvoiceList) && !empty($projectInvoiceList)){
                      echo '<option value="" data-invoiceData="" >Select Invoice</option>';
                      foreach($projectInvoiceList as $keyi=>$invoice){ ?>
                        <option value="<?=$invoice->invoice_id?>"  data-invoiceData='<?=json_encode($invoice)?>'><?=$invoice->invoice_number?></option>
                    <?php  }
                    } ?>
                  </select>
                </div>
              </div>
              <table class="table table-bordered align-middle" style="border: 10px solid #b1bbcc;">
                <tbody>
                    <tr>
                        <th width="20%">Invoice No.</th>
                        <td width="30%" id="invoice_number"></td>
                        <th width="20%">Invoice Date</th>
                        <td width="30%" id="invoice_date"></td>
                    </tr>
                    <tr>
                        <th>Base Amount</th>
                        <td id="invoice_base_amount"></td>
                        <th>Tax Amount</th>
                        <td id="tax_amount"></td>
                    </tr>
                    <tr>
                        <th>Total Amount</th>
                        <td id="total_invoice_amount"></td>
                        <th>Upload Invoice</th>
                        <td id="invoice_document"></td>
                    </tr>
                    <tr>
                        <th>Physical Progress %</th>
                        <td id="actual_physical_progress"></td>
                        <th>Remarks</th>
                        <td  id="invoice_remark"></td>
                    </tr>
                </tbody>
            </table>

              <div class="form-group col-lg-4  col-md-4  col-sm-6 col-12">
                <label>Process Date</label>
                <input type="date" name="process_date" id="process_date" class="form-control">
              </div>
              <div class="form-group  col-lg-4  col-md-4  col-sm-6 col-12">
                <label>Process Invoice Amount</label>
                <input type="number" name="process_amount" id="process_amount" class="form-control">
              </div> 
              <div class="form-group  col-lg-4  col-md-4  col-sm-6 col-12">
                <label>Upload Invoice</label>
                <input type="file" id="process_document" name="process_document" class="form-control">
              </div>
              <div class="form-group col-lg-12 col-md-12 col-sm-12 col-12">
                <label>Remarks</label>
                <textarea class="form-control" id="process_remark" name="process_remark" rows="3"></textarea>
              </div>
            </div>
          </form>
          <div class="btn-toolbar justify-content-end">
            <!-- <button type="button" class="btn btn-info">Save as Draft</button> -->
            <button type="submit" class="btn btn-success" id="submitInvoiceData">Submit</button>
            <button type="reset" class="btn btn-secondary" onclick="reloadThisPage()">Clear</button>
          </div>
        </div>
      </div>
    </div>
  </div>



  <div class="modal simastha-modal fade" id="invoiceProcessModal" tabindex="-1" role="dialog" aria-labelledby="invoiceProcessModalLabel" aria-hidden="true">
    <div class="modal-dialog " role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="invoiceProcessModalLabel">Process Invoice</h5>
          <button type="button" class="close" data-dismiss="modal">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body" id="processViewModelBody">
          
        </div>
      </div>
    </div>
  </div>



  <?php $this->load->view('common/dashfooter'); ?>
  <!-- JAVASCRIPT -->
  <?php $this->load->view('common/dashfoot'); ?>
  <!-- DataTables JS -->
  <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
  <!-- DataTables Buttons extension -->
  <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
  <script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
  <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>
  <script>
    $(document).on('click', '.fullscreen-btn', function() {

      var $btn = $(this);
      var targetSelector = $btn.data('fullscreen-target');
      var target = document.querySelector(targetSelector);

      if (!target) return;

      if (!document.fullscreenElement) {
        target.requestFullscreen();

        $btn.find('i')
          .removeClass('fa-expand-arrows-alt')
          .addClass('fa-compress-arrows-alt');

        $btn.find('.btn-text').text('Exit Full Screen');
      } else {
        document.exitFullscreen();
      }
    });

    $(document).on('fullscreenchange', function() {
      if (!document.fullscreenElement) {
        $('.fullscreen-btn').each(function() {
          $(this).find('i')
            .removeClass('fa-compress-arrows-alt')
            .addClass('fa-expand-arrows-alt');
          $(this).find('.btn-text').text('Full Screen');
        });

        $(window).trigger('resize');
      }
    });
  </script>

  <script>
    $(document).ready(function() {
      var dropdownConfigs = {
        '#deptDropdown': 'Select Department',
        '#agencyDropdown': 'Select Agency',
        '#projectDropdown': 'Select Project',
        '#districtDropdown': 'Select District',
      };
      $.each(dropdownConfigs, function(id, placeholder) {
        $(id).multiselect({
          includeSelectAllOption: true,
          enableFiltering: true,
          buttonWidth: "100%",
          nonSelectedText: placeholder,
        });
      });

      /* Modal dropdown – initialize on modal open */
      var modalDropdownConfig = {
       
      };

      $('#addInvoiceModal').on('shown.bs.modal', function() {

        $.each(modalDropdownConfig, function(id, placeholder) {

          if (!$(id).data('multiselect')) {
            $(id).multiselect({
              includeSelectAllOption: true,
              enableFiltering: true,
              buttonWidth: '100%',
              nonSelectedText: placeholder
            });
          }
        });
      });
    });

$(document).on('change','#invoice_id',function(){
  var invoice_id = $(this).val();
  var jsondata = $(this).find('option:selected').attr('data-invoiceData');
  if(jsondata!=''){
    var invoiceData = JSON.parse(jsondata);
  }else{
     var invoiceData = '';
  }
  if(Object.keys(invoiceData).length > 0 && invoice_id > 0 && invoice_id!=''){
    $('#actual_physical_progress').text(invoiceData.actual_physical_progress);
    $('#invoice_base_amount').text(invoiceData.invoice_base_amount);
    $('#invoice_date').text(invoiceData.invoice_date);
    $('#invoice_document').text(invoiceData.invoice_document);
    $('#invoice_number').text(invoiceData.invoice_number);
    $('#invoice_remark').text(invoiceData.invoice_remark);
    $('#invoice_status').text(invoiceData.invoice_status);
    $('#tax_amount').text(invoiceData.tax_amount);
    $('#total_invoice_amount').text(invoiceData.total_invoice_amount);
  }else{
    $('#actual_physical_progress').text('');
    $('#invoice_base_amount').text('');
    $('#invoice_date').text('');
    $('#invoice_document').text('');
    $('#invoice_number').text('');
    $('#invoice_remark').text('');
    $('#invoice_status').text('');
    $('#tax_amount').text('');
    $('#total_invoice_amount').text('');
  }
})


$(document).on('click','#submitInvoiceData',function(){

  var project_id = $('#project_id').val();
  var invoice_id = $('#invoice_id').val();
  var process_date = $('#process_date').val();
  var process_amount = $('#process_amount').val();
  var process_document = $('#process_document').val();
  var process_remark = $('#process_remark').val();


  if(invoice_id==''){
    $('#invoice_id').addClass('is-invalid').focus();
    return false;
  }else{
    $('#invoice_id').removeClass('is-invalid');
  }
  if(process_date==''){
    $('#process_date').addClass('is-invalid').focus();
    return false;
  }else{
    $('#process_date').removeClass('is-invalid');
  }
  if(process_amount==''){
    $('#process_amount').addClass('is-invalid').focus();
    return false;
  }else{
    $('#process_amount').removeClass('is-invalid');
  }
  
  if(process_document==''){
    $('#process_document').addClass('is-invalid').focus();
    return false;
  }else{
    $('#process_document').removeClass('is-invalid');
  }
  
  
  if(process_remark==''){
    $('#process_remark').addClass('is-invalid').focus();
    return false;
  }else{
    $('#process_remark').removeClass('is-invalid');
  }

  var myFormData = new FormData($('#invoiceForm')[0]);
    $.ajax({
        type: "POST",
        url: '<?=base_url('Invoice/saveInvoiceProcess'); ?>',
        data: myFormData,
        cache: false,
        processData: false,
        contentType: false,
        async: true,
        success: function(response) {
            var res = JSON.parse(response);
            if(res.status==1){
              swal({
                  title: res.msg,
                  html: '',
                  confirmButtonColor: "#0f9200",
                  type: 'success'
              }).then((result) => {
                  if (result.value) {
                          window.location.href = "";
                  }
              })
            }else{
              swal('', res.msgs, 'error');
            }
        },
        error: function(response) {
            console.log(response);
        }
    });
})
function reloadThisPage(){
  window.location.href = "";
}
$(document).on('click','#viewProcessDetails',function(){
  var process_id = $(this).attr('data-process_id');
  console.log(process_id,'process_id')

  $.ajax({
        type: "POST",
        url: '<?=base_url('Invoice/getProcessdetails'); ?>',
        data: {process_id:process_id},
        success: function(response) {
            console.log(response);
            var res = JSON.parse(response);
            if(res.status==1){
              $('#processViewModelBody').html(res.processDetailHtml);
              $('#invoiceProcessModal').modal('show');;
              
            }else{
              swal('', res.msgs, 'error');
            }
        },
        error: function(response) {
            console.log(response);
        }
    });

})
</script>
</body>

</html>