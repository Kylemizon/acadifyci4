<?php
$classList = $classList ?? [];
$selectedScheduleId = (int) ($selectedScheduleId ?? 0);
$selectedMonth = (string) ($selectedMonth ?? date('Y-m'));
$today = (string) ($today ?? date('Y-m-d'));
$schoolYear = (string) ($schoolYear ?? '');
$selectedClass = is_array($selectedClass ?? null) ? $selectedClass : [];
$grid = is_array($grid ?? null) ? $grid : ['dates' => [], 'students' => [], 'matrix' => [], 'stats' => []];
$submissionStatus = is_array($submissionStatus ?? null) ? $submissionStatus : ['key' => 'draft', 'label' => 'Draft', 'badge' => 'bg-warning text-dark', 'can_edit' => true];
$availableMonths = $availableMonths ?? [date('Y-m')];

$dates = $grid['dates'] ?? [];
$students = $grid['students'] ?? [];
$matrix = $grid['matrix'] ?? [];
$stats = $grid['stats'] ?? [];

$canEdit = (bool) ($submissionStatus['can_edit'] ?? true);
$statusLabel = (string) ($submissionStatus['label'] ?? 'Draft');
$statusBadgeClass = (string) ($submissionStatus['badge'] ?? 'bg-warning text-dark');

$gradeSectionLabel = trim((string) (($selectedClass['grade_name'] ?? '') . ' - ' . ($selectedClass['section_name'] ?? '')), ' -');
$subjectLabel = (string) ($selectedClass['subject_name'] ?? '');
$startTime = (string) ($selectedClass['start_time'] ?? '');
$endTime = (string) ($selectedClass['end_time'] ?? '');
$periodLabel = $startTime !== '' ? date('g:i A', strtotime($startTime)) . ' - ' . ($endTime !== '' ? date('g:i A', strtotime($endTime)) : '') : '';
$roomLabel = (string) ($selectedClass['room'] ?? '');

