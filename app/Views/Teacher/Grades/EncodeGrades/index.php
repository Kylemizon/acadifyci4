<?php
    $filters = $filters ?? [];
    $classList = $classList ?? [];
    $selectedClass = $selectedClass ?? [];
    $gradeRows = $gradeRows ?? [];
    $gradeMap = $gradeMap ?? [];
    $gradeLevelOptions = $gradeLevelOptions ?? [];
    $subjectOptions = $subjectOptions ?? [];
    $selectedScheduleId = (int) ($selectedScheduleId ?? 0);
    $selectedAssignId = (int) ($selectedAssignId ?? 0);
    $selectedQuarter = (string) ($selectedQuarter ?? 'Q1');
    $gradeSubmissionStatus = (string) ($gradeSubmissionStatus ?? 'Draft');
    $searchTerm = (string) ($filters['search'] ?? '');
    $gradeLevelId = (int) ($filters['grade_level_id'] ?? 0);
    $subjectId = (int) ($filters['subject_id'] ?? 0);
    $isSubmissionLocked = in_array($gradeSubmissionStatus, ['Submitted', 'Approved', 'Locked'], true);

    $gradeLabel = trim((string) ($selectedClass['grade_name'] ?? ''));
    $sectionLabel = trim((string) ($selectedClass['section_name'] ?? ''));
    $subjectLabel = trim((string) ($selectedClass['subject_name'] ?? ''));
    $classLabel = trim($gradeLabel . ($sectionLabel !== '' ? ' - ' . $sectionLabel : ''));

    $baseParams = array_filter([
        'search' => $searchTerm !== '' ? $searchTerm : null,
        'grade_level_id' => $gradeLevelId > 0 ? $gradeLevelId : null,
        'subject_id' => $subjectId > 0 ? $subjectId : null,
    ], static fn($value) => $value !== null && $value !== '');
