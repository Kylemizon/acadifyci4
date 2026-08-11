<?php
$profile = $profile ?? [];
$username = (string) ($profile['username'] ?? 'Administrator');
$role = (string) ($profile['role'] ?? 'Administrator');
$status = (string) ($profile['status'] ?? 'Active');
$createdAt = trim((string) ($profile['created_at'] ?? ''));
$createdLabel = $createdAt !== '' ? date('F j, Y', strtotime($createdAt)) : 'None';
$statusBadgeClass = $status === 'Active' ? 'bg-success' : 'bg-secondary';
$photoFile = basename(trim((string) ($profile['photo'] ?? '')));
$photoUrl = $photoFile !== '' ? base_url('admin/account/photo/' . rawurlencode($photoFile)) : '';
?>
<style>
  .acct-page { padding-bottom: 2rem; }

  .acct-hero {
    border-radius: 24px;
    padding: 1.75rem;
    color: #fff;
    background: linear-gradient(135deg, #0f172a 0%, #334155 55%, #0891b2 100%);
    box-shadow: 0 24px 50px rgba(15, 23, 42, 0.22);
  }

  .acct-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.4rem 0.8rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.16);
    font-size: 0.76rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
  }

  .acct-card { border: 0; border-radius: 20px; box-shadow: 0 16px 32px rgba(15, 23, 42, 0.08); }

  .acct-avatar {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.14);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    font-weight: 700;
    color: #fff;
    flex-shrink: 0;
    overflow: hidden;
  }

  .acct-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .acct-photo-lg {
    width: 96px;
    height: 96px;
    border-radius: 50%;
    background: #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: 700;
    color: #64748b;
    flex-shrink: 0;
    overflow: hidden;
  }

  .acct-photo-lg img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .acct-label {
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #94a3b8;
    display: block;
    margin-bottom: 0.15rem;
  }

  .acct-value { font-weight: 600; color: #0f172a; }
</style>

<div class="container acct-page">
  <div class="page-inner">
    <div class="acct-hero mb-4 d-flex align-items-center gap-3">
      <div class="acct-avatar">
        <?php if ($photoUrl !== ''): ?>
          <img src="<?= esc($photoUrl) ?>" alt="">
        <?php else: ?>
          <?= esc(strtoupper(substr($username, 0, 1))) ?>
        <?php endif; ?>
      </div>
      <div>
        <div class="acct-eyebrow"><i class="fas fa-user-circle"></i> Account</div>
        <h3 class="fw-bold mt-2 mb-1 text-white"><?= esc($username) ?></h3>
        <div class="text-white-50"><?= esc($role) ?></div>
      </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="row g-3">
      <div class="col-lg-5">
        <div class="card acct-card mb-3">
          <div class="card-body">
            <h6 class="fw-bold mb-3">Profile Photo</h6>
            <div class="d-flex align-items-center gap-3">
              <div class="acct-photo-lg">
                <?php if ($photoUrl !== ''): ?>
                  <img src="<?= esc($photoUrl) ?>" alt="">
                <?php else: ?>
                  <i class="fas fa-user"></i>
                <?php endif; ?>
              </div>
              <form method="post" action="<?= base_url('admin/account/upload-photo') ?>" enctype="multipart/form-data" class="flex-grow-1">
                <?= csrf_field() ?>
                <input type="file" name="profile_photo" class="form-control form-control-sm mb-2" accept=".jpg,.jpeg,.png,.webp,image/*" required>
                <button type="submit" class="btn btn-sm btn-primary">Upload Photo</button>
              </form>
            </div>
          </div>
        </div>

        <div class="card acct-card">
          <div class="card-body">
            <h6 class="fw-bold mb-3">Profile Information</h6>
            <div class="mb-3">
              <span class="acct-label">Username</span>
              <div class="acct-value"><?= esc($username) ?></div>
            </div>
            <div class="mb-3">
              <span class="acct-label">Role</span>
              <div class="acct-value"><?= esc($role) ?></div>
            </div>
            <div class="mb-3">
              <span class="acct-label">Account Status</span>
              <div><span class="badge <?= esc($statusBadgeClass) ?>"><?= esc($status) ?></span></div>
            </div>
            <div>
              <span class="acct-label">Account Created</span>
              <div class="acct-value"><?= esc($createdLabel) ?></div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="card acct-card">
          <div class="card-body">
            <h6 class="fw-bold mb-3">Change Password</h6>
            <form method="post" action="<?= base_url('admin/account/update-password') ?>">
              <?= csrf_field() ?>
              <div class="mb-3">
                <label class="form-label">Current Password</label>
                <input type="password" name="current_password" class="form-control" autocomplete="current-password" required>
              </div>
              <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="new_password" class="form-control" minlength="8" autocomplete="new-password" required>
                <div class="form-text">At least 8 characters.</div>
              </div>
              <div class="mb-3">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="confirm_password" class="form-control" minlength="8" autocomplete="new-password" required>
              </div>
              <button type="submit" class="btn btn-primary">Update Password</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
