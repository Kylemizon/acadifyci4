<?php
$filters = $filters ?? [];
$classList = $classList ?? [];
$selectedClass = is_array($selectedClass ?? null) ? $selectedClass : [];
$summaryRows = is_array($summaryRows ?? null) ? $summaryRows : [];
$summaryStats = is_array($summaryStats ?? null) ? $summaryStats : [];
$summaryTopStudents = is_array($summaryTopStudents ?? null) ? $summaryTopStudents : [];
$summaryFailedStudents = is_array($summaryFailedStudents ?? null) ? $summaryFailedStudents : [];
$summaryTotals = is_array($summaryTotals ?? null) ? $summaryTotals : [];
$gradeLevelOptions = $gradeLevelOptions ?? [];
$subjectOptions = $subjectOptions ?? [];
$selectedScheduleId = (int) ($selectedScheduleId ?? 0);
$selectedAssignId = (int) ($selectedAssignId ?? 0);
$selectedQuarter = (string) ($selectedQuarter ?? 'Q1');

$searchTerm = (string) ($filters['search'] ?? '');
$statusFilter = (string) ($filters['status'] ?? 'all');
$sortFilter = (string) ($filters['sort'] ?? 'highest');
$gradeLevelId = (int) ($filters['grade_level_id'] ?? 0);
$subjectId = (int) ($filters['subject_id'] ?? 0);

$gradeLabel = trim((string) ($selectedClass['grade_name'] ?? ''));
$sectionLabel = trim((string) ($selectedClass['section_name'] ?? ''));
$subjectLabel = trim((string) ($selectedClass['subject_name'] ?? ''));
$classLabel = trim($gradeLabel . ($sectionLabel !== '' ? ' - ' . $sectionLabel : ''));
$quarterLabel = [
  'Q1' => '1st Grading',
  'Q2' => '2nd Grading',
  'Q3' => '3rd Grading',
  'Q4' => '4th Grading',
][$selectedQuarter] ?? $selectedQuarter;

