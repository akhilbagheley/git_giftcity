 <!-- DataTables CSS -->
 <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
 <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
 <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
 <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />


 <script src="<?= base_url('new_assets/js/lightbox.min.js'); ?>"></script>
 <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>


 <!-- DataTables JS -->
 <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
 <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
 <!-- DataTables Buttons extension -->
 <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
 <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
 <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
 <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
 <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
<script>
  $(document).on('click', '.dialougeCloseBtn', function () {
    $('.simhasth-dialouge-box').fadeOut(300);
  });
</script>
 <script>
     $("#closeNotice").on("click", function() {
         $("#noticeCard").addClass("hide");
         setTimeout(() => {
             $("#noticeCard").hide();
         }, 400);
     });

     $(document).ready(function() {

         function updateProjectSubAreaType() {
             var areaType = $('#project_area_type').val();
             var showSubAreaType = areaType === 'SEZ' || areaType === 'SEZ & DTA' || areaType === 'Both';

             $('#project_sub_area_type_group').toggleClass('d-none', !showSubAreaType);
             if (!showSubAreaType) {
                 $('#project_sub_area_type').val('');
             }
         }

         $('#project_area_type').on('change', updateProjectSubAreaType);
         updateProjectSubAreaType();

         $('#noc_not_required_chk').on('change', function() {
             // checkbox checked = 1, unchecked = 0
             let val = $(this).is(':checked') ? 1 : 0;
             $('#noc_not_required').val(val);

             // auto click Update button
             $('#project_submit').trigger('click');
         });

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

         $("#chooseCamera").click(function() {
             getGeoLocation(function() {
                 $("#cameraUpload").click();
                 $("#uploadOptions").hide();
             });
         });

         // $("#galleryUpload, #cameraUpload").on("change", function(event){
         //     let file = event.target.files[0];
         //     if(file){
         //         uploadedFileName = file.name; // store filename
         //         let reader = new FileReader();
         //         reader.onload = function(e){
         //             $("#preview").attr("src", e.target.result);

         //             $("#latSpan").text(latitude);
         //             $("#longSpan").text(longitude);
         //             $("#photo_latitude").val(latitude);
         //             $("#photo_longitude").val(longitude);


         //             $("#mapLink").attr("href", `https://www.google.com/maps?q=${latitude},${longitude}`);
         //             $("#previewContainer").fadeIn();
         //         }
         //         reader.readAsDataURL(file);
         //     }
         // });


         $("#galleryUpload, #cameraUpload").on("change", function(event) {
             let file = event.target.files[0];
             if (file) {
                 uploadedFileName = file.name; // store filename
                 let reader = new FileReader();
                 reader.onload = function(e) {
                     $("#preview").attr("src", e.target.result);

                     if (event.target.id === "cameraUpload") {
                         // Camera upload → Show lat/long
                         $("#latSpan").text(latitude);
                         $("#longSpan").text(longitude);
                         $("#photo_latitude").val(latitude);
                         $("#photo_longitude").val(longitude);
                         $("#locationInfo").show(); // show location details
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
     var lightbox = GLightbox({
         selector: '.glightbox-video'
     });
 </script>
 <script>
     $(document).ready(function() {
         $('#fileInput').on('change', function() {
             var progress = 0;
             var progressBar = $('#progressBar');
             var progressText = $('#progressText');
             var uploadProgress = $('#uploadProgress');

             progressBar.css('width', '0%');
             progressText.text('0%');
             uploadProgress.show();

             var simulate = setInterval(function() {
                 progress += 1;
                 progressBar.css('width', progress + '%');
                 progressBar.attr('aria-valuenow', progress);
                 progressText.text(progress + '%');

                 if (progress >= 100) {
                     clearInterval(simulate);
                     setTimeout(function() {
                         uploadProgress.fadeOut();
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
 <!-- at Add Time Only Basic Info Tab Active Start -->
 <script>
     var isUpdate = <?= (isset($project) && !empty($project)) ? 'true' : 'false'; ?>;
     $(document).ready(function() {
         if (!isUpdate) {
             // Disable all tabs except the first one
             $('#projectTabs .nav-link').not('#basic-info-tab').addClass('disabled-tab');

             // Prevent clicking on them
             $('#projectTabs .nav-link.disabled-tab').on('click', function(e) {
                 e.preventDefault();
                 return false;
             });
         }


         $('.form-control').on('blur', function() {
             const fieldId = $(this).attr('id');
             const value = $(this).val().trim();

             if (value !== '') {
                 $(`#error_${fieldId}.text-danger`).html('');
             }
         });


         $('.nav-link').on('click', function() {

             const tabId = $(this).attr('id');
             if (tabId === 'photos-tab') {
                 $('#project_submit').hide(); // or use .css('display', 'none');
             } else if (tabId === 'kpi-tab') {
                 $('#project_submit').hide(); // or use .css('display', 'none');
             } else if (tabId === 'nocs-tab') {
                 $('#project_submit').hide(); // or use .css('display', 'none');
             } else if (tabId === 'manpower_machinery-tab') {
                 $('#project_submit').hide(); // or use .css('display', 'none');
             }else if (tabId === 'financial-plan-tab') {
                 $('#project_submit').hide(); // or use .css('display', 'none');
             } else {
                 $('#project_submit').show(); // or use .css('display', 'block');
             }
         });
     });
 </script>

 <!-- at Add Time Only Basic Info Tab Active END -->

 <script>
     $(document).ready(function() {
         let $tabs = $('#projectTabs .nav-link');
         let currentIndex = $tabs.index($('#projectTabs .nav-link.active'));

         function updateCurrentLabel() {
             $('#currentTabLabel').text($tabs.eq(currentIndex).text().trim());
         }

         function updateButtonStates() {
             $('#prevTab').prop('disabled', currentIndex === 0);
             $('#nextTab').prop('disabled', currentIndex === $tabs.length - 1);
         }

         function switchTab(index) {
             if (index >= 0 && index < $tabs.length) {
                 $tabs.eq(index).tab('show');
             }
         }

         $('#nextTab').click(function() {
             if (currentIndex < $tabs.length - 1) {
                 currentIndex++;
                 switchTab(currentIndex);
                 updateCurrentLabel();
                 updateButtonStates();
             }
         });

         $('#prevTab').click(function() {
             if (currentIndex > 0) {
                 currentIndex--;
                 switchTab(currentIndex);
                 updateCurrentLabel();
                 updateButtonStates();
             }
         });

         $tabs.on('shown.bs.tab', function() {
             currentIndex = $tabs.index($(this));
             updateCurrentLabel();
             updateButtonStates();
         });

         // Initial setup
         updateCurrentLabel();
         updateButtonStates();

         // Restore active tab from localStorage
         var activeTab = localStorage.getItem('activeProjectTab');
         if (activeTab) {
             $('#projectTabs a[href="' + activeTab + '"]').tab('show');
             let activeTabId = $('.nav-link.active').attr('id');
             if (activeTabId === 'photos-tab') {
                 $('#project_submit').hide(); // or use .css('display', 'none');
             } else if (activeTabId === 'kpi-tab') {
                 $('#project_submit').hide(); // or use .css('display', 'none');
             } else if (activeTabId === 'manpower_machinery-tab') {
                 $('#project_submit').hide(); // or use .css('display', 'none');
             }else if (activeTabId === 'financial-plan-tab') {
                 $('#project_submit').hide(); // or use .css('display', 'none');
             } else {
                 $('#project_submit').show(); // or use .css('display', 'block');
             }

         }

         // On tab click, store the selected tab
         $('#projectTabs a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
             var target = $(e.target).attr('href'); // e.g., #features
             localStorage.setItem('activeProjectTab', target);
         });

         var isUpdate = <?= (isset($project) && !empty($project)) ? 'true' : 'false'; ?>;
         if (!isUpdate) {
             setTimeout(function() {
                 // Remove active classes from all tabs and tab panes
                 $('.nav-link').removeClass('active');
                 $('.tab-pane').removeClass('active show');

                 // Activate Basic Info tab and pane
                 $('#basic-info-tab').addClass('active');
                 $('#basic-info').addClass('active show');
             }, 200); // delay in milliseconds, adjust if needed
         }
     });

     $(document).on('click', '#photo_submit', function() {
         $("#project_submit").click();
     });
 </script>


 <script>
     $(document).ready(function() {
         //  Project Monitoring List
         $('#projectMonitoringListZoomBtn').on('click', function() {
             $('#projectMonitoringListZoomSection').toggleClass('fullscreen');
             $('#projectMonitoringListZoomIcon').toggleClass('fa-expand fa-compress');
         });

     });
 </script>
 <script>
     $(document).ready(function() {
         $('#project_start_date, #project_completion_date').datepicker({
             format: 'dd-mm-yyyy',
             autoclose: true,
             todayHighlight: true
         }).on('show', function(e) {
             let input = $(this);
             let offset = input.offset();
             $('.datepicker').css({
                 top: offset.top + input.outerHeight(),
                 left: offset.left
             });
         });
     })
     $(".custom-file-input").on("change", function() {
         var fileName = $(this).val().split("\\").pop();
         $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
     });


     // group project jQuery
     $(document).ready(function() {

         $('#project_start_date, #project_completion_date').datepicker({
             format: 'dd-mm-yyyy',
             autoclose: true,
             todayHoghlight: true
         })

         function restrictInput(event) {
             var inputChar = String.fromCharCode(event.which);
             var currentValue = $(this).val();

             // Allow digits (0-9) and a single decimal point
             if ((inputChar >= '0' && inputChar <= '9') || inputChar === '.') {
                 // Allow only one decimal point
                 if (inputChar === '.' && currentValue.indexOf('.') !== -1) {
                     event.preventDefault(); // Prevent adding more than one decimal point
                 }
             } else {
                 event.preventDefault(); // Prevent any other characters
             }
         }

         // Apply the restriction to both input fields
         $('#physical_progress').on('keypress', restrictInput);
         $('#financial_progress').on('keypress', restrictInput);


         $('#physical_progress').on('input', function() {
             var value = parseFloat($(this).val());
             // Check if value is greater than 100
             if (value > 100) {
                 $(this).val(100);
                 $(this).addClass('is-invalid'); // Add red border to input
                 $('#err_physical_progress').text("Value can't be more than 100%"); // Show error message
             } else {
                 $(this).removeClass('is-invalid'); // Remove red border if value is valid
                 $('#err_physical_progress').text(""); // Clear error message
             }
         });

         $('#financial_progress').on('input', function() {
             
            var agreementAmount = parseFloat($('#agreement_amount').val());
            var value = parseFloat($(this).val());

            // Check if Agreement Amount is empty or 0
            if (!agreementAmount || agreementAmount <= 0) {
                $(this).val('');
                $(this).addClass('is-invalid');
                $('#err_financial_progress').text("Firstly fill the Agreement Amount");
                return;
            }

             // Check if value is greater than 100
             if (value > 100) {
                 $(this).val(100);
                 $(this).addClass('is-invalid'); // Add red border to input
                 $('#err_financial_progress').text("Value can't be more than 100%"); // Show error message
             } else {
                 $(this).removeClass('is-invalid'); // Remove red border if value is valid
                 $('#err_financial_progress').text(""); // Clear error message
             }


         });



         $('.basicInformationReadOnly').attr('readonly', true);
         $('.basicInformationReadOnly').css('pointer-events', 'none');
         $('.basicInformationDisabledOnly').attr('disabled', true);
         <?php if ($mode == 'viewOnly') { ?>
             $('input, textarea, select').each(function() {
                 $(this).attr('readonly', true); // for text inputs and textareas
                 $(this).attr('disabled', true); // for selects and other controls
                 $('input[type="file"]').hide();
                 $('input[type="button"]').hide();
                 $('.viewOnly').hide();
                 $('.deleteProjectPhotoRow').hide();
             });
         <?php } ?>
         // $(".select_yes_group").hide();
         // $("#select_primary").hide();
         // $("#select_secondary").hide();

         $("input[name='is_group_project']").change(function() {
             if ($("#group").is(":checked")) {
                 $(".select_yes_group").show();
             } else {
                 $(".select_yes_group").hide();
                 $("#pro_group_type").val('0');
                 $('#group_name').val('');
                 $('#group_pro_id').val('');
                 $("#select_primary").hide();
                 $("#select_secondary").hide();
             }
         });
         // disable select2
         $('.js-select2').on('select2:opening', function(e) {
             if ($(this).hasClass('basicInformationReadOnly')) {
                 e.preventDefault(); // Prevent the dropdown from opening
             }
         });
         $('.js-select2').on('select2:unselecting', function(e) {
             if ($(this).hasClass('basicInformationReadOnly')) {
                 e.preventDefault(); // Prevent the dropdown from opening
             }
         });
         // project type select
         $("#pro_group_type").change(function() {
             let selectedValue = $(this).val();
             if (selectedValue == "1") {
                 $("#select_primary").show();
                 $("#select_secondary").hide();
             } else if (selectedValue == "2") {
                 $("#select_primary").hide();
                 $("#select_secondary").show();
             } else {
                 $("#select_primary").hide();
                 $("#select_secondary").hide();
             }
         });

         function updateAgencySelection() {
             let leadDeptId = $('#project_department_id').val();
             let execAgencyId = $('#executing_agency_id').val();

             // Get current selected values (if any)
             let currentValues = $('#agency_id').val() || [];

             // Add new values if they exist and not already selected
             let newValues = [...new Set([
                 ...currentValues,
                 ...(leadDeptId ? [leadDeptId] : []),
                 ...(execAgencyId ? [execAgencyId] : [])
             ])];

             // Set and trigger change
             $('#agency_id').val(newValues).trigger('change');
         }

        //  function calculateFundDisbursed() {

        //         var agreementAmount = parseFloat($('#agreement_amount').val());
        //         var financialProgress = parseFloat($('#financial_progress').val());
        //         // Check if both values exist and valid
        //         if (!isNaN(agreementAmount) && agreementAmount > 0 &&
        //             !isNaN(financialProgress) && financialProgress >= 0) {
        //             var agreementAmountVal = agreementAmount * 1.18;
        //             var fundDisbursed = (agreementAmountVal * financialProgress) / 100;
        //             // Round value
        //             var roundedValue = Math.round(fundDisbursed);
        //             $('#fund_disbursed').val(roundedValue);
        //             $('#fund_disbursed_text').val(roundedValue);
        //             let roundedValuedAmountWords = numberToWords(roundedValue);
        //              $('#fund_disbursed_in_word').html(roundedValuedAmountWords);
        //         } else {
        //             // Clear if invalid
        //             $('#fund_disbursed').val('');
        //             $('#fund_disbursed_text').val('');
        //             $('#fund_disbursed_in_word').html('');
        //         }
        //  }


        // // Trigger on both fields change
        // $('#agreement_amount, #financial_progress').on('input', function () {
        //     calculateFundDisbursed();
        // });

       // calculateFundDisbursed();
         // Trigger update on change of either dropdown
         $('#project_department_id, #executing_agency_id').on('change', updateAgencySelection);


           function numberToWords(num) {
                    if (num === 0) return 'zero';

                    const a = ['', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten',
                        'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen',
                        'eighteen', 'nineteen'
                    ];
                    const b = ['', '', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety'];

                    function twoDigitWords(n) {
                        if (n < 20) return a[n];
                        else return b[Math.floor(n / 10)] + (n % 10 !== 0 ? ' ' + a[n % 10] : '');
                    }

                    function threeDigitWords(n) {
                        let word = '';
                        if (Math.floor(n / 100) > 0) {
                        word += a[Math.floor(n / 100)] + ' hundred ';
                        }
                        if (n % 100 > 0) {
                        word += twoDigitWords(n % 100);
                        }
                        return word.trim();
                    }

                    let str = '';
                    const crore = Math.floor(num / 10000000);
                    num %= 10000000;
                    const lakh = Math.floor(num / 100000);
                    num %= 100000;
                    const thousand = Math.floor(num / 1000);
                    num %= 1000;
                    const hundred = num;

                    if (crore > 0) str += threeDigitWords(crore) + ' crore ';
                    if (lakh > 0) str += threeDigitWords(lakh) + ' lakh ';
                    if (thousand > 0) str += threeDigitWords(thousand) + ' thousand ';
                    if (hundred > 0) str += threeDigitWords(hundred);

                    return str.trim();
                    }
     });
 </script>
 <?php
    $RowCount = 1;
    if (!empty($selected_agencies)) {
        $RowCount = count($selected_agencies);
    }

    ?>
 <script>
     function fixDelete() {
         var elements = $('.addtrackrowwrapper');
         $.each(elements, function(i, v) {

             var elementLength = $(v).find('.addtrackrow').length;
             // console.log(v, "element");
             if (elementLength == 1) {
                 var deleteBtn = $(v).find('.btn-delete-track')[0];
                 $(deleteBtn).hide();
                 // console.log(deleteBtn, "deleteBtn");
             }
         });
     }
     $(document).ready(function() {

         var selected_agency_ids = $('#agency_id').val();
         var already_agency_ids_selected = $('#budget_type_selected_already').val();
         changeBudgetTypeDropdown(selected_agency_ids, already_agency_ids_selected);


         fixDelete();

         
         $('body').on('click', '.btn-delete', function() {
             var btnId = $(this).attr('id');
             $("." + btnId + "").remove();
         });


         // add track 

         function addtrack(clickBtn1, container1) {
             var i = '<?= $RowCount ?>';
             //$(document).on('change','.havetrack',function() {
             $(document).on('click', '.' + clickBtn1, function(event) {
                 i++;
                 // console.log('hit' + i);
                 var index = $(this).attr('data-cIndex');
                 // alert(index);
                 var data = '<div class="row ' + clickBtn1 + '-' + i +
                     ' mb-4 addtrackrow"><label class="col-form-label col-md-1">Track name</label><div class="col-md-3"><input type="text" name="project_track[' +
                     index + '][]" class="form-control tracks" placeholder=" Track name" rowcount="' +
                     i + '" id="project_track_title' + i + '"><span id="error_project_track_title' + i +
                     '" class="text-danger"></span></div><div class="col-md-3 "><div class="row"><label class="col-form-label col-md-6 pr-0">Weightage (%)</label><div class="col-md-6"><input type="text" name="project_track_weighted[' +
                     index +
                     '][]" class="form-control weighted" placeholder="Weightage" onkeypress="onlynumeric(event)" id="project_track_weighted' +
                     i + '"><span id="error_project_track_weighted' + i +
                     '" class="text-danger"></span</div></div></div></div><div><a class="btn btn-danger btn-delete-track " title="Delete Track" id="' +
                     clickBtn1 + '-' + i + '"><i class="fas fa-trash"></i></a></div></div>';

                 $(this).parents('.' + container1).append(data);
                 // console.log($(this).parents('.addtrackrowwrapper').find('.addtrackrow').length);
                 if ($(this).parents('.addtrackrowwrapper').find('.addtrackrow').length == 1) {
                     $(this).parents('.addtrackrowwrapper').find('.btn-delete-track').hide();
                 } else if ($(this).parents('.addtrackrowwrapper').find('.addtrackrow').length > 1) {
                     $(this).parents('.addtrackrowwrapper').find('.btn-delete-track').show();
                 }
             });
         }
         $(document).on('click', '.btn-delete-track', function() {

             var btnId = $(this).attr('id');
             if ($(this).parents('.addtrackrowwrapper').find('.addtrackrow').length <= 2) {
                 // console.log($(this).parents('.addtrackrowwrapper').find('.btn-delete-track').length);
                 $(this).parents('.addtrackrowwrapper').find('.btn-delete-track').hide();
             } else if ($(this).parents('.addtrackrowwrapper').find('.addtrackrow').length > 2) {
                 $(this).parents('.addtrackrowwrapper').find('.btn-delete-track').show();
             }
             $(this).parents(".addtrackrowwrapper").find('.' + btnId).remove();
         });
         addtrack('addtrackbtn', 'addtrackrowwrapper');
     });


     $("#project_submit").show();
     $("#load_icon").hide();
     /* ==================Add Bulk Task here =============================  */
     $(document).on("click", "#project_submit", function() {
         var is_form_valid = true;
         var agency_id = $('#agency_id').val();
         var project_title = $('#project_title').val();
         var project_code = $('#project_code').val();
         var project_category_id = $('#project_category_id').val();
         var project_department_id = $('#project_department_id').val();
         var executing_agency_id = $('#executing_agency_id').val();
         var project_start_date = $('#project_start_date').val();
         var project_completion_date = $('#project_completion_date').val();
         var project_budget_cost = parseFloat($('#project_budget_cost').val());
         var project_document = $('#project_document').val();
         var project_dependency = $('input[name="project_dependency"]:checked').val();
         var project_dependency_ids = $('#dependent-project').val();
         var contact_user_id = $('#contact_user_id').val();
         var finance_contact_user_id = $('#finance_contact_user_id').val();
         var contractor_contact_user_id = $('#contractor_contact_user_id').val();
         var noc_not_required = $('#noc_not_required').val();


         let isValid = true; // Assume form is valid initially

         // Project Title
         if (project_title == '') {
             $('#error_project_title').html('Please enter Project name');
             isValid = false;
         } else {
             $('#error_project_title').html('');
         }

         // Project Category
         if (project_category_id == '') {
             $('#error_project_category_id').html('Please enter Project Category');
             isValid = false;
         } else {
             $('#error_project_category_id').html('');
         }

         // Department
         if (project_department_id == '') {
             $('#error_project_department_id').html('Please select any department');
             isValid = false;
         } else {
             $('#error_project_department_id').html('');
         }

         // Executing Agency
         if (executing_agency_id == '') {
             $('#error_executing_agency_id').html('Please select Executing Agency');
             isValid = false;
         } else {
             $('#error_executing_agency_id').html('');
         }

         // Scroll to first error field if invalid
         if (!isValid) {
             // Find the first element with an error message
             const firstError = $('.text-danger:contains("Please")').first().prev();
             if (firstError.length) {
                 $('html, body').animate({
                     scrollTop: firstError.offset().top - 190
                 }, 'slow');
             }
             return false;
         }


         if (agency_id == '') {
             $('#error_agency_id').html('Please select funding Agency');
             //swal('','Please select funding partner','error');
             $('html,body').animate({
                 scrollTop: $("#agency_id").offset().top - 190
             }, 'slow');
             return false;
         } else {
             $('#error_agency_id').html('');
         }

         var a1 = 0;
         var error1 = 'no';
         project_stage_weighted_total = 0;
         project_track_weighted_total = 0;
         // return false;
         if (error1 == 'yes') {
             return false;
         }


         // stage validation start-------------------
         var project_stage_weighted = $('input[name="project_stage_weighted[]"]');
         var fundStageIds = [];
         var total_project_stage_weighted = 0;
        

         let file1 = $('#fileInput').val();
         let file2 = $('#galleryUpload').val();
         let file3 = $('#cameraUpload').val();
         let photoTitle = $.trim($('.photo_title').val());

         // Check condition: If any file is selected and title is empty
         if ((file1 !== '' || file2 !== '' || file3 !== '') && photoTitle === '') {
             swal("Error", "Please enter photo title for the selected file(s).", "error");
             return false; // Prevent form submission
         }
        
         if (!is_form_valid) {
             return false;
         }
         // alert('2');

         


        

         var msg = 'Project added successfully.'
         var is_edit_project = $.trim($('#project_id').val())
         var form = $('#user_form')[0];
         var myFormData = new FormData(form);
         var add_new_call_box_cnt = $('.add_new_call_box').length;

         myFormData.append('action', 'manage_project');
         myFormData.append("add_new_call_box_cnt", add_new_call_box_cnt);
         $("#project_submit").hide();
         $("#load_icon").show();
         if (is_form_valid) {
             $.ajax({
                 type: "POST",
                 url: '<?php echo base_url('master/insertAndUpdateProjectData'); ?>',
                 data: myFormData,
                 cache: false,
                 processData: false,
                 contentType: false,
                 async: true,
                 success: function(response) {
                     var res = JSON.parse(response);
                     // console.log(res.row_no);
                     if (res.error == 0) {
                         swal({
                             title: res.message,
                             html: '',
                             confirmButtonColor: "#0f9200",
                             type: 'success'
                         }).then((result) => {
                             if (result.value) {
                                 if (is_edit_project != '') {
                                     window.location.href = "<?php echo current_url(); ?>";
                                 } else {
                                     window.location.href = "<?= base_url('master/projects'); ?>";
                                 }
                             }
                         })
                     } else {
                         //alert('Network Issue');
                         $("#project_submit").show();
                         $("#load_icon").hide();
                         swal('', res.message, 'error');
                     }
                     $("#project_submit").show();
                     $("#load_icon").hide();

                 },
                 error: function(response) {
                     console.log(response);
                 }
             });
         }

     });


     function validateForm() {
         var agency_id = $('#agency_id').val();
         var project_title = $('#project_title').val();
         var project_code = $('#project_code').val();
         var project_start_date = $('#project_start_date').val();
         var project_completion_date = $('#project_completion_date').val();
         //var project_budget_cost = $('#project_budget_cost').val();
         //var project_document = $('#project_document').val();
         var project_dependency = $('input[name="project_dependency"]:checked').val();
         var project_dependency_ids = $('#dependent-project').val();
         if (project_title == '') {
             $('#error_project_title').html('Please enter Project name');
             $('html,body').animate({
                 scrollTop: $("#project_title").offset().top - 190
             }, 'slow');
             return false;
         } else {
             $('#error_project_title').html('');
         }

         if (project_code == '') {
             $('#error_project_code').html('Please enter Project Code');
             $('html,body').animate({
                 scrollTop: $("#project_code").offset().top - 190
             }, 'slow');
             return false;
         } else {
             $('#error_project_code').html('');
         }

         if (agency_id == '') {
             $('#error_agency_id').html('Please select Agency');
             $('html,body').animate({
                 scrollTop: $("#agency_id").offset().top - 190
             }, 'slow');
             return false;
         } else {
             $('#error_agency_id').html('');
         }
         var a1 = 0;
         var error1 = 'no';
         project_stage_weighted_total = 0;
         project_track_weighted_total = 0;
         // return false;
         if (error1 == 'yes') {
             return false;
         }
         // return false;
         if (project_start_date == '') {
             $('#error_project_start_date').html('Please select Project start date');
             $('html,body').animate({
                 scrollTop: $("#project_start_date").offset().top - 190
             }, 'slow');
             return false;
         } else {
             $('#error_project_start_date').html('');
         }
         if (project_completion_date == '') {
             $('#error_project_completion_date').html('Please select Project completion date');
             $('html,body').animate({
                 scrollTop: $("#project_completion_date").offset().top - 190
             }, 'slow');
             return false;
         } else {
             $('#error_project_completion_date').html('');
         }
         // if (project_budget_cost == '') {
         // $('#error_project_budget_cost').html('Please enter Fund Approved');
         // $('html,body').animate({
         // scrollTop: $("#project_budget_cost").offset().top - 190
         // }, 'slow');
         // return false;
         // } else {
         // $('#error_project_budget_cost').html('');
         // }
         if (project_dependency == 'yes' && project_dependency_ids == '') {
             $('#error_dependent-project').html('Please select dependent Project');
             return false;
         } else {
             $('error_dependent-project').html('');
         }
     }




     $('input:radio[name="project_dependency"]').change(
         function() {
             if (this.checked && this.value == 'no') {
                 $("#dependent-project-wraper").hide();

             }
             if (this.checked && this.value == 'yes') {
                 $("#dependent-project-wraper").show();
                 $("#dependent-project").select2({
                     placeholder: "Select Dependent Projects",
                 });
                 $("#dependent-project option:selected").removeAttr("selected");
             }
         });
     $(document).ready(function() {
         $("#budget_type").select2({
             placeholder: "Select Budget Type",
         });

         $("#project_districts_id").select2({
             placeholder: "Select Project Districts",
         });


         $(document).on('change', '.havetrack', function() {
             if ($(this).is(":checked")) {
                 $(this).parent().next().attr('value', 'yes');
             } else {
                 $(this).parent().next().attr('value', 'no');
             }
             $(this).parents('.stage-group').children('.addtrackrowwrapper').slideToggle();
         });


     });

     function deleteStage(project_id, project_stage_mapping_id, project_stage_id, e) {
         var id = $(e).attr('id');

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
                     url: '<?= base_url('master/deleteStage'); ?>',
                     type: 'POST',
                     data: {
                         project_id: project_id,
                         project_stage_mapping_id: project_stage_mapping_id,
                         project_stage_id: project_stage_id
                     },
                     success: function(response) {
                         var res = JSON.parse(response);
                         if (res.status == 1) {
                             swal(
                                 '',
                                 res.message,
                                 'success'
                             )
                             location.reload();

                         } else {
                             swal("", res.message);
                         }
                     }
                 });
             }
         })
     }

     function deleteTrack(project_track_id, e) {
         var id = $(e).attr('id');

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
                     url: '<?= base_url('master/deleteTrack'); ?>',
                     type: 'POST',
                     data: {
                         project_track_id: project_track_id
                     },
                     success: function(response) {
                         var res = JSON.parse(response);
                         if (res.status == 1) {
                             swal(
                                 '',
                                 res.message,
                                 'success'
                             )
                             location.reload();
                         } else {
                             swal("", res.message);
                         }
                     }
                 });
             }
         })
     }

     /**** show error enter Donar agency table value here ------------------*****/
     $(document).on("change", ".donar_agency_id, .donar_amount_donated, .donar_amount_utilised, .project_budget_cost",
         function() {
             checkDonarInfoValidation();
         });


     function checkDonarInfoValidation() {
         var is_form_valid = true;
         var project_budget_cost = parseFloat($('#project_budget_cost').val());
         var donar_agency_id = $('select[name="donar_agency_id[]"]');
         var donar_amount_donated = $('input[name="donar_amount_donated[]"]');
         var donar_amount_utilised = $('input[name="donar_amount_utilised[]"]');
         var donar_amount_donated_total = 0;
         var donarAgencyIds = [];
         $.each(donar_agency_id, function(i, v) {

             if (parseFloat($(donar_amount_donated).eq(i).val()) < parseFloat($(donar_amount_utilised).eq(i)
                     .val())) {

             } else {
                 $(donar_amount_donated).eq(i).parent().find('#err_donar_amount_donated').text('');
             }
             donar_amount_donated_total = donar_amount_donated_total + parseFloat($(donar_amount_donated).eq(i)
                 .val());
             if (donar_amount_donated_total > project_budget_cost) {
                 $(donar_amount_donated).eq(i).focus();
                 $(donar_amount_donated).eq(i).parent().find('#err_donar_amount_donated').text(
                     'Amount donated must be less than or equal to Fund Approved');
                 is_form_valid = false;
                 return false;
             } else {
                 $(donar_amount_donated).eq(i).parent().find('#err_donar_amount_donated').text('');
             }
         });
         if (!is_form_valid) {
             return false;
         }
         return is_form_valid;

     }


     $(document).on("change", "#agency_id", function() {
         var new_agency_ids = $(this).val();
         var contact_user_id = $('#contact_user_id').val();
         var finance_contact_user_id = $('#finance_contact_user_id').val();
         var contractor_contact_user_id = $('#contractor_contact_user_id').val();
         $.ajax({
             url: '<?= base_url('master/selectedAgencyUserListAjax'); ?>',
             type: 'POST',
             data: {
                 new_agency_ids: new_agency_ids,
                 contact_user_id: contact_user_id,
                 finance_contact_user_id: finance_contact_user_id,
                 contractor_contact_user_id: contractor_contact_user_id,
             },
             success: function(response) {
                 response = JSON.parse(response);
                 // console.log(response);
                 //$('#project_cost').val(response.no_of_rows);
                 $('#contact_user_id').html(response.nodal_user_option_html);
                 $('#finance_contact_user_id').html(response.finance_user_option_html);
                 contact_user_id = $('#contact_user_id').val();
                 finance_contact_user_id = $('#finance_contact_user_id').val();
                 if (response.nodal_user_option_blank == 'yes') {
                     $('#contact_user_agency').val('');
                     $('#contact_user_email').val('');
                     $('#contact_user_mobile').val('');
                 }
                 if (response.finance_user_option_blank == 'yes') {
                     $('#finance_contact_user_agency').val('');
                     $('#finance_contact_user_email').val('');
                     $('#finance_contact_user_mobile').val('');
                 }
                 if (response.contractor_user_option_blank == 'yes') {
                     $('#contractor_contact_user_agency').val('');
                     $('#contractor_contact_user_email').val('');
                     $('#contractor_contact_user_mobile').val('');
                 }
             }
         });
     });

     // Set nodal officer info details after selecting user---------
     $(document).on("change", "#contact_user_id", function() {
         var contact_user_id = $(this).val();
         var contact_user_agency = $(this).find(':selected').data('agency');
         var contact_user_email = $(this).find(':selected').data('email');
         var contact_user_mobile = $(this).find(':selected').data('mobile');
         $('#contact_user_agency').val(contact_user_agency);
         $('#contact_user_email').val(contact_user_email);
         $('#contact_user_mobile').val(contact_user_mobile);
     });
     // Set nodal officer info details after selecting user---------
     $(document).on("change", "#finance_contact_user_id", function() {
         var finance_contact_user_id = $(this).val();
         var finance_contact_user_agency = $(this).find(':selected').data('agency');
         var finance_contact_user_email = $(this).find(':selected').data('email');
         var finance_contact_user_mobile = $(this).find(':selected').data('mobile');
         $('#finance_contact_user_agency').val(finance_contact_user_agency);
         $('#finance_contact_user_email').val(finance_contact_user_email);
         $('#finance_contact_user_mobile').val(finance_contact_user_mobile);
     });

     $(document).on("change", "#contractor_contact_user_id", function() {
         var contractor_contact_user_id = $(this).val();
         var contractor_contact_user_agency = $(this).find(':selected').data('agency');
         var contractor_contact_user_email = $(this).find(':selected').data('email');
         var contractor_contact_user_mobile = $(this).find(':selected').data('mobile');
         $('#contractor_contact_user_agency').val(contractor_contact_user_agency);
         $('#contractor_contact_user_email').val(contractor_contact_user_email);
         $('#contractor_contact_user_mobile').val(contractor_contact_user_mobile);
     });

     /**** Donar agency project functionality here ------------------*****/

     $(document).on("change", "#budget_type", function() {
         // changeBudgetTypeDynamic();
         FundBreakUpAjax();
     });


     function FundBreakUpAjax() {
         // console.log("helloo innnnn");
         var new_agency_ids = $('#budget_type').val();
         var project_id = $('#project_id').val();

         $.ajax({
             url: '<?= base_url('master/FundBreakUpAjax'); ?>',
             type: 'POST',
             data: {
                 project_id: project_id,
                 new_agency_ids: new_agency_ids
             },
             success: function(response) {
                 $('#FundAjaxTable').html(response);
             }
         });
     }

     $(document).on('click', '.mile_based_add', function() {

         //   var new_agency_ids = $('#agency_id').val();
         //  alert(new_agency_ids);
         var new_agency_ids = $('#budget_type').val();
         //   alert(new_agency_ids);
         var donar_agency_id_arr = [];
         var donar_amount_donated_arr = [];
         var donar_amount_utilised_arr = [];
         var fund_sanctioned_amount_arr = [];
         var donar_agency_id = $('select[name="donar_agency_id[]"]');
         var donar_amount_donated = $('input[name="donar_amount_donated[]"]');
         var donar_amount_utilised = $('input[name="donar_amount_utilised[]"]');
         var fund_sanctioned_amount = $('input[name="fund_sanctioned_amount[]"]');
         $.each(donar_agency_id, function(i, v) {
             donar_agency_id_arr.push($(donar_agency_id).eq(i).val());
             donar_amount_donated_arr.push($(donar_amount_donated).eq(i).val());
             donar_amount_utilised_arr.push($(donar_amount_utilised).eq(i).val());
             fund_sanctioned_amount_arr.push($(fund_sanctioned_amount).eq(i).val());
         });
         // for add-more condition here--
         donar_agency_id_arr.push('');
         donar_amount_donated_arr.push('');
         donar_amount_utilised_arr.push('');
         fund_sanctioned_amount_arr.push('');
         $.ajax({
             url: '<?= base_url('Master/donorTableDataAjax'); ?>',
             type: 'POST',
             data: {
                 new_agency_ids: new_agency_ids,
                 donar_agency_id_arr: donar_agency_id_arr,
                 donar_amount_donated_arr: donar_amount_donated_arr,
                 donar_amount_utilised_arr: donar_amount_utilised_arr,
                 fund_sanctioned_amount_arr: fund_sanctioned_amount_arr
             },
             success: function(response) {
                 response = JSON.parse(response);
                 $('#donor_agency_rows').html(response.donorHTML_tr);
             }
         });

     });

     $(document).on('click', '.mile_based_remove', function() {
         $(this).parents('.tr_donor_agency').remove();
         $('body').find('.mile_based_add').show();
         $('body').find('.mile_based_remove').show();
         $('body').find('.mile_based_add:not(:last)').hide();
         var count = 0;
         $(".donor_sr").each(function(index, el) {
             $(this).text((index + 1)); // put serial number here
             count = count + 1;
         });
         if (count == 1) {
             $('body').find('.mile_based_remove').hide();
         }
     });

     //====================Project Fecature Start ============
     $(document).on('click', '#addFeature', function() {
         let newInput = `
                         <div class="col-sm-12 mb-3"><div class="inputFields d-flex align-items-center mt-2">
                         <textarea id="project_features" name="project_features[]" 
                            class="form-control full-size-textarea" 
                            placeholder="<?= $this->lang->line('project_features') ?>" 
                            onkeyup="leftTrim(this)"></textarea>
                        <button type="button" class="btn btn-danger ml-2 removeFeature" title="Remove Feature">
                            <i class="viewOnly fas fa-trash-alt red-tooltip"></i> <!-- FontAwesome minus icon -->
                        </button>
                        </div></div>
                    `;
         $('#additionalFeatures').append(newInput);
     });

     // Remove input field on clicking minus icon
     $('#additionalFeatures').on('click', '.removeFeature', function() {
         $(this).closest('.inputFields').remove();
     });

     //====================Project Fecature END ============
     //====================Fund Relase Based ============

     $(document).on('click', '.fund_relased_based_add', function() {
         // Find the last row in the table
         var lastRow = $('.tr_fund_relase:last');

         // Clone the last row
         var newRow = lastRow.clone();

         // Clear all input fields in the cloned row
         newRow.find('input').val('');
         newRow.find('select').val('');

         // Update the row index (S.No) in the new row
         var newIndex = $('.fund_relased_sr').length + 1;
         newRow.find('.fund_relase_sr').text(newIndex);

         // Add the new row to the table
         $('#fund_relased_rows').append(newRow);

         lastRow.find('.fund_relased_based_add').hide();
         lastRow.find('.fund_relased_based_remove').show();
         // Optionally, reset the displayed state of the add and remove buttons
         newRow.find('.fund_relased_based_add').show();
         newRow.find('.fund_relased_based_remove').hide();
     });

     // Handle the click event for the Remove button
     $(document).on('click', '.fund_relased_based_remove', function() {
         // Remove the row
         $(this).closest('tr').remove();

         // Optionally, reset the row indices after removing a row
         $('.fund_relase_sr').each(function(index) {
             $(this).text(index + 1);
         });
     });

      $(document).on('click', '.deleteLAEntityAffected', function() {
         var rowId = $(this).data('rowid');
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
                     url: '<?= base_url('master/deleteLAEntityAffected'); ?>',
                     type: 'POST',
                     data: {
                         id: rowId
                     },
                     success: function(response) {
                         var res = JSON.parse(response);
                         if (res.status == 1) {
                            swal('', res.message, 'success');
                              window.location.href = "<?php echo current_url(); ?>";
                             
                         } else {
                             swal("", res.message);
                         }
                     }
                 });
             }
         })
     });

     $(document).on('click', '.deleteFundrelaseRow', function() {
         var $row = $(this).closest('tr');
         var rowId = $(this).parents('tr').data('rowid');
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
                     url: '<?= base_url('master/deleteFundrelaseData'); ?>',
                     type: 'POST',
                     data: {
                         id: rowId
                     },
                     success: function(response) {
                         var res = JSON.parse(response);
                         if (res.status == 1) {
                             $row.remove();
                             swal('', res.message, 'success');
                         } else {
                             swal("", res.message);
                         }
                     }
                 });
             }
         })
     });


     $(document).on('click', '.deleteProjectFeatureRow', function() {
         var $row = $(this).closest('tr');
         var rowId = $(this).parents('tr').data('rowid');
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
                     url: '<?= base_url('master/deleteProjectFeature'); ?>',
                     type: 'POST',
                     data: {
                         id: rowId
                     },
                     success: function(response) {
                         var res = JSON.parse(response);
                         if (res.status == 1) {
                             $row.remove();
                             swal('', res.message, 'success');
                         } else {
                             swal("", res.message);
                         }
                     }
                 });
             }
         })
     });





     //====================Project document Upload============
     $(document).on('click', '.addProjectDocumentRow', function() {
         // Find the last row in the table
         //   alert('111');
         var lastRow = $('.tr_rowDocument:last');

         // Clone the last row
         var newRow = lastRow.clone();
         // Clear all input fields in the cloned row
         newRow.find('input').val('');
         // Get the current row index (serial number)
         var newIndex = $('.tr_rowDocument').length + 1; // Update the serial number
         // Set the new serial number in the new row
         newRow.find('td:first').text(newIndex); // Set the serial number in the first column
         // Update the name attributes for each input field in the cloned row
         newRow.find('input[name="documents_title[]"]').attr('name', 'documents_title[]');
         newRow.find('input[name="document_name[]"]').attr('name', 'document_name[]');

         // Add the new row to the table
         $('#project_documents_rows').append(newRow);

         // Hide the "Add" icon and show the "Delete" icon in the newly added row
         lastRow.find('.addProjectDocumentRow').hide(); // Hide "Add" button
         lastRow.find('.deleteProjectDocumentRow').show(); // Show "Delete" button

         // Ensure that the last row has the "Add" icon
         $('#project_documents_rows tr:last .addProjectDocumentRow').show(); // Show the "Add" icon for the last row
         $('#project_documents_rows tr:last .deleteProjectDocumentRow').hide(); // Hide the "Delete" icon for the last row
     });

     // Delete a document row when clicking the "Delete" icon
     $(document).on('click', '.deleteProjectDocumentRow', function() {
         // Remove the clicked row

         var $row = $(this).closest('tr');
         var rowId = $(this).parents('tr').data('rowid');
         if ((rowId)) {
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
                         url: '<?= base_url('master/deleteProjectDocumentData'); ?>',
                         type: 'POST',
                         data: {
                             id: rowId
                         },
                         success: function(response) {
                             var res = JSON.parse(response);
                             if (res.status == 1) {
                                 $row.remove();
                                 swal(
                                     '',
                                     res.message,
                                     'success'
                                 )

                             } else {
                                 swal("", res.message);
                             }
                         }
                     });
                 }
             })

         } else {
             $(this).closest('tr').remove();

             // Re-update the serial numbers (row numbers)
             $('#project_documents_rows tr').each(function(index) {
                 $(this).find('td:first').text(index + 1); // Set the serial number
             });

             // After removing a row, ensure that the last row has the "Add" icon
             $('#project_documents_rows tr:last .addProjectDocumentRow').show(); // Show the "Add" icon for the last row
             $('#project_documents_rows tr:last .deleteProjectDocumentRow').hide(); // Hide the "Delete" icon for the last row

         }
     });

     //=======================Project Photo Gallery================


     $(document).on('click', '.deleteProjectProfilePhotoRow', function() {
         var rowId = $(this).data('rowid');
         var $li = $(this).closest('li'); // Get reference to the parent <li>

         if (rowId) {
             swal({
                 title: 'Are you sure you want to delete?',
                 text: "",
                 icon: 'warning',
                 buttons: {
                     cancel: {
                         text: "Cancel",
                         visible: true,
                         className: "btn btn-secondary",
                         closeModal: true,
                     },
                     confirm: {
                         text: "Delete",
                         className: "btn btn-danger",
                         closeModal: false
                     }
                 },
                 dangerMode: true,
             }).then((willDelete) => {
                 if (willDelete) {
                     $.ajax({
                         url: '<?= base_url('master/deleteProjectProfilePhotoData'); ?>',
                         type: 'POST',
                         data: {
                             id: rowId
                         },
                         success: function(response) {
                             var res = JSON.parse(response);
                             if (res.status == 1) {
                                 $li.remove(); // Remove the current <li>
                                 swal("", res.message, "success");
                             } else {
                                 swal("", res.message, "error");
                             }
                         },
                         error: function() {
                             swal("Error", "Something went wrong while deleting.", "error");
                         }
                     });
                 }
             });
         } else {
             $li.remove();
             updatePhotoRowUI();
         }
     });

     $(document).on('click', '.deleteProjectPhotoRow', function() {
         var rowId = $(this).data('rowid');
         var $li = $(this).closest('li'); // Get reference to the parent <li>

         if (rowId) {
             swal({
                 title: 'Are you sure you want to delete?',
                 text: "",
                 icon: 'warning',
                 buttons: {
                     cancel: {
                         text: "Cancel",
                         visible: true,
                         className: "btn btn-secondary",
                         closeModal: true,
                     },
                     confirm: {
                         text: "Delete",
                         className: "btn btn-danger",
                         closeModal: false
                     }
                 },
                 dangerMode: true,
             }).then((willDelete) => {
                 if (willDelete) {
                     $.ajax({
                         url: '<?= base_url('master/deleteProjectPhotoData'); ?>',
                         type: 'POST',
                         data: {
                             id: rowId
                         },
                         success: function(response) {
                             var res = JSON.parse(response);
                             if (res.status == 1) {
                                 $li.remove(); // Remove the current <li>
                                 swal("", res.message, "success");
                             } else {
                                 swal("", res.message, "error");
                             }
                         },
                         error: function() {
                             swal("Error", "Something went wrong while deleting.", "error");
                         }
                     });
                 }
             });
         } else {
             $li.remove();
             updatePhotoRowUI();
         }
     });


     // Function to update serial number and show/hide icons
     function updatePhotoRowUI() {
         $('#project_photo_rows tr').each(function(index) {
             $(this).find('td:first').text(index + 1); // Serial number

             // Hide add icon for all rows
             $(this).find('.addProjectPhotoRow').hide();
             $(this).find('.deleteProjectPhotoRow').show();
         });

         // Show add icon only in last row
         $('#project_photo_rows tr:last').find('.addProjectPhotoRow').show();
         $('#project_photo_rows tr:last').find('.deleteProjectPhotoRow').hide();
     }





     //location based add

     $(document).on('click', '.addLocationRow', function() {
         var rownumber = $('.locationTable tr').length;
         $(".locationTable tbody tr:last-child ").find('.addLocationRow').remove();
         $(".locationTable tbody tr:last-child ").find('td:last-child').html('<i class="fa fa-trash deleteLocationRow" style="color:red;font-size:24px"></i>');

         var data = '<tr>' +
             '<td>Location ' + rownumber + '</td>' +
             '<td><input type="text" class="form-control" name="location_name[]"></td>' +
             '<td>' +
             '<select class="inner form-control" name="location_upload_type[]" id="location_upload_type1">' +
             '<option value="0" selected="">Select Upload Type</option>' +
             '<option value="Proposed">Proposed</option>' +
             '<option value="Actual">Actual</option>' +
             '</select>' +
             '</td>' +
             '<td>' +
             '<select class="inner form-control location_file_type" data-location_file_type="' + rownumber + '" name="location_file_type[]" id="location_file_type1">' +
             '<option value="0">Select file Type</option>' +
             '<option value="KML">KML</option>' +
             '<option value="BY_MAP">BY MAP</option>' +
             '<option value="BY_URL">BY URL</option>' +
             '</select>' +
             '</td>' +
             '<td id="input_type_' + rownumber + '"></td>' +
             // '<td><input class="form-control" type="text" value="" name="location_lat[]" onkeypress="onlynumeric(event)"></td>' +
             // '<td><input class="form-control" type="text" value="" name="location_lng[]" onkeypress="onlynumeric(event)"></td>' +
             '<td><a href="javascript:void(0)"><i class="fa fa-plus-circle addLocationRow" style="color:green;font-size:24px"></i></a></td>' +
             '</tr>';

         $('.locationTable').append(data);

     });

     $(document).on('change', '.location_file_type', function() {
         // Get the selected value
         var selectedValue = $(this).val();

         // Retrieve the data-location_file_type attribute
         var locationId = $(this).data('location_file_type');

         // Construct the ID of the target cell
         var targetCellId = '#input_type_' + locationId;

         // Reference to the target cell
         var $targetCell = $(targetCellId);

         // Update the target cell based on the selected value
         if (selectedValue === 'KML') {
             // Replace with a file input
            $targetCell.html(
                '<div class="d-flex" style="gap:10px;">' +
                    '<div class="input-group">' +
                        '<div class="image-upload text-left">' +
                            '<label for="location_data"></label>' +
                            // Removed .kmz from accept attribute
                            '<input  type="file" id="kmlFilechecktouploadData" name="location_data[]" accept=".kml">' +
                        '</div>' +
                        // Container for the notes/labels
                        '<div class="mt-2">' + 
                            '<span class="onlyjpg d-block" style="color: #6c757d; font-size: 12px;">' +
                                '<strong>Note:</strong> Accepted only KML File. Please do not upload KMZ file.' +
                            '</span>' +
                        '</div>' +
                    '</div>' +
                '</div>'
            );

            // Important: Re-initialize dropify after injecting HTML
            $('.dropify').dropify();
         } else if (selectedValue === 'BY_URL') {
             // Replace with a text input
             $targetCell.html('<input type="text" class="form-control" name="location_data[]" placeholder="Enter URL" />');
         } else {
             // Default to a text input
             $targetCell.html('<input type="text" class="form-control" name="location_data[]" />');
         }
     });

     $(document).on('click', '.deleteLocationRow', function() {
         var $row = $(this).closest('tr');
         var rowId = $(this).parents('tr').data('rowid');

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
                     url: '<?= base_url('master/deleteLocationData'); ?>',
                     type: 'POST',
                     data: {
                         id: rowId
                     },
                     success: function(response) {
                         var res = JSON.parse(response);
                         if (res.status == 1) {
                             $row.remove();
                             swal(
                                 '',
                                 res.message,
                                 'success'
                             )

                         } else {
                             swal("", res.message);
                         }
                     }
                 });
             }
         })

         var rows = $('.locationTable').find('tbody').find('tr');
         fixRowsNums(rows);
         $(".locationTable tbody tr:last-child ").find('td:last-child').html('<a href="javascript:void(0)"><i class="fa fa-plus-circle addLocationRow" style="color:green;font-size:24px"></i></a>');
     });


     $(document).on('click', '.editRemark', function() {
         var remarkid = $(this).data('remarkid');
         var remarkText = $('#remark_' + remarkid).text(); // selects td#remark_123 and gets its text
         $('#project_Remark').val(remarkText);
         $('#project_remark_id').val(remarkid);
         // $('#remark-update-button').show();
     });

     $(document).on('click', '#project_remark_edit', function() {
         var project_Remark = $('#project_Remark').val();
         var project_remark_id = $('#project_remark_id').val();

         $.ajax({
             url: '<?= base_url('master/projectremarkedit'); ?>',
             type: 'POST',
             data: {
                 project_Remark: project_Remark,
                 project_remark_id: project_remark_id
             },
             success: function(response) {
                 var res = JSON.parse(response);
                 if (res.status == 1) {
                     $('#remark_' + project_remark_id).text(project_Remark);
                     $('#project_remark_edit').hide();
                     $('#project_Remark').val('');

                     swal(
                         '',
                         res.message,
                         'success'
                     )

                 } else {
                     swal("", res.message);
                 }
             }
         });
     });
     /**=========================Noc Add Start =================== */

     $(document).on('click', '#addNewNocBtn', function() {
         // Reset values
         // $('#noc_type').val('');
         $('#noc_target_date').val('');
         $('#noc_target_date').val('');
         $('#noc_description').val('');
         $('#noc_remark').val('');
         $('#noc_status').val('0');
         $('#noc_document').val('');

         // Make all fields editable
         //  $('#noc_type').prop('disabled', false);
         $('#noc_target_date').prop('readonly', false).prop('disabled', false);
         $('#noc_description').prop('readonly', false).prop('disabled', false);
         $('#noc_remark').prop('readonly', false).prop('disabled', false);
         $('#noc_status').prop('disabled', false);
         $('#noc_document').prop('disabled', false);


         // Show the submit button
         $('#project_noc_submit').show();

         // Open the modal
         $('#nocModal').modal('show');
     });

     $(document).on('change', '#noc_status', function() {
         if ($(this).val() === '1') {
             $('.noc_completion').show();
         } else {
             $('.noc_completion').hide();
         }
     });

     // Optional: trigger change on modal open to ensure correct state
     $('#nocModal').on('shown.bs.modal', function() {
         $('#noc_status').trigger('change');
     });

     $(document).on('click', '#project_noc_submit', function() {
         var formDataNoc = new FormData();

         if ($('#dependency_type').val().trim() === '') {
             swal('', 'Please Select Dependecy Type', 'error');
             return false;
         }
         if ($('#noc_description').val().trim() === '') {
             swal('', 'Please Enter Noc Description', 'error');
             return false;
         }
         if ($('#noc_target_date').val().trim() === '') {
             swal('', 'Please Enter Noc/Dependecy Application or Communication Date', 'error');
             return false;
         }
         if ($('#noc_document_application').val().trim() === '') {
             swal('', 'Please Enter Noc/Dependecy Application or Communication Document', 'error');
             return false;
         }
         // Add text fields manually
         formDataNoc.append('noc_id', $('#noc_id').val());
         formDataNoc.append('dependency_type', $('#dependency_type').val());
         formDataNoc.append('dependency_department_id', $('#dependency_department_id').val());
         formDataNoc.append('noc_target_date', $('#noc_target_date').val());
         formDataNoc.append('noc_description', $('#noc_description').val());
         formDataNoc.append('noc_remark', $('#noc_remark').val());
         formDataNoc.append('noc_status', $('#noc_status').val());
         formDataNoc.append('project_id', $('#project_id').val());
         formDataNoc.append('noc_completion_date', $('#noc_completion_date').val());

         // Add file manually
         var fileInput = $('#noc_document')[0];
         if (fileInput.files.length > 0) {
             formDataNoc.append('noc_document', fileInput.files[0]);
         }

         var fileInputApplication = $('#noc_document_application')[0];
         if (fileInputApplication.files.length > 0) {
             formDataNoc.append('noc_document_application', fileInputApplication.files[0]);
         }


         $.ajax({
             url: '<?= base_url('master/projectnocAdd'); ?>',
             type: 'POST',
             data: formDataNoc,
             cache: false,
             processData: false,
             contentType: false,
             async: true,
             success: function(response) {
                 $('#nocModal').modal('hide');
                 var res = JSON.parse(response);
                 if (res.status == 1) {
                     swal({
                         title: res.message,
                         html: '',
                         confirmButtonColor: "#0f9200",
                         type: 'success'
                     }).then((result) => {
                         if (result.value) {
                             window.location.href = "<?php echo current_url(); ?>";

                         }
                     })
                 } else {

                     swal('', res.message, 'error');
                 }

             },
             error: function() {
                 alert("Error saving NOC.");
             }
         });
     });

     $(document).on('click', '.editNocBtn', function() {
         $('#noc_id').val($(this).data('noc_id'));
         $('#dependency_type').val($(this).data('noc_type'));
         $('#dependency_department_id').val($(this).data('dependency_department_id'));
         $('#noc_description').val($(this).data('noc_description'));
         $('#noc_target_date').val($(this).data('noc_target_date'));
         $('#noc_completion_date').val($(this).data('noc_completion_date'));
         $('#noc_remark').val($(this).data('noc_remark'));
         $('#noc_status').val($(this).data('noc_status')).trigger('change');
         $('#nocModal').modal('show');
     });

     $(document).on('click', '.viewNocBtn', function() {
         // Get data from attributes
         $('#noc_type').val($(this).data('noc_type')).prop('disabled', true);
         $('#noc_target_date').val($(this).data('noc_target_date')).prop('disabled', true);
         $('#noc_description').val($(this).data('noc_description')).prop('readonly', true);
         $('#noc_remark').val($(this).data('noc_remark')).prop('readonly', true);
         $('#noc_status').val($(this).data('noc_status')).prop('disabled', true);

         // Handle document view (optional)
         let docUrl = $(this).data('noc_document_url');
         if (docUrl) {
             $('#noc_document').replaceWith(
                 `<a href="${docUrl}" target="_blank" id="view_noc_document_file" class="form-control">View Document</a>`
             );
         }

         // Hide submit/save button
         $('#project_noc_submit').hide();

         // Show modal
         $('#nocModal').modal('show');
     });

     $(document).on('click', '.deleteProjectNocRow', function() {
         var $row = $(this).closest('tr');
         var rowId = $(this).parents('tr').data('rowid');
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
                     url: '<?= base_url('master/deleteProjectNocRow'); ?>',
                     type: 'POST',
                     data: {
                         id: rowId
                     },
                     success: function(response) {
                         var res = JSON.parse(response);
                         if (res.status == 1) {
                             $row.remove();
                             swal('', res.message, 'success');
                         } else {
                             swal("", res.message);
                         }
                     }
                 });
             }
         })
     });




     /**=========================Noc  END =================== */




     function fixRowsNums(rows) {
         $.each(rows, function(i, v) {
             $(v).find('td:first').text(i + 1);
         });
     }
     //end location based add


     //********* Add project relevant doc  here **///////
     $(document).on('change', 'input[id^="tender_published_doc_"], input[id^="financial_doc_"], input[id^="divisonal_committee_doc"],input[id^="cs_committee_doc"], input[id^="mantri_parishad_doc"],input[id^="sfc_efc_psc_doc"], input[id^="pro_detail_doc"], input[id^="technical_doc"], input[id^="administrative_doc"], input[id^="vendor_doc"], input[id^="agreement_doc"], input[id^="work_order_doc"],input[id^="implementation_start_doc"]', function() {
         loader(1);
         var field_name = $(this).attr('data-fieldname');
         var elements = $(this);
         var upload_master_doc = $(this).val().split('.').pop().toLowerCase();
         //console.log("field_name", field_name);
         //console.log("elements", elements);
         //console.log("upload_master_doc", upload_master_doc);

         if ($.inArray(upload_master_doc, ['PDF', 'pdf', 'DOC', 'doxs', 'docx', 'doc', 'jpg', 'jpeg', 'png']) == -1 && $('#upload_master_doc').val() != '') {
             swal('', 'Only pdf,DOC,image supported', 'error');
             $(this).parent().find('.dropify-clear').trigger('click');
             return false;
         } else if ($(this)[0].files[0].size > 50000000) {
             swal('', 'Please attach document less then 20MB', 'error');
             $(this).parent().find('.dropify-clear').trigger('click');
             return false;
         } else {
             var formData = new FormData();
             var files = $(this)[0].files;
             if (this.files[0].size > 50000000) {
                 swal('', 'Please attach document less then 20MB', 'error');
                 $(this).parent().find('.dropify-clear').trigger('click');
                 return false;
             }


             for (var i = 0; i < files.length; i++) {
                 formData.append('file[]', files[i]);
             }
             formData.append('upload_master_doc', upload_master_doc);
             formData.append('field_name', field_name);
             $.ajax({
                 type: "POST",
                 url: "<?php echo base_url('Master/uploadProRelevantDoc'); ?>",
                 data: formData,
                 mimeType: "multipart/form-data",
                 contentType: false,
                 cache: false,
                 processData: false,
                 success: function(response) {
                     $('#' + field_name).prepend(response);
                    
                     elements.parent().find('.dropify-clear').trigger('click');
                     //$('#master_doc_id option:first').prop('selected',true);
                     loader(0);
                 }
             })
         }
     });

     //********* Delete project relevant doc  here **///////
     $(document).on('click', '#removeRelevantDoc', function() {
         var image_id = $(this).attr('data-uniqueDocId');
         var elements = $(this).parents('li');
         if (elements) {
             $(elements).remove();
         }
     })

     $(document).on('change', 'input[name="division_committee_approval"]', function() {
         let value = $(this).val();
         //$('input[name="committee_approval"]').val();
         if (value == 1) {
             $('.division_committee_approval_div').show();
         } else {
             $('.division_committee_approval_div').hide();
             $('#division_committee_approval_date').val('');
             $('#division_committee_approval_sanctioned_amount').val('');
         }
     });

     //********* All section fields show hide logic here  here **///////
     $(document).on('change', 'input[name="committee_approval"]', function() {
         let value = $(this).val();
         //$('input[name="committee_approval"]').val();
         if (value == 1) {
             $('.committee_approval_div').show();
         } else {
             $('.committee_approval_div').hide();
             $('#committee_approval_date').val('');
             $('#cs_sanctioned_amount').val('');
         }
     });

     $(document).on('change', 'input[name="mantri_approval"]', function() {
         let value = $(this).val();
         if (value == 1) {
             $('.mantri_approval_div').show();
         } else {
             $('.mantri_approval_div').hide();
             $('#mantri_approval_date').val('');
             $('#mantri_sanctioned_amount').val('');
         }
     });

     $(document).on('change', 'input[name="sfc_efc_psc_approvals"]', function() {
         let value = $(this).val();
         if (value == 1) {
             $('.sfc_efc_psc_completed_div').show();
             $('.sfc_efc_psc_pending_div').show();

         } else if (value == 2) {
             $('.sfc_efc_psc_completed_div').hide();
             $('.sfc_efc_psc_pending_div').show();
             $('#efc_psc_approval_date').val('');
         } else {
             $('.sfc_efc_psc_completed_div').hide();
             $('.sfc_efc_psc_pending_div').hide();

             $('#efc_psc_approval_date').val('');
             $('#efc_psc_pending_date').val('');
             $('#sfc_efc_psc_type').val('');
         }
     });

     $(document).on('change', 'input[name="dpr_status"]', function() {
         let value = $(this).val();

         //1->Under  Preparation
         //2->Prepared
         //3->Tender with DPR
         //4->DPR Not Required

         if (value == 1) {

             $('.dpr_start_date_div').show();
             $('.dpr_completion_date_div').hide();
             $('.dpr_amount_div').hide();
             $('.dpr_upload_document_div').hide();
             $('#pro_start_date').val('');
             $('#pro_completion_date').val('');

         } else if (value == 2) {

             $('.dpr_start_date_div').show();
             $('.dpr_completion_date_div').show();
             $('.dpr_upload_document_div').show();
             $('.dpr_amount_div').show();

         } else if (value == 3 || value == 4) {

             $('.dpr_start_date_div').hide();
             $('.dpr_completion_date_div').hide();
             $('.dpr_amount_div').hide();
             $('.dpr_upload_document_div').hide();
             $('#pro_start_date').val('');
             $('#pro_completion_date').val('');
         }

         // if (value != '') {
         // 	$('.dpr_status_div').show();		
         // }else{
         // 	$('.dpr_status_div').hide();
         // 	$('#pro_start_date').val('');
         // 	$('#pro_completion_date').val('');
         // }
     });

     // Land Acquisition section here--------------------------
     $(document).on('change', 'input[name="land_acquisition_req"]', function() {
         land_acquisition_section();
     });
     $(document).on('change', 'input[name="land_acquisition_status"]', function() {
         land_acquisition_section();
     })

     function land_acquisition_section() {
         var land_acquisition_req = $('input[name="land_acquisition_req"]:checked').val();
         if (land_acquisition_req == 1) {
             $('.land_acquisition_req_div').show();
         } else {
             $('.land_acquisition_req_div').hide();
             $('input[name="land_acquisition_status"]').prop('checked', false);
         }
         var land_acquisition_status = $('input[name="land_acquisition_status"]:checked').val();
         if (land_acquisition_status == 1 || land_acquisition_status == 2 || land_acquisition_status == 3 || land_acquisition_status == 4) {
             $('.land_acquisition_status_div').show();
         } else {
             $('.land_acquisition_status_div').hide();
             $('#land_description').val('');
             $('#land_area').val('');
             $('#land_acquisition_amount').val('');
             $('#land_compensation_amount').val('');
             $('input[name="land_type"]').prop('checked', false);
         }
     };

     // Technical Administrative section here---------------
     $(document).on('change', 'input[name="technical_sanction"]', function() {
         let value = $(this).val();
         if (value == 1) {
             $('.technical_sanction_div').show();
         } else {
             $('.technical_sanction_div').hide();
             $('#administrative_sanction_date').val('');
             $('#technical_sanction_amount').val('');
         }
     });


     $(document).on('change', 'input[name="administrative_sanction"]', function() {
         let value = $(this).val();
         if (value == 1) {
             $('.administrative_sanction_div').show();
         } else {
             $('.administrative_sanction_div').hide();
             $('#administrative_sanction_date').val('');
             $('#administrative_sanction_amount').val('');
         }
     });

     $(document).on("click", "#submitKpi", function() {
         // Collect data manually—no form required
         $('#page-loader').fadeIn();
         var actionName = $('#action_kpi').val();
         const data = {
             action_kpi: actionName,
             kpi_name: $('#kpi_name').val(),
             kpi_target: $('#kpi_target').val(),
             last_7_days_achieved_kpi: $('#last_7_days_achieved_kpi').val(),
             kpi_achieved: $('#kpi_achieved').val(),
             kpi_achieved_percent: $('#kpi_achieved_percent').val(),
             project_id: $('#project_id').val(),
             kpi_id: $('#kpi_id').val()
         };
         $.ajax({
             url: '<?= base_url('ProjectAddAjax/AddProjectKpi'); ?>',
             type: 'POST',
             data: data,
             success: function(response) {
                 $('#page-loader').fadeOut('slow');
                 var res = JSON.parse(response);
                 if (res.status == 1) {
                     swal('', res.message, 'success');
                     $('#kpi_name, #kpi_target, #last_7_days_achieved_kpi , #kpi_achieved, #kpi_achieved_percent').val('');
                     $('#project_kpi_rows').html(res.rows);
                 } else {
                     swal("", res.message);
                 }
             }
         });

     });

     $('#project_kpi_rows').on('click', '.updatekpiBtn', function() {
         $('#page-loader').fadeIn();
         const row = $(this).closest('tr');
         const kpi = row.data('rowid');
         $('#submitKpi').text('Edit KPI').data('kpi-id', kpi);
         // Populate and show only name & target fields
         $('#action_kpi').val('Edit Kpi');
         $('#kpi_id').val($(this).data('kpi_id'));
         $('#kpi_name').val($(this).data('kpi_name')).attr('readonly', false);;
         $('#kpi_target').val($(this).data('kpi_target')).attr('readonly', false);;
         $('#last_7_days_achieved_kpi_div,#achieved_kpi_div, #achieved_percentage_div').addClass('d-none');
         $('#target_kpi_div, #kpi_name_div').removeClass('d-none');
         $('#page-loader').fadeOut('slow');
     });

     // EDIT mode: KPI achieved & percentage are editable
     $('#project_kpi_rows').on('click', '.editkpiBtn', function() {
         $('#page-loader').fadeIn('slow');
         const row = $(this).closest('tr');
         const kpi = row.data('rowid');
         $('#action_kpi').val('Edit Kpi');
         $('#submitKpi').text('Update KPI').data('kpi-id', kpi);
         $('#kpi_id').val($(this).data('kpi_id'));
         $('#kpi_name').val($(this).data('kpi_name')).attr('readonly', true);;
         $('#kpi_target').val($(this).data('kpi_target')).attr('readonly', true);;
         $('#last_7_days_achieved_kpi_div,#achieved_kpi_div, #achieved_percentage_div').removeClass('d-none');
         $('#kpi_achieved').val($(this).data('kpi_achieved'));
         $('#last_7_days_achieved_kpi').val($(this).data('last_7_days_achieved_kpi'));
         $('#kpi_achieved_percent').val($(this).data('kpi_achieved_percent'));
         $('#page-loader').fadeOut('slow');
     });

     $(document).on('click', '.deletekpiRow', function() {
         var $row = $(this).closest('tr');
         var rowId = $(this).parents('tr').data('rowid');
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
                     url: '<?= base_url('ProjectAddAjax/deleteProjectKpi'); ?>',
                     type: 'POST',
                     data: {
                         id: rowId
                     },
                     success: function(response) {
                         var res = JSON.parse(response);
                         if (res.status == 1) {
                             $row.remove();
                             swal('', res.message, 'success');
                         } else {
                             swal("", res.message);
                         }
                     }
                 });
             }
         })
     });

     //============================= Manpower & Machinery ======================
     $(document).on("click", "#submitManpowerMachinery", function() {
         // Collect data manually—no form required
         var actionName = $('#action_manpower_machinery').val();

         if ($('#manpower_machinery_date').val().trim() === '') {
             swal('', 'Please Enter Date', 'error');
             return false;
         }
         if ($('#no_of_manpower').val().trim() === '') {
             swal('', 'Please Enter Number of Manpower', 'error');
             return false;
         }
         if ($('#no_of_machinery').val().trim() === '') {
             swal('', 'Please Enter Number of Machinery', 'error');
             return false;
         }

         const data = {
             action: actionName,
             manpower_machinery_date: $('#manpower_machinery_date').val(),
             no_of_manpower: $('#no_of_manpower').val(),
             no_of_machinery: $('#no_of_machinery').val(),
             manpower_machinery_remark: $('#manpower_machinery_remark').val(),
             project_id: $('#project_id').val(),
             manpower_machinery_id: $('#manpower_machinery_id').val()
         };


         $.ajax({
             url: '<?= base_url('ProjectAddAjax/AddProjectManpowerMachinery'); ?>',
             type: 'POST',
             data: data,
             success: function(response) {
                 var res = JSON.parse(response);
                 if (res.status == 1) {
                     swal('', res.message, 'success');
                     $('#manpower_machinery_id,#manpower_machinery_date, #no_of_manpower, #no_of_machinery, #manpower_machinery_remark').val('');
                     $('#project_manpower_machinery_rows').html(res.rows);
                 } else {
                     swal("", res.message);
                 }
             }
         });

     });


     $(document).on('click', '.editManpowerMachineryBtn', function() {
         const row = $(this).closest('tr');
         const id = row.data('rowid');
         $('#action_manpower_machinery').val('Edit Manpower Machinery');
         $('#submitManpowerMachinery').text('Update Manpower Machinery');
         $('#manpower_machinery_id').val($(this).data('manpower_machinery_id'));
         $('#manpower_machinery_date').val($(this).data('manpower_machinery_date'));
         $('#no_of_manpower').val($(this).data('no_of_manpower'));
         $('#no_of_machinery').val($(this).data('no_of_machinery'));
         $('#manpower_machinery_remark').val($(this).data('manpower_machinery_remark'));
     });









     $(document).ready(function() {

         // tender_published_section(null);
         var parentBox = $('.add_new_call_box');
         if (parentBox.length > 0) {
             tender_published_section(parentBox);
         } else {
             tender_published_section(null);

         }
         vendor_section();
        // implemengtation_section();
         $('.add_new_call').css("display", "none");

         // Function to handle changes dynamically per section
         $(document).on('change', 'input[name^="radio_tender_published"], input[name^="radio_technical_evaluation"], input[name^="radio_financial_evaluation"], input[name^="radio_financial_sanction"], input[name^="radio_tender_successful"]', function() {
             var parentBox = $(this).closest(".add_new_call_box"); // Find the closest parent section
             tender_published_section(parentBox);
         });

         function tender_published_section(parentBox) {
             if (parentBox != null) {
                 var tender_published = parentBox.find('input[name^="radio_tender_published_"]:checked').val();
                 if (tender_published == 1) {
                     parentBox.find('.tender_published_div').show();
                     // $('#radio_tender_successful_inprocess_0').prop('checked', true);
                 } else {
                     parentBox.find('.tender_published_div').hide();
                     parentBox.find('input[name^="radio_technical_evaluation"]').prop('checked', false);
                     parentBox.find('input[name^="radio_financial_evaluation"]').prop('checked', false);
                     parentBox.find('input[name^="radio_financial_sanction"]').prop('checked', false);
                 }

                 var technical_evaluation = parentBox.find('input[name^="radio_technical_evaluation"]:checked').val();
                 if (technical_evaluation == "1") {
                     parentBox.find('.technical_evaluation_date_div').show();
                 } else {
                     parentBox.find('.technical_evaluation_date_div').hide();
                     parentBox.find('input[name^="technical_evaluation_date"]').val('');
                 }

                 var financial_evaluation = parentBox.find('input[name^="radio_financial_evaluation"]:checked').val();
                 if (financial_evaluation == "1") {
                     parentBox.find('.financial_evaluation_div').show();
                 } else {
                     parentBox.find('.financial_evaluation_div').hide();
                     parentBox.find('input[name^="financial_evaluation_date"]').val('');
                 }

                 var financial_sanction = parentBox.find('input[name^="radio_financial_sanction"]:checked').val();
                 if (financial_sanction == "1") {
                     parentBox.find('.financial_sanction_div').show();
                 } else {
                     parentBox.find('.financial_sanction_div').hide();
                     parentBox.find('input[name^="financial_sanction_date"]').val('');
                 }

                 var tender_successful = parentBox.find('input[name^="radio_tender_successful"]:checked').val();
                 // console.log("tender_successful", tender_successful);
                 if (tender_successful == "0") {
                     parentBox.find('.tender_successful_div').show();
                     $('.add_new_call').css("display", "block");

                 } else {
                     parentBox.find('.tender_successful_div').hide();
                     $('.add_new_call').css("display", "none");
                     parentBox.find('textarea[name^="tender_reason"]').val('');
                 }
             } else {
                 var tender_published = $('input[name="tender_published"]:checked').val();
                 if (tender_published == 1) {
                     $('.tender_published_div').show();
                 } else {
                     $('.tender_published_div').hide();
                     $('input[name="technical_evaluation"]').prop('checked', false);
                     $('input[name="financial_evaluation"]').prop('checked', false);
                     $('input[name="financial_sanction"]').prop('checked', false);
                 }

                 var technical_evaluation = $('input[name="technical_evaluation"]:checked').val();
                 if (technical_evaluation == 1) {
                     $('.technical_evaluation_date_div').show();
                 } else {
                     $('.technical_evaluation_date_div').hide();
                     $('#technical_evaluation_date').val('');
                 }

                 var financial_evaluation = $('input[name="financial_evaluation"]:checked').val();
                 if (financial_evaluation == 1) {
                     $('.financial_evaluation_div').show();
                 } else {
                     $('.financial_evaluation_div').hide();
                     $('#financial_evaluation_date').val('');
                 }

                 var financial_sanction = $('input[name="financial_sanction"]:checked').val();
                 if (financial_sanction == 1) {
                     $('.financial_sanction_div').show();
                 } else {
                     $('.financial_sanction_div').hide();
                     $('#financial_sanction_date').val('');
                 }

                 var tender_successful = $('input[name="tender_successful"]:checked').val();
                 if (tender_successful == 0) {
                     $('.tender_successful_div').show();
                 } else {
                     $('.tender_successful_div').hide();
                     $('#tender_reason').val('');
                 }
             }
         }

         function saveTenderSuccessfullNo() {
             var lastCallBox = $(".add_new_call_box:last");


             // let tender_published = lastCallBox.find('input[name^="radio_tender_published"]:checked').val();
             // let tender_publish_date = lastCallBox.find('input[name^="tender_published_date"]').val();
             // let tender_closing_date = lastCallBox.find('input[name^="tender_closing_date"]').val();
             // let tender_published_doc_arr = lastCallBox.find('input[name^="tender_published_doc_arr"]').attr('data-fieldname');
             // let technical_evaluation = lastCallBox.find('input[name^="radio_technical_evaluation"]').val();
             // let technical_evaluation_date = lastCallBox.find('input[name^="technical_evaluation_date"]').val();
             // let financial_evaluation = lastCallBox.find('input[name^="radio_financial_evaluation"]').val();
             // let financial_evaluation_date = lastCallBox.find('input[name^="financial_evaluation_date"]').val();
             // let financial_sanction = lastCallBox.find('input[name^="radio_financial_sanction"]').val();
             // let financial_sanction_date = lastCallBox.find('input[name^="financial_sanction_date"]').val();
             // let financial_doc_arr = lastCallBox.find('input[name^="financial_doc_arr"]').attr('data-fieldname');
             // let tender_successful = lastCallBox.find('input[name^="radio_tender_successful"]:checked').val();
             // let tender_reason = lastCallBox.find('textarea[name^="tender_reason"]').val();

             var formData = new FormData();

             formData.append('radio_tender_published', lastCallBox.find('input[name^="radio_tender_published"]:checked').val() || '');
             formData.append('edit_id', lastCallBox.find('input[name^="edit_id"]').val() || '');
             formData.append('tender_code', lastCallBox.find('input[name^="tender_code"]').val() || '');
             formData.append('tender_published_date', lastCallBox.find('input[name^="tender_published_date"]').val() || '');
             formData.append('tender_closing_date', lastCallBox.find('input[name^="tender_closing_date"]').val() || '');

             // Collect tender published docs (can be multiple)
             lastCallBox.find('input[name^="tender_published_doc_arr"]').each(function() {
                 formData.append('tender_published_doc_arr[]', $(this).val());
             });

             formData.append('radio_technical_evaluation', lastCallBox.find('input[name^="radio_technical_evaluation"]:checked').val() || '');
             formData.append('technical_evaluation_date', lastCallBox.find('input[name^="technical_evaluation_date"]').val() || '');
             formData.append('radio_financial_evaluation', lastCallBox.find('input[name^="radio_financial_evaluation"]:checked').val() || '');
             formData.append('financial_evaluation_date', lastCallBox.find('input[name^="financial_evaluation_date"]').val() || '');
             formData.append('radio_financial_sanction', lastCallBox.find('input[name^="radio_financial_sanction"]:checked').val() || '');
             formData.append('financial_sanction_date', lastCallBox.find('input[name^="financial_sanction_date"]').val() || '');
             formData.append('tender_financial_sanction_amount', lastCallBox.find('input[name^="tender_financial_sanction_amount"]').val() || '');

             // Collect financial docs (can be multiple)
             lastCallBox.find('input[name^="financial_doc_arr"]').each(function() {
                 formData.append('financial_doc_arr[]', $(this).val());
             });

             formData.append('radio_tender_successful', lastCallBox.find('input[name^="radio_tender_successful"]:checked').val() || '');
             formData.append('tender_reason', lastCallBox.find('textarea[name^="tender_reason"]').val() || '');

             formData.append('project_id', $('#project_id').val());

             // AJAX call
             $.ajax({
                 url: "<?php echo base_url('Master/saveTenderSuccessfullNo'); ?>",
                 type: "POST",
                 data: formData,
                 contentType: false,
                 processData: false,
                 dataType: "json",
                 success: function(response) {
                     // console.log("Success:", response);
                     // Optional: show notification or refresh UI
                 },
                 error: function(xhr, status, error) {
                     console.error("Error:", error);
                 }
             });
         }


         $(document).on("click", ".add_new_call", function() {
             let callIndex = 0; // Start for new dynamically added sections


             var lastCallBox = $(".add_new_call_box:last");
             var newCallBox = lastCallBox.clone(); // Clone last call box
             $(this).remove();
             var listingTenderCnt = 0;
             var savedCnt = $('.add_new_call_box').length;
             listingTenderCnt = $('.edit-sum').length;

             var add_new_key_val_cnt = $('.add_new_call_box').length;


             callIndex++; // Increment call index for new section

             console.log("callIndex->", callIndex);
             console.log("add_new_key_val_cnt previous->", add_new_key_val_cnt);
             console.log("listingTenderCnt->", listingTenderCnt);

             add_new_key_val_cnt = callIndex + add_new_key_val_cnt;
             lastCallBox.find("input,file").prop("disabled", true);
             // console.log('tender_published_doc_arr_' + add_new_key_val_cnt);
             console.log("add_new_key_val_cnt final->", add_new_key_val_cnt);

             // $('#tender_published_doc_arr_2').empty();

             savedCnt = add_new_key_val_cnt + listingTenderCnt;

             savedCnt = add_new_key_val_cnt;

             console.log("savedCnt final->", savedCnt);


             let ordinals = [
                 "Zero", "First", "Second", "Third", "Fourth", "Fifth", "Sixth", "Seventh", "Eighth", "Ninth", "Tenth", "Eleventh", "Twelfth", "Thirteenth", "Fourteenth", "Fifteenth", "Sixteenth", "Seventeenth", "Eighteenth", "Nineteenth", "Twentieth",
                 "Twenty-First", "Twenty-Second", "Twenty-Third", "Twenty-Fourth", "Twenty-Fifth", "Twenty-Sixth", "Twenty-Seventh", "Twenty-Eighth", "Twenty-Ninth", "Thirtieth"
             ];

             let lastElement = newCallBox.find(".tender_process_heading").text("Tender Process " + ordinals[savedCnt] + " Call");
             // console.log("callIndex 2->",callIndex);

             saveTenderSuccessfullNo();


             $(".add_new_call").css("display", "none");
             newCallBox.find(".add_new_call").css("display", 'none');
             newCallBox.find("input, textarea").val(""); // Clear inputs
             newCallBox.find("input[type='radio']").prop("checked", false); // Uncheck radio buttons

             // Assign unique names and IDs for inputs
             //start tender section 
             newCallBox.find("input[name^='radio_tender_published_']").attr("name", "radio_tender_published_" + add_new_key_val_cnt);
             newCallBox.find("input[name^='add_new_key_val']").val(add_new_key_val_cnt);


             newCallBox.find("input[id^='radio_tender_published_yes']").attr("id", "radio_tender_published_yes_" + add_new_key_val_cnt);
             newCallBox.find("label[for^='radio_tender_published_yes']").attr("for", "radio_tender_published_yes_" + add_new_key_val_cnt);

             newCallBox.find("input[id^='radio_tender_published_yes_" + add_new_key_val_cnt + "']").val(1);
             newCallBox.find("input[id^='radio_tender_published_no_" + add_new_key_val_cnt + "']").val(0);

             newCallBox.find("input[id^='radio_tender_published_no']").attr("id", "radio_tender_published_no_" + add_new_key_val_cnt);
             newCallBox.find("label[for^='radio_tender_published_no']").attr("for", "radio_tender_published_no_" + add_new_key_val_cnt);

             newCallBox.find("input[name^='tender_code']").attr("name", "tender_code" + add_new_key_val_cnt);
             newCallBox.find("input[name^='tender_code']").attr("id", "tender_code" + add_new_key_val_cnt);

             newCallBox.find("input[name^='tender_published_date']").attr("name", "tender_published_date_" + add_new_key_val_cnt);
             newCallBox.find("input[name^='tender_published_date']").attr("id", "tender_published_date_" + add_new_key_val_cnt);

             newCallBox.find("input[name^='tender_closing_date']").attr("name", "tender_closing_date_" + add_new_key_val_cnt).attr("id", "tender_closing_date_" + add_new_key_val_cnt);

             newCallBox.find("input[name^='tender_published_doc_']").attr("name", "tender_published_doc_" + add_new_key_val_cnt).attr("id", "tender_published_doc_" + add_new_key_val_cnt).attr("data-fieldname", "tender_published_doc_arr_" + add_new_key_val_cnt);

             newCallBox.find("ul[id^='tender_published_doc_arr_']").attr("id", "tender_published_doc_arr_" + add_new_key_val_cnt);

             newCallBox.find("ul#tender_published_doc_arr_" + add_new_key_val_cnt).empty();

             // Hide dependent divs in new section
             newCallBox.find(".tender_published_div").hide();
             //end Tender section

             //start Technical Evaluation
             newCallBox.find("input[name^='radio_technical_evaluation_']").attr("name", "radio_technical_evaluation_" + add_new_key_val_cnt);
             newCallBox.find("input[id^='radio_technical_evaluation_yes']").attr("id", "radio_technical_evaluation_yes_" + add_new_key_val_cnt);
             newCallBox.find("label[for^='radio_technical_evaluation_yes']").attr("for", "radio_technical_evaluation_yes_" + add_new_key_val_cnt);
             newCallBox.find("input[id^='radio_technical_evaluation_yes_" + add_new_key_val_cnt + "']").val(1);
             newCallBox.find("input[id^='radio_technical_evaluation_no_" + add_new_key_val_cnt + "']").val(0);
             newCallBox.find("input[id^='radio_technical_evaluation_no']").attr("id", "radio_technical_evaluation_no_" + add_new_key_val_cnt);
             newCallBox.find("label[for^='radio_technical_evaluation_no']").attr("for", "radio_technical_evaluation_no_" + add_new_key_val_cnt);
             newCallBox.find("input[name^='technical_evaluation_date']").attr("name", "technical_evaluation_date_" + add_new_key_val_cnt).attr("id", "technical_evaluation_date_" + add_new_key_val_cnt);

             //end Technical Evaluation

             //start Financial Evaluation
             newCallBox.find("input[name^='radio_financial_evaluation_']").attr("name", "radio_financial_evaluation_" + add_new_key_val_cnt);
             newCallBox.find("input[id^='radio_financial_evaluation_yes']").attr("id", "radio_financial_evaluation_yes_" + add_new_key_val_cnt);
             newCallBox.find("label[for^='radio_financial_evaluation_yes']").attr("for", "radio_financial_evaluation_yes_" + add_new_key_val_cnt);
             newCallBox.find("input[id^='radio_financial_evaluation_yes_" + add_new_key_val_cnt + "']").val(1);
             newCallBox.find("input[id^='radio_financial_evaluation_no_" + add_new_key_val_cnt + "']").val(0);
             newCallBox.find("input[id^='radio_financial_evaluation_no']").attr("id", "radio_financial_evaluation_no_" + add_new_key_val_cnt);
             newCallBox.find("label[for^='radio_financial_evaluation_no']").attr("for", "radio_financial_evaluation_no_" + add_new_key_val_cnt);
             newCallBox.find("input[name^='financial_evaluation_date']").attr("name", "financial_evaluation_date_" + add_new_key_val_cnt).attr("id", "financial_evaluation_date_" + add_new_key_val_cnt);
             newCallBox.find("input[name^='financial_doc_']").attr("name", "financial_doc_" + add_new_key_val_cnt).attr("id", "financial_doc_" + add_new_key_val_cnt).attr("data-fieldname", "financial_doc_arr_" + add_new_key_val_cnt);
             //end Financial Evaluation

             //start Financial Sanction
             newCallBox.find("input[name^='radio_financial_sanction_']").attr("name", "radio_financial_sanction_" + add_new_key_val_cnt);
             newCallBox.find("input[id^='radio_financial_sanction_yes']").attr("id", "radio_financial_sanction_yes_" + add_new_key_val_cnt);
             newCallBox.find("label[for^='radio_financial_sanction_yes']").attr("for", "radio_financial_sanction_yes_" + add_new_key_val_cnt);
             newCallBox.find("input[id^='radio_financial_sanction_yes_" + add_new_key_val_cnt + "']").val(1);
             newCallBox.find("input[id^='radio_financial_sanction_no_" + add_new_key_val_cnt + "']").val(0);
             newCallBox.find("input[id^='radio_financial_sanction_no']").attr("id", "radio_financial_sanction_no_" + add_new_key_val_cnt);
             newCallBox.find("label[for^='radio_financial_sanction_no']").attr("for", "radio_financial_sanction_no_" + add_new_key_val_cnt);
             newCallBox.find("input[name^='financial_sanction_date']").attr("name", "financial_sanction_date_" + add_new_key_val_cnt).attr("id", "financial_sanction_date_" + add_new_key_val_cnt);
             newCallBox.find("input[name^='tender_financial_sanction_amount']").attr("name", "tender_financial_sanction_amount_" + add_new_key_val_cnt).attr("id", "tender_financial_sanction_amount_" + add_new_key_val_cnt);
             //end Financial Sanction

             //start tender Successfully
             newCallBox.find("input[name^='radio_tender_successful_']").attr("name", "radio_tender_successful_" + add_new_key_val_cnt);

             newCallBox.find("input[id^='radio_tender_successful_yes_']").attr("id", "radio_tender_successful_yes_" + add_new_key_val_cnt);
             newCallBox.find("label[for^='radio_tender_successful_yes_']").attr("for", "radio_tender_successful_yes_" + add_new_key_val_cnt);

             newCallBox.find("input[id='radio_tender_successful_yes_" + add_new_key_val_cnt + "']").val(1);

             newCallBox.find("input[id^='radio_tender_successful_no_']").attr("id", "radio_tender_successful_no_" + add_new_key_val_cnt);
             newCallBox.find("label[for^='radio_tender_successful_no_']").attr("for", "radio_tender_successful_no_" + add_new_key_val_cnt);

             newCallBox.find("input[id='radio_tender_successful_no_" + add_new_key_val_cnt + "']").val(0);

             newCallBox.find("input[id^='radio_tender_successful_inprocess_']").attr("id", "radio_tender_successful_inprocess_" + add_new_key_val_cnt);
             newCallBox.find("label[for^='radio_tender_successful_inprocess_']").attr("for", "radio_tender_successful_inprocess_" + add_new_key_val_cnt);

             newCallBox.find("input[id='radio_tender_successful_inprocess_" + add_new_key_val_cnt + "']").val(2);

             newCallBox.find("textarea[name^='tender_reason_']").attr("name", "tender_reason_" + add_new_key_val_cnt).attr("id", "tender_reason_" + add_new_key_val_cnt);

             //end tender Successfully

             // Append remove button if not present
             // if (newCallBox.find(".remove_call").length === 0) {
             //     newCallBox.append('<button type="button" class="btn btn-danger remove_call mt-2">Remove</button>');
             // }

             // Append the new section
             $(".add_new_call_box:last").after(newCallBox);
             callIndex++;


         });

         // Remove dynamically added call section
         $(document).on("click", ".remove_call", function() {
             $(this).closest(".add_new_call_box").remove();
         });

         // Show/Hide functionality based on selection
         // $(document).on("change", "input[name^='tender_published_']", function() {
         //     var parentBox = $(this).closest(".add_new_call_box");
         //     var index = $(this).attr("name").split("_").pop(); // Get dynamic index

         //     if ($(this).val() == "1") {
         //         parentBox.find(".tender_published_div_" + index).show();
         //     } else {
         //         parentBox.find(".tender_published_div_" + index).hide();
         //         parentBox.find("input[name^='technical_evaluation_" + index + "']").prop("checked", false);
         //         parentBox.find("input[name^='financial_evaluation_" + index + "']").prop("checked", false);
         //         parentBox.find("input[name^='financial_sanction_" + index + "']").prop("checked", false);
         //     }
         // });
     });


     // Work process section here------------

     $(document).on('change', 'input[name="vender_onboard"]', function() {
         vendor_section();
     })
     $(document).on('change', 'input[name="loi_issued"]', function() {
         vendor_section();
     })
     $(document).on('change', 'input[name="agreement_signed"]', function() {
         vendor_section();
     })
     $(document).on('change', 'input[name="work_order_issued"]', function() {
         vendor_section();
     })
     $(document).on('change', 'input[name="implementation_start"]', function() {
         vendor_section();
     })

    //  function implemengtation_section() {
       
    //  }

     function vendor_section() {

         var vender_onboard = $('input[name="vender_onboard"]:checked').val();
         if (vender_onboard == 1) {
             $('.vender_onboard_div').show();

         } else {
             $('.vender_onboard_div').hide();
             $('.project_date_div').hide();
             $('input[name="loi_issued"]').prop('checked', false);
             $('input[name="agreement_signed"]').prop('checked', false);
             $('input[name="work_order_issued"]').prop('checked', false);
         }

         var loi_issued = $('input[name="loi_issued"]:checked').val();
         if (loi_issued == 1) {
             $('.loi_issued_div').show();
         } else {
             $('.loi_issued_div').hide();
             $('#loi_date').val('');
         }

         var agreement_signed = $('input[name="agreement_signed"]:checked').val();
         if (agreement_signed == 1) {
             $('.agreement_signed_div').show();
         } else {
             $('.agreement_signed_div').hide();
             $('#agreement_date').val('');
             $('#agreement_amount').val('');
         }

         var work_order_issued = $('input[name="work_order_issued"]:checked').val();
         if (work_order_issued == 1) {
             $('.work_order_issued_div').show();
         } else {
             $('.work_order_issued_div').hide();
             $('#financial_sanction_date').val('');
         }

        var implementation_start = $('input[name="implementation_start"]:checked').val();
         if (implementation_start == 1) {
             $('.project_date_div').show();
         } else {
             $('.project_date_div').hide();
             $('#project_start_date').val('');
             $('#project_completion_date').val('');
         }

     }
 </script>
 <?php if (isset($project) && $project->project_dependency == 'yes') {  ?>
     <script>
         $("#dependent-project-wraper").show();
         $("#dependent-project").select2({
             placeholder: "Select Dependent Projects",
         });
     </script>
 <?php } ?>

 <script>
     $(document).on("change", ".parent-tender", function() {
         var selectedValue = parseInt($(this).val());
         var radio_tender_successful = $(this).parents('.add_new_call_box').find('.sf-tender');
         // console.log(selectedValue);
         //debugger;
         if (selectedValue) {
             $(this).parents('.add_new_call_box').find('.sf-tender[value="2"]').prop('checked', true);
             $(this).parents('.add_new_call_box').find('.sf-tender[value="2"]').attr('checked', true);
         } else {
             $(this).parents('.add_new_call_box').find('.sf-tender[value="0"]').prop('checked', false);
             $(this).parents('.add_new_call_box').find('.sf-tender[value="1"]').prop('checked', false);
             $(this).parents('.add_new_call_box').find('.sf-tender[value="2"]').prop('checked', false);
             $(this).parents('.add_new_call_box').find('.sf-tender[value="0"]').attr('checked', false);
             $(this).parents('.add_new_call_box').find('.sf-tender[value="1"]').attr('checked', false);
             $(this).parents('.add_new_call_box').find('.sf-tender[value="2"]').attr('checked', false);

         }
     });



     $(".js-select2 form-control").select2({
         placeholder: "Select a state",
         allowClear: true
     });

     $(".GroupNameProject").select2({
         placeholder: "Select Group Project",
         allowClear: true
     });
 </script>
 <script>
     $(document).ready(function() {
         $('[data-toggle="tooltip"]').tooltip();
     });
     $(document).ready(function() {
         $("a").tooltip();
     });
 </script>
 <script>
     $(".Partner_Name").select2({
         placeholder: "Select Agency"
     });

     $(document).on("click", "button[data-toggle='collapse']", function() {
         let target = $(this).data("target"); // Get the target collapse ID
         // console.log("Clicked button with target:", target);
     });
 </script>
 <script>
     $(document).ready(function() {
         $(".dropify-message p").text("Click or drag and drop a file here");
     });
     $('.dropify').dropify();

     function validationForm() {
         //project Approval
         $(".collapse").collapse("hide");


         <?php
            $accessMenu = userPermissionAllMenue();
            if ((!empty($accessMenu)) && $accessMenu->add_project_approval == 1) { ?>

             //committee_approval
             let committee_approval = $("input[name='committee_approval']:checked").val();
             if (committee_approval == 1) {
                 let committee_approval_date = $('#committee_approval_date').val();
                 let cs_sanctioned_amount = $('#cs_sanctioned_amount').val();

                 if (committee_approval_date == '') {
                     $('#err_committee_approval_date').html('Please enter Committee Approval Date');
                     $('html,body').animate({
                         scrollTop: $("#committee1").offset().top - 190
                     }, 'slow');
                     $("input[name='committee_approval_date']").attr("required", true);
                     $("button[data-target='#collapseTwo']")
                         .attr("aria-expanded", "false")
                         .addClass("collapsed");
                     return false;
                 }

                 if (cs_sanctioned_amount == '') {

                     $('#err_cs_sanctioned_amount').html('Please enter Sanctioned Amt');
                     $('html,body').animate({
                         scrollTop: $("#committee1").offset().top - 190
                     }, 'slow');
                     $("input[name='cs_sanctioned_amount']").attr("required", true);
                     return false;

                 }
             }
             //end committee_approval

             //mantri_approval
             let mantri_approval = $("input[name='mantri_approval']:checked").val();
             if (mantri_approval == 1) {

                 let mantri_approval_date = $('#mantri_approval_date').val();
                 let mantri_sanctioned_amount = $('#mantri_sanctioned_amount').val();

                 if (mantri_approval_date == '') {
                     $('#err_mantri_approval_date').html('Please enter Committee Approval Date');
                     $('html,body').animate({
                         scrollTop: $("#mantri2").offset().top - 190
                     }, 'slow');
                     $("input[name='mantri_approval_date']").attr("required", true);
                     return false;

                 }

                 if (mantri_sanctioned_amount == '') {

                     $('#err_mantri_sanctioned_amount').html('Please enter Sanctioned Amt');
                     $('html,body').animate({
                         scrollTop: $("#mantri2").offset().top - 190
                     }, 'slow');
                     $("input[name='mantri_sanctioned_amount']").attr("required", true);
                     return false;
                 }
             }
             //end mantri_approval
             // return false;
         <?php } ?>
         //end project Approval

         //Detailed Project Report
         <?php if ((!empty($accessMenu)) && $accessMenu->add_project_detailed_report == 1) { ?>
             let dpr_status = $("input[name='dpr_status']:checked").val();
             if (dpr_status == 1) { //undar Preparation
                 let pro_start_date = $('#pro_start_date').val();

                 if (pro_start_date == '') {
                     $('#err_pro_start_date').html('Please enter Start Date');
                     $('html,body').animate({
                         scrollTop: $("#dpr1").offset().top - 190
                     }, 'slow');
                     $("input[name='pro_start_date']").attr("required", true);
                     return false;
                 }
             } else if (dpr_status == 2) { //undar Preparation
                 let pro_start_date = $('#pro_start_date').val();
                 let pro_completion_date = $('#pro_completion_date').val();

                 if (pro_start_date == '') {
                     $('#err_pro_start_date').html('Please enter Start Date');
                     $('html,body').animate({
                         scrollTop: $("#dpr1").offset().top - 190
                     }, 'slow');
                     $("input[name='pro_start_date']").attr("required", true);
                     return false;
                 }
                 if (pro_completion_date == '') {
                     $('#err_pro_completion_date').html('Please enter Completion Date');
                     $('html,body').animate({
                         scrollTop: $("#dpr1").offset().top - 190
                     }, 'slow');
                     $("input[name='pro_completion_date']").attr("required", true);
                     return false;
                 }
             }
         <?php } ?>
         //end Detailed Project Report

         //Land Acquisition 
         <?php if ((!empty($accessMenu)) && $accessMenu->add_project_land_acquisition == 1) { ?>
             let land_acquisition_req = $("input[name='land_acquisition_req']:checked").val();
             if (land_acquisition_req == 1) {

                 let land_acquisition_status = $("input[name='land_acquisition_status']:checked").val();
                 if (land_acquisition_status == 1) {

                     let land_acquisition_amount = $('#land_acquisition_amount').val();
                     let land_compensation_amount = $('#land_compensation_amount').val();

                     if (land_acquisition_amount == '') {
                         $('#err_land_acquisition_amount').html('Please enter Land Acq Amt');
                         $('html,body').animate({
                             scrollTop: $("#land1").offset().top - 190
                         }, 'slow');
                         $("input[name='land_acquisition_amount']").attr("required", true);
                         return false;
                     }

                     if (land_compensation_amount == '') {

                         $('#err_land_compensation_amount').html('Please enter Land Compensation Amt');
                         $('html,body').animate({
                             scrollTop: $("#land1").offset().top - 190
                         }, 'slow');
                         $("input[name='land_compensation_amount']").attr("required", true);
                         return false;
                     }
                 }
             }
         <?php } ?>
         //end Land Acquisition 

         //Technical / Administrative Approval
         <?php if ((!empty($accessMenu)) && $accessMenu->add_project_tech_adminstrative == 1) { ?>
             //technical_sanction
             let technical_sanction = $("input[name='technical_sanction']:checked").val();
             if (technical_sanction == 1) {
                 let technical_sanction_date = $('#technical_sanction_date').val();
                 let technical_sanction_amount = $('#technical_sanction_amount').val();

                 if (technical_sanction_date == '') {
                     $('#err_technical_sanction_date').html('Please enter Tech Sanction Date');
                     $('html,body').animate({
                         scrollTop: $("#mantri11").offset().top - 190
                     }, 'slow');
                     $("input[name='technical_sanction_date']").attr("required", true);
                     return false;
                 }

                 if (technical_sanction_amount == '') {

                     $('#err_technical_sanction_amount').html('Please enter Tech Sanctioned Amt');
                     $('html,body').animate({
                         scrollTop: $("#mantri11").offset().top - 190
                     }, 'slow');
                     $("input[name='technical_sanction_amount']").attr("required", true);
                     return false;

                 }
             }
             //end technical_sanction

             //technical_sanction
             let administrative_sanction = $("input[name='administrative_sanction']:checked").val();
             if (administrative_sanction == 1) {
                 let administrative_sanction_date = $('#administrative_sanction_date').val();
                 let administrative_sanction_amount = $('#administrative_sanction_amount').val();

                 if (administrative_sanction_date == '') {
                     $('#err_administrative_sanction_date').html('Please enter Tech Sanction Date');
                     $('html,body').animate({
                         scrollTop: $("#mantri11").offset().top - 190
                     }, 'slow');
                     $("input[name='administrative_sanction_date']").attr("required", true);
                     return false;
                 }

                 if (administrative_sanction_amount == '') {

                     $('#err_administrative_sanction_amount').html('Please enter Administrative Sanctioned Amt');
                     $('html,body').animate({
                         scrollTop: $("#mantri11").offset().top - 190
                     }, 'slow');
                     $("input[name='administrative_sanction_amount']").attr("required", true);
                     return false;

                 }
             }
             //end technical_sanction

         <?php } ?>
         //end Technical / Administrative Approval

         //Tender Process
         <?php if ((!empty($accessMenu)) && $accessMenu->add_project_tender == 1) { ?>

         <?php } ?>
         //end Tender Process

         //Work Process
         <?php if ((!empty($accessMenu)) && $accessMenu->add_project_work_process == 1) { ?>
             //Vendor (Contractor) Onboard
             let vender_onboard = $("input[name='vender_onboard']:checked").val();
             if (vender_onboard == 1) {
                 let vendor_name = $('#vendor_name').val();
                 if (vendor_name == '') {
                     $('#err_vendor_name').html('Please enter Vendor name');
                     $('html,body').animate({
                         scrollTop: $("#vendor_name").offset().top - 190
                     }, 'slow');
                     $("input[name='vendor_name']").attr("required", true);
                     return false;
                 }
             }
             //end Vendor (Contractor) Onboard

             //LOI Details
             let loi_issued = $("input[name='loi_issued']:checked").val();
             if (loi_issued == 1) {
                 let loi_date = $('#loi_date').val();
                 if (loi_date == '') {
                     $('#err_loi_date').html('Please enter LOI date');
                     $('html,body').animate({
                         scrollTop: $("#loi_date").offset().top - 190
                     }, 'slow');
                     $("input[name='loi_date']").attr("required", true);
                     return false;
                 }
             }

             //end LOI Details

             //Agreement Details
             let agreement_signed = $("input[name='agreement_signed']:checked").val();
             if (agreement_signed == 1) {
                 let agreement_date = $('#agreement_date').val();
                 if (agreement_date == '') {
                     $('#err_agreement_date').html('Please enter Agreement date');
                     $('html,body').animate({
                         scrollTop: $("#agreement_date").offset().top - 190
                     }, 'slow');
                     $("input[name='agreement_date']").attr("required", true);
                     return false;
                 }
                 let agreement_amount = $('#agreement_amount').val();
                 if (agreement_amount == '') {
                     $('#err_agreement_amount').html('Please enter Agreement Amt');
                     $('html,body').animate({
                         scrollTop: $("#agreement_amount").offset().top - 190
                     }, 'slow');
                     $("input[name='agreement_amount']").attr("required", true);
                     return false;
                 }
             }

             //end Agreement Details

             //work order Details

             let work_order_issued = $("input[name='work_order_issued']:checked").val();
             if (work_order_issued == 1) {
                 let work_order_issued_date = $('#work_order_issued_date').val();
                 if (work_order_issued_date == '') {
                     $('#err_work_order_issued_date').html('Please enter Work order date');
                     $('html,body').animate({
                         scrollTop: $("#work_order_issued_date").offset().top - 190
                     }, 'slow');
                     $("input[name='work_order_issued_date']").attr("required", true);
                     return false;
                 }
             }

             //end work order Details
         <?php } ?>
         //end Work Process

         //Fund Breakup
         <?php if ((!empty($accessMenu)) && $accessMenu->add_fund_breakup == 1) { ?>

         <?php } ?>
         //end Fund Breakup

         //Project Dependencies
         <?php if ((!empty($accessMenu)) && $accessMenu->add_project_dependencies == 1) { ?>

         <?php } ?>
         //end Project Dependencies

         //Contact Information
         <?php if ((!empty($accessMenu)) && $accessMenu->add_project_contact_info == 1) { ?>

         <?php } ?>
         //end Contact Information

         //Project Location/Coordinates
         <?php if ((!empty($accessMenu)) && $accessMenu->add_project_location_coordinate == 1) { ?>

         <?php } ?>
         //end Project Location/Coordinates

         //Other Project Dependencies
         <?php if ((!empty($accessMenu)) && $accessMenu->add_project_oth_dependencies == 1) { ?>

         <?php } ?>
         //end Other Project Dependencies

     }

     $(document).on("change", "#agency_id", function() {
         var selected_agency_ids = $('#agency_id').val();
         var already_agency_ids_selected = $('#budget_type_selected_already').val();
         changeBudgetTypeDropdown(selected_agency_ids, already_agency_ids_selected);
     });

     function changeBudgetTypeDropdown(selected_agency_ids, already_agency_ids_selected) {
         // console.log("selected_agency_ids", selected_agency_ids);
         // console.log("already_agency_ids_selected", already_agency_ids_selected);
         $.ajax({
             type: "POST",
             url: "<?php echo base_url('Master/getBudgetTypeOptionDynamic'); ?>",
             data: {
                 selected_agency_ids: selected_agency_ids,
                 already_agency_ids_selected: already_agency_ids_selected
             },
             success: function(response) {
                 // console.log(response);
                 $('#budget_type').html(response);
             }
         })
     }

     function changeBudgetTypeDynamic() {
         // console.log("helloo innnnn");
         var new_agency_ids = $('#budget_type').val();
         var project_id = $('#project_id').val();
         var donar_agency_id_arr = [];
         var donar_amount_donated_arr = [];
         var fund_sanctioned_amount_arr = [];
         var donar_amount_utilised_arr = [];
         var donar_agency_id = $('select[name="donar_agency_id[]"]');
         var donar_amount_donated = $('input[name="donar_amount_donated[]"]');
         var fund_sanctioned_amount = $('input[name="fund_sanctioned_amount[]"]');
         var donar_amount_utilised = $('input[name="donar_amount_utilised[]"]');

         $.each(donar_agency_id, function(i, v) {
             donar_agency_id_arr.push($(donar_agency_id).eq(i).val());
             donar_amount_donated_arr.push($(donar_amount_donated).eq(i).val());
             donar_amount_utilised_arr.push($(donar_amount_utilised).eq(i).val());
             fund_sanctioned_amount_arr.push($(fund_sanctioned_amount).eq(i).val());
         });

         $.ajax({
             url: '<?= base_url('master/donorTableDataAjax'); ?>',
             type: 'POST',
             data: {
                 project_id: project_id,
                 new_agency_ids: new_agency_ids,
                 donar_agency_id_arr: donar_agency_id_arr,
                 donar_amount_donated_arr: donar_amount_donated_arr,
                 fund_sanctioned_amount_arr: fund_sanctioned_amount_arr,
                 donar_amount_utilised_arr: donar_amount_utilised_arr
             },
             success: function(response) {
                 response = JSON.parse(response);
                 // console.log("response", response);
                 //$('#project_cost').val(response.no_of_rows);
                 $('#donor_agency_rows').html(response.donorHTML_tr);
             }
         });
     }

     // after change any primary-group project auto update comman section fields
     $(document).on("change", "#group_pro_id", function() {
         var group_pro_id = $('#group_pro_id').find(":selected").val();
         if (group_pro_id) {
             $.ajax({
                 url: '<?= base_url('master/proCommanSection'); ?>',
                 type: 'POST',
                 data: {
                     group_pro_id: group_pro_id
                 },
                 success: function(response) {
                     response = JSON.parse(response);
                     //console.log("response", response);
                     $('#collapse2').html(response.collapse2);
                     $('#collapse3').html(response.collapse3);
                     $('#collapse5').html(response.collapse5);
                     $('.dropify').dropify();
                 }
             });
         }
     });
     /*
			    $(document).on("click", "#project_approved", function() {
					  swal('', "Please update CS Committee Approval first. If the CS Committee approval is completed, then automatically show the status as 'Approved'.", 'error').then(function() {
					 // Uncheck the radio button after closing the alert
					  $('#project_approved').prop('checked', false);
				  });
				   
				});
			   

				 $(document).on("click", "#project_sanctioned", function() {
					  swal('', "Please update Mantri Parishad Approval first. If the Mantri Parishad approval is completed, then automatically show the status as 'Sanctioned'.", 'error').then(function() {
					 // Uncheck the radio button after closing the alert
					  $('#project_sanctioned').prop('checked', false);
				  });
				 
			   });
	        */
     $(document).on("click", ".open-image-modal", function() {
         var title = $(this).data('title');
         var date = $(this).data('date');
         var user = $(this).data('user');
         var imgurl = $(this).data('imgurl');

         $('#imageModalLabel').text(title);
         $('#modalImage').attr('src', imgurl);
         $('#modalDate').text(date);
         $('#modalUser').text(user);

         $('#imageModal').modal('show');
     });

     // When + icon is clicked
     $(document).on("click", ".addProjectContactUserRow", function() {
         // Clone the current row
         var newRow = $(this).closest('tr').clone();

         // Clear input values in the new row
         newRow.find('input').val('');
         newRow.find('select').val('');

         // Get the next serial number
         var nextSerial = $('#contactUserTable .contactUserRow').length + 1;

         // Update serial number in the new row
         newRow.find('.serial_number').text(nextSerial);

         // Show the delete button in the new row
         //	newRow.find('.deleteProjectContactUserRow').show();
         newRow.find('.deleteProjectContactUserRow').show();
         newRow.find('.addProjectContactUserRow').hide();

         // Append the cloned row to the table
         $('#contactUserTable').append(newRow);
     });

     // When the delete icon is clicked
     $(document).on("click", ".deleteProjectContactUserRow", function() {
         // Remove the current row
         $(this).closest('tr').remove();

         // Update serial numbers after deleting a row
         $('#contactUserTable .contactUserRow').each(function(index) {
             $(this).find('.serial_number').text(index + 1);
         });
     });


     $(document).on('click', '.deleteProjectContactUserDataRow', function() {
         var $row = $(this).closest('tr');
         var rowId = $(this).parents('tr').data('rowid');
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
                     url: '<?= base_url('master/deleteProjectContactUserDataRow'); ?>',
                     type: 'POST',
                     data: {
                         id: rowId
                     },
                     success: function(response) {
                         var res = JSON.parse(response);
                         if (res.status == 1) {
                             $row.remove();
                             swal('', res.message, 'success');
                         } else {
                             swal("", res.message);
                         }
                     }
                 });
             }
         })
     });




     // On page load
     $(document).ready(function() {

         // On change of start date
         $('#project_start_date').on('changeDate', function() {
             var startDate = $('#project_start_date').datepicker('getDate');

             if (startDate) {
                 var completionDate = new Date(startDate.getTime());
                 completionDate.setDate(completionDate.getDate() + 30);

                 //$('#project_completion_date').datepicker('setDate', completionDate);
             }
         });

         // On change of start date
         /*	$('#project_start_date').on('changeDate', function (e) {
         		var startDate = e.date;

         		// Clone the date and add 30 days (or adjust logic as needed)
         		var completionDate = new Date(startDate);
         		completionDate.setDate(completionDate.getDate() + 30); // +30 days

         		// Set the completion date
         		$('#project_completion_date').datepicker('setDate', completionDate);
         	});
         	*/
     });


     $(document).on('change', '#kmlFilechecktouploadData', function() {
         const fileInput = $(this)[0];
         const errorDiv = $('#error');
         errorDiv.text('');
         if (!fileInput.files || fileInput.files.length === 0) {
             swal('', 'Please select a file.', 'error');
             return;
         }
         const file = fileInput.files[0];
         const fileName = file.name;
         const strictKmlRegex = /^[^\.]+\.kml$/i;
         if (!strictKmlRegex.test(fileName)) {
             swal('', 'Please select a valid .kml file', 'error');
             $(this).val('');
             return false;
         }
     });

     $(document).on('click', '#addDesignDrawing', function() {
         // Clone the last item
         var $lastItem = $('.design-drawing-item').last();
         var $newItem = $lastItem.clone();

         // Clear input values
         $newItem.find('input[type="text"]').val('');
         $newItem.find('textarea').val('');
         $newItem.find('select').val('');
         $newItem.find('input[type="file"]').val('');

         // Append the new item
         $('#designDrawingContainer').append($newItem);
     });

     $(document).on('click', '.deleteProjectDesignDrawing', function() {
         var $row = $(this).closest('tr');
         var rowId = $(this).parents('tr').data('rowid');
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
                     url: '<?= base_url('ProjectAddAjax/deleteProjectDesignDrawing'); ?>',
                     type: 'POST',
                     data: {
                         id: rowId
                     },
                     success: function(response) {
                         var res = JSON.parse(response);
                         if (res.status == 1) {
                             $row.remove();
                             swal('', res.message, 'success');
                         } else {
                             swal("", res.message);
                         }
                     }
                 });
             }
         })
     });

     $(document).on('click', '.editProjectDesignDrawing', function() {
         $('#page-loader').fadeIn();
         $('#project_submit').hide();
         $('#UpdateDesignDrawingdiv').show();
         let id = $(this).data('id');
         let title = $(this).data('title');
         let remark = $(this).data('remark');
         let status = $(this).data('status');

         // Populate values in the first design drawing form (assuming one at a time)
         let container = $('#designDrawingContainer .design-drawing-item').first();

         container.find('#design_drawing_id').val(id);
         container.find('#design_drawing_title').val(title);
         container.find('#design_drawing_remark').val(remark);
         container.find('#design_drawing_status').val(status);

         // Scroll to form
         $('html, body').animate({
             scrollTop: $("#designDrawingContainer").offset().top - 100
         }, 500);
         $('#page-loader').fadeOut('slow');
     });



     // AJAX Update
     $('#UpdateDesignDrawing').on('click', function() {
         $('#page-loader').fadeIn();
         let formData = new FormData();
         formData.append('id', $('#design_drawing_id').val());
         formData.append('title', $('#design_drawing_title').val());
         formData.append('remark', $('#design_drawing_remark').val());
         formData.append('status', $('#design_drawing_status').val());

         // Append file if selected
         let fileInput = $('#design_drawing_document')[0];
         if (fileInput.files.length > 0) {
             formData.append('document', fileInput.files[0]);
         }

         $.ajax({
             url: '<?= base_url("ProjectAddAjax/updateProjectDesignDrawing") ?>', // <-- Adjust this path as per your route/controller
             type: 'POST',
             data: formData,
             contentType: false,
             processData: false,
             dataType: 'json',
             success: function(response) {
                 $('#page-loader').fadeOut('slow');
                 if (response.status == 1) {
                     swal('', response.message, 'success');
                     location.reload();
                 } else {
                     swal("", response.message);
                 }
             },


         });
     });
 </script>



 <script>
     // $(document).ready(function(){
     //     function toggleRemarkBoxes(){
     //         let val = $("input[name='is_critical_project']:checked").val();

     //         if(val == "1"){ 
     //             $("#is_critical_yes_remark_box").show();
     //             $("#is_critical_no_remark_box").hide();
     //         } 
     //         else if(val == "0"){ 
     //             $("#is_critical_no_remark_box").show();
     //             $("#is_critical_yes_remark_box").hide();
     //         } 
     //         else {
     //             $("#is_critical_yes_remark_box").hide();
     //             $("#is_critical_no_remark_box").hide();
     //         }
     //     }

     //     // Page load
     //     toggleRemarkBoxes();

     //     // On change
     //     $("input[name='is_critical_project']").on('change', function(){
     //         toggleRemarkBoxes();
     //     });
     // });
 </script>

 <!-- Project Approvel JS  -->
 <!-- Divisonal Commiitte Remark Hide and show -->
 <script>
     document.addEventListener("DOMContentLoaded", function() {
         function toggleDivisonalCommiitteRemarks() {
             let value = document.querySelector('input[name="division_committee_approval"]:checked')?.value;
             document.getElementById('division_committee_completed_remark_box').style.display = (value == '1') ? 'block' : 'none';
             document.getElementById('division_committee_pending_remark_box').style.display = (value == '2') ? 'block' : 'none';
             document.getElementById('division_committee_not_required_remark_box').style.display = (value == '3') ? 'block' : 'none';
         }
         document.querySelectorAll('input[name="division_committee_approval"]').forEach(radio => {
             radio.addEventListener('change', toggleDivisonalCommiitteRemarks);
         });
         toggleDivisonalCommiitteRemarks();
     });
 </script>
 <!-- CS Commiitte Remark Hide and show -->
 <script>
     document.addEventListener("DOMContentLoaded", function() {
         function toggleRemarks() {
             let value = document.querySelector('input[name="committee_approval"]:checked')?.value;
             document.getElementById('committee_completed_remark_box').style.display = (value == '1') ? 'block' : 'none';
             document.getElementById('committee_pending_remark_box').style.display = (value == '2') ? 'block' : 'none';
             document.getElementById('committee_not_required_remark_box').style.display = (value == '3') ? 'block' : 'none';
         }
         document.querySelectorAll('input[name="committee_approval"]').forEach(radio => {
             radio.addEventListener('change', toggleRemarks);
         });
         toggleRemarks();
     });
 </script>
 <!--=================== Mantri Parishan Remak Hide and Show ====================================-->
 <script>
     document.addEventListener("DOMContentLoaded", function() {
         function toggleMantriRemarks() {
             let value = document.querySelector('input[name="mantri_approval"]:checked')?.value;
             document.getElementById('mantri_completed_remark_box').style.display = (value == '1') ? 'block' : 'none';
             document.getElementById('mantri_pending_remark_box').style.display = (value == '2') ? 'block' : 'none';
             document.getElementById('mantri_not_required_remark_box').style.display = (value == '3') ? 'block' : 'none';
         }
         document.querySelectorAll('input[name="mantri_approval"]').forEach(radio => {
             radio.addEventListener('change', toggleMantriRemarks);
         });
         toggleMantriRemarks();
     });
 </script>
 <!-- ======================= SFC/EFC/PSC Approvals Remak Hide and Show ============================= -->
 <script>
     document.addEventListener("DOMContentLoaded", function() {
         function toggleSfcRemarks() {
             let value = document.querySelector('input[name="sfc_efc_psc_approvals"]:checked')?.value;
             document.getElementById('sfc_completed_remark_box').style.display = (value == '1') ? 'block' : 'none';
             document.getElementById('sfc_pending_remark_box').style.display = (value == '2') ? 'block' : 'none';
             document.getElementById('sfc_not_required_remark_box').style.display = (value == '3') ? 'block' : 'none';
         }
         document.querySelectorAll('input[name="sfc_efc_psc_approvals"]').forEach(radio => {
             radio.addEventListener('change', toggleSfcRemarks);
         });
         toggleSfcRemarks();
     });
 </script>

 <!-- ====================================DPR STATUS Remak Hide and Show ===============================-->

 <script>
     document.addEventListener("DOMContentLoaded", function() {
         function toggleDprRemarks() {
             let value = document.querySelector('input[name="dpr_status"]:checked')?.value;
             document.getElementById('dpr_under_preparation_remark_box').style.display = (value == '1') ? 'block' : 'none';
             document.getElementById('dpr_prepared_remark_box').style.display = (value == '2') ? 'block' : 'none';
             document.getElementById('dpr_tender_with_dpr_remark_box').style.display = (value == '3') ? 'block' : 'none';
             document.getElementById('dpr_not_required_remark_box').style.display = (value == '4') ? 'block' : 'none';
         }
         document.querySelectorAll('input[name="dpr_status"]').forEach(radio => {
             radio.addEventListener('change', toggleDprRemarks);
         });
         toggleDprRemarks();
     });
 </script>

 <!-- ================================T.S. Approvals Remark Hide and Show=====================================-->

 <script>
     document.addEventListener("DOMContentLoaded", function() {
         function toggleTsRemarks() {
             var val = document.querySelector('input[name="technical_sanction"]:checked')?.value;

             document.getElementById('ts_completed_remark_box').style.display = (val === '1') ? 'block' : 'none';
             document.getElementById('ts_pending_remark_box').style.display = (val === '2') ? 'block' : 'none';
             document.getElementById('ts_not_required_remark_box').style.display = (val === '3') ? 'block' : 'none';
         }

         document.querySelectorAll('input[name="technical_sanction"]').forEach(function(el) {
             el.addEventListener('change', toggleTsRemarks);
         });

         // Initial state on page load (edit/create both)
         toggleTsRemarks();
     });
 </script>
 <!-- ================================A.S. Approvals Remark Hide and Show=====================================-->
 <script>
     document.addEventListener("DOMContentLoaded", function() {
         function toggleAdminRemarks() {
             var val = document.querySelector('input[name="administrative_sanction"]:checked')?.value;
             document.getElementById('admin_completed_remark_box').style.display = (val === '1') ? 'block' : 'none';
             document.getElementById('admin_pending_remark_box').style.display = (val === '2') ? 'block' : 'none';
             document.getElementById('admin_not_required_remark_box').style.display = (val === '3') ? 'block' : 'none';
         }

         document.querySelectorAll('input[name="administrative_sanction"]').forEach(function(el) {
             el.addEventListener('change', toggleAdminRemarks);
         });

         toggleAdminRemarks(); // Initial load
     });
 </script>

 <!-- ================================Vendor Onboard Remark Hide and Show=====================================-->
 <script>
     document.addEventListener("DOMContentLoaded", function() {
         function toggleVendorRemark() {
             var val = document.querySelector('input[name="vender_onboard"]:checked')?.value;
             document.getElementById('vendor_yes_remark_box').style.display = (val === '1') ? 'block' : 'none';
             document.getElementById('vendor_no_remark_box').style.display = (val === '0') ? 'block' : 'none';
         }

         document.querySelectorAll('input[name="vender_onboard"]').forEach(function(el) {
             el.addEventListener('change', toggleVendorRemark);
         });

         toggleVendorRemark(); // initial load
     });
 </script>
 <!-- ================================loi_issued Remark Hide and Show=====================================-->

 <script>
     document.addEventListener("DOMContentLoaded", function() {
         function toggleLoiRemark() {
             var val = document.querySelector('input[name="loi_issued"]:checked')?.value;
             document.getElementById('loi_yes_remark_box').style.display = (val === '1') ? 'block' : 'none';
             document.getElementById('loi_no_remark_box').style.display = (val === '0') ? 'block' : 'none';
         }

         document.querySelectorAll('input[name="loi_issued"]').forEach(function(el) {
             el.addEventListener('change', toggleLoiRemark);
         });

         toggleLoiRemark(); // run on page load
     });
 </script>
 <!-- ================================agreement_signed Remark Hide and Show=====================================-->

 <script>
     document.addEventListener("DOMContentLoaded", function() {
         function toggleAgreementRemark() {
             var val = document.querySelector('input[name="agreement_signed"]:checked')?.value;
             document.getElementById('agreement_yes_remark_box').style.display = (val === '1') ? 'block' : 'none';
             document.getElementById('agreement_no_remark_box').style.display = (val === '0') ? 'block' : 'none';
         }

         document.querySelectorAll('input[name="agreement_signed"]').forEach(function(el) {
             el.addEventListener('change', toggleAgreementRemark);
         });

         toggleAgreementRemark(); // run on page load
     });
 </script>
 <!-- ================================work_order_issued Remark Hide and Show=====================================-->

 <script>
     document.addEventListener("DOMContentLoaded", function() {
         function toggleWorkOrderRemark() {
             var val = document.querySelector('input[name="work_order_issued"]:checked')?.value;
             document.getElementById('work_order_yes_remark_box').style.display = (val === '1') ? 'block' : 'none';
             document.getElementById('work_order_no_remark_box').style.display = (val === '0') ? 'block' : 'none';
         }

         document.querySelectorAll('input[name="work_order_issued"]').forEach(function(el) {
             el.addEventListener('change', toggleWorkOrderRemark);
         });

         toggleWorkOrderRemark(); // run on page load
     });
 </script>
 <!-- ================================implementation_start Remark Hide and Show=====================================-->


 <script>
     document.addEventListener("DOMContentLoaded", function() {
         function toggleImplementationRemark() {
             var val = document.querySelector('input[name="implementation_start"]:checked')?.value;
             document.getElementById('implementation_start_yes_remark_box').style.display = (val === '1') ? 'block' : 'none';
             document.getElementById('implementation_start_no_remark_box').style.display = (val === '0') ? 'block' : 'none';
         }

         document.querySelectorAll('input[name="implementation_start"]').forEach(function(el) {
             el.addEventListener('change', toggleImplementationRemark);
         });

         toggleImplementationRemark(); // run on page load
     });



     $(document).ready(function() {
         $('.project_noc_table').DataTable({ 
             paging: false,
             dom: 'Bfrtip', // Buttons, filter, etc.
             buttons: [{
                 extend: 'excelHtml5',
                 text: 'Export to Excel',
                 title: 'NOC & Dependency List',
                 className: 'ct__btn btn btn-primary export-excel-btn',
                 exportOptions: {
                     columns: ':visible' 
                 }
             }],


         });
     });


    //  $(document).on("click", ".editFundAgencyBtn", function() {
    //      let agency_id = $(this).data("agencyid");
    //      let mapping_id = $(this).data("mappingid");
    //      let project_id = $('#project_id').val();
    //      let new_agency_ids = $('#budget_type').val();

    //      // Row ke andar se sanction_amount read karo
    //      let row = $(this).closest("tr");
    //      let sanction_amount = row.find(".sanction_amount_input").val();

    //      $.ajax({
    //          url: '<?php echo base_url('master/saveFundBreak'); ?>',
    //          type: "POST",
    //          data: {
    //              new_agency_ids: new_agency_ids,
    //              mapping_id: mapping_id,
    //              project_id: project_id,
    //              agency_id: agency_id,
    //              sanction_amount: sanction_amount
    //          },
    //          success: function(response) {

    //              let res = JSON.parse(response);

    //              if (res.status == "success") {
    //                  swal({
    //                      title: res.message,
    //                      html: '',
    //                      confirmButtonColor: "#0f9200",
    //                      type: 'success'
    //                  }).then((result) => {
    //                      window.location.reload();

    //                  })
    //              } else {
    //                  alert("Error: " + res.message);
    //              }
    //          }
    //      });
    //  });

     $(document).on("click", ".other_fund_d_r_details", function() {
         var project_id = $(this).data('project-id');
         var agency_id = $(this).data('agency-id');
         loadFundDemandReceivedDetails(project_id, agency_id);
     });


     // Add Fund Demand
     $(document).on("click", "#btnAddDemand", function() {
         $("#fund_request_type").val(1); // Demand
         $("#fundFormBlock").show(); // show form
     });

     // Add Fund Received
     $(document).on("click", "#btnAddReceived", function() {

         $("#fund_request_type").val(2); // Received
         $("#fundFormBlock").show(); // show form
     });

     $(document).on("click", "#saveFundDemandRecivedBtn", function() {

         let formData = new FormData();
        // let update_id = $("#fund_relase_id").val(); // hidden if edit mode
         let update_id = $('#fund_relase_id').length ? $('#fund_relase_id').val().trim() : '';

         if (update_id) {
             formData.append("fund_relase_id", update_id);
         }

         formData.append("fund_request_type", $("#fund_request_type").val());
         formData.append("project_id", $("#fund_demand_recived_project_id").val());
         formData.append("agency_id", $("#fund_demand_recived_agency_id").val());
         formData.append("financial_year", $("#financial_year").val());
         formData.append("fund_amount", $("#fund_amount").val());
         formData.append("fund_date", $("#fund_date").val());
         formData.append("fund_remark", $("#fund_remark").val());

         let total_fund_sanctioned_agency_id = $("#total_fund_sanctioned_agency_id").val();

         let file = $("#fund_document")[0].files[0];
         if (file) {
             formData.append("fund_document", file);
         }
         // Basic Validation

          

         if (total_fund_sanctioned_agency_id === "" || isNaN(total_fund_sanctioned_agency_id) || parseFloat(total_fund_sanctioned_agency_id) <= 0) {
            Swal.fire('Error','Fund Sanctioned amount must be greater than 0', 'error' );
            return;
        }
         if ($("#fund_request_type").val() === "") {
             Swal.fire('Error', 'Please select fund type (Demand or Received)', 'error');
             return;
         }
        


         if ($("#financial_year").val() === "") {
             Swal.fire('Error', 'Please Select financial year', 'error');
             return;
         }
         if ($("#fund_amount").val() === "") {
             Swal.fire('Error', 'Please enter Fund Amount', 'error');
             return;
         }

         if ($("#fund_date").val() === "") {
             Swal.fire('Error', 'Please enter Fund Date', 'error');
             return;
         }


          if (update_id === "" || update_id === null) {
            if (!file) {
                Swal.fire('Error','Please upload fund document', 'error');
                return;
            }
        }




         $.ajax({
             url: "<?= base_url('master/saveFundDemandRecived') ?>",
             type: "POST",
             data: formData,
             dataType: "json", // <<< ADD THIS LINE
             processData: false, //  REQUIRED for FormData
             contentType: false, //  REQUIRED for FormData

             beforeSend: function() {
                 $("#saveFundDemandRecivedBtn").prop("disabled", true).text("Saving...");
             },

             success: function(response) {
                 console.log(response);

                 if (response.status == "success") {
                     $('#OtherFundModal').modal('hide'); // Open modal
                     Swal.fire('Success', response.message, 'success').then(() => {
                         let project_id = $("#fund_demand_recived_project_id").val();
                         let agency_id = $("#fund_demand_recived_agency_id").val();
                         loadFundDemandReceivedDetails(project_id, agency_id);
                         window.location.reload();
                     });
                 } else {
                     Swal.fire('Error', response.message, 'error');
                 }
             },

             error: function() {
                 $("#saveFundDemandRecivedBtn").prop("disabled", false).text("Save");
                 Swal.fire('Error', 'Something went wrong!', 'error');
             }
         });

     });

     function loadFundDemandReceivedDetails(project_id, agency_id) {

         $('#dynamic_content').html('<p>Loading...</p>'); // loader show

         $('#OtherFundModal').modal('show'); // Open modal

         $.ajax({
             url: '<?= base_url("master/FundDemandAndRecivedDetails") ?>',
             type: 'POST',
             data: {
                 project_id: project_id,
                 agency_id: agency_id
             },
             dataType: 'html',
             success: function(response) {
                 $('#dynamic_content').html(response);
             },
             error: function() {
                 $('#dynamic_content').html('<p class="text-danger">Something went wrong.</p>');
             }
         });
     }

     $(document).on("click", ".editFundDemandAndRecived", function() {
         let id = $(this).data("id");
         $('#collapseFilterCount44').addClass('show');

         // Load data using AJAX
         $.ajax({
             url: "<?= base_url('master/getFundDemandAndRecivedById') ?>",
             type: "POST",
             data: {
                 fund_relase_id: id
             },
             dataType: "json",

             success: function(data) {

                 // Show form
               //  $("#fundFormBlock").show();
                 // Fill data into form
                 $("#financial_year").val(data.financial_year);
                 $("#fund_request_type").val(data.fund_request_type);
                 $("#fund_demand_recived_project_id").val(data.project_id);
                 $("#fund_demand_recived_agency_id").val(data.agency_id);
                 $("#fund_amount").val(data.fund_amount);
                 $("#fund_date").val(data.fund_date);
                 $("#fund_remark").val(data.remark);

                 // For update, store id
                 $("#fund_relase_id").remove();
                 $("#fundFormStart").append(`<input type="hidden" id="fund_relase_id" value="${id}">`);

                 // Change button text
                 $("#saveFundDemandRecivedBtn").text("Update");
             }
         });
     });


     $(document).on("click", ".DeleteFundDemandAndRecived", function() {
         let id = $(this).data("id");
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
                     url: '<?= base_url('master/deleteNonSimhasthFundDemadAndProcess'); ?>',
                     type: 'POST',
                     data: {
                         id: id,
                         },
                     success: function(response) {
                         var res = JSON.parse(response);
                         if (res.status == 1) {
                             swal(
                                 '',
                                 res.message,
                                 'success'
                             )
                             location.reload();

                         } else {
                             swal("", res.message);
                         }
                     }
                 });
             }
         })
       
     });

     $(document).on("click", "#saveUCBtn", function() {

           let agencyId = $("#uc_agency_id").val();
           let demandAmount = parseFloat($("#demandAmount").text()) || 0;
            let processAmount = parseFloat($("#processAmount").text()) || 0;

            
            if ((demandAmount <= 0 || processAmount <= 0) && agencyId=='223') {
                Swal.fire(
                    "Error",
                    "Demand Amount and Process Amount must be greater than 0.",
                    "error"
                );
                return;
            }

         if (!$("#project_id").val()) {
             Swal.fire("Error", "Please select a Project.", "error");
             return;
         }
         if (!$("#uc_agency_id").val()) {
             Swal.fire("Error", "Please select an Agency.", "error");
             return;
         }
         if (!$("#uc_amount").val()) {
             Swal.fire("Error", "Please enter UC Amount.", "error");
             return;
         }

         if (!$("#uc_date").val()) {
             Swal.fire("Error", "Please select UC Date.", "error");
             return;
         }

         // File required ho to validation lagao:
         let uc_id = $("#uc_id").val();
        if (uc_id === "") {
            if ($("#uc_document")[0].files.length === 0) {
                Swal.fire("Error", "Please upload the UC Document.", "error");
                return;
            }
        }

         let formData = new FormData();

         formData.append("project_id", $("#project_id").val());
         formData.append("uc_id", $("#uc_id").val()); // ← IMPORTANT
         formData.append("uc_agency_id", $("#uc_agency_id").val());
         formData.append("uc_amount", $("#uc_amount").val());
         formData.append("uc_date", $("#uc_date").val());
         formData.append("remark", $("#remark").val());

         let file = $("#uc_document")[0].files[0];
         if (file) {
             formData.append("uc_document", file);
         }

         $.ajax({
             url: "<?= base_url('master/SaveUtilizationCertificate') ?>",
             type: "POST",
             data: formData,
             processData: false,
             contentType: false,
             dataType: "json",

             beforeSend: function() {
                 $("#saveUCBtn").prop("disabled", true).text("Saving...");
             },

             success: function(response) {
                 $("#saveUCBtn").prop("disabled", false).text("Save");

                 if (response.status == "success") {
                     Swal.fire("Success", response.message, "success").then(() => {
                         $("#FuncUCModal").modal("hide");
                         location.reload();
                     });

                 } else {
                     Swal.fire("Error", response.message, "error");
                 }
             }
         });
     });
     $(document).on("change", "#uc_agency_id", function() {

         var agencyId = $(this).val();
         var ProjectId = $("#project_id").val();

         if (agencyId === '') {
             $('#amountSection').hide();
             return;
         }

         $.ajax({
             url: '<?= base_url("master/getsenctionDemandProcessFund") ?>',
             type: 'POST',
             data: {
                 uc_agency_id: agencyId,
                 ProjectId: ProjectId
             },
             dataType: 'json',
             success: function(res) {
                 if (res.status == 1) {
                     $('#totalSanction').text(res.sensactionAmount);
                     $('#demandAmount').text(res.demand_amount);
                     $('#processAmount').text(res.process_amount);
                     $('#totalUcAmount').text(res.totalUcAmount);

                     $('#amountSection').show();
                 } else {
                     $('#amountSection').hide();
                 }
             }
         });
     });


     $(document).on("click", ".viewUcDetails", function() {

         let project_id = $(this).data("project_id");
         let agency_id = $(this).data("agency_id");

         $.ajax({
             url: "<?= base_url('master/getUtilizationCertificateDetails') ?>",
             type: "POST",
             data: {
                 project_id: project_id,
                 agency_id: agency_id
             },
             beforeSend: function() {
                 $("#ucDetailsdiv").html("<p>Loading...</p>");
             },
             success: function(html) {
                 $("#ucDetailsdiv").html(html);
             },
             error: function() {
                 Swal.fire("Error", "Unable to load data", "error");
             }
         });

     });

     $(document).on("click", "#btnUploadUC", function() {

         $("#uc_id").val(""); // NEW ENTRY
         $("#uc_agency_id").val("");
         $("#uc_amount").val("");
         $("#uc_date").val("");
         $("#remark").val("");
         $("#uc_document").val("");
         $("#uc_document").attr("required", true);


           $("#amountSection").hide();
            $("#totalSanction").text('0');
            $("#demandAmount").text('0');
            $("#processAmount").text('0');
            $("#totalUcAmount").text('0');

         $("#saveUCBtn").text("Save");

         $("#FuncUCModal").modal("show");
     });

     $('#FuncUCModal').on('hidden.bs.modal', function () {
    $('#uc_upload_form')[0].reset();
});

     $(document).on("click", ".editUCBtn", function() {

         let uc_id = $(this).data("uc-id");
         let agency = $(this).data("agency");
         let amount = $(this).data("amount");
         let date = $(this).data("date");
         let remark = $(this).data("remark");

         $("#uc_id").val(uc_id); // hidden field
         $("#uc_agency_id").val(agency);
         $("#uc_amount").val(amount);
         $("#uc_date").val(date);
         $("#remark").val(remark);

         // File ko required nahi rakhen edit me
         $("#uc_document").attr("required", false);

         $("#saveUCBtn").text("Update UC");
          $("#uc_agency_id").trigger("change");

         $("#FuncUCModal").modal("show");
     });
 </script>
 <script>

     $(document).on('click', '.scroll__up_bt', function() {
         // Smooth scroll to form start
         $('html, body').animate({
             scrollTop: $('#fundFormStart').offset().top - 20
         }, 600); 
     });


     $(document).on("click", ".editFundAgencyBtn", function () {
        let row = $(this).closest("tr");

        // text hide, input show
        row.find(".sanction_amount_text").addClass("d-none");
        row.find(".sanction_amount_input").removeClass("d-none").focus();

        // edit hide, save show
        row.find(".editFundAgencyBtn").addClass("d-none");
        row.find(".saveFundAgencyBtn").removeClass("d-none");
    });

        $(document).on("click", ".saveFundAgencyBtn", function () {

            let row = $(this).closest("tr");

            let agency_id   =  $(this).data("agencyid");
            let mapping_id  =  $(this).data("mappingid");
            let project_id  = $('#project_id').val();
            let new_agency_ids = $('#budget_type').val();

            let sanction_amount = row.find(".sanction_amount_input").val();

            // ✅ Validation
            if (sanction_amount === '' || isNaN(sanction_amount) || parseFloat(sanction_amount) <= 0) {
                Swal.fire('Error', 'Sanction amount must be greater than 0', 'error');
                return;
            }

            $.ajax({
                url: '<?= base_url("master/saveFundBreak"); ?>',
                type: "POST",
                data: {
                    new_agency_ids: new_agency_ids,
                    mapping_id: mapping_id,
                    project_id: project_id,
                    agency_id: agency_id,
                    sanction_amount: sanction_amount
                },
                beforeSend: function () {
                    row.find(".saveFundAgencyBtn i").removeClass('fa-check').addClass('fa-spinner fa-spin');
                },
                success: function (response) {

                    let res = JSON.parse(response);

                    if (res.status === "success") {

                        Swal.fire({
                            title: res.message,
                            icon: 'success',
                            confirmButtonColor: "#0f9200"
                        });

                         location.reload();

                        // OPTIONAL: page reload
                        // window.location.reload();

                    } else {
                        Swal.fire('Error', res.message, 'error');
                    }
                },
                complete: function () {
                    row.find(".saveFundAgencyBtn i")
                        .removeClass('fa-spinner fa-spin')
                        .addClass('fa-check');
                }
            });
        });



  $(document).on("click", ".DeleteUCBtn", function() {
         let uc_id = $(this).data("uc-id");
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
                     url: '<?= base_url('master/deleteUC'); ?>',
                     type: 'POST',
                     data: {
                         uc_id: uc_id,
                         },
                     success: function(response) {
                         var res = JSON.parse(response);
                         if (res.status == 1) {
                             swal(
                                 '',
                                 res.message,
                                 'success'
                             )
                             location.reload();

                         } else {
                             swal("", res.message);
                         }
                     }
                 });
             }
         })
       
     });


