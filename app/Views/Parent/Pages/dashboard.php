
<?php
$parent           = $datasets['parent'] ?? null;
$linkedChildren   = $datasets['linkedChildren'] ?? [];
$child            = $datasets['child'] ?? null;
$profile          = $datasets['profile'] ?? [];
$enrollment       = $datasets['enrollment'] ?? null;
$attendanceSummary = $datasets['attendanceSummary'] ?? [];
$grades           = $datasets['grades'] ?? [];
$announcements    = $datasets['announcements'] ?? [];
$bookReservations = $datasets['bookReservations'] ?? [];
$eligibility      = $datasets['eligibility'] ?? null;
$hasPendingEnrollment = $datasets['hasPendingEnrollment'] ?? false;

$childId = (int) ($child['student_id'] ?? 0);

$attendanceTotal   = array_sum($attendanceSummary);
$attendancePresent = (int) ($attendanceSummary['Present'] ?? 0);
$attendanceRate    = $attendanceTotal > 0 ? (int) round(($attendancePresent / $attendanceTotal) * 100) : null;

$subjectCount = (int) ($datasets['subjectCount'] ?? 0);
$adviserName  = $datasets['adviserName'] ?? null;

$photoPath = (string) ($profile['photo'] ?? '');
$photoFile = $photoPath !== '' ? basename($photoPath) : '';

$gradeValues = array_filter(array_map(
    static fn (array $row): ?float => is_numeric($row['grade'] ?? null) ? (float) $row['grade'] : null,
    $grades
), static fn (?float $value): bool => $value !== null);
$averageGrade = count($gradeValues) > 0 ? array_sum($gradeValues) / count($gradeValues) : null;

