<?php
$search = (string) ($search ?? '');
$date = (string) ($date ?? '');
$gradeLevelId = (int) ($gradeLevelId ?? 0);
$rows = $rows ?? [];
$gradeLevelOptions = $gradeLevelOptions ?? [];

$statusMeta = [
    'Draft' => ['chip' => 'at-chip-muted', 'icon' => 'fas fa-edit'],
    'Ongoing' => ['chip' => 'at-chip-neutral', 'icon' => 'fas fa-hourglass-half'],
    'Submitted' => ['chip' => 'at-chip-warn', 'icon' => 'fas fa-paper-plane'],
    'Approved' => ['chip' => 'at-chip-good', 'icon' => 'fas fa-check-circle'],
    'Rejected' => ['chip' => 'at-chip-bad', 'icon' => 'fas fa-times-circle'],
];
?>

<div class="container">
  <div class="page-inner">
    <div class="grade-admin-hero mb-4">
      <div class="grade-hero-intro">
        <div class="text-uppercase fw-semibold small text-white-50 mb-2">Attendance Monitoring</div>
        <h3 class="fw-bold mb-2 text-white">Teacher Attendance Overview</h3>
        <p class="mb-0 text-white-75">View teacher attendance submissions by class and date.</p>
      </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success shadow-sm d-flex align-items-center gap-2"><i class="fas fa-check-circle"></i><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger shadow-sm d-flex align-items-center gap-2"><i class="fas fa-exclamation-triangle"></i><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <style>
      .grade-admin-hero {
        background: linear-gradient(135deg, #0f172a 0%, #334155 55%, #0891b2 100%);
        color: #fff;
        border-radius: 20px;
        padding: 26px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 24px;
        box-shadow: 0 20px 48px rgba(15, 23, 42, 0.22);
      }

      .grade-hero-intro { max-width: 52ch; }

      .panel-card {
        border: 0;
        border-radius: 22px;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
      }

      .attendance-table thead th {
        background: #0f172a;
        color: #fff;
        border-bottom: 0;
      }

      .at-chip {
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.35rem 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        white-space: nowrap;
      }

      .at-chip-neutral { background: #fef3c7; color: #92400e; }
      .at-chip-warn { background: #dbeafe; color: #1d4ed8; }
      .at-chip-good { background: #dcfce7; color: #15803d; }
      .at-chip-bad { background: #fee2e2; color: #b91c1c; }
      .at-chip-muted { background: #f5f5f4; color: #57534e; }

      .grade-tabs .attendance-tab-btn {
        border-radius: 10px;
        font-size: 0.82rem;
        font-weight: 600;
        padding: 0.45rem 0.9rem;
        white-space: nowrap;
        transition: all 0.2s ease;
      }

      .grade-tabs .attendance-tab-btn.active,
      .grade-tabs .attendance-tab-btn.btn-primary {
        background: #0891b2;
        color: #fff;
        border-color: #0891b2;
        box-shadow: 0 4px 12px rgba(8, 145, 178, 0.25);
      }

      .grade-tabs .attendance-tab-btn:not(.btn-primary) {
        background: #fff;
        color: #0f172a;
        border-color: #e2e8f0;
      }

      .grade-tabs .attendance-tab-btn:not(.btn-primary):hover {
        background: #f0fdfa;
        border-color: #0891b2;
        color: #0891b2;
      }

      .grade-tabs .attendance-tab-btn .badge {
        font-size: 0.68rem;
        font-weight: 700;
      }

      @media (max-width: 767.98px) {
        .grade-admin-hero { padding: 22px; }
      }
    </style>

    <div class="card panel-card mb-4">
      <div class="card-body">
        <form method="get" action="<?= base_url('admin/attendance-monitoring') ?>" class="row g-3 align-items-end">
          <div class="col-12 col-lg-3">
            <label class="form-label fw-semibold">Search (Teacher / Subject)</label>
            <input type="text" name="q" value="<?= esc($search) ?>" class="form-control form-control-lg" placeholder="Teacher / Subject">
          </div>
          <div class="col-6 col-lg-3">
            <label class="form-label fw-semibold">Date</label>
            <input type="date" name="date" value="<?= esc($date) ?>" class="form-control form-control-lg">
          </div>
          <div class="col-6 col-lg-3">
            <label class="form-label fw-semibold">Grade Level</label>
            <select name="grade_level_id" class="form-select form-select-lg">
              <option value="0">All Grade Levels</option>
              <?php foreach ($gradeLevelOptions as $option): ?>
                <?php $id = (int) ($option['grade_level_id'] ?? 0); ?>
                <option value="<?= $id ?>"<?= $id === $gradeLevelId ? ' selected' : '' ?>><?= esc((string) ($option['grade_name'] ?? '')) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12 col-lg-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-lg flex-fill">Filter</button>
            <a href="<?= base_url('admin/attendance-monitoring') ?>" class="btn btn-outline-secondary btn-lg flex-fill">Reset</a>
          </div>
        </form>
      </div>
    </div>

    <div class="card panel-card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
          <div>
            <h5 class="mb-1">Attendance Monitoring</h5>
            <div class="text-muted">Teacher attendance submissions by class/date with admin review controls.</div>
          </div>
          <span class="badge bg-light text-dark border" id="attendanceRecordCount"><?= esc((string) count($rows)) ?> records</span>
        </div>

        <?php
          $gradeCounts = ['all' => count($rows)];
          foreach ($rows as $r) {
              $g = (string) ($r['grade_name'] ?? '');
              if ($g !== '') {
                  $gradeCounts[$g] = ($gradeCounts[$g] ?? 0) + 1;
              }
          }
          $allGrades = ['Kinder', 'Grade 1', 'Grade 2', 'Grade 3', 'Grade 4', 'Grade 5', 'Grade 6', 'Grade 7', 'Grade 8', 'Grade 9', 'Grade 10', 'Grade 11', 'Grade 12'];
        ?>
        <div class="grade-tabs d-flex gap-2 mb-3 flex-wrap" id="attendanceTabs">
          <button type="button" class="btn btn-primary attendance-tab-btn" data-grade-tab="all">
            All <span class="badge bg-white text-dark ms-1"><?= (int) ($gradeCounts['all'] ?? 0) ?></span>
          </button>
          <?php foreach ($allGrades as $gradeName): ?>
            <?php $count = $gradeCounts[$gradeName] ?? 0; ?>
            <button type="button" class="btn btn-outline-secondary attendance-tab-btn" data-grade-tab="<?= esc($gradeName, 'attr') ?>">
              <?= esc($gradeName) ?> <span class="badge bg-white text-dark ms-1"><?= (int) $count ?></span>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="table-responsive">
          <table class="table table-hover align-middle attendance-table mb-0">
            <thead>
              <tr>
                <th style="width:40px">#</th>
                <th>Teacher Name</th>
                <th>Subject</th>
                <th>Grade</th>
                <th>Section</th>
                <th>Date</th>
                <th>Status</th>
                <th class="text-end">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($rows as $rowIdx => $row): ?>
                <?php
                  $submissionId = (int) ($row['submission_id'] ?? 0);
                  $statusLabel = (string) ($row['status_label'] ?? 'Ongoing');
                  $statusMetaRow = $statusMeta[$statusLabel] ?? $statusMeta['Ongoing'];
                  $actionLabel = (string) ($row['action_label'] ?? 'View');
                  $actionClass = $actionLabel === 'Review' ? 'btn btn-sm btn-primary' : 'btn btn-sm btn-outline-secondary';
                ?>
                <tr data-att-grade="<?= esc((string) ($row['grade_name'] ?? ''), 'attr') ?>">
                  <td><?= $rowIdx + 1 ?></td>
                  <td class="fw-semibold"><?= esc((string) ($row['teacher_name'] ?? 'None')) ?></td>
                  <td><?= esc((string) ($row['subject_name'] ?? 'None')) ?></td>
                  <td><?= esc((string) ($row['grade_name'] ?? 'None')) ?></td>
                  <td><?= esc((string) ($row['section_name'] ?? 'None')) ?></td>
                  <td><?= esc((string) ($row['attendance_date'] ?? 'None')) ?></td>
                  <td><span class="at-chip <?= esc($statusMetaRow['chip']) ?>"><i class="<?= esc($statusMetaRow['icon']) ?>"></i> <?= esc($statusLabel) ?></span></td>
                  <td class="text-end">
                    <a href="<?= base_url('admin/attendance-monitoring/review/' . $submissionId) ?>" class="<?= esc($actionClass) ?>"><?= esc($actionLabel) ?></a>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($rows)): ?>
                <tr data-att-status-empty>
                  <td colspan="8" class="text-center text-muted py-5">No attendance records found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <script>
    (function () {
      var tabs = document.getElementById('attendanceTabs');
      var tbody = tabs ? tabs.closest('.card').querySelector('tbody') : null;
      if (!tabs || !tbody) { return; }

      var countBadge = document.getElementById('attendanceRecordCount');
      var allRows = Array.prototype.slice.call(tbody.querySelectorAll('tr[data-att-grade]'));

      function filterByGrade(grade) {
        var visible = 0;
        allRows.forEach(function (row) {
          var match = grade === 'all' || row.getAttribute('data-att-grade') === grade;
          row.style.display = match ? '' : 'none';
          if (match) { visible++; }
        });
        if (countBadge) { countBadge.textContent = visible + ' records'; }
      }

      tabs.addEventListener('click', function (e) {
        var btn = e.target.closest('.attendance-tab-btn');
        if (!btn) { return; }

        tabs.querySelectorAll('.attendance-tab-btn').forEach(function (b) {
          b.classList.remove('btn-primary');
          b.classList.add('btn-outline-secondary');
        });
        btn.classList.remove('btn-outline-secondary');
        btn.classList.add('btn-primary');

        filterByGrade(btn.getAttribute('data-grade-tab'));
      });
    })();
    </script>
  </div>
</div>
