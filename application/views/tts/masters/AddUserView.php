<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title><?php if(isset($user) && !empty($user)) echo 'Update'; else echo 'Add';?> User</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('tts/common/dashhead');?>


    <!-- Summernote css -->
    <link href="<?=base_url('assets/tts/css/summernote-bs4.min.css');?>" rel="stylesheet" type="text/css" />

</head>
<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

            <!-- <div id="preloader">
                <div id="status">
                    <div class="spinner-chase">
                        <div class="chase-dot"></div>
                        <div class="chase-dot"></div>
                        <div class="chase-dot"></div>
                        <div class="chase-dot"></div>
                        <div class="chase-dot"></div>
                        <div class="chase-dot"></div>
                    </div>
                </div>
            </div> -->
            
            <?php $this->load->view('tts/common/dashheader');?>
            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="main-content">

                <div class="page-content">
                    <div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <h4 class="mb-0 font-size-18"><?php if(isset($user) && !empty($user)) echo 'Update'; else echo 'Add';?> User</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="<?=base_url('tts/dashboard');?>">Home</a></li>
                                            <li class="breadcrumb-item"><a href="<?=base_url('tts/master/users');?>">Add/Edit User</a></li>
                                       
                                            <li class="breadcrumb-item active"><?php if(isset($user) && !empty($user)) echo 'Update'; else echo 'Add';?> User</li>
                                        
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                <?php if(!empty($this->session->flashdata('message'))){ ?>
                                <p class="alert alert-primary alert-dismissable" role="alert">
                                    <?php echo $this->session->flashdata('message'); }?> 
                                </p> 

                                <!-- <h4 class="card-title mb-4">Create New Task</h4> -->
                                <form id="user_form" class="outer-repeater float-none" action="<?=base_url('tts/master/addedituser');?>" method="POST" onsubmit="return validateForm()" enctype='multipart/form-data'>  

                                    <input id="user_id" name="user_id" value="<?php if(isset($user) && !empty($user)) echo $user->user_id?>" type="hidden" />
                                            <div data-repeater-list="" class="outer">
                                                <div class="outer">
                                                    <div class="form-group row mb-3">
                                                        <label for="taskname" class="col-form-label col-lg-2">Full Name</label>
                                                        <div class="col-lg-4">
                                                          <input class="form-control" type="text" name="user_full_name" id="user_full_name" placeholder=" Enter Name"   onkeyup="leftTrim(this)" onkeypress="return withoutspecialnumeric(event)" value="<?php if(isset($user) && !empty($user)) echo $user->user_full_name; ?>">
                                                        <span id="error_user_full_name" class="text-danger"></span>
                                                        </div>
                                                        <label for="taskname" class="col-form-label col-lg-2">Email</label>
                                                        <div class="col-lg-4">
                                                        <input class="form-control" type="email" name="user_email" id="user_email" placeholder=" Enter Email" value="<?php if(isset($user) && !empty($user)) echo $user->user_email; ?>">
                                                        <span id="error_user_email" class="text-danger"></span>
                                                    </div>
                                                                                                </div>
                                                        </div>

                                                        <div class="form-group row mb-3">
                                                        <label for="taskname" class="col-form-label col-lg-2">User Designation</label>
                                                        <div class="col-lg-4">
                                                        <input class="form-control" type="text" name="user_designation" id="user_designation" placeholder=" Enter Designation" onkeyup="leftTrim(this)"  value="<?php if(isset($user) && !empty($user)) echo $user->user_designation; ?>">
                                                        <span id="error_user_designation" class="text-danger"></span>                                                        </div>
                                                        <label for="taskname" class="col-form-label col-lg-2">Mobile Number</label>
                                                        <div class="col-lg-4">
                                                                    <input class="form-control" type="tel" name="user_mobile" id="user_mobile" placeholder=" Enter Mobile Number" onkeypress="onlynumeric(event)" value="<?php if(isset($user) && !empty($user)) echo $user->user_mobile; ?>">
                                                                 <span id="error_user_mobile" class="text-danger"></span>
                                                                                                                           </div>
                                                        </div>

                                                        <div class="form-group row mb-3">
                                                        <label for="taskname" class="col-form-label col-lg-2">Username</label>
                                                        <div class="col-lg-4">
                                                        <input class="form-control" type="text" name="user_name" id="user_name" placeholder=" Enter username" value="<?php if(isset($user) && !empty($user)) echo $user->user_name; ?>">
                                                        <span id="error_user_name" class="text-danger"></span>                                                        </div>
                                                        <label for="taskname" class="col-form-label col-lg-2">Password</label>
                                                        <div class="col-lg-4">
                                                            <input id="user_password" name="user_password" type="password" class="form-control" placeholder="Enter Password">
                                                              <span id="error_user_password" class="text-danger"></span> 
                                                        </div>
                                                        </div>

                                                        <div class="form-group row mb-3">
                                                        <label for="taskname" class="col-form-label col-lg-2">Select Role</label>
                                                        <div class="col-lg-4">
                                                             <select name="tts_role_id" id="tts_role_id" class="form-control">
                                                            <option value="0" >Select Role</option>
                                                            <?php if (isset($tts_roles) && !empty($tts_roles)) {
                                                                foreach ($tts_roles as $tts_role) { ?>
                                                                    <option value="<?=$tts_role->tts_role_id ;?>" <?php if(isset($user) && !empty($user) && $user->tts_role_id == $tts_role->tts_role_id) echo 'selected'; ?>><?=ucfirst($tts_role->tts_role_title);?></option>
                                                                <?php } } ?>

                                                            </select>
                                                            <span id="error_tts_role_id" class="text-danger"></span>
                                                        </div>
                                                        <label for="taskname" class="col-form-label col-lg-2">Add Profile Picture</label>
                                                        <div class="col-lg-4">
                                                            <div class=" input-group">
                                                                <input type="file" class="custom-file-input" name="user_image" id="user_image" placeholder=".jpg, .png" />
                                                                <label class="custom-file-label" for="user_image"> Choose File (Only .jpg, .png )</label><span></span><br>
                                                                <?php if(isset($user) && $user->user_image!=''){ ?>
                                                                    <img height="50" width="50" src="<?=base_url(TTS_PROFILE_IMAGE.'/'.$user->user_image);?>">
                                                                    <!-- <span class="uploadedImageText">(Image Text)</span> -->
                                                                <?php } ?>
                                                                <div id="error_user_image" class="text-danger"></div>
                                                                </div>
                                                        </div>
                                                        </div>

                                                        <div class="form-group row mb-3">
                                                        <label for="taskname" class="col-form-label col-lg-2">Status</label>
                                                        <div class="col-lg-4">
                                                         <div class=" input-group">
                                                        <div class="switch-field">
                                                            <input type="radio" id="active" name="user_status"
                                                            id="user_status" value="1" checked <?php if(isset($user) && $user->user_status == 1) echo "checked";  ?> />
                                                            <label for="active">Active</label>
                                                            <input type="radio" id="inactive" name="user_status" value="0" <?php if(isset($user) && $user->user_status == 0) echo "checked";  ?> />
                                                            <label for="inactive">Inactive</label>
                                                        </div>

                                                        </div>
                                                          <span id="error_user_status" class="text-danger"></span>
                                                        </div>
                                                       
                                                        </div>

