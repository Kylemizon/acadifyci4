<?php
$gradeLevels = $gradeLevels ?? [];
$teachers = $teachers ?? [];
?>

<!-- Create Section Modal -->
<div class="modal fade" id="sectionCreateModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add New Section</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?= base_url('admin/academic-management/sections/store') ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="mb-3">
            <label for="createSectionGradeLabel" class="form-label">Grade Level</label>
            <input type="text" class="form-control" id="createSectionGradeLabel" value="" readonly>
            <input type="hidden" id="createSectionGrade" name="grade_level_id" value="">
          </div>
          <div class="mb-3">
            <label for="createSectionName" class="form-label">Section Name</label>
            <input type="text" class="form-control" id="createSectionName" name="section_name" placeholder="e.g., 10-A" required>
          </div>
          <div class="mb-3">
            <label for="createSectionAdviser" class="form-label">Adviser</label>
            <select class="form-select" id="createSectionAdviser" name="adviser" required>
              <option value="">Select Adviser</option>
              <?php foreach ($teachers as $teacher): ?>
                <?php
                  $teacherName = trim((string) (($teacher['first_name'] ?? '') . ' ' . ($teacher['last_name'] ?? '')));
                ?>
                <option value="<?= esc($teacherName) ?>"><?= esc($teacherName) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="createSectionCapacity" class="form-label">Capacity (Optional)</label>
            <input type="number" class="form-control" id="createSectionCapacity" name="capacity" placeholder="e.g., 50" min="1">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Add Section</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Section Modals -->
<?php
// Get all sections from the gradeLevels array
$allSections = [];
foreach ($gradeLevels as $gradeLevel) {
    $sections = $gradeLevel['sections'] ?? [];
    foreach ($sections as $section) {
        $allSections[] = $section;
    }
}
?>

<?php foreach ($allSections as $section): ?>
  <?php
    $sectionId = (int) ($section['section_id'] ?? 0);
    $sectionName = (string) ($section['section_name'] ?? '');
    $gradeLevelId = (int) ($section['grade_level_id'] ?? 0);
    $adviser = (string) ($section['adviser'] ?? '');
    $capacity = (int) ($section['capacity'] ?? 0);
  ?>
  <div class="modal fade" id="sectionEditModal<?= $sectionId ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Section</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="<?= base_url('admin/academic-management/sections/update/' . $sectionId) ?>" method="post">
          <?= csrf_field() ?>
          <div class="modal-body">
            <div class="mb-3">
              <label for="editSectionGrade<?= $sectionId ?>" class="form-label">Grade Level</label>
              <select class="form-select" id="editSectionGrade<?= $sectionId ?>" name="grade_level_id" required>
                <option value="">Select Grade Level</option>
                <?php foreach ($gradeLevels as $gradeLevel): ?>
                  <?php $gId = (int) ($gradeLevel['grade_level_id'] ?? 0); ?>
                  <option value="<?= $gId ?>" <?= $gId === $gradeLevelId ? 'selected' : '' ?>>
                    <?= esc((string) ($gradeLevel['grade_name'] ?? '')) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-3">
              <label for="editSectionName<?= $sectionId ?>" class="form-label">Section Name</label>
              <input type="text" class="form-control" id="editSectionName<?= $sectionId ?>" name="section_name" value="<?= esc($sectionName) ?>" required>
            </div>
            <div class="mb-3">
              <label for="editSectionAdviser<?= $sectionId ?>" class="form-label">Adviser</label>
              <select class="form-select" id="editSectionAdviser<?= $sectionId ?>" name="adviser" required>
                <option value="">Select Adviser</option>
                <?php if ($adviser !== '' && ! in_array($adviser, array_map(function ($teacher) {
                    return trim((string) (($teacher['first_name'] ?? '') . ' ' . ($teacher['last_name'] ?? '')));
                }, $teachers), true)): ?>
                  <option value="<?= esc($adviser) ?>" selected><?= esc($adviser) ?></option>
                <?php endif; ?>
                <?php foreach ($teachers as $teacher): ?>
                  <?php
                    $teacherName = trim((string) (($teacher['first_name'] ?? '') . ' ' . ($teacher['last_name'] ?? '')));
                  ?>
                  <option value="<?= esc($teacherName) ?>" <?= $teacherName === $adviser ? 'selected' : '' ?>>
                    <?= esc($teacherName) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-3">
              <label for="editSectionCapacity<?= $sectionId ?>" class="form-label">Capacity (Optional)</label>
              <input type="number" class="form-control" id="editSectionCapacity<?= $sectionId ?>" name="capacity" value="<?= $capacity > 0 ? $capacity : '' ?>" min="1">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Update Section</button>
          </div>
        </form>
      </div>
    </div>
  </div>
<?php endforeach; ?>
