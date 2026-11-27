 <?php
    $target = new DateTime("2028-04-09");
    $today = new DateTime();         // current date
    $today->modify('-1 day');        // one day before today
    $interval = $target->diff($today);

    ?>
    <div class="header-sticky">
        <div class="se-pre-con" style="display: none;"></div>
        <div class="top-bar-accessibility">
            <div class="container-fluid">
                <div class="top-header-ct">
                    <div class="marquee-container  " id="marqueeContainer">
                        <!-- <div class="marquee running" id="marqueeText">
                            <div class="marquee-line"><span class="daysCounter"><?= $interval->days ?></span> सिंहस्थ 2028 प्रारंभ होने में शेष दिन</div>
                            <div class="marquee-line"><span class="daysCounter"><?= $interval->days ?></span> सिंहस्थ 2028 प्रारंभ होने में शेष दिन</div>
                            <div class="marquee-line"><span class="daysCounter"><?= $interval->days ?></span> सिंहस्थ 2028 प्रारंभ होने में शेष दिन</div>
                            <div class="marquee-line"><span class="daysCounter"><?= $interval->days ?></span> सिंहस्थ 2028 प्रारंभ होने में शेष दिन</div>
                            <div class="marquee-line"><span class="daysCounter"><?= $interval->days ?></span> सिंहस्थ 2028 प्रारंभ होने में शेष दिन</div>

                        </div> -->

                    </div>
                    <ul class="menu-accessibility">
                        <li> <a href="javascript:void(0);" class="font-decrease">A<sup>-</sup></a></li>
                        <li> <a href="javascript:void(0);" class="font-reset">A</a></li>
                        <li> <a href="javascript:void(0);" class="font-increase">A<sup>+</sup></a></li>
                        <!-- Theme Submenu -->
                        <li class="theme-submenu">
                            <a href="javascript:void(0);"><i class="bi bi-circle-half"></i>Theme</a>
                            <ul class="submenu-list">
                                <li><a href="javascript:void(0);" class="theme-light"><i class="bi bi-brightness-high-fill"></i>Light Theme</a></li>
                                <li><a href="javascript:void(0);" class="theme-dark"><i class="bi bi-moon-stars-fill"></i> Dark Theme</a></li>
                            </ul>
                        </li>
                        <li> <a class="" href="<?php echo base_url('master/switchLang/english'); ?>">English</a></li>
                        <li> <a class="" href="<?php echo base_url('master/switchLang/hindi'); ?>">हिन्दी</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="top-header-dpt">

        <div class="mp-logo-box pl-1">
            <span class="mp-logo"><img src="<?= base_url('new_assets/images/guj-India-Logo.png') ?>" class="guj-India-Logo" /></span>
            <h1 class="dept-name"><?php echo $this->lang->line('gov_name'); ?></h1>
        </div>
        <h2 class="dept-title-text"><?= $this->lang->line('project_name_tittle'); ?>
            <span class="dept-sub-text"><?= $this->lang->line('project_sub_name'); ?></span>
        </h2>
        <div class="cm-pm-logo">
            <img src="<?= base_url('new_assets/images/pm-cm.png') ?>" alt="cm-pm" />
        </div>
    </div>
        <!-- <div class="top-header-dpt">
            <div class="mp-logo-box pl-1">
                <span class="mp-logo"><img src="<?= base_url('new_assets/images/mp-logo.png') ?>" class="mp-logo" /></span>
                <h1 class="dept-name"><span>मध्यप्रदेश शासन</span></h1>
            </div>
            <h2 class="dept-title-text">उज्जैन सिंहस्थ 2028
                <span class="dept-sub-text">परियोजना निगरानी सूचना प्रणाली</span>
            </h2>
            <div class="cm-pm-logo">
                <img src="<//?= base_url(); ?>assets/images/newLogo2.png" alt="cm-pm" />
            </div>
        </div> -->
        <div class="mobile-module-title">
            <div class="left-p-header">
                <a href="javascript:void(0);" onclick="history.back()"><i class="fas fa-arrow-left"></i></a>
                <h3 class="mobile-indent-header"><?= $this->lang->line('project_name_tittle'); ?><span><?= $this->lang->line('project_sub_name'); ?></span> </h3>
            </div>
            <a href="<?= base_url('login/logout') ?>" class="logout-link">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
