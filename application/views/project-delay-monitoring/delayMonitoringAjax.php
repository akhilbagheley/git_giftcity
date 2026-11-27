<?php
/*
 * AJAX PARTIAL – loaded into #pdmAjaxContent by ProjectDelayMonitring/ajaxContent.
 * HTML only (no <script>): all behaviour lives in index.php using delegated events.
 *
 * Variables from the controller:
 *   $pdmStats     total / track / delayed / submitted / pending / p15 / p30 / p60
 *   $pdmProjects  decorated project rows (each has in_list = shown in the list or not)
 *   $remarkTypes  remark type options
 */
$pdmStatus = [
  'track'   => ['On Track', 'pdm-badge--track'],
  'delayed' => ['Delayed', 'pdm-badge--delayed'],
  'pending' => ['Reason Pending', 'pdm-badge--pending'],
];

$pdmProjects = $pdmProjects ?? [];
$listed      = array_values(array_filter($pdmProjects, fn($p) => !empty($p['in_list'])));
?>

<section class="pdm-stats" aria-label="Summary">
  <article class="pdm-stat pdm-stat--total" tabindex="0" role="button">
    <span class="pdm-stat__icon"><i class="fas fa-layer-group"></i></span>
    <div class="pdm-stat__body">
      <h3>Total Project</h3>
      <strong><?= (int) $pdmStats['total']; ?></strong>
      <a href="javascript:void(0);" class="pdm-stat__link" data-stat="all" data-title="Total Projects">View Details <i class="fas fa-arrow-right"></i></a>
    </div>
  </article>
  <article class="pdm-stat pdm-stat--ontime" tabindex="0" role="button">
    <span class="pdm-stat__icon"><i class="fas fa-check"></i></span>
    <div class="pdm-stat__body">
      <h3>On Time Project</h3>
      <strong><?= (int) $pdmStats['track']; ?></strong>
      <a href="javascript:void(0);" class="pdm-stat__link" data-stat="track" data-title="On Time Projects">View Details <i class="fas fa-arrow-right"></i></a>
    </div>
  </article>
  <article class="pdm-stat pdm-stat--delayed" tabindex="0" role="button">
    <span class="pdm-stat__icon"><i class="fas fa-clock"></i></span>
    <div class="pdm-stat__body">
      <h3>Delayed Projects</h3>
      <strong><?= (int) $pdmStats['delayed']; ?></strong>
      <a href="javascript:void(0);" class="pdm-stat__link" data-stat="delayed_all" data-title="Delayed Projects">View Details <i class="fas fa-arrow-right"></i></a>
    </div>
  </article>
  <article class="pdm-stat pdm-stat--submitted" tabindex="0" role="button">
    <span class="pdm-stat__icon"><i class="fas fa-clipboard-list"></i></span>
    <div class="pdm-stat__body">
      <h3>Reason Submitted</h3>
      <strong><?= (int) $pdmStats['submitted']; ?></strong>
      <a href="javascript:void(0);" class="pdm-stat__link" data-stat="delayed" data-title="Reason Submitted">View Details <i class="fas fa-arrow-right"></i></a>
    </div>
  </article>
  <article class="pdm-stat pdm-stat--pending" tabindex="0" role="button">
    <span class="pdm-stat__icon"><i class="fas fa-exclamation-triangle"></i></span>
    <div class="pdm-stat__body">
      <h3>Reason Pending <strong class="pdm-stat__total"><?= (int) $pdmStats['pending']; ?></strong></h3>
      <div class="pdm-stat__pend">
        <div class="pdm-stat__split">
          <div><span>&gt; 15 Days</span><strong><?= (int) $pdmStats['p15']; ?></strong></div>
          <div><span>&gt; 30 Days</span><strong><?= (int) $pdmStats['p30']; ?></strong></div>
          <div><span>&gt; 60 Days</span><strong><?= (int) $pdmStats['p60']; ?></strong></div>
        </div>
      </div>
      <a href="javascript:void(0);" class="pdm-stat__link" data-stat="pending" data-title="Reason Pending">View Details <i class="fas fa-arrow-right"></i></a>
    </div>
  </article>
</section>

