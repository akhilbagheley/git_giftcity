<!DOCTYPE html>
<html lang="en">

<head>
  <title>Simhasth Dashboard</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/slick.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/slick-theme.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/glightbox.min.css'); ?>" rel="stylesheet" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <?php $this->load->view('common/dashhead'); ?>
  <style>
    .leaflet-popup-content a>img {
      max-width: 100%;
      width: 100%;
      object-fit: scale-down;
      object-position: 50% 50%;
    }
  </style>
</head>

<body>
  <?php $this->load->view('common/mantridashheader'); ?>

  <div id="page-loader" style="display: none;">
    <div class="loading">
      <div class="dot"></div>
      <div class="dot"></div>
      <div class="dot"></div>
      <div class="dot"></div>
      <div class="dot"></div>
    </div>
    <span class="loading-text typing-text">Loading... Please Wait</span>
  </div>


  <div class="topnav mobileNavMenu">
    <div class="menu-bar-sec">
      <nav class="navbar navbar-dark navbar-expand-lg topnav-menu p-2">
        <h2 class="text-white text-center w-100 d-block m-0"><b>माननीय मुख्यमंत्री डैशबोर्ड</b></h2>
      </nav>
    </div>
  </div>
  </div>

  <div class="cm-dashboard-page py-2">
    <div class="container-fluid">
      <div class="filter-toolbar cm-dashboard-layout">
        <div class="switch-filter-area">
          <div class="switches-container switcher_btn_filter">
            <input type="radio" id="switch1" value="223" name="switchGroup1" checked />
            <input type="radio" id="switch2" value="" name="switchGroup1" />
            <input type="radio" id="switch3" value="0" name="switchGroup1" />

            <label for="switch1"> <?= $this->lang->line('fund_name_local_lang') ?> मद</label>
            <label for="switch2">All</label>
            <label for="switch3">अन्य मद</label>

            <div class="switch-wrapper">
              <div class="switch">
                <div><?= $this->lang->line('fund_name_local_lang') ?> मद</div>
                <div>All</div>
                <div>अन्य मद</div>
              </div>
            </div>
          </div>



        </div>
        <div class="btn-toolbar">
          <button class="btn btn-primary" id="searchFilterBtn">
            <i class="fa fa-filter"></i><span class="btn-text">Filter</span>
          </button>
          <button class="btn btn-secondary back-btn" onclick="goBack()">
            <i class="fa fa-arrow-circle-left"></i><span class="btn-text">वापस जाएं</span>
          </button>

        </div>
      </div>
    </div>
    <div class="review-serach-filter p-2 bg-light mt-1" id="searchFieldArea" style="display: none;">
      <div class="container-fluid">
        <div class="review-filter-container cm-dashboard-filter">
          <div class="filter-field">
            <select name="district_id" id="district_id" class="form-control" multiple>
              <?php foreach ($district_list as $districtVal) { ?>
                <option value="<?= $districtVal->id ?>"><?= $districtVal->district_name ?></option>
              <?php } ?>

            </select>
          </div>

          <div class="filter-field">
            <select name="department_id" id="department_id" class="form-control" multiple>
              <?php foreach ($department_list as $departmentVal) { ?>
                <option value="<?= $departmentVal->agency_id ?>"><?= $departmentVal->agency_name ?></option>
              <?php } ?>

            </select>
          </div>
          <!-- ./ filter-field -->
          <div class="filter-field">
            <select name="agency_id" id="agency_id" class="form-control" multiple>
              <?php foreach ($department_list as $departmentVal) { ?>
                <option value="<?= $departmentVal->agency_id ?>"><?= $departmentVal->agency_name ?></option>
              <?php } ?>
            </select>
          </div>
          <!-- ./ filter-field -->
          <div class="filter-field">
            <select name="project_id" id="project_id" class="form-control" multiple>
              <?php foreach ($project_list as $projectVal) { ?>
                <option value="<?= $projectVal->project_id ?>"><?= $projectVal->project_title ?></option>
              <?php } ?>
            </select>
          </div>
          <!-- ./ filter-field -->
          <div class="filter-field">
            <select name="is_critical" id="is_critical" class="form-control">
              <option value="">महत्वपूर्ण परियोजना</option>
              <option value="1">हाँ</option>
              <option value="0">नहीं</option>
            </select>
          </div>
          <!-- ./ filter-field -->
         
          <div class="filter-field">
            <select name="committee_approval" id="committee_approval" class="form-control">
              <option value="">सीएस समिति द्वारा स्वीकृत</option>
              <option value="1">Yes</option>
              <option value="2">Pending</option>
              <option value="3">Not Required</option>
            </select>
          </div>
          <div class="filter-field">
            <select name="mantri_approval" id="mantri_approval" class="form-control">
              <option value="">मंत्रिपरिषद से स्वीकृत</option>
              <option value="1">Yes</option>
              <option value="2">Pending</option>
              <option value="3">Not Required</option>
            </select>
          </div>
          <!-- ./ filter-field -->
          <div class="review-field btn-toolbar">
            <button type="button" id="btnSearch" class="btn btn-primary">खोजें</button>
            <button type="button" id="btnReset" class="btn btn-secondary">रीसेट करें</button>
          </div>
          <!-- ./ filter-field -->
        </div>
        <a href="javascript:void(0);" class="close__btn" title="Close" id="closeFilter"><i class="fa fa-times"></i></a>
      </div>
    </div>
    <!-- ./Filter  -->
    <div class="container-fluid">
      <div id="newCMDashboardView">

      </div>
    </div>
  </div>

  <!-- Basic Details Popu-->
  <div id="listingModal" class="modal fade simastha-modal" role="dialog">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="headingpopup">Total Department</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <!-- <button onclick="exportPopupTable('PopupTableBasicDetailsTbl','BasicDetails')">Export Table</button> -->
        </div>
        <div class="modal-body">
        </div>
      </div>
    </div>
  </div>

  <!-- Technical Administrative-->
  <div id="listingModal3" class="modal fade simastha-modal" role="dialog">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Technical Administrative Details </h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <!-- <button onclick="exportPopupTable('PopupTableTechnicalAdministrativeTbl','TechnicalAdministrative')">Export Table</button> -->
        </div>
        <div class="modal-body">
        </div>
      </div>
    </div>
  </div>

  <!--   work process -->
  <div id="listingModal4" class="modal fade simastha-modal" role="dialog">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Work Process Details </h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <!-- <button onclick="exportPopupTable('PopupTableWorkProcessTbl','WorkProcess')">Export Table</button> -->
        </div>
        <div class="modal-body">
        </div>
      </div>
    </div>
  </div>

  <!--  New Design Project List -->
  <div id="projectDetailsInaRow" class="modal fade simastha-modal" role="dialog">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Project Details </h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body" id="projectDetailsDataShow">
        </div>
      </div>
    </div>
  </div>

  <!-- Photo & Videos -->
  <div class="modal simastha-modal fade" id="viewAllModal" role="dialog" aria-labelledby="viewAllModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="viewAllModalLabel">All Project List</h5>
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
  <div class="modal simastha-modal fade" id="dynamicModal" role="dialog" aria-labelledby="dynamicModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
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
  <?php $this->load->view('common/dashfoot'); ?>
  <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/slick.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/slick.min.js'); ?>"></script>
  <script src="<?= base_url('assets/public/js/apexcharts.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet-plugins/3.0.0/layer/vector/KML.js"></script>
  <script src="https://unpkg.com/leaflet-kmz@latest/dist/leaflet-kmz.js"></script>


  <script>
    $(document).ready(function() {


      var dropdownConfigs = {
        '#district_id': 'जिला चुनें',
        '#department_id': 'विभाग चुनें',
        '#agency_id': 'एजेंसी चुनें',
        '#project_id': 'परियोजना चुनें',
        '#is_critical': 'महत्वपूर्ण परियोजना',
      };

      $.each(dropdownConfigs, function(id, placeholder) {
        $(id).multiselect({
          includeSelectAllOption: true,
          enableFiltering: true,
          buttonWidth: "100%",
          nonSelectedText: placeholder,
          enableCaseInsensitiveFiltering: true
        });
      });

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
    });
  </script>
  <script>
    $(document).ready(function() {
      // Initial Load
      loadDashboard();

      $(document).on('change', "input[name='switchGroup1']", function() {
        loadDashboard();
      });

      $('#btnSearch').click(function() {
        loadDashboard();
      });

      $('#btnReset').on('click', function() {
        // 1. Array of your select IDs
        var selectIds = ['#district_id', '#department_id', '#agency_id', '#project_id', '#is_critical'];

        // 2. Loop through each and use the Multiselect internal methods
        $.each(selectIds, function(index, id) {
          // Clear the actual select value
          $(id).val('');

          // Tell Multiselect to deselect everything and update the UI
          $(id).multiselect('deselectAll', false);
          $(id).multiselect('updateButtonText');
          $(id).multiselect('refresh');
        });

        // 3. Call your load function
        loadDashboard();
      });

      function loadDashboard() {
        $("#page-loader").show();
        $.ajax({
          url: "<?= base_url('CMdashboard/newCMdashboardAjax'); ?>",
          type: "POST",
          // dataType: 'json',
          data: {
            district_id: $('#district_id').val() ? $('#district_id').val().toString() : '',
            department_id: $('#department_id').val() ? $('#department_id').val().toString() : '',
            agency_id: $('#agency_id').val() ? $('#agency_id').val().toString() : '',
            project_id: $('#project_id').val() ? $('#project_id').val().toString() : '',
            is_critical: $('#is_critical').val() ? $('#is_critical').val().toString() : '',
            committee_approval: $('#committee_approval').val() ? $('#committee_approval').val().toString() : '',
            mantri_approval: $('#mantri_approval').val() ? $('#mantri_approval').val().toString() : '',
            switchValue: $("input[name='switchGroup1']:checked").val()
          },
          success: function(res) {
            console.log(res, ' res resresresresresres')
            var response = JSON.parse(res);
            console.log(response, ' res')
            $('#newCMDashboardView').html(response.htmlFilterView);
            $("#page-loader").hide();
            console.log(response.kmlLocationData)




            var $slider = $('#mediaSliderCard');

            // Init + spacing fix
            $slider.on('init setPosition', function() {
              $('#mediaSliderCard .slick-slide').css({
                padding: '0 10px',
                boxSizing: 'border-box'
              });

              $('#mediaSliderCard .slick-list').css('margin', '0 -10px');
            });
            $slider.slick({
              slidesToShow: 5,
              slidesToScroll: 1,
              autoplay: true,
              dots: false,
              infinite: true,
              arrows: true,
              responsive: [

                {
                  breakpoint: 1024,
                  settings: {
                    slidesToShow: 2
                  }
                },
                {
                  breakpoint: 600,
                  settings: {
                    slidesToShow: 1
                  }
                }
              ]
            });




            // Re-initialize Charts & Plugins
            // if(typeof projectTimelineChart === "function") {
            //     projectTimelineChart(res.projectPhysicalProgress);
            // }
            new DataTable('#tendersummary');
            $('.photoSlider').slick();
            myMap(JSON.parse(response.kmlLocationData));
          }
        });
      }
    });

    function basicDetailsPopup(whichpopup, projectCategoryId = '') {
      $("#page-loader").show();

      console.log(whichpopup)

      var project_id = $("#project_id option:selected").val();
      var department_id = $('#department_id').val();
      var is_critical = $('#is_critical').val();
      var start_date = $('#start_date').val();
      var end_date = $('#end_date').val();
      var project_category = $('#project_category_id').val();
      var project_districts_id = $('#project_districts_id').val();
      var national_priority = $('#national_priority').val();
      var infrastructure_type = $('#infrastructure_type').val();
      var monitoring_time = $('#monitoring_time').val();
      var project_priority = $('#project_priority').val();
      var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
      var committee_approval = $('#committee_approval').val();
      var mantri_approval = $('#mantri_approval').val();

      var budget_type = $('#budget_type').val();
      var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
      var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();
      var dpr_status = $('#dpr_status').val();
      var technical_sanction = $('#technical_sanction').val();
      var administrative_sanction = $('#administrative_sanction').val();
      var tender_published = $('#tender_published').val();
      var technical_evaluation = $('#technical_evaluation').val();
      var financial_evaluation = $('#financial_evaluation').val();
      var financial_sanction = $('#financial_sanction').val();
      var loi_issued = $('#loi_issued').val();
      var agreement_signed = $('#agreement_signed').val();
      var work_order_issued = $('#work_order_issued').val();
      var project_plan = $('#project_plan').val();
      var cost_range = $('#cost_range').val();


      let headingPopup = "";
      if (whichpopup == 'total_departments') {
        headingPopup = 'Total Department';
      } else if (whichpopup == 'total_agencies') {
        headingPopup = 'Total Executing Agency';
      } else if (whichpopup == 'total_executing_departments') {
        headingPopup = 'Total Executing Departments';
      } else if (whichpopup == 'total_projects' || whichpopup == 'total_projects_amout') {
        headingPopup = 'Total Projects';
      } else if (whichpopup == 'implementation_started') {
        headingPopup = 'पूर्व-कार्यान्वयन परियोजनाएं';
      } else if (whichpopup == 'total_critical_projects') {} else if (whichpopup == 'implementation_not_started') {
        headingPopup = 'कार्यान्वयन परियोजनाएं';
      } else if (whichpopup == 'total_critical_projects') {
        headingPopup = 'Total Critical Projects';




      // } else if (project_category != '') {
      //   headingPopup = whichpopup + " Category";




      } else if (whichpopup == 'dpr_completed') {
        headingPopup = 'DPR Completed';
      } else if (whichpopup == 'dpr_pending') {
        headingPopup = 'DPR Pending';
      } else if (whichpopup == 'tender_without_dpr') {
        headingPopup = 'Tender Without DPR';
      } else if (whichpopup == 'dpr_not_required') {
        headingPopup = 'DPR Not Required';
      } else if (whichpopup == 'total_projects_amout') {
        headingPopup = 'Summary of Project Cost';
      } else if (whichpopup == 'simhasth_fund_project') {
        headingPopup = 'Simhasth Funded Project';
      } else if (whichpopup == 'departments_fund_project') {
        headingPopup = 'Department Funded Project';
      } else if (whichpopup == 'fund_agency_not_updated_project') {
        headingPopup = 'Projects Where Funding Agency Not Updated';
      } else if (whichpopup == 'fundingAgencyAmount') {
      
        headingPopup = 'Funding Agency Amount Category';
      }
      else if (whichpopup == 'administrative_sanction_completed') {
      
        headingPopup = 'administrative sanction completed';
      }
      else if (whichpopup == 'technical_sanction_completed') {
      
        headingPopup = 'technical sanction completed';
      }
      else if (whichpopup == 'total_tender_successful_in_progress') {
      
        headingPopup = 'total tender successful in progress';
      }
      else if (whichpopup == 'total_tender_successful_yes') {
      
        headingPopup = 'total tender successful';
      }
       else if (whichpopup == 'work_order_issued_yes') {
      
        headingPopup = 'work order issued';
      }
      


      $.ajax({
        type: "POST",
        url: "<?php echo base_url('CMdashboardAjax/basicDetailsData'); ?>",
        data: {
          department_id: department_id,
          project_id: project_id,
          is_critical: is_critical,
          start_date: start_date,
          end_date: end_date,
          whichpopup: whichpopup,
          project_category: project_category,
          project_districts_id: project_districts_id,
          national_priority: national_priority,
          infrastructure_type: infrastructure_type,
          monitoring_time: monitoring_time,
          committee_approval: committee_approval,
          mantri_approval: mantri_approval,
          project_priority: project_priority,
          budget_type: budget_type,
          sfc_efc_psc_type: sfc_efc_psc_type,
          sfc_efc_psc_approvals: sfc_efc_psc_approvals,
          dpr_status: dpr_status,
          technical_sanction: technical_sanction,
          administrative_sanction: administrative_sanction,
          tender_published: tender_published,
          technical_evaluation: technical_evaluation,
          financial_evaluation: financial_evaluation,
          financial_sanction: financial_sanction,
          loi_issued: loi_issued,
          agreement_signed: agreement_signed,
          work_order_issued: work_order_issued,
          project_plan: project_plan,
          cost_range: cost_range,
          switchValue: switchValue
        },
        success: function(response) {

          $('#listingModal .modal-body').html(response); // Insert response in modal body
         
          $('#listingModal').modal('show'); // Show modal
          var $popupTable = $('.PopupTableBasicDetails');
          $("#page-loader").hide();
          // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
          //     searching: true
          // }));
          let filenameExport = "BasicDetails";
          if (whichpopup != '') {
            filenameExport = whichpopup;
          }
          // console.log('chech we are here')
          $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            searching: true,
            dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
            initComplete: function() {
              $("div.Export-Excel").html(
                '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableBasicDetailsTbl", "' + filenameExport + '")\'>' +
                '<i class="fa fa-file-excel"></i> Export Excel</button>'
              );
            }
          }));
           $('#headingpopup').text(headingPopup);
        }
      });
    }

    function getDefaultDataTableConfig() {
      return {
        paging: true,
        pagingType: "simple_numbers",
        searching: false,
        destroy: true,
        ordering: true,
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50]
      };
    }
    function exportPopupTable(popupId, fileName) {
      let table = $('#' + popupId).DataTable();
      let headers = [];
      $('#' + popupId + ' thead th').each(function() {
        headers.push($(this).text().trim());
      });
      let exportData = [headers];
      let allData = table.rows().data();
      allData.each(function(rowData) {
        let row = [];
        rowData.forEach(function(cellData) {
          let cellText = $('<div>').html(cellData).text().trim();
          row.push(cellText);
        });
        exportData.push(row);
      });
      let worksheet = XLSX.utils.aoa_to_sheet(exportData);
      let workbook = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(workbook, worksheet, "AllData");
      let dateStr = new Date().toISOString().slice(0, 10);
      let finalFileName = `${fileName}_${dateStr}.xlsx`;
      XLSX.writeFile(workbook, finalFileName);
    }

    function techAdministrativeApprovalPopup(whichpopup) {
      $("#page-loader").show();
      var department_id = $('#department_id').val();
      var is_critical = $('#is_critical').val();
      var start_date = $('#start_date').val();
      var end_date = $('#end_date').val();
      var project_category = $('#project_category_id').val();
      var project_districts_id = $('#project_districts_id').val();
      var national_priority = $('#national_priority').val();
      var infrastructure_type = $('#infrastructure_type').val();
      var monitoring_time = $('#monitoring_time').val();
      var project_priority = $('#project_priority').val();
      var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
      var committee_approval = $('#committee_approval').val();
      var mantri_approval = $('#mantri_approval').val();
      var budget_type = $('#budget_type').val();
      var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
      var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();
      var dpr_status = $('#dpr_status').val();
      var technical_sanction = $('#technical_sanction').val();
      var administrative_sanction = $('#administrative_sanction').val();
      var tender_published = $('#tender_published').val();
      var technical_evaluation = $('#technical_evaluation').val();
      var financial_evaluation = $('#financial_evaluation').val();
      var financial_sanction = $('#financial_sanction').val();
      var loi_issued = $('#loi_issued').val();
      var agreement_signed = $('#agreement_signed').val();
      var work_order_issued = $('#work_order_issued').val();
      var project_plan = $('#project_plan').val();
      var cost_range = $('#cost_range').val();
      var project_id = $("#project_id option:selected").val();

      $.ajax({
        type: "POST",
        url: "<?php echo base_url('CMdashboardAjax/techAdministrativeApproval'); ?>",
        data: {
          department_id: department_id,
          project_id: project_id,
          project_category: project_category,
          is_critical: is_critical,
          start_date: start_date,
          end_date: end_date,
          project_districts_id: project_districts_id,
          national_priority: national_priority,
          infrastructure_type: infrastructure_type,
          monitoring_time: monitoring_time,
          project_priority: project_priority,
          committee_approval: committee_approval,
          mantri_approval: mantri_approval,
          switchValue: switchValue,
          budget_type: budget_type,
          sfc_efc_psc_type: sfc_efc_psc_type,
          sfc_efc_psc_approvals: sfc_efc_psc_approvals,
          dpr_status: dpr_status,
          technical_sanction: technical_sanction,
          administrative_sanction: administrative_sanction,
          tender_published: tender_published,
          technical_evaluation: technical_evaluation,
          financial_evaluation: financial_evaluation,
          financial_sanction: financial_sanction,
          loi_issued: loi_issued,
          agreement_signed: agreement_signed,
          work_order_issued: work_order_issued,
          project_plan: project_plan,
          cost_range: cost_range,
          whichpopup: whichpopup
        },
        success: function(response) {
          $("#page-loader").hide();
          $('#listingModal3 .modal-body').html(response); // Insert response in modal body
          $('#listingModal3').modal('show'); // Show modal
          var $popupTable = $('.PopupTableBasicDetails');
          // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
          //     searching: true
          // }));
          $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            searching: true,
            dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
            initComplete: function() {
              $("div.Export-Excel").html(
                '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableBasicDetailsTbl", "TechnicalAdministrative")\'>' +
                '<i class="fa fa-file-excel"></i> Export Excel</button>'
              );

            }
          }));
        }
      })
    }

    function tenderDetails(tenderType) {
      loader(1);
      var agency_id = '';
      var department_id = $('#department_id').val();
      var is_critical = $('#is_critical').val();
      var start_date = $('#start_date').val();
      var end_date = $('#end_date').val();
      var project_category = $('#project_category_id').val();
      var project_districts_id = $('#project_districts_id').val();
      var national_priority = $('#national_priority').val();
      var infrastructure_type = $('#infrastructure_type').val();
      var monitoring_time = $('#monitoring_time').val();
      var project_priority = $('#project_priority').val();
      var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
      var whichpopup = tenderType;
      var committee_approval = $('#committee_approval').val();
      var mantri_approval = $('#mantri_approval').val();
      var budget_type = $('#budget_type').val();
      var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
      var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();
      var dpr_status = $('#dpr_status').val();
      var technical_sanction = $('#technical_sanction').val();
      var administrative_sanction = $('#administrative_sanction').val();
      var tender_published = $('#tender_published').val();
      var technical_evaluation = $('#technical_evaluation').val();
      var financial_evaluation = $('#financial_evaluation').val();
      var financial_sanction = $('#financial_sanction').val();
      var loi_issued = $('#loi_issued').val();
      var agreement_signed = $('#agreement_signed').val();
      var work_order_issued = $('#work_order_issued').val();
      var project_plan = $('#project_plan').val();
      var cost_range = $('#cost_range').val();
      var project_id = $("#project_id option:selected").val();


      let headingPopup = tenderType;

      if (headingPopup == 'tender_status_total_tenders') {
        headingPopup = 'Tender Issued'
      } else if (headingPopup == 'tender_status_tender_pending') {
        headingPopup = 'Pending Tenders'
      } else {
        headingPopup = 'Tender Details'
      }

      $.ajax({
        type: "POST",
        url: "<?php echo base_url('CMdashboardAjax/tenderDetails'); ?>",
        data: {
          department_id: department_id,
          project_id: project_id,
          is_critical: is_critical,
          start_date: start_date,
          end_date: end_date,
          whichpopup: tenderType,
          project_category: project_category,
          project_districts_id: project_districts_id,
          national_priority: national_priority,
          infrastructure_type: infrastructure_type,
          monitoring_time: monitoring_time,
          project_priority: project_priority,
          committee_approval: committee_approval,
          mantri_approval: mantri_approval,
          switchValue: switchValue,
          budget_type: budget_type,
          sfc_efc_psc_type: sfc_efc_psc_type,
          sfc_efc_psc_approvals: sfc_efc_psc_approvals,
          dpr_status: dpr_status,
          technical_sanction: technical_sanction,
          administrative_sanction: administrative_sanction,
          tender_published: tender_published,
          technical_evaluation: technical_evaluation,
          financial_evaluation: financial_evaluation,
          financial_sanction: financial_sanction,
          loi_issued: loi_issued,
          agreement_signed: agreement_signed,
          work_order_issued: work_order_issued,
          project_plan: project_plan,
          cost_range: cost_range,
          tenderType: tenderType
        },
        success: function(response) {
          loader(0);
          $('#listingModal .modal-body').html(response); // Insert response in modal body
          $('#headingpopup').html(headingPopup);
          $('#listingModal').modal('show'); // Show modal
          var $popupTable = $('.PopupTableBasicDetails');
          // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
          //     searching: true
          // }));
          let filenameExport = "BasicDetails";
          if (whichpopup != '') {
            filenameExport = whichpopup;
          }
          $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            searching: true,
            dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
            initComplete: function() {
              $("div.Export-Excel").html(
                '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableBasicDetailsTbl", "' + filenameExport + '")\'>' +
                '<i class="fa fa-file-excel"></i> Export Excel</button>'
              );
            }
          }));
        }
      });

    }

    function workProcessPopup(whichpopup) {
      loader(1);
      var department_id = $('#department_id').val();
      var is_critical = $('#is_critical').val();
      var start_date = $('#start_date').val();
      var end_date = $('#end_date').val();
      var project_category = $('#project_category_id').val();
      var project_districts_id = $('#project_districts_id').val();
      var national_priority = $('#national_priority').val();
      var infrastructure_type = $('#infrastructure_type').val();
      var monitoring_time = $('#monitoring_time').val();
      var project_priority = $('#project_priority').val();
      var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
      var committee_approval = $('#committee_approval').val();
      var mantri_approval = $('#mantri_approval').val();
      var budget_type = $('#budget_type').val();
      var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
      var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();
      var dpr_status = $('#dpr_status').val();
      var technical_sanction = $('#technical_sanction').val();
      var administrative_sanction = $('#administrative_sanction').val();
      var tender_published = $('#tender_published').val();
      var technical_evaluation = $('#technical_evaluation').val();
      var financial_evaluation = $('#financial_evaluation').val();
      var financial_sanction = $('#financial_sanction').val();
      var loi_issued = $('#loi_issued').val();
      var agreement_signed = $('#agreement_signed').val();
      var work_order_issued = $('#work_order_issued').val();
      var project_plan = $('#project_plan').val();
      var cost_range = $('#cost_range').val();
      var project_id = $("#project_id option:selected").val();

      $.ajax({
        type: "POST",
        url: "<?php echo base_url('CMdashboardAjax/workProcess'); ?>",
        data: {
          department_id: department_id,
          project_id: project_id,
          is_critical: is_critical,
          project_category: project_category,
          start_date: start_date,
          end_date: end_date,
          project_districts_id: project_districts_id,
          national_priority: national_priority,
          infrastructure_type: infrastructure_type,
          monitoring_time: monitoring_time,
          project_priority: project_priority,
          switchValue: switchValue,
          committee_approval: committee_approval,
          mantri_approval: mantri_approval,
          budget_type: budget_type,
          sfc_efc_psc_type: sfc_efc_psc_type,
          sfc_efc_psc_approvals: sfc_efc_psc_approvals,
          dpr_status: dpr_status,
          technical_sanction: technical_sanction,
          administrative_sanction: administrative_sanction,
          tender_published: tender_published,
          technical_evaluation: technical_evaluation,
          financial_evaluation: financial_evaluation,
          financial_sanction: financial_sanction,
          loi_issued: loi_issued,
          agreement_signed: agreement_signed,
          work_order_issued: work_order_issued,
          project_plan: project_plan,
          cost_range: cost_range,


          whichpopup: whichpopup
        },
        success: function(response) {
          loader(0);
          $('#listingModal4 .modal-body').html(response); // Insert response in modal body
          $('#listingModal4').modal('show'); // Show modal
          var $popupTable = $('.PopupTableBasicDetails');
          // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
          //     searching: true
          // }));
          $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            searching: true,
            dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
            initComplete: function() {
              $("div.Export-Excel").html(
                '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableBasicDetailsTbl", "WorkProcess")\'>' +
                '<i class="fa fa-file-excel"></i> Export Excel</button>'
              );

            }
          }));
        }
      })
    }


    function physicalProgressPopup(whichpopup, dept_id = '') {
      loader(1);
      var department_id = $('#department_id').val();
      var is_critical = $('#is_critical').val();
      var start_date = $('#start_date').val();
      var end_date = $('#end_date').val();
      var project_category = $('#project_category_id').val();
      var project_districts_id = $('#project_districts_id').val();
      var national_priority = $('#national_priority').val();
      var infrastructure_type = $('#infrastructure_type').val();
      var monitoring_time = $('#monitoring_time').val();
      var project_priority = $('#project_priority').val();
      var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
      var budget_type = $('#budget_type').val();
      var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
      var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();
      var dpr_status = $('#dpr_status').val();
      var technical_sanction = $('#technical_sanction').val();
      var administrative_sanction = $('#administrative_sanction').val();
      var tender_published = $('#tender_published').val();
      var technical_evaluation = $('#technical_evaluation').val();
      var financial_evaluation = $('#financial_evaluation').val();
      var financial_sanction = $('#financial_sanction').val();
      var loi_issued = $('#loi_issued').val();
      var agreement_signed = $('#agreement_signed').val();
      var work_order_issued = $('#work_order_issued').val();
      var project_plan = $('#project_plan').val();
      var cost_range = $('#cost_range').val();
      var mantri_approval = $('#mantri_approval').val();
      var project_id = $("#project_id option:selected").val();

      if (dept_id != '' && dept_id > 0) {
        department_id = [dept_id];
      }

      let headingPopup = "Physical Progress";
      if (whichpopup == 'not_started') {
        headingPopup = 'Physical Progress Not Started';
      } else if (whichpopup == 'started_1_10') {
        headingPopup = 'Physical Progress 1 to 10%';
      } else if (whichpopup == 'started_11_25') {
        headingPopup = 'Physical Progress 11 to 25%';
      } else if (whichpopup == 'started_26_50') {
        headingPopup = 'Physical Progress 26 to 50%';
      } else if (whichpopup == 'started_51_75') {
        headingPopup = 'Physical Progress 51 to 75%';
      } else if (whichpopup == 'started_76_99') {
        headingPopup = 'Physical Progress 76 to 99%';
      } else if (whichpopup == 'completed') {
        headingPopup = 'Physical Progress Completed';
      }

      $.ajax({
        type: "POST",
        url: "<?php echo base_url('CMdashboardAjax/physicalDataPopUP'); ?>",
        data: {
          department_id: department_id,
          project_id: project_id,
          is_critical: is_critical,
          start_date: start_date,
          end_date: end_date,
          whichpopup: whichpopup,
          project_category: project_category,
          project_districts_id: project_districts_id,
          national_priority: national_priority,
          infrastructure_type: infrastructure_type,
          monitoring_time: monitoring_time,
          switchValue: switchValue,
          budget_type: budget_type,
          sfc_efc_psc_type: sfc_efc_psc_type,
          sfc_efc_psc_approvals: sfc_efc_psc_approvals,
          dpr_status: dpr_status,
          technical_sanction: technical_sanction,
          administrative_sanction: administrative_sanction,
          tender_published: tender_published,
          technical_evaluation: technical_evaluation,
          financial_evaluation: financial_evaluation,
          financial_sanction: financial_sanction,
          loi_issued: loi_issued,
          agreement_signed: agreement_signed,
          work_order_issued: work_order_issued,
          project_plan: project_plan,
          cost_range: cost_range,
          mantri_approval: mantri_approval,
          project_priority: project_priority
        },
        success: function(response) {
          loader(0);
          $('#listingModal .modal-body').html(response);
          $('#headingpopup').html(headingPopup);
          $('#listingModal').modal('show');
          var $popupTable = $('.PopupTableBasicDetails');

          let filenameExport = "PhysicalProgressData";
          if (whichpopup != '') {
            filenameExport = whichpopup;
          }
          $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            searching: true,
            dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
            initComplete: function() {
              $("div.Export-Excel").html(
                '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableBasicDetailsTbl", "PhysicalProgressData")\'>' +
                '<i class="fa fa-file-excel"></i> Export Excel</button>'
              );
            }
          }));
        }
      });
    }

    function ajaxDeptClick(el) {
      // 🔥 Add active class to current card
      // Check if function even runs

      $('.simhasth-fund-report-card').removeClass('active');

      $(el).addClass('active');


      $('#projectDetailsInaRow').modal('show');
      loadDeptProjects(el)
        .then(() => loadDeptProjectsData(el))
        .catch(err => console.error(err));

    }





    function loadDeptProjects(el) {

      // loader(1);
      var modalBody = $('#projectDetailsDataShow');

      var district_id = $('#district_id').val();
      var department_id = $('#department_id').val();
      var agency_id = $('#agency_id').val();
      var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
      var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();
      var departmentId = $(el).data('department-id');
      var whichpopup = $(el).data('whichpopup');
      var agencyId = $(el).data('agency-id') || $('#agency_id_dept').val();

      var switchValue = $('input[name="switchGroup1"]:checked').attr('value');

      var type = $(el).data('type');


      // console.log('Department ID:', departmentId);
      // console.log('type:', type);
      modalBody.html('<div class="text-center p-4"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');


      return $.ajax({
        type: 'POST',
        url: "<?php echo base_url('CMdashboardAjax/deptProjectAjax') ?>",
        dataType: 'json',
        data: {
          district_id_f: district_id,
          department_id_f: department_id,
          agency_id_f: agency_id,
          sfc_efc_psc_type: sfc_efc_psc_type,
          sfc_efc_psc_approvals: sfc_efc_psc_approvals,
          departmentId: departmentId,
          type: type,
          agencyId: agencyId,
          switchValue: switchValue,
          whichpopup: whichpopup
        },
        success: function(response) {
          $('#statusKeyAccordion').addClass('d-none');
          $('#projectDetailsDataShow').html(response._html);
          // initDepartmentSectionTable();

          // loader(0);
          // console.log(response._html);
        }
      });
    }


    function loadDeptProjectsData(el) {
      // $("#page-loader").show();
      // loader(1);
      var modalBody = $('#SimhasthFundSummaryProjectTableDataAjax');
      modalBody.html(`
                    <table class="table">
                      <thead>
                        <tr>
                          <th colspan="100%" class="text-center">
                            <i class="fa fa-spinner fa-spin"></i> Loading...
                          </th>
                        </tr>
                      </thead>
                    </table>
                  `);


      $('#statusKeyAccordion').addClass('d-none');
      var district_id = $('#district_id').val();
      var department_id = $('#department_id').val();
      var agency_id = $('#agency_id').val();
      var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
      var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();
      var departmentId = $(el).data('department-id');
      var agencyId = $(el).data('agency-id') || $('#agency_id_dept').val();
      var type = $(el).data('type');
      var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
      var whichpopup = $(el).data('whichpopup');


      return $.ajax({
        type: 'POST',
        url: "<?php echo base_url('CMdashboardAjax/deptProjectDataAjax') ?>",
        dataType: 'json',
        data: {
          district_id_f: district_id,
          department_id_f: department_id,
          agency_id_f: agency_id,
          sfc_efc_psc_type: sfc_efc_psc_type,
          sfc_efc_psc_approvals: sfc_efc_psc_approvals,
          departmentId: departmentId,
          type: type,
          agencyId: agencyId,
          switchValue: switchValue,
          whichpopup: whichpopup
        },
        success: function(response) {
          var table = $('.departmentSectionTable');

          if ($.fn.DataTable.isDataTable(table)) {
            table.DataTable().clear().destroy();
          }

          // $('#projectDetailsDataShow').show();
          $('#SimhasthFundSummaryProjectTableDataAjax').html(response._html);


          initDepartmentSectionTable(); // re-init AFTER data arrives


        },
        error: function(xhr, status, error) {
          console.error("AJAX Error: " + error);
          // Optional: Alert the user that something went wrong
        },
        // complete: function() {
        //     // 2. Hide the loader AFTER the request finishes 
        //     // (Runs for both success and error)
        //    $('#modalspin').addClass('d-none');
        // }
      });

    }


    function initDepartmentSectionTable() {
      var $table = $('.departmentSectionTable');

      if (!$.fn.DataTable.isDataTable($table)) {
        $table.DataTable({
          pageLength: 25,
          scrollX: true,
          scrollY: 'calc(100vh - 240px)',
          fixedColumns: {
            leftColumns: 3
          },
          dom: 'Blfrtip',
          buttons: [{
              extend: 'excelHtml5',
              text: '<i class="fa fa-file-excel"></i> <b class="tbl-text-btn">Export to Excel</b>',
              className: 'btn btn-export-excel',
              title: 'Project wise Simhasth Fund Summary',
              exportOptions: {
                format: {
                  body: function(data, row, column, node) {
                    // Removes HTML tags and collapses multiple lines/spaces into one
                    return node.innerText.replace(/\s\s+/g, ' ').trim();
                  }
                }
              }
            },
            {
              extend: 'print',
              text: '<i class="fa fa-print"></i> Download PDF',
              className: 'btn btn-info btn-sm',
              exportOptions: {
                stripHtml: false
              },
              customize: function(win) {
                $(win.document.head).append(`
                                    <style>
                                        @page { 
                                            size: landscape; 
                                            margin: 5mm; 
                                        }
                                             
                                        @media print {
                                            body {
                                                -webkit-print-color-adjust: exact !important;
                                                print-color-adjust: exact !important;
                                                font-size: 9pt !important;
                                            }

                                            /* Force all table borders black */
                                            body table,
                                            body table.table-bordered,
                                            body table.table-bordered th,
                                            body table.table-bordered td,
                                            body table tr th,
                                            body table tr td {
                                                border: 1px solid #444 !important;
                                                border-color: #4444 !important;
                                                border-width: 1px !important;
                                                border-style: solid !important;
                                            }

                                            /* Outer border thicker (optional) */
                                            body table {
                                                border-width: 2px !important;
                                            }

                                            /* Header styling */
                                            body table thead th, body table.table-bordered th {
                                                background-color: #196aaf !important;
                                                color: #ffffff !important;
                                                font-weight: bold !important;
                                                text-align: center !important;
                                            }

                                            /* Cell padding */
                                            body table th,
                                            body table td {
                                                padding: 4px !important;
                                                color: #000 !important;
                                                vertical-align: middle !important;
                                            }

                                            /* Zebra striping (optional) */
                                            body table tbody tr:nth-child(even) {
                                                background-color: #f3f6fb !important;
                                            }

                                            /* Background color classes */
                                            .bg-green { background-color: #28a745 !important; color: #fff !important; }
                                            .bg-red { background-color: #dc3545 !important; color: #fff !important; }
                                            .bg-orange { background-color: #fd7e14 !important; color: #fff !important; }
                                            .bg-gray { background-color: #6c757d !important; color: #fff !important; }
                                        }
                                    </style>
                                `);

                $(win.document.body).find('table')
                  .addClass('compact')
                  .css('font-size', '9pt');

                setTimeout(function() {
                  win.print();
                }, 500);
              }
            }
          ]
        });
        setTimeout(function() {
          table.columns.adjust().draw();
        }, 200);
      } else {
        var dt = $table.DataTable();
        dt.columns.adjust().draw(false);
        if (dt.fixedHeader) {
          dt.fixedHeader.adjust();
        }
      }
    }

    $(document).on('click', '.viewAllBtn', function() {
      var documentType = $(this).data('documenttype');
      var modalBody = $('#modalDataContainer');
      modalBody.html('<div class="text-center p-4"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');
      var department_id = $('#department_id').val(); // will return array of selected values
      var project_id = $("#project_id option:selected").val();
      var is_critical = $("#is_critical option:selected").val();
      var project_category_id = $("#project_category_id option:selected").val();
      var start_date = $('#start_date').val();
      var end_date = $('#end_date').val();
      var project_districts_id = $('#project_districts_id').val();
      var national_priority = $('#national_priority').val();
      var infrastructure_type = $('#infrastructure_type').val();
      var monitoring_time = $('#monitoring_time').val();
      var project_priority = $('#project_priority').val();

      var committee_approval = $('#committee_approval').val();
      var mantri_approval = $('#mantri_approval').val();

      var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
      var budget_type = $('#budget_type').val();
      var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
      var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();
      var dpr_status = $('#dpr_status').val();
      var technical_sanction = $('#technical_sanction').val();
      var administrative_sanction = $('#administrative_sanction').val();
      var tender_published = $('#tender_published').val();
      var technical_evaluation = $('#technical_evaluation').val();
      var financial_evaluation = $('#financial_evaluation').val();
      var financial_sanction = $('#financial_sanction').val();
      var loi_issued = $('#loi_issued').val();
      var agreement_signed = $('#agreement_signed').val();
      var work_order_issued = $('#work_order_issued').val();
      var project_plan = $('#project_plan').val();
      var cost_range = $('#cost_range').val();

      $.ajax({
        url: "<?php echo base_url('DMSystem/ajaxLoadDocumentviewall') ?>",
        type: 'POST',
        data: {
          document_type: documentType,

          department_id: department_id,
          project_id: project_id,
          project_category_id: project_category_id,
          is_critical: is_critical,
          start_date: start_date,
          end_date: end_date,
          project_districts_id: project_districts_id,
          national_priority: national_priority,
          infrastructure_type: infrastructure_type,
          monitoring_time: monitoring_time,
          project_priority: project_priority,
          committee_approval: committee_approval,
          mantri_approval: mantri_approval,
          switchValue: switchValue,
          budget_type: budget_type,
          sfc_efc_psc_type: sfc_efc_psc_type,
          sfc_efc_psc_approvals: sfc_efc_psc_approvals,
          dpr_status: dpr_status,
          technical_sanction: technical_sanction,
          administrative_sanction: administrative_sanction,
          tender_published: tender_published,
          technical_evaluation: technical_evaluation,
          financial_evaluation: financial_evaluation,
          financial_sanction: financial_sanction,
          loi_issued: loi_issued,
          agreement_signed: agreement_signed,
          work_order_issued: work_order_issued,
          project_plan: project_plan,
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
    // Example binding
    $(document).on('click', '.viewPhotosBtn', function() {
      var id = $(this).data('projectid');
      var title_label = $(this).data('title_label');
      loadPhotosAjax(id, title_label);
    });

    // Example: if you load gallery by AJAX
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


    function funcdingAgenciesData(whichpopup, projectCategoryId) {
      loader(1);
      var agency_id = '';
      var department_id = $('#department_id').val();
      var is_critical = $('#is_critical').val();
      var start_date = $('#start_date').val();
      var end_date = $('#end_date').val();
      var project_category = $('#project_category_id').val();
      var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
      var committee_approval = $('#committee_approval').val();
      var mantri_approval = $('#mantri_approval').val();
      var budget_type = $('#budget_type').val();
      var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
      var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();
      var dpr_status = $('#dpr_status').val();
      var technical_sanction = $('#technical_sanction').val();
      var administrative_sanction = $('#administrative_sanction').val();
      var tender_published = $('#tender_published').val();
      var technical_evaluation = $('#technical_evaluation').val();
      var financial_evaluation = $('#financial_evaluation').val();
      var financial_sanction = $('#financial_sanction').val();
      var loi_issued = $('#loi_issued').val();
      var agreement_signed = $('#agreement_signed').val();
      var work_order_issued = $('#work_order_issued').val();
      var project_plan = $('#project_plan').val();
      var cost_range = $('#cost_range').val();
      var project_id = $("#project_id option:selected").val();
      if (projectCategoryId != '') {
        agency_id = projectCategoryId;
      }

      let headingPopup = "Funding Agency Data";

      $.ajax({
        type: "POST",
        url: "<?php echo base_url('CMdashboardAjax/funcdingAgenciesData') ?>",
        data: {
          department_id: department_id,
          project_id: project_id,
          is_critical: is_critical,
          start_date: start_date,
          end_date: end_date,
          whichpopup: whichpopup,
          project_category: project_category,
          agency_id: agency_id,
          committee_approval: committee_approval,
          mantri_approval: mantri_approval,
          budget_type: budget_type,
          sfc_efc_psc_type: sfc_efc_psc_type,
          sfc_efc_psc_approvals: sfc_efc_psc_approvals,
          dpr_status: dpr_status,
          technical_sanction: technical_sanction,
          administrative_sanction: administrative_sanction,
          tender_published: tender_published,
          technical_evaluation: technical_evaluation,
          financial_evaluation: financial_evaluation,
          financial_sanction: financial_sanction,
          loi_issued: loi_issued,
          agreement_signed: agreement_signed,
          work_order_issued: work_order_issued,
          project_plan: project_plan,
          cost_range: cost_range,
          switchValue: switchValue
        },
        success: function(response) {
          loader(0);
          $('#listingModal .modal-body').html(response); // Insert response in modal body
          $('#headingpopup').html(headingPopup);
          $('#listingModal').modal('show'); // Show modal
          var $popupTable = $('.PopupTableBasicDetails');
          // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
          //     searching: true
          // }));
          let filenameExport = "BasicDetails";
          if (whichpopup != '') {
            filenameExport = whichpopup;
          }
          $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            searching: true,
            dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
            initComplete: function() {
              $("div.Export-Excel").html(
                '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableBasicDetailsTbl", "' + filenameExport + '")\'>' +
                '<i class="fa fa-file-excel"></i> Export Excel</button>'
              );
            }
          }));
        }
      });
    }
    var baseUrl = "<?= base_url() ?>";

    function myMap(kmlArray = [], photos = []) {
      var maptilerKey = "<?= MAPKEY_MAPTILER ?>";
      if (window.map) {
        window.map.remove();
        window.map = null;
      }
      var container = L.DomUtil.get("googleMap");
      if (container != null) {
        container._leaflet_id = null;
      }
      window.map = L.map("googleMap", {
        center: [23.1829, 75.7682],
        zoom: 12,
        scrollWheelZoom: true,
        dragging: true,
        doubleClickZoom: true,
        boxZoom: true,
        keyboard: true
      });
      L.tileLayer("https://api.maptiler.com/maps/hybrid/{z}/{x}/{y}.jpg?key=" + maptilerKey, {
        tileSize: 256,
        crossOrigin: true
      }).addTo(map);

      var allBounds = L.latLngBounds();



      if (photos && photos.length > 0) {
        photos.forEach(function(loc) {
          var lat = parseFloat(loc.photo_latitude);
          var lng = parseFloat(loc.photo_longitude);
          if (isValidLatLng(lat, lng)) {

            var cameraIcon = L.icon({
              iconUrl: '<?= base_url("assets/images/camera.png") ?>',
              iconSize: [42, 42],
              iconAnchor: [16, 32],
              popupAnchor: [0, -32]
            });

            var marker = L.marker([lat, lng], {
              icon: cameraIcon
            }).addTo(map);
            var baseName = loc.photo_name.substring(0, loc.photo_name.lastIndexOf("."));
            var img_url = '<?= base_url("uploads/location_document/") ?>' + baseName + '.webp';

            marker.bindPopup("<a href='" + img_url + "' target='_blank' ><img src='" + img_url + "'  /></a> <br/>Image Name :" + loc.photo_title + "<br/> Created By:" + loc.createdByName + "<br/> Created On :" + loc.createdDate + "<br/> <b><a  href='javascript:void(0);' onclick='getprojectListAjax(" + loc.project_id + ")'>" + loc.project_title + "</a></b>");
            marker.bindTooltip(loc.project_title || "");
            allBounds.extend([lat, lng]);
          }
        });
        if (allBounds.isValid()) {
          map.fitBounds(allBounds);
        } else {
          console.warn("No valid coordinates found. Bounds skipped.");
        }
      }

      // var allBounds = L.latLngBounds();
      // console.log(kmlArray,' check final data here')
      var overlays = {};
      kmlArray.forEach(function(kmlData, i) {
        var url = baseUrl + 'uploads/location_document/' + kmlData.location_data;
        // if (kmlData.location_data.toLowerCase().endsWith('.kmz')) {
        //     track = new L.KMZ(url, { async: true });
        // } else {
        //     track = new L.KML(url, { async: true });
        // }
        var track = new L.KML(url, {
          async: true
        });
        track.on("loaded", function(e) {
          var kmlName = track.options.name || url.split('/').pop();
          overlays[kmlName] = track;
          window.kmlLayers[kmlData.id] = track;
          track.eachLayer(function(layer) {
            layer.on("dblclick", function(ev) {
              window.map.setView(ev.latlng, window.map.getZoom() + 4);
            });
            var name = kmlData.project_title;
            if (name != '') {
              var popupContent = "<b><a  href='javascript:void(0);' onclick='getprojectListAjax(" + kmlData.project_id + ")'>" + name + "</a></b>";
              layer.bindPopup(popupContent);
              layer.bindTooltip(name, {
                direction: "top"
              });
            }
            if (layer.getBounds) {
              allBounds.extend(layer.getBounds());
            } else if (layer.getLatLng) {
              allBounds.extend(layer.getLatLng());
            }
          });
        });
        window.map.addLayer(track);
      });
      window.layerControl = L.control.layers(null, overlays, {
        collapsed: false
      }).addTo(window.map);
    }
  </script>
  <script>
    $(document).on('click', '#projectMonitoringListZoomBtn', function() {
      $('#departmentWiseTable').toggleClass('zoom-fullscreen');
      $('body').toggleClass('no-scroll');
      // Toggle icon + text
      const isZoomed = $('#departmentWiseTable').hasClass('zoom-fullscreen');
      if (isZoomed) {
        $('#projectMonitoringListZoomIcon')
          .removeClass('fa-expand')
          .addClass('fa-compress');
        $(this).find('.btn-text').text('Exit Full Screen');
      } else {
        $('#projectMonitoringListZoomIcon')
          .removeClass('fa-compress')
          .addClass('fa-expand');

        $(this).find('.btn-text').text('Full Screen');
      }
    });
  </script>
  <script src="<?= base_url('new_assets/js/xlsx.full.min.js'); ?>"></script>
  <script>
    function goBack() {
      window.history.back();
    }
  </script>
</body>

</html>