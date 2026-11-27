<table class="table table-bordered">
    <thead>
         <tr>
          <th scope="col" style="width: 13%;"><?= $this->lang->line('s_no') ?></th>
          <th scope="col" style="width: 20%;">Entity Affected Type</th>
             
          <th scope="col" style="width: 20%;">Number of Affected</th>
          <th scope="col" style="width: 20%;">Number of Completed</th>

        </tr>
    </thead>
    <tbody>
        <?php if (!empty($la_details_list)) {
            $i = 1;
            foreach ($la_details_list as $noc) { ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= $noc->la_type_name ?></td>
                    <td><?= $noc->la_entity_affected_value ?></td>
                    <td><?= $noc->la_entity_affected_value_completed ?></td>
                  
                </tr>
        <?php }
        } else { ?>
            <tr><td colspan="7">No LA  data found.</td></tr>
        <?php } ?>
    </tbody>
</table>
