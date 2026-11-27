<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Stage List</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
        <link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        
        
        
        <?php $this->load->view('common/dashhead');?>
        <style type="text/css">
            @media (min-width: 1280px) and (max-width:2000px){
			hr.Projecthr {
			width: 90% !important;
            }
            .Left_Panel {
            background: #6a0d0c !important;
            min-height: 1000px;
            
            }
            }
            @media (min-width: 1025px) and (max-width:1280px){
			hr.Projecthr {
			width: 73% !important;
            }
            .Left_Panel {
            background: #6a0d0c !important;
            min-height: 1000px;
            
            }
            }
            @media only screen and (-webkit-min-device-pixel-ratio : 1.5), only screen and (min-device-pixel-ratio : 1.5) { 
            hr.Projecthr {
			width: 90% !important;
            }
            .Left_Panel {
           
            min-height: 1000px;
            }
            }
            body {overflow: hidden;}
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
            .btn-primary {
            color: #fff !important;
            background-color: #6a0d0c !important;
            border-color: #ff9f00;
            padding: 5px;
            font-size: 12px;
            font-weight: 500;
            }
            input.form-control {
            font-size: 12px !important;
            box-shadow: none !important;
            }
            input#stage_name {
            background: white !important;
            color: black !important;
            border: none;
            border-radius: 10px;
            padding: 11px !important;
            height: 29px;
            font-size: 12px;
            position: relative;
            left: 7px;
            width: 100% !important;
            margin-right: 9px;
            }
            .Search-Sec {
            color: white !important;
            background: #ff9f00 !important;
            border: none !important;
            }
            /* .Projecthr {
            border: 1px solid #ff9f00;
            width: 73%;
            margin-left: -5px;
            margin-top: 10px;
            }*/
            table.dataTable>thead>tr>th:not(.sorting_disabled), table.dataTable>thead>tr>td:not(.sorting_disabled) {
            padding-right: 30px;
            }
            .task_table_list thead tr th:nth-child(odd) {
            background: #6a0d0c !important;
            color: white;
            font-size: 12px;
            }
            .task_table_list thead tr th:nth-child(even) {
            background: #6a0d0c !important;
            color: white;
            font-size: 12px;
            white-space: nowrap;
            }
            /* hr.Projecthr {
            border: 1px solid #ff9f00;
            z-index: 0;
            margin-top: -48px;
            width: 73%;
            margin-left: 110px;
            }*/
            ::-webkit-input-placeholder {
            color:#c9c9c9 !important;
            }
            
            ::-moz-placeholder {
            color:#c9c9c9 !important;
            }
            
            ::-ms-placeholder {
            color:#c9c9c9 !important;
            }
            
            ::placeholder {
            color:#c9c9c9 !important;
            }
            
            #agency_filter input::placeholder {
            color: #c9c9c9 !important;
            }
            
            ::-webkit-scrollbar {
            width: 5px;
            }
            
            /* Track */
            ::-webkit-scrollbar-track {
            box-shadow: inset 0 0 5px grey; 
            border-radius: 10px;
            }
            
            /* Handle */
            ::-webkit-scrollbar-thumb {
            background: #ff9f00; 
            border-radius: 10px;
            }
            
            /* Handle on hover */
            ::-webkit-scrollbar-thumb:hover {
            background: gray; 
            }
            a.btn.btn-success.btn-sm {
            margin-left: 0%;
            margin-bottom: 5px !important;
            }
            .spaceFromTop{
            margin-top: 19px;
            }
            .page-title-box h4 {
            background: #f6f6f9;
            z-index: 1;
            position: relative;
            }
            /* Line CSS */
            hr.Projecthr {
            border: 1px solid #ff9f00;
			width: 100%;
			margin-left: 0px;
			margin-top: 0px;
			position: absolute;
			top: 10px;
			left: 0px;
			}
			.page-title-box .list-inline-item {
			background: #f8f8fb;
			position: relative;
			z-index: 1;
			padding-right: 8px;
			}
			
			.page-title-box .page-title-right {
			padding-left: 8px;
			background: #f8f8fb;
			z-index: 1;
			}
            .page-title-box h4 {
            text-transform: initial;
            font-weight: 600;
            font-size: 16px!important;
            background: #f8f8fb !important;
            z-index: 11;
            }
            .page-title-box .breadcrumb {
            background-color: #f8f8fb !important;
            padding: 0;
            width: 102%;
            }
            .page-title-box {
            padding-bottom: 12px !important;
            }
            /* Line CSS */      
            a.btn.btn-success.btn-sm {
            margin-left: 0%;
            margin-bottom: 5px !important;
            background:#8b6191 !important;
            color:#fff!important;
            }
            .dataTables_scrollBody thead{display:none;}
            .Width1 {
            width: 7.1% !important;
            }
            
           .Width2 {
    width: 65.4% !important;
}
            
           .Width3 {
    width: 18.2% !important;
}
            .err_cls {
                color:#ffee00 !important
            }
            
            .err_cls::before {
            
            color:#ffee00 !important
            }
            .savesuccessOpt {
            margin-top: -18px !important;
            }
            .savesuccessOpt1 {
            background: none;
            border: none;
            margin-bottom: 7px;
            color: yellow;
            font-size: 11px;
            text-align: center;
            }
            
            
            i.fa.fa-times-circle {
            position: absolute;
            top: 6px;
            font-size: 10px;
            left: 56px;
            color: red;
            
            }
            i.fa.fa-check-circle {
            color: #00ff22;
            position: absolute;
            top: 6px;
            left: 28px;
            font-size: 10px;
            
            }
            .ullistforerr {
            color: #f66868;
            }
            
            .ullistforerr ul {
            padding-left: 21px;
            font-size: 11px;
            }
            .card-body p {
            margin-bottom: 0px;
            }


