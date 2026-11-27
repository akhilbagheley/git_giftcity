<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Manage Quality Audit Category - Simhasth Ujjain PMIS Admin</title>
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
                <h1 class="page-title">Quality Audit Category Master</h1>
                <?php if($this->session->userdata('cv_user_id')==1){?>
                    <div class="btn-toolbar">
                        <a class="btn btn-primary stageViewBtn" href="<?= base_url('PortalMaster/QualityAuditCategory'); ?>">
                            <i class="fa fa-plus"></i><span class="btn-text">Add New</span>
                        </a>
                    </div>
                <?php } ?>
            </div>

            <?php if ($this->session->flashdata('message')) { ?>
                <div class="alert alert-<?= ($this->session->flashdata('is_error') == 1) ? 'danger' : 'success'; ?> alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <?= $this->session->flashdata('message'); ?>
                </div>
            <?php } ?>

            <div class="card">
                <div class="card-body">
                    <?php if ($this->session->userdata('cv_user_id')==1 || $this->uri->segment(3)) { ?>

                    <form id="agency_form" class="outer-repeater form-layout" action="<?= base_url('PortalMaster/QualityAuditCategory/insertAndUpdateQualityAuditCategory'); ?>" method="POST" onsubmit="return validateForm()">
                        <input type="hidden" class="txt_csrfname" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                        <?php if (isset($edit) && !empty($edit)) { ?>
                            <input name="edit_id" value="<?= $edit->id ?>" type="hidden" />
                        <?php } ?>

                        <div class="row">
                            <div class="col-lg-8 col-md-8 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="name" class="form-label">Category Name</label>
                                    <input class="form-control" type="text" onkeyup="leftTrim(this)" name="name" id="name" placeholder="Enter Category Name (e.g. Category A1)" value="<?php if (isset($edit) && !empty($edit)) echo $edit->name; ?><?php if (!empty($this->session->flashdata('name'))) { echo $this->session->flashdata('name'); unset($_SESSION['name']); } ?>">
                                    <span id="error_name" class="text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label"><?= $this->lang->line('status'); ?></label> 
                                    <div class="switch-field switch-btn">
                                        <input type="radio" id="active" name="status" value="1" <?= (!isset($edit) || (isset($edit) && $edit->status == 1)) ? 'checked' : ''; ?> />
                                        <label for="active"><?= $this->lang->line('active'); ?></label>
                                        <input type="radio" id="inactive" name="status" value="0" <?= (isset($edit) && $edit->status == 0) ? 'checked' : ''; ?> />
                                        <label for="inactive"><?= $this->lang->line('inactive'); ?></label>
                                    </div> 
                                    <span id="error_status" class="text-danger"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Dynamic Category Steps Table -->
                        <div class="row mt-3">
                            <div class="col-12">
                                <h5>Category Step Details</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="stepsTable">
                                        <thead class="bg-light">
                                            <tr>
                                                <th style="width: 8%;">S.No.</th>
                                                <th style="width: 40%;">Step / Stage Name</th>
                                                <th>Remark</th>
                                                <th style="width: 8%; text-align: center;">
                                                    <button type="button" class="btn btn-sm btn-success" id="addStepBtn"><i class="fa fa-plus"></i></button>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (isset($edit_steps) && !empty($edit_steps)) { 
                                                foreach ($edit_steps as $k => $step) { ?>
                                                    <tr>
                                                        <td class="sno-col font-weight-bold"><?= $k + 1 ?></td>
                                                        <td>
                                                            <!-- Hidden Field for Step ID to preserve update logic -->
                                                            <input type="hidden" name="step_id[]" value="<?= $step->id ?>">
                                                            <input type="text" class="form-control" name="step_name[]" value="<?= $step->step_name ?>" placeholder="Enter Step Name" required>
                                                        </td>
                                                        <td><input type="text" class="form-control" name="remark[]" value="<?= $step->remark ?>" placeholder="Enter Remark"></td>
                                                        <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-step"><i class="fa fa-trash"></i></button></td>
                                                    </tr>
                                                <?php } 
                                            } else { ?>
                                                <!-- Default Row -->
                                                <tr>
                                                    <td class="sno-col font-weight-bold">1</td>
                                                    <td>
                                                        <input type="hidden" name="step_id[]" value="0">
                                                        <input type="text" class="form-control" name="step_name[]" placeholder="Enter Step Name (e.g. 1st Quality Inspection)" required>
                                                    </td>
                                                    <td><input type="text" class="form-control" name="remark[]" placeholder="Enter Remark"></td>
                                                    <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-step"><i class="fa fa-trash"></i></button></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="btn-toolbar justify-content-end mt-3">
                            <img id="load_icon" src="<?= base_url('assets/public/loading_icon.gif'); ?>" class="menu-icon" style="display:none;">
                            <input class="btn btn-primary createTask red-tooltip" data-placement="bottom" title="Click to save Category" type="submit" name="insert_stage" id="insert_stage" value="<?= $this->lang->line('submit'); ?>">
                            <a href="<?= base_url('PortalMaster/QualityAuditCategory'); ?>" class="btn btn-secondary ml-2">Reset</a>
                        </div>
                    </form>

                <?php } ?>
                </div>
            </div>

            <!-- List Master View -->
            <div class="list-master-view"> 
                <div class="card custom-card">
                    <div class="card-header">
                        <h2 class="card-title">Quality Audit Category List</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-grid-view table-responsive custom_scrollbar mobile-table-view">
                            <table id="agency" class="table table-striped table-bordered">
                                <thead class="header-light">
                                    <tr>
                                        <th><?= $this->lang->line('s_no'); ?></th>
                                        <th>Category Name</th>
                                        <th>Configured Steps / Remarks</th>
                                        <th><?= $this->lang->line('status'); ?></th>
                                        <?php if ($this->session->userdata('cv_user_id')==1) { ?>
                                            <th><?= $this->lang->line('action'); ?></th>
                                        <?php } ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (isset($categories) && !empty($categories)) {
                                        $i = 1;
                                        foreach ($categories as $result) { ?>
                                            <tr>
                                                <td data-title="<?= $this->lang->line('s_no'); ?>"><?= $i ?> </td>
                                                <td data-title="Category Name"><?= $result->name ?></td>
                                                <td data-title="Configured Steps">
                                                    <?php 
                                                    if (!empty($result->steps)) {
                                                        echo "<ul class='mb-0 pl-3'>";
                                                        foreach ($result->steps as $stp) {
                                                            $rmk = !empty($stp->remark) ? " <small class='text-muted'>(" . $stp->remark . ")</small>" : "";
                                                            echo "<li><b>" . $stp->step_name . "</b>" . $rmk . "</li>";
                                                        }
                                                        echo "</ul>";
                                                    } else {
                                                        echo "<span class='text-muted'>No steps configured</span>";
                                                    }
                                                    ?>
                                                </td>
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
                                                            <a class="btn-icon text-success tooltip-text" href="<?= base_url('PortalMaster/QualityAuditCategory/index/' . $result->id) ?>" data-title="Edit Category Details">
                                                                <i class="fa fa-edit"></i> 
                                                            </a>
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
            columnDefs: [
                { width: "50px", targets: 0 },
                { width: "200px", targets: 1 },
                { width: "350px", targets: 2 },
                { width: "80px", targets: 3 },
                { width: "80px", targets: 4 }
            ],
            initComplete: function() {
                $('#agency').css({
                    'table-layout': 'fixed',
                    'width': '100%'
                });
            }
        });

        // Form Validation
        function validateForm() {
            var name = $('#name').val().trim();

            if (name == '') {
                $('#error_name').html('Please enter category name');
                $('html,body').animate({
                    scrollTop: $("#name").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_name').html('');
            }

            $("#insert_stage").hide();
            $("#load_icon").show();
            return true;
        }

        // Dynamic Rows JS
        $(document).ready(function() {
            function updateSNo() {
                $('#stepsTable tbody tr').each(function(index) {
                    $(this).find('.sno-col').text(index + 1);
                });
            }

            $('#addStepBtn').click(function() {
                var newRow = `<tr>
                    <td class="sno-col font-weight-bold"></td>
                    <td>
                        <input type="hidden" name="step_id[]" value="0">
                        <input type="text" class="form-control" name="step_name[]" placeholder="Enter Step Name" required>
                    </td>
                    <td><input type="text" class="form-control" name="remark[]" placeholder="Enter Remark"></td>
                    <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-step"><i class="fa fa-trash"></i></button></td>
                </tr>`;
                $('#stepsTable tbody').append(newRow);
                updateSNo();
            });

            $(document).on('click', '.remove-step', function() {
                if ($('#stepsTable tbody tr').length > 1) {
                    $(this).closest('tr').remove();
                    updateSNo();
                } else {
                    alert('At least one step is required.');
                }
            });
        });
    </script>
</body>

</html>