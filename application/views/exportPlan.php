<!doctype html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <title>Bulk Upload</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
      <?php $this->load->view('common/dashhead');?>
      <style type="text/css">
         .switch-field label{ width: 50% }
         .dataTables_filter{
         float: left;
         }
         .dataTables_length{
         float: right;
         }
         .dataTables_filter input{
         width: 100% !important;
         }
         .top_btns_action li a{
         font-weight: 700 !important;
         }
      </style>
   <body >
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
      <?php $this->load->view('common/dashheader');?>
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
                              <h4 class="mb-0 font-size-18">Project Plan</h4>
                           </li>
                        </ul>
                        <div class="page-title-right">
                           <ol class="breadcrumb m-0">
                              <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                              <li class="breadcrumb-item active">Project Plan</li>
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
                           <!-- add agency form -->
                           <form>
                              <div class="col-md-12">
                                 <div class=" row">
                                    <label class="col-form-label col-lg-12">Projects</label>
                                    <div class="col-lg-12">
                                       <div class=" input-group">
                                          <select class="inner form-control" name="hierarchy" id="project" >
                                             <option value="0"> Select Project</option>
                                             <?php foreach($projects as $project){ ?>
                                             <option value="<?=$project->project_id?>"> <?=$project->project_title?></option>
                                             <?php } ?>
                                             
                                          </select>
                                          <!-- <input type="number" class="form-control" name="hierarchy" id="hierarchy" min="1"> -->
                                       </div>
                                       <span id="hierarchy_error" class="text-danger"></span>
                                    </div>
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
               <?php $this->load->view('common/dashfooter');?>
            </div>
            <!-- end main content-->
         </div>
      </div>
      <!-- END layout-wrapper -->
      <!-- JAVASCRIPT -->
      <?php $this->load->view('common/dashfoot');?>
      <script src="<?=base_url('assets/public/js/tasklist.init.js');?>"></script>
      <script src="<?=base_url('assets/public/js/bootstrap-datepicker.min.js');?>"></script>
      <script type="text/javascript">

        $(document).ready(function(){
          $('#project').change(function(){
              if($(this).val()){
                window.location.href = "<?=base_url('master/excel_export')?>/"+$(this).val(); 
              }
          });
        })         
         
      </script>
   </body>
</html>