<?php
$classList = $classList ?? [];
$selectedScheduleId = (int) ($selectedScheduleId ?? 0);
$selectedMonth = (string) ($selectedMonth ?? date('Y-m'));
$schoolYear = (string) ($schoolYear ?? '');
$selectedClass = is_array($selectedClass ?? null) ? $selectedClass : [];
$todayStats = is_array($todayStats ?? null) ? $todayStats : ['total' => 0, 'present' => 0, 'absent' => 0, 'late' => 0, 'rate' => 0.0];
$studentSummary = is_array($studentSummary ?? null) ? $studentSummary : [];
$topAttendance = is_array($topAttendance ?? null) ? $topAttendance : [];
$weeklyTrend = is_array($weeklyTrend ?? null) ? $weeklyTrend : [];

$gradeName = (string) ($selectedClass['grade_name'] ?? '');
$sectionName = (string) ($selectedClass['section_name'] ?? '');
$subjectName = (string) ($selectedClass['subject_name'] ?? '');

$attnRateClass = static function (float $rate): string {
    return $rate >= 90 ? 'attn-rate-good' : ($rate >= 75 ? 'attn-rate-warn' : 'attn-rate-bad');
};
?>
<style>
  .attn-page { padding-bottom: 2rem; }

  .attn-shell {
    position: relative;
    overflow: hidden;
    border-radius: 28px;
    padding: 1.5rem;
    color: #f8fafc;
    background: linear-gradient(135deg, #0f172a 0%, #12385a 46%, #0f766e 100%);
    box-shadow: 0 28px 60px rgba(15, 23, 42, 0.26);
    margin-bottom: 1.5rem;
  }

  .attn-shell::before,
  .attn-shell::after {
    content: '';
    position: absolute;
    border-radius: 999px;
    pointer-events: none;
    filter: blur(12px);
    opacity: 0.18;
  }

  .attn-shell::before { width: 220px; height: 220px; right: -40px; top: -50px; background: #fbbf24; }
  .attn-shell::after { width: 160px; height: 160px; left: -20px; bottom: -50px; background: #34d399; }

  .attn-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.45rem 0.8rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.16);
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    position: relative;
  }

  .attn-shell h3, .attn-shell .text-white-50 { position: relative; }

  .attn-card {
    border: 0;
    border-radius: 22px;
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.08);
  }

  .attn-controls label {
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
    font-weight: 700;
    margin-bottom: 0.25rem;
    display: block;
  }

  .attn-stat-tile {
    border-radius: 18px;
    border: 1px solid #e2e8f0;
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    padding: 1.1rem 1.2rem;
    height: 100%;
  }

  .attn-stat-label {
    font-size: 0.78rem;
    color: #64748b;
    font-weight: 600;
    margin-bottom: 0.35rem;
  }

  .attn-stat-value {
    font-size: 1.9rem;
    font-weight: 700;
    color: #0f172a;
    line-height: 1;
  }

  .attn-stat-value.rate-good { color: #15803d; }
  .attn-stat-value.rate-warn { color: #b45309; }
  .attn-stat-value.rate-bad { color: #b91c1c; }

  table.attn-summary-table {
    width: 100%;
    font-size: 0.88rem;
    border-collapse: separate;
    border-spacing: 0;
  }

  table.attn-summary-table th, table.attn-summary-table td {
    padding: 0.65rem 0.85rem;
    border-bottom: 1px solid #edf2f7;
  }

  table.attn-summary-table thead th {
    background: #f8fafc;
    color: #475569;
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
  }

  table.attn-summary-table th.num, table.attn-summary-table td.num {
    text-align: right;
    font-variant-numeric: tabular-nums;
  }

  .attn-rate-good { color: #15803d; font-weight: 700; }
  .attn-rate-warn { color: #b45309; font-weight: 700; }
  .attn-rate-bad { color: #b91c1c; font-weight: 700; }

  .attn-top-list { list-style: none; margin: 0; padding: 0; }

  .attn-top-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.6rem 0.2rem;
    border-bottom: 1px solid #edf2f7;
  }

  .attn-top-item:last-child { border-bottom: 0; }

  .attn-top-rank {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: rgba(251, 191, 36, 0.18);
    color: #b45309;
    font-weight: 700;
    font-size: 0.82rem;
    flex-shrink: 0;
  }

  .attn-top-name { flex: 1; font-weight: 600; color: #0f172a; }

  .attn-trend-wrap {
    display: flex;
    align-items: flex-end;
    gap: 1.5rem;
    height: 160px;
    padding: 0.5rem 0.5rem 0;
    border-bottom: 1px solid #e2e8f0;
  }

  .attn-trend-col {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-end;
    height: 100%;
    flex: 1;
    position: relative;
  }

  .attn-trend-value {
    font-size: 0.78rem;
    font-weight: 700;
    color: #334155;
    margin-bottom: 0.3rem;
  }

  .attn-trend-bar {
    width: 24px;
    border-radius: 4px 4px 0 0;
    transition: filter 0.15s ease;
  }

  .attn-trend-bar:hover { filter: brightness(1.08); }

  .attn-trend-bar.rate-good { background: #22c55e; }
  .attn-trend-bar.rate-warn { background: #f59e0b; }
  .attn-trend-bar.rate-bad { background: #ef4444; }

  .attn-trend-label {
    margin-top: 0.5rem;
    font-size: 0.78rem;
    color: #64748b;
    font-weight: 600;
  }

  .attn-stat-col { flex: 1 0 18%; max-width: 20%; }

  @media (max-width: 767px) {
    .attn-stat-col { flex: 1 0 45%; max-width: 50%; }
  }
</style>

<div class="container attn-page">
  <div class="page-inner">
    <div class="attn-shell">
      <div class="attn-eyebrow"><i class="fas fa-chart-pie"></i> Attendance Summary</div>
      <h3 class="fw-bold mt-2 mb-1 text-white">
        <?= $selectedScheduleId > 0 ? esc(trim($gradeName . ' - ' . $sectionName, ' -') ?: 'Attendance Summary') : 'Attendance Summary' ?>
      </h3>
      <div class="text-white-50">
        <?= $selectedScheduleId > 0 ? esc($subjectName) : 'Quick statistics for your assigned classes.' ?>
      </div>
    </div>

    <?php if (empty($classList)): ?>
      <div class="card attn-card">
        <div class="card-body text-center text-muted py-5">
          <i class="fas fa-chalkboard fa-2x mb-3 d-block"></i>
          No assigned classes found.
        </div>
      </div>
    <?php else: ?>

      <div class="card attn-card mb-3">
        <div class="card-body">
          <form method="get" action="<?= base_url('teacher/attendance/summary') ?>" class="row g-3 align-items-end attn-controls">
            <div class="col-6 col-md-3">
              <label>School Year</label>
              <input type="text" class="form-control" value="<?= esc($schoolYear) ?>" readonly>
            </div>
            <div class="col-12 col-md-6">
              <label>Section</label>
              <select class="form-select" name="schedule_id" onchange="this.form.submit()">
                <?php foreach ($classList as $class): ?>
                  <?php
                    $optScheduleId = (int) ($class['schedule_id'] ?? 0);
                    $optGrade = (string) ($class['grade_name'] ?? '');
                    $optSection = (string) ($class['section_name'] ?? '');
                    $optSubject = (string) ($class['subject_name'] ?? '');
                    $optLabel = trim($optGrade . ' - ' . $optSection, ' -') . ($optSubject !== '' ? ' — ' . $optSubject : '');
                  ?>
                  <option value="<?= $optScheduleId ?>" <?= $optScheduleId === $selectedScheduleId ? 'selected' : '' ?>><?= esc($optLabel) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </form>
        </div>
      </div>

      <div class="row g-3 mb-3">
        <div class="attn-stat-col">
          <div class="attn-stat-tile">
            <div class="attn-stat-label">Total students</div>
            <div class="attn-stat-value"><?= esc((string) ($todayStats['total'] ?? 0)) ?></div>
          </div>
        </div>
        <div class="attn-stat-col">
          <div class="attn-stat-tile">
            <div class="attn-stat-label">Present today</div>
            <div class="attn-stat-value"><?= esc((string) ($todayStats['present'] ?? 0)) ?></div>
          </div>
        </div>
        <div class="attn-stat-col">
          <div class="attn-stat-tile">
            <div class="attn-stat-label">Absent today</div>
            <div class="attn-stat-value"><?= esc((string) ($todayStats['absent'] ?? 0)) ?></div>
          </div>
        </div>
        <div class="attn-stat-col">
          <div class="attn-stat-tile">
            <div class="attn-stat-label">Late today</div>
            <div class="attn-stat-value"><?= esc((string) ($todayStats['late'] ?? 0)) ?></div>
          </div>
        </div>
        <div class="attn-stat-col">
          <?php $todayRate = (float) ($todayStats['rate'] ?? 0); ?>
          <div class="attn-stat-tile">
            <div class="attn-stat-label">Attendance rate</div>
            <div class="attn-stat-value <?= str_replace('attn-', '', $attnRateClass($todayRate)) ?>"><?= esc(number_format($todayRate, 0)) ?>%</div>
          </div>
        </div>
      </div>

      <div class="row g-3">
        <div class="col-12 col-lg-7">
          <div class="card attn-card h-100">
            <div class="card-body">
              <h6 class="fw-bold mb-3">Student Summary</h6>
              <div class="table-responsive">
                <table class="attn-summary-table">
                  <thead>
                    <tr>
                      <th>Student Name</th>
                      <th class="num">Present</th>
                      <th class="num">Absent</th>
                      <th class="num">Late</th>
                      <th class="num">Attendance %</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (empty($studentSummary)): ?>
                      <tr><td colspan="5" class="text-center text-muted py-4">No students found for this class.</td></tr>
                    <?php else: ?>
                      <?php foreach ($studentSummary as $row): ?>
                        <tr>
                          <td><?= esc((string) $row['name']) ?></td>
                          <td class="num"><?= esc((string) $row['present']) ?></td>
                          <td class="num"><?= esc((string) $row['absent']) ?></td>
                          <td class="num"><?= esc((string) $row['late']) ?></td>
                          <td class="num <?= $attnRateClass((float) $row['rate']) ?>"><?= esc(number_format((float) $row['rate'], 0)) ?>%</td>
                        </tr>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-lg-5">
          <div class="card attn-card mb-3">
            <div class="card-body">
              <h6 class="fw-bold mb-3"><i class="fas fa-star text-warning me-1"></i>Top Attendance</h6>
              <?php if (empty($topAttendance)): ?>
                <div class="text-muted small">Not enough data yet.</div>
              <?php else: ?>
                <ul class="attn-top-list">
                  <?php foreach ($topAttendance as $i => $row): ?>
                    <li class="attn-top-item">
                      <span class="attn-top-rank"><?= $i + 1 ?></span>
                      <span class="attn-top-name"><?= esc((string) $row['name']) ?></span>
                      <span class="<?= $attnRateClass((float) $row['rate']) ?>"><?= esc(number_format((float) $row['rate'], 0)) ?>%</span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            </div>
          </div>

          <div class="card attn-card">
            <div class="card-body">
              <h6 class="fw-bold mb-3">Attendance Trend</h6>
              <?php if (empty($weeklyTrend)): ?>
                <div class="text-muted small">Not enough data yet this month.</div>
              <?php else: ?>
                <div class="attn-trend-wrap">
                  <?php foreach ($weeklyTrend as $week): ?>
                    <?php $wRate = (float) $week['rate']; ?>
                    <div class="attn-trend-col">
                      <span class="attn-trend-value"><?= esc(number_format($wRate, 0)) ?>%</span>
                      <div class="attn-trend-bar <?= str_replace('attn-', '', $attnRateClass($wRate)) ?>" style="height: <?= max(4, (int) round($wRate)) ?>%;" title="Week <?= (int) $week['week'] ?>: <?= esc(number_format($wRate, 0)) ?>%"></div>
                      <span class="attn-trend-label">Week <?= (int) $week['week'] ?></span>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>

    <?php endif; ?>
  </div>
</div>
