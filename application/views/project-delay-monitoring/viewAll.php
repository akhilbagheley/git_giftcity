<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Document Management System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- DataTables CSS -->
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/glightbox.min.css'); ?>" rel="stylesheet" />
  <?php $this->load->view('common/dashhead'); ?>
</head>
<style>
    .border-green {
    border-color: #28a745; /* green for Uploaded */
}

.border-red {
    border-color: #dc3545; /* red for Pending */
}
</style>
<body>
  <?php $this->load->view('common/dashheader'); ?>
  <main>
    <div class="page-header-view py-2 mb-0">
      <div class="container-fluid">
        <div class="page-top-title page-header m-0">
          <h2>Document Management System</h2>
        </div>
      </div>
    </div>

    <div class="main-body-content py-3">
      <div class="container-fluid">
        <div class="searchbar-area">
          <div class="row">
            <div class="col-lg-3 col-sm-4 col-12">
              <div class="form-group">
                <label for="department" class="form-label">Department</label>
                <select name="department" id="deptDropDown" class="form-control form-select" multiple="multiple">
                  <option value="hr">Human Resources</option>
                  <option value="it">Information Technology</option>
                  <option value="finance">Finance</option>
                  <option value="marketing">Marketing</option>
                  <option value="sales">Sales</option>
                  <option value="operations">Operations</option>
                  <option value="design">Design</option>
                  <option value="development">Development</option>
                  <option value="qa">Quality Assurance</option>
                  <option value="admin">Administration</option>
                </select>
              </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-3 col-sm-4 col-12">
              <div class="form-group">
                <label for="agency" class="form-label">Agency</label>
                <select name="agency" id="agencyDropDown" class="form-control" multiple="multiple">
                  <option value="alpha">Alpha Tech Solutions</option>
                  <option value="beta">Beta Innovations</option>
                  <option value="gamma">Gamma Digital</option>
                  <option value="delta">Delta Systems</option>
                  <option value="epsilon">Epsilon Infotech</option>
                  <option value="zeta">Zeta Consulting</option>
                  <option value="theta">Theta Labs</option>
                  <option value="sigma">Sigma Enterprises</option>
                  <option value="nova">Nova Solutions</option>
                  <option value="orion">Orion Technologies</option>
                </select>
              </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-3 col-sm-4 col-12">
              <div class="form-group">
                <label for="project" class="form-label">Project</label>
                <select name="project" id="projectDropDown" class="form-control" multiple="multiple">
                  <option value="proj-alpha">Alpha CRM Implementation</option>
                  <option value="proj-beta">Beta E-commerce Platform</option>
                  <option value="proj-gamma">Gamma Mobile App</option>
                  <option value="proj-delta">Delta Analytics Dashboard</option>
                  <option value="proj-epsilon">Epsilon Automation Tool</option>
                  <option value="proj-zeta">Zeta Cloud Migration</option>
                  <option value="proj-theta">Theta HR Portal</option>
                  <option value="proj-sigma">Sigma Finance Tracker</option>
                  <option value="proj-nova">Nova Client Portal</option>
                  <option value="proj-orion">Orion ERP System</option>
                </select>
              </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-3 col-sm-4 col-12">
              <div class="form-group  mt-lg-4 pt-lg-2 mt-0 pt-0">
                <div class="btn-toolbar">
                  <button type="button" class="btn btn-primary">Search</button>
                  <button type="button" class="btn btn-secondary">Reset</button>
                </div>
              </div>
            </div>
            <!-- ./col -->
          </div>
          <!-- ./row -->
        </div>

        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="document-file-card bg-light-sky">
              <div class="header-title-tab">
                <h2><i class="fa-solid fa-file-import"></i>Project Approval <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>

              </div>
              <div class="card-container">

                <!-- Dummy cards -->
                 <?php foreach($divisnalData as $divisnalValue){
                        $cardClass = ($divisnalValue->status == 'Uploaded') ? 'border-green' : 'border-red';

                    ?>
                <div class="custom-card <?= $cardClass; ?>">
                  <div class="card-top"><span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span></div>
                  <div class="card-bottom">
                    <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $divisnalValue->project_title; ?></span></div>
                    <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value">Alpha Corp</span></div>
                    <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value">Employee Onboarding</span></div>
                    <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value">22-10-2025 11:15:22 AM</span></div>
                  </div>
                </div> 
                <?php } ?>            

              </div>
            </div>
          </div>
          <!-- ./col -->
         
        </div>
        <!-- ./row -->
      </div>
    </div>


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
  <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>

  <script>
    $(document).ready(function() {
      var dropdowns = {
        '#deptDropDown': 'Select Department',
        '#agencyDropDown': 'Select Agency',
        '#projectDropDown': 'Select Project'
      };
      $.each(dropdowns, function(selector, placeholder) {
        $(selector).multiselect({
          includeSelectAllOption: true,
          enableFiltering: true,
          buttonWidth: "100%",
          nonSelectedText: placeholder,
          onChange: function() {
            /* loadAjaxData(); */
          },
          onSelectAll: function() {
            /* loadAjaxData(); */
          },
          onDeselectAll: function() {
            /* loadAjaxData(); */
          }
        });
      });

      // Initially show card-container
      $('.card-container').show();
      $('#documentsAccordianBtn i.fa-caret-down, #photosAccordianBtn i.fa-caret-down').hide();
      $('#documentsAccordianBtn, #photosAccordianBtn').click(function() {
        var container = $(this).closest('.document-file-card').find('.card-container');
        // Toggle slide
        container.slideToggle(300);
        // Toggle icons
        $(this).find('i.fa-caret-up, i.fa-caret-down').toggle();
      });

      var lightbox = GLightbox({
      selector: '.glightbox',
      touchNavigation: true,
      loop: true,
      zoomable: true,
      autoplayVideos: true,
      plyr: {
        config: {
          ratio: '16:9',
          fullscreen: { enabled: true },
        }
      }
    });
    });
  </script>




</body>

</html>