$recordCount = (int) ($summaryTotals['record_count'] ?? count($summaryRows));
$filteredCount = (int) ($summaryTotals['filtered_count'] ?? count($summaryRows));
$gradedCount = (int) ($summaryStats['graded_count'] ?? 0);
$passedCount = (int) ($summaryStats['passed'] ?? 0);
$failedCount = (int) ($summaryStats['failed'] ?? 0);
$missingCount = (int) ($summaryStats['missing'] ?? 0);
$needsUpdateCount = (int) ($summaryStats['needs_update'] ?? 0);
$averageGrade = (float) ($summaryStats['average'] ?? 0);
$highestGrade = (float) ($summaryStats['highest'] ?? 0);
$lowestGrade = (float) ($summaryStats['lowest'] ?? 0);
$performanceLabel = (string) ($summaryStats['performance_label'] ?? 'NEEDS IMPROVEMENT');
$performanceClass = (string) ($summaryStats['performance_class'] ?? 'summary-performance-low');
$hasSelection = $selectedScheduleId > 0 || $selectedAssignId > 0;
$exportParams = array_filter([
  'schedule_id' => $selectedScheduleId > 0 ? $selectedScheduleId : null,
  'assign_id' => $selectedAssignId > 0 ? $selectedAssignId : null,
  'quarter' => $selectedQuarter !== '' ? $selectedQuarter : null,
  'grade_level_id' => $gradeLevelId > 0 ? $gradeLevelId : null,
  'subject_id' => $subjectId > 0 ? $subjectId : null,
  'search' => $searchTerm !== '' ? $searchTerm : null,
  'status' => $statusFilter !== 'all' ? $statusFilter : null,
  'sort' => $sortFilter !== '' ? $sortFilter : null,
], static fn($value) => $value !== null && $value !== '');
$exportUrl = base_url('teacher/grades/summary') . '?' . http_build_query(array_merge($exportParams, ['export' => 'csv']));
$printUrl = base_url('teacher/grades/summary') . '?' . http_build_query($exportParams);
$summaryDisabled = ! $hasSelection;
$summaryAverageDisplay = $gradedCount > 0 ? number_format($averageGrade, 2) : 'None';
$highestDisplay = $gradedCount > 0 ? number_format($highestGrade, 2) : 'None';
$lowestDisplay = $gradedCount > 0 ? number_format($lowestGrade, 2) : 'None';
$topFive = array_slice($summaryTopStudents, 0, 5);
$warningRows = array_slice($summaryFailedStudents, 0, 5);
?>
<style>
  .grade-summary-page {
    position: relative;
    padding-bottom: 2rem;
  }

  .grade-summary-shell {
    position: relative;
    overflow: hidden;
    border-radius: 28px;
    padding: 1.5rem;
    color: #f8fafc;
    background: linear-gradient(135deg, #0f172a 0%, #12385a 46%, #0f766e 100%);
    box-shadow: 0 28px 60px rgba(15, 23, 42, 0.26);
  }

  .grade-summary-shell::before,
  .grade-summary-shell::after {
    content: '';
    position: absolute;
    border-radius: 999px;
    pointer-events: none;
    filter: blur(12px);
    opacity: 0.18;
  }

  .grade-summary-shell::before {
    width: 220px;
    height: 220px;
    right: -40px;
    top: -50px;
    background: #fbbf24;
  }

  .grade-summary-shell::after {
    width: 160px;
    height: 160px;
    left: -20px;
    bottom: -50px;
    background: #34d399;
  }

  .summary-eyebrow {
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

  .summary-action-btn {
    border-radius: 999px;
    padding-inline: 1rem;
  }

  .summary-metric-card,
  .summary-panel,
  .summary-table-card {
    border: 0;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.08);
  }

  .summary-metric-card {
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
  }

  .summary-metric-label {
    font-size: 0.82rem;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: #64748b;
  }

  .summary-metric-value {
    font-size: 1.75rem;
    font-weight: 800;
    line-height: 1;
  }

  .summary-metric-note {
    font-size: 0.82rem;
    color: #64748b;
  }

  .summary-panel {
    background: #ffffff;
  }

  .summary-section-title {
    font-size: 0.92rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: #0f172a;
  }

  .summary-status-pill,
  .summary-remarks-pill,
  .summary-performance-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.35rem;
    border-radius: 999px;
    padding: 0.35rem 0.7rem;
    font-weight: 700;
    font-size: 0.76rem;
  }

  .summary-status-passed,
  .summary-remarks-pass {
    background: rgba(34, 197, 94, 0.12);
    color: #15803d;
  }

  .summary-status-failed,
  .summary-remarks-fail {
    background: rgba(239, 68, 68, 0.12);
    color: #b91c1c;
  }

  .summary-status-warning {
    background: rgba(245, 158, 11, 0.14);
    color: #b45309;
  }

  .summary-status-missing,
  .summary-status-neutral {
    background: rgba(100, 116, 139, 0.12);
    color: #475569;
  }

  .summary-performance-excellent {
    background: rgba(34, 197, 94, 0.12);
    color: #15803d;
  }

  .summary-performance-good {
    background: rgba(59, 130, 246, 0.12);
    color: #1d4ed8;
  }

  .summary-performance-average {
    background: rgba(245, 158, 11, 0.14);
    color: #b45309;
  }

  .summary-performance-low {
    background: rgba(239, 68, 68, 0.12);
    color: #b91c1c;
  }

  .summary-table-card .table {
    margin-bottom: 0;
  }

  .summary-table-card thead th {
    background: #0f172a;
    color: #f8fafc;
    border-color: rgba(255, 255, 255, 0.08);
    font-size: 0.79rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  .summary-table-card tbody tr:hover {
    background: #f8fafc;
  }

  .summary-progress {
    height: 0.55rem;
    border-radius: 999px;
    background: #e2e8f0;
    overflow: hidden;
  }

  .summary-progress-bar {
    height: 100%;
    border-radius: inherit;
    background: linear-gradient(90deg, #22c55e 0%, #14b8a6 100%);
  }

  .summary-progress-fail .summary-progress-bar {
    background: linear-gradient(90deg, #f97316 0%, #ef4444 100%);
  }

  .summary-top-list,
  .summary-warning-list {
    list-style: none;
    margin: 0;
    padding: 0;
  }

  .summary-top-list li,
  .summary-warning-list li {
    padding: 0.85rem 0;
    border-bottom: 1px solid #e2e8f0;
  }

  .summary-top-list li:last-child,
  .summary-warning-list li:last-child {
    border-bottom: 0;
    padding-bottom: 0;
  }

  .summary-divider {
    border-top: 1px dashed rgba(148, 163, 184, 0.35);
  }

  .summary-muted {
    color: #64748b;
  }

  .summary-empty-state {
    border: 1px dashed #cbd5e1;
    border-radius: 18px;
    background: #f8fafc;
    padding: 1.5rem;
  }

  @media print {
    .summary-no-print,
    .main-header,
    .sidebar,
    .footer,
    .btn,
    .form-select,
    .form-control,
    .card .btn {
      display: none !important;
    }

    .main-panel {
      margin-left: 0 !important;
    }

    .grade-summary-shell {
      box-shadow: none;
      color: #0f172a;
      background: #ffffff;
      border: 1px solid #e2e8f0;
    }
  }
</style>
<div class="container grade-summary-page">
     <div class="page-inner">
  <div class="grade-summary-shell mb-4">
    <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 position-relative">
      <div>
        <div class="summary-eyebrow mb-3"><i class="fas fa-chart-bar"></i> Grade Summary</div>
        <h3 class="fw-bold mb-2 text-white">Final View for Monitoring and Submission</h3>
        <div class="text-white-50">
          Read-only class performance summary with ranking, failed student alerts, and export-ready reporting.
        </div>
      </div>
      <div class="d-flex flex-wrap gap-2 summary-no-print">
        <a class="btn btn-light summary-action-btn<?= $summaryDisabled ? ' disabled' : '' ?>" href="<?= esc($summaryDisabled ? '#' : $printUrl) ?>" onclick="if (<?= $summaryDisabled ? 'true' : 'false' ?>) { return false; } window.print(); return false;">
          Print Summary
        </a>
        <a class="btn btn-warning summary-action-btn<?= $summaryDisabled ? ' disabled' : '' ?>" href="<?= esc($summaryDisabled ? '#' : $exportUrl) ?>"<?= $summaryDisabled ? ' aria-disabled="true" tabindex="-1"' : '' ?>>
          Export Excel
        </a>
        <button type="button" class="btn btn-outline-light summary-action-btn" disabled title="Report cards are not wired yet.">
          Generate Report Cards
        </button>
      </div>
    </div>

    <div class="row g-3 mt-3">
      <div class="col-12 col-md-6 col-lg-3">
        <div class="summary-metric-card card h-100">
          <div class="card-body">
            <div class="summary-metric-label">Class Average</div>
            <div class="summary-metric-value text-dark"><?= esc($summaryAverageDisplay) ?></div>
            <div class="summary-metric-note">Based on <?= esc((string) $gradedCount) ?> graded students</div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="summary-metric-card card h-100">
          <div class="card-body">
            <div class="summary-metric-label">Passed</div>
            <div class="summary-metric-value text-success"><?= esc((string) $passedCount) ?></div>
            <div class="summary-metric-note">Students with at least 75</div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="summary-metric-card card h-100">
          <div class="card-body">
            <div class="summary-metric-label">Failed</div>
            <div class="summary-metric-value text-danger"><?= esc((string) $failedCount) ?></div>
            <div class="summary-metric-note">Students below 75</div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="summary-metric-card card h-100">
          <div class="card-body">
            <div class="summary-metric-label">Performance</div>
            <div class="summary-status-pill <?= esc($performanceClass, 'attr') ?>"><?= esc($performanceLabel) ?></div>
            <div class="summary-metric-note mt-2">Target status for the class</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-12 col-xl-8">
      <div class="summary-panel card mb-4">
        <div class="card-body">
          <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-3">
            <div>
              <div class="summary-section-title mb-1">Selection</div>
              <h4 class="fw-bold mb-1"><?= esc($classLabel !== '' ? $classLabel : 'Select a class') ?></h4>
              <div class="summary-muted small"><?= esc($subjectLabel !== '' ? $subjectLabel : 'Choose a subject and quarter to review the final summary') ?></div>
            </div>
            <div class="text-end">
              <div class="summary-muted small">Quarter</div>
              <div class="fw-bold"><?= esc($quarterLabel) ?></div>
            </div>
          </div>

          <form class="row g-3 align-items-end summary-no-print" method="get" action="<?= base_url('teacher/grades/summary') ?>">
            <div class="col-12 col-md-4">
              <label class="form-label" for="summaryClass">Class</label>
              <select id="summaryClass" name="class_ref" class="form-select">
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
              <input type="hidden" name="schedule_id" value="<?= $selectedScheduleId ?>">
              <input type="hidden" name="assign_id" value="<?= $selectedAssignId ?>">
            </div>
            <div class="col-12 col-md-3">
              <label class="form-label" for="summarySubject">Subject</label>
              <select id="summarySubject" name="subject_id" class="form-select">
                <option value="">All Subjects</option>
                <?php foreach ($subjectOptions as $option) : ?>
                  <?php
                  $optionId = (int) ($option['subject_id'] ?? 0);
                  $optionLabel = trim((string) ($option['subject_name'] ?? ''));
                  if ($optionId <= 0) {
                      continue;
                  }
                  ?>
                  <option value="<?= $optionId ?>"<?= $optionId === $subjectId ? ' selected' : '' ?>><?= esc($optionLabel !== '' ? $optionLabel : ('Subject ' . $optionId)) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12 col-md-2">
              <label class="form-label" for="summaryQuarter">Quarter</label>
              <select id="summaryQuarter" name="quarter" class="form-select">
                <?php foreach (['Q1' => '1st Grading', 'Q2' => '2nd Grading', 'Q3' => '3rd Grading', 'Q4' => '4th Grading'] as $value => $label) : ?>
                  <option value="<?= $value ?>"<?= $value === $selectedQuarter ? ' selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12 col-md-3 d-grid">
              <button type="submit" class="btn btn-primary">View Summary</button>
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label" for="summarySearch">Search</label>
              <input id="summarySearch" name="search" class="form-control" value="<?= esc($searchTerm) ?>" placeholder="Search student or remarks">
            </div>
            <div class="col-12 col-md-3">
              <label class="form-label" for="summaryStatus">Filter</label>
              <select id="summaryStatus" name="status" class="form-select">
                <option value="all"<?= $statusFilter === 'all' ? ' selected' : '' ?>>All</option>
                <option value="Passed"<?= $statusFilter === 'Passed' ? ' selected' : '' ?>>Passed</option>
                <option value="Failed"<?= $statusFilter === 'Failed' ? ' selected' : '' ?>>Failed</option>
              </select>
            </div>
            <div class="col-12 col-md-3">
              <label class="form-label" for="summarySort">Sort</label>
              <select id="summarySort" name="sort" class="form-select">
                <option value="highest"<?= $sortFilter === 'highest' ? ' selected' : '' ?>>Highest to Lowest</option>
                <option value="lowest"<?= $sortFilter === 'lowest' ? ' selected' : '' ?>>Lowest to Highest</option>
                <option value="name"<?= $sortFilter === 'name' ? ' selected' : '' ?>>Student Name</option>
              </select>
            </div>
            <div class="col-12 col-md-2 d-grid">
              <button type="submit" class="btn btn-outline-primary">Apply Filters</button>
            </div>
          </form>
        </div>
      </div>

      <div class="summary-table-card card">
        <div class="card-body">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
              <h4 class="fw-bold mb-1">Student Summary</h4>
              <div class="summary-muted small">Read-only results with ranking and performance monitoring.</div>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <span class="summary-status-pill summary-status-passed">Filtered: <?= esc((string) $filteredCount) ?></span>
              <span class="summary-status-pill summary-status-neutral">Total: <?= esc((string) $recordCount) ?></span>
            </div>
          </div>

          <?php if ($hasSelection && ! empty($summaryRows)) : ?>
            <div class="table-responsive">
              <table class="table align-middle">
                <thead>
                  <tr>
                    <th style="width: 70px;">Rank</th>
                    <th>Student Name</th>
                    <th style="width: 150px;">Final Grade</th>
                    <th style="width: 140px;">Remarks</th>
                    <th style="width: 150px;">Status</th>
                    <th style="width: 190px;">Progress</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($summaryRows as $row) : ?>
                    <?php
                    $rank = (int) ($row['rank'] ?? 0);
                    $studentName = (string) ($row['student_name'] ?? 'Unknown');
                    $gradeLabel = (string) ($row['grade_label'] ?? 'None');
                    $remarks = (string) ($row['remarks'] ?? 'None');
                    $status = (string) ($row['status'] ?? 'Missing');
                    $progress = (float) ($row['progress'] ?? 0);
                    $isPassed = $remarks === 'Passed';
                    $isFailed = $remarks === 'Failed';
                    $progressClass = $isFailed ? 'summary-progress-fail' : '';
                    ?>
                    <tr>
                      <td class="fw-bold text-primary"><?= esc((string) $rank) ?></td>
                      <td>
                        <div class="fw-semibold"><?= esc($studentName) ?></div>
                        <div class="summary-muted small">Final view only</div>
                      </td>
                      <td>
                        <div class="d-flex flex-column gap-2">
                          <div class="fw-bold fs-5 <?= $isPassed ? 'text-success' : ($isFailed ? 'text-danger' : 'text-muted') ?>"><?= esc($gradeLabel) ?></div>
                          <div class="summary-progress <?= esc($progressClass, 'attr') ?>">
                            <div class="summary-progress-bar" style="width: <?= esc(number_format($progress, 2), 'attr') ?>%"></div>
                          </div>
                        </div>
                      </td>
                      <td>
                        <span class="summary-remarks-pill <?= $isPassed ? 'summary-remarks-pass' : 'summary-remarks-fail' ?>"><?= esc($remarks) ?></span>
                      </td>
                      <td>
                        <span class="summary-status-pill <?= esc((string) ($row['status_class'] ?? 'summary-status-neutral'), 'attr') ?>"><?= esc($status) ?></span>
                      </td>
                      <td>
                        <div class="summary-muted small mb-1"><?= esc(number_format($progress, 2)) ?>%</div>
                        <div class="summary-progress <?= $isFailed ? 'summary-progress-fail' : '' ?>">
                          <div class="summary-progress-bar" style="width: <?= esc(number_format($progress, 2), 'attr') ?>%"></div>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php else : ?>
            <div class="summary-empty-state text-center">
              <div class="fw-bold mb-2">Select a class to view the summary.</div>
              <div class="summary-muted mb-0">The Grade Summary is read-only and shows final performance only after a class is chosen.</div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="col-12 col-xl-4">
      <div class="summary-panel card mb-4">
        <div class="card-body">
          <div class="summary-section-title mb-3">Class Overview</div>
          <div class="d-flex justify-content-between mb-2"><span class="summary-muted">Highest</span><strong><?= esc($highestDisplay) ?></strong></div>
          <div class="d-flex justify-content-between mb-2"><span class="summary-muted">Lowest</span><strong><?= esc($lowestDisplay) ?></strong></div>
          <div class="d-flex justify-content-between mb-2"><span class="summary-muted">Passed</span><strong class="text-success"><?= esc((string) $passedCount) ?></strong></div>
          <div class="d-flex justify-content-between mb-2"><span class="summary-muted">Failed</span><strong class="text-danger"><?= esc((string) $failedCount) ?></strong></div>
          <div class="d-flex justify-content-between mb-2"><span class="summary-muted">Missing</span><strong class="text-secondary"><?= esc((string) $missingCount) ?></strong></div>
          <div class="d-flex justify-content-between mb-3"><span class="summary-muted">Needs Update</span><strong class="text-warning"><?= esc((string) $needsUpdateCount) ?></strong></div>
          <div class="summary-divider pt-3">
            <div class="summary-muted small mb-2">Class performance</div>
            <div class="summary-performance-pill <?= esc($performanceClass, 'attr') ?> w-100 justify-content-between px-3 py-2">
              <span><?= esc($performanceLabel) ?></span>
              <span><?= esc($summaryAverageDisplay) ?></span>
            </div>
          </div>
        </div>
      </div>

      <div class="summary-panel card mb-4">
        <div class="card-body">
          <div class="summary-section-title mb-3">Top 5 Students</div>
          <?php if (! empty($topFive)) : ?>
            <ul class="summary-top-list">
              <?php foreach ($topFive as $index => $student) : ?>
                <?php
                $studentName = (string) ($student['student_name'] ?? 'Unknown');
                $studentGrade = (float) ($student['grade'] ?? 0);
                $studentRemarks = (string) ($student['remarks'] ?? 'Passed');
                ?>
                <li class="<?= $index === 0 ? 'pt-0' : '' ?>">
                  <div class="d-flex align-items-start justify-content-between gap-3">
                    <div>
                      <div class="fw-semibold">
                        <?php if ($index === 0) : ?>
                          <span class="text-warning me-1"><i class="fas fa-star"></i></span>
                        <?php endif; ?>
                        <?= esc($studentName) ?>
                      </div>
                      <div class="summary-muted small"><?= esc($studentRemarks) ?></div>
                    </div>
                    <div class="text-end">
                      <div class="fw-bold fs-5"><?= esc(number_format($studentGrade, 2)) ?></div>
                    </div>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php else : ?>
            <div class="summary-muted">No graded students yet.</div>
          <?php endif; ?>
        </div>
      </div>

      <div class="summary-panel card">
        <div class="card-body">
          <div class="summary-section-title mb-3">Failed Students</div>
          <?php if (! empty($warningRows)) : ?>
            <ul class="summary-warning-list">
              <?php foreach ($warningRows as $student) : ?>
                <?php
                $studentName = (string) ($student['student_name'] ?? 'Unknown');
                $studentGrade = (float) ($student['grade'] ?? 0);
                ?>
                <li>
                  <div class="d-flex align-items-center justify-content-between gap-3">
                    <div>
                      <div class="fw-semibold text-danger"><?= esc($studentName) ?></div>
                      <div class="summary-muted small">Below passing mark</div>
                    </div>
                    <div class="summary-status-pill summary-remarks-fail"><?= esc(number_format($studentGrade, 2)) ?></div>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php else : ?>
            <div class="summary-muted">No failed students in the current selection.</div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('.grade-summary-page form[action*="teacher/grades/summary"]');
    const classSelect = document.getElementById('summaryClass');
    const scheduleInput = form ? form.querySelector('input[name="schedule_id"]') : null;
    const assignInput = form ? form.querySelector('input[name="assign_id"]') : null;

    const syncSelection = function () {
      if (!classSelect || !scheduleInput || !assignInput) {
        return;
      }

      const value = String(classSelect.value || '');
      const parts = value.split(':');
      const type = parts[0] || '';
      const id = parts[1] || '0';

      if (type === 'schedule') {
        scheduleInput.value = id;
        assignInput.value = '0';
      } else if (type === 'assign') {
        assignInput.value = id;
        scheduleInput.value = '0';
      } else {
        scheduleInput.value = '0';
        assignInput.value = '0';
      }
    };

    if (classSelect) {
      classSelect.addEventListener('change', syncSelection);
      syncSelection();
    }
  });
</script>
