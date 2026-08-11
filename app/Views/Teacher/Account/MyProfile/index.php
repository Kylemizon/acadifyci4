<?php
$teacher = $teacher ?? [];
$fullName = trim((string) (($teacher['first_name'] ?? '') . ' ' . ($teacher['last_name'] ?? '')));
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

  .acct-card { border: 0; border-radius: 20px; box-shadow: 0 16px 32px rgba(15, 23, 42, 0.08); }

  .acct-field { padding: 0.85rem 0; border-bottom: 1px solid #e2e8f0; }
  .acct-field:last-child { border-bottom: 0; padding-bottom: 0; }
  .acct-field-label { font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; }
  .acct-field-value { font-size: 1.05rem; font-weight: 600; color: #0f172a; }
</style>

<div class="container acct-page">
  <div class="page-inner">
    <div class="acct-hero mb-4">
      <div class="acct-eyebrow"><i class="fas fa-user"></i> Account</div>
      <h3 class="fw-bold mt-2 mb-1 text-white"><?= esc($fullName !== '' ? $fullName : 'My Profile') ?></h3>
      <div class="text-white-50">View your teacher account details.</div>
      <div class="acct-subnav">
        <a class="active" href="<?= base_url('teacher/account/profile') ?>">My Profile</a>
        <a href="<?= base_url('teacher/account/change-password') ?>">Change Password</a>
        <a href="<?= base_url('teacher/account/activity-logs') ?>">Activity Logs</a>
      </div>
    </div>

    <div class="card acct-card">
      <div class="card-body">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="acct-field">
              <div class="acct-field-label">First Name</div>
              <div class="acct-field-value"><?= esc((string) ($teacher['first_name'] ?? 'None')) ?></div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="acct-field">
              <div class="acct-field-label">Last Name</div>
              <div class="acct-field-value"><?= esc((string) ($teacher['last_name'] ?? 'None')) ?></div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="acct-field">
              <div class="acct-field-label">Email</div>
              <div class="acct-field-value"><?= esc((string) ($teacher['email'] ?? 'None')) ?></div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="acct-field">
              <div class="acct-field-label">Contact Number</div>
              <div class="acct-field-value"><?= esc((string) ($teacher['contact_number'] ?? 'None') ?: 'None') ?></div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="acct-field">
              <div class="acct-field-label">Status</div>
              <div class="acct-field-value"><?= esc((string) ($teacher['status'] ?? 'None')) ?></div>
            </div>
          </div>
        </div>
        <div class="text-muted small mt-3">To update your profile details, please contact the school administrator.</div>
      </div>
    </div>
  </div>
</div>
