<?php
if (!$this->session->userdata('newcv_user_id')) {
    header("Location: " . base_url('login/logout'));
    exit();
}
?>
<!-- Header -->
<header class="header">
    <!-- Header Left -->
    <div class="header-left">
        <a href="javascript:void(0);" class="header-logo">
            <img src="<?= base_url('admin_assets/images/mp-logo.png'); ?>" alt="PMIS Logo" />
            <span>PMIS Admin</span>
        </a>
        <button class="sidebar-toggle" title="Toggle Sidebar">
            <i class="bi bi-list"></i>
        </button>
    </div>



    <!-- Header Right -->
    <div class="header-right">
        <!-- Desktop Actions (hidden on mobile, shown in mobile menu) -->
        <div class="header-actions-desktop">
            <div class="btn-toolbar">
                <a href="<?= base_url('dashboard/csDashboard') ?>" class="btn btn-primary" title="Go to Home">
                    <i class="fa fa-home"></i>
                </a>
            </div>
            <!-- <button class="header-action theme-toggle" title="Toggle Theme">
                 <i class="bi bi-moon theme-icon-dark"></i>
                 <i class="bi bi-sun theme-icon-light"></i>
             </button> -->

            <!-- Language Selector -->
            <!-- <div class="header-action dropdown language-dropdown">
                 <button class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" title="Language">
                     <i class="bi bi-translate"></i> 
                 </button>

                 <ul class="dropdown-menu dropdown-menu-end">
                     <li>
                         <a class="dropdown-item active" href="#" data-lang="en">
                             <span class="lang-flag">🇺🇸</span>
                             <span>English</span>
                         </a>
                     </li>
                     <li>
                         <a class="dropdown-item" href="#" data-lang="hi">
                             <span class="lang-flag">🇮🇳</span>
                             <span>Hindi</span>
                         </a>
                     </li>
                 </ul>
             </div> -->

            <!-- Notifications -->
            <!-- <div class="header-action dropdown notification-dropdown">
                 <button class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"
                     title="Notifications">
                     <i class="bi bi-bell"></i>
                     <span class="badge">3</span>
                 </button>
                 <div class="dropdown-menu dropdown-menu-end">
                     <div class="notification-header">
                         <h6>Notifications</h6>
                         <span class="notification-count">3 new</span>
                     </div>
                     <div class="notification-list">
                         <a href="javascript:void(0);" class="notification-item unread">
                             <div class="notification-avatar success">
                                 <i class="bi bi-check-circle"></i>
                             </div>
                             <div class="notification-content">
                                 <div class="notification-title">Order Completed</div>
                                 <div class="notification-text">Your order #12345 has been delivered successfully
                                 </div>
                                 <div class="notification-time">
                                     <i class="bi bi-clock"></i>
                                     5 min ago
                                 </div>
                             </div>
                         </a>
                         <a href="javascript:void(0);" class="notification-item unread">
                             <div class="notification-avatar warning">
                                 <i class="bi bi-exclamation-triangle"></i>
                             </div>
                             <div class="notification-content">
                                 <div class="notification-title">Low Storage Warning</div>
                                 <div class="notification-text">Server storage is running low (85% used)</div>
                                 <div class="notification-time">
                                     <i class="bi bi-clock"></i>
                                     1 hour ago
                                 </div>
                             </div>
                         </a>
                         <a href="javascript:void(0);" class="notification-item unread">
                             <div class="notification-avatar info">
                                 <i class="bi bi-person-plus"></i>
                             </div>
                             <div class="notification-content">
                                 <div class="notification-title">New Team Member</div>
                                 <div class="notification-text">Sarah Johnson joined the design team</div>
                                 <div class="notification-time">
                                     <i class="bi bi-clock"></i>
                                     2 hours ago
                                 </div>
                             </div>
                         </a>
                         <a href="javascript:void(0);" class="notification-item">
                             <div class="notification-avatar primary">
                                 <i class="bi bi-chat-left-text"></i>
                             </div>
                             <div class="notification-content">
                                 <div class="notification-title">New Comment</div>
                                 <div class="notification-text">Mike commented on your post</div>
                                 <div class="notification-time">
                                     <i class="bi bi-clock"></i>
                                     Yesterday
                                 </div>
                             </div>
                         </a>
                     </div>
                     <div class="notification-footer">
                         <a href="javascript:void(0);">
                             View all notifications
                             <i class="bi bi-arrow-right"></i>
                         </a>
                     </div>
                 </div>
             </div> -->

            <!-- User Dropdown -->
            <div class="header-action dropdown user-dropdown">
                <button class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <?php
                    $userDetails = getUserDetailsByUserId($this->session->userdata('cv_user_id'));

                    if (!empty($userDetails->user_image)) { ?>
                        <img class="avatar rounded-circle"
                            src="<?= base_url('uploads/profile/' . $userDetails->user_image); ?>"
                            onerror="this.onerror=null;this.src='<?= base_url('assets/public/images/user.jpg'); ?>';"
                            alt="User">
                    <?php } else { ?>
                        <img class="avatar rounded-circle"
                            src="<?= base_url('assets/public/images/user.jpg'); ?>"
                            alt="User">
                    <?php } ?>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <div class="user-dropdown-header">
                        <?php
                        $userDetails = getUserDetailsByUserId($this->session->userdata('cv_user_id'));
                        $image = !empty($userDetails->user_image)
                            ? 'uploads/profile/' . $userDetails->user_image
                            : 'assets/public/images/user.jpg';
                        ?>

                        <img class="user-dropdown-avatar"
                            src="<?= base_url($image); ?>"
                            onerror="this.onerror=null;this.src='<?= base_url('assets/public/images/user.jpg'); ?>';"
                            alt="User">
                        <div class="user-dropdown-info">
                            <div class="user-dropdown-name"><?= @$_SESSION['cv_user_full_name']; ?></div>
                            <div class="user-dropdown-role">
                                <small class="d-block"> <?= @$_SESSION['cv_user_designation']; ?></small>
                                <?= getAgencyNameByUserId(@$_SESSION['cv_user_id']); ?>
                            </div>
                        </div>
                    </div>
                    <div class="user-dropdown-body">
                        <a class="user-dropdown-item" href="<?= base_url('master/insertAndUpdateUserData/' . encrypt($this->session->userdata('cv_user_id'))); ?>">
                            <i class="bi bi-person"></i>
                            <span>My Profile</span>
                        </a>
                        <!-- <a class="user-dropdown-item" href="javascript:void(0);">
                            <i class="bi bi-gear"></i>
                            <span>Account Settings</span>
                        </a>
                        <a class="user-dropdown-item" href="javascript:void(0);">
                            <i class="bi bi-clock-history"></i>
                            <span>Activity Log</span>
                        </a> -->
                    </div>
                    <div class="user-dropdown-footer">
                        <a class="user-dropdown-logout" href="<?= base_url('login/logout'); ?>">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Sign Out</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Actions (visible only on mobile) -->
        <div class="header-actions-mobile">
            <!-- Search Toggle (Mobile) -->
            <button class="header-action search-toggle" title="Search">
                <i class="bi bi-search"></i>
            </button>

            <!-- Mobile Menu Toggle -->
            <button class="header-action mobile-menu-toggle" title="More">
                <i class="bi bi-three-dots-vertical"></i>
            </button>
        </div>
    </div>
</header>
<!-- Mobile Header Menu -->
<div class="mobile-header-menu">
    <div class="mobile-header-menu-content">
        <!-- Notifications -->
        <a href="javascript:void(0);" class="mobile-menu-item">
            <i class="bi bi-bell"></i>
            <span class="badge">3</span>
            <span class="mobile-menu-label">Notifications</span>
        </a>

        <!-- Profile -->
        <a href="javascript:void(0);" class="mobile-menu-item">
            <i class="bi bi-person"></i>
            <span class="mobile-menu-label">Profile</span>
        </a>

        <!-- Settings -->
        <a href="javascript:void(0);" class="mobile-menu-item">
            <i class="bi bi-gear"></i>
            <span class="mobile-menu-label">Settings</span>
        </a>

        <!-- Sign Out -->
        <a href="javascript:void(0);" class="mobile-menu-item mobile-menu-item-danger">
            <i class="bi bi-box-arrow-right"></i>
            <span class="mobile-menu-label">Sign Out</span>
        </a>
    </div>
</div>