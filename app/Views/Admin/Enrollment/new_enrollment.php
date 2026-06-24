<?php
  $gradeLevels = $gradeLevels ?? [];
  $sections = $sections ?? [];
  $defaultSchoolYear = $defaultSchoolYear ?? '';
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
    <div class="page-header">
      <h3 class="fw-bold mb-3">New Enrollment</h3>
    </div>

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
              <input type="text" name="first_name" class="form-control<?= $inputClass('first_name') ?>" value="<?= esc($fieldValue('first_name')) ?>" maxlength="50" pattern="[A-Za-z][A-Za-z .'-]*" title="Use letters, spaces, period, apostrophe, or hyphen only." required>
              <?= $fieldFeedback('first_name') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Middle Name</label>
              <input type="text" name="middle_name" class="form-control<?= $inputClass('middle_name') ?>" value="<?= esc($fieldValue('middle_name')) ?>" maxlength="255" pattern="[A-Za-z][A-Za-z .'-]*" title="Use letters, spaces, period, apostrophe, or hyphen only.">
              <?= $fieldFeedback('middle_name') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Last Name</label>
              <input type="text" name="last_name" class="form-control<?= $inputClass('last_name') ?>" value="<?= esc($fieldValue('last_name')) ?>" maxlength="50" pattern="[A-Za-z][A-Za-z .'-]*" title="Use letters, spaces, period, apostrophe, or hyphen only." required>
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
          <div class="row g-3">
            <!-- Father name parts -->
            <div class="col-md-4">
              <label class="form-label">Father First Name</label>
              <input type="text" name="father_first_name" class="form-control<?= $inputClass('father_first_name') ?>" value="<?= esc($fieldValue('father_first_name')) ?>" maxlength="50">
              <?= $fieldFeedback('father_first_name') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Father Middle Name</label>
              <input type="text" name="father_middle_name" class="form-control<?= $inputClass('father_middle_name') ?>" value="<?= esc($fieldValue('father_middle_name')) ?>" maxlength="100">
              <?= $fieldFeedback('father_middle_name') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Father Last Name</label>
              <input type="text" name="father_last_name" class="form-control<?= $inputClass('father_last_name') ?>" value="<?= esc($fieldValue('father_last_name')) ?>" maxlength="50">
              <?= $fieldFeedback('father_last_name') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Father Occupation</label>
              <input type="text" name="father_occupation" class="form-control<?= $inputClass('father_occupation') ?>" value="<?= esc($fieldValue('father_occupation')) ?>" maxlength="100">
              <?= $fieldFeedback('father_occupation') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Father Contact</label>
              <input type="text" name="father_contact" class="form-control<?= $inputClass('father_contact') ?>" value="<?= esc($fieldValue('father_contact')) ?>" maxlength="20" pattern="[0-9+\-\s]{7,20}" title="Use 7 to 20 digits and optional +, - or spaces.">
              <?= $fieldFeedback('father_contact') ?>
            </div>

            <!-- Mother name parts -->
            <div class="col-md-4">
              <label class="form-label">Mother First Name</label>
              <input type="text" name="mother_first_name" class="form-control<?= $inputClass('mother_first_name') ?>" value="<?= esc($fieldValue('mother_first_name')) ?>" maxlength="50">
              <?= $fieldFeedback('mother_first_name') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Mother Middle Name</label>
              <input type="text" name="mother_middle_name" class="form-control<?= $inputClass('mother_middle_name') ?>" value="<?= esc($fieldValue('mother_middle_name')) ?>" maxlength="100">
              <?= $fieldFeedback('mother_middle_name') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Mother Last Name</label>
              <input type="text" name="mother_last_name" class="form-control<?= $inputClass('mother_last_name') ?>" value="<?= esc($fieldValue('mother_last_name')) ?>" maxlength="50">
              <?= $fieldFeedback('mother_last_name') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Mother Occupation</label>
              <input type="text" name="mother_occupation" class="form-control<?= $inputClass('mother_occupation') ?>" value="<?= esc($fieldValue('mother_occupation')) ?>" maxlength="100">
              <?= $fieldFeedback('mother_occupation') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Mother Contact</label>
              <input type="text" name="mother_contact" class="form-control<?= $inputClass('mother_contact') ?>" value="<?= esc($fieldValue('mother_contact')) ?>" maxlength="20" pattern="[0-9+\-\s]{7,20}" title="Use 7 to 20 digits and optional +, - or spaces.">
              <?= $fieldFeedback('mother_contact') ?>
            </div>

            <!-- Guardian name parts -->
            <div class="col-md-4">
              <label class="form-label">Guardian First Name</label>
              <input type="text" name="guardian_first_name" class="form-control<?= $inputClass('guardian_first_name') ?>" value="<?= esc($fieldValue('guardian_first_name')) ?>" maxlength="50">
              <?= $fieldFeedback('guardian_first_name') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Guardian Middle Name</label>
              <input type="text" name="guardian_middle_name" class="form-control<?= $inputClass('guardian_middle_name') ?>" value="<?= esc($fieldValue('guardian_middle_name')) ?>" maxlength="100">
              <?= $fieldFeedback('guardian_middle_name') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Guardian Last Name</label>
              <input type="text" name="guardian_last_name" class="form-control<?= $inputClass('guardian_last_name') ?>" value="<?= esc($fieldValue('guardian_last_name')) ?>" maxlength="50">
              <?= $fieldFeedback('guardian_last_name') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Guardian Occupation</label>
              <input type="text" name="guardian_occupation" class="form-control<?= $inputClass('guardian_occupation') ?>" value="<?= esc($fieldValue('guardian_occupation')) ?>" maxlength="100">
              <?= $fieldFeedback('guardian_occupation') ?>
            </div>
            <div class="col-md-2">
              <label class="form-label">Relationship</label>
              <input type="text" name="relationship" class="form-control<?= $inputClass('relationship') ?>" value="<?= esc($fieldValue('relationship')) ?>" maxlength="100">
              <?= $fieldFeedback('relationship') ?>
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
            <div class="col-md-4 form-check">
              <input class="form-check-input" type="checkbox" name="good_moral" id="good_moral" value="1" <?= $isChecked('good_moral') ? 'checked' : '' ?>>
              <label class="form-check-label" for="good_moral">Good Moral Certificate</label>
            </div>
            <div class="col-12">
              <small class="text-muted">This section is disabled when Grade 1 is selected.</small>
            </div>
          </div>

          <hr class="my-4">

          <h4 class="mb-3">For Incoming Grade 1</h4>
          <div class="row g-2" id="incomingGradeOneGroup">
            <div class="col-md-4 form-check">
              <input class="form-check-input" type="checkbox" name="form_138" id="form_138" value="1" <?= $isChecked('form_138') ? 'checked' : '' ?>>
              <label class="form-check-label" for="form_138">Form 138</label>
            </div>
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
              <select name="assigned_grade_level_id" class="form-select<?= $inputClass('assigned_grade_level_id') ?>" required>
                <option value="">Select grade level</option>
                <?php foreach ($gradeLevels as $gradeLevel): ?>
                  <option value="<?= esc((string) $gradeLevel['grade_level_id']) ?>" <?= $fieldValue('assigned_grade_level_id') == (string) $gradeLevel['grade_level_id'] ? 'selected' : '' ?>>
                    <?= esc($gradeLevel['grade_name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <?= $fieldFeedback('assigned_grade_level_id') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">Assign Section</label>
              <select name="assigned_section_id" class="form-select<?= $inputClass('assigned_section_id') ?>" required>
                <option value="">Select section</option>
                <?php foreach ($sections as $section): ?>
                  <option value="<?= esc((string) $section['section_id']) ?>" data-grade-level-id="<?= esc((string) $section['grade_level_id']) ?>" <?= $fieldValue('assigned_section_id') == (string) $section['section_id'] ? 'selected' : '' ?>>
                    <?= esc($section['grade_name'] . ' - ' . $section['section_name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <?= $fieldFeedback('assigned_section_id') ?>
            </div>
            <div class="col-md-6">
              <label class="form-label">Upload Student Photo</label>
              <input type="file" name="student_photo" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/*">
              <small class="text-muted">Accepted: JPG, JPEG, PNG, WEBP</small>
            </div>
          </div>

          <div class="d-flex justify-content-between mt-4">
            <button type="button" class="btn btn-outline-secondary" id="backStepBtn">Back</button>
            <button type="submit" class="btn btn-success">Save Enrollment</button>
          </div>
        </div>
      </div>
    </form>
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
    const assignedGrade = document.querySelector('[name="assigned_grade_level_id"]');
    const assignedSection = document.querySelector('[name="assigned_section_id"]');
    const credentialsPresentedGroup = document.getElementById('credentialsPresentedGroup');
    const incomingGradeOneGroup = document.getElementById('incomingGradeOneGroup');
    const initialStep = <?= (int) $initialStep ?>;
    let currentStep = initialStep;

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

    function validateStepOne() {
      const stepOne = document.querySelector('[data-step-pane="1"]');

      return !showFirstInvalidField(stepOne);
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

    function syncCredentialApplicability() {
      if (!requestedGrade) {
        return;
      }

      const selectedOption = requestedGrade.selectedOptions.length > 0 ? requestedGrade.selectedOptions[0] : null;
      const isGradeOne = selectedOption ? selectedOption.getAttribute('data-is-grade1') === '1' : false;

      // Grade 1 uses the dedicated incoming section instead of regular credentials.
      setGroupCheckboxState(credentialsPresentedGroup, !isGradeOne);
      setGroupCheckboxState(incomingGradeOneGroup, isGradeOne);
    }

    nextBtn.addEventListener('click', function () {
      if (!validateStepOne()) {
        return;
      }

      if (assignedGrade.value === '' && requestedGrade.value !== '') {
        assignedGrade.value = requestedGrade.value;
      }

      syncSectionOptions();
      showStep(2);
    });

    backBtn.addEventListener('click', function () {
      showStep(1);
    });

    assignedGrade.addEventListener('change', syncSectionOptions);
    requestedGrade.addEventListener('change', syncCredentialApplicability);

    form.addEventListener('submit', function (event) {
      if (currentStep !== 2) {
        event.preventDefault();
        return;
      }

      if (!form.checkValidity()) {
        event.preventDefault();
        showFirstInvalidField(form);
      }
    });

    syncSectionOptions();
    syncCredentialApplicability();
    showStep(initialStep);
    focusFirstServerErrorField();
  })();
</script>