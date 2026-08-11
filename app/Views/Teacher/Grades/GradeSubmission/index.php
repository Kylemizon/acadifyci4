<?php
    $filters = $filters ?? [];
    $classList = $classList ?? [];
    $selectedClass = is_array($selectedClass ?? null) ? $selectedClass : [];
    $selectedScheduleId = (int) ($selectedScheduleId ?? 0);
    $selectedAssignId = (int) ($selectedAssignId ?? 0);
    $selectedQuarter = (string) ($selectedQuarter ?? 'Q1');
    $gradeLevelOptions = $gradeLevelOptions ?? [];
    $subjectOptions = $subjectOptions ?? [];
    $gradeLevelId = (int) ($filters['grade_level_id'] ?? 0);
    $subjectId = (int) ($filters['subject_id'] ?? 0);

    $submissionStatus = is_array($submissionStatus ?? null) ? $submissionStatus : [];
    $statusKey = (string) ($submissionStatus['key'] ?? 'draft');
    $statusLabel = (string) ($submissionStatus['label'] ?? 'Draft');
    $statusBadgeClass = (string) ($submissionStatus['badge_class'] ?? 'bg-warning text-dark');
    $statusIcon = (string) ($submissionStatus['icon'] ?? 'fas fa-pencil-alt');
    $lastUpdated = (string) ($submissionStatus['last_updated'] ?? 'Not yet updated');
    $rejectionReason = trim((string) ($submissionStatus['reason'] ?? ''));
    $canSubmit = (bool) ($submissionStatus['can_submit'] ?? false);
    $warningMessage = (string) ($submissionStatus['warning'] ?? '');

    $submissionSnapshot = is_array($submissionSnapshot ?? null) ? $submissionSnapshot : [];
    $totalStudents = (int) ($submissionSnapshot['total_students'] ?? 0);
    $withGrades = (int) ($submissionSnapshot['with_grades'] ?? 0);
    $missingGrades = (int) ($submissionSnapshot['missing_grades'] ?? 0);
    $classAverage = (float) ($submissionSnapshot['class_average'] ?? 0);
    $classAverageLabel = $withGrades > 0 ? number_format($classAverage, 2) : 'None';

    $submissionHistory = is_array($submissionHistory ?? null) ? $submissionHistory : [];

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

    $hasSelection = $selectedScheduleId > 0 || $selectedAssignId > 0;
    $isDraft = $statusKey === 'draft';
    $isSubmitted = $statusKey === 'submitted';
    $isApproved = $statusKey === 'approved';
    $isRejected = $statusKey === 'rejected';

    $editUrl = base_url('teacher/grades/gradebook') . '?' . http_build_query(array_filter([
        'schedule_id' => $selectedScheduleId > 0 ? $selectedScheduleId : null,
        'assign_id' => $selectedAssignId > 0 ? $selectedAssignId : null,
        'quarter' => $selectedQuarter,
    ]));

    $hiddenParams = [
        'schedule_id' => $selectedScheduleId,
        'assign_id' => $selectedAssignId,
        'quarter' => $selectedQuarter,
    ];
