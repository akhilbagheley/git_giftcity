<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Agency Ranking Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php $this->load->view('common/dashhead'); ?>
</head>

<body>
  <?php $this->load->view('common/dashheader'); ?>
  <?php
  function v($row, $key)
  {
    return $row[$key] ?? 0;
  }
  ?>

  <main>
    <div class="page-header-view py-2 mb-0">
      <div class="container-fluid">
        <div class="page-top-title page-header m-0">
          <h2>
             <?= $this->lang->line('menu_project_ranking'); ?>  
          </h2>
          <div class="btn-toolbar"> 
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#rankingMethodologyModal">
              <i class="fa fa-bars"></i><span class="btn-text"> <?= $this->lang->line('ranking_methodology_btn'); ?></span>
            </button> 
          </div>
        </div>
      </div>
    </div>

  

    <div class="project-ranking-page">
      <div class="container-fluid">

      </div>
    </div>

    <div class="container-fluid py-3">

      <div class="ranking-header d-flex fw-bold border-bottom mb-2">
        <div class="col">Rank</div>
        <div class="col">Agency</div>
        <div class="col">Projects</div>
        <div class="col">Avg Marks / 1000</div>
        <div class="col"></div>
      </div>

      <?php foreach ($ranking as $row): ?>
        <?php
        $rankNum = (int)filter_var($row['rank'], FILTER_SANITIZE_NUMBER_INT);
        $rowClass = ($rankNum <= 3 ? 'green' : ($rankNum <= 10 ? 'yellow' : 'red'));
        ?>

        <div class="ranking-row d-flex <?= $rowClass ?>">
          <div class="col"><?= $row['rank'] ?></div>
          <div class="col"><?= $row['agency_name'] ?></div>
          <div class="col"><?= str_pad($row['total_projects'], 2, '0', STR_PAD_LEFT) ?></div>
          <div class="col"><?= number_format($row['avg_marks'], 2) ?></div>
        </div>

        <div class="accordion-content">
          <div class="accordion-table-wrapper">

            <div class="d-flex justify-content-between mb-2">
              <h6 class="fw-bold">Summary – <?= htmlspecialchars($row['agency_name']) ?></h6>
              <button class="btn btn-sm btn-primary view-projects"
                data-agency-id="<?= $row['executing_agency_id'] ?>"
                data-agency-name="<?= htmlspecialchars($row['agency_name']) ?>">
                👁 View Project Wise Marks
              </button>
            </div>

            <!-- PROCESS TABLE -->
            <table class="table table-bordered table-sm">
              <thead class="table-light">
                <tr>
                  <th></th>
                  <th>DPR</th>
                  <th>Tech</th>
                  <th>Admin</th>
                  <th>Tender</th>
                  <th>Tech Eval</th>
                  <th>Fin Eval</th>
                  <th>Fin San</th>
                  <th>LOI</th>
                  <th>Agr</th>
                  <th>WO</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><b>Project Considered</b></td>
                  <td><?= v($row, 'pc_dpr') ?></td>
                  <td><?= v($row, 'pc_tech') ?></td>
                  <td><?= v($row, 'pc_admin') ?></td>
                  <td><?= v($row, 'pc_tender') ?></td>
                  <td><?= v($row, 'pc_tech_eval') ?></td>
                  <td><?= v($row, 'pc_fin_eval') ?></td>
                  <td><?= v($row, 'pc_fin_san') ?></td>
                  <td><?= v($row, 'pc_loi') ?></td>
                  <td><?= v($row, 'pc_agr') ?></td>
                  <td><?= v($row, 'pc_wo') ?></td>
                </tr>

                <tr class="row-received">
                  <td>Received</td>
                  <td><?= v($row, 'dpr_score') ?></td>
                  <td><?= v($row, 'technical_sanction_score') ?></td>
                  <td><?= v($row, 'administrative_sanction_score') ?></td>
                  <td><?= v($row, 'tender_score') ?></td>
                  <td><?= v($row, 'technical_evaluation_score') ?></td>
                  <td><?= v($row, 'financial_evaluation_score') ?></td>
                  <td><?= v($row, 'financial_sanction_score') ?></td>
                  <td><?= v($row, 'loi_score') ?></td>
                  <td><?= v($row, 'agreement_score') ?></td>
                  <td><?= v($row, 'work_order_score') ?></td>
                </tr>

                <tr class="row-max">
                  <td>Max</td>
                  <td>40</td>
                  <td>20</td>
                  <td>30</td>
                  <td>100</td>
                  <td>30</td>
                  <td>30</td>
                  <td>40</td>
                  <td>20</td>
                  <td>40</td>
                  <td>50</td>
                </tr>
              </tbody>
            </table>

            <!-- COMPLIANCE + PHYSICAL -->
            <table class="marks-table">
              <thead>
                <tr>
                  <th></th>
                  <th>Project Plan</th>
                  <th>Physical</th>
                  <th>Docs</th>
                  <th>Photos</th>
                  <th>NOC</th>
                  <th>Remarks</th>
                  <th>KML</th>
                </tr>
              </thead>
              <tbody>

                <tr>
                  <td class="row-label">Project Considered</td>
                  <td><?= v($row, 'pc_dpr') ?></td>
                  <td><?= v($row, 'pc_wo') ?></td>
                  <td><?= v($row, 'total_projects') ?></td>
                  <td><?= v($row, 'total_projects') ?></td>
                  <td><?= v($row, 'total_projects') ?></td>
                  <td><?= v($row, 'total_projects') ?></td>
                  <td><?= v($row, 'total_projects') ?></td>
                </tr>

                <tr class="max-marks">
                  <td class="row-label">Max Marks</td>
                  <td>50</td>
                  <td>400</td>
                  <td>50</td>
                  <td>30</td>
                  <td>20</td>
                  <td>25</td>
                  <td>25</td>
                </tr>

                <tr class="marks-received">
                  <td class="row-label">Marks Received</td>
                  <td><?= v($row, 'dpr_score') ?></td>
                  <td><?= v($row, 'physical_progress_score') ?></td>
                  <td><?= v($row, 'docs_marks') ?></td>
                  <td><?= v($row, 'photos_marks') ?></td>
                  <td><?= v($row, 'noc_marks') ?></td>
                  <td><?= v($row, 'remarks_marks') ?></td>
                  <td><?= v($row, 'kml_marks') ?></td>
                </tr>

              </tbody>
            </table>

            <table class="table table-bordered table-sm mt-2">
              <tr>
                <th>Final Score</th>
                <th>Average Marks</th>
              </tr>
              <tr>
                <td><?= number_format($row['final_score'], 2) ?>/1000</td>
                <td><?= number_format($row['avg_marks'], 2) ?></td>
              </tr>
            </table>

          </div>
        </div>

      <?php endforeach; ?>

    </div>
  </main>

  <?php $this->load->view('common/dashfooter'); ?>
  <?php $this->load->view('common/dashfoot'); ?>

  <script>
    document.querySelectorAll('.ranking-row').forEach(r => {
      r.addEventListener('click', () => {
        const acc = r.nextElementSibling;
        document.querySelectorAll('.accordion-content.open').forEach(a => a !== acc && a.classList.remove('open'));
        acc.classList.toggle('open');
      });
    });

    document.addEventListener('click', e => {
      const btn = e.target.closest('.view-projects');
      if (!btn) return;
      e.stopPropagation();
    });
  </script>



  <!-- <script>
    document.addEventListener('click', function(e) {

      const btn = e.target.closest('.view-projects');
      if (!btn) return;

      e.stopPropagation();

      const agencyId = btn.dataset.agencyId;
      // const agencyId = 234;
      const agencyName = btn.dataset.agencyName;

      document.getElementById('modalAgencyName').innerText = agencyName;
      document.getElementById('projectBreakupBody').innerHTML =
        `<tr><td colspan="11" class="text-center">Loading...</td></tr>`;

      fetch("<?= base_url('ProjectRanking/projectBreakup') ?>", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded"
          },
          body: "agency_id=" + agencyId
        })
        .then(res => res.json())
        .then(res => {
          if (!res.status) return;

          let html = '';
          res.data.forEach(p => {
            html += `
        <tr>
          <td>${p.project_name}</td>
          <td>${p.dpr}</td>
          <td>${p.tech}</td>
          <td>${p.admin}</td>
          <td>${p.tender}</td>
          <td>${p.physical.toFixed(2)}</td>
          <td>${p.docs ?? 0}</td>
          <td>${p.photos ?? 0}</td>
          <td>${p.noc ?? 0}</td>
          <td>${p.kml ?? 0}</td>
          <td><strong>${p.final.toFixed(2)}</strong></td>
        </tr>`;
          });

          document.getElementById('projectBreakupBody').innerHTML = html;
        });

      new bootstrap.Modal(document.getElementById('projectBreakupModal')).show();
    });
  </script> -->

  <div class="modal fade" id="projectBreakupModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">
            Project-wise Score Breakup – <span id="modalAgencyName"></span>
          </h5>
          <!-- <button type="button" class="btn-close" data-bs-dismiss="modal"></button> -->
          <button type="button" class="close btn-primary btn-outline-primary" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>

        </div>

        <div class="modal-body">
          <div class="table-responsive">
            <table class="table table-bordered table-sm">
              <thead class="table-light">
                <tr>
                  <th rowspan="2">Project</th>

                  <!-- PROCESS -->
                  <th colspan="10" class="text-center">Process Marks</th>

                  <!-- COMPLIANCE -->
                  <th colspan="4" class="text-center">Compliance</th>

                  <th rowspan="2">Physical<br>(/400)</th>
                  <th rowspan="2">Final</th>
                </tr>
                <tr>
                  <th>DPR</th>
                  <th>Tech</th>
                  <th>Admin</th>
                  <th>Tender</th>
                  <th>Tech Eval</th>
                  <th>Fin Eval</th>
                  <th>Fin San</th>
                  <th>LOI</th>
                  <th>Agr</th>
                  <th>WO</th>

                  <th>Docs</th>
                  <th>Photos</th>
                  <th>NOC</th>
                  <th>KML</th>
                </tr>
              </thead>

              <tbody id="projectBreakupBody">
                <tr>
                  <td colspan="17" class="text-center">Loading...</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>
  </div>


  <script>
    document.addEventListener('click', function(e) {

      const btn = e.target.closest('.view-projects');
      if (!btn) return;

      e.stopPropagation();

      const agencyId = btn.dataset.agencyId;
      const agencyName = btn.dataset.agencyName;

      document.getElementById('modalAgencyName').innerText = agencyName;
      document.getElementById('projectBreakupBody').innerHTML =
        `<tr><td colspan="17" class="text-center">Loading...</td></tr>`;

      fetch("<?= base_url('ProjectRanking/projectBreakup') ?>", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded"
          },
          body: "agency_id=" + agencyId
        })
        .then(res => res.json())
        .then(res => {
          if (!res.status) return;

          let html = '';
          res.data.forEach(p => {
            html += `
        <tr>
          <td>${p.project_name}</td>

          <td>${p.dpr}</td>
          <td>${p.tech}</td>
          <td>${p.admin}</td>
          <td>${p.tender}</td>
          <td>${p.tech_eval ?? 0}</td>
          <td>${p.fin_eval ?? 0}</td>
          <td>${p.fin_san ?? 0}</td>
          <td>${p.loi ?? 0}</td>
          <td>${p.agr ?? 0}</td>
          <td>${p.wo ?? 0}</td>

          <td>${p.docs}</td>
          <td>${p.photos}</td>
          <td>${p.noc}</td>
          <td>${p.kml}</td>

          <td>${p.physical.toFixed(2)}</td>
          <td><strong>${p.final.toFixed(2)}</strong></td>
        </tr>`;
          });

          document.getElementById('projectBreakupBody').innerHTML = html;
        });

      new bootstrap.Modal(document.getElementById('projectBreakupModal')).show();
    });
  </script>


  <div class="modal fade" id="rankingMethodologyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">Agency Ranking Methodology</h5>
          <<button type="button" class="close btn-info" data-dismiss="modal">
            <span>&times;</span>
            </button>
        </div>

        <div class="modal-body">

          <table class="table table-bordered table-sm">
            <thead class="table-light">
              <tr>
                <th>Sr</th>
                <th>Component</th>
                <th>Max Marks</th>
                <th>Logic</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>1</td>
                <td>DPR</td>
                <td>40</td>
                <td>DPR Completed / (Completed + Under Preparation)</td>
              </tr>
              <tr>
                <td>2</td>
                <td>Technical Sanction</td>
                <td>20</td>
                <td>Completed / Total Projects</td>
              </tr>
              <tr>
                <td>3</td>
                <td>Administrative Sanction</td>
                <td>30</td>
                <td>Completed / Total Projects</td>
              </tr>
              <tr>
                <td>4</td>
                <td>Tender Floated</td>
                <td>100</td>
                <td>Projects with ZERO tender</td>
              </tr>
              <tr>
                <td>5</td>
                <td>Technical Evaluation</td>
                <td>30</td>
                <td>Pending where closing date passed</td>
              </tr>
              <tr>
                <td>6</td>
                <td>Financial Evaluation</td>
                <td>30</td>
                <td>Pending after technical eval</td>
              </tr>
              <tr>
                <td>7</td>
                <td>Financial Sanction</td>
                <td>40</td>
                <td>Pending after financial eval</td>
              </tr>
              <tr>
                <td>8</td>
                <td>LOI Issued</td>
                <td>20</td>
                <td>Not issued after sanction</td>
              </tr>
              <tr>
                <td>9</td>
                <td>Agreement Signed</td>
                <td>40</td>
                <td>Agreement = YES</td>
              </tr>
              <tr>
                <td>10</td>
                <td>Work Order Issued</td>
                <td>50</td>
                <td>WO = YES</td>
              </tr>
              <tr>
                <td>11</td>
                <td>Project Plan Verified</td>
                <td>50</td>
                <td>Verified plans</td>
              </tr>
              <tr>
                <td>12</td>
                <td>Physical Progress</td>
                <td>400</td>
                <td>(Actual / Expected) × 100</td>
              </tr>
              <tr>
                <td>13</td>
                <td>Documents Uploaded</td>
                <td>50</td>
                <td>All mandatory docs</td>
              </tr>
              <tr>
                <td>14</td>
                <td>Photos Uploaded</td>
                <td>30</td>
                <td>All photos within 8 days</td>
              </tr>
              <tr>
                <td>15</td>
                <td>NOC Completed</td>
                <td>20</td>
                <td>Dependency cleared</td>
              </tr>
              <tr>
                <td>16</td>
                <td>Remarks</td>
                <td>25</td>
                <td>Remarks added</td>
              </tr>
              <tr>
                <td>17</td>
                <td>Project KML</td>
                <td>25</td>
                <td>KML uploaded</td>
              </tr>
            </tbody>
          </table>

          <div class="alert alert-info mt-2">
            <strong>Final Score</strong> = Sum of all components (Max 1000)<br>
            <strong>Average Marks</strong> = Final Score ÷ Total Projects
          </div>

        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
        </div>

      </div>
    </div>
  </div>
</body>

</html>