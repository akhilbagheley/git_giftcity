<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title><?php if (isset($project) && !empty($project)) echo 'Update Group';
            else echo 'Add Group'; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/dashhead'); ?>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/project.css'); ?>" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        strong {
            font-weight: 500 !important;
        }

        .bgOrange {
            background-color: #f67d2e !important;
        }
    </style>
</head>

<body>
    <div id="layout-wrapper">
        <?php $this->load->view('common/dashheader'); ?>

        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid p-0">
                    <div class="row">
                        <div class="col-12">
                            <div class="topspace-20 ">
                                <div class="projectline" style="position: relative;">
                                    <div class="page-title-box d-flex align-items-center justify-content-between">
                                        <h4 class="mb-0 font-size-18">
                                            <?php if (isset($project) && !empty($project)) echo 'Update Group';
                                            else echo 'Add Group'; ?>
                                        </h4>
                                        <div class="page-title-right">
                                            <ol class="breadcrumb m-0">
                                                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                                                <li class="breadcrumb-item"><a href="<?= base_url('master/projects') ?>">Group List</a></li>
                                                <li class="breadcrumb-item"><a><?php if (isset($project) && !empty($project)) echo 'Update Group';
                                                                                else echo 'Add Group'; ?></a></li>
                                            </ol>
                                        </div>
                                    </div>
                                    <hr class="Projecthr">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <form action="<?= base_url('master/insertAndUpdateGroupProjectData'); ?>" method="POST">
                                        <div class="row">
                                            <!-- Group Name -->
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="group_name">Group Name*</label>
                                                    <input type="text" class="form-control" id="group_name" name="group_name" value="" placeholder="Enter Group Name" required>
                                                </div>
                                            </div>

                                            <!-- Project Selection Heading -->
                                            <div class="col-12 mb-3">
                                                <div class="projectline" style="position: relative;">
                                                    <div class="page-title-box d-flex align-items-center justify-content-between">
                                                        <h4 class="mb-0 font-size-18 bg-white">Project Selection</h4>
                                                    </div>
                                                    <hr class="Projecthr">
                                                </div>
                                            </div>

                                            <!-- Primary Project -->
                                            <div class="col-12 mb-3">
                                                <div class="form-group row align-items-center">
                                                    <label class="col-2 m-0">Primary</label>
                                                    <div class="col-8">
                                                        <select class="form-control" name="primary_project_id" id="primary_project_id" onchange=readonlyPrimaryProjectFromSecondaryProjectSelection(this.value)>
                                                            <option value="">Select Primary Project</option>
                                                            <?php if (!empty($projectsArr)) {
                                                                foreach ($projectsArr as $projectsData) { ?>
                                                                    <option value="<?= $projectsData->project_id; ?>"
                                                                        <?= (!empty($project) && $editProject->primary_project_id == $projectsData->project_id) ? 'selected' : ''; ?>>
                                                                        <?= $projectsData->project_title; ?>
                                                                    </option>
                                                            <?php }
                                                            } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div class="form-group row align-items-center">
                                                    <label class="col-2 m-0">Secondary</label>
                                                    <div class="col-8">
                                                        <div class="input-group">
                                                            <select class="js-select2 form-control" name="seconday_project_ids[]" id="seconday_project_ids" multiple="multiple">
                                                                <?php if (!empty($projectsArr)) {
                                                                    foreach ($projectsArr as $projectsData) { ?>
                                                                        <option value="<?= $projectsData->project_id; ?>"
                                                                            <?= (!empty($selected_secondary_projects) && in_array($projectsData->project_id, array_column($selected_secondary_projects, 'project_id'))) ? 'selected' : ''; ?>>
                                                                            <?= $projectsData->project_title; ?>
                                                                        </option>
                                                                <?php }
                                                                } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Submit Button -->
                                            <div class="col-12 text-center mt-4">
                                                <button type="submit" class="btn bgOrange btn">Submit</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php $this->load->view('common/dashfooter'); ?>
        </div>
    </div>

    <?php $this->load->view('common/dashfoot'); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $(".js-select2").select2({
                placeholder: "Select a Secondary Project",
                allowClear: true
            });
        });

        function readonlyPrimaryProjectFromSecondaryProjectSelection(selectedPrimaryId) {
            let secondarySelect = $("#seconday_project_ids");

            // Clear all selected secondary projects when primary changes
            secondarySelect.val(null).trigger("change");

            // Re-enable all options first (reset state)
            secondarySelect.find("option").each(function() {
                $(this).prop("disabled", false) // Enable option
                    .removeAttr("disabled") // Remove disabled attribute
                    .removeAttr("aria-disabled"); // Ensure selectable in Select2
            });

            // Disable the newly selected primary project in secondary dropdown
            if (selectedPrimaryId) {
                let selectedOption = secondarySelect.find("option[value='" + selectedPrimaryId + "']");
                selectedOption.prop("disabled", true).attr("aria-disabled", "true");
            }

            // Refresh select2 to reflect changes
            secondarySelect.select2();
        }
    </script>
    <!-- JAVASCRIPT -->
</body>

</html>