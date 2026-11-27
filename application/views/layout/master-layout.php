<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Simhasth Ujjain PMIS 2028</title> 
    <!-- Favicons -->
    <link rel="icon" href="<?=base_url('assets/images/favicon.png')?>" type="image/x-icon" />  
    <link  href="<?=base_url('assets/images/favicon.png')?>" rel="apple-touch-icon" />   
    <!-- Vendor CSS Files -->
    <link href="<?= base_url('admin_assets/css/bootstrap.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('admin_assets/css/bootstrap-icons.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('admin_assets/css/phosphor-icons.css'); ?>" rel="stylesheet" />  
    <link href="<?= base_url('admin_assets/css/main-admin-style.css'); ?>" rel="stylesheet" />   
    <link href="<?= base_url('admin_assets/css/typography.css'); ?>" rel="stylesheet" />   
</head>

<body>
    <!-- Top Headerbar -->
    <?php $this->load->view('common/admin-component/top-bar'); ?>
    <!-- Sidebar -->
    <?php $this->load->view('common/admin-component/sidebar'); ?>
     

    <!-- Main Content -->
    <main class="main">
        <div class="main-content">
            <!-- Page Header -->
<div class="page-header">
    <h1 class="page-title">Dashboard</h1>
    <nav class="breadcrumb">
        <a href="javascript:void(0);" class="breadcrumb-item">ModernAdmin</a>
        <span class="breadcrumb-item active">Dashboard</span>
    </nav>
</div>

<!-- Welcome & Stats Row -->
<div class="row g-4 mb-4">
    <!-- Welcome Card -->
    <div class="col-12 col-xxl-5">
        <div class="card welcome-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="welcome-content">
                    <p class="welcome-greeting">Good day,</p>
                    <h3 class="welcome-name">David Dev!</h3>
                    <div class="welcome-date">
                        <i class="bi bi-calendar3"></i>
                        <span id="currentDate">Jan 23, 2026</span>
                        <i class="bi bi-clock ms-3"></i>
                        <span id="currentTime">15:43:08</span>
                    </div>
                </div>
                <div class="welcome-illustration">
                    <img src="assets/img/illustrations/welcome.svg" alt="Welcome"
                        onerror="this.style.display='none'">
                </div>
            </div>
        </div>
    </div>

    <!-- Orders -->
    <div class="col-12 col-md-4 col-xxl">
        <div class="card stat-card card-lift h-100">
            <div class="card-body">
                <div class="stat-card-header">
                    <span class="stat-card-label">Orders</span>
                    <div class="stat-card-icon primary">
                        <i class="bi bi-bag-check"></i>
                    </div>
                </div>
                <div class="stat-card-value">9,754</div>
                <div class="stat-card-change positive">
                    <i class="bi bi-arrow-up"></i> 1.89% <span>Since last month</span>
                </div>
            </div>
        </div>
    </div>
    <!-- Revenue -->
    <div class="col-12 col-md-4 col-xxl">
        <div class="card stat-card card-lift h-100">
            <div class="card-body">
                <div class="stat-card-header">
                    <span class="stat-card-label">Revenue</span>
                    <div class="stat-card-icon success">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                </div>
                <div class="stat-card-value">$75.21k</div>
                <div class="stat-card-change positive">
                    <i class="bi bi-arrow-up"></i> 5.23% <span>Since last month</span>
                </div>
            </div>
        </div>
    </div>
    <!-- Growth -->
    <div class="col-12 col-md-4 col-xxl">
        <div class="card stat-card card-lift h-100">
            <div class="card-body">
                <div class="stat-card-header">
                    <span class="stat-card-label">Growth</span>
                    <div class="stat-card-icon info">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                </div>
                <div class="stat-card-value">+25.08%</div>
                <div class="stat-card-change positive">
                    <i class="bi bi-arrow-up"></i> 4.87% <span>Since last month</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Performance Row -->
<div class="row g-4 mb-4">
    <!-- Store Performance Analytics -->
    <div class="col-12 col-xl-5">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Store Performance Analytics</h5>
                <button class="btn-icon" title="Refresh">
                    <i class="bi bi-arrow-clockwise"></i>
                </button>
            </div>
            <div class="card-body">
                <div id="performanceChart" class="chart-container"></div>
            </div>
        </div>
    </div>

    <!-- Weekly Performance Insights -->
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Weekly Performance Insights</h5>
                <div class="dropdown">
                    <button class="btn-icon" data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">View Report</a></li>
                        <li><a class="dropdown-item" href="#">Download CSV</a></li>
                    </ul>
                </div>
            </div>
            <div class="card-body">
                <div id="weeklyInsightsChart" class="chart-container"></div>
            </div>
        </div>
    </div>
</div>
            <!-- <//?php $this->load->view($main_content); ?> -->
        </div>

        <!-- Footer -->
        <footer class="footer py-2">
            <div class="footer-content"> 
                <div class="footer-copyright">
                    &copy; 2026 <a href="javascript:void(0);">UADD</a> , Govt. of MP. All Rights Reserved.
                </div> 
            </div>
        </footer>
    </main>

    <!-- Back to Top -->
    <a href="javascript:void(0);" class="back-to-top">
        <i class="bi bi-arrow-up"></i>
    </a>

    <!-- Vendor JS Files -->
    <script src="<?= base_url('admin_assets/js/bootstrap.bundle.min.js'); ?>"></script>
    <script src="<?= base_url('admin_assets/js/main.js'); ?>"></script> 
    <script src="<?= base_url('admin_assets/js/theme.js'); ?>"></script> 



</body> 
</html>
 