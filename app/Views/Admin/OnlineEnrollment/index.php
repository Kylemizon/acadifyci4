<?php
$applications = $applications ?? [];
$counts = $counts ?? [];
$gradeLevelOptions = $gradeLevelOptions ?? [];
$filters = $filters ?? ['search' => '', 'status' => '', 'grade_level_id' => 0, 'date' => ''];

$statusColors = [
    'Pending' => 'warning',
    'Approved' => 'success',
    'For Revision' => 'info',
    'Rejected' => 'danger',
    'Completed' => 'primary',
];

$activeTab = $filters['status'] ?: 'all';
?>
<style>
  .oe-hero {
    background: linear-gradient(135deg, #0f172a 0%, #334155 55%, #0891b2 100%);
    color: #fff;
    border-radius: 20px;
    padding: 26px 28px;
    box-shadow: 0 20px 48px rgba(15, 23, 42, 0.22);
  }
  .oe-card {
    border: 0;
    border-radius: 18px;
    box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
  }
  .oe-count-card {
    border: 0;
    border-radius: 14px;
    text-align: center;
    padding: 1.2rem 0.8rem;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    display: block;
  }
  .oe-count-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12);
  }
  .oe-count-card.active {
    border: 2px solid #0891b2;
    background: #f0fdfa;
  }
  .oe-count-value {
    font-size: 1.8rem;
    font-weight: 800;
    line-height: 1;
  }
  .oe-count-label {
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-top: 0.3rem;
  }
  .oe-table thead th {
    background: #0f172a;
    color: #fff;
    border-bottom: 0;
    font-size: 0.82rem;
  }
  .oe-status-badge {
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 0.3rem 0.7rem;
  }
</style>

<div class="container" style="padding-bottom:2rem;">
  <div class="page-inner">

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success shadow-sm d-flex align-items-center gap-2"><i class="fas fa-check-circle"></i><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger shadow-sm d-flex align-items-center gap-2"><i class="fas fa-exclamation-triangle"></i><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <!-- Hero -->
    <div class="oe-hero mb-4">
      <div class="text-uppercase fw-semibold small text-white-50 mb-1">Online Enrollment</div>
      <h4 class="fw-bold mb-1 text-white">Re-enrollment Applications</h4>
      <p class="mb-0 text-white-75">Review and manage returning student enrollment applications.</p>
    </div>

    <!-- Status Count Cards -->
    <div class="row g-3 mb-4">
      <div class="col">
        <a href="<?= base_url('admin/online-enrollment') ?>" class="oe-count-card <?= $activeTab === 'all' ? 'active' : '' ?>" style="background:<?= $activeTab === 'all' ? '#f0fdfa' : '#fff' ?>;">
          <div class="oe-count-value" style="color:#0f172a;"><?= array_sum($counts) ?></div>
          <div class="oe-count-label" style="color:#64748b;">All</div>
        </a>
      </div>
      <?php foreach (['Pending', 'Approved', 'For Revision', 'Rejected'] as $tab): ?>
        <div class="col">
          <a href="<?= base_url('admin/online-enrollment?status=' . $tab) ?>" class="oe-count-card <?= $activeTab === $tab ? 'active' : '' ?>" style="background:<?= $activeTab === $tab ? '#f0fdfa' : '#fff' ?>;">
            <div class="oe-count-value text-<?= $statusColors[$tab] ?>"><?= (int) ($counts[$tab] ?? 0) ?></div>
            <div class="oe-count-label" style="color:#64748b;"><?= esc($tab) ?></div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Filters -->
    <div class="card oe-card mb-4">
      <div class="card-body">
        <form method="get" action="<?= base_url('admin/online-enrollment') ?>" class="row g-3 align-items-end">
          <div class="col-12 col-lg-4">
            <label class="form-label fw-semibold">Search Student</label>
            <input type="text" name="q" value="<?= esc($filters['search']) ?>" class="form-control" placeholder="Name, Student No., or Grade Level">
          </div>
          <div class="col-6 col-lg-2">
            <label class="form-label fw-semibold">Status</label>
            <select name="status" class="form-select">
              <option value="">All Status</option>
              <?php foreach (['Pending', 'Approved', 'For Revision', 'Rejected'] as $opt): ?>
                <option value="<?= esc($opt) ?>" <?= $filters['status'] === $opt ? 'selected' : '' ?>><?= esc($opt) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-6 col-lg-2">
            <label class="form-label fw-semibold">Grade Level</label>
            <select name="grade_level_id" class="form-select">
              <option value="0">All Grades</option>
              <?php foreach ($gradeLevelOptions as $opt): ?>
                <option value="<?= (int) ($opt['grade_level_id'] ?? 0) ?>" <?= (int) $filters['grade_level_id'] === (int) ($opt['grade_level_id'] ?? 0) ? 'selected' : '' ?>><?= esc((string) ($opt['grade_name'] ?? '')) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-6 col-lg-2">
            <label class="form-label fw-semibold">Date</label>
            <input type="date" name="date" value="<?= esc($filters['date']) ?>" class="form-control">
          </div>
          <div class="col-12 col-lg-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill">Filter</button>
            <a href="<?= base_url('admin/online-enrollment') ?>" class="btn btn-outline-secondary flex-fill">Reset</a>
          </div>
        </form>
      </div>
    </div>

    <!-- Applications Table -->
    <div class="card oe-card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
          <h5 class="mb-0">Applications</h5>
          <span class="badge bg-light text-dark border"><?= count($applications) ?> record<?= count($applications) === 1 ? '' : 's' ?></span>
        </div>

        <div class="table-responsive">
          <table class="table table-hover align-middle oe-table mb-0">
            <thead>
              <tr>
                <th style="width:40px">#</th>
                <th>Student Name</th>
                <th>Student No.</th>
                <th>Grade Level</th>
                <th>School Year</th>
                <th>Date Applied</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($applications)): ?>
                <tr>
                  <td colspan="8" class="text-center text-muted py-5">No applications found.</td>
                </tr>
              <?php endif; ?>
              <?php foreach ($applications as $idx => $app): ?>
                <?php
                  $fullName = trim(($app['first_name'] ?? '') . ' ' . ($app['mid_name'] ?? '') . ' ' . ($app['last_name'] ?? ''));
                  $status = (string) ($app['enrollment_status'] ?? 'Pending');
                  $badgeClass = $statusColors[$status] ?? 'secondary';
                ?>
                <tr>
                  <td><?= $idx + 1 ?></td>
                  <td class="fw-semibold"><?= esc($fullName ?: 'None') ?></td>
                  <td><?= esc((string) ($app['student_no'] ?? 'None')) ?></td>
                  <td><?= esc((string) ($app['grade_name'] ?? 'None')) ?></td>
                  <td><?= esc((string) ($app['school_year'] ?? '')) ?></td>
                  <td><?= esc((string) ($app['enrollment_date'] ?? '')) ?></td>
                  <td><span class="oe-status-badge bg-<?= $badgeClass ?>"><?= esc($status) ?></span></td>
                  <td class="text-end">
                    <a href="<?= base_url('admin/online-enrollment/detail/' . (int) ($app['enrollment_id'] ?? 0)) ?>" class="btn btn-sm btn-outline-primary">
                      <i class="fas fa-eye me-1"></i>View
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
