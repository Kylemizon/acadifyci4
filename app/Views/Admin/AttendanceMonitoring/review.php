<?php
$submissionId = (int) ($submissionId ?? 0);
$teacherName = (string) ($teacherName ?? '');
$subjectName = (string) ($subjectName ?? '');
$gradeLevelName = (string) ($gradeLevelName ?? '');
$sectionName = (string) ($sectionName ?? '');
$attendanceDate = (string) ($attendanceDate ?? '');
$statusLabel = (string) ($statusLabel ?? 'Ongoing');
$updatedAt = (string) ($updatedAt ?? '');
$rejectionReason = (string) ($rejectionReason ?? '');
$studentRows = $studentRows ?? [];
$summary = $summary ?? ['total_students' => 0, 'present' => 0, 'absent' => 0, 'late' => 0, 'attendance_rate' => 0];
$history = $history ?? [];
$isRejected = $statusLabel === 'Rejected';

$statusChipMap = [
    'Ongoing' => 'at-chip-neutral',
    'Submitted' => 'at-chip-warn',
    'Approved' => 'at-chip-good',
    'Rejected' => 'at-chip-bad',
];
$statusChipClass = $statusChipMap[$statusLabel] ?? 'at-chip-muted';
?>

<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <div class="text-uppercase fw-semibold small text-muted mb-1">Class Attendance Review</div>
        <h3 class="fw-bold mb-1">Teacher: <?= esc($teacherName !== '' ? $teacherName : 'None') ?></h3>
        <div class="text-muted">Subject: <?= esc($subjectName !== '' ? $subjectName : 'None') ?></div>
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

      .at-chip {
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.35rem 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        white-space: nowrap;
      }

      .at-chip-neutral { background: #fef3c7; color: #92400e; }
      .at-chip-warn { background: #dbeafe; color: #1d4ed8; }
      .at-chip-good { background: #dcfce7; color: #15803d; }
      .at-chip-bad { background: #fee2e2; color: #b91c1c; }
      .at-chip-muted { background: #f5f5f4; color: #57534e; }
    </style>

    <div class="card review-shell">
      <div class="review-header">
        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
          <div>
            <div class="mb-2"><span class="at-chip <?= esc($statusChipClass) ?> text-uppercase">Status: <?= esc($statusLabel) ?></span></div>
            <div class="d-flex flex-wrap">
              <span class="review-chip"><i class="fas fa-user-tie"></i> Teacher: <?= esc($teacherName !== '' ? $teacherName : 'None') ?></span>
              <span class="review-chip"><i class="fas fa-book"></i> Subject: <?= esc($subjectName !== '' ? $subjectName : 'None') ?></span>
              <span class="review-chip"><i class="fas fa-layer-group"></i> Grade: <?= esc($gradeLevelName !== '' ? $gradeLevelName : 'None') ?></span>
              <span class="review-chip"><i class="fas fa-door-open"></i> Section: <?= esc($sectionName !== '' ? $sectionName : 'None') ?></span>
              <span class="review-chip"><i class="fas fa-calendar-alt"></i> Date: <?= esc($attendanceDate !== '' ? date('F d, Y', strtotime($attendanceDate)) : 'None') ?></span>
            </div>
          </div>
          <div class="text-end">
            <div class="small text-white-50 mb-1">Last Updated</div>
            <div class="fw-semibold"><?= esc($updatedAt !== '' ? date('F d, Y h:i A', strtotime($updatedAt)) : 'None') ?></div>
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
                    <th style="width:40px">#</th>
                    <th>Student Name</th>
                    <th>Status</th>
                    <th>Time In</th>
                    <th>Remarks</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($studentRows as $attIdx => $row): ?>
                    <?php
                      $attendanceStatus = (string) ($row['status'] ?? 'No Record');
                      $attChipClass = $attendanceStatus === 'Present' ? 'at-chip-good' : ($attendanceStatus === 'Absent' ? 'at-chip-bad' : ($attendanceStatus === 'Late' ? 'at-chip-neutral' : 'at-chip-muted'));
                    ?>
                    <tr>
                      <td><?= $attIdx + 1 ?></td>
                      <td class="fw-semibold"><?= esc((string) ($row['student_name'] ?? 'None')) ?></td>
                      <td>
                        <span class="at-chip <?= $attChipClass ?>">
                          <?= esc($attendanceStatus) ?>
                        </span>
                      </td>
                      <td><?= esc((string) ($row['time_in'] ?? '') !== '' ? (string) ($row['time_in'] ?? '') : 'None') ?></td>
                      <td><?= esc((string) ($row['remarks'] ?? '') !== '' ? (string) ($row['remarks'] ?? '') : 'None') ?></td>
                    </tr>
                  <?php endforeach; ?>
                  <?php if (empty($studentRows)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No attendance records found.</td></tr>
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
                      <td><?= esc((string) ($entry['date'] ?? 'None')) ?></td>
                      <td><?= esc((string) ($entry['remarks'] ?? '') !== '' ? (string) ($entry['remarks'] ?? '') : 'None') ?></td>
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

      </div>
    </div>
  </div>
</div>
