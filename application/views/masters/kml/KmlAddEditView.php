<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KML List- Simhasth Ujjain PMIS Admin</title>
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
                <?php if (userPermission('add_default_kml') || $this->uri->segment(3)) { ?>
                    <h1 class="page-title"><?php if (isset($edit_kml_data) && !empty($edit_kml_data)) {
                                                echo  'Update KML Category';
                                            } else {
                                                echo   'Add KML';
                                            } ?></h1>
                    <?php if (userPermission('add_kml_category')) { ?>
                        <div class="btn-toolbar">
                            <a class="btn btn-primary categoryViewBtn" title="Click to add Agency" href="<?= base_url('DefaultKML/category') ?>">
                                <i class="fa fa-plus"></i><span class="btn-text">Add KML Category</span>
                            </a>
                        </div>
                    <?php } ?>
                <?php } ?>
            </div>

            <?php if (userPermission('add_default_kml') || $this->uri->segment(3)) { ?>
                <div class="card">
                    <div class="card-body">


                        <?php if (!empty($this->session->flashdata('message'))) { ?>

                            <p class="mb-2 p-2 alert alert-success alert-dismissable savesuccessOpt1 
    <?php
                            if (!empty($this->session->flashdata('is_error')) && $this->session->flashdata('is_error') == 1) {
                                echo 'err_cls';
                            }
    ?>" role="alert">

                                <?php
                                echo $this->session->flashdata('message');
                                unset($_SESSION['message']);
                                ?>

                                <?php if (!empty($this->session->flashdata('pro_list'))) {
                                    $pro_list = $this->session->flashdata('pro_list'); ?>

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

                    <form id="agency_form" class="outer-repeater form-layout" enctype="multipart/form-data" action="<?= base_url('DefaultKML/insertAndUpdateKmlData'); ?>" method="POST" onsubmit="return validateForm()">
                        <input type="hidden" class="txt_csrfname" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                        <?php if (isset($edit_kml_data) && !empty($edit_kml_data)) { ?>
                            <input name="kml_id" id="kml_id" value="<?= $edit_kml_data->id ?>" type="hidden" />
                        <?php  } else { ?>
                            <input name="kml_id" id="kml_id" value="0" type="hidden" />
                        <?php } ?>

                        <div class="row">

                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Name</label>
                                    <input class="form-control"
                                        type="text"
                                        onkeyup="leftTrim(this)"
                                        name="name"
                                        id="name"
                                        placeholder="Enter Category Name"
                                        value="<?php
                                                if (isset($edit_kml_data) && !empty($edit_kml_data)) {
                                                    echo $edit_kml_data->name;
                                                } elseif (!empty($this->session->flashdata('name'))) {
                                                    echo $this->session->flashdata('name');
                                                    unset($_SESSION['name']);
                                                }
                                                ?>">
                                    <span id="error_name" class="text-danger"></span>
                                </div>
                            </div>
                            <?php if (isset($edit_kml_data) && !empty($edit_kml_data) && $edit_kml_data->kml_category_id > 0) {
                                $selectCategory = $edit_kml_data->kml_category_id;
                            } else {
                                $selectCategory = 0;
                            } ?>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Category</label>
                                    <select class="form-control" name="kml_category_id" id="kml_category_id">
                                        <option value="">Select Category</option>
                                        <?php if (isset($category) && !empty($category)) {
                                            foreach ($category as $ckey => $category) {
                                                $selected = '';
                                                if ($category->kml_category_id == $selectCategory) {
                                                    $selected = 'selected';
                                                }
                                                echo "<option value=" . $category->kml_category_id . " " . $selected . ">" . $category->category_name . "</option>";
                                            }
                                        } ?>
                                    </select>
                                    <span id="error_kml_category_id" class="text-danger"></span>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Upload KML<sup class="text-danger">*</sup></label>
                                    <input type="file" class="form-control" name="location_data" id="kmlFilechecktouploadData" placeholder="Upload Only PDF File" accept=".kml">
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label"><?= $this->lang->line('status') ?></label>
                                    <div class="switch-field switch-btn">
                                        <input type="radio" id="active" name="kml_status" value="1" checked <?php if (isset($edit_kml_data) && $edit_kml_data->kml_status == 1) echo "checked";  ?> />
                                        <label for="active"><?= $this->lang->line('active') ?></label>
                                        <input type="radio" id="inactive" name="kml_status" value="0" <?php if (isset($edit_kml_data) && $edit_kml_data->kml_status == 0) echo "checked";  ?> />
                                        <label for="inactive"><?= $this->lang->line('inactive') ?></label>
                                    </div>
                                    <span id="error_kml_status" class="text-danger"></span>
                                </div>
                            </div>
                        </div>

                        <div class="btn-toolbar justify-content-end">
                            <img id="load_icon" src="<?= base_url('assets/public/loading_icon.gif'); ?>" class="menu-icon" style="display:none;">
                            <input class="btn btn-primary createTask red-tooltip" data-placement="bottom" title="Click to save category" type="submit" name="insert_category" id="insert_category" value="Save">
                            <button type="button" class="btn btn-secondary">Reset</button>
                        </div>
                    </form>
                    <!-- add agency form -->

                    </div>

                </div>
            <?php } ?>

            <div class="list-master-view">
                <div class="card custom-card">
                    <div class="card-header">
                        <h2 class="card-title">KML Category List</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-grid-view table-responsive custom_scrollbar mobile-table-view">
                            <table id="agency" class="table table-striped table-bordered">
                                <thead class="header-light">
                                    <tr>
                                        <th><?= $this->lang->line('s_no') ?></th>
                                        <th><?= $this->lang->line('name') ?></th>
                                        <th>Category name</th>
                                        <th><?= $this->lang->line('created_date') ?></th>
                                        <th><?= $this->lang->line('status') ?></th>
                                        <?php if (userPermission('edit_kmledit_default_kml') || userPermission('delete_default_kml')) { ?>
                                            <th><?= $this->lang->line('action') ?></th>
                                        <?php } ?>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php if (isset($kmlList) && !empty($kmlList)) {
                                        $i = 1;
                                        foreach ($kmlList as $result) { ?>
                                            <tr id="category_tr_<?php echo $result->id; ?> " class="category-dynamic-<?php echo $result->id; ?> odd">
                                                <td data-title="<?= $this->lang->line('s_no') ?>"><?= $i ?> </td>
                                                <td data-title="<?= $this->lang->line('name') ?>"><?= $result->name ?></td>
                                                <td data-title="Category Name"><?= getKmlCategoryNameById($result->kml_category_id) ?></td>
                                                <td data-title="<?= $this->lang->line('created_date') ?>"><?= date('d/m/y', strtotime($result->created_on)); ?></td>
                                                <td data-title="<?= $this->lang->line('status') ?>">
                                                    <div class="status status-wrapper">
                                                        <span class="<?= ($result->kml_status == 1) ? 'text-success' : 'text-danger' ?>">
                                                            <?= ($result->kml_status == 1)
                                                                ? $this->lang->line('active')
                                                                : $this->lang->line('inactive'); ?>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td data-title="<?= $this->lang->line('action') ?>">
                                                    <div class="tbl-btn-toolbar tooltip-toolbar">
                                                        <?php if (userPermission('edit_default_kml')) { ?>
                                                            <a class="btn-icon text-success tooltip-text" href="<?= base_url('DefaultKML/kml/' . $result->id) ?>" data-title="Edit Category Details">
                                                                <i class="fa fa-edit"></i> </a>
                                                        <?php } ?>

                                                        <?php if (userPermission('delete_default_kml')) { ?>
                                                            <a href="javascript:void(0)" class="deleteInvoice btn-icon text-danger tooltip-text" onclick="deleteKml(<?php echo $result->id; ?>)" data-backdrop="static" data-keyboard="false" data-title="Delete Kml"><i class="fa fa-trash"></i> </a>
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
                    width: "250px",
                    targets: 1
                },
                {
                    width: "200px",
                    targets: 2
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
            var kml_category_id = $('#kml_category_id').val();
            var kml_id = $('#kml_id').val();
            var kmlFilechecktouploadData = $('#kmlFilechecktouploadData').val();

            if (name == '') {
                $('#error_name').html('Please enter Location name');
                $('html,body').animate({
                    scrollTop: $("#name").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_name').html('');
            }



            if (kml_category_id == '') {
                $('#error_kml_category_id').html('Please select category');
                $('html,body').animate({
                    scrollTop: $("#kml_category_id").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_kml_category_id').html('');
            }

            if (kml_id == '' || kml_id == 0) {
                if (kmlFilechecktouploadData == '') {
                    $('#error_kmlFilechecktouploadData').html('Please select category');
                    $('html,body').animate({
                        scrollTop: $("#kmlFilechecktouploadData").offset().top - 190
                    }, 'slow');
                    return false;
                } else {
                    $('#error_kmlFilechecktouploadData').html('');
                }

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

        function deleteKml(kml_id) {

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
                        url: '<?= base_url('DefaultKML/deleteKml'); ?>',
                        type: 'POST',
                        data: {
                            kml_id: kml_id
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
                                $('.category-dynamic-' + kml_id + ' odd').trigger('click');
                                $('#category_tr_' + kml_id).remove();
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
        $(document).on('change', '#kmlFilechecktouploadData', function() {
            const fileInput = $(this)[0];
            const errorDiv = $('#error');
            errorDiv.text('');
            if (!fileInput.files || fileInput.files.length === 0) {
                swal('', 'Please select a file.', 'error');
                return;
            }
            const file = fileInput.files[0];
            const fileName = file.name;
            const strictKmlRegex = /^[^\.]+\.kml$/i;
            if (!strictKmlRegex.test(fileName)) {
                swal('', 'Please select a valid .kml file', 'error');
                $(this).val('');
                return false;
            }
        });
    </script>
</body>

</html>