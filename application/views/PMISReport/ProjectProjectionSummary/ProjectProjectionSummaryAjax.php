<?php
$months      = [];
$projectData = [];

if (!empty($projectProgress)) {
    foreach ($projectProgress as $project) {
        $pid = $project['project_id'];

        if (!isset($projectData[$pid])) {
            $projectData[$pid] = [
                'info'  => [
                    'project_id'   => $pid,
                    'dist'   => $project['district'],
                    'dept'   => $project['department'],
                    'agency' => $project['agency'],
                    'name'   => $project['project_title'],
                    'plan_start_date'   => $project['plan_start_date'],
                    'Plan_end_date'   => $project['Plan_end_date'],
                    'days_difference'   => $project['days_difference'],
                ],
                'stats' => [],
            ];
        }

        foreach ($project['history'] as $entry) {
            $mKey = $entry['month'];
            $months[$mKey] = [
                'label' => date("M Y", strtotime($mKey . "-01")),
                'type'  => 'actual',
            ];
            $projectData[$pid]['stats'][$mKey] = [
                'act'  => $entry['actual'],
                'exp'  => $entry['target'],
                'type' => 'actual',
            ];
        }

        foreach ($project['predicted'] as $entry) {
            $mKey = $entry['month'];
            $months[$mKey] = [
                'label' => date("M Y", strtotime($mKey . "-01")),
                'type'  => 'predicted',
            ];
            $projectData[$pid]['stats'][$mKey] = [
                'act'  => $entry['actual'],
                'exp'  => $entry['target'],
                'type' => 'predicted',
            ];
        }
    }
    ksort($months);
}
?>

<script id="dynamicMonthData" type="application/json">
    <?= json_encode(array_values(array_column($months, 'label'))) ?>
</script>

<?php if (empty($projectData)): ?>
    <div class="alert alert-info mt-3">No project progress data found for the selected filters.</div>
<?php else: ?>

    <div class="table-responsive table-grid-view custom_scrollbar mobile-table-view">
        <table class="table table-bordered table-striped report-table departmentSectionTable">
            <thead>
                
                <tr>
                    <th rowspan="2" class="text-center align-middle">S.No</th>
                    <th rowspan="2" class="align-middle">District</th>
                    <th rowspan="2" class="align-middle">Department</th>
                    <th rowspan="2" class="align-middle">Agency</th>
                    <th rowspan="2" class="align-middle">Project Name</th>
                    <th rowspan="2" class="align-middle">Action</th>
                    <th rowspan="2" class="align-middle">Plan start Days</th>
                    <th rowspan="2" class="align-middle">Plan End days</th>
                    <th rowspan="2" class="align-middle">Days</th>

                    <?php foreach ($months as $mKey => $mData): ?>
                        <th colspan="2" class="text-center
                        <?= $mData['type'] === 'predicted' ? 'table-warning' : 'table-primary' ?>">

                            <?= $mData['label'] ?>

                            <?php if ($mData['type'] === 'predicted'): ?>
                                <!-- ✅ Only heading gets Predicted label — data cells stay blue/red -->
                                <br>
                                <small class="badge badge-warning text-dark">
                                    <i class="fa fa-line-chart"></i> Predicted
                                </small>
                            <?php endif; ?>
                        </th>
                    <?php endforeach; ?>
                </tr>

                <!-- Row 2: Actual / Expected sub-headers — same style for both actual and predicted months -->
                <tr>
                    <?php foreach ($months as $mKey => $mData): ?>
                        <th class="text-center text-primary">Actual (%)</th>
                        <th class="text-center text-danger">Expected (%)</th>
                    <?php endforeach; ?>
                </tr>
            </thead>

            <tbody>
                <?php $sno = 1; ?>
                <?php foreach ($projectData as $pid => $data): ?>
                    <tr>
                        <td class="text-center"><?= $sno++ ?></td>
                        <td><?= htmlspecialchars($data['info']['dist'])   ?></td>
                        <td><?= htmlspecialchars($data['info']['dept'])   ?></td>
                        <td><?= htmlspecialchars($data['info']['agency']) ?></td>
                        <td><?= htmlspecialchars($data['info']['name'])   ?></td>
                        <td> <div class="action-btn-ic">
                               

                                <a class="text-warning" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($data['info']['project_id'])) ?>"
                                    target="_blank">
                                    <i class="fas fa-eye"></i>View
                                </a>
                                
                                <a href="<?= base_url('Dashboard/downloadProjectPlanView/' . encrypt($data['info']['project_id'])); ?>" target="_blank" class="text-success">
                                    <i class="fas fa-download"></i><span class="btn-text">Project Plan</span>
                                </a>

                            </div>
                        </td>
                        <td><?= htmlspecialchars($data['info']['plan_start_date'] ?? '') ?></td>
                        <td><?= htmlspecialchars($data['info']['Plan_end_date'] ?? '') ?></td>
                        <td><?= htmlspecialchars($data['info']['days_difference'])   ?></td>

                        <?php foreach ($months as $mKey => $mData): ?>
                            <?php $val = $data['stats'][$mKey] ?? null; ?>

                            <?php if ($val): ?>
                                <!-- ✅ Always blue for actual, always red for expected — regardless of predicted/actual type -->
                                <td class="text-center text-primary font-weight-bold">
                                    <?= number_format($val['act'], 2) ?>%
                                </td>
                                <td class="text-center text-danger">
                                    <?= number_format($val['exp'], 2) ?>%
                                </td>
                            <?php else: ?>
                                <td class="text-center text-muted">-</td>
                                <td class="text-center text-muted">-</td>
                            <?php endif; ?>

                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>

            <!-- Legend -->
            <tfoot>
                <tr>
                    <td colspan="<?= 5 + (count($months) * 2) ?>" class="text-right">
                        <small>
                            <span class="text-primary font-weight-bold">■</span> Actual (%) &nbsp;|&nbsp;
                            <span class="text-danger font-weight-bold">■</span> Expected (%) &nbsp;|&nbsp;
                            <span class="badge badge-warning text-dark"><i class="fa fa-line-chart"></i> Predicted</span> Predicted months (mean of last 2 months)
                        </small>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

<?php endif; ?>