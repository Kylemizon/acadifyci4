<?php
$activeTab = $activeTab ?? 'accounts';

if ($activeTab === 'logs') {
  $activeTab = 'logs';
}

$title = 'System Management';
$subtitle = 'Manage user accounts and review activity in one place.';

$summary = $summary ?? [
  'total_users' => 0,
  'active_users' => 0,
  'roles_configured' => 0,
  'new_users_30_days' => 0,
];
$accounts = $accounts ?? [];
$logs = $logs ?? [];
$createUserErrors = session()->getFlashdata('createUserErrors') ?? [];
$successMessage = session()->getFlashdata('success');
$errorMessage = session()->getFlashdata('error');

$fieldError = static function (string $field) use ($createUserErrors): ?string {
  return $createUserErrors[$field] ?? null;
};

$formatDateTime = static function (?string $value): string {
  if (empty($value)) {
    return 'None';
  }

  $timestamp = strtotime($value);

  if ($timestamp === false) {
    return $value;
  }

  return date('M d, Y h:i A', $timestamp);
};
?>

<style>
  .system-mgmt-hero {
    background: linear-gradient(135deg, #0f172a 0%, #334155 55%, #0891b2 100%);
    color: #fff;
    border-radius: 24px;
    padding: 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    box-shadow: 0 20px 48px rgba(15, 23, 42, 0.22);
  }

  .system-mgmt-hero-chip {
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: 999px;
    padding: 0.8rem 1rem;
    font-weight: 600;
    white-space: nowrap;
  }

  .system-kpi-card {
    border: 0;
    border-radius: 18px;
  }

  .system-kpi-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }

  .system-kpi-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(0, 0, 0, 0.06);
  }

  #systemUsersTable_wrapper .dt-paging .dt-paging-button {
    border-radius: 8px;
  }
</style>

