 <table class="table table-bordered" id="table1">
	<thead>
		<tr>
			<th>S No.</th>
			<th>Agency Name</th>
			<th>Officer's Name</th>
			<th>Designation</th>
			<th>Mail Id</th>
			<th>User Name</th>
			<th>Mobile no</th>
			<th>Last Login date & Time</th>
			<th>Days Since Last Login</th>
		</tr>
	</thead>
	<tbody>
        <?php 
        $sno = 1;
        foreach($user_list as $user): 
            if($user['login_time'] == '0000-00-00 00:00:00' || empty($user['login_time'])){
                $last_login = "Never Logged In";
                $days_since = "-";
            } else {
                $last_login = date("d-m-Y H:i:s", strtotime($user['login_time']));
                $days_since = floor((time() - strtotime($user['login_time'])) / (60*60*24));
            }
        ?>
        <tr>
            <td><?= $sno++; ?></td>
            <td><?= $user['agency_name']; ?></td>
            <td><?= $user['user_full_name']; ?></td>
            <td><?= $user['user_designation']; ?></td>
            <td><?= $user['user_email']; ?></td>
            <td><?= $user['user_name']; ?></td>
            <td><?= $user['user_mobile']; ?></td>
            <td><?= $last_login; ?></td>
            <td><?= $days_since; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
	
</table>