document.getElementById('la_progress').addEventListener('input', function () {
    if (this.value < 0) this.value = 0;
    if (this.value > 100) this.value = 100;
});




$(document).on('click', '.add-row', function () {
    let row = $(this).closest('.infra-row');
    let clone = row.clone();   // create copy

    // clear values in clone
    clone.find('select').val('');
    clone.find('input').val('');

    // hide add button in the cloned row
    clone.find('.add-row').hide();

    // show remove button in the cloned row
    clone.find('.remove-row').show();

    // append the clone
    $('#infraRows').append(clone);
});

// delete/remove row
$(document).on('click', '.remove-row', function () {
    $(this).closest('.infra-row').remove();
});


$(document).on('change', 'input[name="land_acquisition_status"]', function () {
    if ($(this).val() == '4') {
        $('#la_progress').val('100');
    } else {
        $('#la_progress').val('');
    }
});


$(document).on('click', '.btn-edit-call', function(e) {
    e.preventDefault();
    var tender_call_id = $(this).data('id');
    var key = $(this).data('key');
    var project_id  = $('#project_id').val();
     // Visual feedback
   // $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Loading...');
   $('#editCallModal').modal('show');
    $.ajax({
        url: "<?= base_url('ProjectAddAjax/getTenderCallDetailsByTenderId'); ?>", // Update with your actual URL
        type: "POST",
        data: { 
            tender_call_id: tender_call_id,
            project_id : project_id,
            key: key 
        },
        success: function(response) {
            // Replace the static summary with the editable form
            $('#modal_content_area').html(response); // Modal ke andar HTML dala
          
        },
        error: function() {
            $(this).prop('disabled', false).html('<i class="fa fa-edit"></i> Edit');
        }
    });
});

