<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Show Cause Notice</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>
</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main>
        <div class="page-header-view py-2 mb-3">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>New Show Cause Notice</h2>
                    <div class="btn-toolbar">
                        <a href="<?= base_url('SoCauseNotice/index'); ?>" class="btn btn-secondary btn-sm"> <i class="fas fa-arrow-left"></i><span class="btn-text">Back</span> </a>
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

                            <form id="scnForm" class="form-layout" action="" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="scn_id" value="<?= isset($scn_data->id) ? $scn_data->id : '' ?>">

                                <div class="row">

                                    <!-- Allotment Start Date -->

                                    <?php
                                    $selected_period = '';
                                    if (!empty($scn_data)) {
                                        $selected_period = $scn_data->allotment_start_date . " - " . $scn_data->allotment_end_date;
                                    }
                                    ?>

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label>Inspection Start-End Date <span class="text-danger">*</span> </label>
                                            <select class="form-control filter-field" id="allotment_date" name="allotment_date">
                                                <?php if (!empty($InspectionDateData)) { ?>
                                                    <option value="">Inspection Date</option>
                                                    <?php foreach ($InspectionDateData as $InspectionDateVal) { ?>
                                                        <option value="<?= $InspectionDateVal->inspection_period; ?>"
                                                            <?= ($selected_period == $InspectionDateVal->inspection_period) ? 'selected' : '' ?>>
                                                            <?= $InspectionDateVal->inspection_period; ?>
                                                        </option>
                                                <?php }
                                                } ?>
                                            </select>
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
                                                            <?= (!empty($scn_data) && $scn_data->agency_id == $dptVal->agency_id) ? 'selected' : '' ?>>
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
                                            <select name="project_id" id="project_id" class="form-control">
                                                <option value="">Select Project</option>
                                            </select>
                                            <input type="hidden" id="edit_project_id" value="<?= !empty($scn_data) ? $scn_data->project_id : '' ?>">

                                        </div>
                                    </div>
                                    <!-- SCN Category -->
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label>SCN Category <span class="text-danger">*</span></label>
                                            <select name="scn_category_id" id="scn_category_id" class="form-control" required>
                                                <option value="">Select Category</option>
                                                <?php foreach ($scn_categories as $cat) { ?>
                                                    <option value="<?= $cat->id; ?>"
                                                        <?= (!empty($scn_data) && $scn_data->scn_category_id == $cat->id) ? 'selected' : '' ?>>
                                                        <?= $cat->scn_category; ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-12 d-none" id="inspection_user_div">
                                        <div class="form-group">
                                            <label>Inspection User <span class="text-danger">*</span></label>
                                            <select name="inspection_user_id" id="inspection_user_id" class="form-control">
                                                <option value="">Inspection User</option>
                                            </select>
                                            <input type="hidden" id="edit_inspection_user_id" value="<?= !empty($scn_data) ? $scn_data->user_id : '' ?>">
                                        </div>
                                    </div>

                                    <!-- SCN Release Date -->
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label>SCN Release Date <span class="text-danger">*</span></label>
                                            <input type="date" name="scn_release_date" id="scn_release_date" class="form-control" value="<?= !empty($scn_data) ? $scn_data->scn_release_date : '' ?>">
                                        </div>
                                    </div>

                                    <!-- SCN Document -->
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label>SCN Document (PDF/Image) <span class="text-danger">*</span></label>
                                            <input type="file" name="scn_document" id="scn_document" class="form-control">
                                            <?php if (!empty($scn_data->scn_document)) { ?>
                                                <p>Existing File:
                                                    <a href="<?= base_url('uploads/scn_docs/' . $scn_data->scn_document) ?>" target="_blank">
                                                        View Document
                                                    </a>
                                                </p>
                                            <?php } ?>
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <!-- Subject -->
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label>Subject <span class="text-danger">*</span></label>
                                            <textarea name="subject" id="subject" class="form-control"><?= !empty($scn_data) ? $scn_data->subject : '' ?></textarea>
                                        </div>
                                    </div>
                                    <!-- SCN Remark -->
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label>SCN Remark <span class="text-danger">*</span></label>
                                            <textarea name="scn_remark" id="scn_remark" class="form-control"><?= !empty($scn_data) ? $scn_data->scn_remark : '' ?></textarea>
                                        </div>
                                    </div>

                                    <!-- Submit -->
                                    <div class="col-md-12">
                                        <div class="btn-toolbar justify-content-end">
                                            <?php
                                            $btn_text = !empty($scn_data) ? "Update SCN" : "Save SCN";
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


    <?php $this->load->view('common/dashfooter'); ?>
    <!-- JAVASCRIPT -->
    <?php $this->load->view('common/dashfoot'); ?>
    <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>

    <script>
        $(document).ready(function() {

            function loadFilteredProjects() {
                $('#page-loader').fadeIn('slow');
                var agency_id = $('#agency_id').val();
                var allotment_date = $('#allotment_date').val();
                let selected_project = $("#edit_project_id").val();


                $.ajax({
                    url: '<?= base_url("SoCauseNotice/filter_assigned_projects") ?>',
                    type: 'POST',
                    data: {
                        agency_id: agency_id,
                        allotment_date: allotment_date,
                        selected_project: selected_project
                    },
                    success: function(response) {
                        $('#project_id').html(response);
                        $('#page-loader').fadeOut('slow');
                    }
                });
            }

            // Trigger AJAX on select change
            $('#agency_id, #allotment_date').on('change', function() {
                loadFilteredProjects();
            });

            // Initial load
            loadFilteredProjects();
        });
    </script>
    <script>
        $(document).ready(function() {


            $('#SaveEditsocausenotice').click(function(e) {
                e.preventDefault(); // prevent default form submit
                // Basic jQuery Validation
                var scn_category = $('#scn_category_id').val();
                var allotment_date = $('#allotment_date').val();
                var agency_id = $('#agency_id').val();
                var project_id = $('#project_id').val();
                var inspection_user_id = $('#inspection_user_id').val();
                var scn_release_date = $('#scn_release_date').val();
                var subject = $('#subject').val();

                if (!scn_category) {
                    Swal.fire('Warning', 'Please select SCN Category', 'warning');
                    return false;
                }
                if (!allotment_date) {
                    Swal.fire('Warning', 'Please select Allotment Date', 'warning');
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
                if (scn_category == 1) {
                    if (!inspection_user_id) {
                        Swal.fire('Warning', 'Please select Inspection User', 'warning');
                        return false;
                    }
                }
                if (!scn_release_date) {
                    Swal.fire('Warning', 'Please select SCN Release Date', 'warning');
                    return false;
                }
                if (!subject) {
                    Swal.fire('Warning', 'Please enter Subject', 'warning');
                    return false;
                }

                var form = $('#scnForm')[0]; // Make sure it's the actual form element
                var formData = new FormData(form);
                $.ajax({
                    url: '<?= base_url('SoCauseNotice/SaveEditsocausenotice'); ?>',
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
                                window.location.href = "<?= base_url('SoCauseNotice/index'); ?>"; // redirect to list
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
                    }
                });
            });

            // On category change
            $("#scn_category_id").change(function() {

                let selectedCategory = $(this).val();
                let allotmentDate = $("#allotment_date").val();

                if (selectedCategory == "1") {
                    $("#inspection_user_div").removeClass("d-none");

                    if (allotmentDate === "") {
                        Swal.fire("Warning", "Please select Allotment Date first!", "warning");
                        return;
                    }

                    // Call AJAX function
                    loadInspectionUsers(allotmentDate);

                } else {
                    $("#inspection_user_div").addClass("d-none");
                }
            });

            // If edit mode → auto load inspection user
            let editCategory = $("#scn_category_id").val();
            let editAllot = $("#allotment_date").val();
            if (editCategory == "1") {
                $("#inspection_user_div").removeClass("d-none");
                if (editAllot !== "") {

                    loadInspectionUsers();
                }
            }

        });


        function loadInspectionUsers() {

            let selected_project = $("#inspection_user_id").val(); // pre-selected in edit case
            let allotment_date = $("#allotment_date").val();
            let project_id = $("#project_id").val(); // selected project from dropdown
            if (!project_id) { // if it's blank or empty
                project_id = $("#edit_project_id").val(); // fallback to edit_project_id
            }
            let selected_inspection_user = $("#inspection_user_id").val(); // pre-selected in edit case

            if (!selected_inspection_user) { // if it's blank or empty
                selected_inspection_user = $("#edit_inspection_user_id").val(); // fallback to edit_project_id
            }

            $.ajax({
                url: "<?= base_url('SoCauseNotice/GetInspectionUserByDate'); ?>",
                type: "POST",
                data: {
                    allotment_date: allotment_date,
                    project_id: project_id,
                    selected_inspection_user: selected_inspection_user
                },
                dataType: "html",
                success: function(response) {
                    $('#inspection_user_id').html(response);

                },
                error: function() {
                    Swal.fire("Error", "Unable to load users!", "error");
                }
            });
        }
    </script>

</body>

</html>