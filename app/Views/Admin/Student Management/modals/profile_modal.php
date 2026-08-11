<?php
  $studentProfile = $studentProfile ?? null;

  $statusClassMap = [
      'Active' => 'bg-success',
      'Graduated' => 'bg-primary',
      'Inactive' => 'bg-secondary',
  ];

  $parseName = static function (string $full): array {
    $full = trim($full);
    if ($full === '') {
      return ['first' => 'None', 'middle' => '', 'last' => 'None'];
    }

    $parts = preg_split('/\s+/', $full);
    $first = $parts[0] ?? 'None';
    $last = $parts[count($parts) - 1] ?? 'None';
    $middle = '';

    if (count($parts) > 2) {
      $middle = implode(' ', array_slice($parts, 1, -1));
    }

    return ['first' => $first, 'middle' => $middle, 'last' => $last];
  };
?>
<div class="modal fade" id="studentProfileModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Student Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php if ($studentProfile): ?>
          <?php
            $profileMiddle = trim((string) ($studentProfile['mid_name'] ?? ''));
            $profileMiddleInitial = $profileMiddle !== '' ? ' ' . strtoupper(substr($profileMiddle, 0, 1)) . '.' : '';
            $profileName = trim((string) ($studentProfile['first_name'] ?? '')) . $profileMiddleInitial . ' ' . trim((string) ($studentProfile['last_name'] ?? ''));
            $profilePhoto = trim((string) ($studentProfile['photo'] ?? ''));
            $profileStatus = trim((string) ($studentProfile['status'] ?? 'Inactive'));
            $profileBadgeClass = $statusClassMap[$profileStatus] ?? 'bg-secondary';
            $birthDateValue = trim((string) ($studentProfile['birth_date'] ?? ''));
            $birthTimestamp = $birthDateValue !== '' ? strtotime($birthDateValue) : false;
            $ageText = $birthTimestamp ? (string) date_diff(date_create(date('Y-m-d')), date_create(date('Y-m-d', $birthTimestamp)))->y : 'None';
            $attendance = is_array($studentProfile['attendance_summary'] ?? null) ? $studentProfile['attendance_summary'] : [];
            $payments = is_array($studentProfile['payment_summary'] ?? null) ? $studentProfile['payment_summary'] : [];
            $documents = is_array($studentProfile['documents'] ?? null) ? $studentProfile['documents'] : [];
            $subjectGrades = is_array($studentProfile['subject_grade_rows'] ?? null) ? $studentProfile['subject_grade_rows'] : [];
            $formatMoney = static fn ($value): string => number_format((float) $value, 2);

            $fatherParts = $parseName((string) ($studentProfile['father_name'] ?? ''));
            $motherParts = $parseName((string) ($studentProfile['mother_name'] ?? ''));
            $guardianParts = $parseName((string) ($studentProfile['guardian_name'] ?? ''));
          ?>
          <div class="profile-hero mb-3">
            <div class="d-flex flex-wrap align-items-start gap-3">
              <div class="profile-hero-photo">
                <?php if ($profilePhoto !== ''): ?>
                  <img src="<?= base_url('admin/enrollment/photo/' . rawurlencode(basename($profilePhoto))) ?>" alt="Student Photo" />
                <?php else: ?>
                  <i class="fas fa-user fa-2x text-white-50"></i>
                <?php endif; ?>
              </div>
              <div class="flex-grow-1">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                  <div>
                    <h5 class="mb-1 text-white"><?= esc(trim($profileName)) ?></h5>
                    <div class="small text-white-50">Student identity overview</div>
                  </div>
                  <span class="badge <?= esc($profileBadgeClass) ?> profile-pill"><?= esc($profileStatus) ?></span>
                </div>
                <div class="profile-hero-meta">
                  <div>
                    <span class="profile-hero-label">Student ID / LRN</span>
                    <div class="profile-hero-value"><?= esc((string) ($studentProfile['student_no'] ?? 'None')) ?> / <?= esc((string) ($studentProfile['lrn'] ?? 'None')) ?></div>
                  </div>
                  <div>
                    <span class="profile-hero-label">Age / Date of Birth</span>
                    <div class="profile-hero-value"><?= esc($ageText) ?> / <?= esc($birthDateValue !== '' ? $birthDateValue : 'None') ?></div>
                  </div>
                  <div>
                    <span class="profile-hero-label">Gender</span>
                    <div class="profile-hero-value"><?= esc((string) ($studentProfile['gender'] ?? 'None')) ?></div>
                  </div>
                  <div>
                    <span class="profile-hero-label">Email</span>
                    <div class="profile-hero-value"><?= esc((string) ($studentProfile['account_email'] ?? 'None')) ?></div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <ul class="nav nav-tabs profile-tabs mb-3" id="studentProfileTabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#studentTabProfile" type="button" role="tab">Profile</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#studentTabAcademic" type="button" role="tab">Academic</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#studentTabAttendance" type="button" role="tab">Attendance</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#studentTabPayments" type="button" role="tab">Payments</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#studentTabDocuments" type="button" role="tab">Documents</button>
            </li>
          </ul>

          <div class="tab-content">
            <?= view('Admin/Student Management/tabs/profile', ['studentProfile' => $studentProfile, 'fatherParts' => $fatherParts, 'motherParts' => $motherParts, 'guardianParts' => $guardianParts]) ?>

            <?= view('Admin/Student Management/tabs/academic', ['studentProfile' => $studentProfile, 'subjectGrades' => $subjectGrades]) ?>

            <?= view('Admin/Student Management/tabs/attendance', ['attendance' => $attendance]) ?>

            <?= view('Admin/Student Management/tabs/payments', ['payments' => $payments, 'formatMoney' => $formatMoney]) ?>

            <?= view('Admin/Student Management/tabs/documents', ['documents' => $documents]) ?>
          </div>
        <?php else: ?>
          <p class="text-muted mb-0">No student profile selected.</p>
        <?php endif; ?>
      </div>
      <div class="modal-footer">
        <?php if ($studentProfile): ?>
          <button type="button" class="btn btn-outline-primary" disabled title="Student edit workflow is not configured yet.">
            <i class="fas fa-edit me-1"></i>Edit Profile
          </button>
          <?php if (($studentProfile['status'] ?? '') !== 'Graduated'): ?>
            <form action="<?= base_url('admin/student-management/promote/' . (int) ($studentProfile['student_id'] ?? 0)) ?>" method="post" class="d-inline">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-success" onclick="return confirm('Promote this student to the next grade level?');">
                <i class="fas fa-level-up-alt me-1"></i>Promote
              </button>
            </form>
            <form action="<?= base_url('admin/student-management/graduate/' . (int) ($studentProfile['student_id'] ?? 0)) ?>" method="post" class="d-inline">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-primary" onclick="return confirm('Mark this student as Graduated?');">
                <i class="fas fa-user-graduate me-1"></i>Mark as Graduated
              </button>
            </form>
          <?php endif; ?>
          <a href="<?= base_url('admin/student-management/print/' . (int) ($studentProfile['student_id'] ?? 0)) ?>" class="btn btn-secondary" target="_blank" rel="noopener">
            <i class="fas fa-print me-1"></i>Print Report
          </a>
          <form action="<?= base_url('admin/student-management/delete/' . (int) ($studentProfile['student_id'] ?? 0)) ?>" method="post" class="d-inline">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger" onclick="return confirm('Archive/Delete this student record?');">
              <i class="fas fa-archive me-1"></i>Archive/Delete
            </button>
          </form>
        <?php endif; ?>
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