$(document).on('change', '.parent-tender-edit', function() {
        var status = $(this).val();    
        if (status == "1") {
            // Yes click karne par show
            $('.modal_tender_published_div').slideDown().show();
        } else {
            // No click karne par hide
            $('.modal_tender_published_div').slideUp().hide();
        }
    });




$(document).on('change', '.tech-eval-radio', function() {
        var status = $(this).val();   
        if (status == "1") {
            $('#tech_eval_date_container').fadeIn();
        } else {
            $('#tech_eval_date_container').fadeOut();
        }
    });


$(document).on('change', '.fin-eval-radio', function() {
        var status = $(this).val();   
        if (status == "1") {
            $('#fin_eval_date_container').fadeIn();
        } else {
            $('#fin_eval_date_container').fadeOut();
        }
    });

$(document).on('change', '.fin-sanction-radio', function() {
        var status = $(this).val();   
        if (status == "1") {
            $('.fin_sanction_details_div').fadeIn();
        } else {
            $('.fin_sanction_details_div').fadeOut();
        }
    });

$(document).on('change', '.sf-tender-edit', function() {
        var status = $(this).val();   
        if (status == "0") {
            $('#edit_tender_reason_div').fadeIn();
        } else {
            $('#edit_tender_reason_div').fadeOut();
        }
    });

