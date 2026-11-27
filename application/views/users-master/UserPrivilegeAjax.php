<?php if (isset($user) && !empty($user)) { ?>
    <input type="hidden" name="user_id" value="<?= $user->user_id; ?>">
    <ul class="list-item-data mb-3">
        <li>
            <span class="list-item-label">User</span>
            <span class="list-item-value"><?= $user->user_full_name; ?></span>
        </li>
        <li>
            <span class="list-item-label">Email</span>
            <span class="list-item-value"><?php echo $user->user_email; ?></span>
        </li>
        <li class="full-width">
            <span class="list-item-label">Agency</span>
            <span class="list-item-value"><?= $agency_name->agency_name; ?></span>
        </li>
    </ul>
<?php } ?>
<span id="error_user_privilage" class="text-danger"></span>

<div class="privilege-access-srollbar custom_scrollbar">
    <?php $this->load->view('users-master/_privilege_fields'); ?>
</div>
