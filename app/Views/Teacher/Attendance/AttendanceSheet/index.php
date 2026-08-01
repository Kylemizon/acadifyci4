<?php
$classList = $classList ?? [];
$selectedScheduleId = (int) ($selectedScheduleId ?? 0);
$selectedMonth = (string) ($selectedMonth ?? date('Y-m'));
$today = (string) ($today ?? date('Y-m-d'));
$schoolYear = (string) ($schoolYear ?? '');
$selectedClass = is_array($selectedClass ?? null) ? $selectedClass : [];
$availableMonths = $availableMonths ?? [date('Y-m')];
$sheet = is_array($sheet ?? null) ? $sheet : ['dates' => [], 'students' => [], 'matrix' => [], 'stats' => [], 'locked' => []];

$dates = $sheet['dates'] ?? [];
$students = $sheet['students'] ?? [];
$matrix = $sheet['matrix'] ?? [];
$stats = $sheet['stats'] ?? [];
$locked = $sheet['locked'] ?? [];

$gradeName = (string) ($selectedClass['grade_name'] ?? '');
$sectionName = (string) ($selectedClass['section_name'] ?? '');
$subjectName = (string) ($selectedClass['subject_name'] ?? '');

$grades = [];
foreach ($classList as $class) {
    $g = (string) ($class['grade_name'] ?? '');
    if ($g !== '' && ! in_array($g, $grades, true)) {
        $grades[] = $g;
    }
}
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

  .attn-controls .form-select, .attn-controls .form-control {
    min-width: 150px;
  }

  .attn-grid-wrap {
    overflow-x: auto;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
  }

  table.attn-grid {
    border-collapse: separate;
    border-spacing: 0;
    width: 100%;
    font-size: 0.86rem;
  }

  table.attn-grid th, table.attn-grid td {
    padding: 0.55rem 0.6rem;
    text-align: center;
    white-space: nowrap;
    border-bottom: 1px solid #edf2f7;
  }

  table.attn-grid thead th {
    background: #0f172a;
    color: #f8fafc;
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    border-bottom: 0;
  }

  .attn-col-name {
    position: sticky;
    left: 0;
    z-index: 3;
    text-align: left !important;
    min-width: 190px;
    background: #ffffff;
  }

  thead .attn-col-name { background: #0f172a; z-index: 4; }

  .attn-col-stat {
    position: sticky;
    right: 0;
    z-index: 2;
    background: #f8fafc;
  }

  thead .attn-col-stat { background: #12385a; z-index: 4; }

  .attn-col-stat.rate { right: 0; }

  tbody tr:nth-child(even) .attn-col-name { background: #fafbfc; }
  tbody tr.attn-row-hidden { display: none; }

  .attn-cell-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 24px;
    border-radius: 8px;
    font-weight: 700;
    cursor: pointer;
    user-select: none;
  }

  .attn-cell-present { background: rgba(34, 197, 94, 0.15); color: #15803d; }
  .attn-cell-absent { background: rgba(239, 68, 68, 0.15); color: #b91c1c; }
  .attn-cell-late { background: rgba(245, 158, 11, 0.18); color: #b45309; }
  .attn-cell-excused { background: rgba(59, 130, 246, 0.15); color: #1d4ed8; }
  .attn-cell-empty { background: #f1f5f9; color: #94a3b8; border: 1px dashed #cbd5e1; }

  .attn-cell-badge.is-locked { cursor: not-allowed; opacity: 0.6; }
  .attn-cell-badge.is-dirty { outline: 2px solid #0f766e; outline-offset: 1px; }

  .attn-rate-good { color: #15803d; font-weight: 700; }
  .attn-rate-warn { color: #b45309; font-weight: 700; }
  .attn-rate-bad { color: #b91c1c; font-weight: 700; }

  .attn-save-flag {
    font-size: 0.8rem;
    font-weight: 600;
    color: #64748b;
  }

  .attn-save-flag.ok { color: #15803d; }
  .attn-save-flag.err { color: #b91c1c; }

  .attn-legend { display: flex; flex-wrap: wrap; gap: 1rem; font-size: 0.82rem; color: #475569; }
  .attn-legend-dot { display: inline-block; width: 10px; height: 10px; border-radius: 3px; margin-right: 0.35rem; vertical-align: middle; }

  @media print {
    .attn-shell, .attn-controls, .attn-actions, .attn-save-flag, .btn { display: none !important; }
    .attn-col-name, .attn-col-stat { position: static !important; }
    .attn-grid-wrap { border: 0; overflow: visible; }
  }
</style>

<div class="container attn-page">
  <div class="page-inner">
    <div class="attn-shell">
      <div class="attn-eyebrow"><i class="fas fa-table"></i> Attendance Sheet</div>
      <h3 class="fw-bold mt-2 mb-1 text-white">
        <?= $selectedScheduleId > 0 ? esc(trim($gradeName . ' - ' . $sectionName, ' -') ?: 'Attendance Sheet') : 'Attendance Sheet' ?>
      </h3>
      <div class="text-white-50">
        <?= $selectedScheduleId > 0 ? esc($subjectName) : 'View and edit the full monthly attendance record for your assigned classes.' ?>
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
          <form method="get" action="<?= base_url('teacher/attendance/sheet') ?>" class="row g-3 align-items-end attn-controls" id="attnSheetFilters">
            <input type="hidden" name="attendance_tab" value="sheet">
            <div class="col-6 col-md-2">
              <label>School Year</label>
              <input type="text" class="form-control" value="<?= esc($schoolYear) ?>" readonly>
            </div>
            <div class="col-6 col-md-2">
              <label>Grade</label>
              <select class="form-select" id="attnGradeSelect">
                <?php foreach ($grades as $g): ?>
                  <option value="<?= esc($g, 'attr') ?>" <?= $g === $gradeName ? 'selected' : '' ?>><?= esc($g) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-6 col-md-3">
              <label>Section</label>
              <select class="form-select" name="schedule_id" id="attnSectionSelect">
                <?php foreach ($classList as $class): ?>
                  <?php
                    $optScheduleId = (int) ($class['schedule_id'] ?? 0);
                    $optGrade = (string) ($class['grade_name'] ?? '');
                    $optSection = (string) ($class['section_name'] ?? '');
                    $optSubject = (string) ($class['subject_name'] ?? '');
                    $optLabel = $optSection . ($optSubject !== '' ? ' — ' . $optSubject : '');
                  ?>
                  <option value="<?= $optScheduleId ?>" data-grade="<?= esc($optGrade, 'attr') ?>" <?= $optScheduleId === $selectedScheduleId ? 'selected' : '' ?>>
                    <?= esc($optLabel) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-6 col-md-2">
              <label>Month</label>
              <select class="form-select" name="month" id="attnMonthSelect">
                <?php foreach ($availableMonths as $ym): ?>
                  <option value="<?= esc($ym, 'attr') ?>" <?= $ym === $selectedMonth ? 'selected' : '' ?>><?= esc(date('F Y', strtotime($ym . '-01'))) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12 col-md-3">
              <label>Search Student</label>
              <input type="text" class="form-control" id="attnSearchInput" placeholder="Type a name...">
            </div>
          </form>
        </div>
      </div>

      <div class="card attn-card mb-3">
        <div class="card-body">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 attn-actions">
            <span class="attn-save-flag" id="attnSaveFlag"></span>
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-success btn-sm" id="attnSaveBtn" disabled><i class="fas fa-save me-1"></i>Save Changes</button>
              <a href="<?= base_url('teacher/attendance/sheet-export?schedule_id=' . $selectedScheduleId . '&month=' . urlencode($selectedMonth)) ?>" class="btn btn-outline-primary btn-sm"><i class="fas fa-file-excel me-1"></i>Export Excel</a>
              <button type="button" class="btn btn-outline-secondary btn-sm" id="attnPrintBtn"><i class="fas fa-print me-1"></i>Print</button>
            </div>
          </div>

          <div class="attn-grid-wrap">
            <table class="attn-grid" id="attnSheetTable">
              <thead>
                <tr id="attnSheetHeadRow">
                  <th class="attn-col-name">Student Name</th>
                  <?php foreach ($dates as $date): ?>
                    <th><?= (int) substr($date, -2) ?></th>
                  <?php endforeach; ?>
                  <th class="attn-col-stat">P</th>
                  <th class="attn-col-stat">L</th>
                  <th class="attn-col-stat">A</th>
                  <th class="attn-col-stat">E</th>
                  <th class="attn-col-stat rate">Rate</th>
                </tr>
              </thead>
              <tbody id="attnSheetBody">
                <?php if (empty($students)): ?>
                  <tr><td colspan="<?= 6 + count($dates) ?>" class="text-center text-muted py-4">No students found for this class.</td></tr>
                <?php else: ?>
                  <?php foreach ($students as $student): ?>
                    <?php
                      $studentId = (int) ($student['student_id'] ?? 0);
                      $name = trim((string) (($student['last_name'] ?? '') . ', ' . ($student['first_name'] ?? '')), ', ');
                      $studentStats = $stats[$studentId] ?? ['present' => 0, 'absent' => 0, 'late' => 0, 'excused' => 0, 'marked' => 0, 'rate' => 0.0];
                      $rate = (float) ($studentStats['rate'] ?? 0);
                      $rateClass = $rate >= 90 ? 'attn-rate-good' : ($rate >= 75 ? 'attn-rate-warn' : 'attn-rate-bad');
                    ?>
                    <tr data-student-row="<?= $studentId ?>" data-student-name="<?= esc(strtolower($name), 'attr') ?>">
                      <td class="attn-col-name"><?= esc($name !== '' ? $name : 'Unknown') ?></td>
                      <?php foreach ($dates as $date): ?>
                        <?php
                          $cellStatus = (string) ($matrix[$studentId][$date] ?? '');
                          $isLocked = (bool) ($locked[$date] ?? false);
                          $key = strtolower($cellStatus);
                          $badgeClass = $key !== '' ? 'attn-cell-' . $key : 'attn-cell-empty';
                          $symbol = match ($key) {
                              'present' => 'P',
                              'absent' => 'A',
                              'late' => 'L',
                              'excused' => 'E',
                              default => '&mdash;',
                          };
                        ?>
                        <td>
                          <span
                            class="attn-cell-badge <?= esc($badgeClass, 'attr') ?><?= $isLocked ? ' is-locked' : ' attn-sheet-cell' ?>"
                            data-student="<?= $studentId ?>"
                            data-date="<?= esc($date, 'attr') ?>"
                            data-status="<?= esc($cellStatus, 'attr') ?>"
                            <?= $isLocked ? 'title="Locked -- already submitted"' : 'title="Double-click to change"' ?>
                          ><?= $symbol ?></span>
                        </td>
                      <?php endforeach; ?>
                      <td class="attn-col-stat attn-stat-present"><?= esc((string) ($studentStats['present'] ?? 0)) ?></td>
                      <td class="attn-col-stat attn-stat-late"><?= esc((string) ($studentStats['late'] ?? 0)) ?></td>
                      <td class="attn-col-stat attn-stat-absent"><?= esc((string) ($studentStats['absent'] ?? 0)) ?></td>
                      <td class="attn-col-stat attn-stat-excused"><?= esc((string) ($studentStats['excused'] ?? 0)) ?></td>
                      <td class="attn-col-stat rate attn-stat-rate <?= esc($rateClass, 'attr') ?>"><?= esc(number_format($rate, 0)) ?>%</td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>

          <div class="attn-legend mt-3">
            <span><span class="attn-legend-dot" style="background:#22c55e"></span>Present</span>
            <span><span class="attn-legend-dot" style="background:#f59e0b"></span>Late</span>
            <span><span class="attn-legend-dot" style="background:#ef4444"></span>Absent</span>
            <span><span class="attn-legend-dot" style="background:#3b82f6"></span>Excused</span>
            <span class="text-muted">Double-click an unlocked cell to cycle Present &rarr; Late &rarr; Absent &rarr; Excused, then Save Changes.</span>
          </div>
        </div>
      </div>

    <?php endif; ?>
  </div>
</div>

<script>
(function () {
  var scheduleId = <?= (int) $selectedScheduleId ?>;
  var today = <?= json_encode($today) ?>;
  var table = document.getElementById('attnSheetTable');
  var saveFlag = document.getElementById('attnSaveFlag');
  var saveBtn = document.getElementById('attnSaveBtn');
  var STATUS_CYCLE = ['', 'Present', 'Late', 'Absent', 'Excused'];
  var SYMBOL = { '': '&mdash;', Present: 'P', Late: 'L', Absent: 'A', Excused: 'E' };
  var pending = {};

  function flag(text, kind) {
    if (! saveFlag) { return; }
    saveFlag.textContent = text;
    saveFlag.className = 'attn-save-flag' + (kind ? ' ' + kind : '');
  }

  function pendingCount() {
    return Object.keys(pending).length;
  }

  function refreshSaveBtn() {
    if (saveBtn) { saveBtn.disabled = pendingCount() === 0; }
  }

  if (table) {
    table.addEventListener('dblclick', function (e) {
      var badge = e.target.closest('.attn-sheet-cell');
      if (! badge || ! table.contains(badge)) { return; }

      var current = badge.getAttribute('data-status') || '';
      var idx = STATUS_CYCLE.indexOf(current);
      var next = STATUS_CYCLE[(idx + 1) % STATUS_CYCLE.length];

      badge.setAttribute('data-status', next);
      badge.className = 'attn-cell-badge attn-sheet-cell is-dirty ' + (next ? 'attn-cell-' + next.toLowerCase() : 'attn-cell-empty');
      badge.innerHTML = SYMBOL[next] || '';

      var key = badge.getAttribute('data-student') + '|' + badge.getAttribute('data-date');
      if (next === '') {
        delete pending[key];
      } else {
        pending[key] = {
          student_id: parseInt(badge.getAttribute('data-student'), 10),
          date: badge.getAttribute('data-date'),
          status: next
        };
      }

      flag(pendingCount() > 0 ? pendingCount() + ' unsaved change(s)' : '');
      refreshSaveBtn();
    });
  }

  if (saveBtn) {
    saveBtn.addEventListener('click', function () {
      var changes = Object.keys(pending).map(function (k) { return pending[k]; });
      if (changes.length === 0) { return; }

      flag('Saving…');
      saveBtn.disabled = true;

      var body = new URLSearchParams();
      body.set('schedule_id', String(scheduleId));
      body.set('changes', JSON.stringify(changes));

      fetch('<?= base_url('teacher/attendance/sheet-save') ?>', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: body
      })
        .then(function (res) { return res.json(); })
        .then(function (json) {
          if (json && json.ok) {
            pending = {};
            document.querySelectorAll('.attn-cell-badge.is-dirty').forEach(function (el) { el.classList.remove('is-dirty'); });
            flag('Saved', 'ok');
            refreshSaveBtn();
          } else {
            flag((json && json.failed ? json.failed + ' change(s) failed to save.' : 'Unable to save.'), 'err');
            refreshSaveBtn();
          }
        })
        .catch(function () {
          flag('Network error.', 'err');
          refreshSaveBtn();
        });
    });
  }

  var searchInput = document.getElementById('attnSearchInput');
  if (searchInput) {
    searchInput.addEventListener('input', function () {
      var term = searchInput.value.trim().toLowerCase();
      document.querySelectorAll('#attnSheetBody tr[data-student-row]').forEach(function (row) {
        var name = row.getAttribute('data-student-name') || '';
        row.classList.toggle('attn-row-hidden', term !== '' && name.indexOf(term) === -1);
      });
    });
  }

  var gradeSelect = document.getElementById('attnGradeSelect');
  var sectionSelect = document.getElementById('attnSectionSelect');
  if (gradeSelect && sectionSelect) {
    gradeSelect.addEventListener('change', function () {
      var grade = gradeSelect.value;
      var firstMatch = null;
      Array.prototype.forEach.call(sectionSelect.options, function (opt) {
        var matches = opt.getAttribute('data-grade') === grade;
        opt.hidden = ! matches;
        if (matches && ! firstMatch) { firstMatch = opt; }
      });
      if (firstMatch) {
        sectionSelect.value = firstMatch.value;
      }
      document.getElementById('attnSheetFilters').submit();
    });
  }

  if (sectionSelect) {
    sectionSelect.addEventListener('change', function () {
      document.getElementById('attnSheetFilters').submit();
    });
  }

  var monthSelect = document.getElementById('attnMonthSelect');
  if (monthSelect) {
    monthSelect.addEventListener('change', function () {
      document.getElementById('attnSheetFilters').submit();
    });
  }

  var printBtn = document.getElementById('attnPrintBtn');
  if (printBtn) {
    printBtn.addEventListener('click', function () { window.print(); });
  }
})();
</script>
