<?php
$teachers = $teachers ?? [];
$teacherDependencyCounts = $teacherDependencyCounts ?? [];
?>

<style>
  .tm-avatar {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    background: #fff7ed;
    color: #b45309;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.85rem;
    flex-shrink: 0;
  }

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

  .tm-chip-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    display: inline-block;
  }

  .tm-chip-active { background: #dcfce7; color: #15803d; }
  .tm-chip-active .tm-chip-dot { background: #15803d; }

  .tm-chip-inactive { background: #f5f5f4; color: #57534e; }
  .tm-chip-inactive .tm-chip-dot { background: #a8a29e; }

  .tm-chip-clear { background: #dcfce7; color: #15803d; }
  .tm-chip-linked { background: #fef3c7; color: #92400e; }

  .tm-row-name { font-weight: 600; color: #1c1917; }
  .tm-row-sub { font-size: 0.78rem; color: #78716c; }

  .tm-actions .btn { border-radius: 8px; }

  #teacherSearchEmpty { display: none; }
</style>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <h5 class="mb-0">Teacher Directory</h5>
  <div class="position-relative" style="max-width: 280px; width: 100%;">
    <i class="fas fa-search position-absolute" style="left: 12px; top: 50%; transform: translateY(-50%); color: #a8a29e; font-size: 0.85rem;"></i>
    <input type="text" id="teacherSearchInput" class="form-control ps-4" placeholder="Search name or email&hellip;">
  </div>
</div>

<div class="table-responsive">
  <table class="table table-hover align-middle mb-0" id="teacherDirectoryTable">
    <thead>
      <tr>
        <th style="width:40px">#</th>
        <th>Teacher</th>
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
          $firstName = trim((string) ($teacher['first_name'] ?? ''));
          $lastName = trim((string) ($teacher['last_name'] ?? ''));
          $teacherName = trim($firstName . ' ' . $lastName);
          $initials = strtoupper(mb_substr($firstName, 0, 1) . mb_substr($lastName, 0, 1));
          $email = (string) ($teacher['email'] ?? $teacher['username'] ?? 'None');
          $status = (string) ($teacher['status'] ?? 'Inactive');
          $isActive = strtolower($status) === 'active';
          $dependency = $teacherDependencyCounts[$teacherId] ?? ['schedules' => 0, 'assignments' => 0, 'total' => 0];
          $hasDependencies = (int) ($dependency['total'] ?? 0) > 0;
          $searchKey = strtolower($teacherName . ' ' . $email);
        ?>
        <tr data-search="<?= esc($searchKey, 'attr') ?>">
          <td><?= $tchIdx + 1 ?></td>
          <td>
            <div class="d-flex align-items-center gap-2">
              <div class="tm-avatar"><?= esc($initials !== '' ? $initials : '?') ?></div>
              <div>
                <div class="tm-row-name"><?= esc($teacherName !== '' ? $teacherName : 'None') ?></div>
                <div class="tm-row-sub"><?= esc($email) ?></div>
              </div>
            </div>
          </td>
          <td><?= esc((string) ($teacher['contact_number'] ?: 'None')) ?></td>
          <td>
            <span class="tm-chip <?= $isActive ? 'tm-chip-active' : 'tm-chip-inactive' ?>">
              <span class="tm-chip-dot"></span><?= esc($status) ?>
            </span>
          </td>
          <td>
            <?php if ($hasDependencies): ?>
              <span class="tm-chip tm-chip-linked" title="Schedules and academic assignments linked to this teacher">
                <i class="fas fa-link"></i> <?= esc((string) ($dependency['schedules'] ?? 0)) ?> sched &middot; <?= esc((string) ($dependency['assignments'] ?? 0)) ?> assign
              </span>
            <?php else: ?>
              <span class="tm-chip tm-chip-clear"><i class="fas fa-check"></i> Clear</span>
            <?php endif; ?>
          </td>
          <td class="text-end tm-actions">
            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#teacherEditModal<?= $teacherId ?>" title="Edit teacher">
              <i class="fas fa-pen"></i>
            </button>
            <form action="<?= base_url('admin/teacher-management/delete/' . $teacherId) ?>" method="post" class="d-inline">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-sm btn-outline-secondary" title="Deactivate" onclick="return confirm('Deactivate this teacher?')">
                <i class="fas fa-user-slash"></i>
              </button>
            </form>
            <form action="<?= base_url('admin/teacher-management/destroy/' . $teacherId) ?>" method="post" class="d-inline">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-sm btn-outline-danger" title="<?= $hasDependencies ? 'Cannot hard delete while schedules/assignments exist' : 'Permanently delete' ?>" <?= $hasDependencies ? 'disabled' : '' ?> onclick="return confirm('Permanently delete this teacher and linked user account? This cannot be undone.')">
                <i class="fas fa-trash"></i>
              </button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($teachers)): ?>
        <tr>
          <td colspan="6" class="text-center text-muted py-4">No teachers found.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
  <div id="teacherSearchEmpty" class="text-center text-muted py-4">No teachers match your search.</div>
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
        <form id="teacherUpdateForm<?= $teacherId ?>" action="<?= base_url('admin/teacher-management/update/' . $teacherId) ?>" method="post">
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
              <input type="password" name="password" class="form-control" placeholder="Leave blank to keep existing" autocomplete="new-password">
            </div>
            <div class="col-md-6">
              <label class="form-label">Status</label>
              <select name="status" class="form-select" required>
                <option value="Active" <?= (string) ($teacher['status'] ?? '') === 'Active' ? 'selected' : '' ?>>Active</option>
                <option value="Inactive" <?= (string) ($teacher['status'] ?? '') === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
              </select>
            </div>
          </div>
        </form>
        <div class="modal-footer">
          <?php if ($hasDependencies): ?>
            <div class="me-auto text-warning small">
              Cannot hard delete: <?= esc((string) ($dependency['schedules'] ?? 0)) ?> schedules, <?= esc((string) ($dependency['assignments'] ?? 0)) ?> assignments.
            </div>
          <?php endif; ?>
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <form action="<?= base_url('admin/teacher-management/destroy/' . $teacherId) ?>" method="post" class="d-inline">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-outline-danger" <?= $hasDependencies ? 'disabled' : '' ?> onclick="return confirm('Permanently delete this teacher and linked user account? This cannot be undone.')">Hard Delete</button>
          </form>
          <button type="submit" form="teacherUpdateForm<?= $teacherId ?>" class="btn btn-primary">Update Teacher</button>
        </div>
      </div>
    </div>
  </div>
<?php endforeach; ?>

<script>
  (function () {
    const input = document.getElementById('teacherSearchInput');
    const rows = document.querySelectorAll('#teacherDirectoryTable tbody tr[data-search]');
    const emptyState = document.getElementById('teacherSearchEmpty');

    if (!input || !rows.length) {
      return;
    }

    input.addEventListener('input', function () {
      const term = this.value.trim().toLowerCase();
      let visibleCount = 0;

      rows.forEach((row) => {
        const matches = row.dataset.search.includes(term);
        row.style.display = matches ? '' : 'none';
        if (matches) {
          visibleCount++;
        }
      });

      emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
    });
  })();
</script>