<div class="pdm-layout" id="pdmLayout">

  <!-- ===================== PROJECT LIST ===================== -->
  <aside class="pdm-projects" id="pdmProjects" aria-label="List of projects">
    <div class="pdm-panel__head pdm-projects__head">
      <h3 class="pdm-projects__title">List of Projects (<?= count($listed); ?>)</h3>
      <button type="button" class="pdm-icon-btn text-blue" id="pdmListToggle" aria-expanded="true" aria-controls="pdmProjectBody" title="Collapse / expand project list">
        <i class="fas fa-list"></i>
      </button>
    </div>
    <div class="pdm-projects__body" id="pdmProjectBody">
      <div class="pdm-search">
        <i class="fas fa-search"></i>
        <input type="search" id="pdmProjectSearch" placeholder="Search project or department..." autocomplete="off">
      </div>
      <ul class="pdm-projects__list" id="pdmProjectList">
        <?php if (empty($listed)) : ?>
          <li class="pdm-viewlist__empty">No projects found for the selected filters.</li>
        <?php endif; ?>
        <?php foreach ($listed as $i => $p) : ?>
          <li>
            <button type="button" class="pdm-project"
              data-id="<?= (int) $p['project_id']; ?>"
              data-name="<?= html_escape($p['project_title']); ?>"
              data-dept="<?= html_escape($p['department_name']); ?>"
              data-status="<?= html_escape($p['status']); ?>"
              data-age="<?= (int) $p['pending_age']; ?>"
              title="<?= html_escape($p['project_title']); ?>">
              <span class="pdm-project__no"><?= $i + 1; ?></span>
              <span class="pdm-project__info">
                <strong><?= html_escape($p['project_title']); ?></strong>
                <small><?= html_escape($p['department_name']); ?></small>
              </span>
              <span class="pdm-badge <?= $pdmStatus[$p['status']][1]; ?>"><?= $pdmStatus[$p['status']][0]; ?></span>
            </button>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </aside>

  <!-- ===================== DETAIL (filled by projectDetailAjax) ===================== -->
  <section class="pdm-detail" id="pdmDetail" aria-label="Project details">
    <div class="pdm-empty">
      <span class="pdm-empty__icon"><i class="fas fa-project-diagram"></i></span>
      <h4><?= empty($listed) ? 'No project to show' : 'Loading project...'; ?></h4>
    </div>
  </section>

  <!-- ===================== REMARKS ===================== -->
  <aside class="pdm-side" aria-label="Remarks">
    <div class="pdm-panel pdm-remarks" id="pdmRemarksPanel">
      <div class="pdm-panel__head">
        <h3><i class="fas fa-history"></i> Previous Remarks</h3><button type="button" class="pdm-zoom pdm-zoom--light" data-zoom="#pdmRemarksPanel">Zoom</button>
      </div>
      <div class="pdm-segment" role="group" aria-label="Filter remarks">
        <button type="button" class="pdm-segment__btn is-active" data-remark-filter="project" aria-pressed="true"><i class="fas fa-project-diagram"></i> Project Wise</button>
        <button type="button" class="pdm-segment__btn" data-remark-filter="task" aria-pressed="false"><i class="fas fa-tasks"></i> Task Wise</button>
      </div>
      <ul class="pdm-timeline" id="pdmTimeline"></ul>
    </div>

    <?php if (!empty($canAddDelayMonitoringRemark)) : ?>
    <form class="pdm-panel pdm-add" id="pdmAddPanel" novalidate>
      <div class="pdm-panel__head">
        <h3><i class="far fa-comment-dots"></i> Add Latest Remarks</h3><button type="button" class="pdm-zoom pdm-zoom--light" data-zoom="#pdmAddPanel">Zoom</button>
      </div>
      <div class="pdm-add__body">
        <label class="sr-only" for="pdmRemarkText">Remarks</label>
        <textarea id="pdmRemarkText" rows="3" maxlength="2000" placeholder="Enter your remarks here... (What, When, Who, That Physical Progress, Next Steps)"></textarea>
        <label class="sr-only" for="pdmRemarkType">Remark type</label>
        <select id="pdmRemarkType">
          <option value="">Select Remark Type</option>
          <?php foreach ($remarkTypes as $t) : ?>
            <option value="<?= html_escape($t); ?>"><?= html_escape($t); ?></option>
          <?php endforeach; ?>
        </select>
        <p class="pdm-modal__error" id="pdmAddError" hidden></p>
        <button type="submit" class="pdm-btn pdm-btn--orange pdm-btn--block"><i class="fas fa-paper-plane"></i> Submit Remarks</button>
      </div>
    </form>
    <?php endif; ?>
  </aside>

</div>