<div class="container">
  <div class="page-inner">
    <div class="system-mgmt-hero mb-4">
      <div>
        <div class="text-uppercase fw-semibold small text-white-50 mb-2">Admin System Console</div>
        <h3 class="fw-bold mb-2 text-white"><?= esc($title) ?></h3>
        <p class="mb-0 text-white-75"><?= esc($subtitle) ?></p>
      </div>
      <div class="system-mgmt-hero-chip">
        <i class="fas fa-shield-alt me-2"></i> Admin has full system access
      </div>
    </div>

    <?php if ($successMessage): ?>
      <div class="alert alert-success"><?= esc($successMessage) ?></div>
    <?php endif; ?>

    <?php if ($errorMessage): ?>
      <div class="alert alert-danger"><?= esc($errorMessage) ?></div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
      <div class="col-sm-6 col-lg-3">
        <div class="card card-round card-body system-kpi-card kpi-users">
          <div class="system-kpi-head mb-2">
            <p class="mb-0">Total Users</p>
            <span class="system-kpi-icon"><i class="fas fa-users"></i></span>
          </div>
          <h4 class="fw-bold system-kpi-value mb-2"><?= esc((string) $summary['total_users']) ?></h4>
          <small class="system-kpi-note">All accounts in users table</small>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3">
        <div class="card card-round card-body system-kpi-card kpi-active">
          <div class="system-kpi-head mb-2">
            <p class="mb-0">Active Users</p>
            <span class="system-kpi-icon"><i class="fas fa-user-check"></i></span>
          </div>
          <h4 class="fw-bold system-kpi-value mb-2"><?= esc((string) $summary['active_users']) ?></h4>
          <small class="system-kpi-note">Users with Active status</small>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3">
        <div class="card card-round card-body system-kpi-card kpi-roles">
          <div class="system-kpi-head mb-2">
            <p class="mb-0">Roles Configured</p>
            <span class="system-kpi-icon"><i class="fas fa-user-shield"></i></span>
          </div>
          <h4 class="fw-bold system-kpi-value mb-2"><?= esc((string) $summary['roles_configured']) ?></h4>
          <small class="system-kpi-note">Distinct roles from user accounts</small>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3">
        <div class="card card-round card-body system-kpi-card kpi-new">
          <div class="system-kpi-head mb-2">
            <p class="mb-0">New Users (30 Days)</p>
            <span class="system-kpi-icon"><i class="fas fa-user-plus"></i></span>
          </div>
          <h4 class="fw-bold system-kpi-value mb-2"><?= esc((string) $summary['new_users_30_days']) ?></h4>
          <small class="system-kpi-note">Recently created accounts</small>
        </div>
      </div>
    </div>

    <div class="card card-round mb-3">
      <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-start mb-3">
          <div>
            <h5 class="mb-1">Accounts & Activity</h5>
            <p class="text-muted mb-0">Manage account access and review the latest system activity.</p>
          </div>
          <button type="button" class="btn btn-primary btn-oval" data-bs-toggle="modal" data-bs-target="#createUserModal">
            Create Account
          </button>
        </div>

        <form method="get" action="<?= base_url('admin/system-management') ?>" class="d-flex flex-wrap gap-2 mb-3">
          <input type="hidden" name="tab" value="<?= esc($activeTab) ?>">
          <a class="btn <?= $activeTab === 'accounts' ? 'btn-primary' : 'btn-light' ?>" href="<?= base_url('admin/system-management?tab=accounts') ?>">Accounts</a>
          <a class="btn <?= $activeTab === 'logs' ? 'btn-primary' : 'btn-light' ?>" href="<?= base_url('admin/system-management?tab=logs') ?>">Logs</a>
        </form>

        <?php if ($activeTab === 'accounts'): ?>
          <div class="table-responsive">
            <table id="systemUsersTable" class="table table-hover align-middle">
              <thead>
                <tr>
                  <th style="width:40px">#</th>
                  <th>ID</th>
                  <th>Username</th>
                  <th>Role</th>
                  <th>Status</th>
                  <th>Created At</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($accounts)): ?>
                  <tr>
                    <td colspan="6" class="text-center text-muted py-4">No user accounts found.</td>
                  </tr>
                <?php endif; ?>
                <?php foreach ($accounts as $accIdx => $account): ?>
                  <tr>
                    <td><?= $accIdx + 1 ?></td>
                    <td><?= esc((string) ($account['user_id'] ?? '')) ?></td>
                    <td><?= esc((string) ($account['username'] ?? '')) ?></td>
                    <td><?= esc((string) ($account['role'] ?? '')) ?></td>
                    <td>
                      <span class="badge <?= (($account['status'] ?? '') === 'Active') ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' ?>">
                        <?= esc((string) ($account['status'] ?? '')) ?>
                      </span>
                    </td>
                    <td><?= esc($formatDateTime($account['created_at'] ?? null)) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead>
                <tr>
                  <th style="width:40px">#</th>
                  <th>Time</th>
                  <th>Actor</th>
                  <th>Type</th>
                  <th>Description</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($logs)): ?>
                  <tr>
                    <td colspan="5" class="text-center text-muted py-4">No recent activity found.</td>
                  </tr>
                <?php endif; ?>
                <?php foreach ($logs as $logIdx => $log): ?>
                  <tr>
                    <td><?= $logIdx + 1 ?></td>
                    <td><?= esc($formatDateTime($log['event_time'] ?? null)) ?></td>
                    <td><?= esc((string) ($log['actor'] ?? 'System')) ?></td>
                    <td><?= esc((string) ($log['type'] ?? '')) ?></td>
                    <td><?= esc((string) ($log['description'] ?? '')) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="post" action="<?= base_url('admin/system-management/store-user') ?>">
        <?= csrf_field() ?>
        <div class="modal-header">
          <h5 class="modal-title" id="createUserModalLabel">Create User Account</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="newUsername" class="form-label">Username</label>
            <input type="text" class="form-control <?= $fieldError('username') ? 'is-invalid' : '' ?>" id="newUsername" name="username" value="<?= esc(old('username') ?? '') ?>" required>
            <?php if ($fieldError('username')): ?>
              <div class="invalid-feedback d-block"><?= esc($fieldError('username')) ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <label for="newPassword" class="form-label">Password</label>
            <input type="password" class="form-control <?= $fieldError('password') ? 'is-invalid' : '' ?>" id="newPassword" name="password" required>
            <?php if ($fieldError('password')): ?>
              <div class="invalid-feedback d-block"><?= esc($fieldError('password')) ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <label for="newPasswordConfirm" class="form-label">Confirm Password</label>
            <input type="password" class="form-control <?= $fieldError('password_confirm') ? 'is-invalid' : '' ?>" id="newPasswordConfirm" name="password_confirm" required>
            <?php if ($fieldError('password_confirm')): ?>
              <div class="invalid-feedback d-block"><?= esc($fieldError('password_confirm')) ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <label class="form-label">Role</label>
            <input type="text" class="form-control" value="Administrator" readonly>
            <input type="hidden" name="role" value="Administrator">
            <div class="form-text">New accounts created here are always Administrator users.</div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary btn-oval" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary btn-oval">Create Account</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const hasCreateUserErrors = <?= ! empty($createUserErrors) ? 'true' : 'false' ?>;

    function clearModalLockState() {
      document.querySelectorAll('.modal-backdrop').forEach((backdrop) => backdrop.remove());
      document.querySelectorAll('.modal.show').forEach((modal) => {
        modal.classList.remove('show');
        modal.style.display = 'none';
        modal.setAttribute('aria-hidden', 'true');
      });
      document.body.classList.remove('modal-open');
      document.body.style.removeProperty('padding-right');
      document.body.style.removeProperty('overflow');
    }

    clearModalLockState();

    const table = document.getElementById('systemUsersTable');
    const createUserModal = document.getElementById('createUserModal');

    if (createUserModal) {
      createUserModal.addEventListener('shown.bs.modal', function () {
        const backdrops = Array.from(document.querySelectorAll('.modal-backdrop'));
        if (backdrops.length > 1) {
          backdrops.slice(0, -1).forEach((backdrop) => backdrop.remove());
        }
      });
      createUserModal.addEventListener('hidden.bs.modal', clearModalLockState);

      if (hasCreateUserErrors && typeof bootstrap !== 'undefined') {
        const modal = bootstrap.Modal.getOrCreateInstance(createUserModal);
        modal.show();
      }
    }

    window.addEventListener('pageshow', clearModalLockState);

    if (table && typeof DataTable !== 'undefined') {
      const userTable = new DataTable('#systemUsersTable', {
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        order: [[4, 'desc']],
        language: {
          search: 'Search:',
          searchPlaceholder: 'Filter user accounts...',
          lengthMenu: 'Show _MENU_ entries',
        },
      });

      void userTable;
    }

    if (typeof bootstrap !== 'undefined') {
      document.querySelectorAll('.toast').forEach((toastElement) => {
        const toast = bootstrap.Toast.getOrCreateInstance(toastElement);
        toast.show();
      });
    }
  });
</script>
