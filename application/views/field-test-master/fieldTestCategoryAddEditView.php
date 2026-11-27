<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Field Testing - Simhasth Ujjain PMIS Admin</title>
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
                    <h1 class="page-title"> <?php if (isset($edit_category) && !empty($edit_category)) {
                                    echo 'Update Field Testing Category';
                                } else {
                                    echo  'Field Testing Category';
                                } ?></h1>
                    <?php if (userPermission('add_category') && !empty($edit_category)) { ?>
                                <div class="btn-toolbar">
                                    <a class="btn btn-primary categoryViewBtn" title="Click to add Agency" href="<?= base_url('fieldtestmaster/fieldtestingCategory'); ?>">
                                        <i class="fa fa-plus"></i><span class="btn-text"><?= $this->lang->line('add_new_category') ?></span>
                                    </a>
                                </div>
                            <?php } ?>
                <?php } ?>

            </div>
             

            <?php if (userPermission('add_category') || $this->uri->segment(3)) { ?>
                <div class="card">
                    <div class="card-body">
                        <?php
                        $message  = $this->session->flashdata('message');
                        $is_error = $this->session->flashdata('is_error');
                        $pro_list = $this->session->flashdata('pro_list');

                        if (!empty($message)) {
                        ?>
                            <p class="mb-2 p-2 alert alert-primary alert-dismissable savesuccessOpt1 <?php echo (!empty($is_error) && $is_error == 1) ? 'err_cls' : ''; ?>" role="alert">

                                <?php echo $message; ?>

                                <?php if (!empty($pro_list)) { ?>
                            <div class="ullistforerr">
                                <ul>
                                    <?php foreach ($pro_list as $proVal) { ?>
                                        <li><?php echo $proVal->project_title; ?></li>
                                    <?php } ?>
                                </ul>
                            </div>
                        <?php } ?>

                        </p>
                    <?php } ?>
                    <form id="agency_form" class="outer-repeater form-layout" action="<?= base_url('fieldtestmaster/insertAndUpdateFieldtestingCategory'); ?>" method="POST" onsubmit="return validateForm()">
                        <input type="hidden" class="txt_csrfname" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                        <?php if (isset($edit_category) && !empty($edit_category)) { ?>
                            <input name="filed_test_category_id" value="<?= $edit_category->id ?>" type="hidden" />
                        <?php  } ?>

                        <div class="row">
                            <div class="col-lg-8 col-md-8 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label"><?= $this->lang->line('category_name') ?></label>
                                    <input class="form-control"
                                        type="text"
                                        onkeyup="leftTrim(this)"
                                        name="field_test_category_name"
                                        id="field_test_category_name"
                                        placeholder="Enter Category Name"
                                        value="<?php
                                                if (isset($edit_category) && !empty($edit_category)) {
                                                    echo $edit_category->field_test_category_name;
                                                } elseif (!empty($this->session->flashdata('field_test_category_name'))) {
                                                    echo $this->session->flashdata('field_test_category_name');
                                                    unset($_SESSION['field_test_category_name']);
                                                }
                                                ?>">
                                    <span id="error_field_test_category_name" class="text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label"><?= $this->lang->line('status') ?></label>
                                    <div class="input-group">
                                        <div class=" switch-field switch-btn">
                                            <input type="radio" id="active" name="field_test_category_status" value="1" checked <?php if (isset($edit_category) && $edit_category->field_test_category_status == 1) echo "checked";  ?> />
                                            <label for="active"><?= $this->lang->line('active') ?></label>
                                            <input type="radio" id="inactive" name="field_test_category_status" value="0" <?php if (isset($edit_category) && $edit_category->field_test_category_status == 0) echo "checked";  ?> />
                                            <label for="inactive"><?= $this->lang->line('inactive') ?></label>
                                        </div>
                                    </div>
                                    <span id="error_field_test_category_status" class="text-danger"></span>
                                </div>
                            </div>
                        </div>






                        <div class="btn-toolbar justify-content-end">
                            <img id="load_icon" src="<?= base_url('assets/public/loading_icon.gif'); ?>" class="menu-icon" style="display:none;">
                            <input class="btn btn-primary createTask red-tooltip" data-placement="bottom" title="Click to save category" type="submit" name="insert_category" id="insert_category" value="Save Category">
                        </div>
                    </form>

                    </div>
                </div>
            <?php } ?>

            <div class="list-master-view">
                <div class="card custom-card">
                    <div class="card-header">
                        <h2 class="card-title">Field Testing Category List</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-grid-view table-responsive custom_scrollbar mobile-table-view">
                            <table id="agency" class="table table-striped table-bordered">
                                <thead class="header-light">
                                    <tr>
                                        <th><?= $this->lang->line('s_no') ?></th>
                                        <th><?= $this->lang->line('category_name') ?></th>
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
                                                <td><?= $result->field_test_category_name ?></td>
                                                <td><?= date('d/m/y', strtotime($result->created_on)); ?></td>
                                                <td>
                                                    <div class="status status-wrapper">
                                                        <span class="<?= ($result->field_test_category_status == 1) ? 'text-success' : 'text-danger' ?>">
                                                            <?= ($result->field_test_category_status == 1)
                                                                ? $this->lang->line('active')
                                                                : $this->lang->line('inactive'); ?>
                                                        </span>
                                                    </div>

                                                </td>
                                                <td>
                                                    <div class="tbl-btn-toolbar tooltip-toolbar">
                                                        <?php if (userPermission('update_category')) { ?>
                                                            <a class="btn-icon text-success tooltip-text" href="<?= base_url('fieldtestmaster/fieldtestingCategory/' . $result->id) ?>" data-title="Edit Category Details">
                                                                <i class="fa fa-edit"></i> </a>
                                                        <?php } ?>

                                                        <?php if (userPermission('delete_category')) { ?>
                                                            <a href="javascript:void(0)" class="btn-icon text-danger tooltip-text deleteInvoice" onclick="deleteCategory(<?php echo $result->id; ?>)" data-backdrop="static" data-keyboard="false" data-title="Delete Category"><i class="fa fa-trash"></i> </a>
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
                    width: "250px",
                    targets: 1
                },

                {
                    width: "70px",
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

            var field_test_category_name = $('#field_test_category_name').val();

            if (field_test_category_name == '') {
                $('#error_field_test_category_name').html('Please enter category name');
                $('html,body').animate({
                    scrollTop: $("#field_test_category_name").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_field_test_category_name').html('');
            }
            $("#insert_category").hide();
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

        function deleteCategory(category_id) {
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
                        url: '<?= base_url('fieldtestmaster/deleteFieldtestingCategory'); ?>',
                        type: 'POST',
                        data: {
                            category_id: category_id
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
                                $('.category-dynamic-' + category_id + ' odd').trigger('click');
                                $('#category_tr_' + category_id).remove();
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