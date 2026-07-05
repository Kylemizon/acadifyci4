<?php $announcements = $datasets['announcements'] ?? []; ?>

<div class="card card-soft">
  <div class="card-body">
    <h5 class="mb-3">Announcements</h5>
    <?php if (! empty($announcements)): ?>
      <?php
        $studentCount = 0; $allCount = 0;
        foreach ($announcements as $item) {
          $aud = (string) ($item['audience'] ?? 'All');
          if ($aud === 'Students') $studentCount++;
          elseif ($aud === 'All') $allCount++;
        }
      ?>
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">Students: <?= esc((string) $studentCount) ?></span>
        <span class="badge bg-success">All: <?= esc((string) $allCount) ?></span>
        <span class="badge bg-secondary">Total: <?= esc((string) count($announcements)) ?></span>
      </div>
      <?php foreach ($announcements as $item): ?>
        <?php $audience = (string) ($item['audience'] ?? 'All'); $isStudent = $audience === 'Students'; ?>
        <div class="mb-3 pb-2 border-bottom">
          <div class="d-flex justify-content-between align-items-start gap-3 mb-1">
            <strong><?= esc((string) ($item['title'] ?? 'Untitled')) ?></strong>
            <div class="text-end">
              <span class="badge <?= $isStudent ? 'bg-info text-dark' : 'bg-success' ?> d-block mb-1"><?= esc($audience) ?></span>
              <span class="badge bg-light text-dark border"><?= esc($isStudent ? 'Aligned to Students' : 'Visible to All') ?></span>
            </div>
          </div>
          <div class="small text-muted"><?= esc((string) ($item['posted_date'] ?? '')) ?></div>
          <div><?= esc((string) ($item['message'] ?? '')) ?></div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="text-muted mb-0">No announcements at this time.</p>
    <?php endif; ?>
  </div>
</div>
