<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>PMU/Officers Inspection</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/glightbox.min.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>
</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main>
        <div class="page-header-view py-2 mb-3">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>New PMU/Officers Inspection</h2>
                    <div class="btn-toolbar">
                        <a href="<?= base_url('AgencyOfficersInspection/index'); ?>" class="btn btn-secondary btn-sm"> <i class="fas fa-arrow-left"></i><span class="btn-text">Back</span> </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="main-body-content mb-3">
                <div class="card shadow rounded-4 border-none">
                    <div class="card-body zoom-content p-1 monitoring-list-view">
                        <?php if (!empty($this->session->flashdata('message'))) { ?>
                            <div class="alert alert-primary alert-dismissable" role="alert">
                                <?php echo $this->session->flashdata('message');
                                unset($_SESSION['message']); ?>
                            </div>
                        <?php  } ?>
                        <div class="table-responsive table-grid-view mobile-table-view p-3">

                            <form id="AddEditForm" class="form-layout" action="" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="inspection_id" value="<?= !empty($inspection_data) ? $inspection_data->id : '' ?>">

                                <div class="row">

                                    <!-- Allotment Start Date -->

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label>Inspection type<span class="text-danger">*</span> </label>
                                            <select class="form-control filter-field" id="inspection_type" name="inspection_type">
                                                <?php if (!empty($inspectionType)) { ?>
                                                    <option value="">Inspection type</option>
                                                    <?php foreach ($inspectionType as $inspectionTypeVal) { ?>
                                                        <option value="<?= $inspectionTypeVal->id; ?>"
                                                            <?= (!empty($inspection_data) && $inspection_data->inspection_type == $inspectionTypeVal->id) ? 'selected' : '' ?>>
                                                            <?= $inspectionTypeVal->label; ?>
                                                        </option>
                                                <?php }
                                                } ?>
                                            </select>
                                        </div>
                                    </div>


                                    <!-- Inspection By -->
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label id="inspectionByLabel">Inspection By <span class="text-danger">*</span></label>
                                            <input type="text" name="inspection_by" id="inspection_by" class="form-control" value="<?= !empty($inspection_data) ? $inspection_data->inspection_by : '' ?>">

                                        </div>
                                    </div>

                                    <!-- Inspection Date -->
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label>Inspection Date <span class="text-danger">*</span></label>
                                            <input type="date" name="inspection_date" id="inspection_date" class="form-control" value="<?= !empty($inspection_data) ? $inspection_data->inspection_date : '' ?>">
                                        </div>
                                    </div>

                                    <!-- Agency -->
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label>Department/Agency <span class="text-danger">*</span></label>
                                            <select name="agency_id" id="agency_id" class="form-control">
                                                <?php if (!empty($department_agencies)) { ?>
                                                    <option value="">Department/Agency</option>
                                                    <?php foreach ($department_agencies as $dptVal) { ?>
                                                        <option value="<?= $dptVal->agency_id; ?>"
                                                            <?= (!empty($inspection_data) && $inspection_data->agency_id == $dptVal->agency_id) ? 'selected' : '' ?>>
                                                            <?= $dptVal->agency_name; ?>
                                                        </option>
                                                <?php }
                                                } ?>
                                            </select>
                                        </div>
                                    </div>


                                    <!-- Project -->
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label>Project <span class="text-danger">*</span></label>
                                            <input type="hidden" name="edit_project_id" id="edit_project_id" value="<?= !empty($inspection_data) ? $inspection_data->project_id : '' ?>">
                                            <select name="project_id" id="project_id" class="form-control">
                                            </select>
                                        </div>
                                    </div>
                                    <!-- Inspection Photo -->
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label>Inspection Photo <span class="text-danger">*</span></label>
                                            <input type="file" name="inspection_photo[]" id="inspection_photo" multiple class="form-control">
                                            <?php if (!empty($inspection_photo)) { ?>
                                                <p class="mt-1"> <a href="javascript:void(0);"
                                                        class="btn btn-sm btn-info view-photos"
                                                        data-id="<?= $inspection_data->id ?>"
                                                        data-title="Inspection Photo">
                                                        <i class="fa fa-picture-o"></i> View Photos
                                                    </a></p>
                                            <?php } ?>
                                        </div>
                                    </div>

                                    <!-- Inspection Report -->
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label>Inspection Report <span class="text-danger">*</span></label>
                                            <input type="file" name="inspection_report" id="inspection_report" class="form-control">
                                            <?php if (!empty($inspection_data->inspection_report)) { ?>
                                                <p>Existing File:
                                                    <a href="<?= base_url('uploads/scn_docs/' . $inspection_data->inspection_report) ?>" target="_blank">
                                                        View Document
                                                    </a>
                                                </p>
                                            <?php } ?>
                                        </div>
                                    </div>

                                </div>

                                <div class="row">

                                    <!-- Inspection Observation -->
                                    <div class="col-lg-12">

                                        <div class="form-group">
                                            <label>
                                                Inspection Observation <span class="text-danger">*</span>
                                                <a href="javascript:void(0);" id="addObservation" class="ms-2 text-success">
                                                    <i class="fas fa-plus-circle"></i>
                                                </a>
                                            </label>

                                            <div id="observationWrapper">

                                                <?php if (!empty($observations)): ?>
                                                    <?php foreach ($observations as $obs): ?>
                                                        <div class="observation-row mb-2 position-relative">
                                                            <textarea name="inspection_observation[]" class="form-control"><?= trim($obs->observation) ?></textarea>

                                                            <a href="javascript:void(0);"
                                                                class="removeObservation text-danger position-absolute"
                                                                style="top:6px;right:10px;">
                                                                <i class="fas fa-times-circle"></i>
                                                            </a>
                                                        </div>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <textarea name="inspection_observation[]" class="form-control mb-2"></textarea>
                                                <?php endif; ?>

                                            </div>

                                        </div>
                                    </div>

                                    <!-- Submit -->
                                    <div class="col-md-12">
                                        <div class="btn-toolbar justify-content-end">
                                            <?php
                                            $btn_text = !empty($inspection_data) ? "Update " : "Submit";
                                            ?>
                                            <button type="button" id="SaveEditsocausenotice" class="btn btn-primary">
                                                <i class="fa fa-save"></i> <?= $btn_text ?>
                                            </button>
                                        </div>
                                    </div>

                                </div>
                            </form>

                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- MODAL: Add Allotment -->
    </main>

    <!--  Modal -->
    <div class="modal fade simastha-modal" id="commonModal" data-backdrop="static" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="commonModalTitle">Inspection Photos</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <div id="commonModalBody"> </div>
                </div>
            </div>
        </div>
    </div>


    <?php $this->load->view('common/dashfooter'); ?>
    <!-- JAVASCRIPT -->
    <?php $this->load->view('common/dashfoot'); ?>
    <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>
    <script>
        $(document).ready(function() {

            var dropdownConfigs = {
                '#agency_id': 'Select Department/Agency',
                '#project_id': 'Select Project',
            };

            $.each(dropdownConfigs, function(id, placeholder) {
                $(id).multiselect({
                    includeSelectAllOption: true,
                    enableFiltering: true,
                    buttonWidth: "100%",
                    nonSelectedText: placeholder,

                    onChange: function(option, checked) {
                        // 🔥 Force button text update when user selects
                        $(id).multiselect('updateButtonText');

                        // Optional: if agency changes, reload projects
                        if (id === '#agency_id') {
                            loadFilteredProjects();
                        }
                    }
                });
            });

            $('#inspection_type').on('change', function() {
                const selectedValue = $(this).val();
                const $label = $('#inspectionByLabel');

                if (selectedValue == '1') {
                    $label.html('Agency Name <span class="text-danger">*</span>');
                } else if (selectedValue == '2') {
                    $label.html('Officer Designation <span class="text-danger">*</span>');
                } else {
                    $label.html('Inspection By <span class="text-danger">*</span>');
                }
            });



            $('#addObservation').on('click', function() {
                const html = `<div class="observation-row mb-2 position-relative">
                        <textarea name="inspection_observation[]" class="form-control"></textarea>
                        <a href="javascript:void(0);" class="removeObservation text-danger position-absolute" style="top:6px; right:10px;">
                            <i class="fas fa-times-circle"></i>
                        </a>
                    </div>
                `;

                $('#observationWrapper').append(html);
            });

            // Remove observation
            $(document).on('click', '.removeObservation', function() {
                $(this).closest('.observation-row').remove();
            });


            // function loadFilteredProjects() {
            //     $('#page-loader').fadeIn('slow');
            //     var agency_id = $('#agency_id').val();
            //     let selected_project = $("#edit_project_id").val();
            //     $.ajax({
            //         url: '<?= base_url("SoCauseNotice/filter_assigned_projects") ?>',
            //         type: 'POST',
            //         data: {
            //             agency_id: agency_id,
            //             selected_project: selected_project
            //         },
            //         success: function(response) {
            //             $('#project_id').html(response);
            //             $('#page-loader').fadeOut('slow');
            //         }
            //     });
            // }
            // Initial load



            function loadFilteredProjects() {
                var agency_id = $('#agency_id').val(); // single select
                $('#page-loader').fadeIn('slow');
                $.ajax({
                    url: '<?= base_url("AgencyOfficersInspection/filter_assigned_projects") ?>',
                    type: 'POST',
                    data: {
                        agency_id: agency_id
                    },
                    success: function(response) {

                        // Replace project options
                        $('#project_id').html( response);

                        // 🔥 Rebuild multiselect UI
                        $('#project_id').multiselect('rebuild');
                        $('#project_id').multiselect('updateButtonText');

                        // 🔁 Preselect project in edit mode
                        let selected_project = $('#edit_project_id').val();
                        if (selected_project) {
                            $('#project_id').multiselect('select', selected_project);
                        }

                        $('#page-loader').fadeOut('slow');
                    }
                });
            }
            loadFilteredProjects();
        });
    </script>
    <script>
        $(document).ready(function() {
            

            $('#SaveEditsocausenotice').click(function(e) {
                //  e.preventDefault(); // prevent default form submit
                // Basic jQuery Validation
                var inspection_type = $('#inspection_type').val();
                var inspection_by = $('#inspection_by').val();
                var agency_id = $('#agency_id').val();
                var project_id = $('#project_id').val();
                var inspection_date = $('#inspection_date').val();



                if (!inspection_type) {
                    Swal.fire('error', 'Please select Inspection Type', 'warning');
                    return false;
                }
                if (!inspection_by) {
                    Swal.fire('Warning', 'Please Enter Enspection by', 'warning');
                    return false;
                }
                if (!agency_id) {
                    Swal.fire('Warning', 'Please select Agency', 'warning');
                    return false;
                }
                if (!project_id) {
                    Swal.fire('Warning', 'Please select Project', 'warning');
                    return false;
                }

                if (!inspection_date) {
                    Swal.fire('Warning', 'Please select Inspection Date', 'warning');
                    return false;
                }

                $('#page-loader').fadeIn('slow');
                var form = $('#AddEditForm')[0]; // Make sure it's the actual form element
                var formData = new FormData(form);
                $.ajax({
                    url: '<?= base_url('AgencyOfficersInspection/SaveEditsocausenotice'); ?>',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: 'json',

                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message
                            }).then(() => {
                                window.location.href = "<?= base_url('AgencyOfficersInspection/index'); ?>"; // redirect to list
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: response.message
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.close();
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Something went wrong!'
                        });
                    },
                    complete: function() {
                        // 🔥 ALWAYS hide loader
                        $('#page-loader').fadeOut('slow');
                    }

                });

            });

            // On category change
            $("#agency_id").change(function() {

                loadFilteredProjects();
            });



        });

let lightbox = GLightbox({
    selector: '.glightbox',
    touchNavigation: true,
    loop: true
  });
       $(document).on('click', '.view-photos', function () {
    let inspectionId = $(this).data('id');
    let title = $(this).data('title') || 'Inspection Photos';

    $("#commonModalBody").html('<li>Loading...</li>');
    $("#commonModalTitle").text(title);
    $("#commonModal").modal('show');

    $.ajax({
        url: "<?= base_url('AgencyOfficersInspection/getAgencyOfficerInspectionPhotos') ?>",
        type: "POST",
        data: {
            id: inspectionId,
            <?= $this->security->get_csrf_token_name() ?>: "<?= $this->security->get_csrf_hash() ?>"
        },
        success: function (html) {
            $("#commonModalBody").html(html);

            // Wait till modal is visible, then reload GLightbox
            $('#commonModal').one('shown.bs.modal', function () {
                if (window.lightbox) {
                    lightbox.reload();
                }
            });
        }
    });
});
    </script>

</body>

</html>