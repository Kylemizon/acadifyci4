<?php
// Student list for a selected class
$selectedClass = $selectedClass ?? [];
$classStudents = $classStudents ?? [];
$classList = $classList ?? [];
$filters = $filters ?? [];

$gradeLabel = trim((string) ($selectedClass['grade_name'] ?? ''));
$sectionLabel = trim((string) ($selectedClass['section_name'] ?? ''));
$subjectLabel = trim((string) ($selectedClass['subject_name'] ?? ''));
$classLabel = trim($gradeLabel . ($sectionLabel !== '' ? ' - ' . $sectionLabel : ''));

$gradeLevelId = (int) ($filters['grade_level_id'] ?? 0);
$subjectId = (int) ($filters['subject_id'] ?? 0);
$searchTerm = (string) ($filters['search'] ?? '');
$page = (int) ($filters['page'] ?? 1);
$perPage = (int) ($filters['per_page'] ?? 10);
$baseParams = array_filter([
  'search' => $searchTerm !== '' ? $searchTerm : null,
  'grade_level_id' => $gradeLevelId > 0 ? $gradeLevelId : null,
  'subject_id' => $subjectId > 0 ? $subjectId : null,
  'page' => $page > 0 ? $page : null,
  'per_page' => $perPage > 0 ? $perPage : null,
], static fn($value) => $value !== null && $value !== '');

$backParams = array_filter([
    'search' => (string) ($filters['search'] ?? ''),
    'grade_level_id' => (int) ($filters['grade_level_id'] ?? 0) ?: null,
    'subject_id' => (int) ($filters['subject_id'] ?? 0) ?: null,
    'page' => (int) ($filters['page'] ?? 1),
    'per_page' => (int) ($filters['per_page'] ?? 10),
], static fn($value) => $value !== null && $value !== '');
$backUrl = base_url('teacher/class-list');
$requestedBack = (string) (service('request')->getGet('back') ?? '');
$storedBack = (string) (session()->get('teacher_class_list_url') ?? '');
if ($requestedBack !== '' && str_starts_with($requestedBack, $backUrl)) {
  $backUrl = $requestedBack;
} elseif ($storedBack !== '' && str_starts_with($storedBack, $backUrl)) {
  $backUrl = $storedBack;
} elseif (! empty($backParams)) {
  $backUrl .= '?' . http_build_query($backParams);
}

$hasStudentNo = false;
$hasGender = false;
$hasStatus = false;
foreach ($classStudents as $student) {
    if (array_key_exists('student_no', $student)) {
        $hasStudentNo = true;
    }
    if (array_key_exists('gender', $student)) {
        $hasGender = true;
    }
    if (array_key_exists('status', $student)) {
        $hasStatus = true;
    }
}
?>
<div class="container">
  <div class="page-inner">
    <div class="page-header d-flex align-items-center justify-content-between">
      <div>
        <h3 class="fw-bold mb-1">Class Students</h3>
        <div class="text-muted small">
          <?= esc($classLabel !== '' ? $classLabel : 'Class') ?>
          <?php if ($subjectLabel !== '') : ?>
            | <?= esc($subjectLabel) ?>
          <?php endif; ?>
          | <?= esc((string) count($classStudents)) ?> students
        </div>
      </div>
      <a href="<?= esc($backUrl) ?>" class="btn btn-sm btn-outline-primary">Back to Class List</a>
    </div>
    <div class="card">
      <div class="card-body">
       
        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr>
                <?php if ($hasStudentNo) : ?>
                  <th>Student No</th>
                <?php endif; ?>
                <th>Student Name</th>
                <?php if ($hasGender) : ?>
                  <th>Gender</th>
                <?php endif; ?>
                <?php if ($hasStatus) : ?>
                  <th>Status</th>
                <?php endif; ?>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($classStudents)) : ?>
                <tr>
                  <td colspan="<?= (int) (1 + ($hasStudentNo ? 1 : 0) + ($hasGender ? 1 : 0) + ($hasStatus ? 1 : 0)) ?>" class="text-center text-muted">
                    No students found for this class.
                  </td>
                </tr>
              <?php else : ?>
                <?php foreach ($classStudents as $student) : ?>
                  <?php
                  $studentNo = trim((string) ($student['student_no'] ?? ''));
                  $firstName = trim((string) ($student['first_name'] ?? ''));
                  $midName = trim((string) ($student['mid_name'] ?? ''));
                  $lastName = trim((string) ($student['last_name'] ?? ''));
                  $fullName = trim($lastName . ', ' . $firstName . ($midName !== '' ? ' ' . $midName : ''));
                  $gender = trim((string) ($student['gender'] ?? ''));
                  $status = trim((string) ($student['status'] ?? ''));
                  ?>
                  <tr>
                    <?php if ($hasStudentNo) : ?>
                      <td><?= esc($studentNo) ?></td>
                    <?php endif; ?>
                    <td><?= esc($fullName !== '' ? $fullName : 'Unknown') ?></td>
                    <?php if ($hasGender) : ?>
                      <td><?= esc($gender !== '' ? $gender : 'None') ?></td>
                    <?php endif; ?>
                    <?php if ($hasStatus) : ?>
                      <td><?= esc($status !== '' ? $status : 'None') ?></td>
                    <?php endif; ?>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
