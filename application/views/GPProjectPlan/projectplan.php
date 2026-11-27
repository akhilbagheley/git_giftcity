<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Project Plan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>

    <style>
        .heatmap-wrap {
            overflow-x: auto;
            border: 1px solid #e4dfd0;
            border-radius: 8px;
        }

        .heatmap-table {
            border-collapse: collapse;
            font-size: 12px;
            white-space: nowrap;
        }

        .heatmap-table th,
        .heatmap-table td {
            border: 1px solid #f0ede3;
            padding: 0;
            text-align: center;
        }

        .heatmap-table thead th {
            position: sticky;
            top: 0;
            background: #16233d;
            color: #fff;
            font-weight: 500;
            font-size: 11px;
            padding: 8px 6px;
            z-index: 3;
        }

        .heatmap-row-label {
            position: sticky;
            left: 0;
            background: #fff;
            z-index: 2;
            text-align: left !important;
            padding: 6px 12px !important;
            font-weight: 500;
            min-width: 220px;
            max-width: 220px;
            overflow: hidden;
            text-overflow: ellipsis;
            border-right: 2px solid #e4dfd0 !important;
        }

        .heatmap-row-label.sub {
            padding-left: 28px !important;
            font-weight: 400;
            color: #64738c;
            font-size: 11.5px;
        }

        thead .heatmap-row-label {
            background: #16233d;
            color: #fff;
            z-index: 4;
        }

        .heatmap-cell {
            width: 42px;
            height: 34px;
            font-family: "IBM Plex Mono", monospace;
            font-size: 10.5px;
            font-weight: 600;
            cursor: default;
            transition: transform 0.1s ease;
            position: relative;
        }

        .heatmap-cell:hover {
            outline: 2px solid #16233d;
            outline-offset: -2px;
            z-index: 1;
            transform: scale(1.08);
        }

        .heatmap-cell[data-status="on_time"] {
            background: rgba(14, 124, 107, var(--opacity, 0.15));
            color: #0E7C6B;
        }

        .heatmap-cell[data-status="at_risk"] {
            background: rgba(201, 138, 46, var(--opacity, 0.15));
            color: #C98A2E;
        }

        .heatmap-cell[data-status="delayed"] {
            background: rgba(188, 71, 73, var(--opacity, 0.15));
            color: #BC4749;
        }

        .heatmap-cell[data-status="future"] {
            background: #f7f5ef;
            color: #b7b0a0;
        }

        .heatmap-cell[data-status="completed"] {
            background: rgba(46, 134, 171, 0.85);
            color: #fff;
        }

        .heatmap-legend {
            display: flex;
            gap: 18px;
            padding: 10px 14px;
            font-size: 12px;
            color: #64738c;
            align-items: center;
            flex-wrap: wrap;
        }

        .heatmap-legend .swatch {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 3px;
            margin-right: 5px;
            vertical-align: middle;
        }

        .heatmap-cell.overlap::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: #6E5AA0;
            /* purple = overlap marker, distinct from status colors */
        }

        .heatmap-cell.overlap::after {
            content: '';
            position: absolute;
            top: 2px;
            right: 2px;
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #6E5AA0;
        }

        .heatmap-total-row td {
            position: sticky;
            bottom: 0;
            background: #16233d !important;
            color: #fff !important;
            font-weight: 700;
            border-top: 2px solid #0E7C6B;
            z-index: 2;
        }

        .heatmap-total-row .heatmap-row-label {
            background: #16233d !important;
            color: #fff !important;
            z-index: 4;
        }

        .heatmap-total-cell {
            background: rgba(14, 124, 107, var(--opacity, 0.3)) !important;
        }

        .heatmap-legend .overlap-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #6E5AA0;
            margin-right: 5px;
            vertical-align: middle;
        }

        .heatmap-cell {
            padding: 0 !important;
        }

        .heatmap-cell-split {
            display: flex;
            flex-direction: column;
            height: 100%;
            width: 100%;
        }

        .heatmap-cell-split .exp-half,
        .heatmap-cell-split .act-half {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            line-height: 1;
        }

        .heatmap-cell-split .exp-half {
            background: rgba(100, 115, 140, 0.12);
            /* neutral grey-blue for expected */
            color: #64738c;
            border-bottom: 1px solid rgba(255, 255, 255, 0.6);
        }

        .heatmap-cell-split .act-half {
            /* background/color set inline per-cell based on status */
        }

        .heatmap-total-row .exp-half {
            background: rgba(255, 255, 255, 0.15);
            color: #cdd6e6;
        }

        .heatmap-total-row .act-half {
            color: #fff;
        }

        .heatmap-legend .half-swatch {
            display: inline-flex;
            flex-direction: column;
            width: 14px;
            height: 14px;
            border-radius: 2px;
            overflow: hidden;
            margin-right: 5px;
            vertical-align: middle;
        }

        .heatmap-legend .half-swatch span {
            flex: 1;
        }
    </style>
    <style>
        .task-item {
            margin-bottom: 10px;
        }

        .task-card {
            background: #fff;
            border: 1px solid #e4dfd0;
            border-radius: 12px;
            box-shadow: 0 1px 2px rgba(22, 35, 61, .04), 0 4px 14px -6px rgba(22, 35, 61, .1);
            overflow: hidden;
            transition: box-shadow .2s ease, transform .2s ease;
            position: relative;
        }

        .task-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--accent, #999);
        }

        .task-card:hover {
            box-shadow: 0 4px 16px -4px rgba(22, 35, 61, .16);
        }

        .task-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px 12px 20px;
            cursor: pointer;
            user-select: none;
        }

        .task-header .toggle-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            background: #f7f5ef;
            color: #64738c;
            font-size: 13px;
            font-weight: 700;
            transition: transform .2s ease;
        }

        .task-header.open .toggle-icon {
            transform: rotate(45deg);
            background: var(--accent, #999);
            color: #fff;
        }

        .task-header-main {
            flex: 1;
            min-width: 0;
        }

        .task-header-title {
            font-weight: 600;
            font-size: 14px;
            color: #16233d;
        }

        .task-header-title small {
            color: #64738c;
            font-weight: 500;
            margin-left: 4px;
        }

        .task-header-dates {
            font-size: 11.5px;
            color: #64738c;
            margin-top: 2px;
        }

        .task-header-side {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .task-pct {
            font-family: monospace;
            font-weight: 700;
            font-size: 15px;
            min-width: 48px;
            text-align: right;
        }

        .status-chip {
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: .03em;
            padding: 3px 20px;
            margin: 0 16px;
            border-radius: 999px;
            white-space: nowrap;
            background: color-mix(in srgb, var(--accent) 14%, white);
            color: var(--accent);
        }

        .mini-bar {
            width: 100px;
            height: 7px;
            border-radius: 999px;
            background: #eee9dc;
            overflow: hidden;
        }

        .mini-bar>span {
            display: block;
            height: 100%;
            border-radius: 999px;
            background: var(--accent, #999);
            transition: width .8s cubic-bezier(.2, .7, .2, 1);
        }

        .task-content {
            padding: 0 16px 14px 20px;
            border-top: 1px dashed #eee9dc;
        }

        .activity-list {
            list-style: none;
            margin: 10px 0 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .activity-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            background: #fbfaf6;
            border-radius: 8px;
            border-left: 3px solid var(--a-accent, #999);
        }

        .activity-row-main {
            flex: 1;
            min-width: 0;
        }

        .activity-row-title {
            font-size: 12.5px;
            font-weight: 500;
            color: #223256;
        }

        .activity-row-dates {
            font-size: 10.5px;
            color: #8a94a6;
            margin-top: 1px;
        }

        .activity-row-pct {
            font-family: monospace;
            font-weight: 600;
            font-size: 12px;
            min-width: 40px;
            text-align: right;
        }

        .activity-mini-bar {
            width: 70px;
            height: 5px;
            border-radius: 999px;
            background: #eee9dc;
            overflow: hidden;
        }

        .activity-mini-bar>span {
            display: block;
            height: 100%;
            border-radius: 999px;
            background: var(--a-accent, #999);
            transition: width .8s ease;
        }
    </style>


</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main class="simhasht-fund-summary-page">
        <div class="page-header-view py-2 mb-3">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>Project Plan</h2>
                </div>

            </div>

        </div>


        <div class="container-fluid">


            <div>



                <div class="page-header-view py-2 mb-3">
                    <div class="container-fluid">
                        <div class="page-top-title page-header m-0">
                            <?php //print_data($title); ?>
                            <h2><?= isset($title[0]->project_title) ? $title[0]->project_title : ''; ?></h2>
                        </div>
                    </div>
                </div>


                <!-- ================= UNIFIED PROGRESS CHART (Overall Project + per-task via dropdown) ================= -->



                <div class="review-remark-card mb-2">
                    <div class="page-top-title page-header m-2">
                        <h2>Progress Graph</h2>
                    </div>
                    <div class="d-flex justify-content-between gap-3">

                        <div class="review-field w-25">
                            <div class="multiple-selection-dropdown">
                                <label class="font-weight-bold">Day/Week/Month </label>
                                <select name="graph_type" class="form-control project_select" id="graph_type">
                                    <option value="day">Day Wise</option>
                                    <option value="week">Week Wise</option>
                                    <option value="month">Month Wise</option>
                                </select>
                            </div>
                        </div>
                        <div class="review-field w-25">
                            <div class="panel-head">
                                <label class="font-weight-bold"> Overall Task/ Actvities</label>
                                <select id="progressSelect" class="form-control" style="max-width:340px;">
                                    <option value="__overall__">📊 Overall Project</option>
                                </select>
                            </div>
                        </div>

                        <div class="cm-dashboard-layout w-25">
                            <div class="cm_data_filter">
                                <label class="font-weight-bold d-block text-center">Graph TimeLine</label>
                                <div class="switches-container switcher_btn_filter">
                                    <input type="radio" id="switch1" value="Present" name="switchGroup1">
                                    <input type="radio" id="switch2" value="All" name="switchGroup1" checked>
                                    <input type="radio" id="switch3" value="Future" name="switchGroup1">

                                    <label for="switch1">Present</label>
                                    <label for="switch2">All</label>
                                    <label for="switch3">Future</label>

                                    <div class="switch-wrapper">
                                        <div class="switch">
                                            <div>Present</div>
                                            <div>All</div>
                                            <div>Future</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>


                    <div class="panel" style="margin-top: 24px;">
                        <div class="panel-title">Progress Graph</div>

                        <div style="position:relative; height:340px;">
                            <canvas id="unifiedProgressChart"></canvas>
                        </div>
                    </div>
                </div>

                <script>
                    (function() {
                        function ensureChartJs(callback) {
                            if (window._chartJsReady) {
                                callback();
                                return;
                            }
                            if (window._chartJsLoading) {
                                window._chartJsLoadCallbacks = window._chartJsLoadCallbacks || [];
                                window._chartJsLoadCallbacks.push(callback);
                                return;
                            }
                            window._chartJsLoading = true;
                            window._chartJsLoadCallbacks = [callback];
                            const s = document.createElement('script');
                            s.src = "https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js";
                            s.onload = function() {
                                window._chartJsReady = true;
                                window._chartJsLoading = false;
                                window._chartJsLoadCallbacks.forEach(cb => cb());
                                window._chartJsLoadCallbacks = [];
                            };
                            document.head.appendChild(s);
                        }

                        ensureChartJs(function() {
                            initUnifiedChart();
                        });

                        function initUnifiedChart() {
                            const OVERALL = <?= json_encode($chart ?? []); ?>;
                            const TASK_PROGRESS_CHARTS = <?= json_encode($taskProgressCharts ?? []); ?>;

                            const select = document.getElementById('progressSelect');
                            <?php
                            function flattenTaskOptionsUnified($tasks, $level = 0)
                            {
                                $options = [];
                                foreach ($tasks as $t) {
                                    $options[] = ['id' => $t['project_task_id'], 'title' => str_repeat('— ', $level) . $t['task_title']];
                                    if (!empty($t['sub_tasks'])) {
                                        $options = array_merge($options, flattenTaskOptionsUnified($t['sub_tasks'], $level + 1));
                                    }
                                }
                                return $options;
                            }
                            $flatOptionsUnified = flattenTaskOptionsUnified($taskTree ?? []);
                            ?>
                            const TASK_OPTIONS = <?= json_encode($flatOptionsUnified); ?>;

                            TASK_OPTIONS.forEach(opt => {
                                const el = document.createElement('option');
                                el.value = opt.id;
                                el.textContent = opt.title;
                                select.appendChild(el);
                            });

                            let chartInstance = null;

                            function buildPoints(values, startStr) {
                                const start = new Date(startStr);
                                return values.map((v, i) => {
                                    const d = new Date(start);
                                    d.setDate(d.getDate() + i);
                                    const label = d.toLocaleDateString('en-GB', {
                                        day: '2-digit',
                                        month: 'short',
                                        year: 'numeric'
                                    });
                                    return {
                                        label,
                                        value: v,
                                        dayOffset: i
                                    };
                                });
                            }

                            function applyTimelineFilter(points, timeline, todayOffset) {
                                if (timeline === 'Present') return points.filter(p => Math.abs(p.dayOffset - todayOffset) <= 30);
                                if (timeline === 'Future') return points.filter(p => p.dayOffset >= todayOffset);
                                return points;
                            }

                            function aggregate(points, mode) {
                                if (mode === 'day' || !mode) return points;
                                const groupSize = mode === 'week' ? 7 : 30;
                                const grouped = [];
                                for (let i = 0; i < points.length; i += groupSize) {
                                    const slice = points.slice(i, i + groupSize);
                                    if (slice.length) grouped.push(slice[slice.length - 1]);
                                }
                                return grouped;
                            }

                            function render(source) {
                                const canvasEl = document.getElementById('unifiedProgressChart');
                                if (chartInstance) chartInstance.destroy();

                                const data = (source === '__overall__') ? OVERALL : TASK_PROGRESS_CHARTS[source];
                                if (!data) return;

                                const startStr = (source === '__overall__') ? data.project_start : data.chart_start;
                                const todayOffset = data.today_offset ?? 0;
                                const graphType = document.getElementById('graph_type')?.value || 'day';
                                const timeline = document.querySelector('input[name="switchGroup1"]:checked')?.value || 'All';

                                const completionRaw = data.completion_forecast ? data.completion_forecast.forecast : null;

                                // master labels from the longest curve, so late forecasts get columns
                                const longest = [data.planned, data.actual, data.forecast, completionRaw]
                                    .filter(Boolean).reduce((a, b) => (b.length > a.length ? b : a), []);
                                const labelPts = aggregate(applyTimelineFilter(buildPoints(longest, startStr), timeline, todayOffset), graphType);
                                const labels = labelPts.map(p => p.label);

                                function proc(arr) {
                                    if (!arr) return {};
                                    const pts = aggregate(applyTimelineFilter(buildPoints(arr, startStr), timeline, todayOffset), graphType);
                                    const m = {};
                                    pts.forEach(p => m[p.label] = p.value);
                                    return m;
                                }
                                const alignTo = (m) => labels.map(l => (l in m ? m[l] : null));

                                const planned = alignTo(proc(data.planned));
                                const actual = alignTo(proc(data.actual ? data.actual.map((v, i) => (i <= todayOffset ? v : null)) : null));
                                const requiredPace = alignTo(proc(data.forecast));
                                const completionForecast = alignTo(proc(completionRaw));

                                // ---- GAP FIX: anchor each forecast line at today's actual value, so the
                                // forecast starts exactly where the Actual line ends (no floating white gap) ----
                                const actualTodayVal = (data.actual && data.actual[todayOffset] != null) ? data.actual[todayOffset] : null;
                                if (actualTodayVal !== null && labelPts.length) {
                                    // find the label index closest to today (works in day/week/month aggregation)
                                    let todayIdx = -1,
                                        best = Infinity;
                                    labelPts.forEach((p, i) => {
                                        const dist = Math.abs(p.dayOffset - todayOffset);
                                        if (dist < best) {
                                            best = dist;
                                            todayIdx = i;
                                        }
                                    });
                                    if (todayIdx >= 0) {
                                        if (requiredPace[todayIdx] == null) requiredPace[todayIdx] = actualTodayVal;
                                        if (completionForecast[todayIdx] == null) completionForecast[todayIdx] = actualTodayVal;
                                    }
                                }

                                const datasets = [{
                                        label: 'Planned',
                                        data: planned,
                                        borderColor: '#999999',
                                        borderDash: [6, 4],
                                        borderWidth: 2,
                                        pointRadius: 0,
                                        tension: 0.3,
                                        fill: false,
                                        spanGaps: true
                                    },
                                    {
                                        label: 'Actual',
                                        data: actual,
                                        borderColor: '#0E7C6B',
                                        borderWidth: 3,
                                        pointRadius: 0,
                                        tension: 0.3,
                                        fill: true,
                                        backgroundColor: (ctx) => {
                                            const {
                                                chartArea
                                            } = ctx.chart;
                                            if (!chartArea) return null;
                                            const g = ctx.chart.ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                                            g.addColorStop(0, '#0E7C6B33');
                                            g.addColorStop(1, '#0E7C6B00');
                                            return g;
                                        },
                                        spanGaps: false // actual must STOP at today, not span into the future
                                    },
                                ];
                                if (requiredPace.some(v => v !== null)) datasets.push({
                                    label: 'Required Pace (finish on deadline)',
                                    data: requiredPace,
                                    borderColor: '#6E5AA0',
                                    borderDash: [2, 3],
                                    borderWidth: 2,
                                    pointRadius: 0,
                                    tension: 0,
                                    fill: false,
                                    spanGaps: true // continuous projection from today forward
                                });
                                if (completionForecast.some(v => v !== null)) datasets.push({
                                    label: 'Projected Completion (at current pace)',
                                    data: completionForecast,
                                    borderColor: '#C98A2E',
                                    borderDash: [4, 2],
                                    borderWidth: 2,
                                    pointRadius: 0,
                                    tension: 0,
                                    fill: false,
                                    spanGaps: true // continuous projection from today forward
                                });

                                chartInstance = new Chart(canvasEl, {
                                    type: 'line',
                                    data: {
                                        labels,
                                        datasets
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        interaction: {
                                            mode: 'index',
                                            intersect: false
                                        },
                                        plugins: {
                                            legend: {
                                                display: true,
                                                position: 'bottom',
                                                labels: {
                                                    boxWidth: 12,
                                                    font: {
                                                        size: 11
                                                    }
                                                }
                                            },
                                            tooltip: {
                                                callbacks: {
                                                    label: (item) => `${item.dataset.label}: ${item.parsed.y !== null ? item.parsed.y.toFixed(1) + '%' : 'N/A'}`
                                                }
                                            },
                                        },
                                        scales: {
                                            x: {
                                                title: {
                                                    display: true,
                                                    text: 'Date'
                                                },
                                                ticks: {
                                                    maxRotation: 45,
                                                    minRotation: 45,
                                                    autoSkip: true,
                                                    maxTicksLimit: 20
                                                }
                                            },
                                            y: {
                                                min: 0,
                                                max: 100,
                                                title: {
                                                    display: true,
                                                    text: 'Progress %'
                                                },
                                                ticks: {
                                                    callback: (v) => v + '%'
                                                }
                                            },
                                        },
                                    },
                                });
                            }

                            select.addEventListener('change', function() {
                                render(this.value);
                            });
                            document.getElementById('graph_type').addEventListener('change', function() {
                                render(select.value);
                            });
                            document.querySelectorAll('input[name="switchGroup1"]').forEach(r => r.addEventListener('change', function() {
                                render(select.value);
                            }));

                            select.value = '__overall__';
                            render('__overall__');
                        }
                    })();
                </script>


                <!-- ================= TASK / ACTIVITY TREE (card style) ================= -->



                <div class="review-remark-card mb-2">
                    <div class="page-top-title page-header m-2">
                        <h2>Progress Bar</h2>
                    </div>
                    <div class="task-tree">
                        <?php if (!empty($taskTree)): ?>
                            <?php foreach ($taskTree as $index => $task): ?>
                                <?php renderTask($task, 1, $index + 1); ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                </div>

                <?php
                // print_data($taskTree);

                function renderTask($task, $level = 1, $serial = '1')
                {
                    $id = uniqid('task_');
                    $clampProgress = fn($v) => max(0, min(100, (float) $v));

                    $taskprogress = $clampProgress($task['progress'] ?? 0);
                    $taskStatus   = $task['status'] ?? 'no_data';

                    $statusLabels = [
                        'delayed'           => ['DELAYED', '#BC4749'],
                        'on_time'           => ['ON TIME', '#0E7C6B'],
                        'completed'         => ['COMPLETED', '#2E86AB'],
                        'completed_early'   => ['COMPLETED EARLY', '#0E7C6B'],
                        'completed_on_time' => ['COMPLETED ON TIME', '#2E86AB'],
                        'completed_late'    => ['COMPLETED LATE', '#C98A2E'],
                        'no_data'           => ['NO DATA', '#999999'],
                    ];
                    [$label, $color] = $statusLabels[$taskStatus] ?? ['NO DATA', '#999999'];

                    $days = '';
                    if (!empty($task['task_start_date']) && !empty($task['task_end_date'])) {
                        $days = (new DateTime($task['task_start_date']))->diff(new DateTime($task['task_end_date']))->days;
                    }
                ?>
                    <div class="task-item" style="margin-left: <?= ($level - 1) * 20 ?>px;">
                        <div class="task-card" style="--accent: <?= $color; ?>;">
                            <div class="task-header" data-target="<?= $id ?>">
                                <span class="toggle-icon">+</span>
                                <div class="task-header-main">
                                    <div class="task-header-title">
                                        <?= $serial; ?>. <?= htmlspecialchars($task['task_title']); ?>
                                        <?php if (!empty($task['weightage'])): ?>
                                            <small>(<?= round($task['weightage'], 2); ?>% weight)</small>
                                        <?php endif; ?>
                                    </div>
                                    <div class="task-header-dates">
                                        <?= !empty($task['task_start_date']) ? $task['task_start_date'] : 'N/A'; ?>
                                        →
                                        <?= !empty($task['task_end_date']) ? $task['task_end_date'] : 'N/A'; ?>
                                        <?php if ($days !== ''): ?> · <?= $days; ?> days<?php endif; ?>
                                    </div>
                                </div>
                                <div class="task-header-side">
                                    <div class="mini-bar"><span style="width: <?= $taskprogress; ?>%;"></span></div>
                                    <div class="task-pct"><?= number_format($taskprogress, 1); ?>%</div>
                                    <span class="status-chip"><?= $label; ?></span>
                                </div>
                            </div>

                            <div id="<?= $id ?>" class="task-content" style="display:none;">
                                <?php if (!empty($task['activities'])): ?>
                                    <ul class="activity-list">
                                        <?php foreach ($task['activities'] as $aIndex => $activity):
                                            $progress = $clampProgress($activity['activity_progress'] ?? 0);
                                            $activityStat = $activity['status'] ?? 'no_data';

                                            $aStatusLabels = [
                                                'delayed'           => ['DELAYED', '#BC4749'],
                                                'on_time'           => ['ON TIME', '#0E7C6B'],
                                                'upcoming'          => ['UPCOMING', '#999999'],
                                                'started_early'     => ['STARTED EARLY', '#6E5AA0'],
                                                'completed'         => ['COMPLETED', '#2E86AB'],
                                                'completed_early'   => ['COMPLETED EARLY', '#0E7C6B'],
                                                'completed_on_time' => ['COMPLETED ON TIME', '#2E86AB'],
                                                'completed_late'    => ['COMPLETED LATE', '#C98A2E'],
                                                'no_dates'          => ['NO DATES', '#999999'],
                                                'invalid_dates'     => ['INVALID', '#BC4749'],
                                                'no_data'           => ['NO DATA', '#999999'],
                                            ];
                                            [$aLabel, $aColor] = $aStatusLabels[$activityStat] ?? ['NO DATA', '#999999'];

                                            $aDays = '';
                                            if (!empty($activity['activity_start_date']) && !empty($activity['activity_end_date'])) {
                                                $aDays = (new DateTime($activity['activity_start_date']))->diff(new DateTime($activity['activity_end_date']))->days;
                                            }
                                        ?>
                                            <li class="activity-row" style="--a-accent: <?= $aColor; ?>;">
                                                <div class="activity-row-main">
                                                    <div class="activity-row-title">
                                                        <?= $serial . '.' . ($aIndex + 1); ?>
                                                        <?= htmlspecialchars($activity['activity_title']); ?>
                                                        <?php if (!empty($activity['weightage'])): ?>
                                                            <span style="color:#8a94a6;">(<?= round($activity['weightage'], 2); ?>%)</span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="activity-row-dates">
                                                        <?= !empty($activity['activity_start_date']) ? $activity['activity_start_date'] : 'N/A'; ?>
                                                        →
                                                        <?= !empty($activity['activity_end_date']) ? $activity['activity_end_date'] : 'N/A'; ?>
                                                        <?php if ($aDays !== ''): ?> · <?= $aDays; ?>d<?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="activity-mini-bar"><span style="width: <?= $progress; ?>%;"></span></div>
                                                <div class="activity-row-pct"><?= number_format($progress, 0); ?>%</div>
                                                <span class="status-chip"><?= $aLabel; ?></span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>

                                <?php if (!empty($task['sub_tasks'])): ?>
                                    <div style="margin-top: 10px;">
                                        <?php foreach ($task['sub_tasks'] as $index => $subTask):
                                            $subSerial = $serial . '.' . ($index + 1);
                                            renderTask($subTask, $level + 1, $subSerial);
                                        endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>

                <script>
                    document.querySelectorAll('.task-header').forEach(header => {
                        header.addEventListener('click', function() {
                            const targetId = this.dataset.target;
                            const content = document.getElementById(targetId);
                            const isOpen = content.style.display !== 'none';
                            content.style.display = isOpen ? 'none' : 'block';
                            this.classList.toggle('open', !isOpen);
                        });
                    });
                </script>

                <!-- ================= DAILY PROGRESS HEATMAP TABLE ================= -->

                <style>
                    .half-swatch {
                        display: inline-flex;
                        flex-direction: column;
                        width: 14px;
                        height: 14px;
                        border-radius: 2px;
                        overflow: hidden;
                        margin-right: 5px;
                        vertical-align: middle;
                    }

                    .half-swatch span {
                        flex: 1;
                    }

                    /* gradient swatch showing the planned half fills from low opacity to FULL (100%) */
                    .half-swatch .exp-fill-demo {
                        background: linear-gradient(90deg, rgba(100, 115, 140, 0.1) 0%, rgba(100, 115, 140, 1) 100%);
                    }

                    .half-swatch .act-fill-demo {
                        background: linear-gradient(90deg, rgba(14, 124, 107, 0.1) 0%, rgba(14, 124, 107, 1) 100%);
                    }
                </style>
                <?php
                function heatmapCellMeta($planned, $actual, $isFuture)
                {
                    if ($isFuture) return ['future', 0];
                    if ($actual >= 100) return ['completed', 1];
                    $variance = $actual - $planned;
                    $status = $variance >= -2 ? 'on_time' : 'delayed';
                    return [$status, max(0.1, min(1, $actual / 100))];
                }

                function heatmapTextColor($opacity, $forceWhite = false)
                {
                    if ($forceWhite) return '#ffffff';
                    return $opacity >= 0.45 ? '#ffffff' : '#3a3a3a';
                }

                $statusColorsHex = [
                    'on_time'   => '#0E7C6B',
                    'delayed'   => '#BC4749',
                    'completed' => '#2E86AB',
                    'future'    => '#f7f5ef',
                ];

                $plannedColorRgb = '100,115,140';

                function buildHeatmapRows($taskTree, $taskProgressCharts, $level = 0, &$rows = [])
                {
                    foreach ($taskTree as $task) {
                        $taskChart = $taskProgressCharts[$task['project_task_id']] ?? null;
                        if ($taskChart) {
                            $rows[] = [
                                'task_id' => $task['project_task_id'],
                                'label'   => $task['task_title'],
                                'level'   => $level,
                                'start'   => $taskChart['chart_start'],
                                'days'    => $taskChart['total_days'],
                                'weightage' => $task['weightage'],
                                'planned' => $taskChart['planned'],
                                'actual'  => $taskChart['actual'],
                            ];
                        }
                        if (!empty($task['sub_tasks'])) {
                            buildHeatmapRows($task['sub_tasks'], $taskProgressCharts, $level + 1, $rows);
                        }
                    }
                    return $rows;
                }

                $heatmapRows = buildHeatmapRows($taskTree ?? [], $taskProgressCharts ?? []);

                //  print_data($heatmapRows);

                $globalStart = $chart['project_start'];
                $globalStartDt = new DateTime($globalStart);
                $todayOffsetGlobal = $globalStartDt->diff(new DateTime())->days;

                // ---- extend the visible day range to cover the completion forecast, if it runs later ----
                $globalDays = max(
                    $chart['total_days'],
                    $chart['max_display_days'] ?? $chart['total_days'],
                    $chart['completion_forecast']['forecast_completion_offset'] ?? $chart['total_days']
                );

                foreach ($heatmapRows as &$row) {
                    $rowStartDt = new DateTime($row['start']);
                    $row['global_offset'] = $globalStartDt->diff($rowStartDt)->invert
                        ? -1 * $rowStartDt->diff($globalStartDt)->days
                        : $globalStartDt->diff($rowStartDt)->days;
                }
                unset($row);

                $requiredPaceForecast = $chart['forecast'] ?? null;
                $completionForecast = $chart['completion_forecast']['forecast'] ?? null;
                $completionMeta = $chart['completion_forecast'] ?? null;
                ?>


                <div class="review-remark-card mb-2">

                    <div class="panel">
                        <div class="page-top-title page-header m-0">
                            <h2>HeatMap</h2>
                        </div>
                        <div class="panel-head">
                            <div class="panel-title">Daily Progress — Task &amp; Activity Heatmap</div>
                        </div>

                        <div class="heatmap-legend">
                            <span>
                                <span class="half-swatch">
                                    <span class="exp-fill-demo"></span>
                                    <span class="act-fill-demo"></span>
                                </span>
                                Planned (top) / Actual (bottom) — fills to 100% as progress increases
                            </span>
                            <span><span class="swatch" style="background:#BC4749;"></span>Delayed</span>
                            <span><span class="swatch" style="background:#0E7C6B;"></span>On Time</span>
                            <span><span class="swatch" style="background:#2E86AB;"></span>Completed</span>
                            <span><span class="swatch" style="background:#6E5AA0;"></span>Required Pace Forecast</span>
                            <span><span class="swatch" style="background:#C98A2E;"></span>Projected Completion Forecast</span>
                        </div>

                        <?php if ($completionMeta && empty($completionMeta['stalled']) && ($completionMeta['slip_days'] ?? null) !== null): ?>
                            <?php
                            $avgRate    = $completionMeta['avg_daily_rate'] ?? null;   // present only in the average-rate method
                            $lagDays    = $completionMeta['lag_days'] ?? null;         // present only in the progress-matching method
                            $matchedDay = $completionMeta['matched_planned_day'] ?? null;
                            $slipDays   = $completionMeta['slip_days'];
                            ?>
                            <div style="font-size:12.5px; color:#64738c; margin-bottom:10px;">
                                <?php if ($avgRate !== null): ?>
                                    At current pace (<?= $avgRate; ?>%/day),
                                <?php elseif ($lagDays !== null): ?>
                                    Actual is tracking <?= abs($lagDays); ?> day<?= abs($lagDays) == 1 ? '' : 's'; ?> <?= $lagDays >= 0 ? 'behind' : 'ahead of'; ?> the planned schedule;
                                <?php endif; ?>
                                projected completion:
                                <strong><?= !empty($completionMeta['forecast_completion_date']) ? date('d M Y', strtotime($completionMeta['forecast_completion_date'])) : 'N/A'; ?></strong>
                                <?php if ($slipDays > 0): ?>
                                    — <span style="color:#BC4749;"><?= $slipDays; ?> days behind schedule</span>
                                <?php elseif ($slipDays < 0): ?>
                                    — <span style="color:#0E7C6B;"><?= abs($slipDays); ?> days ahead of schedule</span>
                                <?php else: ?>
                                    — exactly on schedule
                                <?php endif; ?>
                            </div>
                        <?php elseif ($completionMeta && !empty($completionMeta['stalled'])): ?>
                            <div style="font-size:12.5px; color:#BC4749; margin-bottom:10px;">⚠ Forecast unavailable</div>
                        <?php endif; ?>

                        <div class="heatmap-wrap" style="max-height: 600px; overflow-y: auto;">
                            <table class="heatmap-table">
                                <thead>
                                    <tr>
                                        <th class="heatmap-row-label">Task / Activity</th>
                                        <?php for ($d = 0; $d <= $globalDays; $d++):
                                            $date = (clone $globalStartDt)->modify("+{$d} days");
                                        ?>
                                            <th>
                                                <div style="writing-mode: vertical-lr; text-orientation: mixed; transform: rotate(180deg); margin: 0 auto; white-space: nowrap;"><?= $date->format('d M Y'); ?></div>
                                            </th>
                                        <?php endfor; ?>
                                    </tr>
                                </thead>
                                <tbody>

                                    <!-- TOTAL PROGRESS ROW -->
                                    <?php
                                    // Initialize the flags outside the rows so they track correctly across the loops
                                    $totalPlannedHit100 = false;
                                    $totalActualHit100 = false;
                                    ?>

                                    <!-- NEW: PLANNED PROGRESS PER DAY (daily increment, not cumulative) -->
                                    <tr class="heatmap-total-row" style="background:#223256;">
                                        <td class="heatmap-row-label" style="background:#223256; color:#fff;">
                                            Planned Progress <span style="opacity:.7; font-weight:400;">(per day)</span>
                                        </td>
                                        <?php
                                        $prevPlanned = 0;
                                        for ($d = 0; $d <= $globalDays; $d++):
                                            $totalPlanned = $chart['planned'][$d] ?? null;

                                            // clamp the final planned day to 100 too, matching the cumulative row's clamp,
                                            // so the last day's delta is calculated against a clean 100 rather than a rounded value
                                            if ($d === $chart['total_days'] && $totalPlanned !== null) {
                                                $totalPlanned = 100;
                                            }

                                            $plannedDailyIncrement = null;
                                            if ($totalPlanned !== null) {
                                                $plannedDailyIncrement = $totalPlanned - $prevPlanned;
                                                $prevPlanned = $totalPlanned;
                                            }

                                            if ($plannedDailyIncrement === null) {
                                                $pIncColor = '#f7f5ef';
                                                $pIncOpacity = 0;
                                            } elseif ($plannedDailyIncrement > 0) {
                                                $pIncColor = '#96A5BE'; // neutral grey-blue, matching the planned color family used elsewhere
                                                $pIncOpacity = max(0.15, min(1, $plannedDailyIncrement / 5)); // same scale divisor as actual row, for direct visual comparison
                                            } else {
                                                $pIncColor = '#999999';
                                                $pIncOpacity = 0.12;
                                            }
                                            [$pIncR, $pIncG, $pIncB] = sscanf($pIncColor, "#%02x%02x%02x");
                                        ?>
                                            <td class="heatmap-cell" style="background:#223256;" title="<?= (clone $globalStartDt)->modify('+' . $d . ' days')->format('d M Y'); ?> — Planned daily progress: <?= $plannedDailyIncrement !== null ? ($plannedDailyIncrement >= 0 ? '+' : '') . number_format($plannedDailyIncrement, 2) . '%' : 'N/A'; ?>">
                                                <div style="height:100%; display:flex; align-items:center; justify-content:center; background: rgba(<?= $pIncR; ?>,<?= $pIncG; ?>,<?= $pIncB; ?>,<?= $pIncOpacity; ?>); color:#fff; font-size:10px;">
                                                    <?= $plannedDailyIncrement !== null ? number_format($plannedDailyIncrement, 1) : ''; ?>
                                                </div>
                                            </td>
                                        <?php endfor; ?>
                                    </tr>

                                    <tr class="heatmap-total-row planned-row">
                                        <td class="heatmap-row-label">Total Planned Progress</td>
                                        <?php
                                        for ($d = 0; $d <= $globalDays; $d++):
                                            $totalPlanned = $chart['planned'][$d] ?? null;

                                            if ($d === $chart['total_days'] && $totalPlanned !== null) {
                                                $totalPlanned = 100;
                                            }

                                            $planOpacity = $totalPlanned !== null ? max(0.25, min(1, $totalPlanned / 100)) : 0;

                                            if ($totalPlanned !== null && round($totalPlanned) >= 100) {
                                                $totalPlannedDisplay = $totalPlannedHit100 ? '' : number_format(100, 1);
                                                $totalPlannedHit100 = true;
                                            } else {
                                                $totalPlannedDisplay = $totalPlanned === null ? '' : number_format($totalPlanned, 1);
                                            }
                                        ?>
                                            <td class="heatmap-cell" title="Total — Planned: <?= $totalPlanned !== null ? number_format($totalPlanned, 1) : 'N/A'; ?>%">
                                                <div class="heatmap-cell-full" style="background: rgba(150,165,190,<?= $planOpacity; ?>); color: #ffffff; padding: 4px; text-align: center;">
                                                    <?= $totalPlannedDisplay; ?>
                                                </div>
                                            </td>
                                        <?php endfor; ?>
                                    </tr>
                                    <!-- ACTUAL PROGRESS PER DAY (from previous message, unchanged) -->
                                    <tr class="heatmap-total-row" style="background:#16233d;">
                                        <td class="heatmap-row-label" style="background:#16233d; color:#fff;">
                                            Actual Progress <span style="opacity:.7; font-weight:400;">(per day)</span>
                                        </td>
                                        <?php
                                        $prevActual = 0;
                                        for ($d = 0; $d <= $globalDays; $d++):
                                            $isFuture = $d > $todayOffsetGlobal;
                                            $totalActual = $chart['actual'][$d] ?? null;

                                            $dailyIncrement = null;
                                            if (!$isFuture && $totalActual !== null) {
                                                $dailyIncrement = $totalActual - $prevActual;
                                                $prevActual = $totalActual;
                                            }

                                            if ($dailyIncrement === null) {
                                                $incColor = '#f7f5ef';
                                                $incOpacity = 0;
                                            } elseif ($dailyIncrement > 0) {
                                                $incColor = '#0E7C6B';
                                                $incOpacity = max(0.15, min(1, $dailyIncrement / 5));
                                            } elseif ($dailyIncrement == 0) {
                                                $incColor = '#999999';
                                                $incOpacity = 0.12;
                                            } else {
                                                $incColor = '#BC4749';
                                                $incOpacity = 0.5;
                                            }
                                            [$incR, $incG, $incB] = sscanf($incColor, "#%02x%02x%02x");
                                        ?>
                                            <td class="heatmap-cell" style="background:#16233d;" title="<?= (clone $globalStartDt)->modify('+' . $d . ' days')->format('d M Y'); ?> — Daily progress: <?= $dailyIncrement !== null ? ($dailyIncrement >= 0 ? '+' : '') . number_format($dailyIncrement, 2) . '%' : 'N/A'; ?>">
                                                <div style="height:100%; display:flex; align-items:center; justify-content:center; background: rgba(<?= $incR; ?>,<?= $incG; ?>,<?= $incB; ?>,<?= $incOpacity; ?>); color:#fff; font-size:10px;">
                                                    <?= $dailyIncrement !== null ? number_format($dailyIncrement, 1) : ''; ?>
                                                </div>
                                            </td>
                                        <?php endfor; ?>
                                    </tr>

                                    <tr class="heatmap-total-row actual-row">
                                        <td class="heatmap-row-label">Total Actual Progress</td>
                                        <?php
                                        for ($d = 0; $d <= $globalDays; $d++):
                                            $isFuture = $d > $todayOffsetGlobal;
                                            $totalActual  = $chart['actual'][$d] ?? null;
                                            $actOpacity   = $totalActual !== null ? max(0.3, min(1, $totalActual / 100)) : 0;

                                            if ($totalActual !== null && round($totalActual) >= 100) {
                                                $totalActualDisplay = $totalActualHit100 ? '' : number_format(100, 1);
                                                $totalActualHit100 = true;
                                            } else {
                                                $totalActualDisplay = ($isFuture || $totalActual === null) ? '' : number_format($totalActual, 1);
                                            }
                                        ?>
                                            <td class="heatmap-cell" title="Total — Actual: <?= $totalActual !== null ? number_format($totalActual, 1) : 'N/A'; ?>%">
                                                <div class="heatmap-cell-full" style="background: rgba(46,200,170,<?= $actOpacity; ?>); color: #ffffff; padding: 4px; text-align: center;">
                                                    <?= $totalActualDisplay; ?>
                                                </div>
                                            </td>
                                        <?php endfor; ?>
                                    </tr>


                                    <!-- REQUIRED PACE FORECAST ROW -->
                                    <?php if ($requiredPaceForecast): ?>
                                        <tr class="heatmap-forecast-row">
                                            <td class="heatmap-row-label" style="background:#3a2f52; color:#fff;">
                                                Required Pace <span style="opacity:.7; font-weight:400;">(finish on deadline)</span>
                                            </td>
                                            <?php for ($d = 0; $d <= $globalDays; $d++):
                                                $val = $requiredPaceForecast[$d] ?? null;
                                                $opacity = $val !== null ? max(0.15, min(1, $val / 100)) : 0;
                                            ?>
                                                <td class="heatmap-cell" style="background:#3a2f52;" title="Required Pace on <?= (clone $globalStartDt)->modify('+' . $d . ' days')->format('d M Y'); ?>: <?= $val !== null ? number_format($val, 1) . '%' : 'N/A'; ?>">
                                                    <div style="height:100%; display:flex; align-items:center; justify-content:center; background: rgba(110,90,160,<?= $opacity; ?>); color:#fff;">
                                                        <?= $val !== null ? number_format($val, 1) : ''; ?>
                                                    </div>
                                                </td>
                                            <?php endfor; ?>
                                        </tr>
                                    <?php endif; ?>

                                    <!-- PROJECTED COMPLETION FORECAST ROW -->
                                    <?php if ($completionForecast): ?>
                                        <tr class="heatmap-forecast-row">
                                            <td class="heatmap-row-label" style="background:#4a3a1e; color:#fff;">
                                                Projected Completion <span style="opacity:.7; font-weight:400;">(current pace)</span>
                                            </td>
                                            <?php for ($d = 0; $d <= $globalDays; $d++):
                                                $val = $completionForecast[$d] ?? null;
                                                $opacity = $val !== null ? max(0.15, min(1, $val / 100)) : 0;
                                                $isCompletionDay = $completionMeta && $d === $completionMeta['forecast_completion_offset'];
                                            ?>
                                                <td class="heatmap-cell" style="background:#4a3a1e; <?= $isCompletionDay ? 'outline: 2px solid #fff; outline-offset: -2px;' : ''; ?>" title="Projected on <?= (clone $globalStartDt)->modify('+' . $d . ' days')->format('d M Y'); ?>: <?= $val !== null ? number_format($val, 1) . '%' : 'N/A'; ?><?= $isCompletionDay ? ' — projected completion day' : ''; ?>">
                                                    <div style="height:100%; display:flex; align-items:center; justify-content:center; background: rgba(201,138,46,<?= $opacity; ?>); color:#fff;">
                                                        <?= $val !== null ? number_format($val, 1) : ''; ?>
                                                    </div>
                                                </td>
                                            <?php endfor; ?>
                                        </tr>
                                    <?php endif; ?>
                                    <?php foreach ($heatmapRows as $rowIndex => $row): ?>
                                        <tr class="heatmap-task-row" data-task-key="task_<?= $rowIndex; ?>" style="cursor:pointer;">
                                            <td class="heatmap-row-label" title="Click to toggle activities">
                                                <span class="toggle-caret">▸</span> <?= str_repeat('— ', $row['level']) . htmlspecialchars($row['label']) . '<br> Days:' . $row['days'] . ' &nbsp;&nbsp;&nbsp;&nbsp; Weightage:' . $row['weightage']; ?>
                                            </td>
                                            <?php
                                            $plannedHit100 = false;
                                            $actualHit100 = false;
                                            for ($d = 0; $d <= $globalDays; $d++):
                                                $localDay = $d - $row['global_offset'];
                                                $isFuture = $d > $todayOffsetGlobal;
                                                if ($localDay < 0 || $localDay > $row['days']) {
                                                    echo '<td class="heatmap-cell" style="background:#fafafa;"></td>';
                                                    continue;
                                                }
                                                $planned = $row['planned'][$localDay] ?? 0;

                                                if ($localDay === $row['days']) {
                                                    $planned = 100;
                                                }

                                                $actual  = $row['actual'][$localDay] ?? 0;
                                                [$status, $actOpacity] = heatmapCellMeta($planned, $actual, $isFuture);
                                                $actColor = $statusColorsHex[$status] ?? '#999';
                                                $planOpacity = max(0.08, min(1, $planned / 100));
                                                $expTextColor = heatmapTextColor($planOpacity);
                                                $actTextColor = heatmapTextColor($actOpacity);

                                                // ---- only print "100" the FIRST time each value reaches 100; blank it on every repeat after ----
                                                if (round($planned) >= 100) {
                                                    $plannedDisplay = $plannedHit100 ? '' : 100;
                                                    $plannedHit100 = true;
                                                } else {
                                                    $plannedDisplay = ($isFuture || round($planned) == 0) ? '' : round($planned);
                                                }

                                                if (round($actual) >= 100) {
                                                    $actualDisplay = $actualHit100 ? '' : 100;
                                                    $actualHit100 = true;
                                                } else {
                                                    $actualDisplay = ($isFuture || round($actual) == 0) ? '' : round($actual);
                                                }
                                            ?>
                                                <td class="heatmap-cell" title="<?= htmlspecialchars($row['label']); ?> — Planned: <?= number_format($planned, 1); ?>% | Actual: <?= number_format($actual, 1); ?>%">
                                                    <div class="heatmap-cell-split">
                                                        <div class="exp-half" style="background: rgba(100,115,140,<?= $planOpacity; ?>); color: <?= $expTextColor; ?>;"><?= $plannedDisplay; ?></div>
                                                        <div class="act-half" style="background: rgba(<?= implode(',', sscanf($actColor, "#%02x%02x%02x")); ?>,<?= $actOpacity; ?>); color: <?= $actTextColor; ?>;"><?= $actualDisplay; ?></div>
                                                    </div>
                                                </td>
                                            <?php endfor; ?>
                                        </tr>

                                        <?php
                                        $taskChartData = $taskActivityCharts[$row['task_id']] ?? null;
                                        if ($taskChartData && !empty($taskChartData['activities'])):
                                            foreach ($taskChartData['activities'] as $act):
                                                $actGlobalStart = $act['start_offset'] !== null ? $row['global_offset'] + $act['start_offset'] : null;
                                                $actGlobalEnd = $act['end_offset'] !== null ? $row['global_offset'] + $act['end_offset'] : null;
                                        ?>
                                                <tr class="heatmap-activity-row" data-parent-key="task_<?= $rowIndex; ?>" style="display:none;">
                                                    <td class="heatmap-row-label sub" title="<?= htmlspecialchars($act['title']); ?>">
                                                        <?= str_repeat('— ', $row['level'] + 1) . htmlspecialchars($act['title']) . '<br> Days:' . $act['totalDays'] . ' &nbsp;&nbsp;&nbsp;&nbsp; Weightage:' . $act['weightage']; ?>
                                                    </td>
                                                    <?php
                                                    $aPlannedHit100 = false;
                                                    $aActualHit100 = false;
                                                    for ($d = 0; $d <= $globalDays; $d++):
                                                        $localDay = $d - $row['global_offset'];

                                                        if ($actGlobalStart === null || $d < $actGlobalStart || $d > $actGlobalEnd) {
                                                            echo '<td class="heatmap-cell" style="background:#fafafa;"></td>';
                                                            continue;
                                                        }

                                                        $isFuture = $d > $todayOffsetGlobal;
                                                        $aPlanned = $act['planned'][$localDay] ?? 0;

                                                        if ($d === $actGlobalEnd) {
                                                            $aPlanned = 100;
                                                        }

                                                        $aActual  = $act['actual'][$localDay] ?? 0;
                                                        [$aStatus, $aActOpacity] = heatmapCellMeta($aPlanned, $aActual, $isFuture);
                                                        $aActColor = $statusColorsHex[$aStatus] ?? '#999';
                                                        $aPlanOpacity = max(0.08, min(1, $aPlanned / 100));
                                                        $aExpText = heatmapTextColor($aPlanOpacity);
                                                        $aActText = heatmapTextColor($aActOpacity);

                                                        if (round($aPlanned) >= 100) {
                                                            $aPlannedDisplay = $aPlannedHit100 ? '' : 100;
                                                            $aPlannedHit100 = true;
                                                        } else {
                                                            $aPlannedDisplay = ($isFuture || round($aPlanned) == 0) ? '' : round($aPlanned);
                                                        }

                                                        if (round($aActual) >= 100) {
                                                            $aActualDisplay = $aActualHit100 ? '' : 100;
                                                            $aActualHit100 = true;
                                                        } else {
                                                            $aActualDisplay = ($isFuture || round($aActual) == 0) ? '' : round($aActual);
                                                        }
                                                    ?>
                                                        <td class="heatmap-cell" title="<?= htmlspecialchars($act['title']); ?> — Planned: <?= number_format($aPlanned, 1); ?>% | Actual: <?= number_format($aActual, 1); ?>%">
                                                            <div class="heatmap-cell-split">
                                                                <div class="exp-half" style="background: rgba(100,115,140,<?= $aPlanOpacity; ?>); color: <?= $aExpText; ?>;"><?= $aPlannedDisplay; ?></div>
                                                                <div class="act-half" style="background: rgba(<?= implode(',', sscanf($aActColor, "#%02x%02x%02x")); ?>,<?= $aActOpacity; ?>); color: <?= $aActText; ?>;"><?= $aActualDisplay; ?></div>
                                                            </div>
                                                        </td>
                                                    <?php endfor; ?>
                                                </tr>
                                        <?php
                                            endforeach;
                                        endif;
                                        ?>
                                    <?php endforeach; ?>


                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

                <script>
                    document.querySelectorAll('.heatmap-task-row').forEach(taskRow => {
                        taskRow.addEventListener('click', function() {
                            const key = this.dataset.taskKey;
                            const caret = this.querySelector('.toggle-caret');
                            const activityRows = document.querySelectorAll(`.heatmap-activity-row[data-parent-key="${key}"]`);
                            const isOpen = activityRows.length && activityRows[0].style.display !== 'none';

                            activityRows.forEach(r => r.style.display = isOpen ? 'none' : 'table-row');
                            if (caret) caret.textContent = isOpen ? '▸' : '▾';
                        });
                    });
                </script>

                <!-- ================= GANTT CHART ================= -->

                <style>
                    .gantt-panel-head {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        margin-bottom: 12px;
                    }

                    .gantt-panel-title {
                        font-weight: 600;
                        font-size: 15px;
                        color: #16233d;
                    }

                    .gantt-legend {
                        display: flex;
                        gap: 16px;
                        font-size: 12px;
                        color: #64738c;
                        flex-wrap: wrap;
                    }

                    .gantt-legend span span {
                        display: inline-block;
                        width: 14px;
                        height: 10px;
                        border-radius: 2px;
                        margin-right: 4px;
                        vertical-align: middle;
                    }

                    .gantt-wrap {
                        border: 1px solid #e4dfd0;
                        border-radius: 12px;
                        background: #fff;
                        overflow: hidden;
                        box-shadow: 0 1px 2px rgba(22, 35, 61, .04), 0 4px 14px -6px rgba(22, 35, 61, .1);
                    }

                    .gantt-scroll {
                        overflow-x: auto;
                    }

                    .gantt-axis,
                    .gantt-row {
                        display: flex;
                        align-items: center;
                        min-width: 970px;
                    }

                    .gantt-axis {
                        border-bottom: 1px solid #e4dfd0;
                        background: #fbfaf6;
                        position: sticky;
                        top: 0;
                        z-index: 2;
                    }

                    .gantt-axis-label-col {
                        width: 260px;
                        flex-shrink: 0;
                        padding: 9px 12px;
                        font-size: 11px;
                        font-weight: 700;
                        color: #64738c;
                        text-transform: uppercase;
                        letter-spacing: .03em;
                    }

                    .gantt-axis-timeline {
                        position: relative;
                        flex: 1;
                        min-width: 560px;
                        height: 34px;
                    }

                    .gantt-axis-tick {
                        position: absolute;
                        top: 0;
                        bottom: 0;
                        border-left: 1px dashed #eee9dc;
                        padding: 8px 0 0 6px;
                        font-size: 10px;
                        color: #8a94a6;
                        white-space: nowrap;
                    }

                    .gantt-axis-meta-col {
                        width: 150px;
                        flex-shrink: 0;
                        padding: 9px 12px;
                        font-size: 11px;
                        font-weight: 700;
                        color: #64738c;
                        text-transform: uppercase;
                        letter-spacing: .03em;
                        text-align: right;
                    }

                    .gantt-row-item.level-1 {
                        border-bottom: 1px solid #e4dfd0;
                        /* horizontal line separating each task group */
                    }

                    .gantt-row {
                        cursor: pointer;
                        user-select: none;
                        border-bottom: 1px solid #f1efe6;
                        background: #fff;
                        transition: background .15s ease;
                    }

                    .gantt-row:hover {
                        background: #fbfaf6;
                    }

                    .gantt-row.no-toggle {
                        cursor: default;
                    }

                    .gantt-row.no-toggle:hover {
                        background: #fff;
                    }

                    .gantt-label-col {
                        width: 260px;
                        flex-shrink: 0;
                        display: flex;
                        align-items: center;
                        gap: 8px;
                        padding: 9px 12px;
                        min-width: 0;
                    }

                    .gantt-toggle-icon {
                        width: 18px;
                        height: 18px;
                        flex-shrink: 0;
                        border-radius: 5px;
                        background: #f7f5ef;
                        color: #64738c;
                        font-size: 12px;
                        font-weight: 700;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        transition: transform .2s ease, background .2s ease, color .2s ease;
                    }

                    .gantt-row.open>.gantt-label-col .gantt-toggle-icon {
                        transform: rotate(45deg);
                        background: var(--accent, #999);
                        color: #fff;
                    }

                    .gantt-toggle-spacer {
                        width: 18px;
                        flex-shrink: 0;
                    }

                    .gantt-label-text {
                        font-size: 12.5px;
                        font-weight: 600;
                        color: #16233d;
                        overflow: hidden;
                        text-overflow: ellipsis;
                        white-space: nowrap;
                        min-width: 0;
                    }

                    .gantt-timeline-col {
                        position: relative;
                        flex: 1;
                        min-width: 560px;
                        height: 40px;
                    }

                    .gantt-track {
                        position: absolute;
                        inset: 0;
                        margin: 0 8px;
                    }

                    .gantt-bar {
                        position: absolute;
                        border-radius: 4px;
                    }

                    .gantt-bar-planned {
                        top: 9px;
                        height: 7px;
                        background: #d8d2c0;
                    }

                    .gantt-bar-actual {
                        top: 20px;
                        height: 9px;
                    }

                    .gantt-meta-col {
                        width: 150px;
                        flex-shrink: 0;
                        padding: 9px 12px;
                        display: flex;
                        align-items: center;
                        justify-content: flex-end;
                        gap: 10px;
                    }

                    .gantt-pct {
                        font-family: monospace;
                        font-weight: 700;
                        font-size: 12.5px;
                        color: #16233d;
                        min-width: 40px;
                        text-align: right;
                    }

                    .gantt-status-chip {
                        font-size: 9.5px;
                        font-weight: 700;
                        letter-spacing: .03em;
                        padding: 3px 10px;
                        border-radius: 999px;
                        white-space: nowrap;
                        background: color-mix(in srgb, var(--accent) 14%, white);
                        color: var(--accent);
                    }

                    .gantt-content {
                        display: none;
                    }

                    /* ---- TODAY marker line, drawn over the timeline area ---- */
                    .gantt-today-line {
                        position: absolute;
                        top: 0;
                        bottom: 0;
                        width: 0;
                        border-left: 2px dashed #BC4749;
                        z-index: 3;
                        pointer-events: none;
                    }

                    .gantt-axis-timeline .gantt-today-line {
                        z-index: 4;
                    }

                    .gantt-today-flag {
                        position: absolute;
                        top: 2px;
                        transform: translateX(-50%);
                        background: #BC4749;
                        color: #fff;
                        font-size: 9px;
                        font-weight: 700;
                        padding: 1px 6px;
                        border-radius: 999px;
                        white-space: nowrap;
                        z-index: 5;
                    }

                    .gantt-content {
                        display: none !important;
                    }

                    .gantt-content.is-open {
                        display: block !important;
                    }
                </style>

                <?php
                $ganttProjectStartObj = !empty($ganttProjectStart) ? new DateTime($ganttProjectStart) : null;
                $ganttTotalDaysVal = $ganttTotalDays ?? 0;

                // ---- TODAY offset relative to the project start, as a % across the timeline ----
                $todayOffsetGantt = null;
                $todayPctGantt = null;
                if ($ganttProjectStartObj && $ganttTotalDaysVal > 0) {
                    $todayOffsetGantt = (int) $ganttProjectStartObj->diff(new DateTime())->format('%r%a'); // signed day diff
                    if ($todayOffsetGantt >= 0 && $todayOffsetGantt <= $ganttTotalDaysVal) {
                        $todayPctGantt = ($todayOffsetGantt / $ganttTotalDaysVal) * 100;
                    }
                }
                $todayLabelGantt = (new DateTime())->format('d M Y');

                $ganttStatusMap = [
                    'on_time'           => ['ON TIME', '#0E7C6B'],
                    'delayed'           => ['DELAYED', '#BC4749'],
                    'completed'         => ['COMPLETED', '#2E86AB'],
                    'completed_early'   => ['COMPLETED EARLY', '#0E7C6B'],
                    'completed_on_time' => ['COMPLETED ON TIME', '#2E86AB'],
                    'completed_late'    => ['COMPLETED LATE', '#C98A2E'],
                    'upcoming'          => ['UPCOMING', '#999999'],
                    'no_data'           => ['NO DATA', '#999999'],
                ];

                function renderGanttRow($row, $level, $serial, DateTime $projectStart, $totalDays, $statusMap, $todayPct)
                {
                    $id = uniqid('gantt_');

                    $subTasks   = $row['sub_tasks'] ?? [];
                    $activities = $row['activities'] ?? [];
                    $hasChildren = !empty($subTasks) || !empty($activities);

                    $status = $row['status'] ?? 'no_data';
                    [$statusLabel, $accent] = $statusMap[$status] ?? ['NO DATA', '#999999'];
                    $progress = max(0, min(100, (float) ($row['progress'] ?? 0)));

                    $plannedStart = $row['planned'][0] ?? 0;
                    $plannedEnd   = $row['planned'][1] ?? 0;
                    $actualStart  = $row['actual'][0] ?? 0;
                    $actualEnd    = $row['actual'][1] ?? 0;

                    $toPct = function ($v) use ($totalDays) {
                        return $totalDays > 0 ? max(0, min(100, ($v / $totalDays) * 100)) : 0;
                    };

                    $plannedLeft  = $toPct($plannedStart);
                    $plannedWidth = max(0.6, $toPct($plannedEnd) - $plannedLeft);
                    $actualLeft   = $toPct($actualStart);
                    $actualWidth  = max(0.6, $toPct($actualEnd) - $actualLeft);

                    $toDateLabel = function ($offset) use ($projectStart) {
                        $d = clone $projectStart;
                        $d->modify("+{$offset} days");
                        return $d->format('d M Y');
                    };

                    $plannedTitle = 'Planned: ' . $toDateLabel($plannedStart) . ' → ' . $toDateLabel($plannedEnd);
                    $actualTitle  = 'Actual: ' . number_format($progress, 1) . '% complete (' . $statusLabel . ')';
                ?>
                    <div class="gantt-row-item <?= $level === 1 ? 'level-1' : ''; ?>">
                        <div class="gantt-row <?= $hasChildren ? '' : 'no-toggle'; ?>"
                            style="--accent: <?= $accent; ?>;"
                            <?= $hasChildren ? 'data-target="' . $id . '"' : ''; ?>>
                            <div class="gantt-label-col" style="padding-left: <?= 12 + ($level - 1) * 18; ?>px;">
                                <?php if ($hasChildren): ?>
                                    <span class="gantt-toggle-icon">+</span>
                                <?php else: ?>
                                    <span class="gantt-toggle-spacer"></span>
                                <?php endif; ?>
                                <span class="gantt-label-text" title="<?= htmlspecialchars($row['label'] ?? ''); ?>">
                                    <?= $serial; ?>. <?= htmlspecialchars($row['label'] ?? ''); ?>
                                </span>
                            </div>
                            <div class="gantt-timeline-col">
                                <div class="gantt-track">
                                    <div class="gantt-bar gantt-bar-planned"
                                        style="left:<?= $plannedLeft; ?>%; width:<?= $plannedWidth; ?>%;"
                                        title="<?= htmlspecialchars($plannedTitle); ?>"></div>
                                    <div class="gantt-bar gantt-bar-actual"
                                        style="left:<?= $actualLeft; ?>%; width:<?= $actualWidth; ?>%; background:<?= $accent; ?>;"
                                        title="<?= htmlspecialchars($actualTitle); ?>"></div>
                                    <?php if ($todayPct !== null): ?>
                                        <div class="gantt-today-line" style="left:<?= $todayPct; ?>%;"></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="gantt-meta-col">
                                <span class="gantt-pct"><?= number_format($progress, 1); ?>%</span>
                                <span class="gantt-status-chip"><?= $statusLabel; ?></span>
                            </div>
                        </div>

                        <?php if ($hasChildren): ?>
                            <div id="<?= $id; ?>" class="gantt-content" style="display:none;">
                                <?php
                                // ---- SUB-TASKS first (recurse -- each can have its own subtasks/activities) ----
                                foreach ($subTasks as $sIndex => $subTask):
                                    $sSerial = $serial . '.' . ($sIndex + 1);
                                    renderGanttRow($subTask, $level + 1, $sSerial, $projectStart, $totalDays, $statusMap, $todayPct);
                                endforeach;

                                // ---- then this node's own ACTIVITIES ----
                                $activityStartSerial = count($subTasks);
                                foreach ($activities as $aIndex => $activity):
                                    $aSerial = $serial . '.' . ($activityStartSerial + $aIndex + 1);
                                    renderGanttRow($activity, $level + 1, $aSerial, $projectStart, $totalDays, $statusMap, $todayPct);
                                endforeach;
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php
                }
                ?>

                <div class="review-remark-card mb-2">
                    <div class="page-top-title page-header m-2">
                        <h2>Gantt Chart</h2>
                    </div>
                    <div class="panel">
                        <div class="gantt-panel-head">
                            <div class="gantt-legend">
                                <span><span style="background:#d8d2c0;"></span> Planned</span>
                                <span><span style="background:#0E7C6B;"></span> Actual (On Time)</span>
                                <span><span style="background:#BC4749;"></span> Actual (Delayed)</span>
                                <span><span style="background:#BC4749; width:2px; height:12px; border-radius:0;"></span> Today (<?= $todayLabelGantt; ?>)</span>
                            </div>
                        </div>

                        <div class="gantt-wrap">
                            <div class="gantt-scroll">
                                <div class="gantt-axis">
                                    <div class="gantt-axis-label-col">Task</div>
                                    <div class="gantt-axis-timeline">
                                        <?php
                                        if ($ganttProjectStartObj && $ganttTotalDaysVal > 0):
                                            $tickCount = 6;
                                            for ($t = 0; $t <= $tickCount; $t++):
                                                $offset = round(($t / $tickCount) * $ganttTotalDaysVal);
                                                $leftPct = ($offset / $ganttTotalDaysVal) * 100;
                                                $d = clone $ganttProjectStartObj;
                                                $d->modify("+{$offset} days");
                                        ?>
                                                <div class="gantt-axis-tick" style="left: <?= $leftPct; ?>%;"><?= $d->format('d M'); ?></div>
                                            <?php
                                            endfor;
                                        endif;

                                        // Today marker on the axis header, with a labelled flag
                                        if ($todayPctGantt !== null):
                                            ?>
                                            <div class="gantt-today-line" style="left:<?= $todayPctGantt; ?>%;"></div>
                                            <div class="gantt-today-flag" style="left:<?= $todayPctGantt; ?>%;">Today · <?= (new DateTime())->format('d M'); ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="gantt-axis-meta-col">Progress</div>
                                </div>

                                <?php if (!empty($ganttRows) && $ganttProjectStartObj): ?>
                                    <?php foreach ($ganttRows as $index => $row): ?>
                                        <?php renderGanttRow($row, 1, $index + 1, $ganttProjectStartObj, $ganttTotalDaysVal, $ganttStatusMap, $todayPctGantt); ?>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div style="padding:20px; color:#8a94a6; font-size:13px;">No Gantt data available.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    document.querySelectorAll('.gantt-row').forEach(function(row) {
                        row.addEventListener('click', function(e) {
                            const targetId = this.dataset.target;
                            if (!targetId) return; // leaf rows do nothing

                            const content = document.getElementById(targetId);
                            if (!content) return;

                            const isOpen = content.classList.contains('is-open');
                            if (isOpen) {
                                content.classList.remove('is-open');
                                content.style.display = 'none';
                            } else {
                                content.classList.add('is-open');
                                content.style.display = 'block';
                            }
                            this.classList.toggle('open', !isOpen);

                            e.stopPropagation();
                        });
                    });
                </script>
            </div>
        </div>


        </div>


    </main>

    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
    <script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
    <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
    <!-- <script src="<?= "" // base_url('new_assets/js/bootstrap-multiselect.js');
                        ?>"></script>  -->
    <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/buttons.print.min.js'); ?>"></script>


    <script>
        $(document).ready(function() {

            // projectPlanAjax();
            var dropdownConfigs = {
                '#filter_project_id': 'Select Project',
                '#filter_department_id': 'Select Department',
                '#filter_agency_id': 'Select Agency',
                '#agency_id_dept': 'Select Agency',
                '#cost_range': '--Select--',

            };

            $.each(dropdownConfigs, function(selector, placeholder) {
                $(selector).multiselect({
                    includeSelectAllOption: true,
                    enableFiltering: true,
                    enableCaseInsensitiveFiltering: true,
                    buttonWidth: '100%',
                    maxHeight: 250,
                    width: 1000,
                    nonSelectedText: placeholder,
                    buttonText: function(options, select) {
                        if (options.length === 2) {
                            return placeholder;
                        }
                        // Always show count for compact display
                        return options.length + ' selected';
                    }
                });

            });

        });

        // $(document).on('click', '.task-header', function() {

        //     const target = $('#' + $(this).data('target'));

        //     target.slideToggle(200);

        //     $(this).find('.toggle-icon').text(
        //         target.is(':visible') ? '+' : '-'
        //     );

        // });

        function filter() {
            const selectedRadio = $('input[name="switchGroup1"]:checked');
            return {
                project_id: $('#filter_project_id').val(),
                project_title: $('#filter_project_id').find('option:selected').data('project_title'),
                graph_type: $('#graph_type').val(),
                grapht_timeline: selectedRadio.val()
            };
        }

        function projectPlanAjax() {
            // capture current state BEFORE the DOM gets wiped out
            const filterData = filter();

            $.ajax({
                url: "<?= base_url('GPProjectPlan/projectPlanAjax'); ?>",
                type: "POST",
                data: filterData,
                success: function(response) {
                    $('#projectPlanAjax').html(response);

                    // re-apply the same state onto the freshly rendered controls
                    $('#graph_type').val(filterData.graph_type);
                    $('input[name="switchGroup1"][value="' + filterData.grapht_timeline + '"]')
                        .prop('checked', true);
                }
            });
        }

        // use event delegation since #graph_type / switchGroup1 get replaced every time
        // $(document).on('change', '#graph_type, input[name="switchGroup1"]', projectPlanAjax);
    </script>


</body>

</html>