?>
<div class="container">
  <div class="page-inner">
    <div class="page-header">
      <h3 class="fw-bold mb-1">My Assigned Classes</h3><p></p>
      <div class="text-muted small">Select a class before encoding grades.</div>
    </div>

    <div class="card mb-4">
      <div class="card-body">
        <form class="row g-2 align-items-end mb-3" method="get" action="<?= current_url() ?>">
          <input type="hidden" name="grade_tab" value="encode">
          <div class="col-12 col-md-4">
            <label class="form-label" for="gradeSearch">Search</label>
            <input
              type="text"
              id="gradeSearch"
              name="search"
              class="form-control"
              placeholder="Search section or subject"
              value="<?= esc($searchTerm) ?>"
            >
          </div>
          <div class="col-12 col-md-3">
            <label class="form-label" for="gradeLevelFilter">Grade Level</label>
            <select id="gradeLevelFilter" name="grade_level_id" class="form-select">
              <option value="">All Grades</option>
              <?php foreach ($gradeLevelOptions as $option) : ?>
                <?php
                $optionId = (int) ($option['grade_level_id'] ?? 0);
                $optionLabel = trim((string) ($option['grade_name'] ?? ''));
                if ($optionId <= 0) {
                    continue;
                }
                ?>
                <option value="<?= $optionId ?>"<?= $optionId === $gradeLevelId ? ' selected' : '' ?>>
                  <?= esc($optionLabel !== '' ? $optionLabel : ('Grade ' . $optionId)) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12 col-md-3">
            <label class="form-label" for="subjectFilter">Subject</label>
            <select id="subjectFilter" name="subject_id" class="form-select">
              <option value="">All Subjects</option>
              <?php foreach ($subjectOptions as $option) : ?>
                <?php
                $optionId = (int) ($option['subject_id'] ?? 0);
                $optionLabel = trim((string) ($option['subject_name'] ?? ''));
                if ($optionId <= 0) {
                    continue;
                }
                ?>
                <option value="<?= $optionId ?>"<?= $optionId === $subjectId ? ' selected' : '' ?>>
                  <?= esc($optionLabel !== '' ? $optionLabel : ('Subject ' . $optionId)) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12 col-md-2 d-grid">
            <button type="submit" class="btn btn-primary">Apply</button>
          </div>
        </form>

        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Grade Level</th>
                <th>Section</th>
                <th>Subject</th>
                <th>Students</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($classList)) : ?>
                <tr>
                  <td colspan="5" class="text-center text-muted">No assigned classes found.</td>
                </tr>
              <?php else : ?>
                <?php foreach ($classList as $class) : ?>
                  <?php
                  $gradeName = trim((string) ($class['grade_name'] ?? ''));
                  $sectionName = trim((string) ($class['section_name'] ?? ''));
                  $subjectName = trim((string) ($class['subject_name'] ?? ''));
                  $studentCount = (int) ($class['student_count'] ?? 0);
                    $scheduleId = (int) ($class['schedule_id'] ?? 0);
                    $assignId = (int) ($class['assign_id'] ?? 0);
                    if ($scheduleId > 0) {
                      $viewUrl = base_url('teacher/grades/encode?schedule_id=' . $scheduleId);
                    } elseif ($assignId > 0) {
                      $viewUrl = base_url('teacher/grades/encode?assign_id=' . $assignId);
                    } else {
                      $viewUrl = '';
                    }
                  if (! empty($baseParams)) {
                      $viewUrl .= ($viewUrl !== '' ? '&' : '?') . http_build_query($baseParams);
                  }
                  ?>
                  <tr>
                    <td><?= esc($gradeName !== '' ? $gradeName : 'Unassigned') ?></td>
                    <td><?= esc($sectionName !== '' ? $sectionName : 'Unassigned') ?></td>
                    <td><?= esc($subjectName !== '' ? $subjectName : 'Unassigned') ?></td>
                    <td><?= esc((string) $studentCount) ?></td>
                    <td>
                      <?php if ($viewUrl !== '') : ?>
                        <a href="<?= esc($viewUrl) ?>" class="btn btn-sm btn-primary">Encode</a>
                      <?php else : ?>
                        <span class="text-muted">N/A</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <?php if (($selectedScheduleId > 0 || $selectedAssignId > 0) && ! empty($selectedClass)) : ?>
      <?php if ($isSubmissionLocked) : ?>
        <div class="alert alert-warning d-flex align-items-center gap-2 mb-4" role="alert">
          <i class="fas fa-lock"></i>
          <div>Editing locked: this class is currently <?= esc($gradeSubmissionStatus) ?>.</div>
        </div>
      <?php endif; ?>
      <div class="card mb-4">
        <div class="card-body">
          <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
            <div>
              <h4 class="fw-bold mb-1">Class: <?= esc($classLabel !== '' ? $classLabel : 'Class') ?><?= $subjectLabel !== '' ? ' | ' . esc($subjectLabel) : '' ?></h4>
              <div class="text-muted small">Select a student to encode or edit grades.</div>
            </div>
            <div class="d-flex gap-2">
              <label class="form-label mb-0" for="quarterSelect">Quarter</label>
              <select id="quarterSelect" class="form-select form-select-sm" style="min-width: 140px;">
                <?php foreach (['Q1' => '1st Grading', 'Q2' => '2nd Grading', 'Q3' => '3rd Grading', 'Q4' => '4th Grading'] as $value => $label) : ?>
                  <option value="<?= $value ?>"<?= $value === $selectedQuarter ? ' selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Student Name</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($gradeRows)) : ?>
                  <tr>
                    <td colspan="3" class="text-center text-muted">No students found for this class.</td>
                  </tr>
                <?php else : ?>
                  <?php foreach ($gradeRows as $row) : ?>
                    <?php
                    $studentId = (int) ($row['student_id'] ?? 0);
                    $studentName = trim((string) ($row['student_name'] ?? ''));
                    $statusLabel = (string) ($row['status'] ?? 'Not yet');
                    ?>
                    <tr>
                      <td><?= esc($studentName !== '' ? $studentName : 'Unknown') ?></td>
                      <td><?= esc($statusLabel) ?></td>
                      <td>
                        <a href="#encode-section" class="btn btn-sm btn-outline-primary<?= $isSubmissionLocked ? ' disabled' : '' ?>" data-encode-target="grade-<?= $studentId ?>"<?= $isSubmissionLocked ? ' aria-disabled="true" tabindex="-1"' : '' ?>>Encode</a>
                        <button
                          type="button"
                          class="btn btn-sm btn-outline-secondary edit-grade-btn"
                          data-student-id="<?= $studentId ?>"
                          data-student-name="<?= esc($studentName, 'attr') ?>"
                          data-grade="<?= esc((string) ($row['grade'] ?? ''), 'attr') ?>"
                          data-remarks="<?= esc((string) ($row['remarks'] ?? ''), 'attr') ?>"
                          data-bs-toggle="modal"
                          data-bs-target="#editGradeModal"
                          <?= $isSubmissionLocked ? 'disabled' : '' ?>
                        >
                          Edit
                        </button>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="card" id="encode-section">
        <div class="card-body">
          <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
            <h4 class="fw-bold mb-0">Encode Grades</h4>
            <span class="text-muted small">Inline input with auto remarks.</span>
          </div>
          <form method="post" action="<?= base_url('teacher/grades/save') ?>" id="saveAllGradesForm">
            <input type="hidden" name="schedule_id" value="<?= $selectedScheduleId ?>">
            <input type="hidden" name="assign_id" value="<?= $selectedAssignId ?>">
            <input type="hidden" name="quarter" id="quarterInput" value="<?= esc($selectedQuarter) ?>">
            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>Student Name</th>
                    <th>Final Grade</th>
                    <th>Remarks</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($gradeRows as $row) : ?>
                    <?php
                    $studentId = (int) ($row['student_id'] ?? 0);
                    $studentName = trim((string) ($row['student_name'] ?? ''));
                    $gradeValue = isset($gradeMap[$studentId]) ? (string) ($gradeMap[$studentId]['grade'] ?? '') : '';
                    $remarksValue = (string) ($row['remarks'] ?? '');
                    $statusLabel = (string) ($row['status'] ?? 'Not yet');
                    ?>
                    <tr>
                      <td><?= esc($studentName !== '' ? $studentName : 'Unknown') ?></td>
                      <td>
                        <input
                          type="number"
                          step="0.01"
                          min="0"
                          max="100"
                          name="grades[<?= $studentId ?>]"
                          id="grade-<?= $studentId ?>"
                          class="form-control form-control-sm grade-input"
                          value="<?= esc($gradeValue) ?>"
                          data-remarks="remarks-<?= $studentId ?>"
                          required
                          <?= $isSubmissionLocked ? 'disabled' : '' ?>
                        >
                      </td>
                      <td>
                        <span id="remarks-<?= $studentId ?>" class="text-muted"><?= esc($remarksValue) ?></span>
                      </td>
                      <td><?= esc($statusLabel) ?></td>
                      <td class="text-muted">Save All</td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <div class="d-flex justify-content-end mt-3">
              <button type="submit" class="btn btn-primary" <?= $isSubmissionLocked ? 'disabled' : '' ?>>Save All</button>
            </div>
          </form>
        </div>
      </div>
    <?php endif; ?>
    <?= view('Teacher/Grades/EncodeGrades/edit_modal', [
            'selectedScheduleId' => $selectedScheduleId,
        'selectedAssignId' => $selectedAssignId,
            'selectedQuarter' => $selectedQuarter,
            'selectedClass' => $selectedClass,
            'isSubmissionLocked' => $isSubmissionLocked,
        ]) ?>
  </div>
</div>

<script src="<?= base_url('assets/js/teacher/encode-grades.js') ?>"></script>
