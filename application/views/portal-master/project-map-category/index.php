<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Project & Audit Category Mapping - PMIS Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/admin-component/adminCssLinks'); ?>
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/select2.min.css'); ?>" rel="stylesheet" />
    <!-- SweetAlert CSS/JS CDN (Included for Swal popups) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* Fix button overlap issues */
        .tbl-action-btn-group {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important; /* Proper spacing between Edit & Delete */
            white-space: nowrap !important;
        }
        .btn-action-custom {
            display: inline-flex !important;
            align-items: center !important;
            gap: 4px;
            padding: 4px 8px;
            font-size: 13px;
            text-decoration: none !important;
            border-radius: 4px;
        }
        .btn-action-custom:hover {
            opacity: 0.8;
        }
    </style>
</head>

<body>
    <?php $this->load->view('common/admin-component/top-bar'); ?>
    <?php $this->load->view('common/admin-component/sidebar'); ?>

    <main class="main">
        <div class="main-content">
            <div class="page-header page-top-header">
                <h1 class="page-title">Project Audit Category Mapping</h1>
            </div>

            <?php if ($this->session->flashdata('message')) { ?>
                <div class="alert alert-<?= ($this->session->flashdata('is_error') == 1) ? 'danger' : 'success'; ?> alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <?= $this->session->flashdata('message'); ?>
                </div>
            <?php } ?>

            <!-- Mapping Form -->
            <div class="card">
                <div class="card-body">
                    <form id="mapping_form" action="<?= base_url('PortalMaster/ProjectMapCategory/saveMapping'); ?>" method="POST" onsubmit="return validateForm()">
                        <input type="hidden" class="txt_csrfname" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                        
                        <!-- Hidden field for Edit ID -->
                        <input type="hidden" name="edit_id" value="<?= isset($edit) ? $edit->id : ''; ?>">

                        <div class="row">
                            <!-- Category Dropdown -->
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="form-group">
                                    <label class="form-label">Audit Category <span class="text-danger">*</span></label>
                                    <select name="category_id" id="category_id" class="form-control select2">
                                        <option value="">-- Select Category --</option>
                                        <?php if (!empty($categories)) {
                                            foreach ($categories as $cat) { 
                                                $selected = (isset($edit) && $edit->category_id == $cat->id) ? 'selected' : '';
                                                echo "<option value='".$cat->id."' ".$selected.">".$cat->name."</option>";
                                            }
                                        } ?>
                                    </select>
                                    <span id="error_category" class="text-danger"></span>
                                </div>
                            </div>

                            <!-- Multiple Projects Dropdown -->
                            <div class="col-lg-5 col-md-6 col-12">
                                <div class="form-group">
                                    <label class="form-label">Select Projects (Multiple) <span class="text-danger">*</span></label>
                                    <select name="project_ids[]" id="project_ids" class="form-control select2-multiple" multiple="multiple" data-placeholder="Select Projects...">
                                        <?php if (!empty($projects)) {
                                            foreach ($projects as $proj) {
                                                $p_selected = (in_array($proj->project_id, $selected_project_ids)) ? 'selected' : '';
                                                echo "<option value='".$proj->project_id."' ".$p_selected.">".$proj->project_title."</option>";
                                            }
                                        } ?>
                                    </select>
                                    <span id="error_projects" class="text-danger"></span>
                                </div>
                            </div>

                            <!-- Status Field -->
                            <div class="col-lg-3 col-md-6 col-12">
                                <div class="form-group">
                                    <label class="form-label">Status</label>
                                    <select name="status" id="status" class="form-control select2">
                                        <option value="1" <?= (isset($edit) && $edit->status == 1) ? 'selected' : ''; ?>>Active</option>
                                        <option value="0" <?= (isset($edit) && $edit->status == 0) ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="btn-toolbar justify-content-end mt-3">
                            <button type="submit" class="btn btn-primary" id="submit_btn"><?= isset($edit) ? 'Update Mapping' : 'Save Mapping'; ?></button>
                            <a href="<?= base_url('PortalMaster/ProjectMapCategory'); ?>" class="btn btn-secondary ml-2">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- List View Table -->
            <div class="list-master-view mt-4">
                <div class="card custom-card">
                    <div class="card-header">
                        <h2 class="card-title">Project & Audit Category Mapping List</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="mappingTable" class="table table-striped table-bordered">
                                <thead class="header-light">
                                    <tr>
                                        <th style="width: 50px;"><?= $this->lang->line('s_no'); ?></th>
                                        <th>Project Title</th>
                                        <th>Category Name</th>
                                        <th style="width: 100px;"><?= $this->lang->line('status'); ?></th>
                                        <?php if ($this->session->userdata('cv_user_id') == 1) { ?>
                                            <th style="width: 140px; text-align: center;"><?= $this->lang->line('action'); ?></th>
                                        <?php } ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($mapping_list)) {
                                        $i = 1;
                                        foreach ($mapping_list as $row) { ?>
                                            <tr id="row_<?= $row->mapping_id; ?>">
                                                <td><?= $i++ ?></td>
                                                <td><b><?= $row->project_title ?></b></td>
                                                <td><?= $row->category_name ?></td>
                                                <td>
                                                    <span class="<?= ($row->status == 1) ? 'text-success' : 'text-danger' ?>">
                                                        <?= ($row->status == 1) ? $this->lang->line('active') : $this->lang->line('inactive'); ?>
                                                    </span>
                                                </td>
                                                <?php if ($this->session->userdata('cv_user_id') == 1) { ?>
                                                    <td>
                                                        <div class="tbl-action-btn-group">
                                                            <!-- Edit Button -->
                                                            <a class="btn-action-custom text-success" href="<?= base_url('PortalMaster/ProjectMapCategory/index/' . $row->mapping_id) ?>" title="Edit Mapping">
                                                                <i class="fa fa-edit"></i> Edit
                                                            </a>
                                                            <!-- AJAX Delete Button -->
                                                            <a class="btn-action-custom text-danger" href="javascript:void(0);" onclick="deleteMappingAjax(<?= $row->mapping_id; ?>)" title="Delete Mapping">
                                                                <i class="fa fa-trash"></i> Delete
                                                            </a>
                                                        </div>
                                                    </td>
                                                <?php } ?>
                                            </tr>
                                    <?php } 
                                    } else { ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">No mappings found</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <?php $this->load->view('common/admin-component/adminFooter'); ?>
    </main>

    <?php $this->load->view('common/admin-component/adminJsLinks'); ?>
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('new_assets/js/select2.min.js'); ?>"></script>

    <script type="text/javascript">
        var table;
        $(document).ready(function() {
            table = $('#mappingTable').DataTable({
                autoWidth: false,
                language: { searchPlaceholder: "Search Mapping..." }
            });

            $('.select2').select2({ width: '100%' });
            $('.select2-multiple').select2({
                width: '100%',
                placeholder: "Select Projects...",
                allowClear: true
            });
        });

        function validateForm() {
            var cat = $('#category_id').val();
            var projects = $('#project_ids').val();
            var valid = true;

            if (cat == '') {
                $('#error_category').html('Please select audit category');
                valid = false;
            } else {
                $('#error_category').html('');
            }

            if (!projects || projects.length === 0) {
                $('#error_projects').html('Please select at least one project');
                valid = false;
            } else {
                $('#error_projects').html('');
            }

            return valid;
        }

        // --- SweetAlert AJAX Delete Function ---
    function deleteMappingAjax(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This record will be permanently deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            
            // CSRF Token values for Security
            var csrfName = $('.txt_csrfname').attr('name');
            var csrfHash = $('.txt_csrfname').val();

            $.ajax({
                url: "<?= base_url('PortalMaster/ProjectMapCategory/deleteMappingAjax'); ?>",
                type: "POST",
                data: {
                    id: id,
                    [csrfName]: csrfHash
                },
                dataType: "json",
                success: function(response) {
                    // Update CSRF Token if returned
                    if(response.csrfHash) {
                        $('.txt_csrfname').val(response.csrfHash);
                    }

                    if (response.status === 'success') {
                        Swal.fire(
                            'Deleted!',
                            response.message,
                            'success'
                        );
                        
                        // Remove row from DataTable seamlessly
                        table.row($('#row_' + id)).remove().draw(false);
                    } else {
                        Swal.fire(
                            'Error!',
                            response.message || 'Something went wrong, please try again.',
                            'error'
                        );
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'An error occurred while connecting to the server.', 'error');
                }
            });
        }
    });
}
    </script>
</body>

</html>