<?php $gradeSubmissions = $gradeSubmissions ?? []; ?>

<style>
  .tm-chip {
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 600;
    padding: 0.3rem 0.7rem;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    white-space: nowrap;
  }

  .tm-chip-draft { background: #f5f5f4; color: #57534e; }
  .tm-chip-submitted { background: #dbeafe; color: #1d4ed8; }
  .tm-chip-locked { background: #fee2e2; color: #b91c1c; }

  .tm-row-name { font-weight: 600; color: #1c1917; }
  .tm-row-sub { font-size: 0.78rem; color: #78716c; }
</style>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <h5 class="mb-0">Grade Submission Control</h5>
  <span class="badge bg-primary-subtle text-primary"><?= esc((string) count($gradeSubmissions)) ?> records</span>
</div>

<div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead>
      <tr>
        <th style="width:40px">#</th>
        <th>Teacher</th>
        <th>Class</th>
        <th>Quarter</th>
        <th>Status</th>
        <th>Updated</th>
        <th class="text-end">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($gradeSubmissions as $gsIdx => $row): ?>
        <?php
          $submissionId = (int) ($row['submission_id'] ?? 0);
          $status = (string) ($row['status'] ?? 'Draft');
          $teacherName = trim((string) (($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')));
          $gradeName = trim((string) ($row['grade_name'] ?? ''));
          $sectionName = trim((string) ($row['section_name'] ?? ''));
          $subjectName = trim((string) ($row['subject_name'] ?? ''));
          $sectionLabel = trim($gradeName . ($sectionName !== '' ? '-' . $sectionName : ''));
          $chipClass = $status === 'Locked' ? 'tm-chip-locked' : ($status === 'Submitted' ? 'tm-chip-submitted' : 'tm-chip-draft');
          $chipIcon = $status === 'Locked' ? 'fa-lock' : ($status === 'Submitted' ? 'fa-paper-plane' : 'fa-pen');
          $updatedAt = (string) ($row['updated_at'] ?? '');
        ?>
        <tr>
          <td><?= $gsIdx + 1 ?></td>
          <td><?= esc($teacherName !== '' ? $teacherName : 'None') ?></td>
          <td>
            <div class="tm-row-name"><?= esc($sectionLabel !== '' ? $sectionLabel : 'None') ?></div>
            <?php if ($subjectName !== ''): ?>
              <div class="tm-row-sub"><?= esc($subjectName) ?></div>
            <?php endif; ?>
          </td>
          <td><?= esc((string) ($row['quarter'] ?? 'None')) ?></td>
          <td>
            <span class="tm-chip <?= esc($chipClass, 'attr') ?>"><i class="fas <?= esc($chipIcon, 'attr') ?>"></i> <?= esc($status) ?></span>
          </td>
          <td><?= esc($updatedAt !== '' ? $updatedAt : 'None') ?></td>
          <td class="text-end">
            <?php if ($status === 'Locked'): ?>
              <form action="<?= base_url('admin/teacher-management/submissions/unlock/' . $submissionId) ?>" method="post" class="d-inline">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-success" onclick="return confirm('Unlock this submission?')">
                  <i class="fas fa-unlock me-1"></i>Unlock
                </button>
              </form>
            <?php else: ?>
              <form action="<?= base_url('admin/teacher-management/submissions/lock/' . $submissionId) ?>" method="post" class="d-inline">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Lock this submission? Teacher can no longer edit grades.')">
                  <i class="fas fa-lock me-1"></i>Lock
                </button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($gradeSubmissions)): ?>
        <tr>
          <td colspan="7" class="text-center text-muted py-4">No grade submission records found.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
