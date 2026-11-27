 <!-- Sidebar -->
 <aside class="sidebar">
     <!-- Sidebar Header -->
     <div class="sidebar-header">
         <a href="<?= base_url('dashboard/csDashboard') ?>" class="sidebar-logo">
             <img src="<?= base_url('admin_assets/images/gift-city-logo.webp'); ?>" alt="PMIS Logo" />
             <h2 class="sidebar-header-logo-text sidebar-logo-text">
                 GIFT-City
                 <small>IIPMS</small>
             </h2>
         </a>
         <button class="sidebar-close">
             <i class="bi bi-x-lg"></i>
         </button>
     </div>
     <?php
        $accessMenu = userPermissionAllMenue();
        ?>
     <!-- Sidebar Navigation -->
     <nav class="sidebar-nav">
         <?php if ((!empty($accessMenu)) && ($accessMenu->add_stage == 1 || $accessMenu->update_stage == 1 || $accessMenu->add_agency == 1 || $accessMenu->update_agency == 1 || $accessMenu->add_project == 1 || $accessMenu->add_user == 1 || $accessMenu->update_user == 1 || $accessMenu->add_update_milestone == 1 || $accessMenu->add_category == 1 || $accessMenu->update_category == 1 || $accessMenu->delete_category == 1)) { ?>
             <ul class="nav-menu">
                 <!-- Main Section -->
                 <!-- <li class="nav-item">
                    <a class="nav-link active" href="javascript:void(0);" data-sidebar-tooltip="Dashboard">
                        <i class="ph-light ph-squares-four"></i>
                        <span>Dashboard</span>
                    </a>
                </li> -->

                 <!-- Dashboards Submenu -->
                 <!-- <li class="nav-item has-submenu d-none">
                    <a class="nav-link" href="javascript:void(0);" aria-expanded="false" data-sidebar-tooltip="Dashboards">
                        <i class="ph-light ph-gauge"></i>
                        <span>Dashboards</span>
                        <i class="ph-light ph-caret-down nav-arrow"></i>
                    </a>
                    <ul class="nav-submenu ">
                        <li><a class="nav-link " href="javascript:void(0);">Sales</a></li>
                        <li><a class="nav-link " href="javascript:void(0);">Analytics</a></li>
                        <li><a class="nav-link " href="javascript:void(0);">CRM</a></li>
                        <li><a class="nav-link " href="javascript:void(0);">Marketing</a></li>
                        <li><a class="nav-link " href="javascript:void(0);">Projects</a></li>
                        <li><a class="nav-link " href="javascript:void(0);">Finance</a></li>
                    </ul>
                </li> -->
                 <?php if ($accessMenu->add_agency == 1 || $accessMenu->update_agency == 1) { ?>
                     <li class="nav-item">
                         <a class="nav-link <?= (current_url() == base_url('master/agencies')) ? 'active' : '' ?>" href="<?= base_url('master/agencies'); ?>" data-sidebar-tooltip="Manage Agency">
                             <i class="ph-light ph-buildings"></i>
                             <span>Manage Agency</span>
                         </a>
                     </li>
                 <?php } ?>

                  <li class="nav-item">
                         <a class="nav-link <?= (current_url() == base_url('PortalMaster/UserDesignation')) ? 'active' : '' ?>" href="<?= base_url('PortalMaster/UserDesignation'); ?>" data-sidebar-tooltip="Manage User Designation">
                             <i class="ph-light ph-note"></i>
                             <span>Manage User Designation</span>
                         </a>
                     </li>

                 <?php if ($this->session->userdata('cv_user_id') == 1) { ?>
                     <li class="nav-item">
                         <a class="nav-link <?= (current_url() == base_url('PortalMaster/PrivilegeMaster')) ? 'active' : '' ?>" href="<?= base_url('PortalMaster/PrivilegeMaster'); ?>" data-sidebar-tooltip="Manage Privileges">
                             <i class="ph-light ph-shield-check"></i>
                             <span>Manage Privileges</span>
                         </a>
                     </li>
                 <?php } ?>


                 <?php if ($accessMenu->add_user == 1 || $accessMenu->update_user == 1) { ?>
                     <li class="nav-item">
                         <a class="nav-link <?= (current_url() == base_url('Usersmaster/users')) ? 'active' : '' ?>" href="<?= base_url('Usersmaster/users'); ?>" data-sidebar-tooltip="Manage User">
                             <i class="ph-light ph-user"></i>
                             <span>Manage User</span>
                         </a>
                     </li>
                 <?php } ?>

                 <?php if ($accessMenu->view_default_kml == 1) { ?>
                     <li class="nav-item">
                         <a class="nav-link  <?= (current_url() == base_url('DefaultKML/kml')) ? 'active' : '' ?>" href="<?= base_url('DefaultKML/kml'); ?>" data-sidebar-tooltip="Manage Default KML">
                             <i class="ph-light ph-file-code"></i>
                             <span>Manage Default KML</span>
                         </a>
                     </li>
                 <?php } ?>


                 <?php if ($accessMenu->add_user == 1 || $accessMenu->update_user == 1) { ?>
                     <li class="nav-item">
                         <a class="nav-link  <?= (current_url() == base_url('usersmaster/UserDistrictMapping')) ? 'active' : '' ?>" href="<?= base_url('usersmaster/UserDistrictMapping'); ?>" data-sidebar-tooltip="Inspection Users">
                             <i class="ph-light ph-users"></i>
                             <span>Inspection Users</span>
                         </a>
                     </li>
                 <?php } ?>

                 <?php if ($accessMenu->add_stage == 1 || $accessMenu->update_stage == 1) { ?>
                     <li class="nav-item">
                         <a class="nav-link <?= (current_url() == base_url('master/stage')) ? 'active' : '' ?>" href="<?= base_url('master/stage'); ?>" data-sidebar-tooltip="Manage Stage">
                             <i class="ph-light ph-git-branch"></i>
                             <span>Manage Stage</span>
                         </a>
                     </li>
                 <?php } ?>

                 <?php if ($accessMenu->add_category == 1 || $accessMenu->update_category == 1 || $accessMenu->delete_category == 1) { ?>

                     <li class="nav-item">
                         <a class="nav-link <?= (current_url() == base_url('master/category')) ? 'active' : '' ?>" href="<?= base_url('master/category'); ?>" data-sidebar-tooltip="Manage Category">
                             <i class="ph-light ph-list"></i>
                             <span>Manage Category</span>
                         </a>
                     </li>
                 <?php } ?>

                 <li class="nav-item">
                         <a class="nav-link <?= (current_url() == base_url('SystemMasters/FinanceDistributionType')) ? 'active' : '' ?>" href="<?= base_url('SystemMasters/FinanceDistributionType'); ?>" data-sidebar-tooltip="Manage Finance Distribution Type">
                             <i class="ph-light ph-note"></i>
                             <span>Manage Cost Component</span>
                         </a>
                     </li>

                 <?php if ($accessMenu->add_category == 1 || $accessMenu->update_category == 1 || $accessMenu->delete_category == 1) { ?>
                     <li class="nav-item">
                         <a class="nav-link <?= (current_url() == base_url('mom/ManagemomType')) ? 'active' : '' ?>" href="<?= base_url('mom/ManagemomType'); ?>" data-sidebar-tooltip="Manage Mom Type">
                             <i class="ph-light ph-note"></i>
                             <span>Manage Mom Type</span>
                         </a>
                     </li>
                 <?php } ?>

                 <?php if ($accessMenu->add_category == 1 || $accessMenu->update_category == 1 || $accessMenu->delete_category == 1) { ?>
                     <li class="nav-item">
                         <a class="nav-link <?= (current_url() == base_url('master/noctype')) ? 'active' : '' ?>" href="<?= base_url('master/noctype'); ?>" data-sidebar-tooltip="Manage NOC Type">
                             <i class="ph-light ph-shield-check"></i>
                             <span>Manage NOC Type</span>
                         </a>
                     </li>
                 <?php } ?>
                 <?php if ($accessMenu->add_category == 1 || $accessMenu->update_category == 1 || $accessMenu->delete_category == 1) { ?>
                     <li class="nav-item">
                         <a class="nav-link <?= (current_url() == base_url('fieldtestmaster/fieldtestingCategory')) ? 'active' : '' ?>" href="<?= base_url('fieldtestmaster/fieldtestingCategory'); ?>" data-sidebar-tooltip="Field Testing Category">
                             <i class="ph-light ph-flask"></i>
                             <span>Field Testing Category</span>
                         </a>
                     </li>
                 <?php } ?>

                 <?php if ($this->session->userdata('cv_user_id') == 1) { ?>
                     <li class="nav-item">
                         <a class="nav-link <?= (current_url() == base_url('training/manual')) ? 'active' : '' ?>" href="<?= base_url('training/manual'); ?>" data-sidebar-tooltip="Training Manual/Category">
                             <i class="ph-light ph-book"></i>
                             <span>Training Manual/Category</span>
                         </a>
                     </li>
                     <li class="nav-item">
                         <a class="nav-link <?= (current_url() == base_url('training/addmanual')) ? 'active' : '' ?>" href="<?= base_url('training/addmanual'); ?>" data-sidebar-tooltip="Training Manual/Add Manual">
                             <i class="ph-light ph-plus-circle"></i>
                             <span>Training Manual/Add Manual</span>
                         </a>
                     </li>
                 <?php } ?>

             </ul>
         <?php } ?>
     </nav>

     <!-- Sidebar Footer -->
     <div class="sidebar-footer">
         <div class="sidebar-footer-user">
             <a href="javascript:void(0);" class="sidebar-footer-profile">
                 <?php
                    $userDetails = getUserDetailsByUserId($this->session->userdata('cv_user_id'));
                    $image = !empty($userDetails->user_image)
                        ? 'uploads/profile/' . $userDetails->user_image
                        : 'assets/public/images/user.jpg';
                    ?>

                 <img class="sidebar-footer-avatar rounded-circle"
                     src="<?= base_url($image); ?>"
                     onerror="this.onerror=null;this.src='<?= base_url('assets/public/images/user.jpg'); ?>';"
                     alt="User">
                 <div class="sidebar-footer-info">
                     <div class="sidebar-footer-name">
                         <?= @$_SESSION['cv_user_full_name']; ?>
                     </div>
                     <div class="sidebar-footer-role">
                        <small class="d-block"> <?= @$_SESSION['cv_user_designation']; ?></small> 
                         <?= getAgencyNameByUserId(@$_SESSION['cv_user_id']); ?>
                     </div>
                 </div>
             </a>
             <div class="sidebar-footer-actions">
                 <!-- <a href="javascript:void(0);" class="sidebar-footer-action" title="Settings">
                        <i class="ph-light ph-gear"></i>
                    </a> -->
                 <a href="<?= base_url('login/logout'); ?>" class="sidebar-footer-action sidebar-footer-logout" title="Logout">
                     <i class="ph-light ph-sign-out"></i>
                 </a>
             </div>
         </div>
     </div>
 </aside>

 <!-- Sidebar Overlay (Mobile) -->
 <div class="sidebar-overlay"></div>