$(document).on('click', '#btn_save_tender', function(e) {
    e.preventDefault(); // Page reload rokne ke liye
               var form = $('#frm_update_tender_call')[0]; 
                var formData = new FormData(form);
                var submitBtn = $('#btn_save_tender');
                submitBtn.prop('disabled', true);

                $.ajax({
                    url: "<?= base_url('ProjectAddAjax/updateTendarCallData'); ?>", // Apna Controller URL badlein
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: "JSON",
                    success: function(response) {
                        if (response.status == 'success') {
                            // 2. Success Alert
                            Swal.fire({
                                icon: 'success',
                                title: 'Updated!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                               location.reload(); // Page refresh
                            });
                        } else {
                            // 3. Error Alert (Validation or Business logic error)
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: response.message
                            });
                        }
                    },
                    error: function() {
                        // 4. System Error Alert
                        Swal.fire({
                            icon: 'error',
                            title: 'Server Error',
                            text: 'Something went wrong on the server side.'
                        });
                    },
                    complete: function() {
                        submitBtn.prop('disabled', false);
                    }
                });
    });

</script>

<script>
$(document).ready(function() {

    // 1. PHP Array ko JavaScript Options string me convert karna
    let dropdownOptions = '<option value="">-- Select Expense Type --</option>';
    <?php if(!empty($UnsavedFundDistribution)): ?>
        <?php foreach($UnsavedFundDistribution as $type): ?>
            <?php 
            // Agar ID 1 ya 2 hai toh loop ko aage badha do (skip kar do)
            if (in_array($type->id, [1, 2])) {
                continue; 
            }
        ?>
            dropdownOptions += '<option value="<?= $type->id; ?>"><?= addslashes($type->name); ?></option>';
        <?php endforeach; ?>
    <?php endif; ?>

    // 2. Row Append Functionality (Delegated to table parent `#financeDistributionTable`)
    $(document).on('click', '.btn-add-row-fund-distribution', function(e) {
        e.preventDefault(); 
        
        let newRow = `
            <tr>
                <td>
                    <select name="finance_distribution_type_id[]" class="form-control finance_distribution-type" required>
                        ${dropdownOptions}
                    </select>
                </td>
                <td>
                    <input type="text" name="finance_distribution_amount[]" class="form-control finance_distribution-amount" placeholder="0.00" onkeypress="onlynumeric(event)">
                </td>
                <td>
                    <input type="text" name="finance_distribution_gst_percent[]" class="form-control finance_distribution-gst-percent" placeholder="e.g. 18" onkeypress="onlynumeric(event)">
                </td>
                <td>
                    <input type="text" name="finance_distribution_gst_amount[]" class="form-control finance_distribution-gst-amount" placeholder="0.00" readonly>
                </td>
                <td>
                    <input type="text" name="finance_distribution_total[]" class="form-control finance_distribution-total" placeholder="0.00" readonly>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm btn-remove-row-fund-distribution"><i class="bi bi-dash">-</i></button>
                </td>
            </tr>`;
            
        $('#financeDistributionTable tbody').append(newRow);
    });

    // 3. Row Remove Functionality
    $('#financeDistributionTable').on('click', '.btn-remove-row-fund-distribution', function(e) {
        e.preventDefault();
        $(this).closest('tr').remove();
    });

    // 4. Mathematical Calculations (Calculates row element input dynamically)
    $('#financeDistributionTable').on('input', '.finance_distribution-amount, .finance_distribution-gst-percent', function() {
        let row = $(this).closest('tr');
        let distributionType = row.attr('data-distrtributionType');
        let amount = parseFloat(row.find('.finance_distribution-amount').val()) || 0;
        let gstPercent = parseFloat(row.find('.finance_distribution-gst-percent').val()) || 0;

        // Calculations logic
        let gstAmount = (amount * gstPercent) / 100;
        let totalSum = amount + gstAmount;

        if(distributionType==2){
                 $('#agreement_gst_percent').val(gstPercent);
                 $('#agreement_gst_amount').val(gstAmount.toFixed(2));
                 $('#agreement_total_amount').val(totalSum.toFixed(2));

        }

        // Set output values
        row.find('.finance_distribution-gst-amount').val(gstAmount.toFixed(2));
        row.find('.finance_distribution-total').val(totalSum.toFixed(2));
    });
});

