<table class="table table-bordered table-hover dlp-list-table mb-0">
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
        <?php if (empty($developerLeadProjects)): ?>
            <tr>
                <td class="developer-project-list-status" colspan="8">No developer-led projects have been added.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($developerLeadProjects as $developerLeadProject): ?>
                <tr>
                    <td><?= html_escape($developerLeadProject['project_code']); ?></td>
                    <td><?= html_escape($developerLeadProject['project_name']); ?></td>
                    <td><?= html_escape($developerLeadProject['building_name']); ?></td>
                    <td><span class="dlp-list-badge"><?= html_escape(str_replace('_', '-', $developerLeadProject['area_type'])); ?></span></td>
                    <td><?= html_escape(ucfirst($developerLeadProject['building_use'])); ?></td>
                    <td><?= html_escape($developerLeadProject['approval_status'] ? ucfirst($developerLeadProject['approval_status']) : 'Not set'); ?></td>
                    <td><?= html_escape(date('d M Y, h:i A', strtotime($developerLeadProject['updated_at']))); ?></td>
                    <td>
                        <a class="btn btn-sm btn-primary" href="<?= html_escape($developerLeadProject['edit_url']); ?>">
                            <i class="fa fa-pencil" aria-hidden="true"></i> Edit Project
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