<!--                                                         <div class="row justify-content-end">
                                                <div class="col-lg-12 text-center mt-4">
                                                    <ul class="list-inline">
                                                        <li class="list-inline-item">
                                                            <a class="btn btn-primary addUser">Add User</a>                     
                                                        </li>

                                                    </ul>
                                                </div>
                                            </div> -->

                                            <div class="row justify-content-end">
                                                <div class="col-lg-12 text-center">
                                                    <ul class="list-inline">
                                                        <li class="list-inline-item">
                                                            <input class="btn btn-primary createTask" type="submit" name="user_submit"  id="user_submit" value="Save User">
                                                        </li>

                                                    </ul>
                                                </div>
                                            </div>   
                                                    
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->



                
               <?php $this->load->view('tts/common/dashfooter');?>
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->

        <!-- JAVASCRIPT -->
        <?php $this->load->view('tts/common/dashfoot');?>
        <!-- Summernote js -->
        <script src="<?=base_url('assets/tts/js/summernote-bs4.min.js');?>"></script>

        <script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#user_password');

    togglePassword.addEventListener('click', function (e) {
// toggle the type attribute
const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
password.setAttribute('type', type);
// toggle the eye slash icon
this.classList.toggle('fa-eye-slash');
});
</script>

        <script>
            $('.addUser').click(function(event) {
                swal({
                    title : 'User has been added successfully',
                    html : '',
                    type: 'success'
                }).then((result) => {
                    if (result.value) {
                        window.location.href = "user-management.php";
                    }
                })

            }); 

