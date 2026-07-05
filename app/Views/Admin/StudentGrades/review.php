<?php
$submissionId = (int) ($submissionId ?? 0);
$teacherName = (string) ($teacherName ?? '');
$subjectName = (string) ($subjectName ?? '');
$gradeLevelName = (string) ($gradeLevelName ?? '');
$sectionName = (string) ($sectionName ?? '');
$quarterLabel = (string) ($quarterLabel ?? '1');
$statusLabel = (string) ($statusLabel ?? 'Draft');
$statusBadge = (string) ($statusBadge ?? 'bg-warning text-dark');
$updatedAt = (string) ($updatedAt ?? '');
$rejectionReason = (string) ($rejectionReason ?? '');
$studentRows = $studentRows ?? [];
$summary = $summary ?? ['total_students' => 0, 'passed' => 0, 'failed' => 0, 'average' => 0, 'missing' => 0];
$history = $history ?? [];
$isSubmitted = $statusLabel === 'Submitted';
$isApproved = $statusLabel === 'Approved';
$isRejected = $statusLabel === 'Rejected';
?>

<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <div class="text-uppercase fw-semibold small text-muted mb-1">Class Grade Review</div>
        <h3 class="fw-bold mb-1">Teacher: <?= esc($teacherName !== '' ? $teacherName : 'N/A') ?></h3>
        <div class="text-muted">Subject: <?= esc($subjectName !== '' ? $subjectName : 'N/A') ?></div>
      </div>
      <a href="<?= base_url('admin/view-student-grades') ?>" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Back to List</a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success shadow-sm"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger shadow-sm"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <style>
      .review-shell {
        border: 0;
        border-radius: 24px;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.08);
      }

      .review-header {
        background: linear-gradient(135deg, #111827 0%, #1d4ed8 100%);
        color: #fff;
        border-radius: 24px 24px 0 0;
        padding: 28px;
      }

      .review-chip {
        border: 1px solid rgba(255, 255, 255, 0.16);
        background: rgba(255, 255, 255, 0.08);
        border-radius: 999px;
        padding: 0.45rem 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        margin-right: 0.5rem;
        margin-bottom: 0.5rem;
      }

      .summary-card {
        border: 1px solid #e7edf5;
        border-radius: 18px;
        background: linear-gradient(180deg, #fff, #f8fbff);
        height: 100%;
      }

      .summary-card .label {
        font-size: 0.8rem;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
      }

      .summary-card .value {
        font-size: 1.65rem;
        font-weight: 800;
      }

      .student-grade-table thead th {
        background: #0f172a;
        color: #fff;
        border-bottom: 0;
      }

      .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 0.75rem;
      }

      .empty-row td {
        text-align: center;
        color: #64748b;
        padding-top: 1rem;
        padding-bottom: 1rem;
      }
    </style>

    <div class="card review-shell">
      <div class="review-header">
        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
          <div>
            <div class="mb-2"><span class="badge <?= esc($statusBadge) ?> text-uppercase">Status: <?= esc($statusLabel) ?></span></div>
            <h4 class="fw-bold mb-3">Quarter <?= esc($quarterLabel) ?></h4>
            <div class="d-flex flex-wrap">
              <span class="review-chip"><i class="fas fa-user-tie"></i> Teacher: <?= esc($teacherName !== '' ? $teacherName : 'N/A') ?></span>
              <span class="review-chip"><i class="fas fa-book"></i> Subject: <?= esc($subjectName !== '' ? $subjectName : 'N/A') ?></span>
              <span class="review-chip"><i class="fas fa-layer-group"></i> Grade Level: <?= esc($gradeLevelName !== '' ? $gradeLevelName : 'N/A') ?></span>
              <span class="review-chip"><i class="fas fa-door-open"></i> Section: <?= esc($sectionName !== '' ? $sectionName : 'N/A') ?></span>
            </div>
          </div>
          <div class="text-end">
            <div class="small text-white-50 mb-1">Last Updated</div>
            <div class="fw-semibold"><?= esc($updatedAt !== '' ? date('F d, Y h:i A', strtotime($updatedAt)) : 'N/A') ?></div>
          </div>
        </div>
      </div>

      <div class="card-body p-4 p-lg-5">
        <?php if ($isRejected && $rejectionReason !== ''): ?>
          <div class="alert alert-danger mb-4">
            <div class="fw-semibold mb-1">Rejected reason</div>
            <div><?= esc($rejectionReason) ?></div>
          </div>
        <?php endif; ?>

        <div class="summary-grid mb-4">
          <div>
            <div class="summary-card p-3 h-100">
              <div class="label mb-2">Total Students</div>
              <div class="value"><?= esc((string) ($summary['total_students'] ?? 0)) ?></div>
            </div>
          </div>
          <div>
            <div class="summary-card p-3 h-100">
              <div class="label mb-2">Passed</div>
              <div class="value text-success"><?= esc((string) ($summary['passed'] ?? 0)) ?></div>
            </div>
          </div>
          <div>
            <div class="summary-card p-3 h-100">
              <div class="label mb-2">Failed</div>
              <div class="value text-danger"><?= esc((string) ($summary['failed'] ?? 0)) ?></div>
            </div>
          </div>
          <div>
            <div class="summary-card p-3 h-100">
              <div class="label mb-2">Average</div>
              <div class="value text-primary"><?= esc(number_format((float) ($summary['average'] ?? 0), 2)) ?></div>
            </div>
          </div>
          <div>
            <div class="summary-card p-3 h-100">
              <div class="label mb-2">Missing Records</div>
              <div class="value text-secondary"><?= esc((string) ($summary['missing'] ?? 0)) ?></div>
            </div>
          </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
          <div class="card-header bg-white border-bottom-0 pb-0">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
              <div>
                <h5 class="mb-1">Student Grades</h5>
                <div class="text-muted">Read-only list of grades for the selected class.</div>
              </div>
              <span class="badge bg-light text-dark border"><?= esc((string) count($studentRows)) ?> students</span>
            </div>
          </div>
          <div class="card-body pt-3">
            <div class="table-responsive">
              <table class="table table-hover align-middle student-grade-table mb-0">
                <thead>
                  <tr>
                    <th style="width:40px">#</th>
                    <th>Student Name</th>
                    <th>Final Grade</th>
                    <th>Remarks</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($studentRows as $reviewIdx => $row): ?>
                    <tr>
                      <td><?= $reviewIdx + 1 ?></td>
                      <td><?= esc((string) ($row['student_name'] ?? 'N/A')) ?></td>
                      <?php $finalGrade = (string) ($row['final_grade'] ?? ''); ?>
                      <td class="fw-semibold <?= $finalGrade === '' || $finalGrade === '—' ? 'text-muted' : '' ?>"><?= esc($finalGrade !== '' ? $finalGrade : 'No Record') ?></td>
                      <td>
                        <?php $remark = (string) ($row['remarks'] ?? 'Missing'); ?>
                        <span class="badge <?= $remark === 'Passed' ? 'bg-success' : ($remark === 'Failed' ? 'bg-danger' : 'bg-secondary') ?>"><?= esc($remark !== '' ? $remark : 'No Record') ?></span>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                  <?php if (empty($studentRows)): ?>
                    <tr class="empty-row">
                      <td colspan="4">No student grade records found.</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
          <div>
            <?php if ($isApproved): ?>
              <span class="badge bg-success px-3 py-2">Grades Approved and Locked</span>
            <?php elseif ($isRejected): ?>
              <span class="badge bg-danger px-3 py-2">Returned to Teacher for Revision</span>
            <?php else: ?>
              <span class="badge bg-info px-3 py-2">Ready for Admin Review</span>
            <?php endif; ?>
          </div>

          <div class="d-flex flex-wrap gap-2">
            <?php if ($isSubmitted): ?>
              <form method="post" action="<?= base_url('admin/view-student-grades/approve/' . $submissionId) ?>">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-success" onclick="return confirm('Approve these grades and lock the record?');">Approve Grades</button>
              </form>
              <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">Reject Grades</button>
            <?php elseif ($isRejected): ?>
              <form method="post" action="<?= base_url('admin/view-student-grades/return/' . $submissionId) ?>">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-warning" onclick="return confirm('Return this submission to the teacher for revision?');">Send Back to Teacher</button>
              </form>
            <?php elseif ($isApproved): ?>
              <button type="button" class="btn btn-secondary" disabled>Grades Approved and Locked</button>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Reject Grades</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="post" action="<?= base_url('admin/view-student-grades/reject/' . $submissionId) ?>">
        <?= csrf_field() ?>
        <div class="modal-body">
          <label class="form-label fw-semibold">Reason</label>
          <textarea name="reason" rows="4" class="form-control" placeholder="Incorrect grading, missing entries, or other revision notes" required></textarea>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-danger">Submit Rejection</button>
        </div>
      </form>
    </div>
  </div>
</div>