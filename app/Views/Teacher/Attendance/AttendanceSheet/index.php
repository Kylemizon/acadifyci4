<?php
$classList = $classList ?? [];
$selectedClass = is_array($selectedClass ?? null) ? $selectedClass : [];
$selectedScheduleId = (int) ($selectedScheduleId ?? 0);
$selectedDate = (string) ($selectedDate ?? date('Y-m-d'));
$attendanceRows = $attendanceRows ?? [];
$attendanceSummary = is_array($attendanceSummary ?? null) ? $attendanceSummary : [
    'total' => 0,
    'present' => 0,
    'absent' => 0,
    'late' => 0,
    'excused' => 0,
    'unmarked' => 0,
];
$submissionStatus = is_array($submissionStatus ?? null) ? $submissionStatus : [
    'key' => 'draft',
    'label' => 'Draft',
    'badge' => 'bg-warning text-dark',
    'can_edit' => true,
];

$statusKey = (string) ($submissionStatus['key'] ?? 'draft');
$statusLabel = (string) ($submissionStatus['label'] ?? 'Draft');
$statusBadge = (string) ($submissionStatus['badge'] ?? 'bg-warning text-dark');
$canEdit = (bool) ($submissionStatus['can_edit'] ?? true);
$unmarkedCount = (int) ($attendanceSummary['unmarked'] ?? 0);
$canSubmit = $selectedScheduleId > 0 && $canEdit && $unmarkedCount === 0;

$selectedClassLabel = trim((string) (($selectedClass['grade_name'] ?? '') . ' - ' . ($selectedClass['section_name'] ?? '')));
$selectedSubjectLabel = trim((string) ($selectedClass['subject_name'] ?? ''));
$dateLabel = $selectedDate !== '' ? date('F d, Y', strtotime($selectedDate)) : date('F d, Y');
?>

