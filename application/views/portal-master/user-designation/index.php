<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>User Designation Master </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/admin-component/adminCssLinks'); ?>
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
</head>

<body>
    <!-- Top Headerbar -->
    <?php $this->load->view('common/admin-component/top-bar'); ?>
    <!-- Sidebar -->
    <?php $this->load->view('common/admin-component/sidebar'); ?>
    <main class="main">
        <div class="main-content">
            <!-- Page Header -->
            <div class="page-header page-top-header">
                <h1 class="page-title">User Designation Master</h1>
                <?php if ($this->session->userdata('cv_user_id') == 1) { ?>
                    <div class="btn-toolbar">
                        <a class="btn btn-primary stageViewBtn" href="<?= base_url('PortalMaster/UserDesignation'); ?>">
                            <i class="fa fa-plus"></i>
                            <span class="btn-text">Add New</span>
                        </a>
                    </div>
                <?php  }  ?>
            </div>

            <!-- Flash Message -->

            <?php
            if ($this->session->flashdata('message')) { ?>
                <div class="alert alert-<?= ($this->session->flashdata('is_error') == 1) ? 'danger' : 'success'; ?> alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true"> &times;</button>
                    <?= $this->session->flashdata('message'); ?>
                </div>
            <?php // Flash message ko immediately remove kar do
                $this->session->unset_userdata('message');
                $this->session->unset_userdata('is_error');
            } ?>



            <!-- Form Card -->

            <div class="card">
                <div class="card-body">
                    <?php if ($this->session->userdata('cv_user_id') == 1 || $this->uri->segment(3)) { ?>

                        <form id="designation_form" class="outer-repeater form-layout" action="<?= base_url('PortalMaster/UserDesignation/insertAndUpdate'); ?>"
                            method="POST" onsubmit="return validateForm()">
                            <!-- CSRF -->
                            <input type="hidden" class="txt_csrfname" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            <!-- Edit ID -->

                            <?php if (isset($edit) && !empty($edit)) { ?>
                                <input  type="hidden"  name="edit_id"  value="<?= $edit->id; ?>" />
                            <?php  } ?>

                            <div class="row">

                                <!-- Designation -->

                                <div class="col-lg-6 col-md-6 col-sm-12 col-12">

                                    <div class="form-group">

                                        <label
                                            for="designation_name"
                                            class="form-label">
                                            Designation
                                            <span class="text-danger">*</span>
                                        </label>


                                        <input
                                            class="form-control"
                                            type="text"
                                            onkeyup="leftTrim(this)"
                                            name="designation_name"
                                            id="designation_name"
                                            placeholder="Enter Designation"
                                            value="<?php

                                                    if (
                                                        isset($edit) &&
                                                        !empty($edit)
                                                    ) {

                                                        echo htmlspecialchars(
                                                            $edit->designation_name
                                                        );
                                                    } elseif (
                                                        !empty($this->session->flashdata(
                                                                'designation_name'
                                                            ))
                                                    ) {

                                                        echo htmlspecialchars(
                                                            $this->session->flashdata(
                                                                'designation_name'
                                                            )
                                                        );
                                                    }

                                                    ?>">

                                        <span
                                            id="error_designation_name"
                                            class="text-danger"></span>

                                    </div>

                                </div>



                                <!-- GIFT Level -->

                                <div class="col-lg-3 col-md-3 col-sm-6 col-12">

                                    <div class="form-group">

                                        <label
                                            for="gift_level"
                                            class="form-label">
                                            GIFT Level
                                            <span class="text-danger">*</span>
                                        </label>


                                        <input
                                            class="form-control"
                                            type="number"
                                            min="1"
                                            max="99"
                                            name="gift_level"
                                            id="gift_level"
                                            placeholder="Enter GIFT Level"
                                            value="<?php

                                                    if (
                                                        isset($edit) &&
                                                        !empty($edit)
                                                    ) {

                                                        echo $edit->gift_level;
                                                    } elseif (
                                                        !empty($this->session->flashdata(
                                                                'gift_level'
                                                            ))
                                                    ) {

                                                        echo $this->session->flashdata(
                                                            'gift_level'
                                                        );
                                                    }

                                                    ?>">

                                        <span
                                            id="error_gift_level"
                                            class="text-danger"></span>

                                    </div>

                                </div>



                                <!-- Status -->

                                <div class="col-lg-3 col-md-3 col-sm-6 col-12">

                                    <div class="form-group">

                                        <label class="form-label">
                                            <?= $this->lang->line('status'); ?>
                                        </label>


                                        <div class="switch-field switch-btn">

                                            <input
                                                type="radio"
                                                id="active"
                                                name="status"
                                                value="1"

                                                <?= (
                                                    !isset($edit) ||
                                                    (
                                                        isset($edit) &&
                                                        $edit->status == 1
                                                    )
                                                )
                                                    ? 'checked'
                                                    : '';
                                                ?> />

                                            <label for="active">
                                                <?= $this->lang->line('active'); ?>
                                            </label>



                                            <input
                                                type="radio"
                                                id="inactive"
                                                name="status"
                                                value="0"

                                                <?= (
                                                    isset($edit) &&
                                                    $edit->status == 0
                                                )
                                                    ? 'checked'
                                                    : '';
                                                ?> />

                                            <label for="inactive">
                                                <?= $this->lang->line('inactive'); ?>
                                            </label>

                                        </div>


                                        <span
                                            id="error_status"
                                            class="text-danger"></span>

                                    </div>

                                </div>

                            </div>



                            <!-- Buttons -->

                            <div class="btn-toolbar justify-content-end mt-3">

                                <img
                                    id="load_icon"
                                    src="<?= base_url('assets/public/loading_icon.gif'); ?>"
                                    class="menu-icon"
                                    style="display:none;">


                                <input
                                    class="btn btn-primary createTask red-tooltip"
                                    data-placement="bottom"
                                    title="Click to save Designation"
                                    type="submit"
                                    name="insert_designation"
                                    id="insert_designation"
                                    value="<?= isset($edit) && !empty($edit) ? 'Update' : $this->lang->line('submit'); ?>">


                                <a
                                    href="<?= base_url('PortalMaster/UserDesignation'); ?>"
                                    class="btn btn-secondary ml-2">
                                    Reset
                                </a>

                            </div>


                        </form>


                    <?php
                    }
                    ?>

                </div>

            </div>



            <!-- Listing -->

            <div class="list-master-view">

                <div class="card custom-card">


                    <div class="card-header">

                        <h2 class="card-title">
                            User Designation List
                        </h2>

                    </div>



                    <div class="card-body">


                        <div class="table-grid-view table-responsive custom_scrollbar mobile-table-view">


                            <table
                                id="designationTable"
                                class="table table-striped table-bordered">


                                <thead class="header-light">

                                    <tr>

                                        <th>
                                            <?= $this->lang->line('s_no'); ?>
                                        </th>

                                        <th>
                                            Designation
                                        </th>

                                        <th>
                                            GIFT Level
                                        </th>

                                        <th>
                                            <?= $this->lang->line('status'); ?>
                                        </th>


                                        <?php
                                        if (
                                            $this->session->userdata('cv_user_id') == 1
                                        ) {
                                        ?>

                                            <th>
                                                <?= $this->lang->line('action'); ?>
                                            </th>

                                        <?php
                                        }
                                        ?>

                                    </tr>

                                </thead>



                                <tbody>


                                    <?php

                                    if (
                                        isset($designations) &&
                                        !empty($designations)
                                    ) {

                                        $i = 1;


                                        foreach (
                                            $designations as $result
                                        ) {

                                    ?>

                                            <tr>


                                                <!-- S.No -->

                                                <td
                                                    data-title="<?= $this->lang->line('s_no'); ?>">
                                                    <?= $i; ?>
                                                </td>



                                                <!-- Designation -->

                                                <td
                                                    data-title="Designation">

                                                    <?= htmlspecialchars(
                                                        $result->designation_name
                                                    ); ?>

                                                </td>



                                                <!-- GIFT Level -->

                                                <td
                                                    data-title="GIFT Level">

                                                    <strong>
                                                        <?= $result->gift_level; ?>
                                                    </strong>

                                                </td>



                                                <!-- Status -->

                                                <td
                                                    data-title="<?= $this->lang->line('status'); ?>">

                                                    <div class="status status-wrapper">

                                                        <span
                                                            class="<?= (
                                                                        $result->status == 1
                                                                    )
                                                                        ? 'text-success'
                                                                        : 'text-danger';
                                                                    ?>">

                                                            <?= (
                                                                $result->status == 1
                                                            )
                                                                ? $this->lang->line('active')
                                                                : $this->lang->line('inactive');
                                                            ?>

                                                        </span>

                                                    </div>

                                                </td>



                                                <!-- Action -->

                                                <?php
                                                if (
                                                    $this->session->userdata('cv_user_id') == 1
                                                ) {
                                                ?>

                                                    <td
                                                        data-title="<?= $this->lang->line('action'); ?>">

                                                        <div class="tbl-btn-toolbar tooltip-toolbar">


                                                            <a
                                                                class="btn-icon text-success tooltip-text"
                                                                href="<?= base_url(
                                                                            'PortalMaster/UserDesignation/index/' .
                                                                                $result->id
                                                                        ); ?>"
                                                                data-title="Edit Designation">

                                                                <i class="fa fa-edit"></i>

                                                            </a>


                                                        </div>

                                                    </td>

                                                <?php
                                                }
                                                ?>


                                            </tr>


                                    <?php

                                            $i++;
                                        }
                                    }

                                    ?>


                                </tbody>

                            </table>


                        </div>

                    </div>

                </div>

            </div>


        </div>


        <!-- Footer -->

        <?php
        $this->load->view(
            'common/admin-component/adminFooter'
        );
        ?>


    </main>



    <?php
    $this->load->view(
        'common/admin-component/adminJsLinks'
    );
    ?>


    <!-- DataTables -->

    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>

    <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>



    <script>
        /*
        |--------------------------------------------------------------------------
        | DataTable
        |--------------------------------------------------------------------------
        */

        var designationTable = $('#designationTable').DataTable({

            autoWidth: false,

            scrollX: true,

            fixedColumns: {
                leftColumns: 2
            },

            language: {
                searchPlaceholder: "Type Keywords"
            },

            columnDefs: [

                {
                    width: "60px",
                    targets: 0
                },

                {
                    width: "350px",
                    targets: 1
                },

                {
                    width: "120px",
                    targets: 2
                },

                {
                    width: "100px",
                    targets: 3
                },

                {
                    width: "80px",
                    targets: 4
                }

            ],

            initComplete: function() {

                $('#designationTable').css({
                    'table-layout': 'fixed',
                    'width': '100%'
                });

            }

        });



        /*
        |--------------------------------------------------------------------------
        | Form Validation
        |--------------------------------------------------------------------------
        */

        function validateForm() {

            var designationName =
                $('#designation_name').val().trim();

            var giftLevel =
                $('#gift_level').val().trim();


            /*
            |--------------------------------------------------------------------------
            | Designation Validation
            |--------------------------------------------------------------------------
            */

            if (designationName == '') {

                $('#error_designation_name')
                    .html('Please enter designation.');

                $('html,body').animate({

                    scrollTop: $('#designation_name').offset().top - 190

                }, 'slow');

                return false;

            } else {

                $('#error_designation_name').html('');

            }


            /*
            |--------------------------------------------------------------------------
            | GIFT Level Validation
            |--------------------------------------------------------------------------
            */

            if (giftLevel == '') {

                $('#error_gift_level')
                    .html('Please enter GIFT level.');

                $('html,body').animate({

                    scrollTop: $('#gift_level').offset().top - 190

                }, 'slow');

                return false;

            }


            if (
                parseInt(giftLevel) < 1 ||
                parseInt(giftLevel) > 99
            ) {

                $('#error_gift_level')
                    .html('GIFT level must be between 1 and 99.');

                return false;

            } else {

                $('#error_gift_level').html('');

            }


            /*
            |--------------------------------------------------------------------------
            | Disable Button
            |--------------------------------------------------------------------------
            */

            $('#insert_designation').hide();

            $('#load_icon').show();


            return true;

        }
    </script>


</body>

</html>