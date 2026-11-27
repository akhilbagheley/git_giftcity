<?php if (!empty($projectProgress)): ?>

    <?php
    $todayHeader = date('d/m/y');
    $allGroups   = [];

    // ── Title slide ───────────────────────────────────────────────
    $allGroups[] = [
        'is_title_slide'   => true,
        'is_summary_slide' => false,
        'logo'             => base_url('assets/public/images/GIFT-CITY-LOGO.webp'),
        'main_title'       => 'Gift City Review ',
        'subtitle'         => $filter_report_name,
        'date'             => $filter_report_date,
        'footer_text'      => '',
        'level1' => '',
        'level2' => '',
        'level3' => '',
        'department' => '',
        'agency' => '',
        'district' => '',
        'projects' => [],
    ];

    $summaryRowsPerSlide = 10;

    // ── District summary slides ───────────────────────────────────
    if (!empty($districtSummary)) {
        $chunks = array_chunk($districtSummary, $summaryRowsPerSlide);
        foreach ($chunks as $ci => $chunk) {
            $allGroups[] = [
                'is_title_slide'   => false,
                'is_summary_slide' => true,
                'summary_type'     => 'district',
                'summary_title'    => 'District Wist Summary',
                'summary_page'     => $ci + 1,
                'summary_total'    => count($chunks),
                'summary_page_size' => $summaryRowsPerSlide,
                'summary_rows'     => array_map(fn($r) => (array)$r, $chunk),
                'level1' => '',
                'level2' => '',
                'level3' => '',
                'department' => '',
                'agency' => '',
                'district' => '',
                'projects' => [],
            ];
        }
    }

    // ── Department summary slides ─────────────────────────────────
    if (!empty($departmentSummary)) {
        $chunks = array_chunk($departmentSummary, $summaryRowsPerSlide);
        foreach ($chunks as $ci => $chunk) {
            $allGroups[] = [
                'is_title_slide'   => false,
                'is_summary_slide' => true,
                'summary_type'     => 'department',
                'summary_title'    => 'Department Wise Summary',
                'summary_page'     => $ci + 1,
                'summary_total'    => count($chunks),
                'summary_page_size' => $summaryRowsPerSlide,
                'summary_rows'     => array_map(fn($r) => (array)$r, $chunk),
                'level1' => '',
                'level2' => '',
                'level3' => '',
                'department' => '',
                'agency' => '',
                'district' => '',
                'projects' => [],
            ];
        }
    }

    // ── Agency summary slides ─────────────────────────────────────
    if (!empty($agencySummary)) {
        $chunks = array_chunk($agencySummary, $summaryRowsPerSlide);
        foreach ($chunks as $ci => $chunk) {
            $allGroups[] = [
                'is_title_slide'   => false,
                'is_summary_slide' => true,
                'summary_type'     => 'agency',
                'summary_title'    => 'Agency Wise Summary',
                'summary_page'     => $ci + 1,
                'summary_total'    => count($chunks),
                'summary_page_size' => $summaryRowsPerSlide,
                'summary_rows'     => array_map(fn($r) => (array)$r, $chunk),
                'level1' => '',
                'level2' => '',
                'level3' => '',
                'department' => '',
                'agency' => '',
                'district' => '',
                'projects' => [],
            ];
        }
    }

    // ── Project data slides ───────────────────────────────────────
    foreach ($projectProgress as $grp) {
        $projects = [];
        $sno = 1;
        foreach ($grp['projects'] as $p) {
            $projects[] = [
                'sno'          => $sno++,
                'name'         => !empty($p->project_title_hi) ? $p->project_title_hi : ($p->project_title ?? ''),
                'mantri'       => $p->mantri_approval_date ?? '',
                'budget'       => (function () use ($p) {
                    $types = array_map('trim', explode(',', $p->fund_type ?? ''));
                    $costs = array_map('trim', explode(',', $p->fund_type_cost ?? ''));
                    $lines = [];
                    foreach ($types as $i => $type) {
                        if ($type) {
                            $cost    = $costs[$i] ?? '';
                            $lines[] = $cost !== '' ? $type . ' (' . $cost . ')' : $type;
                        }
                    }
                    return implode('<br>', $lines);
                })(),
                'mantri_cost'  => $p->mantri_sanctioned_amount_in_crore ?? '',
                'aa_cost'      => $p->administrative_sanctioned_amount_in_crore ?? '',
                'wo'           => $p->work_order_issued_date ?? '',
                'completion'   => $p->completionDateAsPerAgreement ?? '',
                'completionD'  => $p->completionDateAsPerAgreementDays ?? '',
                'completionPP' => $p->expectedCompleteionDateAsPerProjectPlan ?? '',
                'completionPPD' => $p->expectedCompleteionDateAsPerProjectPlanDays ?? '',
                'target'       => $p->expectedPhysicalProgress ?? '',
                'actual'       => $p->actualPhysicalProgress ?? '',
                'fin'          => $p->financial_progress_percentage ?? '',
                'remark'       => $p->latest_remark ?? '',
                'remark_by'    => $p->remark_by ?? '',
                'remark_date'  => $p->remark_date ?? '',
                'color'        => $p->row_color ?? 'white',
            ];
        }
        $allGroups[] = [
            'is_title_slide'   => false,
            'is_summary_slide' => false,
            'level1'           => $grp['level1'],
            'level2'           => $grp['level2'],
            'level3'           => $grp['level3'],
            'department'       => $grp['department'],
            'agency'           => $grp['agency'],
            'district'         => $grp['district'],
            'projects'         => $projects,
        ];
    }
    ?>

    <div class="shell">
        <div class="sidebar">
            <div class="sb-head">&#9776; Slides</div>
            <div class="sb-list" id="sbList"></div>
        </div>
        <div class="main" id="departmentWiseTable">
            <div class="topbar">
                <span style="color:#aab0c8;font-size:12px;font-weight:700">Gift CIty Review</span>
                <div class="btn-toolbar">
                    <button class="btn btn-info btn-sm" id="projectMonitoringListZoomBtn">
                        <i class="fa fa-expand" id="projectMonitoringListZoomIcon"></i>
                        <span class="btn-text">Full Screen</span>
                    </button>
                    <button type="button" class="btn btn-warning btn-sm" id="exportPptBtn">
                        <i class="fa fa-file-powerpoint-o"></i>
                        <span class="btn-text">Export PPT</span>
                    </button>
                </div>
                <span class="sc" id="sc">— / —</span>
            </div>
            <div class="canvas">
                <div class="slide" id="slide">
                    <div style="display:flex;align-items:center;justify-content:center;height:100%;color:#9ca3af;font-size:13px">Loading…</div>
                </div>
            </div>
            <div class="foot">
                <span class="foot-meta" id="fmeta">Gift City Review</span>
                <div class="nav-wrap">
                    <button class="nb" id="bPrev" onclick="navSlide(-1)" disabled>&#8249;</button>
                    <button class="nb" id="bNext" onclick="navSlide(1)">&#8250;</button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .rmk-td {
            position: relative;
            max-height: 52px;
            overflow: hidden;
        }

        .rmk-text {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            font-size: 20px;
            line-height: 1.3;
        }

        .rmk-meta {
            color: #555;
            font-size: 7px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .rmk-tooltip {
            display: none;
            position: absolute;
            right: 0;
            top: 0;
            z-index: 999;
            background: #fff;
            border: 1px solid #ccc;
            border-radius: 4px;
            padding: 6px 8px;
            min-width: 220px;
            max-width: 300px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            font-size: 10px;
            line-height: 1.5;
            white-space: normal;
            word-break: break-word;
        }

        .rmk-td:hover .rmk-tooltip {
            display: block;
        }

        .rpt-tbl tbody tr {
            height: 52px;
            max-height: 52px;
        }

        .rpt-tbl tbody td {
            height: 52px;
            max-height: 52px;
            overflow: hidden;
            vertical-align: middle;
        }

        .color-legend {
            display: flex;
            gap: 12px;
            padding: 4px 10px;
            background: #f9f9f9;
            border-top: 1px solid #ddd;
            font-size: 9px;
            flex-shrink: 0;
        }

        .legend-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 2px;
            margin-right: 4px;
            vertical-align: middle;
        }

        /* Style for the cumulative total footer */
        .rpt-tbl tfoot td {
            background-color: #f1f5f9 !important;
            font-weight: 700;
            color: #1e2130;
            border-top: 2px solid #ccc;
        }
    </style>

    <script>
        var LEVEL_LABELS = <?= json_encode($levelLabels) ?>;
        var COLOR_CONFIG = <?= json_encode($colorConfig) ?>;

        (function() {

            var ROWS_PER_PAGE = 4;
            var TODAY = '<?= $todayHeader ?>';
            var RAW = <?= json_encode($allGroups, JSON_UNESCAPED_UNICODE) ?>;
            var SLIDES = [];
            var cur = 0;

            // Utility for safe number parsing
            function pNum(val) {
                var n = parseFloat(val);
                return isNaN(n) ? 0 : n;
            }

            // Utility to format sums cleanly
            function fmt(val, isInt) {
                if (val === 0) return '-';
                return isInt ? Math.round(val) : parseFloat(val).toFixed(2);
            }

            // ── calcRowsPerPage ───────────────────────────────────────
            function calcRowsPerPage() {
                var shell = document.querySelector('.shell');
                var topbar = document.querySelector('.topbar');
                var foot = document.querySelector('.foot');
                if (!shell || !topbar || !foot) return 4;

                var available = shell.offsetHeight - topbar.offsetHeight - foot.offsetHeight -
                    34 - 55 - 24 - 24 - 28; // deptBar, thead, slideFoot, legend, pad

                var rowH = 52;
                var sampleRow = document.querySelector('.rpt-tbl tbody tr');
                if (sampleRow) rowH = sampleRow.offsetHeight || 52;

                return Math.max(1, Math.floor(available / rowH));
            }

            // ── rebuildSlides ─────────────────────────────────────────
            function rebuildSlides() {
                ROWS_PER_PAGE = 4; // Or use calcRowsPerPage() dynamically
                SLIDES = [];

                var currentSumType = null;
                var sumTotals = {};

                RAW.forEach(function(g) {

                    // Title slide
                    if (g.is_title_slide) {
                        SLIDES.push({
                            is_title_slide: true,
                            is_summary_slide: false,
                            logo: g.logo,
                            main_title: g.main_title,
                            subtitle: g.subtitle,
                            date: g.date,
                            footer_text: g.footer_text,
                            level1: '',
                            level2: '',
                            level3: '',
                            page: 0,
                            totalPages: 1,
                            rows: []
                        });
                        return;
                    }

                    // Summary slides
                    if (g.is_summary_slide) {
                        // Reset running totals if we switched summary types (e.g., from district to department)
                        if (currentSumType !== g.summary_type) {
                            currentSumType = g.summary_type;
                            sumTotals = {
                                pc: 0,
                                tc: 0,
                                sc: 0,
                                dc: 0,
                                pp: 0,
                                dpr: 0,
                                tech: 0,
                                ap: 0,
                                tp: 0,
                                wo: 0
                            };
                        }

                        // Accumulate totals for the current chunk
                        g.summary_rows.forEach(function(r) {
                            sumTotals.pc += pNum(r.project_count);
                            sumTotals.tc += pNum(r.total_amount);
                            sumTotals.sc += pNum(r.simhasth_cost);
                            sumTotals.dc += pNum(r.department_cost);
                            sumTotals.pp += pNum(r.pp_cost);
                            sumTotals.dpr += pNum(r.dpr_status);
                            sumTotals.tech += pNum(r.technical_sanction_pending);
                            sumTotals.ap += pNum(r.administrative_pending);
                            sumTotals.tp += pNum(r.tender_pending);
                            sumTotals.wo += pNum(r.work_order_count);
                        });

                        SLIDES.push({
                            is_title_slide: false,
                            is_summary_slide: true,
                            summary_type: g.summary_type,
                            summary_title: g.summary_title,
                            summary_page: g.summary_page,
                            summary_total: g.summary_total,
                            summary_page_size: g.summary_page_size,
                            summary_rows: g.summary_rows,
                            level1: '',
                            level2: '',
                            level3: '',
                            page: g.summary_page - 1,
                            totalPages: g.summary_total,
                            rows: [],
                            totals_so_far: Object.assign({}, sumTotals) // Save snapshot of totals
                        });
                        return;
                    }

                    // Data slides
                    // Reset running total per group block
                    var dataTotals = {
                        mantri: 0,
                        aa: 0
                    };
                    var totalPages = Math.ceil(g.projects.length / ROWS_PER_PAGE);

                    for (var pg = 0; pg < totalPages; pg++) {
                        var chunk = g.projects.slice(pg * ROWS_PER_PAGE, (pg + 1) * ROWS_PER_PAGE);

                        // Accumulate totals for the current chunk
                        chunk.forEach(function(p) {
                            dataTotals.mantri += pNum(p.mantri_cost);
                            dataTotals.aa += pNum(p.aa_cost);
                        });

                        SLIDES.push({
                            is_title_slide: false,
                            is_summary_slide: false,
                            level1: g.level1,
                            level2: g.level2,
                            level3: g.level3,
                            department: g.department,
                            agency: g.agency,
                            district: g.district,
                            page: pg,
                            totalPages: totalPages,
                            rows: chunk,
                            totals_so_far: Object.assign({}, dataTotals) // Save snapshot
                        });
                    }
                });

                buildThumbs();
                goTo(Math.min(cur, SLIDES.length - 1));
            }
            // ── Export PPT ────────────────────────────────────────────────
            document.getElementById('exportPptBtn').addEventListener('click', function(e) {
                exportPptReport(e.currentTarget);
            });

            function exportPptReport(btn) {
                btn.disabled = true;
                var originalHtml = btn.innerHTML;
                btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Exporting…';

                // Hidden iframe = download happens with no empty tab, binary untouched
                var iframeName = 'pptxDl_' + Date.now();
                var iframe = document.createElement('iframe');
                iframe.name = iframeName;
                iframe.style.display = 'none';
                document.body.appendChild(iframe);

                var form = document.createElement('form');
                form.method = 'POST';
                form.action = '<?= base_url('PMISReport/UrbanSimhasthReview/ExportPptDirect') ?>';
                form.target = iframeName;

                var filters = filterData();
                Object.keys(filters).forEach(function(key) {
                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = key;
                    input.value = Array.isArray(filters[key]) ? filters[key].join(',') : (filters[key] ?? '');
                    form.appendChild(input);
                });

                var csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '<?= $this->security->get_csrf_token_name() ?>';
                csrf.value = '<?= $this->security->get_csrf_hash() ?>';
                form.appendChild(csrf);

                document.body.appendChild(form);
                form.submit();

                setTimeout(function() {
                    document.body.removeChild(form);
                    document.body.removeChild(iframe);
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                }, 4000);
            }


            // ── buildThumbs ───────────────────────────────────────────
            function buildThumbs() {
                var list = document.getElementById('sbList');
                list.innerHTML = '';
                SLIDES.forEach(function(s, i) {
                    var d = document.createElement('div');
                    d.className = 'thumb' + (i === 0 ? ' active' : '');
                    d.setAttribute('data-i', i);

                    if (s.is_title_slide) {
                        d.innerHTML =
                            '<div class="th-num">Slide 1</div>' +
                            '<div class="th-dept" style="color:#f7a600;">Title Slide</div>' +
                            '<div class="th-row"><span>' + (s.main_title || 'Gift City Review') + '</span></div>';

                    } else if (s.is_summary_slide) {
                        d.innerHTML =
                            '<div class="th-num">Slide ' + (i + 1) + '</div>' +
                            '<div class="th-dept" style="color:#007bff;">' + s.summary_title + '</div>' +
                            '<div class="th-row"><span>Rows</span><span>' + s.summary_rows.length + '</span></div>' +
                            (s.summary_total > 1 ? '<div class="th-page">Page ' + s.summary_page + ' of ' + s.summary_total + '</div>' : '');

                    } else {
                        d.innerHTML =
                            '<div class="th-num">Slide ' + (i + 1) + '</div>' +
                            '<div class="th-row"><span>' + LEVEL_LABELS[0] + '</span><span>' + s.level1 + '</span></div>' +
                            '<div class="th-row"><span>' + LEVEL_LABELS[1] + '</span><span>' + s.level2 + '</span></div>' +
                            '<div class="th-row"><span>' + LEVEL_LABELS[2] + '</span><span>' + s.level3 + '</span></div>' +
                            '<div class="th-row"><span>Rows</span><span>' + s.rows.length + '</span></div>' +
                            (s.totalPages > 1 ? '<div class="th-page">Page ' + (s.page + 1) + ' of ' + s.totalPages + '</div>' : '');
                    }

                    d.onclick = function() {
                        goTo(i);
                    };
                    list.appendChild(d);
                });
            }

            // ── goTo ──────────────────────────────────────────────────
            function goTo(i) {
                cur = i;

                // FIX 1: Match against the explicit data-i attribute instead of loop index 'j'
                document.querySelectorAll('.thumb').forEach(function(el) {
                    var thumbIndex = parseInt(el.getAttribute('data-i'), 10);
                    el.classList.toggle('active', thumbIndex === i);
                });

                var a = document.querySelector('.thumb[data-i="' + i + '"]');
                if (a) a.scrollIntoView({
                    block: 'nearest',
                    behavior: 'smooth'
                });

                var s = SLIDES[i];
                if (!s) return; // Safety check if index is out of bounds

                // FIX 2: Make the counter and navigation buttons filter-aware
                // This gathers only the thumbnails currently visible to the user
                var visibleThumbs = Array.from(document.querySelectorAll('.thumb')).filter(function(el) {
                    return el.offsetWidth > 0 || el.offsetHeight > 0; // Standard check for visibility
                });

                if (visibleThumbs.length > 0) {
                    var visibleIndex = visibleThumbs.findIndex(function(el) {
                        return parseInt(el.getAttribute('data-i'), 10) === i;
                    });

                    if (visibleIndex !== -1) {
                        document.getElementById('sc').textContent = (visibleIndex + 1) + ' / ' + visibleThumbs.length;
                        document.getElementById('bPrev').disabled = (visibleIndex === 0);
                        document.getElementById('bNext').disabled = (visibleIndex === visibleThumbs.length - 1);
                    }
                } else {
                    // Fallback to default state if no active filtering is hiding DOM elements
                    document.getElementById('sc').textContent = (i + 1) + ' / ' + SLIDES.length;
                    document.getElementById('bPrev').disabled = (i === 0);
                    document.getElementById('bNext').disabled = (i === SLIDES.length - 1);
                }

                document.getElementById('fmeta').textContent = s.is_title_slide ?
                    'Gift City' :
                    s.is_summary_slide ?
                    s.summary_title :
                    (s.level1 + ' · ' + s.level2);

                render(s, i);
            }

            window.navSlide = function(dir) {
                goTo(Math.max(0, Math.min(SLIDES.length - 1, cur + dir)));
            };

            // ── render ────────────────────────────────────────────────
            function render(s, idx) {

                // ── Title ─────────────────────────────────────────────
                if (s.is_title_slide) {
                    document.getElementById('slide').innerHTML =
                        '<div class="slide-body" style="background:#FCD667;height:100%;display:flex;flex-direction:column;justify-content:center;align-items:center;padding:40px;box-sizing:border-box;position:relative;">' +
                        '<div style="margin-bottom:25px;"><img src="' + s.logo + '" style="height:140px;width:auto;object-fit:contain;"></div>' +
                        '<div style="font-size:56px;font-weight:800;color:#000;margin-bottom:15px;font-family:\'Mangal\',\'Utsaah\',Arial;">' + (s.main_title || 'Gift City Review') + '</div>' +
                        '<div style="font-size:44px;font-weight:700;color:#111;margin-bottom:30px;font-family:\'Mangal\',\'Utsaah\',Arial;">' + (s.subtitle || '') + '</div>' +
                        '<div style="font-size:36px;font-weight:700;color:#222;margin-bottom:50px;">' + (s.date || '') + '</div>' +
                        '<div style="background:#fff;border:3px solid #000;padding:18px 80px;min-width:60%;text-align:center;">' +
                        '<span style="font-size:38px;font-weight:800;color:#000;font-family:\'Mangal\',\'Utsaah\',Arial;">' + (s.footer_text || '') + '</span>' +
                        '</div>' +
                        '<div style="position:absolute;bottom:20px;right:30px;font-size:14px;color:#555;">Slide ' + (idx + 1) + ' / ' + SLIDES.length + '</div>' +
                        '</div>';
                    return;
                }

                function clearZero(val) {
                    if (val == 0 || val == 0.00 || val == '') return '';
                    return val;
                }

                // ── Summary ───────────────────────────────────────────
                if (s.is_summary_slide) {
                    var thead = '';
                    var tbody = '';
                    var tfoot = '';
                    var pageLabel = s.summary_total > 1 ? 'Page ' + s.summary_page + ' of ' + s.summary_total : '';
                    var startIndex = (s.summary_page - 1) * s.summary_page_size;

                    var sharedHeadCols =
                        '<th>सिंहस्थ</th><th>विभागीय</th><th>पीपीपी मोड/अन्य</th>' +
                        '<th>डीपीआर प्रक्रियाधीन</th><th>तकनीकी स्वीकृति  प्रक्रियाधीन </th><th>प्रशासकीय स्वीकृति प्रक्रियाधीन</th><th>निविदा प्रक्रियाधीन</th><th>कार्य प्रारंभ</th>';

                    if (s.summary_type === 'district') {
                        thead = '<tr><th rowspan="2">क्र.</th><th rowspan="2">जिला</th><th rowspan="2">संख्या</th><th rowspan="2">लागत</th><th colspan="3">मद (Cr.)</th><th colspan="5">अद्यतन स्थिति (Projects)</th></tr>' +
                            '<tr>' + sharedHeadCols + '</tr>';
                        s.summary_rows.forEach(function(r, i) {
                            tbody += '<tr><td>' + (startIndex + i + 1) + '</td><td style="text-align:left">' + (r.district || '') + '</td><td>' + (clearZero(r.project_count)) + '</td><td>' + (clearZero(r.total_amount)) + '</td><td>' + (clearZero(r.simhasth_cost)) + '</td><td>' + (clearZero(r.department_cost)) + '</td><td>' + (clearZero(r.pp_cost)) + '</td><td>' + (clearZero(r.dpr_status)) + '</td><td>' + (clearZero(r.technical_sanction_pending)) + '</td><td>' + (clearZero(r.administrative_pending)) + '</td><td>' + (clearZero(r.tender_pending)) + '</td><td>' + (clearZero(r.work_order_count)) + '</td></tr>';
                        });
                        tfoot = '<tr><td colspan="2" style="text-align:right">Total :</td>';
                    } else if (s.summary_type === 'department') {
                        thead = '<tr><th rowspan="2">क्र.</th><th rowspan="2">विभाग</th><th rowspan="2">संख्या</th><th rowspan="2">लागत</th><th colspan="3">मद (Cr.)</th><th colspan="5">अद्यतन स्थिति (Projects)</th></tr>' +
                            '<tr>' + sharedHeadCols + '</tr>';
                        s.summary_rows.forEach(function(r, i) {
                            tbody += '<tr><td>' + (startIndex + i + 1) + '</td><td style="text-align:left">' + (r.department || '') + '</td><td>' + (clearZero(r.project_count)) + '</td><td>' + (clearZero(r.total_amount)) + '</td><td>' + (clearZero(r.simhasth_cost)) + '</td><td>' + (clearZero(r.department_cost)) + '</td><td>' + (clearZero(r.pp_cost)) + '</td><td>' + (clearZero(r.dpr_status)) + '</td><td>' + (clearZero(r.technical_sanction_pending)) + '</td><td>' + (clearZero(r.administrative_pending)) + '</td><td>' + (clearZero(r.tender_pending)) + '</td><td>' + (clearZero(r.work_order_count)) + '</td></tr>';
                        });
                        tfoot = '<tr><td colspan="2" style="text-align:right">Total :</td>';
                    } else if (s.summary_type === 'agency') {
                        thead = '<tr><th rowspan="2">क्र.</th><th rowspan="2">विभाग</th><th rowspan="2">एजेंसी</th><th rowspan="2">संख्या</th><th rowspan="2">लागत</th><th colspan="3">मद (Cr.)</th><th colspan="5">अद्यतन स्थिति (Projects)</th></tr>' +
                            '<tr>' + sharedHeadCols + '</tr>';
                        s.summary_rows.forEach(function(r, i) {
                            tbody += '<tr><td>' + (startIndex + i + 1) + '</td><td style="text-align:left">' + (r.department || '') + '</td><td style="text-align:left">' + (r.agency || '') + '</td><td>' + (clearZero(r.project_count)) + '</td><td>' + (clearZero(r.total_amount)) + '</td><td>' + (clearZero(r.simhasth_cost)) + '</td><td>' + (clearZero(r.department_cost)) + '</td><td>' + (clearZero(r.pp_cost)) + '</td><td>' + (clearZero(r.dpr_status)) + '</td><td>' + (clearZero(r.technical_sanction_pending)) + '</td><td>' + (clearZero(r.administrative_pending)) + '</td><td>' + (clearZero(r.tender_pending)) + '</td><td>' + (clearZero(r.work_order_count)) + '</td></tr>';
                        });
                        tfoot = '<tr><td colspan="3" style="text-align:right">Total :</td>';
                    }

                    // Build Summary Footer
                    tfoot += '<td>' + fmt(s.totals_so_far.pc, true) + '</td>' +
                        '<td>' + fmt(s.totals_so_far.tc) + '</td>' +
                        '<td>' + fmt(s.totals_so_far.sc) + '</td>' +
                        '<td>' + fmt(s.totals_so_far.dc) + '</td>' +
                        '<td>' + fmt(s.totals_so_far.pp) + '</td>' +
                        '<td>' + fmt(s.totals_so_far.dpr, true) + '</td>' +
                        '<td>' + fmt(s.totals_so_far.tech, true) + '</td>' +
                        '<td>' + fmt(s.totals_so_far.ap, true) + '</td>' +
                        '<td>' + fmt(s.totals_so_far.tp, true) + '</td>' +
                        '<td>' + fmt(s.totals_so_far.wo, true) + '</td></tr>';

                    document.getElementById('slide').innerHTML =
                        '<div class="slide-body">' +
                        '<div class="dept-bar" style="background:#1e2130;">' +
                        '<div class="dept-bar-cell" style="color:#fff;grid-column:1/4;font-size:16px;font-weight:700;">' +
                        s.summary_title + (s.summary_total > 1 ? ' &nbsp;|&nbsp; Page ' + s.summary_page + ' of ' + s.summary_total : '') +
                        '</div>' +
                        '</div>' +
                        '<div class="rpt-wrap"><table class="rpt-tbl" style="font-size:11px;">' +
                        '<thead>' + thead + '</thead>' +
                        '<tbody>' + tbody + '</tbody>' +
                        '<tfoot>' + tfoot + '</tfoot>' +
                        '</table></div>' +
                        '<div class="slide-foot">' +
                        '<span class="slide-foot-txt">Gift City &nbsp;·&nbsp; ' + s.summary_title + '</span>' +
                        '<span class="slide-foot-txt">' + pageLabel + '&nbsp;&nbsp;Slide ' + (idx + 1) + ' / ' + SLIDES.length + '</span>' +
                        '</div>' +
                        '</div>';
                    return;
                }

                // ── Data slide ────────────────────────────────────────
                var rows = '';
                s.rows.forEach(function(p) {
                    var rowBg = 'background:#fff;';
                    if (p.color === 'green') rowBg = 'background:#d4edda;';
                    if (p.color === 'yellow') rowBg = 'background:#fff3cd;';
                    if (p.color === 'red') rowBg = 'background:#f8d7da;';

                    function cleanCost(val) {
                        if (!val || val === '0' || val === '0.00' || parseFloat(val) === 0) return '';
                        return val + 'Cr.';
                    }

                    function cleanPct(val) {
                        if (!val || val === '0' || val === '0.00' || parseFloat(val) === 0) return '';
                        return val + '%';
                    }

                    function cleanDaysAgreement(completion, completionD) {
                        return completion ?
                            '<small>As Per Agreement:</small><br>' +
                            completion +
                            '<br>(' + completionD + ' Days)' :
                            '';
                    }

                    function cleanDaysProjectePlan(completion, completionD) {
                        return completion ?
                            '<small>As Per Project Plan:</small><br>' +
                            completion +
                            '<br>(' + completionD + ' Days)' :
                            '';
                    }

                    rows +=
                        '<tr style="' + rowBg + '">' +
                        '<td style="' + rowBg + '">' + p.sno + '</td>' +
                        '<td class="tc" style="' + rowBg + '">' + (p.name || '') + '</td>' +
                        '<td class="td-date" style="' + rowBg + '">' + (p.mantri || '-') + '</td>' +
                        '<td style="' + rowBg + '">' + (p.budget || '-') + '</td>' +
                        '<td style="' + rowBg + '">' + cleanCost(p.mantri_cost) + '</td>' +
                        '<td style="' + rowBg + '">' + cleanCost(p.aa_cost) + '</td>' +
                        '<td class="td-date" style="' + rowBg + '">' + (p.wo || '-') + '</td>' +
                        '<td class="td-date" style="' + rowBg + '">' +
                        '<div>' + cleanDaysAgreement(p.completion, p.completionD) + '</div>' +
                        '<div>' + cleanDaysProjectePlan(p.completionPP, p.completionPPD) + '</div>' +
                        '</td>' +
                        '<td style="' + rowBg + '">' + cleanPct(p.target) + '</td>' +
                        '<td style="' + rowBg + '">' + cleanPct(p.actual) + '</td>' +
                        '<td style="' + rowBg + '">' + cleanPct(p.fin) + '</td>' +
                        '<td class="rmk-td" style="' + rowBg + 'position:relative;">' +
                        '<div class="rmk-text">' + (p.remark || '-') + '</div>' +
                        '<div class="rmk-meta">' +
                        (p.remark_by ? 'By: ' + p.remark_by + ' ' : '') +
                        (p.remark_date ? '| ' + p.remark_date : '') +
                        '</div>' +
                        (p.remark ? '<div class="rmk-tooltip"><div style="font-weight:700;margin-bottom:4px">Remark</div><div>' + p.remark + '</div>' + (p.remark_by ? '<div style="margin-top:4px;color:#777">By: ' + p.remark_by + '</div>' : '') + (p.remark_date ? '<div style="color:#777">On: ' + p.remark_date + '</div>' : '') + '</div>' : '') +
                        '</td>' +
                        '</tr>';
                });

                var pageLabel = s.totalPages > 1 ? 'Page ' + (s.page + 1) + ' of ' + s.totalPages : '';

                // Build Data Footer
                var dataFoot = '<tr><td colspan="4" style="text-align:right">Total :</td>' +
                    '<td>' + fmt(s.totals_so_far.mantri) + '</td>' +
                    '<td>' + fmt(s.totals_so_far.aa) + '</td>' +
                    '<td colspan="6"></td></tr>';

                document.getElementById('slide').innerHTML =
                    '<div class="slide-body">' +
                    '<div class="dept-bar">' +
                    '<div class="dept-bar-cell"><span style="font-weight:400">' + LEVEL_LABELS[0] + ' : </span><span style="font-weight:700">' + s.level1 + '</span></div>' +
                    '<div class="dept-bar-cell"><span style="font-weight:400">' + LEVEL_LABELS[1] + ' : </span><span style="font-weight:700">' + s.level2 + '</span></div>' +
                    '<div class="dept-bar-cell"><span style="font-weight:400">' + LEVEL_LABELS[2] + ' : </span><span style="font-weight:700">' + s.level3 + '</span></div>' +
                    '</div>' +
                    '<div class="rpt-wrap"><table class="rpt-tbl"><thead><tr>' +
                    '<th style="width:28px">स.<br>क्र.</th>' +
                    '<th style="width:300px">कार्य का नाम</th>' +
                    '<th style="width:52px">मंत्री मंडलीय समिति द्वारा अनुशंसित</th>' +
                    '<th style="width:70px">बजट प्रावधान</th>' +
                    '<th style="width:56px">मंत्री मंडलीय समिति द्वारा अनुशंसित लागत (करोड़)</th>' +
                    '<th style="width:65px">AA Cost (करोड़)</th>' +
                    '<th style="width:52px">कार्यादेश दिनांक</th>' +
                    '<th style="width:56px">कार्य पूर्णता की दिनांक</th>' +
                    '<th style="width:56px">दिनांक ' + TODAY + ' तक लक्षित भौतिक प्रगति</th>' +
                    '<th style="width:56px">दिनांक ' + TODAY + ' तक प्राप्त भौतिक प्रगति</th>' +
                    '<th style="width:52px">वित्तीय प्रगति</th>' +
                    '<th style="width:200px">रिमार्क</th>' +
                    '</tr></thead>' +
                    '<tbody>' + rows + '</tbody>' +
                    // '<tfoot>' + dataFoot + '</tfoot>' +
                    '</table></div>' +
                    '<div class="slide-foot">' +
                    '<span class="slide-foot-txt">Gift City &nbsp;·&nbsp; ' + s.level1 + '</span>' +
                    '<span class="slide-foot-txt">' + pageLabel + '&nbsp;&nbsp;Slide ' + (idx + 1) + ' / ' + SLIDES.length + '</span>' +
                    '</div></div>';
            }

            document.addEventListener('keydown', function(e) {
                if (e.key === 'ArrowRight' || e.key === 'ArrowDown') navSlide(1);
                if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') navSlide(-1);
            });

            var resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(rebuildSlides, 200);
            });

            requestAnimationFrame(function() {
                requestAnimationFrame(function() {
                    rebuildSlides();
                });
            });

        })();
    </script>

<?php endif; ?>