$todayLabel = date('F j, Y', strtotime($today));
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

  .attn-shell h3, .attn-shell .text-white-50, .attn-shell .attn-meta { position: relative; }

  .attn-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 1.25rem;
    margin-top: 0.9rem;
    font-size: 0.85rem;
  }

  .attn-meta strong { color: #fff; }

  .attn-card {
    border: 0;
    border-radius: 22px;
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.08);
  }

  .attn-status-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.35rem 0.8rem;
    border-radius: 999px;
    font-weight: 700;
    font-size: 0.76rem;
  }

  .attn-class-card {
    border-radius: 18px;
    border: 1px solid #e2e8f0;
    padding: 1.1rem;
    height: 100%;
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    transition: box-shadow 0.2s ease, transform 0.2s ease;
  }

  .attn-class-card:hover { box-shadow: 0 14px 28px rgba(15, 23, 42, 0.1); transform: translateY(-2px); }

  .attn-class-title { font-weight: 700; font-size: 1.05rem; color: #0f172a; }
  .attn-class-sub { color: #64748b; font-size: 0.86rem; }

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
    padding: 0.55rem 0.7rem;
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

  .attn-date-th.is-today { background: #0f766e; }

  .attn-cell-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 26px;
    border-radius: 8px;
    font-weight: 700;
  }

  .attn-cell-present { background: rgba(34, 197, 94, 0.15); color: #15803d; }
  .attn-cell-absent { background: rgba(239, 68, 68, 0.15); color: #b91c1c; }
  .attn-cell-late { background: rgba(245, 158, 11, 0.18); color: #b45309; }
  .attn-cell-excused { background: rgba(59, 130, 246, 0.15); color: #1d4ed8; }
  .attn-cell-empty { background: #f1f5f9; color: #94a3b8; border: 1px dashed #cbd5e1; }

  .attn-cell-btn {
    border: 0;
    background: none;
    padding: 0;
    cursor: pointer;
  }

  .attn-cell-btn:disabled { cursor: default; opacity: 0.9; }

  .attn-rate-good { color: #15803d; font-weight: 700; }
  .attn-rate-warn { color: #b45309; font-weight: 700; }
  .attn-rate-bad { color: #b91c1c; font-weight: 700; }

  .attn-month-tabs { display: flex; flex-wrap: wrap; gap: 0.5rem; }

  .attn-month-tabs button {
    border: 1px solid #e2e8f0;
    background: #fff;
    border-radius: 999px;
    padding: 0.4rem 1rem;
    font-weight: 600;
    font-size: 0.82rem;
    color: #334155;
  }

  .attn-month-tabs button.active { background: #0f172a; color: #fff; border-color: #0f172a; }

  .attn-save-flag {
    font-size: 0.8rem;
    font-weight: 600;
    color: #64748b;
  }

  .attn-save-flag.ok { color: #15803d; }
  .attn-save-flag.err { color: #b91c1c; }

  .attn-legend { display: flex; flex-wrap: wrap; gap: 1rem; font-size: 0.82rem; color: #475569; }
  .attn-legend-dot { display: inline-block; width: 10px; height: 10px; border-radius: 3px; margin-right: 0.35rem; vertical-align: middle; }
</style>

<div class="container attn-page">
  <div class="page-inner">
    <div class="attn-shell">
      <div class="attn-eyebrow"><i class="fas fa-clipboard-check"></i> Attendance</div>
      <h3 class="fw-bold mt-2 mb-1 text-white">
        <?= $selectedScheduleId > 0 ? esc($gradeSectionLabel !== '' ? $gradeSectionLabel : 'Attendance') : 'My Classes' ?>
      </h3>
      <div class="text-white-50"><?= $selectedScheduleId > 0 ? esc($subjectLabel) : 'Only the classes assigned to you appear here.' ?></div>

      <?php if ($selectedScheduleId > 0): ?>
        <div class="attn-meta text-white-50">
          <?php if ($schoolYear !== ''): ?><div>School Year: <strong><?= esc($schoolYear) ?></strong></div><?php endif; ?>
          <div>Date: <strong><?= esc($todayLabel) ?></strong></div>
          <?php if ($periodLabel !== ''): ?><div>Period: <strong><?= esc($periodLabel) ?></strong></div><?php endif; ?>
          <?php if ($roomLabel !== ''): ?><div>Room: <strong><?= esc($roomLabel) ?></strong></div><?php endif; ?>
          <div><span class="attn-status-chip <?= esc($statusBadgeClass, 'attr') ?>"><?= esc($statusLabel) ?></span></div>
        </div>
      <?php endif; ?>
    </div>

    <?php if ($selectedScheduleId <= 0): ?>

      <div class="row g-3">
        <?php if (empty($classList)): ?>
          <div class="col-12">
            <div class="card attn-card">
              <div class="card-body text-center text-muted py-5">
                <i class="fas fa-chalkboard fa-2x mb-3 d-block"></i>
                No assigned classes found.
              </div>
            </div>
          </div>
        <?php else: ?>
          <?php foreach ($classList as $class): ?>
            <?php
              $cardScheduleId = (int) ($class['schedule_id'] ?? 0);
              $cardLabel = trim((string) (($class['grade_name'] ?? '') . ' - ' . ($class['section_name'] ?? '')), ' -');
              $cardSubject = (string) ($class['subject_name'] ?? '');
              $cardCount = (int) ($class['student_count'] ?? 0);
            ?>
            <div class="col-12 col-md-6 col-lg-4">
              <div class="attn-class-card">
                <div class="attn-class-title"><?= esc($cardLabel !== '' ? $cardLabel : 'Class') ?></div>
                <div class="attn-class-sub mb-2"><?= esc($cardSubject !== '' ? $cardSubject : 'No subject') ?></div>
                <div class="text-muted small mb-3"><i class="fas fa-user-graduate me-1"></i><?= esc((string) $cardCount) ?> Students</div>
                <a href="<?= base_url('teacher/attendance/take?schedule_id=' . $cardScheduleId) ?>" class="btn btn-primary btn-sm w-100">
                  <i class="fas fa-clipboard-check me-1"></i>Take Attendance
                </a>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

    <?php else: ?>

    <div class="card attn-card mb-3">
      <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
          <div class="attn-month-tabs" id="attnMonthTabs">
            <?php foreach ($availableMonths as $ym): ?>
              <button type="button" data-month="<?= esc($ym, 'attr') ?>" class="<?= $ym === $selectedMonth ? 'active' : '' ?>">
                <?= esc(date('F Y', strtotime($ym . '-01'))) ?>
              </button>
            <?php endforeach; ?>
          </div>
          <div class="d-flex align-items-center gap-3">
            <?php if ($canEdit): ?>
              <button type="button" class="btn btn-outline-success btn-sm" id="attnMarkAllBtn"><i class="fas fa-check-double me-1"></i>Mark All Present</button>
            <?php endif; ?>
            <span class="attn-save-flag" id="attnSaveFlag"></span>
            <a href="<?= base_url('teacher/attendance/take') ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-th-large me-1"></i>My Classes</a>
          </div>
        </div>

        <?php if (! $canEdit): ?>
          <div class="alert alert-warning d-flex align-items-center gap-2 mb-3">
            <i class="fas fa-lock"></i>
            <div>Today's attendance is <?= esc(strtolower($statusLabel)) ?> and can no longer be edited.</div>
          </div>
        <?php endif; ?>

        <div class="attn-grid-wrap">
          <table class="attn-grid" id="attnGridTable">
            <thead>
              <tr id="attnGridHeadRow">
                <th class="attn-col-name">Student</th>
                <?php foreach ($dates as $date): ?>
                  <th class="attn-date-th<?= $date === $today ? ' is-today' : '' ?>"><?= esc(date('M j', strtotime($date))) ?></th>
                <?php endforeach; ?>
                <th class="attn-col-stat">P</th>
                <th class="attn-col-stat">L</th>
                <th class="attn-col-stat">A</th>
                <th class="attn-col-stat">E</th>
                <th class="attn-col-stat rate">Rate</th>
              </tr>
            </thead>
            <tbody id="attnGridBody">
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
                  <tr data-student-row="<?= $studentId ?>">
                    <td class="attn-col-name"><?= esc($name !== '' ? $name : 'Unknown') ?></td>
                    <?php foreach ($dates as $date): ?>
                      <?php
                        $cellStatus = (string) ($matrix[$studentId][$date] ?? '');
                        $isToday = $date === $today;
                        $key = strtolower($cellStatus);
                        $badgeClass = $key !== '' ? 'attn-cell-' . $key : 'attn-cell-empty';
                        $symbol = match ($key) {
                            'present' => '&check;',
                            'absent' => 'A',
                            'late' => 'L',
                            'excused' => 'E',
                            default => $isToday ? '+' : '&mdash;',
                        };
                      ?>
                      <td>
                        <?php if ($isToday && $canEdit): ?>
                          <button type="button" class="attn-cell-btn attn-grid-cell" data-student="<?= $studentId ?>" data-status="<?= esc($cellStatus, 'attr') ?>">
                            <span class="attn-cell-badge <?= esc($badgeClass, 'attr') ?>"><?= $symbol ?></span>
                          </button>
                        <?php else: ?>
                          <span class="attn-cell-badge <?= esc($badgeClass, 'attr') ?>"><?= $symbol ?></span>
                        <?php endif; ?>
                      </td>
                    <?php endforeach; ?>
                    <td class="attn-col-stat"><?= esc((string) ($studentStats['present'] ?? 0)) ?></td>
                    <td class="attn-col-stat"><?= esc((string) ($studentStats['late'] ?? 0)) ?></td>
                    <td class="attn-col-stat"><?= esc((string) ($studentStats['absent'] ?? 0)) ?></td>
                    <td class="attn-col-stat"><?= esc((string) ($studentStats['excused'] ?? 0)) ?></td>
                    <td class="attn-col-stat rate <?= esc($rateClass, 'attr') ?>"><?= esc(number_format($rate, 0)) ?>%</td>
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
          <span class="text-muted">Click today's column to mark &mdash; it cycles Present &rarr; Late &rarr; Absent &rarr; Excused.</span>
        </div>
      </div>
    </div>

    <?php endif; ?>
  </div>
</div>

<script>
(function () {
  var scheduleId = <?= (int) $selectedScheduleId ?>;
  if (! scheduleId) { return; }

  var canEdit = <?= $canEdit ? 'true' : 'false' ?>;
  var today = <?= json_encode($today) ?>;
  var saveFlag = document.getElementById('attnSaveFlag');
  var gridTable = document.getElementById('attnGridTable');
  var STATUS_CYCLE = ['Present', 'Late', 'Absent', 'Excused'];
  var SYMBOL = { Present: '&check;', Late: 'L', Absent: 'A', Excused: 'E' };

  function flag(text, kind) {
    if (! saveFlag) { return; }
    saveFlag.textContent = text;
    saveFlag.className = 'attn-save-flag' + (kind ? ' ' + kind : '');
    if (kind === 'ok') {
      window.clearTimeout(flag._t);
      flag._t = window.setTimeout(function () { saveFlag.textContent = ''; saveFlag.className = 'attn-save-flag'; }, 2000);
    }
  }

  function saveCell(studentId, status) {
    var body = new URLSearchParams();
    body.set('schedule_id', String(scheduleId));
    body.set('student_id', String(studentId));
    body.set('status', status);

    return fetch('<?= base_url('teacher/attendance/save-cell') ?>', {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: body
    }).then(function (res) { return res.json().then(function (json) { return { httpOk: res.ok, json: json }; }); });
  }

  function applyCellVisual(btn, status) {
    var badge = btn.querySelector('.attn-cell-badge');
    if (! badge) { return; }
    badge.className = 'attn-cell-badge attn-cell-' + status.toLowerCase();
    badge.innerHTML = SYMBOL[status] || '';
    btn.setAttribute('data-status', status);
  }

  function refreshGrid() {
    var monthBtn = document.querySelector('#attnMonthTabs button.active');
    var month = monthBtn ? monthBtn.getAttribute('data-month') : '<?= esc($selectedMonth) ?>';

    fetch('<?= base_url('teacher/attendance/grid-data') ?>?schedule_id=' + scheduleId + '&month=' + encodeURIComponent(month))
      .then(function (res) { return res.json(); })
      .then(function (json) {
        if (! json || ! json.ok) { return; }
        renderGrid(json.grid, month === json.today.slice(0, 7));
      })
      .catch(function () {});
  }

  function escapeHtml(value) {
    return String(value == null ? '' : value)
      .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  function renderGrid(grid, isCurrentMonth) {
    if (! gridTable) { return; }
    var dates = grid.dates || [];
    var students = grid.students || [];
    var matrix = grid.matrix || {};
    var stats = grid.stats || {};

    var headRow = document.getElementById('attnGridHeadRow');
    var headHtml = '<th class="attn-col-name">Student</th>';
    dates.forEach(function (d) {
      var isToday = d === today;
      var dt = new Date(d + 'T00:00:00');
      var label = dt.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
      headHtml += '<th class="attn-date-th' + (isToday ? ' is-today' : '') + '">' + label + '</th>';
    });
    headHtml += '<th class="attn-col-stat">P</th><th class="attn-col-stat">L</th><th class="attn-col-stat">A</th><th class="attn-col-stat">E</th><th class="attn-col-stat rate">Rate</th>';
    if (headRow) { headRow.innerHTML = headHtml; }

    var body = document.getElementById('attnGridBody');
    if (! body) { return; }

    if (students.length === 0) {
      body.innerHTML = '<tr><td colspan="' + (6 + dates.length) + '" class="text-center text-muted py-4">No students found for this class.</td></tr>';
      return;
    }

    var rowsHtml = '';
    students.forEach(function (student) {
      var studentId = parseInt(student.student_id, 10);
      var name = (student.last_name || '') + (student.last_name && student.first_name ? ', ' : '') + (student.first_name || '');
      var s = stats[studentId] || stats[String(studentId)] || { present: 0, late: 0, absent: 0, excused: 0, rate: 0 };
      var rate = parseFloat(s.rate || 0);
      var rateClass = rate >= 90 ? 'attn-rate-good' : (rate >= 75 ? 'attn-rate-warn' : 'attn-rate-bad');

      rowsHtml += '<tr data-student-row="' + studentId + '"><td class="attn-col-name">' + escapeHtml(name || 'Unknown') + '</td>';

      dates.forEach(function (d) {
        var perDate = matrix[studentId] || matrix[String(studentId)] || {};
        var status = perDate[d] || '';
        var isToday = d === today;
        var key = status.toLowerCase();
        var badgeClass = key ? 'attn-cell-' + key : 'attn-cell-empty';
        var symbol = SYMBOL[status] || (isToday ? '+' : '&mdash;');

        if (isToday && canEdit) {
          rowsHtml += '<td><button type="button" class="attn-cell-btn attn-grid-cell" data-student="' + studentId + '" data-status="' + escapeHtml(status) + '"><span class="attn-cell-badge ' + badgeClass + '">' + symbol + '</span></button></td>';
        } else {
          rowsHtml += '<td><span class="attn-cell-badge ' + badgeClass + '">' + symbol + '</span></td>';
        }
      });

      rowsHtml += '<td class="attn-col-stat">' + (s.present || 0) + '</td>';
      rowsHtml += '<td class="attn-col-stat">' + (s.late || 0) + '</td>';
      rowsHtml += '<td class="attn-col-stat">' + (s.absent || 0) + '</td>';
      rowsHtml += '<td class="attn-col-stat">' + (s.excused || 0) + '</td>';
      rowsHtml += '<td class="attn-col-stat rate ' + rateClass + '">' + rate.toFixed(0) + '%</td>';
      rowsHtml += '</tr>';
    });

    body.innerHTML = rowsHtml;
  }

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.attn-grid-cell');
    if (! btn || ! gridTable || ! gridTable.contains(btn)) { return; }

    var current = btn.getAttribute('data-status') || '';
    var idx = STATUS_CYCLE.indexOf(current);
    var next = STATUS_CYCLE[(idx + 1) % STATUS_CYCLE.length];
    var studentId = btn.getAttribute('data-student');

    applyCellVisual(btn, next);
    flag('Saving…');

    saveCell(studentId, next).then(function (result) {
      if (result.json && result.json.ok) {
        flag('Saved', 'ok');
        var row = btn.closest('tr');
        if (row) {
          fetch('<?= base_url('teacher/attendance/grid-data') ?>?schedule_id=' + scheduleId + '&month=' + encodeURIComponent('<?= esc($selectedMonth) ?>'))
            .then(function (res) { return res.json(); })
            .then(function (json) { if (json && json.ok) { renderGrid(json.grid, true); } })
            .catch(function () {});
        }
      } else {
        applyCellVisual(btn, current);
        flag((result.json && result.json.error) || 'Unable to save.', 'err');
      }
    }).catch(function () {
      applyCellVisual(btn, current);
      flag('Network error.', 'err');
    });
  });

  var markAllBtn = document.getElementById('attnMarkAllBtn');
  if (markAllBtn) {
    markAllBtn.addEventListener('click', function () {
      var cells = Array.prototype.slice.call(document.querySelectorAll('.attn-grid-cell'));
      if (cells.length === 0) { return; }
      flag('Saving all…');

      var jobs = cells.map(function (btn) {
        applyCellVisual(btn, 'Present');
        return saveCell(btn.getAttribute('data-student'), 'Present');
      });

      Promise.all(jobs).then(function () {
        flag('Saved', 'ok');
        refreshGrid();
      }).catch(function () {
        flag('Some rows failed to save.', 'err');
      });
    });
  }

  var monthTabs = document.getElementById('attnMonthTabs');
  if (monthTabs) {
    monthTabs.addEventListener('click', function (e) {
      var btn = e.target.closest('button[data-month]');
      if (! btn) { return; }

      Array.prototype.forEach.call(monthTabs.querySelectorAll('button'), function (b) { b.classList.remove('active'); });
      btn.classList.add('active');

      var month = btn.getAttribute('data-month');
      flag('Loading…');

      fetch('<?= base_url('teacher/attendance/grid-data') ?>?schedule_id=' + scheduleId + '&month=' + encodeURIComponent(month))
        .then(function (res) { return res.json(); })
        .then(function (json) {
          if (! json || ! json.ok) { flag('Unable to load.', 'err'); return; }
          renderGrid(json.grid, month === json.today.slice(0, 7));
          flag('');
        })
        .catch(function () { flag('Network error.', 'err'); });
    });
  }
})();
</script>
