<?php
$notifications = $notifications ?? [];
$announcements = $announcements ?? [];
$notificationTab = (string) ($notificationTab ?? 'all');
?>

<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <h3 class="fw-bold mb-1">Notifications</h3>
        <p class="mb-0 text-muted">Track teacher alerts and school announcements from one workspace.</p>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-outline-secondary <?= $notificationTab === 'all' ? 'active' : '' ?>" href="<?= base_url('teacher/notifications') ?>">All</a>
        <a class="btn btn-outline-secondary <?= $notificationTab === 'announcements' ? 'active' : '' ?>" href="<?= base_url('teacher/notifications/announcements') ?>">Announcements</a>
        <a class="btn btn-outline-secondary <?= $notificationTab === 'alerts' ? 'active' : '' ?>" href="<?= base_url('teacher/notifications/alerts') ?>">Alerts</a>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-12 col-xl-5">
        <div class="card shadow-sm h-100 border-0">
          <div class="card-body">
            <h5 class="fw-semibold mb-3">Teacher Alerts</h5>
            <?php if (empty($notifications)): ?>
              <div class="text-muted">No alerts available.</div>
            <?php else: ?>
              <div class="list-group list-group-flush">
                <?php foreach ($notifications as $item): ?>
                  <div class="list-group-item px-0 d-flex gap-3">
                    <div class="rounded-circle bg-warning-subtle text-warning d-flex align-items-center justify-content-center" style="width:40px;height:40px;flex:0 0 40px;">
                      <i class="fas fa-bell"></i>
                    </div>
                    <div class="flex-grow-1">
                      <div class="fw-semibold"><?= esc($item) ?></div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="col-12 col-xl-7">
        <div class="card shadow-sm h-100 border-0">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
              <div>
                <h5 class="fw-semibold mb-1">Announcement UI</h5>
                <p class="text-muted mb-0">Published announcements intended for teachers or all users.</p>
              </div>
              <a class="btn btn-sm btn-outline-primary" href="<?= base_url('teacher/notifications/announcements') ?>">Open announcements</a>
            </div>

            <div class="row g-3">
              <?php foreach (array_slice($announcements, 0, 4) as $row): ?>
                <?php
                  $title = (string) ($row['title'] ?? 'Untitled');
                  $message = (string) ($row['message'] ?? '');
                  $audience = (string) ($row['audience'] ?? 'All');
                  $postedDate = (string) ($row['posted_date'] ?? 'N/A');
                ?>
                <div class="col-12">
                  <div class="border rounded-4 p-3 bg-light-subtle">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                      <div>
                        <div class="fw-bold"><?= esc($title) ?></div>
                        <div class="small text-muted"><?= esc($postedDate) ?></div>
                      </div>
                      <span class="badge bg-info text-dark"><?= esc($audience) ?></span>
                    </div>
                    <div class="text-muted"><?= esc(mb_strlen($message) > 150 ? mb_substr($message, 0, 150) . '...' : $message) ?></div>
                  </div>
                </div>
              <?php endforeach; ?>

              <?php if (empty($announcements)): ?>
                <div class="col-12">
                  <div class="text-center text-muted border rounded-4 py-5">
                    No announcements available for teachers right now.
                  </div>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>