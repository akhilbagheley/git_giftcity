<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Manage Stage - Simhasth Ujjain PMIS Admin</title>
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
                <?php if (userPermission('add_stage') || $this->uri->segment(3)) { ?>
                    <h1 class="page-title">Users & District Mapping</h1>
                    <?php if (userPermission('add_stage') && !empty($edit_stage)) { ?>
                        <div class="btn-toolbar">
                            <a class="btn btn-primary stageViewBtn" href="<?= base_url('master/stage'); ?>">
                                <i class="fa fa-plus"></i><span class="btn-text"><?= $this->lang->line('add_new_stage'); ?></span>
                            </a>
                        </div>
                    <?php } ?>
                <?php } ?>

            </div>





            <div class="card">
                <div class="card-body">
                    <?php if (userPermission('add_stage') || $this->uri->segment(3)) { ?>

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


                    <form id="agency_form" class="outer-repeater form-layout" action="<?= base_url('master/insertAndUpdateStageData'); ?>" method="POST" onsubmit="return validateForm()">
                        <input type="hidden" class="txt_csrfname" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                        <?php if (isset($edit_stage) && !empty($edit_stage)) { ?>
                            <input name="stage_edit_id" value="<?= $edit_stage->project_stage_id ?>" type="hidden" />
                        <?php  } ?>

                        <div class="row">
                            <div class="col-lg-8 col-md-8 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label"><?= $this->lang->line('stage_name'); ?></label>
                                    <input class="form-control" type="text" onkeyup="leftTrim(this)" onkeypress="return withoutspecialnumeric(event)" name="stage_name" id="stage_name" placeholder="Enter Stage Name" value="<?php if (isset($edit_stage) && !empty($edit_stage)) echo $edit_stage->stage_name; ?><?php if (!empty($this->session->flashdata('stage_name'))) {
                                                                                                                                                                                                                                                                                                                        echo $this->session->flashdata('stage_name');
                                                                                                                                                                                                                                                                                                                        unset($_SESSION['stage_name']);
                                                                                                                                                                                                                                                                                                                    } ?>">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label"><?= $this->lang->line('status'); ?></label> 
                                        <div class="switch-field  switch-btn">
                                            <input type="radio" id="active" name="stage_status" value="1" checked <?php if (isset($edit_stage) && $edit_stage->stage_status == 1) echo "checked";  ?> />
                                            <label for="active"><?= $this->lang->line('active'); ?></label>
                                            <input type="radio" id="inactive" name="stage_status" value="0" <?php if (isset($edit_stage) && $edit_stage->stage_status == 0) echo "checked";  ?> />
                                            <label for="inactive"><?= $this->lang->line('inactive'); ?></label>
                                        </div> 
                                    <span id="error_stage_status" class="text-danger"></span>
                                </div>
                            </div>
                        </div>

                        <div class="btn-toolbar justify-content-end">
                            <img id="load_icon" src="<?= base_url('assets/public/loading_icon.gif'); ?>" class="menu-icon" style="display:none;">
                            <input class="btn btn-primary createTask red-tooltip" data-placement="bottom" title="Click to save Stage" type="submit" name="insert_stage" id="insert_stage" value="<?= $this->lang->line('submit'); ?>">
                            <button type="button" class="btn btn-secondary">Reset</button>
                        </div>
                    </form>

                <?php } ?>
                </div>
            </div>
            <div class="list-master-view"> 
                    <div class="card custom-card">
                        <div class="card-header">
                            <h2 class="card-title">Stage List</h2>
                        </div>
                        <div class="card-body">
                            <div class="table-grid-view table-responsive custom_scrollbar mobile-table-view">
                                <table id="agency" class="table table-striped table-bordered">
                                    <thead class="header-light">
                                        <tr>
                                            <th><?= $this->lang->line('s_no'); ?></th>
                                            <th><?= $this->lang->line('stage_name'); ?></th>
                                            <th><?= $this->lang->line('status'); ?></th>
                                            <?php if (userPermission('update_stage')) { ?>
                                                <th><?= $this->lang->line('action'); ?></th>
                                            <?php } ?>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php if (isset($stage) && !empty($stage)) {
                                            $i = 1;
                                            foreach ($stage as $result) { ?>
                                                <tr>
                                                    <td data-title="<?= $this->lang->line('s_no'); ?>"><?= $i ?> </td>
                                                    <td data-title="<?= $this->lang->line('stage_name'); ?>"><?= $result->stage_name ?></td>
                                                    <td data-title="<?= $this->lang->line('status'); ?>">
                                                        <div class="status status-wrapper">
                                                            <span class="<?= ($result->stage_status == 1) ? 'text-success' : 'text-danger' ?>">
                                                                <?= ($result->stage_status == 1) ? $this->lang->line('active') : $this->lang->line('inactive'); ?>
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <?php if (userPermission('update_stage')) { ?>
                                                        <td data-title="<?= $this->lang->line('action'); ?>">
                                                            <div class="tbl-btn-toolbar tooltip-toolbar">
                                                                <a class="btn-icon text-success tooltip-text" href="<?= base_url('master/stage/' . $result->project_stage_id) ?>" data-title="Edit Stage Details">
                                                                    <i class="fa fa-edit"></i> </a>
                                                            </div>
                                                        </td>
                                                    <?php } ?>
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
                    width: "250px",
                    targets: 1
                }, {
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

            var stage_name = $('#stage_name').val();


            if (stage_name == '') {
                $('#error_stage_name').html('Please enter stage name');
                $('html,body').animate({
                    scrollTop: $("#stage_name").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_stage_name').html('');
            }
            $("#insert_stage").hide();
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
    </script>
</body>

</html>