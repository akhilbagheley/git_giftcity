</head>

<body data-topbar="light" data-layout="horizontal" style=" ">

    <!-- Begin page -->
    <div id="layout-wrapper">

        <header id="page-topbar">
            <div class="navbar-header">
                <div class="d-flex">
                    <!-- LOGO -->
                    <div class="navbar-brand-box">
                        <a href="<?=base_url('tts/dashboard');?>" class="logo logo-dark">

                            <span class="logo-lg row">
                                <img class="" src="<?=base_url('assets/tts/images/enbI.png');?>" alt="" height="90">
                                <h5 style="text-align: left; margin: 10px 0 0 10px">Government of India<br>
                                    Ministry of Housing &amp; Urban Affairs<br>
                                    Central Public Works Department<br>
                                    <span style="color: #e2455d; position: relative;font-size: 12px;">For Excellence In Public Works</span>
                                </h5>
                            </span>
                        </a>


                    </div>
                </div>

                <div class=" project-title">
                    <div class="d-inline-block center">

                        <h3>Action Tracking System</h3>                            

                    </div>
                </div>

                <div class="d-flex">



                    <div class="d-inline-block">

                        <img src="<?=base_url('assets/tts/images/cpwd_1.png');?>"alt="Header logo" height="100">


                    </div>



                </div>
            </div>
        </header>

        <div class="topnav">
            <div class="container">
                <nav class="navbar navbar-dark navbar-expand-lg topnav-menu">
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="topnav-menu-content">
                        <ul class="navbar-nav">

                            <li class="nav-item ">
                                <a class="nav-link" href="<?=base_url('tts/dashboard');?>" id="topnav-uielement" >
                                    <i class="bx bx-home-circle mr-2"></i>
                                    <span key="t-ui-elements"> Home</span> 

                                </a>

                            </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="<?=base_url('tts/task/ttstaskslist')?>" id="topnav-uielement">
                                <!-- <i class="bx bx-tone mr-2"></i> -->
                                <i class='bx bx-task mr-2'></i>
                                <span key="t-ui-elements">Ticket List</span> 

                            </a>

                        </li>

                         <?php if(userPermission('create_tts_task')){ ?>
                        <li class="nav-item ">
                            <a class="nav-link" href="<?=base_url('tts/task/createtask/');?>" id="topnav-uielement">
                                <!-- <i class="bx bx-tone mr-2"></i> -->
                                <i class='bx bx-list-plus mr-2'></i>
                                <span key="t-ui-elements"> Create Ticket</span> 

                            </a>

                        </li>
                    <?php } ?>

                       <!--  <li class="nav-item ">
                            <a class="nav-link" href="pending-task.php" id="topnav-uielement">
                                <i class="bx bx-search mr-2"></i><span key="t-apps">Pending TTS Tasks</span>
                            </a>

                        </li> -->
 
               
                   <!--      <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-dashboard" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="bx bx-money mr-2"></i><span key="t-dashboards">Masters</span> <div class="arrow-down"></div>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="topnav-dashboard">
                           <a href="<?=base_url('tts/master/ttstaskstatus');?>" class="dropdown-item" key="t-default">TTS Task Status Management</a> 
                            <a href="<?=base_url('tts/master/users');?>" class="dropdown-item" key="t-saas">Add/Edit User</a>
                            <a href="<?=base_url('tts/master/projects');?>" class="dropdown-item" key="t-saas">Add/Edit Project</a>
                            <a href="<?=base_url('tts/master/ttscategories');?>" class="dropdown-item" key="t-saas">Add/Edit Category</a>

                        </div>
                    </li> -->


                    <!-- <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-dashboard" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bx bx-cog mr-2"></i><span key="t-dashboards">Master</span> <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-dashboard">

                                <a href="" class="dropdown-item" key="t-default">Add/Update Project</a>
                                <a href="" class="dropdown-item" key="t-saas">Add/Update Agency</a>
                                <a href="" class="dropdown-item" key="t-saas">Add/Update User</a>

                            </div>
                        </li> -->
                </ul>


                <div class="d-inline-block" style="position: absolute;right: 0;background: #000d7d;">
                    <!-- <div class="dropdown d-inline-block ">
                        <button type="button" class="btn header-item noti-icon waves-effect" id="page-header-notifications-dropdown"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="bx bx-bell bx-tada" style="color: #fff"></i>
                      <span class="badge badge-danger badge-pill" style="color: #fff">3</span>
                         
                    </button>
          
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-0"
                    aria-labelledby="page-header-notifications-dropdown">
                    <div class="p-3">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="m-0" key="t-notifications"> Notifications </h6>
                            </div>
                        
                        </div>
                    </div>
                    <div data-simplebar style="max-height: 230px;">
                       
                      <a href="#" class="text-reset notification-item">
                            <div class="media">

                                <div class="media-body">
                                    <h6 class="mt-0 mb-1" key="t-your-order">Added a comment on Task ID 26 for New Parliament Building project</h6>
                                    <div class="font-size-12 text-muted">

                                        <p class="mb-0"><i class="mdi mdi-clock-outline"></i> <span key="t-min-ago">22 nov</span></p>
                                    </div>
                                </div>
                            </div>
                        </a>


                        <a href="#" class="text-reset notification-item">
                            <div class="media">

                                <div class="media-body">
                                    <h6 class="mt-0 mb-1" key="t-your-order">Approved Invoice ID 27 raised by Tata Projects</h6>
                                    <div class="font-size-12 text-muted">

                                        <p class="mb-0"><i class="mdi mdi-clock-outline"></i> <span key="t-min-ago">17 nov</span></p>
                                    </div>
                                </div>
                            </div>
                        </a>


                        <a href="#" class="text-reset notification-item">
                            <div class="media">

                                <div class="media-body">
                                    <h6 class="mt-0 mb-1" key="t-your-order">Uploaded a document in Activity ID 126 for Raksha Bhawan project</h6>
                                    <div class="font-size-12 text-muted">

                                        <p class="mb-0"><i class="mdi mdi-clock-outline"></i> <span key="t-min-ago">15 nov</span></p>
                                    </div>
                                </div>
                            </div>
                        </a>


                        <a href="#" class="text-reset notification-item">
                            <div class="media">

                                <div class="media-body">
                                    <h6 class="mt-0 mb-1" key="t-your-order">Scheduled a meeting with HCP on 22nd December 2020</h6>
                                    <div class="font-size-12 text-muted">

                                        <p class="mb-0"><i class="mdi mdi-clock-outline"></i> <span key="t-min-ago">12 nov</span></p>
                                    </div>
                                </div>
                            </div>
                        </a>


                        <a href="#" class="text-reset notification-item">
                            <div class="media">

                                <div class="media-body">
                                    <h6 class="mt-0 mb-1" key="t-your-order">Created a TTS Task for Mr. ABC regarding Task ID 31 in New Parliament Building project</h6>
                                    <div class="font-size-12 text-muted">

                                        <p class="mb-0"><i class="mdi mdi-clock-outline"></i> <span key="t-min-ago">10 nov</span></p>
                                    </div>
                                </div>
                            </div>
                        </a>





                    </div>
                    <div class="p-2 border-top">
                       <a class="btn btn-sm btn-link font-size-14 btn-block text-center" href="notifications.php"> 

                            <i class="mdi mdi-arrow-right-circle mr-1"></i> <span key="t-view-more">View All Notifications</span> 
                        </a>
                    </div>
                </div>
            </div> -->


        <div class="dropdown d-inline-block  " >
            <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <?php
    $userDetails=getUserDetailsByUserId($this->session->userdata('cv_user_id'));
    if($userDetails->user_image!=''){ ?>
        <img class="rounded-circle header-profile-user" src="<?=base_url('uploads/profile/'.$userDetails->user_image);?>" alt="Header Avatar">
    <?php  } else{ ?>
       <img class="rounded-circle header-profile-user" src="<?=base_url('assets/public/images/user.jpg');?>" alt="Header Avatar">
   <?php } ?>

            <i class="mdi mdi-chevron-down d-none d-xl-inline-block" style="color: #fff"></i>
        </button>
        <div class="dropdown-menu dropdown-menu-right" >
            <!-- item-->
            <a target="_blank" class="dropdown-item" href="<?=base_url('master/insertAndUpdateUserData/'.encrypt($this->session->userdata('cv_user_id')));?>"><i class="bx bx-user mr-2 font-size-16 align-middle mr-1"></i> <span key="t-profile">Profile</span></a>


            <?php if($this->session->userdata('cv_tts_role_id')==1){ ?>
            <a class="dropdown-item" href="<?=base_url('tts/master/ttscategories');?>"><i class="fa fa-cogs font-size-16 align-middle mr-1"></i> <span key="t-profile">Configuration</span></a>
        <?php } ?>



            <!-- <div class="dropdown-divider"></div> -->
            <a class="dropdown-item text-danger" href="<?=base_url('tts/login/logout');?>"><i class="bx bx-power-off font-size-16 align-middle mr-1 text-danger"></i> <span key="t-logout">Logout</span></a>
        </div>
    </div>
</div>
</div>
</nav>
</div>
</div>