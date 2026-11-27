<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>MAP | <?= $this->lang->line('project_name_tittle'); ?><</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/dashhead'); ?>
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
    <link rel="stylesheet" href="<?= base_url('new_assets/css/leaflet.css'); ?>" />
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

    .map-status-pill {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 1000;
        display: none;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 6px;
        background: rgba(255, 255, 255, 0.95);
        color: #243044;
        border: 1px solid rgba(36, 48, 68, 0.12);
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.16);
        font-size: 13px;
        font-weight: 600;
    }

    .map-status-pill.is-visible {
        display: flex;
    }

    .map-status-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        border: 2px solid #2f80ed;
        border-top-color: transparent;
        animation: mapStatusSpin 0.8s linear infinite;
    }

    @keyframes mapStatusSpin {
        to {
            transform: rotate(360deg);
        }
    }

    .map-attr-tooltip {
        min-width: 190px;
        font-size: 12px;
        line-height: 1.35;
    }

    .map-attr-tooltip strong {
        display: block;
        margin-bottom: 4px;
        color: #14213d;
        font-size: 13px;
    }

    .map-attr-row {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        border-top: 1px solid rgba(20, 33, 61, 0.08);
        padding-top: 3px;
        margin-top: 3px;
    }

    .site-photo-popup {
        width: 270px;
    }

    .site-photo-tabs {
        display: flex;
        gap: 6px;
        margin-bottom: 8px;
    }

    .site-photo-tab {
        border: 1px solid #d7deea;
        background: #fff;
        color: #2a3650;
        border-radius: 5px;
        padding: 4px 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .site-photo-tab.active {
        background: #1f6feb;
        border-color: #1f6feb;
        color: #fff;
    }

    .site-photo-stage {
        position: relative;
        background: #eef2f7;
        border-radius: 6px;
        overflow: hidden;
        min-height: 155px;
    }

    .site-photo-stage img {
        display: block;
        width: 100%;
        height: 170px;
        object-fit: cover;
        cursor: pointer;
    }

    .site-photo-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 30px;
        height: 30px;
        border: 0;
        border-radius: 50%;
        background: rgba(15, 23, 42, 0.72);
        color: #fff;
        cursor: pointer;
    }

    .site-photo-arrow.prev {
        left: 8px;
    }

    .site-photo-arrow.next {
        right: 8px;
    }

    .site-photo-strip {
        display: flex;
        gap: 6px;
        overflow-x: auto;
        padding: 8px 0 2px;
        scroll-behavior: smooth;
    }

    .site-photo-thumb {
        flex: 0 0 54px;
        height: 42px;
        border: 2px solid transparent;
        border-radius: 5px;
        object-fit: cover;
        cursor: pointer;
    }

    .site-photo-thumb.active {
        border-color: #1f6feb;
    }

    .site-photo-meta {
        margin-top: 7px;
        font-size: 12px;
        color: #344054;
        line-height: 1.45;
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
                    <div id="googleMap" class="map-view-area">
                        <button id="togglemap-sidebar" class="panel-btn"><i class="fas fa-arrow-left"></i>Close Panel</button>
                        <div id="mapStatusPill" class="map-status-pill">
                            <span class="map-status-dot"></span>
                            <span id="mapStatusText">Updating map...</span>
                        </div>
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

    <script src="<?= base_url('new_assets/js/mapJs/leaflet.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/mapJs/KML.js'); ?>"></script>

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
        window.kmlLayerCache = {};
        window.photoMarkers = {};
        window.photoGalleryByProject = {};
        window.activeKmlIds = {};
        window.mapRequestXhr = null;
        window.mapRequestTimer = null;
        window.mapRequestSeq = 0;
        window.mapResponseCache = {};
        window.mapLayerControl = null;
        window.kmlLayerGroup = null;
        window.photoLayerGroup = null;
        window.mapRenderSeq = 0;
        window.mapRenderTimer = null;
        window.mapFitBoundsTimer = null;
        window.cameraIcon = null;
        window.isBulkCheckingMapLayers = false;
        window.baseMapLayer = null;
        window.baseMapFallbackTimer = null;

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

        function setMapBusy(isBusy, text) {
            $('#mapStatusText').text(text || 'Updating map...');
            $('#mapStatusPill').toggleClass('is-visible', !!isBusy);
        }

        function escapeHtml(value) {
            return $('<div>').text(value || '').html();
        }

        function getPhotoUrl(photo) {
            var photoName = photo && photo.photo_name ? photo.photo_name : '';
            var dotIndex = photoName.lastIndexOf(".");
            var baseName = dotIndex > -1 ? photoName.substring(0, dotIndex) : photoName;
            return '<?= base_url("uploads/location_document/") ?>' + baseName + '.webp';
        }

        function buildKmlTooltip(kmlData) {
            var title = kmlData.project_title || kmlData.name || 'KML Layer';
            return '<div class="map-attr-tooltip">' +
                '<strong>' + escapeHtml(title) + '</strong>' +
                '<div class="map-attr-row"><span>KML</span><b>' + escapeHtml(kmlData.name || 'No name') + '</b></div>' +
                '<div class="map-attr-row"><span>Project ID</span><b>' + escapeHtml(kmlData.project_id || '-') + '</b></div>' +
                '<div class="map-attr-row"><span>File</span><b>' + escapeHtml(kmlData.location_data || '-') + '</b></div>' +
                '</div>';
        }

        function getLayerBounds(layer) {
            var bounds = L.latLngBounds();
            if (!layer) {
                return bounds;
            }
            if (layer.getBounds) {
                bounds.extend(layer.getBounds());
            } else if (layer.getLatLng) {
                bounds.extend(layer.getLatLng());
            } else if (layer.eachLayer) {
                layer.eachLayer(function(childLayer) {
                    var childBounds = getLayerBounds(childLayer);
                    if (childBounds.isValid()) {
                        bounds.extend(childBounds);
                    }
                });
            }
            return bounds;
        }

        function decorateKmlLayer(track, kmlData) {
            track.eachLayer(function(layer) {
                layer.on("dblclick", function(ev) {
                    window.map.setView(ev.latlng, window.map.getZoom() + 4);
                });
                var name = kmlData.project_title || kmlData.name || '';
                if (name != '') {
                    var popupContent = "<b><a href='javascript:void(0);' onclick='getprojectListAjax(" + kmlData.project_id + ")'>" + escapeHtml(name) + "</a></b>";
                    layer.bindPopup(popupContent);
                    layer.bindTooltip(buildKmlTooltip(kmlData), {
                        direction: "top",
                        sticky: true,
                        opacity: 0.95
                    });
                }
            });
        }

        function ensureMap() {
            var maptilerKey = "<?= MAPKEY_MAPTILER ?>";
            if (window.map) {
                return;
            }
            var container = L.DomUtil.get("googleMap");
            if (container != null) {
                container._leaflet_id = null;
            }
            window.map = L.map("googleMap", {
                center: [23.1629, 72.6887],
                zoom: 12,
                scrollWheelZoom: true,
                dragging: true,
                doubleClickZoom: true,
                boxZoom: true,
                keyboard: true
            });

            var primaryTilesLoaded = false;
            var fallbackActivated = false;
            var activateFallbackMap = function() {
                if (fallbackActivated || primaryTilesLoaded) {
                    return;
                }
                fallbackActivated = true;
                clearTimeout(window.baseMapFallbackTimer);
                if (window.baseMapLayer && window.map.hasLayer(window.baseMapLayer)) {
                    window.map.removeLayer(window.baseMapLayer);
                }
                window.baseMapLayer = L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(window.map);
                window.map.invalidateSize(true);
            };

            window.baseMapLayer = L.tileLayer("https://api.maptiler.com/maps/hybrid/{z}/{x}/{y}.jpg?key=" + maptilerKey, {
                tileSize: 256,
                maxZoom: 20,
                attribution: '&copy; MapTiler &copy; OpenStreetMap contributors'
            });
            window.baseMapLayer.once('tileload', function() {
                primaryTilesLoaded = true;
                clearTimeout(window.baseMapFallbackTimer);
            });
            window.baseMapLayer.once('tileerror', activateFallbackMap);
            window.baseMapLayer.addTo(window.map);
            window.baseMapFallbackTimer = setTimeout(activateFallbackMap, 5000);

            window.kmlLayerGroup = L.layerGroup().addTo(window.map);
            window.photoLayerGroup = L.layerGroup().addTo(window.map);
            window.mapLayerControl = L.control.layers(null, {}, {
                collapsed: true
            }).addTo(window.map);
        }

        $('#togglemap-sidebar').on('click', function() {

            setTimeout(function() {

                if (window.map) {
                    window.map.invalidateSize(true);
                }

            }, 200); // match transition duration

        });

        function scheduleFitBounds(allBounds) {
            clearTimeout(window.mapFitBoundsTimer);
            window.mapFitBoundsTimer = setTimeout(function() {
                if (window.map && allBounds && allBounds.isValid()) {
                    window.map.fitBounds(allBounds, {
                        padding: [20, 20]
                    });
                }
            }, 120);
        }

        function addKmlLayer(kmlData, allBounds, renderSeq) {
            var id = String(kmlData.id);
            var layerKey = id + '|' + String(kmlData.location_data || '');
            window.activeKmlIds[layerKey] = true;
            if (window.kmlLayerCache[layerKey]) {
                if (renderSeq !== window.mapRenderSeq) {
                    return;
                }
                var cachedLayer = window.kmlLayerCache[layerKey];
                if (!window.kmlLayerGroup.hasLayer(cachedLayer)) {
                    window.kmlLayerGroup.addLayer(cachedLayer);
                }
                var cachedBounds = getLayerBounds(cachedLayer);
                if (cachedBounds.isValid()) {
                    allBounds.extend(cachedBounds);
                    scheduleFitBounds(allBounds);
                }
                return;
            }

            var url = baseUrl + 'uploads/location_document/' + kmlData.location_data;
            var track = new L.KML(url, {
                async: true
            });
            track.on("loaded", function() {
                if (!window.activeKmlIds[layerKey] || renderSeq !== window.mapRenderSeq) {
                    return;
                }
                window.kmlLayers[parseInt(id)] = track;
                window.kmlLayerCache[layerKey] = track;
                decorateKmlLayer(track, kmlData);
                var loadedBounds = getLayerBounds(track);
                if (loadedBounds.isValid()) {
                    allBounds.extend(loadedBounds);
                    scheduleFitBounds(allBounds);
                }
            });
            track.on("error", function() {
                console.warn("KML could not be loaded:", url);
            });
            window.kmlLayerCache[layerKey] = track;
            window.kmlLayers[parseInt(id)] = track;
            if (renderSeq === window.mapRenderSeq) {
                window.kmlLayerGroup.addLayer(track);
            }
        }

        function rebuildPhotoGallery(photos) {
            window.photoGalleryByProject = {};
            (photos || []).forEach(function(photo) {
                var projectId = String(photo.project_id || 'unknown');
                if (!window.photoGalleryByProject[projectId]) {
                    window.photoGalleryByProject[projectId] = [];
                }
                window.photoGalleryByProject[projectId].push(photo);
            });
            $.each(window.photoGalleryByProject, function(projectId, projectPhotos) {
                projectPhotos.sort(function(a, b) {
                    return new Date(b.created_on || 0) - new Date(a.created_on || 0);
                });
            });
        }

        function buildPhotoPopup(projectId, activeIndex) {
            var photos = window.photoGalleryByProject[String(projectId)] || [];
            var photo = photos[activeIndex] || photos[0] || {};
            var imgUrl = getPhotoUrl(photo);
            var thumbs = photos.map(function(item, index) {
                return '<img class="site-photo-thumb ' + (index === activeIndex ? 'active' : '') + '" src="' + getPhotoUrl(item) + '" data-project-id="' + projectId + '" data-index="' + index + '" alt="">';
            }).join('');

            return '<div class="site-photo-popup" data-project-id="' + projectId + '" data-index="' + activeIndex + '">' +
                '<div class="site-photo-tabs">' +
                '<button type="button" class="site-photo-tab active" data-tab="all">All Photos</button>' +
                '<button type="button" class="site-photo-tab" data-tab="latest">Latest Image</button>' +
                '</div>' +
                '<div class="site-photo-stage">' +
                '<img class="site-photo-main-img" src="' + imgUrl + '" data-url="' + imgUrl + '" alt="Site photo">' +
                '<button type="button" class="site-photo-arrow prev" data-dir="-1"><i class="fa fa-chevron-left"></i></button>' +
                '<button type="button" class="site-photo-arrow next" data-dir="1"><i class="fa fa-chevron-right"></i></button>' +
                '</div>' +
                '<div class="site-photo-strip">' + thumbs + '</div>' +
                '<div class="site-photo-meta">' +
                '<b>' + escapeHtml(photo.photo_title || 'Site photo') + '</b><br>' +
                'Created By: ' + escapeHtml(photo.createdByName || '-') + '<br>' +
                'Created On: ' + escapeHtml(photo.createdDate || '-') + '<br>' +
                '<b><a href="javascript:void(0);" onclick="getprojectListAjax(' + photo.project_id + ')">' + escapeHtml(photo.project_title || '') + '</a></b>' +
                '</div>' +
                '</div>';
        }

        function updateSitePhotoPopup($popup, index) {
            var projectId = String($popup.data('project-id'));
            var photos = window.photoGalleryByProject[projectId] || [];
            if (!photos.length) {
                return;
            }
            var nextIndex = (index + photos.length) % photos.length;
            $popup.attr('data-index', nextIndex).data('index', nextIndex);
            var photo = photos[nextIndex];
            var imgUrl = getPhotoUrl(photo);
            $popup.find('.site-photo-main-img').attr('src', imgUrl).attr('data-url', imgUrl);
            var activeThumb = $popup.find('.site-photo-thumb').removeClass('active').filter('[data-index="' + nextIndex + '"]').addClass('active')[0];
            if (activeThumb && activeThumb.scrollIntoView) {
                activeThumb.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest',
                    inline: 'center'
                });
            }
            $popup.find('.site-photo-meta').html('<b>' + escapeHtml(photo.photo_title || 'Site photo') + '</b><br>' +
                'Created By: ' + escapeHtml(photo.createdByName || '-') + '<br>' +
                'Created On: ' + escapeHtml(photo.createdDate || '-') + '<br>' +
                '<b><a href="javascript:void(0);" onclick="getprojectListAjax(' + photo.project_id + ')">' + escapeHtml(photo.project_title || '') + '</a></b>');
        }

        function getCameraIcon() {
            if (!window.cameraIcon) {
                window.cameraIcon = L.icon({
                    iconUrl: '<?= base_url("assets/images/camera.png") ?>',
                    iconSize: [42, 42],
                    iconAnchor: [16, 32],
                    popupAnchor: [0, -32]
                });
            }
            return window.cameraIcon;
        }

        function addPhotoMarkersChunk(photos, allBounds, renderSeq, startIndex, onDone) {
            var batchSize = 120;
            var endIndex = Math.min(startIndex + batchSize, photos.length);

            for (var index = startIndex; index < endIndex; index++) {
                if (renderSeq !== window.mapRenderSeq) {
                    return;
                }
                var loc = photos[index];
                var lat = parseFloat(loc.photo_latitude);
                var lng = parseFloat(loc.photo_longitude);
                if (!isValidLatLng(lat, lng)) {
                    continue;
                }

                var marker = L.marker([lat, lng], {
                    icon: getCameraIcon()
                });
                var gallery = window.photoGalleryByProject[String(loc.project_id)] || [loc];
                var photoIndex = -1;
                for (var galleryIndex = 0; galleryIndex < gallery.length; galleryIndex++) {
                    if (String(gallery[galleryIndex].id || '') === String(loc.id || '') && String(gallery[galleryIndex].photo_name || '') === String(loc.photo_name || '')) {
                        photoIndex = galleryIndex;
                        break;
                    }
                }
                marker.bindPopup(buildPhotoPopup(loc.project_id, photoIndex > -1 ? photoIndex : 0));
                marker.bindTooltip(loc.project_title || "");
                window.photoLayerGroup.addLayer(marker);
                allBounds.extend([lat, lng]);
            }

            setMapBusy(true, 'Loading photos ' + endIndex + ' / ' + photos.length + '...');
            scheduleFitBounds(allBounds);

            if (endIndex < photos.length) {
                window.mapRenderTimer = setTimeout(function() {
                    addPhotoMarkersChunk(photos, allBounds, renderSeq, endIndex, onDone);
                }, 0);
                return;
            }

            if (typeof onDone === 'function') {
                onDone();
            }
        }

        function myMap(kmlArray = [], photos = []) {
            ensureMap();
            clearTimeout(window.mapRenderTimer);
            clearTimeout(window.mapFitBoundsTimer);
            var renderSeq = ++window.mapRenderSeq;
            var allBounds = L.latLngBounds();
            window.activeKmlIds = {};
            if (window.kmlLayerGroup) {
                window.kmlLayerGroup.clearLayers();
            }
            if (window.photoLayerGroup) {
                window.photoLayerGroup.clearLayers();
            }

            var kmlList = kmlArray || [];
            var photoList = photos || [];
            rebuildPhotoGallery(photoList);

            function finishRender() {
                if (renderSeq !== window.mapRenderSeq) {
                    return;
                }
                scheduleFitBounds(allBounds);
                setMapBusy(false);
            }

            function renderKmlChunk(startIndex) {
                if (renderSeq !== window.mapRenderSeq) {
                    return;
                }
                var batchSize = 3;
                var endIndex = Math.min(startIndex + batchSize, kmlList.length);
                for (var index = startIndex; index < endIndex; index++) {
                    addKmlLayer(kmlList[index], allBounds, renderSeq);
                }
                if (kmlList.length > 0) {
                    setMapBusy(true, 'Loading KML layers ' + endIndex + ' / ' + kmlList.length + '...');
                }
                scheduleFitBounds(allBounds);

                if (endIndex < kmlList.length) {
                    window.mapRenderTimer = setTimeout(function() {
                        renderKmlChunk(endIndex);
                    }, 60);
                    return;
                }

                if (photoList.length > 0) {
                    addPhotoMarkersChunk(photoList, allBounds, renderSeq, 0, finishRender);
                } else {
                    finishRender();
                }
            }

            if (kmlList.length > 0) {
                renderKmlChunk(0);
            } else if (photoList.length > 0) {
                addPhotoMarkersChunk(photoList, allBounds, renderSeq, 0, finishRender);
            } else {
                finishRender();
            }
        }

        $(document).on('click', '.site-photo-arrow', function() {
            var $popup = $(this).closest('.site-photo-popup');
            var currentIndex = parseInt($popup.attr('data-index'), 10) || 0;
            updateSitePhotoPopup($popup, currentIndex + parseInt($(this).data('dir'), 10));
        });

        $(document).on('click', '.site-photo-thumb', function() {
            updateSitePhotoPopup($(this).closest('.site-photo-popup'), parseInt($(this).data('index'), 10) || 0);
        });

        $(document).on('click', '.site-photo-tab', function() {
            var $popup = $(this).closest('.site-photo-popup');
            $popup.find('.site-photo-tab').removeClass('active');
            $(this).addClass('active');
            if ($(this).data('tab') === 'latest') {
                updateSitePhotoPopup($popup, 0);
            }
        });

        $(document).on('click', '.site-photo-main-img', function() {
            window.open($(this).attr('data-url'), '_blank');
        });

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


        function setCheckboxesInChunks($checkboxes, checked, onDone) {
            var index = 0;
            var batchSize = 250;
            window.isBulkCheckingMapLayers = true;
            setMapBusy(true, checked ? 'Selecting layers...' : 'Clearing layers...');

            function applyNextBatch() {
                var endIndex = Math.min(index + batchSize, $checkboxes.length);
                for (; index < endIndex; index++) {
                    $checkboxes[index].checked = checked;
                }

                if (index < $checkboxes.length) {
                    setMapBusy(true, (checked ? 'Selecting layers ' : 'Clearing layers ') + index + ' / ' + $checkboxes.length + '...');
                    setTimeout(applyNextBatch, 0);
                    return;
                }

                window.isBulkCheckingMapLayers = false;
                if (typeof onDone === 'function') {
                    onDone();
                }
            }

            applyNextBatch();
        }

        $(document).on('change', '.checkboxStatus', function() {
            if (window.isBulkCheckingMapLayers) {
                return;
            }
            if ($(this).is(':checked')) {
                $(this).closest(".checkbox-label").parent().find("input.checkboxStatus").prop("checked", true);
                $(this).parents(".firstDistrictcheckedbox").find("input.checkboxStatus").first().prop("checked", true);
                $(this).parents(".firstAgencycheckedbox").find("input.checkboxStatus").first().prop("checked", true);
                $(this).parents(".firstProjectcheckedbox").find("input.checkboxStatus").first().prop("checked", true);
                $(this).parents(".firstCategorycheckedbox").find("input.checkboxStatus").first().prop("checked", true);
            } else {
                $(this).closest(".checkbox-label").parent().find("input.checkboxStatus").prop("checked", false);
            }
            scheduleMapKmlUpdate();
        });

        function scheduleMapKmlUpdate() {
            clearTimeout(window.mapRequestTimer);
            setMapBusy(true, 'Preparing layers...');
            window.mapRequestTimer = setTimeout(function() {
                updateMapKml();
            }, 220);
        }

        function updateMapKml() {
            var districtIDs = [];
            var agencyIDs = [];
            var projectIDs = [];
            var kmlIDs = [];
            var category_IDs = [];
            var category_Kml_IDs = [];
            var checkPhotos = 0;
            var isAllProjectLayersChecked = $('.uncheckall').is(':checked');
            var isAllCategoryLayersChecked = $('.uncheckallCategory').is(':checked');
            var getdistrictCheckBoxes = isAllProjectLayersChecked ? $() : $('#map-sidebar').find('.districtIDs:checked');
            var getagencyCheckBoxes = isAllProjectLayersChecked ? $() : $('#map-sidebar').find('.agencyIDs:checked');
            var getprojectCheckBoxes = isAllProjectLayersChecked ? $() : $('#map-sidebar').find('.projectIDs:checked');
            var getkmlCheckBoxes = $('#map-sidebar').find('.kmlIDs:checked');
            var getCategoryCheckBoxes = isAllCategoryLayersChecked ? $() : $('#map-sidebar').find('.categoryIDs:checked');
            var getCategoryKMLCheckBoxes = $('#map-sidebar').find('.categoryKmlIDs:checked');


            var project_category_id = $("#project_category_id option:selected").val();
            var division_committee_approval = $('#division_committee_approval').val();
            var committee_approval = $('#committee_approval').val();
            var mantri_approval = $('#mantri_approval').val();

            var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
            var work_order_issued = $('#work_order_issued').val();

            var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
            var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();

            var department_id = $('#department_id').val();
            var project_districts_id = $('#project_districts_id').val();

            function uniqueValues(values) {
                var seen = {};
                var unique = [];
                $.each(values, function(_, value) {
                    var key = String(value);
                    if (key !== '' && !seen[key]) {
                        seen[key] = true;
                        unique.push(value);
                    }
                });
                return unique;
            }


            if ($('.unchecmapkall').is(':checked')) {
                checkPhotos = $('.unchecmapkall').val();
            }

            $.each(getdistrictCheckBoxes, function(i, dcheckbox) {
                districtIDs.push($(dcheckbox).val());
            })

            $.each(getagencyCheckBoxes, function(i, acheckbox) {
                agencyIDs.push($(acheckbox).val());
            })

            $.each(getprojectCheckBoxes, function(i, pcheckbox) {
                projectIDs.push($(pcheckbox).val());
            })

            $.each(getkmlCheckBoxes, function(i, kcheckbox) {
                kmlIDs.push($(kcheckbox).val());
            })

            $.each(getCategoryCheckBoxes, function(i, kcheckbox) {
                category_IDs.push($(kcheckbox).val());
            })

            $.each(getCategoryKMLCheckBoxes, function(i, kcheckbox) {
                category_Kml_IDs.push($(kcheckbox).val());
            })

            var requestData = {
                districtIDs: uniqueValues(districtIDs),
                agencyIDs: uniqueValues(agencyIDs),
                projectIDs: uniqueValues(projectIDs),
                kmlIDs: uniqueValues(kmlIDs),
                category_IDs: uniqueValues(category_IDs),
                category_Kml_IDs: uniqueValues(category_Kml_IDs),
                checkPhotos: checkPhotos,
                project_category_id: project_category_id,
                division_committee_approval: division_committee_approval,
                committee_approval: committee_approval,
                mantri_approval: mantri_approval,
                switchValue: switchValue,
                sfc_efc_psc_type: sfc_efc_psc_type,
                sfc_efc_psc_approvals: sfc_efc_psc_approvals,
                work_order_issued: work_order_issued,
                department_id: department_id,
                project_districts_id: project_districts_id
            };
            var cacheKey = JSON.stringify(requestData);
            if (window.mapResponseCache[cacheKey]) {
                myMap(window.mapResponseCache[cacheKey].kml, window.mapResponseCache[cacheKey].photos);
                setMapBusy(false);
                return;
            }
            if (window.mapRequestXhr && window.mapRequestXhr.readyState !== 4) {
                window.mapRequestXhr.abort();
            }
            var requestSeq = ++window.mapRequestSeq;
            setMapBusy(true, 'Loading selected layers...');
            window.mapRequestXhr = $.ajax({
                type: "POST",
                url: "<?php echo base_url('Map/getFilteredKmlDaTa'); ?>",
                data: requestData,
                success: function(response) {
                    if (requestSeq !== window.mapRequestSeq) {
                        return;
                    }
                    var res = JSON.parse(response);
                    var parsedKml = JSON.parse(res.kmlLocationData || '[]');
                    var parsedPhotos = JSON.parse(res.photoLocationData || '[]');
                    window.mapResponseCache[cacheKey] = {
                        kml: parsedKml,
                        photos: parsedPhotos
                    };
                    var cacheKeys = Object.keys(window.mapResponseCache);
                    if (cacheKeys.length > 8) {
                        delete window.mapResponseCache[cacheKeys[0]];
                    }
                    myMap(parsedKml, parsedPhotos);
                },
                error: function(xhr) {
                    if (xhr.statusText !== 'abort') {
                        console.error('Map layer update failed.');
                    }
                },
                complete: function(xhr, status) {
                    if (requestSeq === window.mapRequestSeq && status !== 'success') {
                        setMapBusy(false);
                    }
                }
            })
        }
    </script>

    <script>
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
            var checked = $(this).is(':checked');
            if ($(this).is(':checked')) {
                $(this).parents('#Uncheck').html('Uncheck All<input type="checkbox" class="uncheckall" checked>');
            } else {
                $(this).parents('#Uncheck').html('Check All<input type="checkbox" class="uncheckall">');
            }
            setCheckboxesInChunks($('#projectKmlLayers').find(".checkboxStatus"), checked, scheduleMapKmlUpdate);
        })

        $(document).on('click', '.unchecmapkall', function() {
            if ($(this).is(':checked')) {
                $(this).parents('#Uncheck').html('Uncheck Site Photos<input type="checkbox" class="unchecmapkall" value="1" checked>');
                // $(".checkboxStatus").prop("checked", true);
            } else {
                $(this).parents('#Uncheck').html('View Site Photos<input type="checkbox" class="unchecmapkall" value="1">');
                // $(".checkboxStatus").prop("checked", false);
            }
            scheduleMapKmlUpdate();
        })

        $(document).on('click', '.uncheckallCategory', function() {
            var checked = $(this).is(':checked');
            if ($(this).is(':checked')) {
                $(this).parents('#Uncheck').html('Uncheck All<input type="checkbox" class="uncheckallCategory" checked>');
            } else {
                $(this).parents('#Uncheck').html('Check All<input type="checkbox" class="uncheckallCategory">');
            }
            setCheckboxesInChunks($('#allCategorySection').find(".checkboxStatus"), checked, scheduleMapKmlUpdate);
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
            setMapBusy(true, 'Refreshing project list...');
            var project_category_id = $("#project_category_id option:selected").val();
            var division_committee_approval = $('#division_committee_approval').val();
            var committee_approval = $('#committee_approval').val();
            var mantri_approval = $('#mantri_approval').val();
            var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
            var work_order_issued = $('#work_order_issued').val();
            var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
            var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();

            var department_id = $('#department_id').val();
            var project_districts_id = $('#project_districts_id').val();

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
                    department_id: department_id,
                    project_districts_id: project_districts_id
                },
                success: function(response) {
                    var res = JSON.parse(response);
                    window.mapResponseCache = {};
                    if (res.status == 1) {
                        $('#projectDataListFOrFilterAjax').html(res.projectListHtml);
                        myMap([], []);
                    } else {
                        $('#projectDataListFOrFilterAjax').html('<div class="p-3 text-muted">No Project Found</div>');
                        myMap([], []);
                    }
                },
                error: function() {
                    console.error('Project filter update failed.');
                },
                complete: function() {
                    setMapBusy(false);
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