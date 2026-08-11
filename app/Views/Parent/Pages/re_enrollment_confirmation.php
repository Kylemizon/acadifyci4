<?php
$enrollment = $datasets['enrollment'] ?? [];
$child = $datasets['child'] ?? [];
$childId = (int) ($child['student_id'] ?? 0);
$enrollmentId = (int) ($enrollment['enrollment_id'] ?? 0);
$status = (string) ($enrollment['enrollment_status'] ?? 'Pending');
$schoolYear = (string) ($enrollment['school_year'] ?? '');
$gradeName = (string) ($enrollment['grade_name'] ?? '');
$sectionName = (string) ($enrollment['section_name'] ?? '');
$enrollmentDate = (string) ($enrollment['enrollment_date'] ?? '');

$statusColor = match ($status) {
    'Approved' => 'success',
    'Pending' => 'warning',
    'Rejected' => 'danger',
    default => 'secondary',
};
?>
<style>
  .conf-hero {
    background: linear-gradient(135deg, #065f46 0%, #059669 55%, #34d399 100%);
    color: #fff;
    border-radius: 24px;
    padding: 2.5rem;
    text-align: center;
    box-shadow: 0 24px 56px rgba(5, 150, 105, 0.25);
  }
  .conf-card {
    border: 0;
    border-radius: 18px;
    box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
  }
  .conf-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: rgba(255,255,255,0.18);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 2.2rem;
    margin-bottom: 1rem;
  }
  .conf-label {
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
    display: block;
    margin-bottom: 0.1rem;
  }
  .conf-value {
    font-weight: 600;
    color: #0f172a;
    font-size: 1.05rem;
  }
  .re-progress {
    display: flex;
    align-items: center;
    gap: 0;
    flex-wrap: wrap;
  }
  .re-progress-step {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.78rem;
    font-weight: 600;
    white-space: nowrap;
  }
  .re-progress-step .step-dot {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.7rem;
    flex-shrink: 0;
  }
  .re-progress-step.done .step-dot { background: #22c55e; color: #fff; }
  .re-progress-step.active .step-dot { background: #0891b2; color: #fff; }
  .re-progress-step.pending .step-dot { background: #e2e8f0; color: #94a3b8; }
  .re-progress-step.done { color: #16a34a; }
  .re-progress-step.active { color: #0891b2; }
  .re-progress-step.pending { color: #94a3b8; }
  .re-progress-line { width: 24px; height: 2px; flex-shrink: 0; }
  .re-progress-line.done { background: #22c55e; }
  .re-progress-line.pending { background: #e2e8f0; }
</style>

<div class="container" style="padding-bottom:2rem;">
  <div class="page-inner">

    <!-- Progress Tracker -->
    <div class="card conf-card mb-4">
      <div class="card-body py-3">
        <div class="re-progress justify-content-between">
          <div class="re-progress-step done">
            <span class="step-dot"><i class="fas fa-check"></i></span>
            <span class="d-none d-md-inline">Eligibility Verified</span>
          </div>
          <div class="re-progress-line done"></div>
          <div class="re-progress-step done">
            <span class="step-dot"><i class="fas fa-check"></i></span>
            <span class="d-none d-md-inline">Information Review</span>
          </div>
          <div class="re-progress-line done"></div>
          <div class="re-progress-step active">
            <span class="step-dot"><i class="fas fa-clock"></i></span>
            <span class="d-none d-md-inline">Submitted</span>
          </div>
          <div class="re-progress-line pending"></div>
          <div class="re-progress-step pending">
            <span class="step-dot">4</span>
            <span class="d-none d-md-inline">Book Reservation</span>
          </div>
          <div class="re-progress-line pending"></div>
          <div class="re-progress-step pending">
            <span class="step-dot">5</span>
            <span class="d-none d-md-inline">Payment</span>
          </div>
          <div class="re-progress-line pending"></div>
          <div class="re-progress-step pending">
            <span class="step-dot">6</span>
            <span class="d-none d-md-inline">Enrolled</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Success Hero -->
    <?php if ($status === 'Approved'): ?>
      <div class="conf-hero mb-4" style="background: linear-gradient(135deg, #065f46 0%, #059669 55%, #34d399 100%);">
        <div class="conf-icon"><i class="fas fa-check-circle"></i></div>
        <h3 class="fw-bold mb-2">Enrollment Approved!</h3>
        <p class="mb-0" style="opacity:0.9;">Your child's enrollment has been approved. You can now proceed to the next step.</p>
      </div>
    <?php else: ?>
      <div class="conf-hero mb-4">
        <div class="conf-icon"><i class="fas fa-clock"></i></div>
        <h3 class="fw-bold mb-2">Enrollment Submitted Successfully</h3>
        <p class="mb-0" style="opacity:0.9;">Your application has been received and is awaiting review by the school administration.</p>
      </div>
    <?php endif; ?>

    <!-- Enrollment Details -->
    <div class="card conf-card mb-4">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Application Details</h6>
        <div class="row g-3">
          <div class="col-md-6">
            <span class="conf-label">Enrollment Application No.</span>
            <div class="conf-value">ENR-<?= date('Y') ?>-<?= str_pad((string) $enrollmentId, 6, '0', STR_PAD_LEFT) ?></div>
          </div>
          <div class="col-md-6">
            <span class="conf-label">Current Status</span>
            <div><span class="badge bg-<?= $statusColor ?> fs-6"><?= esc($status) ?></span></div>
          </div>
          <div class="col-md-6">
            <span class="conf-label">Student Name</span>
            <div class="conf-value"><?= esc(trim(($child['first_name'] ?? '') . ' ' . ($child['mid_name'] ?? '') . ' ' . ($child['last_name'] ?? ''))) ?></div>
          </div>
          <div class="col-md-6">
            <span class="conf-label">School Year</span>
            <div class="conf-value"><?= esc($schoolYear) ?></div>
          </div>
          <div class="col-md-6">
            <span class="conf-label">Grade Level</span>
            <div class="conf-value"><?= esc($gradeName ?: 'To be assigned') ?></div>
          </div>
          <div class="col-md-6">
            <span class="conf-label">Section</span>
            <div class="conf-value"><?= esc($sectionName ?: 'To be assigned') ?></div>
          </div>
          <div class="col-md-6">
            <span class="conf-label">Date Submitted</span>
            <div class="conf-value"><?= esc($enrollmentDate ?: date('F j, Y')) ?></div>
          </div>
        </div>
      </div>
    </div>

    <!-- What Happens Next -->
    <div class="card conf-card mb-4">
      <div class="card-body">
        <h6 class="fw-bold mb-3">What Happens Next?</h6>
        <div class="d-flex flex-column gap-3">
          <div class="d-flex align-items-start gap-3">
            <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center" style="width:32px;height:32px;flex-shrink:0;font-size:0.8rem;"><i class="fas fa-check"></i></div>
            <div>
              <div class="fw-semibold">Admin Review</div>
              <div class="small text-muted"><?= $status === 'Approved' ? 'Your application has been approved.' : 'Waiting for the registrar to review your application.' ?></div>
            </div>
          </div>
          <div class="d-flex align-items-start gap-3">
            <div class="rounded-circle <?= $status === 'Approved' ? 'bg-primary text-white' : 'bg-secondary text-white' ?> d-flex align-items-center justify-content-center" style="width:32px;height:32px;flex-shrink:0;font-size:0.8rem;"><?= $status === 'Approved' ? '<i class="fas fa-arrow-right"></i>' : '2' ?></div>
            <div>
              <div class="fw-semibold">Book Reservation</div>
              <div class="small text-muted"><?= $status === 'Approved' ? 'Reserve books for your child to continue.' : 'Once approved, you can reserve books for your child.' ?></div>
            </div>
          </div>
          <div class="d-flex align-items-start gap-3">
            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center" style="width:32px;height:32px;flex-shrink:0;font-size:0.8rem;">3</div>
            <div>
              <div class="fw-semibold">Payment</div>
              <div class="small text-muted">Complete the enrollment fee payment.</div>
            </div>
          </div>
          <div class="d-flex align-items-start gap-3">
            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center" style="width:32px;height:32px;flex-shrink:0;font-size:0.8rem;">4</div>
            <div>
              <div class="fw-semibold">Officially Enrolled</div>
              <div class="small text-muted">Your child is officially enrolled for the new school year!</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="d-flex flex-wrap gap-2 justify-content-center">
      <a href="<?= base_url('parent/dashboard') ?>" class="btn btn-outline-secondary btn-lg">
        <i class="fas fa-home me-1"></i>Back to Dashboard
      </a>
      <?php if ($status === 'Approved'): ?>
        <a href="<?= base_url('parent/book-reservation?child=' . $childId) ?>" class="btn btn-primary btn-lg">
          <i class="fas fa-book me-1"></i>Reserve Books
        </a>
      <?php endif; ?>
    </div>
  </div>
</div>
