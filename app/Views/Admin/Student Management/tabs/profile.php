<?php
  $studentProfile = $studentProfile ?? [];
  $ageText = $ageText ?? 'None';
  $enrollmentForm = is_array($enrollmentForm ?? null) ? $enrollmentForm : [];
  $dateOfFilling = $dateOfFilling ?? '';
  $schoolYearDisplay = $schoolYearDisplay ?? '';
  $isNew = $isNew ?? true;
  $isOld = $isOld ?? false;
  $logoUrl = $logoUrl ?? '';
  $enrollPhotoUrl = $enrollPhotoUrl ?? '';
  $checkMark = $checkMark ?? static fn (mixed $value): string => '';
?>
<div class="tab-pane fade show active" id="studentTabProfile" role="tabpanel">
  <div class="row g-3">
    <div class="col-12">
      <div class="profile-card">
        <h6 class="fw-bold mb-3">Personal Information</h6>
        <div class="profile-grid">
          <div><span class="student-modal-label">First Name</span><div class="fw-semibold"><?= esc((string) ($studentProfile['first_name'] ?? 'None')) ?></div></div>
          <div><span class="student-modal-label">Middle Name</span><div class="fw-semibold"><?= esc((string) ($studentProfile['mid_name'] ?? 'None')) ?></div></div>
          <div><span class="student-modal-label">Last Name</span><div class="fw-semibold"><?= esc((string) ($studentProfile['last_name'] ?? 'None')) ?></div></div>
          <div><span class="student-modal-label">Address</span><div class="fw-semibold"><?= esc((string) ($studentProfile['address'] ?? 'None')) ?></div></div>
          <div><span class="student-modal-label">Birthdate</span><div class="fw-semibold"><?= esc((string) ($studentProfile['birth_date'] ?? 'None')) ?></div></div>
          <div><span class="student-modal-label">Birthplace</span><div class="fw-semibold"><?= esc((string) ($studentProfile['birth_place'] ?? 'None')) ?></div></div>
          <div><span class="student-modal-label">Age</span><div class="fw-semibold"><?= esc($ageText) ?></div></div>
          <div><span class="student-modal-label">Guardian Contact</span><div class="fw-semibold"><?= esc((string) ($studentProfile['guardian_contact'] ?? 'None')) ?></div></div>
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
                  <div class="field no-line inline-label-result"><strong>Relationship:</strong><span class="result-underline guardian-relationship-underline"><?= esc((string) ($studentProfile['relationship'] ?? ($studentProfile['guardian_role'] ?? ''))) ?></span></div>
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
