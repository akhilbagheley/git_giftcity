<!doctype html>
<html lang="en">

<head>
   <meta charset="utf-8" />
   <title>Meeting Schedule</title>
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <?php $this->load->view('common/dashhead'); ?>
   <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/css/datepicker.css" rel="stylesheet" type="text/css" /> -->
   <!-- bhavika css -->
   <link href="<?= base_url('assets/public/css/bootstrap-datepicker.min.css'); ?>" rel="stylesheet" type="text/css">
   <link href="<?= base_url('assets/public/css/bootstrap-timepicker.min.css'); ?>" rel="stylesheet" type="text/css">
   <link href="<?= base_url('assets/public/css/select2.min.css'); ?>" rel="stylesheet" />
   <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
   <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">
   <script type="text/javascript" src="https://jeremyfagis.github.io/dropify/dist/js/dropify.min.js"></script>
   <link rel="stylesheet" type="text/css" href="https://jeremyfagis.github.io/dropify/dist/css/dropify.min.css">
   <link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
   <style>
    a:hover {
    color: #6a0d0c!important;
  }
  i.fa.fa-plus-circle.request_btn:hover{
     color: #6a0d0c!important;
  }
   .dataTables_wrapper .dataTables_paginate .paginate_button {
    box-sizing: border-box;
    display: inline-block;
    min-width: 1.5em;
    padding: 0px !important;
    margin-left: 0px;
    text-align: center;
    text-decoration: none !important;
    cursor: pointer;
    *cursor: hand;
    color: #333 !important;
    border: 1px solid transparent;
    border-radius: 2px;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    color: #fff;
    cursor: pointer;
    display: inline-block;
    font-weight: bold;
    margin-right: 2px;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice{
    background-color: #6a0d0c!important;

    /* border: 1px solid #aaa; */
    border-radius: 4px;
    cursor: default;
    float: left;
    margin-right: 5px;
    margin-top: 5px;
    padding: 0 5px;
}
.select2-container--default .select2-results__option--highlighted[aria-selected] {
    background-color: #f1b44c;
    color: white;
}
.select2-container--default .select2-results__option[aria-selected=true]:hover {
    background-color: #bcbcbc;
    color: #fff;
}
div.dataTables_wrapper div.dataTables_paginate ul.pagination {
    margin: 0px !important;
    white-space: nowrap;
    justify-content: flex-end;
}
   input.form-control {
    font-size: 12px !important;
    box-shadow: none !important;
    border: 1px solid #50a5f1 !important;
    border-radius: 5px !important;
}
hr.Projecthr {
    border: 1px solid #ff9f00;
    z-index: 0;
    position: absolute;
    top: 10px;
    width: 100%;
    left: 0px;
    right: 0px;
    margin:0px;
}
.page-title-box h4 span {
    z-index: 4;
    background: #f8f8fb;
    position: relative;
    padding: 0px 8px 0px 0px;
}

.page-title-right {
    background: #f8f8fb;
    z-index: 1;
    padding-left: 10px;
}
     /* textarea.form-control {
         margin-bottom: 10px !important;
      }
*/
     

      #momData .table-bordered td,
      .table-bordered th {
         border: 1px solid #edf0f6 !important;
         vertical-align: middle !important;
      }

      .trashnew {
         margin-left: 0;
         margin-top: 10px;
         position: absolute;
         right: -27px;
         bottom: 15px;
         width: 25px;
         height: 25px;
         text-align: center;
         padding: 0;
         border-radius: 50%;
         line-height: 25px;
         color: red;
      }

      .swal2-popup #swal2-content {
         text-align: center !important;
      }

      td {
         vertical-align: middle !important;
      }

      th {
         vertical-align: middle !important;
      }
/*
      .table td {
         padding: -0px !important;
      }*/

      .actions_btn {
         margin-bottom: 0px !important
      }

      /*.addothernew {
         margin-left: -20px;
         margin-top: 10px;
         position: absolute;
         right: -55px;
         bottom: 15px;
      }*/

      .presentation_loader {
         width: 20px;
      }

      #momData .table-bordered td,
      .table-bordered th {
         border: 1px solid #eff2f7 !important;
      }

      #momData .table-bordered {
         border: 1px solid white !important;
      }

      textarea {
         resize: block !important;
      }

      .meeting_textarea {
         width: 648px;
         height: 65px;
      }

      .close {
         color: white;
         opacity: 1;
      }

      .modal-content {
    border: none;
    border-radius: 16px;
}

      .modal-header h4 {
         color: white;
      }

      .modal-header {
         background: #556ee6;
      }
/*
      .table-striped tbody tr:nth-of-type(odd) {
         background-color: #ffffff !important;
      }*/

      .fa,
      .fas {
         font-size: 12px !important;
      }

      .table {
         margin-bottom: 0px !important;
      }

      .modal-backdrop {
         background: #00000094 !important;
      }

      .glyphicon.glyphicon-chevron-down:before {
         display: inline-block;
         font: normal normal normal 24px/1 "Material Design Icons";
         font-size: inherit;
         text-rendering: auto;
         line-height: inherit;
         -webkit-font-smoothing: antialiased;
         content: "\F0140";
      }

      .glyphicon.glyphicon-chevron-up:before {
         display: inline-block;
         font: normal normal normal 24px/1 "Material Design Icons";
         font-size: inherit;
         text-rendering: auto;
         line-height: inherit;
         -webkit-font-smoothing: antialiased;
         content: "\F0143";
      }

      .tab-content .tab-pane {
         padding: 0;
      }

      .nav-tabs.eventTabs .nav-link.active {
         background: #005caf;
         color: #fff;
      }

      .cancelEventBtn {
         background: #d22b1c;
         color: #fff;
      }

      .rejectEventBtn {
         background: #d22b1c;
         color: #fff;
      }

      .approveEventBtn {
         background: #0aa531;
         color: #fff;
      }

      .warningEventBtn {
         background: #ffcd39;
         color: #fff;
      }

      .userEventBtn {
         background: #546ce3;
         color: #fff;
      }

      .actions_btn a li {
         padding: 2px 8px;
         border-radius: 4px;
         margin-right: 5px;
      }

      .messageFullCont p {
         text-align: justify;
      }

      .dataTables_length,
      .dataTables_filter {
         display: none;
      }

      .addEventBtn a {
         background: #556fe6;
         color: #fff;
         padding: 4px 10px;
         border-radius: 5px;
         text-align: center;
      }

      i.fa-times {
         position: initial;
         background: none;
         z-index: 0;
         box-shadow: none;
         transition: none;
         color: inherit;
         padding: 0;
         font-size: 12px;
         cursor: pointer;
      }

      img.rounded {
         box-shadow: 0 0 4px 0 #ddd;
      }

      .detailblock {
         padding-left: 15px;
      }

      .detailblock h6 {
         margin-bottom: 0.0rem;
      }

      .imgblock {
         position: relative;
      }

      .imgblock i {
         font-size: 8px;
         padding: 4px;
         bottom: -1px;
         position: absolute;
         right: -6px;
         border-radius: 8px;
      }

      .imgblock i.fa-times {
         top: initial;
         font-size: 8px;
         padding: 4px;
         bottom: -1px;
         position: absolute;
         right: -6px;
         border-radius: 8px;
         background: inherit;
      }

      .imgblock i.btn-danger {
         color: #fff;
         background-color: #f46a6a;
         border-color: #f46a6a;
      }

      .users-list li {
         padding: 10px 0;
      }

      #upload_section .modal-body {
         padding: 29px !important;
      }

      #upload_section .modal-dialog {
         max-width: 560px !important;
      }

      #upload_section input[type="submit"] {
         background-color: #556ee6;
         box-shadow: none;
         color: #fff;
         transition: .4s;
         border: none;
         width: 68px;
         height: 30px;
      }

      #upload_section label {
         padding-top: calc(.47rem + 1px);
         padding-bottom: calc(.47rem + 1px);
         margin-bottom: 0;
         font-size: inherit;
         line-height: 1.5;
      }

      #upload_section .mt {
         margin-top: 1rem;
      }

      #upload_section .modal-header h4 {
         font-size: 17px;
         margin: 0 0 7px 0;
         font-weight: 600;
         text-align: center;
      }

      .loaderAjax {
         border: 2px solid #040303;
         border-top: 2px solid #ffffff;
         border-radius: 50%;
         width: 18px;
         height: 18px;
         animation: spin 3s linear infinite;
         right: 8%;
         position: absolute;
         display: block;
      }

      #upload_upcoming .modal-body {
         padding: 29px;
         width: 100%;
         padding-bottom: 18px ;
      }

      #upload_upcoming .modal_header {
         padding-bottom: 0;
      }

      #upload_upcoming .modal-dialog {
         max-width: 800px !important;
      }

      #upload_upcoming input[type="submit"] {
         background-color: #556ee6;
         box-shadow: none;
         color: #fff;
         transition: .4s;
         border: none;
         width: 76px;
         height: 33px;
      }

      #upload_upcoming label {
         padding-top: calc(.47rem + 1px);
         padding-bottom: calc(.47rem + 1px);
         margin-bottom: 0;
         font-size: inherit;
         line-height: 1.5;
      }

      #upload_upcoming .mt {
         margin-top: 1rem;
      }

      #upload_upcoming .modal-header h4 {
         font-size: 17px;
         margin: 0 0 7px 0;
         font-weight: 600;
         text-align: center;
      }

      #upload_upcoming .modal-header {
         padding-bottom: 0px !important;
      }

      #meeting_agenda1 .modal-body {
         /*  padding:29px !important;*/
      }

      #meeting_agenda1 .modal-dialog {
         max-width: 600px !important;
      }

      #meeting_agenda1 input[type="submit"] {
         background-color: #556ee6;
         box-shadow: none;
         color: #fff;
         transition: .4s;
         border: none;
         width: 68px;
         height: 30px;
      }

      #meeting_agenda1 label {
         padding-top: calc(.47rem + 1px);
         padding-bottom: calc(.47rem + 1px);
         margin-bottom: 0;
         font-size: inherit;
         line-height: 1.5;
      }

      #meeting_agenda1 .mt {
         margin-top: 1rem;
      }

      #meeting_agenda1 .modal-header h4 {
         font-size: 16px;
         margin: 0 0 7px 0;
      }

      #meeting_agenda2 .modal-body {
         padding: 29px !important;
      }

      #meeting_agenda2 .modal-dialog {
         max-width: 560px !important;
      }

      #meeting_agenda2 input[type="submit"] {
         background-color: #556ee6;
         box-shadow: none;
         color: #fff;
         transition: .4s;
         border: none;
         width: 68px;
         height: 30px;
      }

      #meeting_agenda2 label {
         padding-top: calc(.47rem + 1px);
         padding-bottom: calc(.47rem + 1px);
         margin-bottom: 0;
         font-size: inherit;
         line-height: 1.5;
      }

      #meeting_agenda2 .mt {
         margin-top: 1rem;
      }

      #meeting_agenda2 .modal-header h4 {
         font-size: 17px;
         margin: 0 0 7px 0;
         font-weight: 600;
         text-align: center;
      }

      #meeting_agenda1 .table td,
      #meeting_agenda1 .table th,
      #meeting_agenda2 .table td,
      #meeting_agenda2 .table th,
      #meeting_conclusion .table td,
      #meeting_conclusion .table th {
         border-top: 1px #fff !important;
      }

      #presentation_file_icon {
         position: absolute;
         right: 30px;
         /*top: 9%;*/
      }

      #presentation_file_icon2 {
         position: absolute;
         right: 30px;
         /*top: 33% !important;*/
      }

      #presentation_file_icon3 {
         position: absolute;
         right: 30px;
         /*top: 58% !important;*/
      }

      #presentation_file_icon4 {
         position: absolute;
         right: 30px;
         /*bottom: 16px;*/
      }

      #presentation_file_icon5 {
         position: absolute;
         right: 30px;
         /*bottom: 16px;*/
      }

      .swal2-container .swal2-popup {
         width: 30em !important;
      }

      .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
         background: transparent !important;
         border: 1px solid white !important;
      }

      table.dataTable.no-footer {
         border-bottom: 1px solid #eff2f7 !important;
      }

      table.dataTable>thead .sorting:before {
         display: none !important;
      }

      table.dataTable>thead .sorting:after {
         display: none !important;
      }

      table.dataTable thead th,
      table.dataTable thead td {
         padding: 5px 18px;
         border-bottom: 1px solid #cfcaca !important;
             border-right: 2px solid white;
      }

      .multiple_data {
         text-align: left !important;
      }

      .swal2-icon {
         margin: 0.25em auto 0.875em !important;
      }
      .dropify-wrapper {
          height: 70px !important;
          border: 1px dotted #cccc!important;
      }
      .dropify-font-upload:before, .dropify-wrapper .dropify-message span.file-icon:before {
          content: '\e800';
          font-weight: 900!important;
          color: #556ee6!important;
      }
      #upload_upcoming .modal-body {
          padding: 14px !important;
          width: 100%;
          padding-bottom: 10px !important;
      }
      .nav-tabs.eventTabs .nav-link.active {
    background: #005caf;
    color: #fff !important;
}
.task_table_list thead tr th:nth-child(odd) {
    background: #99573d  !important;
    color: white;
    font-size: 12px;
}
table.dataTable tbody th, table.dataTable tbody td {
    padding: 0px 0px;
    padding-left: 10px;
}
table.table-bordered.dataTable tbody th, table.table-bordered.dataTable tbody td{background: white;padding-top: 5px !important; padding-bottom: 5px !important;}
.task_table_list thead tr th:nth-child(even) {
    background: #99573d !important;
    color: white;
    font-size: 12px;
    white-space: nowrap;
    
}
i.fa.fa-eye {
    color: #6a0d0c !important;
}
i.fa.fa-plus-circle.request_btn {
    color: #6a0d0c !important;
}
table.dataTable>thead>tr>th:not(.sorting_disabled), table.dataTable>thead>tr>td:not(.sorting_disabled) {
    padding-right: 0px;
}
.btn-primary {
    color: #fff !important;
    background-color: #6a0d0c !important;
    border-color: #ff9f00;
    padding: 8px;
    font-size: 12px;
    font-weight: 500;
}
.modal-header {
    background: #6a0d0c;
    border-radius: 10px 10px 0px 0px;
}
/*.table-striped tbody tr:nth-of-type(odd) {
    background-color: #eeeeee !important;
}*/
input.form-control {
    font-size: 12px !important;
    background: white !important;
}
input {
    background: white !important;
    color: black !important;
}

.btn.btn-success {
    background: #045cae !important;
    border: none !important;
}
.bootstrap-timepicker-widget table td input {
    width: 42px !important;
    margin: 0;
    text-align: center;
}
.task_table_list td {
    padding-top: 5px !important;
    padding-bottom: 5px !important;
}
.table-striped tbody tr:nth-of-type(odd) {
    background: white;
}

