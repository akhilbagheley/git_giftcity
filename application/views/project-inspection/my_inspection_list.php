<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Projct Inspection Module</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/public/css/newDash.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/public/css/dashboard-new.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/public/css/project.css'); ?>" />
  <!-- DataTables CSS -->
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
  <?php $this->load->view('common/dashhead'); ?>
</head>
<body>
  <?php $this->load->view('common/dashheader'); ?>
 
  <div class="page-header-view py-2 mb-3">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>Allotted Inspection</h2> 
                </div> 
            </div>
        </div>
  <div class="container-fluid">
    <div class="main-body-content">

      <div class="card shadow rounded-4 border-none">
        <div class="card-body zoom-content p-1 monitoring-list-view">
          <?php if (!empty($this->session->flashdata('message'))) { ?>
            <div class="alert alert-primary alert-dismissable" role="alert">
              <?php echo $this->session->flashdata('message');
              unset($_SESSION['message']); ?>
            </div>
          <?php  } ?>


           <div class="table-responsive table-grid-view mobile-table-view " id="ajaxDataTableRecord">
             <table id="tableFirst" class="datatable table table-striped table-bordered task_table_list">
              <thead>
                <tr>
                <th style="width: 5%;" class="text-center"><?= $this->lang->line('s_no') ?></th>
                  <th style="width: 40%;" class="text-left"><?= $this->lang->line('project') ?></th>
                  <th style="width: 20%;" class="text-left">Officer Name , Designation, Office </th>
                  <th style="width: 10%;" class="text-left">Inspection Frequency </th>
                    <th style="width: 10%;" class="text-left">Duration </th>
                    <th style="width: 10%;" class="text-left">Type</th>
                    <th class="width: 10%">Category Download Report Format</th>
                  <th style="width: 10%;" class="text-left">Assigned BY</th>
                  <th style="width: 10%;" class="text-left">Alloted Date</th>
                </tr>


              </thead>
               <tbody>
     <?php
      $s_no = 1;
      if (!empty($AssignedProjectData)) {
        foreach ($AssignedProjectData as $row) {
          // Officer ke agency name nikalna agar chahiye toh
          // Agar getAgencyNameById function available hai
          $agencyName = getAgencyNameById($row->officer_agency);

          // Assigned By (assuming created_by field hai)
          $assignedByName = '';
          if (!empty($row->created_by)) {
            $assignedByName = getUserDetailsByUserId($row->created_by);  // Agar aisa function available hai
          }

           $inspectionType = ($row->inspection_type == 1) ? "Manual" : "Random";
      ?>
         <tr>
           <td data-title="<?= $this->lang->line('s_no') ?>" class="text-center"><?= $s_no++; ?></td>
           <td data-title="<?= $this->lang->line('project') ?>"><?= htmlspecialchars($row->project_title); ?> 
               <div class="btn-toolbar mt-1">
                 <a href="<?= base_url('ProjectMonitoring/downloadPIPpdf/' . encrypt($row->project_id)) ?>" class="btn btn-primary btn-sm h-auto">
                        <i class=" fa fa-file-pdf"></i><span class="btn-text">Download Project info in PDF</span></a>
               </div>
          </td>
           <td data-title="Officer Name , Designation, Office"><?= htmlspecialchars($row->officer_name); ?>, <?= htmlspecialchars($row->officer_designation); ?>, <?= htmlspecialchars($agencyName); ?>
           </td>
           <td data-title="Inspection Frequency"><?= geFrequencyType($row->inspection_frequency); ?></td>
           <td data-title="Duration">
                    <?php
                      $start = (!empty($row->start_date) && $row->start_date != '0000-00-00') 
                                ? date('d-m-Y', strtotime($row->start_date)) 
                                : '';
                      $end   = (!empty($row->end_date) && $row->end_date != '0000-00-00') 
                                ? date('d-m-Y', strtotime($row->end_date)) 
                                : '';

                      if ($start && $end) {
                          echo $start . ' To ' . $end;
                      }  else {
                          echo '-';
                      }
                    ?>
                  </td>
            

           <td data-title="Type"><?= $inspectionType; ?></td> <!-- ✅ New Column Value -->
             <td data-title="Category Download Report Formate">
                <?php
                echo $row->category_name.'<br>';
                
                if (!empty($row->category_report_format)) { ?>
                    <!-- <a href="<?= base_url('uploads/category_icon/' . $row->category_report_format); ?>"  download title="Download Report Format" > </a> -->
                     <a href="<?= base_url('ProjectInspection/reportFormatReport/' .$row->id); ?>" > Click Here to download Report Format  <i class="fa fa-download" aria-hidden="true"></i> </a>
                <?php } else { ?>
                    <span class="text-muted">N/A</span>
                <?php } ?>
            </td>
           <td data-title="Assigned BY"><?= htmlspecialchars($assignedByName->user_full_name); ?></td>
           <td data-title="Alloted Date"><?= !empty($row->created_on) ? date('d-m-Y', strtotime($row->created_on)) : '' ?></td>
          
         </tr>
     <?php
        }
      }
      ?>
   </tbody>
             

            </table>
           
          </div>
          
        </div>

      </div>
    </div>
  </div>  


<!-- MODAL: Add Ispection Report -->





  <?php $this->load->view('common/dashfooter'); ?>
  <!-- JAVASCRIPT -->
  <?php $this->load->view('common/dashfoot'); ?>
  <!-- DataTables JS -->
  <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
  <!-- DataTables Buttons extension -->
  <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
  <script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
  <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
</body>

<script>
$(document).ready(function() {
    $('#tableFirst').DataTable({
        dom: 'Bfrtip',   // Buttons + Filter (search) + Table + Pagination
        buttons: [
            {
                extend: 'excelHtml5',
                title: 'Inspection_Report',  // Excel file ka naam
                exportOptions: {
                    columns: ':visible'      // Sirf visible columns export honge
                }
            },
            
        ],
        paging: true,       // pagination
        searching: true,    // search box enable
        ordering: true,     // sorting enable
        pageLength: 50,     // default 10 rows per page
        language: {
            searchPlaceholder: "Type to search...",
            search: ""
        }
    });
});
</script>

</html>