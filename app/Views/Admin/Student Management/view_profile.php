<?php
  $title = $title ?? 'Student Profile';
  $studentProfile = $studentProfile ?? [];

  $middle = trim((string) ($studentProfile['mid_name'] ?? ''));
  $middleInitial = $middle !== '' ? ' ' . strtoupper(substr($middle, 0, 1)) . '.' : '';
  $fullName = trim((string) ($studentProfile['first_name'] ?? '')) . $middleInitial . ' ' . trim((string) ($studentProfile['last_name'] ?? ''));
  $photo = trim((string) ($studentProfile['photo'] ?? ''));
  $status = trim((string) ($studentProfile['status'] ?? 'Inactive'));

  $statusClassMap = [
    'Active' => 'bg-success',
    'Graduated' => 'bg-primary',
    'Inactive' => 'bg-secondary',
  ];

  $statusClass = $statusClassMap[$status] ?? 'bg-secondary';

  $birthDateValue = trim((string) ($studentProfile['birth_date'] ?? ''));
  $birthTimestamp = $birthDateValue !== '' ? strtotime($birthDateValue) : false;
  $ageText = $birthTimestamp ? (string) date_diff(date_create(date('Y-m-d')), date_create(date('Y-m-d', $birthTimestamp)))->y : 'N/A';
  $dateOfFilling = trim((string) ($studentProfile['enrollment_date'] ?? ''));
  $schoolYearDisplay = trim((string) ($studentProfile['school_year'] ?? ''));

  $attendance = is_array($studentProfile['attendance_summary'] ?? null) ? $studentProfile['attendance_summary'] : [];
  $payments = is_array($studentProfile['payment_summary'] ?? null) ? $studentProfile['payment_summary'] : [];
  $documents = is_array($studentProfile['documents'] ?? null) ? $studentProfile['documents'] : [];
  $enrollmentForm = is_array($studentProfile['enrollment_form'] ?? null) ? $studentProfile['enrollment_form'] : [];
  $gradeLevels = is_array($gradeLevels ?? null) ? $gradeLevels : [];
  $sections = is_array($sections ?? null) ? $sections : [];
  $subjectGrades = is_array($studentProfile['subject_grade_rows'] ?? null) ? $studentProfile['subject_grade_rows'] : [];
  $formatMoney = static fn ($value): string => number_format((float) $value, 2);
  $photoFilename = $photo !== '' ? basename($photo) : '';
  $enrollPhotoUrl = $photoFilename !== '' ? base_url('admin/enrollment/photo/' . rawurlencode($photoFilename)) : '';
  $logoUrl = base_url('assets/img/623381410_1468931061469393_6590592323862709608_n.jpg');
  $isOld = strtolower((string) ($enrollmentForm['student_type'] ?? '')) === 'old';
  $isNew = ! $isOld;
  $checkMark = static function (mixed $value): string {
    if (is_bool($value)) {
      return $value ? 'X' : '';
    }

    $normalized = strtolower(trim((string) $value));

    return in_array($normalized, ['1', 'true', 'yes', 'on', 'checked', 'x'], true) ? 'X' : '';
  };
  $formValue = static fn (string $key, mixed $fallback = ''): string => (string) old($key, (string) $fallback);
  $formChecked = static function (string $key, bool $fallback = false): bool {
    if (old($key) !== null) {
      return old($key) !== '';
    }

    return $fallback;
  };
?>

