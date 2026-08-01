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
<style>
  .encode-page { padding-bottom: 2rem; }

  .encode-shell {
    position: relative;
    overflow: hidden;
    border-radius: 28px;
    padding: 1.5rem;
    color: #f8fafc;
    background: linear-gradient(135deg, #0f172a 0%, #12385a 46%, #0f766e 100%);
    box-shadow: 0 28px 60px rgba(15, 23, 42, 0.26);
    margin-bottom: 1.5rem;
  }

  .encode-shell::before,
  .encode-shell::after {
    content: '';
    position: absolute;
    border-radius: 999px;
    pointer-events: none;
    filter: blur(12px);
    opacity: 0.18;
  }

  .encode-shell::before { width: 220px; height: 220px; right: -40px; top: -50px; background: #fbbf24; }
  .encode-shell::after { width: 160px; height: 160px; left: -20px; bottom: -50px; background: #34d399; }

  .encode-eyebrow {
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
    position: relative;
  }

  .encode-shell h3, .encode-shell .text-white-50 { position: relative; }

  .encode-card, .encode-page .card {
    border: 0;
    border-radius: 22px;
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.08);
  }

  .encode-page .table thead th {
    background: #0f172a;
    color: #f8fafc;
    border-color: rgba(255, 255, 255, 0.08);
    font-size: 0.79rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  .encode-page .table tbody tr:hover { background: #f8fafc; }

  .encode-status-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.3rem 0.7rem;
    border-radius: 999px;
    font-weight: 700;
    font-size: 0.76rem;
  }

  .encode-status-saved { background: rgba(34, 197, 94, 0.12); color: #15803d; }
  .encode-status-missing { background: rgba(100, 116, 139, 0.12); color: #475569; }

  .encode-locked-banner {
    border: 0;
    border-radius: 16px;
    background: rgba(245, 158, 11, 0.12);
    color: #92400e;
    font-weight: 600;
  }

  .encode-section-title { font-size: 0.92rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; color: #0f172a; }

  /* The theme forces 16px/24px cell padding on every table. Combined with
     this table's always-visible grade <input> (Gradebook only shows an
     input once "Edit Mode" is toggled; this table's whole purpose is
     inline encoding, so it can't hide it the same way), that makes these
     rows visibly taller than the read-only tables around it. Tighten just
     the vertical padding to fix that -- keep the horizontal padding the
     same as every other table (Class Roster, class list) so the columns
     don't lose their side breathing room. */
  #encode-section .table > tbody > tr > td,
  #encode-section .table > tbody > tr > th {
    padding: 6px 24px !important;
    vertical-align: middle;
  }

  #encode-section .grade-input {
    max-width: 100px;
    height: 30px;
    padding: 2px 8px;
    font-size: 0.85rem;
  }
</style>
<div class="container encode-page">
  <div class="page-inner">
    <div class="encode-shell">
      <div class="encode-eyebrow"><i class="fas fa-book"></i> Grades</div>
      <h3 class="fw-bold mt-2 mb-1 text-white">My Assigned Classes</h3>
      <div class="text-white-50">Select a class before encoding grades.</div>
    </div>

    <div class="card mb-4 encode-card">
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
        <div class="alert encode-locked-banner d-flex align-items-center gap-2 mb-4" role="alert">
          <i class="fas fa-lock"></i>
          <div>Editing locked: this class is currently <?= esc($gradeSubmissionStatus) ?>.</div>
        </div>
      <?php endif; ?>
      <div class="card mb-4 encode-card">
        <div class="card-body">
          <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
            <div>
              <div class="encode-section-title mb-1">Class Roster</div>
              <h4 class="fw-bold mb-1"><?= esc($classLabel !== '' ? $classLabel : 'Class') ?><?= $subjectLabel !== '' ? ' | ' . esc($subjectLabel) : '' ?></h4>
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

          <div class="table-responsive">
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
                    $statusPillClass = $statusLabel === 'Saved' ? 'encode-status-saved' : 'encode-status-missing';
                    $statusIcon = $statusLabel === 'Saved' ? 'fa-check-circle' : 'fa-hourglass-half';
                    ?>
                    <tr>
                      <td><?= esc($studentName !== '' ? $studentName : 'Unknown') ?></td>
                      <td><span class="encode-status-pill <?= esc($statusPillClass, 'attr') ?>"><i class="fas <?= esc($statusIcon, 'attr') ?>"></i> <?= esc($statusLabel) ?></span></td>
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

      <div class="card encode-card" id="encode-section">
        <div class="card-body">
          <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
            <div>
              <div class="encode-section-title mb-1">Encode Grades</div>
              <span class="text-muted small">Inline input with auto remarks.</span>
            </div>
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
                      <td>
                        <?php $inlineStatusPillClass = $statusLabel === 'Saved' ? 'encode-status-saved' : 'encode-status-missing'; ?>
                        <span class="encode-status-pill <?= esc($inlineStatusPillClass, 'attr') ?>"><?= esc($statusLabel) ?></span>
                      </td>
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
