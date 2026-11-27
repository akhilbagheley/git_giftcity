<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ONM Project</title>
    <?php $this->load->view('common/dashhead'); ?>
    <style>
        :root {
            --onm-ink: #15324a;
            --onm-muted: #647585;
            --onm-border: #d9e2e8;
            --onm-surface: #ffffff;
            --onm-soft: #eef7f4;
            --onm-accent: #087f6d;
            --onm-accent-dark: #056455;
        }

        .onm-shell {
            min-height: calc(100vh - 120px);
            padding: 20px 0 32px;
            background: linear-gradient(135deg, #f5f8fa 0%, #edf7f3 100%);
        }

        .onm-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 16px;
        }

        .onm-page-header h1 {
            margin: 0;
            color: var(--onm-ink);
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 0;
        }

        .onm-page-header p {
            margin: 4px 0 0;
            color: var(--onm-muted);
            font-size: 14px;
        }

        .onm-workspace {
            display: grid;
            grid-template-columns: 250px minmax(0, 1fr);
            min-height: 590px;
            overflow: hidden;
            border: 1px solid var(--onm-border);
            border-radius: 8px;
            background: var(--onm-surface);
            box-shadow: 0 12px 32px rgba(21, 50, 74, .08);
        }

        .onm-sidebar {
            padding: 20px 14px;
            border-right: 1px solid var(--onm-border);
            background: #f8fafb;
        }

        .onm-sidebar-title {
            margin: 0 10px 14px;
            color: var(--onm-muted);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0;
        }

        .onm-nav {
            display: grid;
            gap: 6px;
        }

        .onm-nav-button {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            min-height: 46px;
            padding: 10px 12px;
            border: 0;
            border-radius: 6px;
            color: #415668;
            background: transparent;
            font-size: 14px;
            font-weight: 600;
            text-align: left;
            cursor: pointer;
        }

        .onm-nav-button i {
            width: 20px;
            color: #718392;
            font-size: 16px;
            text-align: center;
        }

        .onm-nav-button:hover,
        .onm-nav-button.active {
            color: var(--onm-accent-dark);
            background: var(--onm-soft);
        }

        .onm-nav-button.active i {
            color: var(--onm-accent);
        }

        .onm-content {
            min-width: 0;
            padding: 26px 30px;
        }

        .onm-panel {
            display: none;
        }

        .onm-panel.active {
            display: block;
            animation: onmPanelIn .22s ease-out;
        }

        .onm-panel-header {
            margin-bottom: 24px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--onm-border);
        }

        .onm-panel-header h2 {
            margin: 0;
            color: var(--onm-ink);
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0;
        }

        .onm-panel-header p {
            margin: 5px 0 0;
            color: var(--onm-muted);
            font-size: 13px;
        }

        .onm-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px 20px;
        }

        .onm-form-group {
            min-width: 0;
        }

        .onm-form-group.full-width {
            grid-column: 1 / -1;
        }

        .onm-form-group label {
            display: block;
            margin-bottom: 7px;
            color: #30485b;
            font-size: 13px;
            font-weight: 600;
        }

        .onm-form-group .form-control {
            min-height: 42px;
            border-color: #cbd7df;
            border-radius: 5px;
        }

        .onm-form-group textarea.form-control {
            min-height: 96px;
            resize: vertical;
        }

        @keyframes onmPanelIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 767.98px) {
            .onm-shell {
                padding-top: 12px;
            }

            .onm-workspace {
                grid-template-columns: 1fr;
            }

            .onm-sidebar {
                overflow-x: auto;
                border-right: 0;
                border-bottom: 1px solid var(--onm-border);
            }

            .onm-sidebar-title {
                display: none;
            }

            .onm-nav {
                display: flex;
                min-width: max-content;
            }

            .onm-nav-button {
                width: auto;
                white-space: nowrap;
            }

            .onm-content {
                padding: 22px 18px;
            }

            .onm-form-grid {
                grid-template-columns: 1fr;
            }

            .onm-form-group.full-width {
                grid-column: auto;
            }
        }
    </style>
    <link href="<?= base_url('new_assets/css/onm-project.css'); ?>" rel="stylesheet">
</head>

