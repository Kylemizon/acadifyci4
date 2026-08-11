<?php
$reData = $datasets['reData'] ?? [];
$student = $reData['student'] ?? [];
$profile = $reData['profile'] ?? [];
$guardians = $reData['guardians'] ?? [];
$credentials = $reData['credentials'] ?? null;
$nextGradeName = (string) ($reData['next_grade_name'] ?? '');
$nextSY = (string) ($reData['next_school_year'] ?? '');
$currentGradeName = (string) ($reData['current_grade_name'] ?? '');
$child = $datasets['child'] ?? [];
$childId = (int) ($child['student_id'] ?? 0);

$address = (string) ($profile['address'] ?? '');
$contactNumber = (string) ($profile['father_contact'] ?? ($profile['mother_contact'] ?? ''));
$email = '';
?>
<style>
  .re-hero {
    background: linear-gradient(135deg, #0f172a 0%, #334155 55%, #0891b2 100%);
    color: #fff;
    border-radius: 20px;
    padding: 26px 28px;
    box-shadow: 0 20px 48px rgba(15, 23, 42, 0.22);
  }
  .re-card {
    border: 0;
    border-radius: 18px;
    box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
  }
  .re-section-title {
    font-weight: 700;
    font-size: 0.95rem;
    color: #0f172a;
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }
  .re-label {
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
    display: block;
    margin-bottom: 0.1rem;
  }
  .re-value {
    font-weight: 600;
    color: #0f172a;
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
  .re-progress-line {
    width: 24px;
    height: 2px;
    flex-shrink: 0;
  }
  .re-progress-line.done { background: #22c55e; }
  .re-progress-line.pending { background: #e2e8f0; }
  .credential-check {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 0;
    font-size: 0.9rem;
  }
  .credential-check .icon-ok { color: #22c55e; }
  .credential-check .icon-miss { color: #dc3545; }
</style>

<div class="container" style="padding-bottom:2rem;">
  <div class="page-inner">

    <!-- Progress Tracker -->
    <div class="card re-card mb-4">
      <div class="card-body py-3">
        <div class="re-progress justify-content-between">
          <div class="re-progress-step done">
            <span class="step-dot"><i class="fas fa-check"></i></span>
            <span class="d-none d-md-inline">Eligibility Verified</span>
          </div>
          <div class="re-progress-line done"></div>
          <div class="re-progress-step active">
            <span class="step-dot"><i class="fas fa-edit"></i></span>
            <span class="d-none d-md-inline">Information Review</span>
          </div>
          <div class="re-progress-line pending"></div>
          <div class="re-progress-step pending">
            <span class="step-dot">3</span>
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

    <!-- Hero -->
    <div class="re-hero mb-4">
      <div class="text-uppercase fw-semibold small text-white-50 mb-1">Re-enrollment</div>
      <h4 class="fw-bold mb-1 text-white">Review &amp; Confirm Information</h4>
      <p class="mb-0 text-white-75">Please verify your child's details below. Update only what has changed.</p>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger shadow-sm"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= base_url('parent/re-enrollment/submit') ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="child_id" value="<?= $childId ?>">

      <!-- Student Information -->
      <div class="card re-card mb-4">
        <div class="card-body">
          <div class="re-section-title"><i class="fas fa-user-graduate text-primary"></i> Student Information</div>
          <div class="row g-3">
            <div class="col-md-6">
              <span class="re-label">Student Name</span>
              <div class="re-value"><?= esc(trim(($student['first_name'] ?? '') . ' ' . ($student['mid_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))) ?></div>
            </div>
            <div class="col-md-6">
              <span class="re-label">LRN</span>
              <div class="re-value"><?= esc((string) ($profile['lrn'] ?? 'N/A')) ?></div>
            </div>
            <div class="col-md-6">
              <span class="re-label">Current Grade Level</span>
              <div class="re-value"><?= esc($currentGradeName ?: 'N/A') ?></div>
            </div>
            <div class="col-md-6">
              <span class="re-label">Next Grade Level</span>
              <div class="re-value text-primary fw-bold"><?= esc($nextGradeName ?: 'N/A') ?></div>
            </div>
            <div class="col-md-6">
              <span class="re-label">School Year</span>
              <div class="re-value text-primary fw-bold"><?= esc($nextSY) ?></div>
            </div>
            <div class="col-md-6">
              <span class="re-label">Student No.</span>
              <div class="re-value"><?= esc((string) ($student['student_no'] ?? 'N/A')) ?></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Parent/Guardian Information -->
      <div class="card re-card mb-4">
        <div class="card-body">
          <div class="re-section-title"><i class="fas fa-users text-primary"></i> Parent / Guardian Information</div>
          <?php if (empty($guardians)): ?>
            <div class="text-muted">No guardian records found.</div>
          <?php else: ?>
            <div class="row g-3">
              <?php foreach ($guardians as $g): ?>
                <div class="col-md-4">
                  <div class="p-3 rounded" style="background:#f8fafc; border:1px solid #e2e8f0;">
                    <div class="fw-bold text-primary mb-1"><?= esc((string) ($g['guardian_type'] ?? '')) ?></div>
                    <div class="re-value"><?= esc(trim(($g['fname'] ?? '') . ' ' . ($g['mname'] ?? '') . ' ' . ($g['lname'] ?? ''))) ?></div>
                    <div class="small text-muted mt-1">
                      <?php if (! empty($g['contact_number'])): ?>
                        <i class="fas fa-phone me-1"></i><?= esc((string) $g['contact_number']) ?>
                      <?php endif; ?>
                    </div>
                    <?php if (! empty($g['occupation'])): ?>
                      <div class="small text-muted"><i class="fas fa-briefcase me-1"></i><?= esc((string) $g['occupation']) ?></div>
                    <?php endif; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Contact Information (Editable) -->
      <div class="card re-card mb-4">
        <div class="card-body">
          <div class="re-section-title"><i class="fas fa-address-card text-primary"></i> Contact Information <span class="badge bg-info ms-2" style="font-size:0.68rem;">Editable</span></div>
          <div class="row g-3">
            <div class="col-md-12">
              <label class="form-label fw-semibold">Address</label>
              <input type="text" name="address" class="form-control" value="<?= esc($address) ?>" placeholder="Enter current address">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Contact Number</label>
              <input type="text" name="contact_number" class="form-control" value="<?= esc($contactNumber) ?>" placeholder="Enter contact number">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Email Address</label>
              <input type="email" name="email" class="form-control" value="<?= esc($email) ?>" placeholder="Enter email address">
            </div>
          </div>
        </div>
      </div>

      <!-- Requirements -->
      <div class="card re-card mb-4">
        <div class="card-body">
          <div class="re-section-title"><i class="fas fa-file-alt text-primary"></i> Requirements</div>
          <div class="mb-2 small text-muted">Previously submitted documents remain on file.</div>
          <?php
            $credItems = [
                'birth_certificate' => 'Birth Certificate',
                'good_moral' => 'Good Moral Certificate',
                'form_138' => 'Form 138 (Report Card)',
            ];
          ?>
          <?php foreach ($credItems as $key => $label): ?>
            <?php $has = ! empty($credentials[$key]); ?>
            <div class="credential-check">
              <?php if ($has): ?>
                <i class="fas fa-check-circle icon-ok"></i>
                <span><?= esc($label) ?></span>
                <span class="badge bg-success ms-auto" style="font-size:0.7rem;">Already on File</span>
              <?php else: ?>
                <i class="fas fa-times-circle icon-miss"></i>
                <span><?= esc($label) ?></span>
                <span class="badge bg-warning text-dark ms-auto" style="font-size:0.7rem;">Missing</span>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
          <hr>
          <div class="credential-check">
            <i class="fas fa-camera text-primary"></i>
            <span>2×2 ID Picture</span>
            <span class="badge bg-light text-dark ms-auto" style="font-size:0.7rem;">Optional replacement</span>
          </div>
        </div>
      </div>

      <!-- Confirmation -->
      <div class="card re-card mb-4">
        <div class="card-body">
          <div class="re-section-title"><i class="fas fa-check-double text-primary"></i> Confirmation</div>
          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="certified" value="1" id="certifyCheck" required>
            <label class="form-check-label fw-semibold" for="certifyCheck">
              I certify that the information provided is true and correct.
            </label>
          </div>

          <hr>

          <div class="row align-items-center mb-3">
            <div class="col-md-6">
              <span class="re-label">Enrollment Fee</span>
              <div class="input-group" style="max-width:220px;">
                <span class="input-group-text fw-bold">₱</span>
                <input type="text" class="form-control fw-bold" value="0.00" readonly style="background:#f8fafc;">
              </div>
              <div class="small text-muted mt-1">Fee is set by the administration.</div>
            </div>
          </div>

          <div class="d-flex flex-wrap gap-2 justify-content-end">
            <a href="<?= base_url('parent/dashboard') ?>" class="btn btn-outline-secondary">
              <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
            </a>
            <button type="submit" class="btn btn-outline-primary">
              <i class="fas fa-save me-1"></i>Save as Draft
            </button>
            <button type="submit" class="btn btn-primary btn-lg">
              <i class="fas fa-paper-plane me-1"></i>Submit Enrollment
            </button>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
