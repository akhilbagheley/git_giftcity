
<table class="table table-striped table-borderd" style="border-top: 1px solid #ffffff !important;">
    <thead class="bg-light">
        <tr>
             <th>S.No</th>

            <th>Agenda Points</th>
        </tr>
    </thead> 
    <tbody class="addmeting" style="border-top: 1px solid #ffffff !important;">

        <?php if (!empty($existing_agenda)) { ?>
            <?php
            $i = 1;
            foreach ($existing_agenda as $value) {
                ?>
        
               <tr class="meetigTr">
                    <td style="    vertical-align: middle;">
                        <span><?= $i; ?></span>
                    </td>
                    <td> 
                        <ul class="list-inline actions_btn meeting_schedule_action1 mb-0"> 
                            <li>
                                <div class="form-group mb-0">
                                    <input type="hidden" value="<?= $id ? $id : ''; ?>"  name="scedule_upcoming_id" >
                           
                                    <textarea type="text" class="form-control meeting_textarea" placeholder="Agenda" name="agendaData[]" id="usr" value="<?= $value->agenda; ?>"><?= $value->agenda; ?></textarea>
                                </div>
                            </li>
                            <li style="border-radius: 4px;margin-right: 5px;cursor: pointer;">
                                
                           <?php if($i =='1'){?>
                                <i onclick="addmeeting()" class="fa fa-plus-circle" aria-hidden="true" title="Add Agenda" style="color:green;margin-top:16px;font-size: 20px!important;"></i>
                           <?php }else{?>
                                <i  data-agendaid="<?= $value->agenda_id; ?>" class="fa fa-trash deleteAgenda" title="Delete Agenda"  onclick="deleteAgenda(<?= $value->agenda_id; ?>, $(this),<?= $value->meeting_schedule_id; ?>)" aria-hidden="true" style="color: red;margin-top: 16px;font-size: 20px !important;padding-left: 10px; cursor:pointer"></i>
                           <?php } ?>
                            </li>
                        </ul>
                    </td>
                </tr>
                <?php $i++;
            }
            ?> 
            <?php }else{
        ?>
                <tr class="firstTr" id="div_1">
            <td style="vertical-align: middle;border-bottom: 1px solid white !important;">
                <span>1</span>
            </td>

            <td style="background: white !important;border-top: 1px solid #ffffff !important;border-bottom: 1px solid white !important;"> 
                <ul class="list-inline actions_btn meeting_schedule_action1 mb-0"> 
                    <li>
                        <div class="form-group mb-0">
                            <input type="hidden" value="<?= $id ? $id : ''; ?>"  name="scedule_upcoming_id" >
                            <textarea type="text" class="form-control meeting_textarea" row="4" cols="50" name="agendaData[]" placeholder="Description" id="usr" ></textarea>
                        </div>
                    </li>
                    <li style="border-radius: 4px;margin-right: 5px;cursor: pointer;"><i onclick="addmeeting()" title="Add Agenda" class="fa fa-plus-circle" aria-hidden="true" style="color:green;margin-top:16px;font-size: 15px!important;"></i></li>
                </ul>
            </td>
        </tr>
            <?php } ?>
    </tbody>
</table>


<script type="text/javascript">
     $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();   
        });
</script>