<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title><?php if (isset($user) && !empty($user)) echo 'Update User';
            else echo 'Add User'; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/dashhead'); ?>
    <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/project.css'); ?>" />

</head>


<body class="profile-page-view">
    <?php $this->load->view('common/dashheader'); ?>
    <main>
        <div class="page-header-view py-2 mb-3">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2><?php if (isset($user) && !empty($user)) echo 'Update User';
                        else echo 'Add User'; ?></h2>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <?php
            $mode = decrypt($this->uri->segment(3));
            ?>
            <div class="main-body-content profile-page-view">
                <?php if (!empty($this->session->flashdata('message'))) { ?>
                    <p class="alert alert-primary alert-dismissable" role="alert">
                        <?php echo $this->session->flashdata('message'); ?>
                    </p>
                <?php } ?>

                <form id="user_form" style="pointer-events:<?= (!empty($mode) && $mode == $this->session->userdata('cv_user_id')) ? 'none' : 'all' ?>;" class="outer-repeater form-layout" action="<?= base_url('Usersmaster/insertAndUpdateUserData'); ?>" method="POST" onsubmit="return validateForm()" enctype='multipart/form-data'>

                    <input type="hidden" class="txt_csrfname" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <input id="user_id" name="user_id" value="<?php if (isset($user) && !empty($user)) echo $user->user_id ?>" type="hidden" />

                    <div class="row ">
                        <div class="col-lg-7 col-sm-12 col-12">
                            <div class="card simhasth-card mb-3 h-100">
                                <div class="card-header">
                                    <h2 class="card-title">Profile Details</h2>
                                </div>
                                <div class="card-body">
                                    <div class="profile-view-sec" style="pointer-events:all;">
                                        <div class="form-group newSpceAll">
                                            <label for="">Add Profile Picture</label>
                                            <div class="profile-media-view">
                                                <div class="profile-box">
                                                    <?php if (isset($user) && $user->user_image != '') { ?>
                                                        <img src="<?= base_url(PROFILE_IMAGE . '/' . $user->user_image); ?>" alt="Profile Picture" class="img-fluid" />
                                                    <?php } ?>
                                                </div>
                                                <div class=" input-group uploadDocDropify profile__picture__view">
                                                    <div class="image-upload text-left">
                                                        <input type="file" class="custom-file-input dropify" name="user_image" id="user_image" style="top:initial;" placeholder=".jpg, .png" accept=".jpg,.jpeg,.png" />
                                                    </div>
                                                </div>
                                            </div>

                                            <span id="error_remark_document" class="text-danger"></span>

                                            <div id="error_user_image" class="text-danger"></div>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="form-field-area">
                                        <div class="row">
                                            <div class="col-lg-4 col-md-6 col-sm-12">
                                                <div class="form-group newSpceAll">
                                                    <label for="">Full Name</label>
                                                    <input class="form-control" type="text" name="user_full_name" id="user_full_name" placeholder=" Enter Name" onkeyup="leftTrim(this)" onkeypress="return withoutspecialnumeric(event)" value="<?php if (isset($user) && !empty($user)) echo $user->user_full_name; ?>">
                                                    <span id="error_user_full_name" class="text-danger"></span>
                                                </div>
                                            </div>
                                            <!-- ./col -->
                                            <div class="col-lg-4 col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="">Email</label>
                                                    <div class=" input-group">
                                                        <input class="form-control" type="email" name="user_email" id="user_email" placeholder=" Enter Email" value="<?php if (isset($user) && !empty($user)) echo $user->user_email; ?>">
                                                    </div>
                                                    <span id="error_user_email" class="text-danger"></span>
                                                </div>
                                            </div>
                                            <!-- ./col -->

                                            <div class="col-lg-4 col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="">User Designation</label>
                                                    <div class="multiple-selection-dropdown">
                                                        <select name="user_designation_id"  id="user_designation_id" class="form-control"  >
                                                            <option value="0"> User Designation </option>

                                                            <?php
                                                           
                                                            if (isset($user_designation) && !empty($user_designation)) {
                                                                foreach ($user_designation as $designation) {
                                                            ?>
                                                                <option  value="<?= $designation->id; ?>"
                                                                    <?php if (
                                                                        isset($user) &&
                                                                        !empty($user) &&
                                                                        isset($user->user_designation_id) &&
                                                                        $user->user_designation_id == $designation->id
                                                                    ) {
                                                                        echo 'selected';
                                                                    }
                                                                    ?>
                                                                >
                                                                    <?= $designation->designation_name; ?>
                                                                    (Level <?= $designation->gift_level; ?>)
                                                                </option>
                                                            <?php   } }  ?>
                                                        </select>
                                                    </div>
                                                    <span id="error_user_designation" class="text-danger"></span>
                                                </div>
                                            </div>
                                            
                                            <!-- ./col -->
                                            <div class="col-lg-4 col-md-6 col-sm-12" style="pointer-events:all;">
                                                <div class="form-group">
                                                    <label for="">Mobile Number</label>
                                                    <div class=" input-group">
                                                        <input class="form-control" type="tel" name="user_mobile" id="user_mobile" placeholder=" Enter Mobile Number" onkeypress="onlynumeric(event)" value="<?php if (isset($user) && !empty($user)) echo $user->user_mobile; ?>" maxlength="10">
                                                    </div>
                                                    <span id="error_user_mobile" class="text-danger"></span>
                                                </div>
                                            </div>
                                            <!-- ./col -->
                                            <div class="col-lg-4 col-md-6 col-sm-12">
                                                <div class="form-group newSpceAll">
                                                    <label for="">Username</label>
                                                    <input class="form-control" type="text" name="user_name" id="user_name" placeholder=" Enter username" value="<?php if (isset($user) && !empty($user)) echo $user->user_name; ?>">
                                                    <span id="error_user_name" class="text-danger"></span>
                                                </div>
                                            </div>
                                            <!-- ./col -->
                                            <div class="col-lg-4 col-md-6 col-sm-12" style="pointer-events:all;">
                                                <div class="form-group">
                                                    <label for="">Password</label>
                                                    <div class=" input-group pass">
                                                        <input class="form-control" type="password" name="user_password" id="user_password" placeholder="Enter Password">
                                                        <i class="fa fa-eye text-light" id="togglePassword"></i>
                                                    </div>
                                                    <span id="error_user_password" class="text-danger"></span>
                                                </div>
                                            </div>
                                            <!-- ./col -->
                                            <div class="col-lg-12 col-md-12 col-sm-12 newSpceAll  ">
                                                <div class="form-group">
                                                    <label for="">Select Agency</label>
                                                    <div class="multiple-selection-dropdown project__select__view">
                                                        <select name="agency_id" id="agency_id" class="form-control">
                                                            <option value="0"> Select Agency</option>
                                                            <?php if (isset($agencies) && !empty($agencies)) {
                                                                foreach ($agencies as $agency) { ?>
                                                                    <option value="<?= $agency->agency_id; ?>" <?php if (isset($user) && !empty($user) && $user->agency_id == $agency->agency_id) echo 'selected'; ?>><?= $agency->agency_name; ?></option>
                                                            <?php }
                                                            } ?>

                                                        </select>
                                                    </div>
                                                    <span id="error_agency_id" class="text-danger"></span>
                                                </div>
                                            </div>
                                            <!-- ./col -->
                                            <div class="col-lg-4 col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="">Is Admin?</label>
                                                    <div class="radio-inline-form">
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" id="show_all_pro" name="show_all_pro" class="custom-control-input show_all_pro" value="1" <?php if (!empty($user) && $user->show_all_pro == 1) echo "checked";  ?> />
                                                            <label class="custom-control-label" for="show_all_pro">Yes</label>
                                                        </div>
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" id="show_all_pro1" name="show_all_pro" class="custom-control-input show_all_pro" value="0" <?php if (!empty($user) && $user->show_all_pro != 1) echo "checked";  ?> />
                                                            <label class="custom-control-label" for="show_all_pro1">No</label>
                                                        </div>
                                                    </div>
                                                    <span id="error_show_all_pro" class="text-danger"></span>
                                                </div>
                                            </div>
                                            <!-- ./col -->


                                            <!-- ./col -->
                                            <div class="col-lg-4 col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="">Is Auto Update Project?</label>
                                                    <div class="radio-inline-form">
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" id="auto_update_projects" name="auto_update_projects" class="custom-control-input auto_update_projects" value="1" <?php if (!empty($user) && $user->auto_update_projects == 1) echo "checked";  ?> />
                                                            <label class="custom-control-label" for="auto_update_projects">Yes</label>
                                                        </div>
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" id="auto_update_projects1" name="auto_update_projects" class="custom-control-input auto_update_projects" value="0" <?php if (!empty($user) && $user->auto_update_projects != 1) echo "checked";  ?> />
                                                            <label class="custom-control-label" for="auto_update_projects1">No</label>
                                                        </div>
                                                    </div>
                                                    <span id="error_auto_update_projects" class="text-danger"></span>
                                                </div>
                                            </div>
                                            <!-- ./col -->

                                            <div class="col-lg-12 col-sm-12 newrowforpf">
                                                <div class="form-group newSpceAll">
                                                    <label for="">Select Project</label>
                                                    <div class="multiple-selection-dropdown project__select__view">
                                                        <div class=" input-group selectMultipleProjects">
                                                            <select class="js-select2 form-control" name="project_id[]" id="project_id" multiple="multiple">
                                                                <?php if (!empty($agency_projects)) {

                                                                    foreach ($agency_projects as $project_agency_single) {
                                                                        if (@$project_agency_single->project_id != '') { ?>
                                                                            <option value="<?= @$project_agency_single->project_id; ?>"
                                                                                <?php
                                                                                if (in_array($project_agency_single->project_id, $user_projects)) {
                                                                                    echo 'selected';
                                                                                }

                                                                                ?>>
                                                                                <?= @$project_agency_single->project_title; ?>

                                                                            </option>
                                                                <?php }
                                                                    }
                                                                } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <span id="error_project_id" class="text-danger"></span>
                                                </div>
                                            </div>
                                            <!-- ./col -->
                                            <div class="col-lg-5 col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="">Status</label>
                                                    <div class=" input-group status-form-field">
                                                        <div class="switch-field switch-btn">
                                                            <input type="radio" id="active" name="user_status"
                                                                id="user_status" value="1" checked <?php if (isset($user) && $user->user_status == 1) echo "checked";  ?> />
                                                            <label for="active">Active</label>
                                                            <input type="radio" id="inactive" name="user_status" value="0" <?php if (isset($user) && $user->user_status == 0) echo "checked";  ?> />
                                                            <label for="inactive">Inactive</label>
                                                        </div>

                                                    </div>
                                                    <span id="error_user_status" class="text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-12" id="approverOFprojects" style="color:red; display:none;">
                                                <span> User is linked to the following below projects. Kindly dis-associate the user with the respective projects to proceed :- </span>
                                                <ul>
                                                    <input type="hidden" class="approver_of_projects" id="approver_of_projects" name="approver_of_projects[]" value="">
                                                    <?php
                                                    if (!empty($user_pro_mile_approver)) {
                                                        foreach ($user_pro_mile_approver as $proVal) { ?>
                                                            <li><?php echo $proVal->project_title; ?> <input type="hidden" class="approver_of_projects" id="approver_of_projects" name="approver_of_projects[]" value="<?php echo $proVal->project_id; ?>"> </li>
                                                    <?php }
                                                    } ?>
                                                </ul>

                                            </div>
                                            <!-- ./col -->

                                            <div class="col-lg-4 col-md-6 col-sm-12" style="pointer-events:all;">
                                                <div class="form-group">
                                                    <label for="">Privilege</label>
                                                    <div class="btn-toolbar">
                                                        <a href="javascript:void(0)" class="btn btn-info user_privilege_mdl" data-toggle="modal" data-target="#user-privilege"><i class="fa fa-cogs"></i><span data-placement="bottom" title="Assign Privilege">
                                                                <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo " View Privilege";
                                                                else echo " Assign Privilege"; ?> </span> </a>
                                                    </div>
                                                    <span id="error_privilege_count" class="text-danger"></span>
                                                </div>
                                            </div>
                                            <!-- ./col -->
                                            <div class="col-lg-4 col-md-6 col-sm-12 d-none">
                                                <div class="form-group">
                                                    <label for="">Created By</label>
                                                    <input class="form-control" disabled type="text" value="<?php if (isset($user) && !empty($user)) echo $user->createdby; ?>">
                                                </div>
                                            </div>
                                            <!-- ./col -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="col-lg-5 col-sm-12 col-12" style="pointer-events:all;">
                            <div class="card simhasth-card mb-3 h-100">
                                <div class="card-header">
                                    <h2 class="card-title">Project Alloted</h2>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive table-grid-view custom_scrollbar height-table table-header-sticky">
                                        <table class="table table-bordered table-striped" id="projectTable">
                                            <thead class="dark-header">
                                                <tr>
                                                    <th>#</th>
                                                    <th class="d-none">Project ID</th>
                                                    <th>Projects Name</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ./col -->
                    </div>


                    <div id="user-privilege" class="modal fade simastha-modal" role="dialog">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header privilege-modal-header">
                                    <div class="privilege-modal-heading">
                                        <span class="privilege-header-icon"><i class="fas fa-shield-alt"></i></span>
                                        <div>
                                            <h4 class="modal-title"><span class="privilege-title-text"><?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "View Privilege";
                                                                                                        else echo "Assign Privilege"; ?></span></h4>
                                            <small>Select and manage user permissions</small>
                                        </div>
                                    </div>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
                                </div>

                                <div class="modal-body profile-privilege-box">
                                    <?php if (isset($user) && !empty($user)) { ?>
                                        <input type="hidden" name="user_id" value="<?= $user->user_id; ?>">
                                        <ul class="list-item-data mb-3">
                                            <li>
                                                <span class="list-item-label">User</span>
                                                <span class="list-item-value"><?= $user->user_full_name; ?></span>
                                            </li>
                                            <li>
                                                <span class="list-item-label">Email</span>
                                                <span class="list-item-value"><?php echo $user->user_email; ?></span>
                                            </li>
                                            <li class="full-width">
                                                <span class="list-item-label">Agency</span>
                                                <span class="list-item-value"><?= $agency_name->agency_name; ?></span>
                                            </li>
                                        </ul>
                                    <?php } ?>
                                    <span id="error_user_privilage" class="text-danger"></span>

                                    <div class="privilege-access-srollbar custom_scrollbar">
                                        <?php $this->load->view('users-master/_privilege_fields'); ?>
                                    </div>



                                </div>
                                <div class="modal-footer btn-toolbar text-center">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary user_privilege_btn">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- ./Privilege Modal -->


                    <div class="btn-toolbar-profile card-footer bg-white mt-3" style="pointer-events:all;">
                        <ul class="list-inline">
                            <li class="list-inline-item btn-toolbar justify-content-center">
                                <input class="btn btn-primary createTask red-tooltip" data-placement="bottom" title="Click to add new User" type="submit" name="user_submit" id="user_submit" value="Save User">
                            </li>
                        </ul>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <?php $this->load->view('common/dashfooter'); ?>
    <!-- JAVASCRIPT -->
    <?php $this->load->view('common/dashfoot'); ?>

    <script>
        $(document).ready(function() {
            // Initialize Select2
            $('.js-select2').select2({
                placeholder: "Select projects",
                width: '100%'
            });

            // Populate table initially (if any selected)
            updateProjectTable($('#project_id').val());

            // On selection change
            $('#project_id').on('change', function() {
                var selectedValues = $(this).val(); // array of selected IDs
                updateProjectTable(selectedValues);
            });

            function updateProjectTable(selectedValues) {
                var tableBody = $('#projectTable tbody');
                tableBody.empty(); // clear existing rows

                if (!selectedValues || selectedValues.length === 0) {
                    tableBody.append('<tr><td colspan="3" class="text-center text-muted">No projects selected</td></tr>');
                    return;
                }

                // Loop through selected options and append rows
                $('#project_id option:selected').each(function(index) {
                    var projectId = $(this).val();
                    var projectTitle = $(this).text();

                    tableBody.append(`
                        <tr>
                        <td>${index + 1}</td>
                        <td class="d-none">${projectId}</td>
                        <td>${projectTitle}</td>
                        </tr>
                    `);
                });
            }
        });
    </script>

    <script>
        $(document).ready(function() {
            $('.dropify').dropify();
        });
        $('#user_image').change(function() {
            var file = $('#user_image')[0].files[0].name;
            $('#File_Name_Upload').text(file);
        });
        $(".parentInput").change(function() {
            if (this.checked) {
                //console.log($(this).parents('fieldset').find('.children'));
                $(this).parents('fieldset').find('.children').prop('checked', true);
                //Do stuff
            } else {
                $(this).parents('fieldset').find('.children').prop('checked', false);
            }
        });

        $('.children').on('change', function() {
            var parent = $(this).parents('fieldset'),
                status = parent.find('input.children').not(':checked').length === 0;
            //console.log(status);
            parent.find('.parentInput').prop('checked', status);
        }).trigger('change');

        // For admin checkbox functionality here start--------------------
        $(".tts_admin").change(function() {
            if (this.checked) {
                $('input:checkbox').prop('checked', true);
            } else {
                $('input:checkbox').prop('checked', false);
            }
        });

        $(".children").click(function() {
            if ($('.children:checked').length == $('.children').length) {
                $('.tts_admin').prop('checked', true);
            } else {
                $('.tts_admin').prop('checked', false);
            }
        });
        $(".parentInput").click(function() {
            if ($('.parentInput:checked').length == $('.parentInput').length) {
                $('.tts_admin').prop('checked', true);
            } else {
                $('.tts_admin').prop('checked', false);
            }
        });
        // For admin checkbox functionality here end--------------------
    </script>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#user_password');

        togglePassword.addEventListener('click', function(e) {
            // toggle the type attribute
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            // toggle the eye slash icon
            this.classList.toggle('fa-eye-slash');
        });
    </script>
    <script type="text/javascript">
        $(".js-select2").select2({

            placeholder: "Select Project",

            tags: true // создает новые опции на лету
        });



        function iformat(icon, badge, ) {
            var originalOption = icon.element;
            var originalOptionBadge = $(originalOption).data('badge');

            return $('<span><i class="fa ' + $(originalOption).data('icon') + '"></i> ' + icon.text + '<span class="badge">' + originalOptionBadge + '</span></span>');
        }


       

        function validateForm() {
            var user_id = $('#user_id').val();
            var user_full_name = $('#user_full_name').val();
            var user_name = $('#user_name').val();
            var user_email = $('#user_email').val();
            var user_mobile = $('#user_mobile').val();
            var user_password = $('#user_password').val();
            var user_designation = $('#user_designation_id').val();
            // var user_role = $('#user_role').val();
            var user_status = $('#user_status').val();
            var agency_id = $('#agency_id').val();
            var project_id = $('#project_id').val();
            var approver_of_projects = $('#approver_of_projects').val();

            //console.log(project_id);
            var is_form_valid = true;
            var approver_of_projects = $('input[name="approver_of_projects[]"]');
           

            var user_image = $('input[name=user_image]').val();
            var extcat_user_image = user_image.split('.').pop();

            var privilege_count = $('.children:checked').length;

            if (user_full_name == '') {
                $('#error_user_full_name').html('Please enter user full name');
                $('html,body').animate({
                    scrollTop: $("#user_full_name").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_user_full_name').html('');
            }




            if (user_email == '') {
                $('#error_user_email').html('Please enter user email');
                $('html,body').animate({
                    scrollTop: $("#user_email").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_user_email').html('');
            }

            if (!/^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/.test(user_email)) {
                $('#error_user_email').html("Invalid Email ID. Please enter the correct Email ID.");
                $('html,body').animate({
                    scrollTop: $("#user_email").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_user_email').html("");
            }


            if (user_designation == '') {
                $('#error_user_designation').html('Please Select user designation');
                $('html,body').animate({
                    scrollTop: $("#user_designation").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_user_designation').html('');
            }

            if (user_mobile == '') {
                $('#error_user_mobile').html('Please enter user mobile');
                $('html,body').animate({
                    scrollTop: $("#user_mobile").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_user_mobile').html('');
            }

            if (user_mobile.length <= 15 && user_mobile.length >= 10) {
                $('#error_user_mobile').html('');
            } else {
                $('#error_user_mobile').html('Please enter valid user mobile no.');
                $('html,body').animate({
                    scrollTop: $("#user_mobile").offset().top - 190
                }, 'slow');
                return false;
            }

            if (user_name == '') {
                $('#error_user_name').html('Please enter username');
                $('html,body').animate({
                    scrollTop: $("#user_name").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_user_name').html('');
            }

            if (user_id == '' && user_password == '') {
                $('#error_user_password').html('Please enter user password');
                $('html,body').animate({
                    scrollTop: $("#user_password").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_user_password').html('');
            }


            /*if(user_role == 0){
                $('#error_user_role').html('Please enter user role');
                $('html,body').animate({scrollTop: $("#user_role").offset().top - 190},'slow');
                return false;
                }
                else{
                $('#error_user_role').html('');
            }*/


            if (user_status == '') {
                $('#error_user_status').html('Please enter user status');
                $('html,body').animate({
                    scrollTop: $("#user_status").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_user_status').html('');
            }



            if (agency_id == 0) {
                $('#error_agency_id').html('Please select Agency');
                $('html,body').animate({
                    scrollTop: $("#agency_id").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_agency_id').html('');
            }

            // if(project_id == 0){
            // $('#error_project_id').html('Please select project');
            // $('html,body').animate({scrollTop: $("#project_id").offset().top - 190},'slow');
            // return false;
            // }
            // else{
            // $('#error_project_id').html('');
            // } 

            if (user_image != '') {

                var image_size = parseFloat($("#user_image")[0].files[0].size / 1024).toFixed(2);

                if (image_size > 500) {
                    $('#error_user_image').html('Please attach image below 500 kb');
                    return false;
                } else {
                    $('#error_user_image').html('');
                }

                if ($.inArray(extcat_user_image, ['png', 'jpg', 'jpeg', 'PNG', 'JPG', 'JPEG']) == -1) {
                    $('#error_user_image').html('Please attach image in png , jpg or jpeg format only');
                    return false;
                } else {
                    $('#error_user_image').html('');
                }

            }

            if (privilege_count == '') {
                $('#error_privilege_count').html('Please select atleast on permission');
                $('html,body').animate({
                    scrollTop: $("#error_privilege_count").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_privilege_count').html('');
            }

        }


        //  Populating Projects based on agency
        //$('#agency_id').change(function(){
        $(document).on("change", "#agency_id, .show_all_pro", function() {

            var show_all_pro = $("input[name='show_all_pro']:checked").val();
            var url = "<?php echo base_url('Usersmaster/agencyProjectsAjax'); ?>"; // baseURL
            var agency_id = $('#agency_id option:selected').val();
            var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';
            var selected = 'selected';
            if (show_all_pro == '1') {
                selected = 'selected';
            }
            var csrfName = $('.txt_csrfname').attr('name'); // Value specified in $config['csrf_token_name']
            $('.txt_csrfname').val(csrfHash); // CSRF hash
            // AJAX request
            $.ajax({
                url: url,
                method: 'post',
                data: {
                    agency_id: agency_id,
                    show_all_pro: show_all_pro,
                    [csrfName]: csrfHash
                },
                dataType: 'json',
                success: function(response) {
                    $('#project_id').html('');
                    if (response != 0) {
                        // Add options
                        $('#project_id').html('');
                        $.each(response, function(index, data) {
                            $('#project_id').append('<option data-badge="" value="' + data['project_id'] + '" ' + selected + '>' + data['project_title'] + '</option>');
                        });
                    } else {
                        $('#project_id').html('');
                    }
                }
            });
        });


        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });

        $('#user_email').keyup(function() {
            var user_id = '';
            var user_email = $('#user_email').val();
            var user_id = $('#user_id').val();
            if (user_email != '') {
                $.ajax({
                    type: 'post',
                    url: '<?= base_url('Usersmaster/check_unique'); ?>',
                    data: {
                        user_email: user_email,
                        user_id: user_id
                    },
                    success: function(data) {
                        if (data == 1) {
                            $('#error_user_email').html("Email alredy exist");
                            $(':input[type="submit"]').prop('disabled', true);
                        } else {
                            $('#error_user_email').html("");
                            $(':input[type="submit"]').prop('disabled', false);
                        }
                    }
                })

            }

        });

        $('#user_mobile').keyup(function() {
            var user_id = '';
            var user_mobile = $('#user_mobile').val();
            var user_id = $('#user_id').val();
            if (user_mobile != '') {
                $.ajax({
                    type: 'post',
                    url: '<?= base_url('Usersmaster/check_unique'); ?>',
                    data: {
                        user_mobile: user_mobile,
                        user_id: user_id
                    },
                    success: function(data) {
                        if (data == 1) {
                            $('#error_user_mobile').html("Mobile alredy exist");
                            $(':input[type="submit"]').prop('disabled', true);
                        } else {
                            $('#error_user_mobile').html("");
                            $(':input[type="submit"]').prop('disabled', false);
                        }
                    }
                })

            }

        });

        $('#user_name').keyup(function() {
            var user_id = '';
            var user_name = $('#user_name').val();
            var user_id = $('#user_id').val();
            if (user_name != '') {
                $.ajax({
                    type: 'post',
                    url: '<?= base_url('Usersmaster/check_unique'); ?>',
                    data: {
                        user_name: user_name,
                        user_id: user_id
                    },
                    success: function(data) {
                        if (data == 1) {
                            $('#error_user_name').html("Username alredy exist");
                            $(':input[type="submit"]').prop('disabled', true);
                        } else {
                            $('#error_user_name').html("");
                            $(':input[type="submit"]').prop('disabled', false);
                        }
                    }
                })

            }

        });
    </script>
    <script>
        $(document).ready(function() {

            $(".dropify-message .file-icon p").text("Click here to upload image");

        });
    </script>

    <!-- user privilege model -->


    <!-- <div id="user-privilege" class="modal fade" role="dialog">
        <div class="modal-dialog">

            
            <div class="modal-content">
                <div class="modal-header bg-modal p-2">

                    <h6 class="modal-title text-light"><?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo " View Privilege";
                                                        else echo " Assign Privilege"; ?></h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form id="user_privilege_form">
                    <div class="modal-body" id="Ajax_body">

                    </div>
                    <div class="modal-footer text-center">
                        <button type="button" class="btn btn-primary text-center user_privilege_btn" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) { ?>
                    style="display:none"
                    <?php } ?>>Submit</button>
                    </div>
                </form>
            </div>

        </div>
    </div> -->

    <!-- user privilege model -->

    <script>
        $(document).on("click", ".user_privilege_btn", function() {
            var privilege_count = $('.children:checked').length;
            //alert(privilege_count);
            if (privilege_count == '') {
                $('#error_user_privilage').html('Please select atleast one permission');
                return false;
            } else {
                $('#error_user_privilage').html('');
                $('#user-privilege').modal('hide');
            }
        });
    </script>

</body>

</html>
