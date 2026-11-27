    <table id="dailyProjectReportOnePageTable" class="table table-bordered">
    <thead class="dark-header">
    <tr>
        <th style="width: 5%;">S.No</th>
        <th style="width: 10%;">Executing Agency Name</th>
        <th> No Progress (Contractor Onboarded) </th>
        <th> 1-10% </th>
        <th> 11-25% </th>
        <th> 26-50% </th>
        <th> 51-75% </th>
        <th> Above 75% </th>
        <th> 100% </th>
    </tr>
    </thead>
    <tbody id="ajaxDataTableRecord">
        <?php if(!empty($projectData) && count($projectData)> 0){
            foreach($projectData as $key=>$project){ ?>
            <tr>
                <td><?=$key+1?></td>
                <td><?=$project['department_name']?></td>
                <td><?=$project['no_progress']?></td>
                <td><?=$project['progress_1_10']?></td>
                <td><?=$project['progress_11_25']?></td>
                <td><?=$project['progress_26_50']?></td>
                <td><?=$project['progress_51_75']?></td>
                <td><?=$project['progress_above_75']?></td>
                <td><?=$project['progress_100']?></td>
            </tr>

          <?php  }

        }?>
    </tbody>
</table>
