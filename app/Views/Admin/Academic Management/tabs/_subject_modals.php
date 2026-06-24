<?php
$gradeLevels = $gradeLevels ?? [];
?>

<!-- Create Subject Modal -->
<div class="modal fade" id="subjectCreateModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add New Subject</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?= base_url('admin/academic-management/subjects/store') ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="mb-3">
            <label for="createSubjectGradeLabel" class="form-label">Grade Level</label>
            <input type="text" class="form-control" id="createSubjectGradeLabel" value="" readonly>
            <input type="hidden" id="createSubjectGrade" name="grade_level_id" value="">
          </div>
          <div class="mb-3">
            <label for="createSubjectCode" class="form-label">Subject Code</label>
            <input type="text" class="form-control" id="createSubjectCode" name="subject_code" placeholder="e.g., ENG101">
          </div>
          <div class="mb-3">
            <label for="createSubjectName" class="form-label">Subject Name</label>
            <input type="text" class="form-control" id="createSubjectName" name="subject_name" placeholder="e.g., English Literature" required>
          </div>
          <div class="mb-3">
            <label for="createSubjectType" class="form-label">Subject Type</label>
            <select class="form-select" id="createSubjectType" name="subject_type">
              <option value="Core">Core</option>
              <option value="Elective">Elective</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Add Subject</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Subject Modals -->
<?php
// Get all subjects from the gradeLevels array
$allSubjects = [];
foreach ($gradeLevels as $gradeLevel) {
    $subjects = $gradeLevel['subjects'] ?? [];
    foreach ($subjects as $subject) {
        $allSubjects[] = $subject;
    }
}
?>

<?php foreach ($allSubjects as $subject): ?>
  <?php
    $subjectId = (int) ($subject['subject_id'] ?? 0);
    $subjectName = (string) ($subject['subject_name'] ?? '');
    $gradeLevelId = (int) ($subject['grade_level_id'] ?? 0);
    $subjectCode = (string) ($subject['subject_code'] ?? '');
    $subjectType = (string) ($subject['subject_type'] ?? 'Core');
  ?>
  <div class="modal fade" id="subjectEditModal<?= $subjectId ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Subject</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="<?= base_url('admin/academic-management/subjects/update/' . $subjectId) ?>" method="post">
          <?= csrf_field() ?>
          <div class="modal-body">
            <div class="mb-3">
              <label for="editSubjectGrade<?= $subjectId ?>" class="form-label">Grade Level</label>
              <select class="form-select" id="editSubjectGrade<?= $subjectId ?>" name="grade_level_id" required>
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
              <label for="editSubjectCode<?= $subjectId ?>" class="form-label">Subject Code</label>
              <input type="text" class="form-control" id="editSubjectCode<?= $subjectId ?>" name="subject_code" value="<?= esc($subjectCode) ?>">
            </div>
            <div class="mb-3">
              <label for="editSubjectName<?= $subjectId ?>" class="form-label">Subject Name</label>
              <input type="text" class="form-control" id="editSubjectName<?= $subjectId ?>" name="subject_name" value="<?= esc($subjectName) ?>" required>
            </div>
            <div class="mb-3">
              <label for="editSubjectType<?= $subjectId ?>" class="form-label">Subject Type</label>
              <select class="form-select" id="editSubjectType<?= $subjectId ?>" name="subject_type">
                <option value="Core" <?= $subjectType === 'Core' ? 'selected' : '' ?>>Core</option>
                <option value="Elective" <?= $subjectType === 'Elective' ? 'selected' : '' ?>>Elective</option>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Update Subject</button>
          </div>
        </form>
      </div>
    </div>
  </div>
<?php endforeach; ?>
