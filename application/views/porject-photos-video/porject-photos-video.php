<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Simhasth | Site Photos/ Videos </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="" name="description" />
    <meta content=" " name="author" />
    <link rel="stylesheet" href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" />
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <link rel="stylesheet" href="<?= base_url('new_assets/css/lightbox.min.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('new_assets/css/glightbox.min.css'); ?>" />
    <?php $this->load->view('common/dashhead'); ?>
</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main>
        <div class="page-header-view py-2 mb-3">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>Site Photos/ Videos </h2>
                </div>
                <!-- Breadcrumb menu -->
            </div>
        </div>
        <div class="container-fluid">
            <?php $accessModule = userPermissionAllMenue();  ?>
            <div class="reports__page">
                <div class="filter__report form-layout form-group-label mb-2">
                    <div class="row">

                        <div class="col-lg-8 col-md-8 col-sm-12">
                            <div class="form-group">
                                <label for="">Project</label>
                                <select name="f_project_id" class="form-control form-select" id="f_project_id">
                                    <option value="">Select Project</option>
                                    <?php if (!empty($ProjectList)) {
                                        foreach ($ProjectList as $dataVal) { ?>
                                            <option value="<?php echo $dataVal->project_id; ?>" <?= (!empty($_GET['prid']) && $_GET['prid'] == $dataVal->project_id) ? 'selected' : '' ?>>
                                                <?php echo $dataVal->project_title; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                                <span id="err_project_id"> </span>

                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="col">
                            <div class="btn-toolbar mt-4 mb-3 mb-md-0 mb-lg-0 mobile-btn-toolbar">
                                <button class="btn btn-primary submitBtn" onclick="ajax_by_dpt_data()">Search</button>
                                <button class="btn btn-warning ClearFilter" id="ClearFilter">Clear Filter</button>
                            </div>
                        </div>

                    </div>
                </div>

                 <?php if ($accessModule->edit_photo_video == 1 || $accessModule->upload_photo_video == 1) { ?>
                                    <div class="card shadow-none rounded-4 p-0 simastha-card bg-cs-light" id="formView" style="display:none;">
                                        <div class="card-body p-2 ">
                                            <div class="accordion filter-accordian dark-accordian-title" id="accordionSidebarCount">
                                                <a class="accordian-btn collapsed" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCount" aria-expanded="false" aria-controls="collapseFilterCount">
                                                    <i class="fas fa-camera-retro"></i>
                                                    <span>Add Photo/Video</span>
                                                </a>
                                                <div id="collapseFilterCount" class="collapse" aria-labelledby="headingFilterCount" data-parent="#accordionSidebarCount" style="">
                                                    <div class="filter-accordian-content">

                                                        <form method="post" id="addForm" enctype="multipart/form-data" novalidate>
                                                            <input type="hidden" name="photo_id" id="photo_id" value="">
                                                            <input type="hidden" name="project_id" id="project_id" value="">
                                                            <input type="hidden" name="department_id" id="department_id" value="">
                                                            <input type="hidden" name="executive_agency_id" id="executive_agency_id" value="">
                                                            <div class="row">
                                                                <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                                                    <div class="form-group">
                                                                        <label for="" class="form-label">Photo/Video Title</label>
                                                                        <input type="text" class="form-control photo_title" name="photo_title" placeholder="Enter Title here..." />
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-6 col-md-6 col-sm-6 col-12 desktop-view-only">
                                                                    <div class="form-group">
                                                                        <label for="" class="form-label">Upload Photo/Video<small class="text-danger ml-1">(Accepts only PNG and JPG)</small></label>
                                                                        <div class="upload__doc__field">
                                                                            <input type="file" id="fileInput" name="photo_name_web" class="form-control photo_name" accept=".jpeg, .jpg, .png, .mp4, .mov, .avi, .webm" />
                                                                            <div class="progress__bar" id="uploadProgress" style="display: none;">
                                                                                <div class="progress" style="height: 8px;">
                                                                                    <div id="progressBar" class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0"
                                                                                        aria-valuemin="0" aria-valuemax="100"></div>
                                                                                </div>
                                                                                <span id="progressText">0%</span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>


                                                                <!-- Only For mobile css -->
                                                                <div class="col-lg-12 col-md-12 col-sm-12 col-12 mobile-view-only">
                                                                    <div class="in-mobile-camera">
                                                                        <div class="form-group">
                                                                            <label for="" class="form-label">Upload Photo/Video<small class="text-danger ml-1">(Accepts only PNG and JPG)</small></label>
                                                                            <input type="file" name="photo_name_gallery" id="galleryUpload" accept=".jpeg, .jpg, .png, .mp4, .mov, .avi, .webm" style="display:none">

                                                                            <div id="append"> </div>
                                                                            <!-- <input type="file" name="photo_name_camera" id="cameraUpload" accept="image/*" capture="camera" style="display:none">
												 <input type="file" id="cameraVideo" accept="video/*" capture="environment" name="video_name_camera" style="display:none;">-->

                                                                            <input type="hidden" name="photo_latitude" id="photo_latitude" value="">
                                                                            <input type="hidden" name="photo_longitude" id="photo_longitude" value="">
                                                                            <div class="upload-picture form-mobile" id="uploadTrigger">
                                                                                <i class="fas fa-upload"></i><span class="text-bt">Upload Photo</span>
                                                                            </div>


                                                                            <div id="uploadMessage" class="w-100" style="margin-bottom:5px; font-weight:bold; color:#444; display:none;">
                                                                                Uploading, please wait...
                                                                            </div>
                                                                            <div class="progress__bar" id="uploadProgressMob" style="display: none;">
                                                                                <div class="progress" style="height: 8px;">
                                                                                    <div id="progressBarMob" class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0"
                                                                                        aria-valuemin="0" aria-valuemax="100"></div>
                                                                                </div>
                                                                                <span id="progressTextMob">0%</span>
                                                                            </div>



                                                                            <div class="upload-options" id="uploadOptions" style="display:none;">
                                                                                <span class="close__preview"><i class="fas fa-times"></i></span>
                                                                                <div class="btn-toolbar">
                                                                                    <!-- <button id="chooseGallery" type="button" class="btn btn-info btn-gallery"><i class="far fa-folder-open"></i>From Gallery</button>-->
                                                                                    <button id="chooseCamera" type="button" class="btn btn-info btn-camera"><i class="fas fa-camera"></i>From Camera For Photos</button>
                                                                                    <button id="chooseCameraVideo" type="button" class="btn btn-info btn-camera"><i class="fas fa-video"></i>From Camera For Video</button>
                                                                                </div>
                                                                            </div>

                                                                            <div class="preview__container" id="previewContainer" style="display:none;">
                                                                                <div class="preview__mobile__photo">
                                                                                    <div class="preview-card">
                                                                                        <div class="preview__header__pic">
                                                                                            <h2 class="preview-title">Preview</h2>
                                                                                            <span class="close__preview"><i class="fas fa-times"></i></span>
                                                                                        </div>
                                                                                        <div class="preview-card-body">
                                                                                            <div class="location-details" id="locationInfo">
                                                                                                <ul class="cordinates-view">
                                                                                                    <li>
                                                                                                        <span class="cordinate-lable">Latitude </span>
                                                                                                        <span id="latSpan" class="cordinate-value"></span>
                                                                                                    </li>
                                                                                                    <li>
                                                                                                        <span class="cordinate-lable">Longitude </span>
                                                                                                        <span id="longSpan" class="cordinate-value"></span>
                                                                                                    </li>
                                                                                                </ul>
                                                                                            </div>
                                                                                            <div class="preview-img">
                                                                                                <a id="mapLink" href="#" target="_blank" class="map-icon">
                                                                                                    <i class="fas fa-map-marked-alt"></i> Map
                                                                                                </a>
                                                                                                <img id="preview">
                                                                                                <video id="videoPreview" style="display:none; max-width:100%; height:auto;" controls></video>
                                                                                            </div>
                                                                                            <div class="btn-toolbar justify-content-center mt-2">
                                                                                                <button type="button" class="btn btn-info">Ok</button>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                                                    <div class="form-group">
                                                                        <button type="submit" class="btn btn-info">Submit</button>
                                                                        <button type="button" class="btn btn-warning ClearForm" id="ClearForm">Clear Form</button>
                                                                    </div>
                                                                </div>


                                                            </div>
                                                        </form>



                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>

                <div class="card shadow rounded-4 monitoring-card">
                    <div class="card-header">
                        <h2 class="card-title">List</h2>
                        <div class="btn-toolbar reports__exports__btns">
                            <div class="flexItemForPrint">

                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="reports__table__list" id="">
                            <div class="tiels-list__picture ">
                               

                                 <?php if ($accessModule->view_photo_video == 1) { ?>
                                    <div class="custom_scrollbar height_350 mb-3" id="putUlData">

                                    </div>

                                <?php } ?>

                                <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="imageModalLabel">Image Title</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <img src="" alt="Image" id="modalImage" class="img-fluid mb-3" />
                                                <p><strong>Created On:</strong> <span id="modalDate"></span></p>
                                                <p><strong>Created By:</strong> <span id="modalUser"></span></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>











                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>



    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js') ?>"></script>

    <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/lightbox.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>
    <script>
        $(document).ready(function() {

            let latitude = null,
                longitude = null;
            let uploadedFileName = "";

            function getGeoLocation(callback) {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function(position) {
                        latitude = position.coords.latitude.toFixed(6);
                        longitude = position.coords.longitude.toFixed(6);
                        callback();
                    }, function(error) {
                        alert("Error getting location: " + error.message);
                        callback();
                    });
                } else {
                    alert("Geolocation not supported");
                    callback();
                }
            }

            $("#uploadTrigger").click(function() {
                $("#uploadOptions").fadeIn();
            });

            $("#chooseGallery").click(function() {
                getGeoLocation(function() {
                    $("#galleryUpload").click();
                    $("#uploadOptions").hide();
                });
            });

            // $("#chooseCamera").click(function(){
            // getGeoLocation(function(){
            // $("#cameraUpload").click();
            // $("#uploadOptions").hide();
            // });
            // });
            // $("#chooseCameraVideo").click(function(){
            // getGeoLocation(function(){
            // $("#cameraVideo").click();
            // $("#uploadOptions").hide();
            // });
            // });



            $("#chooseCamera").click(function() {
                getGeoLocation(function() {
                    $("#append").html(''); // purana input hatao
                    let $input = $('<input type="file" name="photo_name_camera" accept="image/*" capture="camera" style="display:none;">');
                    $("#append").append($input);

                    $input.on("change", function(event) {
                        let file = event.target.files[0];
                        if (file) {
                            let reader = new FileReader();
                            reader.onload = function(e) {
                                $("#preview").attr("src", e.target.result).show();
                                $("#videoPreview").hide().attr("src", "");
                                $("#latSpan").text(latitude);
                                $("#longSpan").text(longitude);
                                $("#photo_latitude").val(latitude);
                                $("#photo_longitude").val(longitude);
                                $("#locationInfo").show();
                                $("#mapLink").attr("href", `https://www.google.com/maps?q=${latitude},${longitude}`);
                                $("#previewContainer").fadeIn();
                                if (file) {
                                    $("#uploadTrigger .text-bt").text(file.name); // naam show inside button
                                }


                            };
                            reader.readAsDataURL(file);
                        }
                    });

                    $input.click(); // camera open
                    $("#uploadOptions").hide(); // modal close
                });
            });

            $("#chooseCameraVideo").click(function() {
                getGeoLocation(function() {
                    $("#append").html('');
                    let $input = $('<input type="file" name="video_name_camera" accept="video/*" capture="camcorder" style="display:none;">');
                    $("#append").append($input);

                    $input.on("change", function(event) {
                        let file = event.target.files[0];
                        if (file) {
                            let reader = new FileReader();
                            reader.onload = function(e) {
                                $("#videoPreview").attr("src", e.target.result).show();
                                $("#preview").hide().attr("src", "");
                                $("#latSpan").text(latitude);
                                $("#longSpan").text(longitude);
                                $("#photo_latitude").val(latitude);
                                $("#photo_longitude").val(longitude);
                                $("#locationInfo").show();
                                $("#mapLink").attr("href", `https://www.google.com/maps?q=${latitude},${longitude}`);
                                $("#previewContainer").fadeIn();
                            };
                            reader.readAsDataURL(file);
                            if (file) {
                                $("#uploadTrigger .text-bt").text(file.name); // naam show inside button
                            }
                        }
                    });

                    $input.click(); // video camera open
                    $("#uploadOptions").hide(); // modal close
                });
            });






            // $("#chooseCamera").click(function(){
            // getGeoLocation(function(){
            // let $input = $("#cameraUpload");
            // $input.val("");   
            // $input.click(); 
            // $("#uploadOptions").hide();
            // });
            // });

            // $("#chooseCameraVideo").click(function(){
            // getGeoLocation(function(){
            // let $input = $("#cameraVideo");
            // $input.val(""); 
            // $input.click();
            // $("#uploadOptions").hide();
            // });
            // });


            /*
                $("#galleryUpload, #cameraUpload, #cameraVideo").on("change", function(event) {
                let file = event.target.files[0];
                if (file) {
                    uploadedFileName = file.name; // store filename
                    let reader = new FileReader();
                    reader.onload = function(e) {
                       // $("#preview").attr("src", e.target.result);
            		   
            		   if(file.type.startsWith("image/")){
                            $("#preview").attr("src", e.target.result).show();
                            $("#videoPreview").hide().attr("src", "");
                        } 
                        else if(file.type.startsWith("video/")){
                            // Agar file video hai
                            $("#videoPreview").attr("src", e.target.result).show();
                            $("#preview").hide().attr("src", "");
                        }
            			

                        if (event.target.id === "cameraUpload" || event.target.id === "cameraVideo") {
                            // Camera upload → Show lat/long
                            $("#latSpan").text(latitude);
                            $("#longSpan").text(longitude);
                            $("#photo_latitude").val(latitude);
                            $("#photo_longitude").val(longitude);
                            $("#locationInfo").show();  // show location details
                        } else {
                            // Gallery upload → Hide lat/long and clear values
                            $("#latSpan").text("");
                            $("#longSpan").text("");
                            $("#photo_latitude").val("");
                            $("#photo_longitude").val("");
                            $("#locationInfo").hide(); // hide location details
                        }

                        $("#mapLink").attr("href", `https://www.google.com/maps?q=${latitude},${longitude}`);
                        $("#previewContainer").fadeIn();
                    }
                    reader.readAsDataURL(file);
                }
            });
            */

            // OK button - set filename in uploadTrigger
            $(document).on("click", "#previewContainer .btn-info", function() {
                if (uploadedFileName) {
                    $("#uploadTrigger .text-bt").text(uploadedFileName);
                }
                $("#previewContainer").fadeOut();
            });


            // Close & reset preview
            function resetUploadFields() {
                $("#galleryUpload").val("");
                $("#cameraUpload").val("");
                $("#preview").attr("src", "");
                $("#latSpan").text("");
                $("#longSpan").text("");
                uploadedFileName = "";
            }
            $(document).on("click", ".close__preview", function() {
                $("#previewContainer").fadeOut(300, function() {
                    $(this).hide();
                    resetUploadFields();
                });

                $("#uploadOptions").fadeOut(300, function() {
                    $(this).hide();
                    resetUploadFields();
                });
            });

        });
    </script>



    <script>
        $(document).ready(function() {
            $('#fileInput').on('change', function() {
                var progress = 0;
                var progressBar = $('#progressBar');
                var progressBarMob = $('#progressBarMob');
                var progressText = $('#progressText');
                var progressTextMob = $('#progressTextMob');
                var uploadProgress = $('#uploadProgress');
                var uploadProgressMob = $('#uploadProgressMob');

                progressBarMob.css('width', '0%');
                progressBar.css('width', '0%');
                progressText.text('0%');
                progressTextMob.text('0%');
                uploadProgressMob.show();

                var simulate = setInterval(function() {
                    progress += 1;
                    progressBar.css('width', progress + '%');
                    progressBarMob.css('width', progress + '%');
                    progressBar.attr('aria-valuenow', progress);
                    progressBarMob.attr('aria-valuenow', progress);
                    progressText.text(progress + '%');
                    progressTextMob.text(progress + '%');

                    if (progress >= 100) {
                        clearInterval(simulate);
                        setTimeout(function() {
                            uploadProgress.fadeOut();
                            uploadProgressMob.fadeOut();
                        }, 1000);
                    }
                }, 30);
            });
        });
    </script>



    <script>
        $(document).ready(function() {
            let $sidebar = $('#addProjectSecLabel');
            $(window).on('scroll', function() {
                let scrollTop = $(window).scrollTop();

                if (scrollTop > 100) {
                    $sidebar.addClass('scrolled');
                } else {
                    $sidebar.removeClass('scrolled');
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $("#addForm").on("submit", function(e) {
                e.preventDefault();

                var formData = new FormData(this);
                loader(1);
                $.ajax({
                    url: "<?php echo base_url('ProjectPhotos/store'); ?>", // Controller/Method
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: "json",
                    beforeSend: function() {
                        $("#uploadProgress, #uploadProgressMob, #uploadMessage").show();
                        $("#progressBar, #progressBarMob").css("width", "0%");
                        $("#progressText, #progressTextMob").text("0%");
                        $("#uploadMessage").text("Uploading, please wait...");
                    },
                    xhr: function() {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                var percent = Math.round((evt.loaded / evt.total) * 100);
                                $("#progressBar, #progressBarMob").css("width", percent + "%");
                                $("#progressText, #progressTextMob").text(percent + "%");
                            }
                        }, false);
                        return xhr;
                    },
                    success: function(res) {
                        if (res.status == "success") {
                            Swal.fire('Success', 'File Uploaded successfully!', 'success');
                            $("#uploadMessage").text("Upload complete!");

                            $("#addForm")[0].reset();
                            $("#uploadProgress,#uploadMessage").hide();
                            $("#uploadProgressMob").hide();
                            $(".text-bt").text('');
                            $("#textphoto_latitudebt").val('');
                            $("#photo_longitude").val('');
                            $("#galleryUpload").val('');
                            $("#cameraUpload").val('');
                            $("#cameraVideo").val('');

                            if (isAndroidWebView()) {
                                var f_project_id = $('#f_project_id').val();
                                location.href = '<?= base_url('ProjectPhotos/ProjectPhotoVideo') ?>?prid=' + f_project_id;
                            }
                            ajax_by_dpt_data()
                        } else {
                            $("#uploadMessage").text("Upload failed!");
                            Swal.fire('Error', res.message, 'error');
                            // alert(res.message);
                        }
                        loader(0);
                    },
                    error: function() {
                        alert("Something went wrong, please try again!");
                    }
                });
            });


            var f_project_id = $('#f_project_id').val();
            if (f_project_id != "") {
                ajax_by_dpt_data();
            }

            function isAndroidWebView() {
                let ua = navigator.userAgent || "";
                return /Android/.test(ua) && /wv|Version\/\d+\.\d+/.test(ua);
            }
            if (isAndroidWebView()) {
                $("#chooseCameraVideo").hide();
            }




        });




        $(document).on('click', '.deleteProjectPhotoRow', function(e) {
            e.preventDefault();
            var rowId = $(this).data("rowid");
            swal({
                title: 'Are you sure you want to delete?',
                text: "",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Delete'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        url: "<?php echo base_url('ProjectPhotos/delete'); ?>",
                        type: "POST",
                        data: {
                            id: rowId
                        },
                        dataType: "json",
                        success: function(response) {
                            if (response.status == 1) {
                                Swal.fire('Deleted!', 'File has been deleted.', 'success');
                                setTimeout(function() {
                                    ajax_by_dpt_data()
                                }, 1000);
                            } else {
                                Swal.fire('Error', response.message || 'Delete failed.', 'error');
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire('Error', 'AJAX Error: ' + error, 'error');
                        }
                    });
                }
            })
        });






        $(document).on('click', '.editBtn', function() {
            // Get values from data- attributes
            var projectId = $(this).data('project_id');
            var departmentId = $(this).data('department_id');
            var executiveAgencyId = $(this).data('executive_agency_id');
            var title = $(this).data('title');
            var rowid = $(this).data('rowid');

            // Set values in form fields
            $('#project_id').val(projectId);
            $('#department_id').val(departmentId);
            $('#executive_agency_id').val(executiveAgencyId);
            $('.photo_title').val(title);
            $('#photo_id').val(rowid);

            $("html, body").animate({
                    scrollTop: $("#formView").offset().top
                },
                600 // speed
            );

            // Show the form card
            $('#formView').show();

            // Optionally expand accordion if collapsed
            $('#collapseFilterCount').collapse('show');
        });
    </script>

    <script>
        $(document).ready(function() {



            const dropdownConfigs = {
                '#f_project_id': 'Select Project'
            };

            $.each(dropdownConfigs, function(id, placeholder) {
                $(id).multiselect({
                    includeSelectAllOption: true,
                    enableFiltering: true,
                    enableCaseInsensitiveFiltering: true,
                    buttonWidth: '100%',
                    nonSelectedText: placeholder,
                    allSelectedText: 'All Selected',
                    nSelectedText: 'selected'
                });
            });


            $("#ClearFilter").on('click', function() {
                $('#f_project_id').val('');
                $('#f_project_id').multiselect('rebuild');
                const dropdownConfigs = {
                    '#f_project_id': 'Select Project'
                };
                $('#formView').hide();
                $('#putUlData').html('');

            });


        });


        function ajax_by_dpt_data() {
            $("#err_msg").html('');
            var f_project_id = $('#f_project_id').val();
            if (!f_project_id) {
                Swal.fire('Missing Information', 'Please select a project before proceeding.', 'error');
                return false
            }
            $('#project_id').val(f_project_id);
            $('#putUlData').html('Loading Data');
            $('#photo_id').val('');
            $('#formView').show();
            $("#uploadMessage").hide();
            $("#uploadMessage").text("");
            loader(1);
            $.ajax({
                type: "POST",
                url: "<?= base_url('ProjectPhotos/AjaxProjectPhotoVideo'); ?>",
                data: {
                    project_id: f_project_id,
                    '<?= $this->security->get_csrf_token_name(); ?>': "<?= $this->security->get_csrf_hash(); ?>"
                },
                success: function(response) {
                    loader(1);
                    //response = JSON.parse(response);
                    $('#putUlData').html(response);
                    loader(0);
                    var lightbox = GLightbox({
                        selector: '.glightbox'
                    });
                }
            });
        }

        $("#ClearForm").on('click', function() {
            $("#addForm")[0].reset();
            $("#photo_id").val('');
            $("#uploadProgress,#uploadMessage").hide();
            $("#uploadProgressMob").hide();
            $(".text-bt").text('');
            $("#textphoto_latitudebt").val('');
            $("#photo_longitude").val('');
            $("#galleryUpload").val('');
            $("#cameraUpload").val('');
            $("#cameraVideo").val('');


            //ajax_by_dpt_data();
        });
    </script>




</body>

</html>