<style>
  .attendance-shell {
    display: grid;
    gap: 1rem;
  }

  .attendance-row {
    display: grid;
    gap: 1rem;
  }

  @media (min-width: 992px) {
    .attendance-row {
      grid-template-columns: 280px 220px minmax(0, 1fr);
      align-items: start;
    }
  }

  @media (min-width: 1200px) {
    .attendance-row {
      grid-template-columns: 300px 240px minmax(0, 1fr);
    }
  }

  .sheet-hero,
  .sheet-card {
    border: 0;
    border-radius: 20px;
    box-shadow: 0 14px 34px rgba(15, 23, 42, 0.08);
    background: #fff;
  }

  .sheet-hero {
    background: linear-gradient(130deg, #0b132b 0%, #1d4ed8 45%, #0f766e 100%);
    color: #fff;
  }

  .sheet-status {
    border-radius: 999px;
    padding: 0.35rem 0.75rem;
    font-weight: 700;
  }

  .sheet-summary-grid {
    display: grid;
    gap: 0.75rem;
    grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
  }

  .sheet-summary-item {
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: 0.7rem;
    background: linear-gradient(180deg, #fff, #f8fafc);
  }

  .sheet-summary-item .label {
    font-size: 0.75rem;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  .sheet-summary-item .value {
    font-size: 1.25rem;
    font-weight: 800;
  }

  .sheet-table thead th {
    background: #0f172a;
    color: #fff;
    border-bottom: 0;
  }

  .row-present {
    background: rgba(34, 197, 94, 0.1);
  }

  .row-absent {
    background: rgba(239, 68, 68, 0.1);
  }

  .row-late {
    background: rgba(245, 158, 11, 0.12);
  }

  .row-excused {
    background: rgba(59, 130, 246, 0.12);
  }

  .sheet-sticky-actions {
    position: sticky;
    bottom: 12px;
    z-index: 20;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    box-shadow: 0 10px 26px rgba(15, 23, 42, 0.12);
    padding: 12px;
  }
</style>

<div class="container">
  <div class="page-inner attendance-shell">
    <div class="card sheet-hero">
      <div class="card-body p-4 p-lg-5 d-flex justify-content-between flex-wrap gap-3">
        <div>
          <div class="text-uppercase small fw-semibold text-white-50 mb-2">Attendance Sheet</div>
          <h3 class="fw-bold mb-1 text-white">Teacher Attendance Encoding</h3>
          <div class="text-white-50">Fast table-based attendance with bulk actions and validation.</div>
        </div>
        <div class="text-end">
          <div class="small text-white-50 mb-1">Status</div>
          <span class="badge <?= esc($statusBadge) ?> sheet-status"><?= esc($statusLabel) ?></span>
        </div>
      </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success mb-0"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger mb-0"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="attendance-row">
      <div class="card sheet-card">
        <div class="card-body">
          <form method="get" action="<?= base_url('teacher/attendance/sheet') ?>" class="row g-3 align-items-end">
            <input type="hidden" name="attendance_tab" value="sheet">
            <div class="col-12">
              <label class="form-label fw-semibold">Class</label>
              <select class="form-select form-select-lg" name="schedule_id" id="sheetSchedule">
                <option value="0">Select Class</option>
                <?php foreach ($classList as $class): ?>
                  <?php
                    $sid = (int) ($class['schedule_id'] ?? 0);
                    if ($sid <= 0) {
                        continue;
                    }
                    $label = trim((string) (($class['grade_name'] ?? '') . ' - ' . ($class['section_name'] ?? '') . ' | ' . ($class['subject_name'] ?? '')));
                  ?>
                  <option value="<?= $sid ?>"<?= $sid === $selectedScheduleId ? ' selected' : '' ?>><?= esc($label) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Subject</label>
              <input type="text" class="form-control form-control-lg" value="<?= esc($selectedSubjectLabel !== '' ? $selectedSubjectLabel : 'Select class first') ?>" readonly>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Date</label>
              <input type="date" class="form-control form-control-lg" name="date" value="<?= esc($selectedDate) ?>">
            </div>
            <div class="col-12 d-grid">
              <button type="submit" class="btn btn-primary btn-lg">Load Class</button>
            </div>
          </form>
        </div>
      </div>

      <div class="card sheet-card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
              <h5 class="mb-1">Summary</h5>
              <div class="text-muted small">Current attendance totals for the selected class.</div>
            </div>
          </div>

          <div class="sheet-summary-grid">
            <div class="sheet-summary-item"><div class="label">Present</div><div class="value text-success" id="sumPresent"><?= esc((string) ($attendanceSummary['present'] ?? 0)) ?></div></div>
            <div class="sheet-summary-item"><div class="label">Absent</div><div class="value text-danger" id="sumAbsent"><?= esc((string) ($attendanceSummary['absent'] ?? 0)) ?></div></div>
            <div class="sheet-summary-item"><div class="label">Late</div><div class="value text-warning" id="sumLate"><?= esc((string) ($attendanceSummary['late'] ?? 0)) ?></div></div>
            <div class="sheet-summary-item"><div class="label">Excused</div><div class="value text-primary" id="sumExcused"><?= esc((string) ($attendanceSummary['excused'] ?? 0)) ?></div></div>
          </div>
        </div>
      </div>

      <div class="card sheet-card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
              <h5 class="mb-1">Attendance Sheet</h5>
              <div class="text-muted small">
                <?= esc($selectedClassLabel !== '' ? $selectedClassLabel : 'No class selected') ?>
                <?php if ($selectedDate !== ''): ?> | <?= esc($dateLabel) ?><?php endif; ?>
              </div>
            </div>
          </div>

          <?php if ($selectedScheduleId <= 0): ?>
            <div class="alert alert-info">Please select class and date, then click Load Class.</div>
          <?php else: ?>
            <form method="post" action="<?= base_url('teacher/attendance/save') ?>" id="attendanceForm">
              <?= csrf_field() ?>
              <input type="hidden" name="schedule_id" value="<?= $selectedScheduleId ?>">
              <input type="hidden" name="attendance_date" value="<?= esc($selectedDate) ?>">
              <input type="hidden" name="submit_mode" id="submitMode" value="draft">

              <div class="d-flex flex-wrap gap-2 mb-3">
                <button type="button" class="btn btn-outline-success" id="markAllPresent"<?= ! $canEdit ? ' disabled' : '' ?>>Mark All Present</button>
                <button type="button" class="btn btn-outline-secondary" id="clearAll"<?= ! $canEdit ? ' disabled' : '' ?>>Clear All</button>
                <button type="button" class="btn btn-outline-primary" id="autoTimeIn"<?= ! $canEdit ? ' disabled' : '' ?>>Auto Time-In</button>
              </div>

              <div class="table-responsive">
                <table class="table table-hover align-middle sheet-table mb-0" id="sheetTable">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Student Name</th>
                      <th>Status</th>
                      <th>Time In</th>
                      <th>Remarks</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($attendanceRows as $row): ?>
                      <?php
                        $studentId = (int) ($row['student_id'] ?? 0);
                        $status = (string) ($row['status'] ?? '');
                      ?>
                      <tr class="<?= esc((string) ($row['row_class'] ?? 'row-unmarked')) ?>" data-row>
                        <td><?= esc((string) ($row['no'] ?? '')) ?></td>
                        <td><?= esc((string) ($row['student_name'] ?? 'N/A')) ?></td>
                        <td>
                          <select class="form-select status-select" name="attendance[<?= $studentId ?>][status]"<?= ! $canEdit ? ' disabled' : '' ?>>
                            <option value="">Select</option>
                            <?php foreach (['Present', 'Absent', 'Late', 'Excused'] as $opt): ?>
                              <option value="<?= $opt ?>"<?= $status === $opt ? ' selected' : '' ?>><?= $opt ?></option>
                            <?php endforeach; ?>
                          </select>
                        </td>
                        <td>
                          <input type="text" class="form-control timein-input" name="attendance[<?= $studentId ?>][time_in]" value="<?= esc((string) ($row['time_in'] ?? '')) ?>" placeholder="7:30 AM"<?= ! $canEdit ? ' disabled' : '' ?>>
                        </td>
                        <td>
                          <input type="text" class="form-control" name="attendance[<?= $studentId ?>][remarks]" value="<?= esc((string) ($row['remarks'] ?? '')) ?>" placeholder="Optional note"<?= ! $canEdit ? ' disabled' : '' ?>>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                    <?php if (empty($attendanceRows)): ?>
                      <tr><td colspan="5" class="text-center text-muted py-4">No students found for selected class.</td></tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>

              <div class="sheet-sticky-actions mt-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="fw-semibold text-danger" id="validationLabel">
                  <?php if ($unmarkedCount > 0): ?>
                    <?= esc((string) $unmarkedCount) ?> students not yet marked.
                  <?php else: ?>
                    All students are marked.
                  <?php endif; ?>
                </div>
                <div class="d-flex flex-wrap gap-2">
                  <button type="submit" class="btn btn-outline-secondary" id="saveDraftBtn"<?= ! $canEdit ? ' disabled' : '' ?>>Save Draft</button>
                  <button type="button" class="btn btn-primary" id="submitAttendanceBtn"<?= $canSubmit ? '' : ' disabled' ?>>Submit Attendance</button>
                </div>
              </div>
            </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('attendanceForm');
    if (!form) return;

    const statusSelects = Array.from(form.querySelectorAll('.status-select'));
    const submitBtn = document.getElementById('submitAttendanceBtn');
    const saveDraftBtn = document.getElementById('saveDraftBtn');
    const submitMode = document.getElementById('submitMode');
    const validationLabel = document.getElementById('validationLabel');
    const markAllPresentBtn = document.getElementById('markAllPresent');
    const clearAllBtn = document.getElementById('clearAll');
    const autoTimeInBtn = document.getElementById('autoTimeIn');

    const nowTime = function () {
      const d = new Date();
      let h = d.getHours();
      const m = String(d.getMinutes()).padStart(2, '0');
      const ampm = h >= 12 ? 'PM' : 'AM';
      h = h % 12;
      h = h ? h : 12;
      return h + ':' + m + ' ' + ampm;
    };

    const rowClassFor = function (status) {
      const s = String(status || '').toLowerCase();
      if (s === 'present') return 'row-present';
      if (s === 'absent') return 'row-absent';
      if (s === 'late') return 'row-late';
      if (s === 'excused') return 'row-excused';
      return 'row-unmarked';
    };

    const recalc = function () {
      let present = 0;
      let absent = 0;
      let late = 0;
      let excused = 0;
      let unmarked = 0;

      statusSelects.forEach(function (sel) {
        const status = String(sel.value || '');
        const row = sel.closest('tr[data-row]');
        if (row) {
          row.classList.remove('row-present', 'row-absent', 'row-late', 'row-excused', 'row-unmarked');
          row.classList.add(rowClassFor(status));
        }

        const lower = status.toLowerCase();
        if (lower === 'present') present++;
        else if (lower === 'absent') absent++;
        else if (lower === 'late') late++;
        else if (lower === 'excused') excused++;
        else unmarked++;
      });

      const sumPresent = document.getElementById('sumPresent');
      const sumAbsent = document.getElementById('sumAbsent');
      const sumLate = document.getElementById('sumLate');
      const sumExcused = document.getElementById('sumExcused');
      if (sumPresent) sumPresent.textContent = String(present);
      if (sumAbsent) sumAbsent.textContent = String(absent);
      if (sumLate) sumLate.textContent = String(late);
      if (sumExcused) sumExcused.textContent = String(excused);

      if (validationLabel) {
        validationLabel.textContent = unmarked > 0
          ? String(unmarked) + ' students not yet marked.'
          : 'All students are marked.';
        validationLabel.classList.toggle('text-danger', unmarked > 0);
      }

      if (submitBtn) {
        submitBtn.disabled = unmarked > 0 || statusSelects.length === 0;
      }
    };

    statusSelects.forEach(function (sel) {
      sel.addEventListener('change', function () {
        const row = sel.closest('tr[data-row]');
        if (!row) return;
        const timeIn = row.querySelector('.timein-input');
        const status = String(sel.value || '').toLowerCase();
        if (timeIn && (status === 'present' || status === 'late') && timeIn.value.trim() === '') {
          timeIn.value = nowTime();
        }
        if (timeIn && (status === 'absent' || status === 'excused' || status === '')) {
          timeIn.value = '';
        }
        recalc();
      });
    });

    if (markAllPresentBtn) {
      markAllPresentBtn.addEventListener('click', function () {
        statusSelects.forEach(function (sel) {
          sel.value = 'Present';
        });
        form.querySelectorAll('.timein-input').forEach(function (input) {
          if (input.value.trim() === '') input.value = nowTime();
        });
        recalc();
      });
    }

    if (clearAllBtn) {
      clearAllBtn.addEventListener('click', function () {
        statusSelects.forEach(function (sel) {
          sel.value = '';
        });
        form.querySelectorAll('.timein-input').forEach(function (input) {
          input.value = '';
        });
        recalc();
      });
    }

    if (autoTimeInBtn) {
      autoTimeInBtn.addEventListener('click', function () {
        form.querySelectorAll('tr[data-row]').forEach(function (row) {
          const sel = row.querySelector('.status-select');
          const input = row.querySelector('.timein-input');
          if (!sel || !input) return;
          const lower = String(sel.value || '').toLowerCase();
          if ((lower === 'present' || lower === 'late') && input.value.trim() === '') {
            input.value = nowTime();
          }
        });
      });
    }

    if (saveDraftBtn) {
      saveDraftBtn.addEventListener('click', function () {
        if (submitMode) submitMode.value = 'draft';
      });
    }

    if (submitBtn) {
      submitBtn.addEventListener('click', function () {
        if (submitBtn.disabled) return;
        if (submitMode) submitMode.value = 'submit';
        form.submit();
      });
    }

    recalc();
  });
</script>
