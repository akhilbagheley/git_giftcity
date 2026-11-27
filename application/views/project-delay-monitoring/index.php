<?php
// Status options for the filter (values must match the controller: track / delayed / pending)
$pdmStatus = [
  'track'   => 'On Track',
  'delayed' => 'Delayed',
  'pending' => 'Reason Pending',
];
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title><?= html_escape($title ?? 'Delay Monitoring'); ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/glightbox.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/slick.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/slick-theme.css'); ?>" rel="stylesheet" />
  <?php $this->load->view('common/dashhead'); ?>
  <link href="<?= base_url('new_assets/css/project-delay-monitoring.css'); ?>" rel="stylesheet" />
  <style>
    /* the ajax wrapper must not affect the .pdm-page layout (grid/flex/fullscreen) */
    #pdmAjaxContent {
      display: contents;
    }

    /* ---- task table: State chip + Board (Gantt bar) ---- */
    .pdm-state {
      display: inline-block;
      padding: 2px 8px;
      border-radius: 10px;
      font-size: 10px;
      font-weight: 700;
      color: #fff;
      white-space: nowrap;
    }

    .pdm-task-name--task {
      font-weight: 600;
    }

    .pdm-board {
      position: relative;
      height: 20px;
      min-width: 190px;
      background: #f7f5ef;
      border-radius: 4px;
    }

    .pdm-board__planned,
    .pdm-board__actual {
      position: absolute;
      height: 6px;
      border-radius: 3px;
    }

    .pdm-board__planned {
      top: 3px;
      background: #d8d2c0;
    }

    .pdm-board__actual {
      top: 11px;
    }

    .pdm-board__today {
      position: absolute;
      top: 0;
      bottom: 0;
      width: 2px;
      background: #BC4749;
    }

    .gantt-legend-mini {
      display: flex;
      gap: 14px;
      font-size: 12px;
      color: #64738c;
      align-items: center;
    }

    .gantt-legend-mini i {
      display: inline-block;
      width: 14px;
      height: 8px;
      border-radius: 2px;
      margin-right: 4px;
    }

    .gantt-legend-mini i.pdm-today-key {
      width: 2px;
      height: 12px;
      border-radius: 0;
      background: #BC4749;
    }
  </style>
</head>

