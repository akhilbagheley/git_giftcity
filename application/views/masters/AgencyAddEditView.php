<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Manage Agency</title>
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
    <!-- Main Content -->
    <main class="main">
        <div class="main-content">
            <!-- Page Header -->
            <div class="page-header page-top-header">
                <?php if (userPermission('add_agency') || $this->uri->segment(3)) { ?>
                    <h1 class="page-title"><?php if (isset($edit_agency) && !empty($edit_agency)) echo $this->lang->line('update_agency');
                                            else echo $this->lang->line('add_new_agency'); ?></h1>
                    <!-- <nav class="breadcrumb">
                    <a href="javascript:void(0);" class="breadcrumb-item">Simhasth Admin</a>
                    <span class="breadcrumb-item active">Manage Agency</span>
                </nav> -->
                    <?php if (userPermission('add_agency') && !empty($edit_agency)) { ?>
                        <div class="btn-toolbar">
                            <a class="btn btn-primary clickToaddPartn" title="Click to add Agency" href="<?= base_url('master/agencies'); ?>">
                                <i class="fa fa-plus"></i><span class="btn-text"><?= $this->lang->line('add_new_agency'); ?></span>
                            </a>
                        </div>
                    <?php } ?>
                <?php } ?>
            </div>

            <?php if (userPermission('add_agency') || $this->uri->segment(3)) { ?>

                <div class="card">
                    <div class="card-body">
                         <?php if (!empty($this->session->flashdata('message'))) { ?>
                            <div class="alert alert-primary alert-dismissable" role="alert">
                            <?php echo $this->session->flashdata('message');
                            unset($_SESSION['message']); ?>
                            </div>
                        <?php  } ?>
                        <form id="agency_form" class="outer-repeater form-layout" action="<?= base_url('master/insertAndUpdateAgencyData'); ?>" method="POST" onsubmit="return validateForm()">
                            <input type="hidden" class="txt_csrfname" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            <?php if (isset($edit_agency) && !empty($edit_agency)) { ?>
                                <input name="agency_edit_id" id="agency_edit_id" value="<?= $edit_agency->agency_id ?>" type="hidden" />
                            <?php  } ?>

                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                    <div class="form-group">
                                        <label for="" class="form-label"><?= $this->lang->line('agency_name'); ?></label>
                                        <input class="form-control" type="text" onkeyup="leftTrim(this)" name="agency_name" id="agency_name" placeholder="Enter Agency Name" value="<?php if (!empty($this->session->flashdata('agency_name'))) {
                                                                                                                                                                                        echo $this->session->flashdata('agency_name');
                                                                                                                                                                                        unset($_SESSION['agency_name']);
                                                                                                                                                                                    } ?><?php if (isset($edit_agency) && !empty($edit_agency)) echo $edit_agency->agency_name; ?>" />
                                        <span id="error_agency_name" class="text-danger"></span>
                                    </div>
                                </div>
                                <!-- ./col -->

                                <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                    <div class="form-group">
                                        <label for="" class="form-label"><?= htmlspecialchars("Hindi Agency Name"); ?></label>
                                        <input class="form-control" type="text" onkeyup="leftTrim(this)" name="agency_name_hi" id="agency_name_hi" placeholder="Enter Agency Name Hindi" value="<?php if (!empty($this->session->flashdata('agency_name_hi'))) {
                                                                                                                                                                                                    echo $this->session->flashdata('agency_name_hi');
                                                                                                                                                                                                    unset($_SESSION['agency_name_hi']);
                                                                                                                                                                                                } ?><?php if (isset($edit_agency) && !empty($edit_agency)) echo $edit_agency->agency_name_hi; ?>" />
                                        <span id="error_agency_name_hi" class="text-danger"></span>
                                    </div>
                                </div>
                                <!-- ./col -->

                                <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                    <div class="form-group">
                                        <label for="" class="form-label"><?= $this->lang->line('agency_alias'); ?></label>
                                        <input class="form-control" type="text" onkeyup="leftTrim(this)" name="agency_sort_name" id="agency_sort_name" placeholder="Enter Alias" maxlength="15" value="<?php if (isset($edit_agency) && !empty($edit_agency)) echo $edit_agency->agency_sort_name; ?>" />
                                        <span id="error_agency_sort_name" class="text-danger"></span>

                                    </div>
                                </div>
                                <!-- ./col -->

                                <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                    <div class="form-group">
                                        <input type="hidden" />
                                        <label for="" class="form-label"><?= $this->lang->line('agency_role'); ?></label>
                                        <select class="inner form-control" name="agency_role_id" id="agency_role_id">
                                            <option value="0"> Select Role</option>
                                            <?php if (isset($agency_roles) && !empty($agency_roles)) {
                                                foreach ($agency_roles as $agency_role) { ?>
                                                    <option value="<?= $agency_role->agency_role_id; ?>" <?php if (isset($edit_agency) && !empty($edit_agency) && $edit_agency->agency_role_id == $agency_role->agency_role_id) {
                                                                                                                echo 'selected';
                                                                                                            } ?>><?= $agency_role->agency_role_name; ?></option>
                                            <?php }
                                            } ?>
                                        </select>

                                        <span id="error_agency_role_id" class="text-danger"></span>
                                    </div>
                                </div>
                                <!-- ./col -->

                                <?php
                                $showDonorFields = (isset($edit_agency) && !empty($edit_agency) &&
                                    ($edit_agency->agency_role_id == 5 || $edit_agency->agency_role_id == 4));

                                $selectedFY = '';
                                if (!empty($this->session->flashdata('financial_year'))) {
                                    $selectedFY = $this->session->flashdata('financial_year');
                                } elseif (isset($edit_agency) && !empty($edit_agency)) {
                                    $selectedFY = $edit_agency->financial_year;
                                }

                                $donorAmount = '';
                                if (!empty($this->session->flashdata('donor_amount'))) {
                                    $donorAmount = $this->session->flashdata('donor_amount');
                                } elseif (isset($edit_agency) && !empty($edit_agency)) {
                                    $donorAmount = $edit_agency->donor_amount;
                                }
                                ?>

                                <!-- Financial Year -->
                                <div class="col-lg-4 col-md-4 col-sm-6 col-12" id="financial_year_div" style='display:none;'>
                                    <div class="form-group">
                                        <label class="form-label">Financial Year</label>
                                        <select class="inner form-control" name="financial_year" id="financial_year">
                                            <option value="">Select Year</option>
                                            <?php
                                            $startYear = 2023;
                                            $endYear   = date('Y');

                                            for ($year = $startYear; $year <= $endYear; $year++) {
                                                $FY = $year . '-' . ($year + 1);
                                            ?>
                                                <option value="<?= $FY; ?>" <?= ($selectedFY == $FY) ? 'selected' : ''; ?>>
                                                    <?= $FY; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                        <span id="error_financial_year" class="text-danger"></span>
                                    </div>
                                </div>

                                <!-- Donor Amount -->
                                <div class="col-lg-4 col-md-4 col-sm-6 col-12" id="donor_amount_div" style='display:none;'>
                                    <div class="form-group">
                                        <label class="form-label"><?= $this->lang->line('donor_amount'); ?></label>
                                        <input class="form-control decimal"
                                            type="text"
                                            name="donor_amount"
                                            id="donor_amount"
                                            placeholder="Enter Donor Amount"
                                            value="<?= $donorAmount; ?>" />
                                        <span id="error_donor_amount" class="text-danger"></span>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                    <div class="form-group">
                                        <label for="" class="form-label"><?= $this->lang->line('status'); ?></label>
                                        <div class="switch-field switch-btn">
                                            <input type="radio" id="active" name="agency_status"
                                                id="agency_status" value="1" checked <?php if (isset($edit_agency) && $edit_agency->agency_status == 1) echo "checked";  ?> />
                                            <label for="active"><?= $this->lang->line('active'); ?></label>
                                            <input type="radio" id="inactive" name="agency_status" value="0" <?php if (isset($edit_agency) && $edit_agency->agency_status == 0) echo "checked";  ?> />
                                            <label for="inactive"><?= $this->lang->line('inactive'); ?></label>
                                        </div>
                                        <span id="error_agency_status" class="text-danger"></span>
                                    </div>
                                </div>
                                <!-- ./col -->
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="btn-toolbar justify-content-end">
                                        <input class="btn btn-primary createTask red-tooltip" data-placement="bottom" title="Click to save Agency" type="submit" name="insert_agency" id="insert_agency" value="<?= $this->lang->line('submit'); ?>" />
                                        <button type="button" class="btn btn-secondary">Clear</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            <?php } ?>
            <div class="list-master-view">
                <div class="card custom-card">
                    <div class="card-header">
                        <h2 class="card-title">Agency List</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-grid-view table-responsive custom_scrollbar mobile-table-view">
                            <table id="agency" class="table table-striped table-bordered task_table_list">
                                <thead class="header-light">
                                    <tr>
                                        <th><?= $this->lang->line('s_no'); ?></th>
                                        <th><?= $this->lang->line('agency_name'); ?></th>
                                        <th><?php echo "Agency Hindi Name"; ?></th>
                                        <th><?= $this->lang->line('agency_alias'); ?></th>
                                        <th><?= $this->lang->line('agency_role'); ?></th>
                                        <!-- <th><?= $this->lang->line('donor_amount'); ?></th> -->
                                        <th><?= $this->lang->line('status'); ?></th>
                                        <!-- <th>Created On</th> -->
                                        <?php if (userPermission('update_agency')) { ?>
                                            <th><?= $this->lang->line('action'); ?></th>
                                        <?php } ?>
                                    </tr>

                                </thead>
                                <tbody>

                                    <?php if (isset($agencies) && !empty($agencies)) {
                                        $i = 1;
                                        foreach ($agencies as $agency) { ?>
                                            <tr>
                                                <td data-title="<?= $this->lang->line('s_no'); ?>"><?= $i ?> </td>
                                                <td data-title="<?= $this->lang->line('agency_name'); ?>"><?= $agency->agency_name ?></th>
                                                <td data-title="<?php echo "Agency Hindi Name"; ?>"><?= $agency->agency_name_hi ?></th>
                                                <td data-title="<?= $this->lang->line('agency_alias'); ?>"><?= $agency->agency_sort_name ?></th>
                                                <td data-title="<?= $this->lang->line('agency_role'); ?>"><?= $agency->agency_role_id ?></td>
                                                <!-- <td data-title="<?= $this->lang->line('donor_amount'); ?>"><?php if ($agency->donor_amount != '') {
                                                                                                                echo moneyFormatIndia($agency->donor_amount);
                                                                                                            } else {
                                                                                                                echo 'N/A';
                                                                                                            } ?></td> -->
                                                <td data-title="<?= $this->lang->line('status'); ?>">
                                                    <div class="status status-wrapper">
                                                        <span class="<?= ($agency->agency_status == 1) ? 'text-success' : 'text-danger' ?>">
                                                            <?= ($agency->agency_status == 1) ? 'Active' : 'Inactive' ?>
                                                        </span>
                                                    </div>
                                                </td>
                                                <!--  <td class=""><?= date('d-m-Y', strtotime($agency->created_on)) ?></td> -->
                                                <?php if (userPermission('update_agency')) { ?>
                                                    <td data-title="<?= $this->lang->line('action'); ?>">
                                                        <div class="tbl-btn-toolbar tooltip-toolbar">
                                                            <a class="btn-icon text-success tooltip-text" data-title="Edit Agency Details" href="<?= base_url('master/agencies/' . $agency->agency_id) ?>"><i class="fa fa-edit"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                            </tr>
                                        <?php } ?>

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

    <script type="text/javascript">
        $(document).on("keypress", ".decimal", function(event) {
            var $this = $(this);
            if ((event.which != 46 || $this.val().indexOf('.') != -1) &&
                ((event.which < 48 || event.which > 57) &&
                    (event.which != 0 && event.which != 8))) {
                event.preventDefault();
            }

            var text = $(this).val();
            if ((event.which == 46) && (text.indexOf('.') == -1)) {
                setTimeout(function() {
                    if ($this.val().substring($this.val().indexOf('.')).length > 6) {
                        $this.val($this.val().substring(0, $this.val().indexOf('.') + 20));
                    }
                }, 1);
            }

            if ((text.indexOf('.') != -1) &&
                (text.substring(text.indexOf('.')).length > 2) &&
                (event.which != 0 && event.which != 8) &&
                ($(this)[0].selectionStart >= text.length - 2)) {
                event.preventDefault();
            }
        });


        // $(document).on('change', '#agency_role_id', function() {
        //     var agency_role_id = $('#agency_role_id').val();
        //     if (agency_role_id == 5 || agency_role_id == 4) {
        //         $("#donor_amount_div").show();
        //         $("#financial_year_div").show();
        //     } else {
        //         $("#donor_amount_div").hide();
        //         $("#financial_year_div").hide();
        //         $("#donor_amount").val('');
        //         $("#financial_year").val('');
        //     }
        // });

        // $(document).on('change', '#financial_year', function() {
        //     var agency_edit_id = $('#agency_edit_id').val();
        //     //alert(agency_edit_id);
        //     var financial_year = $('#financial_year').val();
        //     if (agency_edit_id != '') {
        //         $.ajax({
        //             url: '<?= base_url('Master/getAgencyFYAmount'); ?>',
        //             type: 'POST',
        //             data: {
        //                 agency_edit_id: agency_edit_id,
        //                 financial_year: financial_year
        //             }
        //         }).done(function(res) {
        //             $("#donor_amount").val(res);
        //         });
        //     }
        // });

        setTimeout(function() {
            $(".alert-dismissable").hide();
        }, 5000);

        var tblAgency = $('#agency').DataTable({
            autoWidth: false,
            scrollX: true,
            scrollCollapse: true,

            fixedColumns: {
                leftColumns: 3
            },

            language: {
                searchPlaceholder: "Type Keywords"
            },

            columnDefs: [{
                    width: "30px",
                    targets: 0
                },
                {
                    width: "200px",
                    targets: 1
                },
                {
                    width: "130px",
                    targets: 2
                },
                {
                    width: "150px",
                    targets: 3
                },
                {
                    width: "130px",
                    targets: 4
                },
                {
                    width: "50px",
                    targets: "_all"
                }
            ],

            initComplete: function() {
                $('#agency').css({
                    'table-layout': 'fixed',
                    'width': '100%'
                });
                var table = this.api();

                setTimeout(function() {
                    table.columns.adjust().draw();

                    if (table.fixedColumns) {
                        table.fixedColumns().relayout();
                    }
                }, 200);
            }
        });
        $(window).on('resize', function() {
            if (tblAgency) {
                tblAgency.columns.adjust().draw();

                if (tblAgency.fixedColumns) {
                    tblAgency.fixedColumns().relayout();
                }
            }
        });
        var tblAgency;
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
                        'Task has been deleted.',
                        'success'
                    )
                }

            })
        });
        $(".form-control").click(function() {
            $(this).parents(".bmd-form-group").siblings(".bmd-label-floating").addClass("is-focused");
        });

        $('#toggleFilter').click(function(event) {
            $('.filter_prodcuts').slideToggle();
        });
    </script>

    <script>
        function messageAlert() {
            swal({
                title: 'Agency has been added successfully!',
                html: '',
                type: 'success'
            }).then((result) => {
                if (result.value) {
                    window.location.href = "task-list.php";
                }
            })
        }


        function validateForm() {

            var agency_name = $('#agency_name').val();
            var agency_name_hi = $('#agency_name_hi').val();
            var agency_sort_name = $('#agency_sort_name').val();
            var agency_role_id = $('#agency_role_id').val();


            if (agency_name == '') {
                $('#error_agency_name').html('Please enter Agency name');
                //$('html,body').animate({scrollTop: $("#agency_name").offset().top - 190},'slow');
                return false;
            } else {
                $('#error_agency_name').html('');
            }
            if (agency_sort_name == '') {
                $('#error_agency_sort_name').html('Please enter sort name');
                // $('html,body').animate({scrollTop: $("#agency_name").offset().top - 190},'slow');
                return false;
            } else {
                $('#error_agency_sort_name').html('');
            }

            if (agency_role_id == 0) {
                $('#error_agency_role_id').html('Please select Agency role');
                //$('html,body').animate({scrollTop: $("#agency_role_id").offset().top - 190},'slow');
                return false;
            } else {
                $('#error_agency_role_id').html('');
            }

          /*  if (agency_role_id == 5 || agency_role_id == 4) {
                var financial_year = $('#financial_year').val();
                var donor_amount = $('#donor_amount').val();
                if (financial_year == 0) {
                    $('#error_financial_year').html('Please select financial year');
                    $('html,body').animate({
                        scrollTop: $("#financial_year").offset().top - 190
                    }, 'slow');
                    return false;
                } else {
                    $('#error_financial_year').html('');
                }
                if (donor_amount == '') {
                    $('#error_donor_amount').html('Please enter donor amount');
                    $('html,body').animate({
                        scrollTop: $("#donor_amount").offset().top - 190
                    }, 'slow');
                    return false;
                } else {
                    $('#error_donor_amount').html('');
                }
            }
                */

            $("#insert_agency").hide();
            $("#load_icon").show();



        }
    </script>

    <script>
        $(function() {
            $("[name=agency_length]").removeClass('custom-select');
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#agency_wrapper .row:nth-of-type(2) .col-sm-12').css('height', window.innerHeight - 340);
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>



</body>

</html>