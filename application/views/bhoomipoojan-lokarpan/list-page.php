<table id="tableFirst" class="table table-bordered table-striped table-hover">
  <thead class="table-dark">
    <tr>
      <th>Sr.no.</th>
      <th>Project</th>
      <th>Type</th>
      <th>Event Date</th>
      <th>Document</th>
      <th>Photos</th>
      <th>Remark</th>
      <th>Status</th>
      <th>Status Date</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($listData)) {
      $i = 1;
      foreach ($listData as $row) { ?>
        <tr>
          <td data-title="Sr.no."><?= $i++; ?></td>
          <td data-title="Project"><?= $row->project_title; ?></td>
          <td data-title="Type"><?= ($row->event_type == 1) ? 'Bhoomipoojan' : 'Lokarpan'; ?></td>
          <td data-title="Event Date"><?= date('d-m-Y', strtotime($row->event_date)); ?></td>
          <td data-title="Document">
            <?php if (!empty($row->document)) { ?>
              <a href="<?= base_url('uploads/project_document/' . $row->document); ?>" target="_blank">Download</a>
            <?php } else {
              echo "<span class='text-muted'>-</span>";
            } ?>
          </td>
          <td data-title="Photos">
            <a href="javascript:;" class="btn btn-sm btn-info viewPhotosBtn" data-id="<?= $row->id; ?>" data-toggle="modal" data-target="#photosModal">
              View Photos
            </a>
          </td>
          <td data-title="Remark"><?= $row->remark; ?></td>
          <td data-title="Status">
            <?php if ($row->status == 2) { ?>
              <span class="badge bg-success">Completed</span>
            <?php } else { ?>
              <span class="badge bg-pending">Pending</span>
            <?php } ?>
          </td>
          <td data-title="Status Date"><?= (!empty($row->status_date)) ? date('d-m-Y', strtotime($row->status_date)) : '-'; ?></td>
          <td data-title="Action">
            <div class="action-btn-ic btn-toolbar">
           <?php if (userPermission('edit_bhumipoojan')) { ?>
              <a href="<?= base_url('BhoomipoojanAndLokarpan/BhoomipoojanAndLokarpanAddEdit/' . encrypt($row->id)); ?>" class="text-success"> <i class="fas fa-edit"></i></a>
            <?php } ?>
            <?php if (userPermission('delete_bhumipoojan')) { ?>
              <a href="javascript:void(0);"
                class="text-red delete-bhomipoojan"
                data-id="<?= $row->id; ?>">
                <i class="fas fa-trash text-red"></i>
              </a>
            <?php } ?>
            </div>
           
          </td>
        </tr>
    <?php }
    } ?>
  </tbody>
</table>