$(document).on('input', '.financial_expense-input', function() {
        let $row = $(this).closest('tr');
        
        // 1. Row Level Percentage Calculation
        let totalAmount = parseFloat($row.find('.row-total-amount').val()) || 0;
        let expenseAmount = parseFloat($(this).val()) || 0;

        if (expenseAmount > totalAmount) {
            // Input box ko khali karein taaki galat value submit na ho
            $(this).val('');
            $row.find('.row-progress-percent').text('0.00%');
            
            // Grand totals ko fir se recalculate karein zero value ke saath
            calculateGrandExpenses();
             swal("Error", "Expenses cannot be greater than the Total Amount", "error");

            return false; // Code ko aage badhne se rokein
        }
        
        let progressPercent = 0;
        if (totalAmount > 0) {
            progressPercent = (expenseAmount / totalAmount) * 100;
        }
        
        // UI me percentage show karna (2 decimal tak)
        $row.find('.row-progress-percent').text(progressPercent.toFixed(2) + '%');
        
        // 2. Footer Grand Totals Calculation
        calculateGrandExpenses();
    });

    function calculateGrandExpenses() {
        let grandExpenses = 0;
        let grandTotalAmount = parseFloat($('#footer_grand_total').text()) || 0;

        // Saare rows ke expenses ko jodna
        $('.financial_expense-input').each(function() {
            let value = parseFloat($(this).val()) || 0;
            grandExpenses += value;
        });

        // Footer me Expense Total update karna
        $('#footer_grand_expenses').text(grandExpenses.toFixed(2));

        // Footer me Grand Progress % update karna
        let grandProgressPercent = 0;
        if (grandTotalAmount > 0) {
            grandProgressPercent = (grandExpenses / grandTotalAmount) * 100;
        }
        $('#footer_grand_progress').text(grandProgressPercent.toFixed(2) + '%');
    } 


    $(document).on('click', '.view-history-btn', function() {
        var financeId = $(this).data('id'); // Row se primary ID nikalna
        
        // Modal open karne se pehle placeholder loader lagana
        $('#history-modal-content').html('<div class="text-center py-4"><i class="fa fa-spinner fa-spin fa-2x text-info"></i><p class="mt-2 text-muted">Fetching log data, please wait...</p></div>');
        
        // Modal ko programmatically open karna
        $('#expenseHistoryModal').modal('show');
        
        // AJAX request bhejna controller ko
        $.ajax({
            url: '<?= base_url("ProjectAddAjax/get_finance_history"); ?>', // Apne controller route ke mutabik url badlein
            type: 'POST',
            data: { finance_distribution_id: financeId },
            dataType: 'html', // Hum HTML table return karwayenge controller se
            success: function(response) {
                // Return hua HTML seedhe modal me chipkana
                $('#history-modal-content').html(response);
            },
            error: function() {
                $('#history-modal-content').html('<div class="alert alert-danger">Something went wrong while fetching logs. Please try again.</div>');
            }
        });
    });

    $(document).on('input', '.calc-trigger', function() {
        // Sanitize input to allow only valid floats
        let currentVal = $(this).val().replace(/[^0-9.]/g, '');
        if ((currentVal.match(/\./g) || []).length > 1) {
            currentVal = currentVal.replace(/\.+$/, "");
        }
        $(this).val(currentVal);

        // Values extraction
        let baseAmount = parseFloat($('#agreement_amount').val()) || 0;
        let gstPercent = parseFloat($('#agreement_gst_percent').val()) || 0;

        // GST & Total Calculations
        let gstAmount = (baseAmount * gstPercent) / 100;
        let totalAmount = baseAmount + gstAmount;

        // Populate values into fields
        $('#agreement_gst_amount').val(gstAmount.toFixed(2));
        $('#agreement_total_amount').val(totalAmount.toFixed(2));

        // Live text conversion into Indian Words preview
        if (baseAmount > 0) {
            let wordsText = convertNumberToIndianWords(baseAmount);
            $('#agreement_amount_words').text(wordsText);
        } else {
            $('#agreement_amount_words').text('');
        }


       let targetRow = $('#financeDistributionTable').find('tr[data-distrtributionType="2"]');
        if (targetRow.length > 0) {
            // 1. Row ke inputs me automatic values set karein
            targetRow.find('.finance_distribution-amount').val(baseAmount);
            targetRow.find('.finance_distribution-gst-percent').val(gstPercent);
            targetRow.find('.finance_distribution-gst-amount').val(gstAmount.toFixed(2));
            targetRow.find('.finance_distribution-total').val(totalAmount.toFixed(2));
        }



    });

    function convertNumberToIndianWords(num) {
        num = parseFloat(num) || 0;
        if (num === 0) return '';
        
        var strNum = num.toString().split('.');
        var integerPart = parseInt(strNum[0]);
        var decimalPart = strNum[1] ? parseInt(strNum[1].substr(0, 2)) : 0;
        var words = "";

        var a = ['', 'One ', 'Two ', 'Three ', 'Four ', 'Five ', 'Six ', 'Seven ', 'Eight ', 'Nine ', 'Ten ', 'Eleven ', 'Twelve ', 'Thirteen ', 'Fourteen ', 'Fifteen ', 'Sixteen ', 'Seventeen ', 'Eighteen ', 'Nineteen '];
        var b = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

        function inWords(n) {
            if (n < 20) return a[n];
            if (n < 100) return b[Math.floor(n / 10)] + (n % 10 !== 0 ? " " + a[n % 10] : "");
            if (n < 1000) return a[Math.floor(n / 100)] + "Hundred " + (n % 100 !== 0 ? "and " + inWords(n % 100) : "");
            if (n < 100000) return inWords(Math.floor(n / 1000)) + "Thousand " + (n % 1000 !== 0 ? inWords(n % 1000) : "");
            if (n < 10000000) return inWords(Math.floor(n / 100000)) + "Lakh " + (n % 100000 !== 0 ? inWords(n % 100000) : "");
            return inWords(Math.floor(n / 10000000)) + "Crore " + (n % 10000000 !== 0 ? inWords(n % 10000000) : "");
        }

        if (integerPart > 0) words += inWords(integerPart) + "Rupees ";
        if (decimalPart > 0) words += (integerPart > 0 ? "and " : "") + inWords(decimalPart) + "Paise ";
        
        return words + "Only";
    }
    $(document).on('input', '.cost-sync-project-tentitive-cost', function() {
        var currentVal = $(this).val(); 
        $('.cost-sync-project-tentitive-cost').val(currentVal);
    });
    $(document).on('input', '.cost-sync-project-div-comm-san-cost', function() {
        var currentVal = $(this).val(); 
        $('.cost-sync-project-div-comm-san-cost').val(currentVal);
    });
    $(document).on('input', '.cost-sync-cs-sanctioned-cost', function() {
        var currentVal = $(this).val(); 
        $('.cost-sync-cs-sanctioned-cost').val(currentVal);
    });
    $(document).on('input', '.cost-sync-cs-sanctioned-cost', function() {
        var currentVal = $(this).val(); 
        $('.cost-sync-cs-sanctioned-cost').val(currentVal);
    });
    $(document).on('input', '.cost-sync-mantri-sanc-cost', function() {
        var currentVal = $(this).val(); 
        $('.cost-sync-mantri-sanc-cost').val(currentVal);
    });
    $(document).on('input', '.cost-sync-project-sfc-cost', function() {
        var currentVal = $(this).val(); 
        $('.cost-sync-project-sfc-cost').val(currentVal);
    });
    $(document).on('input', '.cost-sync-project-DPR-cost', function() {
        var currentVal = $(this).val(); 
        $('.cost-sync-project-DPR-cost').val(currentVal);
    });
    $(document).on('input', '.cost-sync-project-land-acq-cost', function() {
        var currentVal = $(this).val(); 
        $('.cost-sync-project-land-acq-cost').val(currentVal);
    });
    $(document).on('input', '.cost-sync-project-land-compe-cost', function() {
        var currentVal = $(this).val(); 
        $('.cost-sync-project-land-compe-cost').val(currentVal);
    });
    $(document).on('input', '.cost-sync-project-land-compe-cost', function() {
        var currentVal = $(this).val(); 
        $('.cost-sync-project-land-compe-cost').val(currentVal);
    });
    $(document).on('input', '.cost-sync-project-la-paid-cost', function() {
        var currentVal = $(this).val(); 
        $('.cost-sync-project-la-paid-cost').val(currentVal);
    });
    $(document).on('input', '.cost-sync-project-tech-sen-cost', function() {
        var currentVal = $(this).val(); 
        $('.cost-sync-project-tech-sen-cost').val(currentVal);
    });
    $(document).on('input', '.cost-sync-project-admini-sen-cost', function() {
        var currentVal = $(this).val(); 
        $('.cost-sync-project-admini-sen-cost').val(currentVal);
    });
    $(document).on('input', '.cost-sync-project-tender-tentit-cost', function() {
        var currentVal = $(this).val(); 
        $('.cost-sync-project-tender-tentit-cost').val(currentVal);
    });
    $(document).on('input', '.cost-sync-project-tender-financial-san-cost', function() {
        var currentVal = $(this).val(); 
        $('.cost-sync-project-tender-financial-san-cost').val(currentVal);
    });
    $(document).on('input', '.cost-sync-project-agreement-cost', function() {
        var currentVal = $(this).val(); 
        $('.cost-sync-project-agreement-cost').val(currentVal);
    });


    $(document).on('click', '.fund-distribution-remove', function(e) {
    e.preventDefault();

    var rowId = $(this).attr('id'); 
    var clickedButton = $(this);

    // Backward Compatible Confirmation Popup
    Swal.fire({
        title: 'Are you sure?',
        text: "Do you want to remove this fund distribution?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        // पुराने वर्जन के लिए: result या result.value दोनों को चेक कर रहे हैं
        if (result === true || result.value) { 
            
            // Trigger AJAX call
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('ProjectAddAjax/remove_fund_distribution'); ?>", 
                data: { id: rowId },
                dataType: "json",
                success: function(response) {
                    if (response.status == 'success') {
                        // Success Alert
                        Swal.fire({
                            title: 'Success!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then((okResult) => {
                            // पुराना वर्जन सपोर्ट रीलोड
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Server Error!', 'Unable to connect to the server. Please try again later.', 'error');
                }
            });
            
        }
    });
});

$(document).on('click', '.view-amount-log', function() {
    let projectId = $(this).attr('data-project-id');
    let amountType = $(this).attr('data-amount-type');
    let modalTitle = $(this).attr('data-title');
    let modalReletedId = $(this).attr('data-related-id');

    // Agar project id nahi milti toh aage na badhein
    if (!projectId || !amountType) {
        alert('Project data missing!');
        return false;
    }

    // Modal Title set karein
    $('#amountLogModalTitle').text(modalTitle);
    
    // Loader placeholder lagayein jab tak data aaye
    $('#amountLogDataBody').html('<tr><td colspan="5" class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading log data...</td></tr>');
    
    // Modal ko open karein
    $('#amountLogModal').modal('show');

    // AJAX Call
    $.ajax({
    url: '<?= base_url("ProjectAddAjax/getProjectAmountLogs") ?>',
    type: 'POST',
    data: {
        project_id: projectId,
        amount_type: amountType,
        related_id: modalReletedId,
    },
    dataType: 'json',
    success: function(response) {
        // Controller se bani-banayi HTML seedhe tbody me daal dein
        $('#amountLogDataBody').html(response.html);
    },
    error: function() {
        $('#amountLogDataBody').html('<tr><td colspan="5" class="text-center text-danger">Error fetching data. Please try again.</td></tr>');
    }
});
});

$(document).on('click', '#btn-add-milestone', function () {

    let project_id = $('#project_id').val();
    let milestone_name = $.trim($('#milestone_name').val());
    let milestone_date = $('#milestone_date').val();
    let milestone_amount = $('#milestone_amount').val();

    let milestone_id = $('#milestone_id').val();


  if (milestone_name === '') {
    Swal.fire('Error!', 'Please enter milestone name', 'error').then(() => {
        $('#milestone_name').focus();
    });
    return false;
    }

    if (milestone_date === '') {
        Swal.fire('Error!', 'Please select milestone date', 'error').then(() => {
            $('#milestone_date').focus();
        });
        return false;
    }

    if (milestone_amount === '') {
        Swal.fire('Error!', 'Please enter progress as per contract', 'error').then(() => {
            $('#milestone_amount').focus();
        });
        return false;
    }

    if (parseFloat(milestone_amount) < 0  ) {
        Swal.fire('Error!', 'Progress must be Grather Then 0', 'error').then(() => {
            $('#milestone_amount').focus();
        });
        return false;
    }

    let $btn = $('#btn-add-milestone');
     let isEdit = milestone_id !== '';

    $.ajax({
        url: "<?= base_url('master/addMilestone'); ?>",
        type: "POST",
        dataType: "json",
        data: {
            project_id: project_id,
            milestone_name: milestone_name,
            milestone_date: milestone_date,
            milestone_amount: milestone_amount,
            milestone_id: milestone_id
        },

        beforeSend: function () {
            $btn.prop('disabled', true).text('Saving...');
              if (isEdit) {
                $btn.text('Updating...');
            } else {
                $btn.text('Saving...');
            }
        },

        success: function (response) {
            if (response.status === true) {
                Swal.fire('Success!', response.message, 'success').then(() => {
                    window.location.href = "<?php echo current_url(); ?>";
                });
            } else {
                Swal.fire('Error!', response.message, 'error');
            }
        },

        error: function () {
            alert('Something went wrong. Please try again.');
        },

        complete: function () {
            $btn.prop('disabled', false).text('Add Milestone');
        }
    });
});


$(document).on('click', '.btn-edit-milestone', function () {

    let milestone_id = $(this).data('id');
    let milestone_name = $(this).data('name');
    let milestone_date = $(this).data('date');
    let milestone_amount = $(this).data('amount');

    $('#milestone_id').val(milestone_id);
    $('#milestone_name').val(milestone_name);
    $('#milestone_date').val(milestone_date);
    $('#milestone_amount').val(milestone_amount);

    $('#btn-add-milestone')
        .text('Update Milestone')
        .removeClass('btn-primary')
        .addClass('btn-success');

    $('#milestone_name').focus();
});


$(document).on('click', '.btn-delete-milestone', function () {

    const button = $(this);
    const milestoneId = button.data('id');
    const milestoneName = button.data('name');

    if (!confirm('Are you sure you want to delete "' + milestoneName + '" milestone?')) {
        return;
    }

    button.prop('disabled', true);

    $.ajax({
        url: '<?= base_url("ProjectAddAjax/deleteMilestone"); ?>',
        type: 'POST',
        dataType: 'json',
        data: {
            milestone_id: milestoneId
        },
        success: function (response) {
            if (response.status) {
                 Swal.fire('Success!', response.message, 'success');
                button.closest('tr').fadeOut(300, function () {
                    $(this).remove();
                });

            } else {
                button.prop('disabled', false);
            }
        },
        error: function () {
             Swal.fire('Error!', 'Something went wrong. Please try again.', 'error');
            button.prop('disabled', false);
        }
    });
});

 $(document).on('click', '.btn_add_revision', function (e) {
        e.preventDefault();
        let revisionType = $(this).data('revision-type');
        let projectId    = $(this).data('project-id');
        $.ajax({
            url: "<?= base_url('ProjectAddAjax/loadRevisionModal'); ?>",
            type: "POST",
            data: {
                project_id: projectId,
                revision_type: revisionType
            },

            beforeSend: function () {
                $('#revisionModalContent').html(`
                    <div class="modal-body text-center py-5">
                        <i class="fa fa-spinner fa-spin fa-2x text-primary"></i>
                        <p class="mt-2 mb-0">Loading...</p>
                    </div>
                `);

                $('#revisionModal').modal('show');
            },

            success: function (response) {
                $('#revisionModalContent').html(response);
            },

            error: function () {
                $('#revisionModalContent').html(`
                    <div class="modal-body text-center py-5">
                        <div class="alert alert-danger">
                            Something went wrong. Please try again.
                        </div>
                    </div>
                `);
            }
        });

    });

    $(document).on('input', '#rev_amount, #rev_gst_percent', function () {

    let amount  = parseFloat($('#rev_amount').val()) || 0;
    let gstPer  = parseFloat($('#rev_gst_percent').val()) || 0;

    let gstAmt  = (amount * gstPer) / 100;
    let total   = amount + gstAmt;

    $('#rev_total_amount').val(total.toFixed(2));
  });


  $(document).on('click', '#btn_save_revision', function (e) {

    e.preventDefault();

    let $btn  = $(this);
    let $form = $('#form_project_revision');

    let amount      = $.trim($('#rev_amount').val());
    let sanctionDate = $.trim($('#sanction_date').val());
    let remarks     = $.trim($('#remarks').val());

    if (amount === '') {
        alert('Please enter Revised Amount.');
        $('#rev_amount').focus();
        return false;
    }

    if (sanctionDate === '') {
        alert('Please select Revised Date.');
        $('#sanction_date').focus();
        return false;
    }

    if (remarks === '') {
        alert('Please enter Revision Reason / Remark.');
        $('#remarks').focus();
        return false;
    }

    // AJAX se loaded form ka complete data + file automatically aa jayega
    let formData = new FormData($form[0]);

    $.ajax({
        url: "<?= base_url('master/save_project_revision'); ?>",
        type: "POST",
        data: formData,
        dataType: "json",
        contentType: false,
        processData: false,

        beforeSend: function () {
            $btn.prop('disabled', true);
            $btn.html('<i class="fa fa-spinner fa-spin"></i> Saving...');
        },

        success: function (response) {
            if (response.status === 'success') {
                Swal.fire('Success!', response.message, 'success');
                location.reload();
            } else {
                Swal.fire('Error!', response.message || 'Unable to save revision.', 'error');
                $btn.prop('disabled', false);
                $btn.html('Save Revision');
            }
        },

        error: function (xhr, status, error) {
             Swal.fire('Error!', 'Something went wrong. Please Try Again !', 'error');
            alert('.');

            $btn.prop('disabled', false);
            $btn.html('Save Revision');
        }
    });

});

</script>