$(".custom-file-input").on("change", function() {
  var fileName = $(this).val().split("\\").pop();
  $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
});



    function validateForm()
    {


        var user_id = $('#user_id').val();
        var user_full_name = $('#user_full_name').val();
        var user_name = $('#user_name').val();
        var user_email = $('#user_email').val();
        var user_mobile = $('#user_mobile').val();
        var user_password = $('#user_password').val();
        var user_designation = $('#user_designation').val();
       // var user_role = $('#user_role').val();
        var user_status = $('#user_status').val();
        var agency_id = $('#agency_id').val();
        var tts_role_id = $('#tts_role_id').val();
        
        var project_id = $('#project_id').val();
      //  var user_image = $('#user_image').val().split('.').pop().toLowerCase();

      var user_image =  $('input[name=user_image]').val();
      var extcat_user_image = user_image.split('.').pop();



// alert(user_role);

if(user_full_name == ''){
    $('#error_user_full_name').html('Please enter user full name');
    $('html,body').animate({scrollTop: $("#user_full_name").offset().top - 190},'slow');
    return false;
}
else{
    $('#error_user_full_name').html('');
}




if(user_email == ''){
    $('#error_user_email').html('Please enter user email');
    $('html,body').animate({scrollTop: $("#user_email").offset().top - 190},'slow');
    return false;
}
else{
    $('#error_user_email').html('');
}

if(!/^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/.test(user_email))
{
    $('#error_user_email').html("Invalid Email ID. Please enter the correct Email ID.");
    $('html,body').animate({scrollTop: $("#user_email").offset().top - 190},'slow');
    return false;
}
else{
    $('#error_user_email').html("");
}


if(user_designation == ''){
    $('#error_user_designation').html('Please enter user designation');
    $('html,body').animate({scrollTop: $("#user_designation").offset().top - 190},'slow');
    return false;
}
else{
    $('#error_user_designation').html('');
}

if(user_mobile == ''){
    $('#error_user_mobile').html('Please enter user mobile');
    $('html,body').animate({scrollTop: $("#user_mobile").offset().top - 190},'slow');
    return false;
}
else{
    $('#error_user_mobile').html('');
} 

if(user_name == ''){
    $('#error_user_name').html('Please enter username');
    $('html,body').animate({scrollTop: $("#user_name").offset().top - 190},'slow');
    return false;
}
else{
    $('#error_user_name').html('');
}

if(user_id =='' && user_password == ''){
    $('#error_user_password').html('Please enter user password');
    $('html,body').animate({scrollTop: $("#user_password").offset().top - 190},'slow');
    return false;
}
else{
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


if(user_status == ''){
    $('#error_user_status').html('Please enter user status');
    $('html,body').animate({scrollTop: $("#user_status").offset().top - 190},'slow');
    return false;
}
else{
    $('#error_user_status').html('');
}



if(tts_role_id == 0){
    $('#error_tts_role_id').html('Please select role');
    $('html,body').animate({scrollTop: $("#tts_role_id").offset().top - 190},'slow');
    return false;
}
else{
    $('#error_tts_role_id').html('');
}

if(project_id == 0){
    $('#error_project_id').html('Please select project');
    $('html,body').animate({scrollTop: $("#project_id").offset().top - 190},'slow');
    return false;
}
else{
    $('#error_project_id').html('');
} 

 if(user_image!=''){

    var image_size=parseFloat($("#user_image")[0].files[0].size / 1024).toFixed(2);

    if(image_size>500){
      $('#error_user_image').html('Please attach image below 500 kb');
      return false;
    }

    else{
      $('#error_user_image').html('');
    }

    if($.inArray(extcat_user_image,['png','jpg','jpeg','PNG','JPG','JPEG']) == -1){
      $('#error_user_image').html('Please attach image in png , jpg or jpeg format only');      
      return false; 
    }

    else{
      $('#error_user_image').html('');
    }

  }

 }


$(".custom-file-input").on("change", function() {
  var fileName = $(this).val().split("\\").pop();
  $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
});

$('#user_email').keyup(function(){
    var user_id = '';
    var user_email = $('#user_email').val();
    var user_id = $('#user_id').val();
    if (user_email != '') {
        $.ajax({
            type:'post',
            url:'<?=base_url('master/check_unique');?>',
            data:{user_email:user_email,user_id:user_id},
            success: function(data){
                if (data == 1) {
                    $('#error_user_email').html("Email alredy exist");
                    $(':input[type="submit"]').prop('disabled', true);
                }
                else{
                    $('#error_user_email').html("");
                    $(':input[type="submit"]').prop('disabled', false);
                }
            }
        })

    }

});

$('#user_mobile').keyup(function(){
    var user_id = '';
    var user_mobile = $('#user_mobile').val();
    var user_id = $('#user_id').val();
    if (user_mobile != '') {
        $.ajax({
            type:'post',
            url:'<?=base_url('master/check_unique');?>',
            data:{user_mobile:user_mobile,user_id:user_id},
            success: function(data){
                if (data == 1) {
                    $('#error_user_mobile').html("Mobile already exist");
                    $(':input[type="submit"]').prop('disabled', true);
                }
                else{
                    $('#error_user_mobile').html("");
                    $(':input[type="submit"]').prop('disabled', false);
                }
            }
        })

    }

});

$('#user_name').keyup(function(){
    var user_id = '';
    var user_name = $('#user_name').val();
    var user_id = $('#user_id').val();
    if (user_name != '') {
        $.ajax({
            type:'post',
            url:'<?=base_url('master/check_unique');?>',
            data:{user_name:user_name,user_id:user_id},
            success: function(data){
                if (data == 1) {
                    $('#error_user_name').html("Username already exist");
                    $(':input[type="submit"]').prop('disabled', true);
                }
                else{
                    $('#error_user_name').html("");
                    $(':input[type="submit"]').prop('disabled', false);
                }
            }
        })

    }

});



        </script>

    </body>
    </html>
