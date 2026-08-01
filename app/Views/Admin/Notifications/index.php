<?php
$feed = is_array($feed ?? null) ? $feed : [];
$initialTab = (string) (service('request')->getGet('tab') ?? 'all');
if (! in_array($initialTab, ['all', 'announcements', 'alerts'], true)) {
    $initialTab = 'all';
}

$countAll = count($feed);
$countAnnouncements = count(array_filter($feed, static fn (array $i) => $i['category'] === 'announcement'));
$countAlerts = count(array_filter($feed, static fn (array $i) => $i['category'] === 'alert'));
?>
<style>
  .notif-page { padding-bottom: 2rem; }

  .notif-shell {
    position: relative;
    overflow: hidden;
    border-radius: 28px;
    padding: 1.5rem;
    color: #f8fafc;
    background: linear-gradient(135deg, #0f172a 0%, #334155 55%, #0891b2 100%);
    box-shadow: 0 28px 60px rgba(15, 23, 42, 0.26);
    margin-bottom: 1.5rem;
  }

  .notif-shell::before,
  .notif-shell::after {
    content: '';
    position: absolute;
    border-radius: 999px;
    pointer-events: none;
    filter: blur(12px);
    opacity: 0.18;
  }

  .notif-shell::before { width: 220px; height: 220px; right: -40px; top: -50px; background: #fbbf24; }
  .notif-shell::after { width: 160px; height: 160px; left: -20px; bottom: -50px; background: #34d399; }

  .notif-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.45rem 0.8rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.16);
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    position: relative;
  }

  .notif-shell h3, .notif-shell .text-white-50 { position: relative; }

  .notif-card {
    border: 0;
    border-radius: 22px;
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.08);
  }

  .notif-tabs { display: flex; flex-wrap: wrap; gap: 0.5rem; }

  .notif-tabs button {
    border: 1px solid #e2e8f0;
    background: #fff;
    border-radius: 999px;
    padding: 0.45rem 1.1rem;
    font-weight: 600;
    font-size: 0.85rem;
    color: #334155;
  }

  .notif-tabs button .badge-count {
    display: inline-block;
    margin-left: 0.35rem;
    padding: 0.05rem 0.45rem;
    border-radius: 999px;
    background: #f1f5f9;
    color: #64748b;
    font-size: 0.72rem;
  }

  .notif-tabs button.active { background: #0f172a; color: #fff; border-color: #0f172a; }
  .notif-tabs button.active .badge-count { background: rgba(255, 255, 255, 0.18); color: #fff; }

  .notif-item {
    display: flex;
    gap: 1rem;
    align-items: flex-start;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 1rem 1.2rem;
    margin-bottom: 0.75rem;
    background: #fff;
  }

  .notif-item:last-child { margin-bottom: 0; }
  .notif-item.is-hidden { display: none; }

  .notif-dot {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    flex-shrink: 0;
    margin-top: 0.4rem;
  }

  .notif-dot.red { background: #ef4444; box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15); }
  .notif-dot.orange { background: #fb923c; box-shadow: 0 0 0 3px rgba(251, 146, 60, 0.15); }
  .notif-dot.blue { background: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15); }
  .notif-dot.green { background: #22c55e; box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.15); }

  .notif-icon-announcement {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: rgba(8, 145, 178, 0.12);
    color: #0891b2;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 0.82rem;
  }

  .notif-body { flex: 1; min-width: 0; }
  .notif-title { font-weight: 700; color: #0f172a; font-size: 0.95rem; }
  .notif-message { color: #334155; font-size: 0.88rem; margin: 0.15rem 0 0.4rem; }
  .notif-time { color: #94a3b8; font-size: 0.76rem; }

  .notif-empty {
    text-align: center;
    color: #94a3b8;
    padding: 3rem 1rem;
  }
</style>

<div class="container notif-page">
  <div class="page-inner">
    <div class="notif-shell">
      <div class="notif-eyebrow"><i class="fas fa-bell"></i> Notifications</div>
      <h3 class="fw-bold mt-2 mb-1 text-white">All Notifications</h3>
      <div class="text-white-50">Announcements and school-wide operational alerts, all in one place.</div>
    </div>

    <div class="card notif-card mb-3">
      <div class="card-body">
        <div class="notif-tabs" id="notifTabs">
          <button type="button" class="<?= $initialTab === 'all' ? 'active' : '' ?>" data-filter="all">All <span class="badge-count"><?= (int) $countAll ?></span></button>
          <button type="button" class="<?= $initialTab === 'announcements' ? 'active' : '' ?>" data-filter="announcement">Announcements <span class="badge-count"><?= (int) $countAnnouncements ?></span></button>
          <button type="button" class="<?= $initialTab === 'alerts' ? 'active' : '' ?>" data-filter="alert">Alerts <span class="badge-count"><?= (int) $countAlerts ?></span></button>
        </div>
      </div>
    </div>

    <div class="card notif-card">
      <div class="card-body" id="notifFeed">
        <?php if (empty($feed)): ?>
          <div class="notif-empty">
            <i class="fas fa-check-circle fa-2x mb-3 d-block text-success"></i>
            You're all caught up.
          </div>
        <?php else: ?>
          <?php foreach ($feed as $item): ?>
            <?php
              $category = (string) ($item['category'] ?? 'alert');
              $icon = (string) ($item['icon'] ?? 'blue');
            ?>
            <div class="notif-item" data-category="<?= esc($category, 'attr') ?>">
              <?php if ($category === 'announcement'): ?>
                <span class="notif-icon-announcement"><i class="fas fa-bullhorn"></i></span>
              <?php else: ?>
                <span class="notif-dot <?= esc($icon, 'attr') ?>"></span>
              <?php endif; ?>
              <div class="notif-body">
                <div class="notif-title"><?= esc((string) $item['title']) ?></div>
                <div class="notif-message"><?= esc((string) $item['message']) ?></div>
                <div class="notif-time"><?= esc((string) $item['time_label']) ?></div>
                <?php if (! empty($item['action_label'])): ?>
                  <a href="<?= esc((string) $item['action_url']) ?>" class="btn btn-outline-primary btn-sm mt-2"><?= esc((string) $item['action_label']) ?></a>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  var tabs = document.getElementById('notifTabs');
  var feed = document.getElementById('notifFeed');
  if (! tabs || ! feed) { return; }

  function applyFilter(filter) {
    Array.prototype.forEach.call(feed.querySelectorAll('.notif-item'), function (item) {
      var match = filter === 'all' || item.getAttribute('data-category') === filter;
      item.classList.toggle('is-hidden', ! match);
    });
  }

  tabs.addEventListener('click', function (e) {
    var btn = e.target.closest('button[data-filter]');
    if (! btn) { return; }

    Array.prototype.forEach.call(tabs.querySelectorAll('button'), function (b) { b.classList.remove('active'); });
    btn.classList.add('active');
    applyFilter(btn.getAttribute('data-filter'));
  });

  var initialBtn = tabs.querySelector('button.active');
  applyFilter(initialBtn ? initialBtn.getAttribute('data-filter') : 'all');
})();
</script>
