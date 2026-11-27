<!doctype html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <title>IEC</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta content="" name="description" />
      <meta content="pwc" name="author" />
      <link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
      <link rel="stylesheet" href="<?=base_url('assets/public/css/theme1.css');?>"/>
      <link rel="stylesheet" href="<?=base_url('assets/public/css/owl.carousel.min.css');?>"/>
      <link href="<?=base_url('assets/public/css/fund_module.css');?>" rel="stylesheet" type="text/css" />
      <link rel="stylesheet" href="<?=base_url('assets/public/css/owl.theme.default.min.css');?>"/>
      <link rel="stylesheet" href="<?=base_url('assets/public/css/jquery.fancybox.min.css');?>"/>
      <link rel="stylesheet" type="text/css" href="https://jeremyfagis.github.io/dropify/dist/css/dropify.min.css">
      <?php $this->load->view('common/dashhead');?>
      <?php $this->load->view('common/dashheader');?>
      <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.min.css">
      <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick-theme.min.css">
      <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.min.css">
      <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick-theme.min.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
      <link href="http://demopmis.in/g20/assets/public/css/select2.min.css" rel="stylesheet" />
      <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
      <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/public/css/dfms.css">
      <link rel="stylesheet" type="text/css" href="http://demopmis.in/g20/assets/public/css/select2.min.css">
      <script src="http://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
      <style type="text/css">
         body[data-layout=horizontal] .page-content {
         margin-top: 78px;}
         .page-title-box {
         padding-bottom: 6px;
         }
         .topnav .navbar-nav .nav-link {
         padding-left: 9px;
         padding-right: 15px !important;
         }
         .box label{
         font-size: 17px;
         color: #000;
         margin-bottom: 1px;
         background: #f8f8fb;
         z-index: 9;
         position: relative;
         height: 15px;
         }
         .url_bx{
         background: #ffa000;
         padding: 20px 10px;
         color: #fff;
         text-align: center;
         text-transform: uppercase;
         }
         .border_bx{
         /*border: 1px solid #c0c3c3;*/
         position: relative;
         height: auto;
         border-radius: 6px;
         padding: 0px 0px 0px 10px;
         }
         .border_bx .dropify-wrapper .dropify-message span.file-icon:before {
         color: #556ee6;
         }
         .border_bx .dropify-wrapper {
             /* background-color: #fff0!important; */
    height:38px !important;
    margin-top: 12px;
    /*width: 258px;*/
    border: 0px;
    padding: 0px;
    /*border-radius: 10px;*/
         }  
         .border_bx .dropify-wrapper .dropify-message p {
             font-size:10px;
    /* display: none; */
    color: #93979c;
    margin-top:-16px;
    padding: 10px;
         }
         .border_bx .dropify-wrapper:hover {
         background-size:0px;
         background-image:none;
         }
         .box_img{
         border: 1px solid #a9a6a6;
         height: 32px;
         width: 32px;
         position: relative;
         bottom: -6px;
         }
         .add_link{
         /*font-size: 12px;*/
         padding: 0px;
         margin: 0;
         color: #000;
         }
         .add_link p{
         font-size: 12px;
         padding: 0px;
         margin: 0;
         color: #000;
         /*font-style: italic;*/
         font-weight: 500;
         }
         .submit {
       background: #556ee6;
    border: 0px;
    color: #000d7d;
    padding: 8px 14px;
    border-radius: 5px;
    margin-top: 5px;
    /*position: absolute;
    right: 15px;
    top: 70px;*/
    font-weight: 800;
 }
         .search{
         background: #ff9b00;
         border: 0px;
         color: #fff;
         padding: 5px 10px;
         border-radius: 5px;
         float: right;
         }
         .left_side_bx .add_iec{
        background: white;
        padding: 5px 10px;
        border-radius: 10px;
        font-size: 11px;
        color: black !important;
        border: 1px solid #556ee6;
        font-weight: 600;
         }
         .left_side_bx{
         /*background: #556ee6;*/
         padding: 20px;
         text-align: center
         }
         .knowledge_guides{
         width: 100%;
         border: 0px;
         padding: 8px 5px;
         color: #000d7d;
         border: 1px solid #ccc;
         font-size: 14px;
         }
         .knowledge1{
         width: 100%;
         border: 0px;
         padding: 8px 5px;
         color: #000d7d;
         /* border: 1px solid #ccc; */
         font-size: 14px;
         background: #556ee6;
         }
         .knowledge_width{
         width: 100%;
         border: 0px;
         }
         .list_edits_icons{
         float: right;
        padding-right: 8px!important;
         }
         .color_white {
            color:white;
            font-weight: 600;
        }
         .knowledge_txt{text-align: left;
         position: absolute;
         left: 10px;}
         .edits_icons{float: right;padding-right: 8px;}
         
         .ul_list{
         list-style-type: none;
         padding: 0px;
         font-size: 14px;
         margin-bottom: 0px;
         }
         .ul_list li{
         padding: 7px 0px 7px 15px;
         position: relative;
         }
         .bg_bottom{
         background:#999999;
         height:auto;
         position: relative;
         border-bottom: 0px;
         }
         .knowledge_txt{color: black !important;}
         .triangle-down{width: 0; height: 0; border-left: 19px solid transparent; border-right: 19px solid transparent; border-top: 20px solid #cbcaca;    position: absolute;
         left: 41%;
         top: 100%;
         }
         .img_type {
             width: 46px;
    height: 44px;
    background: white;
    padding: 5px;
    border-radius: 7px;
    position: relative;
    /* border: 1px solid #a59696; */
    /* box-shadow: 1px 1px 1px 1px #c9c5c5; */
    margin-left: 8px;
         }
         .icon_uplode {
         font-size: 8px !important;
         position: absolute!important;
         color: white;
         border-radius: 50%!important;
         width: 10px!important;
         height: 10px!important;
         line-height: 10px!important;
         text-align: center!important;
         top: -2px;
         left: 28px;
         z-index: 2;
         background: red;
         padding: 0px;
         cursor: pointer;
         }
         .pd_left{padding-left: 0px;}
         #scroll_new{
         overflow-y: auto;
         width: 136px;
         height: 30px;
         overflow-x: hidden;
         }
         #Knowledge_section::-webkit-scrollbar {width: 4px;}
         #Knowledge_section::-webkit-scrollbar-track {background-color: #c4c5cb;}
         #Knowledge_section::-webkit-scrollbar-thumb {background:#000d7d!important ;}
         #card_activity h4.card-title {color: black !important;font-size: 15px !important;font-weight: 800!important;}
         #card_activity p{    color: black !important;
    margin-bottom: 3px;}
         #card_activity .card-body {
         font-size: 10px !important;
         background-color: white;
         border-radius: 4px;
         padding:10px;
         }
         #card_activity section{
         /*background: #556ee6;*/
         /*height: 34px;*/
         }
         #card_activity{
         border: 1px solid #556ee6;
         }

         section.edit_pop_up {
        height: auto;
    background: white;
    border: 2px solid #000d7d;
    border-radius: 6px;
    position: absolute;
    width: 357px;
         left: 20px;
         top: 0px;
         box-shadow: 1px 1px 8px 1px;
         z-index: 999;
         }
         button.btn.btn-lg.btn-primary.active {
         box-shadow: 0 0 0 0.15rem rgb(0 13 125) !important;
         background: #000d7d !important;
         color: white !important;
         border: none !important;
         }
         .edit_pop_up .fa-times{
         position: relative !important;
         /* top: 0px; */
         right: 0px;
         background: transparent;
         color: #f46a6a;
         border: 1px solid #f46a6a;
         border-radius: 50%;
         line-height: 19px;
         font-size: 16px;
         width: 29px;
         height: 29px;
         }
         .Add_New_IEC_Category .fa-times{
         position: relative !important;
         /* top: 0px; */
         right: 0px;
         background: transparent;
         color: #f46a6a;
         border: 1px solid #f46a6a;
         border-radius: 50%;
         line-height: 20px;
         font-size: 16px;
         width: 29px;
         height: 29px;
         cursor: pointer;
         }
         .Add_New_IEC_Category i.fa.fa-check {
         position: relative !important;
         /* top: 0px; */
         right: 0px;
         background: transparent;
         color: #01b477;
         border: 1px solid #01b477;
         border-radius: 50%;
         line-height: 29px;
         font-size: 16px;
         width: 29px;
         height: 29px;
         }
         .edit_pop_up i.fa.fa-check {
         position: relative !important;
         /* top: 0px; */
         right: 0px;
         background: transparent;
         color: #01b477;
         border: 1px solid #01b477;
         border-radius: 50%;
         line-height: 29px;
         font-size: 16px;
         width: 29px;
         height: 29px;
         }
         .tool_tip_hov {
         position: relative;
         }
         .Delete_txt_tool {
         position: absolute;
         right: 25px;
         top: -28px !important;
         left: 46px;
         }
         .tooltiptext {
         visibility: hidden;
         width: 98px;
         background-color: #556ee5;
         color: white;
         text-align: center;
         top: 24px;
         border-radius: 2px;
         padding: 3px 0px;
         position: absolute;
         z-index: 1;
         font-size: 12px;
         left: -30px;
         margin-left: auto;
         margin-right: auto;
         }
         .tool_tip_hov:hover .tooltiptext {
         visibility: visible;
         }
         body{background: white;}
         .select2-container--default .select2-selection--multiple .select2-selection__choice__remove{border: 1px solid transparent !important;position: relative!important;}
         .box label{background: transparent !important;
         color: black !important;
         font-size: 12px !important;}
         .iec_input{
         /*background: white;*/
         border: none;
         /*border: 1px solid #d6d0d0;*/
         height: 29px;
         }
         .box{display: flex;}
         /*.form-control:focus{
         background: white;
         border: none;
         box-shadow: 1px 1px 6px 0px grey;
         }*/
         .add_link{
         color:black;
         /*font-size: 10px;
         font-style: italic*/;
         /*margin-left:111px;
         margin-top: -17px;*/
         margin-bottom: 1px;
         }
         #Knowledge_section{
         height: 415px;
         overflow-y: auto;
         overflow-x: hidden;
         }
         .select2-container--default.select2-container--focus .select2-selection--multiple{
         margin-bottom: 0px!important;
         border: 1px solid transparent !important;
         border-radius: 5px!important;
         }
         .select2-container--default .select2-selection--multiple .select2-selection__rendered li{
         height: 26px !important;
         margin-top: 2px;
         }
         .select2-container{
         height: 38px !important;
         }
         .tooltiptext {
         background-color: #f0f0f0 !important;
         color: black !important;
         box-shadow: 1px 2px 6px 2px #0000001f !important;
             border-radius: 5px;
         }
         .inactive_button{
         background: #ff9b00;
         border: 0px;
         color: #fff;
         padding: 5px 10px;
         border-radius: 5px;
         }
         .expand{margin-bottom: 6px;font-size: 10px;cursor: pointer;position: relative;}
         section.inactive_section h3 {
         background: #cbcaca;
         border: 0px;
         color: #fff;
         padding: 5px 10px;
         font-size: 13px;
         text-align: center;
         margin-top: -1px;
         z-index: 99;
         position: relative;
         }
         .pro{
         background:#999999;
         margin-top: -8px;
         /*padding: 10px;*/
         padding-top:0px; 
         }
         .inactive_type {
         height: auto;
         background: white;
         border: 2px solid #556ee6;
         border-radius: 6px;
         position: absolute;
         width: 357px;
         left: 195px;
         box-shadow: 1px 1px 8px 1px;
         z-index: 9;
         top: 50%;
         }
         .inactive_type input {
         background: #e4dbdb;
         border: none;
         border-radius: 3px;
         }
         .inactive_type .fa-times {
         position: relative !important;
         /* top: 0px; */
         right: 0px;
         background: transparent;
         color: #f46a6a;
         border: 1px solid #f46a6a;
         border-radius: 50%;
         line-height: 19px;
         font-size: 16px;
         width: 29px;
         height: 29px;
         }
         .inactive_type i.fa.fa-check {
         position: relative !important;
         /* top: 0px; */
         right: 0px;
         background: transparent;
         color: #01b477;
         border: 1px solid #01b477;
         border-radius: 50%;
         line-height: 29px;
         font-size: 16px;
         width: 29px;
         height: 29px;
         }
         #Collapse{cursor: pointer; margin-bottom: 0px; text-align: center; font-size: 10px; position: relative; background: #999999; z-index: 99;}
         .Add_New_IEC_Category{
         height: auto;
         background: white;
         border:2px solid #000d7d;
         border-radius: 6px;
         position: absolute;
         width: 320px;
         left: 20px;
         top: 55px;
         box-shadow: 1px 1px 8px 1px;
         z-index: 999;
         }
         .Add_New_IEC_Category input {
         background: white;
         border: none;
         border-radius: 3px;
         /*box-shadow: 1px 1px 6px 0px grey;*/
         border: 1px solid #d6d0d0;
         }
         .expand:after{
         content: '';
         border-left: 19px solid transparent;
         border-right: 19px solid transparent;
         border-top:20px solid #999999;
         position: absolute;
         top: 13px;
         left: 41%;
         }
         .icon_rote{transform: rotate(178deg); color:white;}
         .link_icon{color:white;}
         .Add_New_IEC_Category h3{
         color: black !important;
         font-size: 13px !important;
         text-align: center;
         }
         .edit_pop_up h3{
         color: black !important;
         font-size: 13px !important;
         text-align: center;
         }
         .Add_New_IEC_Category, .edit_pop_up, .inactive_type{padding: 10px;}
         section.edit_pop_up input{
         background: white;
         border: none;
         border-radius: 3px;
         border: 1px solid #d6d0d0;
         }
         section .inactive_type input{
         background: white;
         border: none;
         border-radius: 3px;
         /*box-shadow: 1px 1px 6px 0px grey;*/
         border: 1px solid #d6d0d0;
         }
         section .inactive_type h4{
         color: black !important;
         font-size: 13px !important;
         text-align: left;
         }
        /* section.inactive_section {
         border: 1px solid #556ee6;
         }*/
         .select2-container--default .select2-selection--multiple{
         max-height: 28px;
         }
         .select2-container--default.select2-container--focus .select2-selection--multiple {
         margin-bottom: 0px!important;
         border: 1px solid #d5cfcf !important;
         }
         .color_green {
         color: #000d7d;
         }
         .flash-message {
         color: #db3838;
         }
         body::-webkit-scrollbar {width: 1px;}
         body::-webkit-scrollbar-track {background-color: #c4c5cb;}
         body::-webkit-scrollbar-thumb {background:#000d7d!important ;}
         .navbar-brand-box h5{color: black !important;}
         /*.hky{padding: 7px;}*/
         .hide_msg
         {
         display: none;
         }
         .selected a{
         color:red
         }
         .knowledge_guides {
         color: black !important;
         background: #546fe4;
    border: none;
         text-align: left;
         left: 0px;
         }
         .category
         {
         color: black !important;
         }
         .left_p{margin-right: -10px;padding: 0px;}
         .right_p{padding: 0px;margin-left: -10px;}
         body{margin-bottom: 49px !important}
         body[data-layout=horizontal] .page-content{padding-bottom: 0px !important;}
         /*.paddine_set{padding: 0px 0px 0px 4px;}*/
         .left_section{padding: 0px;}
         .ul_list li a {
    padding: 8px 0px;
    color: #9ea5e5;
}
        .left_side_bx, .listing_txt {
            background:#000d7d;
            border-right: 1px solid #7288c0;
        }
        .knowledge_guides a{color: white !important;}
        .knowledge_guides i {
    color: #8be98b !important;
}
        #error_document_project{color: red !important;
    font-size: 10px;
    margin-top: -3px;}
    .file_doc {
    background: white;
    width: 55px;
    height: 40px;
    margin-top: 12px;
    margin-left: 10px;
    position: relative;
    /*border: 1px solid white;*/
    /*border-radius: 14%;*/
    /*border: 1px solid #a59696;
    box-shadow: 0px 0px 3px 1px #c9c5c5;*/
}
.file_doc i{position: absolute;
    background: transparent;
    color: red;
    font-size: 11px;
    right: -2px;
    margin-top: -6px;
}
.pd_mr{padding:0px!important;}  
.select2-container--default.select2-container--focus .select2-selection--multiple{    
    border: 1px solid #556ee6 !important;
    border-radius: 10px !important;
}
.select2-container--default .select2-selection--multiple {
    border: 1px solid #556ee6 !important;
    /*background: #c0dcff!important;*/
    border-radius: 10px !important;
}

.uploads_section{
    text-align: left;
    color: #556ee6 !important;
    font-weight: 600;
    font-size: 11px;
}
.btn-primary:not(:disabled):not(.disabled).active, .btn-primary:not(:disabled):not(.disabled):active, .show>.btn-primary.dropdown-toggle {
    color: #fff !important;
    background-color: #2948df!important;
    border-color: #2040db!important;
}
.switch-field label{width: 100%;}
.button_type{box-shadow: none!important;
    border: none!important;
    font-size: 12px;
    margin-bottom: 0px;
    background: #e4e4e4!important;
    color: black!important;
}
.active_new{background: #000d7d !important;
    color: white !important;}
    span.select2-dropdown.select2-dropdown--below{
        width: 279px !important;
}
.dropify-wrapper .dropify-clear {
    display: none;
    position: absolute;
    opacity: 0;
    z-index: 7;
    top: 5px!important;
    background: 0 0;
    border: 2px solid #FFF;
    text-transform: uppercase;
    font-size: 8px !important;
    padding: 1px 16px !important;
    font-weight: 700;
    color: #FFF;
    -webkit-transition: all .15s linear;
    transition: all .15s linear;
    right: 93px!important;
}


.categoriesSelect {
    width: 100%;
    border: 1px solid #556ee6;
    border-radius: 10px;
    height: 29px;
}
.selectProj .select2-container--default .select2-selection--multiple {
    max-height: 20px;
    line-height: 14px;
}



#Knowledge_section .card {
    height: 100px;
}

