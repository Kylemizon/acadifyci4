<?php
$reportsData = $reportsData ?? [];
$rows = $reportsData['promotion'] ?? [];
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
      <div class="rpt-eyebrow"><i class="fas fa-graduation-cap"></i> Reports</div>
      <h3 class="fw-bold mt-2 mb-1 text-white">Promotion Report</h3>
      <div class="text-white-50">Quarter 1 pass/fail counts across all your assigned classes.</div>
      <div class="rpt-subnav">
        <a href="<?= base_url('teacher/reports/school-register') ?>">School Register</a>
        <a href="<?= base_url('teacher/reports/daily-attendance') ?>">Daily Attendance</a>
        <a class="active" href="<?= base_url('teacher/reports/promotion') ?>">Promotion</a>
        <a href="<?= base_url('teacher/reports/learner-progress') ?>">Learner Progress</a>
      </div>
    </div>

    <div class="card rpt-card">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead>
              <tr>
                <th>Class</th>
                <th class="text-end">Passed</th>
                <th class="text-end">Failed</th>
                <th class="text-end">Pass Rate</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($rows as $row): ?>
                <?php
                  $passed = (int) ($row['passed'] ?? 0);
                  $failed = (int) ($row['failed'] ?? 0);
                  $total = $passed + $failed;
                  $rate = $total > 0 ? round(($passed / $total) * 100, 1) : 0;
                ?>
                <tr>
                  <td><?= esc((string) ($row['class'] ?? '')) ?></td>
                  <td class="text-end text-success"><?= esc((string) $passed) ?></td>
                  <td class="text-end text-danger"><?= esc((string) $failed) ?></td>
                  <td class="text-end"><?= esc(number_format($rate, 1)) ?>%</td>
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
