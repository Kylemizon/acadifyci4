<?php
$adviserAssignments = $adviserAssignments ?? [];
$supportsAdviserAssignment = $supportsAdviserAssignment ?? false;
?>

<div class="card card-round academic-card mt-4">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
      <div>
        <h5 class="mb-1">Assigned Advisers</h5>
        <p class="text-muted mb-0">Section advisers assigned from the teacher schedule table above.</p>
      </div>
      <span class="badge bg-light text-dark border"><?= esc((string) count($adviserAssignments)) ?> assignments</span>
    </div>

    <?php if (! $supportsAdviserAssignment): ?>
      <div class="alert alert-warning mb-0" role="alert">
        Adviser assignment requires the adviser_assignment_tbl schema. Please run the latest SQL patch first.
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th style="width:40px">#</th>
              <th>Adviser</th>
              <th>Grade &amp; Section</th>
              <th>School Year</th>
              <th>Term</th>
              <th>Assigned Date</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($adviserAssignments as $advIdx => $assignment): ?>
              <?php
                $assignmentId = (int) ($assignment['adviser_assignment_id'] ?? 0);
                $firstName = trim((string) ($assignment['first_name'] ?? ''));
                $lastName = trim((string) ($assignment['last_name'] ?? ''));
                $adviserName = trim($firstName . ' ' . $lastName);
                $initials = strtoupper(mb_substr($firstName, 0, 1) . mb_substr($lastName, 0, 1));
                $assignedDate = (string) ($assignment['assigned_date'] ?? '');
                $assignedDateLabel = '-';
                if ($assignedDate !== '') {
                  $assignedTimestamp = strtotime($assignedDate);
                  if ($assignedTimestamp !== false) {
                    $assignedDateLabel = date('M d, Y', $assignedTimestamp);
                  }
                }
              ?>
              <tr>
                <td><?= $advIdx + 1 ?></td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="am-avatar"><?= esc($initials !== '' ? $initials : '?') ?></div>
                    <?= esc($adviserName !== '' ? $adviserName : 'None') ?>
                  </div>
                </td>
                <td>
                  <?= esc((string) ($assignment['grade_name'] ?? 'None')) ?>
                  <span class="am-chip am-chip-code ms-1"><?= esc((string) ($assignment['section_name'] ?? 'None')) ?></span>
                </td>
                <td><?= esc((string) ($assignment['school_year'] ?? 'None')) ?></td>
                <td><?= esc((string) ($assignment['term'] ?? 'None')) ?></td>
                <td><?= esc($assignedDateLabel) ?></td>
                <td class="text-end">
                  <form action="<?= base_url('admin/academic-management/advisers/unassign/' . $assignmentId) ?>" method="post" class="d-inline" onsubmit="return confirm('Remove this adviser assignment?');">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-danger" type="submit"><i class="fas fa-user-minus me-1"></i>Unassign</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($adviserAssignments)): ?>
              <tr>
                <td colspan="7" class="text-center text-muted py-4">No advisers assigned yet.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
