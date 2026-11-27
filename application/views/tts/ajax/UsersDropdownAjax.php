                            <label for="taskname" class="col-form-label col-lg-6">Assign to User</label>
                            <div class="form-group">
                                  <select class="form-control" name="tts_task_assigned_to" id="tts_task_assigned_to"  <?php if(isset($edit_task) && !userPermission('update_tts_task')){ echo 'disabled'; } ?>>
                                    <option value="0" selected="">Select Assigned To</option>
                                     <?php
                                if (isset($users) && !empty($users))
                                {
                                    foreach ($users as $user)
                                        { ?>
                                            <option value="<?=$user->user_id; ?>" <?php if(isset($edit_task) && $edit_task->tts_task_assigned_to == $user->user_id || $user->user_id==445) echo 'selected'; ?>  ><?=$user->user_full_name.' - ('.$user->user_designation.')';?> </option>
                                            <?php
                                        } } ?>
                                </select>
                                <span id="error_tts_task_assigned_to" class="text-danger"></span>
                            </div>
