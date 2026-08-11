<?php
$reportsData = $reportsData ?? [];
$rows = $reportsData['learner_progress'] ?? [];
?>
<style>
  .rpt-page { padding-bottom: 2rem; }

  .rpt-hero {
    border-radius: 24px;
    padding: 1.75rem;
    color: #fff;
    background: linear-gradient(135deg, #0f172a 0%, #12385a 46%, #0f766e 100%);
    box-shadow: 0 24px 50px rgba(15, 23, 42, 0.22);
  }

  .rpt-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.4rem 0.8rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.16);
    font-size: 0.76rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
  }

  .rpt-subnav { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 1.25rem; }

  .rpt-subnav a {
    padding: 0.5rem 1rem;
    border-radius: 999px;
    font-weight: 600;
    font-size: 0.85rem;
    background: rgba(255, 255, 255, 0.1);
    color: #fff;
    text-decoration: none;
    border: 1px solid rgba(255, 255, 255, 0.18);
  }

  .rpt-subnav a.active { background: #fff; color: #0f172a; }

  .rpt-card { border: 0; border-radius: 20px; box-shadow: 0 16px 32px rgba(15, 23, 42, 0.08); }
  .rpt-card thead th { background: #0f172a; color: #fff; }
</style>

<div class="container rpt-page">
  <div class="page-inner">
    <div class="rpt-hero mb-4">
      <div class="rpt-eyebrow"><i class="fas fa-chart-line"></i> Reports</div>
      <h3 class="fw-bold mt-2 mb-1 text-white">Learner Progress Report</h3>
      <div class="text-white-50">Quarter 1 class averages and at-risk student counts.</div>
      <div class="rpt-subnav">
        <a href="<?= base_url('teacher/reports/school-register') ?>">School Register</a>
        <a href="<?= base_url('teacher/reports/daily-attendance') ?>">Daily Attendance</a>
        <a href="<?= base_url('teacher/reports/promotion') ?>">Promotion</a>
        <a class="active" href="<?= base_url('teacher/reports/learner-progress') ?>">Learner Progress</a>
      </div>
    </div>

    <div class="card rpt-card">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead>
              <tr>
                <th>Class</th>
                <th class="text-end">Class Average</th>
                <th>Top Student</th>
                <th class="text-end">At Risk (below 75)</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($rows as $row): ?>
                <?php $atRisk = (int) ($row['at_risk'] ?? 0); ?>
                <tr>
                  <td><?= esc((string) ($row['class'] ?? '')) ?></td>
                  <td class="text-end"><?= esc(number_format((float) ($row['average'] ?? 0), 2)) ?></td>
                  <td><?= esc((string) ($row['top_student'] ?? 'None')) ?></td>
                  <td class="text-end <?= $atRisk > 0 ? 'text-danger fw-semibold' : '' ?>"><?= esc((string) $atRisk) ?></td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($rows)): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">No grades submitted for Q1 yet.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
