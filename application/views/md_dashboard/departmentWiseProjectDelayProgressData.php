<!-- departmentWiseProjectDelayProgressData view -->
<table id="dailyProjectReportOnePageTableDelay" class="table table-bordered">
    <thead class="dark-header">
        <tr>
            <th>S.No</th>
            <th>Executing Agency Name</th>
            <th class="text-center">On Track (Contractor Onboarded)</th>
            <th class="text-center">1-10%</th>
            <th class="text-center">11-25%</th>
            <th class="text-center">26-50%</th>
            <th class="text-center">51-75%</th>
            <th class="text-center">76-100%</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($projectData) && count($projectData) > 0):
            foreach ($projectData as $key => $project): ?>
            <tr>
                <td><?= $key + 1 ?></td>
                <td><?= $project['department_name'] ?></td>

                <td class="text-center work-not-started"
                    <?= ($project['no_difference'] > 0) ? 'style="cursor:pointer;"' : '' ?>
                    onclick="filterByAgencyAndType('no_difference', <?= $project['agency_id'] ?>, 'agency')">
                    <?= ($project['no_difference'] > 0) ? $project['no_difference'] : '' ?>
                </td>

                <td class="text-center work-progress__step__1"
                    <?= ($project['diff_1_10'] > 0) ? 'style="cursor:pointer;"' : '' ?>
                    onclick="filterByAgencyAndType('diff_1_10', <?= $project['agency_id'] ?>, 'agency')">
                    <?= ($project['diff_1_10'] > 0) ? $project['diff_1_10'] : '' ?>
                </td>

                <td class="text-center work-progress__step__2"
                    <?= ($project['diff_11_25'] > 0) ? 'style="cursor:pointer;"' : '' ?>
                    onclick="filterByAgencyAndType('diff_11_25', <?= $project['agency_id'] ?>, 'agency')">
                    <?= ($project['diff_11_25'] > 0) ? $project['diff_11_25'] : '' ?>
                </td>

                <td class="text-center work-progress__step__3"
                    <?= ($project['diff_26_50'] > 0) ? 'style="cursor:pointer;"' : '' ?>
                    onclick="filterByAgencyAndType('diff_26_50', <?= $project['agency_id'] ?>, 'agency')">
                    <?= ($project['diff_26_50'] > 0) ? $project['diff_26_50'] : '' ?>
                </td>

                <td class="text-center work-progress__step__4 text-white"
                    <?= ($project['diff_51_75'] > 0) ? 'style="cursor:pointer;"' : '' ?>
                    onclick="filterByAgencyAndType('diff_51_75', <?= $project['agency_id'] ?>, 'agency')">
                    <?= ($project['diff_51_75'] > 0) ? $project['diff_51_75'] : '' ?>
                </td>

                <td class="text-center work-progress__step__5 text-white"
                    <?= ($project['diff_76_100'] > 0) ? 'style="cursor:pointer;"' : '' ?>
                    onclick="filterByAgencyAndType('diff_76_100', <?= $project['agency_id'] ?>, 'agency')">
                    <?= ($project['diff_76_100'] > 0) ? $project['diff_76_100'] : '' ?>
                </td>
            </tr>
        <?php endforeach; endif; ?>
    </tbody>
</table>