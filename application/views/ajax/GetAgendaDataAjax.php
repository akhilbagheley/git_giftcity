
    <table class="table table-striped" >
        <thead class="bg-light">
            <tr>
                <th style="width: 30px">S.No.</th>
                <th class="text-left">Agenda Points</th>
            </tr>
        </thead>
        <tbody class="addmeting">
           
            <?php if (!empty($existing_agenda)) { ?>
            <?php
            $i = 1;
            foreach ($existing_agenda as $value) {
                ?>
            
            <tr class="meetigTrlist">
                <td class="text-center"><?= $i; ?> </td>
                    <td> 
                        <ul class="list-inline actions_btn meeting_schedule_action1"> 
                            <li>
                                <div class="form-group">
                                 <?= $value->agenda; ?> 
                                </div>
                            </li>
                          </ul>
                    </td>
                </tr>
        <?php $i++;
                    } 
                 }else{
echo '<tr class="text-center"><td colspan="2">No records found</td></tr>';
}
          ?>
           
        </tbody>
    </table>


