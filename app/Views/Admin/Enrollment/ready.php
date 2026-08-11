<?php
$record = $record ?? [];
$guardianAccounts = $guardianAccounts ?? [];

$firstName = trim((string) ($record['first_name'] ?? ''));
$middleName = trim((string) ($record['mid_name'] ?? ''));
$lastName = trim((string) ($record['last_name'] ?? ''));
$birthDate = trim((string) ($record['birth_date'] ?? ''));
$dateOfFilling = trim((string) ($record['enrollment_date'] ?? ''));
$schoolYearDisplay = trim((string) ($record['school_year'] ?? ''));

$age = '';
if ($birthDate !== '') {
    try {
        $age = (string) date_diff(date_create($birthDate), date_create('today'))->y;
    } catch (Throwable $e) {
        $age = '';
    }
}

$photoPath = (string) ($record['photo'] ?? '');
$normalizedPhotoPath = ltrim(str_replace('\\', '/', $photoPath), '/');
$photoUrl = '';

if ($normalizedPhotoPath !== '') {
  if (str_starts_with($normalizedPhotoPath, 'writable/uploads/students/')) {
    $photoUrl = base_url('admin/enrollment/photo/' . rawurlencode(basename($normalizedPhotoPath)));
  } else {
    $photoUrl = base_url($normalizedPhotoPath);
  }
}
$logoUrl = base_url('assets/img/623381410_1468931061469393_6590592323862709608_n.jpg');

$isOld = strtolower((string) ($record['student_type'] ?? '')) === 'old';
$isNew = strtolower((string) ($record['student_type'] ?? '')) !== 'old';

$checkMark = static function (mixed $value): string {
  if (is_bool($value)) {
    return $value ? 'X' : '';
  }

  $normalized = strtolower(trim((string) $value));

  return in_array($normalized, ['1', 'true', 'yes', 'on', 'checked', 'x'], true) ? 'X' : '';
};
?>

