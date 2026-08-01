<?php
$moduleLabel = (string) ($moduleLabel ?? 'This module');
$isAdmin = (bool) ($isAdmin ?? false);
$title = (string) ($title ?? 'No Active School Year');
$reason = $reason ?? null;
?>
<style>
  .noyear-page { padding-bottom: 2rem; }

  .noyear-wrap {
    max-width: 640px;
    margin: 4rem auto;
    text-align: center;
  }

  .noyear-icon {
    width: 84px;
    height: 84px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0f172a 0%, #334155 55%, #0891b2 100%);
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 2.1rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 20px 48px rgba(15, 23, 42, 0.22);
  }

  .noyear-title {
    font-weight: 800;
    font-size: 1.6rem;
    color: #0f172a;
    margin-bottom: 0.75rem;
  }

  .noyear-message {
    color: #64748b;
    font-size: 1rem;
    line-height: 1.6;
    margin-bottom: 1.75rem;
  }
</style>

<div class="container noyear-page">
  <div class="page-inner">
    <div class="noyear-wrap">
      <div class="noyear-icon"><i class="fas fa-lock"></i></div>
      <div class="noyear-title"><?= esc($title) ?></div>
      <div class="noyear-message">
        <?php if ($reason !== null): ?>
          <?= esc((string) $reason) ?>
          <?php if (! $isAdmin): ?> Please contact the administrator.<?php endif; ?>
        <?php elseif ($isAdmin): ?>
          <?= esc($moduleLabel) ?> requires an active school year before any records can be created. Activate a school year in the Academic Calendar to unlock this module.
        <?php else: ?>
          The administrator has not yet activated a school year. <?= esc($moduleLabel) ?> is unavailable until then — please contact the administrator.
        <?php endif; ?>
      </div>

      <?php if ($isAdmin): ?>
        <a href="<?= base_url('admin/academic-calendar') ?>" class="btn btn-primary btn-round">
          <i class="fas fa-calendar-alt me-1"></i>Go to Academic Calendar
        </a>
      <?php endif; ?>
    </div>
  </div>
</div>
