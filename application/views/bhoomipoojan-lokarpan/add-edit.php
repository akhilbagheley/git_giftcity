<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Projct Bhoomipoojan & Lokarpan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/public/css/newDash.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/public/css/dashboard-new.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/public/css/project.css'); ?>" />
  <!-- DataTables CSS -->
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
  <?php $this->load->view('common/dashhead'); ?>
</head>

<body>
  <?php $this->load->view('common/dashheader'); ?>
  <main>
    <div class="page-header-view py-2 mb-3">
      <div class="container-fluid">
        <div class="page-top-title page-header m-0">
          <h2>Add New Bhoomipoojan & Lokarpan </h2>
          <div class="btn-toolbar">
            <a href="<?= base_url('bhoomipoojanAndLokarpan'); ?>" class="btn btn-info btn-sm">
              <i class="fa fa-list-alt"></i>
              <span class="btn-text">Bhoomipoojan & Lokarpan List</span>
            </a>


          </div>
        </div>
      </div>
    </div>
    <div class="container-fluid">
      <div class="main-body-content mb-3">
            <?php if (!empty($this->session->flashdata('message'))) { ?>
              <div class="alert alert-primary alert-dismissable" role="alert">
                <?php echo $this->session->flashdata('message');
                unset($_SESSION['message']); ?>
              </div>
            <?php  } ?>


            <div class="add-form-layout">
              <form class="form-layout" action="<?= base_url('BhoomipoojanAndLokarpan/BhoomipoojanAndLokarpanAddEdit' . (!empty($record->id) ? '/' . encrypt($record->id) : '')) ?>"
                method="POST" enctype="multipart/form-data">

                <div class="row">
                  <!-- Select Project -->
                  <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                    <div class="form-group">
                      <label for="project_id">Select Project <span class="text-danger">*</span></label>
                      <select class="form-control" id="project_id" name="project_id" required>
                        <option value="">-- Select Project --</option>
                        <?php if (!empty($project_data)) {
                          foreach ($project_data as $proj) { ?>
                            <option value="<?= $proj->project_id ?>"
                              <?= (!empty($record->project_id) && $record->project_id == $proj->project_id) ? 'selected' : '' ?>>
                              <?= $proj->project_title ?>
                            </option>
                        <?php }
                        } ?>
                      </select>
                    </div>
                  </div>

                  <!-- Select Type -->
                  <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                    <div class="form-group">
                      <label for="event_type">Select Type <span class="text-danger">*</span></label>
                      <select class="form-control" id="event_type" name="event_type" required>
                        <option value="">-- Select Type --</option>
                        <option value="1" <?= (!empty($record->event_type) && $record->event_type == 1) ? 'selected' : '' ?>>Bhoomipoojan</option>
                        <option value="2" <?= (!empty($record->event_type) && $record->event_type == 2) ? 'selected' : '' ?>>Lokarpan</option>
                      </select>
                    </div>
                  </div>

                  <!-- Event Date -->
                  <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                    <div class="form-group">
                      <label for="event_date">Event Date <span class="text-danger">*</span></label>
                      <input type="date" class="form-control" id="event_date" name="event_date"
                        value="<?= !empty($record->event_date) ? date('Y-m-d', strtotime($record->event_date)) : '' ?>" required>
                    </div>
                  </div>

                  <!-- Upload Document -->
                  <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                    <div class="form-group">
                      <label for="document">Upload Document (PDF/DOC)</label>
                      <input type="file" class="form-control" id="document" name="document" accept=".pdf,.doc,.docx">
                      <?php if (!empty($record->document)) { ?>
                        <small class="d-block mt-1">
                          Current: <a href="<?= base_url('uploads/project_document/' . $record->document); ?>" target="_blank"><?= $record->document ?></a>
                        </small>
                      <?php } ?>
                    </div>
                  </div>

                  <!-- Remark -->
                  <div class="col-md-12 ">
                    <div class="form-group">
                      <label for="remark">Remark</label>
                      <textarea class="form-control" id="remark" name="remark" rows="3"><?= !empty($record->remark) ? $record->remark : '' ?></textarea>
                    </div>
                  </div>

                  <!-- Upload Multiple Photos -->
                  <div class="col-md-12  ">
                    <div class="form-group">
                      <label for="photos">Upload Photos</label>
                      <input type="file" class="form-control" id="photos" name="photos[]" multiple accept="image/*">
                      <?php if (!empty($photos)) { ?>
                        <div class="mt-2">
                          <?php foreach ($photos as $p) { ?>
                            <img src="<?= base_url('uploads/project_document/' . $p->photo) ?>" width="60" height="60" class="me-2 mb-2 rounded border">
                          <?php } ?>
                        </div>
                      <?php } ?>
                    </div>
                  </div>
                  <?php if (!empty($record->id)) { ?>
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                      <div class="form-group">
                        <label for="status">Status</label>
                        <select class="form-control" id="status_photo" name="status">
                          <option value="1" <?= (!empty($record->status) && $record->status == 1) ? 'selected' : '' ?>>Pending</option>
                          <option value="2" <?= (isset($record->status) && $record->status == 2) ? 'selected' : '' ?>>Completed</option>
                        </select>
                      </div>
                    </div>

                    <!-- Status Date -->
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                      <div class="form-group">
                        <label for="status_date">Status Date</label>
                        <input type="date" class="form-control" id="status_date" name="status_date"
                          value="<?= !empty($record->status_date) ? date('Y-m-d', strtotime($record->status_date)) : '' ?>">
                      </div>
                    </div>
                  <?php } ?>
                </div>
                  <div class=" btn-toolbar justify-content-end">
                    <button type="submit" class="btn btn-primary"><?= !empty($record->id) ? 'Update' : 'Save' ?></button>
                    <button type="reset" class="btn btn-secondary">Reset</button>
                  </div>
              </form>
            </div>
      </div>
    </div>
    <!-- MODAL: Add Allotment -->
  </main>


  <?php $this->load->view('common/dashfooter'); ?>
  <!-- JAVASCRIPT -->
  <?php $this->load->view('common/dashfoot'); ?>
  <!-- DataTables JS -->
  <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
  <!-- DataTables Buttons extension -->
  <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
  <script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
  <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
  <script>
    $(document).ready(function() {
    $('#project_id').multiselect({
        enableFiltering: true,
        enableCaseInsensitiveFiltering: true,
        filterPlaceholder: 'Search Project',
        buttonWidth: '100%'
    });
});
  </script>


</body>

</html>