<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 print-toolbar">
      <div>
        <h3 class="fw-bold mb-1">Enrollment Form Preview</h3>
        <p class="text-muted mb-0">Phase 3: Review and print the enrollment form from earlier phases.</p>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <a href="<?= base_url('admin/enrollment') ?>" class="btn btn-outline-secondary">Back to Enrollment Form</a>
        <a href="<?= base_url('admin/enrollment?sibling_of=' . esc((string) ($record['enrollment_id'] ?? ''))) ?>"
           class="btn btn-outline-success">
          <i class="fas fa-user-plus me-1"></i>Enroll Another Child (Same Parent)
        </a>
        <button type="button" class="btn btn-primary" onclick="printEnrollment();">Print / Save as PDF</button>
      </div>
    </div>

    <style id="ready-print-styles">
      .print-paper {
        font-family: "Arial", "Helvetica", sans-serif;
      }

      .school-name,
      .form-title,
      .section-title {
        font-family: "Georgia", "Times New Roman", serif;
      }

      .print-paper {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 10px 24px rgba(2, 48, 71, 0.12);
        padding: 20px;
      }

      .form-header {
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

      .logo-box {
        grid-area: logo;
        margin-left: 250px;
      }

      .header-main {
        grid-area: main;
        text-align: center;
      }

      .header-photo {
        grid-area: photo;
        margin-right: 25px;
      }

      .logo-box img {
        width: 126px;
        height: 126px;
        object-fit: cover;
        border-radius: 50%;
        border: 1px solid #cbd5e1;
      }

      .photo-2x2 {
        width: 1.8in;
        height: 1.8in;
        object-fit: cover;
        border: 1px solid #111;
        background: #f8f9fa;
      }

      .school-name {
        font-size: 30px;
        font-weight: 800;
        letter-spacing: 0.5px;
      }

      .school-meta {
        font-size: 12px;
        line-height: 1.4;
        color: #334155;
      }

      .form-title {
        margin-top: 8px;
        font-size: 20px;
        font-weight: 700;
      }

      .form-subtitle {
        margin-top: 2px;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.2px;
      }

      .line-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-bottom: 8px;
      }

      .field {
        border-bottom: 1px solid #111;
        min-height: 24px;
        padding: 2px 4px;
        font-size: 13px;
        word-break: break-word;
      }

      .field.no-line {
        border-bottom: none;
      }

      .field.no-line.inline-label-result {
        display: flex;
        align-items: baseline;
        gap: 6px;
        flex-wrap: nowrap;
      }

      .field.no-line.inline-label-result strong {
        white-space: nowrap;
      }

      .student-type-options {
        display: flex;
        align-items: center;
        gap: 54px;
      }

      .student-type-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
      }

      .student-type-box {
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

      .filing-row {
        display: grid;
        grid-template-columns: 126px 1fr 1.8in;
        align-items: center;
        gap: 12px;
        min-height: 24px;
        padding: 2px 4px;
        font-size: 13px;
        word-break: break-word;
      }

      .filing-date {
        grid-column: 1 / 3;
        justify-self: start;
        white-space: nowrap;
      }

      .filing-sy {
        grid-column: 3;
        justify-self: end;    
        white-space: nowrap;
        margin-right: 0;
        transform: translateX(470px);
      }

      .filing-label {
        font-weight: 700;
        font-size: 16px;
      }

      .filing-sy .result-underline {
        min-width: 0;
        margin-left: 0;
      }

      .result-underline {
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

      .result-underline.lrn-underline {
        min-width: 300px;
        padding-right: 0;
      }

      .result-underline.firstname-underline {
        min-width: 400px;
        padding-right: 0;
      }

      .result-underline.nickname-underline {
        min-width: 300px;
        padding-right: 0;
      }

      .result-underline.middlename-underline {
        min-width: 385px;
        padding-right: 0;
      }

      .result-underline.lastname-underline {
        min-width: 400px;
        padding-right: 0;
      }

      .result-underline.address-underline {
        min-width: 810px;
        padding-right: 0;
      }

      .result-underline.birthdate-underline {
        min-width: 400px;
        padding-right: 0;
      }

      .result-underline.birthplace-underline {
        min-width: 800px;
        padding-right: 0;
      }

      .result-underline.age-underline {
        min-width: 70px;
        padding-right: 0;
      }

      .result-underline.gender-underline {
        min-width: 100px;
        padding-right: 0;
      }

      .result-underline.religion-underline {
        min-width: 180px;
        padding-right: 0;
      }
      .result-underline.lastschoolattended-underline {
        min-width: 320px;
        padding-right: 0;
      }

      .result-underline.schoolyear-underline {
        min-width: 200px;
        padding-right: 0;
      }

      .result-underline.generalaverage-underline {
        min-width: 250px;
        padding-right: 0;
      }

      .result-underline.gradelevel-underline {
        min-width: 220px;
        padding-right: 0;
      }

      .result-underline.fourps-underline {
        min-width: 200px;
        padding-right: 0;
      }

      .result-underline.father-name-underline {
        min-width: 385px;
        padding-right: 0;
      }

      .result-underline.father-occupation-underline {
        min-width: 300px;
        padding-right: 0;
      }

      .result-underline.father-contact-underline {
        min-width: 418px;
        padding-right: 0;
      }

      .result-underline.mother-name-underline {
        min-width: 383px;
        padding-right: 0;
      }

      .result-underline.mother-occupation-underline {
        min-width: 300px;
        padding-right: 0;
      }

      .result-underline.mother-contact-underline {
        min-width: 420px;
        padding-right: 0;
      }

      .result-underline.guardian-name-underline {
        min-width: 363px;
        padding-right: 0;
      }

      .result-underline.guardian-occupation-underline {
        min-width: 300px;
        padding-right: 0;
      }

      .result-underline.guardian-relationship-underline {
        min-width: 390px;
        padding-right: 0;
      }

      .result-underline.guardian-contact-underline {
        min-width: 300px;
        padding-right: 0;
      }

      .field-label {
        font-family: "Georgia", "Times New Roman", serif;
        font-size: 13px;
        letter-spacing: 0.2px;
        color: #111;
        margin-bottom: 2px;
        font-weight: 700;
      }

      .section-title {
        margin-top: 14px;
        font-size: 15px;
        font-weight: 700;
        border-bottom: none;
        padding-bottom: 4px;
        margin-bottom: 8px;
      }

      .student-info-title {
        font-size: 18px;
      }

      .checks {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        margin-bottom: 8px;
      }

      .check-item {
        border: none;
        border-radius: 8px;
        padding: 6px 8px;
        font-family: "Arial", "Helvetica", sans-serif;
        font-size: 13px;
        font-weight: 600;
      }

      .check-mark {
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

      .signature-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-top: 20px;
      }

      .signature-line {
        border-top: 1px solid #111;
        margin-top: 38px;
        padding-top: 6px;
        text-align: center;
        font-size: 12px;
        font-weight: 600;
      }

      .account-preview {
        margin-top: 16px;
        border: 1px solid #d7dee6;
        border-left: 4px solid #0d6efd;
        border-radius: 10px;
        padding: 10px;
        background: #f8fbff;
      }

      .account-title {
        margin-top: 20px;
        margin-bottom: 10px;
        font-family: "Georgia", "Times New Roman", serif;
        font-size: 16px;
        font-weight: 700;
        color: #111;
      }

      .account-label {
        font-size: 12px;
        color: #64748b;
      }

      .account-value {
        font-size: 14px;
        font-weight: 600;
      }

      @media (max-width: 991.98px) {
        .print-toolbar {
          flex-direction: column;
          align-items: stretch !important;
        }

        .print-toolbar .d-flex.gap-2 {
          justify-content: flex-start;
          flex-wrap: wrap;
        }

        .form-header {
          grid-template-columns: 1fr;
          grid-template-areas:
            "logo"
            "main"
            "photo";
          gap: 10px;
        }

        .logo-box,
        .header-photo {
          margin-left: 0;
          margin-right: 0;
        }

        .header-main {
          text-align: center;
        }

        .line-row,
        .signature-row {
          grid-template-columns: 1fr;
          gap: 10px;
        }

        .filing-row {
          display: flex;
          justify-content: space-between;
          gap: 8px;
        }

        .filing-date,
        .filing-sy {
          grid-column: auto;
          margin-right: 0;
          transform: none;
        }

        .filing-label {
          font-size: 13px;
        }

        .checks {
          grid-template-columns: repeat(2, minmax(0, 1fr));
        }
      }

      @media (max-width: 575.98px) {
        .print-paper {
          padding: 14px;
        }

        .logo-box img {
          width: 96px;
          height: 96px;
        }

        .photo-2x2 {
          width: 1.45in;
          height: 1.45in;
        }

        .school-name {
          font-size: 24px;
          line-height: 1.15;
        }

        .form-title {
          font-size: 17px;
        }

        .form-subtitle {
          font-size: 12px;
        }

        .checks {
          grid-template-columns: 1fr;
        }
      }

      @media print {
        @page {
          size: 8.5in 13in;
          margin: 1.27cm;
        }

        /* Keep print layout aligned with desktop screen layout. */
        .form-header {
          grid-template-columns: 126px 1fr 1.8in !important;
          grid-template-areas: "logo main photo" !important;
          gap: 16px !important;
          align-items: center !important;
          justify-items: center !important;
        }

        .logo-box {
          margin-left: 250px !important;
        }

        .header-photo {
          margin-right: 25px !important;
        }

        .line-row {
          display: grid !important;
          grid-template-columns: 1fr 1fr !important;
          gap: 14px !important;
          margin-bottom: 6px !important;
        }

        .signature-row {
          display: grid !important;
          grid-template-columns: 1fr 1fr !important;
          gap: 24px !important;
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

        html,
        body {
          margin: 0 !important;
          padding: 0 !important;
          width: 100% !important;
          min-width: 100% !important;
        }

        body {
          display: block !important;
          text-align: left !important;
        }

        .print-toolbar {
          display: none !important;
        }

        .account-preview {
          display: none !important;
        }

        .container,
        .page-inner {
          --bs-gutter-x: 0 !important;
          --bs-gutter-y: 0 !important;
          margin-left: 0 !important;
          margin-right: 0 !important;
          margin: 0 !important;
          padding: 0 !important;
          max-width: 100% !important;
          width: 100% !important;
        }

        body * {
          visibility: hidden !important;
        }

        .print-paper,
        .print-paper * {
          visibility: visible !important;
        }

        .print-paper {
          position: relative !important;
          left: 0 !important;
          right: auto !important;
          top: 0 !important;
          min-height: 13in;
          width: 100% !important;
          margin-top: 0 !important;
          margin-right: auto !important;
          margin-bottom: 0 !important;
          margin-left: 0 !important;
          transform: none !important;
        }

        .print-paper {
          box-shadow: none;
          border-radius: 0;
          padding: 14px;
        }

        .signature-row,
        .signature-line {
          page-break-inside: avoid;
          break-inside: avoid;
        }

        .signature-row {
          margin-top: 100px !important;
          gap: 25px !important;
        }

        .signature-line {
          margin-top: 25px !important;
          padding-top: 4px !important;
          font-size: 11px !important;
        }
      }
    </style>

    <div class="print-paper">
      <div class="form-header">
        <div class="logo-box">
          <img src="<?= esc($logoUrl) ?>" alt="School Logo">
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
          <?php if ($photoUrl !== ''): ?>
            <img src="<?= esc($photoUrl) ?>" alt="Student 2x2" class="photo-2x2">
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
          <div class="field no-line"><strong>LRN:</strong><span class="result-underline lrn-underline"><?= esc((string) ($record['lrn'] ?? '')) ?></span></div>
        </div>
      </div>

      <div class="line-row">
        <div>
          <div class="field no-line"><strong>First Name:</strong><span class="result-underline firstname-underline"><?= esc($firstName) ?></span></div>
        </div>
        <div>
          <div class="field no-line"><strong>Nickname:</strong><span class="result-underline nickname-underline"><?= esc((string) ($record['nickname'] ?? '')) ?></span></div>
        </div>
      </div>

      <div class="line-row">
        <div>
          <div class="field no-line"><strong>Middle Name:</strong><span class="result-underline middlename-underline"><?= esc($middleName) ?></span></div>
        </div>
        
      </div>

      <div class="line-row">
        <div>
          <div class="field no-line"><strong>Last Name:</strong><span class="result-underline lastname-underline"><?= esc($lastName) ?></span></div>
        </div>
      </div>    
      
      <div class="line-row">
        <div>
          <div class="field no-line inline-label-result"><strong>Address:</strong><span class="result-underline address-underline"><?= esc((string) ($record['address'] ?? '')) ?></span></div>
        </div>      
      </div>

      <div class="line-row">
        <div>
          <div class="field no-line inline-label-result"><strong>Birthdate:</strong><span class="result-underline birthdate-underline"><?= esc($birthDate) ?></span></div>
        </div>
        <div>
          <div class="field no-line">
            <strong>Age:</strong> <span class="result-underline age-underline"><?= esc($age) ?></span> &nbsp; 
          <strong>Gender:</strong> <span class="result-underline gender-underline"><?= esc((string) ($record['gender'] ?? '')) ?></span> 
          </div>
        </div>         
      </div>

      <div class="line-row">
        <div>
          <div class="field no-line inline-label-result"><strong>Birthplace:</strong><span class="result-underline birthplace-underline"><?= esc((string) ($record['birth_place'] ?? '')) ?></span></div>
        </div>
      </div>
      <br>
      <div class="line-row">
        <div>
          <div class="field no-line inline-label-result"><strong>Last School Attended:</strong><span class="result-underline lastschoolattended-underline"><?= esc((string) ($record['last_school_attended'] ?? '')) ?></span></div>
        </div>
        <div>
          <div class="field no-line inline-label-result"><strong>School Year:</strong><span class="result-underline schoolyear-underline"><?= esc((string) ($record['last_school_year'] ?? '')) ?></span></div>
        </div>
      </div>

      <div class="line-row">
        <div>
          <div class="field no-line inline-label-result"><strong>General Average:</strong><span class="result-underline generalaverage-underline"><?= esc((string) ($record['general_average'] ?? '')) ?></span></div>
        </div>
      </div>

      <div class="line-row">
        <div>
          <div class="field no-line inline-label-result"><strong>Grade Level to Enroll:</strong><span class="result-underline gradelevel-underline"><?= esc((string) ($record['grade_name'] ?? '')) ?></span></div>
        </div>
      </div>

      <div class="line-row">
        <div>
          <div class="field no-line inline-label-result"><strong>4Ps Status:</strong><span class="result-underline fourps-underline"><?= esc((string) ($record['four_ps_member'] ?? '')) ?></span></div>
        </div>
      </div>
      <div class="section-title student-info-title">Parents / Guardian Information</div>

      <div class="line-row">
        <div>
          <div class="field no-line inline-label-result"><strong>Father Name:</strong><span class="result-underline father-name-underline"><?= esc((string) ($record['father_name'] ?? '')) ?></span></div>
        </div>
        <div>
          <div class="field no-line inline-label-result"><strong>Occupation:</strong><span class="result-underline father-occupation-underline"><?= esc((string) ($record['father_occupation'] ?? '')) ?></span></div>
        </div>
      </div>

      <div class="line-row">
        <div>
          <div class="field no-line inline-label-result"><strong>Contact:</strong><span class="result-underline father-contact-underline"><?= esc((string) ($record['father_contact'] ?? '')) ?></span></div>
        </div>
      </div>

      <div class="line-row">
        <div>
          <div class="field no-line inline-label-result"><strong>Mother Name:</strong><span class="result-underline mother-name-underline"><?= esc((string) ($record['mother_name'] ?? '')) ?></span></div>
        </div>
        <div>
          <div class="field no-line inline-label-result"><strong>Occupation:</strong><span class="result-underline mother-occupation-underline"><?= esc((string) ($record['mother_occupation'] ?? '')) ?></span></div>
        </div>
      </div>

      <div class="line-row">
        <div>
          <div class="field no-line inline-label-result"><strong>Contact:</strong><span class="result-underline mother-contact-underline"><?= esc((string) ($record['mother_contact'] ?? '')) ?></span></div>
        </div>
      </div>
<br>
      <div class="line-row">
        <div>
          <div class="field no-line inline-label-result"><strong>Guardian (if any):</strong><span class="result-underline guardian-name-underline"><?= esc((string) ($record['guardian_name'] ?? '')) ?></span></div>
        </div>
        <div>
          <div class="field no-line inline-label-result"><strong>Occupation:</strong><span class="result-underline guardian-occupation-underline"><?= esc((string) ($record['guardian_occupation'] ?? '')) ?></span></div>
        </div>
      </div>

      <div class="line-row">
        <div>
          <div class="field no-line inline-label-result"><strong>Relationship:</strong><span class="result-underline guardian-relationship-underline"><?= esc((string) ($record['guardian_role'] ?? '')) ?></span></div>
        </div>
        <div>
          <div class="field no-line inline-label-result"><strong>Contact No.:</strong><span class="result-underline guardian-contact-underline"><?= esc((string) ($record['guardian_contact'] ?? '')) ?></span></div>
        </div>
      </div>
      <div class="section-title student-info-title">Credentials Presented</div>

      <div class="checks">
        <div class="check-item"><span class="check-mark"><?= esc($checkMark($record['birth_certificate'] ?? 0)) ?></span>Birth Certificate</div>
        <div class="check-item"><span class="check-mark"><?= esc($checkMark($record['municipal_birth_certificate'] ?? 0)) ?></span>Municipal Birth Certificate</div>
        <div class="check-item"><span class="check-mark"><?= esc($checkMark($record['sf10'] ?? 0)) ?></span>SF10</div>
        <div class="check-item"><span class="check-mark"><?= esc($checkMark($record['sf9'] ?? 0)) ?></span>SF9</div>
        <div class="check-item"><span class="check-mark"><?= esc($checkMark($record['diploma'] ?? 0)) ?></span>Diploma</div>
        <div class="check-item"><span class="check-mark"><?= esc($checkMark($record['good_moral'] ?? 0)) ?></span>Good Moral</div>
        <div class="check-item"><span class="check-mark"><?= esc($checkMark($record['form_138'] ?? 0)) ?></span>Form 138</div>
      </div>
    
      <div class="section-title student-info-title">For Incoming Grade 1</div>
      <div class="checks">
        <div class="check-item"><span class="check-mark"><?= esc($checkMark($record['for_grade1_ecd'] ?? 0)) ?></span>ECD</div>
        <div class="check-item"><span class="check-mark"><?= esc($checkMark($record['for_grade1_sf9'] ?? 0)) ?></span>SF9</div>
        <div class="check-item"><span class="check-mark"><?= esc($checkMark($record['for_grade1_sf10'] ?? 0)) ?></span>SF10</div>
        <div class="check-item"><span class="check-mark"><?= esc($checkMark($record['for_grade1_diploma'] ?? 0)) ?></span>Diploma</div>
        <div class="check-item"><span class="check-mark"><?= esc($checkMark($record['for_grade1_birth_certificate'] ?? 0)) ?></span>Birth Certificate</div>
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

    <div class="account-title">Log In Credentials — Student</div>

    <div class="account-preview">
      <div class="row g-3">
        <div class="col-md-4">
          <div class="account-label">Student Number</div>
          <div class="account-value"><?= esc((string) ($record['student_no'] ?? 'None')) ?></div>
        </div>
        <div class="col-md-4">
          <div class="account-label">Email / Username</div>
          <div class="account-value"><?= esc((string) ($record['account_email'] ?? 'None')) ?></div>
        </div>
        <div class="col-md-4">
          <div class="account-label">Password (YYYYMMDD + StudentNo)</div>
          <div class="account-value"><?= esc((string) ($record['account_password_preview'] ?? 'None')) ?></div>
        </div>
      </div>
    </div>

    <?php if (! empty($record['guardian_accounts'])): ?>
      <div class="account-title mt-3">Log In Credentials — Guardian / Parent</div>
      <?php foreach ($record['guardian_accounts'] as $ga): ?>
        <div class="account-preview mb-2">
          <div class="row g-3">
            <div class="col-md-3">
              <div class="account-label">Role</div>
              <div class="account-value"><?= esc((string) ($ga['type'] ?? 'None')) ?></div>
            </div>
            <div class="col-md-3">
              <div class="account-label">Name</div>
              <div class="account-value"><?= esc((string) ($ga['name'] ?? 'None')) ?></div>
            </div>
            <div class="col-md-3">
              <div class="account-label">Username</div>
              <div class="account-value"><?= esc((string) ($ga['username'] ?? 'None')) ?></div>
            </div>
            <div class="col-md-3">
              <div class="account-label">Password (Contact No.)</div>
              <div class="account-value"><?= esc((string) ($ga['password'] ?? 'None')) ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<script>
  function printEnrollment() {
    const printContent = document.querySelector('.print-paper');
    const styleNode = document.getElementById('ready-print-styles');

    if (!printContent || !styleNode) {
      window.print();
      return;
    }

    const printWindow = window.open('', '_blank', 'width=1024,height=900');

    if (!printWindow) {
      window.print();
      return;
    }

    const printClone = printContent.cloneNode(true);
    printClone.querySelectorAll('.account-preview').forEach((node) => node.remove());

    const html = `<!doctype html>
<html>
<head>
  <meta charset="utf-8">  
  <style>
    @page { size: 8.5in 13in; margin: 1.27cm; }
    html, body { margin: 0; padding: 0; width: 100%; }
    body { background: #fff; }
    ${styleNode.innerHTML}
    .print-paper { box-shadow: none !important; border-radius: 0 !important; padding: 0 !important; margin: 0 !important; width: 100% !important; }
  </style>
</head>
<body>
  ${printClone.outerHTML}
</body>
</html>`;

    printWindow.document.open();
    printWindow.document.write(html);
    printWindow.document.close();

    printWindow.focus();
    printWindow.onload = function () {
      printWindow.print();
    };
  }
</script>

