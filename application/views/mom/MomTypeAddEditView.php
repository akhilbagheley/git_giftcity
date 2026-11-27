<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Manage Mom Type - Simhasth Ujjain PMIS Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/admin-component/adminCssLinks'); ?>
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />

<body>
    <!-- Top Headerbar -->
    <?php $this->load->view('common/admin-component/top-bar'); ?>
    <!-- Sidebar -->
    <?php $this->load->view('common/admin-component/sidebar'); ?>
    <!-- Main Content -->
    <main class="main">
        <div class="main-content"> 
        <!-- Page Header -->
            <div class="page-header page-top-header">
                <?php if (userPermission('add_category') || $this->uri->segment(3)) { ?>
                    <h1 class="page-title"><?php
                            if (isset($edit_mom_type) && !empty($edit_mom_type)) {
                                echo "Update MOM";
                            } else {
                                echo "Add New MOM";
                            }
                            ?></h1>
                    <?php if (userPermission('add_category') && !empty($edit_mom_type)) { ?>
                            <div class="btn-toolbar">
                                <a class="btn btn-primary categoryViewBtn" href="<?= base_url('mom/ManagemomType'); ?>">
                                    <i class="fa fa-plus"></i><span class="btn-text"><?= $this->lang->line('add_new_mom_type') ?></span>
                                </a>
                            </div>
                        <?php } ?>
                <?php } ?>

            </div>

        <?php if (userPermission('add_category') || $this->uri->segment(3)) { ?>

            <div class="card">
                <div class="card-body">
                    <?php if (!empty($this->session->flashdata('message'))) : ?>
                        <?php $is_error = $this->session->flashdata('is_error'); ?>

                        <p class="mb-2 p-2 alert alert-<?php echo ($is_error == 1) ? 'success err_cls' : 'primary'; ?> alert-dismissable savesuccessOpt1" role="alert">

                            <?php echo $this->session->flashdata('message'); ?>

                            <?php if ($is_error != 1): ?>
                                <!-- Optional success icon -->
                                <!-- <i class="fa fa-check-circle" aria-hidden="true"></i> -->
                            <?php endif; ?>

                        </p>
                    <?php endif; ?>

                    <form id="agency_form" class="outer-repeater form-layout" action="<?= base_url('mom/insertAndUpdateMomTypeData'); ?>" method="POST" onsubmit="return validateForm()">
                        <input type="hidden" class="txt_csrfname" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                        <?php if (isset($edit_mom_type) && !empty($edit_mom_type)) { ?>
                            <input name="id" value="<?= $edit_mom_type->id ?>" type="hidden" />
                        <?php  } ?>

                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label"><?= $this->lang->line('mom_type_name') ?></label>
                                    <input class="form-control" type="text"
                                        onkeyup="leftTrim(this)"
                                        name="meeting_type_name"
                                        id="meeting_type_name"
                                        placeholder="<?= $this->lang->line('mom_type_name') ?>"
                                        value="<?php
                                                if (isset($edit_mom_type) && !empty($edit_mom_type)) {
                                                    echo $edit_mom_type->meeting_type_name;
                                                } elseif (!empty($this->session->flashdata('meeting_type_name'))) {
                                                    echo $this->session->flashdata('meeting_type_name');
                                                    unset($_SESSION['meeting_type_name']);
                                                }
                                                ?>" />
                                    <span id="error_category_name" class="text-danger"></span>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Category</label>
                                    <select class="form-control " name="category_type" id="category_type">
                                        <option value="">--Select Category--</option>
                                        <?php foreach ($CategoryType as $CategoryTypeVal) { ?>
                                            <option value="<?= $CategoryTypeVal->id; ?>" <?= (isset($edit_mom_type) && $edit_mom_type->category_type == $CategoryTypeVal->id) ? 'selected' : '' ?>><?= $CategoryTypeVal->name; ?></option>
                                        <?php } ?>
                                    </select>
                                    <span id="error_category" class="text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label"><?= $this->lang->line('status') ?></label>
                                    <div class="switch-btn">
                                        <div class="switch-field">
                                            <input type="radio" id="active" name="status" value="1" checked <?php if (isset($edit_mom_type) && $edit_mom_type->status == 1) echo "checked";  ?> />
                                            <label for="active"><?= $this->lang->line('active') ?></label>
                                            <input type="radio" id="inactive" name="status" value="0" <?php if (isset($edit_mom_type) && $edit_mom_type->status == 0) echo "checked";  ?> />
                                            <label for="inactive"><?= $this->lang->line('inactive') ?></label>
                                        </div>
                                    </div>
                                    <span id="error_category_status" class="text-danger"></span>
                                </div>
                            </div>
                        </div>

                        <div class="btn-toolbar justify-content-end">
                            <img id="load_icon" src="<?= base_url('assets/public/loading_icon.gif'); ?>" class="menu-icon" style="display:none;">
                            <input class="btn btn-primary createTask red-tooltip" data-placement="bottom" title="Click to save Mom Type" type="submit" name="insert_mom_type" id="insert_mom_type" value="Save Mom Type">
                            <button type="button" class="btn btn-secondary">Clear</button>
                        </div>

                    </form>
                </div>
            </div>
        <?php } ?>
        <div class="list-master-view"> 
                <div class="card custom-card">
                    <div class="card-header">
                        <h2 class="card-title">Mom Type List</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-grid-view table-responsive custom_scrollbar mobile-table-view">
                            <table id="agency" class="table table-striped table-bordered">
                                <thead class="header-light">
                                    <tr>
                                        <th><?= $this->lang->line('s_no') ?></th>
                                        <th><?= $this->lang->line('mom_type_name') ?></th>
                                        <th>Category</th>
                                        <th><?= $this->lang->line('created_date') ?></th>
                                        <th><?= $this->lang->line('status') ?></th>
                                        <?php if (userPermission('update_category') || userPermission('delete_category')) { ?>
                                            <th><?= $this->lang->line('action') ?></th>
                                        <?php } ?>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php if (isset($category) && !empty($category)) {
                                        $i = 1;
                                        foreach ($category as $result) { ?>
                                            <tr id="category_tr_<?php echo $result->id; ?> " class="category-dynamic-<?php echo $result->id; ?> odd">
                                                <td><?= $i ?> </td>
                                                <td><?= $result->meeting_type_name ?></td>
                                                <td>
                                                    <?php
                                                    $categories = [
                                                        1 => 'Minutes of Meeting',
                                                        2 => 'Letters',
                                                        3 => 'Advisories',
                                                        4 => 'Attendance'
                                                    ];

                                                    echo $categories[$result->category_type] ?? '-';
                                                    ?>
                                                </td>
                                                <td><?= date('d/m/y', strtotime($result->created_on)); ?></td>
                                                <td>
                                                    <div class="status status-wrapper">
                                                        <span class="<?= ($result->status == 1) ? 'text-success' : 'text-danger' ?>">
                                                            <?= ($result->status == 1)
                                                                ? $this->lang->line('active')
                                                                : $this->lang->line('inactive'); ?>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="tbl-btn-toolbar tooltip-toolbar">
                                                        <?php if (userPermission('update_category')) { ?>
                                                            <a class="btn-icon text-success" href="<?= base_url('mom/ManagemomType/' . $result->id) ?>" title="Edit Category Details">
                                                                <i class="fa fa-edit"></i> </a>
                                                        <?php } ?>

                                                        <?php if (userPermission('delete_category')) { ?>
                                                            <a href="javascript:void(0)" class="deleteMomType btn-icon text-danger" onclick="deleteMomType(<?php echo $result->id; ?>)" data-backdrop="static" data-keyboard="false" title="Delete Mom Type"><i class="fa fa-trash color_red"></i> </a>
                                                        <?php } ?>
                                                    </div>
                                                </td>
                                            </tr>

                                    <?php $i++;
                                        }
                                    } ?>


                                </tbody>
                            </table>
                        </div>
                    </div>
                </div> 
        </div>
        </div>
         <!-- Footer -->
        <?php $this->load->view('common/admin-component/adminFooter'); ?>
    </main>


    <?php $this->load->view('common/admin-component/adminJsLinks'); ?>
    <!-- DataTables Buttons extension -->
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>

    <?php if (empty($this->session->flashdata('pro_list'))) {  ?>
        <script>
            setTimeout(function() {
                $(".alert-dismissable").hide();
            }, 5000);
        </script>
    <?php } ?>

    <script type="text/javascript">
        var tblAgency = $('#agency').DataTable({
            autoWidth: false,
            scrollX: true,
            fixedColumns: {
                leftColumns: 2
            },
            language: {
                searchPlaceholder: "Type Keywords"
            },

            columnDefs: [{
                    width: "30px",
                    targets: 0
                },
                {
                    width: "240px",
                    targets: 1
                },
                {
                    width: "120px",
                    targets: 1
                },
                {
                    width: "80px",
                    targets: "_all"
                }
            ],

            initComplete: function() {
                $('#agency').css({
                    'table-layout': 'fixed',
                    'width': '100%'
                });
            }
        });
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
        function validateForm() {

            var category_name = $('#category_name').val();

            if (category_name == '') {
                $('#error_category_name').html('Please enter category name');
                $('html,body').animate({
                    scrollTop: $("#category_name").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_category_name').html('');
            }
            $("#insert_mom_type").hide();
            $("#load_icon").show();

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
        $(document).ready(function() {
            $('#agency_wrapper .row:nth-of-type(2) .col-sm-12').css('height', window.innerHeight - 340);
            $('[data-toggle="tooltip"]').tooltip();
        });

        function deleteMomType(momType_id) {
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
                        url: '<?= base_url('Mom/deleteMomType'); ?>',
                        type: 'POST',
                        data: {
                            id: momType_id
                        },
                        success: function(response) {
                            // console.log(response);
                            var res = JSON.parse(response);
                            if (res.status == 1) {
                                swal(
                                    '',
                                    res.message,
                                    'success'

                                )
                                $('.category-dynamic-' + momType_id + ' odd').trigger('click');
                                $('#category_tr_' + momType_id).remove();
                                //jQuery("#tab3-tab").trigger("click");
                                location.reload();
                            } else {
                                swal("", res.message);
                            }
                        }
                    });
                }
            })
        }
    </script>
</body>

</html>