$reservationCount = count($bookReservations);
?>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
    <i class="fas fa-check-circle"></i><?= esc((string) session()->getFlashdata('success')) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
    <i class="fas fa-exclamation-triangle"></i><?= esc((string) session()->getFlashdata('error')) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<style>
  .card-soft {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .card-soft:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(2, 48, 71, 0.14);
  }

  .parent-dashboard-header {
    background: linear-gradient(135deg, #023047 0%, #156b84 55%, #219ebc 100%);
    border: none;
    box-shadow: 0 14px 32px rgba(2, 48, 71, 0.2);
  }
  .parent-dashboard-header h5 { color: #fff; }
  .parent-dashboard-header .text-muted { color: rgba(255, 255, 255, 0.78) !important; }
  .parent-dashboard-header .small { color: rgba(255, 255, 255, 0.92); }

  .quick-stat-icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 0.5rem;
    font-size: 1.1rem;
  }
  .quick-stat-attendance { background: #dcfce7; color: #15803d; }
  .quick-stat-subjects { background: #dbeafe; color: #1d4ed8; }
  .quick-stat-average { background: #ffedd5; color: #c2410c; }
  .quick-stat-reservations { background: #f3e8ff; color: #7e22ce; }

  .quick-stat-card {
    border-top: 4px solid transparent;
    border-bottom: 4px solid transparent;
  }
  .quick-stat-card-attendance { border-top-color: #16a34a; border-bottom-color: #16a34a; }
  .quick-stat-card-subjects { border-top-color: #2563eb; border-bottom-color: #2563eb; }
  .quick-stat-card-average { border-top-color: #ea580c; border-bottom-color: #ea580c; }
  .quick-stat-card-reservations { border-top-color: #9333ea; border-bottom-color: #9333ea; }

  .announcement-list-item { padding-top: 0.4rem !important; padding-bottom: 0.4rem !important; }
  .announcement-list-item .small { font-size: 0.76rem; }

  .child-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: #f8fbfd;
    border: 1px solid #e2edf3;
    border-radius: 999px;
    padding: 0.3rem 0.75rem 0.3rem 0.3rem;
    font-size: 0.8rem;
    color: #23495f;
  }
  .child-pill .avatar-circle {
    width: 24px;
    height: 24px;
    font-size: 0.7rem;
  }
  .child-pill.is-primary { border-color: #219ebc; background: #e9f4fa; }

  .assign-icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 0.5rem;
    font-size: 1.15rem;
  }
  .assign-grade { background: #dbeafe; color: #1d4ed8; }
  .assign-section { background: #dcfce7; color: #15803d; }
  .assign-room { background: #ffedd5; color: #c2410c; }
  .assign-adviser { background: #f3e8ff; color: #7e22ce; }
</style>

<!-- ── Child Header ──────────────────────────────────────────────── -->
<div class="card card-soft parent-dashboard-header mb-3">
  <div class="card-body">
    <?php if ($child): ?>
    <div class="d-flex align-items-center gap-4 flex-wrap">
      <div class="text-center" style="flex-shrink:0;">
        <?php if ($photoFile !== ''): ?>
          <img src="<?= esc(site_url('student/photo/' . rawurlencode($photoFile))) ?>"
               alt="<?= esc(trim((string) ($child['first_name'] ?? 'Student'))) ?>"
               id="childPhotoPreview"
               class="rounded-circle object-fit-cover border border-light"
               style="width:90px;height:90px;">
        <?php else: ?>
          <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold border border-light"
               id="childPhotoPlaceholder"
               style="width:90px;height:90px;font-size:2rem;background:rgba(255,255,255,0.2);">
            <?= esc(strtoupper(substr((string) ($child['first_name'] ?? 'C'), 0, 1))) ?>
          </div>
          <img src="" alt="" id="childPhotoPreview"
               class="rounded-circle object-fit-cover border border-light d-none"
               style="width:90px;height:90px;">
        <?php endif; ?>

        <form method="post" action="<?= site_url('parent/photo/upload') ?>"
              enctype="multipart/form-data" class="mt-2" id="childPhotoForm">
          <?= csrf_field() ?>
          <input type="file" name="photo" id="childPhotoInput"
                 accept=".jpg,.jpeg,.png,.webp" class="d-none">
          <label for="childPhotoInput" class="btn btn-sm btn-light w-100 fw-semibold">
            <?= $photoFile !== '' ? 'Change Photo' : 'Upload Photo' ?>
          </label>
          <button type="submit" id="childPhotoSubmitBtn"
                  class="btn btn-sm btn-primary w-100 mt-1 d-none">Save</button>
        </form>
      </div>

      <div class="flex-grow-1">
        <h5 class="fw-semibold mb-1">
          <?= esc(trim(($child['first_name'] ?? '') . ' ' . ($child['mid_name'] ?? '') . ' ' . ($child['last_name'] ?? ''))) ?>
        </h5>
        <div class="text-muted small mb-2">Student No. <?= esc((string) ($child['student_no'] ?? 'None')) ?></div>
        <div class="d-flex gap-2 flex-wrap mb-2">
          <?php if (! empty($child['grade_name'])): ?>
            <span class="badge bg-primary"><?= esc((string) $child['grade_name']) ?></span>
          <?php endif; ?>
          <?php if (! empty($child['section_name'])): ?>
            <span class="badge bg-secondary"><?= esc((string) $child['section_name']) ?></span>
          <?php endif; ?>
          <?php
            $sColor = match ((string) ($child['status'] ?? '')) {
                'Active' => 'success', 'Inactive' => 'warning', 'Graduated' => 'info', default => 'secondary'
            };
          ?>
          <span class="badge bg-<?= $sColor ?>"><?= esc((string) ($child['status'] ?? '')) ?></span>
        </div>
        <?php if (! empty($profile['lrn'])): ?>
          <div class="small"><span class="text-muted">LRN:</span> <?= esc((string) $profile['lrn']) ?></div>
        <?php endif; ?>
      </div>

      <?php if ($enrollment): ?>
        <div class="text-center" style="flex-shrink:0;">
          <div class="text-muted small mb-1">Enrollment</div>
          <?php
            $eStatus = (string) ($enrollment['enrollment_status'] ?? '');
            $eColor  = match ($eStatus) { 'Approved' => 'success', 'Pending' => 'warning', 'Rejected' => 'danger', default => 'secondary' };
          ?>
          <span class="badge bg-<?= $eColor ?>"><?= esc($eStatus ?: 'None') ?></span>
          <div class="small text-muted mt-1"><?= esc((string) ($enrollment['school_year'] ?? '')) ?></div>
        </div>
      <?php endif; ?>
    </div>

    <?php if ($eligibility): ?>
      <div class="mt-3 p-3 rounded" style="background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.18);">
        <div class="row align-items-center">
          <div class="col-md-8">
            <div class="d-flex align-items-center gap-2 mb-1">
              <span class="small fw-bold text-white-50">Academic Status:</span>
              <?php
                $aStatus = (string) ($eligibility['status'] ?? 'Pending');
                $aColor = match ($aStatus) {
                    'Promoted' => 'success',
                    'Conditionally Promoted' => 'info',
                    'Retained' => 'warning',
                    'Transferred Out' => 'danger',
                    'Graduated' => 'secondary',
                    default => 'light text-dark',
                };
              ?>
              <span class="badge bg-<?= $aColor ?>"><?= esc($aStatus) ?></span>
            </div>
            <div class="d-flex align-items-center gap-2">
              <span class="small fw-bold text-white-50">Enrollment Status:</span>
              <?php if ($eligibility['eligible']): ?>
                <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i><?= esc($eligibility['reason']) ?></span>
              <?php else: ?>
                <span class="badge bg-warning text-dark"><i class="fas fa-exclamation-triangle me-1"></i><?= esc($eligibility['reason']) ?></span>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-md-4 text-end mt-2 mt-md-0">
            <?php if ($hasPendingEnrollment): ?>
              <a href="<?= base_url('parent/dashboard') ?>" class="btn btn-sm btn-outline-warning fw-semibold" disabled>
                <i class="fas fa-clock me-1"></i>Pending Approval
              </a>
            <?php elseif ($eligibility['eligible'] && ! empty($eligibility['next_school_year'])): ?>
              <a href="<?= base_url('parent/re-enrollment?child=' . $childId) ?>" class="btn btn-sm btn-light fw-semibold">
                <i class="fas fa-user-plus me-1"></i>Enroll for SY <?= esc($eligibility['next_school_year']) ?>
              </a>
            <?php elseif (! $eligibility['eligible']): ?>
              <a href="<?= base_url('parent/child-information') ?>" class="btn btn-sm btn-outline-light">
                <i class="fas fa-info-circle me-1"></i>View Details
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endif; ?>
    <?php else: ?>
      <div class="text-center text-white py-3">
        <i class="fas fa-user-graduate fa-2x mb-2"></i>
        <p class="mb-0">No child is linked to your account yet. Please contact the registrar.</p>
      </div>
    <?php endif; ?>

    <?php if (count($linkedChildren) > 1): ?>
      <hr style="border-color: rgba(255,255,255,0.25);">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <span class="small text-muted me-1">Linked Children:</span>
        <?php foreach ($linkedChildren as $item): ?>
          <?php $isPrimary = (int) ($item['is_primary'] ?? 0) === 1; ?>
          <span class="child-pill <?= $isPrimary ? 'is-primary' : '' ?>">
            <span class="avatar-circle"><?= esc(strtoupper(substr((string) ($item['first_name'] ?? 'C'), 0, 1))) ?></span>
            <?= esc(trim((string) (($item['first_name'] ?? '') . ' ' . ($item['last_name'] ?? '')))) ?>
            <?php if ($isPrimary): ?><i class="fas fa-star text-warning ms-1" title="Primary"></i><?php endif; ?>
          </span>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- ── Quick Stats ───────────────────────────────────────────────── -->
<div class="row g-3 mb-3">
  <div class="col-6 col-md-3">
    <div class="card card-soft quick-stat-card quick-stat-card-attendance h-100 text-center">
      <div class="card-body">
        <div class="quick-stat-icon quick-stat-attendance"><i class="fas fa-calendar-check"></i></div>
        <div class="fw-bold fs-4"><?= $attendanceRate !== null ? esc((string) $attendanceRate) . '%' : 'None' ?></div>
        <div class="small text-muted">Attendance</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card card-soft quick-stat-card quick-stat-card-subjects h-100 text-center">
      <div class="card-body">
        <div class="quick-stat-icon quick-stat-subjects"><i class="fas fa-book"></i></div>
        <div class="fw-bold fs-4"><?= esc((string) $subjectCount) ?></div>
        <div class="small text-muted">Subjects</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card card-soft quick-stat-card quick-stat-card-average h-100 text-center">
      <div class="card-body">
        <div class="quick-stat-icon quick-stat-average"><i class="fas fa-chart-line"></i></div>
        <div class="fw-bold fs-4"><?= $averageGrade !== null ? esc(number_format($averageGrade, 2)) : 'None' ?></div>
        <div class="small text-muted">Average Grade</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card card-soft quick-stat-card quick-stat-card-reservations h-100 text-center">
      <div class="card-body">
        <div class="quick-stat-icon quick-stat-reservations"><i class="fas fa-bookmark"></i></div>
        <div class="fw-bold fs-4"><?= esc((string) $reservationCount) ?></div>
        <div class="small text-muted">Reservations</div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-lg-7">
    <!-- ── Class Assignment ──────────────────────────────────────── -->
    <div class="card card-soft h-100">
      <div class="card-body">
        <h6 class="fw-semibold mb-3"><i class="fas fa-chalkboard text-primary me-2"></i>Class Assignment</h6>
        <?php if ($child): ?>
          <div class="row g-3 text-center">
            <div class="col-6">
              <div class="assign-icon assign-grade"><i class="fas fa-layer-group"></i></div>
              <div class="fw-bold"><?= esc((string) ($child['grade_name'] ?? 'None')) ?></div>
              <div class="small text-muted">Grade Level</div>
            </div>
            <div class="col-6">
              <div class="assign-icon assign-section"><i class="fas fa-users"></i></div>
              <div class="fw-bold"><?= esc((string) ($child['section_name'] ?? 'None')) ?></div>
              <div class="small text-muted">Section</div>
            </div>
            <div class="col-6">
              <div class="assign-icon assign-room"><i class="fas fa-door-open"></i></div>
              <div class="fw-bold"><?= esc((string) ($child['room_name'] ?? 'None')) ?></div>
              <div class="small text-muted">Room</div>
            </div>
            <div class="col-6">
              <div class="assign-icon assign-adviser"><i class="fas fa-chalkboard-user"></i></div>
              <div class="fw-bold"><?= esc((string) ($adviserName ?? 'None')) ?></div>
              <div class="small text-muted">Adviser</div>
            </div>
          </div>
        <?php else: ?>
          <p class="text-muted small mb-0">No class assignment yet.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <!-- ── Announcements ──────────────────────────────────────────── -->
    <div class="card card-soft h-100">
      <div class="card-body">
        <h6 class="fw-semibold mb-3"><i class="fas fa-bullhorn text-primary me-2"></i>Latest Announcements</h6>
        <?php if (! empty($announcements)): ?>
          <ul class="list-unstyled mb-0">
            <?php foreach (array_slice($announcements, 0, 5) as $item): ?>
              <li class="announcement-list-item d-flex align-items-start justify-content-between gap-2 border-bottom">
                <span class="small">
                  <i class="fas fa-circle text-primary" style="font-size:0.4rem;vertical-align:middle;"></i>
                  <?= esc((string) ($item['title'] ?? 'Untitled')) ?>
                </span>
                <span class="text-muted flex-shrink-0" style="font-size:0.72rem;"><?= esc((string) ($item['posted_date'] ?? '')) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p class="text-muted small mb-0">No announcements yet.</p>
        <?php endif; ?>
        <div class="text-end mt-3">
          <a href="<?= site_url('parent/announcements') ?>" class="small fw-semibold text-decoration-none">
            View All <i class="fas fa-arrow-right ms-1"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if ($child): ?>
<script>
document.getElementById('childPhotoInput').addEventListener('change', function () {
  const file = this.files[0];
  if (!file) return;

  const preview = document.getElementById('childPhotoPreview');
  const placeholder = document.getElementById('childPhotoPlaceholder');
  const submitBtn = document.getElementById('childPhotoSubmitBtn');

  const reader = new FileReader();
  reader.onload = function (e) {
    preview.src = e.target.result;
    preview.classList.remove('d-none');
    if (placeholder) placeholder.classList.add('d-none');
    submitBtn.classList.remove('d-none');
  };
  reader.readAsDataURL(file);
});
</script>
<?php endif; ?>
