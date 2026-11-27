<table id="tableFirst" class="table table-striped table-bordered task_table_list">
  <thead>
    <tr>
      <th class="text-center"><?= $this->lang->line('s_no') ?></th>
      <th class="text-left">Release Order Id</th>
      <th class="text-left">PDF</th>
      <th class="text-center">Status</th>
      <th class="text-center">Released On</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $s_no = 1;
    if (!empty($listData)) {
      foreach ($listData as $row) {
        $pdfFile = base_url() . $row->pdf_file_path;
    ?>
        <tr>
          <td data-title="<?= $this->lang->line('s_no') ?>" class="text-center"><?= $s_no++; ?></td>
          <td data-title="Release Order Id"><?= htmlspecialchars($row->transaction_id); ?></td>
          <td data-title="PDF" class="text-left">
            <?php if (!empty($row->pdf_file_path)) { ?>
              <a href="<?= $pdfFile; ?>" target="_blank">Download PDF</a>
            <?php } else { ?>
              <span class="text-danger">Not Available</span>
            <?php } ?>
          </td>
          <td data-title="Status" class="text-center">
            <?php if ($row->status == 1) { ?>
              <span class="badge badge-success">Released</span>
            <?php } else { ?>
              <span class="badge badge-warning">Pending</span>
            <?php } ?>
          </td>
          <td data-title="Released On" class="text-center">
            <?php if ($row->status == 1 && !empty($row->released_on)) {
              echo date('d-m-Y H:i', strtotime($row->released_on));
            } else { ?>
                <a href="javascript:void(0);" 
                  class="release-now-link text-primary" 
                  data-transaction-id="<?= $row->transaction_id; ?>">
                  Release Now
                </a>
              
          <?php  } ?>
          </td>
        </tr>
    <?php
      }
    }
    ?>
  </tbody>
</table>
