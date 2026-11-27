<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Agency Map with Project - PMIS Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/admin-component/adminCssLinks'); ?>
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/select2.min.css'); ?>" rel="stylesheet" />
</head>

<body>
    <?php $this->load->view('common/admin-component/top-bar'); ?>
    <?php $this->load->view('common/admin-component/sidebar'); ?>

    <main class="main">
        <div class="main-content">
            <div class="page-header page-top-header">
                <h1 class="page-title">Agency Map with Project</h1>
            </div>

            <?php if ($this->session->flashdata('message')): ?>
                <div class="alert alert-<?= $this->session->flashdata('is_error') ? 'danger' : 'success' ?> alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <?= html_escape($this->session->flashdata('message')) ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <form action="<?= base_url('PortalMaster/ProjectMapAgency/saveMapping') ?>" method="POST">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                        <div class="row">
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="form-group">
                                    <label for="agency_id" class="form-label">Agency <span class="text-danger">*</span></label>
                                    <select name="agency_id" id="agency_id" class="form-control select2" required>
                                        <option value="">-- Select Agency --</option>
                                        <?php foreach ($agencies as $agency): ?>
                                            <option value="<?= (int)$agency->agency_id ?>"><?= html_escape($agency->agency_name) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-8 col-md-6 col-12">
                                <div class="form-group">
                                    <label for="project_ids" class="form-label">Projects <span class="text-danger">*</span></label>
                                    <select name="project_ids[]" id="project_ids" class="form-control select2-multiple" multiple required data-placeholder="Select one or more projects">
                                        <?php foreach ($projects as $project): ?>
                                            <option value="<?= (int)$project->project_id ?>"><?= html_escape($project->project_title) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="btn-toolbar justify-content-end mt-3">
                            <button type="submit" class="btn btn-primary">Map Projects</button>
                            <a href="<?= base_url('PortalMaster/ProjectMapAgency') ?>" class="btn btn-secondary ml-2">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="list-master-view mt-4">
                <div class="card custom-card">
                    <div class="card-header">
                        <h2 class="card-title">Agency and Project Mapping List</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="mappingTable" class="table table-striped table-bordered">
                                <thead class="header-light">
                                    <tr>
                                        <th style="width:60px">S.No.</th>
                                        <th>Agency</th>
                                        <th>Project</th>
                                        <th style="width:110px">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($mapping_list as $index => $mapping): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><?= html_escape($mapping->agency_name) ?></td>
                                            <td><?= html_escape($mapping->project_title) ?></td>
                                            <td>
                                                <form action="<?= base_url('PortalMaster/ProjectMapAgency/deleteMapping') ?>" method="POST" onsubmit="return confirm('Delete this project-agency mapping?');">
                                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                                    <input type="hidden" name="mapping_id" value="<?= (int)$mapping->mapping_id ?>">
                                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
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
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('new_assets/js/select2.min.js') ?>"></script>
    <script>
        $(function() {
            $('#mappingTable').DataTable({
                autoWidth: false,
                language: { searchPlaceholder: 'Search agency or project...' }
            });
            $('.select2').select2({ width: '100%' });
            $('.select2-multiple').select2({
                width: '100%',
                placeholder: 'Select one or more projects',
                allowClear: true
            });
        });
    </script>
</body>

</html>
