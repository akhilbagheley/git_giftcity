<?php if (isset($users) && !empty($users)) {
    $i = 1;
    foreach ($users as $user) { ?>
        <tr class="user-dynamic-<?=$user->user_id;?>">
            <td class=""><?=$i?> </td>
            <td class=""><?=$user->user_full_name?></td>
            <td class=""><?= $user->user_designation ?></td>
            <td class=""><?=$user->user_name?></td>
            <td class=""><?=$user->user_email?></td>
            <td class=""><?=$user->user_mobile?></td>
            <td class=""><?=$user->agency_id?></td>
            <td class=""><?=$user->createdby?></td>
            
            <td class=""><?= ($user->user_status == 1)?'Active':'Inactive'?></td>
            <!-- <td class=""><?=date('d-m-Y H:i:s', strtotime($user->created_on))?></td> -->
            <td class="text-left">
                <ul class="list-inline">
                     <?php if($user->created_by==$this->session->userdata('cv_user_id')){ ?>
                     <li class="list-inline-item text-primary"><a class="user_privilege_mdl" href="#" data-toggle="modal" data-target="#user-privilege" title="Assign Privilege" user_id="<?=$user->user_id?>"><i class="fa fa-cogs color_blue"></i> </a></li>
                 <?php } ?>
                    <li class="list-inline-item"><a href="<?=base_url('master/insertAndUpdateUserData/'.encrypt($user->user_id))?>"><i class="fa fa-edit color_green"></i> </a></li>
                    <li class="list-inline-item"><a href="javascript:void(0)" class="deleteUser" onclick="deleteUser(<?=$user->user_id;?>)"><i class="fa fa-trash color_red"></i> </a></li>
                </ul>
            </td>
        </tr>
        <?php $i++;
    } } ?>