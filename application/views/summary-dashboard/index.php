<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Actionable Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- DataTables CSS -->
  <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
  <?php $this->load->view('common/dashhead'); ?>
  <style>
    .module h2 {
      text-align: center
    }

    .module .module {
      background: #fff;
      padding: 20px;
      margin-bottom: 25px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .module .module-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .module .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 12px;
      margin-top: 15px;
    }

    .module .card {
      background: #007bff;
      color: #fff;
      padding: 15px;
      border-radius: 6px;
    }

    .module .card span {
      display: block;
      font-size: 22px;
      font-weight: bold;
    }

    .module .chart {
      max-width: 500px;
      margin-top: 20px;
    }

    .module .btn {
      background: #28a745;
      color: #fff;
      padding: 8px 14px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
  </style>
</head>

<body>
  <?php $this->load->view('common/dashheader'); ?>
  <main class=" bg-body-light">
    <!-- <div class="page-header-view py-2 mb-3">
      <div class="container-fluid">
        <div class="page-top-title page-header m-0">
          <h2>Actionable Dashboard</h2>
          <div class="btn-toolbar">
              <button class="btn btn-primary mobile-btn" title="Open Sidepanel" id="mobileInActiveClass">
                  <i class="fa fa-bars"></i></span>
              </button>
              <button class="btn btn-primary menu-toggle desktop-btn" id="menuToggleBar">
                  <i class="fa fa-bars"></i><span class="btn-text">Open Sidepanel</span>
              </button>

              <button class="btn btn-primary" id="searchFilterBtn">
                  <i class="fa fa-filter"></i><span class="btn-text">Filter</span>
              </button>
              
          </div>
        </div>
      </div>
    </div> -->
    <div class="main-view-area zoom-section" >
      <div class="page-header-view py-2 mb-3">
          <div class="container-fluid">
              <div class="page-top-title page-header m-0">
                  <h2>Actionable Dashboard </h2>
                  <div class="btn-toolbar">
                      <button class="btn btn-primary mobile-btn" title="Open Sidepanel" id="mobileInActiveClass">
                          <i class="fa fa-bars"></i></span>
                      </button>
                      <button class="btn btn-primary menu-toggle desktop-btn" id="menuToggleBar">
                          <i class="fa fa-bars"></i><span class="btn-text">Open Sidepanel</span>
                      </button>

                      <button class="btn btn-primary" id="searchFilterBtn">
                          <i class="fa fa-filter"></i><span class="btn-text">Filter</span>
                      </button>
                      
                  </div>
              </div>
          </div>
      </div>
    <div class="review-serach-filter p-2 bg-light" id="searchFieldArea" style="display: none;">
      <div class="review-filter-container">
          <div class="review-field">
              <div class="multiple-selection-dropdown">
                  <select name="project_districts_id" id="project_districts_id" class="form-control project_districts_id">
                      <option value="0">Select District</option>
                      <?php
                      if (!empty($district_list)) {
                          foreach ($district_list as $district) { ?>
                              <option value="<?= $district->id; ?>"
                                  data-id="<?= encrypt($district->id) ?>">
                                  <?= $district->district_name; ?></option>
                      <?php }
                      } ?>

                  </select>
              </div>
          </div>
          <!-- ./field -->
          <div class="review-field">
              <div class="multiple-selection-dropdown">
                  <?php
                  $department_id = @$this->input->get('department_id'); ?>
                  <select class="form-control department_select" id="department_id"
                      name="department_id">
                      <?php if (!empty($departentList)) { ?>
                          <option value="0">Department/Agency</option>
                          <?php foreach ($departentList as $dptVal) { ?>
                              <option value="<?php echo $dptVal->agency_id; ?>"
                                  <?php if ($dptVal->agency_id == $department_id) {
                                      echo 'selected';
                                  } ?>>
                                  <?php echo $dptVal->agency_name; ?></option>
                      <?php }
                      } ?>
                  </select>
              </div>
          </div>

          <div class="review-field">
              <div class="multiple-selection-dropdown">
                  <select name="mantri_approval" id="mantri_approval" class="form-control">
                      <option value="">--Select Mantri Parishad Approved--</option>
                      <option value="1">Yes</option>
                      <option value="2">Pending</option>
                      <option value="3">Not Required</option>
                  </select>
              </div>
          </div>

          <div class="review-field">
              <div class="multiple-selection-dropdown">
                  <select name="committee_approval" id="committee_approval" class="form-control">
                      <option value="">--Select CS Committee Approved--</option>
                      <option value="1">Yes</option>
                      <option value="2">Pending</option>
                      <option value="3">Not Required</option>
                  </select>
              </div>
          </div>

          <div class="review-field">
              <div class="multiple-selection-dropdown">
                  <select name="divisional_approval" id="divisional_approval" class="form-control">
                      <option value="">--Select Divisional Committee Approval--</option>
                      <option value="1">Yes</option>
                      <option value="2">Pending</option>
                      <option value="3">Not Required</option>
                  </select>
              </div>
          </div>

          <div class="review-field">
              <div class="multiple-selection-dropdown">
                  <select class="form-control" name="project_id[]" id="project_id" multiple>
                      <option value="">--Select Project--</option>
                      <?php
                      if (!empty($project_list)) {
                          foreach ($project_list as $proVal) {
                              if ($proVal->project_status != 1) {
                                  continue;
                              } ?>
                              <option value="<?= $proVal->project_id; ?>" data-id="<?= encrypt($proVal->project_id) ?>"><?= $proVal->project_title; ?></option>
                      <?php }
                      } ?>
                  </select>
              </div>
          </div>



          <div class="col-lg-12  cm-dashboard-layout ">
              <div class="cm_data_filter">
                  <div class="switches-container switcher_btn_filter">
                      <input type="radio" id="switch1" value="223" name="switchGroup1" />
                      <input type="radio" id="switch2" value="" name="switchGroup1" checked />
                      <input type="radio" id="switch3" value="0" name="switchGroup1" />
                      <label for="switch1">Simhasth Fund</label>
                      <label for="switch2">All</label>
                      <label for="switch3">Other Fund</label>
                      <div class="switch-wrapper">
                          <div class="switch">
                              <div>Simhasth Fund</div>
                              <div>All</div>
                              <div>Other Fund</div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-12 col-sm-4 col-12 ">
              <div class="form-group">
                  <!-- <label for="sfc_efc_psc_type">SFC/EFC/PSC Type</label> -->
                  <select name="sfc_efc_psc_type" id="sfc_efc_psc_type" class="form-control lastUpdatedFilters">
                      <option value="">--SFC/EFC/PSC Type--</option>
                      <option value="SFC">SFC</option>
                      <option value="PSC">PSC</option>
                      <option value="EFC">EFC</option>>
                  </select>
              </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-12 col-sm-4 col-12 ">
              <div class="form-group">
                  <!-- <label for="sfc_efc_psc_approvals">SFC/EFC/PSC Status</label> -->
                  <select name="sfc_efc_psc_approvals" id="sfc_efc_psc_approvals" class="form-control lastUpdatedFilters">
                      <option value="">--SFC/EFC/PSC Status--</option>
                      <option value="1">Completed</option>
                      <option value="2">Pending</option>
                      <option value="3">Not Required</option>
                  </select>
              </div>
          </div>
          <!-- ./col -->


          <!-- ./field -->
          <div class="review-field btn-toolbar">
              <button type="button" id="btnSearch" class="btn btn-primary">Search</button>
              <button type="button" id="btnReset" class="btn btn-secondary">Reset</button>
          </div>
      </div>
      <a href="javascript:void(0);" class="close__btn" title="Close" id="closeFilter"><i class="fa fa-times"></i></a>
  </div>
    <div class="summary-dashboard-page">
      <div class="container-fluid">
        <div id="ajaxloadData"></div>
      </div>
    </div> 
  </main>


  <div class="modal simastha-modal fade" id="customModal" tabindex="-1" aria-modal="true">
    <div class="modal-dialog">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Modal Title</h5>
          <button type="button" class="close" data-dismiss="modal">×</button>
        </div>

        <div class="modal-body" id="modalBody">
          Loading...
        </div>

      </div>

    </div>
  </div>
  <div class="modal simastha-modal fade" id="customModal2" tabindex="-1" aria-modal="true">
    <div class="modal-dialog">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle2">Modal Title</h5>
          <button type="button" class="close" data-dismiss="modal">×</button>
        </div>

        <div class="modal-body" id="modalBody2">
          Loading...
        </div>

      </div>

    </div>
  </div>

   <div class="modal simastha-modal fade" id="viewAllModal" tabindex="-1" role="dialog" aria-labelledby="viewAllModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="viewAllModalLabel">All Documents</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body modal-grid-view">
          <!-- Data will be loaded here -->
          <div id="modalDataContainer" class="text-center">
            <i class="fa fa-spinner fa-spin"></i> Loading...
          </div>
        </div>
      </div>
    </div>
  </div>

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
  <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>
  <script>
     $(document).on('click', '#reviewRemarkBtn', function() {
            $('#chatPanel').addClass('active');
            $('#chatOverlay').addClass('active');
        });

        // CLOSE PANEL
        $(document).on('click', '#closeChatPanel', function() {
            $('#chatPanel').removeClass('active');
            $('#chatOverlay').removeClass('active');
        });

        // CLICK OUTSIDE TO CLOSE (optional)
        $(document).on('click', '#chatOverlay', function() {
            $('#chatPanel').removeClass('active');
            $('#chatOverlay').removeClass('active');
        });


        $(document).on('click', '#mobileInActiveClass, #close-panel-btn', function() {
            $('#reviewSideBar').toggleClass('active');
        });




        var lightbox = GLightbox({
            selector: '.glightbox'
        });

        $(document).ready(function() {


            // Show the search filter section
            $('#searchFilterBtn').click(function() {
                $('#searchFieldArea').slideDown(300);
                $(this).prop('disabled', true); // disable button while open (optional)
            });

            // Close the search filter section
            $('#searchFieldArea').on('click', '#closeFilter', function() {
                $('#searchFieldArea').slideUp(300);
                $('#searchFilterBtn').prop('disabled', false);
            });
            //  Project Monitoring List
            $('#projectMonitoringListZoomBtn').on('click', function() {
                $('#projectMonitoringListZoomSection').toggleClass('fullscreen');
                $('#projectMonitoringListZoomIcon').toggleClass('fa-expand fa-compress');
            });


            // $(document).on('change', '#department_id, #project_districts_id', function() {
            //     pageloadAjaxData();
            // });

            $(document).on('click', '#btnSearch', function() {
                pageloadAjaxData();
            });

            $(document).on('click', '#btnReset', function() {
                // Reset Department (single select)
                $('#department_id').val('0');
                $('#department_id').multiselect('refresh'); // refresh UI

                // Reset District (multi select)
                $('#project_districts_id').val('0');
                $('#project_districts_id').multiselect('refresh');

                pageloadAjaxData();
            });

            $("#btnReset").click(function() {
                location.reload();
            });

            pageloadAjaxData(); // reload default data

            // Normal dropdowns
            $('#project_districts_id, #department_id').multiselect({
                includeSelectAllOption: true,
                enableFiltering: true,
                buttonWidth: "100%",
            });

            // Project dropdown (custom buttonText)
            $('#project_id').multiselect({
                includeSelectAllOption: true,
                enableFiltering: true,
                buttonWidth: "100%",
                nonSelectedText: 'Select Project',
                numberDisplayed: 0,

                buttonText: function(options, select) {
                    if (options.length === 0) {
                        return 'Select Project';
                    }
                    if (options.length === 1) {
                        return '1 Project Selected';
                    }
                    return options.length + ' Projects Selected';
                },

                buttonTitle: function(options, select) {
                    var labels = [];
                    options.each(function() {
                        labels.push($(this).text());
                    });
                    return labels.join(', ');
                }
            });

            $("#menuToggleBar").click(function() {
                // Toggle sidebar visibility
                $("#reviewSideBar").toggleClass("active");

                // Get references to icon and text
                var icon = $(this).find("i");
                var text = $(this).find(".btn-text");

                // Toggle icon and text
                if ($("#reviewSideBar").hasClass("active")) {
                    icon.removeClass("fa-bars").addClass("fa-times");
                    text.text("Close Sidebar");
                } else {
                    icon.removeClass("fa-times").addClass("fa-bars");
                    text.text("Open Sidebar");
                }
            });
        });


        function pageloadAjaxData() {
            var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
            loader(1);
            $.ajax({
                url: '<?= base_url("Summarydashboard/SummarydashboardAjax") ?>',
                type: 'POST',
                data: {
                    mantri_approval: $('#mantri_approval').val(),
                    committee_approval: $('#committee_approval').val(),
                    divisional_approval: $('#divisional_approval').val(),
                    project_id: $('#project_id').val(),
                    department_id: $('#department_id').val(),
                    project_districts_id: $('#project_districts_id').val(),
                    sfc_efc_psc_type: $('#sfc_efc_psc_type').val(),
                    sfc_efc_psc_approvals: $('#sfc_efc_psc_approvals').val(),
                    switchValue: switchValue
                },
                success: function(response) {
                    // Replace the HTML content
                    $('#ajaxloadData ').html(response);
                    setTimeout(function() {
                        calculateLegendCounts();
                    }, 500);

                    loader(0);
                },
            });
        }





    function initializeDataTable(modalSelector) {
      var table = $(modalSelector).find('.dataTbl');

      if (table.length === 0) return; // no table to initialize

      if ($.fn.DataTable.isDataTable(table)) {
        table.DataTable().clear().destroy();
      }

      table.DataTable({
        pageLength: 25,
        scrollX: true,
        scrollY: '50vh',
        scrollCollapse: true,
        fixedColumns: {
          leftColumns: 5
        },
        dom: 'Blfrtip',
        buttons: ['excelHtml5'],

      });
    }
    $(document).on("click", ".openModalPopup", function() {

      var title = $(this).data("title");
      var showType = $(this).data("showtype");
      var switchValue = $('input[name="switchGroup1"]:checked').val();

      

      // Set title in modal
      $("#modalTitle").text(title);
      // Show modal
      $("#customModal").modal('show');
      $("#modalBody").html(`
        <div class="text-center p-4">
            <i class="fa fa-spinner fa-spin"></i> Loading...
        </div>
    `);
      // Optional: AJAX Call if needed based on showType
      $.ajax({
        url: "<?= base_url('Summarydashboard/getDataForModalBox') ?>",
        type: "POST",
        data: {
          type: showType,
           mantri_approval: $('#mantri_approval').val(),
            committee_approval: $('#committee_approval').val(),
            divisional_approval: $('#divisional_approval').val(),
            department_id: $('#department_id').val(),
            project_districts_id: $('#project_districts_id').val(),
            project_id: $('#project_id').val(),
            district_id: $('#district_id').val(),
            switchValue: switchValue
        },
        success: function(response) {
          $("#modalBody").html(response);
          initializeDataTable('#customModal');
          $('#customModal').on('shown.bs.modal', function() {
            var table = $(this).find('.dataTbl').DataTable();
            table.columns.adjust().draw();
          });
        }
      });

    });
    $('#customModal').on('hidden.bs.modal', function () {

    if ($.fn.DataTable.isDataTable('.dataTbl')) {
        $('.dataTbl').DataTable().destroy();
    }

    $('#modalBody').html('');

});

    $(document).on('click', '.openModalPopup2', function() {
      var project_id = $(this).data("project_id");
      var title = $(this).data("project_title");
      var type = $(this).data("type");
      // $("#modalTitle2").text(title);
      $("#customModal2").modal('show');
      // console.log(project_id);
      // console.log(title);
      // console.log(type);
      $.ajax({
        url: "<?= base_url('Summarydashboard/OnclickAjax') ?>",
        type: "POST",
        data: {
          type: type,
          project_id: project_id
        },
        success: function(response) {
          $("#modalBody2").html('<h4>' + title + '</h4><hr>').append(response);
          // $("#modalBody2").html(response);
          initializeDataTable('#customModal2');
          $('#customModal2').on('shown.bs.modal', function() {
            var table = $(this).find('.dataTbl').DataTable();
            table.columns.adjust().draw();
          });
        }
      });

    })




    $(document).on('click', '.fullscreen-btn', function() {
      var $btn = $(this);
      var targetSelector = $btn.data('fullscreen-target');
      var target = document.querySelector(targetSelector);

      if (!target) return;

      if (!document.fullscreenElement) {
        target.requestFullscreen();

        $(target).addClass('is-fullscreen');

        $btn.find('i')
          .removeClass('fa-expand-arrows-alt')
          .addClass('fa-compress-arrows-alt');

        $btn.find('.btn-text').text('Exit Full Screen');
      } else {
        document.exitFullscreen();
      }
    });

    $(document).on('fullscreenchange', function() {
      if (!document.fullscreenElement) {

        // ✅ REMOVE CLASS ON EXIT
        $('.is-fullscreen').removeClass('is-fullscreen');

        $('.fullscreen-btn').each(function() {
          $(this).find('i')
            .removeClass('fa-compress-arrows-alt')
            .addClass('fa-expand-arrows-alt');

          $(this).find('.btn-text').text('Full Screen');
        });

        $(window).trigger('resize');
      }
    });
    $(window).on('resize fullscreenchange', function() {
      table.columns.adjust();
    });
  </script>




  <!-- <script>
    $(document).ready(function() {
      // Call on page load or button click, depending on your need
      Summarydashboardlist();

      function Summarydashboardlist() {
        $('#page-loader').fadeIn(); // Show loader

        $.ajax({
          url: "<?= base_url('Summarydashboard/SummarydashboardAjax') ?>",
          type: "POST",
          data: {
            department_id: '', // Replace with actual filter input values
            project_id: '',
            is_critical: '',
            project_category_id: '',
            start_date: '',
            end_date: ''
          },
          success: function(response) {
            $('#ajaxloadData').html(response);
            $('#page-loader').fadeOut('slow');
          },
          error: function() {
            $('#ajaxDataTableRecord').html("<div class='alert alert-danger'>Unable to load data.</div>");
            $('#page-loader').fadeOut('slow');
          }

        });
      }
    });
  </script> -->

  <script>
    $('#photosCollapse').on('shown.bs.collapse', function() {
      $('.collapse-icon-photos')
        .removeClass('fa-chevron-down')
        .addClass('fa-chevron-up');
    });

    $('#photosCollapse').on('hidden.bs.collapse', function() {
      $('.collapse-icon-photos')
        .removeClass('fa-chevron-up')
        .addClass('fa-chevron-down');
    });
    $('#inspectionCollapse').on('shown.bs.collapse', function() {
      $('.collapse-icon-inspection')
        .removeClass('fa-chevron-down')
        .addClass('fa-chevron-up');
    });

    $('#inspectionCollapse').on('hidden.bs.collapse', function() {
      $('.collapse-icon-inspection')
        .removeClass('fa-chevron-up')
        .addClass('fa-chevron-down');
    });
    $(document).on('click', '.viewPhotosBtn', function() {
      // console.log('📍 View Photos clicked');
      var projectId = $(this).data('projectid');

      $('#modalTitle2').find('.modal-title').text('Project photo');
      $('#modalBody2 ').html('<p>Loading list of Project .....</p>');
      $('#customModal2').modal('show');

      $.ajax({
        url: '<?= base_url("ProjectListingAjax/ajaxGetProjectPhotos"); ?>',
        type: 'POST',
        data: {
          project_id: projectId
        },
        success: function(response) {
          // console.log('✅ Photos loaded');
          $('#modalBody2 ').html(response);
        },
        error: function(xhr, status, error) {
          console.error('❌ Photo load error:', error);
          $('#modalBody2 .modal-body').html('<p>Error: ' + error + '</p>');
        }
      });
    });



      $(document).on('click', '.viewAllBtn', function() {
      var documentType = $(this).data('documenttype');
      var modalBody = $('#modalDataContainer');
      modalBody.html('<div class="text-center p-4"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');
      $.ajax({
        url: '<?= base_url("Summarydashboard/ajaxLoadDocumentviewall") ?>',
        type: 'POST',
        data: {
          document_type: documentType
        },
        dataType: 'html',
        success: function(response) {
          modalBody.html(response);
          setTimeout(() => {
            const lightbox = GLightbox({
              selector: '#modalDataContainer .glightbox'
            });
          }, 200); // small delay ensures content is rendered
        },
        error: function() {
          modalBody.html('<div class="text-danger p-3">Error loading data.</div>');
        }
      });
    });
  </script>

</body>

</html>