<body class="onm-project-page">
    <?php $this->load->view('common/dashheader'); ?>

    <main class="onm-shell" id="onmProjectPage">
        <div class="container-fluid">
            <header class="onm-page-header">
                <div>
                    <h1>ONM Project</h1>
                    <p>Operations and maintenance project setup</p>
                </div>
                <a href="<?= base_url('master/projects'); ?>" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left mr-1"></i> Project List
                </a>
            </header>

            <div class="onm-workspace" id="onmProjectWorkspace">
                <aside class="onm-sidebar" id="onmProjectSidebar" aria-label="ONM project sections">
                    <p class="onm-sidebar-title">Project Sections</p>
                    <nav class="onm-nav" id="onmProjectNav" role="tablist">
                        <button type="button" class="onm-nav-button active" data-panel="basic-details" role="tab" aria-selected="true">
                            <i class="fas fa-file-alt"></i><span>Basic Details</span>
                        </button>
                        <button type="button" class="onm-nav-button" data-panel="onm-kpi" role="tab" aria-selected="false">
                            <i class="fas fa-chart-line"></i><span>ONM KPI</span>
                        </button>
                        <button type="button" class="onm-nav-button" data-panel="calendar" role="tab" aria-selected="false">
                            <i class="fas fa-calendar-alt"></i><span>Calendar</span>
                        </button>
                        <button type="button" class="onm-nav-button" data-panel="compliance-update" role="tab" aria-selected="false">
                            <i class="fas fa-clipboard-check"></i><span>Compliance Update</span>
                        </button>
                    </nav>
                </aside>

                <section class="onm-content" id="onmProjectContent">
                    <div class="onm-panel active" id="basic-details" role="tabpanel">
                        <div class="onm-panel-header">
                            <h2>Basic Details</h2>
                            <p>Enter the primary identification and operating period of the ONM project.</p>
                        </div>
                        <div class="onm-form-grid">
                            <div class="onm-form-group">
                                <label for="project_name">Project Name</label>
                                <input type="text" class="form-control" id="project_name" name="project_name" placeholder="Enter project name">
                            </div>
                            <div class="onm-form-group">
                                <label for="project_code">Project Code</label>
                                <input type="text" class="form-control" id="project_code" name="project_code" placeholder="Enter project code">
                            </div>
                            <div class="onm-form-group">
                                <label for="department">Department</label>
                                <select class="form-control" id="department" name="department">
                                    <option value="">Select department</option>
                                </select>
                            </div>
                            <div class="onm-form-group">
                                <label for="location">Location</label>
                                <input type="text" class="form-control" id="location" name="location" placeholder="Enter project location">
                            </div>
                            <div class="onm-form-group">
                                <label for="onm_start_date">ONM Start Date</label>
                                <input type="date" class="form-control" id="onm_start_date" name="onm_start_date">
                            </div>
                            <div class="onm-form-group">
                                <label for="onm_end_date">ONM End Date</label>
                                <input type="date" class="form-control" id="onm_end_date" name="onm_end_date">
                            </div>
                            <div class="onm-form-group full-width">
                                <label for="project_description">Project Description</label>
                                <textarea class="form-control" id="project_description" name="project_description" placeholder="Enter project description"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="onm-panel" id="onm-kpi" role="tabpanel">
                        <div class="onm-panel-header">
                            <h2>ONM KPI</h2>
                            <p>Define measurable operations and maintenance performance indicators.</p>
                        </div>
                        <div class="onm-form-grid">
                            <div class="onm-form-group">
                                <label for="kpi_name">KPI Name</label>
                                <input type="text" class="form-control" id="kpi_name" name="kpi_name" placeholder="Enter KPI name">
                            </div>
                            <div class="onm-form-group">
                                <label for="kpi_unit">Measurement Unit</label>
                                <input type="text" class="form-control" id="kpi_unit" name="kpi_unit" placeholder="Percentage, hours, count">
                            </div>
                            <div class="onm-form-group">
                                <label for="kpi_target">Target Value</label>
                                <input type="number" class="form-control" id="kpi_target" name="kpi_target" min="0" step="0.01" placeholder="Enter target">
                            </div>
                            <div class="onm-form-group">
                                <label for="kpi_frequency">Review Frequency</label>
                                <select class="form-control" id="kpi_frequency" name="kpi_frequency">
                                    <option value="">Select frequency</option>
                                    <option value="monthly">Monthly</option>
                                    <option value="quarterly">Quarterly</option>
                                    <option value="yearly">Yearly</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="onm-panel" id="calendar" role="tabpanel">
                        <div class="onm-panel-header">
                            <h2>Calendar</h2>
                            <p>Plan scheduled maintenance and operational activities.</p>
                        </div>
                        <div class="onm-form-grid">
                            <div class="onm-form-group">
                                <label for="activity_name">Activity Name</label>
                                <input type="text" class="form-control" id="activity_name" name="activity_name" placeholder="Enter activity name">
                            </div>
                            <div class="onm-form-group">
                                <label for="activity_date">Planned Date</label>
                                <input type="date" class="form-control" id="activity_date" name="activity_date">
                            </div>
                            <div class="onm-form-group">
                                <label for="activity_frequency">Frequency</label>
                                <select class="form-control" id="activity_frequency" name="activity_frequency">
                                    <option value="">Select frequency</option>
                                    <option value="once">One Time</option>
                                    <option value="weekly">Weekly</option>
                                    <option value="monthly">Monthly</option>
                                    <option value="quarterly">Quarterly</option>
                                </select>
                            </div>
                            <div class="onm-form-group">
                                <label for="responsible_officer">Responsible Officer</label>
                                <input type="text" class="form-control" id="responsible_officer" name="responsible_officer" placeholder="Enter officer name">
                            </div>
                        </div>
                    </div>

                    <div class="onm-panel" id="compliance-update" role="tabpanel">
                        <div class="onm-panel-header">
                            <h2>Compliance Update</h2>
                            <p>Track statutory, contractual and operational compliance requirements.</p>
                        </div>
                        <div class="onm-form-grid">
                            <div class="onm-form-group">
                                <label for="compliance_name">Compliance Name</label>
                                <input type="text" class="form-control" id="compliance_name" name="compliance_name" placeholder="Enter compliance name">
                            </div>
                            <div class="onm-form-group">
                                <label for="compliance_authority">Authority</label>
                                <input type="text" class="form-control" id="compliance_authority" name="compliance_authority" placeholder="Enter authority name">
                            </div>
                            <div class="onm-form-group">
                                <label for="compliance_due_date">Due Date</label>
                                <input type="date" class="form-control" id="compliance_due_date" name="compliance_due_date">
                            </div>
                            <div class="onm-form-group">
                                <label for="compliance_status">Status</label>
                                <select class="form-control" id="compliance_status" name="compliance_status">
                                    <option value="pending">Pending</option>
                                    <option value="in_progress">In Progress</option>
                                    <option value="complied">Complied</option>
                                    <option value="overdue">Overdue</option>
                                </select>
                            </div>
                            <div class="onm-form-group full-width">
                                <label for="compliance_remarks">Remarks</label>
                                <textarea class="form-control" id="compliance_remarks" name="compliance_remarks" placeholder="Enter compliance remarks"></textarea>
                            </div>
                        </div>
                    </div>
                </section>
                <footer class="onm-page-footer">
                    <div class="container-fluid">
                        &copy; <?= date('Y'); ?> GIFT City, Government of Gujarat.
                    </div>
                </footer>
            </div>
        </div>
    </main>
    <?php $this->load->view('common/dashfoot'); ?>
    <script>
        (function() {
            var navButtons = document.querySelectorAll('.onm-nav-button');
            var panels = document.querySelectorAll('.onm-panel');

            navButtons.forEach(function(button) {
                button.addEventListener('click', function() {
                    var targetPanel = button.getAttribute('data-panel');

                    navButtons.forEach(function(navButton) {
                        var isActive = navButton === button;
                        navButton.classList.toggle('active', isActive);
                        navButton.setAttribute('aria-selected', isActive ? 'true' : 'false');
                    });

                    panels.forEach(function(panel) {
                        panel.classList.toggle('active', panel.id === targetPanel);
                    });
                });
            });
        })();
    </script>
</body>

</html>