.savesuccessOpt1.err_cls::before {
    content: "\f057";
    font-family: fontawesome;
}
.savesuccessOpt1::before {
    content: "\f046";
    font-family: 'FontAwesome';
}
 @media screen and (min-width: 1920px) {
                .dataTables_scrollHeadInner {
                    width: 100% !important;
                }

                table.datatable.table.table-striped.table-bordered.task_table_list.dataTable.no-footer {
                    width: 100% !important;
                }
               
                .card-title {
                    font-size: 18px;
                }
               

                .card-title {
                    font-size: 18px;
                }

                .col-form-label {
                    font-size: 15px;
                }

                input.form-control {
                    font-size: 15px !important;
                }

                .form-control {
                    font-size: 1;
                }

               label {
                    font-size: 17px;
                }
                .task_table_list thead tr th {
                    font-size: 16px !important;
                }

                table.table-bordered.dataTable tbody td {
                    font-size: 16px !important;
                }

                div.dataTables_wrapper div.dataTables_length select {
                    font-size: 16px;
                }
               
input#insert_stage {
    font-size: 16px;
    padding: 8px 15px;
}

input#stage_name {
    height: 38px;
    font-size: 15px;
}

.switch-field input {
    padding: 14px;
}

.switch-field label {
    padding: 10px;
    font-size: 18px;
}
.savesuccessOpt1 {
    font-size: 18px;
}
a.btn.btn-success.btn-sm {
    font-size: 17px;
}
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
                        <div class="container-fluid p-0">
                            <div class="row">
                                <div  class="<?php if(!userPermission('add_stage') && !$this->uri->segment(3)) echo "col-md-12";else echo "col-md-9" ?>"> 
                                    <div class="projectline topspace-20" style="    position: relative;">
                                        <div class="page-title-box d-flex align-items-center justify-content-between">
                                            <h4 class="mb-0 font-size-16 text-nowrap">Stage List</h4>
                                            <div class="page-title-right">
                                                <ol class="breadcrumb m-0">
                                                    <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                                                    <li class="breadcrumb-item active">Stage List</li>
                                                </ol>
                                            </div>
                                        </div>
                                        <hr class="Projecthr">
                                    </div>
                                    <div class="card ">
                                        <div class="card-body">
                                            
                                            <div class="">
                                                <div class="table-responsive mb-0">
                                                    
                                                    
                                                    <!-- <div class="table-responsive mb-0"> -->
                                                    <table id="agency" class="datatable table table-striped table-bordered task_table_list">
                                                        <thead>
                                                            <tr>
                                                                <th class="text-center Width1">S.No.</th>
                                                                <th class="text-left Width2 text-left">Stage Name</th>
                                                                <th class="text-center Width3">Status</th>
                                                                <?php if(userPermission('update_stage')){ ?>
                                                                    <th class="text-center">Action</th>
                                                                <?php } ?>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            
                                                            <?php if (isset($stage) && !empty($stage)) {
                                                                $i = 1;
                                                                foreach ($stage as $result) { ?>
                                                                <tr>
                                                                    <td class="text-center Width1 "><?=$i?> </td>
                                                                    <td class="Width2"><?=$result->stage_name?></td>
                                                                    <td class="text-center Width3"><?= ($result->stage_status == 1)?'Active':'Inactive'?></td>
                                                                    <?php if(userPermission('update_stage')){ ?>
                                                                        <td class="text-center"><a href="<?=base_url('master/stage/'.$result->project_stage_id)?>"  title="Edit Stage Details">
                                                                        <i class="fa fa-edit color_green"></i> </a></td>
                                                                    <?php } ?>
                                                                </tr>
                                                                
                                                                <?php $i++;
                                                                } } ?>
                                                                
                                                                
                                                        </tbody>
                                                    </table>
                                                    <!-- </div> -->
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div> <!-- end col -->
                                </div> <!-- end row -->
                                
                                <?php if(userPermission('add_stage') || $this->uri->segment(3)){ ?>
                                    <div class="col-md-3 Left_Panel ">
                                        
                                        <div class="">
                                            <div class="card-body">
                                                <p class="card-title display-4 mb-3 text-light text-center"><?php if(isset($edit_stage) && !empty($edit_stage)) echo 'Update Stage'; else echo 'Add New Stage';?></p>
                                                <?php if(userPermission('add_stage') && !empty($edit_stage)) { ?>
                                                    <div class="text-center">
                                                        <a style="margin-bottom: 13px !important;" class="btn btn-success btn-sm mb-4 stageViewBtn" title="Click to add stage" href="<?= base_url('master/stage'); ?>"><i class="fas fa-plus"></i> Add New Stage</a>
                                                    </div>
                                                    
                                                <?php } ?>
                                                
                                                
                                                <?php if(!empty($this->session->flashdata('message'))){ ?>
                                                    <p class="mb-2 alert alert-primary alert-dismissable savesuccessOpt1 <?php if(!empty($this->session->flashdata('is_error')) && @$this->session->flashdata('is_error')==1){ echo ' err_cls'; } ?>" role="alert"  >
                                                    <?php echo $this->session->flashdata('message'); unset($_SESSION['message']); }?> 
													<?php if(!empty($this->session->flashdata('pro_list'))){ 
                                                    $pro_list = $this->session->flashdata('pro_list'); ?>
                                                    <div class="ullistforerr">
														<ul>
                                                            <?php foreach($pro_list as $proVal){ ?>
                                                                <li><?php echo$proVal->project_title; ?> </li>
                                                            <?php } ?>
                                                        </ul>
                                                    </div>
                                                    <?php } ?>
                                                    <?php  if(!empty($this->session->flashdata('is_error')) && @$this->session->flashdata('is_error')==1){ echo ' ';}else{ /* echo '<i class="fa fa-check-circle alert-dismissable" aria-hidden="true"></i>'; */} ?>
                                                    
                                                </p> 
                                                
                                                <!-- add agency form -->
                                                
                                                <form id="agency_form" class="outer-repeater float-none" action="<?= base_url('master/insertAndUpdateStageData'); ?>" method="POST" onsubmit="return validateForm()">      
                                                    <input type="hidden" class="txt_csrfname" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">                  
                                                    
                                                    <?php if(isset($edit_stage) && !empty($edit_stage)){ ?> 
                                                        <input name="stage_edit_id" value="<?=$edit_stage->project_stage_id?>" type="hidden" />
                                                    <?php  } ?>                           
                                                    
                                                    <div class="clearfix"></div>
                                                    
                                                    <div class="">
                                                        
                                                        <div class="d-flex w-100">
                                                            <label class="col-form-label col-lg-3 text-light text-nowrap col-xl-3 col-md-6 mt-1">Stage Name</label>
                                                            
                                                            <input class="form-control mt-2 ml-4" type="text" onkeyup="leftTrim(this)" onkeypress="return withoutspecialnumeric(event)"  name="stage_name" id="stage_name" placeholder="Enter Stage Name" value="<?php if(isset($edit_stage) && !empty($edit_stage)) echo $edit_stage->stage_name; ?><?php if(!empty($this->session->flashdata('stage_name'))){ echo $this->session->flashdata('stage_name'); unset($_SESSION['stage_name']); }?>" >
                                                            
                                                        </div>
                                                        <span id="error_stage_name" class="text-danger"></span>
                                                    </div>
                                                    
                                                    
                                                    <div class="col-md-12">
                                                        <div class=" row">
                                                            <label class="col-form-label col-lg-12 text-light">Status</label>
                                                            <div class="col-lg-12" style="padding-right: 0px;">
                                                                <div class=" input-group">
                                                                    <div class="switch-field">
                                                                        <input type="radio" id="active"  name="stage_status" value="1" checked <?php if(isset($edit_stage) && $edit_stage->stage_status == 1) echo "checked";  ?> />
                                                                        <label for="active">Active</label>
                                                                        <input type="radio" id="inactive" name="stage_status" value="0" <?php if(isset($edit_stage) && $edit_stage->stage_status == 0) echo "checked";  ?> />
                                                                        <label for="inactive">Inactive</label>
                                                                    </div>
                                                                    
                                                                </div>
                                                                <span id="error_stage_status" class="text-danger"></span> 
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="row justify-content-end">
                                                        <div class="col-lg-12 text-center">
                                                            <ul class="list-inline">
                                                                <li class="list-inline-item">
                                                                    <input style="margin-top:20px;" class="btn btn-primary createTask red-tooltip" data-placement="bottom" title="Click to save Stage"  type="submit" name="insert_stage"  id="insert_stage" value="Save Stage">
                                                                </li>
                                                                
                                                            </ul>
                                                        </div>
                                                    </div>                          
                                                    
                                                    
                                                    
                                                    
                                                </form>
                                                
                                                
                                                
                                                <!-- add agency form -->
                                                
                                                </div>  </div>
                                                </div><!-- container-fluid -->
                                                <?php } ?>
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
                                                
                                                
                                                <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
                                                <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
                                                
                                                <!-- Init js -->
                                                <script src="js/table-responsive.init.js"></script>
                                                
                                                <?php if(empty($this->session->flashdata('pro_list'))){  ?>
                                                <script> setTimeout(function() { $(".alert-dismissable").hide(); }, 5000);</script>
                                                <?php } ?>                
                                                
                                                <script type="text/javascript">
                                                
                                                
                                                
                                                $(function(){
                                                $("#agency").dataTable({
                                                "autoWidth": false,
                                                scrollY: '310px',
                                                scrollCollapse: true,
                                                "pagingType": "simple_numbers",
                                                language: {
                                                searchPlaceholder: "Type keywords"
                                                },
                                                "dom": '<"row"<"pull-left col-md-6"f><"pull-right col-md-6"l>>t<"row"<"col-md-6"i><"col-md-6"p>>'
                                                });
                                                })
                                                // $(function(){
                                                //     $("#agency").dataTable();
                                                //   })
                                                </script>
                                                
                                                
                                                <script>
                                                
                                                $(".form-control").click(function(){
                                                $(this).parents(".bmd-form-group").siblings(".bmd-label-floating").addClass("is-focused");
                                                });
                                                
                                                $('#toggleFilter').click(function(event) {
                                                $('.filter_prodcuts').slideToggle();
                                                });
                                                
                                                
                                                
                                                
                                                </script>
                                                
                                                <script>
                                                
                                                
                                                
                                                function validateForm()
                                                {
                                                
                                                var stage_name = $('#stage_name').val();
                                                
                                                
                                                if(stage_name == ''){
                                                $('#error_stage_name').html('Please enter stage name');
                                                $('html,body').animate({scrollTop: $("#stage_name").offset().top - 190},'slow');
                                                return false;
                                                }
                                                else{
                                                $('#error_stage_name').html('');
                                                }
                                                
                                                }
                                                </script>
                                                
                                                <script>
                                                $(function() {
                                                $("[name=agency_length]").removeClass('custom-select'); 
                                                });
                                                
                                                
                                                
                                                </script>
                                                <script>
                                                $(function() {
                                                $("[name=project_length]").removeClass('custom-select'); 
                                                });
                                                $(document).ready(function(){
                                                $('[data-toggle="tooltip"]').tooltip();   
                                                });
                                                
                                                
                                                
                                                </script>
                                                </body>
                                                </html>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    