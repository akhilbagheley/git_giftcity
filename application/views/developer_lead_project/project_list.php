<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Developer Lead Projects</title>
    <?php $this->load->view('common/dashhead'); ?>
    <style>
        .dlp-list-shell { padding: 24px 0 40px; }
        .dlp-list-header { align-items: center; display: flex; gap: 16px; justify-content: space-between; margin-bottom: 20px; }
        .dlp-list-header h1 { font-size: 1.75rem; margin: 0; }
        .dlp-list-card { background: #fff; border: 1px solid #e4e7ec; border-radius: 8px; padding: 20px; }
        .dlp-list-search { display: flex; gap: 10px; margin-bottom: 18px; max-width: 620px; }
        .dlp-list-table th { white-space: nowrap; }
        .dlp-list-empty { color: #667085; padding: 32px !important; text-align: center; }
        .dlp-list-badge { background: #f2f4f7; border-radius: 999px; display: inline-block; padding: 4px 9px; text-transform: capitalize; }
        @media (max-width: 767px) {
            .dlp-list-header { align-items: stretch; flex-direction: column; }
            .dlp-list-search { flex-direction: column; }
        }
    </style>
</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main class="container-fluid dlp-list-shell">
        <div class="dlp-list-header">
            <div>
                <h1>Developer Lead Projects</h1>
                <p class="text-muted mb-0">View and update developer-led project records.</p>
            </div>
            <a class="btn btn-primary" href="<?= site_url('DeveloperLeadProject/index'); ?>">
                <i class="fa fa-plus" aria-hidden="true"></i> Add Project
            </a>
        </div>

        <section class="dlp-list-card" aria-label="Developer lead project list">
            <form class="dlp-list-search" method="get" action="<?= site_url('DeveloperLeadProject/projects'); ?>">
                <label class="sr-only" for="dlpProjectSearch">Search projects</label>
                <input
                    class="form-control"
                    id="dlpProjectSearch"
                    name="q"
                    type="search"
                    value="<?= html_escape($search); ?>"
                    maxlength="100"
                    placeholder="Search by project code, project name or building">
                <button class="btn btn-primary" type="submit">Search</button>
                <?php if ($search !== ''): ?>
                    <a class="btn btn-default" href="<?= site_url('DeveloperLeadProject/projects'); ?>">Clear</a>
                <?php endif; ?>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover dlp-list-table">
                    <thead>
                        <tr>
                            <th scope="col">Project Code</th>
                            <th scope="col">Project Name</th>
                            <th scope="col">Building</th>
                            <th scope="col">Area</th>
                            <th scope="col">Building Use</th>
                            <th scope="col">Approval Status</th>
                            <th scope="col">Last Updated</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($projects)): ?>
                            <tr>
                                <td class="dlp-list-empty" colspan="8">
                                    <?= $search === '' ? 'No developer lead projects have been added.' : 'No projects match your search.'; ?>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($projects as $project): ?>
                                <tr>
                                    <td><?= html_escape($project['project_code']); ?></td>
                                    <td><?= html_escape($project['project_name']); ?></td>
                                    <td><?= html_escape($project['building_name']); ?></td>
                                    <td><span class="dlp-list-badge"><?= html_escape(str_replace('_', '-', $project['area_type'])); ?></span></td>
                                    <td><?= html_escape(ucfirst($project['building_use'])); ?></td>
                                    <td><?= html_escape($project['approval_status'] ? ucfirst($project['approval_status']) : 'Not set'); ?></td>
                                    <td><?= html_escape(date('d M Y, h:i A', strtotime($project['updated_at']))); ?></td>
                                    <td>
                                        <a class="btn btn-sm btn-primary" href="<?= html_escape($project['edit_url']); ?>">
                                            <i class="fa fa-pencil" aria-hidden="true"></i> Edit Project
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>
</body>

</html>
