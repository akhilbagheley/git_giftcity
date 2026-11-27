<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>MAP | Ujjain Simhasth 2028</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php $this->load->view('common/dashhead'); ?>
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
</head>
<style>
  #layerToggleBtn {
    position: absolute;
    top: 60px;
    left: 10px;
    z-index: 1000;
    background: white;
    padding: 6px 12px;
    border: 1px solid #ccc;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
  }

  .leaflet-popup-content a>img {
    max-width: 100%;
    width: 100%;
    object-fit: scale-down;
    object-position: 50% 50%;
  }

</style>

<body class="mom-page">
  <?php $this->load->view('common/dashheader'); ?>
  <main>
    <div class="main-view-area zoom-section" id="projectMonitoringListZoomSection">
      <div class="page-header-view py-2 mb-3">
        <div class="container-fluid">
          <div class="page-top-title page-header m-0">
            <?php if ($this->uri->segment(3)) {
              $project_id = $this->uri->segment(3);
              if ($project_id != '' && decrypt($project_id) > 0) {
                $p_id = decrypt($project_id);
              } else {
                $p_id = '';
              }
            } else {
              $p_id = '';
            } ?>


            <h2>MAP </h2>
            <div class="btn-toolbar">
              <button class="btn check-uncheck">
                <label class="btn-check-toggle" id="Uncheck">
                  <input type="checkbox" class="unchecmapkall" value="1">View Site Photos
                </label>
              </button>
              <button type="button" onclick="downloadKlmZip()" class="btn btn-success">
                <i class="fa fa-download"></i> Download KML Zip
              </button>
              <button class="btn btn-info btn-sm " id="projectMonitoringListZoomBtn">
                <i class="fa fa-expand " id="projectMonitoringListZoomIcon"></i><span class="btn-text">Full Screen</span>
              </button>
            </div>
          </div>
        </div>
      </div>
      <div class="container-fluid">
        <div class="card shadow-none rounded-4 simastha-card ">
          <div class="card-body p-2 ">
            <div class="accordion filter-accordian dark-accordian-title" id="accordionSidebarCount">
              <a class="accordian-btn collapsed" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCount"
                aria-expanded="false" aria-controls="collapseFilterCount">
                <i class="fas fa-search"></i>
                <span>Filter</span>
              </a>
              <div id="collapseFilterCount" class="collapse" aria-labelledby="headingFilterCount"
                data-parent="#accordionSidebarCount">
                <div class="filter-accordian-content">
                  <div class="counter-dashboard-card form-layout form-group-label">
                    <div class="row">
                      <!-- ./col -->
                      <div class="col-lg-3 col-sm-4 col-12">
                        <div class="form-group">
                          <label for="select_District">Select District</label>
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
                    <div class="col-lg-3 col-sm-4 col-12">
                        <div class="form-group">
                          <label for="select_Department">Department/Agency</label>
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
                      <div class="col-lg-3 col-sm-4 col-12">
                        <div class="form-group">
                          <label for="project_category_id"><?= $this->lang->line('project_category') ?></label>
                          <select name="project_category_id" id="project_category_id" class="form-control">
                            <option value="">--Select--</option>
                            <?php
                            if (!empty($CategoryListArr)) {
                              foreach ($CategoryListArr as $cateVal) { ?>
                                <option value="<?= $cateVal->project_category_id; ?>"
                                  data-id="<?= encrypt($cateVal->project_category_id) ?>">
                                  <?= $cateVal->category_name; ?></option>
                            <?php }
                            } ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-3 col-sm-4 col-12 ">
                        <div class="form-group">
                          <label for="committee_approval">Divisional Committee Approval</label>
                          <select name="division_committee_approval" id="division_committee_approval" class="form-control">
                            <option value="">--Select--</option>
                            <option value="1">Completed</option>
                            <option value="2">Pending</option>
                            <option value="3">Not Required</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-3 col-sm-4 col-12 ">
                        <div class="form-group">
                          <label for="committee_approval">CS Committee Approved</label>
                          <select name="committee_approval" id="committee_approval" class="form-control">
                            <option value="">--Select--</option>
                            <option value="1">Yes</option>
                            <option value="2">Pending</option>
                            <option value="3">Not Required</option>

                          </select>
                        </div>
                      </div>
                      <!-- ./col -->
                      <!-- ./col -->
                      <div class="col-lg-3 col-sm-4 col-12 ">
                        <div class="form-group">
                          <label for="mantri_approval">Mantri Parishad Approved</label>
                          <select name="mantri_approval" id="mantri_approval" class="form-control">
                            <option value="">--Select--</option>
                            <option value="1">Yes</option>
                            <option value="2">Pending</option>
                            <option value="3">Not Required</option>
                          </select>
                        </div>
                      </div>
                      <!-- ./col -->

                      <!-- ./col -->
                      <div class="col-lg-3 col-sm-4 col-12 cm-dashboard-layout ">
                        <div class="cm_data_filter mt-4 pt-1">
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
                      <div class="col-lg-3 col-sm-4 col-12 ">
                        <div class="form-group">
                          <label for="work_order_issued">Work Order Issued</label>
                          <select name="work_order_issued" id="work_order_issued" class="form-control lastUpdatedFilters">
                            <option value="">--Select--</option>
                            <option value="1">Issued</option>
                            <option value="0">Pending</option>
                          </select>
                        </div>
                      </div>

                      <!-- ./col -->
                      <div class="col-lg-3 col-sm-4 col-12 ">
                        <div class="form-group">
                          <label for="sfc_efc_psc_type">SFC/EFC/PSC Type</label>
                          <select name="sfc_efc_psc_type" id="sfc_efc_psc_type" class="form-control lastUpdatedFilters">
                            <option value="">--Select--</option>
                            <option value="SFC">SFC</option>
                            <option value="PSC">PSC</option>
                            <option value="EFC">EFC</option>>
                          </select>
                        </div>
                      </div>
                      <!-- ./col -->
                      <div class="col-lg-3 col-sm-4 col-12 ">
                        <div class="form-group">
                          <label for="sfc_efc_psc_approvals">SFC/EFC/PSC Status</label>
                          <select name="sfc_efc_psc_approvals" id="sfc_efc_psc_approvals" class="form-control lastUpdatedFilters">
                            <option value="">--Select--</option>
                            <option value="1">Completed</option>
                            <option value="2">Pending</option>
                            <option value="3">Not Required</option>
                          </select>
                        </div>
                      </div>
                      <!-- ./col -->
                    </div>
                  </div>
                </div>
                <i class="fas fa-filter float-right" onclick="location.reload();" style="cursor:pointer;" title="Clear Filter"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="main-body-content map-view-area">
        <div class="map-app">
          <aside id="map-sidebar" class="map-sidebar-view custom_scrollbar">
            <div class="search__wrapper__area d-none">
              <div class="input-group search-wrapper-box">
                <input type="text" class="form-control" placeholder="Search..." id="searchInput">
                <div class="input-group-append">
                  <button class="btn btn-default" type="submit" id="searchBtn">
                    <i class="fas fa-search"></i>
                  </button>
                </div>
              </div>
            </div>
            <h2 class="sidebar-title mb-0">Projects Layers</h2>
            <div class="sidebar" id="projectDataListFOrFilterAjax">
              <div class="check-uncheck">
                <label id="Uncheck">
                  <input type="checkbox" class="uncheckall"> Check All
                </label>
              </div>
              <div class="map-layer-check">
                <ul class="tree-menu" id="projectKmlLayers">
                  <?php if (isset($nestedDataArray) && !empty($nestedDataArray)) {
                    foreach ($nestedDataArray as $Dkey => $district) { ?>

                      <li class="has-children open firstDistrictcheckedbox district-wise">
                        <div class="checkbox-label">
                          <input type="checkbox" class=" checkboxStatus districtIDs" name="districtID" value="<?= $district['district_id'] ?>" /> <span class="label-text"><?= $district['district_name'] ?></span>
                          <i class="fa fa-chevron-down toggle-icon"></i>
                        </div>
                        <?php if (isset($district['agencies']) && !empty($district['agencies'])) {
                          foreach ($district['agencies'] as $Akey => $agency) { ?>
                            <ul class="submenu-agency">
                              <li class="has-children open firstAgencycheckedbox department-wise-list">
                                <div class="checkbox-label">
                                  <input type="checkbox" class=" checkboxStatus agencyIDs" name="agencyID" value="<?= $agency['agency_id'] ?>" /> <span class="label-text"><?= $agency['agency_name'] ?></span>
                                  <i class="fa fa-chevron-down toggle-icon"></i>
                                </div>
                                <?php if (isset($agency['projects']) && !empty($agency['projects'])) {
                                  foreach ($agency['projects'] as $pkey => $project) { ?>
                                    <ul class="submenu-agency submenu-project-name">
                                      <li class="has-children firstProjectcheckedbox project-wise-list">
                                        <div class="checkbox-label" title="<?= $project['project_title'] ?>"><input type="checkbox" class=" checkboxStatus projectIDs" name="projectID" value="<?= $project['project_id'] ?>" /> <span class="label-text"><?= $project['project_title'] ?></span>
                                          <i class="fa fa-chevron-right toggle-icon"></i>
                                        </div>
                                        <?php if (isset($project['project_kmlData']) && !empty($project['project_kmlData'])) {
                                          foreach ($project['project_kmlData'] as $kkey => $kmlData) { ?>
                                            <ul class="map-submenu">
                                              <li class="kml-wise-list">
                                                <div class="checkbox-label"><input id="checkbox-<?= $kmlData->id ?>" type="checkbox" class=" checkboxStatus kmlIDs" name="kmlID" value="<?= $kmlData->id ?>" />
                                                  <span class="label-text"><?= (trim($kmlData->name) != '') ? $kmlData->name : 'No name added to this KML.' ?></span>
                                                </div>
                                              </li>
                                            </ul>
                                        <?php  }
                                        } ?>
                                      </li>
                                    </ul>
                                <?php  }
                                } ?>
                              </li>
                            </ul>
                        <?php  }
                        } ?>
                      </li>
                  <?php }
                  } ?>
                </ul>
              </div>

              <?php if (isset($defaultKmlArray) && !empty($defaultKmlArray)) { ?>
                <div class="default-laye-sec" id="allCategorySection">
                  <h2 class="default-layer-btn" id="toggle-default-layer"><i class="fas fa-layer-group"></i>Default Layer</h2>
                  <div class="bottom-default-panel" id="defautl-panel-view">
                    <div class="header-title-panel">
                      <h4 class="panel-title">Default Layer </h4>
                      <span class="close-panel" id="close-default-layer"><i class="fas fa-times"></i></span>
                    </div>
                    <div class="check-uncheck">
                      <label id="Uncheck">
                        <input type="checkbox" class="uncheckallCategory"> Check All
                      </label>
                    </div>
                    <?php foreach ($defaultKmlArray as $dkey => $defaultkml) { ?>
                      <ul class="tree-menu custom_scrollbar default-layer-tree">
                        <li class="has-children open district-wise firstCategorycheckedbox">
                          <div class="checkbox-label">
                            <input type="checkbox" class="checkboxStatus categoryIDs" name="categoryID" value="<?= $defaultkml->kml_category_id ?>"><span class="label-text"> <?= ucfirst($defaultkml->category_name) ?></span>
                            <i class="fa fa-chevron-down toggle-icon"></i>
                          </div>
                          <?php if (isset($defaultkml->defaultKml) && !empty($defaultkml->defaultKml)) { ?>
                            <ul class="submenu-agency">
                              <?php foreach ($defaultkml->defaultKml as $kKey => $kml) { ?>
                                <li class="category-kml-wise-list">
                                  <div class="checkbox-label">
                                    <input type="checkbox" class="checkboxStatus categoryKmlIDs" name="kmlID" value="<?= $kml->id ?>"> <span class="label-text"><?= ucfirst($kml->name) ?></span>
                                  </div>
                                </li>
                              <?php } ?>
                            </ul>
                          <?php } ?>
                        </li>
                      </ul>
                    <?php } ?>
                  </div>
                </div>
              <?php } ?>
            </div>
          </aside>
          <div id="googleMap" class="map-view-area w-100">
            <button id="togglemap-sidebar" class="panel-btn"><i class="fas fa-arrow-left"></i>Close Panel</button>
          </div>
        </div>
      </div>
    </div>
  </main>
  <!-- Basic Details Popu-->
  <div id="listingModal" class="modal fade simastha-modal" role="dialog">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="headingpopup">Total Department</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>

        </div>
        <div class="modal-body">
          <div class="grid-view-tbl table-responsive mobile-table-view" id="MapdataId">
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- end Basic Details Popup-->
  <!-- JAVASCRIPT -->
  <?php $this->load->view('common/dashfoot'); ?>
  <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
  <!-- KML plugin -->
  <!-- DataTables JS -->
  <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
  <!-- DataTables Buttons extension -->
  <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>

  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet-plugins/3.0.0/layer/vector/KML.js"></script>
  <script src="https://unpkg.com/leaflet-kmz@latest/dist/leaflet-kmz.js"></script>

  <script>
    $(document).on('click', '.viewAllRemarkBtn', function() {
      let projectId = $(this).data('projectid');
      let titleLabel = $(this).data('title_label');
      $('#page-loader').fadeIn();
      // Set modal title
      $('#dynamicModal .modal-title').text(titleLabel);
      $.ajax({
        url: '<?= base_url("ProjectListingAjax/ajaxGetProjectRemarks") ?>', // Controller function
        type: "POST",
        data: {
          project_id: projectId
        },
        dataType: "html",
        success: function(response) {
          $('#dynamicModal .modal-body').html(response);
          $('#page-loader').fadeOut('slow');
        },
        error: function() {
          $('#dynamicModal .modal-body').html('<p class="text-danger">Error loading remarks.</p>');
          $('#page-loader').fadeOut('slow');
        }
      });
    });

    function initProjectLightbox() {
      try {
        if (window.projectPhotosLightbox && typeof window.projectPhotosLightbox.destroy === 'function') {
          window.projectPhotosLightbox.destroy();
        }
      } catch (e) {
        console.warn(e);
      }

      window.projectPhotosLightbox = GLightbox({
        selector: '.glightbox'
      });
    }

    function loadPhotosAjax(projectId, title_label) {
      $('#dynamicModal .modal-body').html('Loading...');
      $('#dynamicModal').modal('show');
      const modalContentLabel = title_label;
      $('#dynamicModalLabel').html(modalContentLabel);

      $.post('<?= base_url("ProjectListingAjax/ajaxGetProjectPhotos") ?>', {
        project_id: projectId
      }, function(response) {
        $('#dynamicModal .modal-body').html(response);
        initProjectLightbox();
      }, 'html').fail(function() {
        $('#dynamicModal .modal-body').html('<p class="text-danger">Error loading photos</p>');
      });
    }

    $(document).on('click', '.viewPhotosBtn', function() {
      var id = $(this).data('projectid');
      var title_label = $(this).data('title_label');
      loadPhotosAjax(id, title_label);
    });

    $(function() {
      initProjectLightbox();
    });

    $(document).on('click', '.dynamicModalClose', function() {
      $('#dynamicModal').modal('hide');
    });

    $(document).on('hidden.bs.modal', '.modal', function() {
      if ($('.modal:visible').length) {
        $('body').addClass('modal-open');
      }
    });
  </script>


  <script>
    $(document).ready(function() {
      var project_id = '<?= $p_id ?>';
      if (project_id != '') {
        $('.projectIDs:checkbox').each(function() {
          if ($(this).val() === project_id) {
            console.log(project_id, ' project id')
            $(this).trigger('click')
          }
        });
      }
      var lightbox = GLightbox({
        selector: '.glightbox-profile'
      });
      //  Project Monitoring List
      $('#projectMonitoringListZoomBtn').on('click', function() {
        $('#projectMonitoringListZoomSection').toggleClass('fullscreen');
        $('#projectMonitoringListZoomIcon').toggleClass('fa-expand fa-compress');
      });

    });
  </script>
  <script>
    var baseUrl = '<?= base_url() ?>';
    window.kmlLayers = {};
    $(document).ready(function() {
      var kmlArray = '<?= ($kmlLocationData) ?>';
      myMap(JSON.parse(kmlArray));
    })

    function isValidLatLng(lat, lng) {
      return (
        typeof lat === "number" &&
        typeof lng === "number" &&
        !isNaN(lat) && !isNaN(lng) &&
        lat >= -90 && lat <= 90 &&
        lng >= -180 && lng <= 180
      );
    }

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

    $(document).on('click', '.viewManpowerBtn', function() {
      $('#page-loader').fadeIn();
      const projectId = $(this).data('projectid');
      const modalContentLabel = $(this).data('title_label');

      $('#dynamicModalLabel').html(modalContentLabel);
      $('#dynamicModalContent').html('Loading data...');

      $.ajax({
        url: '<?= base_url("ProjectListingAjax/ajaxGetManpowerData") ?>',
        type: 'POST',
        data: {
          project_id: projectId
        },
        success: function(response) {
          $('#dynamicModalContent').html(response);
          $('#page-loader').fadeOut('slow');
        },
        error: function() {
          $('#dynamicModalContent').html('<p class="text-danger">Error loading data. Please try again.</p>');
          $('#page-loader').fadeOut('slow');
        }
      });
    });

    $(document).on('click', '.viewDesignDrawingBtn', function() {
      let projectId = $(this).data('projectid');
      let ddStatus = $(this).data('ddstatustype');
      let titleLabel = $(this).data('title_label');
      $('#page-loader').fadeIn();
      // Set modal title
      $('#dynamicModal .modal-title').text(titleLabel);
      $.ajax({
        url: '<?= base_url("ProjectListingAjax/ajaxGetProjectDesignDrawing") ?>', // Controller function
        type: "POST",
        data: {
          project_id: projectId,
          ddStatus: ddStatus,
        },
        dataType: "html",
        success: function(response) {
          $('#dynamicModal .modal-body').html(response);
          $('#page-loader').fadeOut('slow');
        },
        error: function() {
          $('#dynamicModal .modal-body').html('<p class="text-danger">Error loading Design & Drawing.</p>');
          $('#page-loader').fadeOut('slow');
        }
      });
    });

    function getprojectListAjax(project_id) {
      loader(1)
      $.ajax({
        type: "POST",
        url: "<?php echo base_url('Master/getMonitoringListingTable'); ?>",
        data: {
          project_id: project_id,
          pageSize: 50
        },
        success: function(response) {
          loader(0);
          $('#listingModal .modal-body').find('#MapdataId').html(response); // Insert response in modal body
          $('#headingpopup').html('KML Project');
          $('#listingModal').modal('show'); // Show modal
          var $popupTable = $('#monitoringListingTable');

          $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            searching: true,
            dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
            initComplete: function() {
              $("div.Export-Excel").html(
                '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableBasicDetailsTbl", "KMLData")\'>' +
                '<i class="fa fa-file-excel"></i> Export Excel</button>'
              );
            }
          }));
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


    $(document).on('change', '.checkboxStatus', function() {
      if ($(this).is(':checked')) {
        $(this).closest(".checkbox-label").parent().find("input.checkboxStatus").prop("checked", true);
        $(this).parents(".firstDistrictcheckedbox").find("input.checkboxStatus").first().prop("checked", true);
        $(this).parents(".firstAgencycheckedbox").find("input.checkboxStatus").first().prop("checked", true);
        $(this).parents(".firstProjectcheckedbox").find("input.checkboxStatus").first().prop("checked", true);
        $(this).parents(".firstCategorycheckedbox").find("input.checkboxStatus").first().prop("checked", true);
      } else {
        $(this).closest(".checkbox-label").parent().find("input.checkboxStatus").prop("checked", false);
      }
      updateMapKml();
    });

    function updateMapKml() {
      var districtIDs = [];
      var agencyIDs = [];
      var projectIDs = [];
      var kmlIDs = [];
      var category_IDs = [];
      var category_Kml_IDs = [];
      var checkPhotos = 0;
      var getdistrictCheckBoxes = $('#map-sidebar').find('.districtIDs');
      var getagencyCheckBoxes = $('#map-sidebar').find('.agencyIDs');
      var getprojectCheckBoxes = $('#map-sidebar').find('.projectIDs');
      var getkmlCheckBoxes = $('#map-sidebar').find('.kmlIDs');
      var getCategoryCheckBoxes = $('#map-sidebar').find('.categoryIDs');
      var getCategoryKMLCheckBoxes = $('#map-sidebar').find('.categoryKmlIDs');


      var project_category_id = $("#project_category_id option:selected").val();
      var division_committee_approval = $('#division_committee_approval').val();
      var committee_approval = $('#committee_approval').val();
      var mantri_approval = $('#mantri_approval').val();

      var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
      var work_order_issued = $('#work_order_issued').val();

      var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
      var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();

      var department_id= $('#department_id').val();
      var project_districts_id= $('#project_districts_id').val();


      if ($('.unchecmapkall').is(':checked')) {
        checkPhotos = $('.unchecmapkall').val();
      }

      $.each(getdistrictCheckBoxes, function(i, dcheckbox) {
        if ($(dcheckbox).is(':checked')) {
          districtIDs.push($(dcheckbox).val());
        }
      })

      $.each(getagencyCheckBoxes, function(i, acheckbox) {
        if ($(acheckbox).is(':checked')) {
          agencyIDs.push($(acheckbox).val());
        }
      })

      $.each(getprojectCheckBoxes, function(i, pcheckbox) {
        if ($(pcheckbox).is(':checked')) {
          projectIDs.push($(pcheckbox).val());
        }
      })

      $.each(getkmlCheckBoxes, function(i, kcheckbox) {
        if ($(kcheckbox).is(':checked')) {
          kmlIDs.push($(kcheckbox).val());
        }
      })

      $.each(getCategoryCheckBoxes, function(i, kcheckbox) {
        if ($(kcheckbox).is(':checked')) {
          category_IDs.push($(kcheckbox).val());
        }
      })

      $.each(getCategoryKMLCheckBoxes, function(i, kcheckbox) {
        if ($(kcheckbox).is(':checked')) {
          category_Kml_IDs.push($(kcheckbox).val());
        }
      })

      loader(1);
      $.ajax({
        type: "POST",
        url: "<?php echo base_url('Map/getFilteredKmlDaTa'); ?>",
        data: {
          districtIDs: districtIDs,
          agencyIDs: agencyIDs,
          projectIDs: projectIDs,
          kmlIDs: kmlIDs,
          category_IDs: category_IDs,
          category_Kml_IDs: category_Kml_IDs,
          checkPhotos: checkPhotos,
          project_category_id: project_category_id,
          division_committee_approval: division_committee_approval,
          committee_approval: committee_approval,
          mantri_approval: mantri_approval,
          switchValue: switchValue,
          sfc_efc_psc_type: sfc_efc_psc_type,
          sfc_efc_psc_approvals: sfc_efc_psc_approvals,
          work_order_issued: work_order_issued,
          department_id:department_id,
          project_districts_id:project_districts_id
        },
        success: function(response) {
          loader(0);
          var res = JSON.parse(response);
          console.log(res)
          myMap(JSON.parse(res.kmlLocationData), JSON.parse(res.photoLocationData));
        }
      })
    }
  </script>

  <script>
    $("#togglemap-sidebar").on("click", function () {
      alert('test');
      setTimeout(() => {
            myMap();
      }, 500);
        // myMap();
    });
    $(function() {
      let isOpen = true; // Sidebar open by default
      $("#togglemap-sidebar").on("click", function() {
        $("#map-sidebar").toggleClass("map-sidebar-collapsed");
        isOpen = !isOpen;
        if (isOpen) {
          $(this).html('<i class="fas fa-arrow-left"></i> Close Panel');
        } else {
          $(this).html('<i class="fas fa-arrow-right"></i> Open Panel');
        }
      });
      // Toggle submenu on icon click
      $(document).on("click", ".has-children > .checkbox-label", function(e) {
        // If the click target is the checkbox, do nothing and allow normal selection/unselection
        if ($(e.target).is("input[type='checkbox']")) {
          return;
        }

        e.preventDefault();
        e.stopPropagation();

        const parentLi = $(this).closest(".has-children");
        parentLi.toggleClass("open");

        const icon = $(this).find(".toggle-icon");
        if (parentLi.hasClass("open")) {
          icon.removeClass("fa-chevron-right").addClass("fa-chevron-down");
        } else {
          icon.removeClass("fa-chevron-down").addClass("fa-chevron-right");
        }
      });


      // Toggle default layer panel
      $("#toggle-default-layer").on("click", function() {
        $("#defautl-panel-view").toggleClass("open");
      });

      $("#close-default-layer").on("click", function() {
        $("#defautl-panel-view").removeClass("open");
      });

    });

    $(document).on('click', '.uncheckall', function() {
      if ($(this).is(':checked')) {
        $(this).parents('#Uncheck').html('Uncheck All<input type="checkbox" class="uncheckall" checked>');
        $('#projectKmlLayers').find(".checkboxStatus").prop("checked", true);

      } else {
        $(this).parents('#Uncheck').html('Check All<input type="checkbox" class="uncheckall">');
        $('#projectKmlLayers').find(".checkboxStatus").prop("checked", false);
      }
      updateMapKml();
    })

    $(document).on('click', '.unchecmapkall', function() {
      if ($(this).is(':checked')) {
        $(this).parents('#Uncheck').html('Uncheck Site Photos<input type="checkbox" class="unchecmapkall" value="1" checked>');
        // $(".checkboxStatus").prop("checked", true);
      } else {
        $(this).parents('#Uncheck').html('View Site Photos<input type="checkbox" class="unchecmapkall" value="1">');
        // $(".checkboxStatus").prop("checked", false);
      }
      updateMapKml();
    })

    $(document).on('click', '.uncheckallCategory', function() {
      if ($(this).is(':checked')) {
        $(this).parents('#Uncheck').html('Uncheck All<input type="checkbox" class="uncheckallCategory" checked>');
        $('#allCategorySection').find(".checkboxStatus").prop("checked", true);

      } else {
        $(this).parents('#Uncheck').html('Check All<input type="checkbox" class="uncheckallCategory">');
        $('#allCategorySection').find(".checkboxStatus").prop("checked", false);
      }
      updateMapKml();
    })
    $(document).on('click', '.kml-wise-list', function() {
      var kmlID = $(this).find('.kmlIDs').val();
      if ($(this).find('.kmlIDs').is(':checked')) {
        var kmlId = $(this).find('.kmlIDs').val();
        zoomToKML(kmlId);
      }
    })

    $(document).on('click', '.category-kml-wise-list', function() {
      var kmlID = $(this).find('.categoryKmlIDs').val();
      if ($(this).find('.categoryKmlIDs').is(':checked')) {
        var kmlId = $(this).find('.categoryKmlIDs').val();
        zoomToKML(kmlId);
      }
    })

    function zoomToKML(kmlId) {
      console.log(kmlId, ' kmlId')
      let track = window.kmlLayers[parseInt(kmlId)];
      if (track) {
        let bounds = L.latLngBounds();
        track.eachLayer(function(layer) {
          if (layer.getBounds) {
            bounds.extend(layer.getBounds());
          } else if (layer.getLatLng) {
            bounds.extend(layer.getLatLng());
          }
        });
        if (bounds.isValid()) {
          console.log("Zooming to bounds", bounds);
          window.map.fitBounds(bounds);
        }
      } else {
        console.warn("KML not ready yet for id:", kmlId);
      }
    }

    $(document).on('change', 'input[name="switchGroup1"]', function() {
      let switchValue = $('input[name="switchGroup1"]:checked').attr('value');
      console.log('Selected ID:', switchValue);
      loadAjaxData(dept = '')
    });

    $(document).on('change', '#committee_approval,#project_category_id,#division_committee_approval,#mantri_approval,#work_order_issued,#sfc_efc_psc_type,#sfc_efc_psc_approvals,#department_id,#project_districts_id', function() {
      loadAjaxData();
    });

    function loadAjaxData(dept = '') {
      loader(1);
      var project_category_id = $("#project_category_id option:selected").val();
      var division_committee_approval = $('#division_committee_approval').val();
      var committee_approval = $('#committee_approval').val();
      var mantri_approval = $('#mantri_approval').val();
      var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
      var work_order_issued = $('#work_order_issued').val();
      var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
      var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();

      var department_id= $('#department_id').val();
      var project_districts_id= $('#project_districts_id').val();

      $.ajax({
        type: "POST",
        url: "<?php echo base_url('Map/indexfiletrAjaxData'); ?>",
        data: {
          project_category_id: project_category_id,
          division_committee_approval: division_committee_approval,
          committee_approval: committee_approval,
          mantri_approval: mantri_approval,
          switchValue: switchValue,
          sfc_efc_psc_type: sfc_efc_psc_type,
          sfc_efc_psc_approvals: sfc_efc_psc_approvals,
          work_order_issued: work_order_issued,
          department_id:department_id,
          project_districts_id:project_districts_id
        },
        success: function(response) {
          var res = JSON.parse(response);
          loader(0);
          if (res.status == 1) {
            $('#projectDataListFOrFilterAjax').html(res.projectListHtml);
          } else {
            console.log('check the function')
          }
        }
      });
    }
  </script>

  <!-- ajax for download zip -->
  <script>
    function downloadKlmZip() {
      loader(1);

      // 1. Collect your variables
      var project_category_id = $("#project_category_id option:selected").val();
      var division_committee_approval = $('#division_committee_approval').val();
      var committee_approval = $('#committee_approval').val();
      var mantri_approval = $('#mantri_approval').val();
      var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
      var work_order_issued = $('#work_order_issued').val();

      $.ajax({
        type: "POST",
        url: "<?php echo base_url('Map/downloadKmlZip'); ?>",
        data: {
          project_category_id: project_category_id,
          division_committee_approval: division_committee_approval,
          committee_approval: committee_approval,
          mantri_approval: mantri_approval,
          switchValue: switchValue,
          work_order_issued: work_order_issued
        },
        xhrFields: {
          responseType: 'blob'
        },
        success: function(blob, status, xhr) {
          loader(0);

          var contentType = xhr.getResponseHeader('content-type');
          if (contentType && contentType.indexOf('application/zip') !== -1) {

            var url = window.URL.createObjectURL(blob);
            var a = document.createElement('a');
            a.href = url;
            a.download = "KML_Export_" + new Date().getTime() + ".zip";
            document.body.appendChild(a);
            a.click();

            setTimeout(function() {
              window.URL.revokeObjectURL(url);
              document.body.removeChild(a);
            }, 100);

          } else {
            alert("No KML files found or server error occurred.");
          }
        },
        error: function(xhr, status, error) {
          loader(0);
          console.error("Download Error:", error);
          alert("An error occurred while generating the ZIP file.");
        }
      });
    }
  </script>


</body>

</html>