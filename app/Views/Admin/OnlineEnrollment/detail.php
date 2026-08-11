<?php
$app = $application ?? [];
$status = (string) ($app['enrollment_status'] ?? 'Pending');
$statusColor = match ($status) {
    'Approved' => 'success',
    'Pending' => 'warning',
    'For Revision' => 'info',
    'Rejected' => 'danger',
    default => 'secondary',
};
$fullName = trim(($app['first_name'] ?? '') . ' ' . ($app['mid_name'] ?? '') . ' ' . ($app['last_name'] ?? ''));
?>
<style>
  .oe-detail-hero {
    background: linear-gradient(135deg, #0f172a 0%, #334155 55%, #0891b2 100%);
    color: #fff;
    border-radius: 20px;
    padding: 26px 28px;
    box-shadow: 0 20px 48px rgba(15, 23, 42, 0.22);
  }
  .oe-detail-card {
    border: 0;
    border-radius: 18px;
    box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
  }
  .oe-label {
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
    display: block;
    margin-bottom: 0.1rem;
  }
  .oe-value {
    font-weight: 600;
    color: #0f172a;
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
    <div class="oe-detail-hero mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
      <div>
        <div class="text-uppercase fw-semibold small text-white-50 mb-1">Online Enrollment</div>
        <h4 class="fw-bold mb-1 text-white"><?= esc($fullName) ?></h4>
        <div class="text-white-75">Application No. ENR-<?= date('Y') ?>-<?= str_pad((string) ($app['enrollment_id'] ?? 0), 6, '0', STR_PAD_LEFT) ?></div>
      </div>
      <div class="text-end">
        <span class="badge bg-<?= $statusColor ?> fs-6"><?= esc($status) ?></span>
      </div>
    </div>

    <div class="row g-4">
      <!-- Student Information -->
      <div class="col-lg-6">
        <div class="card oe-detail-card h-100">
          <div class="card-body">
            <h6 class="fw-bold mb-3"><i class="fas fa-user-graduate text-primary me-2"></i>Student Information</h6>
            <div class="row g-3">
              <div class="col-6"><span class="oe-label">Student Name</span><div class="oe-value"><?= esc($fullName) ?></div></div>
              <div class="col-6"><span class="oe-label">Student No.</span><div class="oe-value"><?= esc((string) ($app['student_no'] ?? 'N/A')) ?></div></div>
              <div class="col-6"><span class="oe-label">LRN</span><div class="oe-value"><?= esc((string) ($app['lrn'] ?? 'N/A')) ?></div></div>
              <div class="col-6"><span class="oe-label">Gender</span><div class="oe-value"><?= esc((string) ($app['gender'] ?? 'N/A')) ?></div></div>
              <div class="col-6"><span class="oe-label">Birth Date</span><div class="oe-value"><?= esc((string) ($app['birth_date'] ?? 'N/A')) ?></div></div>
              <div class="col-6"><span class="oe-label">Academic Status</span><div class="oe-value"><?= esc((string) ($app['academic_status'] ?? 'Not Set')) ?></div></div>
              <div class="col-6"><span class="oe-label">Grade Level</span><div class="oe-value"><?= esc((string) ($app['grade_name'] ?? 'N/A')) ?></div></div>
              <div class="col-6"><span class="oe-label">School Year</span><div class="oe-value"><?= esc((string) ($app['school_year'] ?? '')) ?></div></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Parent/Guardian Information -->
      <div class="col-lg-6">
        <div class="card oe-detail-card h-100">
          <div class="card-body">
            <h6 class="fw-bold mb-3"><i class="fas fa-users text-primary me-2"></i>Parent / Guardian Information</h6>
            <div class="row g-3">
              <div class="col-12"><span class="oe-label">Father</span><div class="oe-value"><?= esc((string) ($app['father_name'] ?? 'N/A')) ?></div></div>
              <div class="col-12"><span class="oe-label">Mother</span><div class="oe-value"><?= esc((string) ($app['mother_name'] ?? 'N/A')) ?></div></div>
              <div class="col-12"><span class="oe-label">Contact Number</span><div class="oe-value"><?= esc((string) ($app['guardian_contact'] ?? 'N/A')) ?></div></div>
              <div class="col-12"><span class="oe-label">Address</span><div class="oe-value"><?= esc((string) ($app['address'] ?? 'N/A')) ?></div></div>
              <div class="col-12"><span class="oe-label">4Ps Member</span><div class="oe-value"><?= esc((string) ($app['four_ps_member'] ?? 'N/A')) ?></div></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Status Actions -->
    <div class="card oe-detail-card mt-4">
      <div class="card-body">
        <h6 class="fw-bold mb-3"><i class="fas fa-cogs text-primary me-2"></i>Enrollment Actions</h6>
        <div class="d-flex flex-wrap gap-2">
          <?php if ($status !== 'Approved'): ?>
            <form method="post" action="<?= base_url('admin/online-enrollment/status/' . (int) ($app['enrollment_id'] ?? 0)) ?>" class="d-inline">
              <?= csrf_field() ?>
              <input type="hidden" name="status" value="Approved">
              <button type="submit" class="btn btn-success" onclick="return confirm('Approve this enrollment application?');">
                <i class="fas fa-check me-1"></i>Approve
              </button>
            </form>
          <?php endif; ?>
          <?php if ($status !== 'For Revision'): ?>
            <form method="post" action="<?= base_url('admin/online-enrollment/status/' . (int) ($app['enrollment_id'] ?? 0)) ?>" class="d-inline">
              <?= csrf_field() ?>
              <input type="hidden" name="status" value="For Revision">
              <button type="submit" class="btn btn-info" onclick="return confirm('Mark this application for revision?');">
                <i class="fas fa-edit me-1"></i>For Revision
              </button>
            </form>
          <?php endif; ?>
          <?php if ($status !== 'Rejected'): ?>
            <form method="post" action="<?= base_url('admin/online-enrollment/status/' . (int) ($app['enrollment_id'] ?? 0)) ?>" class="d-inline">
              <?= csrf_field() ?>
              <input type="hidden" name="status" value="Rejected">
              <button type="submit" class="btn btn-danger" onclick="return confirm('Reject this enrollment application?');">
                <i class="fas fa-times me-1"></i>Reject
              </button>
            </form>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="mt-4">
      <a href="<?= base_url('admin/online-enrollment') ?>" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i>Back to Applications
      </a>
    </div>
  </div>
</div>
