<?php
  $formAction = $formAction ?? base_url('admin/student-management/store');
  $gradeLevels = $gradeLevels ?? [];
  $sections = $sections ?? [];
  $old = $old ?? static fn (string $key, string $fallback = ''): string => (string) old($key, $fallback);
?>
<div class="modal fade" id="studentFormModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <form action="<?= esc($formAction) ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-header">
          <h5 class="modal-title">Add Student</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">LRN / Student ID</label>
              <input type="text" name="student_no" class="form-control" required value="<?= esc($old('student_no', '')) ?>" />
            </div>
            <div class="col-md-6">
              <label class="form-label">LRN (Optional)</label>
              <input type="text" name="lrn" class="form-control" value="<?= esc($old('lrn', '')) ?>" />
            </div>
            <div class="col-md-4">
              <label class="form-label">First Name</label>
              <input type="text" name="first_name" class="form-control" required value="<?= esc($old('first_name', '')) ?>" />
            </div>
            <div class="col-md-4">
              <label class="form-label">Middle Name</label>
              <input type="text" name="middle_name" class="form-control" value="<?= esc($old('middle_name', '')) ?>" />
            </div>
            <div class="col-md-4">
              <label class="form-label">Last Name</label>
              <input type="text" name="last_name" class="form-control" required value="<?= esc($old('last_name', '')) ?>" />
            </div>
            <div class="col-md-4">
              <label class="form-label">Gender</label>
              <?php $genderValue = $old('gender', ''); ?>
              <select name="gender" class="form-select" required>
                <option value="">Select</option>
                <option value="Male" <?= $genderValue === 'Male' ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= $genderValue === 'Female' ? 'selected' : '' ?>>Female</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Date of Birth</label>
              <input type="date" name="birth_date" class="form-control" required value="<?= esc($old('birth_date', '')) ?>" />
            </div>
            <div class="col-md-4">
              <label class="form-label">Contact Number</label>
              <input type="text" name="contact_number" class="form-control" value="<?= esc($old('contact_number', '')) ?>" />
            </div>
            <div class="col-12">
              <label class="form-label">Address</label>
              <textarea name="address" class="form-control" rows="2" required><?= esc($old('address', '')) ?></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required value="<?= esc($old('email', '')) ?>" />
            </div>
            <div class="col-md-3">
              <label class="form-label">Grade Level</label>
              <?php $gradeValue = (int) $old('grade_level_id', '0'); ?>
              <select name="grade_level_id" id="gradeLevelField" class="form-select" required>
                <option value="">Select</option>
                <?php foreach ($gradeLevels as $grade): ?>
                  <option value="<?= (int) ($grade['grade_level_id'] ?? 0) ?>" <?= $gradeValue === (int) ($grade['grade_level_id'] ?? 0) ? 'selected' : '' ?>>
                    <?= esc((string) ($grade['grade_name'] ?? '')) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Section</label>
              <?php $sectionValue = (int) $old('section_id', '0'); ?>
              <select name="section_id" id="sectionField" class="form-select" required>
                <option value="">Select</option>
                <?php foreach ($sections as $section): ?>
                  <option
                    value="<?= (int) ($section['section_id'] ?? 0) ?>"
                    data-grade-id="<?= (int) ($section['grade_level_id'] ?? 0) ?>"
                    <?= $sectionValue === (int) ($section['section_id'] ?? 0) ? 'selected' : '' ?>
                  >
                    <?= esc((string) ($section['section_name'] ?? '')) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Enrollment Status</label>
              <?php $statusValue = $old('status', 'Active'); ?>
              <select name="status" class="form-select" required>
                <option value="Active" <?= $statusValue === 'Active' ? 'selected' : '' ?>>Active</option>
                <option value="Graduated" <?= $statusValue === 'Graduated' ? 'selected' : '' ?>>Graduated</option>
                <option value="Inactive" <?= $statusValue === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save</button>
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>
