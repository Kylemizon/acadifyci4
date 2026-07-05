<?php $gradeSubmissions = $gradeSubmissions ?? []; ?>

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
          $classLabel = trim((string) (($row['grade_name'] ?? '') . '-' . ($row['section_name'] ?? '') . ' | ' . ($row['subject_name'] ?? '')));
          $badgeClass = $status === 'Locked' ? 'bg-danger' : ($status === 'Submitted' ? 'bg-success' : 'bg-secondary');
        ?>
        <tr>
          <td><?= $gsIdx + 1 ?></td>
          <td><?= esc($teacherName !== '' ? $teacherName : 'N/A') ?></td>
          <td><?= esc($classLabel !== '' ? $classLabel : 'N/A') ?></td>
          <td><?= esc((string) ($row['quarter'] ?? 'N/A')) ?></td>
          <td><span class="badge <?= esc($badgeClass) ?>"><?= esc($status) ?></span></td>
          <td><?= esc((string) ($row['updated_at'] ?? 'N/A')) ?></td>
          <td class="text-end">
            <?php if ($status === 'Locked'): ?>
              <form action="<?= base_url('admin/teacher-management/submissions/unlock/' . $submissionId) ?>" method="post" class="d-inline">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-success" onclick="return confirm('Unlock this submission?')">Unlock</button>
              </form>
            <?php else: ?>
              <form action="<?= base_url('admin/teacher-management/submissions/lock/' . $submissionId) ?>" method="post" class="d-inline">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Lock this submission? Teacher can no longer edit grades.')">Lock</button>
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
