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
                    <h1 class="page-title">Cost Component Master</h1>
                    <?php if($this->session->userdata('cv_user_id')==1){?>
                        <div class="btn-toolbar">
                            <a class="btn btn-primary stageViewBtn" href="<?= base_url('SystemMasters/FinanceDistributionType'); ?>">
                                <i class="fa fa-plus"></i><span class="btn-text">Add New</span>
                            </a>
                        </div>
                    <?php } ?>
                   
            </div>





            <div class="card">
                <div class="card-body">
                    <?php if ($this->session->userdata('cv_user_id')==1 || $this->uri->segment(3)) { ?>

                      


                    <form id="agency_form" class="outer-repeater form-layout" action="<?= base_url('SystemMasters/insertAndUpdateFinanceDistributionType'); ?>" method="POST" onsubmit="return validateForm()">
                        <input type="hidden" class="txt_csrfname" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                        <?php if (isset($edit) && !empty($edit)) { ?>
                            <input name="edit_id" value="<?= $edit->id ?>" type="hidden" />
                        <?php  } ?>

                        <div class="row">
                            <div class="col-lg-8 col-md-8 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Name</label>
                                <input class="form-control" type="text" onkeyup="leftTrim(this)" onkeypress="return withoutspecialnumeric(event)" name="name" id="name" placeholder="Enter name" value="<?php if (isset($edit) && !empty($edit)) echo $edit->name; ?><?php if (!empty($this->session->flashdata('name'))) {
                                                                                                                                                                                                                                                                                                                    echo $this->session->flashdata('name');
                                                                                                                                                                                                                                                                                                                    unset($_SESSION['name']);
                                                                                                                                                                                                                                                                                                                } ?>">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label"><?= $this->lang->line('status'); ?></label> 
                                        <div class="switch-field  switch-btn">
                                            <input type="radio" id="active" name="status" value="1" checked <?php if (isset($edit) && $edit->status == 1) echo "checked";  ?> />
                                            <label for="active"><?= $this->lang->line('active'); ?></label>
                                            <input type="radio" id="inactive" name="status" value="0" <?php if (isset($edit) && $edit->status == 0) echo "checked";  ?> />
                                            <label for="inactive"><?= $this->lang->line('inactive'); ?></label>
                                        </div> 
                                    <span id="error_status" class="text-danger"></span>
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
                                            <th><?= $this->lang->line('name'); ?></th>
                                            <th><?= $this->lang->line('status'); ?></th>
                                            <?php if ($this->session->userdata('cv_user_id')==1) { ?>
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
                                                    <td data-title="<?= $this->lang->line('name'); ?>"><?= $result->name ?></td>
                                                    <td data-title="<?= $this->lang->line('status'); ?>">
                                                        <div class="status status-wrapper">
                                                            <span class="<?= ($result->status == 1) ? 'text-success' : 'text-danger' ?>">
                                                                <?= ($result->status == 1) ? $this->lang->line('active') : $this->lang->line('inactive'); ?>
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <?php if ($this->session->userdata('cv_user_id')==1) { ?>
                                                        <td data-title="<?= $this->lang->line('action'); ?>">
                                                            <div class="tbl-btn-toolbar tooltip-toolbar">
                                                                <a class="btn-icon text-success tooltip-text" href="<?= base_url('SystemMasters/FinanceDistributionType/' . $result->id) ?>" data-title="Edit Stage Details">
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

            var name = $('#name').val();


            if (name == '') {
                $('#error_name').html('Please enter stage name');
                $('html,body').animate({
                    scrollTop: $("#name").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_name').html('');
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