#Knowledge_section .card .row {
    margin: 0px;
        justify-content: space-between;
}

#card_activity .card-body {
    background: none !important;
    height: 100px;
}

.dtr {
    padding: 6px;
}
.hirachy {
    height: 100px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.col-md-2.contentWithIcon {
    flex: 0 0 12.66667%;
    max-width: 12.66667%;
}


        
      </style>
   </head>
   <body onload="activeMenu(1);">
      <div class="main-content">
         <div class="page-content">
            <div class="container-full">
               <div class="row paddine_set">
                  <div class="col-md-2 left_section">
                     <div class="left_side_bx">
                        <button class="add_iec hty">Add New IEC Category <i class="fa fa-plus-circle " aria-hidden="true" style="color: green;border-radius: 50%;"></i></button>
                        <section class="Add_New_IEC_Category" style="display: none;">
                           <form id="category_form" class="outer-repeater float-none" action="<?= base_url('DMS/insertAndUpdateIecCategory'); ?>" method="POST" onsubmit="return validateForm()">
                              <input type="hidden" class="txt_csrfname" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">  
                              <h3>Add New IEC Category</h3>
                              <p class="flash-message">
                              </p>
                              <div class="row">
                                 <div class="col-md-12">
                                    <div class="row">
                                       <div class="col-md-5">
                                          <label style="text-align: left;width: 200px;">IEC Category Name</label>
                                       </div>
                                       <div class="col-md-7">
                                          <input type="text" name="category_name" class="form-control" aria-autocomplete="" id="category_name">
                                          <span id="error_category_name" class="text-danger"></span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-md-12 mt-2">
                                    <div class="row">
                                       <div class="col-md-5" style="text-align: left;">
                                          <label>Status</label>
                                       </div>
                                       <div class="col-md-7"  style="text-align: left;">
                                          <div class=" input-group">
                                             <!-- <div class="switch-field">
                                                <input type="radio" id="category_status" name="category_status" value="1"   />
                                                <label for="active">Active</label>
                                                <input type="radio" id="category_status" name="category_status" value="0"  />
                                                <label for="inactive">Inactive</label>
                                                </div> -->
                                          </div>
                                          <div class="btn-group btn-toggle">
                                           <div class="switch-field">
                                                <input type="radio" id="category_status" name="category_status" value="1" checked>
                                                <label for="category_status" class="button_type active_new" id="active">Active</label>
                                                <input type="radio" id="category_status_1" name="category_status" value="0">
                                                <label for="category_status_1"class="button_type" id="inactive">Inactive</label>
                                            </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="row " style="text-align: center;">
                                    <div class="col-md-4"></div>
                                    <div class="col-md-2 mt-2 left_p" >
                                       <div class="tool_tip_hov" style="padding:2px;">
                                          <i class="fa fa-check" aria-hidden="true"   id="insert_category" >
                                             <div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
                                                <div class="tooltips_hover">
                                                   <div class="tooltiptext" style="width:118px;padding:0px; background-color: #ffa000; top: 18px; left: 0!important;z-index: 99;">Add new category
                                                   </div>
                                                </div>
                                             </div>
                                          </i>
                                       </div>
                                    </div>
                                    <div class="col-md-2 mt-2 right_p">
                                       <div class="tool_tip_hov" style="padding:2px;">
                                          <i class="fa fa-times close_popup" aria-hidden="true">
                                             <div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
                                                <div class="tooltips_hover">
                                                   <div class="tooltiptext" style="width:118px;padding:3px; background-color: #ffa000; top: 18px; left: 0!important;z-index: 99;">Close without saving
                                                   </div>
                                                </div>
                                             </div>
                                          </i>
                                       </div>
                                    </div>
                                    <div class="col-md-4"></div>
                                 </div>
                           </form>
                        </section>
                     </div>
                     <!-- <button class="knowledge_guides"> <span class="knowledge_txt"> Knowledge Guides </span> 
                        <span class="edits_icons tool_tip_hov"><a href="#"><i class="fa fa-edit color_green">
                            <div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
                                                    <div class="tooltips_hover">
                                                        <div class="tooltiptext" style="width:97px;padding:7px; background-color: #ffa000; top: 18px; left: 0!important;">Modify category
                                                        </div>
                                                    </div>
                                                </div>
                        </i> </a></span>
                        </button> -->
                     <div class="listing_txt" id="category_list">
                        <ul class="ul_list" id="ul_list" style="position:relative;">
                        <li <?php $cat="All"; if($cat==$category_id) { ?> class="knowledge_guides" <?php } ?>><a href="<?=base_url('DMS/iec/'.$cat);?>">All</a><span class="edits_icons" ></span></li>
                           <?php
                              if (isset($categories) && !empty($categories)) {
                                  $i = 1;
                                  foreach ($categories as $category) { 
                                      //print_r($categories); 
                              ?>
                           <li <?php if($category->category_id==$category_id) { ?> class="knowledge_guides" <?php } ?>><a href="<?=base_url('DMS/iec/'.$category->category_id);?>"><?=$category->category_name?></a><span class="edits_icons" onClick="showPopup1(<?php echo $category->category_id; ?>)"><a href="#"><i class="fa fa-edit color_white"></i> </a></span>

                                <section class="edit_pop_up" id="active_type<?php echo $category->category_id; ?>" style="display: none;">
                                  <form id="edit_category_form<?php echo $category->category_id; ?>" class="outer-repeater float-none" action="<?= base_url('DMS/insertAndUpdateIecCategory/'.$category->category_id); ?>" method="POST" onsubmit="return validateForm()">
                                     <input type="hidden" class="txt_csrfname" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>"> 
                                     <h3>Edit IEC category<?php //echo $category->category_id; ?></h3>
                                     <p class="edit-flash-message">
                                     </p>
                                     <div class="col-md-12">
                                        <div class="row">
                                           <div class="col-md-5 pd_left">
                                              <label style="text-align: left;width: 200px;">IEC Category Name</label>
                                           </div>
                                           <div class="col-md-7 pd_left">
                                              <input type="hidden" name="category_edit_id" value="<?php echo $category->category_id; ?>" placeholder="Title" class="form-control" id="edit_category_id<?php echo $category->category_id; ?>">
                                              <input type="text" name="category_name" value="<?php echo $category->category_name; ?>" placeholder="Title" class="form-control" id="edit_category_name<?php echo $category->category_id; ?>">
                                              <span id="error_edit_category_name<?php echo $category->category_id; ?>" class="text-danger"></span>
                                           </div>
                                        </div>
                                     </div>
                                     <div class="row">
                                        <div class="col-md-12">
                                           <div class="row mt-2">
                                              <div class="col-md-5" style="text-align: left;">
                                                 <label style="color: Black;">Status</label>
                                              </div>
                                              <div class="col-md-7" style="    margin-left: -7px;">
                                                 <div class="btn-group btn-toggle">
                                                     <div class="switch-field">
                                                          <input type="radio" id="edit_category_status<?php echo $category->category_id; ?>" name="category_status" value="1">
                                                          <label for="edit_category_status<?php echo $category->category_id; ?>" class="button_type active_new" id="active1<?php echo $category->category_id; ?>" onClick="showActiveRadio(<?php echo $category->category_id; ?>)">Active</label>
                                                          <input type="radio" id="edit_category_status_<?php echo $category->category_id; ?>"  name="category_status" value="0">
                                                          <label for="edit_category_status_<?php echo $category->category_id; ?>" class="button_type" id="inactive1<?php echo $category->category_id; ?>" onClick="showInactiveRadio(<?php echo $category->category_id; ?>)">Inactive</label>
                                                     </div>
                                                 </div>
                                                 <!-- <input type="radio" name= "category_status" id="edit_category_status<?php echo $category->category_id; ?>"   value="1" <?php if($category->category_status==1) { ?> checked="checked" <?php } ?>>Active
                                                 <input type="radio"  name= "category_status" id="edit_category_status<?php echo $category->category_id; ?>"   value="0">Inactive -->
                                              </div>
                                           </div>
                                        </div>
                                     </div>
                                     <div class="row " style="text-align: center;">
                                       <div class="col-md-4"></div>
                                       <div class="col-md-2 mt-2 left_p">
                                          <div class="tool_tip_hov" style="padding:2px;">
                                              <i class="fa fa-check" aria-hidden="true" id="edit_category" onClick="edit_category(<?php echo $category->category_id; ?>)">
                                                <div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
                                                   <div class="tooltips_hover">
                                                      <div class="tooltiptext" style="width:118px;padding:0px; background-color: #ffa000; top: 18px; left: 0!important;z-index: 99;">Edit Category
                                                      </div>
                                                   </div>
                                                </div>
                                             </i>
                                          </div>
                                       </div>
                                       <div class="col-md-2 mt-2 right_p">
                                          <div class="tool_tip_hov" style="padding:2px;">
                                              <i class="fa fa-times edit_close_icon" aria-hidden="true">
                                                <div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
                                                   <div class="tooltips_hover">
                                                      <div class="tooltiptext" style="width:118px;padding:3px; background-color: #ffa000; top: 18px; left: 0!important;z-index: 99;">Close without saving
                                                      </div>
                                                   </div>
                                                </div>
                                             </i>              
                                          </div>
                                       </div>
                                       <div class="col-md-4"></div>
                                    </div>
                                  </form>
                               </section>
                           </li>
                          
                           <?php
                              $i++;
                                  } 
                              } 
                              ?>
                        </ul>
                     </div>
                     <div class="bg_bottom">
                        <div class="row">
                           <div class="col-md-12 text-center mt-2">
                              <p class="expand">Expand to see Inactive Categories</p>
                           </div>
                        </div>
                         <section class="inactive_section" style="display: none;" >
                        <section class="pro" id="category_inactive_list" >
                           <ul class="ul_list" >
                              <?php
                                 if (isset($inactive_categories) && !empty($inactive_categories)) {
                                    $i = 1;
                                     foreach ($inactive_categories as $inactive_category) { 
                                         //print_r($categories); 
                                 ?><input type="hidden" value="<?php echo $inactive_category->category_id; ?>" id="cat_id">
                              <li style="color: white;"><?=$inactive_category->category_name?>     
                                 <span class="list_edits_icons"  onClick="showPopup(<?php echo $inactive_category->category_id; ?>)">
                                 <a href="#"><i class="fa fa-edit color_white"></i> </a>
                                 </span>
                              </li>
                              <?php
                                 $i++;
                                         } 
                                     } 
                                  ?>
                           </ul>
                           <?php
                              if (isset($inactive_categories) && !empty($inactive_categories)) {
                               $i = 1;
                               foreach ($inactive_categories as $inactive_category) { 
                                       //print_r($categories); 
                               ?>
                           <section class="inactive_type" id="inactive_type<?php echo $inactive_category->category_id; ?>" style="display: none;">
                              <h4 class="text-center">Edit IEC category<?php // echo $inactive_category->category_id; ?></h4>
                              <form id="edit_category_form<?php echo $inactive_category->category_id; ?>" class="outer-repeater float-none" action="<?= base_url('DMS/insertAndUpdateIecCategory/'.$category->category_id); ?>" method="POST" onsubmit="return validateForm()">
                                 <input type="hidden" class="txt_csrfname" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>"> 
                                 <div class="">
                                    <div class="row">
                                       <div class="col-md-5 ">
                                          <label style="text-align: left;width: 200px;">IEC Category Name</label>
                                       </div>
                                       <div class="col-md-7 pd_left">
                                          <input type="hidden" name="category_edit_id" value="<?php echo $inactive_category->category_id; ?>" placeholder="Title" class="form-control" id="edit_category_id<?php echo $inactive_category->category_id; ?>">
                                          <input type="text" name="category_name" placeholder="Title" class="form-control mt-1" value="<?=$inactive_category->category_name?>">
                                       </div>
                                    </div>
                                    <div class="">
                                       <div class="row mt-2">
                                          <div class="col-md-5" style="text-align: left;">
                                             <label>Status</label>
                                          </div>
                                          <div class="col-md-7 pd_left">
                                             <div class="btn-group btn-toggle">
                                                 <div class="switch-field">
                                                      <input type="radio" id="edit_category_status<?php echo $inactive_category->category_id; ?>" name= "category_status" value="1">
                                                      <label for="edit_category_status<?php echo $inactive_category->category_id; ?>" class="button_type" id="active1<?php echo $inactive_category->category_id; ?>" onClick="showActiveRadio(<?php echo $inactive_category->category_id; ?>)">Active</label>
                                                      <input type="radio" id="edit_category_status_<?php echo $inactive_category->category_id; ?>" name= "category_status" value="0">
                                                      <label for="edit_category_status_<?php echo $inactive_category->category_id; ?>" class="button_type active_new" id="inactive1<?php echo $inactive_category->category_id; ?>" onClick="showInactiveRadio(<?php echo $inactive_category->category_id; ?>)">Inactive</label>
                                                  </div>
                                             </div>
                                             <!-- <div class="btn-group btn-toggle"> 
                                                <input type="radio" name= "category_status" id="edit_category_status<?php echo $inactive_category->category_id; ?>"   value="1">Active
                                                <input type="radio"  name= "category_status" id="edit_category_status<?php echo $inactive_category->category_id; ?>"   value="0" checked="checked" >Inactive
                                             </div> -->
                                          </div>
                                       </div>
                                    </div>
                                    <div class="row" style="text-align: center; display: contents;">
                                       <!--   <div class="col-md-12 mt-2">
                                          <i class="fa fa-check" aria-hidden="true"></i>
                                          <i class="fa fa-times inactive_close_icon" aria-hidden="true"></i>
                                          </div> -->
                                       <div class="col-md-12 mt-2" style="display: flex;padding: 0px 77px 0px 148px;">
                                          <div class="tool_tip_hov" style="padding:2px;">
                                             <i class="fa fa-check" aria-hidden="true" onClick="edit_category(<?php echo $inactive_category->category_id; ?>)">
                                                <div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
                                                   <div class="tooltips_hover">
                                                      <div class="tooltiptext" style="width:118px;padding:0px; background-color: #ffa000; top: 18px; left: 0!important;z-index: 99;">Edit Category
                                                      </div>
                                                   </div>
                                                </div>
                                             </i>
                                          </div>
                                          <div class="tool_tip_hov" style="padding:2px;">
                                             <i class="fa fa-times inactive_close_icon" aria-hidden="true" >
                                                <div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
                                                   <div class="tooltips_hover">
                                                      <div class="tooltiptext" style="width:118px;padding:3px; background-color: #ffa000; top: 18px; left: 0!important;z-index: 99;">Close without saving
                                                      </div>
                                                   </div>
                                                </div>
                                             </i>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </form>
                           </section>
                           <?php
                              $i++;
                                     } 
                                 } 
                              ?>
                           <p class="" id="Collapse">Collapse</p>
                        </section>
                     </section>
                     </div>
                  </div>
                  <div class="col-md-10 mt-3" id="main_content">
                     <!-- ajax page -->  
                     <!-- <?php if(!empty($this->session->flashdata('message'))){ ?>
                     <p class="alert alert-primary alert-dismissable" role="alert">
                        <?php echo $this->session->flashdata('message'); }?> 
                     </p> -->
                     <?php //if($category_id!='All') { ?>
                     <form method="POST" action="<?= base_url('DMS/insertAndUpdateIec'); ?>"  id="iec_form" enctype="multipart/form-data" name="iec_form" onsubmit="return validateForm();" style="background: #e4e5e6;padding: 5px 7px 5px 7px;border-radius: 10px;border: 1px solid #9ca8e2;">
                        <div class="row">
                           <div class="col-md-8">
                              <div class="row">
                                 <div class="col-md-6 mt-1">
                                    <?php if(isset($edit_iec) && !empty($edit_iec)){ ?> 
                                    <input name="edit_iec_id" value="<?=$edit_iec->id?>" type="hidden" />
                                    <?php  } ?>      
                                    <input type="hidden" name="category_id" value="<?php echo $category_id;?>" id="doc_category_id">
                                    <div class="row" >
                                       <div class="col-md-3">
                                          <label> Title </label>
                                       </div>
                                       <div class="col-md-9">
                                          <input  style="border: 1px solid #556ee6;border-radius: 10px;" type="text" name="document_title" class="form-control iec_input" placeholder="" id="document_title" value="<?php if(isset($edit_iec) && !empty($edit_iec)) echo $edit_iec->document_title?>">
                                          <span id="error_document_title" style="position: absolute; left: 22%; margin-top: 31px;"></span>
                                       </div>
                                    </div>
                                    <div class="row mt-2 mb-2">
                                       <div class="col-md-3">
                                          <label> Category </label>
                                       </div>
                                       <div class="col-md-9">
                                          <select class="categoriesSelect" onChange="newCategoryId(this);" name="doc_select_category" id="doc_select_category" <?php if($category_id!='All') { ?> style="pointer-events:none;" <?php } ?>>
                                             <option value='0'>Select Category</option> 
                                             <?php if (isset($categories) && !empty($categories)) {
                                                   foreach ($categories as $category) { ?>
                                                   <option value="<?=$category->category_id; ?>" <?php if($category->category_id == $category_id) echo 'selected'; ?> ><?=$category->category_name; ?></option>
                                             <?php }
                                             }
                                             ?>  
                                          </select>
                                          <span id="error_document_category" style="position: absolute; left: 22%; margin-top: 31px;"></span>
                                       </div>
                                    </div>
                                    <div class="row selectProj" >
                                       <div class="col-md-3">
                                          <label>Select Projects </label>
                                       </div>
                                       <div class="col-md-9">
                                       <div class="input-group iec_input">
                                          <select class="js-select2 form-control" name="document_project[]" id="document_project" multiple="multiple">
                                             <?php if (isset($project_lists) && !empty($project_lists)) {
                                                foreach ($project_lists as $project_list) { ?>
                                             <option value="<?=$project_list->project_id; ?>" <?php 
                                                if(!empty($selected_project)){
                                                //echo "sania";
                                                foreach ($selected_project as $key => $value) {
                                                    if($project_list->project_id == $value->tbl_project_id)
                                                        echo 'selected';
                                                }
                                                }
                                                ?>><?=$project_list->project_title; ?></option>
                                             <?php }
                                                }
                                                ?>    
                                          </select>
                                          <span id="error_document_project" class="text-danger"></span>
                                       </div>
                                    </div>
                                    </div>
                                 </div>
                                 <div class="col-md-6 pd_mr">
                                    <label style="color: black;">Description</label>
                                    <textarea class="form-control" name="document_description" rows="4" cols="50" style="border-radius: 10px;border: 1px solid #556ee6;height: 70px;"><?php if(isset($edit_iec) && !empty($edit_iec)) echo $edit_iec->document_description?></textarea>
                                 </div>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="mt-2">
                                    <p class="add_link">Add Link/Doc/Both</p>
                                    <input style="border: 1px solid #556ee6;border-radius: 10px;" type="url" name="document_link"  id="document_link" class="form-control iec_input" placeholder="Type URL here" value="<?php if(isset($edit_iec) && !empty($edit_iec))  echo $edit_iec->document_link?>">
                                    <span id="error_document_link" class="text-danger"></span>
                                 <div class="border_bx">
                                    <div class="row" style="padding-left: 7px;">
                                       <div class="col-md-9" style="padding-left: 0px;">
                                          <input name="document_name" type="file" class="dropify" data-height="100" id="document_name" data-allowed-file-extensions='["pdf", "ppt", "doc", "docx", "xls", "xlsx"]'/>
                                          <div id="error_document_name" style="color:red;"></div>
                                          <div style="position: absolute;margin-top: -46px;right: 31%;z-index: 9;">
                                             <div class="col-md-3 pd_left">
                                                <?php if(isset($edit_iec) && !empty($edit_iec)){ $path= base_url('uploads/iec/');
                                                   if($edit_iec->document_name != null){ ?>
                                                <input type="hidden" value="<?=$edit_iec->document_name?>" name="old_document_name">
                                                <a class="font-weight-bolder" target="_blank" href="<?=$path.$edit_iec->document_name?>"><img src="https://computertutorflorida.com/wp-content/uploads/2019/09/worddummy1.jpg" class="img_type">
                                                </a>
                                                <?php }
                                                   } ?>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-md-3 mt-2" style="padding:0px;">
                                          <button class="submit" type="submit" id="saveDoc"><?php if(isset($edit_iec) && !empty($edit_iec)){ ?> Update <?php } else { ?> Submit <?php } ?></button>
                                       </div>
                                    </div>
                                 </div>
                                 
                              </div>
                           </div>
                        </div>
                     </form>
                     <?php // } ?>
                     <div class="row">
                        <div class="col-md-9 col-lg-9">
                           <div style="border-top: 1px solid #556ee6;margin-top: 20px;width: 96%;"></div>
                           <div class="icon_1" style="position: absolute; right: 8px; top: 10px;">
                              <i class="fa fa-search" aria-hidden="true" style="font-size: 25px;color: #556ee6;"></i>
                           </div>
                        </div>
                        <div class="col-md-3 col-lg-3 mt-1 pd_left" >
                           <form name="search" method="POST" action="<?= base_url('DMS/search'); ?>">
                              <input type="hidden" name="category_id" value="<?php echo $category_id; ?>">
                              <input type="text" name="search_word" class="form-control iec_input" placeholder="Search" style="border: 1px solid #556ee6;border-radius: 10px;">
                           </form>
                        </div>
                     </div>
                     <section id="Knowledge_section">
                        <div class="row mt-2" style="margin-right: -1px;">
                           <?php
                              if (isset($iecs) && !empty($iecs)) {
                                  $i = 1;
                                  $path= base_url('uploads/iec/'); 
                                  foreach ($iecs as $iec) { 
                                      //print_r($categories); 
                              ?>
                           <div class="col-md-4 col-lg-4">
                              <div class="card" id="card_activity">
                                <div class="row">
                                    <div class="col-md-10 contentWithoutIcon">
                                        <div class="card-body">
                                            <h4 class="card-title"><?=ucfirst($iec->document_title)?></h4>
                                            <p class="card-text"><?php $iec_project=$iec->document_project; $projects=explode(',',$iec_project);
                                               for($j=0;$j<sizeof($projects);$j++) { 
                                                  if((sizeof($projects)>1) AND ($j!=(sizeof($projects))-1)){ $space=", "; } else{ $space=" "; }
                                                  $sql="SELECT * from tbl_project WHERE project_id = '".$projects[$j]."'";    
                                               $query = $this->db->query($sql); 
                                                  $row = $query->row();
                                                  echo $row->project_title.$space;
                                                  }  ?></p>
                                            <div class="row">
                                               <div class="col-md-12">
                                                  <p class="card-text uploads_section" style="color: #556ee6 !important;">Updated on: <?php echo $updated_date=date('d/m/Y',strtotime($iec->updated_on));?></p>
                                               </div>
                                            </div>
                                         </div>
                                    </div>
                                    <div class="col-md-2 contentWithIcon" style="background: #556ee6;height: 100px;">
                                         <section class="hirachy"> 
                                            <div class="hky">
                                                <div class="dtr  tool_tip_hov">
                                                    <a href="<?= base_url('DMS/iec/'.$iec->category_id.'/'.$iec->id) ?>" style="color: white">
                                                      <i class="fa fa-pencil" aria-hidden="true">
                                                         <div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
                                                            <div class="tooltips_hover">
                                                               <div class="tooltiptext" style="width: 50px; background-color: #ffa000; top: 18px; left: 0!important;font-size: 10px;">Edit
                                                               </div>
                                                            </div>
                                                         </div>
                                                      </i>
                                                    </a>
                                               </div>
                                               
                                               <div class="dtr  tool_tip_hov">
                                                    <?php if($iec->document_link !='') { ?>
                                                  <a href="<?=$iec->document_link?>" target="_blank" style="color: white"><i class="fa fa-link link_icon" aria-hidden="true"></i></a>
                                                  <div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
                                                     <div class="tooltips_hover">
                                                        <div class="tooltiptext" style="width: 70px; background-color: #ffa000; top: 18px; left: 0!important;font-size: 10px;">Open link 
                                                        </div>
                                                     </div>
                                                  </div>
                                                   <?php } ?>
                                               </div>
                                              
                                              
                                               <div class="dtr tool_tip_hov">
                                                 <?php if($iec->document_name !='') { ?>
                                                  <a href="<?= $path.$iec->document_name; ?>" target="_blank" style="color: white"><i class="fa fa-upload icon_rote" aria-hidden="true"></i></a>
                                                  <div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
                                                     <div class="tooltips_hover">
                                                        <div class="tooltiptext" style="width:130px; background-color: #ffa000; top: 18px; left: 0!important;font-size: 10px;">Download document 
                                                        </div>
                                                     </div>
                                                  </div>
                                                    <?php } ?>
                                               </div>
                                             
                                               
                                            </div>
                                    </section>
                                    </div>
                                </div>
                              </div>
                           </div>
                           <?php
                              $i++;
                              } 
                              } 
                              ?>
                        </div>
                        <div class="row" style="margin-right: -1px;">
                        </div>
                     </section>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <?php $this->load->view('common/dashfooter');?>
      <?php $this->load->view('common/dashfoot');?>
      <script async src="<?=base_url('assets/public/js/jquery.fancybox.min.js');?>"></script>
      <script src="http://demopmis.in/g20/assets/public/js/select2.min.js"></script>
      <script src="<?=base_url('assets/public/js/summernote-bs4.min.js');?>"></script>
      <script src="<?=base_url('/assets/public/js/owl.carousel.min.js');?>"></script>
      <script src="<?=base_url('assets/public/js/jquery.fancybox.min.js') ?>"></script>
      <script src="<?= base_url('assets/cwap') ?>/js/sweetalert2.js"></script>
      <script type="text/javascript">
         $(document).ready(function(){
              $('[data-toggle="tooltip"]').tooltip();   
         });
         $(document).ready(function(){
             $('.dropify').dropify();
         });
         $('.btn-toggle').click(function() {
         $(this).find('.btn').toggleClass('active');  
         
         if ($(this).find('.btn-primary').length>0) {
         $(this).find('.btn').toggleClass('btn-primary');
         }
         $(this).find('.btn').toggleClass('btn-default');
         
         });
         // $('form').submit(function(){
         //     //alert($(this["options"]).val());
         //     var is_form_valid=true;
         //     var formData=new FormData($('#category_form')[0]);
         //     return false;
         // });
         // $(document).ready(
         //     function() {
         //      $(".edits_icons").click(function() {
         //       $(".edit_pop_up").fadeToggle();
         //      });
         //  });
         function showPopup1(elementId){
          $(".edit_pop_up").hide();
         $("#active_type"+elementId).fadeToggle();
         }
         $(document).ready(
         function() {
         
         var id = $('#cat_id').val();//document.getElementById('cat_id');
         //  $("#new_type").click(function() {
         //     //alert(id);
         $("#inactive_type"+id).fadeToggle();
         //  });
         });
         function showPopup(elementId){
         
         $("#inactive_type"+elementId).fadeToggle();
         }
         function closePopup(elementId){
         
         $("#inactive_type"+elementId).hide();
         }
         $(document).ready(
         function() {
         $(".expand").click(function() {
         $(".inactive_type").hide();
         $(".inactive_section").fadeToggle();
         $(".expand").hide();
         });
         });
         $(document).ready(
         function() {
         $(".hty").click(function() {
         $(".Add_New_IEC_Category").fadeToggle();
         });
         });
         
         $(document).ready(
         function() {
         $("#Collapse").click(function() {
         $(".inactive_section").fadeToggle();
         $(".expand").fadeToggle();
         });
         });
         $(document).ready(
         function() {
         $(".close_popup").click(function() {
         $(".flash-message").addClass('hide_msg');
         //$("#flash-message").html('');
         document.getElementById("category_name").value="";
         $(".Add_New_IEC_Category").hide();
         
         });
         });
         $(document).ready(
         function() {
         $(document).on('click',".edit_close_icon",function() {
            $(".edit_pop_up").hide();
         });
         });

         $(document).ready(
         function() {
         $(document).on('click',".inactive_close_icon",function() {
         $(".inactive_type").hide();
         });
         });
         function activeMenu(i){    
         //alert(i);    
         if(i==1)
         {
         $("#"+i).addClass('knowledge_guides');
         $("#"+i).removeClass("knowledge1"); 
         document.getElementById("iec_category_active").value="hi";
         // $('#main_content').html($this->load->view('dms/ajax/main_content_iec'));
         }
         }
         // $("#ul_list li button").addClass('knowledge1');
         // $("#ul_list li a").click(function() {
         //   $("#ul_list li a").removeClass('knowledge_guides');
         //   $(this).addClass('knowledge_guides');
         //   $(this).removeClass("knowledge1"); 
         //    //debugger;
         
         // });
         
         
         
         
         
             $('.dropify').dropify();
             $(".js-select2").select2({
                 closeOnSelect: false,
                 placeholder: "Select ",
                 allowHtml: true,
                 allowClear: true,
                 tags: true // создает новые опции на лету
             });
      </script>
      <script type="text/javascript">
         //Insert IEC Category
         $(document).on("click", "#insert_category", function(){
             //alert();
                 var is_form_valid=true;
                var formData=new FormData($('#category_form')[0]);
                
                var category_name = $('#category_name').val();
                //var category_status = $('#category_status').val();
                var category_status = document.getElementsByName('category_status').value;
                
                if(category_name=="")
                {
                    // $('#category_name').addClass('is-invalid').focus();
                    // document.getElementById("category_name").placeholder = "Please Enter Category";
                    // is_form_valid = false;
                     // return false;
                     $('#error_category_name').html('Please enter Category');
                    $('html,body').animate({scrollTop: $("#category_name").offset().top - 190},'slow');
                      return false;
                 }else{
                     //$('#category_name').removeClass('is-invalid');
                     $('#error_category_name').html('');
                     
                 }
                
                
                //var formData = $('#image_form').serialize();
                 
                 //formData.append('invoice_status','1');
                 if(is_form_valid)
                 {                                                    
                     //$("#loader_icon").show();
                     //$("#saveFund").hide();
                     //return false;
                     $.ajax({
                         type: "POST",
                         url: "<?php echo base_url('DMS/insertAndUpdateIecCategory'); ?>",
                         data: formData,
                         mimeType: "multipart/form-data",
                         contentType: false,
                         cache: false,
                         processData: false,
                        dataType: 'json',
                         success: function (response) {
                                if(response.status==1){ 
                                     $(".flash-message").removeClass('hide_msg');
                                     $('p.flash-message').html(response.msg);
                                     $('#category_list').html(response['_html']);
                                     $('#category_inactive_list').html(response['_html_inactive']);
                                     document.getElementById("category_name").value="";
                                     document.getElementById("category_status").checked="";
                                    // swal({
                                     // title : ""+response.msg+"",
                                     // html : '',
                                     // type: 'success'
                                 //})
                                }
                                 
                         }
                    });
                    //return false;
                 }  
                 
                 
         });
         
         //$(document).on("click", "#edit_category", function(){
             function edit_category(elementId){    
                 var is_form_valid=true;
                var formData=new FormData($('#edit_category_form'+elementId)[0]);
                
                 var category_id = $('#edit_category_id'+elementId).val();
                var category_name = $('#edit_category_name'+elementId).val();
                var category_status = $('#edit_category_status'+elementId).val();
                
                if(category_name=="")
                {
                    // $('#category_name').addClass('is-invalid').focus();
                    // document.getElementById("category_name").placeholder = "Please Enter Category";
                    // is_form_valid = false;
                     // return false;
                     $('#error_edit_category_name'+elementId).html('Please enter Category');
                    $('html,body').animate({scrollTop: $("#edit_category_name"+elementId).offset().top - 190},'slow');
                      return false;
                 }else{
                     //$('#category_name').removeClass('is-invalid');
                     $('#error_edit_category_name'+elementId).html('');
                     
                 }
                //alert(category_id);
                
                //var formData = $('#image_form').serialize();
                 
                 //formData.append('invoice_status','1');
                 if(is_form_valid)
                 {                                                    
                     //$("#loader_icon").show();
                     //$("#saveFund").hide();
                     //return false;
                     $.ajax({
                         type: "POST",
                         url: "<?php echo base_url('DMS/insertAndUpdateIecCategory'); ?>",
                         data: formData,
                         mimeType: "multipart/form-data",
                         contentType: false,
                         cache: false,
                         processData: false,
                        dataType: 'json',
                         success: function (response) {
                                if(response.status==1){ 
                                     $(".edit-flash-message").removeClass('hide_msg');
                                     //$('p.edit-flash-message').html(response.msg);
                                     $('#category_list').html(response['_html']);
                                     $('#category_inactive_list').html(response['_html_inactive']);
                                     swal({
                                     title : ""+response.msg+"",
                                     html : '',
                                     type: 'success'
                                     })
                                }
                                 
                         }
                    });
                    //return false;
                 }  
             }    
                 
                 
         //});
           
         
            //insert IEC 
            function validateForm(){
               var is_form_valid=true;
               var formData=new FormData($('#iec_form')[0]);
                
               var doc_category_id = $('#doc_category_id').val();
               var doc_title = $('#document_title').val();
               var document_description = $('#document_description').val();
               var doc_link = $('#document_link').val();
               var doc_name = $('#document_name').val();
               var doc_select_category = $('#doc_select_category').val();
                
               if(formData.getAll("document_project[]").length < 1)
               {
                  $('#error_document_project').text('Please select atleast 1 Project'); 
                  is_form_valid = false;
                     return false;
               }else{
                     $('#error_document_project').text(''); 
               }
               if(doc_title=="")
               {
                  $('#document_title').addClass('is-invalid').focus();
                  $('#error_document_title').html('Please Enter Title');
                     //$('html,body').animate({scrollTop: $("#document_title").offset().top - 190},'slow');
                     is_form_valid = false;
                     return false;
               }else{
                     $('#document_title').removeClass('is-invalid');
                     $('#error_document_title').html('');
                     
               }

               if(doc_select_category=="0")
               {
                  $('#doc_select_category').addClass('is-invalid').focus();
                  $('#error_document_category').text('Please Select Category');
                     //$('html,body').animate({scrollTop: $("#document_title").offset().top - 190},'slow');
                     is_form_valid = false;
                     return false;
               }else{
                     $('#doc_select_category').removeClass('is-invalid');
                     $('#error_document_category').text('');
                     
               }

               if(document_description=="")
               {
                  $('#document_description').addClass('is-invalid').focus();
                  $('#error_document_description').text('Please Add Description');
                     //$('html,body').animate({scrollTop: $("#document_title").offset().top - 190},'slow');
                     is_form_valid = false;
                     return false;
               }else{
                     $('#document_description').removeClass('is-invalid');
                     $('#error_document_description').text('');
                     
               }
                // if(doc_name=="")
                // {
                //  $('#document_name').addClass('is-invalid');
                //  $('#error_document_name').html('Please select a File'); 
                 //     is_form_valid = false;
                //     return false;
                 // }else{
                 //     $('#error_document_name').text(''); 
                 // }
                
         }
         // $(document).on("click", "#saveDoc", function(){
                 
         //         var is_form_valid=true;
         //         var formData=new FormData($('#iec_form')[0]);
                
         //         var doc_category_id = $('#doc_category_id').val();
         //         var doc_title = $('#document_title').val();
         //         var doc_link = $('#document_link').val();
         //         var doc_name = $('#document_name').val();
                
         //         if(formData.getAll("document_project[]").length < 1)
         //         {
         //             $('#error_document_project').text('Please select atleast 1 Project'); 
         //             is_form_valid = false;
         //             return false;
         //         }else{
         //             $('#error_document_project').text(''); 
         //         }
         //         if(doc_title=="")
         //         {
         //             $('#document_title').addClass('is-invalid').focus();
         //             $('#error_document_title').html('Please Enter Title');
         //             //$('html,body').animate({scrollTop: $("#document_title").offset().top - 190},'slow');
         //             is_form_valid = false;
         //             return false;
         //         }else{
         //             $('#document_title').removeClass('is-invalid');
         //             $('#error_document_title').html('');
                     
         //         }
         //         if(doc_name=="")
         //         {
         //             $('#document_name').addClass('is-invalid');
         //             $('#error_document_name').html('Please select a File'); 
         //             is_form_valid = false;
         //             return false;
         //         }else{
         //             $('#error_document_name').text(''); 
         //         }
                
                
                
         //         //var formData = $('#image_form').serialize();
                 
         //         //formData.append('invoice_status','1');
         //         if(is_form_valid)
         //         {                                                    
         //             //$("#loader_icon").show();
         //             //$("#saveFund").hide();
         //             //return false;
         //             $.ajax({
         //                 type: "POST",
         //                 url: "<?php echo base_url('DMS/insertAndUpdateIec'); ?>",
         //                 data: formData,
         //                 mimeType: "multipart/form-data",
         //                 contentType: false,
         //                 cache: false,
         //                 processData: false,
         //                 dataType: 'json',
         //                 success: function (response) {
         //                         if(response.status==1){ 
         //                             $(".flash-message").removeClass('hide_msg');
         //                             $('p.flash-message').html(response.msg);
         //                             $('#category_list').html(response['_html']);
         //                             $('#category_inactive_list').html(response['_html_inactive']);
         //                             document.getElementById("category_name").value="";
         //                             document.getElementById("category_status").checked="";
         //                             // swal({
         //                             // title : ""+response.msg+"",
         //                             // html : '',
         //                             // type: 'success'
         //                         //})
         //                         }
                                 
         //                 }
         //             });
         //             //return false;
         //         }
                 
         // });  
         $(document).ready(function() {
            $("#active").click(function() {
                $("#inactive").removeClass("active_new");
                    $(this).addClass("active_new");
            });
            $("#inactive").click(function() {
                $("#active").removeClass("active_new");
                    $(this).addClass("active_new");
            });
           
         });
         function showActiveRadio(elementId){
            $("#inactive1"+elementId).removeClass("active_new");
            $("#active1"+elementId).addClass("active_new");
         }
         function showInactiveRadio(elementId){
            $("#active1"+elementId).removeClass("active_new");
            $("#inactive1"+elementId).addClass("active_new");
         }
         function newCategoryId(newCategoryId){
            var newcatid=newCategoryId.value;
            //alert(newcatid);
            $("#doc_category_id").val(newcatid);
            //$("#inactive1"+elementId).addClass("active_new");
         }






         
      </script>
      <?php if(!empty($this->session->flashdata('message'))){ ?>
         <script type='text/javascript'>
         swal({ 
         title: '<?php echo $this->session->flashdata('status');?>',
         text: '<?php echo $this->session->flashdata('message');?>',
         type: '<?php echo $this->session->flashdata('res_type');?>' 
         });
         </script>
      <?php } ?>
   </body>
</html>