<div class="container">
  <div class="page-inner">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
      <div>
        <h3 class="fw-bold mb-1"><?= esc($title) ?></h3>
        <p class="mb-0 text-muted">Detailed student report with profile, academics, attendance, payments, and documents.</p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('admin/student-management') ?>" class="btn btn-light">
          <i class="fas fa-arrow-left me-1"></i>Back to List
        </a>
        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editStudentModal">
          <i class="fas fa-edit me-1"></i>Edit Profile
        </button>
        <?php if (($studentProfile['status'] ?? '') !== 'Graduated'): ?>
          <form action="<?= base_url('admin/student-management/promote/' . (int) ($studentProfile['student_id'] ?? 0)) ?>" method="post" class="d-inline">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-success" onclick="return confirm('Promote this student to the next grade level?');">
              <i class="fas fa-level-up-alt me-1"></i>Promote Student
            </button>
          </form>
          <form action="<?= base_url('admin/student-management/graduate/' . (int) ($studentProfile['student_id'] ?? 0)) ?>" method="post" class="d-inline">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-primary" onclick="return confirm('Mark this student as Graduated?');">
              <i class="fas fa-user-graduate me-1"></i>Mark as Graduated
            </button>
          </form>
        <?php endif; ?>
        <form action="<?= base_url('admin/student-management/delete/' . (int) ($studentProfile['student_id'] ?? 0)) ?>" method="post" class="d-inline">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-danger" onclick="return confirm('Archive/Delete this student record?');">
            <i class="fas fa-archive me-1"></i>Archive/Delete
          </button>
        </form>
      </div>
    </div>
    <style id="profile-enrollment-print-styles">
      .profile-hero {
        border-radius: 14px;
        background: linear-gradient(135deg, #0b6bcb 0%, #3fa8ff 100%);
        color: #ffffff;
        padding: 1rem;
      }

      .profile-hero-photo {
        width: 96px;
        height: 96px;
        border-radius: 14px;
        border: 2px solid rgba(255, 255, 255, 0.45);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.16);
      }

      .profile-hero-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
      }

      .profile-hero-meta {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 0.5rem 1rem;
      }

      .profile-hero-label {
        display: block;
        font-size: 0.72rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.82);
      }

      .profile-hero-value {
        font-weight: 600;
      }

      .profile-pill {
        border-radius: 999px;
        padding: 0.2rem 0.6rem;
        font-size: 0.72rem;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
      }

      .student-modal-label {
        color: #6c757d;
        font-size: 0.85rem;
        margin-bottom: 0.15rem;
      }

      .profile-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 0.75rem 1rem;
      }

      .profile-card {
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 0.9rem;
        background: #fbfdff;
      }

      .profile-tabs .nav-link {
        font-weight: 600;
        color: #0b4f8a;
      }

      .profile-tabs .nav-link.active {
        color: #0d6efd;
      }

      .profile-stat-card {
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 0.85rem;
        background: #ffffff;
      }

      .profile-stat-value {
        font-size: 1.25rem;
        font-weight: 700;
      }

      .profile-edit-modal .modal-body {
        max-height: 70vh;
        overflow-y: auto;
      }

      .doc-list {
        list-style: none;
        padding: 0;
        margin: 0;
      }

      .doc-list li {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.45rem 0;
        border-bottom: 1px solid #f1f3f5;
      }

      .doc-list li:last-child {
        border-bottom: 0;
      }

      .doc-status-ok {
        color: #198754;
        font-weight: 600;
      }

      .doc-status-missing {
        color: #dc3545;
        font-weight: 600;
      }

      .enrollment-ready-preview .print-paper {
        font-family: Arial, Helvetica, sans-serif;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 10px 24px rgba(2, 48, 71, 0.12);
        padding: 20px;
      }

      .enrollment-ready-preview .school-name,
      .enrollment-ready-preview .form-title,
      .enrollment-ready-preview .section-title {
        font-family: Georgia, "Times New Roman", serif;
      }

      .enrollment-ready-preview .form-header {
        display: grid;
        grid-template-columns: 126px 1fr 1.8in;
        grid-template-areas: "logo main photo";
        gap: 16px;
        align-items: center;
        justify-items: center;
        border-bottom: 1px solid #d9e2ec;
        padding-bottom: 12px;
        margin-bottom: 14px;
      }

      .enrollment-ready-preview .logo-box {
        grid-area: logo;
        margin-left: 450px;
      }

      .enrollment-ready-preview .header-main {
        grid-area: main;
        text-align: center;
      }

      .enrollment-ready-preview .header-photo {
        grid-area: photo;
        margin-right: 300px;
      }

      .enrollment-ready-preview .logo-box img {
        width: 126px;
        height: 126px;
        object-fit: cover;
        border-radius: 50%;
        border: 1px solid #cbd5e1;
      }

      .enrollment-ready-preview .photo-2x2 {
        width: 1.8in;
        height: 1.8in;
        object-fit: cover;
        border: 1px solid #111;
        background: #f8f9fa;
      }

      .enrollment-ready-preview .school-name {
        font-size: 30px;
        font-weight: 800;
        letter-spacing: 0.5px;
      }

      .enrollment-ready-preview .school-meta {
        font-size: 12px;
        line-height: 1.4;
        color: #334155;
      }

      .enrollment-ready-preview .form-title {
        margin-top: 8px;
        font-size: 20px;
        font-weight: 700;
      }

      .enrollment-ready-preview .form-subtitle {
        margin-top: 2px;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.2px;
      }

      .enrollment-ready-preview .line-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-bottom: 8px;
      }

      .enrollment-ready-preview .field {
        border-bottom: 1px solid #111;
        min-height: 24px;
        padding: 2px 4px;
        font-size: 13px;
        word-break: break-word;
      }

      .enrollment-ready-preview .field.no-line {
        border-bottom: none;
      }

      .enrollment-ready-preview .field.no-line.inline-label-result {
        display: flex;
        align-items: baseline;
        gap: 6px;
        flex-wrap: nowrap;
      }

      .enrollment-ready-preview .field.no-line.inline-label-result strong {
        white-space: nowrap;
      }

      .enrollment-ready-preview .student-type-options {
        display: flex;
        align-items: center;
        gap: 54px;
      }

      .enrollment-ready-preview .student-type-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
      }

      .enrollment-ready-preview .student-type-box {
        display: inline-flex;
        width: 16px;
        height: 16px;
        border: 1px solid #111;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 700;
        line-height: 1;
      }

      .enrollment-ready-preview .filing-row {
        display: grid;
        grid-template-columns: 126px 1fr 1.8in;
        align-items: center;
        gap: 12px;
        min-height: 24px;
        padding: 2px 4px;
        font-size: 13px;
        word-break: break-word;
      }

      .enrollment-ready-preview .filing-date {
        grid-column: 1 / 3;
        justify-self: start;
        white-space: nowrap;
      }

      .enrollment-ready-preview .filing-sy {
        grid-column: 3;
        justify-self: end;
        white-space: nowrap;
        margin-right: 0;
        transform: translateX(470px);
      }

      .enrollment-ready-preview .filing-label {
        font-weight: 700;
        font-size: 16px;
      }

      .enrollment-ready-preview .filing-sy .result-underline {
        min-width: 0;
        margin-left: 0;
      }

      .enrollment-ready-preview .result-underline {
        display: inline-block;
        min-width: 0;
        width: auto;
        border-bottom: 1px solid #111;
        text-decoration-thickness: 1px;
        text-underline-offset: 2px;
        white-space: nowrap;
        line-height: 1.2;
        padding: 0 2px;
        font-size: 14px;
        font-weight: 600;
      }

      .enrollment-ready-preview .section-title {
        margin-top: 14px;
        font-size: 15px;
        font-weight: 700;
        border-bottom: none;
        padding-bottom: 4px;
        margin-bottom: 8px;
      }

      .enrollment-ready-preview .student-info-title {
        font-size: 18px;
      }

      .enrollment-ready-preview .checks {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        margin-bottom: 8px;
      }

      .enrollment-ready-preview .check-item {
        border: none;
        border-radius: 8px;
        padding: 6px 8px;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 13px;
        font-weight: 600;
      }

      .enrollment-ready-preview .check-mark {
        display: inline-block;
        width: 16px;
        height: 16px;
        border: 1px solid #111;
        margin-right: 6px;
        text-align: center;
        line-height: 14px;
        font-size: 11px;
        font-weight: 700;
      }

      .enrollment-ready-preview .result-underline.lrn-underline { min-width: 300px; }
      .enrollment-ready-preview .result-underline.firstname-underline { min-width: 400px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.nickname-underline { min-width: 300px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.middlename-underline { min-width: 385px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.lastname-underline { min-width: 400px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.address-underline { min-width: 810px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.birthdate-underline { min-width: 400px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.birthplace-underline { min-width: 800px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.age-underline { min-width: 70px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.gender-underline { min-width: 100px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.lastschoolattended-underline { min-width: 320px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.schoolyear-underline { min-width: 200px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.generalaverage-underline { min-width: 250px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.gradelevel-underline { min-width: 220px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.fourps-underline { min-width: 200px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.father-name-underline { min-width: 385px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.father-occupation-underline { min-width: 300px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.father-contact-underline { min-width: 418px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.mother-name-underline { min-width: 383px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.mother-occupation-underline { min-width: 300px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.mother-contact-underline { min-width: 420px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.guardian-name-underline { min-width: 363px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.guardian-occupation-underline { min-width: 300px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.guardian-relationship-underline { min-width: 390px; padding-right: 0; }
      .enrollment-ready-preview .result-underline.guardian-contact-underline { min-width: 300px; padding-right: 0; }

      .enrollment-ready-preview .signature-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-top: 20px;
      }

      .enrollment-ready-preview .signature-line {
        border-top: 1px solid #111;
        margin-top: 38px;
        padding-top: 6px;
        text-align: center;
        font-size: 12px;
        font-weight: 600;
      }

      @media (max-width: 991.98px) {
        .enrollment-ready-preview .form-header {
          grid-template-columns: 1fr;
          grid-template-areas:
            "logo"
            "main"
            "photo";
          gap: 10px;
        }

        .enrollment-ready-preview .logo-box,
        .enrollment-ready-preview .header-photo {
          margin-left: 0;
          margin-right: 0;
        }

        .enrollment-ready-preview .header-main {
          text-align: center;
        }

        .enrollment-ready-preview .line-row,
        .enrollment-ready-preview .signature-row {
          grid-template-columns: 1fr;
          gap: 10px;
        }

        .enrollment-ready-preview .filing-row {
          display: flex;
          justify-content: space-between;
          gap: 8px;
        }

        .enrollment-ready-preview .filing-date,
        .enrollment-ready-preview .filing-sy {
          grid-column: auto;
          margin-right: 0;
          transform: none;
        }

        .enrollment-ready-preview .filing-label {
          font-size: 13px;
        }

        .enrollment-ready-preview .checks {
          grid-template-columns: repeat(2, minmax(0, 1fr));
        }
      }

      @media (max-width: 575.98px) {
        .enrollment-ready-preview .print-paper {
          padding: 14px;
        }

        .enrollment-ready-preview .logo-box img {
          width: 96px;
          height: 96px;
        }

        .enrollment-ready-preview .photo-2x2 {
          width: 1.45in;
          height: 1.45in;
        }

        .enrollment-ready-preview .school-name {
          font-size: 24px;
          line-height: 1.15;
        }

        .enrollment-ready-preview .form-title {
          font-size: 17px;
        }

        .enrollment-ready-preview .form-subtitle {
          font-size: 12px;
        }

        .enrollment-ready-preview .checks {
          grid-template-columns: 1fr;
        }
      }

      @media print {
        @page {
          size: 8.5in 13in;
          margin: 1.27cm;
        }

        .enrollment-ready-preview .form-header {
          grid-template-columns: 126px 1fr 1.8in !important;
          grid-template-areas: "logo main photo" !important;
          gap: 16px !important;
          align-items: center !important;
          justify-items: center !important;
        }

        .enrollment-ready-preview .logo-box {
          margin-left: 160px !important;
        }

        .enrollment-ready-preview .header-photo {
          margin-right: 25px !important;
        }

        .enrollment-ready-preview .line-row {
          display: grid !important;
          grid-template-columns: 1fr 1fr !important;
          gap: 14px !important;
          margin-bottom: 6px !important;
        }

        .enrollment-ready-preview .signature-row {
          display: grid !important;
          grid-template-columns: 1fr 1fr !important;
          gap: 24px !important;
        }

        .enrollment-ready-preview .filing-row {
          display: grid !important;
          grid-template-columns: 126px 1fr 1.8in !important;
          align-items: center !important;
          gap: 12px !important;
        }

        .enrollment-ready-preview .filing-date {
          grid-column: 1 / 3 !important;
          justify-self: start !important;
        }

        .enrollment-ready-preview .filing-sy {
          grid-column: 3 !important;
          justify-self: end !important;
          margin-right: 0 !important;
          transform: translateX(470px) !important;
        }

        .enrollment-ready-preview .checks {
          grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
          gap: 8px !important;
          margin-bottom: 6px !important;
        }

        .enrollment-ready-preview .section-title {
          margin-top: 10px !important;
          margin-bottom: 6px !important;
        }

        .enrollment-ready-preview .check-item {
          padding: 4px 6px !important;
          line-height: 1.1 !important;
        }

        .enrollment-ready-preview .print-paper {
          box-shadow: none;
          border-radius: 0;
          padding: 14px;
        }

        .enrollment-ready-preview .signature-row,
        .enrollment-ready-preview .signature-line {
          page-break-inside: avoid;
          break-inside: avoid;
        }

        .enrollment-ready-preview .signature-row {
          margin-top: 100px !important;
          gap: 25px !important;
        }

        .enrollment-ready-preview .signature-line {
          margin-top: 25px !important;
          padding-top: 4px !important;
          font-size: 11px !important;
        }
      }
    </style>

    <div class="profile-hero mb-3">
      <div class="d-flex flex-wrap align-items-start gap-3">
        <div class="profile-hero-photo">
          <?php if ($photoFilename !== ''): ?>
            <img src="<?= base_url('admin/enrollment/photo/' . rawurlencode($photoFilename)) ?>" alt="Student Photo" />
          <?php else: ?>
            <i class="fas fa-user fa-2x text-white-50"></i>
          <?php endif; ?>
        </div>
        <div class="flex-grow-1">
          <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
            <div>
              <h5 class="mb-1 text-white"><?= esc(trim($fullName)) ?></h5>
              <div class="small text-white-50">Student identity card</div>
            </div>
            <span class="badge <?= esc($statusClass) ?> profile-pill"><?= esc($status) ?></span>
          </div>
          <div class="profile-hero-meta">
            <div>
              <span class="profile-hero-label">Student No / LRN</span>
              <div class="profile-hero-value"><?= esc((string) ($studentProfile['student_no'] ?? 'N/A')) ?> / <?= esc((string) ($studentProfile['lrn'] ?? 'N/A')) ?></div>
            </div>
            <div>
              <span class="profile-hero-label">Gender</span>
              <div class="profile-hero-value"><?= esc((string) ($studentProfile['gender'] ?? 'N/A')) ?></div>
            </div>
            <div>
              <span class="profile-hero-label">Email</span>
              <div class="profile-hero-value"><?= esc((string) ($studentProfile['account_email'] ?? 'N/A')) ?></div>
            </div>
            <div>
              <span class="profile-hero-label">Grade / Section</span>
              <div class="profile-hero-value"><?= esc((string) ($studentProfile['grade_name'] ?? 'N/A')) ?> - <?= esc((string) ($studentProfile['section_name'] ?? 'N/A')) ?></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <ul class="nav nav-tabs profile-tabs mb-3" role="tablist">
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
      <div class="tab-pane fade show active" id="studentTabProfile" role="tabpanel">
        <div class="row g-3">
          <div class="col-12">
            <div class="profile-card">
              <h6 class="fw-bold mb-3">Personal Information</h6>
              <div class="profile-grid">
                <div><span class="student-modal-label">First Name</span><div class="fw-semibold"><?= esc((string) ($studentProfile['first_name'] ?? 'N/A')) ?></div></div>
                <div><span class="student-modal-label">Middle Name</span><div class="fw-semibold"><?= esc((string) ($studentProfile['mid_name'] ?? 'N/A')) ?></div></div>
                <div><span class="student-modal-label">Last Name</span><div class="fw-semibold"><?= esc((string) ($studentProfile['last_name'] ?? 'N/A')) ?></div></div>
                <div><span class="student-modal-label">Address</span><div class="fw-semibold"><?= esc((string) ($studentProfile['address'] ?? 'N/A')) ?></div></div>
                <div><span class="student-modal-label">Birthdate</span><div class="fw-semibold"><?= esc((string) ($studentProfile['birth_date'] ?? 'N/A')) ?></div></div>
                <div><span class="student-modal-label">Birthplace</span><div class="fw-semibold"><?= esc((string) ($studentProfile['birth_place'] ?? 'N/A')) ?></div></div>
                <div><span class="student-modal-label">Age</span><div class="fw-semibold"><?= esc($ageText) ?></div></div>
                <div><span class="student-modal-label">Guardian Contact</span><div class="fw-semibold"><?= esc((string) ($studentProfile['guardian_contact'] ?? 'N/A')) ?></div></div>
              </div>
            </div>
          </div>

          <div class="col-12">
            <div class="profile-card">
              <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h6 class="fw-bold mb-0">Enrollment Form Preview</h6>
                <div class="d-flex gap-2">
                  <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#editStudentModal">
                    <i class="fas fa-edit me-1"></i>Edit
                  </button>
                  <button type="button" class="btn btn-outline-primary btn-sm" onclick="printEnrollmentProfileDialog();">
                    <i class="fas fa-print me-1"></i>Print
                  </button>
                  <button type="button" class="btn btn-primary btn-sm" onclick="printEnrollmentProfile();">
                    <i class="fas fa-file-pdf me-1"></i>Download PDF
                  </button>
                </div>
              </div>
              <?php if (! empty($enrollmentForm)): ?>
                <div class="enrollment-ready-preview">
                  <div class="print-paper">
                    <div class="form-header">
                      <div class="logo-box">
                        <img src="<?= esc($logoUrl) ?>" alt="School Logo" />
                      </div>
                      <div class="header-main">
                        <div class="school-name">The Lovelace Academy</div>
                        <div class="school-meta">
                          Parang, Calapan City Oriental Mindoro<br>
                          Contact Nos. 0949-3631-418 / 0977-7021-761<br>
                          Email: thelovelaceacademy@gmail.com
                        </div>
                        <div class="form-title">ENROLLMENT FORM</div>
                        <div class="form-subtitle">Talaan ng Pagpapatala</div>
                      </div>
                      <div class="header-photo">
                        <?php if ($enrollPhotoUrl !== ''): ?>
                          <img src="<?= esc($enrollPhotoUrl) ?>" alt="Student 2x2" class="photo-2x2" />
                        <?php else: ?>
                          <div class="photo-2x2 d-flex align-items-center justify-content-center text-muted"><i class="fas fa-user"></i></div>
                        <?php endif; ?>
                      </div>
                    </div>

                    <div class="line-row">
                      <div>
                        <div class="filing-row">
                          <span class="filing-date"><span class="filing-label">DATE OF FILLING:</span><span class="result-underline"><?= esc($dateOfFilling !== '' ? $dateOfFilling : '____________________') ?></span></span>
                          <span class="filing-sy"><span class="filing-label">For S.Y.:</span><span class="result-underline"><?= esc($schoolYearDisplay !== '' ? $schoolYearDisplay : '_________-________') ?></span></span>
                        </div>
                      </div>
                    </div>

                    <div class="section-title student-info-title">Student's Information</div>
                    <div class="line-row">
                      <div>
                        <div class="field no-line student-type-options">
                          <span class="student-type-item"><span class="student-type-box"><?= $isNew ? 'X' : '' ?></span>NEW STUDENT</span>
                          <span class="student-type-item"><span class="student-type-box"><?= $isOld ? 'X' : '' ?></span>OLD STUDENT</span>
                        </div>
                      </div>
                    </div>
                    <div class="line-row">
                      <div>
                        <div class="field no-line"><strong>LRN:</strong><span class="result-underline lrn-underline"><?= esc((string) ($studentProfile['lrn'] ?? '')) ?></span></div>
                      </div>
                    </div>
                    <div class="line-row">
                      <div>
                        <div class="field no-line"><strong>First Name:</strong><span class="result-underline firstname-underline"><?= esc((string) ($studentProfile['first_name'] ?? '')) ?></span></div>
                      </div>
                      <div>
                        <div class="field no-line"><strong>Nickname:</strong><span class="result-underline nickname-underline"><?= esc((string) ($enrollmentForm['nickname'] ?? '')) ?></span></div>
                      </div>
                    </div>
                    <div class="line-row">
                      <div>
                        <div class="field no-line"><strong>Middle Name:</strong><span class="result-underline middlename-underline"><?= esc((string) ($studentProfile['mid_name'] ?? '')) ?></span></div>
                      </div>
                    </div>
                    <div class="line-row">
                      <div>
                        <div class="field no-line"><strong>Last Name:</strong><span class="result-underline lastname-underline"><?= esc((string) ($studentProfile['last_name'] ?? '')) ?></span></div>
                      </div>
                    </div>
                    <div class="line-row">
                      <div>
                        <div class="field no-line inline-label-result"><strong>Address:</strong><span class="result-underline address-underline"><?= esc((string) ($studentProfile['address'] ?? '')) ?></span></div>
                      </div>
                    </div>
                    <div class="line-row">
                      <div>
                        <div class="field no-line inline-label-result"><strong>Birthdate:</strong><span class="result-underline birthdate-underline"><?= esc((string) ($studentProfile['birth_date'] ?? '')) ?></span></div>
                      </div>
                      <div>
                        <div class="field no-line"><strong>Age:</strong> <span class="result-underline age-underline"><?= esc($ageText) ?></span> &nbsp; <strong>Gender:</strong> <span class="result-underline gender-underline"><?= esc((string) ($studentProfile['gender'] ?? '')) ?></span></div>
                      </div>
                    </div>
                    <div class="line-row">
                      <div>
                        <div class="field no-line inline-label-result"><strong>Birthplace:</strong><span class="result-underline birthplace-underline"><?= esc((string) ($studentProfile['birth_place'] ?? '')) ?></span></div>
                      </div>
                    </div>
                    <div class="line-row">
                      <div>
                        <div class="field no-line inline-label-result"><strong>Last School Attended:</strong><span class="result-underline lastschoolattended-underline"><?= esc((string) ($enrollmentForm['last_school_attended'] ?? '')) ?></span></div>
                      </div>
                      <div>
                        <div class="field no-line inline-label-result"><strong>School Year:</strong><span class="result-underline schoolyear-underline"><?= esc((string) ($enrollmentForm['last_school_year'] ?? '')) ?></span></div>
                      </div>
                    </div>
                    <div class="line-row">
                      <div>
                        <div class="field no-line inline-label-result"><strong>General Average:</strong><span class="result-underline generalaverage-underline"><?= esc((string) ($studentProfile['general_average'] ?? '')) ?></span></div>
                      </div>
                    </div>
                    <div class="line-row">
                      <div>
                        <div class="field no-line inline-label-result"><strong>Grade Level to Enroll:</strong><span class="result-underline gradelevel-underline"><?= esc((string) ($studentProfile['grade_name'] ?? '')) ?></span></div>
                      </div>
                    </div>
                    <div class="line-row">
                      <div>
                        <div class="field no-line inline-label-result"><strong>4Ps Status:</strong><span class="result-underline fourps-underline"><?= esc((string) ($enrollmentForm['four_ps_member'] ?? '')) ?></span></div>
                      </div>
                    </div>

                    <div class="section-title student-info-title">Parents / Guardian Information</div>
                    <div class="line-row">
                      <div>
                        <div class="field no-line inline-label-result"><strong>Father Name:</strong><span class="result-underline father-name-underline"><?= esc((string) ($studentProfile['father_name'] ?? '')) ?></span></div>
                      </div>
                      <div>
                        <div class="field no-line inline-label-result"><strong>Occupation:</strong><span class="result-underline father-occupation-underline"><?= esc((string) ($enrollmentForm['father_occupation'] ?? '')) ?></span></div>
                      </div>
                    </div>
                    <div class="line-row">
                      <div>
                        <div class="field no-line inline-label-result"><strong>Contact:</strong><span class="result-underline father-contact-underline"><?= esc((string) ($studentProfile['father_contact'] ?? '')) ?></span></div>
                      </div>
                    </div>
                    <div class="line-row">
                      <div>
                        <div class="field no-line inline-label-result"><strong>Mother Name:</strong><span class="result-underline mother-name-underline"><?= esc((string) ($studentProfile['mother_name'] ?? '')) ?></span></div>
                      </div>
                      <div>
                        <div class="field no-line inline-label-result"><strong>Occupation:</strong><span class="result-underline mother-occupation-underline"><?= esc((string) ($enrollmentForm['mother_occupation'] ?? '')) ?></span></div>
                      </div>
                    </div>
                    <div class="line-row">
                      <div>
                        <div class="field no-line inline-label-result"><strong>Contact:</strong><span class="result-underline mother-contact-underline"><?= esc((string) ($studentProfile['mother_contact'] ?? '')) ?></span></div>
                      </div>
                    </div>
                    <br>
                    <div class="line-row">
                      <div>
                        <div class="field no-line inline-label-result"><strong>Guardian (if any):</strong><span class="result-underline guardian-name-underline"><?= esc((string) ($studentProfile['guardian_name'] ?? '')) ?></span></div>
                      </div>
                      <div>
                        <div class="field no-line inline-label-result"><strong>Occupation:</strong><span class="result-underline guardian-occupation-underline"><?= esc((string) ($enrollmentForm['guardian_occupation'] ?? '')) ?></span></div>
                      </div>
                    </div>
                    <div class="line-row">
                      <div>
                        <div class="field no-line inline-label-result"><strong>Relationship:</strong><span class="result-underline guardian-relationship-underline"><?= esc((string) ($studentProfile['relationship'] ?? '')) ?></span></div>
                      </div>
                      <div>
                        <div class="field no-line inline-label-result"><strong>Contact No.:</strong><span class="result-underline guardian-contact-underline"><?= esc((string) ($studentProfile['guardian_contact'] ?? '')) ?></span></div>
                      </div>
                    </div>

                    <div class="section-title student-info-title">Credentials Presented</div>
                    <div class="checks">
                      <div class="check-item"><span class="check-mark"><?= esc($checkMark($enrollmentForm['birth_certificate'] ?? 0)) ?></span>Birth Certificate</div>
                      <div class="check-item"><span class="check-mark"><?= esc($checkMark($enrollmentForm['municipal_birth_certificate'] ?? 0)) ?></span>Municipal Birth Certificate</div>
                      <div class="check-item"><span class="check-mark"><?= esc($checkMark($enrollmentForm['sf10'] ?? 0)) ?></span>SF10</div>
                      <div class="check-item"><span class="check-mark"><?= esc($checkMark($enrollmentForm['sf9'] ?? 0)) ?></span>SF9</div>
                      <div class="check-item"><span class="check-mark"><?= esc($checkMark($enrollmentForm['diploma'] ?? 0)) ?></span>Diploma</div>
                      <div class="check-item"><span class="check-mark"><?= esc($checkMark($enrollmentForm['good_moral'] ?? 0)) ?></span>Good Moral</div>
                      <div class="check-item"><span class="check-mark"><?= esc($checkMark($enrollmentForm['form_138'] ?? 0)) ?></span>Form 138</div>
                    </div>

                    <div class="section-title student-info-title">For Incoming Grade 1</div>
                    <div class="checks">
                      <div class="check-item"><span class="check-mark"><?= esc($checkMark($enrollmentForm['for_grade1_ecd'] ?? 0)) ?></span>ECD</div>
                      <div class="check-item"><span class="check-mark"><?= esc($checkMark($enrollmentForm['for_grade1_sf9'] ?? 0)) ?></span>SF9</div>
                      <div class="check-item"><span class="check-mark"><?= esc($checkMark($enrollmentForm['for_grade1_sf10'] ?? 0)) ?></span>SF10</div>
                      <div class="check-item"><span class="check-mark"><?= esc($checkMark($enrollmentForm['for_grade1_diploma'] ?? 0)) ?></span>Diploma</div>
                      <div class="check-item"><span class="check-mark"><?= esc($checkMark($enrollmentForm['for_grade1_birth_certificate'] ?? 0)) ?></span>Birth Certificate</div>
                    </div>

                    <div class="signature-row">
                      <div>
                        <div class="signature-line">Signature of Enrollee/Student over Printed Name</div>
                        <div class="signature-line">Assessed by: Assigned Teacher</div>
                      </div>
                      <div>
                        <div class="signature-line">Signature of Parent/Guardian over Printed Name</div>
                        <div class="signature-line">Approved by: School Principal</div>
                      </div>
                    </div>
                  </div>
                </div>
              <?php else: ?>
                <div class="text-muted">No enrollment form data available.</div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>

      <div class="tab-pane fade" id="studentTabAcademic" role="tabpanel">
        <div class="row g-3">
          <div class="col-12">
            <div class="profile-card">
              <h6 class="fw-bold mb-3">Academic Information</h6>
              <div class="profile-grid">
                <div><span class="student-modal-label">Grade Level</span><div class="fw-semibold"><?= esc((string) ($studentProfile['grade_name'] ?? 'N/A')) ?></div></div>
                <div><span class="student-modal-label">Section</span><div class="fw-semibold"><?= esc((string) ($studentProfile['section_name'] ?? 'N/A')) ?></div></div>
                <div><span class="student-modal-label">School Year</span><div class="fw-semibold"><?= esc((string) ($studentProfile['school_year'] ?? 'N/A')) ?></div></div>
                <div><span class="student-modal-label">Enrollment Date</span><div class="fw-semibold"><?= esc((string) ($studentProfile['enrollment_date'] ?? 'N/A')) ?></div></div>
                <div><span class="student-modal-label">Adviser / Class Teacher</span><div class="fw-semibold"><?= esc((string) ($studentProfile['assigned_teacher'] ?? 'Not assigned')) ?></div></div>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="profile-card">
              <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <h6 class="fw-bold mb-0">Subjects & Grades</h6>
                <div class="small text-muted">General Average: <strong><?= esc(number_format((float) ($studentProfile['general_average'] ?? 0), 2)) ?></strong></div>
              </div>
              <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                  <thead>
                    <tr>
                      <th>Subject Name</th>
                      <th>Teacher</th>
                      <th class="text-center">Grade</th>
                      <th class="text-center">Remarks</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (empty($subjectGrades)): ?>
                      <tr>
                        <td colspan="4" class="text-center text-muted py-3">No subject grades available.</td>
                      </tr>
                    <?php else: ?>
                      <?php foreach ($subjectGrades as $subjectGrade): ?>
                        <?php $remarks = (string) ($subjectGrade['remarks'] ?? 'N/A'); ?>
                        <tr>
                          <td><?= esc((string) ($subjectGrade['subject_name'] ?? 'N/A')) ?></td>
                          <td><?= esc((string) ($subjectGrade['teacher_name'] ?? 'Not assigned')) ?></td>
                          <td class="text-center"><?= esc(number_format((float) ($subjectGrade['grade'] ?? 0), 2)) ?></td>
                          <td class="text-center">
                            <span class="badge <?= $remarks === 'Passed' ? 'bg-success' : 'bg-danger' ?>"><?= esc($remarks) ?></span>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
              <div class="mt-2 small">
                Honors: <strong><?= esc(trim((string) ($studentProfile['honors'] ?? '')) !== '' ? (string) $studentProfile['honors'] : 'None') ?></strong>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="tab-pane fade" id="studentTabAttendance" role="tabpanel">
        <div class="row g-3">
          <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Total Present</div><div class="profile-stat-value"><?= (int) ($attendance['present'] ?? 0) ?></div></div></div>
          <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Total Absent</div><div class="profile-stat-value"><?= (int) ($attendance['absent'] ?? 0) ?></div></div></div>
          <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Late Count</div><div class="profile-stat-value"><?= (int) ($attendance['late'] ?? 0) ?></div></div></div>
          <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Attendance %</div><div class="profile-stat-value"><?= esc(number_format((float) ($attendance['attendance_percentage'] ?? 0), 2)) ?>%</div></div></div>
        </div>
      </div>

      <div class="tab-pane fade" id="studentTabPayments" role="tabpanel">
        <div class="row g-3">
          <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Total Fees</div><div class="profile-stat-value">P<?= esc($formatMoney($payments['total_fees'] ?? 0)) ?></div></div></div>
          <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Paid Amount</div><div class="profile-stat-value">P<?= esc($formatMoney($payments['paid_amount'] ?? 0)) ?></div></div></div>
          <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Remaining Balance</div><div class="profile-stat-value">P<?= esc($formatMoney($payments['remaining_balance'] ?? 0)) ?></div></div></div>
          <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Payment Status</div><div class="profile-stat-value fs-6"><?= esc((string) ($payments['payment_status'] ?? 'Not available')) ?></div></div></div>
        </div>
      </div>

      <div class="tab-pane fade" id="studentTabDocuments" role="tabpanel">
        <div class="profile-card">
          <h6 class="fw-bold mb-2">Enrollment Requirements</h6>
          <ul class="doc-list">
            <li><span>Birth Certificate</span><span class="<?= ! empty($documents['birth_certificate']) ? 'doc-status-ok' : 'doc-status-missing' ?>"><?= ! empty($documents['birth_certificate']) ? '✔' : '❌' ?></span></li>
            <li><span>Report Card</span><span class="<?= ! empty($documents['report_card']) ? 'doc-status-ok' : 'doc-status-missing' ?>"><?= ! empty($documents['report_card']) ? '✔' : '❌' ?></span></li>
            <li><span>Good Moral</span><span class="<?= ! empty($documents['good_moral']) ? 'doc-status-ok' : 'doc-status-missing' ?>"><?= ! empty($documents['good_moral']) ? '✔' : '❌' ?></span></li>
            <li><span>ID Picture</span><span class="<?= ! empty($documents['id_picture']) ? 'doc-status-ok' : 'doc-status-missing' ?>"><?= ! empty($documents['id_picture']) ? '✔' : '❌' ?></span></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade profile-edit-modal" id="editStudentModal" tabindex="-1" aria-labelledby="editStudentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <form action="<?= base_url('admin/student-management/update/' . (int) ($studentProfile['student_id'] ?? 0)) ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-header">
          <h5 class="modal-title" id="editStudentModalLabel"><i class="fas fa-user-edit me-2"></i>Edit Student Profile</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-3">
              <label class="form-label">Student No</label>
              <input type="text" name="student_no" class="form-control" value="<?= esc($formValue('student_no', $studentProfile['student_no'] ?? '')) ?>" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="<?= esc($formValue('email', $studentProfile['account_email'] ?? '')) ?>" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Status</label>
              <select name="status" class="form-select" required>
                <option value="Active" <?= $formValue('status', $studentProfile['status'] ?? '') === 'Active' ? 'selected' : '' ?>>Active</option>
                <option value="Inactive" <?= $formValue('status', $studentProfile['status'] ?? '') === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                <option value="Graduated" <?= $formValue('status', $studentProfile['status'] ?? '') === 'Graduated' ? 'selected' : '' ?>>Graduated</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Contact Number</label>
              <input type="text" name="contact_number" class="form-control" value="<?= esc($formValue('contact_number', $studentProfile['guardian_contact'] ?? '')) ?>">
            </div>

            <div class="col-md-6">
              <label class="form-label">Current Photo</label>
              <div class="d-flex align-items-center gap-3">
                <?php if ($enrollPhotoUrl !== ''): ?>
                  <img src="<?= esc($enrollPhotoUrl) ?>" alt="Current Student Photo" style="width: 72px; height: 72px; object-fit: cover; border-radius: 8px; border: 1px solid #dee2e6;">
                <?php else: ?>
                  <div class="d-inline-flex align-items-center justify-content-center text-muted" style="width: 72px; height: 72px; border: 1px dashed #ced4da; border-radius: 8px;">
                    <i class="fas fa-user"></i>
                  </div>
                <?php endif; ?>
                <div class="small text-muted">Upload a new image only if you want to replace the current photo.</div>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Upload New Photo</label>
              <input type="file" name="student_photo" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/*">
              <div class="form-text">Accepted formats: JPG, JPEG, PNG, WEBP</div>
            </div>

            <div class="col-12 mt-2">
              <h6 class="fw-bold mb-2">Student's Information</h6>
            </div>

            <div class="col-md-3">
              <label class="form-label">Student Type</label>
              <select name="student_type" class="form-select">
                <option value="">Select</option>
                <option value="New" <?= strtolower($formValue('student_type', $enrollmentForm['student_type'] ?? '')) === 'new' ? 'selected' : '' ?>>New Student</option>
                <option value="Old" <?= strtolower($formValue('student_type', $enrollmentForm['student_type'] ?? '')) === 'old' ? 'selected' : '' ?>>Old Student</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">LRN</label>
              <input type="text" name="lrn" class="form-control" value="<?= esc($formValue('lrn', $studentProfile['lrn'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Nickname</label>
              <input type="text" name="nickname" class="form-control" value="<?= esc($formValue('nickname', $enrollmentForm['nickname'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Religion</label>
              <input type="text" name="religion" class="form-control" value="<?= esc($formValue('religion', $enrollmentForm['religion'] ?? '')) ?>">
            </div>

            <div class="col-md-4">
              <label class="form-label">First Name</label>
              <input type="text" name="first_name" class="form-control" value="<?= esc($formValue('first_name', $studentProfile['first_name'] ?? '')) ?>" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Middle Name</label>
              <input type="text" name="middle_name" class="form-control" value="<?= esc($formValue('middle_name', $studentProfile['mid_name'] ?? '')) ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">Last Name</label>
              <input type="text" name="last_name" class="form-control" value="<?= esc($formValue('last_name', $studentProfile['last_name'] ?? '')) ?>" required>
            </div>

            <div class="col-md-3">
              <label class="form-label">Birth Date</label>
              <input type="date" name="birth_date" class="form-control" value="<?= esc($formValue('birth_date', $studentProfile['birth_date'] ?? '')) ?>" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Birth Place</label>
              <input type="text" name="birth_place" class="form-control" value="<?= esc($formValue('birth_place', $studentProfile['birth_place'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Gender</label>
              <select name="gender" class="form-select" required>
                <option value="">Select</option>
                <option value="Male" <?= $formValue('gender', $studentProfile['gender'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= $formValue('gender', $studentProfile['gender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">4Ps Status</label>
              <select name="four_ps_member" class="form-select">
                <option value="">Select</option>
                <option value="Yes" <?= $formValue('four_ps_member', $enrollmentForm['four_ps_member'] ?? '') === 'Yes' ? 'selected' : '' ?>>Yes</option>
                <option value="No" <?= $formValue('four_ps_member', $enrollmentForm['four_ps_member'] ?? '') === 'No' ? 'selected' : '' ?>>No</option>
              </select>
            </div>

            <div class="col-md-8">
              <label class="form-label">Address</label>
              <input type="text" name="address" class="form-control" value="<?= esc($formValue('address', $studentProfile['address'] ?? '')) ?>" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Grade Level to Enroll</label>
              <select name="grade_level_to_enroll" class="form-select">
                <option value="">Select grade level</option>
                <?php foreach ($gradeLevels as $gradeLevel): ?>
                  <option value="<?= esc((string) ($gradeLevel['grade_level_id'] ?? '')) ?>" <?= $formValue('grade_level_to_enroll', $enrollmentForm['grade_level_to_enroll'] ?? '') == (string) ($gradeLevel['grade_level_id'] ?? '') ? 'selected' : '' ?>>
                    <?= esc((string) ($gradeLevel['grade_name'] ?? '')) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label">Last School Attended</label>
              <input type="text" name="last_school_attended" class="form-control" value="<?= esc($formValue('last_school_attended', $enrollmentForm['last_school_attended'] ?? '')) ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">Last School Year</label>
              <input type="text" name="last_school_year" class="form-control" value="<?= esc($formValue('last_school_year', $enrollmentForm['last_school_year'] ?? '')) ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">General Average</label>
              <input type="text" name="general_average" class="form-control" value="<?= esc($formValue('general_average', $studentProfile['general_average'] ?? '')) ?>">
            </div>

            <div class="col-md-4">
              <label class="form-label">Grade Level</label>
              <select name="grade_level_id" class="form-select" id="editGradeLevel" required>
                <option value="">Select grade level</option>
                <?php foreach ($gradeLevels as $gradeLevel): ?>
                  <option value="<?= esc((string) ($gradeLevel['grade_level_id'] ?? '')) ?>" <?= $formValue('grade_level_id', $studentProfile['grade_level_id'] ?? '') == (string) ($gradeLevel['grade_level_id'] ?? '') ? 'selected' : '' ?>>
                    <?= esc((string) ($gradeLevel['grade_name'] ?? '')) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Section</label>
              <select name="section_id" class="form-select" id="editSection" required>
                <option value="">Select section</option>
                <?php foreach ($sections as $section): ?>
                  <option value="<?= esc((string) ($section['section_id'] ?? '')) ?>" data-grade-level-id="<?= esc((string) ($section['grade_level_id'] ?? '')) ?>" <?= $formValue('section_id', $studentProfile['section_id'] ?? '') == (string) ($section['section_id'] ?? '') ? 'selected' : '' ?>>
                    <?= esc((string) ($section['grade_name'] ?? '') . ' - ' . (string) ($section['section_name'] ?? '')) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-12 mt-2">
              <h6 class="fw-bold mb-2">Parents / Guardian Information</h6>
            </div>

            <div class="col-md-4">
              <label class="form-label">Father Name</label>
              <input type="text" name="father_name" class="form-control" value="<?= esc($formValue('father_name', $studentProfile['father_name'] ?? '')) ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">Father Occupation</label>
              <input type="text" name="father_occupation" class="form-control" value="<?= esc($formValue('father_occupation', $enrollmentForm['father_occupation'] ?? '')) ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">Father Contact</label>
              <input type="text" name="father_contact" class="form-control" value="<?= esc($formValue('father_contact', $studentProfile['father_contact'] ?? '')) ?>">
            </div>

            <div class="col-md-4">
              <label class="form-label">Mother Name</label>
              <input type="text" name="mother_name" class="form-control" value="<?= esc($formValue('mother_name', $studentProfile['mother_name'] ?? '')) ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">Mother Occupation</label>
              <input type="text" name="mother_occupation" class="form-control" value="<?= esc($formValue('mother_occupation', $enrollmentForm['mother_occupation'] ?? '')) ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">Mother Contact</label>
              <input type="text" name="mother_contact" class="form-control" value="<?= esc($formValue('mother_contact', $studentProfile['mother_contact'] ?? '')) ?>">
            </div>

            <div class="col-md-4">
              <label class="form-label">Guardian Name</label>
              <input type="text" name="guardian_name" class="form-control" value="<?= esc($formValue('guardian_name', $studentProfile['guardian_name'] ?? '')) ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">Guardian Occupation</label>
              <input type="text" name="guardian_occupation" class="form-control" value="<?= esc($formValue('guardian_occupation', $enrollmentForm['guardian_occupation'] ?? '')) ?>">
            </div>
            <div class="col-md-2">
              <label class="form-label">Relationship</label>
              <input type="text" name="relationship" class="form-control" value="<?= esc($formValue('relationship', $studentProfile['relationship'] ?? '')) ?>">
            </div>
            <div class="col-md-2">
              <label class="form-label">Guardian Contact</label>
              <input type="text" name="guardian_contact" class="form-control" value="<?= esc($formValue('guardian_contact', $studentProfile['guardian_contact'] ?? '')) ?>">
            </div>

            <div class="col-12 mt-2">
              <h6 class="fw-bold mb-2">Credentials Presented</h6>
            </div>

            <div class="col-md-4 form-check ms-2">
              <input class="form-check-input" type="checkbox" name="birth_certificate" id="edit_birth_certificate" value="1" <?= $formChecked('birth_certificate', ! empty($enrollmentForm['birth_certificate'])) ? 'checked' : '' ?>>
              <label class="form-check-label" for="edit_birth_certificate">Birth Certificate</label>
            </div>
            <div class="col-md-4 form-check ms-2">
              <input class="form-check-input" type="checkbox" name="municipal_birth_certificate" id="edit_municipal_birth_certificate" value="1" <?= $formChecked('municipal_birth_certificate', ! empty($enrollmentForm['municipal_birth_certificate'])) ? 'checked' : '' ?>>
              <label class="form-check-label" for="edit_municipal_birth_certificate">Municipal Birth Certificate</label>
            </div>
            <div class="col-md-3 form-check ms-2">
              <input class="form-check-input" type="checkbox" name="sf10" id="edit_sf10" value="1" <?= $formChecked('sf10', ! empty($enrollmentForm['sf10'])) ? 'checked' : '' ?>>
              <label class="form-check-label" for="edit_sf10">SF10</label>
            </div>
            <div class="col-md-3 form-check ms-2">
              <input class="form-check-input" type="checkbox" name="sf9" id="edit_sf9" value="1" <?= $formChecked('sf9', ! empty($enrollmentForm['sf9'])) ? 'checked' : '' ?>>
              <label class="form-check-label" for="edit_sf9">SF9</label>
            </div>
            <div class="col-md-3 form-check ms-2">
              <input class="form-check-input" type="checkbox" name="diploma" id="edit_diploma" value="1" <?= $formChecked('diploma', ! empty($enrollmentForm['diploma'])) ? 'checked' : '' ?>>
              <label class="form-check-label" for="edit_diploma">Diploma</label>
            </div>
            <div class="col-md-3 form-check ms-2">
              <input class="form-check-input" type="checkbox" name="good_moral" id="edit_good_moral" value="1" <?= $formChecked('good_moral', ! empty($enrollmentForm['good_moral'])) ? 'checked' : '' ?>>
              <label class="form-check-label" for="edit_good_moral">Good Moral</label>
            </div>
            <div class="col-md-3 form-check ms-2">
              <input class="form-check-input" type="checkbox" name="form_138" id="edit_form_138" value="1" <?= $formChecked('form_138', ! empty($enrollmentForm['form_138'])) ? 'checked' : '' ?>>
              <label class="form-check-label" for="edit_form_138">Form 138</label>
            </div>

            <div class="col-12 mt-2">
              <h6 class="fw-bold mb-2">For Incoming Grade 1</h6>
            </div>

            <div class="col-md-3 form-check ms-2">
              <input class="form-check-input" type="checkbox" name="for_grade1_ecd" id="edit_for_grade1_ecd" value="1" <?= $formChecked('for_grade1_ecd', ! empty($enrollmentForm['for_grade1_ecd'])) ? 'checked' : '' ?>>
              <label class="form-check-label" for="edit_for_grade1_ecd">ECD</label>
            </div>
            <div class="col-md-3 form-check ms-2">
              <input class="form-check-input" type="checkbox" name="for_grade1_sf9" id="edit_for_grade1_sf9" value="1" <?= $formChecked('for_grade1_sf9', ! empty($enrollmentForm['for_grade1_sf9'])) ? 'checked' : '' ?>>
              <label class="form-check-label" for="edit_for_grade1_sf9">SF9</label>
            </div>
            <div class="col-md-3 form-check ms-2">
              <input class="form-check-input" type="checkbox" name="for_grade1_sf10" id="edit_for_grade1_sf10" value="1" <?= $formChecked('for_grade1_sf10', ! empty($enrollmentForm['for_grade1_sf10'])) ? 'checked' : '' ?>>
              <label class="form-check-label" for="edit_for_grade1_sf10">SF10</label>
            </div>
            <div class="col-md-3 form-check ms-2">
              <input class="form-check-input" type="checkbox" name="for_grade1_diploma" id="edit_for_grade1_diploma" value="1" <?= $formChecked('for_grade1_diploma', ! empty($enrollmentForm['for_grade1_diploma'])) ? 'checked' : '' ?>>
              <label class="form-check-label" for="edit_for_grade1_diploma">Diploma</label>
            </div>
            <div class="col-md-4 form-check ms-2">
              <input class="form-check-input" type="checkbox" name="for_grade1_birth_certificate" id="edit_for_grade1_birth_certificate" value="1" <?= $formChecked('for_grade1_birth_certificate', ! empty($enrollmentForm['for_grade1_birth_certificate'])) ? 'checked' : '' ?>>
              <label class="form-check-label" for="edit_for_grade1_birth_certificate">Birth Certificate</label>
            </div>
            <div class="col-md-8">
              <label class="form-label">Remarks</label>
              <textarea name="remarks" class="form-control" rows="2"><?= esc($formValue('remarks', $enrollmentForm['remarks'] ?? '')) ?></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  (function () {
    const gradeSelect = document.getElementById('editGradeLevel');
    const sectionSelect = document.getElementById('editSection');
    const modalElement = document.getElementById('editStudentModal');

    if (!gradeSelect || !sectionSelect || !modalElement) {
      return;
    }

    function syncSectionsByGrade() {
      const selectedGrade = gradeSelect.value;
      const sectionOptions = sectionSelect.querySelectorAll('option[data-grade-level-id]');

      sectionOptions.forEach((option) => {
        const matches = selectedGrade === '' || option.getAttribute('data-grade-level-id') === selectedGrade;
        option.hidden = !matches;
        option.disabled = !matches;
      });

      if (sectionSelect.selectedOptions.length > 0 && sectionSelect.selectedOptions[0].disabled) {
        sectionSelect.value = '';
      }
    }

    gradeSelect.addEventListener('change', syncSectionsByGrade);
    modalElement.addEventListener('shown.bs.modal', syncSectionsByGrade);
    syncSectionsByGrade();

    <?php if (old('student_no') !== null): ?>
      const editModal = new bootstrap.Modal(modalElement);
      editModal.show();
    <?php endif; ?>
  })();

  async function ensureHtml2PdfLoaded() {
    if (window.html2pdf) {
      return;
    }

    await new Promise((resolve, reject) => {
      const script = document.createElement('script');
      script.src = 'https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js';
      script.onload = resolve;
      script.onerror = reject;
      document.head.appendChild(script);
    });
  }

  async function printEnrollmentProfile() {
    const source = getEnrollmentRenderSource();

    if (!source) {
      return;
    }

    try {
      await ensureHtml2PdfLoaded();

      const pdfWrapper = source.printWrapper.cloneNode(true);
      const downloadOnlyStyle = document.createElement('style');
      downloadOnlyStyle.textContent = `
        .print-paper { font-size: 11px !important; }
        .school-name { font-size: 26px !important; }
        .school-meta { font-size: 10px !important; line-height: 1.2 !important; }
        .form-title { font-size: 17px !important; }
        .form-subtitle { font-size: 11px !important; }
        .section-title { font-size: 14px !important; }
        .field, .result-underline, .check-item { font-size: 11px !important; }
        .logo-box img { width: 108px !important; height: 108px !important; }
        .photo-2x2 { width: 1.55in !important; height: 1.55in !important; }
      `;
      pdfWrapper.prepend(downloadOnlyStyle);

      const studentNo = '<?= esc((string) ($studentProfile['student_no'] ?? 'student')) ?>';
      const fileName = `enrollment-form-${studentNo}.pdf`;

      await window.html2pdf()
        .set({
          margin: [0.5, 0.5, 0.5, 0.5],
          filename: fileName,
          image: { type: 'jpeg', quality: 0.98 },
          html2canvas: { scale: 2, useCORS: true, backgroundColor: '#ffffff' },
          jsPDF: { unit: 'in', format: [8.5, 13], orientation: 'portrait' },
          pagebreak: { mode: ['css', 'legacy'] },
        })
        .from(pdfWrapper)
        .save();
    } catch (error) {
      console.error('Unable to download PDF:', error);
      alert('Unable to download PDF right now. Please try again.');
    }
  }

  function printEnrollmentProfileDialog() {
    const source = getEnrollmentRenderSource();

    if (!source) {
      window.print();
      return;
    }

    const printWindow = window.open('', '_blank', 'width=1024,height=900');

    if (!printWindow) {
      window.print();
      return;
    }

    printWindow.document.open();
    printWindow.document.write(source.printHtml);
    printWindow.document.close();

    printWindow.focus();
    printWindow.onload = function () {
      printWindow.print();
    };
  }

  function getEnrollmentRenderSource() {
    const printContent = document.querySelector('#studentTabProfile .enrollment-ready-preview .print-paper');
    const styleNode = document.getElementById('profile-enrollment-print-styles');

    if (!printContent || !styleNode) {
      return null;
    }

    const printClone = printContent.cloneNode(true);
    const printWrapper = document.createElement('div');
    printWrapper.className = 'enrollment-ready-preview';
    printWrapper.style.background = '#ffffff';
    printWrapper.style.padding = '0';
    printWrapper.style.margin = '0';
    printWrapper.appendChild(printClone);

    const readyLikeStyles = styleNode.innerHTML.replaceAll('.enrollment-ready-preview ', '');
    const pdfPrintParityStyles = `
      .logo-box { margin-left: 10px !important; }
      .header-photo { margin-right: 25px !important; }
      .form-header {
        grid-template-columns: 126px 1fr 1.8in !important;
        grid-template-areas: "logo main photo" !important;
        gap: 16px !important;
        align-items: center !important;
        justify-items: center !important;
      }
      .line-row {
        display: grid !important;
        grid-template-columns: 1fr 1fr !important;
        gap: 14px !important;
        margin-bottom: 6px !important;
      }
      .filing-row {
        display: grid !important;
        grid-template-columns: 126px 1fr 1.8in !important;
        align-items: center !important;
        gap: 12px !important;
      }
      .filing-date {
        grid-column: 1 / 3 !important;
        justify-self: start !important;
      }
      .filing-sy {
        grid-column: 3 !important;
        justify-self: end !important;
        margin-right: 0 !important;
        transform: translateX(470px) !important;
      }
      .checks {
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
        gap: 8px !important;
        margin-bottom: 6px !important;
      }
      .section-title {
        margin-top: 10px !important;
        margin-bottom: 6px !important;
      }
      .check-item {
        padding: 4px 6px !important;
        line-height: 1.1 !important;
      }
      .signature-row,
      .signature-line {
        page-break-inside: avoid !important;
        break-inside: avoid !important;
      }
      .signature-row {
        display: grid !important;
        grid-template-columns: 1fr 1fr !important;
        gap: 25px !important;
        margin-top: 100px !important;
      }
      .signature-line {
        margin-top: 25px !important;
        padding-top: 4px !important;
        font-size: 11px !important;
      }
      .print-paper {
        box-shadow: none !important;
        border-radius: 0 !important;
        padding: 14px !important;
      }
    `;
    const mergedStyles = `${readyLikeStyles}\n${pdfPrintParityStyles}`;
    const styleTag = document.createElement('style');
    styleTag.textContent = mergedStyles;
    printWrapper.prepend(styleTag);

    const printHtml = `<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    @page { size: 8.5in 13in; margin: 1.27cm; }
    html, body { margin: 0; padding: 0; width: 100%; }
    body { background: #fff; }
    ${mergedStyles}
    .print-paper { box-shadow: none !important; border-radius: 0 !important; padding: 0 !important; margin: 0 !important; width: 100% !important; }
  </style>
</head>
<body>
  ${printWrapper.outerHTML}
</body>
</html>`;

    return { printWrapper, printHtml };
  }
</script>


