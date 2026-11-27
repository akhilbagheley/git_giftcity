<table class="table table-bordered table-hover onm-list-table mb-0">
    <thead>
        <tr>
            <th scope="col">Project Code</th>
            <th scope="col">Project Name</th>
            <th scope="col">Department</th>
            <th scope="col">Location</th>
            <th scope="col">Contract Period</th>
            <th scope="col">KPI Status</th>
            <th scope="col">Compliance</th>
            <th scope="col">Next Activity</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($onmProjects as $onmProject) { ?>
            <?php
            $kpiClass = ($onmProject['kpi_status'] === 'On Track') ? 'success' : 'warning';
            $complianceClass = ($onmProject['compliance_status'] === 'Complied') ? 'success' : 'info';
            ?>
            <tr>
                <td><?= html_escape($onmProject['project_code']); ?></td>
                <td><?= html_escape($onmProject['project_name']); ?></td>
                <td><?= html_escape($onmProject['department']); ?></td>
                <td><?= html_escape($onmProject['location']); ?></td>
                <td><?= html_escape($onmProject['contract_period']); ?></td>
                <td><span class="badge badge-<?= $kpiClass; ?>"><?= html_escape($onmProject['kpi_status']); ?></span></td>
                <td><span class="badge badge-<?= $complianceClass; ?>"><?= html_escape($onmProject['compliance_status']); ?></span></td>
                <td><?= html_escape($onmProject['next_activity']); ?></td>
                <td>
                    <a class="btn btn-sm btn-primary" href="<?= site_url('OnmProjectAdd'); ?>">
                        <i class="fa fa-pencil" aria-hidden="true"></i> Edit Project
                    </a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>