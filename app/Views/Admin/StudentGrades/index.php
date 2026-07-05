<?php
$search = (string) ($search ?? '');
$submissionRows = $submissionRows ?? [];
$statusCounts = $statusCounts ?? ['Draft' => 0, 'Submitted' => 0, 'Approved' => 0, 'Rejected' => 0, 'No Submission' => 0];

$statusMeta = [
    'Draft' => ['badge' => 'bg-warning text-dark', 'icon' => 'fas fa-pen-fancy', 'label' => 'Draft'],
    'Submitted' => ['badge' => 'bg-info text-white', 'icon' => 'fas fa-paper-plane', 'label' => 'Submitted'],
    'Approved' => ['badge' => 'bg-success text-white', 'icon' => 'fas fa-check-circle', 'label' => 'Approved'],
    'Rejected' => ['badge' => 'bg-danger text-white', 'icon' => 'fas fa-times-circle', 'label' => 'Rejected'],
    'No Submission' => ['badge' => 'bg-secondary text-white', 'icon' => 'fas fa-ban', 'label' => 'No Submission'],
];
?>

<div class="container">
  <div class="page-inner">
    <div class="grade-admin-hero mb-4">
      <div>
        <div class="text-uppercase fw-semibold small text-white-50 mb-2">Admin Grade Review</div>
        <h3 class="fw-bold mb-2 text-white">View Student Grades</h3>
        <p class="mb-0 text-white-75">Monitor teacher submissions, review student grades, and approve or reject records from one control screen.</p>
      </div>
      <div class="grade-admin-hero-chip">
        <i class="fas fa-shield-alt me-2"></i> Admin has view and approval access only
      </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success shadow-sm"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger shadow-sm"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <style>
      .grade-admin-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1d4ed8 55%, #0f766e 100%);
        color: #fff;
        border-radius: 24px;
        padding: 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        box-shadow: 0 20px 48px rgba(15, 23, 42, 0.22);
      }

      .grade-admin-hero-chip {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 999px;
        padding: 0.8rem 1rem;
        font-weight: 600;
        white-space: nowrap;
      }

      .grade-admin-card {
        border: 0;
        border-radius: 22px;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
      }

      .grade-stat {
        border-radius: 18px;
        padding: 18px;
        background: linear-gradient(180deg, #fff, #f8fbff);
        border: 1px solid #e8eef6;
        height: 100%;
        min-height: 120px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
      }

      .grade-stat .value {
        font-size: 1.7rem;
        font-weight: 800;
        line-height: 1;
      }

      .grade-table thead th {
        background: #0f172a;
        color: #fff;
        border-bottom: 0;
      }

      .submission-action-pill {
        border-radius: 999px;
        padding: 0.45rem 0.85rem;
        font-weight: 700;
      }

      .status-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 1rem;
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

    <div class="status-grid mb-4">
      <?php foreach ($statusCounts as $label => $count): ?>
        <?php $meta = $statusMeta[$label] ?? $statusMeta['Draft']; ?>
        <div>
          <div class="grade-stat">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <span class="badge <?= esc($meta['badge']) ?> submission-action-pill"><i class="<?= esc($meta['icon']) ?> me-1"></i><?= esc($meta['label']) ?></span>
              <span class="text-muted small">Records</span>
            </div>
            <div class="value"><?= esc((string) $count) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="card grade-admin-card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
          <div>
            <h5 class="mb-1">Teacher Record Table</h5>
            <div class="text-muted">Open a submission to view the class roster and take an approval action.</div>
          </div>
          <span class="badge bg-light text-dark border"><?= esc((string) count($submissionRows)) ?> submissions</span>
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
                  $statusBadge = (string) ($row['status_badge'] ?? 'bg-warning text-dark');
                  $actionLabel = in_array($statusLabel, ['Submitted', 'Rejected'], true) ? 'Review' : 'View';
                  $actionClass = $actionLabel === 'Review' ? 'btn btn-sm btn-danger' : 'btn btn-sm btn-outline-primary';
                ?>
                <tr>
                  <td><?= $subIdx + 1 ?></td>
                  <td><?= esc((string) ($row['teacher_name'] ?? 'N/A')) ?></td>
                  <td><?= esc((string) ($row['subject_name'] ?? 'N/A')) ?></td>
                  <td><?= esc((string) ($row['grade_name'] ?? 'N/A')) ?></td>
                  <td><?= esc((string) ($row['section_name'] ?? 'N/A')) ?></td>
                  <td><span class="badge <?= esc($statusBadge) ?>"><?= esc($statusLabel) ?></span></td>
                  <td class="text-end">
                    <?php if ($canReview): ?>
                      <a href="<?= base_url('admin/view-student-grades/review/' . $submissionId) ?>" class="<?= esc($actionClass) ?>"><?= esc($actionLabel) ?></a>
                    <?php else: ?>
                      <span class="badge bg-light text-dark border">No submission yet</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($submissionRows)): ?>
                <tr>
                  <td colspan="7" class="text-center text-muted py-5">No grade submissions found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>