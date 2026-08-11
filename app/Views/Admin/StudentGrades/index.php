<?php
$search = (string) ($search ?? '');
$submissionRows = $submissionRows ?? [];

$statusMeta = [
    'Draft' => ['chip' => 'gr-chip-neutral', 'icon' => 'fas fa-pen-fancy', 'label' => 'Draft'],
    'Submitted' => ['chip' => 'gr-chip-warn', 'icon' => 'fas fa-paper-plane', 'label' => 'Submitted'],
    'Approved' => ['chip' => 'gr-chip-good', 'icon' => 'fas fa-check-circle', 'label' => 'Approved'],
    'Rejected' => ['chip' => 'gr-chip-bad', 'icon' => 'fas fa-times-circle', 'label' => 'Rejected'],
    'No Submission' => ['chip' => 'gr-chip-muted', 'icon' => 'fas fa-ban', 'label' => 'No Submission'],
];
?>

<div class="container">
  <div class="page-inner">
    <div class="grade-admin-hero mb-4">
      <div class="grade-hero-intro">
        <div class="text-uppercase fw-semibold small text-white-50 mb-2">Admin &middot; Grade Review</div>
        <h3 class="fw-bold mb-2 text-white">View Student Grades</h3>
        <p class="mb-0 text-white-75">Monitor teacher submissions and review student grades from one screen.</p>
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

      .grade-admin-card {
        border: 0;
        border-radius: 22px;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
      }

      .grade-table thead th {
        background: #0f172a;
        color: #fff;
        border-bottom: 0;
      }

      .gr-chip {
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.35rem 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        white-space: nowrap;
      }

      .gr-chip-neutral { background: #fef3c7; color: #92400e; }
      .gr-chip-warn { background: #dbeafe; color: #1d4ed8; }
      .gr-chip-good { background: #dcfce7; color: #15803d; }
      .gr-chip-bad { background: #fee2e2; color: #b91c1c; }
      .gr-chip-muted { background: #f5f5f4; color: #57534e; }

      .grade-tabs .grade-tab-btn {
        border-radius: 10px;
        font-size: 0.82rem;
        font-weight: 600;
        padding: 0.45rem 0.9rem;
        white-space: nowrap;
        transition: all 0.2s ease;
      }

      .grade-tabs .grade-tab-btn.active,
      .grade-tabs .grade-tab-btn.btn-primary {
        background: #0891b2;
        color: #fff;
        border-color: #0891b2;
        box-shadow: 0 4px 12px rgba(8, 145, 178, 0.25);
      }

      .grade-tabs .grade-tab-btn:not(.btn-primary) {
        background: #fff;
        color: #0f172a;
        border-color: #e2e8f0;
      }

      .grade-tabs .grade-tab-btn:not(.btn-primary):hover {
        background: #f0fdfa;
        border-color: #0891b2;
        color: #0891b2;
      }

      .grade-tabs .grade-tab-btn .badge {
        font-size: 0.68rem;
        font-weight: 700;
      }

      @media (max-width: 767.98px) {
        .grade-admin-hero { padding: 22px; }
      }
    </style>

    <div class="card grade-admin-card mb-4">
      <div class="card-body">
        <form method="get" action="<?= base_url('admin/view-student-grades') ?>" class="row g-3 align-items-end">
          <div class="col-lg-6">
            <label class="form-label fw-semibold">Search</label>
            <div class="input-group input-group-lg">
              <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
              <input type="text" name="q" value="<?= esc($search) ?>" class="form-control" placeholder="Teacher / Subject / Grade Level / Section">
            </div>
          </div>
          <div class="col-lg-3">
            <button type="submit" class="btn btn-primary btn-lg w-100"><i class="fas fa-filter me-2"></i>Search</button>
          </div>
          <div class="col-lg-3">
            <a href="<?= base_url('admin/view-student-grades') ?>" class="btn btn-outline-secondary btn-lg w-100">Reset</a>
          </div>
        </form>
      </div>
    </div>

    <div class="card grade-admin-card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
          <div>
            <h5 class="mb-1">Teacher Record Table</h5>
            <div class="text-muted">Open a submission to view the class roster and take an approval action.</div>
          </div>
          <span class="badge bg-light text-dark border" id="gradeRecordCount"><?= esc((string) count($submissionRows)) ?> submissions</span>
        </div>

        <?php
          $gradeCounts = ['all' => count($submissionRows)];
          foreach ($submissionRows as $r) {
              $g = (string) ($r['grade_name'] ?? '');
              if ($g !== '') {
                  $gradeCounts[$g] = ($gradeCounts[$g] ?? 0) + 1;
              }
          }
          $allGrades = ['Kinder', 'Grade 1', 'Grade 2', 'Grade 3', 'Grade 4', 'Grade 5', 'Grade 6', 'Grade 7', 'Grade 8', 'Grade 9', 'Grade 10', 'Grade 11', 'Grade 12'];
        ?>
        <div class="grade-tabs d-flex gap-2 mb-3 flex-wrap" id="gradeTabs">
          <button type="button" class="btn btn-primary grade-tab-btn" data-grade-tab="all">
            All <span class="badge bg-white text-dark ms-1"><?= (int) ($gradeCounts['all'] ?? 0) ?></span>
          </button>
          <?php foreach ($allGrades as $gradeName): ?>
            <?php $count = $gradeCounts[$gradeName] ?? 0; ?>
            <button type="button" class="btn btn-outline-secondary grade-tab-btn" data-grade-tab="<?= esc($gradeName, 'attr') ?>">
              <?= esc($gradeName) ?> <span class="badge bg-white text-dark ms-1"><?= (int) $count ?></span>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="table-responsive">
          <table class="table table-hover align-middle grade-table mb-0">
            <thead>
              <tr>
                <th style="width:40px">#</th>
                <th>Teacher Name</th>
                <th>Subject</th>
                <th>Grade Level</th>
                <th>Section</th>
                <th>Status</th>
                <th class="text-end">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($submissionRows as $subIdx => $row): ?>
                <?php
                  $submissionId = (int) ($row['submission_id'] ?? 0);
                  $canReview = (bool) ($row['can_review'] ?? false);
                  $statusLabel = (string) ($row['status_label'] ?? 'Draft');
                  $statusMetaRow = $statusMeta[$statusLabel] ?? $statusMeta['Draft'];
                  $actionLabel = in_array($statusLabel, ['Submitted', 'Rejected'], true) ? 'Review' : 'View';
                  $actionClass = $actionLabel === 'Review' ? 'btn btn-sm btn-danger' : 'btn btn-sm btn-outline-primary';
                ?>
                <tr data-grade-level="<?= esc((string) ($row['grade_name'] ?? ''), 'attr') ?>">
                  <td><?= $subIdx + 1 ?></td>
                  <td class="fw-semibold"><?= esc((string) ($row['teacher_name'] ?? 'None')) ?></td>
                  <td><?= esc((string) ($row['subject_name'] ?? 'None')) ?></td>
                  <td><?= esc((string) ($row['grade_name'] ?? 'None')) ?></td>
                  <td><?= esc((string) ($row['section_name'] ?? 'None')) ?></td>
                  <td><span class="gr-chip <?= esc($statusMetaRow['chip']) ?>"><i class="<?= esc($statusMetaRow['icon']) ?>"></i> <?= esc($statusLabel) ?></span></td>
                  <td class="text-end">
                    <?php if ($canReview): ?>
                      <a href="<?= base_url('admin/view-student-grades/review/' . $submissionId) ?>" class="<?= esc($actionClass) ?>"><?= esc($actionLabel) ?></a>
                    <?php else: ?>
                      <span class="gr-chip gr-chip-muted">No submission yet</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($submissionRows)): ?>
                <tr data-grade-status-empty>
                  <td colspan="7" class="text-center text-muted py-5">No grade submissions found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <script>
    (function () {
      var tabs = document.getElementById('gradeTabs');
      var tbody = tabs ? tabs.closest('.card').querySelector('tbody') : null;
      if (!tabs || !tbody) { return; }

      var countBadge = document.getElementById('gradeRecordCount');
      var allRows = Array.prototype.slice.call(tbody.querySelectorAll('tr[data-grade-level]'));

      function filterByGrade(grade) {
        var visible = 0;
        allRows.forEach(function (row) {
          var match = grade === 'all' || row.getAttribute('data-grade-level') === grade;
          row.style.display = match ? '' : 'none';
          if (match) { visible++; }
        });
        if (countBadge) { countBadge.textContent = visible + ' submissions'; }
      }

      tabs.addEventListener('click', function (e) {
        var btn = e.target.closest('.grade-tab-btn');
        if (!btn) { return; }

        tabs.querySelectorAll('.grade-tab-btn').forEach(function (b) {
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