?>
<style>
  .submission-page {
    position: relative;
    padding-bottom: 2rem;
  }

  .submission-hero {
    border-radius: 28px;
    overflow: hidden;
    color: #f8fafc;
    background: radial-gradient(circle at 12% 20%, #22d3ee 0%, rgba(34, 211, 238, 0) 40%),
      radial-gradient(circle at 90% 15%, #f97316 0%, rgba(249, 115, 22, 0) 38%),
      linear-gradient(125deg, #0b132b 0%, #1e3a8a 46%, #0f766e 100%);
    box-shadow: 0 24px 58px rgba(15, 23, 42, 0.28);
  }

  .submission-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    font-size: 0.76rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 999px;
    padding: 0.45rem 0.8rem;
    background: rgba(15, 23, 42, 0.25);
  }

  .submission-card,
  .submission-summary-card,
  .submission-history-card {
    border: 0;
    border-radius: 20px;
    box-shadow: 0 16px 34px rgba(15, 23, 42, 0.09);
    overflow: hidden;
  }

  .submission-summary-value {
    font-size: 1.75rem;
    font-weight: 800;
    line-height: 1;
  }

  .submission-summary-label {
    text-transform: uppercase;
    font-size: 0.77rem;
    letter-spacing: 0.06em;
    color: #64748b;
  }

  .submission-muted {
    color: #64748b;
  }

  .submission-state-chip {
    border-radius: 999px;
    padding: 0.46rem 0.78rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
  }

  .submission-warning {
    border: 1px solid rgba(245, 158, 11, 0.44);
    background: linear-gradient(180deg, rgba(254, 240, 138, 0.4), rgba(251, 191, 36, 0.14));
    border-radius: 16px;
  }

  .submission-lock-box {
    border-radius: 16px;
    border: 1px dashed rgba(34, 197, 94, 0.4);
    background: rgba(34, 197, 94, 0.06);
  }

  .submission-action-btn {
    border-radius: 999px;
    min-width: 150px;
  }

  .submission-history-table thead th {
    text-transform: uppercase;
    font-size: 0.77rem;
    letter-spacing: 0.05em;
    color: #475569;
  }

  @media (max-width: 768px) {
    .submission-action-btn {
      width: 100%;
    }
  }
</style>

<div class="container submission-page">
  <div class="page-inner">
    <div class="submission-hero card mb-4">
      <div class="card-body p-4 p-lg-5">
        <div class="d-flex flex-wrap align-items-start justify-content-between gap-3">
          <div>
            <div class="submission-eyebrow mb-3"><i class="fas fa-lock"></i> Grade Submission</div>
            <h3 class="fw-bold text-white mb-2">Finalize and Lock Grade Records</h3>
            <p class="mb-0 text-white-50">Submission controls the final grading lifecycle from draft to approval.</p>
          </div>
          <div class="text-end">
            <div class="submission-muted text-white-50 small">Status</div>
            <span class="badge <?= esc($statusBadgeClass, 'attr') ?> px-3 py-2 fs-6"><i class="<?= esc($statusIcon, 'attr') ?> me-1"></i><?= esc($statusLabel) ?></span>
            <div class="submission-muted text-white-50 small mt-2">Last Updated: <?= esc($lastUpdated) ?></div>
          </div>
        </div>
      </div>
    </div>

    <div class="submission-card card mb-4">
      <div class="card-body">
        <form class="row g-3 align-items-end" method="get" action="<?= base_url('teacher/grades/submission') ?>">
          <div class="col-12 col-md-4">
            <label class="form-label" for="submissionClass">Class</label>
            <select id="submissionClass" class="form-select">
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
            <label class="form-label" for="submissionSubject">Subject</label>
            <select id="submissionSubject" name="subject_id" class="form-select">
              <option value="">Select Subject</option>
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
          <div class="col-12 col-md-3">
            <label class="form-label" for="submissionQuarter">Quarter</label>
            <select id="submissionQuarter" name="quarter" class="form-select">
              <?php foreach (['Q1' => '1st Grading', 'Q2' => '2nd Grading', 'Q3' => '3rd Grading', 'Q4' => '4th Grading'] as $value => $label) : ?>
                <option value="<?= $value ?>"<?= $value === $selectedQuarter ? ' selected' : '' ?>><?= $label ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12 col-md-2 d-grid">
            <button type="submit" class="btn btn-primary">Load</button>
          </div>
        </form>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-12 col-xl-8">
        <div class="submission-summary-card card mb-4">
          <div class="card-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
              <div>
                <h4 class="fw-bold mb-1">Submission Snapshot</h4>
                <div class="submission-muted small">
                  <?= esc($classLabel !== '' ? $classLabel : 'Select a class') ?><?= $subjectLabel !== '' ? ' | ' . esc($subjectLabel) : '' ?><?= $quarterLabel !== '' ? ' | ' . esc($quarterLabel) : '' ?>
                </div>
              </div>
              <span class="submission-state-chip <?= esc($statusBadgeClass, 'attr') ?>">
                <i class="<?= esc($statusIcon, 'attr') ?>"></i> <?= esc($statusLabel) ?>
              </span>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-12 col-md-6 col-lg-3">
                <div class="p-3 border rounded-4 h-100">
                  <div class="submission-summary-label">Total Students</div>
                  <div class="submission-summary-value"><?= esc((string) $totalStudents) ?></div>
                </div>
              </div>
              <div class="col-12 col-md-6 col-lg-3">
                <div class="p-3 border rounded-4 h-100">
                  <div class="submission-summary-label">With Grades</div>
                  <div class="submission-summary-value text-success"><?= esc((string) $withGrades) ?></div>
                </div>
              </div>
              <div class="col-12 col-md-6 col-lg-3">
                <div class="p-3 border rounded-4 h-100">
                  <div class="submission-summary-label">Missing Grades</div>
                  <div class="submission-summary-value <?= $missingGrades > 0 ? 'text-danger' : 'text-success' ?>"><?= esc((string) $missingGrades) ?></div>
                </div>
              </div>
              <div class="col-12 col-md-6 col-lg-3">
                <div class="p-3 border rounded-4 h-100">
                  <div class="submission-summary-label">Class Average</div>
                  <div class="submission-summary-value text-primary"><?= esc($classAverageLabel) ?></div>
                </div>
              </div>
            </div>

            <?php if ($missingGrades > 0) : ?>
              <div class="submission-warning p-3 mb-3">
                <div class="d-flex gap-2 align-items-start">
                  <i class="fas fa-exclamation-triangle text-warning mt-1"></i>
                  <div>
                    <div class="fw-semibold">Validation Warning</div>
                    <div><?= esc($warningMessage !== '' ? $warningMessage : 'You still have students without grades. Please complete all entries before submission.') ?></div>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <?php if ($isApproved) : ?>
              <div class="submission-lock-box p-3 mb-3">
                <div class="d-flex gap-2 align-items-start">
                  <i class="fas fa-lock text-success mt-1"></i>
                  <div>
                    <div class="fw-semibold">Grades are FINAL and LOCKED</div>
                    <div class="submission-muted">Encode Grades and Gradebook editing are disabled for this class and quarter.</div>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <?php if ($isRejected && $rejectionReason !== '') : ?>
              <div class="alert alert-danger mb-3">
                <div class="fw-semibold mb-1">Your submission was rejected</div>
                <div>Reason: <?= esc($rejectionReason) ?></div>
              </div>
            <?php endif; ?>

            <div class="d-flex flex-wrap gap-2">
              <?php if ($isDraft) : ?>
                <form method="post" action="<?= base_url('teacher/grades/save-draft') ?>" class="d-inline">
                  <?php foreach ($hiddenParams as $name => $value) : ?>
                    <input type="hidden" name="<?= esc($name, 'attr') ?>" value="<?= esc((string) $value, 'attr') ?>">
                  <?php endforeach; ?>
                  <button type="submit" class="btn btn-outline-secondary submission-action-btn"<?= ! $hasSelection ? ' disabled' : '' ?>>Save Draft</button>
                </form>
                <button type="button" class="btn btn-primary submission-action-btn" data-bs-toggle="modal" data-bs-target="#submitConfirmModal"<?= (! $hasSelection || ! $canSubmit) ? ' disabled' : '' ?>>Submit Grades</button>
              <?php elseif ($isSubmitted) : ?>
                <form method="post" action="<?= base_url('teacher/grades/cancel-submission') ?>" class="d-inline">
                  <?php foreach ($hiddenParams as $name => $value) : ?>
                    <input type="hidden" name="<?= esc($name, 'attr') ?>" value="<?= esc((string) $value, 'attr') ?>">
                  <?php endforeach; ?>
                  <button type="submit" class="btn btn-outline-danger submission-action-btn"<?= ! $hasSelection ? ' disabled' : '' ?>>Cancel Submission</button>
                </form>
              <?php elseif ($isRejected) : ?>
                <a href="<?= esc($editUrl) ?>" class="btn btn-outline-primary submission-action-btn<?= ! $hasSelection ? ' disabled' : '' ?>">Edit Grades</a>
                <button type="button" class="btn btn-primary submission-action-btn" data-bs-toggle="modal" data-bs-target="#submitConfirmModal"<?= (! $hasSelection || ! $canSubmit) ? ' disabled' : '' ?>>Resubmit</button>
              <?php else : ?>
                <span class="submission-muted">No actions available in approved state.</span>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-xl-4">
        <div class="submission-history-card card">
          <div class="card-body">
            <h5 class="fw-bold mb-3">Submission History</h5>
            <div class="table-responsive submission-history-table">
              <table class="table table-sm align-middle mb-0">
                <thead>
                  <tr>
                    <th>Action</th>
                    <th>Date</th>
                    <th>By</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($submissionHistory)) : ?>
                    <tr>
                      <td colspan="3" class="text-center submission-muted py-3">No submission history yet.</td>
                    </tr>
                  <?php else : ?>
                    <?php foreach ($submissionHistory as $entry) : ?>
                      <tr>
                        <td><?= esc((string) ($entry['action'] ?? 'Draft')) ?></td>
                        <td><?= esc((string) ($entry['date'] ?? '')) ?></td>
                        <td><?= esc((string) ($entry['by'] ?? 'Teacher')) ?></td>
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
  </div>
</div>

<div class="modal fade" id="submitConfirmModal" tabindex="-1" aria-labelledby="submitConfirmModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="submitConfirmModalLabel">Confirm Submission</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="mb-2">Are you sure you want to submit?</p>
        <p class="mb-0 text-danger">You will NOT be able to edit after this unless submission is returned to draft or rejected.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <?php $submitAction = $isRejected ? base_url('teacher/grades/resubmit') : base_url('teacher/grades/submit'); ?>
        <form method="post" action="<?= esc($submitAction) ?>" class="d-inline">
          <?php foreach ($hiddenParams as $name => $value) : ?>
            <input type="hidden" name="<?= esc($name, 'attr') ?>" value="<?= esc((string) $value, 'attr') ?>">
          <?php endforeach; ?>
          <button type="submit" class="btn btn-primary">Yes, Submit</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form[action*="teacher/grades/submission"]');
    const classSelect = document.getElementById('submissionClass');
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