textarea.form-control.meeting_textarea {
    border: 1px solid #959595;
    height: 47px;
}
.addmeting tr td:first-child {
    text-align: center;
}

#meeting_agenda1 input[type="submit"] {
    /* background: #ff9f00 !important; */
    padding: 0px;
    border-radius: 5px;
}
a {
    color: #6a0d0c;
}

.addmeting .form-group {
    margin-bottom: 0px;
}.addmeting tr.meetigTrlist {border-top: 1px solid #e5e5e5;}

#upload_upcoming input[type="submit"] {
   background: #6a0d0c !important;
}

#upcomingMettingForm .dropify-wrapper .dropify-message span.file-icon:before {
   color: #6a0d0c !important;
}
.swal2-container .swal2-popup .swal2-actions .swal2-cancel {
    background-color: #ff9f00 !important;
    border: none;
}

.swal2-container .swal2-popup .swal2-actions .swal2-confirm {
 
    font-weight: 700;
}
.swal2-popup .swal2-styled:focus {
    box-shadow: none;
}
.modal-header h5 {
    color: white;
    margin-bottom: 0px;
}
.messageFullCont .list-unstyled.users-list {
    margin-bottom: 0px;
}
#request table.dataTable tbody td:first-child {
    font-weight: 600;
}

.sndiscussion textarea.form-control {
    border: 1px solid #2dc1fe;
}
a.btn.btn-info.adddiscussedpoint {
    background: #3bb965;
    border: none;
    z-index: 3;
    position: relative;
    left: 7px;
}

input.btn.btn-success.report_download_btn {
   background: #6a0d0c !important;
}
input#meeting_start_time {
    border: 0px !important;
    border-radius: 5px 0px 0px 5px !important;
}

input#meeting_end_time {
    border: 0px !important;
    border-radius: 5px 0px 0px 5px !important;
}
.meetingDateDesign input {
    border-radius: 5px 0px 0px 5px !important;
    border: none !important;
}
.fade:not(.show) {
    opacity: 1;
}

.btn-info:not(:disabled):not(.disabled).active:focus, .btn-info:not(:disabled):not(.disabled):active:focus, .show>.btn-info.dropdown-toggle:focus {
    box-shadow: none;
}

.btn-info:not(:disabled):not(.disabled).active, .btn-info:not(:disabled):not(.disabled):active, .show>.btn-info.dropdown-toggle {background: #ff9f00;}

.btn-success:not(:disabled):not(.disabled).active:focus, .btn-success:not(:disabled):not(.disabled):active:focus, .show>.btn-success.dropdown-toggle:focus {
    box-shadow: none;
}

.btn-primary:not(:disabled):not(.disabled).active:focus, .btn-primary:not(:disabled):not(.disabled):active:focus, .show>.btn-primary.dropdown-toggle:focus {
    box-shadow: none;
    border: none;
}

.btn-primary.focus, .btn-primary:focus {
    box-shadow: none;
    border: none;
}

.Left_Panel .card-body {
    padding: 0px;
}

.Left_Panel {
    margin-top: -36px;
}

#home {
    margin-top: 0px;
}
.sideBarLeft label {
    margin-bottom: 1px;
}

.sideBarLeft .form-group {
    margin-bottom: 12px;
}


.createMeetingSch span.card-title {
    padding: 0px !important;
}


.createMeetingSch 
 a.btn {
    background: #ff9f00 !important;
}

.createMeetingSch i.fas.fa-plus {
    font-size: 9px !important;
}
.btn-primary:hover{
  border: none;
}
body[data-layout=horizontal] .page-content {
    
    padding-right: 0px !important;
}
i.fa.fa-trash.deleteAttendees {
    cursor: pointer;
}
/*.col-md-6.bht.sndiscussion .tooltip {
    width: 100px;
    padding: 0px !important;
   right:0px !important;
    left:420px !important;
}*/
@media (min-width: 768px)

{
  .col-md-6.bht.sndiscussion {
    flex: 0 0 51%;
    max-width: 51%;
  }
}
/*.addothernew {
    right: -45px;
    margin-left: 0px;
}
*/
i.fa.fa-trash.removedisscussionpoint {
    color: red;
}

i.fa.fa-plus-circle.addactionpoint {
    color: green;
}

.actionDelAdd {
    position: absolute;
    top: 22px;
    right: -70px;
}
.btn.btn-default.btn-sm.level-add.addothernew {
    padding: 0px;
    padding-right: 7px;
}
.actionDelAdd .tooltip {
    width: 155px;
    left: -112px !important;
    top: -34px !important;
}
.btn-primary {
    border: none;
}
.Left_Panel .card-body p {
    margin-bottom: 0px;
}
a.btn.btn-info.adddiscussedpoint:hover {
    background: #3bb965;
}


.snattendees{
    max-width:60px;
}
.actionendDiscus{
    max-width:100%;
}
textarea.actionendDiscus {
    /* width: 478px !important; */
   width:100%;
}

textarea.form-control.addpointerForaction {
    /* width: 478px !important; */
   width:100%;
}
i.text-success.fa.fa-edit.clickMom{
   color:green!important;
}

@media screen and (min-width: 1920px) {
   .snattendees {
      max-width: 100px;
   }
   .actionendDiscus {
      max-width: 100%;
   }
 }

