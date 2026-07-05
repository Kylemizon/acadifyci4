<?php
$activeTab = $activeTab ?? 'post';
$announcements = $announcements ?? [];
$supportsAnnouncementFields = $supportsAnnouncementFields ?? false;
?>

<div class="container">
  <div class="page-inner">
    <div class="announcement-mgmt-hero mb-4">
      <div>
        <div class="text-uppercase fw-semibold small text-white-50 mb-2">Admin Announcements</div>
        <h3 class="fw-bold mb-2 text-white">Announcement</h3>
        <p class="mb-0 text-white-75">Post school updates and manage previously published announcements.</p>
      </div>
      <div class="announcement-mgmt-hero-chip">
        <i class="fas fa-bullhorn me-2"></i> Visible to students, parents, and teachers
      </div>
    </div>

    <style>
      .announcement-mgmt-hero {
        background: linear-gradient(135deg, #0f172a 0%, #be123c 55%, #db2777 100%);
        color: #fff;
        border-radius: 24px;
        padding: 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        box-shadow: 0 20px 48px rgba(15, 23, 42, 0.22);
      }

      .announcement-mgmt-hero-chip {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 999px;
        padding: 0.8rem 1rem;
        font-weight: 600;
        white-space: nowrap;
      }
    </style>

    <div class="card card-round">
      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show m-3 mb-0" role="alert">
          <?= esc((string) session()->getFlashdata('success')) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show m-3 mb-0" role="alert">
          <?= esc((string) session()->getFlashdata('error')) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <div class="card-header border-bottom-0 pb-0">
        <ul class="nav nav-pills gap-2" id="announcementTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'post' ? 'active' : '' ?>" id="announcement-post-tab" data-bs-toggle="pill" data-bs-target="#announcement-post-panel" type="button" role="tab" aria-controls="announcement-post-panel" aria-selected="<?= $activeTab === 'post' ? 'true' : 'false' ?>">Post Announcement</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'manage' ? 'active' : '' ?>" id="announcement-manage-tab" data-bs-toggle="pill" data-bs-target="#announcement-manage-panel" type="button" role="tab" aria-controls="announcement-manage-panel" aria-selected="<?= $activeTab === 'manage' ? 'true' : 'false' ?>">Manage Announcements</button>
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
    const editButtons = document.querySelectorAll('.js-announcement-edit-btn');
    const editModalElement = document.getElementById('editAnnouncementModal');

    if (editModalElement) {
      const editModal = new bootstrap.Modal(editModalElement);
      const editForm = document.getElementById('editAnnouncementForm');
      const editTitle = document.getElementById('editAnnouncementTitle');
      const editMessage = document.getElementById('editAnnouncementMessage');
      const editAudience = document.getElementById('editAnnouncementAudience');
      const editStatus = document.getElementById('editAnnouncementStatus');

      editButtons.forEach((button) => {
        button.addEventListener('click', function () {
          const announcementId = this.getAttribute('data-announcement-id') || '0';
          const title = this.getAttribute('data-announcement-title') || '';
          const message = this.getAttribute('data-announcement-message') || '';
          const audience = this.getAttribute('data-announcement-audience') || 'All';
          const status = this.getAttribute('data-announcement-status') || 'Published';

          if (editTitle) editTitle.value = title;
          if (editMessage) editMessage.value = message;
          if (editAudience) editAudience.value = audience;
          if (editStatus) editStatus.value = status;
          if (editForm) editForm.action = '<?= base_url('admin/announcement/update') ?>/' + announcementId;

          editModal.show();
        });
      });
    }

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
