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
$statusFilter = (string) ($filters['status'] ?? 'all');

$gradeLabel = trim((string) ($selectedClass['grade_name'] ?? ''));
$sectionLabel = trim((string) ($selectedClass['section_name'] ?? ''));
$subjectLabel = trim((string) ($selectedClass['subject_name'] ?? ''));
$classLabel = trim($gradeLabel . ($sectionLabel !== '' ? ' - ' . $sectionLabel : ''));
$contextId = $selectedScheduleId > 0 ? $selectedScheduleId : $selectedAssignId;
$isLocked = in_array($gradeSubmissionStatus, ['Submitted', 'Approved', 'Locked'], true);

$baseParams = array_filter([
    'search' => $searchTerm !== '' ? $searchTerm : null,
    'grade_level_id' => $gradeLevelId > 0 ? $gradeLevelId : null,
    'subject_id' => $subjectId > 0 ? $subjectId : null,
    'status' => $statusFilter !== 'all' ? $statusFilter : null,
], static fn($value) => $value !== null && $value !== '');

$passedCount = 0;
$failedCount = 0;
$missingCount = 0;
$needsUpdateCount = 0;
$topStudents = [];
$totalGrade = 0;
$gradedCount = 0;

foreach ($gradeRows as $row) {
    $studentId = (int) ($row['student_id'] ?? 0);
    $studentName = trim((string) ($row['student_name'] ?? ''));
    $rawGrade = $gradeMap[$studentId]['grade'] ?? null;
    $gradeValue = is_numeric($rawGrade) ? (float) $rawGrade : null;
    $remarks = trim((string) ($gradeMap[$studentId]['remarks'] ?? ($row['remarks'] ?? '')));
    $status = (string) ($row['status'] ?? 'Missing');

    if ($gradeValue === null || $gradeValue === 0.0 && $remarks === '' && $status !== 'Encoded') {
        $status = 'Missing';
    } elseif ($gradeValue !== null && ($remarks === '' || ($gradeValue >= 75 && $remarks !== 'Passed') || ($gradeValue < 75 && $remarks !== 'Failed'))) {
        $status = 'Needs Update';
    } elseif ($status === 'Encoded') {
        $status = 'Saved';
    }

    if ($gradeValue !== null) {
        $totalGrade += $gradeValue;
        $gradedCount++;
        $topStudents[] = [
            'student_name' => $studentName !== '' ? $studentName : 'Unknown',
            'grade' => $gradeValue,
            'remarks' => $remarks !== '' ? $remarks : ($gradeValue >= 75 ? 'Passed' : 'Failed'),
        ];
    }

    if ($status === 'Saved') {
        if ($gradeValue !== null && $gradeValue >= 75) {
            $passedCount++;
        } elseif ($gradeValue !== null) {
            $failedCount++;
        }
    } elseif ($status === 'Missing') {
        $missingCount++;
    } else {
        $needsUpdateCount++;
    }
}

usort($topStudents, static function (array $left, array $right): int {
    return $right['grade'] <=> $left['grade'];
});
$topStudents = array_slice($topStudents, 0, 5);
$averageGrade = $gradedCount > 0 ? round($totalGrade / $gradedCount, 2) : 0;

