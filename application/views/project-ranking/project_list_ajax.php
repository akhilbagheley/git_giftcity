<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?= $this->lang->line('ranking_page__title'); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/dashhead'); ?>
</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>

    <main>
        <div class="page-header-view py-2 mb-0">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2><?= $this->lang->line('ranking_page__title'); ?>  </h2>
                    <div class="btn-toolbar">       
                        <a href="<?= base_url('uploads/ranking/Ranking_Methodology.pdf'); ?>"
                            class="btn btn-primary"
                            target="_blank">
                            <i class="fas fa-file-pdf"></i>
                            <span class="btn-text">
                                <?= $this->lang->line('ranking_methodology_btn'); ?> 
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="ranking-view-summary">
            <div class="container-fluid">
                <div class="ranking-table-report custom_scrollbar table-grid-view mobile-table-view">
                    <table class="table table-no-border">
                        <thead class="ranking-main-header">
                            <th>Rank</th>
                            <th>Agency Name</th>
                            <th>Total Projects</th>
                            <th>Total Marks<small class="d-block">(Out of 1000)</small></th>
                            <th>Action</th>
                        </thead>

                        <!-- DATA -->
                        <?php if (!empty($ranking)): ?>
                            <?php foreach ($ranking as $agency): ?>
                                <tbody>
                                    <tr class="agency-item" onclick="toggleAccordion(<?= $agency['executing_agency_id'] ?>)">
                                        <td data-title="Rank">
                                            <div class="td-ranking-vl-tex">
                                                <?php if ($agency['rank'] == 1): ?>
                                                    <?= $agency['rank'] ?> <i class="fas fa-trophy text-warning"></i>
                                                <?php elseif ($agency['rank'] == 2): ?>
                                                    <?= $agency['rank'] ?> <i class="fas fa-medal text-secondary"></i>
                                                <?php elseif ($agency['rank'] == 3): ?>
                                                    <?= $agency['rank'] ?> <i class="fas fa-award text-bronze"></i>
                                                <?php else: ?>
                                                    <?= $agency['rank'] ?> <i class="fas fa-running text-muted"></i>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td data-title="Agency Name">
                                            <span class="td-agency-name-text"><?= htmlspecialchars($agency['agency_name']) ?></span>
                                        </td>
                                        <td data-title="Total Projects">
                                            <span class="td-total-project"><?= $agency['total_projects'] ?></span>
                                        </td>
                                        <td data-title="Total Mark (Out of 1000)">
                                            <span class="td-total-marks"><?= number_format($agency['total_marks_received'], 2) ?></span>
                                        </td>
                                        <td data-title="Action">
                                            <div class="btn-toolbar tooltip-toolbar table-btn-toolbar">
                                                <a data-title="View Component-wise Summary"
                                                    href="javascript:void(0);"
                                                    class="tooltip-text text-btn btn-icon view-more-btn"
                                                    id="btn-<?= $agency['executing_agency_id'] ?>">
                                                    <i class="fas fa-chevron-down"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" class="table-row-accordian">
                                            <!-- Accordion Content -->
                                            <div class="accordion-content" id="accordion-<?= $agency['executing_agency_id'] ?>">
                                                <div class="accordian-card">
                                                    <div class="accordian-header">
                                                        <h2 class="accordian-header-title">Component Wise Summary</h2>
                                                        <div class="btn-toolbar">
                                                            <button
                                                                class="btn btn-info btn-sm"
                                                                onclick="viewAgencyDetails(<?= (int)$agency['executing_agency_id'] ?>)">
                                                                <i class="fas fa-project-diagram"></i>
                                                                <span class="btn-text">View Project Summary</span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="accordian-card-body">
                                                        <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper">
                                                            <table class="table table-bordered text-wrap-table table-striped table-hover summary-table">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Sr.No.</th>
                                                                        <th>Evaluation Component</th>
                                                                        <th>Projects Considered</th>
                                                                        <th>Maximum Marks</th>
                                                                        <th>Marks Received</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                    // Define evaluation components array
                                                                    $evaluationComponents = [
                                                                        ['name' => 'DPR Completed', 'max_marks' => 40, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Technical Sanction Completed', 'max_marks' => 20, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Administrative Sanction Completed', 'max_marks' => 30, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Tender Floated', 'max_marks' => 100, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Technical Evaluation Completed', 'max_marks' => 30, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Financial Evaluation Completed', 'max_marks' => 30, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Financial Sanction Completed', 'max_marks' => 30, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Tender Successful', 'max_marks' => 10, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'LOI Issued', 'max_marks' => 20, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Agreement Signed', 'max_marks' => 20, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Work Order Issued', 'max_marks' => 20, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Design Drawing (Approved)', 'max_marks' => 20, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Project Plan Created and Verified', 'max_marks' => 25, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Physical Progress', 'max_marks' => 250, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Physical Progress Last Updated', 'max_marks' => 50, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Photo Uploaded', 'max_marks' => 20, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => "NOC's Completed", 'max_marks' => 20, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Remarks Updated within 8 Days', 'max_marks' => 25, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Project KML Uploaded', 'max_marks' => 25, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Inspection Status', 'max_marks' => 20, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Show Cause', 'max_marks' => 20, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Invoice Raised & Processed', 'max_marks' => 20, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'UC Uploaded', 'max_marks' => 20, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Field Testing (Uploaded)', 'max_marks' => 20, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Bhumipoojan (Completed)', 'max_marks' => 20, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Lokarpan (Completed)', 'max_marks' => 20, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Manpower & Machinery Updated', 'max_marks' => 25, 'projects_considered' => $agency['total_projects']],
                                                                        ['name' => 'Documents Uploaded', 'max_marks' => 50, 'projects_considered' => $agency['total_projects']],
                                                                    ];

                                                                    // Calculate total max marks
                                                                    $totalMaxMarks = 0;
                                                                    foreach ($evaluationComponents as $component) {
                                                                        $totalMaxMarks += $component['max_marks'];
                                                                    }
                                                                    ?>

                                                                    <?php foreach ($evaluationComponents as $index => $component): ?>
                                                                        <tr>
                                                                            <td data-title="Sr. No."><?= $index + 1 ?></td>
                                                                            <td data-title="Evaluation Component" class="component-name"><?= $component['name'] ?></td>
                                                                            <td data-title="Projects Considered"><?= $component['projects_considered'] ?></td>
                                                                            <td data-title="Maximum Marks"><?= number_format($component['max_marks'], 2) ?></td>
                                                                            <td data-title="Marks Received" class="marks-received">
                                                                                <?php
                                                                                // Map component names to breakdown keys
                                                                                $componentKey = '';
                                                                                switch ($component['name']) {
                                                                                    case 'DPR Completed':
                                                                                        $componentKey = 'dpr';
                                                                                        break;
                                                                                    case 'Technical Sanction Completed':
                                                                                        $componentKey = 'tech_sanction';
                                                                                        break;
                                                                                    case 'Administrative Sanction Completed':
                                                                                        $componentKey = 'admin_sanction';
                                                                                        break;
                                                                                    case 'Tender Floated':
                                                                                        $componentKey = 'tender_floated';
                                                                                        break;
                                                                                    case 'Technical Evaluation Completed':
                                                                                        $componentKey = 'tech_evaluation';
                                                                                        break;
                                                                                    case 'Financial Evaluation Completed':
                                                                                        $componentKey = 'financial_evaluation';
                                                                                        break;
                                                                                    case 'Financial Sanction Completed':
                                                                                        $componentKey = 'financial_sanction';
                                                                                        break;
                                                                                    case 'Tender Successful':
                                                                                        $componentKey = 'tender_successful';
                                                                                        break;
                                                                                    case 'LOI Issued':
                                                                                        $componentKey = 'loi_issued';
                                                                                        break;
                                                                                    case 'Agreement Signed':
                                                                                        $componentKey = 'agreement_signed';
                                                                                        break;
                                                                                    case 'Work Order Issued':
                                                                                        $componentKey = 'work_order_issued';
                                                                                        break;
                                                                                    case 'Design Drawing (Approved)':
                                                                                        $componentKey = 'design_drawing';
                                                                                        break;
                                                                                    case 'Project Plan Created and Verified':
                                                                                        $componentKey = 'ppc';
                                                                                        break;
                                                                                    case 'Physical Progress':
                                                                                        $componentKey = 'physical_progress';
                                                                                        break;
                                                                                    case 'Physical Progress Last Updated':
                                                                                        $componentKey = 'physical_days';
                                                                                        break;
                                                                                    case 'Photo Uploaded':
                                                                                        $componentKey = 'photo_uploaded';
                                                                                        break;
                                                                                    case "NOC's Completed":
                                                                                        $componentKey = 'noc_completed';
                                                                                        break;
                                                                                    case 'Remarks Updated within 8 Days':
                                                                                        $componentKey = 'remarks_updated';
                                                                                        break;
                                                                                    case 'Project KML Uploaded':
                                                                                        $componentKey = 'kml_uploaded';
                                                                                        break;
                                                                                    case 'Inspection Status':
                                                                                        $componentKey = 'inspection';
                                                                                        break;
                                                                                    case 'Show Cause':
                                                                                        $componentKey = 'show_cause';
                                                                                        break;
                                                                                    case 'Invoice Raised & Processed':
                                                                                        $componentKey = 'invoice';
                                                                                        break;
                                                                                    case 'UC Uploaded':
                                                                                        $componentKey = 'uc_uploaded';
                                                                                        break;
                                                                                    case 'Field Testing (Uploaded)':
                                                                                        $componentKey = 'field_testing';
                                                                                        break;
                                                                                    case 'Bhumipoojan (Completed)':
                                                                                        $componentKey = 'bhumipoojan';
                                                                                        break;
                                                                                    case 'Lokarpan (Completed)':
                                                                                        $componentKey = 'lokarpan';
                                                                                        break;
                                                                                    case 'Manpower & Machinery Updated':
                                                                                        $componentKey = 'manpower';
                                                                                        break;
                                                                                    case 'Documents Uploaded':
                                                                                        $componentKey = 'documents';
                                                                                        break;
                                                                                }

                                                                                $marksReceived = isset($agency['breakdown'][$componentKey]) ? $agency['breakdown'][$componentKey] : 0;
                                                                                echo number_format($marksReceived, 2);
                                                                                ?>
                                                                            </td>
                                                                        </tr>
                                                                    <?php endforeach; ?>

                                                                    <!-- Total Row -->
                                                                    <tr class="totally-count-row">
                                                                        <td colspan="2"><b>TOTAL</b></td>
                                                                        <td data-title="Projects Considered"><b><?= $agency['total_projects'] ?></b></td>
                                                                        <td data-title="Maximum Marks"><b><?= number_format($totalMaxMarks, 2) ?></b></td>
                                                                        <td data-title="Marks Received"><b><?= number_format($agency['total_marks_received'], 2) ?></b></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i> No agencies found.
                            </div>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>

    <script>
        $(document).ready(function() {
            let row = $(this).find('.agency-row');
            $('.agency-item').each(function(index) {
                if (index < 3) {
                    // Top 3
                    $(this).addClass('rank-green');
                } else if (index >= 3 && index < 10) {
                    // Next 7 (Rank 4–10)
                    $(this).addClass('rank-yellow');
                } else {
                    // Remaining
                    $(this).addClass('rank-red');
                }
            });
        });
    </script>

    <script>
        function setRankingTableHeight() {
            const windowHeight = $(window).height();
            const $tableContainer = $('.ranking-table-report');
            if (!$tableContainer.length) return;

            const tableOffsetTop = $tableContainer.offset().top;
            // Fixed header (navbar) height
            const headerHeight = $('.navbar').outerHeight() || 0;
            // Extra spacing at bottom
            const bottomSpacing = 20;
            // Calculate available height
            const availableHeight = windowHeight - tableOffsetTop - headerHeight - bottomSpacing;

            $tableContainer.css({
                'max-height': availableHeight + 'px',
                'overflow-y': 'auto'
            });
        }

        $(document).ready(function() {
            const $container = $('.ranking-table-report');
            const $thead = $('.ranking-main-header');

            // Initial height set
            setRankingTableHeight();

            // Sticky header logic (JS-based)
            if ($container.length && $thead.length) {
                $container.on('scroll', function() {
                    const scrollTop = $container.scrollTop();
                    if (scrollTop > 0) {
                        $thead.css({
                            position: 'sticky',
                            top: '0',
                            zIndex: auto,
                            background: '#fff',
                            boxShadow: '0 2px 4px rgba(0,0,0,0.08)'
                        });
                    } else {
                        $thead.css({
                            boxShadow: 'none'
                        });
                    }
                });
            }
        });

        $(window).on('resize', function() {
            setRankingTableHeight();
        });
    </script>

    <script>
        function toggleAccordion(agencyId) {
            const $container = $('.ranking-table-report');
            const $currentAccordion = $('#accordion-' + agencyId);
            const $currentButton = $('#btn-' + agencyId);
            const $currentIcon = $currentButton.find('i');
            const $currentRow = $currentButton.closest('tr.agency-item');

            // If already open → close
            if ($currentAccordion.is(':visible')) {
                $currentAccordion.slideUp(300);
                $currentIcon.removeClass('fa-chevron-up').addClass('fa-chevron-down');
                return;
            }

            // Close all accordions
            $('.accordion-content:visible').slideUp(300);

            // Reset all icons
            $('.view-more-btn i').removeClass('fa-chevron-up').addClass('fa-chevron-down');

            // Open current accordion
            $currentAccordion.slideDown(300, function() {
                // 🔑 SCROLL INSIDE TABLE CONTAINER
                const containerTop = $container.offset().top;
                const rowTop = $currentRow.offset().top;
                const scrollOffset = rowTop - containerTop + $container.scrollTop() - 72;

                $container.animate({
                    scrollTop: scrollOffset
                }, 300);
            });

            // Update icon
            $currentIcon.removeClass('fa-chevron-down').addClass('fa-chevron-up');
        }

        function viewAgencyDetails(agencyId) {
            window.location.href = "<?= base_url('ProjectRankingController/agencyDetails/') ?>" + agencyId;
        }
    </script>
</body>

</html>