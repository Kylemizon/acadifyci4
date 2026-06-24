<?php
$isSubmissionLocked = (bool) ($isSubmissionLocked ?? false);
?>
<?php if (($selectedScheduleId > 0 || ($selectedAssignId ?? 0) > 0) && ! empty($selectedClass)) : ?>
  <div class="modal fade" id="editGradeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="post" action="<?= base_url('teacher/grades/save') ?>" id="editGradeForm">
          <div class="modal-header">
            <h5 class="modal-title">Edit Grade</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="schedule_id" value="<?= $selectedScheduleId ?>">
            <input type="hidden" name="assign_id" value="<?= (int) ($selectedAssignId ?? 0) ?>">
            <input type="hidden" name="quarter" id="modalQuarterInput" value="<?= esc($selectedQuarter) ?>">
            <input type="hidden" id="modalGradeField" value="">
            <div class="mb-2">
              <label class="form-label">Student</label>
              <input type="text" class="form-control" id="modalStudentName" readonly>
            </div>
            <div class="mb-2">
              <label class="form-label">Final Grade</label>
              <input type="number" step="0.01" min="0" max="100" class="form-control" id="modalGradeInput" required <?= $isSubmissionLocked ? 'disabled' : '' ?>>
            </div>
            <div>
              <label class="form-label">Remarks</label>
              <input type="text" class="form-control" id="modalRemarks" readonly>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary" <?= $isSubmissionLocked ? 'disabled' : '' ?>>Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>
<?php endif; ?>
