<?php
$teacher = $teacher ?? [];
?>
<style>
  .acct-page { padding-bottom: 2rem; }

  .acct-hero {
    border-radius: 24px;
    padding: 1.75rem;
    color: #fff;
    background: linear-gradient(135deg, #0f172a 0%, #12385a 46%, #0f766e 100%);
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

  .acct-subnav { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 1.25rem; }

  .acct-subnav a {
    padding: 0.5rem 1rem;
    border-radius: 999px;
    font-weight: 600;
    font-size: 0.85rem;
    background: rgba(255, 255, 255, 0.1);
    color: #fff;
    text-decoration: none;
    border: 1px solid rgba(255, 255, 255, 0.18);
  }

  .acct-subnav a.active { background: #fff; color: #0f172a; }

  .acct-card { border: 0; border-radius: 20px; box-shadow: 0 16px 32px rgba(15, 23, 42, 0.08); max-width: 520px; }
</style>

<div class="container acct-page">
  <div class="page-inner">
    <div class="acct-hero mb-4">
      <div class="acct-eyebrow"><i class="fas fa-lock"></i> Account</div>
      <h3 class="fw-bold mt-2 mb-1 text-white">Change Password</h3>
      <div class="text-white-50">Update the password used to sign in to your teacher account.</div>
      <div class="acct-subnav">
        <a href="<?= base_url('teacher/account/profile') ?>">My Profile</a>
        <a class="active" href="<?= base_url('teacher/account/change-password') ?>">Change Password</a>
        <a href="<?= base_url('teacher/account/activity-logs') ?>">Activity Logs</a>
      </div>
    </div>

    <div class="card acct-card">
      <div class="card-body">
        <form method="post" action="<?= base_url('teacher/account/change-password') ?>">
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
          <div class="d-grid">
            <button type="submit" class="btn btn-primary">Update Password</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
