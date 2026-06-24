<?php
$submissionId = (int) ($submissionId ?? 0);
$teacherName = (string) ($teacherName ?? '');
$subjectName = (string) ($subjectName ?? '');
$gradeLevelName = (string) ($gradeLevelName ?? '');
$sectionName = (string) ($sectionName ?? '');
$attendanceDate = (string) ($attendanceDate ?? '');
$statusLabel = (string) ($statusLabel ?? 'Ongoing');
$statusBadge = (string) ($statusBadge ?? 'bg-warning text-dark');
$updatedAt = (string) ($updatedAt ?? '');
$rejectionReason = (string) ($rejectionReason ?? '');
$studentRows = $studentRows ?? [];
$summary = $summary ?? ['total_students' => 0, 'present' => 0, 'absent' => 0, 'late' => 0, 'attendance_rate' => 0];
$history = $history ?? [];
$isSubmitted = $statusLabel === 'Submitted';
$isApproved = $statusLabel === 'Approved';
$isRejected = $statusLabel === 'Rejected';
?>

<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <div class="text-uppercase fw-semibold small text-muted mb-1">Class Attendance Review</div>
        <h3 class="fw-bold mb-1">Teacher: <?= esc($teacherName !== '' ? $teacherName : 'N/A') ?></h3>
        <div class="text-muted">Subject: <?= esc($subjectName !== '' ? $subjectName : 'N/A') ?></div>
      </div>
      <a href="<?= base_url('admin/attendance-monitoring') ?>" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Back to List</a>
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
        background: linear-gradient(135deg, #0b132b 0%, #0f766e 100%);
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

      .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        gap: 0.75rem;
      }

      .summary-card {
        border: 1px solid #e7edf5;
        border-radius: 18px;
        background: linear-gradient(180deg, #fff, #f8fbff);
      }

      .summary-card .label {
        font-size: 0.8rem;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
      }

      .summary-card .value {
        font-size: 1.6rem;
        font-weight: 800;
      }

      .attendance-table thead th {
        background: #0f172a;
        color: #fff;
      }
    </style>

    <div class="card review-shell">
      <div class="review-header">
        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
          <div>
            <div class="mb-2"><span class="badge <?= esc($statusBadge) ?> text-uppercase">Status: <?= esc($statusLabel) ?></span></div>
            <div class="d-flex flex-wrap">
              <span class="review-chip"><i class="fas fa-user-tie"></i> Teacher: <?= esc($teacherName !== '' ? $teacherName : 'N/A') ?></span>
              <span class="review-chip"><i class="fas fa-book"></i> Subject: <?= esc($subjectName !== '' ? $subjectName : 'N/A') ?></span>
              <span class="review-chip"><i class="fas fa-layer-group"></i> Grade: <?= esc($gradeLevelName !== '' ? $gradeLevelName : 'N/A') ?></span>
              <span class="review-chip"><i class="fas fa-door-open"></i> Section: <?= esc($sectionName !== '' ? $sectionName : 'N/A') ?></span>
              <span class="review-chip"><i class="fas fa-calendar-alt"></i> Date: <?= esc($attendanceDate !== '' ? date('F d, Y', strtotime($attendanceDate)) : 'N/A') ?></span>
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
            <div class="fw-semibold mb-1">Rejected Reason</div>
            <div><?= esc($rejectionReason) ?></div>
          </div>
        <?php endif; ?>

        <div class="summary-grid mb-4">
          <div class="summary-card p-3"><div class="label mb-1">Total Students</div><div class="value"><?= esc((string) ($summary['total_students'] ?? 0)) ?></div></div>
          <div class="summary-card p-3"><div class="label mb-1">Present</div><div class="value text-success"><?= esc((string) ($summary['present'] ?? 0)) ?></div></div>
          <div class="summary-card p-3"><div class="label mb-1">Absent</div><div class="value text-danger"><?= esc((string) ($summary['absent'] ?? 0)) ?></div></div>
          <div class="summary-card p-3"><div class="label mb-1">Late</div><div class="value text-warning"><?= esc((string) ($summary['late'] ?? 0)) ?></div></div>
          <div class="summary-card p-3"><div class="label mb-1">Attendance Rate</div><div class="value text-primary"><?= esc(number_format((float) ($summary['attendance_rate'] ?? 0), 2)) ?>%</div></div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
          <div class="card-header bg-white border-bottom-0 pb-0">
            <h5 class="mb-1">Attendance Table</h5>
            <div class="text-muted">Read-only class attendance records.</div>
          </div>
          <div class="card-body pt-3">
            <div class="table-responsive">
              <table class="table table-hover align-middle attendance-table mb-0">
                <thead>
                  <tr>
                    <th>Student Name</th>
                    <th>Status</th>
                    <th>Time In</th>
                    <th>Remarks</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($studentRows as $row): ?>
                    <?php $attendanceStatus = (string) ($row['status'] ?? 'No Record'); ?>
                    <tr>
                      <td><?= esc((string) ($row['student_name'] ?? 'N/A')) ?></td>
                      <td>
                        <span class="badge <?= $attendanceStatus === 'Present' ? 'bg-success' : ($attendanceStatus === 'Absent' ? 'bg-danger' : ($attendanceStatus === 'Late' ? 'bg-warning text-dark' : 'bg-secondary')) ?>">
                          <?= esc($attendanceStatus) ?>
                        </span>
                      </td>
                      <td><?= esc((string) ($row['time_in'] ?? '') !== '' ? (string) ($row['time_in'] ?? '') : '—') ?></td>
                      <td><?= esc((string) ($row['remarks'] ?? '') !== '' ? (string) ($row['remarks'] ?? '') : '—') ?></td>
                    </tr>
                  <?php endforeach; ?>
                  <?php if (empty($studentRows)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">No attendance records found.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
          <div class="card-body">
            <h5 class="mb-1">Submission History</h5>
            <div class="text-muted mb-3">Audit trail of attendance submission actions.</div>
            <div class="table-responsive">
              <table class="table table-sm align-middle mb-0">
                <thead>
                  <tr>
                    <th>Action</th>
                    <th>By</th>
                    <th>Date</th>
                    <th>Remarks</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($history as $entry): ?>
                    <tr>
                      <td><?= esc((string) ($entry['action'] ?? 'Status Updated')) ?></td>
                      <td><?= esc((string) ($entry['by'] ?? 'Administrator')) ?></td>
                      <td><?= esc((string) ($entry['date'] ?? '—')) ?></td>
                      <td><?= esc((string) ($entry['remarks'] ?? '') !== '' ? (string) ($entry['remarks'] ?? '') : '—') ?></td>
                    </tr>
                  <?php endforeach; ?>
                  <?php if (empty($history)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">No submission history available.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
          <div>
            <?php if ($isApproved): ?>
              <span class="badge bg-success px-3 py-2">Attendance Finalized (Locked)</span>
            <?php elseif ($isRejected): ?>
              <span class="badge bg-danger px-3 py-2">Needs Correction</span>
            <?php else: ?>
              <span class="badge bg-primary px-3 py-2">Waiting for Admin Decision</span>
            <?php endif; ?>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <?php if ($isSubmitted): ?>
              <form method="post" action="<?= base_url('admin/attendance-monitoring/approve/' . $submissionId) ?>">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-success" onclick="return confirm('Approve and lock this attendance record?');">Approve Attendance</button>
              </form>
              <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">Reject</button>
            <?php elseif ($isRejected): ?>
              <form method="post" action="<?= base_url('admin/attendance-monitoring/return/' . $submissionId) ?>">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-warning" onclick="return confirm('Send this record back to the teacher?');">Send Back to Teacher</button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Reject Attendance</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="post" action="<?= base_url('admin/attendance-monitoring/reject/' . $submissionId) ?>">
        <?= csrf_field() ?>
        <div class="modal-body">
          <label class="form-label fw-semibold">Reason</label>
          <textarea name="reason" rows="4" class="form-control" placeholder="Missing entries / incorrect attendance data" required></textarea>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-danger">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>
