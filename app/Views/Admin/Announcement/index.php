<?php
$activeTab = $activeTab ?? 'post';
$announcements = $announcements ?? [];
$supportsAnnouncementFields = $supportsAnnouncementFields ?? false;
?>

<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <h3 class="fw-bold mb-1">Announcement</h3>
        <p class="mb-0 text-muted">Post school updates and manage previously published announcements.</p>
      </div>
    </div>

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
