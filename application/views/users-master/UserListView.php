<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>User List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
   <!-- DataTables CSS -->
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>
   


<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main>
        <div class="main-view-area user__list-view">
            <div class="page-header-view py-2 mb-3">
                <div class="container-fluid">
                    <div class="page-top-title page-header m-0">
                        <h2>
                            <?= $this->lang->line('user_list'); ?>
                        </h2>
                        <div class="btn-toolbar">
                            <?php if (userPermission('add_user')) { ?>
                                <a href="<?= base_url('Usersmaster/insertAndUpdateUserData'); ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i>
                                    <span class="btn-text"><?= $this->lang->line('add_new_user'); ?></span>
                                </a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid"> 
                    <?php if (!empty($this->session->flashdata('message'))) { ?>
                        <p class="alert alert-primary alert-dismissable savesuccessOpt" role="alert">
                        <?php echo $this->session->flashdata('message');
                        unset($_SESSION['message']);
                    } ?>
                        </p>
                        <div class="">
                            <div class="table-responsive mb-0">
                                <div class="row" style="width: 100%;margin: 0;">

                                    <div class="col-md-6 text-left pl-0">
                                        <?php if ($this->session->userdata('cv_agency_id') == CPWD_AGENCY_ID) { ?>
                                            <ul class="list-inline filter_products_list user_agency_drop">
                                                <li class="list-inline-item">
                                                    <h4 class="card-title mb-2">Select Agency:</h4>
                                                </li>
                                                <li class="list-inline-item width-35">
                                                    <div class="form-group bmd-form-group">
                                                        <span id="error_agency_id" class="text-danger"></span>
                                                        <select class="form-control" id="agency_id">
                                                            <option selected value="">Select Agency</option>
                                                            <?php if (!empty($agencies)) {
                                                                foreach ($agencies as $agenciey) { ?>
                                                                    <option value="<?= $agenciey->agency_id; ?>"><?= $agenciey->agency_name; ?></option>
                                                            <?php  }
                                                            } ?>
                                                        </select>
                                                    </div>
                                                </li>
                                                <li class="list-inline-item">
                                                    <ul class="btn-container filter_search_button list-inline">
                                                        <li class="list-inline-item"><a href="javascript:void(0)" class="btn btn-raised btn-sm btn_proceed search_btn" id="search_user" style="color: #fff;"><i class="fas fa-search"></i> Search</a></li>
                                                        <li class="list-inline-item"><a href="javascript:void(0)" class="btn btn-raised btn-sm btn_proceed search_btn clear_btn" style="color: #fff;"><i class="fas fa-sync"></i> Refresh</a></li>
                                                    </ul>
                                                </li>

                                            </ul>
                                        <?php } ?>
                                    </div>
                                    <?php if (userPermission('add_user')) { ?>
                                        <div class="col-md-6 text-right pr-0">
                                            <ul class="list-inline top_btns_action">
                                                <!-- <li class="list-inline-item">
                                                                <a href="javascript:void(0)" class="btn btn-raised btn-sm filter_btn" id="toggleFilter"><i class="fas fa-filter"></i> Filter</a>
                                                                </li> -->

                                                <li class="list-inline-item">
                                                    <!-- <a href="<?= base_url('Usersmaster/insertAndUpdateUserData'); ?>" id="" class="btn btn-raised btn-sm btn-success"><i class="fas fa-plus"></i> Add New User</a>-->
                                                </li>
                                            </ul>
                                        </div>
                                    <?php } ?>
                                </div>

                                <!-- <div class="table-responsive mb-0"> -->
                                <table id="agency" class="datatable table table-striped table-bordered task_table_list">
                                    <thead>
                                        <tr>
                                            <th width="6%" class="text-center"><?= $this->lang->line('s_no'); ?>.</th>
                                            <th class="text-left" width="20%"><?= $this->lang->line('name'); ?></th>
                                            <th class="text-left" width="20%">Designation</th>
                                            <th width=""><?= $this->lang->line('username'); ?></th>
                                            <th class="text-center"><?= $this->lang->line('email'); ?></th>
                                            <th class="text-center" width="13%"><?= $this->lang->line('mobile'); ?></th>
                                            <th class="text-center"><?= $this->lang->line('agency'); ?></th>
                                            <th class="text-center" width="18%"><?= $this->lang->line('created_by'); ?></th>

                                            <th class="text-center" width="10%"><?= $this->lang->line('status'); ?></th>
                                            <!-- <th class="text-center">Created On</th> -->

                                            <th class="text-center" width="5%" class="text-center"><?= $this->lang->line('action'); ?></th>

                                        </tr>
                                    </thead>
                                    <tbody id="ajax_list">

                                        <?php if (isset($users) && !empty($users)) {
                                            $i = 1;
                                            foreach ($users as $user) { ?>
                                                <tr class="text-left user-dynamic-<?= $user->user_id; ?>">
                                                    <td class="text-center"><?= $i ?> </td>
                                                    <td class="text-left"><?= $user->user_full_name ?></td>
                                                    <td class="text-left"><?php if (!empty($user->designation_name)) { ?>
                                                        <?= $user->designation_name . ' (Level ' . $user->gift_level . ')' ?>
                                                    <?php } ?>
                                                    </td>
                                                    <td width="15%" class="text-center"><?= $user->user_name ?></td>
                                                    <td class="text-center"><?= $user->user_email ?></td>
                                                    <td class="text-center"><?= $user->user_mobile ?></td>
                                                    <td class="text-center"><?= $user->agency_id ?></td>
                                                    <td class="text-center"><?= $user->createdby ?></td>

                                                    <td class="text-center"><?= ($user->user_status == 1) ? 'Active' : 'Inactive' ?></td>
                                                    <!-- <td class=""><?= date('d-m-Y H:i:s', strtotime($user->created_on)) ?></td> -->
                                                    <td class="text-center" width="7%">
                                                        <ul class="list-inline">
                                                            <?php if ($user->created_by == $this->session->userdata('cv_user_id') || userPermission('update_user') || userPermission('delete_user')) { ?>
                                                                <?php if ($user->created_by == $this->session->userdata('cv_user_id')) { ?>
                                                                    <li class="list-inline-item text-primary"><a class="user_privilege_mdl" href="#" data-toggle="modal" data-target="#user-privilege" user_id="<?= $user->user_id ?>"><i title="<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo " View Privilege";
                                                                                                                                                                                                                                                    else echo " Assign Privilege"; ?>" class="fa fa-cogs color_blue"></i> </a></li>
                                                                <?php } ?>
                                                                <?php if (userPermission('update_user')) { ?>
                                                                    <li class="list-inline-item"><a href="<?= base_url('Usersmaster/insertAndUpdateUserData/' . encrypt($user->user_id)) ?>" data-backdrop="static" data-keyboard="false" title="Edit User Details" title=""><i class="fa fa-edit color_green"></i> </a></li>
                                                                <?php }
                                                                if (userPermission('delete_user')) { ?>
                                                                    <li class="list-inline-item"><a href="javascript:void(0)" class="deleteUser" onclick="deleteUser(<?= $user->user_id; ?>)" data-backdrop="static" data-keyboard="false" title="Delete User Account"><i class="fa fa-trash color_red"></i> </a></li>
                                                            <?php }
                                                            } else echo "-"; ?>
                                                        </ul>
                                                    </td>
                                                </tr>
                                        <?php $i++;
                                            }
                                        } ?>

                                    </tbody>
                                </table>
                                <!-- </div> -->

                            </div>
                        </div> 
        </div>
    </main>
    <!-- Begin page -->

    <div id="user-privilege" class="modal simastha-modal fade" role="dialog">
        <div class="modal-dialog modal-lg">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header privilege-modal-header">
                    <div class="privilege-modal-heading">
                        <span class="privilege-header-icon"><i class="fas fa-shield-alt"></i></span>
                        <div>
                            <h6 class="modal-title"><span class="privilege-title-text">Assign Privilege</span></h6>
                            <small>Select and manage user permissions</small>
                        </div>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
                </div>
                <form id="user_privilege_form">
                    <div class="modal-body" id="Ajax_body">

                    </div>
                    <div class="modal-footer text-center">
                        <button type="button" class="btn btn-primary text-center user_privilege_btn">Submit</button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!-- user privilege model -->
    <?php $this->load->view('common/dashfooter'); ?>


    <!-- user privilege model -->







    <?php $this->load->view('common/dashfoot'); ?>

    <!-- DataTables JS -->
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
  <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>    <!-- Init js -->
    <script src="<?= base_url('assets/public/js/table-responsive.init.js'); ?>"></script>


    <script>
        setTimeout(function() {
            $(".alert-dismissable").hide();
        }, 5000);

        $(".parentInput").change(function() {

            if (this.checked) {
                console.log($(this).parents('fieldset').find('.children'));

                $(this).parents('fieldset').find('.children').attr('checked', 'checked');

                //Do stuff
            } else {
                $(this).parents('fieldset').find('.children').removeAttr('checked');

            }

        });


        $(".children").change(function() {
            if (this.checked) {
                $(this).attr('checked', 'checked');
            } else {

                $(this).removeAttr('checked');

            }
        });
    </script>






    <script type="text/javascript">
        $(function() {
            $("#agency").dataTable({
                pagingType: "simple_numbers",
                language: {
                    searchPlaceholder: "Type keywords"
                },
                 dom: '<"row"<"col-md-6"B><"col-md-6 text-end"f>>t<"row"<"col-md-6"i><"col-md-6"p>>',
                    buttons: [
                        {
                            extend: 'excelHtml5',
                            text: 'Export Excel',
                            title: 'User_List'
                        }
                    ]
            });
        });
        // $(function(){
        //     $("#agency").dataTable();
        //   })
    </script>


    <script>
        $(".form-control").click(function() {
            $(this).parents(".bmd-form-group").siblings(".bmd-label-floating").addClass("is-focused");
        });

        $('#toggleFilter').click(function(event) {
            $('.filter_prodcuts').slideToggle();
        });
    </script>

    <script>
        $(document).on("click", "#search_user", function() {
            var agency_id = $('#agency_id option:selected').val();
            // alert(agency_id);
            var url = "<?= base_url('Usersmaster/Users'); ?>";
            url = url + '?q=filter';

            if (agency_id == '') {
                $('#error_agency_id').html('Please select Agency name');
                return false;
            } else {
                $('#error_agency_id').html('');
            }

            if (agency_id != '') {
                url = url + '&agency_id=' + agency_id;
            }

            // $("#loading").css("display", "block");
            $.ajax({
                type: 'GET',
                url: url,
                data: {},
                success: function(res) {
                    //$("#loading").css("display", "none");
                    $("#ajax_list").html(res['_html']);
                }
            });

        });



        function deleteUser(user_id) {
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
                        url: '<?= base_url('Usersmaster/deleteUser'); ?>',
                        type: 'POST',
                        data: {
                            user_id: user_id
                        },
                        success: function(response) {
                            var res = JSON.parse(response);
                            if (res.status == 1) {
                                //swal('', res.message,'success')
                                swal({
                                    title: 'Success',
                                    text: res.message,
                                    type: 'success',
                                    showCancelButton: false
                                }).then((confirmed) => {
                                    window.location.reload();
                                });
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

        $(document).on("click", ".user_privilege_mdl", function() {
            var user_id = $(this).attr('user_id');
            var title = $(this).attr('title');
            $.ajax({
                type: 'POST',
                url: '<?= base_url('Usersmaster/privialgeModal'); ?>',
                data: {
                    user_id: user_id
                },
                success: function(res) {
                    //$("#loading").css("display", "none");
                    if (title) {
                        $("#user-privilege .privilege-title-text").text(title);
                    }
                    $("#Ajax_body").html(res['_html']);
                }
            });

        });

        $(document).on("click", ".user_privilege_btn", function() {
            var privilege_count = $('.children:checked').length;
            //alert(privilege_count);
            if (privilege_count == '') {
                $('#error_user_privilage').html('Please select atleast one permission');
                return false;
            } else {
                $('#error_user_privilage').html('');
            }


            var form = $('#user_privilege_form')[0];
            var myFormData = new FormData(form);
            $.ajax({
                type: 'POST',
                url: '<?= base_url('Usersmaster/assignUserPrivialge'); ?>',
                data: myFormData,
                cache: false,
                processData: false,
                contentType: false,
                async: true,
                success: function(response) {
                    var res = JSON.parse(response);
                    if (res.status == 1) {
                        swal(
                            '',
                            res.message,
                            'success'
                        )
                        $('#user-privilege').modal('hide');
                        // $('#activity_tr_'+activity_id).remove();
                        //jQuery("#tab3-tab").trigger("click");
                    } else {
                        swal("", res.message);
                    }
                }
            });

        });
    </script>

    <script>
        $(function() {
            $("[name=agency_length]").removeClass('custom-select');
        });
    </script>

</body>

</html>