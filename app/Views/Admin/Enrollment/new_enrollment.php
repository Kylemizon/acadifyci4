<?php
  $gradeLevels = $gradeLevels ?? [];
  $sections = $sections ?? [];
  $rooms = $rooms ?? [];
  $defaultSchoolYear = $defaultSchoolYear ?? '';
  $requirementGroups = $requirementGroups ?? [];
  $prefill = is_array($prefill ?? null) ? $prefill : [];
  $fieldValue = static fn (string $key, string $default = ''): string => (string) old($key, (string) ($prefill[$key] ?? $default));
  $isChecked = static function (string $key) use ($prefill): bool {
    if (old($key) !== null) {
      return old($key) !== '';
    }

    return ! empty($prefill[$key]);
  };
  $initialStep = old('assigned_grade_level_id') || old('assigned_section_id') || ! empty($prefill['assigned_grade_level_id']) || ! empty($prefill['assigned_section_id']) ? 2 : 1;
  $errors = session()->getFlashdata('errors');
  $errors = is_array($errors) ? $errors : [];
  $globalErrors = [];
  $hasFieldErrors = false;

  foreach ($errors as $key => $error) {
    $isGlobal = is_int($key) || (is_string($key) && strpos($key, '__global_') === 0);

    if ($isGlobal) {
      $globalErrors[] = (string) $error;
      continue;
    }

    if (is_string($key) && (string) $error !== '') {
      $hasFieldErrors = true;
    }
  }

  $fieldError = static function (string $key) use ($errors): string {
    return isset($errors[$key]) ? (string) $errors[$key] : '';
  };

  $inputClass = static function (string $key) use ($fieldError): string {
    return $fieldError($key) !== '' ? ' is-invalid' : '';
  };

  $fieldFeedback = static function (string $key) use ($fieldError): string {
    $message = $fieldError($key);

    if ($message === '') {
      return '';
    }

    return '<div class="invalid-feedback d-block">' . esc($message) . '</div>';
  };
?>

