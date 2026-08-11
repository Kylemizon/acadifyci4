<?php
$student       = $datasets['student'] ?? [];
$profile       = $datasets['profile'] ?? [];
$guardians     = $datasets['guardians'] ?? [];
$profileErrors = $datasets['profileErrors'] ?? [];

// Helper: get old input value, fallback to DB value
$val = fn(string $key, array $src, string $fallback = '') =>
    esc((string) old($key, (string) ($src[$key] ?? $fallback)));

$photoPath = (string) ($profile['photo'] ?? '');
$photoFile = $photoPath ? basename($photoPath) : '';
?>

<?php if (! empty($profileErrors)): ?>
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    Please fix the fields marked below.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

<form method="post" action="<?= site_url('student/profile/update') ?>">
<?= csrf_field() ?>

<!-- ── Student Header ─────────────────────────────────────────────── -->
<div class="card card-soft mb-3">
  <div class="card-body d-flex align-items-center gap-3">
    <?php if ($photoFile): ?>
      <img src="<?= esc(site_url('student/photo/' . rawurlencode($photoFile))) ?>"
           alt="Photo"
           class="rounded-circle object-fit-cover border"
           style="width:72px;height:72px;flex-shrink:0;">
    <?php else: ?>
      <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white fw-bold"
           style="width:72px;height:72px;font-size:1.6rem;flex-shrink:0;">
        <?= esc(strtoupper(substr((string)($student['first_name'] ?? 'S'), 0, 1))) ?>
      </div>
    <?php endif; ?>
    <div>
      <h5 class="mb-0 fw-semibold">
        <?= esc(trim(($student['first_name'] ?? '') . ' ' . ($student['mid_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))) ?>
      </h5>
      <div class="text-muted small">Student No. <?= esc((string)($student['student_no'] ?? 'None')) ?></div>
      <div class="d-flex gap-2 mt-1 flex-wrap">
        <?php if (!empty($student['grade_name'])): ?>
          <span class="badge bg-primary"><?= esc((string)$student['grade_name']) ?></span>
        <?php endif; ?>
        <?php if (!empty($student['section_name'])): ?>
          <span class="badge bg-secondary"><?= esc((string)$student['section_name']) ?></span>
        <?php endif; ?>
        <?php
          $statusColor = match((string)($student['status'] ?? '')) {
              'Active'    => 'success',
              'Inactive'  => 'warning',
              'Graduated' => 'info',
              default     => 'secondary',
          };
        ?>
        <span class="badge bg-<?= $statusColor ?>"><?= esc((string)($student['status'] ?? '')) ?></span>
      </div>
    </div>
  </div>
</div>

<!-- ── Personal Information ───────────────────────────────────────── -->
<div class="card card-soft mb-3">
  <div class="card-body">
    <h6 class="fw-semibold mb-3">Personal Information</h6>
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label">First Name <span class="text-danger">*</span></label>
        <input type="text" name="first_name"
               class="form-control <?= isset($profileErrors['first_name']) ? 'is-invalid' : '' ?>"
               value="<?= $val('first_name', $student) ?>">
        <?php if (isset($profileErrors['first_name'])): ?>
          <div class="invalid-feedback"><?= esc($profileErrors['first_name']) ?></div>
        <?php endif; ?>
      </div>
      <div class="col-md-4">
        <label class="form-label">Middle Name</label>
        <input type="text" name="mid_name" class="form-control"
               value="<?= $val('mid_name', $student) ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Last Name <span class="text-danger">*</span></label>
        <input type="text" name="last_name"
               class="form-control <?= isset($profileErrors['last_name']) ? 'is-invalid' : '' ?>"
               value="<?= $val('last_name', $student) ?>">
        <?php if (isset($profileErrors['last_name'])): ?>
          <div class="invalid-feedback"><?= esc($profileErrors['last_name']) ?></div>
        <?php endif; ?>
      </div>

      <div class="col-md-3">
        <label class="form-label">Nickname</label>
        <input type="text" name="nickname" class="form-control"
               value="<?= $val('nickname', $profile) ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label">LRN</label>
        <input type="text" name="lrn" class="form-control"
               value="<?= $val('lrn', $profile) ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label">Student Type</label>
        <select name="student_type" class="form-select">
          <?php $stVal = (string) old('student_type', (string)($profile['student_type'] ?? '')); ?>
          <option value="">Select</option>
          <option value="New" <?= $stVal === 'New' ? 'selected' : '' ?>>New</option>
          <option value="Old" <?= $stVal === 'Old' ? 'selected' : '' ?>>Old</option>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">4Ps Member</label>
        <select name="four_ps_member" class="form-select">
          <?php $psVal = (string) old('four_ps_member', (string)($profile['four_ps_member'] ?? '')); ?>
          <option value="">Select</option>
          <option value="Yes" <?= $psVal === 'Yes' ? 'selected' : '' ?>>Yes</option>
          <option value="No"  <?= $psVal === 'No'  ? 'selected' : '' ?>>No</option>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Birth Date</label>
        <input type="date" name="birth_date" class="form-control"
               value="<?= $val('birth_date', $profile) ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Birth Place</label>
        <input type="text" name="birth_place" class="form-control"
               value="<?= $val('birth_place', $profile) ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Gender</label>
        <select name="gender" class="form-select">
          <?php $gVal = (string) old('gender', (string)($profile['gender'] ?? '')); ?>
          <option value="">Select</option>
          <option value="Male"   <?= $gVal === 'Male'   ? 'selected' : '' ?>>Male</option>
          <option value="Female" <?= $gVal === 'Female' ? 'selected' : '' ?>>Female</option>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Religion</label>
        <input type="text" name="religion" class="form-control"
               value="<?= $val('religion', $profile) ?>">
      </div>
      <div class="col-md-8">
        <label class="form-label">Address</label>
        <input type="text" name="address" class="form-control"
               value="<?= $val('address', $profile) ?>">
      </div>
    </div>
  </div>
</div>

<!-- ── Academic Background ────────────────────────────────────────── -->
<div class="card card-soft mb-3">
  <div class="card-body">
    <h6 class="fw-semibold mb-3">Academic Background</h6>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Last School Attended</label>
        <input type="text" name="last_school_attended" class="form-control"
               value="<?= $val('last_school_attended', $profile) ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label">Last School Year</label>
        <input type="text" name="last_school_year" class="form-control"
               placeholder="e.g. 2024-2025"
               value="<?= $val('last_school_year', $profile) ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label">General Average</label>
        <input type="number" step="0.01" min="0" max="100" name="general_average" class="form-control"
               value="<?= esc((string) old('general_average', (string)($profile['general_average'] ?? ''))) ?>">
      </div>
    </div>
  </div>
</div>

<!-- ── Parent / Guardian ──────────────────────────────────────────── -->
<div class="card card-soft mb-3">
  <div class="card-body">
    <h6 class="fw-semibold mb-3">Parent / Guardian</h6>

    <?php if (! empty($guardians)): ?>
      <div class="row g-3 mb-3">
        <?php foreach ($guardians as $g): ?>
          <div class="col-md-4">
            <div class="border rounded p-3 bg-light h-100">
              <div class="fw-semibold text-primary small mb-1"><?= esc((string)($g['guardian_type'] ?? '')) ?></div>
              <div class="fw-semibold"><?= esc(trim(($g['fname'] ?? '') . ' ' . ($g['mname'] ?? '') . ' ' . ($g['lname'] ?? ''))) ?></div>
              <?php if (!empty($g['occupation'])): ?>
                <div class="small text-muted"><?= esc((string)$g['occupation']) ?></div>
              <?php endif; ?>
              <?php if (!empty($g['contact_number'])): ?>
                <div class="small"><?= esc((string)$g['contact_number']) ?></div>
              <?php endif; ?>
              <?php if (!empty($g['relationship'])): ?>
                <div class="small text-muted">Relationship: <?= esc((string)$g['relationship']) ?></div>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <hr class="my-3">
    <?php endif; ?>

    <div class="row g-3">
      <div class="col-12"><p class="small text-muted mb-0">Father</p></div>
      <div class="col-md-4">
        <label class="form-label">Father's Name</label>
        <input type="text" name="father_name" class="form-control"
               value="<?= $val('father_name', $profile) ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Occupation</label>
        <input type="text" name="father_occupation" class="form-control"
               value="<?= $val('father_occupation', $profile) ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Contact Number</label>
        <input type="text" name="father_contact" class="form-control"
               value="<?= $val('father_contact', $profile) ?>">
      </div>

      <div class="col-12 mt-2"><p class="small text-muted mb-0">Mother</p></div>
      <div class="col-md-4">
        <label class="form-label">Mother's Name</label>
        <input type="text" name="mother_name" class="form-control"
               value="<?= $val('mother_name', $profile) ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Occupation</label>
        <input type="text" name="mother_occupation" class="form-control"
               value="<?= $val('mother_occupation', $profile) ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Contact Number</label>
        <input type="text" name="mother_contact" class="form-control"
               value="<?= $val('mother_contact', $profile) ?>">
      </div>
    </div>
  </div>
</div>


<div class="text-end mb-4">
  <button type="submit" class="btn btn-primary px-4">Save Changes</button>
</div>

</form>
