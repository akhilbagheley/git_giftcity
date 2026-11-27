<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Manage Category - Simhasth Ujjain PMIS Admin</title>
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
    <main class="main">
        <div class="main-content">
            <!-- Page Header -->
            <div class="page-header page-top-header">
                <?php if (userPermission('add_category') || $this->uri->segment(3)) { ?>
                    <h1 class="page-title"><?php if (isset($edit_category) && !empty($edit_category)) {
                                                echo  $this->lang->line('update_category');
                                            } else {
                                                echo   'Add Category';
                                            } ?></h1>
                    <?php if (userPermission('add_category') && !empty($edit_category)) { ?>
                        <div class="btn-toolbar">
                            <a class="btn btn-primary categoryViewBtn" title="Click to add Agency" href="<?= base_url('master/category'); ?>">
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
                            <p class="mb-2 p-2 alert alert-success alert-dismissable savesuccessOpt1 <?= ($is_error == 1) ? 'err_cls' : '' ?>" role="alert">

                                <?= $message; ?>

                                <?php if (!empty($pro_list)) { ?>
                            <div class="ullistforerr">
                                <ul>
                                    <?php foreach ($pro_list as $proVal) { ?>
                                        <li><?= $proVal->project_title; ?></li>
                                    <?php } ?>
                                </ul>
                            </div>
                        <?php } ?>

                        </p>
                    <?php } ?>
                    <form id="agency_form" class="outer-repeater form-layout" action="<?= base_url('master/insertAndUpdateCategoryData'); ?>" method="POST" onsubmit="return validateForm()" enctype="multipart/form-data">
                        <input type="hidden" class="txt_csrfname" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                        <?php if (isset($edit_category) && !empty($edit_category)) { ?>
                            <input name="category_edit_id" value="<?= $edit_category->project_category_id ?>" type="hidden" />
                        <?php  } ?>

                        <div class="row">

                            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label"><?= $this->lang->line('category_name') ?></label>
                                    <input class="form-control "
                                        type="text"
                                        onkeyup="leftTrim(this)"
                                        name="category_name"
                                        id="category_name"
                                        placeholder="Enter Category Name"
                                        value="<?php
                                                if (isset($edit_category) && !empty($edit_category)) {
                                                    echo $edit_category->category_name;
                                                } elseif (!empty($this->session->flashdata('category_name'))) {
                                                    echo $this->session->flashdata('category_name');
                                                    unset($_SESSION['category_name']);
                                                }
                                                ?>">
                                    <span id="error_category_name" class="text-danger"></span>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Category Report Format</label>
                                    <input type="file"
                                        name="category_report_format"
                                        id="category_report_format"
                                        class="form-control" />
                                    <span id="error_category_report_format" class="text-danger"></span>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label"><?= $this->lang->line('status') ?></label> 
                                        <div class="switch-field switch-btn">
                                            <input type="radio" id="active" name="category_status" value="1" checked <?php if (isset($edit_category) && $edit_category->category_status == 1) echo "checked";  ?> />
                                            <label for="active"><?= $this->lang->line('active') ?></label>
                                            <input type="radio" id="inactive" name="category_status" value="0" <?php if (isset($edit_category) && $edit_category->category_status == 0) echo "checked";  ?> />
                                            <label for="inactive"><?= $this->lang->line('inactive') ?></label>
                                        </div> 
                                    <span id="error_category_status" class="text-danger"></span>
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
                        <h2 class="card-title">Category List</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-grid-view table-responsive custom_scrollbar mobile-table-view">
                            <table id="agency" class="table table-striped table-bordered">
                                <thead class="header-light">
                                    <tr>
                                        <th><?= $this->lang->line('s_no') ?></th>
                                        <th><?= $this->lang->line('category_name') ?></th>
                                        <th>Inspection Category Report Format</th>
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
                                            <tr id="category_tr_<?php echo $result->project_category_id; ?> " class="category-dynamic-<?php echo $result->project_category_id; ?> odd">
                                                <td><?= $i ?> </td>
                                                <td><?= $result->category_name ?></td>
                                                <td>
                                                    <div class="tbl-btn-toolbar">
                                                        <?php if (!empty($result->category_report_format)) { ?>
                                                            <a class="btn-icon text-primary tooltip-text" href="<?= base_url('uploads/category_icon/' . $result->category_report_format); ?>"
                                                                download
                                                                title="Download Report Format">
                                                                <i class="fa fa-download" aria-hidden="true"></i>
                                                            </a>
                                                        <?php } else { ?>
                                                            <span class="text-muted">N/A</span>
                                                        <?php } ?>
                                                    </div>
                                                </td>

                                                <td><?= date('d/m/y', strtotime($result->created_on)); ?></td>
                                                <td>
                                                    <div class="status status-wrapper">
                                                        <span class="<?= ($result->category_status == 1) ? 'text-success' : 'text-danger' ?>">
                                                            <?= ($result->category_status == 1)
                                                                ? $this->lang->line('active')
                                                                : $this->lang->line('inactive'); ?>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="tbl-btn-toolbar tooltip-toolbar">
                                                        <?php if (userPermission('update_category')) { ?>
                                                            <a class="btn-icon text-success tooltip-text" href="<?= base_url('master/category/' . $result->project_category_id) ?>" data-title="Edit Category Details">
                                                                <i class="fa fa-edit"></i> </a>
                                                        <?php } ?>

                                                        <?php if (userPermission('delete_category')) { ?>
                                                            <a href="javascript:void(0)" class="btn-icon text-danger tooltip-text deleteInvoice" onclick="deleteCategory(<?php echo $result->project_category_id; ?>)" data-backdrop="static" data-keyboard="false" data-title="Delete Category"><i class="fa fa-trash"></i> </a>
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
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>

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
                    width: "350px",
                    targets: 1
                },
                {
                    width: "220px",
                    targets: 2
                },
                {
                    width: "90px",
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
                        url: '<?= base_url('Master/deleteCategory'); ?>',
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