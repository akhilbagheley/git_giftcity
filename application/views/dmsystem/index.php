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
  <link href="<?= base_url('new_assets/css/slick.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/slick-theme.css'); ?>" rel="stylesheet" />
  <?php $this->load->view('common/dashhead'); ?>
   <style>
   

    .doc-card-v .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
      gap: 16px;
    }

    @media (min-width: 1100px) {
      .doc-card-v .cards {
        grid-template-columns: repeat(5, 1fr);
      }
    }

    .doc-card-v .card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
      padding: 20px;
      text-align: center;
      transition: all 0.2s ease;
    }

    .doc-card-v .card:hover {
      transform: translateY(-3px);
    }

    .doc-card-v .icon {
      width: 50px;
      height: 50px;
      margin: 0 auto 10px;
      background: #e9eef5;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #2b6cb0;
    }

    .doc-card-v .title {
      font-size: 15px;
      font-weight: bold;
      margin-bottom: 6px;
    }

    .doc-card-v .count {
      font-size: 16px;
      font-weight: bold;
      color: #2b6cb0;
    }
   </style>
</head>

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
            <div class="col-lg-4 col-sm-4 col-12">
              <div class="form-group">
                <label for="department" class="form-label">Department</label>
                <select class="form-control" id="department_id" name="department_id">
                  <option value="">--Select--</option>
                  <?php if (!empty($department_list)) {
                    foreach ($department_list as $dptVal) { ?>
                      <option value="<?php echo $dptVal->agency_id; ?>">
                        <?php echo $dptVal->agency_name; ?></option>
                  <?php }
                  } ?>
                </select>
              </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-4 col-sm-4 col-12">
              <div class="form-group">
                <label for="agency" class="form-label">Project</label>
                <select class="form-control" name="project_id" id="project_id">
                  <option value="">--Select--</option>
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
            <!-- ./col -->

            <!-- ./col -->
            <div class="col-lg-3 col-sm-4 col-12">
              <div class="form-group  mt-lg-4 pt-lg-2 mt-0 pt-0">
                <div class="btn-toolbar">
                  <button type="button" id="btnSearch" class="btn btn-primary">Search</button>
                  <button type="button" class="btn btn-secondary">Reset</button>
                </div>
              </div>
            </div>
            <!-- ./col -->
          </div>
          <!-- ./row -->
        </div>
        <div  id="LoadajaxData">

        </div>



      </div>
      <!-- ./row -->
    </div>
    </div>
  </main>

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


  <!-- Reusable Modal -->
  <div class="modal simastha-modal fade" id="dynamicModal" tabindex="-1" role="dialog" aria-labelledby="dynamicModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="dynamicModalLabel"></h5>
          <button type="button" class="close dynamicModalClose" aria-label="Close">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="grid-view-tbl table-responsive" id="dynamicModalContent">
            loading...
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
  <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/slick.min.js'); ?>"></script>


  <script>
   $(document).on('click', '#btnSearch', function() {
    // Optional: you can validate here
    const departmentId = $('#department_id').val();
    const projectId = $('#project_id').val();
    // Call your existing function
    loadIndexData();
  });

  // Optional: Reset button click
  $(document).on('click', '.btn-secondary', function() {
    $('#department_id').val('');
    $('#project_id').val('');
    loadIndexData(); // reload default data
  });

  let summaryChartInstance = null; // global chart holder

function loadIndexData() {
  loader(1);
  $.ajax({
    url: '<?= base_url("DMSystem/indexList") ?>',
    type: 'POST',
    data: {
      project_id: $('#project_id').val(),
      department_id: $('#department_id').val()
    },
    success: function (response) {
      // Replace the HTML content
      $('#LoadajaxData').html(response);

      // ✅ Load chart data AFTER HTML is injected
      loadSummaryChartData();
      // === your existing UI code ===
      initSliders();
      $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        initSliders();
      });

      $('.card-hide').show();
      $('#documentsAccordianBtn i.fa-caret-down, #photosAccordianBtn i.fa-caret-down, #kmlAccordianBtn i.fa-caret-down').hide();
      $('#documentsAccordianBtn, #photosAccordianBtn, #kmlAccordianBtn').click(function () {
        var container = $(this).closest('.document-file-card').find('.card-hide');
        container.slideToggle(300);
        $(this).find('i.fa-caret-up, i.fa-caret-down').toggle();
      });

      loader(0);
    },
  });
}

