<?php
$months = [];
$projectData = [];

if (!empty($projectProgress)) {
    foreach ($projectProgress as $row) {
        // Collect unique month keys (e.g., 2024-01) for the header
        $mKey = $row->progress_month;
        $months[$mKey] = date("M Y", strtotime($mKey . "-01"));

        // Group project info and stats
        $pid = $row->project_id;
        if (!isset($projectData[$pid])) {
            $projectData[$pid]['info'] = [
                'dist'   => $row->district,
                'dept'   => $row->department,
                'agency' => $row->agency,
                'name'   => $row->project_title
            ];
        }

        // Map the actual and target values to the specific month
        $projectData[$pid]['stats'][$mKey] = [
            'act' => $row->actual,
            'exp' => $row->target
        ];
    }
    // Sort months to ensure columns are in chronological order
    ksort($months);
}
?>
<script id="dynamicMonthData" type="application/json">
    <?php echo json_encode(array_values($months)); ?>
</script>

<div class="table-responsive table-grid-view custom_scrollbar mobile-table-view">
    <table class="table table-bordered table-striped report-table departmentSectionTable">
        <thead>
            <tr>
                <th rowspan="2">S.No</th>
                <!-- <th rowspan="2">District</th> -->
                <th rowspan="2">Department</th>
                <th rowspan="2">Agency</th>
                <th rowspan="2">Project Name</th>
                <?php foreach ($months as $mName): ?>
                    <th colspan="2" class="text-center"><?php echo $mName; ?></th>
                <?php endforeach; ?>
            </tr>
            <tr>
                <?php foreach ($months as $mName): ?>
                    <th>Actual (%)</th>
                    <th>Expected (%)</th>
                <?php endforeach; ?>
            </tr>
        </thead>

        <tbody>
            <?php $sno = 1;
            foreach ($projectData as $pid => $data): ?>
                <tr>
                    <td><?php echo $sno++; ?></td>
                    <!-- <td><?php echo $data['info']['dist']; ?></td> -->
                    <td><?php echo $data['info']['dept']; ?></td>
                    <td><?php echo $data['info']['agency']; ?></td>
                    <td><?php echo $data['info']['name']; ?></td>

                    <?php foreach ($months as $mKey => $mName): ?>
                        <?php $val = $data['stats'][$mKey] ?? null; ?>
                        <td class="text-primary"><?php echo $val ? $val['act'] . '%' : '-'; ?></td>
                        <td class="text-danger"><?php echo $val ? $val['exp'] . '%' : '-'; ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>