<div class="container">
  <div class="page-inner">
    <div class="enrollment-hero mb-4">
      <div>
        <div class="text-uppercase fw-semibold small text-white-50 mb-2">Admin Enrollment Console</div>
        <h3 class="fw-bold mb-2 text-white">New Enrollment</h3>
        <p class="mb-0 text-white-75">Register a new student and assign them to a grade level and section.</p>
      </div>
      <div class="enrollment-hero-chip">
        <i class="fas fa-user-plus me-2"></i> Admin can enroll students directly
      </div>
    </div>

    <style>
      .enrollment-hero {
        background: linear-gradient(135deg, #0f172a 0%, #334155 55%, #0891b2 100%);
        color: #fff;
        border-radius: 24px;
        padding: 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        box-shadow: 0 20px 48px rgba(15, 23, 42, 0.22);
      }

      .enrollment-hero-chip {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 999px;
        padding: 0.8rem 1rem;
        font-weight: 600;
        white-space: nowrap;
      }
    </style>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?php if ($hasFieldErrors || ! empty($globalErrors)): ?>
      <div class="alert alert-danger">
        <?php if ($hasFieldErrors): ?>
          <p class="mb-2">Please review the highlighted fields below.</p>
        <?php endif; ?>

        <?php if (! empty($globalErrors)): ?>
          <ul class="mb-0">
            <?php foreach ($globalErrors as $error): ?>
              <li><?= esc($error) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <style>
      .enroll-stepper {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.25rem;
      }

      .enroll-step {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem;
        border: 1px solid #dfe3e8;
        border-radius: 10px;
        background: #f7f9fc;
      }

      .enroll-step.active {
        border-color: #0d6efd;
        background: #eef5ff;
      }

      .enroll-step .step-no {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        font-weight: 700;
        color: #fff;
        background: #6c757d;
      }

      .enroll-step.active .step-no {
        background: #0d6efd;
      }

      .step-pane {
        display: none;
      }

      .step-pane.active {
        display: block;
      }

      .requirement-status {
        font-weight: 700;
        margin-right: 0.35rem;
      }

      .requirement-status.missing {
        color: #dc3545;
      }

      .requirement-status.present {
        color: #198754;
      }

      .requirement-upload-card .card-body {
        padding-bottom: 0.75rem;
      }

      .requirement-file-name {
        display: block;
        margin-top: 0.35rem;
        font-size: 0.875rem;
        color: #6c757d;
        word-break: break-word;
      }
    </style>

    <form action="<?= base_url('admin/enrollment/store') ?>" method="post" enctype="multipart/form-data" class="card" id="enrollmentForm">
      <?= csrf_field() ?>

      <div class="card-body">
        <div class="enroll-stepper">
          <div class="enroll-step" data-step-header="1">
            <span class="step-no">1</span>
            <div>
              <div class="fw-bold">Student Details</div>
              <small class="text-muted">Information and credentials</small>
            </div>
          </div>
          <div class="enroll-step" data-step-header="2">
            <span class="step-no">2</span>
            <div>
              <div class="fw-bold">Assignment Phase</div>
              <small class="text-muted">Photo upload and section assignment</small>
            </div>
          </div>
        </div>

        <div class="step-pane" data-step-pane="1">
          <h4 class="mb-3">Student Information</h4>
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">First Name</label>
              <input type="text" name="first_name" class="form-control<?= $inputClass('first_name') ?>" value="<?= esc($fieldValue('first_name')) ?>" minlength="2" maxlength="50" pattern="[A-Za-z][A-Za-z .'\-]*" title="Use letters, spaces, period, apostrophe, or hyphen only." required>
              <?= $fieldFeedback('first_name') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Middle Name</label>
              <input type="text" name="middle_name" class="form-control<?= $inputClass('middle_name') ?>" value="<?= esc($fieldValue('middle_name')) ?>" maxlength="255" pattern="[A-Za-z][A-Za-z .'\-]*" title="Use letters, spaces, period, apostrophe, or hyphen only.">
              <?= $fieldFeedback('middle_name') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Last Name</label>
              <input type="text" name="last_name" class="form-control<?= $inputClass('last_name') ?>" value="<?= esc($fieldValue('last_name')) ?>" minlength="2" maxlength="50" pattern="[A-Za-z][A-Za-z .'\-]*" title="Use letters, spaces, period, apostrophe, or hyphen only." required>
              <?= $fieldFeedback('last_name') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">LRN</label>
              <input type="text" name="lrn" class="form-control<?= $inputClass('lrn') ?>" value="<?= esc($fieldValue('lrn')) ?>" minlength="12" maxlength="12" pattern="\d{12}" inputmode="numeric" title="LRN must be exactly 12 digits." required>
              <?= $fieldFeedback('lrn') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Nickname</label>
              <input type="text" name="nickname" class="form-control<?= $inputClass('nickname') ?>" value="<?= esc($fieldValue('nickname')) ?>" maxlength="50">
              <?= $fieldFeedback('nickname') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Birth Date</label>
              <input type="date" name="birth_date" class="form-control<?= $inputClass('birth_date') ?>" value="<?= esc($fieldValue('birth_date')) ?>" required>
              <?= $fieldFeedback('birth_date') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Birth Place</label>
              <input type="text" name="birth_place" class="form-control<?= $inputClass('birth_place') ?>" value="<?= esc($fieldValue('birth_place')) ?>" maxlength="100">
              <?= $fieldFeedback('birth_place') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Gender</label>
              <select name="gender" class="form-select<?= $inputClass('gender') ?>" required>
                <option value="">Select</option>
                <option value="Male" <?= $fieldValue('gender') === 'Male' ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= $fieldValue('gender') === 'Female' ? 'selected' : '' ?>>Female</option>
              </select>
              <?= $fieldFeedback('gender') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Religion</label>
              <input type="text" name="religion" class="form-control<?= $inputClass('religion') ?>" value="<?= esc($fieldValue('religion')) ?>" maxlength="100">
              <?= $fieldFeedback('religion') ?>
            </div>
            <div class="col-md-8">
              <label class="form-label">Address</label>
              <input type="text" name="address" class="form-control<?= $inputClass('address') ?>" value="<?= esc($fieldValue('address')) ?>" maxlength="255" required>
              <?= $fieldFeedback('address') ?>
            </div>
            <div class="col-md-6">
              <label class="form-label">Last School Attended</label>
              <input type="text" name="last_school_attended" class="form-control<?= $inputClass('last_school_attended') ?>" value="<?= esc($fieldValue('last_school_attended')) ?>" maxlength="255">
              <?= $fieldFeedback('last_school_attended') ?>
            </div>
            <div class="col-md-3">
              <label class="form-label">Last School Year</label>
              <input type="text" name="last_school_year" class="form-control<?= $inputClass('last_school_year') ?>" value="<?= esc($fieldValue('last_school_year')) ?>" placeholder="2025-2026" pattern="\d{4}-\d{4}" title="Use format YYYY-YYYY.">
              <?= $fieldFeedback('last_school_year') ?>
            </div>
            <div class="col-md-3">
              <label class="form-label">General Average</label>
              <input type="number" name="general_average" class="form-control<?= $inputClass('general_average') ?>" value="<?= esc($fieldValue('general_average')) ?>" min="0" max="100" step="0.01">
              <?= $fieldFeedback('general_average') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Grade Level To Enroll</label>
              <select name="grade_level_to_enroll" class="form-select<?= $inputClass('grade_level_to_enroll') ?>" required>
                <option value="">Select grade level</option>
                <?php foreach ($gradeLevels as $gradeLevel): ?>
                  <?php
                    $gradeName = (string) ($gradeLevel['grade_name'] ?? '');
                    $normalizedGradeName = strtolower(trim($gradeName));
                    $isGradeOne = preg_match('/\bgrade\s*1\b|\b1\b/', $normalizedGradeName) === 1;
                  ?>
                  <option value="<?= esc((string) $gradeLevel['grade_level_id']) ?>" data-is-grade1="<?= $isGradeOne ? '1' : '0' ?>" <?= $fieldValue('grade_level_to_enroll') == (string) $gradeLevel['grade_level_id'] ? 'selected' : '' ?>>
                    <?= esc($gradeLevel['grade_name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <?= $fieldFeedback('grade_level_to_enroll') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">4Ps Member</label>
              <select name="four_ps_member" class="form-select<?= $inputClass('four_ps_member') ?>">
                <option value="">Select</option>
                <option value="Yes" <?= $fieldValue('four_ps_member') === 'Yes' ? 'selected' : '' ?>>Yes</option>
                <option value="No" <?= $fieldValue('four_ps_member') === 'No' ? 'selected' : '' ?>>No</option>
              </select>
              <?= $fieldFeedback('four_ps_member') ?>
            </div>
          </div>

          <hr class="my-4">

          <h4 class="mb-3">Parent/Guardian Information</h4>
          <div id="guardianGlobalError"></div>
          <div class="row g-3">
            <div class="col-12">
              <div class="card border-light shadow-sm h-100">
                <div class="card-body">
                  <h5 class="card-title mb-3">Father Information</h5>
                  <div class="row g-3">
                    <div class="col-md-4">
                      <label class="form-label">Father First Name</label>
                      <input type="text" name="father_first_name" class="form-control<?= $inputClass('father_first_name') ?>" value="<?= esc($fieldValue('father_first_name')) ?>" maxlength="50" pattern="[A-Za-z][A-Za-z .'\-]*" title="Use letters, spaces, period, apostrophe, or hyphen only.">
                      <?= $fieldFeedback('father_first_name') ?>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label">Father Middle Name</label>
                      <input type="text" name="father_middle_name" class="form-control<?= $inputClass('father_middle_name') ?>" value="<?= esc($fieldValue('father_middle_name')) ?>" maxlength="100" pattern="[A-Za-z][A-Za-z .'\-]*" title="Use letters, spaces, period, apostrophe, or hyphen only.">
                      <?= $fieldFeedback('father_middle_name') ?>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label">Father Last Name</label>
                      <input type="text" name="father_last_name" class="form-control<?= $inputClass('father_last_name') ?>" value="<?= esc($fieldValue('father_last_name')) ?>" maxlength="50" pattern="[A-Za-z][A-Za-z .'\-]*" title="Use letters, spaces, period, apostrophe, or hyphen only.">
                      <?= $fieldFeedback('father_last_name') ?>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label">Father Occupation</label>
                      <input type="text" name="father_occupation" class="form-control<?= $inputClass('father_occupation') ?>" value="<?= esc($fieldValue('father_occupation')) ?>" maxlength="100" pattern="[A-Za-z][A-Za-z .'\-]*" title="Use letters, spaces, period, apostrophe, or hyphen only.">
                      <?= $fieldFeedback('father_occupation') ?>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label">Father Contact</label>
                      <input type="text" name="father_contact" class="form-control<?= $inputClass('father_contact') ?>" value="<?= esc($fieldValue('father_contact')) ?>" maxlength="20" pattern="[0-9+\-\s]{7,20}" title="Use 7 to 20 digits and optional +, - or spaces.">
                      <?= $fieldFeedback('father_contact') ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12">
              <div class="card border-light shadow-sm h-100">
                <div class="card-body">
                  <h5 class="card-title mb-3">Mother Information</h5>
                  <div class="row g-3">
                    <div class="col-md-4">
                      <label class="form-label">Mother First Name</label>
                      <input type="text" name="mother_first_name" class="form-control<?= $inputClass('mother_first_name') ?>" value="<?= esc($fieldValue('mother_first_name')) ?>" maxlength="50" pattern="[A-Za-z][A-Za-z .'\-]*" title="Use letters, spaces, period, apostrophe, or hyphen only.">
                      <?= $fieldFeedback('mother_first_name') ?>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label">Mother Middle Name</label>
                      <input type="text" name="mother_middle_name" class="form-control<?= $inputClass('mother_middle_name') ?>" value="<?= esc($fieldValue('mother_middle_name')) ?>" maxlength="100" pattern="[A-Za-z][A-Za-z .'\-]*" title="Use letters, spaces, period, apostrophe, or hyphen only.">
                      <?= $fieldFeedback('mother_middle_name') ?>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label">Mother Last Name</label>
                      <input type="text" name="mother_last_name" class="form-control<?= $inputClass('mother_last_name') ?>" value="<?= esc($fieldValue('mother_last_name')) ?>" maxlength="50" pattern="[A-Za-z][A-Za-z .'\-]*" title="Use letters, spaces, period, apostrophe, or hyphen only.">
                      <?= $fieldFeedback('mother_last_name') ?>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label">Mother Occupation</label>
                      <input type="text" name="mother_occupation" class="form-control<?= $inputClass('mother_occupation') ?>" value="<?= esc($fieldValue('mother_occupation')) ?>" maxlength="100" pattern="[A-Za-z][A-Za-z .'\-]*" title="Use letters, spaces, period, apostrophe, or hyphen only.">
                      <?= $fieldFeedback('mother_occupation') ?>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label">Mother Contact</label>
                      <input type="text" name="mother_contact" class="form-control<?= $inputClass('mother_contact') ?>" value="<?= esc($fieldValue('mother_contact')) ?>" maxlength="20" pattern="[0-9+\-\s]{7,20}" title="Use 7 to 20 digits and optional +, - or spaces.">
                      <?= $fieldFeedback('mother_contact') ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12">
              <div class="card border-light shadow-sm h-100">
                <div class="card-body">
                  <h5 class="card-title mb-3">Guardian Information</h5>
                  <div class="row g-3">
                    <div class="col-md-4">
                      <label class="form-label">Guardian First Name</label>
                      <input type="text" name="guardian_first_name" class="form-control<?= $inputClass('guardian_first_name') ?>" value="<?= esc($fieldValue('guardian_first_name')) ?>" maxlength="50" pattern="[A-Za-z][A-Za-z .'\-]*" title="Use letters, spaces, period, apostrophe, or hyphen only.">
                      <?= $fieldFeedback('guardian_first_name') ?>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label">Guardian Middle Name</label>
                      <input type="text" name="guardian_middle_name" class="form-control<?= $inputClass('guardian_middle_name') ?>" value="<?= esc($fieldValue('guardian_middle_name')) ?>" maxlength="100" pattern="[A-Za-z][A-Za-z .'\-]*" title="Use letters, spaces, period, apostrophe, or hyphen only.">
                      <?= $fieldFeedback('guardian_middle_name') ?>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label">Guardian Last Name</label>
                      <input type="text" name="guardian_last_name" class="form-control<?= $inputClass('guardian_last_name') ?>" value="<?= esc($fieldValue('guardian_last_name')) ?>" maxlength="50" pattern="[A-Za-z][A-Za-z .'\-]*" title="Use letters, spaces, period, apostrophe, or hyphen only.">
                      <?= $fieldFeedback('guardian_last_name') ?>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label">Guardian Occupation</label>
                      <input type="text" name="guardian_occupation" class="form-control<?= $inputClass('guardian_occupation') ?>" value="<?= esc($fieldValue('guardian_occupation')) ?>" maxlength="100" pattern="[A-Za-z][A-Za-z .'\-]*" title="Use letters, spaces, period, apostrophe, or hyphen only.">
                      <?= $fieldFeedback('guardian_occupation') ?>
                    </div>
                    <div class="col-md-2">
                      <label class="form-label">Guardian Contact</label>
                      <input type="text" name="guardian_contact" class="form-control<?= $inputClass('guardian_contact') ?>" value="<?= esc($fieldValue('guardian_contact')) ?>" maxlength="20" pattern="[0-9+\-\s]{7,20}" title="Use 7 to 20 digits and optional +, - or spaces.">
                      <?= $fieldFeedback('guardian_contact') ?>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label">Guardian Role</label>
                      <select name="guardian_role" class="form-select<?= $inputClass('guardian_role') ?>">
                        <option value="">Select role</option>
                        <option value="Father" <?= $fieldValue('guardian_role') === 'Father' ? 'selected' : '' ?>>Father</option>
                        <option value="Mother" <?= $fieldValue('guardian_role') === 'Mother' ? 'selected' : '' ?>>Mother</option>
                        <option value="Guardian" <?= $fieldValue('guardian_role') === 'Guardian' ? 'selected' : '' ?>>Guardian</option>
                        <option value="Other" <?= $fieldValue('guardian_role') === 'Other' ? 'selected' : '' ?>>Other</option>
                      </select>
                      <?= $fieldFeedback('guardian_role') ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <hr class="my-4">

          <h4 class="mb-3">Credentials Presented</h4>
          <div class="row g-2" id="credentialsPresentedGroup">
            <div class="col-md-4 form-check">
              <input class="form-check-input" type="checkbox" name="birth_certificate" id="birth_certificate" value="1" <?= $isChecked('birth_certificate') ? 'checked' : '' ?>>
              <label class="form-check-label" for="birth_certificate">Birth Certificate</label>
            </div>
            <div class="col-md-4 form-check">
              <input class="form-check-input" type="checkbox" name="municipal_birth_certificate" id="municipal_birth_certificate" value="1" <?= $isChecked('municipal_birth_certificate') ? 'checked' : '' ?>>
              <label class="form-check-label" for="municipal_birth_certificate">Municipal Birth Certificate</label>
            </div>
            <div class="col-md-4 form-check">
              <input class="form-check-input" type="checkbox" name="sf10" id="sf10" value="1" <?= $isChecked('sf10') ? 'checked' : '' ?>>
              <label class="form-check-label" for="sf10">SF10</label>
            </div>
            <div class="col-md-4 form-check">
              <input class="form-check-input" type="checkbox" name="sf9" id="sf9" value="1" <?= $isChecked('sf9') ? 'checked' : '' ?>>
              <label class="form-check-label" for="sf9">SF9</label>
            </div>
            <div class="col-md-4 form-check">
              <input class="form-check-input" type="checkbox" name="diploma" id="diploma" value="1" <?= $isChecked('diploma') ? 'checked' : '' ?>>
              <label class="form-check-label" for="diploma">Diploma</label>
            </div>
            <div class="col-12">
              <small class="text-muted">This section is disabled when Grade 1 is selected.</small>
            </div>
          </div>

          <hr class="my-4">

          <div class="d-flex align-items-center justify-content-between mb-2">
            <h4 class="mb-0">Transfer Credentials</h4>
            <span id="transferStatusBadge" class="badge fs-6"></span>
          </div>
          <?php
            $oldTransfer   = old('is_transferring');
            $isTransferYes = $oldTransfer === 'yes' || ($oldTransfer === null && ($isChecked('good_moral') || $isChecked('form_138')));
            $isTransferNo  = $oldTransfer === 'no';
          ?>
          <input type="radio" name="is_transferring" id="isTransferringYes" value="yes" class="d-none" <?= $isTransferYes ? 'checked' : '' ?>>
          <input type="radio" name="is_transferring" id="isTransferringNo"  value="no"  class="d-none" <?= $isTransferNo  ? 'checked' : '' ?>>
          <div class="position-relative" id="transferCredentialsWrapper">
            <div class="row g-2" id="transferCredentialsGroup">
              <div class="col-md-4 form-check">
                <input class="form-check-input" type="checkbox" name="good_moral" id="good_moral" value="1" <?= $isChecked('good_moral') ? 'checked' : '' ?>>
                <label class="form-check-label" for="good_moral">Good Moral Certificate</label>
              </div>
              <div class="col-md-4 form-check">
                <input class="form-check-input" type="checkbox" name="form_138" id="form_138" value="1" <?= $isChecked('form_138') ? 'checked' : '' ?>>
                <label class="form-check-label" for="form_138">Form 138</label>
              </div>
            </div>
            <div id="transferCredentialsOverlay" style="display:none;position:absolute;inset:0;background:rgba(248,249,250,0.85);border-radius:6px;cursor:not-allowed;z-index:1;"></div>
          </div>

          <hr class="my-4">

          <h4 class="mb-3">For Incoming Grade 1</h4>
          <div class="row g-2" id="incomingGradeOneGroup">
            <div class="col-md-4 form-check">
              <input class="form-check-input" type="checkbox" name="for_grade1_ecd" id="for_grade1_ecd" value="1" <?= $isChecked('for_grade1_ecd') ? 'checked' : '' ?>>
              <label class="form-check-label" for="for_grade1_ecd">ECD</label>
            </div>
            <div class="col-md-4 form-check">
              <input class="form-check-input" type="checkbox" name="for_grade1_sf9" id="for_grade1_sf9" value="1" <?= $isChecked('for_grade1_sf9') ? 'checked' : '' ?>>
              <label class="form-check-label" for="for_grade1_sf9">SF9</label>
            </div>
            <div class="col-md-4 form-check">
              <input class="form-check-input" type="checkbox" name="for_grade1_sf10" id="for_grade1_sf10" value="1" <?= $isChecked('for_grade1_sf10') ? 'checked' : '' ?>>
              <label class="form-check-label" for="for_grade1_sf10">SF10</label>
            </div>
            <div class="col-md-4 form-check">
              <input class="form-check-input" type="checkbox" name="for_grade1_diploma" id="for_grade1_diploma" value="1" <?= $isChecked('for_grade1_diploma') ? 'checked' : '' ?>>
              <label class="form-check-label" for="for_grade1_diploma">Diploma</label>
            </div>
            <div class="col-md-4 form-check">
              <input class="form-check-input" type="checkbox" name="for_grade1_birth_certificate" id="for_grade1_birth_certificate" value="1" <?= $isChecked('for_grade1_birth_certificate') ? 'checked' : '' ?>>
              <label class="form-check-label" for="for_grade1_birth_certificate">Birth Certificate</label>
            </div>
            <div class="col-12">
              <small class="text-muted">This section is enabled only when Grade 1 is selected.</small>
            </div>
            <div class="col-md-12 mt-3">
              <label class="form-label">Remarks</label>
              <textarea name="remarks" class="form-control<?= $inputClass('remarks') ?>" rows="3" maxlength="500"><?= esc($fieldValue('remarks')) ?></textarea>
              <?= $fieldFeedback('remarks') ?>
            </div>
          </div>

          <div class="text-end mt-4">
            <button type="button" class="btn btn-primary" id="nextStepBtn">Next Phase</button>
          </div>
        </div>

        <div class="step-pane" data-step-pane="2">
          <h4 class="mb-3">Assignment Phase</h4>
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">School Year</label>
              <input type="text" name="school_year" class="form-control<?= $inputClass('school_year') ?>" value="<?= esc($fieldValue('school_year', $defaultSchoolYear)) ?>" pattern="\d{4}-\d{4}" title="Use format YYYY-YYYY." required>
              <?= $fieldFeedback('school_year') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Assign Grade Level</label>
              <?php
                $assignedGradeIdPrefill = $fieldValue('assigned_grade_level_id');
                $assignedGradeNamePrefill = '';
                foreach ($gradeLevels as $g) {
                  if ((string) ($g['grade_level_id'] ?? '') === $assignedGradeIdPrefill) {
                    $assignedGradeNamePrefill = (string) ($g['grade_name'] ?? '');
                    break;
                  }
                }
              ?>
              <input type="text" id="assignedGradeLevelDisplay" class="form-control bg-light<?= $inputClass('assigned_grade_level_id') ?>" value="<?= esc($assignedGradeNamePrefill) ?>" placeholder="Auto-filled from step 1" readonly>
              <input type="hidden" name="assigned_grade_level_id" id="assignedGradeLevelId" value="<?= esc($assignedGradeIdPrefill) ?>">
              <?= $fieldFeedback('assigned_grade_level_id') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Assign Section</label>
              <select name="assigned_section_id" id="assignedSectionSelect" class="form-select<?= $inputClass('assigned_section_id') ?>" required>
                <option value="">Select section</option>
                <?php foreach ($sections as $section): ?>
                  <?php
                    $sectionRoom = (string) ($section['room_name'] ?? '');
                    $sectionAdviser = (string) ($section['adviser_name'] ?? '');
                    $sectionLabel = $section['grade_name'] . ' - ' . $section['section_name'];
                    if ($sectionRoom !== '') {
                      $sectionLabel .= ' (' . $sectionRoom . ')';
                    }
                  ?>
                  <?php
                    $capacity    = (int) ($section['room_capacity'] ?? 0);
                    $enrolled    = (int) ($section['enrolled_count'] ?? 0);
                    $available   = max(0, $capacity - $enrolled);
                    $seatsSuffix = $capacity > 0 ? ' — ' . $available . '/' . $capacity . ' seats' : '';
                  ?>
                  <option
                    value="<?= esc((string) $section['section_id']) ?>"
                    data-grade-level-id="<?= esc((string) $section['grade_level_id']) ?>"
                    data-room="<?= esc($sectionRoom, 'attr') ?>"
                    data-adviser="<?= esc($sectionAdviser, 'attr') ?>"
                    data-capacity="<?= $capacity ?>"
                    data-enrolled="<?= $enrolled ?>"
                    <?= $fieldValue('assigned_section_id') == (string) $section['section_id'] ? 'selected' : '' ?>
                  >
                    <?= esc($sectionLabel . $seatsSuffix) ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <?= $fieldFeedback('assigned_section_id') ?>
              <div id="sectionInfoPanel" class="mt-2 p-2 rounded bg-light border d-none" style="font-size:0.85rem;">
                <div id="sectionInfoRoom" class="text-muted"></div>
                <div id="sectionInfoAdviser" class="text-muted"></div>
                <div id="sectionInfoSeats" class="mt-1 fw-semibold"></div>
              </div>
              <div id="sectionFullWarning" class="alert alert-warning py-2 mt-2 d-none" role="alert" style="font-size:0.85rem;">
                <i class="fas fa-exclamation-triangle me-1"></i>
                <strong>Room is full.</strong> You can still assign this student as an override.
                <div class="form-check mt-1">
                  <input class="form-check-input" type="checkbox" id="confirmFullOverride" name="confirm_full_override" value="1">
                  <label class="form-check-label" for="confirmFullOverride">I understand and want to proceed with this assignment.</label>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Upload Student Photo</label>
              <input type="file" name="student_photo" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/*">
              <small class="text-muted">Accepted: JPG, JPEG, PNG, WEBP</small>
            </div>
          </div>

          <hr class="my-4">

          <h4 class="mb-3">Requirement Uploads</h4>
          <?php foreach ($requirementGroups as $group): ?>
            <?php
              $groupTitle = (string) ($group['title'] ?? '');
              $items = is_array($group['items'] ?? null) ? $group['items'] : [];
            ?>
            <div class="card requirement-upload-card border-light shadow-sm mb-3">
              <div class="card-body">
                <h5 class="card-title mb-3"><?= esc($groupTitle) ?></h5>
                <div class="row g-3">
                  <?php foreach ($items as $item): ?>
                    <?php
                      $code = (string) ($item['code'] ?? '');
                      $label = (string) ($item['label'] ?? $code);
                    ?>
                    <div class="col-md-6 requirement-slot" data-requirement-code="<?= esc($code) ?>">
                      <div class="border rounded p-3 h-100">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                          <div class="fw-semibold">
                            <span class="requirement-status missing" data-requirement-status-icon="<?= esc($code) ?>">&#10006;</span>
                            <?= esc($label) ?>
                          </div>
                          <small class="text-muted" data-requirement-status-text="<?= esc($code) ?>">Not selected</small>
                        </div>
                        <div class="requirement-upload-field d-none" data-requirement-upload-wrapper="<?= esc($code) ?>">
                          <input type="file" class="form-control" name="requirement_upload_<?= esc($code) ?>" accept=".jpg,.jpeg,.png,.webp,.pdf,image/*,application/pdf">
                          <small class="requirement-file-name" data-requirement-file-name="<?= esc($code) ?>">No file selected</small>
                          <small class="text-muted">Upload proof for <?= esc($label) ?>.</small>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>

          <div class="d-flex justify-content-between mt-4">
            <button type="button" class="btn btn-outline-secondary" id="backStepBtn">Back</button>
            <button type="button" class="btn btn-success" id="reviewBeforeSaveBtn">
              <i class="fas fa-eye me-1"></i>Review &amp; Save
            </button>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Enrollment Review Modal: summary before final save -->
<div class="modal fade" id="enrollmentReviewModal" tabindex="-1" aria-labelledby="enrollmentReviewLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header border-0 pb-0">
        <div class="d-flex align-items-center gap-2">
          <span class="rounded-circle bg-success-subtle d-flex align-items-center justify-content-center" style="width:38px;height:38px;">
            <i class="fas fa-clipboard-check text-success" style="font-size:16px;"></i>
          </span>
          <h5 class="modal-title fw-bold mb-0" id="enrollmentReviewLabel">Review Enrollment Details</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pt-3">
        <p class="text-muted small mb-3">Please review the information below before saving. Click <strong>Confirm &amp; Save</strong> to finalize the enrollment.</p>

        <div class="row g-3">
          <!-- Student -->
          <div class="col-md-6">
            <div class="card border-light shadow-sm h-100">
              <div class="card-body">
                <h6 class="fw-semibold text-primary mb-3"><i class="fas fa-user me-1"></i>Student Information</h6>
                <table class="table table-sm table-borderless mb-0" style="font-size:0.875rem;">
                  <tbody>
                    <tr><th class="text-muted fw-normal" style="width:40%">Name</th><td id="rv_name" class="fw-semibold"></td></tr>
                    <tr><th class="text-muted fw-normal">LRN</th><td id="rv_lrn"></td></tr>
                    <tr><th class="text-muted fw-normal">Birth Date</th><td id="rv_birth_date"></td></tr>
                    <tr><th class="text-muted fw-normal">Gender</th><td id="rv_gender"></td></tr>
                    <tr><th class="text-muted fw-normal">Address</th><td id="rv_address"></td></tr>
                    <tr><th class="text-muted fw-normal">Grade to Enroll</th><td id="rv_grade_enroll"></td></tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Assignment -->
          <div class="col-md-6">
            <div class="card border-light shadow-sm h-100">
              <div class="card-body">
                <h6 class="fw-semibold text-success mb-3"><i class="fas fa-chalkboard-teacher me-1"></i>Assignment</h6>
                <table class="table table-sm table-borderless mb-0" style="font-size:0.875rem;">
                  <tbody>
                    <tr><th class="text-muted fw-normal" style="width:40%">School Year</th><td id="rv_school_year"></td></tr>
                    <tr><th class="text-muted fw-normal">Grade Level</th><td id="rv_assigned_grade"></td></tr>
                    <tr><th class="text-muted fw-normal">Section</th><td id="rv_assigned_section"></td></tr>
                    <tr><th class="text-muted fw-normal">Adviser</th><td id="rv_adviser"></td></tr>
                    <tr><th class="text-muted fw-normal">Seats</th><td id="rv_seats"></td></tr>
                    <tr><th class="text-muted fw-normal">Photo</th><td id="rv_photo"></td></tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Credentials -->
          <div class="col-12">
            <div class="card border-light shadow-sm">
              <div class="card-body">
                <h6 class="fw-semibold text-secondary mb-2"><i class="fas fa-file-alt me-1"></i>Credentials Checked</h6>
                <div id="rv_credentials" class="d-flex flex-wrap gap-2" style="font-size:0.85rem;"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer border-0 pt-1 gap-2">
        <button type="button" class="btn btn-outline-secondary flex-fill" data-bs-dismiss="modal">
          <i class="fas fa-arrow-left me-1"></i>Go Back &amp; Edit
        </button>
        <button type="button" class="btn btn-success flex-fill" id="confirmSaveBtn">
          <i class="fas fa-check me-1"></i>Confirm &amp; Save
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Transfer Question Modal: must answer before using the form -->
<div class="modal fade" id="transferQuestionModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="transferQuestionLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0 pb-0">
        <div class="d-flex align-items-center gap-2">
          <span class="rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center" style="width:38px;height:38px;">
            <i class="ti ti-school text-primary" style="font-size:18px;"></i>
          </span>
          <h5 class="modal-title fw-bold mb-0" id="transferQuestionLabel">One Quick Question</h5>
        </div>
      </div>
      <div class="modal-body pt-3 pb-2">
        <p class="fw-semibold mb-1">Is this student transferring from another school?</p>
        <p class="text-muted small mb-0">Your answer determines which credentials are required. Transfer students must present a Good Moral Certificate and Form 138.</p>
      </div>
      <div class="modal-footer border-0 pt-1 gap-2">
        <button type="button" id="transferAnswerNo" class="btn btn-outline-secondary flex-fill">
          <i class="ti ti-x me-1"></i>No, not transferring
        </button>
        <button type="button" id="transferAnswerYes" class="btn btn-success flex-fill">
          <i class="ti ti-check me-1"></i>Yes, transferring
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Adviser Required Modal: blocks Save until the selected section has an adviser -->
<div class="modal fade" id="adviserRequiredModal" tabindex="-1" aria-labelledby="adviserRequiredLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0 pb-0">
        <div class="d-flex align-items-center gap-2">
          <span class="rounded-circle bg-warning-subtle d-flex align-items-center justify-content-center" style="width:38px;height:38px;">
            <i class="fas fa-exclamation-triangle text-warning" style="font-size:16px;"></i>
          </span>
          <h5 class="modal-title fw-bold mb-0" id="adviserRequiredLabel">Adviser Required</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pt-3 pb-2">
        <p class="fw-semibold mb-1" id="adviserRequiredSectionLabel">This section doesn't have an adviser assigned yet.</p>
        <p class="text-muted small mb-0">An adviser must be assigned to this section before the enrollment can be saved. Would you like to assign one now?</p>
      </div>
      <div class="modal-footer border-0 pt-1 gap-2">
        <button type="button" class="btn btn-outline-secondary flex-fill" data-bs-dismiss="modal">Not now</button>
        <button type="button" id="adviserRequiredAssignBtn" class="btn btn-primary flex-fill">
          <i class="fas fa-user-check me-1"></i>Yes, assign adviser
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Assign Adviser Modal: assign a teacher without leaving the enrollment form -->
<div class="modal fade" id="assignAdviserInlineModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="assignAdviserInlineLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="assignAdviserInlineLabel">Assign Section Adviser</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="assignAdviserInlineError" class="alert alert-danger py-2 d-none" role="alert"></div>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Grade</label>
            <input type="text" id="assignAdviserInlineGrade" class="form-control" readonly>
          </div>
          <div class="col-md-6">
            <label class="form-label">Section</label>
            <input type="text" id="assignAdviserInlineSection" class="form-control" readonly>
          </div>
          <div class="col-12">
            <label class="form-label">Teacher</label>
            <select id="assignAdviserInlineTeacher" class="form-select" required>
              <option value="">Loading teachers...</option>
            </select>
            <small class="text-muted">Showing teachers already teaching under this grade level.</small>
          </div>
          <div class="col-md-6">
            <label class="form-label">School Year</label>
            <input type="text" id="assignAdviserInlineSchoolYear" class="form-control" pattern="\d{4}-\d{4}" title="Use format YYYY-YYYY." required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Term</label>
            <input type="text" id="assignAdviserInlineTerm" class="form-control" value="Whole Year" required>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" id="assignAdviserInlineSubmitBtn" class="btn btn-primary">
          <span id="assignAdviserInlineSubmitText">Assign Adviser</span>
          <span id="assignAdviserInlineSpinner" class="spinner-border spinner-border-sm d-none ms-1" role="status" aria-hidden="true"></span>
        </button>
      </div>
    </div>
  </div>
</div>

<script>
  (function () {
    const form = document.getElementById('enrollmentForm');
    const nextBtn = document.getElementById('nextStepBtn');
    const backBtn = document.getElementById('backStepBtn');
    const panes = document.querySelectorAll('[data-step-pane]');
    const headers = document.querySelectorAll('[data-step-header]');
    const requestedGrade = document.querySelector('[name="grade_level_to_enroll"]');
    const assignedGrade = document.getElementById('assignedGradeLevelId');
    const assignedGradeDisplay = document.getElementById('assignedGradeLevelDisplay');
    const assignedSection = document.querySelector('[name="assigned_section_id"]');
    const credentialsPresentedGroup = document.getElementById('credentialsPresentedGroup');
    const transferCredentialsGroup = document.getElementById('transferCredentialsGroup');
    const incomingGradeOneGroup = document.getElementById('incomingGradeOneGroup');
    const initialStep = <?= (int) $initialStep ?>;
    let currentStep = initialStep;
    let pendingAdviserSectionOption = null;
    const csrfName = '<?= csrf_token() ?>';
    const teachersByGradeUrl = '<?= base_url('admin/academic-management/teachers-by-grade/') ?>';
    const assignAdviserUrl = '<?= base_url('admin/academic-management/advisers/assign') ?>';

    const requirementItems = Array.from(document.querySelectorAll('[data-requirement-code]')).map((slot) => ({
      slot,
      code: slot.getAttribute('data-requirement-code'),
      statusIcon: slot.querySelector('[data-requirement-status-icon]'),
      statusText: slot.querySelector('[data-requirement-status-text]'),
      uploadWrapper: slot.querySelector('[data-requirement-upload-wrapper]'),
      uploadInput: slot.querySelector('input[type="file"]'),
        fileName: slot.querySelector('[data-requirement-file-name]'),
    }));

    const requiredCodesByGroup = {
      credentials: ['birth_certificate', 'municipal_birth_certificate', 'sf10', 'sf9', 'diploma'],
      transfer: ['good_moral', 'form_138'],
      grade1: ['for_grade1_ecd', 'for_grade1_sf9', 'for_grade1_sf10', 'for_grade1_diploma', 'for_grade1_birth_certificate'],
    };

    function showStep(step) {
      panes.forEach((pane) => {
        pane.classList.toggle('active', pane.getAttribute('data-step-pane') === String(step));
      });

      headers.forEach((header) => {
        header.classList.toggle('active', header.getAttribute('data-step-header') === String(step));
      });

      currentStep = step;
    }

    function focusAndScrollToField(field) {
      if (!field) {
        return;
      }

      const pane = field.closest('[data-step-pane]');
      if (pane) {
        const targetStep = Number(pane.getAttribute('data-step-pane'));

        if (!Number.isNaN(targetStep) && currentStep !== targetStep) {
          showStep(targetStep);
        }
      }

      const top = field.getBoundingClientRect().top + window.pageYOffset - 120;
      window.scrollTo({ top: Math.max(top, 0), behavior: 'smooth' });
      field.focus({ preventScroll: true });
    }

    function showFirstInvalidField(container) {
      const invalidField = container.querySelector('input:invalid, select:invalid, textarea:invalid');

      if (!invalidField) {
        return false;
      }

      focusAndScrollToField(invalidField);
      invalidField.reportValidity();

      return true;
    }

    function focusFirstServerErrorField() {
      const field = form.querySelector('.is-invalid');

      if (!field) {
        return;
      }

      focusAndScrollToField(field);
    }

    function showFieldError(field, message) {
      clearFieldError(field);
      field.classList.add('is-invalid');
      const feedback = document.createElement('div');
      feedback.className = 'invalid-feedback d-block enroll-field-error';
      feedback.textContent = message;
      field.insertAdjacentElement('afterend', feedback);
    }

    function clearFieldError(field) {
      field.classList.remove('is-invalid');
      const existing = field.parentElement && field.parentElement.querySelector('.enroll-field-error');
      if (existing) existing.remove();
    }

    function validateGuardians() {
      const groups = [
        {
          label: 'Father',
          fields: [
            { el: form.querySelector('[name="father_first_name"]'),  msg: 'Father First Name is required.' },
            { el: form.querySelector('[name="father_middle_name"]'), msg: 'Father Middle Name is required.' },
            { el: form.querySelector('[name="father_last_name"]'),   msg: 'Father Last Name is required.' },
            { el: form.querySelector('[name="father_occupation"]'),  msg: 'Father Occupation is required.' },
          ],
        },
        {
          label: 'Mother',
          fields: [
            { el: form.querySelector('[name="mother_first_name"]'),  msg: 'Mother First Name is required.' },
            { el: form.querySelector('[name="mother_middle_name"]'), msg: 'Mother Middle Name is required.' },
            { el: form.querySelector('[name="mother_last_name"]'),   msg: 'Mother Last Name is required.' },
            { el: form.querySelector('[name="mother_occupation"]'),  msg: 'Mother Occupation is required.' },
          ],
        },
        {
          label: 'Guardian',
          fields: [
            { el: form.querySelector('[name="guardian_first_name"]'),  msg: 'Guardian First Name is required.' },
            { el: form.querySelector('[name="guardian_middle_name"]'), msg: 'Guardian Middle Name is required.' },
            { el: form.querySelector('[name="guardian_last_name"]'),   msg: 'Guardian Last Name is required.' },
            { el: form.querySelector('[name="guardian_occupation"]'),  msg: 'Guardian Occupation is required.' },
            { el: form.querySelector('[name="guardian_role"]'),        msg: 'Guardian Role is required.' },
          ],
        },
      ];

      // Clear previous errors first
      groups.forEach(({ fields }) => fields.forEach(({ el }) => el && clearFieldError(el)));

      const guardianGlobalError = document.getElementById('guardianGlobalError');
      if (guardianGlobalError) guardianGlobalError.innerHTML = '';

      let firstErrorField = null;

      groups.forEach(({ fields }) => {
        fields.forEach(({ el, msg }) => {
          if (!el) return;
          if (!el.value.trim()) {
            showFieldError(el, msg);
            if (!firstErrorField) firstErrorField = el;
          }
        });
      });

      if (firstErrorField) {
        focusAndScrollToField(firstErrorField);
        return false;
      }

      return true;
    }

    function validateBirthDate() {
      const birthDateField = form.querySelector('[name="birth_date"]');
      if (!birthDateField) {
        return true;
      }

      clearFieldError(birthDateField);

      if (!birthDateField.value) {
        return true;
      }

      const today = new Date();
      today.setHours(0, 0, 0, 0);
      const birthDate = new Date(birthDateField.value + 'T00:00:00');

      if (birthDate.getTime() > today.getTime()) {
        showFieldError(birthDateField, 'Birth Date cannot be a future date.');
        focusAndScrollToField(birthDateField);
        return false;
      }

      return true;
    }

    function validateStepOne() {
      const stepOne = document.querySelector('[data-step-pane="1"]');

      if (showFirstInvalidField(stepOne)) {
        return false;
      }

      if (!validateBirthDate()) {
        return false;
      }

      return validateGuardians();
    }

    function syncSectionOptions() {
      const selectedGrade = assignedGrade.value;
      const options = assignedSection.querySelectorAll('option[data-grade-level-id]');

      options.forEach((option) => {
        const matches = selectedGrade === '' || option.getAttribute('data-grade-level-id') === selectedGrade;
        option.hidden = !matches;
        option.disabled = !matches;
      });

      if (assignedSection.selectedOptions.length > 0 && assignedSection.selectedOptions[0].disabled) {
        assignedSection.value = '';
      }

      syncSectionInfoPanel();
    }

    function syncSectionInfoPanel() {
      const panel       = document.getElementById('sectionInfoPanel');
      const roomEl      = document.getElementById('sectionInfoRoom');
      const adviserEl   = document.getElementById('sectionInfoAdviser');
      const seatsEl     = document.getElementById('sectionInfoSeats');
      const fullWarning = document.getElementById('sectionFullWarning');
      const overrideCb  = document.getElementById('confirmFullOverride');

      if (!panel) return;

      const selected = assignedSection.selectedOptions.length > 0 ? assignedSection.selectedOptions[0] : null;

      if (!selected || selected.value === '') {
        panel.classList.add('d-none');
        if (fullWarning) fullWarning.classList.add('d-none');
        if (overrideCb)  overrideCb.checked = false;
        return;
      }

      const room      = selected.getAttribute('data-room') || '';
      const adviser   = selected.getAttribute('data-adviser') || '';
      const capacity  = parseInt(selected.getAttribute('data-capacity') || '0', 10);
      const enrolled  = parseInt(selected.getAttribute('data-enrolled') || '0', 10);
      const available = capacity > 0 ? Math.max(0, capacity - enrolled) : null;

      panel.classList.remove('d-none');
      if (roomEl)    roomEl.textContent    = room    !== '' ? '🚪 Room: '    + room    : '';
      if (adviserEl) adviserEl.textContent = adviser !== '' ? '👤 Adviser: ' + adviser : 'No adviser assigned yet';

      if (seatsEl) {
        if (available === null) {
          seatsEl.textContent = '';
        } else if (available === 0) {
          seatsEl.innerHTML = '🔴 <span class="text-danger">No available seats (' + enrolled + '/' + capacity + ' full)</span>';
        } else {
          const colour = available <= 5 ? 'text-warning' : 'text-success';
          seatsEl.innerHTML = '🟢 <span class="' + colour + '">' + available + ' seat' + (available === 1 ? '' : 's') + ' available (' + enrolled + '/' + capacity + ' enrolled)</span>';
        }
      }

      const isFull = available !== null && available === 0;
      if (fullWarning) fullWarning.classList.toggle('d-none', !isFull);
      if (!isFull && overrideCb) overrideCb.checked = false;
    }

    function getCsrfValue() {
      const field = form.querySelector('[name="' + csrfName + '"]');
      return field ? field.value : '';
    }

    function showAdviserRequiredModal(selectedOption) {
      pendingAdviserSectionOption = selectedOption;

      const label = document.getElementById('adviserRequiredSectionLabel');
      if (label) {
        label.textContent = 'The section "' + selectedOption.textContent.trim() + '" doesn\'t have an adviser assigned yet.';
      }

      const modalEl = document.getElementById('adviserRequiredModal');
      if (modalEl) {
        (bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl)).show();
      }
    }

    function loadAdviserTeacherOptions(gradeLevelId) {
      const select = document.getElementById('assignAdviserInlineTeacher');
      if (!select) return;

      select.innerHTML = '';
      const loadingOption = document.createElement('option');
      loadingOption.value = '';
      loadingOption.textContent = 'Loading teachers...';
      select.appendChild(loadingOption);

      const errorBox = document.getElementById('assignAdviserInlineError');
      const submitBtn = document.getElementById('assignAdviserInlineSubmitBtn');

      fetch(teachersByGradeUrl + encodeURIComponent(gradeLevelId), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
      })
        .then((res) => res.json())
        .then((data) => {
          const teachers = Array.isArray(data.teachers) ? data.teachers : [];
          select.innerHTML = '';

          const placeholder = document.createElement('option');
          placeholder.value = '';
          placeholder.textContent = teachers.length > 0 ? 'Select teacher' : 'No teachers scheduled for this grade level';
          select.appendChild(placeholder);

          teachers.forEach((teacher) => {
            const option = document.createElement('option');
            option.value = teacher.teacher_id;
            option.textContent = ((teacher.first_name || '') + ' ' + (teacher.last_name || '')).trim();
            select.appendChild(option);
          });

          const noTeachers = teachers.length === 0;
          select.disabled = noTeachers;
          if (submitBtn) submitBtn.disabled = noTeachers;
          if (errorBox) {
            if (noTeachers) {
              errorBox.textContent = 'No teachers are scheduled under this grade level yet. Add this teacher to Teacher Scheduling first, then come back to assign the adviser.';
              errorBox.classList.remove('d-none');
            } else {
              errorBox.classList.add('d-none');
              errorBox.textContent = '';
            }
          }
        })
        .catch(() => {
          select.innerHTML = '';
          const errorOption = document.createElement('option');
          errorOption.value = '';
          errorOption.textContent = 'Unable to load teachers';
          select.appendChild(errorOption);
          select.disabled = true;
          if (submitBtn) submitBtn.disabled = true;
          if (errorBox) {
            errorBox.textContent = 'Unable to load teachers. Please try again.';
            errorBox.classList.remove('d-none');
          }
        });
    }

    function openAssignAdviserModal() {
      if (!pendingAdviserSectionOption) return;

      // Use "Grade Level to Enroll" (Step 1) as the single source of truth for which
      // grade level to look teachers up under — avoids ambiguity when multiple sections
      // share the same name across different grade levels (e.g. two "Section B"s).
      const gradeLevelId = assignedGrade ? assignedGrade.value : '';
      const schoolYearInput = form.querySelector('[name="school_year"]');
      const errorBox = document.getElementById('assignAdviserInlineError');

      document.getElementById('assignAdviserInlineGrade').value = assignedGradeDisplay ? assignedGradeDisplay.value : '';
      document.getElementById('assignAdviserInlineSection').value = pendingAdviserSectionOption.textContent.trim();
      document.getElementById('assignAdviserInlineSchoolYear').value = schoolYearInput ? schoolYearInput.value : '';
      document.getElementById('assignAdviserInlineTerm').value = 'Whole Year';
      if (errorBox) {
        errorBox.classList.add('d-none');
        errorBox.textContent = '';
      }

      loadAdviserTeacherOptions(gradeLevelId);

      const modalEl = document.getElementById('assignAdviserInlineModal');
      (bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl)).show();
    }

    function submitAdviserAssignment() {
      const teacherSelect = document.getElementById('assignAdviserInlineTeacher');
      const teacherId = teacherSelect ? teacherSelect.value : '';
      const schoolYear = document.getElementById('assignAdviserInlineSchoolYear').value.trim();
      const term = document.getElementById('assignAdviserInlineTerm').value.trim();
      const errorBox = document.getElementById('assignAdviserInlineError');
      const submitBtn = document.getElementById('assignAdviserInlineSubmitBtn');
      const spinner = document.getElementById('assignAdviserInlineSpinner');

      const showError = (message) => {
        if (errorBox) {
          errorBox.textContent = message;
          errorBox.classList.remove('d-none');
        }
      };

      if (errorBox) {
        errorBox.classList.add('d-none');
        errorBox.textContent = '';
      }

      if (!teacherId) {
        showError('Please select a teacher.');
        return;
      }

      if (!/^\d{4}-\d{4}$/.test(schoolYear)) {
        showError('School Year must be in YYYY-YYYY format.');
        return;
      }

      if (!pendingAdviserSectionOption) {
        showError('No section selected. Please close this dialog and try again.');
        return;
      }

      const body = new URLSearchParams();
      body.set('teacher_id', teacherId);
      body.set('section_id', pendingAdviserSectionOption.value);
      body.set('school_year', schoolYear);
      body.set('term', term || 'Whole Year');
      body.set(csrfName, getCsrfValue());

      submitBtn.disabled = true;
      if (spinner) spinner.classList.remove('d-none');

      fetch(assignAdviserUrl, {
        method: 'POST',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: body.toString(),
      })
        .then((res) => res.json())
        .then((data) => {
          submitBtn.disabled = false;
          if (spinner) spinner.classList.add('d-none');

          if (!data.success) {
            showError(data.message || 'Unable to assign adviser.');
            return;
          }

          pendingAdviserSectionOption.setAttribute('data-adviser', data.teacher_name || '');
          syncSectionInfoPanel();

          const modalEl = document.getElementById('assignAdviserInlineModal');
          const instance = bootstrap.Modal.getInstance(modalEl);
          if (instance) instance.hide();
        })
        .catch(() => {
          submitBtn.disabled = false;
          if (spinner) spinner.classList.add('d-none');
          showError('Something went wrong. Please try again.');
        });
    }

    function setGroupCheckboxState(container, enabled) {
      if (!container) {
        return;
      }

      const checkboxes = container.querySelectorAll('input[type="checkbox"]');

      checkboxes.forEach((checkbox) => {
        checkbox.disabled = !enabled;

        if (!enabled) {
          checkbox.checked = false;
        }
      });
    }

    function getSelectedRequirementCodes() {
      const selectedOption = requestedGrade && requestedGrade.selectedOptions.length > 0 ? requestedGrade.selectedOptions[0] : null;
      const isGradeOne = selectedOption ? selectedOption.getAttribute('data-is-grade1') === '1' : false;
      const mainCodes = isGradeOne ? requiredCodesByGroup.grade1 : requiredCodesByGroup.credentials;
      const codes = [...mainCodes, ...requiredCodesByGroup.transfer];
      return codes.filter((code) => {
        const checkbox = form.querySelector('[name="' + code + '"]');
        return checkbox && checkbox.checked;
      });
    }

    function syncRequirementUploads() {
      const selectedCodes = new Set(getSelectedRequirementCodes());

      requirementItems.forEach(({ code, statusIcon, statusText, uploadWrapper, uploadInput, fileName }) => {
        const isSelected = selectedCodes.has(code);

        if (statusIcon) {
          statusIcon.classList.toggle('present', isSelected);
          statusIcon.classList.toggle('missing', !isSelected);
          statusIcon.textContent = isSelected ? '\u2713' : '\u2716';
        }

        if (statusText) {
          statusText.textContent = isSelected ? 'Selected' : 'Not selected';
        }

        if (uploadWrapper) {
          uploadWrapper.classList.toggle('d-none', !isSelected);
        }

        if (uploadInput) {
          uploadInput.disabled = !isSelected;

          if (!isSelected) {
            uploadInput.value = '';
          }
        }

        if (fileName) {
          const currentFile = uploadInput && uploadInput.files && uploadInput.files.length > 0 ? uploadInput.files[0].name : 'No file selected';
          fileName.textContent = isSelected ? currentFile : 'No file selected';
        }
      });
    }

    function syncCredentialApplicability() {
      if (!requestedGrade) {
        return;
      }

      const selectedOption = requestedGrade.selectedOptions.length > 0 ? requestedGrade.selectedOptions[0] : null;
      const isGradeOne = selectedOption ? selectedOption.getAttribute('data-is-grade1') === '1' : false;

      // Grade 1 uses the dedicated incoming section instead of regular credentials.
      setGroupCheckboxState(credentialsPresentedGroup, !isGradeOne);
      setGroupCheckboxState(incomingGradeOneGroup, isGradeOne);
      // Transfer Credentials follow the transfer question answer, not grade level.
      syncTransferCredentials();
    }

    function syncTransferCredentials() {
      var yesRadio  = document.getElementById('isTransferringYes');
      var noRadio   = document.getElementById('isTransferringNo');
      var overlay   = document.getElementById('transferCredentialsOverlay');
      var badge     = document.getElementById('transferStatusBadge');
      var isYes     = yesRadio && yesRadio.checked;
      var isNo      = noRadio  && noRadio.checked;

      if (transferCredentialsGroup) {
        var checkboxes = Array.from(transferCredentialsGroup.querySelectorAll('input[type="checkbox"]'));
        if (isYes) {
          checkboxes.forEach(function (cb) { cb.disabled = false; });
          if (overlay) overlay.style.display = 'none';
          if (badge)   { badge.textContent = 'Transferring'; badge.className = 'badge bg-success fs-6'; }
        } else {
          checkboxes.forEach(function (cb) { cb.disabled = true; cb.checked = false; });
          if (overlay) overlay.style.display = isNo ? 'block' : 'none';
          if (badge)   { badge.textContent = isNo ? 'Not Transferring' : ''; badge.className = isNo ? 'badge bg-secondary fs-6' : 'badge fs-6'; }
        }
      }
      syncRequirementUploads();
    }

    nextBtn.addEventListener('click', function () {
      if (!validateStepOne()) {
        return;
      }

      const selectedGradeOption = requestedGrade.selectedOptions.length > 0 ? requestedGrade.selectedOptions[0] : null;

      assignedGrade.value = requestedGrade.value;
      if (assignedGradeDisplay) {
        assignedGradeDisplay.value = selectedGradeOption ? selectedGradeOption.textContent.trim() : '';
      }

      syncSectionOptions();
      showStep(2);
    });

    backBtn.addEventListener('click', function () {
      showStep(1);
    });

    requestedGrade.addEventListener('change', function () {
      syncCredentialApplicability();
      syncRequirementUploads();
    });

    assignedSection.addEventListener('change', syncSectionInfoPanel);

    form.querySelectorAll('input[type="checkbox"][name="birth_certificate"], input[type="checkbox"][name="municipal_birth_certificate"], input[type="checkbox"][name="sf10"], input[type="checkbox"][name="sf9"], input[type="checkbox"][name="diploma"], input[type="checkbox"][name="good_moral"], input[type="checkbox"][name="form_138"], input[type="checkbox"][name="for_grade1_ecd"], input[type="checkbox"][name="for_grade1_sf9"], input[type="checkbox"][name="for_grade1_sf10"], input[type="checkbox"][name="for_grade1_diploma"], input[type="checkbox"][name="for_grade1_birth_certificate"]').forEach((checkbox) => {
      checkbox.addEventListener('change', syncRequirementUploads);
    });

    requirementItems.forEach(({ uploadInput }) => {
      if (uploadInput) {
        uploadInput.addEventListener('change', syncRequirementUploads);
      }
    });

    function validateSchoolYear() {
      const schoolYearField = form.querySelector('[name="school_year"]');
      if (!schoolYearField) {
        return true;
      }

      clearFieldError(schoolYearField);

      const match = schoolYearField.value.trim().match(/^(\d{4})-(\d{4})$/);
      if (!match) {
        return true;
      }

      const start = parseInt(match[1], 10);
      const end = parseInt(match[2], 10);

      if (end !== start + 1) {
        showFieldError(schoolYearField, 'School Year must be consecutive years (example: 2025-2026).');
        focusAndScrollToField(schoolYearField);
        return false;
      }

      return true;
    }

    form.addEventListener('submit', function (event) {
      // Only allow submission initiated by confirmSaveBtn (form.submit()).
      // Block any other submit attempt (e.g. Enter key on step 2).
      if (currentStep !== 2) {
        event.preventDefault();
      }
    });

    // ── Review & Save button ─────────────────────────────────────────
    const reviewBtn = document.getElementById('reviewBeforeSaveBtn');
    const confirmSaveBtn = document.getElementById('confirmSaveBtn');

    if (reviewBtn) {
      reviewBtn.addEventListener('click', function () {
        // 1. HTML5 validity on step 2
        if (!form.checkValidity()) {
          showFirstInvalidField(form);
          return;
        }

        // 2. School year consecutive
        if (!validateSchoolYear()) return;

        // 3. Adviser required
        const selected = assignedSection.selectedOptions.length > 0 ? assignedSection.selectedOptions[0] : null;
        if (selected && selected.value !== '' && (selected.getAttribute('data-adviser') || '') === '') {
          showAdviserRequiredModal(selected);
          return;
        }

        // 4. Full room override
        const capacity  = selected ? parseInt(selected.getAttribute('data-capacity') || '0', 10) : 0;
        const enrolled  = selected ? parseInt(selected.getAttribute('data-enrolled') || '0', 10) : 0;
        const available = capacity > 0 ? Math.max(0, capacity - enrolled) : null;
        const overrideCb = document.getElementById('confirmFullOverride');
        if (available !== null && available === 0 && (!overrideCb || !overrideCb.checked)) {
          const warning = document.getElementById('sectionFullWarning');
          if (warning) { warning.classList.remove('d-none'); warning.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
          return;
        }

        // 5. Populate review modal
        const v = function (name) {
          const el = form.querySelector('[name="' + name + '"]');
          return el ? el.value.trim() : '';
        };

        const firstName  = v('first_name');
        const middleName = v('middle_name');
        const lastName   = v('last_name');
        document.getElementById('rv_name').textContent =
          [firstName, middleName, lastName].filter(Boolean).join(' ') || 'None';

        document.getElementById('rv_lrn').textContent        = v('lrn')        || 'None';
        document.getElementById('rv_birth_date').textContent = v('birth_date')  || 'None';
        document.getElementById('rv_gender').textContent     = v('gender')      || 'None';
        document.getElementById('rv_address').textContent    = v('address')     || 'None';

        const gradeEnrollEl = form.querySelector('[name="grade_level_to_enroll"]');
        document.getElementById('rv_grade_enroll').textContent =
          gradeEnrollEl && gradeEnrollEl.selectedOptions.length > 0
            ? gradeEnrollEl.selectedOptions[0].textContent.trim() : 'None';

        document.getElementById('rv_school_year').textContent    = v('school_year') || 'None';
        document.getElementById('rv_assigned_grade').textContent =
          (assignedGradeDisplay ? assignedGradeDisplay.value : '') || 'None';
        document.getElementById('rv_assigned_section').textContent =
          selected && selected.value ? selected.textContent.replace(/\s*—\s*\d+\/\d+\s*seats/, '').trim() : 'None';
        document.getElementById('rv_adviser').textContent =
          (selected ? selected.getAttribute('data-adviser') : '') || 'None';

        const rvSeats = document.getElementById('rv_seats');
        if (available === null) {
          rvSeats.textContent = 'None';
        } else if (available === 0) {
          rvSeats.innerHTML = '<span class="badge bg-danger">Full (' + enrolled + '/' + capacity + ')</span>';
        } else {
          rvSeats.innerHTML = '<span class="badge bg-success">' + available + ' available (' + enrolled + '/' + capacity + ')</span>';
        }

        const photoInput = form.querySelector('[name="student_photo"]');
        document.getElementById('rv_photo').textContent =
          photoInput && photoInput.files && photoInput.files.length > 0
            ? photoInput.files[0].name : 'No photo selected';

        // Credentials checked
        const credNames = {
          birth_certificate: 'Birth Certificate', municipal_birth_certificate: 'Municipal Birth Cert.',
          sf10: 'SF10', sf9: 'SF9', diploma: 'Diploma',
          good_moral: 'Good Moral', form_138: 'Form 138',
          for_grade1_ecd: 'ECD', for_grade1_sf9: 'SF9 (G1)', for_grade1_sf10: 'SF10 (G1)',
          for_grade1_diploma: 'Diploma (G1)', for_grade1_birth_certificate: 'Birth Cert. (G1)',
        };
        const rvCreds = document.getElementById('rv_credentials');
        rvCreds.innerHTML = '';
        let anyChecked = false;
        Object.entries(credNames).forEach(function ([code, label]) {
          const cb = form.querySelector('[name="' + code + '"]');
          if (cb && cb.checked && !cb.disabled) {
            anyChecked = true;
            const badge = document.createElement('span');
            badge.className = 'badge bg-success-subtle text-success border border-success-subtle';
            badge.textContent = label;
            rvCreds.appendChild(badge);
          }
        });
        if (!anyChecked) {
          rvCreds.innerHTML = '<span class="text-muted small">None checked</span>';
        }

        // Show modal
        const modalEl = document.getElementById('enrollmentReviewModal');
        (bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl)).show();
      });
    }

    if (confirmSaveBtn) {
      confirmSaveBtn.addEventListener('click', function () {
        const modalEl = document.getElementById('enrollmentReviewModal');
        const instance = bootstrap.Modal.getInstance(modalEl);
        if (instance) instance.hide();
        form.submit();
      });
    }

    syncSectionOptions();
    syncCredentialApplicability();
    syncRequirementUploads();
    showStep(initialStep);
    focusFirstServerErrorField();

    // Wire modal buttons immediately (elements exist in DOM, Bootstrap not needed yet).
    document.getElementById('transferAnswerYes').addEventListener('click', function () {
      document.getElementById('isTransferringYes').checked = true;
      syncTransferCredentials();
      bootstrap.Modal.getInstance(document.getElementById('transferQuestionModal')).hide();
    });

    document.getElementById('transferAnswerNo').addEventListener('click', function () {
      document.getElementById('isTransferringNo').checked = true;
      syncTransferCredentials();
      bootstrap.Modal.getInstance(document.getElementById('transferQuestionModal')).hide();
    });

    document.getElementById('adviserRequiredAssignBtn').addEventListener('click', function () {
      const modalEl = document.getElementById('adviserRequiredModal');
      const instance = bootstrap.Modal.getInstance(modalEl);
      if (instance) instance.hide();

      openAssignAdviserModal();
    });

    document.getElementById('assignAdviserInlineSubmitBtn').addEventListener('click', submitAdviserAssignment);

    // Bootstrap loads after this script (footer.php), so defer the .show() call.
    window.addEventListener('load', function () {
      var yesRadio = document.getElementById('isTransferringYes');
      var noRadio  = document.getElementById('isTransferringNo');
      if (initialStep === 1 && yesRadio && noRadio && !yesRadio.checked && !noRadio.checked) {
        var transferModalEl = document.getElementById('transferQuestionModal');
        if (transferModalEl) {
          new bootstrap.Modal(transferModalEl, { backdrop: 'static', keyboard: false }).show();
        }
      }
    });
  })();
</script>

