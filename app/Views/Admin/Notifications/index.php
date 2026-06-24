<?php
$notifications = $notifications ?? [];
$activeAudience = (string) ($activeAudience ?? 'Administrators');
$notificationCount = (int) ($notificationCount ?? count($notifications));
$audienceOptions = $audienceOptions ?? ['Administrators', 'All', 'Teachers', 'Parents', 'Students'];
$supportsAnnouncementFields = $supportsAnnouncementFields ?? false;

$audienceLabels = [
  'Administrators' => 'Admin Audience',
  'All' => 'All Audiences',
  'Teachers' => 'Teachers',
  'Parents' => 'Parents',
  'Students' => 'Students',
];
?>

<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <h3 class="fw-bold mb-1">Notifications</h3>
        <p class="mb-0 text-muted">View published announcements filtered by audience for the admin panel.</p>
      </div>
      <div class="d-flex gap-2">
        <span class="badge bg-dark-subtle text-dark px-3 py-2">Audience: <?= esc($activeAudience) ?></span>
        <span class="badge bg-primary px-3 py-2"><?= esc((string) $notificationCount) ?> records</span>
      </div>
    </div>

    <div class="card card-round mb-4">
      <div class="card-body">
        <form method="get" action="<?= base_url('admin/notifications') ?>" class="row g-3 align-items-end">
          <div class="col-12 col-md-4">
            <label class="form-label fw-semibold">Audience</label>
            <select name="audience" class="form-select form-select-lg" onchange="this.form.submit()">
              <?php foreach ($audienceOptions as $audience): ?>
                <option value="<?= esc($audience, 'attr') ?>"<?= $audience === $activeAudience ? ' selected' : '' ?>><?= esc($audienceLabels[$audience] ?? $audience) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12 col-md-8">
            <div class="alert alert-info mb-0">
              Showing announcements where the audience is <strong><?= esc($activeAudience) ?></strong> or <strong>All</strong>.
            </div>
          </div>
        </form>
      </div>
    </div>

    <div class="row g-4 mb-4">
      <div class="col-12 col-md-4">
        <div class="card card-round h-100">
          <div class="card-body">
            <div class="text-muted small mb-1">Visible Records</div>
            <div class="h1 mb-0 fw-bold"><?= esc((string) $notificationCount) ?></div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card card-round h-100">
          <div class="card-body">
            <div class="text-muted small mb-1">Target Audience</div>
            <div class="h4 mb-0 fw-semibold"><?= esc($activeAudience) ?></div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card card-round h-100">
          <div class="card-body">
            <div class="text-muted small mb-1">Source</div>
            <div class="h4 mb-0 fw-semibold">announcement_tbl</div>
          </div>
        </div>
      </div>
    </div>

    <div class="card card-round">
      <div class="card-header border-bottom-0 pb-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
          <h4 class="mb-1">Announcement Feed</h4>
          <p class="mb-0 text-muted">Records shown here are filtered for the selected audience.</p>
        </div>
        <?php if ($supportsAnnouncementFields): ?>
          <span class="badge bg-success-subtle text-success">Audience-aware data enabled</span>
        <?php endif; ?>
      </div>
      <div class="card-body">
        <?php if (empty($notifications)): ?>
          <div class="text-center py-5 text-muted">
            <div class="mb-2"><i class="fas fa-bell fa-2x"></i></div>
            <div>No announcements found for this audience.</div>
          </div>
        <?php else: ?>
          <div class="row g-3">
            <?php foreach ($notifications as $row): ?>
              <?php
                $title = (string) ($row['title'] ?? 'Untitled');
                $message = (string) ($row['message'] ?? '');
                $audience = (string) ($row['audience'] ?? 'All');
                $status = (string) ($row['status'] ?? 'Published');
                $postedDate = (string) ($row['posted_date'] ?? 'N/A');
                $postedBy = (string) ($row['posted_by_username'] ?? 'System');
                $attachmentName = trim((string) ($row['attachment_name'] ?? ''));
                $attachmentPath = trim((string) ($row['attachment_path'] ?? ''));
              ?>
              <div class="col-12 col-lg-6">
                <div class="card border h-100 shadow-sm">
                  <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                      <div>
                        <h5 class="fw-bold mb-1"><?= esc($title) ?></h5>
                        <div class="text-muted small">Posted by <?= esc($postedBy) ?> on <?= esc($postedDate) ?></div>
                      </div>
                      <div class="text-end">
                        <span class="badge bg-info text-dark mb-1 d-block"><?= esc($audience) ?></span>
                        <span class="badge <?= $status === 'Draft' ? 'bg-secondary' : 'bg-success' ?>"><?= esc($status) ?></span>
                      </div>
                    </div>

                    <p class="mb-3 text-body-secondary"><?= esc($message) ?></p>

                    <?php if ($attachmentName !== '' && $attachmentPath !== ''): ?>
                      <div class="alert alert-light border mb-0">
                        <div class="fw-semibold">Attachment</div>
                        <div class="small text-muted"><?= esc($attachmentName) ?></div>
                        <div class="small text-muted">Stored at <?= esc($attachmentPath) ?></div>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>