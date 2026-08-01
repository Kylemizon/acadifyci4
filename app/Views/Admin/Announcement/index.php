<?php
$activeTab = $activeTab ?? 'post';
$announcements = $announcements ?? [];
$supportsAnnouncementFields = $supportsAnnouncementFields ?? false;
$summary = $summary ?? ['total' => 0, 'published' => 0, 'draft' => 0];
?>

<div class="container">
  <div class="page-inner">
    <div class="announcement-mgmt-hero mb-4">
      <div class="ann-hero-intro">
        <div class="ann-hero-eyebrow">Admin &middot; Announcements</div>
        <h3 class="ann-hero-title">Announcement</h3>
        <p class="ann-hero-sub">Post school updates and manage previously published announcements &mdash; visible to students, parents, and teachers.</p>
      </div>
      <div class="ann-hero-stats">
        <div class="ann-stat">
          <span class="ann-stat-value"><?= esc((string) $summary['total']) ?></span>
          <span class="ann-stat-label">Total</span>
        </div>
        <div class="ann-stat">
          <span class="ann-stat-value ann-stat-good"><?= esc((string) $summary['published']) ?></span>
          <span class="ann-stat-label">Published</span>
        </div>
        <div class="ann-stat">
          <span class="ann-stat-value ann-stat-muted"><?= esc((string) $summary['draft']) ?></span>
          <span class="ann-stat-label">Draft</span>
        </div>
      </div>
    </div>

    <style>
      .announcement-mgmt-hero {
        background: linear-gradient(135deg, #0f172a 0%, #334155 55%, #0891b2 100%);
        color: #fff;
        border-radius: 20px;
        padding: 26px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 24px;
        box-shadow: 0 20px 48px rgba(15, 23, 42, 0.22);
      }

      .ann-hero-intro { max-width: 50ch; }

      .ann-hero-eyebrow {
        text-transform: uppercase;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 6px;
      }

      .ann-hero-title { font-weight: 700; color: #fff; margin-bottom: 6px; text-wrap: balance; }
      .ann-hero-sub { margin: 0; color: rgba(255, 255, 255, 0.82); }

      .ann-hero-stats { display: flex; flex-wrap: wrap; gap: 10px; }

      .ann-stat {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 14px;
        padding: 10px 18px;
        min-width: 84px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
      }

      .ann-stat-value {
        font-size: 1.35rem;
        font-weight: 700;
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
        color: #fff;
      }

      .ann-stat-value.ann-stat-good { color: #86efac; }
      .ann-stat-value.ann-stat-muted { color: rgba(255, 255, 255, 0.65); }

      .ann-stat-label {
        text-transform: uppercase;
        font-size: 0.6rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        color: rgba(255, 255, 255, 0.72);
        margin-top: 2px;
        white-space: nowrap;
      }

      .announcement-tabs .nav-link {
        border-radius: 10px;
        font-weight: 600;
        color: #57534e;
      }

      .announcement-tabs .nav-link.active {
        background: #be123c;
        color: #fff;
        box-shadow: 0 6px 16px rgba(190, 18, 60, 0.28);
      }

      .ann-chip {
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 0.3rem 0.7rem;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        white-space: nowrap;
      }

      .ann-chip-audience { background: #fce7f3; color: #9d174d; }
      .ann-chip-published { background: #dcfce7; color: #15803d; }
      .ann-chip-draft { background: #f5f5f4; color: #57534e; }
      .ann-chip-general { background: #f1f5f9; color: #475569; }
      .ann-chip-important { background: #fee2e2; color: #b91c1c; }
      .ann-chip-academic { background: #dbeafe; color: #1d4ed8; }
      .ann-chip-event { background: #dcfce7; color: #15803d; }
      .ann-chip-holiday { background: #ffedd5; color: #c2410c; }
      .ann-chip-emergency { background: #7f1d1d; color: #fecaca; }

      .ann-row-actions { white-space: nowrap; }
      .ann-row-actions .btn { border-radius: 8px; }

      table.ann-table thead th {
        background: #0f172a;
        color: #fff;
        border-bottom: 0;
      }

      @media (max-width: 767.98px) {
        .announcement-mgmt-hero { padding: 22px; }
        .ann-hero-stats { width: 100%; justify-content: space-between; }
        .ann-stat { flex: 1; min-width: 0; padding: 10px 6px; }
      }
    </style>

    <div class="card card-round">
      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show m-3 mb-0 d-flex align-items-center gap-2" role="alert">
          <i class="fas fa-check-circle"></i><?= esc((string) session()->getFlashdata('success')) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show m-3 mb-0 d-flex align-items-center gap-2" role="alert">
          <i class="fas fa-exclamation-triangle"></i><?= esc((string) session()->getFlashdata('error')) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <div class="card-header border-bottom-0 pb-0">
        <ul class="nav nav-pills announcement-tabs gap-2" id="announcementTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'post' ? 'active' : '' ?>" id="announcement-post-tab" data-bs-toggle="pill" data-bs-target="#announcement-post-panel" type="button" role="tab" aria-controls="announcement-post-panel" aria-selected="<?= $activeTab === 'post' ? 'true' : 'false' ?>">
              <i class="fas fa-bullhorn me-1"></i> Post Announcement
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'manage' ? 'active' : '' ?>" id="announcement-manage-tab" data-bs-toggle="pill" data-bs-target="#announcement-manage-panel" type="button" role="tab" aria-controls="announcement-manage-panel" aria-selected="<?= $activeTab === 'manage' ? 'true' : 'false' ?>">
              <i class="fas fa-list me-1"></i> Manage Announcements
              <span class="badge bg-light text-dark ms-1"><?= esc((string) $summary['total']) ?></span>
            </button>
          </li>
        </ul>
      </div>

      <div class="card-body">
        <div class="tab-content" id="announcementTabContent">
          <div class="tab-pane fade <?= $activeTab === 'post' ? 'show active' : '' ?>" id="announcement-post-panel" role="tabpanel" aria-labelledby="announcement-post-tab" tabindex="0">
            <?= view('Admin/Announcement/tabs/post_announcement', ['supportsAnnouncementFields' => $supportsAnnouncementFields]) ?>
          </div>

          <div class="tab-pane fade <?= $activeTab === 'manage' ? 'show active' : '' ?>" id="announcement-manage-panel" role="tabpanel" aria-labelledby="announcement-manage-tab" tabindex="0">
            <?= view('Admin/Announcement/tabs/manage_announcements', ['announcements' => $announcements, 'supportsAnnouncementFields' => $supportsAnnouncementFields]) ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  (function () {
    window.addEventListener('load', function () {
      const editButtons = document.querySelectorAll('.js-announcement-edit-btn');
      const editModalElement = document.getElementById('editAnnouncementModal');

      if (editModalElement) {
        const editModal = new bootstrap.Modal(editModalElement);
        const editForm = document.getElementById('editAnnouncementForm');
        const editTitle = document.getElementById('editAnnouncementTitle');
        const editMessage = document.getElementById('editAnnouncementMessage');
        const editAudienceGroup = document.getElementById('editAnnouncementAudience');
        const editStatus = document.getElementById('editAnnouncementStatus');
        const editCategory = document.getElementById('editAnnouncementCategory');

        editButtons.forEach((button) => {
          button.addEventListener('click', function () {
            const announcementId = this.getAttribute('data-announcement-id') || '0';
            const title = this.getAttribute('data-announcement-title') || '';
            const message = this.getAttribute('data-announcement-message') || '';
            const audience = this.getAttribute('data-announcement-audience') || 'All';
            const status = this.getAttribute('data-announcement-status') || 'Published';
            const category = this.getAttribute('data-announcement-category') || 'General';
            const selectedAudience = audience.split(',').map((value) => value.trim());

            if (editTitle) editTitle.value = title;
            if (editMessage) editMessage.value = message;
            if (editAudienceGroup) {
              editAudienceGroup.querySelectorAll('.js-audience-checkbox').forEach((checkbox) => {
                checkbox.checked = selectedAudience.includes(checkbox.value);
              });
            }
            if (editStatus) editStatus.value = status;
            if (editCategory) editCategory.value = category;
            if (editForm) editForm.action = '<?= base_url('admin/announcement/update') ?>/' + announcementId;

            editModal.show();
          });
        });
      }
    });

    const tabButtons = document.querySelectorAll('#announcementTabs button[data-bs-toggle="pill"]');
    tabButtons.forEach((button) => {
      button.addEventListener('shown.bs.tab', function () {
        const tabMap = {
          'announcement-post-tab': 'post',
          'announcement-manage-tab': 'manage'
        };

        const nextTab = tabMap[this.id] || 'post';
        const nextUrl = new URL(window.location.href);
        nextUrl.searchParams.set('tab', nextTab);
        window.history.replaceState({}, '', nextUrl.toString());
      });
    });
  })();
</script>
