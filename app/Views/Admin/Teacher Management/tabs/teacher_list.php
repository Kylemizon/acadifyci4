<?php
$teachers = $teachers ?? [];
$teacherDependencyCounts = $teacherDependencyCounts ?? [];
?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <h5 class="mb-0">Teacher Directory</h5>
  <input type="text" class="form-control" style="max-width: 280px;" placeholder="Search teacher (UI only)">
</div>

<div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead>
      <tr>
        <th style="width:40px">#</th>
        <th>Teacher</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Status</th>
        <th>Dependencies</th>
        <th class="text-end">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($teachers as $tchIdx => $teacher): ?>
        <?php
          $teacherId = (int) ($teacher['teacher_id'] ?? 0);
          $userId = (int) ($teacher['user_id'] ?? 0);
          $teacherName = trim((string) (($teacher['first_name'] ?? '') . ' ' . ($teacher['last_name'] ?? '')));
          $status = (string) ($teacher['status'] ?? 'Inactive');
          $badgeClass = strtolower($status) === 'active' ? 'bg-success' : 'bg-secondary';
          $dependency = $teacherDependencyCounts[$teacherId] ?? ['schedules' => 0, 'assignments' => 0, 'total' => 0];
          $hasDependencies = (int) ($dependency['total'] ?? 0) > 0;
        ?>
        <tr>
          <td><?= $tchIdx + 1 ?></td>
          <td><?= esc($teacherName !== '' ? $teacherName : 'N/A') ?></td>
          <td><?= esc((string) ($teacher['email'] ?? $teacher['username'] ?? 'N/A')) ?></td>
          <td><?= esc((string) ($teacher['contact_number'] ?? 'N/A')) ?></td>
          <td><span class="badge <?= esc($badgeClass) ?> teacher-badge"><?= esc($status) ?></span></td>
          <td>
            <?php if ($hasDependencies): ?>
              <span class="badge bg-warning text-dark">Schedules: <?= esc((string) ($dependency['schedules'] ?? 0)) ?> | Assignments: <?= esc((string) ($dependency['assignments'] ?? 0)) ?></span>
            <?php else: ?>
              <span class="badge bg-success">No dependencies</span>
            <?php endif; ?>
          </td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#teacherEditModal<?= $teacherId ?>">Edit</button>
            <form action="<?= base_url('admin/teacher-management/delete/' . $teacherId) ?>" method="post" class="d-inline">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-sm btn-outline-secondary" onclick="return confirm('Deactivate this teacher?')">Deactivate</button>
            </form>
            <form action="<?= base_url('admin/teacher-management/destroy/' . $teacherId) ?>" method="post" class="d-inline">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-sm btn-outline-danger" <?= $hasDependencies ? 'disabled title="Cannot hard delete while schedules/assignments exist"' : '' ?> onclick="return confirm('Permanently delete this teacher and linked user account? This cannot be undone.')">Hard Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($teachers)): ?>
        <tr>
          <td colspan="7" class="text-center text-muted py-4">No teachers found.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php foreach ($teachers as $teacher): ?>
  <?php
    $teacherId = (int) ($teacher['teacher_id'] ?? 0);
    $userId = (int) ($teacher['user_id'] ?? 0);
    $dependency = $teacherDependencyCounts[$teacherId] ?? ['schedules' => 0, 'assignments' => 0, 'total' => 0];
    $hasDependencies = (int) ($dependency['total'] ?? 0) > 0;
  ?>
  <div class="modal fade" id="teacherEditModal<?= $teacherId ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Teacher</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="<?= base_url('admin/teacher-management/update/' . $teacherId) ?>" method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="user_id" value="<?= esc((string) $userId) ?>">
          <div class="modal-body row g-3">
            <div class="col-md-4">
              <label class="form-label">First Name</label>
              <input type="text" name="first_name" class="form-control" value="<?= esc((string) ($teacher['first_name'] ?? '')) ?>" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Last Name</label>
              <input type="text" name="last_name" class="form-control" value="<?= esc((string) ($teacher['last_name'] ?? '')) ?>" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Contact Number</label>
              <input type="text" name="contact_number" class="form-control" value="<?= esc((string) ($teacher['contact_number'] ?? '')) ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="<?= esc((string) ($teacher['email'] ?? '')) ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control" value="<?= esc((string) ($teacher['username'] ?? $teacher['email'] ?? '')) ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">New Password (optional)</label>
              <input type="text" name="password" class="form-control" placeholder="Leave blank to keep existing">
            </div>
            <div class="col-md-6">
              <label class="form-label">Status</label>
              <select name="status" class="form-select" required>
                <option value="Active" <?= (string) ($teacher['status'] ?? '') === 'Active' ? 'selected' : '' ?>>Active</option>
                <option value="Inactive" <?= (string) ($teacher['status'] ?? '') === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <?php if ($hasDependencies): ?>
              <div class="me-auto text-warning small">
                Cannot hard delete: schedules <?= esc((string) ($dependency['schedules'] ?? 0)) ?>, assignments <?= esc((string) ($dependency['assignments'] ?? 0)) ?>.
              </div>
            <?php endif; ?>
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
            <form action="<?= base_url('admin/teacher-management/destroy/' . $teacherId) ?>" method="post" class="d-inline">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-outline-danger" <?= $hasDependencies ? 'disabled' : '' ?> onclick="return confirm('Permanently delete this teacher and linked user account? This cannot be undone.')">Hard Delete</button>
            </form>
            <button type="submit" class="btn btn-primary">Update Teacher</button>
          </div>
        </form>
      </div>
    </div>
  </div>
<?php endforeach; ?>
