<!DOCTYPE html>
<html>
<head>
 <title>Login</title>
 <?php $this->load->view('common/head');?>

 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">

 <style type="text/css">
   
   input [type=submit], .btn.btn-primary{

  background: #3452e1;
}
 </style>

</head>
<body id="imgagefadding">
 <div class="Logo-img">

 </div>
 <section class="login_container">
   <div class="container">
    <div class="col-xl-5 col-lg-5 mx-auto login-container">
     <div class="row">

      

      <div class="col-lg-12 col-md-12 no-padding">
       <div class="login-box">
        <h5>Central Vista Project Monitoring System</h5>
        <img src="<?=base_url('assets/public/images/cpwd_1.png');?>" class="images logologin">

        <form>

        <div class="alert alert-warning alert-dismissible fade hide" id="error_msg" role="alert"></div>

        <div class="login-row row no-margin">
           
         <label for=""> User Name</label>
         <input type="email" id="username" name="username" class="form-control form-control-sm">
         <span class="error" id="ErrUsername"></span>
       </div>

       <div class="login-row row no-margin">
         <label for=""> Password</label>
         <input type="password" id="password" name="password" class="form-control form-control-sm">
         <!-- <i class="fa fa-key prefix"></i> -->
         <a href="javascript:void(0)" class="show_password" id="confirmPasswordEye"><i class="fa fa-eye prefix"></i></a>
         <span class="error" id="ErrPassword"></span>
       </div>

       <div class="login-row row forrr no-margin">
         <p class="forgot_password"> <input type="checkbox" class="remember" id="checkbox1" name="remember" value="remember"> Remember Me</p>
         <p><a href="javascript:void(0)" class="vgh" href="">Forgot Password?</a></p>
       </div>

       <div class="login-row btnroo row no-margin">

        <input type="submit" name="submit" id="user_login"  class="btn btn-primary btn-sm" value="Sign In">

       </div>
       </form>

     </div>
   </div>

   
 </div>
</div>
</div>
</section>
 <?php $this->load->view('common/foot');?>
<?php if(isset($_COOKIE['username']) and isset($_COOKIE['password'])){
    $username=$_COOKIE['username'];
    $password = $_COOKIE['password'];
    echo '<script>
    document.getElementById("username").value="'.$username.'";
    document.getElementById("password").value="'.$password.'";

    </script>';
} ?>
<script type="text/javascript">


 //User login Script

$('#user_login').click(function(e) {
    e.preventDefault();
    var username = $('#username').val();
    var password = $('#password').val();
  
    var rem = [];
    $(".remember:checked").each(function() {
        rem.push($(this).val());
    });
   // var rem = chkArray.join(',') ;
    //alert(rem);
if(username == ''){
    $('#username').show();
    $('#ErrUsername').html('Please enter username');
    return false;
}

else{
    $('#ErrUsername').html('');
}
if(password == ''){
    $('#password').show();
    $('#ErrPassword').html('Please enter password');
    return false;
}
else{
    $('#ErrPassword').html('');
}

$.ajax({
    type: "POST",
            //async: true,
            url:'<?= base_url('tts/login/user_login');?>', 
            data: {username:username,password:password,remember:rem},
            success:function(response){
                var res = JSON.parse(response);
                if(res.status==1){
                 window.location.href = '<?=base_url('tts/dashboard') ?>';
                    }
                
                    else if(res.status==2){
                    $('.alert-warning').removeClass('hide');
                    $('.alert-warning').addClass('show');
                    $('#error_msg').show();
                       $('#error_msg').html('You are account has been suspended. Please contact to admin');
                    }
                    else if(res.status==0){
                    $('.alert-warning').removeClass('hide');
                    $('.alert-warning').addClass('show');
                    $('#error_msg').show(); 
                    $('#error_msg').text("You are entering Wrong Username or Password"); 
                    }  
                    else if(res.success == false){
                        $('#ErrUsername').text(res.message.username);
                        $('#ErrPassword').text(res.message.password);
                         //console.log(res.message);
                     }
            }   
        });

});


$('#imgagefadding').vegas({
  overlay: false,
  transition: 'blur', 
  transitionDuration: 4000,
  delay: 5000,
  color: 'black',
  animation: 'random',
  animationDuration: 20000,
  slides: [
  { src: '<?=base_url('assets/public/images/1.jpeg');?>' },
  { src: '<?=base_url('assets/public/images/2.jpeg');?>' },
  { src: '<?=base_url('assets/public/images/3.jpeg');?>' }

  ]
});
</script>

<script>
 function showPassword(btnClickID, inputID){
  $('#'+ btnClickID).click(function(event) {   
   $(this).find('i').toggleClass('fa-eye fa-eye-slash');            
   var password = $('#'+ inputID);
   var passwordAttr =  password.attr('type');
   if(passwordAttr == 'password'){
    password.attr('type','text');                     
  }
  else {
    password.attr('type','password');                      
  }
});
}    
showPassword('confirmPasswordEye','password');
</script>
</body>
</html>