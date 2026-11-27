<!doctype html>
<html lang="en">

<head>
   <meta charset="utf-8" />
   <title>Bulk Upload</title>
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
   <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
   <?php $this->load->view('common/dashhead'); ?>
   <style type="text/css">
      .switch-field label {
         width: 50%
      }

      .dataTables_filter {
         float: left;
      }

      .dataTables_length {
         float: right;
      }

      .dataTables_filter input {
         width: 100% !important;
      }

      .top_btns_action li a {
         font-weight: 700 !important;
      }
   </style>

<body>
   <!-- Begin page -->
   <div id="layout-wrapper">
      <!-- <div id="preloader">
         <div id="status">
             <div class="spinner-chase">
                 <div class="chase-dot"></div>
                 <div class="chase-dot"></div>
                 <div class="chase-dot"></div>
                 <div class="chase-dot"></div>
                 <div class="chase-dot"></div>
                 <div class="chase-dot"></div>
             </div>
         </div>
         </div> -->
      <?php $this->load->view('common/dashheader'); ?>
      <!-- </div>  -->
      <!-- ============================================================== -->
      <!-- Start right Content here -->
      <!-- ============================================================== -->
      <div class="main-content">
         <div class="page-content">
            <div class="container-fluid">
               <!-- start page title -->
               <div class="row">
                  <div class="col-12">
                     <div class="page-title-box d-flex align-items-center justify-content-between">
                        <ul class="list-inline project_name_drop">
                           <li class="list-inline-item">
                              <h4 class="mb-0 font-size-18">Bulk Upload</h4>
                           </li>
                        </ul>
                        <div class="page-title-right">
                           <ol class="breadcrumb m-0">
                              <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                              <li class="breadcrumb-item active">Bulk Upload</li>
                           </ol>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- end page title -->
               <div class="row">
                  <!-- end row -->
                  <div class="col-md-8" style="margin: 0 auto">
                     <div class="card boxshadow">
                        <div class="card-body">
                           <?php if (null !== $this->session->flashdata('error')) { ?>
                              <div class="col-lg-12 mx-auto">
                                 <div class="card alert alert-danger">
                                    <?= $this->session->flashdata('error') ?>
                                 </div>
                              </div>
                           <?php } ?>
                           <?php if (null !== $this->session->flashdata('success')) { ?>
                              <div class="col-lg-12 mx-auto">
                                 <div class="card alert alert-success">
                                    <?= $this->session->flashdata('success') ?>
                                 </div>
                              </div>
                           <?php } ?>
                           <!-- add agency form -->
                           <form id="agency_form" class="outer-repeater float-none" action="<?= base_url('bulkupload/product_bulk_upload'); ?>" method="POST" onsubmit="return validateForm()" enctype="multipart/form-data">

                              <div class="clearfix"></div>
                              <div class="col-md-12">
                                 <div class=" row">
                                    <label class="col-form-label col-lg-12">Project <span style="color:red">*</span></label>
                                    <div class="col-lg-12">
                                       <div class=" input-group">
                                          <select class="inner form-control" name="project" id="project"  style="width:2000px;">
                                             <option value="0"> Select Project</option>
                                             <?php foreach ($projects as $key => $project) { ?>
                                                <option value="<?= $project->project_id ?>"><?= $project->project_title ?></option>
                                             <?php } ?>
                                          </select>
                                       </div>
                                       <span id="project_error" class="text-danger"></span>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-12">
                                 <div class=" row">
                                    <label class="col-form-label col-lg-12">Stage <span style="color:red">*</span></label>
                                    <div class="col-lg-12">
                                       <div class=" input-group">
                                          <select class="inner form-control" name="stage" id="stage">
                                             <option value="0"> Select Stage</option>
                                             <?php foreach ($stages as $key => $stage) { ?>
                                                <option value="<?= $stage->project_stage_id ?>"><?= $stage->stage_name ?></option>
                                             <?php } ?>
                                          </select>
                                       </div>
                                       <span id="stage_error" class="text-danger"></span>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-12">
                                 <div class="row">
                                    <label class="col-form-label col-lg-12">Choose File</label>
                                    <div class="col-lg-12">
                                       <div class=" input-group">
                                          <input type="file" name="excelUpload" id="excelUpload" class="form-control">
                                       </div>
                                    </div>
                                 </div>
                                 <span id="excelUpload_error" class="text-danger"></span>
                              </div>

                              <div class="col-md-12" style="display:none;">
                                 <div class=" row">
                                    <label class="col-form-label col-lg-12">Hierarchy Level</label>
                                    <div class="col-lg-12">
                                       <div class=" input-group">
                                          <select class="inner form-control" name="hierarchy" id="hierarchy">
                                             <option value="0"> Select Hierarchy</option>
                                             <!-- <option value="5"> 5 Level</option> -->
                                             <option value="6"> 6 Level</option>
                                             <option value="7" selected> 7 Level</option>
                                             <option value="8"> 8 Level</option>
                                             <option value="9"> 9 Level</option>
                                             <option value="10"> 10 Level</option>
                                          </select>
                                          <!-- <input type="number" class="form-control" name="hierarchy" id="hierarchy" min="1"> -->
                                       </div>
                                       <span id="hierarchy_error" class="text-danger"></span>
                                    </div>
                                 </div>
                              </div>
                              <div class="row justify-content-end">
                                 <div class="col-lg-12 text-center">
                                    <ul class="list-inline">
                                       <li class="list-inline-item">
                                          <input style="margin-top:20px; " class="btn btn-primary createTask" type="submit" name="upload" id="upload" value="Upload">
                                          <!--                                                 <a class="btn btn-primary createTask"></a>
                                             -->
                                       </li>
                                    </ul>
                                 </div>
                              </div>
                              <div class="row justify-content-end">
                                 <div class="col-lg-12">
                                    <span style="color: red">*</span> Only xlsx and xls is allowed.
                                 </div>
                              </div>
                           </form>
                           <!-- add agency form -->
                        </div>
                     </div>
                  </div>
                  <!-- container-fluid -->
               </div>
               <!-- End Page-content -->
               <?php $this->load->view('common/dashfooter'); ?>
            </div>
            <!-- end main content-->
         </div>
      </div>
      <!-- END layout-wrapper -->
      <!-- JAVASCRIPT -->
      <?php $this->load->view('common/dashfoot'); ?>
      <script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
      <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
      <script type="text/javascript">
         function validateForm() {
            var project = $('#project').val();
            var stage = $('#stage').val();
            var excelUpload = $('#excelUpload').val();
            var hierarchy = $('#hierarchy').val();

            if (project == 0) {
               $('#project_error').html('Please select project');
               $('html,body').animate({
                  scrollTop: $("#excelUpload").offset().top - 190
               }, 'slow');
               return false;
            } else {
               $('#project_error').html('');
            }

            if (stage == 0) {
               $('#stage_error').html('Please select stage');
               $('html,body').animate({
                  scrollTop: $("#excelUpload").offset().top - 190
               }, 'slow');
               return false;
            } else {
               $('#stage_error').html('');
            }

            if (excelUpload == '') {
               $('#excelUpload_error').html('Please select file');
               $('html,body').animate({
                  scrollTop: $("#excelUpload").offset().top - 190
               }, 'slow');
               return false;
            } else {
               $('#excelUpload_error').html('');
            }

            if (!(/\.(xlsx|xls|xlsm)$/i).test(excelUpload)) {
               $('#excelUpload_error').html('Please upload valid excel file .xlsx, .xls only');
               return false;
               $(excelUpload).val('');
            } else {
               $('#excelUpload_error').html('');
            }


            /* if(hierarchy == 0){
              $('#hierarchy_error').html('Please enter hierarchy level');
              $('html,body').animate({scrollTop: $("#hierarchy").offset().top - 190},'slow');
                return false;
            }
            else{
              $('#error_agency_role_id').html('');
            }
			 */

            return true;
         }
      </script>
      <script>
         $(document).ready(function() {
            $('#project').select2({
               placeholder: "Select a Project",
               allowClear: true
            });
         });
      </script>
      
      <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
</body>

</html>