<body>
  <?php $this->load->view('common/dashheader'); ?>
  <main>
    <div class="page-header-view py-2 mb-0">
      <div class="container-fluid">
        <div class="page-top-title page-header m-0">
          <h2>Delay Monitoring</h2>
          <div class="btn-toolbar align-items-center">
            <div class="pdm-mode mr-2" id="pdmDelayMode" role="radiogroup" aria-label="Delay type">
              <label class="pdm-mode__opt">
                <input type="radio" name="pdmDelayType" value="process">
                <span class="pdm-mode__btn"><span class="pdm-mode__dot"></span>Process Delay</span>
              </label>
              <label class="pdm-mode__opt">
                <input type="radio" name="pdmDelayType" value="implementation" checked>
                <span class="pdm-mode__btn"><span class="pdm-mode__dot"></span>Implementation Delay</span>
              </label>
            </div>
            <button type="button" class="btn btn-info btn-sm mr-2" data-pdm-filter-toggle aria-expanded="false" aria-controls="pdmFilterPanel">
              <i class="fas fa-filter"></i>
              <span class="btn-text pdmf__label">Filter</span>
              <span class="pdmf__count" hidden>0</span>
            </button>
            <button type="button" class="btn btn-primary btn-sm" id="pdmFullscreenBtn" aria-pressed="false">
              <i class="fas fa-expand"></i>
              <span class="btn-text">Full Screen</span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ===================== FILTER ===================== -->
    <div class="review-serach-filter p-2 bg-light" id="pdmFilterPanel" style="display: none;">
      <form class="review-filter-container d-block" id="pdmFilterForm" novalidate>
        <div class="row align-items-end">
          <div class="col-lg-3 col-md-4 col-sm-6 mb-2">
            <div class="review-field">
              <label class="mb-1" for="pdmFfProject">Project</label>
              <div class="multiple-selection-dropdown">
                <select class="form-control" id="pdmFfProject" multiple="multiple">
                  <?php foreach ((array) ($project_list ?? []) as $p) : ?>
                    <option value="<?= (int) $p->project_id; ?>"><?= html_escape($p->project_title); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 mb-2">
            <div class="review-field">
              <label class="mb-1" for="pdmFfDept">Department</label>
              <div class="multiple-selection-dropdown">
                <select class="form-control" id="pdmFfDept" multiple="multiple">
                  <?php foreach ((array) ($department_list ?? []) as $d) : ?>
                    <option value="<?= (int) ($d->department_id ?? $d->agency_id); ?>"><?= html_escape($d->department ?? ($d->agency_name ?? '')); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 mb-2">
            <div class="review-field">
              <label class="mb-1" for="pdmFfStatus">Status</label>
              <div class="multiple-selection-dropdown">
                <select class="form-control" id="pdmFfStatus" multiple="multiple">
                  <?php foreach ($pdmStatus as $k => $label) : ?>
                    <option value="<?= html_escape($k); ?>"><?= html_escape($label); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 mb-2">
            <div class="review-field">
              <label class="mb-1" for="pdmFfAge">Reason Pending</label>
              <div class="multiple-selection-dropdown">
                <select class="form-control" id="pdmFfAge" multiple="multiple">
                  <option value="15">&gt; 15 Days</option>
                  <option value="30">&gt; 30 Days</option>
                  <option value="60">More than 60 Days</option>
                </select>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 mb-2">
            <div class="review-field">
              <label class="mb-1" for="pdmFfStart">Start Date</label>
              <input type="date" class="form-control" id="pdmFfStart">
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 mb-2">
            <div class="review-field">
              <label class="mb-1" for="pdmFfEnd">End Date</label>
              <input type="date" class="form-control" id="pdmFfEnd">
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 mb-2">
            <div class="review-field btn-toolbar">
              <button type="submit" class="btn btn-primary">Search</button>
              <button type="button" class="btn btn-secondary" id="pdmFilterReset">Reset</button>
            </div>
          </div>
          <div class="col-12">
            <p class="text-danger small mb-0" id="pdmFilterError" hidden></p>
          </div>
        </div>
      </form>
      <a href="javascript:void(0);" class="close__btn" title="Close" data-pdm-filter-close><i class="fa fa-times"></i></a>
    </div>

    <!-- ===================== AJAX CONTAINER ===================== -->
    <div class="pdm-page" id="pdmPage" data-delay-type="implementation">
      <div id="pdmAjaxContent"></div>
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
  <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/slick.min.js'); ?>"></script>
  <script src="<?= base_url('assets/public/highcharts/core'); ?>/highcharts.js"></script>
  <script src="<?= base_url('assets/public/highcharts/core'); ?>/highcharts-more.js"></script>

  <script>
    $(function() {
      var ENDPOINT = {
        list: '<?= base_url("ProjectDelayMonitring/ajaxContent"); ?>',
        detail: '<?= base_url("ProjectDelayMonitring/projectDetailAjax"); ?>',
        remarks: '<?= base_url("ProjectDelayMonitring/remarkListAjax"); ?>',
        photos: '<?= base_url("ProjectDelayMonitring/projectPhotosAjax"); ?>',
        save: '<?= base_url("ProjectDelayMonitring/saveRemark"); ?>'
      };

      var $page = $('#pdmPage');
      var page = $page[0];
      var content = document.getElementById('pdmAjaxContent');
      var fsBtn = document.getElementById('pdmFullscreenBtn');
      var filterPanel = document.getElementById('pdmFilterPanel');
      var filterErr = document.getElementById('pdmFilterError');

      var listXhr = null,
        detailXhr = null,
        remarkXhr = null;
      var activeProjectId = 0; // project currently open in the detail panel
      var remarkScope = 'project'; // Project Wise / Task Wise toggle
      var openModalEl = null;
      var zoomed = null;
      var remarkRow = null; // task row the remark modal was opened for

      /* ===============================================================
         SMALL HELPERS
      =============================================================== */
      function setLoader(on) {
        if (typeof loader === 'function') loader(on ? 1 : 0);
      }

      function showError(el, msg) {
        if (!el) return;
        el.textContent = msg;
        el.hidden = !msg;
      }

      /* ===============================================================
         FILTER  (collect -> POST -> render)
      =============================================================== */
      var filterFields = {
        projects: ['pdmFfProject', 'Select Project'],
        depts: ['pdmFfDept', 'Select Department'],
        statuses: ['pdmFfStatus', 'Select Status'],
        ages: ['pdmFfAge', 'Select Days']
      };

      Object.keys(filterFields).forEach(function(k) {
        if (!$.fn.multiselect) return;
        $('#' + filterFields[k][0]).multiselect({
          includeSelectAllOption: k !== 'ages',
          enableFiltering: k === 'projects' || k === 'depts',
          enableCaseInsensitiveFiltering: true,
          buttonWidth: '100%',
          maxHeight: 220,
          nonSelectedText: filterFields[k][1]
        });
      });

      function getFilterData() {
        return {
          delay_type: page.dataset.delayType,
          project_ids: $('#pdmFfProject').val() || [],
          department_ids: $('#pdmFfDept').val() || [],
          statuses: $('#pdmFfStatus').val() || [],
          ages: $('#pdmFfAge').val() || [],
          start_date: $('#pdmFfStart').val(),
          end_date: $('#pdmFfEnd').val()
        };
      }

      function countActiveFilters() {
        var f = getFilterData();
        var n = 0;
        ['project_ids', 'department_ids', 'statuses', 'ages'].forEach(function(k) {
          if (f[k].length) n++;
        });
        if (f.start_date) n++;
        if (f.end_date) n++;
        return n;
      }

      function setBadges(n) {
        $('.pdmf__count').each(function() {
          this.textContent = n;
          this.hidden = n === 0;
        });
      }

      function setFilterOpen(open) {
        filterPanel.style.display = open ? '' : 'none';
        $('[data-pdm-filter-toggle]').each(function() {
          this.setAttribute('aria-expanded', String(open));
          this.classList.toggle('is-open', open);
          var icon = this.querySelector('i');
          if (icon) icon.className = open ? 'fas fa-times' : 'fas fa-filter';
          var label = this.querySelector('.pdmf__label');
          if (label) label.textContent = open ? 'Close Filter' : 'Filter';
        });
      }

      $('[data-pdm-filter-toggle]').on('click', function() {
        setFilterOpen(filterPanel.style.display === 'none');
      });
      $('[data-pdm-filter-close]').on('click', function() {
        setFilterOpen(false);
      });

      $('#pdmFilterForm').on('submit', function(e) {
        e.preventDefault();
        var f = getFilterData();
        if (f.start_date && f.end_date && f.end_date < f.start_date) {
          showError(filterErr, 'End date cannot be before the start date.');
          return;
        }
        showError(filterErr, '');
        setBadges(countActiveFilters());
        loadDelayMonitoring();
      });

      $('#pdmFilterReset').on('click', function() {
        Object.keys(filterFields).forEach(function(k) {
          var $el = $('#' + filterFields[k][0]);
          if ($.fn.multiselect) {
            $el.multiselect('deselectAll', false).multiselect('updateButtonText');
          } else {
            $el.val([]);
          }
        });
        $('#pdmFfStart, #pdmFfEnd').val('');
        showError(filterErr, '');
        setBadges(0);
        loadDelayMonitoring();
      });

      $('#pdmDelayMode').on('change', 'input[name="pdmDelayType"]', function() {
        page.dataset.delayType = this.value;
        activeProjectId = 0; // other stage -> other projects
        loadDelayMonitoring();
      });

      /* ===============================================================
         AJAX 1: stat cards + project list
      =============================================================== */
      function loadDelayMonitoring() {
        closeZoom();
        closeModal();
        if (listXhr) listXhr.abort();

        setLoader(true);
        listXhr = $.ajax({
          url: ENDPOINT.list,
          type: 'POST',
          data: getFilterData(),
          dataType: 'html',
          success: function(html) {
            $(content).html(html);
            afterListLoad();
          },
          error: function(jq, status) {
            if (status === 'abort') return;
            $(content).html('<div class="alert alert-danger m-3">Error loading delay monitoring data. Please try again.</div>');
          },
          complete: function(jq, status) {
            if (status !== 'abort') setLoader(false);
          }
        });
      }

      // keep the open project if it is still listed, otherwise open the first one
      function afterListLoad() {
        searchList();
        var $keep = $('.pdm-project[data-id="' + activeProjectId + '"]');
        var $open = $keep.length ? $keep : $('.pdm-project').first();
        if ($open.length) {
          selectProject($open[0].dataset.id);
        } else {
          activeProjectId = 0;
          $('#pdmTimeline').html('<li class="pdm-timeline__empty">No remarks found.</li>');
        }
      }

      function searchList() {
        var q = ($('#pdmProjectSearch').val() || '').trim().toLowerCase();
        var shown = 0;
        $('#pdmProjectList li').each(function() {
          var b = $(this).find('.pdm-project')[0];
          if (!b) return;
          var ok = q === '' || (b.dataset.name + ' ' + b.dataset.dept).toLowerCase().indexOf(q) > -1;
          this.hidden = !ok;
          if (ok) shown++;
        });
        $('.pdm-projects__title').text('List of Projects (' + shown + ')');
      }

      $page.on('input', '#pdmProjectSearch', searchList);

      $page.on('click', '#pdmListToggle', function() {
        var collapsed = document.getElementById('pdmProjects').classList.toggle('is-collapsed');
        document.getElementById('pdmLayout').classList.toggle('is-list-collapsed', collapsed);
        this.setAttribute('aria-expanded', String(!collapsed));
      });

      $page.on('click', '.pdm-project', function() {
        selectProject(this.dataset.id);
      });

      /* ===============================================================
         AJAX 2: project detail   |   AJAX 3: remarks
      =============================================================== */
      function selectProject(id) {
        var $btn = $('.pdm-project[data-id="' + id + '"]');
        if (!$btn.length) return;
        activeProjectId = id;
        $('.pdm-project.is-active').removeClass('is-active');
        $btn.addClass('is-active');
        loadProjectDetail(id);
        loadRemarks(id);
      }

      function loadProjectDetail(id) {
        if (detailXhr) detailXhr.abort();
        closeZoom();
        $('#pdmDetail').html('<div class="pdm-empty"><h4>Loading project...</h4></div>');
        detailXhr = $.post(ENDPOINT.detail, {
          project_id: id
        }, function(html) {
          $('#pdmDetail').html(html);
          renderTimeline();
        }, 'html').fail(function(jq, status) {
          if (status === 'abort') return;
          $('#pdmDetail').html('<div class="alert alert-danger m-3">Could not load the project details.</div>');
        });
      }

      function loadRemarks(id) {
        if (remarkXhr) remarkXhr.abort();
        remarkXhr = $.post(ENDPOINT.remarks, {
          project_id: id
        }, function(html) {
          $('#pdmTimeline').html(html);
          filterRemarks(remarkScope);
        }, 'html');
      }

      function filterRemarks(scope) {
        remarkScope = scope;
        var shown = 0;
        $('#pdmTimeline .pdm-timeline__item').each(function() {
          var match = this.dataset.type === scope;
          this.hidden = !match;
          if (match) shown++;
        });
        $('#pdmTimelineEmpty').prop('hidden', shown > 0);
        $('.pdm-segment__btn').each(function() {
          var on = this.dataset.remarkFilter === scope;
          this.classList.toggle('is-active', on);
          this.setAttribute('aria-pressed', String(on));
        });
      }

      $page.on('click', '.pdm-segment__btn', function() {
        filterRemarks(this.dataset.remarkFilter);
      });

      /* ===============================================================
         TIMELINE (Highcharts) – data comes from data-timeline JSON
      =============================================================== */
      function renderTimeline() {
        var el = document.getElementById('timelineContainer');
        if (!el || !window.Highcharts) return;

        // same boundaries / colour rules as the Project Review page
        var MIN_GRAPH_DATE = Date.UTC(2025, 0, 1); // 01-01-2025
        var MAX_GRAPH_DATE = Date.UTC(2027, 11, 31); // 31-12-2027
        var TODAY = new Date().getTime();

        var t = JSON.parse(el.dataset.timeline || '{}');
        var actualProgressPercentage = parseFloat(t.progress) || 0;

        // [start, end] -> bar, clamped to the graph boundaries (red when the end overshoots)
        function processTimelineData(range, standardColor) {
          if (!range) {
            return {
              low: MIN_GRAPH_DATE,
              high: MIN_GRAPH_DATE,
              color: '#e0e0e0'
            };
          }
          var s = range[0].split('-'),
            e = range[1].split('-');
          var start = Date.UTC(+s[0], +s[1] - 1, +s[2]);
          var end = Date.UTC(+e[0], +e[1] - 1, +e[2]);
          var barColor = standardColor;

          if (start < MIN_GRAPH_DATE) start = MIN_GRAPH_DATE;
          if (end > MAX_GRAPH_DATE) {
            end = MAX_GRAPH_DATE;
            barColor = '#FF4560';
          }
          return {
            low: start,
            high: end,
            color: barColor
          };
        }

        var contractData = processTimelineData(t.contract, '#775DD0'); // purple
        var planData = processTimelineData(t.plan, '#00E396'); // green
        var actualCompletedHigh = planData.low + ((planData.high - planData.low) * (actualProgressPercentage / 100));

        Highcharts.chart('timelineContainer', {
          chart: {
            type: 'columnrange',
            inverted: true,
            height: 120
          },
          title: {
            text: null
          },
          credits: {
            enabled: false
          },
          legend: {
            enabled: false
          },
          xAxis: {
            categories: ['Contract', 'Plan', 'Actual'],
            lineWidth: 1,
            gridLineWidth: 0,
            labels: {
              style: {
                fontSize: '12px',
                fontWeight: 'bold',
                color: '#333'
              }
            }
          },
          yAxis: {
            type: 'datetime',
            min: MIN_GRAPH_DATE,
            max: MAX_GRAPH_DATE,
            opposite: true,
            tickInterval: 3 * 30 * 24 * 3600 * 1000,
            title: {
              text: null
            },
            gridLineWidth: 1,
            labels: {
              format: '{value:%b-%y}',
              style: {
                fontWeight: 'bold',
                color: '#333',
                fontSize: '11px'
              }
            },
            plotLines: [{
              color: '#008FFB',
              width: 2,
              value: TODAY,
              zIndex: 5,
              label: {
                text: 'Today',
                align: 'center',
                verticalAlign: 'bottom',
                rotation: 0,
                y: 10,
                style: {
                  color: '#008FFB',
                  fontWeight: 'bold',
                  fontSize: '10px'
                }
              }
            }]
          },
          plotOptions: {
            columnrange: {
              borderRadius: 2,
              pointWidth: 8,
              grouping: false,
              dataLabels: {
                enabled: false
              }
            }
          },
          tooltip: {
            formatter: function() {
              var extra = '';
              if (this.point.isActualCompleted) {
                extra = '<br/>Progress: <b>' + actualProgressPercentage + '% Completed</b>';
              } else if (this.point.isActualRemaining) {
                extra = '<br/>Progress: <b>Remaining</b>';
              }
              return '<b>' + this.x + ' Timeline</b><br/>Start: ' + Highcharts.dateFormat('%b-%y', this.point.low) +
                '<br/>End: ' + Highcharts.dateFormat('%b-%y', this.point.high) + extra;
            }
          },
          series: [{
            name: 'Timeline',
            data: [{
                x: 0,
                low: contractData.low,
                high: contractData.high,
                color: contractData.color
              },
              {
                x: 1,
                low: planData.low,
                high: planData.high,
                color: planData.color
              },
              {
                x: 2,
                low: actualCompletedHigh,
                high: planData.high,
                color: '#A9A9A9',
                isActualRemaining: true
              },
              {
                x: 2,
                low: planData.low,
                high: actualCompletedHigh,
                color: '#006400',
                isActualCompleted: true
              }
            ]
          }]
        });
      }

      /* ===============================================================
         TABS, ACTIONS DROPDOWN (inside the detail partial -> delegated)
      =============================================================== */
      $page.on('click', '.pdm-tab', function() {
        var tab = this;
        $('.pdm-tab').each(function() {
          var on = this === tab;
          this.classList.toggle('is-active', on);
          this.setAttribute('aria-selected', String(on));
        });
        $('.pdm-tabpanel').each(function() {
          this.classList.toggle('is-active', this.dataset.panel === tab.dataset.tab);
        });
        if (tab.dataset.tab === 'photos') loadPhotos();
      });

      // Photos tab: load once per opened project, then start the lightbox
      var photoLightbox = null;

      function loadPhotos() {
        var $body = $('#pdmPhotosBody');
        if (!$body.length || $body.data('loaded')) return;
        $body.data('loaded', true).html('<div class="pdm-empty"><h4>Loading photos...</h4></div>');
        $.post(ENDPOINT.photos, {
          project_id: $body.data('project-id')
        }, function(html) {
          $body.html(html);
          if (photoLightbox) photoLightbox.destroy();
          if (window.GLightbox) photoLightbox = GLightbox({
            selector: '#pdmPhotosBody .glightbox'
          });
        }, 'html').fail(function() {
          $body.data('loaded', false).html('<div class="alert alert-danger m-3">Could not load photos.</div>');
        });
      }

      function setActions(open) {
        var actions = document.getElementById('pdmActions');
        if (!actions) return;
        actions.classList.toggle('is-open', open);
        actions.querySelector('button').setAttribute('aria-expanded', String(open));
      }

      $page.on('click', '#pdmActions > button', function() {
        setActions(!document.getElementById('pdmActions').classList.contains('is-open'));
      });

      /* ===============================================================
         MODALS
      =============================================================== */
      function openModal(el) {
        closeModal();
        el.hidden = false;
        openModalEl = el;
        var first = el.querySelector('input, textarea, select, button');
        if (first) first.focus();
      }

      function closeModal() {
        if (!openModalEl) return;
        openModalEl.hidden = true;
        openModalEl = null;
      }

      $page.on('click', '.pdm-modal', function(e) {
        if (e.target === this || $(e.target).closest('[data-modal-close]').length) closeModal();
      });

      /* stat cards -> list of projects in that bucket */
      function statMatches(stat, status) {
        if (stat === 'all') return true;
        if (stat === 'delayed_all') return status !== 'track';
        return status === stat;
      }

      $page.on('click', '.pdm-stat', function() {
        var link = $(this).find('.pdm-stat__link[data-stat]')[0];
        if (!link) return;
        var statModal = document.getElementById('pdmStatModal');
        var n = 0;
        $(statModal).find('#pdmStatModalRows tr').each(function() {
          var show = statMatches(link.dataset.stat, this.dataset.status);
          this.hidden = !show;
          if (show) this.firstElementChild.textContent = ++n;
        });
        $(statModal).find('#pdmStatModalTitle span').text(link.dataset.title);
        document.getElementById('pdmStatModalCount').textContent = n + (n === 1 ? ' project' : ' projects');
        openModal(statModal);
      });

      $page.on('keydown', '.pdm-stat', function(e) {
        if (e.target === this && (e.key === 'Enter' || e.key === ' ')) {
          e.preventDefault();
          $(this).find('.pdm-stat__link[data-stat]')[0].click();
        }
      });

      /* ===============================================================
         REMARKS: save (project-wise form + task-wise modal) and view
      =============================================================== */
      function postRemark(payload, errEl, $submit, scope, onSaved) {
        payload.project_id = activeProjectId;
        $submit.prop('disabled', true);
        $.post(ENDPOINT.save, payload, null, 'json')
          .done(function(res) {
            if (res.status !== 1) {
              showError(errEl, res.msg);
              return;
            }
            showError(errEl, '');
            closeModal();
            if (onSaved) onSaved();
            remarkScope = scope;
            // a "Delay Reason" can change the project's status -> refresh everything, else only the remarks
            if (payload.remark_type === 'Delay Reason') {
              loadDelayMonitoring();
            } else {
              loadRemarks(activeProjectId);
            }
          })
          .fail(function() {
            showError(errEl, 'Server error. Please try again.');
          })
          .always(function() {
            $submit.prop('disabled', false);
          });
      }

      // project-wise remark (right-hand form)
      $page.on('submit', '#pdmAddPanel', function(e) {
        e.preventDefault();
        var err = document.getElementById('pdmAddError');
        var text = $('#pdmRemarkText').val().trim();
        var type = $('#pdmRemarkType').val();
        if (!activeProjectId) {
          showError(err, 'Please select a project first.');
          return;
        }
        if (!text || !type) {
          showError(err, 'Please enter the remark and select a remark type.');
          return;
        }
        postRemark({
          remark: text,
          remark_type: type,
          ref_type: 'project',
          ref_id: 0
        }, err, $(this).find('[type="submit"]'), 'project', function() {
          // clear the form only after the server confirmed the save
          $('#pdmRemarkText').val('');
          $('#pdmRemarkType').val('');
        });
      });

      // task / activity-wise remark (modal)
      $page.on('click', '.pdm-row-add', function() {
        remarkRow = this.closest('tr');
        document.getElementById('pdmRemarkModalTask').textContent = remarkRow.dataset.task;
        document.getElementById('pdmModalRemark').value = '';
        document.getElementById('pdmModalType').value = '';
        showError(document.getElementById('pdmRemarkModalError'), '');
        openModal(document.getElementById('pdmRemarkModal'));
      });

      $page.on('submit', '#pdmRemarkModalForm', function(e) {
        e.preventDefault();
        var err = document.getElementById('pdmRemarkModalError');
        var text = $('#pdmModalRemark').val().trim();
        var type = $('#pdmModalType').val();
        if (!text || !type) {
          showError(err, 'Please enter the remark and select a remark type.');
          return;
        }
        postRemark({
          remark: text,
          remark_type: type,
          ref_type: remarkRow.dataset.refType,
          ref_id: remarkRow.dataset.refId
        }, err, $(this).find('[type="submit"]'), 'task');
      });

      // view remarks of one task / activity (taken from the already loaded timeline)
      $page.on('click', '.pdm-row-view', function() {
        var row = this.closest('tr');
        var list = document.getElementById('pdmViewList');
        list.innerHTML = '';
        document.getElementById('pdmViewModalTask').textContent = row.dataset.task;
        var found = 0;
        $('#pdmTimeline .pdm-timeline__item').each(function() {
          if (this.dataset.ref !== row.dataset.ref) return;
          var li = document.createElement('li');
          li.appendChild(this.querySelector('.pdm-timeline__card').cloneNode(true));
          list.appendChild(li);
          found++;
        });
        if (!found) {
          var empty = document.createElement('li');
          empty.className = 'pdm-viewlist__empty';
          empty.textContent = 'No remarks added for this task yet.';
          list.appendChild(empty);
        }
        openModal(document.getElementById('pdmViewModal'));
      });

      /* ===============================================================
         ZOOM + FULL SCREEN
      =============================================================== */
      function closeZoom() {
        if (!zoomed) return;
        zoomed.classList.remove('is-zoomed');
        $('#pdmZoomBackdrop').removeClass('is-visible');
        zoomed = null;
      }

      $page.on('click', '.pdm-zoom', function() {
        var target = document.querySelector(this.dataset.zoom);
        var wasOpen = zoomed === target;
        closeZoom();
        if (!wasOpen && target) {
          target.classList.add('is-zoomed');
          $('#pdmZoomBackdrop').addClass('is-visible');
          zoomed = target;
        }
      });

      $page.on('click', '#pdmZoomBackdrop', closeZoom);

      function setFullscreen(on) {
        page.classList.toggle('is-fullscreen', on);
        document.body.classList.toggle('pdm-lock', on);
        fsBtn.setAttribute('aria-pressed', String(on));
        fsBtn.querySelector('i').className = on ? 'fas fa-compress' : 'fas fa-expand';
        fsBtn.querySelector('span').textContent = on ? 'Exit Full Screen' : 'Full Screen';
      }

      fsBtn.addEventListener('click', function() {
        var on = !page.classList.contains('is-fullscreen');
        setFullscreen(on);
        if (on && page.requestFullscreen) {
          page.requestFullscreen().catch(function() {});
        } else if (!on && document.fullscreenElement) {
          document.exitFullscreen();
        }
      });

      document.addEventListener('fullscreenchange', function() {
        if (!document.fullscreenElement && page.classList.contains('is-fullscreen')) setFullscreen(false);
      });

      /* ===============================================================
         GLOBAL LISTENERS (bound once)
      =============================================================== */
      document.addEventListener('click', function(e) {
        if (!$(e.target).closest('#pdmActions').length) setActions(false);
      });

      document.addEventListener('keydown', function(e) {
        if (e.key !== 'Escape') return;
        setActions(false);
        if (openModalEl) {
          closeModal();
          return;
        }
        if (zoomed) {
          closeZoom();
        } else if (page.classList.contains('is-fullscreen')) {
          setFullscreen(false);
        }
      });

      /* first load */
      loadDelayMonitoring();
    });
  </script>
</body>

</html>