.startTime span.input-group-text {
   line-height: 0px;
   height: 35px;
   border: 1px solid #eff2f7;
}
.meetingDateDesign span.input-group-text {
   line-height: 0px;
   height: 35px;
   border: 1px solid #eff2f7;
}
.startTime input {
   height: 35px;
   border: 1px solid white;
}
.meetingDateDesign input {
   height: 35px;
   border: 1px solid white !important;
}
body[data-layout=horizontal] .page-content {
   padding-bottom: 20px !important;
}
input.form-control {
   border: 1px solid #ced4da!important;
}
.select2-container--default .select2-selection--multiple .select2-selection__rendered {
   padding: 0px;
}
.select2-container--default .select2-search--inline .select2-search__field {
   padding: 0px 10px;
}
#discussion_1{
   padding-right: 18px;
}
.col-md-11.addpointerForaction {
   max-width: 100%;
   padding-right: 0px;
}
.plusnew, .trashnew{
   right: -27px!important;
}
a.btn.btn-info.adddiscussedpoint:hover {
    color: #fff!important;
}
body[data-layout=horizontal] .page-content {
    /* margin-top: 70px !important; */
    padding: calc(11px + 24px) calc(24px / 2) 60px calc(24px / 2)!important;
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
            <div class="container-fluid" style="max-width: 100% !important;">
               <!-- start page title -->
              
               <!-- end page title -->
               <div class="row">
                  <div class="col-md-9">
                     <div class="projectline  topspace-20" style="position: relative;">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h4 class="mb-0 font-size-18">Meeting Schedule</h4>
                            <div class="page-title-right">
                               <ol class="breadcrumb m-0">
                                  <li class="breadcrumb-item"><a href="<?= base_url('dashboard'); ?>">Home </a></li>
                                  <li class="breadcrumb-item active">Meeting Schedule</li>
                               </ol>
                            </div>
                        </div>
                        <hr class="Projecthr">
                     </div>
                     <div class="card ">
                        <div class="card-body">
                           <ul class="nav nav-tabs eventTabs" role="tablist">
                              <li class="nav-item" style="background-color: #D2DFFF;">
                                 <a class="nav-link active" data-toggle="tab" href="#upcoming">Upcoming </a>
                              </li>
                              <li class="nav-item" style="background-color: #D2DFFF;">
                                 <a class="nav-link" data-toggle="tab" href="#request">Past Meetings</a>
                              </li>
                           </ul>
                           <div class="tab-content">
                              <div id="upcoming" class=" tab-pane active">
                                 <table id="" class="datatable table table-striped table-bordered event_table_list project task_table_list">
                                    <thead class="bg-light">
                                       <tr>
                                          <th class="d-none">S.NO</th>
                                          <th class="text-center" style="width: 124px;">Meeting Title</th>
                                          <th class="text-center" style="width: 300px;">Date & Time</th>
                                          <th class="text-center">Meeting Agenda</th>
                                          <th class="text-center" width="15%">Presentation</th>
                                          <th class="text-center">Action</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php
                                       // Meeting schedules data
                                       if (isset($meeting_schedules) && !empty($meeting_schedules)) {
                                          $i = 1;
                                          foreach ($meeting_schedules as $meeting_schedule) {
                                             $date_now = date("Y-m-d H:i:s");
                                             $meeting_start_date_time = date('Y-m-d H:i:s', strtotime($meeting_schedule->meeting_date . ' ' . $meeting_schedule->meeting_end_time));
                                             if ($meeting_start_date_time >= $date_now) {
                                          ?>
                                                <tr>
                                                   <td class="d-none"><?= $i ?></td>
                                                   <th class="text-center"><a href="javascript:void(0)" data-toggle="modal" style="color:#6a0d0c;" data-target="#meeting_schedule_details<?= $i ?>"><?= $meeting_schedule->meeting_name ?></a></th>
                                                   <td class="text-center"><?= date('d/m/Y', strtotime($meeting_schedule->meeting_date)) . ' - ' . date('h:i A', strtotime($meeting_schedule->meeting_start_time)) . ' - ' . date('h:i A', strtotime($meeting_schedule->meeting_end_time)) ?></td>
                                                   <td class="text-center">
                                                      <ul class="list-inline actions_btn meeting_schedule_action<?= $i ?>">
                                                         <li style="padding: 2px 8px;border-radius: 4px;margin-right: 5px; margin-top:2px;cursor: pointer;">
                                                            <?php if ($meeting_schedule->upcoming_agenda == '0' || $meeting_schedule->upcoming_agenda == '') { ?>
                                                               <a href="javascript(0);" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-original-title="Create Meeting Agenda"><i class="fa fas fa-plus clickMeetingAgenda " data-id="<?= $meeting_schedule->meeting_schedule_id; ?>" data-meeting_title="<?= $meeting_schedule->meeting_name; ?>" data-meeting_date="<?= date('M j, Y', strtotime($meeting_schedule->meeting_date)) ?>, <?= date('h:i A', strtotime($meeting_schedule->meeting_start_time)); ?>" aria-hidden="true" title="Create Meeting Agenda"></i></a>
                                                            <?php } else { ?>
                                                               <a href="javascript(0);" class="m-1" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-original-title="View Meeting Agenda"><i class="fa fa-eye GetMeetingAgenda" data-id="<?= $meeting_schedule->meeting_schedule_id; ?>" data-meeting_title="<?= $meeting_schedule->meeting_name; ?>" data-meeting_date="<?= date('M j, Y', strtotime($meeting_schedule->meeting_date)) ?>, <?= date('h:i A', strtotime($meeting_schedule->meeting_start_time)); ?>" aria-hidden="true"></i></a>
                                                               <a href="javascript(0);" class="m-1" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-original-title="Edit Meeting Agenda"><i class="fa fa-edit editMeetingAgenda text-success" data-id="<?= $meeting_schedule->meeting_schedule_id; ?>" data-meeting_title="<?= $meeting_schedule->meeting_name; ?>" data-meeting_date="<?= date('M j, Y', strtotime($meeting_schedule->meeting_date)) ?>, <?= date('h:i A', strtotime($meeting_schedule->meeting_start_time)); ?>" aria-hidden="true"></i></a>
                                                            <?php } ?>
                                                         </li>
                                                      </ul>
                                                   </td>
                                                   <td class="text-center">
                                                      <?php if ($meeting_schedule->presentation_word == '') { ?>
                                                         <a href="javascript(0);" data-toggle="modal" data-target="#meeting_agenda2"><i class="fa fas fa-plus request_btn" data-id="<?= $meeting_schedule->meeting_schedule_id; ?>" data-meeting_title="<?= $meeting_schedule->meeting_name; ?>" data-meeting_date="<?= date('M j, Y', strtotime($meeting_schedule->meeting_date)); ?>, <?= date('h:i A', strtotime($meeting_schedule->meeting_start_time)); ?>" title="Upload Presentation" aria-hidden="true"></i></a>
                                                      <?php } else { ?>
                                                         <a href="javascript(0);" data-toggle="modal" data-target="#meeting_agenda2"> <i class="fa fas fa-plus request_btn" data-id="<?= $meeting_schedule->meeting_schedule_id; ?>" data-meeting_title="<?= $meeting_schedule->meeting_name; ?>" data-meeting_date="<?= date('M j, Y', strtotime($meeting_schedule->meeting_date)); ?>, <?= date('h:i A', strtotime($meeting_schedule->meeting_start_time)); ?>" title="Upload Presentation" aria-hidden="true"></i></a>
                                                         <br>
                                                         <?php
                                                         $presentation_file = explode(",", $meeting_schedule->presentation_word);
                                                         foreach ($presentation_file as $key => $value) {
                                                            $reqPresentationfileWithExtencion = substr(strrchr($value, '.'), 1);
                                                            if ($reqPresentationfileWithExtencion == 'pdf') {
                                                         ?>
                                                               <a title="<?php echo $value; ?>" class="m-1" href="<?= base_url('uploads/meeting_file/') . trim($value); ?>" target="_blank"><i class="fas fa-file-pdf text-danger"></i></a>
                                                            <?php } elseif ($reqPresentationfileWithExtencion == 'docx') { ?>
                                                               <a title="<?php echo $value; ?>" class="m-1" href="<?= base_url('uploads/meeting_file/' . $value . ''); ?>" download><i class="fas fa-file-word text-primary"></i></a>
                                                            <?php } elseif ($reqPresentationfileWithExtencion == 'ppt' || $reqPresentationfileWithExtencion == 'pptm' || $reqPresentationfileWithExtencion == 'pptx') { ?>
                                                               <!--href="https://view.officeapps.live.com/op/view.aspx?src=<?= base_url('uploads/meeting_file/') . trim($value); ?>" -->
                                                               <?php if ($reqPresentationfileWithExtencion == 'pptm') { ?>
                                                                  <a title="<?php echo $value; ?>" class="m-1" href="<?= base_url('uploads/meeting_file/' . $value . ''); ?>" download> <i class="fas fa-file-powerpoint text-warning"></i></a>
                                                               <?php } else { ?>
                                                                  <a href="javascript:void(0)" title="<?php echo $value; ?>" onclick="pptModalClick('https://view.officeapps.live.com/op/view.aspx?src=<?= base_url('uploads/meeting_file/') . trim($value); ?>')" class="m-1">
                                                                     <i class="fas fa-file-powerpoint text-warning "></i>
                                                                  </a>
                                                               <?php } ?>
                                                         <?php
                                                            }
                                                         }
                                                         ?>
                                                      <?php } ?>
                                                   </td>
                                                   <td class="text-center">
                                                      <ul class="list-inline actions_btn meeting_schedule_action<?= $i ?>">
                                                         <?php if ($meeting_schedule->status == 1) { ?>
                                                            <a href="javascript:void(0)" onclick="cancel_meeting('<?= $meeting_schedule->meeting_schedule_id ?>')">
                                                               <li class="list-inline-item btn text-danger"><i class="fa fa-trash-alt" title="Cancel"></i></li>
                                                            </a>
                                                            <a href="<?= base_url('dashboard/createmeetingschedule/' . $meeting_schedule->meeting_schedule_id) ?>">
                                                               <li class="list-inline-item btn text-success"><i class="fa fa-edit" title="Edit"></i></li>
                                                            </a>
                                                         <?php } else { ?>
                                                            <a href="javascript:void(0)">
                                                               <li class="list-inline-item cancelEventBtn">Cancelled</li>
                                                            </a>
                                                         <?php } ?>
                                                      </ul>
                                                   </td>
                                                </tr>
                                       <?php
                                             }
                                             $i++;
                                          }
                                       }
                                       ?>
                                       <?php
                                       if (isset($meeting_schedule_requests) && !empty($meeting_schedule_requests)) {
                                          $i = 1;
                                          foreach ($meeting_schedule_requests as $meeting_request) {


                                             $date_now = date("Y-m-d H:i:s");

                                             $meeting_start_date_time = date('Y-m-d H:i:s', strtotime($meeting_request->meeting_date . ' ' . $meeting_request->meeting_end_time));


                                             if ($meeting_start_date_time >= $date_now) {
                                       ?>
                                                <tr>
                                                   <td class="d-none"><?= $i ?></td>
                                                   <th class="text-center"><a href="javascript:void(0)" data-toggle="modal" data-target="#meeting_request_schedule_details<?= $i ?>"><?= $meeting_request->meeting_name ?></a></th>
                                                   <td class="text-center"><?= date('d/m/Y', strtotime($meeting_request->meeting_date)) . ' - ' . date('h:i A', strtotime($meeting_request->meeting_start_time)) . ' - ' . date('h:i A', strtotime($meeting_request->meeting_end_time)) ?></td>
                                                   <td class="text-center">
                                                      <ul class="list-inline actions_btn meeting_schedule_action<?= $i ?>">
                                                         <li style="padding: 2px 8px;border-radius: 4px;margin-right: 5px; margin-top:2px;cursor: pointer;">
                                                            <?php if ($meeting_request->upcoming_agenda == '0' || $meeting_request->upcoming_agenda == '') { ?>
                                                               <a href="javascript(0);" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-original-title="Create Meeting Agenda"><i class="fa fas fa-plus clickMeetingAgenda " data-id="<?= $meeting_request->meeting_schedule_id; ?>" data-meeting_title="<?= $meeting_request->meeting_name; ?>" data-meeting_date="<?= date('M j, Y', strtotime($meeting_request->meeting_date)) ?>, <?= date('h:i A', strtotime($meeting_request->meeting_start_time)); ?>" aria-hidden="true" title="Create Meeting Agenda"></i></a>
                                                            <?php } else { ?>
                                                               <a href="javascript(0);" class="m-1" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-original-title="View Meeting Agenda"><i class="fa fa-eye GetMeetingAgenda" data-id="<?= $meeting_request->meeting_schedule_id; ?>" data-meeting_title="<?= $meeting_request->meeting_name; ?>" data-meeting_date="<?= date('M j, Y', strtotime($meeting_request->meeting_date)) ?>, <?= date('h:i A', strtotime($meeting_request->meeting_start_time)); ?>" aria-hidden="true"></i></a>
                                                               <a href="javascript(0);" class="m-1" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-original-title="Edit Meeting Agenda"><i class="fa fa-edit editMeetingAgenda text-success" data-id="<?= $meeting_request->meeting_schedule_id; ?>" data-meeting_title="<?= $meeting_request->meeting_name; ?>" data-meeting_date="<?= date('M j, Y', strtotime($meeting_request->meeting_date)) ?>, <?= date('h:i A', strtotime($meeting_request->meeting_start_time)); ?>" aria-hidden="true"></i></a>
                                                            <?php } ?>
                                                         </li>
                                                      </ul>
                                                   </td>
                                                   <td class="text-center">
                                                      <?php if ($meeting_request->presentation_word == '') { ?>
                                                         <a href="javascript(0);" data-toggle="modal" data-target="#meeting_agenda2"><i class="fa fas fa-plus request_btn" data-id="<?= $meeting_request->meeting_schedule_id; ?>" data-meeting_title="<?= $meeting_request->meeting_name; ?>" data-meeting_date="<?= date('M j, Y', strtotime($meeting_request->meeting_date)); ?>, <?= date('h:i A', strtotime($meeting_request->meeting_start_time)); ?>" title="Upload Presentation" aria-hidden="true"></i></a>
                                                      <?php } else { ?>
                                                         <a href="javascript(0);" data-toggle="modal" data-target="#meeting_agenda2"> <i class="fa fas fa-plus request_btn" data-id="<?= $meeting_request->meeting_schedule_id; ?>" data-meeting_title="<?= $meeting_request->meeting_name; ?>" data-meeting_date="<?= date('M j, Y', strtotime($meeting_request->meeting_date)); ?>, <?= date('h:i A', strtotime($meeting_request->meeting_start_time)); ?>" title="Upload Presentation" aria-hidden="true"></i></a>
                                                         <br>
                                                         <?php
                                                         $presentation_file = explode(",", $meeting_request->presentation_word);
                                                         foreach ($presentation_file as $key => $value) {
                                                            $reqPresentationfileWithExtencion = substr(strrchr($value, '.'), 1);
                                                            if ($reqPresentationfileWithExtencion == 'pdf') {
                                                         ?>
                                                               <a title="<?php echo $value; ?>" class="m-1" href="<?= base_url('uploads/meeting_file/') . trim($value); ?>" target="_blank"><i class="fas fa-file-pdf text-danger"></i></a>
                                                            <?php } elseif ($reqPresentationfileWithExtencion == 'docx') { ?>
                                                               <a title="<?php echo $value; ?>" class="m-1" href="<?= base_url('uploads/meeting_file/' . $value . ''); ?>" download><i class="fas fa-file-word text-primary"></i></a>
                                                            <?php } elseif ($reqPresentationfileWithExtencion == 'ppt' || $reqPresentationfileWithExtencion == 'pptm' || $reqPresentationfileWithExtencion == 'pptx') { ?>
                                                               <?php if ($reqPresentationfileWithExtencion == 'pptm') { ?>
                                                                  <a title="<?php echo $value; ?>" class="m-1" href="<?= base_url('uploads/meeting_file/' . $value . ''); ?>" download> <i class="fas fa-file-powerpoint text-warning"></i></a>
                                                               <?php } else { ?>
                                                                  <a href="javascript:void(0)" title="<?php echo $value; ?>" onclick="pptModalClick('https://view.officeapps.live.com/op/view.aspx?src=<?= base_url('uploads/meeting_file/') . trim($value); ?>')" class="m-1">
                                                                     <i class="fas fa-file-powerpoint text-warning "></i>
                                                                  </a>
                                                               <?php } ?>
                                                         <?php
                                                            }
                                                         }
                                                         ?>
                                                      <?php } ?>
                                                   </td>
                                                   <td class="text-center">
                                                      <ul class="list-inline actions_btn meeting_request_action<?= $i ?>">
                                                         <?php if ($meeting_request->meeting_schedule_status == 0) { ?>
                                                            <a href="javascript:void(0)">
                                                               <li class="list-inline-item cancelEventBtn">Meeting is Cancelled</li>
                                                            </a>
                                                            <?php
                                                         } else {

                                                            if ($meeting_request->status == 0) {
                                                            ?>
                                                               <!-- Accept Meeting -->
                                                               <a href="javascript:void(0)" onclick="approve_meeting('<?= $meeting_request->meeting_schedule_user_id ?>')" data-id="<?= $meeting_request->meeting_schedule_user_id ?>">
                                                                  <li class="list-inline-item btn text-success"><i class="fa fa-check" title="Accept"></i></li>
                                                               </a>
                                                               <!-- May Be Meeting 1-->
                                                               <a href="javascript:void(0)" onclick="maybe_meeting('<?= $meeting_request->meeting_schedule_user_id ?>')" data-id="<?= $meeting_request->meeting_schedule_user_id ?>">
                                                                  <li class="list-inline-item btn text-warning"><i class="fa fa-question" title="Tentative‍"></i></li>
                                                               </a>
                                                               <!-- Reject Meeting -->
                                                               <a href="javascript:void(0)" onclick="reject_meeting('<?= $meeting_request->meeting_schedule_user_id ?>')" data-id="<?= $meeting_request->meeting_schedule_user_id ?>">
                                                                  <li class="list-inline-item  btn text-danger"><i class="fa fa-times" title="Decline"></i></li>
                                                               </a>
                                                            <?php } elseif ($meeting_request->status == 1) { ?>
                                                               <!-- Accept Meeting -->
                                                               <a href="javascript:void(0)">
                                                                  <li class="list-inline-item approveEventBtn">Accepted</li>
                                                               </a>
                                                               <!-- May Be Meeting -->
                                                               <a href="javascript:void(0)" onclick="maybe_meeting('<?= $meeting_request->meeting_schedule_user_id ?>')" data-id="<?= $meeting_request->meeting_schedule_user_id ?>">
                                                                  <li class="list-inline-item btn text-warning"><i class="fa fa-question" title="may be"></i></li>
                                                               </a>
                                                               <!-- Reject Meeting -->
                                                               <a href="javascript:void(0)" onclick="reject_meeting('<?= $meeting_request->meeting_schedule_user_id ?>')" data-id="<?= $meeting_request->meeting_schedule_user_id ?>">
                                                                  <li class="list-inline-item  btn text-danger"><i class="fa fa-times" title="No"></i></li>
                                                               </a>
                                                            <?php } elseif ($meeting_request->status == 2) { ?>
                                                               <!-- Reject Meeting -->
                                                               <a href="javascript:void(0)">
                                                                  <li class="list-inline-item  rejectEventBtn">Rejected</li>
                                                               </a>
                                                               <!-- Accept Meeting -->
                                                               <a href="javascript:void(0)" onclick="approve_meeting('<?= $meeting_request->meeting_schedule_user_id ?>')" data-id="<?= $meeting_request->meeting_schedule_user_id ?>">
                                                                  <li class="list-inline-item btn text-success"><i class="fa fa-check" title="Accept"></i></li>
                                                               </a>
                                                               <!-- May Be Meeting -->
                                                               <a href="javascript:void(0)" onclick="maybe_meeting('<?= $meeting_request->meeting_schedule_user_id ?>')" data-id="<?= $meeting_request->meeting_schedule_user_id ?>">
                                                                  <li class="list-inline-item btn text-warning"><i class="fa fa-question" title="Tentative‍"></i></li>
                                                               </a>
                                                            <?php } else { ?>
                                                               <!-- May Be Meeting -->
                                                               <a href="javascript:void(0)">
                                                                  <li class="list-inline-item btn btn-warning">Not Sure</li>
                                                               </a>
                                                               <!-- Accept Meeting -->
                                                               <a href="javascript:void(0)" onclick="approve_meeting('<?= $meeting_request->meeting_schedule_user_id ?>')" data-id="<?= $meeting_request->meeting_schedule_user_id ?>">
                                                                  <li class="list-inline-item btn text-success"><i class="fa fa-check" title="Accept"></i></li>
                                                               </a>
                                                               <!-- Reject Meeting -->
                                                               <a href="javascript:void(0)" onclick="reject_meeting('<?= $meeting_request->meeting_schedule_user_id ?>')" data-id="<?= $meeting_request->meeting_schedule_user_id ?>">
                                                                  <li class="list-inline-item  btn text-danger"><i class="fa fa-times" title="Decline"></i></li>
                                                               </a>
                                                         <?php
                                                            }
                                                         }
                                                         ?>
                                                      </ul>
                                                   </td>
                                                </tr>
                                       <?php
                                             }
                                             $i++;
                                          }
                                       }
                                       ?>
                                    </tbody>
                                 </table>
                              </div>
                              <div id="request" class="tab-pane fade">
                                 <table id="example" class="display dataTable no-footer task_table_list" style="width:100%">
                                    <thead>
                                       <tr>
                                          <th style="width: 80px !important;">Meeting Title</th>
                                          <th style="width: 200px;text-align: center;">Date & Time</th>
                                          <th style="text-align: center;width:158px;">View Meeting Agenda/Presentation</th>
                                          <th class="text-center" style="width:60px;">MoM</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php
                                       // Meeting schedules data
                                       if (isset($meeting_schedules) && !empty($meeting_schedules)) {
                                          $i = 1;
                                          foreach ($meeting_schedules as $meeting_schedule) {
                                             $date_now = date("Y-m-d H:i:s");
                                             $meeting_start_date_time = date('Y-m-d H:i:s', strtotime($meeting_schedule->meeting_date . ' ' . $meeting_schedule->meeting_end_time));
                                             if ($meeting_start_date_time >= $date_now) {
                                       ?>
                                             <?php } else { ?>
                                                <tr>
                                                   <td>
                                                      <a href="javascript:void(0)" data-toggle="modal" data-target="#meeting_schedule_details<?= $i ?>" style="color:#6a0d0c;">
                                                         <?= $meeting_schedule->meeting_name ?>
                                                      </a>
                                                   </td>
                                                   <td class="text-center"><?= date('d/m/Y', strtotime($meeting_schedule->meeting_date)) . '  ' . date('h:i A', strtotime($meeting_schedule->meeting_start_time)) . ' - ' . date('h:i A', strtotime($meeting_schedule->meeting_end_time)) ?></td>
                                                   <!-- test -->
                                                   <td class="text-center">
                                                      <ul class="list-inline actions_btn meeting_schedule_action<?= $i ?>">
                                                         <!--<a href="javascript:void(0)"><li class="list-inline-item btn btn-secondary">Meeting is Over</li></a>-->
                                                         <!--<li><i class="fa fa-upload  request_btn_all" data-allid="<?= $meeting_schedule->meeting_schedule_id; ?>" title="Upload File" color_green" ></i></li>-->
                                                         <li style="padding: 2px 8px;border-radius: 4px;cursor: pointer;" class="m-0">
                                                            <a href="javascript(0);" class="m-1" data-toggle="modal" title="View Meeting Agenda"><i class="fa fa-eye GetMeetingAgenda" data-id="<?= $meeting_schedule->meeting_schedule_id; ?>" data-meeting_title="<?= $meeting_schedule->meeting_name; ?>" data-meeting_date="<?= $meeting_schedule->meeting_date; ?> <?= date('h:i A', strtotime($meeting_schedule->meeting_start_time)); ?>" aria-hidden="true"></i></a>
                                                            <br>
                                                            <?php
                                                            $presentation_file = explode(",", $meeting_schedule->presentation_word);
                                                            foreach ($presentation_file as $key => $value) {
                                                               $reqPresentationfileWithExtencion = substr(strrchr($value, '.'), 1);
                                                               if ($reqPresentationfileWithExtencion == 'pdf') {
                                                            ?>
                                                                  <a title="<?php echo $value; ?>" class="m-1" href="<?= base_url('uploads/meeting_file/') . trim($value); ?>" target="_blank"><i class="fas fa-file-pdf text-danger"></i></a>
                                                               <?php } elseif ($reqPresentationfileWithExtencion == 'docx') { ?>
                                                                  <a title="<?php echo $value; ?>" class="m-1" href="<?= base_url('uploads/meeting_file/' . $value . ''); ?>" download><i class="fas fa-file-word text-primary"></i></a>
                                                               <?php } elseif ($reqPresentationfileWithExtencion == 'ppt' || $reqPresentationfileWithExtencion == 'pptm' || $reqPresentationfileWithExtencion == 'pptx') { ?>
                                                                  <?php if ($reqPresentationfileWithExtencion == 'pptm') { ?>
                                                                     <a title="<?php echo $value; ?>" class="m-1" href="<?= base_url('uploads/meeting_file/' . $value . ''); ?>" download> <i class="fas fa-file-powerpoint text-warning"></i></a>
                                                                  <?php } else { ?>
                                                                     <a href="javascript:void(0)" title="<?php echo $value; ?>" onclick="pptModalClick('https://view.officeapps.live.com/op/view.aspx?src=<?= base_url('uploads/meeting_file/') . trim($value); ?>')" class="m-1">
                                                                        <i class="fas fa-file-powerpoint text-warning "></i>
                                                                     </a>
                                                                  <?php } ?>
                                                            <?php
                                                               }
                                                            }
                                                            ?>
                                                         </li>
                                                      </ul>
                                                   </td>
                                                   <td class="text-center">
                                                      <a href="javascript(0);" data-toggle="modal" data-target="#meeting_agenda2"> <i class=" text-success fa fa-edit clickMom" data-id="<?= $meeting_schedule->meeting_schedule_id; ?>" data-meeting_title="<?= $meeting_schedule->meeting_name; ?>" data-meeting_date="<?= date('M j, Y', strtotime($meeting_schedule->meeting_date)); ?>, <?= date('h:i A', strtotime($meeting_schedule->meeting_start_time)); ?>" title="Edit MoM" aria-hidden="true"></i></a>
                                                      <?php if ($meeting_schedule->mom_file == '1') { ?>
                                                         <!--<a href="<?php echo base_url('dashboard/mompdf/'); ?><?= $meeting_schedule->meeting_schedule_id; ?>" ><i title="<?= $meeting_schedule->meeting_name; ?>"  class="fas fa-file-pdf text-danger" aria-hidden="true"></i></a>-->
                                                      <?php } ?>
                                                   </td>
                                                </tr>
                                       <?php
                                             }
                                             $i++;
                                          }
                                       }
                                       ?>
                                       <?php
                                       // Meeting schedules data
                                       if (isset($meeting_schedule_requests) && !empty($meeting_schedule_requests)) {
                                          $i = 1;
                                          foreach ($meeting_schedule_requests as $meeting_schedule) {
                                             $date_now = date("Y-m-d H:i:s");
                                             $meeting_start_date_time = date('Y-m-d H:i:s', strtotime($meeting_schedule->meeting_date . ' ' . $meeting_schedule->meeting_end_time));
                                             if ($meeting_start_date_time >= $date_now) {
                                       ?>
                                             <?php } else { ?>
                                                <tr>
                                                   <td>
                                                      <a style="color:#6a0d0c!important;" href="javascript:void(0)" data-toggle="modal" style="color:#6a0d0c!important;" data-target="#meeting_schedule_details<?= $i ?>">
                                                         <?= $meeting_schedule->meeting_name ?>
                                                      </a>
                                                   </td>
                                                   <td class="text-center"><?= date('d/m/Y', strtotime($meeting_schedule->meeting_date)) . ' - ' . date('h:i A', strtotime($meeting_schedule->meeting_start_time)) . ' - ' . date('h:i A', strtotime($meeting_schedule->meeting_end_time)) ?></td>
                                                   <!-- test -->
                                                   <td class="text-center">
                                                      <ul class="list-inline actions_btn meeting_schedule_action<?= $i ?>">
                                                         <!--<a href="javascript:void(0)"><li class="list-inline-item btn btn-secondary">Meeting is Over</li></a>-->
                                                         <!--<li><i class="fa fa-upload  request_btn_all" data-allid="<?= $meeting_schedule->meeting_schedule_id; ?>" title="Upload File" color_green" ></i></li>-->
                                                         <li style="padding: 2px 8px;border-radius: 4px;cursor: pointer;" class="m-0">
                                                            <a href="javascript(0);" class="m-1" data-toggle="modal" title="View Meeting Agenda"><i class="fa fa-eye GetMeetingAgenda" data-id="<?= $meeting_schedule->meeting_schedule_id; ?>" data-meeting_title="<?= $meeting_schedule->meeting_name; ?>" data-meeting_date="<?= $meeting_schedule->meeting_date; ?> <?= date('h:i A', strtotime($meeting_schedule->meeting_start_time)); ?>" aria-hidden="true"></i></a>
                                                            <br>
                                                            <?php
                                                            $presentation_file = explode(",", $meeting_schedule->presentation_word);
                                                            foreach ($presentation_file as $key => $value) {
                                                               $reqPresentationfileWithExtencion = substr(strrchr($value, '.'), 1);
                                                               if ($reqPresentationfileWithExtencion == 'pdf') {
                                                            ?>
                                                                  <a title="<?php echo $value; ?>" class="m-1" href="<?= base_url('uploads/meeting_file/') . trim($value); ?>" target="_blank"><i class="fas fa-file-pdf text-danger"></i></a>
                                                               <?php } elseif ($reqPresentationfileWithExtencion == 'docx') { ?>
                                                                  <a title="<?php echo $value; ?>" class="m-1" href="<?= base_url('uploads/meeting_file/' . $value . ''); ?>" download><i class="fas fa-file-word text-primary"></i></a>
                                                               <?php } elseif ($reqPresentationfileWithExtencion == 'ppt' || $reqPresentationfileWithExtencion == 'pptm' || $reqPresentationfileWithExtencion == 'pptx') { ?>
                                                                  <?php if ($reqPresentationfileWithExtencion == 'pptm') { ?>
                                                                     <a title="<?php echo $value; ?>" class="m-1" href="<?= base_url('uploads/meeting_file/' . $value . ''); ?>" download> <i class="fas fa-file-powerpoint text-warning"></i></a>
                                                                  <?php } else { ?>
                                                                     <a href="javascript:void(0)" title="<?php echo $value; ?>" onclick="pptModalClick('https://view.officeapps.live.com/op/view.aspx?src=<?= base_url('uploads/meeting_file/') . trim($value); ?>')" class="m-1">
                                                                        <i class="fas fa-file-powerpoint text-warning "></i>
                                                                     </a>
                                                                  <?php } ?>
                                                            <?php
                                                               }
                                                            }
                                                            ?>
                                                         </li>
                                                      </ul>
                                                   </td>
                                                   <td class="text-center">
                                                      <a href="javascript(0);" data-toggle="modal" data-target="#meeting_agenda2"> <i class=" text-success fa fa-edit clickMom" data-id="<?= $meeting_schedule->meeting_schedule_id; ?>" data-meeting_title="<?= $meeting_schedule->meeting_name; ?>" data-meeting_date="<?= date('M j, Y', strtotime($meeting_schedule->meeting_date)); ?>, <?= date('h:i A', strtotime($meeting_schedule->meeting_start_time)); ?>" title="Edit MoM" aria-hidden="true"></i></a>
                                                      <?php if ($meeting_schedule->mom_file == '1') { ?>
                                                         <!--<a href="<?php echo base_url('dashboard/mompdf/'); ?><?= $meeting_schedule->meeting_schedule_id; ?>" ><i title="<?= $meeting_schedule->meeting_name; ?>"  class="fas fa-file-pdf text-danger" aria-hidden="true"></i></a>-->
                                                      <?php } ?>
                                                   </td>
                                                </tr>
                                       <?php
                                             }
                                             $i++;
                                          }
                                       }
                                       ?>
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                           <!-- </div> -->
                           <!-- <h4> Schedule List</h4> -->
                        </div>
                     </div>
                  </div>
                  <div class="col-md-3 Left_Panel">
                     <div class="">
                        <div class="card-body mt-3">
                           <?php if (!empty($this->session->flashdata('message'))) { ?>
                              <p class="alert alert-primary alert-dismissable" role="alert">
                              <?php
                              echo $this->session->flashdata('message'); unset($_SESSION['message']);
                           }
                              ?>
                              </p>
                              
                              <div class="container">
                                <div class="mb-2 createMeetingSch mt-3">
                                 <span class="card-title display-4 "><?= (!empty($edit_meeting_schedule)) ? 'Update meeting invite' : 'Create a new meeting invite' ?></span>
                                 <?php if (!empty($edit_meeting_schedule)) { ?>
                                    <a class="btn btn-success btn-sm " title="Create Meeting"  href="<?= base_url('dashboard/createmeetingschedule'); ?>"><i class="fas fa-plus"></i> Create meeting</a>
                                 <?php } ?>
                              </div>
                                 <div class="tab-content">
                                    <div id="home" class="tab-pane active sideBarLeft">
                                       <div class="">
                                          <form id="agency_form" class="outer-repeater float-none" action="<?= base_url('dashboard/insertMeetingSchedule'); ?>" method="POST" onsubmit="return validateForm()">
                                             <?php if (!empty($edit_meeting_schedule)) { ?>
                                                <input type="hidden" name="meeting_schedule_id" value="<?= @$edit_meeting_schedule->meeting_schedule_id; ?>">
                                             <?php } ?>
                                             <div class="row" style="width: 100%;margin:0px;">
                                                <div class="col-md-12 form-group ">
                                                   <label for="event-name">Meeting Title</label>
                                                   <input type="text" class="form-control" placeholder="Meeting Title" id="meeting_name" name="meeting_name" onkeyup="leftTrim(this)" value="<?php
                                                                                                                                                                                             if (!empty($edit_meeting_schedule)) {
                                                                                                                                                                                                echo @$edit_meeting_schedule->meeting_name;
                                                                                                                                                                                             }
                                                                                                                                                                                             ?>">
                                                   <span id="error_meeting_name" class="text-danger"></span>
                                                </div>
                                                <div class="col-md-12 form-group ">
                                                   <label for="">Attendees</label>
                                                   <div class=" input-group">
                                                      <select class="js-select2 form-control" name="user_id[]" id="user_id" multiple="multiple">
                                                         <?php
                                                         if (isset($user_list) && !empty($user_list)) {
                                                            foreach ($user_list as $user) {
                                                         ?>
                                                               <option value="<?= $user->user_id; ?>" <?php
                                                                                                      if (!empty($edit_meeting_schedule->edit_meeting_requested_users)) {

                                                                                                         foreach ($edit_meeting_schedule->edit_meeting_requested_users as $key => $value) {
                                                                                                            if ($user->user_id == $value->user_id)
                                                                                                               echo 'selected';
                                                                                                         }
                                                                                                      }
                                                                                                      ?>>
                                                                  <?= $user->user_full_name; ?>
                                                               </option>
                                                         <?php
                                                            }
                                                         }
                                                         ?>
                                                      </select>
                                                      <span id="error_user_id" class="text-danger"></span>
                                                   </div>
                                                </div>
                                                <div class="col-md-12 form-group  meetingDateDesign">
                                                   <label>Meeting Date: </label>
                                                   <div class="input-group">
                                                      <input type="text" class="form-control" placeholder="dd-mm-yyyy" data-date-format="dd-mm-yyyy" data-provide="datepicker" data-date-autoclose="true" value="<?php
                                                                                                                                                                                                                  if (!empty($edit_meeting_schedule)) {
                                                                                                                                                                                                                     echo date('d-m-Y', strtotime($edit_meeting_schedule->meeting_date));
                                                                                                                                                                                                                  }
                                                                                                                                                                                                                  ?>" id="meeting_date" name="meeting_date" readonly>
                                                      <div class="input-group-append">
                                                         <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                                                      </div>
                                                   </div>
                                                   <span id="error_meeting_date" class="text-danger"></span>
                                                </div>
                                                <div class="col-md-6 form-group  startTime" style="padding-right: 5px;">
                                                   <label>Start Time(IST): </label>
                                                   <div class="input-group">
                                                      <input type="text" class="form-control" data-provide="timepicker" value="<?php
                                                                                                                                 if (!empty($edit_meeting_schedule)) {
                                                                                                                                    echo date('g:i A', strtotime($edit_meeting_schedule->meeting_start_time));
                                                                                                                                 }
                                                                                                                                 ?>" id="meeting_start_time" name="meeting_start_time">
                                                      <div class="input-group-append">
                                                         <span class="input-group-text"><i class="mdi mdi-clock-outline"></i></span>
                                                      </div>
                                                      <span id="error_meeting_start_time" class="text-danger"></span>
                                                   </div>
                                                </div>
                                                <div class="col-md-6 form-group  startTime" style="padding-left: 5px;">
                                                   <label>End Time(IST): </label>
                                                   <div class="input-group">
                                                      <input type="text" class="form-control" data-provide="timepicker" value="<?php
                                                                                                                                 if (!empty($edit_meeting_schedule)) {
                                                                                                                                    echo date('g:i A', strtotime($edit_meeting_schedule->meeting_end_time));
                                                                                                                                 }
                                                                                                                                 ?>" id="meeting_end_time" name="meeting_end_time">
                                                      <div class="input-group-append">
                                                         <span class="input-group-text"><i class="mdi mdi-clock-outline"></i></span>
                                                      </div>
                                                      <span id="error_meeting_end_time" class="text-danger"></span>
                                                   </div>
                                                </div>
                                                <div class="col-md-12 form-group ">
                                                   <label for="event-name">Meeting Location/Link</label>
                                                   <input type="text" class="form-control" placeholder="Meeting Location/Link" onkeyup="leftTrim(this)" value="<?php
                                                                                                                                                               if (!empty($edit_meeting_schedule)) {
                                                                                                                                                                  echo $edit_meeting_schedule->meeting_location;
                                                                                                                                                               }
                                                                                                                                                               ?>" id="meeting_location" name="meeting_location">
                                                   <span id="error_meeting_location" class="text-danger"></span>
                                                </div>
                                                <div class="col-md-12 form-group ">
                                                   <label for="event-name">Description</label>
                                                   <textarea placeholder="Meeting Description" class="form-control" rows="4" id="meeting_comment" name="meeting_comment" onkeyup="leftTrim(this)"><?php
                                                                                                                                                                                                   if (!empty($edit_meeting_schedule)) {
                                                                                                                                                                                                      echo $edit_meeting_schedule->meeting_comment;
                                                                                                                                                                                                   }
                                                                                                                                                                                                   ?></textarea>
                                                   <span id="error_meeting_comment" class="text-danger"></span>
                                                </div>
                                                <div class="col-md-12 text-center mb-4">
                                                   <div class="addEventBtn">
                                                      <input title="Click to create a new meeting invite" class="btn btn-primary w-50" name="meeting_submit" type="submit" value="<?= (!empty($edit_meeting_schedule)) ? 'Update' : 'Add' ?>">
                                                   </div>
                                                </div>
                                             </div>
                                          </form>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- end row -->
               <!-- End Page-content -->
               <?php $this->load->view('common/dashfooter'); ?>
            </div>
            <!-- end main content-->
         </div>
      </div>
      <!-- END layout-wrapper -->
      <!-- JAVASCRIPT -->
      <?php $this->load->view('common/dashfoot'); ?>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.9.4/jquery.dataTables.min.js"></script>
      <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
      <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.9.0/moment-with-locales.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
      <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/js/bootstrap-datepicker.js"></script> -->
      <!-- bhavika js -->
      <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
      <script src="<?= base_url('assets/public/js/bootstrap-timepicker.min.js'); ?>"></script>
      <script src="<?= base_url('assets/public/js/select2.min.js'); ?>"></script>
      <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
      <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
      <!-- Init js -->
      <!--meeting schedule detail modal -->
      <?php
      if (isset($meeting_schedules) && !empty($meeting_schedules)) {
         $i = 1;
         foreach ($meeting_schedules as $meeting_schedule) {
      ?>
            <div id="meeting_schedule_details<?= $i ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
               <div class="modal-dialog modal-md">
                  <div class="modal-content">
                     <div class="modal-header">
                        <h5><?= $meeting_schedule->meeting_name ?></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                           <span aria-hidden="true">&times;</span>
                        </button>
                     </div>
                     <div class="modal-body">
                        <div class="messageFullCont">
                           <p><strong>Time:</strong> <span> <?= date('d-m-Y', strtotime($meeting_schedule->meeting_date)) . ' ' . date('h:i A', strtotime($meeting_schedule->meeting_start_time)) . ' - ' . date('h:i A', strtotime($meeting_schedule->meeting_end_time)) ?></span></p>
                           <p><strong>Link/Location:</strong> <span> <a target="_blank" href="<?= $meeting_schedule->meeting_location ?>"><?= $meeting_schedule->meeting_location ?></a></span></p>
                           <p><strong>Message: </strong><?= $meeting_schedule->meeting_comment ?></p>
                           <h5>Attendees</h5>
                           <ul class="list-unstyled users-list">
                              <!-- Meeting Organizer -->
                              <li>
                                 <div class="d-inline-flex">
                                    <div class="imgblock d-inline-block">
                                       <img onerror="this.onerror=null;this.src='https://www.aiyd.org/wp-content/uploads/2016/09/no-image-icon-hi-1.png';" src="<?= base_url(PROFILE_IMAGE . '/' . $meeting_schedule->meeting_user_image) ?>" class="rounded" height="30" width="30">
                                       <i class="btn-success fa fa-check"></i>
                                    </div>
                                    <div class="detailblock d-inline-block">
                                       <h6><?= $meeting_schedule->meeting_organizer_name ?></h6>
                                       <span>Organiser</span>
                                    </div>
                                 </div>
                              </li>
                              <!-- Meeting Attendies -->
                              <?php
                              $y = 1;
                              foreach ($meeting_schedule->meeting_requested_users as $key => $value) {
                              ?>
                                 <li>
                                    <div class="d-inline-flex">
                                       <div class="imgblock d-inline-block">
                                          <img onerror="this.onerror=null;this.src='https://www.aiyd.org/wp-content/uploads/2016/09/no-image-icon-hi-1.png';" src="<?= base_url(PROFILE_IMAGE . '/' . $value->user_image) ?>" class="rounded" height="30" width="30">
                                          <?php
                                          if ($value->status == 1) {
                                             echo '<i class="btn-success fa fa-check"></i>';
                                          } elseif ($value->status == 2) {
                                             echo '<i class="btn-danger fa fa-times"></i>';
                                          } elseif ($value->status == 3) {
                                             echo '<i class="btn-warning fa fa-question"></i>';
                                          } else {
                                          }
                                          ?>
                                       </div>
                                       <div class="detailblock d-inline-block">
                                          <h6><?= $value->user_full_name ?></h6>
                                       </div>
                                    </div>
                                 </li>
                              <?php
                                 $y++;
                              }
                              ?>
                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
      <?php
            $i++;
         }
      }
      ?>
      <!-- requested meeting schedule detail modal -->
      <?php
      if (isset($meeting_schedule_requests) && !empty($meeting_schedule_requests)) {
         $i = 1;
         foreach ($meeting_schedule_requests as $meeting_request) {
      ?>
            <div id="meeting_request_schedule_details<?= $i ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
               <div class="modal-dialog modal-md">
                  <div class="modal-content">
                     <div class="modal-header">
                        <h5><?= $meeting_request->meeting_name ?></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                           <span aria-hidden="true">&times;</span>
                        </button>
                     </div>
                     <div class="modal-body">
                        <div class="messageFullCont">
                           <p><strong>Time:</strong> <span> <?= date('d-m-Y', strtotime($meeting_request->meeting_date)) . ' ' . date('h:i A', strtotime($meeting_request->meeting_start_time)) . ' - ' . date('h:i A', strtotime($meeting_request->meeting_end_time)) ?></span></p>
                           <p><strong>Link/Location:</strong> <span> <a target="_blank" href="<?= $meeting_request->meeting_location ?>"><?= $meeting_request->meeting_location ?></a></span></p>
                           <p><strong>Message: </strong><?= $meeting_request->meeting_comment ?></p>
                           <h5>Attendees</h5>
                           <ul class="list-unstyled users-list">
                              <!-- Meeting Organizer -->
                              <li>
                                 <div class="d-inline-flex">
                                    <div class="imgblock d-inline-block">
                                       <img onerror="this.onerror=null;this.src='https://www.aiyd.org/wp-content/uploads/2016/09/no-image-icon-hi-1.png';" src="<?= base_url(PROFILE_IMAGE . '/' . $meeting_request->meeting_user_image) ?>" class="rounded" height="30" width="30">
                                       <i class="btn-success fa fa-check"></i>
                                    </div>
                                    <div class="detailblock d-inline-block">
                                       <h6><?= $meeting_request->meeting_organizer_name ?></h6>
                                       <span>Organiser</span>
                                    </div>
                                 </div>
                              </li>
                              <!-- Meeting Attendies -->
                              <?php
                              $y = 1;
                              foreach ($meeting_request->meeting_requested_users as $key => $value) {
                              ?>
                                 <li>
                                    <div class="d-inline-flex">
                                       <div class="imgblock d-inline-block">
                                          <img onerror="this.onerror=null;this.src='https://www.aiyd.org/wp-content/uploads/2016/09/no-image-icon-hi-1.png';" src="<?= base_url(PROFILE_IMAGE . '/' . $value->user_image) ?>" class="rounded" height="30" width="30">
                                          <?php
                                          if ($value->status == 1) {
                                             echo '<i class="btn-success fa fa-check"></i>';
                                          } elseif ($value->status == 2) {
                                             echo '<i class="btn-danger fa fa-times"></i>';
                                          } elseif ($value->status == 3) {
                                             echo '<i class="btn-warning fa fa-question"></i>';
                                          } else {
                                          }
                                          ?>
                                       </div>
                                       <div class="detailblock d-inline-block">
                                          <h6><?= $value->user_full_name ?></h6>
                                       </div>
                                    </div>
                                 </li>
                              <?php
                                 $y++;
                              }
                              ?>
                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
      <?php
            $i++;
         }
      }
      ?>
      <div class="modal" id="upload_section" role="dialog">
         <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
               <div class="modal-header">
                  <h4>Upload file for meeting </h4>
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
               </div>
               <div class="modal-body">
                  <span id="msg_mom_pdf"></span>
                  <form action="javascript:(0);" id="allMeetingForm" enctype="multipart/form-data">
                     <input type="hidden" value="" id="allsceduleId" name="scedule_upcoming_id">
                     <div class="row">
                        <div class="col-md-12 col-sm-12">
                           <span class="card-title display-4 mb-4">MoM</span>
                           <div class="row mt">
                              <div class="col-md-12">
                                 <input type="file" id="mom_pdf" name="mom_pdf">
                                 <label for="mom_pdf">Only pdf,ppt,word</label>
                              </div>
                           </div>
                        </div>
                     </div>
                     <hr>
                     <div class="row">
                        <div class="col-md-12 col-sm-12">
                           <span class="card-title display-4 mb-4">Presentation</span>
                           <div class="row mt">
                              <div class="col-md-12">
                                 <input type="file" id="presentation_word" name="presentation_word" class="dropify" />
                                 <label for="myfile">Only pdf,ppt,word</label>
                                 <span id="error_presentation_word"></span>
                              </div>
                           </div>
                        </div>
                     </div>
                     <hr>
                     <div class="row">
                        <div class="col-md-12 col-sm-12" style="text-align: center;">
                           <input type="submit" name="submit" value="Upload">
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
      <div class="modal" id="upload_upcoming" role="dialog">
         <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
               <div class="modal-header">
                  <div class="row" style="width: 100%;">
                     <div class="col-md-6">
                        <h4 class="" style="float: left">Upload Presentation </h4>
                     </div>
                     <div class="col-md-6">
                        <h4 style="text-align:right;" class="get_upcoming_file_title"></h4>
                        <br>
                        <p style="color: white;    text-align: right;margin-top: -20px;" class="get_upcoming_file_date"></p>
                     </div>
                  </div>
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
               </div>
               <div class="modal-body" id="presentationDataById">
               </div>
            </div>
         </div>
      </div>
      <div class="modal" id="ppt_modal" role="dialog">
         <div class="modal-dialog" style="max-width:965px!important;">
            <!-- Modal content-->
            <div class="modal-content">
               <div class="">
                  <a href="javascript:void(0)" class="btn" id="downloadSlide" style="color: black; opacity: 1; position: absolute; right: 22px; z-index: 99999 !important; top: -9px; background: white; width: 28px; height: 28px; border-radius: 50%;" download><i class="fa fa-download" style="position: absolute; top: 6px; left: 6px; font-size: 13px"></i></a>
                  <button type="button" class="close" data-dismiss="modal" style=" 
                     color: black;
                     opacity: 1;
                     position: absolute;
                     right: -12px;
                     z-index: 99999 !important;
                     top: -9px;
                     background: white;
                     width: 28px;
                     height: 28px;
                     border-radius: 50%;">&times;</button>
               </div>
               <iframe id="iframeid" height="570px" width="965px" title="description"></iframe>
               </style>
            </div>
         </div>
      </div>
      <!-- meeting agenda -->
      <div class="modal" id="meeting_agenda1" role="dialog">
         <div class="modal-dialog" style="max-width: 800px!important;">
            <!-- Modal content-->
            <div class="modal-content">
               <div class="modal-header" style="height: 69px;">
                  <div class="row" style="width: 100%;">
                     <div class="col-md-6">
                        <h4 class="">Meeting Agenda</h4>
                     </div>
                     <div class="col-md-6">
                        <h4 style="text-align: right;" class="get_meeting_title"> Meeting Agenda </h4>
                        <br>
                        <p style="color: white;text-align: right;margin-top: -20px;" class="get_meeting_date">Time: Date Time</p>
                     </div>
                  </div>
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
               </div>
               <div class="modal-body" style="overflow-y: auto; max-height: 600px;">
                  <span id="msg_upcomingAgenda_form"></span>
                  <form action="javascript:(0);" id="upcomingMettingAgendaForm" enctype="multipart/form-data">
                     <table class="table table-striped" id="agendaDataById">
                        <!--                         <thead>
                           <tr>
                              <th>Agenda</th>
                           </tr>
                           </thead> -->
                        <tbody class="addmeting">
                           <tr class="firstTr" id="div_1">
                              <td class="px-0">
                                 <ul class="list-inline actions_btn meeting_schedule_action1 mb-0">
                                    <li>
                                       <div class="form-group  mb-0">
                                          <input type="hidden" value="" id="sceduleId" name="scedule_upcoming_id">
                                          <textarea type="text" class="form-control" name="agendaData[]" placeholder="Agenda" id="usr" style="width: 500px;height: 90px;"></textarea>
                                       </div>
                                    </li>
                                    <li style="margin-top: 8px;"><i id="addMeetingAgenda1" class="fa fas fa-plus" aria-hidden="true" style="color:green;margin-top: 25px;font-size: 15px !important;"></i></li>
                                 </ul>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                     <div class="row text-center savebtn" style="display:none">
                        <div class="col-md-12 col-sm-12" style="text-align: center;">
                           <div class="agenda_loader_div" style="display: none"> <img class="presentation_loader" src="<?php echo base_url('assets/public/loading_icon.gif') ?>"> </div>
                           <input type="submit" name="Save" value="Save" class="agenda_submit btn-primary">
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
      <!-- pop up modal -->
      <!-- meeting agenda -->
      <div class="modal" id="meeting_conclusion" role="dialog">
         <div class="modal-dialog" style="max-width: 80vw; ">
            <!-- Modal content-->
            <div class="modal-content">
               <div class="modal-header" style="height: 62px;">
                  <div class="row" style="width: 100%;">
                     <div class="col-md-6">
                        <h5 class="text-light">Minutes of Meeting</h5>
                     </div>
                     <div class="col-md-6">
                        <h4 style="text-align:right;font-size: 13px" class="get_mom_title"><b>Meeting Title: </b>Test Meeting</h4>
                        <br>
                        <p style="color: white;font-size: 13px;text-align: right;margin-top: -20px;" class="get_mom_date"><b>Date &amp; Time: </b>Jan 12, 2023, 02:45 PM</p>
                     </div>
                  </div>
                  <button type="button" class="close" data-dismiss="modal">×</button>
               </div>
               <div class="modal-body" style="overflow: auto; height: 500px;" id="momData">
               </div>
            </div>
         </div>
      </div>
      <script type="text/javascript" src="https://momentjs.com/downloads/moment.min.js"></script>
      <script>
      
</script>
      <script>
         $('.dropify').dropify();
         $(".js-select2").select2({
            closeOnSelect: false,
            placeholder: "Select Attendees",
            allowHtml: true,
            allowClear: true,
            tags: true // создает новые опции на лету
         });
      </script>
      <script type="text/javascript">
         $(function() {


            $(".project").dataTable({
               "pagingType": "simple_numbers",
               "ordering": false
            });
         });
      </script>
      <script>
         $('#meeting_date').datepicker({
            startDate: new Date()
         });

         function getCurrentTime(date) {
            var hours = date.getHours(),
               minutes = date.getMinutes(),
               ampm = hours >= 12 ? 'PM' : 'AM';

            hours = hours % 12;
            hours = hours ? hours : 12; // the hour '0' should be '12'
            minutes = minutes < 10 ? '0' + minutes : minutes;

            return hours + ':' + minutes + ' ' + ampm;
         }
      </script>
      <script>
	  
	  
         function validateForm() {

            var meeting_name = $('#meeting_name').val();
            var user_id = $('#user_id').val();
            var meeting_date = $('#meeting_date').val();
            var meeting_start_time = $('#meeting_start_time').val();
            var meeting_end_time = $('#meeting_end_time').val();
            var meeting_location = $('#meeting_location').val();
            var meeting_comment = $('#meeting_comment').val();

            var today = new Date();
            var todaydate = today.getFullYear() + '-' + (today.getMonth() + 1) + '-' + today.getDate();

            if (meeting_name == '') {
               $('#error_meeting_name').html('Please enter meeting title');
               $('html,body').animate({
                  scrollTop: $("#meeting_name").offset().top - 190
               }, 'slow');
               return false;
            } else {
               $('#error_meeting_name').html('');
            }

            if (user_id == '') {
               $('#error_user_id').html('Please select attendees');
               $('html,body').animate({
                  scrollTop: $("#user_id").offset().top - 190
               }, 'slow');
               return false;
            } else {
               $('#error_user_id').html('');
            }

            if (meeting_date == '') {
               $('#error_meeting_date').html('Please select meeting date');
               $('html,body').animate({
                  scrollTop: $("#meeting_date").offset().top - 190
               }, 'slow');
               return false;
            } else {
               $('#error_meeting_date').html('');
            }


            if (meeting_start_time == '') {
               $('#error_meeting_start_time').html('Please select meeting start time');
               $('html,body').animate({
                  scrollTop: $("#meeting_start_time").offset().top - 190
               }, 'slow');
               return false;
            } else {
               $('#error_meeting_start_time').html('');
            }


            var meeting_date1 = moment(meeting_date + ' ' + meeting_start_time, "DD-MM-YYYY hh:mm A");

            var todaydate = todaydate + ' ' + getCurrentTime(new Date());
            var meetingStartDate = moment(meeting_date1).format('DD-MM-YYYY hh:mm A');
            var todaydate = moment(todaydate).format('DD-MM-YYYY hh:mm A');
            var differnce = moment(meetingStartDate, 'DD-MM-YYYY hh:mm A').diff(moment(todaydate, 'DD-MM-YYYY hh:mm A'), 'minutes');

            if (differnce <= 0) {
               $('#error_meeting_start_time').html('Please select valid  Future time');
               $('html,body').animate({
                  scrollTop: $("#meeting_start_time").offset().top - 190
               }, 'slow');
               return false;
            } else {
               $('#error_meeting_start_time').html('');
            }


            if (meeting_end_time == '') {
               $('#error_meeting_end_time').html('Please select meeting end time');
               $('html,body').animate({
                  scrollTop: $("#meeting_end_time").offset().top - 190
               }, 'slow');
               return false;
            } else {
               $('#error_meeting_end_time').html('');
            }

            var meeting_start_date = moment(meeting_date + ' ' + meeting_start_time, "DD-MM-YYYY hh:mm A");
            var meeting_end_date1 = moment(meeting_date + ' ' + meeting_end_time, "DD-MM-YYYY hh:mm A");

            var meetingStartDate = moment(meeting_start_date).format('DD-MM-YYYY hh:mm A');
            var meetingEndDate = moment(meeting_end_date1).format('DD-MM-YYYY hh:mm A');

            var differnce = moment(meetingEndDate, 'DD-MM-YYYY hh:mm A').diff(moment(meetingStartDate, 'DD-MM-YYYY hh:mm A'), 'minutes');



            if (differnce <= 0) {

               $('#error_meeting_end_time').html('Please select valid Future end time');
               $('html,body').animate({
                  scrollTop: $("#meeting_end_time").offset().top - 190
               }, 'slow');
               return false;
            } else {
               $('#error_meeting_end_time').html('');
            }
            // return false;



            if (meeting_location == '') {
               $('#error_meeting_location').html('Please select meeting location/link');
               $('html,body').animate({
                  scrollTop: $("#meeting_location").offset().top - 190
               }, 'slow');
               return false;
            } else {
               $('#error_meeting_location').html('');
            }

            // if(meeting_time != ''){





            if (meeting_comment == '') {
               $('#error_meeting_comment').html('Please enter meeting message');
               $('html,body').animate({
                  scrollTop: $("#meeting_comment").offset().top - 190
               }, 'slow');
               return false;
            } else {
               $('#error_meeting_comment').html('');
            }


         }

         function cancel_meeting(meeting_schedule_id) {
            //  alert(project_task_id);
            swal({
               title: 'Are you sure you want to Cancel Meeting?',
               text: "",
               type: 'warning',
               showCancelButton: true,
               confirmButtonColor: '#d33',
               cancelButtonColor: '#3085d6',
               confirmButtonText: 'Confirm'
            }).then((result) => {
               if (result.value) {
                  $.ajax({
                     url: '<?= base_url('dashboard/updateMeetingSchedule'); ?>',
                     type: 'POST',
                     data: {
                        meeting_schedule_id: meeting_schedule_id
                     },
                     success: function(response) {
                        var res = JSON.parse(response);
                        if (res.status == 1) {

                           swal(
                              '',
                              res.message,
                              'success'
                           )

                           location.reload();
                           // $('.task-dynamic-'+project_task_id).trigger('click');
                           // $('#activity_tr_'+activity_id).remove();
                           //jQuery("#tab3-tab").trigger("click");
                        } else {
                           swal("", res.message);
                        }
                     }
                  });
               }
            })
         }

         function reject_meeting(meeting_schedule_user_id) {
            //  alert(project_task_id);
            swal({
               title: 'Are you sure you want to Reject Meeting?',
               text: "",
               type: 'warning',
               showCancelButton: true,
               confirmButtonColor: '#d33',
               cancelButtonColor: '#3085d6',
               confirmButtonText: 'Confirm'
            }).then((result) => {
               if (result.value) {
                  $.ajax({
                     url: '<?= base_url('dashboard/updateMeetingScheduleUser'); ?>',
                     type: 'POST',
                     data: {
                        meeting_schedule_user_id: meeting_schedule_user_id,
                        status: 2
                     },
                     success: function(response) {
                        var res = JSON.parse(response);
                        if (res.status == 1) {

                           swal(
                              '',
                              res.message,
                              'success'
                           )

                           location.reload();
                           // $('.task-dynamic-'+project_task_id).trigger('click');
                           // $('#activity_tr_'+activity_id).remove();
                           //jQuery("#tab3-tab").trigger("click");
                        } else {
                           swal("", res.message);
                        }
                     }
                  });
               }
            })
         }

         function approve_meeting(meeting_schedule_user_id) {
            //  alert(project_task_id);
            swal({
               title: 'Are you sure you want to Approve Meeting?',
               text: "",
               type: 'success',
               showCancelButton: true,
               confirmButtonColor: '#0aa531',
               cancelButtonColor: '#3085d6',
               confirmButtonText: 'Accept'
            }).then((result) => {
               if (result.value) {
                  $.ajax({
                     url: '<?= base_url('dashboard/updateMeetingScheduleUser'); ?>',
                     type: 'POST',
                     data: {
                        meeting_schedule_user_id: meeting_schedule_user_id,
                        status: 1
                     },
                     success: function(response) {
                        var res = JSON.parse(response);
                        if (res.status == 1) {

                           swal(
                              '',
                              res.message,
                              'success'
                           )

                           location.reload();
                           // $('.task-dynamic-'+project_task_id).trigger('click');
                           // $('#activity_tr_'+activity_id).remove();
                           //jQuery("#tab3-tab").trigger("click");
                        } else {
                           swal("", res.message);
                        }
                     }
                  });
               }
            })
         }


         function maybe_meeting(meeting_schedule_user_id) {
            //  alert(project_task_id);
            swal({
               title: 'I am uncertain. I may be available for the meeting.',
               text: "",
               type: 'warning',
               showCancelButton: true,
               confirmButtonColor: '#0aa531',
               cancelButtonColor: '#3085d6',
               confirmButtonText: 'Accept'
            }).then((result) => {
               if (result.value) {
                  $.ajax({
                     url: '<?= base_url('dashboard/updateMeetingScheduleUser'); ?>',
                     type: 'POST',
                     data: {
                        meeting_schedule_user_id: meeting_schedule_user_id,
                        status: 3
                     },
                     success: function(response) {
                        var res = JSON.parse(response);
                        if (res.status == 1) {

                           swal(
                              '',
                              res.message,
                              'success'
                           )

                           location.reload();
                           // $('.task-dynamic-'+project_task_id).trigger('click');
                           // $('#activity_tr_'+activity_id).remove();
                           //jQuery("#tab3-tab").trigger("click");
                        } else {
                           swal("", res.message);
                        }
                     }
                  });
               }
            })
         }





         $('.request_btn').click(function() {

            var id = $(this).attr('data-id');
            var meeting_title = $(this).attr('data-meeting_title');
            var meeting_date = $(this).attr('data-meeting_date');
            $('.get_upcoming_file_title').html('');
            $('.get_upcoming_file_date').html('');
            $('.get_upcoming_file_title').css('font-size', '13px').html('<b>Meeting Title:</b> ' + meeting_title);
            $('.get_upcoming_file_date').css('font-size', '13px').html('<b>Date & Time: </b> ' + meeting_date);

            $('#sceduleIdforpresentation').val(id);
            //             $('#upload_upcoming').modal('show');

            var allow_url = '<?php echo base_url('dashboard/getPresentation'); ?>';

            $.ajax({
               type: 'POST',
               url: allow_url,
               data: {
                  id: id
               },
            }).done(function(response) {
               $('#agendaDataById').html('');
               $('#presentationDataById').html(response['_html']);

               // New...
               $('#uploadedMeetingDocuments').html('');
               $('#uploadedMeetingDocuments').html(response['meeting_html']);


               $('#upload_upcoming').modal({
                  backdrop: "static"
               });

            });
         });

         $('.clickPresentation').click(function() {
            $('#meeting_agenda2').modal({
               backdrop: "static"
            });
         });

         $('#upload_upcoming').on('hidden.bs.modal', function() {
            var refreshid = $('#refreshId').val();
            if (refreshid != '') {
               location.reload();
            }
         });

         function pptModalClick(srcfile) {
            $("#iframeid").attr("src", srcfile);
            $('#ppt_modal').modal({
               backdrop: "static"
            });
            var linkToArray = srcfile.split("src=");
            $('#downloadSlide').attr('href', linkToArray[1]);
            // var scriptTag = "<script>function Handler() { alert('works'); }<"+"/script>";
            // $("#iframeid").contents().find("body").append(scriptTag);

            //var scriptTag = "<style1>#PptUpperToolbar.LeftButtonDock.DownloadWithPowerPoint-Medium20{display: none !important}<"+"/style>";
            //$("#iframeid").contents().find("PowerPointViewerHeroDock").append(scriptTag);

            // console.log($("#iframeid").contents().find('body').html);
         }


         /* New Meeting Documents */
         function addPresentaionNew() {        

            var ext=$('#meetingDocumentFile').val().split('.').pop().toLowerCase();
            var file=$('#meetingDocumentFile').val();
            console.log($('#meetingDocumentFile').val());
            console.log(ext);
            if(file==""){
               swal('', 'Please select a file!', 'error');
               return false;
            }else if($.inArray(ext, ['pdf', 'pptx', 'pptm', 'ppt']) == -1 && $('#meetingDocumentFile').val() != '') {
            var valContent1 = 'Only PPT,PPTM,PPTX and PDF supported!';
            swal('', valContent1, 'error');
            return false;
            }else{
              console.log('Fine here....');
               //event.preventDefault();
               var allow_url = '<?php echo base_url('dashboard/upcoming_meeting_documentFile'); ?>';
               var form = $('#upcomingMettingForm')[0];
               var myFormData = new FormData(form);
               $('.presentation_loader_div').show();
               $('.presentation_submit').hide();
                  // Ajax...
                  $.ajax({
                  type: 'POST',
                  url: allow_url,
                  data: myFormData,
                  contentType: false,
                  cache: false,
                  processData: false,
                  contentType: false,
                  async: true,
                  success: function(response)
                  {
                     $('.dropify-preview').hide();
                     $('#meetingDocumentFile').val('');
                     var res = jQuery.parseJSON(response);
                     console.log(res.status);
                     var status=res.status;
                     if(status=="success"){
                        $('#refreshId').val('1');
                        swal('', res.message, 'success');
                        // swal({title: "", text: res.message, type: 
                        // "success"}).then(function(){                         
                        // location.reload();
                        // }
                        // );                        
                        $('#uploadedMeetingDocuments').html('');
                        $('#uploadedMeetingDocuments').html(res.data);
                     }else{
                        swal('', res.message, 'error');
                     }                    

                     $('.presentation_loader_div').hide();
                     $('.presentation_submit').show();
                  }
                  });
            }
         } // End of the function
    
         function deleteMeetingPresentation(presentationId) {
            console.log(presentationId);
            var pid=presentationId;
            var scedule_upcoming_id=$("#scedule_upcoming_id").val();            
            var allow_url = '<?php echo base_url(); ?>dashboard/delete_meeting_presentation';
            swal({
               text: "Are you sure you want to delete document ?",
               type: 'warning',
               showCancelButton: true,
               confirmButtonColor: '#3085d6',
               cancelButtonColor: '#d33',
               confirmButtonText: 'Ok'
            }).then((result) => {
               if (result.value) {
                  $.ajax({
                     type: 'POST',
                     url: allow_url,
                     data: {'presentation':pid, 'scedule_upcoming_id':scedule_upcoming_id},
                  }).done(function(response) {
                     var res = jQuery.parseJSON(response);
                     var status=res.status;
                     if(status=="success"){
                     $('#refreshId').val('1');
                     swal('', res.message, 'success');
                     $('#uploadedMeetingDocuments').html('');
                     $('#uploadedMeetingDocuments').html(res.data);
                     }else{
                        swal('', res.message, 'error');
                     }                                          
                  });
               }
            })
         } 




         function addPresentaion() {
            $("#upcomingMettingForm").submit(function(event) {
               if ($('#presentation_file_id').val() == '' && $('#presentation_file_id2').val() == '' && $('#presentation_file_id3').val() == '' && $('#presentation_file_id4').val() == '' && $('#presentation_file_id5').val() == '') {
                  swal('', 'Please upload atleast one file', 'error');
                  return false;
               }

               if ($('#presentation_file_id').val() != '') {
                  $('#presentation_msg').html('');
               }

               var ext = $('#presentation_file_id').val().split('.').pop().toLowerCase();

               if ($.inArray(ext, ['pdf', 'pptx', 'pptm', 'ppt']) == -1 && $('#presentation_file_id').val() != '') {
                  var valContent1 = 'Input 1:Only PPT,PPTM,PPTX and PDF supported';
                  swal('', valContent1, 'error');
                  $('.dropify-preview').hide();
                  return false;
               }

               var ext2 = $('#presentation_file_id2').val().split('.').pop().toLowerCase();
               if ($.inArray(ext2, ['pdf', 'pptx', 'pptm', 'ppt']) == -1 && $('#presentation_file_id2').val() != '') {
                  var valContent2 = '<strong>Input 2: </strong>Only PPT,PPTM,PPTX and PDF supported';
                  swal('', valContent2, 'error');
                  $('.dropify-preview').hide();
                  return false;
               }

               var ext3 = $('#presentation_file_id3').val().split('.').pop().toLowerCase();
               if ($.inArray(ext3, ['pdf', 'pptx', 'pptm', 'ppt']) == -1 && $('#presentation_file_id3').val() != '') {

                  var valContent3 = '<strong>Input 3: </strong>Only PPT,PPTM,PPTX and PDF supported';

                  swal('', valContent3, 'error');
                  $('.dropify-preview').hide();
                  return false;
               }

               var ext4 = $('#presentation_file_id4').val().split('.').pop().toLowerCase();
               if ($.inArray(ext4, ['pdf', 'pptx', 'pptm', 'ppt']) == -1 && $('#presentation_file_id4').val() != '') {

                  var valContent4 = '<strong>Input 4: </strong>Only PPT,PPTM,PPTX and PDF supported';

                  swal('', valContent4, 'error');
                  $('.dropify-preview').hide();
                  return false;
               }

               var ext5 = $('#presentation_file_id5').val().split('.').pop().toLowerCase();
               if ($.inArray(ext5, ['pdf', 'pptx', 'pptm', 'ppt']) == -1 && $('#presentation_file_id5').val() != '') {

                  var valContent5 = '<strong>Input 5: </strong>Only PPT,PPTM,PPTX and PDF supported';

                  swal('', valContent5, 'error');
                  $('.dropify-preview').hide();
                  return false;
               }

               event.preventDefault();
               var allow_url = '<?php echo base_url('dashboard/upcoming_meeting_file'); ?>';
               var form = $('#upcomingMettingForm')[0];
               var myFormData = new FormData(form);
               $('.presentation_loader_div').show();
               $('.presentation_submit').hide();


               $.ajax({
                  type: 'POST',
                  url: allow_url,
                  data: myFormData,
                  contentType: false,
                  cache: false,
                  processData: false,
                  contentType: false,
                  async: true,
               }).done(function(response) {
                  $('#refreshId').val('1');
                  var obj = jQuery.parseJSON(response);
                  console.log(obj.availableData);
                  $.each(obj.availableData, function(i, v) {
                     if (v.file_serial == '1') {
                        var firstfile = v.meeting_file.split('.').pop().toLowerCase();
                        var presentation_file_icon = "'presentation_file_icon'";
                        var presentation_file_name = "'presentation_file_name'";

                        if (v.meeting_file != '') {
                           $("#presentation_file_id").prop('disabled', true); //disable 
                           $("#presentation_file_name").html(v.meeting_file);
                           $("#presentation_file_name").attr("Title", v.meeting_file);
                           if (firstfile == 'pdf') {
                              $('#presentation_file_icon').html('<a title="' + v.meeting_file + '" class="m-1" href="uploads/meeting_file/' + v.meeting_file + '" download> <i class="fas fa-file-pdf text-danger" style="font-size:20px !important;"></i></a><a href="javascript:void(0)"  > <i  onclick="deletePresentation(' + v.id + ', ' + presentation_file_icon + ',' + v.meeting_id + ',' + presentation_file_name + ')" class="fa fa-trash-alt" style="font-size:12px !important;color: red !important;"> </i></a>');

                           } else {
                              $('#presentation_file_icon').html('<a title="' + v.meeting_file + '" class="m-1" href="uploads/meeting_file/' + v.meeting_file + '" download> <i class="fas fa-file-powerpoint text-warning" style="font-size:20px !important;"></i></a><a href="javascript:void(0)" > <i onclick="deletePresentation(' + v.id + ',' + presentation_file_icon + ',' + v.meeting_id + ',' + presentation_file_name + ')" class="fa fa-trash-alt" style="font-size:12px !important;color: red !important;"> </i></a>');
                           }
                        }

                     }
                     if (v.file_serial == '2') {
                        if (v.meeting_file != '') {
                           $("#presentation_file_id2").prop('disabled', true); //disable 
                           $("#presentation_file_name2").html(v.meeting_file);
                           $("#presentation_file_name2").attr("Title", v.meeting_file);
                           var presentation_file_icon2 = "'presentation_file_icon2'";
                           var presentation_file_name2 = "'presentation_file_name2'";
                           var secondfile = v.meeting_file.split('.').pop().toLowerCase();
                           if (secondfile == 'pdf') {
                              $('#presentation_file_icon2').html('<a title="' + v.meeting_file + '" class="m-1" href="uploads/meeting_file/' + v.meeting_file + '" download> <i class="fas fa-file-pdf text-danger" style="font-size:20px !important;"></i></a><a href="javascript:void(0)"  onclick="deletePresentation(' + v.id + ',' + presentation_file_icon2 + ',' + v.meeting_id + ',' + presentation_file_name2 + ')"> <i class="fa fa-trash-alt" style="font-size:12px !important;color: red !important;"> </i></a>');

                           } else {
                              $('#presentation_file_icon2').html('<a title="' + v.meeting_file + '" class="m-1" href="uploads/meeting_file/' + v.meeting_file + '" download> <i class="fas fa-file-powerpoint text-warning" style="font-size:20px !important;"></i></a><a href="javascript:void(0)"  onclick="deletePresentation(' + v.id + ',' + presentation_file_icon2 + ',' + v.meeting_id + ',' + presentation_file_name2 + ')"> <i class="fa fa-trash-alt" style="font-size:12px !important;color: red !important;"> </i></a>');
                           }
                        }
                     }
                     if (v.file_serial == '3') {
                        if (v.meeting_file != '') {
                           $("#presentation_file_id3").prop('disabled', true); //disable 
                           $("#presentation_file_name3").html(v.meeting_file);
                           $("#presentation_file_name3").attr("Title", v.meeting_file);
                           var presentation_file_icon3 = "'presentation_file_icon3'";
                           var presentation_file_name3 = "'presentation_file_name3'";
                           var thirdfile = v.meeting_file.split('.').pop().toLowerCase();
                           if (thirdfile == 'pdf') {
                              $('#presentation_file_icon3').html('<a title="' + v.meeting_file + '" class="m-1" href="uploads/meeting_file/' + v.meeting_file + '" download> <i class="fas fa-file-pdf text-danger" style="font-size:20px !important;"></i></a><a href="javascript:void(0)"  onclick="deletePresentation(' + v.id + ',' + presentation_file_icon3 + ',' + v.meeting_id + ',' + presentation_file_name3 + ')"> <i class="fa fa-trash-alt" style="font-size:12px !important;color: red !important;"> </i></a>');

                           } else {
                              $('#presentation_file_icon3').html('<a title="' + v.meeting_file + '" class="m-1" href="uploads/meeting_file/' + v.meeting_file + '" download> <i class="fas fa-file-powerpoint text-warning" style="font-size:20px !important;"></i></a><a href="javascript:void(0)"  onclick="deletePresentation(' + v.id + ',' + presentation_file_icon3 + ',' + v.meeting_id + ',' + presentation_file_name3 + ')"> <i class="fa fa-trash-alt" style="font-size:12px !important;color: red !important;"> </i></a>');
                           }
                        }
                     }
                     if (v.file_serial == '4') {
                        if (v.meeting_file != '') {
                           $("#presentation_file_id4").prop('disabled', true); //disable 
                           $("#presentation_file_name4").html(v.meeting_file);
                           $("#presentation_file_name4").attr("Title", v.meeting_file);
                           var fourthfile = v.meeting_file.split('.').pop().toLowerCase();
                           var presentation_file_icon4 = "'presentation_file_icon4'";
                           var presentation_file_name4 = "'presentation_file_name4'";

                           if (fourthfile == 'pdf') {
                              $('#presentation_file_icon4').html('<a title="' + v.meeting_file + '" class="m-1" href="uploads/meeting_file/' + v.meeting_file + '" download> <i class="fas fa-file-pdf text-danger" style="font-size:20px !important;"></i></a><a href="javascript:void(0)"  onclick="deletePresentation(' + v.id + ',' + presentation_file_icon4 + ',' + v.meeting_id + ',' + presentation_file_name4 + ')"> <i class="fa fa-trash-alt" style="font-size:12px !important;color: red !important;"> </i></a>');

                           } else {
                              $('#presentation_file_icon4').html('<a title="' + v.meeting_file + '" class="m-1" href="uploads/meeting_file/' + v.meeting_file + '" download> <i class="fas fa-file-powerpoint text-warning" style="font-size:20px !important;"></i></a><a href="javascript:void(0)"  onclick="deletePresentation(' + v.id + ',' + presentation_file_icon4 + ',' + v.meeting_id + ',' + presentation_file_name4 + ')"> <i class="fa fa-trash-alt" style="font-size:12px !important;color: red !important;"> </i></a>');
                           }
                        }
                     }
                     if (v.file_serial == '5') {
                        if (v.meeting_file != '') {
                           $("#presentation_file_id5").prop('disabled', true); //disable 
                           $("#presentation_file_name5").html(v.meeting_file);
                           $("#presentation_file_name5").attr("Title", v.meeting_file);
                           var fifthfile = v.meeting_file.split('.').pop().toLowerCase();
                           var presentation_file_icon5 = "'presentation_file_icon5'";
                           var presentation_file_name5 = "'presentation_file_name5'";
                           if (fifthfile == 'pdf') {
                              $('#presentation_file_icon5').html('<a title="' + v.meeting_file + '" class="m-1" href="uploads/meeting_file/' + v.meeting_file + '" download> <i class="fas fa-file-pdf text-danger" style="font-size:20px !important;"></i></a><a href="javascript:void(0)"  onclick="deletePresentation(' + v.id + ',' + presentation_file_icon5 + ',' + v.meeting_id + ',' + presentation_file_name5 + ')"> <i class="fa fa-trash-alt" style="font-size:12px !important;color: red !important;"> </i></a>');

                           } else {
                              $('#presentation_file_icon5').html('<a title="' + v.meeting_file + '" class="m-1" href="uploads/meeting_file/' + v.meeting_file + '" download> <i class="fas fa-file-powerpoint text-warning" style="font-size:20px !important;"></i></a><a href="javascript:void(0)"  onclick="deletePresentation(' + v.id + ',' + presentation_file_icon5 + ',' + v.meeting_id + ',' + presentation_file_name5 + ')"> <i class="fa fa-trash-alt" style="font-size:12px !important;color: red !important;"> </i></a>');
                           }
                        }
                     }


                  })
                  $('.presentation_loader_div').hide();
                  $('.presentation_submit').show();
                  $('.dropify-preview').hide();
                  $('#presentation_msg').html('File uploaded successfully').css('color', 'green');

               });
            });
         }



         function deletePresentation(presentaionid, id, meeting_id, file_name_span) {

            $('#presentation_msg').empty();

            var presentaionid = presentaionid;
            var file_name_span = file_name_span;
            var id = id;
            //  alert(id)
            var inputid = '';
            if (id == 'presentation_file_icon') {
               inputid = 'presentation_file_id';
            } else if (id == 'presentation_file_icon3') {
               inputid = 'presentation_file_id3';
            } else if (id == 'presentation_file_icon2') {
               inputid = 'presentation_file_id2';
            } else if (id == 'presentation_file_icon4') {
               inputid = 'presentation_file_id4';
            } else if (id == 'presentation_file_icon5') {
               inputid = 'presentation_file_id5';
            }
            var meeting_id = meeting_id;
            var allow_url = '<?php echo base_url('dashboard/deletePresentation'); ?>';

            $.ajax({
               type: 'POST',
               url: allow_url,
               data: {
                  presentaionid: presentaionid,
                  meeting_id: meeting_id
               },
            }).done(function(response) {
               $('#refreshId').val('1');
               $('#' + file_name_span + '').empty();
               $('#' + id + '').empty();
               $('#' + inputid + '').prop("disabled", false);
            });
         }



         function deleteAction(keyVal, id, mom_id) {
            var keyVal = keyVal;
            var id = id;

            var mom_id = mom_id;
            var allow_url = '<?php echo base_url('dashboard/deleteAction'); ?>';

            $.ajax({
               type: 'POST',
               url: allow_url,
               data: {
                  keyVal: keyVal,
                  mom_id: mom_id
               },
            }).done(function(response) {
               id.parents('.row1').remove();
               //$('#'+ id +'').remove();

            });
         }


         $('.clickMeetingAgenda').click(function() {

            var id = $(this).attr('data-id');
            var meeting_title = $(this).attr('data-meeting_title');
            var meeting_date = $(this).attr('data-meeting_date');
            $('#sceduleId').val(id);
            $('.get_meeting_title').html('');
            $('.get_meeting_date').html('');
            $('.get_meeting_title').css('font-size', '13px').html('<b>Meeting Title: </b>' + meeting_title);
            $('.get_meeting_date').css('font-size', '13px').html('<b>Date & Time:</b> ' + meeting_date);
            var allow_url = '<?php echo base_url('dashboard/editMeetingAgenda'); ?>';

            $.ajax({
               type: 'POST',
               url: allow_url,
               data: {
                  id: id
               },
            }).done(function(response) {
               $('#agendaDataById').html('');
               $('#agendaDataById').html(response['_html']);
               $('#meeting_agenda1').modal({
                  backdrop: "static"
               });
               $('#meeting_agenda1').find('.savebtn').show();

            });
         });





         $('.editMeetingAgenda').click(function() {

            var id = $(this).attr('data-id');
            var meeting_title = $(this).attr('data-meeting_title');
            var meeting_date = $(this).attr('data-meeting_date');
            $('#sceduleId').val(id);
            $('.get_meeting_title').html('');
            $('.get_meeting_date').html('');
            $('.get_meeting_title').css('font-size', '13px').html('Meeting Title: ' + meeting_title);
            $('.get_meeting_date').css('font-size', '13px').html('Date & Time: ' + meeting_date);
            $('#sceduleId').val(id);
            var allow_url = '<?php echo base_url('dashboard/editMeetingAgenda'); ?>';

            $.ajax({
               type: 'POST',
               url: allow_url,
               data: {
                  id: id
               },
            }).done(function(response) {
               $('#agendaDataById').html('');
               $('#agendaDataById').html(response['_html']);
               $('#meeting_agenda1').modal({
                  backdrop: "static"
               });
               $('#meeting_agenda1').find('.savebtn').show();

            });

         });

         $('.GetMeetingAgenda').click(function() {

            var id = $(this).attr('data-id');
            var meeting_title = $(this).attr('data-meeting_title');
            var meeting_date = $(this).attr('data-meeting_date');

            $('#sceduleId').val(id);
            $('.get_meeting_title').html('');
            $('.get_meeting_date').html('');
            $('.get_meeting_title').css('font-size', '13px').html('<b>Meeting Title:</b> ' + meeting_title);
            $('.get_meeting_date').css('font-size', '13px').html('<b>Date & Time:</b> ' + meeting_date);
            var allow_url = '<?php echo base_url('dashboard/getMeetingAgenda'); ?>';

            $.ajax({
               type: 'POST',
               url: allow_url,
               data: {
                  id: id
               },
            }).done(function(response) {
               $('#agendaDataById').html('');
               $('#agendaDataById').html(response['_html']);
               $('#meeting_agenda1').modal({
                  backdrop: "static"
               });
               $('#meeting_agenda1').find('.savebtn').hide();
            });

         });



         $('#upcoming_agenda_file_id').bind('change', function() {
            var upcoming_agenda_file = this.files[0].size;
            if (upcoming_agenda_file > '0') {
               $('#msg_upcoming_form').html('*Meeting agenda file cannot be blank').css('color', 'red').delay('3000').fadeOut();

            }
         });

         $("#upcomingMettingAgendaForm").submit(function(event) {


            event.preventDefault();
            var allow_url = '<?php echo base_url('dashboard/upcoming_meeting_agenda'); ?>';
            var form = $('#upcomingMettingAgendaForm')[0];
            var myFormData = new FormData(form);
            $('.agenda_loader_div').show();
            $('.agenda_submit').hide();
            $.ajax({
               type: 'POST',
               url: allow_url,
               data: myFormData,
               contentType: false,
               cache: false,
               processData: false,
               contentType: false,
               async: true,

            }).done(function(response) {

               $('.agenda_loader_div').hide();
               $('.agenda_submit').show();
               if (response == '1') {
                  //  $("#upcomingMettingAgendaForm")[0].reset()

                  swal({
                     title: "",
                     text: "Meeting Agenda is saved",
                     type: "success"
                  }).then(function() {
                     location.reload();
                  });
               } else {
                  swal('', response, 'error');
               }
            });
         });

         $('#addMeetingAgenda1').click(function() {
            // last <div> with element class id
            var lastid = $(".firstTr:first").attr("id");
            var split_id = lastid.split("_");
            var nextindex = Number(split_id[1]) + 1;

            $(".firstTr").after('<tr id="tr_' + nextindex + '"><td>4</td><td><ul class="list-inline actions_btn meeting_schedule_action1"> <li><div class="form-group"><textarea type="text" class="form-control meeting_textarea" placeholder="Description" name="agendaData[]" id="usr"></textarea></div></li><li class="delete_tr' + nextindex + '"><i class="fa fa-trash" aria-hidden="true" title="Delete Agenda" style="color: red;margin-top: px;font-size: 15px !important;padding-left: 10px;cursor:pointer;"></i></li></ul></td></tr>');
            $(".delete_tr" + nextindex).click(function() {
               var rows = $(this).parents('tbody').find('tr');
               $('#tr_' + nextindex).remove();
               var rows = $('.addmeting').find('tr');
               fixRowsNums(rows);
            });
         });

         function fixRowsNums(rows) {
            $.each(rows, function(i, v) {
               // console.log(v, "ELE");
               // console.log($(v).find('td:first'), 'Number')
               $(v).find('td:first').text(i + 1);
            });
         }

         function deleteAgenda(agendaid, ele, meeting_schedule_id) {
            var agendaid = agendaid;
            var meeting_schedule_id = meeting_schedule_id;
            var ele = ele;
            var allow_url = '<?php echo base_url('dashboard/deleteAgenda'); ?>';

            $.ajax({
               type: 'POST',
               url: allow_url,
               data: {
                  agendaid: agendaid,
                  meeting_schedule_id: meeting_schedule_id
               },
            }).done(function(response) {
               //swal('', response, 'success');
               ele.parents('.meetigTr').remove();
               var rows = $('.addmeting').find('tr');
               fixRowsNums(rows);
            });
         }

         function deleteAttendees(id, ele, meeting_schedule_id) {
            var id = id;
            var meeting_schedule_id = meeting_schedule_id;
            var ele = ele;
            var allow_url = '<?php echo base_url('dashboard/deleteAttendees'); ?>';

            $.ajax({
               type: 'POST',
               url: allow_url,
               data: {
                  id: id,
                  meeting_schedule_id: meeting_schedule_id
               },
            }).done(function(response) {
               swal('', response, 'success');

               console.log($(this).parents('tr'));
               ele.parents('tr').remove();
               var rows = $('.attendeesTable').find('tbody').find('tr');
               fixRowsNums(rows);

            });
         }





         function addmeeting() {

            var lastid = $(".firstTr:first").attr("id");
            //var split_id = lastid.split("_");
            var nextindex = 1; //Number(split_id[1]) + 1;
            var rownumber = $('.addmeting tr').length + 1;

            $(".addmeting").append('<tr id="tr_' + nextindex + '"><td style="vertical-align: middle !important;text-align:center;">' + rownumber + '</td><td><ul class="list-inline actions_btn meeting_schedule_action1 mb-0"> <li><div class="form-group mb-0"><textarea type="text" class="form-control meeting_textarea" placeholder="Description" name="agendaData[]" id="usr" ></textarea></div></li><li class="delete_tr' + nextindex + '"><i class="fa fa-trash" aria-hidden="true" title="Delete Agenda" style="color: red;margin-top: 16px;font-size: 15px !important;cursor:pointer"></i></li></ul></td></tr>');
             // $('[data-toggle="tooltip"]').tooltip(); 
            $(".delete_tr" + nextindex).click(function() {
               //$('#tr_' + nextindex).remove();
               $(this).parents('tr').remove();
               var rows = $('.addmeting').find('tr');
               fixRowsNums(rows);

            });
           
             
           
         }


         //////////All Mwwting 

         $('.clickMom').click(function() {


            var id = $(this).attr('data-id');
            var meeting_title = $(this).attr('data-meeting_title');
            var meeting_date = $(this).attr('data-meeting_date');
            $('#momId').val(id);
            $('.get_mom_title').html('');
            $('.get_mom_date').html('');
            $('.get_mom_title').css('font-size', '13px').html('<b>Meeting Title: </b>' + meeting_title);
            $('.get_mom_date').css('font-size', '13px').html('<b>Date & Time: </b>' + meeting_date);
            $('#meeting_conclusion').modal({
               backdrop: "static"
            });
            var allow_url = '<?php echo base_url('dashboard/viewAttendees'); ?>';

            $.ajax({
               type: 'POST',
               url: allow_url,
               data: {
                  id: id
               },
            }).done(function(response) {
               $('#momData').html('');
               $('#momData').html(response['_html']);
            });
         });

         function addMom(momid) {

            $('#msg_mom_form').html('');
            event.preventDefault();
            var allow_url = '<?php echo base_url('dashboard/addmom'); ?>';
            var form = $('#momForm')[0];
            var myFormData = new FormData(form);
            $('.mom_loader_div').show();

            $.ajax({
               type: 'POST',
               url: allow_url,
               data: myFormData,
               contentType: false,
               cache: false,
               processData: false,
               contentType: false,
               async: true,

            }).done(function(response) {
               $('.mom_loader_div').hide();

               if (response == '1') {
                  swal('', 'MoM details has been saved', 'success');

                  $('modal').modal({
                     backdrop: "static"
                  });
               } else {
                  swal('', response, 'error');

               }
            });
         }


         function saveAndDownload(momid) {

            //alert();
            $('#msg_mom_form').html('');
            event.preventDefault();
            var allow_url = '<?php echo base_url('dashboard/addmom'); ?>';
            var form = $('#momForm')[0];
            var myFormData = new FormData(form);

            $.ajax({
               type: 'POST',
               url: allow_url,
               data: myFormData,
               contentType: false,
               cache: false,
               processData: false,
               contentType: false,
               async: false,

            }).done(function(response) {
               //        $("#momForm")[0].reset();
               if (response) {
                  //alert(allow_url);
                  window.location.href = '<?php echo base_url('dashboard/mompdf'); ?>/' + momid;
               } else {
                  swal('', response, 'error');
               }
            });
         }



         function saverod(momid) {
          var momid = momid;
            var allow_url = '<?php echo base_url('dashboard/mergeMomPdfRod'); ?>';
           $.ajax({
               type: 'POST',
               url: allow_url,
               data: {
                  momid: momid  },
            }).done(function(response) {
               swal('', response, 'success');
               });
         }




         function deleteMom(momid, ele, meeting_schedule_id) {
            var momid = momid;
            var meeting_schedule_id = meeting_schedule_id;
            var ele = ele;
            var allow_url = '<?php echo base_url('dashboard/deleteMom'); ?>';


            $.ajax({
               type: 'POST',
               url: allow_url,
               data: {
                  momid: momid,
                  meeting_schedule_id: meeting_schedule_id
               },
            }).done(function(response) {
               //swal('', response, 'success');
               ele.parents('.row').remove();
               var rows = $('.conclusion-box').find('.row');
               console.log(rows);
               $.each(rows, function(i, v) {
                  console.log($(v).find('div:first'));
                  if (i != 0)
                     $(v).find('div:first').text(i);
               });
            });
         }


         $(document).on('click', '.adddiscussedpoint', function() {
            var rownumber = $('.conclusion-box').find('.row').length - 1;
; 
            var data = '<div class="row mt-2" id="discussion_1"><div class="col-md-1 sno snattendees"><span style="position: absolute;">' + rownumber + '</span></div><div class="col-md-5 sndiscussion"><span><textarea class="form-control" rows="2" placeholder="Discussion Points" name="meeting_point[]" value=""></textarea></span></div>  <div class="col-md-6 bht sndiscussion"><div class="row1" style="margin-left: -11px;"><div class="col-md-12 " style="position:relative;"><span><textarea class="form-control actionendDiscus" rows="2" placeholder="Action Point"  name="action_taken[' + rownumber + '][]" value="" ></textarea></span><div class="actionDelAdd"><div class="btn btn-default btn-sm level-add addothernew" ><a href="javascript:void(0)" data-ser="' + rownumber + '"><i class="fa fas fa-plus addactionpoint" title="Add Action Point"></i></a></div><div class="btn btn-default btn-sm level-add addothernew" ><a href="javascript:void(0)"><i class="fa fa-trash removedisscussionpoint" style="" title="Delete Discussion Point"></i></a></div></div></div></div></div></div>';
            $(this).parents('.conclusion-box').append(data);
            $(document).on('click', '.removedisscussionpoint', function() {
               $(this).parents('.row').remove();
               var rows = $('.conclusion-box').find('.row');
               $.each(rows, function(i, v) {
                  if (i != 0 && i != 1) {
                     $(v).find('div:first').text(i - 1);
                  }
               });
            })
         });
       
         $(document).on('click', '.addactionpoint', function() {
            var sr_index = $(this).attr('data-ser');
            $(this).parents('.bht').append('<div class="row1 newrow addpointerForaction"style="margin-top:7px; position:relative;margin-left:-11px;"><div class="col-md-12 pr-0"><span><textarea class="form-control addpointerForaction" rows="2" placeholder="Action Point" name="action_taken[' + sr_index + '][]" value="" ></textarea></span></div><span><a href="javascript:void(0)"><i class="fa fa-trash removeactionpoint trashnew" title="Delete Action Point"></i></a></span></div>')
            
         });
         
         $(document).on('click', '.removeactionpoint', function() {
            $(this).parents('.newrow').remove()
         });


         $(document).on('click', '.addAttendeesRow', function() {
            var rownumber = $('.attendeesTable tr').length;
            $(".attendeesTable tbody tr:last-child ").find('.addAttendeesRow').remove();
            $(".attendeesTable tbody tr:last-child ").find('td:last-child').html('<i class="fa fa-trash deleteAttendees" style="color:red;font-size:24px" title="Delete Attendees"></i>');
            var data = '<tr><td class="snattendees">' + rownumber + '</td><td><input class="form-control" type="text" value="" name="attendess_name[]"></td><td><input class="form-control" type="text" value="" name="attendess_designation[]"></td><td><input class="form-control" type="text" value="" name="attendess_organisation[]"></td><td><a href="javascript:void(0)" ><i class="fa fas fa-plus addAttendeesRow" style="color:green;font-size:24px" title="Add Attendees"></i></a></td></tr>';
              // $('[data-toggle="tooltip"]').tooltip();
            $('.attendeesTable').append(data);
     


         });
         $(document).on('click', '.deleteAttendees', function() {
            $(this).parents('tr').remove();
            var rows = $('.attendeesTable').find('tbody').find('tr');
            fixRowsNums(rows);
            $(".attendeesTable tbody tr:last-child ").find('td:last-child').html('<a href="javascript:void(0)" ><i class="fa fas fa-plus addAttendeesRow " title="Add Attendees" style="color:green;font-size:24px"></i></a>');
             // $('[data-toggle="tooltip"]').tooltip();

         });


         $(document).ready(function() {
            //$('#example').DataTable();


            $('#example').dataTable({

               "ordering": false

            });
         })


		$(document).ready(function() {
            $('.eventTabs a[href="#<?= $this->uri->segment(3); ?>"]').trigger('click');
         
            setTimeout(function() {
               $('#request').find('tr').removeClass('border_row');
               $('#upcoming').find('tr').removeClass('border_row');
            }, 5000);

         });
      </script>



</body>

</html>