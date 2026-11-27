<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Edit/Delete Project Invoice | Simhasth Ujjain 2028</title>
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
          <h2>Edit/Delete Invoice  </h2>
          <div class="btn-toolbar">

            <?php if(userPermission('add_invoice')){ ?>
            <button class="btn btn-primary" data-project_id="<?=$projectData->project_id?>" data-title="Add Invoice" class="btn-icon text-success tooltip-text" id="addNewInvoice" >
              <i class="fa fa-file-invoice"></i>
              <span class="btn-text">Add Invoice</span>
            </button>
            <?php }?>


            <a href="<?=base_url('Invoice/invoiceList')?>" class="btn btn-secondary">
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
                <span class="label-vl">₹ <?=(isset($projectData) && !empty($projectData))?$projectData->mantri_sanctioned_amount:0?></span>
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
                  <h2 class="card-title">List of Invoice </h2>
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
                          <th>Remarks</th>
                          <th>Document</th>
                          <th>Action</th>
                        </tr>
                      </thead>

                      <tbody>
                        <?php if(isset($projectInvoiceList) && !empty($projectInvoiceList)){
                            foreach($projectInvoiceList as $key1=>$invoice){ ?>
                            <tr>
                                <td><?=$key1 + 1?></td>
                                <td><?=$invoice->invoice_number?></td>
                                <td><?=date('d-m-Y',strtotime($invoice->invoice_date))?></td>
                                <td>₹ <?=convertToReadableFormatData($invoice->invoice_base_amount)?></td>
                                <td>₹ <?=convertToReadableFormatData($invoice->tax_amount)?></td>
                                <td>₹ <?=convertToReadableFormatData($invoice->total_invoice_amount)?></td>
                                <td><?=$invoice->invoice_remark?></td>
                                <td>
                                    <div class="tbl-btn-toolbar tooltip-toolbar">
                                        <a href="<?=base_url('uploads/location_document/'.$invoice->invoice_document)?>" target="_blank" data-title="View Document" class="btn-icon text-primary tooltip-text">
                                            <i class="fa fa-file-pdf-o text-danger"></i>
                                        </a>
                                    </div>
                                </td>
                                
                                <td>
                                    <div class="tbl-btn-toolbar tooltip-toolbar">
                                      <?php if(userPermission('edit_invoice')){ ?>
                                        <a href="javascript:void(0);" data-title="Edit Invoice" class="btn-icon text-primary tooltip-text" data-project_id="<?=$projectData->project_id?>" data-invoice_id="<?=$invoice->invoice_id?>" data-title="Edit Invoice" class="btn-icon text-primary tooltip-text" id="editPorjectInvoice">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <?php }?>

                                        <?php if(userPermission('delete_invoice')){ ?>
                                        <a href="javascript:void(0);" data-title="Delete Invoice" class="btn-icon text-primary tooltip-text" data-project_id="<?=$projectData->project_id?>" data-invoice_id="<?=$invoice->invoice_id?>" id="deleteInvoice">
                                            <i class="fas fa-trash text-danger"></i>
                                        </a>
                                        <?php }?>

                                    </div>
                                </td>
                                </tr>

                        <?php    }
                        }else{ ?>
                        <tr>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td>No Record Found!!</td>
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
          <h5 class="modal-title" id="addInvoiceModalLabel">Add Invoice</h5>
          <button type="button" class="close" data-dismiss="modal">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body" id="getUpdtedDataForInvoice">
          <form id="invoiceForm" class="form-layout">
            <div class="row">

              <div class="form-group col-lg-12">
                <label>Project Name</label>
                <div class="multiple-select-dropdown">
                  <select class="form-control" id="modalProjectNameDropdown" name="">
                    <option value="1">Finance Department</option>
                    <option value="2">Human Resource (HR)</option>
                    <option value="3">Information Technology (IT)</option>
                    <option value="4">Marketing & Communications</option>
                    <option value="5">Research & Development (R&D)</option>
                  </select>
                </div>
              </div>

              <div class="form-group col-lg-3  col-md-4  col-sm-6 col-12">
                <label>Invoice No.</label>
                <input type="text" class="form-control">
              </div>

              <div class="form-group col-lg-3  col-md-4  col-sm-6 col-12">
                <label>Invoice Date</label>
                <input type="date" class="form-control">
              </div>

              <div class="form-group  col-lg-3  col-md-4  col-sm-6 col-12">
                <label>Base Amount</label>
                <input type="number" class="form-control">
              </div>

              <div class="form-group  col-lg-3  col-md-4  col-sm-6 col-12">
                <label>Tax Amount</label>
                <input type="number" class="form-control">
              </div>

              <div class="form-group  col-lg-3  col-md-4  col-sm-6 col-12">
                <label>Total Amount</label>
                <input type="number" class="form-control" readonly>
              </div> 
              <div class="form-group  col-lg-3  col-md-4  col-sm-6 col-12">
                <label>Upload Invoice</label>
                <input type="file" class="form-control">
              </div>

              <div class="form-group  col-lg-3  col-md-4  col-sm-6 col-12">
                <label>Physical Progress % at the time of invoicing</label>
                <input type="number" class="form-control">
              </div>
              <div class="form-group col-lg-12 col-md-12 col-sm-12 col-12">
                <label>Remarks</label>
                <textarea class="form-control" rows="3"></textarea>
              </div>
            </div>
          </form>
          <div class="btn-toolbar justify-content-end">
            <button type="button" class="btn btn-info">Save as Draft</button>
            <button type="submit" class="btn btn-success">Submit</button>
            <button type="reset" class="btn btn-secondary">Clear</button>
          </div>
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
        '#modalProjectNameDropdown': 'Select Project Name',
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
        '#modalProjectNameDropdown': 'Select Project Name'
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
$(document).on('click','#addNewInvoice,#editPorjectInvoice',function(event){
  event.preventDefault();
  console.log($(this).attr('id'));
  var invoice_id='';
  if($(this).attr('id')=='editPorjectInvoice'){
    invoice_id = $(this).attr('data-invoice_id');
  }
  var project_id = $(this).attr('data-project_id');
  var datatType = $(this).attr('data-title');
  loader(1);
    $.ajax({
        type: "POST",
        url: '<?=base_url('Invoice/getInvoideData'); ?>',
        data: {project_id:project_id,datatType:datatType,invoice_id:invoice_id},
        success: function(response) {
            var res = JSON.parse(response);
            loader(0);
            if(res.status==1){
                $('#addInvoiceModal').modal('show');
                $('#addInvoiceModal').find('#getUpdtedDataForInvoice').html(res.modelpopupBodyHtml);
            }else{
                swal('', res.msgs, 'error');
            }
        },
        error: function(response) {
            console.log(response);
        }
    });
})


$(document).on('click','#deleteInvoice',function(event){
  event.preventDefault();
  var project_id = $(this).attr('data-project_id');
  var datatType = $(this).attr('data-title');
  var invoice_id = $(this).attr('data-invoice_id');
  loader(1);
  $.ajax({
        type: "POST",
        url: '<?=base_url('Invoice/deleteInvoideData'); ?>',
        data: {project_id:project_id,datatType:datatType,invoice_id:invoice_id},
        success: function(response) {
            var res = JSON.parse(response);
            loader(0);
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


$(document).on('click','#submitInvoiceData',function(){
  var invoice_id = $('#invoice_id').val();
  var project_id = $('#project_id').val();
  var invoice_number = $('#invoice_number').val();
  var invoice_date = $('#invoice_date').val();
  var invoice_base_amount = $('#invoice_base_amount').val();
  var tax_amount = $('#tax_amount').val();
  var total_invoice_amount = $('#total_invoice_amount').val();
  var invoice_document = $('#invoice_document').val();
  var actual_physical_progress = $('#actual_physical_progress').val();
  var invoice_remark = $('#invoice_remark').val();

  if(project_id==''){
    $('#project_id').addClass('is-invalid').focus();
    return false;
  }else{
    $('#project_id').removeClass('is-invalid');
  }

  if(invoice_number==''){
    $('#invoice_number').addClass('is-invalid').focus();
    return false;
  }else{
    $('#invoice_number').removeClass('is-invalid');
  }
  if(invoice_date==''){
    $('#invoice_date').addClass('is-invalid').focus();
    return false;
  }else{
    $('#invoice_date').removeClass('is-invalid');
  }
  if(invoice_base_amount==''){
    $('#invoice_base_amount').addClass('is-invalid').focus();
    return false;
  }else{
    $('#invoice_base_amount').removeClass('is-invalid');
  }
  if(tax_amount==''){
    $('#tax_amount').addClass('is-invalid').focus();
    return false;
  }else{
    $('#tax_amount').removeClass('is-invalid');
  }
  if(total_invoice_amount==''){
    $('#total_invoice_amount').addClass('is-invalid').focus();
    return false;
  }else{
    $('#total_invoice_amount').removeClass('is-invalid');
  }
    if(invoice_id=='' || invoice_id == 0){
        if(invoice_document==''){
            $('#invoice_document').addClass('is-invalid').focus();
            return false;
        }else{
            $('#invoice_document').removeClass('is-invalid');
        }
    }
  if(actual_physical_progress==''){
    $('#actual_physical_progress').addClass('is-invalid').focus();
    return false;
  }else{
    $('#actual_physical_progress').removeClass('is-invalid');
  }
  
  if(invoice_remark==''){
    $('#invoice_remark').addClass('is-invalid').focus();
    return false;
  }else{
    $('#invoice_remark').removeClass('is-invalid');
  }

  var myFormData = new FormData($('#invoiceForm')[0]);
    $.ajax({
        type: "POST",
        url: '<?=base_url('Invoice/saveInvoice'); ?>',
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
$(document).on('change','#invoice_base_amount, #tax_amount',function(){
  var invoice_base_amount = $('#invoice_base_amount').val();
  var tax_amount = $('#tax_amount').val();
  var total_amount = 0;
  if(invoice_base_amount!=''){
    total_amount = parseInt(total_amount) + parseInt(invoice_base_amount);
  }else{
    total_amount = parseInt(total_amount) + 0;
  }
  if(tax_amount!=''){
    total_amount = parseInt(total_amount) + parseInt(tax_amount);
  }else{
    total_amount = parseInt(total_amount) + 0;
  }
  if(total_amount > 0){
    $('#total_invoice_amount').val(total_amount)
  }else{
    $('#total_invoice_amount').val('')
  }
})
$(document).on('change','#project_id',function(){
  var project_id = $(this).val();
  var physicalProgress = '';
  if(project_id > 0 && project_id!=''){
    physicalProgress = $(this).find('option:selected').attr('data-physicalProgress');
  }
  $('#actual_physical_progress').val(physicalProgress);
})


$(document).on('change','#project_id',function(){
  var project_id = $(this).val();
  var physicalProgress = '';
  if(project_id > 0 && project_id!=''){
    physicalProgress = $(this).find('option:selected').attr('data-physicalProgress');
  }
  $('#actual_physical_progress').val(physicalProgress);
})
</script>
</body>
</html>