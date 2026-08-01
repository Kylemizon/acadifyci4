<?php
$announcements = $datasets['announcements'] ?? [];

if (! function_exists('parentAnnouncementShortDate')) {
    function parentAnnouncementShortDate(string $raw): string
    {
        $timestamp = strtotime($raw);
        if ($timestamp === false) {
            return $raw;
        }

        $today = date('Y-m-d');
        $day = date('Y-m-d', $timestamp);

        if ($day === $today) {
            return 'Today';
        }

        if ($day === date('Y-m-d', strtotime('-1 day'))) {
            return 'Yesterday';
        }

        return date(date('Y', $timestamp) === date('Y') ? 'M j' : 'M j, Y', $timestamp);
    }
}
?>

<style>
  .ann-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.6rem;
    padding: 0.9rem 1.1rem;
    border-bottom: 1px solid #e2edf3;
  }
  .ann-search-wrap { position: relative; flex: 1 1 240px; max-width: 340px; }
  .ann-search-wrap i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #8fa7b8; }
  .ann-search-wrap input { padding-left: 34px; }
  .ann-feed { padding: 0.5rem 0; }
  .ann-card {
    display: flex;
    gap: 0.85rem;
    padding: 0.9rem 1.1rem;
    border-bottom: 1px solid #eef4f8;
  }
  .ann-card:last-child { border-bottom: none; }
  .ann-card:hover { background: #f8fbfd; }
  .ann-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #e9f4fa;
    color: #023047;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1rem;
  }
  .ann-title { font-weight: 700; color: #23495f; margin-bottom: 0.15rem; }
  .ann-date { font-size: 0.75rem; color: #8fa7b8; white-space: nowrap; flex-shrink: 0; }
  .ann-message { font-size: 0.88rem; color: #445b6b; white-space: pre-wrap; margin-bottom: 0; }
  .ann-empty { padding: 3rem 1rem; text-align: center; color: #8fa7b8; }
</style>

<div class="card card-soft">
  <div class="card-body p-0">
    <div class="ann-toolbar">
      <div class="ann-search-wrap">
        <i class="fas fa-search"></i>
        <input type="search" id="annSearchInput" class="form-control" placeholder="Search announcements...">
      </div>
      <select id="annSortSelect" class="form-select" style="max-width: 160px;">
        <option value="newest">Newest first</option>
        <option value="oldest">Oldest first</option>
      </select>
      <button type="button" id="annRefreshBtn" class="btn btn-outline-secondary ms-auto">
        <i class="fas fa-rotate"></i> Refresh
      </button>
    </div>

    <div class="ann-feed" id="annFeed">
      <?php if (empty($announcements)): ?>
        <div class="ann-empty">
          <i class="fas fa-envelope-open-text fa-2x mb-2 d-block"></i>
          No announcements at this time.
        </div>
      <?php else: ?>
        <?php foreach ($announcements as $item): ?>
          <?php
            $title = (string) ($item['title'] ?? 'Untitled');
            $message = (string) ($item['message'] ?? '');
            $postedDate = (string) ($item['posted_date'] ?? '');
          ?>
          <div class="ann-card" data-search="<?= esc(strtolower($title . ' ' . $message), 'attr') ?>" data-date="<?= esc($postedDate, 'attr') ?>">
            <span class="ann-icon"><i class="fas fa-bullhorn"></i></span>
            <div class="flex-grow-1" style="min-width:0;">
              <div class="d-flex align-items-start justify-content-between gap-2">
                <div class="ann-title"><?= esc($title) ?></div>
                <span class="ann-date"><?= esc(parentAnnouncementShortDate($postedDate)) ?></span>
              </div>
              <p class="ann-message"><?= esc($message) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
  (function () {
    var feed = document.getElementById('annFeed');
    var cards = Array.from(document.querySelectorAll('.ann-card'));
    var searchInput = document.getElementById('annSearchInput');
    var sortSelect = document.getElementById('annSortSelect');
    var refreshBtn = document.getElementById('annRefreshBtn');

    function applyFilters() {
      var term = (searchInput.value || '').trim().toLowerCase();
      cards.forEach(function (card) {
        var matches = term === '' || (card.getAttribute('data-search') || '').indexOf(term) !== -1;
        card.style.display = matches ? '' : 'none';
      });
    }

    function applySort() {
      var newestFirst = sortSelect.value !== 'oldest';
      var sorted = cards.slice().sort(function (a, b) {
        var da = new Date((a.getAttribute('data-date') || '').replace(' ', 'T')).getTime();
        var db = new Date((b.getAttribute('data-date') || '').replace(' ', 'T')).getTime();
        return newestFirst ? db - da : da - db;
      });
      sorted.forEach(function (card) { feed.appendChild(card); });
    }

    if (searchInput) searchInput.addEventListener('input', applyFilters);
    if (sortSelect) sortSelect.addEventListener('change', applySort);
    if (refreshBtn) refreshBtn.addEventListener('click', function () { window.location.reload(); });
  })();
</script>
