    <table id="dailyProjectReportOnePageTable" class="table table-bordered">
    <thead class="dark-header">
    <tr>
        <th>S.No</th>
        <th>Executing Agency Name</th>
        <th class="text-center"> No Progress (Contractor Onboarded) </th>
        <th class="text-center"> 1-10% </th>
        <th class="text-center"> 11-25% </th>
        <th class="text-center"> 26-50% </th>
        <th class="text-center"> 51-75% </th>
        <th class="text-center"> Above 75% </th>
        <th class="text-center"> 100% </th>
    </tr>
    </thead>
    <tbody id="ajaxDataTableRecord">
        <?php if(!empty($projectData) && count($projectData)> 0){
            foreach($projectData as $key=>$project){
                ?>
            <tr>
                <td><?=$key+1?></td>
                <td><?=$project['department_name']?></td>
                <td class="text-center work-not-started" <?=($project['no_progress']> 0)?'style="cursor: pointer;"':''?> onclick="physicalProgressPopup('not_started','<?=$project['agency_id']?>')" ><?=($project['no_progress']> 0)?$project['no_progress']:''?></td>

                <td class="text-center work-progress__step__1" <?=($project['progress_1_10']> 0)?'style="cursor: pointer;"':''?> onclick="physicalProgressPopup('started_1_10','<?=$project['agency_id']?>')"><?=($project['progress_1_10']> 0)?$project['progress_1_10']:''?></td>

                <td class="text-center work-progress__step__2" <?=($project['progress_11_25']> 0)?'style="cursor: pointer;"':''?> onclick="physicalProgressPopup('started_11_25','<?=$project['agency_id']?>')"><?=($project['progress_11_25']> 0)?$project['progress_11_25']:''?></td>

                <td class="text-center work-progress__step__3" <?=($project['progress_26_50']> 0)?'style="cursor: pointer;"':''?> onclick="physicalProgressPopup('started_26_50','<?=$project['agency_id']?>')"><?=($project['progress_26_50']>0)?$project['progress_26_50']:''?></td>

                <td class="text-center work-progress__step__4 text-white" <?=($project['progress_51_75']> 0)?'style="cursor: pointer;"':''?> onclick="physicalProgressPopup('started_51_75','<?=$project['agency_id']?>')"><?=($project['progress_51_75'] > 0)?$project['progress_51_75']:''?></td>

                <td class="text-center work-progress__step__5 text-white" <?=($project['progress_above_75']> 0)?'style="cursor: pointer;"':''?> onclick="physicalProgressPopup('started_76_99','<?=$project['agency_id']?>')"><?=($project['progress_above_75'] > 0)?$project['progress_above_75']:''?></td>

                <td class="text-center work-progress__step__completed text-white" <?=($project['progress_100']> 0)?'style="cursor: pointer;"':''?> onclick="physicalProgressPopup('completed','<?=$project['agency_id']?>')"><?=($project['progress_100'] > 0)?$project['progress_100']:''?></td>
            </tr> 
          <?php  } 
        }?>
    </tbody>
</table>