<!-- ===================== MODAL: add task / activity remark ===================== -->
<?php if (!empty($canAddDelayMonitoringRemark)) : ?>
<div class="pdm-modal" id="pdmRemarkModal" role="dialog" aria-modal="true" aria-labelledby="pdmRemarkModalTitle" hidden>
  <div class="pdm-modal__dialog">
    <div class="pdm-modal__head">
      <h3 id="pdmRemarkModalTitle"><i class="far fa-comment-dots"></i> Add Remark</h3>
      <button type="button" class="pdm-modal__close" data-modal-close aria-label="Close">&times;</button>
    </div>
    <form class="pdm-modal__body" id="pdmRemarkModalForm" novalidate>
      <p class="pdm-modal__task"><i class="fas fa-tasks"></i> <span id="pdmRemarkModalTask"></span></p>
      <label for="pdmModalRemark">Remark <em>*</em></label>
      <textarea id="pdmModalRemark" rows="4" maxlength="2000" placeholder="What, When, Who, Physical Progress, Next Steps"></textarea>
      <label for="pdmModalType">Remark Type <em>*</em></label>
      <select id="pdmModalType">
        <option value="">Select Remark Type</option>
        <?php foreach ($remarkTypes as $t) : ?>
          <option value="<?= html_escape($t); ?>"><?= html_escape($t); ?></option>
        <?php endforeach; ?>
      </select>
      <p class="pdm-modal__error" id="pdmRemarkModalError" hidden></p>
      <div class="pdm-modal__foot">
        <button type="button" class="pdm-btn pdm-btn--outline" data-modal-close>Cancel</button>
        <button type="submit" class="pdm-btn pdm-btn--orange"><i class="fas fa-paper-plane"></i> Save Remark</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<!-- ===================== MODAL: view task remarks ===================== -->
<div class="pdm-modal" id="pdmViewModal" role="dialog" aria-modal="true" aria-labelledby="pdmViewModalTitle" hidden>
  <div class="pdm-modal__dialog">
    <div class="pdm-modal__head">
      <h3 id="pdmViewModalTitle"><i class="far fa-eye"></i> View Remark</h3>
      <button type="button" class="pdm-modal__close" data-modal-close aria-label="Close">&times;</button>
    </div>
    <div class="pdm-modal__body">
      <p class="pdm-modal__task"><i class="fas fa-tasks"></i> <span id="pdmViewModalTask"></span></p>
      <ul class="pdm-viewlist" id="pdmViewList"></ul>
      <div class="pdm-modal__foot">
        <button type="button" class="pdm-btn pdm-btn--outline" data-modal-close>Close</button>
      </div>
    </div>
  </div>
</div>

<!-- ===================== MODAL: stat card details (all projects of the stat set) ===================== -->
<div class="pdm-modal" id="pdmStatModal" role="dialog" aria-modal="true" aria-labelledby="pdmStatModalTitle" hidden>
  <div class="pdm-modal__dialog pdm-modal__dialog--wide">
    <div class="pdm-modal__head">
      <h3 id="pdmStatModalTitle"><i class="fas fa-list-alt"></i> <span></span></h3>
      <button type="button" class="pdm-modal__close" data-modal-close aria-label="Close">&times;</button>
    </div>
    <div class="pdm-modal__body">
      <p class="pdm-modal__task"><i class="fas fa-project-diagram"></i> <span id="pdmStatModalCount"></span></p>
      <div class="pdm-table-wrap">
        <table class="pdm-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Project</th>
              <th>Department</th>
              <th>Status</th>
              <th>Pending (days)</th>
            </tr>
          </thead>
          <tbody id="pdmStatModalRows">
            <?php foreach ($pdmProjects as $p) : ?>
              <tr data-status="<?= html_escape($p['status']); ?>">
                <td></td>
                <td><?= html_escape($p['project_title']); ?></td>
                <td><?= html_escape($p['department_name']); ?></td>
                <td><span class="pdm-badge <?= $pdmStatus[$p['status']][1]; ?>"><?= $pdmStatus[$p['status']][0]; ?></span></td>
                <td><?= $p['status'] === 'pending' ? (int) $p['pending_age'] : '&ndash;'; ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="pdm-modal__foot">
        <button type="button" class="pdm-btn pdm-btn--outline" data-modal-close>Close</button>
      </div>
    </div>
  </div>
</div>

<div class="pdm-zoom-backdrop" id="pdmZoomBackdrop"></div>