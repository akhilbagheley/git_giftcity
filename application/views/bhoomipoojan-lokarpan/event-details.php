<table id="popupTable" class="table table-bordered table-striped table-hover">
  <thead class="table-dark">
    <tr>
      <th>#</th>
      <th>Project Name</th>
      <th>Event Date</th>
      <th>Status</th>
      <th>Date</th>
      <th>Remark</th>
      <th>Document</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($records)) { 
        $count = 1; // for serial number
        foreach ($records as $row) { 
    ?>
    <tr>
        <td><?= $count++; ?></td>
        <td><?= htmlspecialchars($row->project_title, ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?= !empty($row->event_date) ? date('d-m-Y', strtotime($row->event_date)) : '-'; ?></td>
        <td><?= ($row->status == 1 ? 'Pending' : 'Completed'); ?></td>
         <td><?= (!empty($row->status_date)) ? date('d-m-Y', strtotime($row->status_date)) : '-'; ?></td>
        <td><?= !empty($row->remark) ? htmlspecialchars($row->remark, ENT_QUOTES, 'UTF-8') : '-'; ?></td>
        <td>
            <?php 
                if (!empty($row->document)) {
                    echo '<a href="'.base_url('uploads/project_document/'.$row->document).'" target="_blank">View</a>';
                } else {
                    echo '-';
                }
            ?>
        </td>
    </tr>
    <?php } }  ?>
  </tbody>
</table>
