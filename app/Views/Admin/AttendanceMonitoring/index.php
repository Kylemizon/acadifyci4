<?php
$search = (string) ($search ?? '');
$date = (string) ($date ?? '');
$gradeLevelId = (int) ($gradeLevelId ?? 0);
$rows = $rows ?? [];
$statusCounts = $statusCounts ?? ['Ongoing' => 0, 'Submitted' => 0, 'Approved' => 0, 'Rejected' => 0];
$gradeLevelOptions = $gradeLevelOptions ?? [];

$statusMeta = [
    'Ongoing' => ['badge' => 'bg-warning text-dark', 'icon' => 'fas fa-hourglass-half'],
    'Submitted' => ['badge' => 'bg-primary text-white', 'icon' => 'fas fa-paper-plane'],
    'Approved' => ['badge' => 'bg-success text-white', 'icon' => 'fas fa-check-circle'],
    'Rejected' => ['badge' => 'bg-danger text-white', 'icon' => 'fas fa-times-circle'],
];
?>

<div class="container">
  <div class="page-inner">
    <div class="grade-admin-hero mb-4">
      <div>
        <div class="text-uppercase fw-semibold small text-white-50 mb-2">Attendance Monitoring</div>
        <h3 class="fw-bold mb-2 text-white">Teacher Attendance Overview</h3>
        <p class="mb-0 text-white-75">Review teacher attendance submissions by class and date, then approve or reject records.</p>
      </div>
      <div class="grade-admin-hero-chip">
        <i class="fas fa-user-shield me-2"></i> Admin read-only with approval workflow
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
        background: linear-gradient(135deg, #0f172a 0%, #0f766e 60%, #1d4ed8 100%);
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

      .panel-card {
        border: 0;
        border-radius: 22px;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
      }

      .status-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
      }

      .status-item {
        border-radius: 18px;
        padding: 18px;
        background: linear-gradient(180deg, #fff, #f8fbff);
        border: 1px solid #e8eef6;
      }

      .status-item .value {
        font-size: 1.7rem;
        font-weight: 800;
      }

      .attendance-table thead th {
        background: #0f172a;
        color: #fff;
        border-bottom: 0;
      }
    </style>

    <div class="card panel-card mb-4">
      <div class="card-body">
        <form method="get" action="<?= base_url('admin/attendance-monitoring') ?>" class="row g-3 align-items-end">
          <div class="col-lg-4">
            <label class="form-label fw-semibold">Search (Teacher / Subject)</label>
            <input type="text" name="q" value="<?= esc($search) ?>" class="form-control form-control-lg" placeholder="Teacher / Subject">
          </div>
          <div class="col-lg-3">
            <label class="form-label fw-semibold">Date</label>
            <input type="date" name="date" value="<?= esc($date) ?>" class="form-control form-control-lg">
          </div>
          <div class="col-lg-3">
            <label class="form-label fw-semibold">Grade Level</label>
            <select name="grade_level_id" class="form-select form-select-lg">
              <option value="0">All Grade Levels</option>
              <?php foreach ($gradeLevelOptions as $option): ?>
                <?php $id = (int) ($option['grade_level_id'] ?? 0); ?>
                <option value="<?= $id ?>"<?= $id === $gradeLevelId ? ' selected' : '' ?>><?= esc((string) ($option['grade_name'] ?? '')) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-lg-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-lg w-100">Filter</button>
            <a href="<?= base_url('admin/attendance-monitoring') ?>" class="btn btn-outline-secondary btn-lg w-100">Reset</a>
          </div>
        </form>
      </div>
    </div>

    <div class="status-grid mb-4">
      <?php foreach ($statusCounts as $label => $count): ?>
        <?php $meta = $statusMeta[$label] ?? $statusMeta['Ongoing']; ?>
        <div class="status-item">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="badge <?= esc($meta['badge']) ?> px-3 py-2"><i class="<?= esc($meta['icon']) ?> me-1"></i><?= esc($label) ?></span>
            <span class="text-muted small">Records</span>
          </div>
          <div class="value"><?= esc((string) $count) ?></div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="card panel-card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
          <div>
            <h5 class="mb-1">Attendance Monitoring</h5>
            <div class="text-muted">Teacher attendance submissions by class/date with admin review controls.</div>
          </div>
          <span class="badge bg-light text-dark border"><?= esc((string) count($rows)) ?> records</span>
        </div>

        <div class="table-responsive">
          <table class="table table-hover align-middle attendance-table mb-0">
            <thead>
              <tr>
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
              <?php foreach ($rows as $row): ?>
                <?php
                  $submissionId = (int) ($row['submission_id'] ?? 0);
                  $statusLabel = (string) ($row['status_label'] ?? 'Ongoing');
                  $statusBadge = (string) ($row['status_badge'] ?? 'bg-warning text-dark');
                  $actionLabel = (string) ($row['action_label'] ?? 'View');
                  $actionClass = $actionLabel === 'Review' ? 'btn btn-sm btn-primary' : 'btn btn-sm btn-outline-secondary';
                ?>
                <tr>
                  <td><?= esc((string) ($row['teacher_name'] ?? 'N/A')) ?></td>
                  <td><?= esc((string) ($row['subject_name'] ?? 'N/A')) ?></td>
                  <td><?= esc((string) ($row['grade_name'] ?? 'N/A')) ?></td>
                  <td><?= esc((string) ($row['section_name'] ?? 'N/A')) ?></td>
                  <td><?= esc((string) ($row['attendance_date'] ?? 'N/A')) ?></td>
                  <td><span class="badge <?= esc($statusBadge) ?>"><?= esc($statusLabel) ?></span></td>
                  <td class="text-end">
                    <a href="<?= base_url('admin/attendance-monitoring/review/' . $submissionId) ?>" class="<?= esc($actionClass) ?>"><?= esc($actionLabel) ?></a>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($rows)): ?>
                <tr>
                  <td colspan="7" class="text-center text-muted py-5">No attendance records found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
