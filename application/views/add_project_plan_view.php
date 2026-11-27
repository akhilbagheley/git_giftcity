 <!doctype html>
 <html lang="en">

 <head>
     <meta charset="utf-8" />
     <title>MoM | Ujjain Simhasth 2028</title>
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <?php $this->load->view('common/dashhead'); ?>
     <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
     <!-- DataTables CSS -->
     <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
 </head>

 <body class="mom-page">
     <?php $this->load->view('common/dashheader'); ?>
     <main>
         <div class="page-header-view py-2 mb-3">
             <div class="container-fluid">
                 <div class="page-top-title page-header m-0">
                     <h2>Add Project Plan</h2>
                     <div class="btn-toolbar">
                         <button type="button" class="btn btn-primary" id="addBtnTask"><i class="fas fa-plus"></i> <span class="btn-text">Add Task/Sub Task</span></button>
                         <button type="button" class="btn btn-info"><i class="fas fa-plus"></i> <span class="btn-text">Add Activity</span></button>
                     </div>
                 </div>
             </div>
         </div>
         <div class="container-fluid">
             <div class="main-body-content">
                <div class="bg-cs-light border-bottom mb-2">
 <div class="row">
                     <div class="col-lg-6 col-md-8 col-sm-12 col-12">
                         <div class="project-name form-group">
                             <label for="projectSelect" class="form-label">Project Name</label>
                             <select id="projectSelect" class="form-control form-select" multiple="multiple">
                                 <option value="1">MPPHED</option>
                                 <option value="2">Project Alpha</option>
                                 <option value="3">Project Beta</option>
                                 <option value="4">Project Gamma</option>
                                 <option value="5">Project Delta</option>
                                 <option value="6">Project Epsilon</option>
                                 <option value="7">Project Zeta</option>
                                 <option value="8">Project Eta</option>
                                 <option value="9">Project Theta</option>
                                 <option value="10">Project Iota</option>
                             </select>
                         </div>
                     </div>
                 </div>
                </div>
                


                 <div class="list-grid-view project-plan-table" id="projectTaskListGrid" style="display: none;">
                     <div class="table-responsive">
                         <table class="table table-bordered" id="projectTaskTableListView">
                             <thead>
                                 <tr>
                                     <th>Sr. No.</th>
                                     <th>Task/Sub Task Name</th>
                                     <th>Weightage</th>
                                     <th>Start Date</th>
                                     <th>End Date</th>
                                     <th>Dependency</th>
                                     <th>Action</th>
                                 </tr>
                             </thead>
                             <tbody>
                                 <tr>
                                     <td>1</td>
                                     <td>Initial Planning</td>
                                     <td>5%</td>
                                     <td>2025-09-01</td>
                                     <td>2025-09-05</td>
                                     <td>None</td>
                                     <td>
                                         <div class="tbl-btn-toolbar">
                                             <a href="javascript:void(0);" class="btn-icon text-success" title="Edit">
                                                 <i class="fas fa-edit"></i>
                                             </a>
                                             <a href="javascript:void(0);" class="btn-icon text-danger" title="Remove">
                                                 <i class="fas fa-trash-alt"></i>
                                             </a>
                                         </div>
                                     </td>
                                 </tr>
                                 <tr>
                                     <td>2</td>
                                     <td>Requirement Gathering</td>
                                     <td>10%</td>
                                     <td>2025-09-06</td>
                                     <td>2025-09-12</td>
                                     <td>1</td>
                                     <td>
                                         <div class="tbl-btn-toolbar">
                                             <a href="javascript:void(0);" class="btn-icon text-success" title="Edit">
                                                 <i class="fas fa-edit"></i>
                                             </a>
                                             <a href="javascript:void(0);" class="btn-icon text-danger" title="Remove">
                                                 <i class="fas fa-trash-alt"></i>
                                             </a>
                                         </div>
                                     </td>
                                 </tr>
                                 <tr>
                                     <td>3</td>
                                     <td>Design Phase</td>
                                     <td>15%</td>
                                     <td>2025-09-13</td>
                                     <td>2025-09-20</td>
                                     <td>2</td>
                                     <td>
                                         <div class="tbl-btn-toolbar">
                                             <a href="javascript:void(0);" class="btn-icon text-success" title="Edit">
                                                 <i class="fas fa-edit"></i>
                                             </a>
                                             <a href="javascript:void(0);" class="btn-icon text-danger" title="Remove">
                                                 <i class="fas fa-trash-alt"></i>
                                             </a>
                                         </div>
                                     </td>
                                 </tr>
                                 <tr>
                                     <td>4</td>
                                     <td>Development Setup</td>
                                     <td>8%</td>
                                     <td>2025-09-21</td>
                                     <td>2025-09-25</td>
                                     <td>3</td>
                                     <td>
                                         <div class="tbl-btn-toolbar">
                                             <a href="javascript:void(0);" class="btn-icon text-success" title="Edit">
                                                 <i class="fas fa-edit"></i>
                                             </a>
                                             <a href="javascript:void(0);" class="btn-icon text-danger" title="Remove">
                                                 <i class="fas fa-trash-alt"></i>
                                             </a>
                                         </div>
                                     </td>
                                 </tr>
                                 <tr>
                                     <td>5</td>
                                     <td>Core Development</td>
                                     <td>25%</td>
                                     <td>2025-09-26</td>
                                     <td>2025-10-10</td>
                                     <td>4</td>
                                     <td>
                                         <div class="tbl-btn-toolbar">
                                             <a href="javascript:void(0);" class="btn-icon text-success" title="Edit">
                                                 <i class="fas fa-edit"></i>
                                             </a>
                                             <a href="javascript:void(0);" class="btn-icon text-danger" title="Remove">
                                                 <i class="fas fa-trash-alt"></i>
                                             </a>
                                         </div>
                                     </td>
                                 </tr>
                                 <tr>
                                     <td>6</td>
                                     <td>Testing Phase</td>
                                     <td>12%</td>
                                     <td>2025-10-11</td>
                                     <td>2025-10-18</td>
                                     <td>5</td>
                                     <td>
                                         <div class="tbl-btn-toolbar">
                                             <a href="javascript:void(0);" class="btn-icon text-success" title="Edit">
                                                 <i class="fas fa-edit"></i>
                                             </a>
                                             <a href="javascript:void(0);" class="btn-icon text-danger" title="Remove">
                                                 <i class="fas fa-trash-alt"></i>
                                             </a>
                                         </div>
                                     </td>
                                 </tr>
                                 <tr>
                                     <td>7</td>
                                     <td>User Feedback</td>
                                     <td>5%</td>
                                     <td>2025-10-19</td>
                                     <td>2025-10-22</td>
                                     <td>6</td>
                                     <td>
                                         <div class="tbl-btn-toolbar">
                                             <a href="javascript:void(0);" class="btn-icon text-success" title="Edit">
                                                 <i class="fas fa-edit"></i>
                                             </a>
                                             <a href="javascript:void(0);" class="btn-icon text-danger" title="Remove">
                                                 <i class="fas fa-trash-alt"></i>
                                             </a>
                                         </div>
                                     </td>
                                 </tr>
                                 <tr>
                                     <td>8</td>
                                     <td>Final Improvements</td>
                                     <td>10%</td>
                                     <td>2025-10-23</td>
                                     <td>2025-10-28</td>
                                     <td>7</td>
                                     <td>
                                         <div class="tbl-btn-toolbar">
                                             <a href="javascript:void(0);" class="btn-icon text-success" title="Edit">
                                                 <i class="fas fa-edit"></i>
                                             </a>
                                             <a href="javascript:void(0);" class="btn-icon text-danger" title="Remove">
                                                 <i class="fas fa-trash-alt"></i>
                                             </a>
                                         </div>
                                     </td>
                                 </tr>
                                 <tr>
                                     <td>9</td>
                                     <td>Deployment</td>
                                     <td>5%</td>
                                     <td>2025-10-29</td>
                                     <td>2025-11-01</td>
                                     <td>8</td>
                                     <td>
                                         <div class="tbl-btn-toolbar">
                                             <a href="javascript:void(0);" class="btn-icon text-success" title="Edit">
                                                 <i class="fas fa-edit"></i>
                                             </a>
                                             <a href="javascript:void(0);" class="btn-icon text-danger" title="Remove">
                                                 <i class="fas fa-trash-alt"></i>
                                             </a>
                                         </div>
                                     </td>
                                 </tr>
                                 <tr>
                                     <td>10</td>
                                     <td>Project Closure</td>
                                     <td>5%</td>
                                     <td>2025-11-02</td>
                                     <td>2025-11-05</td>
                                     <td>9</td>
                                     <td>
                                         <div class="tbl-btn-toolbar">
                                             <a href="javascript:void(0);" class="btn-icon text-success" title="Edit">
                                                 <i class="fas fa-edit"></i>
                                             </a>
                                             <a href="javascript:void(0);" class="btn-icon text-danger" title="Remove">
                                                 <i class="fas fa-trash-alt"></i>
                                             </a>
                                         </div>
                                     </td>
                                 </tr>
                             </tbody>
                         </table>
                     </div>
                 </div>


                 <div class="add-task-form" id="addTaskForm" style="display: none;">
                     <form action="" class="form-layout">
                         <div class="row">
                             <!-- <div class="col-lg-6 col-sm-6 col-12">
                                 <div class="form-group">
                                     <label for="" class="form-label">Project Name</label>
                                     <select class="form-control form-select">
                                         <option value="" selected>MPPHED</option>
                                     </select>
                                 </div>
                             </div> -->
                             <!-- ./col -->
                             <div class="col-lg-6 col-sm-6 col-12">
                                 <div class="form-group">
                                     <label for="" class="form-label">Task Name</label>
                                     <input type="text" class="form-control" placeholder="Enter Task here...">
                                 </div>
                             </div>
                             <!-- ./col -->
                             <div class="col-lg-6 col-sm-6 col-12">
                                 <div class="form-group">
                                     <label for="" class="form-label">Planned Start Date</label>
                                     <input type="date" class="form-control" placeholder="Enter Task here...">
                                 </div>
                             </div>
                             <!-- ./col -->
                             <div class="col-lg-6 col-sm-6 col-12">
                                 <div class="form-group">
                                     <label for="" class="form-label">Planned End Date</label>
                                     <input type="date" class="form-control" placeholder="Enter Task here...">
                                 </div>
                             </div>
                             <!-- ./col -->
                             <div class="col-lg-6 col-sm-6 col-12">
                                 <div class="form-group">
                                     <label class="form-label">Task Weightage (%)</label>
                                     <input type="number" class="form-control" value="60" min="0" max="100">
                                 </div>
                             </div>
                             <!-- ./col -->
                             <div class="col-lg-6 col-sm-6 col-12 d-flex align-items-center">
                                 <div class="form-check">
                                     <input type="checkbox" class="form-check-input" id="isSubTask">
                                     <label class="form-check-label" for="isSubTask">Is sub task?</label>
                                 </div>
                             </div>
                             <!-- ./col -->
                             <div class="col-lg-6 col-sm-6 col-12" id="subTaskDetails" style="display: none;">
                                 <div class="form-group">
                                     <label class="form-label">Task Parent</label>
                                     <select class="form-control">
                                         <option>Select Parent Task</option>
                                     </select>
                                 </div>
                             </div>
                             <div class="col-lg-6 col-sm-6 col-12">
                                 <div class="form-group">
                                     <label class="form-label">Task Position</label>
                                     <select class="form-control">
                                         <option>After</option>
                                         <option>Before</option>
                                     </select>
                                 </div>
                             </div>
                             <div class="col-lg-6 col-sm-6 col-12">
                                 <div class="form-group">
                                     <label class="form-label">Task Position Selector</label>
                                     <select class="form-control">
                                         <option>After</option>
                                         <option>Before</option>
                                     </select>
                                 </div>
                             </div>
                         </div>
                         <div class="row mb-2">
                             <div class="col-lg-6 col-sm-6 col-12 d-flex align-items-center">
                                 <div class="form-check">
                                     <input type="checkbox" class="form-check-input" id="isDependency">
                                     <label class="form-check-label" for="isDependency">Is Dependency ?</label>
                                 </div>
                             </div>

                         </div>
                         <div class="row" id="dependencyTaskDetails" style="display: none;">
                             <!-- Dependency Section -->
                             <div class="col-lg-4 col-sm-6 col-12">
                                 <div class="form-group">
                                     <label class="form-label">Dependency</label>
                                     <select class="form-control">
                                         <option>Select Task</option>
                                     </select>
                                 </div>
                             </div>
                             <div class="col-lg-4 col-sm-6 col-12">
                                 <div class="form-group">
                                     <label class="form-label">Selector Task</label>
                                     <select class="form-control">
                                         <option>Select Task</option>
                                     </select>
                                 </div>
                             </div>
                             <div class="col-lg-4 col-sm-6 col-12">
                                 <div class="form-group">
                                     <label class="form-label">Sub Task Selector</label>
                                     <select class="form-control">
                                         <option>Select Sub Task</option>
                                     </select>
                                 </div>
                             </div>
                         </div>


                         <div class="btn-toolbar justify-content-end">
                             <button type="button" class="btn btn-secondary">Reset</button>
                             <button type="submit" class="btn btn-primary">Create Task</button>
                         </div>
                     </form>
                 </div>



             </div>
         </div>
     </main>



     <?php $this->load->view('common/dashfooter'); ?>
     <!-- JAVASCRIPT -->
     <?php $this->load->view('common/dashfoot'); ?>
     <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
     <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
     <script>
         $(document).ready(function() { 
            // for datatable with set
             var widths = ['60px', '350px', '80px', '100px', '100px', '250px', '50px'];
             $('#projectTaskTableListView').DataTable({
                 "paging": true,
                 "searching": true,
                 "ordering": true,
                 "info": true,
                 initComplete: function() {
                     $('#projectTaskTableListView thead th').each(function(index) {
                         $(this).css('width', widths[index]);
                     });
                 }
             });
            //  for select dropdown plugin
             $('#projectSelect').multiselect({
                 includeSelectAllOption: true,
                 enableFiltering: true,
                 buttonWidth: '100%',
                 maxHeight: 300,
                 nonSelectedText: 'Select Project Name'
             });

            //  Add Task and sub task button
             $('#addBtnTask').on('click', function() {
                 $('#addTaskForm').fadeIn();
                 $('#projectTaskListGrid').fadeOut();
             });
 
             $('#projectSelect').on('change', function() {
                 if ($(this).val() && $(this).val().length > 0) {
                     $('#projectTaskListGrid').fadeIn();
                     $('#addTaskForm').fadeOut();
                 } else {
                     $('#projectTaskListGrid').fadeOut();
                 }
             });
            //  form checkbox slection show/hide
             $('#isSubTask').change(function() {
                 if ($(this).is(':checked')) {
                     $('#subTaskDetails').show();
                 } else {
                     $('#subTaskDetails').hide();
                 }
             });
             $('#isDependency').change(function() {
                 if ($(this).is(':checked')) {
                     $('#dependencyTaskDetails').show();
                 } else {
                     $('#dependencyTaskDetails').hide();
                 }
             });
         });
     </script>
 </body>

 </html>