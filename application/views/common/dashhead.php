 <link rel="icon" href="<?=base_url('assets/images/favicon.png')?>" type="image/x-icon" />  
 <link rel="stylesheet" type="text/css" href="<?= base_url('new_assets/css/dark-theme.css'); ?>" />
<!-- Bootstrap Css -->
<link href="<?=base_url('assets/public/css/bootstrap.min.css');?>" id="bootstrap-style" rel="stylesheet" type="text/css" />
<!-- <link href="<//?=base_url('new_assets/css/bootstrap.min.css');?>"  rel="stylesheet" type="text/css" /> -->
  <link rel="stylesheet" type="text/css" href="<?= base_url('new_assets/css/new_dashboard_style.css'); ?>" />
  <link rel="stylesheet" href="<?=base_url('assets/loaders/loader.css')?>">
<link href="<?=base_url('assets/public/css/bootstrap-datepicker.min.css');?>" rel="stylesheet"> 
<!-- Icons Css --> 
   <link href="<?= base_url('new_assets/css/font-awesome.min.css'); ?>" rel="stylesheet" />
 <link href="<?=base_url('assets/public/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
<link href="<?=base_url('new_assets/css/all.css');?>" rel="stylesheet"/> 
  <link href="<?= base_url('new_assets/css/bootstrap-icons.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/materialdesignicons.min.css'); ?>" rel="stylesheet" />
<!-- sweetalert -->
<link href="<?=base_url('assets/public/css/sweetalert2.min.css');?>" rel="stylesheet" type="text/css" /> 
<!-- dropify -->
<link href="<?=base_url('assets/public/css/dropify.min.css');?>" rel="stylesheet" type="text/css" /> 
<!-- timedropper -->
<link rel="stylesheet" href="<?=base_url('assets/public/css/timedropper.css');?>"> 
<link href="<?=base_url('assets/public/css/bootstrap-datepicker.min.css');?>" rel="stylesheet" type="text/css"> 
<!-- custom Css-->
<link href="<?=base_url('assets/public/css/custom.css');?>" id="app-style" rel="stylesheet" type="text/css" />  
<!-- responsive Css-->
<link href="<?=base_url('assets/public/css/responsive.css');?>" rel="stylesheet" type="text/css" /> 
<link href="<?=base_url('assets/public/css/custom-dashboard.css');?>" rel="stylesheet" type="text/css" />  
<!-- App Css-->
<link href="<?=base_url('assets/public/css/app.min.css');?>" id="app-style" rel="stylesheet" type="text/css" /> 
<link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
<!-- Select 2 -->
  <link href="<?= base_url('new_assets/css/select2.min.css'); ?>" rel="stylesheet" />
  <!-- Mobile Application css responsive -->
<link href="<?= base_url('new_assets/css/mobileApplication.css'); ?>" rel="stylesheet" />


<?php if(isset($_SESSION) && isset($_SESSION['LoginBy']) && $_SESSION['LoginBy']=='WebView '){?>
<link href="<?= base_url('new_assets/css/webApp.css'); ?>" rel="stylesheet" />

<?php } ?>

<?php if(isset($_SESSION) && isset($_SESSION['LoginBy']) && $_SESSION['LoginBy']=='MobileApp '){?>
<link href="<?= base_url('new_assets/css/mobileApp.css'); ?>" rel="stylesheet" />

<?php } ?>