function loadSummaryChartData() {
  $.ajax({
    url: '<?= base_url("DMSystem/getAllSummaryData") ?>',
    type: 'POST',
    dataType: 'json',
    data: {
      project_id: $('#project_id').val(),
      department_id: $('#department_id').val()
    },
    success: function (res) {
      console.log(res);
      if (res && res.AllSummary) {
        renderSummaryChart(res.AllSummary);
      }
    },
    error: function () {
      console.error("Error fetching summary chart data.");
    }
  });
}
function renderSummaryChart(data) {
  if (window.summaryChartInstance) {
    window.summaryChartInstance.destroy();
    window.summaryChartInstance = null;
  }

  const chartContainer = document.querySelector("#summaryChart");
  if (!chartContainer) return;

  const categories = data.map(item => item.category);
  const uploadedData = data.map(item => parseInt(item.uploaded));
  const pendingData = data.map(item => parseInt(item.pending));

  const chartOptions = {
    chart: {
      type: 'bar',
      height: 480,
      foreColor: '#9aa0ac',
      toolbar: { show: false },
      animations: {
        enabled: true,
        easing: 'easeout',
        speed: 900
      },
      events: {
            dataPointSelection: function (event, chartContext, config) {
            let category =
              chartContext.w.globals.categoryLabels?.[config.dataPointIndex];

            if (!category) {
              category =
                chartContext.w.globals.seriesX?.[0]?.[config.dataPointIndex];
            }

            const status =
              chartContext.w.globals.seriesNames?.[config.seriesIndex];

            onSummaryBarClick(category, status);
          }
      },
      dropShadow: {
        enabled: true,
        top: 6,
        left: 3,
        blur: 6,
        color: '#000',
        opacity: 0.15
      }
    },
    plotOptions: {
      bar: {
        horizontal: false,
        columnWidth: '45%',
        borderRadius: 8,
        endingShape: 'rounded',
        cursor: 'pointer', // 🔥 THIS LINE
        distributed: false,
        dataLabels: {
          position: 'top' // ✅ Push labels above bars
        }
      }
    },
    series: [
      { name: 'Uploaded', data: uploadedData },
      { name: 'Pending', data: pendingData }
    ],
    colors: ['#00B894', '#E74C3C'],
    fill: {
      type: 'gradient',
      gradient: {
        shade: 'light',
        type: 'vertical',
        shadeIntensity: 0.4,
        gradientToColors: ['#26de81', '#ff7675'],
        inverseColors: false,
        opacityFrom: 0.9,
        opacityTo: 0.8,
        stops: [0, 100]
      }
    },
    dataLabels: {
      enabled: true,
      offsetY: -10, // ✅ Moves the number above the bar
      style: {
        fontSize: '14px',
        fontWeight: 'bold',
        colors: ['#111'] // darker text for contrast
      },
      background: {
        enabled: true,
        foreColor: '#fff',
        borderRadius: 6,
        padding: 6,
        opacity: 1,
        borderWidth: 0,
        dropShadow: {
          enabled: true,
          top: 1,
          left: 1,
          blur: 4,
          color: '#000',
          opacity: 0.4
        }
      },
      formatter: (val) => (val > 0 ? val : '')
    },
    xaxis: {
      categories: categories,
      labels: {
        rotate: -35,
        style: {
          fontSize: '13px',
          fontWeight: 500,
          colors: Array(categories.length).fill('#70798B')
        }
      },
      axisBorder: { show: false },
      axisTicks: { show: false }
    },
    yaxis: {
      title: { text: 'Number of Projects', style: { color: '#555', fontSize: '13px' } },
      labels: { style: { colors: '#999', fontSize: '12px' } }
    },
    grid: {
      borderColor: '#eee',
      strokeDashArray: 4,
      xaxis: { lines: { show: false } }
    },
    legend: {
      position: 'top',
      horizontalAlign: 'center',
      fontSize: '14px',
      fontWeight: 600,
      markers: { width: 14, height: 14, radius: 4 },
      itemMargin: { horizontal: 10, vertical: 5 }
    },
    tooltip: {
      theme: 'dark',
      style: { fontSize: '13px' },
      y: { formatter: (val) => `${val} Projects` }
    }
  };

  window.summaryChartInstance = new ApexCharts(chartContainer, chartOptions);
  window.summaryChartInstance.render();
}



   function initSliders() {
        // Destroy existing sliders before reinitializing (if already initialized)
        if ($('.photos-slider').hasClass('slick-initialized')) {
          $('.photos-slider').slick('unslick');
        }
        if ($('.document-slider').hasClass('slick-initialized')) {
          $('.document-slider').slick('unslick');
        }

        // Photos Slider
        $('.photos-slider').slick({
          slidesToShow: 4,
          slidesToScroll: 1,
          infinite: true,
          dots: false,
          arrows: true,
          autoplay: true,
          autoplaySpeed: 2500,
          responsive: [{
              breakpoint: 992,
              settings: {
                slidesToShow: 1
              }
            },
            {
              breakpoint: 576,
              settings: {
                slidesToShow: 1
              }
            }
          ]
        });

        // Document Slider
        $('.document-slider').slick({
          slidesToShow: 4,
          slidesToScroll: 1,
          infinite: true,
          dots: false,
          arrows: true,
          autoplay: true,
          autoplaySpeed: 2500,
          responsive: [{
              breakpoint: 992,
              settings: {
                slidesToShow: 2
              }
            },
            {
              breakpoint: 576,
              settings: {
                slidesToShow: 1
              }
            }
          ]
        });

        // Gap adjustment
        $('.photos-slider, .document-slider').on('setPosition', function() {
          let gap = 10;
          $(this).find('.slick-slide').css({
            'margin': '0 ' + gap + 'px'
          });
          $(this).find('.slick-list').css({
            'margin': '0 -' + gap + 'px'
          });
        });
      }

     function onSummaryBarClick(category, status) {
      // alert('Category:', category);
      // alert('Status:', status);

      // Example use-cases 👇
      // loadProjectList(category, status);
      // openModal(category, status);
      // redirectWithFilters(category, status);
    }

    $(document).ready(function() {
      
      loadIndexData();
    
    });
  </script>
  <script>
    $(document).ready(function() {
      var dropdowns = {
        '#department_id': 'Select Department',
        '#project_id': 'Select Project'
      };
      $.each(dropdowns, function(selector, placeholder) {
        $(selector).multiselect({
          includeSelectAllOption: true,
          enableFiltering: true,
          buttonWidth: "100%",
          nonSelectedText: placeholder,  
        });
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
            fullscreen: {
              enabled: true
            },
          }
        }
      });
      $(".subheading-project-title").click(function() {
        const cardHeader = $(this);
        const cardContainer = cardHeader.next(".card-container");
        const icon = cardHeader.find(".toggle-icon");
        // Slide toggle
        cardContainer.slideToggle(300);

        // Toggle active class for rotation
        cardHeader.toggleClass("active");
        // Change icon up/down
        if (cardHeader.hasClass("active")) {
          icon.removeClass("fa-chevron-up").addClass("fa-chevron-down");
        } else {
          icon.removeClass("fa-chevron-down").addClass("fa-chevron-up");
        }
      });
    });


    $(document).on('click', '.viewAllBtn', function() {
      var documentType = $(this).data('documenttype');
      var modalBody = $('#modalDataContainer');
      modalBody.html('<div class="text-center p-4"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');
      $.ajax({
        url: '<?= base_url("DMSystem/ajaxLoadDocumentviewall") ?>',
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
    
   


    function loadPhotosAjax(projectId, title_label) {
      $('#dynamicModal .modal-body').html('Loading...');
      $('#dynamicModal').modal('show');
      const modalContentLabel = title_label;
      $('#dynamicModalLabel').html(modalContentLabel);

      $.post('<?= base_url("ProjectListingAjax/ajaxGetProjectPhotos") ?>', {
        project_id: projectId
      }, function(response) {
        $('#dynamicModal .modal-body').html(response);

        // IMPORTANT: re-init GLightbox after injecting HTML
        initProjectLightbox();
      }, 'html').fail(function() {
        $('#dynamicModal .modal-body').html('<p class="text-danger">Error loading photos</p>');
      });
    }

    $(document).on('click', '.dynamicModalClose', function() {
      $('#dynamicModal').modal('hide');
    });

    $(document).on('click', '.viewPhotosBtn', function() {
      var id = $(this).data('projectid');
      var title_label = $(this).data('title_label');
      loadPhotosAjax(id, title_label);
    });

    function initProjectLightbox() {
      try {
        if (window.projectPhotosLightbox && typeof window.projectPhotosLightbox.destroy === 'function') {
          window.projectPhotosLightbox.destroy();
        }
      } catch (e) {
        console.warn(e);
      }
      // create new instance that will pick newly added anchors
      window.projectPhotosLightbox = GLightbox({
        selector: '.glightbox'
      });
    }

 
  </script>




</body>

</html>