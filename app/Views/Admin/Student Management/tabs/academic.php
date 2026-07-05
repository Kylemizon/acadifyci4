<?php
  $studentProfile = $studentProfile ?? [];
  $subjectGrades = $subjectGrades ?? [];
?>
<div class="tab-pane fade" id="studentTabAcademic" role="tabpanel">
  <div class="row g-3">
    <div class="col-12">
      <div class="profile-card">
        <h6 class="fw-bold mb-3">Academic Information</h6>
        <div class="profile-grid">
          <div><span class="student-modal-label">Grade Level</span><div class="fw-semibold"><?= esc((string) ($studentProfile['grade_name'] ?? 'N/A')) ?></div></div>
          <div><span class="student-modal-label">Section</span><div class="fw-semibold"><?= esc((string) ($studentProfile['section_name'] ?? 'N/A')) ?></div></div>
          <div><span class="student-modal-label">School Year</span><div class="fw-semibold"><?= esc((string) ($studentProfile['school_year'] ?? 'N/A')) ?></div></div>
          <div><span class="student-modal-label">Enrollment Date</span><div class="fw-semibold"><?= esc((string) ($studentProfile['enrollment_date'] ?? 'N/A')) ?></div></div>
          <div><span class="student-modal-label">Adviser / Class Teacher</span><div class="fw-semibold"><?= esc((string) ($studentProfile['assigned_teacher'] ?? 'Not assigned')) ?></div></div>
        </div>
      </div>
    </div>
    <div class="col-12">
      <div class="profile-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
          <h6 class="fw-bold mb-0">Subjects & Grades</h6>
          <div class="small text-muted">General Average: <strong><?= esc(number_format((float) ($studentProfile['general_average'] ?? 0), 2)) ?></strong></div>
        </div>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead>
              <tr>
                <th>Subject Name</th>
                <th>Teacher</th>
                <th class="text-center">Grade</th>
                <th class="text-center">Remarks</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($subjectGrades)): ?>
                <tr>
                  <td colspan="4" class="text-center text-muted py-3">No subject grades available.</td>
                </tr>
              <?php else: ?>
                <?php foreach ($subjectGrades as $subjectGrade): ?>
                  <?php $remarks = (string) ($subjectGrade['remarks'] ?? 'N/A'); ?>
                  <tr>
                    <td><?= esc((string) ($subjectGrade['subject_name'] ?? 'N/A')) ?></td>
                    <td><?= esc((string) ($subjectGrade['teacher_name'] ?? 'Not assigned')) ?></td>
                    <td class="text-center"><?= esc(number_format((float) ($subjectGrade['grade'] ?? 0), 2)) ?></td>
                    <td class="text-center">
                      <span class="badge <?= $remarks === 'Passed' ? 'bg-success' : 'bg-danger' ?>"><?= esc($remarks) ?></span>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
        <div class="mt-2 small">
          Honors: <strong><?= esc(trim((string) ($studentProfile['honors'] ?? '')) !== '' ? (string) $studentProfile['honors'] : 'None') ?></strong>
        </div>
      </div>
    </div>
  </div>
</div>
