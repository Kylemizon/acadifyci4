<?php
$classList = $classList ?? [];
$selectedScheduleId = (int) ($selectedScheduleId ?? 0);
$selectedClass = is_array($selectedClass ?? null) ? $selectedClass : [];
$schoolYear = (string) ($schoolYear ?? '');
$reportType = (string) ($reportType ?? 'monthly');
$dateFrom = (string) ($dateFrom ?? date('Y-m-01'));
$dateTo = (string) ($dateTo ?? date('Y-m-t'));
$students = is_array($students ?? null) ? $students : [];
$studentId = (int) ($studentId ?? 0);
$rows = is_array($rows ?? null) ? $rows : [];

$gradeName = (string) ($selectedClass['grade_name'] ?? '');
$sectionName = (string) ($selectedClass['section_name'] ?? '');

$reportTypes = [
    'daily' => 'Daily',
    'weekly' => 'Weekly',
    'monthly' => 'Monthly',
    'term' => 'Term',
    'student' => 'Student Report',
];

$queryParts = [
    'schedule_id' => $selectedScheduleId,
    'report_type' => $reportType,
    'date_from' => $dateFrom,
    'date_to' => $dateTo,
    'student_id' => $studentId,
];
$queryString = http_build_query($queryParts);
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

  .attn-report-type {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
  }

  .attn-report-type label {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    border: 1px solid #e2e8f0;
    border-radius: 999px;
    padding: 0.4rem 0.9rem;
    font-size: 0.82rem;
    font-weight: 600;
    color: #334155;
    cursor: pointer;
    text-transform: none;
    letter-spacing: normal;
  }

  .attn-report-type input[type="radio"] { margin: 0; }

  .attn-report-type label.is-active {
    border-color: #0f766e;
    background: rgba(15, 118, 110, 0.08);
    color: #0f766e;
  }

  .attn-output-check {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    margin-right: 1.25rem;
    font-weight: 600;
    color: #334155;
    font-size: 0.88rem;
  }

  table.attn-report-table {
    width: 100%;
    font-size: 0.88rem;
    border-collapse: separate;
    border-spacing: 0;
  }

  table.attn-report-table th, table.attn-report-table td {
    padding: 0.65rem 0.85rem;
    border-bottom: 1px solid #edf2f7;
  }

  table.attn-report-table thead th {
    background: #f8fafc;
    color: #475569;
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
  }

  table.attn-report-table th.num, table.attn-report-table td.num {
    text-align: right;
    font-variant-numeric: tabular-nums;
  }

  .attn-rate-good { color: #15803d; font-weight: 700; }
  .attn-rate-warn { color: #b45309; font-weight: 700; }
  .attn-rate-bad { color: #b91c1c; font-weight: 700; }

  .attn-status-pill {
    display: inline-block;
    padding: 0.2rem 0.65rem;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 700;
  }

  .attn-status-present { background: rgba(34, 197, 94, 0.15); color: #15803d; }
  .attn-status-absent { background: rgba(239, 68, 68, 0.15); color: #b91c1c; }
  .attn-status-late { background: rgba(245, 158, 11, 0.18); color: #b45309; }
  .attn-status-excused { background: rgba(59, 130, 246, 0.15); color: #1d4ed8; }
  .attn-status-empty { background: #f1f5f9; color: #94a3b8; }

  @media print {
    .attn-shell, .attn-controls, .attn-actions, .btn { display: none !important; }
  }
</style>

<div class="container attn-page">
  <div class="page-inner">
    <div class="attn-shell">
      <div class="attn-eyebrow"><i class="fas fa-file-alt"></i> Attendance Reports</div>
      <h3 class="fw-bold mt-2 mb-1 text-white">Generate Report</h3>
      <div class="text-white-50">Build an official attendance report for a class, date range, or single student.</div>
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
          <form method="get" action="<?= base_url('teacher/attendance/reports') ?>" class="attn-controls" id="attnReportForm">
            <div class="row g-3 mb-3">
              <div class="col-6 col-md-3">
                <label>School Year</label>
                <input type="text" class="form-control" value="<?= esc($schoolYear) ?>" readonly>
              </div>
              <div class="col-12 col-md-6">
                <label>Grade Level &amp; Section</label>
                <select class="form-select" name="schedule_id">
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
            </div>

            <div class="mb-3">
              <label>Report Type</label>
              <div class="attn-report-type" id="attnReportTypeGroup">
                <?php foreach ($reportTypes as $key => $label): ?>
                  <label class="<?= $reportType === $key ? 'is-active' : '' ?>">
                    <input type="radio" name="report_type" value="<?= esc($key, 'attr') ?>" <?= $reportType === $key ? 'checked' : '' ?>>
                    <?= esc($label) ?>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="row g-3 mb-3" id="attnStudentRow" style="<?= $reportType === 'student' ? '' : 'display:none;' ?>">
              <div class="col-12 col-md-6">
                <label>Student</label>
                <select class="form-select" name="student_id">
                  <?php foreach ($students as $student): ?>
                    <?php
                      $sid = (int) ($student['student_id'] ?? 0);
                      $sname = trim((string) (($student['last_name'] ?? '') . ', ' . ($student['first_name'] ?? '')), ', ');
                    ?>
                    <option value="<?= $sid ?>" <?= $sid === $studentId ? 'selected' : '' ?>><?= esc($sname !== '' ? $sname : 'Unknown') ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-6 col-md-3">
                <label>From</label>
                <input type="date" class="form-control" name="date_from" value="<?= esc($dateFrom, 'attr') ?>">
              </div>
              <div class="col-6 col-md-3" id="attnDateToCol" style="<?= $reportType === 'daily' ? 'display:none;' : '' ?>">
                <label>To</label>
                <input type="date" class="form-control" name="date_to" value="<?= esc($dateTo, 'attr') ?>">
              </div>
            </div>

            <div class="mb-3">
              <label>Output</label>
              <div>
                <label class="attn-output-check"><input type="checkbox" id="outPdf" checked> PDF</label>
                <label class="attn-output-check"><input type="checkbox" id="outExcel" checked> Excel</label>
                <label class="attn-output-check"><input type="checkbox" id="outWord"> Word</label>
              </div>
            </div>

            <div class="d-flex flex-wrap gap-2 attn-actions">
              <button type="submit" class="btn btn-outline-primary btn-sm"><i class="fas fa-eye me-1"></i>Preview Report</button>
              <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-cogs me-1"></i>Generate</button>
              <button type="button" class="btn btn-success btn-sm" id="attnDownloadBtn"><i class="fas fa-download me-1"></i>Download</button>
              <button type="button" class="btn btn-outline-secondary btn-sm" id="attnPrintBtn"><i class="fas fa-print me-1"></i>Print</button>
            </div>
          </form>
        </div>
      </div>

      <div class="card attn-card">
        <div class="card-body">
          <h6 class="fw-bold mb-3">
            <?= esc(trim($gradeName . ' - ' . $sectionName, ' -') ?: 'Report') ?>
            &middot; <?= esc($reportTypes[$reportType] ?? 'Report') ?>
            &middot; <?= esc(date('M j, Y', strtotime($dateFrom))) ?><?= $dateTo !== $dateFrom ? ' to ' . esc(date('M j, Y', strtotime($dateTo))) : '' ?>
          </h6>

          <div class="table-responsive">
            <?php if ($reportType === 'daily'): ?>
              <table class="attn-report-table">
                <thead><tr><th>Student Name</th><th>Status</th></tr></thead>
                <tbody>
                  <?php if (empty($rows)): ?>
                    <tr><td colspan="2" class="text-center text-muted py-4">No students found for this class.</td></tr>
                  <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                      <?php $key = strtolower((string) $row['status']); ?>
                      <tr>
                        <td><?= esc((string) $row['name']) ?></td>
                        <td><span class="attn-status-pill <?= $key !== '' ? 'attn-status-' . $key : 'attn-status-empty' ?>"><?= esc($row['status'] !== '' ? $row['status'] : 'Not marked') ?></span></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            <?php elseif ($reportType === 'student'): ?>
              <table class="attn-report-table">
                <thead><tr><th>Date</th><th>Status</th></tr></thead>
                <tbody>
                  <?php if (empty($rows)): ?>
                    <tr><td colspan="2" class="text-center text-muted py-4">No attendance records in this date range.</td></tr>
                  <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                      <?php $key = strtolower((string) $row['status']); ?>
                      <tr>
                        <td><?= esc(date('M j, Y', strtotime((string) $row['date']))) ?></td>
                        <td><span class="attn-status-pill <?= $key !== '' ? 'attn-status-' . $key : 'attn-status-empty' ?>"><?= esc((string) $row['status']) ?></span></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            <?php else: ?>
              <table class="attn-report-table">
                <thead>
                  <tr>
                    <th>Student Name</th>
                    <th class="num">Present</th>
                    <th class="num">Absent</th>
                    <th class="num">Late</th>
                    <th class="num">Excused</th>
                    <th class="num">Attendance %</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($rows)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No students found for this class.</td></tr>
                  <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                      <?php
                        $rate = (float) $row['rate'];
                        $rateClass = $rate >= 90 ? 'attn-rate-good' : ($rate >= 75 ? 'attn-rate-warn' : 'attn-rate-bad');
                      ?>
                      <tr>
                        <td><?= esc((string) $row['name']) ?></td>
                        <td class="num"><?= esc((string) $row['present']) ?></td>
                        <td class="num"><?= esc((string) $row['absent']) ?></td>
                        <td class="num"><?= esc((string) $row['late']) ?></td>
                        <td class="num"><?= esc((string) $row['excused']) ?></td>
                        <td class="num <?= $rateClass ?>"><?= esc(number_format($rate, 0)) ?>%</td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            <?php endif; ?>
          </div>
        </div>
      </div>

    <?php endif; ?>
  </div>
</div>

<script>
(function () {
  var typeGroup = document.getElementById('attnReportTypeGroup');
  if (typeGroup) {
    typeGroup.addEventListener('change', function (e) {
      Array.prototype.forEach.call(typeGroup.querySelectorAll('label'), function (l) { l.classList.remove('is-active'); });
      e.target.closest('label').classList.add('is-active');

      var isStudent = e.target.value === 'student';
      var isDaily = e.target.value === 'daily';
      var studentRow = document.getElementById('attnStudentRow');
      var dateToCol = document.getElementById('attnDateToCol');
      if (studentRow) { studentRow.style.display = isStudent ? '' : 'none'; }
      if (dateToCol) { dateToCol.style.display = isDaily ? 'none' : ''; }
    });
  }

  var printBtn = document.getElementById('attnPrintBtn');
  if (printBtn) {
    printBtn.addEventListener('click', function () { window.print(); });
  }

  var downloadBtn = document.getElementById('attnDownloadBtn');
  if (downloadBtn) {
    downloadBtn.addEventListener('click', function () {
      var pdf = document.getElementById('outPdf').checked;
      var excel = document.getElementById('outExcel').checked;
      var word = document.getElementById('outWord').checked;

      if (! pdf && ! excel && ! word) {
        alert('Select at least one output format.');
        return;
      }

      var qs = <?= json_encode($queryString) ?>;

      if (excel) {
        var a1 = document.createElement('a');
        a1.href = '<?= base_url('teacher/attendance/report-export-csv') ?>?' + qs;
        document.body.appendChild(a1);
        a1.click();
        a1.remove();
      }
      if (word) {
        var a2 = document.createElement('a');
        a2.href = '<?= base_url('teacher/attendance/report-export-word') ?>?' + qs;
        document.body.appendChild(a2);
        a2.click();
        a2.remove();
      }
      if (pdf) {
        window.print();
      }
    });
  }
})();
</script>
