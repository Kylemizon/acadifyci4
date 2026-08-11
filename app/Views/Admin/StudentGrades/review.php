<?php
$submissionId = (int) ($submissionId ?? 0);
$teacherName = (string) ($teacherName ?? '');
$subjectName = (string) ($subjectName ?? '');
$gradeLevelName = (string) ($gradeLevelName ?? '');
$sectionName = (string) ($sectionName ?? '');
$quarterLabel = (string) ($quarterLabel ?? '1');
$statusLabel = (string) ($statusLabel ?? 'Draft');
$updatedAt = (string) ($updatedAt ?? '');
$rejectionReason = (string) ($rejectionReason ?? '');
$studentRows = $studentRows ?? [];
$summary = $summary ?? ['total_students' => 0, 'passed' => 0, 'failed' => 0, 'average' => 0, 'missing' => 0];
$history = $history ?? [];
$isRejected = $statusLabel === 'Rejected';

$statusChipMap = [
    'Draft' => 'gr-chip-neutral',
    'Submitted' => 'gr-chip-warn',
    'Approved' => 'gr-chip-good',
    'Rejected' => 'gr-chip-bad',
];
$statusChipClass = $statusChipMap[$statusLabel] ?? 'gr-chip-muted';
?>

<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <div class="text-uppercase fw-semibold small text-muted mb-1">Class Grade Review</div>
        <h3 class="fw-bold mb-1">Teacher: <?= esc($teacherName !== '' ? $teacherName : 'None') ?></h3>
        <div class="text-muted">Subject: <?= esc($subjectName !== '' ? $subjectName : 'None') ?></div>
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

      .gr-chip {
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.35rem 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        white-space: nowrap;
      }

      .gr-chip-neutral { background: #fef3c7; color: #92400e; }
      .gr-chip-warn { background: #dbeafe; color: #1d4ed8; }
      .gr-chip-good { background: #dcfce7; color: #15803d; }
      .gr-chip-bad { background: #fee2e2; color: #b91c1c; }
      .gr-chip-muted { background: #f5f5f4; color: #57534e; }
    </style>

    <div class="card review-shell">
      <div class="review-header">
        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
          <div>
            <div class="mb-2"><span class="gr-chip <?= esc($statusChipClass) ?> text-uppercase">Status: <?= esc($statusLabel) ?></span></div>
            <h4 class="fw-bold mb-3">Quarter <?= esc($quarterLabel) ?></h4>
            <div class="d-flex flex-wrap">
              <span class="review-chip"><i class="fas fa-user-tie"></i> Teacher: <?= esc($teacherName !== '' ? $teacherName : 'None') ?></span>
              <span class="review-chip"><i class="fas fa-book"></i> Subject: <?= esc($subjectName !== '' ? $subjectName : 'None') ?></span>
              <span class="review-chip"><i class="fas fa-layer-group"></i> Grade Level: <?= esc($gradeLevelName !== '' ? $gradeLevelName : 'None') ?></span>
              <span class="review-chip"><i class="fas fa-door-open"></i> Section: <?= esc($sectionName !== '' ? $sectionName : 'None') ?></span>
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
                      <td><?= esc((string) ($row['student_name'] ?? 'None')) ?></td>
                      <?php $finalGrade = (string) ($row['final_grade'] ?? ''); ?>
                      <td class="fw-semibold <?= $finalGrade === '' || $finalGrade === 'None' ? 'text-muted' : '' ?>"><?= esc($finalGrade !== '' ? $finalGrade : 'No Record') ?></td>
                      <td>
                        <?php $remark = (string) ($row['remarks'] ?? 'Missing'); ?>
                        <span class="gr-chip <?= $remark === 'Passed' ? 'gr-chip-good' : ($remark === 'Failed' ? 'gr-chip-bad' : 'gr-chip-muted') ?>"><?= esc($remark !== '' ? $remark : 'No Record') ?></span>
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

      </div>
    </div>
  </div>
</div>