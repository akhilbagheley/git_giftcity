<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Suvidha Centre List</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
        <link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
        
        <?php $this->load->view('common/dashhead');?>
        <style type="text/css">
            /* width */
            ::-webkit-scrollbar {
            width: 5px;
            }
            
            /* Track */
            ::-webkit-scrollbar-track {
            box-shadow: inset 0 0 5px grey; 
            border-radius: 10px;
            }
            .card-body {
            padding: 5px;
            }
            
            /* Handle */
            ::-webkit-scrollbar-thumb {
            background: orange; 
            border-radius: 10px;
            }
            
            /* Handle on hover */
            ::-webkit-scrollbar-thumb:hover {
            background: gray; 
            }
            
            .switch-field label{ width: 50% }
            .dataTables_filter input { width: 200px !important; }
            .dataTables_length{text-align: right;}
            .dataTables_filter{text-align: left !important;}
            .Projecthr {
            border: 1px solid #ff9f00;
            width: 67%;
            margin-left: -8px;
            }
            .task_table_list thead tr th:nth-child(odd) {
            background: #2dc1fe !important;
            color: white;
            font-size: 12px;
            }
            .task_table_list thead tr th:nth-child(even) {
            background: #2DC1FE !important;
            color: white;
            font-size: 12px;
            white-space: nowrap;
            }
            
            .Projecthr {
            border: 1px solid #ff9f00;
            width: 67%;
            margin-left: 0px;
            position: relative;
            top: -4px;
            }
            
            input {
            background: #ffffff !important;
            }
            table.dataTable>thead>tr>th:not(.sorting_disabled), table.dataTable>thead>tr>td:not(.sorting_disabled) {
            padding-right: 0px;
            }
            table.dataTable>thead>tr>th:not(.sorting_disabled), table.dataTable>thead>tr>td:not(.sorting_disabled) {
            padding-right: 5px;
            Padding-left: 6px;
            }
            .breadcrumb {
            background: none !important;
            }
            .dataTables_scrollBody thead {
            display: none !important;
            }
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
            a.btn.btn-primary.btn-sm {
            border: none;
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
            @media (min-width: 1280px) and (max-width:2000px){
            .Projecthr {
            
            }
            
            }
            
            @media screen and (min-width: 1025px) and (max-width: 1280px) {
            .Projecthr {
           
            }
            }
            div.dataTables_wrapper div.dataTables_length label {
    font-weight: normal;
    text-align: left;
    white-space: nowrap;
    margin-left: -310px;
}
            a.btn.btn-raised.btn-sm.btn-success {
    background: #3bbb65;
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
                            
                            <!--start page title-->
                            <div class="topspace-20" style="    position: relative;">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <ul class="list-inline project_name_drop">
                                        <li class="list-inline-item"> <h4 class="mb-0 font-size-16 text-nowrap">Suvidha Centre List</h4></li>
										<!--
                                         <?php if(userPermission('add_project')){ ?>
                                        <li class="list-inline-item"><a href="<?= base_url('master/insertAndUpdateProjectData'); ?>" id="" class="btn btn-raised btn-sm btn-success red-tooltip" data-placement="bottom" title="Click to add Suvidha Centre"><i class="fas fa-plus"></i> <strong>Add New Suvidha Centre</strong></a></li>
                                        <?php } ?>
										-->
                                     </ul>
                                
                                              
                                    
                                   
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
                                            <li class="breadcrumb-item active">Suvidha Centre List</li>
                                        </ol>
                                    </div>
                                </div>
                                <hr class="Projecthr">
                            </div>
                            <!--end page title-->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-body">
                                        <?php if(!empty($this->session->flashdata('message'))){ ?>
                                            <p class="alert alert-primary alert-dismissable" role="alert">
                                            <?php echo $this->session->flashdata('message'); unset($_SESSION['message']); }?> 
                                        </p>   
                                        <div class="topspace-20">
                                            <div class="table-responsive mb-0 pt-3"  style="overflow-x: hidden;">
                                                <!-- <?php if(userPermission('add_project')){ ?>
                                                    <div class="row" style="width: 100%;margin: 0;">
                                                        <div class="col-md-12  pl-0 mt-2">
                                                            <ul class="list-inline top_btns_action float-right">
                                                                
                                                                
                                                                <li class="list-inline-item">
                                                                    <a href="<?= base_url('master/insertAndUpdateProjectData'); ?>" id="" class="btn btn-raised btn-sm btn-success"><i class="fas fa-plus"></i> <strong>Add New Suvidha Centre</strong></a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                <?php } ?> -->
                                                
                                                <div class="row topspace-20">
                                                    <div class="col-md-12">
                                                        <div class="card">
                                                            <div class="card-body">
                                                                <?php if(!empty($this->session->flashdata('message'))){ ?>
                                                                    <p class="alert alert-primary alert-dismissable" role="alert">
                                                                    <?php echo $this->session->flashdata('message');  unset($_SESSION['message']); }?> 
                                                                </p>   
                                                                <div class="">
                                                                <div class="table-responsive mb-0"  style="overflow-x: hidden;">
                                                                <?php if(userPermission('add_project')){ ?>
                                                                
                                                                <?php } ?>
                                                                
                                                                
                                                                <!-- <div class="table-responsive mb-0"> -->
                                                                <table id="project" class="datatable table table-striped table-bordered task_table_list">
                                                                <thead>
                                                                <tr>
                                                                <th class="text-center">S.No.</th>
                                                                <th style="width: 25%" class="text-left">Suvidha Centre</th>
                                                                <th  class="text-center" style="width: 15%" class="text-center">Start Date</th>
                                                                <th class="text-center" style="width: 10%" class="text-center">Completion Date</th>
                                                                <th class="text-center" style="width:23%" class="text-center">Physical Progress </th>
                                                                <th class="text-center" class="text-center">Status</th>
                                                                <!--  <th style="width: 15%" class="text-center">Created on</th> 
                                                                <?php if(userPermission('update_project')){ ?>
                                                                <th class="text-center">Action</th>
                                                                <?php } ?>
                                                                -->
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                <?php if (isset($projects) && !empty($projects)) {
                                                                $i = 1;
                                                                foreach ($projects as $project) { ?>
                                                                <tr>
                                                                <td class=" text-center"><?=$i?> </td>
                                                                <td class=""  style="width: 25%"><?=$project->project_title?></td>
                                                                <td style="width: 15%" class=" text-center"><?=($project->project_start_date!='NA') ? date('d-m-Y', strtotime($project->project_start_date)) : 'NA'?></td>
                                                                <td style="width: 10%" class=" text-center"><?=($project->project_completion_date!='NA') ? date('d-m-Y', strtotime($project->project_completion_date)) : 'NA'?></td>
                                                                <td style="width:23%" class="text-center"><?=$project->phycisal_progress?> %</td>

                                                                <td class="text-center"><?= ($project->project_status == 1)?'Active':'Inactive'?></td>
																<!--
                                                                <?php if(userPermission('update_project')){ ?>
                                                                <td class="text-center"><a href="<?=base_url('master/insertAndUpdateProjectData/'.$project->project_id)?>"  title="Edit Suvidha Centre Details"><i class="fa fa-edit color_green"></i> </a></td>
                                                                <?php } ?>
																-->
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
                                                                
                                                                <!-- Init js -->
                                                                <script src="js/table-responsive.init.js"></script>
                                                                
                                                                <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
                                                                <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
                                                                
                                                                
                                                                
                                                                
                                                                
                                                                <script type="text/javascript">
                                                                $(function(){
                                                                $("#project").dataTable({
                                                                "pagingType": "simple_numbers",
                                                                
                                                                language: {
                                                                searchPlaceholder: "Type keywords"
                                                                },
                                                                "dom": '<"row"<"pull-left col-md-6"f><"pull-right col-md-6"l>>t<"row"<"col-md-6"i><"col-md-6"p>>'
                                                                });
                                                                })
                                                                
                                                                
                                                                $(document).ready(function() {
                                                                $('#example').DataTable();
                                                                } );
                                                                </script>
                                                                
                                                                
                                                                <script>
                                                                $('.deleteevent').click(function() {
                                                                swal({
                                                                title: 'Are you sure?',
                                                                text: "You won't be able to revert this !",
                                                                type: 'warning',
                                                                showCancelButton: true,
                                                                confirmButtonColor: '#3085d6',
                                                                cancelButtonColor: '#d33',
                                                                confirmButtonText: 'Yes, delete it !'
                                                                }).then((result) => {
                                                                if (result.value) {
                                                                swal(
                                                                'Deleted!',
                                                                'Project has been deleted.',
                                                                'success'
                                                                )
                                                                }
                                                                
                                                                })
                                                                });
                                                                $(".form-control").click(function(){
                                                                $(this).parents(".bmd-form-group").siblings(".bmd-label-floating").addClass("is-focused");
                                                                });
                                                                
                                                                $('#toggleFilter').click(function(event) {
                                                                $('.filter_prodcuts').slideToggle();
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