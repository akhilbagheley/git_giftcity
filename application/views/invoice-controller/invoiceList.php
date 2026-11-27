<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Create Invoice | Simhasth Ujjain 2028</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
          <h2>Create Invoice </h2>
          <div class="btn-toolbar">
            <?php if(userPermission('add_invoice')){ ?>
            <button class="btn btn-primary" data-toggle="modal" data-target="#addInvoiceModal">
              <i class="fa fa-file-invoice"></i>
              <span class="btn-text">Add Invoice</span>
            </button>
            <?php } ?>
            
            <a href="<?=base_url('Invoice')?>" class="btn btn-secondary">
              <i class="fa fa-arrow-left"></i>
              <span class="btn-text">Back</span>
            </a>
          </div>
        </div>
      </div>
    </div>

    <div class="invoive-page-dashboard">
      <div class="container-fluid">
        <div class="searchbar-area mt-2 d-none">
          <div class="row">
            <div class="col-lg-3 col-md-4 col-12">
              <div class="form-group">
                <select class="form-control" id="project_districts_id" name="department_id[]" multiple>
                  <option value="1">Finance Department</option>
                  <option value="2">Human Resource (HR)</option>
                  <option value="3">Information Technology (IT)</option>
                  <option value="4">Marketing & Communications</option>
                  <option value="5">Research & Development (R&D)</option>
                </select>
              </div>
            </div>
            <div class="col-lg-3 col-md-4 col-12">
              <div class="form-group">
                <select class="form-control" id="searchByProject" name="department_id[]" multiple>
                  <option value="1">Finance Department</option>
                  <option value="2">Human Resource (HR)</option>
                  <option value="3">Information Technology (IT)</option>
                  <option value="4">Marketing & Communications</option>
                  <option value="5">Research & Development (R&D)</option>
                </select>
              </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-12">
              <div class="btn-toolbar">
                <button type="button" class="btn btn-primary">Search</button>
                <button type="button" class="btn btn-secondary">Reset</button>
              </div>
            </div>
          </div>
        </div>

        <div class="invoice-card-wrapper">
          <div class="media-card-wrapper">
            <div class="media-card bg-light-green">
              <div class="icon-toolbar-count">
                <span class="media-count-no"><?=(isset($sqlkpi) && !empty($sqlkpi) && $sqlkpi[0]->total_project > 0)?$sqlkpi[0]->total_project:''?></span>
                <i class="mdi mdi-briefcase-outline media-card-icon"></i>
              </div>
              <a href="javascript:void(0);" class="media-count-title stretched-link">
                Total <br />Projects
              </a>
            </div>
            <div class="media-card bg-light-blue">
              <div class="icon-toolbar-count">
                <span class="media-count-no"><?=(isset($sqlkpi) && !empty($sqlkpi) && $sqlkpi[0]->total_vendor_onboarded > 0)?$sqlkpi[0]->total_vendor_onboarded:''?></span>
                <i class="mdi mdi-account-tie-outline media-card-icon"></i>
              </div>
              <a href="javascript:void(0);" class="media-count-title stretched-link">
                Contractors <br />Onboarded
              </a>
            </div>
            <!-- <div class="media-card bg-light-gray">

              <div class="icon-toolbar-count">
                <span class="media-count-no"><i class="mdi mdi-currency-inr"></i> 250 <small>Cr</small></span>
                <i class="mdi mdi-cash-multiple media-card-icon"></i>
              </div>
              <a href="javascript:void(0);" class="media-count-title stretched-link">
                Total Sanctioned <br />Amount
              </a>
            </div> -->
            <div class="media-card bg-light-cyan">

              <div class="icon-toolbar-count">
                <span class="media-count-no"><i class="mdi mdi-currency-inr"></i><?=(isset($sqlkpi) && !empty($sqlkpi) && $sqlkpi[0]->total_invoice_amount > 0)?convertToReadableFormatData($sqlkpi[0]->total_invoice_amount):''?></span>
                <i class="mdi mdi-receipt-text-outline media-card-icon"></i>
              </div>
              <a href="javascript:void(0);" class="media-count-title stretched-link">
                Total Invoice <br />Raised
              </a>
            </div>

            <div class="media-card bg-light-green-3">

              <div class="icon-toolbar-count">
                <span class="media-count-no"><i class="mdi mdi-currency-inr"></i><?=(isset($sqlkpi) && !empty($sqlkpi) && $sqlkpi[0]->total_processed_amount > 0)?convertToReadableFormatData($sqlkpi[0]->total_processed_amount):''?></span>
                <i class="mdi mdi-progress-clock media-card-icon"></i>
              </div>
              <a href="javascript:void(0);" class="media-count-title stretched-link">
                Processing <br />Amount
              </a>
            </div>

            <div class="media-card bg-color-red">

              <div class="icon-toolbar-count">
                <span class="media-count-no"><i class="mdi mdi-currency-inr"></i><?=(isset($sqlkpi) && !empty($sqlkpi) && $sqlkpi[0]->total_processed_amount > 0 && $sqlkpi[0]->total_invoice_amount > 0)?convertToReadableFormatData(($sqlkpi[0]->total_invoice_amount) - ($sqlkpi[0]->total_processed_amount)):''?></span>
                <i class="mdi mdi-alert-circle-outline media-card-icon"></i>
              </div>
              <a href="javascript:void(0);" class="media-count-title stretched-link">
                Pending Invoice <br />Amount
              </a>
            </div>
          </div>
        </div>

        <div class="invoice-graph-wrapper">
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 mb-3">
              <div class="atr-graph-container">
                <h2 class="graph-title">Project wise Invoice Status (Process and Pending) </h2>
                <div id="statusBarChart"></div>
              </div>
            </div>


            <div class="col-lg-12 col-md-12 col-sm-12 mb-3">
              <div class="invoice-table-card card " id="fullViewCard1">
                <div class="card-header card-toolbar">
                  <h2 class="card-title">Projects where Invoice is Raised </h2>
                  <div class="btn-header-toolbar">
                    <a href="javascript:void(0);" class="fullscreen-btn" data-fullscreen-target="#fullViewCard1">
                      <i class="fa fa-expand-arrows-alt"></i> <span class="btn-text">Full Screen</span>
                    </a>
                  </div>
                </div>
                <div class="card-body">
                  <div class="table-responsive new-table-wrapper">
                    <table class="table table-bordered table-striped progress-table text-wrap-table" id="invoiceListTable">
                      <thead>
                        <tr>
                          <th>Sr. no.</th>
                          <th>Department</th>
                          <th>Execution Agency</th>
                          <th>Project Name</th>
                          <th>Sanctioned Cost (in Cr.)</th>
                          <th>Contractor</th>
                          <th>Invoice Raised</th>
                          <th>Invoice Amount (in Cr.)</th>
                          <th>Processed Amount (in Cr.)</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if(isset($invoiceList) && !empty($invoiceList)){
                          foreach($invoiceList as $key=>$project){ ?>
                          <tr>
                          <td><?=$key + 1?></td>
                          <td><?=getAgencyNameById($project->project_department_id)?></td>
                          <td><?=getAgencyNameById($project->executing_agency_id)?></td>
                          <td><?=$project->project_title?></td>
                          <td><?=($project->mantri_sanctioned_amount!='')?convertToReadableFormatData($project->mantri_sanctioned_amount):''?></td>
                          <td><?=($project->vender_onboard==1 && $project->vendor_name!='')?$project->vendor_name:''?></td>
                          <td><?=$project->total_invoice?></td>
                          <td><?=convertToReadableFormatData($project->total_invoice_amount)?></td>
                          <td><?=convertToReadableFormatData($project->total_processed_amount)?></td>
                          <td>
                            <div class="tbl-btn-toolbar tooltip-toolbar">

                              <?php if($project->total_invoice > 0 && userPermission('edit_invoice')){?>

                                <a href="<?=base_url('Invoice/projectWiseInvoiceList/'.encrypt($project->project_id))?>" data-project_id="<?=$project->project_id?>" data-title="Edit Invoice" target="_blank" class="btn-icon text-primary tooltip-text" id="editPorjectInvoice">
                                  <i class="fas fa-edit"></i>
                                </a>

                              <?php }?>
                              <?php if(userPermission('add_invoice')){ ?>
                              <a href="#" data-project_id="<?=$project->project_id?>" data-title="Add Invoice" class="btn-icon text-success tooltip-text" id="addNewInvoice">
                                <i class="fas fa-plus-circle"></i>
                              </a>
                              <?php }?>

                            </div>
                          </td>
                        </tr>
                        <?php  }
                        }else{ ?>
                        <tr>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td>No record Found!</td>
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
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addInvoiceModalLabel">Add Invoice</h5>
          <button type="button" class="close" data-dismiss="modal">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body" id="getUpdtedDataForInvoice">
          <form id="invoiceForm" class="form-layout" method="POST" enctype='multipart/form-data'>
            <div class="row">
              <div class="form-group col-lg-12">
                <label>Project Name</label>
                <div class="multiple-select-dropdown">
                  <select class="form-control" id="project_id" name="project_id">
                    <option value="" data-physicalProgress="">Select Project</option>
                    <?php  if(!empty($invoiceList) && count($invoiceList) > 0){
                      foreach($invoiceList as $key=>$project){ ?>
                        <option value="<?=$project->project_id?>" data-physicalProgress="<?=$project->physical_progress?>"><?=$project->project_title?></option>
                    <?php  }
                    } ?>
                  </select>
                </div>
              </div>
              <div class="form-group col-lg-3  col-md-4  col-sm-6 col-12">
                <label>Invoice No.</label>
                <input type="text" id="invoice_number" name="invoice_number" class="form-control numeric">
              </div>
              <div class="form-group col-lg-3  col-md-4  col-sm-6 col-12">
                <label>Invoice Date</label>
                <input type="date" id="invoice_date" name="invoice_date" class="form-control">
              </div>
              <div class="form-group  col-lg-3  col-md-4  col-sm-6 col-12">
                <label>Base Amount</label>
                <input type="number" id="invoice_base_amount" name="invoice_base_amount" class="form-control numeric">
              </div>
              <div class="form-group  col-lg-3  col-md-4  col-sm-6 col-12">
                <label>Tax Amount</label>
                <input type="number" id="tax_amount" name="tax_amount" class="form-control numeric">
              </div>
              <div class="form-group  col-lg-3  col-md-4  col-sm-6 col-12">
                <label>Total Amount</label>
                <input type="number" id="total_invoice_amount" name="total_invoice_amount" class="form-control numeric" readonly>
              </div> 
              <div class="form-group  col-lg-3  col-md-4  col-sm-6 col-12">
                <label>Upload Invoice</label>
                <input type="file" id="invoice_document" name="invoice_document" class="form-control">
              </div>
              <div class="form-group  col-lg-3  col-md-4  col-sm-6 col-12">
                <label>Physical Progress % at the time of invoicing</label>
                <input type="text" readonly id="actual_physical_progress" name="actual_physical_progress" class="form-control">
              </div>
              <div class="form-group col-lg-12 col-md-12 col-sm-12 col-12">
                <label>Remarks</label>
                <textarea class="form-control" id="invoice_remark" name="invoice_remark" rows="3"></textarea>
              </div>
            </div>
          </form>
          <div class="btn-toolbar justify-content-end">
            <button type="submit" class="btn btn-success" id="submitInvoiceData">Submit</button>
            <button type="reset" class="btn btn-secondary" onclick="reloadThisPage()">Clear</button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php $this->load->view('common/dashfooter'); ?>
  <?php $this->load->view('common/dashfoot'); ?>
  <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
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

     var chatData =[]
    if('<?=json_encode($chartData)?>'!=''){
      chatData = '<?=json_encode($chartData)?>';
    }

    var graphData = JSON.parse(chatData);
    console.log(graphData, 'graphData ')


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
        '#project_districts_id': 'Search by Department/Agency',
        '#searchByProject': 'Search by Projects'
      };
      $.each(dropdownConfigs, function(id, placeholder) {
        $(id).multiselect({
          includeSelectAllOption: true,
          enableFiltering: true,
          buttonWidth: "100%",
          nonSelectedText: placeholder,
        });
      });


      var agencies = graphData.projectName;
      var requestData = graphData.requestData;
      var processedData = graphData.processedData;

      var barOptions = {
        series: [{
            name: 'Request',
            data: requestData
          },
          {
            name: 'Processed',
            data: processedData
          }
        ],

        chart: {
          type: 'bar',
          height: 300,
          toolbar: {
            show: true, // ✅ enable toolbar
            tools: {
              download: true, // PNG / SVG
              selection: false,
              zoom: false,
              zoomin: false,
              zoomout: false,
              pan: false,
              reset: false
            },
            export: {
              csv: {
                filename: 'agency-wise-invoice-status',
                headerCategory: 'Agency',
                headerValue: 'Value'
              },
              svg: {
                filename: 'agency-wise-invoice-status'
              },
              png: {
                filename: 'agency-wise-invoice-status'
              }
            }
          }
        },

        title: {
          text: ' ',
          align: 'center',
          style: {
            fontSize: '14px',
            fontWeight: 600
          }
        },

        colors: ['#0B5ED7', '#FD7E14'], 

        plotOptions: {
          bar: {
            columnWidth: '45%',
            borderRadius: 4
          }
        },

        dataLabels: {
          enabled: false
        },

        legend: {
          position: 'bottom'
        },

        xaxis: {
          categories: agencies,
          labels: {
            rotate: -20
          }
        },

        yaxis: {
          min: 0
        },

        grid: {
          strokeDashArray: 4
        }
      };

      var statusBarChart = new ApexCharts(
        document.querySelector("#statusBarChart"),
        barOptions
      );
      statusBarChart.render();

      $('#invoiceListTable').DataTable({
            //  scrollY: "500px",
             paging: true,
             dom: 'Bfrtip', 
             buttons: [{
                 extend: 'excelHtml5',
                 text: 'Export to Excel',
                 title: 'InvoiceList',
                 className: 'ct__btn btn btn-primary export-excel-btn',
                 exportOptions: {
                     columns: ':visible' 
                 }
             }],
         });

    });
$(document).on('change','#project_id',function(){
  var project_id = $(this).val();
  var physicalProgress = '';
  console.log('avlok')
  if(project_id > 0 && project_id!=''){
    physicalProgress = $(this).find('option:selected').attr('data-physicalProgress');
     console.log('pachouri = ',physicalProgress)
  }
  $('#actual_physical_progress').val(physicalProgress);
})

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


$(document).on('click','#submitInvoiceData',function(){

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
  if(invoice_document==''){
    $('#invoice_document').addClass('is-invalid').focus();
    return false;
  }else{
    $('#invoice_document').removeClass('is-invalid');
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
$(document).on('click','#addNewInvoice',function(event){
  event.preventDefault();
  var project_id = $(this).attr('data-project_id');
  var datatType = $(this).attr('data-title');
  loader(1);
  $.ajax({
        type: "POST",
        url: '<?=base_url('Invoice/getInvoideData'); ?>',
        data: {project_id:project_id,datatType:datatType},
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
</script>
</body>

</html>