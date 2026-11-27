 <!doctype html>
 <html lang="en">

 <head>
   <meta charset="utf-8" />
   <title>Project Instruction | Ujjain Simhasth 2028</title>
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <?php $this->load->view('common/dashhead'); ?>
   <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
   <!-- DataTables CSS -->
   <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
   <style>
     .instruction-wrapper {
       display: flex;
       height: 87vh;
       overflow: hidden;
       position: relative;
     }

     /* ── Panel 1: Projects ── */
     .instruction-wrapper .panel-projects {
       width: 220px;
       min-width: 220px;
       background: #fff;
       border-right: 1px solid #e2e5ea;
       display: flex;
       flex-direction: column;
       overflow: hidden;
       height: 87vh;
       scroll-behavior: smooth;
       scrollbar-width: thin;
       scrollbar-color: #94a3b8 #e2e8f0;
       overflow-y: hidden;
       transition: all 0.3s ease;
     }

     /* .instruction-wrapper .panel-projects .panel-header { padding: 14px 16px 10px; border-bottom: 1px solid #e2e5ea; } */
     .instruction-wrapper .panel-projects .panel-header {
       padding: 9px 16px 8px;
       border-bottom: 1px solid #e2e5ea;
       display: flex;
       justify-content: space-between;
       align-items: center;
     }

     .instruction-wrapper .panel-projects .panel-header h6 {
       font-size: 12px;
       font-weight: 600;
       color: #6b7280;
       text-transform: uppercase;
       letter-spacing: .5px;
       margin: 0;
     }

     .instruction-wrapper .project-list {
       overflow-y: auto;
       flex: 1;
     }

     .instruction-wrapper .project-item {
       padding: 10px 16px;
       cursor: pointer;
       border-left: 3px solid transparent;
       transition: all .15s;
       border-bottom: 1px solid #e7e7e7;
     }

     .instruction-wrapper .project-item:hover {
       background: #f9fafb;
     }

     .instruction-wrapper .project-item.active {
       background: #eff6ff;
       border-left-color: #2563eb;
     }

     .instruction-wrapper .project-item .proj-name {
       font-size: 13px;
       font-weight: 500;
       color: #111827;
       line-height: 1.3;
     }

     .instruction-wrapper .project-item.active .proj-name {
       color: #2563eb;
     }

     .instruction-wrapper .project-item .proj-id {
       font-size: 11px;
       color: #9ca3af;
       margin-top: 2px;
     }

     .instruction-wrapper .panel-footer {
       padding: 10px 16px;
       border-top: 1px solid #e2e5ea;
       font-size: 11px;
       color: #9ca3af;
     }

     .instruction-wrapper .pagination-row {
       display: flex;
       align-items: center;
       gap: 4px;
       margin-top: 8px;
     }

     .instruction-wrapper .pg-btn {
       width: 24px;
       height: 24px;
       border: 1px solid #e2e5ea;
       border-radius: 4px;
       background: #fff;
       font-size: 11px;
       color: #374151;
       cursor: pointer;
       display: flex;
       align-items: center;
       justify-content: center;
     }

     .instruction-wrapper .pg-btn.active {
       background: #2563eb;
       color: #fff;
       border-color: #2563eb;
     }

     .instruction-wrapper .pg-btn:hover:not(.active) {
       background: #f3f4f6;
     }


     .instruction-wrapper .panel-instructions {
    width: 380px;
    min-width: 0;
    background: #fff;
    border-right: 1px solid #e2e5ea;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    height: 87vh;
    flex: 1;
   }

     .instruction-wrapper .panel-instructions .panel-header {
       padding: 10px 16px 5px;
       border-bottom: 1px solid #e2e5ea;
       display: flex;
       align-items: center;
       justify-content: space-between;
     }

     .instruction-wrapper .panel-instructions .panel-header h6 {
       font-size: 12px;
       font-weight: 600;
       color: #6b7280;
       text-transform: uppercase;
       letter-spacing: .5px;
       margin: 0;
     }

     .instruction-wrapper .instruction-list {
       overflow-y: auto;
       flex: 1;
     }

     .instruction-wrapper .instr-item {
       padding: 12px 16px;
       cursor: pointer;
       border-left: 3px solid transparent;
       border-bottom: 1px solid #f3f4f6;
       transition: all .15s;
     }

     .instruction-wrapper .instr-item:hover {
       background: #f9fafb;
     }

     .instruction-wrapper .instr-item.active {
       background: #eff6ff;
       border-left-color: #2563eb;
     }

     .instruction-wrapper .instr-title {
       font-size: 13px;
       font-weight: 500;
       color: #111827;
       margin-bottom: 3px;
       line-height: 1.3;
     }

     .instruction-wrapper .instr-item.active .instr-title {
       color: #2563eb;
     }

     .instruction-wrapper .instr-desc {
       font-size: 11px;
       color: #9ca3af;
       white-space: nowrap;
       overflow: hidden;
       text-overflow: ellipsis;
       margin-bottom: 6px;
     }

     .instr-meta {
       display: flex;
       align-items: center;
       gap: 6px;
       font-size: 10px;
       color: #9ca3af;
       flex-wrap: wrap;
     }

     .instruction-wrapper .instruction-wrapper .priority-dot {
       width: 7px;
       height: 7px;
       border-radius: 50%;
       display: inline-block;
       flex-shrink: 0;
     }

     .instruction-wrapper .dot-high {
       background: #ef4444;
     }

     .instruction-wrapper .dot-medium {
       background: #f59e0b;
     }

     .instruction-wrapper .dot-low {
       background: #22c55e;
     }

     .instruction-wrapper .badge-priority {
       font-size: 10px;
       padding: 1px 6px;
       border-radius: 10px;
       font-weight: 500;
     }

     .instruction-wrapper .badge-high {
       background: #fef2f2;
       color: #dc2626;
     }

     .instruction-wrapper .badge-medium {
       background: #fffbeb;
       color: #d97706;
     }

     .instruction-wrapper .badge-low {
       background: #f0fdf4;
       color: #16a34a;
     }

     .instruction-wrapper .add-btn {
       /* margin: 12px; */
       background: #043cb5;
       color: #fff;
       border: none;
       border-radius: 6px;
       padding: 4px 5px;
       font-size: 10px;
       font-weight: 500;
       cursor: pointer;
       display: flex;
       align-items: center;
       justify-content: center;
       gap: 6px;
       transition: background .15s;
     }

     .instruction-wrapper .add-btn:hover {
       background: #1d4ed8;
     }

     .instruction-wrapper .panel-discussion {
       flex: 1;
       background: #f8fafc;
       display: flex;
       flex-direction: column;
       overflow: hidden;
       min-width: 650px;
       height: 87vh;
       position: relative;
       z-index: 99;
     }

     .instruction-wrapper .disc-header {
       padding: 10px 20px 10px;
       background: #fff;
       border-bottom: 1px solid #e2e5ea;
       display: flex;
       align-items: center;
       justify-content: space-between;
     }

     .instruction-wrapper .disc-header h6 {
       font-size: 13px;
       font-weight: 600;
       color: #111827;
       margin: 0;
     }

     .instruction-wrapper .instr-id-badge {
       font-size: 11px;
       color: #6b7280;
       margin-right: 8px;
     }

     .instruction-wrapper .status-badge {
       font-size: 11px;
       padding: 3px 10px;
       border-radius: 20px;
       font-weight: 500;
       background: #dcfce7;
       color: #16a34a;
     }

     .instruction-wrapper .chat-body {
       flex: 1;
       overflow-y: auto;
       padding: 16px 20px;
       display: flex;
       flex-direction: column;
       gap: 14px;
     }

     .instruction-wrapper .panel-discussion:before {
       content: '';
       position: absolute;
       width: 100%;
       height: 100%;
       top: 0;
       left: 0;
       background-image: url(new_assets/images/instruction_chat_bg.jpg);
       background-size: contain;
       background-position: center;
       background-repeat: repeat;
       opacity: 0.05;
       z-index: -9;
     }

     /* ── Messages ── */
     .instruction-wrapper .msg-row {
       display: flex;
       gap: 10px;
       align-items: flex-start;
     }

     .instruction-wrapper .msg-row.right {
       flex-direction: row-reverse;
     }

     .instruction-wrapper .avatar {
       width: 36px;
       height: 36px;
       border-radius: 50%;
       display: flex;
       align-items: center;
       justify-content: center;
       font-size: 11px;
       font-weight: 600;
       flex-shrink: 0;
     }

     .instruction-wrapper .av-pmc {
       background: #dbeafe;
       color: #1d4ed8;
     }

     .instruction-wrapper .av-contractor {
       background: #dcfce7;
       color: #15803d;
     }

     .instruction-wrapper .av-ae {
       background: #ede9fe;
       color: #7c3aed;
     }

     .instruction-wrapper .av-dc {
       background: #fce7f3;
       color: #be185d;
     }

     .instruction-wrapper .msg-content {
       max-width: 75%;
       min-width: 0;
     }

     .instruction-wrapper .msg-sender {
       font-size: 11px;
       color: #6b7280;
       margin-bottom: 4px;
     }

     .instruction-wrapper .msg-sender strong {
       color: #374151;
       font-weight: 600;
     }

     .instruction-wrapper .msg-bubble {
       padding: 10px 14px;
       border-radius: 12px;
       font-size: 13px;
       line-height: 1.55;
       color: #1f2937;
     }

     .instruction-wrapper .bubble-left {
       background: #fff;
       border: 1px solid #e5e7eb;
       border-radius: 4px 12px 12px 12px;
     }

     .instruction-wrapper .bubble-right {
       background: #0e3ca2;
       color: #fff;
       border-radius: 12px 4px 12px 12px;
     }

     .instruction-wrapper .bubble-right .msg-time {
       color: rgba(255, 255, 255, .7);
     }

     .instruction-wrapper .msg-time {
       font-size: 10px;
       color: #9ca3af;
       margin-top: 4px;
       display: block;
     }

     .instruction-wrapper .msg-row.right .msg-time {
       text-align: right;
     }

     .instruction-wrapper .attachment {
       display: flex;
       align-items: center;
       gap: 8px;
       margin-top: 8px;
       padding: 7px 10px;
       background: #f8fafc;
       border: 1px solid #e5e7eb;
       border-radius: 6px;
       cursor: pointer;
       transition: background .15s;
     }

     .instruction-wrapper .attachment:hover {
       background: #f1f5f9;
     }

     .instruction-wrapper .attachment .att-icon {
       color: #2563eb;
       font-size: 16px;
     }

     .instruction-wrapper .attachment .att-name {
       font-size: 11px;
       color: #374151;
       font-weight: 500;
     }

     .instruction-wrapper .att-label {
       font-size: 10px;
       color: #9ca3af;
       margin-bottom: 4px;
       margin-top: 8px;
     }

     .instruction-wrapper .read-ticks {
       font-size: 10px;
       color: #93c5fd;
       margin-top: 4px;
       text-align: right;
     }

     /* ── Input area ── */
     .instruction-wrapper .chat-input-area {
       background: #fff;
       border-top: 1px solid #e2e5ea;
       padding: 12px 20px;
     }

     .instruction-wrapper .chat-note {
       font-size: 11px;
       color: #9ca3af;
       margin-top: 6px;
     }

     .instruction-wrapper .input-row {
       display: flex;
       align-items: center;
     }

     .instruction-wrapper .chat-input {
       flex: 1;
       border: 1px solid #e2e5ea;
       border-radius: 8px;
       padding: 9px 14px;
       font-size: 13px;
       color: #111827;
       background: #f9fafb;
       outline: none;
       transition: border .15s;
     }

     .instruction-wrapper .chat-input:focus {
       border-color: #2563eb;
       background: #fff;
     }

     .instruction-wrapper .input-icon-btn {
       border: none;
       background: none;
       color: #9ca3af;
       font-size: 18px;
       cursor: pointer;
       padding: 4px;
       border-radius: 4px;
       transition: color .15s;
     }

     .instruction-wrapper .input-icon-btn:hover {
       color: #6b7280;
     }

     .instruction-wrapper .send-btn {
       background: #043cb5;
       color: #fff;
       border: none;
       border-radius: 8px;
       padding: 10px;
       border-radius: 50%;
       font-size: 17px;
       font-weight: 500;
       cursor: pointer;
       transition: background .15s;
       width: 35px;
       height: 34px;
       display: flex;
       justify-content: center;
       align-items: center;
       margin-top: 3px;

     }

     .instruction-wrapper .send-btn i {
       transform: rotate(45deg);
       margin-right: 2px;
     }

     .instruction-wrapper .send-btn:hover {
       background: #1d4ed8;
     }


     .instruction-wrapper .panel-projects,
     .instruction-wrapper .panel-instructions,
     .instruction-wrapper .panel-projects *,
     .instruction-wrapper .panel-instructions * {
       scrollbar-width: thin;
       scrollbar-color: #94a3b8 #F5F5F5;
     }

     /* Horizontal + vertical scrollbar styling */
     .instruction-wrapper .panel-projects::-webkit-scrollbar,
     .instruction-wrapper .panel-instructions::-webkit-scrollbar,
     .instruction-wrapper .panel-projects *::-webkit-scrollbar,
     .instruction-wrapper .panel-instructions *::-webkit-scrollbar {
       width: 8px;
       /* vertical */
       height: 8px;
       /* horizontal */
       background-color: #F5F5F5;
     }

     /* Track */
     .instruction-wrapper .panel-projects::-webkit-scrollbar-track,
     .instruction-wrapper .panel-instructions::-webkit-scrollbar-track,
     .instruction-wrapper .panel-projects *::-webkit-scrollbar-track,
     .instruction-wrapper .panel-instructions *::-webkit-scrollbar-track {
       background: #F5F5F5;
       border-radius: 10px;
       box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.15);
     }

     /* Thumb */
     .instruction-wrapper .panel-projects::-webkit-scrollbar-thumb,
     .instruction-wrapper .panel-instructions::-webkit-scrollbar-thumb,
     .instruction-wrapper .panel-projects *::-webkit-scrollbar-thumb,
     .instruction-wrapper .panel-instructions *::-webkit-scrollbar-thumb {
       background: #94a3b8;
       border-radius: 10px;
       border: 2px solid #F5F5F5;
     }

     /* Hover */
     .instruction-wrapper .panel-projects::-webkit-scrollbar-thumb:hover,
     .instruction-wrapper .panel-instructions::-webkit-scrollbar-thumb:hover,
     .instruction-wrapper .panel-projects *::-webkit-scrollbar-thumb:hover,
     .instruction-wrapper .panel-instructions *::-webkit-scrollbar-thumb:hover {
       background: #64748b;
     }

     .simastha-modal .modal-dialog {
       max-width: 40%;
     }

     .simastha-modal .modal-full-width {
       max-width: 90%!important;
     }

     .input-icon-btn {
       font-size: 22px;
     }


     .project-filter-wrap {
       background: #dbe8ff;
       border-radius: 5px;
       padding: 15px 10px;
       position: relative;
       width: 98%;
       margin: auto;
       display: none;
     }

     .filter-close-btn {
       position: absolute;
       top: 0px;
       right: 0px;
       width: 34px;
       height: 34px;
       border: none;
       background: #ff1d1d;
       color: #fff;
       font-size: 21px;
       font-weight: 500;
       border-radius: 5px;
       line-height: 1;
       cursor: pointer;
       box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
       z-index: 10;
     }

     .filter-label {
       display: block;
       font-size: 14px;
       font-weight: 600;
       color: #243b63;
       margin-bottom: 8px;
     }

     /* multiselect wrapper */
     .multiselect-native-select {
       width: 100%;
     }

     .multiselect-native-select .btn-group {
       width: 100%;
       display: block;
     }

     /* multiselect button */
     /* .multiselect {
    border: 1px solid #d7dde6 !important;
    border-radius: 8px !important;
    text-align: left !important;
    padding: 10px 40px 10px 14px !important;
    font-size: 15px !important;
    color: #2c3e50 !important;
    box-shadow: none !important;
    position: relative;
} */

     .multiselect .caret {
       position: absolute;
       right: 14px;
       top: 50%;
       transform: translateY(-50%);
     }

     /* dropdown */
     .multiselect-container.dropdown-menu {
       width: 100%;
       max-height: 320px;
       overflow-y: auto;
       border-radius: 10px;
       border: 1px solid #dce3eb;
       box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
       padding: 0px 0px 8px 0px;
       margin-top: 6px;
     }

     /* filter search box */

     .multiselect-container .multiselect-filter input {
       width: 100%;
       border: 1px solid #d7dde6;
       border-radius: 6px;
       padding: 7px 10px;
       font-size: 14px;
       outline: none;
     }

     /* items */
     .multiselect-container>li>a,
     .multiselect-container>li>label {
       padding: 8px 14px;
       font-size: 14px;
       color: #2c3e50;
       margin-bottom: 0;
       display: block;
     }

     .multiselect-container>li>a:hover,
     .multiselect-container>li>label:hover {
       background: #f4f8ff;
     }

     .multiselect-container input[type="checkbox"] {
       margin-right: 8px;
     }

     /* buttons */
     .filter-btn-search {
       border: none;
       border-radius: 6px;
       background: #1543b7;
       color: #fff;
       font-size: 12px;
       font-weight: 600;
     }

     .filter-btn-search:hover {
       background: #12389b;
       color: #fff;
     }

     .filter-btn-reset {
       border: none;
       border-radius: 6px;
       background: #8187a0;
       color: #fff;
       font-size: 12px;
       font-weight: 600;
     }

     .filter-btn-reset:hover {
       background: #6e738d;
       color: #fff;
     }

     .project-filter-wrap.active {
       display: block;
     }

     .show-panel-btn {
       display: none;
       position: absolute;
       left: -2px;
       top: 4px;
       z-index: 99;
       cursor: pointer;
       font-size: 16px;
       background: #fff;
       border-radius: 4px;
       padding: 4px;
       box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
     }

     .panel-projects.collapsed {
       width: 0;
       min-width: 0;
       overflow: hidden;
       padding: 0;
       margin: 0;
       border: 0;
     }
   </style>
 </head>

 <body class="mom-page">
   <?php $this->load->view('common/dashheader'); ?>
   <main>
     <div class="page-header-view py-2 mb-3">
       <div class="container-fluid">
         <div class="page-top-title page-header m-0">
           <h2>Project Instruction</h2>
           <div class="btn-toolbar">
             <button type="button" class="btn btn-primary" id="filter-btnn"><i class="fas fa-filter"></i> <span class="btn-text">Filter</span></button>

           </div>
         </div>
       </div>
     </div>

     <!-- Instruction Report Modal -->
     <div class="modal fade simastha-modal" id="instructionReportModal" tabindex="-1" role="dialog" aria-hidden="true">
       <div class="modal-dialog modal-lg modal-full-width">
         <div class="modal-content">
           <div class="modal-header">
             <h5 class="modal-title">Instruction Progress Report</h5>
             <button type="button" class="close" data-dismiss="modal">
               <span>&times;</span>
             </button>
           </div>
           <div class="modal-body" id="reportModalBody" style="max-height: 70vh; overflow-y: auto;">
             <!-- Content will be populated dynamically -->
           </div>
           <div class="modal-footer">
             <button type="button" class="btn btn-primary" id="downloadReportBtn"><i class="fa fa-download"></i> Download Report</button>
             <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
           </div>
         </div>
       </div>
     </div>
     <!-- filter -->

     <div class="project-filter-wrap position-relative">
       <!-- Close Button -->
       <button type="button" class="filter-close-btn">&times;</button>

       <div class="row g-3">

         <!-- Project -->
         <div class="col-lg-3 col-md-6 mb-2">
           <label class="filter-label">Project</label>
           <select id="project_id" multiple="multiple">
           </select>
         </div>

         <!-- District -->
         <div class="col-lg-3 col-md-6 mb-2">
           <label class="filter-label">District</label>
           <select id="district_id" multiple="multiple">
           </select>
         </div>

         <!-- Agency -->
         <div class="col-lg-3 col-md-6 mb-2">
           <label class="filter-label">Agency</label>
           <select id="agency_id" multiple="multiple">
           </select>
         </div>

         <!-- Department -->
         <div class="col-lg-3 col-md-6 mb-2">
           <label class="filter-label">Department</label>
           <select id="department_id" multiple="multiple">
           </select>
         </div>


         <!-- Buttons -->
         <div class="col-12 mt-1">
           <button class="btn filter-btn-search mr-2">Search</button>
           <button class="btn filter-btn-reset">Reset</button>
         </div>
       </div>
     </div>

     <!-- end filter -->

     <div class="container-fluid position-relative px-4">

       <div class="search-project-wrapper my-3">
         <div class="icon-field-search">
           <input type="text"
             id="projectSearch"
             class="form-control"
             placeholder="Search project...">
           <i class="fa fa-search"></i>
         </div>
       </div>

       <div class="show-panel-btn">
         <i class="bi bi-caret-right-square-fill"></i>
       </div>

       <div class="main-body-content instruction-wrapper">
         <div class="row">

           <div class="panel-projects">

             <div class="panel-header">
               <h6>Projects</h6>
               <div class="side-btn">
                 <i class="bi bi-caret-left-square-fill"></i>
               </div>
             </div>

             <div class="project-list" id="projectList">

               <?php if (!empty($projectList)) : ?>
                 <?php foreach ($projectList as $project) : ?>

                   <div class="project-item"
                     data-project-id="<?= $project->project_id; ?>">

                     <div class="proj-name">
                       <?= htmlspecialchars($project->project_title); ?>
                       (<?= htmlspecialchars($project->project_code); ?>)
                     </div>

                   </div>
                 <?php endforeach; ?>
               <?php else : ?>
                 <div class="text-center p-3">
                   No Projects Available
                 </div>
               <?php endif; ?>

             </div>

           </div>

           <div class="panel-instructions">
             <div class="panel-header">
               <h6>Instructions</h6>
               <div class="d-flex align-items-center">
                 <?php if ($add_instruction == 1) { ?>
                   <button class="add-btn mr-2" data-toggle="modal" data-target="#createinstruction">
                     <i class="ti ti-plus" style="font-size:15px"></i> Add New Instruction
                   </button>
                 <?php } ?>
                 <button type="button" class="btn btn-sm btn-outline-success" id="downloadAllProjInstructionsBtn" style="border-radius: 6px; padding: 4px 10px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; border-color: #28a745; color: #28a745; background: transparent;">
                   <i class="fa fa-download"></i> Download All
                 </button>
               </div>
             </div>

             <div class="instruction-list" id="instrList">
               <div class="text-center p-3 text-muted">
                 Select a project to view instructions
               </div>
             </div>

           </div>


         </div>


         <div class="panel-discussion d-none" id="discussionContainer">
           <div class="disc-header">
             <h6></h6>
             <div class="d-flex align-items-center">
               <span class="instr-id-badge" id="activeInstrId"></span>
               <span class="status-badge"
                 id="instructionStatusBtn"
                 style="cursor:pointer;">
               </span>
               <span class="instr-id-badge" id="instructionReportBtn"></span>
             </div>
           </div>


           <div class="chat-body" id="chatBody">

           </div><!-- /chat-body -->

           <div class="chat-input-area" id="chatInputArea">
             <!-- Selected Files Preview Container -->
             <div class="selected-files-preview d-none mb-2" id="selectedFilesPreview" style="display: flex; flex-wrap: wrap; gap: 8px; padding: 6px 10px; background: #f8fafc; border-radius: 6px; border: 1px solid #e2e5ea;"></div>

             <div class="input-row">
               <input type="hidden" id="discussion_instruction_id">
               <input type="file"
                 id="discussionFiles"
                 multiple
                 style="display:none;">
               <input type="text"
                 class="chat-input"
                 id="chatInput"
                 placeholder="Type your comment...">
               <button class="input-icon-btn" id="attachBtn">
                 <i class="bi bi-paperclip"></i>
               </button>
               <button class="send-btn" id="sendBtn">
                 <i class="bi bi-send"></i>
               </button>

             </div>
           </div>

         </div><!-- /panel-discussion -->

         <div class="panel-discussion d-flex flex-column align-items-center justify-content-center text-center p-5 text-muted" id="discussionPlaceholder" style="height: 87vh;">
           <i class="bi bi-chat-left-dots text-secondary mb-3" style="font-size: 50px;"></i>
           <h4>Select an instruction to view discussion</h4>
         </div>
       </div><!-- /panel-discussion -->


     </div>
     </div>
     </div>
   </main>






   <!-- Modal -->
   <div class="modal fade simastha-modal" id="createinstruction" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
     <input type="hidden" id="instruction_project_id" name="project_id">
     <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title">
             Project : <span id="projectTitle"></span>
           </h5>
           <button type="button" class="close" data-dismiss="modal" aria-label="Close">x</button>
         </div>
         <div class="modal-body">
           <form id="instructionForm">

             <!-- Instruction -->
             <div class="form-group mb-3">
               <label><strong>Instruction</strong></label>
               <textarea
                 class="form-control"
                 id="instructionText"
                 name="instruction"
                 rows="4"
                 placeholder="Enter instruction here..."
                 required></textarea>
             </div>

             <!-- Remarks -->
             <div class="form-group mb-3">
               <label>
                 <strong>Remarks</strong>
               </label>

               <div id="remarksContainer">

                 <div class="remark-row d-flex mb-2">
                   <input type="text"
                     class="form-control remark-input"
                     name="remarks[]"
                     placeholder="Enter remark">
                   <button type="button"
                     class="btn btn-sm btn-success ml-2"
                     id="addRemark">
                     <i class="fa fa-plus"></i>
                   </button>

                   <button type="button"
                     class="btn btn-danger ml-2 removeRemark">
                     <i class="fa fa-trash"></i>
                   </button>
                 </div>

               </div>
             </div>

             <!-- Target Date -->
             <div class="form-group mb-3">
               <label><strong>Target Date</strong></label>
               <input type="date"
                 class="form-control"
                 id="targetDate"
                 name="target_date">
             </div>

             <!-- Multiple File Upload -->
             <div class="form-group mb-3">
               <label><strong>Upload Files</strong></label>
               <input type="file"
                 id="instructionFiles"
                 class="form-control"
                 name="instruction_files[]"
                 multiple>

               <small class="text-muted">
                 Multiple files allowed
               </small>
             </div>

             <!-- Created By -->
             <!-- <div class="form-group mb-3">
               <label><strong>Created By</strong></label>
               <input type="text"
                 class="form-control"
                 id="createdByInput"
                 name="created_by_input"
                 placeholder="Enter creator name">
             </div> -->
             <!--meeting date-->
             <div class="form-group mb-3">
               <label><strong>Meeting Date</strong></label>
               <input type="date"
                 class="form-control"
                 id="meetingDate"
                 name="meetingDate">
             </div>

             <!----assign user----->
             <div class="form-group mb-3">
               <label><strong>Assign User</strong></label>

               <select class="form-control"
                 id="assignedUsers"
                 name="assignedUsers[]"
                 multiple>

                 <?php
                  $users = $this->db
                    ->select('user_id,user_full_name,user_designation')
                    ->where('user_status', 1)
                    //->where('user_delete_status','yes')
                    ->order_by('user_full_name')
                    ->get('tbl_user')
                    ->result();

                  foreach ($users as $user) {
                  ?>

                   <option value="<?= $user->user_id ?>">
                     <?= $user->user_full_name ?>
                     (<?= $user->user_designation ?>)
                   </option>

                 <?php } ?>

               </select>
             </div>

             <?php if ($can_complete_instruction == 1) { ?>
               <div class="form-check mb-3">
                 <input class="form-check-input" type="checkbox" id="markCompletedCreate" style="transform: scale(1.3); margin-top: 4px; margin-left: 0;">
                 <label class="form-check-label ml-4 font-weight-bold" for="markCompletedCreate">
                   Mark as Completed
                 </label>
               </div>
               <div class="form-group mb-3" id="completedRemarkCreateContainer" style="display: none;">
                 <label class="font-weight-bold text-danger">Completion Remark <span class="text-danger">*</span></label>
                 <textarea class="form-control" id="completedRemarkCreate" name="completed_remark" rows="2" placeholder="Enter completion remark..."></textarea>
               </div>
             <?php } ?>

           </form>
         </div>

         <div class="modal-footer">
           <button type="button"
             class="btn btn-secondary"
             data-dismiss="modal">
             Close
           </button>

           <button type="button"
             class="btn btn-primary"
             id="saveInstruction">
             Save Instruction
           </button>
         </div>

       </div>
     </div>
   </div>



   <div class="modal fade simastha-modal" id="editInstructionModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
     <input type="hidden" id="edit_instruction_id">
     <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title">
             Edit Instruction
           </h5>
           <button type="button" class="close" data-dismiss="modal" aria-label="Close">x</button>
         </div>
         <div class="modal-body">
           <form id="editInstructionForm">

             <!-- Instruction -->

             <div class="form-group mb-3">
               <label><strong>Instruction</strong></label>

               <textarea
                 class="form-control"
                 id="editInstructionText"
                 rows="4"></textarea>
             </div>

             <!-- Remarks -->

             <div class="form-group mb-3">

               <label>
                 <strong>Remarks</strong>

                 <button type="button"
                   class="btn btn-success btn-sm ml-2"
                   id="addEditRemark">

                   <i class="fa fa-plus"></i>

                 </button>
               </label>

               <div id="editRemarksContainer">

               </div>

             </div>

             <!-- Target Date -->

             <div class="form-group mb-3">

               <label>
                 <strong>Target Date</strong>
               </label>

               <input type="date"
                 class="form-control"
                 id="editTargetDate">

             </div>

             <!-- Created By -->

             <!-- <div class="form-group mb-3">

               <label>
                 <strong>Created By</strong>
               </label>

               <input type="text"
                 class="form-control"
                 id="editCreatedBy">

             </div> -->

             <!----meeting date----->
             <div class="form-group mb-3">

               <label>
                 <strong>Meeting Date</strong>
               </label>

               <input type="date"
                 class="form-control"
                 id="editmeetingDate"
                 name="meetingDate">

             </div>


             <!-- Existing Files -->

             <div class="form-group mb-3">

               <label>
                 <strong>Uploaded Files</strong>
               </label>

               <div id="existingFilesContainer">

               </div>

             </div>

             <!-- Upload New Files -->

             <div class="form-group mb-3">

               <label>
                 <strong>Add More Files</strong>
               </label>

               <input type="file"
                 id="editInstructionFiles"
                 class="form-control"
                 multiple>

             </div>

             <div class="form-group mb-3">
               <label><strong>Assign Users</strong></label>

               <select id="editAssignedUsers"
                 name="assignedUsers[]"
                 class="form-control"
                 multiple>

                 <?php foreach ($users as $user) { ?>
                   <option value="<?= $user->user_id ?>">
                     <?= $user->user_full_name ?>
                     (<?= $user->user_designation ?>)
                   </option>
                 <?php } ?>

               </select>
             </div>
             <?php if ($can_complete_instruction == 1) { ?>
               <div class="form-check mb-3">
                 <input class="form-check-input" type="checkbox" id="markCompletedEdit" style="transform: scale(1.3); margin-top: 4px; margin-left: 0;">
                 <label class="form-check-label ml-4 font-weight-bold" for="markCompletedEdit">
                   Mark as Completed
                 </label>
               </div>
               <div class="form-group mb-3" id="completedRemarkEditContainer" style="display: none;">
                 <label class="font-weight-bold text-danger">Completion Remark <span class="text-danger">*</span></label>
                 <textarea class="form-control" id="completedRemarkEdit" name="completed_remark" rows="2" placeholder="Enter completion remark..."></textarea>
               </div>
             <?php } ?>

           </form>

         </div>

         <div class="modal-footer">

           <button
             type="button"
             class="btn btn-secondary"
             data-dismiss="modal">

             Close

           </button>

           <button type="button" class="btn btn-primary" id="updateInstruction">
             Update Instruction
           </button>

         </div>

       </div>
     </div>

   </div>


   <!-- Update Status Modal -->
   <div class="modal fade simastha-modal" id="statusModal" tabindex="-1" role="dialog" aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered" role="document">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title">Update Instruction Status</h5>
           <button type="button" class="close" data-dismiss="modal" aria-label="Close">x</button>
         </div>
         <div class="modal-body">
           <form id="statusForm">
             <input type="hidden" id="status_instruction_id">

             <div class="form-check mb-3">
               <input class="form-check-input" type="checkbox" id="markCompletedCheck" style="transform: scale(1.3); margin-top: 4px; margin-left: 0;">
               <label class="form-check-label ml-4 font-weight-bold" for="markCompletedCheck">
                 Mark as Completed
               </label>
             </div>

             <div class="form-group" id="remarkGroup">
               <label><strong>Remark / Completion Notes</strong></label>
               <textarea class="form-control" id="statusRemarkInput" rows="3" placeholder="Enter completion remark here..." required></textarea>
             </div>
           </form>
         </div>
         <div class="modal-footer">
           <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
           <button type="button" class="btn btn-primary" id="saveStatusBtn">Save Changes</button>
         </div>
       </div>
     </div>
   </div>


   <div class="modal fade simastha-modal" id="filesModal" tabindex="-1" role="dialog">
     <input type="hidden" id="instruction_project_id" name="project_id">
     <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title">
             Instruction Files
           </h5>

           <button type="button" class="close" data-dismiss="modal">
             <span>&times;</span>
           </button>
         </div>

         <!-- BODY -->
         <div class="modal-body">


           <div id="fileListContainer"></div>
         </div>
       </div>
     </div>
   </div>
   </div>





   <div class="modal fade simastha-modal" id="completeInstructionModal" tabindex="-1" role="dialog">
     <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
       <div class="modal-content">

         <div class="modal-header">
           <h5 class="modal-title">
             Complete Instruction
           </h5>
           <button type="button" class="close" data-dismiss="modal">
             <span>&times;</span>
           </button>
         </div>

         <div class="modal-body">

           <input type="hidden"
             id="complete_instruction_id">

           <div class="form-group">

             <label>Status</label>

             <div class="custom-control custom-checkbox">

               <input type="checkbox"
                 class="custom-control-input"
                 id="markCompleted">

               <label class="custom-control-label"
                 for="markCompleted">

                 Mark as Completed

               </label>

             </div>

           </div>

           <div class="form-group mt-3">

             <label>Completion Remark</label>

             <textarea
               class="form-control"
               id="completedRemark"
               rows="4"></textarea>

           </div>

         </div>

         <div class="modal-footer">

           <button type="button"
             class="btn btn-primary"
             id="saveInstructionStatus">

             Save

           </button>

         </div>

       </div>
     </div>
   </div>

     
   

      <div class="modal fade simastha-modal" id="instructionReportModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-full-width">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Instruction Progress Report</h5>
              <button type="button" class="close" data-dismiss="modal">
                <span>&times;</span>
              </button>
            </div>
            <div class="modal-body" id="reportModalBody" style="max-height: 70vh; overflow-y: auto;">
              </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-primary" id="downloadReportBtn"><i class="fa fa-download"></i> Download Report</button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>


   <?php $this->load->view('common/dashfooter'); ?>
   <!-- JAVASCRIPT -->
   <?php $this->load->view('common/dashfoot'); ?>
   <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
   <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

   <script>
     $('#projectSearch').on('keyup', function() {

       let keyword = $(this).val().toLowerCase();

       $('#projectList .project-item').each(function() {

         let name = $(this).find('.proj-name').text().toLowerCase();

         $(this).toggle(name.includes(keyword));

       });

     });
   </script>

   <script>
     function getSelectedTitles(options) {
       var labels = [];
       options.each(function() {
         labels.push($(this).text());
       });
       return labels.join(', ');
     }

     function initMultiSelect(selector, singularText, pluralText, defaultText) {
       $(selector).multiselect({
         includeSelectAllOption: true,
         enableFiltering: true,
         enableCaseInsensitiveFiltering: true,
         buttonWidth: "100%",
         nonSelectedText: defaultText,
         numberDisplayed: 0,
         maxHeight: 250,

         // buttonText: function(options, select) {
         //     if (options.length === 0) {
         //         return defaultText;
         //     }
         //     if (options.length === 1) {
         //         return '1 ' + singularText + ' Selected';
         //     }
         //     return options.length + ' ' + pluralText + ' Selected';
         // },

         // buttonTitle: function(options, select) {
         //     return getSelectedTitles(options);
         // }
       });
     }

     $(document).ready(function() {
       // Initialize all multiselects
       initMultiSelect('#district_id', 'District', 'Districts', 'Select District');
       initMultiSelect('#department_id', 'Department', 'Departments', 'Select Department');
       initMultiSelect('#agency_id', 'Agency', 'Agencies', 'Select Agency');
       initMultiSelect('#project_id', 'Project', 'Projects', 'Select Project');

       // Reset button
       $('#resetFilters').on('click', function() {
         $('#district_id').multiselect('deselectAll', false).multiselect('updateButtonText');
         $('#department_id').multiselect('deselectAll', false).multiselect('updateButtonText');
         $('#agency_id').multiselect('deselectAll', false).multiselect('updateButtonText');
         $('#project_id').multiselect('deselectAll', false).multiselect('updateButtonText');
       });
     });
   </script>
   <script>
     $(document).on('click', '.side-btn', function() {
       $('.panel-projects').addClass('collapsed');
       $('.project-main-content').addClass('expanded');
       $('.show-panel-btn').fadeIn(200);
     });

     $(document).on('click', '.show-panel-btn', function() {
       $('.panel-projects').removeClass('collapsed');
       $('.project-main-content').removeClass('expanded');
       $('.show-panel-btn').fadeOut(200);
     });
   </script>



   <script>
     const CAN_COMPLETE_INSTRUCTION = <?= (int)$can_complete_instruction ?>;
     const CAN_EDIT_INSTRUCTION = <?= (int)$edit_instruction ?>;
     const CAN_DELETE_INSTRUCTION = <?= (int)$delete_instruction ?>;
   </script>

   <script>
     $('#assignedUsers').multiselect({
       includeSelectAllOption: true,
       enableFiltering: true,
       buttonWidth: '100%'
     });
     $('#editAssignedUsers').multiselect({
       includeSelectAllOption: true,
       enableFiltering: true,
       buttonWidth: '100%'
     });
     $(document).on('click', '#filter-btnn', function(e) {
       e.preventDefault();
       $('.project-filter-wrap').stop(true, true).slideToggle(300);
     });

     $(document).on('click', '.filter-close-btn', function(e) {
       e.preventDefault();
       $('.project-filter-wrap').stop(true, true).slideUp(300);
     });


     function getSelectedTitles(options) {
       var labels = [];
       options.each(function() {
         labels.push($(this).text());
       });
       return labels.join(', ');
     }

     function initMultiSelect(selector, singularText, pluralText, defaultText) {
       $(selector).multiselect({
         includeSelectAllOption: true,
         enableFiltering: true,
         enableCaseInsensitiveFiltering: true,
         buttonWidth: "100%",
         nonSelectedText: defaultText,
         numberDisplayed: 0,
         maxHeight: 250,

         // buttonText: function(options, select) {
         //     if (options.length === 0) {
         //         return defaultText;
         //     }
         //     if (options.length === 1) {
         //         return '1 ' + singularText + ' Selected';
         //     }
         //     return options.length + ' ' + pluralText + ' Selected';
         // },

         // buttonTitle: function(options, select) {
         //     return getSelectedTitles(options);
         // }
       });
     }

     $(document).ready(function() {
       // Initialize all multiselects
       initMultiSelect('#district_id', 'District', 'Districts', 'Select District');
       initMultiSelect('#department_id', 'Department', 'Departments', 'Select Department');
       initMultiSelect('#agency_id', 'Agency', 'Agencies', 'Select Agency');
       initMultiSelect('#project_id', 'Project', 'Projects', 'Select Project');

       runFilters();


       $(document).on('change', '#district_id', function() {
         runFilters('district');
       });
       $(document).on('change', '#department_id', function() {
         runFilters('department');
       });
       $(document).on('change', '#agency_id', function() {
         runFilters('agency');
       });
       $(document).on('change', '#project_id', function() {
         runFilters('project');
       });

       $(document).on('click', '.filter-btn-search', function(e) {
         e.preventDefault();
         runFilters(null, true, true);
       });


       $(document).on('click', '.filter-btn-reset', function(e) {
         e.preventDefault();
         $('#district_id, #department_id, #agency_id, #project_id').val([]);
         runFilters(null, true, false);
       });
     });

     let pendingFilterXHR = null;

     function runFilters(changedDropdown = null, updateSidebar = false, closePanel = false) {
       if (pendingFilterXHR) {
         pendingFilterXHR.abort();
       }

       let districts = $.makeArray($('#district_id').val()).map(String);
       let departments = $.makeArray($('#department_id').val()).map(String);
       let agencies = $.makeArray($('#agency_id').val()).map(String);
       let projects = $.makeArray($('#project_id').val()).map(String);

       pendingFilterXHR = $.ajax({
         url: "<?= base_url('ProjectInstruction/getFilteredOptions') ?>",
         type: "POST",
         dataType: "json",
         data: {
           districts: districts,
           departments: departments,
           agencies: agencies,
           projects: projects
         },
         success: function(res) {

           if (changedDropdown !== 'district') {
             rebuildSelect('#district_id', res.districts, districts, 'district_name');
           }
           if (changedDropdown !== 'department') {
             rebuildSelect('#department_id', res.departments, departments, 'agency_name');
           }
           if (changedDropdown !== 'agency') {
             rebuildSelect('#agency_id', res.agencies, agencies, 'agency_name');
           }
           if (changedDropdown !== 'project') {
             rebuildSelect('#project_id', res.projects, projects, 'project_title');
           }


           if (updateSidebar) {
             let sidebar = $('#projectList');
             sidebar.empty();
             if (res.sidebarProjects && res.sidebarProjects.length > 0) {
               let activeId = $('.project-item.active').data('project-id');
               $.each(res.sidebarProjects, function(i, p) {
                 let activeClass = (p.id == activeId) ? 'active' : '';
                 sidebar.append(`
                    <div class="project-item ${activeClass}" data-project-id="${p.id}">
                      <div class="proj-name">${p.project_title}</div>
                    </div>
                  `);
               });
             } else {
               sidebar.html('<div class="text-center p-3 text-muted">No Projects Available</div>');
             }
           }


           if (closePanel) {
             $('.project-filter-wrap').slideUp(300);
           }
         },
         complete: function() {
           pendingFilterXHR = null;
         }
       });
     }

     function rebuildSelect(selector, data, selectedValues, nameField) {
       let select = $(selector);
       select.empty();
       $.each(data, function(i, item) {
         let isSelected = selectedValues.includes(String(item.id)) ? 'selected' : '';
         select.append(`<option value="${item.id}" ${isSelected}>${item[nameField]}</option>`);
       });
       select.multiselect('rebuild');
     }
   </script>
   <!---project navigate----->
   <script>
     $(document).on('click', '.project-item', function() {

       $('.project-item').removeClass('active');
       $(this).addClass('active');

       let projectId = $(this).data('project-id');
       let projectTitle = $(this).find('.proj-name').text().trim();

       $('#instruction_project_id').val(projectId);
       $('#projectTitle').text(projectTitle);


       $('#discussionContainer').addClass('d-none');
       $('#discussionPlaceholder').removeClass('d-none').addClass('d-flex');

       selectedFilesList = [];
       if (typeof renderSelectedFilesPreview === 'function') {
         renderSelectedFilesPreview();
       }

       loadInstructions(projectId);
     });


     $('.add-btn').click(function() {

       let projectId = $('#instruction_project_id').val();

       if (projectId == '') {
         Swal.fire('Select Project First');
         return false;
       }
       if ($('#markCompletedCreate').length > 0) {
         $('#markCompletedCreate').prop('checked', false);
         $('#completedRemarkCreate').val('');
         $('#completedRemarkCreateContainer').hide();
       }
       $('#createinstruction').modal('show');
     });

     $('#addRemark').click(function() {

       let html = `
        <div class="remark-row d-flex mb-2">

            <input type="text"
                   class="form-control remark-input"
                   name="remarks[]">

            <button type="button"
                    class="btn btn-danger removeRemark ml-2">
                <i class="fa fa-trash"></i>
            </button>

        </div>
    `;

       $('#remarksContainer').append(html);

     });

     $(document).on('click', '.removeRemark', function() {
       $(this).closest('.remark-row').remove();
     });



     $(document).on('click', '.instr-item', function() {

       $('.instr-item').removeClass('active');
       $(this).addClass('active');

       $('#discussionPlaceholder').removeClass('d-flex').addClass('d-none');
       $('#discussionContainer').removeClass('d-none');

       selectedFilesList = [];
       if (typeof renderSelectedFilesPreview === 'function') {
         renderSelectedFilesPreview();
       }

       let instruction_id = $(this).data('instruction-id');

       $('#discussion_instruction_id').val(instruction_id);

       let userName = $(this).data('user-name');
       let designation = $(this).data('designation');

       loadDiscussion(instruction_id);

       $('.disc-header h6').html(
         userName + ' (' + designation + ')'
       );

       console.log('Selected Instruction:', instruction_id);
     });
   </script>


   <script>
     $('#saveInstruction').click(function() {

       var formData = new FormData();

       //formData.append('project_id', $('#project_id').val());
       formData.append('project_id', $('#instruction_project_id').val());
       formData.append('instruction', $('#instructionText').val());
       formData.append('target_date', $('#targetDate').val());
       //formData.append('created_by_input', $('#createdByInput').val());
       formData.append('meetingDate', $('#meetingDate').val());
       let assignedUsers = $('#assignedUsers').val();

       if (assignedUsers) {
         $.each(assignedUsers, function(i, userId) {
           formData.append('assignedUsers[]', userId);
         });
       }

       $('.remark-input').each(function() {
         formData.append('remarks[]', $(this).val());
       });

       let files = $('#instructionFiles')[0].files;

       for (let i = 0; i < files.length; i++) {
         formData.append('instruction_files[]', files[i]);
       }

       let isCompleted = $('#markCompletedCreate').is(':checked') ? 1 : 0;
       formData.append('mark_completed', isCompleted);

       if (isCompleted === 1) {
         let completedRemark = $('#completedRemarkCreate').val().trim();
         if (completedRemark === '') {
           Swal.fire('Warning', 'Please enter a completion remark.', 'warning');
           return;
         }
         formData.append('completed_remark', completedRemark);
       }

       $.ajax({
         url: "<?= base_url('ProjectInstruction/saveInstruction') ?>",
         type: "POST",
         data: formData,
         processData: false,
         contentType: false,
         dataType: "json",
         success: function(response) {

           if (response.status == 'success') {

             Swal.fire({
               icon: 'success',
               title: 'Success',
               text: response.message
             });
             console.log($('#assignedUsers').val());

             $('#instructionForm')[0].reset();
             $('#assignedUsers').multiselect('deselectAll', false);
             $('#assignedUsers').multiselect('refresh');


             $('#createinstruction').modal('hide');


             let projectId = $('#instruction_project_id').val();
             loadInstructions(projectId);
           }
         },
         error: function() {
           Swal.fire('Error', 'Something went wrong', 'error');
         }
       });

     });
   </script>

   <script>
     function loadInstructions(projectId, activeInstructionId = null) {
       $.ajax({
         url: "<?= base_url('ProjectInstruction/getProjectInstructions') ?>",
         type: "POST",
         dataType: "json",
         data: {
           project_id: projectId
         },
         success: function(response) {
           let html = '';

           if (response.data.length > 0) {
             $.each(response.data, function(index, row) {

               let statusClass = '';
               let statusText = '';

               if (row.instruction_status == 0) {
                 statusClass = 'badge-medium';
                 statusText = 'Pending';
               } else if (row.instruction_status == 1) {
                 statusClass = 'badge-high';
                 statusText = 'Delayed';
               } else if (row.instruction_status == 2) {
                 statusClass = 'badge-low';
                 statusText = 'Completed';
               }

               let editBtnHtml = '';
               let deleteBtnHtml = '';

               ///// edit instruction Button
               if (CAN_EDIT_INSTRUCTION == 1) {
                 if (row.instruction_status == 2) {
                   editBtnHtml = `<i class="bi bi-pencil-square text-muted ml-2" title="Completed - Edit Disabled" style="cursor:not-allowed;font-size:18px;opacity:0.5;"></i>`;
                 } else {
                   editBtnHtml = `<i class="bi bi-pencil-square text-success editBtn ml-2" data-id="${row.id}" title="Edit" style="cursor:pointer;font-size:18px;"></i>`;
                 }
               }

               ////// Delete instruction Button
               if (CAN_DELETE_INSTRUCTION == 1) {
                 if (row.instruction_status == 2) {
                   deleteBtnHtml = `
                            <i class="bi bi-trash text-muted ml-2" title="Completed - Delete Disabled" style="cursor:not-allowed;font-size:18px;opacity:0.5;"></i>`;

                 } else {
                   deleteBtnHtml = ` <i class="bi bi-trash text-danger deleteBtn ml-2" data-id="${row.id}" title="Delete" style="cursor:pointer;font-size:18px;"></i>`;
                 }
               }

               html += `
                <div class="instr-item"
                    data-instruction-id="${row.id}"
                    data-status="${row.instruction_status}"
                    data-user-name="${row.created_by_input ? row.created_by_input : (row.user_full_name ? row.user_full_name : 'Staff')}"
                    data-designation="${row.user_designation ? row.user_designation : 'Member'}">

                    <div class="instr-title">
                        ${row.instruction}
                    </div>

                    <div class="instr-desc">
                        ${row.first_remark ? row.first_remark : (row.all_remarks ? row.all_remarks : '')}
                    </div>

                    <div class="instr-meta">
                        <span>${row.created_by_input ? row.created_by_input : (row.user_full_name ? row.user_full_name : 'Staff')}</span>
                        <span>|</span>
                        <span>${row.instruction_date}</span>
                        <span>|</span>

                        <span class="badge-priority ${statusClass}">
                            ${statusText}
                        </span>
                    </div>

                    <div class="mt-2 text-right">

                    <i class="bi bi-paperclip text-primary fileBtn"
                        data-id="${row.id}"
                        title="View Files"
                        style="cursor:pointer;font-size:18px;"></i>

                      ${editBtnHtml}
                      ${deleteBtnHtml}
                        
                    </div>

                </div>`;



             });
           } else {
             html = `
                    <div class="text-center p-3">
                        No Instructions Found
                    </div>
                `;
           }

           $('#instrList').html(html);


           if (activeInstructionId) {
             $(`.instr-item[data-instruction-id="${activeInstructionId}"]`).trigger('click');
           }
         }
       });
     }
   </script>

   <script>
     var deletedFileIds = [];

     $(document).on('click', '.fileBtn', function(e) {
       e.stopPropagation();
       let instruction_id = $(this).data('id');

       $.ajax({
         url: "<?= base_url('ProjectInstruction/getInstructionFiles') ?>",
         type: "POST",
         data: {
           instruction_id: instruction_id
         },
         dataType: "json",
         success: function(res) {
           let html = '<div class="row g-3">';

           if (res.length > 0) {
             $.each(res, function(i, file) {
               let ext = file.file_name.split('.').pop().toLowerCase();
               let fileUrl = "<?= base_url('uploads/instructions/') ?>" + file.file_name;

               html += `
              <div class="col-md-3 col-sm-6 mb-3 d-flex align-items-stretch">
                <div class="card w-100 border text-center p-3 d-flex flex-column justify-content-between shadow-sm">
                  <div class="file-preview-area mb-2 flex-grow-1 d-flex align-items-center justify-content-center" style="min-height: 120px; background: #f8fafc; border-radius: 6px;">`;

               if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
                 html += `<img src="${fileUrl}" style="max-height: 110px; max-width: 100%; object-fit: contain; cursor: pointer;" class="img-fluid rounded viewEditFile" data-file="${file.file_name}" title="Click to View">`;
               } else if (ext == 'pdf') {
                 html += `<i class="bi bi-file-earmark-pdf text-danger viewEditFile" data-file="${file.file_name}" style="font-size: 55px; cursor: pointer;" title="Click to View"></i>`;
               } else if (['xls', 'xlsx'].includes(ext)) {
                 html += `<a href="${fileUrl}" target="_blank"><i class="bi bi-file-earmark-excel text-success" style="font-size: 55px;"></i></a>`;
               } else if (['doc', 'docx'].includes(ext)) {
                 html += `<a href="${fileUrl}" target="_blank"><i class="bi bi-file-earmark-word text-primary" style="font-size: 55px;"></i></a>`;
               } else {
                 html += `<a href="${fileUrl}" target="_blank"><i class="bi bi-file-earmark text-secondary" style="font-size: 55px;"></i></a>`;
               }

               html += `   </div>
                          <div class="text-truncate small text-muted font-weight-bold" style="max-width: 100%;" title="${file.file_name}">${file.file_name}</div>
                          <div class="mt-2 d-flex justify-content-center align-items-center" style="gap: 8px;">
                            <a href="${fileUrl}" target="_blank" class="btn btn-sm btn-outline-primary py-1 px-2" title="Download"><i class="fa fa-eye"></i></a>`;
               // if (['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'].includes(ext)) {
               //   html += `   <button type="button" class="btn btn-sm btn-outline-success py-1 px-2 viewEditFile" data-file="${file.file_name}" title="View"><i class="fa fa-eye"></i></button>`;
               // }

               html += `   </div>
                        </div>
                      </div>`;
             });
           } else {
             html += `<div class="col-12 text-center p-3 text-muted">No files uploaded.</div>`;
           }

           html += '</div>';

           $('#fileListContainer').html(html);
           $('#filesModal').modal('show');
         }
       });
     });

     $(document).on('click', '.editBtn', function(e) {
       e.stopPropagation();
       let instruction_id = $(this).data('id');
       deletedFileIds = [];

       $.ajax({
         url: "<?= base_url('ProjectInstruction/getInstructionDetails') ?>",
         type: "POST",
         data: {
           instruction_id: instruction_id
         },
         dataType: "json",
         success: function(res) {
           $('#edit_instruction_id').val(res.instruction.id);
           $('#editInstructionText').val(res.instruction.instruction);


           if (res.instruction.instruction_date) {
             $('#editTargetDate').val(res.instruction.instruction_date.split(' ')[0]);
           } else {
             $('#editTargetDate').val('');
           }

           if (res.instruction.meeting_date) {
             $('#editmeetingDate').val(res.instruction.meeting_date.split(' ')[0]);
           } else {
             $('#editmeetingDate').val('');
           }


           if (res.instruction.instruction_status == 2) {
             if ($('#markCompletedEdit').length > 0) {
               $('#markCompletedEdit').prop('checked', true);
               $('#completedRemarkEdit').val(res.completed_remark);
               $('#completedRemarkEditContainer').show();
             }
           } else {
             if ($('#markCompletedEdit').length > 0) {
               $('#markCompletedEdit').prop('checked', false);
               $('#completedRemarkEdit').val('');
               $('#completedRemarkEditContainer').hide();
             }
           }

           $('#editAssignedUsers option').prop('selected', false);

           if (res.assignedUsers.length > 0) {
             $.each(res.assignedUsers, function(index, userId) {
               $('#editAssignedUsers option[value="' + userId + '"]').prop('selected', true);
             });
           }
           $('#editAssignedUsers').multiselect('refresh');


           let remarksHtml = '';
           $.each(res.remarks, function(i, row) {
             remarksHtml += `
                 <div class="remark-row d-flex mb-2">
                     <input type="text"
                           class="form-control edit-remark"
                           value="${row.remark}"
                           data-id="${row.id}">
                     <button type="button"
                             class="btn btn-danger removeEditRemark ml-2">
                         <i class="fa fa-trash"></i>
                     </button>
                 </div>`;
           });
           $('#editRemarksContainer').html(remarksHtml);

           let fileHtml = '<div class="row g-2">';
           if (res.files.length > 0) {
             $.each(res.files, function(i, file) {
               let ext = file.file_name.split('.').pop().toLowerCase();
               let fileUrl = "<?= base_url('uploads/instructions/') ?>" + file.file_name;

               fileHtml += `
              <div class="col-md-4 col-sm-6 mb-2 existing-file-item" data-id="${file.id}">
                <div class="card p-2 border d-flex flex-column align-items-center justify-content-between text-center shadow-sm" style="min-height: 130px; background: #f8fafc; border-radius: 6px;">
                  <div class="file-preview-area mb-1 flex-grow-1 d-flex align-items-center justify-content-center" style="height: 60px; width: 100%;">`;

               if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
                 fileHtml += `<img src="${fileUrl}" style="max-height: 60px; max-width: 100%; object-fit: contain; cursor: pointer;" class="viewEditFile" data-file="${file.file_name}" title="Click to View">`;
               } else if (ext == 'pdf') {
                 fileHtml += `<i class="bi bi-file-earmark-pdf text-danger viewEditFile" data-file="${file.file_name}" style="font-size: 35px; cursor: pointer;" title="Click to View"></i>`;
               } else if (['xls', 'xlsx'].includes(ext)) {
                 fileHtml += `<a href="${fileUrl}" target="_blank"><i class="bi bi-file-earmark-excel text-success" style="font-size: 35px;"></i></a>`;
               } else if (['doc', 'docx'].includes(ext)) {
                 fileHtml += `<a href="${fileUrl}" target="_blank"><i class="bi bi-file-earmark-word text-primary" style="font-size: 35px;"></i></a>`;
               } else {
                 fileHtml += `<a href="${fileUrl}" target="_blank"><i class="bi bi-file-earmark text-secondary" style="font-size: 35px;"></i></a>`;
               }

               fileHtml += `
                  </div>
                  <div class="text-truncate small text-muted w-100 font-weight-bold" style="max-width: 100%;" title="${file.file_name}">${file.file_name}</div>
                  <div class="mt-2 w-100">
                    <button type="button" class="btn btn-xs btn-outline-danger btn-block py-1 remove-existing-file" data-id="${file.id}" title="Remove file"><i class="fa fa-trash"></i> Remove</button>
                  </div>
                </div>
              </div>`;
             });
           } else {
             fileHtml += `<div class="col-12 text-center p-2 text-muted">No files uploaded.</div>`;
           }
           fileHtml += '</div>';

           $('#existingFilesContainer').html(fileHtml);
           $('#editInstructionModal').modal('show');
         }
       });
     });

     $(document).on('click', '.remove-existing-file', function(e) {
       e.preventDefault();
       let fileId = $(this).data('id');
       deletedFileIds.push(fileId);
       $(this).closest('.existing-file-item').remove();
       if ($('#existingFilesContainer .existing-file-item').length === 0) {
         $('#existingFilesContainer').html(`<div class="col-12 text-center p-2 text-muted">No files uploaded.</div>`);
       }
     });

     $(document).on('click', '.removeEditRemark', function() {
       $(this).closest('.remark-row').remove();
     });

     $('#updateInstruction').click(function() {
       var formData = new FormData();

       formData.append('instruction_id', $('#edit_instruction_id').val());
       formData.append('instruction', $('#editInstructionText').val());
       formData.append('target_date', $('#editTargetDate').val());
       //formData.append('meeting_date', $('#editmeetingDate').val());
       formData.append('meetingDate', $('#editmeetingDate').val());
       //formData.append('created_by_input', $('#editCreatedBy').val());
       let isCompleted = $('#markCompletedEdit').is(':checked') ? 1 : 0;
       formData.append('mark_completed', isCompleted);

       if (isCompleted === 1) {
         let completedRemark = $('#completedRemarkEdit').val().trim();
         if (completedRemark === '') {
           Swal.fire('Warning', 'Please enter a completion remark.', 'warning');
           return;
         }
         formData.append('completed_remark', completedRemark);
       }

       $('.edit-remark').each(function() {
         formData.append('remarks[]', $(this).val());
       });

       $.each(deletedFileIds, function(i, id) {
         formData.append('deleted_file_ids[]', id);
       });

       let files = $('#editInstructionFiles')[0].files;
       for (let i = 0; i < files.length; i++) {
         formData.append('instruction_files[]', files[i]);
       }

       let assignedUsers = $('#editAssignedUsers').val();

       if (assignedUsers) {
         $.each(assignedUsers, function(i, userId) {
           formData.append('assignedUsers[]', userId);
         });
       }


       $.ajax({
         url: "<?= base_url('ProjectInstruction/updateInstruction') ?>",
         type: "POST",
         data: formData,
         processData: false,
         contentType: false,
         dataType: "json",
         success: function(response) {
           if (response.status == 'success') {
             Swal.fire({
               icon: 'success',
               title: 'Success',
               text: response.message
             });
             $('#editInstructionModal').modal('hide');
             $('.project-item.active').trigger('click');
           } else {
             Swal.fire('Error', response.message || 'Something went wrong', 'error');
           }
         },
         error: function() {
           Swal.fire('Error', 'Something went wrong', 'error');
         }
       });
     });

     $(document).on('click', '.deleteBtn', function(e) {

       e.preventDefault();
       e.stopImmediatePropagation();

       let instruction_id = $(this).data('id');

       Swal.fire({
         title: 'Delete Instruction?',
         text: 'This action cannot be undone.',
         icon: 'warning',
         showCancelButton: true,
         confirmButtonText: 'Yes, Delete',
         cancelButtonText: 'Cancel'
       }).then((result) => {

         if (result.isConfirmed) {

           $.ajax({
             url: "<?= base_url('ProjectInstruction/deleteInstruction') ?>",
             type: "POST",
             dataType: "json",
             data: {
               instruction_id: instruction_id
             },
             success: function(res) {

               if (res.status) {

                 Swal.fire({
                   icon: 'success',
                   title: 'Deleted Successfully',
                   timer: 1500,
                   showConfirmButton: false
                 });

                 let projectId = $('.project-item.active').data('project-id');

                 loadInstructions(projectId);

                 if ($('#discussion_instruction_id').val() == instruction_id) {

                   $('#discussion_instruction_id').val('');

                   $('#discussionContainer').addClass('d-none');

                   $('#discussionPlaceholder')
                     .removeClass('d-none')
                     .addClass('d-flex');
                 }
               }
             }
           });
         }
       });

     });

     $(document).on('click', '.viewEditFile', function() {
       let file = $(this).data('file');
       let ext = file.split('.').pop().toLowerCase();
       let fileUrl = "<?= base_url('uploads/instructions/') ?>" + file;
       let html = '';

       if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
         html = `<div class="text-center"><img src="${fileUrl}" class="img-fluid rounded" style="max-height:600px; object-fit:contain;"></div>`;
       } else {
         html = `
          <iframe
              src="${fileUrl}"
              width="100%"
              height="600"
              style="border: none;">
          </iframe>
        `;
       }

       $('#fileListContainer').html(html);
       $('#filesModal').modal('show');
     });

     $('#addEditRemark').click(function() {
       $('#editRemarksContainer').append(`
          <div class="remark-row d-flex mb-2">
              <input type="text" class="form-control edit-remark">
              <button type="button" class="btn btn-danger removeEditRemark ml-2">
                  <i class="fa fa-trash"></i>
              </button>
          </div>
      `);
     });
   </script>

   <!---chat--->
   <script>
     const loggedUserId = <?= (int)$this->session->userdata('cv_user_id'); ?>;
     let selectedFilesList = [];
     let currentInstructionReportData = null;

     function formatDate(dateStr) {
       if (!dateStr) return '';
       let date = new Date(dateStr);
       if (isNaN(date.getTime())) return dateStr;
       return date.toLocaleDateString('en-US', {
           day: 'numeric',
           month: 'short',
           year: 'numeric'
         }) + ', ' +
         date.toLocaleTimeString('en-US', {
           hour: '2-digit',
           minute: '2-digit',
           hour12: true
         });
     }

     function loadDiscussion(instruction_id) {
       $.ajax({
         url: "<?= base_url('ProjectInstruction/getInstructionDiscussion') ?>",
         type: "POST",
         data: {
           instruction_id: instruction_id
         },
         dataType: "json",
         success: function(res) {
           if (!res || !res.instruction) return;
           currentInstructionReportData = res;

           $('.disc-header h6').html(
             res.instruction.project_title +
             ' <span style="font-weight:400;color:#6c757d;">(' +
             res.instruction.instruction +
             ')</span>'
           );

           $('#activeInstrId').html(
             'Instruction ID : ' + res.instruction.id
           );


           let status = res.instruction.instruction_status;
           let statusHtml = '';
           let reportBtn = `
              <button type="button"
                      class="add-btn ml-2 show-report-btn"
                      data-instruction-id="${res.instruction.id}">
                  <i class="bi bi-file-earmark-text"></i> Report
              </button>
          `;
           let isCompleted = (status == 2);

           if (status == 0) {
             statusHtml = '<span class="status-badge bg-warning text-dark font-weight-bold p-1 px-2 rounded" style="cursor:pointer;">Pending</span>';
           } else if (status == 1) {
             statusHtml = '<span class="status-badge bg-danger text-white font-weight-bold p-1 px-2 rounded" style="cursor:pointer;">Delayed</span>';
           } else if (status == 2) {
             statusHtml = '<span class="status-badge bg-success text-white font-weight-bold p-1 px-2 rounded" style="cursor:pointer;">Completed</span>';
           }

           $('#instructionStatusBtn')
             .html(statusHtml)
             .attr('data-instruction-id', res.instruction.id)
             .data('status', status);


           $('#instructionReportBtn').html(reportBtn);

           if (CAN_COMPLETE_INSTRUCTION != 1) {

             $('#instructionStatusBtn')
               .css({
                 'pointer-events': 'none',
                 'cursor': 'default',
                 'opacity': '0.7'
               })
               .removeAttr('title');

           } else {

             $('#instructionStatusBtn')
               .css({
                 'pointer-events': 'auto',
                 'cursor': 'pointer',
                 'opacity': '1'
               })
               .attr('title', 'Change Status');
           }

           if (isCompleted) {
             $('#chatInputArea').hide();
             if ($('#chatClosedNotice').length === 0) {
               $('#discussionContainer').append(`
                  <div class="chat-input-area text-center text-muted py-3 border-top bg-light" id="chatClosedNotice">
                    <strong>This instruction is completed. Discussion is closed.</strong>
                  </div>
                `);
             }
           } else {
             $('#chatClosedNotice').remove();
             $('#chatInputArea').show();
           }

           buildChat(res);
         }
       });
     }

     function buildChat(res) {
       let html = '';
       let remarks = '';
       let assignedUsersHtml = '';

       if (res.assignedUsers && res.assignedUsers.length > 0) {

         assignedUsersHtml += `
              <div class="assigned-users mt-2 mb-2">
                  <strong>Assigned To:</strong><br>`;

         $.each(res.assignedUsers, function(i, user) {

           assignedUsersHtml += `
                  <span class="badge badge-info mr-1 mb-1">
                      ${user.user_full_name}
                      (${user.user_designation})
                  </span>`;
         });

         assignedUsersHtml += `</div>`;
       }

       if (res.remarks) {
         $.each(res.remarks, function(i, row) {
           remarks += `<div>• ${row.remark}</div>`;
         });
       }

       let files = '';
       if (res.files) {
         $.each(res.files, function(i, file) {
           files += `
               <div class="attachment">
                   <a href="<?= base_url('uploads/instructions/') ?>${file.file_name}"
                      target="_blank">
                       ${file.file_name}
                   </a>
               </div>
            `;
         });
       }


       html += `
          <div class="msg-row">
              <div class="msg-content">
                  <div class="msg-sender">
                      <strong>
                          ${res.instruction.user_full_name ? res.instruction.user_full_name : 'Staff'}
                      </strong>
                      (${res.instruction.user_designation ? res.instruction.user_designation : 'Staff'})
                  </div>
                  <div class="msg-bubble bubble-left">
                      <strong style="font-size: 14px;">
                          ${res.instruction.instruction}
                      </strong>
                      <hr style="margin: 8px 0;">
                      <div class="instruction-meta-details mb-2" style="font-size: 11px; line-height: 1.5; color: #555;">
                          <div><strong>Target Date:</strong> ${res.instruction.instruction_date ? formatDate(res.instruction.instruction_date).split(',').slice(0, 2).join(',') : 'N/A'}</div>
                          <div><strong>Meeting Date:</strong> ${res.instruction.meeting_date ? formatDate(res.instruction.meeting_date).split(',').slice(0, 2).join(',') : 'N/A'}</div>
                      </div>
                      ${assignedUsersHtml}
                      <div class="instruction-remarks-section mt-2" style="font-size: 11px; color: #555;">
                          <strong>Remarks:</strong>
                          ${remarks ? remarks : '<div>No remarks.</div>'}
                      </div>
                      ${files ? `<div class="instruction-files-section mt-2" style="font-size: 11px; color: #555;"><strong>Instruction Files:</strong>${files}</div>` : ''}
                      <span class="msg-time">
                          ${formatDate(res.instruction.created_on)}
                      </span>
                  </div>
              </div>
          </div>`;




       if (res.discussion) {
         $.each(res.discussion, function(i, row) {
           let fileHtml = '';

           if (row.files) {
             $.each(row.files, function(x, file) {
               fileHtml += `
                   <div class="attachment">
                       <a href="<?= base_url('uploads/discussion/') ?>${file.file_name}"
                          target="_blank">
                          ${file.file_name}
                       </a>
                   </div>
                `;
             });
           }

           if (row.discussion_status == 1) {

             html += `
                <div class="completed-remark-box my-3 p-3 text-center border border-success rounded w-100" style="background-color: #f0fdf4; border-color: #bbf7d0;">
                  <div class="text-success font-weight-bold mb-1">
                    <i class="fa fa-check-circle" style="font-size: 20px;"></i> Instruction Completed
                  </div>
                  <div class="text-dark font-italic font-weight-bold">
                    "${row.status_completed_remark ? row.status_completed_remark : ''}"
                  </div>
                  <div class="text-muted small mt-1">
                    Marked by ${row.user_full_name ? row.user_full_name : 'Staff'} on ${formatDate(row.created_on)}
                  </div>
                </div>
              `;
           } else {
             let side = '';
             let actionsHtml = '';
             if (row.created_by == loggedUserId) {
               side = 'right';
               if (res.instruction.instruction_status != 2) {
                 let hasFiles = (row.files && row.files.length > 0);
                 let editIcon = hasFiles ? '' : `<i class="bi bi-pencil-square text-success edit-comment-btn" data-comment-id="${row.id}" data-text="${encodeURIComponent(row.discussion_text)}" style="cursor:pointer; font-size:12px; margin-right:4px;" title="Edit Comment"></i>`;
                 actionsHtml = `
                    <span class="comment-actions" style="margin-left: 8px; font-weight: normal; display: inline-block;">
                      ${editIcon}
                      <i class="bi bi-trash text-danger delete-comment-btn" data-comment-id="${row.id}" style="cursor:pointer; font-size:12px;" title="Delete Comment"></i>
                    </span>
                  `;
               }
             }

             html += `
                 <div class="msg-row ${side}">
                     <div class="msg-content">
                         <div class="msg-sender" ${side == 'right' ? 'style="text-align:right"' : ''}>
                             <strong>
                                 ${side == 'right' ? 'You' : (row.user_full_name ? row.user_full_name : 'Staff')}
                             </strong>
                             ${side == 'right' ? '' : (row.user_designation ? ' (' + row.user_designation + ')' : '')}
                             ${actionsHtml}
                         </div>
                         <div class="msg-bubble ${side == 'right' ? 'bubble-right' : 'bubble-left'}">
                             ${row.discussion_text}
                             ${fileHtml}
                             <span class="msg-time">
                                 ${row.updated_on && row.updated_on !== row.created_on ? 'Edited: ' + formatDate(row.updated_on) : formatDate(row.created_on)}
                             </span>
                         </div>
                     </div>
                 </div>
              `;
           }
         });
       }

       $('#chatBody').html(html);


       setTimeout(function() {
         $('#chatBody').scrollTop($('#chatBody')[0].scrollHeight);
       }, 100);
     }

     $('#attachBtn').click(function() {
       $('#discussionFiles').click();
     });

     $('#discussionFiles').change(function() {
       let files = this.files;
       for (let i = 0; i < files.length; i++) {
         selectedFilesList.push(files[i]);
       }
       renderSelectedFilesPreview();
     });

     function renderSelectedFilesPreview() {
       let container = $('#selectedFilesPreview');
       container.empty();

       if (selectedFilesList.length > 0) {
         container.removeClass('d-none').addClass('d-flex');

         $.each(selectedFilesList, function(index, file) {
           let fileIcon = 'bi-file-earmark';
           let ext = file.name.split('.').pop().toLowerCase();
           if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
             fileIcon = 'bi-file-earmark-image';
           } else if (ext === 'pdf') {
             fileIcon = 'bi-file-earmark-pdf';
           } else if (['xls', 'xlsx'].includes(ext)) {
             fileIcon = 'bi-file-earmark-excel';
           } else if (['doc', 'docx'].includes(ext)) {
             fileIcon = 'bi-file-earmark-word';
           }

           container.append(`
              <div class="selected-file-badge d-flex align-items-center bg-white border rounded px-2 py-1" style="font-size: 11px; max-width: 200px; gap: 6px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                <i class="bi ${fileIcon} text-primary" style="font-size: 14px;"></i>
                <span class="text-truncate" style="max-width: 120px;" title="${file.name}">${file.name}</span>
                <span class="remove-selected-file text-danger font-weight-bold ml-1" data-index="${index}" style="cursor: pointer; font-size: 14px;">&times;</span>
              </div>
            `);
         });
       } else {
         container.addClass('d-none').removeClass('d-flex');
       }

       syncFileInput();
     }

     $(document).on('click', '.remove-selected-file', function() {
       let index = $(this).data('index');
       selectedFilesList.splice(index, 1);
       renderSelectedFilesPreview();
     });

     function syncFileInput() {
       let input = $('#discussionFiles')[0];
       if (!input) return;

       let dt = new DataTransfer();
       for (let i = 0; i < selectedFilesList.length; i++) {
         dt.items.add(selectedFilesList[i]);
       }
       input.files = dt.files;
     }

     let editingCommentId = 0;

     $('#sendBtn').click(function() {
       let instruction_id = $('#discussion_instruction_id').val();
       let message = $('#chatInput').val().trim();

       if (instruction_id == '') {
         Swal.fire('Please select an instruction');
         return;
       }

       //  if (message == '') {
       //    Swal.fire('Please enter a message');
       //    return;
       //  }

       if (editingCommentId > 0) {
         $.ajax({
           url: "<?= base_url('ProjectInstruction/editDiscussionComment') ?>",
           type: "POST",
           dataType: "json",
           data: {
             comment_id: editingCommentId,
             discussion_text: message
           },
           success: function(res) {
             if (res.status === 'success') {
               $('#chatInput').val('');
               editingCommentId = 0;
               $('#sendBtn').html('<i class="fas fa-paper-plane"></i>');
               loadDiscussion(instruction_id);
             } else {
               Swal.fire('Error', res.message || 'Something went wrong', 'error');
             }
           },
           error: function() {
             Swal.fire('Error', 'Something went wrong', 'error');
           }
         });
       } else {
         let fileInput = $('#discussionFiles')[0];
         let fileCount = fileInput ? fileInput.files.length : 0;

         if (message == '' && fileCount == 0) {
           Swal.fire('Please enter message or select file');
           return;
         }

         let formData = new FormData();
         formData.append('instruction_id', instruction_id);
         formData.append('discussion_text', message);

         let files = $('#discussionFiles')[0].files;
         for (let i = 0; i < files.length; i++) {
           formData.append('discussion_files[]', files[i]);
         }

         $.ajax({
           url: "<?= base_url('ProjectInstruction/saveDiscussion') ?>",
           type: "POST",
           data: formData,
           processData: false,
           contentType: false,
           dataType: 'json',
           success: function(response) {
             if (response.status == 'success') {
               $('#chatInput').val('');
               $('#discussionFiles').val('');
               selectedFilesList = [];
               renderSelectedFilesPreview();
               loadDiscussion(instruction_id);
             } else {
               Swal.fire('Error', response.message || 'Something went wrong', 'error');
             }
           },
           error: function() {
             Swal.fire('Error', 'Something went wrong', 'error');
           }
         });
       }
     });

     $(document).on('keypress', '#chatInput', function(e) {
       if (e.which == 13) {
         $('#sendBtn').click();
       }
     });

     $(document).on('click', '#instructionStatusBtn', function() {
       let instruction_id = $(this).attr('data-instruction-id');
       let status = $(this).data('status');

       if (status == 2) {
         Swal.fire('Completed', 'This instruction is already completed.', 'info');
         return;
       }

       $('#complete_instruction_id').val(instruction_id);
       $('#markCompleted').prop('checked', false);
       $('#completedRemark').val('');
       $('#completeInstructionModal').modal('show');
     });

     $('#saveInstructionStatus').click(function() {
       let instruction_id = $('#complete_instruction_id').val();
       let markCompleted = $('#markCompleted').is(':checked');
       let remark = $('#completedRemark').val().trim();

       if (!markCompleted) {
         Swal.fire('Warning', 'Please check the box to mark as completed.', 'warning');
         return;
       }

       if (remark === '') {
         Swal.fire('Warning', 'Please enter a completion remark.', 'warning');
         return;
       }

       $.ajax({
         url: "<?= base_url('ProjectInstruction/updateInstructionStatus') ?>",
         type: "POST",
         dataType: "json",
         data: {
           instruction_id: instruction_id,
           discussion_status: 1,
           status_completed_remark: remark
         },
         success: function(response) {
           if (response.status == 'success') {
             Swal.fire({
               icon: 'success',
               title: 'Success',
               text: response.message
             });
             $('#completeInstructionModal').modal('hide');


             let projectId = $('#instruction_project_id').val();
             loadInstructions(projectId, instruction_id);
           } else {
             Swal.fire('Error', response.message || 'Something went wrong', 'error');
           }
         },
         error: function() {
           Swal.fire('Error', 'Something went wrong', 'error');
         }
       });
     });

     $(document).on('click', '.edit-comment-btn', function() {
       let commentId = $(this).data('comment-id');
       let currentText = decodeURIComponent($(this).data('text'));

       editingCommentId = commentId;
       $('#chatInput').val(currentText).focus();
       $('#sendBtn').html('<i class="fas fa-save"></i>');
     });

     $(document).on('click', '.delete-comment-btn', function() {
       let commentId = $(this).data('comment-id');

       Swal.fire({
         title: 'Delete Comment',
         text: 'Are you sure you want to delete this comment?',
         icon: 'warning',
         showCancelButton: true,
         confirmButtonText: 'Yes, delete it',
         cancelButtonText: 'Cancel',
         confirmButtonColor: '#d33',
         cancelButtonColor: '#3085d6'
       }).then((result) => {
         if (result.value) {
           $.ajax({
             url: "<?= base_url('ProjectInstruction/deleteDiscussionComment') ?>",
             type: "POST",
             dataType: "json",
             data: {
               comment_id: commentId
             },
             success: function(res) {
               if (res.status === 'success') {
                 Swal.fire('Deleted!', 'Your comment has been deleted.', 'success');
                 loadDiscussion($('#discussion_instruction_id').val());
               } else {
                 Swal.fire('Error', res.message || 'Something went wrong', 'error');
               }
             }
           });
         }
       });
     });

     $(document).on('change', '#markCompletedCreate', function() {
       if ($(this).is(':checked')) {
         $('#completedRemarkCreateContainer').slideDown();
       } else {
         $('#completedRemarkCreateContainer').slideUp();
         $('#completedRemarkCreate').val('');
       }
     });

     $(document).on('change', '#markCompletedEdit', function() {
       if ($(this).is(':checked')) {
         $('#completedRemarkEditContainer').slideDown();
       } else {
         $('#completedRemarkEditContainer').slideUp();
         $('#completedRemarkEdit').val('');
       }
     });
   </script>

   <!---chat export report--->
   <script>
     $(document).on('click', '.show-report-btn', function() {
       if (!currentInstructionReportData) {
         Swal.fire('Error', 'No data loaded', 'error');
         return;
       }

       let data = currentInstructionReportData;
       let inst = data.instruction;

       // Status Badge
       let statusText = 'Pending';
       let statusClass = 'badge badge-warning text-dark';
       if (inst.instruction_status == 1) {
         statusText = 'Delayed';
         statusClass = 'badge badge-danger';
       } else if (inst.instruction_status == 2) {
         statusText = 'Completed';
         statusClass = 'badge badge-success';
       }

       // Assigned Users
       let assignedList = [];
       if (data.assignedUsers && data.assignedUsers.length > 0) {
         $.each(data.assignedUsers, function(i, u) {
           assignedList.push(u.user_full_name + ' (' + u.user_designation + ')');
         });
       }
       let assignedStr = assignedList.length > 0 ? assignedList.join(', ') : 'None';
       let createdOnStr = inst.created_on ? formatDate(inst.created_on) : 'N/A';

       // Remarks
       let remarksHtml = '';
       if (data.remarks && data.remarks.length > 0) {
         $.each(data.remarks, function(i, r) {
           remarksHtml += `<div>• ${r.remark}</div>`;
         });
       } else {
         remarksHtml = '<div>No remarks.</div>';
       }

       // Files
       let filesHtml = '';
       if (data.files && data.files.length > 0) {
         $.each(data.files, function(i, f) {
           filesHtml += `<div>• <a href="<?= base_url('uploads/instructions/') ?>${f.file_name}" target="_blank">${f.file_name}</a></div>`;
         });
       } else {
         filesHtml = '<div>No files uploaded.</div>';
       }

       ////// All Comments Chat History
       let chatHistoryHtml = '<div>No comments yet.</div>';
       if (data.discussion && data.discussion.length > 0) {
         chatHistoryHtml = '<div style="display: flex; flex-direction: column;">';
         $.each(data.discussion, function(i, msg) {
           if (msg.discussion_status == 1) {
             chatHistoryHtml += `
            <div class="card p-2 border-success mb-2" style="background-color: #f0fdf4; border: 1px solid #c3e6cb;">
              <strong>Instruction Completed Remark:</strong>
              <div>"${msg.status_completed_remark ? msg.status_completed_remark : ''}"</div>
              <small class="text-muted">By ${msg.user_full_name} on ${formatDate(msg.created_on)}</small>
            </div>
          `;
           } else {
             chatHistoryHtml += `
            <div class="card p-2 mb-2" style="background-color: #f8fafc; border: 1px solid #dee2e6;">
              <strong>${msg.user_full_name ? msg.user_full_name : 'Staff'} (${msg.user_designation ? msg.user_designation : 'Staff'})</strong>
              <div class="mt-1" style="white-space: pre-wrap; word-break: break-word;">${msg.discussion_text}</div>
              <small class="text-muted mt-1">${formatDate(msg.created_on)}</small>
            </div>
          `;
           }
         });
         chatHistoryHtml += '</div>';
       }

       let reportHtml = `
      <div class="report-header text-center pb-2 mb-3" style="border-bottom: 2px solid #0056b3;">
        <h4 class="mb-1" style="color: #0056b3;">Instruction Progress Report</h4>
        <h5 class="text-dark">${inst.project_title}</h5>
      </div>
      
      <div class="font-weight-bold py-1 px-2 mb-2 text-white" style="background: #0056b3; border-radius: 4px; font-size: 14px;">Instruction Details</div>
      <table class="table table-bordered mb-3" style="font-size: 13px;">
        <tr>
          <td style="width: 25%;"><strong>Instruction ID</strong></td>
          <td style="width: 25%;">${inst.id}</td>
          <td style="width: 25%;"><strong>Status</strong></td>
          <td style="width: 25%;"><span class="${statusClass}">${statusText}</span></td>
        </tr>
        <tr>
          <td><strong>Instruction</strong></td>
          <td colspan="3">${inst.instruction}</td>
        </tr>
        <tr>
          <td><strong>Target Date</strong></td>
          <td>${inst.instruction_date ? formatDate(inst.instruction_date) : 'N/A'}</td>

          <td><strong>Meeting Date</strong></td>
          <td>${inst.meeting_date ? formatDate(inst.meeting_date) : 'N/A'}</td>
        </tr>
        <tr>
        <td><strong>Assigned on</strong></td>
          <td colspan="3">${createdOnStr}</td></tr>
        <tr>
          
          <td><strong>Assigned To</strong></td>
          <td colspan="3">${assignedStr}</td>
        </tr>
      </table>
      
      <div class="font-weight-bold py-1 px-2 mb-2 text-white" style="background: #0056b3; border-radius: 4px; font-size: 14px;">Remarks</div>
      <div class="p-2 border bg-light mb-3" style="border-radius: 4px; font-size: 13px;">
        ${remarksHtml}
      </div>
      
      <div class="font-weight-bold py-1 px-2 mb-2 text-white" style="background: #0056b3; border-radius: 4px; font-size: 14px;">Files</div>
      <div class="p-2 border bg-light mb-3" style="border-radius: 4px; font-size: 13px;">
        ${filesHtml}
      </div>
      
      <div class="font-weight-bold py-1 px-2 mb-2 text-white" style="background: #0056b3; border-radius: 4px; font-size: 14px;">History / Discussion</div>
      <div style="font-size: 13px;">
        ${chatHistoryHtml}
      </div>
    `;

       $('#reportModalBody').html(reportHtml);
       $('#instructionReportModal').modal('show');
     });

     $(document).on('click', '#downloadReportBtn', function() {
        let reportContent = $('#reportModalBody').html();
        
        // Remove existing print iframe if any
        $('#printIframe').remove();
        
        // Create a new hidden iframe
        let iframe = $('<iframe id="printIframe" style="position: absolute; width: 0px; height: 0px; border: none; top: -1000px; left: -1000px;"></iframe>');
        $('body').append(iframe);
        
        let doc = iframe[0].contentWindow.document;
        doc.open();
        doc.write('<html><head><title>Instruction Progress Report</title>');
        doc.write('<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">');
        doc.write('<style>');
        doc.write('* { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }');
        doc.write('body { font-family: sans-serif; padding: 30px; color: #333; }');
        doc.write('.badge-warning { background-color: #fef3c7 !important; color: #92400e !important; border: 1px solid #fde68a !important; padding: 4px 8px; border-radius: 4px; }');
        doc.write('.badge-danger { background-color: #fee2e2 !important; color: #991b1b !important; border: 1px solid #fca5a5 !important; padding: 4px 8px; border-radius: 4px; }');
        doc.write('.badge-success { background-color: #d1fae5 !important; color: #065f46 !important; border: 1px solid #a7f3d0 !important; padding: 4px 8px; border-radius: 4px; }');
        doc.write('.badge-info { background-color: #e0f2fe !important; color: #075985 !important; border: 1px solid #bae6fd !important; padding: 4px 8px; border-radius: 4px; }');
        doc.write('.card { border: 1px solid rgba(0,0,0,.125); border-radius: .25rem; padding: 10px; margin-bottom: 10px; }');
        doc.write('@media print { body { background-color: #fff; padding: 0; } }');
        doc.write('</style></head><body>');
        doc.write(reportContent);
        doc.write('</body></html>');
        doc.close();

        setTimeout(function() {
          iframe[0].contentWindow.focus();
          iframe[0].contentWindow.print();
        }, 500);
      });
   </script>

  <!---export instruction---->
   <script>
  $(document).on('click', '#downloadAllProjInstructionsBtn', function () {
    let projectId = $('#instruction_project_id').val();
    if (!projectId) {
      Swal.fire('Warning', 'Please select a project first.', 'warning');
      return;
    }

    $.ajax({
      url: "<?= base_url('ProjectInstruction/reportAll') ?>",
      type: "POST",
      dataType: "json",
      data: { projectId: projectId },
      beforeSend: function () {
        loader(1);
      },
      success: function (res) {
        loader(0);
        if (!res.status || res.data.length === 0) {
          Swal.fire('Info', 'No instructions found for this project.', 'info');
          return;
        }

        let reportContent = '';
        reportContent += `
          <div class="report-header text-center pb-2 mb-4" style="border-bottom: 2px solid #0056b3;">
            <h3 class="mb-1" style="color: #0056b3;">Project Instructions Progress Report</h3>
            <h4 class="text-dark">${res.project_title}</h4>
            <small class="text-muted">Generated on: ${formatDate(new Date())}</small>
          </div>
        `;

        $.each(res.data, function (index, item) {
          let inst = item.instruction;
          
          // Status Badge
          let statusText = 'Pending';
          let statusClass = 'badge badge-warning text-dark';
          if (inst.instruction_status == 1) {
            statusText = 'Delayed';
            statusClass = 'badge badge-danger';
          } else if (inst.instruction_status == 2) {
            statusText = 'Completed';
            statusClass = 'badge badge-success';
          }
          
          // Assigned Users
          let assignedList = [];
          if (item.assignedUsers && item.assignedUsers.length > 0) {
            $.each(item.assignedUsers, function(i, u) {
              assignedList.push(u.user_full_name + ' (' + u.user_designation + ')');
            });
          }
          let assignedStr = assignedList.length > 0 ? assignedList.join(', ') : 'None';
          
          // Creator and Created On info
          let creatorStr = inst.created_by_input ? inst.created_by_input : (inst.creator_name ? inst.creator_name + (inst.creator_designation ? ' (' + inst.creator_designation + ')' : '') : 'Staff');
          let createdOnStr = inst.created_on ? formatDate(inst.created_on) : 'N/A';

          // Remarks
          let remarksHtml = '';
          if (item.remarks && item.remarks.length > 0) {
            $.each(item.remarks, function(i, r) {
              remarksHtml += `<div>• ${r.remark}</div>`;
            });
          } else {
            remarksHtml = '<div>No remarks.</div>';
          }
          
          // Files
          let filesHtml = '';
          if (item.files && item.files.length > 0) {
            $.each(item.files, function(i, f) {
              filesHtml += `<div>• <a href="<?= base_url('uploads/instructions/') ?>${f.file_name}" target="_blank">${f.file_name}</a></div>`;
            });
          } else {
            filesHtml = '<div>No files uploaded.</div>';
          }
          
          // Last Comment
          let lastCommentHtml = '<div>No comments yet.</div>';
          if (item.lastComment) {
            let lc = item.lastComment;
            if (lc.discussion_status == 1) {
              lastCommentHtml = `
                <div class="card p-2 border-success" style="background-color: #f0fdf4; border: 1px solid #c3e6cb;">
                  <strong>Instruction Completed Remark:</strong>
                  <div>"${lc.status_completed_remark ? lc.status_completed_remark : ''}"</div>
                  <small class="text-muted">By ${lc.user_full_name} on ${formatDate(lc.created_on)}</small>
                </div>
              `;
            } else {
              lastCommentHtml = `
                <div class="card p-2" style="background-color: #f8fafc; border: 1px solid #dee2e6;">
                  <strong>${lc.user_full_name ? lc.user_full_name : 'Staff'} (${lc.user_designation ? lc.user_designation : 'Staff'})</strong>
                  <div class="mt-1" style="white-space: pre-wrap; word-break: break-word;">${lc.discussion_text}</div>
                  <small class="text-muted mt-1">${formatDate(lc.created_on)}</small>
                </div>
              `;
            }
          }

          reportContent += `
            <div style="page-break-inside: avoid; margin-bottom: 30px; border: 1px solid #ddd; padding: 15px; border-radius: 8px; background: #fff;">
              <div class="font-weight-bold py-1 px-2 mb-2 text-white d-flex justify-content-between align-items-center" style="background: #0056b3; border-radius: 4px; font-size: 14px;">
                <span>Instruction Details (ID: #${inst.id})</span>
                <span class="${statusClass}" style="font-size: 11px; padding: 2px 6px;">${statusText}</span>
              </div>
              <table class="table table-bordered mb-3" style="font-size: 13px;">
                <tr>
                  <td style="width: 20%;"><strong>Instruction</strong></td>
                  <td colspan="3">${inst.instruction}</td>
                </tr>
                <tr>
                  <td style="width: 20%;"><strong>Target Date</strong></td>
                  <td style="width: 30%;">${inst.instruction_date ? formatDate(inst.instruction_date) : 'N/A'}</td>
                  <td style="width: 20%;"><strong>Meeting Date</strong></td>
                  <td style="width: 30%;">${inst.meeting_date ? formatDate(inst.meeting_date) : 'N/A'}</td>
                </tr>
                <tr>
                  <td><strong>Assigned On</strong></td>
                  <td>${createdOnStr}</td>
                </tr>
                <tr>
                  <td><strong>Assigned To</strong></td>
                  <td colspan="3">${assignedStr}</td>
                </tr>
              </table>
              
              <div class="row">
                <div class="col-md-6 mb-3">
                  <div class="font-weight-bold py-1 px-2 mb-2 text-white" style="background: #5a6268; border-radius: 4px; font-size: 12px;">Remarks</div>
                  <div class="p-2 border bg-light" style="border-radius: 4px; font-size: 12px; min-height: 60px;">
                    ${remarksHtml}
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <div class="font-weight-bold py-1 px-2 mb-2 text-white" style="background: #5a6268; border-radius: 4px; font-size: 12px;">Files</div>
                  <div class="p-2 border bg-light" style="border-radius: 4px; font-size: 12px; min-height: 60px;">
                    ${filesHtml}
                  </div>
                </div>
              </div>
              
              <div class="font-weight-bold py-1 px-2 mb-2 text-white" style="background: #5a6268; border-radius: 4px; font-size: 12px;">Last Discussion</div>
              <div style="font-size: 12px;">
                ${lastCommentHtml}
              </div>
            </div>
          `;
        });

        // Load content to modal and show it
        $('#reportModalBody').html(reportContent);
        $('#instructionReportModal').modal('show');
      },
      error: function () {
        loader(0);
        Swal.fire('Error', 'Something went wrong while generating the report.', 'error');
      }
    });
  });
</script>
 </body>

 </html>