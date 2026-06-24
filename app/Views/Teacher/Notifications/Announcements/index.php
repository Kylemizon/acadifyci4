<?php
$announcements = $announcements ?? [];

$teacherAudienceCount = 0;
$allAudienceCount = 0;
foreach ($announcements as $row) {
  $audience = (string) ($row['audience'] ?? 'All');
  if ($audience === 'Teachers') {
    $teacherAudienceCount++;
  } elseif ($audience === 'All') {
    $allAudienceCount++;
  }
}
?>

<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <h3 class="fw-bold mb-1">Announcements</h3>
        <p class="mb-0 text-muted">Announcements published for teachers and the whole school community.</p>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-outline-secondary" href="<?= base_url('teacher/notifications') ?>">All</a>
        <a class="btn btn-outline-secondary active" href="<?= base_url('teacher/notifications/announcements') ?>">Announcements</a>
        <a class="btn btn-outline-secondary" href="<?= base_url('teacher/notifications/alerts') ?>">Alerts</a>
      </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
      <div class="card-body">
        <div class="row g-3">
          <div class="col-12 col-md-4">
            <div class="p-3 rounded-4 bg-primary-subtle h-100">
              <div class="text-muted small">Total Announcements</div>
              <div class="h2 mb-0 fw-bold"><?= esc((string) count($announcements)) ?></div>
            </div>
          </div>
          <div class="col-12 col-md-8">
            <div class="p-3 rounded-4 bg-light h-100 d-flex align-items-center">
              <div>
                <div class="fw-semibold mb-1">Audience alignment</div>
                <div class="text-muted">This feed shows only published records intended for Teachers or for All audiences.</div>
                <div class="d-flex flex-wrap gap-2 mt-3">
                  <span class="badge bg-info text-dark">Teachers: <?= esc((string) $teacherAudienceCount) ?></span>
                  <span class="badge bg-success">All: <?= esc((string) $allAudienceCount) ?></span>
                  <span class="badge bg-secondary">Matched records: <?= esc((string) count($announcements)) ?></span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-3">
      <?php foreach ($announcements as $row): ?>
        <?php
          $title = (string) ($row['title'] ?? 'Untitled');
          $message = (string) ($row['message'] ?? '');
          $audience = (string) ($row['audience'] ?? 'All');
          $postedDate = (string) ($row['posted_date'] ?? 'N/A');
          $postedBy = (string) ($row['posted_by_username'] ?? 'System');
          $isTeacherAudience = $audience === 'Teachers';
          $badgeClass = $isTeacherAudience ? 'bg-info text-dark' : 'bg-success';
          $audienceLabel = $isTeacherAudience ? 'Aligned to Teachers' : 'Visible to All';
        ?>
        <div class="col-12 col-lg-6">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
              <div class="d-flex justify-content-between gap-3 mb-3">
                <div>
                  <h5 class="fw-bold mb-1"><?= esc($title) ?></h5>
                  <div class="small text-muted">Posted by <?= esc($postedBy) ?> on <?= esc($postedDate) ?></div>
                </div>
                <div class="text-end">
                  <span class="badge <?= $badgeClass ?> align-self-start mb-1 d-block"><?= esc($audience) ?></span>
                  <span class="badge bg-light text-dark border"><?= esc($audienceLabel) ?></span>
                </div>
              </div>
              <div class="text-body-secondary mb-0">
                <?= esc(mb_strlen($message) > 220 ? mb_substr($message, 0, 220) . '...' : $message) ?>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>

      <?php if (empty($announcements)): ?>
        <div class="col-12">
          <div class="card border-0 shadow-sm">
            <div class="card-body text-center text-muted py-5">
              No announcements found for teachers.
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>