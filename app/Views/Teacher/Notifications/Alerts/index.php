<?php
$notifications = $notifications ?? [];
?>

<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <h3 class="fw-bold mb-1">Alerts</h3>
        <p class="mb-0 text-muted">Urgent teacher alerts and reminders.</p>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-outline-secondary" href="<?= base_url('teacher/notifications') ?>">All</a>
        <a class="btn btn-outline-secondary" href="<?= base_url('teacher/notifications/announcements') ?>">Announcements</a>
        <a class="btn btn-outline-secondary active" href="<?= base_url('teacher/notifications/alerts') ?>">Alerts</a>
      </div>
    </div>

    <div class="card shadow-sm border-0">
      <div class="card-body">
        <?php if (empty($notifications)): ?>
          <div class="text-center text-muted py-5">No alerts available.</div>
        <?php else: ?>
          <div class="list-group list-group-flush">
            <?php foreach ($notifications as $item): ?>
              <div class="list-group-item d-flex gap-3 px-0">
                <div class="rounded-circle bg-danger-subtle text-danger d-flex align-items-center justify-content-center" style="width:40px;height:40px;flex:0 0 40px;">
                  <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="flex-grow-1">
                  <div class="fw-semibold"><?= esc($item) ?></div>
                  <div class="small text-muted">Generated automatically from class status checks.</div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>