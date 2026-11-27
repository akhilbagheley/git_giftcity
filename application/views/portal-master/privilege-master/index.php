<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Privilege Master</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/admin-component/adminCssLinks'); ?>
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
</head>

<body>
    <?php $this->load->view('common/admin-component/top-bar'); ?>
    <?php $this->load->view('common/admin-component/sidebar'); ?>

    <main class="main">
        <div class="main-content">
            <div class="page-header page-top-header">
                <h1 class="page-title">Privilege Master</h1>
            </div>

            <?php if ($this->session->flashdata('message')) { ?>
                <div class="alert alert-<?= ($this->session->flashdata('is_error') == 1) ? 'danger' : 'success'; ?> alert-dismissible fade show" role="alert">
                    <?= html_escape($this->session->flashdata('message')); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php } ?>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Create Privilege</h2>
                </div>
                <div class="card-body">
                    <form id="privilege_form" action="<?= base_url('PortalMaster/PrivilegeMaster/create'); ?>" method="POST">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                        <div class="row align-items-end">
                            <div class="col-lg-8 col-md-8 col-sm-12">
                                <div class="form-group">
                                    <label for="privilege_name" class="form-label">
                                        Privilege Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" name="privilege_name" id="privilege_name"
                                        maxlength="64" pattern="[a-z][a-z0-9_]{2,63}"
                                        placeholder="Example: view_delay_monitoring" required>
                                    <small class="text-muted">Use lowercase letters, numbers and underscores only.</small>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <div class="btn-toolbar">
                                    <button type="submit" class="btn btn-primary" id="create_privilege">
                                        <i class="ph-light ph-plus-circle"></i>
                                        <span class="btn-text">Create Privilege</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card custom-card mt-3">
                <div class="card-header">
                    <h2 class="card-title">Existing Privileges</h2>
                </div>
                <div class="card-body">
                    <div class="table-grid-view table-responsive custom_scrollbar mobile-table-view">
                        <table id="privilegeTable" class="table table-striped table-bordered">
                            <thead class="header-light">
                                <tr>
                                    <th>S.No.</th>
                                    <th>Privilege Name</th>
                                    <th>Admin Access</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($privileges as $index => $privilege) { ?>
                                    <tr>
                                        <td><?= $index + 1; ?></td>
                                        <td><?= html_escape($privilege); ?></td>
                                        <td>
                                            <?php $isEnabled = !empty($adminPrivileges) && (int) $adminPrivileges->{$privilege} === 1; ?>
                                            <span class="<?= $isEnabled ? 'text-success' : 'text-danger'; ?>">
                                                <?= $isEnabled ? 'Enabled' : 'Disabled'; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <?php $this->load->view('common/admin-component/adminFooter'); ?>
    </main>

    <?php $this->load->view('common/admin-component/adminJsLinks'); ?>
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <script>
        $('#privilegeTable').DataTable({
            autoWidth: false,
            scrollX: true,
            language: {
                searchPlaceholder: 'Type Keywords'
            }
        });

        $('#privilege_form').on('submit', function() {
            $('#create_privilege').prop('disabled', true);
        });
    </script>
</body>

</html>