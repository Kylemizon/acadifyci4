<?php $announcements = $datasets['announcements'] ?? []; ?>

<div class="card card-soft mb-4">
  <div class="card-body">
    <h5 class="mb-3">Announcements</h5>
    <?php if (! empty($announcements)): ?>
      <?php foreach ($announcements as $item): ?>
        <div class="mb-3 pb-2 border-bottom">
          <strong><?= esc((string) ($item['title'] ?? 'Untitled')) ?></strong>
          <div class="small text-muted"><?= esc((string) ($item['posted_date'] ?? '')) ?></div>
          <div><?= esc((string) ($item['message'] ?? '')) ?></div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="text-muted mb-0">No announcements at this time.</p>
    <?php endif; ?>
  </div>
</div>
