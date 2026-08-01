<?php
$announcements = $datasets['announcements'] ?? [];

if (! function_exists('announcementShortDate')) {
    function announcementShortDate(string $raw): string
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

$categoryMeta = [
    'Important' => ['label' => 'Important', 'icon' => 'fa-thumbtack', 'class' => 'important'],
    'Academic' => ['label' => 'Academic', 'icon' => 'fa-book', 'class' => 'academic'],
    'Event' => ['label' => 'Events', 'icon' => 'fa-calendar-day', 'class' => 'event'],
    'Holiday' => ['label' => 'Holidays', 'icon' => 'fa-umbrella-beach', 'class' => 'holiday'],
    'General' => ['label' => 'School', 'icon' => 'fa-school', 'class' => 'general'],
    'Emergency' => ['label' => 'Emergency', 'icon' => 'fa-exclamation-triangle', 'class' => 'emergency'],
];
?>

<style>
  .ann-app {
    display: grid;
    grid-template-columns: 200px 340px 1fr;
    gap: 0;
    height: 70vh;
    min-height: 520px;
    border: 1px solid #e2edf3;
    border-radius: 14px;
    overflow: hidden;
    background: #fff;
  }
  .ann-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.6rem;
    padding: 0.75rem 1rem;
    border: 1px solid #e2edf3;
    border-bottom: none;
    border-radius: 14px 14px 0 0;
    background: #f8fbfd;
  }
  .ann-toolbar .form-control,
  .ann-toolbar .form-select {
    max-width: 220px;
  }
  .ann-toolbar .ann-search-wrap {
    position: relative;
    flex: 1 1 220px;
    max-width: 320px;
  }
  .ann-toolbar .ann-search-wrap i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #8fa7b8;
  }
  .ann-toolbar .ann-search-wrap input {
    max-width: none;
    padding-left: 34px;
  }
  .ann-sidebar {
    border-right: 1px solid #e2edf3;
    background: #f8fbfd;
    padding: 0.75rem 0.5rem;
    overflow-y: auto;
  }
  .ann-cat-btn {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    width: 100%;
    border: none;
    background: transparent;
    text-align: left;
    padding: 0.55rem 0.7rem;
    border-radius: 8px;
    color: #24495f;
    font-size: 0.9rem;
    margin-bottom: 0.2rem;
  }
  .ann-cat-btn i { width: 16px; text-align: center; color: #6f8d9f; }
  .ann-cat-btn:hover { background: #e9f4fa; }
  .ann-cat-btn.active { background: #023047; color: #fff; }
  .ann-cat-btn.active i { color: #fff; }
  .ann-list {
    border-right: 1px solid #e2edf3;
    overflow-y: auto;
  }
  .ann-row {
    display: block;
    width: 100%;
    text-align: left;
    border: none;
    border-bottom: 1px solid #eef4f8;
    background: #fff;
    padding: 0.7rem 0.9rem;
    cursor: pointer;
  }
  .ann-row:hover { background: #f4f9fc; }
  .ann-row.active { background: #e9f4fa; }
  .ann-row-top { display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; }
  .ann-row-title { font-size: 0.92rem; color: #24495f; }
  .ann-row.unread .ann-row-title { font-weight: 700; color: #023047; }
  .ann-row-date { font-size: 0.72rem; color: #8fa7b8; white-space: nowrap; }
  .ann-row-by { font-size: 0.78rem; color: #5f7d90; margin-top: 0.15rem; }
  .ann-row-preview { font-size: 0.8rem; color: #8fa7b8; margin-top: 0.1rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  .ann-dot { display: inline-block; width: 8px; height: 8px; border-radius: 50%; margin-right: 0.4rem; flex-shrink: 0; }
  .ann-dot-important { background: #dc2626; }
  .ann-dot-academic { background: #2563eb; }
  .ann-dot-event { background: #16a34a; }
  .ann-dot-holiday { background: #ea580c; }
  .ann-dot-general { background: #64748b; }
  .ann-dot-emergency { background: #7f1d1d; }
  .ann-badge {
    border-radius: 999px;
    font-size: 0.68rem;
    font-weight: 600;
    padding: 0.2rem 0.55rem;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    white-space: nowrap;
  }
  .ann-badge-important { background: #fee2e2; color: #b91c1c; }
  .ann-badge-academic { background: #dbeafe; color: #1d4ed8; }
  .ann-badge-event { background: #dcfce7; color: #15803d; }
  .ann-badge-holiday { background: #ffedd5; color: #c2410c; }
  .ann-badge-general { background: #f1f5f9; color: #475569; }
  .ann-badge-emergency { background: #7f1d1d; color: #fecaca; }
  .ann-detail {
    padding: 1.1rem 1.3rem;
    overflow-y: auto;
  }
  .ann-detail-placeholder {
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #8fa7b8;
    flex-direction: column;
    gap: 0.5rem;
  }
  .ann-detail-back {
    display: none;
    border: none;
    background: transparent;
    color: #023047;
    font-weight: 600;
    padding: 0;
    margin-bottom: 0.75rem;
  }
  .ann-attachment-link {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 0.85rem;
    border: 1px solid #d5e7f2;
    border-radius: 10px;
    color: #023047;
    text-decoration: none;
    background: #f8fbfd;
  }
  .ann-empty-list { padding: 2rem 1rem; text-align: center; color: #8fa7b8; }

  @media (max-width: 991.98px) {
    .ann-app { grid-template-columns: 160px 1fr; height: 65vh; }
    .ann-detail {
      position: fixed;
      inset: 0;
      z-index: 1050;
      background: #fff;
      transform: translateX(100%);
      transition: transform 0.25s ease;
    }
    .ann-detail.ann-detail-open { transform: translateX(0); }
    .ann-detail-back { display: inline-flex; align-items: center; gap: 0.4rem; }
  }

  @media (max-width: 575.98px) {
    .ann-app { grid-template-columns: 1fr; height: 68vh; }
    .ann-sidebar {
      display: flex;
      flex-direction: row;
      overflow-x: auto;
      border-right: none;
      border-bottom: 1px solid #e2edf3;
    }
    .ann-cat-btn { width: auto; flex-shrink: 0; }
  }

  @media print {
    .ann-toolbar, .ann-sidebar, .ann-list, .ann-detail-back, .card-soft > .card-body > .ann-toolbar { display: none !important; }
    .ann-app { display: block; height: auto; border: none; }
    .ann-detail { position: static; transform: none; padding: 0; }
  }
</style>

<div class="card card-soft">
  <div class="card-body p-0">
    <div class="ann-toolbar">
      <div class="ann-search-wrap">
        <i class="fas fa-search"></i>
        <input type="search" id="annSearchInput" class="form-control" placeholder="Search announcements...">
      </div>
      <select id="annCategorySelect" class="form-select">
        <option value="all">All Categories</option>
        <?php foreach ($categoryMeta as $catValue => $meta): ?>
          <option value="<?= esc($catValue, 'attr') ?>"><?= esc($meta['label']) ?></option>
        <?php endforeach; ?>
      </select>
      <select id="annSortSelect" class="form-select">
        <option value="newest">Newest</option>
        <option value="oldest">Oldest</option>
      </select>
      <button type="button" id="annRefreshBtn" class="btn btn-outline-secondary ms-auto">
        <i class="fas fa-rotate"></i> Refresh
      </button>
    </div>

    <div class="ann-app">
      <div class="ann-sidebar" id="annSidebar">
        <button type="button" class="ann-cat-btn active" data-category="all"><i class="fas fa-inbox"></i> All</button>
        <?php foreach ($categoryMeta as $catValue => $meta): ?>
          <button type="button" class="ann-cat-btn" data-category="<?= esc($catValue, 'attr') ?>">
            <i class="fas <?= esc($meta['icon'], 'attr') ?>"></i> <?= esc($meta['label']) ?>
          </button>
        <?php endforeach; ?>
      </div>

      <div class="ann-list" id="annList">
        <?php if (empty($announcements)): ?>
          <div class="ann-empty-list">No announcements at this time.</div>
        <?php else: ?>
          <?php foreach ($announcements as $item): ?>
            <?php
              $announcementId = (int) ($item['announcement_id'] ?? 0);
              $category = (string) ($item['category'] ?? 'General');
              $meta = $categoryMeta[$category] ?? $categoryMeta['General'];
              $isRead = (bool) ($item['is_read'] ?? false);
              $title = (string) ($item['title'] ?? 'Untitled');
              $message = (string) ($item['message'] ?? '');
              $postedBy = (string) ($item['posted_by_username'] ?? 'System');
              $postedDate = (string) ($item['posted_date'] ?? '');
            ?>
            <button
              type="button"
              class="ann-row <?= $isRead ? '' : 'unread' ?>"
              data-id="<?= $announcementId ?>"
              data-category="<?= esc($category, 'attr') ?>"
              data-search="<?= esc(strtolower($title . ' ' . $message . ' ' . $postedBy), 'attr') ?>"
              data-date="<?= esc($postedDate, 'attr') ?>"
            >
              <div class="ann-row-top">
                <div class="d-flex align-items-center" style="min-width:0;">
                  <span class="ann-dot ann-dot-<?= $meta['class'] ?>"></span>
                  <span class="ann-row-title text-truncate"><?= esc($title) ?></span>
                </div>
                <span class="ann-row-date"><?= esc(announcementShortDate($postedDate)) ?></span>
              </div>
              <div class="ann-row-by"><?= esc($postedBy) ?></div>
              <div class="ann-row-preview"><?= esc($message) ?></div>
            </button>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <div class="ann-detail" id="annDetail">
        <button type="button" class="ann-detail-back" id="annBackBtn"><i class="fas fa-arrow-left"></i> Back to list</button>
        <div class="ann-detail-placeholder" id="annDetailPlaceholder">
          <i class="fas fa-envelope-open-text fa-2x"></i>
          <span>Select an announcement to view details</span>
        </div>
        <div id="annDetailContent" style="display:none;">
          <div class="d-flex align-items-start justify-content-between gap-3 mb-2">
            <h5 class="mb-0" id="annDetailTitle"></h5>
            <span class="ann-badge" id="annDetailBadge"></span>
          </div>
          <div class="text-muted small mb-1">Posted by <strong id="annDetailPostedBy"></strong></div>
          <div class="text-muted small mb-3" id="annDetailDate"></div>
          <hr>
          <div class="mb-3" id="annDetailMessage" style="white-space: pre-wrap;"></div>
          <div id="annDetailAttachmentWrap" class="mb-3" style="display:none;">
            <div class="text-muted small mb-1">Attached File</div>
            <a href="#" id="annDetailAttachmentLink" class="ann-attachment-link" target="_blank" rel="noopener">
              <i class="fas fa-paperclip"></i> <span id="annDetailAttachmentName"></span>
            </a>
          </div>
          <hr>
          <div class="d-flex gap-2">
            <a href="#" id="annDetailDownloadBtn" class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener" style="display:none;">
              <i class="fas fa-download"></i> Download
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  (function () {
    window.addEventListener('load', function () {
      const list = document.getElementById('annList');
      const rows = Array.from(document.querySelectorAll('.ann-row'));
      const sidebarButtons = Array.from(document.querySelectorAll('.ann-cat-btn'));
      const categorySelect = document.getElementById('annCategorySelect');
      const sortSelect = document.getElementById('annSortSelect');
      const searchInput = document.getElementById('annSearchInput');
      const refreshBtn = document.getElementById('annRefreshBtn');
      const detailPane = document.getElementById('annDetail');
      const detailPlaceholder = document.getElementById('annDetailPlaceholder');
      const detailContent = document.getElementById('annDetailContent');
      const backBtn = document.getElementById('annBackBtn');

      const badgeClassMap = {
        Important: 'ann-badge-important',
        Academic: 'ann-badge-academic',
        Event: 'ann-badge-event',
        Holiday: 'ann-badge-holiday',
        General: 'ann-badge-general',
        Emergency: 'ann-badge-emergency',
      };

      let activeCategory = 'all';

      function applyFilters() {
        const term = (searchInput.value || '').trim().toLowerCase();
        rows.forEach((row) => {
          const matchesCategory = activeCategory === 'all' || row.getAttribute('data-category') === activeCategory;
          const matchesSearch = term === '' || (row.getAttribute('data-search') || '').indexOf(term) !== -1;
          row.style.display = (matchesCategory && matchesSearch) ? '' : 'none';
        });
      }

      function applySort() {
        const newestFirst = sortSelect.value !== 'oldest';
        const sorted = rows.slice().sort((a, b) => {
          const da = new Date((a.getAttribute('data-date') || '').replace(' ', 'T')).getTime();
          const db = new Date((b.getAttribute('data-date') || '').replace(' ', 'T')).getTime();
          return newestFirst ? db - da : da - db;
        });
        sorted.forEach((row) => list.appendChild(row));
      }

      sidebarButtons.forEach((button) => {
        button.addEventListener('click', function () {
          activeCategory = this.getAttribute('data-category') || 'all';
          sidebarButtons.forEach((btn) => btn.classList.toggle('active', btn === this));
          categorySelect.value = activeCategory;
          applyFilters();
        });
      });

      categorySelect.addEventListener('change', function () {
        activeCategory = this.value;
        sidebarButtons.forEach((btn) => btn.classList.toggle('active', btn.getAttribute('data-category') === activeCategory));
        applyFilters();
      });

      searchInput.addEventListener('input', applyFilters);
      sortSelect.addEventListener('change', applySort);
      refreshBtn.addEventListener('click', function () {
        window.location.reload();
      });

      backBtn.addEventListener('click', function () {
        detailPane.classList.remove('ann-detail-open');
      });

      function openAnnouncement(row) {
        const id = row.getAttribute('data-id');
        if (!id) {
          return;
        }

        rows.forEach((r) => r.classList.toggle('active', r === row));

        fetch('<?= site_url('student/announcements/detail') ?>/' + id, {
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
        })
          .then((response) => response.ok ? response.json() : Promise.reject(response))
          .then((data) => {
            row.classList.remove('unread');

            document.getElementById('annDetailTitle').textContent = data.title || 'Untitled';
            document.getElementById('annDetailPostedBy').textContent = data.posted_by_username || 'System';
            document.getElementById('annDetailDate').textContent = data.posted_date_display || '';
            document.getElementById('annDetailMessage').textContent = data.message || '';

            const badge = document.getElementById('annDetailBadge');
            badge.textContent = data.category || 'General';
            badge.className = 'ann-badge ' + (badgeClassMap[data.category] || 'ann-badge-general');

            const attachmentWrap = document.getElementById('annDetailAttachmentWrap');
            const downloadBtn = document.getElementById('annDetailDownloadBtn');
            if (data.attachment_url) {
              attachmentWrap.style.display = '';
              downloadBtn.style.display = '';
              document.getElementById('annDetailAttachmentName').textContent = data.attachment_name || 'Attachment';
              document.getElementById('annDetailAttachmentLink').href = data.attachment_url;
              downloadBtn.href = data.attachment_url;
            } else {
              attachmentWrap.style.display = 'none';
              downloadBtn.style.display = 'none';
            }

            detailPlaceholder.style.display = 'none';
            detailContent.style.display = '';
            detailPane.classList.add('ann-detail-open');
          })
          .catch(() => {
            detailPlaceholder.style.display = '';
            detailContent.style.display = 'none';
          });
      }

      rows.forEach((row) => {
        row.addEventListener('click', function () {
          openAnnouncement(this);
        });
      });

      if (rows.length > 0) {
        openAnnouncement(rows[0]);
      }
    });
  })();
</script>