$filteredRows = array_values(array_filter($gradeRows, static function (array $row) use ($gradeMap, $searchTerm, $statusFilter): bool {
    $studentId = (int) ($row['student_id'] ?? 0);
    $studentName = trim((string) ($row['student_name'] ?? ''));
    $remarks = trim((string) ($gradeMap[$studentId]['remarks'] ?? ($row['remarks'] ?? '')));
    $gradeValue = $gradeMap[$studentId]['grade'] ?? null;
    $status = (string) ($row['status'] ?? 'Missing');

    if ($gradeValue === null || $gradeValue === '') {
        $status = 'Missing';
    } elseif ($status === 'Encoded') {
        $status = 'Saved';
    }

    if ($searchTerm !== '' && stripos($studentName, $searchTerm) === false && stripos($remarks, $searchTerm) === false) {
        return false;
    }

    if ($statusFilter !== 'all' && strtolower($status) !== strtolower($statusFilter)) {
        return false;
    }

    return true;
}));
?>
<style>
  .gradebook-page { padding-bottom: 2rem; }

  .gradebook-shell {
    position: relative;
    overflow: hidden;
    border-radius: 28px;
    padding: 1.5rem;
    color: #f8fafc;
    background: linear-gradient(135deg, #0f172a 0%, #12385a 46%, #0f766e 100%);
    box-shadow: 0 28px 60px rgba(15, 23, 42, 0.26);
    margin-bottom: 1rem;
  }

  .gradebook-shell::before,
  .gradebook-shell::after {
    content: '';
    position: absolute;
    border-radius: 999px;
    pointer-events: none;
    filter: blur(12px);
    opacity: 0.18;
  }

  .gradebook-shell::before { width: 220px; height: 220px; right: -40px; top: -50px; background: #fbbf24; }
  .gradebook-shell::after { width: 160px; height: 160px; left: -20px; bottom: -50px; background: #34d399; }

  .gradebook-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.45rem 0.8rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.16);
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
  }

  .gradebook-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.35rem 0.75rem;
    border-radius: 999px;
    font-weight: 700;
    font-size: 0.78rem;
    background: rgba(255, 255, 255, 0.14);
    color: #fff;
  }

  .gradebook-chip-pass { background: rgba(34, 197, 94, 0.22); color: #bbf7d0; }
  .gradebook-chip-fail { background: rgba(239, 68, 68, 0.22); color: #fecaca; }

  .gradebook-hero, .gradebook-table-card, .gradebook-page .card {
    border: 0;
    border-radius: 22px;
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.08);
  }

  .gradebook-table thead th {
    background: #0f172a;
    color: #f8fafc;
    border-color: rgba(255, 255, 255, 0.08);
    font-size: 0.79rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  .gradebook-table tbody tr:hover { background: #f8fafc; }

  .status-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.3rem 0.7rem;
    border-radius: 999px;
    font-weight: 700;
    font-size: 0.76rem;
  }

  .grade-pill-saved { background: rgba(34, 197, 94, 0.12); color: #15803d; }
  .grade-pill-warning { background: rgba(245, 158, 11, 0.14); color: #b45309; }
  .grade-pill-missing { background: rgba(100, 116, 139, 0.12); color: #475569; }

  .status-dot { display: inline-block; width: 10px; height: 10px; border-radius: 50%; margin-right: 0.45rem; vertical-align: middle; }
  .status-dot.status-pass { background: #22c55e; }
  .status-dot.status-fail { background: #ef4444; }
  .status-dot.status-missing { background: #94a3b8; }
  .status-dot.status-update { background: #f59e0b; }

  .gradebook-top-list li { border-bottom: 1px solid #e2e8f0; padding: 0.6rem 0; }
  .gradebook-top-list li:last-child { border-bottom: 0; padding-bottom: 0; }
  .gradebook-top-highlight { background: linear-gradient(90deg, rgba(34, 197, 94, 0.08), transparent); border-radius: 10px; padding-left: 0.5rem; padding-right: 0.5rem; }

  .grade-value-display { font-weight: 700; font-size: 1.05rem; }
  .remarks-badge { font-weight: 600; }
</style>
<div class="container">
  <div class="page-inner gradebook-page">
    <div class="gradebook-shell">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
          <div class="gradebook-eyebrow"><i class="fas fa-book-open"></i> Grades</div>
          <h3 class="fw-bold mt-2 mb-1 text-white">Gradebook</h3>
          <div class="text-white-50">Overview, editing, and monitoring in one place.</div>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
          <span class="gradebook-chip"><?= esc($gradeSubmissionStatus) ?></span>
          <span class="gradebook-chip">Average: <?= esc(number_format($averageGrade, 2)) ?></span>
          <span class="gradebook-chip gradebook-chip-pass">Passed: <?= esc((string) $passedCount) ?></span>
          <span class="gradebook-chip gradebook-chip-fail">Failed: <?= esc((string) $failedCount) ?></span>
        </div>
      </div>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-12 col-lg-8">
        <div class="card gradebook-hero">
          <div class="card-body">
            <div class="row g-3 align-items-end">
              <div class="col-12 col-md-4">
                <label class="form-label" for="gradebookClass">Class</label>
                <select id="gradebookClass" class="form-select">
                  <option value="">Select Class</option>
                  <?php foreach ($classList as $class) : ?>
                    <?php
                    $scheduleId = (int) ($class['schedule_id'] ?? 0);
                    $assignId = (int) ($class['assign_id'] ?? 0);
                    $gradeName = trim((string) ($class['grade_name'] ?? ''));
                    $sectionName = trim((string) ($class['section_name'] ?? ''));
                    $subjectName = trim((string) ($class['subject_name'] ?? ''));
                    $label = trim($gradeName . ($sectionName !== '' ? ' - ' . $sectionName : '') . ($subjectName !== '' ? ' | ' . $subjectName : ''));
                    $value = $scheduleId > 0 ? ('schedule:' . $scheduleId) : ($assignId > 0 ? 'assign:' . $assignId : '');
                    $selectedValue = $selectedScheduleId > 0 ? ('schedule:' . $selectedScheduleId) : ($selectedAssignId > 0 ? 'assign:' . $selectedAssignId : '');
                    ?>
                    <?php if ($value !== '') : ?>
                      <option value="<?= esc($value, 'attr') ?>"<?= $value === $selectedValue ? ' selected' : '' ?>><?= esc($label !== '' ? $label : 'Class') ?></option>
                    <?php endif; ?>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12 col-md-3">
                <label class="form-label" for="gradebookSubject">Subject</label>
                <select id="gradebookSubject" class="form-select">
                  <option value="">Select Subject</option>
                  <?php foreach ($subjectOptions as $option) : ?>
                    <?php
                    $optionId = (int) ($option['subject_id'] ?? 0);
                    $optionLabel = trim((string) ($option['subject_name'] ?? ''));
                    if ($optionId <= 0) {
                        continue;
                    }
                    ?>
                    <option value="<?= $optionId ?>"<?= $optionId === $subjectId ? ' selected' : '' ?>><?= esc($optionLabel) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12 col-md-2">
                <label class="form-label" for="gradebookQuarter">Quarter</label>
                <select id="gradebookQuarter" class="form-select">
                  <?php foreach (['Q1' => '1st Grading', 'Q2' => '2nd Grading', 'Q3' => '3rd Grading', 'Q4' => '4th Grading'] as $value => $label) : ?>
                    <option value="<?= $value ?>"<?= $value === $selectedQuarter ? ' selected' : '' ?>><?= $label ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12 col-md-3 d-grid">
                <a id="gradebookLoadBtn" class="btn btn-primary" href="<?= base_url('teacher/grades/gradebook') ?>">View Gradebook</a>
              </div>
            </div>
          </div>
        </div>

        <div class="card mb-3">
          <div class="card-body">
            <form class="row g-2 align-items-end" method="get" action="<?= base_url('teacher/grades/gradebook') ?>">
              <input type="hidden" name="schedule_id" value="<?= $selectedScheduleId ?>">
              <input type="hidden" name="assign_id" value="<?= $selectedAssignId ?>">
              <input type="hidden" name="quarter" value="<?= esc($selectedQuarter) ?>">
              <div class="col-12 col-md-5">
                <label class="form-label" for="gradebookSearch">Search</label>
                <input id="gradebookSearch" name="search" class="form-control" value="<?= esc($searchTerm) ?>" placeholder="Search student or remark">
              </div>
              <div class="col-12 col-md-3">
                <label class="form-label" for="gradebookStatus">Status</label>
                <select id="gradebookStatus" name="status" class="form-select">
                  <option value="all"<?= $statusFilter === 'all' ? ' selected' : '' ?>>All</option>
                  <option value="Saved"<?= $statusFilter === 'Saved' ? ' selected' : '' ?>>Saved</option>
                  <option value="Missing"<?= $statusFilter === 'Missing' ? ' selected' : '' ?>>Missing</option>
                  <option value="Needs Update"<?= $statusFilter === 'Needs Update' ? ' selected' : '' ?>>Needs Update</option>
                </select>
              </div>
              <div class="col-12 col-md-4 d-grid">
                <button type="submit" class="btn btn-outline-primary">Apply Filters</button>
              </div>
            </form>
          </div>
        </div>

        <div class="card gradebook-table-card">
          <div class="card-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3 gap-2">
              <div>
                <h4 class="fw-bold mb-1"><?= esc($classLabel !== '' ? $classLabel : 'Select a class') ?></h4>
                <div class="text-muted small"><?= esc($subjectLabel !== '' ? $subjectLabel : 'Choose a subject and quarter to monitor grades') ?></div>
              </div>
              <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-outline-primary" id="gradebookEditModeBtn">Edit Mode</button>
                <button type="button" class="btn btn-outline-success" id="gradebookExportBtn">Export Excel</button>
                <button type="button" class="btn btn-outline-dark" id="gradebookPrintBtn">Print</button>
                <form method="post" action="<?= base_url('teacher/grades/submit') ?>" id="gradebookSubmitForm" class="d-inline">
                  <input type="hidden" name="schedule_id" value="<?= $selectedScheduleId ?>">
                  <input type="hidden" name="assign_id" value="<?= $selectedAssignId ?>">
                  <input type="hidden" name="quarter" value="<?= esc($selectedQuarter) ?>">
                  <input type="hidden" name="redirect_tab" value="gradebook">
                  <button type="submit" class="btn btn-primary" id="gradebookSubmitBtn" data-locked="<?= $isLocked ? '1' : '0' ?>" <?= $isLocked ? 'disabled' : '' ?>>Submit Grades</button>
                </form>
              </div>
            </div>

            <form method="post" action="<?= base_url('teacher/grades/save') ?>" id="gradebookSaveForm">
              <input type="hidden" name="schedule_id" value="<?= $selectedScheduleId ?>">
              <input type="hidden" name="assign_id" value="<?= $selectedAssignId ?>">
              <input type="hidden" name="quarter" value="<?= esc($selectedQuarter) ?>">
              <input type="hidden" name="redirect_tab" value="gradebook">
              <div class="table-responsive">
                <table class="table align-middle gradebook-table">
                <thead>
                  <tr>
                    <th>Student Name</th>
                    <th>Final Grade</th>
                    <th>Remarks</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($filteredRows)) : ?>
                    <tr>
                      <td colspan="4" class="text-center text-muted py-4">No grade records found.</td>
                    </tr>
                  <?php else : ?>
                    <?php foreach ($filteredRows as $row) : ?>
                      <?php
                      $studentId = (int) ($row['student_id'] ?? 0);
                      $studentName = trim((string) ($row['student_name'] ?? ''));
                      $rawGrade = $gradeMap[$studentId]['grade'] ?? null;
                      $gradeValue = is_numeric($rawGrade) ? (float) $rawGrade : null;
                      $remarks = trim((string) ($gradeMap[$studentId]['remarks'] ?? ($row['remarks'] ?? '')));
                      $status = (string) ($row['status'] ?? 'Missing');
                      if ($gradeValue === null || $gradeValue === 0.0 && $remarks === '' && $status !== 'Encoded') {
                          $status = 'Missing';
                      } elseif ($status === 'Encoded') {
                          $status = 'Saved';
                      } elseif ($gradeValue !== null && ($remarks === '' || ($gradeValue >= 75 && $remarks !== 'Passed') || ($gradeValue < 75 && $remarks !== 'Failed'))) {
                          $status = 'Needs Update';
                      }

                      $gradeClass = $status === 'Saved' ? 'grade-pill-saved' : ($status === 'Needs Update' ? 'grade-pill-warning' : 'grade-pill-missing');
                      $gradeText = $gradeValue === null ? 'None' : number_format($gradeValue, 2);
                      $remarksText = $remarks !== '' ? $remarks : 'None';
                      $gradeInputValue = $gradeValue === null ? '' : number_format($gradeValue, 2, '.', '');
                      ?>
                      <tr data-student-name="<?= esc($studentName, 'attr') ?>" data-status="<?= esc($status, 'attr') ?>" data-grade="<?= esc((string) $gradeInputValue, 'attr') ?>" data-remarks="<?= esc($remarksText, 'attr') ?>">
                        <td>
                          <div class="fw-semibold"><?= esc($studentName !== '' ? $studentName : 'Unknown') ?></div>
                          <div class="text-muted small">ID: <?= esc((string) $studentId) ?></div>
                        </td>
                        <td>
                          <span class="grade-value-display"><?= esc($gradeText) ?></span>
                          <input
                            type="number"
                            step="0.01"
                            min="0"
                            max="100"
                            name="grades[<?= $studentId ?>]"
                            class="form-control form-control-sm gradebook-input d-none"
                            value="<?= esc($gradeInputValue) ?>"
                            data-original="<?= esc($gradeInputValue, 'attr') ?>"
                            data-student-id="<?= $studentId ?>"
                            data-remarks-target="remarks-display-<?= $studentId ?>"
                            <?= $isLocked ? 'disabled' : '' ?>
                          >
                        </td>
                        <td>
                          <span id="remarks-display-<?= $studentId ?>" class="remarks-badge <?= $status === 'Saved' ? 'text-success' : ($status === 'Missing' ? 'text-muted' : 'text-warning') ?>"><?= esc($remarksText) ?></span>
                        </td>
                        <td>
                          <span class="status-badge <?= $gradeClass ?>"><?= esc($status) ?></span>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-3">
              <button type="button" class="btn btn-outline-secondary" id="gradebookCancelBtn">Cancel</button>
              <button type="button" class="btn btn-light" id="gradebookClearBtn">Clear Empty Fields</button>
              <button type="submit" class="btn btn-primary" id="gradebookSaveBtn" disabled>Save All Changes</button>
            </div>
          </form>
        </div>
      </div>

      <div class="col-12 col-lg-4">
        <div class="card mb-3">
          <div class="card-body">
            <h5 class="fw-bold mb-3">Class Stats</h5>
            <div class="d-flex justify-content-between mb-2"><span>Average</span><strong><?= esc(number_format($averageGrade, 2)) ?></strong></div>
            <div class="d-flex justify-content-between mb-2"><span>Passed</span><strong class="text-success"><?= esc((string) $passedCount) ?></strong></div>
            <div class="d-flex justify-content-between mb-2"><span>Failed</span><strong class="text-danger"><?= esc((string) $failedCount) ?></strong></div>
            <div class="d-flex justify-content-between mb-2"><span>Missing</span><strong class="text-muted"><?= esc((string) $missingCount) ?></strong></div>
            <div class="d-flex justify-content-between"><span>Needs Update</span><strong class="text-warning"><?= esc((string) $needsUpdateCount) ?></strong></div>
          </div>
        </div>

        <div class="card mb-3">
          <div class="card-body">
            <h5 class="fw-bold mb-3">Top 5 Students</h5>
            <?php if (empty($topStudents)) : ?>
              <div class="text-muted small">No graded students yet.</div>
            <?php else : ?>
              <ul class="list-unstyled mb-0 gradebook-top-list">
                <?php foreach ($topStudents as $index => $student) : ?>
                  <li class="d-flex align-items-center justify-content-between py-2 <?= $index < 3 ? 'gradebook-top-highlight' : '' ?>">
                    <div>
                      <div class="fw-semibold">#<?= $index + 1 ?> <?= esc($student['student_name']) ?></div>
                      <div class="text-muted small"><?= esc($student['remarks']) ?></div>
                    </div>
                    <span class="fw-bold"><?= esc(number_format((float) $student['grade'], 2)) ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </div>
        </div>

        <div class="card">
          <div class="card-body">
            <h5 class="fw-bold mb-3">Legend</h5>
            <div class="d-flex flex-column gap-2 small">
              <div><span class="status-dot status-pass"></span> Passed</div>
              <div><span class="status-dot status-fail"></span> Failed</div>
              <div><span class="status-dot status-missing"></span> Missing</div>
              <div><span class="status-dot status-update"></span> Needs Update</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="<?= base_url('assets/js/teacher/gradebook.js') ?>"></script>
