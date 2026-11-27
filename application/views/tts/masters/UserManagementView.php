<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Add/Edit User</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('tts/common/dashhead');?>
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">

        <style>
          
        .top_btns_action{
            float: none;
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
            <?php $this->load->view('tts/common/dashheader');?>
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
                                        <li class="list-inline-item"><h4 class="mb-0 font-size-18">Add/Edit User</h4></li>
                                    </ul>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="<?=base_url('tts/dashboard');?>">Home</a></li>
                                            <li class="breadcrumb-item active">Add/Edit User</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                <?php if(!empty($this->session->flashdata('message'))){ ?>
                                <p class="alert alert-primary alert-dismissable" role="alert">
                                    <?php echo $this->session->flashdata('message'); }?> 
                                </p> 
                                        <div class="">
                                            <div class="table-responsive mb-0">
                                                <div class="row" style="width: 100%;margin: 0;">
                                                    <div class="col-md-6 pr-0">
                                                        <ul class="list-inline top_btns_action">
                                                            <li class="list-inline-item">
                                                                <a href="<?=base_url('tts/master/addedituser');?>" id="" class="btn btn-raised btn-sm btn-success"><i class="fas fa-plus"></i> Create User</a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>

                                                <table id="project" class="datatable table table-striped table-bordered user_table_list project">
<!--                                                     <thead>
                                                        <tr>
                                                            <th>S.No.</th>
                                                            <th>Name</th>
                                                             <th class="text-center">Username</th>
                                                             <th class="text-center">Email</th>
                                                             <th class="text-center">Mobile</th>
                                                             <th class="text-center">Role</th>
                                                            <th class="text-center">Status</th>
                                                            <th class="text-center">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <th>1</th>
                                                            <th>Rahul</th>
                                                            <td class="text-center">Rahul Sharma</td>
                                                            <td class="text-center">rahul123@gmail.com</td>
                                                            <td class="text-center">1234567890</td>
                                                            <td class="text-center">Admin</td>
                                                            <td class="text-center listingStatus"><span class="badge badge-danger">Inactive</span></td>
                                                            <td class="text-center">
                                                                <ul class="list-inline actions_btn">
                                                                    <a href="edit-user.php"><li class="list-inline-item"><i class="fa fa-edit color_green"></i></li></a>

                                                                </ul>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>2</th>
                                                            <th>Rahul</th>
                                                            <td class="text-center">Rahul Sharma</td>
                                                            <td class="text-center">rahul123@gmail.com</td>
                                                            <td class="text-center">1234567890</td>
                                                            <td class="text-center">Approver</td>
                                                            <td class="text-center listingStatus"><span class="badge badge-success">Active</span></td>
                                                            <td class="text-center">
                                                                <ul class="list-inline actions_btn">
                                                                    <a href="edit-user.php"><li class="list-inline-item"><i class="fa fa-edit color_green"></i></li></a>
                                                                    
                                                                </ul>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>3</th>
                                                            <th>Rahul</th>
                                                            <td class="text-center">Rahul Sharma</td>
                                                            <td class="text-center">rahul123@gmail.com</td>
                                                            <td class="text-center">1234567890</td>
                                                            <td class="text-center">User</td>
                                                            <td class="text-center listingStatus"><span class="badge badge-success">Active</span></td>
                                                            <td class="text-center">
                                                                <ul class="list-inline actions_btn">
                                                                    <a href="edit-user.php"><li class="list-inline-item"><i class="fa fa-edit color_green"></i></li></a>
                                                                    
                                                                </ul>
                                                            </td>
                                                        </tr>
                                                    </tbody> -->

                                                      <thead>
                                                        <tr>
                                                            <th>S.No.</th>
                                                            <th>Name</th>
                                                             <th class="text-center">Username</th>
                                                             <th class="text-center">Email</th>
                                                             <th class="text-center">Mobile</th>
                                                             <th class="text-center">Role</th>
                                                            <th class="text-center">Status</th>
                                                            <th class="text-center">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="ajax_list">

                                            <?php if (isset($users) && !empty($users)) {
                                                        $i = 1;
                                                            foreach ($users as $user) { ?>
                                                        <tr class="user-dynamic-<?=$user->user_id;?>">
                                                            <td class=""><?=$i?> </td>
                                                            <td class=""><?=$user->user_full_name?></td>
                                                            <td class=""><?=$user->user_name?></td>
                                                            <td class=""><?=$user->user_email?></td>
                                                            <td class=""><?=$user->user_mobile?></td>
                                                            <td class=""><?=$user->tts_role_id?></td>
                                                            <td class=""><?= ($user->user_status == 1)?'Active':'Inactive'?></td>
                                                            <td class="text-center">
                                                                <ul class="list-inline">
                                                                <li class="list-inline-item"><a href="<?=base_url('tts/master/addedituser/'.encrypt($user->user_id))?>"><i class="fa fa-edit color_green"></i> </a></li>
                                                                <li class="list-inline-item"><a href="javascript:void(0)" class="deleteUser" onclick="deleteUser(<?=$user->user_id;?>)"><i class="fa fa-trash color_red"></i> </a></li>
                                                            </ul>
                                                            </td>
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

               <?php $this->load->view('tts/common/dashfooter');?>
                    </div>
                    <!-- end main content-->

                </div>
            </div>
            <!-- END layout-wrapper -->

            <!-- JAVASCRIPT -->
        <?php $this->load->view('tts/common/dashfoot');?>
            <script src="<?=base_url('assets/tts/js/tasklist.init.js');?>"></script>

            <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.9.4/jquery.dataTables.min.js"></script> -->
            <!-- <script src="js/bootstrap-datepicker.min.js"></script> -->

            <!-- Init js -->
            <!-- <script src="js/table-responsive.init.js"></script> -->
            <script src="<?=base_url('assets/tts/js/app.jss');?>"></script><script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
            <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>

            <script>
                $('.addTaskStatus').click(function(event) {
                    swal({
                        title : 'Task has been added successfully',
                        html : '',
                        type: 'success'
                    }).then((result) => {
                        if (result.value) {
                            window.location.href = "task-status-management.php";
                        }
                    })

                }); 
            //         $('.deleteevent').click(function() {
            //     swal({
            //         title: 'Are you sure?',
            //         text: "You won't be able to revert this !",
            //         type: 'warning',
            //         showCancelButton: true,
            //         confirmButtonColor: '#3085d6',
            //         cancelButtonColor: '#d33',
            //         confirmButtonText: 'Yes, delete it !'
            //     }).then((result) => {
            //         if (result.value) {
            //             swal(
            //                 'Deleted!',
            //                 'Task has been deleted.',
            //                 'success'
            //                 )
            //         }

            //     })
            // });
            $(".form-control").click(function(){
                $(this).parents(".bmd-form-group").siblings(".bmd-label-floating").addClass("is-focused");
            });

            $('#toggleFilter').click(function(event) {
                $('.filter_prodcuts').slideToggle();
            });
        </script>

        <script type="text/javascript">
            $(function(){
                        $("#project").dataTable({
                             "pagingType": "simple_numbers",
                              language: {
                                    searchPlaceholder: "Search by name"
                                },
                                 "dom": '<"row"<"pull-left col-md-6"f><"pull-right col-md-6"l>>t<"row"<"col-md-6"i><"col-md-6"p>>'
                        });
                      })
            // $(function(){
            //     $(".project").dataTable({
            //        "pagingType": "simple_numbers"
            //    });
            // });



    function deleteUser(user_id){
  //  alert(project_task_id);
    swal({
        title: 'Are you sure you want to delete?',
        text: "",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Delete'
    }).then((result) => {
        if (result.value) {
            $.ajax({
                url: '<?=base_url('tts/master/deleteUser');?>',
                type: 'POST',
                data: {user_id:user_id},
                success: function (response) {
                     var res = JSON.parse(response);
                    if(res.status==1){
                        swal(
                            '',
                            res.message,
                            'success'
                            )
                        $('.user-dynamic-'+user_id).remove();
                       // $('#activity_tr_'+activity_id).remove();
                        //jQuery("#tab3-tab").trigger("click");
                    }else{
                        swal("",res.message);
                    }
                }
            });
        }
    })
}

        </script>
    </body>
    </html>